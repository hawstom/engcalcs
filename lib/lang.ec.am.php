<?php

// አማርኛ — All missing text declarations will fall back to English.

$ec_lang['u_depthFrac']='ክፍልፋይ';
$ec_lang['u_depthPercent']='%';
$ec_lang['u_ft2']='ft^2';
$ec_lang['u_ft3ps']='cfs';
$ec_lang['u_ft']='ft';
$ec_lang['u_fth2o']='ft H2O';
$ec_lang['u_ftps']='ft/s';
$ec_lang['u_gpm']='gpm';
$ec_lang['u_gradePercent']='% ቁልቁለት/ርቀት';
$ec_lang['u_grade']='ቁልቁለት/ርቀት';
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
$ec_lang['u_s']='sec';
$ec_lang['u_hr']='ሰዓት';
$ec_lang['u_day']='ቀን';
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
$ec_lang['menu_brand']='HawsEDC ካልኩሌተሮች';
$ec_lang['menu_main_hydraulics']='ሃይድሮሊክስ';
$ec_lang['menu_help']='እርዳታ';
$ec_lang['menu_libre']='ነጻ ሶፍትዌር';
$ec_lang['template_welcome']='ፍርሃትህን በር ላይ ትተህ ግባ; ፍቅር እዚህ ይነገራል። ሁሉንም ነገር አታበላሽም። <a target="_blank" href="https://hawsedc.com/download.php">ነፃ HawsEDC AutoCAD መሣሪያዎችን</a> ደግሞ ተጠቀም።';
$ec_lang['template_feedback']='የዚህ ገጽ አገላለጽን የተሻለ አድርገው መጠቆም ይችላሉ ወይስ ሌላ ሐሳብ አለዎት? መርዳት ወይም እንደዚህ ያሉ መሳሪያዎችን መስራት መማር ይፈልጋሉ? እባክዎ ያግኙኝ።';
$ec_lang['template_printable_title']='ሊታተም የሚችል ርዕስ';
$ec_lang['template_printable_subtitle']='ሊታተም የሚችል ንዑስ ርዕስ';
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
$ec_lang['consent_body']='ደግመን እንዳንቆጥርዎ፣ በዚህ አሳሽ ውስጥ የዘፈቀደ ኮድ እንድናስቀምጥ ይፈቅዱልናል? ኮዱ በቦታው የሚፈጠር ነው፣ ስለ እርስዎም ሆነ ስለ መሣሪያዎ ምንም አይናገርም፣ የሚያስገቡትንም ምንም አይመዘግብም።';
// Edited by TGH 2026-09-07
$ec_lang['lpn_time_run_tip']='ይህን መረብ በእያንዳንዱ የሃይድሮሊክ ጊዜ ደረጃ ይፈታል።';
$ec_lang['consent_accept']='ይህን ይፍቀዱ';
$ec_lang['consent_accept_all']='ሁሌም ይፍቀዱ';
$ec_lang['consent_decline']='ሁሌም ይከልክሉ';
$ec_lang['consent_current_granted']='ይህን ፈቅደዋል። ይህ አሳሽ የዘፈቀደ ኮድ ይይዛል፣ እኛም ለመቁጠር እንጠቀምበታለን።';
$ec_lang['consent_current_denied']='ይህን ከልክለዋል። ለዚህ አሳሽ መገለጫ የመመዝገብን መጠን ለመገደብ ምንም አናስቀምጥም።';
$ec_lang['consent_region_label']='ስለ መቁጠሪያው ኮድ ያደረጉት ምርጫ።';
$ec_lang['consent_settings_link']='የኩኪ ቅንብሮች';
$ec_lang['privacy_link']='የግላዊነት መግለጫ';
$ec_lang['terms_link']='የአጠቃቀም ደንቦች';
$ec_lang['index_main_title']='ነፃ የኦንላይን ምህንድስና ካልኩሌተሮች';
$ec_lang['index_meta_desc_plain']='ነፃ የሃይድሮሊክ ምህንድስና ካልኩሌተሮች ለቧንቧዎች፣ ለቦዮች፣ ለዊሮች እና ለመስኖ። በአሳሽዎ ውስጥ ይሰራሉ፣ ያለ ኢንተርኔት ግንኙነት ይሰራሉ፣ እንዲሁም በ27 ቋንቋዎች ይገኛሉ።';
$ec_lang['calc_set_units']='አሃዶችን አዘጋጅ:';
$ec_lang['calc_set_units_tip']='የሁሉንም መስክ መለኪያ ክፍል በአንድ ጊዜ ያዘጋጃል። ጎጂ አይደለም፦ የተየቡት ቁጥሮች በትክክል እንደነበሩ ይቆያሉ፣ እያንዳንዱም አሁን በአዲሱ መለኪያ ክፍል ይነበባል። 6 እንደ 6 ይቆያል፣ ነገር ግን አሁን 6 ሚሊሜትር ሳይሆን 6 ኢንች ማለት ነው።';
$ec_lang['calc_units_us']='US';
$ec_lang['calc_units_si']='SI';
$ec_lang['calc_defaults']='ነባሪዎችን መልስ';
$ec_lang['calc_defaults_confirm']='ካልኩሌተሩን ወደ ነባር ዋጋዎች ማስጀምር?';
$ec_lang['points_data_note']='(ወይም የውሂብ ቦታ ተጠቅሞ ቅዳ/ለጥፍ)';
$ec_lang['points_data_heading']='የካልኩሌተር ውሂብ<br />(ቅርጸቱን ለማየት ቅዳ ይጠቀሙ)';
$ec_lang['points_data_points_heading']='የነጥቦች ውሂብ<br />(ቅርጸቱን ለማየት ቅዳ ይጠቀሙ)';
$ec_lang['points_data_copy']='ቅዳ';
$ec_lang['points_data_paste']='ለጥፍ';
$ec_lang['points_data_msg_line']='ምንም አልተለጠፈም። መስመር {n} እንደ ርቀትና ከፍታ ሊነበብ አልቻለም።';
$ec_lang['points_data_msg_none']='ምንም አልተለጠፈም። የርቀትና የከፍታ ጥንዶች አልተገኙም።';
$ec_lang['calc_inputs']='ግቤቶች';
$ec_lang['calc_results']='ውጤቶች';
$ec_lang['view_hide_line']='[ይህን መስመር ደብቅ]';
$ec_lang['view_printable']='ሊታተም የሚችል እትም (ለመመለስ አደስ)';
$ec_lang['ec_name_label']='ይህን ስሌት አስቀምጥ:';
$ec_lang['ec_name_placeholder']='ስም';
$ec_lang['ec_name_tip']='እነዚህ ግቤቶች ወደ URL ያስቀምጣል በደንብ ምልክት ለመስጠት ታሪክ ማግኛ እና ማጋራት';
$ec_lang['calc_copy_link']='ቅዳ ሊንክ';
$ec_lang['ec_related_calcs']='ተዛማጅ ማስያዎች፦';
$ec_lang['calc_copy_link_done']='ተቀድቷል!';
// Darcy-Weisbach. See mphl_ for missing text.
$ec_lang['dw_main_menu']='Darcy-Weisbach የቧንቧ ሄድ ኪሳራ';
$ec_lang['dw_main_title']='ነፃ ኦንላይን Darcy-Weisbach የቧንቧ ሄድ ኪሳራ ካልኩሌተር';
$ec_lang['dw_main_desc']='Darcy-Weisbach የቧንቧ ሄድ ኪሳራ በተሰጠ ዲያሜትር፣ ሻካሪነት እና ፍሰት';
$ec_lang['dw_roughness']='e';
$ec_lang['dw_roughness_tip']='የቧንቧ ግድግዳ ፍጹም ሻካሪነት ቁመት፣ e። የተለመዱ ዋጋዎች፦ ብረት (አዲስ) 0.046 ሚሜ፣ ብረት (የተጠቀመ) 0.15 ሚሜ፣ HDPE 0.003 ሚሜ፣ PVC/uPVC 0.0015 ሚሜ፣ ኮንክሪት 0.3–3 ሚሜ።';
$ec_lang['dw_kinematic_viscosity']='<span class="ec-help" title="1×10⁻⁶ m²/s ለንጹህ ውሃ በ20°C">ኪኔማቲክ ቪስኮሲቲ, ν <span class="ec-tip">?</span></span>';
$ec_lang['dw_kinematic_viscosity_short']='ኪኔማቲክ ቪስኮሲቲ, ν';
$ec_lang['dw_kinematic_viscosity_tip']='1×10⁻⁶ m²/s ለንጹህ ውሃ በ20°C';
$ec_lang['dw_reynolds_number']='ሬይኖልዶስ ቁጥር, Re';
$ec_lang['dw_flow_regime']='የፍሰት አገዛዝ';
$ec_lang['dw_regime_laminar']='ላሚናር';
$ec_lang['dw_regime_transitional']='ሽግግር';
$ec_lang['dw_regime_turbulent']='ቱርቡሌንት';
$ec_lang['dw_friction_factor_method']='የግጭት ፋክተር ዘዴ';
$ec_lang['dw_friction_factor']='ግጭት ፋክተር, f';
// Hazen-Williams. See mphl_ for missing text.
$ec_lang['hw_main_menu']='Hazen-Williams የቧንቧ ሄድ ኪሳራ';
$ec_lang['hw_main_title']='ነፃ ኦንላይን Hazen-Williams የቧንቧ ሄድ ኪሳራ ካልኩሌተር';
$ec_lang['hw_main_desc']='Hazen-Williams የቧንቧ ሄድ ኪሳራ በተሰጠ ዲያሜትር፣ ሻካሪነት እና ፍሰት';
$ec_lang['hw_hgl_1']='ዝቅ ባለ ፍሰት HGL';
$ec_lang['hw_hgl_2']='ወደ ላይ ባለ ፍሰት HGL';
$ec_lang['hw_elev_up']='ወደ ላይ ባለ ፍሰት ከፍታ';
$ec_lang['hw_pressure_up']='ወደ ላይ ባለ ፍሰት ግፊት';
$ec_lang['hw_elev_down']='ዝቅ ባለ ፍሰት ከፍታ';
$ec_lang['hw_pressure_down']='ዝቅ ባለ ፍሰት ግፊት';
$ec_lang['hw_pressure_check']='የግፊት ማረጋገጫ';
$ec_lang['hw_pressure_ok_short']='አዎንታዊ ግፊት';
$ec_lang['hw_pressure_neg_short']='አሉታዊ ግፊት';
$ec_lang['hw_pressure_neg']='የዝቅ ባለ ፍሰት ግፊት ከዜሮ በታች ነው። HGL ከቧንቧው በታች ወርዷል፣ ስለዚህ ቧንቧው ሙሉ ሆኖ ላይፈስ ይችላል፣ ይህ ውጤትም ትክክለኛ ላይሆን ይችላል።';
$ec_lang['hw_roughness']='Hazen-Williams ቅንጅት, C';
$ec_lang['hw_note_1']='<dl><dt>ይህ ማስያ በሁለቱ ጫፎች መካከል ያለውን የቧንቧ መገለጫ (ፕሮፋይል) አይቀርጽም።</dt><dd>የሚጠቀመው እርስዎ ያስገቡትን ወደ ላይ እና ዝቅ ባለ ፍሰት ከፍታዎች ብቻ ነው። መሬቱ በመሃል ላይ ከሁለቱም ጫፎች ከፍ ካለ፣ በዚያ ከፍተኛ ነጥብ ላይ ያለው ግፊት እዚህ ከተዘገበው ግፊት ያንሳል። ያንን ለማረጋገጥ ካልኩሌተሩን ከወደ ላይ ባለ ፍሰት ጫፍ እስከ ከፍተኛው ነጥብ ላለው ርዝመት እንደገና ያሂዱት።</dd><dd>HGL ከቧንቧው በታች በሚወድቅበት ቦታ ውሃው በአሉታዊ ግፊት ውስጥ ነው። አየር ከመፍትሄው ይወጣል፣ ቀጭን ግድግዳ ያለው ቧንቧ ሊሰነጠቅ ይችላል፣ ቆሻሻ የከርሰ ምድር ውሃም በመገጣጠሚያዎቹ በኩል ሊገባ ይችላል። መስመሩን በሁሉም ቦታ በአዎንታዊ ግፊት ስር ያቆዩት፣ በእያንዳንዱ ከፍተኛ ነጥብ ላይ የአየር ቫልቭ ማካተትንም ያስቡበት።</dd><dt>ወደ ላይ ባለ ፍሰት ግፊት እርስዎ የሚያቀርቡት የድንበር ሁኔታ ነው።</dt><dd>ከመለኪያ (gauge)፣ ከማጠራቀሚያ ታንክ የውሃ ወለል (ከቧንቧው በላይ ያለው የውሃ ከፍታ)፣ ወይም ከፓምፕ ኩርባ ያንብቡት። ፍሰቱ እየጨመረ ሲሄድ ፓምፕ ያነሰ ግፊት ይሰጣል፣ ስለዚህ ከላይ ከገባው ፍሰት ጋር የሚዛመደውን የኩርባ ነጥብ ይጠቀሙ።</dd><dt>ጥቃቅን (አካባቢያዊ) ኪሳራ ቅንጅቶችን እራስዎ ይደምሩ።</dt><dd>በመስመሩ ላይ ላለ ለእያንዳንዱ ቫልቭ፣ መታጠፊያ፣ ቲ፣ ሜትር እና መግቢያ ያሉትን K ዋጋዎች ይደምሩ፣ ያንንም ድምር ያስገቡ። የተለመዱ ዋጋዎችን ለማግኘት በዚያ ግቤት ላይ ያለውን አገናኝ ይከተሉ። በረጅም ማስተላለፊያ ዋና ቧንቧ ላይ እነዚህ ኪሳራዎች ከግጭት አንፃር ትንሽ ናቸው፣ ነገር ግን በአጭር የጣቢያ ቧንቧ ውስጥ አብዛኛውን ኪሳራ ሊሆኑ ይችላሉ።</dd></dl>';
// Manning Irregular
$ec_lang['mi_menu']='Manning ያልተስተካከለ ቅርጽ ቦይ';
$ec_lang['mi_main_title']='ነፃ ኦንላይን Manning ያልተስተካከለ ቅርጽ ቦይ ካልኩሌተር';
$ec_lang['mi_main_desc']='ያልተስተካከለ ቅርጽ ቦይ Manning ወጥ ፍሰት ካልኩሌተር';
$ec_lang['mi_waterSurfaceElevation']='የውሃ ወለል ከፍታ';
$ec_lang['mi_q_617']='<span class="ec-help" title="ጥምር ፍሰት Q፣ ለእያንዳንዱ ክልል በChow 6-17 መሠረት ጥምር n በመጠቀም የተሰላ (እኩል ፍጥነቶች)">Q <span class="ec-tip">?</span></span>';
$ec_lang['mi_xSecPoints']='የተሻጋሪ ክፍል ነጥቦች';
$ec_lang['mi_groupPoint']='ነጥብ';
$ec_lang['mi_groupSegment']='ክፍል';
$ec_lang['mi_groupRegion']='ክልል';
$ec_lang['mi_station']='ርቀት ነጥብ';
$ec_lang['mi_elevation']='ከፍታ';
$ec_lang['mi_n']='n<br />ለክፍል';
$ec_lang['mi_is_bank']='R<sub>h</sub>, Q<br />የክልል<br />ወሰን<br />(ዳርቻ)';
$ec_lang['mi_tau']='የታች<br />ሸርፍ<br />ጭንቀት<br />τ';
$ec_lang['mi_t']='T';
$ec_lang['mi_pw']='P<sub>w</sub>';
$ec_lang['mi_a']='A';
$ec_lang['mi_rh']='R<sub>h</sub>';
$ec_lang['mi_n617']='ጥምር<br />n';
$ec_lang['mi_v617']='v';
$ec_lang['mi_fr617']='Fr';
$ec_lang['mi_hv617']='h<sub>v</sub>';
$ec_lang['mi_q617']='Q';
$ec_lang['mi_notes_1_term']='ጥምር n';
$ec_lang['mi_notes_1_def']='ይህ ካልኩሌተር HEC-RAS የማጣቀሻ ማኑዋልን ተከትሎ Chow 1959, ገጽ 136, እኩልታ 6-17 (6-18 ሳይሆን) ተጠቅሞ የክልል ጥምር n ያሰላል።';


$ec_lang['mi_notes_2_term']='የድንጋይ ሽፋን';
$ec_lang['mi_notes_2_def']='የድንጋይ ሽፋን ለመንደፍ Manning ትራፔዞይዳዊ ቦይ ካልኩሌተርን ይጠቀሙ። ይህ ካልኩሌተር ለተፈጥሯዊ ተሻጋሪ ክፍሎች ይበልጥ ተስማሚ ነው።';
// Manning Pipe Flow
$ec_lang['mpf_main_menu']='Manning የቧንቧ ፍሰት';
$ec_lang['mpf_main_title']='ነፃ ኦንላይን Manning የቧንቧ ፍሰት ካልኩሌተር';
$ec_lang['mpf_main_desc']='Manning ቀመር ወጥ የቧንቧ ፍሰት በተሰጠ ቁልቁለት እና ጥልቀት';
$ec_lang['mpf_pipe_diameter']='የቧንቧ ዲያሜትር, d<sub>0</sub>';
$ec_lang['mpf_manningRoughness']='የማኒንግ ሻካሪነት, n';
$ec_lang['mpf_friction_slope']='<a target="_blank" href="../frictionslope.php">የግጭት ቁልቁለት, S<sub>f</sub></a><span class="ec-help" title="አንዳንዴ ከቧንቧ ቁልቁለት ጋር እኩል። ማብራሪያ ለማግኘት አገናኙን ይከተሉ (በእንግሊዝኛ ብቻ)።"><span class="ec-tip">?</span></span>';
$ec_lang['mpf_depth_ratio']='አንጻራዊ የፍሰት ጥልቀት, y/d<sub>0</sub>';
$ec_lang['mpf_flow']='ፍሰት, Q';
$ec_lang['mpf_flow_tip']='ፍሰት እና ጥልቀት ላልተወሰነ ርዝመት ቧንቧ ተሰልተዋል። ይህን ፍሰት ወደ ቧንቧው ለማስገባት ከፍ ያለ የላይኛው ውሃ ጥልቀት ሊያስፈልግ ይችላል። ዝርዝር እና የማስተማሪያ ቪዲዮ ለማግኘት ከታች ያሉትን ማስታወሻዎች ይመልከቱ።';
$ec_lang['mpf_velocity']='ፍጥነት, v';
$ec_lang['mpf_velocity_head']='<span class="ec-help" title="የኪነቲክ ኃይል እንደ ውሃ አምድ ቁመት፣ v²/2g">የፍጥነት ሄድ, h<sub>v</sub> <span class="ec-tip">?</span></span>';
$ec_lang['mpf_flow_area']='የፍሰት ስፋት, A';
$ec_lang['mpf_pipe_area']='የቧንቧ ስፋት, A<sub>0</sub>';
$ec_lang['mpf_area_ratio']='አንጻራዊ ስፋት, A/A<sub>0</sub>';
$ec_lang['mpf_wetted_perimeter']='የረጠበ ዙሪያ, P<sub>w</sub>';
$ec_lang['mpf_hydraulic_radius']='ሃይድሮሊካዊ ራዲዩስ, R<sub>h</sub>';
$ec_lang['mpf_top_width']='የላይ ስፋት, T';
$ec_lang['mpf_froude_number']='Froude ቁጥር, Fr';
$ec_lang['mpf_shear_stress']='አማካይ ሺር ስትሬስ, τ';
$ec_lang['mpf_full_flow']='ሙሉ ፍሰት, Q<sub>0</sub>';
$ec_lang['mpf_full_flow_ratio']='ከሙሉ ፍሰት ጋር ያለ ጥምርታ, Q/Q<sub>0</sub>';
$ec_lang['mpf_note_1']='<dl><dt>ይህ <em>ወሰን የሌለው</em> ቧንቧ ውስጥ ያለ ፍሰት እና ጥልቀት ነው።</dt><dd>ፍሰቱን ወደ ቧንቧ ለማስገባት ከፍ ያለ የላይኛው ውሃ ጥልቀት ሊያስፈልግ ይችላል። የላይኛው ውሃ ጥልቀቱን ለማግኘት ቢያንስ 1.5 እጥፍ የፍጥነት ሄድ ጨምር፣ ወይም ለተለመደ culvert የላይኛው ውሃ ስሌቶች <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">የ2 ደቂቃ ትምህርቴን ይመልከቱ</a>፣ ከዩ.ኤስ. የፌዴራል ሀይዌይ አስተዳደር የተገኘ ነጻ የ culvert ፕሮግራም የሆነውን <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a> ተጠቅሞ።</dd>';
$ec_lang['mpf_sewer_ref']='<dl><dt>የፍሳሽ ማስወገጃ (sanitary sewer) እየነደፉ ነው?</dt><dd>ከ4 እስከ 96 ኢንች (ከ100 እስከ 2400 ሚሜ) ቧንቧ ጋር በ m/m፣ mm/m እና በመቶኛ የተሰጠውን <a target="_blank" href="/sewslope.php">አነስተኛ የፍሳሽ ማስወገጃ ቁልቁለት ሰንጠረዦችን</a>፣ እና የ<a target="_blank" href="/peakfact.php">እጅግ ዝቅተኛ ፍሰቶች ጫፍ ምክንያቶች</a> ጥናትን ይመልከቱ። ሁለቱም በእንግሊዝኛ ብቻ የቀረቡ ማጣቀሻ ሰነዶች ናቸው።</dd></dl>';
$ec_lang['mpf_solver_enter_positive_q']='አዎንታዊ ዒላማ Q ያስገቡ።';
$ec_lang['mpf_solver_no_solution']='ውጤት የለም፦ Q ከቧንቧው አቅም ይበልጣል y/d0 = 93.8% ላይ (Qmax = {qmax} በተመረጡት አሃዶች)።';
$ec_lang['mpf_solve_btn']='ፍታ';
$ec_lang['mpf_solve_for_flow']='ለፍሰት, Q =';
// Manning Pipe Head Loss. See mpf_ for missing text.
$ec_lang['mphl_main_menu']='Manning የቧንቧ ሄድ ኪሳራ';
$ec_lang['mphl_main_title']='ነፃ ኦንላይን Manning የቧንቧ ሄድ ኪሳራ ካልኩሌተር';
$ec_lang['mphl_main_desc']='Manning ቀመር ሄድ ኪሳራ ሙሉ ፍሰት ሲሰጥ';
$ec_lang['mphl_pipe_length']='ርዝመት፣ L';
$ec_lang['mphl_area']='ስፋት, A';
$ec_lang['mphl_total_junction_k']='ጥቃቅን (አካባቢያዊ) ኪሳራ ቅንጅት, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_short']='ኪሳራ ቅንጅት, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_tip']='ጥቃቅን (አካባቢያዊ) የኪሳራ ውሁድ ቁጥር፣ km። እነዚህ ኪሳራዎች የሚከሰቱት በቧንቧ መገናኛዎች፣ በመግቢያዎች፣ በመውጫዎች፣ በጠመዝማዛዎች እና በቫልቮች ላይ ነው — "ጥቃቅን" የሚለው ቃል የተለመደ ቢሆንም አሳሳች ነው፤ በአጭር መስመር ውስጥ ከግጭት ኪሳራዎች ጋር እኩል ሊሆኑ ወይም ሊበልጡ ይችላሉ። የተለመዱ k እሴቶች፦ ስለታም መግቢያ 0.5፣ እያንዳንዱ 45° ጠመዝማዛ 0.2–0.3፣ በር ቫልቭ (ሙሉ በሙሉ ክፍት) 0.1፣ የቢራቢሮ ቫልቭ 0.2፣ መውጫ (ወደ ማጠራቀሚያ ወይም ወደ ከባቢ አየር) 1.0። ጠቅላላ km ለማግኘት ሁሉንም ተያያዥ ዕቃዎች ደምር። ነባሪው 2.0 አንድ መግቢያ፣ አንድ መውጫ፣ እና ሁለት 45° ጠመዝማዛዎችን ይገምታል።';
$ec_lang['mphl_friction_slope']='የግጭት ቁልቁለት';
$ec_lang['mphl_friction_loss']='ግጭት ኪሳራ, h<sub>f</sub>';
$ec_lang['mphl_junction_loss']='ጥቃቅን (አካባቢያዊ) ኪሳራ, h<sub>m</sub>';
$ec_lang['mphl_total_loss']='ጠቅላላ ኪሳራ, h<sub>L</sub>';
$ec_lang['mphl_egl_1']='ዝቅ ባለ ፍሰት EGL';
$ec_lang['mphl_egl_2']='ወደ ላይ ባለ ፍሰት EGL';
$ec_lang['mphl_hgl_egl_tip']='ቧንቧው ከሃይድሮሊክ ደረጃ መስመር (HGL) በላይ በሚነሳበት ቦታ ይህ ውጤት ትክክለኛ ላይሆን ይችላል።';
$ec_lang['mphl_note_1']='<dl><dt>ይህ ማስያ በሁለቱ ጫፎች መካከል ያለውን የቧንቧ መገለጫ (ፕሮፋይል) አይቀርጽም።</dt><dd>HGL በማንኛውም ቦታ ከቧንቧው ጫፍ በታች ከሆነ፣ ይህ ስሌት ትክክለኛ ላይሆን ይችላል።</dd><dt>ለክፍት መግቢያ (culvert) ሁኔታ፣ የመግቢያ ቁጥጥር ሁኔታዎችን ማረጋገጥ ያስፈልጋል።</dt><dd>1. የወደ ላይ ባለ ፍሰት HGL ከወደ ላይ ባለ ፍሰት ተፈጥሯዊ ጥልቀት ፍሰት ከፍታ በላይ (እንዲሁም ከቧንቧው በላይ) መሆን አለበት።</dd><dd>2. የ culvert የላይኛው ውሃ ከወደ ላይ ባለ ፍሰት HGL ይልቅ በወደ ላይ ባለ ፍሰት EGL በተሻለ ይወከላል።</dd><dd>3. ለቀላል መደበኛ culvert የላይኛው ውሃ ስሌቶች <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">የ2 ደቂቃ ትምህርቴን</a> ይመልከቱ፣ ከዩ.ኤስ. የፌዴራል ሀይዌይ አስተዳደር የተገኘ ነጻ የ culvert ፕሮግራም የሆነውን <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a> ተጠቅሞ።</dd><dd>4. ይህ ገጽ የሚፈታው የውጤት ቁጥጥር (outlet control) ሁኔታን ብቻ ነው፦ ሙሉ ሆኖ የሚፈስ ቧንቧ፣ የታችኛው ውሃ ሁኔታዎች ሄዱን የሚወስኑበት። የ culvert ንድፍ ስራ የመግቢያ ቁጥጥር (inlet control) ወይም የውጤት ቁጥጥር (outlet control) እንደሚቆጣጠር መወሰን ነው፣ ስለዚህ ሁለቱም ሊሆኑ በሚችሉበት ጊዜ ሁሉ HY-8ን ተጠቀም።</dd></dl>';
// Manning Trapezoid. See mpf_ for missing text.
$ec_lang['mtc_menu']='Manning ትራፔዞይዳዊ ቦይ';
$ec_lang['mtc_main_title']='ነፃ ኦንላይን Manning ቀመር ትራፔዞይዳዊ ቦይ ካልኩሌተር';
$ec_lang['mtc_main_desc']='Manning ቀመር ወጥ ትራፔዞይዳዊ ቦይ ፍሰት በተሰጠ ቁልቁለት እና ጥልቀት';
$ec_lang['mtc_bottom_width']='የታች ስፋት, b';
$ec_lang['mtc_side_slope_1']='የጎን ቁልቁለት 1, z<sub>1</sub> (አግድም/ቁመት)';
$ec_lang['mtc_side_slope_2']='የጎን ቁልቁለት 2, z<sub>2</sub> (አግድም/ቁመት)';
$ec_lang['mtc_channel_slope']='የቦይ ቁልቁለት, S';
$ec_lang['mtc_flow_depth']='የፍሰት ጥልቀት, y';
$ec_lang['mtc_bend_angle']='<a target="_blank" href="riprap-bend-angle.png">የጥምዝ ማዕዘን, β</a><span class="ec-help" title="ለ ድንጋይ ሽፋን ስሌት። ንድፍ ለማግኘት አገናኙን ይከተሉ።"><span class="ec-tip">?</span></span>';
$ec_lang['mtc_sgrock']='<span class="ec-help" title="ከውሃ አንጻር ያለው ጥግግት። ለተፈጨ ድንጋይ በተለምዶ ≈ 2.65።">የድንጋይ ልዩ ስበት, sg <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_in']='የንድፍ የድንጋይ መጠን, D<sub>50</sub>';
$ec_lang['mtc_n_strickler']='n ከንድፍ የድንጋይ መጠን (የStrickler ዘዴ)';
// Edited by TGH 2026-09-07
$ec_lang['mtc_n_blodgett']='n ከንድፍ የድንጋይ መጠን (የBlodgett ዘዴ)';
$ec_lang['mtc_n_bathurst']='n ከንድፍ የድንጋይ መጠን (የBathurst ዘዴ)';
$ec_lang['mtc_n_pi']='n ከንድፍ የድንጋይ መጠን (P&I፣ የPhillips & Ingersoll ዘዴ)';
$ec_lang['mtc_blodgett_v_bathurst']='Blodgett በተቃራኒ Bathurst';
$ec_lang['mtc_pi_range_check']='P&I ክልል ማረጋገጫ';
$ec_lang['mtc_pi_ok']='d50 በ P&I ክልል ውስጥ';
$ec_lang['mtc_pi_ok_tip']='0.28–0.36 ft (Phillips & Ingersoll, 1998)';
$ec_lang['mtc_not_applicable']='አይመለከትም';
$ec_lang['mtc_pi_out_of_range']='ከክልል ውጪ';
$ec_lang['mtc_pi_tip']='ይህ ቀመር ከተገኘበት 0.28–0.36 ft የመረጃ ክልል ውጪ ግምት እየተደረገ ነው — እንደ ግምታዊ ማጣሪያ እንጂ እንደ ንድፍ መሰረት አይያዝ';
$ec_lang['mtc_d50_bottom']='<span class="ec-help" title="በIsbash (1936) እና Maricopa County, Arizona, US. መሠረት">የሚፈለግ የታች ማዕዘናዊ የድንጋይ መጠን, D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z1']='<span class="ec-help" title="በIsbash (1936) እና Maricopa County, Arizona, US. መሠረት">የሚፈለግ የጎን ቁልቁለት 1 ማዕዘናዊ የድንጋይ መጠን, D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z2']='<span class="ec-help" title="በIsbash (1936) እና Maricopa County, Arizona, US. መሠረት">የሚፈለግ የጎን ቁልቁለት 2 ማዕዘናዊ የድንጋይ መጠን, D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
// Edited by TGH 2026-09-07
$ec_lang['mtc_d50_mra']='<span class="ec-help" title="በMaynord, Ruff, and Abt (1989) መሠረት። በመዞሪያ ላይ ድንጋዩ እንደ California Division of Highways (1970) በአማካይ ፍጥነት 4/3 የመዞሪያ ፍጥነት ይለካል፤ የMaynord ራሱ 1.5 ለተፈጥሮ ቻናሎች ይሠራል።">የሚፈለግ ማዕዘናዊ የድንጋይ መጠን, D<sub>50</sub> (Maynord, Ruff, and Abt 1989) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_searcy']='የሚፈለግ ማዕዘናዊ የድንጋይ መጠን, D<sub>50</sub> (Searcy 1967)';
$ec_lang['mtc_vel_ok']='ፍጥነቱ ለወጥ ፍሰት ግምቶች ምክንያታዊ ነው።';
$ec_lang['mtc_vel_low']='ፍጥነቱ ዝቅ ያለ ነው - የደለል አደጋ አለ።';
$ec_lang['mtc_vel_high']='ፍጥነቱ ከፍተኛ ነው፤ ተጨባጭ ላይሆን ይችላል፤ የቦዩን ሽፋን ሸርሸራ፣ በጥምዞች ላይ የሚያስፈልገውን ተጨማሪ ጥልቀት እና በስፋፊዎች ወይም እንቅፋቶች ላይ የሚጠፋውን ኃይል ያረጋግጡ።';
$ec_lang['mtc_iteration_tip']='ለታለመው ፍሰት ወጥ የድንጋይ መጠን በራስ-ሰር ለማግኘት የሻካሪነት አማራጭ (B/B ለBlodgett–Bathurst ይመከራል) እና የድንጋይ መጠን አማራጭ (Isbash ይመከራል) ይምረጡ። ሙሉውን ዘዴ ከታች ባሉት ማስታወሻዎች ይመልከቱ። ድግግሞሹን ለመዝለል የራስዎን የሻካሪነት ዋጋ ያስገቡ (መመሪያ ለማግኘት አገናኙን ይከተሉ) እና የድንጋይ መጠንን ችላ ይበሉ።';
$ec_lang['mtc_note_1']='<dl><dt>አውቶማቲክ የድንጋይ መጠንና የሻካሪነት ንድፍ ድግግሞሽ</dt><dd>የሻካሪነት አማራጭ (B/B ለBlodgett–Bathurst ይመከራል) እና የንድፍ የድንጋይ መጠን አማራጭ (Isbash ይመከራል) ይምረጡ። የሚፈለገውን ፍሰት በወጥ የድንጋይ መጠን ለማግኘት ጥልቀቱን እና የድንጋይ መጠን የደህንነት ሁኔታን ያስተካክሉ። ግቤት በቀየሩ ቁጥር ካልኩሌተሩ እነዚህን ደረጃዎች ይደግማል፦ 1. ሻካሪነት ከንድፍ የድንጋይ መጠን ይሰላል። 2. ከመረጡት ዘዴ የተገኘው የሻካሪነት ዋጋ ወደ ሻካሪነት ግቤት ይገለበጣል። 3. የቦይ ፍሰት እና የሚፈለገው የድንጋይ መጠን ይሰላሉ። 4. የንድፍ የድንጋይ መጠን ይስተካከላል። 5. በንድፍ የድንጋይ መጠን ላይ ያለው ስህተት እጅግ አነስተኛ እስኪሆን ድረስ ደረጃዎቹ ይደገማሉ።</dd><dt>መሠረታዊ ካልኩሌተር (ያለ ድግግሞሽ)</dt><dd>የሚፈልጉትን የሻካሪነት ዋጋ ያስገቡ። የንድፍ የድንጋይ መጠን ግቤት ቦታን ችላ ይበሉ።</dd></dl>';
$ec_lang['mtc_note_2_term']='የፍጥነት ምርመራ';
$ec_lang['mtc_note_2_def']='ከፍተኛ ፍጥነት ከሚገኝ ቁልቁለት ከፍተኛ ልዩ ሃይልን ያሳያል። ያ ሃይል በስፋፊዎች፣ ጥምዞች ወይም እንቅፋቶች ላይ በፍጥነት ሊጠፋ ይችላል። ይህ ለቦታው ምክንያታዊ መሆኑን ያረጋግጡ።';
$ec_lang['mtc_solver_no_solution']='በእነዚህ የቦዮ ግቤቶች ለተሰጠው Q መፍትሔ አልተገኘም።';
// Weir Flow Simple
$ec_lang['ws_main_menu']='ቀላል ዊር ፍሰት';
$ec_lang['ws_main_title']='ነፃ ኦንላይን ቀላል ሰፊ-ጫፍ ዊር ፍሰት ካልኩሌተር';
$ec_lang['ws_main_desc']='ቀላል ሰፊ-ጫፍ ዊር ፍሰት ካልኩሌተር';
$ec_lang['ws_weirLength']='የዊር ርዝመት, L';
$ec_lang['ws_headWaterHeight']='<span class="ec-help" title="በአንድ አሃድ የውሃ ክብደት የሚሰላ ኃይል — የውሃ አምድ ቁመት እንጂ ግፊት አይደለም">ሄድ, h <span class="ec-tip">?</span></span>';
$ec_lang['ws_weirCoefficient']='የዊር ቅንጅት, C<sub>w</sub>';
$ec_lang['ws_notes_heading']='ማስታወሻዎች';
$ec_lang['ws_notes_we_term']='የዊር እኩልታ';
// Weir Flow Irregular. See ws_ for missing text.
$ec_lang['wi_menu']='መደበኛ ያልሆነ ዊር ፍሰት';
$ec_lang['wi_main_title']='ነፃ ኦንላይን ክፍልፋይ፣ ተለዋዋጭ ጥልቀት፣ መደበኛ ያልሆነ ዊር ፍሰት ካልኩሌተር';
$ec_lang['wi_main_desc']='መደበኛ ያልሆነ ዊር ፍሰት ካልኩሌተር';
$ec_lang['wi_weirPoints']='ዊር ነጥቦች';
$ec_lang['wi_pondingHeight']='የኩሬ ውሃ ከፍታ';
$ec_lang['wi_incrementalFlow']='ተጨማሪ ፍሰት';
$ec_lang['wi_cumulativeFlow']='ድምር ፍሰት';
$ec_lang['wi_notes_we_def']='q = ርዝመት = 0 ከሆነ 0፤ አለበለዚያ ቁልቁለት = 0 ከሆነ cw*ርዝመት*d<sub>0</sub><sup>1.5</sup>፤ አለበለዚያ cw/(2.5*ቁልቁለት) * (d<sub>0</sub><sup>2.5</sup> - d<sub>1</sub><sup>2.5</sup>)፣ እዚህ ላይ d<sub>1</sub> እና d<sub>0</sub> ሁልጊዜ አዎንታዊ ወይም ዜሮ ናቸው';
// Orifice Flow
$ec_lang['or_main_menu']='ቀዳዳ ፍሰት';
$ec_lang['or_main_title']='ነፃ ኦንላይን ቀዳዳ ፍሰት ካልኩሌተር';
$ec_lang['or_main_desc']='ቀዳዳ ፍሰት — ነፃ ወይም የተጠለቀ';
$ec_lang['or_shape_circular']='ክብ';
$ec_lang['or_shape_rectangular']='አራት ማዕዘን';
$ec_lang['or_diameter']='<span class="ec-help" title="ክብ ከሆነ ዲያሜትር፤ አራት ማዕዘን ከሆነ ቁመት">ዲያሜትር ወይም ቁመት, D <span class="ec-tip">?</span></span>';
$ec_lang['or_width']='<span class="ec-help" title="ለአራት ማዕዘን ቅርጽ ክፍት ቦታዎች ብቻ">ስፋት, W <span class="ec-tip">?</span></span>';
$ec_lang['or_invert']='<span class="ec-help" title="የክፍት ቦታው የግርጌ ወለል">የግርጌ ከፍታ <span class="ec-tip">?</span></span>';
$ec_lang['or_hwe']='የላይ ዳርቻ ከፍታ';
$ec_lang['or_twe']='የወረድ ዳርቻ ከፍታ';
$ec_lang['or_cd']='የፍሰት ቅንጅት, C<sub>d</sub>';
$ec_lang['or_centroid_elev']='የማዕከል ከፍታ';
$ec_lang['or_head']='<span class="ec-help" title="በአንድ አሃድ የውሃ ክብደት የሚሰላ ኃይል — የውሃ አምድ ቁመት እንጂ ግፊት አይደለም">ውጤታማ ሄድ, h <span class="ec-tip">?</span></span>';
$ec_lang['or_area']='የክፍት ቦታ ስፋት, A';
$ec_lang['or_regime']='የቀዳዳ አገዛዝ ማረጋገጫ';
$ec_lang['or_regime_valid']='ነፃ ፍሰት';
$ec_lang['or_regime_submerged']='የተጠለቀ ቀዳዳ';
$ec_lang['or_regime_submerged_tip']='TWE ከማዕከል በላይ ነው — የቀዳዳ አገዛዝ አሁንም ትክክል ነው';
$ec_lang['or_regime_warn']='ከቀዳዳ አገዛዝ ውጪ';
$ec_lang['or_regime_warn_tip']='የላይ ዳርቻ ውሃ ከክፍት ቦታው ጫፍ (የላይኛው፣ ከፍተኛው ውስጠኛ ነጥብ) በታች ነው';
$ec_lang['or_regime_twe_above_hwe']='ግቤቶቹን ያረጋግጡ';
$ec_lang['or_regime_twe_above_hwe_tip']='የወረድ ዳርቻ ውሃ (TWE) ከላይ ዳርቻ ውሃ (HWE) በላይ ነው';
$ec_lang['or_notes_1_term']='የቀዳዳ እኩልታ';
$ec_lang['or_notes_1_def']='Q = C<sub>d</sub> × A × √(2gh)። ለነፃ ፍሰት፦ h = HWE − ማዕከል። ለተጠለቀ ፍሰት (TWE ከግርጌ በላይ ሲሆን)፦ h = HWE − TWE።';
$ec_lang['or_notes_2_term']='የቀዳዳ አገዛዝ';
$ec_lang['or_notes_2_def']='የቀዳዳ ፍሰት እኩልታዎች የላይ ዳርቻ ውሃ ወለሉ ከክፍት ቦታው ጫፍ (ላይኛው ክፍል) በላይ ሲሆን ይሠራሉ። የላይ ዳርቻ ውሃ ከጫፉ በታች ሲሆን ግን የዊር እኩልታ ተጠቀም።';
$ec_lang['or_notes_3_term']='የፍሰት ቅንጅት';
$ec_lang['or_notes_3_def']='C<sub>d</sub> ለሹል-ጫፍ ቀዳዳዎች ከ0.60 እስከ 0.65 አካባቢ ይደርሳል። ክብ ወይም ወደ ውስጥ ዘልቀው የገቡ (re-entrant) መግቢያዎች ግን የተለያዩ ዋጋዎችን ይጠቀማሉ። ለተጨማሪ መመሪያ <a target="_blank" href="https://www.engineeringtoolbox.com/orifice-nozzle-venturi-d_590.html">Engineering Toolbox</a> ወይም የHEC-RAS Hydraulic Reference Manual ይመልከቱ።';
$ec_lang['or_notes_4_term']='መጠለቅ';
$ec_lang['or_notes_4_def']='TWE ከክፍት ቦታው ግርጌ (invert) በላይ ሲሆን ይህ ካልኩሌተር በራስ-ሰር h = HWE − TWE የተጠለቀ ቀዳዳ እኩልታን ይጠቀማል። TWE ከግርጌው ጋር እኩል ወይም ከዚያ ዝቅ ሲል ግን ነፃ ፍሰት ተብሎ ተወስዶ h = HWE − ማዕከል ይሰላል።';
// Micro-Hydro Power
$ec_lang['mhp_main_menu']='ማይክሮ-ሃይድሮ ኃይል';
$ec_lang['mhp_main_title']='ነፃ የመስመር ላይ ማይክሮ-ሃይድሮ ኃይል ካልኩሌተር';
$ec_lang['mhp_main_desc']='የወንዝ-ፍሰት ማይክሮ-ሃይድሮ ኃይል ውፅዓት ካልኩሌተር';
$ec_lang['mhp_gross_head']='ጠቅላላ ሄድ፣ H<sub>gross</sub>';
$ec_lang['mhp_diameter']='<span class="ec-help" title="የግፊት ቧንቧ (የአቅርቦት ቧንቧ) ዲያሜትር">የግፊት ቧንቧ ዲያሜትር፣ D <span class="ec-tip">?</span></span>';
$ec_lang['mhp_efficiency']='የሃይል ማመንጫ ብቃት፣ η (0–1)';
$ec_lang['mhp_vel_check']='የፍጥነት ምርመራ';
$ec_lang['mhp_hl_check']='ሄድ ኪሳራ ምርመራ';
$ec_lang['mhp_hnet']='ተጣራ ሄድ፣ H<sub>net</sub>';
$ec_lang['mhp_power']='የሃይል ውጤት፣ P';
$ec_lang['mhp_annual_kwh']='P እንደ ዓመታዊ ሃይል';
$ec_lang['mhp_vel_low']='ፍጥነቱ ዝቅተኛ ነው፤ የደለል መከማቸት እና የአየር መግባት አደጋ አለ።';
$ec_lang['mhp_vel_high']='ፍጥነቱ ከፍተኛ ነው፤ የሽግግር ኪሳራዎችን፣ የሚገኘውን ኃይል እና የውሃ መዶሻን ያረጋግጡ።';
$ec_lang['mhp_vel_ok_short']='ጥሩ';
$ec_lang['mhp_vel_high_short']='ከፍተኛ';
$ec_lang['mhp_vel_low_short']='ዝቅተኛ';
$ec_lang['mhp_vel_ok_tip']='ፍጥነቱ ለግፊት ቧንቧ ንድፍ ውጤታማ ክልል ውስጥ ነው።';
$ec_lang['mhp_hl_ok_tip']='የሄድ ኪሳራ ከጠቅላላ ሄድ ከ10% በታች ነው። ይህ የቧንቧ መጠን ኢኮኖሚያዊ ነው።';
$ec_lang['mhp_hl_warn_tip']='የሄድ ኪሳራ ከጠቅላላ ሄድ ከ10% በላይ ነው። ትልቅ ቧንቧ ያስቡ።';
$ec_lang['mhp_hl_bad_tip']='የሄድ ኪሳራ ከጠቅላላ ሄድ ከ20% በላይ ነው። የቧንቧውን መጠን ይቀይሩ።';
$ec_lang['mhp_notes_1_term']='ሄድ ኪሳራ';
$ec_lang['mhp_notes_1_def']='ጠቅላላ የግፊት ቧንቧ (የአቅርቦት ቧንቧ) ኪሳራ h<sub>L</sub> = h<sub>f</sub> + h<sub>m</sub> ሲሆን፣ h<sub>f</sub> = f(L/D)(v²/2g) የዳርሲ-ዋይስባክ ግጭት ኪሳራ ነው፣ h<sub>m</sub> = k<sub>m</sub>·v²/2g ደግሞ መግቢያ፣ መታጠፊያ እና ቫልቮችን ይሸፍናል። ተጣራ ሄድ H<sub>net</sub> = H<sub>gross</sub> − h<sub>L</sub>.';
$ec_lang['mhp_notes_2_term']='ፍጥነት';
$ec_lang['mhp_notes_2_def']='ፍጥነቱ ካለው ውድቀት (ጠብታ) እና ከቧንቧ ዋጋ አንጻር ምክንያታዊ መሆኑን ያረጋግጡ። እጅግ ዝቅተኛ ፍጥነት ቧንቧው ከመጠን በላይ ትልቅ መሆኑን ሊያመለክት ይችላል፤ እጅግ ከፍተኛ ፍጥነት ደግሞ የግጭት ኪሳራን እና የውሃ መዶሻ (water hammer) አደጋን ይጨምራል።';
$ec_lang['mhp_notes_3_term']='የሄድ ኪሳራ ዒላማ';
$ec_lang['mhp_notes_3_def']='ከጠቅላላ ሄድ ከ10% በታች የሆነ የፔንስቶክ (የአቅርቦት ቧንቧ) ኪሳራ በአጠቃላይ ኢኮኖሚያዊ ነው። በቧንቧ ዋጋና በጠፋ ኃይል መካከል ያለው ምርጥ ሚዛን ኤሌክትሪክ በጣም ውድ በሆነበት ጊዜ ብዙውን ጊዜ በ4–6% አካባቢ ይወድቃል።';
$ec_lang['mhp_notes_6_term']='ብቃት';
$ec_lang['mhp_notes_6_def']='ለማይክሮ-ሃይድሮ ስርዓቶች ተለምዷዊ ለሆኑ Pelton እና cross-flow ተርባይኖች፣ ዓይነተኛ የሃይል ማመንጫ ብቃት η ከ0.70 እስከ 0.85 ይደርሳል። እንደ መጠንቀቅ የተሞላ የመጀመሪያ ግምት 0.75ን ይጠቀሙ።';
$ec_lang['mhp_notes_7_term']='ዓመታዊ ሃይል';
$ec_lang['mhp_notes_7_def']='ዓመታዊ ሃይል ያለማቋረጥ ሙሉ-ፍሰት ስራ (8760 ሰዓት/ዓመት) እንዳለ ይገምታል። ትክክለኛው ምርት በወቅታዊ የፍሰት ልዩነት፣ የጥገና ማቆሚያ ጊዜ እና የጭነት መጠን ምክንያት ያንሳል።';

// Orifice Drain Time
$ec_lang['odt_main_menu']='ኩሬና ታንክ ፍሳሽ ጊዜ';
$ec_lang['odt_main_title']='ነፃ ኦንላይን ኩሬ፣ ቤዝን እና ታንክ ፍሳሽ ጊዜ ካልኩሌተር (ቀዳዳ)';
$ec_lang['odt_main_desc']='ኩሬ፣ ቤዝን ወይም ታንክ ፍሳሽ ጊዜ — የቀዳዳ መውጫ፣ ኮኒካዊ መጠን ዘዴ';
$ec_lang['odt_h1_elev']='የጀምር የውሃ ወለል ከፍታ';
$ec_lang['odt_a1']='የጀምር ስፋት, A<sub>1</sub>';
$ec_lang['odt_h2_elev']='የማብቂያ የውሃ ወለል ከፍታ';
$ec_lang['odt_a0']='በቀዳዳ ከፍታ ያለው ስፋት, A<sub>0</sub>';
$ec_lang['odt_a_ending']='<span class="ec-help" title="ከኮኒካዊ ሞዴል በማብቂያ ከፍታ ተሰልቶ የተገኘ">የማብቂያ ስፋት, A<sub>2</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_h2_check']='የማብቂያ ከፍታ ማረጋገጫ';
$ec_lang['odt_h2_ok']='የማብቂያ ከፍታ ከቀዳዳው ጫፍ በላይ';
$ec_lang['odt_h2_warn']='የማብቂያ ከፍታ ከቀዳዳው ጫፍ ወይም ከዚያ በታች';
$ec_lang['odt_h2_warn_tip']='የቀዳዳው ጫፍ = ማዕከል + D/2';
$ec_lang['odt_d']='<span class="ec-help" title="ዲያሜትር (ክብ ከሆነ) ወይም ቁመት (አራት ማዕዘን ከሆነ)">የቀዳዳ D <span class="ec-tip">?</span></span>';
$ec_lang['odt_w']='<span class="ec-help" title="ለአራት ማዕዘን ቅርጽ ብቻ">የቀዳዳ ስፋት, W <span class="ec-tip">?</span></span>';
$ec_lang['odt_t_sec']='ፍሳሽ ጊዜ (ሰከንዶች)';
$ec_lang['odt_t_min']='ፍሳሽ ጊዜ (ደቂቃዎች)';
$ec_lang['odt_t_hr']='ፍሳሽ ጊዜ (ሰዓታት)';
$ec_lang['odt_t_day']='ፍሳሽ ጊዜ (ቀናት)';
$ec_lang['odt_notes_1_term']='ቀመር';
$ec_lang['odt_notes_1_def']='t = √H<sub>1</sub> / (C<sub>d</sub> A<sub>or</sub> √(2g)) × (2A<sub>x</sub>/5 + 8√(A<sub>x</sub>A<sub>0</sub>)/15 + 16A<sub>0</sub>/15) ከሄድ H እስከ ቀዳዳ ድረስ ያለውን የፍሳሽ ጊዜ ይሰጣል። ፍሳሽ ጊዜ = t(H<sub>1</sub>,A<sub>1</sub>,A<sub>0</sub>) − t(H<sub>2</sub>,A<sub>2</sub>,A<sub>0</sub>)፣ እዚህ ላይ H<sub>1</sub> = የጀምር ከፍታ − የቀዳዳ ከፍታ፣ H<sub>2</sub> = የማብቂያ ከፍታ − የቀዳዳ ከፍታ።';
$ec_lang['odt_notes_2_term']='ዘዴ';
$ec_lang['odt_notes_2_def']='ኮኒካዊ መጠን ዘዴ ኩሬውን ወይም ቤዝኑን ከጀምር ስፋት A<sub>1</sub> (በመጀመሪያው የውሃ ወለል) እስከ ስፋት A<sub>0</sub> (በቀዳዳው ማዕከል ከፍታ) ድረስ እንደ ኮኒካዊ ክፍል አድርጎ ያሞዳል። A<sub>2</sub>፣ ማለትም የኩሬው ስፋት በማብቂያ ከፍታ፣ ከ A<sub>1</sub> እና A<sub>0</sub> በኮኒካዊ ክፍል ሞዴል ተሰልቶ ይገኛል። ከጀምር እስከ ማብቂያ ከፍታ ያለው የፍሳሽ ጊዜ ከ H<sub>1</sub> እስከ ቀዳዳ ካለው ጠቅላላ የፍሳሽ ጊዜ ከ H<sub>2</sub> እስከ ቀዳዳ ከቀረው የፍሳሽ ጊዜ ሲቀነስ እኩል ይሆናል።';
$ec_lang['odt_h1']='<span class="ec-help" title="የጀምር የውሃ ወለል ከፍታ ሲቀነስ የቀዳዳው ማዕከል ከፍታ">የጀምር ሄድ, H<sub>1</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_q_max']='ከፍተኛ ፍሰት, Q<sub>max</sub>';
$ec_lang['odt_vol']='የፈሰሰ መጠን';
$ec_lang['odt_sketch_start']='ጅምር';
$ec_lang['odt_sketch_end']='ፍጻሜ';
// Contact us.

// Irrigation
// Drip / Sprinkler Application Rate
$ec_lang['ip_se']='የኤሚተር ክፍተት, S<sub>e</sub>';
$ec_lang['ip_sl']='የላተራል ክፍተት, S<sub>l</sub>';
$ec_lang['ip_n_e']='ኤሚተሮች በላተራል, n<sub>e</sub>';
$ec_lang['ip_n_l']='ላተራሎች በዞን, n<sub>l</sub>';
$ec_lang['ip_d']='ዒላማ የልፍፍ ጥልቀት, d';
$ec_lang['ip_a_e']='በአንድ ኤሚተር ስፋት, A<sub>e</sub>';
$ec_lang['ip_pr']='የልፍፍ መጠን, PR';
$ec_lang['ip_q_lat']='ፍሰት በላተራል, Q<sub>lat</sub>';
$ec_lang['ip_q_sys']='የዞን ፍሰት, Q<sub>zone</sub>';
$ec_lang['ip_t_run']='የስራ ጊዜ (ሰዓታት)';
// Canal Seepage / Conveyance Efficiency. Prefix cs_.
$ec_lang['cs_main_menu']='የቦይ ዘልቆ ማለፍ';
$ec_lang['cs_main_title']='ነፃ ኦንላይን የቦይ ዘልቆ ማለፍ ኪሳራና የቦይ ማጓጓዝ ብቃት ካልኩሌተር';
$ec_lang['cs_main_desc']='የቦይ ዘልቆ ማለፍ ኪሳራና የቦይ ማጓጓዝ ብቃት — የመግቢያ-መውጫ ዘዴ';
$ec_lang['cs_Q_in']='መግቢያ ፍሰት, Q<sub>in</sub>';
$ec_lang['cs_Q_out']='መውጫ ፍሰት, Q<sub>out</sub>';
$ec_lang['cs_L']='የክፍል ርዝመት, L';
$ec_lang['cs_Q_loss']='የዘልቆ ማለፍ ኪሳራ መጠን, Q<sub>loss</sub>';
$ec_lang['cs_loss_check']='የልኬት ማረጋገጫ';
$ec_lang['cs_pct_loss']='የጠፋው ክፍልፋይ';
$ec_lang['cs_Ec']='የቦይ ማጓጓዝ ብቃት, E<sub>c</sub>';
$ec_lang['cs_Ec_check']='የብቃት ደረጃ';
$ec_lang['cs_Vol_day']='በቀን የሚጠፋ መጠን';
$ec_lang['cs_Vol_year']='በዓመት የሚጠፋ መጠን';
$ec_lang['cs_Q_loss_per_L']='በአሃድ ርዝመት ኪሳራ, Q<sub>loss</sub>/L';
$ec_lang['cs_water_value']='የውሃ ዋጋ';
$ec_lang['cs_lining_cost']='የሽፋን ወጪ';
$ec_lang['cs_Ec_target']='<span class="ec-help" title="ከሽፋን በኋላ ያለው ዒላማ የቦይ ማጓጓዝ ብቃት፤ ክፍልፋይ 0–1">የሽፋን ዒላማ, E<sub>c,target</sub> <span class="ec-tip">?</span></span>';
$ec_lang['cs_lining_area']='የሽፋን ስፋት, L × P<sub>w</sub>';
$ec_lang['cs_annual_value_lost']='ዓመታዊ የጠፋ ዋጋ';
$ec_lang['cs_annual_value_recovered']='ዓመታዊ የተመለሰ ዋጋ';
$ec_lang['cs_lining_total_cost']='ጠቅላላ የሽፋን ወጪ';
$ec_lang['cs_payback_years']='<span class="ec-help" title="ቀላል የመመለሻ ጊዜ = ጠቅላላ የሽፋን ወጪ ÷ ዓመታዊ የተመለሰ ዋጋ">የመመለሻ ጊዜ <span class="ec-tip">?</span></span>';
$ec_lang['cs_loss_positive']='Q<sub>in</sub> > Q<sub>out</sub> — ዘልቆ ማለፍ ተገኝቷል';
$ec_lang['cs_loss_zero']='Q<sub>in</sub> = Q<sub>out</sub> — የሚለካ ኪሳራ የለም';
$ec_lang['cs_loss_negative']='Q<sub>out</sub> > Q<sub>in</sub> — ልኬቶቹን ያረጋግጡ';
$ec_lang['cs_Ec_good']='ጥሩ — E<sub>c</sub> ≥ 80%';
$ec_lang['cs_Ec_fair']='መካከለኛ — E<sub>c</sub> 60–80%';
$ec_lang['cs_Ec_poor']='ደካማ — E<sub>c</sub> < 60%';
$ec_lang['cs_notes_1_def']='የመግቢያ-መውጫ ዘዴ ዘልቆ ማለፍን የሚገምተው ፍሰትን በቦይ ክፍል ራስጌና ጫፍ ላይ በመለካት ነው: Q<sub>loss</sub> = Q<sub>in</sub> − Q<sub>out</sub>። የቦይ ማጓጓዝ ብቃት E<sub>c</sub> = Q<sub>out</sub> / Q<sub>in</sub>። ዓመታዊው መጠን ያለማቋረጥ ሙሉ-ፍሰት ስራ እንደሚካሄድ ይገምታል፤ ትክክለኛው ኪሳራ ለወቅታዊ ወይም ከፊል-ፍሰት ቦዮች ያነሰ ይሆናል።';
$ec_lang['cs_notes_2_term']='የብቃት ደረጃዎች';
$ec_lang['cs_notes_2_def']='ዓይነተኛ ያልተሸፈኑ የምድር ቦዮች: E<sub>c</sub> = 60–80%። በደንብ የተጠበቁ የምድር ቦዮች: 75–85%። በኮንክሪት የተሸፈኑ ቦዮች: 90–98%። ከመግቢያ ፍሰቱ 30% በላይ የሆነ ዘልቆ ማለፍ ኪሳራ ብዙ ጊዜ የሽፋን ኢንቨስትመንትን ያጸድቃል። (USBR, FAO)';
$ec_lang['cs_notes_3_term']='የሽፋን መመለሻ';
$ec_lang['cs_notes_3_def']='የውሃ ዋጋንና የሽፋን ወጪን በማንኛውም ወጥ ምንዛሬ ያስገቡ። የሽፋን ስፋት = የክፍል ርዝመት × የተረጠቀ ዙሪያ — በተለካው የፍሰት ጥልቀት ላይ ያለው የቦይ መስቀለኛ ክፍል የተረጠቀ ዙሪያ (የታችኛው ስፋት ከሁለቱም የተረጠቁ ጎኖች ጋር)። የሚመለሰው ዓመታዊ ዋጋ የተሸፈነው ቦይ ዒላማ E<sub>c</sub>ን ያለማቋረጥ እንደሚያሳካ ይገምታል። ለወቅታዊ ቦዮች ወይም ሽፋኑ ዒላማ ብቃቱን ካላሳካ ትክክለኛው የመመለሻ ጊዜ ይረዝማል።';
$ec_lang['cs_notes_4_def']='USBR <em>Water Measurement Manual</em>, 3ኛ እትም (2001)። FAO Irrigation and Drainage Paper 57 (1999)።';
// About
$ec_lang['about_main_menu']='ስለ';
$ec_lang['install_main_menu']='ጫን';
$ec_lang['install_main_title']='EngCalcs ይጫኑ';
$ec_lang['install_main_desc']='ያለኢንተርኔት ለመጠቀም ወደ መሳሪያዎ ያክሉ';
$ec_lang['install_intro']='EngCalcs ፕሮግረሲቭ ዌብ አፕሊኬሽን (PWA) ነው። አንዴ ከተጫነ በኋላ፣ ሁሉም ማስያ መሳሪያዎች ያለ ኢንተርኔት ግንኙነት ሙሉ በሙሉ ይሠራሉ።';
$ec_lang['install_android_heading']='Android (Chrome)';
$ec_lang['install_android_steps_html']='<li>ማንኛውንም የማስያ ገጽ በChrome ይክፈቱ።</li><li>ከላይ ባለው የአሰሳ አሞሌ ላይ ያለውን <strong>⬇ ጫን</strong> የሚለውን ቁልፍ ይንኩ፣ ወይም የአሳሽ ምናሌውን (⋮) ይንኩና <strong>ወደ መነሻ ገጽ አክል</strong> የሚለውን ይምረጡ።</li><li>በሚታየው መልእክት ላይ <strong>ጫን</strong> የሚለውን ይንኩ።</li><li>EngCalcs በመነሻ ገጽዎ ላይ ይታያል እንዲሁም ያለ ኢንተርኔት ይሠራል።</li>';
$ec_lang['install_now_btn']='⬇ አሁን ጫን';
$ec_lang['install_prompt_unavailable']='የመጫኛ መልእክት አልተገኘም — በምትኩ የአሳሽዎን ምናሌ ይጠቀሙ።';
$ec_lang['install_ios_heading']='iOS (Safari)';
$ec_lang['install_ios_steps_html']='<li>ማንኛውንም የማስያ ገጽ በSafari ይክፈቱ።</li><li>የ<strong>አጋራ</strong> ቁልፍን ይንኩ (ወደ ላይ ቀስት ያለው ሳጥን)።</li><li>ወደ ታች ይሸብልሉና <strong>ወደ መነሻ ገጽ አክል</strong> የሚለውን ይንኩ።</li><li><strong>አክል</strong> የሚለውን ይንኩ። EngCalcs በመነሻ ገጽዎ ላይ ይታያል።</li>';
$ec_lang['install_ios_note']='በiOS ላይ፣ መጫን ሁልጊዜ የአጋራ ምናሌን ይጠቀማል — ራስ-ሰር የመጫኛ መልእክት የለም።';
$ec_lang['install_desktop_heading']='ዴስክቶፕ (Chrome / Edge)';
// Edited by TGH 2026-09-07
$ec_lang['install_desktop_steps_html']='<li>ማንኛውንም የማስያ ገጽ ይክፈቱ።</li><li>በአሳሹ የአድራሻ አሞሌ ላይ ያለውን <strong>የመጫኛ ምልክት</strong>ን (⊕ ወይም የኮምፒዩተር ምልክት) ይጫኑ፣ ወይም የአሳሽ ምናሌውን ከፍተው <strong>EngCalcs ጫን…</strong> የሚለውን ይምረጡ።</li><li><strong>ጫን</strong> የሚለውን ይጫኑ። EngCalcs እንደ ራሱን የቻለ የመተግበሪያ መስኮት ይከፈታል።</li>';
$ec_lang['install_firefox_heading']='Firefox / ሌሎች አሳሾች';
$ec_lang['install_firefox_body']='አሳሹ የመጫኛ አማራጭ ካላቀረበ፣ ማስያ መሳሪያዎቹን በአሳሹ ውስጥ እንደተለመደው ይጠቀሙ። ከመጀመሪያው ጉብኝት በኋላ ገጾቹ ያለ ኢንተርኔት ለመጠቀም በራስ-ሰር ይቀመጣሉ። Firefox በዴስክቶፕ ላይ የተለመደው ሁኔታ ነው።';
$ec_lang['install_cached_heading']='ምን ይቀመጣል';
$ec_lang['install_cached_body']='EngCalcs ን ለመጀመሪያ ጊዜ ሲጭኑ፣ ሁሉም የማስያ ገጾችና አጋዥ ፋይሎቻቸው (ስክሪፕቶች፣ ስታይሎች) በራስ-ሰር በመሳሪያዎ ላይ ይቀመጣሉ። ከዚያ በኋላ፣ ሁሉም ነገር ያለ ኢንተርኔት ግንኙነት ይሠራል። የቋንቋ ምርጫዎ ካለፈው የመስመር ላይ ጉብኝትዎ ይታወሳል።';
$ec_lang['contact_main_menu']='አግኙን';
$ec_lang['about_main_title']='ስለ HawsEDC የምህንድስና ካልኩሌተሮች';
$ec_lang['about_main_desc']='ተልዕኮ፣ ነጻ ሶፍትዌር እና አስተዋጽዖ';
// Edited by TGH 2026-09-07
$ec_lang['about_body_html']='<h3>ተልዕኮ</h3><p>የ HawsEDC ምህንድስና ካልኩሌተሮች ከ2010 ጀምሮ በመስመር ላይ በነጻ ቀርበዋል። በዓለም ዙሪያ ላሉ መሐንዲሶችና የሜዳ ሠራተኞች ለማገልገል ናቸው — በተለይ ውሃ እጥረት፣ ሀብት ውስንነት ወይም ዝቅተኛ አገልግሎት ባለበት አካባቢ ለሚሰሩ። እነዚህ መሳሪያዎች ሰፊ ሰብዓዊ ተልዕኮ አካል ናቸው፡ ለእያንዳንዱ ሰው በጣም ተግባራዊ እና ውጤታማ በሆነ መንገድ መናገር — <a target="_blank" href="https://tomsthird.blogspot.com/2026/10/why-engineering-calculator-needs-to.html">ለዘለዓለም የተወደዱ እና የሚቀሩ መሆናቸውን፣ ምንም ነገር ሊፈሩ አለመሆናቸውን</a>፣ እና ሁሉንም ነገር ሊያበላሹ አለመሆናቸውን።</p><p>ካልኩሌተሮቹ ተሽከርካሪው ናቸው። ዓላማው ስቃይ የሌለው ዓለም ነው።</p><h3>ነጻ ክፍት ምንጭ ፍቃድ</h3><p>ሁሉም ኮድ በ<a target="_blank" href="https://www.gnu.org/licenses/gpl-3.0.html">GNU General Public License v3.0 ወይም ቆይቶ</a> ተለቋል — እንደ ነፃነቱ ነፃ። በተመሳሳይ ሁኔታዎች ኮዱን መጠቀም፣ ማጥናት፣ ማሻሻል እና ማሰራጨት ይችላሉ።</p><p>ድረ-ገጹ ዛሬም ከ2010 ጀምሮም በነጻ ቀርቧል፤ አንድ ቀን መቅረብ ባይችል እንኳ፣ ሶፍትዌሩ ለማስኬድ የእርስዎ ነው።</p><p>Copyright © 2009–2026 Thomas Gail Haws.</p><h3>ምንጭ ኮድ</h3><p>ሙሉ ምንጭ ኮድ በ GitHub ላይ ሕዝባዊ ሆኖ ይገኛል፡</p><p><a target="_blank" href="https://github.com/hawstom/engcalcs">github.com/hawstom/engcalcs</a></p><p>ኮዱን መቃኘት፣ ጉዳዮችን ሪፖርት ማድረግ፣ ወይም ሪፖዚቶሪውን ፎርክ ማድረግ ይችላሉ።</p><h3>አስተዋጽኦ</h3><p>ሁሉም እርዳታ ተቀባይነት አለው። <a href="contact.php">Tom Haws ን ያግኙ</a>።</p><ul><li><strong>ትርጉሞች፦</strong> የተሻለ አገላለጽ ይጠቁሙ። ቋንቋ ያሻሽሉ ወይም አዲስ ይጨምሩ።</li><li><strong>የስህተት ሪፖርቶች፦</strong> በማንኛውም ካልኩሌተር ገጽ ላይ ያለውን የተጠቃሚ ሀሳብ ቅጽ ይጠቀሙ፣ ወይም በ GitHub ላይ ጉዳይ ያስመዝግቡ።</li><li><strong>አዲስ ካልኩሌተሮች፦</strong> ለሜዳ ሠራተኞችና ለመስኖ ባለሙያዎች የሚያገለግሉ የሃይድሮሊክ ምህንድስና ሃሳቦች በተለይ ተቀባይነት አላቸው።</li><li><strong>ማስተናገጃ፦</strong> ውስን ግንኙነት ላለበት አካባቢ እነዚህን ካልኩሌተሮች ማንጸባረቅ ከቻሉ እባክዎ ያግኙኝ።</li></ul><h3>ያለ ኢንተርኔት አጠቃቀም</h3><p>ኢንተርኔት ሲኖርዎ ማንኛውንም ካልኩሌተር አንድ ጊዜ ይክፈቱ፣ ከዚያ ኢንተርኔት ባይኖርዎትም ሁሉም መሥራታቸውን ይቀጥላሉ፦ አሳሽዎ ሲሄዱ ሙሉውን ስብስብ ያከማቻል። ስለሱ ማንበብ ከፈለጉ፣ ዘዴው <strong>Progressive Web App (PWA)</strong> ነው። ከዚያ በኋላ ሁሉም ካልኩሌተሮች ያለ ኢንተርኔት ይሠራሉ — ኢንተርኔት አያስፈልግም።</p><p>ለ Android ወይም iOS፣ EngCalcs እንደ አፕ በመሣሪያዎ ላይ ለመጫን የአሳሽዎን "ወደ መነሻ ማያ ገጽ ጨምር" አማራጭ ይጠቀሙ። ለዴስክቶፕ፣ የጭነት አዶ በአሳሽዎ የአድራሻ አሞሌ ውስጥ ይፈልጉ።</p><p>እንዲሁም ማንኛውንም ካልኩሌተር ለአንድ ጊዜ ያለ ኢንተርኔት አጠቃቀም በአሳሽዎ "እንደ… አስቀምጥ" ምናሌ ማስቀመጥ ይችላሉ።</p><h3>ግንኙነት</h3><p>Tom Haws — ሃይድሮሊክ መሐንዲስ እና የእነዚህ ካልኩሌተሮች ደራሲ።<br />በማንኛውም ካልኩሌተር ገጽ ላይ ያለውን ተጠቃሚ ሀሳብ ቅጽ ይጠቀሙ፣ ወይም <a target="_blank" href="https://github.com/hawstom/engcalcs">GitHub</a> ላይ ምንጭ ኮዱን ያስሱ።</p>';
$ec_lang['contactSendMessage']='Tom Haws ላክ መልዕክት';
$ec_lang['contactYourName']='ስምህ:';
$ec_lang['contactYourEmail']='የኢሜይል አድራሻህ:';
$ec_lang['contactSubject']='ርዕሰ ጉዳይ:';
$ec_lang['contact_message']='መልዕክት:';
$ec_lang['contactSpamPrefix']='አምስት ሲደምር አንድ ይሆናል';
$ec_lang['contactSpamPostfix']='(እባክህ በቃላት ፃፍ። 1=አንድ 2=ሁለት 3=ሦስት 4=አራት 5=አምስት 6=ስድስት 7=ሰባት +=ሲደምር 5+1=6)';
$ec_lang['contactSubmitButton']='መልዕክት ላክ';
$ec_lang['contact_success']='ለመጻፍ ጊዜ ለወጣህ አመሰግናለሁ።';
// Rock Chute Design (Robinson, Rice & Kadavy 1998). Prefix rc_.
$ec_lang['rc_main_menu']='የድንጋይ-ምቀጫ ቦዩ ዲዛይን (Robinson)';
$ec_lang['rc_main_title']='ነፃ የመስመር ላይ የድንጋይ-ምቀጫ ቦዩ ዲዛይን ካልኩሌተር — Robinson (1998)';
$ec_lang['rc_main_desc']='የፈጣን ቦዩ ድንጋይ ሽፋን መጠን — Robinson, Rice & Kadavy (1998)';
$ec_lang['rc_S0']='የፈጣን ቦዩ ወለል ቁልቁለት, S<sub>0</sub>';
$ec_lang['rc_qt']='<span class="ec-help" title="በፈጣን ቦዩ መግቢያ ላይ በአሃድ ስፋት ያለ ፍሰት። ጠቅላላ ፍሰት Q ላለው B የታች ስፋት ቦይ, q_t = Q / B ይጠቀሙ።">ጠቅላላ የአሃድ ፍሰት, q<sub>t</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_np']='የድንጋይ ሽፋን ቀዳዳማነት, n<sub>p</sub>';
$ec_lang['rc_sg']='<span class="ec-help" title="ከውሃ አንጻር ያለው ጥግግት። ዓይነተኛ የተቀጠቀጠ ግራናይት ወይም ባዛልት ≈ 2.65። Robinson ትክክለኛ ወሰን፦ 2.54 እስከ 2.82።">የድንጋይ ልዩ ስበት, sg <span class="ec-tip">?</span></span>';
$ec_lang['rc_SD']='<span class="ec-help" title="የቅንብር ስርጭት መደበኛ ልዩነት። ወጥ ድንጋይ ≈ 1.25። Robinson ትክክለኛ ወሰን፦ 1.15 እስከ 1.47።">የቅንብር ስርጭት SD = D<sub>84.1</sub>/D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_yn']='<span class="ec-help" title="ኩሬ መያዝ (Hp > yn) ተፈላጊ ነው ምክንያቱም የላይኛውን ሸርሸራ ይቀንሳል። (USDA)">በመግቢያ ቦይ ውስጥ ያለ መደበኛ ጥልቀት, y<sub>n</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_D50']='<span class="ec-help" title="ቀ. 1 (S0 < 0.10) ወይም ቀ. 2 (0.10-0.40)። ትክክለኛ ወሰን፦ D50 15-278 mm, S0 0.02-0.40። ከወሰን ውጭ፦ በግምት ተሰልቷል።">የሚፈለግ የድንጋይ መካከለኛ መጠን, D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_eq_used']='የተተገበረ ቀመር';
$ec_lang['rc_sg_check']='የልዩ ስበት ምርመራ';
$ec_lang['rc_SD_check']='የቅንብር ስርጭት SD ምርመራ';
$ec_lang['rc_sg_ok']   ='sg በትክክለኛ ወሰን ውስጥ ነው';
$ec_lang['rc_sg_ok_tip']='2.54–2.82 (Robinson)';
$ec_lang['rc_sg_low']  ='sg ከ Robinson ወሰን በታች';
$ec_lang['rc_sg_high'] ='sg ከ Robinson ወሰን በላይ';
$ec_lang['rc_sg_high_tip']='ትክክለኛ ወሰን፦ 2.54–2.82';
$ec_lang['rc_SD_ok']   ='SD በትክክለኛ ወሰን ውስጥ ነው';
$ec_lang['rc_SD_ok_tip']='1.15–1.47 (Robinson)';
$ec_lang['rc_SD_low']  ='SD ከ Robinson ወሰን በታች';
$ec_lang['rc_SD_high'] ='SD ከ Robinson ወሰን በላይ';
$ec_lang['rc_SD_high_tip']='ትክክለኛ ወሰን፦ 1.15–1.47';
$ec_lang['rc_layer']='የድንጋይ ሽፋን ውፍረት (2 × D<sub>50</sub>)';
$ec_lang['rc_crest_radius']='የላይኛው ጫፍ ኩርባ ራዲየስ (40 × D<sub>50</sub>)';
$ec_lang['rc_crest_length']='የላይኛው ጫፍ ኩርባ ቅስት ርዝመት';
$ec_lang['rc_apron_length']='<span class="ec-help" title="ለድንጋይ ሽፋን አወቃቀራዊ ድጋፍ ያስፈልጋል። “በመውጫ ክፍልና በታችኛው ቦይ ተቃውሞ ምክንያት የሚፈጠረው ዝቅተኛ የጅራት ውሃ በመውጫ ክፍል ውስጥ ያለውን የድንጋይ ሽፋን መረጋጋት ለማረጋገጥ በቂ ነው።” (Robinson)">የመውጫ ሰሌዳ ርዝመት (15 × D<sub>50</sub>) <span class="ec-tip">?</span></span>';
$ec_lang['rc_n_chute']='በፈጣን ቦዩ ውስጥ ያለ Manning ሻካራነት, n';
$ec_lang['rc_Vm']='<span class="ec-help" title="የ q_t ክፍል በድንጋይ ቀዳዳዎች ውስጥ ያልፋል። ቀሪው q_s ከገጽ በላይ ይፈስሳል። ለማዕዘናዊ የተቀጠቀጠ ድንጋይ ነባሪ n_p = 0.45 ነው።">በድንጋይ ሽፋን ውስጥ ያለ ፍጥነት, V<sub>m</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_qm']='በሽፋን ውስጥ የአሃድ ፍሰት, q<sub>m</sub>';
$ec_lang['rc_qs']='የገጽ አሃድ ፍሰት, q<sub>s</sub> (q<sub>t</sub> − q<sub>m</sub>)';
$ec_lang['rc_d']='ከድንጋይ ሽፋን ገጽ በላይ ያለ የፍሰት ጥልቀት, d';
$ec_lang['rc_Hp']='<span class="ec-help" title="ኩሬ መያዝ (Hp > yn) ተፈላጊ ነው ምክንያቱም የላይኛውን ሸርሸራ ይቀንሳል። (USDA)">የመግቢያ ዌር ሄድ, H<sub>p</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_ponding_check']='የመግቢያ ኩሬ መያዝ ምርመራ';
$ec_lang['rc_pond_ok']  ='H<sub>p</sub> > y<sub>n</sub> — ከላይ በኩል ኩሬ ተይዟል';
$ec_lang['rc_pond_ok_tip']='ከፈጣኑ ቦይ መግቢያ ከላይ በኩል ኩሬ መያዝ ተፈላጊ ነው፤ የላይኛውን ሸርሸራ ይቀንሳል። (USDA)';
$ec_lang['rc_pond_warn']='H<sub>p</sub> ≤ y<sub>n</sub> — ኩሬ አልተያዘም — የመግቢያ ሸርሸራ ስጋት';
$ec_lang['rc_pond_warn_tip']='ከፈጣን ቦዩ መግቢያ ከላይ በኩል ኩሬ አልተያዘም፤ ከላይ በኩል ሸርሸራ ሊከሰት ይችላል። (USDA)';
$ec_lang['rc_eq1']='ቀመር 1 (S<sub>0</sub> < 0.10) — ቀስ ያለ ቁልቁለት';
$ec_lang['rc_eq2']='ቀመር 2 (0.10 ≤ S<sub>0</sub> ≤ 0.40) — ገደላማ ቁልቁለት';
$ec_lang['rc_eq_warn_low']='S<sub>0</sub> < 0.02 — ከ Robinson ማረጋገጫ ወሰን በታች';
$ec_lang['rc_eq_warn_high']='S<sub>0</sub> > 0.40 — ከ Robinson ማረጋገጫ ወሰን በላይ';
$ec_lang['rc_notes_1_term']='የድንጋይ መጠን ማቀናጀት ቀመሮች';
$ec_lang['rc_notes_1_def']='Robinson, Rice & Kadavy (1998) በፈጣን ቦዩ ቁልቁለትና በአሃድ ፍሰት ላይ ተመስርተው ለመካከለኛ የድንጋይ ሽፋን መጠን D<sub>50</sub> ሁለት ተሞክሮአዊ ቀመሮችን አዘጋጅተዋል። ቀመር 1 ለልል ቁልቁለቶች (S<sub>0</sub> < 0.10) ይሠራል፤ ቀመር 2 ለገደላማ ቁልቁለቶች (0.10 ≤ S<sub>0</sub> ≤ 0.40) ይሠራል። ሁለቱም ቀመሮች q<sub>t</sub>ን በ m²/s ይፈልጋሉ እና D<sub>50</sub>ን በሚሜ ይመልሳሉ። የተረጋገጠው ወሰን 0.02 ≤ S<sub>0</sub> ≤ 0.40 ነው።';
$ec_lang['rc_notes_2_term']='የአሃድ ፍሰት';
$ec_lang['rc_notes_2_def']='q<sub>t</sub> በፈጣን ቦዩ ጫፍ ላይ ያለ ጠቅላላ የአሃድ ፍሰት ነው (በአሃድ ስፋት ጠቅላላ ፍሰት)። ጠቅላላ ፍሰት Q የያዘ B የታች ስፋት ላለው ቦይ፣ q<sub>t</sub> ≈ Q / B ብለው ግምት ውሰዱ፣ ወይም በፈጣን ቦዩ መግቢያ ላይ ካለው ወሳኝ-ጥልቀት ሁኔታ ያሰሉት።';
$ec_lang['rc_notes_3_term']='በድንጋይ ሽፋን ውስጥ ፍሰት';
$ec_lang['rc_notes_3_def']='ከጠቅላላ ፍሰት ውስጥ ክፍል የሆነው በድንጋይ ሽፋን ቀዳዳዎች ውስጥ ያልፋል (የሽፋን ፍሰት q<sub>m</sub>)፤ ቀሪው ከድንጋይ ገጽ በላይ ይፈስሳል (q<sub>s</sub> = q<sub>t</sub> − q<sub>m</sub>)። የፍሰት ጥልቀት d የፈጣን ቦዩን ሻካራነት n ተጠቅሞ በገጽ ፍሰት q<sub>s</sub> ላይ ከ Manning’s ቀመር ይሰላል። ለማዕዘናዊ የተቀጠቀጠ ድንጋይ ነባሪ ቀዳዳማነት n<sub>p</sub> = 0.45 ዓይነተኛ ነው።';
$ec_lang['rc_notes_5_term']='ትክክለኛ የድንጋይ መጠን ወሰን';
$ec_lang['rc_notes_5_def']='ቀመሮቹ ከ15 ሚሜ እስከ 278 ሚሜ የ D<sub>50</sub> ወሰን ተጠቅመው ተዘጋጅተዋል። ከዚህ ወሰን ውጭ ያሉ ውጤቶች በግምት የተሰሉ ሲሆኑ ተጨማሪ የምህንድስና ፍርድ ጋር ጥቅም ላይ መዋል አለባቸው።';
$ec_lang['rc_notes_6_term']='የመውጫ ሰሌዳ ከፍታ';
$ec_lang['rc_notes_6_def']='በመውጫ ክፍል ውስጥ ያለው የድንጋይ ሽፋን ጫፍ ከፍታ ከታችኛው ቦይ ወለል ከፍታ ጋር እኩል ወይም ከዚያ በታች መሆን አለበት። ከዚያ ከፍ ካለ፣ የመውጫ ድንጋይ አይረጋጋም።';

$ec_lang['rc_notes_7_def']='የመግቢያ ቦይ ውስጥ ያለው መደበኛ ጥልቀት q<sub>t</sub>ን ለማሳለፍ ከሚያስፈልገው ዌር ሄድ (H<sub>p</sub>) ያነሰ ሲሆን፣ ገደብ ያለው ፍሰት ወይም ኩሬ መያዝ ከፈጣን ቦዩ መግቢያ ከላይ በኩል ይከሰታል። ይህ በአጠቃላይ ተቀባይነት አለው — ኩሬ መያዝ ፍጥነትን ይቀንሳል እና ከላይ በኩል ያለውን ሸርሸራ ይከላከላል። ለማረጋገጥ፦ ለተሰጠው q<sub>t</sub> እና የጫፍ ስፋት H<sub>p</sub>ን ለማግኘት የዌር ፍሰት ካልኩሌተር ይጠቀሙ፣ ከመግቢያ ቦዩ መደበኛ ጥልቀት ጋርም ያወዳድሩት። H<sub>p</sub> ከመደበኛ ጥልቀት ቢበልጥ፣ ኩሬ መያዝ ይከሰታል።';
$ec_lang['rc_notes_4_term']='ማጣቀሻ';
$ec_lang['rc_notes_4_def']='Robinson, K.M., Rice, C.E., and Kadavy, K.C. (1998). “<a target="_blank" href="https://www.fs.usda.gov/biology/nsaec/fishxing/fplibrary/Robinson_1998_Design_of_Rock_Chutes.pdf">የድንጋይ-ምቀጫ ቦዮች ዲዛይን</a>.” <em>Transactions of the ASAE</em>, 41(3), 621–626. USDA ARS ደግሞ በተመሳሳይ ዘዴ ላይ የተመሠረተ <a target="_blank" href="https://data.nal.usda.gov/dataset/rock-chute-design">Excel ሰነድ</a> ያትማል።';
// Sketch labels
$ec_lang['rc_sketch_filter']          = 'ማጣሪያ';
$ec_lang['rc_sketch_top_crest_curve'] = 'የላይኛው ጫፍ ኩርባ';
$ec_lang['rc_sketch_outlet_apron']    = 'የመውጫ ሰሌዳ';
$ec_lang['rc_sketch_radius']          = 'ራዲየስ';
// Irrigation Pressure Calculator (branch pipe-network pressure/DU estimate). Prefix ip_.
$ec_lang['ip_main_menu']='የመስኖ ግፊት';
$ec_lang['ip_main_title']='ነፃ ኦንላይን የመስኖ ግፊትና የስርጭት ወጥነት ካልኩሌተር';
$ec_lang['ip_main_desc']='የሙከራ ቅርንጫፍ ግፊትና የወጥነት ግምት';
$ec_lang['ip_h_supply']='የአቅርቦት ግፊት';
$ec_lang['ip_elev_supply']='የአቅርቦት ከፍታ, z<sub>supply</sub>';
$ec_lang['ip_q_design']='የኤሚተር ዲዛይን ፍሰት, q<sub>design</sub>';
$ec_lang['ip_h_design']='የኤሚተር ዲዛይን ግፊት';
$ec_lang['ip_x']='<span class="ec-help" title="ለመደበኛ ግፊት-ላልማይካካሱ ኤሚተሮች 0.5፤ ግፊት ለሚካክሱ ኤሚተሮች ወደ 0 ቅርብ">የኤሚተር ፍሰት ኤክስፖነንት, x <span class="ec-tip">?</span></span>';
$ec_lang['ip_reach_table_heading']='የሙከራ መንገድ';
$ec_lang['ip_group_reach']='ክፍል';
$ec_lang['ip_group_upstream']='የላይኛው ጎን';
$ec_lang['ip_group_downstream']='የታችኛው ጎን';
$ec_lang['ip_group_loss']='ኪሳራ';
$ec_lang['ip_is_lateral']='<span class="ec-help" title="ምልክት ከተደረገ: ይህ ክፍል የሙከራው ላተራል አካል ነው፣ ውሃውም በእያንዳንዱ ኤሚተር ይወሰዳል። ምልክት ካልተደረገ: ይህ ክፍል ዋና መስመር ነው፣ ፍሰቱን በሙከራው መንገድ ላይ ወደሌሉ ላተራሎች ብቻ ያስተላልፋል።">ላተራል <span class="ec-tip">?</span></span>';
$ec_lang['ip_count']='<span class="ec-help" title="የላተራል ረድፎች: በዚህ ክፍል ውስጥ ያሉ ኤሚተሮች ብቻ። የዋና መስመር ረድፎች: ከዚህ ክፍል በሚወጡ ሌሎች ላተራሎች ላይ ያሉ ጠቅላላ ኤሚተሮች። የሙከራው ላተራል በሚወጣበት ቦታ ላለው ክፍል፣ ከዚያ ነጥብ በኋላ በዋናው መስመር ላይ ያሉ ላተራሎች እና ያንኑ መገናኛ የሚጋሩ (ለምሳሌ በተቃራኒ በኩል ያለ ላተራል) ጭምር ይካተታሉ — ፍሰታቸው በዚሁ ክፍል በኩል ያልፋልና።">ኤሚተሮች <span class="ec-tip">?</span></span>';
$ec_lang['ip_length']='L';
$ec_lang['ip_diameter']='D';
$ec_lang['ip_roughness']='e';
$ec_lang['ip_elev_ds']='<span class="ec-help" title="የዚህ ክፍል የታችኛው ጫፍ ከፍታ። ለውስጣዊ ረድፎች አማራጭ ነው (ባዶ ከተተወ ጠፍጣፋ / ከላይኛው ነጥብ ጋር እኩል ይወሰዳል)። ለመጨረሻው ረድፍ ግዴታ ነው: ያ እሴት የመጨረሻው ኤሚተር ከፍታ ነው፣ የሚያስፈልገውን የአቅርቦት ግፊት በቀጥታ ይወስናል።">የታች ከፍታ <span class="ec-tip">?</span></span>';
$ec_lang['ip_elev_ds_missing_warn']='የመጨረሻው ኤሚተር ከፍታ (የመጨረሻ ረድፍ) ባዶ ተትቶ ወደ ጠፍጣፋ ነባሪ ሆኗል — ትክክለኛ ውጤት ለማግኘት ያስገቡት';
$ec_lang['ip_press']='ግፊት.';
$ec_lang['ip_hf']='h<sub>f</sub>';
$ec_lang['ip_hm']='h<sub>m</sub>';
$ec_lang['ip_hl']='<span class="ec-help" title="የክፍሉ ጠቅላላ ኪሳራ, h_f + h_m">h<sub>L</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_pressure_warn']='ዝቅተኛ/አሉታዊ ግፊት — ከከባቢ አየር ግፊት በታች ያለ ሁኔታ መኖሩን ያረጋግጡ';
$ec_lang['ip_pressure_warn_short']='ዝቅተኛ';
$ec_lang['ip_pressure_high']='ከፍተኛ ግፊት ያለባቸው ቦታዎች የግፊት መቀነስ ያስፈልጋቸዋል';
$ec_lang['ip_pressure_high_short']='ከፍተኛ';
$ec_lang['ip_max_head']='ከፍ. የተፈቀደ የቧንቧ ግፊት';
$ec_lang['ip_max_head_tip']='ግፊታቸው ከዚህ እሴት በላይ የሆኑ መስመሮች ይለያሉ። የከፍተኛ-ግፊት ምርመራውን ለመዝለል ባዶ ይተውት።';
$ec_lang['ip_h_far']='የመጨረሻው ኤሚተር ግፊት';
$ec_lang['ip_q_supply']='<span class="ec-help" title="ወደ ተቀረጸው የሙከራ መንገድ ብቻ የሚገባ ፍሰት እንጂ የመላው ዞን/ሲስተም አይደለም — ለመላው ሲስተም ድምር ከታች ባለው የዲዛይን ክፍል Q_zone ይመልከቱ።">የሙከራ መንገድ የአቅርቦት ፍሰት, Q<sub>supply</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_critical']='የመጨረሻው ኤሚተር ፍሰት, q<sub>last</sub>';
$ec_lang['ip_q_avg_lateral']='አማካይ ኤሚተር ፍሰት (ሙከራ ላተራል), q<sub>avg</sub>';
$ec_lang['ip_dp_avg']='<span class="ec-help" title="የተለመደ/አማካይ ላተራል ከዚህ የሙከራ ላተራል ጋር ሲነጻጸር በምን ያህል ከፍ (ወይም ዝቅ) ባለ ግፊት እንደሚሠራ የእርስዎ ግምት። የሙከራው ላተራል ሆን ተብሎ የተገመተው መጥፎው ሁኔታ ነው፣ ስለዚህ የራሱ አማካይ ለማሳ አማካይ ዝቅ ያለ ምትክ ነው — 0 ላይ ከተተወ፣ የወጥነት ማረጋገጫውና ከታች ያሉት የዲዛይን ቁጥሮች የሙከራውን ላተራል (ምናልባትም ተስፋ የሞላበት) አማካይ እንዳለ ይጠቀማሉ።">ግምታዊ Δግፊት, አማካይ ከሙከራው ላተራል ጋር <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_avg_field']='<span class="ec-help" title="q_avg_lateral በእያንዳንዱ የላተራል ረድፍ ግፊት ላይ ከላይ የገባው የግፊት ልዩነት ተጨምሮ እንደገና ይሰላል — የሙከራው ላተራል የተገመተው መጥፎ ሁኔታ እንጂ ወካይ አለመሆኑን ለማስተካከል የሚደረግ ሙከራ። የወጥነት ማረጋገጫውንም ከታች ያለውን የዲዛይን ክፍልንም ይመግባል።">ግምታዊ የማሳ አማካይ የኤሚተር ፍሰት, q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_du_estimate']='<span class="ec-help" title="የመጨረሻው ኤሚተር የተሰላ ፍሰት በግምታዊው የማሳ አማካይ የኤሚተር ፍሰት ሲካፈል — ይህ መደበኛው የታችኛው ሩብ የስርጭት ወጥነት (የታችኛው ቡድን አማካይ ÷ የጠቅላላው አማካይ) ግምታዊ ስሌት ነው፤ ነገር ግን ከትንሽ የተቀረጸ ናሙናና ተጠቃሚው ከገመተው እርማት እንጂ ከመላው ማሳ ስታቲስቲካዊ ናሙና አይደለም። 1 ወይም ከዚያ በላይ እሴቶች ይቻላሉ፤ ስህተትም አይደሉም: የመጨረሻው ኤሚተር ከግምታዊው የማሳ አማካይ አንጻር ዝቅተኛው ነጥብ አለመሆኑን ብቻ ያሳያል (ለምሳሌ ወደ ታች የሚወርድ ምቹ መስመር፣ ወይም ከላይ ያለው የΔግፊት ግምት በጣም ትንሽ ነው)።">የወጥነት ማረጋገጫ, q<sub>last</sub>/q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_worst_case_warn']='የሙከራው ኤሚተር ግፊት ከአቅርቦት ግፊት ጋር እኩል ወይም ከፍ ያለ ነው። ይህ ምናልባት እውነተኛው መጥፎ-ጫፍ ኤሚተር ላይሆን ይችላል፣ ወይም ቧንቧዎቹ ይበልጥ ትንሽ ሊደረጉ ይችላሉ።';
$ec_lang['ip_q_ratio']='<span class="ec-help" title="ከመደበኛው የወጥነት መለኪያ ግምታችን የተለየ ነው።">የመጨረሻው ኤሚተር ፍሰት ከዲዛይን ፍሰት ጋር, q<sub>last</sub>/q<sub>design</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_no_solution']='ውጤት የለም፦ የሚያስፈልገው የአቅርቦት ግፊት ከገባው የአቅርቦት ግፊት ይበልጣል። የአቅርቦት ግፊት ይጨምሩ፣ ፍላጎትን ይቀንሱ፣ ወይም ትልቅ ቧንቧ ይጠቀሙ።';
$ec_lang['ip_notes_1_def']='በመጨረሻው (በጣም ሩቅ በሆነው) ኤሚተር ላይ ግፊቱን ይገምታል፣ ከዚያም የኃይል መስመሩን ወደ አቅርቦቱ በመመለስ፣ ክፍል በክፍል፣ የፍትጊያና የአካባቢ ኪሳራዎችን በመንገዱ ላይ ይጨምራል። በእያንዳንዱ ነጥብ ከፍታውና የፍጥነት ሄዱ ተቀንሰው እዚያ ያለው ትክክለኛ ግፊት ይገለጻል። የተገመተው የሩቁ ጫፍ ግፊት (በሁለት መክፈል ዘዴ) እየተስተካከለ የተሰላው የሚያስፈልገው የአቅርቦት ግፊት ከገባው የአቅርቦት ግፊት ጋር እስኪመሳሰል ድረስ ይቀጥላል — በ Manning የቧንቧ ፍሰት ማስያ ላይ ያለው የቧንቧ ፍሰት መፍትሔ የሚፈታው ያው ዝግ ችግር ነው፣ ወደ ቅርንጫፍ አውታር የተስፋፋ።';
$ec_lang['ip_notes_2_term']='ዋና ክፍል vs. ላተራል ክፍል';
$ec_lang['ip_notes_2_def']='እያንዳንዱ ረድፍ ከአቅርቦቱ እስከ መጨረሻው ኤሚተር ባለው በአንዱ በሃይድሮሊክ በኩል መጥፎው መንገድ (የሙከራው መንገድ) ላይ ያለ አንድ ክፍል ነው። የዋና መስመር ክፍል ፍሰቱን በሙከራው መንገድ ላይ ወደሌሉ ላተራሎች ብቻ ያስተላልፋል፣ ስለዚህ የውሃ አወሳሰዱ ቀላል ማባዛት ነው (የዲዛይን ፍሰት × የክፍሉ ጠቅላላ የኤሚተር ብዛት) — የአካባቢ ግፊት ተጽዕኖ የለውም። ዋናው መስመር የጋራ ግንድ ቧንቧ ነው፣ ስለዚህ የሙከራው ላተራል በሚወጣበት ቦታ ያለው ክፍል በጫፎቹ መካከል ያሉትን ላተራሎች ብቻ ሳይሆን ከዚያ መውጫ በኋላ በዋናው መስመር ላይ ያሉትን ላተራሎች እና ያንኑ መገናኛ የሚጋሩትን (ለምሳሌ በተቃራኒ በኩል ያለ ላተራል) ጭምር ማካተት አለበት — ፍሰታቸው ከመለያየቱ በፊት በዚሁ ክፍል በኩል ያልፋል፣ በዚህ ሠንጠረዥ ሌላ ቦታ ቢታዩም ባይታዩም። የላተራል ክፍል የሙከራው ላተራል ራሱ አካል ነው: የኤሚተር ፍሰት ከትክክለኛው የአካባቢ ግፊት በ q = k·H<sup>x</sup> ይሰላል፣ የፍትጊያ ኪሳራም እያንዳንዱ ኤሚተር ውሃ ሲወስድ ፍሰቱ ቀስ በቀስ መቀነሱን ለማካተት በ Christiansen F(n) መጠን ይቀነሳል።';
$ec_lang['ip_notes_3_term']='ገደብ';
$ec_lang['ip_notes_3_def']='አንድ ቋሚ የአቅርቦት ግፊት (የፓምፕ ኩርባ የለም)፣ አንድ የሙከራ መንገድ ብቻ (መላው ማሳ አይደለም)፣ እና ባለ ሁለት መለኪያ የኤሚተር ኩርባ ይቀርጻል (ግፊት የሚክስ ኤሚተርን ለመገመት ኤክስፖነንቱን ወደ 0 ቅርብ ያድርጉ)። ሁለት የተለያዩ ንጽጽሮች ሆን ተብለው ተለያይተው ይገለጻሉ: q<sub>last</sub>/q<sub>avg,field</sub> መደበኛው የታችኛው ሩብ የስርጭት ወጥነት (የታችኛው ቡድን አማካይ ÷ የጠቅላላው አማካይ) ግምታዊ ስሌት ነው፣ ነገር ግን ከሙከራው ላተራል ራሱ ከተቀረጹ ኤሚተሮች ተሰልቶ በገባው የΔግፊት ግምት ይታረማል እንጂ ከመላው ማሳ ስታቲስቲካዊ ናሙና አይደለም — የሙከራው ላተራል ሆን ተብሎ የተገመተው መጥፎ ሁኔታ ነው፣ ስለዚህ ያልታረመው ጥሬ አማካዩ ትክክለኛውን የማሳ አማካይ አሳንሶ ወጥነቱን ከትክክለኛው በላይ ጥሩ አድርጎ ያሳይ ነበር፤ የΔግፊት ግቤት ይህን አድልዎ ለመቋቋም በተለይ ነው ያለው። 1 ወይም ከዚያ በላይ እሴቶች አሁንም ይቻላሉ (ለምሳሌ የΔግፊት ግምቱ በጣም ትንሽ ከሆነ፣ ወይም ወደ ታች የሚወርድ ምቹ መስመር ካለ)። q<sub>last</sub>/q<sub>design</sub> የተለየ፣ ከወጥነት ጋር ያልተያያዘ ማረጋገጫ ነው፣ ከአምራቹ የተሰጠው ፍሰት ጋር — በአጠቃላይ ግፊቱ የበዛበትን ወይም ያነሰበትን ሲስተም ለማወቅ ጠቃሚ ነው፣ ነገር ግን የወጥነቱን ቁጥር አይተካም፣ ምክንያቱም የዲዛይን/የተሰጠው ፍሰት ከሲስተሙ ትክክለኛ አማካይ የሥራ ግፊት ጋር ግዴታ ግንኙነት የለውም።';
$ec_lang['ip_notes_4_def']='Christiansen, J.E. (1942). “Irrigation by sprinkling.” California Agricultural Experiment Station Bulletin 670. ASAE/ASABE ደረጃዎች ለጥቃቅን-መስኖ ንድፍ ተመሳሳይ የብዙ-መውጫ ፍትጊያ-ኪሳራ አካሄድ ይጠቀማሉ።';
$ec_lang['ip_notes_5_term']='የልፍፍ ዲዛይን';
$ec_lang['ip_notes_5_def']='የልፍፍ መጠንና የሲስተም/ዞን ፍሰት ግምታዊውን የማሳ አማካይ የኤሚተር ፍሰት ይጠቀማሉ (q<sub>avg,field</sub> — የሙከራው ላተራል ራሱ አማካይ፣ በገባው የΔግፊት ግምት የታረመ) እንጂ የተገመተ መጠን አይደለም: PR = q<sub>avg,field</sub> / A<sub>e</sub>፣ ከታረመው የተቀረጸ እሴት ይመገባል። ርቀቶችና የመላው ሲስተም የላተራል/ኤሚተር ብዛቶች እዚህ የተለያዩ ግቤቶች ናቸው፣ ምክንያቱም የሙከራው መንገድ አንድ መጥፎ ቅርንጫፍ ብቻ ነው የሚቀርጸው እንጂ በማሳው ያለውን እያንዳንዱን ላተራል አይደለም።';



// --- Branched Pipe Network (bpn_) --- English source ---
$ec_lang['bpn_main_menu']='ቅርንጫፍ ያለው የቧንቧ መረብ';
$ec_lang['bpn_main_title']='ነፃ ኦንላይን ቅርንጫፍ ያለው የቧንቧ መረብ ግፊት ካልኩሌተር (ያለ ቀለበት)';
$ec_lang['bpn_main_desc']='ቅርንጫፍ ያለው (ዛፍ-ቅርጽ) የቧንቧ መረብ ፍሰትና ግፊት';
// Edited by TGH 2026-09-07
$ec_lang['bpn_h_source_tip']='የማይንቀሳቀስ የአቅርቦት ሄድ፦ ፍሰቱ ዜሮ ሲሆን ያለው የምንጭ ሄድ። ከአቅርቦት ከፍታ በላይ ያለ የኩሬ ወይም የማጠራቀሚያ ውሃ መጠን ደረጃ፣ ወይም የፓምፕ የመዝጊያ ሄድ ሊሆን ይችላል። ፓምፕ ወይም የሚለዋወጥ የአቅርቦት ኩርባ ለመግለጽ የአቅርቦት ነጥቦች 2 እና 3ን ይጨምሩ፤ መሳሪያው በንድፍ ፍሰቱ ላይ ያለውን ሄድ ያነባል።';
$ec_lang['bpn_elev_source']='የአቅርቦት ከፍታ';
$ec_lang['bpn_q_total']='ጠቅላላ ፍሰት';
$ec_lang['bpn_q_total_tip']='ከምንጩ የሚወጣ ጠቅላላ ፍሰት (በመረቡ ውስጥ ያሉ ሁሉም ፍላጎቶች ድምር)።';
$ec_lang['bpn_p_min']='ዝቅተኛው ግፊት';
$ec_lang['bpn_p_min_tip']='በመረቡ ውስጥ በማንኛውም ቦታ ያለው ዝቅተኛው ታች ግፊት፤ ወሳኙ የማድረሻ ነጥብ።';
$ec_lang['bpn_method']='የግጭት ዘዴ';
$ec_lang['bpn_method_hw']='Hazen-Williams';
$ec_lang['bpn_method_dw']='Darcy-Weisbach';
$ec_lang['bpn_method_manning']='Manning';
$ec_lang['bpn_line_table_heading']='የቧንቧ መስመሮች';
$ec_lang['bpn_id_tip']='የዚህ የቧንቧ መስመር ስም። ሌሎች መስመሮች በ«የላይኛው መለያ» ዓምድ ውስጥ ይህንኑ ይጠቅሳሉ።';
$ec_lang['bpn_upstream']='የላይኛው መለያ';
// Edited by TGH 2026-09-07
$ec_lang['bpn_upstream_tip']='ይህንን መስመር የሚመግበው መስመር መለያ። ልክ ከላይ ያለውን መስመር ለመከተል ባዶ ይተውት (ተራ ተከታታይ ቧንቧ መስመር)። ከሌላ መስመር ቅርንጫፍ ለማውጣት እዚህ መለያ ያስገቡ።';
$ec_lang['bpn_roughness_tip']='ለተመረጠው የግጭት ዘዴ የቧንቧ ሻካሪነት፦ Manning n፣ Hazen-Williams C፣ ወይም Darcy-Weisbach ሻካሪነት ቁመት e (ርዝመት)። ለተለመደ ለስላሳ ፕላስቲክ ቧንቧ፦ n ≈ 0.009፣ C ≈ 150፣ e ≈ 0.0015 ሚሜ።';
$ec_lang['bpn_demand']='ፍላጎት';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_tip']='በዚህ መስመር ታች ጫፍ ላይ የሚደርስ ቋሚ ፍሰት።';
$ec_lang['bpn_demand_mult']='የፍላጎት ማባዣ';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_mult_tip']='ለከፍተኛ-ሰዓት ወይም ለወደፊት እድገት ስሌት፣ የሁሉንም መስመሮች ፍላጎት በአንድ ጊዜ ያባዛል። እንደገቡት ፍላጎቶች ለመጠቀም 1ን ይጠቀሙ።';
$ec_lang['bpn_elev_down']='ታች ከፍታ';
// Edited by TGH 2026-09-07
$ec_lang['bpn_q_line']='የመስመር ፍሰት';
$ec_lang['bpn_q_line_tip']='በዚህ መስመር የሚጓጓዝ ጠቅላላ ፍሰት፦ የራሱ ፍላጎት እና የሚመግባቸው ሁሉም ታች ፍላጎቶች ድምር።';
$ec_lang['bpn_p_down']='ታች ግፊት';
// Edited by TGH 2026-09-07
// Edited by TGH 2026-09-07
$ec_lang['bpn_p_down_tip']='በዚህ መስመር ታች ነጥብ ላይ ያለ የመለኪያ ግፊት ሄድ። አሉታዊ እሴት (ምልክት የተደረገበት) ከከባቢ አየር ግፊት በታች መሆኑን ያሳያል፤ ንድፉን ያረጋግጡ።';
$ec_lang['bpn_sketch_heading']='የመረብ ንድፍ';
$ec_lang['bpn_source_label']='ምንጭ';
$ec_lang['bpn_line_problem']='ይህ መስመር ከምንጩ ጋር አልተገናኘም፦ ወደማይታወቅ የላይኛው መለያ ይጠቁማል፣ ራሱን ይጠቅሳል፣ ሌላ መስመር ቀድሞ የተጠቀመበትን መለያ ይደግማል፣ ወይም ቀለበት ይፈጥራል። ያልተገናኙ መስመሮች ሳይፈቱ ይቀራሉ።';
$ec_lang['bpn_bad_id_short']='መጥፎ መለያ';


$ec_lang['bpn_pressure_warn']='ዝቅተኛ/አሉታዊ ግፊት — ከከባቢ አየር ግፊት በታች ያለ ሁኔታ መኖሩን ያረጋግጡ';
$ec_lang['bpn_pressure_warn_short']='ዝቅተኛ';
$ec_lang['bpn_notes_1_term']='ነባሪው ተከታታይ ነው፣ በልዩ ሁኔታ ቅርንጫፍ ይደረጋል';
// Edited by TGH 2026-09-07
$ec_lang['bpn_notes_1_def']='የላይኛው መለያን ባዶ ከተዉት መስመሩ ከላይ ያለውን ይከተላል፤ ተራ ተከታታይ ቧንቧ መስመር ይፈጠራል። ከአንድ የላይኛ መስመር ቅርንጫፍ ለማውጣት የዚያኑ መስመር መለያ ያስገቡ። ስለዚህ፦ ነባሪው ተከታታይ ነው፣ ሲያስፈልግ ደግሞ ዛፍ-ቅርጽ ይሆናል።';
$ec_lang['bpn_notes_2_term']='ቅርንጫፍ ያላቸው መረቦች ብቻ፣ ያለ ቀለበት';
$ec_lang['bpn_notes_2_def']='እያንዳንዱ መስመር በትክክል አንድ የላይኛ መስመር አለው (ዛፍ-ቅርጽ)። ይህ መሳሪያ ቀለበት ያላቸውን መረቦች አይፈታም፤ እነዚያ ተደጋጋሚ የስሌት ዘዴዎችን (EPANET ወይም ተመሳሳይ) ይፈልጋሉ። መረቡ ቀለበት ስለሌለው፣ መፍትሔው ቀጥተኛና ትክክለኛ ነው።';
$ec_lang['bpn_notes_3_term']='ንቁ የግፊት መቆጣጠሪያዎች የሉም';
$ec_lang['bpn_notes_3_def']='ቋሚ ጥቃቅን-ኪሳራ ቫልቭ (k-ዋጋ) መጨመር ይችላሉ፣ ነገር ግን ግፊት-ቀናሽ ወይም ግፊት-አስጠባቂ ቫልቮች (PRV/PSV) አይችሉም። የእነሱ የመክፈት/የመዝጋት ሁኔታ በፍሰትና በግፊት ላይ የተመሰረተ በመሆኑ ተደጋጋሚ ስሌት ያስፈልገው ነበር።';
$ec_lang['bpn_supply2_q']='የአቅርቦት ፍሰት 2';
$ec_lang['bpn_supply2_h']='የአቅርቦት ሄድ 2';
$ec_lang['bpn_supply3_q']='የአቅርቦት ፍሰት 3';
$ec_lang['bpn_supply3_h']='የአቅርቦት ሄድ 3';
$ec_lang['bpn_supply_pt_tip']='አማራጭ የአቅርቦት-ኩርባ ነጥቦች 2 እና 3። ፓምፕን ወይም ብዙ በላከ ቁጥር ሄዱ የሚቀንስ ማንኛውንም ምንጭ ለመቅረጽ ለእያንዳንዱ ፍሰትና ሄድ ያስገቡ፤ መሳሪያው በንድፍ ፍሰቱ ላይ ያለውን ሄድ ያነባል። ከላይ ያለው ነጥብ 1 ፍሰቱ ዜሮ ሲሆን ያለው የማይንቀሳቀስ ሄድ ነው። ለቋሚ የኩሬ ሄድ 2ንና 3ን ባዶ ይተውዋቸው።';
$ec_lang['bpn_h_supply']='የአቅርቦት ሄድ';
$ec_lang['bpn_h_supply_tip']='ከአቅርቦት ኩርባው የሚነበብ በንድፍ ፍሰት ላይ ያለው የምንጭ ሄድ። ኩርባው ጠፍጣፋ ሲሆን (ኩሬ) ከገባው የምንጭ ሄድ ጋር እኩል ይሆናል።';
$ec_lang['bpn_supply1_h']='የማይንቀሳቀስ የአቅርቦት ሄድ';
$ec_lang['lpn_main_menu']='የውሃ አቅርቦት መረብ';
$ec_lang['lpn_main_title']='ከEPANET ፈታች ጋር ነፃ የመስመር ላይ የውሃ ስርጭት መረብ ሞዴሊንግ';
$ec_lang['lpn_main_desc']='የውሃ አቅርቦት መረብ ትንተና፦ ቀለበታዊ የቧንቧ መረብ ይሳሉ ወይም የEPANET ፋይሎችን ያስገቡ';
$ec_lang['lpn_title_units']='{units} ክፍሎች';
$ec_lang['lpn_tool_select']='ምረጥ';
$ec_lang['lpn_tool_add_junction']='መገናኛ';
$ec_lang['lpn_tool_add_reservoir']='ማጠራቀሚያ';
// A TANK is a separate asset from a reservoir (ROADMAP Task 248, 2026-08-14), not a
// reservoir with a level typed into it. A reservoir never runs down; a tank does. A
// steady-state solve cannot tell them apart, which is exactly why the two need different
// names on screen -- the difference is in what happens next, not in this instant.
$ec_lang['lpn_tool_add_tank']='ታንክ';
$ec_lang['lpn_tool_add_pipe']='ቧንቧ';
$ec_lang['lpn_tool_add_pump']='ፓምፕ';
// A VALVE is a LINK, like a pipe and a pump -- it sits in the line between two nodes, not on a
// node (ROADMAP Task 248 phase 2, 2026-08-14). Four types are offered and the page names each one
// by what it does as well as by the abbreviation an engineer already knows, because the letters
// alone teach nobody and the words alone are longer than a modeller wants to read every time.
$ec_lang['lpn_tool_add_valve']='ቫልቭ';
$ec_lang['lpn_tool_add_text']='ጽሑፍ';
// Junction and Pipe (Task 719): Tom's WaterCAD command, a junction, a pipe, a junction, a pipe, until Escape.
$ec_lang['lpn_tool_add_chain']='የመገናኛና ቧንቧ ሰንሰለት';
$ec_lang['lpn_tool_vertices']='መታጠፊያዎች';
// ---- CUSTOMERS: metered demands, lumped at the nearest node (ROADMAP Task 247) ----
// **THE FEATURE IS CALLED CUSTOMER AND NOTHING A PERSON READS SAYS METER** (Tom, 2026-09-18:
// *"This feature's name is Customer"*, and *"we are changing 'Meter' to 'Customer' all over in
// the interface"*). The key names still say meter and that is deliberate: renaming 26 translated
// files buys nothing a reader can see. A Customer is OURS -- EPANET has no such object, so there
// is no industry term to defer to. Everything hydraulic in these strings is EPANET's own word all
// the same -- demand, junction, pipe -- because inventing language an engineer does not recognise
// has been struck here three times. "Station along the pipe" is the survey word for a distance
// measured along a route, which is what it is.
$ec_lang['lpn_tool_add_meter']='ደንበኛ';
$ec_lang['lpn_tool_add_meter_tip']='የደንበኛውን ነጥብ ያመልክቱ፣ ከዚያም ግንኙነቱን፦ ግንኙነት ወይም ነጥብ። ለደንበኛው የሚሰጡት ፍላጎት በዚያ ግንኙነት ቅርብ ጫፍ ላለው ነጥብ ይታከላል።';
$ec_lang['lpn_mode_add_meter']='ደንበኛ፦ ደንበኛው የት እንዳለ ያመልክቱ፣ ከዚያም የሚያገለግለውን ቧንቧ ወይም ነጥብ ይምረጡ። ወይም ለመሰረዝ Esc ይጠቀሙ።';
$ec_lang['lpn_pane_tab_customers']='ደንበኞች';
// The Shape table (Task 779). Closed is a polygon's closure, not a pipe's or valve's status, so it
// is a key of its own and not lpn_field_closed: many languages use different words for the two.
// Points is the column of the Shape's points, "Shape S1, point 2" in lpn_snap_shape_point.
$ec_lang['lpn_pane_tab_shapes']='ስዕሎች';
$ec_lang['lpn_pane_shape_closed']='ዝግ';
$ec_lang['lpn_pane_shape_points']='ነጥቦች';
$ec_lang['lpn_customer_heading']='ደንበኛ {id}';
// ROADMAP Task 247. lpn_field_account and lpn_field_account_tip were DELETED 2026-09-19 (Tom:
// "Didn't I say to trash Account number since they can just make a Custom property for that or
// anything else?" and "Since Customer is a pseudo-node, what if we provide existing properties like
// Description and Tag instead of Account number? Then we aren't inventing something, and we incur no
// language debt."). A customer now carries lpn_field_desc and lpn_field_tag, the two identity
// strings every node and link already uses. Do not re-add an account key: a utility that wants a
// field of its own name makes a custom property.
$ec_lang['lpn_field_meter_demand']='ፍላጎት በእያንዳንዱ አገልግሎት';
$ec_lang['lpn_field_meter_count']='የአገልግሎቶች ብዛት';
$ec_lang['lpn_field_meter_total']='ጠቅላላ ፍላጎት';
$ec_lang['lpn_field_meter_total_tip']='ከታች ለተሰየመው መገናኛ የሚታከል ጠቅላላ።';
$ec_lang['lpn_field_meter_pipe']='የተገናኘ አካል';
$ec_lang['lpn_field_meter_pipe_suggest']='በጣም ቅርቡ አካል {id} ነው። ይህን ደንበኛ ከእሱ ጋር ለማገናኘት መለያውን እዚህ ያስገቡ።';
// Task 247, Tom, 2026-09-25: a service connected exactly to a node reads as a node, never as a
// pipe at station 0 or 100. Shown in place of lpn_field_meter_pipe/station/offset, never beside
// them (renderCustomerFields()).
$ec_lang['lpn_field_meter_node']='ወደ ተገናኘ';
$ec_lang['lpn_field_meter_node_tip']='ይህ ደንበኛ የተገናኘበት መገናኛ። ግንኙነት ነጥቡን ወደ ቧንቧ ይጎትቱ፣ በምትኩ በዚያ ቧንቧ ላይ ካለ ጣቢያ ለማገልገል።';
$ec_lang['lpn_meter_pipe_unknown']='በዚህ ፕሮጀክት ውስጥ {id} የተባለ ምንም ነገር የለም፣ ስለዚህ ደንበኛው በነበረበት ቀርቷል።';
// ROADMAP Task 247. A customer's demand follows a pattern exactly as a junction's does, so the
// heading is the junction's own whole label reused and only the tip is new: what it says that the
// junction's does not is that the number the pattern multiplies is the TOTAL, count included.
$ec_lang['lpn_meter_pattern_unknown']='በዚህ ፕሮጀክት ውስጥ {id} የተባለ ምንም ስርዓት የለም፣ ስለዚህ ደንበኛው በነበረበት ቀርቷል።';
$ec_lang['lpn_meter_placed']='ደንበኛ {id} ታክሏል። መግለጫውንና ፍላጎቱን በደንበኞች ሠንጠረዥ ውስጥ ያስገቡ፣ ወይም የንብረቶቹን ሳጥን ለመክፈት በምረጥ ሁነታ ይምረጡት።';
$ec_lang['lpn_field_meter_pipe_tip']='የዚህ ደንበኛ አገልግሎት የሚገናኝበት አካል። ለመቀየር የሌላ አካል መለያ እዚህ ወይም በደንበኞች ሠንጠረዥ ውስጥ ያስገቡ፣ ወይም የማገናኛ ነጥቡን ወደ ሌላ አካል ይጎትቱ።';
$ec_lang['lpn_field_meter_station']='በቧንቧው ላይ ያለው ስፍራ (%)';
$ec_lang['lpn_field_meter_station_tip']='አገልግሎቱ ከቧንቧው መጀመሪያ ነጥብ እስከ ሁለተኛ ነጥቡ ባለው ርዝመት ስንት በመቶ ላይ እንደሚገናኝ። 0 በአንድ ጫፍ ላይ ነው፣ 100 በሌላው ላይ። በቧንቧው ላይ ያለው ክብ በጠቋሚው ተመሳሳዩን ያደርጋል።';
$ec_lang['lpn_field_meter_offset']='ከቧንቧው ያለ ርቀት';
$ec_lang['lpn_field_meter_offset_tip']='አዎንታዊ ማለት ከመጀመሪያ ነጥቡ ወደ ሁለተኛው ሲታይ ከቧንቧው በስተቀኝ ማለት ነው። እዚህ ዋጋ መተየብ ደንበኛውን ወደ ዋናው ቧንቧ ሌላ ጎን ሊያንቀሳቅሰው ይችላል፣ የአገልግሎት መስመሩንም ሁልጊዜ ከዋናው ጋር ቀጥ ያደርገዋል።';
$ec_lang['lpn_field_meter_lumped']='ወደ ነጥብ የታከለ';
$ec_lang['lpn_field_meter_lumped_tip']='በጣም ቅርቡ ነጥብ፤ የዚህ ደንበኛ ፍላጎቶች እዚያ ይታከላሉ።';
$ec_lang['lpn_node_customers']='የደንበኛ ፍላጎቶች';
$ec_lang['lpn_node_customers_tip']='ይህ በጣም ቅርብ ነጥባቸው ስለነበር እዚህ የታከሉ የደንበኞች ዝርዝር። የደንበኛ ፍላጎቶች እዚህ ከተዘረዘሩት ሌሎች ፍላጎቶች በተጨማሪ ናቸው። ደንበኛ የሚስተካከለው በካርታው ላይ ባለበት ቦታ ወይም በደንበኞች ሠንጠረዥ ውስጥ ነው።';
$ec_lang['lpn_node_customers_sum']='{total} {unit} ከደንበኞች ({n})';
$ec_lang['lpn_customer_detached']='⚠ ይህ ደንበኛ ከቧንቧ ጋር አልተገናኘም፣ ስለዚህ ፍላጎቱ በመልሶቹ ውስጥ የለም። ይሰርዙት፣ ወይም ቧንቧ ስለው ደንበኛውን ወደ እሱ ያንቀሳቅሱት።';
$ec_lang['lpn_customer_fixed_head']='⚠ የዚያ ቧንቧ ቅርብ ጫፍ የማይንቀሳቀስ የውሃ ወለል ይዟል፣ ስለዚህ ይህ ፍላጎት በማስመሰያው ላይ ተጽዕኖ አያሳድርም።';
$ec_lang['lpn_customer_node_inactive']='ይህ ደንበኛ በዚህ ሁኔታ ውስጥ ንቁ ላልሆነ መገናኛ ተመድቧል፣ ስለዚህ ፍላጎቱ የመፍትሔው አካል አይደለም።';
$ec_lang['lpn_customer_detached_count']='ከቧንቧ ጋር ያልተገናኙ ደንበኞች ({n})። ፍላጎታቸው አልተካተተም።';
$ec_lang['lpn_meter_pick_pipe']='አሁን ይህን ደንበኛ የሚያገለግለውን ቧንቧ ወይም ነጥብ ይምረጡ። ደንበኛው እርስዎ ባስቀመጡበት ይቆያል። ለመሰረዝ Escape ይጫኑ።';
$ec_lang['lpn_inp_export_flat_customers']='የEPANET ፋይል ደንበኞች የለውም። በዚህ ፕሮጀክት ውስጥ ያሉት ደንበኞች ({n}) ፍላጎት እያንዳንዱ ደንበኛ በተመደበበት መገናኛ ላይ እንደ ፍላጎት ረድፍ ይጻፋል፣ በደንበኛው ተለጣፊም ይሰየማል። ፋይሉ ደንበኛውን ራሱ አይመዘግብም፦ ቦታውን፣ የሚያገለግለውን ቧንቧ፣ አገልግሎቱ በዚያ ቧንቧ ላይ የት እንደሚገናኝ፣ ወይም ምን ያህል አገልግሎቶችን እንደሚወክል። ያ መረጃ በፕሮጀክቱ ውስጥ ይቆያል፤ ለማቆየት የፕሮጀክት ፋይሉን ያስቀምጡ።';

$ec_lang['lpn_area_hint_window_start']='የመስኮቱን አንድ ማዕዘን ያመልክቱ።';
$ec_lang['lpn_area_hint_window_go']='ለመጨረስ ተቃራኒውን ማዕዘን ያመልክቱ።';
$ec_lang['lpn_area_hint_lasso_start']='ወሰኑን ለመጀመር ነጥብ ያመልክቱ።';
$ec_lang['lpn_area_hint_lasso_go']='ወሰኑን ለመሳል ያንቀሳቅሱ። ለመጨረስ የመጨረሻውን ነጥብ ያመልክቱ።';
$ec_lang['lpn_area_hint_polygon_start']='የፖሊጎን ቦታውን የመጀመሪያ ማዕዘን ያመልክቱ። ለመጨረስ ሁለቴ ይጫኑ።';
$ec_lang['lpn_area_hint_polygon_go']='እያንዳንዱን ማዕዘን ያመልክቱ። ለመጨረስ የመጨረሻውን ሁለቴ ይጫኑ።';
// Tom, 2026-09-08, his own sentence: *"Hold Shift during selection to preserve the existing
// selection set and toggle (add/remove) affected assets."* Reworded so "toggle" needs no gloss.
$ec_lang['lpn_area_hint_shift']='ካለው ምርጫ ጋር ለመቀጠል፣ የመረጡትን ለመጨመር ወይም ለማስወገድ (ተለዋጭ) ሲመርጡ Shift ይያዙ።';
// On a finger a window or a lasso is press, drag, lift (Tom, 2026-09-08); the polygon keeps its
// taps and its own two sentences above.
$ec_lang['lpn_area_hint_touch_start']='በካርታው ላይ ይጫኑና የፈለጉትን ከበው ይጎትቱ፣ ከዚያ ይልቀቁ።';
$ec_lang['lpn_area_hint_touch_go']='የፈለጉትን ከበው ይጎትቱ፣ ከዚያ ለመጨረስ ይልቀቁ።';
// The bubble's own dismissal (Tom, 2026-09-08: *"we better make the area help bubble
// dismissable with a 'Show this' checkbox"*). His words, unchanged. The way back is the
// Settings row below, because a checkbox that hides the box it sits in cannot undo itself.
$ec_lang['lpn_area_hint_show']='ይህን አሳይ';
$ec_lang['lpn_multi_title']='{n} ተመርጠዋል';
$ec_lang['lpn_multi_varies']='የተለያዩ';
$ec_lang['lpn_multi_applied']='{prop}ን በ{n} ላይ አዘጋጅ።';
$ec_lang['lpn_multi_no_fields']='እነዚህ እዚህ በጋራ ሊዘጋጅ የሚችል ምንም ነገር የላቸውም።';
$ec_lang['lpn_pane_pasted']='የተለጠፉ ክፍሎች ({n})። ያልተቀየሩ ክፍሎች ({skipped})።';
// Added after "This network has none of these yet." on an empty table, which is where a paste lands.
$ec_lang['lpn_pane_paste_here']='ይህን ቦታ ይምረጡና ከስፕሬድሺት ረድፎችን ለመጨመር ይለጥፉ።';
// Asked before a paste as plain text (Ctrl+Shift+V, the one paste that can change IDs) would change the ID of {n} rows
// that already exist; the buttons are Paste and Cancel. Tom asked it to say what will happen (2026-12-21).
$ec_lang['lpn_pane_paste_ids_differ']='ይህ ለጥፍ የሚቀይራቸው መለያዎች ({n})። እነዚያን ረድፎች እንደገና ለመሰየም ለጥፍን ጠቅ ያድርጉ። ምንም ላለመቀየር ሰርዝን ጠቅ ያድርጉ።';
// A paste that would add rows is refused whole when any row fails. {reasons} is one or more of the
// Row sentences below, each naming the row of the pasted block, counted from 1.
$ec_lang['lpn_pane_paste_refused']='ምንም አልተለጠፈም። {reasons}';
$ec_lang['lpn_pane_paste_more']='እዚህ ያልታዩ ችግር ያለባቸው ረድፎች፦ {n}።';
$ec_lang['lpn_pane_paste_no_id']='ረድፍ {row}፦ አዲስ ረድፍ መለያ ያስፈልገዋል።';
$ec_lang['lpn_pane_paste_bad_id']='ረድፍ {row}፦ መለያው {id} ክፍት ቦታ ወይም ጥቅስ ምልክት ይዟል።';
$ec_lang['lpn_pane_paste_id_taken']='ረድፍ {row}፦ መለያው {id} ቀድሞውኑ ጥቅም ላይ ውሏል።';
$ec_lang['lpn_pane_paste_id_twice']='ረድፍ {row}፦ መለያው {id} በዚህ ለጥፍ ውስጥ ሁለት ጊዜ ጥቅም ላይ ውሏል።';
// {first} and {second} are the project's two coordinate names, such as Latitude and Longitude.
$ec_lang['lpn_pane_paste_no_position']='ረድፍ {row}፦ አዲስ ነጥብ ሁለቱንም {first} እና {second} ይፈልጋል።';
$ec_lang['lpn_pane_paste_no_ends']='ረድፍ {row}፦ አዲስ ግንኙነት ከ-ነጥብና ወደ-ነጥብ ይፈልጋል።';
$ec_lang['lpn_pane_paste_no_node']='ረድፍ {row}፦ ነጥብ {id} ገና የለም። መጀመሪያ ነጥቦችዎን ይለጥፉ፣ ከዚያም ግንኙነቶችዎን።';
$ec_lang['lpn_pane_paste_same_ends']='ረድፍ {row}፦ ከ-ነጥብና ወደ-ነጥብ አንድ ናቸው።';
// {text} is what was pasted and {col} is the column heading, with its unit, such as Diameter (in).
$ec_lang['lpn_pane_paste_bad_cell']='ረድፍ {row}፦ {text} ትክክለኛ {col} አይደለም።';
// A new Text's position, the same rule paste-creates-rows gives a new node ({first}/{second} are
// the project's two coordinate names).
$ec_lang['lpn_pane_paste_text_no_position']='ረድፍ {row}፦ አዲስ ጽሑፍ ሁለቱንም {first} እና {second} ይፈልጋል።';
// {id} is what the Text table's own Attached to cell named.
$ec_lang['lpn_pane_paste_no_anchor']='ረድፍ {row}፦ {id} በዚህ መረብ ውስጥ እስካሁን ነጥብ ወይም ቧንቧ አይደለም። መጀመሪያ እሱን ይለጥፉ፣ ከዚያም ይህን ጽሑፍ ይለጥፉ።';
$ec_lang['lpn_pane_paste_customer_no_position']='ረድፍ {row}፦ አዲስ ደንበኛ ሁለቱንም {first} እና {second} ይፈልጋል።';
$ec_lang['lpn_pane_paste_shape_no_points']='ረድፍ {row}፦ አዲስ ስዕል ነጥቦቹን ይፈልጋል።';
// {pair} is the Points heading's own pair in this project's axis words: X/Y, N/E or Lat/Lon.
$ec_lang['lpn_pane_paste_shape_bad_points']='ረድፍ {row}፦ {text} የነጥቦች ዝርዝር አይደለም። እያንዳንዱን ነጥብ እንደ {pair} ይጻፉ፣ የአስርዮሽ ምልክቱ ነጥብ (.) ይሁን፣ ነጥቦቹንም በ| ይለዩ።';
$ec_lang['lpn_pane_paste_shape_closed_few']='ረድፍ {row}፦ ዝግ ስዕል ቢያንስ ሦስት ነጥቦች ያስፈልጉታል።';
$ec_lang['lpn_pane_paste_no_customer_ref']='ረድፍ {row}፦ አዲስ ደንበኛ የተገናኘ ቧንቧ ወይም ነጥብ ይፈልጋል።';
$ec_lang['lpn_pane_paste_no_pipe']='ረድፍ {row}፦ ቧንቧ {id} ገና የለም። መጀመሪያ ቧንቧዎችዎን ይለጥፉ፣ ከዚያም ደንበኞችዎን።';
$ec_lang['lpn_pane_paste_no_customer_node']='ረድፍ {row}፦ ነጥብ {id} ገና የለም። መጀመሪያ መገናኛዎችዎን ይለጥፉ፣ ከዚያም ደንበኞችዎን።';
$ec_lang['lpn_pane_paste_customer_node_no_pipe']='ረድፍ {row}፦ ነጥብ {id} ደንበኛ የሚያያዝበት ቧንቧ የለውም።';
$ec_lang['lpn_pane_filled']='ወደታች የተሞሉ ክፍሎች ({n})። ያልተቀየሩ ክፍሎች ({skipped})።';
$ec_lang['lpn_pane_filldown']='ወደታች ሙላ';
$ec_lang['lpn_pane_delete_element']='አካል ሰርዝ';
$ec_lang['lpn_pane_delete_elements']='አካሎችን ሰርዝ';
$ec_lang['lpn_pane_fill_none']='በዚህ ምርጫ ውስጥ ወደታች ሊሞላ የሚችል ምንም ነገር የለም።';
$ec_lang['lpn_pane_ctrlenter_filled']='የተሞሉ ክፍሎች ({n})። ያልተቀየሩ ክፍሎች ({skipped})።';
$ec_lang['lpn_pane_hide_col']='ይህን አምድ ደብቅ';
$ec_lang['lpn_pane_hide_cols']='እነዚህን አምዶች ደብቅ';
$ec_lang['lpn_pane_show_all_cols']='ሁሉንም አምዶች አሳይ';
$ec_lang['lpn_pane_sort_asc']='በሚጨምር ቅደም ተከተል ደርድር';
$ec_lang['lpn_pane_sort_desc']='በሚቀንስ ቅደም ተከተል ደርድር';
$ec_lang['lpn_pane_manage_cols']='አምዶችን አስተዳድር…';
$ec_lang['lpn_pane_manage_cols_title']='አምዶችን አስተዳድር';
$ec_lang['lpn_pane_manage_cols_show']='አሳይ';
$ec_lang['lpn_pane_manage_cols_up']='ወደ ላይ አንቀሳቅስ';
$ec_lang['lpn_pane_manage_cols_down']='ወደ ታች አንቀሳቅስ';
$ec_lang['lpn_pane_manage_cols_top']='ወደ መጀመሪያ አንቀሳቅስ';
$ec_lang['lpn_pane_manage_cols_bottom']='ወደ መጨረሻ አንቀሳቅስ';
$ec_lang['lpn_pane_manage_cols_width']='ስፋት (em)';
$ec_lang['lpn_pane_width_tip']='የአምድ ስፋቶች በዚህ አሳሽ ውስጥ ይቀመጣሉ፣ በፕሮጀክቱ ውስጥ አይደለም። ነባሪውን ስፋት ለመመለስ የአምድ መከፋፈያውን ሁለቴ ይጫኑ።';
$ec_lang['lpn_pane_colmenu_tip']='አምዶችን ደብቅ ወይም አስተዳድር';
$ec_lang['lpn_tool_area_window']='መስኮት ምረጥ';
$ec_lang['lpn_tool_area_lasso']='ነፃ ቅርጽ ምረጥ';
$ec_lang['lpn_tool_area_polygon']='ፖሊጎን ምረጥ';
$ec_lang['lpn_tool_delete']='ሰርዝ';
$ec_lang['lpn_tool_zoom_extent']='ሁሉንም አሳይ';
$ec_lang['lpn_tool_zoom_selection']='የተመረጡትን አሳይ';
$ec_lang['lpn_tool_zoom_window']='የመስኮት ማጉላት';
$ec_lang['lpn_zoom_in']='አጉላ';
$ec_lang['lpn_zoom_out']='አሳንስ';
$ec_lang['lpn_field_text_bold']='ደማቅ ጽሑፍ';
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
$ec_lang['lpn_field_text_anchor']='የተያያዘበት';
$ec_lang['lpn_field_text_align']='አግድም አሰላለፍ';
$ec_lang['lpn_field_text_align_left']='ግራ';
$ec_lang['lpn_field_text_align_center']='መሃል';
$ec_lang['lpn_field_text_align_right']='ቀኝ';
$ec_lang['lpn_field_text_valign']='ቁመታዊ አሰላለፍ';
$ec_lang['lpn_field_text_valign_top']='ላይ';
$ec_lang['lpn_field_text_valign_middle']='መሃል';
$ec_lang['lpn_field_text_valign_bottom']='ታች';
$ec_lang['lpn_field_text_rotation']='ማዕዘን (ዲግሪ)';
$ec_lang['lpn_field_text_match_pipe']='ወደ ቅርቡ ግንኙነት ማዕዘን ይሽከርከሩ';
$ec_lang['lpn_field_text_flip']='በ180° አዙር';
// A Text object may follow a junction, reservoir or tank, or a station along a pipe, pump or
// valve (Task 502). This row names what it is following. OUR VOCABULARY: the element is a Text.
$ec_lang['lpn_field_text_attached']='የተያያዘበት';
// **THE TIP CARRIES THE MISSING ROWS** (Tom, 2026-09-08: *"in its properties, there are no
// alignment selectors. An old text does have alignment selectors."*). A Text placed near a node or
// a pipe follows it, and an attached Text is not offered the two alignment rows (his own 2026-08-18
// ruling: the leader decides). Nothing said so, so two Texts that look alike offered different
// controls; this row already states the attachment, so it is where the consequence belongs.
$ec_lang['lpn_field_text_attached_tip']='ይህ ጽሑፍ አካሉን ለመከተል በበቂ ሁኔታ ቅርብ ሆኖ ተቀምጧል፣ ስለዚህ ከዚያ አካል ጋር ይንቀሳቀሳል እና መሪ መስመር (ሊደር) አለው። በመሪ መስመር ላይ ያለ ጽሑፍ አግድም እና ቀጥ ያለ አሰላለፉን ከተቀመጠበት ጎን ይወስዳል፣ ለዚህም ነው ተያይዞ ባለበት ጊዜ እነዚያ ሁለት ረድፎች የማይቀርቡት።';
// **A JUNCTION'S OWN EMITTER, THE ROW THAT WAS MISSING** (Task 191; Tom, 2026-09-08: *"emitter
// coeff. ... should be under Node properties."*). EPANET states the coefficient per junction and
// the exponent once for the whole model, which is why only the second had a control.
// runtime: units appended -- the page writes the flow and pressure unit tokens after the label, so
// the value names no unit itself.
$ec_lang['lpn_field_emitter']='የኤሚተር ቅንጅት';
$ec_lang['lpn_field_emitter_tip']='ግፊት ላይ ጥገኛ የሆነ ተጨማሪ ፍሰት፣ ለመርጫ፣ ለክፍት መውጫ ወይም ለተመሰለ ፍሳሽ ይሆናል። የሚለቀው ፍሰት ይህ ቅንጅት በኤሚተር አርገ (ኤክስፖኔንት) ከፍ ባለው ግፊት ተባዝቶ ነው፣ ይህ አርገ ለጠቅላላው መረብ አንድ ጊዜ በቅንብሮች፣ ስሌት፣ ሃይድሮሊክስ ስር ይዘጋጃል። በተለመደ መገናኛ ላይ ባዶ ይተውት።';
$ec_lang['lpn_field_elev']='ከፍታ';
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
$ec_lang['lpn_field_head']='ሄድ';
// 'head' is a documented trap term in glossary.json (anatomical head; pressure). The tip says
// outright that it is a height and not a pressure, which is the exact confusion the glossary's
// avoid list guards against.
$ec_lang['lpn_field_head_tip']='በማጠራቀሚያው ውስጥ ያለው የውሃ ወለል ደረጃ፣ እንደ ከፍታ የሚለካ እንጂ እንደ ግፊት አይደለም። የውሃ ወለሉን በማጠራቀሚያው ከፍታ ላይ ለማድረግ ባዶ ይተውት።';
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
$ec_lang['lpn_field_tank_base_elev']='የግርጌ ከፍታ';
$ec_lang['lpn_field_tank_base_elev_tip']='የታንኩ ግርጌ ከፍታ፣ የውሃ ጥልቀትና መጠን ከዚህ ተነስተው ይለካሉ። ባዶ ሲተው ግርጌው በመሬት ከፍታ ላይ ነው።';
$ec_lang['lpn_tank_ground_elev_tip']='በታንኩ ቦታ ያለው የመሬት ከፍታ። በታንኩ ላይ ያለው ግፊት ከዚህ ተነስቶ ይለካል፣ ልክ እንደ መገናኛ።';
$ec_lang['lpn_field_tank_level']='የመጀመሪያ ጥልቀት';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_level_tip']='በታንኩ ውስጥ ያለው የቆመ ውሃ ጥልቀት፣ ከታንኩ ግርጌ ተነስቶ ወደ ላይ የሚለካ። የውሃው ወለል የታንኩ ግርጌ ከፍታ ከዚህ ጥልቀት ጋር ተደምሮ ነው።';
$ec_lang['lpn_field_tank_minlevel']='ዝቅተኛው የውሃ ጥልቀት';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_minlevel_tip']='ታንኩ ባዶ ተብሎ የሚቆጠርበት የውሃ ጥልቀት፣ ከታንኩ ግርጌ ተነስቶ የሚለካ።';
$ec_lang['lpn_field_tank_maxlevel']='ከፍተኛው የውሃ ጥልቀት';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_maxlevel_tip']='ታንኩ ሙሉ ተብሎ የሚቆጠርበት የውሃ ጥልቀት፣ ከታንኩ ግርጌ ተነስቶ የሚለካ።';
$ec_lang['lpn_field_tank_diameter']='የታንክ ዲያሜትር';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_diameter_tip']='ከጎን እስከ ጎን ያለው የታንኩ ስፋት። ልክ እንደ ከፍታ ተመሳሳይ የመለኪያ አሃድ ነው የሚጠቀመው፣ የቧንቧ ዲያሜትር አሃድ አይደለም። የተሰጠ ጥልቀት ምን ያህል ውሃ እንደሚይዝ ይወስናል።';
// 'head' is a documented trap term in glossary.json. This tip names it as a level, which is the
// same guard lpn_field_head_tip carries for the reservoir.
// Edited by TGH 2026-09-07
$ec_lang['lpn_tank_head_tip']='በታንኩ ውስጥ ያለው የውሃ ወለል ከፍታ፦ የግርጌ ከፍታ ሲደመር የውሃ ጥልቀት።';
$ec_lang['lpn_close']='ዝጋ';
// The corner buttons beside every standing box's X (Task 441). Each is an icon-only button, so the
// value is its name: the hover tip and the screen reader's label at once. Auto-hide is a toggle and
// says its state through aria-pressed, so one wording serves both states (AutoCAD's own word).
$ec_lang['lpn_dock_left']='በካርታው በግራ በኩል አያይዝ';
$ec_lang['lpn_dock_right']='በካርታው በቀኝ በኩል አያይዝ';
$ec_lang['lpn_dock_float']='ተንሳፋፊ';
$ec_lang['lpn_dock_autohide']='በራስ-ሰር ደብቅ';
// The property popup's own name, in its drag bar (Tom, 2026-09-08: *"maybe the right title is
// 'Properties'"*). It names the BOX, not the element in it: lpn_popup_title below the bar carries
// the element's id and its rename box, and the two are read one under the other.
$ec_lang['lpn_popup_boxtitle']='ንብረቶች';
// What a docked Properties box says while nothing is selected: it stays in its dock (Tom, 2026-10-07).
$ec_lang['lpn_popup_none']='ምንም አልተመረጠም። ንብረቶቹን ለማየት በካርታው ላይ አካል ይምረጡ።';
$ec_lang['lpn_empty_hint']='ናሙና ለመክፈት ፋይል፣ አዲስ ፕሮጀክት ይጠቀሙ። ወይም ከመሳሪያ አሞሌው ማጠራቀሚያ፣ መገናኛ እና ቧንቧ በመጨመር ይጀምሩ።';
// ROADMAP Task 647, Tom 2026-09-13: a project with elements, none of which the current view can
// see, reads exactly like a lost project unless something says otherwise. Shown in a centred
// overlay on the map (see #lpn_offscreen_notice in Looped-Network.php), paired with a "Zoom to
// fit" button that reuses lpn_tool_zoom_extent rather than a second copy of that string.
$ec_lang['lpn_offscreen_intact']='የእርስዎ መረብ ሙሉ ነው።';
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
$ec_lang['lpn_examples_welcome']='በEPANET ፈታች የሚሰራውን የውሃ አቅርቦት መረብ ሞዴል ስራ እንኳን በደህና መጡ';
$ec_lang['lpn_examples_heading']='የናሙና ቅጂ ይክፈቱ';
$ec_lang['lpn_examples_sub']='እያንዳንዱ ናሙና እንደ ቅጂ ይከፈታል። ያስተካክሉት እና ያስቀምጡት፣ ወይም እንደገና ለመጀመር አዲስ ቅጂ ይክፈቱ።';
$ec_lang['lpn_examples_open']='ክፈት';
$ec_lang['lpn_examples_menu']='ናሙና ክፈት…';
$ec_lang['lpn_examples_blank']='ወይም እዚህ ጀምሩ';
// The SAME exit, worded for the other way in, is lpn_close (Task 699 merged its own 'Close' key
// into it). Opened from File the user already has work on screen, so "start with a blank map"
// reads as "discard it" and they do not dare press the only button that leaves (Tom, 2026-08-17:
// "I can't back out of the gallery... I am forced to open an example"). Closing never touches a
// project either way.
$ec_lang['lpn_examples_size']='ነጥቦች፦ {nodes}፣ ግንኙነቶች፦ {links}';
$ec_lang['lpn_examples_failed']='ናሙናዎቹ ሊጫኑ አልቻሉም። ስዕል ለመጀመር ፋይል፣ አዲስ ፕሮጀክት ይጠቀሙ።';
$ec_lang['lpn_examples_loading']='ናሙናዎች በመጫን ላይ…';
// Two new Help rows (Tom, 2026-08-14). "Fix something" is a VERB, which is the point: it invites
// the small correction people actually send -- a wrong word, a bad number -- rather than sounding
// like a request for money or code, which is what "Contribute" reads as to most visitors. It opens
// contact.php, the same place the old page-bottom invitation went.
$ec_lang['lpn_help_fix']='ችግር ማስተካከል';
$ec_lang['lpn_help_notes']='የዚህ ገጽ ማስታወሻዎች';
$ec_lang['lpn_guide_about_heading']='ስለዚህ ካልኩሌተር';
$ec_lang['lpn_guide_group_from']='ከ{menu}';
$ec_lang['lpn_guide_menu_named']='{menu} ምናሌ';
// **THE NEW BOX, TASK 745** (Tom, 2026-09-29: reorganize Help into three groups, with a new
// "Tables and Hotkeys" box gathering all table help and all keyboard shortcuts). One key names
// both the Help row and the box's own title bar, the same pattern lpn_help_notes already carries
// for the Notes box.
$ec_lang['lpn_help_hotkeys']='ሠንጠረዦችና አቋራጭ ቁልፎች';
// **THE USER GUIDE** (Tom, 2026-10-06: "Maybe items 2 and 3 combined into a simple User Manual or
// whatever the 2026 thing is?"; Ida's design). Names both the Help row and the box's title bar. It
// replaces lpn_help_hotkeys and the Help > Toolbar fly-out (lpn_help_icons, which still heads the
// box's Toolbar section).
$ec_lang['lpn_help_manual']='መመሪያ';
// The Guide's contents rail, its search, its Boxes section and the "?" in every box's title bar.
$ec_lang['lpn_guide_contents']='ይዘት';
$ec_lang['lpn_guide_rail_hide']='ይዘቱን ደብቅ';
$ec_lang['lpn_guide_rail_show']='ይዘቱን አሳይ';
$ec_lang['lpn_guide_search']='መመሪያውን ፈልግ';
$ec_lang['lpn_guide_boxes_heading']='ሳጥኖች';
$ec_lang['lpn_guide_boxes_intro']='እያንዳንዱ ሳጥን ሊንቀሳቀስ፣ መጠኑ ሊቀየር፣ በካርታው ግራ ወይም ቀኝ ሊያያዝ ወይም ሊዘጋ ይችላል። በሳጥኑ ርዕስ አሞሌ ላይ ያለው ? እገዛውን ይከፍታል።';
// Tom's own wording, 2026-10-07 (his typo "to not" corrected). Below lpn_guide_boxes_intro.
$ec_lang['lpn_guide_boxes_autohide']='ጠቋሚው ሲወጣ፣ ትኩረት የሌለው ሳጥን ከአጭር መዘግየት በኋላ ይደበቃል። ትኩረት ያለው ሳጥን ከውጪ ሲጫኑ፣ Esc ሲጫኑ፣ ወይም ጠቋሚው ሌላ ቦታ ሆኖ በ Tab ከሳጥኑ ሲወጡ ይደበቃል።';
$ec_lang['lpn_guide_box_help']='የዚህ ሳጥን እገዛ';
// A Boxes entry whose box shares its name with a section of the Guide ("Screenshot"), in the Guide
// only, so its Contents list does not show one word twice. Keep {box} as it is.
$ec_lang['lpn_guide_box_named']='{box} ሳጥን';
// Above the Toolbar rows, shown only while some are dimmed (on a phone, or Calculate while
// Recalculate automatically is on): a grey name otherwise reads as a disabled button.
$ec_lang['lpn_guide_dimmed']='የደበዘዘ ስም በመሳሪያ አሞሌው ላይ አሁን የተደበቀ አዝራር ነው።';
// One entry in the Guide's Boxes section for each box, shown by the "?" in its title bar. Fire flow,
// Critical assets, and Demand scaling carry theirs in lpn_ff_intro and the keys that follow it.
$ec_lang['lpn_guide_text_popup']='የተመረጠውን አካል፣ ወይም በርካታ የተመረጡ አካሎችን ንብረቶች ያሳያል። ሳጥኑ በምርጫው አጠገብ ወይም ለመጨረሻ ጊዜ በተንቀሳቀሰበት ቦታ ይከፈታል። የተስተካከለ ዋጋ መረቡን ወዲያውኑ ይለውጣል፣ የአካሉ የካርታ ምልክትና የሠንጠረዦች ፓነልም ይዘምናሉ። የተሰሉ ውጤቶች ሊስተካከሉ የማይችሉ የንባብ-ብቻ ረድፎች ሆነው ይታያሉ።';
$ec_lang['lpn_guide_text_find_popup']='ሁኔታን የሚያሟሉ አካሎችን ያገኛል፣ ለምሳሌ ከ8 in. ያነሱ ሁሉንም ቧንቧዎች ወይም ከ40 psi በታች ያሉ ሁሉንም መገናኛዎች፣ እንዲሁም በሁሉም ላይ አንድ ንብረት በአንድ ክዋኔ መቀየር ይችላል። ሞዴሉ ከመፈታቱ በፊት ለመፈተሽ (የጠፋ ከፍታ፣ በተሳሳተ አሃድ የገባ ዲያሜትር)፣ ከተፈታ በኋላ ችግር ያለባቸውን ቦታዎች ለመዘርዘር (ዝቅተኛ ግፊት፣ ከፍተኛ ፍጥነት)፣ እና በብዙ አካሎች ላይ አንድ እርማት ለማድረግ ይጠቀሙበት።\n\nምን መፈለግ፣ ንብረት፣ መስፈርት እና ዋጋ ዝርዝሮች አንድ መስፈርት ገንብተው በመጠይቅ ሳጥን ውስጥ እንደ አንድ መስመር ጽሑፍ ይጽፉታል። መስመሩ በቀጥታ ሊስተካከል ይችላል፣ ዝርዝሮቹም ይከተሉታል። ዝርዝሮቹ መግለጽ የማይችሉት መጠይቅ፣ ለምሳሌ በወይም የተያያዙ ሁለት መስፈርቶች፣ ዝርዝሮቹን ይደብቃል፣ በምትኩ መቆጣጠሪያዎችን ተጠቀም አዝራሩ ጠቅ እስኪደረግ ድረስ። ለመፈለግ በመጠይቅ ሳጥኑ ውስጥ Enter ይጫኑ ወይም ፈልግ አዝራሩን ጠቅ ያድርጉ።';
$ec_lang['lpn_guide_text_settings_box']='የክፍት ፕሮጀክቱን እና የዚህን አሳሽ ቅንብሮች በክፍሎች ተከፋፍሎ ይይዛል። ለመክፈት ውሃ፣ ቅንብሮችን ይምረጡ። ሁለት አዝራሮች፣ ነባሪዎችን መልስ እና እንደገና ጀምር፣ ቅንብሮቹን ዳግም ያስጀምራሉ። ሳጥኑ ሊፈለግ ይችላል፦ በቅንብሮችን ፈልግ ውስጥ አንድ ወይም ከዚያ በላይ ቃላት ይተይቡ፣ ሁሉንም ቃላት የሚጠቅሱ ቅንብሮች ብቻ ይዘረዘራሉ። የዚህ ሳጥን ቦታና መጠን በዚህ አሳሽ ውስጥ ብቻ ይቀመጣል።';
$ec_lang['lpn_guide_text_library_box']='የፕሮጀክቱን ስርዓቶች፣ ኩርባዎች፣ የቧንቧ ዓይነቶች፣ የማገናኛ ዝርዝሮች፣ መቆጣጠሪያዎችና ህጎች በየክፍላቸው ይይዛል። ለመክፈት ውሃ፣ ቤተመዛግብትን ይምረጡ። አካል ስርዓትን፣ ኩርባን፣ የቧንቧ ዓይነትን ወይም የማገናኛ ዝርዝርን የሚጠቅሰው በዚያ ንጥል መለያ ነው፣ ንጥሉም እዚህ ይፈጠራል፣ ይስተካከላል እና ይሰረዛል። ሁሉም ከፕሮጀክቱ ጋር ይቀመጣሉ፣ እዚህ የተደረገ ማስተካከያም በቀልብስ ይመለሳል። የሳጥኑ ቦታና መጠን በዚህ አሳሽ ውስጥ ብቻ ይቀመጣል።';
$ec_lang['lpn_guide_text_energy_box']='የእያንዳንዱን ፓምፕ የኃይል አጠቃቀም፣ ከፍተኛ ኃይል እና ወጪ በመጨረሻው የተራዘመ ጊዜ ማስመሰያ ላይ ሪፖርት ያደርጋል፣ የእያንዳንዱን ፓምፕ ብቃትና በቅንብሮች፣ ኃይል ውስጥ የተዘጋጀውን የኃይል ዋጋ ተጠቅሞ። በቅንብሮች ውስጥ ጠቅላላ የመሮጫ ጊዜ እና የተፈታ መረብ ያስፈልገዋል። መረቡን አይለውጥም።';
$ec_lang['lpn_guide_text_contour_box']='በካርታው ላይ ከ"ነጥብ ቀለም በ" ውስጥ ከተመረጠው የነጥብ ንብረት የተሳለውን የኮንቱር ሥዕል ይቆጣጠራል፣ በቅንብሮች፣ እይታ፣ የነጥብ ቀለሞች ውስጥ በተመረጠው የቀለም ዕቅድ፦ መሙያውንና ግልጽነቱን፣ ቀለሙ ከእያንዳንዱ ቧንቧ ምን ያህል እንደሚደርስ፣ እንዲሁም የኮንቱር መስመር ክፍተትንና ምልክቶችን። "ቀለም የለም" ሲመረጥ የሚሳል ንብረት ስለሌለ ምንም አይሳልም። "ሥዕሉን አሳይ" ሥዕሉን ይስላል ወይም ይደብቃል፣ ሌላ ቅንብር አይቀይርም፤ የነጥብ ቀለሞቹ እንዳሉ ይቆያሉ። የሚቀይረው ማሳያውን ብቻ ነው፣ መረቡን አይደለም።';
$ec_lang['lpn_guide_text_scncmp_box']='በሁኔታዎች አስተዳዳሪ ውስጥ የተመረጠውን እያንዳንዱን ሁኔታ (ምርጫዎች ካልጸዱ ሁሉንም) ከስዕሉ ቅጂ ይፈታል፣ ለእያንዳንዱም የራስ ዋጋዎችን ብዛት፣ የፍላጎት ማባዣውን፣ ጠቅላላ የመሮጫ ጊዜውን፣ የሃይድሮሊክ ጊዜ ደረጃውን፣ ዝቅተኛውን ግፊት እና ከፍተኛውን ፍጥነት በሠንጠረዥ ያሳያል። ለመክፈት ውሃ፣ ዘገባዎች፣ የሁኔታዎች ንጽጽርን ይምረጡ። ንጽጽሩ ሲከፈት ይጀምራል፣ ክፍት ሆኖ ባለበት ጊዜም ከእያንዳንዱ ማስተካከያ በኋላ እንደገና ይጀምራል።\n\nፕሮጀክቱን አይለውጥም፣ የተከፈተውም ሁኔታ እንደነበረ ይቀራል።';
$ec_lang['lpn_guide_text_rptbox']='የመጨረሻውን ሩጫ የEPANET የጽሑፍ ሪፖርት፣ ማስጠንቀቂያዎቹንና የመረቡን ማጠቃለያ ጨምሮ ያሳያል። ሁለቱም ፈታቾች ለአንድ ቅጽበትም ሆነ ለተራዘመ ጊዜ ማስመሰያ ይጽፉታል። እያንዳንዱ ሩጫ ይተካዋል፣ ሩጫ የማያስከትል ማስተካከያ ደግሞ የቀደመውን ሪፖርት እንዳለ ይተዋል።';
$ec_lang['lpn_guide_text_status_box']='በመጨረሻው የተራዘመ ጊዜ ማስመሰያ ወቅት እያንዳንዱን ለውጥ በጊዜ ቅደም ተከተል ይዘረዝራል፦ የፓምፕ፣ ቫልቭ ወይም ቧንቧ መከፈት ወይም መዘጋት፣ ታንክ መሙላት ወይም መራቆት ሲጀምር ወይም ሲሞላ ወይም ባዶ ሲሆን፣ እና ሙሉ በሙሉ ያልተሰባሰበ ማንኛውም የጊዜ ደረጃ። የሚዘረዘሩት ለውጦች ብቻ ናቸው፣ እያንዳንዱ የጊዜ ደረጃ አይደለም።';
$ec_lang['lpn_guide_text_full_box']='እያንዳንዱን ነጥብና እያንዳንዱን ግንኙነት በእያንዳንዱ የሪፖርት ጊዜ ደረጃ፣ በሠንጠረዦች ፓነል ላይ በሚታዩት መለኪያ ክፍሎች ይዘረዝራል። የተራዘመ ጊዜ ማስመሰያ ከሌለ፣ አሁን ያለውን መፍትሄ በአንድ ቅጽበት ያሳያል። ማውረድ፣ መቅዳት ወይም ማተም እያንዳንዱን የጊዜ ደረጃ ይይዛል፣ ሠንጠረዡ ግን አንድ በአንድ ያሳያል።';
$ec_lang['lpn_guide_text_calib_box']='የመስክ መለኪያዎችን ፋይል በተመሳሳይ ቦታዎችና ጊዜያት ከተሰሉት ውጤቶች ጋር ያወዳድራል፣ ለእያንዳንዱ ግቤት አንድ ፋይል። ፋይሉ ለአሁኑ ክፍለ ጊዜ ብቻ ይያዛል፣ ከፕሮጀክቱ ጋር አይቀመጥም።';
$ec_lang['lpn_guide_text_hotkeys_popup']='የተጠቃሚ መመሪያ። ክፍሎቹ፦ የተጠቃሚ መመሪያን መጠቀም፣ የመሳሪያ አሞሌ፣ ምናሌዎች፣ ካርታ፣ ስክሪንሾት፣ ሠንጠረዦች፣ ሳጥኖች፣ ስለዚህ ካልኩሌተር፣ እና በዚህ ገጽ ላይ ማስታወሻዎች። የመሳሪያ አሞሌ እና ምናሌዎች እያንዳንዱን የመሳሪያ አሞሌ አዝራር እና የምናሌ ረድፍ ከቁልፍ ሰሌዳ አቋራጩ ጋር ይዘረዝራሉ፣ ሳጥኖች ለእያንዳንዱ ሳጥን አንድ ግቤት አለው፣ ሌሎቹ ክፍሎች ገጹ ምን እንደሚያደርግ ይናገራሉ። ረድፍ መምረጥ ያ መቆጣጠሪያ የት እንዳለ ያሳያል፣ በጭራሽ አያስኬደውም። ለመፈለግ Ctrl+K ይጫኑ፣ ወይም የተጠቃሚ መመሪያው ትኩረት ሲኖረው / ይጫኑ። ጥያቄ ክፍት ሲሆን Ctrl+K አይፈልግም።';
// The Find and replace chapter beyond its opening paragraphs, in the Guide's Boxes section
// (Tom, 2026-10-07). Each _def is HTML: keep the tags. A query inside <code> runs as written in
// English on a page in any language; translate it with the words the Find box shows in your
// language, or leave it in English. Asset IDs (60, 247, 330) and the numbers are measured on Net1
// and Net3 by dev/lpn-spike/user-guide-find-harness.js: never change them in translation.
$ec_lang['lpn_guide_find_query_term']='የመጠይቅ ቋንቋ';
$ec_lang['lpn_guide_find_query_def']='<table class="lpn-notes-table"><tbody><tr><td><code>Scope.Property condition value</code></td><td>አንድ መስፈርት። ወሰኑ ሁሉም ነገር፣ መገናኛ፣ ማጠራቀሚያ፣ ታንክ፣ ቧንቧ፣ ፓምፕ፣ ቫልቭ፣ ጽሑፍ፣ ደንበኛ ወይም ምንጭ ነው። ንብረቱ ለዚያ ወሰን በ<strong>ንብረት</strong> ዝርዝር ውስጥ ያለ ማንኛውም ግቤት ነው።</td></tr><tr><td>መስፈርቶች</td><td>እኩል ነው፣ ይበልጣል፣ ያንሳል፣ ይይዛል፣ ከፍተኛ n፣ ዝቅተኛ n እና ባዶ። ይይዛል የሚሠራው ለጽሑፍ ብቻ ነው። በከፍተኛ n እና ዝቅተኛ n ውስጥ n ቆጠራ ነው፣ እንደ ከፍተኛ 5። ፊደሉ n ራሱ ሲጻፍ፣ እንደ <code>Pipe.Velocity n highest</code>፣ ወይም የዋጋ ሳጥኑ ባዶ ሲሆን፣ 10 አካሎች ይዘረዘራሉ። ባዶ ለንብረቱ ምንም <strong>ዋጋ</strong> የሌላቸውን አካሎች ያገኛል። ግንኙነት አራት መስፈርቶች አሉት፣ ዋጋም አይወስድም።</td></tr><tr><td>ዋጋዎች</td><td>ቁጥር ያለ አሃዱ ይገባል፣ በ<strong>ንብረቶች</strong> ሳጥንና በ<strong>ሠንጠረዦች</strong> ፓነል ላይ በሚታየው አሃድ፦ 40 እንጂ 40 psi አይደለም። መለያን ጨምሮ ጽሑፍ በነጠላ ወይም ድርብ ጥቅስ ይከበባል፦ <code>\'60\'</code>።</td></tr><tr><td>እና፣ ወይም እና ቅንፎች</td><td>እና ከወይም በፊት ይሰላል፣ ቅንፎች መስፈርቶችን ይሰበስባሉ። NOT የለም።</td></tr><tr><td>አጻጻፍ</td><td>ቃላት ለፊደል መጠን ግድ የላቸውም። የእንግሊዝኛ ቃላት በሁሉም ቋንቋ ተቀባይነት አላቸው፣ ስለዚህ ከዚህ መመሪያ የተቀዳ መጠይቅ በማንኛውም ቋንቋ ገጽ ላይ ይሠራል።</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_examples_term']='በNet3 ላይ የተሠሩ ምሳሌዎች';
$ec_lang['lpn_guide_find_examples_def']='<p>እነዚህን ለመከተል የNet3 ምሳሌን ይክፈቱ። ግፊት በ psi፣ ፍጥነት በ ft/s ነው።</p><table class="lpn-notes-table"><tbody><tr><td><code>Everything.ID equal to \'60\'</code></td><td>መገናኛ 60 እና ቧንቧ 60። መገናኛና ቧንቧ አንድ መለያ ሊኖራቸው ይችላል፣ ስለዚህ በሁሉም ነገር ስር የመለያ ፍለጋ ከአንድ በላይ አካል ሊመልስ ይችላል።</td></tr><tr><td><code>Junction.Pressure below 40</code></td><td>መገናኛዎች 10፣ 40፣ 50፣ 20 እና 153፣ ዝቅተኛው ግፊት መጀመሪያ። መገናኛ 10 በ -0.6 psi ነው፣ ይህ ግምገማ የሚያስፈልገው አሉታዊ ግፊት ነው።</td></tr><tr><td><code>Pipe.Velocity 5 highest</code></td><td>ቧንቧዎች 60፣ 125፣ 329፣ 123 እና 149፣ ከፍተኛው ፍጥነት መጀመሪያ። ቧንቧ 60 9.3 ft/s ይሸከማል።</td></tr><tr><td><code>Junction.Pressure below 20 OR Pipe.Velocity above 5</code></td><td>መገናኛዎች 10፣ 20፣ 40 እና 50፣ እና ቧንቧዎች 60፣ 125 እና 329፦ ዝቅተኛ ግፊቶችና ከፍተኛ ፍጥነቶች በአንድ ዝርዝር።</td></tr><tr><td><code>Junction.Pressure below 40 AND Junction.Elevation above 100</code></td><td>መገናኛዎች 10፣ 20፣ 40 እና 50፣ በከፍተኛ መሬት ላይ ያሉ ዝቅተኛ ግፊቶች። ሁለቱም ሁኔታዎች በአንድ ዓይነት አካል ላይ መተግበር አለባቸው፦ <code>Junction.Pressure below 40 AND Pipe.Velocity above 3</code> ምንም አያገኝም፣ ምክንያቱም ማንም አካል መገናኛም ቧንቧም አይደለም።</td></tr><tr><td><code>Pipe.Closed equal to \'closed\'</code></td><td>ቧንቧ 330፣ በNet3 ፋይል ውስጥ የተዘጋው ብቸኛ ቧንቧ።</td></tr><tr><td><code>Junction.Connectivity no open path to a source</code></td><td>ፋይሉ እንደተሰራጨ ምንም። ቧንቧ 247 ሲዘጋ (ተካ እና ቀልብስ ይመልከቱ)፣ መገናኛዎች 215፣ 217፣ 219 እና 225፦ በቧንቧ 247 ላይ የሚደርስ መሰበር ያለ አቅርቦት የሚተዋቸው መገናኛዎች። ይህን ለእያንዳንዱ ቧንቧ መድገም የወሳኝነት ትንተና ነው።</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_results_term']='ውጤቶች፣ ምርጫው እና ሠንጠረዦች';
$ec_lang['lpn_guide_find_results_def']='<p>የተመሳሰሉት አካሎች ከ<strong>ፈልግ</strong> አዝራሩ በታች ተዘርዝረዋል። ይበልጣል እና ከፍተኛ n ከፍተኛውን ዋጋ መጀመሪያ፣ ያንሳል እና ዝቅተኛ n ዝቅተኛውን ዋጋ መጀመሪያ ይዘረዝራሉ፣ ሌሎች መስፈርቶች በተገኘው ዋጋ፣ ከዚያም በመለያ ይዘረዝራሉ። በእና ወይም በወይም የተያያዙ መስፈርቶች ያሉት መጠይቅ ነጥቦቹን ከዚያ ግንኙነቶቹን፣ እያንዳንዱን በመለያ ይዘረዝራል። አንድ ብቻ ተመሳሳይ ሲሆን ወዲያውኑ በካርታው ላይ ይታያል። ካርታውን በዚያ አካል ላይ ለማድረግ ረድፍ ይምረጡ። ምንም ካልተመረጠ አካሉም ይመረጣል፤ የሆነ ነገር ከተመረጠ አካሉ ይደምቃል፣ ምርጫው አይቀየርም። ወደ ምርጫው ለመጨመር ወይም ለማስወገድ በረድፍ ላይ Shift+ጠቅ ወይም Ctrl+ጠቅ ያድርጉ። <strong>ፈልግ</strong> ሁሉንም ተመሳሳዮች ራሱ አይመርጥም።</p><p><strong>በአሁኑ ሠንጠረዥ ውስጥ አጣራ</strong> አዝራሩ ተመሳሳዩን መጠይቅ በ<strong>ሠንጠረዦች</strong> ፓነል ላይ ይተገብራል። መጠይቁ የሚመለከተው እያንዳንዱ ሠንጠረዥ የተመሳሰሉትን ረድፎች ብቻ ያሳያል፣ ከላያቸው መጠይቁንና የረድፍ ቁጥሩን። ሁሉንም ተመሳሳዮች በካርታው ላይ ለመምረጥ እነዚያን ረድፎች ይምረጡና ከቀኝ-ጠቅ ምናሌ <strong>ካርታ ላይ ምረጥ</strong> ይምረጡ። የሠንጠረዥ ማጣሪያ ከፕሮጀክቱ ጋር አይቀመጥም፣ ገጹ እንደገና ሲጫን ያበቃል። ከእንግዲህ እንዳይመሳሰል የተስተካከለ ረድፍ በሠንጠረዡ ውስጥ ይቆያል፣ ደብዝዞ በማስጠንቀቂያ ምልክት ተለይቶ፣ <strong>በአሁኑ ሠንጠረዥ ውስጥ አጣራ</strong> አዝራሩ እንደገና እስኪጫን ድረስ።</p>';
$ec_lang['lpn_guide_find_replace_term']='ተካ እና ቀልብስ';
$ec_lang['lpn_guide_find_replace_def']='<p><strong>የተገኙትን ለውጥ</strong> የሳጥኑ ክፍል መጠይቁ ባገኘው እያንዳንዱ አካል ላይ አንድ ንብረት ይጽፋል። ንብረቱን በ<strong>የሚቀየር ንብረት</strong> ዝርዝር ውስጥ ይምረጡ፣ አዲሱን ዋጋ በ<strong>አዲስ ዋጋ</strong> ሳጥን ውስጥ በሚታየው አሃድ ያስገቡ፣ ከዚያም <strong>ለውጥ</strong> አዝራሩን ጠቅ ያድርጉ። ሳጥኑ ከዚያ አዲሱ ዋጋ ያላቸውን ሳይቆጥር ስንት አካሎች እንደሚለወጡ ይናገራል። ለውጡን ለመተግበር <strong>ይቀይሩ</strong> አዝራሩን ጠቅ ያድርጉ፣ ወይም <strong>ይቅር</strong>። አንድ <strong>ቀልብስ</strong> ሙሉውን ምትክ ይቀለብሳል።</p><p>በNet1 ላይ ምሳሌ፦ <code>Pipe.Diameter below 10</code> ቧንቧዎች 31፣ 122፣ 113 እና 121ን ያገኛል። <strong>ዲያሜትር</strong> ይምረጡ፣ 10 ያስገቡ እና <strong>ለውጥ</strong> ጠቅ ያድርጉ፤ ሳጥኑ "4 አካሎችን ይቀየሩ?" ያሳያል። አራቱንም ቧንቧዎች ወደ 10 in. ለማዘጋጀት <strong>ይቀይሩ</strong> ጠቅ ያድርጉ። አንድ <strong>ቀልብስ</strong> ወደ 6 እና 8 in. ይመልሳቸዋል።</p><p>በNet3 ላይ ምሳሌ፦ <code>Pipe.ID equal to \'247\'</code> ቧንቧ 247ን ያገኛል። በ<strong>የሚቀየር ንብረት</strong> ዝርዝር ውስጥ <strong>ዝግ</strong> ይምረጡ፣ በ<strong>አዲስ ዋጋ</strong> ዝርዝር ውስጥ እንደገና <strong>ዝግ</strong> ይምረጡ፣ ከዚያ <strong>ለውጥ</strong>፣ ከዚያ <strong>ይቀይሩ</strong> ጠቅ ያድርጉ፣ ለላይኛው የግንኙነት ምሳሌ ቧንቧውን ለመዝጋት። <strong>ቀልብስ</strong> እንደገና ይከፍተዋል።</p><p><strong>ለውጥ</strong> አንድ ዓይነት አካል ይፈልጋል፣ ስለዚህ በሁሉም ነገር ስር መጀመሪያ በ<strong>ምን መፈለግ</strong> ዝርዝር ውስጥ አንድ ዓይነት አካል ይምረጡ። ከመሠረት ሌላ በሆነ ሁኔታ ውስጥ፣ ምትክ በዚያ ሁኔታ ውስጥ ይቀመጣል፣ በ<strong>ንብረቶች</strong> ውስጥ ያው ማስተካከያ እንደሚሆነው። የMapbox ከፍታዎች ባሉበት፣ <strong>ከፍታ</strong> ከተተየበ ዋጋ ይልቅ ከMapbox DEM ሊተካ ይችላል።</p>';
$ec_lang['lpn_guide_find_notes_def']='<ul><li>ዋጋዎች በሙሉ ትክክለኛነት ይነጻጸራሉ፣ እስከ አራት የአስርዮሽ ቦታዎችም ይዘረዘራሉ። እኩል ነው ከተሰላ ውጤት ጋር አልፎ አልፎ ይመሳሰላል፤ ይበልጣል እና ያንሳል ይጠቀሙ።</li><li>ግፊት፣ ሄድ፣ ፍሰት፣ ፍጥነት እና ሌሎቹ ውጤቶች የመጨረሻው ስሌት ናቸው። <strong>በራስ-ሰር እንደገና አስላ</strong> ቅንብር ሲጸዳ፣ መረቡን በመጨረሻው <strong>አስላ</strong> ጊዜ እንደነበረ ይገልጻሉ።</li><li>በጽሑፍ ላይ ይበልጣል እና ያንሳል የመዝገበ ቃላት ቅደም ተከተል ይጠቀማሉ፣ ቁጥሮች በቁጥር ቅደም ተከተል፦ በNet1 ላይ <code>Junction.ID above \'20\'</code> መገናኛዎች 21፣ 22፣ 23፣ 31 እና 32ን ያገኛል።</li><li>በ<strong>ሁሉም ነገር</strong> ስር የሚቀርቡት መለያ፣ <strong>መግለጫ</strong>፣ <strong>ተለጣፊ</strong> እና <strong>ግንኙነት</strong> ብቻ ናቸው። ሙሉ የአካሎች ዝርዝሩን ለማየት በ<strong>ምን መፈለግ</strong> ዝርዝር ውስጥ አንድ ዓይነት አካል ይምረጡ።</li><li>የጽሑፍ ንጥል መለያ የለውም። በቃላቱ <strong>ፈልግ</strong>ን ይጠቀሙ፣ እንደ <code>Text.Text contains \'pump\'</code>።</li><li>ለአንድ ነጥብ አራቱ የ<strong>ግንኙነት</strong> መስፈርቶች በነጥቡ ላይ ምንም ግንኙነት የለም፣ በነጥቡ ላይ ክፍት ግንኙነት የለም፣ ወደ ምንጭ የሚወስድ ግንኙነት መንገድ የለም እና ወደ ምንጭ የሚወስድ ክፍት መንገድ የለም ናቸው። ምንጭ ማጠራቀሚያ ወይም ታንክ ነው።</li></ul>';
// The Scenarios chapter, in the entry for the Scenario manager box (Task 785). Written from the code of
// feat/bentley-interop and held by dev/lpn-spike/user-guide-scenarios-harness.js. The box's own help
// (lpn_sm_help, Tom's wording of 2026-10-16) comes first in the entry; nothing here restates or
// contradicts it. Terms follow the Find and replace chapter's pattern.
$ec_lang['lpn_guide_scn_use_term']='ሁኔታ ለምን ያገለግላል';
$ec_lang['lpn_guide_scn_use_def']='<p>ሁኔታዎች በአንድ ፕሮጀክት ውስጥ ብዙ ንድፎችን፣ እይታዎችን ወይም ሁኔታዎችን ያስቀምጣሉ፣ ለምሳሌ አማካይ ቀን፣ ከፍተኛ ቀን፣ ከፍተኛ ሰዓት፣ የዘገባ ማቅረቢያ ሥዕል፣ አገልግሎት የወጣ ዋና ቧንቧ ወይም የታቀደ ምትክ። መረቡ አንድ ጊዜ በመሠረት ሁኔታ ውስጥ ይሳላል። እያንዳንዱ ሌላ ሁኔታ የራሱን የራስ ዋጋዎች ብቻ ይይዛል፣ ማለትም ከሚወርስበት ሁኔታ የሚለዩ ዋጋዎችን፣ የቀረውን ሁሉ ከዚያ ሁኔታ ያነባል። ስለዚህ በመሠረት ላይ የተደረገ ማስተካከያ ያንን ዋጋ በራሱ ያልተካ ሁሉንም ሁኔታ ይደርሳል።</p><p>አዲስ ፕሮጀክት በስድስት ዝግጁ ሁኔታዎች ይጀምራል፦ 1. የፍሰት ሙከራ፦ የማይንቀሳቀስ፣ 2. የፍሰት ሙከራ፦ መካከለኛ፣ 3. የፍሰት ሙከራ፦ ከፍተኛ፣ 4. አማካይ ቀን፣ 5. ከፍተኛ ቀን፣ እና 6. ከፍተኛ ሰዓት። እነዚህ ስማቸው ሊቀየር፣ ሊስተካከሉ እና ሊሰረዙ የሚችሉ ተራ ሁኔታዎች ናቸው። እያንዳንዳቸው በአንድ የራስ ዋጋ ይጀምራሉ፣ እሱም የፍላጎት ማባዣው ነው፦ ለፍሰት ሙከራዎች እና ለአማካይ ቀን 1፣ ለከፍተኛ ቀን 2፣ ለከፍተኛ ሰዓት 3። ማባዣዎቹ በሚሞዴለው ስርዓት ዋጋዎች ሊተኩ የሚገቡ ጊዜያዊ ዋጋዎች ናቸው። ከፋይል የተከፈተ ፕሮጀክት፣ እያንዳንዱን ምሳሌ ጨምሮ፣ ወይም ከEPANET ፋይል የመጣ ፕሮጀክት መሠረትን ብቻ ይይዛል።</p><p>የእሳት ፍሰት በ<strong>የእሳት ፍሰት ትንተና</strong> ይመረመራል፣ እሱም እያንዳንዱን መገናኛ ወይም የተመረጡትን መገናኛዎች ይፈትናል። በሚሮጥበት ጊዜ በተለምዶ የተከፈተው ሁኔታ ከፍተኛ ቀን ነው።</p>';
$ec_lang['lpn_guide_scn_open_term']='የተከፈተው ሁኔታ';
$ec_lang['lpn_guide_scn_open_def']='<p>ከካርታው በታች ባለው የአቋም መስመር ላይ ያለው የሁኔታ ቁልፍ የተከፈተውን ሁኔታ ይሰይማል፤ የራስ ዋጋዎቹንም ይቆጥራል፣ ለምሳሌ <strong>ሁኔታ</strong>፦ መሠረት | <strong>የራስ ዋጋዎች ብዛት</strong>፦ 0። ሁኔታዎችን ለመቀየር ወይም ሁኔታ ለመጨመር፣ ለመቅዳት፣ ስም ለመቀየር ወይም ለመሰረዝ እሱን ይጫኑ፣ ወይም <strong>ውሃ</strong>፣ <strong>ሁኔታዎች</strong> ይምረጡ። በዝርዝሩ ውስጥ ያለው እያንዳንዱ ሁኔታ የራስ ዋጋዎቹን ብዛት በቅንፍ ውስጥ ያሳያል፤ የተከፈተው ላይ የምልክት ምልክት አለ። የ<strong>ሁኔታዎች አስተዳዳሪ</strong> ረድፍ የሁኔታዎችንና የአማራጮችን ዛፍ ይከፍታል፤ <strong>መሰረታዊ ሁነታ</strong> ምልክት ሲደረግበት ደግሞ የሁኔታዎችን ዝርዝር ብቻ ይከፍታል።</p><p>ሥዕሉ፣ ምልክቶቹ፣ <strong>ንብረቶች</strong>፣ <strong>ሠንጠረዦች</strong>ና ውጤቶቹ ሁሉም የተከፈተው ሁኔታ ናቸው፤ ገጹም የተከፈተውን ሁኔታ ብቻ ይፈታል። በራሱ ግቤት የተገለጸው <strong>ንጽጽር፦ ሁኔታዎች</strong> ሌሎቹን ከቅጂዎች ይፈታል። የተከፈተው ሁኔታ ከፕሮጀክቱ ጋር ይቀመጣል።</p>';
$ec_lang['lpn_guide_scn_marks_term']='የራስ ዋጋዎች የሚታዩበት';
$ec_lang['lpn_guide_scn_marks_def']='<p>በካርታው ላይ፣ በተከፈተው ሁኔታ የራስ ዋጋ ያለው አካል በአምበር ቀለም ይከበባል፤ ከወላጅ ሁኔታ ወይም አማራጭ የራስ ዋጋ የወረሰ አካል ደግሞ በተቆራረጠ ግራጫ መስመር ይከበባል። ለፍላጎት፣ ዲያሜትር፣ ሻካሪነት፣ ጥቃቅን (አካባቢያዊ) ኪሳራ ኮፊሸንት እና ርዝመት፣ ቀለበቱ የሚታየው <strong>ቅንብሮች</strong>፣ <strong>እይታ</strong>፣ <strong>የነጥብ ምልክቶች</strong> ወይም <strong>የግንኙነት ምልክቶች</strong> ያንን ዋጋ በካርታው ላይ ሲያሳይ ብቻ ነው፤ የሌላ ማንኛውም ንብረት የራስ ዋጋ ሁልጊዜ ቀለበት አለው። በ<strong>ሠንጠረዦች</strong> ውስጥ፣ በተከፈተው ሁኔታ የተቀመጠ ዋጋ የያዘ ህዋስ ከታች የተገለጹት ሙሉ ነጥብና ቀስት በግራ በኩል አሉት፣ በ<strong>ንብረቶች</strong> ውስጥ እንደሚሠሩትም ይሠራሉ። ምክሩም የያዘውን አማራጭ ያሳያል፣ ለምሳሌ አካላዊ አማራጭ፦ ትልቅ ዋና ቧንቧ። በሠንጠረዥ የህዋስ ምናሌ ውስጥ ያለው <strong>ሁኔታዎችን አሳይ</strong> እያንዳንዱን አካል ለእያንዳንዱ ሁኔታ አንድ ጊዜ ይዘረዝራል።</p><p>ሁኔታ የራስ ዋጋ ሊሰጥበት የሚችል እያንዳንዱ የ<strong>ንብረቶች</strong> ረድፍ በግራ በኩል ምልክት አለው። ሙሉ ነጥብ የተከፈተው ሁኔታ ዋጋውን እንደሚተካ ያሳያል፤ የራስ ዋጋውን ለማጽዳት ይጫኑት። በሙሉ ነጥቡ ላይ ያለ ቀስት የራስ ዋጋውን ወደ ላይ ከፍ ያደርጋል፦ ይጫኑት፣ ዋጋው የት እንደሚሄድ የሚገልጽ ማረጋገጫ በኋላ፣ እዚህ ይጸዳል እና በወላጅ ሁኔታ ውስጥ ይገባል። ባዶ ነጥብ ዋጋው የተወረሰ መሆኑን ያሳያል፤ የሚታየውን ዋጋ የራስ ዋጋ ለማድረግ ይጫኑት። ሦስት ማዕዘን ከዚህ በታች ያሉ ሁኔታዎች ዋጋውን እንደሚተኩ ያሳያል፤ ከማረጋገጫ በኋላ የእነሱን የራስ ዋጋዎች ለማጽዳት ይጫኑት። በተተካ ረድፍ ስር አጽዳ የሚመልሰው ዋጋ አለ፣ ለምሳሌ አጽዳ 18 in ይመልሳል፣ ይህም በመሠረት ውስጥ ያለው ዋጋ ነው። የ<strong>ቅንብሮች</strong> ሳጥን ሙሉ ነጥቡና ሦስት ማዕዘኑ ብቻ አለው፤ ምክንያቱም እዚያ ዋጋ መተየብ የራስ ዋጋ የሚያደርገው ነው።</p><p>ቀለበቶቹን ለመደበቅ፣ በ<strong>ቅንብሮች</strong>፣ <strong>ገጽ</strong> ውስጥ <strong>የራስ ዋጋ ምልክቶችን በካርታው ላይ አሳይ</strong> የሚለውን ምልክት ያስወግዱ፣ ወይም <strong>ካርታ</strong>፣ <strong>ካርታ አጽዳ</strong> ይምረጡ። ሁለቱም በዚህ አሳሽ ውስጥ እንጂ በፕሮጀክቱ ውስጥ አይቀመጡም። <strong>ሠንጠረዦች</strong> የራስ ዋጋዎችን በሁለቱም መንገድ ምልክት ያደርጋል።</p>';
$ec_lang['lpn_guide_scn_make_term']='የራስ ዋጋዎችን መፍጠርና ማጽዳት';
$ec_lang['lpn_guide_scn_make_def']='<p>ከመሠረት ሌላ ሁኔታ ሲከፈት፣ ሁኔታዎች የራስ ዋጋ ሊሰጡበት በሚችሉት ዋጋ ላይ የሚደረግ አርትዖት፣ በማንኛውም መንገድ ቢደረግ፣ በተከፈተው ሁኔታ ውስጥ እንደ የራስ ዋጋ ይቀመጣል፦ በ<strong>ንብረቶች</strong> ውስጥ መተየብ፣ በ<strong>ሠንጠረዦች</strong> ውስጥ ህዋስ ማርትዕ፣ በ<strong>ፈልግና ተካ</strong> ውስጥ <strong>ለውጥ</strong>፣ ነጥብን መጎተት ወይም መጋጠሚያዎቹን ማስገባት፣ <strong>ዓይነት ቀይር</strong> (አዲሱ ዓይነት የራስ ዋጋ ነው)፣ ወይም <strong>ንብረቶችን ወደ ምርጫው ለጥፍ</strong>። በ<strong>ቅንብሮች</strong> ሳጥን ውስጥ የተተየበ ቅንብር፣ ሁኔታዎች ያንን ቅንብር የራስ ዋጋ ሊሰጡበት ሲችሉ እንደ የራስ ዋጋ ይቀመጣል። መሠረት አይቀየርም። በመሠረት ውስጥ ተመሳሳይ አርትዖቶች መረቡን ራሱ ይቀይራሉ፤ ዋጋውን ላልተኩ ሁሉም ሁኔታዎችም ይደርሳሉ።</p><p><strong>ሰርዝ</strong> በተለየ መንገድ ይሠራል። በሁኔታ ውስጥ፣ <strong>ሰርዝ</strong> በመሠረት ውስጥ ያለን አካል አያስወግድም። አካሉን በተከፈተው ሁኔታ ውስጥ ንቁ እንዳይሆን ያደርገዋል፣ አካሉ ነጥብ ሲሆን ቧንቧዎቹንም ንቁ እንዳይሆኑ ያደርጋል፣ መልዕክትም ይህንን ይገልጻል። አካሉ አሁንም በሥዕሉ ውስጥና በሌሎቹ ሁኔታዎች ውስጥ አለ። ሁኔታ ሲከፈት የተሳለ አካል በመሠረት ውስጥ ንቁ አይደለም፣ በዚያ ሁኔታ ውስጥ ግን ንቁ ነው፤ በዚያ ሁኔታ ውስጥ <strong>ሰርዝ</strong> ያስወግደዋል። በመሠረት ውስጥ አካልን መሰረዝ የራስ ዋጋዎቹንም በእያንዳንዱ ሁኔታ ውስጥ ይሰርዛል፣ እነሱን የሚቆጥር ጥያቄ ከተጠየቀ በኋላ። ሥዕል ልክ እንደ አካል ተመሳሳይ ደንብ ይከተላል። ደንበኞች የየትኛውም ሁኔታ አይደሉም፣ ስለዚህ ወዲያውኑ ይሰረዛሉ።</p><p>የ<strong>ሁኔታዎች</strong> ዝርዝር <strong>የራስ ዋጋዎች አስተዳዳሪ</strong> ረድፍ የተከፈተውን ሁኔታ ሁሉንም የራስ ዋጋዎች በምድብ፣ እያንዳንዱን ከሚተካው የተወረሰ ዋጋ አጠገብ ያለበት ዝርዝር ይከፍታል። ሁኔታው የከፈተው፣ ያንቀሳቀሰው ወይም የቀየረው በካርታው ላይ ያለ የጊዜ ተከታታይ ግራፍ የራሱ ረድፍ ነው። ረድፎቹን ምልክት ያድርጉ እና <strong>የተመረጡ የራስ ዋጋዎችን አጽዳ</strong> ይጫኑ፣ በአንድ ረድፍ ውስጥ <strong>የራስ ዋጋን አጽዳ</strong> ይጫኑ፣ ወይም <strong>ሁሉንም የራስ ዋጋዎች አጽዳ</strong> ይጫኑ። እያንዳንዱ ዋጋ ወደ ተወረሰው ዋጋ ይመለሳል፤ <strong>ቀልብስ</strong> ይመልሰዋል። በካርታው ላይ ወዳለው አካል ለመሄድ በዝርዝሩ ውስጥ መለያ ይምረጡ። በ<strong>ንብረቶች</strong> ውስጥ ያለው ነጥብና በ<strong>ሠንጠረዦች</strong> የህዋስ ምናሌ ውስጥ ያለው <strong>የራስ ዋጋን አጽዳ</strong> ረድፍ አንድ የራስ ዋጋ በአንድ ጊዜ ያጸዳሉ።</p>';
$ec_lang['lpn_guide_scn_scope_term']='ሁኔታ ምን መተካት ይችላል ምን አይችልም';
$ec_lang['lpn_guide_scn_scope_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>ንብረቶች</strong></td><td>ከታች ከተዘረዘሩት በስተቀር የነጥብ ወይም የግንኙነት እያንዳንዱ ንብረት፣ ቦታውን፣ ንቁ መሆኑን እና ዓይነቱን (<strong>ዓይነት ቀይር</strong>) ጨምሮ። ጽሑፍ ቃላቱን፣ ቦታውን፣ መጠኑን፣ አሰላለፉን፣ ደማቅነቱን፣ ማዕዘኑን እና መታየቱን የራስ ዋጋ ሊሰጥበት ይችላል። ሥዕል መታየቱን የራስ ዋጋ ሊሰጥበት ይችላል። ብጁ ንብረት ሁልጊዜ የራስ ዋጋ ሊሰጥበት ይችላል። ንብረቶቹ በ<strong>አካላዊ</strong>፣ <strong>ፍላጎት</strong>፣ <strong>ንቁ ቶፖሎጂ</strong>፣ <strong>የመጀመሪያ ቅንብሮች</strong>፣ <strong>ንጥረ ነገር</strong>፣ <strong>የእሳት ፍሰት</strong>፣ <strong>የኃይል ወጪ</strong>፣ <strong>ብጁ ንብረቶች</strong>፣ ጽሑፍ፣ <strong>አቀራረብ</strong> እና <strong>ስሌት</strong> ምድቦች ተይዘዋል።</td></tr><tr><td><strong>ቅንብሮች</strong></td><td>ከታች ከተዘረዘሩት በስተቀር ከፕሮጀክቱ ጋር የሚቀመጡ ቅንብሮች፦ የስሌት አማራጮች (ለምሳሌ የፍላጎት ማባዣ፣ ጠቅላላ የስራ ጊዜ፣ የሃይድሮሊክ ጊዜ ደረጃ እና የግጭት ዘዴ)፣ ነባሪው የፍላጎት ስርዓት፣ ለአዳዲስ አካላት የሚሰጡ ዋጋዎች፣ እና የአቀራረብ ቅንብሮች (መጠኖች፣ ቀለሞች፣ ምልክቶች፣ ኮንቱሮች፣ የካርታ እይታ እና በካርታው ላይ ያሉ የጊዜ ተከታታይ ግራፎች)።</td></tr><tr><td><strong>በሁሉም ሁኔታዎች ተመሳሳይ</strong></td><td>የአንድ አካል መለያ፣ <strong>መግለጫ</strong> እና <strong>ተለጣፊ</strong>፤ የግንኙነት ጫፍ ነጥቦችና መታጠፊያዎች፤ ደንበኞችና የሥዕል ነጥቦች፤ መለኪያ ክፍሎችና የመጋጠሚያ ስርዓቱ፤ እንዲሁም የ<strong>ቤተመዛግብት</strong> ይዘት (ስርዓቶች፣ ኩርባዎች፣ የቧንቧ ዓይነቶች፣ የማገናኛዎች ዝርዝሮች፣ መቆጣጠሪያዎች እና ህጎች)። ከእነዚህ ማንኛውም ላይ የሚደረግ አርትዖት እያንዳንዱን ሁኔታ ይለውጣል። ሁኔታ አንድን አካል ወደ ሌላ ኩርባ፣ የቧንቧ ዓይነት፣ የማገናኛዎች ዝርዝር ወይም ስርዓት ሊያመለክት ይችላል፣ በውስጣቸው ያለውን ግን መቀየር አይችልም።</td></tr></tbody></table>';
$ec_lang['lpn_guide_scn_example_term']='በNet1 ላይ ምሳሌ';
$ec_lang['lpn_guide_scn_example_def']='<p>የNet1 ምሳሌን ይክፈቱ። ከታች ያለው ንጽጽር የምሳሌውን የራሱን ሁኔታዎች፣ ከፍተኛ ቀን፣ ከፍተኛ ሰዓት እና ዋና ቧንቧ መሰበር ልጆቻቸውንም ይዘረዝራል፤ እነዚህ እዚህ ጥቅም ላይ አይውሉም። <strong>ውሃ</strong>፣ <strong>ሁኔታዎች</strong>፣ <strong>አዲስ ሁኔታ…</strong> ይምረጡ፣ ትልቅ ዋና ቧንቧ ብለው ይተይቡ እና <strong>እሺ</strong> ይጫኑ። በካርታው ላይ ቧንቧ 10 ይምረጡ እና በ<strong>ንብረቶች</strong> ውስጥ ለ<strong>ዲያሜትር</strong> 24 ያስገቡ፤ መሠረት 18 in. አለው፣ ይህም ከመስኩ በታች እንደ መሠረት ሁኔታ፦ 18 ይታያል። በ<strong>ሁኔታዎች</strong> ዝርዝር ውስጥ መሠረት ይምረጡ፣ እንደገና <strong>አዲስ ሁኔታ…</strong> ይምረጡ፣ ከፍተኛ ቀን 1.8 ብለው ይተይቡ እና በ<strong>ቅንብሮች</strong>፣ <strong>ስሌት</strong>፣ <strong>ሃይድሮሊክስ</strong> ውስጥ <strong>የፍላጎት ማባዣ</strong> 1.8 ያስገቡ። ከዚያ <strong>ውሃ</strong>፣ <strong>ዘገባዎች</strong>፣ <strong>ንጽጽር፦ ሁኔታዎች</strong> ይምረጡ።</p><table class="lpn-notes-table"><tbody><tr><td></td><td></td><td></td><td colspan="3"><strong>ዝቅተኛው ግፊት</strong></td><td colspan="3"><strong>ከፍተኛ ፍጥነት</strong></td></tr><tr><td><strong>ሁኔታ</strong></td><td><strong>የራስ ዋጋዎች ብዛት</strong></td><td><strong>የፍላጎት ማባዣ</strong></td><td><strong>መገናኛ</strong></td><td><strong>ግፊት (psi)</strong></td><td><strong>ጊዜ (hr)</strong></td><td><strong>ግንኙነት</strong></td><td><strong>ፍጥነት (ft/sec)</strong></td><td><strong>ጊዜ (hr)</strong></td></tr><tr><td>መሠረት</td><td>0</td><td>1</td><td>N32</td><td>108</td><td>14:00</td><td>L11</td><td>2.76</td><td>16:00</td></tr><tr><td>ትልቅ ዋና ቧንቧ</td><td>1</td><td>1</td><td>N32</td><td>109</td><td>14:00</td><td>L11</td><td>2.87</td><td>16:00</td></tr><tr><td>ከፍተኛ ቀን 1.8</td><td>1</td><td>1.8</td><td>N32</td><td>15.78</td><td>9:00</td><td>L10</td><td>3.49</td><td>9:00</td></tr></tbody></table><p>ጠቅላላ የስራ ጊዜ በሁሉም ውስጥ 24:00 ነው፣ ስለዚህ እያንዳንዱ ዝቅተኛ ግፊትና ከፍተኛ ፍጥነት በቀኑ ውስጥ በሚታየው ሰዓት ያለ ጽንፍ ነው። ትልቁ ዋና ቧንቧ ዝቅተኛውን ግፊት በ1 psi ያህል ከፍ ያደርገዋል። የ1.8 ማባዣ በ9:00 ወደ 15.78 psi ዝቅ ያደርገዋል፣ ከፍተኛው ፍጥነትም ወደ ቧንቧ 10 ይሸጋገራል። እዚህ የተሠራው እያንዳንዱ ሁኔታ አንድ የራስ ዋጋ ይይዛል፣ መሠረትም ዋጋዎቹን እንደያዘ ይቆያል።</p>';
$ec_lang['lpn_guide_scn_notes_term']='ልብ ሊሏቸው የሚገቡ ነጥቦች';
$ec_lang['lpn_guide_scn_notes_def']='<ul><li>ከተወረሰው ዋጋ ጋር እኩል የሆነ የራስ ዋጋ አሁንም የራስ ዋጋ ነው። ይቆጠራል፣ <strong>የራስ ዋጋዎች አስተዳዳሪ</strong>ም ምልክት ያደርግበታል (ተመሳሳይ)።</li><li><strong>መሰረታዊ ሁነታ</strong> ለዚህ አሳሽ እንጂ ለፕሮጀክቱ ቅንብር አይደለም። ሁኔታዎቹንና አማራጮቹን ማሳየት ለማይችልበት ፕሮጀክት ተሰናክሏል። አማራጮችና የ<strong>ሁኔታዎች አስተዳዳሪ</strong> በዚህ ግቤት አናት ላይ ባሉት ሁኔታዎችና አማራጮች እንዴት እንደሚሠሩ እና ሁኔታዎችን እንዴት ማስተዳደር እንደሚቻል ስር ተገልጸዋል።</li><li><strong>ቀልብስ</strong> 20 ደረጃዎችን ይይዛል። እያንዳንዱ ደረጃ ሁኔታዎችንና የተከፈተውን ሁኔታ ከሥዕሉ ጋር ይመልሳል፣ ስለዚህ ሁኔታን መጨመር፣ ስም መቀየርና መሰረዝ ሊቀለበስ ይችላል።</li><li>የEPANET ፋይል መላክ የተከፈተውን ሁኔታ ብቻ ይጽፋል፣ ያ ሁኔታ ከሚያነባቸው ዋጋዎችና የነጥብ ቦታዎች ጋር። ሁኔታዎቹ ራሳቸው በፕሮጀክት ፋይሉ ውስጥ ብቻ ይመዘገባሉ።</li></ul>';
// The Scenario comparison chapter beyond its opening paragraphs (lpn_guide_text_scncmp_box), copied into
// the box's entry by renderGuideBoxes() from <template id="lpn_guide_more_lpn_scncmp_box">. Task 785.
$ec_lang['lpn_guide_cmp_cols_term']='ሠንጠረዡ የያዘው';
$ec_lang['lpn_guide_cmp_cols_def']='<table class="lpn-notes-table"><tbody><tr><td>ሁኔታ</td><td>የሁኔታው ስም። የተከፈተው ሁኔታ (አሁን ክፍት) ተብሎ ምልክት ይደረግበታል።</td></tr><tr><td><strong>የራስ ዋጋዎች ብዛት</strong></td><td>የሁኔታው የራሱ የራስ ዋጋዎች፣ በ<strong>ሁኔታዎች</strong> ዝርዝር ውስጥ እንደሚቆጠሩት። እንደ የፍላጎት ማባዣ ያለ የስሌት አማራጭ እንደ አንድ ይቆጠራል፣ ከተወረሰው ዋጋ ጋር እኩል የሆነ የራስ ዋጋም ይቆጠራል።</td></tr><tr><td><strong>የፍላጎት ማባዣ</strong>፣ <strong>ጠቅላላ የመሮጫ ጊዜ</strong>፣ <strong>የሃይድሮሊክ ጊዜ ደረጃ</strong></td><td>ሁኔታው የተፈታባቸው ዋጋዎች፣ የራሱ ወይም የፕሮጀክቱ። የተረጋጋ ሁኔታ ሁኔታ ለጊዜ ደረጃው ሰረዝ ያሳያል።</td></tr><tr><td><strong>ዝቅተኛው ግፊት</strong>፦ <strong>መገናኛ</strong>፣ <strong>ግፊት</strong>፣ <strong>ጊዜ (hr)</strong></td><td>በመገናኛ ላይ ያለው ዝቅተኛ ግፊት፣ በሦስት አምዶች፦ የመገናኛው መለያ፣ ግፊቱ እና የሚከሰትበት ጊዜ። ማጠራቀሚያዎችና ታንኮች ይተዋሉ፣ ምክንያቱም እያንዳንዳቸው ቋሚ ሄድ አላቸው።</td></tr><tr><td>ከፍተኛው ፍጥነት፦ ግንኙነት፣ <strong>ፍጥነት</strong>፣ <strong>ጊዜ (hr)</strong></td><td>በቧንቧ ወይም በቫልቭ ውስጥ ያለው <strong>ከፍተኛ ፍጥነት</strong>፣ በሦስት አምዶች፦ የግንኙነቱ መለያ፣ ፍጥነቱ እና የሚከሰትበት ጊዜ። ፓምፖች ይተዋሉ።</td></tr></tbody></table>';
$ec_lang['lpn_guide_cmp_run_term']='የተረጋጋ-ሁኔታ እና የተራዘመ-ጊዜ ሁኔታዎች';
$ec_lang['lpn_guide_cmp_run_def']='<p><strong>ጠቅላላ የመሮጫ ጊዜ</strong>ው ከ0 የሚበልጥ ሁኔታ በመላው ጊዜ በEPANET ሞተር በኩል ይሮጣል። ዝቅተኛው ግፊቱ እና ከፍተኛው ፍጥነቱ በእያንዳንዱ የጊዜ ደረጃ ላይ ያሉ ጽንፎች ናቸው፣ እያንዳንዳቸው ከሰዓቱ ጋር ይታያሉ። <strong>ጠቅላላ የመሮጫ ጊዜ</strong>ው 0 የሆነ ሁኔታ በአንድ ቅጽበት ይፈታል። ጠቅላላ የመሮጫ ጊዜ ሁኔታ ሊተካቸው ከሚችሉ አማራጮች አንዱ ነው፣ ስለዚህ አንድ ሠንጠረዥ ሁለቱንም ዓይነት ሊይዝ ይችላል።</p>';
$ec_lang['lpn_guide_cmp_notes_def']='<ul><li>መፍታት የማይቻል ሁኔታ በሁለቱ ውጤቶቹ ምትክ ምክንያቱን ያሳያል፣ ለምሳሌ ቧንቧ ንቁ እንዳይሆን ከተደረገ በኋላ መገናኛ ወደ ምንጭ መንገድ እንደሌለው። ሌሎቹ ሁኔታዎች አሁንም ይፈታሉ። ያልተሰባሰበ ሁኔታ የመጨረሻ ውጤቶቹንና መልዕክት ያሳያል።</li><li>ከሠንጠረዡ በላይ ያለው <strong>በሁሉም ሁኔታዎች ተመሳሳይ</strong> የሚለው ክፍል የግጭት ዘዴውን፣ መለኪያ ክፍሎቹን፣ ትክክለኛነቱንና ከፍተኛውን የሙከራ ብዛት ይገልጻል። በሁኔታዎች መካከል የሚለያይ ቅንብር ከክፍሉ ውጪ ይቀራል።</li><li>የማለፊያ ወይም የመውደቂያ ወሰን የለም። ቁጥሮቹን በሚቀረጸው ስርዓት የንድፍ መስፈርቶች ላይ ያንብቡ።</li><li>በ<strong>ሁኔታዎች አስተዳዳሪ</strong> ግቤት ውስጥ የተሰጠው ምሳሌ ሁኔታዎችን በNet1 ላይ ያወዳድራል።</li></ul>';
// The Libraries chapter, in the entry for the Libraries box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_library_box">. Written from the code and held by
// dev/lpn-spike/user-guide-library-harness.js.
$ec_lang['lpn_guide_lib_kinds_term']='እያንዳንዱ ክፍል የያዘው';
$ec_lang['lpn_guide_lib_kinds_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>ስርዓቶች</strong></td><td>ስራው እስከሚቆይ ድረስ የሚደጋገም የማባዣዎች ዝርዝር፣ ለእያንዳንዱ የስርዓት ጊዜ ደረጃ አንድ ማባዣ። አዲስ ስርዓት 24 የ1 <strong>ማባዣዎች</strong> ነው። የስፕሬድሺት አምድ መለጠፍ የማባዣዎች ሳጥንን ይሞላል። ነባሪው የፍላጎት ስርዓት (ነባሪ) ተብሎ ምልክት የተደረገበት ሲሆን በ<strong>ቅንብሮች</strong>፣ <strong>ስሌት</strong>፣ <strong>ሃይድሮሊክስ</strong> ውስጥ ይመረጣል።</td></tr><tr><td><strong>ኩርባዎች</strong></td><td>በ<strong>የኩርባ ዓይነት</strong> የሚመረጡ አራት ዓይነቶች፦ <strong>የፓምፕ ሄድ</strong>፣ <strong>የፓምፕ ብቃት</strong>፣ <strong>የታንክ መጠን</strong> እና <strong>የቫልቭ ሄድ ኪሳራ</strong>። ነጥቦቹ የስፕሬድሺት አምድ ወይም ከEPANET ፋይል የተቀዱ መስመሮችን በሚቀበል ፍርግርግ ውስጥ ይገባሉ። አንድ ነጥብ ወይም ከዜሮ ፍሰት የሚጀምሩ ሦስት ነጥቦች ያሉት የፓምፕ ሄድ ኩርባ ይገጥማል፣ የ<strong>ቀመር</strong> መስመሩም ተስማሚውን ያሳያል፤ አንድ ነጥብ እንደ ንድፍ ነጥብ ይነበባል፣ የመዝጊያ ሄዱ የሄዱ 1.33334 እጥፍ እና ከፍተኛው ፍሰት የፍሰቱ 2 እጥፍ ሆኖ፣ EPANET እንደሚያነበው። ማንኛውም ሌላ የፓምፕ ሄድ ኩርባ፣ እና እያንዳንዱ ሌላ ዓይነት፣ ነጥቦቹን በቀጥተኛ መስመሮች ያያይዛል። ፓምፕ ወይም ቫልቭ ኩርባውን በ<strong>ንብረቶች</strong> ውስጥ ይገልጻል፣ በኩርባ ዝርዝሩ ውስጥ የመጨረሻው አማራጭ <strong>ኩርባዎችን አርም…</strong> ይህንን ክፍል ይከፍታል።</td></tr><tr><td><strong>የቧንቧ ዓይነቶች</strong></td><td>ብዙ ቧንቧዎች የሚያመለክቱት የዲያሜትር፣ ሻካሪነትና የምላሽ ኮፊሸንቶች ትርጉም። ንብረት በትርጉሙ ውስጥ ባዶ ሊተው ከዚያም ለእያንዳንዱ ቧንቧ ሊገባ ይችላል። በ<strong>ንብረቶች</strong> ውስጥ፣ የቧንቧ ዓይነት የሚገልጻቸው ዋጋዎች ተሰናክለዋል፣ <strong>ከቧንቧ ዓይነት ንጠል</strong> ደግሞ ወደ ቧንቧው ይገለብጣቸዋል፣ ቧንቧው ዓይነቱን መጠቀሙንም ያቆማል።</td></tr><tr><td><strong>ማገናኛዎች</strong></td><td>እያንዳንዳቸው ብዛት ያላቸው የማገናኛዎች ዝርዝሮች፣ ለቧንቧ ወይም ለቧንቧ ዓይነት ወደ አንድ ጥቃቅን (አካባቢያዊ) ኪሳራ ኮፊሸንት፣ k፣ ተደምረው። የሚቀርቡት ማገናኛዎች በEPANET 2.2 የተጠቃሚ መመሪያ ሰንጠረዥ 3.3 ውስጥ ያሉት አሥራ ሦስቱና <strong>ሌላ ማገናኛ</strong> ናቸው። አንዱን መምረጥ ኮፊሸንቱን ወደ ረድፉ ይገለብጣል፣ እዚያም ሊቀየር ይችላል።</td></tr><tr><td><strong>መቆጣጠሪያዎች</strong></td><td>እያንዳንዳቸው አንድ መግለጫ፣ በEPANET አገባብ፣ ለምሳሌ <code>LINK id OPEN IF NODE id BELOW value</code>። ከእያንዳንዱ በታች ሳጥኑ መረዳቱን ይገልጻል።</td></tr><tr><td><strong>ህጎች</strong></td><td>እያንዳንዳቸው ብዙ መስመሮች፣ በEPANET አገባብ፦ RULE፣ IF፣ AND፣ OR፣ THEN፣ ELSE እና PRIORITY። ከእያንዳንዱ በታች ሳጥኑ መነበቡን ይገልጻል።</td></tr></tbody></table>';
$ec_lang['lpn_guide_lib_refs_term']='ዳግም መሰየም፣ መሰረዝ፣ እና ንጥልን የሚያመለክተው';
$ec_lang['lpn_guide_lib_refs_def']='<p>መለያ በክፍሉ ውስጥ ይቀየራል። ባዶ መለያ፣ ወይም በተመሳሳይ ክፍል ውስጥ ቀድሞ ጥቅም ላይ የዋለ መለያ ተቀባይነት የለውም። ንጥልን ዳግም መሰየም ወደ እሱ ያሉትን ማጣቀሻዎች ሁሉ በመሠረት እና በእያንዳንዱ ሁኔታ ውስጥ ያንቀሳቅሳል። ለስርዓት፣ ማጣቀሻዎቹ የመገናኛ የፍላጎት ስርዓት እና የእያንዳንዱ የፍላጎት ምድቡ ስርዓት፣ የደንበኛ የፍላጎት ስርዓት፣ የማጠራቀሚያ የሄድ ስርዓት፣ የፓምፕ የፍጥነት ስርዓት እና ነባሪው የፍላጎት ስርዓት ናቸው።</p><p>ጥቅም ላይ ያለ ስርዓት ሊሰረዝ ይችላል፣ እያንዳንዱ ማጣቀሻውም ይጸዳል። ነባሪው የፍላጎት ስርዓት ከነበረ፣ ማሳወቂያ ስርዓት የሌላቸው መገናኛዎች አሁን የሚጠቀሙትን ይናገራል። ጥቅም ላይ ያለ ኩርባ፣ የቧንቧ ዓይነት ወይም የማገናኛ ዝርዝር አይሰረዝም። መልዕክቱ የሚጠቀሙትን አካሎች ይሰይማል፣ እያንዳንዳቸውም መጀመሪያ ሌላ ኩርባ ሊሰጣቸው፣ ወይም ከዓይነቱ ወይም ከዝርዝሩ ሊነጠሉ ይገባል።</p>';
$ec_lang['lpn_guide_lib_scn_term']='ቤተመዛግብት እና ሁኔታዎች';
$ec_lang['lpn_guide_lib_scn_def']='<p><strong>ቤተመዛግብት</strong>ቱ በእያንዳንዱ ሁኔታ ተመሳሳይ ናቸው። ሁኔታ አንድን አካል ወደ ሌላ ኩርባ፣ የቧንቧ ዓይነት፣ የማገናኛ ዝርዝር ወይም ስርዓት ሊያመለክት ይችላል፣ ይህም የዚያ አካል የራስ ዋጋ ነው፣ የንጥል ይዘት ግን አይተካም። በስርዓት፣ ኩርባ፣ የቧንቧ ዓይነት ወይም የማገናኛ ዝርዝር ላይ የተደረገ ማስተካከያ የትኛው ሁኔታ ቢከፈትም ለእያንዳንዱ ሁኔታ ይለውጠዋል። የመቆጣጠሪያ ስብስብም እንዲሁ ነው፦ ሁኔታ የሚጠቀምበትን የመቆጣጠሪያ ስብስብ ይመርጣል፣ በስብስብ ውስጥ ባሉ መቆጣጠሪያዎችና ህጎች ላይ የተደረገ ማስተካከያ ግን ያንን ስብስብ ለሚያስኬደው እያንዳንዱ ሁኔታ ይለውጠዋል። ነባሪው የፍላጎት ስርዓት ከንጥል ይልቅ ቅንብር ነው፣ ሁኔታም የራሱ ሊኖረው ይችላል።</p><p>በተከፈተው ሁኔታ ውስጥ ንቁ ያልሆነ አካልን የሚጠቅስ መቆጣጠሪያ ወይም ህግ በዚያ ሁኔታ ሩጫ ውስጥ ችላ ይባላል፣ የ<strong>ቤተመዛግብት</strong> ሳጥኑም ይዘረዝረዋል። ፕሮጀክቱ የሌለውን አካል የሚጠቅስ ደግሞ ከማስጠንቀቂያ ጋር ችላ ይባላል።</p>';
$ec_lang['lpn_guide_lib_ctl_term']='መቆጣጠሪያዎች እና ህጎች በሩጫ ውስጥ';
$ec_lang['lpn_guide_lib_ctl_def']='<p>መቆጣጠሪያ አንድ መግለጫ ነው፣ ለምሳሌ LINK 10 OPEN AT TIME 1። ህግ በRULE የሚጀምር የመስመሮች ክምር ነው። የገጹ ቋንቋ ምንም ይሁን ምን ቁልፍ ቃላትን በእንግሊዝኛ፣ ቁጥሮችን ደግሞ በፕሮጀክቱ መለኪያ ክፍሎች ይተይቡ። <strong>መቆጣጠሪያ ጨምር</strong> ከዚህ መረብ የተገነባ መግለጫ ያስገባል፣ ለማስተካከል ዝግጁ።</p><p>መቆጣጠሪያዎችና ህጎች ውጤትን የሚቀይሩት በተራዘመ ጊዜ ማስመሰያ ውስጥ ብቻ ነው፣ ማለትም <strong>ጠቅላላ የመሮጫ ጊዜ</strong> ከ0 ሲበልጥ። የተረጋጋ ሁኔታ መፍትሔን አንዳቸውም አይቀይሩትም። ሁለቱም ከፕሮጀክቱ ጋር ይቀመጣሉ፣ ወደ EPANET ፋይልም ይጻፋሉ።</p>';
$ec_lang['lpn_guide_lib_import_term']='ቤተመዛግብትን ከሌላ ፕሮጀክት ማስገባት';
$ec_lang['lpn_guide_lib_import_def']='<p><strong>ፋይል</strong>፣ <strong>አስገባ…</strong>፣ <strong>ቤተመዛግብት…</strong> ሌላ የፕሮጀክት ፋይል ይከፍታል፣ ሙሉ ቤተመዛግብትንም ከእሱ ወደ ይህ ፕሮጀክት ይገለብጣል። እዚህ ስሙ አስቀድሞ ጥቅም ላይ የዋለ ንጥል ይዘለላል፣ ይዘረዘራልም፣ ስለዚህ እዚህ ያለ ምንም አይቀየርም። ፋይሉና ፕሮጀክቱ አንድን መጠን በተለያዩ መለኪያ ክፍሎች ሲገልጹ ማስጠንቀቂያ ይታያል፣ ንጥሎቹም እንደተጻፉ ይገባሉ። ይህ ፕሮጀክት የሌለውን የማገናኛዎች ዝርዝር የሚያመለክቱ <strong>የቧንቧ ዓይነቶች</strong> ይዘረዘራሉ፤ ለመፍታት የማገናኛዎች ቤተመዛግብትን ከዚያው ፋይል ያስገቡ።</p>';
$ec_lang['lpn_guide_lib_example_def']='<p>የNet1 ምሳሌን ይክፈቱ እና <strong>ውሃ</strong>፣ <strong>ቤተመዛግብት</strong>ን ይምረጡ። <strong>ስርዓቶች</strong> ስርዓት 1ን፣ Demand Pattern፣ በ2:00 ልዩነት 12 ማባዣዎች ያሉት፣ 24:00ን የሚሸፍን፣ (ነባሪ) ተብሎ ምልክት የተደረገበት ይዟል። <strong>ኩርባዎች</strong> ኩርባ 1ን፣ Pump Curve for Pump 9፣ አንድ ነጥብ ያለው <strong>የፓምፕ ሄድ</strong> ኩርባ፣ 1500 gpm በ250 ft ይዟል። <strong>መቆጣጠሪያዎች</strong> ሁለት መግለጫዎች ይዟል፦ የመጀመሪያው ነጥብ 2 ከ110 በታች ሲወድቅ ግንኙነት 9ን ይከፍታል፣ ሁለተኛው ነጥብ 2 ከ140 በላይ ሲወጣ ይዘጋዋል። <strong>ህጎች</strong> የሰዓት ጊዜውን እና የታንክ 2 ደረጃን የሚፈትኑ ሁለት ህጎች ይዟል።</p><p><strong>ውሃ</strong>፣ <strong>አስላ</strong>ን፣ ከዚያም <strong>ውሃ</strong>፣ <strong>ዘገባዎች</strong>፣ <strong>የአቋም ለውጦች</strong>ን ይምረጡ። ፓምፕ L9 በ10:00 አሁን ዝግ ነው፣ በ15:00 አሁን ክፍት፣ በ21:00 አሁን ዝግ፣ ታንክ N2 ደግሞ በ22:00 አሁን እየወጣ ነው። በ<strong>መቆጣጠሪያዎች</strong> ውስጥ፣ በሁለተኛው መቆጣጠሪያ 140ን ወደ 135 ይቀይሩ እና <strong>ውሃ</strong>፣ <strong>አስላ</strong>ን እንደገና ይምረጡ። የመጨረሻው መዘጋት ወደ 20:00 ይሸጋገራል፣ ታንክ N2 ደግሞ በ21:00 አሁን እየወጣ ነው።</p>';
$ec_lang['lpn_guide_lib_notes_def']='<ul><li>ስርዓት ሩጫው እስከቆየ ድረስ ይደገማል፣ ስለዚህ መላውን ሩጫ መሸፈን አያስፈልገውም።</li><li>የEPANET ፋይል ለቧንቧ ዓይነት ወይም ለማገናኛ ዝርዝር ቦታ የለውም። ፋይሉ እያንዳንዱ ቧንቧ የሚያነባቸውን ቁጥሮች ይይዛል፣ ላኪውም የትኞቹ ቧንቧዎች እንደተጠፍጠፉ ይናገራል።</li><li>የ<strong>ቤተመዛግብት</strong> ሳጥኑ ቦታና መጠን በዚህ አሳሽ ውስጥ ይቀመጣሉ። ንጥሎቹ ከፕሮጀክቱ ጋር ይቀመጣሉ።</li></ul>';
// The Properties chapter, in the entry for the Properties box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_popup">. Held by dev/lpn-spike/user-guide-properties-harness.js.
$ec_lang['lpn_guide_prop_open_term']='ንብረቶችን መክፈት';
$ec_lang['lpn_guide_prop_open_def']='<p>በ<strong>ምረጥ</strong> ሁነታ፣ <strong>ንብረቶች</strong>ን ከአጠገቡ ወይም ሳጥኑ ለመጨረሻ ጊዜ በተንቀሳቀሰበት ቦታ ለመክፈት ነጥብ፣ ግንኙነት፣ ጽሑፍ ወይም ደንበኛ ይጫኑ። ሌላ አካል ወደ ምርጫው ለመጨመር Shift ተጭነው ይጫኑት። ከአንድ በላይ አካል ሲመረጥ፣ ሳጥኑ በሁሉም ላይ በአንድ ጊዜ ሊዘጋጅ የሚችለውን ይዘረዝራል (ከታች ያለውን በርካታ አካሎች ተመርጠዋል ይመልከቱ)። ስዕል የ<strong>ንብረቶች</strong> ሳጥን የለውም፣ ምክንያቱም ነጥቦቹ በካርታው ላይ ይስተካከላሉ።</p><p>የነጥብ ወይም የግንኙነት በቀኝ ጠቅ የሚከፈት ምናሌ <strong>ንብረቶችን ቅዳ</strong>፣ <strong>ንብረቶችን ወደ ምርጫው ለጥፍ</strong> እና <strong>የጊዜ ተከታታይ ግራፍ</strong> አለው። በንክኪ ስክሪን ላይ፣ ለተመሳሳይ ምናሌ አካሉን ተጭነው ይያዙ። <strong>የጊዜ ተከታታይ ግራፍ</strong> የተራዘመ ጊዜ ማስመሰያ ውጤቶችን ይፈልጋል።</p>';
$ec_lang['lpn_guide_prop_edit_term']='ዋጋን ማስተካከል';
$ec_lang['lpn_guide_prop_edit_def']='<p>ዋጋ መስኩ ሲጸድቅ፣ ከእሱ በመውጣት ወይም Enter በመጫን ይጸናል። በምልክቱ ውስጥ በተሰየመው መለኪያ ክፍል ይነበባል፣ ያለ ምንም ለውጥ፣ የካርታው ምልክት፣ <strong>ሠንጠረዦች</strong> እና ውጤቶቹም ይከተላሉ። የተሰሉ ዋጋዎች የሚተየብበት ሳጥን የሌላቸው የንባብ-ብቻ ረድፎች ናቸው። ለግንኙነት ግቤቶቹን ይከተላሉ፣ ለነጥብ ደግሞ በመካከላቸው ይቀመጣሉ። እነሱ በሚታየው ሰዓት የመጨረሻው ስሌት ውጤቶች ናቸው፣ <strong>በራስ-ሰር እንደገና አስላ</strong> ሲጸዳም የመጨረሻው <strong>አስላ</strong> ናቸው።</p><p>የቧንቧ ዓይነት የሚጠቀም ቧንቧ ዓይነቱ የሚገልጻቸውን ዋጋዎች ተሰናክለው ያሳያል። እነዚያን ዋጋዎች ወደ ቧንቧው ለመገልበጥ እና እዚያ ለማስተካከል <strong>ከቧንቧ ዓይነት ንጠል</strong>ን ይጫኑ።</p>';
$ec_lang['lpn_guide_prop_id_term']='መለያው';
$ec_lang['lpn_guide_prop_id_def']='<p>መለያው በርዕስ አሞሌው ውስጥ ይስተካከላል። ክፍት ቦታ ወይም የጥቅስ ምልክት መያዝ አይችልም፣ የነጥብ መለያ የሌላ ነጥብ፣ የግንኙነትም መለያ የሌላ ግንኙነት መሆን አይችልም። ነጥብ እና ግንኙነት ተመሳሳይ መለያ ሊኖራቸው ይችላል። የተከለከለ መለያ አሮጌውን በቦታው ይተዋል እና መልዕክት ያሳያል። አካልን ዳግም መሰየም የሁኔታ የራስ ዋጋዎቹን ከእሱ ጋር ይወስዳል።</p>';
$ec_lang['lpn_guide_prop_scn_term']='በሁኔታ ውስጥ';
$ec_lang['lpn_guide_prop_scn_def']='<p>ከመሠረት ሌላ ሁኔታ ውስጥ፣ ሁኔታዎች ሊተኩት በሚችሉት ዋጋ ላይ የተደረገ ማስተካከያ እንደ የተከፈተው ሁኔታ የራስ ዋጋ ይከማቻል፣ ረድፉም በግራው ምልክት ይደረግበታል። የ<strong>ሁኔታዎች አስተዳዳሪ</strong> ግቤት ምልክቶቹን ይገልጻል እና በእያንዳንዱ ሁኔታ ተመሳሳይ የሆነውን ይዘረዝራል፦ መለያ፣ <strong>መግለጫ</strong> እና <strong>ተለጣፊ</strong> ናቸው። ደንበኛ የሁኔታ ዋጋዎች የሉትም። ሁኔታዎችን መቀያየር <strong>ንብረቶች</strong>ን በተመሳሳይ አካል ላይ ክፍት ያደርጋል፣ አሁን የተከፈተውን ሁኔታ ዋጋዎች ያሳያል።</p>';
$ec_lang['lpn_guide_prop_multi_term']='በርካታ አካሎች ተመርጠዋል';
$ec_lang['lpn_guide_prop_multi_def']='<p>ርዕሱ ለምሳሌ 2 ተመርጠዋል ይነበባል። ሳጥኑ በምርጫው ውስጥ ላለ እያንዳንዱ የአካል ዓይነት አንድ ክፍል አለው፣ በዓይነቱ ስም እና በዚያ ዓይነት የአካሎች ብዛት የተሰየመ፣ ለምሳሌ ቧንቧዎች (2)፣ እያንዳንዱ ክፍል ሊታጠፍ ይችላል። ክፍል <strong>ሠንጠረዦች</strong> እንደ አምድ ያላቸውን እና በውስጡ ባለ እያንዳንዱ አካል ላይ ሊዘጋጁ የሚችሉ ንብረቶችን ይዘረዝራል። ውጤቶች እና የቧንቧ ዓይነት የሚገልጻቸው ዋጋዎች አይዘረዘሩም። ረድፍ አካሎቹ የሚጋሩትን ዋጋ ወይም የሚለያዩበት ቦታ የተለያዩ ያሳያል።</p><p>ወደ ረድፍ ዋጋ መተየብ በምርጫው ውስጥ ባለ የዚያ ዓይነት እያንዳንዱ አካል ላይ ያዘጋጀዋል። ያልተነካ ረድፍ ምንም አይጽፍም። ማሳወቂያ ቁጥሩን ይናገራል፣ ለምሳሌ ዲያሜትር (in) በ2 ላይ ተዘጋጅቷል፣ አንድ <strong>ቀልብስ</strong>ም ሙሉውን ረድፍ ይቀለብሳል። ከመሠረት ሌላ ሁኔታ ውስጥ ዋጋዎቹ እንደ የራስ ዋጋዎች ይከማቻሉ።</p>';
$ec_lang['lpn_guide_prop_example_def']='<p>የNet1 ምሳሌን ይክፈቱ እና ቧንቧ 10 ይጫኑ። <strong>ንብረቶች</strong> ግብዓቶችን ከዚያ በሚታየው ጊዜ ውጤቶችን ይዘረዝራል፦ <strong>ፍሰት</strong> 1866.2 gpm፣ <strong>ፍጥነት</strong> 2.4 ft/sec እና <strong>የሄድ ኪሳራ</strong> 19.12 ft H2O።</p><p>ቧንቧ 113 ይጫኑ እና ቧንቧ 31ን Shift-ጠቅ ያድርጉ። ርዕሱ 2 ተመርጧል ይላል፣ ብቸኛው ክፍል ቧንቧዎች (2) ነው፣ <strong>ዲያሜትር</strong>ም የተለያዩ ያሳያል፣ ምክንያቱም ቧንቧ 31 6 in. እና ቧንቧ 113 8 in. ናቸው። ለ<strong>ዲያሜትር</strong> 10 ያስገቡ። ማሳወቂያው በ2 ላይ <strong>ዲያሜትር</strong> (in) ተቀምጧል ይላል፣ ሁለቱም ቧንቧዎች 10 in. ናቸው፣ አንድ <strong>ቀልብስ</strong>ም ወደ 6 እና 8 in. ይመልሳቸዋል።</p>';
// The Settings chapter, in the entry for the Settings box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_settings_box">. Held by dev/lpn-spike/user-guide-settings-harness.js.
$ec_lang['lpn_guide_set_where_term']='ክፍሎች፣ እና ቅንብሮች የሚቀመጡበት';
$ec_lang['lpn_guide_set_where_def']='<p>በሳጥኑ ግራ በኩል ያለው ዝርዝር ወደ ክፍል ወይም ንዑስ ርዕስ ይዘላል። ክፍሎቹ <strong>እይታ</strong> (<strong>የነጥብ ምልክቶች</strong>፣ <strong>የነጥብ ቀለሞች</strong>፣ <strong>የግንኙነት ምልክቶች</strong>፣ <strong>የግንኙነት ቀለሞች</strong>፣ <strong>ደንበኛ</strong> እና <strong>ሁሉም</strong>)፣ <strong>ካርታ</strong>፣ <strong>ገጽ</strong>፣ <strong>አካሎች</strong> (<strong>የመለያ ቅድመ ቅጥያዎች</strong>፣ <strong>የመነሻ ዋጋዎች</strong> እና <strong>ብጁ ንብረቶች</strong>)፣ <strong>ስሌት</strong> (<strong>ፈታች</strong>፣ <strong>መለኪያ ክፍሎች</strong>፣ <strong>ጊዜ</strong>፣ <strong>ሃይድሮሊክስ</strong>፣ <strong>ኃይል</strong> እና <strong>የውሃ ጥራት</strong>) እና <strong>ምስጋና</strong> ናቸው። እያንዳንዱ ንዑስ ርዕስ ቅንብሮቹ <strong>ከፕሮጀክቱ ጋር ተቀምጧል</strong> ወይም <strong>በዚህ አሳሽ ውስጥ ተቀምጧል</strong> መሆናቸውን ይገልጻል። ከ<strong>ገጽ</strong> ስር ያሉት ቅንብሮችና በ<strong>ፈታች</strong> ውስጥ ያለው አንድ ረድፍ <strong>የሩጫ ሂደት ሳጥን አሳይ</strong>፣ በረድፉ ላይ ራሱ <strong>በዚህ አሳሽ ውስጥ ተቀምጧል</strong> ተብሎ ምልክት ተደርጎበታል፤ ከእነሱ በስተቀር ሁሉም ነገር ከፕሮጀክቱ ጋር ይቀመጣል።</p><p>በ<strong>ሠንጠረዦች</strong> ውስጥ ያለው <strong>ቅንብሮች</strong> ትር ተመሳሳዮቹን ቅንብሮች እንደ ረድፎች ከ<strong>ምድብ</strong>ና ከ<strong>ዋጋ</strong> ጋር ይዘረዝራል፣ ስለዚህ ቅንብርን እዚያም ማግኘትና መመርመር ይቻላል።</p>';
$ec_lang['lpn_guide_set_search_term']='መፈለግ';
$ec_lang['lpn_guide_set_search_def']='<p>በ<strong>ቅንብሮችን ፈልግ</strong> ውስጥ አንድ ወይም ከዚያ በላይ ቃላት ይተይቡ፣ ሁሉንም በስሙ ወይም በጠቋሚ ምክሩ የሚጠቅሱ ቅንብሮችን ብቻ ለመዘርዘር። ርዕስን የሚመስል ቃል በዚያ ርዕስ ስር ያለውን እያንዳንዱ ቅንብር ያሳያል። ለምሳሌ፣ opacity <strong>የምልክት ግልጽነት (0 እስከ 1)</strong> እና <strong>የበስተጀርባ ምስል ግልጽነት (0 እስከ 1)</strong>ን ይዘረዝራል፤ opacity symbol የመጀመሪያውን ብቻ ይዘረዝራል፤ እና sprinklers <strong>የመርጫ አርቃቂ</strong>ን ይዘረዝራል፣ ጠቋሚ ምክሩ ስለ sprinklers የሚጠቅሰው፣ ስሙ የማይጠቅሰው። ፍለጋው ምንም ቅንብር አይለውጥም።</p>';
$ec_lang['lpn_guide_set_scn_term']='በሁኔታ ውስጥ ያሉ ቅንብሮች';
$ec_lang['lpn_guide_set_scn_def']='<p>ከመሠረት ሌላ ሁኔታ ውስጥ፣ ሁኔታዎች ሊተኩት ለሚችሉት ቅንብር የተተየበ ዋጋ እንደ የራስ ዋጋ ይከማቻል፣ ረድፉም በሙሉ ነጥብ ምልክት ይደረግበታል። ሦስት ማዕዘን ከተከፈተው በታች ያሉ ሁኔታዎች የሚተኩትን ቅንብር ምልክት ያደርጋል። የ<strong>ሁኔታዎች አስተዳዳሪ</strong> ግቤት የትኞቹ ቅንብሮች ሊተኩ እንደሚችሉ ይዘረዝራል። መለኪያ ክፍሎች በእያንዳንዱ ሁኔታ ተመሳሳይ ናቸው። ነባሪዎችን መልስ ከመሠረት ውጭ ደብዛዛ ነው፣ እና እነዚህን አዲስ-አካል ዋጋዎች በእያንዳንዱ ነባር አካል ላይ ተግብር እዚያ ተከልክሏል፣ ምክንያቱም ስዕሉን ራሱ ይለውጣል።</p>';
$ec_lang['lpn_guide_set_units_term']='መለኪያ ክፍልን መቀየር';
$ec_lang['lpn_guide_set_units_def']='<p>እያንዳንዱ ብዛት በ<strong>መለኪያ ክፍሎች</strong> ውስጥ የራሱ መለኪያ ክፍል አለው። በፕሮጀክቱ ውስጥ ያሉ ዋጋዎች በዚያ መለኪያ ክፍል ሲገቡ፣ መቀየር መጀመሪያ ጥያቄ ይጠይቃል። <strong>ጎጂ ያልሆነ</strong> እያንዳንዱን ቁጥር እንደተተየበ ይይዛል እና በአዲሱ መለኪያ ክፍል ያነበዋል። <strong>ጎጂ</strong> ቁጥሮቹን በመቀየር ይጽፋቸዋል፣ ስለዚህ መረቡ በአካል ተመሳሳይ ይቆያል፣ እና <strong>ቀልብስ</strong> ካልተጠቀሙ በስተቀር የመጀመሪያዎቹ ቁጥሮች ይጠፋሉ፤ አንድ <strong>ቀልብስ</strong> ቁጥሮቹን እና መለኪያ ክፍሉን ይመልሳል። <strong>ይቅር</strong> ሁሉንም እንደነበረ ይተዋል።</p><p>በNet1 ላይ ምሳሌ፦ በ<strong>መለኪያ ክፍሎች</strong> ውስጥ ለ<strong>ዲያሜትር</strong> mm ይምረጡ። <strong>ጎጂ</strong> 13 ዋጋዎችን ይጽፋል፣ ቧንቧ 10 457.2 mm ይነበባል። <strong>ጎጂ ያልሆነ</strong> 13ቱን ዋጋዎች ብቻ ይተዋል፣ ቧንቧ 10 18 mm ይነበባል።</p>';
$ec_lang['lpn_guide_set_assets_term']='አዲስ አካሎች፣ እና ዋጋዎችን በነባሮቹ ላይ መተግበር';
$ec_lang['lpn_guide_set_assets_def']='<p><strong>የመለያ ቅድመ ቅጥያዎች</strong> እና <strong>የመነሻ ዋጋዎች</strong> ከአሁን በኋላ ለሚሳሉ አካሎች ናቸው። ቀድሞ የተሳሉ አካሎችን አይለውጡም። <strong>በሁሉም ላይ ተግብር</strong>፣ ከ<strong>የመለያ ቅድመ ቅጥያ</strong> አጠገብ፣ ለዚያ ዓይነት እያንዳንዱ ነባር አካል በቅድመ ቅጥያው የሚጀምር መለያ ይሰጣል፤ እያንዳንዱ ቁጥሩን ይይዛል፣ በቁጥር የማያበቃ መለያም አይለወጥም። እነዚህን አዲስ-አካል ዋጋዎች በእያንዳንዱ ነባር አካል ላይ ተግብር ከጥያቄ በኋላ እነዚያን ንብረቶች በእያንዳንዱ ነባር አካል ላይ ይተካል፣ ግን ምልክታቸው በካርታው ላይ ለሚታዩ ንብረቶች ብቻ። <strong>ቀልብስ</strong> ይመልሰዋል።</p>';
$ec_lang['lpn_guide_set_reset_term']='ነባሪዎችን መልስ እና እንደገና ጀምር';
$ec_lang['lpn_guide_set_reset_def']='<p>ነባሪዎችን መልስ መጀመሪያ ይጠይቃል፣ ከዚያም የተከፈተውን ፕሮጀክት <strong>የመለያ ቅድመ ቅጥያዎች</strong>ን፣ የአዲስ-አካል ዋጋዎችን፣ የፈታች ቅንብሮችን፣ የካርታ ገጽታን፣ የመግለጫ ቦታን እና የሚታዩ ምልክቶችን ወደ መጀመሪያ ዋጋዎቻቸው ይመልሳል። መረቡ አይለወጥም፣ ሌሎች ፕሮጀክቶች አይነኩም፣ አንድ <strong>ቀልብስ</strong>ም ቅንብሮቹን ይመልሳል።</p><p><strong>እንደገና ጀምር</strong> መጀመሪያ ይጠይቃል፣ ከዚያም በዚህ አሳሽ ውስጥ የተቀመጡትን እያንዳንዱን ፕሮጀክት፣ እያንዳንዱን የበስተጀርባ ምስል፣ ሁሉንም ቅንብሮች እና የመለኪያ ክፍል ምርጫዎች ይሰርዛል፣ ገጹንም አዲስ ጎብኚ እንደሚያየው እንደገና ይጭናል። ሊቀለበስ አይችልም።</p>';
// The Toolbar chapter (Task 785), terms in the Toolbar section above its rows. Held by
// dev/lpn-spike/user-guide-toolbar-harness.js.
$ec_lang['lpn_guide_tb_row_term']='ረድፍን ማንበብ';
$ec_lang['lpn_guide_tb_row_def']='<p>እያንዳንዱ ረድፍ አንድ የመሳሪያ አሞሌ አዝራር ነው፣ በአሞሌው ቅደም ተከተል፣ በቡድኖች መካከል መስመር ሆኖ። ረድፍ የአዝራሩን ምልክት፣ ስም እና ጠቋሚ ምክር፣ ከዚያም ቁልፎቹን ያሳያል። ተመሳሳይ ነገር የሚያደርግ የምናሌ ረድፍ ካለ፣ ረድፉ ደግሞ በሚለው ቃል በኋላ የምናሌውን መንገድ ያሳያል። ረድፍ መጫን በመሳሪያ አሞሌው ላይ ያለውን አዝራር ያመለክታል። አዝራሩን በጭራሽ አያስኬድም። አዝራሩ በስክሪኑ ላይ በማይኖርበት ጊዜ፣ ረድፉ ተመሳሳይ ነገር የሚያደርገውን የምናሌ ረድፍ ይከፍታል።</p>';
$ec_lang['lpn_guide_tb_dim_term']='ደብዛዛ ስሞች';
$ec_lang['lpn_guide_tb_dim_def']='<p>ደብዛዛ ስም አሁን በስክሪኑ ላይ የሌለ አዝራር ነው። በስክሪኑ ላይ ያለ አዝራር በዚያ ቅጽበት መሥራት ቢችልም ባይችልም ደብዛዛ አይሆንም። <strong>አስላ</strong> <strong>በራስ-ሰር እንደገና አስላ</strong> ሲመረጥ ደብዛዛ ነው፣ ምክንያቱም አዝራሩ የሚታየው ያ ቅንብር ሲጸዳ ብቻ ነው።</p><p>በስልክ ላይ በቁመት ሁነታ፣ አምስቱ የማስኬጃ መቆጣጠሪያዎች ብቻ በመሳሪያ አሞሌው ላይ ይቀራሉ። ሌላው ስም ሁሉ ደብዛዛ ነው፣ አንዱን መጫን ተመሳሳይ ነገር የሚያደርገውን የምናሌ ረድፍ ይከፍታል። <strong>የታችኛው ፓነል</strong> አዝራር የምናሌ ረድፍ የለውም፣ ስለዚህ ረድፉ መቆጣጠሪያው በስክሪኑ ላይ እንደሌለ ብቻ ሊናገር ይችላል።</p>';
$ec_lang['lpn_guide_tb_two_term']='የማዕዘን ሦስት ማዕዘን ያላቸው አዝራሮች';
$ec_lang['lpn_guide_tb_two_def']='<p><strong>ሁሉንም አሳይ</strong> እና <strong>መስኮት ምረጥ</strong> በታችኛው ቀኝ ማዕዘን ትንሽ ሦስት ማዕዘን አላቸው። አዝራሩን ሁለተኛ ጊዜ መጫን፣ በመካከሉ ምንም ሳይጫን፣ ይለውጠዋል፦ <strong>ሁሉንም አሳይ</strong> ወደ <strong>የመስኮት ማጉላት</strong> ይለወጣል፣ <strong>መስኮት ምረጥ</strong> ደግሞ በመስኮት፣ ላሶ እና ባለብዙ ጎን ቅርጾች ውስጥ ያልፋል። የ<strong>ሁሉንም አሳይ</strong> ማዕዘን መጫን እይታውን ሳያስተካክል <strong>የመስኮት ማጉላት</strong>ን ወዲያውኑ ያስገባል።</p>';
// The Menus chapter (Task 785), two terms after the ruled keys table. Held by dev/lpn-spike/user-guide-menus-harness.js.
$ec_lang['lpn_guide_mn_list_term']='የምናሌ ዝርዝሩን ማንበብ';
$ec_lang['lpn_guide_mn_list_def']='<p>ዝርዝሩ ከምናሌዎቹ ራሳቸው የተሳለ ነው፦ <strong>ፋይል</strong>፣ <strong>አርትዕ</strong>፣ <strong>ካርታ</strong>፣ <strong>ውሃ</strong> እና <strong>እገዛ</strong>፣ እያንዳንዱ በራሱ ርዕስ ስር፣ የንዑስ ምናሌ ረድፎች ከሚከፍተው ረድፍ በታች ገባ ብለው እና በቡድኖች መካከል መስመር ሆኖ። አሁን የተደበቁ ረድፎችን፣ በምናሌ ውስጥ ያሉ ርዕሶችን፣ እና ከፕሮጀክቱ ወይም ከአሳሹ የተሰየሙ ረድፎችን፣ ለምሳሌ የሁኔታ ስሞችን፣ ይተዋል። አንድ ንዑስ ምናሌ ጥልቀት ብቻ ይሄዳል፣ ለቋንቋ ምናሌም ግቤት የለውም። አሁን የተሰናከለ ረድፍ ተሰናክሏል የሚል ምልክት ሳይኖረው አሁንም ይዘረዘራል። ረድፍ መጫን ምናሌውን እና ንዑስ ምናሌውን ያ ረድፍ ተመልክቶ ይከፍታል። ረድፉን በጭራሽ አያስኬድም።</p>';
$ec_lang['lpn_guide_mn_kbd_term']='ምናሌዎችን ከቁልፍ ሰሌዳ';
$ec_lang['lpn_guide_mn_kbd_def']='<p>ከAlt+Shift በኋላ ያሉት ፊደላት በቋሚ ቦታ ያሉ ቁልፎች ናቸው፣ F ለ<strong>ፋይል</strong>፣ E ለ<strong>አርትዕ</strong>፣ M ለ<strong>ካርታ</strong>፣ W ለ<strong>ውሃ</strong>፣ H ለ<strong>እገዛ</strong>፣ እና L ለቋንቋ፣ በእያንዳንዱ የቁልፍ ሰሌዳ አቀማመጥ እና በእያንዳንዱ ቋንቋ። ከF10 በኋላ፣ የምናሌው ፊደል ብቻውን ይከፍተዋል፣ በምናሌ አሞሌው ላይ Esc ደግሞ ትኩረቱን ወደነበረበት ይመልሳል።</p><p>ጠቋሚ ብቻ ሊጠቀምባቸው የሚችሉ ረድፎች ፊደል የላቸውም፣ የቀስት ቁልፎችም ይዘልሏቸዋል። እነሱም <strong>መታጠፊያዎች</strong>፣ ሦስቱ የአካባቢ ምርጫዎች፣ የ<strong>አስገባ</strong> መሳሪያዎች፣ <strong>የመስኮት ማጉላት</strong> እና <strong>ስክሪንሾት</strong> ናቸው።</p>';
// The Map chapter (Task 785): terms after the ruled keys table. Held by dev/lpn-spike/user-guide-map-harness.js.
$ec_lang['lpn_guide_map_undo_term']='ቀልብስ እና መልስ';
$ec_lang['lpn_guide_map_undo_def']='<p>Ctrl+Z የመጨረሻውን ለውጥ ይቀለብሳል፣ Ctrl+Y ወይም Ctrl+Shift+Z ደግሞ ይመልሰዋል። በ<strong>ሠንጠረዦች</strong> ክፍል ውስጥ፣ ክፍሉ ሲመረጥ ብቻ ቁልፎቹ የፕሮጀክቱ ናቸው፣ መተየብ ከጀመረ በኋላ ደግሞ የክፍሉ ጽሑፍ ናቸው። ገጹ የመጨረሻዎቹን 20 ደረጃዎች በማህደረ ትውስታ ውስጥ ብቻ ይይዛል፣ ፕሮጀክት መቀየር ያጠፋቸዋል። ደረጃ ሁኔታዎቹን፣ የተከፈተውን ሁኔታ እና መለኪያ ክፍሎቹን ከስዕሉ ጋር ይመልሳል።</p>';
$ec_lang['lpn_guide_map_del_def']='<p>ሰርዝ ወይም Backspace ምርጫውን ይሰርዛል፣ በመስክ ውስጥ በሚተይቡበት ጊዜ ካልሆነ፣ ያኔ ቁልፉ የመስኩን ጽሑፍ ያስተካክላል። ምንም ባልተመረጠ ጊዜ ሰርዝ ምንም እንዳልተመረጠ መልእክት ያሳያል፣ Backspace ደግሞ ምንም አያደርግም። አንድ <strong>ቀልብስ</strong> የበርካታ አካሎችን መሰረዝ ይቀለብሳል። ከመሠረት ሌላ ሁኔታ ውስጥ፣ ሰርዝ በመሠረት ውስጥ ያለ አካልን አያስወግድም፤ ምን እንደሚያደርግ የ<strong>ሁኔታዎች አስተዳዳሪ</strong> ግቤት ይገልጻል።</p>';
$ec_lang['lpn_guide_map_esc_term']='Esc';
$ec_lang['lpn_guide_map_esc_def']='<p>ምናሌን፣ ተቆልቋይ ዝርዝርን ወይም ሳጥንን የሚዘጋ Esc ሌላ ምንም አያደርግም። የ<strong>ንብረቶች</strong>፣ የ<strong>ቅንብሮች</strong> እና የ<strong>ቤተመዛግብት</strong> ሳጥኖች የሚዘጉት ትኩረቱ በሳጥኑ ውስጥ ሆኖ ጠቋሚው በላዩ ላይ ሲሆን ብቻ ነው። ከእነዚህ ምንም ክፍት ባልሆነ ጊዜ፣ Esc ንቁውን መሳሪያ ወደ <strong>ምረጥ</strong> ይመልሳል፣ በ<strong>ምረጥ</strong> ደግሞ ምርጫውን ያጸዳል። ግማሽ የተሳለ ቧንቧ ለመተው አንድ Esc ይወስዳል፣ ወደ <strong>ምረጥ</strong> ለመመለስ ሁለተኛ። በመስክ ውስጥ Esc የመስኩ ነው።</p>';
$ec_lang['lpn_guide_map_letters_term']='ፊደላት፣ አሃዞች እና የማጉያ ቁልፎች';
$ec_lang['lpn_guide_map_letters_def']='<p>W <strong>የመስኮት ማጉላት</strong>ን ይጀምራል፣ A አካባቢ መምረጥን ይጀምራል (A እንደገና መጫን መስኮቱን፣ ላሶውን እና ባለብዙ ጎኑን ያፈራርቃል)፣ F ደግሞ ስዕል ይስላል። የ plus ወይም equals ቁልፍ ያጎላል፣ የ minus ቁልፍ ያሳንሳል፣ በአንድ የመንኮራኩር ደረጃ። እነዚህ ቁልፎች እና ከ0 እስከ 9 ያሉ አሃዞች ሌላ ቁልፍ አቋራጭ ሲያደርጋቸው፣ ለምሳሌ Ctrl+C፣ በካርታው ላይ ምንም አያደርጉም፣ በመስክ ውስጥ በሚተይቡበት ጊዜም ምንም አያደርጉም፣ የክፍት ምናሌ ፊደላትንም ለረድፎቹ ይተዋሉ። በተመረጠ የ<strong>ሠንጠረዦች</strong> ክፍል ላይ የተተየበ አሃዝ መሳሪያ ከመምረጥ ይልቅ ክፍሉን ይተካዋል።</p>';
// The Tables chapter (Task 785): terms after the two ruled key tables. Held by dev/lpn-spike/user-guide-tables-harness.js.
$ec_lang['lpn_guide_tbl_tabs_term']='ትሮቹ';
$ec_lang['lpn_guide_tbl_tabs_def']='<p>ፓነሉን ለመክፈት <strong>የታችኛው ፓነል</strong> አዝራርን ይጫኑ ወይም <strong>ውሃ</strong>፣ <strong>ሠንጠረዦች</strong>ን ይምረጡ። ትሮቹ ከግራ ወደ ቀኝ፦ <strong>መገናኛዎች</strong>፣ <strong>ማጠራቀሚያዎች</strong>፣ <strong>ታንኮች</strong>፣ <strong>ቧንቧዎች</strong>፣ <strong>ፓምፖች</strong>፣ <strong>ቫልቮች</strong>፣ ጽሑፍ፣ <strong>ደንበኞች</strong>፣ <strong>ስዕሎች</strong>፣ <strong>ቅንብሮች</strong>፣ <strong>ሁኔታዎች</strong>፣ <strong>የጊዜ ተከታታይ</strong>፣ <strong>መገለጫ</strong>፣ <strong>ድግግሞሽ</strong> እና <strong>የፍሰት ሚዛን</strong> ናቸው። የ<strong>ሁኔታዎች</strong> ትር የሚታየው <strong>መሰረታዊ ሁነታ</strong> ሲጸዳ ነው። የአምድ ስፋት፣ ቅደም ተከተል እና መታየት በዚህ አሳሽ ውስጥ ይቀመጣሉ፣ በፕሮጀክቱ ውስጥ አይደለም።</p>';
$ec_lang['lpn_guide_tbl_cell_term']='ክፍልን መምረጥ፣ ማስገባት እና ማስተካከል';
$ec_lang['lpn_guide_tbl_cell_def']='<p>ክፍል ከሦስት ሁኔታዎች በአንዱ ነው። ሲመረጥ ብቻ፣ የቀስት ቁልፎች ከክፍል ወደ ክፍል ይሄዳሉ፣ Ctrl+Z ደግሞ የፕሮጀክቱ <strong>ቀልብስ</strong> ነው። በተመረጠ ክፍል ላይ ቁምፊ መተየብ ግቤት ይጀምራል፦ የተተየበው ጽሑፍ ዋጋውን ይተካል፣ የቀስት ቁልፍም ያስገባዋል እና ወደ ቀጣዩ ክፍል ይሄዳል። F2 ወይም ሁለቴ መጫን ክፍሉን ለማስተካከል ይከፍተዋል፦ ጠቋሚው በዋጋው ውስጥ ነው፣ የቀስት ቁልፎችም ጠቋሚውን ያንቀሳቅሳሉ። በግቤት እና በማስተካከል ውስጥ Ctrl+Z መተየቡን ይቀለብሳል። Esc ግቤቱን ወይም ማስተካከሉን ይሰርዛል እና ክፍሉን እንደተመረጠ ይተዋል።</p>';
$ec_lang['lpn_guide_tbl_fill_term']='መሙላት፣ ማጣሪያዎች እና ሁኔታዎች';
$ec_lang['lpn_guide_tbl_fill_def']='<p>Ctrl+D የተመረጠን ክልል ከላይኛው ረድፍ ወደታች ይሞላል፣ Ctrl+Enter ደግሞ በንቁው ክፍል ዋጋ ይሞላዋል። ሁለቱም የ<strong>መለያ</strong> አምድን እና የንባብ-ብቻ ክፍሎችን ይተዋሉ፣ መልዕክትም ስንት ክፍሎች እንደተሞሉ እና ስንቱ እንዳልተቀየሩ ይናገራል። Ctrl+Shift+L በካርታው ላይ የተመረጡትን አካሎች ብቻ ያሳያል። ማጣሪያ ሲበራ፣ Ctrl+A እና Ctrl+D በሚታዩት ረድፎች ላይ ብቻ ይሠራሉ፣ ከአሁን በኋላ የማይስማማ ሆኖ የተስተካከለ ረድፍ ማጣሪያው እንደገና እስኪተገበር ድረስ ይቆያል።</p><p>ከመሠረት ሌላ ሁኔታ ውስጥ፣ የክፍል ማስተካከያ፣ Ctrl+D፣ Ctrl+Enter እና መለጠፍ እንደ የተከፈተው ሁኔታ የራስ ዋጋዎች ይከማቻሉ።</p>';
// The Boxes chapter (Task 785): terms after Tom's two paragraphs. Held by dev/lpn-spike/user-guide-boxes-harness.js.
$ec_lang['lpn_guide_bx_dock_term']='ማያያዝ እና ትሮች';
$ec_lang['lpn_guide_bx_dock_def']='<p>የሳጥን ርዕስ አሞሌ ጥግ <strong>በካርታው በግራ በኩል አያይዝ</strong>፣ <strong>በካርታው በቀኝ በኩል አያይዝ</strong> እና <strong>ተንሳፋፊ</strong> አለው፣ ሳጥኑ ከተተከለ በኋላ ደግሞ <strong>በራስ-ሰር ደብቅ</strong>። የተተከለ ሳጥን ከካርታው አጠገብ ያለ ዓምድ ነው። <strong>በራስ-ሰር ደብቅ</strong> ሲኖር፣ በካርታው ጠርዝ ላይ ባለ ቀጭን ሰቅ ላይ ያለ ትር ነው። ትሩ ሳጥኑን በማንዣበብ ይከፍታል፣ በመዳፊት ወይም በብዕር 150 ms በኋላ፣ ወይም በጠቅታ ወይም በመንካት። ጠቋሚው ከሳጥኑ ሲወጣና ትኩረቱ በውስጡ ባልሆነ ጊዜ፣ ከውጪ የትም ሲጫኑ፣ ወይም Esc ሲጫኑ ሳጥኑ ወደ ትሩ ይታጠፋል። የታጠፈ ሳጥን አሁንም ክፍት ነው። የሚከፍተው የምናሌ ረድፍ ወይም የመሣሪያ አሞሌ ቁልፍ ከትሩ ያሰፋዋል።</p><p>የተተከለ ሳጥንን በርዕስ አሞሌው መጎተት ያንሳፍፈዋል፣ በራስ-ሰር መደበቅንም ያጠፋል። በአንድ ጎን የተተከሉ ሳጥኖች አንድ ስፋት ይጋራሉ፣ ካርታውም ቢያንስ 320 px ይይዛል። ትሮች በመጎተት ወይም በትኩረት ባለ ትር ላይ Alt+Up ወይም Alt+Down በመጫን እንደገና ይደረደራሉ።</p>';
$ec_lang['lpn_guide_bx_keep_term']='ሳጥን የሚያስታውሰው';
$ec_lang['lpn_guide_bx_keep_def']='<p>እያንዳንዱ ሳጥን በዚህ አሳሽ ውስጥ የት እንደሚንሳፈፍ፣ መጠኑን፣ ክፍት መሆኑን፣ የሚያያዝበትን ወገን፣ በራስ-ሰር መደበቁን፣ የተያያዘ ስፋቱን እና የትሩን ቦታ ያስታውሳል። <strong>ንብረቶች</strong>፣ <strong>የወሳኝነት ትንተና</strong>፣ <strong>የፍላጎት ማመጣጠኛ</strong> እና <strong>ካሊብሬሽን</strong> የሚያያዙበትን ወገን፣ በራስ-ሰር መደበቅን፣ የትር ቦታን እና ክፍት መሆናቸውን ብቻ ያስታውሳሉ፤ የሚንሳፈፉበት ቦታ ለአንድ የገጽ ጭነት ብቻ ይቆያል። የተቀመጠ አቀማመጥ የሌለው አሳሽ አንዳንድ ሳጥኖች እንደ ትር ተያይዘው ይጀምራል፣ ሳጥን እስኪቀየር ድረስም ምንም አይከማችም።</p>';
$ec_lang['lpn_guide_bx_phone_term']='በስልክ ላይ';
$ec_lang['lpn_guide_bx_phone_def']='<p>በ640 px ወይም ከዚያ ባነሰ ስፋት፣ የተተከለ ሳጥን ሁልጊዜ በራስ-ሰር የሚደበቅ ትር ነው፣ በካርታው ላይም እንደ ፓነል ይከፈታል። ምንም አይቆለፍም። ያልተተከለ ሳጥን መስኮቱን ይሞላል።</p>';
// The Fire flow analysis chapter (Task 785), in the entry for its box. Held by dev/lpn-spike/user-guide-fireflow-harness.js.
$ec_lang['lpn_guide_ff_asks_term']='ከእያንዳንዱ መገናኛ የሚጠየቀው';
$ec_lang['lpn_guide_ff_asks_def']='<p>እያንዳንዱ የተፈተነ መገናኛ ሁለት ፈተናዎች ያገኛል፣ በማያ ገጹ ላይ ባለው የጊዜ ደረጃ እና በተከፈተው ሁኔታ ውስጥ በመረቡ ቅጂ ላይ። የመጀመሪያው ቀሪ ግፊቱን እየያዘ መገናኛው ምን ያህል ፍሰት ማድረስ እንደሚችል ይጠይቃል። በመገናኛው ላይ ፍሰት ይወሰዳል፣ ተደጋጋሚ መፍትሄዎችም ከ10000 gpm ጣሪያ ድረስ ያጠባሉታል። በጣሪያው ላይም ቀሪ ግፊቱን የሚይዝ መገናኛ ከጣሪያው በላይ እንደሚያደርስ ሪፖርት ይደረጋል። ሁለተኛው ፈተና፣ የንድፍ ማረጋገጫ፣ በመገናኛው ላይ የሚያስፈልገውን ፍሰት ይወስዳል፣ በስፋቱ ውስጥ ያለ ሌላ መገናኛ ከ<strong>የሚፈቀድ ዝቅተኛ የስርዓት ግፊት</strong> በታች ይወድቃል ወይም በስፋቱ ውስጥ ያለ ቧንቧ ከ<strong>የሚፈቀድ ከፍተኛ ፍጥነት</strong> በላይ ይሮጣል ወይ ብሎም ይጠይቃል። ስፋቱ <strong>ምንም</strong> ሲሆን የንድፍ ማረጋገጫ አይደረግም።</p><p>የራሱ <strong>የሚያስፈልግ የእሳት ፍሰት</strong> ንብረት ያለው መገናኛ በዚያ ዋጋ ይፈተናል፣ ሌሎቹ መገናኛዎች ሁሉ በሳጥኑ ውስጥ ባለው ዋጋ።</p>';
$ec_lang['lpn_guide_ff_result_term']='ውጤቶቹን ማንበብ';
$ec_lang['lpn_guide_ff_result_def']='<p>ማጠቃለያው ሁሉንም ምርመራዎች ያለፉ መገናኛዎችን፣ የእሳት ፍሰቱን ያልፈጸሙ መገናኛዎችን፣ እና የቀረውን ስርዓት የነኩ መገናኛዎችን ይቆጥራል። ሠንጠረዡ ለእያንዳንዱ የተፈተነ መገናኛ ይዘረዝራል፦ ምንም የእሳት ፍሰት ሳይወሰድ ያለውን <strong>ስታቲክ ግፊት</strong>፣ <strong>የሚያስፈልግ ፍሰት</strong>፣ <strong>በሚያስፈልገው ፍሰት ላይ ያለ ግፊት</strong>፣ <strong>የሚገኝ ፍሰት</strong>፣ <strong>የተያዘ ቀሪ ግፊት</strong>፣ የንድፍ ምርመራው <strong>ትልቁ ተጽዕኖ</strong> እና <strong>የንድፍ ገደብ</strong>፣ የ<strong>ሩጫዎች</strong> ብዛት ይህም የመላው መረብ መፍትሔዎች ብዛት ነው፣ እና <strong>የውድቀት ዓይነቶች</strong>። ቁጥር የሌለው ክፍል ሰረዝ ያሳያል፣ ዜሮ በጭራሽ። ሊፈታ ያልቻለ መገናኛ ከቁጥሮች ይልቅ ምክንያቱን ያሳያል። ሠንጠረዡ ቢበዛ 200 መገናኛዎችን ያትማል እና ስንቱን እንዳላተመ ይናገራል።</p>';
$ec_lang['lpn_guide_ff_marks_term']='ቀለበቶች፣ አቁም እና በአንድ ጊዜ አንድ ትንተና';
$ec_lang['lpn_guide_ff_marks_def']='<p>ከሩጫ በኋላ፣ የእያንዳንዱ የተፈተነ መገናኛ ክብ በውጤቱ መሠረት በካርታው ላይ ይከበባል፣ ከበቦቹም በቀለም ብቻ ሳይሆን በመስመር ዘይቤም ይለያያሉ። በካርታው ላይ የተመረጡትን መገናኛዎች ብቻ ለመፈተን <strong>የተመረጡ መገናኛዎች</strong>ን ይምረጡ፤ የተመረጠ ሌላ ማንኛውም ነገር ይቆጠራል እና አይፈተንም። <strong>አቁም</strong> ሩጫን ያቆማል እና ቀድሞ የተጠናቀቁትን መገናኛዎች ይይዛል። ከእሳት ፍሰት፣ ወሳኝነት እና የፍላጎት ማመጣጠኛ ትንተናዎች አንዱ ብቻ በአንድ ጊዜ ይሮጣል።</p>';
$ec_lang['lpn_guide_ff_example_def']='<p>የNet1 ምሳሌን ይክፈቱ፣ <strong>ውሃ</strong>፣ <strong>ተንትን</strong>፣ <strong>የእሳት ፍሰት ትንተና…</strong>ን ይምረጡ፣ እና ሳጥኑ እንደተከፈተ <strong>አሩጥ</strong>ን ይጫኑ። የጊዜ ደረጃው 0:00 ነው፣ ሩጫውም መላውን መረብ 135 ጊዜ ይፈታል። ከዘጠኙ መገናኛዎች ስምንቱ ሁሉንም ምርመራዎች ያልፋሉ። መገናኛ N32 የእሳት ፍሰቱን ይወድቃል፦ ስታቲክ ግፊቱ 111 psi ነው፣ በሚያስፈልገው 1000 gpm 1.19 psi ብቻ ይቀራል፣ የሚገኘው ፍሰቱም 892 gpm ነው። መገናኛ N31 1339 gpm ማድረስ ይችላል፣ መገናኛ N12 ደግሞ ከ10000 gpm በላይ።</p>';
// The Criticality analysis chapter (Task 785). Held by dev/lpn-spike/user-guide-criticality-harness.js.
$ec_lang['lpn_guide_cr_case_term']='እያንዳንዱ ጉዳይ የሚያደርገው';
$ec_lang['lpn_guide_cr_case_def']='<p>በስፋቱ ውስጥ ላለ እያንዳንዱ ግንኙነት፣ ግንኙነቱ በመረቡ ቅጂ ላይ ንቁ እንዳይሆን ይደረጋል፣ ቅጂውም በማያ ገጹ ላይ ባለው የጊዜ ደረጃ በተከፈተው ሁኔታ ውስጥ ይፈታል። አንድ ስራ ለእያንዳንዱ ግንኙነት አንድ መፍትሄ እና ምንም ሳይሰበር አንድ ተጨማሪ ነው። ወደ ማጠራቀሚያ ወይም ታንክ ምንም ክፍት መንገድ የሌለው መገናኛ ተቆርጧል ይባላል፦ ከመፍትሄው በፊት ይወገዳል፣ ፍላጎቱም እንደ <strong>ያልተሟላ ፍላጎት</strong> ይቆጠራል። ታንክ ምንጭ አይደለም። ኪሳራው ፍላጎት ያለው መገናኛን ወደ ማጠራቀሚያ ወይም ወደ አቅራቢ መገናኛ (አሉታዊ ፍላጎት ያለው መገናኛ) ምንም ክፍት መንገድ የሌለው የሚያደርግ ግንኙነት፣ ግፊቶቹ ምንም ቢሆኑ፣ እንደወደቀ ይመደባል፣ እነዚያ መገናኛዎችም ያለ አቅርቦት የቀሩ ከሚሉት ቃላት በኋላ በተቆረጡት አምድ ውስጥ ይዘረዘራሉ፤ ራሱ የተቆረጠ አቅራቢ መገናኛም እዚያ ይዘረዘራል። በጠቅላላው ማስመሰያ ታንክ እስኪባዛ ድረስ ያቀርባል፣ ይህንንም የታንክ-ባዶ አምድ ይዘግባል፣ ስለዚህ በታንክ ብቻ የሚመገብ መገናኛ ያለ አቅርቦት የቀረ ተብሎ አይዘረዘርም። አሁንም ከተገናኙት መገናኛዎች መካከል፣ <strong>ከዝቅተኛው በታች ያሉ መገናኛዎች</strong> ግፊታቸው ከ<strong>የሚፈቀድ ዝቅተኛ ግፊት</strong> በታች የሚወድቁትን ይዘረዝራል። ምንም ሳይሰበር አስቀድሞ ከእሱ በታች የሆነ መገናኛ በየትኛውም ግንኙነት ላይ አይቆጠርም፣ ማጠቃለያውም ስንት እንደሆኑ ይገልጻል። <strong>የሚፈቀድ ዝቅተኛ ግፊት</strong> በ<strong>የእሳት ፍሰት ትንተና</strong> ውስጥ ካለው <strong>የሚፈቀድ ዝቅተኛ የስርዓት ግፊት</strong> ሳጥን ጋር አንድ ዓይነት ቅንብር ነው።</p>';
$ec_lang['lpn_guide_cr_dead_term']='የሞቱ ጫፎች እና ዝርዝሩ';
$ec_lang['lpn_guide_cr_dead_def']='<p>የሞተ-ጫፍ ግንኙነት ማለት መወገዱ በእሱ በኩል ብቻ ሊደረስባቸው የሚችሉ መገናኛዎችን የሚያቋርጥ ነው። ከእሱ ባሻገር ያለው ሁሉ የእሱ ኪሳራ ነው፣ ስለዚህ <strong>የሞቱ ጫፎችን ዝለል</strong> ሲመረጥ ግንኙነቱ አይፈታም፣ ማጠቃለያውም ስንቶች እንደተዘለሉ ይናገራል። ዝርዝሩ ለእያንዳንዱ ግንኙነት <strong>ያልተሟላ ፍላጎት</strong>ን፣ <strong>የተቋረጡ መገናኛዎች</strong>ን እና <strong>ከዝቅተኛው በታች ያሉ መገናኛዎች</strong>ን ያሳያል፣ እያንዳንዱ በቁጥሩ እና በመጀመሪያዎቹ አምስት መለያዎች፣ በመለያ ላይ መጫንም በካርታው ላይ ወደ እሱ ይወስዳል። ስርዓቱን የሚያስከፍሉ ግንኙነቶች የአምድ ርዕስ ለመደርደር እስኪጫን ድረስ መጀመሪያ ይዘረዘራሉ፣ ማጠቃለያውም ከተፈተኑት ግንኙነቶች ብዛት ጋር ይቆጥራቸዋል። በካርታው ላይ የተመረጡትን ግንኙነቶች ብቻ ለመስበር <strong>የተመረጡ አገናኞች</strong>ን ይምረጡ።</p>';
$ec_lang['lpn_guide_cr_example_def']='<p>የNet1 ምሳሌን ይክፈቱ፣ <strong>ውሃ</strong>፣ <strong>ተንትን</strong>፣ <strong>የወሳኝነት ትንተና…</strong>ን ይምረጡ፣ <strong>የሚፈቀድ ዝቅተኛ ግፊት</strong> 116 ያስገቡ፣ እና <strong>አሩጥ</strong>ን ይጫኑ። የጊዜ ደረጃው 0:00 ነው፣ ሩጫውም መላውን መረብ 14 ጊዜ ይፈታል። L9 (ፓምፑ) እና L10 መረቡን ለማቅረብ ታንኩን ብቻ ይተዋሉ፣ ስለዚህ እያንዳንዳቸው እንደወደቀ ይመደባሉ እና መገናኛዎቹን ያለ አቅርቦት የቀሩ ብለው ይዘረዝራሉ። ከ13 ግንኙነቶች አራቱ ሲወጡ መገናኛን ከ116 psi በታች ይጥላሉ፦ L9 (N10፣ N11 እና N21)፣ L10 (N11 እና N21)፣ L111 (N21 እና N22) እና L112 (N21 እና N22)። ሁለት መገናኛዎች ምንም ሳይሰበር ቀድሞውኑ ከ116 psi በታች ናቸው እና አይቆጠሩም። Net1 ቀለበት ስላለው፣ አንድ ግንኙነት ማጣት መገናኛን በጭራሽ አይቆርጥም።</p>';
// The Demand scaling chapter (Task 785). Held by dev/lpn-spike/user-guide-demandscale-harness.js.
$ec_lang['lpn_guide_ds_run_def']='<p><strong>አሩጥ</strong> በተመረጡት መገናኛዎች ላይ ያሉትን ፍላጎቶች በ<strong>የፍላጎት ማመጣጠኛ</strong> ያባዛል፣ በስክሪኑ ላይ ባለው የጊዜ ደረጃ እና በተከፈተው ሁኔታ ውስጥ በመረቡ ቅጂ ላይ። ሁለት መፍትሔዎችን ያደርጋል፣ አንዱ ፍላጎቶቹ እንዳሉ፣ አንዱ ተመጣጥኖ። ውጤቱ <strong>ዝቅተኛ ግፊቶች</strong>ን እና <strong>ከፍተኛ ፍጥነቶች</strong>ን ይዘረዝራል፣ እያንዳንዱ <strong>የተመጣጠነ</strong> ዋጋ ካርታው ከሚያሳየው <strong>ያልተመጣጠነ</strong> ዋጋ አጠገብ። እያንዳንዱ ዝርዝር አሥር ረድፎችን ይይዛል፣ ሳጥኑም ስንት ግንኙነቶችን እንደማያሳይ ይናገራል። <strong>የፍላጎት ማመጣጠኛ</strong> በተከፈተው ሁኔታ የፍላጎት ማባዣ ላይ በተጨማሪ ይተገበራል፣ በፕሮጀክቱ ውስጥም በጭራሽ አይቀመጥም።</p>';
$ec_lang['lpn_guide_ds_find_def']='<p><strong>ፈልግ</strong> ከ0 እስከ 20 ያሉ የፍላጎት መጠኖችን፣ እስከ ቅርብ 0.01፣ ይፈልጋል፤ ለእያንዳንዱ የተመረጠ መገናኛ ቢያንስ <strong>የሚፈቀድ ዝቅተኛ ግፊት</strong>ን የሚይዝበትን ትልቁን። መጠኑን እና እዚያ ያለውን ዝቅተኛ ግፊት ሪፖርት ያደርጋል፣ እንዲሁም ግፊቱ መጀመሪያ ከገደቡ በታች ለሚወድቅበት ቀጣዩ ደረጃ ተመሳሳዩን። እንደገቡት ፍላጎቶች አስቀድመው መገናኛን ከገደቡ በታች የሚተዉ ከሆነ መልሱ በማስጠንቀቂያ ምልክት ምልክት ይደረግበታል። እያንዳንዱ መገናኛ በ20 ላይ ገደቡን ከያዘ መልሱ ያንኑ ይላል። <strong>አቁም</strong> ፍለጋን ያለ መልስ ያቆማል። <strong>የሚፈቀድ ዝቅተኛ ግፊት</strong> በ<strong>የእሳት ፍሰት ትንተና</strong> ውስጥ ካለው <strong>የሚፈቀድ ዝቅተኛ የስርዓት ግፊት</strong> ሳጥን ጋር አንድ ዓይነት ቅንብር ነው።</p>';
$ec_lang['lpn_guide_ds_scope_term']='መገናኛዎች እና የጊዜ ደረጃ';
$ec_lang['lpn_guide_ds_scope_def']='<p><strong>የተመረጡ መገናኛዎች</strong> ሲሆን፣ በካርታው ላይ የተመረጡት መገናኛዎች ብቻ ይመጠናሉ እና ይመረመራሉ። ሌሎች መገናኛዎች እንዳሉ ይቀራሉ፣ ከገደቡ በታች የሚወድቁትም መልሱን ሳይገድቡ ይዘረዘራሉ። በስክሪኑ ላይ ያለው የጊዜ ደረጃ ብቻ ይመጠናል፣ ደረጃዎችና አቋሞችም ከእሱ ይወሰዳሉ። ከፍተኛውን ለመፈተን፣ ከማስኬድዎ በፊት ሰዓቱን ወደ ከፍተኛው ፍላጎት ያንቀሳቅሱ።</p>';
$ec_lang['lpn_guide_ds_example_def']='<p>የNet1 ምሳሌን ይክፈቱ እና <strong>ውሃ</strong>፣ <strong>ተንትን</strong>፣ <strong>የፍላጎት ማመጣጠኛ…</strong>ን ይምረጡ። በጊዜ ደረጃ 0:00፣ ሳጥኑ እንደተከፈተ <strong>ፈልግ</strong>ን ይጫኑ። እያንዳንዱ መገናኛ እስከ 5.76 የፍላጎት ማመጣጠኛ ድረስ ቢያንስ 20 psi ይይዛል፣ እዚያም ዝቅተኛው ግፊት በመገናኛ N32 20.11 psi ነው። በ5.77 19.8 psi ነው፣ ፍለጋውም 13 መፍትሔዎችን ወሰደ። <strong>የፍላጎት ማመጣጠኛ</strong> 3 ያስገቡ እና <strong>አሩጥ</strong>ን ይጫኑ፦ መገናኛ N32 ካልተመጣጠነ 111 psi ወደ 85.99 psi ይወድቃል፣ ግንኙነት L112 ደግሞ ከ0.535 ft/sec ወደ 3.13 ft/sec ይወጣል።</p>';
// The Pump energy chapter (Task 785). Held by dev/lpn-spike/user-guide-energy-harness.js.
$ec_lang['lpn_guide_en_read_term']='ዘገባውን ማንበብ';
$ec_lang['lpn_guide_en_read_def']='<p><strong>ውሃ</strong>፣ <strong>ዘገባዎች</strong>፣ <strong>የፓምፕ ኃይል</strong>ን ይምረጡ። ዘገባው በመጨረሻው የተራዘመ ጊዜ ማስመሰያ ላይ የእያንዳንዱን ፓምፕ ኃይል ያጠቃልላል፣ ስለዚህ ከ0 የሚበልጥ <strong>ጠቅላላ የመሮጫ ጊዜ</strong> እና ስሌት ይፈልጋል። ለእያንዳንዱ ፓምፕ <strong>% ከሩጫ</strong>፣ ብቃት፣ <strong>አማካይ kW</strong>፣ <strong>ከፍተኛ kW</strong>፣ kWh እና <strong>ወጪ</strong>ን ይዘረዝራል። <strong>አማካይ kW</strong> ፓምፑ በሚሮጥበት ጊዜ ያለው አማካይ ነው፣ ስራ ፈት ጊዜዎችን አያካትትም። ከሠንጠረዡ በታች <strong>የተጠቀመ ኃይል</strong>፣ <strong>የኃይል ወጪ</strong>፣ <strong>ከፍተኛ የኃይል አጠቃቀም</strong>፣ <strong>የከፍተኛ ፍላጎት ወጪ</strong> እና <strong>ጠቅላላ ወጪ</strong> አሉ። ፓምፕ የሌለው መረብ ሪፖርት የሚደረግ ነገር የለውም።</p>';
$ec_lang['lpn_guide_en_set_term']='ቁጥሮቹን የሚወስነው';
$ec_lang['lpn_guide_en_set_def']='<p><strong>ቅንብሮች</strong>፣ <strong>ኃይል</strong> <strong>የፓምፕ ብቃት (በመቶኛ)</strong>ን፣ የብቃት ኩርባ ለሌለው እያንዳንዱ ፓምፕ የሚያገለግለውን፣ የአንድ ኪሎዋት ሰዓት <strong>የኃይል ዋጋ</strong>ን፣ በእያንዳንዱ የስርዓት ደረጃ ዋጋውን የሚያባዛ <strong>የዋጋ ስርዓት</strong>ን፣ <strong>የከፍተኛ ፍላጎት ክፍያ</strong> በkW፣ እና ከወጪዎቹ አጠገብ የሚታተም እና ወጪዎቹን የማይለውጥ የ<strong>ምንዛሬ</strong> ጽሑፍን ይይዛል። ፓምፕ በ<strong>ንብረቶች</strong> ውስጥ የራሱ ዋጋ፣ የዋጋ ስርዓት እና የብቃት ኩርባ ሊኖረው ይችላል። ዋጋዎቹ፣ ስርዓቱ፣ የከፍተኛ ፍላጎት ክፍያ፣ <strong>የፓምፕ ብቃት (በመቶኛ)</strong> እና የፓምፕ የራሱ ዋጋዎች በ<strong>የኃይል ወጪ</strong> ምድብ ውስጥ ናቸው፣ ስለዚህ ሁኔታ ሊተካቸው ይችላል። ዋጋ ካልተገለጸ ወይም ዋጋው ዜሮ ከሆነ፣ እያንዳንዱ ወጪ ዜሮ ነው እና ሪፖርቱ ያንኑ ይናገራል። መተግበሪያው ምንም ዋጋ አይጠቁምም።</p>';
$ec_lang['lpn_guide_en_example_def']='<p>ጠቅላላ የመሮጫ ጊዜው 24:00 የሆነውን የNet1 ምሳሌ ይክፈቱ እና ያስሉ። <strong>ውሃ</strong>፣ <strong>ዘገባዎች</strong>፣ <strong>የፓምፕ ኃይል</strong>ን ይምረጡ። ፓምፕ L9 ከስራው 65.71% በ75% ብቃት ይሮጣል፣ እና በአማካይ 96.22 kW፣ በከፍተኛው 96.71 kW እና 1518 kWh ይጠቀማል። ምንም ዋጋ አልተገለጸም፣ ስለዚህ ወጪው 0 ነው እና ሪፖርቱ ያንኑ ይናገራል። በ<strong>ቅንብሮች</strong>፣ <strong>ኃይል</strong> ውስጥ <strong>የኃይል ዋጋ</strong> 0.12 ያስገቡ እና እንደገና ያስሉ፦ የL9 ወጪ 182 ነው፣ <strong>ጠቅላላ ወጪ</strong>ው።</p>';
// The Contour plot chapter (Task 785). Held by dev/lpn-spike/user-guide-contour-harness.js.
$ec_lang['lpn_guide_ct_what_term']='ሥዕሉ ምንድን ነው';
$ec_lang['lpn_guide_ct_what_def']='<p><strong>ውሃ</strong>፣ <strong>ግራፎች</strong>፣ <strong>ኮንቱር</strong> ይምረጡ። ረድፉ በተከፈተው ሁኔታ ውስጥ <strong>ሥዕሉን አሳይ</strong>ን ምልክት ያደርጋል፣ ሳጥኑንም ይከፍታል፤ ሥዕሉ የሚሳለው ሳጥኑ ባዘጋጀው <strong>መሙያ</strong> እና የኮንቱር መስመሮች ነው፣ ለአዲስ ፕሮጀክት ይህ ለስላሳ መሙያ ከምልክት ከተደረገባቸው መስመሮች ጋር ነው። ሥዕሉ የነጥቦቹን ቀለሞች በቧንቧዎቹ ላይ እና ከጎናቸው እስከ የመካከለኛ ቧንቧ ርዝመት የተወሰነ ብዜት ድረስ ያሰራጫል፣ በውጫዊው ክፍል እየደበዘዘ። ንብረቱ በ<strong>ቅንብሮች</strong>፣ <strong>እይታ</strong>፣ <strong>የነጥብ ቀለሞች</strong> ውስጥ <strong>ነጥብ ቀለም በ</strong> የተመረጠው ነው፤ <strong>ቀለም የለም</strong> ሲሆን የሚሳል ነገር የለም፣ ሳጥኑም ያንኑ ይናገራል። በፓምፖች፣ ቫልቮች ወይም ዝግ ግንኙነቶች ላይ አይቀባም። ከቀለም ቁልፉ በታች ያለው መስመር ሥዕሉ ስንት ነጥቦችና ቧንቧዎች እንደሚጠቀም፣ ከቧንቧዎቹ ጎን ያለውን ስፋት እና የመስመሮቹን ክፍተት ይናገራል። በጣም ጥቂት ነጥቦች ሲኖሩ ያንኑ ይናገራል።</p>';
$ec_lang['lpn_guide_ct_box_term']='ሳጥኑ';
$ec_lang['lpn_guide_ct_box_def']='<p>የሳጥኑ የመጀመሪያ መስመር የፕሮጀክቱን "<strong>የነጥብ ቀለሞች</strong>" ቅንብሮች ይጠቀማል ይላል፣ <strong>የነጥብ ቀለሞች</strong> ደግሞ <strong>ቅንብሮችን</strong> በ<strong>እይታ</strong>፣ <strong>የነጥብ ቀለሞች</strong> ላይ የሚከፍት አገናኝ ነው። ሥዕሉ <strong>ነጥብ ቀለም በ</strong> ውስጥ የተመረጠውን የነጥብ ንብረት በ<strong>የቀለም እቅድ</strong> ያሰራጫል፣ ሁለቱም እዚያ ናቸው፤ ሳጥኑ የራሱ ንብረት ወይም እቅድ የለውም፣ በ<strong>ቅንብሮች</strong> ውስጥ ያለ ለውጥም ወዲያው በሥዕሉ ላይ ይታያል። <strong>ቀለም የለም</strong> ሲመረጥ፣ ሁለተኛ መስመር የሚሳል ነገር እንደሌለ ይናገራል፣ ምንም አይሳልም፣ ንብረት እንደገና ሲመረጥም ሥዕሉ ይመለሳል። <strong>ሥዕሉን አሳይ</strong> ሥዕሉን ይስላል ወይም ይደብቃል፣ ሌላ ምንም አይቀይርም፦ ምልክቱ ሲወገድ <strong>መሙያ</strong>፣ <strong>የኮንቱር መስመሮችን አሳይ</strong>፣ <strong>ምልክቶች</strong> እና ሌሎቹ ቅንብሮች ዋጋዎቻቸውን ይይዛሉ ግን ምንም ተጽዕኖ የላቸውም፣ ምልክት ሲደረግ ደግሞ እንደተቀመጡ ይሠራሉ፤ የነጥብ ቀለሞቹ በሁለቱም ሁኔታ እንዳሉ ይቆያሉ። ሳጥኑ <strong>መሙያ</strong>ን (<strong>ምንም</strong>፣ <strong>ለስላሳ</strong>፣ ወይም እያንዳንዱን ክፍል በአንድ ጠንካራ ቀለም የሚሞላ <strong>ባንዶች</strong>)፣ <strong>የመሙያ ግልጽነት</strong>ን፣ <strong>ድንበር (× መካከለኛ የቧንቧ ርዝመት)</strong>ን፣ እና <strong>የኮንቱር መስመሮችን አሳይ</strong>ን ከ<strong>ክፍተት</strong>ና ከ<strong>ምልክቶች</strong> ጋር ይይዛል። በምድር ላይ በተቀመጠ ፕሮጀክት ውስጥ፣ ጎብኚው የመረቡን አካባቢ የሰቆች ቁጥሮች ለመላክ ከተስማማ በኋላ፣ ሳጥኑ በነጥቦች መካከል ያለውን መሬት ከMapbox DEM ሊወስድ ይችላል። እነዚህ ቅንብሮች ከፕሮጀክቱ ጋር ይቀመጣሉ፣ ሁኔታም የራስ ዋጋ ሊሰጥባቸው ይችላል። ሥዕሉ የሚቀይረው ማሳያውን ብቻ ነው፣ መረቡን አይደለም።</p>';
$ec_lang['lpn_guide_ct_example_def']='<p>የNet1 ምሳሌን ይክፈቱ፣ <strong>ቅንብሮች</strong>፣ <strong>እይታ</strong>፣ <strong>የነጥብ ቀለሞች</strong> ይምረጡ፣ እና <strong>ነጥብ ቀለም በ</strong> ስር <strong>ግፊት</strong>ን ይምረጡ። ከዚያ <strong>ውሃ</strong>፣ <strong>ግራፎች</strong>፣ <strong>ኮንቱር</strong> ይምረጡ። የኮንቱር ሥዕሉ ግፊትን ያሳያል፣ ከቀለም ቁልፉ በታች ያለው መስመር ደግሞ 9 ነጥቦች፣ 11 ቧንቧዎች፣ ከእነሱ አጠገብ የመካከለኛው የቧንቧ ርዝመት 2.5 እጥፍ ስፋት፣ እና በየ5 psi መስመሮች ይላል። ፓምፑ፣ ግንኙነት 9፣ ከ11ዱ ቧንቧዎች አንዱ አይደለም። <strong>ሥዕሉን አሳይ</strong> ምልክቱ ከተወገደ በኋላ ነጥቦቹ ቀለሞቻቸውን ይይዛሉ፣ <strong>መሙያ</strong>ውና የኮንቱር መስመሮቹም እንደገና ምልክት ሲደረግ ለመጠቀም ቅንብሮቻቸውን ይይዛሉ።</p>';
// The Run report, Status changes, and Full report chapters (Task 785). Held by dev/lpn-spike/user-guide-reports-harness.js.
$ec_lang['lpn_guide_rr_what_term']='ዘገባው የያዘው';
$ec_lang['lpn_guide_rr_what_def']='<p><strong>ውሃ</strong>፣ <strong>ዘገባዎች</strong>፣ <strong>ፈታች (ሩጫ)</strong> ይምረጡ። <strong>ፈታች (ሩጫ)፦ ሪፖርት</strong> በEPANET ሪፖርት አቀማመጥና አገላለጽ የሩጫ የታተመ ሪፖርት ነው። መረቡ እስኪሮጥ ድረስ ረድፉ ግራጫ ነው። ሁለቱም ፈታቾች ለአንድ ቅጽበትም ሆነ ለተራዘመ ጊዜ ማስመሰያ ይጽፉታል፣ ርዕሱም ጥቅም ላይ የዋለውን ፈታች ይገልጻል። በዚያ ርዕስና በመረቡ ስም ይጀምራል፣ ከዚያም መገናኛዎቹን፣ ማጠራቀሚያዎቹን፣ ታንኮቹን፣ ቧንቧዎቹን፣ ፓምፖቹንና ቫልቮቹን ይቆጥራል፣ ከዚያም የትንተና አማራጮቹን ይናገራል፣ ከዚያም የሩጫውን የሃይድሮሊክ አቋም ከማስጠንቀቂያዎቹ ጋር ይዘረዝራል። ቅዳ አዝራሩ ጽሑፉን ይቀዳል።</p>';
$ec_lang['lpn_guide_rr_example_def']='<p>አስቀድሞ የተሰላውን የNet1 ምሳሌ ይክፈቱ፣ እና <strong>ውሃ</strong>፣ <strong>ዘገባዎች</strong>፣ <strong>ፈታች (ሩጫ)</strong> ይምረጡ። ማጠቃለያው 9 መገናኛዎች፣ 1 ማጠራቀሚያ፣ 1 ታንክ፣ 12 ቧንቧዎች፣ 1 ፓምፕ እና 0 ቫልቮች ይቆጥራል። የሄድ ኪሳራ ቀመር Hazen-Williams ነው፣ የሃይድሮሊክ ጊዜ ደረጃው 1.00 hrs ነው፣ ጠቅላላ ቆይታውም 24.00 hrs ነው።</p>';
$ec_lang['lpn_guide_st_what_term']='የሚዘረዘረው';
$ec_lang['lpn_guide_st_what_def']='<p><strong>ውሃ</strong>፣ <strong>ዘገባዎች</strong>፣ <strong>የአቋም ለውጦች</strong>ን ይምረጡ። እያንዳንዱ ረድፍ የለውጥ ሰዓትን እና ለውጡን ይሰጣል፦ ፓምፕ፣ ቫልቭ ወይም ቧንቧ አሁን ክፍት ወይም አሁን ዝግ፣ ወይም ታንክ አሁን እየሞላ፣ እየወጣ፣ ሙሉ ወይም ባዶ። ሙሉ በሙሉ ያልተጣጠመ የጊዜ ደረጃም ይዘረዘራል። ዝርዝሩ በጊዜ ቅደም ተከተል ነው እና ለውጦችን ብቻ ይይዛል፣ እያንዳንዱን ደረጃ አይደለም። ከ<strong>ሠንጠረዦች</strong> ፓነል እና ከ<strong>ሙሉ ሪፖርት</strong> ጋር ከተመሳሳይ የተራዘመ ጊዜ ሩጫ ይነበባል።</p>';
$ec_lang['lpn_guide_st_example_def']='<p>የNet1 ምሳሌን ይክፈቱ እና <strong>ውሃ</strong>፣ <strong>ዘገባዎች</strong>፣ <strong>የአቋም ለውጦች</strong>ን ይምረጡ። ታንክ N2 በ1:00 አሁን እየሞላ ነው፣ በ11:00 እየወጣ፣ በ16:00 እየሞላ፣ እና በ22:00 እየወጣ። ፓምፕ L9 በ10:00 አሁን ዝግ ነው፣ በ15:00 አሁን ክፍት፣ እና በ21:00 አሁን ዝግ።</p>';
$ec_lang['lpn_guide_fr_what_def']='<p><strong>ውሃ</strong>፣ <strong>ዘገባዎች</strong>፣ <strong>ሙሉ</strong> ይምረጡ። ሠንጠረዡ በእያንዳንዱ የሪፖርት ጊዜ ደረጃ ለእያንዳንዱ ነጥብና ግንኙነት አንድ ረድፍ አለው፣ በ<strong>ሠንጠረዦች</strong> ፓነል መለኪያ ክፍሎች። አምዶቹ <strong>ዓይነት</strong>፣ <strong>መለያ</strong>፣ <strong>ፍላጎት</strong>፣ <strong>ሄድ</strong>፣ <strong>ግፊት</strong>፣ <strong>የክሎሪን ክምችት</strong>፣ <strong>ፍሰት</strong>፣ <strong>ፍጥነት</strong>፣ <strong>የሄድ ኪሳራ</strong>፣ <strong>የፓምፕ ሄድ</strong> እና <strong>አቋም</strong> ናቸው፣ አካሉ እንዲህ ያለ መጠን በሌለው ቦታም ህዋሱ ባዶ ነው። <strong>የጊዜ ደረጃ</strong> ዝርዝር የሚታየውን ደረጃ ይመርጣል፣ <strong>CSV አውርድ</strong>፣ <strong>HTML ቅዳ</strong> እና <strong>ሪፖርት አትም</strong> ደግሞ እያንዳንዱን ደረጃ ይይዛሉ። የተራዘመ ጊዜ ማስመሰያ ከሌለ፣ ሠንጠረዡ አሁን ያለውን መፍትሄ በአንድ ቅጽበት ያሳያል።</p>';
$ec_lang['lpn_guide_fr_example_def']='<p>የNet1 ምሳሌን ይክፈቱ እና <strong>ውሃ</strong>፣ <strong>ዘገባዎች</strong>፣ <strong>ሙሉ</strong>ን ይምረጡ። 24ቱ አካሎች በ25 የሪፖርት ደረጃዎች ከ0:00 እስከ 24:00 ተዘርዝረዋል፣ ይህም 600 ረድፎች ነው። በ0:00፣ መገናኛ 11 የ150 gpm ፍላጎት፣ የ985.23 ft H2O ሄድ እና የ119.26 psi ግፊት አለው።</p>';
// The Calibration chapter (Task 785). Held by dev/lpn-spike/user-guide-calibration-harness.js.
$ec_lang['lpn_guide_cal_what_term']='ዘገባው የሚያወዳድረው';
$ec_lang['lpn_guide_cal_what_def']='<p><strong>ውሃ</strong>፣ <strong>ዘገባዎች</strong>፣ <strong>ካሊብሬሽን</strong>ን ይምረጡ። የ<strong>መለኪያ</strong> ዝርዝር ፋይሉ የሚለካውን ይመርጣል፦ <strong>ፍላጎት</strong>፣ <strong>ሄድ</strong>፣ <strong>ግፊት</strong>፣ <strong>የክሎሪን መጠን</strong>፣ <strong>ፍሰት</strong> ወይም <strong>ፍጥነት</strong>። ለእያንዳንዱ መለኪያ አንድ ፋይል ይያዛል፣ <strong>የካሊብሬሽን ፋይል ጫን…</strong> አዝራርም የፋይል መምረጫ ይከፍታል። ዘገባው ሦስት ገጾች አለው። <strong>ስታቲስቲክስ</strong> ለእያንዳንዱ ቦታ የምልከታዎችን ብዛት፣ የታየውን አማካይ፣ የተሰላውን አማካይ፣ አማካይ ስህተቱን እና <strong>RMS ስህተት</strong>ቱን ይሰጣል፣ ከዚያም ለሁሉም ቦታዎች በአንድነት የ<strong>መረብ</strong> ረድፍ እና በአማካዮቹ መካከል ያለውን ዝምድና። <strong>የዝምድና ሥዕል</strong> እያንዳንዱን መለኪያ በታየው ዋጋ በአግድም እና በተሰላው ዋጋ በቁመት ያስቀምጣል፣ ሁለቱ በሚስማሙበት ሰያፍ መስመር። <strong>የአማካይ ንጽጽሮች</strong> የታዩትን እና የተሰሉትን አማካዮች ለእያንዳንዱ ቦታ እንደ ጥንድ አሞሌዎች ይስላል።</p><p>የተሰላው ዋጋ ከተራዘመው ጊዜ ሩጫ ይነበባል፣ በሁለት የሪፖርት ደረጃዎች መካከል ያለ መለኪያም በመካከላቸው ከተጠጋጋው ዋጋ ጋር ይነጻጸራል። ሩጫው ሪፖርት ካደረገባቸው ጊዜያት ውጪ የሆነ መለኪያ ይዘለላል እና ይቆጠራል። በአንድ ቅጽበት መፍትሔ፣ እያንዳንዱ መለኪያ ፋይሉ የትኛውንም ሰዓት ቢሰጥ ከዚያ አንድ ውጤት ጋር ይነጻጸራል። ዘገባው መረቡ ከተሰላ በኋላ ይሞላል።</p>';
$ec_lang['lpn_guide_cal_file_term']='የካሊብሬሽን ፋይል';
$ec_lang['lpn_guide_cal_file_def']='<p>በእያንዳንዱ መስመር የቦታ መለያ፣ ሰዓት እና የተለካ ዋጋ ያለው የጽሑፍ ፋይል። ሰዓቱ ከማስመሰያው መጀመሪያ ይለካል፣ በአስርዮሽ ሰዓቶች ወይም ሰዓት:ደቂቃ። ሴሚኮሎን አስተያየት ይጀምራል። ሰዓትና ዋጋ ብቻ ያለው መስመር ከላዩ ያለው ቦታ ነው። ዋጋዎቹ በፕሮጀክቱ መለኪያ ክፍሎች ይነበባሉ፣ ዘገባውም የትኛው ክፍል እንደሆነ ይናገራል። በመረቡ ውስጥ የሌለ ቦታ ይዘረዘራል እና መለኪያዎቹ እንደተዘለሉ ይቆጠራሉ፣ የማይነበብ መስመር በመስመር ቁጥር ይዘረዘራል፣ የቀረውም የፋይሉ ክፍል ጥቅም ላይ ይውላል። ፋይል ለተከፈተው ፕሮጀክት እና ለዚህ የገጽ ጭነት ብቻ በማህደረ ትውስታ ውስጥ ይቆያል። ከፕሮጀክቱ ጋር ወይም በዚህ መሣሪያ ላይ አይቀመጥም። <strong>የጊዜ ተከታታይ</strong> ገበታ ተመሳሳዩን ብዛት ሲያሳይ፣ የተለኩት ዋጋዎች እንደ ቀለበቶች በላዩ ላይ ይሳላሉ።</p>';
$ec_lang['lpn_guide_cal_example_def']='<p>የNet1 ምሳሌን ይክፈቱ፣ ያስሉት፣ እና <strong>ውሃ</strong>፣ <strong>ዘገባዎች</strong>፣ <strong>ካሊብሬሽን</strong>ን ይምረጡ። <strong>ግፊት</strong> ሲመረጥ፣ መገናኛ 11ን በ0:00 118.5 psi እና በ12:00 121.0 psi፣ መገናኛ 31ን በ6:00 110.2 psi እና በ18:00 108.7 psi፣ እና መገናኛ 99ን በ0:00 50 psi የሚሰጥ ፋይል ይጫኑ፣ ከዚያም መረጃ ያልሆነ መስመር ይከተል። ዘገባው ፋይሉ በ3 ቦታዎች 5 መለኪያዎች እንዳሉት ይናገራል፣ መገናኛ 99ን በመረቡ ውስጥ እንደሌለ ከ1 የተዘለለ መለኪያ ጋር ይሰይማል፣ የማይነበበውንም መስመር ይዘረዝራል። <strong>ስታቲስቲክስ</strong> መገናኛ 11ን ከ2 ምልከታዎች፣ የታየ አማካይ 119.75 psi፣ የተሰላ አማካይ 116.53 psi፣ አማካይ ስህተት 3.98 እና <strong>RMS ስህተት</strong> 5.12 ጋር ያሳያል። መገናኛ 31 109.45፣ 118.71፣ 9.26 እና 9.79 አለው። የ<strong>መረብ</strong> ረድፍ 4 ምልከታዎች፣ አማካይ ስህተት 6.62 እና <strong>RMS ስህተት</strong> 7.81 አለው።</p>';
// Where the Guide lists its own keys, so that a search for one finds it.
$ec_lang['lpn_guide_using_heading']='መመሪያውን መጠቀም';
$ec_lang['lpn_guide_keys_term']='የመመሪያ የቁልፍ ሰሌዳ አቋራጮች';
$ec_lang['lpn_guide_keys_def']='<table class="lpn-notes-table"><tbody><tr><td>?</td><td>የተጠቃሚ መመሪያውን ጠቋሚው ባለበት ወይም ትኩረት ባለው የመሳሪያ አሞሌ አዝራር ወይም የምናሌ ረድፍ ላይ ይከፍታል። በሌላ ቦታ የመፈለጊያ መስኩ ተመርጦ ይከፍተዋል። መስክ ውስጥ በሚተየብበት ጊዜ ወይም ጥያቄ ክፍት ሲሆን ቁልፉ አይከፍተውም።</td></tr><tr><td>F1</td><td>የተጠቃሚ መመሪያውን ትኩረት ላለው ሳጥን ግቤት ይከፍታል።</td></tr><tr><td>Ctrl+K</td><td>የተጠቃሚ መመሪያውን የመፈለጊያ መስኩ ተመርጦ እና የተመረጠው ጽሑፍ (እስከ 80 ቁምፊዎች) በውስጡ ሆኖ ይከፍታል። ጥያቄ ክፍት ሲሆን የተጠቃሚ መመሪያው በማይከፈትበት ጊዜ ካልሆነ በስተቀር የአሳሹን የራሱን Ctrl+K ይተካል።</td></tr><tr><td>/</td><td>የተጠቃሚ መመሪያው ትኩረት ሲኖረው የመፈለጊያ መስኩን ይመርጣል።</td></tr><tr><td>Esc</td><td>የተጠቃሚ መመሪያው ትኩረት ሲኖረው ይዘጋዋል እና ትኩረቱን ወደነበረበት ይመልሳል።</td></tr></tbody></table>';
$ec_lang['lpn_guide_use_term']='መፈለግ፣ አገናኞች እና የሚታወሰው';
$ec_lang['lpn_guide_use_def']='<p>ፍለጋ ትላልቅ ፊደላትን እና ዘዬዎችን ችላ ይላል እና የተተየበውን ጽሑፍ የያዙ ረድፎችንና ግቤቶችን ይዘረዝራል። ረድፍ መምረጥ ያ መቆጣጠሪያ የት እንዳለ ያሳያል። መቆጣጠሪያውን በጭራሽ አያስኬድም። የመሳሪያ አሞሌው በታጠፈበት በስልክ ላይ፣ የመሳሪያ አሞሌ ረድፍ ተመሳሳይ ነገር የሚያደርገውን የምናሌ ረድፍ ይከፍታል።</p><p>የገጹ አድራሻ የሚነበበውን ግቤት ይከተላል፣ ለምሳሌ <code>Looped-Network.php#guide</code>፣ ስለዚህ ወደ ያ ግቤት እንደ አገናኝ ሊቀዳ ይችላል። የተጠቃሚ መመሪያውን መዝጋት ያጠፋዋል። የተጠቃሚ መመሪያው በዚህ አሳሽ ውስጥ ክፍት እንደነበር፣ ቦታውን እና መጠኑን፣ እና የይዘት ዝርዝሩ የተደበቀ እንደሆነ ያስታውሳል። በስልክ ላይ የይዘት ዝርዝሩ ተደብቆ ይጀምራል።</p>';
// Under a toolbar button in the User guide, naming the menu row that does the same thing.
// {menu} becomes a path such as "Edit > Delete", drawn with chevrons; keep {menu} as it is.
$ec_lang['lpn_guide_also']='በ{menu} ውስጥ ደግሞ';
$ec_lang['lpn_guide_how_popup']='አካል ወይም ጽሑፍ ሲመርጡ ንብረቶች ይከፈታል።';
$ec_lang['lpn_guide_not_shown']='ይህ መቆጣጠሪያ አሁን በስክሪኑ ላይ የለም።';
// The box's two context headings. "Tables" holds the two table-help entries that used to sit only
// in the Notes list (lpn_notes_6/7, moved rather than duplicated); "Map" is new -- the digit tool
// keys, Undo and the zoom keys had never been gathered anywhere before.
$ec_lang['lpn_hotkeys_tables_heading']='ሠንጠረዦች';
$ec_lang['lpn_hotkeys_map_heading']='ካርታ';
$ec_lang['lpn_hotkeys_map_term']='የካርታ የቁልፍ ሰሌዳ አቋራጮች';
// Same shape as lpn_notes_7_def: one table, one row per key. The ten digits are LPN_TOOL_KEYS in
// js/looped-network.js; Select also answers to Esc and Delete to the Delete key
// (LPN_TOOL_ALT_KEYS); Ctrl+Z is undo(); +/- and = are keyZoom() (ROADMAP Task 682).
$ec_lang['lpn_hotkeys_map_def']='<table class="lpn-notes-table"><tbody><tr><td>0 ወይም Esc</td><td>ምረጥ።</td></tr><tr><td>2</td><td>መገናኛ ጨምር።</td></tr><tr><td>3</td><td>ማጠራቀሚያ ጨምር።</td></tr><tr><td>4</td><td>ታንክ ጨምር።</td></tr><tr><td>5</td><td>ቧንቧ ጨምር።</td></tr><tr><td>6</td><td>ፓምፕ ጨምር።</td></tr><tr><td>7</td><td>ቫልቭ ጨምር።</td></tr><tr><td>8</td><td>ደንበኛ ጨምር።</td></tr><tr><td>9</td><td>ጽሑፍ ጨምር።</td></tr><tr><td>Delete</td><td>ምርጫውን ሰርዝ።</td></tr><tr><td>Ctrl+Z</td><td>የመጨረሻውን ለውጥ ቀልብስ።</td></tr><tr><td>+ ወይም =</td><td>አጉላ።</td></tr><tr><td>-</td><td>አሳንስ።</td></tr></tbody></table>';
// The W row of the Map table. Its own key, spliced into the table by Looped-Network.php, because a new row in
// lpn_hotkeys_map_def is new markup that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_zoomwin_def']='<strong>የመስኮት ማጉላት</strong>፦ ወደዚያ አካባቢ ለማጉላት በካርታው ላይ አራት ማዕዘን ይጎትቱ።';
// The menu chords (Task 748): Alt+Shift+letter on Windows and Linux, Ctrl+Option on a Mac, and F10.
// Exactly two rows (Tom, 2026-10-03: "show only the Alt+Shift and the F10"); the letters themselves
// are assigned per language by menuMnemonics() and shown on the menus, never listed here.
// A separate block rather than rows in lpn_hotkeys_map_def, because a new row there is new markup
// that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_menu_heading']='ምናሌዎች';
$ec_lang['lpn_hotkeys_menu_term']='የምናሌ የቁልፍ ሰሌዳ አቋራጮች';
$ec_lang['lpn_hotkeys_menu_def']='<table class="lpn-notes-table"><tbody><tr><td>Alt+Shift+ፊደል</td><td>በዚያ ፊደል የሚጀምረውን ምናሌ ይከፍታል፣ ከዚያ ለመምረጥ የአንድን ረድፍ ፊደል ይጫኑ። የቁልፍ ሰሌዳውን ሲጠቀሙ ፊደላቱ ይታያሉ። በ Mac ላይ Ctrl+Option ይጠቀሙ።</td></tr><tr><td>F10</td><td>ወደ ምናሌ አሞሌው ይሄዳል።</td></tr></tbody></table>';
// The Screenshot keys. A separate block, for the reason given above the menu block.
$ec_lang['lpn_hotkeys_snip_heading']='ስክሪንሾት';
$ec_lang['lpn_hotkeys_snip_term']='የስክሪንሾት የቁልፍ ሰሌዳ አቋራጮች';
$ec_lang['lpn_hotkeys_snip_def']='<table class="lpn-notes-table"><tbody><tr><td>S</td><td><strong>ስክሪንሾት</strong> ክፍት ሳለ ቁረጥ።</td></tr><tr><td>E</td><td>በምልክት እይታ ውስጥ መሰረዣ።</td></tr><tr><td>Ctrl+Z, Ctrl+Y</td><td>በምልክት እይታ ውስጥ <strong>ቀልብስ</strong>ና ድገም።</td></tr><tr><td>Esc</td><td>ቁረጣን <strong>ይቅር</strong>፣ ወይም መሰረዣውን ተው። በምልክት እይታ ውስጥ ምንም ካልተሳለ ዝጋው።</td></tr></tbody></table>';
// ---- "Something wrong here?" (ROADMAP Tasks 207 and 768) ----
// Two sites, one behaviour -- a standing cell in the map's bottom strip, and the same control inside
// the solver's diagnostic box when one is on screen. The first click opens a box; Send is the second.
// The thank-you must never imply an answer: a reply comes only to somebody who left an address.
$ec_lang['lpn_wrong_btn']='እዚህ የሆነ ችግር አለ?';
// The standing message's own Hide control. A hidden message leaves the map and waits as the top row of the
// message history (the down-arrow glyph), marked by lpn_msglog_hidden, with lpn_msglog_unhide to bring it back.
$ec_lang['lpn_msglog_hidden']='የተደበቀ';
$ec_lang['lpn_msglog_unhide']='አሳይ';
$ec_lang['lpn_status_hidden_tip']='የተደበቀውን መልእክት በካርታው ላይ እንደገና አሳይ።';
// Rewritten for the two-click box (Task 768); TGH's 2026-09-07 wording described one press.
$ec_lang['lpn_wrong_tip']='በዚህ ገጽ ላይ ስህተት ሪፖርት ያድርጉ። ይህ ችግሩን ለመምረጥ፣ አስተያየት ለመጨመር፣ እና መልስ ከተፈለገ የኢሜይል አድራሻ ለማስገባት ሳጥን ይከፍታል። ሁሉም መስኮች አማራጭ ናቸው፣ ላክ እስኪጫኑ ድረስ ምንም አይላክም።';
$ec_lang['lpn_wrong_thanks']='እናመሰግናለን። ሪፖርትዎ ደርሶናል።';
// The box "Something wrong here?" opens (ROADMAP Task 768). Every field is optional; Send with
// nothing in it posts only the anonymous tally the button always posted. The four picks are canned
// phrases a visitor may toggle in any combination. lpn_fb_sends must stay true to send-feedback.php
// and to the "Messages you send us" row of privacy.php.
$ec_lang['lpn_fb_intro']='የተዘጋጁ መልዕክቶች (አማራጭ)። ላክ እስኪጫኑ ድረስ ምንም አይላክም።';
$ec_lang['lpn_fb_pick_numbers']='ቁጥሮቹ የተሳሳቱ ይመስላሉ';
$ec_lang['lpn_fb_pick_broken']='የሆነ ነገር አልሰራም';
$ec_lang['lpn_fb_pick_wording']='አገላለጹ ወይም ትርጉሙ የተሳሳተ ነው';
$ec_lang['lpn_fb_pick_confusing']='ይህ ግራ የሚያጋባ ነው';
$ec_lang['lpn_fb_comment']='አስተያየቶች (አማራጭ)';
$ec_lang['lpn_fb_email']='ኢሜይል (አማራጭ፣ መልስ ከፈለጉ ብቻ)';
$ec_lang['lpn_fb_sends']='ይህ የሚልከው፦ የዚህን ገጽ ስም፣ ቋንቋዎን፣ የጣቢያውን ስሪት፣ በካርታው ላይ መልዕክት ካለ የመልዕክቱን ኮድ፣ እንዲሁም የመረጡትን ወይም የተየቡትን። ሥዕልዎን ወይም መረብዎን በፍጹም አይልክም። ኢሜይል አድራሻዎ ለመመለስ ብቻ ይሠራበታል።';
$ec_lang['lpn_fb_send']='ላክ';
$ec_lang['lpn_fb_sending']='በመላክ ላይ…';
$ec_lang['lpn_fb_failed']='ወደ እኛ አልደረሰም። የጻፉት አሁንም እዚህ አለ፣ ስለዚህ እንደገና መሞከር ይችላሉ።';
$ec_lang['lpn_fb_bad_email']='ይህ የኢሜይል አድራሻ ትክክል አይመስልም። ያስተካክሉት፣ ወይም ባዶ ይተዉት።';
$ec_lang['lpn_fb_busy']='ባለፉት ጥቂት ደቂቃዎች ውስጥ ብዙ መልዕክቶች ደርሰዋል። የጻፉት አሁንም እዚህ አለ፣ ስለዚህ በኋላ እንደገና መሞከር ይችላሉ።';
$ec_lang['lpn_status_example_opened']='{name} እንደ ቅጂ ተከፍቷል። በፋይል፣ እንደ አስቀምጥ ያስቀምጡት።';
// Stands while the fault stands, rather than expiring like every other notice on the map: it
// reports a page that cannot lay itself out, which is true until a measurement recovers.
$ec_lang['lpn_map_unmeasurable']='ይህ ገጽ የመሳያ ቦታውን መጠን ሊወስን አልቻለም፣ ስለዚህ ካርታው ማስላት የቻለውን የመጨረሻ እይታ ያሳያል። የመስኮቱን መጠን መቀየር መለኪያውን ይደግማል። ይህ ከቀጠለ፣ የተለመደው ምክንያት የገጽ መለኪያዎችን የሚያግድ የአሳሽ ማራዘሚያ ነው።';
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
$ec_lang['lpn_ex_net1_title']='EPANET Net1፣ ሁኔታዎችና መቆጣጠሪያዎች፣ gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net1_desc']='በመሠረት፣ በአማካይ ቀን ስር አራት ሁኔታዎች፦ ከፍተኛ ቀን (የፍላጎት ማባዣ 1.5) እና ከፍተኛ ሰዓት (2.25)፣ እያንዳንዳቸው የዋና ቧንቧ መሰበር ልጅ ያላቸው። ክሎሪን፣ 1 ማጠራቀሚያ፣ 1 ታንክ፣ 1 ፓምፕ እና ሁለት በህግ ላይ የተመሠረቱ መቆጣጠሪያዎች ያሉት ምናባዊ የEPANET ምሳሌ። ጋሎን በደቂቃ፣ ከጫማና ኢንች ጋር።';
$ec_lang['lpn_ex_net1_si_title']='EPANET Net1፣ ሁኔታዎችና መቆጣጠሪያዎች፣ L/s (SI)';
$ec_lang['lpn_ex_net1_si_desc']='በመሠረት፣ በአማካይ ቀን ስር አራት ሁኔታዎች፦ ከፍተኛ ቀን (የፍላጎት ማባዣ 1.5) እና ከፍተኛ ሰዓት (2.25)፣ እያንዳንዳቸው የዋና ቧንቧ መሰበር ልጅ ያላቸው። ክሎሪን፣ 1 ማጠራቀሚያ፣ 1 ታንክ፣ 1 ፓምፕ እና ሁለት በህግ ላይ የተመሠረቱ መቆጣጠሪያዎች ያሉት ምናባዊ የEPANET ምሳሌ። ሊትር በሰከንድ፣ ከሜትርና ሚሊሜትር ጋር።';
$ec_lang['lpn_ex_net2_si_title']='EPANET Net2፣ L/s (SI)';
$ec_lang['lpn_ex_net2_si_desc']='በBranford፣ Connecticut ያለ የEPANET ምሳሌ፣ ከጋሎን በደቂቃ፣ ጫማና ኢንች የተቀየረ፦ 35 መገናኛዎችና 1 ታንክ፣ ማጠራቀሚያ፣ ፓምፕና ቫልቭ ሳይኖር፣ ወደ 2 km በ4 km። ፍሎራይድ፣ ምላሽ የማይሰጥ ንጥረ ነገር፣ በአንድ ምንጭ ይገባል። ሊትር በሰከንድ፣ ከሜትርና ሚሊሜትር ጋር።';
$ec_lang['lpn_ex_net2_title']='EPANET Net2, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net2_desc']='በBranford፣ Connecticut ያለ የEPANET ምሳሌ፦ 35 መገናኛዎችና 1 ታንክ፣ ማጠራቀሚያ፣ ፓምፕና ቫልቭ ሳይኖር፣ ወደ 1 ማይል በ2 ማይል። ፍሎራይድ፣ ምላሽ የማይሰጥ ንጥረ ነገር፣ በአንድ ምንጭ ይገባል። ጋሎን በደቂቃ፣ ከጫማና ኢንች ጋር።';
$ec_lang['lpn_ex_net3_si_title']='EPANET Net3፣ L/s (SI)';
$ec_lang['lpn_ex_net3_si_desc']='በNovato፣ California ያለ የEPANET ምሳሌ፣ ከጋሎን በደቂቃ፣ ጫማና ኢንች የተቀየረ፣ ከጀርባው የዓለም ካርታ ጋር፦ 92 መገናኛዎች፣ 3 ታንኮችና 2 ማጠራቀሚያዎች፣ ቫልቭ የሌለው፣ ወደ 8 km ካሬ። ባለ24 ሰዓት የተራዘመ ጊዜ ማስመሰያ፣ ከሐይቁ የምንጭ ዱካ ጋር። ሊትር በሰከንድ፣ ከሜትርና ሚሊሜትር ጋር።';
$ec_lang['lpn_ex_net3_title']='EPANET Net3, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net3_desc']='በNovato፣ California ያለ የEPANET ምሳሌ፣ ከጀርባው የዓለም ካርታ ጋር፦ 92 መገናኛዎች፣ 3 ታንኮችና 2 ማጠራቀሚያዎች፣ ቫልቭ የሌለው፣ ወደ 5 ማይል ካሬ። ባለ24 ሰዓት የተራዘመ ጊዜ ማስመሰያ፣ ከሐይቁ የምንጭ ዱካ ጋር። ጋሎን በደቂቃ፣ ከጫማና ኢንች ጋር።';
$ec_lang['lpn_ex_elm_street_title']='የElm Street ማዕከል፣ gpm (US)';
$ec_lang['lpn_ex_elm_street_desc']='የበስተጀርባ ምስል፣ ከምድር መጋጠሚያ ጋር ያልተያያዘ። 17 መገናኛዎች፣ 1 ማጠራቀሚያና 1 ፓምፕ። ከከፍተኛው ቀን ፍላጎት በተጨማሪ ለእሳት ፍሰት የተፈታ የንግድ ቦታ፣ በአንድ ቅጽበት፣ በቦታ ፕላን ላይ የተሳለ። ጋሎን በደቂቃ፣ ከጫማና ኢንች ጋር።';
$ec_lang['lpn_tool_undo']='ቀልብስ';
$ec_lang['lpn_confirm_example']='ይህ ናሙናውን ቀድሞ ወዳለዎት መረብ ይጨምራል። ይቀጥሉ?';
$ec_lang['lpn_field_diameter']='ዲያሜትር';
$ec_lang['lpn_demand_tip']='በዚህ ነጥብ ላይ ከመረቡ የሚወጣ ፍሰት። ወደ መረቡ የሚገባ ፍሰት ለማስገባት አሉታዊ ቁጥር ያስገቡ።';
// **THE UNITS STRIP IS TWO GROUPS** (Task 422). The first decides what the numbers in the document
// MEAN, so changing one is a model change and the page asks first; the second is how results are
// read, and changes with no fanfare. Three quantities appear in both because they serve both sides.
// {n} is a whole number.
$ec_lang['lpn_status_reinterpreted']='ዋጋዎች ({n}) አሁን {unit} ማለት ናቸው። ምንም ነገር እንደገና አልተጻፈም።';
$ec_lang['lpn_status_converted']='ዋጋዎች ({n}) ወደ {unit} እንደገና ተጽፈዋል።';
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
$ec_lang['lpn_units_length']='ርዝመት';
// The derived line: degrees for lat/lon, the coordinate system's own unit for an EPSG plane, and
// the length unit for a local grid. A display of what the coordinate system says, never an input.
$ec_lang['lpn_units_mapcoords']='የካርታ መጋጠሚያዎች';
$ec_lang['lpn_units_mapcoords_deg']='ዲግሪዎች';
$ec_lang['lpn_units_usft']='US survey ft';
$ec_lang['lpn_units_elevhead']='ከፍታና ሄድ';
// Head loss GRADIENT (headloss/length, dimensionless -- grade or gradePercent, same options as
// mpf_/mphl_'s 'slope' family but lpn_'s own 'gradient' family so it can default to gradePercent)
// alongside the existing total head loss (ROADMAP Task 177, Tom agreed 2026-07-30) -- matches
// mpf_/mphl_'s own friction-slope convention rather than inventing a per-1000-length form.
$ec_lang['lpn_result_gradient']='የሄድ ኪሳራ ቅልመት';
$ec_lang['lpn_result_gradient_tip']='የሄድ ኪሳራ በቧንቧው ርዝመት ተካፍሎ የሚገኝ ውጤት። የተለያየ ርዝመት ያላቸውን ቧንቧዎች ከአንድ የንድፍ ገደብ ጋር ለማወዳደር ይጠቀሙበት።';
$ec_lang['lpn_result_water_age']='የውሃ እድሜ';
$ec_lang['lpn_result_water_age_tip']='ወደዚህ ነጥብ የደረሰው ውሃ በስርዓቱ ውስጥ ያሳለፈው ጊዜ። ፍሰቶች በሚገናኙበት ቦታ፣ ቁጥሩ በፍሰት የተመዘነ የሚደርሱት እድሜዎች አማካይ ነው። በታንክ ውስጥ የተያዘው ውሃ አማካይ እድሜ ነው፣ ስለዚህ ቀስ ብሎ የሚቀያየር ታንክ በመረብ ውስጥ ብዙውን ጊዜ ያረጀውን ውሃ ይይዛል። የሚነጻጸርበት የቁጥጥር ገደብ የለም፣ ስለዚህ ከሚቀረጸው ስርዓት ሁኔታዎች ጋር ይገምግሙት።';
$ec_lang['lpn_result_source_share']='የምንጭ ድርሻ';
$ec_lang['lpn_result_source_share_tip']='ወደዚህ ነጥብ ከሚደርሰው ውሃ ከመከታተያ ነጥቡ የመጣው ድርሻ። የምንጭ ፍለጋ ትንተና የሚዘግበው ይህ ነው።';
// **THE LINK HALF OF THE THREE QUALITY ANSWERS** (ROADMAP Task 638). EPANET reports a node's own
// value and a LINK's AVERAGE over the water standing in it, so the two are different quantities and
// take different words. Three whole names rather than one name built from a word and a heading: a
// label composed at render time breaks in a gendered, a word-order and a right-to-left language,
// which is the rule in CLAUDE.md under Concept-level label reuse.
$ec_lang['lpn_result_avg_water_age']='አማካይ የውሃ እድሜ';
$ec_lang['lpn_result_avg_source_share']='አማካይ የምንጭ ድርሻ';
$ec_lang['lpn_result_avg_concentration']='አማካይ ትኩረት';
// EPANET's own two link report columns, in EPANET's own words. A friction factor is the
// dimensionless Darcy-Weisbach f the head loss along this link works out to, whichever friction
// method produced the loss, so it has no unit and never crosses one.
$ec_lang['lpn_result_friction_factor']='የግጭት ፋክተር';
// **EPANET'S OWN COLUMN NAME, AND THE FIFTH OF ITS LINK REPORT COLUMNS** (ROADMAP Task 652). Not a
// plainer synonym: reaction rate is the term of art an engineer reads on a report, and the number
// shown IS EPANET's own, read off the binary output file it prints that report from. One key and
// no tip beside it, because a link result has no popup row to hang one on -- the two facts a
// reader needs (that it is a MAGNITUDE, and that its unit is the stated concentration per day) are
// carried by the unit mark the legend prints and by dev/water-quality.md until there is a row.
$ec_lang['lpn_result_reaction_rate']='የምላሽ መጠን';
$ec_lang['lpn_result_status']='አቋም';
$ec_lang['lpn_result_status_open']='ክፍት';
$ec_lang['lpn_result_status_closed']='ዝግ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_head_tip']='በዚህ ነጥብ ላይ ያለው የውሃ እምቅ ኃይል፣ እንደ የውሃ አምድ ከፍታ የተጻፈ። ግፊት የመለኪያ ንባብ ሲሆን፣ ይህ ፍጹም ከፍታ ነው።';
// A tank's depth and usable volume (Task 783). Depth is head minus the tank bottom, which is our
// Elevation. Volume is zero at the Lowest water depth, so it is NOT EPANET's tank volume, which also
// counts the water below the lowest water depth (that water is in the mixing volume, it just cannot be drawn down).
$ec_lang['lpn_result_depth']='ጥልቀት';
$ec_lang['lpn_result_depth_tip']='በሚታየው ጊዜ በታንኩ ውስጥ ያለው የውሃ ጥልቀት፣ ከታንኩ ግርጌ ወደ ላይ የሚለካ፦ ሄድ ሲቀነስ የታንኩ ከፍታ።';
$ec_lang['lpn_result_tank_volume']='ተገኚ መጠን';
$ec_lang['lpn_result_tank_volume_tip']='ከዝቅተኛው የውሃ ጥልቀት በላይ ያለው የውሃ መጠን፣ ስለዚህ በዚያ ጥልቀት ዜሮ ነው። የEPANET የታንክ መጠን ከዝቅተኛው የውሃ ጥልቀት በታች ያለውንም ውሃ ይጨምራል፣ ይህም ለመደባለቅና ለውሃ ዕድሜ አሁንም ይቆጠራል፣ ስለዚህ የታንኩ ከፍታ በታንኩ ግርጌ ይቆያል።';
$ec_lang['lpn_result_pressure']='ግፊት';
$ec_lang['lpn_result_flow']='ፍሰት';
$ec_lang['lpn_result_velocity']='ፍጥነት';
$ec_lang['lpn_result_headloss']='የሄድ ኪሳራ';
// The three reset controls -- Clear project (toolbar), Restore all settings and Delete all projects
// (Settings panel) -- get THREE tips, not one shared one. The shared version claimed they had to be
// "used together" to reach a first-time-visitor state; that is false (Tom caught it 2026-07-31).
// Settings live INSIDE each project document, so deleting every project deletes every setting too:
// Delete all projects alone is the full reset, exactly as init()'s own comment says. Each tip now
// states only its own scope, so none of them can be wrong about the others -- and no tip quotes
// another button's label, which is the cross-key dependency lpn_empty_hint was fixed for.
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_restore_tip']='የዚህን ፕሮጀክት ቅንብሮች ብቻ ዳግም አስጀምር። ስዕሉ እና ሌሎች ፕሮጀክቶች አይለወጡም። የቅንብሮች ስብስብ እንደገና ለመጠቀም፣ ቅንብሮችን ብቻ የያዘ የፕሮጀክት ፋይል ያስቀምጡ።';
$ec_lang['lpn_reset_all_tip']='ሁሉንም ፕሮጀክቶች፣ ሁሉንም የበስተጀርባ ምስሎች፣ ሁሉንም ቅንብሮች እና የመለኪያ ክፍል ምርጫዎችዎን ሰርዝ፣ ከዚያም ገጹን ለመጀመሪያ ጊዜ የሚጎበኝ ሰው በሚያየው ሁኔታ እንደገና ጫን። ሁሉንም ነገር የሚያጸዳ ብቸኛው ዳግም ማስጀመሪያ ይህ ነው።';
// `lpn_tool_clear`, `lpn_tool_clear_tip` and `lpn_confirm_clear` were REMOVED by Task 211 with the
// "Clear project" command itself -- see lpn_edit_delete_network for what replaced it and why.
// Task 263's one-time migration offer. Shown ONCE, on opening a project saved before inputs
// stopped being converted, and never again whatever the answer. Plain text only -- it is built with
// textContent into the dialog body.
$ec_lang['lpn_v2_restore_confirm']='ይህ ማስያ የፕሮጀክት መለኪያ ክፍሎችንና ግቤቶችን እንደገቡ ያስቀምጣል፣ ቀደም ሲል ግን ቁጥሮችን ለማከማቸት ወደ SI ይቀይር ነበር። ይህ ፕሮጀክት ከዚያ ለውጥ በፊት ስለተቀመጠ ቁጥሮቹ በSI ተከማችተዋል። ለመጨረሻ ጊዜ ወደ አሁኑ መለኪያ ክፍሎች ይቀየሩ? ለመወሰን እንዲረዳዎት፣ የሚቀየሩ አንዳንድ ዲያሜትሮች ከለውጡ በፊትና በኋላ ካላቸው ዋጋዎች ጋር እነሆ፦';
$ec_lang['lpn_v2_restore_yes']='ለውጥ';
$ec_lang['lpn_v2_restore_never']='አይ። ዳግም አትጠይቅ።';
$ec_lang['lpn_v2_restore_no']='አሁን ያለውን መለኪያ ክፍል መጀመሪያ ለማየት ዝጋ';
$ec_lang['lpn_storage_too_new']='ይህ ፕሮጀክት በገጹ አዲስ እትም ስለተቀመጠ እዚህ ሊከፈት አይችልም።';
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
$ec_lang['lpn_tool_file']='ፋይል';
$ec_lang['lpn_menu_edit']='አርትዕ';
$ec_lang['lpn_menu_insert']='አስገባ';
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
$ec_lang['lpn_menu_map']='ካርታ';
// The street map behind a geographic project (ROADMAP Task 145). "Street map" rather than
// "basemap": a person who has never used GIS knows what a street map is.
//
// **THE MENU'S OWN HIDE/SHOW ROWS RETIRED 2026-09-22** (Tom: "I think we can retire the Hide/Show
// street map and satellite images rows. Detach and attach provide the same functionality."). Map,
// World map, Attach/Detach is now the on/off switch for every project kind. These two SHOW keys
// stay because the corner teaser (refreshBasemapTeaser()) still uses them for its street/satellite
// swap; lpn_basemap_hide, lpn_basemap_satellite_hide, lpn_basemap_tip and lpn_basemap_satellite_tip
// were deleted with the rows -- nothing else read them.
$ec_lang['lpn_basemap_show']='የመንገድ ካርታ አሳይ';
$ec_lang['lpn_basemap_satellite_show']='የሳተላይት ምስሎችን አሳይ';
$ec_lang['lpn_basemap_topo_show']='የመልክዓ ምድር ካርታ አሳይ';
// **THE PAIR OF NOUNS IS 'local' and 'georeferenced', LOWER CASE** (Tom's own edit of this block,
// 2026-09-16, dev/tom-coordinate-vocabulary-2026-09-16.md: *"The terms we need to use are
// 'Georeferenced' vs. 'Local or Arbitrary'"*). They replaced 'lat/lon' and 'xy'. Nothing renders
// these two: they are the ONE rendering of each project kind that every other string naming it must
// agree with, inside each language, and dev/scripts/mode_name_check.php reads them for exactly that.
$ec_lang['lpn_geomap']='ጂዮ-ማጣቀሻ ያለው';
$ec_lang['lpn_xymap']='አካባቢያዊ';
// **ONE ROW FOR UNITS AND COORDINATES** (Task 696, Tom 2026-09-23: *"Combine: 693 and 688 with 696
// as a single wizard"*). The placement steps follow only when the coordinate system changes.
$ec_lang['lpn_file_convert_as']='እንደ… ቀይር';
// **HIS OWN NAME FOR THE COPY** (Tom, 2026-09-18): the command belongs to the Save as family,
// so its result is a second version of this project and is named the way a second version is.
$ec_lang['lpn_copy_of']='የ{name} ቅጂ';
// ---- THE CONVERT AS BOX (Task 696) ------------------------------------------------------------
// The three coordinate cases are Tom's own (R-155, 2026-09-22): "EPSG, unnamed (local) georeference,
// and not georeferenced". lat/lon is one EPSG system (EPSG:4326), not a fourth case; EPSG:3857 is a
// projected system in meters since Task 775.
$ec_lang['lpn_convas_title']='እንደ ቀይር';
$ec_lang['lpn_convas_coordsys_tip']='ቅጂው የሚቀየርበት የመጋጠሚያ ስርዓት። ከዚህ ፕሮጀክት ስርዓት ሲለይ፣ ሁለት የማስቀመጫ ደረጃዎች ይከተላሉ። ቀድሞውኑ ጂዮ-ማጣቀሻ ላለው ፕሮጀክት ሁለቱም ደረጃዎች ተጠናቅቀው ይከፈታሉ፣ ለመቀበል ወይም ለመቀየር ዝግጁ ሆነው።';
// {crs} is the name the map status strip shows for this project's coordinate system.
$ec_lang['lpn_convas_from']='አሁን ያለው፦ {crs}';
$ec_lang['lpn_convas_epsg']='የEPSG የመጋጠሚያ ስርዓት';
$ec_lang['lpn_convas_epsg_tip']='ከEPSG መዝገብ የመጋጠሚያ ስርዓት ይምረጡ። ኬክሮስና ኬንትሮስ የሆነው WGS 84 (EPSG:4326) የሚመከረው ምርጫ ነው። በተለምዶ Web Mercator የሚባለው WGS 84 / Pseudo-Mercator (EPSG:3857) x እና yን በሜትር ይሰጣል፣ የካርታ ርቀቶቹም ከምድር ወገብ ርቀው ከመሬት ርቀቶች ይበልጣሉ። የቧንቧ ርዝመቶች በሁለቱም ስርዓት እንደ መሬት ርቀት ይሰላሉ።';
$ec_lang['lpn_convas_unnamed']='ያልተሰየመ (አካባቢያዊ) ጂዮ-ማጣቀሻ';
$ec_lang['lpn_convas_unnamed_tip']='በርዝመት መለኪያ ክፍል ያሉ አካባቢያዊ መጋጠሚያዎች፣ የዓለም ካርታ ተያይዞባቸው።';
$ec_lang['lpn_convas_none_tip']='በርዝመት መለኪያ ክፍል ያሉ አካባቢያዊ መጋጠሚያዎች፣ ለጊዜው ምንም የዓለም ካርታ ሳይኖራቸው።';
$ec_lang['lpn_convas_units_tip']='ቅጂው የሚቀየርባቸው መለኪያ ክፍሎች።';
$ec_lang['lpn_convas_round']='የተቀየሩ ዋጋዎችን አክብብ';
$ec_lang['lpn_convas_round_tip']='የሚጠጋጋበት እርከን፣ ይህ ልወጣ በሚጽፋቸው ቁጥሮች ላይ ብቻ ይተገበራል። መለኪያ ክፍላቸው የማይቀየር ዋጋዎች እንዳሉ ይቀራሉ።';
$ec_lang['lpn_convas_round_none']='ምንም አክብቦት የለም';
$ec_lang['lpn_convas_round_flow']='ፍላጎትና ፍሰት';
$ec_lang['lpn_convas_label_col']='ቅጥያ';
$ec_lang['lpn_convas_label_tip']='በቅጂው የካርታ ምልክቶች ላይ ከዚህ ዋጋ በኋላ የሚታከል ጽሑፍ፣ እንደ \' mm\' ወይም \' gpm\'። ከላይ ከተመረጠው መለኪያ ክፍል ቀድሞ ተሞልቷል፤ ምንም ቅጥያ ላለማድረግ ያጽዱት።';
$ec_lang['lpn_convas_oneway']='ተመልሶ መቀየር ሁለተኛ ልወጣ ነው እንጂ መተው (undo) አይደለም። አንድ ተቀይሮ ተመልሶ የተቀየረ ቁጥር በትክክል እንደተተየበው ላይመለስ ይችላል።';
$ec_lang['lpn_convas_ok']='ቀይር';
// {crs} is the coordinate system's own name, or its code if this build does not know it (Tom,
// 2026-09-25: "What, specifically, is 'that coordinate system'?").
$ec_lang['lpn_convas_no_transform']='{crs} ጥቅም ላይ ሊውል የሚችል የፕሮጀክሽን መረጃ ከሌላቸው ከተዘረዘሩት ጥቂት የመጋጠሚያ ስርዓቶች አንዱ ነው፣ ስለዚህ ወደ እሱ ወይም ከእሱ ሊቀየር አይችልም። ምንም አልተቀየረም።';
// {name} is the new project's name.
$ec_lang['lpn_convas_done']='የተቀየረው ቅጂ {name} ነው። ዋናው ፕሮጀክት አልተለወጠም።';
$ec_lang['lpn_convas_cancelled']='ምንም አልተቀየረም። ቅጂው ተዘግቷል፣ ዋናው ፕሮጀክትም አልተለወጠም።';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_convert_as_tip']='ይህን ፕሮጀክት ወደ አዲስ ትር ቅዳ እና ቅጂውን ወደመረጡት የመጋጠሚያ ስርዓትና መለኪያ ክፍሎች ቀይር። የመጋጠሚያ ስርዓቱ ሲቀየር፣ አዋቂ ከመረብዎ ጀርባ ያለውን ካርታ በግምት እንዲያጉሉ፣ ከዚያም መረብዎን በካርታው ላይ በጥንቃቄ እንዲመጥኑና እንዲያዞሩ ይመራዎታል። ይህ ፕሮጀክት በትክክል እንዳለ ይቀራል። ምንም ሳይቀይሩ ጂዮ-ማጣቀሻ ለማድረግ በምትኩ ካርታ፣ የዓለም ካርታ፣ አያይዝ ይጠቀሙ።';
// Task 696: a project that already knows where it is (lat/lon, an EPSG coordinate system, or an
// attached world map) opens the placement steps already answered. Tom's own sentence for this case
// from his 2026-09-16 edits, with the step 1 button added because the wizard opens at step 1.
$ec_lang['lpn_georef_answered']='ይህ ፕሮጀክት ቀድሞውኑ ጂዮ-ማጣቀሻ ያለው ስለሆነ፣ መረቡ ቀድሞውኑ በካርታው ላይ ነው፣ ምንም አልተንቀሳቀሰም። በትክክለኛው ቦታ መሆኑን ያረጋግጡ፣ ከዚያም ሞዴሉን እዚህ አስቀምጥ የሚለውን አዝራርና ይህን ስፍራ አቆይ የሚለውን አዝራር ይጫኑ።';
$ec_lang['lpn_georef_intro']='ሞዴሉን ማስቀመጥ ሁለት ደረጃዎችን ይወስዳል። ደረጃ 1 ግምታዊ ነው፦ ቦታው በግምት ትክክለኛው መጠን ከሞዴሉ ስር እስኪሆን ድረስ ከጀርባው ያለውን ካርታ ሲያንቀሳቅሱና ሲያጉሉ ሞዴሉ በስክሪኑ ላይ ቋሚ ሆኖ ይቆያል። ይህ ደረጃ ማዞር የለውም። ደረጃ 2 ትክክለኛ ነው፦ ሞዴሉን ራሱ ይጎትቱ፣ መጠኑን ይቀይሩ እና ያዙሩ። ፕሮጀክቱ በመላው ዓለም ካርታ ላይ ይጀምራል፣ ስለዚህ መጀመሪያ ቦታውን ያግኙ፣ ከዚያም ሞዴሉን እዚህ አስቀምጥ አዝራሩን ይጫኑ።';
$ec_lang['lpn_georef_adjust']='ሞዴሉ አሁን ከካርታው ጋር ተያይዟል፣ ስለዚህ ከካርታው ጋር ይንቀሳቀሳል። ለማንቀሳቀስ ሞዴሉን ይጎትቱ፣ መጠኑን ለመቀየር ጥግን ይጎትቱ፣ ወይም ለማዞር ከሞዴሉ በላይ ያለውን ክብ መያዣ ይጎትቱ። ወይም ከታች የመሬት ርቀቱንና የማዞሪያ ማዕዘኑን ያስገቡ።';
$ec_lang['lpn_georef_step1']='ደረጃ 1 ከ2 — ፈጣን';
$ec_lang['lpn_georef_step2']='ደረጃ 2 ከ2 — ትክክለኛ';
$ec_lang['lpn_georef_step1_hint']='ፕሮጀክቱ በስክሪኑ ላይ ቋሚ ሆኖ ይቆያል። ካርታው በግምት ትክክለኛውን ቦታ በግምት ትክክለኛው መጠን እስኪያሳይ ድረስ ከስሩ ያለውን ካርታ ያንቀሳቅሱና ያጉሉ፣ ከዚያም ሞዴሉን እዚህ አስቀምጥ አዝራሩን ይጫኑ።';
$ec_lang['lpn_georef_detach']='እንደገና አንሳ';
$ec_lang['lpn_georef_size_prompt']='የፕሮጀክቱ ስፋት ከምሥራቅ እስከ ምዕራብ በግምት ምን ያህል ነው?';
// ---- The icon-only toolbar (dev/toolbar-icons.md) ----
$ec_lang['lpn_tool_add_chain_tip']='መገናኛዎችንና ቧንቧዎችን በሰንሰለት ያያይዙ፦ መገናኛ ለመጨመር በካርታው ላይ ነጥብ ያመልክቱ፣ ከዚያም ቧንቧና መገናኛ ለመጨመር እያንዳንዱን ቀጣይ ነጥብ ያመልክቱ። ከነባር ነጥብ ለመቀጠል እሱን ያመልክቱ። ሰንሰለቱን ለመጨረስ Escape ይጫኑ።';
// The Shape tool (Task 779). The word is Tom's: "we call it a 'Shape'".
$ec_lang['lpn_tool_add_shape']='ስዕል';
$ec_lang['lpn_tool_add_shape_tip']='በካርታው ላይ ነጥብ፣ ፖሊላይን ወይም ፖሊጎን ይሳሉ። ስዕል ማብራሪያ ነው፣ የመረቡ አካል አይደለም። እያንዳንዱን ነጥብ ያመልክቱ፣ ለመጨረስ የመጨረሻውን ነጥብ እንደገና ያመልክቱ፣ Enter ይጫኑ፣ ወይም በቀኝ ጠቅ ያድርጉ። ስዕሉን ወደ ፖሊጎን ለመዝጋት የመጀመሪያውን ነጥብ እንደገና ያመልክቱ።';
// Edited by TGH 2026-09-07; the Shift sentence rewritten 2026-09-08 on his ruling that Shift keeps
// the selection and toggles what the shape catches (it used to say "add").
$ec_lang['lpn_tool_area_tip']='የአካባቢ ምርጫ፦ መስኮት፣ ላሶ ወይም ፖሊጎን።';
$ec_lang['lpn_area_selected']='{n} ተመርጠዋል።';
// Edited by TGH 2026-09-07
$ec_lang['lpn_area_none']='በዚያ ቦታ ውስጥ ምንም አልተገኘም።';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_vertices_tip']='የቧንቧ መታጠፊያዎችን ጨምር እና አስወግድ። መታጠፊያ ለመጨመር በቧንቧ ላይ ነጥብ ያመልክቱ፣ ለማስወገድ መታጠፊያ ይምረጡ፣ ለማንቀሳቀስ መታጠፊያ ይጎትቱ። መታጠፊያ አውቶማቲክ ርዝመትን ይለውጣል፣ ነገር ግን ጥቃቅን (አካባቢያዊ) ኪሳራዎችን አይጨምርም ወይም አይለውጥም።';
$ec_lang['lpn_tool_undo_tip']='የመቀልበስ ታሪክ ርዝመት = 20 ድርጊቶች';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_zoom_extent_tip']='መላውን መረብ በካርታ መስኮቱ ውስጥ አስማማ። መጀመሪያ ማስማማት ሳይኖር ለመስኮት ማጉላት፣ W ይጫኑ ወይም በሁሉንም አሳይ የመሳሪያ አሞሌ አዝራር ጥግ ላይ ያለውን ትንሽ ሦስት ማዕዘን ጠቅ ያድርጉ። በላይኛው ቀኝ ያሉትን የካርታ ማጉያ መቆጣጠሪያዎችም ይመልከቱ።';
$ec_lang['lpn_tool_zoom_selection_tip']='የተመረጡት አካሎች የካርታውን መስኮት እንዲሞሉ ካርታውን አጉላ። መጀመሪያ አንድ ወይም ከዚያ በላይ አካሎችን ይምረጡ።';
$ec_lang['lpn_tool_zoom_window_tip']='ማዕዘኖችን ያመልክቱ ወይም አራት ማዕዘን ይጎትቱ። ሁሉንም ገጥሞ ለማጉላት እንደገና ይጫኑ።';
// Tom's wording, 2026-09-25.
// Tom's wording, 2026-09-25.
// Edited by TGH 2026-09-07
$ec_lang['lpn_find_menu_tip']='ቀላል ወይም ውስብስብ ፈልግና ተካ';
// **"Toolbar"** (Tom renamed it from "Toolbar key" to "Toolbar" on 2026-09-30).
// The row is not a second toolbar and not a repeat of one -- it is the LEGEND for an icon-only
// strip, derived from toolbarIconIndex, and on a touch screen it is the only way to read the
// strip at all without a deliberate press-and-hold. The row earns its place.
$ec_lang['lpn_help_icons']='የመሳሪያ አሞሌ ምልክቶች ትርጉም';
// ---- The right panel: Visibility ----
$ec_lang['lpn_pane_right_toggle']='ታይነት';
$ec_lang['lpn_color_legend_open_tip']='የቀለም አሰጣጥ ቅንብሮችን ለመክፈትና እነዚህን ቀለሞች ለመቀየር ይጫኑ።';
$ec_lang['lpn_color_node_field']='ነጥብ ቀለም በ';
$ec_lang['lpn_color_link_field']='የግንኙነት ቀለም በ';
$ec_lang['lpn_color_ramp_sequential']='ተከታታይ';
$ec_lang['lpn_color_ramp_diverging']='ተለያይ';
// The ramp picker (ROADMAP Tasks 427 and 429). The RAMPS themselves carry no names on screen --
// the picker is pictures -- so the only strings here are the family headings, the controls beside
// them, and the three ways a typed range limit can be refused.
$ec_lang['lpn_settings_color_classes']='የክልሎች ብዛት';
// "Data classification method", the trade's own term -- ArcGIS Pro's help page is titled
// "Data classification methods" and QGIS calls the act "Classify"; quantile, natural breaks
// (Jenks) and equal interval are all named there. "Range allocation" was our own coinage and
// appears in none of the reference tools. Tom, 2026-08-19: "Don't drop the 'method'. That's the
// point of this control." -- the dropdown holds METHODS, and the noun alone would name the result.
$ec_lang['lpn_color_mode']='የክልል ድልድል';
$ec_lang['lpn_color_ranges_note']='ከታች ያሉት ወሰኖች ከተቀመጡ በኋላ አይለወጡም፤ ውጤቶቹ ሲለወጡ አይከተሉም። ከላይ የመረጃ ምድብ ዘዴ መምረጥ ወሰኖቹን ከስርዓቱ አሁናዊ ሁኔታ ያዘጋጃል። ማንኛውንም ዋጋ በእጅ ከቀየሩ፣ ከላይ ያለው ዘዴ በእጅ ይሆናል።';
$ec_lang['lpn_color_criterion_note']='ይህ ዘዴ ወሰኖቹን ከንድፍ ደረጃ ስለሚወስድ፣ ይህ ዘዴ ተመርጦ ባለበት ጊዜ ሁሉ የቀለሞቹ ቁጥር ተወስኗል።';
$ec_lang['lpn_color_break_number']='ወሰን ቁጥር መሆን አለበት። ካርታው አልተለወጠም።';
$ec_lang['lpn_color_break_order']='እያንዳንዱ ወሰን ከቀደመው መብለጥ አለበት። ካርታው አልተለወጠም።';
$ec_lang['lpn_color_break_count']='ከቀለሞቹ ቁጥር በአንድ ያነሰ ወሰን ሊኖር ይገባል። ካርታው አልተለወጠም።';
$ec_lang['lpn_color_ramp_qualitative']='ምድባዊ';
$ec_lang['lpn_color_ramp_rainbow']='ቀስተ ደመና';
$ec_lang['lpn_color_ramp_rainbow_eg']='ከEPANET ጋር ይመሳሰላል';
$ec_lang['lpn_color_example_material']='ቁሳቁስ';
$ec_lang['lpn_color_ramp_ylgnbu']='ከቢጫ ወደ ሰማያዊ';
$ec_lang['lpn_color_ramp_rdylbu']='ከቀይ ወደ ሰማያዊ፣ በቢጫ በኩል';
$ec_lang['lpn_georef_drop']='ሞዴሉን እዚህ አስቀምጥ';
$ec_lang['lpn_georef_finish']='ይህን ስፍራ አቆይ';
$ec_lang['lpn_georef_scale']='በአንድ የስዕል ክፍል ላይ ያለ የመሬት ርቀት';
// Edited by TGH 2026-09-07
// R-219 (Tom, 2026-09-24, answering R-190): the sentence that replaces the retired "These are
// already lat/lon" button -- typing 1 here reaches the same result the button used to, for a file
// whose own numbers should be used unchanged.
$ec_lang['lpn_georef_scale_tip']='በራስ-ሰር ይሰላል። ለመቀየር ያስተካክሉ። የፋይሉን መጋጠሚያዎች እንደ መሬት ርቀት ሳይቀየሩ ለመጠቀም 1 ያስገቡ፣ ለምሳሌ የመጋጠሚያ ስርዓት ለሌለው ፋይል።';
$ec_lang['lpn_georef_rotation']='በተቃራኒ ሰዓት አቅጣጫ አሽከርክር (ዲግሪ)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_rotation_tip']='የመላው ሞዴል በተቃራኒ ሰዓት አቅጣጫ ማዞር፣ ከአዲሱ የመጋጠሚያ ስርዓት ጋር ለማሰለፍ።';
// Tom's own wording for these two, from his 2026-09-16 edits (dev/tom-coordinate-vocabulary-2026-09-16.md):
// the wizard now ends on whichever coordinate system File, Convert as chose, not always lat/lon.
$ec_lang['lpn_georef_confirm']='ሞዴሉን በካርታው ላይ በዚህ ቦታ ያስቀምጡ? ከዚያ በኋላም አካሎችን አንድ በአንድ መጎተት ይቻላል። መቀጠል ሁሉንም መጋጠሚያዎች በአንድ ጊዜ ይቀይራል። የድሮዎቹን መጋጠሚያዎች ለመመለስ፣ ይህን ፕሮጀክት ሳያስቀምጡ ይዝጉትና ዋናውን ፕሮጀክት ይክፈቱ።';
$ec_lang['lpn_georef_done']='ይህ አሁን የኬክሮስ/ኬንትሮስ ፕሮጀክት ነው። ማንኛውንም አካል ወደ እውነተኛ ቦታው ለማቅረብ ይጎትቱት።';
$ec_lang['lpn_georef_backdrop_unrotated']='የበስተጀርባ ምስሉ ከሞዴሉ ጋር ተንቀሳቅሶና ተመጥኖ ነበር፣ ነገር ግን ሊያሽከረክር አልቻለም። ካርታ፣ የበስተጀርባ ምስል፣ አንቀሳቅስ የሚለውን ተጠቅመው ያስተካክሉት።';
$ec_lang['lpn_georef_empty']='ያ ፋይል ምንም መረብ የለውም፣ ስለዚህ የሚቀመጥ ነገር የለም።';
$ec_lang['lpn_georef_unavailable']='የማስቀመጫ መሳሪያው አልተጫነም። ገጹን እንደገና ይጫኑና ደግመው ይሞክሩ።';
// Switching projects while a model is being placed corrupted BOTH of them (Tom, 2026-09-08),
// so the strip refuses and says which two commands end the wizard.
$ec_lang['lpn_georef_tab_locked']='ፕሮጀክቶችን ከመቀየርዎ በፊት፣ ልወጣውን በ«ይህን ስፍራ አቆይ» አዝራር ይጨርሱ፣ ወይም ይቅር ይጫኑ። አቀማመጡ ለዚህ ፕሮጀክት ብቻ ይተገበራል።';
// Saving during the wizard writes a document whose coordinates are half moved, so Save takes the
// same refusal (Tom, 2026-09-08: *"Maybe the Save button should be disabled for consistency."*).
// Its own sentence rather than the one above: the two commands that end the wizard are the same,
// and "before you switch projects" is not true of a save.
$ec_lang['lpn_georef_save_locked']='ከማስቀመጥዎ በፊት አቀማመጡን በ«ይህን አቀማመጥ አቆይ» አዝራር ይጨርሱ፣ ወይም ይቅር ይጫኑ። ፕሮጀክቱ አሁንም እየተቀመጠ ነው፣ ስለዚህ በስክሪኑ ላይ ያለው ወደ ፋይሉ የሚጻፈው ገና አይደለም።';
$ec_lang['lpn_goto_menu']='ወደ ኬክሮስና ኬንትሮስ ሂድ…';
// Edited by TGH 2026-09-07
// **TOM'S OWN TWO SENTENCES, 2026-09-08**, replacing a longer pair and an explanation he struck:
// *"The tip clarification is pointless IMO because nobody thinks that a single number is a
// lat/lon."* The parser accepts `38,122` and `38.122` as a pair on his ruling of the same day; the
// examples in lpn_goto_bad show all three shapes, which is where somebody whose last attempt failed
// is actually reading.
$ec_lang['lpn_goto_prompt']='ኬክሮስና ኬንትሮስ፣ በዚያ ቅደም ተከተል';
$ec_lang['lpn_goto_bad']='ያ አንድ ኬክሮስና አንድ ኬንትሮስ አይደለም። 38 -122ን ይሞክሩ፣ በመካከላቸውም ክፍተት ይኑር።';
$ec_lang['lpn_georef_goto']='ሂድ ወደ…';
$ec_lang['lpn_georef_twopt']='ሁለት የታወቁ ነጥቦችን ተጠቀም';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_twopt_tip']='በስዕሉ ላይ ያሉት የሁለት ነጥቦች እውነተኛ ኬክሮስና ኬንትሮስ ሲታወቁ ሞዴሉን በትክክል አስቀምጥ። አንዱን ያመልክቱ፣ ኬክሮሱንና ኬንትሮሱን ያስገቡ፣ ከዚያም ለሁለተኛው ነጥብ ተመሳሳዩን ያድርጉ። ቦታው፣ መጠኑና ማዞሩ ከእነዚያ ሁለት ነጥቦች ይሰላሉ። ለመሰረዝ እንደገና ይጫኑ፣ ወይም Esc ይጫኑ።';
$ec_lang['lpn_georef_twopt_pick1']='ኬክሮሱንና ኬንትሮሱን የሚያውቁት በስዕልዎ ላይ ያለ ነጥብ ያመልክቱ።';
$ec_lang['lpn_georef_twopt_pick2']='አሁን ከመጀመሪያው በተቻለ መጠን የራቀ ሁለተኛ የታወቀ ነጥብ ያመልክቱ።';
$ec_lang['lpn_georef_twopt_same']='ያ የመረጡት የመጀመሪያው ነጥብ ነው። የተለየ ነጥብ ይምረጡ።';
$ec_lang['lpn_georef_twopt_done']='ሞዴሉ አሁን በገቡት ሁለት ነጥቦች ላይ ተቀምጧል። ያረጋግጡት፣ ከዚያም ይህን ስፍራ አቆይ አዝራሩን ይጫኑ።';

// ---- The bottom pane (ROADMAP Task 434) ----
// One panel below the map, holding a tab for each thing that is read while the map is edited: the
// profile first, tables later. The toggle is on the toolbar because it is the strip a reader
// scans for "what else can this page show me".
$ec_lang['lpn_pane_toggle']='የታችኛው ፓነል';
$ec_lang['lpn_pane_toggle_tip']='ከካርታው በታች ያለውን ፓነል አሳይ ወይም ደብቅ። ለእያንዳንዱ ዓይነት አካል ሠንጠረዥና ግራፎችን ይይዛል።';
$ec_lang['lpn_pane_resize']='ፓነሉን ረዘም ወይም አጥር ለማድረግ ይጎትቱ';
$ec_lang['lpn_pane_tab_junctions']='መገናኛዎች';
$ec_lang['lpn_pane_tab_reservoirs']='ማጠራቀሚያዎች';
$ec_lang['lpn_pane_tab_tanks']='ታንኮች';
$ec_lang['lpn_pane_tab_pipes']='ቧንቧዎች';
$ec_lang['lpn_pane_tab_pumps']='ፓምፖች';
$ec_lang['lpn_pane_tab_valves']='ቫልቮች';
$ec_lang['lpn_pane_tab_tip']='አካሎችን እንደ ስፕሬድሺት መሰል ሠንጠረዥ ያስተካክሉ። የውጤት አምዶች ሊስተካከሉ አይችሉም። ለቁልፍ ሰሌዳ አቋራጮች እገዛ፣ የዚህ ገጽ ማስታወሻዎች ይመልከቱ።';
$ec_lang['lpn_pane_popout']='በሳጥን ውስጥ ክፈት';
$ec_lang['lpn_pane_none']='ይህ መረብ እስካሁን ከእነዚህ ምንም የለውም።';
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
$ec_lang['lpn_pane_text_attached']='ተያይዟል';
$ec_lang['lpn_pane_not_used']='ጥቅም ላይ አልዋለም';
// What a filtered table says above its rows, so hidden rows always have a visible cause. {q} is the
// query line, {n} how many rows are showing and {all} how many the table holds unfiltered.
$ec_lang['lpn_pane_filter_note']='በ{q} ተጣርቷል። {n} ከ{all} ውስጥ እያሳየ ነው።';
$ec_lang['lpn_pane_filter_clear']='ሁሉንም አሳይ';
// Added to the filtered table's line (Task 738): rows edited since Filter in table was pressed stay
// in the table even when they no longer match, dimmed and marked, until it is pressed again. {n} is
// how many. Worded as a label and a count so no plural form is needed.
$ec_lang['lpn_pane_filter_stale']='ከዚህ በኋላ የማይስማሙ ረድፎች፦ {n}።';
// Not lpn_pane_none: the network may be full of pipes and none of them match the filter, which is a
// different fact and the one the reader needs.
$ec_lang['lpn_pane_filter_none']='በዚህ ሠንጠረዥ ውስጥ ከማጣሪያው ጋር የሚስማማ ምንም ነገር የለም።';
// Selection only (Task 757): the Tables pane filtered to what is selected on the map. Parallel to
// lpn_pane_filter_note. The line names the Find filter too when both are on.
$ec_lang['lpn_pane_filter_sel_note']='የተመረጡት ብቻ። ከ{all} ውስጥ {n} እየታየ ነው።';
$ec_lang['lpn_pane_filter_sel_and']='በ{q} ተጣርቷል፣ የተመረጡት ብቻ ናቸው። ከ{all} ውስጥ {n} እየታየ ነው።';
$ec_lang['lpn_pane_filter_sel_none']='ከተመረጡት አካሎች ውስጥ አንዳቸውም በዚህ ሠንጠረዥ ውስጥ የሉም።';
$ec_lang['lpn_pane_sel_only']='የተመረጡት ብቻ';
$ec_lang['lpn_pane_sel_only_none']='ምንም አካል አልተመረጠም። መጀመሪያ በካርታው ላይ አካሎችን ይምረጡ።';
// Show scenarios (Tom, 2026-10-05): the table's cell menu switch that lists every asset once per
// scenario, with a Scenario column after ID.
$ec_lang['lpn_pane_scn_show']='ሁኔታዎችን አሳይ';
// Two switches on the cell menu while Show scenarios is on (Tom, 2026-10-07): keep only the rows whose
// scenario holds a value of its own in this table, and keep only the open scenario's rows.
$ec_lang['lpn_pane_scn_ov_only']='የራስ ዋጋዎች ብቻ';
$ec_lang['lpn_pane_scn_cur_only']='የአሁኑ ሁኔታ ብቻ';
$ec_lang['lpn_pane_inactive_show']='ንቁ ያልሆነ ቶፖሎጂን አካትት';
// The line above a table while either switch is on, beside the filter's own Show all. {filters} is one
// or both of the two switch names, joined by a comma; {n} the rows showing, {all} the rows without them.
$ec_lang['lpn_pane_scn_filter_note']='{filters}። ከ{all} ውስጥ {n} እየታየ ነው።';
// The cell menu's item that removes the selected cells' scenario overrides, so each reads what its
// scenario inherits (Tom, 2026-10-06). Greyed when no selected cell holds one.
$ec_lang['lpn_ovm_child_ask']='የልጅ የራስ ዋጋዎችን አጽዳ (በጠቅላላ {n})?';
$ec_lang['lpn_ovm_child_tip']='የልጅ ሁኔታዎች ይህን ዋጋ ይተካሉ (በጠቅላላ {n})። የራስ ዋጋዎቻቸውን ለማጽዳት ይጫኑ።';
$ec_lang['lpn_ovm_dot_clear']='ለማጽዳት ይጫኑ።';
$ec_lang['lpn_ovm_dot_set']='የተወረሰ። በዚህ ሁኔታ ውስጥ የሚታየውን ዋጋ በመያዝ የራስ ዋጋ ለማድረግ ይጫኑ።';
$ec_lang['lpn_pane_clear_override']='የራስ ዋጋን አጽዳ';
// The tip on a table cell holding a value set in its row's scenario (Tom, 2026-10-06: "Demand alt.:
// Max day"). {category} is an lpn_alt_cat_* name; {alternative} is the alternative's name, which
// in Basic mode is its scenario's.
$ec_lang['lpn_pane_scn_alt_tip']='{category} አማራጭ፦ {alternative}';
// The pin beside the ID in the first column. The ID itself was this control until 2026-09-19,
// underlined and turning link blue; the ID is an ordinary editable cell now and this is the way
// back to the map. It is the button's ONLY name, the button having no text, so it is both the tip
// and what a screen reader says, with the ID read after it.
$ec_lang['lpn_pane_goto_tip']='አጉላና ምረጥ';
$ec_lang['lpn_goto_on_map']='በካርታው ላይ አሳይ';
$ec_lang['lpn_pane_select_on_map']='ካርታ ላይ ምረጥ';
$ec_lang['lpn_pane_unselect_on_map']='ካርታ ላይ ምርጫ አጥፋ';
$ec_lang['lpn_pane_print']='ሠንጠረዥ አትም';
// Tom, 2026-10-06. Copy with headings puts the heading line, unit included, above the selected cells; plain
// Copy never does. The two Export rows download the whole table as shown.
$ec_lang['lpn_pane_copy_heads']='ከአምድ ርዕሶች ጋር ቅዳ';
// Tom, 2026-10-07. File, Export to, ODS/XLSX/CSV file: a box asking which tables and which scenarios.
// {format} is ODS, XLSX or CSV, the file format's own name, never translated.
$ec_lang['lpn_export_table_title']='ወደ {format} ላክ';
$ec_lang['lpn_export_table_current']='የአሁኑ';
$ec_lang['lpn_export_table_all']='ሁሉም';
$ec_lang['lpn_export_table_go']='ላክ';
$ec_lang['lpn_export_table_scn_note']='ውጤቶች የሚላኩት ለመጨረሻ ጊዜ ለተሰላው ሁኔታ ብቻ ነው።';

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
$ec_lang['lpn_menu_project']='ውሃ';
// THE ONE MENU-BAR ITEM WITH A TIP (Task 499.02). The other five are the words every application
// uses; this one is ours, and the tip says what a person gains by opening it. **The value is TOM'S
// OWN FINAL WORDING, 2026-08-24, and it is set verbatim** -- an earlier draft added "under the map"
// to his sentence, which was both an edit he did not make and factually wrong: the transport sits in
// the TOOLBAR, above the map. Do not qualify this sentence again. The rule it states is in
// dev/looped-network-calculator-scope.md: every command lives in the menu bar, the transport is the
// one exception, and it is exempt because it is a position in a run rather than a command.
$ec_lang['lpn_menu_project_tip']='ለውሃ መረብ ሞዴሊንግ የተለዩ ሁሉም ነገሮች (ከአኒሜሽን ማጫወቻ መቆጣጠሪያዎች በስተቀር)';
$ec_lang['lpn_tables_menu']='ሠንጠረዦች';
// Water > Morph (Task 781; Tom, 2026-10-14: *"I like the term 'Morph' (Transform) for this feature"*;
// first built as Change type, Tom, 2026-10-05: *"It would be nice to provide a tool under Water or Tables
// to Change node type for any asset, where if it has information that can't be ported to the new
// type, we alert and ask."*). The fly-out reuses lpn_tool_add_junction/_reservoir/_tank. The box it
// asks in lists one line per value lost: {id} is the asset's ID, {property} a field label the
// popup already uses, {value} the number or name with its unit, {scenario} a scenario's name.
// dev/asset-type.md.
$ec_lang['lpn_morph_menu']='ዓይነት ቀይር';
$ec_lang['lpn_morph_tip']='የተመረጡትን ነጥቦች ወደ መገናኛዎች፣ ማጠራቀሚያዎች ወይም ታንኮች፣ ወይም የተመረጡትን ግንኙነቶች ወደ ቧንቧዎች፣ ፓምፖች ወይም ቫልቮች ይቀይራል። እያንዳንዱ መለያውን፣ ቦታውን፣ ግንኙነቶቹን እና አዲሱ ዓይነትም ያለውን እያንዳንዱን ዋጋ ይይዛል። በመሠረት ውስጥ አካሉ ራሱ ይቀየራል፣ ማንኛውም ዋጋ የሚጠፋ ከሆነም መጀመሪያ ይጠየቃሉ። በሌላ ማንኛውም ሁኔታ ውስጥ አዲሱ ዓይነት በዚያ ሁኔታ ውስጥ ብቻ የራስ ዋጋ ነው፣ አዲሱ ዓይነት ብቻ ያላቸው ዋጋዎች ደግሞ ከቅንብሮች > አካሎች > የመነሻ ዋጋዎች ይጀምራሉ።';
$ec_lang['lpn_morph_ok']='ቀይር';
// {ids} lists the selected assets of the other kind (nodes when a link type was chosen, and links
// when a node type was chosen), separated by commas.
$ec_lang['lpn_morph_other_kind']='ነጥብ ወደ ሌላ የነጥብ ዓይነት ብቻ፣ ግንኙነትም ወደ ሌላ የግንኙነት ዓይነት ብቻ ሊቀየር ይችላል። አልተቀየረም፦ {ids}';
// The Properties row shown where a scenario morphs the asset (Task 781): the type it is in this
// scenario, beside the override marker.
$ec_lang['lpn_field_type_tip']='የዚህ አካል ዓይነት በዚህ ሁኔታ ውስጥ፣ በዓይነት ቀይር የተዘጋጀ። የወላጅ ሁኔታን ዓይነት ለመጠቀም የራስ ዋጋውን ያጽዱ።';
$ec_lang['lpn_change_type_lost']='እነዚህ ዋጋዎች ይጠፋሉ፦';
// The key to the lines under it (Tom, 2026-10-06: *"Provide a key for the loss report. 'ID: Lost entry'."*).
$ec_lang['lpn_change_type_key']='እያንዳንዱ መስመር፦ መለያ፦ የሚጠፋው ንብረትና ዋጋ';
$ec_lang['lpn_change_type_line']='{id}፦ {property} {value}';
$ec_lang['lpn_change_type_line_scenario']='{id}፦ {property} {value}፣ በሁኔታ {scenario}';
$ec_lang['lpn_change_type_line_alternative']='{id}፦ {property} {value}፣ በአማራጭ {alternative}';
$ec_lang['lpn_change_type_more']='እና {n} ተጨማሪ።';
// Heads the lines a tank-to-reservoir or reservoir-to-tank change states rather than loses: the
// water surface is carried, so the new head or water depth is listed with its value.
$ec_lang['lpn_change_type_surface']='እነዚህ የውሃ ወለልን ባለበት ያቆያሉ። የማጠራቀሚያ ሄድ የታንኩ ከፍታ ሲደመር የውሃ ጥልቀቱ ነው፣ የታንክ የውሃ ጥልቀት ደግሞ የማጠራቀሚያው ሄድ ሲቀነስ ከፍታው ነው፦';
$ec_lang['lpn_change_type_meaning']='እነዚህ መቆጣጠሪያዎችና ደንቦች የሚቀየር ነጥብን ይፈትናሉ፣ እናም በተለየ መንገድ ያነቡታል፦ መገናኛ በግፊቱ ይፈተናል፣ ታንክ ወይም ማጠራቀሚያ ደግሞ በውሃ ደረጃው።';
// The link half (Tom, 2026-10-06: "Proceed."). Each heads a list of "ID: entry" lines.
$ec_lang['lpn_change_type_born']='እነዚህ ዋጋዎች አዲስ ናቸው፣ በአዲስ እንደተሳለ አካል ተዘጋጅተዋል፦';
$ec_lang['lpn_change_type_no_curve']='{id}፦ የፓምፕ ሄድ ኩርባ የለም፣ ስለዚህ አንድ እስኪመረጥ ድረስ ፓምፑ ምንም ሄድ አይጨምርም፣ የ.inp መላክም እንደ ቧንቧ ይጽፈዋል';
$ec_lang['lpn_change_type_becomes']='{id}፦ {property} {value}፣ በሁኔታ {scenario}፣ ወደ {new} ይሆናል';
$ec_lang['lpn_change_type_customers']='ደንበኞችን የሚያገለግለው ቧንቧ ብቻ ነው፣ ስለዚህ እነዚህ ደንበኞች ፍላጎታቸው አስቀድሞ በተተገበረበት በቅንፍ ውስጥ በሚታየው ነጥብ ላይ በምትኩ ተገናኝተዋል። በተሳሉበት ቦታ ይቆያሉ፣ ፍላጎታቸውም አይለወጥም፦';
$ec_lang['lpn_change_type_setting']='እነዚህ መቆጣጠሪያዎችና ደንቦች የሚቀየር ግንኙነትን ቅንብር ይሰጣሉ ወይም ይፈትናሉ። ቅንብር በቧንቧ፣ በፓምፕና በቫልቭ ላይ የተለያየ መጠን ነው፣ ስለዚህ በተለየ መንገድ ያነቡታል፦';
$ec_lang['lpn_change_type_rules']='እነዚህ የደንብ መስመሮች ግንኙነትን በዓይነቱ ይሰይማሉ፣ በምትኩ አዲሱን ዓይነቱን ይሰይማሉ፦';
$ec_lang['lpn_tables_menu_tip']='በታችኛው ፓነል ውስጥ አካሎችን በሠንጠረዦች ይመልከቱና ያስተካክሉ።';
// The Run row's own tip, NOT lpn_time_run_tip: this row exists partly to answer "where is my Run
// button?" for somebody whose project recalculates by itself, and that sentence is not true of the
// toolbar button, which is the one that goes away.
// Edited by TGH 2026-09-07
$ec_lang['lpn_run_menu_tip']='ማስመሰያን ያስኬዳል። በቅንብሮች፣ ስሌት፣ ፈታች ውስጥ «በራስ-ሰር እንደገና አስላ» ምልክት ተደርጎበት ሳለ አያስፈልግም። ምልክቱ ሲወገድ፣ በመሳሪያ አሞሌው ላይ አስላ አዝራር ይታያል።';
// ---- automatic recalculation (Task 467) ----
// "Simulation" rather than "network" or "results": it is the word EPANET uses for working a network
// out over time, and this switch is about the run, not about the drawing.
$ec_lang['lpn_settings_auto_run']='በራስ-ሰር እንደገና አስላ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_auto_run_tip']='እንደገና ማስላት በጣም ዘገምተኛ ከሆነ ያጥፉት። ይህ ሲበራ የአስላ አዝራሩ ተደብቋል።';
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
$ec_lang['lpn_time_run_slow']='ይህ መረብ ለማስላት {secs} ሰከንድ ወስዷል፣ «በራስ-ሰር እንደገና አስላ»ም ምልክት ተደርጎበታል፣ ስለዚህ ከእያንዳንዱ ለውጥ በኋላ ያሰላል። ይህን ለማስቆምና የአስላ አዝራሩን ለማሳየት፣ በቅንብሮች፣ ስሌት፣ ፈታች ውስጥ «በራስ-ሰር እንደገና አስላ»ን ምልክት ያስወግዱ።';
// Moved out of the suite-wide More menu, 2026-08-13 (Tom: "the walkthrough is a little
// incongruous... Should it go in the lpn menu instead?"). It should, for two reasons the More menu
// could not satisfy. The post is entirely about THIS calculator, so beside About/Install/Contact
// the plural read as "guides to the calculators" and overstated it; here it needs no qualifier.
// And every other menu-bar item acts on the project, while this one leaves the site -- unremarkable
// as a row inside Help, out of place as a sixth document verb.
$ec_lang['lpn_menu_help']='እገዛ';
// PLURAL is literally true and is not aspirational (Tom, 2026-08-13): the single post contains
// three use-case walkthroughs of this calculator. So the row links straight to the post; no blog
// label page is needed to make the plural honest.
//
// The post is in English and the label does NOT say so (Tom, 2026-08-13): "I am inclined to take my
// chances with automatic browser translators and not flag it as English." Browser translation is
// good enough on a blog page, and a permanent "(in English)" cost more, constantly, than the
// occasional reader who meets it untranslated.
$ec_lang['lpn_help_screenshots']='የስክሪንሾት ማዕከለ-ስዕላት';
$ec_lang['lpn_help_walkthroughs']='ደረጃ በደረጃ መመሪያ';
// Replaces "Clear project" (Task 211). Tom, 2026-08-04: that command was a vestige of the days when
// this page held ONE project -- with tabs, emptying a project is not a thing anyone needs, because
// starting a new tab and closing the old one is the same act in fewer ideas. What is genuinely still
// wanted is emptying the DRAWING while keeping the project: duplicate a project, delete its network,
// keep its settings and its background image.
$ec_lang['lpn_edit_delete_network']='መረብ ሰርዝ';
$ec_lang['lpn_confirm_delete_network']='በዚህ ፕሮጀክት ውስጥ ያሉትን ሁሉንም ነጥቦች፣ ቧንቧዎችና ጽሑፎች ይሰርዙ? የበስተጀርባ ምስሉ፣ የፕሮጀክቱ ስምና ቅንብሮችዎ ይቆያሉ።';
// Find and replace (Tasks 420, 353 and 389). One panel does all three jobs: an exact ID lookup,
// which is what EPANET's Map Finder does; a condition on a value, which nothing else offers; and a
// write to everything the condition matched. **It is called by the standard name** -- Tom,
// 2026-08-24: "call it the standard 'Find and replace'. Do that under Edit. Very conventional,
// though deceptively understated for such a powerful thing, as always." The understatement is the
// point: a conventional name is what makes a powerful command findable by somebody who has never
// read a word about this page.
$ec_lang['lpn_find_menu']='ፈልግና ተካ';
// Copy and Paste properties (Task 782; Tom, 2026-10-12: a clipboard, no confirmation). Identity and
// placement are never pasted.
$ec_lang['lpn_copy_props_menu']='ንብረቶችን ቅዳ';
$ec_lang['lpn_copy_props_done']='የ{id} ንብረቶች ተቀድተዋል።';
$ec_lang['lpn_copy_props_no_overrides']='የሚቀዱ የራስ ዋጋዎች የሉም።';
$ec_lang['lpn_copy_props_done_ov']='የ{id} የራስ ዋጋዎች በዚህ ሁኔታ ውስጥ ተቀድተዋል።';
$ec_lang['lpn_paste_alt_created']='ለዚህ ሁኔታ የ{category} አማራጭ {name} ተፈጥሯል።';
$ec_lang['lpn_paste_props_menu']='ንብረቶችን ወደ ምርጫው ለጥፍ';
$ec_lang['lpn_paste_props_off_none']='ምንም አልተቀዳም። አካልን በቀኝ ጠቅ ያድርጉ ወይም ተጭነው ይያዙ እና ንብረቶችን ቅዳን ይምረጡ።';
$ec_lang['lpn_paste_props_off_select']='የሚለጥፉባቸውን አካሎች ይምረጡ፣ ከዚያ ንብረቶችን ወደ ምርጫው ለጥፍን ይምረጡ።';
$ec_lang['lpn_paste_props_off_kind']='የተቀዱትን ንብረቶች ሊቀበል የሚችል የተመረጠ አካል የለም።';
$ec_lang['lpn_tsb_menu']='የጊዜ ተከታታይ ግራፍ';
// The map's right-click (and long press) menu on a Text and on a dragged label (2026-10-14). Edit text
// opens the in-place editor; Reset position sends a dragged label or an attached Text home.
$ec_lang['lpn_ctx_edit_text']='ጽሑፍ አስተካክል';
$ec_lang['lpn_ctx_reset_position']='ቦታ መልስ';
$ec_lang['lpn_ctx_reset_position_off_tip']='ከራሱ ቦታ የተጎተተ ምልክት ወይም የተያያዘ ጽሑፍ ብቻ ነው ሊመለስ የሚችለው።';
$ec_lang['lpn_tsb_off_tip']='የተራዘመ ጊዜ ውጤቶችን ይፈልጋል። በቅንብሮች፣ ስሌት፣ ጊዜ ውስጥ ጠቅላላ የመሮጫ ጊዜ ያዘጋጁ እና ያስሉ።';
$ec_lang['lpn_tsb_close']='ግራፍ ዝጋ';
$ec_lang['lpn_tsb_resize']='መጠን ለመቀየር ይጎትቱ';
$ec_lang['lpn_tsb_quantity']='የሚሳለው ብዛት';
$ec_lang['lpn_tsb_max']='ሌላ ከመክፈትዎ በፊት ግራፍ ይዝጉ። እስከ {n} ድረስ ክፍት ሆነው ይቆያሉ።';
$ec_lang['lpn_paste_done_one']='የ{id} ንብረቶች ወደ {to} ተለጥፈዋል። የተቀየሩ ዋጋዎች፦ {n}።';
$ec_lang['lpn_paste_done_many']='የ{id} ንብረቶች ወደ {m} አካሎች ተለጥፈዋል። የተቀየሩ ዋጋዎች፦ {n}።';
$ec_lang['lpn_paste_skip_breakdown']='አልተለጠፈም፦ {n} (ፍላጎት የምድቦች ዝርዝር ነው)።';
$ec_lang['lpn_paste_skip_valve']='አልተለጠፈም፦ {n} (የቫልቭ ዓይነቶች ይለያያሉ)።';
$ec_lang['lpn_find_title']='ፈልግና ተካ';
$ec_lang['lpn_find_scope']='ምን መፈለግ';
$ec_lang['lpn_find_scope_all']='ሁሉም ነገር';
$ec_lang['lpn_find_scope_source']='ምንጭ';
$ec_lang['lpn_find_source_no_chemical']='ምንም ኬሚካል አይከታተልም፣ ስለዚህ ምንጭ ያለው ነጥብ የለም።';
$ec_lang['lpn_find_property']='ንብረት';
$ec_lang['lpn_find_condition']='መስፈርት';
$ec_lang['lpn_find_value']='ዋጋ';
$ec_lang['lpn_find_btn']='ፈልግ';
// THE TABLE FILTER (Task 597). {q} is the query line as the reader wrote it, {n} and {all} are
// whole numbers. Tom, 2026-09-06: "Maybe Find could have next to the Find button a Filter in tables
// button ... with a selector for which table." Task 708, 2026-09-23: the button sits on the
// same line as Find. R-197 (2026-09-25), after the selector was cut and Tom reported "We lost the
// selector now": "I think what is simplest and closest to what we have is a simple 'Filter in
// table' button ... I think it implies that we filter all tables insofar as we can if 'Everything'
// is selected." One button, no selector; which table(s) it fills follows the scope in
// buildFilterRow()/applyTableFilter(), never a control of its own.
$ec_lang['lpn_find_filter_btn']='በአሁኑ ሠንጠረዥ ውስጥ አጣራ';
$ec_lang['lpn_find_filter_tip']='ከላይ ካለው «ምን መፈለግ» ጋር የሚስማሙትን ረድፎች ብቻ፣ በተፈለገው በእያንዳንዱ ሠንጠረዥ ውስጥ አሳይ።';
// The multi-table receipt, printed when "Everything" (or a typed compound query) filters more than
// one table at once: one {table}: {n} of {all} row per table the query could be asked of, joined
// into {rows} of the summary line below. Every number is a count already shown on the table's own
// banner; this line only says which tables got one.
$ec_lang['lpn_find_filter_row']='{table}፦ {n} ከ{all}';
$ec_lang['lpn_find_filter_summary']='በ{q} ተጣርቷል። {rows}።';
// The one case a typed query can reach with no table left to fill: every property it names is one
// no table on this page carries (Everything.Connectivity, filtering junctions and reservoirs and
// tanks, does not reach this line; it is here for a future property that names nothing at all).
$ec_lang['lpn_find_filter_none']='ይህ ጥያቄ በምንም ሠንጠረዥ ላይ አይሠራም።';
// The conditions read as the middle of a sentence: "ID contains 12", "Pressure below 20".
// Keep them lowercase, so the three pull-downs read left to right, and keep them COPULA-FREE
// (Task 438 Wave 0): a finite verb has to agree with the property noun chosen in the select above
// it, and no one fixed fragment can agree with Diameter, Elevation and Status at once.
// **THE COMPARISON WORDS ARE EPANET'S** (Tom, 2026-09-06: "EPANET uses Below, Equal to, and Above
// for filter comparisons. I like this."). They were "greater than" and "less than" until the table
// filter shipped (Task 597), and one vocabulary across the two boxes is the whole point: a filter
// and a search that teach different words for one idea are two things to learn. The old spellings
// are still ACCEPTED by the query parser, so a line written down before the change still reads.
$ec_lang['lpn_find_op_contains']='ይይዛል';
$ec_lang['lpn_find_op_equals']='እኩል ነው';
$ec_lang['lpn_find_op_gt']='ይበልጣል';
$ec_lang['lpn_find_op_lt']='ያንሳል';
// A condition that takes no value: it asks whether the asset states this property at all.
$ec_lang['lpn_find_op_empty']='ባዶ';
// {n} is a whole number.
$ec_lang['lpn_find_count']='{n} ተገኝቷል። ወደ እሱ ለመሄድ አንዱን ይምረጡ።';
$ec_lang['lpn_find_shift_hint']='Shift+click ያድርጉ፣ በምርጫው ውስጥ ከሌለ ይጨምራል፣ ቀድሞ በምርጫው ውስጥ ካለ ደግሞ ያስወግዳል።';
$ec_lang['lpn_find_none']='ምንም አልተገኘም።';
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
$ec_lang['lpn_find_op_top']='ከፍተኛ {n}';
$ec_lang['lpn_find_op_bottom']='ዝቅተኛ {n}';
// EPANET's Map Finder calls this "Adjacent Links". Said plainly here: the pipes, pumps and valves
// that meet at the node you found.
$ec_lang['lpn_find_no_value']='የሚፈልጉትን ያስገቡ።';
// Task 540: the disconnected-node report. "Disconnected" is three different faults and each is
// said as a CONDITION on one property, so the report is the Find panel with a different condition
// rather than a second tool. Each op completes the sentence "Junction.Connection ___".
$ec_lang['lpn_find_prop_connection']='ግንኙነት';
$ec_lang['lpn_find_prop_demand_desc']='የፍላጎት ምድብ መግለጫ';
// **ALL FOUR ARE TOM'S OWN WORDS, 2026-08-26**, and so is the ORDER. His frame: *"I see two
// points, sources and this node. And I see either no connection (missing link) or no open
// connection."* Two points x two kinds of break, plus his original local question, is this menu.
// They NEST -- each row is the one above plus one more way to be cut off -- which is what a
// searcher wants: pick how wide to cast. Earlier wordings ("is cut off for any reason", "is
// behind closed links", "reaches no source") presented four mutually exclusive cases he did not
// recognise, and "is behind closed links" never said behind them RELATIVE TO WHAT. Do not restore.
$ec_lang['lpn_find_op_conn_unlinked']='በነጥቡ ላይ ምንም ግንኙነት የለም';
$ec_lang['lpn_find_op_conn_noopen']='በነጥቡ ላይ ክፍት ግንኙነት የለም';
$ec_lang['lpn_find_op_conn_nolinksource']='ወደ ምንጭ የሚወስድ ግንኙነት መንገድ የለም';
$ec_lang['lpn_find_op_conn_noopensource']='ወደ ምንጭ የሚወስድ ክፍት መንገድ የለም';
// A result row prints the NARROWEST condition true of that node beside its id, because "no links"
// says more than "no open path to a source" and both are true of the same node. It prints the
// SAME four keys above with the first letter capitalized in code (findConnLabel()), not a second
// capitalized copy of each (Task 699, Tom 2026-09-30: "do the Find redesign").
// "None" is the good news a report is run for, so it is said out loud rather than left as a blank
// box.
$ec_lang['lpn_find_conn_none']='እያንዳንዱ ነጥብ ተያይዟል።';
$ec_lang['lpn_find_conn_no_fixed']='ይህ መረብ ማጠራቀሚያ ወይም ታንክ የለውም፣ ስለዚህ የሚደረስበት ምንጭ የለም። በነጥቡ ላይ ምንም ግንኙነት የለም እና በነጥቡ ላይ ክፍት ግንኙነት የለም ብቻ ሊፈለጉ ይችላሉ።';
// Task 540: the query written as one line, above the Find button -- and typed into. The controls
// write it and it writes the controls, so it teaches the shape of a search by being operated from
// either end.
$ec_lang['lpn_find_query_tip']='የተሰጠው ፍለጋ እንደ ጽሑፍ ጥያቄ። ጥያቄውን መቀየር ከላይ ያሉትን መቆጣጠሪያዎች ያዘምናል።';
$ec_lang['lpn_find_query_label']='መጠይቅ';
// Tom's own line, 2026-08-26, and "expandable" is his word: it says the grammar will grow.
$ec_lang['lpn_find_query_hint']='ሁኔታዎችን በእና፣ በወይም እና በ() አጣምር';
// The two joining words. They are TRANSLATED, like every other word in the query line -- but the
// English spellings are accepted in every language as well, so a query pasted from a colleague or
// from our documentation still runs.
$ec_lang['lpn_find_q_and']='እና';
$ec_lang['lpn_find_q_or']='ወይም';
// When the typed query says more than three pull-downs can say, the pull-downs LEAVE rather than
// stand there describing a search that is not the one about to run.
$ec_lang['lpn_find_q_aside']='መቆጣጠሪያዎቹ ከታች ያለውን መጠይቅ መግለጽ አይችሉም፣ ስለዚህ ተደብቀዋል።';
$ec_lang['lpn_find_q_restore']='በምትኩ መቆጣጠሪያዎችን ተጠቀም';
$ec_lang['lpn_replace_q_bad']='ይህ መጠይቅ ሊገባ አልቻለም፣ ስለዚህ ምንም ነገር ሊቀየር አይችልም። መጀመሪያ ከላይ ያስተካክሉት።';
// The parse errors. Each says what could not be understood and where, and NONE of them is followed
// by a search: a query that cannot be read searches nothing.
// {n} is a whole number; {w} is the word the reader typed; {list} is a comma-separated list of the
// words that would have worked.
$ec_lang['lpn_find_q_err_pos']='(በ{n}ኛ ገጸ-ባህሪ ላይ)';
$ec_lang['lpn_find_q_err_empty']='መጠይቁ ባዶ ነው፣ ስለዚህ ምንም ነገር አይፈለግም።';
$ec_lang['lpn_find_q_err_scope']='{w} የሚባል ነገር የለም የሚፈለግ። ከእነዚህ ውስጥ አንዱን ይሞክሩ፦ {list}';
$ec_lang['lpn_find_q_err_dot']='በሚፈልጉት ነገርና በንብረቱ መካከል ነጥብ ያድርጉ፣ ለምሳሌ መገናኛ.መለያ';
$ec_lang['lpn_find_q_err_prop']='የ{scope} ንብረት አይደለም፦ {w}። ከእነዚህ ውስጥ አንዱን ይሞክሩ፦ {list}';
$ec_lang['lpn_find_q_err_op']='ለ{prop} የሚሆን ሁኔታ አይደለም፦ {w}። ከእነዚህ ውስጥ አንዱን ይሞክሩ፦ {list}';
$ec_lang['lpn_find_q_err_value']='ይህ ሁኔታ ከእሱ በኋላ ዋጋ ያስፈልገዋል፦ {op}';
$ec_lang['lpn_find_q_err_quote']='በጽሑፍ ዋጋ ዙሪያ ትዕምርተ ጥቅስ ያድርጉ፦ {w} ቁጥር አይደለም።';
$ec_lang['lpn_find_q_err_quote_end']='ይህ በትዕምርተ ጥቅስ የተከበበ ጽሑፍ መዝጊያ ትዕምርተ ጥቅስ የለውም።';
$ec_lang['lpn_find_q_err_close']='ይህ ቅንፍ ( ተከፍቶ በጭራሽ አልተዘጋም።';
$ec_lang['lpn_find_q_err_open']='ይህ ቅንፍ ) ምንም ነገር አይዘጋም።';
$ec_lang['lpn_find_q_err_end']='ከዚህ በኋላ ምንም ነገር አይጠበቅም ነበር። ሁለት ፍለጋዎችን በ{and} ወይም በ{or} ያገናኙ።';
// Replace (Task 389): the same search, plus a write. It sits inside the Find panel, so the heading
// says what the section does to the list above it rather than naming a second tool. "Assets" is the
// word this page already uses for its nodes and pipes.
$ec_lang['lpn_replace_title']='የተገኙትን ለውጥ';
$ec_lang['lpn_replace_prop']='የሚቀየር ንብረት';
$ec_lang['lpn_replace_value']='አዲስ ዋጋ';
$ec_lang['lpn_replace_source']='አዲስ የዋጋ ምንጭ';
$ec_lang['lpn_replace_asked']='ከፍታ የተጠየቀላቸው ነጥቦች ({n})። ውጤቶቹ ሲደርሱ ይታያሉ።';
$ec_lang['lpn_replace_btn']='ለውጥ';
// The count IS the confirmation: a bulk write reaches assets spread over a map the user is not
// looking at, so it is shown, and answered, before anything is written. {n} is a whole number.
$ec_lang['lpn_replace_preview']='አካሎች ({n}) ይቀየሩ?';
$ec_lang['lpn_replace_apply']='ይቀይሩ';
$ec_lang['lpn_replace_done']='የተቀየሩ አካሎች፦ {n}። ይህ በአንድ ደረጃ ሊቀለበስ ይችላል።';
$ec_lang['lpn_replace_none']='ምንም ነገር አይቀየርም ነበር።';
$ec_lang['lpn_replace_no_value']='አዲሱን ዋጋ ያስገቡ።';
$ec_lang['lpn_replace_scope']='ከላይ አንድ ዓይነት አካል ይምረጡ። ተካ ዋጋዎችን በዚያ ዓይነት ላይ ብቻ ይቀይራል።';
// ---- the profile view (ROADMAP Task 409) ------------------------------------------------------
// A drawing of the ground and the hydraulic grade line along one chosen route through the network.
// {u} is a unit name, {n} a count and {len} a length; they are substituted, not concatenated, so a
// language that puts the unit somewhere else can.
$ec_lang['lpn_profile_menu']='መገለጫ';
$ec_lang['lpn_graphs_menu']='ግራፎች';
// **THE SYNONYMS ARE IN dev/plain-sentences.md, THE CHANNEL MEANT FOR THEM.** They
// shipped as `lpn_profile_tip_syn` / `lpn_profile_title_syn` -- ordinary $ec_lang keys with no call
// site, which nothing rendered and which a sprint would have translated into 26 languages for
// nobody to read. Sprint 459's Wave 0 found them; Tom ruled the move on 2026-08-24 ("these _syns
// are really needed. Are they simply keyed wrong? I guess 1. My mistake."), which is the written
// permission a plain sentence requires. Same text, correct channel.
$ec_lang['lpn_profile_title']='በመንገድ ላይ ያለ መገለጫ';
// Task 433 -- the path chooser. The gesture is Google Directions': click the start node, move over
// the map to see the path, click to add a stop, double-click to finish.
$ec_lang['lpn_profile_draw_start']='መንገዱ የሚጀምርበትን ነጥብ ይምረጡ።';
$ec_lang['lpn_profile_draw_more']='መንገዱን ለማየት በካርታው ላይ ያንቀሳቅሱ። ነጥብ ለመጨመር ይምረጡት። ለመጨረስ ሁለቴ ይጫኑ። Esc ይሰርዛል።';
$ec_lang['lpn_profile_draw_blocked']='ከ{a} ወደ {b} ምንም መንገድ የለም። ሌላ ነጥብ ይምረጡ።';
$ec_lang['lpn_profile_tap_start']='መንገዱ የሚጀምርበትን ነጥብ ይምረጡ።';
$ec_lang['lpn_profile_tap_more']='መንገዱን ለማየት ነጥብ ይምረጡ። ለመጨመር ተጭነው ይያዙ። ለመጨረስ ሁለቴ ይንኩ። ለመሰረዝ መገለጫን እንደገና ይጫኑ።';
$ec_lang['lpn_profile_say_idle']='በካርታው ላይ አዲስ መንገድ ለመምረጥ መገለጫን እንደገና ይጫኑ።';
$ec_lang['lpn_profile_none']='እስካሁን ምንም መንገድ የለም። አንዱን በካርታው ላይ ለመምረጥ መገለጫን እንደገና ይጫኑ።';
$ec_lang['lpn_profile_choose']='መነሻ ነጥብና መድረሻ ነጥብ ይምረጡ።';
$ec_lang['lpn_profile_no_path']='እነዚህ ሁለት ነጥቦች በምንም መንገድ አልተገናኙም።';
$ec_lang['lpn_profile_no_solve']='እስካሁን ውጤት የለም፣ ስለዚህ የመሬቱ መስመር ብቻ ተስሏል።';
$ec_lang['lpn_profile_summary']='ነጥቦች፦ {n}፣ ርዝመት፦ {len} {u}';
$ec_lang['lpn_profile_axis_station']='በመንገዱ ላይ ያለ ርቀት ({u})';
$ec_lang['lpn_profile_axis_elev']='ከፍታና ሄድ ({u})';
$ec_lang['lpn_profile_ground']='የመሬት ገጽታ';
$ec_lang['lpn_profile_hgl']='የሃይድሮሊክ ደረጃ መስመር (HGL)';
// ---- Task 509: the two operations the control column took with it ----------------------------
// Task 506 removed the From/To pull-downs and the waypoint chips, and with them the only way to
// change ONE end of a path or take ONE node off it. They come back in an overlay box over the map,
// reached by this button, so the panel stays one line and the map keeps its full width. The four
// keys above (`_from`, `_to`, `_through`, `_clear`) are the box's own labels again.
$ec_lang['lpn_profile_edit']='አርትዕ';
$ec_lang['lpn_profile_edit_tip']='ጠቅላላ መንገዱን እንደገና ሳይስሉ የመንገዱን አንድ ጫፍ ይቀይሩ፣ ወይም አንድ ነጥብ ከእሱ ላይ ያውጡ።';
// **A POINTER/TOUCH PAIR, and the suffix is the VERB each one uses.** `_click` was `_say` until
// Tom read it (2026-08-27: *"What is '_say' supposed to mean? Don't you mean '_click'?"*). He is
// right: its twin is `_tap`, so the only thing the two names can honestly differ by is the word
// inside them, and `_say` named nothing at all.
$ec_lang['lpn_profile_edit_click']='በመንገዱ ላይ ያለውን ማንኛውንም ነጥብ ለማንቀሳቀስ ይጎትቱት። ያከሉትን ነጥብ ለማስወገድ ይምረጡት።';
$ec_lang['lpn_profile_edit_tap']='በመንገዱ ላይ ያለውን ማንኛውንም ነጥብ ለማንቀሳቀስ ይጎትቱት። ያከሉትን ነጥብ ለማስወገድ ይምረጡት።';
$ec_lang['lpn_profile_edit_nowhere']='በመንገዱ ላይ ያለ ነጥብ መገናኛ መሆን አለበት። መንገዱ አልተለወጠም።';
// ---- Task 510: paths kept in the project, by name ---------------------------------------------
// A client report carries the same three or four profiles every time, so a path is worth keeping.
// {n} is a count, {name} a name the user typed and {ids} a list of node names; all substituted.
$ec_lang['lpn_profile_saved']='የተቀመጡ መንገዶች';
$ec_lang['lpn_profile_new']='አዲስ የተቀመጠ መንገድ…';
$ec_lang['lpn_profile_new_name']='መንገድ {n}';
$ec_lang['lpn_profile_rename']='የመንገድ ስም ቀይር…';
$ec_lang['lpn_profile_delete']='መንገድ አጥፋ';
$ec_lang['lpn_profile_open']='የEPANET መገለጫ ፋይል ክፈት…';
$ec_lang['lpn_profile_file_done']='መገለጫው ከፋይሉ ተነበበ፦ ከ{total} ነጥቦች {used} በዚህ መረብ ውስጥ ተገኝተዋል።';
$ec_lang['lpn_profile_file_missing']='በፋይሉ ውስጥ ተጠቅሰዋል ግን በዚህ መረብ ውስጥ የሉም፦ {ids}።';
$ec_lang['lpn_profile_file_short']='ፋይሉ በዚህ መረብ ውስጥ ከሁለት ያነሱ ነጥቦችን ይጠቅሳል፣ ስለዚህ የሚሳል መገለጫ የለም።';
$ec_lang['lpn_profile_prompt_name']='ለዚህ መንገድ ስም';
$ec_lang['lpn_profile_delete_confirm']='{name} የተባለውን የተቀመጠ መንገድ ያጥፉ? ራሱ ስዕሉ አይለወጥም።';
$ec_lang['lpn_profile_none_saved']='እስካሁን የተቀመጠ መንገድ የለም';
$ec_lang['lpn_profile_missing']='{name} የተባለው የተቀመጠ መንገድ በዚህ ፕሮጀክት ውስጥ የሌሉ ነጥቦችን ይጠቀማል፦ {ids}';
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
$ec_lang['lpn_ts_menu']='የጊዜ ተከታታይ';
$ec_lang['lpn_ts_tip']='በተራዘመ ጊዜ ማስመሰያ ላይ የአንድ ወይም የብዙ አካሎች ውጤቶችን ግራፍ አድርግ።';
$ec_lang['lpn_ts_title']='ዋጋዎች በጊዜ';
$ec_lang['lpn_ts_group_nodes']='ነጥቦች';
$ec_lang['lpn_ts_group_links']='ግንኙነቶች';
$ec_lang['lpn_pgraph_none']='ይህ አካል በአሁኑ ስራ ውስጥ ውጤት የለውም።';
// The Properties graph's own selector entry for a source share (Tom, 2026-09-30: "In selector, use
// 'Source share from {trace node}'"). Distinct from the shared lpn_result_source_share, which still
// labels the bare quantity everywhere else -- the Tables column, Find's property list, the Labels
// popover and the colour legend -- where naming the trace node in every heading would be clutter.
$ec_lang['lpn_pgraph_source_share_from']='ከ{node} የምንጭ ድርሻ';
$ec_lang['lpn_result_pump_head_tip']='ፓምፑ ከመምጠጫ እስከ መልቀቂያ የሚጨምረው ሄድ፣ እንደ አዎንታዊ ቁጥር ይታያል። ፈታቹና የEPANET ፋይሎች እንደ አሉታዊ የሄድ ኪሳራ ይይዙታል።';
// The Full report puts every node and link in one table, where a node's Head column already sits, so a
// pump's column there says whose head it is. Elsewhere the pump's own row or tab says so, and lpn_result_pump_head is enough.
$ec_lang['lpn_report_pump_head']='የፓምፕ ሄድ';
$ec_lang['lpn_ts_add']='የተመረጠውን ጨምር';
// Said out loud rather than ignored: a button that does nothing cannot be told from a broken one.
$ec_lang['lpn_ts_add_none']='የሚታከል ምንም አልተገኘም።';
$ec_lang['lpn_ts_clear']='ሁሉንም አስወግድ';
$ec_lang['lpn_ts_chip_tip']='{id}ን ከግራፉ አስወግድ';
$ec_lang['lpn_ts_none']='ገና የሚሳል ምንም ነገር የለም። በካርታው ላይ አካሎችን ይምረጡና የተመረጠውን ጨምርን ጠቅ ያድርጉ።';
// The run belongs to EPANET alone, so this is also what a page whose engine is unreachable lands
// on; the status bar says why in that case, and lpn_time_no_period covers the project that has set
// no run time at all.
$ec_lang['lpn_ts_no_frames']='ገና የተራዘመ ጊዜ ውጤቶች የሉም። ማስመሰያውን ለማስኬድ ስላ ይጫኑ።';
$ec_lang['lpn_ts_summary']='አካሎች፦ {n}፣ የሪፖርት ጊዜዎች፦ {steps}';
$ec_lang['lpn_ts_axis_time']='ያለፈ ጊዜ';
// EPANET's Frequency Plot (Task 600): one value over every junction or every pipe, at the time the
// map shows, against the percent of them less than it. "Percent less than" is EPANET's own axis
// title. {n} and {total} are counts, {time} an elapsed time; all substituted, never concatenated.
// The Junctions/Pipes choice reuses lpn_pane_tab_junctions and lpn_pane_tab_pipes.
$ec_lang['lpn_freq_menu']='ድግግሞሽ';
$ec_lang['lpn_freq_tip']='የንብረት ድግግሞሽ ስርጭት';
$ec_lang['lpn_freq_title']='የዋጋዎች ስርጭት';
$ec_lang['lpn_freq_none']='ለዚህ ዋጋ ገና ውጤት የለም፣ ስለዚህ የሚሳል ነገር የለም።';
$ec_lang['lpn_freq_summary']='የተሳሉት፦ {n} ከ{total}';
$ec_lang['lpn_freq_summary_time']='የተሳሉት፦ {n} ከ{total}፣ በ{time}';
$ec_lang['lpn_freq_axis_percent']='ከዚህ ያነሰ መቶኛ';
// EPANET's Contour Plot (Task 600), drawn as a layer under the map rather than in a window of its
// own, from the pipes outward. {n} and {p} are counts, {k} and {i} numbers, {u} a unit symbol, {m} a
// distance in metres; all substituted. lpn_contour_buffer_unit follows the Buffer number box.
// lpn_contour_consent_1..4 are the terrain question's four paragraphs, reworded for what the contour
// plot sends: tile numbers for the network's area, not each node's latitude and longitude.
$ec_lang['lpn_contour_menu']='ኮንቱር';
$ec_lang['lpn_contour_tip']='በካርታው ላይ የኮንቱር ሥዕል ያሳያል፦ የነጥቦቹ ቀለሞች በቧንቧዎቹ ላይና በአጠገባቸው ተሰራጭተው፣ ምልክት ከተደረገባቸው የኮንቱር መስመሮች ጋር። ለማስተካከል ወይም ለማጥፋት ሳጥን ይከፍታል።';
$ec_lang['lpn_contour_plot']='የኮንቱር ሥዕል';
$ec_lang['lpn_contour_show']='ሥዕሉን አሳይ';
$ec_lang['lpn_contour_fill']='መሙያ';
$ec_lang['lpn_contour_fill_tip']='ለስላሳ ቀለሞቹን ከአንዱ ክልል ወደ ሌላው ያዋህዳል። ባንዶች እያንዳንዱን የቀለም መመሪያ ክልል በአንድ ቀለም ይሞላል።';
$ec_lang['lpn_contour_fill_smooth']='ለስላሳ';
$ec_lang['lpn_contour_fill_bands']='ባንዶች';
$ec_lang['lpn_contour_opacity']='የመሙያ ግልጽነት';
$ec_lang['lpn_contour_lines']='የኮንቱር መስመሮችን አሳይ';
$ec_lang['lpn_contour_interval']='ክፍተት';
$ec_lang['lpn_contour_buffer']='ድንበር (× መካከለኛ የቧንቧ ርዝመት)';
$ec_lang['lpn_contour_buffer_unit']='× የቧንቧ አማካይ ርዝመት';
$ec_lang['lpn_contour_buffer_tip']='ቀለሙ ከእያንዳንዱ ቧንቧ ምን ያህል እንደሚደርስ፣ እንደ የቧንቧ አማካይ ርዝመት ብዜት። በውጪው ክፍል ላይ ይደበዝዛል።';
$ec_lang['lpn_contour_few']='ለኮንቱር በጣም ጥቂት ነጥቦች አሉ።';
$ec_lang['lpn_contour_support']='የኮንቱር ሥዕል፦ {n} ነጥቦች፣ በ{p} ቧንቧዎች ላይና ከጎናቸው እስከ የቧንቧ አማካይ ርዝመት {k} ጊዜ ድረስ ተጠጋግተው ተሰልተዋል። በፓምፖች፣ በቫልቮችና በተዘጉ አገናኞች ላይ ቀለም የለም።';
$ec_lang['lpn_contour_support_lines']='የኮንቱር መስመሮች በየ{i} {u}።';
$ec_lang['lpn_contour_too_many']='በዚህ ክፍተት ብዙ የኮንቱር መስመሮች አሉ፤ ለመሳል ክፍተቱን ያስፉት።';
$ec_lang['lpn_contour_dem']='በነጥቦች መካከል ያለው መሬት ከ Mapbox DEM';
$ec_lang['lpn_contour_dem_tip']='በነጥቦች መካከል፣ ግፊቱ የተጠጋጋው ሄድ ሲቀነስ ከ Mapbox DEM የተገኘው የመሬት ከፍታ ይሆናል፣ ስለዚህ መረቡ ምንም ነጥብ በሌለበት ኮረብታ ላይ ከዝቅተኛው የነጥብ ግፊት በታች ሊወርድ ይችላል። መሬቱን እንደ ኮንቱር ካርታ ይቁጠሩት፣ እንደ የመሬት ቅኝት አይደለም።';
$ec_lang['lpn_contour_support_dem']='በነጥቦች መካከል፣ ግፊቱ የተጠጋጋው ሄድ ሲቀነስ ከ Mapbox DEM የተገኘው የመሬት ከፍታ ነው፣ በየ{m} ሜትር ገደማ ናሙና ተወስዷል።';
$ec_lang['lpn_contour_dem_failed']='መሬቱ ከ Mapbox DEM ሊነበብ አልቻለም፣ ስለዚህ ግፊቱ በነጥቦች መካከል ብቻ ተጠጋጋ።';
$ec_lang['lpn_contour_consent_1']='ግፊቱን በመሬቱ ላይ መሳል መረብዎ የሚሸፍነውን አካባቢ፣ እንደ Mapbox የካርታ ንጣፍ ቁጥሮች፣ ወደ api.mapbox.com ይልካል፣ እዚያ ያለውን የመሬት ከፍታ ለማንበብ።';
$ec_lang['lpn_contour_consent_2']='ይህ ከፕሮጀክትዎ በስተጀርባ ካሉት የካርታ ሥዕሎች የተለየ ጥያቄ ነው። ሥዕሎቹ የሚያሳዩት የት እየተመለከቱ እንዳሉ ብቻ ነው። እነዚህ ንጣፎች መረብዎ የት እንዳለ ይናገራሉ። Mapbox እነዚያን የንጣፍ ቁጥሮችና የእርስዎን IP አድራሻ ይቀበላል። ሌላ ምንም አንልክም፦ ስም የለም፣ ቧንቧዎች የሉም፣ ፕሮጀክት የለም። ምንም መዝገብ አንይዝም፣ ለዚህ ጥያቄ የሰጡት መልስ ብቻ ነው በዚህ መሣሪያ ላይ የሚቀመጠው።';
$ec_lang['lpn_contour_consent_3']='የመረብዎን አካባቢ የንጣፍ ቁጥሮች ወደ Mapbox እንድንልክ ይፈቅዳሉ?';
$ec_lang['lpn_contour_consent_4']='አይ ካሉ፣ በዚህ ገጽ ላይ ያለው ሁሉ ነገር አሁን እንደሚሠራው በትክክል መሥራቱን ይቀጥላል፣ የኮንቱር ሥዕሉም በነጥቦች መካከል ብቻ ይሳላል። አዎ ያሉትን እናስታውሰዋለን፣ ደግመን እንዳንጠይቅ። አይ የሚለው ጨርሶ አይቀመጥም።';
// EPANET's System Flow plot (Task 600). "System flow" is its Graph Selection name, "System flow
// balance" its window title, "Produced" and "Consumed" its series. The definition is its own code
// (Fgraph.pas GetSysFlow): junction and reservoir demands only, split by sign; tanks in neither.
// The axis reuses lpn_result_flow and lpn_ts_axis_time.
$ec_lang['lpn_sysflow_menu']='የፍሰት ሚዛን';
$ec_lang['lpn_sysflow_tip']='በተራዘመ ጊዜ ማስመሰያው ጊዜ ሁሉ የተመረተውንና የተበላውን ጠቅላላ ፍሰት ከጊዜ ጋር በግራፍ ያሳያል። ታንኮች በሁለቱም ድምር ውስጥ የሉም፣ ስለዚህ ሁለቱ መስመሮች በሚለያዩበት ታንኮች እየሞሉ ወይም እየተፉ ናቸው።';
$ec_lang['lpn_sysflow_title']='የፍሰት ሚዛን';
$ec_lang['lpn_sysflow_produced']='የተመረተ';
$ec_lang['lpn_sysflow_produced_tip']='ከማጠራቀሚያዎችና ከአሉታዊ ፍላጎቶች ወደ መረቡ የሚገባ ጠቅላላ ፍሰት።';
$ec_lang['lpn_sysflow_consumed']='የተበላ';
$ec_lang['lpn_sysflow_consumed_tip']='የእያንዳንዱ አዎንታዊ ፍላጎት ድምር፦ በመገናኛዎች ከመረቡ የሚወሰድ ውሃ፣ እና ወደ ማጠራቀሚያ የሚገባ ማንኛውም ፍሰት።';
$ec_lang['lpn_view_units']='መለኪያ ክፍሎች';
// Offered only when more than one file has unsaved changes, which is the only time it beats Save.
$ec_lang['lpn_file_saveall']='ሁሉንም አስቀምጥ';
// {n} is a whole number. Assigned at creation as a real, renameable name -- and it is the LOWEST
// number not currently in use, so closing Project 2 makes the next new project Project 2 again. A
// counter that only ever went up would reach "Project 47" in an afternoon and read as a fault.
$ec_lang['lpn_project_numbered']='ፕሮጀክት{n}';
$ec_lang['lpn_project_copy_suffix']='(ግልባጭ)';
$ec_lang['lpn_project_rename']='ዳግም ሰይም';
// The File menu. "New" is the same act as the + tab, deliberately: one function, two doors.
$ec_lang['lpn_file_new']='አዲስ ፕሮጀክት…';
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
$ec_lang['lpn_new_coordsys']='የመጋጠሚያ ስርዓት';
$ec_lang['lpn_new_coordsys_tip']='የመረብዎን የመጋጠሚያ ስርዓት ይምረጡ። ይህን ምርጫ ለመቀየር ብቸኛው መንገድ ወደ አዲስ ፕሮጀክት «ፋይል፣ እንደ… ቀይር» ነው፣ ያ ልወጣም ግምታዊ ነው።';
// **DELETED 2026-09-25: lpn_new_coordsys_geo / lpn_new_coordsys_geo_tip.** Don't expose the word
// "projection" (dev/session-handoff.md RULINGS); once reworded, both were the identical string
// lpn_convas_epsg / lpn_convas_epsg_tip already carries, so the radio reuses those keys rather than
// keeping a second copy that could drift from Convert as's own wording of the same thing.
$ec_lang['lpn_new_coordsys_local']='አካባቢያዊ፣ ንድፋዊ ወይም ብጁ';
$ec_lang['lpn_new_coordsys_local_tip']='ጂዮ-ማጣቀሻ የለውም። የራስዎን የበስተጀርባ ምስል ያያይዙ ወይም ምንም አያያይዙ።';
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
$ec_lang['lpn_crs_view']='በካርታ እይታ ማጣሪያ';
$ec_lang['lpn_crs_view_tip']='ካርታው የሚመለከተውን ቦታ የሚሸፍኑትን የመጋጠሚያ ስርዓቶች ብቻ አቅርብ። ሙሉውን ዝርዝር ለማንበብ ያጽዱት።';
$ec_lang['lpn_crs_place']='የቦታ ስም ፍለጋ';
$ec_lang['lpn_crs_place_tip']='ፍለጋዎች ወደ OpenStreetMap የቦታ ስም አገልግሎት ይላካሉ፣ ለመጀመሪያ ጊዜም ፈቃድ ይጠየቃል። አዲስ ጂኦግራፊያዊ ፕሮጀክትም እዚህ በተገኘው ቦታ ይጀምራል።';
$ec_lang['lpn_crs_search']='ፈልግ';
$ec_lang['lpn_crs_name']='የመጋጠሚያ ስርዓት ስም ማጣሪያ';
$ec_lang['lpn_crs_name_tip']='ዝርዝሩን የሚያጣራ ጽሑፍ፦ ስሙ ወይም EPSG ኮዱ የያዘው የመጋጠሚያ ስርዓቶች ብቻ ይታያሉ።';
$ec_lang['lpn_crs_list_tip']='ከላይ ያሉትን ማጣሪያዎች የሚያልፉ የመጋጠሚያ ስርዓቶች። አንዱን ይምረጡ፣ ከዚያም እሺ ይጫኑ።';
// Said rather than left blank: a filter that is on and filtering nothing looks broken.
$ec_lang['lpn_crs_noview']='እስካሁን ምንም ቦታ አልተፈለገም፣ ስለዚህ ሙሉው ዝርዝር ቀርቧል። ከላይ ቦታ ይፈልጉ ወይም ካርታውን ያጥቡት (ዙም ያድርጉ) ዝርዝሩን ለማጥበብ።';
$ec_lang['lpn_crs_count']='ከ{total} የመጋጠሚያ ስርዓቶች {n} ተዘርዝረዋል።';
// The same count when the list is filtered by the whole network's extent (File, Convert as, Tom
// 2026-09-26: "should automatically filter EPSG CRSes for the displayed area or network extents"),
// so the reader knows why the list is short. The Filter by map view box above still shows them all.
$ec_lang['lpn_crs_count_network']='ከ{total} የመጋጠሚያ ስርዓቶች {n} ይህን መረብ ይሸፍናሉ።';
// Shown beside a coordinate system in the chooser, and beside the chosen one in the New project box,
// when this page has no transform for it. Short on purpose: it sits at the end of a register name
// that can already run to 50 characters.
$ec_lang['lpn_crs_unplaceable_mark']='(ካርታ የለም)';
// Shown beside WGS 84 (EPSG:4326) in the chooser only (Task 775), never on the status strip.
$ec_lang['lpn_crs_suggested_mark']='(የተጠቆመ)';
// The same fact in a sentence: when such a project is created, and when Go to or place name search
// is used on one. File, Convert as says it in its own words (lpn_convas_no_transform).
$ec_lang['lpn_crs_unplaceable']='{crs} ጥቅም ላይ ሊውል የሚችል የፕሮጀክሽን መረጃ ከሌላቸው ከተዘረዘሩት ጥቂት የመጋጠሚያ ስርዓቶች አንዱ ነው። ይህ ማለት የዓለም ካርታ፣ የቦታ ስም ፍለጋና የDEM ከፍታዎች አይሠሩም ማለት ነው። መጋጠሚያዎችዎ አይነኩም።';
// What the status strip says when a project has no projection at all. The local grid is a plane the
// user declared the meaning of, and it sits nowhere on the Earth.
// **AND WHAT IT SAYS WHEN THE WORLD MAP IS ATTACHED BUT NAMES NO COORDINATE SYSTEM** (Tom,
// 2026-09-17). The custom georeference wizard defines a coordinate system of its own -- an anchor
// point, a scale and a turn -- and no register has a name or a number for it, so the strip says
// that it has one and that it is nobody's. Lower case: it is not a proper name.
$ec_lang['lpn_crs_unnamed']='ያልተሰየመ';
$ec_lang['lpn_crs_none']='ጂዮ-ማጣቀሻ የሌለው';
// **THE ONE PLACE THIS PAGE NAMES A lat/lon PROJECT'S COORDINATE SYSTEM** (R-218/2026-09-25: Tom
// asked for WGS 84 (EPSG:4326) as an ordinary catalogue entry, so this now reads that entry
// (`crsDisplayName()` in js/looped-network.js) instead of carrying its own wording -- the register's
// own name for 4326 already says what R-218 needed said, and a second string that could drift from
// the catalogue's is one this page no longer needs.
// Edited by TGH 2026-09-07
// Task 584: the page-wide rule stated where it is decided. A new project gets the hard-coded
// defaults; a preference is a template FILE rather than an invisible saved setting.
// Edited by TGH 2026-09-07
$ec_lang['lpn_new_units_tip']='መለኪያ ክፍሎችና ሌሎች ቅንብሮች ከእያንዳንዱ ፕሮጀክት ጋር ይቀመጣሉ፣ ስለዚህ ይህ ምርጫ ለዚህ ፕሮጀክት ብቻ ይተገበራል እና እንደ አሳሽ ቅንብር አይቀመጥም። ምርጫዎችን እንደገና ለመጠቀም፣ ባዶ ፕሮጀክት እንደ አብነት ያስቀምጡ እና እያንዳንዱን አዲስ ፕሮጀክት ከእሱ ይጀምሩ።';
// A worked example rather than an instruction, in the placeholder where an instruction would be
// read as the answer. Petaluma is the example js/lpn-search.js already uses.
$ec_lang['lpn_new_place_hint']='ፔታሉማ፣ ካሊፎርኒያ';
// The button that does the thing. "Create", not "OK": a dialog's OK says nothing about what is
// about to happen, and this one makes a project.
$ec_lang['lpn_new_create']='ፍጠር';
$ec_lang['lpn_file_open']='ክፈት…';
$ec_lang['lpn_file_save']='አስቀምጥ';
$ec_lang['lpn_file_saveas']='እንደ አስቀምጥ…';
$ec_lang['lpn_file_revert']='እንደነበር መልስ';
// Recent files (Task 258). "Files", not "projects": a project you closed was discarded, but the file
// it was saved to is still on the disk, and that is what this list reopens.
$ec_lang['lpn_file_recent']='የቅርብ ጊዜ ፋይሎች';
// Edited by TGH 2026-09-07
$ec_lang['lpn_recent_denied']='ያንን ፋይል ለመክፈት ፈቃድ ስላልተሰጠ አልተከፈተም።';
$ec_lang['lpn_recent_gone']='{file}ን መክፈት አልተቻለም። ተንቀሳቅሶ፣ ስሙ ተቀይሮ ወይም ተሰርዞ ሊሆን ስለሚችል ከቅርብ ጊዜ ዝርዝሩ ተነስቷል።';
// The tab strip. These are titles on small controls, so each has to stand alone with no sentence
// around it.
$ec_lang['lpn_tab_new']='አዲስ ፕሮጀክት';
$ec_lang['lpn_tab_all']='ሁሉም ፕሮጀክቶች';
$ec_lang['lpn_tab_menu']='የፕሮጀክት ዝርዝር';
$ec_lang['lpn_tab_duplicate']='ግልባጭ አድርግ';
$ec_lang['lpn_tab_move_left']='ወደ ግራ አንቀሳቅስ';
$ec_lang['lpn_tab_move_right']='ወደ ቀኝ አንቀሳቅስ';
$ec_lang['lpn_tab_unsaved']='ወደ ፋይል አልተቀመጠም';
$ec_lang['lpn_import_bad_file']='ያ ፋይል ከዚህ ገጽ እንደተቀመጠ ፕሮጀክት ሊነበብ አልቻለም።';
$ec_lang['lpn_import_no_room']='ይህን ፕሮጀክት ለመጨመር በቂ የአሳሽ ማከማቻ የለም። የማያስፈልግዎትን ፕሮጀክት ሰርዘው እንደገና ይሞክሩ።';
// ---- EPANET .inp import (ROADMAP Task 196) ----
// The import REPORTS every difference between the file and what this page can hold, so each
// lpn_inp_drop_* key is one whole sentence naming one thing that changed and why. They are joined
// to a list of asset IDs at render time and to nothing else -- no key here is a fragment of
// another sentence, and none may become one.
// {file} is a file name; {nodes}, {links} and {units} are numbers and a unit name. Word order is
// the translator's to choose.
$ec_lang['lpn_dialog_ok']='እሺ';
// **TASK 718** (Tom, 2026-09-25: *"We have three import items. It's probably time for an Import
// sub-menu."*). The three rows -- surveyed points, an EPANET file, and libraries -- now open as a
// fly-out off one row, the same submenu idiom Help > Toolbar already uses. Each row keeps its
// own existing key and tip; only this one row is new.
$ec_lang['lpn_file_import_menu']='አስገባ…';
$ec_lang['lpn_file_import_inp']='የEPANET ፋይል…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_import_inp_tip']='ከEPANET ፋይል አዲስ ፕሮጀክት ይፍጠሩ፣ ወይም ፕሮጀክት ሲከፈት ከፋይሉ ያዘምኑት። ፋይሉ የ.inp ወደ ውጭ መላኪያ ቅርጸት (ተመራጭ) ወይም የ.net ቤተኛ ቅርጸት (የመጨረሻ አማራጭ) ነው። የEPANET-MSX ሞዴልንም ለመክፈት፣ የ.msx ፋይሉን በተመሳሳይ ጊዜ ይምረጡ።';
// The other direction (Task 281). A DOWNLOAD, so the word is Export rather than Save: this page
// keeps no handle on an `.inp` and never writes back to one.
// File > Export is a submenu (Tom, 2026-10-06), so its rows drop the verb the heading carries. The
// two keys above are what the rows were called before it.
$ec_lang['lpn_file_export_menu']='ላክ…';
$ec_lang['lpn_file_export_item_inp']='የEPANET ፋይል…';
$ec_lang['lpn_file_export_item_geojson']='የGeoJSON ፋይል…';
$ec_lang['lpn_file_export_item_ods']='የODS ፋይል…';
$ec_lang['lpn_file_export_item_xlsx']='የXLSX ፋይል…';
$ec_lang['lpn_file_export_item_csv']='የCSV ፋይል…';
$ec_lang['lpn_file_export_tables_tip']='ሠንጠረዦቹን የሠንጠረዦች ፓነል እንደሚያሳያቸው በአንድ የስራ መጽሐፍ ውስጥ ያውርዱ፣ ለእያንዳንዱ ሠንጠረዥ (እና ለሚመርጡት እያንዳንዱ ሁኔታ) አንድ ሉህ፣ እንዲሁም ግቤቶች ላሉት ለእያንዳንዱ ቤተመዛግብት አንድ ሉህ፦ ስርዓቶች፣ ኩርባዎች፣ የቧንቧ ዓይነቶች፣ ማገናኛዎች፣ መቆጣጠሪያዎችና ህጎች። ውጤቶች የሚካተቱት ለመጨረሻ ጊዜ ለተሰላው ሁኔታ ብቻ ነው።';
$ec_lang['lpn_file_export_csv_tip']='ሠንጠረዥን የሠንጠረዦች ፓነል እንደሚያሳየው ያውርዱ። አንድ ሠንጠረዥ ያለ ቤተመዛግብት እንደ አንድ CSV ፋይል ይመጣል። ብዙ ሠንጠረዦች ወይም ሁኔታዎች ግቤቶች ላሉት ለእያንዳንዱ ቤተመዛግብት አንድ ፋይል ያለው እንደ አንድ የCSV ፋይሎች zip ፋይል ይመጣሉ። ውጤቶች የሚካተቱት ለመጨረሻ ጊዜ ለተሰላው ሁኔታ ብቻ ነው።';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_export_inp_tip']='ይህን መረብ እንደ EPANET .inp ፋይል ያውርዱ (የሚመለከት ከሆነ ከምስሉ ጋር በዚፕ ፋይል ውስጥ)። የ.inp ቅርጸት መያዝ የማይችለው ማንኛውም ነገር በኋላ ይዘረዘራል።';
$ec_lang['lpn_status_inp_exported']='{file} ተልኳል።';
$ec_lang['lpn_status_inp_exported_picture']='{zip} ተልኳል፣ እሱም የEPANET ፋይል {file}፣ የበስተጀርባ ምስሉ {picture}፣ እና የወርልድ ፋይል {world} ይዟል። ሦስቱንም ወደ አንድ አቃፊ ያውጡ፣ ከዚያም እዚያ ያለውን .inp በEPANET ይክፈቱ፤ ምስሉ አብሮ ይመጣል።';
$ec_lang['lpn_status_inp_exported_no_picture']='{file} ተልኳል። የበስተጀርባ ምስሉ ሊቀመጥ አልቻለም፣ ስለዚህ .inp ምንም አይሰይምም፤ በEPANET ውስጥ በእይታ፣ Backdrop፣ Load ያክሉት።';
// {n} is a whole number. Said plainly rather than hidden: a file that quietly loses a pump curve is
// the failure this whole feature exists to prevent.
$ec_lang['lpn_inp_export_flat_customers_inactive']='ከእነዚህ ደንበኞች {n} በዚህ ሁኔታ ውስጥ ንቁ ላልሆነ መገናኛ ተመድበዋል፣ ስለዚህ ፍላጎታቸው በፋይሉ ውስጥ የለም።';
$ec_lang['lpn_inp_export_flat_inactive_controls']='እነዚህ መቆጣጠሪያዎችና ህጎች በዚህ ሁኔታ ውስጥ ንቁ ያልሆነ አካልን ያመለክታሉ፣ ስለዚህ በፋይሉ ውስጥ የሉም፦ {ids}';
$ec_lang['lpn_inp_export_differences']='የ.inp ቅርጸት ሊይዛቸው የማይችላቸው {n} ነገሮች።';
$ec_lang['lpn_inp_export_difference_one']='የ.inp ቅርጸት ሊይዘው የማይችለው አንድ ነገር።';
$ec_lang['lpn_inp_export_refused']='ይህ ፕሮጀክት እንደ EPANET ፋይል ሊጻፍ አይችልም፦ {detail}';
// Task 772: File > Export DXF file. The model's data for AutoCAD and other CAD programs.
$ec_lang['lpn_file_export_item_dxf']='የDXF ፋይል…';
$ec_lang['lpn_file_export_dxf_tip']='ይህን መረብ ለAutoCAD እና ለሌሎች የCAD ፕሮግራሞች አውርድ። ነጥቦች እንደ ምልክት ብሎኮች ይጻፋሉ፤ ቧንቧዎች፣ ፓምፖች እና ቫልቮች እንደ ፖሊላይኖች ይጻፋሉ፤ እያንዳንዱ አካል መለያውንና የንብረት ዋጋዎቹን በፕሮጀክቱ መለኪያ ክፍሎች እንደ ብሎክ ባህሪያት ይይዛል።';
$ec_lang['lpn_dxf_export_no_utm']='የDXF ፋይሉ አልተጻፈም፦ ይህ መረብ UTM ከሚሸፍናቸው ኬክሮሶች (ከ80° ደቡብ እስከ 84° ሰሜን) ውጭ ነው፣ ሥዕልም ለመሳል ጠፍጣፋ ፍርግርግ ያስፈልገዋል።';
$ec_lang['lpn_dxf_export_refused']='የDXF ፋይሉ አልተጻፈም፦ የሚያስፈልገው የመጋጠሚያ ልወጣ አልተጫነም። ግንኙነቱን ይፈትሹና እንደገና ይሞክሩ።';
$ec_lang['lpn_dxf_export_failed']='የDXF ፋይሉ አልተጻፈም፦ በዚህ ገጽ ውስጥ ያለ ስህተት አቆመው ({error})።';
// The read-me written into the file as a block of attributes, on a layer that does not plot; the
// file writes it in capital letters. Each says what
// the coordinates are and claims no coordinate system the file does not have. {unit} is a length
// unit as written in English (ft, m), not translated; {crs} is a coordinate system name with its EPSG code.
$ec_lang['lpn_dxf_note_grid']='መጋጠሚያዎች፦ የዚህ ፕሮጀክት X እና Y፣ በ{unit}። ምንም የመጋጠሚያ ስርዓት አልተገለጸም።';
$ec_lang['lpn_dxf_note_crs']='መጋጠሚያዎች፦ {crs}፣ ይህ ፕሮጀክት እንደሚገልጻቸው በትክክል።';
$ec_lang['lpn_dxf_note_geo']='መጋጠሚያዎች፦ {crs}፣ በሜትር እንጂ በኬክሮስና ኬንትሮስ አይደለም። የፕሮጀክቱ ኬክሮሶችና ኬንትሮሶች ወደዚያ ፍርግርግ ተቀይረዋል።';
$ec_lang['lpn_dxf_exported_geo']='{file} ተልኳል። መጋጠሚያዎቹ {crs} ናቸው፣ በሜትር እንጂ በኬክሮስና ኬንትሮስ አይደሉም።';
// {prefix} is the layer-name prefix, C-WATR-MODL-; {example} is a whole layer name such as
// C-WATR-MODL-NODE-BASE.
$ec_lang['lpn_dxf_note_blocks']='ንብርብሮች ሲሰየሙ {prefix}፣ የአካሉ ኮድ፣ ሰረዝ እና አማራጩ ናቸው፣ እንደ {example}። እያንዳንዱ አካል በመጠን 1 የገባ ብሎክ ነው፣ ባህሪያቱ 1 አሃድ ከፍታ አላቸው፤ የጽሑፉን ቁመት ለማዘጋጀት ብሎኮቹን ያመጣጥኑ። እያንዳንዱ ባህሪ ይታያል፤ የአንድ አካል ባህሪያት ከምልክቱ አጠገብ በአንድ አምድ ውስጥ ተደርድረዋል።';
// {n} is a whole number; {max} is 2049. Each shortened value ends in three periods (...).
$ec_lang['lpn_dxf_note_shortened']='DXF ፋይል ከሚፈቅደው ({max} ቁምፊዎች) የሚረዝሙ ዋጋዎች፦ {n}። እያንዳንዳቸው አጥረው በሦስት ነጥቦች ያበቃሉ።';
// {n} is a whole number; {tag} is an attribute tag in capitals, BASE_DEMAND in English.
$ec_lang['lpn_dxf_note_categories']='ከአንድ በላይ የፍላጎት ምድብ ያላቸው መገናኛዎች፦ {n}። የ{tag} ባህሪያቸው የሁሉንም ምድቦች የመሠረት ፍላጎቶች ድምር ይይዛል።';
// GeoJSON export (Task 728). The command is worded like Export EPANET file. Positions in a GeoJSON
// file are always longitude and latitude (RFC 7946), so a project with no place on the Earth is
// refused and told how to get one, never written with an invented coordinate system.
$ec_lang['lpn_file_export_geojson_tip']='ይህን መረብ ለQGIS፣ ለArcGIS Pro እና ለሌሎች የጂአይኤስ ፕሮግራሞች እንደ GeoJSON ፋይል ያውርዱት። መገናኛዎች፣ ታንኮችና ማጠራቀሚያዎች ነጥቦች ናቸው፣ ቧንቧዎች፣ ፓምፖችና ቫልቮች ደግሞ መታጠፊያዎቻቸውን የሚከተሉ መስመሮች ናቸው። ቦታዎች በኬንትሮስና በኬክሮስ ናቸው። ውጤቶች የሚካተቱት መረቡ ሲፈታ ብቻ ነው።';
// Workspace export and import (Tom, 2026-10-07). {file}, {n}, {r}, {u} and {version} are filled in by the page.
$ec_lang['lpn_file_export_item_workspace']='የሥራ ቦታ…';
$ec_lang['lpn_file_export_workspace_tip']='የዚህን ገጽ አቀማመጥ የያዘ ትንሽ ፋይል ያውርዱ፦ ፓነሎች፣ የሠንጠረዥ አምዶችና ሳጥኖች የት እንዳሉ፣ መጠኖቻቸው፣ እና የትኞቹ ክፍት፣ የተተከሉ ወይም የተደበቁ እንደሆኑ፣ እንዲሁም የዚህ ገጽ የማሳያ አማራጮች፣ ለምሳሌ የትኞቹ የእገዛ አረፋዎችና የማንዣበቢያ ካርድ እንደሚታዩ። ፕሮጀክቶችዎ፣ የፕሮጀክት ቅንብሮችዎ እና ኩኪዎችዎ (ቋንቋ፣ ፈቃድ፣ መለኪያ ክፍሎች) በውስጡ የሉም። በሌላ ማያ ገጽ ወይም አሳሽ በፋይል፣ አስገባ፣ የስራ ቦታ ይጫኑት።';
$ec_lang['lpn_file_import_workspace']='የሥራ ቦታ…';
$ec_lang['lpn_file_import_workspace_tip']='በፋይል፣ ላክ፣ የስራ ቦታ የተቀመጠ የስራ ቦታ ፋይል ይተግብሩ፦ የፓነሎች፣ የሠንጠረዥ አምዶችና ሳጥኖች አቀማመጥ፣ እንዲሁም የዚህ ገጽ የማሳያ አማራጮች፣ ለምሳሌ የትኞቹ የእገዛ አረፋዎችና የማንዣበቢያ ካርድ እንደሚታዩ። ፕሮጀክቶችዎና ኩኪዎችዎ አይነኩም።';
$ec_lang['lpn_workspace_exported']='የሥራ ቦታ ወደ {file} ተቀምጧል፦ {n} ቅንብሮች።';
$ec_lang['lpn_workspace_imported']='የሥራ ቦታ ከ{file} ተተግብሯል። የተተገበሩ ቅንብሮች፦ {n}። ወደ ነባሪዎቻቸው የተመለሱ፦ {r}።';
$ec_lang['lpn_workspace_ignored']='ስላልታወቁ የተተዉ ግቤቶች፦ {u}።';
$ec_lang['lpn_workspace_refused_unreadable']='ይህ ፋይል እንደ የሥራ ቦታ ሊነበብ አልቻለም፣ ስለዚህ ምንም አልተቀየረም።';
$ec_lang['lpn_workspace_refused_format']='ይህ በዚህ ገጽ የተቀመጠ የሥራ ቦታ ፋይል አይደለም፣ ስለዚህ ምንም አልተቀየረም።';
$ec_lang['lpn_workspace_refused_newer']='ይህ የሥራ ቦታ ፋይል በዚህ ገጽ አዲስ ስሪት ተቀምጧል (ቅርጸት {version})፣ ስለዚህ ምንም አልተቀየረም።';
$ec_lang['lpn_workspace_confirm']='የዚህን አሳሽ የሥራ ቦታ አቀማመጥ በፋይሉ ውስጥ ባለው ይተኩ?';
$ec_lang['lpn_workspace_refused_storage']='የአሳሽ ማከማቻ ሞልቷል ወይም አይገኝም፣ ስለዚህ የሥራ ቦታው አልተተገበረም።';
$ec_lang['lpn_geojson_refused_local']='የGeoJSON ፋይል የሚይዘው ኬክሮስንና ኬንትሮስን ብቻ ነው፣ ይህ ፕሮጀክት ግን በምድር ላይ ቦታ በሌለው አካባቢያዊ ፍርግርግ ላይ ተሳሏል። መጀመሪያ በካርታ፣ የዓለም ካርታ፣ አያይዝ ጂዮ-ማጣቀሻ ያድርጉት፣ ከዚያም እንደገና ይላኩ።';
$ec_lang['lpn_geojson_refused_range']='እነዚህ ቦታዎች ትክክለኛ ኬክሮስና ኬንትሮስ አይደሉም፦ {detail}';
$ec_lang['lpn_geojson_refused_crs']='የዚህ ፕሮጀክት የመጋጠሚያ ስርዓት ({detail}) በዚህ ገጽ አይታወቅም፣ ስለዚህ ቦታዎቹ ወደ ኬክሮስና ኬንትሮስ ሊቀየሩ አይችሉም። ፕሮጀክቱን ይህ ገጽ ወደሚያውቀው ስርዓት ለመቅዳት እንደ… ቀይር ይጠቀሙ፣ ከዚያም እንደገና ይላኩ።';
$ec_lang['lpn_geojson_refused_empty']='እስካሁን የሚላክ ምንም ነገር የለም። መጀመሪያ መረብ ይሳሉ ወይም ይክፈቱ።';
$ec_lang['lpn_geojson_results_in']='በስክሪኑ ላይ ያሉት ውጤቶች ተካትተዋል።';
$ec_lang['lpn_geojson_results_out']='መረቡ ስላልተፈታ ምንም ውጤት አልተካተተም።';
$ec_lang['lpn_inp_bad_file']='ያ ፋይል እንደ EPANET መረብ ፋይል ሊነበብ አልቻለም።';
// EPANET has two file formats. This one is about the BINARY .net that its Windows program saves;
// the way out named here always works, so keep the instruction in the message rather than leaving
// the reader to guess.
$ec_lang['lpn_net_bad_file']='ይህ የEPANET .net ፋይል ይመስላል፣ ነገር ግን ይህ ገጽ ሊያነበው አልቻለም። በEPANET ውስጥ ይክፈቱትና እዚያ ያለውን ፋይል፣ ላክ፣ መረብ የሚለውን ትዕዛዝ ተጠቅመው እንደ .inp ፋይል ያስቀምጡት፣ ከዚያም እሱን ያስገቡ።';
$ec_lang['lpn_inp_report_heading']='{file} ገብቷል';
$ec_lang['lpn_inp_report_counts']='{nodes} መገናኛዎች፣ ማጠራቀሚያዎችና ታንኮች፣ {links} ቧንቧዎች፣ ፓምፖችና ቫልቮች፣ በ{units}።';
$ec_lang['lpn_inp_report_clean']='በፋይሉ ውስጥ ያለው ሁሉ ውሂብ ገብቷል። ምንም አልተተወም።';
$ec_lang['lpn_inp_report_label_anchor']='ጽሑፎች EPANET እንደሚያደርገው ከላይኛው ግራ ጥግ ተነስተው ይቀመጣሉ።';
// **R-219; Tom, 2026-09-24, answering R-190**: dropping the "These are already lat/lon" button in
// favor of typing 1 for Step 2's Ground distance field means both Import and Convert as have to say
// that door still exists. Shown for any file that lands as a plain XY drawing -- Feet, Meters, None
// or no [BACKDROP] line at all, never only "None" -- because none of those states a real coordinate
// system either. See showInpReport() in js/looped-network.js.
$ec_lang['lpn_inp_report_no_crs']='የEPANET ፋይሎች ምንም የመጋጠሚያ ስርዓት አይይዙም፣ ስለዚህ ይህ ፋይል መጀመሪያ ላይ ጂዮ-ማጣቀሻ አይኖረውም። በዓለም ካርታ ላይ ለማስቀመጥ ካርታ፣ የዓለም ካርታ… ይጠቀሙ። መጋጠሚያዎቹን ለመቀየር ፋይል፣ እንደ ቀይር… ይጠቀሙ።';
$ec_lang['lpn_inp_backdrop_attach']='{file}ን አያይዝ…';
$ec_lang['lpn_inp_backdrop_attach_tip']='የድር ገጽ ተያያዥ ፋይልን በራስ-ሰር መክፈት አይችልም። ፋይሉ እንደተገለጸው እንዲቀመጥ የጀርባ ፋይሉን ይምረጡ።';
$ec_lang['lpn_inp_backdrop_attached']='{file} ተያይዟል፣ ፋይሉ ባለበት ቦታ ላይ ተቀምጧል።';
$ec_lang['lpn_inp_backdrop_attached_other']='{picked} ተያይዟል፣ ፋይሉ ባለበት ቦታ ላይ ተቀምጧል። ፋይሉ {file}ን ይሰይማል፣ ይህም የተለየ ስም ነው።';
$ec_lang['lpn_inp_report_lead']='ይህ ገጽ እያንዳንዱን የEPANET ባህሪ አይጠቀምም፣ ነገር ግን በፋይሉ ውስጥ ያለ ምንም ውሂብ አይጣልም። ከታች ያለው ዝርዝር በፋይሉ ውስጥ የተያዘ ነገር ግን ጥቅም ላይ ያልዋለ ውሂብን፣ እና በማስገባት ጊዜ የተደረጉ ለውጦችን ያሳያል፦';
$ec_lang['lpn_inp_drop_headloss']='ይህ ፋይል EPANET የማይቀበለውን የሄድ ኪሳራ ቀመር ይሰይማል፣ ስለዚህ የቧንቧ ሻካሪነት ቁጥሮች እንደተጻፉ ተጠብቀው እንደ Hazen-Williams ተነብበዋል።';
$ec_lang['lpn_inp_drop_tank_curve']='እነዚህ ታንኮች ቀጥተኛ ጎን የላቸውም፦ ፋይሉ ቅርጻቸውን እንደ የመጠን ኩርባ ይሰጣል። ኩርባው በቤተመዛግብት ሳጥን ውስጥ ይቆያል፣ ታንኩም አሁንም ይጠቅሰዋል፣ የተራዘመ ጊዜ ማስመሰያም ታንኩ ሲሞላና ሲወጣ ደረጃውን ለማስላት ይጠቀምበታል። የውሃው ወለል ፋይሉ በገለጸው ደረጃ ስለሆነ ነጠላ-ጊዜ ትንተና አይነካም። በፋይሉ ውስጥ ያለው ዲያሜትር ከኩርባው አጠገብ ይቆያል፣ ኩርባ ለሌለው ታንክም ለመሳል እና ለመፍታት ይጠቅማል።';
// Three outcomes a valve in a file can meet, one string each (Task 248 phase 2). Only the last is
// a loss; the first two are reported because the reader deserves to know what became of a valve
// their file states, not because anything was thrown away.
$ec_lang['lpn_inp_drop_tcv']='እነዚህ የመቆጣጠሪያ ቫልቮች ፋይሉ በገለጸው ኪሳራ እንደ መቆጣጠሪያ ቫልቮች ገብተዋል።';
$ec_lang['lpn_inp_drop_valve_active']='እነዚህ ቫልቮች ግፊት ወይም ፍሰት ይቆጣጠራሉ፣ አቋማቸውም በሃይድሮሊክ ሁኔታዎች ይለወጣል። ያለ ውሂብ መጥፋት ገብተዋል፣ ይህ ገጽም ይፈታቸዋል።';
$ec_lang['lpn_inp_drop_valve']='እነዚህ ቫልቮች በኩርባ ወይም በቋሚ የግፊት ቅናሽ ይገለጻሉ፣ ይህ ገጽ ሲገቡ ሊይዛቸው አልቻለም። እንደ ክፍት ቧንቧዎች ገብተዋል፣ ስለዚህ መረቡ የተገናኘ ሆኖ ይቆያል፣ ነገር ግን በእነዚያ ቦታዎች ግፊትና ፍሰት አይቆጣጠሩም።';
$ec_lang['lpn_inp_drop_cv']='በEPANET ውስጥ እነዚህ ቧንቧዎች ፍሰትን በአንድ አቅጣጫ ብቻ ይፈቅዳሉ (የቼክ ቫልቮች)። እንደ ተራ ቧንቧዎች ገብተዋል፣ ስለዚህ ፍሰት አሁን በሁለቱም አቅጣጫ ሊያልፍ ይችላል።';
$ec_lang['lpn_inp_drop_demands']='እነዚህ መገናኛዎች ከአንድ በላይ ፍላጎት ነበራቸው። ፍላጎቶቹ ይህ ገጽ ወደሚይዘው ነጠላ ፍላጎት ተደምረዋል።';
$ec_lang['lpn_inp_drop_patterns']='የተራዘመ ጊዜ ማስመሰያውን የሚያስኬደው የገጹ ክፍል ስላልተጫነ፣ ይህ ገጽ የፍላጎት ስርዓቶቹን አላነበበም። እያንዳንዱ ፍላጎት በፋይሉ ውስጥ የተጻፈው ቁጥር ነው።';
$ec_lang['lpn_inp_drop_demand_pattern']='እነዚህ መገናኛዎች በስራው ውስጥ የሚለዋወጥ ፍላጎት አላቸው። ስርዓቶቻቸው ሙሉ በሙሉ ገብተዋል፣ የሚታየውም ፍላጎት በሰዓቱ ላይ ያለው ዋጋ ነው።';
$ec_lang['lpn_inp_drop_emitters']='እነዚህ መገናኛዎች የመርጫ ወይም የፍሳሽ ኮፊሸንት አላቸው። ተጠብቆ ተፈትቷል፣ ነገር ግን በዚህ ገጽ ላይ እስካሁን ለማየት ወይም ለመቀየር ቦታ የለም።';
$ec_lang['lpn_inp_drop_curve_long']='ይህ የፓምፕ ኩርባ ከሦስት በላይ ነጥቦች ነበሩት። ዝቅተኛው፣ መካከለኛውና ከፍተኛው ነጥቦች ተጠብቀዋል፣ ምክንያቱም ይህ ገጽ ኩርባ ከሦስት ነጥብ በላይ አያስማማም።';
$ec_lang['lpn_inp_drop_curve_missing']='ይህ ፓምፕ በፋይሉ ውስጥ የሌለ ኩርባ ይጠቅሳል። ፓምፑ ያለ ኩርባ ገብቷል፣ ስለዚህ ምንም ሄድ አይጨምርም።';
$ec_lang['lpn_inp_drop_head_pattern']='እነዚህ ማጠራቀሚያዎች በስራው ውስጥ የሚለዋወጥ ሄድ አላቸው። ስርዓቶቻቸው ሙሉ በሙሉ ገብተዋል፣ የሚታየውም የውሃ ደረጃ በሰዓቱ ላይ ያለው ዋጋ ነው።';
$ec_lang['lpn_inp_drop_pump_speed']='እነዚህ ፓምፖች ኩርባቸው ከተለካበት ውጭ በሆነ ፍጥነት ይሮጣሉ፣ ወይም በሩጫው ውስጥ ፍጥነት ይቀይራሉ። ፍጥነቱና ስርዓቱ ሙሉ በሙሉ ገብተዋል፣ የሚያዩትም ሄድ ሰዓቱ እያሳየ ላለው ቅጽበት የሆነው ነው።';
$ec_lang['lpn_inp_drop_setting']='እነዚህ ቧንቧዎች፣ ፓምፖችና ቫልቮች ይህ ገጽ ሊይዘው የማይችል ቅንብር ይይዛሉ። ክፍት ሆነው ገብተዋል።';
$ec_lang['lpn_inp_drop_rules']='ይህ ፋይል በህግ ላይ የተመሰረቱ መቆጣጠሪያዎች አሉት። ይህ ገጽ ያነብባቸዋል እና ይተገብራቸዋል። ሞዴሉ ሲሰራ ህጎቹ ይተገበራሉ፣ በውስጣቸው ያለው እያንዳንዱ ደረጃ፣ ግፊትና ፍሰትም ይህ ፕሮጀክት ወደሚያሳያቸው መለኪያ ክፍሎች ይቀየራል። ህግን ለማየት ወይም ለማስተካከል በቤተመዛግብት ስር ህጎችን ይክፈቱ። ህጎቹ በፋይሉ እንደተገለጹ በትክክል ይያዛሉ፣ የEPANET ፋይል ካስቀመጡም ተመልሰው ይጻፋሉ።';
$ec_lang['lpn_inp_drop_eps']='ይህ ፋይል የተራዘመ ጊዜ ማስመሰያ ይገልጻል። የተራዘመ ጊዜ ማስመሰያውን የሚያስኬደው የገጹ ክፍል ስላልተጫነ፣ የመነሻ ሁኔታዎች ብቻ ገብተዋል።';
$ec_lang['lpn_inp_drop_quality']='ይህ ፋይል የውሃ ጥራትን ይገልጻል፦ በቧንቧዎችና በታንኮች ውስጥ የመጀመሪያ ክምችቶችንና የምላሽ መጠኖችን። ይህ ገጽ እነዚያን ዋጋዎች ያነባል እና ይጠቀማል። በቅንብሮች፣ ስሌት፣ የውሃ ጥራት ስር ኬሚካል ይምረጡ፣ ከዚያም በስራው ውስጥ በመላው መረብ ክምችቶችን ለማስላት ሞዴሉን ያስኪዱ። መስመሮቹ ይያዛሉ፣ የEPANET ፋይል ካስቀመጡም ተመልሰው ይጻፋሉ።';
$ec_lang['lpn_inp_drop_sources_mixing']='ይህ ፋይል ኬሚካል ወደ መረቡ የት እንደሚጨመር እና በእያንዳንዱ ታንክ ውስጥ ውሃ እንዴት እንደሚቀላቀል ይገልጻል። እያንዳንዱ ምንጭ በሚተገበርበት ነጥብ ላይ ይታያል፣ እያንዳንዱ ታንክም የመቀላቀል ሞዴሉን ያሳያል። ሁለቱም መረቡ በጠቅላላ የመሮጫ ጊዜ ሲሰራ ጥቅም ላይ ይውላሉ።';
$ec_lang['lpn_inp_drop_energy']='ይህ የEPANET ፋይል የፓምፕ ወጪ ሞዴል መረጃ ይይዛል። ይህ ገጽ ያነብበዋል፣ ይጠቀምበታልም። ሞዴሉን በEPANET ፈታች ያስኩ፣ ከዚያም እያንዳንዱ ፓምፕ ምን ያህል ጊዜ እንደሮጠ፣ ምን ያህል ኃይል እንደሳበ፣ ምን ያህል ኃይል እንደተጠቀመና ምን ያህል እንዳስወጣ ለማየት ውሃ፣ ዘገባዎች፣ የፓምፕ ኃይል የሚለውን ይክፈቱ። መስመሮቹ ይያዛሉ፣ የEPANET ፋይል ካስቀመጡም ይመለሳሉ።';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_tags']='ይህ ፋይል ለአንዳንድ መገናኛዎች፣ ቧንቧዎች ወይም ሌሎች አካሎች ተለጣፊዎችን ይመድባል። እያንዳንዱ ተለጣፊ ገብቷል እና በአካሉ ባህሪያት ውስጥ ይታያል፣ እዚያም ሊታይ ወይም ሊስተካከል ይችላል።';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_report']='ይህ ፋይል የEPANET ሪፖርት ቅርጸት ቅንብሮችን ይይዛል። ፈታች (ሩጫ) ሪፖርቱ በዘገባዎች፣ ፈታች (ሩጫ) ስር ይገኛል፣ ነገር ግን እነዚህ ቅንብሮች ከሚገልጹት ቅርጸት ይልቅ መደበኛውን የEPANET ቅርጸት ይጠቀማል። መስመሮቹ ይያዛሉ፣ የEPANET ፋይል ካስቀመጡም ተመልሰው ይጻፋሉ።';
$ec_lang['lpn_inp_drop_sections']='ይህ ፋይል ይህ ገጽ በጭራሽ የማያነበው ክፍል ይይዛል። እዚህ ጥቅም ላይ አይውልም። ሙሉ በሙሉ ይያዛል፣ የEPANET ፋይል ካስቀመጡም ይመለሳል።';
$ec_lang['lpn_inp_drop_comments']='በዚህ ፋይል ስርዓቶች ውስጥ ያሉ እነዚህ የአስተያየት መስመሮች አልገቡም፣ ምክንያቱም ይህ ገጽ የሚያስቀምጥበት ቦታ የለውም (ለምሳሌ በአንድ ስርዓት ረድፎች መካከል)። ሁሉም ስርዓቶች ሙሉ በሙሉ ገብተዋል።';
$ec_lang['lpn_inp_drop_file_options']='ይህ ፋይል ተጨማሪ ፋይል ይጠቅሳል፦ መጋጠሚያዎችን የያዘ Map፣ ወይም አስቀድሞ የተሰላ ሃይድሮሊክስ የያዘ Hydraulics። ይህ ገጽ የትኛውንም መክፈት ስለማይችል፣ መስመሮቹ እንዳሉ ይያዛሉ፣ የEPANET ፋይል ካስቀመጡም ይመለሳሉ።';
$ec_lang['lpn_inp_drop_other_options']='ይህ ፋይል ይህ ገጽ የማያነባቸውን አማራጮች ይገልጻል። እዚህ ጥቅም ላይ አይውሉም። ይያዛሉ፣ የEPANET ፋይል ካስቀመጡም ይመለሳሉ።';
$ec_lang['lpn_inp_drop_net_options']='ይህ የEPANET .net ፋይል ይህ ገጽ መቆጣጠሪያ የሌለው ቅንብሮችን ይገልጻል፣ ስለዚህ ዋጋዎቻቸው ተላልፈው ከመግባት ይልቅ እዚህ ተዘርዝረዋል። የቀረው ሁሉ ገብቷል። ካስፈለጉዎት፣ ፋይሉን በEPANET ውስጥ ይክፈቱ እና ፋይል፣ ላክ፣ መረብ ተጠቅመው እንደ .inp ፋይል ያስቀምጡት፣ ከዚያም እሱን ያስገቡ።';
// Edited by TGH 2026-09-07
$ec_lang['lpn_net_emergency']='ይህ የEPANET .net ፋይል ነበር፣ የEPANET ዋና የፕሮጀክት ቅርጸት። ቅርጸቱ የታተመ መግለጫ የለውም፤ ይህ ገጽ ከናሙና ፋይሎች በተገመተ ቅርጸት ያነብበዋል፣ ስለዚህ .inp ፋይል በማይገኝበት ጊዜ ብቻ ይጠቀሙበት። .inp ፋይሉ ሌሎች ፕሮግራሞች የሚያነቡት የተመዘገበ ቅርጸት ነው፦ በEPANET ውስጥ አንዱን ለመጻፍ File, Export, Network ይጠቀሙ፣ በተቻለ ጊዜ ሁሉ በምትኩ ያንን ፋይል ያስገቡ።';
$ec_lang['lpn_inp_drop_backdrop']='ይህ ፋይል የበስተጀርባ ምስል ይጠቅሳል ነገር ግን ራሱን ምስሉን አልያዘም። እርስዎ ራስዎ ፋይል፣ የበስተጀርባ ምስል፣ ምስል ጨምር ተጠቅመው ይጨምሩት።';
$ec_lang['lpn_inp_drop_dangling']='እነዚህ ቧንቧዎች በፋይሉ ውስጥ የሌለ መገናኛ ይጠቅሳሉ፣ ስለዚህ ቀርተዋል።';
$ec_lang['lpn_inp_drop_units']='በዚህ ፋይል ውስጥ የተሰየመው የፍሰት መለኪያ ክፍል ይህ ገጽ የሚያውቀው አይደለም፣ ስለዚህ እያንዳንዱ ቁጥር እንደ ጋሎን በደቂቃ ተነብቧል። ውጤቶቹን ከመጠቀምዎ በፊት እያንዳንዱን ዋጋ ያረጋግጡ።';
$ec_lang['lpn_inp_drop_anchor_missing']='ይህ ጽሑፍ በፋይሉ ውስጥ ከሌለ መገናኛ፣ ማጠራቀሚያ ወይም ታንክ ጋር ተያይዞ ነበር። ፋይሉ በገለጸው ቦታ እንደ ነጻ ጽሑፍ ገብቷል፣ ከማንም አካል ጋርም አልተያያዘም።';
$ec_lang['lpn_import_notes_heading']='ይህ ፕሮጀክት ከEPANET ፋይል ተነብቧል። ያ ፋይል የያዘው አንዳንድ ነገር ተይዟል ግን በዚህ ገጽ ላይ ጥቅም ላይ አይውልም።';
// {name} is a project name; word order is the translator's to choose. Says where the user landed,
// the same way lpn_status_deleted_opened does -- an opened file becomes a NEW project here, and
// that is the part a user cannot see for themselves.
$ec_lang['lpn_status_imported']='{name}ን ከፋይል ከፍቶ በዚህ አሳሽ ውስጥ እንደ አዲስ ፕሮጀክት ጨምሯል።';
// Live file link (Task 195 Phase 2). Only reachable where the browser has the File System Access
// API -- Chromium today, not Firefox or Safari -- so a translator will not find these on every
// browser they test in. That is expected, not a bug.
// {file} is a file name and {name} a project name; word order is the translator's to choose.
$ec_lang['lpn_file_type_desc']='የፕሮጀክት ፋይል';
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
$ec_lang['lpn_file_upload_explain']='ይህ አሳሽ ከፋይል ጋር መገናኘት ስለማይችል፣ እዚህ ፋይል መክፈት በእውነቱ መስቀል ነው፦ ፕሮጀክቱ ወደዚህ አሳሽ ተገልብጦ ይገባል፣ ስራዎን ወደ ፋይሉ መልሶ ለማስቀመጥ ብቸኛው መንገድ ፋይል፣ እንደ አስቀምጥ ተጠቅመው ፋይሉን መተካት ነው።';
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
$ec_lang['lpn_file_saveas_tip_download']='የአሳሽዎን የማውረጃ ቅንብሮች ተጠቅሞ ያስቀምጣል። ይህ አሳሽ ከፋይል ጋር መገናኘት ስለማይችል፣ አስቀምጥ ተሰናክሏል፣ እንደ አስቀምጥ ብቻ ይገኛል። የአሳሽዎን «እያንዳንዱን ፋይል የት እንደሚቀመጥ ጠይቅ» የሚለውን ቅንብር ካበሩ፣ የመጀመሪያውን ፋይል መርጠው መተካት ይችላሉ።';
$ec_lang['lpn_status_uploaded']='የፕሮጀክት ፋይል ተስቅሏል። ከእሱ ጋር ግንኙነት ማቆየት ስለማይቻል፣ መልሶ ወደ እሱ ለማስቀመጥ ብቸኛው መንገድ ፋይል፣ እንደ አስቀምጥ መጠቀም ነው።';
$ec_lang['lpn_status_downloaded']='{file} ወርዷል። ይህ አሳሽ ከፋይል ጋር መገናኘት ስለማይችል፣ ይህ ፕሮጀክት ወደ ፋይል እንዳልተቀመጠ ምልክት ተደርጎበት ይቆያል።';
$ec_lang['lpn_status_file_opened']='{file} ተከፍቷል።';
$ec_lang['lpn_status_already_open']='ያ ፋይል እዚህ ቀድሞውኑ እንደ {name} ተከፍቷል፣ ስለዚህ ሁለተኛ ግልባጭ ከመክፈት ይልቅ ወደዚያው ተቀይሯል።';
$ec_lang['lpn_status_already_open_dirty']='ያ ፋይል እዚህ ቀድሞውኑ እንደ {name} ተከፍቷል፣ ወደ እሱ ያላስቀመጡ ለውጦችም አሉት። ሁለተኛ ግልባጭ ከመክፈት ይልቅ ወደዚያው ተቀይሯል። በምትኩ በዲስክ ላይ ያለውን እትም ከፈለጉ ፋይል፣ እንደነበር መልስ ይጠቀሙ።';
$ec_lang['lpn_status_saved']='{file} ተቀምጧል።';
$ec_lang['lpn_status_reverted']='{file}ን ከዲስክ ዳግም ጭኗል።';
// Nothing is written to a file except when the user asks (Task 211). Autosave to the file is gone on
// purpose: a program that writes your file behind your back takes away your right to walk away from
// a session. So these three carry the whole close/discard/revert conversation.
// {name} is a project name and {file} a file name; word order is the translator\'s to choose.
$ec_lang['lpn_close_save_confirm']='ከመዝጋትዎ በፊት ለውጦችዎን ወደ {name} ያስቀምጡ?';
// A browser project is in no file at all, so closing it really is the end of it. Said plainly rather
// than softened -- this is the one destructive act left on the page.
$ec_lang['lpn_close_browser_confirm']='{name} የሚቀመጠው በዚህ አሳሽ ውስጥ ብቻ ነው። ወደ ፋይል ሳያስቀምጡት ከዘጉት፣ ለዘላለም ይጠፋል።';
$ec_lang['lpn_close_discard']='ሳያስቀምጡ ዝጋ';
$ec_lang['lpn_cancel']='ይቅር';
$ec_lang['lpn_revert_confirm']='ያደረጓቸውን ለውጦች ጥለው {file}ን ከዲስክ ዳግም ይጫኑ?';
// A file project whose page has been reloaded. Browsers do not stay connected to a file across a
// page load, so the link is gone even though we still know the name. Says what to do, not just what
// happened.
$ec_lang['lpn_file_needs_reopen']='ይህ ፕሮጀክት ከ{file} የመጣ ነው፣ ነገር ግን ከዚያ ፋይል ጋር ያለው ግንኙነት ጠፍቷል። ከእሱ ጋር ለመገናኘት ፋይሉን እንደገና ይምረጡ።';
// Says what is still safe before it says what failed: the reassurance is the part a worried user
// needs, and it is true -- the browser copy is written on every edit regardless.
$ec_lang['lpn_file_write_failed']='ወደ ፋይሉ መጻፍ አልተቻለም። ተንቀሳቅሶ ወይም ስሙ ተቀይሮ ሊሆን ይችላል፣ ወይም ፈቃዱ ተነስቶ ሊሆን ይችላል። ስራዎ አሁንም በዚህ አሳሽ ውስጥ ተቀምጧል።';
$ec_lang['lpn_file_changed_elsewhere']='ከከፈቱት ወዲህ ሌላ ሰው ወደዚህ ፋይል አስቀምጧል፣ ስለዚህ አሁን ማስቀመጥ የእነሱን ስራ ይተካል። ለውጦችዎን በራስዎ ፋይል ውስጥ ለማቆየት ፋይል፣ እንደ አስቀምጥ ይጠቀሙ፣ ወይም የእርስዎን ጥለው የእነሱን ለመጫን ፋይል፣ እንደነበር መልስ ይጠቀሙ።';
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
$ec_lang['lpn_lock_somebody']='ሌላ ሰው';
// Opening a file somebody else has open is a CHOICE, not a surprise (Task 211). One question at the
// moment of opening, with both real answers on it -- the way every drawing and document program has
// always done it.
$ec_lang['lpn_lock_open_heading']='{name} ይህን ፋይል ከፍቶ ይዟል።';
$ec_lang['lpn_lock_open_readonly']='ለንባብ ብቻ ክፈት';
// "Create a copy", not "my own copy" (Tom, 2026-08-04): two projects cannot share one name, and
// "my own copy" quietly promises a personal one of everything -- the proliferation this page keeps
// trying not to encourage. "Create a copy" says what happens and claims nothing.
$ec_lang['lpn_lock_break']='ቁልፍ ስበር';
// **TASK 667(b): NOBODY IS ASKED FOR A NAME UNTIL A COLLEAGUE ACTUALLY WANTS THE FILE** (Tom,
// 2026-09-17). The page used to ask the FIRST user for initials the first time they saved, for a
// name nobody would ever read unless a colleague happened to collide with them -- and on a site
// with no login and no account, that reads as a registration. So the lock is taken anonymously and
// the four sentences below are what a second user gets instead: the ages, then the answers.
// **He conceded the trade rather than denying it** -- *"Of course saving initials with the lock is
// better. But asking user A for their initials the first time they save a file is a bit startling,
// not to mention easily confused with a login or account registration."* Asking up front is the
// REJECTED ALTERNATIVE, not an improvement waiting to be proposed.
$ec_lang['lpn_lock_open_inuse']='ይህ ፋይል ጥቅም ላይ ያለ ይመስላል።';
$ec_lang['lpn_lock_open_care']='የመረጃ መጥፋትን ለማስወገድ ከታች ካሉት አማራጮች በጥንቃቄ ይምረጡ።';
// THREE AGES, EACH ITS OWN SENTENCE, AND EACH SAID ONLY WHERE IT IS KNOWN. A dialog that decides
// whether somebody interrupts a colleague must never carry a number it had to invent: an age the
// server has no record of is simply not stated. `lpn_lock_age_inuse` is the server's own clock;
// the other two are the holder's, reported with every heartbeat.
$ec_lang['lpn_lock_age_inuse']='ለ{x} ጥቅም ላይ ውሏል።';
$ec_lang['lpn_lock_age_edited']='መጨረሻ የተስተካከለው ከ{x} በፊት ነው።';
$ec_lang['lpn_lock_age_saved']='መጨረሻ የተቀመጠው ከ{x} በፊት ነው።';
$ec_lang['lpn_lock_age_never_saved']='ወደ ዚህ ፋይል እስካሁን ምንም አልተቀመጠም።';
$ec_lang['lpn_lock_age_unknown']='ለምን ያህል ጊዜ ጥቅም ላይ እንደዋለ፣ ወይም መጨረሻ መቼ እንደተቀመጠ ወይም እንደተስተካከለ ምንም መዝገብ የለም።';
// Four answers now, in Tom's own order, so the prose and the button row read the same way.
// **IN THE BUTTON ROW'S OWN ORDER** (2026-09-17): Ask, Open read-only, Break lock. The prose and
// the row have to read the same way down the page, or the sentence a person is reading is about
// a different button from the one their eye has landed on. Cancel is not described, because a
// Cancel that needed a sentence would not be a Cancel.
$ec_lang['lpn_lock_open_choices_ask']='«ጠይቅ» ይህን ፋይል የከፈተውን ሰው እርስዎ እንደሚፈልጉት ይነግረዋል፣ ሌላ ምንም አይለውጥም። «ለንባብ ብቻ ክፈት» እንዲያዩትና የፈለጉትን ሁሉ እንዲቀይሩ ያስችልዎታል፣ ነገር ግን እዚህ ማስቀመጥ ሳይችሉ። «ቁልፍ ስበር» በፋይሉ ላይ እንዲያስቀምጡ ያስችልዎታል፤ ያልተቀመጠ ስራቸው አይጠፋም፣ ግን ከዚያ በኋላ እዚህ ማስቀመጥ አይችሉም፣ ስለዚህ ሁለቱን በእጅ አንድ ላይ ማዋሃድ ያስፈልግ ይሆናል።';
$ec_lang['lpn_lock_ask']='ጠይቅ';
// Asked at the one moment the name is useful. Nothing is written to this computer for it; the lock
// broker keeps it in that file's lock record for the holder to read (Tom, 2026-09-29, correcting a
// prompt that said "stored only in this browser").
$ec_lang['lpn_lock_ask_prompt']='ማን እየጠየቀ ነው ብለን እንናገር? ለምሳሌ የመጀመሪያ ፊደሎችዎን ያስገቡ። ፋይሉን ክፍት ላደረገው ሰው፣ በአገልጋያችን ላይ ካለው የዚህ ፋይል ቁልፍ ጋር ይቀመጣሉ፣ በ30 ቀናት ውስጥም ይሰረዛሉ።';
$ec_lang['lpn_lock_ask_sent']='ይህን ፋይል የከፈተውን ሰው እንዲዘጋው ጠይቀናል። ገጹ ገና ክፍት ከሆነ በአንድ ደቂቃ ውስጥ ያያሉ። ሌላ ምንም አልተለወጠም፣ ፋይሉም እስከሚዘጉት ድረስ የእነሱ ሆኖ ይቀራል።';
$ec_lang['lpn_lock_ask_failed']='መልእክትዎ ሊደርስ አልቻለም። አሁን ማንም ይህን ፋይል ከፍቶ የለም ወይም አገልጋዩ ሊደረስበት አልተቻለም።';
// **A CANCEL THAT LEAVES NO RESIDUE IS THE DEFECT** (ROADMAP Task 704, Ida's diagnosis). Backing
// out of the locked-file dialog used to say nothing at all, so a reader who pressed Cancel by
// reflex had no way to learn what had just been offered. It says what did not happen, and why.
$ec_lang['lpn_lock_open_cancelled']='ያ ፋይል አልተከፈተም፣ እዚህም ምንም አልተለወጠም። ሌላ ሰው አሁንም ከፍቶ ይዞታል።';
// Task 747: a file copied outside this page keeps its original's document ID, and so its lock. Asked
// whenever this browser cannot guarantee it already knows the file (Tom, 2026-09-30). {date} is when
// the ID was minted, in the visitor's own regional date-time format.
$ec_lang['lpn_copy_title']='ፋይሉን እንደ አዲስ ቅጂ ምልክት ላድርግ?';
$ec_lang['lpn_copy_body']='ይህ ፋይል በ{date} እንደተፈጠረ ይናገራል፣ ይህ አሳሽ ግን አያውቀውም። ይህ ዋናው ፋይል ነው (ተመሳሳዩን ቁልፍ ያቆይ) ወይስ ቅጂ (አዲስ ቁልፍ ይፍጠር)?';
$ec_lang['lpn_copy_body_nodate']='ይህ አሳሽ ይህን ፋይል አያውቀውም። ይህ ዋናው ፋይል ነው (ተመሳሳዩን ቁልፍ ያቆይ) ወይስ ቅጂ (አዲስ ቁልፍ ይፍጠር)?';
$ec_lang['lpn_copy_original']='ዋናው፤ ተመሳሳዩን ቁልፍ አቆይ';
$ec_lang['lpn_copy_copy']='ቅጂ፤ አዲስ ቁልፍ ፍጠር';
// What "Original" does when the file's id is already open in a tab here with a different file:
// switch to the tab, without changing the tab's file.
$ec_lang['lpn_copy_kept_link']='{name} እንደ ዋናው ተከፍቷል፣ ወደ አዲስ ቦታ ተወስዷል። አሁን ማስቀመጥ ወደዚህ ፋይል ይጽፋል።';
// Tom, 2026-10-05: the copy is saved the moment it is chosen, so nobody has to remember to.
$ec_lang['lpn_copy_opened']='{file} እንደ ቅጂ ተከፍቶ በአዲስ ቁልፍ ተቀምጧል።';
// Said only when that save did not happen (permission refused, file gone); the tab stays unsaved.
$ec_lang['lpn_copy_opened_unsaved']='{file} እንደ ቅጂ ተከፍቷል፣ ከሚቀጥለው የፋይል ማስቀመጥ ጋር በሚቀመጥ አዲስ ቁልፍ።';
// The other end of the back channel, shown to the holder.
$ec_lang['lpn_lock_requested']='{name} ይህን ፋይል ማስተካከል ይፈልጋል። ዝግጁ ሲሆኑ ስራዎን ያስቀምጡና ለማስረከብ ፋይል፣ ፕሮጀክት ዝጋ ይጠቀሙ።';
$ec_lang['lpn_ago_seconds']='{n} ሰከንዶች';
$ec_lang['lpn_ago_minutes']='{n} ደቂቃዎች';
$ec_lang['lpn_ago_hours']='{n} ሰዓቶች';
$ec_lang['lpn_ago_days']='{n} ቀናት';
$ec_lang['lpn_ago_unknown']='ያልታወቀ ጊዜ';
// ---- The message log (ROADMAP Task 704) ----
// A notice is on screen for eight seconds and is then gone; these name the place it went. Kept in
// memory only, for as long as the page is open.
$ec_lang['lpn_msglog_name']='መልእክቶች';
$ec_lang['lpn_msglog_heading']='የቅርብ ጊዜ መልእክቶች';
$ec_lang['lpn_msglog_empty']='እስካሁን ምንም መልእክት የለም።';
// The wrapper around lpn_ago_seconds and its siblings, so a language can put the word for "ago"
// wherever its own grammar wants it.
$ec_lang['lpn_msglog_ago']='ከ{x} በፊት';
$ec_lang['lpn_msglog_note']='አዲሱ አስቀድሞ። ይህ ገጽ ክፍት ሆኖ ሳለ የመጨረሻዎቹን {n} መልእክቶች ይይዛል፣ በኮምፒውተርዎ ላይ ግን ምንም አይቀመጥም።';
// Read-only means read-only: it never turns itself back into an editable file while you are looking
// at it, and it never offers to save over the other person\'s file. It cannot -- their file has moved
// on since you opened it, so writing yours over it would destroy their work. What you CAN do is
// everything else, including changing the network and keeping it as a file of your own.
$ec_lang['lpn_lock_readonly_banner']='ለንባብ ብቻ፦ {name} ይህን ፋይል ከፍቶታል። እዚህ ያለ ማንኛውም ነገር ሊቀየር ይችላል፣ ግን ሊቀመጥ አይችልም። ወደ ሌላ ፋይል ለማስቀመጥ ፋይል፣ እንደ አስቀምጥ ይጠቀሙ።';
// Opening a file we could not lock is the moment of danger (Tom, 2026-08-03): from then on nothing
// stops a colleague editing the same file. Editing still works -- an unreachable server must never
// take the calculator away -- so this warns rather than blocks, and promises the follow-up that
// lpn_lock_restored keeps.
$ec_lang['lpn_lock_unavailable']='ማስጠንቀቂያ፦ በዚህ ፕሮጀክት ላይ ቁልፍ ለመፈተሽ ወይም ለመፍጠር አገልጋዩ ሊደረስበት አልተቻለም፣ ስለዚህ ሌላ ተጠቃሚ በተመሳሳይ ጊዜ ተመሳሳዩን ፋይል ማስተካከል ይችላል። ቁልፍ ማድረግ ከቀጠለ መልዕክት ይታያል።';
$ec_lang['lpn_lock_storage_error']='ማስጠንቀቂያ፦ ይህ ድረ-ገጽ የቁልፍ መዝገቦችን ማስቀመጥ አይችልም፣ ስለዚህ ሌላ ተጠቃሚ በተመሳሳይ ጊዜ ተመሳሳዩን ፋይል ማስተካከል ይችላል። ይህ ከዚህ ገጽ ሊስተካከል የማይችል የአገልጋይ ውቅር ስህተት ነው፦ የቁልፍ አቃፊው በድር አገልጋዩ ሊጻፍበት አይችልም።';
$ec_lang['lpn_lock_full_error']='ማስጠንቀቂያ፦ ይህ ድረ-ገጽ ለቁልፍ መዝገቦች የሚሆን የማከማቻ ቦታ አልቀረውም፣ ስለዚህ ሌላ ተጠቃሚ በተመሳሳይ ጊዜ ተመሳሳዩን ፋይል ማስተካከል ይችላል። ይህ ከዚህ ገጽ ሊስተካከል የማይችል የአገልጋይ ውቅር ስህተት ነው።';
$ec_lang['lpn_lock_not_asked']='ለዚህ ፕሮጀክት ቁልፍ ማድረግ ንቁ አይደለም፣ ስለዚህ ሌላ ተጠቃሚ በተመሳሳይ ጊዜ ተመሳሳዩን ፋይል ማስተካከል ይችላል። ይህ ፕሮጀክት እስካሁን መለያ የለውም፤ ወደ ፋይል ማስቀመጥ አንዱን ይመድባል።';
$ec_lang['lpn_lock_restored']='ቁልፍ ማድረግ ተመልሷል፣ ይህ ፋይልም አሁን ሊቀመጥ ይችላል።';
$ec_lang['lpn_lock_dismiss']='ይህን መልእክት ደብቅ';
// Shown once per browser, before the first file picker opens. Three short paragraphs on purpose:
// this is the one place the whole file-and-lock idea is explained, and it has to survive translation
// into 26 languages, so it says one thing per sentence and avoids every word of jargon it can.
$ec_lang['lpn_file_training_1']='ፕሮጀክቱ በዚህ ኮምፒውተር ላይ ባለ ፋይል ውስጥ ይቀመጣል። የሚቀመጠው ሲያስቀምጡት ብቻ ነው፣ በሌላ ጊዜ አይደለም።';
$ec_lang['lpn_file_training_2']='ሁለት ሰዎች በተመሳሳይ ጊዜ አንድ ፋይል እንዳያስተካክሉ፣ ይህ ድረ-ገጽ ማን ከፍቶት እንዳለ ይከታተላል። ሌላ ሰው ቀድሞውኑ ከፍቶት ካለ፣ አሁንም ለማየት ሊከፈት ወይም ለማቆየት ሊቀዳ ይችላል።';
// Said BEFORE it happens, because it is alarming and unexplained when it happens (Tom, 2026-08-04:
// "hawsedc.com will be able to edit ... is a canned browser warning whose confusing meaning we
// cannot fix"). He is right that we cannot fix it -- it is the browser asking, in the browser\'s
// own words, and there is no way to reword it, suppress it, or pre-approve it. What we CAN do is
// warn that it is coming and say it is normal, which is what this line is for.
$ec_lang['lpn_file_training_permission']='ለመጀመሪያ ጊዜ ሲያስቀምጡ፣ አሳሹ ይህ ድረ-ገጽ ፋይሉን ማስተካከል ይችል እንደሆነ ይጠይቃል። ጥያቄው የሚመጣው ከአሳሹ እንጂ ከዚህ ድረ-ገጽ አይደለም፣ አስቀምጥ ወደ ፋይሉ እንዲጽፍም ፈቃዱ ያስፈልጋል። በተለምዶ በአንድ ፋይል አንድ ጊዜ ብቻ ይጠየቃል።';
// Corrected 2026-08-04: the old wording said anyone you SEND THE FILE TO can see this name, which is
// false -- the name is never written into the project file. It is held in this browser and on this
// site, and it is shown to whoever opens the SAME file. That is still public enough to be worth
// saying, so the warning stays and only the claim changes.
// Recovery when the linked file has moved, been renamed, or been deleted. The button does the
// finding; the message never tells someone to go hunting through a menu.
$ec_lang['lpn_file_relink']='ፋይሉን እንደገና ይምረጡ';
$ec_lang['lpn_file_reconnect']='ከዚህ ፋይል ጋር ዳግም ተገናኝ';
$ec_lang['lpn_file_reconnect_alert']='ይህ ፕሮጀክት ከ{file} የመጣ ነው። ወደ እሱ ከመጻፉ በፊት አሳሽዎ ፈቃድዎን እንደገና ይፈልጋል። ከታች ዳግም ይገናኙ።';
// Read-only means read-only, so Save as from a read-only project refuses the file it came from --
// the one file it must never write. handle.isSameEntry() is what makes this checkable at all.
$ec_lang['lpn_saveas_same_file']='ያ ሌላ ሰው ከፍቶት ካለው ፋይል ጋር ተመሳሳይ ስለሆነ በላዩ ላይ ማስቀመጥ አይቻልም። ሌላ ፋይል ወይም ሌላ ስም ይምረጡ።';
$ec_lang['lpn_saveas_overwrites_project']='ያ ፋይል ቀድሞውኑ ሌላ ፕሮጀክት፣ {name}ን ይዟል። እዚህ ማስቀመጥ ሙሉ በሙሉ ይተካዋል። ይቀጥሉ?';
$ec_lang['lpn_saveas_overwrites_newer']='ያ ፋይል መጨረሻ ካዩት ወዲህ ተለውጧል፣ ስለዚህ ሌላ ሰው በእርግጠኝነት ወደ እሱ አስቀምጦ ይሆናል። እዚህ ማስቀመጥ የእነሱን እትም በእርስዎ ይተካል። ይቀጥሉ?';
// The "Save to file every N seconds" setting and its 60-180 second range are GONE (Task 211). One
// number was doing three jobs -- the write interval, the lock heartbeat, and the how-long-until-a
// -colleague-may-take-over threshold -- so the range was protecting a coupling rather than the user.
// Nothing is written to a file on a timer any more, so there is no interval to set.
$ec_lang['lpn_prompt_project_name']='ለዚህ ፕሮጀክት ስም';
// Closing the CURRENT project opens the most recently updated survivor, so a network the user did
// not ask for appears. Tom, 2026-07-31: do NOT warn beforehand -- say afterwards where you landed.
// (Task 211 renamed the act from Delete to Close: closing IS the removal, and there is no longer a
// separate Delete for it to be confused with.)
// {closed} and {opened} are project names; word order is the translator's to choose.
$ec_lang['lpn_status_closed_opened']='{closed} ተዘግቷል። አሁን {opened} እየታየ ነው።';
$ec_lang['lpn_status_closed_empty']='{closed} ተዘግቷል። አዲስ ባዶ ፕሮጀክት ተጀምሯል።';
$ec_lang['lpn_storage_full']='አልተቀመጠም። የአሳሽ ማከማቻ ሞልቷል ወይም አይገኝም፣ ስለዚህ ይህን ትር ሲዘጉ የቅርብ ጊዜ ለውጦችዎ ይጠፋሉ።';
$ec_lang['lpn_storage_unreadable']='አልተቀመጠም። ይህ ፕሮጀክት ከአሳሽ ማከማቻ ሊነበብ አልቻለም። የተከማቸው ቅጂው በትክክል እንዳለ ተትቷል እና አይተካም፣ ስለዚህ በዚህ ትር ላይ ምንም እየተቀመጠ አይደለም። ስራዎን ለመቀጠል ፋይል ይክፈቱ ወይም አዲስ ፕሮጀክት ይፍጠሩ።';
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
$ec_lang['lpn_about_credits']='ምስጋና';
$ec_lang['lpn_about_source']='የምንጭ ኮድ';
$ec_lang['lpn_help_welcome']='የእንኳን ደህና መጣህ ገጽ';
$ec_lang['lpn_about_license']='በGNU General Public License v3.0 ወይም ከዚያ በኋላ ስሪት ስር ፍቃድ ተሰጥቶታል።';
$ec_lang['lpn_about_dedication']='ለዘለዓለም ተወዳጅ እና የተከበርክ ነህ፣ የምትፈራው ነገር የለም፣ እና ሁሉንም ነገር እያበላሸህ አይደለም።';
$ec_lang['lpn_notes_1_term']='እንዴት እንደሚፈታ';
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
$ec_lang['lpn_notes_1_def']='በነባሪነት መረቡ በEPANET ፈታች ይፈታል። ጠቅላላ የመሮጫ ጊዜ ሲዘጋጅ፣ እያንዳንዱ የሪፖርት ጊዜ ደረጃ በቅደም ተከተል ይሰላል፦ ታንኮች ይሞላሉና ይደርቃሉ፣ ፍላጎቶች ስርዓታቸውን ይከተላሉ፣ የመሳሪያ አሞሌውም ሩጫውን ይደግማል። <strong>አብሮ የተሰራውን ፈታች ተጠቀም</strong> ሲመረጥ፣ የተራዘመ ጊዜ ማስመሰያንና የEPANET-MSX ትንተናን ጨምሮ መረቡ በምትኩ በአብሮ የተሰራው ፈታች ይፈታል። EPANET የማይቀበለውን ግቤት አብሮ የተሰራው ፈታችም አይቀበልም፣ የአቋም አሞሌውም ይዘግባል።';
$ec_lang['lpn_notes_2_term']='የማያደርገው';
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
$ec_lang['lpn_notes_2_def']='ድንገተኛ ጭማሪና የውሃ መዶሻ አልተቀረጹም፦ ሁሉም ውጤቶች ለተረጋጋ ወይም ቀስ ብሎ ለሚለዋወጥ ፍሰት ናቸው፣ በቫልቭ ፈጣን መዝጋት ለሚፈጠረው ጊዜያዊ የግፊት ማዕበል አይደሉም። <strong>የውሃ እድሜ</strong>፣ የምንጭ ዱካ፣ አንድ ምላሽ የሚሰጥ ኬሚካል፣ እና ከተያያዘ የEPANET-MSX ፋይል የሚመጣ ብዙ ዝርያ የውሃ ጥራት ተቀርጸዋል።';
$ec_lang['lpn_notes_3_term']='ፕሮጀክቶችን ማስቀመጥ';
$ec_lang['lpn_notes_3_def']='እያንዳንዱ ፕሮጀክት አንድ ትር ነው፣ እያንዳንዱ ትርም ሲሰሩ በዚህ አሳሽ ውስጥ ይቀመጣል። የአሳሽዎን መረጃ ማጽዳት ሁሉንም ይሰርዛል፣ ስለዚህ ስራዎን በፋይል ውስጥ ያቆዩ፦ <strong>ፋይል</strong>፣ <strong>እንደ አስቀምጥ</strong>። በትር ላይ ያለ ኮከብ ምልክት ወደ ፋይል ያልገቡ ለውጦችን እንደያዘ ያሳያል፣ ያንን ትር መዝጋትም መጀመሪያ ይጠይቃል። <strong>አስቀምጥ</strong> ወይም <strong>እንደ አስቀምጥ</strong> ካልተመረጠ በስተቀር ምንም ነገር ወደ ፋይል አይጻፍም። በአንዳንድ አሳሾች ፕሮጀክት ካስቀመጡበት ፋይል ጋር ይገናኛል፣ ከዚያ በኋላ <strong>ፋይል</strong>፣ <strong>አስቀምጥ</strong> ወደዚያው ፋይል መልሶ ይጽፋል፤ በሌሎች ደግሞ ግንኙነት አይቻልም፣ ስለዚህ <strong>አስቀምጥ</strong> ተሰናክሎ <strong>እንደ አስቀምጥ</strong> ብቻ ይገኛል። ይህ ጣቢያ ማን የፕሮጀክት ፋይል እንደከፈተ ይከታተላል፣ ስለዚህ ሁለት ሰዎች እርስ በእርስ አይተካኩም። ባልደረባ ቀድሞውኑ የከፈተውን ፋይል መክፈት <strong>ጠይቅ</strong>፣ <strong>ለንባብ ብቻ ክፈት</strong> እና <strong>ቁልፍ ስበር</strong> ያቀርባል። አገልጋዩ ሊደረስበት ካልቻለ፣ ሌላ ተጠቃሚ ተመሳሳዩን ፋይል በተመሳሳይ ጊዜ ሊያስተካክል እንደሚችል ማስጠንቀቂያ ይናገራል።';
// Pump curve documentation (Tom, 2026-07-30: "How should we document the curve equations?").
// It lives in the Notes list, not in the pump popup: the popup is a small floating panel that has
// to stay readable on a phone, while the Notes section is already this page's documentation home,
// prints with the page, and is translated with everything else. **The popup no longer carries even
// a pointer to here** (Tom, 2026-09-06): it holds a curve REFERENCE and nothing else, and the
// Library's Curves section is where a curve is read and edited.
// H and Q are symbols -- keep them as they are in every language.
$ec_lang['lpn_notes_5_term']='የፓምፕ ኩርባ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_notes_5_def']='የፓምፕ ኩርባ በ<strong>ውሃ</strong>፣ <strong>ቤተመዛግብት</strong> ውስጥ እንደ <strong>የፓምፕ ሄድ</strong> ኩርባ ይገባል፣ ፓምፑም ያንን ኩርባ በ<strong>ንብረቶች</strong> ውስጥ ይገልጻል። ሁለቱም ፈቺዎች EPANET እንደሚያነበው ያነቡታል። አንድ ነጥብ የEPANETን ህግ ይጠቀማል፦ በዜሮ ፍሰት ያለው ሄድ ከገባው ሄድ 1.33334 እጥፍ ነው፣ ከፍተኛው ፍሰትም ከገባው ፍሰት 2 እጥፍ ነው። የአንድ ነጥብ ኩርባ እና ከዜሮ ፍሰት የሚጀምር የሦስት ነጥቦች ኩርባ እንደ H = H₀ − aQ^b ይገጠማሉ፣ H ፓምፑ የሚጨምረው ሄድ እና Q በእሱ በኩል ያለው ፍሰት ሲሆኑ፣ የ<strong>ቀመር</strong> መስመሩም ተስማሚውን ያሳያል። ማንኛውም ሌላ ኩርባ (ሁለት ነጥቦች፣ ከዜሮ ፍሰት የማይጀምሩ ሦስት ነጥቦች፣ ወይም አራት ወይም ከዚያ በላይ ነጥቦች) በነጥቦቹ መካከል እንደ ቀጥተኛ መስመሮች ጥቅም ላይ ይውላል፣ የመጀመሪያውና የመጨረሻው መስመሮችም ከኩርባው ጫፎች በላይ ይራዘማሉ። ኩርባ ያልተገለጸለት ፓምፕ ምንም ሄድ አይጨምርም። ኩርባው ሄዱ ዜሮ በሚደርስበት ቦታ አይቆረጥም፣ ስለዚህ ኩርባው ሊያደርስ ከሚችለው በላይ የሆነ ፍሰት አሉታዊ ሄድ ያስከትላል። መፍትሄው የተለየ ኩርባ ሳይሆን ትልቅ ፓምፕ ወይም ትንሽ ፍላጎት ነው።';
// WAS "Planned additions", NAMING THREE THINGS THAT NOW SHIP (scenarios, result tables, .inp
// export). A planned-additions list is stale the moment it is right, and it tells a returning
// user the tool is less capable than it is, so this slot now points at what is here instead.
// The invitation it used to carry lives in Help > Fix something.
$ec_lang['lpn_notes_6_term']='የሠንጠረዥ አምዶች እርዳታ';
// The Paste as new rows row (R-312) went with the command (Tom, 2026-12-21: one Paste, the ID decides).
// **GESTURE FIRST, THEN ACTION, SINCE 2026-10-06** (Ida, User guide): the cells were
// swapped in all 27 files, by script and unchanged, so this table reads in the same order as the
// key-then-action tables beside it (lpn_notes_7_def, lpn_hotkeys_map_def).
$ec_lang['lpn_notes_6_def']='<table class="lpn-notes-table"><tbody><tr><td>ራስጌ ይጫኑ</td><td>አምድ ምረጥ</td></tr><tr><td>Ctrl+click ወይም Shift+click ሌላ ራስጌ</td><td>የአምድ ምርጫ ጨምር ወይም ዘርጋ</td></tr><tr><td>ይጎትቱ ወይም በቀኝ-ጠቅ ወይም ⋮ ምናሌ ውስጥ <strong>አምዶችን አስተዳድር…</strong> ይጠቀሙ</td><td>የተመረጡ አምድ(ዎችን) አንቀሳቅስ (ደርድር)</td></tr><tr><td>የራስጌ የላይኛውን ጠርዝ ያንዣብቡ፣ ወይም ወደ ራስጌ ይምረጡ ወይም Tab ያድርጉ</td><td>ምናሌ ⋮ እና የደርድር ቀስት።</td></tr><tr><td>ራስጌ በቀኝ-ጠቅ ያድርጉ ወይም በራስጌ የላይኛው ቀኝ ጠርዝ ላይ ያለው ⋮ ምናሌ</td><td>ደብቅ፣ <strong>ሁሉንም አሳይ</strong> ወይም ታይነትና ቅደም ተከተል አስተዳድር</td></tr><tr><td>በራስጌ የላይኛው ቀኝ ጠርዝ ላይ ያለው የቀስት ምልክት</td><td>በአምድ ደርድር</td></tr></tbody></table>';
$ec_lang['lpn_notes_7_term']='የሠንጠረዥ የቁልፍ ሰሌዳ አቋራጮች';
// Ctrl+Shift+V (Tom, 2026-12-21): Paste as new rows went with one Paste, the ID decides; Ctrl+Shift+V is plain text, the browser's own meaning.
$ec_lang['lpn_notes_7_def']='<table class="lpn-notes-table"><tbody><tr><td>የቀስት ቁልፎች</td><td>ተንቀሳቀስ።</td></tr><tr><td>Tab, Enter</td><td>ግቤቱን ጨርስና አንድ ክፍል ወደ ጎን (Tab) ወይም ወደ ታች (Enter) ተንቀሳቀስ።</td></tr><tr><td>Shift+Tab, Shift+Enter</td><td>አንድ ክፍል ወደ ኋላ (Shift+Tab) ወይም ወደ ላይ (Shift+Enter) ተንቀሳቀስ።</td></tr><tr><td>Shift+የቀስት ቁልፎች</td><td>ምርጫውን ዘርጋ።</td></tr><tr><td>Ctrl+C</td><td>ምርጫውን ቅዳ።</td></tr><tr><td>Ctrl+D</td><td>ምርጫውን ከላይኛው ረድፉ ወደ ታች ሙላ።</td></tr><tr><td>Ctrl+Enter</td><td>ምርጫውን በንቁ ክፍሉ ዋጋ ሙላ።</td></tr><tr><td>Ctrl+A</td><td>ሙሉውን ሠንጠረዥ ምረጥ።</td></tr><tr><td>Ctrl+Shift+V</td><td>ከህዋሱ ጀምሮ በቦታ እንደ ተራ ጽሑፍ ለጥፍ። መለያን ሊቀይር የሚችል ብቸኛው መለጠፍ።</td></tr><tr><td>Ctrl+Shift+PageDown, Ctrl+Shift+PageUp</td><td>ሠንጠረዥም ይሁን ግራፍ ወደ ቀጣዩ ወይም ቀዳሚው ትር ቀይር።</td></tr><tr><td><strong>ሰርዝ</strong></td><td>ንቁውን ክፍል አጽዳ። የተመረጠ ክልልን ለማጽዳት በቀኝ ጠቅ ያድርጉና <strong>ሰርዝ</strong> ይምረጡ።</td></tr><tr><td>F2</td><td>ክፍልን ለማስተካከል ክፈት።</td></tr><tr><td>Esc</td><td>ማስተካከሉን <strong>ይቅር</strong>።</td></tr></tbody></table>';
// COLOR BAND LIMITS ARE FROZEN, NOT LIVE (Task 448). Tom, 2026-08-19: *"colors are subconsciously
// expected to be stable through an animation... recomputing at each time step gives a wrong
// impression of the system. In this we are ratifying EPANET."* The mechanism is
// settings.colorFrozenBreaks in js/looped-network.js.
$ec_lang['lpn_notes_color_term']='የቀለም ክልል ወሰኖች ተመሳሳይ ሆነው ይቆያሉ';
$ec_lang['lpn_notes_color_def']='<strong>የቀለም ክልል ወሰኖች</strong> የሚዘጋጁት የመረጃ ምደባ ዘዴ ሲመረጥ ነው። በእያንዳንዱ የጊዜ ደረጃ እንደገና አይዘጋጁም፣ ምክንያቱም ያ ቀለሞቹ በእያንዳንዱ ደረጃ አዲስ ትርጉም እንዲኖራቸው ያደርጋል፣ ይህም ስርዓትን ለማየት አይጠቅምም። ሁኔታ የመሠረትን ወሰኖች ያሳያል። EPANET በተመሳሳይ መንገድ ይሠራል። አዲስ ወሰኖች ለማግኘት፣ ዘዴ እንደገና ይምረጡ ወይም ወሰኖችን ያስገቡ።';
$ec_lang['lpn_notes_engine_term']='ይህ ገጽ የትኛውን EPANET እንደሚያስኬድ';
$ec_lang['lpn_notes_engine_def']='በዚህ ገጽ ላይ ያለው የEPANET ፈታች OWA-EPANET 2.3.5 ነው፣ የካቲት 20 2025 የተለቀቀ። EPANET የሚዘጋጀው Open Water Analytics በተባለ ማህበረሰብ ነው፣ ከዩ.ኤስ. የአካባቢ ጥበቃ ኤጀንሲ ጋር የሚሰራ፣ እ.ኤ.አ. በታህሳስ 2019 ስሪት 2.2.0ን የለቀቀው። ፈታች (ሩጫ)፦ ሪፖርቱ 2.3.05 ብሎ ይጠራዋል፣ ምክንያቱም ፈታቹ የመጨረሻውን ቁጥር በሁለት አሃዝ ስለሚጽፍ። ወደዚህ ገጽ የሚደርሰው በLuke Butler በተባለው epanet-js 0.9.0 በኩል ነው፣ በMIT ፍቃድ ስር፣ በአሳሽዎ ውስጥ ይሰራል፦ መረብዎ ለመፍትሔ ወደ ውጭ በጭራሽ አይላክም።';
// The Notes example (Task 785). Held by dev/lpn-spike/user-guide-notes-harness.js.
$ec_lang['lpn_guide_nt_example_term']='በNet1 ላይ ምሳሌ፦ ከኩርባው ያለፈ ፓምፕ';
$ec_lang['lpn_guide_nt_example_def']='የNet1 ምሳሌን ይክፈቱ እና <strong>ውሃ</strong>፣ <strong>ቤተመዛግብት</strong>ን ይምረጡ። ኩርባ 1፣ የፓምፕ 9 የፓምፕ ኩርባ፣ አንድ ነጥብ አለው፣ 1500 gpm በ250 ft። ፍሰቱ ዜሮ ሲሆን ያለው ሄድ 333.3 ft ነው፣ ከፍተኛው ፍሰትም 3000 gpm ነው። በ3500 gpm፣ ማለትም ከኩርባው ጫፍ ባሻገር፣ ኩርባው −120.4 ft ሄድ ይሰጣል። የEPANET ፈታች ያንኑ ሄድ ሪፖርት ያደርጋል፣ በፓምፑ ላይ የ120.4 ft ኪሳራ፣ እና ፓምፖች በቂ ፍሰት ወይም ሄድ ማድረስ እንደማይችሉ ያስጠነቅቃል።';
// The user manual's own entry (Task 785). Held by dev/lpn-spike/user-guide-own-harness.js.
$ec_lang['lpn_guide_own_example_def']='<p>የNet1 ምሳሌን ይክፈቱ፣ Ctrl+K ይጫኑ እና critical ብለው ይተይቡ። ምናሌዎች ከ<strong>ውሃ</strong>፣ <strong>ተንትን</strong> በታች <strong>የወሳኝነት ትንተና…</strong> ረድፉን ያሳያል። ሳጥኖች የሚጠቅሱትን ግቤቶች ያሳያል፣ ከእነሱም <strong>ፈልግና ተካ</strong>፣ <strong>የእሳት ፍሰት ትንተና</strong> እና <strong>የወሳኝነት ትንተና</strong>፣ እንዲሁም ይህ ግቤት። ረድፉን መምረጥ <strong>የወሳኝነት ትንተና…</strong> በ<strong>ተንትን</strong> ምናሌ ውስጥ የት እንዳለ ያሳያል፣ አያስኬደውም።</p>';
$ec_lang['lpn_id_invalid']='ክፍተትና ጥቅስ ምልክት የሌለበት መለያ ያስገቡ።';
$ec_lang['lpn_id_taken']='ያ መለያ አስቀድሞ ጥቅም ላይ ውሏል።';
$ec_lang['lpn_diag_no_fixed_head']='ማጠራቀሚያ ወይም ታንክ ይጨምሩ። መረቡ ከመፈታቱ በፊት ቢያንስ አንድ የታወቀ የውሃ ደረጃ ያስፈልገዋል።';
$ec_lang['lpn_diag_dangling_link']='ቧንቧ ወይም ፓምፕ ከዚህ በኋላ ወደሌለ ነጥብ ይገናኛል፦';
$ec_lang['lpn_diag_unreachable']='እነዚህ ነጥቦች ወደ ማጠራቀሚያ ወይም ታንክ የሚወስድ መንገድ የላቸውም፦';
// Tom, 2026-10-09: a node nothing connects to a source is left out of the run, not refused. The
// ids stand in the status bar until the network changes. Said in EPANET's own terms (junction,
// reservoir, tank) and never as an error, because the run happened.
$ec_lang['lpn_omitted_note']='ወደ ማጠራቀሚያ ወይም ታንክ የሚወስድ መንገድ ስለሌላቸው ከዚህ ስራ ተወግደዋል፦ {ids}';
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
$ec_lang['lpn_engine_fetching']='የEPANET ፈታች በማውረድ ላይ። አንድ ጊዜ ወርዶ በዚህ መሣሪያ ላይ ይቀመጣል፣ ስለዚህ ከዚያ በኋላ ከመስመር ውጭም ይሠራል።';
$ec_lang['lpn_engine_ready']='የEPANET ፈታች አሁን በዚህ መሣሪያ ላይ ተቀምጧል፣ ከመስመር ውጭም ይሠራል።';
$ec_lang['lpn_engine_unavailable']='የEPANET ፈታች ማውረድ አልተቻለም፣ ስለዚህ አብሮ የተሰራው ፈታች ይህን መረብ ያስኬደዋል። አንድ ጊዜ ከኢንተርኔት ጋር ከተገናኙ በኋላ የEPANET ፈታች በዚህ መሣሪያ ላይ ይቀመጣል።';
// The cause-specific sibling: {reason} is lpn_time_engine_fetch_failed (only a download can reach this notice).
// Offline keeps the sentence above. {wrong} in lpn_time_engine_run_failed is filled with lpn_wrong_btn.
$ec_lang['lpn_engine_unavailable_why']='የEPANET ፈታች ሊወርድ አልቻለም፣ ስለዚህ አብሮ የተሰራው ፈታች ይህን መረብ አስኬደው። {reason}';
$ec_lang['lpn_engine_needed_loading']='እየገነቡ ሳሉ የEPANET ፈታች እየተጫነ ነው። ሙሉ በሙሉ ከተጫነ በኋላ ውጤቶች ይገኛሉ።';
// **THE WAIT, SAID OUT LOUD, WITH A NUMBER ON IT** (ROADMAP Task 608). The first sentence is Tom's
// own, 2026-09-08, and "Continue working" is the half that matters: it says the page is not frozen.
// The other two are the progress readout, which is a whole sentence of its own so a language can
// put the number where it belongs. There is no invented percentage: where the transfer does not
// state a total, the kilobytes are reported instead and the reader is told why.
// The bar under that sentence is named for a screen reader, which cannot see it fill.
$ec_lang['lpn_engine_bar_label']='የፈታች መጫኛ ሂደት';
$ec_lang['lpn_engine_wait']='ፈታች እየተጫነ ነው። ውጤቶች ለጥቂት ጊዜ ይዘገያሉ። መስራትዎን ይቀጥሉ።';
$ec_lang['lpn_engine_wait_pct']='ፈታች {percent}% ተጭኗል።';
$ec_lang['lpn_engine_wait_bytes']='ፈታች እስካሁን {kb} ኪባ ተጭኗል። ጠቅላላው መጠን ስለማይታወቅ የተጠናቀቀው መቶኛ አይታወቅም።';
$ec_lang['lpn_engine_needed_failed']='የEPANET ፈታች እስካሁን አልተጫነም፣ አሁንም ሊጫን አይችልም፣ ስለዚህ አብሮ የተሰራው ፈታች ይህን መረብ ያስኬደዋል። ከኢንተርኔት ጋር ሲገናኙ EPANET ይጫናል።';
$ec_lang['lpn_engine_needed_failed_why']='የEPANET ፈታች ሊጫን አልቻለም፣ ስለዚህ አብሮ የተሰራው ፈታች ይህን መረብ አስኬደው። {reason}';
$ec_lang['lpn_diag_valve_on_fixed_head']='እነዚህ ቫልቮች በቀጥታ ከማጠራቀሚያ ወይም ከታንክ ጋር ይገናኛሉ፣ ይህም በዚያ ነጥብ ላይ የሃይድሮሊክ ደረጃን ይወስናል፣ ስለዚህ ቫልቩ የሚቆጣጠረው ምንም የለም። በቫልቩና በማጠራቀሚያው ወይም በታንኩ መካከል አጭር ቧንቧ ያስገቡ፦';
$ec_lang['lpn_diag_not_converged']='መፍትሄ አልተገኘም። እንደ ዜሮ ዲያሜትር ያሉ በእውነታው የማይቻሉ ዋጋዎችን ያረጋግጡ።';
// **THE NUMBERS ARE DRAWN AND MARKED, NOT THROWN AWAY** (ROADMAP Task 565). A solve that did not
// converge still produced the last iterate, and that is every number this page has -- refusing to
// draw it leaves nothing on screen and tells the user less, not more. So it is drawn and the status
// bar leads with this. `lpn_diag_not_converged` above is still the message for a solve that gave us
// nothing at all; these are for one that gave us something we do not vouch for.
// "Converge" is the profession's word and EPANET's own, and is deliberately not simplified.
$ec_lang['lpn_diag_not_converged_drawn']='ስሌቱ አልረጋም። እነዚህ ቁጥሮች የመጨረሻው ሙከራ እንጂ መልስ አይደሉም። አይጠቀሙባቸው።';
$ec_lang['lpn_diag_not_converged_trials']='{iterations} ድግግሞሽ በኋላ ቆሟል።';
// Both numbers are EPANET's own, read back from the engine after the run. The accuracy is the one
// the engine actually used, which is not always the one the project asked for.
$ec_lang['lpn_diag_not_converged_error']='{iterations} ድግግሞሽ በኋላ በ{error} አንጻራዊ ስህተት ቆሟል፣ ይህም የ{accuracy} ትክክለኛነት ቅንብር ላይ አልደረሰም።';
$ec_lang['lpn_field_roughness']='ሻካሪነት';
// Which coefficient this is was invisible: assembleModel() hardcodes Hazen-Williams, so a user
// typing a Manning n of 0.013 into it got nonsense with no warning. Revisit when a friction-method
// selector lands (see numberFieldPlain()'s own note).
$ec_lang['lpn_field_roughness_tip']='የHazen-Williams C። ከፍ ያለ ቁጥር ለስላሳ ቧንቧ ማለት ነው፦ ለአዲስ ፕላስቲክ በግምት 150፣ ለአዲስ ብረት ወይም ብረት ብረት 130፣ ለአሮጌ ቧንቧ 100።';
$ec_lang['lpn_field_length']='ርዝመት';
// Task 643 (Tom, 2026-10-14): an Auto length is the slope distance. No claim about accuracy (Task 641).
$ec_lang['lpn_field_length_slope_tip']='የቧንቧ ርዝመት። አውቶማቲክ ሲመረጥ ርዝመቱ በቁልቁለቱ ላይ ይለካል፦ የተሳለው ርዝመት ከሁለቱ ጫፍ ነጥቦች መካከል ካለው የከፍታ ልዩነት ጋር ተጣምሮ።';
$ec_lang['lpn_field_from']='ከ';
$ec_lang['lpn_field_to']='ወደ';
// Tom, 2026-10-09: From and To are editable text. Said in the box a refused ID is said in.
$ec_lang['lpn_link_end_unknown']='መለያው {id} የሆነ ነጥብ የለም።';
$ec_lang['lpn_link_end_same']='ከ እና ወደ የተለያዩ ነጥቦች መሆን አለባቸው።';
// Tom, 2026-10-09: "Break link for node?", adapted to name the pipe. The two answers are Yes and No
// because No is not a cancel: it places the node where it was pressed, joined to nothing.
$ec_lang['lpn_split_pipe_ask']='ቧንቧ {id} በዚህ ነጥብ ይከፈል?';
// Object snap (Task 782). The tip beside the snap glyph on a pipe vertex: "Pipe 10, vertex 2". A node
// or a pipe is named by its type word and ID alone.
$ec_lang['lpn_snap_vertex']='{link}፣ መታጠፊያ {n}';
// A tank, reservoir or junction snapped onto a node of another type is placed at exactly that
// position. Two nodes at one point are legal in EPANET, and the map cannot show that they are separate.
$ec_lang['lpn_snap_node_on_node']='{new} በ{target} ቦታ ላይ ተቀመጠ። ሁለቱ ነጥቦች አልተገናኙም።';
// The same, for a node DRAGGED onto another node.
$ec_lang['lpn_snap_moved_on_node']='{moved} ወደ {target} ቦታ ተንቀሳቀሰ። ሁለቱ ነጥቦች አልተገናኙም።';
// The Shape (Task 779): map annotation, a point, a polyline or a polygon. Tom, 2026-10-06: "Either
// way, we call it a 'Shape'". The tip beside the snap glyph on a Shape point: "Shape S1, point 2".
$ec_lang['lpn_snap_shape_point']='{shape}፣ ነጥብ {n}';
// Plain-text wording of the concept mphl_total_junction_k/mphl_junction_loss already own (their
// values carry k<sub>m</sub> markup, incompatible with this popup's textContent-only fields) --
// Tom, 2026-07-30, "default to 2" matches mphl_total_junction_k_tip's own stated default exactly.
// ---- Valve fields (Task 248 phase 2) ----
// THE SETTING IS A DIFFERENT QUANTITY FOR EACH TYPE, which is why there are three labels here and
// not one "Setting". A pressure, a flow and a bare loss coefficient are not the same number in
// different units, and one shared label would have to be vague enough to cover all three.
$ec_lang['lpn_field_valve_type']='የቫልቭ አይነት';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_type_tip']='የቫልቭ ዓይነት። የመቆጣጠሪያ ቫልቭ (TCV) ቋሚ ኪሳራ ይተገብራል። PRV፣ PSV እና FCV ግፊት ወይም ፍሰት ይጠብቃሉ፣ የሃይድሮሊክ ሁኔታዎች ሲለወጡም ሙሉ በሙሉ ይከፈታሉ፣ ይዘጋሉ ወይም በከፊል ይዘጋሉ። PBV ቋሚ ግፊት ያስወግዳል፣ GPV ደግሞ የሄድ ኪሳራ ኩርባን ይከተላል። ዓይነቶቹ የተለያዩ የሃይድሮሊክ ባህሪያትን ይቆጣጠራሉ፣ ስለዚህ ዓይነቱ ሲቀየር ቅንብሮች ሊጠፉ ይችላሉ።';
// THE ENGLISH IS ELLIPTICAL ON PURPOSE -- the noun "valve" is dropped because the dropdown above
// already says "Valve type" -- so a translator meets a bare modifier with no head noun, and
// "throttle" alone pulls hard toward a car accelerator. Each _syn supplies the noun plus alternates
// (Wave 0, sprint 316; wording approved by Tom 2026-08-14, who rejected "pressure holding" for PSV).
$ec_lang['lpn_valve_type_tcv']='መቆጣጠሪያ (TCV)';
$ec_lang['lpn_valve_type_prv']='ግፊት ቀናሽ (PRV)';
$ec_lang['lpn_valve_type_psv']='ግፊት አስጠባቂ (PSV)';
$ec_lang['lpn_valve_type_fcv']='ፍሰት መቆጣጠሪያ (FCV)';
// The two EPANET valve types this page used to substitute with an open pipe (Task 248, 2026-08-17).
// Both keep EPANET's own name and initials, for the same reason the four above do: an engineer who
// knows the model knows these letters, and a name of our own invention would make them look up ours.
$ec_lang['lpn_valve_type_pbv']='ግፊት ሰባሪ (PBV)';
$ec_lang['lpn_valve_type_gpv']='አጠቃላይ አገልግሎት (GPV)';
$ec_lang['lpn_field_valve_setting_drop']='የግፊት ቅናሽ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_drop_tip']='ቫልቩ የሚያስወግደው ግፊት። ግፊት ሰባሪ ቫልቭ ውሃው በየትኛውም አቅጣጫ ቢፈስ ሁልጊዜ በትክክል ይህን ያህል ግፊት ያስወግዳል። በቫልቩ ላይ ያለ ቅናሽ ነው እንጂ የሚያስጠብቀው ግፊት አይደለም።';
$ec_lang['lpn_inp_drop_gpv_curve']='ይህ ቫልቭ በፋይሉ ውስጥ የሌለ የሄድ ኪሳራ ኩርባ ይጠቅሳል። ቫልቩ ያለ ኩርባ ገብቷል፣ ስለዚህ ኩርባ እስኪመረጥ ድረስ ሙሉ በሙሉ ክፍት ሆኖ ይቆያል።';
$ec_lang['lpn_gpv_curve_source']='የቫልቭ ሄድ ኪሳራ ኩርባ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_gpv_curve_source_tip']='በቤተመዛግብት ሳጥን ውስጥ ያለው በእያንዳንዱ ፍሰት በዚህ ቫልቭ በኩል ያለውን የሄድ ኪሳራ የሚሰጥ ኩርባ። ብዙ ቫልቮች ተመሳሳዩን ኩርባ ሊጠቀሙ ይችላሉ፣ እዚያ ማስተካከል ሁሉንም ይለውጣል።';
$ec_lang['lpn_field_valve_setting_pressure']='የግፊት ቅንብር';
$ec_lang['lpn_field_valve_setting_pressure_tip']='ግፊት ቀናሽ ቫልቭ ከወደ ታች ባለ ፍሰት ጎኑ ያለውን ግፊት በዚህ ዋጋ ወይም ከዚህ በታች ያቆያል። ግፊት አስጠባቂ ቫልቭ ከወደ ላይ ባለ ፍሰት ጎኑ ያለውን ግፊት በዚህ ዋጋ ወይም ከዚህ በላይ ያቆያል።';
$ec_lang['lpn_field_valve_setting_flow']='የፍሰት ቅንብር';
$ec_lang['lpn_field_valve_setting_flow_tip']='በቫልቩ የሚያልፍ ከፍተኛ ፍሰት። ፍሰቱ ከዚህ ዋጋ ሲያንስ፣ ቫልቩ ሙሉ በሙሉ ክፍት ነው እና ምንም ኪሳራ አይጨምርም።';
$ec_lang['lpn_field_valve_setting']='ቅንብር';
$ec_lang['lpn_field_valve_setting_loss']='የኪሳራ ቅንጅት';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_loss_tip']='በመቆጣጠሪያ ቫልቩ የሚወገድ ሄድ፣ እንደ የፍጥነት ሄድ ብዜት። ሙሉ በሙሉ ክፍት ለሆነ ቫልቭ 0 ይጠቀሙ። ይህ አንድ ዋጋ የመቆጣጠሪያ ቫልቭ ሙሉ ኪሳራ ነው።';
$ec_lang['lpn_field_valve_diameter_tip']='የቫልቭ መክፈቻ ዲያሜትር። በቫልቩ ውስጥ ያለው ፍጥነት ከዚህ ዲያሜትር ይሰላል፣ ኪሳራውም ከዚያ ፍጥነት።';
$ec_lang['lpn_field_valve_km_tip']='ቫልቩ ሙሉ በሙሉ ክፍት ሲሆን በቫልቩ አካል ውስጥ የሚያልፍ ኪሳራ፣ ከቫልቩ ቅንብር ከሚመጣ ማንኛውም ኪሳራ በተጨማሪ። እንደ የፍጥነት ሄድ ብዜት ይገለጻል። ችላ ለማለት 0 ይጠቀሙ።';
$ec_lang['lpn_field_km']='ጥቃቅን (አካባቢያዊ) ኪሳራ ኮፊሸንት፣ k';
// Short form of the same concept, for the two NARROW uses: the Labels checkbox list and the on-map
// legend beside it. Per CLAUDE.md's rule that a shared label must fit its narrowest use, these get
// their own key rather than being asked to carry the full popup-field wording -- an on-map legend
// entry reading "Minor (local) loss coefficient, km" would set the width of the whole legend box.
$ec_lang['lpn_field_km_short']='ጥቃቅን ኪሳራ፣ k';
// **A PUMP NAMES A CURVE IN THE LIBRARY** (Task 586, Tom: *"move all pump curve data to the Library
// under curves and leave only curve references in the pump properties"*). `lpn_pump_curve_own` and
// `lpn_pump_curve_ref_note` went with the change: they were the two halves of `curveRef`, which
// named ANOTHER PUMP to copy points from because there was nothing else to point at. Two pumps on
// one curve name the same curve now, so there is no borrow to describe.
$ec_lang['lpn_pump_curve_source']='የፓምፕ ሄድ ኩርባ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pump_curve_source_tip']='በቤተመዛግብት ሳጥን ውስጥ ያለው በእያንዳንዱ ፍሰት ይህ ፓምፕ የሚጨምረውን ሄድ የሚሰጥ ኩርባ። ብዙ ፓምፖች ተመሳሳዩን ኩርባ ሊጠቀሙ ይችላሉ፣ እዚያ ማስተካከል ሁሉንም ይለውጣል።';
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
$ec_lang['lpn_field_desc']='መግለጫ';
// THE THREE THINGS SOMEBODY HAS TO KNOW, and the third is the one nothing else on the page says: a
// description is free text, so the tag's one-word rule does NOT apply to it, but a line break cannot
// be written as a trailing comment and is turned into a space. The tip says what the field is for
// first, because that is what a reader of a blank box wants.
// **THE ELEMENT'S TAG** (Task 579, EPANET's `[TAGS]`). Deliberately not called a "label": on this
// page a Label is our own annotation and a Text is EPANET's label, and a third word in that
// neighbourhood is the collision CLAUDE.md's vocabulary rule exists to stop. Tag is EPANET's own
// word for this and a hydraulic engineer already knows it.
$ec_lang['lpn_field_tag']='ተለጣፊ';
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
$ec_lang['lpn_field_tag_tip']='ተለጣፊ እንደ ግፊት ዞን ወይም የስራ ትዕዛዝ ያለ የፈለጉትን ትርጉም ሊይዝ ይችላል። እዚህም ሆነ በEPANET ውስጥ ምንም ስሌት አያነበውም። ተለጣፊ አንድ ቃል ብቻ ነው፦ EPANET በመጀመሪያው ክፍት ቦታ ላይ ማንበብ ያቆማል፣ ስለዚህ ሲተይቡ ክፍት ቦታ ውድቅ ይደረጋል። ወደ EPANET ፋይል ውስጥ ገብቶ ይወጣል።';
$ec_lang['lpn_pump_effic_curve']='የፓምፕ ብቃት ኩርባ';
$ec_lang['lpn_pump_effic_curve_tip']='በቤተመዛግብት ሳጥን ውስጥ ያለው በእያንዳንዱ ፍሰት የዚህን ፓምፕ ብቃት የሚሰጥ ኩርባ። ብዙ ፓምፖች ተመሳሳዩን ኩርባ ሊጠቀሙ ይችላሉ፣ እዚያ ማስተካከል ሁሉንም ይለውጣል። ይህ ፓምፕ ማጣቀሻውን ብቻ ይይዛል፤ ነጥቦቹ ራሳቸው የሚነበቡትና የሚስተካከሉት በቤተመዛግብት፣ ኩርባዎች ስር ነው።';
// **THE STRINGS EVERY CURVE CONTROL SHARES** (Task 586). One chooser serves a pump's head curve, a
// pump's efficiency curve and a valve's head-loss curve, so its fixed entries are keyed once.
$ec_lang['lpn_curve_none']='ምንም ኩርባ አልተመረጠም';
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
$ec_lang['lpn_curve_kind_head']='የፓምፕ ሄድ';
$ec_lang['lpn_curve_kind_effic']='የፓምፕ ብቃት';
$ec_lang['lpn_curve_kind_volume']='የታንክ መጠን';
$ec_lang['lpn_curve_kind_headloss']='የቫልቭ ሄድ ኪሳራ';
// **NOT A FIFTH KIND.** A curve whose file states no type comment and which nothing references, so
// there is nothing to state. It is never offered as a choice; it is only shown, already selected,
// on a curve in that state, so it can be seen and changed.
$ec_lang['lpn_curve_kind_generic']='ዓይነት አልተገለጸም';
// A volume curve's second column. It has no unit family on this page and is carried as the file's
// own number, so the heading names the quantity and no unit.
$ec_lang['lpn_curve_volume_col']='መጠን';
$ec_lang['lpn_pump_effic_col']='ብቃት';
// The pump's own efficiency curve, editable since Task 585. Growable where the head curve's table
// is three fixed rows, because this page FITS a head curve from at most three points while EPANET
// reads an efficiency curve directly: truncating an imported five-point curve would be rewriting
// numbers that are the user's.
$ec_lang['lpn_pump_effic_global']='ይህ ፓምፕ የተመረጠ የብቃት ኩርባ የለውም፣ ስለዚህ ለጠቅላላው መረብ በተዘጋጀው ብቃት፣ {percent}፣ ይሮጣል።';
$ec_lang['lpn_pump_effic_unstated']='ይህ ፓምፕ {name} የተባለውን የብቃት ኩርባ ይጠቅሳል፣ ያንንም በዚህ ፕሮጀክት ውስጥ ምንም ነገር አልገለጸውም፣ ስለዚህ ለጠቅላላው መረብ በተዘጋጀው ብቃት፣ {percent}፣ ይሮጣል።';
// Persistent mode-hint line (Task 146.01 follow-up, 2026-07-30): whole sentences, not composed
// from a "Mode:" prefix + the tool's own label, per CLAUDE.md's concept-level label reuse rule --
// word order/grammar around a mode name varies by language, so each mode gets its own full string.
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_select']='ሁነታ፦ ምረጥ። አካልን፣ ምልክትን ወይም ጽሑፍን ለማየት ወይም ለመቀየር ይምረጡት። ነጥብን፣ ምልክትን ወይም ጽሑፍን ለማንቀሳቀስ ይጎትቱ። በቧንቧ ውስጥ ያሉ መታጠፊያዎችን ለመጨመር ወይም ለማስወገድ የመታጠፊያዎች መሣሪያ ይጠቀሙ።';
$ec_lang['lpn_mode_delete']='ሁነታ፦ ሰርዝ። ለመሰረዝ በካርታው ላይ አካልን ጠቅ ያድርጉ።';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_vertices']='ሁነታ፦ መታጠፊያዎች። የእያንዳንዱ ቧንቧ መታጠፊያዎች እንደ ትናንሽ ካሬ መያዣዎች ይታያሉ። መታጠፊያ ለመጨመር በቧንቧ ላይ ነጥብ ያመልክቱ፣ ለማስወገድ መያዣ ይምረጡ፣ ወይም ለማንቀሳቀስ መያዣ ይጎትቱ። በዚህ ሁነታ በካርታው ላይ ሌላ ምንም ነገር ሊቀየር አይችልም።';
$ec_lang['lpn_mode_zoom_window']='ሁነታ፦ የማጉያ መስኮት። ለማጉላት በካርታው ላይ የሳጥን ሁለት ተቃራኒ ማዕዘኖችን ያመልክቱ፣ ወይም አንዱን ይጎትቱ።';
// One-shot notice when the Delete key is pressed with nothing picked (Task 415). It has to name the
// gesture, because the whole point of the change is that the order is now subject, then verb.
$ec_lang['lpn_select_first']='ምንም አልተመረጠም። መጀመሪያ በካርታው ላይ አካል ይምረጡ፣ ከዚያም ሰርዝ ይጫኑ።';
$ec_lang['lpn_mode_add_junction']='ሁነታ፦ መገናኛ ጨምር። መገናኛ ለማስቀመጥ በካርታው ላይ ቦታ ያመልክቱ። አካሎችን፣ ምልክቶችንና ጽሑፍን ለመቀየር ወይም ለማንቀሳቀስ ወደ ምረጥ ሁነታ ይቀይሩ።';
$ec_lang['lpn_mode_add_reservoir']='ሁነታ፦ ማጠራቀሚያ ጨምር። ማጠራቀሚያ ለማስቀመጥ በካርታው ላይ ቦታ ያመልክቱ። አካሎችን፣ ምልክቶችንና ጽሑፍን ለመቀየር ወይም ለማንቀሳቀስ ወደ ምረጥ ሁነታ ይቀይሩ።';
$ec_lang['lpn_mode_add_tank']='ሁነታ፦ ታንክ ጨምር። ታንክ ለማስቀመጥ በካርታው ላይ ቦታ ያመልክቱ። አካሎችን፣ ምልክቶችንና ጽሑፍን ለመቀየር ወይም ለማንቀሳቀስ ወደ ምረጥ ሁነታ ይቀይሩ።';
$ec_lang['lpn_mode_add_pipe']='ሁነታ፦ ቧንቧ ጨምር። ለማገናኘት የመነሻ ነጥብ ከዚያም የመድረሻ ነጥብ ይምረጡ። መስመሩን ለማጠፍ በመካከል ባለው ክፍት ቦታ ላይ ነጥቦችን ያመልክቱ፣ ወይም እንደገና ለመጀመር Escape ይጫኑ። አካሎችን፣ ምልክቶችንና ጽሑፍን ለመቀየር ወይም ለማንቀሳቀስ ወደ ምረጥ ሁነታ ይቀይሩ።';
$ec_lang['lpn_mode_add_pump']='ሁነታ፦ ፓምፕ ጨምር። ለማገናኘት የመነሻ ነጥብ ከዚያም የመድረሻ ነጥብ ይምረጡ። መስመሩን ለማጠፍ በመካከል ባለው ክፍት ቦታ ላይ ነጥቦችን ያመልክቱ፣ ወይም እንደገና ለመጀመር Escape ይጫኑ። አካሎችን፣ ምልክቶችንና ጽሑፍን ለመቀየር ወይም ለማንቀሳቀስ ወደ ምረጥ ሁነታ ይቀይሩ።';
$ec_lang['lpn_mode_add_valve']='ሁነታ፦ ቫልቭ ጨምር። ለማገናኘት የመነሻ ነጥብ ከዚያም የመድረሻ ነጥብ ይምረጡ። መስመሩን ለማጠፍ በመካከል ባለው ክፍት ቦታ ላይ ነጥቦችን ያመልክቱ፣ ወይም እንደገና ለመጀመር Escape ይጫኑ። አካሎችን፣ ምልክቶችንና ጽሑፍን ለመቀየር ወይም ለማንቀሳቀስ ወደ ምረጥ ሁነታ ይቀይሩ።';
// Text was wrong (Tom, 2026-07-30): "click a node first to anchor it there" implied a two-click
// sequence (click node, THEN click to place), but placing near a node anchors it in that ONE click.
$ec_lang['lpn_mode_add_text']='ሁነታ፦ ጽሑፍ ጨምር። ጽሑፍ ለማስቀመጥ በካርታው ላይ ቦታ ያመልክቱ። ጽሑፉን ከነጥብ ጋር ለማያያዝ ወደ ነጥቡ ቅርብ ቦታ ያመልክቱ። አካሎችን፣ ምልክቶችንና ጽሑፍን ለመቀየር ወይም ለማንቀሳቀስ ወደ ምረጥ ሁነታ ይቀይሩ።';
$ec_lang['lpn_mode_add_chain']='ሁነታ፦ የመገናኛና ቧንቧ ሰንሰለት። መገናኛ ለመጨመር በካርታው ላይ ነጥብ ያመልክቱ፣ ከዚያም ቧንቧና መገናኛ ለመጨመር እያንዳንዱን ቀጣይ ነጥብ ያመልክቱ። ከነባር ነጥብ ለመቀጠል እሱን ያመልክቱ። ሰንሰለቱን ለመጨረስ Escape ይጫኑ። አካሎችን፣ ምልክቶችንና ጽሑፍን ለመቀየር ወይም ለማንቀሳቀስ ወደ ምረጥ ሁነታ ይቀይሩ።';
$ec_lang['lpn_mode_add_shape']='ሁነታ፦ ስዕል ጨምር። እያንዳንዱን ነጥብ ያመልክቱ። ለመጨረስ የመጨረሻውን ነጥብ እንደገና ያመልክቱ ወይም Enter ይጫኑ፤ ፖሊጎን ለመዝጋት የመጀመሪያውን ነጥብ ያመልክቱ።';
// Toolbar button tips (Tom, 2026-07-30): hover/tap explanations on the two buttons a new user is
// most likely to miss the point of -- that Select is what you use to edit/move things, and that a
// label itself can be dragged. Both economize on translation for later, per CLAUDE.md's tip-only
// whole-label-wrap convention -- the button itself is already the click target (no separate "?"
// glyph needed), so the tip goes straight on the button as a title, matched to the .ec-help class.
$ec_lang['lpn_tip_select']='በካርታው ላይ አካሎችንና የጽሑፍ ንጥሎችን ለመምረጥ፣ ለማንቀሳቀስ እና ለመጎተት፣ ወይም ካርታውን ለማንቀሳቀስ ይህን ሁነታ ይጠቀሙ። ይህ ነባሪው ሁነታ ነው። በሂደት ላይ ያለውን ተግባር ለመሰረዝ Esc አንድ ጊዜ ይጫኑ፤ ምርጫውን ለማንሳት Esc እንደገና ይጫኑ።';
// Edited by TGH 2026-09-07
$ec_lang['lpn_method_switch_confirm']='የግጭት ዘዴውን መቀየር በቧንቧዎችዎ ላይ የገቡትን የሻካሪነት ቁጥሮች አይቀይርም፣ ለአንድ ዘዴ የተዘጋጀ ሻካሪነትም ለሌላው ትርጉም የለውም። ከዚህ በኋላ እያንዳንዱን ቧንቧ ያረጋግጡ። ያም ሆኖ ይቀየር?';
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
$ec_lang['lpn_field_closed']='ዝግ';
$ec_lang['lpn_field_closed_tip']='ውሃ እንዳያልፍበት ይህን ቧንቧ ይዝጉ። ቧንቧው በካርታው ላይ ይቆያል፣ ቁጥሮቹንም ሁሉ ይይዛል፣ በማንኛውም ጊዜም እንደገና ሊከፈት ይችላል።';
$ec_lang['lpn_field_x']='X';
$ec_lang['lpn_field_y']='Y';
// A geographic project's coordinates (Task 145). The SAME two rows as X and Y, in the vocabulary
// that project uses -- longitude is the x one and latitude the y one, which is the opposite order
// from the "lat, long" a person says out loud.
$ec_lang['lpn_field_lon']='ኬንትሮስ';
$ec_lang['lpn_field_lat']='ኬክሮስ';
// The two axes of a projected coordinate system, named as a surveyor names them. Read in PUBLIC
// order, northing first, which is the same order the latitude above is read in.
$ec_lang['lpn_field_northing']='ኖርዚንግ';
$ec_lang['lpn_field_easting']='ኢስቲንግ';
// layout: status strip. The one-line readout at the bottom of the map, where the full words
// spend most of the line. A surveyor reads these off a single letter; use your language's own.
$ec_lang['lpn_field_northing_abbr']='N';
$ec_lang['lpn_field_easting_abbr']='E';
// layout: table heading, the Vertices column's order hint "(Lat/Lon|Lat/Lon|...)" (Tom, 2026-09-28).
// The short forms of Latitude and Longitude above, in a narrow column heading; use your language's
// own customary abbreviation.
$ec_lang['lpn_field_lat_abbr']='ኬክ';
$ec_lang['lpn_field_lon_abbr']='ኬንድ';
// Task 674: the coordinate rows on a node are typeable, so the six axis names above now label an
// INPUT as well as a readout. One tip for both boxes, because one sentence is true of both, and it
// states the thing a reader cannot see: a position is shared by every scenario, exactly as it is
// when the node is dragged.
$ec_lang['lpn_field_coord_tip']='ይህን ነጥብ በትክክል ለማስቀመጥ የመጋጠሚያ ቦታ ያስገቡ። በሁኔታ ውስጥ ይህ ቦታ እንደ መጎተት በዚያ ሁኔታ ውስጥ ብቻ ይተገበራል፤ በመሠረት ውስጥ ግን ነጥቡን በሁሉም ሁኔታ ውስጥ ያስቀምጣል።';
// Refused, and it says what the range is. Only a geographic project has one: Web Mercator has no
// finite y at the poles, so a latitude past the cut-off would put the node nowhere at all.
$ec_lang['lpn_coord_off_world']='ያ ከካርታው ውጪ ነው። የPseudo Mercator ኬክሮስ ከ-85.05 እስከ 85.05 ድረስ ነው፣ ኬንትሮስም ከ-180 እስከ 180 ድረስ ነው።';
$ec_lang['lpn_field_text_size']='የመጠን ብዜት';
// **SHOW AT ALL ZOOM LEVELS** (Task 705). A Text object is authored content, so it ships exempt
// from the labeling threshold and this switch is how a note is made to fade out with the generated
// labels instead. Unticking it is the only way a Text object has ever hidden because of the zoom.
$ec_lang['lpn_field_text_all_zoom']='በሁሉም የማጉላት ደረጃዎች አሳይ';
$ec_lang['lpn_field_text_all_zoom_tip']='ምንም ያህል ርቀት ቢያሳንሱ ይህን ጽሑፍ በሥዕሉ ላይ ያቆዩት። ምልክቱን ሲያስወግዱ፣ እይታው በካርታ ስር ከተዘጋጀው የምልክት አሰጣጥ ወሰን በላይ ሲሰፋ ጽሑፉ ከሌሎቹ ምልክቶች ጋር ይደበቃል።';
$ec_lang['lpn_tool_labels']='ምልክቶች';
$ec_lang['lpn_labels_heading_node']='የነጥብ ምልክቶች';
$ec_lang['lpn_labels_heading_link']='የግንኙነት ምልክቶች';
// "Apply to all" beside each ID prefix (ROADMAP Task 345): an ID prefix normally governs only the assets
// you draw from now on, and this is the way to say "I meant the ones already here". {n} and
// {skipped} are whole numbers; {prefix} is the text the user typed.
$ec_lang['lpn_settings_apply_to_all']='በሁሉም ላይ ተግብር';
$ec_lang['lpn_settings_apply_to_all_tip']='ቀድሞ የተሳለ የዚህ ዓይነት እያንዳንዱ አካል የመለያው ቅድመ ቅጥያ በዚህ ጽሑፍ ይተካል። እያንዳንዱ በመለያው መጨረሻ ላይ ያለውን ቁጥር ይይዛል። በቁጥር የማያልቅ መለያ አይለወጥም።';
$ec_lang['lpn_confirm_apply_prefix']='መለያዎቻቸው በ{prefix} እንዲጀምሩ {n} አካሎችን እንደገና ይሰይሙ? እያንዳንዱ በመለያው መጨረሻ ላይ ያለውን ቁጥር ይይዛል።';
$ec_lang['lpn_prefix_applied']='እንደገና የተሰየሙ አካሎች፦ {n}። ያልተቀየሩ አካሎች፦ {skipped}።';
$ec_lang['lpn_labels_suffix_gradient_tip']='በካርታ ምልክቶች ላይ ከሄድ ኪሳራ ቅልመት በኋላ የሚጨመር ጽሑፍ። እዚህ የመቶኛ ምልክት አያስገቡ። መለኪያ ክፍሎቹ መቶኛ ሲሆኑ በራስ-ሰር ይጨመራል።';
$ec_lang['lpn_labels_separator']='በዋጋዎች መካከል ያለ ጽሑፍ';
$ec_lang['lpn_labels_separator_tip']='ከአንድ ንብረት ወደ ቀጣዩ ባለ ምልክት ላይ ያለ ጽሑፍ። ነባሪው ክፍት ቦታ ነው።';
// The Drop column in the Labels box (ROADMAP Task 397; inverted by Task 445). Both tips say "1 is
// dropped first", because that one sentence is what the two columns share; what differs is WHAT the
// number orders, and each tip says which. Kept plain and short: these sit on a small box in a
// crowded row. 'lpn_labels_priority' is the term of art and is used only inside the two tips now --
// the column itself is headed by the word below.
$ec_lang['lpn_labels_priority']='የመጣል ቅደም ተከተል';
// Edited by TGH 2026-09-07
// NAMES ALL THREE RULES, because they are not settable and so the tip is the only place a user can
// learn them (Tom, 2026-08-16). His own draft of this sentence said "lowest flow"; a flow is a link
// value and this box is on a node row, so it reads as demand here.
// Edited by TGH 2026-09-07
$ec_lang['lpn_labels_priority_node_tip']='ምልክቱ በማይገባበት ጊዜ ዋጋዎች የሚተዉበት ቅደም ተከተል። 1 ቁጥር የተሰጠው ዋጋ መጀመሪያ ይተዋል። አንድ ዋጋ ብቻ ቀርቶ ሁለት ምልክቶች አሁንም ሲደራረቡ፣ አንዱ ይደበቃል፦ ዝቅተኛ ፍላጎት ያለው፣ ግፊቱ ከክልሉ መካከል ጋር የቀረበ የሆነ፣ ወይም ከፍታው ወይም ሄዱ ከጎረቤት ነጥቦቹ ጋር ይበልጥ የሚመሳሰል የሆነው።';
// Column headings for the Labels box rows. Short because they sit over boxes 3.5 to 4.5 em wide, and
// the row's own field name is the wide column beside them.
$ec_lang['lpn_labels_col_before']='በፊት';
$ec_lang['lpn_labels_col_after']='በኋላ';
$ec_lang['lpn_labels_col_decimals']='አስርዮሽ';
// ---- R-326..R-334 (2026-09-26): Show order, Use units, the customer Drop column, the new rows ----
// "Show" heads the Show order column beside Drop (Tom, R-329: "I don't like that ID needs to
// display first, but also may need to drop first."). As short as "Drop" and for the same reason:
// it heads a box about three characters wide, and its tip carries the whole meaning.
$ec_lang['lpn_labels_show_tip']='ዋጋዎች በምልክት ላይ የሚታዩበት ቅደም ተከተል። ቁጥር 1 የተባለው ዋጋ መጀመሪያ ይመጣል፦ በተደራረበ ምልክት አናት ላይ፣ በአንድ መስመር ምልክት ደግሞ በመጀመሪያ።';
// Tom's own words for the control (R-331: "a code or a toggle to 'Use units' for the After string").
// It heads a narrow column and names each row's tick box.
$ec_lang['lpn_labels_use_units']='መለኪያ ክፍል ተጠቀም';
$ec_lang['lpn_labels_use_units_tip']='መለኪያ ክፍሉን በበኋላ ሳጥን እና በምልክቱ ላይ ለማሳየት፣ እና መለኪያ ክፍሎች ሲቀየሩ ለማዘመን ይምረጡ። የራስዎን በኋላ ጽሑፍ ለማስገባት ያጽዱ።';
// EPANET's own name for a link's starting state, beside the Status row, which is the run's answer.
$ec_lang['lpn_labels_init_status']='የመነሻ አቋም';
// The Symbology index, reworked (Tom, R-333: "Node labels, Node colors, Link labels, Link colors,
// Customer"). The two label entries reuse lpn_labels_heading_node/_link.
$ec_lang['lpn_settings_sym_node_colors']='የነጥብ ቀለሞች';
$ec_lang['lpn_settings_sym_link_colors']='የግንኙነት ቀለሞች';
$ec_lang['lpn_field_id']='መለያ';
$ec_lang['lpn_backdrop_menu']='የበስተጀርባ ምስል…';
$ec_lang['lpn_backdrop_add']='ጨምር';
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
$ec_lang['lpn_backdrop_scale']='በመምረጥ አዘጋጅ';
$ec_lang['lpn_backdrop_scale_entry']='በወርልድ ፋይል ወይም በካርታው ላይ ባለው የአንድ ፒክሰል መጠን አዘጋጅ';
// Scale FROM CURRENT, about a picked point (Tom, 2026-08-16). The relative sibling of the two
// absolute scale commands above: it changes the size by a factor and holds one point still, which
// is what the last stage of fitting an aerial photograph actually needs.
$ec_lang['lpn_backdrop_scale_from']='ካሁኑ መጠን፣ በመረጡት ነጥብ ዙሪያ አዘጋጅ';
$ec_lang['lpn_backdrop_scale_from_prompt1']='በበስተጀርባ ምስሉ ላይ ባለበት መቆየት ያለበትን ነጥብ ያመልክቱ።';
$ec_lang['lpn_backdrop_scale_from_prompt2']='ካሁኑ መጠኑ አዘጋጅ። 1 እንደነበረ ያደርገዋል፣ 1.1 በ10% ያሳድገዋል፣ 0.9 በ10% ያሳንሰዋል።';
$ec_lang['lpn_backdrop_scale_entry_prompt']='በካርታው ላይ የአንድ ፒክሰል መጠን ያስገቡ፣ ወይም ለምስሉ የወርልድ ፋይሉን ሙሉ ይዘት ይለጥፉ';
$ec_lang['lpn_backdrop_scale_entry_bad']='በካርታው ላይ ለአንድ ፒክሰል መጠን አንድ ቁጥር ይተይቡ፣ ወይም የወርልድ ፋይሉን ስድስቱንም መስመሮች ይለጥፉ።';
$ec_lang['lpn_backdrop_wld_bad']='ይህ የወርልድ ፋይል ምስሉን ያዞራል፣ ያንፀባርቃል ወይም ባልተመጣጠነ መንገድ ይዘረጋል። ካርታው ምስልን ማንቀሳቀስ እና በሁለቱም አቅጣጫዎች በእኩል መጠን ብቻ ማስፋት ወይም ማጥበብ ስለሚችል ፋይሉ አልተጠቀመም።';
$ec_lang['lpn_backdrop_unreadable']='ይህ ምስል በአሳሽዎ ሊታይ አይችልም። እንደ PNG ወይም JPEG አድርገው ካስቀመጡት በኋላ እንደገና ያክሉት።';
$ec_lang['lpn_backdrop_position']='አንቀሳቅስ';
$ec_lang['lpn_backdrop_remove']='አስወግድ';
$ec_lang['lpn_backdrop_remove_confirm']='የበስተጀርባ ምስሉን ያስወግዱ?';
// **THE WORLD MAP BEHIND A GRID DRAWING** (Task 646). Tom's own sentence is the tip, because the
// point of these rows is that the project's own numbers are untouched, which is the whole of what
// separates this from the placement wizard that converts a project.
// **ONE ROW WITH A SUBMENU, BUILT TO MATCH Background image** (Tom, 2026-09-18: *"Change Map,
// Custom georeference to Map, World map... (to be parallel with Background image). And can it have
// a submenu with Attach (at top), Move, Scale by picking, Scale from the current size..., Detach,
// similar to the Background map submenu."*). The two rows this replaces named the WIZARD and named
// the UNDOING of it, which is a pair of commands rather than a thing; a picture behind the drawing
// and a map behind the drawing are the same kind of thing to a reader, so they read the same way.
$ec_lang['lpn_map_attach_menu']='የዓለም ካርታ…';
$ec_lang['lpn_map_attach_tip']='ይህን ፕሮጀክት በሌላ መንገድ ሳይለውጡ የዓለም ካርታ ያያይዙት።';
$ec_lang['lpn_map_attach_add']='አያይዝ';
$ec_lang['lpn_map_attach_readjust']='እንደገና አስተካክል';
$ec_lang['lpn_map_attach_readjust_tip']='ወደ የካርታ ማያያዣ ሂደት ደረጃ 2 ተመለስ።';
$ec_lang['lpn_map_attach_scale_from']='ከአሁኑ መጠን አድርገህ ቀይር…';
$ec_lang['lpn_map_attach_scale_from_prompt']='ካርታውን ከአሁኑ መጠን፣ ስዕልዎ መካከል ዙሪያ አድርገው ይቀይሩት። 1 እንደነበረ ይተወዋል፣ 1.1 በ10% ያሰፋዋል፣ 0.9 በ10% ያሳንሰዋል።';
$ec_lang['lpn_map_attach_scale_from_bad']='ከዜሮ የሚበልጥ አንድ ቁጥር ያስገቡ።';
$ec_lang['lpn_map_attach_scale_from_done']='ካርታው መጠኑ ተቀይሯል፣ ስዕልዎና እያንዳንዱ መጋጠሚያ በውስጡ ግን ልክ እንደነበሩ ናቸው።';
$ec_lang['lpn_map_attach_none']='ገና ለዚህ ፕሮጀክት የተያያዘ የዓለም ካርታ የለም። መጀመሪያ ካርታ፣ የዓለም ካርታ፣ አያይዝ ይጠቀሙ።';
$ec_lang['lpn_map_attach_remove']='ንቀል';
$ec_lang['lpn_map_attach_remove_tip']='የዓለም ካርታውን ንቀል። መረቡን አይነካም።';
$ec_lang['lpn_map_attach_done']='የዓለም ካርታው አሁን ከስዕሉ ጀርባ ይታያል፣ ፕሮጀክቱም አልተለወጠም። ለማስወገድ ካርታ፣ የዓለም ካርታ፣ ንቀል ይጠቀሙ።';
// Edited by TGH 2026-10-07
$ec_lang['lpn_map_attach_removed']='የዓለም ካርታው ተነቅሏል፣ መረቡም አልተነካም።';
// **THE CUSTOM GEOREFERENCE WIZARD, IN TOM'S OWN THREE STEPS** (2026-09-18, and
// dev/tom-coordinate-vocabulary-2026-09-16.md). Georeferencing here means attaching the world map,
// never converting a coordinate, so every sentence below says what stays still as well as what
// moves: the drawing does not move, the ground does.
$ec_lang['lpn_mapgeo_intro']='ስዕሉ በመላው ዓለም ካርታ ላይ፣ በዜሮ ኬክሮስና ዜሮ ኬንትሮስ ውቅያኖስ ውስጥ ነው። መጀመሪያ የፕሮጀክቱን ቦታ ያግኙ፦ ከስዕሉ ጀርባ ያለውን ካርታ ያንቀሳቅሱና ያጉሉ፣ የቦታ ስም ይፈልጉ፣ ወይም ኬክሮስና ኬንትሮስ ያስገቡ። ስዕሉ ራሱ አይንቀሳቀስም።';
$ec_lang['lpn_mapgeo_step1']='ደረጃ 1 ከ2፦ የፕሮጀክቱን ቦታ ያግኙ';
$ec_lang['lpn_mapgeo_step2']='ደረጃ 2 ከ2፦ ካርታውን ከስዕልዎ ጀርባ አስማምቱ';
$ec_lang['lpn_mapgeo_hint1']='ከስዕልዎ ጀርባ ያለውን ካርታ ያንቀሳቅሱና ያጉሉ፣ ወይም ቦታ ይፈልጉ፣ ወይም ኬክሮስና ኬንትሮስ ያስገቡ። ከዚያም በግምት አስቀምጥ ይጫኑ።';
$ec_lang['lpn_mapgeo_readjust_intro']='ስዕልዎ መጨረሻ ባስቀመጡበት ቦታ ነው። ወደ ሌላ ቦታ ለማንቀሳቀስ፣ ከስዕሉ ጀርባ ያለውን ካርታ ያንቀሳቅሱና ያጉሉ፣ የቦታ ስም ይፈልጉ፣ ወይም ኬክሮስና ኬንትሮስ ያስገቡ። ስዕሉ ራሱ አይንቀሳቀስም።';
$ec_lang['lpn_mapgeo_hint2']='ካርታውን ከስዕልዎ በታች ለማንሸራተት የትም ይጎትቱት። ስዕልዎና እያንዳንዱ መጋጠሚያ በውስጡ ልክ ባሉበት ይቆያሉ። ካርታው ትክክል ሲሆን እዚህ ጂዮ-ማጣቀሻ አድርግ የሚለውን ይጫኑ።';
$ec_lang['lpn_mapgeo_gestures']='ማጉላት ስዕልዎንና ካርታውን አብሮ ያንቀሳቅሳል፣ ምን ያህል እንደሚሰለፉ ለማሳየት። መጎተት ካርታውን ብቻ ያንቀሳቅሳል።';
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
$ec_lang['lpn_mapgeo_dial_turn']='ካርታውን አዙር';
$ec_lang['lpn_mapgeo_dial_turn_read']='{d} ዲግሪዎች';
$ec_lang['lpn_mapgeo_dial_size']='የካርታ መጠን';
$ec_lang['lpn_mapgeo_dial_size_read']='{f} ጊዜ';
$ec_lang['lpn_mapgeo_dial_help']='ካርታውን ለማሳደግ ወይም ለማሳነስና ለማዞር ሁለቱን አሞሌዎች ያንሸራትቱ፣ ወይም ከላያቸው ባሉት ሳጥኖች ውስጥ ቁጥሮችን ያስገቡ። የእያንዳንዱ አሞሌ መካከል ከደረጃ 1 የተገኘውን ተስማሚነት ይይዛል፣ ስለዚህ የ1 መጠን እና የ0 ማዞር ምንም ለውጥ የለም ማለት ነው። የቀስት ቁልፎች በሁለቱም ላይ ይሠራሉ።';
$ec_lang['lpn_mapgeo_place']='በግምት አስቀምጥ';
$ec_lang['lpn_mapgeo_finish']='እዚህ ጂዮ-ማጣቀሻ አድርግ';
$ec_lang['lpn_mapgeo_cancelled']='የዓለም ካርታው ወደ ቀድሞው ቦታው ተመልሷል፣ ስዕሉም አልተንቀሳቀሰም።';
$ec_lang['lpn_mapgeo_locked']='ፕሮጀክት ከመቀየርዎ ወይም ከማስቀመጥዎ በፊት፣ እዚህ ጂዮ-ማጣቀሻ አድርግ የሚለውን ተጭነው ይጨርሱ፣ ወይም ይቅር ይጫኑ። የዓለም ካርታው ገና እየተቀመጠ ነው።';
$ec_lang['lpn_backdrop_scale_prompt1']='በበስተጀርባ ምስሉ ላይ እንደ ባር ስኬል ሁለት ጫፎች ያሉ ሁለት ነጥቦችን ያመልክቱ። ከዚያም በመካከላቸው ያለውን እውነተኛ ርቀት ያስገቡ።';
$ec_lang['lpn_backdrop_scale_prompt2']='በሁለቱ ነጥቦች መካከል ያለው እውነተኛ ርቀት';
// Tom's own wording, 2026-08-16. "Base point" is the drafting term and it is what the second step
// then has a destination FOR; "any point on the background image" did not say that the two steps are
// one move. The second names the panel it is about to show, so the alert and the panel read as one
// step rather than two.
$ec_lang['lpn_backdrop_position_prompt1']='ለእንቅስቃሴው የመነሻ ነጥቡን (በምስሉ ላይ) ያመልክቱ።';
$ec_lang['lpn_backdrop_position_prompt2']='ለመድረሻው ነጥብ ዘዴውን ይምረጡ፣ ከዚያም ቀጥል ይጫኑ።';
// The standing "you are in the middle of something" bar, shown while a background-image scale or
// move is waiting for a click. It carries the only visible way out of that state.
$ec_lang['lpn_backdrop_busy']='የበስተጀርባ ምስሉን በማስተካከል ላይ።';
$ec_lang['lpn_backdrop_target_label']='ያንን ነጥብ ወደ፦ አንቀሳቅስ';
$ec_lang['lpn_backdrop_target_node']='ነጥብ';
$ec_lang['lpn_backdrop_target_free']='በካርታው ላይ ማንኛውም ነጥብ';
$ec_lang['lpn_backdrop_target_coords']='የሚተይቡት መጋጠሚያዎች';
$ec_lang['lpn_backdrop_coords_prompt']='ያ ነጥብ ሊንቀሳቀስበት የሚገባውን X,Y ያስገቡ';
$ec_lang['lpn_backdrop_continue']='ቀጥል';
// "Settings" rather than Tools -> Options (Windows) or Preferences (Mac): nobody has ever settled
// this one, and of the three, Settings is the word a person is most likely to look for first.
// One key for the toolbar button, the Project menu row and the Settings box's own title (Task 699).
$ec_lang['lpn_tool_settings']='ቅንብሮች';
$ec_lang['lpn_settings_show_titles']='የገጽ ርዕሶችን አሳይ';
// Edited by TGH 2026-09-07
// The link that rides on the headings themselves (Tom's 2026-09-08 worklist). It throws the switch AND opens the
// box at the row that holds it, so the way back is learned in the same gesture.
$ec_lang['lpn_hide_titles']='እነዚህን ርዕሶች ደብቅ';
// The Settings row that turns the selection bubble back on. Its sibling checkbox lives in the
// bubble and reads 'Show this'; this one has to name what it is talking about.
$ec_lang['lpn_settings_area_hint']='የመምረጫ እገዛውን አሳይ';
$ec_lang['lpn_settings_area_hint_tip']='ቦታ በሚመርጡበት ጊዜ ቀጣዩን እርምጃ የሚሰጠውን ከካርታው በላይ ያለ መመሪያ አሳይ።';
$ec_lang['lpn_settings_hover_card']='በማንዣበብ ሁሉንም ንብረቶች አሳይ';
$ec_lang['lpn_settings_hover_card_tip']='ጠቋሚውን በነጥብ፣ ግንኙነት ወይም ደንበኛ ላይ ያሳርፉ፣ ሁሉንም ንብረቶቹን በቅንብሮች ውስጥ እንደተገለጸው ተቀርጸው ለማየት፣ በማንኛውም መጠን፣ ምልክቱ ከካርታው ጋር ቢስማማም ባይስማማም። ይህ የዚህ አሳሽ ቅንብር ነው፣ የፕሮጀክቱ አይደለም።';
// Task 805 (Tom, 2026-10-15, R-396: "It would be good to be able to hide the amber override
// indicators from the map. Maybe a Map, Clean map button is a good idea after all"). The rings'
// own switch, in Settings, Map and page, Page; and the Map menu row that hides them with the
// controls over the drawing. Both are browser settings.
$ec_lang['lpn_settings_override_marks']='የራስ ዋጋ ምልክቶችን በካርታው ላይ አሳይ';
$ec_lang['lpn_settings_override_marks_tip']='በተከፈተው ሁኔታ ውስጥ የራስ ዋጋ ባለው አካል ላይ የአምበር ቀለበት፣ እና የራስ ዋጋ በወረሰ አካል ላይ የተቆራረጠ ግራጫ ቀለበት አሳይ። የሠንጠረዦች ፓነል በሁለቱም ሁኔታ የራስ ዋጋዎችን ምልክት ያደርጋል። ካርታ፣ ካርታ አጽዳ ሲመረጥ ቀለበቶቹን ይደብቃል። ይህ የዚህ አሳሽ ቅንብር ነው፣ የፕሮጀክቱ አይደለም።';
$ec_lang['lpn_clean_map']='ካርታ አጽዳ';
$ec_lang['lpn_clean_map_tip']='ምልክት ሲደረግ፦ የማጉያ ቁልፎች፣ የጎዳና ካርታና የሳተላይት ቁልፍ፣ የሁነታ መስመር፣ መልዕክቶቹና የመልዕክቶች ቁልፍ፣ የአስተያየት ቁልፍ እና የራስ ዋጋ ቀለበቶች ይደበቃሉ። ምልክት ሲወገድ፦ ይታያሉ። ስራ መልስ እንዳልሰጠ የሚናገር መልዕክት ብቻ በካርታው ላይ ይቀራል። የተደበቁ መልዕክቶች አሁንም ይቀመጣሉ፣ ይህ ምልክት ሲወገድም መልዕክቶች እንደገና ያሳያቸዋል። ይህ ለዚህ አሳሽ እንጂ ለፕሮጀክቱ ቅንብር አይደለም።';
$ec_lang['lpn_settings_theme']='ጭብጥ';
$ec_lang['lpn_settings_theme_tip']='የገጹን ገጽታ ይምረጡ፦ ቀለሞቹን እና በአንዳንድ ገጽታዎች ቅርጾቹንና የጽሑፍ ዓይነቱን። እያንዳንዱ ካርድ ከመመረጡ በፊት ገጽታውን በዚህ ገጽ ላይ ያሳያል። ስርዓት የመሣሪያውን ቅንብር ይከተላል። በማያ ገጹ ላይ ካርታውም ገጽታውን ይከተላል፤ የታተሙ ገጾች፣ ቅጽበታዊ ገጽ እይታዎችና የተላኩ ፋይሎች ሁልጊዜ በብርሃን ይሳላሉ። ይህ ለዚህ አሳሽ እንጂ ለፕሮጀክቱ ቅንብር አይደለም።';
$ec_lang['lpn_theme_system']='ሲስተም';
$ec_lang['lpn_theme_light']='ብሩህ';
$ec_lang['lpn_theme_dark']='ጨለማ';
$ec_lang['lpn_settings_id_prefixes']='የመለያ ቅድመ ቅጥያዎች';
// NEVER "Starting values" (Tom, 2026-08-19: "The problem is that it's misleading"). These are what
// a NEW asset is created with; "starting" reads as the initial condition of a run, which on a
// page that now has a duration and a clock is a different thing entirely -- and a tank really does
// have one. The heading is the bare word because it sits inside the "New assets" section; the
// three push strings below it stopped saying "starting values" in sprint 438's Wave 0, which found
// them still carrying the rejected wording.
$ec_lang['lpn_settings_defaults']='የመነሻ ዋጋዎች';
$ec_lang['lpn_settings_defaults_note']='ከአሁን ጀምሮ ለሚፈጥሯቸው አካሎች ይውላል። ነባር አካሎች አይለወጡም።';
$ec_lang['lpn_settings_push_note']='አሁን ምልክታቸው እየታዩ ያሉ ንብረቶች ብቻ ተግባራዊ ይሆናሉ።';
$ec_lang['lpn_settings_push_btn']='እነዚህን አዲስ-አካል ዋጋዎች በእያንዳንዱ ነባር አካል ላይ ተግብር';
$ec_lang['lpn_push_confirm']='በእያንዳንዱ ነባር አካል ላይ ያሉትን እነዚህን ባህሪያት አሁን ለአዲስ አካሎች በተዘጋጁት ዋጋዎች ይተኩ? ያስገቧቸው ዋጋዎች ይተካሉ። ይህ ሊቀለበስ ይችላል።';
$ec_lang['lpn_push_properties']='ንብረቶች፦';
$ec_lang['lpn_push_assets']='ነጥቦችና ቧንቧዎች፦';
$ec_lang['lpn_push_none_displayed']='አሁን ምንም የመነሻ ዋጋ እንደ ምልክት እየታየ አይደለም፣ ስለዚህ የሚተገበር ነገር የለም። በምልክቶች ፓነል ውስጥ የፈለጓቸውን ንብረቶች ምልክቶች አብሩ፣ ከዚያም እንደገና ይሞክሩ።';
$ec_lang['lpn_push_nothing']='ከሚተገበሩት ንብረቶች ውስጥ ማንኛውንም ያለው ነባር አካል የለም።';
$ec_lang['lpn_push_no_change']='እያንዳንዱ አካል ቀድሞውኑ እነዚህን ዋጋዎች ስላለው፣ ምንም ነገር አይለወጥም።';
// ---- Custom properties (ROADMAP Task 636) ----
// A field the user invents, designed one row at a time in Settings > Assets, and then carried by
// every asset kind the row applies to. The key a document stores is ALWAYS namespaced, so a custom
// property can never collide with a built-in field; the visible key is what the reader types and
// the prefix is added for them.
$ec_lang['lpn_settings_custom_props']='ብጁ ንብረቶች';
// **THE HEADING'S OWN TIP, AND IT IS TOM'S SENTENCE** (2026-09-13, revision 1 of eleven): it says
// what a custom property is FOR and that it behaves like every other property, which is the whole
// of what a reader needs before opening the design table.
$ec_lang['lpn_settings_custom_props_note']='በተጠቃሚ የተገለጹ ባህሪያት። እንደ ሁሉም ሌሎች ባህሪያት ከፕሮጀክቱና ከሁኔታዎች ጋር ይቀመጣሉ።';
$ec_lang['lpn_cp_design']='ንድፍ';
$ec_lang['lpn_cp_design_tip']='ለእያንዳንዱ ብጁ ንብረት አንድ ረድፍ አለ፣ እያንዳንዱም ሲከፈት የሚያሳየው፦ ቁልፍ፣ ምልክት፣ የሚተገበርበት፣ እንደ ማረጋገጥ፣ ፍቀድ ወይም ገድብ፣ በዚያ ምርጫ የተሰየመው የፊደላት ሜዳ፣ የርዝመት ዝቅተኛ ገደብ፣ የርዝመት ከፍተኛ ገደብ፣ ዝቅተኛ ገደብ፣ ከፍተኛ ገደብ ናቸው።';
$ec_lang['lpn_cp_add']='ብጁ ንብረት ጨምር';
$ec_lang['lpn_cp_add_tip']='በንድፍ ሠንጠረዡ ላይ ረድፍ ይጨምራል እና ለማስተካከል ይከፍታል።';
$ec_lang['lpn_cp_remove_tip']='ይህን ብጁ ንብረት ከብጁ ንብረቶች ዝርዝር ያስወግዳል። በአካሎች ላይ ቀደም ሲል የተተየቡ ዋጋዎች በፕሮጀክቱ ውስጥ ይቀራሉ፣ ተመሳሳይ ቁልፍ ያለው ንብረት እንደገና ከተገለጸም ይመለሳሉ።';
$ec_lang['lpn_cp_none']='እስካሁን ምንም ብጁ ንብረት አልተነደፈም።';
$ec_lang['lpn_cp_unnamed']='እስካሁን ስም አልተሰጠም';
// **EVERY COLUMN TIP LEADS WITH THE NAME OF ITS COLUMN** (Tom, 2026-09-13, revision 4). The heading
// above it is truncated to keep twenty rows readable at once, so the tip is the only place the
// full name of the column is ever written out.
$ec_lang['lpn_cp_key']='ቁልፍ';
$ec_lang['lpn_cp_key_tip']='ቁልፍ፦ ንብረት በዚህ ስም ይቀመጣል። ክፍተት (ስፔስ) አይፈቀድም፣ እና ቁልፍዎ ከውስጣዊ ሜዳ ጋር ፈጽሞ እንዳይጋጭ ቅድመ ቅጥያ ይጨመርልዎታል።';
$ec_lang['lpn_cp_label']='ምልክት';
$ec_lang['lpn_cp_label_tip']='ምልክት፦ በንብረቶች ሳጥን ውስጥ፣ በፈልግ ውስጥ እና በሠንጠረዥ አምድ ራስ ላይ ይታያል።';
$ec_lang['lpn_cp_applies']='የሚተገበርበት';
$ec_lang['lpn_cp_applies_tip']='የሚተገበርበት፦ ይህን ንብረት ለሚጠቀሙ አካሎች የመለያ ቅድመ ቅጥያዎች በኮማ የተለያየ ዝርዝር፣ ለምሳሌ J,L,R።';
$ec_lang['lpn_cp_validate']='እንደ ማረጋገጥ';
$ec_lang['lpn_cp_validate_tip']='እንደ ማረጋገጥ፦ ትክክለኛ ዋጋ ሊኖረው የሚገባው ቅርጸት። የትንሽና ትልቅ ፊደል ደንቦች ለእንግሊዝኛ ፊደላት ብቻ ይተገበራሉ። ማንኛውንም ዋጋ ለመቀበል አታረጋግጥ ይምረጡ።';
$ec_lang['lpn_cp_restrict']='እነዚህን ፊደላት ገድብ';
$ec_lang['lpn_cp_restrict_tip']='እነዚህን ቁምፊዎች ገድብ፦';
$ec_lang['lpn_cp_allow_tip']='እነዚህን ቁምፊዎች ብቻ ፍቀድ፦';
$ec_lang['lpn_cp_characters_tip']='"@" ማንኛውም ፊደል ማለት ነው፤ "#" ማንኛውም የቁጥር አኃዝ ማለት ነው፣ እና "-"፣ "."፣ እና "," እንዲፈቀዱ ከፈለጉ በተናጠል መዘርዘር አለብዎት፤ ማንኛውም ባዶ ቦታ ቁምፊዎች በሌሎች ቁምፊዎች መካከል መሆን አለባቸው።';
$ec_lang['lpn_cp_restrict_mode']='ፍቀድ ወይም ገድብ';
$ec_lang['lpn_cp_restrict_mode_tip']='ፍቀድ ወይም ገድብ፦ የተሰጡት ፊደላት ወይ ዋጋ ሊጠቀማቸው የሚችላቸው ብቸኛዎቹ ናቸው ወይም ሊጠቀማቸው የማይችላቸው ናቸው።';
$ec_lang['lpn_cp_restrict_allow']='እነዚህን ፊደላት ብቻ ፍቀድ';
$ec_lang['lpn_cp_minlength']='የርዝመት ዝቅተኛ ገደብ';
$ec_lang['lpn_cp_minlength_tip']='የርዝመት ዝቅተኛ ገደብ፦ ከዚህ አጭር ማንኛውም ግቤት ይታወሳል፣ ይህም ባዶ እና በግማሽ የተተየቡ ግቤቶችን የሚያገኙበት መንገድ ነው።';
$ec_lang['lpn_cp_length']='የርዝመት ከፍተኛ ገደብ';
$ec_lang['lpn_cp_length_tip']='የርዝመት ከፍተኛ ገደብ፦ ከዚህ ረዘም ያለ ማንኛውም ግቤት ይታወሳል።';
$ec_lang['lpn_cp_low']='ዝቅተኛ ገደብ';
$ec_lang['lpn_cp_low_tip']='ዝቅተኛ ገደብ፦ ይህ የሚጠብቁት ትንሹ ዋጋ ነው። ቁጥሮች እንደ ቁጥር ይነጻጸራሉ፣ ጽሑፍም በመዝገበ ቃላት ቅደም ተከተል ይነጻጸራል።';
$ec_lang['lpn_cp_high']='ከፍተኛ ገደብ';
$ec_lang['lpn_cp_high_tip']='ከፍተኛ ገደብ፦ ይህ የሚጠብቁት ትልቁ ዋጋ ነው። ቁጥሮች እንደ ቁጥር ይነጻጸራሉ፣ ጽሑፍም በመዝገበ ቃላት ቅደም ተከተል ይነጻጸራል።';
$ec_lang['lpn_cp_val_none']='አታረጋግጥ';
// **TWO NUMERIC TYPES, TOLD APART BY THE DECIMAL MARK** (Tom, 2026-09-13, revision 11: *"make
// Number into 'Number .', and add also a 'Number ,'"*). The separator is shown rather than named,
// so the option reads the same in every language this suite ships in.
$ec_lang['lpn_cp_val_number']='ቁጥር .';
$ec_lang['lpn_cp_val_number_comma']='ቁጥር ,';
$ec_lang['lpn_cp_val_integer']='ሙሉ ቁጥር';
$ec_lang['lpn_cp_val_upper']='ሁሉም አቢይ ፊደል';
$ec_lang['lpn_cp_val_camel']='camelCase';
$ec_lang['lpn_cp_val_pascal']='PascalCase';
$ec_lang['lpn_cp_val_snake']='snake_case';
$ec_lang['lpn_cp_val_hyphen']='hyphen-case';
// **A VALUE THAT BREAKS ITS OWN DESIGN IS FLAGGED AND KEPT** (Tom, 2026-09-13). Tightening a limit
// is a way of asking a question about the data, so nothing is ever cleared or refused: the value
// stays exactly as it was typed and says what is wrong with it.
$ec_lang['lpn_cp_flag']='{label}፦ {reason} ዋጋው በትክክል እንደተተየቡት ተይዟል።';
$ec_lang['lpn_valwarn_diameter']='የቧንቧ ወይም የቫልቭ ዲያሜትር በተለምዶ በ{min} እና በ{max} {unit} መካከል ነው። ቁጥሩንና የዲያሜትሩን መለኪያ ክፍል ያረጋግጡ።';
$ec_lang['lpn_valwarn_hw']='የHazen-Williams C በተለምዶ በ{min} እና በ{max} መካከል ነው። ከዚያ ክልል ውጭ ያለ ቁጥር ብዙ ጊዜ ለሌላ የግጭት ዘዴ የታሰበ ሻካራነት ነው።';
$ec_lang['lpn_valwarn_manning']='የManning n በተለምዶ በ{min} እና በ{max} መካከል ነው። ከዚያ ክልል ውጭ ያለ ቁጥር ብዙ ጊዜ ለሌላ የግጭት ዘዴ የታሰበ ሻካራነት ነው።';
$ec_lang['lpn_valwarn_dw']='የDarcy-Weisbach ሻካራነት በተለምዶ ከ0 በላይ እና ቢበዛ {max} {unit} ነው። ከዚህ የሚበልጥ ቁጥር ብዙ ጊዜ የHazen-Williams C ወይም የManning n ነው።';
$ec_lang['lpn_valwarn_positive']='EPANET እዚህ ዜሮን ወይም አሉታዊ ቁጥርን አይቀበልም።';
$ec_lang['lpn_valwarn_negative']='EPANET እዚህ አሉታዊ ቁጥርን አይቀበልም።';
$ec_lang['lpn_valwarn_tank_levels']='EPANET ይህን ታንክ አይቀበልም። ዝቅተኛው የውሃ ጥልቀት ከውሃ ጥልቀቱ መብለጥ የለበትም፣ የውሃ ጥልቀቱም ከከፍተኛው የውሃ ጥልቀት መብለጥ የለበትም።';
$ec_lang['lpn_cp_bad_number']='ይህ ዋጋ ለዚህ ንብረት እንደሚያስፈልገው ቁጥር አይደለም።';
$ec_lang['lpn_cp_bad_integer']='ይህ ዋጋ ለዚህ ንብረት እንደሚያስፈልገው ሙሉ ቁጥር አይደለም።';
$ec_lang['lpn_cp_bad_case']='ይህ ዋጋ ለዚህ ንብረት እንደሚያስፈልገው ሁሉም አቢይ ፊደል አይደለም።';
$ec_lang['lpn_cp_bad_chars']='ይህ ዋጋ ይህ ንብረት የማይፈቅደውን ፊደል ይጠቀማል።';
$ec_lang['lpn_cp_bad_space']='ክፍተት (ስፔስ) በሌሎች ፊደላት መካከል ብቻ ይፈቀዳል።';
$ec_lang['lpn_cp_bad_minlength']='ይህ ዋጋ ይህ ንብረት ከሚፈቅደው ያጥራል።';
$ec_lang['lpn_cp_bad_length']='ይህ ዋጋ ይህ ንብረት ከሚፈቅደው ይረዝማል።';
$ec_lang['lpn_cp_bad_low']='ይህ ዋጋ ከዚህ ንብረት ዝቅተኛ ገደብ በታች ነው።';
$ec_lang['lpn_cp_bad_high']='ይህ ዋጋ ከዚህ ንብረት ከፍተኛ ገደብ በላይ ነው።';
$ec_lang['lpn_cp_key_needed']='ለዚህ ብጁ ንብረት ያለ ክፍተት ቁልፍ ይስጡ።';
$ec_lang['lpn_cp_key_taken']='ሌላ ብጁ ንብረት ቀድሞውኑ ያንን ቁልፍ ይጠቀማል።';
// ---- Scenarios (ROADMAP Task 184) ----
// A project holds one drawing and a list of scenarios. Base is the drawing itself; every other
// scenario is nothing but a set of values of its own, laid over Base.
// "Own values", not "overrides": the readout sits in an 11px status strip beside the units, and the
// question it answers is how much of this scenario is its own rather than inherited.
$ec_lang['lpn_scenario_label']='ሁኔታ';
$ec_lang['lpn_scenario_base']='መሠረት';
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
$ec_lang['lpn_scenario_overrides']='የራስ ዋጋዎች ብዛት';
// ROADMAP Task 512. The amber ring was designed, correct, and silent: two independent users read it
// as a stuck highlight they could not turn off. These two strings are the ring's own explanation and
// the readout's, so neither requires clicking the element to find out what is going on.
// {name} is the active scenario's display name -- the ring is a fact about WHICH SCENARIO is
// showing, not a state of the element, and naming the scenario is what makes that recoverable.
$ec_lang['lpn_scenario_mark_tip']='ወርቃማው ቀለበት ይህ አካል በ{name} ሁኔታ ውስጥ የራስ ዋጋ እንዳለው ያመለክታል።';
$ec_lang['lpn_scenario_mark_inh_tip']='የተቆራረጠው ግራጫ ቀለበት ሁኔታ {name} ለዚህ አካል የራስ ዋጋን ከወላጅ ሁኔታው ወይም አማራጩ ይወርሳል ማለት ነው።';
$ec_lang['lpn_scenario_overrides_tip']='እያንዳንዱ የራስ ዋጋ በካርታው ላይ በወርቃማ ቀለበት ምልክት ተደርጎበታል። ያለ እነሱ ስዕሉን ለማየት ወደ {base} ወይም ሌላ የወላጅ ሁኔታ ይቀይሩ።';
$ec_lang['lpn_scenario_menu']='ሁኔታዎች';
$ec_lang['lpn_scenario_tip']='ስዕሉ እያሳየ ገጹም አሁን እየፈታ ያለው የዋጋዎች ስብስብ። ሁኔታዎችን ለመቀያየር፣ ወይም አንዱን ለመጨመር፣ ስም ለመቀየር ወይም ለማጥፋት ይጫኑ።';
$ec_lang['lpn_scenario_new']='አዲስ ሁኔታ…';
$ec_lang['lpn_scenario_new_name']='ሁኔታ {n}';
$ec_lang['lpn_scenario_prompt_name']='ለዚህ ሁኔታ ስም';
$ec_lang['lpn_scenario_rename']='የሁኔታ ስም ቀይር…';
$ec_lang['lpn_scenario_delete']='ሁኔታ አጥፋ';
$ec_lang['lpn_scenario_delete_ask']='ሁኔታ {name} ይሰረዝ? ስዕሉ ራሱ አይለወጥም።';
$ec_lang['lpn_scenario_delete_goes']='የራስ ዋጋዎቹ ({n}) ከእሱ ጋር ይሰረዛሉ።';
$ec_lang['lpn_scenario_delete_stays']='እሱ የሚጠቀምባቸው እነዚህ አማራጮች በፕሮጀክቱ ውስጥ ይቀራሉ፦ {list}።';
$ec_lang['lpn_scenario_delete_has_children']='ሁኔታ {name} ልጆች ስላሉት ሊሰረዝ አይችልም፦ {list}። መጀመሪያ እነሱን ይሰርዙ፣ ወይም ወደ ሌላ ወላጅ ያንቀሳቅሷቸው።';
// Edited by TGH 2026-09-07
// "Base scenario", not bare "Base" -- an ENGLISH fix, so this needs no _syn either. This is the one
// place the polysemy genuinely bites: here the word sits beside a NUMBER, in a field popup with no
// scenario dropdown nearby to frame it, which is exactly the reading that invites "base amount".
// The dropdown keeps the short name (lpn_scenario_base); only the exposed use is disambiguated.
// Same label-versus-sentence distinction that decided the eigenvalue fixes in sprint 316.
$ec_lang['lpn_scenario_deactivated']='{id} በ{scenario} ውስጥ ከመረቡ ውጭ ነው። በስዕሉ እና በሌሎች ሁኔታዎች ውስጥ ይቀራል።';
$ec_lang['lpn_scenario_delete_in_base']='ከስዕሉ ለማስወገድ በ{base} ሁኔታ ውስጥ ይሰርዙት።';
$ec_lang['lpn_scenario_only_deleted']='{id} ተሰርዟል። የ{scenario} ክፍል ብቻ ነበር።';
$ec_lang['lpn_scenario_delete_blocked']='ግንኙነት {link} በእሱ ላይ ስለሚያበቃ፣ እና ያ ግንኙነት ከ{scenario} ውጭም ስላለ፣ {id} አልተሰረዘም። ሁለቱንም ለመሰረዝ በ{base} ሁኔታ ውስጥ ይሰርዟቸው።';
// Edited by TGH 2026-09-07
$ec_lang['lpn_scenario_basic']='መሰረታዊ ሁነታ';
$ec_lang['lpn_scenario_basic_tip']='ምልክት ሲደረግ፦ አማራጮች ተደብቀው በራስ-ሰር ይሆናሉ፣ እያንዳንዱ ሁኔታ የራስ ዋጋዎቹን እንደ ራሱ ያሳያል፣ እና ሁሉም አዳዲስ ሁኔታዎች የመሠረት ሁኔታ ልጆች ናቸው፤ የሁኔታዎች አስተዳዳሪ የሁኔታዎችን ዝርዝር ያሳያል፣ የሁኔታዎች ሠንጠረዥም አይታይም። ምልክት ሲወገድ፦ የሁኔታዎች አስተዳዳሪ ዛፉን ያሳያል፣ የሁኔታዎች ሠንጠረዥም ይታያል፣ አማራጮችም በሁኔታዎች መካከል ሊጋሩ ይችላሉ። ፕሮጀክት መሰረታዊ ሁነታ ሊያሳያቸው የማይችላቸው የሁኔታና የአማራጭ ግንኙነቶች ሲኖረው መሰረታዊ ሁነታ ይሰናከላል።';
$ec_lang['lpn_scenario_basic_misfit']='ይህ ፕሮጀክት ከሁኔታዎች መሰረታዊ ሁነታ ጋር የማይጣጣሙ የሁኔታዎች እና የአማራጮች ግንኙነቶች አሉት፣ ስለዚህ መሰረታዊ ሁነታ ተሰናክሏል።';
$ec_lang['lpn_scenario_basic_misfit_base']='የመሠረት ሁኔታ ከመሠረት ሌላ አማራጭ ይጠቀማል።';
$ec_lang['lpn_scenario_copy']='ሁኔታ ቅዳ';
$ec_lang['lpn_scenario_copy_tip']='የተከፈተውን ሁኔታ እና የራስ ዋጋዎቹን ይቀዳል፣ ቅጂውንም ይከፍታል።';
$ec_lang['lpn_scenario_copy_off']='ሁኔታ ቅዳ በመሰረታዊ ሁነታ ይሠራል። መሰረታዊ ሁነታ ጠፍቶ፣ ሁኔታ ይጨምሩ እና አማራጮቹን በሁኔታዎች ሠንጠረዥ ውስጥ ይምረጡ።';
$ec_lang['lpn_sm_title']='ሁኔታዎች አስተዳዳሪ';
$ec_lang['lpn_sm_menu']='ሁኔታዎች አስተዳዳሪ…';
$ec_lang['lpn_pane_tab_scenarios']='ሁኔታዎች';
$ec_lang['lpn_sm_col_parent']='ወላጅ';
$ec_lang['lpn_sm_add_child']='ልጅ ጨምር';
$ec_lang['lpn_sm_add_base']='መሠረት ጨምር';
$ec_lang['lpn_sm_add_base_tip']='ሌላ የመሠረት ሁኔታ ይጨምራል። እንደ መሠረት ቅጂ፣ በራሱ አማራጮች ይጀምራል፣ በኋላ በመሠረት ላይ የሚደረጉ ማስተካከያዎችም አይለውጡትም።';
$ec_lang['lpn_sm_add_base_alt_tip']='ሌላ የመሠረት አማራጭ ይጨምራል። በዚህ ምድብ ውስጥ እንደ መሠረት ዋጋዎች ቅጂ ይጀምራል፣ በኋላ በመሠረት ላይ የሚደረጉ ማስተካከያዎችም አይለውጡትም።';
$ec_lang['lpn_sm_delete']='የተመረጠውን ንጥል ሰርዝ። ጥቅም ላይ ያለ ንጥል አይሰረዝም።';
$ec_lang['lpn_sm_base_kept']='የዛፍ መሠረት አይሰረዝም። በመሠረት ጨምር የተጨመረ ሌላ መሠረት ምንም ሲጠቀምበት ይሰረዛል።';
$ec_lang['lpn_sm_rename']='ዳግም ሰይም';
$ec_lang['lpn_sm_rename_alts_ask']='እኩል ስም ያላቸው አማራጮች ዳግም ይሰየሙ?';
$ec_lang['lpn_sm_make_current']='የአሁኑ አድርግ';
// Tips on greyed Scenario manager commands, saying why they are greyed (Perry, 2026-10-11).
$ec_lang['lpn_sm_current_already']='ይህ ሁኔታ ቀድሞውኑ የአሁኑ ሁኔታ ነው።';
$ec_lang['lpn_sm_none_selected']='መጀመሪያ በዛፉ ውስጥ ንጥል ይምረጡ።';
$ec_lang['lpn_sm_base_named']='የዛፍ መሠረት ዳግም አይሰየምም።';
$ec_lang['lpn_sm_merge_up']='ወደ ላይ አዋህድ';
$ec_lang['lpn_sm_merge_up_tip']='የተመረጠውን አማራጭ የራስ ዋጋዎች በዛፉ ውስጥ ከሱ በላይ ወዳለ አማራጭ ያንቀሳቅሳል። የተመረጠው አማራጭ ከዚያ እነዚያን ዋጋዎች ይወርሳል።';
$ec_lang['lpn_sm_merge_up_root']='የመሠረት አማራጭ ከላዩ የሚዋሃድበት ምንም የለውም።';
$ec_lang['lpn_sm_merge_none']='አማራጭ {name} የሚዋሃዱ የራስ ዋጋዎች የሉትም።';
$ec_lang['lpn_sm_merge_pick']='የ{name} የራስ ዋጋዎች ወደ የትኛው አማራጭ ይዋሃዱ? ወላጁ መጀመሪያ ተዘርዝሯል።';
$ec_lang['lpn_sm_merge_ask']='የ{name} የራስ ዋጋዎች ({n}) ወደ {target} ይንቀሳቀሱ? ከዚያ በኋላ ይተካቸዋል ሳይሆን ይወርሳቸዋል። ይህንን መቀልበስ ይችላሉ።';
$ec_lang['lpn_sm_merge_skipped']='{between} እነዚህን ዋጋዎች ደግሞ ይተካል። ይዘለላል እና አይለወጥም፣ ስለዚህ {name} ከ{target} ሳይሆን ከ{between} ያነባቸዋል፦';
$ec_lang['lpn_sm_merge_line']='{asset}፦ {property}';
$ec_lang['lpn_sm_copy_up']='ወደ ላይ ቅዳ';
$ec_lang['lpn_sm_copy_up_tip']='የተመረጠውን አማራጭ የራስ ዋጋዎች በዛፉ ውስጥ ከሱ በላይ ወዳለ አማራጭ ይቀዳል። የተመረጠው አማራጭ የራስ ዋጋዎቹን ይይዛል።';
$ec_lang['lpn_sm_copy_up_root']='የመሠረት አማራጭ ከላዩ የሚቀዳበት ምንም የለውም።';
$ec_lang['lpn_sm_copy_none']='አማራጭ {name} የሚቀዱ የራስ ዋጋዎች የሉትም።';
$ec_lang['lpn_sm_copy_pick']='የ{name} የራስ ዋጋዎች ወደ የትኛው አማራጭ ይቀዱ? ወላጁ መጀመሪያ ተዘርዝሯል።';
$ec_lang['lpn_sm_copy_ask']='የ{name} የራስ ዋጋዎች ({n}) ወደ {target} ይቀዱ? {name} እንደ የራሱ የራስ ዋጋዎች ይይዛቸዋል። ይህንን መቀልበስ ይችላሉ።';
$ec_lang['lpn_sm_copy_skipped']='{between} እነዚህን ዋጋዎች ደግሞ ይተካል። ይዘለላል እና አይለወጥም፣ ስለዚህ ለእነሱ የራሱን ዋጋዎች ይይዛል፦';
$ec_lang['lpn_sm_list_overrides']='የራስ ዋጋዎች አስተዳዳሪ…';
$ec_lang['lpn_sm_list_overrides_tip']='የሁኔታውን የራስ ዋጋዎች በምድብ ይዘረዝራል፣ እያንዳንዱን ከሚተካው የተወረሰ ዋጋ ጋር፣ እና ማናቸውንም ማጽዳት ያስችላል።';
$ec_lang['lpn_sm_list_overrides_none']='ይህ ሁኔታ የራስ ዋጋዎች የሉትም።';
$ec_lang['lpn_ovl_title']='የራስ ዋጋዎች አስተዳዳሪ፦ {name}';
$ec_lang['lpn_ovl_note']='እነዚህ ይህ ሁኔታ በሚጠቀምባቸው አማራጮች ውስጥ ራሱ የሚያዘጋጃቸው ዋጋዎች ናቸው፣ እያንዳንዱ ከሚተካው ዋጋ ጋር። የሚወርሳቸው ዋጋዎች አልተዘረዘሩም አልተቆጠሩምም። የተወረሰውን ዋጋ ለመመለስ የራስ ዋጋን ያጽዱ፤ ቀልብስ ይመልሰዋል። በካርታው ላይ ወዳለው አካል ለመሄድ መለያ ይምረጡ።';
$ec_lang['lpn_ovl_clear_selected']='የተመረጡ የራስ ዋጋዎችን አጽዳ';
$ec_lang['lpn_ovl_clear_all']='ሁሉንም የራስ ዋጋዎች አጽዳ';
$ec_lang['lpn_ovl_clear_all_ask']='የ{name} ሁሉም የራስ ዋጋዎች ({n}) ይጽዱ? እያንዳንዱ ዋጋ ወደ የተወረሰው ዋጋ ይመለሳል። ቀልብስ ይመልሰዋል።';
$ec_lang['lpn_ovl_pick_tip']='ይህንን የራስ ዋጋ ለተመረጡ የራስ ዋጋዎችን አጽዳ አዝራር ይምረጡ።';
$ec_lang['lpn_ovl_bubble_off']='በካርታው ላይ የለም';
$ec_lang['lpn_ovl_bubble_moved']='{quantity}፣ የተንቀሳቀሰ ወይም መጠኑ የተቀየረ';
$ec_lang['lpn_ovl_group']='{category}፦ {alternative}';
$ec_lang['lpn_ovl_col_override']='የራስ ዋጋ';
$ec_lang['lpn_ovl_col_inherited']='የተወረሰ ዋጋ';
$ec_lang['lpn_ovl_col_inherited_tip']='ይህ ሁኔታ ያለ የራስ ዋጋው የሚያነበው ዋጋ፦ የአማራጩ ወላጅ ዋጋ፣ ወይም የመሠረት ዋጋ።';
$ec_lang['lpn_ovl_same']='(ተመሳሳይ)';
$ec_lang['lpn_ovl_same_tip']='ከተወረሰው ዋጋ ጋር እኩል ነው። አሁንም የራስ ዋጋ ነው፣ ይቆጠራልም።';
$ec_lang['lpn_sm_help']='ሁኔታዎችና አማራጮች እንዴት እንደሚሠሩ፦\n\nበመሰረታዊ ሁነታ፣ አማራጮች ተደብቀው በራስ-ሰር ይሆናሉ፣ ሁሉም አዳዲስ ሁኔታዎችም የመሠረት ሁኔታ ልጆች ናቸው።\n\nመሰረታዊ ሁነታ ሲጠፋ፣ ውስብስብ የውርስ ዛፍ ይገኛል፣ አማራጮችም በሁኔታዎች መካከል ሊጋሩ ይችላሉ። ነገር ግን አዲስ የአማራጭ ግንኙነት ሲያስፈልግ (ተጠቃሚው አስቀድሞ ካልተቆጣጠረ) የአርትዖት ነባሪ ባህሪ ልክ እንደ አሁኑ ሁኔታ የተሰየመ አማራጭ መፍጠር ነው፣ ይህም ለእያንዳንዱ ሁኔታ የራሱን ልዩ የአማራጮች ስብስብ ይሰጣል።\n\nንብረቶችና ቅንብሮች የሁኔታዎችና የአማራጮች ሠንጠረዥ አምዶች ሆነው እና በሁኔታዎች አስተዳዳሪ ውስጥ እንደ አስተዳደር አማራጮች በሚታዩ የአማራጭ ምድቦች ውስጥ ይካተታሉ።\n\nየራስ ዋጋዎች በሁኔታዎች ውስጥ ይፈጠራሉ፣ ግን በእርግጥ ከሁኔታው ጋር ለተያያዙት ተዛማጅ አማራጮች ናቸው፤ ስለዚህ ሁኔታ ወደ አማራጮቹ እንደ መስኮት ነው። የአማራጮች ከሁኔታዎች ጋር ግንኙነት በሁኔታዎች አስተዳዳሪ ሁለተኛ ፓነል ውስጥ ወይም በታችኛው ፓነል ውስጥ ባለው የሁኔታዎች ሠንጠረዥ ውስጥ ይተዳደራል። አዲስ ሁኔታ መፍጠር ምንም አማራጭ አይፈጥርም፤ አዲሱ ሁኔታ አዳዲስ አማራጮችን የሚያስፈልጋቸው የራስ ዋጋዎች እስኪፈጠሩ ድረስ የወላጁን አማራጮች ይጠቀማል። የራስ ዋጋዎች በሁኔታ ውስጥ ሲፈጠሩ፣ ለሁኔታው በየራሳቸው አማራጭ ውስጥ ይቀመጣሉ፤ ሁኔታው እንዲህ ያለ አማራጭ ከሌለው፣ በሁኔታው ስም አዲስ አማራጭ ይፈጠራል።\n\nምሳሌ፦ "ሥዕል፦ የነጥብና የግንኙነት መለያዎች" ሁኔታ ፈጥረው ጽሑፍን "የነጥብና የግንኙነት መለያዎች" እንዲል አርትዕ ያደርጋሉ። ሁኔታውን ሲፈጥሩ ምንም አማራጭ አይፈጠርም። ነገር ግን ጽሑፉን በሚያስቀምጡበት ቅጽበት፣ "ሥዕል፦ የነጥብና የግንኙነት መለያዎች" የተባለ የጽሑፍ አማራጭ ከጽሑፉ ዋጋ የራስ ዋጋ ጋር ይፈጠራል። በመሰረታዊ ሁነታ ይህንን በሁኔታው ውስጥ እንደ ቀላል የራስ ዋጋ ያዩታል።\n\nንብረቶችን ቅዳ የራስ ዋጋዎችን ብቻ ይገለብጣል። ከመሠረት ሌላ በማንኛውም ሁኔታ፣ አካሉ በዚያ ሁኔታ ውስጥ ያሉትን የራስ ዋጋዎች ብቻ ይገለብጣል።\n\nሁኔታዎችን እንዴት ማስተዳደር እንደሚቻል፦\n\n- ዛፉን ለማሳየት በላይ ባለው ዝርዝር ውስጥ ሁኔታዎች ወይም የአማራጭ ምድብ ይምረጡ።\n\n- ልጅ ጨምር በተመረጠው ንጥል ልጅ ይፍጠሩ። መሠረት ጨምር አሁን እንዳለ የመሠረት ቅጂ ሆኖ የሚጀምር ሌላ መሠረት ይጨምራል፤ ከዚያ በኋላ የመሠረት አርትዖቶች አይቀይሩትም። አዲስ ልጅ በወላጁ ስም ይሰየማል፤ ስም ለመቀየር ስም ይተይቡ። ቅዳ የተመረጠውን አማራጭ ይገለብጣል። ወደ ላይ አዋህድ የተመረጠውን አማራጭ የራስ ዋጋዎች በስም ወደሚመረጠው ከላይ ወዳለ አማራጭ ያንቀሳቅሳል፣ የተመረጠው አማራጭም ከዚያ ይወርሳቸዋል፤ መጀመሪያ የሚዘለለው አማራጭም የራስ ዋጋ የሰጠበትን ማንኛውንም ዋጋ ይሰይማል፣ ይህም አይቀየርም። ሁኔታን ለመቅዳት በመሰረታዊ ሁነታ በሁኔታዎች ምናሌ ውስጥ ሁኔታ ቅዳ ይጠቀሙ፤ የሁኔታውን የራስ ዋጋዎች ከሚይዙት አማራጮች ጋር ይገለብጣል። መሠረት ጨምር እና ሁኔታ ቅዳ እያንዳንዳቸው አማራጮችን ይፈጥራሉ፦ መሠረት ጨምር ዋጋዎችን በሚይዝ እያንዳንዱ ምድብ ውስጥ ለአዲሱ መሠረት የመሠረት አማራጭ ይፈጥራል፣ ሁኔታ ቅዳ ደግሞ የሁኔታውን የራስ ዋጋዎች ለሚይዝ እያንዳንዱ አማራጭ በቅጂው ስም አዲስ አማራጭ ይፈጥራል።\n\n- ንጥልን የዚያ ንጥል ልጅ ለማድረግ ወደ ሌላ ንጥል ይጎትቱት። ወደ አዲስ ወላጅ የተንቀሳቀሰ ሁኔታ ያልተካውን ሁሉ ከእሱ ይወርሳል፤ የተካው አይቀየርም። ሁለት ንጥሎችን እንደገና ለማደራጀት ንጥል በመካከላቸው ይጎትቱ።\n\n- ለመምረጥ ንጥልን ይጫኑ። የተመረጠውን ንጥል ስም ለመቀየር F2 ይጫኑ ወይም ዳግም ሰይም ይምረጡ። የሁኔታ ስም መቀየር ስሙን የያዙ አማራጮችን ስም መቀየር እንዳለበት ይጠይቃል፤ በመሰረታዊ ሁነታ ሳይጠይቅ አብረው ይቀየራሉ። ሁኔታን ወቅታዊ ለማድረግ ሁለቴ ይጫኑት ወይም Enter ይጫኑ። ለማጠፍ ወይም ለማስፋት ከንጥል አጠገብ ያለውን ቀስት ይጫኑ ወይም ግራ ወይም ቀኝ ይጫኑ። ለአዝራሮቹ ተመሳሳይ ትዕዛዞች በንጥል ላይ በቀኝ ይጫኑ።\n\n- የተመረጠውን ንጥል ለመሰረዝ Delete ይጫኑ ወይም የመቀነስ ቁልፉን ይጫኑ። ጥቅም ላይ ያለ ንጥል አይሰረዝም፣ መልዕክቱም የሚጠቀመውን ይሰይማል። መሰረታዊ ሁነታ ሲጠፋ ሁኔታን መሰረዝ የሚጠቀምባቸውን አማራጮች ይይዛል። መሰረታዊ ሁነታ ሲበራ ሁኔታን መሰረዝ ሌላ ሁኔታ የማይጠቀምባቸውን እያንዳንዱን አማራጮቹንም ይሰርዛል።\n\n- ሁኔታ ሌላ አማራጭ፣ መሠረትን ጨምሮ፣ እንዲጠቀም ለማድረግ፣ በሁኔታዎች አስተዳዳሪ ሁለተኛ ፓነል ወይም በሁኔታዎች ሠንጠረዥ ውስጥ ባለው የሁኔታው ረድፍ ውስጥ ይምረጡት። በተጋራ አማራጭ ውስጥ የተደረገ የራስ ዋጋ የሚጠቀምበትን እያንዳንዱን ሁኔታ ይቀይራል።';
$ec_lang['lpn_sm_delete_alt_ask']='አማራጭ {name} ይሰረዝ?';
$ec_lang['lpn_sm_in_use']='{item}\nበሚከተለው ጥቅም ላይ እያለ ሊሰረዝ አይችልም\n{list}';
$ec_lang['lpn_sm_alt_delete_has_children']='አማራጭ {name} ልጆች ስላሉት ሊሰረዝ አይችልም፦ {list}። መጀመሪያ እነሱን ይሰርዙ፣ ወይም ወደ ሌላ ወላጅ ያንቀሳቅሷቸው።';
$ec_lang['lpn_sm_item_scenario']='ሁኔታ {name}';
$ec_lang['lpn_sm_item_alternative']='አማራጭ {name}';
$ec_lang['lpn_sm_name_taken']='ስሙ {name} በዚህ ዛፍ ውስጥ ቀድሞውኑ ጥቅም ላይ ውሏል።';
$ec_lang['lpn_sm_cycle']='{name} ከራሱ ልጆች በአንዱ ስር ሊንቀሳቀስ አይችልም።';
$ec_lang['lpn_sm_used_by']='በሁኔታዎች ጥቅም ላይ የዋለ፦ {n}';
$ec_lang['lpn_sm_used_by_tip']='ጥቅም ላይ የዋለው በ፦ {list}';
$ec_lang['lpn_sm_used_by_none']='በምንም ሁኔታ ጥቅም ላይ አልዋለም';
$ec_lang['lpn_sm_tree_all']='ሁሉም';
$ec_lang['lpn_sm_tree_unused']='ሁሉም ጥቅም ላይ ያልዋሉ';
$ec_lang['lpn_sm_unused_none']='ምንም';
$ec_lang['lpn_sm_all_row_tip']='በምድቡ ዛፍ ውስጥ ለመክፈት ሁለቴ ይጫኑ።';
$ec_lang['lpn_sm_compare_tip']='በሁኔታዎች ንጽጽር ውስጥ አካት';
$ec_lang['lpn_sm_inherited']='የተወረሰ';
$ec_lang['lpn_sm_shared_note']='የሚጋራው ከ፦ {list}';
$ec_lang['lpn_scncmp_none_checked']='ለንጽጽር ምንም ሁኔታ አልተመረጠም። በሁኔታዎች አስተዳዳሪ ውስጥ ሁኔታዎችን ይምረጡ።';
$ec_lang['lpn_time_scn_overrides']='የሁኔታ የራስ ዋጋዎች፦';
$ec_lang['lpn_settings_table_major']='ዋና ርዕስ';
$ec_lang['lpn_settings_table_minor']='ንዑስ ርዕስ';
$ec_lang['lpn_settings_table_category']='ምድብ';
// The Settings table's third heading level, between Minor heading and Setting: the label field, coloured
// field, asset or custom property a group of settings belongs to (Tom, 2026-10-07: "We could call it
// 'Owner'.").
$ec_lang['lpn_settings_table_owner']='ባለቤት';
$ec_lang['lpn_settings_table_setting']='ቅንብር';
$ec_lang['lpn_settings_table_yes']='አዎ';
$ec_lang['lpn_settings_table_no']='አይ';
$ec_lang['lpn_settings_row_of']='{setting}፣ {member}';
$ec_lang['lpn_settings_row_labels_field']='{labels}፦ {field}';
$ec_lang['lpn_settings_row_labels_part']='{labels}፦ {field}፣ {part}';
$ec_lang['lpn_settings_row_labels_customer']='የደንበኛ ምልክቶች';
$ec_lang['lpn_settings_row_label_before']='ከፊት ያለ ጽሑፍ';
$ec_lang['lpn_settings_row_label_after']='ከኋላ ያለ ጽሑፍ';
// A label field's settings, named in the Setting column with the field itself in the Owner column
// (Tom, 2026-10-07: "Symbology.Node labels.ID.Is Active", "Show order", "Drop order"). Whether the
// value appears on the label at all; where it sits on the label (1 first); which value is given up
// first when labels crowd (1 first).
$ec_lang['lpn_settings_row_label_on']='ንቁ ነው';
$ec_lang['lpn_settings_row_label_show']='የማሳያ ቅደም ተከተል';
$ec_lang['lpn_settings_row_label_drop']='የመተው ቅደም ተከተል';
// The Setting column of an ID prefix row; the asset it applies to is in the Owner column.
$ec_lang['lpn_settings_row_id_prefix']='የመለያ ቅድመ ቅጥያ';
$ec_lang['lpn_settings_row_symbol_cap_multiple']='ትልቁ ምልክት፣ እንደ የተለመደ የቧንቧ ርዝመት ብዜት';
$ec_lang['lpn_settings_row_symbol_cap_percentile']='የተለመደ የቧንቧ ርዝመት፣ እንደ የሁሉም ቧንቧ ርዝመቶች ፐርሰንታይል';
$ec_lang['lpn_settings_row_contour_labels']='የኮንቱር ምልክቶች';
$ec_lang['lpn_settings_row_check_freq']='የአቋም ማረጋገጫ ድግግሞሽ';
$ec_lang['lpn_settings_row_max_check']='ከፍተኛ የአቋም ማረጋገጫዎች';
$ec_lang['lpn_settings_row_status_report']='የአቋም ሪፖርት';
$ec_lang['lpn_settings_row_pda_src']='በፋይሉ ውስጥ የተገለጹ የግፊት-መር አማራጮች';
$ec_lang['lpn_settings_row_quality_option']='ፋይሉ እንደገለጸው የጥራት አማራጭ';
$ec_lang['lpn_settings_row_tolerance']='ትክክለኛነት (የቆዩ ፕሮጀክቶች)';
$ec_lang['lpn_settings_row_emitter_exponent_old']='የኤሚተር አርቢ (የቆዩ ፕሮጀክቶች)';
$ec_lang['lpn_settings_row_elev_source_old']='የከፍታ ምንጭ (የቆዩ ፕሮጀክቶች)';
$ec_lang['lpn_settings_row_basemap']='የመሠረት ካርታ';
$ec_lang['lpn_settings_row_basemap_last']='የሚመለስበት የመሠረት ካርታ';
$ec_lang['lpn_settings_row_customer_max_width']='የደንበኛ ምልክቶችን በዚህ የካርታ ስፋት ወይም ባነሰ ሲጠጋ አሳይ';
$ec_lang['lpn_settings_row_quality_step']='የጥራት ጊዜ ደረጃ';
$ec_lang['lpn_settings_row_view']='የካርታ እይታ (መሃል እና መጠን)';
$ec_lang['lpn_settings_row_bubbles']='በካርታው ላይ ያሉ የጊዜ ተከታታይ ግራፎች';
$ec_lang['lpn_settings_row_contour_fill']='የኮንቱር መሙያ';
$ec_lang['lpn_settings_row_contour_opacity']='የኮንቱር መሙያ ግልጽነት';
$ec_lang['lpn_settings_row_contour_interval']='የኮንቱር ክፍተት';
$ec_lang['lpn_settings_row_contour_buffer']='የኮንቱር ማቋረጫ';
$ec_lang['lpn_settings_row_contour_terrain']='በነጥቦች መካከል የኮንቱር መሬት ከMapbox DEM';
$ec_lang['lpn_settings_row_new_asset']='አዲስ አካሎች፦ {setting}';
$ec_lang['lpn_settings_row_default']='{value} (ነባሪ)';
$ec_lang['lpn_settings_row_view_value']='መሃል {x}፣ {y}፤ መጠን {s}';
$ec_lang['lpn_settings_held_in']='በ{scenario} ውስጥ የራስ ዋጋ።';
$ec_lang['lpn_settings_view_center']='የካርታ መሃል';
$ec_lang['lpn_settings_view_scale']='የካርታ መጠን';
$ec_lang['lpn_settings_view_scale_tip']='በካርታው መሃል ያለው መጠን፣ እንደ 1:N። ወደዚያ መጠን ለማጉላት 1:2000፣ ወይም ዝም ብሎ 2000 ይተይቡ።';
$ec_lang['lpn_settings_view_top_left']='የላይኛው ግራ ማዕዘን';
$ec_lang['lpn_settings_view_bottom_right']='የታችኛው ቀኝ ማዕዘን';
$ec_lang['lpn_settings_view_save']='ይህን እይታ በዚህ ሁኔታ ውስጥ አስቀምጥ';
$ec_lang['lpn_settings_view_save_tip']='ይህን የካርታ መሃል እና መጠን በተከፈተው ሁኔታ ውስጥ ያከማቻል፣ ስለዚህ ያንን ሁኔታ መክፈት ካርታውን ወደዚህ ያንቀሳቅሳል። ካርታውን ከዚያ በኋላ ማንቀሳቀስ ይህንን እንደገና እስኪጫኑ ድረስ ምንም አይለውጥም። የ{base} እይታን እንደገና ለመከተል የራስ ዋጋውን ያጽዱ።';
$ec_lang['lpn_settings_row_basemap_osm']='የመንገድ ካርታ';
$ec_lang['lpn_settings_row_basemap_satellite']='የሳተላይት ምስሎች';
$ec_lang['lpn_settings_row_basemap_topo']='የመልክዓ ምድር ካርታ';
$ec_lang['lpn_settings_units_one_project']='መለኪያ ክፍሎች በእያንዳንዱ ሁኔታ ተመሳሳይ ናቸው።';
$ec_lang['lpn_settings_restore_base_only']='ነባሪዎችን ለመመለስ ወደ መሠረት ይቀይሩ።';
$ec_lang['lpn_alt_cat_physical']='አካላዊ';
$ec_lang['lpn_alt_cat_demand']='ፍላጎት';
$ec_lang['lpn_alt_cat_topology']='ንቁ ቶፖሎጂ';
$ec_lang['lpn_alt_cat_topology_tip']='የአካል ማንቃት';
$ec_lang['lpn_alt_cat_initial']='የመጀመሪያ ቅንብሮች';
$ec_lang['lpn_alt_cat_constituent']='ንጥረ ነገር';
$ec_lang['lpn_alt_cat_fireflow']='የእሳት ፍሰት';
$ec_lang['lpn_alt_cat_energy']='የኃይል ወጪ';
$ec_lang['lpn_alt_cat_text']='ጽሑፍ';
$ec_lang['lpn_alt_cat_presentation']='አቀራረብ';
// Edited by TGH 2026-09-07
// Task 721: the scenarios every new project starts with. Keep the leading number: the list sorts
// by name, and the numbers hold Tom's order in every language.
$ec_lang['lpn_scenario_preset_flow_static']='1. የፍሰት ሙከራ፦ የማይንቀሳቀስ';
$ec_lang['lpn_scenario_preset_flow_static_tip']='ለንድፍ መረብ የፍሰት ሙከራ ማስተካከያ በ0 ፍሰት። በዚህ ሁኔታ ውስጥ በሁሉም መገናኛዎች ላይ ያለውን ፍላጎት ወደ 0 ያዘጋጁ።';
$ec_lang['lpn_scenario_preset_flow_mid']='2. የፍሰት ሙከራ፦ መካከለኛ';
$ec_lang['lpn_scenario_preset_flow_mid_tip']='ለንድፍ መረብ የፍሰት ሙከራ ማስተካከያ በመጀመሪያው በተመዘገበው ፍሰት። በዚህ ሁኔታ ውስጥ በሚፈሰው መገናኛ ላይ ያለውን ፍላጎት ወደ መጀመሪያው በተለካው ፍሰት፣ በሌሎች መገናኛዎች ሁሉ ላይ ያለውን ፍላጎት ወደ 0 ያዘጋጁ።';
$ec_lang['lpn_scenario_preset_flow_max']='3. የፍሰት ሙከራ፦ ከፍተኛ';
$ec_lang['lpn_scenario_preset_flow_max_tip']='ለንድፍ መረብ የፍሰት ሙከራ ማስተካከያ በተመዘገበው ከፍተኛ ፍሰት። በዚህ ሁኔታ ውስጥ በሚፈሰው መገናኛ ላይ ያለውን ፍላጎት ወደ ተለካው ከፍተኛ ፍሰት፣ በሌሎች መገናኛዎች ሁሉ ላይ ያለውን ፍላጎት ወደ 0 ያዘጋጁ።';
$ec_lang['lpn_scenario_preset_average_day']='4. አማካይ ቀን';
$ec_lang['lpn_scenario_preset_average_day_tip']='የፍላጎት ማባዣ 1፦ እያንዳንዱ ፍላጎት እንደገባው ነው፣ ይህም እንደ አማካይ ቀን ፍላጎት ይወሰዳል።';
$ec_lang['lpn_scenario_preset_max_day']='5. ከፍተኛ ቀን';
$ec_lang['lpn_scenario_preset_mult_tip']='የፍላጎት ማባዣ {mult} ጊዜ አማካይ ቀን፣ ጊዜያዊ ዋጋ። አብዛኞቹ ስርዓቶች በ{lo} እና በ{hi} መካከል ይወድቃሉ (National Research Council, 2006)። ለሚቀረጸው ስርዓት ዋጋውን በቅንብሮች፣ ስሌት፣ ሃይድሮሊክስ፣ የፍላጎት ማባዣ ውስጥ ያዘጋጁ።';
$ec_lang['lpn_scenario_preset_peak_hour']='6. ከፍተኛ ሰዓት';
$ec_lang['lpn_delete_drops_overrides']='ይህን አካል መሰረዝ የሁኔታ የራስ ዋጋዎቹንም ({n}) ይሰርዛል። ይቀጥሉ?';
$ec_lang['lpn_push_base_only']='ይህ ተግባር ራሱን ስዕሉን ይቀይራል፣ ስለዚህ ሊደረግ የሚችለው በ{base} ውስጥ ብቻ ነው። ወደ {base} ይቀይሩና እንደገና ይሞክሩ።';
$ec_lang['lpn_field_active']='ንቁ ነው?';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_active_tip']='አካሉን በስዕሉ ላይ አቆይቶ ከመረቡ ውጭ ለማድረግ ይህን ሳጥን ያጽዱ፦ በግራጫ ይሳላል፣ ፈታቹም ችላ ይለዋል። በሁኔታ ውስጥ ቧንቧ ንቁ ወይም ንቁ ያልሆነ የሚደረገው በዚህ መንገድ ነው።';
// ---- Task 412: a Base-wide property SAYS it is Base-wide ----
// Shown only inside a scenario, on the rows that have no "Only in this scenario" box, so the two
// states are read the same way. Before this, a Base-wide row was announced by an ABSENCE, and an
// absence cannot be told from an oversight (Tom, 2026-08-17: "How do they know, other than trial
// and error, that position applies to all?"). Static text, never a permanently-unticked box.
// Carries the sentence Task 338 owes: the drawing belongs to the network, not to the scenario.
// A scenario is a set of water values; two scenarios of one network must look the same, or you
// cannot compare them.
$ec_lang['lpn_settings_emitter_exponent']='የመርጫ አርቃቂ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_emitter_exponent_tip']='የEPANET ኤሚተር ቀመር ለመርጫዎችና ለፍሳሾች ገላጭ፦ ፍሰት = ቅንጅት × ግፊት ወደዚህ ገላጭ ተነስቶ። ውጤቶችን የሚነካው ኤሚተር ቅንጅት ባላቸው ነጥቦች ላይ ብቻ ነው።';
// The Settings panel's Computation section (Tom, 2026-08-10). "Computation", not "Solver": what the
// two rows under it decide is the arithmetic the user gets, and "solver" names the internals.
$ec_lang['lpn_elev_dem_sample']='የመሬት ገጽታ አንብብ';
$ec_lang['lpn_elev_dem_sample_tip']='በዚህ ነጥብ ላይ የDEM ከፍታን አንብብና ከታች አሳይ። በከፍታ ሳጥኑ ውስጥ ምንም አይለወጥም። የDEM አግድም ጥራት ለአብዛኛው የምድር ክፍል በግምት 30 ሜትር ነው፣ የተሻለ መረጃ ባለበት ደግሞ የተሻለ ነው።';
$ec_lang['lpn_elev_dem_use']='የመሬት ገጽታውን ተጠቀም';
$ec_lang['lpn_elev_dem_use_tip']='በዚህ ነጥብ ላይ ያለውን የDEM ከፍታ ከላይ ወዳለው የከፍታ ሳጥን አስገባ፣ እዚያ ያለውን በመተካት። DEM እስካሁን ካልተነበበ መጀመሪያ ይነበባል። አንድ ቀልብስ መልሶ ያመጣዋል።';
$ec_lang['lpn_elev_dem_none']='የመሬት ገጽታው ለዚህ ነጥብ ምንም ከፍታ የለውም።';
$ec_lang['lpn_elev_dem_said']='የMapbox DEM ከፍታ፦ {v} {u}።';
$ec_lang['lpn_settings_elev_source']='የከፍታ ምንጭ';
$ec_lang['lpn_settings_elev_source_tip']='የ2026 Mapbox DEM አግድም እና ቁመታዊ ትክክለኛነት በUS ውስጥ ከ1–10 ሜትር እና ከ1 ሜትር በታች፣ በአውሮፓና በጃፓን 2–10 ሜትር እና 1–3 ሜትር፣ በዓለም አቀፍ ደረጃ 30 ሜትር እና 10–16 ሜትር፣ በዋልታዎች ላይ ደግሞ 90 ሜትር እና ከ16 ሜትር በላይ ይደርሳል።';
$ec_lang['lpn_settings_elev_source_typed']='የተተየበ ዋጋ';
$ec_lang['lpn_settings_elev_source_dem']='የMapbox DEM';
$ec_lang['lpn_settings_accuracy']='ትክክለኛነት';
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
$ec_lang['lpn_settings_default_is']='ነባሪው {n} ነው።';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_accuracy_tip']='ፈታቹ ከመቆሙ በፊት ሊደርስበት የሚገባ የመጣጣም ገደብ፣ ከአንድ ሙከራ ወደ ቀጣዩ የፍሰት ጠቅላላ ለውጥ በግንኙነቶች ውስጥ በጠቅላላ ፍሰት ተካፍሎ የሚለካ። አነስተኛ ቁጥር ይበልጥ ትክክለኛ ነው እና ረዘም ይወስዳል።';
$ec_lang['lpn_settings_specific_gravity']='ልዩ ስበት';
// **THE PASHTO COLLISION THIS ANSWERS IS REAL AND IS INSIDE PASHTO** (sprint 584-wave1). ps renders
// this key with the word غلظت, which carries BOTH viscosity/thickness AND concentration -- so it
// collided with the word the same sprint used for lpn_result_concentration, on the same screen.
// Tom approved a synonym on 2026-09-06. **HIS FIRST WORDING WAS 'Relative rate of diffusion' and it
// is NOT what shipped**: that is diffusivity, and this key is viscosity. He was given a friction
// entry that quoted a translator's mistaken description of the key without anyone checking it
// against this file -- so the note below says what the number IS and what it is NOT, because two
// separate readers have now reached for a transport coefficient on a fluid property.
$ec_lang['lpn_settings_trials']='ከፍተኛ ሙከራዎች';
$ec_lang['lpn_settings_trials_tip']='ፈታቹ በማይጣጣም መረብ ላይ ከመቆሙ በፊት ከፍተኛው የሙከራዎች ብዛት።';
// **THE REST OF EPANET'S HYDRAULIC OPTIONS GET A ROW EACH** (Tom, 2026-08-29: *"every setting from
// EPANET must be added and implemented unless research says otherwise"*). Written in OUR words and
// not EPANET's -- there is no "Unbalanced" or "DampLimit" on the page, because a name only a person
// who already reads .inp files can parse teaches nobody anything.
//
// **EACH TIP SAYS WHICH SOLVER READS THE BOX, AND THAT IS THE LOAD-BEARING SENTENCE.** These five
// act inside EPANET's iteration and the built-in solver has no equivalent term, so a user who does
// not know which engine is answering cannot tell a control that did nothing from a setting that had
// no effect. Saying it in the tip is cheaper than a second Settings section, and honest.
$ec_lang['lpn_settings_unbalanced']='ካልረጋ';
$ec_lang['lpn_settings_unbalanced_tip']='ሙከራዎቹን ጨርሶ አሁንም ያልተጣጣመ መረብ የሚወሰድ እርምጃ። ተጨማሪ ሙከራዎችን መፍቀድ ብዙ ጊዜ መጣጣም ላይ ይደርሳል። ማቆም የመጨረሻውን ሙከራ እንዳለ ሪፖርት ያደርጋል፣ ይህም መፍትሔ አይደለም።';
$ec_lang['lpn_settings_unbalanced_continue']='ተጨማሪ ሙከራዎችን ፍቀድ';
$ec_lang['lpn_settings_unbalanced_stop']='አቁምና የመጨረሻውን ሙከራ አሳውቅ';
$ec_lang['lpn_settings_unbalanced_trials']='ከማሳወቅ በፊት ተጨማሪ ሙከራዎች';
$ec_lang['lpn_settings_unbalanced_trials_tip']='ከላይ ያለው ከፍተኛ ገደብ ካለቀ በኋላ፣ የመጨረሻው ሙከራ ሪፖርት ከመደረጉ በፊት የሚፈቀዱ ተጨማሪ ሙከራዎች ብዛት።';
$ec_lang['lpn_settings_head_error']='የሄድ ስህተት ገደብ';
$ec_lang['lpn_settings_head_error_tip']='ፈታቹ ከመቆሙ በፊት ማለፍ ያለበት ተጨማሪ ፈተና፦ በአንድ ቧንቧ ላይ የቀረው ትልቁ የሄድ ስህተት። ዜሮ ይህ ፈተና እንዳይተገበር ያደርጋል። የEPANET ፈታች ብቻ ነው ይህን ሳጥን የሚያነበው።';
$ec_lang['lpn_settings_flow_change']='የፍሰት ለውጥ ገደብ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_flow_change_tip']='ፈታቹ ከመቆሙ በፊት ማለፍ ያለበት ተጨማሪ ፈተና፦ በአንድ ቧንቧ ፍሰት ላይ ከአንዱ ሙከራ ወደ ቀጣዩ ያለው ትልቁ ለውጥ። ዜሮ ይህ ፈተና እንዳይተገበር ያደርጋል። የEPANET ፈታች ብቻ ነው ይህን ሳጥን የሚያነበው።';
$ec_lang['lpn_settings_damp_limit']='ማርገብ የሚጀምረው በ';
$ec_lang['lpn_settings_damp_limit_tip']='ፈታቹ ትንንሽ እርምጃዎችን መውሰድ የሚጀምርበት ትክክለኛነት፣ ይህም የሚወዛወዝ መረብ እንዲረጋ ሊረዳ ይችላል። ዜሮ ፈታቹ በጭራሽ እንዳያረግብ ያደርጋል። የEPANET ፈታች ብቻ ነው ይህን ሳጥን የሚያነበው።';
$ec_lang['lpn_settings_option_unset']='አልተገለጸም';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_demand_multiplier_tip']='ሁሉንም በመረቡ ውስጥ ያሉ ፍላጎቶች በአንድ ጊዜ የሚተገበር ነጠላ ቅንጅት። እያንዳንዱ ሁኔታ የተለየ ዋጋ ሊኖረው ይችላል፣ ስለዚህ አማካይ ቀን፣ ከፍተኛ ቀን፣ ወይም ከፍተኛ ሰዓት ይህን ቅንብር ብቻ በመቀየር ሊፈጠሩ ይችላሉ።';
$ec_lang['lpn_settings_engine_native']='አብሮ የተሰራውን ፈታች ተጠቀም';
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
$ec_lang['lpn_settings_engine_native_tip']='አብሮ የተሰራውን ፈታች ለመጠቀም ይህን ምልክት ያድርጉበት። ካልሆነ፣ ከUS EPA የሆነው የEPANET ፈታች ይጠቀማል። አብሮ የተሰራው ፈታች ገጹ የሚገነባውን እያንዳንዱን መረብ ያስኬዳል፣ የተራዘመ ጊዜ ማስመሰያንና የEPANET-MSX ትንተናን ጨምሮ፣ የአቋም አሞሌውም የትኛው ፈታች ጥቅም ላይ እንደዋለ ይገልጻል። EPANET የማይቀበለውን ግቤት አብሮ የተሰራው ፈታችም አይቀበልም፣ የአቋም አሞሌውም ይዘግባል። የEPANET ፈታች ለመጀመሪያ ጊዜ ሲጠቀም ወደ 650 KB ይወርዳል፣ ከዚያም በዚህ መሣሪያ ላይ ይቀመጣል።';
$ec_lang['lpn_engine_loading']='የEPANET ፈታች በመጫን ላይ…';
$ec_lang['lpn_engine_failed']='የEPANET ፈታች ሊጫን አልቻለም። በምትኩ አብሮ የተሰራውን ማስያ በማሳየት ላይ።';
$ec_lang['lpn_engine_failed_why']='{reason} በምትኩ አብሮ የተሰራው ፈታች እየታየ ነው።';
// Said out loud, never silently: the user picked the built-in solver and this network was sent to
// the EPANET solver anyway, because it holds a valve the built-in solver does not calculate. The
// setting is not changed, so removing the valve puts the page straight back on the chosen engine.
$ec_lang['lpn_unit_unknown']='ይህ ስዕል ይህ ገጽ የማይደግፈውን መለኪያ ክፍል ይገልጻል፦ {unit}። ሁሉም ዋጋዎች እንደገቡ በትክክል ተጠብቀው ይታያሉ፣ ምንም አልተለወጠም። የመለወጫ ቅንጅቱ ስለማይታወቅ መለኪያ ክፍሉ እስኪደገፍ ድረስ ምንም ሊሰላ አይችልም።';
$ec_lang['lpn_engine_manning_note']='ማስታወሻ፦ የማኒንግ ሻካሪነት ሲጠቀሙ፣ EPANET በማኒንግ እኩልታ ውስጥ ያለውን ቋሚ ቁጥር ስለሚያጠጋጋ፣ የሄድ ኪሳራው ከትክክለኛው ስሌት በግምት 0.6% ያንሳል።';
// ---- EPANET said no (ROADMAP Task 471) -------------------------------------------------------
// Three sentences for three different facts, on the model of lpn_unit_unknown: what would not
// happen, what the solver itself objected to, and where the numbers on screen actually came from.
// A user told only the first goes looking for a broken pipe; a user told none of them -- which is
// what shipped until now -- reads our own solver's answer as EPANET's.
$ec_lang['lpn_engine_refused']='የEPANET ፈታች ይህን መረብ አልተቀበለም፣ ስለዚህ ስራው አልተጀመረም።';
// {message} is EPANET's own text and is NOT translated: it names what the solver choked on, which
// is the only part a user can act on, and nothing of ours could reconstruct it.
$ec_lang['lpn_engine_refused_why']='የEPANET ፈታች መልዕክት፦ {message}';
$ec_lang['lpn_engine_refused_fallback']='በስክሪኑ ላይ ያሉት ቁጥሮች ከውስጠ-ግንብ ፈታች ይልቅ የመጡ ናቸው።';
// A run EPANET started and could not finish, for example when a tank empties and the junctions it
// fed have no other source (Error 110). {time} is the run time it stopped at, H:MM.
$ec_lang['lpn_time_run_stopped']='የEPANET ሩጫ በ{time} ላይ አልተሳካም፣ ስለዚህ ውጤት የለውም። ፈታች (ሩጫ) ሪፖርቱ ምክንያቱን ይናገራል።';
$ec_lang['lpn_time_stat_stopped']='{statistic} አልታየም፦ ሩጫው ጊዜው ከማብቃቱ በፊት ቆሟል።';
$ec_lang['lpn_time_stopped_no_quality']='የውሃ ጥራት ውጤቶች አልተሰሉም፣ ምክንያቱም የጥራት ትንተናው የሚጀምረው የሃይድሮሊክ ሩጫው ካበቃ በኋላ ነው።';
$ec_lang['lpn_energy_stopped']='የEPANET ሩጫ ጊዜው ከማብቃቱ በፊት ቆሟል፣ ስለዚህ የፓምፕ ኃይል ውጤቶች አልተሰሉም።';
$ec_lang['lpn_time_run_stopped_kept']='የEPANET ሩጫ በ{time} ላይ ቆሟል። ውጤቶቹ የፈታው የመጨረሻው ጊዜ እስከሆነው {solved} ድረስ ይታያሉ፣ ከዚያ በኋላ ምንም አይታይም። ፈታች (ሩጫ) ሪፖርቱ ምክንያቱን ይናገራል።';
// Why a stopped run stopped, read from EPANET's own run report (R-402). {link} is the link EPANET
// had just closed, {tank} the tank at one end of it, {nodes} the ids of the nodes EPANET then could
// not solve for, comma-separated. Follows lpn_time_run_stopped or lpn_time_run_stopped_kept.
$ec_lang['lpn_time_run_cut_off']='EPANET {link}ን ዘግቶ ነበር እና ከዚያ ለ{nodes} መፍታት አልቻለም።';
$ec_lang['lpn_time_run_cut_off_full']='ታንክ {tank} ሙሉ ነበር፣ ስለዚህ EPANET ውሃ እንዳይገባበት {link}ን ዘግቶ ነበር፣ ከዚያም ለ{nodes} መፍታት አልቻለም። ይህ የሚሆነው ሙሉ ታንክ ውሃ የሚወጣበት ሲያጣ ነው፣ ለምሳሌ ሁሉም ፍላጎቶች ዜሮ ሲሆኑ። ከዜሮ በትንሹ የሚበልጥ ፍላጎት፣ ወይም ከከፍተኛው በትንሹ ዝቅ ያለ የታንክ ደረጃ ይህንን ያስቀራል።';
$ec_lang['lpn_time_run_cut_off_empty']='ታንክ {tank} ባዶ ነበር፣ ስለዚህ EPANET ተጨማሪ እንዳይወጣ {link}ን ዘግቶ ነበር፣ ከዚያም ለ{nodes} መፍታት አልቻለም።';
// The run's own version of that last sentence: a period run has a moment and a tank level to name,
// and a one-moment solve does not, which is where the shared label stops.
$ec_lang['lpn_time_run_fell_back']='በማያ ገጹ ላይ ያሉት ቁጥሮች በምትኩ ከአብሮ የተሰራው ፈታች የመጡ ናቸው። መረቡን በ{time} ላይ ብቻ ያሳያሉ፣ እያንዳንዱ ታንክ በመነሻ ደረጃው ላይ ሆኖ።';
// ---- controls we could not use (ROADMAP Task 466) ---------------------------------------------
// A control naming an element that is no longer drawn has to be left out -- EPANET rejects the
// whole network over one of them -- and {ids} names which, because "a control was ignored" with
// nothing to point at leaves the user reading every sentence they ever wrote.
// Edited by TGH 2026-09-07
$ec_lang['lpn_control_dangling_note']='እነዚህ መቆጣጠሪያዎች በዚህ ፕሮጀክት ውስጥ ከሌለ አካል ስም ጠቅሰዋል፣ ስለዚህ ቀርተዋል፦ {ids}';
$ec_lang['lpn_control_unreadable_note']='እነዚህ መቆጣጠሪያዎች ሊነበቡ አልቻሉም፣ ስለዚህ ቀርተዋል፦ {ids}';
$ec_lang['lpn_control_inactive_note']='እነዚህ መቆጣጠሪያዎች በዚህ ሁኔታ ውስጥ ንቁ ያልሆነ አካልን ያመለክታሉ፣ ስለዚህ በሩጫው ውስጥ ችላ ይባላሉ፦ {ids}';
$ec_lang['lpn_rule_inactive_note']='እነዚህ ህጎች በዚህ ሁኔታ ውስጥ ንቁ ያልሆነ አካልን ያመለክታሉ፣ ስለዚህ በሩጫው ውስጥ ችላ ይባላሉ፦ {ids}';
$ec_lang['lpn_rule_dangling_note']='እነዚህ ህጎች በዚህ ፕሮጀክት ውስጥ ከሌለ አካል ጋር የተያያዙ ናቸው፣ ስለዚህ በዚህ ሩጫ ችላ ተብለዋል፦ {ids}';
$ec_lang['lpn_rule_unreadable_note']='እነዚህ ህጎች ሊነበቡ አልቻሉም፣ ስለዚህ በዚህ ሩጫ ችላ ተብለዋል፦ {ids}';
$ec_lang['lpn_settings_text_size']='የጽሑፍ መጠን (ፒክሰሎች)';
// Symbols (node circles, pipe width, flow arrows, vertex handles) are sized as a MULTIPLE of the
// text size rather than in their own units (Tom, 2026-07-30), so one number changes how big
// everything on the map is and symbols follow the text into map-vs-screen units automatically.
$ec_lang['lpn_settings_symbol_size']='የምልክት መጠን (ፒክሰሎች)';
$ec_lang['lpn_settings_link_width']='የግንኙነት መስመር ስፋት (ፒክሰሎች)';
// Task 549: turning the flow arrows off. "Flow direction" is the profession's own phrase and
// EPANET's own display option, so it is named rather than explained; the tip carries the two things
// the label cannot say, which are that the arrows only appear once there are results and that the
// setting travels with the project.
$ec_lang['lpn_settings_show_arrows']='የፍሰት አቅጣጫ ቀስቶች';
$ec_lang['lpn_settings_show_arrows_tip']='ውሃው በየትኛው አቅጣጫ እየፈሰሰ እንደሆነ የሚያሳይ ቀስት በእያንዳንዱ ቧንቧ ላይ ይሳሉ። ቀስቶቹ ከስራ በኋላ ይታያሉ፣ ማጥፋታቸውም ውጤቶቹን አይለውጥም።';
$ec_lang['lpn_settings_align_labels']='የግንኙነት ምልክቶችን ከግንኙነት መስመሮች ጋር አሰልፍ';
$ec_lang['lpn_settings_readability_bias']='ምልክት ከቋሚው ግራ ከዚህ ቁጥር ዲግሪ በላይ ካዘነበለ ገልብጠው ያሳዩት';
$ec_lang['lpn_settings_readability_bias_tip']='ምልክቱ ከቋሚው መስመር ግራ በኩል ከዚህ ቁጥር ዲግሪ በላይ ካዘነበለ፣ ትክክለኛውን ገጽታ ለመጠበቅ ገልብጠው ያሳዩት።';
$ec_lang['lpn_settings_mask_labels']='ከምልክቶች በስተጀርባ ጠንካራ ቀለም';
$ec_lang['lpn_settings_text_halo']='የጽሑፍ ዙሪያ መስመር ስፋት (የጽሑፍ መጠን በመቶኛ)';
$ec_lang['lpn_settings_text_halo_tip']='ከካርታ ጽሑፍ ጀርባ ያለው ጠንካራ ዙሪያ መስመር ስፋት፣ እንደ የጽሑፍ መጠን በመቶኛ። ከምልክቶች ጀርባ ያለው ጠንካራ ዳራ ሲበራ ይሠራል።';
// Task 408: dragging a label away from its node draws a leader line, and this pulls that line onto
// a round angle when the drag comes close to one. The values are numbers and the degree sign, which
// need no translation; "Off" borrows lpn_settings_legend_off, the same word for the same idea.
// **NOT "snap to grid"** -- nothing here snaps to a grid of positions, and a reader who has used a
// drawing program would expect exactly that from those words.
$ec_lang['lpn_settings_leader_snap']='የመሪ መስመሮች ወደ ተወሰኑ ማዕዘኖች ይሳቡ';
// Edited by TGH 2026-09-07
// **THE LABELING THRESHOLD** (Tasks 669 and 705). The row's name is Tom's own wording from the
// Task 705 restorations. Its capture button reuses lpn_settings_label_use_view, the customer
// row's key, because it is the same button doing the same thing. The placeholder is the only place
// on screen that says what a blank box means. The length unit is shown beside the box at run time.
$ec_lang['lpn_settings_label_max_width']='ካርታው ወደዚህ ስፋት ወይም ከዚያ በታች ሲጠጋ ምልክቶችን አሳይ';
// **NO LONGER SAYS ANYTHING ABOUT SYMBOL SIZE** (Task 705, Tom, 2026-09-22: *"I'd prefer not to have
// two rules"*, removing the "piggyback" where a blank box here also decided where symbols stopped
// growing). That rule now lives entirely in lpn_settings_symbol_cap_tip below.
// **0 IS NEVER, IN THE CUSTOMER TIP'S OWN WORDING** (2026-09-23, replacing "Thematic map
// (colors only)"). See lpn_labels_customer_width_tip above for the pattern this follows.
// **LAST SENTENCE REMOVED** (Tom, 2026-09-23 (c): "similar to the all labels tip, but with the
// last sentence removed since it's misleading") -- "Text you placed yourself stays, and your label
// choices are kept either way" implied this row decides what survives, which it does not.
$ec_lang['lpn_settings_label_max_width_tip']='ምልክቶች የሚሳሉት የካርታው እይታ ይህን ያህል ሰፊ ወይም ከዚያ ጠባብ ሲሆን ብቻ ነው። በእያንዳንዱ ማጉላት ለመሳል ሳጥኑን ባዶ ይተዉት። በማንኛውም ማጉላት ምልክት ፈጽሞ ላለመሳል 0 ያስገቡ።';
// **"ALWAYS SHOW", NOT "ALWAYS SHOW LABELS"** (Tom, 2026-09-23 (a)) -- shared as the placeholder
// for both the all-labels row above and the customer row (lpn_labels_customer_width_tip's row),
// so a word this generic does not need "labels" or "customer labels" to say what a blank box means.
$ec_lang['lpn_settings_label_always']='ሁልጊዜ አሳይ';
// **THE ONE MAXIMUM-SYMBOL-SIZE RULE** (Task 705, his own wording, 2026-09-22: *"Prevent nodes from
// scaling larger than __ times the length of the __ percentile pipe"*). Split across three keys
// because the row holds two number boxes; the row label is the leading fragment, `_mid` sits
// between the boxes and `_post` follows the second one (which is shown as a percentage, so "20"
// reads as "20% percentile pipe").
$ec_lang['lpn_settings_symbol_cap_sentence']='ነጥቦች ከዚህ የሚበልጥ መጠን እንዳያድጉ ገድብ፦ {n} እጥፍ የ {p} ኛ ፐርሰንታይል ቧንቧ ርዝመት';
$ec_lang['lpn_settings_symbol_cap_tip']='መገናኛዎች የካርታ ዲያሜትራቸው በመረቡ ውስጥ ካሉ የሁሉም ቧንቧ ርዝመቶች በዚህ ፐርሰንታይል ካለው ቧንቧ ርዝመት ይህን ያህል እጥፍ ሲሆን የስክሪን መጠናቸውን መያዝ ያቆማሉ። ከዚያ ነጥብ በኋላ በካርታው ላይ፣ ሲያርቁ መገናኛዎች፣ ቧንቧዎችና ሌሎች ምልክቶች በስክሪኑ ላይ ይቀንሳሉ። ማጠራቀሚያዎችና ታንኮች ልዩ ናቸው እና በእያንዳንዱ ማጉላት የስክሪን መጠናቸውን ይይዛሉ።';
// Fading the symbols (not the labels) is a LAYOUT aid: it lets a backdrop aerial or plan show
// through the network while you place nodes on top of it (Tom, 2026-07-30).
$ec_lang['lpn_settings_symbol_opacity']='የምልክት ግልጽነት (0 እስከ 1)';
// The counterpart control: fade the backdrop image so a busy or dark one stops swallowing the
// network drawn over it (Tom, 2026-07-30).
$ec_lang['lpn_settings_backdrop_opacity']='የበስተጀርባ ምስል ግልጽነት (0 እስከ 1)';
// Task 617: a display-time filter on the street or satellite tiles only; the drawing and the credit are untouched.
$ec_lang['lpn_settings_basemap_style']='የመሠረት ካርታ ዘይቤ';
$ec_lang['lpn_basemap_style_normal']='መደበኛ';
$ec_lang['lpn_basemap_style_muted']='የደበዘዘ';
$ec_lang['lpn_basemap_style_faded']='የለቀቀ';
$ec_lang['lpn_basemap_style_grayscale']='ግራጫ ሚዛን';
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
$ec_lang['lpn_settings_legend_position']='የምልክቶች ማብራሪያ ሳጥን ቦታ';
// ROADMAP Task 529. Tom, 2026-08-25, after a phone session: *"one of the legend placement options
// must be 'Off'... Especially the labels legend. With all the control we have given the user, the
// legend is of less value now compared to when we were distinguishing coloured numbers."*
// It sits in the placement dropdown, not beside it as a checkbox, because where the box goes and
// whether it goes anywhere are one decision.
$ec_lang['lpn_settings_legend_off']='ምንም';
// Split from `lpn_settings_legend_off` 2026-09-02 (Task 573 Wave 0). One key served a legend
// POSITION list and a leader-snap ANGLE list; English 'Off' covers both and Spanish does not
// (Ninguno for a position, Desactivado for a switch), so one of the two selects was going to be
// wrong in most of the 26.
$ec_lang['lpn_settings_snap_off']='ጠፍቷል';
$ec_lang['lpn_settings_legend_top_left']='ከላይ ግራ';
$ec_lang['lpn_settings_legend_top_right']='ከላይ ቀኝ';
$ec_lang['lpn_settings_legend_middle_left']='መካከል ግራ';
$ec_lang['lpn_settings_legend_middle_right']='መካከል ቀኝ';
$ec_lang['lpn_settings_legend_bottom_left']='ከታች ግራ';
$ec_lang['lpn_settings_legend_bottom_right']='ከታች ቀኝ';
$ec_lang['lpn_settings_color_node_field']='የነጥብ ቀለም';
$ec_lang['lpn_settings_color_link_field']='የቧንቧ ቀለም';
$ec_lang['lpn_settings_color_ramp']='የቀለም እቅድ';
$ec_lang['lpn_settings_color_credits']='ምስጋናዎች';
$ec_lang['lpn_color_ramp_epanet']='ከሰማያዊ ወደ ቀይ (EPANET)';
$ec_lang['lpn_color_ramp_viridis']='ከወይን ጠጅ ወደ ቢጫ (አንዱን ቀለም ከሌላው ለመለየት ቀላል)';
$ec_lang['lpn_color_ramp_gray']='ከቀላል ወደ ጥቁር ግራጫ';
$ec_lang['lpn_settings_color_reverse']='የቀለም ቅደም ተከተል ግልብጥ';
$ec_lang['lpn_color_none']='ቀለም የለም';
$ec_lang['lpn_settings_color_key_position']='የቀለም ማብራሪያ ሳጥን ቦታ';
$ec_lang['lpn_settings_color_breaks']='የቀለም ክልል ወሰኖች';
$ec_lang['lpn_settings_color_equal_intervals']='እኩል ክፍተቶች';
$ec_lang['lpn_settings_color_equal_counts']='እኩል ብዛቶች';
$ec_lang['lpn_settings_color_no_values']='ገና የሚሠራበት ዋጋ የለም። መጀመሪያ መረቡን ይፍቱ።';
$ec_lang['lpn_confirm_restore_defaults']='ሁሉንም ቅንብሮች (የመለያ ቅድመ ቅጥያዎች፣ የመነሻ ዋጋዎች፣ የማስያ ቅንብሮች፣ የካርታ ገጽታ፣ የማብራሪያ ሳጥን ቦታ እና የሚታዩ ምልክቶች) ወደ መጀመሪያ ዋጋቸው ይመልሱ? መረብዎ አይለወጥም። ቅንብሮች የተከፈተውን ፕሮጀክት ስለሚመለከቱ፣ ሌሎች ፕሮጀክቶችዎ የራሳቸውን ይይዛሉ።';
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
$ec_lang['lpn_settings_wipe_btn']='እንደገና ጀምር';
$ec_lang['lpn_confirm_wipe']='እንደገና ይጀምሩ፣ ለዚህ ገጽ የተቀመጠውን ሁሉንም ነገር ይሰርዙ፦ እያንዳንዱን ፕሮጀክት፣ እያንዳንዱን የበስተጀርባ ምስል፣ ሁሉንም ቅንብሮች እና የመረጡትን መለኪያ ክፍሎች? ገጹ ልክ እንደ አዲስ ጎብኚ እንደሚያዩት በትክክል ዳግም ይጫናል። ይህ ሊቀለበስ አይችልም።';

// Share this calculation (ROADMAP Task 228). template_share_link and template_share_copied were
// RETIRED in Task 438 Wave 0: the duplicate control under the Printable Title is gone, the
// navbar's calc_copy_link is the only way to copy a link, and two labels for one behaviour would
// have invited 26 translators to invent a distinction the code does not have. This one survives
// because lib/Menus.lib.php still reads it for the manual-copy box.
$ec_lang['template_share_manual']='ይህን አገናኝ ቅዳ፦';

// Extended-period simulation: the clock, the run, and the control that steps through it
// (ROADMAP Task 248 and its 248.01 child). The seven settings keep EPANET's own names, because a
// reader who has used EPANET recognises them and a reader who has not is no worse off for a plain
// two-word phrase. Times are written the way EPANET writes them, so the tip has to say that a
// plain number means hours.
$ec_lang['lpn_time_menu']='ጊዜ';
// lpn_time_menu_tip was DELETED on 2026-09-08 (Tom: "Time menu tip: Delete."). It named the bottom
// pane's Time tab, that tab is gone, and it had been supplied to pageConfig and read by nothing
// since. Removed from all 27 language files and from the pageConfig supply in the same pass.
$ec_lang['lpn_time_duration']='ጠቅላላ የመሮጫ ጊዜ';
$ec_lang['lpn_time_hyd_step']='የሃይድሮሊክ ጊዜ ደረጃ';
$ec_lang['lpn_time_pattern_step']='የስርዓት ጊዜ ደረጃ';
$ec_lang['lpn_time_pattern_start']='የስርዓት መጀመሪያ ጊዜ';
$ec_lang['lpn_time_report_step']='የዘገባ ጊዜ ደረጃ';
$ec_lang['lpn_time_report_start']='የዘገባ መጀመሪያ ጊዜ';
$ec_lang['lpn_time_clock_start']='በመጀመሪያ ላይ ያለ የሰዓት ጊዜ';
$ec_lang['lpn_time_statistic']='ስታቲስቲክስ';
$ec_lang['lpn_time_stat_none']='የለም';
$ec_lang['lpn_time_stat_averaged']='አማካይ';
$ec_lang['lpn_time_stat_minimum']='ዝቅተኛ';
$ec_lang['lpn_time_stat_maximum']='ከፍተኛ';
$ec_lang['lpn_time_stat_range']='ክልል';
$ec_lang['lpn_time_clock_day']='ቀን {day}፣ {clock}';
$ec_lang['lpn_time_format_tip']='ጊዜን በሰዓትና ደቂቃ ይጻፉ፣ ለምሳሌ 2:30። ነጠላ ቁጥር የፈጀውን ሰዓት ብዛት ያመለክታል፤ ስለዚህ 8 ብቻ ማለት ስምንት ሰዓት የፈጀ ጊዜ ማለት ነው እንጂ የቀን ሰዓት አይደለም። ግማሽ ሰዓት 0:30 ተብሎ ይጻፋል።';
$ec_lang['lpn_time_running']='የተራዘመ ጊዜ ማስመሰያውን በማስኬድ ላይ።';
// lpn_time_no_engine says "connect to the internet", which is true only offline. For the other causes
// of a failed extended period run the same note ends in {reason}, one of the three sentences below.
$ec_lang['lpn_time_engine_fetch_failed']='የEPANET ፈታች ማውረድ አልተሳካም። እንደገና ለመሞከር ገጹን እንደገና ይጫኑ፤ ፋየርዎል፣ ፕሮክሲ ወይም የአሳሽ ማራዘሚያ እያገደው ሊሆን ይችላል።';
$ec_lang['lpn_time_engine_start_failed']='አሳሹ የEPANET ፈታችን ለመጀመር ፈቃደኛ አልሆነም። WebAssembly በደህንነት ቅንብር ወይም በማራዘሚያ ጠፍቶ ሊሆን ይችላል።';
$ec_lang['lpn_time_engine_run_failed']='የEPANET ስራ አልተሳካም። ይህ በዚህ ገጽ ውስጥ ያለ ጉድለት ነው፤ ለማሳወቅ {wrong} አገናኙን ይጠቀሙ።';
$ec_lang['lpn_time_slider']='ያለፈው የማስመሰያ ጊዜ';
$ec_lang['lpn_time_no_period']='ይህ ፕሮጀክት ምንም የተራዘመ ጊዜ ማስመሰያ አልተዘጋጀም፣ ስለዚህ የሚታየው አንድ ቅጽበት ብቻ ነው። የተራዘመ ጊዜ ማስመሰያ ለማስኬድ በቅንብሮች፣ ስሌት፣ ጊዜ ስር ጠቅላላ የመሮጫ ጊዜ ያዘጋጁ።';
$ec_lang['lpn_time_first']='ወደ መጀመሪያ ሂድ';
$ec_lang['lpn_time_prev']='ወደ ኋላ ተራመድ';
$ec_lang['lpn_time_play']='አጫውት';
$ec_lang['lpn_time_play_tip']='አኒሜሽን አጫውት';
$ec_lang['lpn_time_pause_tip']='አኒሜሽን አቁም';
$ec_lang['lpn_time_pause']='ላፍታ አቁም';
$ec_lang['lpn_time_next']='ወደ ፊት ተራመድ';
$ec_lang['lpn_time_last']='ወደ መጨረሻ ሂድ';
$ec_lang['lpn_time_tank']='ታንክ';
$ec_lang['lpn_time_level']='የውሃ መጠን ደረጃ';
$ec_lang['lpn_time_run']='አስላ';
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
$ec_lang['lpn_time_run_done']='ስራው ተጠናቅቋል። የሪፖርት ጊዜያት፦ {frames}። የፈጀ ጊዜ፦ {secs} ሰከንድ።';
$ec_lang['lpn_time_runbox_hide']='ይህን ሳጥን እንደገና አታሳይ';
$ec_lang['lpn_settings_runbox']='የሩጫ ሂደት ሳጥን አሳይ';
$ec_lang['lpn_settings_runbox_tip']='የአንድ ስራ እድገትና ውጤት የሚዘግብ ሳጥን። ሲጠፋ፣ የተጠናቀቀ ስራ በምትኩ ተመሳሳዩን መረጃ ለጥቂት ሰከንዶች በአቋም መስመር ላይ ያሳያል። ይህ ለዚህ አሳሽ እንጂ ለፕሮጀክቱ ቅንብር አይደለም።';
$ec_lang['lpn_time_run_failed']='ስራው አልተጠናቀቀም፣ ስለዚህ ለኋለኞቹ ጊዜያት ውጤት የለም።';
$ec_lang['lpn_time_run_report']='ፈታች (ሩጫ)፦ ሪፖርት';
$ec_lang['lpn_time_run_report_copied']='ተቀድቷል';
$ec_lang['lpn_time_run_report_tip']='የመጨረሻው ሩጫ የጽሑፍ ሪፖርት፦ የመረቡ ቆጠራዎች፣ የትንተና አማራጮቹ፣ ተሰባስቦ እንደሆነ፣ የእያንዳንዱ ደረጃ አቋም፣ እና ማንኛውም ማስጠንቀቂያ። ርዕሱ ጥቅም ላይ የዋለውን ፈታች ይገልጻል፣ ሁለቱም ፈታቾች የEPANET ሪፖርትን አቀማመጥና አገላለጽ ይጠቀማሉ።';

$ec_lang['lpn_time_speed']='ፍጥነት';
$ec_lang['lpn_time_speed_tip']='የመልሶ ማጫወት ፍጥነት';

// ---- The Settings box (ROADMAP Task 441) ----------------------------------------------------
// One box for everything that belongs to the whole project: Labels, Settings, Time and Coloring,
// with an index down the left and a search across the top. The section titles are not new keys --
// each borrows the name it already had (lpn_tool_labels, lpn_tool_settings, lpn_time_menu,
// lpn_settings_colors), so the box cannot drift from the doors that open it.
$ec_lang['lpn_settings_search']='ቅንብሮችን ፈልግ';
// **AND-OF-WORDS, STATED AS SUCH** (Tom, 2026-09-23 (g): "can Settings filter work as an AND word
// search? I think it currently works as an entire string search."). It did -- filterSetboxContainer()
// tested the whole typed string as one substring. It now splits on whitespace and requires every
// word somewhere in a row's own searchable text (setboxUnitText()'s name+tip+aria-label+placeholder
// join), so "zoom label" finds a row without either word next to the other. His own sentence is the
// tip, verbatim.
$ec_lang['lpn_settings_search_tip']='ሁሉንም የሚጠቅሱ ቅንብሮችን ለማየት አንድ ወይም ብዙ ቃላት ያስገቡ።';
$ec_lang['lpn_settings_no_match']='ያንን ቃል የሚጠቅስ ቅንብር የለም።';
// The grab strip between the two panes (ROADMAP Task 576). An aria-label, so it is a NAME rather
// than an instruction: what the control adjusts, not how to operate it.
$ec_lang['lpn_setbox_divider']='የቅንብሮች ክፍል ዝርዝር ስፋት';
$ec_lang['lpn_rpane_empty']='እስካሁን እዚህ ምንም አልተያያዘም። ለጠቅላላው ፕሮጀክት የሚገባ ነገር ሁሉ በቅንብሮች ውስጥ ነው።';
$ec_lang['lpn_time_settings_open']='የጊዜ ቅንብሮች';

// ---- The Settings box's four categories (ROADMAP Task 441, restructured) ---------------------
// Tom, 2026-08-18, using the box for the first time: the four sections it opened with were the
// four panels it had absorbed, which is a history rather than a structure. These are his own
// groupings. THERE IS NO SECTION CALLED "SETTINGS": the box is Settings, so nothing inside it
// repeats the word.
// "Symbology" is the standard word -- QGIS, ArcGIS and Bentley all use it -- and covers both the
// colour a value is drawn in and the label printed beside it.
// "Hydraulics" is EPANET's own name for the friction-method/accuracy/engine group, which also
// leaves room for its siblings (Quality, Reactions) as they arrive.
$ec_lang['lpn_settings_sec_symbology']='እይታ';
$ec_lang['lpn_settings_sec_assets']='አካሎች';
$ec_lang['lpn_settings_sec_calculation']='ስሌት';
// ROADMAP Task 247. A customer label's CONTENT is the node rows above it (Tom: "Customer labels
// would follow Node styles"), so this section has one control and no checkboxes: how close the
// view has to be before a service is worth lettering.
$ec_lang['lpn_settings_sym_customer']='ደንበኛ';
$ec_lang['lpn_labels_customer_note']='የደንበኛ ምልክት እዚህ የተመረጡትን ዋጋዎች ያሳያል። በካርታው ላይ እንዳሉት ሌሎች ምልክቶች ሁሉ በተመሳሳይ የጽሑፍ መጠን ይሳላል።';
// **THE ROW NAME IS lpn_settings_label_max_width NOW, NOT A KEY OF ITS OWN** (Tom, 2026-09-23:
// "Make the Customer labels and All labels zoom limits settings interfaces identical... Both to
// say 'Show labels when zoomed to this map width or less'"). KEY DELETED: lpn_labels_customer_width
// -- nothing renders it and nothing checks it; it was untranslated in every other language, so
// deleting it costs no translation. The tip stays its own key, since its WORDS differ from the
// all-labels tip (this row's own gate, plus the (e) qualifier that the all-labels limit wins).
$ec_lang['lpn_labels_customer_width_tip']='የደንበኛ ምልክቶች የሚሳሉት የካርታው እይታ ይህን ያህል ሰፊ ወይም ከዚያ ጠባብ ሲሆን ብቻ ነው። በእያንዳንዱ ማጉላት ለመሳል ሳጥኑን ባዶ ይተዉት። በማንኛውም ማጉላት የደንበኛ ምልክት ፈጽሞ ላለመሳል 0 ያስገቡ። ለሁሉም ምልክቶች ከተመሳሳይ ቅንብር ከበለጠ ምንም ውጤት የለውም።';
// ROADMAP Task 247. The capture button beside the width above (Tom, 2026-09-19: "Widest view: Add a
// 'Use current view' button like the other one we restored in a different branch."). The SAME key
// name and the same words as that control, deliberately: it is one idea and a reader who has met it
// once must not have to learn a second wording for it.
$ec_lang['lpn_settings_label_use_view']='አሁን ያለውን እይታ ተጠቀም';
$ec_lang['lpn_settings_page']='ገጽ';
$ec_lang['lpn_saved_project']='ከፕሮጀክቱ ጋር ተቀምጧል';
$ec_lang['lpn_saved_browser']='በዚህ አሳሽ ውስጥ ተቀምጧል';
$ec_lang['lpn_saved_session']='አልተቀመጠም';
$ec_lang['lpn_settings_hydraulics']='ሃይድሮሊክስ';
$ec_lang['lpn_settings_quality']='የውሃ ጥራት';
$ec_lang['lpn_settings_quality_track']='የጥራት መለኪያ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_quality_track_tip']='ሩጫው በቧንቧዎቹ ውስጥ ምን መከታተል እንዳለበት ይምረጡ፦ ውሃው በስርዓቱ ውስጥ ምን ያህል ጊዜ እንደቆየ፣ ከየት እንደመጣ፣ ወይም ሲጓዝ ግብረመልስ የሚያደርግ ኬሚካል። ቅንጅቶች የሚያስፈልገው ኬሚካሉ ብቻ ነው።';
$ec_lang['lpn_settings_quality_source']='የፍለጋ ነጥብ';
$ec_lang['lpn_settings_quality_source_tip']='ውሃው የሚፈለግበት ነጥብ። ከዚያ በኋላ እያንዳንዱ ሌላ ነጥብ ውሃው ከዚያ ነጥብ የመጣበትን ድርሻ ያሳያል።';
$ec_lang['lpn_quality_none']='ምንም';
$ec_lang['lpn_quality_trace']='የምንጭ ፍለጋ';
$ec_lang['lpn_quality_chemical']='ግብረመልስ የሚያደርግ ኬሚካል';
$ec_lang['lpn_quality_needs_run']='የውሃ ጥራት ውሃው ሲጓዝ በቧንቧዎቹ ውስጥ ይጓጓዛል፣ ስለዚህ የተራዘመ ጊዜ ማስመሰያ ያስፈልገዋል፦ የEPANET ፈታችና ጠቅላላ የመሮጫ ጊዜ። በጊዜ ስር ጠቅላላ የመሮጫ ጊዜ ያዘጋጁ፣ ከዚያም አስላ የሚለውን ይጫኑ።';
// **THE CHEMICAL / REACTION MODE** (ROADMAP Task 566, dev/water-quality.md). EPANET's own words
// throughout: bulk and wall reaction coefficient, initial quality, concentration. The unit of a
// concentration is TEXT the document states beside the chemical name and is never converted, which
// is why there is no unit family and no unit key here.
// R-323: "Our interface is very clear that these don't matter to the calculations. But
// explanation aside, our interface is arguably less friendly than EPANET because they have a
// dropdown for Mass Units ... and they don't 'require' the chemical name." Split into a name (this
// key) and a Mass units dropdown (lpn_quality_mass_units) below, matching EPANET's own Parameter
// and Mass Units fields; the name is optional, exactly as EPANET's own is.
$ec_lang['lpn_quality_chemical_name']='ኬሚካልና መለኪያ አሃዶች';
$ec_lang['lpn_quality_chemical_name_tip']='የሚከታተለው ኬሚካል፣ ለምሳሌ ክሎሪን። የEPANET ነባሪ ስያሜ Chemical ለመጠቀም ባዶ ይተዉት። በሪፖርቶች ላይ ይታያል፣ በስሌቶቹ ውስጥ ግን ጥቅም ላይ አይውልም።';
$ec_lang['lpn_quality_mass_units']='የጅምላ መለኪያ ክፍል';
$ec_lang['lpn_quality_mass_units_tip']='ከሁለቱ የEPANET ምርጫዎች የጥራት ግቤት የመለኪያ ክፍሎች ክፍል።';
$ec_lang['lpn_quality_unit_ug']='µg/L';
// R-322: "Quality tolerance: I don't see this in our interface. Is it missing?" "Relative
// diffusivity: I don't see this in our interface. Is it missing?" Both were carried in the file
// and handed to the engine with no box to read or change them from; EPANET's own names and its own
// defaults (0.01 and 1.0), shown only for a chemical, which is all either one means anything to.
$ec_lang['lpn_quality_tolerance']='የጥራት መቻቻል';
$ec_lang['lpn_quality_tolerance_tip']='EPANET ሁለት የተጎራበቱ የውሃ ክፍሎችን እንደ አንድ የሚቆጥርበት በታች ያለው የክምችት ልዩነት። ባዶ የEPANET ነባሪ 0.01ን ይጠቀማል።';
// R-323: "We could put it in Properties, Find, and Tables as '{chemical} concentration', and that
// would be very cool." One template, read by qualityLabel() everywhere a concentration is named.
$ec_lang['lpn_quality_named_concentration']='{chemical} ክምችት';
// R-349, the link half of R-323: linkQualityLabel()'s named-chemical case. A whole template
// ("Average" is never glued to lpn_quality_named_concentration's own string at render time).
$ec_lang['lpn_quality_named_avg_concentration']='አማካይ {chemical} ክምችት';
$ec_lang['lpn_quality_initial']='የመነሻ ጥራት';
// Edited by TGH 2026-09-07
$ec_lang['lpn_quality_initial_tip']='ስራው ሲጀምር በዚህ ነጥብ ላይ ያለው የኬሚካል መጠን። ማጠራቀሚያ ይህን ዋጋ ለጠቅላላው ስራ ይይዛል፣ ከማከሚያ ጣቢያ የሚወጣ ቀሪ ብዙውን ጊዜ የሚገለጸው በዚህ መንገድ ነው። ባዶ ማለት 0 ማለት ነው።';
$ec_lang['lpn_result_concentration']='ክምችት';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_concentration_tip']='ከመጓጓዝና ከግብረመልስ በኋላ በዚህ ነጥብ ላይ የቀረው የኬሚካል መጠን። መለኪያ ክፍሎቹ በቅንብሮች፣ ስሌት፣ የውሃ ጥራት ስር ከኬሚካሉ ስም ጋር የገቡት ናቸው።';
// **THE BOOSTER DOSE AND THE TANK MIXING MODEL** (ROADMAP Task 579), EPANET's `[SOURCES]` and
// `[MIXING]`. EPANET's own words throughout, and its own four source types and four mixing models,
// because an engineer choosing between them is choosing between real pieces of equipment and real
// tank behaviour. A source strength has no unit family for the same reason an initial quality has
// none: it is written in the units named beside the chemical, and nobody converts it.
$ec_lang['lpn_source_type']='የምንጭ ዓይነት';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_type_tip']='ይህ መገናኛ በውስጡ በሚያልፈው ውሃ ላይ የሚተገብረው የመጠን ዓይነት። ክምችት ወደ መረቡ እዚህ የሚገባውን ውሃ በምንጭ ጥራት ዋጋ የደረሰ አድርጎ ይይዘዋል። የክብደት ጨማሪ ፍሰቱ ምንም ይሁን በየደቂቃው የኬሚካል ክብደት ይጨምራል። የስምሪት ነጥብ ጨማሪ ከዚህ መገናኛ የሚወጣውን ክምችት እስከ ምንጭ ጥራት ዋጋ ድረስ ብቻ ከፍ ያደርጋል። በፍሰት-ልክ ጨማሪ በውሃው ውስጥ ካለው ነገር ጋር የምንጭ ጥራት ዋጋን ይጨምራል።';
// R-350: "Source type should default to none... it's ignored if Source Quality is blank." The
// disabled state's own word, shown only while the box beside it carries no quality.
$ec_lang['lpn_source_type_none']='የለም';
$ec_lang['lpn_source_type_concen']='ክምችት';
$ec_lang['lpn_source_type_mass']='የክብደት ጨማሪ';
$ec_lang['lpn_source_type_setpoint']='የስምሪት ነጥብ ጨማሪ';
$ec_lang['lpn_source_type_flowpaced']='በፍሰት-ልክ ጨማሪ';
$ec_lang['lpn_source_quality']='የምንጭ ጥራት';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_quality_tip']='የመጠኑ ጥንካሬ። ከክብደት ማጠናከሪያ (mass booster) በስተቀር ለሁሉም ዓይነት ይህ ክምችት ነው፣ በቅንብሮች፣ ስሌት፣ የውሃ ጥራት ስር ከኬሚካሉ አጠገብ በተሰየሙ መለኪያ ክፍሎች፤ ለክብደት ማጠናከሪያ ግን በደቂቃ የክብደት ፍሰት ነው። ባዶ ማለት የኬሚካል ምንጭ የለም ማለት ነው፣ በተግባር ከ0 ጋር እኩል።';
$ec_lang['lpn_source_pattern']='የምንጭ ስርዓት';
$ec_lang['lpn_source_pattern_tip']='ቋሚ ላልሆነ መጋቢ፣ በሩጫው ውስጥ መጠኑን የሚያመዛዝን የጊዜ ስርዓት። ምንም ስርዓት ማለት መጠኑ በእያንዳንዱ ደረጃ ተመሳሳይ ነው ማለት ነው።';
$ec_lang['lpn_mixing_model']='የመቀላቀል ሞዴል';
$ec_lang['lpn_mixing_model_tip']='በዚህ ታንክ ውስጥ ያለው ውሃ ከሚገባው ውሃ ጋር እንዴት እንደሚቀላቀል የሚገልጽ ሞዴል። ሙሉ ቅልቅል ሁሉንም ገቢ ውሃ ወዲያውኑ ከመላው የታንክ መጠን ጋር ያቀላቅላል። ባለሁለት ክፍል ቅልቅል መጀመሪያ የመግቢያ ዞኑን ይሞላል፣ የተረፈውንም ወደ ዋናው ዞን ያሳልፋል። FIFO ቀጥተኛ ፍሰት ውሃውን በደረሰበት ቅደም ተከተል ያስወጣል። LIFO ቀጥተኛ ፍሰት ይደራርበዋል፣ ስለዚህ የመጨረሻው የገባ ውሃ የመጀመሪያው ይወጣል። ምርጫው የውሃ እድሜንና ቀሪን ይነካል እንጂ ግፊትን ወይም ፍሰትን አይደለም።';
$ec_lang['lpn_mixing_mixed']='ሙሉ ቅልቅል';
$ec_lang['lpn_mixing_2comp']='ባለ-ሁለት-ክፍል ቅልቅል';
$ec_lang['lpn_mixing_fifo']='FIFO ቀጥተኛ ፍሰት';
$ec_lang['lpn_mixing_lifo']='LIFO ቀጥተኛ ፍሰት';
$ec_lang['lpn_mixing_fraction']='የመቀላቀል ክፍልፋይ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mixing_fraction_tip']='የመግቢያው ዞን ከታንኩ መጠን የሚይዘው ድርሻ፣ ከ0 እስከ 1 መካከል። ይህንን የሚጠቀመው ባለ-ሁለት-ክፍል ቅልቅል ብቻ ነው። ባዶ ይተውት እና ጠቅላላው ታንክ የመግቢያ ዞን ይሆናል፣ ይህም EPANET የሚገምተው ነው።';
$ec_lang['lpn_reaction_bulk']='የጅምላ ግብረመልስ ቅንጅት';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_bulk_tip']='በውሃው አካል ውስጥ ያለ ግብረመልስ (የEPANET እገዛን ይመልከቱ)፣ የራሱ ቅንጅት ለሌለው እያንዳንዱ ቧንቧና ታንክ ጥቅም ላይ ይውላል። አሉታዊ ቁጥር ኬሚካሉን ያበስብሳል፣ አዎንታዊ ደግሞ ይጨምረዋል። ባዶ ማለት የጅምላ ግብረመልስ የለም ማለት ነው።';
$ec_lang['lpn_reaction_wall']='የግድግዳ ግብረመልስ ቅንጅት';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_wall_tip']='በቧንቧው ግድግዳ ላይ ያለ ግብረመልስ፣ የራሱ ለሌለው እያንዳንዱ ቧንቧ ጥቅም ላይ ይውላል። አሉታዊ ቁጥር ኬሚካሉን ያበስብሳል። የገባ የEPANET ፋይል ሌላ ደረጃ ካልገለጸ በስተቀር ግብረመልሱ የመጀመሪያ ደረጃ ነው፣ ስለዚህ ቅንጅቱ በፕሮጀክቱ የርዝመት አሃድ የተጻፈ በቀን ርዝመት ነው። ባዶ ሳጥን ምንም የግድግዳ ግብረመልስ የለም ማለት ነው።';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_pipe_tip']='ይህ ቧንቧ ብቻውን። ባዶ ይተውት እና ቧንቧው በቅንብሮች፣ የውሃ ጥራት ስር ለጠቅላላው መረብ የተዘጋጀውን ቅንጅት ይጠቀማል።';
// The tank's own coefficient. EPANET's Tank properties call it exactly this, and the popup it
// stands in is a tank's, so the word "tank" would only be said twice.
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_tank_tip']='በዚህ ታንክ ውስጥ በተያዘ ውሃ ውስጥ ያለ ግብረመልስ፣ በ1/ቀን ተመን። አሉታዊ ቁጥር ኬሚካሉን ያበስብሳል፣ አዎንታዊ ደግሞ ይጨምረዋል። ውሃ በታንክ ውስጥ በማንኛውም ቧንቧ ውስጥ ከሚቆይበት እጅግ ረዘም ብሎ ይቆያል፣ ስለዚህ ቀሪ ብዙ ጊዜ የሚጠፋው እዚህ ነው። ባዶ ማለት በቅንብሮች፣ ስሌት፣ የውሃ ጥራት ስር ለመላው መረብ የተዘጋጀውን የጅምላ ግብረመልስ ቅንጅት ተጠቀም ማለት ነው።';
// Three column headings, in tables whose tab already says what the parts are. Column width is king,
// so each drops the word "coefficient" that the popup label carries in full.
$ec_lang['lpn_reaction_bulk_short']='የጅምላ ግብረመልስ';
$ec_lang['lpn_reaction_wall_short']='የግድግዳ ግብረመልስ';
$ec_lang['lpn_reaction_tank_short']='ግብረመልስ';
// The two unit words the coefficient labels are built from. Translatable, because the abbreviation
// for a day is not the same word everywhere.
$ec_lang['lpn_reaction_per_day']='1/ቀን';
$ec_lang['lpn_reaction_day']='ቀን';
// **THE FIVE A FILE COULD STATE AND NOTHING COULD SHOW** (Task 593). Net2 and Net3 both state all
// five; they parsed, round-tripped and reached the engine all along, and only the reader was
// missing. **Each tip says what the number DOES to the coefficients rather than restating the
// label**, because every one of these changes what a coefficient MEANS rather than scaling it --
// which is the whole reason the roadmap called a bare row worse than no row.
$ec_lang['lpn_reaction_order_bulk']='የጅምላ ግብረመልስ ደረጃ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_order_bulk_tip']='ክምችቱ በውሃው አካል ውስጥ ላለ ግብረመልስ የሚነሳበት ኤክስፖነንት። ማንኛውም እውነተኛ ቁጥር ተፈቅዷል። ነባሪው ዋጋ 1 ሲሆን ለአብዛኞቹ የክሎሪን መበስበስ ሞዴሎች ይጠቅማል። 0 ደረጃው ምን ያህል ኬሚካል እንዳለ ላይ ጥገኛ እንዳይሆን ያደርገዋል።';
$ec_lang['lpn_reaction_order_tank']='የታንክ ግብረመልስ ደረጃ';
// **TANK REACTION ORDER EXISTS, AND THE TIP NOW SAYS WHERE** (Tom, 2026-09-07:
// "I am not finding that there is such a thing as tank reaction order. Please investigate."). It is
// EPANET's own `ORDER TANK` line in `[REACTIONS]`, and `EN_TANKORDER` in the toolkit; what it is
// missing is a box in EPANET's own interface, which is why looking for it there finds nothing. The
// tip carried a byte-identical copy of the BULK order tip until 2026-09-08, so it also never said
// what makes a tank order a separate number from a bulk one.
//
// The EPANET mention earns its place under the 2026-09-06 rule: a reader standing on this row who
// went looking for it in EPANET and did not find it is experiencing exactly that right now.
$ec_lang['lpn_reaction_order_tank_tip']='በታንክ ውስጥ በተያዘ ውሃ ውስጥ ላለ ግብረመልስ ክምችቱ የሚነሳበት ገላጭ፣ ከጅምላ ግብረመልስ ደረጃ የተለየ ስለሆነ ታንክ ከቧንቧዎች በተለየ ደረጃ ምላሽ ሊሰጥ ይችላል። ማንኛውም እውነተኛ ቁጥር ይፈቀዳል፣ ነባሪውም 1 ነው። EPANET በፋይል ውስጥ ORDER TANK ብሎ ይገልጸዋል፣ በEPANET በይነገጽ ውስጥ ግን ለእሱ ምንም ግቤት የለም።';
$ec_lang['lpn_reaction_order_wall']='የግድግዳ ግብረመልስ ደረጃ';
// Edited by TGH 2026-09-07
// R-324: "Our Wall reaction order tip is wrong. We need to say '1 means that the wall reaction is
// dependent on the concentration in the bulk flow. 0 means it is not.'" His exact words.
$ec_lang['lpn_reaction_order_wall_tip']='1 ማለት የግድግዳ ግብረመልስ በተሰጠው(ው) ቅንጅት(ቶች) መሠረት ይከሰታል ማለት ነው። 0 ማለት አይከሰትም ማለት ነው። ይህ የመክፈቻ እና የመዝጊያ ማብሪያ ነው። ነባሪ ዋጋው 1 ነው።';
$ec_lang['lpn_reaction_order_zero']='0፣ ዜሮ ደረጃ';
$ec_lang['lpn_reaction_order_first']='1፣ የመጀመሪያ ደረጃ';
// **EPANET'S OWN HELP SAYS "Limiting Concentration"** (Tom, 2026-09-08, having checked it:
// *"Purge 'potential' from this subject."*). Three translators independently rendered the old
// English as a concentration, against the words in front of them, which is what sent him to the
// help. `Limiting Potential` is still the KEYWORD in an EPANET file's [REACTIONS] section and is
// still written and read verbatim there; this is the label a person reads.
$ec_lang['lpn_reaction_limiting']='ገዳቢ ትኩረት';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_limiting_tip']='ኬሚካሉ ወደ ምንም ከመበስበስ ወይም ያለገደብ ከማደግ ይልቅ የሚንቀሳቀስበት ክምችት። ውሃው ወደዚያ ሲቃረብ ግብረመልሱ ይቀንሳል፣ በዚያም ላይ ይቆማል። ተመሳሳይ አሃዶችን ይጠቀሙ። ባዶ ከሆነ ገደብ የለም።';
$ec_lang['lpn_reaction_rough_corr']='የሻካሪነት ትስስር';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_rough_corr_tip']='የግድግዳ ግብረመልስ ቅንጅትን ከእያንዳንዱ ቧንቧ ሻካሪነት ጋር የሚያዛምድ ሁኔታ፣ ስለዚህ ይበልጥ ሻካራ ቧንቧ ፈጥኖ ምላሽ ይሰጣል። ሲዘጋጅ፣ ለእያንዳንዱ ቧንቧ ከሻካሪነቱ የግድግዳ ቅንጅት ይሰላል፣ ከላይ ያለው ነጠላ የግድግዳ ቅንጅትም ጥቅም ላይ አይውልም። ባዶ ከሆነ ጥቅም ላይ አይውልም።';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_note']='ይህ ገጽ የራሱ ግብረመልስ ቅንጅት አያቀርብም። ለእሱ መደበኛ ምርመራ የለም፣ ለተመሳሳይ ዓይነት ውሃ የታተሙ የመስክ ዋጋዎችም እስከ አስር እጥፍ ይለያያሉ፣ ስለዚህ እዚህ የሚቀርብ ቁጥር እንደ ምክር ይነበባል። እርስዎ የለኩትን ወይም መጥቀስ የሚችሉትን ያስገቡ፣ ወይም ግብረመልስ ለሌለው ኬሚካል ሳጥኖቹን ባዶ ይተውዋቸው።';
// **PUMP ENERGY AND COST** (ROADMAP Task 566, dev/pump-energy.md). EPANET's own words: efficiency,
// price, demand charge, energy pattern. The one section of this page whose answer is money, so the
// wording has to be careful in two places: there is no default price and the note says why, and the
// currency is a LABEL the user types, never a unit this page converts.
$ec_lang['lpn_settings_energy']='ኃይል';
// The Reports fly-out (Tom, 2026-09-04). The parent says "report" once, so no row under it has to;
// the BOX titles still name the objects themselves, which is why lpn_energy_title and
// lpn_time_run_report keep the word and lpn_energy_menu and lpn_reports_epanet do not.
$ec_lang['lpn_reports_menu']='ዘገባዎች';
// Edited by TGH 2026-09-07
// Row label only (the box title is lpn_time_run_report). Tom, 2026-10-07: no row carries '(EPANET)';
// the tips say where a report comes from. Run is EPANET's verbatim report.
$ec_lang['lpn_reports_epanet']='ፈታች (ሩጫ)';
$ec_lang['lpn_energy_title']='ፓምፕ፦ የኃይል ዘገባ';
$ec_lang['lpn_energy_menu']='የፓምፕ ኃይል';
$ec_lang['lpn_energy_efficiency']='የፓምፕ ብቃት (በመቶኛ)';
$ec_lang['lpn_energy_efficiency_tip']='የራሱ የብቃት ኩርባ ለሌለው እያንዳንዱ ፓምፕ ጥቅም ላይ የሚውለው ከሽቦ-እስከ-ውሃ ብቃት። ምንም ካልተገለጸ EPANET 75 በመቶ ይጠቀማል።';
$ec_lang['lpn_energy_price']='የኃይል ዋጋ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_tip']='የአንድ ኪሎዋት ሰዓት ወጪ። የግለሰብ ዋጋ ለሌለው እያንዳንዱ ፓምፕ ይተገበራል። ባዶ ማለት 0 ማለት ነው።';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_pump_price_tip']='በዚህ ፓምፕ የአንድ ኪሎዋት ሰዓት ወጪ። ባዶ ማለት በቅንብሮች፣ ኃይል ስር ለመላው መረብ የተዘጋጀውን ዋጋ ተጠቀም ማለት ነው።';
$ec_lang['lpn_energy_price_pattern']='የዋጋ ስርዓት';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_pattern_tip']='በእያንዳንዱ የስርዓት ደረጃ ዋጋውን የሚያባዛ ስርዓት፣ ይህም ዝቅተኛ-ፍላጎት ተመን የሚገለጽበት መንገድ ነው። ለጠቅላላው ሩጫ አንድ ዋጋ ብቻ ለማግኘት ባዶ ይተውት።';
$ec_lang['lpn_energy_demand_charge']='የከፍተኛ ፍላጎት ክፍያ';
$ec_lang['lpn_energy_demand_charge_tip']='በkW፣ በፓምፖቹ ለሚፈለገው ከፍተኛ ጭነት';
$ec_lang['lpn_energy_currency']='ምንዛሬ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_currency_tip']='ከእያንዳንዱ የወጪ ዋጋ አጠገብ የሚታተም ጽሑፍ። ምልክት ብቻ ነው፤ በሙሉ አንድ ምንዛሬ ይጠቀሙ።';
$ec_lang['lpn_energy_kwh']='kWh';
$ec_lang['lpn_energy_kw']='kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_note']='ይህ ገጽ የራሱ ዋጋ አያቀርብም። ኃይል ምን ያህል እንደሚያስወጣ በአገልግሎት ሰጪው፣ በአገሩ፣ በሰዓቱና በዓመቱ ይወሰናል፣ ስለዚህ እዚህ የሚቀርብ ቁጥር እንደ ምክር ይነበባል። ከራስዎ ተመን ዋጋውን ያስገቡ።';
$ec_lang['lpn_energy_needs_run']='የፓምፕ ኃይል በሩጫው ውስጥ የተካተተ ኃይል ነው፣ ስለዚህ የተራዘመ ጊዜ ማስመሰያ ያስፈልገዋል፦ የEPANET ፈታችና ጠቅላላ የመሮጫ ጊዜ። በቅንብሮች፣ ስሌት፣ ጊዜ ስር ጠቅላላ የመሮጫ ጊዜ ያዘጋጁ፣ አስላ የሚለውን ይጫኑ፣ ከዚያም ውሃ፣ ዘገባዎች፣ የፓምፕ ኃይል የሚለውን ይክፈቱ።';
$ec_lang['lpn_energy_no_pumps']='ይህ መረብ ምንም ፓምፕ የለውም፣ ስለዚህ ኃይል የሚስብ ምንም ነገር የለም።';

// ---- The scenario comparison (the planning engineer's wish-list row 2) ------------------------
// One row per scenario, solved from a copy. The two column headings this borrows rather than
// re-keying are lpn_scenario_label and lpn_scenario_overrides, which already name the same two
// things in the scenario menu.
$ec_lang['lpn_scncmp_title']='ንጽጽር፦ ሁኔታዎች';
$ec_lang['lpn_scncmp_menu_tip']='የሁኔታዎች ሠንጠረዥ ከእያንዳንዱ የራስ ዋጋዎች ብዛት፣ ዝቅተኛ ግፊትና ከፍተኛ ፍጥነት ጋር፣ እንዲሁም ወደ ስፕሬድሺት ሊቀዳ የሚችል በአካል የውጤቶች ሠንጠረዥ';
$ec_lang['lpn_scncmp_running']='እያንዳንዱን ሁኔታ በመፍታት ላይ…';
$ec_lang['lpn_scncmp_empty']='እስካሁን ምንም አልተሳለም፣ ስለዚህ የሚፈታ ምንም ነገር የለም።';
$ec_lang['lpn_scncmp_col_maxvelocity']='ከፍተኛ ፍጥነት';
$ec_lang['lpn_scncmp_same']='በሁሉም ሁኔታዎች ተመሳሳይ';
$ec_lang['lpn_scncmp_period_note']='ሁኔታ ጠቅላላ የመሮጫ ጊዜ ባለው ቦታ፣ ዝቅተኛ ግፊቱና ከፍተኛ ፍጥነቱ በሚታየው ጊዜ የመላው መረብ ጽንፎች ናቸው።';
$ec_lang['lpn_scncmp_current']='(አሁን የተከፈተ)';
$ec_lang['lpn_scncmp_note']='እያንዳንዱ ሁኔታ ከስዕሉ ቅጂ ተነስቶ ይፈታል። እዚህ ምንም ነገር ፕሮጀክቱን አይለውጥም፣ እየሰሩበት ያለው ሁኔታም እንደነበረ ይቀራል።';
$ec_lang['lpn_energy_over']='ለ{time} የተራዘመ ጊዜ ማስመሰያ';
$ec_lang['lpn_energy_col_pump']='ፓምፕ';
$ec_lang['lpn_energy_col_running']='% ከሩጫ';
$ec_lang['lpn_energy_col_effic']='ብቃት';
$ec_lang['lpn_energy_col_avg_kw']='አማካይ kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_col_avg_kw_tip']='ይህ ፓምፕ በርቶ በነበረበት ጊዜ ጥቅም ላይ የዋለ አማካይ ኃይል። በቁም ጊዜያት ላይ አማካይ አይደረግም፣ ስለዚህ በተራዘመ ጊዜ ማስመሰያው አብዛኛውን ጊዜ ቁም የነበረ ፓምፕ በርቶ በነበረበት ጊዜ የተጠቀመውን ኃይል ብቻ ያሳያል።';
$ec_lang['lpn_energy_col_peak_kw']='ከፍተኛ kW';
$ec_lang['lpn_energy_col_cost']='ወጪ';
$ec_lang['lpn_energy_total_kwh']='የተጠቀመ ኃይል';
$ec_lang['lpn_energy_total_energy_cost']='የኃይል ወጪ';
$ec_lang['lpn_energy_peak_kw']='ከፍተኛ የኃይል አጠቃቀም';
$ec_lang['lpn_energy_total_demand_charge']='የከፍተኛ ፍላጎት ወጪ';
$ec_lang['lpn_energy_total_cost']='ጠቅላላ ወጪ';

// ---- The Status report (ROADMAP Task 716) and the Full report (ROADMAP Task 715) --------------
// EPANET's own Report menu, Status and Full: Status lists what changed over an extended period
// simulation, in time order; Full lists every node and every link at every reporting time step.
// Both read the run's own frames (js/lpn-time.js), so neither is a second computation.
// **THE ROW AND THE BOX TITLE BOTH SAY "Status changes"** (Tom, 2026-10-07), so menu and box agree.
$ec_lang['lpn_reports_status']='የአቋም ለውጦች';
$ec_lang['lpn_reports_status_tip']='ከመጨረሻው የተራዘመ ጊዜ ማስመሰያ የEPANET ጊዜ ደረጃዎች የተነበበ የአቋም ለውጦች በጊዜ ቅደም ተከተል ሠንጠረዥ፦ ፓምፖችና ቫልቮች ሲከፈቱ ወይም ሲዘጉ፣ ታንኮች ሲሞሉ፣ ሲወጡ፣ ሙሉ ሲሆኑ ወይም ሲደርቁ፣ እና ሙሉ በሙሉ ያልተጣጣሙ ደረጃዎች።';
$ec_lang['lpn_status_title']='አቋም ለውጦች';
$ec_lang['lpn_status_needs_run']='የአቋም ለውጦች ሪፖርቱ በተራዘመ ጊዜ ማስመሰያ ወቅት የተለወጠውን ይዘረዝራል። በቅንብሮች፣ ስሌት፣ ጊዜ ውስጥ ጠቅላላ የመሮጫ ጊዜ ያዘጋጁ፣ አስላ ይጫኑ፣ ከዚያም ውሃ፣ ሪፖርቶች፣ የአቋም ለውጦች ይክፈቱ።';
$ec_lang['lpn_status_empty']='በዚህ ሩጫ ውስጥ ምንም አቋም አልተቀየረም።';
$ec_lang['lpn_status_col_event']='ክስተት';
$ec_lang['lpn_status_opened']='{type} {id} አሁን ተከፍቷል';
$ec_lang['lpn_status_closed']='{type} {id} አሁን ተዘግቷል';
$ec_lang['lpn_status_filling']='{type} {id} አሁን እየሞላ ነው';
$ec_lang['lpn_status_emptying']='{type} {id} አሁን ባዶ እየሆነ ነው';
$ec_lang['lpn_status_full']='{type} {id} አሁን ሞልቷል';
$ec_lang['lpn_status_dry']='{type} {id} አሁን ባዶ ነው';
$ec_lang['lpn_status_no_converge']='በዚህ ደረጃ ላይ ያለው የሃይድሮሊክ መፍትሔ ሙሉ ለሙሉ አልተጣጣመም፤ የሚታዩት ቁጥሮች የመጨረሻው ድግግሞሹ ናቸው።';
$ec_lang['lpn_status_note']='ልክ እንደ ሠንጠረዦች ፓነልና ሙሉ ሪፖርት ከተመሳሳዩ የተራዘመ ጊዜ ሩጫ የተነበበ። የተዘረዘረው ለውጥ ብቻ ነው፣ እያንዳንዱ ደረጃ አይደለም።';

// Same rule as Status above: the row says "Full", the box says "Full report".
$ec_lang['lpn_reports_full']='ሙሉ';
$ec_lang['lpn_reports_full_tip']='የመጨረሻው ስራ በእያንዳንዱ የሪፖርት ጊዜ ደረጃ የሁሉም ነጥቦችና ግንኙነቶች ሠንጠረዥ';
$ec_lang['lpn_full_title']='ሙሉ ሪፖርት';
$ec_lang['lpn_full_needs_run']='ሙሉው ሪፖርት እያንዳንዱን ነጥብና እያንዳንዱን ግንኙነት በእያንዳንዱ የሪፖርት ጊዜ ደረጃ ይዘረዝራል። አስላ ይጫኑ፣ ከዚያ ውሃ፣ ዘገባዎች፣ ሙሉ ይክፈቱ።';
$ec_lang['lpn_full_note']='በእያንዳንዱ የሪፖርት ጊዜ ደረጃ ለእያንዳንዱ ነጥብ ወይም ግንኙነት አንድ ረድፍ፣ በሠንጠረዦች ፓነል ላይ በሚታዩ መለኪያ ክፍሎች። ነጥቡ ወይም ግንኙነቱ እንዲህ ያለ መጠን በሌለው ቦታ ህዋሱ ባዶ ነው። ማውረድ፣ መቅዳት ወይም ማተም እያንዳንዱን የጊዜ ደረጃ ይይዛል፤ ከታች ያለው ሠንጠረዥ አንድ በአንድ ያሳያል።';
$ec_lang['lpn_full_step_label']='የጊዜ ደረጃ';
$ec_lang['lpn_full_download_csv']='CSV አውርድ';
$ec_lang['lpn_full_print']='ሪፖርት አትም';
$ec_lang['lpn_full_col_time']='ጊዜ (hr)';
$ec_lang['lpn_full_col_type']='ዓይነት';
$ec_lang['lpn_heading_unit']='{label} ({unit})';
$ec_lang['lpn_result_concentration_short']='ክምችት';
$ec_lang['lpn_quality_named_concentration_short']='{chemical} ክምችት';
$ec_lang['lpn_full_row_count']='ረድፎች ({n})።';

// ---- The Calibration report (ROADMAP Task 601) -------------------------------------------------
// EPANET's Report > Calibration and its three tabbed pages, with EPANET's own column names (EPANET
// 2.2 manual, section 9.6). Mean error is EPANET's term for the mean ABSOLUTE difference. "Num obs"
// is EPANET's own column heading, kept short because results columns are narrow.
// lpn_calib_missing: keep in step with feat/profile-file's lpn_profile_file_missing (Task 604), the same sentence.
$ec_lang['lpn_reports_calib']='ካሊብሬሽን';
$ec_lang['lpn_reports_calib_tip']='ከካሊብሬሽን ፋይል የተገኘ የመስክ የመለኪያ መረጃን ከመጨረሻው ሩጫ ጋር ያወዳድራል፦ ስታቲስቲክስ፣ የዝምድና ሥዕል፣ እና የአማካይ ንጽጽሮች።';
$ec_lang['lpn_calib_title']='ካሊብሬሽን ዘገባ';
$ec_lang['lpn_calib_param']='መለኪያ';
$ec_lang['lpn_calib_param_tip']='የካሊብሬሽን ፋይሉ የሚለካው መጠን። ለእያንዳንዱ መለኪያ አንድ ፋይል ይያዛል።';
$ec_lang['lpn_calib_load']='የካሊብሬሽን ፋይል ጫን…';
$ec_lang['lpn_calib_load_tip']='በእያንዳንዱ መስመር የቦታ መለያ፣ ጊዜ እና የተለካ ዋጋ ያለው የጽሑፍ ፋይል። ጊዜው ከማስመሰያው መጀመሪያ ጀምሮ የሚለካ ነው፣ በአስርዮሽ ሰዓቶች ወይም በሰዓት:ደቂቃ። ሰሚኮሎን አስተያየት ይጀምራል። ጊዜና ዋጋ ብቻ ያለው መስመር ከላዩ ባለው ቦታ ነው።';
$ec_lang['lpn_calib_none']='ለዚህ መለኪያ ምንም የካሊብሬሽን ፋይል አልተጫነም።';
$ec_lang['lpn_calib_session']='የካሊብሬሽን ፋይል ለዚህ ክፍለ ጊዜ ብቻ ይያዛል። ከፕሮጀክቱ ጋር ወይም በዚህ መሣሪያ ላይ አይቀመጥም።';
$ec_lang['lpn_calib_file']='{file}፦ መለኪያዎች ({n}) በቦታዎች ({m})።';
$ec_lang['lpn_calib_units']='የፋይሉ ዋጋዎች በዚህ ፕሮጀክት አሃዶች ይነበባሉ፦ {unit}።';
$ec_lang['lpn_calib_missing']='በፋይሉ ውስጥ ተጠቅሰዋል ግን በዚህ መረብ ውስጥ የሉም፦ {ids}።';
$ec_lang['lpn_calib_missing_count']='ቦታቸው በዚህ መረብ ውስጥ ስለሌለ የተዘለሉ መለኪያዎች፦ {n}።';
$ec_lang['lpn_calib_bad_lines']='ሊነበቡ ያልቻሉና የተዘለሉ መስመሮች፦ {lines}';
$ec_lang['lpn_calib_outside']='ይህ ሩጫ ከዘገባቸው ጊዜዎች ውጪ ስለሆኑ የተዘለሉ መለኪያዎች፦ {n}።';
$ec_lang['lpn_calib_no_value']='በጊዜያቸው የተሰላ ዋጋ ስለሌላቸው የተዘለሉ መለኪያዎች፦ {n}።';
$ec_lang['lpn_calib_single']='ይህ ነጠላ-ጊዜ ሩጫ ነው፣ ስለዚህ ፋይሉ ምንም ጊዜ ቢሰጥ እያንዳንዱ መለኪያ ከአንዱ ውጤቱ ጋር ይነጻጸራል።';
$ec_lang['lpn_calib_needs_run']='ለማወዳደር ገና ምንም ውጤት የለም። መረቡ ከተሰላ በኋላ ዘገባው ይሞላል።';
$ec_lang['lpn_calib_no_pairs']='ምንም መለኪያ ሊነጻጸር አልቻለም፣ ስለዚህ የሚሳል ነገር የለም።';
$ec_lang['lpn_calib_tab_stats']='ስታቲስቲክስ';
$ec_lang['lpn_calib_tab_corr']='የዝምድና ሥዕል';
$ec_lang['lpn_calib_tab_means']='የአማካይ ንጽጽሮች';
$ec_lang['lpn_calib_col_location']='ቦታ';
$ec_lang['lpn_calib_col_n']='የመለኪያ ብዛት';
$ec_lang['lpn_calib_col_obs_mean']='የተለካ አማካይ';
$ec_lang['lpn_calib_col_sim_mean']='የተሰላ አማካይ';
$ec_lang['lpn_calib_col_mean_err']='አማካይ ስህተት';
$ec_lang['lpn_calib_col_mean_err_tip']='በእያንዳንዱ የተለካ ዋጋና በተመሳሳይ ጊዜ በተሰላው ዋጋ መካከል ያሉ ፍጹም ልዩነቶች አማካይ።';
$ec_lang['lpn_calib_col_rms_err']='RMS ስህተት';
$ec_lang['lpn_calib_col_rms_err_tip']='የካሬዎች አማካይ ሥር ስህተት፦ በተለካውና በተሰላው ዋጋዎች መካከል ያሉ ልዩነቶች ካሬዎች አማካይ ካሬ ሥር።';
$ec_lang['lpn_calib_network']='መረብ';
$ec_lang['lpn_calib_corr_means']='በአማካዮች መካከል ያለ ዝምድና፦ {r}';
$ec_lang['lpn_calib_corr_none']='በአማካዮች መካከል ያለ ዝምድና፦ አማካዮቻቸው የሚለያዩ ቢያንስ ሁለት ቦታዎች ያስፈልጉታል።';
$ec_lang['lpn_calib_axis_obs']='የተለካ፦ {q}';
$ec_lang['lpn_calib_axis_sim']='የተሰላ፦ {q}';
$ec_lang['lpn_calib_observed']='የተለካ';
$ec_lang['lpn_calib_computed']='የተሰላ';
$ec_lang['lpn_calib_point']='{id}፣ {time}፦ የተለካ {o}፣ የተሰላ {s}';
$ec_lang['lpn_calib_corr_note']='እያንዳንዱ ነጥብ አንድ መለኪያ ነው። ነጥቦቹ ወደ ሰያፍ መስመሩ በቀረቡ መጠን፣ የተሰሉት ዋጋዎች ከተለኩት ጋር የበለጠ ይስማማሉ።';
$ec_lang['lpn_calib_ts_point']='በ{id}፣ {time} የተለካ፦ {v}';
$ec_lang['lpn_calib_ts_note']='ቀለበቶቹ ከካሊብሬሽን ፋይሉ የተለኩ ዋጋዎች ናቸው።';
$ec_lang['lpn_energy_no_price']='ምንም የኃይል ዋጋ አልተገለጸም፣ ስለዚህ እዚህ ያለው እያንዳንዱ ወጪ ዜሮ ነው። በቅንብሮች፣ ኃይል ስር አንድ ያዘጋጁ።';
// The sibling of the line above, and the difference between them is the whole of Task 581: a file
// that states a price of zero is not a file that states no price, and the report must not say the
// second when the document says the first. All three EPA reference networks state zero.
$ec_lang['lpn_energy_price_zero']='ይህ መረብ የዜሮ ዋጋ ገልጿል፣ ስለዚህ እዚህ ያለው እያንዳንዱ ወጪ ዜሮ ነው። በቅንብሮች፣ ኃይል ስር ይቀይሩት።';
$ec_lang['lpn_energy_curve_note']='እነዚህ ፓምፖች ምንም ነጥብ የሌለውን የብቃት ኩርባ ይጠቅሳሉ፦ {ids}። ለጠቅላላው መረብ በተዘጋጀው ብቃት ሮጠዋል።';
// The Labels lists' two narrowest column headings, which are a column three characters wide each.
// The decimals column is headed by an EXAMPLE of what it does -- and the example is translatable
// because the DECIMAL SEPARATOR is a locale fact (Tom, 2026-08-18: "We could translate to '0,000'
// where needed"), not punctuation to copy. Write your own locale's separator; keep three decimals.
// "Drop" heads the priority column (Task 445): the number says the order values and labels are
// given up in, and the term of art, Priority, lives in the heading's own tip. It replaced an icon,
// so it must stay about as short as one -- a heading that needs a wider box is the wrong word.
$ec_lang['lpn_labels_col_decimals_example']='0.000';
$ec_lang['lpn_labels_col_drop']='ውድቀት';

// ---- Task 441 follow-up: the two symbology groups each carry a colour scheme -----------------
// A third sub-heading over the two controls that are about a node label and a link label alike.
// "Node and link" rather than "Both": it names the two things, which survives translation into a
// language with no single word for the pair.
$ec_lang['lpn_settings_sym_all']='ነጥብና ግንኙነት';
// THE RANGE ALLOCATION MODES, which decide where one colour stops and the next begins. Named for
// what they DO to the numbers, in the vocabulary QGIS, ArcGIS and every GIS textbook already use --
// a translator should reach for their own discipline's standard term rather than a literal
// rendering. Two carry the method's own proper name in brackets (Jenks is a person); keep it.
// "Pressure" is not an algorithm at all: it is a set of thresholds out of a design standard, and it
// is offered only while pressure is the quantity being coloured.
$ec_lang['lpn_color_mode_equal']='እኩል ክፍተት';
$ec_lang['lpn_color_mode_quantile']='ኳንታይል (እኩል ብዛት)';
$ec_lang['lpn_color_mode_jenks']='የተፈጥሮ ክፍፍል (ጄንክስ)';
$ec_lang['lpn_color_mode_stddev']='መደበኛ ልዩነት';
$ec_lang['lpn_color_mode_pretty']='ማራኪ (የተጠጋጋ)';
$ec_lang['lpn_color_mode_log']='ሎጋሪዝማዊ';
$ec_lang['lpn_color_mode_manual']='በእጅ';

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
$ec_lang['lpn_library_menu']='ቤተመዛግብት';
// The three section names. Each is the word EPANET's own input file uses for the section, because
// that is the word every water-network user and every tutorial already has -- see the note in
// dev/scripts/glossary.json about deferring to a discipline's standard term.
$ec_lang['lpn_library_patterns']='ስርዓቶች';
// **THE SYNONYMS ARE TOM'S OWN, GIVEN 2026-08-24**, which is the written permission this array
// requires. "Pattern" is the discipline's standard term and stays the label; the payload exists so
// a translator who cannot recover the concept from that one word has the shape of it.
//
// "Run" was on his list and he struck it the same day, on the collision: this page's Run is the
// button that plays an extended-period simulation back, so a translator reaching for their word for
// a program run would have named the wrong thing. Tom: *"Yes. It's not the best term."*
$ec_lang['lpn_library_patterns_tip']='ስርዓት የሚደጋገም የማባዣ ቁጥሮች ዝርዝር ነው። እያንዳንዱ ለአንድ የስርዓት ጊዜ ደረጃ ይሰራል፣ ስለዚህ 24 ቁጥሮች በአንድ ሰዓት ደረጃ የሚደጋገም ቀን ይሰራሉ። የ10 ፍላጎት በ1.5 ማባዣ በዚያ ቅጽበት 15 ይሆናል።';
$ec_lang['lpn_library_curves']='ኩርባዎች';
$ec_lang['lpn_library_curves_tip']='የፓምፕ ሄድ ወይም ብቃት ከፍሰት ጋር፣ የቫልቭ ኪሳራ ከፍሰት ጋር፣ ወይም የታንክ መጠን ከጥልቀት ጋር';
// **CURVES IS AN EDITOR** (Task 586). It was a read-only report about pumps until the curves became
// document objects of their own, and the note said so; it now says what the box does and where a
// curve is pointed at an element from.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curves_note']='ኩርባዎች ከፓምፖችና ቫልቮች ጋር ተያይዘዋል። ለፓምፕ ሄድ ኩርባ ሩጫው በሚታየው መንገድ በነጥቦቹ ውስጥ የተስማማ ኩርባ ይጠቀማል፤ ለሌላው እያንዳንዱ ዓይነት በሚታየው መንገድ ነጥቦቹን በቀጥተኛ መስመሮች ያገናኛል።';
$ec_lang['lpn_library_curve_add']='ኩርባ ጨምር';
// **THE HEADER READS LIKE EPANET'S OWN CURVE EDITOR** (Tom, 2026-09-05: *"Just to be parallel with
// EPANET, put pump ID (with new ID label above it) and Description on row/line 1 and Type selector
// and Equation (for pump head) on row/line 2."*). EPANET calls the control "Curve Type", so that is
// what it is called here; `lpn_library_curve_type_tip` above stays as its tip, where the longer sentence
// belongs.
$ec_lang['lpn_library_curve_type']='የኩርባ ዓይነት';
// **THE FIT, WRITTEN OUT, AND IT IS DERIVED AND STORED NOWHERE.** EPANET's curve editor prints the
// fitted equation under the type; this one prints the same thing for a pump head curve and nothing
// at all for a kind that has no equation, because a placeholder there would be a promise of an
// answer that does not exist.
$ec_lang['lpn_library_curve_equation']='ቀመር';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curve_equation_tip']='በነጥቦቹ ውስጥ የተስማማው ኩርባ፣ እና ከታች ባለው ንድፍ ላይ የተሳለው መስመር። በእያንዳንዱ ጊዜ ሲታይ ከነጥቦቹ ይሰላል፣ በፍጹም አይቀመጥም፣ ቁጥሮቹም ከላይ ባለው ሠንጠረዥ በሚታዩት አሃዶች ናቸው። አብሮ የተሰራው ፈታች በዚህ ቀመር ላይ ይሮጣል፤ የEPANET ፈታች ራሱ ነጥቦቹን ያነባል።';
// **NOW A GRID, SO THIS SENTENCE IS ABOUT PASTING INTO ONE** (Tom, 2026-09-05: *"The line given is
// worse than EPANET, and it really can't take a spreadsheet paste."*). Shown once under the section
// heading rather than once per curve, so it is a note and no longer a tip.
$ec_lang['lpn_library_curve_values_tip']='በስፕሬድሺት ውስጥ አንድ ወይም ሁለት አምዶችን ይምረጡ፣ ይቅዷቸው፣ ወደ መጀመሪያው ዒላማ ሴል ይለጥፉ። ረድፎች እንደ አስፈላጊነቱ ይጨመራሉ። የኩርባውን ስም ጨምሮ በቀጥታ ከEPANET ፋይል የተቀዱ መስመሮችም ሊለጠፉ ይችላሉ።';
// EPANET states a curve's description in the comment above its rows, and this page has read it and
// written it back since Task 586 without showing it to anybody.
$ec_lang['lpn_library_curve_remove_point']='ይህን ነጥብ አስወግድ';
// The OUT direction of ROADMAP Task 186: two columns, tab separated, ready to paste into a
// spreadsheet. The prompt is what a browser that refuses the clipboard gets instead.
$ec_lang['lpn_library_curve_copy']='ነጥቦችን ቅዳ';
$ec_lang['lpn_library_curve_copy_tip']='እያንዳንዱን ነጥብ እንደ ሁለት አምዶች ቅዳ፣ ወደ ስፕሬድሺት ለመለጠፍ ዝግጁ።';
$ec_lang['lpn_library_curve_copy_manual']='እነዚህን ነጥቦች ቅዳ';
$ec_lang['lpn_library_curve_used_by']='ይህን ኩርባ የሚጠቀሙ አካሎች';
$ec_lang['lpn_library_curve_unused']='ምንም ነገር ይህን ኩርባ አይጠቀምም።';
// **A CURVE IN USE IS NOT DELETED.** A junction with no pattern still has a steady demand, so
// clearing a pattern reference is harmless; a pump with no curve is a lossless connection, so the
// same gesture would quietly turn a pumped system into an open one. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_curve_in_use']='ይህ ኩርባ በአካሎች ({count}) ጥቅም ላይ ውሏል፦ {ids}። መጀመሪያ ሌላ ኩርባ ይመድቡላቸው፣ ከዚያም ይህን ይሰርዙ።';
// The two column headings for a curve this page does not compute with -- a tank volume curve, or one
// a file stated that nothing here reads. Naming a quantity would be inventing one.
$ec_lang['lpn_library_curve_x']='X';
$ec_lang['lpn_library_curve_y']='Y';
// ---- THE PIPE TYPE LIBRARY (Task 465) --------------------------------------------------------
// A definition several pipes refer to for their physical properties. Bound by ID and never by name:
// a library that matches its items by LABEL re-points every reference the moment two labels collide
// (dev/pipe-library-design.md §4), so the picker shows the name and the document stores the id.
$ec_lang['lpn_library_pipetypes']='የቧንቧ ዓይነቶች';
$ec_lang['lpn_library_pipetypes_tip']='የቧንቧ ዓይነት ብዙ ቧንቧዎች ለዲያሜትራቸው፣ ለሻካሪነታቸውና ለግብረመልስ ቅንጅቶቻቸው ሊጠቀሙበት የሚችሉት ትርጉም ነው። ትርጉሙን ማስተካከል የሚጠቀሙበትን እያንዳንዱን ቧንቧ ያስተካክላል።';
// **WHAT A DEFINITION CONTAINS IS THE USER\'S CHOICE**, and the note has to say so: a type that
// states a roughness and no diameter is the way a real approved-materials table handles two ages of
// the same material, and it is the half of Tom\'s shape that makes the feature work.
$ec_lang['lpn_library_pipetypes_note']='እያንዳንዱ ፕሮጀክት የራሱ የተለየ የቧንቧ ዓይነት ቤተመዛግብት አለው። በቧንቧ ዓይነት ትርጉም ውስጥ ባህሪያት ባዶ ሊተዉ ይችላሉ፤ ለምሳሌ የቧንቧ ዓይነት ሻካሪነትን ገልጾ ዲያሜትር ላይገልጽ ይችላል። የቧንቧ ዓይነቶች በቧንቧ ባህሪያት ውስጥ ለቧንቧዎች ይመደባሉ። እዚህ ትርጉምን ማስተካከል የሚጠቅሰውን እያንዳንዱን ቧንቧ ይለውጣል።';
$ec_lang['lpn_library_pipetype_add']='የቧንቧ ዓይነት ጨምር';
$ec_lang['lpn_library_pipetype_blank_tip']='በቧንቧ ዓይነት ትርጉም ውስጥ ባዶ የተተዉ ባህሪያት ለእያንዳንዱ ቧንቧ በተናጠል እንዲገቡ ተትተዋል።';
$ec_lang['lpn_library_pipetype_used_by']='ይህን ዓይነት የሚጠቀሙ ቧንቧዎች';
$ec_lang['lpn_library_pipetype_unused']='ምንም ነገር ይህን የቧንቧ ዓይነት አይጠቀምም።';
// A TYPE IN USE IS NOT DELETED, for the reason the curve above is not: deleting it would change the
// diameter and the roughness of every pipe that stated it, in silence. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_pipetype_in_use']='ይህ የቧንቧ ዓይነት በቧንቧዎች ({count}) ጥቅም ላይ ውሏል፦ {ids}። ከመሰረዝ በፊት ከነሱ ይነጣጥሉት።';
// The pipe popup\'s own selector and the two controls beside it.
$ec_lang['lpn_field_pipetype']='የቧንቧ ዓይነት';
$ec_lang['lpn_field_pipetype_tip']='ይህ ቧንቧ የሚጠቀመው በፕሮጀክቱ ቤተመዛግብት ውስጥ ያለው የቧንቧ ዓይነት። በቧንቧ ዓይነቱ ውስጥ የተካተቱ ባህሪያት እዚህ ለማስተካከል ተሰናክለዋል። እዚህ ለማስተካከል የቧንቧ ዓይነቱን ይንጠሉ።';
$ec_lang['lpn_pipetype_none']='ምንም የቧንቧ ዓይነት አልተመረጠም';
$ec_lang['lpn_pipetype_detach']='ከቧንቧ ዓይነት ንጠል';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pipetype_detach_tip']='ይህ ቧንቧ ከዓይነቱ የሚያነባቸውን ዋጋዎች ወደ ቧንቧው ራሱ ቅዳ እና ዓይነቱን መጠቀም አቁም። የቧንቧው ዋጋዎች አሁን አይለወጡም፣ ከአሁን በኋላ ግን እነዚህ ዋጋዎች እዚህ ይስተካከላሉ።';
// ---- THE FITTINGS LIBRARY (ROADMAP Task 590, dev/pipe-library-design.md §3) ----
// A pipe's minor loss is a SUM of named fittings and quantities -- Crane Technical Paper 410's
// additive-K method, which is what Bentley's Minor Loss Collection and KYPipe's SigmaM both offer.
// Bound by id like the pipe types above it, and for the same Bentley finding.
$ec_lang['lpn_library_fittings']='ማገናኛዎች';
$ec_lang['lpn_library_fittings_tip']='የጥቃቅን ኪሳራ ቅንጅት ያላቸው ማገናኛዎች በዝርዝሮች ተሰባስበው';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_fittings_note']='እያንዳንዱ ፕሮጀክት የራሱ የተለየ የማገናኛዎች ቤተመዛግብት አለው። የማገናኛዎች ዝርዝር እያንዳንዳቸው ብዛት ያላቸው ማገናኛዎች አሉት፣ ወደ አንድ የጥቃቅን ኪሳራ ቅንጅትም ይደመራል። ቧንቧዎችም የቧንቧ ዓይነቶችም ዝርዝርን ሊጠቅሱ ይችላሉ።';
// **WHERE THE OFFERED NUMBERS CAME FROM, STATED TO THE READER RATHER THAN ONLY IN THE SOURCE.** An
// unsourced coefficient is worse than none, because it looks authoritative; and a coefficient is a
// starting point, since the real one depends on the size and the make of the fitting. This names
// EPANET because the reader is looking at its numbers right now, which is the test that mention has
// to pass (dev/language-strings.md).
$ec_lang['lpn_library_fittings_source']='እዚህ የሚቀርቡት ማገናኛዎች በEPANET 2.2 የተጠቃሚ መመሪያ ሠንጠረዥ 3.3 ውስጥ ያሉት አሥራ ሦስቱ ናቸው። አንዱን መምረጥ ቅንጅቱን ወደ ረድፉ ይገለብጣል፣ እዚያም ሊቀየር ይችላል። ቅንጅት በማገናኛው መጠንና ስሪት ላይ ይመሠረታል፣ ስለዚህ ሠንጠረዡን እንደ የመጨረሻ ዋጋዎች ሳይሆን እንደ መነሻ ይያዙት።';
$ec_lang['lpn_library_fittings_add']='የማገናኛዎች ዝርዝር ጨምር';
$ec_lang['lpn_library_fittings_used_by']='ይህን የማገናኛዎች ዝርዝር የሚጠቀሙ ቧንቧዎች';
$ec_lang['lpn_library_fittings_unused']='ምንም ነገር ይህን የማገናኛዎች ዝርዝር አይጠቀምም።';
// A LIST IN USE IS NOT DELETED, for the reason a pipe type in use is not: it would change the minor
// loss of every pipe that referred to it, in silence. {count} and {ids} are placeholders (Task 193).
$ec_lang['lpn_library_fittings_in_use']='ይህ የማገናኛዎች ዝርዝር በቧንቧዎች ({count}) ጥቅም ላይ ውሏል፦ {ids}። ከመሰረዝ በፊት ከነሱ ይነጣጥሉት።';
// Importing libraries out of another project file (ROADMAP Task 611). ONE WIZARD, ONE DOOR: the
// Import libraries row under File, and nothing in the Libraries box (Tom, 2026-09-18: 'Remove
// buttons except at the File menu.'). The label and its tip name no particular library, because
// the FILE decides what is on offer rather than whatever section anybody was looking at.
$ec_lang['lpn_library_import']='ቤተመዛግብት…';
$ec_lang['lpn_library_import_tip']='ሌላ የፕሮጀክት ፋይል ይምረጡና ከእሱ ውስጥ ጠቅላላ ቤተ-መጻሕፍት ወደዚህ ፕሮጀክት ይገልብጡ። ስሙ እዚህ ቀድሞውኑ የተያዘ ማንኛውም ነገር ይዘለልና ይዘረዘራል፣ ስለዚህ ቀድሞ ያለዎት ምንም ነገር አይለወጥም።';
// The chooser, which is step 2 of the wizard: what the chosen file turned out to hold. The count
// beside each name is the only thing on that screen that says what the file actually has in it.
$ec_lang['lpn_library_import_choose']='ከ{file} ምን እንደሚገለበጥ ይምረጡ';
$ec_lang['lpn_library_import_count']='{name} ({count})';
$ec_lang['lpn_library_import_note']='የሚያመልክቱት እያንዳንዱ ቤተ-መጻሕፍት ሙሉ በሙሉ ይገለበጣል። የማይፈልጉትን በኋላ ይሰርዙት፣ ልክ እንደ ሌላው ማንኛውም ዕቃ አሰራረዝ።';
$ec_lang['lpn_library_import_go']='አስገባ';
$ec_lang['lpn_library_import_no_libraries']='ያ የፕሮጀክት ፋይል የሚገለበጥ ቤተ-መጻሕፍት የለውም።';
$ec_lang['lpn_library_import_heading']='ከ{file} ገብቷል';
$ec_lang['lpn_library_import_added']='የተገለበጡ፦ {names}';
$ec_lang['lpn_library_import_conflict']='ተዘልሏል፣ ምክንያቱም ይህ ፕሮጀክት ቀድሞውኑ ተመሳሳይ ስም ስላለው፦ {names}። እዚህ ምንም አልተለወጠም። ሁለቱንም ከፈለጉ አንዱን ይሰይሙና እንደገና ያስገቡ።';
// Said under ONE library's heading in the receipt, where 'these' is that library. The whole-file
// case is lpn_library_import_no_libraries above, which has no heading over it to lean on.
$ec_lang['lpn_library_import_none']='ያ የፕሮጀክት ፋይል ከእነዚህ የሚገለበጥ ምንም የለውም።';
$ec_lang['lpn_library_import_curve_shape']='እነዚህ ኩርባዎች በፋይሉ ውስጥ እንደተጻፉ በትክክል ገብተዋል፣ የመጀመሪያ አምዳቸው ከእያንዳንዱ ነጥብ ወደ ቀጣዩ እስኪጨምር ድረስ ስራ አንዱንም ሊጠቀም አይችልም፦ {names}';
$ec_lang['lpn_library_import_needs_fittings']='እነዚህ የቧንቧ ዓይነቶች ይህ ፕሮጀክት የሌለውን የማገናኛዎች ዝርዝር ይጠቅሳሉ፦ {names}። እነዚህን ማጣቀሻዎች ለመፍታት የማገናኛዎች ቤተመዛግብትን ከዚያው ፋይል ያስገቡ።';
// Said in the CHOOSER, above the Import button, and never in the receipt: it is a fact to weigh
// before importing, not a note about what has already been done. A DISCLOSURE and not an offer to
// convert, because changing a unit on this page reinterprets a typed number rather than converting
// it, and a number that came from a file is the user's. {name} is the quantity, {mine} and {theirs}
// the two unit labels, each read off this project's own unit selector.
// WORDED BY TOM, 2026-09-18, after using it: 'This is too wordy and confusing. Have mercy on the
// humans.' It opens with the word Warning and says Not recommended because he wants the
// discouragement explicit; the per-quantity lines below carry the whole of the detail. Do not
// restore the longer explanation, and do not add a convert button it would read as offering.
$ec_lang['lpn_library_import_units']='ማስጠንቀቂያ፦ የመለኪያ ክፍል አለመመሳሰል። እንዳለ ይገባል። አይመከርም።';
$ec_lang['lpn_library_import_units_line']='{name}፦ ይህ ፕሮጀክት {mine} ያሳያል፣ ፋይሉ {theirs} ያሳያል።';
$ec_lang['lpn_fitting_qty']='ብዛት';
$ec_lang['lpn_fitting_name']='ማገናኛ';
$ec_lang['lpn_fitting_k']='ቅንጅት';
$ec_lang['lpn_fitting_add']='ማገናኛ ጨምር';
$ec_lang['lpn_fitting_remove']='አስወግድ';
$ec_lang['lpn_fitting_total']='ጠቅላላ ጥቃቅን (አካባቢያዊ) የኪሳራ ቅንጅት, k';
// The pipe popup\'s own selector.
$ec_lang['lpn_field_fittings']='የማገናኛዎች ዝርዝር';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_fittings_tip']='ከፕሮጀክቱ ቤተመዛግብት የተውጣጣ የማገናኛዎች ዝርዝር። ብዛቶቹና ቅንጅቶቹ ወደዚህ ቧንቧ ጥቃቅን የኪሳራ ቅንጅት ይደመራሉ፣ የቅንጅቱ ሳጥንም ከዚያ በኋላ ለንባብ ብቻ ይሆናል። ቅንጅቱን በራስዎ ለመጻፍ ይህን ያልተመረጠ ይተውት።';
$ec_lang['lpn_fittings_none']='ምንም የማገናኛዎች ዝርዝር አልተመረጠም';
// EPANET 2.2 user manual, Table 3.3, Minor Loss Coefficients for Selected Fittings. THE MANUAL\'S
// OWN THIRTEEN NAMES, in its own order. CLAUDE.md: default to the EPANET terminology, since a
// hydraulic engineer has to recognise every one of these.
$ec_lang['lpn_fitting_globe']='ሉላዊ ቫልቭ (Globe valve)፣ ሙሉ በሙሉ ክፍት';
$ec_lang['lpn_fitting_angle']='ማዕዘን ቫልቭ (Angle valve)፣ ሙሉ በሙሉ ክፍት';
$ec_lang['lpn_fitting_swingcheck']='ተዘዋዋሪ መከልከያ ቫልቭ (Swing check valve)፣ ሙሉ በሙሉ ክፍት';
$ec_lang['lpn_fitting_gate']='በር ቫልቭ (Gate valve)፣ ሙሉ በሙሉ ክፍት';
$ec_lang['lpn_fitting_elbow_short']='አጭር ራዲየስ ጠመዝማዛ';
$ec_lang['lpn_fitting_elbow_medium']='መካከለኛ ራዲየስ ጠመዝማዛ';
$ec_lang['lpn_fitting_elbow_long']='ረዥም ራዲየስ ጠመዝማዛ';
$ec_lang['lpn_fitting_elbow_45']='45 ዲግሪ ጠመዝማዛ';
$ec_lang['lpn_fitting_return_bend']='ዝግ መመለሻ ጠመዝማዛ';
$ec_lang['lpn_fitting_tee_run']='መደበኛ ቲ፣ ፍሰት በቀጥታ መስመር ውስጥ';
$ec_lang['lpn_fitting_tee_branch']='መደበኛ ቲ፣ ፍሰት በቅርንጫፍ ውስጥ';
$ec_lang['lpn_fitting_entrance']='ካሬ መግቢያ';
// Tom, 2026-09-30, ruling sprint 2026-09-30-golf item 1: _syn = "All junctions" / "Selected junctions".
$ec_lang['lpn_fitting_exit']='መውጫ';
// THE ONE ROW THAT IS NOT THE MANUAL\'S: a fitting the table does not carry, whose coefficient the
// user states. Without it the picker would quietly refuse every fitting nobody could source.
$ec_lang['lpn_fitting_other']='ሌላ ማገናኛ';
// ---- THE EXPORT ALERT (ROADMAP Task 465 slice 5) ----
// The same discipline js/lpn-inp.js applies on IMPORT, pointed the other way: report the
// difference, never drop it silently. **TWO THINGS FLATTEN AND THEY DO NOT SHARE A MESSAGE** -- a
// pipe type loses its INDIRECTION while every number still goes out byte for byte, and a fittings
// list loses its ITEMISATION while the total goes out exactly as it stood. It names EPANET because
// the reader has just asked for an EPANET file, which is the test a mention has to pass.
$ec_lang['lpn_inp_export_flat_lead']='የተላከው የEPANET ፋይል ከዚህ ፕሮጀክት ጋር በቁጥር ተመጣጣኝ ነው። ነገር ግን ለሚከተሉት ነገሮች ቦታ የለውም፦';
$ec_lang['lpn_inp_export_flat_types']='እዚህ ያሉ ቧንቧዎች ({n}) የቧንቧ ዓይነቶችን ({t}) ይጠቅሳሉ። በፋይሉ ውስጥ እያንዳንዱ ከእነዚያ ቧንቧዎች የቁጥሮቹን የራሱን ቅጂ ይይዛል፣ ስለዚህ መልሶቹ ተመሳሳይ ናቸው። ፋይሉ መያዝ የማይችለው የቧንቧ ዓይነቱን ራሱ ነው፣ ስለዚህ በአንድ ትርጉምና እሱን በሚጠቀም እያንዳንዱ ቧንቧ መካከል ያለው ግንኙነት የሚመዘገበው በፕሮጀክት ፋይሉ ውስጥ ብቻ ነው።';
$ec_lang['lpn_inp_export_flat_coords']='የEPANET ፋይል ለእያንዳንዱ ነጥብ አንድ ቦታ ይይዛል። ይህ ሁኔታ ከእነሱ {n} በሌላ ቦታ ያስቀምጣል፣ በፋይሉ ውስጥ ያሉትም እነዚያ ቦታዎች ናቸው። እያንዳንዱ ሌላ ሁኔታ ቦታዎቹን በፕሮጀክት ፋይሉ ውስጥ ብቻ ይይዛል።';
$ec_lang['lpn_inp_export_flat_fittings']='የEPANET ፋይል በፕሮጀክት ፋይልዎ ውስጥ ያሉትን የጠመዝማዛዎች፣ የቫልቮችና የቲዎች ዝርዝር ሊይዝ አይችልም። እዚህ ያሉ ቧንቧዎች ({n}) ጥቃቅን የኪሳራ ቅንጅት ከማገናኛዎች ዝርዝር ተደምሮ ይሰላል። ድምሩ በትክክል እንዳለ ወደ ፋይሉ ይገባል፣ ስለዚህ ስለ መልሶቹ ምንም አይለወጥም።';
$ec_lang['lpn_library_controls']='መቆጣጠሪያዎች';
$ec_lang['lpn_library_controls_tip']='መቆጣጠሪያ በታንክ የውሃ ደረጃ፣ በነጥብ ግፊት፣ ወይም በጊዜ ላይ ተመስርቶ ግንኙነትን የሚከፍት ወይም የሚዘጋ፣ ወይም ቅንብሩን የሚቀይር አንድ መግለጫ ነው።';
// A verb and its object, not a bare "Add": a bare imperative is the hardest kind of string to
// translate well, and there are two of these buttons a few centimetres apart.
$ec_lang['lpn_library_pattern_add']='ስርዓት ጨምር';
$ec_lang['lpn_library_pattern_values']='ማባዣዎች';
$ec_lang['lpn_library_pattern_values_tip']='ማባዣዎቹ፣ በክፍት ቦታ ወይም በነጠላ ሰረዝ ተለያይተው። ካለዎት ከሠንጠረዥ ገበታ አንድ ዓምድ ይለጥፉ። ዝርዝሩ ስራው እስከሚቆይ ድረስ ይደጋገማል፣ ስለዚህ መላውን ስራ መሸፈን አያስፈልገውም።';
// {n} values, {step} apart, covering {span}. Placeholders rather than three joined fragments
// (Task 193): the order of the three differs by language and a sandwich cannot express that.
$ec_lang['lpn_library_pattern_span']='ማባዣዎች፦ {n}፣ {step} ተራርቀው፣ {span} ይሸፍናሉ';
// Under the pattern graph, beside the clock-time row: the ordinal of each time period (1, 2, 3).
$ec_lang['lpn_library_pattern_axis_step']='ደረጃ';
$ec_lang['lpn_library_pattern_none']='ምንም ስርዓት የለም';
// The blank first option of a selector whose blank follows a project-wide default (a junction's or
// customer's demand pattern, a pump's price pattern and efficiency curve). Tom, 2026-10-04.
$ec_lang['lpn_choice_default']='ነባሪ';
$ec_lang['lpn_settings_default_pattern']='ነባሪ የፍላጎት ስርዓት';
$ec_lang['lpn_settings_default_pattern_tip']='ምንም ስርዓት የሌለው እያንዳንዱ መገናኛ ይህን ይጠቀማል።';
$ec_lang['lpn_junction_pattern_unknown']='በዚህ ፕሮጀክት ውስጥ መለያው {id} የሆነ ስርዓት የለም፣ ስለዚህ መገናኛው እንደነበረ ተተወ።';
$ec_lang['lpn_settings_default_pattern_none']='ምንም (ቋሚ)';
$ec_lang['lpn_demand_pattern_default']='(ነባሪ፦ {id})';
$ec_lang['lpn_demand_pattern_constant']='(ቋሚ)';
$ec_lang['lpn_library_pattern_default_mark']='(ነባሪ)';
$ec_lang['lpn_library_pattern_default_tip']='ነባሪው የፍላጎት ስርዓት። በቅንብሮች፣ ነባሪ የፍላጎት ስርዓት ውስጥ ይቀይሩት።';
$ec_lang['lpn_library_pattern_default_deleted_to']='ስርዓት {id} ነባሪው የፍላጎት ስርዓት ነበር። ስርዓት የሌላቸው መገናኛዎች አሁን ስርዓት {now}ን ይጠቀማሉ።';
$ec_lang['lpn_library_pattern_default_deleted_none']='ስርዓት {id} ነባሪው የፍላጎት ስርዓት ነበር። ስርዓት የሌላቸው መገናኛዎች አሁን ቋሚ ፍላጎት ይጠቀማሉ።';
$ec_lang['lpn_library_pattern_default_deleted_also']='ደግሞ እንደ ነባሪቸው የተጠቀሙበት ሁኔታዎች፦ {list}።';
$ec_lang['lpn_library_pattern_default_deleted_in']='ስርዓት {id} በእነዚህ ሁኔታዎች ውስጥ ነባሪው የፍላጎት ስርዓት ነበር፦ {list}።';
$ec_lang['lpn_library_control_add']='መቆጣጠሪያ ጨምር';
// THE KEYWORDS IN THE EXAMPLES ARE NOT TRANSLATED and must be left exactly as they are: LINK,
// OPEN, CLOSED, IF, NODE, ABOVE, BELOW, AT, TIME and CLOCKTIME are what the reader types into the
// box, and the page reads back only those words. Translate the sentence around them.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_control_tip']='አንድ-መስመር ደንብ በEPANET አገባብ። ወጥ የሆኑ የፕሮጀክት መለኪያ ክፍሎችን ይጠቀሙ። ቁልፍ ቃላቱ በእንግሊዝኛ መሆን አለባቸው። ምሳሌዎች፦ LINK 12 CLOSED IF NODE 23 ABOVE 20 (የታንክ 23 ደረጃ ከ20 ጫማ በላይ ሲሆን ቧንቧ 12 ይዘጋል)፤ LINK 12 OPEN IF NODE 130 BELOW 30 (በነጥብ 130 ላይ ያለው ግፊት ከ30 psi በታች ሲወርድ ቧንቧ 12 ይከፈታል)፤ LINK PUMP02 1.5 AT TIME 16 (የፓምፕ PUMP02 አንፃራዊ ፍጥነት በሩጫው 16ኛ ሰዓት ላይ ወደ 1.5 ይቀናበራል)፤ LINK 12 CLOSED AT CLOCKTIME 10 AM LINK 12 OPEN AT CLOCKTIME 8 PM (ሁለት ደንቦች፦ ቧንቧ 12 በጠቅላላው ሩጫ ውስጥ በተደጋጋሚ በጠዋቱ 10 ሰዓት ይዘጋልና በማታ 8 ሰዓት ይከፈታል)';
$ec_lang['lpn_library_control_ok']='✓ ተረድቷል';
$ec_lang['lpn_library_control_bad']='⚠ አልተረዳም';
$ec_lang['lpn_library_control_missing']='⚠ ይህ መረብ {id} የተባለ ምንም ነገር የለውም';
$ec_lang['lpn_library_rules']='ህጎች';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rules_tip']='ህግ የውሃ ደረጃ፣ ግፊት፣ ፍሰት ወይም ጊዜ የተወሰነ ዋጋ ሲደርስ ግንኙነትን ይከፍታል ወይም ይዘጋል፣ ወይም ቅንብሩን ይቀይራል። ህግ ከአንድ በላይ ሁኔታን ሊፈትን ይችላል፣ ሁኔታው ሐሰት ሲሆን የሚወሰደውንም ድርጊት ሊገልጽ ይችላል።';
$ec_lang['lpn_library_rule_add']='ህግ ጨምር';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rule_tip']='በአንድ መስመር አንድ አንቀጽ። በ«ሁሉም ትልቅ ፊደል» የተጻፉ ምሳሌዎች ያሏቸው መግለጫዎች ይከተላሉ። መስመር 1፦ የህጉ ስም፣ «RULE 1»። መስመር 2፦ ሁኔታ፣ «IF TANK 2 LEVEL BELOW 17.1»። መስመር 3፦ ድርጊት፣ «THEN PUMP 9 STATUS IS OPEN»። መስመር 4፦ ቅድሚያ፣ «PRIORITY 1»። ከአንድ በላይ ሁኔታ ለመፈተን «AND» ወይም «OR» መስመሮችን ይጨምሩ፣ ሁኔታው ሐሰት ሲሆን የሚወሰደውን ድርጊት ለመግለጽ ደግሞ «ELSE» መስመሮችን ይጨምሩ። ሁኔታ በነጥብ ላይ LEVEL፣ HEAD፣ GRADE፣ PRESSURE ወይም DEMAND፣ በግንኙነት ላይ FLOW፣ STATUS ወይም SETTING፣ ወይም በSYSTEM ላይ TIME እና CLOCKTIME ሊያነብ ይችላል። ወጥ የሆኑ የፕሮጀክት መለኪያ ክፍሎችን ይጠቀሙ። ቁልፍ ቃላት በእንግሊዝኛ መሆን አለባቸው።';
$ec_lang['lpn_library_rule_ok']='✓ ይህ ህግ ተነብቧል';
$ec_lang['lpn_library_rule_bad']='⚠ ይህ ህግ ሊነበብ አልቻለም';
// PER JUNCTION, so it is in the property popup and not in this box -- the Settings rule ("if it is
// for the entire project it is in Settings") drawn on its other side. Without it a pattern you
// author can only be used by making it the default one, which is not what a library is for.
// TWO DIFFERENT QUANTITIES, and the page shows both (Tom, 2026-08-25). The BASE demand is the
// number the user typed or the file stated; the DEMAND is that number with its pattern applied at
// the moment on the clock, which is what the pipes around the node actually carry. Reading Net3's
// junctions as "Demand" while the pipes carried 1.34 times as much made a labelling defect look
// like a solver defect. 'Demand' itself stays bpn_demand -- the concept-level label reuse this page
// already makes for it.
$ec_lang['lpn_field_base_demand']='መሠረታዊ ፍላጎት';
// **REWORDED BY TOM, 2026-08-27**, for demand categories (Task 468): a junction's base demand is a
// LIST now, so "the base demand multiplied by its pattern" was true only of a one-category
// junction. The first sentence is his wording verbatim; the second is the one that was already
// there and is untouched, because it says the other thing this tip exists for -- that the number
// is a RESULT and not a field. The key has never been translated, so the reword cost nothing.
$ec_lang['lpn_result_demand_tip']='በሚታየው የጊዜ ደረጃ ይህ ነጥብ የሚወስደው ፍሰት፦ እያንዳንዱ መሠረታዊ ፍላጎት በራሱ ስርዓት ተባዝቶ፣ ተደምሮ። ውጤት እንጂ ግቤት አይደለም።';
$ec_lang['lpn_field_demand_pattern']='የፍላጎት ስርዓት';
// A JUNCTION’S DEMAND IS A LIST (Task 468). The PATTERN says what KIND of user this is
// (“residential”); the CATEGORY says WHO it is (“Elm Acres”). Nothing validates a category and there
// is no list to choose one from, which is why the tip describes it rather than instructing.
$ec_lang['lpn_demand_add']='የፍላጎት ምድብ ጨምር';
$ec_lang['lpn_demand_remove']='ይህን ፍላጎት አስወግድ';
// A RESERVOIR AND A PUMP TAKE A PATTERN TOO, on the same rule: whole-project settings live in the
// Libraries box, one asset’s own choice lives in its property popup.
$ec_lang['lpn_field_head_pattern']='የሄድ ስርዓት';
$ec_lang['lpn_field_head_pattern_tip']='በስራው ውስጥ የዚህ ማጠራቀሚያ የውሃ ደረጃ ስርዓት። ከላይ ያለው ሄድ በስርዓቱ ይባዛል።';
$ec_lang['lpn_field_pump_speed']='አንጻራዊ ፍጥነት';
$ec_lang['lpn_field_pump_speed_tip']='ከታተመው የአፈጻጸም ኩርባው ለማመንጨት ከተጠቀመበት የማዞሪያ ፍጥነት አንጻር። የፍጥነት ስርዓት ካለ ችላ ይባላል (አይመጠንም)።';
$ec_lang['lpn_field_speed_pattern']='የፍጥነት ስርዓት';
$ec_lang['lpn_field_speed_pattern_tip']='እያንዳንዱ የስርዓት ግቤት የመሠረት ዋጋን ከማመጣጠን ይልቅ ለዚያ የስራው ክፍል አንጻራዊ ፍጥነትን ይሰጣል።';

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
$ec_lang['lpn_search_menu']='ቦታን በስም ፈልግ…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_search_tip']='ፍለጋዎች ወደ OpenStreetMap የቦታ-ስም አገልግሎት ስለሚላኩ በመጀመሪያው አጠቃቀም ፈቃድ ይጠየቃል።';
$ec_lang['lpn_search_bar']='በስም ፈልግ…';
// The four paragraphs of the ask: what is sent and to whom; why this is a separate question from
// the map pictures; the question itself; and what a no costs (nothing).
$ec_lang['lpn_search_consent_1']='በቦታ ስም መፈለግ ያስገቡትን ቃላት ወደ nominatim.openstreetmap.org ይልካል፣ እሱም የOpenStreetMap Foundation ነጻ የቦታ-ስም አገልግሎት ነው።';
$ec_lang['lpn_search_consent_2']='ይህ ከፕሮጀክትዎ ጀርባ ካሉት የመንገድ ካርታ ምስሎች የተለየ አገልግሎት ነው። ምስሎቹ የሚያመለክቱት የት እንደሚመለከቱ ብቻ ነው። ፍለጋ ያስገቡትን ያመለክታል። የቦታ-ስም አገልግሎቱ የፍለጋ ቃላትዎንና የIP አድራሻዎን ይቀበላል። ሌላ ምንም አንልክም፣ የፍለጋዎችዎንም መዝገብ አንይዝም።';
$ec_lang['lpn_search_consent_3']='ፍለጋዎችዎን ወደ የቦታ-ስም አገልግሎቱ እንላክ?';
$ec_lang['lpn_search_consent_4']='አይ ካሉ፣ በዚህ ገጽ ላይ ያለው ሁሉም ነገር ልክ አሁን እንደሚሰራው መስራቱን ይቀጥላል፣ ወደ ኬንትሮስና ኬክሮስ ሂድ ጨምሮ። አዎ ካሉ በድጋሚ እንዳንጠይቅዎ እናስታውሳለን። አይ ግን በጭራሽ አይቀመጥም።';
$ec_lang['lpn_search_refused']='የቦታ ስም ፍለጋ ጠፍቷል፣ ምንም ነገርም አልተላከም። ወደ ኬክሮስና ኬንትሮስ ሂድ ትዕዛዙ አሁንም ይሰራል።';
$ec_lang['lpn_search_prompt']='ቦታን በስም ይፈልጉ። ከተማ፣ መንገድ ወይም መልክዓ ምድራዊ ምልክት — ለምሳሌ፦ Petaluma, California';
$ec_lang['lpn_search_empty']='ለመፈለግ የቦታ ስም ያስገቡ።';
$ec_lang['lpn_search_working']='በመፈለግ ላይ…';
$ec_lang['lpn_search_busy']='ፍለጋ አስቀድሞ እየሰራ ነው። እስኪጨርስ ይጠብቁ።';
$ec_lang['lpn_search_choose']='ከአንድ በላይ ቦታ ይመሳሰላል። የትኛው ነው?';
$ec_lang['lpn_search_nochoice']='ምንም አልተመረጠም፣ ስለዚህ ካርታው አልተንቀሳቀሰም።';
$ec_lang['lpn_search_badchoice']='ያ ከዝርዝሩ ውስጥ ካሉት ቁጥሮች አንዱ አይደለም።';
$ec_lang['lpn_search_none']='ለዚያ ስም ምንም አልተገኘም።';
// Five different failures, five different next actions. Keep them distinct in translation too --
// "search failed" for all five is exactly what this set exists to avoid.
$ec_lang['lpn_search_rate']='የቦታ-ስም አገልግሎቱ የጥያቄውን መጠን ገድቧል። አንድ ደቂቃ ይጠብቁና እንደገና ይሞክሩ።';
$ec_lang['lpn_search_http']='የቦታ-ስም አገልግሎቱ ስህተት መልሷል።';
$ec_lang['lpn_search_timeout']='የቦታ-ስም አገልግሎቱ በጊዜው አልመለሰም። በዚህ ገጽ ላይ ያለው ሌላ ሁሉ ያለ እሱ ይሠራል።';
$ec_lang['lpn_search_unreadable']='የቦታ-ስም አገልግሎቱ ይህ ገጽ ሊያነበው ያልቻለውን ምላሽ መልሷል።';
$ec_lang['lpn_search_offline']='የቦታ-ስም አገልግሎቱን ማግኘት አልቻልንም። ከመስመር ውጭ ሊሆኑ ይችላሉ። ከእሱ ውጭ ያለው ነገር ሁሉ በዚህ ገጽ ላይ ይሰራል፣ ወደ ኬንትሮስና ኬክሮስ ሂድ ጨምሮ።';
$ec_lang['lpn_search_toofast']='የቦታ-ስም አገልግሎቱ በሰከንድ አንድ ፍለጋ ይፈቅዳል። ከጥቂት ጊዜ በኋላ እንደገና ይሞክሩ።';
$ec_lang['lpn_search_nofetch']='ይህ አሳሽ የቦታ-ስም አገልግሎቱን ማግኘት አይችልም።';
// Shown three times -- the menu tip, the confirm and the result notice -- so that the three cannot
// drift into three different claims about the same data. One sentence, translated once.
$ec_lang['lpn_terrain_accuracy']='Mapbox ይህን ከብዙ የህዝብ የከፍታ ውሂብ ስብስቦች ያጠናቅራል፣ ስለዚህ ትክክለኛነቱ በቦታ ላይ ይወሰናል። እንደ USGS 3DEP በአብዛኛው የዩናይትድ ስቴትስ ክፍል እና ተመሳሳዮቹ በሌላ ቦታ ያሉ ብሔራዊ የላይዳር ቅየሳ ባለበት፣ አግድም ከ1 ሜትር የተሻለ እና ቁመታዊ ጥቂት አስረኛ ሜትር ሊሆን ይችላል። ዓለም አቀፍ ውሂብ ብቻ ባለበት፣ አግድም በግምት 30 ሜትር እና ቁመታዊ ብዙ ሜትሮች ነው። Mapbox የትኛው ምንጭ እንደሚተገበር አይገልጽም። እንደ ኮንቱር ካርታ ይያዙት እንጂ እንደ ቅየሳ አይደለም፣ ንድፉ የሚመሠረትበትንም ማንኛውንም ዋጋ ያረጋግጡ።';
$ec_lang['lpn_terrain_consent_1']='ከፍታዎችን መሙላት ከፍታ ለሚያስፈልገው እያንዳንዱ መገናኛ ቦታ — ኬንትሮሱንና ኬክሮሱን — ወደ api.mapbox.com ይልካል፣ የዚያን ቦታ የመሬት ከፍታ ለማወቅ።';
$ec_lang['lpn_terrain_consent_2']='ይህ ከፕሮጀክትዎ ጀርባ ካሉት የካርታ ምስሎች የተለየ ጥያቄ ነው። ምስሎቹ የሚናገሩት የት እንደሚመለከቱ ብቻ ነው። እነዚህ ቦታዎች ግን መረብዎ ራሱ ናቸው። Mapbox እነዚያን ተጋጣኝ ነጥቦችና የIPዎን አድራሻ ይቀበላል። ከዚያ ውጭ ምንም አንልክም፦ ስም የለም፣ ቧንቧ የለም፣ ፕሮጀክት የለም። ምንም መዝገብ አንይዝም፣ በዚህ መሣሪያ ላይም ለዚህ ጥያቄ ከሰጡት መልስ በስተቀር ምንም አይቀመጥም።';
$ec_lang['lpn_terrain_consent_3']='የመገናኛዎችዎን ቦታ ወደ Mapbox እንላክ?';
$ec_lang['lpn_terrain_consent_4']='አይ ካሉ፣ በዚህ ገጽ ላይ ያለው ሁሉ ልክ አሁን እንደሚሰራው መስራቱን ይቀጥላል፣ ከፍታዎችም እንደበፊቱ በእጅ ሊገቡ ይችላሉ። አዎ የሚለውን እናስታውሳለን፣ እንደገና እንዳንጠይቅ። አይ የሚለው ጨርሶ አይቀመጥም።';
$ec_lang['lpn_terrain_refused']='ከፍታዎች አልተሞሉም፣ ምንም ነገርም አልተላከም። እንደበፊቱ በእጅ ሊገቡ ይችላሉ።';
// {n} is a whole number, {k} a whole number, {v} an elevation with its unit, {m} and {f} whole
// numbers. Substituted, never concatenated.
$ec_lang['lpn_terrain_confirm']='የ{n} መገናኛ(ዎች) ከፍታ ከMapbox DEM ይሙላ?';
$ec_lang['lpn_terrain_confirm_default_1']='እያንዳንዱ ነጥብ ቀድሞውኑ ከፍታ አለው፣ ከእነሱ {n} ግን አሁንም {v} ላይ ናቸው፣ ይህም እርስዎ ያስገቡት ሳይሆን አዲስ ነጥብ የሚጀምርበት ከፍታ ነው።';
$ec_lang['lpn_terrain_confirm_default_2']='የእነዚያ ነጥቦች ({n}) ከፍታ ከMapbox DEM በተገኘ ዋጋ ይተካ?';
$ec_lang['lpn_terrain_keep']='{k} ነጥብ(ቦች) ቀድሞውኑ ከፍታ አላቸው እና አይለወጡም።';
$ec_lang['lpn_terrain_undo']='አንድ ቀልብስ (Ctrl-Z) ሁሉንም መልሶ ያመጣል።';
$ec_lang['lpn_terrain_requests']='{n} ጥያቄ(ዎች) ወደ api.mapbox.com።';
$ec_lang['lpn_terrain_busy']='ከፍታዎች አስቀድመው እየተሞሉ ነው። እስኪጨርስ ይጠብቁ።';
$ec_lang['lpn_terrain_offmap']='እነዚህ የመገናኛ ቦታዎች በመሬት ካርታው ላይ አይደሉም፣ ስለዚህ ምንም ነገር አልተላከም።';
$ec_lang['lpn_terrain_too_wide']='እነዚህ ነጥቦች በአንድ ስራ ለማንበብ በጣም ብዙ የምድር ክፍል ይሸፍናሉ ({n} የንጣፍ ጥያቄዎች)። ምንም ነገር አልተላከም።';
$ec_lang['lpn_terrain_cancelled']='ምንም ነገርም አልተቀየረም ምንም ነገርም አልተላከም።';
$ec_lang['lpn_terrain_nofetch']='ይህ አሳሽ የመሬት አገልግሎቱን ማግኘት አይችልም።';
$ec_lang['lpn_terrain_working']='የመሬት ገጽታውን በማንበብ ላይ…';
// {status} is a number the service sent back, such as 403.
$ec_lang['lpn_terrain_denied']='የመሬት አቀማመጥ (ተሬይን) አገልግሎት ጥያቄውን ({status}) ውድቅ አድርጓል፣ ስለዚህ ምንም ከፍታ አልተቀየረም። ይህ ድረ-ገጽ የሚጠቀመው የMapbox ቶከን እርስዎ ባሉበት የድር አድራሻ ላይ ላይፈቅድ ይችላል።';
$ec_lang['lpn_terrain_failed']='የመሬት አገልግሎቱን ማግኘት አልቻልንም፣ ስለዚህ ምንም ከፍታ አልተቀየረም። ከመስመር ውጭ ሊሆኑ ይችላሉ። ከእሱ ውጭ ያለው ነገር ሁሉ በዚህ ገጽ ላይ ይሰራል።';
// A 429 is the service asking us to slow down. It is not a refusal and not a lost network, so it
// gets its own sentence: the same request works in a minute.
$ec_lang['lpn_terrain_rate_limited']='የመሬት ገጽታ አገልግሎቱ የጥያቄውን መጠን ገድቧል (429)፣ ስለዚህ ምንም ከፍታ አልተቀየረም። በአንድ ደቂቃ ውስጥ እንደገና ይሞክሩ።';
// Any other status the service sent back. {status} is that number.
$ec_lang['lpn_terrain_http']='የመሬት ገጽታ አገልግሎቱ በስህተት ({status}) መልስ ሰጥቷል፣ ስለዚህ ምንም ከፍታ አልተቀየረም። በመረብዎ ላይ ምንም ችግር የለም።';
// Said when the nodes asked about have no position on the Earth at all, which is what a projected
// project reports when this page has no transform for its coordinate system.
$ec_lang['lpn_terrain_no_place']='ከእነዚህ ነጥቦች ውስጥ አንዳቸውም በምድር ላይ ቦታ የላቸውም፣ ስለዚህ ምንም አልተላከም ምንም ከፍታም አልተቀየረም። የመሬት ገጽ ማንበብ ኬክሮስና ኬንትሮስ ያለው ፕሮጀክት፣ ወይም ይህ ገጽ ማስቀመጥ የሚችለው ፕሮጀክሽን ይፈልጋል።';
$ec_lang['lpn_terrain_done']='{n} ከፍታ(ዎች) ተሞልተዋል።';
$ec_lang['lpn_terrain_missed']='{m} ሊነበቡ አልቻሉም አሁንም ባዶ ናቸው።';
$ec_lang['lpn_terrain_partial']='{f} የመሬት ንጣፍ(ዎች) አልመለሱም።';
$ec_lang['lpn_terrain_will_ids']='እነዚህ ነጥቦች ከፍታ ያገኛሉ፦ {ids}';
$ec_lang['lpn_terrain_keep_ids']='እነዚያ ነጥቦች እነዚህ ናቸው፦ {ids}';
$ec_lang['lpn_terrain_filled_ids']='እነዚህ ነጥቦች ከፍታ አግኝተዋል፦ {ids}';
$ec_lang['lpn_terrain_blank_ids']='እነዚህ ነጥቦች አሁንም ምንም ከፍታ የላቸውም፦ {ids}';
$ec_lang['lpn_terrain_ids_more']='{ids}፣ እና {n} ተጨማሪ';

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
$ec_lang['lpn_analyze_menu']='ተንትን';
$ec_lang['lpn_analyze_menu_tip']='መረቡን በቅጂ ላይ የሚያሩጡ ትንተናዎች፦ በእያንዳንዱ መገናኛ የእሳት ፍሰት፣ የእያንዳንዱ ቧንቧ፣ ፓምፕና ቫልቭ ኪሳራ፣ እና ወደ ላይ ወይም ወደ ታች የተመጠኑ ፍላጎቶች።';
$ec_lang['lpn_ff_menu']='የእሳት ፍሰት ትንተና…';
$ec_lang['lpn_ff_menu_tip']='እያንዳንዱን የተመረጠ መገናኛ ለእሳት ፍሰት ፈትን፣ በቀሪው ስርዓት ላይ ያለውን ውጤትም አረጋግጥ';
$ec_lang['lpn_ff_title']='እሳት ፍሰት፦ ትንተና';
$ec_lang['lpn_ff_intro']='እያንዳንዱ መገናኛ በተራ ካለው ፍላጎቱ በላይ የእሳት ፍሰት ይወስዳል። ስራው በማያ ገጹ ላይ ባለው የጊዜ ደረጃ የመረቡን ቅጂ ይጠቀማል፣ ስለዚህ በፕሮጀክቱ ውስጥ ምንም አይቀየርም።\n\nፕሮጀክቱ የተራዘመ ጊዜ ማስመሰያ ሲኖረው፣ የተፈተነ የሪፖርት ደረጃ ሁኔታውን ይመርጣል፦ በማያ ገጹ ላይ ያለው የጊዜ ደረጃ፣ የተመረጠ የሪፖርት ደረጃ፣ ከተፈተኑት መገናኛዎች መካከል ዝቅተኛው ግፊት ያለበት የሪፖርት ደረጃ፣ ወይም እያንዳንዱ የሪፖርት ደረጃ። የመጨረሻው አማራጭ ጠረጋውን በእያንዳንዱ የሪፖርት ደረጃ ከዚያ ደረጃ የታንክ ደረጃዎች፣ የፍላጎት ስርዓቶች እና የግንኙነት አቋሞች ጋር ያካሂዳል፣ እያንዳንዱን መገናኛም በራሱ መጥፎ ደረጃ፣ ዝቅተኛው ተገኝ ፍሰት ባለበት ደረጃ፣ በዝቅተኛ ፍሰት ደረጃ አምድ ያሳያል።\n\nየእሳት ፍሰት በተለምዶ በከፍተኛ ቀን ፍላጎት ይፈተናል፣ ስለዚህ መጀመሪያ መረቡን ወደዚያ ሁኔታ ያዘጋጁ።\n\nእያንዳንዱ የተፈተነ መገናኛ የሙሉ መረቡን ወደ 16 መፍትሄዎች ይወስዳል፣ ስለዚህ ትልቅ ስርዓት ደቂቃዎች ይወስዳል፦ ከመሮጥዎ በፊት መገናኛዎቹን ይምረጡ፣ ከፊል ውጤቶችን ለመያዝም በማንኛውም ጊዜ ያቁሙ።';
$ec_lang['lpn_ff_scope']='የሚፈተኑ መገናኛዎች';
$ec_lang['lpn_ff_all']='ሁሉም መገናኛዎች';
$ec_lang['lpn_ff_selected']='የተመረጡ መገናኛዎች';
$ec_lang['lpn_ff_no_junctions']='ይህ ፕሮጀክት እስካሁን ምንም መገናኛ የለውም፣ ስለዚህ የሚፈተን ነገር የለም።';
$ec_lang['lpn_ff_no_selection']='ምንም መገናኛ አልተመረጠም። መገናኛዎችን ይምረጡ ወይም ሁሉም የሚለውን አማራጭ ይምረጡ።';
$ec_lang['lpn_ff_skipped']='{n} የተመረጡ አካሎች መገናኛዎች አይደሉም፣ ስለዚህ አልተፈተኑም።';
$ec_lang['lpn_ff_required']='የሚያስፈልግ የእሳት ፍሰት';
$ec_lang['lpn_ff_required_tip']='በሚመለከተው የእሳት ደንብ ወይም የእሳት ባለስልጣን በሃይድራንት ላይ የሚያስፈልግ ፍሰት። ለአንድ መገናኛ የሚያስፈልግ የእሳት ፍሰት ካልገባ በስተቀር እያንዳንዱ መገናኛ በዚህ ዋጋ ይፈተናል።';
$ec_lang['lpn_ff_required_own']='የራሳቸው የሚያስፈልግ የእሳት ፍሰት ያላቸው መገናኛዎች በምትኩ በዚያ ዋጋ ይፈተናሉ። ብዛታቸው፦ {n}።';
$ec_lang['lpn_ff_required_node_tip']='ለሚያገለግለው የመሬት አጠቃቀም በዚህ መገናኛ ላይ የሚያስፈልገው የእሳት ፍሰት፣ ከሚመለከተው የእሳት ደንብ ወይም የእሳት ባለስልጣን። መገናኛውን በእሳት ፍሰት ትንተና ሳጥን ውስጥ ካለው ዋጋ ጋር ለመፈተን ባዶ ይተዉት።';
$ec_lang['lpn_ff_residual']='የሚያዝ ቀሪ ግፊት';
$ec_lang['lpn_ff_residual_tip']='የእሳት ፍሰቱን እያደረሰ መገናኛው አሁንም መያዝ ያለበት ግፊት። AWWA M31 እና NFPA 291 20 psi (140 kPa) ይጠቀማሉ።';
$ec_lang['lpn_ff_design']='የንድፍ ምርመራ (በስርዓቱ ላይ ያለው ተጽዕኖ)';
$ec_lang['lpn_ff_design_tip']='መገናኛው ፍሰቱን ማድረስ ይችል እንደሆነ ከሚለው የተለየ ጥያቄ፦ ያ ፍሰት እዚያ ሲሳብ፣ ሌላ መገናኛ ከዝቅተኛ ግፊቱ በታች ይወርዳል ወይስ ማንኛውም ቧንቧ የፍጥነት ገደቡን ያልፋል? ይህ ምርመራ ምንም ተጨማሪ ስሌት አይጠይቅም።';
$ec_lang['lpn_ff_design_off']='ምንም';
$ec_lang['lpn_ff_design_all']='ሁሉም';
$ec_lang['lpn_ff_design_selected']='የተመረጡት';
$ec_lang['lpn_ff_design_no_selection']='የንድፍ ምርመራው ወሰን ወደ የተመረጡት ተቀናብሯል፣ ነገር ግን ምንም ንብረት አልተመረጠም። በካርታው ላይ ንብረቶችን ይምረጡ ወይም ሁሉም ይምረጡ።';
$ec_lang['lpn_ff_minpressure']='የሚፈቀድ ዝቅተኛ የስርዓት ግፊት';
$ec_lang['lpn_ff_minpressure_tip']='ሌላ መገናኛ የእሳት ፍሰቱን እየሳበ ሳለ ከዚህ በታች የሚወርድ መገናኛ እንደ ንድፍ ችግር ይነገራል።';
$ec_lang['lpn_ff_maxvelocity']='የሚፈቀድ ከፍተኛ ፍጥነት';
$ec_lang['lpn_ff_maxvelocity_tip']='የእሳት ፍሰት እየተሳበ ከዚህ በላይ የሚሮጥ ቧንቧ እንደ ንድፍ ችግር ይነገራል።';
// HOW HYDRANT LOSSES ARE ACCOUNTED FOR, STATED IN THE INTERFACE rather than left to be assumed
// (Tom, 2026-08-25: "I want to be very explicit and transparent... about how we account if at all
// for hydrant losses beyond the node."). IT LEADS WITH THE METHOD, NOT WITH THE ABSENCE: Tom read
// the first wording as "no losses are accounted for at the raw node", which is a hole in the tool
// rather than the deliberate and standard choice it actually is.
$ec_lang['lpn_ff_accounting']='ግፊቱ በራሱ በመገናኛው ላይ ተመስሏል፣ ይህም የተለመደው ዘዴ ነው። ሃይድራንቱ፣ የጎን ቧንቧው እና አፍንጫው አይመሰሉም፣ በአፍንጫው ላይ ያለው ግፊትም ከነጥቡ ላይ ካለው ያነሰ ነው።';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_native']='አብሮ የተሰራው ፈታች ጥቅም ላይ ውሏል።';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_epanet']='የEPANET ፈታች ጥቅም ላይ ውሏል።';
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
$ec_lang['lpn_ff_run_title']='የእሳት ፍሰት ሩጫ';
$ec_lang['lpn_ff_calculate']='አሩጥ';
$ec_lang['lpn_ff_stop']='አቁም';
$ec_lang['lpn_ff_working']='በስራ ላይ፦ ከ{total} መገናኛዎች {done}ኙ ተጠናቀዋል።';
$ec_lang['lpn_ff_stopped']='ከ{total} መገናኛዎች {done}ኙ ላይ ቆሟል። ከታች ያሉት ውጤቶች ቀድሞውኑ የተጠናቀቁት ናቸው።';
$ec_lang['lpn_ff_cost']='ይህ ሩጫ ጠቅላላውን መረብ {solves} ጊዜ ፈትቷል።';
// The results are about the network as it stood when the run finished. Opening a different network
// still clears them; an edit to THIS one no longer does (Tom, 2026-09-21) -- the user decides when
// to look at fresh rings, with the Clear button below for whenever they want to do it themselves.
$ec_lang['lpn_ff_stale']='ስዕሉ ተለውጧል፣ ስለዚህ የእሳት ፍሰት ውጤቶቹ ተጠርገዋል። እንደገና ያሩጡት።';
// Clears the rings on purpose -- the reader's own decision, not news the page has to break to them.
$ec_lang['lpn_ff_clear']='ቀለበቶችን አጽዳ';
// **COUNTED THE SAME WAY THE ROWS ARE READ, or the summary contradicts the table above it.** The
// two failure modes are independent -- a junction can miss its fire flow AND pull its neighbours
// down -- so these three do not add up to the number of junctions, and that is correct rather than
// a rounding slip. Said as three separate facts for that reason.
$ec_lang['lpn_ff_summary']='{clean} መገናኛዎች ሁሉንም ምርመራዎች አልፈዋል። {fire} መገናኛዎች በእሳት ፍሰቱ ወድቀዋል። {design} መገናኛዎች በቀሪው ስርዓት ላይ ተጽዕኖ አሳድረዋል።';
$ec_lang['lpn_ff_summary_error']='ሊፈቱ ያልቻሉ መገናኛዎች ({n})።';
// ONE WIDE TABLE, NOT TWO REPORTS (Tom, 2026-08-30, with a competitor's own table in front of him:
// "Normally they are kind of wide and they include the information from both tables in one table.")
// One run has always produced one result set holding both answers per junction, so two headings
// were this page showing its own architecture rather than the answer.
//
// THE HEADINGS ARE OURS, NOT THE COMPETITOR'S. Every column below is the MEANING of one of theirs
// written in this page's own words, and each is kept as narrow as the meaning allows: column width
// is king, and mid-word wrap is cheaper than a wide column.
$ec_lang['lpn_ff_report_all']='የተፈተነው እያንዳንዱ መገናኛ';
$ec_lang['lpn_ff_col_junction']='መገናኛ';
$ec_lang['lpn_ff_col_static']='ስታቲክ ግፊት';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_col_static_tip']='ምንም የእሳት ፍሰት ከመሳብ በፊት፣ የስርዓቱ መደበኛ ፍላጎቶች እየሮጡ ባሉበት፣ በዚህ መገናኛ ላይ ያለው ግፊት። ይህን ለመለካት ምንም ነገር አይዘጋም፣ ስለዚህ ይህ ለስርዓቱ የዜሮ-ፍሰት ግፊት አይደለም፤ ካርታው በዚህ መገናኛ ላይ የሚያሳየው ተመሳሳይ ግፊት ነው። AWWA M31 እና NFPA 291 ሁለቱም ይህን ንባብ ስታቲክ ግፊት ብለው ይጠሩታል፣ የእሳት ፍሰት ምርመራም የሚጀምረው እዚህ ነው።';
$ec_lang['lpn_ff_col_available']='የሚገኝ ፍሰት';
$ec_lang['lpn_ff_col_required']='የሚያስፈልግ ፍሰት';
$ec_lang['lpn_ff_col_residual']='የተያዘ ቀሪ ግፊት';
$ec_lang['lpn_ff_col_atrequired']='በሚያስፈልገው ፍሰት ላይ ያለ ግፊት';
$ec_lang['lpn_ff_col_affected']='ትልቁ ተጽዕኖ';
$ec_lang['lpn_ff_col_limit']='የንድፍ ገደብ';
// **THE CELL THAT SAYS THE QUESTION WAS NEVER ASKED.** A junction that cannot deliver the required
// flow is never checked for what it would pull down, because the design question is not asked at a
// flow that cannot be drawn (js/lpn-fireflow.js). That cell used to print the same dash a PASSING
// junction prints, where the dash means "checked, and nothing was pulled down" -- good news drawn
// as no news.
$ec_lang['lpn_ff_not_checked']='አልተፈተነም';
// **THE CELL FOR A JUNCTION THAT FAILED BEFORE THE TEST BEGAN.** If the residual is already unmet
// with nothing drawn, no fire flow test is run at all -- there is no available flow, no residual at
// it and no pressure at the required flow, because none of those was ever measured. A dash said
// that in a way nobody could read. Tom, 2026-09-02: *"I agree that a word or two is better."*
$ec_lang['lpn_ff_static_failed']='ስታቲኩ አልተሳካም፣ ስለዚህ አልተፈተነም';
// **THE LAST COLUMN NAMES WHAT WENT WRONG RATHER THAN GRADING THE JUNCTION** (Tom, 2026-09-02:
// *"What if we call it Failure modes and it can have two words, Fire and Design?"*). The two are
// independent: a junction can fail to deliver its fire flow AND pull its neighbours down, and the
// old single verdict could only name one of them.
$ec_lang['lpn_ff_col_modes']='የውድቀት ዓይነቶች';
$ec_lang['lpn_ff_mode_fire']='እሳት';
$ec_lang['lpn_ff_mode_design']='ንድፍ';
// Nothing went wrong. A word, not a blank: a blank in this column would read as "not tested".
$ec_lang['lpn_ff_mode_none']='ምንም';
$ec_lang['lpn_ff_col_solves']='ሩጫዎች';
// Which criterion the junction broke while drawing the required flow. A junction that broke nothing
// shows a dash, never one of these words.
$ec_lang['lpn_ff_limit_both']='ግፊትና ፍጥነት';
$ec_lang['lpn_ff_atleast']='ከ{flow} በላይ';
$ec_lang['lpn_ff_more']='እና {n} ተጨማሪ የተነኩ';
// Split from `lpn_ff_more` 2026-09-02 (Task 573 Wave 0). One string counted affected assets in
// the Worst effect cell and undisplayed junctions under the table; a gendered language must
// agree with one noun and would have been wrong at the other call site.
$ec_lang['lpn_ff_rows_more']='{n} ተጨማሪ መገናኛዎች አልታዩም።';
$ec_lang['lpn_ff_rows_more_links']='ያልታዩ አገናኞች፦ {n}።';
$ec_lang['lpn_ff_design_none']='የእያንዳንዱ የተፈተነ መገናኛ የእሳት ፍሰት በተራ ሲሳብ፣ በንድፍ ምርመራው ወሰን ውስጥ ከገደቡ ያለፈ ምንም ነገር የለም።';
$ec_lang['lpn_ff_design_off_note']='በዚህ ሩጫ ላይ በስርዓቱ ቀሪ ክፍል ላይ ያለው ተጽዕኖ አልተፈተነም።';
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
$ec_lang['lpn_ff_iso']='የኢንሹራንስ አገልግሎቶች ቢሮ (ISO) ለአንድ ሃይድራንት ቢበዛ {flow} እውቅና ይሰጣል። አንድ መገናኛ ከአንድ ሃይድራንት በላይ ሊወክል ስለሚችል ያ ገደብ እዚህ አይተገበርም።';
// Every way a junction can fail to produce a number is named. None of them is ever shown as a flow
// of zero: "there is no available fire flow" and "the available fire flow is zero" are different
// facts, and only the first one is ever true.
$ec_lang['lpn_ff_err_at_rest']='ምንም የእሳት ፍሰት ከመሳቡ በፊት ቀድሞውኑ ከቀሪ ግፊቱ በታች ነው';
$ec_lang['lpn_ff_err_converge']='መረቡ አልረጋም።';
$ec_lang['lpn_ff_err_solve']='ፈታቹ ስህተት አሳውቆ ምንም መልስ አልሰጠም።';
$ec_lang['lpn_ff_err_not_junction']='መገናኛ አይደለም';
$ec_lang['lpn_ff_err_unknown']='ውጤት የለም። የስህተት ኮድ፦ {code}';

// ---- Water > Criticality analysis (Tom, 2026-09-30) -------------------------------------------
//
// Break each asset in turn, on a copy, and report what the system loses. "Criticality analysis" is
// the industry's term (WaterGEMS, InfoWater); EPANET has no such tool and no word for it. The run
// dialog, Run, Stop, the engine sentence and the cost line are fire flow's own keys.
//
// {n}, {done} and {total} are whole numbers; {pressure} is a pressure with its unit.
$ec_lang['lpn_crit_menu']='የወሳኝነት ትንተና…';
$ec_lang['lpn_crit_menu_tip']='እያንዳንዱን ቧንቧ፣ ፓምፕና ቫልቭ አንድ በአንድ ከመረቡ አስወግድና በስርዓቱ ላይ ያለውን ውጤት ሪፖርት አድርግ።';
$ec_lang['lpn_crit_title']='ወሳኝነት፦ ትንተና';
$ec_lang['lpn_crit_intro']='እያንዳንዱ አካል በተራ ከመረቡ ይወጣል፣ መረቡም በማያ ገጹ ላይ ባለው የጊዜ ደረጃ በንቁው ሁኔታ ውስጥ ይፈታል። በፕሮጀክቱ ውስጥ ምንም አይቀየርም፤ ሙሉው ስራ በቅጂ ላይ ይደረጋል።\n\nፕሮጀክቱ የተራዘመ ጊዜ ማስመሰያ ሲኖረው፣ የተፈተነ የሪፖርት ደረጃ ወደ ሙሉው ስራ ሊዘጋጅ ይችላል። እያንዳንዱ መቋረጥ ከዚያ በሙሉ ስራው ላይ ይመሰላል፣ ሠንጠረዡም ዝቅተኛውን ግፊትና የሚከሰትበትን የሪፖርት ደረጃ፣ ማንኛውም መገናኛ ከሚፈቀደው ዝቅተኛ ግፊት በታች የሚያሳልፋቸውን ሰዓቶች፣ ታንክ መጀመሪያ የሚደርቅበትን የሪፖርት ደረጃ፣ እና በስራው ላይ ከፍተኛውን ያልተሟላ ፍላጎት ሪፖርት ያደርጋል። ዝቅተኛ ግፊቶች ታንክ ከመድረቁ በፊት ብቻ ይነበባሉ።';
$ec_lang['lpn_crit_scope']='የሚሰበሩ አገናኞች';
$ec_lang['lpn_crit_scope_tip']='ሁሉም ቧንቧዎች፣ ፓምፖችና ቫልቮች፣ ወይም በካርታው ላይ የተመረጡት ብቻ። ከማሩጥዎ በፊት ስብስቡን ይምረጡ።';
$ec_lang['lpn_crit_scope_all']='ሁሉም አገናኞች';
$ec_lang['lpn_crit_scope_selected']='የተመረጡ አገናኞች';
$ec_lang['lpn_crit_minpressure']='የሚፈቀድ ዝቅተኛ ግፊት';
$ec_lang['lpn_crit_minpressure_tip']='ይህ ከእሳት ፍሰት ትንተና የሚፈቀድ ዝቅተኛ የስርዓት ግፊት ሳጥን ጋር አንድ ቁጥር ነው። እዚህ መቀየር እዚያም ይቀይረዋል።';
$ec_lang['lpn_crit_col_asset']='አካል';
$ec_lang['lpn_crit_col_unserved']='ያልተሟላ ፍላጎት';
$ec_lang['lpn_crit_col_cutoff']='የተቋረጡ መገናኛዎች';
$ec_lang['lpn_crit_col_below']='ከዝቅተኛው በታች ያሉ መገናኛዎች';
$ec_lang['lpn_crit_summary']='ፍላጎትን ያለተሟላ የሚተዉ፣ መገናኛን ያለ አቅርቦት የሚተዉ ወይም መገናኛን ከ{pressure} በታች የሚያወርዱ አካሎች ({n} ከ{total})።';
$ec_lang['lpn_crit_baseline_below']='ምንም ነገር ሳይሰበር አስቀድመው ከእሱ በታች ያሉ መገናኛዎች፦ {n}። አይቆጠሩም።';
$ec_lang['lpn_crit_working']='በሥራ ላይ፦ ከ{total} አካሎች {done}ዎቹ ተጠናቀዋል።';
$ec_lang['lpn_crit_stopped']='ከ{total} አካሎች {done}ዎቹ ላይ ቆሟል። ከታች ያሉት ውጤቶች ቀድሞውኑ የተጠናቀቁት ናቸው።';
$ec_lang['lpn_crit_no_selection']='ምንም ግንኙነት አልተመረጠም። ግንኙነቶችን ይምረጡ ወይም ሁሉም ግንኙነቶች የሚለውን ይምረጡ።';
$ec_lang['lpn_crit_no_links']='ይህ ፕሮጀክት እስካሁን ምንም ግንኙነት የለውም፣ ስለዚህ የሚሰበር ነገር የለም።';
$ec_lang['lpn_crit_busy']='ሌላ ትንተና እየሮጠ ነው። ያቁሙት፣ ወይም እስኪጨርስ ይጠብቁ።';
$ec_lang['lpn_crit_skipped']='{n} የተመረጡ አካሎች አገናኞች አይደሉም፣ ስለዚህ አልተሰበሩም።';
$ec_lang['lpn_crit_stale']='ስዕሉ ተለውጧል፣ ስለዚህ የወሳኝነት ውጤቶቹ ተጠርገዋል። እንደገና ያሩጡት።';
$ec_lang['lpn_crit_skipdead']='የሞቱ ጫፎችን ዝለል';
$ec_lang['lpn_crit_skipdead_tip']='የሞተ ጫፍ ግንኙነት ማለት ሲወጣ ከእሱ በኩል ብቻ ሊደረስባቸው የሚችሉ መገናኛዎችን የሚያቋርጥ፣ ከዚያ ወዲያ ማጠራቀሚያ ወይም ታንክ የሌለው ነው። ኪሳራው ከእሱ ወዲያ ያለው ሁሉ ነው፣ ስለዚህ አይፈታም። ማጠቃለያው ምን ያህል እንደተዘለሉ ይናገራል።';
$ec_lang['lpn_crit_skipped_dead']='የተዘለሉ የሞቱ ጫፍ አገናኞች፦ {n}። እያንዳንዳቸው ከእነሱ ወዲያ ያለውን ሁሉ ያቋርጣሉ።';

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
$ec_lang['lpn_ds_menu']='የፍላጎት ማመጣጠኛ…';
$ec_lang['lpn_ds_menu_tip']='በመረቡ ቅጂ ላይ ፍላጎቶችን ያባዙና ግፊቶቹንና ፍጥነቶቹን ይመልከቱ፣ ወይም ስርዓቱ ሊሸከመው የሚችለውን ትልቁን የፍላጎት ማመጣጠኛ ያግኙ።';
$ec_lang['lpn_ds_title']='ማመጣጠኛ፦ ፍላጎት';
$ec_lang['lpn_ds_intro']='በተመረጡት መገናኛዎች ላይ ያሉ ፍላጎቶችን በፍላጎት መጠን ለማባዛት እና ግፊቶችንና ፍጥነቶችን ለማየት የስራ ቁልፉን ይጫኑ።\n\nሁሉም እነዚህ መገናኛዎች ቢያንስ የሚፈቀደውን ዝቅተኛ ግፊት የሚይዙበትን ትልቁን የፍላጎት መጠን፣ እስከ ቅርብ {step}፣ ለማግኘት ፈልግ ቁልፉን ይጫኑ፤ ከ0 እስከ {max} ይፈልጋል።\n\nሁለቱም በመረቡ ቅጂ ላይ ይሠራሉ፣ በማያ ገጹ ላይ ባለው የጊዜ ደረጃ በንቁው ሁኔታ ውስጥ ይፈታሉ፣ ስለዚህ በፕሮጀክትዎ ውስጥ ምንም አይቀየርም። በነባሪነት በማያ ገጹ ላይ ያለው የጊዜ ደረጃ ብቻ ይመጠናል፣ ደረጃዎችና አቋሞችም ከእሱ ይወሰዳሉ። ፕሮጀክቱ የተራዘመ ጊዜ ማስመሰያ ሲኖረው፣ ፍላጎቶቹን በሙሉ ስራው ላይ ለመመጠን የተፈተነ የሪፖርት ደረጃን ወደ ሙሉው ስራ ያዘጋጁ፦ እያንዳንዱ የሪፖርት ደረጃ ይገመገማል፣ የሚደርቅ ታንክ መጠኑን ያስወድቃል፣ መልሱም ገዳቢውን የሪፖርት ደረጃ ይሰይማል።';
$ec_lang['lpn_ds_scope']='የሚመጣጠኑ መገናኛዎች';
$ec_lang['lpn_ds_head_scale']='ፍላጎቶቹን አመጣጥን';
$ec_lang['lpn_ds_multiplier']='የፍላጎት ማመጣጠኛ';
$ec_lang['lpn_ds_multiplier_tip']='እያንዳንዱ ፍላጎት የሚባዛበት ቅንጅት፤ 1.5 የ50% ጭማሪ ነው። አስቀድሞ በፍላጎቶቹ ውስጥ ካለው የንቁ ሁኔታ የፍላጎት ማባዣ በተጨማሪ ይተገበራል፣ በፕሮጀክቱ ውስጥም በፍጹም አይቀመጥም።';
$ec_lang['lpn_ds_head_search']='ስርዓቱ ምን ያህል የፍላጎት ማመጣጠኛ መሸከም ይችላል?';
$ec_lang['lpn_ds_head_search_selected']='እነዚህ መገናኛዎች ምን ያህል የፍላጎት ማመጣጠኛ መሸከም ይችላሉ?';
$ec_lang['lpn_ds_outside_below']='በ{m} የፍላጎት ማመጣጠኛ፣ ከ{pressure} በታች ያሉ ያልተመረጡ መገናኛዎች፦ {n} ({ids})። እነዚህ ይህን መልስ አይገድቡም።';
$ec_lang['lpn_ds_holds_max']='✓ እያንዳንዱ መገናኛ እስከ {max} የፍላጎት ማመጣጠኛ፣ የፍለጋው ጫፍ፣ ድረስ {pressure} ይጠብቃል።';
$ec_lang['lpn_ds_below_zero']='⚠ የተመጣጠኑት ፍላጎቶች ዜሮ ቢሆኑም እንኳ ቢያንስ አንድ መገናኛ ከ{pressure} በታች ነው።';
$ec_lang['lpn_ds_found']='✓ የተፈተነው እያንዳንዱ መገናኛ እስከ {m} የፍላጎት ማመጣጠኛ ድረስ ቢያንስ {pressure} ይጠብቃል።';
$ec_lang['lpn_ds_found_below']='⚠ እንደገቡት ፍላጎቶች (የፍላጎት ማመጣጠኛ 1) ቢያንስ አንድ መገናኛ ከ{pressure} በታች ይተዋሉ። እያንዳንዱን መገናኛ በ{pressure} ወይም ከዚያ በላይ የሚያቆየው ትልቁ የፍላጎት ማመጣጠኛ {m} ነው።';
$ec_lang['lpn_ds_search_stopped']='ፍለጋው መልስ ከማግኘቱ በፊት ቆሟል።';
$ec_lang['lpn_ds_lowest_at']='በ{m} የፍላጎት ማመጣጠኛ፣ ዝቅተኛው ግፊት {pressure} ነው፣ በመገናኛ {id} ላይ።';
$ec_lang['lpn_ds_nosolve_at']='በ{m} የፍላጎት ማመጣጠኛ፣ መረቡ መልስ አልሰጠም። {reason}';
$ec_lang['lpn_ds_scale_ok']='✓ በ{m} የፍላጎት ማመጣጠኛ፣ እያንዳንዱ መገናኛ {pressure} ይጠብቃል።';
$ec_lang['lpn_ds_scale_below']='⚠ በ{m} የፍላጎት ማመጣጠኛ፣ ከ{pressure} በታች ያሉ መገናኛዎች፦ {n}።';
$ec_lang['lpn_ds_scaled_selected']='የተመጣጠኑና የተፈተኑ መገናኛዎች፦ {n}።';
$ec_lang['lpn_ds_head_lowest']='ዝቅተኛ ግፊቶች';
$ec_lang['lpn_ds_head_velocity']='ከፍተኛ ፍጥነቶች';
$ec_lang['lpn_ds_col_link']='ግንኙነት';
$ec_lang['lpn_ds_col_scaled']='የተመጣጠነ';
$ec_lang['lpn_ds_col_scaled_tip']='ፍላጎቶቹ በፍላጎት ማመጣጠኛው ሲባዙ።';
$ec_lang['lpn_ds_col_unscaled']='ያልተመጣጠነ';
$ec_lang['lpn_ds_col_unscaled_tip']='ፍላጎቶቹ በዚህ የጊዜ ደረጃ በንቁ ሁኔታ ውስጥ እንዳሉ፣ ካርታው የሚያሳየው ተመሳሳይ ዋጋ።';
$ec_lang['lpn_ds_no_junctions']='ይህ ፕሮጀክት እስካሁን መገናኛዎች የሉትም፣ ስለዚህ የሚመጣጠኑ ፍላጎቶች የሉም።';
$ec_lang['lpn_ds_skipped']='መገናኛ ያልሆኑ የተመረጡ አካሎች፣ እንዳሉ ተተው፦ {n}።';
$ec_lang['lpn_ds_bad_multiplier']='ዜሮ ወይም ከዚያ በላይ የሆነ የፍላጎት ማመጣጠኛ ያስገቡ፣ ለምሳሌ 1.5።';
$ec_lang['lpn_ds_stale']='ስዕሉ ተለውጧል፣ ስለዚህ የፍላጎት ማመጣጠኛ ውጤቶች ጸድተዋል። እንደገና ያስኪዱት።';
$ec_lang['lpn_analyze_at_time']='የጊዜ ደረጃ፦ {time}።';
$ec_lang['lpn_analyze_time_moved']='⚠ ይህ የተሰላው በ{time} ነው፣ ሰዓቱም አሁን በ{now} ነው። በስክሪኑ ላይ ላለው የጊዜ ደረጃ እንደገና ያስኪዱት።';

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
$ec_lang['lpn_file_import_survey']='የተቀየሱ ነጥቦች…';
$ec_lang['lpn_file_import_survey_tip']='ከጽሑፍ ፋይል የተቀየሱ ነጥቦችን ዝርዝር አንብብና በእያንዳንዱ ነጥብ ላይ አንድ መገናኛ ፍጠር፣ ፋይሉ ለማይገልጸው ነገር ሁሉ የአዲስ አካል ቅንብሮችን ተጠቀም። መግለጫውን እንደ የመስክ ኮዶች አንብብን ካልመረጡ በስተቀር ምንም ቧንቧ አይሳልም፣ የተዘለለ እያንዳንዱ ረድፍም ይዘገባል። መጋጠሚያዎች ይህ ፕሮጀክት ቀድሞውኑ በሚጠቀምበት የመጋጠሚያ ስርዓት ይነበባሉ፣ ጂዮ-ማጣቀሻ ያለው ወይም የሌለው ቢሆንም።';
// GeoJSON import of Shapes (Task 779). Only points, lines and polygons come in, as Shapes; the
// network is imported from an EPANET file. Every feature not imported is named in the report.
$ec_lang['lpn_file_import_shapes']='የGeoJSON ፋይል…';
$ec_lang['lpn_file_import_shapes_tip']='የGeoJSON ፋይልን ነጥቦች፣ መስመሮችና ባለ ብዙ ጎን ቅርጾች ወደዚህ ፕሮጀክት እንደ ስዕሎች ያንብቡ። በፋይሉ ውስጥ ያሉ የመረብ አካላት አይገቡም፤ መረቡን በፋይል፣ አስገባ፣ መረብ፣ የEPANET ፋይል ወይም በፋይል፣ አስገባ፣ መረብ፣ የGeoJSON ፋይል ያስገቡ። ፕሮጀክቱ በጂኦግራፊያዊ ቦታ የተመዘገበ መሆን ወይም የመጋጠሚያ ስርዓት መግለጽ አለበት።';
$ec_lang['lpn_file_import_gjnet']='የGeoJSON ፋይል…';
$ec_lang['lpn_file_import_gjnet_tip']='የGeoJSON ፋይልን እንደ አዲስ ፕሮጀክት ክፈት። ነጥቦች እንደ መገናኛዎች፣ ማጠራቀሚያዎች ወይም ታንኮች፣ መስመሮች ደግሞ እንደ ቧንቧዎች ይገባሉ። ከዚህ ገጽ የተላከ ፋይል እንደተጻፈ ይነበባል፤ ለማንኛውም ሌላ ፋይል አንድ ደረጃ መስኮቹን ወደ ንብረቶች እና መለኪያ ክፍሎች ያዛምዳል።';
$ec_lang['lpn_gjnet_refuse_crs']='{file} የመጋጠሚያ ስርዓቱን {crs} ይገልጻል። የGeoJSON ቦታዎች WGS 84 ኬክሮስ እና ኬንትሮስ ናቸው (RFC 7946)፣ ይህ ገጽም የGeoJSON ፋይልን ከሌላ ስርዓት አይቀይርም። ንብርብሩን ከጂአይኤስ በEPSG:4326 (WGS 84) ይላኩ፣ ከዚያ ያንን ፋይል ያስገቡ።';
$ec_lang['lpn_gjnet_refuse_empty']='{file} ምንም ነጥብ ወይም መስመር የለውም።';
$ec_lang['lpn_gjnet_target_node_type']='የነጥብ ዓይነት';
$ec_lang['lpn_gjnet_target_custom']='ብጁ ንብረት';
$ec_lang['lpn_gjnet_target_skip']='አታስገባ';
$ec_lang['lpn_gjnet_points_heading']='የነጥብ መስኮች (መገናኛዎች፣ ማጠራቀሚያዎች እና ታንኮች)';
$ec_lang['lpn_gjnet_lines_heading']='የመስመር መስኮች (ቧንቧዎች)';
$ec_lang['lpn_gjnet_no_fields']='እነዚህ ባህሪያት የባህሪ መስኮች የላቸውም።';
$ec_lang['lpn_gjnet_col_field']='መስክ';
$ec_lang['lpn_gjnet_col_example']='ምሳሌ';
$ec_lang['lpn_gjnet_col_fills']='የሚሞላው';
$ec_lang['lpn_gjnet_col_unit']='መለኪያ ክፍል';
$ec_lang['lpn_gjnet_beta']='ቤታ፦ አስተያየት ይፈለጋል';
$ec_lang['lpn_gjnet_beta_tip']='ይህ አስገቢ ከጂአይኤስ ፕሮግራሞች በመጡ ጥቂት ፋይሎች ላይ ተሞክሯል። ችግርን ለማሳወቅ ወይም ለውጥ ለመጠቆም በገጹ ላይ {button}ን ይጫኑ እና ፋይሉን ይግለጹ።';
$ec_lang['lpn_gjnet_intro']='{points} ነጥቦች እና {lines} መስመሮች ተገኝተዋል። ነጥቦች እንደ መገናኛዎች፣ ማጠራቀሚያዎች ወይም ታንኮች፣ መስመሮች ደግሞ እንደ ቧንቧዎች ይገባሉ። እያንዳንዱ መስክ የሚሞላውን ንብረት እና የእያንዳንዱን ቁጥር መለኪያ ክፍል ይምረጡ።';
$ec_lang['lpn_gjnet_other']='{n} ባህሪያት ነጥብም መስመርም አይደሉም እና አይገቡም፤ ዘገባው ይዘረዝራቸዋል።';
$ec_lang['lpn_gjnet_tolerance']='የማገናኘት መቻቻል (m)';
$ec_lang['lpn_gjnet_tolerance_tip']='ከአንድ ነጥብ፣ ወይም ከሌላ የመስመር ጫፍ በዚህ ርቀት ውስጥ ያለ የመስመር ጫፍ ከእሱ ጋር ይገናኛል። ከእያንዳንዱ ነጥብ ከዚህ በላይ የራቀ የመስመር ጫፍ አዲስ መገናኛ ያገኛል።';
$ec_lang['lpn_gjnet_working']='{file} እየገባ ነው…';
$ec_lang['lpn_gjnet_title']='የGeoJSON መረብ አስገባ፦ {file}';
$ec_lang['lpn_gjnet_report_lead']='በአስገቢው ጊዜ የተደረገ እያንዳንዱ ለውጥ፣ እና ያልገባ እያንዳንዱ ባህሪ፣ ከምክንያቱ ጋር ከታች ተዘርዝሯል፦';
$ec_lang['lpn_gjnet_and_more']='እና ሌሎች {n}';
$ec_lang['lpn_gjnet_note_crs']='ፋይሉ የመጋጠሚያ ስርዓቱን {crs} ይገልጻል፣ ይህም RFC 7946 የሚያስፈልገው ስርዓት WGS 84 ኬክሮስ እና ኬንትሮስ ነው። ቦታዎች እንደተገለጹ ተነበዋል።';
$ec_lang['lpn_gjnet_note_crs_nad83']='ፋይሉ NAD83 (EPSG:4269) ይገልጻል። ቦታዎቹ እንደ WGS 84 ተነበዋል፣ ይህም NAD83 ከሚያስቀምጣቸው በ1 እስከ 2 m ውስጥ ያስቀምጣቸዋል።';
$ec_lang['lpn_gjnet_note_skip_geometry']='አልገባም፦ ባህሪው ነጥብ ወይም መስመር አይደለም።';
$ec_lang['lpn_gjnet_note_skip_kind']='አልገባም፦ ባህሪው node_type ወይም link_type አይገልጽም።';
$ec_lang['lpn_gjnet_note_skip_position']='አልገባም፦ ቦታው ትክክለኛ ኬክሮስ እና ኬንትሮስ አይደለም።';
$ec_lang['lpn_gjnet_note_skip_id']='አልገባም፦ ስሙ ትክክለኛ መለያ አይደለም፣ ወይም ተመሳሳይ ዓይነት ሌላ አካል አለው።';
$ec_lang['lpn_gjnet_note_skip_no_node']='አልገባም፦ የተሰየመው የመነሻ ወይም የመድረሻ ነጥብ በፋይሉ ውስጥ የለም።';
$ec_lang['lpn_gjnet_note_skip_loop']='አልገባም፦ የመስመሩ ሁለቱም ጫፎች ከተመሳሳይ ነጥብ ጋር ይገናኛሉ።';
$ec_lang['lpn_gjnet_note_id_new']='እነዚህ ባህሪያት ትክክለኛ መለያ አይገልጹም እና በቅንፍ ውስጥ የሚታየው መለያ ተሰጥቷቸዋል።';
$ec_lang['lpn_gjnet_note_id_dup']='እነዚህ መለያዎች ከአንድ በላይ ተመሳሳይ ዓይነት ባህሪ ይገልጻቸዋል። እያንዳንዱ ቀጣይ ባህሪ በቅንፍ ውስጥ የሚታየው መለያ ተሰጥቶታል።';
$ec_lang['lpn_gjnet_note_unmapped_id_point']='ለነጥቡ መለያ ምንም መስክ አልተመረጠም፣ ስለዚህ ከነጥብ የገባ እያንዳንዱ ነጥብ መለያ ተሰጥቶታል።';
$ec_lang['lpn_gjnet_note_unmapped_id_line']='ለመስመሩ መለያ ምንም መስክ አልተመረጠም፣ ስለዚህ እያንዳንዱ ቧንቧ መለያ ተሰጥቶታል።';
$ec_lang['lpn_gjnet_note_skip_short']='አልገባም፦ መስመር ቢያንስ ሁለት ቦታዎች ያስፈልጉታል።';
$ec_lang['lpn_gjnet_note_elev_taken']='እነዚህ ነጥቦች ከፍታ አይገልጹም። እያንዳንዱ በቅንፍ ውስጥ ያለው ነጥብ ከፍታ ተሰጥቶታል፦ በመስመር ጫፍ ለተጨመረ መገናኛ፣ በቧንቧው ሌላ ጫፍ ላይ ያለው ነጥብ፣ አለበለዚያ ከፍታ የሚገልጽ ቅርብ ነጥብ።';
$ec_lang['lpn_gjnet_note_default_elev_added']='እነዚህ መገናኛዎች በመስመር ጫፎች ላይ ተጨምረዋል እና ነባሪ ከፍታ {value} አላቸው፣ ምክንያቱም በፋይሉ ውስጥ ምንም ነጥብ ከፍታ አይገልጽም።';
$ec_lang['lpn_gjnet_note_demand_kept']='ማጠራቀሚያ ወይም ታንክ ፍላጎት የለውም፣ ስለዚህ በእነዚህ ነጥቦች ላይ የተገለጸው ፍላጎት እንደ ብጁ ንብረት {key} ተይዟል።';
$ec_lang['lpn_gjnet_note_parts']='እነዚህ ባለብዙ ክፍል መስመሮች ያልተገናኙ ክፍሎች አሏቸው እና ለእያንዳንዱ ክፍል እንደ አንድ ቧንቧ ገብተዋል።';
$ec_lang['lpn_gjnet_note_parts_points']='እነዚህ ባለብዙ ነጥብ ባህሪያት ለእያንዳንዱ ነጥብ እንደ አንድ ነጥብ ገብተዋል።';
$ec_lang['lpn_gjnet_note_junction_added']='እነዚህ መገናኛዎች የመስመር ጫፍ ከአንድ ነጥብ በ{tol} ውስጥ ባልሆነበት ተጨምረዋል። እያንዳንዳቸው ነባሪ የመሠረት ፍላጎት አላቸው።';
$ec_lang['lpn_gjnet_note_end_moved']='እነዚህ ቧንቧዎች ከነጥብ ወይም ከሌላ የመስመር ጫፍ በ{tol} ውስጥ የሆነ፣ ግን በላዩ ላይ ያልሆነ ጫፍ አላቸው። ጫፉ ከእሱ ጋር ተገናኝቷል፤ ትልቁ ርቀት {dist} ነው።';
$ec_lang['lpn_gjnet_note_end_on_pipe']='እነዚህ የመስመር ጫፎች በቅንፍ ውስጥ በሚታየው ቧንቧ ላይ ይገኛሉ፣ ግን በጫፉ ላይ አይደለም፣ እና ከእሱ ጋር አልተገናኙም።';
$ec_lang['lpn_gjnet_note_z']='እነዚህ ነጥቦች ሦስተኛ መጋጠሚያ ይገልጻሉ፣ እሱም አልገባም።';
$ec_lang['lpn_gjnet_note_default_elev']='እነዚህ ነጥቦች ከፍታ አይገልጹም እና ነባሪ ከፍታ {value} አላቸው።';
$ec_lang['lpn_gjnet_note_unmapped_elev']='ለከፍታው ምንም መስክ አልተመረጠም፣ ስለዚህ እያንዳንዱ ነጥብ ነባሪ ከፍታ {value} አለው፣ ራስ-ሰር ርዝመቶችም የከፍታ ልዩነትን አያካትቱም።';
$ec_lang['lpn_gjnet_note_default_demand']='እነዚህ መገናኛዎች የመሠረት ፍላጎት አይገልጹም እና ነባሪ የመሠረት ፍላጎት {value} አላቸው።';
$ec_lang['lpn_gjnet_note_unmapped_demand']='ለመሠረት ፍላጎቱ ምንም መስክ አልተመረጠም፣ ስለዚህ እያንዳንዱ መገናኛ ነባሪ የመሠረት ፍላጎት {value} አለው።';
$ec_lang['lpn_gjnet_note_default_diameter']='እነዚህ ቧንቧዎች ዲያሜትር አይገልጹም እና ነባሪ ዲያሜትር {value} አላቸው።';
$ec_lang['lpn_gjnet_note_unmapped_diameter']='ለዲያሜትሩ ምንም መስክ አልተመረጠም፣ ስለዚህ እያንዳንዱ ቧንቧ ነባሪ ዲያሜትር {value} አለው።';
$ec_lang['lpn_gjnet_note_default_roughness']='እነዚህ ቧንቧዎች ሻካሪነት አይገልጹም እና ነባሪ ሻካሪነት {value} አላቸው።';
$ec_lang['lpn_gjnet_note_unmapped_roughness']='ለሻካሪነቱ ምንም መስክ አልተመረጠም፣ ስለዚህ እያንዳንዱ ቧንቧ ነባሪ ሻካሪነት {value} አለው።';
$ec_lang['lpn_gjnet_note_default_k']='እነዚህ ቧንቧዎች ጥቃቅን ኪሳራ ኮፊሸንት አይገልጹም፣ ስለዚህ እያንዳንዳቸው 0 አላቸው፣ ምንም እንደማይገልጽ የEPANET ፋይል።';
$ec_lang['lpn_gjnet_note_unmapped_k']='ለጥቃቅን ኪሳራ ኮፊሸንቱ ምንም መስክ አልተመረጠም፣ ስለዚህ እያንዳንዱ ቧንቧ 0 አለው፣ ምንም እንደማይገልጽ የEPANET ፋይል።';
$ec_lang['lpn_gjnet_note_default_tank']='እነዚህ ታንኮች ነባሪ የውሃ ጥልቀቶች እና የታንክ ዲያሜትር አላቸው።';
$ec_lang['lpn_gjnet_note_length_auto']='እነዚህ ቧንቧዎች ርዝመት አይገልጹም። እያንዳንዱ ርዝመት ከመስመሩ ይሰላል (ራስ-ሰር)።';
$ec_lang['lpn_gjnet_note_unmapped_length']='ለርዝመቱ ምንም መስክ አልተመረጠም፣ ስለዚህ እያንዳንዱ የቧንቧ ርዝመት ከመስመሩ ይሰላል (ራስ-ሰር)።';
$ec_lang['lpn_gjnet_note_value_unread']='እነዚህ ዋጋዎች ቁጥሮች አይደሉም ወይም አይታወቁም፣ እና ጥቅም ላይ አልዋሉም።';
$ec_lang['lpn_gjnet_note_field_skipped']='እነዚህ መስኮች እንደተመረጠው አልገቡም።';
$ec_lang['lpn_gjnet_note_field_custom']='እነዚህ መስኮች እንደ ብጁ ንብረቶች ገብተዋል።';
$ec_lang['lpn_gjnet_note_results']='በፋይሉ ውስጥ ያሉ ውጤቶች አልገቡም። አስላ እንደገና ያሰላቸዋል።';
$ec_lang['lpn_gjnet_note_demand_rows']='እነዚህ መገናኛዎች ከአንድ በላይ የፍላጎት ረድፍ ነበሯቸው። የGeoJSON ፋይል የመጀመሪያውን ብቻ ይይዛል፣ እሱም ገብቷል።';
$ec_lang['lpn_gjnet_note_pipe_type']='እነዚህ ቧንቧዎች በቅንፍ ውስጥ የሚታየውን የቧንቧ ዓይነት ይገልጻሉ፣ ትርጓሜውን የGeoJSON ፋይል አይይዝም። የቧንቧ ዓይነቱ አልገባም፤ በፋይሉ ውስጥ የተገለጹት ዲያሜትር እና ሻካሪነት ግን ገብተዋል።';
$ec_lang['lpn_gjnet_note_pattern_conflict']='እነዚህ ስርዓቶች በተለያዩ ባህሪያት ላይ በተለያዩ ማባዣዎች ተገልጸዋል። የመጀመሪያው ጥቅም ላይ ውሏል።';
$ec_lang['lpn_gjnet_note_end_off_node']='የእነዚህ ግንኙነቶች እያንዳንዱ መስመር በነጥቡ አይጀምርም ወይም አያበቃም። የነጥቡ ቦታ ጥቅም ላይ ውሏል።';
$ec_lang['lpn_gjnet_note_not_held']='የGeoJSON ፋይል መቆጣጠሪያዎችን፣ ህጎችን፣ የጊዜ ቅንብሮችን፣ የጽሑፍ ንጥሎችን፣ የEPANET አማራጮችን፣ ወይም የቧንቧ ዓይነት፣ የማገናኛዎች እና የብቃት ኩርባ ቤተመዛግብትን አይይዝም፣ ስለዚህ ከእነዚህ ምንም አልገባም።';
$ec_lang['lpn_geojson_import_done']='{n} ስዕሎች ከ{file} ገብተዋል።';
$ec_lang['lpn_geojson_import_done_one']='አንድ ስዕል ከ{file} ገብቷል።';
$ec_lang['lpn_geojson_import_renamed']='የ{n} ገጽታዎች ስሞች እንደ ስዕል መለያ ሊጠቀሙ አይችሉም። እያንዳንዱ ስዕል ሌላ መለያ ተሰጥቶታል፣ የገጽታ ስሙንም ይይዛል፦ {list}።';
$ec_lang['lpn_geojson_import_renamed_one']='የአንድ ገጽታ ስም እንደ ስዕል መለያ ሊጠቀም አይችልም። ስዕሉ ሌላ መለያ ተሰጥቶታል፣ የገጽታ ስሙንም ይይዛል፦ {list}።';
$ec_lang['lpn_geojson_import_skipped']='{n} ገጽታዎች አልገቡም፦ {list}።';
$ec_lang['lpn_geojson_import_skipped_one']='አንድ ገጽታ አልገባም፦ {list}።';
$ec_lang['lpn_geojson_import_why_network']='የመረብ አካል';
$ec_lang['lpn_geojson_import_why_geometry']='ነጥብ፣ መስመር ወይም ፖሊጎን አይደለም';
$ec_lang['lpn_geojson_import_why_position']='ቦታው ትክክለኛ ኬክሮስና ኬንትሮስ አይደለም';
$ec_lang['lpn_geojson_import_holes']='{n} የፖሊጎን ቀዳዳዎች አልገቡም። ስዕል አንድ ወሰን ብቻ አለው።';
$ec_lang['lpn_geojson_import_holes_one']='አንድ የፖሊጎን ቀዳዳ አልገባም። ስዕል አንድ ወሰን ብቻ አለው።';
$ec_lang['lpn_geojson_import_parts']='{n} ባለብዙ ክፍል ገጽታዎች ለእያንዳንዱ ክፍል አንድ ስዕል ሆነው ገብተዋል።';
$ec_lang['lpn_geojson_import_parts_one']='አንድ ባለብዙ ክፍል ገጽታ ለእያንዳንዱ ክፍል አንድ ስዕል ሆኖ ገብቷል።';
$ec_lang['lpn_geojson_import_local']='የGeoJSON ቦታዎች ኬክሮስና ኬንትሮስ ናቸው፣ ይህ ፕሮጀክት ደግሞ ወደ እነሱ የሚቀየርበት በምድር ላይ ቦታ የለውም። መጀመሪያ በካርታ፣ የዓለም ካርታ፣ አያይዝ ጂዮ-ማጣቀሻ ያድርጉት፣ ከዚያ እንደገና ያስገቡ።';
$ec_lang['lpn_geojson_import_unreadable']='{file} የGeoJSON ፋይል አይደለም፦ {detail}';
$ec_lang['lpn_file_import_dxf']='DXF ፋይል…';
$ec_lang['lpn_file_import_dxf_tip']='የASCII DXF ፋይል ነጥቦችን፣ መስመሮችንና ፖሊላይኖችን እንደ ስዕሎች ወደዚህ ፕሮጀክት አንብብ፣ የእያንዳንዱ ንብርብር ስም እንደ ንብረት ተይዞ። ሌሎች ንጥሎች ይቆጠራሉ ይዘረዘራሉም፣ አይገቡም። መጋጠሚያዎቹ ያለ ምንም ልወጣ እንደ የዚህ ፕሮጀክት X እና Y ይነበባሉ።';
$ec_lang['lpn_file_import_shp']='ሼፕፋይል…';
$ec_lang['lpn_file_import_shp_tip']='የESRI shapefile ነጥቦችን፣ መስመሮችንና ፖሊጎኖችን እንደ ስዕሎች ወደዚህ ፕሮጀክት አንብብ፣ የባህሪ አምዶቹ እንደ ንብረቶች ተይዘው። .zip ን ወይም .shp ን ከ.shx፣ .dbf እና .prj ጋር ይምረጡ (ብዙ ለመምረጥ Ctrl ወይም Shift ይያዙ)። ከፕሮጀክቱ የተለየ የመጋጠሚያ ስርዓት ያላቸው መጋጠሚያዎች ይቀየራሉ፣ ማስታወቂያውም ይህን ይገልጻል።';
$ec_lang['lpn_dxf_import_skipped']='{n} ንጥሎች አልገቡም፦ {list}።';
$ec_lang['lpn_dxf_import_skipped_one']='አንድ ንጥል አልገባም፦ {list}።';
$ec_lang['lpn_dxf_import_inblocks']='በብሎክ ትርጓሜዎች ውስጥ';
$ec_lang['lpn_dxf_import_bulge']='{n} ፖሊላይኖች የቅስት ክፍሎች አሏቸው፣ እነሱም በመታጠፊያዎቻቸው መካከል እንደ ቀጥተኛ ክፍሎች ገብተዋል።';
$ec_lang['lpn_dxf_import_bulge_one']='አንድ ፖሊላይን የቅስት ክፍሎች አሉት፣ እነሱም በመታጠፊያዎቹ መካከል እንደ ቀጥተኛ ክፍሎች ገብተዋል።';
$ec_lang['lpn_dxf_import_units']='የDXF ንድፉ መለኪያ ክፍሎቹን {theirs} ሲል ይገልጻል፣ ይህ ፕሮጀክት ደግሞ {ours} ይጠቀማል። ቁጥሮቹ አልተቀየሩም።';
$ec_lang['lpn_dxf_import_refuse_geo']='የDXF ንድፍ በጠፍጣፋ ገጽ ላይ ነው፣ ይህ ፕሮጀክት ደግሞ በኬክሮስና ኬንትሮስ ነው፣ ስለዚህ የ{file} መጋጠሚያዎች በውስጡ ቦታ የላቸውም። ፕሮጀክቱን ወደ መጋጠሚያ ስርዓት ለመቅዳት እንደ… ቀይር ይጠቀሙ፣ ከዚያ እንደገና ያስገቡ።';
$ec_lang['lpn_dxf_import_unreadable']='{file} የASCII DXF ፋይል አይደለም።';
$ec_lang['lpn_dxf_import_binary']='{file} የሁለትዮሽ DXF ነው። ከCAD ፕሮግራምዎ እንደ ASCII DXF ያስቀምጡት፣ ከዚያ እንደገና ያስገቡ።';
$ec_lang['lpn_shapes_import_frame']='መጋጠሚያዎቹ ያለ ምንም ልወጣ እንደ {frame} ተነብበዋል።';
$ec_lang['lpn_shapes_frame_xy']='የዚህ ፕሮጀክት X እና Y';
$ec_lang['lpn_shapes_frame_latlon']='ኬክሮስና ኬንትሮስ';
$ec_lang['lpn_shp_import_skipped']='{n} መዝገቦች የቅርጽ ዓይነታቸው ስለማይነበብ አልገቡም፦ {list}።';
$ec_lang['lpn_shp_import_skipped_one']='አንድ መዝገብ የቅርጽ ዓይነቱ ስለማይነበብ አልገባም፦ {list}።';
$ec_lang['lpn_shp_import_attrs']='የባህሪ አምዶች እንደ የእያንዳንዱ ስዕል ንብረቶች ተይዘዋል፦ {list}።';
$ec_lang['lpn_shp_import_noprj']='.prj ፋይል የለም፣ ስለዚህ መጋጠሚያዎቹ ያለ ምንም ልወጣ እንደ {frame} ተነብበዋል።';
$ec_lang['lpn_shp_import_prj_same']='.prj {crs}ን ይገልጻል፣ ይህም የዚህ ፕሮጀክት የመጋጠሚያ ስርዓት ነው፣ ስለዚህ መጋጠሚያዎቹ አልተቀየሩም።';
$ec_lang['lpn_shp_import_converted']='መጋጠሚያዎቹ ኬክሮስና ኬንትሮስ ናቸው። ካርታው በሚጠቀምበት ልወጣ ወደ {crs} ተቀይረዋል።';
$ec_lang['lpn_shp_import_prj_other']='.prj {theirs}ን ይገልጻል። ይህ ፕሮጀክት ምንም የመጋጠሚያ ስርዓት አይገልጽም፣ ስለዚህ መጋጠሚያዎቹ ያለ ምንም ልወጣ እንደ {frame} ተነብበዋል።';
$ec_lang['lpn_shp_import_refuse_local']='{file} በኬክሮስና ኬንትሮስ ነው፣ ይህ ፕሮጀክት ደግሞ ወደ እነሱ የሚቀየርበት በምድር ላይ ቦታ የለውም። መጀመሪያ በካርታ፣ የዓለም ካርታ፣ አያይዝ ጂዮ-ማጣቀሻ ያድርጉት፣ ከዚያ እንደገና ያስገቡ።';
$ec_lang['lpn_shp_import_refuse_crs']='{file} {theirs}ን ይገልጻል፣ ይህ ፕሮጀክት ደግሞ በ{ours} ነው። ምንም አልገባም፣ ምንም አልተቀየረም።';
$ec_lang['lpn_shp_import_refuse_range']='{file} .prj ፋይል የለውም፣ መጋጠሚያዎቹም ኬክሮስና ኬንትሮስ አይደሉም፣ ስለዚህ በዚህ ፕሮጀክት ውስጥ ሊቀመጡ አይችሉም።';
$ec_lang['lpn_shp_import_noshp']='{file} .shp ፋይል አልያዘም። የshapefile .zip ን ወይም .shp ን ከ.shx፣ .dbf እና .prj ጋር ይምረጡ (ብዙ ለመምረጥ Ctrl ወይም Shift ይያዙ)።';
$ec_lang['lpn_shp_import_manyshp']='{file} ከአንድ በላይ shapefile ይዟል። አንድ በአንድ ያስገቡ።';
$ec_lang['lpn_shp_import_unreadable']='{file} ይህ ገጽ ሊያነበው የሚችል shapefile አይደለም፦ {detail}';
$ec_lang['lpn_shp_import_pick_hint']='shapefile ብዙ ፋይሎች ነው። .shp ን ከ.shx፣ .dbf እና .prj ጋር ይምረጡ (ብዙ ለመምረጥ Ctrl ወይም Shift ይያዙ)፣ ወይም .zip ን ይምረጡ።';
$ec_lang['lpn_shp_import_webmerc_ask']='{file} .prj ፋይል የለውም፣ ቁጥሮቹም ኬክሮስና ኬንትሮስ አይደሉም፣ ነገር ግን QGIS እና የድር ካርታዎች ከሚጠቀሙበት ስርዓት ከWeb Mercator ሜትሮች (EPSG:3857) ጋር ይስማማሉ። እንደ EPSG:3857 አስገብተው ወደዚህ ፕሮጀክት ይቀይሯቸው?';
$ec_lang['lpn_shp_import_webmerc_ok']='እንደ EPSG:3857 አስገባ';
$ec_lang['lpn_shp_import_webmerc_far_ask']='{file} {theirs}ን ይገልጻል፣ በዚያ ስርዓት ሲነበብ መጋጠሚያዎቹ ከዚህ ፕሮጀክት {km} ኪሜ ርቀው ይወድቃሉ። QGIS እና የድር ካርታዎች እንደሚጠቀሙበት ስርዓት እንደ Web Mercator ሜትሮች (EPSG:3857) ሲነበቡ ይህ ፕሮጀክት ባለበት ይወድቃሉ። እንደ EPSG:3857 አስገብተው ወደዚህ ፕሮጀክት ይቀይሯቸው?';
$ec_lang['lpn_shp_import_reprojected']='መጋጠሚያዎቹ ከ{theirs} ወደ {ours} ተቀይረዋል።';
$ec_lang['lpn_shp_import_unplaced']='{n} መዝገቦች ይህ ፕሮጀክት ሊያስቀምጣቸው የማይችላቸው መጋጠሚያዎች አሏቸው፣ ለምሳሌ ከካርታው ወሰን በላይ የሆነ ኬክሮስ። የመዝገብ ቁጥሮች፦ {list}።';
$ec_lang['lpn_shp_import_unplaced_one']='አንድ መዝገብ ይህ ፕሮጀክት ሊያስቀምጣቸው የማይችላቸው መጋጠሚያዎች አሉት፣ ለምሳሌ ከካርታው ወሰን በላይ የሆነ ኬክሮስ። የመዝገብ ቁጥር፦ {list}።';
$ec_lang['lpn_shapes_import_none']='ከ{file} ምንም አልገባም።';
$ec_lang['lpn_shp_import_convert_hint']='ፕሮጀክቱን ወደ {theirs} ለመቅዳት እንደ… ቀይር ይጠቀሙ፣ ከዚያ እንደገና ያስገቡ።';
$ec_lang['lpn_shp_import_damaged']='{file} ተበላሽቷል ወይም ተቆርጧል፣ ስለዚህ ምንም አልገባም።';
$ec_lang['lpn_shp_import_deleted']='በ.dbf ውስጥ እንደተሰረዙ የተመለከቱ {n} መዝገቦች አልገቡም።';
$ec_lang['lpn_shp_import_deleted_one']='በ.dbf ውስጥ እንደተሰረዘ የተመለከተ አንድ መዝገብ አልገባም።';
$ec_lang['lpn_dxf_import_paperspace']='በወረቀት ቦታ ውስጥ';
$ec_lang['lpn_shapes_import_more']='እና ሌሎች {n}';
$ec_lang['lpn_survey_read_error']='ያ ፋይል ከዲስክዎ ሊነበብ አልቻለም።';
$ec_lang['lpn_survey_cancelled']='ምንም አልተፈጠረም ምንም አልተለወጠም።';
// What the project calls its two axes, for a sentence js/lpn-survey.js writes about a column. The
// page's own axisNames() answers this for a project that is open; these two are the fallback for a
// reading done before there is one, and they are the surveyor's own words rather than the map's.
// A column in a file that states no names of its own. Counted from 1, the way a spreadsheet does.
$ec_lang['lpn_survey_err_empty']='ያ ፋይል ምንም ነገር የለውም።';
$ec_lang['lpn_survey_err_unreadable']='ያ ፋይል እንደ የተቀየሱ ነጥቦች ዝርዝር ሊነበብ አልቻለም።';
$ec_lang['lpn_survey_err_ambiguous_coord']='በዚያ ፋይል ውስጥ ከአንድ በላይ አምድ {axis} ({detail}) ሊሆን ይችላል፣ ይህ ገጽም በመካከላቸው አይመርጥም። አንዱን ብቻ {axis} ተብሎ የተሰየመ አድርገው ይተዉና እንደገና ይሞክሩ።';
$ec_lang['lpn_survey_err_no_points']='ከዚያ ፋይል አንድም ረድፍ እንደ የተቀየሰ ነጥብ ሊነበብ አልቻለም። የተነበቡ ረድፎች፦ {detail}';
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
$ec_lang['lpn_survey_format_label']='የፋይል ቅርጸት፦';
$ec_lang['lpn_survey_format_internal']='በውስጡ የተገለጸ';
$ec_lang['lpn_survey_create']='ነጥቦችን ፍጠር';
// Which of the two answered for THIS file, said out loud, so the reader can see that a header beat
// the chooser rather than taking it on trust.
$ec_lang['lpn_survey_note_header_unread']='የመጀመሪያው መስመር ተዘልሏል፦ ይህ ገጽ የሚያውቀውን ምንም አምድ አይሰይምም።';
$ec_lang['lpn_survey_type_label']='የነጥብ ዓይነት፦';
$ec_lang['lpn_survey_confirm_junction']='{n} መገናኛ(ዎች) ተገኝተዋል። ልቀጥል?';
$ec_lang['lpn_survey_confirm_reservoir']='{n} ማጠራቀሚያ(ዎች) ተገኝተዋል። ልቀጥል?';
$ec_lang['lpn_survey_confirm_tank']='{n} ታንክ(ዎች) ተገኝተዋል። ልቀጥል?';
$ec_lang['lpn_survey_report_junction']='{n} መገናኛ(ዎች) ገብተዋል፣ {m} ከፍታ ይዘው።';
$ec_lang['lpn_survey_report_reservoir']='{n} ማጠራቀሚያ(ዎች) ገብተዋል፣ {m} ከፍታ ይዘው።';
$ec_lang['lpn_survey_report_tank']='{n} ታንክ(ዎች) ገብተዋል፣ {m} ከፍታ ይዘው።';
$ec_lang['lpn_survey_report_clean']='በፋይሉ ውስጥ ያለው እያንዳንዱ ነጥብ ያለ ለውጥ ገብቷል።';
$ec_lang['lpn_survey_report_notes']='የማስገቢያ ስህተቶችና ማስታወሻዎች፦';
$ec_lang['lpn_survey_sev_error']='ስህተት';
$ec_lang['lpn_survey_sev_warning']='ማስጠንቀቂያ';
$ec_lang['lpn_survey_note_line']='መስመር {line}፦ {sev}፦ {code}፦ {text}';
$ec_lang['lpn_survey_note_row_short']='ከላይ ላለው ፋይል ቅርጸት በጣም ጥቂት አምዶች።';
$ec_lang['lpn_survey_note_coord_missing']='የ{axis} ክፍል ባዶ ነው።';
$ec_lang['lpn_survey_note_bad_coord']='{axis} እንደ ቁጥር አይነበብም።';
$ec_lang['lpn_survey_note_coord_range']='{axis} ይህ ፕሮጀክት ከሚፈቅደው ክልል ውጪ ነው።';
$ec_lang['lpn_survey_note_bad_elev']='ከፍታው ቁጥር ያልሆነ ነው። ያለ ከፍታ ገብቷል።';
$ec_lang['lpn_survey_note_ambiguous_elev']='ከአንድ በላይ አምድ ከፍታው ሊሆን ይችላል፣ ስለዚህ ከመካከላቸው አንድም አልተነበበም።';
$ec_lang['lpn_survey_note_blank_rows']='የተዘለሉ ባዶ መስመሮች፦ {detail}።';
$ec_lang['lpn_survey_note_id_duplicate']='ስሙ ቀደም ብሎ በዚህ ፋይል ውስጥ ጥቅም ላይ ውሏል፣ አዲስ ስም ተመድቧል።';
$ec_lang['lpn_survey_note_id_taken']='ስሙ ቀድሞውኑ በፕሮጀክቱ ውስጥ ጥቅም ላይ ውሏል፣ አዲስ ስም ተመድቧል።';
$ec_lang['lpn_survey_note_id_invalid']='ስሙ እዚህ ጥቅም ላይ ሊውል አይችልም፣ አዲስ ስም ተመድቧል።';
// Field codes (Task 771): the Description read as Carlson-style codes. See dev/survey-codes.md.
$ec_lang['lpn_survey_codes_toggle']='መግለጫውን እንደ የመስክ ኮዶች አንብብ';
$ec_lang['lpn_survey_codes_tip']='የእያንዳንዱን መግለጫ የመጀመሪያ ቃል ከሠንጠረዡ እንደ ኮድ አንብብ። ተመሳሳይ የመስመር ኮድ ያላቸው ነጥቦች በፋይል ቅደም ተከተል ወደ አንድ ቧንቧ ይቀላቀላሉ፣ WL1 እና WL2 ደግሞ የተለያዩ መስመሮች ናቸው። +0 መስመር ይጀምራል፣ -0 ያልቃል፣ CLO ደግሞ ይዘጋል። JPN የነጥብ ስም ተከትሎ ከዚያ ነጥብ ጋር ይቀላቀላል (Carlson)፣ Civil 3D ደግሞ CPN ብሎ ይጽፋል።';
$ec_lang['lpn_survey_codes_col_code']='ኮድ';
$ec_lang['lpn_survey_codes_col_type']='የአካል ዓይነት';
$ec_lang['lpn_survey_codes_add']='ኮድ ጨምር';
$ec_lang['lpn_survey_codes_remove']='ኮድ አስወግድ';
$ec_lang['lpn_survey_confirm_coded']='{j} መገናኛ(ዎች)፣ {r} ማጠራቀሚያ(ዎች)፣ {t} ታንክ(ኮች) እና {p} ቧንቧ(ዎች) ተገኝተዋል። ይቀጥሉ?';
$ec_lang['lpn_survey_report_coded']='{j} መገናኛ(ዎች)፣ {r} ማጠራቀሚያ(ዎች)፣ {t} ታንክ(ኮች) እና {p} ቧንቧ(ዎች) ገብተዋል፣ ከነጥቦቹ {m} ከፍታ አላቸው።';
$ec_lang['lpn_survey_note_code_unknown']='ኮዱ በኮድ ሠንጠረዡ ውስጥ የለም፣ ከላይ እንደተመረጠው የነጥብ ዓይነት ገብቷል።';
$ec_lang['lpn_survey_note_code_two_nodes']='ከአንድ በላይ የነጥብ ኮድ አለ፣ የመጀመሪያው ጥቅም ላይ ውሏል።';
$ec_lang['lpn_survey_note_code_unread']='እያንዳንዱ ቃል ይህ ገጽ የሚያነበው ኮድ አይደለም፣ በመግለጫው ውስጥ ተቀምጧል።';
$ec_lang['lpn_survey_note_vertex_text']='እያንዳንዱ ቃል ይህ ገጽ የሚያነበው ኮድ አይደለም፣ መታጠፊያ ደግሞ መግለጫ አይይዝም።';
$ec_lang['lpn_survey_note_join_missing']='JPN ወይም CPN በዚህ ፋይል ወይም ፕሮጀክት ውስጥ የሌለ ነጥብን ይሰይማል፣ ለእሱ ምንም ቧንቧ አልተሳለም።';
$ec_lang['lpn_survey_note_join_no_line']='JPN ወይም CPN የመስመር ኮድ በሌለው ነጥብ ላይ ነው፣ ለእሱ ምንም ቧንቧ አልተሳለም።';
$ec_lang['lpn_survey_note_pipe_one_node']='ይህ መስመር በመካከሉ ሌላ ነጥብ ሳይኖር ወደ ተመሳሳዩ ነጥብ ይመለሳል፣ ለእሱ ምንም ቧንቧ አልተሳለም።';
$ec_lang['lpn_survey_note_line_one_point']='በመስመሩ ላይ ብቸኛው ነጥብ፣ ከእሱ ምንም ቧንቧ አልተሳለም።';
$ec_lang['lpn_survey_note_vertices']='የቧንቧ መታጠፊያ የሆኑ ነጥቦች፦ {detail}። መታጠፊያ ስም፣ ከፍታ ወይም መግለጫ አይይዝም።';
$ec_lang['lpn_survey_note_no_desc']='የመስክ ኮዶች በርተዋል፣ ነገር ግን ይህ ፋይል የመግለጫ አምድ የለውም፣ ስለዚህ ምንም ኮድ አልተነበበም።';
$ec_lang['lpn_survey_note_ring_junction']='ቀለበቱ እንዲዘጋ ይህ ነጥብ መገናኛ ሆኗል።';
$ec_lang['lpn_survey_note_pipe_zero_length']='ይህ ነጥብ ከፊቱ ካለው ነጥብ ጋር በአንድ ቦታ ላይ ነው፣ ስለዚህ በመካከላቸው ያለው ቧንቧ ርዝመት የለውም።';
$ec_lang['lpn_survey_note_node_on_pipe']='ይህ ነጥብ ያልተቀላቀለበት ቧንቧ ላይ በትክክል ይገኛል። ከተገናኙ፣ ለመግለጽ JPN ይጨምሩ።';
$ec_lang['lpn_settings_demand_model']='የፍላጎት ሞዴል';
$ec_lang['lpn_settings_demand_model_tip']='መገናኛዎች ፍሰት እንዴት እንደሚቀበሉ ይምረጡ። በፍላጎት የሚመራ (DDA) ግፊቱ ምንም ይሁን ምን እያንዳንዱን ፍላጎት ሙሉ በሙሉ ያደርሳል። በግፊት የሚመራ (PDA) ግፊቱ ከሚያስፈልገው ግፊት በታች ባለበት ከፍላጎቱ ያነሰ ያደርሳል።';
$ec_lang['lpn_settings_demand_model_dda']='በፍላጎት የሚመራ';
$ec_lang['lpn_settings_demand_model_pda']='በግፊት የሚመራ';
$ec_lang['lpn_settings_min_pressure']='ዝቅተኛ ግፊት';
$ec_lang['lpn_settings_min_pressure_tip']='መገናኛ ምንም ፍሰት የማይቀበልበትን ግፊት ወይም ከዚያ በታች ያስገቡ። የዚህን ፕሮጀክት የግፊት መለኪያ ክፍል ይጠቀሙ።';
$ec_lang['lpn_settings_req_pressure']='የሚያስፈልግ ግፊት';
$ec_lang['lpn_settings_req_pressure_tip']='መገናኛ ሙሉ ፍላጎቱን የሚቀበልበትን ግፊት ወይም ከዚያ በላይ ያስገቡ። ከዝቅተኛው ግፊት መብለጥ አለበት። የዚህን ፕሮጀክት የግፊት መለኪያ ክፍል ይጠቀሙ። የEPANET ነባሪን ለመጠቀም ባዶ ይተዉት፣ እሱም ለUS የፍሰት መለኪያ ክፍሎች በpsi ነው፣ ለሌሎች ደግሞ በሜትር።';
$ec_lang['lpn_settings_pressure_exponent']='የግፊት ገላጭ';
$ec_lang['lpn_settings_pressure_exponent_tip']='ከዝቅተኛው ግፊት ምንም ፍሰት ከሌለበት ተነስቶ በሚያስፈልገው ግፊት ወደ ሙሉ ፍላጎት የሚወጣውን ኩርባ ገላጭ ያስገቡ።';
$ec_lang['lpn_result_delivered_demand']='የደረሰ ፍላጎት';
$ec_lang['lpn_result_delivered_demand_tip']='በግፊት በሚመራው የፍላጎት ሞዴል ይህ መገናኛ በትክክል የሚቀበለው ፍሰት። ግፊቱ ከሚያስፈልገው ግፊት በታች ሲሆን ከፍላጎቱ ያነሰ ነው።';
$ec_lang['lpn_result_demand_deficit']='የፍላጎት ጉድለት';
$ec_lang['lpn_result_demand_deficit_tip']='ግፊቱ ከሚያስፈልገው ግፊት በታች ስለሆነ የማይደርሰው በዚህ መገናኛ ላይ ያለ ፍላጎት።';
$ec_lang['lpn_pda_deficit_note']='ከፍላጎታቸው ያነሰ የሚቀበሉ መገናኛዎች፦ {n}።';
$ec_lang['lpn_diag_pda_pressures']='የሚያስፈልግ ግፊት ከዝቅተኛ ግፊት መብለጥ አለበት። አንዱን በቅንብሮች ውስጥ ይቀይሩ።';
$ec_lang['lpn_inp_drop_pressure_unit']='ይህ ፋይል ይህ ገጽ ለፍሰት መለኪያ ክፍሉ ከሚያነበው የተለየ የግፊት መለኪያ ክፍል ይገልጻል፣ እሱም ለUS ክፍሎች psi ነው፣ ለሌሎች ደግሞ ሜትር። በፋይሉ ውስጥ ያለው እያንዳንዱ ግፊት በዚያ መንገድ ይነበባል፣ ስለዚህ በውስጡ ያሉትን የቫልቭ ቅንብሮች፣ ኤሚተሮች እና በግፊት የሚመሩ ገደቦች ያረጋግጡ። መስመሩ ተቀምጧል እና ተመልሶ ይጻፋል።';

// Map > Screenshot (Tom, 2026-10-05): a snipping tool that re-draws the dragged map area larger than its screen size (3x unless the Screenshot box says otherwise).
$ec_lang['lpn_screenshot_menu']='ስክሪንሾት';
$ec_lang['lpn_screenshot_tip']='በሚጎትቱት የካርታ አካባቢ ላይ ከማያ ገጹ የላቀ ጥራት ያለው ሥዕል ያንሱ። ምልክት ያድርጉበት፣ ከዚያ በቅዳ አዝራሩ ወደ ሪፖርት ይቅዱት። ሙሉውን ካርታ ለማንሳት ሳይጎትቱ ጠቅ ያድርጉ።';
$ec_lang['lpn_screenshot_hint']='በካርታው ላይ አራት ማዕዘን ይጎትቱ፣ ወይም ለሙሉ ካርታ ይጫኑ። Esc ይሰርዛል።';
$ec_lang['lpn_screenshot_copied']='ስክሪንሾት ተቀድቷል።';
$ec_lang['lpn_screenshot_saved']='ክሊፕቦርዱ እዚህ አይገኝም፣ ስለዚህ ስክሪንሾቱ እንደ PNG ፋይል ወርዷል።';
$ec_lang['lpn_screenshot_no_basemap']='የመንገድ ካርታው ወይም የሳተላይት ምስሉ ሊካተት አልቻለም።';
$ec_lang['lpn_screenshot_failed']='ስክሪንሾቱ ሊሠራ አልቻለም።';
$ec_lang['lpn_snip_hint_free']='ለመቁረጥ በቦታው ዙሪያ ይጎትቱ፣ ወይም ለሙሉ ካርታ ይጫኑ። Esc ይሰርዛል።';
$ec_lang['lpn_snip_tip_rect']='አራት ማዕዘን ቁረጥ (S)';
$ec_lang['lpn_snip_tip_free']='በነጻ እጅ የተሳለ ቅርጽ ቁረጥ (S)';
$ec_lang['lpn_snip_tip_mode']='የመቁረጫ ቅርጽ';
$ec_lang['lpn_snip_tip_map']='የሙሉ ካርታው ስክሪንሾት';
$ec_lang['lpn_snip_tip_pen']='እስክሪብቶ';
$ec_lang['lpn_snip_tip_eraser']='መሰረዣ፦ ለማስወገድ ጭረትን ይጫኑ (E)';
$ec_lang['lpn_snip_tip_undo']='ቀልብስ (Ctrl+Z)';
$ec_lang['lpn_snip_tip_redo']='ድገም (Ctrl+Y)';
$ec_lang['lpn_snip_tip_copy']='ቅዳ (Ctrl+C)';
$ec_lang['lpn_screenshot_scale_tip']='የሥዕሉ መጠን በስክሪኑ ላይ ካለው ቦታ እጥፍ። ትልቁ የበለጠ ጥርት ያለ ነው፣ ፋይሉንም ትልቅ ያደርገዋል።';
$ec_lang['lpn_prop_label_unit']='{label} ({unit})';
$ec_lang['lpn_prop_label_symbol_unit']='{label}, {symbol} ({unit})';
$ec_lang['lpn_prop_label_symbol']='{label}, {symbol}';
$ec_lang['lpn_guide_page_open']='መተግበሪያውን ክፈት';
$ec_lang['lpn_guide_page_desc']='የ{name} የተጠቃሚ መመሪያ፦ ለእያንዳንዱ ምዕራፍ አንድ ገጽ፣ ከካርታውና ከንብረቶች እስከ ሁኔታዎች፣ የእሳት ፍሰት ትንተና እና የወሳኝነት ትንተና ድረስ።';
$ec_lang['lpn_guide_page_what']='{name} የውሃ ማሰራጫ መረቦችን ለመቅረጽ የሚያገለግል፣ የEPANET ማራዘሚያ የሆነ ነጻ የድር መተግበሪያ ነው።';
$ec_lang['lpn_guide_page_missing']='እንዲህ ያለ ምዕራፍ የለም። ምዕራፎቹ ከታች ተዘርዝረዋል።';
$ec_lang['lpn_guide_text_demands_box']='የተመረጠውን መገናኛ የፍላጎት ምድቦች፣ ለእያንዳንዱ አንድ ረድፍ፣ ከእያንዳንዱ ምድብ መሠረታዊ ፍላጎትና የፍላጎት ስርዓት ጋር ይዘረዝራል። የመደመር ቁልፍ ምድብ ይጨምራል። ከአንድ በላይ ምድብ ሲኖር፣ በንብረቶች ውስጥ ያለው መሠረታዊ ፍላጎት ድምራቸው ሲሆን ለማንበብ ብቻ ነው። በመገናኛው ላይ የተጠቃለሉ ደንበኞች ከፍላጎታቸው ጋር ተዘርዝረዋል። በሁኔታ ውስጥ፣ አርትዖት የራስ ዋጋ ነው፣ መሠረትም አይቀየርም።';
$ec_lang['lpn_guide_scn_move_term']='በሁኔታዎች መካከል ማንቀሳቀስ ወይም ማዋሃድ';
$ec_lang['lpn_guide_scn_move_def']='<p>አካላትን ከአንድ ሁኔታ ወደ ሌላ ለማንቀሳቀስ ወይም ለማዋሃድ፣ ሠንጠረዛቸውን ይክፈቱ፣ በቀኝ ጠቅታ ምናሌ <strong>ሁኔታዎችን አሳይ</strong> ይጠቀሙ፣ ከዚያ በእያንዳንዱ ሁኔታ ውስጥ <strong>ንቁ ነው</strong> የሚለውን መቀየሪያ እና <strong>የራስ ዋጋን አጽዳ</strong> እንደፈለጉ ያዘጋጁ።</p>';
$ec_lang['lpn_guide_cmp_byasset_def']='<p>ከሠንጠረዡ በታች፣ በ<strong>የአካል ዓይነት</strong> ውስጥ ለተመረጠው ዓይነት እያንዳንዱ አካል አንድ ረድፍ ያለው፣ በእያንዳንዱ ሁኔታ ውስጥ ለእያንዳንዱ ምልክት የተደረገበት ውጤት አንድ አምድ ያለው <strong>በአካል የውጤቶች ዝርዝር</strong> አለ፣ ለምሳሌ በመሠረት፣ ከፍተኛ ቀን እና ከፍተኛ ሰዓት ውስጥ በእያንዳንዱ መገናኛ ያለው ግፊት። ጠቅላላ የስራ ጊዜ ያለው ሁኔታ በማያ ገጹ ላይ ባለው የጊዜ ደረጃ ይወሰዳል፣ ወይም ስራው ቀደም ብሎ ከተጠናቀቀ በመጨረሻው የጊዜ ደረጃው፤ እያንዳንዱ ርዕስ የተነበበውን ጊዜ ያሳያል። መፍታት የማይቻል ሁኔታ ባዶ አምዶችን ይይዛል፣ ምክንያቱንም የሚገልጽ ማስታወሻ፤ ያልተሰባሰበ (converge ያላደረገ) ሁኔታ በርዕሶቹ ውስጥ (አልተሰባሰበም) ተብሎ ምልክት ይደረግበታል። ቅዳ ሠንጠረዡን በትር የተለዩ ጽሑፎች ሆኖ ወደ ክሊፕቦርድ ያስቀምጣል፣ ወደ ስፕሬድሺት ለመለጠፍ ዝግጁ። <strong>CSV አውርድ</strong> ተመሳሳዩን ሠንጠረዥ እንደ ፋይል ያስቀምጣል። ሁለቱም መለኪያ ክፍሎችን በርዕሶች ውስጥ፣ ቁጥሮችንም በሳጥኑ ውስጥ ከሚታየው ማጠጋጋት ውጪ ሙሉ በሙሉ ይይዛሉ። የፍሰት ምልክት ፈታው ለቧንቧው የገመተውን አቅጣጫ ብቻ ያሳያል፤ ከፈታው ውጭ ጠቃሚ የሚሆነው ፍሰት በሁኔታዎች መካከል አቅጣጫ መቀየሩን በዚህ ሠንጠረዥ ውስጥ ለማሳየት ብቻ ነው።</p>';
$ec_lang['lpn_guide_ff_dur_def']='<p>ፕሮጀክቱ የተራዘመ ጊዜ ማስመሰያ ሲኖረው፣ በ<strong>የተፈተነ የሪፖርት ደረጃ</strong> ስር <strong>በተወሰነ ጊዜ የሚቆይ እሳት</strong> ይምረጡ። <strong>የሚያስፈልግ የእሳት ፍሰት</strong> ከዚያ በካርታው ላይ በተመረጠው አንድ መገናኛ ላይ ይወሰዳል፣ <strong>እሳት የሚጀምርበት ጊዜ</strong> ላይ ይጀምራል፣ ለ<strong>የእሳት ቆይታ</strong> ይቆያል፤ ሁለቱም የስርዓቱ ጊዜ ደረጃ ሙሉ ብዜቶች ናቸው። ሙሉው ማስመሰያ በመረቡ ቅጂ ላይ ይሠራል፣ እሳት ከሌለው ተመሳሳይ ማስመሰያ ጋርም ይነጻጸራል። ማጠቃለያው መገናኛው በእሳቱ ጊዜ <strong>የሚያዝ ቀሪ ግፊት</strong>ን ይይዝ እንደሆነ፣ በየትኛውም ቦታ ያለውን ዝቅተኛ ግፊት፣ ማንኛውም ታንክ ባዶ ይሆን እንደሆነ፣ እና ስርዓቱ ከእሳቱ በኋላ ይመለስ እንደሆነ ይገልጻል። አንድ ሠንጠረዥ የእያንዳንዱን ታንክ ዝቅተኛ ደረጃ ይሰጣል፣ ሌላው ደግሞ በእሳቱ መገናኛ ላይ ያለውን ግፊት በእያንዳንዱ የሪፖርት ደረጃ ይሰጣል።</p>';
$ec_lang['lpn_ex_valves_title']='የቫልቭ ዓይነቶች፣ gpm (US)';
$ec_lang['lpn_ex_valves_desc']='በኮረብታ ጫፍ ላይ ያለ ማጠራቀሚያ በPBV በኩል ማዕከልን ይመግባል፣ PRV፣ PSV፣ FCV፣ TCV እና GPV ከእሱ ይወጣሉ፣ እያንዳንዳቸው በተፈታው መረብ ውስጥ ይቆጣጠራሉ። ጋሎን በደቂቃ፣ ከጫማና ኢንች ጋር።';
$ec_lang['lpn_ex_extension_si_title']='Johnson City ማራዘሚያ፣ L/s (SI)';
$ec_lang['lpn_ex_extension_si_desc']='የሙከራ ካሊብሬሽን ሁኔታዎች ያሉት የዋና ቧንቧ ማራዘሚያ ሞዴል። ያለው ስርዓት በJohnson City፣ Texas ውስጥ በሃይድራንት ፍሰት ሙከራ ላይ ተመሥርቶ እንደ ማጠራቀሚያና ፓምፕ ተቀርጿል። የ300 mm እና 200 mm ዋና ቧንቧ አዲስ ዑደት ከእሱ ጋር ተያይዟል። የእሳት ሃይድራንት መገናኛ በ14 m ቀሪ ግፊት 95 L/s ያደርሳል። ሊትር በሰከንድ፣ ከሜትርና ሚሊሜትር ጋር።';
$ec_lang['lpn_ex_extension_title']='Johnson City ማራዘሚያ፣ gpm (US)';
$ec_lang['lpn_ex_extension_desc']='የሙከራ ካሊብሬሽን ሁኔታዎች ያሉት የዋና ቧንቧ ማራዘሚያ ሞዴል። ያለው ስርዓት በJohnson City፣ Texas ውስጥ በሃይድራንት ፍሰት ሙከራ ላይ ተመሥርቶ እንደ ማጠራቀሚያና ፓምፕ ተቀርጿል። የ12 ኢንች እና 8 ኢንች ዋና ቧንቧ አዲስ ዑደት ከእሱ ጋር ተያይዟል። የእሳት ሃይድራንት መገናኛ በ20 psi ቀሪ ግፊት 1,500 gpm ያደርሳል። ጋሎን በደቂቃ፣ ከጫማና ኢንች ጋር።';
$ec_lang['lpn_ex_well_si_title']='Munday ጉድጓድና ታንክ፣ L/s (SI)';
$ec_lang['lpn_ex_well_si_desc']='በMunday፣ Texas ውስጥ ጉድጓድ፣ ፓምፕ፣ የመመለሻ መከላከያ ቫልቭ፣ ዑደት እና ከፍ ያለ ታንክ፣ ባለ24 ሰዓት የተራዘመ ጊዜ ማስመሰያና ለከፍተኛ ቀን እና ለከፍተኛ ሰዓት ሁኔታዎች። የእሳት ሃይድራንት መገናኛ በ14 m ቀሪ ግፊት 32 L/s ያደርሳል። ሊትር በሰከንድ፣ ከሜትርና ሚሊሜትር ጋር።';
$ec_lang['lpn_ex_well_title']='Munday ጉድጓድና ታንክ፣ gpm (US)';
$ec_lang['lpn_ex_well_desc']='በMunday፣ Texas ውስጥ ጉድጓድ፣ ፓምፕ፣ የመመለሻ መከላከያ ቫልቭ፣ ዑደት እና ከፍ ያለ ታንክ፣ ባለ24 ሰዓት የተራዘመ ጊዜ ማስመሰያና ለከፍተኛ ቀን እና ለከፍተኛ ሰዓት ሁኔታዎች። የእሳት ሃይድራንት መገናኛ በ20 psi ቀሪ ግፊት 500 gpm ያደርሳል። ጋሎን በደቂቃ፣ ከጫማና ኢንች ጋር።';
$ec_lang['lpn_result_status_cv']='CV';
$ec_lang['lpn_ovm_dot_clear_one']='ይህን የራስ ዋጋ ለማጽዳት ይጫኑ።';
$ec_lang['lpn_ovm_dot_alt']='ይህ የራስ ዋጋ በአማራጭ "{alternative}" ውስጥ ተቀምጧል።';
$ec_lang['lpn_ovm_dot_alt_shared']='ይህ የራስ ዋጋ በአማራጭ "{alternative}" ውስጥ ተቀምጧል፣ {list} ደግሞ ይጠቀሙበታል፣ ስለዚህ ማጽዳት ወይም ማርትዕ እነሱንም ይቀይራል።';
$ec_lang['lpn_ovm_dot_set_from']='ከ{name} የተወረሰ። በዚህ ሁኔታ ውስጥ የሚታየውን ዋጋ በመያዝ የራስ ዋጋ ለማድረግ ይጫኑ።';
$ec_lang['lpn_morph_vertex']='መታጠፊያ';
$ec_lang['lpn_morph_vertex_base']='መገናኛ ወደ መታጠፊያ መቀየር የሚቻለው በመሠረት ውስጥ ብቻ ነው፣ ምክንያቱም የቧንቧ መታጠፊያዎች በእያንዳንዱ ሁኔታ ተመሳሳይ ናቸው።';
$ec_lang['lpn_morph_vertex_base_ask']='መገናኛ ወደ መታጠፊያ መቀየር የሚቻለው በመሠረት ውስጥ ብቻ ነው፣ ምክንያቱም የቧንቧ መታጠፊያዎች በእያንዳንዱ ሁኔታ ተመሳሳይ ናቸው። ወደ መሠረት ተቀይሮ ይቀየር?';
$ec_lang['lpn_morph_vertex_switch']='ወደ መሠረት ቀይር እና ዓይነት ቀይር';
$ec_lang['lpn_morph_vertex_type']='{id} ወደ መታጠፊያ አልተቀየረም፦ መታጠፊያ ሊሆን የሚችለው መገናኛ ብቻ ነው።';
$ec_lang['lpn_morph_vertex_links']='{id} ወደ መታጠፊያ አልተቀየረም፦ {n} ቧንቧዎችን ያገናኛል፣ መታጠፊያ ደግሞ የአንድ ቧንቧ ብቻ ነው፣ ስለዚህ መገናኛ በትክክል ሁለት ማገናኘት አለበት።';
$ec_lang['lpn_morph_vertex_kind']='{id} ወደ መታጠፊያ አልተቀየረም፦ ፓምፕ ወይም ቫልቭ ተገናኝቶበታል፣ መታጠፊያ ደግሞ የቧንቧ ብቻ ነው።';
$ec_lang['lpn_morph_vertex_loop']='{id} ወደ መታጠፊያ አልተቀየረም፦ ሁለቱ ቧንቧዎቹ ከተመሳሳይ ሌላ መገናኛ ጋር ይያያዛሉ፣ አንድ ቧንቧ ደግሞ በተመሳሳይ መገናኛ ሊጀምርና ሊያልቅ አይችልም።';
$ec_lang['lpn_morph_vertex_demand']='{id} ወደ መታጠፊያ አልተቀየረም፦ ፍላጎት ወይም የኤሚተር ቅንጅት አለው፣ መታጠፊያ ግን የለውም። መጀመሪያ ወደ 0 ያዘጋጁዋቸው።';
$ec_lang['lpn_morph_vertex_customers']='{id} ወደ መታጠፊያ አልተቀየረም፦ ደንበኞች ተገናኝተውበታል፣ መታጠፊያ ግን የለውም።';
$ec_lang['lpn_morph_vertex_text']='{id} ወደ መታጠፊያ አልተቀየረም፦ ጽሑፍ ተያይዞበታል።';
$ec_lang['lpn_morph_vertex_pipes']='{id} ወደ መታጠፊያ አልተቀየረም፦ ሁለቱ ቧንቧዎቹ በዲያሜትር ወይም በሻካሪነት ይለያያሉ፣ አንድ ቧንቧ ደግሞ ሁለቱንም መያዝ አይችልም።';
$ec_lang['lpn_morph_vertex_own']='{id} ወደ መታጠፊያ አልተቀየረም፦ የራሱ ከፍታ፣ ተለጣፊ፣ መግለጫ ወይም ሌላ ውሂብ አለው፣ መታጠፊያ ግን የለውም። መጀመሪያ ያንን ውሂብ ያጽዱ።';
$ec_lang['lpn_morph_vertex_clear_both']='በ{id} ላይ ከፍታ {elev} እና ፍላጎቶች {demands} ይጽዱ?';
$ec_lang['lpn_morph_vertex_clear_elev']='በ{id} ላይ ከፍታ {elev} ይጽዳ?';
$ec_lang['lpn_morph_vertex_clear_demand']='በ{id} ላይ ፍላጎቶች {demands} ይጽዱ?';
$ec_lang['lpn_morph_vertex_clear_quality']='በ{id} ላይ የመነሻ ጥራት {quality} ይጽዳ?';
$ec_lang['lpn_morph_vertex_clear_also']='የመነሻ ጥራት {quality} ደግሞ ይጸዳል።';
$ec_lang['lpn_morph_vertex_done']='{n} ወደ መታጠፊያዎች ተቀየረ። በእያንዳንዳቸው ላይ ሁለቱ ቧንቧዎች አሁን አንድ ቧንቧ ናቸው፣ ይህም የመጀመሪያው መለያና ዋጋዎች ይዞ ይቆያል።';
$ec_lang['lpn_calc_hint']='“በራስ-ሰር እንደገና አስላ” ሲበራ ይህ ትዕዛዝ አያስፈልግም።';
$ec_lang['lpn_calc_hint_mute']='ይህንን እንደገና አታሳይ';
$ec_lang['lpn_replace_selected_only']='የተመረጡትን አካላት ብቻ';
$ec_lang['lpn_dxf_note_headloss']='የሄድ ኪሳራ ቀመር፦ {formula} ({code})። ROUGHNESS የዚያ ቀመር የሻካሪነት ኮፊሸንት ነው።';
$ec_lang['lpn_dxf_note_demand_multiplier']='የፍላጎት ማባዣ፦ {n}።';
$ec_lang['lpn_dxf_sections_header']='የዚህ መረብ EPANET ክፍሎች፦ ስርዓቶች፣ መቆጣጠሪያዎች፣ ህጎች፣ ጊዜዎች፣ አማራጮች እና ብሎኮች ሊይዟቸው የማይችሉ ሌሎች ቅንብሮች። DXF ሲገባ EPANET++ ይህንን ጽሑፍ መልሶ ያነባል። ይህንን ጽሑፍ ማንቀሳቀስ ወይም ንብርብሩን ማቀዝቀዝ ይችላሉ፤ በንብርብር {layer} ላይ ያቆዩት።';
$ec_lang['lpn_dxf_curve_points']='የፓምፕ ሄድ ኩርባ ነጥቦች (ፍሰት፣ ሄድ)';
$ec_lang['lpn_file_import_msx']='የEPANET-MSX ፋይል…';
$ec_lang['lpn_file_import_msx_tip']='የEPANET-MSX ፋይል (.msx) ከዚህ ፕሮጀክት ጋር ያያይዙ፣ ወይም አስቀድሞ የተያያዘውን ያሳዩ። ከፕሮጀክቱ ጋር ይቀመጣል፣ ሳይቀየር ተመልሶ ይጻፋል፣ በቅንብሮች ውስጥ በተመረጠው ፈታች በተራዘመ ጊዜ ማስመሰያ ውስጥ ይሠራል።';
$ec_lang['lpn_file_export_item_msx']='የEPANET-MSX ፋይል…';
$ec_lang['lpn_file_export_msx_tip']='የተያያዘውን የEPANET-MSX ፋይል ልክ እንደገባ ያውርዱ።';
$ec_lang['lpn_msx_report_heading']='የተያያዘ {file}';
$ec_lang['lpn_msx_report_kept']='ይህ የEPANET-MSX ፋይል ከፕሮጀክቱ ጋር ይቀመጣል፣ የEPANET-MSX ፋይል ሲላክም ሳይቀየር ተመልሶ ይጻፋል። የውሃ ጥራት በቅንብሮች፣ ስሌት፣ ጥራት ስር ወደ ብዙ ዝርያ (EPANET-MSX) ተዘጋጅቷል፣ ስለዚህ የተራዘመ ጊዜ ማስመሰያ በፋይሉ ውስጥ ያለውን እያንዳንዱን ዝርያ ይሠራል።';
$ec_lang['lpn_msx_report_species']='በፋይሉ ውስጥ ያሉ ዝርያዎች፦ {list}።';
$ec_lang['lpn_msx_report_no_species']='በፋይሉ ውስጥ ምንም ዝርያ አልተዘረዘረም።';
$ec_lang['lpn_msx_too_big']='{file} በአሳሽ ማከማቻ ውስጥ ለመያዝ በጣም ትልቅ ነው፣ ስለዚህ አልተያያዘም።';
$ec_lang['lpn_msx_report_missing']='በፋይሉ ውስጥ ያሉ ይህ መረብ የሌላቸው መለያዎች፦ {ids}።';
$ec_lang['lpn_msx_not_msx']='{file} የEPANET-MSX ፋይል አይመስልም፦ [SPECIES] ክፍል የለውም።';
$ec_lang['lpn_msx_attached_heading']='የተያያዘ የEPANET-MSX ፋይል፦ {file}';
$ec_lang['lpn_msx_removed']='{file} ከዚህ ፕሮጀክት ተወግዷል።';
$ec_lang['lpn_quality_msx']='ብዙ ዝርያ (EPANET-MSX)';
$ec_lang['lpn_quality_msx_species']='ዝርያ';
$ec_lang['lpn_quality_msx_species_tip']='የካርታ ቀለሞች፣ የሠንጠረዦች ፓነል እና የግራፍ ፓነል የሚያሳዩት የEPANET-MSX ዝርያ። በፋይሉ ውስጥ ያለው እያንዳንዱ ዝርያ በተመሳሳይ ስራ ይሰላል፣ ስለዚህ ይህንን መቀየር አዲስ ስራ አያስፈልገውም። ዋጋዎች EPANET-MSX ፋይሉ በሚገልጻቸው መለኪያ ክፍሎች ናቸው፦ ለጅምላ ዝርያ በሊትር ክብደት፣ ለግድግዳ ዝርያ በአንድ ስፋት ክብደት።';
$ec_lang['lpn_quality_msx_none']='ከዚህ ፕሮጀክት ጋር የተያያዘ የEPANET-MSX ፋይል የለም። በፋይል፣ አስገባ፣ መረብ፣ የEPANET-MSX ፋይል ያያይዙ።';
$ec_lang['lpn_result_msx_tip']='የዚህ የEPANET-MSX ዝርያ ዋጋ፣ በተመረጠው ፈታች የተሰላ፣ EPANET-MSX ፋይሉ በሚገልጻቸው መለኪያ ክፍሎች። ለግንኙነት በግንኙነቱ ላይ ያለው አማካይ ነው።';
$ec_lang['lpn_inpup_ask_title']='{file} አስገባ';
$ec_lang['lpn_inpup_lead']='ይህን የEPANET ፋይል የት እንደሚያስገቡ ይምረጡ፦ ወደ አዲስ ፕሮጀክት፣ ወይም ወደዚህ ፕሮጀክት።\n\nሲገባ አካሎች በመለያ ይጣጣማሉ። በሚጣጣሙ አካሎች ላይ ዋጋዎች ይቀየራሉ፣ በፋይሉ ውስጥ ብቻ የሚገኙ አካሎች ይጨመራሉ፣ በዚህ ፕሮጀክት ውስጥ ብቻ የሚገኙ አካሎች ሳይቀየሩ ይቀራሉ።';
$ec_lang['lpn_inpup_how']='በዚህ ፕሮጀክት ውስጥ አካሎች በመለያ ይጣጣማሉ። በሚጣጣሙ አካሎች ላይ ዋጋዎች ይቀየራሉ፣ በፋይሉ ውስጥ ብቻ የሚገኙ አካሎች ይጨመራሉ፣ በዚህ ፕሮጀክት ውስጥ ብቻ የሚገኙ አካሎች ሳይቀየሩ ይቀራሉ።';
$ec_lang['lpn_inpup_base_note']='መሠረትን መምረጥ የትኛውንም የሁኔታ የራስ ዋጋ አያጸዳም።';
$ec_lang['lpn_inpup_btn_new']='አዲስ ፕሮጀክት';
$ec_lang['lpn_inpup_btn_project']='ይህ ፕሮጀክት፣ {project}';
$ec_lang['lpn_inpup_btn_scenario']='{scenario}፣ አሁን ክፍት';
$ec_lang['lpn_inpup_btn_newscn']='አዲስ ሁኔታ፣ የ{parent} ልጅ';
$ec_lang['lpn_inpup_newscn_name']='ስም፣ አዲስ ሁኔታ ከመረጡ';
$ec_lang['lpn_inpup_new_scn']='ሁኔታ {scenario} ተፈጠረ፣ የ{parent} ልጅ፣ ተከፈተም።';
$ec_lang['lpn_inpup_btn_newscn_basic']='አዲስ ሁኔታ';
$ec_lang['lpn_inpup_new_scn_basic']='ሁኔታ {scenario} ተፈጠረ፣ ተከፈተም።';
$ec_lang['lpn_inpup_new_none']='ምንም ሁኔታ አልተፈጠረም።';
$ec_lang['lpn_survey_where_title']='የተቀየሱ ነጥቦችን አስገባ';
$ec_lang['lpn_survey_where_lead']='እያንዳንዱ የተቀየሰ ቦታ ነጥብ ይሆናል። ነጥቦቹ የት እንደሚሄዱ ይምረጡ።';
$ec_lang['lpn_survey_where_note']='በሁኔታ ውስጥ፣ ነጥቦቹ በመሠረት ንቁ አይደሉም፣ እዚያ ብቻ ንቁ ናቸው። መሠረትን መምረጥ ወደ መሠረት ይጨምራቸዋል፣ ስለዚህ እያንዳንዱ ሁኔታ ይወርሳቸዋል።';
$ec_lang['lpn_inpup_title']='ከEPANET ፋይል አዘምን';
$ec_lang['lpn_gjup_lead']='ይህን የGeoJSON ፋይል የት እንደሚያስገቡ ይምረጡ፦ ወደ አዲስ ፕሮጀክት፣ ወይም ወደዚህ ፕሮጀክት።\n\nሲገባ አካሎች በመለያ ይጣጣማሉ። በሚጣጣሙ አካሎች ላይ ዋጋዎች ይቀየራሉ፣ በፋይሉ ውስጥ ብቻ የሚገኙ አካሎች ይጨመራሉ፣ በዚህ ፕሮጀክት ውስጥ ብቻ የሚገኙ አካሎች ሳይቀየሩ ይቀራሉ።';
$ec_lang['lpn_gjup_title']='ከGeoJSON ፋይል አዘምን';
$ec_lang['lpn_gjup_h_notes']='የማስገባት ማስታወሻዎች';
$ec_lang['lpn_inpup_heading']='{file} ወደ {project} {scenario} ውስጥ ገብቷል';
$ec_lang['lpn_inpup_counts']='የተቀየሩ ዋጋዎች ({n})፣ በአካላት ላይ ({m})። የተጨመሩ አካላት ({a})። ፋይሉ የማይይዛቸው የተያዙ አካላት ({k})።';
$ec_lang['lpn_inpup_undo']='ቀልብስ ሁሉንም በአንድ ደረጃ ይመልሳል።';
$ec_lang['lpn_inpup_nothing']='በፋይሉ ውስጥ ካለ አካል ጋር እዚህ የሚጣጣም እያንዳንዱ ዋጋ በ{scenario} ውስጥ አስቀድሞ ተመሳሳይ ነው።';
$ec_lang['lpn_inpup_status']='{file} ወደ {project} {scenario} ውስጥ ገብቷል። የተቀየሩ ዋጋዎች ({n})። የተጨመሩ አካላት ({a})።';
$ec_lang['lpn_inpup_h_changed']='የተቀየሩ ዋጋዎች';
$ec_lang['lpn_inpup_row']='{id}፣ {property}፦ {old} ወደ {new}';
$ec_lang['lpn_inpup_more']='{n} ተጨማሪ';
$ec_lang['lpn_inpup_blank']='ባዶ';
$ec_lang['lpn_inpup_h_added']='የተጨመሩ አካላት';
$ec_lang['lpn_inpup_h_kept']='የተያዙ፣ በፋይሉ ውስጥ የሌሉ';
$ec_lang['lpn_inpup_h_na']='ያልተተገበሩ';
$ec_lang['lpn_inpup_na_general']='ፋይሉ {items} ደግሞ ይዟል። አልተተገበሩም።';
$ec_lang['lpn_inpup_na_type']='ፋይሉ ለእነዚህ አካላት የተለየ ዓይነት ይገልጻል፣ ስለዚህ ከዋጋዎቻቸው አንዳቸውም አልተቀየሩም፦ {ids}';
$ec_lang['lpn_inpup_na_owned']='የቧንቧ ዓይነቱ የእነዚህን ቧንቧዎች አንዳንድ ዋጋዎች ይገልጻል፣ ስለዚህ እነዚያ ዋጋዎች አልተቀየሩም፦ {ids}';
$ec_lang['lpn_inpup_na_roughness']='ሻካሪነት አልተተገበረም፣ ምክንያቱም ይህ ፕሮጀክት የዳርሲ-ዋይስባኽ ቀመርን ይጠቀማል፣ በዚያ ጊዜ ሻካሪነት አይነጻጸርም።';
$ec_lang['lpn_inpup_na_geo']='በፋይሉ ውስጥ ብቻ ያሉ አካላት ({n}) አልተጨመሩም፣ ምክንያቱም ፋይሉና ይህ ፕሮጀክት የተለያዩ የመጋጠሚያ ስርዓቶችን ይጠቀማሉ።';
$ec_lang['lpn_inpup_na_refs']='እነዚህ የተጨመሩ አካላት ይህ ፕሮጀክት የሌለውን ስርዓት ወይም ኩርባ ያመለክታሉ፣ ስለዚህ ማጣቀሻው ተትቷል፦ {ids}';
$ec_lang['lpn_inpup_na_msx']='ከዚህ ፋይል ጋር የተመረጠው .msx ፋይል አልተነበበም። ከዚህ ፕሮጀክት ጋር ለማያያዝ ብቻውን ይምረጡት።';
$ec_lang['lpn_inpup_refused_heading']='በ{project} ውስጥ ምንም አልተቀየረም።';
$ec_lang['lpn_inpup_refused_lead']='የፋይሉ መለኪያ ክፍሎች ከዚህ ፕሮጀክት መለኪያ ክፍሎች ይለያያሉ፣ ይህ ገጽም በፋይል ውስጥ ያሉ ቁጥሮችን አይቀይርም። ፋይሉን እንደ አዲስ ፕሮጀክት ያስገቡ፣ ወይም ተመሳሳይ መለኪያ ክፍሎችን የሚጠቀም ፕሮጀክት ይክፈቱ።';
$ec_lang['lpn_inpup_unit_row']='{family}፦ ፋይሉ {file} ይጠቀማል፣ ይህ ፕሮጀክት ደግሞ {project} ይጠቀማል።';
$ec_lang['lpn_inpup_method_row']='የሄድ ኪሳራ ቀመር፦ ፋይሉ {file} ይጠቀማል፣ ይህ ፕሮጀክት ደግሞ {project} ይጠቀማል።';
$ec_lang['lpn_inpup_refused_lead_formula']='የፋይሉ የሄድ ኪሳራ ቀመር ከዚህ ፕሮጀክት ቀመር ይለያል፣ ይህ ገጽም የሻካሪነት ዋጋዎችን አይቀይርም። ፋይሉን እንደ አዲስ ፕሮጀክት ያስገቡ፣ ወይም ተመሳሳይ ቀመር የሚጠቀም ፕሮጀክት ይክፈቱ።';
$ec_lang['lpn_inpup_refused_lead_both']='የፋይሉ መለኪያ ክፍሎችና የሄድ ኪሳራ ቀመር ከዚህ ፕሮጀክት ይለያያሉ፣ ይህ ገጽም በፋይል ውስጥ ያሉ ቁጥሮችን አይቀይርም። ፋይሉን እንደ አዲስ ፕሮጀክት ያስገቡ፣ ወይም ተመሳሳይ መለኪያ ክፍሎችና ቀመር የሚጠቀም ፕሮጀክት ይክፈቱ።';
$ec_lang['lpn_inpup_failed']='ዝመናው ሳይጠናቀቅ ቆሟል፣ ስለዚህ በ{project} ውስጥ ምንም አልተቀየረም። ለመክፈት ፋይሉን እንደ አዲስ ፕሮጀክት ያስገቡ። ምክንያት፦ {reason}';
$ec_lang['lpn_inpup_i_positions']='የነባር አካላት ቦታዎች';
$ec_lang['lpn_inpup_i_connections']='ግንኙነቶች';
$ec_lang['lpn_inpup_i_descriptions']='መግለጫዎች';
$ec_lang['lpn_inpup_i_patterns']='ስርዓቶች';
$ec_lang['lpn_inpup_i_curves']='ኩርባዎች';
$ec_lang['lpn_inpup_i_controls']='መቆጣጠሪያዎች';
$ec_lang['lpn_inpup_i_rules']='ህጎች';
$ec_lang['lpn_inpup_i_options']='አማራጮች';
$ec_lang['lpn_roughness_method_note']='⚠ ለ{method} ከመደበኛው ክልል ውጪ ሻካሪነት ያላቸው ቧንቧዎች፦ {n}። ዋጋዎቹ አልተቀየሩም፣ ለሌላ የግጭት ዘዴም የገቡ ሊሆኑ ይችላሉ።';
$ec_lang['lpn_field_cv_tip']='ይህ ቧንቧ እንደ መመለሻ መከላከያ ቫልቭ ውሃን ከመነሻ ነጥቡ ወደ መድረሻ ነጥቡ ብቻ ያሳልፋል። ፍሰቱ ሊገለበጥ ከሆነ፣ እንደገና ወደ ፊት መፍሰስ እስኪችል ድረስ ቧንቧው ይዘጋል። EPANET ይህንን ሁኔታ CV ይለዋል።';
$ec_lang['lpn_theme_hc']='ከፍተኛ ንፅፅር';
$ec_lang['lpn_theme_amber']='አምበር';
$ec_lang['lpn_theme_green']='አረንጓዴ';
$ec_lang['lpn_theme_platinum']='ፕላቲነም';
$ec_lang['lpn_theme_rounded']='ክብ ጠርዝ';
$ec_lang['lpn_theme_desktop']='ዴስክቶፕ';
$ec_lang['lpn_theme_newspaper']='ጋዜጣ';
$ec_lang['lpn_theme_arcade']='አርኬድ';
$ec_lang['lpn_theme_space']='ህዋ';
$ec_lang['lpn_theme_prairie']='ሜዳ';
$ec_lang['lpn_ovl_clear_same']='ከተወረሰው ጋር እኩል የሆኑ የራስ ዋጋዎችን አጽዳ';
$ec_lang['lpn_ovl_clear_same_ask']='የ{name} ከተወረሰው ዋጋ ጋር እኩል የሆኑ የራስ ዋጋዎች (በጠቅላላው {n}) ይጽዱ? እያንዳንዱ ዋጋ እንደነበረ ይቆያል፣ እንደገናም ይወረሳል። ቀልብስ ይህንን ይመልሳል።';
$ec_lang['lpn_settings_held_item']='{setting}፦ {restores}';
$ec_lang['lpn_ovm_restores']='አጽዳ {value} ይመልሳል፣ {source}።';
$ec_lang['lpn_settings_held_from']='በ{parent} ውስጥ ያለው ዋጋ';
$ec_lang['lpn_settings_held_default']='ነባሪው';
$ec_lang['lpn_settings_held_none']='ጽሑፍ የለም';
$ec_lang['lpn_dem_scenario']='እዚህ የተጻፉ ከፍታዎች በሁኔታ {scenario} ውስጥ የራስ ዋጋዎች ናቸው።';
$ec_lang['lpn_dem_base']='እዚህ የተጻፉ ከፍታዎች ወደ መሠረት ይገባሉ፣ ስለዚህ ከፍታን የራስ ዋጋ ያልሰጡ ሁሉም ሁኔታዎች ይወርሷቸዋል።';
$ec_lang['lpn_settings_grp_size']='መጠን';
$ec_lang['lpn_settings_grp_angle']='ማዕዘን';
$ec_lang['lpn_settings_grp_zoom']='ማጉላት';
$ec_lang['lpn_settings_grp_positions']='ቦታዎች';
$ec_lang['lpn_settings_grp_thematic']='ጭብጥ';
$ec_lang['lpn_time_run_unbalanced']='ያልተመጣጠኑ የጊዜ ደረጃዎች ({n})።';
$ec_lang['lpn_time_run_warnings']='ማስጠንቀቂያዎች ({n})።';
$ec_lang['lpn_time_run_see_report']='{report} ይመልከቱ።';
$ec_lang['lpn_scncmp_progress']='ሁኔታ {done} ከ{total} በመፈታት ላይ…';
$ec_lang['lpn_scncmp_stopped']='ከ{total} ሁኔታዎች {done} ከተፈታ በኋላ ቆሟል። ከታች ያሉት ውጤቶች አስቀድመው የተጠናቀቁት ናቸው።';
$ec_lang['lpn_scnres_title']='በአካል የውጤቶች ዝርዝር';
$ec_lang['lpn_scnres_col']='{quantity} ({unit})፣ {scenario}';
$ec_lang['lpn_scnres_none']='ለማሳየት ቢያንስ አንድ ውጤት ምልክት ያድርጉ።';
$ec_lang['lpn_scnres_empty']='ይህ ፕሮጀክት ከእነዚህ አካላት ምንም የለውም።';
$ec_lang['lpn_scnres_time_note']='ጠቅላላ የስራ ጊዜ ያለው ሁኔታ በማያ ገጹ ላይ ባለው የጊዜ ደረጃ፣ {time}፣ ወይም ስራው ቀደም ብሎ ከተጠናቀቀ በመጨረሻው የጊዜ ደረጃው ይነበባል። እያንዳንዱ ርዕስ የተነበበውን ጊዜ ያሳያል።';
$ec_lang['lpn_scnres_at_time']='({time})';
$ec_lang['lpn_scnres_steady']='(የተረጋጋ ሁኔታ)';
$ec_lang['lpn_scnres_not_converged']='(አልተሰባሰበም)';
$ec_lang['lpn_scnres_not_converged_note']='በ{mark} ምልክት የተደረገበት አምድ ፈቺው ሳይሰባሰብ ከመቆሙ በፊት የደረሰባቸውን የመጨረሻ ውጤቶች ያሳያል።';
$ec_lang['lpn_scnres_failed']='{scenario} መፍታት አልተቻለም፣ ስለዚህ አምዶቹ ባዶ ናቸው። {why}';
$ec_lang['lpn_scnres_flow_tip']='የፍሰት ምልክት የፈቺው ውስጣዊ የአቅጣጫ ምልክት ነው። ፍሰት በሁኔታዎች መካከል አቅጣጫ መቀየሩን እዚህ ከማሳየት ውጪ ከፈቺው ውጭ ጥቅም የለውም።';
$ec_lang['lpn_scnres_stale']='እንደገና አስላ ጠፍቷል፣ ስለዚህ በካርታው ላይና በሠንጠረዦች ፓነል ውስጥ ያሉት ውጤቶች ከቀድሞ መፍትሄ ናቸው። እዚህ ያሉት የ{scenario} አምዶች ከአሁኑ ግብዓቶች የተፈቱ ናቸው፣ ከእነሱ ሊለያዩም ይችላሉ።';
$ec_lang['lpn_report_copy_html']='HTML ቅዳ';
$ec_lang['lpn_demand_cats']='ፍላጎት፦ ምድቦች';
$ec_lang['lpn_demand_total_tip']='በዚህ መገናኛ ላይ ያሉ የሁሉም የፍላጎት ምድቦች መሠረታዊ ፍላጎቶች ድምር። ምድብን ለመቀየር የፍላጎት ምድቦች ሳጥንን ይክፈቱ።';
$ec_lang['lpn_when']='የተፈተነ የሪፖርት ደረጃ';
$ec_lang['lpn_when_now']='በማያ ገጹ ላይ ያለው የሪፖርት ደረጃ';
$ec_lang['lpn_when_hour']='የተመረጠ የሪፖርት ደረጃ';
$ec_lang['lpn_when_minp']='ዝቅተኛው ግፊት ያለበት የሪፖርት ደረጃ';
$ec_lang['lpn_when_all']='እያንዳንዱ የሪፖርት ደረጃ፣ የከፋው ሁኔታ';
$ec_lang['lpn_when_step']='የሪፖርት ደረጃ';
$ec_lang['lpn_when_run']='ሙሉው ስራ';
$ec_lang['lpn_dur_option']='በተወሰነ ጊዜ የሚቆይ እሳት';
$ec_lang['lpn_dur_start']='እሳት የሚጀምርበት ጊዜ';
$ec_lang['lpn_dur_junction']='የእሳት መገናኛ';
$ec_lang['lpn_dur_junction_none']='ምንም አልተመረጠም። በካርታው ላይ አንድ መገናኛ ይምረጡ።';
$ec_lang['lpn_dur_junction_many']='ብዙ ተመርጠዋል። በካርታው ላይ አንድ መገናኛ ይምረጡ።';
$ec_lang['lpn_dur_length']='የእሳት ቆይታ';
$ec_lang['lpn_dur_length_tip']='ሰዓትና ደቂቃ፣ ለምሳሌ 2:00። የእሳት ፍሰቱ በካርታው ላይ በተመረጠው አንድ መገናኛ ላይ ከመነሻ ጊዜው ጀምሮ ለዚህ ያህል የሚወሰደው የሚያስፈልግ የእሳት ፍሰት ነው። ሙሉው የተራዘመ ጊዜ ማስመሰያ በመረቡ ቅጂ ላይ ይሠራል፣ እሳት ከሌለው ተመሳሳይ ስራ ጋርም ይነጻጸራል። መነሻውና ቆይታው የስርዓቱ ጊዜ ደረጃ ሙሉ ብዜቶች መሆን አለባቸው። በመጨረሻው የሪፖርት ደረጃ ላይ ምንም መገናኛ እሳት ከሌለው ስራ ከ0.14 psi (1 kPa) በላይ፣ ምንም ታንክ ደግሞ ከ0.3 ft (0.1 m) በላይ ካልተለየ ስርዓቱ እንደተመለሰ ይቆጠራል።';
$ec_lang['lpn_dur_no_junction']='ለእሳቱ አንድ መገናኛ ይምረጡ።';
$ec_lang['lpn_dur_bad_time']='መነሻውና ቆይታው የስርዓቱ ጊዜ ደረጃ፣ {step}፣ ሙሉ ብዜቶች መሆን አለባቸው፣ እሳቱም በስራው ውስጥ መጀመር አለበት።';
$ec_lang['lpn_dur_head']='የ{flow} የእሳት ፍሰት በመገናኛ {id} ላይ፣ ከ{start} እስከ {end}።';
$ec_lang['lpn_dur_holds']='✓ መገናኛ {id} በእሳቱ ጊዜ፣ ከ{residual} ቀሪ ግፊት በላይ፣ ቢያንስ {pressure} ይይዛል፣ በ{time}።';
$ec_lang['lpn_dur_shortfall']='⚠ ከ{flow} የእሳት ፍሰት {delivered} ብቻ በመገናኛ {id} ላይ በ{time} ይደርሳል፣ ስለዚህ ቀሪ ግፊቱ የዚያ እሳት ፈተና አይደለም።';
$ec_lang['lpn_dur_fails']='⚠ መገናኛ {id} በእሳቱ ጊዜ ወደ {pressure} ይወርዳል፣ ከ{residual} ቀሪ ግፊት በታች፣ በ{time}።';
$ec_lang['lpn_dur_lowest']='በየትኛውም ቦታ ያለው ዝቅተኛ ግፊት {pressure} ነው፣ በመገናኛ {id}፣ በ{time}።';
$ec_lang['lpn_dur_no_empty']='✓ ምንም ታንክ አይደርቅም።';
$ec_lang['lpn_dur_empties']='⚠ ታንክ {id} በ{time} ይደርቃል። ከዚያ ደረጃ ጀምሮ ያሉ ግፊቶች አይነበቡም።';
$ec_lang['lpn_dur_recovers']='✓ ስርዓቱ ከእሳቱ በኋላ ይመለሳል፦ በ{time}፣ በመጨረሻው የሪፖርት ደረጃ፣ ምንም መገናኛ እሳት ከሌለው ስራ ከ{pressure} በላይ፣ ምንም ታንክ ደግሞ ከ{level} በላይ አይለይም።';
$ec_lang['lpn_dur_not_back_tank']='⚠ በ{time}፣ በመጨረሻው የሪፖርት ደረጃ፣ ታንክ {id} እሳት ወደሌለበት ደረጃው አልተመለሰም። ልዩነቱ {level} ነው፣ የመቻቻል ወሰኑ {tolerance} ነው።';
$ec_lang['lpn_dur_not_back_junction']='⚠ በ{time}፣ በመጨረሻው የሪፖርት ደረጃ፣ መገናኛ {id} እሳት ወደሌለበት ግፊቱ አልተመለሰም። ልዩነቱ {pressure} ነው፣ የመቻቻል ወሰኑ {tolerance} ነው።';
$ec_lang['lpn_dur_recovery_to_end']='እሳቱ እስከ ስራው መጨረሻ ይቆያል፣ ስለዚህ ከእሱ በኋላ መመለስ አይገመገምም።';
$ec_lang['lpn_dur_recovery_cut']='ስራው ከመጨረሻው በፊት ቆሟል፣ ስለዚህ ከእሳቱ በኋላ መመለስ አይገመገምም።';
$ec_lang['lpn_dur_col_pressure']='በእሳት መገናኛው ላይ ያለ ግፊት';
$ec_lang['lpn_dur_col_nofire']='ያለ እሳት ያለ ግፊት';
$ec_lang['lpn_dur_col_low']='የደረሰበት ዝቅተኛ ደረጃ';
$ec_lang['lpn_col_level']='ደረጃ';
$ec_lang['lpn_dur_col_margin']='ከዝቅተኛው የውሃ ጥልቀት በላይ';
$ec_lang['lpn_dur_col_drop']='ከመነሻ ቅነሳ';
$ec_lang['lpn_dur_col_end']='በመጨረሻ ያለ ደረጃ';
$ec_lang['lpn_dur_col_end_nofire']='ያለ እሳት በመጨረሻ ያለ ደረጃ';
$ec_lang['lpn_crit_col_hours']='ከዝቅተኛው በታች ያሉ ሰዓቶች';
$ec_lang['lpn_crit_col_stopped']='ስራው የቆመበት';
$ec_lang['lpn_crit_col_empty']='ታንክ ይደርቃል';
$ec_lang['lpn_ds_run_note']='በሙሉ ስራው ላይ፣ በእያንዳንዱ የሪፖርት ደረጃ ተገምግሟል።';
$ec_lang['lpn_ds_limit_at']='ገዳቢ የሪፖርት ደረጃ፦ {time}።';
$ec_lang['lpn_ds_empties_at']='⚠ በ{m} የፍላጎት መጠን፣ ታንክ በ{time} ይደርቃል።';
$ec_lang['lpn_ds_lowest_at_time']='በ{m} የፍላጎት መጠን፣ ዝቅተኛው ግፊት {pressure} ነው፣ በመገናኛ {id}፣ በ{time}።';
$ec_lang['lpn_crit_run_note']='እያንዳንዱ መቋረጥ በሙሉ ማስመሰያው ላይ ተሠርቷል ({n} የሪፖርት ደረጃዎች)።';
$ec_lang['lpn_ff_working_steps']='በመስራት ላይ፦ የሪፖርት ደረጃ {step} ከ{steps}፣ መገናኛ {done} ከ{total}።';
$ec_lang['lpn_ff_col_hour']='ዝቅተኛ ፍሰት ያለበት ደረጃ';
$ec_lang['lpn_ds_col_hour']='ዝቅተኛ ግፊት ያለበት ደረጃ';
$ec_lang['lpn_ff_no_steps']='ታንክ በ{time} ይደርቃል፣ የመጀመሪያው የሪፖርት ደረጃ ሊፈተን ከመቻሉ በፊት፣ ስለዚህ ምንም ደረጃ አልተፈተነም።';
$ec_lang['lpn_ff_tank_empties']='ታንክ በ{time} ይደርቃል፤ ከዚያ ጀምሮ ያሉ ደረጃዎች አልተፈተኑም።';
$ec_lang['lpn_crit_col_lowest_tip']='ታንክ ከመድረቁ በፊት ብቻ ይነበባል። ከዚያ ደረጃ በኋላ ያለ ምንጭ የቀሩ መገናኛዎች ትርጉም የሌላቸው ግፊቶችን ሪፖርት ያደርጋሉ፤ ታንክ ይደርቃል አምድ ደረጃውን ይሰጣል።';
$ec_lang['lpn_crit_empty_note']='ዝቅተኛ ግፊቶች ታንክ ከመድረቁ በፊት ይነበባሉ። ከዝቅተኛው በታች ያሉ መገናኛዎች ከዚያ ደረጃ ጀምሮ ያለ ምንጭ የቀሩትን ያካትታሉ።';
$ec_lang['lpn_ff_at_step']='በሪፖርት ደረጃ {time} ተፈትኗል።';
$ec_lang['lpn_ff_at_minp']='በ{time} ተፈትኗል፣ ከተፈተኑት መገናኛዎች መካከል ዝቅተኛው ግፊት ያለበት የሪፖርት ደረጃ።';
$ec_lang['lpn_ff_at_all']='ከ{n} የሪፖርት ደረጃዎች የከፋው። እያንዳንዱ ረድፍ ለዚያ መገናኛ ዝቅተኛው ተገኝ ፍሰት ያለበትን ደረጃ ያሳያል።';
$ec_lang['lpn_ff_col_more']='ሌሎች ስንት';
$ec_lang['lpn_crit_col_unserved_peak']='ከፍተኛው ያልተሟላ ፍላጎት';
$ec_lang['lpn_file_import_dxfnet']='የDXF ፋይል…';
$ec_lang['lpn_file_import_dxfnet_tip']='ይህ ገጽ ከላከው የDXF ፋይል አዲስ ፕሮጀክት ይፍጠሩ። በC-WATR-MODL- በሚጀምሩ ንብርብሮች ላይ ያሉ ብሎኮችና ፖሊላይኖች ከባህሪያቸው ጋር ይነበባሉ። በሥዕሉ ላይ ያለ ሌላ ማንኛውም ነገር ይዘረዘራል እንጂ አይነበብም።';
$ec_lang['lpn_dxfnet_note_layer_foreign']='እነዚህ ንብርብሮች በ{prefix} አይጀምሩም፣ ስለዚህ በእነሱ ላይ ምንም አልተነበበም።';
$ec_lang['lpn_dxfnet_note_layer_unknown']='እነዚህ የንብርብር ስሞች በ{prefix} ይጀምራሉ ግን ይህ ገጽ የሚጽፈው የአካል ኮድ (NODE፣ LINK፣ RESV፣ TANK፣ PUMP፣ VALV ወይም CUST) እና ከዚያ አማራጭ አይከተላቸውም፣ ስለዚህ በእነሱ ላይ ምንም አልተነበበም።';
$ec_lang['lpn_dxfnet_note_alternative']='እነዚህ ንብርብሮች ከ{alt}፣ ከተነበበው፣ ሌላ አማራጭ ናቸው፣ ስለዚህ በእነሱ ላይ ምንም አልተነበበም።';
$ec_lang['lpn_dxfnet_note_alt_read']='ሥዕሉ BASE አማራጭ የለውም። አማራጭ {alt} ተነብቧል።';
$ec_lang['lpn_dxfnet_note_curve_differs']='እነዚህ ፓምፖች ሌላ ፓምፕ በተለያዩ ነጥቦች የሚጠቀምበትን የኩርባ መለያ ይገልጻሉ። የመጀመሪያው ኩርባ ተይዟል።';
$ec_lang['lpn_dxfnet_note_shapes']='እነዚህ ንብርብሮች ስዕሎችን ይይዛሉ፣ ይህ ማስገባት አያነብባቸውም። ለእነሱ አስገባ፣ ስዕሎች፣ የDXF ፋይል ይጠቀሙ።';
$ec_lang['lpn_dxfnet_note_entity_unread']='እነዚህ አካላት በንብርብራቸው ላይ ይህ ማስገባት የሚያነበው ዓይነት አይደሉም፣ ስለዚህ አልገቡም።';
$ec_lang['lpn_dxfnet_note_paper_space']='በወረቀት ቦታ ውስጥ ያሉ አካላት አልተነበቡም፦ {n}።';
$ec_lang['lpn_dxfnet_note_tag_unknown']='እነዚህ የባህሪ መለያዎች ይህ ገጽ ለብሎካቸው የሚጽፋቸው አይደሉም፣ ዋጋዎቻቸውም አልገቡም።';
$ec_lang['lpn_dxfnet_note_block_unknown']='እነዚህ ብሎኮች ይህ ገጽ ለንብርብራቸው የሚጽፈው ብሎክ አይደሉም፣ ስለዚህ አልገቡም።';
$ec_lang['lpn_dxfnet_note_bad_id']='እነዚህ ንጥሎች ባዶ፣ ከ31 ቁምፊዎች የሚረዝም፣ ወይም ክፍት ቦታ፣ ሰሚኮሎን ወይም የጥቅስ ምልክት የያዘ መለያ አላቸው፣ ስለዚህ አልገቡም።';
$ec_lang['lpn_dxfnet_note_dup_id']='እነዚህ መለያዎች ከአንድ ዓይነት ከአንድ በላይ ንጥል ተገልጸዋል። የመጀመሪያው ብቻ ገብቷል።';
$ec_lang['lpn_dxfnet_note_no_position']='እነዚህ ብሎኮች ጥቅም ላይ ሊውል የሚችል ቦታ የላቸውም፣ ስለዚህ አልገቡም።';
$ec_lang['lpn_dxfnet_note_link_no_block']='እነዚህ ፖሊላይኖች የግንኙነቱን መለያና ንብረቶች የሚገልጽ ብሎክ በመካከላቸው የላቸውም፣ ስለዚህ አልገቡም።';
$ec_lang['lpn_dxfnet_note_block_no_line']='እነዚህ የግንኙነት ብሎኮች በመካከላቸው የሚያልፍ ፖሊላይን የላቸውም፣ ስለዚህ አልገቡም።';
$ec_lang['lpn_dxfnet_note_line_no_block']='እነዚህ የአገልግሎት መስመሮች ደንበኛ ብሎክ በሌለበት ያበቃሉ፣ ስለዚህ አልገቡም።';
$ec_lang['lpn_dxfnet_note_end_ambiguous']='እነዚህ ግንኙነቶች ሁለት ነጥቦች በአንድ ቦታ ላይ የሚገኙበት ጫፍ አላቸው፣ ስለዚህ ግንኙነቱ በየትኛው ነጥብ እንደሚያበቃ ሊታወቅ አይችልም፣ አልገቡምም።';
$ec_lang['lpn_dxfnet_note_end_no_node']='እነዚህ ግንኙነቶች ነጥብ የሌለበት ጫፍ አላቸው፣ ስለዚህ አልገቡም።';
$ec_lang['lpn_dxfnet_note_end_loop']='እነዚህ ግንኙነቶች በአንድ ነጥብ ይጀምራሉ ይጨርሳሉም፣ ስለዚህ አልገቡም።';
$ec_lang['lpn_dxfnet_note_pump_no_curve']='እነዚህ ፓምፖች ምንም የሄድ ኩርባ አልገለጹም፣ ስለዚህ እያንዳንዳቸው ኩርባ እስኪሰጣቸው ድረስ አስላ የመጀመሪያዎቹን ውጤቶች አይሰጥም።';
$ec_lang['lpn_dxfnet_note_crs_unknown']='ማንበቢያ ፋይሉ ይህ ገጽ የማያውቀውን የመጋጠሚያ ስርዓት ይገልጻል፣ ስለዚህ ሥዕሉ በካርታ ላይ ቦታ ሳይኖረው እንደ ፍርግርግ ተከፍቷል።';
$ec_lang['lpn_dxfnet_note_method']='የሄድ ኪሳራ ቀመር በፋይሉ ውስጥ የለም፣ ስለዚህ ሃዘን-ዊሊያምስ ተገምቷል። የሻካሪነት ዋጋዎች እንደ ሃዘን-ዊሊያምስ C ተነበዋል።';
$ec_lang['lpn_dxfnet_note_geo_export']='ይህ ሥዕል ከኬንትሮስና ኬክሮስ ፕሮጀክት ተልኳል። በካርታው ላይ በተመሳሳይ ቦታ በሜትር በ{crs} ይከፈታል።';
$ec_lang['lpn_dxfnet_note_sections_read']='በሥዕሉ ውስጥ የተካተቱት የEPANET ክፍሎች ተነብበዋል፦ {sections}።';
$ec_lang['lpn_dxfnet_note_sections_unread']='በሥዕሉ ውስጥ የተካተቱት የEPANET ክፍሎች እንደ EPANET ፋይል ሊነበቡ አልቻሉም፣ ስለዚህ ምንም አልገባም።';
$ec_lang['lpn_dxfnet_count_nodes']='{n} መገናኛዎች፣ ማጠራቀሚያዎችና ታንኮች።';
$ec_lang['lpn_dxfnet_count_links']='{n} ቧንቧዎች፣ ፓምፖችና ቫልቮች።';
$ec_lang['lpn_dxfnet_count_customers']='{n} ደንበኞች።';
$ec_lang['lpn_dxfnet_held_custom']='ብጁ ንብረቶች';
$ec_lang['lpn_dxfnet_held_text']='የካርታ ጽሑፍ ንጥሎችና በእጅ የተቀመጡ የምልክት ቦታዎች';
$ec_lang['lpn_dxfnet_note_unit_unknown']='ሥዕሉ ይህ ገጽ የማያውቃቸውን እነዚህን መለኪያ ክፍሎች ይገልጻል። ለእነሱ ጥቅም ላይ ያሉት መለኪያ ክፍሎች ተይዘዋል።';
$ec_lang['lpn_dxfnet_note_coord_unit']='ሥዕሉ መጋጠሚያዎቹን በ{coord} እና ርዝመቶቹን በ{length} ይገልጻል። መጋጠሚያዎቹ እንደ {length} ተነበዋል።';
$ec_lang['lpn_dxfnet_note_customer_loose']='የእነዚህ ደንበኞች የአገልግሎት መስመሮች በቧንቧ ላይ ወይም በነጥብ ላይ አይጀምሩም። ደንበኞቹ ያለ ግንኙነት ተቀምጠዋል።';
$ec_lang['lpn_dxfnet_note_not_held']='የDXF ፋይል እነዚህን አይይዝም፣ ስለዚህ ምንም አልገባም፦';
$ec_lang['lpn_dxfnet_none']='ከ{file} ምንም አልገባም። ይህ ገጽ ሊያነብ የሚችላቸው በ{prefix} በሚጀምሩ ንብርብሮች ላይ ምንም ብሎክ የለውም።';
$ec_lang['lpn_dxfnet_report_lead']='ያልተነበበው እና በማስገባት ጊዜ የተደረገው እያንዳንዱ ለውጥ ከሚመለከተው ንብርብር፣ ብሎክ ወይም መለያ ጋር ከታች ተዘርዝሯል፦';
$ec_lang['lpn_shapes_every_scenario']='ስዕሎች በእያንዳንዱ ሁኔታ ውስጥ ይታያሉ።';
$ec_lang['lpn_shapes_this_scenario']='ስዕሎች በ{scenario} ውስጥ ብቻ ይታያሉ።';
$ec_lang['lpn_library_import_every_scenario']='እያንዳንዱ ሁኔታ ሊጠቀምባቸው ይችላል።';
$ec_lang['lpn_menu_back']='ተመለስ';
$ec_lang['lpn_diag_valve_conflict']='እነዚህ መቆጣጠሪያ ቫልቮች EPANET በማይፈቅደው መንገድ እርስ በርስ ተያይዘዋል፣ ለምሳሌ በተከታታይ ሁለት ግፊት ቀናሽ ቫልቮች። በመካከላቸው አጭር ቧንቧ ያስገቡ፦';
$ec_lang['lpn_diag_gpv_curve_order']='የእነዚህ አጠቃላይ ዓላማ ቫልቮች የሄድ ኪሳራ ኩርባዎች ሊነበቡ አይችሉም፦ እያንዳንዱ ፍሰት ከቀዳሚው መብለጥ አለበት፣ የአንድ ነጥብ ኩርባም ከዜሮ በላይ ፍሰት ያስፈልገዋል፦';
$ec_lang['lpn_gpv_one_point_note']='⚠ እነዚህ አጠቃላይ ዓላማ ቫልቮች አንድ ነጥብ ብቻ ያለው የሄድ ኪሳራ ኩርባ አላቸው፣ ስለዚህ የሄድ ኪሳራቸው በዚያ ነጥብ በኩል ከፍሰት ጋር ተመጣጣኝ ሆኖ ተወስዷል፦ {ids}';
$ec_lang['lpn_gis_title']='ከGIS አገልጋይ የጀርባ ንብርብሮች';
$ec_lang['lpn_gis_unlocatable']='የጀርባ ንብርብሮች በምድር ላይ የተቀመጠ ፕሮጀክት ያስፈልጋቸዋል።';
$ec_lang['lpn_gis_kind']='የአገልጋይ ዓይነት';
$ec_lang['lpn_gis_kind_xyz']='የሰቆች URL';
$ec_lang['lpn_gis_kind_wms']='WMS';
$ec_lang['lpn_gis_kind_arcgis']='ArcGIS REST (MapServer)';
$ec_lang['lpn_gis_url']='የአገልጋይ አድራሻ';
$ec_lang['lpn_gis_wms_layers']='የWMS ንብርብር ስሞች (በነጠላ ሰረዝ የተለዩ)';
$ec_lang['lpn_gis_add']='ንብርብር ጨምር';
$ec_lang['lpn_gis_menu']='ንብርብር ጨምር…';
$ec_lang['lpn_gis_draw']='አሳይ';
$ec_lang['lpn_gis_opacity']='ግልጽነት';
$ec_lang['lpn_gis_note']='ንብርብር መጨመር በማያ ገጹ ላይ ያለውን አካባቢ እና የእርስዎን የአይፒ አድራሻ ለሰየሙት አገልጋይ ይልካል። ንብርብር የያዘ ፕሮጀክት መክፈት እንደገና ይልካቸዋል።';
$ec_lang['lpn_gis_err_address']='የአገልጋዩ አድራሻ በ https:// መጀመር አለበት።';
$ec_lang['lpn_gis_err_template']='የሰቆች URL {z}፣ {x} እና {y} መያዝ አለበት።';
$ec_lang['lpn_gis_err_layers']='ቢያንስ አንድ የWMS ንብርብር ስም ያስገቡ።';
$ec_lang['lpn_gis_err_mapserver']='የArcGIS አድራሻ በ /MapServer ማለቅ አለበት።';
$ec_lang['lpn_gis_unreachable']='ሊደረስበት አልተቻለም';
$ec_lang['lpn_gis_failed']='{host} የካርታ ምስል አልመለሰም። ንብርብሩ አልተሳለም።';
$ec_lang['lpn_screenshot_no_gis']='ከGIS አገልጋይ የጀርባ ንብርብር ማካተት አልተቻለም።';
$ec_lang['lpn_export_holds_scenario']='የሁኔታ {scenario} ብቻ ይዟል።';
$ec_lang['lpn_export_holds_base']='የመሠረት ሁኔታን ብቻ ይዟል።';
$ec_lang['lpn_geojson_results_other']='በማያ ገጹ ላይ ያሉት ውጤቶች የሁኔታ {scenario} ስለሆኑ ምንም ውጤት አልተካተተም።';
$ec_lang['lpn_survey_added_scenario']='ነጥቦቹ ወደ {scenario} ተጨምረዋል። በመሠረት ውስጥ ንቁ አይደሉም።';
$ec_lang['lpn_pane_pasted_scenario']='እነዚህ ዋጋዎች በሁኔታ {scenario} ውስጥ የራስ ዋጋዎች ናቸው።';
$ec_lang['lpn_pane_pasted_overrides']='አዲስ የራስ ዋጋዎች ({n})።';
$ec_lang['lpn_run_of_scenario']='የሁኔታ {scenario} ውጤቶች።';
$ec_lang['lpn_calib_scenario']='ከሁኔታ {scenario} ውጤቶች ጋር ተነጻጽሯል።';
$ec_lang['lpn_export_leaves_alternatives']='በዚህ ፕሮጀክት ውስጥ የተቀመጡት አማራጮች በፋይሉ ውስጥ የሉም።';
$ec_lang['lpn_export_confirm_title']='{format} ላክ';
$ec_lang['lpn_noscn_lead']='ይህ ፕሮጀክት {n} ሁኔታዎች አሉት፣ ግን {format} ሁኔታዎች ወይም አማራጮች የሉትም።';
$ec_lang['lpn_noscn_fmt_inp']='የEPANET ፋይል';
$ec_lang['lpn_noscn_fmt_geojson']='የGeoJSON ፋይል';
$ec_lang['lpn_noscn_fmt_dxf']='የDXF ፋይል';
$ec_lang['lpn_export_goes_scenario']='ሁኔታ "{scenario}" ወደ ልዩ የፋይል ስም በመላክ ላይ።';
$ec_lang['lpn_export_goes_base']='የመሠረት ሁኔታ በመላክ ላይ።';
$ec_lang['lpn_export_receipt_heading']='{file} ከ{project} {scenario} ተልኳል።';
$ec_lang['lpn_export_receipt_note']='ይህ መላክ ነው እንጂ ማስቀመጥ አይደለም፦ ይህ ፕሮጀክት ከፋይሉ ጋር አልተገናኘም።';
$ec_lang['lpn_dxf_exported_geo_tail']='መጋጠሚያዎቹ {crs} ናቸው፣ በሜትር፣ ኬንትሮስና ኬክሮስ አይደሉም።';
$ec_lang['lpn_field_auto_length']='ራስ-ሰር ርዝመት';
$ec_lang['lpn_edit_pipetypes']='ዓይነቶችን አርም…';
$ec_lang['lpn_edit_fittings']='ማገናኛዎችን አርም…';
$ec_lang['lpn_edit_curves']='ኩርባዎችን አርም…';
$ec_lang['lpn_field_tank_level_short']='የመነሻ ጥልቀት';
$ec_lang['lpn_field_tank_minlevel_short']='ዝቅተኛ ጥልቀት';
$ec_lang['lpn_field_tank_maxlevel_short']='ከፍተኛ ጥልቀት';
$ec_lang['lpn_field_active_short']='ንቁ';
$ec_lang['lpn_field_cv_short']='የመመለሻ መከላከያ ቫልቭ';
$ec_lang['lpn_field_km_short_tip']='ጥቃቅን (አካባቢያዊ) ኪሳራ ኮፊሸንት፣ k፦ በቧንቧው ላይ በማገናኛዎችና በመታጠፊያዎች የሚጠፋ ሄድ፣ እንደ ፍጥነት ሄድ ብዜት።';
$ec_lang['lpn_field_km_fittings_tip']='ጥቃቅን (አካባቢያዊ) ኪሳራ ኮፊሸንት፣ k፦ ከላይ በተመረጠው የማገናኛዎች ዝርዝር ኮፊሸንቶች ድምር። ዋጋ ለመተየብ "የማገናኛዎች ዝርዝር አልተመረጠም" ይምረጡ።';
$ec_lang['lpn_field_valve_km_short_tip']='ጥቃቅን (አካባቢያዊ) ኪሳራ ኮፊሸንት፣ k፦ ቫልቭ ሙሉ በሙሉ ክፍት ሲሆን በቫልቭ አካል የሚደርሰው ኪሳራ፣ ከቫልቭ ቅንብር ከሚመጣ ማንኛውም ኪሳራ በተጨማሪ፣ እንደ ፍጥነት ሄድ ብዜት። ችላ ለማለት 0 ይጠቀሙ።';
$ec_lang['lpn_reaction_bulk_pipe_tip']='የጅምላ ምላሽ ኮፊሸንት፦ በዚህ ቧንቧ ውስጥ ባለው የውሃ አካል ውስጥ ያለው የምላሽ መጠን (የEPANET እገዛን ይመልከቱ)። አሉታዊ ቁጥር ኬሚካሉን ያሳንሳል፣ አዎንታዊ ደግሞ ይጨምራል። ባዶ ማለት በቅንብሮች፣ ስሌት፣ ጥራት ስር ለመላው መረብ የተዘጋጀውን ኮፊሸንት ተጠቀም ማለት ነው።';
$ec_lang['lpn_reaction_wall_pipe_tip']='የግድግዳ ምላሽ ኮፊሸንት፦ በዚህ ቧንቧ ግድግዳ ላይ ያለው የምላሽ መጠን (የEPANET እገዛን ይመልከቱ)። አሉታዊ ቁጥር ኬሚካሉን ያሳንሳል። ባዶ ማለት በቅንብሮች፣ ስሌት፣ ጥራት ስር ለመላው መረብ የተዘጋጀውን ኮፊሸንት ተጠቀም ማለት ነው።';
$ec_lang['lpn_reaction_tank_short_tip']='የምላሽ ኮፊሸንት፦ በዚህ ታንክ ውስጥ በተያዘው ውሃ ውስጥ ያለው የምላሽ መጠን፣ በ1/ቀን። አሉታዊ ቁጥር ኬሚካሉን ያሳንሳል፣ አዎንታዊ ደግሞ ይጨምራል። ባዶ ማለት በቅንብሮች፣ ስሌት፣ ጥራት ስር ለመላው መረብ የተዘጋጀውን የጅምላ ምላሽ ኮፊሸንት ተጠቀም ማለት ነው።';
$ec_lang['lpn_field_tank_level_short_tip']='የመነሻ ጥልቀት፦ ስራው ሲጀምር በታንኩ ውስጥ ያለው የውሃ ጥልቀት፣ ከታንኩ ታች ወደ ላይ የሚለካ።';
$ec_lang['lpn_field_tank_minlevel_short_tip']='ዝቅተኛ ጥልቀት፦ በታንኩ ውስጥ የሚፈቀደው ዝቅተኛ የውሃ ጥልቀት፣ ከታንኩ ታች ወደ ላይ የሚለካ።';
$ec_lang['lpn_field_tank_maxlevel_short_tip']='ከፍተኛ ጥልቀት፦ በታንኩ ውስጥ የሚፈቀደው ከፍተኛ የውሃ ጥልቀት፣ ከታንኩ ታች ወደ ላይ የሚለካ።';
$ec_lang['lpn_field_auto_length_tip']='ራስ-ሰር ርዝመት፦ ምልክት ሲደረግ፣ ርዝመቱ በቁልቁለቱ ላይ ይለካል፦ በተሳለው መስመር ላይ፣ በሁለቱ የጫፍ ከፍታዎች መካከል ያለውን ዕርገት ወይም ቅነሳ ጨምሮ፣ እና ነጥብ ሲንቀሳቀስ ወይም የጫፍ ከፍታ ሲቀየር ሥዕሉን ይከተላል። የራስዎን ርዝመት ለመተየብ ሳጥኑን ያጽዱ።';
$ec_lang['u_millifeet']='ሚሊ ጫማ';
$ec_lang['lpn_pane_paste_text_no_words']='ረድፍ {row}፦ አዲስ ጽሑፍ ቃላት ያስፈልገዋል።';
$ec_lang['lpn_field_tank_minvol']='ዝቅተኛው መጠን';
$ec_lang['lpn_field_tank_minvol_tip']='ጎኑ ዘንበል ያለ ወይም ጠምዛዛ ግርጌ ላለው ታንክ፣ በዝቅተኛው ጥልቀት ላይ በታንኩ ውስጥ ያለው የውሃ መጠን፣ በመጠን አሃድ። 0 የታንኩን ዲያሜትር እና ዝቅተኛውን ጥልቀት ይጠቀማል፣ የመጠን ኩርባ ደግሞ ይተካዋል።';
$ec_lang['lpn_field_tank_overflow']='ሊትረፈረፍ ይችላል';
$ec_lang['lpn_field_tank_overflow_tip']='ሙሉ ታንክ መያዝ የማይችለውን እንዲያፈስ፣ ስለዚህ ወደ ታንኩ የሚገባው ቧንቧ ክፍት እንዲቆይ፣ አዎ ይምረጡ። ወደ ሙሉ ታንክ የሚገባውን ቧንቧ ለመዝጋት አይ ይምረጡ። ይህን ቅንብር የሚጠቀመው የተራዘመ ጊዜ ማስመሰያ ብቻ ነው።';
$ec_lang['lpn_popup_boxtitle_of']='ንብረቶች፦ {asset}';
$ec_lang['lpn_ovm_push_ask']='ይህ የራስ ዋጋ ወደ {target} ከፍ ይደረግ?';
$ec_lang['lpn_ovm_push_others']=' የሚወርሱት {n} ሁኔታዎች ይለወጣሉ።';
$ec_lang['lpn_ovm_push_ask_cur']='ይህ የራስ ዋጋ ከፍ ይደረግ? በ{target} ውስጥ ያለው ዋጋ፦ {old}።';
$ec_lang['lpn_ovm_push_tip']='ይህን የራስ ዋጋ ከፍ አድርግ';
$ec_lang['lpn_export_table_scn_keeps']='ሁሉም ሲመረጥ ፋይሉ ለእያንዳንዱ ሁኔታ አንድ ሉህ ይይዛል። የወላጅ ሁኔታዎች፣ አማራጮችና ውርስ በፋይሉ ውስጥ የሉም።';
$ec_lang['lpn_contour_follows']='የፕሮጀክቱን "{link}" ቅንብሮች ይጠቀማል።';
$ec_lang['lpn_contour_none_note']='የሚሳል ነገር የለም፦ "ነጥብ ቀለም በ" ወደ "ቀለም የለም" ተቀምጧል።';
$ec_lang['lpn_file_export_item_wtg']='የ.wtg ፋይል…';
$ec_lang['lpn_file_export_wtg_tip']='ይህን መረብ እንደ .wtg ፕሮጀክት ያውርዱ፦ አንድ .wtg ፋይልና የ.wtg.sqlite ዳታቤዙ፣ በአንድ .zip ውስጥ ተሰብስበው።';
$ec_lang['lpn_wtg_export_lost_lead']='ይህ ወደ ውጭ መላክ የሚከተሉትን ገና አይጽፍም፦';
$ec_lang['lpn_wtg_export_lost_quality']='የውሃ ጥራት፦ ትንተናው፣ ምላሾቹ፣ ምንጮቹና የታንክ ቅልቅል።';
$ec_lang['lpn_wtg_export_lost_energy_price']='ፕሮጀክቱ ያልገለጸው የኃይል ዋጋ ስርዓት።';
$ec_lang['lpn_wtg_export_lost_rules']='ያልተጻፉ በህግ ላይ የተመሰረቱ መቆጣጠሪያዎች (ህጎች {ids})።';
$ec_lang['lpn_wtg_export_lost_controls_pressure']='በመገናኛ ግፊት ወይም በሌላ ሁኔታ ላይ የተመሰረቱ መቆጣጠሪያዎች (ግንኙነቶች {ids})። እያንዳንዱ የተጻፈው EPANET ሩጫው ግንኙነቱን የከፈተበት ወይም የዘጋበት ቋሚ የሰዓት ጊዜዎች ሆኖ ነው።';
$ec_lang['lpn_wtg_export_lost_tank_mixing']='የታንክ ቅልቅል ሞዴል (ታንኮች {ids})። ታንኮች ሙሉ በሙሉ እንደተቀላቀሉ ይጻፋሉ።';
$ec_lang['lpn_wtg_export_lost_positions']='እውነተኛ የካርታ ቦታዎች። አካሎች በጫማ በአንድ ሚዛን ይቀመጣሉ፣ ስለዚህ ስዕሉ ቅርጹን ይጠብቃል ነገር ግን ቦታውን አይጠብቅም።';
$ec_lang['lpn_wtg_export_lost_demand_multiplier']='የፍላጎት ብዜት {value}፣ እንደ ቅንብር። እያንዳንዱ ፍላጎት በእሱ ተባዝቶ ይጻፋል።';
$ec_lang['lpn_wtg_export_lost_demand_model']='የፍላጎት ሞዴል {value} (በግፊት የሚመራ ትንተና)። አይጻፍም፣ ስለዚህ ሩጫው ፍላጎቶችን እንደተገለጹት ይጠቀማል።';
$ec_lang['lpn_wtg_export_lost_texts']='በካርታው ላይ ያለ ጽሑፍ።';
$ec_lang['lpn_wtg_export_lost_backdrop']='የበስተጀርባ ምስል።';
$ec_lang['lpn_wtg_export_t_layout']='የወደ ውጭ መላኪያ ቅጽ ይህ ወደ ውጭ መላክ ከሚጽፋቸው ፋይሎች አወቃቀር ጋር አይመሳሰልም።';
$ec_lang['lpn_wtg_export_t_gpv_curve']='ቫልቭ {id} በዚህ ፕሮጀክት ውስጥ የሄድ ኪሳራ ኩርባ የለውም።';
$ec_lang['lpn_wtg_export_t_vol_range']='የታንክ {id} የመጠን ኩርባ የታንኩን የውሃ ጥልቀት ክልል አይሸፍንም።';
$ec_lang['lpn_wtg_export_t_head_pattern']='ማጠራቀሚያ {id} ይህ ፕሮጀክት ያልገለጸውን የሄድ ስርዓት ይጠቅሳል።';
$ec_lang['lpn_wtg_export_t_vol_missing']='ታንክ {id} ይህ ፕሮጀክት ያልገለጸውን የመጠን ኩርባ ይጠቅሳል።';
$ec_lang['lpn_wtg_export_t_asset_kind']='አካል {id} ይህ ወደ ውጭ መላክ የማይጽፈው ዓይነት ነው።';
$ec_lang['lpn_wtg_export_t_offline']='ወደ ውጭ መላኩ ቅጹን፣ የዳታቤዝ ሞተሩንና የEPANET ሞተሩን ለመጫን በመጀመሪያው ጊዜ ከዚህ ጣቢያ ጋር ግንኙነት ያስፈልገዋል። ግንኙነቱን ያረጋግጡና እንደገና ይሞክሩ።';
$ec_lang['lpn_wtg_export_t_integrity']='ፋይሎቹ ከተጻፉ በኋላ የትክክለኛነት ፍተሻ ወድቀዋል፣ ስለዚህ ለማውረድ አልቀረቡም።';
$ec_lang['lpn_wtg_export_no_empty']='ይህ ፕሮጀክት ምንም ነጥብ የለውም፣ ስለዚህ ወደ ውጭ የሚላክ ምንም ነገር የለም።';
$ec_lang['lpn_wtg_export_no_units']='ይህ መረብ ሊጻፍ አይችልም፦ የፍሰት መለኪያ ክፍሉ {unit} ነው፣ የሚጻፈውም gpm ብቻ ነው።';
$ec_lang['lpn_wtg_export_no_headloss']='ይህ መረብ ሊጻፍ አይችልም፦ የሚጻፈው የHazen-Williams የሄድ ኪሳራ ቀመር ብቻ ነው፣ ይህ ፕሮጀክት ደግሞ {method} ይጠቀማል።';
$ec_lang['lpn_wtg_export_no_pump_curve']='ይህ መረብ ሊጻፍ አይችልም፦ ፓምፖች {ids} የሦስት ነጥብ ወይም የአንድ ነጥብ የሄድ ኩርባ የላቸውም። የኃይል ፓምፕ፣ ወይም ሌላ ማንኛውም የነጥብ ብዛት ያለው የሄድ ኩርባ አይጻፍም።';
$ec_lang['lpn_wtg_export_refused']='ይህ ፕሮጀክት እንደ .wtg ፕሮጀክት ሊጻፍ አይችልም፦ {detail}';
$ec_lang['lpn_wtg_export_working']='የ.wtg ፕሮጀክት በመጻፍ ላይ…';
$ec_lang['lpn_wtg_export_failed']='የ.wtg ፕሮጀክት አልተጻፈም፦ {detail}';
$ec_lang['lpn_wtg_export_exported']='{zip} ወደ ውጭ ተልኳል፣ {wtg} እና {sqlite} ይዟል።';
$ec_lang['lpn_wtg_export_extract']='የ.zip ፋይሉን ወደ አንድ አቃፊ ይንቀሉ፣ ከዚያም የ.wtg ፋይሉን ይክፈቱ።';
$ec_lang['lpn_wtg_export_left_out']='ያልተጻፈ፦ {items}';
$ec_lang['lpn_inp_drop_dup_pattern']='እነዚህ የስርዓት መለያዎች በዚህ ፋይል ውስጥ ከአንድ በላይ ቦታ ተገልጸዋል። EPANET የኋለኞቹን ብዜቶች ከመጀመሪያው ጋር ያያይዛል፣ ስለዚህ እያንዳንዱ አንድ ስርዓት ነው፣ ይህ ገጽም በተመሳሳይ መንገድ ያነበዋል። እያንዳንዱ ግቤት ብዜቶቹ የሚጀምሩባቸውን መስመሮች ይሰጣል።';
$ec_lang['lpn_inp_drop_dup_curve']='እነዚህ የኩርባ መለያዎች በዚህ ፋይል ውስጥ ከአንድ በላይ ቦታ ተገልጸዋል። EPANET የኋለኞቹን ነጥቦች ከመጀመሪያው ጋር ያያይዛል፣ ስለዚህ እያንዳንዱ አንድ ኩርባ ነው፣ ይህ ገጽም በተመሳሳይ መንገድ ያነበዋል። እያንዳንዱ ግቤት ነጥቦቹ የሚጀምሩባቸውን መስመሮች ይሰጣል።';
$ec_lang['lpn_inp_dup_pattern_entry']='ስርዓት {id} (መስመሮች {lines})';
$ec_lang['lpn_inp_dup_curve_entry']='ኩርባ {id} (መስመሮች {lines})';
$ec_lang['lpn_inp_dup_and']=' እና ';
$ec_lang['lpn_inp_dup_comma']='፣ ';
$ec_lang['lpn_inp_drop_control_comments']='በመቆጣጠሪያ መስመሮች መጨረሻ ላይ ያሉ እነዚህ አስተያየቶች አልገቡም፣ ምክንያቱም እነዚያ መቆጣጠሪያዎች አልገቡም። ሊገቡ የሚችሉት መቆጣጠሪያዎች ሁሉ ገብተዋል።';
$ec_lang['lpn_inp_drop_quality_options']='ይህ ፋይል የEPANET የውሃ ጥራት አማራጮችን ይገልጻል፦ የውሃ ጥራት ትንተናውን ዓይነት የሚገልጸው የጥራት አማራጭ፣ እና ከኬሚካል ጋር የሚሄዱ ሁለት ቅንብሮች፣ ስርጭትና የጥራት መቻቻል። ሦስቱም ተጠብቀው ጥቅም ላይ ይውላሉ። የውሃ ዕድሜ፣ የምንጭ ፍለጋና የኬሚካል ትንተና እያንዳንዳቸው እዚህ ይሰላሉ፣ ሁለቱ የኬሚካል ቅንብሮች ደግሞ የኬሚካል ትንተና ሲሰላ ጥቅም ላይ ይውላሉ። የEPANET ፋይል ካስቀመጡ ሁሉም ተመልሰው ይጻፋሉ።';
$ec_lang['lpn_inpalt_lead']='ይህ ፋይል ከዚህ በታች ባሉት ምድቦች ውስጥ ዋጋዎችን ይቀይራል። ለእያንዳንዱ ምድብ፣ ዋጋዎቹን የሚቀበለውን አማራጭ ይምረጡ።';
$ec_lang['lpn_inpalt_base_note']='እያንዳንዱ ሁኔታ የመሠረት አማራጩን ይወርሳል፣ ስለዚህ እሱን መምረጥ በእያንዳንዱ ሁኔታ ውስጥ ያሉትን ዋጋዎች ይቀይራል።';
$ec_lang['lpn_inpalt_heading']='የ{category} አማራጭ';
$ec_lang['lpn_inpalt_own']='የ{scenario} የራሱ አማራጭ';
$ec_lang['lpn_inpalt_shared']='{alternative}፣ በ{scenarios} ደግሞ ጥቅም ላይ የዋለ';
$ec_lang['lpn_inpalt_more']='እና ሌሎች ({n})';
$ec_lang['lpn_inpalt_new']='አዲስ አማራጭ፣ የ{parent} ልጅ';
$ec_lang['lpn_inpalt_name']='የአዲሱ አማራጭ ስም';
$ec_lang['lpn_inpalt_base']='የመሠረት አማራጭ';
$ec_lang['lpn_inpalt_receipt']='ዋጋዎቹን የተቀበሉ አማራጮች፦ {list}';
$ec_lang['lpn_inpalt_cancelled']='ምንም አልተለወጠም።';
$ec_lang['lpn_settings_row_contour_show']='የኮንቱር ሥዕል አሳይ';
$ec_lang['lpn_settings_viscosity']='ቪስኮሲቲ';
$ec_lang['lpn_settings_viscosity_tip']='EPANET ከ0.001 በላይ የሆነ ዋጋን በ20 ዲግሪ ሴልሺየስ ከውሃ ቪስኮሲቲ ጋር እንደ ሬሾ ያነባል፣ 0.001 ወይም ከዚያ በታች የሆነ ዋጋን ደግሞ እንደ ራሱ ኪኔማቲክ ቪስኮሲቲ፣ ለUS የፍሰት መለኪያ ክፍሎች በft²/s ለSI የፍሰት መለኪያ ክፍሎች በm²/s። መልሱን የሚቀይረው በDarcy-Weisbach ዘዴ ስር ብቻ ነው።';
$ec_lang['lpn_settings_color_node_field_tip']='የነጥቦቹን ቀለሞች ከዚህ ንብረት ያዘጋጃል። የኮንቱር ሥዕሉ ተመሳሳዩን ንብረት ይጠቀማል።';
$ec_lang['lpn_settings_color_ramp_node_tip']='የነጥቦቹን፣ የኮንቱር ሥዕሉንና የማብራሪያ ሳጥኑን ቀለሞች ያዘጋጃል።';
$ec_lang['lpn_time_epanet_fallback']='የEPANET ፈታች ሊጫን አልቻለም፣ ስለዚህ አብሮ የተሰራው ፈታች ይህን መረብ አስኬደው።';
$ec_lang['lpn_time_epanet_fallback_why']='አብሮ የተሰራው ፈታች ይህን መረብ አስኬደው፣ ምክንያቱም የEPANET ፈታች መጠቀም አልተቻለም። {reason}';
$ec_lang['lpn_settings_solver']='ፈታች';
$ec_lang['lpn_quality_diffusivity']='ስርጭት';
$ec_lang['lpn_quality_diffusivity_tip']='EPANET ከ0.0001 በላይ የሆነ ዋጋን በውሃ ውስጥ ካለው የክሎሪን ስርጭት ጋር እንደ ሬሾ ያነባል፣ 0.0001 ወይም ከዚያ በታች የሆነ ዋጋን ደግሞ እንደ ራሱ ስርጭት፣ ለUS የፍሰት መለኪያ ክፍሎች በft²/s ለSI የፍሰት መለኪያ ክፍሎች በm²/s። ባዶ የEPANET ነባሪ 1.0ን ይጠቀማል።';
$ec_lang['lpn_library_import_comments']='ከገቡት ዕቃዎች ጋር የተገለበጡ የአስተያየት ረድፎች፦ {n}';
$ec_lang['lpn_library_import_comments_left']='ከእያንዳንዱ በታች ያለው ዕቃ ስለተዘለለ፣ ወይም ምንም ስለማይከተላቸው የቀሩ የአስተያየት ረድፎች፦ {n}';
$ec_lang['lpn_inp_export_flat_label_semicolon']='በዚህ ፕሮጀክት ውስጥ ያሉ ጽሑፎች ({n}) ሴሚኮሎን ይይዛሉ፣ EPANET ደግሞ ጽሑፍን በመጀመሪያው ሴሚኮሎን ላይ ይቆርጣል። እያንዳንዱ በፋይሉ ውስጥ ሙሉ በሙሉ ተጽፏል፣ EPANET ግን ከሴሚኮሎኑ በፊት ያለውን ክፍል ብቻ ያነባል።';
$ec_lang['lpn_library_comment_add']='አስተያየት ጨምር';
$ec_lang['lpn_library_comment']='አስተያየት';
$ec_lang['lpn_library_move_top']='ወደ ላይ አንቀሳቅስ';
$ec_lang['lpn_library_move_bottom']='ወደ ታች አንቀሳቅስ';
$ec_lang['lpn_library_move_group']='የተመረጠውን ዕቃ አንቀሳቅስ';
$ec_lang['lpn_library_move_tip']='የተመረጠውን ዕቃ ያንቀሳቅሳል። ለመምረጥ ዕቃን ይጫኑ። ቅደም ተከተሉ ከፕሮጀክቱ ጋር ይቀመጣል።';
$ec_lang['lpn_library_move_tip_controls']='ሁለት መቆጣጠሪያዎች በአንድ ጊዜ አንድን ግንኙነት ሲቀይሩ፣ በዝርዝሩ ግርጌ አቅራቢያ ያለው መቆጣጠሪያ ይተገበራል።';
$ec_lang['lpn_library_move_tip_rules']='ሁለት ህጎች በአንድ ግንኙነት ላይ የሚጋጩ እርምጃዎችን ሲጠይቁ፣ ትልቅ የPRIORITY ቁጥር ያለው ህግ ይተገበራል፣ በእኩል PRIORITY ደግሞ በዝርዝሩ አናት አቅራቢያ ያለው ህግ ይተገበራል።';
$ec_lang['lpn_library_move_tip_none']='ቅደም ተከተሉ ሩጫን አይቀይርም።';
$ec_lang['lpn_guide_lib_order_none']='የስርዓቶች፣ የኩርባዎች፣ የቧንቧ ዓይነቶችና የማገናኛዎች ዝርዝሮች ቅደም ተከተል ሩጫን በጭራሽ አይቀይርም።';
$ec_lang['lpn_engine_native_used']='በአብሮ የተሰራው ፈታች ተፈትቷል።';
$ec_lang['lpn_engine_epanet_used']='በEPANET ፈታች ተፈትቷል።';
$ec_lang['lpn_diag_rules_refused']='EPANET እነዚህን ህጎች አይቀበልም። በእያንዳንዳቸው ውስጥ ያለ አንድ ሐረግ ለሚጠቅሰው አካል ትክክል አይደለም፣ ወይም ሊነበብ የማይችል ዋጋ ይሰጣል። ያርሙዋቸው ወይም ይሰርዟቸው፦';
$ec_lang['lpn_diag_control_refused']='EPANET በእነዚህ ግንኙነቶች ላይ ያሉትን መቆጣጠሪያዎች አይቀበልም፣ ምክንያቱም መቆጣጠሪያ በቼክ ቫልቭ ላይ ሊሠራ አይችልም፣ ቁጥራዊ ቅንብር አጠቃላይ ዓላማ ያለውን ቫልቭ መቆጣጠር አይችልም፣ የቧንቧ ወይም የፓምፕ ቅንብርም አሉታዊ ሊሆን አይችልም። በእነዚህ ላይ ያሉትን መቆጣጠሪያዎች ያርሙ ወይም ይሰርዙ፦';
$ec_lang['lpn_diag_rule_step_refused']='ህጎች ቢያንስ 10 ሰከንድ የሃይድሮሊክ የጊዜ ደረጃ ያስፈልጋቸዋል። EPANET ህጎችን በሃይድሮሊክ የጊዜ ደረጃ አንድ አስረኛ፣ በሙሉ ሰከንዶች ይገመግማል፣ ውጤቱ 0 ከሆነ ሊሮጥ አይችልም። የሃይድሮሊክ የጊዜ ደረጃውን ይጨምሩ ወይም ህጎቹን ይሰርዙ።';
$ec_lang['lpn_diag_speed_pattern_refused']='እነዚህ ፓምፖች የሌለ ወይም አሉታዊ ዋጋ የያዘ የፍጥነት ስርዓት ይጠቀማሉ። የፍጥነት ስርዓት መኖር አለበት፣ የ0 ወይም ከዚያ በላይ ዋጋዎችንም መያዝ አለበት፦';
$ec_lang['lpn_diag_tank_curve_refused']='የእነዚህ ታንኮች የመጠን ኩርባዎች ጥቅም ላይ ሊውሉ አይችሉም። ኩርባ ቢያንስ ሁለት ነጥቦች፣ እያንዳንዱ ደረጃ ከቀዳሚው የሚበልጥ፣ እና ከታንኩ ዝቅተኛ ደረጃ እስከ ከፍተኛ ደረጃ የሚደርስ ክልል ያስፈልገዋል፦';
$ec_lang['lpn_diag_tank_levels_refused']='የእነዚህ ታንኮች የመጀመሪያ ደረጃ በዝቅተኛው ደረጃና በከፍተኛው ደረጃ መካከል አይደለም፦';
$ec_lang['lpn_diag_quality_refused']='EPANET ይህን የውሃ ጥራት ግቤት አይቀበልም፦ የሌለ የምንጭ ዓይነት፣ የምንጭ ስርዓት ወይም የቅልቅል ሞዴል፣ የ0 ሰከንድ የጥራት የጊዜ ደረጃ (ከ10 ሰከንድ በታች የሃይድሮሊክ የጊዜ ደረጃ ያለ የጥራት የጊዜ ደረጃ ሳይገለጽ)፣ ወይም ሊነበብ የማይችል የEPANET-MSX ፋይል። እነዚህን ያርሙ፦';
$ec_lang['lpn_diag_energy_refused']='EPANET ይህን የኃይል ግቤት አይቀበልም፦ አሉታዊ ዋጋ ወይም የፍላጎት ክፍያ፣ 0 ወይም ከዚያ በታች የሆነ ውጤታማነት፣ የሌለ የዋጋ ስርዓት፣ ወይም ፍሰቶቹ የማይጨምሩ የውጤታማነት ኩርባ። እነዚህን ያርሙ፦';
$ec_lang['lpn_diag_builtin_stopped']='አብሮ የተሰራው ፈታች ቆሟል፣ ስለዚህ ሩጫው ውጤት የለውም። ይህን መረብ በEPANET ፈታች ለማስኬድ፣ በቅንብሮች፣ ስሌት፣ ፈታች ውስጥ ያለውን ቅንብር ይቀይሩ።';
$ec_lang['lpn_diag_builtin_stopped_at']='አብሮ የተሰራው ፈታች በ{time} ቆሟል፣ ስለዚህ ሩጫው ውጤት የለውም። ይህን መረብ በEPANET ፈታች ለማስኬድ፣ በቅንብሮች ውስጥ ከስሌት፣ ፈታች ስር ያለውን ቅንብር ይቀይሩ።';
$ec_lang['lpn_diag_builtin_error']='በአብሮ የተሰራው ፈታች ውስጥ ስህተት ተከስቷል፦ {message}';
$ec_lang['lpn_velocity_warn']='⚠ የቧንቧ {id} ፍጥነት በ{time} ላይ {velocity} ነው፣ ከገደቡ በላይ።';
$ec_lang['lpn_velocity_warn_steady']='⚠ የቧንቧ {id} ፍጥነት {velocity} ነው።';
$ec_lang['lpn_velocity_warn_more']='⚠ ከ{limit} በላይ የሆኑ ሌሎች ቧንቧዎች፦ {n}።';
$ec_lang['lpn_settings_velocity_limit']='የፍጥነት ማስጠንቀቂያ ገደብ';
$ec_lang['lpn_settings_velocity_limit_tip']='ሩጫ ከፍተኛ ፍጥነት ያለውን ቧንቧና እሱን የሚያልፉ ሌሎች ቧንቧዎች ስንት እንደሆኑ የሚዘግብበት ፍጥነት። ባዶ ነባሪውን ይጠቀማል። ዜሮ ማስጠንቀቂያውን ያጠፋል።';
$ec_lang['lpn_diag_pda_pressure_gap']='EPANET እነዚህን በግፊት የሚመሩ የፍላጎት ገደቦች አይቀበልም፦ የሚያስፈልግ ግፊት ከዝቅተኛ ግፊት ቢያንስ በ{limit} መብለጥ አለበት።';
$ec_lang['u_gal']='ጋሎን';
$ec_lang['u_mgal']='MG';
$ec_lang['u_l']='L';
$ec_lang['u_megaliter']='ML';
$ec_lang['lpn_tool_add_virtual']='ምናባዊ ቧንቧ';
$ec_lang['lpn_tool_add_pumpplus']='ፓምፕ+';
$ec_lang['lpn_tool_add_pumpplus_tip']='ፓምፕን፣ ከላይ ያለ ነጥቡን እና ከታች ያለ ነጥቡን በአንድ ቦታ ላይ ይጨምራል። በካርታው ላይ ነጥብ ይግለጹ፣ ወይም ቧንቧ ለመክፈል እና ፓምፑን በመክፈያው ላይ ለማስቀመጥ ቧንቧን ይግለጹ።';
$ec_lang['lpn_mode_add_pumpplus']='ሁነታ፦ ፓምፕ+ ጨምር። ፓምፕን ከላይና ከታች ካሉ ነጥቦቹ ጋር ለመጨመር በካርታው ላይ ነጥብ ይግለጹ፣ ወይም ቧንቧ ለመክፈል እና ፓምፑን በመክፈያው ላይ ለማስቀመጥ ቧንቧን ይግለጹ። ለማቆም Escape ይጫኑ ወይም ወደ ምረጥ ሁነታ ይቀይሩ።';
$ec_lang['lpn_tool_add_valveplus']='ቫልቭ+';
$ec_lang['lpn_tool_add_valveplus_tip']='ቫልቭን፣ ከላይ ያለ ነጥቡን እና ከታች ያለ ነጥቡን በአንድ ቦታ ላይ ይጨምራል። በካርታው ላይ ነጥብ ይግለጹ፣ ወይም ቧንቧ ለመክፈል እና ቫልቩን በመክፈያው ላይ ለማስቀመጥ ቧንቧን ይግለጹ።';
$ec_lang['lpn_mode_add_valveplus']='ሁነታ፦ ቫልቭ+ ጨምር። ቫልቭን ከላይና ከታች ካሉ ነጥቦቹ ጋር ለመጨመር በካርታው ላይ ነጥብ ይግለጹ፣ ወይም ቧንቧ ለመክፈል እና ቫልቩን በመክፈያው ላይ ለማስቀመጥ ቧንቧን ይግለጹ። ለማቆም Escape ይጫኑ ወይም ወደ ምረጥ ሁነታ ይቀይሩ።';
$ec_lang['lpn_tool_add_well']='የውሃ ጉድጓድ';
$ec_lang['lpn_tool_add_well_tip']='የውሃ ጉድጓድ ይጨምራል፦ የከርሰ ምድር ውሃ ማጠራቀሚያውን፣ የደረጃ ቅናሽ ቫልቭ፣ የፓምፕ ነጥቡን፣ ፓምፑን እና የመልቀቂያ ነጥቡን በአንድ ቦታ ላይ። በካርታው ላይ ነጥብ ይግለጹ፣ ወይም ቧንቧ ለመክፈል እና የውሃ ጉድጓዱን በመክፈያው ላይ ለማስቀመጥ ቧንቧን ይግለጹ። የውሃ ጉድጓድ መግለጫ እና ተለጣፊ ከመልቀቂያ ነጥቡ፣ ማለትም የውሃ ጉድጓዱን መለያ ከሚጋራው መገናኛ፣ ጋር አንድ ናቸው።';
$ec_lang['lpn_mode_add_well']='ሁነታ፦ የውሃ ጉድጓድ ጨምር። የውሃ ጉድጓድን ከከርሰ ምድር ውሃ ማጠራቀሚያው፣ ከደረጃ ቅናሽ ቫልቭ፣ ከፓምፕ ነጥቡ፣ ከፓምፑ እና ከመልቀቂያ ነጥቡ ጋር ለመጨመር በካርታው ላይ ነጥብ ይግለጹ፣ ወይም ቧንቧ ለመክፈል እና የውሃ ጉድጓዱን በመክፈያው ላይ ለማስቀመጥ ቧንቧን ይግለጹ። ለማቆም Escape ይጫኑ ወይም ወደ ምረጥ ሁነታ ይቀይሩ።';
$ec_lang['lpn_tool_add_welltank']='የውሃ ጉድጓድ ከታንክ ጋር';
$ec_lang['lpn_tool_add_welltank_tip']='የውሃ ጉድጓድ ከታንክ ጋር ይጨምራል፦ የውሃ ጉድጓድ፣ ቲ እና ታንክ፣ እያንዳንዳቸው በሚገልጹት ቦታ ላይ፣ በቧንቧዎች ተያይዘው። የውሃ ጉድጓዱ ፓምፕ በታንኩ ደረጃ ሊቆጣጠር ይችላል። መጀመሪያ የውሃ ጉድጓዱን፣ በካርታው ላይ ወይም ለመክፈል በቧንቧ ላይ፣ ከዚያ ቲውን፣ ከዚያ ታንኩን ይግለጹ። የውሃ ጉድጓድ መግለጫ እና ተለጣፊ ከመልቀቂያ ነጥቡ፣ ማለትም የውሃ ጉድጓዱን መለያ ከሚጋራው መገናኛ፣ ጋር አንድ ናቸው።';
$ec_lang['lpn_mode_add_welltank']='ሁነታ፦ የውሃ ጉድጓድ ከታንክ ጋር ጨምር። ለውሃ ጉድጓዱ በካርታው ላይ ነጥብ ይግለጹ፣ ወይም ቧንቧ ለመክፈል እና የውሃ ጉድጓዱን በመክፈያው ላይ ለማስቀመጥ ቧንቧን ይግለጹ። ከዚያ ቲውን እና ታንኩን ይግለጹ። ለማቆም Escape ይጫኑ ወይም ወደ ምረጥ ሁነታ ይቀይሩ።';
$ec_lang['lpn_tool_add_welltankp']='የውሃ ጉድጓድ ከግፊት ታንክ ጋር';
$ec_lang['lpn_tool_add_welltankp_tip']='የውሃ ጉድጓድ ከግፊት ታንክ ጋር ይጨምራል፦ የውሃ ጉድጓድ፣ ቲ እና የከረጢት ታንክ፣ እያንዳንዳቸው በሚገልጹት ቦታ ላይ፣ በቧንቧዎች ተያይዘው። ታንኩ በመሬት ላይ በውሃ ጉድጓዱ ከፍታ ላይ ይቆማል። ፓምፕ የሚጀምርበትን እና የሚቆምበትን ግፊት፣ ባዶ ሲሆን ያለውን ግፊት እና የታንኩን መጠን ይስጡ። የውሃ ጉድጓዱ የታንኩን የመጠን ኩርባ ከቦይል ሕግ ይጽፋል፣ የፓምፕ መቆጣጠሪያዎችንም ከግፊቶቹ።';
$ec_lang['lpn_mode_add_welltankp']='ሁነታ፦ የውሃ ጉድጓድ ከግፊት ታንክ ጋር ጨምር። ለውሃ ጉድጓዱ በካርታው ላይ ነጥብ ይግለጹ፣ ወይም ቧንቧ ለመክፈል እና የውሃ ጉድጓዱን በመክፈያው ላይ ለማስቀመጥ ቧንቧን ይግለጹ። ከዚያ ቲውን እና ታንኩን ይግለጹ። ለማቆም Escape ይጫኑ ወይም ወደ ምረጥ ሁነታ ይቀይሩ።';
$ec_lang['lpn_welltankp_tank_prompt']='አሁን የግፊት ታንኩን ይግለጹ፦ በካርታው ላይ ነጥብ። ከውሃ ጉድጓዱ እና ከቲው ጋር ለማቆም Escape ይጫኑ።';
$ec_lang['lpn_welltankp_tank_refused']='የግፊት ታንክ አዲስ ይሠራል። በካርታው ላይ ነጥብ ይግለጹ እንጂ ነባር ታንክ አይደለም።';
$ec_lang['lpn_welltank_tee_prompt']='አሁን ቲውን ይግለጹ፦ መገናኛ፣ በቧንቧ ላይ ያለ ነጥብ፣ ወይም የውሃ ጉድጓዱ ራሱ ያለበት ነጥብ። ከውሃ ጉድጓዱ ብቻ ጋር ለማቆም Escape ይጫኑ።';
$ec_lang['lpn_welltank_tank_prompt']='አሁን ታንኩን ይግለጹ፦ ታንክ ወይም በካርታው ላይ ነጥብ። ከውሃ ጉድጓዱ እና ከቲው ጋር ለማቆም Escape ይጫኑ።';
$ec_lang['lpn_welltank_tee_refused']='ቲው የሌላ ስብስብ አካል ያልሆነ መገናኛ መሆን አለበት። ቲውን እንደገና ይግለጹ።';
$ec_lang['lpn_welltank_tank_refused']='ታንኩ የሌላ ስብስብ አካል ያልሆነ ታንክ መሆን አለበት። ታንኩን እንደገና ይግለጹ።';
$ec_lang['lpn_field_well_static']='የቋሚ የውሃ ደረጃ ከፍታ';
$ec_lang['lpn_field_well_static_tip']='የቋሚ የውሃ ደረጃ ከፍታ፣ ማለትም ፓምፑ ሲጠፋ የከርሰ ምድር ውሃ ወለል። የከርሰ ምድር ውሃ ማጠራቀሚያውና የፓምፕ ነጥቡ በዚህ ከፍታ ላይ ይቆማሉ።';
$ec_lang['lpn_well_identity_tip']='የውሃ ጉድጓድ መግለጫ እና ተለጣፊ ከመልቀቂያ ነጥቡ፣ ማለትም የውሃ ጉድጓዱን መለያ ከሚጋራው መገናኛ፣ ጋር አንድ ናቸው።';
$ec_lang['lpn_well_drawdown_valve']='የደረጃ ቅናሽ ቫልቭ';
$ec_lang['lpn_well_drawdown_curve']='የደረጃ ቅናሽ ኩርባ';
$ec_lang['lpn_well_drawdown_curve_tip']='በእያንዳንዱ የፓምፕ ፍሰት መጠን ከቋሚው የውሃ ደረጃ ከፍታ በታች ያለውን የደረጃ ቅናሽ የሚሰጠው በቤተመዛግብት ሳጥን ውስጥ ያለ ኩርባ። የሄድ ኪሳራ ኩርባ ሲሆን 0፣ 0 ነጥቡን ያካትታል።';
$ec_lang['lpn_well_pump_curve_tip']='ከፓምፕ ደረጃው (ቋሚ የውሃ ደረጃ ከፍታ ሲቀነስ የደረጃ ቅናሽ) ጀምሮ፣ ፓምፑ በእያንዳንዱ ፍሰት የሚጨምረውን ሄድ የሚሰጠው በቤተመዛግብት ሳጥን ውስጥ ያለ ኩርባ። በርካታ ፓምፖች አንድ ኩርባ ሊጠቀሙ ይችላሉ፣ እዚያ ማስተካከልም ሁሉንም ይለውጣል።';
$ec_lang['lpn_assembly_explode_well_tip']='ይህን ወደ ማጠራቀሚያው፣ የደረጃ ቅናሽ ቫልቭ፣ የቫልቭ/ፓምፕ ነጥብ፣ ፓምፕ እና የመልቀቂያ ነጥብ ይለያል፣ እነዚህም በመረቡ ውስጥ እንደ ተራ አካሎች ይቀራሉ።';
$ec_lang['lpn_assembly_explode_welltank_tip']='ይህን ወደ ማጠራቀሚያው፣ የደረጃ ቅናሽ ቫልቭ፣ የቫልቭ/ፓምፕ ነጥብ፣ ፓምፕ፣ የቲ/ማገናኛ ነጥብ፣ ምናባዊ ቧንቧ እና ታንክ ይለያል፣ እነዚህም በመረቡ ውስጥ እንደ ተራ አካሎች ይቀራሉ።';
$ec_lang['lpn_tool_cycle_to']='ወደ {forms} ለመቀየር እንደገና ይጫኑ።';
$ec_lang['lpn_assembly_up_head']='የላይ ሄድ';
$ec_lang['lpn_assembly_down_head']='የታች ሄድ';
$ec_lang['lpn_assembly_explode']='ይለያይ';
$ec_lang['lpn_assembly_explode_tip']='ይህን ወደ ሁለቱ ነጥቦቹና ፓምፑ ይለያል፣ እነዚህም በመረቡ ውስጥ እንደ ተራ አካሎች ይቀራሉ።';
$ec_lang['lpn_assembly_explode_valve_tip']='ይህን ወደ ሁለቱ ነጥቦቹና ቫልቩ ይለያል፣ እነዚህም በመረቡ ውስጥ እንደ ተራ አካሎች ይቀራሉ።';
$ec_lang['lpn_tool_add_virtual_tip']='ርዝመት፣ መጠን፣ ፍጥነት ወይም የሄድ ኪሳራ በሌለው ምናባዊ ቧንቧ ሁለት ነጥቦችን ያገናኛል። የመነሻ ነጥብ ከዚያ የመድረሻ ነጥብ ይምረጡ።';
$ec_lang['lpn_mode_add_virtual']='ሁነታ፦ ምናባዊ ቧንቧ ጨምር። ርዝመት፣ መጠን፣ ፍጥነት ወይም የሄድ ኪሳራ በሌለው ቧንቧ ለማገናኘት የመነሻ ነጥብ ከዚያ የመድረሻ ነጥብ ይምረጡ። መስመሩን ለማጠፍ በመካከል ባለው ክፍት ቦታ ላይ ነጥቦችን ይግለጹ፣ ወይም እንደገና ለመጀመር Escape ይጫኑ። አካሎችን፣ ምልክቶችንና ጽሑፍን ለመቀየር ወይም ለማንቀሳቀስ ወደ ምረጥ ሁነታ ይቀይሩ።';
$ec_lang['lpn_field_virtual_tip']='ምናባዊ ቧንቧ ዜሮ ርዝመት፣ መጠን፣ የጉዞ ጊዜ፣ ፍጥነት እና የሄድ ኪሳራ አለው። ከታች ያሉት ዲያሜትር፣ ሻካሪነት፣ ጥቃቅን ኪሳራ እና ርዝመት ጥቅም ላይ አይውሉም። ሲነሳ ተራ ቧንቧ ይሆናል።';
$ec_lang['lpn_field_virtual_length0']='ምናባዊ ቧንቧ (ርዝመት = 0)';
$ec_lang['lpn_pane_pasted_by_id']='የተዘመኑ ረድፎች ({updated})። ወደ መረቡ የተጨመሩ ረድፎች ({created})።';
$ec_lang['lpn_pane_pasted_by_id_skipped']='የተዘመኑ ረድፎች ({updated})። ወደ መረቡ የተጨመሩ ረድፎች ({created})። ያልተቀየሩ ክፍሎች ({skipped})።';
$ec_lang['lpn_pane_paste_mix']='በዚህ ለጥፍ ውስጥ ያሉ ረድፎች ({n})። መለያቸው ቀድሞውኑ በሠንጠረዡ ውስጥ ያለ ረድፎች ({old})፦ ለጥፍ በእነዚያ ረድፎች ውስጥ ያሉትን ዋጋዎች ይተካል። አዲስ መለያ ያላቸው ረድፎች ({new})፦ ለጥፍ በሠንጠረዡ ታች ይጨምራቸዋል። ሁለቱንም ለማድረግ ለጥፍን ጠቅ ያድርጉ። ምንም ላለመቀየር ሰርዝን ጠቅ ያድርጉ።';
$ec_lang['lpn_pane_paste_cols_past']='ከሠንጠረዡ መጨረሻ በላይ ያሉ ዓምዶች ({n}) አልተለጠፉም።';
$ec_lang['lpn_pane_paste_rows_past']='ከሠንጠረዡ መጨረሻ በላይ ያሉ ረድፎች ({n}) አልተለጠፉም።';
$ec_lang['lpn_field_dem_follow']='DEMን ተከተል';
$ec_lang['lpn_field_dem_follow_tip']='ሲመረጥ፣ የመሬቱ ከፍታ ነጥቡ ሲቀመጥ ወይም ሲንቀሳቀስ እና ፕሮጀክቱ በተከፈተ ቁጥር ከMapbox DEM ይዘምናል። ከፍታ መተየብ DEMን ተከተልን ያጠፋል።';
$ec_lang['lpn_field_tank_initvol']='የመጀመሪያ መጠን';
$ec_lang['lpn_popup_pressure_tank']='የግፊት ታንክ {id}';
$ec_lang['lpn_guide_lib_cset_term']='የመቆጣጠሪያ ስብስቦች';
$ec_lang['lpn_guide_lib_cset_def']='<p>የፕሮጀክት መቆጣጠሪያዎችና ህጎች በመቆጣጠሪያ ስብስቦች ውስጥ ይቀመጣሉ። እያንዳንዱ ፕሮጀክት በአንድ ስብስብ ይጀምራል፣ እሱም የመጀመሪያው ስብስብ ነው። በ<strong>መቆጣጠሪያዎች</strong> እና በ<strong>ህጎች</strong> ላይኛ ክፍል፣ <strong>የመቆጣጠሪያ ስብስብ</strong> ረድፍ የሚታየውንና የሚስተካከለውን ስብስብ ይመርጣል። ባዶ ስብስብ ለማግኘት <strong>አዲስ ስብስብ</strong>ን፣ ወይም የሚታየውን ስብስብ ቅጂ ለማግኘት <strong>ስብስብ ቅዳ</strong>ን ጠቅ ያድርጉ፤ የተለየ የአሠራር ሥርዓት የሚሠራው በዚህ መንገድ ነው። <strong>ስብስብ ዳግም ሰይም</strong> እና <strong>ስብስብ ሰርዝ</strong> በሚታየው ስብስብ ላይ ይሠራሉ። የመጀመሪያው ስብስብ ዳግም ሊሰየም ይችላል፣ ሊሰረዝ ግን አይችልም።</p><p><strong>የውሃ ጉድጓድ</strong> የሚጽፈው የፓምፕ ማብራትና ማጥፋት መቆጣጠሪያ የመረቡ ነው፣ ስለዚህ በሁሉም ስብስብ ውስጥ ይተገበራል እና በእያንዳንዱ ውስጥ ለንባብ-ብቻ ተዘርዝሮ ይታያል። ሩጫ የሚጠቀምበት ስብስብ በ<strong>ቅንብሮች</strong>፣ <strong>ሃይድሮሊክስ</strong> ውስጥ ያለው <strong>የመቆጣጠሪያ ስብስብ</strong> ቅንብር ነው። ሁኔታ እንደ ማንኛውም ቅንብር የራሱን ሊገልጽ ይችላል፣ <strong>የራስ ዋጋዎች አስተዳዳሪ</strong> ደግሞ ይዘረዝረዋል። ምንም ያልገለጸ ሁኔታ ከሚወርስበት ሁኔታ ስብስብ ይጠቀማል፣ መሠረትም ሌላ ካልገለጸ የመጀመሪያውን ስብስብ ይጠቀማል። ስብስብን መሰረዝ ከገለጸው እያንዳንዱ ሁኔታ ያጠፋዋል። የ.inp ፋይል አንድ የመቆጣጠሪያ ስብስብ ይይዛል፣ ስለዚህ ወደ ውጭ መላክ የተከፈተው ሁኔታ የሚጠቀምበትን ስብስብ ይጽፋል፣ የ.inp ፋይልን ማስገባት ደግሞ መቆጣጠሪያዎቹን በመጀመሪያው ስብስብ ውስጥ ያስቀምጣል።</p>';
$ec_lang['lpn_guide_prop_virtual_term']='ምናባዊ ቧንቧዎች';
$ec_lang['lpn_guide_prop_virtual_def']='<p>ምናባዊ ቧንቧ ዜሮ ርዝመት፣ መጠን፣ የጉዞ ጊዜ፣ ፍጥነት እና የሄድ ኪሳራ አለው። ቧንቧ ምናባዊ የሚሆነው <strong>ምናባዊ ቧንቧ</strong> ሳጥኑ ሲመረጥ ወይም <strong>ርዝመቱ</strong> 0 ሲሆን ነው። <strong>ንብረቶች</strong> ከዚያ <strong>ምናባዊ ቧንቧ (ርዝመት = 0)</strong> ያሳያል። አብሮ የተሰራው ፈታች እንደ ቀጥተኛ ግንኙነት ይቆጥረዋል እና ፍጥነቱን 0 ብሎ ይዘግባል። EPANET ርዝመቱ 0 የሆነ ቧንቧን አይቀበልም፣ ስለዚህ ለEPANET እና ወደ ውጭ ለተላከ .inp ፋይል በፕሮጀክቱ ውስጥ ካለው ትልቁ ተራ ቧንቧ በእጥፍ የሰፋ (ምንም ከሌለ 1000 ሚሜ)፣ 0.01 ሜትር ርዝመት ያለው ምትክ ይሰጣል፤ እዚህ እንደ ምናባዊ ቧንቧ ዳግም የሚከፍተው ;VIRTUAL: ማስታወሻ አለው። ተራው EPANET ምትኩን እንደ አጭርና ሰፊ ቧንቧ ያነበዋል።</p>';
$ec_lang['lpn_units_convert_q']='ግብዓቶችን ከ{old} ወደ {new} ይቀየሩ?';
$ec_lang['lpn_units_keep']='አቆይ';
$ec_lang['lpn_units_convert_note']='ቀይር እያንዳንዱን ቁጥር በአዲሱ መለኪያ ክፍል እንደገና ይጽፋል፣ በተሰጠው የአስርዮሽ ቦታዎች ያጠጋል፤ ባዶ ማለት ማጠጋት የለም ማለት ነው። አቆይ እያንዳንዱን ቁጥር እንደተተየበ ይተዋል እና በአዲሱ መለኪያ ክፍል ያነበዋል። ቀልብስ ቅየራን ይመልሳል።';
$ec_lang['lpn_units_convert_drawn']='ስዕሉ በርዝመት መለኪያ ክፍል ስለሆነ የቧንቧ ርዝመቶች፣ የታንክ ዲያሜትሮች እና የግድግዳ ኮፊሸንት እንደተተየቡ ይቆያሉ። አቆይ ቁልፍ እነዚያን ቁጥሮች በአዲሱ መለኪያ ክፍል እንደገና ይተረጉማል። ከስዕሉ ጋር ለመቀየር ፋይል፣ እንደ… ቀይርን ይምረጡ።';
$ec_lang['lpn_units_length_stayed']='የርዝመት መለኪያ ክፍሉ {unit} ሆኖ ቀርቷል።';
$ec_lang['lpn_field_pump_power']='የፓምፕ ኃይል';
$ec_lang['lpn_units_scn_settings']='በሁኔታዎች ውስጥ የተተኩ ቅንብሮች';
$ec_lang['lpn_units_zero_warn']='⚠ ወደ 0 የሚቀየሩ ዋጋዎች አሉ ({n})።';
$ec_lang['lpn_morph_exploded']='ዓይነት ቀይር {ids}ን እንደ ይለያይ ወደ ተራ አካሎች ለየ። ቀልብስ ይመልሰዋል።';
$ec_lang['lpn_assembly_exploded']='{id}ን ወደ ተራ አካሎች ለየ። ቀልብስ ይመልሰዋል።';
$ec_lang['lpn_assembly_deleted']='{id} ከ{parts} ጋር ተሰርዟል። ቀልብስ ይመልሰዋል።';
$ec_lang['lpn_edit_reverse']='አቅጣጫ ገልብጥ';
$ec_lang['lpn_reverse_off_tip']='መጀመሪያ ቧንቧ፣ ፓምፕ ወይም ቫልቭ ይምረጡ።';
$ec_lang['lpn_reverse_none']='መጀመሪያ ቢያንስ አንድ ቧንቧ፣ ፓምፕ ወይም ቫልቭ ይምረጡ።';
$ec_lang['lpn_reverse_done']='የተገለበጡ ግንኙነቶች፦ {n}።';
$ec_lang['lpn_reverse_cv']='አሁን ፍሰትን በሌላ አቅጣጫ የሚያሳልፉ ቼክ ቫልቮች፦ {n}።';
$ec_lang['lpn_reverse_skipped']='ያልተገለበጡ፦ {n} (የፓምፕ+፣ የቫልቭ+ ወይም የውሃ ጉድጓድ አካል)።';
$ec_lang['lpn_pick_chooser_label']='ከዚህ ውስጥ አንዱን አካል ይምረጡ';
$ec_lang['lpn_paste_skip_pattern']='ያልተለጠፉ፦ {n} (ስርዓቱ በዚህ ፕሮጀክት ውስጥ የለም)።';
$ec_lang['lpn_pgraph_which']='የትኛው ንዑስ አካል ይሳል?';
$ec_lang['lpn_wtg_export_lost_scenario']='ሁኔታ {ids} አልተጻፈም፦ {value}';
$ec_lang['lpn_wtg_export_scn_root']='የራሱ መሠረት ነው፣ የሚጻፉትም የመሠረት ንዑስ ሁኔታዎች ብቻ ናቸው።';
$ec_lang['lpn_wtg_export_scn_nested']='የሚጻፉት የመሠረት ንዑስ ሁኔታዎች ብቻ ናቸው።';
$ec_lang['lpn_wtg_export_scn_switching']='ፓምፖቹና መቆጣጠሪያዎቹ ከመሠረት በተለየ ጊዜ ይቀያየራሉ፣ ፋይሉ ደግሞ የመሠረትን የመቀያየር መርሐ ግብር ብቻ ይገልጻል።';
$ec_lang['lpn_wtg_export_scn_what_assets']='የተጨመሩ ወይም የተወገዱ አካሎች';
$ec_lang['lpn_wtg_export_scn_what_demand_rows']='የፍላጎቶች ብዛት ወይም የፍላጎት ስርዓት';
$ec_lang['lpn_wtg_export_scn_what_pv_elev']='የፓምፕ ወይም ቫልቭ ከፍታ';
$ec_lang['lpn_wtg_export_scn_what_file']='የፕሮጀክት ቅንብሮች';
$ec_lang['lpn_wtg_export_scn_what_other']='ሌሎች ንብረቶች';
$ec_lang['lpn_wtg_export_scn_unreadable']='መረቡ ሊነበብ አልቻለም።';
$ec_lang['lpn_wtg_export_scn_name']='ስሙ በፋይሉ ውስጥ በአንድ ሁኔታ ወይም አማራጭ አስቀድሞ ጥቅም ላይ ውሏል።';
$ec_lang['lpn_wtg_export_scn_layout']='የአብነት ፋይሉ ለመቅዳት ረድፎች ስለሌሉት የሚጻፍበት ቦታ የለም።';
$ec_lang['lpn_wtg_export_scn_unsupported']='ይህ ወደ ውጭ መላክ በማይጽፋቸው ንብረቶች ከመሠረት ይለያል፦ {value}።';
$ec_lang['lpn_wtg_export_scn_rule']='ሁኔታ የሚጻፈው ከመሠረት በቧንቧ ዲያሜትር፣ በቧንቧ ሻካሪነት፣ በመገናኛ ከፍታ ወይም በመገናኛ ፍላጎት ሲለይ ብቻ ነው።';
$ec_lang['lpn_wtg_export_scn_autolength']='የመገናኛ ከፍታን ይለውጣል፣ ስዕሉን የሚከተሉ የቧንቧዎች ርዝመትም ({value}) ከእሱ ጋር ይለወጣል። ይህን ሁኔታ ለመጻፍ እነዚያን ርዝመቶች ይተይቡ።';
$ec_lang['lpn_wtg_export_scn_what_auto_length']='ስዕሉን የሚከተሉ የቧንቧዎች ርዝመት';
$ec_lang['lpn_wtg_export_holds_children']='መሠረት ሁኔታን እና የመሠረት ንዑስ ሁኔታዎችን ({n}) ይይዛል፦ {scenarios}።';
$ec_lang['lpn_inp_drop_assembly']='ፋይሉ እነዚህን ፓምፖች በሌሉ ነጥቦች ያሰባስባል፣ ስለዚህ ቡድኑ አልተመለሰም። ሌሎቹ ነጥቦችና ፓምፖች እንደ ተራ አካሎች ገብተዋል።';
$ec_lang['lpn_inp_drop_assembly_id']='እነዚህ ቡድኖች መለያ ከሌላ ቡድን ጋር ይጋራሉ፣ ስለዚህ አልተመለሱም። ነጥቦቻቸውና ግንኙነቶቻቸው እንደ ተራ አካሎች ገብተዋል።';
$ec_lang['lpn_inp_drop_assembly_kind']='እነዚህ ቡድኖች ቡድኑ የሚፈልገው ዓይነት ያልሆነ አካልን ይጠቅሳሉ፣ ለምሳሌ ፓምፕ ያልሆነ ፓምፕ ወይም ታንክ ያልሆነ ታንክ፣ ስለዚህ አልተመለሱም። ነጥቦቻቸውና ግንኙነቶቻቸው እንደ ተራ አካሎች ተይዘዋል።';
$ec_lang['lpn_inp_drop_assembly_malformed']='እነዚህ ;ASSEMBLY መስመሮች ይህ ገጽ በሚጽፈው መልክ አይደሉም፣ ስለዚህ ከእነሱ ምንም ቡድን አልተመለሰም።';
$ec_lang['lpn_inp_drop_well_tank']='እነዚህ ከታንክ ጋር የአንድ ነጥብ የውሃ ጉድጓዶች ናቸው፣ ይህ ገጽ ከአሁን በኋላ የማይስለው መልክ። ማጠራቀሚያው፣ የደረጃ ቅናሽ ቫልቩ፣ ፓምፑ፣ ቲው፣ ምናባዊ ቧንቧው እና ታንኩ እንደ ተራ አካሎች፣ የፓምፕ መቆጣጠሪያዎቹም እንደ ተራ መቆጣጠሪያዎች ተይዘዋል።';
$ec_lang['lpn_inp_drop_missing_default_pattern']='የዚህ ፋይል የስርዓት አማራጭ ፋይሉ የማይገልጸውን ስርዓት ይጠቅሳል። EPANET ስርዓት ለማይገልጽ ፍላጎት ምንም ስርዓት አይተገብርም፣ ስለዚህ እነዚያ ፍላጎቶች ቋሚ ናቸው፣ ይህ ገጽም እንዲሁ ያደርጋል።';
$ec_lang['lpn_settings_elev_source_follow']='Mapbox DEM፣ ከDEMን ተከተል ጋር';
$ec_lang['lpn_follow_kept']='Mapbox DEM ለእነዚህ ነጥቦች አልተነበበም፣ ከፍታቸውን ይይዛሉ፦ {ids}።';
$ec_lang['lpn_follow_unavailable']='DEMን ተከተል ጂኦግራፊያዊ ፕሮጀክት እና Mapbox DEM ይፈልጋል፣ እሱም እዚህ አይገኝም።';
$ec_lang['lpn_follow_opened']='በDEMን ተከተል ከMapbox DEM የተዘመኑ ከፍታዎች፦ {n}።';
$ec_lang['lpn_pane_paste_units_asis']='የተለያየ መለኪያ ክፍል ያላቸው ርዕሶች፦ {cols}። ቁጥሮቹ እንደተተየቡ፣ በዚህ ፕሮጀክት መለኪያ ክፍሎች ተወስደዋል።';
$ec_lang['lpn_pane_paste_refs_unknown']='በዚህ ፕሮጀክት ውስጥ የሌሉ ስርዓቶች፦ {ids}። እነዚያ ሴሎች ሳይቀየሩ ቀርተዋል።';
$ec_lang['lpn_settings_control_set']='የመቆጣጠሪያ ስብስብ';
$ec_lang['lpn_settings_control_set_tip']='ይህ ሁኔታ የሚያስኬዳቸው መቆጣጠሪያዎችና ህጎች። የመቆጣጠሪያ ስብስቦች የሚሠሩት በቤተመዛግብት፣ በመቆጣጠሪያዎች ስር ነው።';
$ec_lang['lpn_ctlset_new']='አዲስ ስብስብ';
$ec_lang['lpn_ctlset_new_tip']='ባዶ የመቆጣጠሪያ ስብስብ ይሠራል።';
$ec_lang['lpn_ctlset_new_prompt']='የአዲሱ የመቆጣጠሪያ ስብስብ ስም።';
$ec_lang['lpn_ctlset_copy']='ስብስብ ቅዳ';
$ec_lang['lpn_ctlset_copy_tip']='የሚታየውን የመቆጣጠሪያ ስብስብ ቅጂ ይሠራል፣ እንዲለያይ ለማድረግ።';
$ec_lang['lpn_ctlset_copy_prompt']='የመቆጣጠሪያ ስብስብ {name} ቅጂ ስም።';
$ec_lang['lpn_ctlset_rename']='ስብስብ ዳግም ሰይም';
$ec_lang['lpn_ctlset_rename_tip']='የሚታየውን የመቆጣጠሪያ ስብስብ ስም ይቀይራል። የሚጠቀሙት ሁኔታዎች አዲሱን ስም ይከተላሉ።';
$ec_lang['lpn_ctlset_rename_prompt']='ለመቆጣጠሪያ ስብስብ {name} አዲስ ስም።';
$ec_lang['lpn_ctlset_delete']='ስብስብ ሰርዝ';
$ec_lang['lpn_ctlset_delete_tip']='የሚታየውን የመቆጣጠሪያ ስብስብ ከመቆጣጠሪያዎቹና ከህጎቹ ጋር ይሰርዛል።';
$ec_lang['lpn_ctlset_delete_first_tip']='የመጀመሪያው የመቆጣጠሪያ ስብስብ ሊሰረዝ አይችልም። ስሙ ሊቀየር ይችላል።';
$ec_lang['lpn_ctlset_delete_confirm']='የመቆጣጠሪያ ስብስብ {name}ን እና የያዛቸውን የመቆጣጠሪያና የህጎች መስመሮች ({n}) ይሰርዙ?';
$ec_lang['lpn_ctlset_delete_users']='እነዚህ ሁኔታዎች ይገልጹታል እና በምትኩ የሚወርሱትን ስብስብ ይጠቀማሉ፦ {list}።';
$ec_lang['lpn_ctlset_name_empty']='የመቆጣጠሪያ ስብስብ ስም ያስፈልገዋል።';
$ec_lang['lpn_ctlset_name_taken']='{name} የተባለ የመቆጣጠሪያ ስብስብ አስቀድሞ አለ።';
$ec_lang['lpn_ctlset_import']='ሌሎች የመቆጣጠሪያ ስብስቦች';
$ec_lang['lpn_ctlset_import_renamed']='ዳግም ተሰይመዋል፣ ምክንያቱም ይህ ፕሮጀክት ተመሳሳይ ስም ያለው ስብስብ አስቀድሞ አለው፦ {names}።';
$ec_lang['lpn_ctlset_runs_note']='የተከፈተው ሁኔታ የሚጠቀመው {name}ን ነው፣ የሚታየውን ስብስብ አይደለም።';
$ec_lang['lpn_ctlset_load_renamed']='እነዚህ የመቆጣጠሪያ ስብስቦች ስም ከሌላ ስብስብ ጋር ተጋርተው ነበር፣ ስለዚህ ዳግም ተሰይመዋል፦ {names}።';
$ec_lang['lpn_ctlset_missing']='⚠ {name} የተባለ የመቆጣጠሪያ ስብስብ የለም። የሚሰራው ስብስብ {used} ነው።';
$ec_lang['lpn_ctlset_import_made']='በፋይሉ ውስጥ ያለው የመጀመሪያ የመቆጣጠሪያ ስብስብ {name} ይባላል። ይህ ፕሮጀክት በዚያ ስም ስብስብ የለውም፣ ስለዚህ እንደ አዲስ ስብስብ ገብቷል።';
$ec_lang['lpn_field_pump_power_kw']='ኃይል (kW)';
$ec_lang['lpn_field_pump_power_hp']='ኃይል (hp)';
$ec_lang['lpn_field_pump_power_tip']='ፓምፑ በማንኛውም ፍሰት ለውሃው የሚያደርሰው ቋሚ ኃይል (የፓምፕ EPANET POWER ቅንብር)። በUS የፍሰት መለኪያ ክፍሎች ፈረስ ጉልበት፣ በሌሎች ኪሎዋት። ፓምፕ ኃይልን ወይም የሄድ ኩርባን ይገልጻል፤ አንዱን ማስገባት ሌላውን ያጠፋል።';
$ec_lang['lpn_inp_drop_pump_power_invalid']='እነዚህ ፓምፖች ከዜሮ በላይ ቁጥር ያልሆነ ኃይል ይገልጻሉ። EPANET እንዲህ ያለ ፋይል አይቀበልም። ጽሑፉ እንደተጻፈ ተጠብቋል፣ ኃይል ወይም የሄድ ኩርባ እስኪገልጹ ድረስ መረቡ ሲፈታ ፓምፖቹ ውድቅ ይደረጋሉ።';
$ec_lang['lpn_diag_pump_power_invalid']='የእነዚህ ፓምፖች ኃይል ከዜሮ በላይ ቁጥር አይደለም። ከዜሮ በላይ ኃይል ይግለጹ ወይም የሄድ ኩርባ ይምረጡ፦';
$ec_lang['lpn_inp_drop_pump_power_curve']='እነዚህ ፓምፖች ኃይልንም የሄድ ኩርባንም ይገልጻሉ። በEPANET እንደሚደረገው፣ መጨረሻ የተገለጸው ተጠብቋል ሌላው ተትቷል።';
$ec_lang['lpn_crit_nosupply']='አቅርቦት የሌላቸው';
$ec_lang['lpn_diag_well_no_curve']='እነዚህ የውሃ ጉድጓዶች የደረጃ ቅናሽ ኩርባ እና የፓምፕ ሄድ ኩርባ ያስፈልጋቸዋል። በእያንዳንዱ የውሃ ጉድጓድ ንብረቶች ሳጥን ውስጥ ሁለቱንም ይምረጡ፦';
$ec_lang['lpn_diag_well_levels']='እነዚህ የውሃ ጉድጓዶች ከፓምፕ ማጥፊያ ደረጃ በታች የሆነ የፓምፕ ማብሪያ ደረጃ ያስፈልጋቸዋል፣ ሁለቱም በታንኩ ዝቅተኛና ከፍተኛ ጥልቀት መካከል። በእያንዳንዱ የውሃ ጉድጓድ ንብረቶች ሳጥን ውስጥ ያስተካክሏቸው፦';
$ec_lang['lpn_field_well_pump_on']='ፓምፕ ከታች ሲሆን ይብራ';
$ec_lang['lpn_field_well_pump_on_tip']='ፓምፑ የሚጀምርበት የታንክ ጥልቀት ከዚህ በታች ነው። ራስ-ሰር መቆጣጠሪያ ላለማድረግ ሁለቱንም ባዶ ይተዉ። የውሃ ጉድጓዱ ይህንንና የፓምፕ ማጥፊያ ደረጃውን በፓምፑ ላይ እንደ ሁለት መቆጣጠሪያዎች ይጽፋል፣ እነሱም በቤተመዛግብት ሳጥን ውስጥ በመቆጣጠሪያዎች ስር ይታያሉ።';
$ec_lang['lpn_field_well_pump_off']='ፓምፕ ከላይ ሲሆን ይጥፋ';
$ec_lang['lpn_field_well_pump_off_tip']='ፓምፑ የሚቆምበት የታንክ ጥልቀት ከዚህ በላይ ነው። ከፓምፕ ማብሪያ ደረጃ መብለጥ አለበት፣ ሁለቱም በታንኩ ዝቅተኛና ከፍተኛ ጥልቀት መካከል መሆን አለባቸው።';
$ec_lang['lpn_field_well_pt_on_tip']='ፓምፑ የሚጀምርበት የመለኪያ ግፊት ከዚህ በታች ነው። ይህ በቤተመዛግብት ሳጥን ውስጥ በመቆጣጠሪያዎች ስር በፓምፕ መቆጣጠሪያ ውስጥ እንደ ግፊት ሄድ (የታንኩ ደረጃ) ይቀመጣል።';
$ec_lang['lpn_field_well_pt_off_tip']='ፓምፑ የሚቆምበት የመለኪያ ግፊት ከዚህ በላይ ነው። ከፓምፕ ማብሪያ ግፊት መብለጥ አለበት።';
$ec_lang['lpn_field_well_pt_empty']='የባዶ ግፊት';
$ec_lang['lpn_field_well_pt_empty_tip']='ታንኩ ውሃ ሳይኖረው የአየር ሙሌቱ የመለኪያ ግፊት፣ ቅድመ ሙሌቱ። ከፓምፕ ማብሪያ ግፊት 2 psi በታች ለማድረግ ባዶ ይተዉ።';
$ec_lang['lpn_field_well_pt_volume']='ጠቅላላ የታንክ መጠን';
$ec_lang['lpn_field_well_pt_volume_tip']='የታንኩ ጠቅላላ መጠን፣ ውሃና አየር ተደምረው። የመጀመሪያው የታንክ መጠን 20 ጋሎን (2.7 ኩቢክ ጫማ) ወይም 76 ሊትር (0.076 ኩቢክ ሜትር) ነው፣ ይህም የተለመደ የአንድ ቤት መጠን ነው። የውሃ ጉድጓዱ የታንኩን የመጠን ኩርባ ከዚህ መጠን፣ ከግፊቶቹና ከቦይል ሕግ ይጽፋል፣ የከባቢ አየር ግፊት 14.7 psi ተብሎ ይወሰዳል።';
$ec_lang['lpn_field_well_pt_on_head']='የፓምፕ ማብሪያ ግፊት ሄድ';
$ec_lang['lpn_field_well_pt_off_head']='የፓምፕ ማጥፊያ ግፊት ሄድ';
$ec_lang['lpn_field_well_pt_head_tip']='የፓምፕ ማብሪያ ወይም ማጥፊያ ግፊት እንደ የውሃ ሄድ። የፓምፕ መቆጣጠሪያዎችን የሚያስነሳው የታንኩ ደረጃ ነው።';
$ec_lang['lpn_tank_associated']='ከውሃ ጉድጓድ {id} ጋር የተያያዘ። የመጠንና የመቆጣጠሪያ ንብረቶችን እዚያ ይቀይሩ።';
$ec_lang['lpn_diag_demand_pattern_refused']='እነዚህ መገናኛዎች የሌለ የፍላጎት ስርዓት ይጠቅሳሉ። በእያንዳንዱ ንብረቶች ሳጥን ውስጥ በቤተመዛግብት ውስጥ ያለ ስርዓት ይምረጡ፣ ወይም ስርዓቱን ያጽዱ፦';
