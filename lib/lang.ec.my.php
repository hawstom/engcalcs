<?php

// All missing text declarations will fall back to English.

$ec_lang['u_depthFrac']='အပိုင်းကိန်း';
$ec_lang['u_depthPercent']='%';
$ec_lang['u_ft2']='ft^2';
$ec_lang['u_ft3ps']='cfs';
$ec_lang['u_ft']='ft';
$ec_lang['u_fth2o']='ft H2O';
$ec_lang['u_ftps']='ft/sec';
$ec_lang['u_gpm']='gpm';
$ec_lang['u_gradePercent']='% လျောစောင်း';
$ec_lang['u_grade']='လျောစောင်း';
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
$ec_lang['u_s']='sec';
$ec_lang['u_hr']='hr';
$ec_lang['u_day']='day';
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
$ec_lang['menu_brand']='HawsEDC တွက်ချက်မှုကိရိယာများ';
$ec_lang['menu_main_hydraulics']='ဟိုက်ဒရောလစ်';
$ec_lang['menu_help']='အကူအညီ';
$ec_lang['menu_libre']='လွတ်လပ်သော ဆော့ဖ်ဝဲ';
$ec_lang['template_welcome']='သင့်ကြောက်ရွံ့မှုများကို တံခါးဝတွင် ချန်ထားပါ; ချစ်ခြင်းမေတ္တာသည် ဤနေရာ၌ ကျွန်ုပ်တို့၏ဘာသာစကားဖြစ်သည်။ သင်သည် အရာခပ်သိမ်းကို ဖျက်ဆီးနေသည်မဟုတ်ပါ။ <a target="_blank" href="https://hawsedc.com/download.php">အခမဲ့ HawsEDC AutoCAD ကိရိယာများ</a>ကိုလည်း ခံစားပါ။';
$ec_lang['template_feedback']='ဒီစာမျက်နှာက စာသားတွေကို ပိုကောင်းအောင် အကြံပြုနိုင်ပါသလား၊ ဒါမှမဟုတ် တခြားဘာအကြံမဆို ရှိပါသလား။ ကူညီချင်ပါသလား၊ ဒါမှမဟုတ် ဒီလိုကိရိယာမျိုး ဖန်တီးတတ်အောင် သင်လေ့လာချင်ပါသလား။ ကျွန်ုပ်ကို ဆက်သွယ်ပါ။';
$ec_lang['template_printable_title']='မှတ်တမ်းတင်ရာ ခေါင်းစဉ်';
$ec_lang['template_printable_subtitle']='မှတ်တမ်းတင်ရာ အမည်ငယ်';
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
$ec_lang['consent_body']='ကျွန်ုပ်တို့ သင့်ကို ထပ်မရေတွက်မိစေရန် ဤဘရောက်ဇာတွင် ကျပန်းကုဒ်တစ်ခု သိမ်းဆည်းခွင့်ပြုပါမည်လား။ ကုဒ်ကို ထိုအချိန်တွင်ပင် ဖန်တီးထားခြင်းဖြစ်ပြီး သင့်အကြောင်းလည်းကောင်း၊ သင့်စက်အကြောင်းလည်းကောင်း ဘာမျှ မပြောပြပါ။ သင်ရိုက်ထည့်သည့်အရာကိုလည်း မှတ်တမ်းမတင်ပါ။';
// Edited by TGH 2026-09-07
$ec_lang['lpn_time_run_tip']='ဤကွန်ရက်ကို ဟိုက်ဒရောလစ် အချိန်အဆင့်တိုင်းတွင် ဖြေရှင်းသည်။';
$ec_lang['consent_accept']='ဤတောင်းဆိုချက်ကို လက်ခံမည်';
$ec_lang['consent_accept_all']='အမြဲတမ်း လက်ခံမည်';
$ec_lang['consent_decline']='အမြဲတမ်း ငြင်းပယ်မည်';
$ec_lang['consent_current_granted']='သင်ခွင့်ပြုခဲ့ပါသည်။ ဤဘရောက်ဇာသည် ကျွန်ုပ်တို့ ရေတွက်နိုင်ရန် ကျပန်းကုဒ်တစ်ခုကို သိမ်းထားပါသည်။';
$ec_lang['consent_current_denied']='သင်ငြင်းပယ်ခဲ့ပါသည်။ ဤဘရောက်ဇာပရိုဖိုင်အတွက် မှတ်တမ်းတင်ခြင်းကို ကန့်သတ်ရန် ဘာမျှ မသိမ်းဆည်းပါ။';
$ec_lang['consent_region_label']='ရေတွက်ရေးကုဒ်နှင့် ပတ်သက်၍ သင်၏ရွေးချယ်မှု။';
$ec_lang['consent_settings_link']='ကွတ်ကီး ဆက်တင်များ';
$ec_lang['privacy_link']='ကိုယ်ရေးလုံခြုံမှု ကြေညာချက်';
$ec_lang['terms_link']='အသုံးပြုမှု စည်းမျဉ်းများ';
$ec_lang['index_main_title']='အခမဲ့ အွန်လိုင်း အင်ဂျင်နီယာ တွက်ချက်မှုကိရိယာများ';
$ec_lang['index_meta_desc_plain']='ပိုက်၊ ရေလမ်းကြောင်း၊ ရေလွှမ်းတမံနှင့် ဆည်မြောင်းအတွက် အခမဲ့ ဟိုက်ဒရောလစ် အင်ဂျင်နီယာ တွက်ချက်စက်များ။ သင့်ဘရောက်ဇာထဲတွင် အလုပ်လုပ်ပြီး အင်တာနက်မရှိဘဲလည်း (အော့ဖ်လိုင်း) အသုံးပြုနိုင်ပြီး ဘာသာစကား ၂၇ မျိုးဖြင့် ရရှိနိုင်ပါသည်။';
$ec_lang['calc_set_units']='ယူနစ်သတ်မှတ်ရန်:';
$ec_lang['calc_set_units_tip']='အကွက်အားလုံး၏ ယူနစ်ကို တစ်ပြိုင်နက် သတ်မှတ်သည်။ ဖျက်ဆီးမှု မရှိပါ - သင်ထည့်သွင်းထားသော ဂဏန်းများသည် ရှိသည့်အတိုင်း ဆက်ရှိပြီး တစ်ခုစီကို ယခု ယူနစ်အသစ်ဖြင့် ဖတ်သည်။ 6 သည် 6 အဖြစ်ပင် ဆက်ရှိသော်လည်း ယခု မီလီမီတာ 6 အစား လက်မ 6 ကို ဆိုလိုသည်။';
$ec_lang['calc_units_us']='US';
$ec_lang['calc_units_si']='SI';
$ec_lang['calc_defaults']='ပုံမှန်သို့ ပြန်ယူပါ';
$ec_lang['calc_defaults_confirm']='တွက်ချက်မှုကိရိယာကို မူလ ပုံမှန် တန်ဖိုးများသို့ ပြန်လည်သတ်မှတ်မလား?';
$ec_lang['points_data_note']='(သို့မဟုတ် ဒေတာနေရာကို အသုံးပြု၍ ကူးယူ/ကူးထည့်ပါ)';
$ec_lang['points_data_heading']='တွက်ချက်စက် ဒေတာ<br />(ပုံစံကြည့်ရန် ကူးယူ ကို သုံးပါ)';
$ec_lang['points_data_points_heading']='အမှတ်များ ဒေတာ<br />(ပုံစံကြည့်ရန် ကူးယူ ကို သုံးပါ)';
$ec_lang['points_data_copy']='ကူးယူ';
$ec_lang['points_data_paste']='ကူးထည့်';
$ec_lang['points_data_msg_line']='ဘာမျှ မကူးထည့်ထားပါ။ လိုင်း {n} ကို အကွာအဝေးနှင့် အမြင့်အဖြစ် ဖတ်၍ မရပါ။';
$ec_lang['points_data_msg_none']='ဘာမျှ မကူးထည့်ထားပါ။ အကွာအဝေးနှင့် အမြင့် အတွဲများ မတွေ့ပါ။';
$ec_lang['calc_inputs']='ထည့်သွင်းချက်များ';
$ec_lang['calc_results']='ရလဒ်များ';
$ec_lang['view_hide_line']='[ဤစာကြောင်း ဝှက်ရန်]';
$ec_lang['view_printable']='မှတ်တမ်းတင်နိုင်သောဗားရှင်း (ပြန်ရယူရန် ပြန်လည်တင်/ရှင်းလင်းပါ)';
$ec_lang['ec_name_label']='ဤတွက်ချက်မှုကိုသိမ်းဆည်းပါ:';
$ec_lang['ec_name_placeholder']='အမည်';
$ec_lang['ec_name_tip']='ထည့်သွင်းချက်များကို URL သို့သိမ်းဆည်းကာ စာမှတ်မုံးခြင်း၊ မှတ်တမ်းများ ပြန်လည်ရယူခြင်းနှင့် မျှဝေခြင်းအတွက်ဖြစ်သည်။';
$ec_lang['calc_copy_link']='လင့်ခ် ကူးယူရန်';
$ec_lang['ec_related_calcs']='ဆက်စပ်တွက်ချက်စက်များ:';
$ec_lang['calc_copy_link_done']='ကူးယူပြီးပါပြီ!';
// Darcy-Weisbach. See mphl_ for missing text.
$ec_lang['dw_main_menu']='Darcy-Weisbach ပိုက်လိုင်း ဖိမြင့်ဆင့်ဆုံးရှုံးမှု';
$ec_lang['dw_main_title']='အခမဲ့ အွန်လိုင်း Darcy-Weisbach ပိုက်လိုင်း ဖိမြင့်ဆင့်ဆုံးရှုံးမှု တွက်ချက်မှုကိရိယာ';
$ec_lang['dw_main_desc']='သတ်မှတ်အချင်း၊ ကြမ်းတမ်းမှုနှင့် စီးဆင်းမှုတွင် Darcy-Weisbach ပိုက်လိုင်း ဖိမြင့်ဆင့်ဆုံးရှုံးမှု';
$ec_lang['dw_roughness']='e';
$ec_lang['dw_roughness_tip']='ပိုက်နံရံ၏ အကြမ်းတမ်းအမြင့်, e။ ပုံမှန်တန်ဖိုးများ: သံမဏိ (အသစ်) 0.046 mm, သံမဏိ (အသုံးပြုပြီး) 0.15 mm, HDPE 0.003 mm, PVC/uPVC 0.0015 mm, ကွန်ကရစ် 0.3–3 mm။';
$ec_lang['dw_kinematic_viscosity']='<span class="ec-help" title="သန့်ရှင်းသောရေအတွက် 20°C တွင် 1×10⁻⁶ m²/s ဖြစ်သည်">ရွေ့လျားမှုဆိုင်ရာ စေးကပ်မှု, ν <span class="ec-tip">?</span></span>';
$ec_lang['dw_kinematic_viscosity_short']='ရွေ့လျားမှုဆိုင်ရာ စေးကပ်မှု, ν';
$ec_lang['dw_kinematic_viscosity_tip']='သန့်ရှင်းသောရေအတွက် 20°C တွင် 1×10⁻⁶ m²/s ဖြစ်သည်';
$ec_lang['dw_reynolds_number']='Reynolds ကိန်း, Re';
$ec_lang['dw_flow_regime']='စီးဆင်းမှုပုံစံ';
$ec_lang['dw_regime_laminar']='ညင်သာသောစီးဆင်းမှု (laminar)';
$ec_lang['dw_regime_transitional']='အသွင်ကူးပြောင်းမှု (transitional)';
$ec_lang['dw_regime_turbulent']='လှုပ်ရှားသောစီးဆင်းမှု (turbulent)';
$ec_lang['dw_friction_factor_method']='ပွတ်တိုက်မှုကိန်း နည်းလမ်း';
$ec_lang['dw_friction_factor']='ပွတ်တိုက်မှုကိန်း, f';
// Hazen-Williams. See mphl_ for missing text.
$ec_lang['hw_main_menu']='Hazen-Williams ပိုက်လိုင်း ဖိမြင့်ဆင့်ဆုံးရှုံးမှု';
$ec_lang['hw_main_title']='အခမဲ့ အွန်လိုင်း Hazen-Williams ပိုက်လိုင်း ဖိမြင့်ဆင့်ဆုံးရှုံးမှု တွက်ချက်မှုကိရိယာ';
$ec_lang['hw_main_desc']='သတ်မှတ်အချင်း၊ ကြမ်းတမ်းမှုနှင့် စီးဆင်းမှုတွင် Hazen-Williams ပိုက်လိုင်း ဖိမြင့်ဆင့်ဆုံးရှုံးမှု';
$ec_lang['hw_hgl_1']='အောက်ဘက် HGL';
$ec_lang['hw_hgl_2']='အပေါ်ဘက် HGL';
$ec_lang['hw_elev_up']='အပေါ်ဘက် အမြင့်';
$ec_lang['hw_pressure_up']='အပေါ်ဘက် ဖိအား';
$ec_lang['hw_elev_down']='အောက်ဘက် အမြင့်';
$ec_lang['hw_pressure_down']='အောက်ဘက် ဖိအား';
$ec_lang['hw_pressure_check']='ဖိအား စစ်ဆေးမှု';
$ec_lang['hw_pressure_ok_short']='အပေါင်းဖိအား';
$ec_lang['hw_pressure_neg_short']='အနုတ်ဖိအား';
$ec_lang['hw_pressure_neg']='အောက်ဘက်ဖိအားသည် သုညအောက် ကျဆင်းနေသည်။ HGL သည် ပိုက်အောက်သို့ ကျဆင်းနေသဖြင့် ပိုက်သည် အပြည့်မစီးနိုင်ဘဲ ဤရလဒ်သည် မှန်ကန်မှု မရှိနိုင်ပါ။';
$ec_lang['hw_roughness']='Hazen-Williams ကိန်း, C';
$ec_lang['hw_note_1']='<dl><dt>ဤတွက်ချက်စက်သည် အစွန်းနှစ်ဖက်ကြား ပိုက်၏ အနေအထား (profile) ကို ထည့်သွင်းတွက်ချက်ခြင်း မရှိပါ။</dt><dd>၎င်းသည် သင်ထည့်သွင်းသော အပေါ်ဘက်နှင့် အောက်ဘက် အမြင့်များကိုသာ အသုံးပြုသည်။ ကြားရှိ တစ်နေရာရာတွင် မြေပြင်သည် အစွန်းနှစ်ဖက်ထက် ပိုမြင့်တက်နေပါက ထိုမြင့်ရာနေရာ၏ ဖိအားသည် ဤနေရာတွင် တင်ပြထားသော ဖိအားများထက် နိမ့်ပါသည်။ ၎င်းကို စစ်ဆေးရန် အပေါ်ဘက်စွန်းမှ မြင့်ရာနေရာအထိ အလျားဖြင့် တွက်ချက်စက်ကို ထပ်မံအသုံးပြုပါ။</dd><dd>HGL သည် ပိုက်အောက်သို့ ကျဆင်းသည့်နေရာများတွင် ရေသည် အနုတ်ဖိအားအောက်တွင် ရှိသည်။ လေသည် ရေထဲမှ ခွဲထွက်လာနိုင်ပြီး၊ နံရံပါးသော ပိုက်ပြိုကျနိုင်ကာ၊ ညစ်ညမ်းသော မြေအောက်ရေသည် ဆက်စပ်ချိတ်ဆက်ရာနေရာများမှ ဝင်ရောက်လာနိုင်သည်။ တစ်လျှောက်လုံးတွင် အပေါင်းဖိအားအောက်တွင် ပိုက်လိုင်းကို ထိန်းထားပြီး၊ မြင့်ရာနေရာတိုင်းတွင် လေထွက်ပေါက် (air valve) တပ်ဆင်ရန် စဉ်းစားပါ။</dd><dt>အပေါ်ဘက်ဖိအားသည် သင်ပေးသွင်းသော နယ်နိမိတ်အခြေအနေ (boundary condition) တစ်ခုဖြစ်သည်။</dt><dd>၎င်းကို ဖိအားတိုင်းစက်မှ၊ ရေတိုင်ကီ ရေမျက်နှာပြင်အမြင့် (ပိုက်အထက်ရှိ ရေအမြင့်) မှ၊ သို့မဟုတ် ရေတင်စက်မျဉ်းကွေး (pump curve) မှ ဖတ်ယူပါ။ ရေတင်စက်သည် ရေစီးနှုန်း မြင့်တက်လာသည်နှင့်အမျှ ဖိအားနည်းလာသောကြောင့်၊ အထက်တွင် ထည့်သွင်းထားသော ရေစီးနှုန်းနှင့် ကိုက်ညီသည့် မျဉ်းကွေးပေါ်ရှိအမှတ်ကို အသုံးပြုပါ။</dd><dt>ဒေသဆိုင်ရာ ဆုံးရှုံးမှု ကိန်းများ (minor/local loss coefficients) ကို သင်ကိုယ်တိုင် ပေါင်းထည့်ပါ။</dt><dd>ပိုက်လိုင်းပေါ်ရှိ ရေတံခါး၊ ကွေးကွေးနေရာ၊ တီးချိတ်၊ မီတာနှင့် ဝင်ပေါက် တိုင်း၏ K တန်ဖိုးများကို စုစုပေါင်းလုပ်ပြီး ၎င်းစုစုပေါင်းကို ထည့်သွင်းပါ။ ပုံမှန်တန်ဖိုးများအတွက် ထိုထည့်သွင်းရေးနေရာရှိ လင့်ခ်ကို လိုက်ပါ။ ရေရှည်ပို့ဆောင်ရေးပင်မပိုက် (long transmission main) တွင် ဤဆုံးရှုံးမှုများသည် ပွတ်တိုက်ဆုံးရှုံးမှုနှင့်နှိုင်းယှဉ်လျှင် သေးငယ်သော်လည်း၊ တိုတောင်းသော စခန်းပိုက်လိုင်း (station piping) တွင် ၎င်းတို့သည် ဆုံးရှုံးမှု အများစုဖြစ်နိုင်သည်။</dd></dl>';
// Manning Irregular
$ec_lang['mi_menu']='Manning မညီမညာ မြောင်းကြောင်း';
$ec_lang['mi_main_title']='အခမဲ့ အွန်လိုင်း Manning ဖြတ်ပိုင်းမညီမညာသော မြောင်းကြောင်း တွက်ချက်မှုကိရိယာ';
$ec_lang['mi_main_desc']='ဖြတ်ပိုင်းမညီမညာသော မြောင်းကြောင်း Manning တစ်သမတ်တည်း စီးဆင်းမှု တွက်ချက်မှုကိရိယာ';
$ec_lang['mi_waterSurfaceElevation']='ရေမျက်နှာပြင် အမြင့်';
$ec_lang['mi_q_617']='<span class="ec-help" title="ဇုန်တစ်ခုစီအတွက် Chow 6-17 ညီမျှခြင်း (အလျင်တူ သဘောတရား) အရ ပေါင်းစပ် n ကို အသုံးပြု၍ ရရှိသည့် ပေါင်းစပ်စီးဆင်းမှု Q">Q <span class="ec-tip">?</span></span>';
$ec_lang['mi_xSecPoints']='အဖြတ်ပိုင်းအမှတ်များ';
$ec_lang['mi_groupPoint']='အမှတ်';
$ec_lang['mi_groupSegment']='အပိုင်း';
$ec_lang['mi_groupRegion']='ဇုန်';
$ec_lang['mi_station']='အကွာမှတ်';
$ec_lang['mi_elevation']='အမြင့်';
$ec_lang['mi_n']='n';
$ec_lang['mi_is_bank']='R<sub>h</sub>, Q<br />ဇုန်<br />နယ်နိမိတ်<br />(ကမ်း)';
$ec_lang['mi_tau']='အောက်ခြေ<br />ညှပ်ဖိအား<br />τ';
$ec_lang['mi_t']='T';
$ec_lang['mi_pw']='P<sub>w</sub>';
$ec_lang['mi_a']='A';
$ec_lang['mi_rh']='R<sub>h</sub>';
$ec_lang['mi_n617']='ပေါင်းစပ်<br />n';
$ec_lang['mi_v617']='v';
$ec_lang['mi_fr617']='Fr';
$ec_lang['mi_hv617']='h<sub>v</sub>';
$ec_lang['mi_q617']='Q';
$ec_lang['mi_notes_1_term']='ပေါင်းစပ် n';
$ec_lang['mi_notes_1_def']='ဤတွက်ချက်မှုကိရိယာသည် Chow 1959၊ ၁၃၆ မျက်နှာ၊ ညီမျှခြင်း 6-17 (6-18 မဟုတ်) ကို အသုံးပြု၍ ဇုန်ပေါင်းစပ် n တွက်ချက်ရာတွင် HEC-RAS ကိုးကားစာအုပ်ကို လိုက်နာသည်။';


$ec_lang['mi_notes_2_term']='ကျောက်အကာ';
$ec_lang['mi_notes_2_def']='ကျောက်အကာ ဒီဇိုင်းဆွဲရန် Manning Trapezoidal Channel Calculator ကို အသုံးပြုပါ။ ဤတွက်ချက်မှုကိရိယာသည် သဘာဝအပိုင်းများအတွက် ပိုသင့်တော်သည်။';
// Manning Pipe Flow
$ec_lang['mpf_main_menu']='Manning ပိုက်လိုင်း စီးဆင်းမှု';
$ec_lang['mpf_main_title']='အခမဲ့ အွန်လိုင်း Manning ပိုက်လိုင်း စီးဆင်းမှု တွက်ချက်မှုကိရိယာ';
$ec_lang['mpf_main_desc']='သတ်မှတ်အစောက်နှင့် နက်ရှိုင်းမှုတွင် Manning ဖော်မြူလာ တစ်သမတ်တည်း ပိုက်လိုင်း စီးဆင်းမှု';
$ec_lang['mpf_pipe_diameter']='ပိုက်လိုင်း အချင်း, d<sub>0</sub>';
$ec_lang['mpf_manningRoughness']='Manning ကြမ်းတမ်းမှုကိန်း, n';
$ec_lang['mpf_friction_slope']='<a target="_blank" href="../frictionslope.php">ပွတ်တိုက်မှုအစောက်, S<sub>f</sub></a><span class="ec-help" title="ပိုက်အစောက်နှင့် တူနိုင်။ ရှင်းလင်းချက်အတွက် လင့်ခ်ကိုနှိပ်ပါ (အင်္ဂလိပ်ဘာသာဖြင့်သာ)။"><span class="ec-tip">?</span></span>';
$ec_lang['mpf_depth_ratio']='နှိုင်းယှဉ်စီးဆင်းမှုနက်, y/d<sub>0</sub>';
$ec_lang['mpf_flow']='ရေစီးနှုန်း, Q';
$ec_lang['mpf_flow_tip']='ရေစီးနှုန်းနှင့်နက်ရှိုင်းမှုကို အလျားအကန့်အသတ်မဲ့ရှည်သောပိုက်တစ်ခုအတွက် တွက်ချက်ထားသည်။ ဤရေစီးနှုန်းကို ပိုက်ထဲသို့ ဝင်ရောက်စေရန် ပိုမြင့်သောရေတက်ဘက်ရေနက်ရှိုင်းမှု လိုအပ်နိုင်သည်။ အသေးစိတ်အချက်များနှင့် သင်ခန်းစာဗီဒီယိုအတွက် အောက်ပါမှတ်ချက်များကို ကြည့်ပါ။';
$ec_lang['mpf_velocity']='အမြန်နှုန်း, v';
$ec_lang['mpf_velocity_head']='<span class="ec-help" title="ရွေ့လျားစွမ်းအင်ကို ရေတိုင်အမြင့်တစ်ခုအဖြစ် ဖော်ပြသည်, v²/2g">ရေအလျင် ဖိမြင့်ဆင့်, h<sub>v</sub> <span class="ec-tip">?</span></span>';
$ec_lang['mpf_flow_area']='စီးဆင်းမှုဧရိယာ, A';
$ec_lang['mpf_pipe_area']='ပိုက်လိုင်းဧရိယာ, A<sub>0</sub>';
$ec_lang['mpf_area_ratio']='နှိုင်းယှဉ်ဧရိယာ, A/A<sub>0</sub>';
$ec_lang['mpf_wetted_perimeter']='စိုရွှဲသောပတ်လည်, P<sub>w</sub>';
$ec_lang['mpf_hydraulic_radius']='ဟိုက်ဒရောလစ်အချင်းဝက်, R<sub>h</sub>';
$ec_lang['mpf_top_width']='အပေါ်ပိုင်းအကျယ်, T';
$ec_lang['mpf_froude_number']='Froude ကိန်း, Fr';
$ec_lang['mpf_shear_stress']='ပျမ်းမျှ ရွေ့လျှောဖိအား, τ';
$ec_lang['mpf_full_flow']='အပြည့်စီးဆင်းမှု, Q<sub>0</sub>';
$ec_lang['mpf_full_flow_ratio']='အပြည့်စီးဆင်းမှုနှင့် အချိုး, Q/Q<sub>0</sub>';
$ec_lang['mpf_note_1']='<dl><dt><em>အဆုံးမဲ့ရှည်</em>သောပိုက်လိုင်းအတွင်းရှိ စီးဆင်းမှုနှင့် နက်ရှိုင်းမှုဖြစ်သည်။</dt><dd>ပိုက်လိုင်းထဲသို့ စီးဆင်းမှုသွင်းရန် သိသိသာသာ မြင့်မားသော ရေတက်ဘက်ရေနက်ရှိုင်းမှု လိုအပ်နိုင်သည်။ ရေတက်ဘက်ရေနက်ရှိုင်းမှုရရန် ရေအလျင် ဖိမြင့်ဆင့်အနည်းဆုံး 1.5 ဆကို ထည့်ပါ၊ သို့မဟုတ် အမေရိကန်ပြည်ထောင်စု ဖက်ဒရယ် လမ်းမကြီးစီမံခန့်ခွဲရေးဌာန၏ အခမဲ့ ကြောင်းဖြတ်ပရိုဂရမ်ဖြစ်သည့် <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a> ကို အသုံးပြု၍ စံကြောင်းဖြတ် ရေတက်ဘက်ရေတွက်ချက်မှုများအတွက် <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">ကျွန်ုပ်၏ ၂ မိနစ် သင်ခန်းစာကို ကြည့်ပါ</a>။</dd>';
$ec_lang['mpf_sewer_ref']='<dl><dt>သန့်ရှင်းရေမစီးမြောင်း ဒီဇိုင်းရေးဆွဲနေပါသလား?</dt><dd>ပိုက်လက်း 4 မှ 96 လက်မ (100 မှ 2400 မီလီမီတာ) အထိ m/m၊ mm/m နှင့် ရာခိုင်နှုန်းဖြင့် ဖော်ပြထားသော <a target="_blank" href="/sewslope.php">အနည်းဆုံး မစီးမြောင်း စောင်းချိုးဇယားများ</a>နှင့် <a target="_blank" href="/peakfact.php">အလွန်နည်းသော စီးဆင်းမှုများအတွက် အထွတ်အထိပ်အချိုးအစား</a> လေ့လာချက်ကို ကြည့်ပါ။ နှစ်ခုစလုံးသည် အင်္ဂလိပ်ဘာသာဖြင့်သာ ရေးသားထားသော ကိုးကားစာရွက်စာတမ်းများဖြစ်သည်။</dd></dl>';
$ec_lang['mpf_solver_enter_positive_q']='အသုံးပြုလိုသော Q တန်ဖိုးကို အပြုသဘောဂဏန်းဖြင့် ထည့်ပါ။';
$ec_lang['mpf_solver_no_solution']='အဖြေမရှိပါ - y/d0 = 93.8% တွင် Q သည် ပိုက်၏ စွမ်းဆောင်ရည်ကို ကျော်လွန်နေသည် (Qmax = {qmax}၊ ရွေးချယ်ထားသော ယူနစ်များဖြင့်)။';
$ec_lang['mpf_solve_btn']='ဖြေရှင်းရန်';
$ec_lang['mpf_solve_for_flow']='ရေစီးနှုန်းအတွက်, Q =';
// Manning Pipe Head Loss. See mpf_ for missing text.
$ec_lang['mphl_main_menu']='Manning ပိုက်လိုင်း ဖိမြင့်ဆင့်ဆုံးရှုံးမှု';
$ec_lang['mphl_main_title']='အခမဲ့ အွန်လိုင်း Manning ပိုက်လိုင်း ဖိမြင့်ဆင့်ဆုံးရှုံးမှု တွက်ချက်မှုကိရိယာ';
$ec_lang['mphl_main_desc']='သတ်မှတ်အပြည့်စီးဆင်းမှုတွင် Manning ဖော်မြူလာ ဖိမြင့်ဆင့်ဆုံးရှုံးမှု';
$ec_lang['mphl_pipe_length']='အလျား, L';
$ec_lang['mphl_area']='ဧရိယာ, A';
$ec_lang['mphl_total_junction_k']='ဒေသဆိုင်ရာ ဆုံးရှုံးမှုကိန်း, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_short']='ဆုံးရှုံးမှုကိန်း, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_tip']='ဒေသဆိုင်ရာ ဆုံးရှုံးမှု ကိန်းသေ၊ km။ ဤဆုံးရှုံးမှုများသည် ပိုက်ဆက်စပ်ရာနေရာ၊ ဝင်ပေါက်၊ ထွက်ပေါက်၊ ဒေါင့်ကွေ့နှင့် ရေပိတ်ခလုတ်များတွင် ဖြစ်ပေါ်ပါသည် — ဓလေ့ထုံးစံအရ "အနည်းငယ်" ဟု ခေါ်ဆိုကြသော်လည်း ဤအသုံးအနှုန်းသည် အနက်အဓိပ္ပာယ်လွဲမှားစေနိုင်ပါသည်၊ ပိုက်တိုတိုတစ်ခုတွင် ၎င်းတို့သည် ပွတ်တိုက်မှုဆုံးရှုံးမှုနှင့် ညီမျှနိုင်သည် သို့မဟုတ် ကျော်လွန်နိုင်ပါသည်။ ပုံမှန်ကိန်း k တန်ဖိုးများမှာ - ထက်မြက်သော စုပ်ဝင်ပေါက် 0.5၊ 45° ဒေါင့်ကွေ့တစ်ခုစီအတွက် 0.2–0.3၊ ဂိတ်အမျိုးအစား ရေပိတ်ခလုတ် (အပြည့်ဖွင့်ထားသော) 0.1၊ လိပ်ပြာပုံ ရေပိတ်ခလုတ် 0.2၊ ထွက်ပေါက် (ရေလှောင်ကန် သို့မဟုတ် လေထုသို့) 1.0 တို့ဖြစ်သည်။ စုစုပေါင်း km အတွက် ပိုက်လိုင်းဆက်စပ်ပစ္စည်းအားလုံး၏ တန်ဖိုးများကို ပေါင်းထည့်ပါ။ မူလသတ်မှတ်ထားသော 2.0 တန်ဖိုးသည် ဝင်ပေါက်တစ်ခု၊ ထွက်ပေါက်တစ်ခုနှင့် 45° ဒေါင့်ကွေ့နှစ်ခုကို ယူဆထားခြင်းဖြစ်သည်။';
$ec_lang['mphl_friction_slope']='ပွတ်တိုက်မှုအစောက်';
$ec_lang['mphl_friction_loss']='ပွတ်တိုက်ဆုံးရှုံးမှု, h<sub>f</sub>';
$ec_lang['mphl_junction_loss']='ဒေသဆိုင်ရာ ဆုံးရှုံးမှု, h<sub>m</sub>';
$ec_lang['mphl_total_loss']='စုစုပေါင်းဆုံးရှုံးမှု, h<sub>L</sub>';
$ec_lang['mphl_egl_1']='အောက်ဘက် EGL';
$ec_lang['mphl_egl_2']='အပေါ်ဘက် EGL';
$ec_lang['mphl_hgl_egl_tip']='ပိုက်လိုင်းသည် HGL အထက်သို့ မြင့်တက်နေသည့်နေရာတွင် ဤအဖြေသည် မမှန်ကန်နိုင်ပါ။';
$ec_lang['mphl_note_1']='<dl><dt>ဤတွက်စက်သည် အစွန်းနှစ်ဖက်ကြားရှိ ပိုက်၏ အနေအထား (ပရိုဖိုင်) ကို ပုံဖော်တွက်ချက်ခြင်း မရှိပါ။</dt><dd>HGL သည် မည်သည့်နေရာတွင်မဆို ပိုက်၏ထိပ်အောက်သို့ ကျဆင်းသွားပါက ဤတွက်ချက်မှုသည် မမှန်ကန်နိုင်ပါ။</dd><dt>ဖွင့်လှစ်ဝင်ပေါက် (ကြောင်းဖြတ်) အခြေအနေတွင် ဝင်ပေါက်ထိန်းချုပ်မှု အခြေအနေများကို စစ်ဆေးရန် လိုအပ်သည်။</dt><dd>1. အပေါ်ဘက် HGL သည် အပေါ်ဘက် ပုံမှန်နက်ရှိုင်းမှု စီးဆင်းမှုအမြင့် (သို့မဟုတ် ပိုက်လိုင်းထက် နိမ့်) ထက် နိမ့်၍မရပါ။</dd><dd>2. ကြောင်းဖြတ်တစ်ခု၏ ရေတက်ဘက်ရေသည် အပေါ်ဘက် HGL ထက် အပေါ်ဘက် EGL ဖြင့် ပိုကောင်းစွာ ကိုယ်စားပြုသည်။</dd><dd>3. <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a> (အမေရိကန်ပြည်ထောင်စု ဖက်ဒရယ်လမ်းပန်းဆက်သွယ်ရေးဌာန၏ အခမဲ့ ကြောင်းဖြတ်ပရိုဂရမ်) ကို အသုံးပြုသည့် ရိုးရှင်းသောစံကြောင်းဖြတ် ရေတက်ဘက်ရေတွက်ချက်မှုများအတွက် <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">ကျွန်ုပ်၏ ၂ မိနစ် သင်ခန်းစာကို ကြည့်ပါ</a>။</dd><dd>4. ဤစာမျက်နှာသည် ထွက်ပေါက်ထိန်းချုပ်မှု အခြေအနေကိုသာ ဖြေရှင်းပေးသည်: ပိုက်တစ်ခုလုံး ရေပြည့်စီးဆင်းနေပြီး၊ အောက်ဘက်အခြေအနေများက ခေါင်းဆုံးကို သတ်မှတ်သည့် အခြေအနေ။ ကြောင်းဖြတ်ဒီဇိုင်းသည် ဝင်ပေါက်ထိန်းချုပ်မှု သို့မဟုတ် ထွက်ပေါက်ထိန်းချုပ်မှု အနက် မည်သည့်အရာက အုပ်စိုးမည်ကို ဆုံးဖြတ်ရသည့်အလုပ်ဖြစ်သောကြောင့်၊ နှစ်မျိုးစလုံး ဖြစ်နိုင်ချေရှိလျှင် HY-8 ကို အမြဲသုံးပါ။</dd></dl>';
// Manning Trapezoid. See mpf_ for missing text.
$ec_lang['mtc_menu']='Manning Trapezoidal မြောင်းကြောင်း';
$ec_lang['mtc_main_title']='အခမဲ့ အွန်လိုင်း Manning ဖော်မြူလာ Trapezoidal မြောင်းကြောင်း တွက်ချက်မှုကိရိယာ';
$ec_lang['mtc_main_desc']='သတ်မှတ်အစောက်နှင့် နက်ရှိုင်းမှုတွင် Manning ဖော်မြူလာ တစ်သမတ်တည်း Trapezoidal မြောင်းကြောင်း စီးဆင်းမှု';
$ec_lang['mtc_bottom_width']='အောက်ပိုင်းအကျယ်, b';
$ec_lang['mtc_side_slope_1']='ဘေးစောက် ၁, z<sub>1</sub> (အလျားဆင့်/ဒေါင်လိုက်)';
$ec_lang['mtc_side_slope_2']='ဘေးစောက် ၂, z<sub>2</sub> (အလျားဆင့်/ဒေါင်လိုက်)';
$ec_lang['mtc_channel_slope']='မြောင်းကြောင်း လျောစောင်း, S';
$ec_lang['mtc_flow_depth']='စီးဆင်းမှုနက်ရှိုင်းမှု, y';
$ec_lang['mtc_bend_angle']='<a target="_blank" href="riprap-bend-angle.png">ကောက်ကြောင်းထောင့်, β</a><span class="ec-help" title="ကျောက်အကာ အရွယ်အတွက်။ ပုံကြမ်းအတွက် လင့်ခ်ကိုနှိပ်ပါ။"><span class="ec-tip">?</span></span>';
$ec_lang['mtc_sgrock']='<span class="ec-help" title="ရေနှင့်နှိုင်းယှဉ်သော သိပ်သည်းဆ။ အကြမ်းချေထားသောကျောက်တုံးအတွက် ပုံမှန်အားဖြင့် ≈ 2.65 ဖြစ်သည်။">ကျောက်တုံးအထူးဆွဲငင်အား, sg <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_in']='ဒီဇိုင်းကျောက်တုံးအရွယ်, D<sub>50</sub>';
$ec_lang['mtc_n_strickler']='ဒီဇိုင်း ကျောက်တုံးအရွယ်မှ n (Strickler နည်း)';
// Edited by TGH 2026-09-07
$ec_lang['mtc_n_blodgett']='ဒီဇိုင်း ကျောက်တုံးအရွယ်မှ n (Blodgett နည်း)';
$ec_lang['mtc_n_bathurst']='ဒီဇိုင်း ကျောက်တုံးအရွယ်မှ n (Bathurst နည်း)';
$ec_lang['mtc_n_pi']='ဒီဇိုင်း ကျောက်တုံးအရွယ်မှ n (P&I၊ Phillips & Ingersoll နည်း)';
$ec_lang['mtc_blodgett_v_bathurst']='Blodgett နှင့် Bathurst နှိုင်းယှဉ်မှု';
$ec_lang['mtc_pi_range_check']='P&I အပိုင်းအခြားစစ်ဆေးမှု';
$ec_lang['mtc_pi_ok']='d50 သည် P&I အပိုင်းအခြားအတွင်းရှိသည်';
$ec_lang['mtc_pi_ok_tip']='0.28–0.36 ft (Phillips & Ingersoll, 1998)';
$ec_lang['mtc_not_applicable']='မသက်ဆိုင်';
$ec_lang['mtc_pi_out_of_range']='အပိုင်းအခြားပြင်ပ';
$ec_lang['mtc_pi_tip']='ဤညီမျှခြင်း ရေတွက်ချက်ရာတွင်အခြေခံခဲ့သော 0.28–0.36 ft ဒေတာအပိုင်းအခြားအပြင်သို့ ရောက်ရှိနေခြင်းဖြစ်သည်— ဒီဇိုင်းအခြေခံအဖြစ်မဟုတ်ဘဲ ခန့်မှန်းစစ်ဆေးမှုတစ်ခုအဖြစ်သာ သဘောထားပါ';
$ec_lang['mtc_d50_bottom']='<span class="ec-help" title="Isbash (1936) နှင့် Maricopa County, Arizona, US အရ.">လိုအပ်သောအောက်ပိုင်းထောင့်ချောင်းကျောက်တုံးအရွယ်, D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z1']='<span class="ec-help" title="Isbash (1936) နှင့် Maricopa County, Arizona, US အရ.">လိုအပ်သောဘေးစောက် ၁ ထောင့်ချောင်းကျောက်တုံးအရွယ်, D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z2']='<span class="ec-help" title="Isbash (1936) နှင့် Maricopa County, Arizona, US အရ.">လိုအပ်သောဘေးစောက် ၂ ထောင့်ချောင်းကျောက်တုံးအရွယ်, D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
// Edited by TGH 2026-09-07
$ec_lang['mtc_d50_mra']='<span class="ec-help" title="Maynord, Ruff, and Abt (1989) အရ။ ချောင်းကွေးတစ်ခုတွင် ကျောက်တုံးကို California Division of Highways (1970) အရ ပျမ်းမျှနှုန်း၏ 4/3 ဖြစ်သော ကွေးအရွယ်အနေဖြင့် ချိန်ညှိထားသည်; Maynord ကိုယ်ပိုင် 1.5 မှာ သဘာဝချောင်းများ အတွက် အသုံးပြုသည်။">လိုအပ်သောထောင့်ချောင်းကျောက်တုံးအရွယ်, D<sub>50</sub> (Maynord, Ruff, and Abt 1989) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_searcy']='လိုအပ်သောထောင့်ချောင်းကျောက်တုံးအရွယ်, D<sub>50</sub> (Searcy 1967)';
$ec_lang['mtc_vel_ok']='တစ်သမတ်တည်းစီးဆင်းမှုဆင်ခြင်ချက်များအတွက် ရေအလျင်နှုန်း သင့်တော်သည်။';
$ec_lang['mtc_vel_low']='ရေအလျင်နှုန်း နိမ့်သည် — အနည်ကျမှု အန္တရာယ်ရှိ။';
$ec_lang['mtc_vel_high']='ရေအလျင်နှုန်း မြင့်ပြီး လက်တွေ့ကျမည် မဟုတ်နိုင်ပါ။ ချောင်းအကာ ရေတိုက်စားမှု၊ ကောက်ကြောင်းများတွင် ထပ်တိုးရေနက်မှုနှင့် ကျယ်ပြူးမှုများ သို့မဟုတ် အတားအဆီးများတွင် စွမ်းအင်ဆုံးရှုံးမှုကို စစ်ဆေးပါ။';
$ec_lang['mtc_iteration_tip']='ကြမ်းတမ်းမှု ရွေးချယ်စရာ (Blodgett–Bathurst အတွက် B/B ကို အကြံပြုသည်) နှင့် ကျောက်တုံးအရွယ် ရွေးချယ်စရာ (Isbash ကို အကြံပြုသည်) ကို ရွေးချယ်ပါက သင့်ပစ်မှတ် ရေစီးနှုန်းအတွက် တညီတညာတည်း ကျောက်တုံးအရွယ်ရအောင် အလိုအလျောက် ထပ်ခါထပ်ခါ တွက်ချက်ပေးမည်။ နည်းလမ်းအပြည့်အစုံအတွက် အောက်ပါမှတ်ချက်များကို ကြည့်ပါ။ ထပ်ခါထပ်ခါ တွက်ချက်မှုကို ကျော်လိုလျှင် ကိုယ်ပိုင်ကြမ်းတမ်းမှုတန်ဖိုးကို ထည့်ပြီး (လမ်းညွှန်ချက်အတွက် လင့်ခ်ကို ကြည့်ပါ) ကျောက်တုံးအရွယ်ကို လျစ်လျူရှုပါ။';
$ec_lang['mtc_note_1']='<dl><dt>အလိုအလျောက် ကျောက်တုံးအရွယ်နှင့် ကြမ်းတမ်းမှု ဒီဇိုင်း ထပ်ခါထပ်ခါ တွက်ချက်မှု</dt><dd>ကြမ်းတမ်းမှု ရွေးချယ်စရာ (Blodgett–Bathurst အတွက် B/B ကို အကြံပြုသည်) နှင့် ဒီဇိုင်းကျောက်တုံးအရွယ် ရွေးချယ်စရာ (Isbash ကို အကြံပြုသည်) ကို ရွေးချယ်ပါ။ တညီတညာတည်း ကျောက်တုံးအရွယ်ဖြင့် သင့်ပစ်မှတ် ရေစီးနှုန်းရရန် နက်ရှိုင်းမှုနှင့် ကျောက်တုံးအရွယ် လုံခြုံရေးကိန်းကို ချိန်ညှိပါ။ ထည့်သွင်းချက်တစ်ခု ပြောင်းလဲတိုင်း တွက်ချက်မှုကိရိယာသည် အောက်ပါအဆင့်များကို ထပ်ခါထပ်ခါ လုပ်ဆောင်သည်- ၁။ ဒီဇိုင်းကျောက်တုံးအရွယ်မှ ကြမ်းတမ်းမှုကို တွက်ချက်သည်။ ၂။ သင်ရွေးချယ်ထားသော နည်းလမ်းမှ ကြမ်းတမ်းမှုတန်ဖိုးကို ကြမ်းတမ်းမှု ထည့်သွင်းချက်သို့ ကူးထည့်သည်။ ၃။ မြောင်းအတွင်း ရေစီးနှုန်းနှင့် လိုအပ်သော ကျောက်တုံးအရွယ်ကို တွက်ချက်သည်။ ၄။ ဒီဇိုင်းကျောက်တုံးအရွယ်ကို ချိန်ညှိသည်။ ၅။ ဒီဇိုင်းကျောက်တုံးအရွယ်၏ အမှားသည် အလွန်သေးငယ်သည်အထိ အဆင့်များကို ထပ်ခါထပ်ခါ ဆောင်ရွက်သည်။</dd><dt>အခြေခံ တွက်ချက်မှုကိရိယာ (ထပ်ခါထပ်ခါ တွက်ချက်မှု မပါ)</dt><dd>သင်လိုချင်သော ကြမ်းတမ်းမှုတန်ဖိုးကို ထည့်ပါ။ ဒီဇိုင်းကျောက်တုံးအရွယ် ထည့်သွင်းရာနေရာကို လျစ်လျူရှုပါ။</dd></dl>';
$ec_lang['mtc_note_2_term']='ရေအလျင်နှုန်းစစ်ဆေးမှု';
$ec_lang['mtc_note_2_def']='ရေအလျင်နှုန်းမြင့်မားမှုသည် ထိုကဲ့သို့ မြင့်မားသော သီးသန့်စွမ်းအင်ကို ဖြစ်ပေါ်စေသည့် အမြင့်ကျဆင်းမှု ကြီးမားစွာ ရှိခဲ့ကြောင်း ဆိုလိုသည်။ ထိုစွမ်းအင်သည် ကျယ်ပြူးမှုများ၊ ကောက်ကြောင်းများ သို့မဟုတ် အတားအဆီးများတွင် မြန်မြန်ဆုံးရှုံးနိုင်သည်။ ဤနေရာအတွက် သင့်တော်မှုရှိကြောင်း စစ်ဆေးပါ။';
$ec_lang['mtc_solver_no_solution']='ဤမြောင်းကြောင်းဒေတာများဖြင့် ပေးထားသော Q အတွက် အဖြေရှာမတွေ့ပါ။';
// Weir Flow Simple
$ec_lang['ws_main_menu']='ရိုးရှင်းသော ဆည်တမံ စီးဆင်းမှု';
$ec_lang['ws_main_title']='အခမဲ့ အွန်လိုင်း ရိုးရှင်းသော ကျယ်ပြန့်ထိပ်ပါ ဆည်တမံ စီးဆင်းမှု တွက်ချက်မှုကိရိယာ';
$ec_lang['ws_main_desc']='ရိုးရှင်းသော ကျယ်ပြန့်ထိပ်ပါ ဆည်တမံ စီးဆင်းမှု တွက်ချက်မှုကိရိယာ';
$ec_lang['ws_weirLength']='ဆည်တမံအရှည်, L';
$ec_lang['ws_headWaterHeight']='<span class="ec-help" title="ရေ၏ အလေးချိန်ယူနစ်တစ်ခုအတွက် စွမ်းအင်ဖြစ်ပြီး — ရေတိုင်၏ အမြင့်တစ်ခုအဖြစ် ဖော်ပြသည်၊ ဖိအားမဟုတ်ပါ။">ဖိမြင့်ဆင့်, h <span class="ec-tip">?</span></span>';
$ec_lang['ws_weirCoefficient']='ဆည်တမံကိန်းဂဏန်း, C<sub>w</sub>';
$ec_lang['ws_notes_heading']='မှတ်ချက်များ';
$ec_lang['ws_notes_we_term']='ဆည်တမံညီမျှခြင်း';
// Weir Flow Irregular. See ws_ for missing text.
$ec_lang['wi_menu']='မညီမညာ ဆည်တမံ စီးဆင်းမှု';
$ec_lang['wi_main_title']='အခမဲ့ အွန်လိုင်း အပိုင်းပိုင်း ပြောင်းလဲသောနက်ရှိုင်းမှုနှင့် မညီမညာ ဆည်တမံ စီးဆင်းမှု တွက်ချက်မှုကိရိယာ';
$ec_lang['wi_main_desc']='မညီမညာ ဆည်တမံ စီးဆင်းမှု တွက်ချက်မှုကိရိယာ';
$ec_lang['wi_weirPoints']='ဆည်တမံအမှတ်များ';
$ec_lang['wi_pondingHeight']='ရေဝပ်မှုအမြင့်';
$ec_lang['wi_incrementalFlow']='တိုးမြှင့်စီးဆင်းမှု';
$ec_lang['wi_cumulativeFlow']='စုစုပေါင်းစီးဆင်းမှု';
$ec_lang['wi_notes_we_def']='q = if (length = 0) then 0 else if (slope=0) then cw*length*d<sub>0</sub><sup>1.5</sup> else cw/(2.5*slope) * (d<sub>0</sub><sup>2.5</sup> - d<sub>1</sub><sup>2.5</sup>) ဖြင့် d<sub>1</sub> နှင့် d<sub>0</sub> သည် အမြဲတမ်း သုည သို့မဟုတ် အပေါင်းကိန်းများဖြစ်သည်';
// Orifice Flow
$ec_lang['or_main_menu']='ဂေါက်ဝမှ စီးဆင်းမှု';
$ec_lang['or_main_title']='အခမဲ့ အွန်လိုင်း ဂေါက်ဝမှ စီးဆင်းမှု တွက်ချက်မှုကိရိယာ';
$ec_lang['or_main_desc']='ဂေါက်ဝမှ စီးဆင်းမှု — လွတ်လပ်သော သို့မဟုတ် နစ်မွန်းသော';
$ec_lang['or_shape_circular']='စက်ဝိုင်းပုံ';
$ec_lang['or_shape_rectangular']='ထောင့်မှန်စတုဂံပုံ';
$ec_lang['or_diameter']='<span class="ec-help" title="စက်ဝိုင်းအတွက် အချင်း; ထောင့်မှန်အတွက် အမြင့်">အချင်း သို့မဟုတ် အမြင့်, D <span class="ec-tip">?</span></span>';
$ec_lang['or_width']='<span class="ec-help" title="ထောင့်မှန်ဖွင့်လှစ်မှုများသာ">အကျယ်, W <span class="ec-tip">?</span></span>';
$ec_lang['or_invert']='<span class="ec-help" title="ဖွင့်လှစ်မှုအောက်ဘက်">အောက်ခြေအမြင့် <span class="ec-tip">?</span></span>';
$ec_lang['or_hwe']='ရေတက်ဘက် ရေအမြင့်';
$ec_lang['or_twe']='ရေဆင်းဘက် ရေအမြင့်';
$ec_lang['or_cd']='ရေထွက်ကိန်း, C<sub>d</sub>';
$ec_lang['or_centroid_elev']='ဗဟိုချက်အမြင့်';
$ec_lang['or_head']='<span class="ec-help" title="ရေ၏ အလေးချိန်ယူနစ်တစ်ခုအတွက် စွမ်းအင်ဖြစ်ပြီး — ရေတိုင်၏ အမြင့်တစ်ခုအဖြစ် ဖော်ပြသည်၊ ဖိအားမဟုတ်ပါ။">ထိရောက်သော ဖိမြင့်ဆင့်, h <span class="ec-tip">?</span></span>';
$ec_lang['or_area']='ဖွင့်လှစ်ဧရိယာ, A';
$ec_lang['or_regime']='ဂေါက်ဝပုံစံစစ်ဆေးမှု';
$ec_lang['or_regime_valid']='လွတ်လပ်သောကျဆင်းမှု';
$ec_lang['or_regime_submerged']='နစ်မွန်းသောဂေါက်ဝ';
$ec_lang['or_regime_submerged_tip']='TWE သည် ဗဟိုချက်အထက်တွင် — ဂေါက်ဝပုံစံ ဆက်လက်မှန်ကန်နေသည်';
$ec_lang['or_regime_warn']='ဂေါက်ဝပုံစံအပြင်ဘက်';
$ec_lang['or_regime_warn_tip']='ရေတက်ဘက်ရေသည် ဂေါက်ဝထိပ်အောက်တွင်ရှိသည်';
$ec_lang['or_regime_twe_above_hwe']='ထည့်သွင်းချက်များ စစ်ဆေးပါ';
$ec_lang['or_regime_twe_above_hwe_tip']='ရေဆင်းဘက် ရေအမြင့် (TWE) သည် ရေတက်ဘက် ရေအမြင့် (HWE) အထက်တွင်ရှိသည်';
$ec_lang['or_notes_1_term']='ဂေါက်ဝညီမျှခြင်း';
$ec_lang['or_notes_1_def']='Q = C<sub>d</sub> × A × √(2gh). လွတ်လပ်သောကျဆင်းမှုအတွက်: h = HWE − ဗဟိုချက်. နစ်မွန်းသောစီးဆင်းမှု (အောက်ခြေအပေါ်တွင် TWE): h = HWE − TWE.';
$ec_lang['or_notes_2_term']='ဂေါက်ဝပုံစံ';
$ec_lang['or_notes_2_def']='ရေတက်ဘက်ရေမျက်နှာပြင်သည် ဖွင့်လှစ်မှု၏ ထိပ် (အပေါ်ဆုံးအပိုင်း) အပေါ်တွင်ရှိသောအခါ ဂေါက်ဝစီးဆင်းမှုညီမျှခြင်းများ သက်ဆိုင်သည်။ ရေတက်ဘက်ရေသည် ထိပ်အောက်တွင်ရှိသောအခါ ၎င်းအစား ဆည်တမံညီမျှခြင်းကို အသုံးပြုပါ။';
$ec_lang['or_notes_3_term']='ရေထွက်ကိန်း';
$ec_lang['or_notes_3_def']='C<sub>d</sub> သည် ချွန်ထက်သောဘောင်ပါ ဂေါက်ဝများအတွက် ၀.၆၀–၀.၆၅ ခန့်ဖြစ်သည်။ ဝိုင်းသော သို့မဟုတ် ပြန်ဝင်သောဝင်ပေါက်များသည် ကွဲပြားသောတန်ဖိုးများ အသုံးပြုသည်။ လမ်းညွှန်မှုအတွက် <a target="_blank" href="https://www.engineeringtoolbox.com/orifice-nozzle-venturi-d_590.html">Engineering Toolbox</a> သို့မဟုတ် HEC-RAS Hydraulic Reference Manual ကို ကြည့်ပါ။';
$ec_lang['or_notes_4_term']='နစ်မွန်းမှု';
$ec_lang['or_notes_4_def']='TWE သည် ဖွင့်လှစ်မှု၏ အောက်ခြေအပေါ်တွင်ရှိသောအခါ ဤတွက်ချက်မှုကိရိယာသည် h = HWE − TWE ကိုအသုံးပြု၍ နစ်မွန်းသောဂေါက်ဝညီမျှခြင်းကို အလိုအလျောက်သုံးသည်။ TWE သည် အောက်ခြေတွင်ရှိသော သို့မဟုတ် အောက်တွင်ရှိသောအခါ လွတ်လပ်သောကျဆင်းမှုဟု မှတ်ယူပြီး h = HWE − ဗဟိုချက်ဖြစ်သည်။';
// Micro-Hydro Power
$ec_lang['mhp_main_menu']='အသေးစား ရေအားလျှပ်စစ်';
$ec_lang['mhp_main_title']='အခမဲ့ အွန်လိုင်း အသေးစား ရေအားလျှပ်စစ် တွက်ချက်စက်';
$ec_lang['mhp_main_desc']='မြစ်ရေစီးအတိုင်း အသေးစား ရေအားလျှပ်စစ် ထုတ်လုပ်မှု တွက်ချက်စက်';
$ec_lang['mhp_gross_head']='စုစုပေါင်းဖိမြင့်ဆင့်, H<sub>gross</sub>';
$ec_lang['mhp_diameter']='<span class="ec-help" title="ဖိအားရေပိုက် (ရေပေးပိုက်) အချင်း">ဖိအားရေပိုက် အချင်း, D <span class="ec-tip">?</span></span>';
$ec_lang['mhp_efficiency']='စက်ရုံထိရောက်မှု, η (0–1)';
$ec_lang['mhp_vel_check']='ရေအလျင်နှုန်း စစ်ဆေးမှု';
$ec_lang['mhp_hl_check']='ဖိမြင့်ဆင့်ဆုံးရှုံးမှု စစ်ဆေးမှု';
$ec_lang['mhp_hnet']='အသားတင်ဖိမြင့်ဆင့်, H<sub>net</sub>';
$ec_lang['mhp_power']='ပါဝါထုတ်လုပ်မှု, P';
$ec_lang['mhp_annual_kwh']='P (နှစ်စဉ်စွမ်းအင်)';
$ec_lang['mhp_vel_low']='ရေအလျင်နှုန်း နိမ့်သည်; အနည်ကျမှုနှင့် လေဝင်ရောက်မှု အန္တရာယ်ရှိသည်။';
$ec_lang['mhp_vel_high']='ရေအလျင်နှုန်း မြင့်သည်; အကူးအပြောင်း ဆုံးရှုံးမှုများ၊ ရရှိနိုင်သော စွမ်းအင်နှင့် ရေတုန်ခါမှုကို စစ်ဆေးပါ။';
$ec_lang['mhp_vel_ok_short']='ကောင်း';
$ec_lang['mhp_vel_high_short']='မြင့်';
$ec_lang['mhp_vel_low_short']='နိမ့်';
$ec_lang['mhp_vel_ok_tip']='ဖိအားရေပိုက် ဒီဇိုင်းအတွက် ထိရောက်သောအမြန်နှုန်းအပိုင်းအခြားအတွင်းရှိသည်။';
$ec_lang['mhp_hl_ok_tip']='ဖိမြင့်ဆင့်ဆုံးရှုံးမှုသည် စုစုပေါင်းဖိမြင့်ဆင့်၏ 10% အောက်တွင် ရှိသည်။ ဤပိုက်အရွယ်အစားသည် ကုန်ကျစရိတ် သင့်တင့်သည်။';
$ec_lang['mhp_hl_warn_tip']='ဖိမြင့်ဆင့်ဆုံးရှုံးမှုသည် စုစုပေါင်းဖိမြင့်ဆင့်၏ 10% ကျော်နေသည်။ ပိုကြီးသော ပိုက်ကို စဉ်းစားပါ။';
$ec_lang['mhp_hl_bad_tip']='ဖိမြင့်ဆင့်ဆုံးရှုံးမှုသည် စုစုပေါင်းဖိမြင့်ဆင့်၏ 20% ကျော်နေသည်။ ပိုက်အရွယ်အစားကို ပြန်လည်ချိန်ညှိပါ။';
$ec_lang['mhp_notes_1_term']='ဖိမြင့်ဆင့်ဆုံးရှုံးမှု';
$ec_lang['mhp_notes_1_def']='ဖိအားရေပိုက် စုစုပေါင်းဆုံးရှုံးမှု h<sub>L</sub> = h<sub>f</sub> + h<sub>m</sub>၊ ဤတွင် h<sub>f</sub> = f(L/D)(v²/2g) သည် Darcy-Weisbach ပွတ်တိုက်ဆုံးရှုံးမှုဖြစ်ပြီး h<sub>m</sub> = k<sub>m</sub>·v²/2g သည် ဝင်ပေါက်၊ ကွေးကွေးနေရာများနှင့် ရေတံခါးများကို ပါဝင်သည်။ အသားတင်ဖိမြင့်ဆင့် H<sub>net</sub> = H<sub>gross</sub> − h<sub>L</sub>။';
$ec_lang['mhp_notes_2_term']='ရေအလျင်နှုန်း';
$ec_lang['mhp_notes_2_def']='ရရှိနိုင်သော အမြင့်ကျဆင်းမှုနှင့် ပိုက်ကုန်ကျစရိတ်အတွက် ရေအလျင်နှုန်း သင့်တော်မှုရှိမရှိ စစ်ဆေးပါ။ အလွန်နိမ့်သော ရေအလျင်နှုန်းသည် ပိုက်အလွန်ကြီးနေခြင်းကို ညွှန်ပြနိုင်ပြီး အလွန်မြင့်သော ရေအလျင်နှုန်းသည် ပွတ်တိုက်ဆုံးရှုံးမှုနှင့် ရေတုန်ခါမှု (water hammer) အန္တရာယ်ကို တိုးစေနိုင်သည်။';
$ec_lang['mhp_notes_3_term']='ဖိမြင့်ဆင့်ဆုံးရှုံးမှု ပစ်မှတ်';
$ec_lang['mhp_notes_3_def']='Penstock (ပေးသွင်းပိုက်) ဆုံးရှုံးမှုသည် စုစုပေါင်းဖိမြင့်ဆင့်၏ ၁၀% အောက်ရှိလျှင် ယေဘုယျအားဖြင့် စီးပွားရေးအရ သင့်တော်သည်။ ပိုက်ကုန်ကျစရိတ်နှင့် ဆုံးရှုံးသော ပါဝါအကြား အကောင်းဆုံး ချိန်ညှိမှုသည် လျှပ်စစ်စွမ်းအင် ဈေးနှုန်း အမြင့်ဆုံး အနေအထားတွင် ၄–၆% ခန့်၌ ကျရောက်လေ့ရှိသည်။';
$ec_lang['mhp_notes_6_term']='ထိရောက်မှု';
$ec_lang['mhp_notes_6_def']='အသေးစား ရေအားလျှပ်စစ်တွင် အသုံးများသော Pelton နှင့် cross-flow တာဘိုင်များအတွက် ပုံမှန်စက်ရုံထိရောက်မှု η သည် 0.70 မှ 0.85 အထိ ရှိသည်။ ဆင်ခြင်တုံတရားရှိသော ပထမဆုံးခန့်မှန်းချက်အဖြစ် 0.75 ကို အသုံးပြုပါ။';
$ec_lang['mhp_notes_7_term']='နှစ်စဉ်စွမ်းအင်';
$ec_lang['mhp_notes_7_def']='နှစ်စဉ်စွမ်းအင်သည် အဆက်မပြတ် အပြည့်အဝ လည်ပတ်မှု (တစ်နှစ်လျှင် ၈၇၆၀ နာရီ) ကို ယူဆသည်။ ရာသီအလိုက် ရေစီးနှုန်း ကွဲပြားမှု၊ ပြုပြင်ထိန်းသိမ်းစဉ် ရပ်ဆိုင်းချိန်နှင့် ဝန်တင်ကိန်းကြောင့် တကယ့်ထုတ်လုပ်မှုသည် ပိုနည်းပါလိမ့်မည်။';

// Orifice Drain Time
$ec_lang['odt_main_menu']='ရေကန် နှင့် တိုင်ကီ ရေထုတ်ချိန်';
$ec_lang['odt_main_title']='အခမဲ့ အွန်လိုင်း ရေကန်၊ ရေလှောင်ကန်နှင့် တိုင်ကီ ရေထုတ်ချိန် တွက်ချက်မှုကိရိယာ (ဂေါက်ဝ)';
$ec_lang['odt_main_desc']='ရေကန်၊ ရေလှောင်ကန် သို့မဟုတ် တိုင်ကီ ရေထုတ်ချိန် — ဂေါက်ဝ ထွက်ပေါက်၊ ကွာဖြတ်ပမာဏနည်းလမ်း';
$ec_lang['odt_h1_elev']='စတင်ရေမျက်နှာပြင်အမြင့်';
$ec_lang['odt_a1']='စတင်ဧရိယာ, A<sub>1</sub>';
$ec_lang['odt_h2_elev']='အဆုံးသတ်ရေမျက်နှာပြင်အမြင့်';
$ec_lang['odt_a0']='ဂေါက်ဝအဆင့်ဧရိယာ, A<sub>0</sub>';
$ec_lang['odt_a_ending']='<span class="ec-help" title="အဆုံးသတ်အမြင့်တွင် ကွာဖြတ်ပုံသဏ္ဌာန်မော်ဒယ်မှ ကြားတွက်ချက်">အဆုံးသတ်ဧရိယာ, A<sub>2</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_h2_check']='အဆုံးသတ်အမြင့်စစ်ဆေးမှု';
$ec_lang['odt_h2_ok']='အဆုံးသတ်အမြင့်သည် ဂေါက်ဝထိပ်အထက်တွင်ရှိသည်';
$ec_lang['odt_h2_warn']='အဆုံးသတ်အမြင့်သည် ဂေါက်ဝထိပ်တွင် သို့မဟုတ် အောက်တွင်ရှိသည်';
$ec_lang['odt_h2_warn_tip']='ဂေါက်ဝထိပ် = ဗဟိုချက် + D/2';
$ec_lang['odt_d']='<span class="ec-help" title="အချင်း (စက်ဝိုင်း) သို့မဟုတ် အမြင့် (ထောင့်မှန်)">ဂေါက်ဝ D <span class="ec-tip">?</span></span>';
$ec_lang['odt_w']='<span class="ec-help" title="ထောင့်မှန်သာ">ဂေါက်ဝအကျယ်, W <span class="ec-tip">?</span></span>';
$ec_lang['odt_t_sec']='ရေချချိန် (စက္ကန့်)';
$ec_lang['odt_t_min']='ရေချချိန် (မိနစ်)';
$ec_lang['odt_t_hr']='ရေချချိန် (နာရီ)';
$ec_lang['odt_t_day']='ရေချချိန် (ရက်)';
$ec_lang['odt_notes_1_term']='ဖော်မြူလာ';
$ec_lang['odt_notes_1_def']='t = √H<sub>1</sub> / (C<sub>d</sub> A<sub>or</sub> √(2g)) × (2A<sub>x</sub>/5 + 8√(A<sub>x</sub>A<sub>0</sub>)/15 + 16A<sub>0</sub>/15) သည် ဖိမြင့်ဆင့် H မှ ဂေါက်ဝသို့ ရေထုတ်ချိန်ကို ပေးသည်။ ရေထုတ်ချိန် = t(H<sub>1</sub>,A<sub>1</sub>,A<sub>0</sub>) − t(H<sub>2</sub>,A<sub>2</sub>,A<sub>0</sub>), H<sub>1</sub> = စတင်အမြင့် − ဂေါက်ဝအမြင့်, H<sub>2</sub> = အဆုံးသတ်အမြင့် − ဂေါက်ဝအမြင့်.';
$ec_lang['odt_notes_2_term']='နည်းလမ်း';
$ec_lang['odt_notes_2_def']='ကွာဖြတ်ပမာဏနည်းလမ်းသည် အင်တိုင်း သို့မဟုတ် မြောင်းကြောင်းကို ရေမျက်နှာပြင်တွင် စတင်နေရာ A<sub>1</sub> နှင့် ဂေါက်ဝဗဟိုချက်အမြင့်တွင် နေရာ A<sub>0</sub> အကြား ကွာဖြတ်ပိုင်းဟု မော်ဒယ်ပြုသည်။ A<sub>2</sub>၊ အဆုံးသတ်အမြင့်တွင် အင်တိုင်းနေရာ၊ ကွာဖြတ်ပိုင်းမော်ဒယ်ကို အသုံးပြု၍ A<sub>1</sub> နှင့် A<sub>0</sub> မှ ကြားညှိတွက်ချက်သည်။ စတင်မှ အဆုံးသတ်အမြင့်သို့ ရေထုတ်ချိန်သည် H<sub>1</sub> မှ ဂေါက်ဝသို့ စုစုပေါင်းရေထုတ်ချိန်နှင့် H<sub>2</sub> မှ ဂေါက်ဝသို့ ကျန်ရှိသောရေထုတ်ချိန် ခြားနားချက်နှင့် ညီသည်။';
$ec_lang['odt_h1']='<span class="ec-help" title="စတင်ရေမျက်နှာပြင်အမြင့်မှ ဂေါက်ဝဗဟိုချက်အမြင့် နုတ်ချ">စတင်ဖိမြင့်ဆင့်, H<sub>1</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_q_max']='အများဆုံးစီးဆင်းနှုန်း, Q<sub>max</sub>';
$ec_lang['odt_vol']='ထုတ်လွှတ်ပမာဏ';
$ec_lang['odt_sketch_start']='စတင်';
$ec_lang['odt_sketch_end']='အဆုံးသတ်';
// Contact us.

// Irrigation
// Drip / Sprinkler Application Rate
$ec_lang['ip_se']='ရေထုတ်ကိရိယာ အကွာအဝေး, S<sub>e</sub>';
$ec_lang['ip_sl']='ဘေးပိုက် အကွာအဝေး, S<sub>l</sub>';
$ec_lang['ip_n_e']='ဘေးပိုက်တစ်ခုလျှင် ရေထုတ်ကိရိယာ အရေအတွက်, n<sub>e</sub>';
$ec_lang['ip_n_l']='ဇုန်တစ်ခုလျှင် ဘေးပိုက် အရေအတွက်, n<sub>l</sub>';
$ec_lang['ip_d']='ပစ်မှတ် ရေသွင်းနက်, d';
$ec_lang['ip_a_e']='ရေထုတ်ကိရိယာတစ်ခုလျှင် ဧရိယာ, A<sub>e</sub>';
$ec_lang['ip_pr']='ရေသွင်းနှုန်း, PR';
$ec_lang['ip_q_lat']='ဘေးပိုက်တစ်ခုလျှင် ရေစီးနှုန်း, Q<sub>lat</sub>';
$ec_lang['ip_q_sys']='ဇုန် ရေစီးနှုန်း, Q<sub>zone</sub>';
$ec_lang['ip_t_run']='လည်ပတ်ချိန် (နာရီ)';
// Canal Seepage / Conveyance Efficiency. Prefix cs_.
$ec_lang['cs_main_menu']='မြောင်း ရေစိမ့်ဆင်းမှု';
$ec_lang['cs_main_title']='အခမဲ့ အွန်လိုင်း မြောင်းရေစိမ့်ဆင်းဆုံးရှုံးမှုနှင့် ရေသယ်ပို့ထိရောက်မှု တွက်ချက်စက်';
$ec_lang['cs_main_desc']='မြောင်းရေစိမ့်ဆင်းဆုံးရှုံးမှုနှင့် ရေသယ်ပို့ထိရောက်မှု — ဝင်ရေ-ထွက်ရေ နည်းလမ်း';
$ec_lang['cs_Q_in']='ဝင်ရေစီးနှုန်း, Q<sub>in</sub>';
$ec_lang['cs_Q_out']='ထွက်ရေစီးနှုန်း, Q<sub>out</sub>';
$ec_lang['cs_L']='ပိုက်အပိုင်း အလျား, L';
$ec_lang['cs_Q_loss']='ရေစိမ့်ဆင်း ဆုံးရှုံးနှုန်း, Q<sub>loss</sub>';
$ec_lang['cs_loss_check']='တိုင်းတာမှု စစ်ဆေးချက်';
$ec_lang['cs_pct_loss']='ဆုံးရှုံးသောအချိုး';
$ec_lang['cs_Ec']='ရေသယ်ပို့ထိရောက်မှု, E<sub>c</sub>';
$ec_lang['cs_Ec_check']='ထိရောက်မှု အဆင့်သတ်မှတ်ချက်';
$ec_lang['cs_Vol_day']='တစ်နေ့လျှင် ဆုံးရှုံးသောပမာဏ';
$ec_lang['cs_Vol_year']='တစ်နှစ်လျှင် ဆုံးရှုံးသောပမာဏ';
$ec_lang['cs_Q_loss_per_L']='ယူနစ်အလျားတစ်ခုလျှင် ဆုံးရှုံးမှု, Q<sub>loss</sub>/L';
$ec_lang['cs_water_value']='ရေတန်ဖိုး';
$ec_lang['cs_lining_cost']='အနားကာ ကုန်ကျစရိတ်';
$ec_lang['cs_Ec_target']='<span class="ec-help" title="အနားကာပြီးနောက် ပန်းတိုင်ထားသော ရေသယ်ပို့ထိရောက်မှု; အပိုင်းအစ 0–1">အနားကာ ပန်းတိုင်, E<sub>c,target</sub> <span class="ec-tip">?</span></span>';
$ec_lang['cs_lining_area']='အနားကာ ဧရိယာ, L × P<sub>w</sub>';
$ec_lang['cs_annual_value_lost']='တစ်နှစ်လျှင် ဆုံးရှုံးသောတန်ဖိုး';
$ec_lang['cs_annual_value_recovered']='တစ်နှစ်လျှင် ပြန်လည်ရရှိသောတန်ဖိုး';
$ec_lang['cs_lining_total_cost']='အနားကာ ကုန်ကျစရိတ် စုစုပေါင်း';
$ec_lang['cs_payback_years']='<span class="ec-help" title="ရိုးရှင်းသော ပြန်ဆပ်ကာလ = အနားကာ ကုန်ကျစရိတ် စုစုပေါင်း ÷ တစ်နှစ်လျှင် ပြန်လည်ရရှိသောတန်ဖိုး">ရင်းနှီးငွေ ပြန်ဆပ်ကာလ <span class="ec-tip">?</span></span>';
$ec_lang['cs_loss_positive']='Q<sub>in</sub> > Q<sub>out</sub> — ရေစိမ့်ဆင်းမှု တွေ့ရှိ';
$ec_lang['cs_loss_zero']='Q<sub>in</sub> = Q<sub>out</sub> — တိုင်းတာနိုင်သော ဆုံးရှုံးမှု မရှိပါ';
$ec_lang['cs_loss_negative']='Q<sub>out</sub> > Q<sub>in</sub> — တိုင်းတာမှုများကို စစ်ဆေးပါ';
$ec_lang['cs_Ec_good']='ကောင်း — E<sub>c</sub> ≥ 80%';
$ec_lang['cs_Ec_fair']='အတော်အသင့် — E<sub>c</sub> 60–80%';
$ec_lang['cs_Ec_poor']='ညံ့ — E<sub>c</sub> < 60%';
$ec_lang['cs_notes_1_def']='ဝင်ရေ-ထွက်ရေ နည်းလမ်းသည် မြောင်းပိုက်အပိုင်း၏ အစနှင့်အဆုံးတွင် ရေစီးနှုန်းကို တိုင်းတာခြင်းဖြင့် ရေစိမ့်ဆင်းမှုကို ခန့်မှန်းသည်: Q<sub>loss</sub> = Q<sub>in</sub> − Q<sub>out</sub>။ ရေသယ်ပို့ထိရောက်မှု E<sub>c</sub> = Q<sub>out</sub> / Q<sub>in</sub>။ တစ်နှစ်လျှင်ပမာဏသည် အဆက်မပြတ် အပြည့်စီးဆင်းမှု လည်ပတ်နေသည်ဟု ယူဆထားသည်; ရာသီအလိုက် သို့မဟုတ် တစ်ပိုင်းတစ်စ စီးဆင်းသော မြောင်းများအတွက် တကယ့်ဆုံးရှုံးမှုသည် ပိုနည်းပါလိမ့်မည်။';
$ec_lang['cs_notes_2_term']='ထိရောက်မှု အဆင့်သတ်မှတ်ချက်များ';
$ec_lang['cs_notes_2_def']='ပုံမှန် အနားမကာသော မြေမြောင်းများ: E<sub>c</sub> = 60–80%။ ကောင်းစွာ ထိန်းသိမ်းထားသော မြေမြောင်းများ: 75–85%။ ကွန်ကရစ်အနားကာ မြောင်းများ: 90–98%။ ဝင်ရေစီးနှုန်း၏ 30% ကျော် ရေစိမ့်ဆင်းဆုံးရှုံးမှုသည် များသောအားဖြင့် အနားကာ ရင်းနှီးမြှုပ်နှံမှုကို တန်ဖိုးရှိစေသည်။ (USBR, FAO)';
$ec_lang['cs_notes_3_term']='အနားကာ ရင်းနှီးငွေပြန်ဆပ်မှု';
$ec_lang['cs_notes_3_def']='ရေတန်ဖိုးနှင့် အနားကာကုန်ကျစရိတ်ကို မည်သည့်ငွေကြေးဖြင့်မဆို တသမတ်တည်း ထည့်သွင်းပါ။ အနားကာဧရိယာ = ပိုက်အပိုင်းအလျား × စိုစွတ်နယ်နိမိတ် — တိုင်းတာထားသော ရေနက်တွင် မြောင်းဖြတ်ပိုင်း၏ စိုစွတ်သောနယ်နိမိတ် (ကြမ်းခင်းအကျယ်နှင့် စောင်းကာနှစ်ဖက်စလုံး၏ စိုစွတ်မှု)။ တစ်နှစ်လျှင် ပြန်လည်ရရှိသောတန်ဖိုးသည် အနားကာပြီးသော မြောင်းသည် ပန်းတိုင် E<sub>c</sub> ကို အဆက်မပြတ် ရရှိသည်ဟု ယူဆသည်။ ရာသီအလိုက်စီးဆင်းသော မြောင်းများ သို့မဟုတ် အနားကာမှုသည် ပန်းတိုင်ထိရောက်မှုသို့ မရောက်ပါက တကယ့်ပြန်ဆပ်ကာလသည် ပိုကြာပါလိမ့်မည်။';
$ec_lang['cs_notes_4_def']='USBR <em>Water Measurement Manual</em>၊ ၃ ကြိမ်မြောက်ထုတ်ဝေမှု (2001)။ FAO Irrigation and Drainage Paper 57 (1999)။';
// About
$ec_lang['about_main_menu']='အကြောင်း';
$ec_lang['install_main_menu']='ထည့်သွင်း';
$ec_lang['install_main_title']='EngCalcs ထည့်သွင်းရန်';
$ec_lang['install_main_desc']='အင်တာနက်မရှိဘဲ သုံးရန် သင့်စက်တွင် ထည့်ပါ';
$ec_lang['install_intro']='EngCalcs သည် Progressive Web App (PWA) တစ်ခုဖြစ်သည်။ တစ်ကြိမ်ထည့်သွင်းပြီးလျှင် တွက်ချက်စက်အားလုံးကို အင်တာနက်မလိုဘဲ အပြည့်အဝ အသုံးပြုနိုင်ပါသည်။';
$ec_lang['install_android_heading']='Android (Chrome)';
$ec_lang['install_android_steps_html']='<li>တွက်ချက်စက်စာမျက်နှာတစ်ခုခုကို Chrome ဖြင့်ဖွင့်ပါ။</li><li>အပေါ်ဘက် လမ်းညွှန်ဘားရှိ <strong>⬇ ထည့်သွင်းရန်</strong> ခလုတ်ကိုနှိပ်ပါ၊ သို့မဟုတ် ဘရောက်ဇာ မီနူး (⋮) ကိုနှိပ်ပြီး <strong>ပင်မစာမျက်နှာသို့ ထည့်ရန်</strong> ကိုရွေးပါ။</li><li>ပေါ်လာသော ညွှန်ကြားချက်ဘောက်တွင် <strong>ထည့်သွင်းရန်</strong> ကိုနှိပ်ပါ။</li><li>EngCalcs သည် သင့်ဖုန်း ပင်မစာမျက်နှာပေါ်တွင်ပေါ်လာပြီး အင်တာနက်မလိုဘဲ အလုပ်လုပ်ပါလိမ့်မည်။</li>';
$ec_lang['install_now_btn']='⬇ ယခုထည့်သွင်းပါ';
$ec_lang['install_prompt_unavailable']='ထည့်သွင်းမှု ညွှန်ကြားချက်ဘောက် မရရှိနိုင်ပါ — ကျေးဇူးပြု၍ သင့်ဘရောက်ဇာ မီနူးကို အသုံးပြုပါ။';
$ec_lang['install_ios_heading']='iOS (Safari)';
$ec_lang['install_ios_steps_html']='<li>တွက်ချက်စက်စာမျက်နှာတစ်ခုခုကို Safari ဖြင့်ဖွင့်ပါ။</li><li>အပေါ်သို့ချိန်ညွှန်နေသော မြှားပါသည့် <strong>မျှဝေရန်</strong> ခလုတ်ကိုနှိပ်ပါ။</li><li>အောက်သို့ဆွဲချပြီး <strong>ပင်မစာမျက်နှာသို့ ထည့်ရန်</strong> ကိုနှိပ်ပါ။</li><li><strong>ထည့်ရန်</strong> ကိုနှိပ်ပါ။ EngCalcs သည် သင့်ပင်မစာမျက်နှာပေါ်တွင်ပေါ်လာပါလိမ့်မည်။</li>';
$ec_lang['install_ios_note']='iOS တွင် ထည့်သွင်းရန်အတွက် မျှဝေရန် မီနူးကိုသာ အမြဲအသုံးပြုရပြီး၊ အလိုအလျောက်ပေါ်လာသော ထည့်သွင်းမှု ညွှန်ကြားချက်ဘောက် မရှိပါ။';
$ec_lang['install_desktop_heading']='ကွန်ပျူတာ (Chrome / Edge)';
// Edited by TGH 2026-09-07
$ec_lang['install_desktop_steps_html']='<li>တွက်ချက်စက်စာမျက်နှာတစ်ခုခုကိုဖွင့်ပါ။</li><li>ဘရောက်ဇာ၏ လိပ်စာဘားရှိ <strong>ထည့်သွင်းမှုသင်္ကေတ</strong> (⊕ သို့မဟုတ် ကွန်ပျူတာပုံ) ကိုနှိပ်ပါ၊ သို့မဟုတ် ဘရောက်ဇာ မီနူးကိုဖွင့်ပြီး <strong>EngCalcs ထည့်သွင်းရန်…</strong> ကိုရွေးပါ။</li><li><strong>ထည့်သွင်းရန်</strong> ကိုနှိပ်ပါ။ EngCalcs သည် သီးခြားအက်ပလီကေးရှင်း ဝင်းဒိုးတစ်ခုအနေဖြင့် ပွင့်လာပါလိမ့်မည်။</li>';
$ec_lang['install_firefox_heading']='Firefox / အခြား ဘရောက်ဇာများ';
$ec_lang['install_firefox_body']='ဘရောက်ဇာက ထည့်သွင်းရန် ရွေးစရာ မပေးပါက ဘရောက်ဇာထဲတွင် တွက်ချက်ကိရိယာများကို ပုံမှန်အတိုင်း အသုံးပြုပါ။ ပထမအကြိမ် ဝင်ရောက်ပြီးနောက် အင်တာနက်မလိုဘဲ သုံးနိုင်ရန် စာမျက်နှာများကို အလိုအလျောက် သိမ်းထားသည်။ ဒက်စ်တော့ပေါ်ရှိ Firefox သည် ဤအခြေအနေ ဖြစ်လေ့ရှိသည်။';
$ec_lang['install_cached_heading']='မည်သည့်အရာများကို သိမ်းဆည်းသနည်း';
$ec_lang['install_cached_body']='EngCalcs ကို ပထမဆုံးအကြိမ် ထည့်သွင်းသည့်အခါ တွက်ချက်စက်စာမျက်နှာများနှင့် ၎င်းတို့ကိုအထောက်အကူပြုသည့်ဖိုင်များ (စကရစ့်နှင့် စတိုင်ဖိုင်များ) အားလုံးကို သင့်စက်ပေါ်တွင် အလိုအလျောက် သိမ်းဆည်းပေးပါသည်။ ထို့နောက် အားလုံးကို အင်တာနက်မလိုဘဲ အသုံးပြုနိုင်ပါသည်။ သင့်ဘာသာစကားရွေးချယ်မှုကို နောက်ဆုံးအွန်လိုင်းဝင်ရောက်ခဲ့သည့်အချိန်မှ မှတ်သားထားပါသည်။';
$ec_lang['contact_main_menu']='ဆက်သွယ်ရန်';
$ec_lang['about_main_title']='HawsEDC အင်ဂျင်နီယာ ကိရိယာများ အကြောင်း';
$ec_lang['about_main_desc']='ရည်ရွယ်ချက်၊ လွတ်လပ်သော ဆော့ဖ်ဝဲနှင့် ပါဝင်ကူညီမှု';
// Edited by TGH 2026-09-07
$ec_lang['about_body_html']='<h3>မစ်ရှင်</h3><p>HawsEDC အင်ဂျင်နီယာ တွက်ချက်ကိရိယာများကို ၂၀၁၀ ခုနှစ်ကတည်းက အွန်လိုင်းတွင် အခမဲ့ ကမ်းလှမ်းထားသည်။ ၎င်းတို့သည် ကမ္ဘာတစ်ဝန်းရှိ အင်ဂျင်နီယာများနှင့် ကွင်းဆင်းလုပ်သားများကို ဝန်ဆောင်ရန် ရှိသည် - အထူးသဖြင့် ရေရှားပါးသော၊ အရင်းအမြစ်နည်းသော သို့မဟုတ် ဝန်ဆောင်မှုမလုံလောက်သော ဒေသများတွင် လုပ်ကိုင်သူများအတွက် ဖြစ်သည်။ ဤကိရိယာများသည် ပိုမိုကျယ်ပြန့်သော လူသားချင်းစာနာမှုမစ်ရှင်၏ အစိတ်အပိုင်းဖြစ်သည် - လူသားတိုင်းကို တတ်နိုင်သမျှ လက်တွေ့ကျပြီး ထိရောက်သောနည်းဖြင့် <a target="_blank" href="https://tomsthird.blogspot.com/2026/10/why-engineering-calculator-needs-to.html">သူတို့သည် ထာဝရချစ်ခြင်းနှင့် တန်ဖိုးထားခြင်း ခံရကြောင်း၊ ကြောက်စရာ မရှိကြောင်းနှင့် အရာအားလုံးကို ပျက်စီးစေမည် မဟုတ်ကြောင်း</a> ပြောကြားရန် ဖြစ်သည်။</p><p>တွက်ချက်ကိရိယာများသည် ယာဉ်ဖြစ်သည်။ ခရီးဆုံးသည် ဆင်းရဲဒုက္ခကင်းသော ကမ္ဘာဖြစ်သည်။</p><h3>လွတ်လပ်သော ပွင့်လင်းရင်းမြစ် လိုင်စင်</h3><p>ကုဒ်အားလုံးကို <a target="_blank" href="https://www.gnu.org/licenses/gpl-3.0.html">GNU General Public License v3.0 သို့မဟုတ် ထို့နောက်ဗားရှင်း</a> အောက်တွင် ထုတ်ပြန်ထားသည် - ဈေးမကြီးသည့်အဓိပ္ပာယ်ဖြင့် မဟုတ်ဘဲ လွတ်လပ်ခွင့်အဓိပ္ပာယ်ဖြင့် လွတ်လပ်သည်။ ကုဒ်ကို တူညီသောစည်းကမ်းများအောက်တွင် အသုံးပြုနိုင်၊ လေ့လာနိုင်၊ ပြင်ဆင်နိုင်ပြီး ပြန်လည်ဖြန့်ဝေနိုင်သည်။</p><p>၎င်းကို ဝန်ဆောင်သော ဝက်ဘ်ဆိုက်ကို ယနေ့နှင့် ၂၀၁၀ ခုနှစ်ကတည်းက အခမဲ့ ကမ်းလှမ်းထားသည်။ တစ်နေ့တွင် မဆက်လက်နိုင်တော့လျှင်ပင် ဆော့ဖ်ဝဲကို သင်ကိုယ်တိုင် လည်ပတ်နိုင်သေးသည်။</p><p>Copyright © 2009–2026 Thomas Gail Haws.</p><h3>Source Code</h3><p>source code အပြည့်အစုံကို GitHub တွင် အများပြည်သူ ရယူနိုင်သည်။</p><p><a target="_blank" href="https://github.com/hawstom/engcalcs">github.com/hawstom/engcalcs</a></p><p>ကုဒ်ကို ထိုနေရာတွင် ကြည့်ရှုနိုင်၊ ပြဿနာများ တင်ပြနိုင်၊ သို့မဟုတ် repository ကို fork လုပ်နိုင်သည်။</p><h3>ပါဝင်ကူညီခြင်း</h3><p>အကူအညီအားလုံးကို ကြိုဆိုသည်။ <a href="contact.php">Tom Haws ကို ဆက်သွယ်ပါ</a>။</p><ul><li><strong>ဘာသာပြန်ခြင်း -</strong> ပိုကောင်းသော စကားလုံးများကို အကြံပြုပါ။ ဘာသာစကားတစ်ခုကို တိုးတက်စေပါ သို့မဟုတ် ထည့်ပါ။</li><li><strong>Bug အစီရင်ခံခြင်း -</strong> မည်သည့်တွက်ချက်ကိရိယာစာမျက်နှာတွင်မဆို တုံ့ပြန်ချက်ဖောင်ကို သုံးပါ၊ သို့မဟုတ် GitHub တွင် ပြဿနာတင်ပါ။</li><li><strong>တွက်ချက်ကိရိယာအသစ်များ -</strong> ကွင်းဆင်းလုပ်သားများနှင့် ဆည်မြောင်းလုပ်ငန်းသမားများကို ဝန်ဆောင်သော ဟိုက်ဒရောလစ် အင်ဂျင်နီယာကိရိယာများအတွက် အကြံဉာဏ်များကို အထူးကြိုဆိုသည်။</li><li><strong>Hosting -</strong> ချိတ်ဆက်မှု ကန့်သတ်ထားသော ဒေသတစ်ခုအတွက် ဤတွက်ချက်ကိရိယာများကို mirror လုပ်နိုင်လျှင် ကျွန်ုပ်ကို ဆက်သွယ်ပါ။</li></ul><h3>အင်တာနက်မရှိဘဲ အသုံးပြုခြင်း</h3><p>အင်တာနက်ချိတ်ဆက်ထားစဉ် တွက်ချက်ကိရိယာတစ်ခုခုကို တစ်ကြိမ်ဖွင့်ပါ၊ ထို့နောက် အင်တာနက်မရှိသည့်အခါတွင်ပါ အားလုံး ဆက်လည်ပတ်သည် - သင်ဆက်သုံးသည်နှင့်အမျှ ဘရောက်ဇာက ကိရိယာအစုံကို သိမ်းထားသည်။ ယန္တရားမှာ <strong>Progressive Web App (PWA)</strong> ဖြစ်သည်။ ထို့နောက် တွက်ချက်ကိရိယာအားလုံးသည် အင်တာနက်မရှိဘဲ အလုပ်လုပ်သည် - အင်တာနက် မလိုပါ။</p><p>Android သို့မဟုတ် iOS တွင် EngCalcs ကို သင့်စက်ပေါ်တွင် အက်ပ်တစ်ခုအဖြစ် ထည့်သွင်းရန် ဘရောက်ဇာ၏ "Add to Home Screen" ရွေးစရာကို သုံးပါ။ ဒက်စ်တော့တွင် ဘရောက်ဇာ၏ လိပ်စာဘားရှိ ထည့်သွင်းရန် အိုင်ကွန်ကို ရှာပါ။</p><p>တစ်ကြိမ်သုံး အင်တာနက်မရှိဘဲ အသုံးပြုရန် တွက်ချက်ကိရိယာတစ်ခုချင်းစီကို ဘရောက်ဇာ၏ "Save as…" မီနူးဖြင့်လည်း သိမ်းနိုင်သည်။</p><h3>ဆက်သွယ်ရန်</h3><p>Tom Haws၊ ဟိုက်ဒရောလစ် အင်ဂျင်နီယာနှင့် ဤတွက်ချက်ကိရိယာများ၏ တည်ထောင်သူ။<br />မည်သည့်တွက်ချက်ကိရိယာစာမျက်နှာတွင်မဆို တုံ့ပြန်ချက်ဖောင်ကို သုံးပါ၊ သို့မဟုတ် source code ကို <a target="_blank" href="https://github.com/hawstom/engcalcs">GitHub</a> တွင် ရယူပါ။</p>';
$ec_lang['contactSendMessage']='Tom Haws ထံ မက်ဆေ့ပေးပို့ပါ';
$ec_lang['contactYourName']='သင့်နာမည်:';
$ec_lang['contactYourEmail']='သင့်အီးမေးလ်လိပ်စာ:';
$ec_lang['contactSubject']='အကြောင်းအရာ:';
$ec_lang['contact_message']='မက်ဆေ့:';
$ec_lang['contactSpamPrefix']='ငါးပေါင်း တစ်ညီ';
$ec_lang['contactSpamPostfix']='(ကျေးဇူးပြု၍ စကားလုံးဖြင့် ရေးပါ။ 1=တစ် 2=နှစ် 3=သုံး 4=လေး 5=ငါး 6=ခြောက် 7=ခုနစ် +=ပေါင်း 5+1=6)';
$ec_lang['contactSubmitButton']='မက်ဆေ့တင်ပြရန်';
$ec_lang['contact_success']='ရေးပေးသည့်အချိန်များအတွက် ကျေးဇူးတင်ပါသည်။';
// Rock Chute Design (Robinson, Rice & Kadavy 1998). Prefix rc_.
$ec_lang['rc_main_menu']='ကျောက်ထောင်ချောင်း ဒီဇိုင်း (Robinson)';
$ec_lang['rc_main_title']='အခမဲ့ အွန်လိုင်း ကျောက်ထောင်ချောင်း ဒီဇိုင်း တွက်ချက်စက် — Robinson (1998)';
$ec_lang['rc_main_desc']='ကျောက်ထောင်ချောင်း ကျောက်ကာ အရွယ်အစား သတ်မှတ်ခြင်း — Robinson, Rice & Kadavy (1998)';
$ec_lang['rc_S0']='ချောင်းကြမ်းခင်း လျောစောင်းနှုန်း, S<sub>0</sub>';
$ec_lang['rc_qt']='<span class="ec-help" title="ကျောက်ထောင်ချောင်း ဝင်ပေါက်တွင် အနံတစ်ယူနစ်လျှင် စီးဆင်းမှု။ ကြမ်းခင်းအနံ B ရှိပြီး စီးဆင်းမှု စုစုပေါင်း Q ရှိသော ချောင်းတစ်ခုအတွက် q_t = Q / B ကို အသုံးပြုပါ။">ယူနစ်စီးဆင်းမှု စုစုပေါင်း, q<sub>t</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_np']='ကျောက်ကာ အပေါက်ပါမှုနှုန်း, n<sub>p</sub>';
$ec_lang['rc_sg']='<span class="ec-help" title="ရေနှင့်နှိုင်းယှဉ်သော သိပ်သည်းဆ။ ပုံမှန် ကျောက်ကြေ (granite) သို့မဟုတ် ကျောက်နက် (basalt) ≈ 2.65 ဖြစ်သည်။ Robinson သက်ဆိုင်မှု အပိုင်းအခြား: 2.54 မှ 2.82။">ကျောက် အလေးချိန်နှုန်း, sg <span class="ec-tip">?</span></span>';
$ec_lang['rc_SD']='<span class="ec-help" title="ကျောက်အရွယ်အစားဖြန့်ဝေမှု စံသွေဖည်ချက်။ တစ်ပုံစံတည်း ကျောက် ≈ 1.25။ Robinson သက်ဆိုင်သည့်အပိုင်းအခြား: 1.15 မှ 1.47။">ကျောက်အရွယ်အစားဖြန့်ဝေမှု SD = D<sub>84.1</sub>/D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_yn']='<span class="ec-help" title="ရေဝပ်ခြင်း (Hp > yn) သည် အထက်ဘက် တိုက်စားမှုကို လျှော့ချသဖြင့် လိုလားအပ်သည်။ (USDA)">ဝင်ပေါက်ချောင်းရှိ ပုံမှန်ရေအနက်, y<sub>n</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_D50']='<span class="ec-help" title="ညီမျှခြင်း 1 (S0 < 0.10) သို့မဟုတ် ညီမျှခြင်း 2 (0.10-0.40)။ သက်ဆိုင်မှု: D50 15-278 mm, S0 0.02-0.40။ အပိုင်းအခြားပြင်ပ: တွက်ချက်ခန့်မှန်းထားခြင်း။">လိုအပ်သော ကျောက်အလယ်အလတ်အရွယ်အစား, D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_eq_used']='အသုံးပြုသော ညီမျှခြင်း';
$ec_lang['rc_sg_check']='အလေးချိန်နှုန်း စစ်ဆေးမှု';
$ec_lang['rc_SD_check']='ကျောက်အရွယ်အစားဖြန့်ဝေမှု SD စစ်ဆေးမှု';
$ec_lang['rc_sg_ok']='sg သည် သက်ဆိုင်သည့် အပိုင်းအခြားအတွင်းရှိသည်';
$ec_lang['rc_sg_ok_tip']='2.54–2.82 (Robinson)';
$ec_lang['rc_sg_low']='sg သည် Robinson အပိုင်းအခြားအောက် ကျဆင်း';
$ec_lang['rc_sg_high']='sg သည် Robinson အပိုင်းအခြားထက် ကျော်လွန်';
$ec_lang['rc_sg_high_tip']='သက်ဆိုင်သည့် အပိုင်းအခြား: 2.54–2.82';
$ec_lang['rc_SD_ok']='SD သည် သက်ဆိုင်သည့် အပိုင်းအခြားအတွင်းရှိသည်';
$ec_lang['rc_SD_ok_tip']='1.15–1.47 (Robinson)';
$ec_lang['rc_SD_low']='SD သည် Robinson အပိုင်းအခြားအောက် ကျဆင်း';
$ec_lang['rc_SD_high']='SD သည် Robinson အပိုင်းအခြားထက် ကျော်လွန်';
$ec_lang['rc_SD_high_tip']='သက်ဆိုင်သည့် အပိုင်းအခြား: 1.15–1.47';
$ec_lang['rc_layer']='ကျောက်အလွှာ ထူမှု (2 × D<sub>50</sub>)';
$ec_lang['rc_crest_radius']='ထိပ်ဆုံး ကွေးမျဉ်း အချင်းဝက် (40 × D<sub>50</sub>)';
$ec_lang['rc_crest_length']='ထိပ်ဆုံး ကွေးမျဉ်း၏ ကွေးလိုက်အလျား';
$ec_lang['rc_apron_length']='<span class="ec-help" title="ချောင်းကျောက်၏ ဖွဲ့စည်းပုံ ထောက်ပံ့မှုအတွက် လိုအပ်သည်။ “ထွက်ပေါက်ပိုင်းနှင့် အောက်ဘက်ချောင်း ခုခံမှုကြောင့် ဖြစ်ပေါ်သော အနည်းဆုံး အောက်ဘက်ရေမျက်နှာ သည် ထွက်ပေါက်ပိုင်းရှိ ကျောက်ကာ တည်ငြိမ်မှုကို သေချာစေရန် လုံလောက်သည်။” (Robinson)">ထွက်ပေါက် ကြိုပြင် အလျား (15 × D<sub>50</sub>) <span class="ec-tip">?</span></span>';
$ec_lang['rc_n_chute']='ချောင်းအတွင်း Manning ကြမ်းတမ်းမှုနှုန်း, n';
$ec_lang['rc_Vm']='<span class="ec-help" title="qt ၏ ကျောက်အပေါက်များမှ ဖြတ်သန်းစီးဆင်းသော ပမာဏ။ ကျန်ရှိသော qs သည် မျက်နှာပြင်ပေါ်မှ စီးဆင်းသည်။ ထောင့်ချွန်ကျောက်ကြေအတွက် np မူလတန်ဖိုး = 0.45။">ကျောက်အလွှာ ဖြတ်သန်း ရေအလျင်နှုန်း, V<sub>m</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_qm']='အလွှာဖြတ်သန်း ယူနစ်စီးဆင်းမှု, q<sub>m</sub>';
$ec_lang['rc_qs']='မျက်နှာပြင် ယူနစ်စီးဆင်းမှု, q<sub>s</sub> (q<sub>t</sub> − q<sub>m</sub>)';
$ec_lang['rc_d']='ကျောက်ကာ မျက်နှာပြင်အပေါ် ရေစီးနက်မှု, d';
$ec_lang['rc_Hp']='<span class="ec-help" title="ရေဝပ်ခြင်း (Hp > yn) သည် အထက်ဘက် တိုက်စားမှုကို လျှော့ချသဖြင့် လိုလားအပ်သည်။ (USDA)">ဝင်ပေါက် ဆည်ဖိမြင့်ဆင့်, H<sub>p</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_ponding_check']='ဝင်ပေါက် ရေဝပ်မှု စစ်ဆေးမှု';
$ec_lang['rc_pond_ok']='H<sub>p</sub> > y<sub>n</sub> — အပေါ်ဘက်တွင် ရေဝပ်မှုရှိ';
$ec_lang['rc_pond_ok_tip']='မတ်စောက်သောချောင်းဝင်ပေါက်၏ အထက်ဘက်တွင် ရေဝပ်ခြင်းသည် လိုလားအပ်သည်၊ ၎င်းသည် အထက်ဘက်တိုက်စားမှုကို လျှော့ချသည်။ (USDA)';
$ec_lang['rc_pond_warn']='H<sub>p</sub> ≤ y<sub>n</sub> — ရေဝပ်မှု မရှိ — ဝင်ပေါက် ရေတိုက်စားနိုင်ခြေ';
$ec_lang['rc_pond_warn_tip']='ချောင်းဝင်ပေါက်၏ အပေါ်ဘက်တွင် ရေဝပ်မှု မရှိပါ; အပေါ်ဘက်တွင် ရေတိုက်စားမှု ဖြစ်ပေါ်နိုင်သည်။ (USDA)';
$ec_lang['rc_eq1']='ညီမျှခြင်း 1 (S<sub>0</sub> < 0.10) — ညင်သာသော လျောစောင်း';
$ec_lang['rc_eq2']='ညီမျှခြင်း 2 (0.10 ≤ S<sub>0</sub> ≤ 0.40) — ကျစောက်သော လျောစောင်း';
$ec_lang['rc_eq_warn_low']='S<sub>0</sub> < 0.02 — Robinson သက်ဆိုင်မှုအပိုင်းအခြားအောက် ကျဆင်း';
$ec_lang['rc_eq_warn_high']='S<sub>0</sub> > 0.40 — Robinson သက်ဆိုင်မှုအပိုင်းအခြားထက် ကျော်လွန်';
$ec_lang['rc_notes_1_term']='ကျောက်အရွယ်အစား ညီမျှခြင်းများ';
$ec_lang['rc_notes_1_def']='Robinson, Rice & Kadavy (1998) သည် ချောင်းလျောစောင်းနှုန်းနှင့် ယူနစ်စီးဆင်းမှုကို အခြေခံ၍ ကျောက်ကာ အလယ်အလတ်အရွယ်အစား D<sub>50</sub> အတွက် စမ်းသပ်ရလဒ် ညီမျှခြင်း နှစ်ခုကို ရေးဆွဲခဲ့သည်။ ညီမျှခြင်း 1 သည် ညင်သာသော လျောစောင်းများအတွက် (S<sub>0</sub> < 0.10) သက်ဆိုင်ပြီး; ညီမျှခြင်း 2 သည် ကျစောက်သော လျောစောင်းများအတွက် (0.10 ≤ S<sub>0</sub> ≤ 0.40) သက်ဆိုင်သည်။ ညီမျှခြင်းနှစ်ခုစလုံးသည် q<sub>t</sub> ကို m²/s ဖြင့် လိုအပ်ပြီး D<sub>50</sub> ကို mm ဖြင့် ပြန်ပေးသည်။ အတည်ပြုထားသော အပိုင်းအခြားမှာ 0.02 ≤ S<sub>0</sub> ≤ 0.40 ဖြစ်သည်။';
$ec_lang['rc_notes_2_term']='ယူနစ်စီးဆင်းမှု';
$ec_lang['rc_notes_2_def']='q<sub>t</sub> သည် ချောင်းထိပ်တွင် ယူနစ်စီးဆင်းမှု စုစုပေါင်း (အနံတစ်ယူနစ်လျှင် စီးဆင်းမှု စုစုပေါင်း) ဖြစ်သည်။ ကြမ်းခင်းအနံ B ရှိပြီး စီးဆင်းမှု စုစုပေါင်း Q သယ်ဆောင်သော ချောင်းတစ်ခုအတွက် q<sub>t</sub> ≈ Q / B ဟု ခန့်မှန်းပါ၊ သို့မဟုတ် ချောင်းဝင်ပေါက်ရှိ အကျပ်ရေနက်မှု အခြေအနေမှ တွက်ချက်ပါ။';
$ec_lang['rc_notes_3_term']='ကျောက်အလွှာ ဖြတ်သန်းစီးဆင်းမှု';
$ec_lang['rc_notes_3_def']='စီးဆင်းမှု စုစုပေါင်း၏ တစ်စိတ်တစ်ပိုင်းသည် ကျောက်ကာ၏ အပေါက်များမှ ဖြတ်သန်းစီးဆင်းသည် (အလွှာစီးဆင်းမှု q<sub>m</sub>); ကျန်ရှိသောအပိုင်းသည် ကျောက်မျက်နှာပြင်အပေါ်မှ စီးဆင်းသည် (q<sub>s</sub> = q<sub>t</sub> − q<sub>m</sub>)။ ရေစီးနက်မှု d ကို ချောင်းကြမ်းတမ်းမှုနှုန်း n ကို အသုံးပြု၍ မျက်နှာပြင်စီးဆင်းမှု q<sub>s</sub> အပေါ် ကျင့်သုံးသည့် Manning’s ညီမျှခြင်းမှ တွက်ချက်သည်။ ထောင့်ချွန်ကျောက်ကြေအတွက် မူလ အပေါက်ပါမှုနှုန်း n<sub>p</sub> = 0.45 ပုံမှန်ဖြစ်သည်။';
$ec_lang['rc_notes_5_term']='သက်ဆိုင်သည့် ကျောက်အရွယ်အစား အပိုင်းအခြား';
$ec_lang['rc_notes_5_def']='ဤညီမျှခြင်းများကို D<sub>50</sub> အပိုင်းအခြား 15 mm မှ 278 mm အထိ အသုံးပြု၍ ရေးဆွဲခဲ့သည်။ ဤအပိုင်းအခြားပြင်ပရှိ ရလဒ်များသည် တွက်ချက်ခန့်မှန်းထားခြင်းဖြစ်ပြီး နောက်ထပ် အင်ဂျင်နီယာဆုံးဖြတ်ချက်နှင့်အတူ အသုံးပြုသင့်သည်။';
$ec_lang['rc_notes_6_term']='ထွက်ပေါက် ကြိုပြင် အမြင့်';
$ec_lang['rc_notes_6_def']='ထွက်ပေါက်ပိုင်းရှိ ကျောက်ကာ၏ ထိပ်ဆုံးအမြင့်သည် အောက်ဘက်ချောင်းကြမ်းခင်းအမြင့်တွင် သို့မဟုတ် ၎င်းအောက်တွင် ရှိသင့်သည်။ ပိုမိုမြင့်ပါက ထွက်ပေါက်ကျောက်သည် တည်ငြိမ်မှုမရှိချေ။';

$ec_lang['rc_notes_7_def']='ဝင်ပေါက်ချောင်းရှိ ပုံမှန်ရေနက်မှုသည် q<sub>t</sub> ကို ဖြတ်သန်းစေရန် လိုအပ်သော ဆည်ဖိမြင့်ဆင့် (H<sub>p</sub>) ထက် နည်းသောအခါ၊ ချောင်းဝင်ပေါက်၏ အပေါ်ဘက်တွင် စီးဆင်းမှု ကန့်သတ်ခြင်း သို့မဟုတ် ရေဝပ်မှု ဖြစ်ပေါ်သည်။ ဤသည် ယေဘုယျအားဖြင့် လက်ခံနိုင်သည် — ရေဝပ်မှုသည် ရေအလျင်နှုန်းကို လျှော့ချပြီး အပေါ်ဘက် ရေတိုက်စားမှုကို တားဆီးသည်။ စစ်ဆေးရန်: ပေးထားသော q<sub>t</sub> နှင့် ထိပ်ဆုံးအနံအတွက် H<sub>p</sub> ကို ရှာဖွေရန် ဆည်တမံရေစီး တွက်ချက်စက်ကို အသုံးပြုပြီး ဝင်ပေါက်ချောင်း ပုံမှန်ရေနက်မှုနှင့် နှိုင်းယှဉ်ပါ။ H<sub>p</sub> သည် ပုံမှန်ရေနက်မှုထက် ကျော်လွန်ပါက ရေဝပ်မှု ဖြစ်ပေါ်လိမ့်မည်။';
$ec_lang['rc_notes_4_term']='ကိုးကားချက်';
$ec_lang['rc_notes_4_def']='Robinson, K.M., Rice, C.E., and Kadavy, K.C. (1998). “<a target="_blank" href="https://www.fs.usda.gov/biology/nsaec/fishxing/fplibrary/Robinson_1998_Design_of_Rock_Chutes.pdf">Design of rock chutes</a>.” <em>Transactions of the ASAE</em>, 41(3), 621–626. USDA ARS သည် တူညီသော နည်းစနစ်ကို အခြေခံ၍ <a target="_blank" href="https://data.nal.usda.gov/dataset/rock-chute-design">Excel စာရင်းဇယား</a> တစ်ခုကိုလည်း ထုတ်ပြန်ထားသည်။';
// Sketch labels
$ec_lang['rc_sketch_filter']='စစ်ထုတ်အလွှာ';
$ec_lang['rc_sketch_top_crest_curve']='ထိပ်ဆုံး ကွေးမျဉ်း';
$ec_lang['rc_sketch_outlet_apron']='ထွက်ပေါက် ကြိုပြင်';
$ec_lang['rc_sketch_radius']='အချင်းဝက်';
// Irrigation Pressure Calculator (branch pipe-network pressure/DU estimate). Prefix ip_.
$ec_lang['ip_main_menu']='ရေသွင်းစနစ် ဖိအား';
$ec_lang['ip_main_title']='အခမဲ့ အွန်လိုင်း ဆည်မြောင်းဖိအားနှင့် ဖြန့်ဝေမှုညီမျှမှု တွက်ချက်စက်';
$ec_lang['ip_main_desc']='စမ်းသပ် ဌာနခွဲ ဖိအားနှင့် ညီမျှမှု ခန့်မှန်းချက်';
$ec_lang['ip_h_supply']='ပေးသွင်းဖိအား';
$ec_lang['ip_elev_supply']='ပေးသွင်းအမြင့်, z<sub>supply</sub>';
$ec_lang['ip_q_design']='ရေထုတ်ကိရိယာ ဒီဇိုင်း ရေစီးနှုန်း, q<sub>design</sub>';
$ec_lang['ip_h_design']='ရေထုတ်ကိရိယာ ဒီဇိုင်း ဖိအား';
$ec_lang['ip_x']='<span class="ec-help" title="ပုံမှန် ဖိအားမညှိသော ရေထုတ်ကိရိယာများအတွက် 0.5; ဖိအားညှိ ရေထုတ်ကိရိယာများအတွက် သုညအနီး">ရေထုတ်ကိရိယာ စီးထွက်ထပ်ကိန်း, x <span class="ec-tip">?</span></span>';
$ec_lang['ip_reach_table_heading']='စမ်းသပ် လမ်းကြောင်း';
$ec_lang['ip_group_reach']='ပိုက်အပိုင်း';
$ec_lang['ip_group_upstream']='ရေအထက်ဘက်';
$ec_lang['ip_group_downstream']='ရေအောက်ဘက်';
$ec_lang['ip_group_loss']='ဆုံးရှုံးမှု';
$ec_lang['ip_is_lateral']='<span class="ec-help" title="ရွေးချယ်ထားလျှင် - ဤပိုက်အပိုင်းသည် စမ်းသပ်ဘေးပိုက်၏ အပိုင်းတစ်ခုဖြစ်ပြီး ၎င်းမှ ရေထုတ်ကိရိယာတစ်ခုစီက ရေထုတ်ယူသည်။ ဖယ်ရှားထားလျှင် - ဤပိုက်အပိုင်းသည် ပင်မပိုက်ဖြစ်ပြီး စမ်းသပ်လမ်းကြောင်းပေါ်တွင် မရှိသော ဘေးပိုက်များထံ ရေစီးနှုန်းကိုသာ ဆက်လက်ပို့ဆောင်ပေးသည်။">ဘေးပိုက် <span class="ec-tip">?</span></span>';
$ec_lang['ip_count']='<span class="ec-help" title="ဘေးပိုက်အတန်းများ: ဤပိုက်အပိုင်းရှိ ရေထုတ်ကိရိယာများသာ။ ပင်မပိုက်အတန်းများ: ဤပိုက်အပိုင်းမှ ခွဲထွက်သည့် ဤတစ်ခုမှလွဲ၍ အခြားဘေးပိုက်များပေါ်ရှိ ရေထုတ်ကိရိယာ စုစုပေါင်း။ စမ်းသပ်ဘေးပိုက်တွင် ဆုံးသည့် ပင်မပိုက်အပိုင်းအတွက်၊ ၎င်းတွင် ထိုနေရာမှလွန်၍ ပင်မပိုက်တစ်လျှောက်ရှိ ဘေးပိုက်များ သို့မဟုတ် တူညီသောဆုံမှတ်ကို မျှဝေသော ဘေးပိုက်များ (ဥပမာ ဆန့်ကျင်ဘက်ဘေးပိုက်) လည်း ပါဝင်သည် — ၎င်းတို့၏ရေစီးနှုန်းသည်လည်း ဤပိုက်အပိုင်းကိုပင် ဖြတ်သန်းသောကြောင့်ဖြစ်သည်။">ရေထုတ်ကိရိယာများ <span class="ec-tip">?</span></span>';
$ec_lang['ip_length']='L';
$ec_lang['ip_diameter']='D';
$ec_lang['ip_roughness']='e';
$ec_lang['ip_elev_ds']='<span class="ec-help" title="ဤပိုက်အပိုင်း၏ အောက်ဘက်စွန်းအမြင့်။ အတွင်းအတန်းများတွင် ရွေးချယ်နိုင်သည် (ဗလာထားလျှင် ညီညာသည်ဟု / အထက်ဆုံမှတ်နှင့်တူသည်ဟု ပုံသေယူဆသည်)။ နောက်ဆုံးအတန်းတွင် မဖြစ်မနေလိုအပ်သည်: ထိုတန်ဖိုးသည် နောက်ဆုံးရေထုတ်ကိရိယာ၏ အမြင့်ဖြစ်ပြီး လိုအပ်သောပေးသွင်းဖိအားကို တိုက်ရိုက် သတ်မှတ်သည်။">ရေအောက်ဘက် အမြင့် <span class="ec-tip">?</span></span>';
$ec_lang['ip_elev_ds_missing_warn']='နောက်ဆုံးရေထုတ်ကိရိယာ အမြင့် (နောက်ဆုံးအတန်း) ကို ဗလာချန်ထားခဲ့ပြီး ညီညာသည်ဟု ပုံသေထားသည် — တိကျသောရလဒ်ရရန် ထည့်သွင်းပါ';
$ec_lang['ip_press']='ဖိအား';
$ec_lang['ip_hf']='h<sub>f</sub>';
$ec_lang['ip_hm']='h<sub>m</sub>';
$ec_lang['ip_hl']='<span class="ec-help" title="ပိုက်အပိုင်း စုစုပေါင်းဆုံးရှုံးမှု, h_f + h_m">h<sub>L</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_pressure_warn']='ဖိအားနိမ့်/အနုတ်ဖိအား — လေထုအောက်ဖိအား အခြေအနေရှိမရှိ စစ်ဆေးပါ';
$ec_lang['ip_pressure_warn_short']='နိမ့်';
$ec_lang['ip_pressure_high']='ဖိအားမြင့်သောနေရာများတွင် ဖိအားလျှော့ချမှု လိုအပ်သည်';
$ec_lang['ip_pressure_high_short']='မြင့်';
$ec_lang['ip_max_head']='အများဆုံးခွင့်ပြု ပိုက်ဖိအား';
$ec_lang['ip_max_head_tip']='ဤတန်ဖိုးထက် ဖိအားပိုသော လိုင်းများကို အမှတ်အသားပြုသည်။ ဖိအားမြင့် စစ်ဆေးမှုကို ကျော်လိုပါက ဗလာချန်ထားပါ။';
$ec_lang['ip_h_far']='နောက်ဆုံးရေထုတ်ကိရိယာ ဖိအား';
$ec_lang['ip_q_supply']='<span class="ec-help" title="ပုံစံထုတ်ထားသော စမ်းသပ်လမ်းကြောင်းထဲသို့ ဝင်သည့်ရေစီးနှုန်းသာဖြစ်သည် — ဇုန်/စနစ်တစ်ခုလုံးအတွက် အောက်ရှိ အသုံးချဒီဇိုင်းအပိုင်းရှိ Q_zone ကို ကြည့်ပါ။">စမ်းသပ်လမ်းကြောင်း ပေးသွင်းရေစီးနှုန်း, Q<sub>supply</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_critical']='နောက်ဆုံးရေထုတ်ကိရိယာ ရေစီးနှုန်း, q<sub>last</sub>';
$ec_lang['ip_q_avg_lateral']='ပျမ်းမျှ ရေထုတ်ကိရိယာ ရေစီးနှုန်း (စမ်းသပ်ဘေးပိုက်), q<sub>avg</sub>';
$ec_lang['ip_dp_avg']='<span class="ec-help" title="ပုံမှန်ဘေးပိုက်တစ်ခုသည် ဤစမ်းသပ်ဘေးပိုက်ထက် ဖိအားမည်မျှပိုမြင့် (သို့မဟုတ် ပိုနိမ့်) လည်ပတ်သည်ဟု ခန့်မှန်းသနည်း။ စမ်းသပ်ဘေးပိုက်ကို တမင် အဆိုးဆုံးအခြေအနေဟု ယူဆထားသောကြောင့် ၎င်း၏ကိုယ်ပိုင်ပျမ်းမျှသည် လယ်ကွင်းပျမ်းမျှထက် နည်းသောခန့်မှန်းချက်ဖြစ်သည် — 0 တွင်ထားလျှင် အောက်ရှိ ညီမျှမှုစစ်ဆေးချက်နှင့် အသုံးချဒီဇိုင်းကိန်းဂဏန်းများသည် စမ်းသပ်ဘေးပိုက်၏ (အလားအလာကောင်းလွန်းနိုင်သော) ကိုယ်ပိုင်ပျမ်းမျှကို အတိုင်းအတာအတိုင်း သုံးမည်ဖြစ်သည်။">ခန့်မှန်း Δဖိအား၊ ပျမ်းမျှ နှင့် စမ်းသပ်ဘေးပိုက် နှိုင်းယှဉ်ချက် <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_avg_field']='<span class="ec-help" title="q_avg_lateral ကို ဘေးပိုက်အတန်းတစ်ခုစီ၏ ဖိအားအပေါ် အထက်ပါ ဖိအားကွာခြားချက်ကို ပေါင်းထည့်ကာ ပြန်လည်တွက်ချက်ထားသည် — စမ်းသပ်ဘေးပိုက်သည် ကိုယ်စားပြုပိုက်တစ်ခုမဟုတ်ဘဲ အဆိုးဆုံးအခြေအနေအဖြစ် ယူဆထားခြင်းအတွက် ပြင်ဆင်ရန် ကြိုးပမ်းချက်ဖြစ်သည်။ ညီမျှမှုစစ်ဆေးချက်နှင့် အောက်ရှိ အသုံးချဒီဇိုင်းအပိုင်း နှစ်ခုလုံးကို ထောက်ပံ့သည်။">ခန့်မှန်း လယ်ကွင်းပျမ်းမျှ ရေထုတ်ကိရိယာ ရေစီးနှုန်း, q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_du_estimate']='<span class="ec-help" title="နောက်ဆုံးရေထုတ်ကိရိယာ၏ တွက်ချက်ထားသောရေစီးနှုန်းကို ခန့်မှန်းလယ်ကွင်းပျမ်းမျှ ရေထုတ်ကိရိယာစီးနှုန်းဖြင့် စား၍ရသည် — ဤသည်မှာ စံပြ အောက်ဆုံးလေးပုံတစ်ပုံ ဖြန့်ဝေမှုညီမျှမှု (အောက်အုပ်စုပျမ်းမျှ ÷ စုစုပေါင်းလူဦးရေပျမ်းမျှ) ၏ ခန့်မှန်းတန်ဖိုးဖြစ်သည်; သို့သော် ဤသည်မှာ ပုံစံထုတ်ထားသော နမူနာငယ်နှင့် အသုံးပြုသူ ခန့်မှန်းချက်မှ ရသည်ဖြစ်ပြီး လယ်ကွင်းတစ်ခုလုံး၏ စာရင်းအင်းနမူနာမှ မဟုတ်ပါ။ 1 နှင့်အထက် တန်ဖိုးများသည် ဖြစ်နိုင်ပြီး မှန်ကန်သည့်တန်ဖိုးများဖြစ်သည်: ၎င်းသည် နောက်ဆုံးရေထုတ်ကိရိယာ၏ ဖိအားသည် ခန့်မှန်းလယ်ကွင်းပျမ်းမျှထက် တူညီ သို့မဟုတ် ပိုမြင့်နေသည်ဟု ဆိုလိုရုံဖြစ်ပြီး အခြားရေထုတ်ကိရိယာတစ်ခုသည် အနိမ့်ဆုံးဖိအားရှိသောနေရာ ဖြစ်နိုင်သည်။ ၎င်းသည် နောက်ဆုံးရေထုတ်ကိရိယာသည် နိမ့်ကျသောမြေပြင်ပေါ်တွင်ရှိခြင်း သို့မဟုတ် Δဖိအားခန့်မှန်းချက် သေးငယ်လွန်းခြင်းကြောင့် ဖြစ်နိုင်သည်။">ညီမျှမှုစစ်ဆေးချက်, q<sub>last</sub>/q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_worst_case_warn']='စမ်းသပ်ရေထုတ်ကိရိယာ ဖိအားသည် ပေးသွင်းဖိအားနှင့် ညီမျှ သို့မဟုတ် ကျော်လွန်နေသည်။ ၎င်းသည် အဆိုးဆုံးအခြေအနေရေထုတ်ကိရိယာ မဖြစ်နိုင်ခြင်း သို့မဟုတ် ပိုက်များကို ပိုသေးအောင်လုပ်နိုင်ခြင်းကြောင့် ဖြစ်နိုင်သည်။';
$ec_lang['ip_q_ratio']='<span class="ec-help" title="ဤသည်မှာ စံညီမျှမှု တိုင်းတာချက်၏ ခန့်မှန်းတန်ဖိုးနှင့် မတူညီပါ။">နောက်ဆုံးရေထုတ်ကိရိယာ ရေစီးနှုန်း ÷ ဒီဇိုင်းရေစီးနှုန်း, q<sub>last</sub>/q<sub>design</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_no_solution']='အဖြေမရှိပါ: လိုအပ်သော ပေးသွင်းဖိအားသည် ထည့်သွင်းထားသော ပေးသွင်းဖိအားထက် ကျော်လွန်နေသည်။ ပေးသွင်းဖိအားကို တိုးမြှင့်ပါ၊ လိုအင်ကို လျှော့ချပါ သို့မဟုတ် ပိုကြီးသောပိုက်ကို သုံးပါ။';
$ec_lang['ip_notes_1_def']='နောက်ဆုံး (အဝေးဆုံး) ရေထုတ်ကိရိယာရှိ ဖိအားကို ခန့်မှန်းပြီး၊ EGL ကို ပေးသွင်းရာဘက်သို့ ပိုက်အပိုင်းတစ်ခုပြီးတစ်ခု ပြန်လျှောက်ကာ ပွတ်တိုက်ဆုံးရှုံးမှုနှင့် ဒေသဆိုင်ရာဆုံးရှုံးမှုများကို လမ်းတစ်လျှောက် ပေါင်းထည့်သည်။ ဆုံမှတ်တစ်ခုစီတွင် အမြင့်နှင့် ရေအလျင် ဖိမြင့်ဆင့်ကို နုတ်၍ ထိုနေရာ၏ တကယ့်ဖိအားကို ဖော်ပြသည်။ ခန့်မှန်းထားသော အဝေးဆုံးအစွန်းဖိအားကို (နှစ်ပိုင်းပိုင်းနည်းဖြင့်) လိုအပ်သည့် ပေးသွင်းဖိအား တွက်ချက်ရလဒ်သည် ထည့်သွင်းထားသော ပေးသွင်းဖိအားနှင့် ကိုက်ညီသည်အထိ ချိန်ညှိသည် — Manning ပိုက်လိုင်းစီးဆင်းမှု တွက်ချက်စက်ရှိ ပိုက်ရေစီးနှုန်း ဖြေရှင်းစနစ်က ကိုင်တွယ်သည့် ကွင်းပိတ်ပြဿနာအတိုင်းပင်ဖြစ်ပြီး ဌာနခွဲကွန်ရက်တစ်ခုအထိ ကျယ်ပြန့်စေထားသည်။';
$ec_lang['ip_notes_2_term']='ပင်မပိုက်နှင့် ဘေးပိုက် ပိုက်အပိုင်းများ';
$ec_lang['ip_notes_2_def']='အတန်းတစ်ခုစီသည် ပေးသွင်းရာမှ နောက်ဆုံးရေထုတ်ကိရိယာအထိ ဟိုက်ဒရောလစ်အရ အဆိုးဆုံးဖြစ်သော လမ်းကြောင်းတစ်ခုတည်း (စမ်းသပ်လမ်းကြောင်း) ပေါ်ရှိ ပိုက်အပိုင်းတစ်ခုကို ကိုယ်စားပြုသည်။ ပင်မပိုက် အပိုင်းသည် စမ်းသပ်လမ်းကြောင်းပေါ်တွင် မရှိသော ဘေးပိုက်များထံသို့သာ ရေစီးနှုန်းကို ပို့ဆောင်သောကြောင့် ၎င်း၏ ရေထုတ်ယူမှုသည် ရိုးရှင်းသောမြှောက်ခြင်းသာဖြစ်သည် (ဒီဇိုင်းရေစီးနှုန်း × ပိုက်အပိုင်း၏ ရေထုတ်ကိရိယာ စုစုပေါင်း) — ဒေသဆိုင်ရာ ဖိအားအပေါ် တုံ့ပြန်မှု မရှိပါ။ ပင်မပိုက်သည် မျှဝေသုံးသော ပင်မလိုင်းဖြစ်သောကြောင့် စမ်းသပ်ဘေးပိုက်တွင် ဆုံးသည့် ပင်မပိုက်အပိုင်းတွင် ၎င်း၏ အစွန်းနှစ်ဖက်ကြားရှိ ဘေးပိုက်များသာမက ထိုနေရာမှ ပင်မပိုက်တစ်လျှောက် ဆက်လက်တည်ရှိသော ဘေးပိုက်များ သို့မဟုတ် တူညီသောဆုံမှတ်ကို မျှဝေသော ဘေးပိုက်များ (ဥပမာ ဆန့်ကျင်ဘက်ဘေးပိုက်) ပါ ထည့်တွက်ရမည် — ၎င်းတို့၏ ရေစီးနှုန်းသည် ခွဲမထွက်မီ ထိုပိုက်အပိုင်းကိုပင် ဖြတ်သန်းသောကြောင့်၊ ဤဇယားရှိ အခြားနေရာတွင် ပါသည်ဖြစ်စေ မပါသည်ဖြစ်စေ ထည့်တွက်ရမည်။ ဘေးပိုက်အပိုင်းသည် စမ်းသပ်ဘေးပိုက်ကိုယ်တိုင်၏ အပိုင်းတစ်ခုဖြစ်သည်: ရေထုတ်ကိရိယာ ရေစီးထွက်မှုကို q = k·H<sup>x</sup> မှတစ်ဆင့် တကယ့်ဒေသဆိုင်ရာဖိအားမှ တွက်ချက်ပြီး၊ ပိုက်အပိုင်းအတွင်း ရေထုတ်ကိရိယာတစ်ခုစီ ရေထုတ်ယူသည်နှင့်အမျှ ရေစီးနှုန်း လျော့နည်းလာမှုကို ထည့်တွက်ရန် ပွတ်တိုက်ဆုံးရှုံးမှုကို Christiansen ၏ F(n) မြောက်ဖော်ကိန်းဖြင့် လျှော့ချသည်။';
$ec_lang['ip_notes_3_term']='ကန့်သတ်ချက်များ';
$ec_lang['ip_notes_3_def']='ပုံသေ ပေးသွင်းဖိအားတစ်ခု (ပန့်မျဉ်းကွေးမပါ)၊ စမ်းသပ်လမ်းကြောင်းတစ်ခုတည်း (လယ်ကွင်းတစ်ခုလုံး မဟုတ်) နှင့် ပါရာမီတာနှစ်ခုပါ ရေထုတ်ကိရိယာမျဉ်းကွေး (ဖိအားညှိ ရေထုတ်ကိရိယာကို ခန့်မှန်းရန် ထပ်ကိန်းကို သုညအနီးထားပါ) ကို ပုံစံထုတ်သည်။ ညီမျှမှုအချိုးနှစ်မျိုးကို တမင်ခွဲခြား၍ တင်ပြသည်: q<sub>last</sub>/q<sub>avg,field</sub> သည် စံပြ အောက်ဆုံးလေးပုံတစ်ပုံ ဖြန့်ဝေမှုညီမျှမှု (အောက်အုပ်စုပျမ်းမျှ ÷ စုစုပေါင်းလူဦးရေပျမ်းမျှ) ၏ ခန့်မှန်းတန်ဖိုးဖြစ်သည်; သို့သော် ဤသည်မှာ ပုံစံထုတ်ထားသော နမူနာငယ်နှင့် အသုံးပြုသူ ခန့်မှန်းချက်မှ ရသည်ဖြစ်ပြီး စံပြ လယ်ကွင်းတစ်ခုလုံး၏ စာရင်းအင်းနမူနာမှ မဟုတ်ပါ။ ထို့အပြင် စမ်းသပ်ဘေးပိုက်ကို တမင် အဆိုးဆုံးအခြေအနေဟု ယူဆထားသောကြောင့် ၎င်း၏ မပြင်ဆင်ရသေးသော ကြမ်းတမ်းပျမ်းမျှသည် တကယ့်လယ်ကွင်းပျမ်းမျှထက် နည်းပြီး ညီမျှမှုကို တကယ့်ထက်ပိုကောင်းဟန်ပြမည်ဖြစ်သည်; Δဖိအား ထည့်သွင်းကွက်သည် ထိုစောင်းမှုကို တန်ပြန်ရန်အတွက်ပင် ရှိနေခြင်းဖြစ်သည်။ 1 နှင့်အထက် ညီမျှမှုတန်ဖိုးများ ရှိနိုင်ပြီး မှန်ကန်ပါသည်: ၎င်းသည် နောက်ဆုံးရေထုတ်ကိရိယာ၏ ဖိအားသည် ခန့်မှန်းလယ်ကွင်းပျမ်းမျှနှင့် တူညီ သို့မဟုတ် ပိုမြင့်နေသည်ဟု ဆိုလိုရုံဖြစ်ပြီး အခြားရေထုတ်ကိရိယာတစ်ခုသည် အနိမ့်ဆုံးဖိအားနေရာဖြစ်နိုင်သည်။ ၎င်းသည် နောက်ဆုံးရေထုတ်ကိရိယာ နိမ့်ကျသောမြေပြင်ပေါ်တွင်ရှိခြင်း သို့မဟုတ် Δဖိအားခန့်မှန်းချက် သေးငယ်လွန်းခြင်းကြောင့် ဖြစ်နိုင်သည်။ q<sub>last</sub>/q<sub>design</sub> သည် ထုတ်လုပ်သူ သတ်မှတ်ရေစီးနှုန်းနှင့် နှိုင်းယှဉ်သော ညီမျှမှုမဟုတ်သည့် သီးခြားစစ်ဆေးချက်ဖြစ်သည် — စနစ်တစ်ခုလုံး ဖိအားများလွန်း/နည်းလွန်းခြင်းကို ရှာဖွေရာတွင် အသုံးဝင်သော်လည်း၊ ဒီဇိုင်း/သတ်မှတ်ရေစီးနှုန်းသည် စနစ်၏ တကယ့်ပျမ်းမျှ လုပ်ဆောင်ဖိအားနှင့် သီးခြားစီဖြစ်နေသောကြောင့် ညီမျှမှုကိန်းဂဏန်းနှင့်အတူ သီးခြားဖတ်ရှုရမည့် စစ်ဆေးချက်ဖြစ်သည်။';
$ec_lang['ip_notes_4_def']='Christiansen, J.E. (1942). "Irrigation by sprinkling." California Agricultural Experiment Station Bulletin 670။ အသေးစား ရေသွင်းစနစ် ဒီဇိုင်းအတွက် ASAE/ASABE စံနှုန်းများသည် ပေါက်များစွာမှ ပွတ်တိုက်ဆုံးရှုံးမှု တွက်ချက်နည်းတူကို အသုံးပြုသည်။';
$ec_lang['ip_notes_5_term']='အသုံးချ ဒီဇိုင်း';
$ec_lang['ip_notes_5_def']='ရေသွင်းနှုန်းနှင့် စနစ်/ဇုန် ရေစီးနှုန်းတို့သည် ခန့်မှန်း လယ်ကွင်းပျမ်းမျှ ရေထုတ်ကိရိယာစီးနှုန်း (q<sub>avg,field</sub> — စမ်းသပ်ဘေးပိုက်ကိုယ်ပိုင်ပျမ်းမျှကို ထည့်သွင်းထားသော Δဖိအားခန့်မှန်းချက်ဖြင့် ပြင်ဆင်ထားသည်) ကို အသုံးပြုသည်၊ ခန့်မှန်းရိုးရိုးနှုန်းကို မဟုတ်ပါ: PR = q<sub>avg,field</sub> / A<sub>e</sub>၊ ပြင်ဆင်ပြီးသော ပုံစံထုတ်တန်ဖိုးမှ ရရှိသည်။ အကွာအဝေးနှင့် စနစ်တစ်ခုလုံးရှိ ဘေးပိုက်/ရေထုတ်ကိရိယာ အရေအတွက်များသည် ဤနေရာတွင် သီးခြားထည့်သွင်းချက်များဖြစ်သည်၊ အကြောင်းမှာ စမ်းသပ်လမ်းကြောင်းသည် အဆိုးဆုံးအခြေအနေ ဌာနခွဲတစ်ခုကိုသာ ပုံစံထုတ်ပြီး လယ်ကွင်းရှိ ဘေးပိုက်တိုင်းကို ပုံစံမထုတ်သောကြောင့်ဖြစ်သည်။';



// --- Branched Pipe Network (bpn_) --- English source ---
$ec_lang['bpn_main_menu']='ဌာနခွဲပိုက်ကွန်ရက်';
$ec_lang['bpn_main_title']='အခမဲ့ အွန်လိုင်း ဌာနခွဲပိုက်ကွန်ရက် ဖိအား တွက်ချက်စက် (ပတ်ကွင်း မပါ)';
$ec_lang['bpn_main_desc']='ဌာနခွဲ (သစ်ပင်ပုံစံ) ပိုက်ကွန်ရက် စီးဆင်းမှုနှင့် ဖိအား';
// Edited by TGH 2026-09-07
$ec_lang['bpn_h_source_tip']='ငြိမ်သက် ပေးသွင်းဖိမြင့်ဆင့်: ရေစီးနှုန်း သုညတွင် ရင်းမြစ်ဖိမြင့်ဆင့်။ ပေးသွင်းအမြင့်အထက်ရှိ ရေကန် သို့မဟုတ် ရေတိုင်ကီ ရေမျက်နှာပြင်အမြင့်၊ သို့မဟုတ် ရေတင်စက်၏ ပိတ်ထားချိန်ဖိမြင့်ဆင့်။ ရေတင်စက် သို့မဟုတ် ပြောင်းလဲနေသော ပေးသွင်းမျဉ်းကွေးတစ်ခု သတ်မှတ်ရန် ပေးသွင်းအမှတ် ၂ နှင့် ၃ ကို ထည့်ပါ; ကိရိယာသည် ဒီဇိုင်းရေစီးနှုန်းတွင် ဖိမြင့်ဆင့်ကို ဖတ်ယူသည်။';
$ec_lang['bpn_elev_source']='ပေးသွင်း အမြင့်';
$ec_lang['bpn_q_total']='စုစုပေါင်း ရေစီးနှုန်း';
$ec_lang['bpn_q_total_tip']='ရင်းမြစ်မှ ထွက်ခွာသော စုစုပေါင်းရေစီးနှုန်း (ကွန်ရက်အတွင်းရှိ လိုအင်များ အားလုံး၏ ပေါင်းလဒ်)။';
$ec_lang['bpn_p_min']='အနိမ့်ဆုံး ဖိအား';
$ec_lang['bpn_p_min_tip']='ကွန်ရက်တစ်ခုလုံးတွင် အနိမ့်ဆုံးဖြစ်သော ရေအောက်ဘက်ဖိအား; အရေးကြီးဆုံးပေးသွင်းရာနေရာ။';
$ec_lang['bpn_method']='ပွတ်တိုက်မှု နည်းလမ်း';
$ec_lang['bpn_method_hw']='Hazen-Williams';
$ec_lang['bpn_method_dw']='Darcy-Weisbach';
$ec_lang['bpn_method_manning']='Manning';
$ec_lang['bpn_line_table_heading']='ပိုက်လိုင်းများ';
$ec_lang['bpn_id_tip']='ဤပိုက်လိုင်း၏ အမည်။ အခြားလိုင်းများသည် ၎င်းအား ရေအထက်ဘက် ကော်လံတွင် ကိုးကားသည်။';
$ec_lang['bpn_upstream']='ရေအထက်ဘက် ID';
// Edited by TGH 2026-09-07
$ec_lang['bpn_upstream_tip']='ဤလိုင်းအား ပေးသွင်းသော လိုင်း၏ ID။ ၎င်း၏အပေါ်ရှိ လိုင်းကို တိုက်ရိုက်လိုက်နာစေရန် ဗလာထားပါ (ရိုးရှင်းသော စီးရီးပိုက်လိုင်း)။ အခြားလိုင်းတစ်ခုမှ ခွဲထွက်ရန် ဤနေရာတွင် ID တစ်ခု ထည့်ပါ။';
$ec_lang['bpn_roughness_tip']='ရွေးချယ်ထားသော ပွတ်တိုက်မှုနည်းလမ်းအတွက် ပိုက်ကြမ်းတမ်းမှု - Manning n၊ Hazen-Williams C၊ သို့မဟုတ် Darcy-Weisbach ကြမ်းတမ်းမှုအမြင့် e (အလျားတစ်ခု)။ ချောမွေ့သော ပလပ်စတစ်ပိုက်၏ ပုံမှန်တန်ဖိုး - n ခန့် 0.009၊ C ခန့် 150၊ e ခန့် 0.0015 mm။';
$ec_lang['bpn_demand']='လိုအင်';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_tip']='ဤလိုင်း၏ ရေအောက်ဘက်စွန်းတွင် ပေးအပ်သော သတ်မှတ်ရေစီးနှုန်း။';
$ec_lang['bpn_demand_mult']='လိုအင် မြှောက်ကိန်း';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_mult_tip']='ထိပ်ချိန် သို့မဟုတ် အနာဂတ်ကြီးထွားမှု တွက်ချက်မှုများအတွက် လိုင်းတိုင်း၏ လိုအင်ကို တစ်ပြိုင်နက် မြှောက်ပေးသည်။ ထည့်သွင်းထားသည့်အတိုင်း လိုအင်များကို အသုံးပြုလိုပါက 1 ကို သုံးပါ။';
$ec_lang['bpn_elev_down']='ရေအောက်ဘက် အမြင့်';
// Edited by TGH 2026-09-07
$ec_lang['bpn_q_line']='လိုင်းရေစီးနှုန်း';
$ec_lang['bpn_q_line_tip']='ဤလိုင်းက သယ်ဆောင်သော စုစုပေါင်းရေစီးနှုန်း: ၎င်း၏ ကိုယ်ပိုင်လိုအင်နှင့် ၎င်းက ပေးသွင်းသော ရေအောက်ဘက် လိုအင်များအားလုံး ပေါင်းထားသည်။';
$ec_lang['bpn_p_down']='ရေအောက်ဘက် ဖိအား';
// Edited by TGH 2026-09-07
// Edited by TGH 2026-09-07
$ec_lang['bpn_p_down_tip']='ဤလိုင်း၏ ရေအောက်ဘက်ဆုံမှတ်တွင် ဂေ့ချ်ဖိအားဖိမြင့်ဆင့်။ အနှုတ်တန်ဖိုး (အမှတ်အသားပြုထား) သည် လေထုဖိအားအောက် ဖြစ်ကြောင်းညွှန်ပြသည်; ဒီဇိုင်းကို စစ်ဆေးပါ။';
$ec_lang['bpn_sketch_heading']='ကွန်ရက် ပုံကြမ်း';
$ec_lang['bpn_source_label']='ရင်းမြစ်';
$ec_lang['bpn_line_problem']='ဤလိုင်းသည် ရင်းမြစ်နှင့် မချိတ်ဆက်ရသေးပါ - ၎င်းသည် အမည်မသိ ရေအထက်ဘက် ID တစ်ခုကို ညွှန်ပြနေသည်၊ မိမိကိုယ်ကို ကိုးကားနေသည်၊ အခြားလိုင်းတစ်ခုက အသုံးပြုပြီးသား ID ကို ထပ်ခါထပ်ခါ သုံးထားသည်၊ (သို့) ပတ်ကွင်းတစ်ခု ဖြစ်နေသည်။ မချိတ်ဆက်ရသေးသော လိုင်းများကို မဖြေရှင်းဘဲ ချန်ထားသည်။';
$ec_lang['bpn_bad_id_short']='ID အမှား';


$ec_lang['bpn_pressure_warn']='နိမ့်/အနှုတ် ဖိအား; လေထုဖိအားအောက် အခြေအနေများကို စစ်ဆေးပါ';
$ec_lang['bpn_pressure_warn_short']='နိမ့်';
$ec_lang['bpn_notes_1_term']='ပုံသေအားဖြင့် စီးရီး၊ ခြွင်းချက်ဖြင့်သာ ဌာနခွဲ';
// Edited by TGH 2026-09-07
$ec_lang['bpn_notes_1_def']='ရေအထက်ဘက် ID ကို အလွတ်ထားလျှင် လိုင်းသည် ၎င်း၏အထက်ရှိ လိုင်းကို အတန်းလိုက် ပိုက်လိုင်းအဖြစ် လိုက်ပါသည်။ ၎င်းမှ ခွဲထွက်ရန် ရေအထက်ဘက်လိုင်း၏ ID ကို ထည့်သွင်းပါ။ ပုံမှန်မှာ အတန်းလိုက် ပိုက်လိုင်း ဖြစ်ပြီး ခွဲထွက်ချက် ထည့်သွင်းသည့်နေရာတွင်သာ သစ်ပင်ပုံစံ ဖြစ်ပေါ်သည်။';
$ec_lang['bpn_notes_2_term']='ဌာနခွဲကွန်ရက်သာ၊ ပတ်ကွင်း မပါ';
$ec_lang['bpn_notes_2_def']='လိုင်းတိုင်းတွင် ရေအထက်ဘက်လိုင်း တစ်ခုတည်း ရှိသည် (သစ်ပင်ပုံစံ)။ ဤကိရိယာသည် ထပ်ခါထပ်ခါ တွက်ချက်သည့် နည်းလမ်းများ (EPANET သို့မဟုတ် ဆင်တူများ) လိုအပ်သော ပတ်ကွင်းပါ ကွန်ရက်များကို မဖြေရှင်းပါ။ ကွန်ရက်တွင် ပတ်ကွင်း မရှိသဖြင့် ဖြေရှင်းချက်သည် တိုက်ရိုက်ဖြစ်ပြီး တိကျသည်။';
$ec_lang['bpn_notes_3_term']='လက်ရှိ ဖိအားထိန်းချုပ်မှု မပါ';
$ec_lang['bpn_notes_3_def']='သတ်မှတ် ဒေသဆိုင်ရာဆုံးရှုံးမှု ဗားဗ်တစ်ခု (k-value) ကို ထည့်နိုင်သော်လည်း၊ ဖိအားလျှော့ချသော သို့မဟုတ် ဖိအားထိန်းထားသော ဗားဗ်များ (PRV/PSV) ကို မထည့်နိုင်ပါ။ ၎င်းတို့၏ ဖွင့်/ပိတ် အခြေအနေသည် ရေစီးနှုန်းနှင့် ဖိအားပေါ် မူတည်သောကြောင့် ထပ်ခါထပ်ခါ တွက်ချက်ရန် လိုအပ်စေသည်။';
$ec_lang['bpn_supply2_q']='ပေးသွင်း ရေစီးနှုန်း ၂';
$ec_lang['bpn_supply2_h']='ပေးသွင်း ဖိမြင့်ဆင့် ၂';
$ec_lang['bpn_supply3_q']='ပေးသွင်း ရေစီးနှုန်း ၃';
$ec_lang['bpn_supply3_h']='ပေးသွင်း ဖိမြင့်ဆင့် ၃';
$ec_lang['bpn_supply_pt_tip']='ရွေးချယ်စရာ ပေးသွင်းမျဉ်းကွေး အမှတ် ၂ နှင့် ၃။ ရေတင်စက်တစ်ခု၊ သို့မဟုတ် ပိုမိုပေးသွင်းလေ ဖိမြင့်ဆင့်ကျဆင်းလေဖြစ်သော မည်သည့်ရင်းမြစ်ကိုမဆို ပုံစံချရန် တစ်ခုစီအတွက် ရေစီးနှုန်းနှင့် ဖိမြင့်ဆင့်ကို ထည့်ပါ; ကိရိယာသည် ဒီဇိုင်းရေစီးနှုန်းတွင် ဖိမြင့်ဆင့်ကို ဖတ်ယူသည်။ အထက်ပါ အမှတ် ၁ သည် ရေစီးနှုန်း သုညရှိ ငြိမ်သက်ဖိမြင့်ဆင့် ဖြစ်သည်။ ဆက်တိုက် ရေကန်ဖိမြင့်ဆင့်တစ်ခုအတွက် ၂ နှင့် ၃ ကို ဗလာထားပါ။';
$ec_lang['bpn_h_supply']='ပေးသွင်း ဖိမြင့်ဆင့်';
$ec_lang['bpn_h_supply_tip']='ဒီဇိုင်းရေစီးနှုန်းတွင် ပေးသွင်းမျဉ်းကွေးမှ ဖတ်ယူထားသော ရင်းမြစ်ဖိမြင့်ဆင့်။ မျဉ်းကွေးညီညာသောအခါ (ရေကန်) ထည့်သွင်းထားသော ရင်းမြစ်ဖိမြင့်ဆင့်နှင့် ညီမျှသည်။';
$ec_lang['bpn_supply1_h']='ငြိမ်သက် ပေးသွင်းဖိမြင့်ဆင့်';
$ec_lang['lpn_main_menu']='ရေပေးသွင်း ကွန်ရက်';
$ec_lang['lpn_main_title']='EPANET ဖြေရှင်းစက်ပါသော အခမဲ့ အွန်လိုင်း ရေပေးသွင်း ကွန်ရက် ပုံစံပြုမှု';
$ec_lang['lpn_main_desc']='ရေပေးသွင်းကွန်ရက် ခွဲခြမ်းစိတ်ဖြာမှု - ပတ်ကွင်းပါ ပိုက်ကွန်ရက်ကို ရေးဆွဲပါ (သို့) EPANET ဖိုင်များကို တင်သွင်းပါ';
$ec_lang['lpn_title_units']='{units} ယူနစ်များ';
$ec_lang['lpn_tool_select']='ရွေးချယ်ရန်';
$ec_lang['lpn_tool_add_junction']='ဆက်စပ်နေရာ';
$ec_lang['lpn_tool_add_reservoir']='ရေကန်';
// A TANK is a separate asset from a reservoir (ROADMAP Task 248, 2026-08-14), not a
// reservoir with a level typed into it. A reservoir never runs down; a tank does. A
// steady-state solve cannot tell them apart, which is exactly why the two need different
// names on screen -- the difference is in what happens next, not in this instant.
$ec_lang['lpn_tool_add_tank']='ရေတိုက်';
$ec_lang['lpn_tool_add_pipe']='ပိုက်လိုင်း';
$ec_lang['lpn_tool_add_pump']='ရေတင်စက်';
// A VALVE is a LINK, like a pipe and a pump -- it sits in the line between two nodes, not on a
// node (ROADMAP Task 248 phase 2, 2026-08-14). Four types are offered and the page names each one
// by what it does as well as by the abbreviation an engineer already knows, because the letters
// alone teach nobody and the words alone are longer than a modeller wants to read every time.
$ec_lang['lpn_tool_add_valve']='ဗားလ်';
$ec_lang['lpn_tool_add_text']='စာသား';
// Junction and Pipe (Task 719): Tom's WaterCAD command, a junction, a pipe, a junction, a pipe, until Escape.
$ec_lang['lpn_tool_add_chain']='ဆက်စပ်နေရာ ပိုက်လိုင်း ဆက်တိုက်';
$ec_lang['lpn_tool_vertices']='အကွေ့မှတ်များ';
// ---- CUSTOMERS: metered demands, lumped at the nearest node (ROADMAP Task 247) ----
// **THE FEATURE IS CALLED CUSTOMER AND NOTHING A PERSON READS SAYS METER** (Tom, 2026-09-18:
// *"This feature's name is Customer"*, and *"we are changing 'Meter' to 'Customer' all over in
// the interface"*). The key names still say meter and that is deliberate: renaming 26 translated
// files buys nothing a reader can see. A Customer is OURS -- EPANET has no such object, so there
// is no industry term to defer to. Everything hydraulic in these strings is EPANET's own word all
// the same -- demand, junction, pipe -- because inventing language an engineer does not recognise
// has been struck here three times. "Station along the pipe" is the survey word for a distance
// measured along a route, which is what it is.
$ec_lang['lpn_tool_add_meter']='ဖောက်သည်';
$ec_lang['lpn_tool_add_meter_tip']='ဖောက်သည်အမှတ်ကို သတ်မှတ်ပါ၊ ထို့နောက် ၎င်း၏ ချိတ်ဆက်မှုဖြစ်သော link သို့မဟုတ် node ကို သတ်မှတ်ပါ။ ဖောက်သည်အတွက် သင်ပေးသော လိုအင်ကို ထို link ၏ အနီးဆုံးအစွန်းရှိ node သို့ ပေါင်းထည့်သည်။';
$ec_lang['lpn_mode_add_meter']='ဖောက်သည် - ဖောက်သည်ရှိရာနေရာကို သတ်မှတ်ပါ၊ ထို့နောက် ၎င်းကို ဝန်ဆောင်ပေးသော ပိုက်လိုင်း သို့မဟုတ် node ကို ရွေးချယ်ပါ။ သို့မဟုတ် ပယ်ဖျက်ရန် Esc သုံးပါ။';
$ec_lang['lpn_pane_tab_customers']='ဖောက်သည်များ';
// The Shape table (Task 779). Closed is a polygon's closure, not a pipe's or valve's status, so it
// is a key of its own and not lpn_field_closed: many languages use different words for the two.
// Points is the column of the Shape's points, "Shape S1, point 2" in lpn_snap_shape_point.
$ec_lang['lpn_pane_tab_shapes']='ရေးဆွဲပုံများ';
$ec_lang['lpn_pane_shape_closed']='ပိတ်ထားသည်';
$ec_lang['lpn_pane_shape_points']='အမှတ်များ';
$ec_lang['lpn_customer_heading']='ဖောက်သည် {id}';
// ROADMAP Task 247. lpn_field_account and lpn_field_account_tip were DELETED 2026-09-19 (Tom:
// "Didn't I say to trash Account number since they can just make a Custom property for that or
// anything else?" and "Since Customer is a pseudo-node, what if we provide existing properties like
// Description and Tag instead of Account number? Then we aren't inventing something, and we incur no
// language debt."). A customer now carries lpn_field_desc and lpn_field_tag, the two identity
// strings every node and link already uses. Do not re-add an account key: a utility that wants a
// field of its own name makes a custom property.
$ec_lang['lpn_field_meter_demand']='ဝန်ဆောင်မှုတစ်ခုလျှင် လိုအင်';
$ec_lang['lpn_field_meter_count']='ဝန်ဆောင်မှု အရေအတွက်';
$ec_lang['lpn_field_meter_total']='စုစုပေါင်း လိုအင်';
$ec_lang['lpn_field_meter_total_tip']='အောက်တွင် အမည်ဖော်ပြထားသော ဆက်စပ်နေရာသို့ ထည့်သော စုစုပေါင်း။';
$ec_lang['lpn_field_meter_pipe']='ချိတ်ဆက်ထားသော အစိတ်အပိုင်း';
$ec_lang['lpn_field_meter_pipe_suggest']='အနီးဆုံး အစိတ်အပိုင်းမှာ {id} ဖြစ်သည်။ ဤဖောက်သည်ကို ၎င်းနှင့် ချိတ်ဆက်ရန် ၎င်း၏ ID ကို ဤနေရာတွင် ထည့်ပါ။';
// Task 247, Tom, 2026-09-25: a service connected exactly to a node reads as a node, never as a
// pipe at station 0 or 100. Shown in place of lpn_field_meter_pipe/station/offset, never beside
// them (renderCustomerFields()).
$ec_lang['lpn_field_meter_node']='ချိတ်ဆက်ထားသည့်နေရာ';
$ec_lang['lpn_field_meter_node_tip']='ဤဖောက်သည် ချိတ်ဆက်ထားသည့် ဆက်စပ်နေရာ။ ၎င်းအစား ထိုပိုက်လိုင်းတစ်လျှောက်ရှိ အကွာမှတ်တစ်ခုမှ ဝန်ဆောင်ပေးရန် ချိတ်ဆက်မှတ်ကို ပိုက်လိုင်းပေါ်သို့ ဖိဆွဲပါ။';
$ec_lang['lpn_meter_pipe_unknown']='ဤပရောဂျက်တွင် {id} ဟု အမည်ပေးထားသော မည်သည့်အရာမျှ မရှိသောကြောင့်၊ ဖောက်သည်ကို ရှိနေရာတွင်ပင် ထားခဲ့သည်။';
// ROADMAP Task 247. A customer's demand follows a pattern exactly as a junction's does, so the
// heading is the junction's own whole label reused and only the tip is new: what it says that the
// junction's does not is that the number the pattern multiplies is the TOTAL, count included.
$ec_lang['lpn_meter_pattern_unknown']='ဤပရောဂျက်တွင် {id} ဟု အမည်ပေးထားသော ပုံစံ မရှိသောကြောင့်၊ ဖောက်သည်ကို ရှိနေသည့်အတိုင်းပင် ထားခဲ့သည်။';
$ec_lang['lpn_meter_placed']='ဖောက်သည် {id} ကို ထည့်ပြီး။ ၎င်း၏ ဖော်ပြချက်နှင့် လိုအင်ကို ဖောက်သည်များဇယားတွင် ထည့်သွင်းပါ၊ သို့မဟုတ် ၎င်း၏ ဂုဏ်သတ္တိဘောက်စ်ကို ဖွင့်ရန် ရွေးချယ်ရန် မုဒ်တွင် ၎င်းကို ရွေးချယ်ပါ။';
$ec_lang['lpn_field_meter_pipe_tip']='ဤဖောက်သည်၏ ဝန်ဆောင်မှု ချိတ်ဆက်သည့် အစိတ်အပိုင်း။ ပြောင်းရန် အခြားအစိတ်အပိုင်းတစ်ခု၏ ID ကို ဤနေရာတွင် သို့မဟုတ် ဖောက်သည်များဇယားတွင် ထည့်ပါ၊ သို့မဟုတ် ချိတ်ဆက်မှတ်ကို အခြားအစိတ်အပိုင်းသို့ ဆွဲရွှေ့ပါ။';
$ec_lang['lpn_field_meter_station']='ပိုက်လိုင်းတစ်လျှောက် အကွာမှတ် (%)';
$ec_lang['lpn_field_meter_station_tip']='ဝန်ဆောင်မှုချိတ်ဆက်ရာနေရာသို့ ပိုက်လိုင်းတစ်လျှောက် အကွာအဝေး၊ ပထမ node မှ ဒုတိယ node အထိ ပိုက်လိုင်း၏ ရာခိုင်နှုန်းအဖြစ်။ 0 သည် တစ်ဖက်စွန်းဖြစ်ပြီး 100 သည် အခြားတစ်ဖက်စွန်း ဖြစ်သည်။ ပိုက်လိုင်းပေါ်ရှိ စက်ဝိုင်းသည် ညွှန်ပြကိရိယာဖြင့် ထိုအလုပ်ကိုပင် လုပ်သည်။';
$ec_lang['lpn_field_meter_offset']='ပိုက်လိုင်းမှ ဘေးကွာမှု';
$ec_lang['lpn_field_meter_offset_tip']='အပေါင်းတန်ဖိုးသည် ပထမ node မှ ဒုတိယ node သို့ ကြည့်သည့် ပိုက်လိုင်း၏ ညာဘက်ဖြစ်သည်။ ဤနေရာတွင် တန်ဖိုးတစ်ခု ထည့်သွင်းလျှင် ဖောက်သည်ကို ပင်မပိုက်၏ အခြားတစ်ဖက်သို့ ရွှေ့နိုင်ပြီး ဝန်ဆောင်မှုလိုင်းကို ပင်မပိုက်နှင့် အမြဲထောင့်မှန် ဖြစ်စေသည်။';
$ec_lang['lpn_field_meter_lumped']='အမှတ်သို့ ပေါင်းထည့်ထားသည်';
$ec_lang['lpn_field_meter_lumped_tip']='အနီးဆုံး အမှတ်။ ဤဖောက်သည်\'၏ လိုအင်များကို ထိုနေရာတွင် ပေါင်းထည့်ထားသည်။';
$ec_lang['lpn_node_customers']='ဖောက်သည် လိုအင်များ';
$ec_lang['lpn_node_customers_tip']='ဤနေရာသည် အနီးဆုံး node ဖြစ်သောကြောင့် ဤနေရာတွင် ထည့်သွင်းထားသော ဖောက်သည်များစာရင်း။ ဖောက်သည်လိုအင်များသည် ဤနေရာတွင် စာရင်းပြုထားသော အခြားလိုအင်များအပြင် ထပ်ပေါင်းသည်။ ဖောက်သည်ကို မြေပုံပေါ်တွင် ၎င်းရှိရာ သို့မဟုတ် ဖောက်သည်များဇယားတွင် တည်းဖြတ်သည်။';
$ec_lang['lpn_node_customers_sum']='{total} {unit} (ဖောက်သည်များ ({n}) မှ)';
$ec_lang['lpn_customer_detached']='⚠ ဤဖောက်သည်သည် ပိုက်လိုင်းနှင့် ချိတ်ဆက်မထားသောကြောင့်၊ ၎င်း၏ လိုအင်သည် အဖြေများတွင် မပါဝင်ပါ။ ၎င်းကို ဖျက်ပါ၊ (သို့) ပိုက်လိုင်းတစ်ခု ဆွဲပြီး ဖောက်သည်ကို ၎င်းပေါ်သို့ ရွှေ့ပါ။';
$ec_lang['lpn_customer_fixed_head']='⚠ ထိုပိုက်လိုင်း၏ အနီးဆုံးအစွန်းသည် ပုံသေ ရေမျက်နှာပြင်တစ်ခု ဖြစ်နေသောကြောင့်၊ ဤလိုအင်သည် ပုံဖော်တွက်ချက်မှုကို သက်ရောက်မှု မရှိပါ။';
$ec_lang['lpn_customer_node_inactive']='ဤဖောက်သည်ကို ဤအခြေအနေတွင် အသက်မဝင်သော ဆက်စပ်နေရာတစ်ခုသို့ သတ်မှတ်ထားသောကြောင့် ၎င်း၏ လိုအင်သည် ဖြေရှင်းမှုတွင် မပါဝင်ပါ။';
$ec_lang['lpn_customer_detached_count']='ပိုက်လိုင်းနှင့် ချိတ်ဆက်မထားသော ဖောက်သည်များ ({n})။ ၎င်းတို့၏ လိုအင်ကို ထည့်တွက်မထားပါ။';
$ec_lang['lpn_meter_pick_pipe']='ယခု ဤဖောက်သည်ကို ဝန်ဆောင်ပေးသော ပိုက်လိုင်း သို့မဟုတ် node ကို ရွေးချယ်ပါ။ ဖောက်သည်သည် သင်ထားသည့်နေရာတွင် ဆက်ရှိသည်။ ပယ်ဖျက်ရန် Escape နှိပ်ပါ။';
$ec_lang['lpn_inp_export_flat_customers']='EPANET ဖိုင်တွင် ဖောက်သည်များ မရှိပါ။ ဤပရောဂျက်ရှိ ဖောက်သည်များ ({n}) ၏ လိုအင်ကို ဖောက်သည်တစ်ဦးစီ သတ်မှတ်ထားသော ဆက်စပ်နေရာပေါ်ရှိ လိုအင်အတန်းတစ်ခုအဖြစ် ဖောက်သည်၏ တဂ်ဖြင့် အမည်ပေး၍ ရေးသည်။ ဖိုင်သည် ဖောက်သည်ကိုယ်တိုင်ကို မမှတ်တမ်းတင်ပါ - ၎င်း၏ တည်နေရာ၊ ၎င်းကို ဝန်ဆောင်သော ပိုက်လိုင်း၊ ထိုပိုက်လိုင်းတစ်လျှောက် ဝန်ဆောင်မှု ချိတ်ဆက်သည့်နေရာ သို့မဟုတ် ၎င်းကိုယ်စားပြုသော ဝန်ဆောင်မှုအရေအတွက်။ ထိုအချက်အလက်သည် ပရောဂျက်တွင် ဆက်ရှိသည်၊ ၎င်းကို ထိန်းရန် ပရောဂျက်ဖိုင်ကို သိမ်းပါ။';

$ec_lang['lpn_area_hint_window_start']='ဝင်းဒိုး၏ ထောင့်တစ်ခုကို သတ်မှတ်ပါ။';
$ec_lang['lpn_area_hint_window_go']='အပြီးသတ်ရန် ဆန့်ကျင်ဘက်ထောင့်ကို သတ်မှတ်ပါ။';
$ec_lang['lpn_area_hint_lasso_start']='ဘောင် စတင်ရန် အမှတ်တစ်ခု သတ်မှတ်ပါ။';
$ec_lang['lpn_area_hint_lasso_go']='ဘောင်ကို ဆွဲရန် ရွှေ့ပါ။ အပြီးသတ်ရန် နောက်ဆုံးအမှတ်ကို သတ်မှတ်ပါ။';
$ec_lang['lpn_area_hint_polygon_start']='ပိုလီဂွန်ဧရိယာ၏ ပထမထောင့်ကို သတ်မှတ်ပါ။ အပြီးသတ်ရန် နှစ်ချက်နှိပ်ပါ။';
$ec_lang['lpn_area_hint_polygon_go']='ထောင့်တစ်ခုစီကို သတ်မှတ်ပါ။ အပြီးသတ်ရန် နောက်ဆုံးထောင့်ကို နှစ်ချက်နှိပ်ပါ။';
// Tom, 2026-09-08, his own sentence: *"Hold Shift during selection to preserve the existing
// selection set and toggle (add/remove) affected assets."* Reworded so "toggle" needs no gloss.
$ec_lang['lpn_area_hint_shift']='ရွေးချယ်ထားပြီးသားများကို ဆက်လက်ထိန်းထားလျက် ထပ်ထည့်ခြင်း (သို့) ဖယ်ရှားခြင်း (toggle) ပြုလုပ်ရန် ရွေးချယ်နေစဉ် Shift ကို ဖိထားပါ။';
// On a finger a window or a lasso is press, drag, lift (Tom, 2026-09-08); the polygon keeps its
// taps and its own two sentences above.
$ec_lang['lpn_area_hint_touch_start']='မြေပုံပေါ်တွင် ဖိထားပြီး သင်လိုချင်သည့် နေရာပတ်လည်ကို ဆွဲပါ၊ ထို့နောက် လက်လွှတ်ပါ။';
$ec_lang['lpn_area_hint_touch_go']='သင်လိုချင်သည့်နေရာ ပတ်လည်ကို ဆွဲပါ၊ အပြီးသတ်ရန် လက်လွှတ်ပါ။';
// The bubble's own dismissal (Tom, 2026-09-08: *"we better make the area help bubble
// dismissable with a 'Show this' checkbox"*). His words, unchanged. The way back is the
// Settings row below, because a checkbox that hides the box it sits in cannot undo itself.
$ec_lang['lpn_area_hint_show']='ဤအရာကို ပြရန်';
$ec_lang['lpn_multi_title']='{n} ခု ရွေးချယ်ထားသည်';
$ec_lang['lpn_multi_varies']='အမျိုးမျိုး';
$ec_lang['lpn_multi_applied']='{n} ခုပေါ်တွင် {prop} ကို သတ်မှတ်ခဲ့သည်။';
$ec_lang['lpn_multi_no_fields']='ဤနေရာတွင် ၎င်းတို့ အတူတကွ သတ်မှတ်နိုင်သော အရာ တစ်ခုမျှ မရှိပါ။';
$ec_lang['lpn_pane_pasted']='ကူးထည့်ခဲ့သော ဆဲလ်များ ({n})။ မပြောင်းလဲသော ဆဲလ်များ ({skipped})။';
// Added after "This network has none of these yet." on an empty table, which is where a paste lands.
$ec_lang['lpn_pane_paste_here']='ဤနေရာကို ရွေးချယ်ပြီး spreadsheet မှ အတန်းများကို ကူးထည့်၍ ထည့်ပါ။';
// Asked before a paste as plain text (Ctrl+Shift+V, the one paste that can change IDs) would change the ID of {n} rows
// that already exist; the buttons are Paste and Cancel. Tom asked it to say what will happen (2026-12-21).
$ec_lang['lpn_pane_paste_ids_differ']='ဤကူးထည့်မှုက ပြောင်းလဲသော ID များ ({n})။ ထိုအတန်းများကို အမည်ပြောင်းရန် ကူးထည့် ကို နှိပ်ပါ။ မည်သည့်အရာမျှ မပြောင်းလိုပါက ပယ်ဖျက်ရန် ကို နှိပ်ပါ။';
// A paste that would add rows is refused whole when any row fails. {reasons} is one or more of the
// Row sentences below, each naming the row of the pasted block, counted from 1.
$ec_lang['lpn_pane_paste_refused']='မည်သည့်အရာမျှ မကူးထည့်ခဲ့ပါ။ {reasons}';
$ec_lang['lpn_pane_paste_more']='ဤနေရာတွင် မပြသထားသော ပြဿနာရှိသည့် အတန်းများ - {n}။';
$ec_lang['lpn_pane_paste_no_id']='အတန်း {row}: အတန်းအသစ်တစ်ခုသည် ID တစ်ခု လိုအပ်သည်။';
$ec_lang['lpn_pane_paste_bad_id']='အတန်း {row}: ID {id} တွင် ကွက်လပ် (သို့) ကိုးကားပုဒ် ပါဝင်နေသည်။';
$ec_lang['lpn_pane_paste_id_taken']='အတန်း {row}: ID {id} ကို အသုံးပြုပြီးသားဖြစ်သည်။';
$ec_lang['lpn_pane_paste_id_twice']='အတန်း {row}: ID {id} ကို ဤကူးထည့်မှုအတွင်း နှစ်ကြိမ် သုံးထားသည်။';
// {first} and {second} are the project's two coordinate names, such as Latitude and Longitude.
$ec_lang['lpn_pane_paste_no_position']='အတန်း {row}: အမှတ်အသစ်တစ်ခုသည် {first} နှင့် {second} နှစ်ခုစလုံး လိုအပ်သည်။';
$ec_lang['lpn_pane_paste_no_ends']='အတန်း {row}: မျဉ်းအသစ်တစ်ခုသည် မှ အမှတ်နှင့် သို့ အမှတ် လိုအပ်သည်။';
$ec_lang['lpn_pane_paste_no_node']='အတန်း {row}: အမှတ် {id} မရှိသေးပါ။ အမှတ်များကို ဦးစွာ ကူးထည့်ပြီးမှ လိုင်းများကို ကူးထည့်ပါ။';
$ec_lang['lpn_pane_paste_same_ends']='အတန်း {row}: မှ နှင့် သို့ သည် အမှတ်တစ်ခုတည်း ဖြစ်နေသည်။';
// {text} is what was pasted and {col} is the column heading, with its unit, such as Diameter (in).
$ec_lang['lpn_pane_paste_bad_cell']='အတန်း {row}: {text} သည် မှန်ကန်သော {col} မဟုတ်ပါ။';
// A new Text's position, the same rule paste-creates-rows gives a new node ({first}/{second} are
// the project's two coordinate names).
$ec_lang['lpn_pane_paste_text_no_position']='အတန်း {row}: စာသားအသစ်တစ်ခုသည် {first} နှင့် {second} နှစ်ခုစလုံး လိုအပ်သည်။';
// {id} is what the Text table's own Attached to cell named.
$ec_lang['lpn_pane_paste_no_anchor']='အတန်း {row}: {id} သည် ဤကွန်ရက်တွင် အမှတ် (သို့) ပိုက်လိုင်း မဟုတ်သေးပါ။ ၎င်းကို ဦးစွာ ကူးထည့်ပြီးမှ ဤစာသားကို ကူးထည့်ပါ။';
$ec_lang['lpn_pane_paste_customer_no_position']='အတန်း {row}: ဖောက်သည်အသစ်တစ်ခုသည် {first} နှင့် {second} နှစ်ခုစလုံး လိုအပ်သည်။';
$ec_lang['lpn_pane_paste_shape_no_points']='အတန်း {row}: ရေးဆွဲပုံအသစ်တစ်ခုသည် ၎င်း၏ အမှတ်များ လိုအပ်သည်။';
// {pair} is the Points heading's own pair in this project's axis words: X/Y, N/E or Lat/Lon.
$ec_lang['lpn_pane_paste_shape_bad_points']='အတန်း {row}: {text} သည် အမှတ်စာရင်း မဟုတ်ပါ။ အမှတ်တစ်ခုစီကို {pair} အဖြစ် ရေးပြီး ဒဿမအမှတ်အဖြစ် အစက် (.) ကို သုံးကာ အမှတ်များကို | ဖြင့် ခြားပါ။';
$ec_lang['lpn_pane_paste_shape_closed_few']='အတန်း {row}: ပိတ်ထားသော ရေးဆွဲပုံသည် အနည်းဆုံး အမှတ်သုံးခု လိုအပ်သည်။';
$ec_lang['lpn_pane_paste_no_customer_ref']='အတန်း {row}: ဖောက်သည်အသစ်တစ်ခုသည် ချိတ်ဆက်ထားသော ပိုက်လိုင်း (သို့) အမှတ် လိုအပ်သည်။';
$ec_lang['lpn_pane_paste_no_pipe']='အတန်း {row}: ပိုက်လိုင်း {id} မရှိသေးပါ။ ပိုက်လိုင်းများကို ဦးစွာ ကူးထည့်ပြီးမှ ဖောက်သည်များကို ကူးထည့်ပါ။';
$ec_lang['lpn_pane_paste_no_customer_node']='အတန်း {row}: ဆက်စပ်နေရာ {id} မရှိသေးပါ။ ဆက်စပ်နေရာများကို ဦးစွာ ကူးထည့်ပြီးမှ ဖောက်သည်များကို ကူးထည့်ပါ။';
$ec_lang['lpn_pane_paste_customer_node_no_pipe']='အတန်း {row}: အမှတ် {id} တွင် ဖောက်သည်တစ်ဦး ချိတ်ဆက်ရန် ပိုက်လိုင်း မရှိပါ။';
$ec_lang['lpn_pane_filled']='အောက်သို့ဖြည့်ခဲ့သော ဆဲလ်များ ({n})။ မပြောင်းလဲသော ဆဲလ်များ ({skipped})။';
$ec_lang['lpn_pane_filldown']='အောက်သို့ဖြည့်ရန်';
$ec_lang['lpn_pane_delete_element']='အစိတ်အပိုင်း ဖျက်ရန်';
$ec_lang['lpn_pane_delete_elements']='အစိတ်အပိုင်းများ ဖျက်ရန်';
$ec_lang['lpn_pane_fill_none']='ဤရွေးချယ်မှုတွင် အောက်သို့ ဖြည့်နိုင်သည့် မည်သည့်အရာမျှ မရှိပါ။';
$ec_lang['lpn_pane_ctrlenter_filled']='ဖြည့်ခဲ့သော ဆဲလ်များ ({n})။ မပြောင်းလဲသော ဆဲလ်များ ({skipped})။';
$ec_lang['lpn_pane_hide_col']='ဤကော်လံကို ဖျောက်ရန်';
$ec_lang['lpn_pane_hide_cols']='ဤကော်လံများကို ဖျောက်ရန်';
$ec_lang['lpn_pane_show_all_cols']='ကော်လံအားလုံးကို ပြရန်';
$ec_lang['lpn_pane_sort_asc']='အငယ်မှအကြီး စီရန်';
$ec_lang['lpn_pane_sort_desc']='ကြီးစဉ်ငယ်လိုက် စီရန်';
$ec_lang['lpn_pane_manage_cols']='ကော်လံများ စီမံရန်…';
$ec_lang['lpn_pane_manage_cols_title']='ကော်လံများ စီမံရန်';
$ec_lang['lpn_pane_manage_cols_show']='ပြရန်';
$ec_lang['lpn_pane_manage_cols_up']='အပေါ်သို့ ရွှေ့ရန်';
$ec_lang['lpn_pane_manage_cols_down']='အောက်သို့ ရွှေ့ရန်';
$ec_lang['lpn_pane_manage_cols_top']='အစသို့ ရွှေ့ရန်';
$ec_lang['lpn_pane_manage_cols_bottom']='အဆုံးသို့ ရွှေ့ရန်';
$ec_lang['lpn_pane_manage_cols_width']='အကျယ် (em)';
$ec_lang['lpn_pane_width_tip']='ကော်လံအကျယ်များကို ပရောဂျက်ထဲတွင် မဟုတ်ဘဲ ဤဘရောက်ဇာထဲတွင် သိမ်းထားသည်။ မူလအကျယ်သို့ ပြန်ရန် ကော်လံ ခြားမျဉ်းကို နှစ်ချက်နှိပ်ပါ။';
$ec_lang['lpn_pane_colmenu_tip']='ကော်လံများကို ဖျောက်ရန် (သို့) စီမံရန်';
$ec_lang['lpn_tool_area_window']='ဘောင်ဖြင့် ရွေးချယ်ရန်';
$ec_lang['lpn_tool_area_lasso']='ဘောင်ဝိုင်းဖြင့် ရွေးချယ်ရန်';
$ec_lang['lpn_tool_area_polygon']='ပုံစံကွက်ဖြင့် ရွေးချယ်ရန်';
$ec_lang['lpn_tool_delete']='ဖျက်ရန်';
$ec_lang['lpn_tool_zoom_extent']='ပုံလုံးပြရန်';
$ec_lang['lpn_tool_zoom_selection']='ရွေးထားသည်ကို ပုံလုံးပြရန်';
$ec_lang['lpn_tool_zoom_window']='ဇူးမ် ဘောင်';
$ec_lang['lpn_zoom_in']='ဇူးမ် ချဲ့ရန်';
$ec_lang['lpn_zoom_out']='ဇူးမ် လျှော့ရန်';
$ec_lang['lpn_field_text_bold']='စာလုံးထူ';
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
$ec_lang['lpn_field_text_anchor']='ချိတ်ဆက်ထားသည့်နေရာ';
$ec_lang['lpn_field_text_align']='အလျားလိုက် ချိန်ညှိမှု';
$ec_lang['lpn_field_text_align_left']='ဘယ်';
$ec_lang['lpn_field_text_align_center']='အလယ်';
$ec_lang['lpn_field_text_align_right']='ညာ';
$ec_lang['lpn_field_text_valign']='ဒေါင်လိုက် ချိန်ညှိမှု';
$ec_lang['lpn_field_text_valign_top']='အပေါ်';
$ec_lang['lpn_field_text_valign_middle']='အလယ်';
$ec_lang['lpn_field_text_valign_bottom']='အောက်';
$ec_lang['lpn_field_text_rotation']='ထောင့် (ဒီဂရီ)';
$ec_lang['lpn_field_text_match_pipe']='အနီးဆုံး လိုင်း၏ ထောင့်ဘက်သို့ လှည့်ပါ';
$ec_lang['lpn_field_text_flip']='180° လှည့်ရန်';
// A Text object may follow a junction, reservoir or tank, or a station along a pipe, pump or
// valve (Task 502). This row names what it is following. OUR VOCABULARY: the element is a Text.
$ec_lang['lpn_field_text_attached']='ချိတ်ဆက်ထားသည့်အရာ';
// **THE TIP CARRIES THE MISSING ROWS** (Tom, 2026-09-08: *"in its properties, there are no
// alignment selectors. An old text does have alignment selectors."*). A Text placed near a node or
// a pipe follows it, and an attached Text is not offered the two alignment rows (his own 2026-08-18
// ruling: the leader decides). Nothing said so, so two Texts that look alike offered different
// controls; this row already states the attachment, so it is where the consequence belongs.
$ec_lang['lpn_field_text_attached_tip']='ဤစာသားကို အစိတ်အပိုင်းတစ်ခုနှင့် လိုက်နိုင်လောက်အောင် နီးကပ်စွာ ထားရှိခဲ့သောကြောင့် ၎င်းသည် ထိုအစိတ်အပိုင်းနှင့်အတူ ရွေ့လျားပြီး ခေါင်းဆောင်မျဉ်းတစ်ခု ရှိသည်။ ခေါင်းဆောင်မျဉ်းပေါ်ရှိ စာသားသည် ၎င်းတည်ရှိသည့် ဘက်မှ အလျားလိုက်နှင့် ဒေါင်လိုက် ချိန်ညှိမှုကို ယူသောကြောင့် ချိတ်ဆက်ထားစဉ် ထိုအတန်း နှစ်ခုကို မပေးထားခြင်း ဖြစ်သည်။';
// **A JUNCTION'S OWN EMITTER, THE ROW THAT WAS MISSING** (Task 191; Tom, 2026-09-08: *"emitter
// coeff. ... should be under Node properties."*). EPANET states the coefficient per junction and
// the exponent once for the whole model, which is why only the second had a control.
// runtime: units appended -- the page writes the flow and pressure unit tokens after the label, so
// the value names no unit itself.
$ec_lang['lpn_field_emitter']='ဖျန်းစက် ကိန်း';
$ec_lang['lpn_field_emitter_tip']='ဖိအားပေါ်မူတည်သည့် ထပ်တိုး ထွက်စီးမှုတစ်ခု၊ ရေဖျန်းစက်၊ ဖွင့်ထားသော ထွက်ပေါက် (သို့) မော်ဒယ်ပြုလုပ်ထားသော ယိုစိမ့်မှုတစ်ခုအတွက်။ ၎င်းထုတ်လွှတ်သည့် ရေစီးနှုန်းမှာ ဤကိန်းနှင့် ဖိအားကို ဖျန်းစက် ထပ်ကိန်းအထိ တင်ထားသော တန်ဖိုးကို မြှောက်ထားခြင်း ဖြစ်ပြီး၊ ၎င်းကို ကွန်ရက်တစ်ခုလုံးအတွက် ဆက်တင်များ၊ တွက်ချက်မှု၊ ဟိုက်ဒရောလစ် တွင် တစ်ကြိမ်သာ သတ်မှတ်သည်။ သာမန် ဆက်စပ်နေရာတစ်ခုတွင် ဗလာချန်ထားပါ။';
$ec_lang['lpn_field_elev']='အမြင့်';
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
$ec_lang['lpn_field_head']='ဖိမြင့်ဆင့်';
// 'head' is a documented trap term in glossary.json (anatomical head; pressure). The tip says
// outright that it is a height and not a pressure, which is the exact confusion the glossary's
// avoid list guards against.
$ec_lang['lpn_field_head_tip']='ရေကန်ရှိ ရေမျက်နှာပြင်အဆင့်ကို အမြင့်တစ်ခုအဖြစ် တိုင်းတာသည်၊ ဖိအားအဖြစ် မဟုတ်ပါ။ ရေမျက်နှာပြင်ကို ရေကန်၏အမြင့်တွင် ထားလိုပါက ဗလာချန်ထားပါ။';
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
$ec_lang['lpn_field_tank_base_elev']='ကြမ်းပြင် အမြင့်';
$ec_lang['lpn_field_tank_base_elev_tip']='ရေတိုက်ကြမ်းပြင်၏ အမြင့်၊ ၎င်းမှ ရေအနက်နှင့် ထုထည်ကို တိုင်းတာသည်။ ဗလာထားလျှင် ကြမ်းပြင်သည် မြေအမြင့်တွင် ရှိသည်။';
$ec_lang['lpn_tank_ground_elev_tip']='ရေတိုက်တည်ရှိရာ မြေအမြင့်။ ဆက်စပ်နေရာတွင်ကဲ့သို့ ရေတိုက်ရှိ ဖိအားကို ဤနေရာမှ တိုင်းတာသည်။';
$ec_lang['lpn_field_tank_level']='ကနဦး ရေနက်ရှိုင်းမှု';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_level_tip']='ရေတိုက်ထဲတွင် ရပ်နေသော ရေ၏ နက်ရှိုင်းမှု၊ ရေတိုက်ကြမ်းပြင်မှ အပေါ်သို့ တိုင်းတာသည်။ ရေမျက်နှာပြင်မှာ ရေတိုက်ကြမ်းပြင်၏ အမြင့်နှင့် ဤနက်ရှိုင်းမှု ပေါင်းထားသည့် တန်ဖိုးဖြစ်သည်။';
$ec_lang['lpn_field_tank_minlevel']='အနိမ့်ဆုံး ရေနက်ရှိုင်းမှု';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_minlevel_tip']='ရေတိုက်ကို အလွတ်အဖြစ် သတ်မှတ်သည့် ရေနက်ရှိုင်းမှု၊ ရေတိုက်ကြမ်းပြင်မှ အပေါ်သို့ တိုင်းတာသည်။';
$ec_lang['lpn_field_tank_maxlevel']='အမြင့်ဆုံး ရေနက်ရှိုင်းမှု';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_maxlevel_tip']='ရေတိုက်ကို ပြည့်နေသည်ဟု သတ်မှတ်သည့် ရေနက်ရှိုင်းမှု၊ ရေတိုက်ကြမ်းပြင်မှ အပေါ်သို့ တိုင်းတာသည်။';
$ec_lang['lpn_field_tank_diameter']='ရေတိုက် အချင်း';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_diameter_tip']='ရေတိုက်၏ တစ်ဖက်မှ တစ်ဖက်သို့ အနံ။ ၎င်းသည် အမြင့်နှင့် တူညီသော ယူနစ်ဖြင့်ဖော်ပြသည်၊ ပိုက်အချင်း ယူနစ်ဖြင့် မဟုတ်ပါ။ ၎င်းက ရေနက်ရှိုင်းမှု တစ်ခုအတွက် ရေမည်မျှ ဆံ့မည်ကို သတ်မှတ်ပေးသည်။';
// 'head' is a documented trap term in glossary.json. This tip names it as a level, which is the
// same guard lpn_field_head_tip carries for the reservoir.
// Edited by TGH 2026-09-07
$ec_lang['lpn_tank_head_tip']='ရေတိုက်ရှိ ရေမျက်နှာပြင် အမြင့် - ကြမ်းပြင်အမြင့်နှင့် ရေအနက် ပေါင်းထားသည့် တန်ဖိုးဖြစ်သည်။';
$ec_lang['lpn_close']='ပိတ်ရန်';
// The corner buttons beside every standing box's X (Task 441). Each is an icon-only button, so the
// value is its name: the hover tip and the screen reader's label at once. Auto-hide is a toggle and
// says its state through aria-pressed, so one wording serves both states (AutoCAD's own word).
$ec_lang['lpn_dock_left']='မြေပုံ၏ ဘယ်ဘက်တွင် ချထားရန်';
$ec_lang['lpn_dock_right']='မြေပုံ၏ ညာဘက်တွင် ချထားရန်';
$ec_lang['lpn_dock_float']='မျောထားရန်';
$ec_lang['lpn_dock_autohide']='အလိုအလျောက် ဖျောက်ရန်';
// The property popup's own name, in its drag bar (Tom, 2026-09-08: *"maybe the right title is
// 'Properties'"*). It names the BOX, not the element in it: lpn_popup_title below the bar carries
// the element's id and its rename box, and the two are read one under the other.
$ec_lang['lpn_popup_boxtitle']='ဂုဏ်သတ္တိများ';
// What a docked Properties box says while nothing is selected: it stays in its dock (Tom, 2026-10-07).
$ec_lang['lpn_popup_none']='မည်သည့်အရာမျှ မရွေးချယ်ထားပါ။ ဂုဏ်သတ္တိများကို ကြည့်ရန် မြေပုံပေါ်ရှိ အစိတ်အပိုင်းတစ်ခုကို ရွေးချယ်ပါ။';
$ec_lang['lpn_empty_hint']='ဥပမာတစ်ခု ဖွင့်ရန် ဖိုင် > ပရောဂျက်အသစ် ကိုသုံးပါ။ သို့မဟုတ် ကိရိယာဘားမှ ရေကန်၊ ဆက်စပ်နေရာနှင့် ပိုက်လိုင်း ထည့်ခြင်းဖြင့် စတင်ပါ။';
// ROADMAP Task 647, Tom 2026-09-13: a project with elements, none of which the current view can
// see, reads exactly like a lost project unless something says otherwise. Shown in a centred
// overlay on the map (see #lpn_offscreen_notice in Looped-Network.php), paired with a "Zoom to
// fit" button that reuses lpn_tool_zoom_extent rather than a second copy of that string.
$ec_lang['lpn_offscreen_intact']='သင့်ကွန်ရက်သည် မပျက်စီးပါ။';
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
$ec_lang['lpn_examples_welcome']='EPANET ဖြေရှင်းစက်ဖြင့် ရေပေးရေးကွန်ရက် မော်ဒယ်လုပ်ခြင်းကို ကြိုဆိုပါသည်';
$ec_lang['lpn_examples_heading']='နမူနာတစ်ခု၏ မိတ္တူကို ဖွင့်ရန်';
$ec_lang['lpn_examples_sub']='နမူနာတစ်ခုစီကို မိတ္တူအဖြစ် ဖွင့်သည်။ ၎င်းကို တည်းဖြတ်ပြီး သိမ်းပါ၊ သို့မဟုတ် ပြန်စရန် မိတ္တူအသစ်တစ်ခု ဖွင့်ပါ။';
$ec_lang['lpn_examples_open']='ဖွင့်ရန်';
$ec_lang['lpn_examples_menu']='ဥပမာ ဖွင့်ရန်…';
$ec_lang['lpn_examples_blank']='(သို့) ဤနေရာမှ စတင်ပါ';
// The SAME exit, worded for the other way in, is lpn_close (Task 699 merged its own 'Close' key
// into it). Opened from File the user already has work on screen, so "start with a blank map"
// reads as "discard it" and they do not dare press the only button that leaves (Tom, 2026-08-17:
// "I can't back out of the gallery... I am forced to open an example"). Closing never touches a
// project either way.
$ec_lang['lpn_examples_size']='နေရာ - {nodes}၊ မျဉ်း - {links}';
$ec_lang['lpn_examples_failed']='ဥပမာများကို ဖွင့်၍မရခဲ့ပါ။ ပုံဆွဲမှုတစ်ခု စတင်ရန် ဖိုင် > ပရောဂျက်အသစ် ကိုသုံးပါ။';
$ec_lang['lpn_examples_loading']='ဥပမာများ ဖွင့်နေသည်…';
// Two new Help rows (Tom, 2026-08-14). "Fix something" is a VERB, which is the point: it invites
// the small correction people actually send -- a wrong word, a bad number -- rather than sounding
// like a request for money or code, which is what "Contribute" reads as to most visitors. It opens
// contact.php, the same place the old page-bottom invitation went.
$ec_lang['lpn_help_fix']='တစ်ခုခု ပြင်ရန်';
$ec_lang['lpn_help_notes']='ဤစာမျက်နှာအကြောင်း မှတ်ချက်များ';
$ec_lang['lpn_guide_about_heading']='ဤတွက်ချက်စက်အကြောင်း';
$ec_lang['lpn_guide_group_from']='{menu} မှ';
$ec_lang['lpn_guide_menu_named']='{menu} မီနူး';
// **THE NEW BOX, TASK 745** (Tom, 2026-09-29: reorganize Help into three groups, with a new
// "Tables and Hotkeys" box gathering all table help and all keyboard shortcuts). One key names
// both the Help row and the box's own title bar, the same pattern lpn_help_notes already carries
// for the Notes box.
$ec_lang['lpn_help_hotkeys']='ဇယားများနှင့် ဖြတ်လမ်းခလုတ်များ';
// **THE USER GUIDE** (Tom, 2026-10-06: "Maybe items 2 and 3 combined into a simple User Manual or
// whatever the 2026 thing is?"; Ida's design). Names both the Help row and the box's title bar. It
// replaces lpn_help_hotkeys and the Help > Toolbar fly-out (lpn_help_icons, which still heads the
// box's Toolbar section).
$ec_lang['lpn_help_manual']='လမ်းညွှန်';
// The Guide's contents rail, its search, its Boxes section and the "?" in every box's title bar.
$ec_lang['lpn_guide_contents']='မာတိကာ';
$ec_lang['lpn_guide_rail_hide']='မာတိကာကို ဖျောက်ရန်';
$ec_lang['lpn_guide_rail_show']='မာတိကာကို ပြရန်';
$ec_lang['lpn_guide_search']='လမ်းညွှန်တွင် ရှာဖွေရန်';
$ec_lang['lpn_guide_boxes_heading']='ဘောက်စ်များ';
$ec_lang['lpn_guide_boxes_intro']='ဘောက်စ်တစ်ခုစီကို ရွှေ့နိုင်သည်၊ အရွယ်အစားပြောင်းနိုင်သည်၊ မြေပုံ၏ ဘယ်ဘက် သို့မဟုတ် ညာဘက်တွင် ကပ်ထားနိုင်သည်၊ သို့မဟုတ် ပိတ်နိုင်သည်။ ဘောက်စ်၏ ခေါင်းစဉ်ဘားရှိ ? သည် ၎င်း၏ အကူအညီကို ဖွင့်သည်။';
// Tom's own wording, 2026-10-07 (his typo "to not" corrected). Below lpn_guide_boxes_intro.
$ec_lang['lpn_guide_boxes_autohide']='ညွှန်တံ ထွက်သွားသောအခါ ဖိုကပ်စ်မရှိသော ဘောက်စ်သည် အချိန်အနည်းငယ်ကြာမှ ပျောက်သွားသည်။ ဖိုကပ်စ်ရှိသော ဘောက်စ်သည် ၎င်းအပြင်ဘက်ကို နှိပ်သောအခါ၊ Esc နှိပ်သောအခါ၊ သို့မဟုတ် ညွှန်တံ အခြားနေရာတွင်ရှိစဉ် Tab ဖြင့် ထွက်သောအခါ ပျောက်သွားသည်။';
$ec_lang['lpn_guide_box_help']='ဤဘောက်စ်အတွက် အကူအညီ';
// A Boxes entry whose box shares its name with a section of the Guide ("Screenshot"), in the Guide
// only, so its Contents list does not show one word twice. Keep {box} as it is.
$ec_lang['lpn_guide_box_named']='{box} ဘောက်စ်';
// Above the Toolbar rows, shown only while some are dimmed (on a phone, or Calculate while
// Recalculate automatically is on): a grey name otherwise reads as a disabled button.
$ec_lang['lpn_guide_dimmed']='မှိန်နေသော အမည်သည် ကိရိယာဘားတွင် လက်ရှိ ဖျောက်ထားသော ခလုတ်ဖြစ်သည်။';
// One entry in the Guide's Boxes section for each box, shown by the "?" in its title bar. Fire flow,
// Critical assets, and Demand scaling carry theirs in lpn_ff_intro and the keys that follow it.
$ec_lang['lpn_guide_text_popup']='ရွေးထားသော အစိတ်အပိုင်း သို့မဟုတ် အစိတ်အပိုင်းအများအပြား၏ ဂုဏ်သတ္တိများကို ပြသသည်။ ဘောက်စ်သည် ရွေးထားသည့်အရာ၏ ဘေးတွင် သို့မဟုတ် နောက်ဆုံး ရွှေ့ထားသည့်နေရာတွင် ပွင့်သည်။ တည်းဖြတ်ထားသော တန်ဖိုးသည် ကွန်ရက်ကို ချက်ချင်း ပြောင်းလဲစေပြီး အစိတ်အပိုင်း၏ မြေပုံအညွှန်းနှင့် ဇယားများ ဘောင်လည်း ၎င်းနှင့်အတူ အပ်ဒိတ်ဖြစ်သည်။ တွက်ချက်ထားသော ရလဒ်များကို ဖတ်ရန်သာ ဖြစ်သော အတန်းများအဖြစ် ပြပြီး တည်းဖြတ်၍ မရပါ။';
$ec_lang['lpn_guide_text_find_popup']='ဥပမာ 8 in ထက်ငယ်သော ပိုက်လိုင်းတိုင်း သို့မဟုတ် 40 psi အောက်ရှိ ဆက်စပ်နေရာတိုင်းကဲ့သို့ စည်းကမ်းချက်တစ်ခုနှင့် ကိုက်ညီသော အစိတ်အပိုင်းများကို ရှာပေးပြီး ၎င်းအားလုံးရှိ ဂုဏ်သတ္တိတစ်ခုကို တစ်ကြိမ်တည်းဖြင့် ပြောင်းနိုင်သည်။ မဖြေရှင်းမီ မော်ဒယ်ကို စစ်ဆေးရန် (အမြင့် မပါခြင်း၊ ယူနစ်မှားထည့်သော အချင်း)၊ ဖြေရှင်းပြီးနောက် ပြဿနာရှိသော နေရာများကို စာရင်းပြုစုရန် (ဖိအားနိမ့်ခြင်း၊ ရေအလျင်နှုန်း မြင့်ခြင်း)၊ နှင့် အစိတ်အပိုင်းများစွာတွင် ပြင်ဆင်မှုတစ်ခု ပြုလုပ်ရန် သုံးပါ။\n\nမည်သည်ကို ရှာမည်၊ ဂုဏ်သတ္တိ၊ စည်းကမ်းချက်နှင့် တန်ဖိုး စာရင်းများက စည်းကမ်းချက်တစ်ခုကို တည်ဆောက်ပြီး ရှာဖွေချက် ကွက်တွင် စာကြောင်းတစ်ကြောင်းအဖြစ် ရေးသည်။ ထိုစာကြောင်းကို တိုက်ရိုက်လည်း တည်းဖြတ်နိုင်ပြီး စာရင်းများက လိုက်ပြောင်းသည်။ စာရင်းများဖြင့် မဖော်ပြနိုင်သော ရှာဖွေချက် (ဥပမာ “သို့မဟုတ်” ဖြင့် ချိတ်ထားသော စည်းကမ်းချက်နှစ်ခု) သည် ထိန်းချုပ်ကိရိယာများကို အစား အသုံးပြုပါ ခလုတ်ကို မနှိပ်မချင်း စာရင်းများကို ဖျောက်ထားသည်။ ရှာဖွေရန် ရှာဖွေချက် ကွက်တွင် Enter နှိပ်ပါ သို့မဟုတ် ရှာဖွေရန် ခလုတ်ကို နှိပ်ပါ။';
$ec_lang['lpn_guide_text_settings_box']='ဖွင့်ထားသော ပရောဂျက်နှင့် ဤဘရောက်ဇာ၏ ဆက်တင်များကို အပိုင်းများခွဲ၍ ထားရှိသည်။ ဖွင့်ရန် ရေ၊ ဆက်တင်များ ကို ရွေးချယ်ပါ။ ပုံမှန်သို့ ပြန်ယူပါ နှင့် အသစ်ပြန်စရန် ခလုတ်နှစ်ခုက ဆက်တင်များကို ပြန်သတ်မှတ်သည်။ ဘောက်စ်ကို ရှာဖွေနိုင်သည်၊ ဆက်တင်များ ရှာဖွေရန် ကွက်တွင် စကားလုံးတစ်လုံး သို့မဟုတ် ပိုမိုရိုက်ထည့်လျှင် ထိုစကားလုံးအားလုံး ပါသော ဆက်တင်များကိုသာ စာရင်းပြသည်။ ဤဘောက်စ်၏ တည်နေရာနှင့် အရွယ်အစားကို ဤဘရောက်ဇာတွင်သာ သိမ်းထားသည်။';
$ec_lang['lpn_guide_text_library_box']='ပရောဂျက်၏ ပုံစံများ၊ ကွေးမျဉ်းများ၊ ပိုက်အမျိုးအစားများ၊ ချိတ်ဆက်ပစ္စည်းစာရင်းများ၊ ထိန်းချုပ်မှုများနှင့် စည်းမျဉ်းများကို အပိုင်းတစ်ခုစီဖြင့် ထားရှိသည်။ ဖွင့်ရန် ရေ၊ စာရင်းများ ကို ရွေးချယ်ပါ။ အစိတ်အပိုင်းတစ်ခုသည် ပုံစံ၊ ကွေးမျဉ်း၊ ပိုက်အမျိုးအစား သို့မဟုတ် ချိတ်ဆက်ပစ္စည်းစာရင်းကို ထိုအရာ၏ ID ဖြင့် ရည်ညွှန်းပြီး ထိုအရာကို ဤနေရာတွင် ဖန်တီး၊ တည်းဖြတ်၊ ဖျက်သည်။ အားလုံးကို ပရောဂျက်နှင့်အတူ သိမ်းဆည်းပြီး ဤနေရာတွင် ပြုလုပ်သော တည်းဖြတ်မှုကို ပြန်ဖျက်ရန် ဖြင့် ပြန်နိုင်သည်။ ဘောက်စ်၏ တည်နေရာနှင့် အရွယ်အစားကို ဤဘရောက်ဇာတွင်သာ သိမ်းထားသည်။';
$ec_lang['lpn_guide_text_energy_box']='နောက်ဆုံး အချိန်ကာလရှည် ပုံတူလည်ပတ်မှုအတွင်း ရေတင်စက်တစ်ခုစီ၏ စွမ်းအင်သုံးစွဲမှု၊ အမြင့်ဆုံး ပါဝါနှင့် ကုန်ကျစရိတ်ကို ရေတင်စက်တစ်ခုစီ၏ ထိရောက်မှုနှင့် ဆက်တင်များ၊ စွမ်းအင်အောက်တွင် သတ်မှတ်ထားသော စွမ်းအင်စျေးနှုန်းတို့ကို အသုံးပြု၍ အစီရင်ခံသည်။ ဆက်တင်များတွင် စုစုပေါင်း လည်ပတ်ချိန်နှင့် ဖြေရှင်းပြီးသော ကွန်ရက်တစ်ခု လိုအပ်သည်။ ကွန်ရက်ကို မပြောင်းလဲပါ။';
$ec_lang['lpn_guide_text_contour_box']='အမှတ်များကို ဤအရာအလိုက် အရောင်ခြယ်ရန် တွင် ရွေးထားသော အမှတ် ဂုဏ်သတ္တိကို ဆက်တင်များ၊ ပုံရိပ်ပြသမှု၊ အမှတ် အရောင်များ တွင် ရွေးထားသော အရောင်အစီအစဉ်ဖြင့် မြေပုံပေါ်တွင် ဆွဲသော တန်ဖိုးတူမျဉ်း ပုံကို ထိန်းချုပ်သည်- အရောင်ဖြည့်ပုံနှင့် ၎င်း၏ မှုန်မှိုင်းမှု၊ ပိုက်လိုင်းတစ်ခုစီမှ အရောင် ဘယ်လောက်ဝေးဝေး ရောက်သည်၊ တန်ဖိုးတူမျဉ်းများ၏ အကွာအဝေးနှင့် အညွှန်းများ။ အရောင် မထားရန် ကို ရွေးထားလျှင် ဆွဲရန် ဂုဏ်သတ္တိ မရှိသဖြင့် မည်သည့်အရာမျှ မဆွဲပါ။ ပုံပြရန် သည် ပုံကို ဆွဲသည် သို့မဟုတ် ဝှက်သည်၊ အခြားဆက်တင် မပြောင်းပါ၊ အမှတ် အရောင်များ မူလအတိုင်း ရှိနေသည်။ ၎င်းသည် ပြသမှုကိုသာ ပြောင်းပြီး ကွန်ရက်ကို မပြောင်းပါ။';
$ec_lang['lpn_guide_text_scncmp_box']='အခြေအနေ စီမံခန့်ခွဲမှု တွင် အမှန်ခြစ်ထားသော အခြေအနေတိုင်းကို (အမှန်ခြစ်များ ဖယ်ထားခြင်း မရှိလျှင် အားလုံးကို) ပုံဆွဲမှု၏ မိတ္တူမှ ဖြေရှင်းပြီး တစ်ခုချင်းစီအတွက် ကိုယ်ပိုင်တန်ဖိုး အရေအတွက်၊ လိုအင် မြှောက်ကိန်း၊ စုစုပေါင်းလည်ပတ်ချိန်၊ ဟိုက်ဒရောလစ် အချိန်အဆင့်၊ အနိမ့်ဆုံးဖိအားနှင့် အမြင့်ဆုံးရေအလျင်နှုန်းကို ဇယားပြုလုပ်သည်။ ဖွင့်ရန် ရေ၊ အစီရင်ခံစာများ၊ အခြေအနေ နှိုင်းယှဉ်ချက် ကို ရွေးချယ်ပါ။ နှိုင်းယှဉ်မှုသည် ဖွင့်လိုက်သည်နှင့် စတင်ပြီး ဘောက်စ်ဖွင့်ထားသမျှ တည်းဖြတ်မှုတိုင်းပြီးနောက် ပြန်စတင်သည်။\n\nပရောဂျက်ကို မပြောင်းလဲပါ၊ ဖွင့်ထားသော အခြေအနေကို ယခင်အတိုင်း ထားရစ်သည်။';
$ec_lang['lpn_guide_text_rptbox']='နောက်ဆုံး အချိန်ကာလရှည် ပုံတူလည်ပတ်မှုအတွက် EPANET အင်ဂျင်က ရေးသားသော စာသားအစီရင်ခံစာကို သတိပေးချက်များနှင့် ကွန်ရက်အကျဉ်းချုပ်အပါအဝင် ပြသည်။ အချိန်ကာလရှည် ပုံတူလည်ပတ်မှုတိုင်းက ၎င်းကို အစားထိုးသည်၊ အချိန်တစ်ခုတည်းတွင် ဖြေရှင်းခြင်းက အစားမထိုးပါ၊ တည်းဖြတ်မှုက ယခင်အစီရင်ခံစာကို ထားရစ်သည်။';
$ec_lang['lpn_guide_text_status_box']='နောက်ဆုံး အချိန်ကာလရှည် ပုံတူလည်ပတ်မှုအတွင်း ပြောင်းလဲမှုတစ်ခုစီကို အချိန်စဉ်လိုက် စာရင်းပြသည်။ ရေတင်စက်၊ ဗားလ် သို့မဟုတ် ပိုက်လိုင်း ဖွင့်ခြင်း/ပိတ်ခြင်း၊ ရေတိုက် ဖြည့်စ ဖြစ်ခြင်း၊ ဗလာစ ဖြစ်ခြင်း၊ ပြည့်ခြင်း သို့မဟုတ် ကုန်ခြင်း၊ နှင့် အပြည့်အဝ မညီမျှသွားသော အချိန်အဆင့်များ ပါဝင်သည်။ ပြောင်းလဲမှုများကိုသာ စာရင်းပြပြီး အချိန်အဆင့်တိုင်းကို မပြပါ။';
$ec_lang['lpn_guide_text_full_box']='ဇယားများ ပင်န်တွင် ပြသော ယူနစ်များဖြင့် အစီရင်ခံချိန် အဆင့်တိုင်းရှိ အမှတ်တိုင်းနှင့် မျဉ်းတိုင်းကို စာရင်းပြသည်။ အချိန်ကာလရှည် ပုံတူလည်ပတ်မှု မရှိလျှင် အချိန်တစ်ခုတည်းရှိ လက်ရှိ ဖြေရှင်းချက်ကို ပြသည်။ ဒေါင်းလုဒ်၊ ကော်ပီ သို့မဟုတ် ပုံနှိပ်ခြင်းတွင် အချိန်အဆင့်အားလုံး ပါသော်လည်း ဇယားတွင် တစ်ကြိမ်လျှင် တစ်ခုသာ ပြသည်။';
$ec_lang['lpn_guide_text_calib_box']='နယ်ပယ်တွင် တိုင်းတာထားသော တန်ဖိုးများပါသည့် ဖိုင်ကို တူညီသော နေရာနှင့် အချိန်များရှိ တွက်ချက်ထားသော ရလဒ်များနှင့် နှိုင်းယှဉ်သည်၊ ဘောင်တစ်ခုချင်းစီအတွက် ဖိုင်တစ်ခုစီ ဖြစ်သည်။ ဖိုင်ကို လက်ရှိ ဆက်ရှင်အတွက်သာ ထိန်းထားပြီး ပရောဂျက်နှင့်အတူ မသိမ်းပါ။';
$ec_lang['lpn_guide_text_hotkeys_popup']='အသုံးပြုသူလက်စွဲ။ ၎င်း၏ အပိုင်းများမှာ လက်စွဲကို အသုံးပြုခြင်း၊ ကိရိယာဘား၊ မီနူးများ၊ မြေပုံ၊ ဖန်သားပြင်ပုံ၊ ဇယားများ၊ ဘောက်စ်များ၊ ဤတွက်ချက်မှုကိရိယာအကြောင်းနှင့် ဤစာမျက်နှာအပေါ် မှတ်ချက်များ ဖြစ်သည်။ ကိရိယာဘားနှင့် မီနူးများ အပိုင်းတွင် ကိရိယာဘား ခလုတ်တိုင်းနှင့် မီနူးတန်းတိုင်းကို ၎င်း၏ ကီးဘုတ် ဖြတ်လမ်းနှင့်တကွ စာရင်းပြထားသည်။ ဘောက်စ်များ အပိုင်းတွင် ဘောက်စ်တစ်ခုစီအတွက် ထည့်သွင်းချက် ရှိပြီး အခြားအပိုင်းများသည် စာမျက်နှာ၏ လုပ်ဆောင်ချက်ကို ဖော်ပြသည်။ တန်းတစ်ခုကို ရွေးချယ်လျှင် ထိုထိန်းချုပ်မှု ရှိရာကို ပြသည်၊ ၎င်းကို မည်သည့်အခါမျှ မလုပ်ဆောင်ပါ။ ရှာဖွေရန် Ctrl+K နှိပ်ပါ၊ သို့မဟုတ် လက်စွဲတွင် ဖိုကပ်စ်ရှိစဉ် / နှိပ်ပါ။ မေးခွန်းတစ်ခု ဖွင့်ထားစဉ် Ctrl+K က ရှာဖွေမှု မလုပ်ပါ။';
// The Find and replace chapter beyond its opening paragraphs, in the Guide's Boxes section
// (Tom, 2026-10-07). Each _def is HTML: keep the tags. A query inside <code> runs as written in
// English on a page in any language; translate it with the words the Find box shows in your
// language, or leave it in English. Asset IDs (60, 247, 330) and the numbers are measured on Net1
// and Net3 by dev/lpn-spike/user-guide-find-harness.js: never change them in translation.
$ec_lang['lpn_guide_find_query_term']='ရှာဖွေချက် ဘာသာစကား';
$ec_lang['lpn_guide_find_query_def']='<table class="lpn-notes-table"><tbody><tr><td><code>Scope.Property condition value</code></td><td>စည်းကမ်းချက်တစ်ခု။ ပထမအပိုင်းသည် မည်သည်ကို ရှာမည် စာရင်းမှ အားလုံး၊ ဆက်စပ်နေရာ၊ ရေကန်၊ ရေတိုက်၊ ပိုက်လိုင်း၊ ရေတင်စက်၊ ဗားလ်၊ စာသား၊ ဖောက်သည် သို့မဟုတ် ရင်းမြစ် ဖြစ်သည်။ ဒုတိယအပိုင်းသည် ထိုရှာမည့်အရာအတွက် <strong>ဂုဏ်သတ္တိ</strong> စာရင်းရှိ ထည့်သွင်းချက်တစ်ခုခု ဖြစ်သည်။</td></tr><tr><td>စည်းကမ်းချက်များ</td><td>နှင့်ညီသည်၊ ထက်ကြီးသည်၊ ထက်နည်းသည်၊ ပါဝင်သည်၊ အမြင့်ဆုံး n၊ အနိမ့်ဆုံး n နှင့် ဗလာဖြစ်သည်။ ပါဝင်သည် သည် စာသားအတွက်သာ ဖြစ်သည်။ အမြင့်ဆုံး n နှင့် အနိမ့်ဆုံး n တွင် n သည် အရေအတွက်ဖြစ်ပြီး ဥပမာ အမြင့်ဆုံး 5။ <code>Pipe.Velocity n highest</code> ကဲ့သို့ စာလုံး n ကိုယ်တိုင် ရေးလျှင် သို့မဟုတ် <strong>တန်ဖိုး</strong>ကွက် ဗလာဖြစ်လျှင် အစိတ်အပိုင်း 10 ခုကို စာရင်းပြသည်။ ဗလာဖြစ်သည် သည် ထိုဂုဏ်သတ္တိအတွက် တန်ဖိုးမရှိသော အစိတ်အပိုင်းများကို ရှာသည်။ ဆက်စပ်မှုတွင် စည်းကမ်းချက် လေးခုရှိပြီး တန်ဖိုး မလိုပါ။</td></tr><tr><td>တန်ဖိုးများ</td><td>ဂဏန်းကို ယူနစ်မပါဘဲ <strong>ဂုဏ်သတ္တိများ</strong>နှင့် <strong>ဇယားများ</strong> ပင်န်တွင် ပြသော ယူနစ်ဖြင့် ရိုက်ထည့်သည်၊ 40 psi မဟုတ်ဘဲ 40။ ID အပါအဝင် စာသားကို တစ်ထပ် သို့မဟုတ် နှစ်ထပ် ကိုးကားပုဒ်ဖြင့် ဝိုင်းသည်၊ <code>\'60\'</code>။</td></tr><tr><td>“နှင့်”၊ “သို့မဟုတ်” နှင့် ကွင်းစကွင်းပိတ်</td><td>“နှင့်” ကို “သို့မဟုတ်” မတိုင်မီ တွက်ချက်ပြီး ကွင်းစကွင်းပိတ်က စည်းကမ်းချက်များကို အုပ်စုဖွဲ့သည်။ NOT မရနိုင်ပါ။</td></tr><tr><td>စာလုံးပေါင်း</td><td>စကားလုံးများသည် အကြီးအသေး မခွဲပါ။ အင်္ဂလိပ်စကားလုံးများကို ဘာသာစကားတိုင်းတွင် လက်ခံသည်၊ ထို့ကြောင့် ဤလမ်းညွှန်မှ ကူးယူထားသော ရှာဖွေချက်သည် မည်သည့်ဘာသာစကားရှိ စာမျက်နှာတွင်မဆို အလုပ်လုပ်သည်။</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_examples_term']='Net3 ပေါ်ရှိ ဥပမာများ';
$ec_lang['lpn_guide_find_examples_def']='<p>အောက်ပါတို့ကို လိုက်လုပ်ရန် Net3 ဥပမာကို ဖွင့်ပါ။ ဖိအားသည် psi၊ အလျင်သည် ft/s ဖြင့် ဖြစ်သည်။</p><table class="lpn-notes-table"><tbody><tr><td><code>Everything.ID equal to \'60\'</code></td><td>ဆက်စပ်နေရာ 60 နှင့် ပိုက်လိုင်း 60။ ဆက်စပ်နေရာနှင့် ပိုက်လိုင်းတို့တွင် ID တူနိုင်သဖြင့် Everything အောက်ရှိ ID ရှာဖွေမှုသည် အစိတ်အပိုင်း တစ်ခုထက်ပို ပြန်ပေးနိုင်သည်။</td></tr><tr><td><code>Junction.Pressure below 40</code></td><td>ဆက်စပ်နေရာ 10၊ 40၊ 50၊ 20 နှင့် 153၊ ဖိအား အနိမ့်ဆုံးမှ စတင်သည်။ ဆက်စပ်နေရာ 10 သည် -0.6 psi ဖြစ်ပြီး ပြန်လည်စစ်ဆေးရန် လိုအပ်သော အနှုတ်ဖိအား ဖြစ်သည်။</td></tr><tr><td><code>Pipe.Velocity 5 highest</code></td><td>ပိုက်လိုင်း 60၊ 125၊ 329၊ 123 နှင့် 149၊ အလျင် အမြင့်ဆုံးမှ စတင်သည်။ ပိုက်လိုင်း 60 တွင် 9.3 ft/s ဖြစ်သည်။</td></tr><tr><td><code>Junction.Pressure below 20 OR Pipe.Velocity above 5</code></td><td>ဆက်စပ်နေရာ 10၊ 20၊ 40 နှင့် 50၊ ပိုက်လိုင်း 60၊ 125 နှင့် 329: နိမ့်သော ဖိအားများနှင့် မြင့်သော အလျင်များကို စာရင်းတစ်ခုတည်းတွင် ပြသည်။</td></tr><tr><td><code>Junction.Pressure below 40 AND Junction.Elevation above 100</code></td><td>ဆက်စပ်နေရာ 10၊ 20၊ 40 နှင့် 50၊ မြင့်သောမြေပေါ်ရှိ နိမ့်သော ဖိအားများ။ စည်းကမ်းချက် နှစ်ခုစလုံးသည် အစိတ်အပိုင်း အမျိုးအစား တူတစ်ခုတည်းကို သက်ရောက်ရမည်: <code>Junction.Pressure below 40 AND Pipe.Velocity above 3</code> သည် ဘာမျှ မတွေ့ပါ၊ အဘယ်ကြောင့်ဆိုသော် ဆက်စပ်နေရာရော ပိုက်လိုင်းရော ဖြစ်သော အစိတ်အပိုင်း မရှိသောကြောင့် ဖြစ်သည်။</td></tr><tr><td><code>Pipe.Closed equal to \'closed\'</code></td><td>ပိုက်လိုင်း 330၊ Net3 ဖိုင်တွင် ပိတ်ထားသော တစ်ခုတည်းသော ပိုက်လိုင်း။</td></tr><tr><td><code>Junction.Connectivity no open path to a source</code></td><td>ဖိုင်ကို ဖြန့်ချိထားသည့်အတိုင်းဆိုလျှင် ဘာမျှ မရှိပါ။ ပိုက်လိုင်း 247 ကို ပိတ်ထားလျှင် (အစားထိုးခြင်းနှင့် ပြန်ဖျက်ခြင်းကို ကြည့်ပါ) ဆက်စပ်နေရာ 215၊ 217၊ 219 နှင့် 225: ပိုက်လိုင်း 247 ပျက်စီးပါက ရေပေးမှု ပြတ်သွားမည့် ဆက်စပ်နေရာများ။ ပိုက်လိုင်းတစ်ခုချင်းစီအတွက် ထပ်လုပ်ခြင်းသည် အရေးပါမှု ခွဲခြမ်းစိတ်ဖြာမှု ဖြစ်သည်။</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_results_term']='ရလဒ်များ၊ ရွေးချယ်မှုနှင့် ဇယားများ';
$ec_lang['lpn_guide_find_results_def']='<p>ကိုက်ညီသော အစိတ်အပိုင်းများကို <strong>ရှာဖွေရန်</strong> ခလုတ်အောက်တွင် စာရင်းပြသည်။ ထက်ကြီးသည် နှင့် အမြင့်ဆုံး n သည် အမြင့်ဆုံးတန်ဖိုးကို ဦးစွာ၊ ထက်နည်းသည် နှင့် အနိမ့်ဆုံး n သည် အနိမ့်ဆုံးတန်ဖိုးကို ဦးစွာ စာရင်းပြပြီး အခြားစည်းကမ်းချက်များသည် တွေ့ရှိသောတန်ဖိုးအလိုက်၊ ထို့နောက် ID အလိုက် စာရင်းပြသည်။ “နှင့်” သို့မဟုတ် “သို့မဟုတ်” ပါသော ရှာဖွေချက်သည် နေရာများကို ဦးစွာ၊ ထို့နောက် ပိုက်လိုင်းများကို ID အလိုက် စာရင်းပြသည်။ ကိုက်ညီမှုတစ်ခုတည်းကို မြေပုံပေါ်တွင် ချက်ချင်း ပြသည်။ အတန်းတစ်ခုကို ရွေးလျှင် မြေပုံကို ထိုအစိတ်အပိုင်းတွင် အလယ်ဆုံးထားသည်။ ဘာမျှ မရွေးထားလျှင် ထိုအစိတ်အပိုင်းကိုလည်း ရွေးချယ်သည်၊ တစ်ခုခုရွေးထားလျှင် ထိုအစိတ်အပိုင်းကို မီးမောင်းထိုးပြသည်၊ ရွေးချယ်မှုကို မပြောင်းပါ။ အတန်းတစ်ခုကို ရွေးချယ်မှုထဲသို့ ထည့်ရန် သို့မဟုတ် ဖယ်ရန် Shift+click သို့မဟုတ် Ctrl+click လုပ်ပါ။ <strong>ရှာဖွေရန်</strong>က ကိုက်ညီသမျှကို ကိုယ်တိုင် မရွေးပါ။</p><p><strong>လက်ရှိဇယားတွင် စစ်ထုတ်ရန်</strong> ခလုတ်က တူညီသော ရှာဖွေချက်ကို <strong>ဇယားများ</strong> ပင်န်တွင် သုံးသည်။ ရှာဖွေချက် သက်ရောက်သော ဇယားတစ်ခုစီသည် ကိုက်ညီသော အတန်းများကိုသာ ပြပြီး ရှာဖွေချက်နှင့် အတန်းအရေအတွက်ကို ၎င်းတို့အပေါ်တွင် ပြသည်။ ကိုက်ညီသမျှကို မြေပုံပေါ်တွင် ရွေးရန် ထိုအတန်းများကို ရွေးပြီး ညာဘက်ကလစ်မီနူးမှ <strong>မြေပုံပေါ်တွင် ရွေးချယ်ရန်</strong> ကို ရွေးပါ။ ဇယားစစ်ထုတ်မှုကို ပရောဂျက်နှင့်အတူ မသိမ်းဘဲ စာမျက်နှာ ပြန်ဖွင့်သောအခါ ပြီးဆုံးသည်။ တည်းဖြတ်ပြီး မကိုက်ညီတော့သော အတန်းသည် ဇယားတွင် မှိန်ပြီး သတိပေးသင်္ကေတဖြင့် မှတ်ထားကာ <strong>လက်ရှိဇယားတွင် စစ်ထုတ်ရန်</strong> ခလုတ်ကို ထပ်နှိပ်မချင်း ကျန်နေသည်။</p>';
$ec_lang['lpn_guide_find_replace_term']='အစားထိုးခြင်းနှင့် ပြန်ဖျက်ခြင်း';
$ec_lang['lpn_guide_find_replace_def']='<p>ဘောက်စ်၏ <strong>တွေ့ရှိသည့်အရာကို ပြောင်းရန်</strong> အပိုင်းသည် ရှာဖွေချက်က တွေ့ရှိသော အစိတ်အပိုင်းတိုင်းတွင် ဂုဏ်သတ္တိတစ်ခုကို ရေးသည်။ <strong>ပြောင်းမည့် ဂုဏ်သတ္တိ</strong> စာရင်းမှ ဂုဏ်သတ္တိကို ရွေးပါ၊ <strong>တန်ဖိုးအသစ်</strong> ကွက်တွင် ပြသထားသော ယူနစ်ဖြင့် တန်ဖိုးအသစ်ကို ရိုက်ထည့်ပြီး <strong>အစားထိုးရန်</strong> ခလုတ်ကို နှိပ်ပါ။ ထို့နောက် ဘောက်စ်က တန်ဖိုးအသစ် ရှိပြီးသား အစိတ်အပိုင်းများကို မရေတွက်ဘဲ အစိတ်အပိုင်း ဘယ်နှစ်ခု ပြောင်းမည်ကို ဖော်ပြသည်။ ပြောင်းလဲမှုကို အကောင်အထည်ဖော်ရန် <strong>၎င်းတို့ကို ပြောင်းရန်</strong> ခလုတ်ကို နှိပ်ပါ၊ သို့မဟုတ် <strong>ပယ်ဖျက်ရန်</strong> ကို နှိပ်ပါ။ <strong>ပြန်ဖျက်ရန်</strong> တစ်ကြိမ်က အစားထိုးမှုတစ်ခုလုံးကို ပြန်ပြောင်းပေးသည်။</p><p>Net1 ပေါ်ရှိ ဥပမာ - <code>Pipe.Diameter below 10</code> သည် ပိုက်လိုင်း 31၊ 122၊ 113 နှင့် 121 ကို တွေ့ရှိသည်။ <strong>အချင်း</strong>ကို ရွေးပြီး 10 ရိုက်ကာ <strong>အစားထိုးရန်</strong> ကို နှိပ်ပါ၊ ဘောက်စ်တွင် “အစိတ်အပိုင်း 4 ခုကို ပြောင်းမလား။” ပြသည်။ <strong>၎င်းတို့ကို ပြောင်းရန်</strong> ကို နှိပ်လျှင် ပိုက်လိုင်းလေးခုလုံးကို 10 in သို့ သတ်မှတ်သည်။ <strong>ပြန်ဖျက်ရန်</strong> တစ်ကြိမ်က ၎င်းတို့ကို 6 နှင့် 8 in သို့ ပြန်လည်ထားသည်။</p><p>Net3 ပေါ်ရှိ ဥပမာ - <code>Pipe.ID equal to \'247\'</code> သည် ပိုက်လိုင်း 247 ကို တွေ့ရှိသည်။ အထက်ပါ ချိတ်ဆက်မှု ဥပမာအတွက် ပိုက်ကို ပိတ်ရန် <strong>ပြောင်းမည့် ဂုဏ်သတ္တိ</strong> စာရင်းတွင် <strong>ပိတ်</strong> ကို ရွေးပြီး <strong>တန်ဖိုးအသစ်</strong> စာရင်းတွင် <strong>ပိတ်</strong> ကို ထပ်ရွေးကာ <strong>အစားထိုးရန်</strong> ကို နှိပ်ပြီး <strong>၎င်းတို့ကို ပြောင်းရန်</strong> ကို နှိပ်ပါ။ <strong>ပြန်ဖျက်ရန်</strong>က ပြန်ဖွင့်ပေးသည်။</p><p><strong>အစားထိုးရန်</strong>ကို သုံးရာတွင် အစိတ်အပိုင်း အမျိုးအစားတစ်ခုတည်း လိုအပ်သဖြင့် အားလုံး အောက်တွင် <strong>မည်သည်ကို ရှာမည်</strong> စာရင်းမှ အစိတ်အပိုင်းအမျိုးအစားကို အရင်ရွေးပါ။ အခြေခံ မဟုတ်သော အခြေအနေတွင် အစားထိုးမှုကို <strong>ဂုဏ်သတ္တိများ</strong>တွင် တူညီသော တည်းဖြတ်မှုကဲ့သို့ ထိုအခြေအနေတွင် သိမ်းသည်။ Mapbox အမြင့်များ ရနိုင်သည့်နေရာတွင် <strong>အမြင့်</strong> ကို ရိုက်ထည့်သော တန်ဖိုးအစား Mapbox DEM မှ အစားထိုးနိုင်သည်။</p>';
$ec_lang['lpn_guide_find_notes_def']='<ul><li>တန်ဖိုးများကို တိကျမှုအပြည့်ဖြင့် နှိုင်းယှဉ်ပြီး ဒဿမ လေးနေရာဖြင့် စာရင်းပြသည်။ နှင့်ညီသည် သည် တွက်ချက်ထားသော ရလဒ်နှင့် ရှားရှားပါးပါး ကိုက်ညီသည်၊ ထက်ကြီးသည် နှင့် ထက်နည်းသည် ကို သုံးပါ။</li><li>ဖိအား၊ ဖိမြင့်ဆင့်၊ ရေစီးနှုန်း၊ ရေအလျင်နှုန်းနှင့် အခြားရလဒ်များသည် နောက်ဆုံး တွက်ချက်မှု၏ ရလဒ်များဖြစ်သည်။ <strong>အလိုအလျောက် ပြန်တွက်ချက်ရန်</strong> ဆက်တင်ကို ရှင်းထားလျှင် ၎င်းတို့သည် နောက်ဆုံး <strong>တွက်ချက်ရန်</strong>ကို နှိပ်ချိန်က ကွန်ရက်အခြေအနေကို ဖော်ပြသည်။</li><li>စာသားတွင် ထက်ကြီးသည် နှင့် ထက်နည်းသည် သည် အဘိဓာန်အစီအစဉ်ကို သုံးပြီး ဂဏန်းများကို ဂဏန်းအစီအစဉ်ဖြင့် စီသည်၊ Net1 တွင် <code>Junction.ID above \'20\'</code> သည် ဆက်စပ်နေရာ 21၊ 22၊ 23၊ 31 နှင့် 32 ကို တွေ့ရှိသည်။</li><li><strong>အားလုံး</strong> အောက်တွင် ID၊ <strong>ဖော်ပြချက်</strong>၊ <strong>တဂ်</strong>နှင့် <strong>ဆက်စပ်မှု</strong> ကိုသာ ပေးသည်။ ဂုဏ်သတ္တိစာရင်းအပြည့်အစုံကို ကြည့်ရန် <strong>မည်သည်ကို ရှာမည်</strong> စာရင်းမှ အစိတ်အပိုင်း အမျိုးအစားတစ်ခုကို ရွေးပါ။</li><li>စာသားပစ္စည်းတွင် ID မရှိပါ။ <strong>ရှာဖွေရန်</strong> ကို ၎င်း၏ စကားလုံးများဖြင့် သုံးပါ၊ <code>Text.Text contains \'pump\'</code> ကဲ့သို့။</li><li>နေရာတစ်ခုအတွက် <strong>ဆက်စပ်မှု</strong> စည်းကမ်းချက် လေးခုမှာ နေရာတွင် မျဉ်း မရှိ၊ နေရာတွင် ဖွင့်ထားသော မျဉ်း မရှိ၊ ရင်းမြစ်သို့ မျဉ်း လမ်းကြောင်း မရှိ နှင့် ရင်းမြစ်သို့ ဖွင့်ထားသော လမ်းကြောင်း မရှိ ဖြစ်သည်။ ရင်းမြစ် ဆိုသည်မှာ ရေကန် သို့မဟုတ် ရေတိုက် ဖြစ်သည်။</li></ul>';
// The Scenarios chapter, in the entry for the Scenario manager box (Task 785). Written from the code of
// feat/bentley-interop and held by dev/lpn-spike/user-guide-scenarios-harness.js. The box's own help
// (lpn_sm_help, Tom's wording of 2026-10-16) comes first in the entry; nothing here restates or
// contradicts it. Terms follow the Find and replace chapter's pattern.
$ec_lang['lpn_guide_scn_use_term']='အခြေအနေတစ်ခုကို ဘာအတွက် သုံးသနည်း';
$ec_lang['lpn_guide_scn_use_def']='<p>အခြေအနေများသည် တူညီသော ပရောဂျက်တစ်ခုတွင် ဒီဇိုင်းများ၊ မြင်ကွင်းများ သို့မဟုတ် အခြေအနေအမျိုးမျိုးကို သိမ်းထားပေးသည်။ ဥပမာ ပျမ်းမျှနေ့၊ အမြင့်ဆုံးနေ့၊ အထွတ်အထိပ်နာရီ၊ အစီရင်ခံစာတွင် ထည့်သော ပုံတစ်ပုံ၊ ပိုက်ကြီးတစ်ခု ဆောင်ရွက်မှု ရပ်နားခြင်း သို့မဟုတ် အစားထိုး ကြံဆထားသော ပိုက်လိုင်းတို့ဖြစ်သည်။ ကွန်ရက်ကို အခြေခံ အခြေအနေ၌ တစ်ကြိမ်သာ ရေးဆွဲသည်။ အခြားအခြေအနေတိုင်းတွင် ၎င်း၏ ကိုယ်ပိုင်တန်ဖိုးများ၊ ဆိုလိုသည်မှာ ၎င်းဆက်ခံသော အခြေအနေနှင့် ကွာခြားသော တန်ဖိုးများသာ ပါပြီး ကျန်အရာအားလုံးကို ထိုအခြေအနေမှ ဖတ်သည်။ ထို့ကြောင့် အခြေခံ ကို တည်းဖြတ်လျှင် ထိုတန်ဖိုးကို မပြောင်းထားသော အခြေအနေတိုင်းသို့ ရောက်သည်။</p><p>ပရောဂျက်အသစ်သည် အဆင်သင့်ပါ အခြေအနေခြောက်ခုဖြင့် စတင်သည်- 1. ရေစီးနှုန်း စမ်းသပ်မှု - တည်ငြိမ်၊ 2. ရေစီးနှုန်း စမ်းသပ်မှု - အလယ်၊ 3. ရေစီးနှုန်း စမ်းသပ်မှု - အမြင့်ဆုံး၊ 4. ပျမ်းမျှနေ့၊ 5. အမြင့်ဆုံးနေ့၊ 6. အထွတ်အထိပ်နာရီ။ ၎င်းတို့သည် အမည်ပြောင်း၊ တည်းဖြတ်၊ ဖျက်နိုင်သော သာမန်အခြေအနေများဖြစ်သည်။ တစ်ခုစီသည် ကိုယ်ပိုင်တန်ဖိုးတစ်ခုဖြင့် စတင်သည်၊ ၎င်းမှာ လိုအင် မြှောက်ကိန်းဖြစ်ပြီး ရေစီးနှုန်း စမ်းသပ်မှုများနှင့် ပျမ်းမျှနေ့အတွက် ၁၊ အမြင့်ဆုံးနေ့အတွက် ၂၊ အထွတ်အထိပ်နာရီအတွက် ၃ ဖြစ်သည်။ မြှောက်ကိန်းများသည် ပုံစံပြုနေသော စနစ်အတွက် တန်ဖိုးများဖြင့် အစားထိုးရမည့် ယာယီတန်ဖိုးများဖြစ်သည်။ ဖိုင်မှ ဖွင့်ထားသော ပရောဂျက် (ဥပမာတစ်ခုစီအပါအဝင်) သို့မဟုတ် EPANET ဖိုင်မှ တင်သွင်းထားသော ပရောဂျက်တွင် အခြေခံ တစ်ခုတည်းသာ ရှိသည်။</p><p>မီးငြိမ်းသတ်ရေးစီးနှုန်းကို ဆက်စပ်နေရာအားလုံး သို့မဟုတ် ရွေးထားသော ဆက်စပ်နေရာများကို စမ်းသပ်သည့် <strong>မီးငြိမ်းသတ်ရေးစီးနှုန်း ခွဲခြမ်းစိတ်ဖြာချက်</strong> ဖြင့် စစ်ဆေးသည်။ ၎င်းကို လည်ပတ်သည့်အခါ ပုံမှန်အားဖြင့် ဖွင့်ထားသည့် အခြေအနေမှာ အမြင့်ဆုံးနေ့ ဖြစ်သည်။</p>';
$ec_lang['lpn_guide_scn_open_term']='ဖွင့်ထားသော အခြေအနေ';
$ec_lang['lpn_guide_scn_open_def']='<p>မြေပုံအောက်ရှိ အခြေအနေပြ ဘားရှိ <strong>အခြေအနေ</strong> ခလုတ်သည် ဖွင့်ထားသော အခြေအနေ၏ အမည်ကို ပြပြီး ၎င်း၏ ကိုယ်ပိုင်တန်ဖိုးများကို ရေတွက်သည် (ဥပမာ အခြေအနေ: အခြေခံ | <strong>ကိုယ်ပိုင်တန်ဖိုး အရေအတွက်</strong>: 0)။ ၎င်းကို နှိပ်ပါ၊ သို့မဟုတ် <strong>ရေ</strong>၊ <strong>အခြေအနေများ</strong> ကို ရွေးပြီး အခြေအနေများ ပြောင်းရန် သို့မဟုတ် တစ်ခု ထည့်ရန်၊ ကော်ပီကူးရန်၊ အမည်ပြောင်းရန်၊ ဖျက်ရန် လုပ်နိုင်သည်။ စာရင်းရှိ အခြေအနေတိုင်းသည် ကိုယ်ပိုင်တန်ဖိုး အရေအတွက်ကို ကွင်းစဥ်ထဲတွင် ပြပြီး ဖွင့်ထားသည့်အရာတွင် အမှန်ခြစ် ရှိသည်။ <strong>အခြေအနေ စီမံခန့်ခွဲမှု</strong> တန်းသည် အခြေအနေများနှင့် အစားထိုးရွေးချယ်မှုများ၏ သစ်ပင်ကို ဖွင့်သည်၊ သို့မဟုတ် <strong>အခြေခံ မုဒ်</strong>ကို အမှန်ခြစ်ထားစဉ် အခြေအနေများ စာရင်းကိုသာ ဖွင့်သည်။</p><p>ရေးဆွဲမှု၊ အညွှန်းများ၊ <strong>ဂုဏ်သတ္တိများ</strong>၊ <strong>ဇယားများ</strong>နှင့် ရလဒ်များအားလုံး ဖွင့်ထားသော အခြေအနေနှင့် သက်ဆိုင်ပြီး စာမျက်နှာသည် ဖွင့်ထားသော အခြေအနေကိုသာ ဖြေရှင်းသည်။ ၎င်း၏ ကိုယ်ပိုင် ဖော်ပြချက်ရှိ <strong>အခြေအနေ နှိုင်းယှဉ်ချက်</strong>သည် ကျန်များကို မိတ္တူများမှ ဖြေရှင်းသည်။ ဖွင့်ထားသော အခြေအနေကို စီမံကိန်းနှင့်အတူ သိမ်းဆည်းသည်။</p>';
$ec_lang['lpn_guide_scn_marks_term']='ကိုယ်ပိုင်တန်ဖိုးများ ပေါ်လာသည့်နေရာ';
$ec_lang['lpn_guide_scn_marks_def']='<p>မြေပုံပေါ်တွင် ဖွင့်ထားသော အခြေအနေ၌ ကိုယ်ပိုင်တန်ဖိုး ရှိသော အစိတ်အပိုင်းကို ပယင်းရောင် ကွင်းဝိုင်းထားပြီး မိဘ အခြေအနေ သို့မဟုတ် အစားထိုးရွေးချယ်မှုမှ ကိုယ်ပိုင်တန်ဖိုး အမွေရသော အစိတ်အပိုင်းကို မီးခိုးရောင် ဖြတ်ကြောင်းမျဉ်းဖြင့် ကွင်းဝိုင်းသည်။ လိုအင်၊ အချင်း၊ ကြမ်းတမ်းမှု၊ ဒေသဆိုင်ရာ ဆုံးရှုံးမှု ကိန်းသေနှင့် အလျားတို့အတွက် <strong>ဆက်တင်များ</strong>၊ <strong>ပုံရိပ်ပြသမှု</strong>၊ <strong>နေရာ အညွှန်းများ</strong> သို့မဟုတ် <strong>မျဉ်း အညွှန်းများ</strong>က ထိုတန်ဖိုးကို မြေပုံပေါ်တွင် ပြနေစဉ်မှသာ ကွင်းဝိုင်း ပေါ်သည်။ အခြား ဂုဏ်သတ္တိ တစ်ခုခု၏ ကိုယ်ပိုင်တန်ဖိုးတွင် ကွင်းဝိုင်း အမြဲပါသည်။ <strong>ဇယားများ</strong>တွင် ဖွင့်ထားသော အခြေအနေက သတ်မှတ်သော တန်ဖိုးရှိ ဆဲလ်၏ ဘယ်ဘက်တွင် အောက်တွင် ဖော်ပြထားသော အပြည့်အဝ အစက်နှင့် မျှားပါပြီး ၎င်းတို့သည် <strong>ဂုဏ်သတ္တိများ</strong>တွင်ကဲ့သို့ အလုပ်လုပ်သည်။ ၎င်း၏ အကြံပြုချက်သည် ထိုတန်ဖိုးကို ကိုင်ထားသော အစားထိုးရွေးချယ်မှုကို ပြသသည် (ဥပမာ Physical alt.: Larger main)။ ဇယား၏ ဆဲလ်မီနူးရှိ <strong>အခြေအနေများ ပြရန်</strong>သည် အစိတ်အပိုင်းတိုင်းကို အခြေအနေတစ်ခုလျှင် တစ်ကြိမ်စီ စာရင်းပြသည်။</p><p>အခြေအနေတစ်ခုက ကိုယ်ပိုင်တန်ဖိုး ပြောင်းနိုင်သော <strong>ဂုဏ်သတ္တိများ</strong>၏ တန်းတိုင်း၏ ဘယ်ဘက်တွင် အမှတ်အသား ရှိသည်။ အပြည့်အဝ အစက်သည် ဖွင့်ထားသော အခြေအနေက တန်ဖိုးကို ကိုယ်ပိုင်ပြုထားသည်ဟု ဆိုလိုပြီး နှိပ်လျှင် ကိုယ်ပိုင်တန်ဖိုးကို ရှင်းလင်းသည်။ အပြည့်အဝ အစက်ပေါ်ရှိ မျှားသည် ကိုယ်ပိုင်တန်ဖိုးကို အထက်သို့ တွန်းတင်သည်- ၎င်းကို နှိပ်ပြီး တန်ဖိုး သွားမည့်နေရာကို ဖော်ပြသော အတည်ပြုချက်ပြီးနောက် ဤနေရာတွင် ရှင်းလင်းပြီး မိဘ အခြေအနေတွင် ထည့်သည်။ အလွတ်အစက်သည် တန်ဖိုးကို အမွေရထားသည်ဟု ဆိုလိုပြီး နှိပ်လျှင် ပြထားသော တန်ဖိုးကို ကိုယ်ပိုင်တန်ဖိုး ဖြစ်စေသည်။ တြိဂံသည် ဤအခြေအနေအောက်ရှိ အခြေအနေများက တန်ဖိုးကို ကိုယ်ပိုင်ပြုထားသည်ဟု ဆိုလိုပြီး အတည်ပြုပြီးနောက် နှိပ်လျှင် ၎င်းတို့၏ ကိုယ်ပိုင်တန်ဖိုးများကို ရှင်းလင်းသည်။ ကိုယ်ပိုင်ပြုထားသော တန်းအောက်တွင် ရှင်းလင်းခြင်းက ပြန်ထားမည့်အရာကို ပြသည် (ဥပမာ Clear restores 18 in၊ အခြေခံရှိ တန်ဖိုး)။ <strong>ဆက်တင်များ</strong> သေတ္တာတွင် အပြည့်အဝ အစက်နှင့် တြိဂံသာ ရှိသည်၊ အဘယ်ကြောင့်ဆိုသော် ထိုနေရာတွင် တန်ဖိုးရိုက်ထည့်ခြင်းက ကိုယ်ပိုင်တန်ဖိုး ဖြစ်စေသောကြောင့် ဖြစ်သည်။</p><p>ကွင်းဝိုင်းများကို ဝှက်ရန် <strong>ဆက်တင်များ</strong>၊ <strong>စာမျက်နှာ</strong>ရှိ <strong>မြေပုံပေါ်တွင် ကိုယ်ပိုင်တန်ဖိုး အမှတ်အသားများ ပြရန်</strong>ကို အမှန်ခြစ် ဖြုတ်ပါ၊ သို့မဟုတ် <strong>မြေပုံ</strong>၊ <strong>မြေပုံ သန့်ရှင်းစေရန်</strong> ကို ရွေးပါ။ နှစ်ခုစလုံးကို စီမံကိန်းတွင် မဟုတ်ဘဲ ဤဘရောက်ဇာတွင် သိမ်းထားသည်။ <strong>ဇယားများ</strong>သည် မည်သို့ပင်ဖြစ်စေ ကိုယ်ပိုင်တန်ဖိုးများကို အမှတ်အသားပြုသည်။</p>';
$ec_lang['lpn_guide_scn_make_term']='ကိုယ်ပိုင်တန်ဖိုးများ ဖန်တီးခြင်းနှင့် ဖယ်ရှားခြင်း';
$ec_lang['lpn_guide_scn_make_def']='<p>အခြေခံမဟုတ်သော အခြေအနေတစ်ခု ဖွင့်ထားစဉ် အခြေအနေများက ကိုယ်ပိုင်ပြုနိုင်သော တန်ဖိုးတစ်ခုကို တည်းဖြတ်လျှင် မည်သို့ပင် လုပ်စေကာမူ ဖွင့်ထားသော အခြေအနေတွင် ကိုယ်ပိုင်တန်ဖိုးအဖြစ် သိမ်းဆည်းသည်: <strong>ဂုဏ်သတ္တိများ</strong>တွင် ရိုက်ထည့်ခြင်း၊ <strong>ဇယားများ</strong>တွင် ဆဲလ်တည်းဖြတ်ခြင်း၊ <strong>ရှာဖွေရန်နှင့် အစားထိုးရန်</strong>ရှိ <strong>အစားထိုးရန်</strong>၊ အမှတ်ကို ဆွဲရွှေ့ခြင်း သို့မဟုတ် ၎င်း၏ သြဒီနိတ်များ ထည့်ခြင်း၊ <strong>အမျိုးအစား ပြောင်းရန်</strong> (အမျိုးအစားသစ်သည် ကိုယ်ပိုင်တန်ဖိုး ဖြစ်သည်)၊ သို့မဟုတ် <strong>ရွေးထားမှုသို့ ဂုဏ်သတ္တိများ ကူးထည့်ရန်</strong>။ အခြေအနေများက ကိုယ်ပိုင်ပြုနိုင်သော ဆက်တင်တစ်ခုကို <strong>ဆက်တင်များ</strong> သေတ္တာတွင် ရိုက်ထည့်လျှင် ကိုယ်ပိုင်တန်ဖိုးအဖြစ် သိမ်းဆည်းသည်။ အခြေခံကို မပြောင်းပါ။ အခြေခံတွင် တူညီသော တည်းဖြတ်မှုများက ကွန်ရက်ကိုယ်တိုင်ကို ပြောင်းလဲစေပြီး တန်ဖိုးကို ကိုယ်ပိုင်မပြုရသေးသော အခြေအနေတိုင်းသို့ ရောက်သည်။</p><p><strong>ဖျက်ရန်</strong>သည် ကွဲပြားစွာ လုပ်ဆောင်သည်။ အခြေအနေတစ်ခုတွင် <strong>ဖျက်ရန်</strong>က အခြေခံတွင် ရှိသော အစိတ်အပိုင်းကို မဖယ်ရှားပါ။ ဖွင့်ထားသော အခြေအနေတွင် အစိတ်အပိုင်းကို မလှုပ်ရှားသည့်အဖြစ် ပြုလုပ်ပြီး အမှတ်ဖြစ်လျှင် ၎င်း၏ ပိုက်လိုင်းများကိုပါ ပြုလုပ်ကာ မက်ဆေ့ချ်က ထိုသို့ ဖော်ပြသည်။ အစိတ်အပိုင်းသည် ရေးဆွဲမှုတွင်နှင့် အခြားအခြေအနေများတွင် ဆက်ရှိနေသည်။ အခြေအနေတစ်ခု ဖွင့်ထားစဉ် ရေးဆွဲသော အစိတ်အပိုင်းသည် အခြေခံတွင် မလှုပ်ရှားဘဲ ထိုအခြေအနေတွင် လှုပ်ရှားပြီး ထိုအခြေအနေတွင် <strong>ဖျက်ရန်</strong>က ၎င်းကို ဖယ်ရှားသည်။ အခြေခံတွင် အစိတ်အပိုင်းကို ဖျက်လျှင် ၎င်းတို့ကို ရေတွက်ပြသော မေးခွန်းတစ်ခု ပြီးနောက် အခြေအနေတိုင်းရှိ ၎င်း၏ ကိုယ်ပိုင်တန်ဖိုးများကိုပါ ဖျက်သည်။ ရေးဆွဲပုံသည် အစိတ်အပိုင်းနှင့် တူညီသော စည်းမျဉ်းကို လိုက်နာသည်။ ဖောက်သည်များသည် မည်သည့် အခြေအနေနှင့်မျှ မသက်ဆိုင်ဘဲ တိုက်ရိုက် ဖျက်သည်။</p><p><strong>အခြေအနေများ</strong> စာရင်းရှိ <strong>ကိုယ်ပိုင်တန်ဖိုး စီမံခန့်ခွဲမှု</strong> တန်းသည် ဖွင့်ထားသော အခြေအနေ၏ ကိုယ်ပိုင်တန်ဖိုးအားလုံးကို အမျိုးအစားအလိုက် စာရင်းဖွင့်ပြီး တစ်ခုချင်းစီ၏ဘေးတွင် ၎င်းအစားထိုးသော အမွေရ တန်ဖိုးကို ပြသည်။ အခြေအနေက ဖွင့်ခဲ့သော၊ ရွှေ့ခဲ့သော သို့မဟုတ် ပြောင်းလဲခဲ့သော မြေပုံပေါ်ရှိ အချိန်စီးရီး ဂရပ်သည် ကိုယ်ပိုင် တန်းဖြစ်သည်။ တန်းများကို အမှန်ခြစ်ပြီး <strong>ရွေးထားသော ကိုယ်ပိုင်တန်ဖိုးများ ဖယ်ရှားရန်</strong> ကို နှိပ်ပါ၊ တန်းတစ်ခုတွင် <strong>ကိုယ်ပိုင်တန်ဖိုး ဖယ်ရှားရန်</strong> ကို နှိပ်ပါ၊ သို့မဟုတ် <strong>ကိုယ်ပိုင်တန်ဖိုးအားလုံး ဖယ်ရှားရန်</strong> ကို နှိပ်ပါ။ တန်ဖိုးတိုင်း အမွေရ တန်ဖိုးသို့ ပြန်ရောက်ပြီး <strong>ပြန်ဖျက်ရန်</strong>က ပြန်လည်ပြောင်းပေးသည်။ စာရင်းတွင် ID တစ်ခုကို ရွေးလျှင် မြေပုံပေါ်ရှိ အစိတ်အပိုင်းသို့ သွားသည်။ <strong>ဂုဏ်သတ္တိများ</strong>ရှိ အစက်နှင့် <strong>ဇယားများ</strong>၏ ဆဲလ်မီနူးရှိ <strong>ကိုယ်ပိုင်တန်ဖိုး ဖယ်ရှားရန်</strong> တန်းသည် ကိုယ်ပိုင်တန်ဖိုးကို တစ်ကြိမ်လျှင် တစ်ခုစီ ရှင်းလင်းသည်။</p>';
$ec_lang['lpn_guide_scn_scope_term']='အခြေအနေတစ်ခုက ကိုယ်ပိုင်သတ်မှတ်နိုင်သည်များနှင့် မသတ်မှတ်နိုင်သည်များ';
$ec_lang['lpn_guide_scn_scope_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>ဂုဏ်သတ္တိများ</strong></td><td>အောက်တွင် စာရင်းပြထားသည်များမှလွဲ၍ အမှတ် သို့မဟုတ် မျဉ်းတစ်ခု၏ ဂုဏ်သတ္တိတိုင်း၊ ၎င်း၏ အနေအထား၊ လှုပ်ရှားမှု ရှိမရှိနှင့် ၎င်း၏ အမျိုးအစား (<strong>အမျိုးအစား ပြောင်းရန်</strong>) အပါအဝင်။ စာသားတစ်ခုသည် ၎င်း၏ စကားလုံးများ၊ အနေအထား၊ အရွယ်အစား၊ ညှိမှု၊ စာလုံးထူ၊ ထောင့်နှင့် ပြသမှု ရှိမရှိကို ကိုယ်ပိုင်ပြုနိုင်သည်။ ရေးဆွဲပုံတစ်ခုသည် ပြသမှု ရှိမရှိကို ကိုယ်ပိုင်ပြုနိုင်သည်။ စိတ်ကြိုက်ဂုဏ်သတ္တိကို အမြဲ ကိုယ်ပိုင်ပြုနိုင်သည်။ ဂုဏ်သတ္တိများကို <strong>ရုပ်ပိုင်းဆိုင်ရာ</strong>၊ <strong>လိုအင်</strong>၊ <strong>အစိတ်အပိုင်း ဖွင့်ပိတ်မှု</strong>၊ <strong>စတင်ချိန် ဆက်တင်များ</strong>၊ <strong>ပါဝင်ပစ္စည်း</strong>၊ <strong>မီးငြိမ်းသတ်ရေးစီးနှုန်း</strong>၊ <strong>စွမ်းအင် ကုန်ကျစရိတ်</strong>၊ <strong>စိတ်ကြိုက် ဂုဏ်သတ္တိများ</strong>၊ စာသား၊ <strong>တင်ပြမှု</strong>နှင့် <strong>တွက်ချက်မှု</strong> ဟူသော အမျိုးအစားများတွင် ထားရှိသည်။</td></tr><tr><td><strong>ဆက်တင်များ</strong></td><td>အောက်တွင် စာရင်းပြထားသည်များမှလွဲ၍ စီမံကိန်းနှင့်အတူ သိမ်းဆည်းသော ဆက်တင်များ: တွက်ချက်မှု ရွေးချယ်စရာများ (ဥပမာ လိုအင် မြှောက်ကိန်း၊ စုစုပေါင်း လည်ပတ်ချိန်၊ ဟိုက်ဒရောလစ် အချိန်အဆင့်နှင့် ပွတ်တိုက်မှု နည်းလမ်း)၊ ပုံမှန် လိုအင် ပုံစံ၊ အစိတ်အပိုင်းသစ်များအတွက် တန်ဖိုးများနှင့် တင်ပြမှု ဆက်တင်များ (အရွယ်အစားများ၊ အရောင်များ၊ အညွှန်းများ၊ တန်ဖိုးတူမျဉ်းများ၊ မြေပုံမြင်ကွင်းနှင့် မြေပုံပေါ်ရှိ အချိန်စီးရီး ဂရပ်များ)။</td></tr><tr><td><strong>အခြေအနေတိုင်းတွင် တူညီသည်</strong></td><td>အစိတ်အပိုင်း၏ ID၊ <strong>ဖော်ပြချက်</strong>နှင့် <strong>တဂ်</strong>၊ မျဉ်း၏ အဆုံးအမှတ်များနှင့် အကွေ့များ၊ ဖောက်သည်များနှင့် ရေးဆွဲပုံ၏ အမှတ်များ၊ ယူနစ်များနှင့် သြဒီနိတ်စနစ်၊ <strong>စာရင်းများ</strong>၏ အကြောင်းအရာများ (ပုံစံများ၊ မျဉ်းကွေးများ၊ ပိုက်အမျိုးအစားများ၊ ချိတ်ဆက်ပစ္စည်း စာရင်းများ၊ ထိန်းချုပ်မှုများနှင့် စည်းမျဉ်းများ)။ ၎င်းတို့အနက် မည်သည့်အရာကို တည်းဖြတ်သည်ဖြစ်စေ အခြေအနေတိုင်းကို ပြောင်းလဲစေသည်။ အခြေအနေတစ်ခုသည် အစိတ်အပိုင်းတစ်ခုကို မျဉ်းကွေး၊ ပိုက်အမျိုးအစား၊ ချိတ်ဆက်ပစ္စည်း စာရင်း သို့မဟုတ် ပုံစံ အခြားတစ်ခုဆီ ညွှန်နိုင်သော်လည်း ၎င်းတို့ထဲရှိ အကြောင်းအရာကို မပြောင်းနိုင်ပါ။</td></tr></tbody></table>';
$ec_lang['lpn_guide_scn_example_term']='Net1 ပေါ်ရှိ ဥပမာ';
$ec_lang['lpn_guide_scn_example_def']='<p>Net1 ဥပမာကို ဖွင့်ပါ။ အောက်ပါ နှိုင်းယှဉ်ချက်တွင် ဥပမာ၏ ကိုယ်ပိုင် အခြေအနေများဖြစ်သော Max day၊ Peak hour နှင့် ၎င်းတို့၏ အဓိက ပိုက်ပေါက်ကွဲမှု ကလေးများကိုလည်း စာရင်းပြထားသော်လည်း ဤနေရာတွင် မသုံးပါ။ <strong>ရေ</strong>၊ <strong>အခြေအနေများ</strong>၊ <strong>အခြေအနေအသစ်…</strong> ကို ရွေးပြီး Larger main ဟု ရိုက်ကာ <strong>အိုကေ</strong> ကို နှိပ်ပါ။ မြေပုံပေါ်တွင် ပိုက်လိုင်း 10 ကို ရွေးပြီး <strong>ဂုဏ်သတ္တိများ</strong>၏ <strong>အချင်း</strong>တွင် 24 ထည့်ပါ၊ အခြေခံတွင် 18 in. ရှိပြီး အကွက်အောက်တွင် Base scenario: 18 ဟု ပြသည်။ <strong>အခြေအနေများ</strong> စာရင်းတွင် အခြေခံကို ရွေးပြီး <strong>အခြေအနေအသစ်…</strong> ကို ထပ်ရွေးကာ Max day 1.8 ဟု ရိုက်ပြီး <strong>ဆက်တင်များ</strong>၊ <strong>တွက်ချက်မှု</strong>၊ <strong>ဟိုက်ဒရောလစ်</strong>ရှိ <strong>လိုအင် မြှောက်ကိန်း</strong>တွင် 1.8 ထည့်ပါ။ ထို့နောက် <strong>ရေ</strong>၊ <strong>အစီရင်ခံစာများ</strong>၊ <strong>အခြေအနေ နှိုင်းယှဉ်ချက်</strong>ကို ရွေးပါ။</p><table class="lpn-notes-table"><tbody><tr><td></td><td></td><td></td><td colspan="3"><strong>အနိမ့်ဆုံး ဖိအား</strong></td><td colspan="3"><strong>အမြင့်ဆုံးအလျင်</strong></td></tr><tr><td><strong>အခြေအနေ</strong></td><td><strong>ကိုယ်ပိုင်တန်ဖိုး အရေအတွက်</strong></td><td><strong>လိုအင် မြှောက်ကိန်း</strong></td><td><strong>ဆက်စပ်နေရာ</strong></td><td><strong>ဖိအား (psi)</strong></td><td><strong>အချိန် (hr)</strong></td><td><strong>မျဉ်း</strong></td><td><strong>ရေအလျင်နှုန်း (ft/sec)</strong></td><td><strong>အချိန် (hr)</strong></td></tr><tr><td>အခြေခံ</td><td>0</td><td>1</td><td>N32</td><td>108</td><td>14:00</td><td>L11</td><td>2.76</td><td>16:00</td></tr><tr><td>Larger main</td><td>1</td><td>1</td><td>N32</td><td>109</td><td>14:00</td><td>L11</td><td>2.87</td><td>16:00</td></tr><tr><td>Max day 1.8</td><td>1</td><td>1.8</td><td>N32</td><td>15.78</td><td>9:00</td><td>L10</td><td>3.49</td><td>9:00</td></tr></tbody></table><p>စုစုပေါင်း လည်ပတ်ချိန်သည် အားလုံးတွင် 24:00 ဖြစ်သဖြင့် အနိမ့်ဆုံး ဖိအားနှင့် အမြင့်ဆုံး အလျင်တိုင်းသည် ပြထားသော အချိန်တွင် တစ်နေ့တာ၏ ဆုံးခြင်းတန်ဖိုး ဖြစ်သည်။ ပိုကြီးသော ပိုက်သည် အနိမ့်ဆုံး ဖိအားကို 1 psi ခန့် မြှင့်ပေးသည်။ မြှောက်ကိန်း 1.8 သည် ၎င်းကို 9:00 တွင် 15.78 psi သို့ ကျစေပြီး အမြင့်ဆုံး အလျင်သည် ပိုက်လိုင်း 10 သို့ ရွှေ့သည်။ ဤနေရာတွင် ပြုလုပ်သော အခြေအနေတိုင်းတွင် ကိုယ်ပိုင်တန်ဖိုး တစ်ခုစီ ရှိပြီး အခြေခံသည် ၎င်း၏ တန်ဖိုးများကို ဆက်ထားသည်။</p>';
$ec_lang['lpn_guide_scn_notes_term']='သတိပြုရန် အချက်များ';
$ec_lang['lpn_guide_scn_notes_def']='<ul><li>အမွေရ တန်ဖိုးနှင့် တူသော ကိုယ်ပိုင်တန်ဖိုးသည် ကိုယ်ပိုင်တန်ဖိုးပင် ဖြစ်သည်။ ၎င်းကို ရေတွက်ပြီး <strong>ကိုယ်ပိုင်တန်ဖိုး စီမံခန့်ခွဲမှု</strong>က အမှတ်အသားပြုသည် (တူညီ)။</li><li><strong>အခြေခံ မုဒ်</strong>သည် စီမံကိန်းအတွက် မဟုတ်ဘဲ ဤဘရောက်ဇာအတွက် ဆက်တင်ဖြစ်သည်။ ၎င်းက မပြနိုင်သော အခြေအနေများနှင့် အစားထိုးရွေးချယ်မှုများ ပါသော စီမံကိန်းအတွက် ပိတ်ထားသည်။ အစားထိုးရွေးချယ်မှုများနှင့် <strong>အခြေအနေ စီမံခန့်ခွဲမှု</strong>ကို ဤဖော်ပြချက်၏ ထိပ်ရှိ အခြေအနေများနှင့် အစားထိုးရွေးချယ်မှုများ မည်သို့ အလုပ်လုပ်ပုံနှင့် အခြေအနေများကို မည်သို့ စီမံခန့်ခွဲရမည့်ပုံ အောက်တွင် ဖော်ပြထားသည်။</li><li><strong>ပြန်ဖျက်ရန်</strong>သည် အဆင့် 20 ကို သိမ်းထားသည်။ အဆင့်တိုင်းသည် ရေးဆွဲမှုနှင့်အတူ အခြေအနေများနှင့် ဖွင့်ထားသော အခြေအနေကိုပါ ပြန်ထားသဖြင့် အခြေအနေတစ်ခု ထည့်ခြင်း၊ အမည်ပြောင်းခြင်းနှင့် ဖျက်ခြင်းတို့ကို ပြန်ဖျက်နိုင်သည်။</li><li>EPANET ဖိုင် ထုတ်ယူခြင်းသည် ဖွင့်ထားသော အခြေအနေကိုသာ ၎င်းအခြေအနေက ဖတ်သော တန်ဖိုးများနှင့် အမှတ်နေရာများဖြင့် ရေးသည်။ အခြေအနေများကို စီမံကိန်းဖိုင်တွင်သာ မှတ်တမ်းတင်သည်။</li></ul>';
// The Scenario comparison chapter beyond its opening paragraphs (lpn_guide_text_scncmp_box), copied into
// the box's entry by renderGuideBoxes() from <template id="lpn_guide_more_lpn_scncmp_box">. Task 785.
$ec_lang['lpn_guide_cmp_cols_term']='ဇယားတွင် ပါသည်များ';
$ec_lang['lpn_guide_cmp_cols_def']='<table class="lpn-notes-table"><tbody><tr><td>အခြေအနေ</td><td>အခြေအနေ၏ အမည်။ ဖွင့်ထားသော အခြေအနေကို (လက်ရှိ ဖွင့်ထားသည်) ဟု အမှတ်အသားပြုသည်။</td></tr><tr><td><strong>ကိုယ်ပိုင်တန်ဖိုး အရေအတွက်</strong></td><td><strong>အခြေအနေများ</strong> စာရင်းတွင်ကဲ့သို့ ရေတွက်သော အခြေအနေကိုယ်တိုင်၏ ကိုယ်ပိုင်တန်ဖိုးများ။ လိုအင် မြှောက်ကိန်းကဲ့သို့ တွက်ချက်မှု ရွေးချယ်စရာသည် တစ်ခုအဖြစ် ရေတွက်ပြီး အမွေရ တန်ဖိုးနှင့် တူသော ကိုယ်ပိုင်တန်ဖိုးကိုလည်း ရေတွက်သည်။</td></tr><tr><td><strong>လိုအင် မြှောက်ကိန်း</strong>၊ <strong>စုစုပေါင်း လည်ပတ်ချိန်</strong>၊ <strong>ဟိုက်ဒရောလစ် အချိန်အဆင့်</strong></td><td>အခြေအနေကို ဖြေရှင်းခဲ့သော တန်ဖိုးများ၊ ၎င်း၏ကိုယ်ပိုင် သို့မဟုတ် စီမံကိန်း၏ တန်ဖိုးများ။ တည်ငြိမ်အခြေအနေ အခြေအနေတွင် အချိန်အဆင့်အတွက် မျဉ်းတို ပြသည်။</td></tr><tr><td><strong>အနိမ့်ဆုံး ဖိအား</strong>: <strong>ဆက်စပ်နေရာ</strong>၊ <strong>ဖိအား</strong>၊ <strong>အချိန် (hr)</strong></td><td>ဆက်စပ်နေရာတစ်ခုရှိ အနိမ့်ဆုံး ဖိအားကို ကော်လံ သုံးခုဖြင့် ပြသည်: ဆက်စပ်နေရာ၏ ID၊ ဖိအားနှင့် ဖြစ်ပေါ်သည့် အချိန်။ ရေကန်များနှင့် ရေတိုက်များသည် ဖိမြင့်ဆင့် ပုံသေ ရှိသောကြောင့် ချန်လှပ်ထားသည်။</td></tr><tr><td><strong>အမြင့်ဆုံးအလျင်</strong>: မျဉ်း၊ <strong>ရေအလျင်နှုန်း</strong>၊ <strong>အချိန် (hr)</strong></td><td>ပိုက်လိုင်း သို့မဟုတ် ဗားလ်တစ်ခုရှိ အမြင့်ဆုံး အလျင်ကို ကော်လံ သုံးခုဖြင့် ပြသည်: မျဉ်း၏ ID၊ အလျင်နှင့် ဖြစ်ပေါ်သည့် အချိန်။ ရေတင်စက်များကို ချန်လှပ်ထားသည်။</td></tr></tbody></table>';
$ec_lang['lpn_guide_cmp_run_term']='တည်ငြိမ်အခြေအနေနှင့် ကာလရှည် အခြေအနေများ';
$ec_lang['lpn_guide_cmp_run_def']='<p><strong>စုစုပေါင်း လည်ပတ်ချိန်</strong> 0 ထက်ကြီးသော အခြေအနေကို EPANET အင်ဂျင်မှတစ်ဆင့် ကာလတစ်ခုလုံးအတွက် လည်ပတ်သည်။ ၎င်း၏ အနိမ့်ဆုံးဖိအားနှင့် အမြင့်ဆုံးရေအလျင်နှုန်းသည် အချိန်အဆင့်တိုင်းရှိ အစွန်းဆုံးတန်ဖိုးများဖြစ်ပြီး တစ်ခုစီကို ၎င်း၏ အချိန်နှင့်အတူ ပြသည်။ <strong>စုစုပေါင်း လည်ပတ်ချိန်</strong> 0 ဖြစ်သော အခြေအနေကို အချိန်တစ်ခုတည်းတွင် ဖြေရှင်းသည်။ စုစုပေါင်းလည်ပတ်ချိန်သည် အခြေအနေတစ်ခုက ကိုယ်ပိုင်သတ်မှတ်နိုင်သော ရွေးချယ်စရာများထဲမှ တစ်ခုဖြစ်သဖြင့် ဇယားတစ်ခုတွင် အမျိုးအစားနှစ်မျိုးလုံး ပါနိုင်သည်။</p>';
$ec_lang['lpn_guide_cmp_notes_def']='<ul><li>ဖြေရှင်း၍မရသော အခြေအနေတစ်ခုသည် ၎င်း၏ ရလဒ်နှစ်ခုအစား အကြောင်းရင်းကို ပြသည်၊ ဥပမာ ပိုက်လိုင်းတစ်ခုကို လှုပ်ရှားမှုမရှိအောင် လုပ်ပြီးနောက် ဆက်စပ်နေရာတစ်ခုတွင် ရင်းမြစ်သို့ လမ်းကြောင်း မရှိခြင်း။ အခြားအခြေအနေများကို ဆက်ဖြေရှင်းသည်။ ပေါင်းစည်းမှု မရောက်သော အခြေအနေသည် ၎င်း၏ နောက်ဆုံး ရလဒ်များနှင့် မက်ဆေ့ချ်ကို ပြသည်။</li><li>ဇယားအထက်ရှိ <strong>အခြေအနေတိုင်းတွင် တူညီသည်</strong> ဟူသော ပိတ်ဆို့ချက်က ပွတ်တိုက်မှု နည်းလမ်း၊ ယူနစ်များ၊ တိကျမှုနှင့် အများဆုံး ကြိုးစားမှုများကို ဖော်ပြသည်။ အခြေအနေများအကြား ကွဲပြားသော ဆက်တင်ကို ထိုပိတ်ဆို့ချက်မှ ချန်လှပ်ထားသည်။</li><li>အောင်/ကျ ကန့်သတ်ချက် မရှိပါ။ မော်ဒယ်ပြုနေသော စနစ်၏ ဒီဇိုင်း စံနှုန်းများနှင့် နှိုင်းယှဉ်၍ ကိန်းဂဏန်းများကို ဖတ်ပါ။</li><li><strong>အခြေအနေ စီမံခန့်ခွဲမှု</strong> ဖော်ပြချက်ရှိ ဥပမာသည် Net1 ပေါ်တွင် အခြေအနေများကို နှိုင်းယှဉ်သည်။</li></ul>';
// The Libraries chapter, in the entry for the Libraries box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_library_box">. Written from the code and held by
// dev/lpn-spike/user-guide-library-harness.js.
$ec_lang['lpn_guide_lib_kinds_term']='အပိုင်းတစ်ခုစီတွင် ပါသည်များ';
$ec_lang['lpn_guide_lib_kinds_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>ပုံစံများ</strong></td><td>လည်ပတ်မှုတစ်ခု ကြာသမျှ ထပ်ခါထပ်ခါ ပါဝင်သော မြှောက်ကိန်းများ စာရင်း၊ ပုံစံ၏ အချိန်အဆင့်တစ်ခုလျှင် မြှောက်ကိန်းတစ်ခု။ ပုံစံသစ်သည် 1 ဖြစ်သော မြှောက်ကိန်း 24 ခု ဖြစ်သည်။ စာရင်းဇယားကော်လံတစ်ခုကို ကူးထည့်လျှင် <strong>မြှောက်ကိန်းများ</strong> သေတ္တာကို ဖြည့်သည်။ ပုံမှန် လိုအင် ပုံစံကို (ပုံမှန်) ဟု အမှတ်အသားပြုပြီး <strong>ဆက်တင်များ</strong>၊ <strong>တွက်ချက်မှု</strong>၊ <strong>ဟိုက်ဒရောလစ်</strong>တွင် ရွေးသည်။</td></tr><tr><td><strong>မျဉ်းကွေးများ</strong></td><td><strong>ကွေးမျဉ်း အမျိုးအစား</strong>အဖြစ် ရွေးသော အမျိုးအစား လေးခု: <strong>ရေတင်စက် ဖိမြင့်ဆင့်</strong>၊ <strong>ရေတင်စက် ထိရောက်မှု</strong>၊ <strong>ရေတိုက် ပမာဏ</strong>နှင့် <strong>ဗားလ် ဖိမြင့်ဆင့်ဆုံးရှုံးမှု</strong>။ အမှတ်များကို စာရင်းဇယားကော်လံ သို့မဟုတ် EPANET ဖိုင်မှ ကူးထားသော စာကြောင်းများ ကူးထည့်နိုင်သည့် ဇယားကွက်တွင် ထည့်သည်။ အမှတ်တစ်ခု သို့မဟုတ် ဂျူးရိုး စီးနှုန်းမှ စတင်သော အမှတ်သုံးခုပါ ရေတင်စက် ဖိမြင့်ဆင့် မျဉ်းကွေးကို ကိုက်ညီအောင် တွက်ပြီး <strong>ညီမျှခြင်း</strong> စာကြောင်းက ထိုကိုက်ညီမှုကို ပြသည်။ အမှတ်တစ်ခုကို ဒီဇိုင်းအမှတ်အဖြစ် ဖတ်ပြီး ပိတ်ထားစဉ် ဖိမြင့်ဆင့်သည် ၎င်း၏ ဖိမြင့်ဆင့်၏ 1.33334 ဆ၊ အများဆုံး စီးနှုန်းသည် ၎င်း၏ စီးနှုန်း၏ 2 ဆ ဖြစ်သည်၊ EPANET ဖတ်သည့်အတိုင်း။ အခြား ရေတင်စက် ဖိမြင့်ဆင့် မျဉ်းကွေးအားလုံးနှင့် အခြားအမျိုးအစားတိုင်းသည် ၎င်းတို့၏ အမှတ်များကို မျဉ်းဖြောင့်များဖြင့် ဆက်သည်။ ရေတင်စက် သို့မဟုတ် ဗားလ်သည် ၎င်း၏ မျဉ်းကွေးကို <strong>ဂုဏ်သတ္တိများ</strong>တွင် ဖော်ပြပြီး မျဉ်းကွေးစာရင်းရှိ နောက်ဆုံး ရွေးချယ်စရာ <strong>မျဉ်းကွေးများ တည်းဖြတ်ရန်…</strong>က ဤအပိုင်းကို ဖွင့်သည်။</td></tr><tr><td><strong>ပိုက်အမျိုးအစားများ</strong></td><td>ပိုက်လိုင်းအများက ရည်ညွှန်းသော အချင်း၊ ကြမ်းတမ်းမှုနှင့် ဓာတ်ပြုမှု ကိန်းများ၏ အဓိပ္ပာယ်ဖွင့်ဆိုချက်။ ဂုဏ်သတ္တိတစ်ခုကို အဓိပ္ပာယ်ဖွင့်ဆိုချက်တွင် လွတ်ထားပြီး ပိုက်လိုင်းတစ်ခုစီအတွက် ထည့်နိုင်သည်။ <strong>ဂုဏ်သတ္တိများ</strong>တွင် ပိုက်အမျိုးအစားက ဖော်ပြသော တန်ဖိုးများကို ပိတ်ထားပြီး <strong>ပိုက်အမျိုးအစားမှ ဖြုတ်ချရန်</strong>က ၎င်းတို့ကို ပိုက်လိုင်းထဲသို့ ကူးထည့်ကာ ပိုက်လိုင်းက ထိုအမျိုးအစားကို မသုံးတော့စေရန် လုပ်သည်။</td></tr><tr><td><strong>ချိတ်ဆက်ပစ္စည်းများ</strong></td><td>ပိုက်လိုင်း သို့မဟုတ် ပိုက်အမျိုးအစားတစ်ခုအတွက် ဒေသဆိုင်ရာ ဆုံးရှုံးမှု ကိန်းသေ k တစ်ခုအဖြစ် ပေါင်းထည့်သော၊ တစ်ခုစီတွင် အရေအတွက်ပါသည့် ချိတ်ဆက်ပစ္စည်းများ၏ စာရင်းများ။ ပေးထားသော ချိတ်ဆက်ပစ္စည်းများမှာ EPANET 2.2 အသုံးပြုသူ လက်စွဲ၏ ဇယား 3.3 ရှိ တစ်ဆယ့်သုံးခုနှင့် <strong>အခြား ချိတ်ဆက်ပစ္စည်း</strong>ဖြစ်သည်။ တစ်ခုကို ရွေးလျှင် ၎င်း၏ ကိန်းသေကို တန်းထဲသို့ ကူးထည့်ပြီး ပြောင်းလဲနိုင်သည်။</td></tr><tr><td><strong>ထိန်းချုပ်မှုများ</strong></td><td>EPANET စာလုံးပေါင်းအတိုင်း တစ်ခုလျှင် ကြေညာချက်တစ်ခု၊ ဥပမာ <code>LINK id OPEN IF NODE id BELOW value</code>။ တစ်ခုစီအောက်တွင် သေတ္တာက နားလည်ခြင်း ရှိမရှိကို ဖော်ပြသည်။</td></tr><tr><td><strong>စည်းမျဉ်းများ</strong></td><td>EPANET စာလုံးပေါင်းအတိုင်း တစ်ခုလျှင် စာကြောင်းအများ: RULE၊ IF၊ AND၊ OR၊ THEN၊ ELSE နှင့် PRIORITY။ တစ်ခုစီအောက်တွင် သေတ္တာက ဖတ်နိုင်ခြင်း ရှိမရှိကို ဖော်ပြသည်။</td></tr></tbody></table>';
$ec_lang['lpn_guide_lib_refs_term']='အမည်ပြောင်းခြင်း၊ ဖျက်ခြင်းနှင့် ထိုအရာကို ရည်ညွှန်းသည်များ';
$ec_lang['lpn_guide_lib_refs_def']='<p>ID ကို ၎င်း၏ အပိုင်းတွင် ပြောင်းသည်။ ဗလာ ID သို့မဟုတ် တူညီသော အပိုင်းတွင် သုံးပြီးသား ID ကို လက်မခံပါ။ အရာတစ်ခုကို အမည်ပြောင်းလျှင် အခြေခံ တွင်ရော အခြေအနေတိုင်းတွင်ပါ ၎င်းကို ရည်ညွှန်းသည့်အရာအားလုံး လိုက်ပြောင်းသည်။ ပုံစံတစ်ခုအတွက် ရည်ညွှန်းမှုများမှာ ဆက်စပ်နေရာတစ်ခု၏ လိုအင်ပုံစံနှင့် ၎င်း၏ လိုအင်အမျိုးအစားတစ်ခုစီ၏ ပုံစံ၊ ဖောက်သည်တစ်ဦး၏ လိုအင်ပုံစံ၊ ရေကန်တစ်ခု၏ ဖိမြင့်ဆင့်ပုံစံ၊ ရေတင်စက်တစ်ခု၏ အမြန်နှုန်းပုံစံနှင့် မူလ လိုအင်ပုံစံ တို့ဖြစ်သည်။</p><p>သုံးနေဆဲ ပုံစံတစ်ခုကို ဖျက်နိုင်ပြီး ၎င်းကို ရည်ညွှန်းမှုတိုင်းကို ရှင်းလင်းသည်။ ၎င်းသည် မူလ လိုအင်ပုံစံ ဖြစ်ခဲ့လျှင် ပုံစံမရှိသော ဆက်စပ်နေရာများ ယခု အဘယ်ပုံစံကို သုံးသည်ကို အသိပေးချက်တစ်ခုက ဖော်ပြသည်။ သုံးနေဆဲ ကွေးမျဉ်း၊ ပိုက်အမျိုးအစား သို့မဟုတ် ချိတ်ဆက်ပစ္စည်းစာရင်းကို မဖျက်ပါ။ မက်ဆေ့ချ်က ၎င်းကို သုံးသော အစိတ်အပိုင်းများကို အမည်ပေးပြီး တစ်ခုစီကို အခြားကွေးမျဉ်းတစ်ခု ပေးရန် သို့မဟုတ် အမျိုးအစား/စာရင်းမှ ခွဲထုတ်ရန် ဦးစွာ လိုအပ်သည်။</p>';
$ec_lang['lpn_guide_lib_scn_term']='စာရင်းများနှင့် အခြေအနေများ';
$ec_lang['lpn_guide_lib_scn_def']='<p><strong>စာရင်းများ</strong>သည် အခြေအနေတိုင်းတွင် တူညီသည်။ အခြေအနေတစ်ခုသည် အစိတ်အပိုင်းတစ်ခုကို မတူသော ကွေးမျဉ်း၊ ပိုက်အမျိုးအစား၊ ချိတ်ဆက်ပစ္စည်းစာရင်း သို့မဟုတ် ပုံစံဆီ ညွှန်ပေးနိုင်သည်၊ ၎င်းမှာ ထိုအစိတ်အပိုင်း၏ ကိုယ်ပိုင်တန်ဖိုးဖြစ်သော်လည်း အရာတစ်ခု၏ အကြောင်းအရာကို ကိုယ်ပိုင်သတ်မှတ်၍ မရပါ။ ပုံစံ၊ ကွေးမျဉ်း၊ ပိုက်အမျိုးအစား၊ ချိတ်ဆက်ပစ္စည်းစာရင်း၊ ထိန်းချုပ်မှု သို့မဟုတ် စည်းမျဉ်းကို တည်းဖြတ်လျှင် မည်သည့်အခြေအနေ ဖွင့်ထားစေ အခြေအနေတိုင်းအတွက် ပြောင်းသွားသည်။ မူလ လိုအင်ပုံစံသည် အရာတစ်ခု မဟုတ်ဘဲ ဆက်တင်ဖြစ်သဖြင့် အခြေအနေတစ်ခုတွင် ကိုယ်ပိုင်တစ်ခု ရှိနိုင်သည်။</p><p>ဖွင့်ထားသော အခြေအနေတွင် အသက်မဝင်သည့် အစိတ်အပိုင်းကို ရည်ညွှန်းသော ထိန်းချုပ်မှု သို့မဟုတ် စည်းမျဉ်းကို ထိုအခြေအနေ၏ လည်ပတ်မှုတွင် လျစ်လျူရှုပြီး <strong>စာရင်းများ</strong> ဘောက်စ်က ၎င်းကို စာရင်းပြသည်။ ပရောဂျက်တွင် မရှိသော အစိတ်အပိုင်းကို ရည်ညွှန်းသည့်အရာကိုလည်း သတိပေးချက်တစ်ခုနှင့်အတူ လျစ်လျူရှုသည်။</p>';
$ec_lang['lpn_guide_lib_ctl_term']='လည်ပတ်မှုတစ်ခုရှိ ထိန်းချုပ်မှုများနှင့် စည်းမျဉ်းများ';
$ec_lang['lpn_guide_lib_ctl_def']='<p>ထိန်းချုပ်မှုတစ်ခုသည် ကြေညာချက်တစ်ခုဖြစ်သည်၊ ဥပမာ LINK 10 OPEN AT TIME 1။ စည်းမျဉ်းတစ်ခုသည် RULE ဖြင့် စတင်သော လိုင်းများစွာ ဖြစ်သည်။ စာမျက်နှာ၏ ဘာသာစကား မည်သို့ပင်ဖြစ်စေ သော့ချက်စကားလုံးများကို အင်္ဂလိပ်ဘာသာဖြင့် ရိုက်ပြီး ဂဏန်းများကို ပရောဂျက်၏ ယူနစ်များဖြင့် ရိုက်ပါ။ <strong>ထိန်းချုပ်မှုတစ်ခု ထည့်ရန်</strong> သည် ဤကွန်ရက်မှ တည်ဆောက်ထားပြီး တည်းဖြတ်ရန် အဆင်သင့်ဖြစ်သော ကြေညာချက်တစ်ခုကို ထည့်သည်။</p><p>ထိန်းချုပ်မှုများနှင့် စည်းမျဉ်းများသည် ကာလရှည် ပုံတူလည်ပတ်မှုတွင်သာ ရလဒ်ကို ပြောင်းလဲစေသည်၊ ဆိုလိုသည်မှာ <strong>စုစုပေါင်း လည်ပတ်ချိန်</strong> 0 ထက်ကြီးသောအခါ ဖြစ်သည်။ တည်ငြိမ်အခြေအနေ ဖြေရှင်းချက်ကို နှစ်ခုလုံးက မပြောင်းပါ။ နှစ်ခုလုံးကို ပရောဂျက်နှင့်အတူ သိမ်းပြီး EPANET ဖိုင်သို့ ရေးသည်။</p>';
$ec_lang['lpn_guide_lib_import_term']='အခြားပရောဂျက်မှ စာရင်းများ တင်သွင်းခြင်း';
$ec_lang['lpn_guide_lib_import_def']='<p><strong>ဖိုင်</strong>၊ <strong>တင်သွင်းရန်…</strong>၊ <strong>စာရင်းများ…</strong>က အခြား စီမံကိန်းဖိုင်တစ်ခုကို ဖွင့်ပြီး စာရင်းများတစ်ခုလုံးကို ၎င်းမှ ဤစီမံကိန်းသို့ ကူးယူသည်။ ဤနေရာတွင် အမည် ပြီးသား သုံးထားသော ပစ္စည်းကို ကျော်ပြီး စာရင်းပြသဖြင့် ဤနေရာတွင် ရှိပြီးသားအရာ မည်သည့်အရာမျှ မပြောင်းလဲပါ။ ဖိုင်နှင့် စီမံကိန်းတို့က ပမာဏတစ်ခုကို မတူသော ယူနစ်များဖြင့် ဖော်ပြထားလျှင် သတိပေးချက် ပြပြီး ပစ္စည်းများကို ရေးထားသည့်အတိုင်း တင်သွင်းသည်။ ဤစီမံကိန်းတွင် မရှိသော ချိတ်ဆက်ပစ္စည်း စာရင်းကို ရည်ညွှန်းသော <strong>ပိုက်အမျိုးအစားများ</strong>ကို စာရင်းပြသည်။ ၎င်းတို့ကို ဖြေရှင်းရန် တူညီသောဖိုင်မှ ချိတ်ဆက်ပစ္စည်းများ စာရင်းကို တင်သွင်းပါ။</p>';
$ec_lang['lpn_guide_lib_example_def']='<p>Net1 ဥပမာကို ဖွင့်ပြီး <strong>ရေ</strong>၊ <strong>စာရင်းများ</strong> ကို ရွေးချယ်ပါ။ <strong>ပုံစံများ</strong> တွင် ပုံစံ 1၊ Demand Pattern ရှိပြီး 24:00 ကို လွှမ်းခြုံသော 2:00 စီခြားသည့် မြှောက်ကိန်း 12 ခုပါကာ (မူလ) ဟု အမှတ်အသားပြုထားသည်။ <strong>မျဉ်းကွေးများ</strong> တွင် ကွေးမျဉ်း 1၊ Pump 9 အတွက် Pump Curve ရှိပြီး 250 ft တွင် 1500 gpm ဟူသော အမှတ်တစ်ခုပါ <strong>ရေတင်စက် ဖိမြင့်ဆင့်</strong> ကွေးမျဉ်းဖြစ်သည်။ <strong>ထိန်းချုပ်မှုများ</strong> တွင် ကြေညာချက်နှစ်ခုရှိသည်- ပထမတစ်ခုက နေရာ 2 သည် 110 အောက်သို့ ကျလျှင် မျဉ်း 9 ကို ဖွင့်ပြီး ဒုတိယတစ်ခုက နေရာ 2 သည် 140 အထက်သို့ တက်လျှင် ၎င်းကို ပိတ်သည်။ <strong>စည်းမျဉ်းများ</strong> တွင် နာရီအချိန်နှင့် ရေတိုက် 2 ၏ ရေမျက်နှာပြင်ကို စမ်းသော စည်းမျဉ်းနှစ်ခုရှိသည်။</p><p><strong>ရေ</strong>၊ <strong>တွက်ချက်ရန်</strong> ကို ရွေးပြီး ထို့နောက် <strong>ရေ</strong>၊ <strong>အစီရင်ခံစာများ</strong>၊ <strong>အနေအထား ပြောင်းလဲမှုများ</strong> ကို ရွေးချယ်ပါ။ ရေတင်စက် L9 သည် 10:00 တွင် ယခုပိတ်၊ 15:00 တွင် ယခုဖွင့်၊ 21:00 တွင် ယခုပိတ် ဖြစ်ပြီး ရေတိုက် N2 သည် 22:00 တွင် ယခု ဆင်းနေသည်။ <strong>ထိန်းချုပ်မှုများ</strong>တွင် ဒုတိယထိန်းချုပ်မှု၌ 140 ကို 135 သို့ ပြောင်းပြီး <strong>ရေ</strong>၊ <strong>တွက်ချက်ရန်</strong> ကို ထပ်ရွေးပါ။ နောက်ဆုံး ပိတ်ချိန်သည် 20:00 သို့ ရွှေ့ပြီး ရေတိုက် N2 သည် 21:00 တွင် ယခု ဆင်းနေသည်။</p>';
$ec_lang['lpn_guide_lib_notes_def']='<ul><li>ပုံစံတစ်ခုသည် လည်ပတ်မှု ကြာသရွေ့ ထပ်ခါထပ်ခါ ဖြစ်နေသဖြင့် လည်ပတ်မှုတစ်ခုလုံးကို လွှမ်းခြုံရန် မလိုပါ။</li><li>EPANET ဖိုင်တွင် ပိုက်အမျိုးအစား သို့မဟုတ် ချိတ်ဆက်ပစ္စည်းစာရင်းအတွက် နေရာ မရှိပါ။ ဖိုင်သည် ပိုက်တစ်ခုစီ ဖတ်သော ဂဏန်းများကို သယ်ဆောင်ပြီး ထုတ်ယူမှုက မည်သည့်ပိုက်များကို ပြားချထားသည်ကို ဖော်ပြသည်။</li><li><strong>စာရင်းများ</strong> ဘောက်စ်၏ တည်နေရာနှင့် အရွယ်အစားကို ဤဘရောက်ဇာတွင် သိမ်းထားသည်။ အရာများကို ပရောဂျက်နှင့်အတူ သိမ်းသည်။</li></ul>';
// The Properties chapter, in the entry for the Properties box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_popup">. Held by dev/lpn-spike/user-guide-properties-harness.js.
$ec_lang['lpn_guide_prop_open_term']='ဂုဏ်သတ္တိများ ဖွင့်ခြင်း';
$ec_lang['lpn_guide_prop_open_def']='<p><strong>ရွေးချယ်ရန်</strong> မုဒ်တွင် နေရာ၊ မျဉ်း၊ စာသား သို့မဟုတ် ဖောက်သည်တစ်ခုကို နှိပ်လျှင် ၎င်းဘေးတွင် သို့မဟုတ် ဘောက်စ်ကို နောက်ဆုံး ရွှေ့ထားသည့်နေရာတွင် <strong>ဂုဏ်သတ္တိများ</strong> ပွင့်သည်။ အခြားအစိတ်အပိုင်းတစ်ခုကို ရွေးချယ်မှုထဲ ထည့်ရန် Shift ကိုနှိပ်ပြီး နှိပ်ပါ။ အစိတ်အပိုင်းတစ်ခုထက်ပို၍ ရွေးထားလျှင် ဘောက်စ်က ၎င်းတို့အားလုံးတွင် တစ်ပြိုင်နက် သတ်မှတ်နိုင်သည်များကို စာရင်းပြသည် (အောက်ရှိ အစိတ်အပိုင်းများစွာ ရွေးထားခြင်း ကို ကြည့်ပါ)။ ရေးဆွဲပုံတစ်ခုတွင် <strong>ဂုဏ်သတ္တိများ</strong> ဘောက်စ် မရှိပါ၊ အကြောင်းမှာ ၎င်း၏ အမှတ်များကို မြေပုံပေါ်တွင် တည်းဖြတ်သောကြောင့် ဖြစ်သည်။</p><p>နေရာ သို့မဟုတ် မျဉ်းတစ်ခု၏ ညာဖက်ကလစ်မီနူးတွင် <strong>ဂုဏ်သတ္တိများ ကူးယူရန်</strong>၊ <strong>ရွေးထားမှုသို့ ဂုဏ်သတ္တိများ ကူးထည့်ရန်</strong>နှင့် <strong>အချိန်စီးရီး ဂရပ်</strong> ပါသည်။ ထိတွေ့ဖန်သားပြင်တွင် အစိတ်အပိုင်းကို ဖိထားလျှင် တူညီသော မီနူးပေါ်သည်။ <strong>အချိန်စီးရီး ဂရပ်</strong>သည် ကာလရှည် ပုံဖော်တွက်ချက်မှု၏ ရလဒ်များ လိုအပ်သည်။</p>';
$ec_lang['lpn_guide_prop_edit_term']='တန်ဖိုးတစ်ခု တည်းဖြတ်ခြင်း';
$ec_lang['lpn_guide_prop_edit_def']='<p>တန်ဖိုးတစ်ခုသည် ကွက်ကို ထွက်ခြင်း သို့မဟုတ် Enter နှိပ်ခြင်းဖြင့် အတည်ပြုသည့်အခါ အကျိုးသက်ရောက်သည်။ ၎င်းကို အညွှန်းတွင် အမည်ပေးထားသော ယူနစ်ဖြင့် ပြောင်းလဲမှုမရှိဘဲ ဖတ်ပြီး မြေပုံအညွှန်း၊ <strong>ဇယားများ</strong>နှင့် ရလဒ်များ လိုက်ပြောင်းသည်။ တွက်ချက်ထားသော တန်ဖိုးများသည် ရိုက်ထည့်ရန်ကွက် မပါသော ဖတ်ရန်သာ တန်းများဖြစ်သည်။ မျဉ်းတစ်ခုအတွက် ၎င်းတို့သည် ၎င်း၏ ထည့်သွင်းချက်များနောက်တွင် လာပြီး နေရာတစ်ခုအတွက် ၎င်းတို့အကြားတွင် ရှိသည်။ ၎င်းတို့သည် ပြထားသောအချိန်၌ နောက်ဆုံးတွက်ချက်မှု၏ ရလဒ်များဖြစ်ပြီး <strong>အလိုအလျောက် ပြန်တွက်ချက်ရန်</strong> ကို အမှန်ခြစ်ဖယ်ထားလျှင် နောက်ဆုံး <strong>တွက်ချက်ရန်</strong> ၏ ရလဒ်များဖြစ်သည်။</p><p>ပိုက်အမျိုးအစားတစ်ခုကို သုံးသော ပိုက်သည် အမျိုးအစားက ဖော်ပြထားသော တန်ဖိုးများကို ပိတ်ထားသည့်အတိုင်း ပြသည်။ ထိုတန်ဖိုးများကို ပိုက်ထဲသို့ ကူးထည့်၍ ထိုနေရာတွင် တည်းဖြတ်ရန် <strong>ပိုက်အမျိုးအစားမှ ဖြုတ်ချရန်</strong> ကို နှိပ်ပါ။</p>';
$ec_lang['lpn_guide_prop_id_term']='ID';
$ec_lang['lpn_guide_prop_id_def']='<p>ID ကို ခေါင်းစဉ်ဘားတွင် တည်းဖြတ်သည်။ ၎င်းတွင် ကွက်လပ် သို့မဟုတ် ကိုးကားအမှတ်အသား မပါရ၊ နေရာတစ်ခု၏ ID သည် အခြားနေရာတစ်ခုနှင့် မတူရ၊ မျဉ်းတစ်ခု၏ ID သည် အခြားမျဉ်းတစ်ခုနှင့် မတူရ။ နေရာတစ်ခုနှင့် မျဉ်းတစ်ခုတွင် ID တူနိုင်သည်။ ငြင်းပယ်ခံရသော ID က အဟောင်းကို နေရာတွင်ထားပြီး မက်ဆေ့ချ်တစ်ခု ပြသည်။ အစိတ်အပိုင်းတစ်ခုကို အမည်ပြောင်းလျှင် ၎င်း၏ အခြေအနေကိုယ်ပိုင်တန်ဖိုးများ လိုက်ပါသည်။</p>';
$ec_lang['lpn_guide_prop_scn_term']='အခြေအနေတစ်ခုတွင်';
$ec_lang['lpn_guide_prop_scn_def']='<p>အခြေခံ မဟုတ်သော အခြေအနေတစ်ခုတွင် အခြေအနေများက ကိုယ်ပိုင်သတ်မှတ်နိုင်သော တန်ဖိုးကို တည်းဖြတ်လျှင် ၎င်းကို ဖွင့်ထားသော အခြေအနေ၏ ကိုယ်ပိုင်တန်ဖိုးအဖြစ် သိမ်းပြီး တန်း၏ ဘယ်ဘက်တွင် အမှတ်အသား ထားသည်။ <strong>အခြေအနေ စီမံခန့်ခွဲမှု</strong> ထည့်သွင်းချက်က အမှတ်အသားများကို ဖော်ပြပြီး အခြေအနေတိုင်းတွင် တူညီသည်များကို စာရင်းပြသည်- ID၊ <strong>ဖော်ပြချက်</strong>နှင့် <strong>တဂ်</strong>တို့ ဖြစ်သည်။ ဖောက်သည်တစ်ဦးတွင် အခြေအနေတန်ဖိုး မရှိပါ။ အခြေအနေများ ပြောင်းလျှင် <strong>ဂုဏ်သတ္တိများ</strong>ကို တူညီသောအစိတ်အပိုင်းပေါ်တွင် ဖွင့်ထားပြီး ယခုဖွင့်ထားသော အခြေအနေ၏ တန်ဖိုးများကို ပြသည်။</p>';
$ec_lang['lpn_guide_prop_multi_term']='အစိတ်အပိုင်းများစွာ ရွေးထားခြင်း';
$ec_lang['lpn_guide_prop_multi_def']='<p>ခေါင်းစဉ်တွင် ဥပမာ ရွေးထားသည် 2 ဟု ပါသည်။ ဘောက်စ်တွင် ရွေးထားမှုအတွင်းရှိ အစိတ်အပိုင်းအမျိုးအစားတစ်ခုစီအတွက် အပိုင်းတစ်ခုစီရှိပြီး အမျိုးအစား၏ အမည်နှင့် ၎င်း၏ အစိတ်အပိုင်းအရေအတွက်ဖြင့် ခေါင်းစဉ်တပ်ထားသည်၊ ဥပမာ ပိုက်လိုင်းများ (2)၊ အပိုင်းတစ်ခုစီကို ခေါက်သိမ်းနိုင်သည်။ အပိုင်းတစ်ခုသည် <strong>ဇယားများ</strong>တွင် ကော်လံအဖြစ်ရှိပြီး ၎င်းအတွင်းရှိ အစိတ်အပိုင်းတိုင်းတွင် သတ်မှတ်နိုင်သော ဂုဏ်သတ္တိများကို စာရင်းပြသည်။ ရလဒ်များနှင့် ပိုက်အမျိုးအစားက ဖော်ပြထားသော တန်ဖိုးများကို စာရင်းမပြပါ။ တန်းတစ်ခုသည် အစိတ်အပိုင်းများ မျှဝေသော တန်ဖိုးကို ပြသည်၊ ကွဲပြားလျှင် အမျိုးမျိုး ဟု ပြသည်။</p><p>တန်းတစ်ခုထဲသို့ တန်ဖိုးတစ်ခု ရိုက်ထည့်လျှင် ရွေးထားမှုရှိ ထိုအမျိုးအစား၏ အစိတ်အပိုင်းတိုင်းတွင် သတ်မှတ်သည်။ မထိထားသော တန်းသည် မည်သည့်အရာမျှ မရေးပါ။ အသိပေးချက်တစ်ခုက အရေအတွက်ကို ဖော်ပြသည်၊ ဥပမာ အချင်း (in) ကို 2 ခုတွင် သတ်မှတ်ပြီး၊ <strong>ပြန်ဖျက်ရန်</strong> တစ်ကြိမ်က တန်းတစ်ခုလုံးကို ပြန်ပြောင်းပေးသည်။ အခြေခံ မဟုတ်သော အခြေအနေတစ်ခုတွင် တန်ဖိုးများကို ကိုယ်ပိုင်တန်ဖိုးများအဖြစ် သိမ်းသည်။</p>';
$ec_lang['lpn_guide_prop_example_def']='<p>Net1 ဥပမာကို ဖွင့်ပြီး ပိုက်လိုင်း 10 ကို နှိပ်ပါ။ <strong>ဂုဏ်သတ္တိများ</strong>က ထည့်သွင်းချက်များကို စာရင်းပြပြီး ပြသထားသော အချိန်ရှိ ရလဒ်များကို ဆက်ပြသည်: <strong>ရေစီးနှုန်း</strong> 1866.2 gpm၊ <strong>ရေအလျင်နှုန်း</strong> 2.4 ft/sec နှင့် <strong>ဖိမြင့်ဆင့်ဆုံးရှုံးမှု</strong> 19.12 ft H2O။</p><p>ပိုက်လိုင်း 113 ကို နှိပ်ပြီး ပိုက်လိုင်း 31 ကို Shift-နှိပ်ပါ။ ခေါင်းစဉ်တွင် 2 ခု ရွေးထားသည် ဟု ပြပြီး တစ်ခုတည်းသော အပိုင်းမှာ ပိုက်လိုင်းများ (2) ဖြစ်ကာ ပိုက်လိုင်း 31 သည် 6 in. နှင့် ပိုက်လိုင်း 113 သည် 8 in. ဖြစ်သောကြောင့် <strong>အချင်း</strong>တွင် အမျိုးမျိုး ဟု ပြသည်။ <strong>အချင်း</strong>တွင် 10 ထည့်ပါ။ အသိပေးချက်တွင် 2 ခုပေါ်တွင် <strong>အချင်း</strong> (in) ကို သတ်မှတ်ခဲ့သည် ဟု ပြပြီး ပိုက်လိုင်းနှစ်ခုစလုံး 10 in. ဖြစ်ကာ <strong>ပြန်ဖျက်ရန်</strong>တစ်ကြိမ်က ၎င်းတို့ကို 6 နှင့် 8 in. သို့ ပြန်ထားသည်။</p>';
// The Settings chapter, in the entry for the Settings box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_settings_box">. Held by dev/lpn-spike/user-guide-settings-harness.js.
$ec_lang['lpn_guide_set_where_term']='အပိုင်းများနှင့် ဆက်တင်များ သိမ်းထားရာနေရာ';
$ec_lang['lpn_guide_set_where_def']='<p>သေတ္တာ၏ ဘယ်ဘက်ရှိ စာရင်းသည် အပိုင်းတစ်ခု သို့မဟုတ် ခေါင်းစဉ်ခွဲတစ်ခုသို့ ခုန်သွားသည်။ အပိုင်းများမှာ <strong>ပုံရိပ်ပြသမှု</strong> (<strong>နေရာ အညွှန်းများ</strong>၊ <strong>အမှတ် အရောင်များ</strong>၊ <strong>မျဉ်း အညွှန်းများ</strong>၊ <strong>မျဉ်း အရောင်များ</strong>၊ <strong>ဖောက်သည်</strong>နှင့် <strong>အားလုံး</strong>)၊ <strong>မြေပုံ</strong>၊ <strong>စာမျက်နှာ</strong>၊ <strong>အစိတ်အပိုင်းများ</strong> (<strong>ID ရှေ့ဆက်များ</strong>၊ <strong>ဖန်တီးစဉ် တန်ဖိုးများ</strong>နှင့် <strong>စိတ်ကြိုက် ဂုဏ်သတ္တိများ</strong>)၊ <strong>တွက်ချက်မှု</strong> (<strong>ဖြေရှင်းစက်</strong>၊ <strong>ယူနစ်များ</strong>၊ <strong>အချိန်</strong>၊ <strong>ဟိုက်ဒရောလစ်</strong>၊ <strong>စွမ်းအင်</strong>နှင့် <strong>ရေအရည်အသွေး</strong>) နှင့် <strong>ကျေးဇူးတင်လွှာ</strong> ဖြစ်သည်။ ခေါင်းစဉ်ခွဲတိုင်းက ၎င်း၏ ဆက်တင်များသည် <strong>ပရောဂျက်နှင့်အတူ သိမ်းထားသည်</strong> ဟုတ်မဟုတ် သို့မဟုတ် <strong>ဤဘရောက်ဇာတွင် သိမ်းထားသည်</strong> ဟုတ်မဟုတ်ကို ဖော်ပြသည်။ <strong>စာမျက်နှာ</strong> အောက်ရှိ ဆက်တင်များနှင့် <strong>ဖြေရှင်းစက်</strong>ရှိ တန်းတစ်ခုဖြစ်သော <strong>run တိုးတက်မှု ဘောက်စ်ကို ပြရန်</strong> (တန်းပေါ်တွင်ပင် <strong>ဤဘရောက်ဇာတွင် သိမ်းထားသည်</strong> ဟု အမှတ်အသားပြုထားသည်) မှလွဲ၍ အားလုံးကို ပရောဂျက်နှင့်အတူ သိမ်းဆည်းသည်။</p><p><strong>ဇယားများ</strong>ရှိ <strong>ဆက်တင်များ</strong> တဘ်သည် တူညီသော ဆက်တင်များကို <strong>အမျိုးအစား</strong>နှင့် <strong>တန်ဖိုး</strong> ပါသော တန်းများအဖြစ် စာရင်းပြသဖြင့် ဆက်တင်တစ်ခုကို ထိုနေရာတွင်လည်း ရှာဖွေစစ်ဆေးနိုင်သည်။</p>';
$ec_lang['lpn_guide_set_search_term']='ရှာဖွေခြင်း';
$ec_lang['lpn_guide_set_search_def']='<p><strong>ဆက်တင်များ ရှာဖွေရန်</strong> ကွက်တွင် စကားလုံးတစ်လုံး သို့မဟုတ် ပိုမိုရိုက်ထည့်လျှင် အမည်ထဲ သို့မဟုတ် အကြံပြုချက်ထဲတွင် ထိုစကားလုံးအားလုံးကို ဖော်ပြသော ဆက်တင်များကိုသာ စာရင်းပြသည်။ ခေါင်းစဉ်တစ်ခုနှင့် ကိုက်ညီသော စကားလုံးသည် ထိုခေါင်းစဉ်အောက်ရှိ ဆက်တင်တိုင်းကို ပြသည်။ ဥပမာ opacity က <strong>သင်္ကေတ မြင်နိုင်မှု (0 မှ 1)</strong> နှင့် <strong>နောက်ခံပုံ မြင်နိုင်မှု (0 မှ 1)</strong> ကို စာရင်းပြသည်၊ opacity symbol က ပထမတစ်ခုတည်းကို၊ sprinklers က <strong>ဖျန်းစက် ထပ်ကိန်း</strong> ကို စာရင်းပြသည်၊ ၎င်း၏ အကြံပြုချက်တွင် sprinklers ပါပြီး အမည်တွင် မပါပါ။ ရှာဖွေမှုက ဆက်တင်တစ်ခုမျှ မပြောင်းပါ။</p>';
$ec_lang['lpn_guide_set_scn_term']='အခြေအနေတစ်ခုရှိ ဆက်တင်များ';
$ec_lang['lpn_guide_set_scn_def']='<p>အခြေခံ မဟုတ်သော အခြေအနေတစ်ခုတွင် အခြေအနေများက ကိုယ်ပိုင်သတ်မှတ်နိုင်သော ဆက်တင်တစ်ခုအတွက် ရိုက်ထည့်သော တန်ဖိုးကို ကိုယ်ပိုင်တန်ဖိုးအဖြစ် သိမ်းပြီး တန်းကို အစိုင်အခဲအစက်ဖြင့် အမှတ်အသားပြုသည်။ ဖွင့်ထားသော အခြေအနေအောက်ရှိ အခြေအနေများက ကိုယ်ပိုင်သတ်မှတ်ထားသော ဆက်တင်ကို တြိဂံဖြင့် အမှတ်အသားပြုသည်။ <strong>အခြေအနေ စီမံခန့်ခွဲမှု</strong> ထည့်သွင်းချက်က မည်သည့်ဆက်တင်များကို ကိုယ်ပိုင်သတ်မှတ်နိုင်သည်ကို စာရင်းပြသည်။ ယူနစ်များသည် အခြေအနေတိုင်းတွင် တူညီသည်။ ပုံမှန်သို့ ပြန်ယူပါ သည် အခြေခံ ပြင်ပတွင် မှိန်နေပြီး ရှိပြီးသား အစိတ်အပိုင်းတိုင်းသို့ ဤအစိတ်အပိုင်းအသစ် တန်ဖိုးများကို အသုံးချရန် ကို ထိုနေရာတွင် ငြင်းပယ်သည်၊ အကြောင်းမှာ ၎င်းက ပုံဆွဲမှုကိုယ်တိုင်ကို ပြောင်းလဲစေသောကြောင့် ဖြစ်သည်။</p>';
$ec_lang['lpn_guide_set_units_term']='ယူနစ်တစ်ခု ပြောင်းခြင်း';
$ec_lang['lpn_guide_set_units_def']='<p>ပမာဏတစ်ခုစီသည် <strong>ယူနစ်များ</strong> တွင် ကိုယ်ပိုင်ယူနစ် ရှိသည်။ ပရောဂျက်ရှိ တန်ဖိုးများကို ထိုယူနစ်ဖြင့် ထည့်ထားလျှင် ယူနစ်ကို ပြောင်းသောအခါ မေးခွန်းတစ်ခု ဦးစွာ မေးသည်။ <strong>ပြောင်းလဲရန်</strong> က ဂဏန်းများကို ပြောင်းလဲတွက်ချက်၍ ပြန်ရေးပြီး သင်ပေးသော <strong>ဒဿမ</strong> အထိ ဝိုင်းသည် (ကွက်လပ်ဆိုသည်မှာ မဝိုင်းခြင်း)၊ ထို့ကြောင့် ကွန်ရက်သည် ရုပ်ပိုင်းဆိုင်ရာအရ မပြောင်းလဲဘဲ ဆက်ရှိသည်၊ <strong>ပြန်ဖျက်ရန်</strong> တစ်ကြိမ်က ဂဏန်းများနှင့် ယူနစ်ကို ပြန်ထားပေးသည်။ <strong>ထားရှိရန်</strong> က ဂဏန်းတိုင်းကို ရိုက်ထည့်ထားသည့်အတိုင်း ထားပြီး ယူနစ်အသစ်ဖြင့် ဖတ်သည်။ <strong>ပယ်ဖျက်ရန်</strong> က အရာအားလုံးကို ယခင်အတိုင်း ထားသည်။</p><p>Net1 ပေါ်ရှိ ဥပမာ - <strong>ယူနစ်များ</strong> တွင် <strong>အချင်း</strong> အတွက် mm ကို ရွေးပါ။ ကွက်လပ်ဖြင့် ထားလျှင် <strong>ပြောင်းလဲရန်</strong> က တန်ဖိုး 13 ခုကို ပြန်ရေးပြီး ပိုက် 10 သည် 457.2 mm ဟု ဖတ်သည်။ <strong>ထားရှိရန်</strong> က တန်ဖိုး 13 ခုကို မထိဘဲ ပိုက် 10 သည် 18 mm ဟု ဖတ်သည်။</p>';
$ec_lang['lpn_guide_set_assets_term']='အစိတ်အပိုင်းအသစ်များနှင့် ရှိပြီးသားအရာများသို့ တန်ဖိုးများ အသုံးချခြင်း';
$ec_lang['lpn_guide_set_assets_def']='<p><strong>ID ရှေ့ဆက်များ</strong>နှင့် <strong>ဖန်တီးစဉ် တန်ဖိုးများ</strong>သည် ယခုမှစ၍ ရေးဆွဲမည့် အစိတ်အပိုင်းများအတွက် ဖြစ်သည်။ ရေးဆွဲပြီးသား အစိတ်အပိုင်းများကို မပြောင်းပါ။ <strong>ID ရှေ့ဆက်</strong>ဘေးရှိ <strong>အားလုံးအပေါ် အသုံးချရန်</strong> က ထိုအမျိုးအစား၏ ရှိပြီးသား အစိတ်အပိုင်းတိုင်းကို ရှေ့ဆက်ဖြင့် စသော ID တစ်ခု ပေးသည်၊ တစ်ခုစီသည် ၎င်း၏ နံပါတ်ကို ထိန်းထားပြီး နံပါတ်ဖြင့် မဆုံးသော ID ကို မပြောင်းပါ။ ရှိပြီးသား အစိတ်အပိုင်းတိုင်းသို့ ဤအစိတ်အပိုင်းအသစ် တန်ဖိုးများကို အသုံးချရန် က မေးခွန်းတစ်ခုပြီးနောက် ထိုဂုဏ်သတ္တိများကို ရှိပြီးသား အစိတ်အပိုင်းတိုင်းတွင် အစားထိုးသည်၊ သို့သော် အညွှန်းများကို မြေပုံပေါ်တွင် ပြနေသည့် ဂုဏ်သတ္တိများအတွက်သာ ဖြစ်သည်။ <strong>ပြန်ဖျက်ရန်</strong> က ၎င်းကို ပြန်ပြောင်းပေးသည်။</p>';
$ec_lang['lpn_guide_set_reset_term']='ပုံမှန်သို့ ပြန်ယူခြင်းနှင့် အသစ်ပြန်စခြင်း';
$ec_lang['lpn_guide_set_reset_def']='<p>ပုံမှန်သို့ ပြန်ယူပါ က ဦးစွာမေးပြီး ဖွင့်ထားသော ပရောဂျက်၏ <strong>ID ရှေ့ဆက်များ</strong>၊ အစိတ်အပိုင်းအသစ် တန်ဖိုးများ၊ ဖြေရှင်းစက် ဆက်တင်များ၊ မြေပုံ အသွင်အပြင်၊ ရှင်းလင်းချက်ဘောက်စ် တည်နေရာနှင့် မြင်သာသော အညွှန်းများကို မူလတန်ဖိုးများသို့ ပြန်ပို့သည်။ ကွန်ရက်ကို မပြောင်းပါ၊ အခြားပရောဂျက်များ မထိခိုက်ပါ၊ <strong>ပြန်ဖျက်ရန်</strong> တစ်ကြိမ်က ဆက်တင်များကို ပြန်ထည့်ပေးသည်။</p><p><strong>အသစ်ပြန်စရန်</strong> က ဦးစွာမေးပြီး ဤဘရောက်ဇာတွင် သိမ်းထားသော ပရောဂျက်တိုင်း၊ နောက်ခံပုံတိုင်း၊ ဆက်တင်အားလုံးနှင့် ယူနစ်ရွေးချယ်မှုများကို ဖျက်ပြီး ဧည့်သည်အသစ်တစ်ဦး မြင်ရမည့်အတိုင်း စာမျက်နှာကို ပြန်ဖွင့်သည်။ ၎င်းကို ပြန်ဖျက်၍ မရပါ။</p>';
// The Toolbar chapter (Task 785), terms in the Toolbar section above its rows. Held by
// dev/lpn-spike/user-guide-toolbar-harness.js.
$ec_lang['lpn_guide_tb_row_term']='တန်းတစ်ခု ဖတ်ခြင်း';
$ec_lang['lpn_guide_tb_row_def']='<p>တန်းတစ်ခုစီသည် ကိရိယာဘား ခလုတ်တစ်ခုဖြစ်ပြီး အုပ်စုများကြားတွင် မျဉ်းတစ်ကြောင်းနှင့်အတူ ကိရိယာဘားအတိုင်း စီထားသည်။ တန်းတစ်ခုသည် ခလုတ်၏ အိုင်ကွန်၊ အမည်နှင့် အကြံပြုချက်ကို ပြပြီး ၎င်း၏ ကီးများကို ပြသည်။ မီနူးတန်းတစ်ခုက တူညီသည့်အရာကို လုပ်သည့်နေရာတွင် တန်းက စကားလုံး ထို့အပြင် ပြီးနောက် မီနူးလမ်းကြောင်းကိုလည်း ပြသည်။ တန်းတစ်ခုကို နှိပ်လျှင် ကိရိယာဘားပေါ်ရှိ ခလုတ်ကို ညွှန်ပြသည်။ ခလုတ်ကို မည်သည့်အခါမျှ မလုပ်ဆောင်ပါ။ ခလုတ်သည် မျက်နှာပြင်ပေါ်တွင် မရှိလျှင် တန်းက တူညီသည့်အရာကို လုပ်သော မီနူးတန်းကို ဖွင့်သည်။</p>';
$ec_lang['lpn_guide_tb_dim_term']='မှိန်နေသော အမည်များ';
$ec_lang['lpn_guide_tb_dim_def']='<p>မှိန်နေသော အမည်သည် ယခု မျက်နှာပြင်ပေါ်တွင် မရှိသော ခလုတ်နှင့် သက်ဆိုင်သည်။ မျက်နှာပြင်ပေါ်ရှိ ခလုတ်သည် ထိုအချိန်တွင် လုပ်ဆောင်နိုင်သည်ဖြစ်စေ မမှိန်ပါ။ <strong>အလိုအလျောက် ပြန်တွက်ချက်ရန်</strong> ကို အမှန်ခြစ်ထားစဉ် <strong>တွက်ချက်ရန်</strong> သည် မှိန်နေသည်၊ အကြောင်းမှာ ထိုဆက်တင်ကို အမှန်ခြစ်ဖယ်ထားမှသာ ခလုတ်ပေါ်သောကြောင့် ဖြစ်သည်။</p><p>ဖုန်းကို ဒေါင်လိုက်ကိုင်ထားလျှင် လည်ပတ်မှု ထိန်းချုပ်မှုငါးခုသာ ကိရိယာဘားတွင် ကျန်သည်။ အခြားအမည်တိုင်း မှိန်နေပြီး တစ်ခုကို နှိပ်လျှင် တူညီသည့်အရာကို လုပ်သော မီနူးတန်းကို ဖွင့်သည်။ <strong>အောက်ခံ ဘောင်</strong> ခလုတ်တွင် မီနူးတန်း မရှိသဖြင့် ၎င်း၏ တန်းက ထိန်းချုပ်မှုသည် မျက်နှာပြင်ပေါ်တွင် မရှိကြောင်းကိုသာ ပြောနိုင်သည်။</p>';
$ec_lang['lpn_guide_tb_two_term']='ထောင့်တြိဂံပါသော ခလုတ်များ';
$ec_lang['lpn_guide_tb_two_def']='<p><strong>ပုံလုံးပြရန်</strong> နှင့် <strong>ဘောင်ဖြင့် ရွေးချယ်ရန်</strong> တို့တွင် အောက်ညာထောင့်၌ တြိဂံငယ်တစ်ခုရှိသည်။ ကြားတွင် မည်သည့်အရာမျှ မနှိပ်ဘဲ ခလုတ်ကို ဒုတိယအကြိမ် နှိပ်လျှင် ၎င်းပြောင်းသည်- <strong>ပုံလုံးပြရန်</strong> သည် <strong>ဇူးမ် ဘောင်</strong> ဖြစ်လာပြီး <strong>ဘောင်ဖြင့် ရွေးချယ်ရန်</strong> သည် ဘောင်၊ လက်ဆွဲကြိုး (lasso) နှင့် ပိုလီဂွန် ပုံသဏ္ဌာန်များကြား လှည့်သည်။ <strong>ပုံလုံးပြရန်</strong> ၏ ထောင့်ကို နှိပ်လျှင် မြင်ကွင်းကို မကိုက်ညီစေဘဲ <strong>ဇူးမ် ဘောင်</strong>ထဲ ချက်ချင်း ဝင်သည်။</p>';
// The Menus chapter (Task 785), two terms after the ruled keys table. Held by dev/lpn-spike/user-guide-menus-harness.js.
$ec_lang['lpn_guide_mn_list_term']='မီနူးစာရင်းကို ဖတ်ခြင်း';
$ec_lang['lpn_guide_mn_list_def']='<p>စာရင်းကို မီနူးများကိုယ်တိုင်မှ ရေးဆွဲထားသည်- <strong>ဖိုင်</strong>၊ <strong>တည်းဖြတ်ရန်</strong>၊ <strong>မြေပုံ</strong>၊ <strong>ရေ</strong>နှင့် <strong>အကူအညီ</strong> တို့ကို ၎င်းတို့၏ ကိုယ်ပိုင်ခေါင်းစဉ်အောက်တွင် ထားပြီး ပေါ်လာသော မီနူးခွဲ၏ တန်းများကို ၎င်းကိုဖွင့်သော တန်းအောက်တွင် ဝင်ပေးထားကာ အုပ်စုများကြား မျဉ်းတစ်ကြောင်းရှိသည်။ ယခုဝှက်ထားသော တန်းများ၊ မီနူးအတွင်းရှိ ခေါင်းစဉ်များနှင့် ပရောဂျက် သို့မဟုတ် ဘရောက်ဇာမှ အမည်ယူသော တန်းများ (အခြေအနေအမည်များကဲ့သို့) ကို ချန်ထားသည်။ မီနူးခွဲ တစ်ထပ်သာ နက်ပြီး ဘာသာစကား မီနူးအတွက် ထည့်သွင်းချက် မရှိပါ။ ယခုပိတ်ထားသော တန်းကို စာရင်းပြသော်လည်း ပိတ်ထားကြောင်း ပြသော အမှတ်အသား မပါပါ။ တန်းတစ်ခုကို နှိပ်လျှင် ထိုတန်းကို ညွှန်ပြသည့်အနေဖြင့် မီနူးနှင့် မီနူးခွဲကို ဖွင့်သည်။ တန်းကို မည်သည့်အခါမျှ မလုပ်ဆောင်ပါ။</p>';
$ec_lang['lpn_guide_mn_kbd_term']='ကီးဘုတ်မှ မီနူးများ';
$ec_lang['lpn_guide_mn_kbd_def']='<p>Alt+Shift ပြီးနောက် စာလုံးများသည် ကီးဘုတ်အပြင်အဆင်နှင့် ဘာသာစကားအားလုံးတွင် တည်နေရာပုံသေ ကီးများဖြစ်သည်- <strong>ဖိုင်</strong>အတွက် F၊ <strong>တည်းဖြတ်ရန်</strong>အတွက် E၊ <strong>မြေပုံ</strong>အတွက် M၊ <strong>ရေ</strong>အတွက် W၊ <strong>အကူအညီ</strong>အတွက် H နှင့် ဘာသာစကားအတွက် L။ F10 နောက်တွင် မီနူးတစ်ခု၏ စာလုံးတစ်လုံးတည်းက ၎င်းကို ဖွင့်ပြီး မီနူးဘားပေါ်ရှိ Esc က ဖိုကပ်စ်ကို မူလနေရာသို့ ပြန်ပို့သည်။</p><p>ညွှန်တံဖြင့်သာ အသုံးပြုနိုင်သော တန်းများတွင် စာလုံး မရှိပါ၊ မျှားကီးများက ၎င်းတို့ကို ကျော်သွားသည်။ ၎င်းတို့တွင် <strong>အကွေ့မှတ်များ</strong>၊ ဧရိယာရွေးချယ်မှုသုံးခု၊ <strong>ထည့်သွင်းရန်</strong> ကိရိယာများ၊ <strong>ဇူးမ် ဘောင်</strong>နှင့် <strong>ဖန်သားပြင်ပုံ</strong> တို့ပါဝင်သည်။</p>';
// The Map chapter (Task 785): terms after the ruled keys table. Held by dev/lpn-spike/user-guide-map-harness.js.
$ec_lang['lpn_guide_map_undo_term']='ပြန်ဖျက်ရန်နှင့် ပြန်လုပ်ရန်';
$ec_lang['lpn_guide_map_undo_def']='<p>Ctrl+Z က နောက်ဆုံးပြောင်းလဲမှုကို ပြန်ဖျက်ပြီး Ctrl+Y သို့မဟုတ် Ctrl+Shift+Z က ပြန်လုပ်သည်။ <strong>ဇယားများ</strong>၏ ကွက်တစ်ခုတွင် ကွက်ကို ရွေးထားရုံမျှဖြစ်စဉ် ကီးများသည် ပရောဂျက်နှင့် သက်ဆိုင်ပြီး ရိုက်စပြုပြီးနောက် ကွက်၏ စာသားနှင့် သက်ဆိုင်သည်။ စာမျက်နှာသည် နောက်ဆုံးအဆင့် 20 ကို မှတ်ဉာဏ်ထဲတွင်သာ ထိန်းထားပြီး ပရောဂျက်ပြောင်းလျှင် ၎င်းတို့ကို ရှင်းလင်းသည်။ အဆင့်တစ်ခုသည် ပုံဆွဲမှုနှင့်အတူ အခြေအနေများ၊ ဖွင့်ထားသော အခြေအနေနှင့် ယူနစ်များကို ပြန်ယူသည်။</p>';
$ec_lang['lpn_guide_map_del_def']='<p>Delete သို့မဟုတ် Backspace က ရွေးထားမှုကို ဖျက်သည်၊ ကွက်တစ်ခုတွင် ရိုက်နေစဉ်မှလွဲ၍ ထိုအချိန်တွင် ကီးသည် ကွက်၏ စာသားကို တည်းဖြတ်သည်။ ဘာမှ မရွေးထားလျှင် Delete က ဘာမှ မရွေးထားကြောင်း မက်ဆေ့ချ်တစ်ခု ပြပြီး Backspace က ဘာမှ မလုပ်ပါ။ <strong>ပြန်ဖျက်ရန်</strong> တစ်ကြိမ်က အစိတ်အပိုင်းများစွာ ဖျက်ခြင်းကို ပြန်ပြောင်းပေးသည်။ အခြေခံ မဟုတ်သော အခြေအနေတစ်ခုတွင် Delete က အခြေခံ တွင်ရှိသော အစိတ်အပိုင်းကို မဖယ်ရှားပါ၊ ၎င်းလုပ်သည်ကို <strong>အခြေအနေ စီမံခန့်ခွဲမှု</strong> ထည့်သွင်းချက်က ဖော်ပြသည်။</p>';
$ec_lang['lpn_guide_map_esc_term']='Esc';
$ec_lang['lpn_guide_map_esc_def']='<p>မီနူး၊ ဆွဲချမီနူး သို့မဟုတ် ဘောက်စ်တစ်ခုကို ပိတ်သော Esc က အခြားဘာမှ မလုပ်ပါ။ <strong>ဂုဏ်သတ္တိများ</strong>၊ <strong>ဆက်တင်များ</strong>နှင့် <strong>စာရင်းများ</strong> ဘောက်စ်များကို ဖိုကပ်စ်သည် ဘောက်စ်ထဲတွင်ရှိပြီး ညွှန်တံသည် ၎င်းပေါ်တွင်ရှိမှသာ ပိတ်သည်။ ထိုအရာများ မဖွင့်ထားလျှင် Esc က လက်ရှိကိရိယာကို <strong>ရွေးချယ်ရန်</strong> သို့ ပြန်ပို့ပြီး <strong>ရွေးချယ်ရန်</strong> တွင် ရွေးထားမှုကို ရှင်းသည်။ ရေးဆွဲလက်စ ပိုက်တစ်ခုကို စွန့်ပစ်ရန် Esc တစ်ကြိမ်နှင့် <strong>ရွေးချယ်ရန်</strong> သို့ ပြန်ရန် ဒုတိယတစ်ကြိမ် လိုသည်။ ကွက်တစ်ခုတွင် Esc သည် ကွက်နှင့် သက်ဆိုင်သည်။</p>';
$ec_lang['lpn_guide_map_letters_term']='စာလုံးများ၊ ဂဏန်းများနှင့် ဇူးမ်ကီးများ';
$ec_lang['lpn_guide_map_letters_def']='<p>W က <strong>ဇူးမ် ဘောင်</strong>ကို စတင်သည်၊ A က ဧရိယာတစ်ခု ရွေးခြင်းကို စတင်သည် (A ကို ထပ်နှိပ်လျှင် ဘောင်၊ လက်ဆွဲကြိုး (lasso) နှင့် ပိုလီဂွန်တို့ကြား လှည့်သည်) နှင့် F က ရေးဆွဲပုံတစ်ခု ရေးဆွဲသည်။ အပေါင်းကီး သို့မဟုတ် ညီမျှခြင်းကီးက ချဲ့ပြီး အနှုတ်ကီးက ချုံ့သည်၊ ဘီးတစ်ဆင့်စီ ဖြစ်သည်။ ဤကီးများနှင့် ဂဏန်း 0 မှ 9 တို့သည် အခြားကီးတစ်ခုက ၎င်းတို့ကို ဖြတ်လမ်းဖြစ်စေလျှင် (ဥပမာ Ctrl+C) မြေပုံပေါ်တွင် ဘာမှ မလုပ်ပါ၊ ကွက်တစ်ခုတွင် ရိုက်နေစဉ်လည်း ဘာမှမလုပ်ပါ၊ ဖွင့်ထားသော မီနူး၏ စာလုံးများကို ၎င်း၏ တန်းများအတွက် ချန်ထားသည်။ ရွေးထားသော <strong>ဇယားများ</strong>၏ ကွက်တစ်ခုတွင် ရိုက်သော ဂဏန်းသည် ကိရိယာတစ်ခု ရွေးမည့်အစား ကွက်ကို ထပ်ရေးသည်။</p>';
// The Tables chapter (Task 785): terms after the two ruled key tables. Held by dev/lpn-spike/user-guide-tables-harness.js.
$ec_lang['lpn_guide_tbl_tabs_term']='တဘ်များ';
$ec_lang['lpn_guide_tbl_tabs_def']='<p>ဘောင်ကို ဖွင့်ရန် <strong>အောက်ခံ ဘောင်</strong> ခလုတ်ကို နှိပ်ပါ သို့မဟုတ် <strong>ရေ</strong>၊ <strong>ဇယားများ</strong> ကို ရွေးချယ်ပါ။ ၎င်း၏ တဘ်များကို ဘယ်မှညာသို့ ဆိုရလျှင် <strong>ဆက်စပ်နေရာများ</strong>၊ <strong>ရေကန်များ</strong>၊ <strong>ရေတိုက်များ</strong>၊ <strong>ပိုက်လိုင်းများ</strong>၊ <strong>ရေတင်စက်များ</strong>၊ <strong>ဗားလ်များ</strong>၊ စာသား၊ <strong>ဖောက်သည်များ</strong>၊ <strong>ရေးဆွဲပုံများ</strong>၊ <strong>ဆက်တင်များ</strong>၊ <strong>အခြေအနေများ</strong>၊ <strong>အချိန်စီးရီး</strong>၊ <strong>ပရိုဖိုင်း</strong>၊ <strong>ကြိမ်နှုန်း</strong>နှင့် <strong>ရေစီးနှုန်း ချိန်ခွင်လျှာ</strong> တို့ဖြစ်သည်။ <strong>အခြေခံ မုဒ်</strong>ကို အမှန်ခြစ်ဖယ်ထားသောအခါ <strong>အခြေအနေများ</strong> တဘ် ပေါ်သည်။ ကော်လံအကျယ်၊ အစီအစဉ်နှင့် မြင်သာမှုကို ပရောဂျက်တွင်မဟုတ်ဘဲ ဤဘရောက်ဇာတွင် သိမ်းထားသည်။</p>';
$ec_lang['lpn_guide_tbl_cell_term']='ကွက်တစ်ခု ရွေးခြင်း၊ ထည့်ခြင်းနှင့် တည်းဖြတ်ခြင်း';
$ec_lang['lpn_guide_tbl_cell_def']='<p>ကွက်တစ်ခုသည် အခြေအနေသုံးမျိုးထဲမှ တစ်မျိုးတွင် ရှိသည်။ ၎င်းကို ရွေးထားရုံမျှဖြစ်စဉ် မျှားကီးများက ကွက်မှ ကွက်သို့ ရွှေ့ပြီး Ctrl+Z သည် ပရောဂျက်၏ <strong>ပြန်ဖျက်ရန်</strong> ဖြစ်သည်။ ရွေးထားသောကွက်ပေါ်တွင် စာလုံးတစ်လုံး ရိုက်လျှင် ထည့်သွင်းမှု စသည်- ရိုက်ထားသော စာသားက တန်ဖိုးကို အစားထိုးပြီး မျှားကီးတစ်ခုက ၎င်းကို အတည်ပြုကာ နောက်ကွက်သို့ ရွှေ့သည်။ F2 သို့မဟုတ် နှစ်ချက်နှိပ်ခြင်းက ကွက်ကို တည်းဖြတ်ရန် ဖွင့်သည်- ကာရက်သည် တန်ဖိုးထဲတွင်ရှိပြီး မျှားကီးများက ကာရက်ကို ရွှေ့သည်။ ထည့်သွင်းမှုတွင်နှင့် တည်းဖြတ်မှုတွင် Ctrl+Z က ရိုက်ထားသည်ကို ပြန်ဖျက်သည်။ Esc က ထည့်သွင်းမှု သို့မဟုတ် တည်းဖြတ်မှုကို ပယ်ဖျက်ပြီး ကွက်ကို ရွေးထားဆဲ ထားသည်။</p>';
$ec_lang['lpn_guide_tbl_fill_term']='ဖြည့်ခြင်း၊ စစ်ထုတ်မှုများနှင့် အခြေအနေများ';
$ec_lang['lpn_guide_tbl_fill_def']='<p>Ctrl+D က ရွေးထားသော အပိုင်းအခြားကို ၎င်း၏ ထိပ်တန်းမှ အောက်သို့ ဖြည့်ပြီး Ctrl+Enter က လက်ရှိကွက်၏ တန်ဖိုးဖြင့် ဖြည့်သည်။ နှစ်ခုလုံးသည် <strong>ID</strong> ကော်လံနှင့် ဖတ်ရန်သာ ကွက်များကို မထိပါ၊ အသိပေးချက်တစ်ခုက ကွက်မည်မျှ ဖြည့်ခဲ့ပြီး မည်မျှ မပြောင်းခဲ့ကြောင်း ဖော်ပြသည်။ Ctrl+Shift+L က မြေပုံပေါ်တွင် ရွေးထားသော အစိတ်အပိုင်းများကိုသာ ပြသည်။ စစ်ထုတ်မှုတစ်ခု ဖွင့်ထားစဉ် Ctrl+A နှင့် Ctrl+D တို့သည် ပြထားသော တန်းများပေါ်တွင်သာ လုပ်ဆောင်ပြီး မကိုက်တော့အောင် တည်းဖြတ်ထားသော တန်းသည် စစ်ထုတ်မှုကို ထပ်အသုံးမချမချင်း ကျန်နေသည်။</p><p>အခြေခံ မဟုတ်သော အခြေအနေတစ်ခုတွင် ကွက်တည်းဖြတ်ခြင်း၊ Ctrl+D၊ Ctrl+Enter နှင့် ကူးထည့်ခြင်းတို့ကို ဖွင့်ထားသော အခြေအနေ၏ ကိုယ်ပိုင်တန်ဖိုးများအဖြစ် သိမ်းသည်။</p>';
// The Boxes chapter (Task 785): terms after Tom's two paragraphs. Held by dev/lpn-spike/user-guide-boxes-harness.js.
$ec_lang['lpn_guide_bx_dock_term']='ချထားခြင်းနှင့် တဘ်များ';
$ec_lang['lpn_guide_bx_dock_def']='<p>သေတ္တာ၏ ခေါင်းစဉ်ဘား ထောင့်တွင် <strong>မြေပုံ၏ ဘယ်ဘက်တွင် ချထားရန်</strong>၊ <strong>မြေပုံ၏ ညာဘက်တွင် ချထားရန်</strong>နှင့် <strong>မျောထားရန်</strong> ပါပြီး သေတ္တာကို ဒေါ့ခ်ချပြီးနောက် <strong>အလိုအလျောက် ဖျောက်ရန်</strong>လည်း ပါသည်။ ဒေါ့ခ်ချထားသော သေတ္တာသည် မြေပုံဘေးရှိ ကော်လံတစ်ခုဖြစ်သည်။ <strong>အလိုအလျောက် ဖျောက်ရန်</strong>ဖြင့် ၎င်းသည် မြေပုံအစွန်းရှိ ပါးလွှာသော အစင်းပေါ်ရှိ တဘ်တစ်ခု ဖြစ်သည်။ တဘ်သည် မောက်စ် သို့မဟုတ် ဘောပင်ဖြင့် 150 ms ကြာပြီးနောက် သို့မဟုတ် ကလစ် သို့မဟုတ် တို့ထိခြင်းဖြင့် သေတ္တာကို ဖွင့်ပေးသည်။ ညွှန်ပြမှုက ထွက်သွားပြီး ဖိုကပ်စ်သည် ၎င်းအတွင်း မရှိတော့သောအခါ၊ ၎င်းအပြင်ဘက်တွင် တစ်နေရာရာကို နှိပ်သောအခါ သို့မဟုတ် Esc နှိပ်သောအခါ သေတ္တာသည် ၎င်း၏ တဘ်သို့ ပြန်ကျုံ့သည်။ ကျုံ့ထားသော သေတ္တာသည် ဆက်ဖွင့်ထားဆဲ ဖြစ်သည်။ ၎င်းကို ဖွင့်သော မီနူးတန်း သို့မဟုတ် ကိရိယာဘား ခလုတ်က ၎င်း၏ တဘ်မှ ချဲ့ပေးသည်။</p><p>ဒေါ့ခ်ချထားသော သေတ္တာကို ခေါင်းစဉ်ဘားမှ ဆွဲလျှင် ၎င်းကို မျောစေပြီး အလိုအလျောက်ဝှက်ခြင်းကို ပိတ်သည်။ တစ်ဖက်တည်းတွင် ဒေါ့ခ်ချထားသော သေတ္တာများသည် အကျယ်တစ်ခုတည်းကို မျှဝေပြီး မြေပုံသည် အနည်းဆုံး 320 px ကို ထိန်းထားသည်။ တဘ်များကို ဆွဲခြင်းဖြင့် သို့မဟုတ် ဖိုကပ်စ်ရှိ တဘ်ပေါ်တွင် Alt+Up သို့မဟုတ် Alt+Down နှိပ်ခြင်းဖြင့် စီစဉ်ပြန်နိုင်သည်။</p>';
$ec_lang['lpn_guide_bx_keep_term']='ဘောက်စ်တစ်ခု မှတ်ထားသည်များ';
$ec_lang['lpn_guide_bx_keep_def']='<p>ဘောက်စ်တစ်ခုစီသည် ဤဘရောက်ဇာတွင် ၎င်း မျောနေသည့်နေရာ၊ ၎င်း၏ အရွယ်အစား၊ ဖွင့်ထားခြင်း ရှိမရှိ၊ ချထားသည့်ဘက်၊ အလိုအလျောက် ဖျောက်ခြင်း ရှိမရှိ၊ ချထားသော အကျယ်နှင့် ၎င်း၏ တဘ်၏ နေရာကို မှတ်ထားသည်။ <strong>ဂုဏ်သတ္တိများ</strong>၊ <strong>အရေးပါမှု ခွဲခြမ်းစိတ်ဖြာမှု</strong>၊ <strong>လိုအင် စကေးချဲ့ခြင်း</strong>နှင့် <strong>ချိန်ညှိမှု</strong>တို့သည် ချထားသည့်ဘက်၊ အလိုအလျောက် ဖျောက်ခြင်း၊ တဘ်နေရာနှင့် ဖွင့်ထားခြင်း ရှိမရှိကိုသာ မှတ်ထားပြီး ၎င်းတို့ မျောနေသည့်နေရာသည် စာမျက်နှာတစ်ကြိမ် ဖွင့်ချိန်ကိုသာ ခံသည်။ သိမ်းထားသော အပြင်အဆင် မရှိသည့် ဘရောက်ဇာသည် ဘောက်စ်အချို့ကို တဘ်များအဖြစ် ချထားပြီး စတင်သည်၊ ဘောက်စ်တစ်ခုကို မပြောင်းမချင်း မည်သည့်အရာမျှ မသိမ်းပါ။</p>';
$ec_lang['lpn_guide_bx_phone_term']='ဖုန်းပေါ်တွင်';
$ec_lang['lpn_guide_bx_phone_def']='<p>640 px သို့မဟုတ် ပိုကျဉ်းလျှင် ဒေါ့ခ်ချထားသော သေတ္တာသည် အမြဲ အလိုအလျောက်ဝှက်သည့် တဘ်ဖြစ်ပြီး မြေပုံပေါ်တွင် ပန်နယ်အဖြစ် ဖွင့်သည်။ ဘာမျှ မတွယ်ထားပါ။ ဒေါ့ခ်မချထားသော သေတ္တာသည် ဝင်းဒိုးတစ်ခုလုံး ပြည့်သည်။</p>';
// The Fire flow analysis chapter (Task 785), in the entry for its box. Held by dev/lpn-spike/user-guide-fireflow-harness.js.
$ec_lang['lpn_guide_ff_asks_term']='ဆက်စပ်နေရာတစ်ခုစီကို မေးသည်များ';
$ec_lang['lpn_guide_ff_asks_def']='<p>စမ်းသပ်သော ဆက်စပ်နေရာတိုင်းတွင် ဖန်သားပြင်ပေါ်ရှိ အချိန်အဆင့်နှင့် ဖွင့်ထားသော အခြေအနေရှိ ကွန်ရက်၏ မိတ္တူပေါ်တွင် စမ်းသပ်မှု နှစ်ခု ရှိသည်။ ပထမစမ်းသပ်မှုက ဆက်စပ်နေရာသည် ကျန်ရှိ ဖိအားကို ထိန်းထားစဉ် စီးနှုန်း မည်မျှ ပေးစွမ်းနိုင်သည်ကို မေးသည်။ ဆက်စပ်နေရာတွင် စီးနှုန်းတစ်ခု ထုတ်ယူပြီး ထပ်ခါထပ်ခါ ဖြေရှင်းခြင်းဖြင့် 10000 gpm နှင့် ညီမျှသော အမြင့်ဆုံးကန့်သတ်ချက်အထိ ကျဉ်းလာသည်။ အမြင့်ဆုံးကန့်သတ်ချက်တွင်ပင် ကျန်ရှိ ဖိအားကို ဆက်ထိန်းနိုင်သော ဆက်စပ်နေရာကို ကန့်သတ်ချက်ထက် ပိုပေးစွမ်းနိုင်သည်ဟု အစီရင်ခံသည်။ ဒုတိယစမ်းသပ်မှု ဖြစ်သော ဒီဇိုင်းစစ်ဆေးမှုသည် ဆက်စပ်နေရာတွင် လိုအပ်သော စီးနှုန်းကို ထုတ်ယူပြီး ၎င်း၏ နယ်ပယ်ရှိ အခြားဆက်စပ်နေရာတစ်ခုခုသည် <strong>ခွင့်ပြုသော အနိမ့်ဆုံး စနစ် ဖိအား</strong> အောက်သို့ ကျသလား၊ သို့မဟုတ် ၎င်း၏ နယ်ပယ်ရှိ ပိုက်လိုင်းတစ်ခုခုသည် <strong>ခွင့်ပြုထားသော အမြင့်ဆုံးအလျင်</strong>ထက် ကျော်သလားကို မေးသည်။ နယ်ပယ်သည် <strong>မရှိ</strong> ဖြစ်လျှင် ဒီဇိုင်းစစ်ဆေးမှု မလုပ်ပါ။</p><p>ကိုယ်ပိုင် <strong>လိုအပ်သော မီးငြိမ်းသတ်ရေးစီးနှုန်း</strong> ဂုဏ်သတ္တိရှိ ဆက်စပ်နေရာကို ထိုတန်ဖိုးနှင့် စမ်းသပ်ပြီး အခြားဆက်စပ်နေရာတိုင်းကို သေတ္တာရှိ တန်ဖိုးနှင့် စမ်းသပ်သည်။</p>';
$ec_lang['lpn_guide_ff_result_term']='ရလဒ်များ ဖတ်ခြင်း';
$ec_lang['lpn_guide_ff_result_def']='<p>အကျဉ်းချုပ်က စစ်ဆေးမှုအားလုံး အောင်သော ဆက်စပ်နေရာများ၊ မီးငြိမ်းသတ်ရေးစီးနှုန်း မအောင်သော ဆက်စပ်နေရာများနှင့် ကျန်စနစ်ကို ထိခိုက်စေသော ဆက်စပ်နေရာများကို ရေတွက်ပြသည်။ ဇယားက စမ်းသပ်သော ဆက်စပ်နေရာတစ်ခုစီအတွက် မီးငြိမ်းသတ်ရေးစီးနှုန်း မထုတ်မီ <strong>တည်ငြိမ်ဖိအား</strong>၊ <strong>လိုအပ်သော စီးနှုန်း</strong>၊ <strong>လိုအပ်သည့်စီးနှုန်းတွင် ဖိအား</strong>၊ <strong>ရနိုင်သော စီးနှုန်း</strong>၊ <strong>ကျန်ရှိဖိအား</strong>၊ ဒီဇိုင်းစစ်ဆေးမှု၏ <strong>အဆိုးဆုံး သက်ရောက်မှု</strong>နှင့် <strong>ဒီဇိုင်း ကန့်သတ်ချက်</strong>၊ ကွန်ရက်တစ်ခုလုံး ဖြေရှင်းသည့်အကြိမ်အရေအတွက်ဖြစ်သော <strong>Run အကြိမ်ရေ</strong>နှင့် <strong>မအောင်မြင်မှု အမျိုးအစား</strong>ကို စာရင်းပြသည်။ ဂဏန်းမပါသော ကွက်က မျဉ်းတို တစ်ခုကို ပြသည်၊ သုညကို မပြပါ။ ဖြေရှင်း၍ မရသော ဆက်စပ်နေရာသည် ဂဏန်းများအစား အကြောင်းရင်းကို ပြသည်။ ဇယားသည် ဆက်စပ်နေရာ 200 အထိသာ ပရင့်ထုတ်ပြီး မည်မျှ မထုတ်ခဲ့သည်ကို ဖော်ပြသည်။</p>';
$ec_lang['lpn_guide_ff_marks_term']='စက်ဝိုင်းများ၊ ရပ်တန့်ရန်နှင့် တစ်ကြိမ်လျှင် ခွဲခြမ်းစိတ်ဖြာမှု တစ်ခု';
$ec_lang['lpn_guide_ff_marks_def']='<p>လည်ပတ်ပြီးနောက် စမ်းသပ်ထားသော ဆက်စပ်နေရာတစ်ခုစီ၏ စက်ဝိုင်းကို ရလဒ်အလိုက် မြေပုံပေါ်တွင် အနားကွပ်ပြီး အနားကွပ်များသည် အရောင်သာမက မျဉ်းပြတ်ပုံစံအားဖြင့်လည်း ကွာခြားသည်။ မြေပုံပေါ်တွင် ရွေးထားသော ဆက်စပ်နေရာများကိုသာ စမ်းသပ်ရန် <strong>ရွေးချယ်ထားသော ဆက်စပ်နေရာများ</strong> ကို ရွေးချယ်ပါ၊ အခြားရွေးထားသည့်အရာကို ရေတွက်ပြီး မစမ်းသပ်ပါ။ <strong>ရပ်တန့်ရန်</strong> က လည်ပတ်မှုကို ရပ်ပြီး ပြီးစီးပြီးသော ဆက်စပ်နေရာများကို ထိန်းထားသည်။ မီးငြိမ်းသတ်ရေးစီးနှုန်း၊ အရေးပါမှုနှင့် လိုအင် စကေးချဲ့ခြင်း ခွဲခြမ်းစိတ်ဖြာမှုများထဲမှ တစ်ခုသာ တစ်ကြိမ်လျှင် လည်ပတ်သည်။</p>';
$ec_lang['lpn_guide_ff_example_def']='<p>Net1 ဥပမာကို ဖွင့်ပြီး <strong>ရေ</strong>၊ <strong>ခွဲခြမ်းစိတ်ဖြာရန်</strong>၊ <strong>မီးငြိမ်းသတ်ရေးစီးနှုန်း ခွဲခြမ်းစိတ်ဖြာချက်…</strong> ကို ရွေးချယ်ကာ ဘောက်စ်ကို ပွင့်သည့်အတိုင်း <strong>စတင်ရန်</strong> ကို နှိပ်ပါ။ အချိန်အဆင့်မှာ 0:00 ဖြစ်ပြီး လည်ပတ်မှုက ကွန်ရက်တစ်ခုလုံးကို 135 ကြိမ် ဖြေရှင်းသည်။ ဆက်စပ်နေရာ ကိုးခုအနက် ရှစ်ခုသည် စစ်ဆေးမှုအားလုံး အောင်သည်။ ဆက်စပ်နေရာ N32 သည် မီးငြိမ်းသတ်ရေးစီးနှုန်း မအောင်ပါ- ၎င်း၏ တည်ငြိမ်ဖိအားမှာ 111 psi ဖြစ်ပြီး လိုအပ်သော 1000 gpm တွင် 1.19 psi သာ ကျန်ကာ ရနိုင်သော စီးနှုန်းမှာ 892 gpm ဖြစ်သည်။ ဆက်စပ်နေရာ N31 သည် 1339 gpm ပေးနိုင်ပြီး ဆက်စပ်နေရာ N12 သည် 10000 gpm ထက်ပို၍ ပေးနိုင်သည်။</p>';
// The Criticality analysis chapter (Task 785). Held by dev/lpn-spike/user-guide-criticality-harness.js.
$ec_lang['lpn_guide_cr_case_term']='ကိစ္စတစ်ခုစီက လုပ်သည်များ';
$ec_lang['lpn_guide_cr_case_def']='<p>နယ်ပယ်ရှိ မျဉ်းတစ်ခုစီအတွက် မျဉ်းကို ကွန်ရက်၏ မိတ္တူပေါ်တွင် လှုပ်ရှားမှုမရှိအောင် ပြုလုပ်ပြီး မိတ္တူကို ဖွင့်ထားသော အခြေအနေရှိ ဖန်သားပြင်ပေါ်ရှိ အချိန်အဆင့်တွင် ဖြေရှင်းသည်။ လည်ပတ်မှုတစ်ခုသည် မျဉ်းတစ်ခုလျှင် ဖြေရှင်းမှုတစ်ကြိမ်နှင့် မည်သည့်အရာမျှ မပျက်စီးသော ဖြေရှင်းမှု တစ်ကြိမ်ထပ်ဖြစ်သည်။ ရေကန် သို့မဟုတ် ရေတိုက်သို့ ပွင့်နေသော လမ်းကြောင်း မကျန်ခဲ့သော ဆက်စပ်နေရာသည် ဖြတ်တောက်ခံရပြီး ဖြေရှင်းမီ ဖယ်ရှားကာ ၎င်း၏ လိုအင်ကို <strong>ဝန်ဆောင်မှု မရသော လိုအင်</strong>အဖြစ် ရေတွက်သည်။ ရေတိုက်သည် ရင်းမြစ် မဟုတ်ပါ။ လိုအင်ရှိသော ဆက်စပ်နေရာတစ်ခုကို ရေကန် သို့မဟုတ် ပေးသွင်းသော ဆက်စပ်နေရာ (အနုတ်လိုအင်ရှိသော ဆက်စပ်နေရာ) သို့ ပွင့်နေသော လမ်းကြောင်း မကျန်စေသော ဆုံးရှုံးမှုရှိသည့် မျဉ်းကို ဖိအားမည်သို့ပင်ရှိစေ မအောင်မြင်ဟု အဆင့်သတ်မှတ်ပြီး ထိုဆက်စပ်နေရာများကို ဖြတ်တောက်ထားသော ကော်လံတွင် ပေးသွင်းမှု မရှိဘဲ ကျန်ရစ်သည် ဟူသော စကားလုံးများနောက်တွင် စာရင်းပြသည်၊ ဖြတ်တောက်ခံထားရသော ပေးသွင်းသည့် ဆက်စပ်နေရာကိုလည်း ထိုနေရာတွင် စာရင်းပြသည်။ simulation တစ်ခုလုံးတွင် ရေတိုက်သည် ကုန်သည်အထိ ရေပေးပြီး ထိုအချက်ကို ရေတိုက်ကုန်ခြင်း ကော်လံက အစီရင်ခံသောကြောင့် ရေတိုက်မှသာ ရေရသော ဆက်စပ်နေရာကို ပေးသွင်းမှု မရှိဘဲ ကျန်ရစ်သည်ဟု စာရင်းမပြပါ။ ဆက်လက်ချိတ်ဆက်ထားဆဲ ဆက်စပ်နေရာများအနက် <strong>အနိမ့်ဆုံးအောက် ဆက်စပ်နေရာများ</strong> သည် <strong>ခွင့်ပြုထားသော အနိမ့်ဆုံးဖိအား</strong> ထက် ဖိအား ကျသည့် ဆက်စပ်နေရာများကို စာရင်းပြသည်။ မည်သည့်အရာမျှ မပျက်စီးဘဲ ၎င်းအောက်တွင် ရှိပြီးသား ဆက်စပ်နေရာကို မည်သည့်မျဉ်းနှင့်မျှ မရေတွက်ဘဲ အကျဉ်းချုပ်က မည်မျှရှိသည်ကို ဖော်ပြသည်။ <strong>ခွင့်ပြုထားသော အနိမ့်ဆုံးဖိအား</strong> သည် <strong>မီးငြိမ်းသတ်ရေးစီးနှုန်း ခွဲခြမ်းစိတ်ဖြာချက်</strong> ၏ <strong>ခွင့်ပြုသော အနိမ့်ဆုံး စနစ် ဖိအား</strong> သေတ္တာနှင့် တူညီသော ဆက်တင်ဖြစ်သည်။</p>';
$ec_lang['lpn_guide_cr_dead_term']='အဆုံးသတ်ပိတ်ပိုက်များနှင့် စာရင်း';
$ec_lang['lpn_guide_cr_dead_def']='<p>အဆုံးသတ်ပိတ်မျဉ်းဆိုသည်မှာ ၎င်းကို ဖယ်ရှားလျှင် ၎င်းမှတစ်ဆင့်သာ ရောက်နိုင်သော ဆက်စပ်နေရာများ ဖြတ်တောက်ခံရသည့် မျဉ်း ဖြစ်သည်။ ၎င်းနောက်ရှိ အရာအားလုံးသည် ၎င်း၏ ဆုံးရှုံးမှုဖြစ်သဖြင့် <strong>အဆုံးသတ်ပိတ်ပိုက်များကို ကျော်ရန်</strong> ကို အမှန်ခြစ်ထားလျှင် မျဉ်းကို မဖြေရှင်းဘဲ အကျဉ်းချုပ်က ကျော်ခဲ့သည့် အရေအတွက်ကို ဖော်ပြသည်။ စာရင်းက မျဉ်းတစ်ခုစီအတွက် <strong>ဝန်ဆောင်မှု မရသော လိုအင်</strong>၊ <strong>ဖြတ်တောက်ခံရသော ဆက်စပ်နေရာများ</strong>နှင့် <strong>အနိမ့်ဆုံးအောက် ဆက်စပ်နေရာများ</strong>ကို အရေအတွက်နှင့် ပထမ ID ငါးခုစီဖြင့် ပြသပြီး ID တစ်ခုကို နှိပ်လျှင် မြေပုံပေါ်တွင် ထိုနေရာသို့ သွားသည်။ စနစ်ကို ဆုံးရှုံးစေသော မျဉ်းများကို ကော်လံခေါင်းစဉ်ကို နှိပ်ပြီး စီမချင်း ဦးစွာစာရင်းပြပြီး အကျဉ်းချုပ်က ၎င်းတို့ကို စမ်းသပ်သည့် မျဉ်းအရေအတွက်နှင့် နှိုင်းယှဉ်ရေတွက်သည်။ မြေပုံပေါ်တွင် ရွေးထားသော မျဉ်းများကိုသာ ဖြတ်ရန် <strong>ရွေးထားသော မျဉ်းများ</strong> ကို ရွေးချယ်ပါ။</p>';
$ec_lang['lpn_guide_cr_example_def']='<p>Net1 ဥပမာကို ဖွင့်ပြီး <strong>ရေ</strong>၊ <strong>ခွဲခြမ်းစိတ်ဖြာရန်</strong>၊ <strong>အရေးပါမှု ခွဲခြမ်းစိတ်ဖြာမှု…</strong> ကို ရွေးချယ်ကာ <strong>ခွင့်ပြုထားသော အနိမ့်ဆုံးဖိအား</strong> တွင် 116 ကို ထည့်ပြီး <strong>စတင်ရန်</strong> ကို နှိပ်ပါ။ အချိန်အဆင့်မှာ 0:00 ဖြစ်ပြီး လည်ပတ်မှုက ကွန်ရက်တစ်ခုလုံးကို 14 ကြိမ် ဖြေရှင်းသည်။ L9 (ရေတင်စက်) နှင့် L10 တို့သည် ကွန်ရက်ကို ရေပေးရန် ရေတိုက်တစ်ခုတည်းကိုသာ ချန်ထားသောကြောင့် တစ်ခုစီကို မအောင်မြင်ဟု အဆင့်သတ်မှတ်ပြီး ဆက်စပ်နေရာများကို ပေးသွင်းမှု မရှိဘဲ ကျန်ရစ်သည်ဟု စာရင်းပြသည်။ မျဉ်း 13 ခုအနက် လေးခုသည် ၎င်းတို့ ပျက်လျှင် ဆက်စပ်နေရာတစ်ခုကို 116 psi အောက်သို့ ကျစေသည် - L9 (N10၊ N11 နှင့် N21)၊ L10 (N11 နှင့် N21)၊ L111 (N21 နှင့် N22) နှင့် L112 (N21 နှင့် N22)။ ဘာမှမပျက်ဘဲ ဆက်စပ်နေရာနှစ်ခုသည် 116 psi အောက်တွင် ရှိပြီးဖြစ်သဖြင့် မရေတွက်ပါ။ Net1 သည် ကွင်းပိတ်ကွန်ရက်ဖြစ်သောကြောင့် မျဉ်းတစ်ခု ဆုံးရှုံးသော်လည်း ဆက်စပ်နေရာတစ်ခုကို ရေပေးမှုမှ ဖြတ်တောက်မခံရပါ။</p>';
// The Demand scaling chapter (Task 785). Held by dev/lpn-spike/user-guide-demandscale-harness.js.
$ec_lang['lpn_guide_ds_run_def']='<p><strong>စတင်ရန်</strong> က ရွေးထားသော ဆက်စပ်နေရာများရှိ လိုအင်များကို <strong>လိုအင်စကေး</strong> ဖြင့် မြှောက်သည်၊ မျက်နှာပြင်ပေါ်ရှိ အချိန်အဆင့်တွင် ဖွင့်ထားသော အခြေအနေ၌ ကွန်ရက်မိတ္တူပေါ်တွင် ဖြစ်သည်။ ၎င်းသည် ဖြေရှင်းမှုနှစ်ခု လုပ်သည်- လိုအင်များ ရှိသည့်အတိုင်း တစ်ခုနှင့် စကေးချဲ့ထားသည့် တစ်ခု။ ရလဒ်က <strong>အနိမ့်ဆုံးဖိအားများ</strong>နှင့် <strong>အမြင့်ဆုံး ရေအလျင်နှုန်းများ</strong>ကို စာရင်းပြပြီး တစ်ခုစီတွင် <strong>စကေးချဲ့</strong> တန်ဖိုးကို မြေပုံကပြသော <strong>မချဲ့</strong> တန်ဖိုး၏ဘေးတွင် ပြသည်။ စာရင်းတစ်ခုစီတွင် တန်း ဆယ်တန်းပါပြီး ဘောက်စ်က မပြသည့် မျဉ်း မည်မျှရှိကြောင်း ဖော်ပြသည်။ <strong>လိုအင်စကေး</strong>ကို ဖွင့်ထားသော အခြေအနေ၏ လိုအင် မြှောက်ကိန်းအပြင် ထပ်ထည့်သုံးပြီး ပရောဂျက်တွင် မည်သည့်အခါမျှ မသိမ်းပါ။</p>';
$ec_lang['lpn_guide_ds_find_def']='<p><strong>ရှာဖွေရန်</strong>သည် 0 မှ 20 အထိ၊ 0.01 အနီးဆုံးသို့ လိုအင် စကေးများကို ရှာဖွေပြီး ရွေးထားသော ဆက်စပ်နေရာတိုင်းက <strong>ခွင့်ပြုထားသော အနိမ့်ဆုံးဖိအား</strong>ကို အနည်းဆုံး ထိန်းထားနိုင်သည့် အကြီးဆုံးတစ်ခုကို ရှာသည်။ စကေးနှင့် ထိုနေရာရှိ အနိမ့်ဆုံး ဖိအားကို အစီရင်ခံပြီး ဖိအားက ကန့်သတ်ချက်အောက်သို့ ပထမဆုံး ကျသည့် နောက်အဆင့်အတွက်လည်း တူညီစွာ အစီရင်ခံသည်။ ရိုက်ထည့်ထားသည့်အတိုင်း လိုအင်များက ဆက်စပ်နေရာတစ်ခုကို ကန့်သတ်ချက်အောက်တွင် ထားပြီးသား ဖြစ်လျှင် အဖြေကို သတိပေးသင်္ကေတဖြင့် အမှတ်အသားပြုသည်။ 20 တွင် ဆက်စပ်နေရာတိုင်း ကန့်သတ်ချက်ကို ထိန်းထားနိုင်လျှင် အဖြေက ထိုသို့ ဖော်ပြသည်။ <strong>ရပ်တန့်ရန်</strong>က အဖြေမပါဘဲ ရှာဖွေမှုကို အဆုံးသတ်သည်။ <strong>ခွင့်ပြုထားသော အနိမ့်ဆုံးဖိအား</strong>သည် <strong>မီးငြိမ်းသတ်ရေးစီးနှုန်း ခွဲခြမ်းစိတ်ဖြာချက်</strong>၏ <strong>ခွင့်ပြုသော အနိမ့်ဆုံး စနစ် ဖိအား</strong> သေတ္တာနှင့် တူညီသော ဆက်တင်ဖြစ်သည်။</p>';
$ec_lang['lpn_guide_ds_scope_term']='ဆက်စပ်နေရာများနှင့် အချိန်အဆင့်';
$ec_lang['lpn_guide_ds_scope_def']='<p><strong>ရွေးချယ်ထားသော ဆက်စပ်နေရာများ</strong> ဖြင့် မြေပုံပေါ်တွင် ရွေးထားသော ဆက်စပ်နေရာများကိုသာ စကေးချဲ့ပြီး စစ်ဆေးသည်။ အခြားဆက်စပ်နေရာများကို ရှိသည့်အတိုင်း ထားပြီး ကန့်သတ်ချက်အောက် ကျသော ဆက်စပ်နေရာများကို အဖြေကို မကန့်သတ်ဘဲ စာရင်းပြသည်။ မျက်နှာပြင်ပေါ်ရှိ အချိန်အဆင့်ကိုသာ စကေးချဲ့ပြီး ရေမျက်နှာပြင်နှင့် အခြေအနေများကို ၎င်းမှ ယူသည်။ အထွတ်အထိပ်ကို စမ်းသပ်ရန် မလည်ပတ်မီ နာရီကို အမြင့်ဆုံးလိုအင်သို့ ရွှေ့ပါ။</p>';
$ec_lang['lpn_guide_ds_example_def']='<p>Net1 ဥပမာကို ဖွင့်ပြီး <strong>ရေ</strong>၊ <strong>ခွဲခြမ်းစိတ်ဖြာရန်</strong>၊ <strong>လိုအင် စကေးချဲ့ခြင်း…</strong> ကို ရွေးချယ်ပါ။ အချိန်အဆင့် 0:00 တွင် ဘောက်စ်ကို ပွင့်သည့်အတိုင်း <strong>ရှာဖွေရန်</strong> ကို နှိပ်ပါ။ ဆက်စပ်နေရာတိုင်းသည် လိုအင်စကေး 5.76 အထိ အနည်းဆုံး 20 psi ကို ထိန်းထားနိုင်ပြီး အနိမ့်ဆုံးဖိအားမှာ ဆက်စပ်နေရာ N32 တွင် 20.11 psi ဖြစ်သည်။ 5.77 တွင် ၎င်းမှာ 19.8 psi ဖြစ်ပြီး ရှာဖွေမှုသည် ဖြေရှင်းမှု 13 ကြိမ် ယူခဲ့သည်။ <strong>လိုအင်စကေး</strong> တွင် 3 ကို ထည့်ပြီး <strong>စတင်ရန်</strong> ကို နှိပ်ပါ- ဆက်စပ်နေရာ N32 သည် မချဲ့ထားသော 111 psi မှ 85.99 psi သို့ ကျပြီး မျဉ်း L112 သည် 0.535 ft/sec မှ 3.13 ft/sec သို့ တက်သည်။</p>';
// The Pump energy chapter (Task 785). Held by dev/lpn-spike/user-guide-energy-harness.js.
$ec_lang['lpn_guide_en_read_term']='အစီရင်ခံစာ ဖတ်ခြင်း';
$ec_lang['lpn_guide_en_read_def']='<p><strong>ရေ</strong>၊ <strong>အစီရင်ခံစာများ</strong>၊ <strong>ရေတင်စက် စွမ်းအင်</strong> ကို ရွေးချယ်ပါ။ အစီရင်ခံစာက နောက်ဆုံး ကာလရှည် ပုံဖော်တွက်ချက်မှုတစ်လျှောက် ရေတင်စက်တစ်ခုစီ၏ ပါဝါကို ပေါင်းစည်းသဖြင့် <strong>စုစုပေါင်း လည်ပတ်ချိန်</strong> 0 ထက်ကြီးရန်နှင့် တွက်ချက်မှုတစ်ခု လိုအပ်သည်။ ရေတင်စက်တစ်ခုစီအတွက် <strong>run ၏ %</strong>၊ ထိရောက်မှု၊ <strong>ပျမ်းမျှ kW</strong>၊ <strong>အမြင့်ဆုံး kW</strong>၊ kWh နှင့် <strong>ကုန်ကျစရိတ်</strong>ကို စာရင်းပြသည်။ <strong>ပျမ်းမျှ kW</strong> သည် ရေတင်စက် အလုပ်လုပ်နေစဉ်၏ ပျမ်းမျှဖြစ်ပြီး အလုပ်မလုပ်သည့်ကာလများကို မထည့်ပါ။ ဇယားအောက်တွင် <strong>သုံးစွဲခဲ့သော စွမ်းအင်</strong>၊ <strong>စွမ်းအင် ကုန်ကျစရိတ်</strong>၊ <strong>အမြင့်ဆုံး ပါဝါ သုံးစွဲမှု</strong>၊ <strong>အမြင့်ဆုံး လိုအင် ကုန်ကျစရိတ်</strong>နှင့် <strong>စုစုပေါင်း ကုန်ကျစရိတ်</strong> ရှိသည်။ ရေတင်စက်မရှိသော ကွန်ရက်တွင် အစီရင်ခံစရာ မရှိပါ။</p>';
$ec_lang['lpn_guide_en_set_term']='ဂဏန်းများကို သတ်မှတ်သည်များ';
$ec_lang['lpn_guide_en_set_def']='<p><strong>ဆက်တင်များ</strong>၊ <strong>စွမ်းအင်</strong> တွင် ထိရောက်မှုကွေးမျဉ်း မရှိသော ရေတင်စက်တိုင်းအတွက် သုံးသော <strong>ရေတင်စက် ထိရောက်မှု (ရာခိုင်နှုန်း)</strong>၊ ကီလိုဝပ်နာရီတစ်ခုအတွက် <strong>ပါဝါ ဈေးနှုန်း</strong>၊ ပုံစံအဆင့်တစ်ခုစီတွင် ဈေးနှုန်းကို မြှောက်သော <strong>ဈေးနှုန်း ပုံစံ</strong>၊ kW တစ်ခုလျှင် <strong>အမြင့်ဆုံး လိုအင် ကုန်ကျစရိတ်</strong> နှင့် ကုန်ကျစရိတ်ဘေးတွင် ပရင့်ထုတ်သော်လည်း ကုန်ကျစရိတ်များကို မပြောင်းပေးသော <strong>ငွေကြေး</strong> စာသား တို့ရှိသည်။ ရေတင်စက်တစ်ခုတွင် <strong>ဂုဏ်သတ္တိများ</strong>၌ ကိုယ်ပိုင်ဈေးနှုန်း၊ ဈေးနှုန်းပုံစံနှင့် ထိရောက်မှုကွေးမျဉ်း ရှိနိုင်သည်။ ဈေးနှုန်းများ၊ ပုံစံ၊ အမြင့်ဆုံး လိုအင် ကောက်ခံမှု၊ <strong>ရေတင်စက် ထိရောက်မှု (ရာခိုင်နှုန်း)</strong> နှင့် ရေတင်စက်၏ ကိုယ်ပိုင်တန်ဖိုးများသည် <strong>စွမ်းအင် ကုန်ကျစရိတ်</strong> အမျိုးအစားတွင် ရှိသဖြင့် အခြေအနေတစ်ခုက ၎င်းတို့ကို ကိုယ်ပိုင်သတ်မှတ်နိုင်သည်။ ဈေးနှုန်း မဖော်ပြထားလျှင် သို့မဟုတ် ဈေးနှုန်းသည် သုညဖြစ်လျှင် ကုန်ကျစရိတ်တိုင်း သုညဖြစ်ပြီး အစီရင်ခံစာက ထိုသို့ ဆိုသည်။ အပလီကေးရှင်းသည် ဈေးနှုန်းမည်သည့်အရာမျှ မအကြံပြုပါ။</p>';
$ec_lang['lpn_guide_en_example_def']='<p>စုစုပေါင်းလည်ပတ်ချိန် 24:00 ရှိသော Net1 ဥပမာကို ဖွင့်ပြီး တွက်ချက်ပါ။ <strong>ရေ</strong>၊ <strong>အစီရင်ခံစာများ</strong>၊ <strong>ရေတင်စက် စွမ်းအင်</strong> ကို ရွေးချယ်ပါ။ ရေတင်စက် L9 သည် လည်ပတ်မှု၏ 65.71% အတွင်း ထိရောက်မှု 75% ဖြင့် အလုပ်လုပ်ပြီး ပျမ်းမျှ 96.22 kW၊ အထွတ်အထိပ်တွင် 96.71 kW နှင့် 1518 kWh သုံးသည်။ ဈေးနှုန်း မဖော်ပြထားသောကြောင့် ကုန်ကျစရိတ်မှာ 0 ဖြစ်ပြီး အစီရင်ခံစာက ထိုသို့ ဆိုသည်။ <strong>ဆက်တင်များ</strong>၊ <strong>စွမ်းအင်</strong> ရှိ <strong>ပါဝါ ဈေးနှုန်း</strong> တွင် 0.12 ကို ထည့်ပြီး ထပ်တွက်ပါ- L9 ၏ ကုန်ကျစရိတ်မှာ 182 ဖြစ်ပြီး <strong>စုစုပေါင်း ကုန်ကျစရိတ်</strong> ဖြစ်သည်။</p>';
// The Contour plot chapter (Task 785). Held by dev/lpn-spike/user-guide-contour-harness.js.
$ec_lang['lpn_guide_ct_what_term']='ပုံသည် အဘယ်နည်း';
$ec_lang['lpn_guide_ct_what_def']='<p><strong>ရေ</strong>၊ <strong>ဂရပ်များ</strong>၊ <strong>တန်ဖိုးတူမျဉ်း</strong> ကို ရွေးချယ်ပါ။ ထိုအတန်းသည် ဖွင့်ထားသော အခြေအနေတွင် <strong>ပုံပြရန်</strong> ကို အမှန်ခြစ်ပေးပြီး သေတ္တာကို ဖွင့်သည်။ ပုံကို သေတ္တာတွင် သတ်မှတ်ထားသည့်အတိုင်း <strong>အရောင်ဖြည့်ပုံ</strong> နှင့် တန်ဖိုးတူမျဉ်းများဖြင့် ဆွဲပြီး ပရောဂျက်အသစ်အတွက် ချောမွေ့သော အရောင်ဖြည့်မှုနှင့် အညွှန်းပါ မျဉ်းများ ဖြစ်သည်။ ပုံသည် အမှတ် အရောင်များကို ပိုက်လိုင်းများတစ်လျှောက်နှင့် ၎င်းတို့ဘေးတွင် အလယ်ကိန်း ပိုက်အလျား၏ သတ်မှတ်ထားသော အဆအထိ ဖြန့်ပြီး အပြင်ပိုင်းတွင် ဖျော့သွားသည်။ ၎င်း၏ ဂုဏ်သတ္တိသည် <strong>ဆက်တင်များ</strong>၊ <strong>ပုံရိပ်ပြသမှု</strong>၊ <strong>အမှတ် အရောင်များ</strong> ရှိ <strong>အမှတ်များကို ဤအရာအလိုက် အရောင်ခြယ်ရန်</strong> တွင် ရွေးထားသည့်အရာ ဖြစ်သည်၊ <strong>အရောင် မထားရန်</strong> ဖြစ်လျှင် ဆွဲစရာ မရှိပြီး သေတ္တာက ထိုသို့ ဆိုသည်။ ၎င်းသည် ရေတင်စက်များ၊ ဗားလ်များ သို့မဟုတ် ပိတ်ထားသော မျဉ်းများကို ဖြတ်၍ အရောင်မခြယ်ပါ။ အရောင်သော့အောက်ရှိ စာကြောင်းက ပုံသုံးသော အမှတ်နှင့် ပိုက်အရေအတွက်၊ ပိုက်လိုင်းဘေးရှိ ကျယ်ဝန်းမှုနှင့် မျဉ်းများ၏ အကွာအဝေးကို ဖော်ပြသည်။ အမှတ် အလွန်နည်းလျှင် ထိုသို့ ဆိုသည်။</p>';
$ec_lang['lpn_guide_ct_box_term']='ဘောက်စ်';
$ec_lang['lpn_guide_ct_box_def']='<p>သေတ္တာ၏ ပထမစာကြောင်းတွင် ပရောဂျက်၏ "<strong>အမှတ် အရောင်များ</strong>" ဆက်တင်များကို သုံးသည် ဟု ဖော်ပြပြီး <strong>အမှတ် အရောင်များ</strong> သည် <strong>ဆက်တင်များ</strong>၊ <strong>ပုံရိပ်ပြသမှု</strong>၊ <strong>အမှတ် အရောင်များ</strong> ကို ဖွင့်ပေးသော လင့်ခ်ဖြစ်သည်။ <strong>အမှတ်များကို ဤအရာအလိုက် အရောင်ခြယ်ရန်</strong> တွင် ရွေးထားသော အမှတ် ဂုဏ်သတ္တိကို <strong>အရောင်အစီအစဉ်</strong> ဖြင့် ပုံသည် ဖြန့်ပြသည်၊ နှစ်ခုလုံးသည် ထိုနေရာတွင် ဖြစ်သည်။ သေတ္တာတွင် ကိုယ်ပိုင် ဂုဏ်သတ္တိ သို့မဟုတ် အစီအစဉ် မရှိပါ၊ <strong>ဆက်တင်များ</strong> တွင် ပြောင်းလဲမှုကို ပုံတွင် ချက်ချင်း မြင်ရသည်။ <strong>အရောင် မထားရန်</strong> ကို ရွေးထားလျှင် ဒုတိယစာကြောင်းက ပုံဆွဲရန် မရှိကြောင်း ဆိုပြီး မည်သည့်အရာမျှ မဆွဲပါ၊ ဂုဏ်သတ္တိကို ထပ်ရွေးသောအခါ ပုံပြန်ပေါ်လာသည်။ <strong>ပုံပြရန်</strong> သည် ပုံကို ဆွဲသည် သို့မဟုတ် ဝှက်သည်၊ အခြားအရာ မပြောင်းပါ- အမှန်ခြစ်ဖြုတ်ထားလျှင် <strong>အရောင်ဖြည့်ပုံ</strong>၊ <strong>တန်ဖိုးတူမျဉ်းများ</strong>၊ <strong>အညွှန်းများ</strong> နှင့် အခြားဆက်တင်များသည် ၎င်းတို့၏ တန်ဖိုးများကို ထိန်းထားပြီး သက်ရောက်မှု မရှိပါ၊ အမှန်ခြစ်ထားလျှင် သတ်မှတ်ထားသည့်အတိုင်း အလုပ်လုပ်သည်၊ အမှတ်အရောင်များမူ နှစ်ခုလုံးတွင် ရှိနေသည်။ သေတ္တာတွင် <strong>အရောင်ဖြည့်ပုံ</strong> (<strong>မရှိ</strong>၊ <strong>ချောမွေ့</strong>၊ သို့မဟုတ် အတန်းအစားတစ်ခုစီကို အရောင်တစ်ခုတည်းဖြင့် ခြယ်သော <strong>အလွှာများ</strong>)၊ <strong>အရောင်ဖြည့် မှုန်မှိုင်းမှု</strong>၊ <strong>ကြားခံ (× အလယ်ကိန်း ပိုက်အလျား)</strong> နှင့် <strong>တန်ဖိုးတူမျဉ်းများ</strong> ၏ <strong>အကွာအဝေး</strong> နှင့် <strong>အညွှန်းများ</strong> တို့ ပါသည်။ ကမ္ဘာမြေပေါ်တွင် နေရာချထားသော ပရောဂျက်တွင် ကွန်ရက်ဧရိယာ၏ tile နံပါတ်များကို ပို့ရန် ဧည့်သည်က သဘောတူပြီးနောက် သေတ္တာသည် အမှတ်များကြားရှိ မြေကို Mapbox DEM မှလည်း ယူနိုင်သည်။ ဤဆက်တင်များကို ပရောဂျက်နှင့်အတူ သိမ်းဆည်းပြီး အခြေအနေတစ်ခုက ကိုယ်ပိုင်ပြုနိုင်သည်။ ပုံသည် ပြသမှုကိုသာ ပြောင်းပြီး ကွန်ရက်ကို မပြောင်းပါ။</p>';
$ec_lang['lpn_guide_ct_example_def']='<p>Net1 ဥပမာကို ဖွင့်ပြီး <strong>ဆက်တင်များ</strong>၊ <strong>ပုံရိပ်ပြသမှု</strong>၊ <strong>အမှတ် အရောင်များ</strong> ကို ရွေးချယ်ကာ <strong>အမှတ်များကို ဤအရာအလိုက် အရောင်ခြယ်ရန်</strong> အောက်တွင် <strong>ဖိအား</strong> ကို ရွေးပါ။ ထို့နောက် <strong>ရေ</strong>၊ <strong>ဂရပ်များ</strong>၊ <strong>တန်ဖိုးတူမျဉ်း</strong> ကို ရွေးပါ။ တန်ဖိုးတူမျဉ်း ပုံသည် ဖိအားကို ပြပြီး အရောင်သော့အောက်ရှိ စာကြောင်းက အမှတ် 9 ခု၊ ပိုက်လိုင်း 11 ခု၊ ၎င်းတို့ဘေးတွင် အလယ်ကိန်း ပိုက်အလျား၏ 2.5 ဆ အကွာအဝေးနှင့် 5 psi တိုင်းရှိ မျဉ်းများကို ဖော်ပြသည်။ ရေတင်စက်ဖြစ်သော မျဉ်း 9 သည် ပိုက်လိုင်း 11 ခုထဲမှ တစ်ခု မဟုတ်ပါ။ <strong>ပုံပြရန်</strong> ကို အမှန်ခြစ်ဖြုတ်ပြီးနောက်တွင်လည်း အမှတ်များသည် ၎င်းတို့၏ အရောင်များကို ထိန်းထားပြီး <strong>အရောင်ဖြည့်ပုံ</strong> နှင့် တန်ဖိုးတူမျဉ်းများသည် ပြန်အမှန်ခြစ်ထည့်သောအခါအတွက် ၎င်းတို့၏ ဆက်တင်များကို ထိန်းထားသည်။</p>';
// The Run report, Status changes, and Full report chapters (Task 785). Held by dev/lpn-spike/user-guide-reports-harness.js.
$ec_lang['lpn_guide_rr_what_term']='အစီရင်ခံစာတွင် ပါသည်များ';
$ec_lang['lpn_guide_rr_what_def']='<p><strong>ရေ</strong>၊ <strong>အစီရင်ခံစာများ</strong>၊ <strong>လည်ပတ်မှု</strong> ကို ရွေးချယ်ပါ။ <strong>လည်ပတ်မှု အစီရင်ခံစာ</strong> သည် EPANET အစီရင်ခံစာ၏ ပုံစံနှင့် စကားလုံးများဖြင့် ရေးထားသော လည်ပတ်မှုတစ်ခု၏ ပုံနှိပ်ထားသည့် အစီရင်ခံစာဖြစ်သည်။ ကွန်ရက်ကို မလည်ပတ်ရသေးမချင်း ထိုတန်းသည် မီးခိုးရောင် ဖြစ်နေသည်။ ဖြေရှင်းစက် နှစ်ခုအနက် မည်သည့်တစ်ခုမဆို အချိန်တစ်ခုတည်းအတွက်ဖြစ်စေ၊ ကာလရှည် ပုံတူလည်ပတ်မှုအတွက်ဖြစ်စေ ၎င်းကို ရေးပေးပြီး ခေါင်းစီးတွင် သုံးခဲ့သော ဖြေရှင်းစက်ကို ဖော်ပြသည်။ ၎င်းသည် ထိုခေါင်းစီးနှင့် ကွန်ရက်အမည်ဖြင့် စပြီး ဆက်စပ်နေရာများ၊ ရေကန်များ၊ ရေတိုက်များ၊ ပိုက်များ၊ ရေတင်စက်များနှင့် ဗားလ်များကို ရေတွက်ကာ ခွဲခြမ်းစိတ်ဖြာမှု ရွေးချယ်စရာများကို ဖော်ပြပြီး လည်ပတ်မှု၏ ဟိုက်ဒရောလစ် အနေအထားကို သတိပေးချက်များနှင့်အတူ စာရင်းပြသည်။ ကူးယူရန် ခလုတ်က စာသားကို ကူးယူသည်။</p>';
$ec_lang['lpn_guide_rr_example_def']='<p>တွက်ချက်ပြီးသော Net1 ဥပမာကို ဖွင့်ပြီး <strong>ရေ</strong>၊ <strong>အစီရင်ခံစာများ</strong>၊ <strong>လည်ပတ်မှု</strong> ကို ရွေးချယ်ပါ။ အကျဉ်းချုပ်တွင် ဆက်စပ်နေရာ 9 ခု၊ ရေကန် 1 ခု၊ ရေတိုက် 1 ခု၊ ပိုက် 12 ခု၊ ရေတင်စက် 1 ခုနှင့် ဗားလ် 0 ခု ရှိသည်။ ဖိမြင့်ဆင့်ဆုံးရှုံးမှု ပုံသေနည်းမှာ Hazen-Williams ဖြစ်ပြီး ဟိုက်ဒရောလစ် အချိန်အဆင့်မှာ 1.00 hrs ဖြစ်ကာ စုစုပေါင်းကြာချိန်မှာ 24.00 hrs ဖြစ်သည်။</p>';
$ec_lang['lpn_guide_st_what_term']='စာရင်းပြထားသည်များ';
$ec_lang['lpn_guide_st_what_def']='<p><strong>ရေ</strong>၊ <strong>အစီရင်ခံစာများ</strong>၊ <strong>အနေအထား ပြောင်းလဲမှုများ</strong> ကို ရွေးချယ်ပါ။ တန်းတစ်ခုစီသည် ပြောင်းလဲမှုတစ်ခု၏ အချိန်နှင့် ပြောင်းလဲမှုကို ဖော်ပြသည်- ရေတင်စက်၊ ဗားလ် သို့မဟုတ် ပိုက်တစ်ခု ယခုဖွင့် သို့မဟုတ် ယခုပိတ်၊ သို့မဟုတ် ရေတိုက်တစ်ခု ယခုပြည့်နေ၊ ဆင်းနေ၊ ပြည့်ပြီ သို့မဟုတ် ကွက်လပ်ဖြစ်ပြီ။ အပြည့်အဝ မညီမျှသော အချိန်အဆင့်ကိုလည်း စာရင်းပြသည်။ စာရင်းသည် အချိန်အစဉ်အတိုင်း ဖြစ်ပြီး အဆင့်တိုင်းမဟုတ်ဘဲ ပြောင်းလဲမှုများကိုသာ ပါသည်။ ၎င်းကို <strong>ဇယားများ</strong> ဘောင်နှင့် <strong>အပြည့်အစုံ အစီရင်ခံစာ</strong> အတူတူ ကာလရှည် လည်ပတ်မှုတစ်ခုတည်းမှ ဖတ်သည်။</p>';
$ec_lang['lpn_guide_st_example_def']='<p>Net1 ဥပမာကို ဖွင့်ပြီး <strong>ရေ</strong>၊ <strong>အစီရင်ခံစာများ</strong>၊ <strong>အနေအထား ပြောင်းလဲမှုများ</strong> ကို ရွေးချယ်ပါ။ ရေတိုက် N2 သည် 1:00 တွင် ပြည့်နေ၊ 11:00 တွင် ဆင်းနေ၊ 16:00 တွင် ပြည့်နေ၊ 22:00 တွင် ဆင်းနေသည်။ ရေတင်စက် L9 သည် 10:00 တွင် ယခုပိတ်၊ 15:00 တွင် ယခုဖွင့်၊ 21:00 တွင် ယခုပိတ် ဖြစ်သည်။</p>';
$ec_lang['lpn_guide_fr_what_def']='<p><strong>ရေ</strong>၊ <strong>အစီရင်ခံစာများ</strong>၊ <strong>အပြည့်အစုံ</strong>ကို ရွေးပါ။ ဇယားတွင် အစီရင်ခံချိန်အဆင့်တိုင်းရှိ အမှတ်နှင့် မျဉ်းတစ်ခုစီအတွက် တန်းတစ်ခု ရှိပြီး <strong>ဇယားများ</strong> ပင်န်၏ ယူနစ်များဖြင့် ဖြစ်သည်။ ကော်လံများမှာ <strong>အမျိုးအစား</strong>၊ <strong>ID</strong>၊ <strong>လိုအင်</strong>၊ <strong>ဖိမြင့်ဆင့်</strong>၊ <strong>ဖိအား</strong>၊ <strong>ကလိုရင်း အာရုံစူးစိုက်မှု</strong>၊ <strong>ရေစီးနှုန်း</strong>၊ <strong>ရေအလျင်နှုန်း</strong>၊ <strong>ဖိမြင့်ဆင့်ဆုံးရှုံးမှု</strong>၊ <strong>ရေတင်စက် ဖိမြင့်ဆင့်</strong>နှင့် <strong>အနေအထား</strong> ဖြစ်ပြီး အစိတ်အပိုင်းတွင် ထိုပမာဏ မရှိလျှင် ဆဲလ်ကို လွတ်ထားသည်။ <strong>အချိန် အဆင့်</strong> စာရင်းက ပြသောအဆင့်ကို ရွေးပြီး <strong>CSV ဒေါင်းလုတ်ချရန်</strong>၊ <strong>HTML ကော်ပီ</strong>နှင့် <strong>အစီရင်ခံစာ ပရင့်ထုတ်ရန်</strong>က အဆင့်တိုင်းကို ယူဆောင်သည်။ အချိန်ကာလရှည် ပုံတူလည်ပတ်မှု မရှိလျှင် ဇယားသည် အချိန်တစ်ခုတည်းရှိ လက်ရှိ ဖြေရှင်းချက်ကို ပြသည်။</p>';
$ec_lang['lpn_guide_fr_example_def']='<p>Net1 ဥပမာကို ဖွင့်ပြီး <strong>ရေ</strong>၊ <strong>အစီရင်ခံစာများ</strong>၊ <strong>အပြည့်အစုံ</strong> ကို ရွေးချယ်ပါ။ အစိတ်အပိုင်း 24 ခုကို အစီရင်ခံသည့်အဆင့် 25 ခု၊ 0:00 မှ 24:00 အထိ စာရင်းပြထားပြီး ၎င်းမှာ တန်း 600 ဖြစ်သည်။ 0:00 တွင် ဆက်စပ်နေရာ 11 သည် လိုအင် 150 gpm၊ ဖိမြင့်ဆင့် 985.23 ft H2O နှင့် ဖိအား 119.26 psi ရှိသည်။</p>';
// The Calibration chapter (Task 785). Held by dev/lpn-spike/user-guide-calibration-harness.js.
$ec_lang['lpn_guide_cal_what_term']='အစီရင်ခံစာက နှိုင်းယှဉ်သည်များ';
$ec_lang['lpn_guide_cal_what_def']='<p><strong>ရေ</strong>၊ <strong>အစီရင်ခံစာများ</strong>၊ <strong>ချိန်ညှိမှု</strong> ကို ရွေးပါ။ <strong>ပါရာမီတာ</strong> စာရင်းက ဖိုင်က တိုင်းတာသည့်အရာကို ရွေးသည် - <strong>လိုအင်</strong>၊ <strong>ဖိမြင့်ဆင့်</strong>၊ <strong>ဖိအား</strong>၊ <strong>ကလိုရင်း အာရုံစူးစိုက်မှု</strong>၊ <strong>ရေစီးနှုန်း</strong> သို့မဟုတ် <strong>ရေအလျင်နှုန်း</strong>။ ပါရာမီတာတစ်ခုစီအတွက် ဖိုင်တစ်ခု ထိန်းထားပြီး <strong>ချိန်ညှိမှု ဖိုင် ဖွင့်ရန်…</strong> ခလုတ်က ဖိုင်ရွေးခြင်းကို ဖွင့်သည်။ အစီရင်ခံစာတွင် စာမျက်နှာ သုံးခုရှိသည်။ <strong>စာရင်းအင်းများ</strong> က တည်နေရာတစ်ခုစီအတွက် တိုင်းတာမှုအရေအတွက်၊ တိုင်းတာထားသော ပျမ်းမျှ၊ တွက်ချက်ထားသော ပျမ်းမျှ၊ ပျမ်းမျှအမှားနှင့် <strong>RMS အမှား</strong> ကို ပေးပြီး တည်နေရာအားလုံးကို ပေါင်းထားသော <strong>ကွန်ရက်</strong> အတန်းတစ်ခုနှင့် ပျမ်းမျှတန်ဖိုးများကြား ဆက်စပ်မှုကို ပေးသည်။ <strong>ဆက်စပ်မှု ပုံ</strong> က တိုင်းတာမှုတစ်ခုစီကို အလျားလိုက် တိုင်းတာထားသောတန်ဖိုးနှင့် ဒေါင်လိုက် တွက်ချက်ထားသောတန်ဖိုးတို့ဖြင့် ထားပြီး နှစ်ခုကိုက်ညီသည့်နေရာတွင် ထောင့်ဖြတ်မျဉ်းတစ်ခု ဆွဲသည်။ <strong>ပျမ်းမျှတန်ဖိုး နှိုင်းယှဉ်ချက်များ</strong> က တိုင်းတာထားသော ပျမ်းမျှနှင့် တွက်ချက်ထားသော ပျမ်းမျှကို တည်နေရာတစ်ခုစီအတွက် ဘားတစ်စုံအဖြစ် ဆွဲသည်။</p><p>တွက်ချက်ထားသောတန်ဖိုးကို အချိန်ကာလရှည် လည်ပတ်မှုမှ ဖတ်ပြီး အစီရင်ခံအဆင့်နှစ်ခုကြား တိုင်းတာမှုကို ၎င်းတို့ကြား တန်ဖိုးကြားဖြည့်ထားသော တန်ဖိုးနှင့် နှိုင်းယှဉ်သည်။ လည်ပတ်မှုက အစီရင်ခံထားသော အချိန်များအပြင်ဘက်ရှိ တိုင်းတာမှုကို ကျော်ပြီး ရေတွက်သည်။ တစ်ခဏတည်း ဖြေရှင်းချက်ဖြင့် ဖိုင်က မည်သည့်အချိန်ပေးထားစေ တိုင်းတာမှုတိုင်းကို ထိုရလဒ်တစ်ခုတည်းနှင့် နှိုင်းယှဉ်သည်။ ကွန်ရက်ကို တွက်ချက်ပြီးမှ အစီရင်ခံစာ ပြည့်စုံလာသည်။</p>';
$ec_lang['lpn_guide_cal_file_term']='ချိန်ညှိမှု ဖိုင်';
$ec_lang['lpn_guide_cal_file_def']='<p>လိုင်းတစ်ခုစီတွင် တည်နေရာ ID၊ အချိန်နှင့် တိုင်းတာထားသော တန်ဖိုး ပါသော စာသားဖိုင်။ အချိန်ကို ပုံဖော်တွက်ချက်မှု စတင်ချိန်မှ ဒဿမနာရီ သို့မဟုတ် နာရီ:မိနစ် ဖြင့် တိုင်းသည်။ ဆီမီကိုလွန်က မှတ်ချက်တစ်ခု စသည်။ အချိန်နှင့် တန်ဖိုးသာပါသော လိုင်းသည် ၎င်းအပေါ်ရှိ တည်နေရာနှင့် သက်ဆိုင်သည်။ တန်ဖိုးများကို ပရောဂျက်၏ ယူနစ်များဖြင့် ဖတ်ပြီး အစီရင်ခံစာက မည်သည့်ယူနစ်ဖြစ်ကြောင်း ဖော်ပြသည်။ ကွန်ရက်တွင် မရှိသော တည်နေရာကို စာရင်းပြပြီး ၎င်း၏ တိုင်းတာမှုများကို ကျော်ခဲ့သည်ဟု ရေတွက်သည်၊ ဖတ်၍မရသော လိုင်းကို လိုင်းနံပါတ်ဖြင့် စာရင်းပြပြီး ဖိုင်၏ ကျန်ရှိသည်ကို သုံးသည်။ ဖိုင်ကို ဖွင့်ထားသော ပရောဂျက်အတွက်နှင့် ဤစာမျက်နှာ တစ်ကြိမ်ဖွင့်ချိန်အတွက်သာ မှတ်ဉာဏ်ထဲတွင် ထိန်းထားသည်။ ၎င်းကို ပရောဂျက်နှင့်အတူ သို့မဟုတ် ဤစက်ပေါ်တွင် မသိမ်းပါ။ <strong>အချိန်စီးရီး</strong> ဇယားက တူညီသော ပမာဏကို ပြသည့်အခါ တိုင်းတာထားသော တန်ဖိုးများကို ၎င်းပေါ်တွင် စက်ဝိုင်းများအဖြစ် ဆွဲပြသည်။</p>';
$ec_lang['lpn_guide_cal_example_def']='<p>Net1 ဥပမာကို ဖွင့်ပြီး တွက်ချက်ကာ <strong>ရေ</strong>၊ <strong>အစီရင်ခံစာများ</strong>၊ <strong>ချိန်ညှိမှု</strong> ကို ရွေးချယ်ပါ။ <strong>ဖိအား</strong> ကို ရွေးထားစဉ် ဆက်စပ်နေရာ 11 ကို 0:00 တွင် 118.5 psi နှင့် 12:00 တွင် 121.0 psi၊ ဆက်စပ်နေရာ 31 ကို 6:00 တွင် 110.2 psi နှင့် 18:00 တွင် 108.7 psi၊ ဆက်စပ်နေရာ 99 ကို 0:00 တွင် 50 psi ဟု ပေးပြီး ဒေတာမဟုတ်သော လိုင်းတစ်ကြောင်း ပါသည့် ဖိုင်ကို ဖွင့်ပါ။ အစီရင်ခံစာက ဖိုင်တွင် တည်နေရာ 3 ခုတွင် တိုင်းတာမှု 5 ခု ရှိကြောင်း ဆိုပြီး ဆက်စပ်နေရာ 99 ကို ကွန်ရက်တွင် မရှိဟု အမည်ပေးကာ တိုင်းတာမှု 1 ခု ကျော်ခဲ့ကြောင်း ဆိုကာ ဖတ်၍မရသော လိုင်းကို စာရင်းပြသည်။ <strong>စာရင်းအင်းများ</strong> က ဆက်စပ်နေရာ 11 ကို တိုင်းတာမှု 2 ခု၊ တိုင်းတာထားသော ပျမ်းမျှ 119.75 psi၊ တွက်ချက်ထားသော ပျမ်းမျှ 116.53 psi၊ ပျမ်းမျှအမှား 3.98 နှင့် <strong>RMS အမှား</strong> 5.12 ဖြင့် ပြသည်။ ဆက်စပ်နေရာ 31 တွင် 109.45၊ 118.71၊ 9.26 နှင့် 9.79 ရှိသည်။ <strong>ကွန်ရက်</strong>တန်းတွင် တိုင်းတာမှု 4 ခု၊ ပျမ်းမျှအမှား 6.62 နှင့် <strong>RMS အမှား</strong> 7.81 ရှိသည်။</p>';
// Where the Guide lists its own keys, so that a search for one finds it.
$ec_lang['lpn_guide_using_heading']='လမ်းညွှန်ကို အသုံးပြုခြင်း';
$ec_lang['lpn_guide_keys_term']='လမ်းညွှန် ကီးဘုတ် ဖြတ်လမ်းများ';
$ec_lang['lpn_guide_keys_def']='<table class="lpn-notes-table"><tbody><tr><td>?</td><td>ညွှန်တံအောက်ရှိ သို့မဟုတ် ဖိုကပ်စ်ရှိသော ကိရိယာဘား ခလုတ် သို့မဟုတ် မီနူးတန်းတွင် အသုံးပြုသူလက်စွဲကို ဖွင့်ပါ။ အခြားနေရာတွင် ရှာဖွေရေးကွက်ကို ရွေးထားပြီး ဖွင့်ပါ။ ကွက်တစ်ခုတွင် ရိုက်နေစဉ် သို့မဟုတ် မေးခွန်းတစ်ခု ဖွင့်ထားစဉ် ကီးက မဖွင့်ပါ။</td></tr><tr><td>F1</td><td>ဖိုကပ်စ်ရှိသော ဘောက်စ်၏ ထည့်သွင်းချက်တွင် အသုံးပြုသူလက်စွဲကို ဖွင့်ပါ။</td></tr><tr><td>Ctrl+K</td><td>ရှာဖွေရေးကွက်ကို ရွေးထားပြီး ရွေးထားသော စာသား (စာလုံး 80 အထိ) ကို ၎င်းထဲတွင်ထည့်၍ အသုံးပြုသူလက်စွဲကို ဖွင့်ပါ။ ၎င်းသည် ဘရောက်ဇာ၏ ကိုယ်ပိုင် Ctrl+K ကို အစားထိုးသည်၊ မေးခွန်းတစ်ခု ဖွင့်ထားစဉ်မှလွဲ၍ ဖြစ်ပြီး ထိုအချိန်တွင် အသုံးပြုသူလက်စွဲကို မဖွင့်ပါ။</td></tr><tr><td>/</td><td>အသုံးပြုသူလက်စွဲတွင် ဖိုကပ်စ်ရှိစဉ် ရှာဖွေရေးကွက်ကို ရွေးပါ။</td></tr><tr><td>Esc</td><td>အသုံးပြုသူလက်စွဲတွင် ဖိုကပ်စ်ရှိစဉ် ၎င်းကို ပိတ်ပြီး ဖိုကပ်စ်ကို မူလနေရာသို့ ပြန်ပို့ပါ။</td></tr></tbody></table>';
$ec_lang['lpn_guide_use_term']='ရှာဖွေခြင်း၊ လင့်ခ်များနှင့် မှတ်မိထားသည်များ';
$ec_lang['lpn_guide_use_def']='<p>ရှာဖွေမှုက စာလုံးအကြီး/အသေးနှင့် အသံထွက်အမှတ်အသားများကို လျစ်လျူရှုပြီး ရိုက်ထည့်သော စာသားပါဝင်သည့် တန်းများနှင့် ထည့်သွင်းချက်များကို စာရင်းပြသည်။ တန်းတစ်ခုကို ရွေးချယ်လျှင် ထိုထိန်းချုပ်မှု ရှိရာကို ပြသည်။ ၎င်းကို မည်သည့်အခါမျှ မလုပ်ဆောင်ပါ။ ကိရိယာဘား ခေါက်သိမ်းထားသည့် ဖုန်းတွင် ကိရိယာဘား တန်းတစ်ခုက တူညီသည့်အရာကို လုပ်သော မီနူးတန်းကို ဖွင့်သည်။</p><p>စာမျက်နှာ၏ လိပ်စာသည် ဖတ်နေသော ထည့်သွင်းချက်ကို လိုက်သည်၊ ဥပမာ <code>Looped-Network.php#guide</code>၊ ထို့ကြောင့် ထိုထည့်သွင်းချက်သို့ လင့်ခ်အဖြစ် ကူးယူနိုင်သည်။ အသုံးပြုသူလက်စွဲကို ပိတ်လျှင် ၎င်းကို ရှင်းလင်းသည်။ အသုံးပြုသူလက်စွဲက ဤဘရောက်ဇာတွင် ဖွင့်ထားခြင်း ရှိမရှိ၊ ၎င်း၏ တည်နေရာနှင့် အရွယ်အစားနှင့် ၎င်း၏ မာတိကာစာရင်းကို ဝှက်ထားခြင်း ရှိမရှိ မှတ်မိထားသည်။ ဖုန်းတွင် မာတိကာစာရင်းကို ဝှက်ထားပြီးမှ စတင်သည်။</p>';
// Under a toolbar button in the User guide, naming the menu row that does the same thing.
// {menu} becomes a path such as "Edit > Delete", drawn with chevrons; keep {menu} as it is.
$ec_lang['lpn_guide_also']='{menu} တွင်လည်း';
$ec_lang['lpn_guide_how_popup']='အစိတ်အပိုင်း သို့မဟုတ် စာသားတစ်ခုကို ရွေးချယ်သောအခါ ဂုဏ်သတ္တိများ ပွင့်လာသည်။';
$ec_lang['lpn_guide_not_shown']='ဤထိန်းချုပ်မှုသည် ယခု မျက်နှာပြင်ပေါ်တွင် မရှိပါ။';
// The box's two context headings. "Tables" holds the two table-help entries that used to sit only
// in the Notes list (lpn_notes_6/7, moved rather than duplicated); "Map" is new -- the digit tool
// keys, Undo and the zoom keys had never been gathered anywhere before.
$ec_lang['lpn_hotkeys_tables_heading']='ဇယားများ';
$ec_lang['lpn_hotkeys_map_heading']='မြေပုံ';
$ec_lang['lpn_hotkeys_map_term']='မြေပုံ ဖြတ်လမ်းခလုတ်များ';
// Same shape as lpn_notes_7_def: one table, one row per key. The ten digits are LPN_TOOL_KEYS in
// js/looped-network.js; Select also answers to Esc and Delete to the Delete key
// (LPN_TOOL_ALT_KEYS); Ctrl+Z is undo(); +/- and = are keyZoom() (ROADMAP Task 682).
$ec_lang['lpn_hotkeys_map_def']='<table class="lpn-notes-table"><tbody><tr><td>0 (သို့) Esc</td><td>ရွေးချယ်ရန်။</td></tr><tr><td>2</td><td>ဆက်စပ်နေရာ ထည့်ရန်။</td></tr><tr><td>3</td><td>ရေကန် ထည့်ရန်။</td></tr><tr><td>4</td><td>ရေတိုက် ထည့်ရန်။</td></tr><tr><td>5</td><td>ပိုက်လိုင်း ထည့်ရန်။</td></tr><tr><td>6</td><td>ရေတင်စက် ထည့်ရန်။</td></tr><tr><td>7</td><td>ဗားလ် ထည့်ရန်။</td></tr><tr><td>8</td><td>ဖောက်သည် ထည့်ရန်။</td></tr><tr><td>9</td><td>စာသား ထည့်ရန်။</td></tr><tr><td>Delete</td><td>ရွေးချယ်ထားသည်ကို ဖျက်ရန်။</td></tr><tr><td>Ctrl+Z</td><td>နောက်ဆုံးပြောင်းလဲမှုကို ပြန်ဖျက်ရန်။</td></tr><tr><td>+ (သို့) =</td><td>ချဲ့ရန်။</td></tr><tr><td>-</td><td>ချုံ့ရန်။</td></tr></tbody></table>';
// The W row of the Map table. Its own key, spliced into the table by Looped-Network.php, because a new row in
// lpn_hotkeys_map_def is new markup that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_zoomwin_def']='<strong>ဇူးမ် ဘောင်</strong> - ထိုနေရာကို ဇူးမ်ဆွဲရန် မြေပုံပေါ်တွင် စတုဂံတစ်ခု ဆွဲပါ။';
// The menu chords (Task 748): Alt+Shift+letter on Windows and Linux, Ctrl+Option on a Mac, and F10.
// Exactly two rows (Tom, 2026-10-03: "show only the Alt+Shift and the F10"); the letters themselves
// are assigned per language by menuMnemonics() and shown on the menus, never listed here.
// A separate block rather than rows in lpn_hotkeys_map_def, because a new row there is new markup
// that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_menu_heading']='မီနူးများ';
$ec_lang['lpn_hotkeys_menu_term']='မီနူး ဖြတ်လမ်းခလုတ်များ';
$ec_lang['lpn_hotkeys_menu_def']='<table class="lpn-notes-table"><tbody><tr><td>Alt+Shift+စာလုံး</td><td>ထိုစာလုံးဖြင့် မီနူးကို ဖွင့်ပါ၊ ထို့နောက် အတန်းတစ်ခု၏ စာလုံးကို နှိပ်၍ ၎င်းကို ရွေးပါ။ ကီးဘုတ် သုံးနေစဉ် စာလုံးများ ပေါ်လာသည်။ Mac တွင် Ctrl+Option ကို သုံးပါ။</td></tr><tr><td>F10</td><td>မီနူးဘားသို့ သွားရန်။</td></tr></tbody></table>';
// The Screenshot keys. A separate block, for the reason given above the menu block.
$ec_lang['lpn_hotkeys_snip_heading']='ဖန်သားပြင်ပုံ';
$ec_lang['lpn_hotkeys_snip_term']='ဖန်သားပြင်ပုံ ကီးဘုတ် အတိုကောက်များ';
$ec_lang['lpn_hotkeys_snip_def']='<table class="lpn-notes-table"><tbody><tr><td>S</td><td><strong>ဖန်သားပြင်ပုံ</strong> ဖွင့်ထားစဉ် ဖြတ်ယူရန်။</td></tr><tr><td>E</td><td>မှတ်သားမြင်ကွင်းတွင် ခဲဖျက်။</td></tr><tr><td>Ctrl+Z, Ctrl+Y</td><td>မှတ်သားမြင်ကွင်းတွင် <strong>ပြန်ဖျက်ရန်</strong>နှင့် ပြန်လုပ်ရန်။</td></tr><tr><td>Esc</td><td>ဖြတ်ယူခြင်းကို <strong>ပယ်ဖျက်ရန်</strong> သို့မဟုတ် ခဲဖျက်မှ ထွက်ရန်။ မှတ်သားမြင်ကွင်းတွင် ဘာမျှ မရေးဆွဲထားလျှင် ပိတ်ရန်။</td></tr></tbody></table>';
// ---- "Something wrong here?" (ROADMAP Tasks 207 and 768) ----
// Two sites, one behaviour -- a standing cell in the map's bottom strip, and the same control inside
// the solver's diagnostic box when one is on screen. The first click opens a box; Send is the second.
// The thank-you must never imply an answer: a reply comes only to somebody who left an address.
$ec_lang['lpn_wrong_btn']='ဤနေရာတွင် တစ်ခုခု မှားနေပါသလား?';
// The standing message's own Hide control. A hidden message leaves the map and waits as the top row of the
// message history (the down-arrow glyph), marked by lpn_msglog_hidden, with lpn_msglog_unhide to bring it back.
$ec_lang['lpn_msglog_hidden']='ဖျောက်ထားသည်';
$ec_lang['lpn_msglog_unhide']='ပြရန်';
$ec_lang['lpn_status_hidden_tip']='ဖျောက်ထားသော မက်ဆေ့ချ်ကို မြေပုံပေါ်တွင် ပြန်ပြပါ။';
// Rewritten for the two-click box (Task 768); TGH's 2026-09-07 wording described one press.
$ec_lang['lpn_wrong_tip']='ဤစာမျက်နှာရှိ အမှားတစ်ခုကို အစီရင်ခံပါ။ ပြဿနာကို ရွေးချယ်ရန်၊ မှတ်ချက်ထည့်ရန်နှင့် အကြောင်းပြန်လိုလျှင် အီးမေးလ်လိပ်စာ ထည့်သွင်းရန် ဘောက်စ်တစ်ခု ပွင့်လာသည်။ အကွက်အားလုံးသည် မဖြည့်လည်းရသည်၊ ပို့ရန်ကို မနှိပ်မချင်း ဘာမျှ မပို့ပါ။';
$ec_lang['lpn_wrong_thanks']='ကျေးဇူးတင်ပါသည်။ သင့်အစီရင်ခံချက်ကို လက်ခံရရှိပြီး။';
// The box "Something wrong here?" opens (ROADMAP Task 768). Every field is optional; Send with
// nothing in it posts only the anonymous tally the button always posted. The four picks are canned
// phrases a visitor may toggle in any combination. lpn_fb_sends must stay true to send-feedback.php
// and to the "Messages you send us" row of privacy.php.
$ec_lang['lpn_fb_intro']='ကြိုတင်ရေးသား စာများ (မဖြစ်မနေမဟုတ်ပါ)။ ပို့ရန်ကို မနှိပ်မချင်း ဘာမျှ မပို့ပါ။';
$ec_lang['lpn_fb_pick_numbers']='ဂဏန်းများ မမှန်ပုံရသည်';
$ec_lang['lpn_fb_pick_broken']='တစ်ခုခု အလုပ်မလုပ်ပါ';
$ec_lang['lpn_fb_pick_wording']='စကားလုံး သို့မဟုတ် ဘာသာပြန်ချက် မှားနေသည်';
$ec_lang['lpn_fb_pick_confusing']='ရှုပ်ထွေးနေသည်';
$ec_lang['lpn_fb_comment']='မှတ်ချက်များ (မဖြစ်မနေမဟုတ်ပါ)';
$ec_lang['lpn_fb_email']='အီးမေးလ် (မဖြစ်မနေမဟုတ်ပါ၊ အကြောင်းပြန်စာ လိုချင်မှသာ)';
$ec_lang['lpn_fb_sends']='ပို့မည့်အရာ - ဤစာမျက်နှာ၏ အမည်၊ သင့်ဘာသာစကား၊ ဆိုက်၏ ဗားရှင်း၊ မြေပုံပေါ်တွင် မက်ဆေ့ချ်ရှိလျှင် ၎င်း၏ ကုဒ်၊ နှင့် သင်ရွေးချယ်ခဲ့သည့် သို့မဟုတ် ရိုက်ထည့်ခဲ့သည့်အရာ။ သင်၏ ပုံဆွဲမှု သို့မဟုတ် ကွန်ရက်ကို ဘယ်တော့မျှ မပို့ပါ။ သင်၏ အီးမေးလ်လိပ်စာကို အကြောင်းပြန်ရန်အတွက်သာ အသုံးပြုသည်။';
$ec_lang['lpn_fb_send']='ပို့ရန်';
$ec_lang['lpn_fb_sending']='ပို့နေသည်…';
$ec_lang['lpn_fb_failed']='ထိုစာ ကျွန်ုပ်တို့ထံ မရောက်ပါ။ သင်ရေးထားသည်များ ဤနေရာတွင် ရှိနေသေးသဖြင့် ထပ်မံကြိုးစားနိုင်သည်။';
$ec_lang['lpn_fb_bad_email']='ထိုအီးမေးလ်လိပ်စာ မမှန်ပုံရပါ။ ပြင်ပါ၊ သို့မဟုတ် အလွတ်ထားပါ။';
$ec_lang['lpn_fb_busy']='လွန်ခဲ့သော မိနစ်အနည်းငယ်အတွင်း မက်ဆေ့ချ်များ အလွန်များစွာ ရောက်ရှိထားသည်။ သင်ရေးထားသည်များ ဤနေရာတွင် ရှိနေသေးသဖြင့် နောက်မှ ထပ်မံကြိုးစားနိုင်သည်။';
$ec_lang['lpn_status_example_opened']='{name} ကို မိတ္တူအဖြစ် ဖွင့်ပြီး။ ဖိုင်၊ တခြားအမည်ဖြင့် သိမ်းရန် ဖြင့် သိမ်းပါ။';
// Stands while the fault stands, rather than expiring like every other notice on the map: it
// reports a page that cannot lay itself out, which is true until a measurement recovers.
$ec_lang['lpn_map_unmeasurable']='ဤစာမျက်နှာသည် ပုံဆွဲနယ်ပယ်၏ အရွယ်အစားကို မဆုံးဖြတ်နိုင်သဖြင့် မြေပုံသည် တွက်ချက်နိုင်ခဲ့သော နောက်ဆုံးမြင်ကွင်းကို ပြသည်။ ဝင်းဒိုးအရွယ်ပြောင်းလျှင် တိုင်းတာမှုကို ထပ်လုပ်သည်။ ဆက်ဖြစ်နေလျှင် စာမျက်နှာတိုင်းတာမှုများကို ပိတ်ဆို့သော ဘရောက်ဇာ တိုးချဲ့ဆော့ဖ်ဝဲ ဖြစ်လေ့ရှိသည်။';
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
$ec_lang['lpn_ex_net1_title']='EPANET Net1၊ အခြေအနေများနှင့် ထိန်းချုပ်မှုများ၊ gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net1_desc']='ပျမ်းမျှနေ့ဖြစ်သော အခြေခံအောက်ရှိ အခြေအနေ လေးခု: Max day (လိုအင် မြှောက်ကိန်း 1.5) နှင့် Peak hour (2.25)၊ တစ်ခုစီတွင် ပိုက်ပေါက်ကွဲမှု ကလေးတစ်ခု ပါသည်။ ကလိုရင်း၊ ရေကန် 1၊ ရေတိုက် 1၊ ရေတင်စက် 1 နှင့် စည်းမျဉ်းအခြေပြု ထိန်းချုပ်မှု နှစ်ခု ပါသော စိတ်ကူးယဉ် EPANET ဥပမာ။ ဂါလံ/မိနစ်၊ ပေနှင့် လက်မ။';
$ec_lang['lpn_ex_net1_si_title']='EPANET Net1၊ အခြေအနေများနှင့် ထိန်းချုပ်မှုများ၊ L/s (SI)';
$ec_lang['lpn_ex_net1_si_desc']='ပျမ်းမျှနေ့ဖြစ်သော အခြေခံအောက်ရှိ အခြေအနေ လေးခု: Max day (လိုအင် မြှောက်ကိန်း 1.5) နှင့် Peak hour (2.25)၊ တစ်ခုစီတွင် ပိုက်ပေါက်ကွဲမှု ကလေးတစ်ခု ပါသည်။ ကလိုရင်း၊ ရေကန် 1၊ ရေတိုက် 1၊ ရေတင်စက် 1 နှင့် စည်းမျဉ်းအခြေပြု ထိန်းချုပ်မှု နှစ်ခု ပါသော စိတ်ကူးယဉ် EPANET ဥပမာ။ လီတာ/စက္ကန့်၊ မီတာနှင့် မီလီမီတာ။';
$ec_lang['lpn_ex_net2_si_title']='EPANET Net2, L/s (SI)';
$ec_lang['lpn_ex_net2_si_desc']='ကွန်နက်တီကတ်ပြည်နယ် ဘရန်ဖို့ဒ်ရှိ EPANET ဥပမာတစ်ခုကို ဂါလံ/မိနစ်၊ ပေနှင့် လက်မမှ ပြောင်းထားသည်: ဆက်စပ်နေရာ 35 ခုနှင့် ရေတိုက် 1 ခု၊ ရေကန်၊ ရေတင်စက်နှင့် ဗားလ် မပါ၊ 2 km နှင့် 4 km ခန့်။ ဓာတ်ပြုမှုမရှိသော ဖလိုရိုက်သည် ရင်းမြစ်တစ်ခုမှ ဝင်သည်။ လီတာ/စက္ကန့်၊ မီတာနှင့် မီလီမီတာ။';
$ec_lang['lpn_ex_net2_title']='EPANET Net2, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net2_desc']='ကွန်နက်တီကတ်ပြည်နယ် ဘရန်ဖို့ဒ်ရှိ EPANET ဥပမာတစ်ခု: ဆက်စပ်နေရာ 35 ခုနှင့် ရေတိုက် 1 ခု၊ ရေကန်၊ ရေတင်စက်နှင့် ဗားလ် မပါ၊ 1 မိုင်နှင့် 2 မိုင်ခန့်။ ဓာတ်ပြုမှုမရှိသော ဖလိုရိုက်သည် ရင်းမြစ်တစ်ခုမှ ဝင်သည်။ ဂါလံ/မိနစ်၊ ပေနှင့် လက်မ။';
$ec_lang['lpn_ex_net3_si_title']='EPANET Net3, L/s (SI)';
$ec_lang['lpn_ex_net3_si_desc']='ကယ်လီဖိုးနီးယားပြည်နယ် နိုဗာတိုရှိ EPANET ဥပမာတစ်ခုကို ဂါလံ/မိနစ်၊ ပေနှင့် လက်မမှ ပြောင်းထားပြီး နောက်ခံတွင် ကမ္ဘာမြေပုံပါသည်: ဆက်စပ်နေရာ 92 ခု၊ ရေတိုက် 3 ခုနှင့် ရေကန် 2 ခု၊ ဗားလ်မပါ၊ 8 km ပတ်လည်ခန့်။ ကန်မှ ရင်းမြစ်လိုက်ခြင်းပါ 24 နာရီ အချိန်ကာလရှည် ပုံတူလည်ပတ်မှု။ လီတာ/စက္ကန့်၊ မီတာနှင့် မီလီမီတာ။';
$ec_lang['lpn_ex_net3_title']='EPANET Net3, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net3_desc']='ကယ်လီဖိုးနီးယားပြည်နယ် နိုဗာတိုရှိ EPANET ဥပမာတစ်ခုတွင် နောက်ခံတွင် ကမ္ဘာမြေပုံပါသည်: ဆက်စပ်နေရာ 92 ခု၊ ရေတိုက် 3 ခုနှင့် ရေကန် 2 ခု၊ ဗားလ်မပါ၊ 5 မိုင် ပတ်လည်ခန့်။ ကန်မှ ရင်းမြစ်လိုက်ခြင်းပါ 24 နာရီ အချိန်ကာလရှည် ပုံတူလည်ပတ်မှု။ ဂါလံ/မိနစ်၊ ပေနှင့် လက်မ။';
$ec_lang['lpn_ex_elm_street_title']='Elm Street Center, gpm (US)';
$ec_lang['lpn_ex_elm_street_desc']='နောက်ခံပုံ၊ ပထဝီအနေအထား မချိတ်ထားပါ။ ဆက်စပ်နေရာ 17 ခု၊ ရေကန် 1 ခုနှင့် ရေတင်စက် 1 ခု။ ဆိုက်အစီအစဉ်ပေါ်တွင် ရေးဆွဲထားပြီး တစ်ချိန်တည်းတွင် အများဆုံးနေ့ လိုအင်အပြင် မီးငြိမ်းသတ်ရေးစီးနှုန်းကိုပါ ဖြေရှင်းထားသော စီးပွားဖြစ် ဆိုက်။ ဂါလံ/မိနစ်၊ ပေနှင့် လက်မ။';
$ec_lang['lpn_tool_undo']='ပြန်ဖျက်ရန်';
$ec_lang['lpn_confirm_example']='ဤလုပ်ဆောင်ချက်သည် ဥပမာကွန်ရက်ကို သင့်တွင်ရှိပြီးသား ကွန်ရက်ထဲသို့ ထည့်သွင်းလိမ့်မည်။ ဆက်လုပ်မလား။';
$ec_lang['lpn_field_diameter']='အချင်း';
$ec_lang['lpn_demand_tip']='ဤအမှတ်တွင် ကွန်ရက်မှ ထုတ်ယူသော ရေစီးနှုန်း။ ဤနေရာမှ ကွန်ရက်ထဲသို့ ရေထည့်သွင်းလိုပါက အနုတ်ဂဏန်းဖြင့် ထည့်ပါ။';
// **THE UNITS STRIP IS TWO GROUPS** (Task 422). The first decides what the numbers in the document
// MEAN, so changing one is a model change and the page asks first; the second is how results are
// read, and changes with no fanfare. Three quantities appear in both because they serve both sides.
// {n} is a whole number.
$ec_lang['lpn_status_reinterpreted']='ယခု {unit} ဟု အဓိပ္ပာယ်ရှိလာသော တန်ဖိုးများ ({n})။ မည်သည့်အရာမျှ ပြန်ရေးထားခြင်း မရှိပါ။';
$ec_lang['lpn_status_converted']='ပြန်ရေးလိုက်သော တန်ဖိုးများ ({n}) ကို {unit} အဖြစ် ပြောင်းထားသည်။';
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
$ec_lang['lpn_units_length']='အရှည်';
// The derived line: degrees for lat/lon, the coordinate system's own unit for an EPSG plane, and
// the length unit for a local grid. A display of what the coordinate system says, never an input.
$ec_lang['lpn_units_mapcoords']='မြေပုံ ကိုဩဒိနိတ်';
$ec_lang['lpn_units_mapcoords_deg']='ဒီဂရီ';
$ec_lang['lpn_units_usft']='US စစ်တမ်း ပေ';
$ec_lang['lpn_units_elevhead']='အမြင့်နှင့် ဖိမြင့်ဆင့်';
// Head loss GRADIENT (headloss/length, dimensionless -- grade or gradePercent, same options as
// mpf_/mphl_'s 'slope' family but lpn_'s own 'gradient' family so it can default to gradePercent)
// alongside the existing total head loss (ROADMAP Task 177, Tom agreed 2026-07-30) -- matches
// mpf_/mphl_'s own friction-slope convention rather than inventing a per-1000-length form.
$ec_lang['lpn_result_gradient']='ဖိမြင့်ဆင့်ဆုံးရှုံးမှု အစောက်';
$ec_lang['lpn_result_gradient_tip']='ဖိမြင့်ဆင့်ဆုံးရှုံးမှုကို ပိုက်၏အလျားနှင့် စားခြင်း။ ဒီဇိုင်းကန့်သတ်ချက် တစ်ခုတည်းနှင့် နှိုင်းယှဉ်ရန် အလျားမတူသော ပိုက်များကို ယှဉ်ရန် အသုံးပြုပါ။';
$ec_lang['lpn_result_water_age']='ရေအသက်';
$ec_lang['lpn_result_water_age_tip']='ဤအမှတ်သို့ ရောက်သော ရေသည် စနစ်ထဲတွင် ကုန်ဆုံးခဲ့သော အချိန်။ စီးဆင်းမှုများ ဆုံသည့်နေရာတွင် ဂဏန်းသည် ရောက်လာသော ရေအသက်များ၏ ရေစီးနှုန်းဖြင့် အလေးချိန်ထားသော ပျမ်းမျှဖြစ်သည်။ ရေတိုက်တွင် ၎င်းသည် ထိန်းထားသော ရေ၏ ပျမ်းမျှအသက်ဖြစ်သဖြင့် ဖြည်းဖြည်းလည်သော ရေတိုက်သည် ကွန်ရက်ထဲတွင် အဟောင်းဆုံးရေကို ထိန်းထားလေ့ရှိသည်။ နှိုင်းယှဉ်ရန် စည်းမျဉ်းကန့်သတ်ချက် မရှိသဖြင့် မော်ဒယ်လုပ်နေသော စနစ်၏ အခြေအနေများနှင့် နှိုင်းယှဉ်၍ အကဲဖြတ်ပါ။';
$ec_lang['lpn_result_source_share']='ရင်းမြစ် ဝေစု';
$ec_lang['lpn_result_source_share_tip']='ဤအမှတ်သို့ ရောက်သော ရေအနက် ခြေရာခံ node မှ လာသော ဝေစု။ ၎င်းသည် ရင်းမြစ်ခြေရာခံခြင်း ခွဲခြမ်းစိတ်ဖြာမှုက အစီရင်ခံသောအရာ ဖြစ်သည်။';
// **THE LINK HALF OF THE THREE QUALITY ANSWERS** (ROADMAP Task 638). EPANET reports a node's own
// value and a LINK's AVERAGE over the water standing in it, so the two are different quantities and
// take different words. Three whole names rather than one name built from a word and a heading: a
// label composed at render time breaks in a gendered, a word-order and a right-to-left language,
// which is the rule in CLAUDE.md under Concept-level label reuse.
$ec_lang['lpn_result_avg_water_age']='ပျမ်းမျှ ရေအသက်';
$ec_lang['lpn_result_avg_source_share']='ပျမ်းမျှ ရင်းမြစ် ဝေစု';
$ec_lang['lpn_result_avg_concentration']='ပျမ်းမျှ ပါဝင်ပမာဏ';
// EPANET's own two link report columns, in EPANET's own words. A friction factor is the
// dimensionless Darcy-Weisbach f the head loss along this link works out to, whichever friction
// method produced the loss, so it has no unit and never crosses one.
$ec_lang['lpn_result_friction_factor']='ပွတ်တိုက်မှုကိန်း';
// **EPANET'S OWN COLUMN NAME, AND THE FIFTH OF ITS LINK REPORT COLUMNS** (ROADMAP Task 652). Not a
// plainer synonym: reaction rate is the term of art an engineer reads on a report, and the number
// shown IS EPANET's own, read off the binary output file it prints that report from. One key and
// no tip beside it, because a link result has no popup row to hang one on -- the two facts a
// reader needs (that it is a MAGNITUDE, and that its unit is the stated concentration per day) are
// carried by the unit mark the legend prints and by dev/water-quality.md until there is a row.
$ec_lang['lpn_result_reaction_rate']='တုံ့ပြန်မှုနှုန်း';
$ec_lang['lpn_result_status']='အနေအထား';
$ec_lang['lpn_result_status_open']='ဖွင့်ထားသည်';
$ec_lang['lpn_result_status_closed']='ပိတ်ထားသည်';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_head_tip']='ဤ node ရှိ ရေ၏ အလားအလာစွမ်းအင်ကို ရေတိုင်အမြင့်အဖြစ် ရေးထားသည်။ ၎င်းသည် ပကတိအမြင့်ဖြစ်ပြီး ဖိအားမှာ gauge တိုင်းတာမှု ဖြစ်သည်။';
// A tank's depth and usable volume (Task 783). Depth is head minus the tank bottom, which is our
// Elevation. Volume is zero at the Lowest water depth, so it is NOT EPANET's tank volume, which also
// counts the water below the lowest water depth (that water is in the mixing volume, it just cannot be drawn down).
$ec_lang['lpn_result_depth']='အနက်';
$ec_lang['lpn_result_depth_tip']='ပြသထားသည့်အချိန်၌ ရေတိုက်ကြမ်းပြင်မှ အပေါ်သို့ တိုင်းတာသော ရေတိုက်ရှိ ရေအနက် - ဖိမြင့်ဆင့်မှ ရေတိုက်အမြင့်ကို နုတ်ထားသည်။';
$ec_lang['lpn_result_tank_volume']='ရရှိနိုင်သော ထုထည်';
$ec_lang['lpn_result_tank_volume_tip']='အနိမ့်ဆုံးရေအနက်အထက်ရှိ ရေထုထည်ဖြစ်သဖြင့် ထိုအနက်တွင် သုည ဖြစ်သည်။ EPANET ရေတိုက်ထုထည်တွင် အနိမ့်ဆုံးရေအနက်အောက်ရှိ ရေလည်း ပါဝင်ပြီး ၎င်းသည် ရောနှောမှုနှင့် ရေအသက်အရွယ်တွင် ရေတွက်သဖြင့် ရေတိုက်အမြင့်သည် ရေတိုက်ကြမ်းပြင်တွင် ရှိနေသည်။';
$ec_lang['lpn_result_pressure']='ဖိအား';
$ec_lang['lpn_result_flow']='ရေစီးနှုန်း';
$ec_lang['lpn_result_velocity']='ရေအလျင်နှုန်း';
$ec_lang['lpn_result_headloss']='ဖိမြင့်ဆင့်ဆုံးရှုံးမှု';
// The three reset controls -- Clear project (toolbar), Restore all settings and Delete all projects
// (Settings panel) -- get THREE tips, not one shared one. The shared version claimed they had to be
// "used together" to reach a first-time-visitor state; that is false (Tom caught it 2026-07-31).
// Settings live INSIDE each project document, so deleting every project deletes every setting too:
// Delete all projects alone is the full reset, exactly as init()'s own comment says. Each tip now
// states only its own scope, so none of them can be wrong about the others -- and no tip quotes
// another button's label, which is the cross-key dependency lpn_empty_hint was fixed for.
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_restore_tip']='ဤပရောဂျက်၏ ဆက်တင်များကိုသာ ပြန်သတ်မှတ်ပါ။ ပုံဆွဲမှုနှင့် အခြားပရောဂျက်များ မပြောင်းပါ။ ဆက်တင်အစုကို ပြန်သုံးရန် ဆက်တင်များသာ ပါသော ပရောဂျက်ဖိုင်တစ်ခု သိမ်းပါ။';
$ec_lang['lpn_reset_all_tip']='ပရောဂျက်အားလုံး၊ နောက်ခံပုံအားလုံး၊ ဆက်တင်အားလုံးနှင့် သင့်ယူနစ်ရွေးချယ်မှုများကို ဖျက်ပြီး ပထမအကြိမ်လာရောက်သူ မြင်ရသည့်အတိုင်း စာမျက်နှာကို ပြန်တင်ပါ။ ဤသည်မှာ အားလုံးကို ရှင်းလင်းပေးသော တစ်ခုတည်းသော ပြန်သတ်မှတ်မှု ဖြစ်သည်။';
// `lpn_tool_clear`, `lpn_tool_clear_tip` and `lpn_confirm_clear` were REMOVED by Task 211 with the
// "Clear project" command itself -- see lpn_edit_delete_network for what replaced it and why.
// Task 263's one-time migration offer. Shown ONCE, on opening a project saved before inputs
// stopped being converted, and never again whatever the answer. Plain text only -- it is built with
// textContent into the dialog body.
$ec_lang['lpn_v2_restore_confirm']='ဤတွက်ချက်ကိရိယာသည် ပရောဂျက်ယူနစ်များနှင့် ထည့်သွင်းချက်များကို ထည့်သွင်းသည့်အတိုင်း သိမ်းသော်လည်း ယခင်က သိမ်းရန် ဂဏန်းများကို SI သို့ ပြောင်းခဲ့သည်။ ဤပရောဂျက်ကို ထိုပြောင်းလဲမှုမတိုင်မီ သိမ်းခဲ့သဖြင့် ၎င်း၏ဂဏန်းများကို SI ဖြင့် သိမ်းထားသည်။ ၎င်းတို့ကို လက်ရှိယူနစ်များသို့ နောက်ဆုံးတစ်ကြိမ် ပြောင်းမလား။ ဆုံးဖြတ်ရန် အထောက်အကူအဖြစ် ပြောင်းလဲမည့် အချင်းအချို့ကို ၎င်းတို့၏ ပြောင်းမီနှင့် ပြောင်းပြီးတန်ဖိုးများနှင့်အတူ ဖော်ပြထားသည် -';
$ec_lang['lpn_v2_restore_yes']='ပြောင်းလဲရန်';
$ec_lang['lpn_v2_restore_never']='မလုပ်ပါနှင့်။ နောက်နောင် ထပ်မမေးပါနှင့်။';
$ec_lang['lpn_v2_restore_no']='လက်ရှိယူနစ်များကို အရင်စစ်ဆေးနိုင်ရန် ပိတ်ပါ';
$ec_lang['lpn_storage_too_new']='ဤပရောဂျက်ကို စာမျက်နှာ၏ ပိုမိုနောက်ပိုင်းဗားရှင်းတစ်ခုက သိမ်းဆည်းခဲ့ခြင်းဖြစ်၍၊ ဤနေရာတွင် ဖွင့်၍မရပါ။';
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
$ec_lang['lpn_tool_file']='ဖိုင်';
$ec_lang['lpn_menu_edit']='တည်းဖြတ်ရန်';
$ec_lang['lpn_menu_insert']='ထည့်သွင်းရန်';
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
$ec_lang['lpn_menu_map']='မြေပုံ';
// The street map behind a geographic project (ROADMAP Task 145). "Street map" rather than
// "basemap": a person who has never used GIS knows what a street map is.
//
// **THE MENU'S OWN HIDE/SHOW ROWS RETIRED 2026-09-22** (Tom: "I think we can retire the Hide/Show
// street map and satellite images rows. Detach and attach provide the same functionality."). Map,
// World map, Attach/Detach is now the on/off switch for every project kind. These two SHOW keys
// stay because the corner teaser (refreshBasemapTeaser()) still uses them for its street/satellite
// swap; lpn_basemap_hide, lpn_basemap_satellite_hide, lpn_basemap_tip and lpn_basemap_satellite_tip
// were deleted with the rows -- nothing else read them.
$ec_lang['lpn_basemap_show']='လမ်းမြေပုံ ပြရန်';
$ec_lang['lpn_basemap_satellite_show']='ဂြိုဟ်တု ပုံရိပ်များ ပြရန်';
$ec_lang['lpn_basemap_topo_show']='မြေအနေအထား မြေပုံ ပြရန်';
// **THE PAIR OF NOUNS IS 'local' and 'georeferenced', LOWER CASE** (Tom's own edit of this block,
// 2026-09-16, dev/tom-coordinate-vocabulary-2026-09-16.md: *"The terms we need to use are
// 'Georeferenced' vs. 'Local or Arbitrary'"*). They replaced 'lat/lon' and 'xy'. Nothing renders
// these two: they are the ONE rendering of each project kind that every other string naming it must
// agree with, inside each language, and dev/scripts/mode_name_check.php reads them for exactly that.
$ec_lang['lpn_geomap']='ပထဝီအညွှန်းတပ်ထားသည်';
$ec_lang['lpn_xymap']='ဒေသန္တရ';
// **ONE ROW FOR UNITS AND COORDINATES** (Task 696, Tom 2026-09-23: *"Combine: 693 and 688 with 696
// as a single wizard"*). The placement steps follow only when the coordinate system changes.
$ec_lang['lpn_file_convert_as']='ပြောင်းလဲရန်…';
// **HIS OWN NAME FOR THE COPY** (Tom, 2026-09-18): the command belongs to the Save as family,
// so its result is a second version of this project and is named the way a second version is.
$ec_lang['lpn_copy_of']='{name} ၏ မိတ္တူ';
// ---- THE CONVERT AS BOX (Task 696) ------------------------------------------------------------
// The three coordinate cases are Tom's own (R-155, 2026-09-22): "EPSG, unnamed (local) georeference,
// and not georeferenced". lat/lon is one EPSG system (EPSG:4326), not a fourth case; EPSG:3857 is a
// projected system in meters since Task 775.
$ec_lang['lpn_convas_title']='ပြောင်းလဲရန်';
$ec_lang['lpn_convas_coordsys_tip']='မိတ္တူကို ပြောင်းလဲမည့် သြဒီနိတ်စနစ်။ ဤပရောဂျက်၏ စနစ်နှင့် ကွဲပြားလျှင် နေရာချထားမှု အဆင့်နှစ်ဆင့် ဆက်လာသည်။ ကမ္ဘာမြေပေါ်နေရာ သတ်မှတ်ပြီးသော ပရောဂျက်အတွက် အဆင့်နှစ်ဆင့်လုံး ပြီးစီးပြီးသား ပွင့်လာ၍ လက်ခံရန် သို့မဟုတ် ပြောင်းလဲရန် အဆင်သင့်ဖြစ်သည်။';
// {crs} is the name the map status strip shows for this project's coordinate system.
$ec_lang['lpn_convas_from']='လက်ရှိ - {crs}';
$ec_lang['lpn_convas_epsg']='EPSG သြဒီနိတ်စနစ်';
$ec_lang['lpn_convas_epsg_tip']='EPSG မှတ်ပုံတင်စာရင်းမှ သြဒီနိတ်စနစ်တစ်ခုကို ရွေးချယ်ပါ။ လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ်ဖြစ်သော WGS 84 (EPSG:4326) သည် အကြံပြုထားသော ရွေးချယ်မှု ဖြစ်သည်။ Web Mercator ဟု အများသိသော WGS 84 / Pseudo-Mercator (EPSG:3857) သည် x နှင့် y ကို မီတာဖြင့် ပေးပြီး ကမ္ဘာ့အီကွေတာမှ ဝေးလေ ၎င်း၏ မြေပုံအကွာအဝေးများသည် မြေပြင်အကွာအဝေးထက် ကျော်လေ ဖြစ်သည်။ ပိုက်လိုင်းအရှည်များကို နှစ်မျိုးလုံးတွင် မြေပြင်အကွာအဝေးအဖြစ် တွက်ချက်သည်။';
$ec_lang['lpn_convas_unnamed']='အမည်မဲ့ (ဒေသန္တရ) ပထဝီအညွှန်း';
$ec_lang['lpn_convas_unnamed_tip']='အရှည် ယူနစ်ဖြင့် ဒေသန္တရ ကိုဩဒိနိတ်များ၊ ကမ္ဘာ့မြေပုံ တွဲထည့်ထားသည်။';
$ec_lang['lpn_convas_none_tip']='အရှည် ယူနစ်ဖြင့် ဒေသန္တရ ကိုဩဒိနိတ်များ၊ ယခုအချိန်တွင် ကမ္ဘာ့မြေပုံ မပါဝင်ပါ။';
$ec_lang['lpn_convas_units_tip']='မိတ္တူကို ပြောင်းလဲမည့် ယူနစ်များ။';
$ec_lang['lpn_convas_round']='ပြောင်းလဲထားသော တန်ဖိုးများကို ရေဖြတ်ရန်';
$ec_lang['lpn_convas_round_tip']='ဤပြောင်းလဲမှုက ပြန်ရေးသော ဂဏန်းများတွင်သာ အသုံးပြုသည့် ရာခိုင်ဆင့်ဖြတ်ရန် အဆင့်။ ယူနစ် မပြောင်းသော တန်ဖိုးများကို ရှိသည့်အတိုင်း ထားသည်။';
$ec_lang['lpn_convas_round_none']='ရေဖြတ်ခြင်း မရှိပါ';
$ec_lang['lpn_convas_round_flow']='လိုအင်နှင့် ရေစီးနှုန်း';
$ec_lang['lpn_convas_label_col']='နောက်ဆက်';
$ec_lang['lpn_convas_label_tip']='မိတ္တူ၏ မြေပုံ အညွှန်းများပေါ်ရှိ ဤတန်ဖိုးနောက်တွင် ထည့်မည့် စာသား၊ \' mm\' (သို့) \' gpm\' ကဲ့သို့။ အထက်တွင် ရွေးချယ်ထားသော ယူနစ်မှ ကြိုတင်ဖြည့်ထားသည်၊ နောက်ဆက် မလိုလျှင် ရှင်းလင်းပါ။';
$ec_lang['lpn_convas_oneway']='ပြန်ပြောင်းခြင်းသည် ဒုတိယပြောင်းလဲမှုတစ်ခုဖြစ်ပြီး ပြန်ဖျက်ခြင်း မဟုတ်ပါ။ ပြောင်းပြီး ပြန်ပြောင်းထားသော ဂဏန်းသည် ထည့်သွင်းခဲ့သည့်အတိုင်း အတိအကျ ပြန်မရနိုင်ပါ။';
$ec_lang['lpn_convas_ok']='ပြောင်းလဲရန်';
// {crs} is the coordinate system's own name, or its code if this build does not know it (Tom,
// 2026-09-25: "What, specifically, is 'that coordinate system'?").
$ec_lang['lpn_convas_no_transform']='{crs} သည် အသုံးပြုနိုင်သော ပရိုဂျက်ရှင် အချက်အလက် မပါသော စာရင်းပါ သြဒီနိတ်စနစ် အနည်းငယ်အနက် တစ်ခု ဖြစ်သောကြောင့်၊ ၎င်းသို့ (သို့) ၎င်းမှ ပြောင်းလဲ၍ မရပါ။ မည်သည့်အရာမျှ မပြောင်းလဲခဲ့ပါ။';
// {name} is the new project's name.
$ec_lang['lpn_convas_done']='ပြောင်းလဲပြီး မိတ္တူသည် {name} ဖြစ်သည်။ မူရင်းပရောဂျက်ကို မပြောင်းလဲထားပါ။';
$ec_lang['lpn_convas_cancelled']='မည်သည့်အရာမျှ မပြောင်းလဲခဲ့ပါ။ မိတ္တူကို ပိတ်လိုက်ပြီး၊ မူရင်းပရောဂျက်ကို မပြောင်းလဲထားပါ။';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_convert_as_tip']='ဤပရောဂျက်ကို တဲ့ဘ်အသစ်သို့ ကူးပြီး မိတ္တူကို သင်ရွေးချယ်သော သြဒီနိတ်စနစ်နှင့် ယူနစ်များသို့ ပြောင်းပါ။ သြဒီနိတ်စနစ် ပြောင်းလဲသောအခါ ကွန်ရက်နောက်ကွယ်ရှိ မြေပုံကို ခန့်မှန်းအားဖြင့် ဇူးမ်လုပ်ပြီး မြေပုံပေါ်တွင် သင့်ကွန်ရက်ကို ပိုမိုတိကျစွာ အတိုင်းအတာချိန်ညှိ၊ လှည့်ရန် ဝစ်ဇတ်တစ်ခုက လမ်းညွှန်သည်။ ဤပရောဂျက်ကို ရှိသည့်အတိုင်း ထားခဲ့သည်။ မည်သည့်အရာမျှ မပြောင်းဘဲ ကမ္ဘာမြေပေါ်နေရာ သတ်မှတ်လိုလျှင် မြေပုံ၊ ကမ္ဘာ့မြေပုံ၊ တွဲထည့်ရန် ကို အစားသုံးပါ။';
// Task 696: a project that already knows where it is (lat/lon, an EPSG coordinate system, or an
// attached world map) opens the placement steps already answered. Tom's own sentence for this case
// from his 2026-09-16 edits, with the step 1 button added because the wizard opens at step 1.
$ec_lang['lpn_georef_answered']='ဤပရောဂျက်ကို ပထဝီအညွှန်း တပ်ထားပြီးသားဖြစ်သောကြောင့်၊ ကွန်ရက်သည် မြေပုံပေါ်တွင် ရှိနေပြီးဖြစ်ပြီး မည်သည့်အရာမျှ မရွှေ့ခဲ့ပါ။ ၎င်းသည် နေရာမှန်တွင် ရှိမရှိ စစ်ဆေးပြီး၊ မော်ဒယ်ကို ဤနေရာတွင် ထားရန် ခလုတ်နှင့် ဤနေရာချထားမှုကို ထားရန် ခလုတ်ကို နှိပ်ပါ။';
$ec_lang['lpn_georef_intro']='မော်ဒယ်ကို ချထားခြင်းတွင် အဆင့်နှစ်ဆင့် ရှိသည်။ အဆင့် ၁ သည် ခန့်မှန်းချက်ဖြစ်သည် - ဆိုက်သည် မော်ဒယ်အောက်တွင် အကြမ်းဖျင်းမှန်သော စကေးဖြင့် ရောက်သည်အထိ နောက်ကွယ်ရှိ မြေပုံကို ရွှေ့ပြီး ဇူးမ်လုပ်စဉ် မော်ဒယ်သည် မျက်နှာပြင်ပေါ်တွင် ပုံသေရှိသည်။ ဤအဆင့်တွင် လှည့်ခြင်း မပါပါ။ အဆင့် ၂ သည် တိကျသည် - မော်ဒယ်ကိုယ်တိုင်ကို ဆွဲ၊ အရွယ်ပြောင်း၊ လှည့်ပါ။ ပရောဂျက်သည် ကမ္ဘာတစ်ခုလုံးမြေပုံပေါ်တွင် စတင်သဖြင့် တည်နေရာကို အရင်ရှာပြီး မော်ဒယ်ကို ဤနေရာတွင် ထားရန် ခလုတ်ကို ရွေးချယ်ပါ။';
$ec_lang['lpn_georef_adjust']='မော်ဒယ်ကို ယခု မြေပုံနှင့် တွဲထားသဖြင့် မြေပုံနှင့်အတူ ရွေ့သည်။ ရွှေ့ရန် မော်ဒယ်ကို ဆွဲပါ၊ အရွယ်ပြောင်းရန် ထောင့်တစ်ခုကို ဆွဲပါ၊ လှည့်ရန် မော်ဒယ်အပေါ်ရှိ စက်ဝိုင်းလက်ကိုင်ကို ဆွဲပါ။ သို့မဟုတ် အောက်တွင် မြေပြင်အကွာအဝေးနှင့် လှည့်ထောင့်ကို ထည့်သွင်းပါ။';
$ec_lang['lpn_georef_step1']='အဆင့် ၂ ခုအနက် ၁ — လျင်မြန်သော';
$ec_lang['lpn_georef_step2']='အဆင့် ၂ ခုအနက် ၂ — တိကျသော';
$ec_lang['lpn_georef_step1_hint']='ပရောဂျက်သည် မျက်နှာပြင်ပေါ်တွင် ပုံသေရှိသည်။ ၎င်းအောက်ရှိ မြေပုံသည် အကြမ်းဖျင်း မှန်ကန်သောတည်နေရာကို အကြမ်းဖျင်း မှန်ကန်သောစကေးဖြင့် ပြသည်အထိ ရွှေ့ပြီး ဇူးမ်လုပ်ကာ မော်ဒယ်ကို ဤနေရာတွင် ထားရန် ခလုတ်ကို ရွေးချယ်ပါ။';
$ec_lang['lpn_georef_detach']='ပြန်ကောက်ရန်';
$ec_lang['lpn_georef_size_prompt']='စီမံကိန်း၏ အရှေ့မှ အနောက်သို့ အကျယ်မှာ ခန့်မှန်းခြေ မည်မျှလဲ။';
// ---- The icon-only toolbar (dev/toolbar-icons.md) ----
$ec_lang['lpn_tool_add_chain_tip']='ဆက်စပ်နေရာများနှင့် ပိုက်လိုင်းများကို ဆက်တိုက် ချိတ်ရန် - ဆက်စပ်နေရာတစ်ခု ထည့်ရန် မြေပုံပေါ်တွင် အမှတ်တစ်ခု သတ်မှတ်ပါ၊ ထို့နောက် ပိုက်လိုင်းတစ်ခုနှင့် ဆက်စပ်နေရာတစ်ခု ထည့်ရန် နောက်အမှတ်တစ်ခုစီကို သတ်မှတ်ပါ။ ရှိပြီးသား အမှတ်တစ်ခု (node) ကို သတ်မှတ်၍ ၎င်းမှ ဆက်လက်နိုင်သည်။ ဆက်တိုက်ကို အဆုံးသတ်ရန် Escape နှိပ်ပါ။';
// The Shape tool (Task 779). The word is Tom's: "we call it a 'Shape'".
$ec_lang['lpn_tool_add_shape']='ရေးဆွဲပုံ';
$ec_lang['lpn_tool_add_shape_tip']='မြေပုံပေါ်တွင် အမှတ်၊ polyline (သို့) ပိုလီဂွန် ရေးဆွဲပါ။ ရေးဆွဲပုံသည် မှတ်ချက်ဖြစ်ပြီး ကွန်ရက်၏ အစိတ်အပိုင်း မဟုတ်ပါ။ အမှတ်တစ်ခုစီကို သတ်မှတ်ပါ၊ ထို့နောက် အပြီးသတ်ရန် နောက်ဆုံးအမှတ်ကို ထပ်မံသတ်မှတ်ပါ၊ Enter နှိပ်ပါ (သို့) ညာဘက်ကလစ်နှိပ်ပါ။ ရေးဆွဲပုံကို ပိုလီဂွန်အဖြစ် ပိတ်ရန် ပထမအမှတ်ကို ထပ်မံသတ်မှတ်ပါ။';
// Edited by TGH 2026-09-07; the Shift sentence rewritten 2026-09-08 on his ruling that Shift keeps
// the selection and toggles what the shape catches (it used to say "add").
$ec_lang['lpn_tool_area_tip']='ဧရိယာရွေးချယ်ခြင်း - ဘောင်/ဘောင်ဝိုင်း/ပိုလီဂွန်။';
$ec_lang['lpn_area_selected']='{n} ခု ရွေးချယ်ထားသည်။';
// Edited by TGH 2026-09-07
$ec_lang['lpn_area_none']='ထိုဧရိယာတွင် မည်သည့်အရာမျှ မတွေ့ပါ။';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_vertices_tip']='ပိုက်လိုင်းအကွေ့မှတ်များ ထည့်ပြီး ဖယ်ပါ။ အကွေ့မှတ်ထည့်ရန် ပိုက်လိုင်းပေါ်ရှိ အမှတ်တစ်ခု သတ်မှတ်ပါ၊ ဖယ်ရန် အကွေ့မှတ်ကို ရွေးချယ်ပါ၊ ရွှေ့ရန် အကွေ့မှတ်ကို ဆွဲပါ။ အကွေ့မှတ်သည် အလိုအလျောက်အရှည်ကို ပြောင်းသော်လည်း ဒေသဆိုင်ရာ ဆုံးရှုံးမှုများကို မထည့်၊ မပြောင်းပါ။';
$ec_lang['lpn_tool_undo_tip']='ပြန်ဖျက်မှတ်တမ်းအရှည် = လုပ်ဆောင်ချက် ၂၀';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_zoom_extent_tip']='ကွန်ရက်တစ်ခုလုံးကို မြေပုံဝင်းဒိုးတွင် ဆန့်ညီစေပါ။ ဆွဲလိုက်သော လေးထောင့်ကွက်သို့ ချဲ့လိုလျှင် W ကို နှိပ်ပါ၊ (သို့) ပုံလုံးပြရန် ကိရိယာဘားခလုတ်၏ ထောင့်ရှိ တြိဂံငယ်ကို ရွေးချယ်ပါ။ မြေပုံ၏ ညာဘက်အပေါ်ရှိ ချဲ့ချုံ့ခလုတ်များကိုလည်း ကြည့်ပါ။';
$ec_lang['lpn_tool_zoom_selection_tip']='ရွေးထားသော အစိတ်အပိုင်းများသည် မြေပုံဝင်းဒိုးကို ပြည့်စေရန် မြေပုံကို ဇူးမ်ဝင်ပါ။ အစိတ်အပိုင်း တစ်ခု သို့မဟုတ် ပိုများကို ဦးစွာ ရွေးချယ်ပါ။';
$ec_lang['lpn_tool_zoom_window_tip']='ထောင့်များကို သတ်မှတ်ပါ သို့မဟုတ် လေးထောင့်တစ်ခု ဆွဲပါ။ ပုံလုံးပြရန်အတွက် ထပ်နှိပ်ပါ။';
// Tom's wording, 2026-09-25.
// Tom's wording, 2026-09-25.
// Edited by TGH 2026-09-07
$ec_lang['lpn_find_menu_tip']='ရိုးရှင်းသော သို့မဟုတ် ရှုပ်ထွေးသော ရှာဖွေခြင်းနှင့် အစားထိုးခြင်း';
// **"Toolbar"** (Tom renamed it from "Toolbar key" to "Toolbar" on 2026-09-30).
// The row is not a second toolbar and not a repeat of one -- it is the LEGEND for an icon-only
// strip, derived from toolbarIconIndex, and on a touch screen it is the only way to read the
// strip at all without a deliberate press-and-hold. The row earns its place.
$ec_lang['lpn_help_icons']='ကိရိယာဘား';
// ---- The right panel: Visibility ----
$ec_lang['lpn_pane_right_toggle']='မြင်နိုင်မှု';
$ec_lang['lpn_color_legend_open_tip']='အရောင်ဆက်တင်များကို ဖွင့်၍ ဤအရောင်များကို ပြောင်းရန် နှိပ်ပါ။';
$ec_lang['lpn_color_node_field']='အမှတ်များကို ဤအရာအလိုက် အရောင်ခြယ်ရန်';
$ec_lang['lpn_color_link_field']='မျဉ်းများကို ဤအရာအလိုက် အရောင်ခြယ်ရန်';
$ec_lang['lpn_color_ramp_sequential']='အဆင့်ဆင့်';
$ec_lang['lpn_color_ramp_diverging']='ကွဲထွက်';
// The ramp picker (ROADMAP Tasks 427 and 429). The RAMPS themselves carry no names on screen --
// the picker is pictures -- so the only strings here are the family headings, the controls beside
// them, and the three ways a typed range limit can be refused.
$ec_lang['lpn_settings_color_classes']='အပိုင်းအခြား အရေအတွက်';
// "Data classification method", the trade's own term -- ArcGIS Pro's help page is titled
// "Data classification methods" and QGIS calls the act "Classify"; quantile, natural breaks
// (Jenks) and equal interval are all named there. "Range allocation" was our own coinage and
// appears in none of the reference tools. Tom, 2026-08-19: "Don't drop the 'method'. That's the
// point of this control." -- the dropdown holds METHODS, and the noun alone would name the result.
$ec_lang['lpn_color_mode']='အပိုင်းအခြား ခွဲဝေမှု';
$ec_lang['lpn_color_ranges_note']='အောက်ပါ နယ်နိမိတ်များကို သတ်မှတ်လိုက်ပြီးနောက် ပြောင်းလို့မရပါ - ၎င်းတို့သည် အဖြေများ ပြောင်းလဲသည်နှင့်အမျှ လိုက်၍ မပြောင်းပါ။ အထက်ရှိ ဒေတာခွဲခြားနည်းလမ်း တစ်ခုကို ရွေးချယ်ခြင်းက စနစ်၏ လက်ရှိအခြေအနေမှ နယ်နိမိတ်များကို သတ်မှတ်ပေးသည်။ တန်ဖိုးတစ်ခုကို ကိုယ်တိုင် ပြောင်းလိုက်ပါက အထက်ရှိ နည်းလမ်းသည် ကိုယ်တိုင် သတ်မှတ်ရန် သို့ ပြောင်းသွားပါလိမ့်မည်။';
$ec_lang['lpn_color_criterion_note']='ဤနည်းလမ်းသည် နယ်နိမိတ်များကို ဒီဇိုင်း စံနှုန်းတစ်ခုမှ ယူသောကြောင့် ဤနည်းလမ်းကို ရွေးချယ်ထားစဉ် အရောင်အရေအတွက်သည် ပုံသေဖြစ်သည်။';
$ec_lang['lpn_color_break_number']='နယ်နိမိတ်သည် ဂဏန်းတစ်ခု ဖြစ်ရမည်။ မြေပုံ မပြောင်းလဲပါ။';
$ec_lang['lpn_color_break_order']='နယ်နိမိတ်တစ်ခုစီသည် ၎င်းရှေ့ရှိ တစ်ခုထက် ပိုကြီးရမည်။ မြေပုံ မပြောင်းလဲပါ။';
$ec_lang['lpn_color_break_count']='အရောင်အရေအတွက်ထက် နယ်နိမိတ် တစ်ခုနည်းရမည်။ မြေပုံ မပြောင်းလဲပါ။';
$ec_lang['lpn_color_ramp_qualitative']='အမျိုးအစားခွဲ';
$ec_lang['lpn_color_ramp_rainbow']='သက်တံရောင်';
$ec_lang['lpn_color_ramp_rainbow_eg']='EPANET နှင့် တူညီသည်';
$ec_lang['lpn_color_example_material']='ပစ္စည်းအမျိုးအစား';
$ec_lang['lpn_color_ramp_ylgnbu']='အဝါမှ အပြာသို့';
$ec_lang['lpn_color_ramp_rdylbu']='အနီမှ အပြာသို့၊ အဝါကိုဖြတ်၍';
$ec_lang['lpn_georef_drop']='မော်ဒယ်ကို ဤနေရာတွင် ထားရန်';
$ec_lang['lpn_georef_finish']='ဤနေရာချထားမှုကို ထားရှိရန်';
$ec_lang['lpn_georef_scale']='ပုံဆွဲယူနစ်တစ်ခုလျှင် မြေပေါ်အကွာအဝေး';
// Edited by TGH 2026-09-07
// R-219 (Tom, 2026-09-24, answering R-190): the sentence that replaces the retired "These are
// already lat/lon" button -- typing 1 here reaches the same result the button used to, for a file
// whose own numbers should be used unchanged.
$ec_lang['lpn_georef_scale_tip']='အလိုအလျောက် တွက်ချက်သည်။ ပြောင်းလိုလျှင် တည်းဖြတ်ပါ။ ဖိုင်သြဒီနိတ်များကို မြေပြင်အကွာအဝေးအဖြစ် မပြောင်းဘဲ သုံးရန် 1 ထည့်ပါ၊ ဥပမာ သြဒီနိတ်စနစ် မရှိသော ဖိုင်အတွက်။';
$ec_lang['lpn_georef_rotation']='နာရီလက်တံပြောင်းပြန် လှည့်ရန် (ဒီဂရီ)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_rotation_tip']='မော်ဒယ်တစ်ခုလုံးကို နာရီလက်တံပြောင်းပြန် လှည့်ခြင်း၊ သြဒီနိတ်စနစ်အသစ်နှင့် ကိုက်ညီစေရန်။';
// Tom's own wording for these two, from his 2026-09-16 edits (dev/tom-coordinate-vocabulary-2026-09-16.md):
// the wizard now ends on whichever coordinate system File, Convert as chose, not always lat/lon.
$ec_lang['lpn_georef_confirm']='မော်ဒယ်ကို မြေပုံပေါ်ရှိ ဤနေရာတွင် ထားမလား။ အစိတ်အပိုင်းများကို နောက်မှ တစ်ခုချင်း ဆွဲရွှေ့နိုင်သေးသည်။ ဆက်လုပ်လျှင် သြဒီနိတ်အားလုံးကို တစ်ပြိုင်နက် ပြောင်းလဲသည်။ ယခင်သြဒီနိတ်များ ပြန်ရရန် ဤပရောဂျက်ကို မသိမ်းဘဲ ပိတ်ပြီး မူလပရောဂျက်ကို ဖွင့်ပါ။';
$ec_lang['lpn_georef_done']='ယခု ၎င်းသည် lat/lon ပရောဂျက် ဖြစ်သွားပါပြီ။ မည်သည့်အစိတ်အပိုင်းကိုမဆို ၎င်း၏ အမှန်တကယ် တည်နေရာအနီးသို့ ရွှေ့ရန် ဆွဲပါ။';
$ec_lang['lpn_georef_backdrop_unrotated']='နောက်ခံပုံသည် မော်ဒယ်နှင့်အတူ ရွှေ့ပြီး အရွယ်အစား ပြောင်းခဲ့သော်လည်း၊ လှည့်၍မရခဲ့ပါ။ ချိန်ညှိရန် မြေပုံ၊ နောက်ခံပုံ၊ ရွှေ့ရန် ကို အသုံးပြုပါ။';
$ec_lang['lpn_georef_empty']='ထိုဖိုင်တွင် ကွန်ရက် မပါဝင်သောကြောင့်၊ ချထားစရာ မရှိပါ။';
$ec_lang['lpn_georef_unavailable']='နေရာချထားရေး ကိရိယာ ဖွင့်၍မရပါ။ စာမျက်နှာကို ပြန်ဖွင့်ပြီး ထပ်ကြိုးစားပါ။';
// Switching projects while a model is being placed corrupted BOTH of them (Tom, 2026-09-08),
// so the strip refuses and says which two commands end the wizard.
$ec_lang['lpn_georef_tab_locked']='ပရောဂျက်မပြောင်းမီ ဤနေရာချထားမှုကို ထားရှိရန် ခလုတ်ဖြင့် ပြောင်းလဲမှုကို အပြီးသတ်ပါ၊ သို့မဟုတ် ပယ်ဖျက်ရန် ကို ရွေးပါ။ နေရာချထားမှုသည် ဤပရောဂျက်တွင်သာ သက်ရောက်သည်။';
// Saving during the wizard writes a document whose coordinates are half moved, so Save takes the
// same refusal (Tom, 2026-09-08: *"Maybe the Save button should be disabled for consistency."*).
// Its own sentence rather than the one above: the two commands that end the wizard are the same,
// and "before you switch projects" is not true of a save.
$ec_lang['lpn_georef_save_locked']='သိမ်းဆည်းခြင်း မပြုလုပ်မီ "ဤနေရာချထားမှုကို ထားရှိရန်" ခလုတ်ဖြင့် နေရာချထားမှုကို အပြီးသတ်ပါ၊ (သို့) Cancel ကို နှိပ်ပါ။ ပရောဂျက်ကို ဆက်လက် နေရာချထားနေဆဲဖြစ်၍၊ မျက်နှာပြင်ပေါ်ရှိအရာသည် ဖိုင်ထဲသို့ ရေးသွင်းမည့်အရာနှင့် မတူသေးပါ။';
$ec_lang['lpn_goto_menu']='လတ်တီကျုဒ်နှင့် လောင်ဂျီတွဒ်သို့ သွားရန်…';
// Edited by TGH 2026-09-07
// **TOM'S OWN TWO SENTENCES, 2026-09-08**, replacing a longer pair and an explanation he struck:
// *"The tip clarification is pointless IMO because nobody thinks that a single number is a
// lat/lon."* The parser accepts `38,122` and `38.122` as a pair on his ruling of the same day; the
// examples in lpn_goto_bad show all three shapes, which is where somebody whose last attempt failed
// is actually reading.
$ec_lang['lpn_goto_prompt']='လတ်တီကျုဒ်နှင့် လောင်ဂျီတွဒ်၊ ထိုအစီအစဉ်အတိုင်း';
$ec_lang['lpn_goto_bad']='ထိုသည် လတ်တီကျုဒ်တစ်ခုနှင့် လောင်ဂျီတွဒ်တစ်ခု မဟုတ်ပါ။ 38 -122 ကဲ့သို့ ကြားတွင် space ခြားပြီး ထပ်ကြိုးစားပါ။';
$ec_lang['lpn_georef_goto']='သွားရန်…';
$ec_lang['lpn_georef_twopt']='အသိအမှတ် နေရာနှစ်ခုကို အသုံးပြုရန်';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_twopt_tip']='ပုံပေါ်ရှိ အမှတ်နှစ်ခု၏ အမှန်တကယ် လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ်ကို သိလျှင် မော်ဒယ်ကို အတိအကျ ချထားပါ။ တစ်ခုကို သတ်မှတ်ပြီး ၎င်း၏ လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ်ကို ထည့်သွင်းပါ၊ ထို့နောက် ဒုတိယအမှတ်အတွက် ထိုနည်းတူ လုပ်ပါ။ တည်နေရာ၊ စကေးနှင့် လှည့်ထောင့်ကို ထိုအမှတ်နှစ်ခုမှ တွက်ချက်သည်။ ပယ်ဖျက်ရန် ထပ်မံနှိပ်ပါ၊ သို့မဟုတ် Esc နှိပ်ပါ။';
$ec_lang['lpn_georef_twopt_pick1']='လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ် သိသော ပုံပေါ်ရှိ အမှတ်တစ်ခုကို သတ်မှတ်ပါ။';
$ec_lang['lpn_georef_twopt_pick2']='ယခု သိထားသော ဒုတိယအမှတ်ကို ပထမအမှတ်မှ တတ်နိုင်သမျှ ဝေးဝေးတွင် သတ်မှတ်ပါ။';
$ec_lang['lpn_georef_twopt_same']='ထိုအမှတ်သည် သင် ပထမဆုံး ရွေးထားသော အမှတ် ဖြစ်သည်။ တခြားတစ်ခုကို ရွေးပါ။';
$ec_lang['lpn_georef_twopt_done']='မော်ဒယ်ကို ထည့်သွင်းထားသော အမှတ်နှစ်ခုပေါ်တွင် ယခု ချထားပြီး။ စစ်ဆေးပြီး ဤနေရာချထားမှုကို ထားရှိရန် ခလုတ်ကို ရွေးချယ်ပါ။';

// ---- The bottom pane (ROADMAP Task 434) ----
// One panel below the map, holding a tab for each thing that is read while the map is edited: the
// profile first, tables later. The toggle is on the toolbar because it is the strip a reader
// scans for "what else can this page show me".
$ec_lang['lpn_pane_toggle']='အောက်ခံ ဘောင်';
$ec_lang['lpn_pane_toggle_tip']='မြေပုံအောက်ရှိ ဘောင်ကို ပြပါ သို့မဟုတ် ဖျောက်ပါ။ ၎င်းတွင် အစိတ်အပိုင်းအမျိုးအစားတစ်ခုစီအတွက် ဇယားနှင့် ဂရပ်များ ပါသည်။';
$ec_lang['lpn_pane_resize']='ဘောင်ကို အမြင့်ချဲ့ရန် (သို့) လျှော့ရန် ဆွဲပါ';
$ec_lang['lpn_pane_tab_junctions']='ဆက်စပ်နေရာများ';
$ec_lang['lpn_pane_tab_reservoirs']='ရေကန်များ';
$ec_lang['lpn_pane_tab_tanks']='ရေတိုက်များ';
$ec_lang['lpn_pane_tab_pipes']='ပိုက်လိုင်းများ';
$ec_lang['lpn_pane_tab_pumps']='ရေတင်စက်များ';
$ec_lang['lpn_pane_tab_valves']='ဗားလ်များ';
$ec_lang['lpn_pane_tab_tip']='အစိတ်အပိုင်းများကို spreadsheet ကဲ့သို့ ဇယားအဖြစ် တည်းဖြတ်ပါ။ ရလဒ်ကော်လံများကို တည်းဖြတ်၍ မရပါ။ ကီးဘုတ်အတိုကောက်များအတွက် အကူအညီ၊ မှတ်ချက်များ ကို ကြည့်ပါ။';
$ec_lang['lpn_pane_popout']='ဘောက်စ်တစ်ခုတွင် ဖွင့်ရန်';
$ec_lang['lpn_pane_none']='ဤကွန်ရက်တွင် ၎င်းတို့ မရှိသေးပါ။';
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
$ec_lang['lpn_pane_text_attached']='ချိတ်ဆက်ထားသည်';
$ec_lang['lpn_pane_not_used']='အသုံးမပြုပါ';
// What a filtered table says above its rows, so hidden rows always have a visible cause. {q} is the
// query line, {n} how many rows are showing and {all} how many the table holds unfiltered.
$ec_lang['lpn_pane_filter_note']='{q} ဖြင့် စစ်ထုတ်ထားသည်။ {all} အနက် {n} ခု ပြသနေသည်။';
$ec_lang['lpn_pane_filter_clear']='အားလုံး ပြရန်';
// Added to the filtered table's line (Task 738): rows edited since Filter in table was pressed stay
// in the table even when they no longer match, dimmed and marked, until it is pressed again. {n} is
// how many. Worded as a label and a count so no plural form is needed.
$ec_lang['lpn_pane_filter_stale']='ကိုက်ညီမှု မရှိတော့သော အတန်းများ - {n}။';
// Not lpn_pane_none: the network may be full of pipes and none of them match the filter, which is a
// different fact and the one the reader needs.
$ec_lang['lpn_pane_filter_none']='ဤဇယားတွင် စစ်ထုတ်မှုနှင့် ကိုက်ညီသော အရာ တစ်ခုမျှ မရှိပါ။';
// Selection only (Task 757): the Tables pane filtered to what is selected on the map. Parallel to
// lpn_pane_filter_note. The line names the Find filter too when both are on.
$ec_lang['lpn_pane_filter_sel_note']='ရွေးချယ်ထားသည်များသာ။ {all} ထဲမှ {n} ခု ပြထားသည်။';
$ec_lang['lpn_pane_filter_sel_and']='{q} ဖြင့် စစ်ထုတ်ထားပြီး ရွေးချယ်ထားသည်များသာ။ {all} ထဲမှ {n} ခု ပြထားသည်။';
$ec_lang['lpn_pane_filter_sel_none']='ရွေးချယ်ထားသော အစိတ်အပိုင်းများထဲမှ မည်သည့်အရာမျှ ဤဇယားထဲတွင် မပါပါ။';
$ec_lang['lpn_pane_sel_only']='ရွေးချယ်ထားသည်များသာ';
$ec_lang['lpn_pane_sel_only_none']='မည်သည့်အစိတ်အပိုင်းမျှ မရွေးချယ်ထားပါ။ အရင်ဆုံး မြေပုံပေါ်တွင် အစိတ်အပိုင်းများကို ရွေးချယ်ပါ။';
// Show scenarios (Tom, 2026-10-05): the table's cell menu switch that lists every asset once per
// scenario, with a Scenario column after ID.
$ec_lang['lpn_pane_scn_show']='အခြေအနေများ ပြရန်';
// Two switches on the cell menu while Show scenarios is on (Tom, 2026-10-07): keep only the rows whose
// scenario holds a value of its own in this table, and keep only the open scenario's rows.
$ec_lang['lpn_pane_scn_ov_only']='ကိုယ်ပိုင်တန်ဖိုးများသာ';
$ec_lang['lpn_pane_scn_cur_only']='လက်ရှိ အခြေအနေသာ';
$ec_lang['lpn_pane_inactive_show']='အသက်မဝင်သော ဆက်သွယ်ပုံများ ပါဝင်ရန်';
// The line above a table while either switch is on, beside the filter's own Show all. {filters} is one
// or both of the two switch names, joined by a comma; {n} the rows showing, {all} the rows without them.
$ec_lang['lpn_pane_scn_filter_note']='{filters}။ {all} ခုမှ {n} ခု ပြထားသည်။';
// The cell menu's item that removes the selected cells' scenario overrides, so each reads what its
// scenario inherits (Tom, 2026-10-06). Greyed when no selected cell holds one.
$ec_lang['lpn_ovm_child_ask']='ကလေး အခြေအနေများ၏ ကိုယ်ပိုင်တန်ဖိုးများ ({n} စုစုပေါင်း) ကို ဖယ်ရှားမလား။';
$ec_lang['lpn_ovm_child_tip']='ကလေး အခြေအနေများက ဤတန်ဖိုးကို ကိုယ်ပိုင်သတ်မှတ်ထားသည် ({n} စုစုပေါင်း)။ ၎င်းတို့၏ ကိုယ်ပိုင်တန်ဖိုးများကို ဖယ်ရှားရန် နှိပ်ပါ။';
$ec_lang['lpn_ovm_dot_clear']='ဖယ်ရှားရန် နှိပ်ပါ။';
$ec_lang['lpn_ovm_dot_set']='ဆက်ခံထားသည်။ ပြထားသောတန်ဖိုးကို ထိန်းထားပြီး ဤအခြေအနေတွင် ကိုယ်ပိုင်တန်ဖိုးအဖြစ် သတ်မှတ်ရန် နှိပ်ပါ။';
$ec_lang['lpn_pane_clear_override']='ကိုယ်ပိုင်တန်ဖိုး ဖယ်ရှားရန်';
// The tip on a table cell holding a value set in its row's scenario (Tom, 2026-10-06: "Demand alt.:
// Max day"). {category} is an lpn_alt_cat_* name; {alternative} is the alternative's name, which
// in Basic mode is its scenario's.
$ec_lang['lpn_pane_scn_alt_tip']='{category} အစားထိုး - {alternative}';
// The pin beside the ID in the first column. The ID itself was this control until 2026-09-19,
// underlined and turning link blue; the ID is an ordinary editable cell now and this is the way
// back to the map. It is the button's ONLY name, the button having no text, so it is both the tip
// and what a screen reader says, with the ID read after it.
$ec_lang['lpn_pane_goto_tip']='ဇူးမ်ပြီး ရွေးချယ်ရန်';
$ec_lang['lpn_goto_on_map']='မြေပုံပေါ်တွင် ပြရန်';
$ec_lang['lpn_pane_select_on_map']='မြေပုံပေါ်တွင် ရွေးချယ်ရန်';
$ec_lang['lpn_pane_unselect_on_map']='မြေပုံပေါ်တွင် ရွေးချယ်မှု ပယ်ဖျက်ရန်';
$ec_lang['lpn_pane_print']='ဇယားကို ပုံနှိပ်ရန်';
// Tom, 2026-10-06. Copy with headings puts the heading line, unit included, above the selected cells; plain
// Copy never does. The two Export rows download the whole table as shown.
$ec_lang['lpn_pane_copy_heads']='ကော်လံခေါင်းစဉ်များနှင့်အတူ ကူးယူရန်';
// Tom, 2026-10-07. File, Export to, ODS/XLSX/CSV file: a box asking which tables and which scenarios.
// {format} is ODS, XLSX or CSV, the file format's own name, never translated.
$ec_lang['lpn_export_table_title']='{format} သို့ ထုတ်ယူရန်';
$ec_lang['lpn_export_table_current']='လက်ရှိ';
$ec_lang['lpn_export_table_all']='အားလုံး';
$ec_lang['lpn_export_table_go']='ထုတ်ယူရန်';
$ec_lang['lpn_export_table_scn_note']='နောက်ဆုံး တွက်ချက်ထားသော အခြေအနေအတွက်သာ ရလဒ်များကို ထုတ်ယူသည်။';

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
$ec_lang['lpn_menu_project']='ရေ';
// THE ONE MENU-BAR ITEM WITH A TIP (Task 499.02). The other five are the words every application
// uses; this one is ours, and the tip says what a person gains by opening it. **The value is TOM'S
// OWN FINAL WORDING, 2026-08-24, and it is set verbatim** -- an earlier draft added "under the map"
// to his sentence, which was both an edit he did not make and factually wrong: the transport sits in
// the TOOLBAR, above the map. Do not qualify this sentence again. The rule it states is in
// dev/looped-network-calculator-scope.md: every command lives in the menu bar, the transport is the
// one exception, and it is exempt because it is a position in a run rather than a command.
$ec_lang['lpn_menu_project_tip']='ရေကွန်ရက် မော်ဒယ်ပြုလုပ်ခြင်းနှင့် သက်ဆိုင်သမျှ (လှုပ်ရှားပုံ ဖွင့်ထိန်းချုပ်မှုများ မှလွဲ၍)';
$ec_lang['lpn_tables_menu']='ဇယားများ';
// Water > Morph (Task 781; Tom, 2026-10-14: *"I like the term 'Morph' (Transform) for this feature"*;
// first built as Change type, Tom, 2026-10-05: *"It would be nice to provide a tool under Water or Tables
// to Change node type for any asset, where if it has information that can't be ported to the new
// type, we alert and ask."*). The fly-out reuses lpn_tool_add_junction/_reservoir/_tank. The box it
// asks in lists one line per value lost: {id} is the asset's ID, {property} a field label the
// popup already uses, {value} the number or name with its unit, {scenario} a scenario's name.
// dev/asset-type.md.
$ec_lang['lpn_morph_menu']='အမျိုးအစား ပြောင်းရန်';
$ec_lang['lpn_morph_tip']='ရွေးချယ်ထားသော node များကို ဆက်စပ်နေရာ၊ ရေကန် သို့မဟုတ် ရေတိုက်အဖြစ်၊ သို့မဟုတ် ရွေးချယ်ထားသော မျဉ်းများကို ပိုက်လိုင်း၊ ရေတင်စက် သို့မဟုတ် ဗားလ်အဖြစ် ပြောင်းပါ။ တစ်ခုစီသည် ၎င်း၏ ID၊ တည်နေရာ၊ ချိတ်ဆက်မှုများနှင့် အမျိုးအစားအသစ်တွင်လည်း ရှိသော တန်ဖိုးအားလုံးကို ဆက်ထားသည်။ အခြေခံတွင် အစိတ်အပိုင်း ကိုယ်တိုင်ကို ပြောင်းပြီး တန်ဖိုးတစ်ခုခု ဆုံးရှုံးမည်ဆိုပါက အရင်မေးသည်။ အခြားမည်သည့်အခြေအနေတွင်မဆို အမျိုးအစားအသစ်သည် ထိုအခြေအနေတစ်ခုတည်းတွင် ကိုယ်ပိုင်တန်ဖိုး ဖြစ်ပြီး အမျိုးအစားအသစ်တွင်သာ ရှိသော တန်ဖိုးများသည် ဆက်တင်များ > အစိတ်အပိုင်းများ > ဖန်တီးစဉ် တန်ဖိုးများ မှ စတင်သည်။';
$ec_lang['lpn_morph_ok']='ပြောင်းရန်';
// {ids} lists the selected assets of the other kind (nodes when a link type was chosen, and links
// when a node type was chosen), separated by commas.
$ec_lang['lpn_morph_other_kind']='နေရာတစ်ခုကို အခြားနေရာအမျိုးအစားသို့သာ ပြောင်းနိုင်ပြီး မျဉ်းတစ်ခုကို အခြားမျဉ်းအမျိုးအစားသို့သာ ပြောင်းနိုင်သည်။ မပြောင်းခဲ့သည်များ - {ids}';
// The Properties row shown where a scenario morphs the asset (Task 781): the type it is in this
// scenario, beside the override marker.
$ec_lang['lpn_field_type_tip']='အမျိုးအစား ပြောင်းရန် ဖြင့် သတ်မှတ်ထားသည့် ဤအခြေအနေတွင် ဤအစိတ်အပိုင်း၏ အမျိုးအစား။ မိဘ အခြေအနေ၏ အမျိုးအစားကို သုံးရန် ကိုယ်ပိုင်တန်ဖိုးကို ဖယ်ရှားပါ။';
$ec_lang['lpn_change_type_lost']='ဤတန်ဖိုးများ ဆုံးရှုံးမည်။';
// The key to the lines under it (Tom, 2026-10-06: *"Provide a key for the loss report. 'ID: Lost entry'."*).
$ec_lang['lpn_change_type_key']='တစ်ကြောင်းချင်းစီ - ID - ဆုံးရှုံးမည့် ဂုဏ်သတ္တိနှင့် တန်ဖိုး';
$ec_lang['lpn_change_type_line']='{id}: {property} {value}';
$ec_lang['lpn_change_type_line_scenario']='{id}: {property} {value}၊ အခြေအနေ {scenario} တွင်';
$ec_lang['lpn_change_type_line_alternative']='{id}: {property} {value}၊ အစားထိုးရွေးချယ်မှု {alternative} တွင်';
$ec_lang['lpn_change_type_more']='နောက်ထပ် {n} ခု။';
// Heads the lines a tank-to-reservoir or reservoir-to-tank change states rather than loses: the
// water surface is carried, so the new head or water depth is listed with its value.
$ec_lang['lpn_change_type_surface']='ဤတန်ဖိုးများသည် ရေမျက်နှာပြင်ကို မူလအတိုင်း ထိန်းထားသည်။ ရေကန်၏ ဖိမြင့်ဆင့်သည် ရေတိုက်၏ အမြင့်နှင့် ရေအနက်ပေါင်းလဒ် ဖြစ်ပြီး၊ ရေတိုက်၏ ရေအနက်သည် ရေကန်၏ ဖိမြင့်ဆင့်မှ အမြင့်ကို နုတ်ထားသည့်တန်ဖိုး ဖြစ်သည်။';
$ec_lang['lpn_change_type_meaning']='ပြောင်းလဲမည့် node ကို စမ်းသပ်သော ဤထိန်းချုပ်မှုများနှင့် စည်းမျဉ်းများသည် ၎င်းကို မတူညီစွာ ဖတ်ပါမည် - ဆက်စပ်နေရာကို ဖိအားဖြင့် စမ်းသပ်ပြီး ရေတိုက် သို့မဟုတ် ရေကန်ကို ရေမျက်နှာပြင်အမြင့်ဖြင့် စမ်းသပ်သည်။';
// The link half (Tom, 2026-10-06: "Proceed."). Each heads a list of "ID: entry" lines.
$ec_lang['lpn_change_type_born']='ဤတန်ဖိုးများသည် အသစ်ဖြစ်ပြီး အသစ်ရေးဆွဲထားသော အစိတ်အပိုင်းကဲ့သို့ သတ်မှတ်ထားသည်။';
$ec_lang['lpn_change_type_no_curve']='{id}: ရေတင်စက် ဖိမြင့်ဆင့် ကွေးမျဉ်း မရှိသဖြင့် ကွေးမျဉ်းတစ်ခု မရွေးမချင်း ရေတင်စက်က ဖိမြင့်ဆင့် မထည့်ပေးပါ၊ .inp ထုတ်ယူသောအခါလည်း ၎င်းကို ပိုက်လိုင်းအဖြစ် ရေးသည်';
$ec_lang['lpn_change_type_becomes']='{id}: {property} {value}၊ အခြေအနေ {scenario} တွင်၊ {new} ဖြစ်လာသည်';
$ec_lang['lpn_change_type_customers']='ပိုက်လိုင်းတစ်ခုသာ ဖောက်သည်များကို ဝန်ဆောင်သဖြင့် ဤဖောက်သည်များကို ၎င်းတို့၏ လိုအင်ကို ထည့်သွင်းပြီးသား ကွင်းအတွင်း ပြထားသော node သို့ ပြောင်း၍ ချိတ်ထားသည်။ ၎င်းတို့သည် ရေးဆွဲထားသည့်နေရာတွင် ဆက်ရှိနေပြီး ၎င်းတို့၏ လိုအင် မပြောင်းလဲပါ။';
$ec_lang['lpn_change_type_setting']='ပြောင်းလဲမည့် link ၏ သတ်မှတ်ချက်ကို ပေး သို့မဟုတ် စမ်းသပ်သော ဤထိန်းချုပ်မှုများနှင့် စည်းမျဉ်းများ။ သတ်မှတ်ချက်သည် ပိုက်လိုင်း၊ ရေတင်စက်နှင့် ဗားလ်တို့တွင် မတူညီသော ပမာဏ ဖြစ်သဖြင့် ၎င်းတို့ကို မတူညီစွာ ဖတ်ပါမည်။';
$ec_lang['lpn_change_type_rules']='ဤစည်းမျဉ်းလိုင်းများသည် link တစ်ခုကို ၎င်း၏ အမျိုးအစားဖြင့် ခေါ်ထားပြီး ၎င်း၏ အမျိုးအစားသစ်ဖြင့် ခေါ်တော့မည်။';
$ec_lang['lpn_tables_menu_tip']='အောက်ခြေ ဘောင်ရှိ ဇယားများတွင် အစိတ်အပိုင်းများကို ကြည့်ပြီး တည်းဖြတ်ပါ။';
// The Run row's own tip, NOT lpn_time_run_tip: this row exists partly to answer "where is my Run
// button?" for somebody whose project recalculates by itself, and that sentence is not true of the
// toolbar button, which is the one that goes away.
// Edited by TGH 2026-09-07
$ec_lang['lpn_run_menu_tip']='ပုံတူလည်ပတ်မှုကို လည်ပတ်စေသည်။ ဆက်တင်များ၊ တွက်ချက်မှု၊ ဖြေရှင်းစက် တွင် “အလိုအလျောက် ပြန်တွက်ချက်ရန်” ကို အမှန်ခြစ်ထားစဉ် မလိုပါ။ ၎င်းကို အမှန်ခြစ်ဖြုတ်လိုက်လျှင် ကိရိယာဘားတွင် တွက်ချက်ရန် ခလုတ် ပေါ်လာသည်။';
// ---- automatic recalculation (Task 467) ----
// "Simulation" rather than "network" or "results": it is the word EPANET uses for working a network
// out over time, and this switch is about the run, not about the drawing.
$ec_lang['lpn_settings_auto_run']='အလိုအလျောက် ပြန်တွက်ချက်ရန်';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_auto_run_tip']='ပြန်တွက်ချက်ခြင်း အလွန်နှေးလျှင် ပိတ်ပါ။ ဤဆက်တင်ကို ဖွင့်ထားစဉ် တွက်ချက်ရန် ခလုတ်ကို ဖျောက်ထားသည်။';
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
$ec_lang['lpn_time_run_slow']='ဤကွန်ရက်ကို တွက်ချက်ရန် {secs} စက္ကန့် ကြာခဲ့ပြီး “အလိုအလျောက် ပြန်တွက်ချက်ရန်” ကို အမှန်ခြစ်ထားသဖြင့် ပြောင်းလဲမှုတိုင်းနောက်တွင် တွက်ချက်သည်။ ထိုသို့မဖြစ်စေရန်နှင့် တွက်ချက်ရန် ခလုတ်ကို ပြရန် ဆက်တင်များ၊ တွက်ချက်မှု၊ ဖြေရှင်းစက် ရှိ “အလိုအလျောက် ပြန်တွက်ချက်ရန်” ကို အမှန်ခြစ်ဖြုတ်ပါ။';
// Moved out of the suite-wide More menu, 2026-08-13 (Tom: "the walkthrough is a little
// incongruous... Should it go in the lpn menu instead?"). It should, for two reasons the More menu
// could not satisfy. The post is entirely about THIS calculator, so beside About/Install/Contact
// the plural read as "guides to the calculators" and overstated it; here it needs no qualifier.
// And every other menu-bar item acts on the project, while this one leaves the site -- unremarkable
// as a row inside Help, out of place as a sixth document verb.
$ec_lang['lpn_menu_help']='အကူအညီ';
// PLURAL is literally true and is not aspirational (Tom, 2026-08-13): the single post contains
// three use-case walkthroughs of this calculator. So the row links straight to the post; no blog
// label page is needed to make the plural honest.
//
// The post is in English and the label does NOT say so (Tom, 2026-08-13): "I am inclined to take my
// chances with automatic browser translators and not flag it as English." Browser translation is
// good enough on a blog page, and a permanent "(in English)" cost more, constantly, than the
// occasional reader who meets it untranslated.
$ec_lang['lpn_help_screenshots']='မျက်နှာပြင်ဓာတ်ပုံများ';
$ec_lang['lpn_help_walkthroughs']='လမ်းညွှန်များ';
// Replaces "Clear project" (Task 211). Tom, 2026-08-04: that command was a vestige of the days when
// this page held ONE project -- with tabs, emptying a project is not a thing anyone needs, because
// starting a new tab and closing the old one is the same act in fewer ideas. What is genuinely still
// wanted is emptying the DRAWING while keeping the project: duplicate a project, delete its network,
// keep its settings and its background image.
$ec_lang['lpn_edit_delete_network']='ကွန်ရက် ဖျက်ရန်';
$ec_lang['lpn_confirm_delete_network']='ဤပရောဂျက်ရှိ node၊ ပိုက်လိုင်းနှင့် စာသားအညွှန်းအားလုံးကို ဖျက်မလား။ နောက်ခံပုံ၊ ပရောဂျက်အမည်နှင့် သင့်ဆက်တင်များကို ဆက်ထားသည်။';
// Find and replace (Tasks 420, 353 and 389). One panel does all three jobs: an exact ID lookup,
// which is what EPANET's Map Finder does; a condition on a value, which nothing else offers; and a
// write to everything the condition matched. **It is called by the standard name** -- Tom,
// 2026-08-24: "call it the standard 'Find and replace'. Do that under Edit. Very conventional,
// though deceptively understated for such a powerful thing, as always." The understatement is the
// point: a conventional name is what makes a powerful command findable by somebody who has never
// read a word about this page.
$ec_lang['lpn_find_menu']='ရှာဖွေရန်နှင့် အစားထိုးရန်';
// Copy and Paste properties (Task 782; Tom, 2026-10-12: a clipboard, no confirmation). Identity and
// placement are never pasted.
$ec_lang['lpn_copy_props_menu']='ဂုဏ်သတ္တိများ ကူးယူရန်';
$ec_lang['lpn_copy_props_done']='{id} ၏ ဂုဏ်သတ္တိများကို ကူးယူပြီးပါပြီ။';
$ec_lang['lpn_copy_props_no_overrides']='ကူးယူရန် ကိုယ်ပိုင်တန်ဖိုး မရှိပါ။';
$ec_lang['lpn_copy_props_done_ov']='ဤအခြေအနေတွင် {id} ၏ ကိုယ်ပိုင်တန်ဖိုးများကို ကူးယူပြီးပါပြီ။';
$ec_lang['lpn_paste_alt_created']='ဤအခြေအနေအတွက် {category} အစားထိုးရွေးချယ်မှု {name} ကို ဖန်တီးပြီးပါပြီ။';
$ec_lang['lpn_paste_props_menu']='ရွေးထားမှုသို့ ဂုဏ်သတ္တိများ ကူးထည့်ရန်';
$ec_lang['lpn_paste_props_off_none']='ကူးယူထားသည်မရှိပါ။ အစိတ်အပိုင်းတစ်ခုကို ညာဘက်ကလစ်နှိပ်ပါ သို့မဟုတ် ဖိထားပြီး ဂုဏ်သတ္တိများ ကူးယူရန် ကို ရွေးချယ်ပါ။';
$ec_lang['lpn_paste_props_off_select']='ကူးထည့်မည့် အစိတ်အပိုင်းများကို ရွေးပြီး ရွေးထားမှုသို့ ဂုဏ်သတ္တိများ ကူးထည့်ရန် ကို ရွေးချယ်ပါ။';
$ec_lang['lpn_paste_props_off_kind']='ရွေးထားသော အစိတ်အပိုင်းတစ်ခုမျှ ကူးယူထားသည့် ဂုဏ်သတ္တိများကို လက်မခံနိုင်ပါ။';
$ec_lang['lpn_tsb_menu']='အချိန်စီးရီး ဂရပ်';
// The map's right-click (and long press) menu on a Text and on a dragged label (2026-10-14). Edit text
// opens the in-place editor; Reset position sends a dragged label or an attached Text home.
$ec_lang['lpn_ctx_edit_text']='စာသား တည်းဖြတ်ရန်';
$ec_lang['lpn_ctx_reset_position']='တည်နေရာ ပြန်သတ်မှတ်ရန်';
$ec_lang['lpn_ctx_reset_position_off_tip']='ကိုယ်ပိုင်တည်နေရာမှ ဆွဲရွှေ့ထားသော အညွှန်း သို့မဟုတ် ချိတ်ထားသော စာသားကိုသာ ပြန်သတ်မှတ်နိုင်သည်။';
$ec_lang['lpn_tsb_off_tip']='ကာလရှည် ရလဒ်များ လိုအပ်သည်။ ဆက်တင်များ၊ တွက်ချက်မှု၊ အချိန် တွင် စုစုပေါင်းလည်ပတ်ချိန်ကို သတ်မှတ်ပြီး တွက်ချက်ပါ။';
$ec_lang['lpn_tsb_close']='ဂရပ် ပိတ်ရန်';
$ec_lang['lpn_tsb_resize']='အရွယ်အစားပြောင်းရန် ဆွဲပါ';
$ec_lang['lpn_tsb_quantity']='ဂရပ်ဆွဲရန် ပမာဏ';
$ec_lang['lpn_tsb_max']='နောက်တစ်ခု မဖွင့်မီ ဂရပ်တစ်ခုကို ပိတ်ပါ။ {n} ခုအထိ ဖွင့်ထားနိုင်သည်။';
$ec_lang['lpn_paste_done_one']='{id} ၏ ဂုဏ်သတ္တိများကို {to} သို့ ကူးထည့်ပြီးပါပြီ။ ပြောင်းလဲသော တန်ဖိုးများ - {n}။';
$ec_lang['lpn_paste_done_many']='{id} ၏ ဂုဏ်သတ္တိများကို အစိတ်အပိုင်း {m} ခုသို့ ကူးထည့်ပြီးပါပြီ။ ပြောင်းလဲသော တန်ဖိုးများ - {n}။';
$ec_lang['lpn_paste_skip_breakdown']='မကူးထည့်ခဲ့သည်များ - {n} (လိုအင်သည် အမျိုးအစားများ၏ စာရင်းတစ်ခု ဖြစ်သည်)။';
$ec_lang['lpn_paste_skip_valve']='မကူးထည့်ခဲ့သည်များ - {n} (ဗားလ်အမျိုးအစားများ မတူပါ)။';
$ec_lang['lpn_find_title']='ရှာဖွေရန်နှင့် အစားထိုးရန်';
$ec_lang['lpn_find_scope']='မည်သည်ကို ရှာမည်';
$ec_lang['lpn_find_scope_all']='အားလုံး';
$ec_lang['lpn_find_scope_source']='ရင်းမြစ်';
$ec_lang['lpn_find_source_no_chemical']='ဓာတုပစ္စည်း မခြေရာခံထားသဖြင့် မည်သည့် node တွင်မျှ ရင်းမြစ် မရှိပါ။';
$ec_lang['lpn_find_property']='ဂုဏ်သတ္တိ';
$ec_lang['lpn_find_condition']='စည်းကမ်းချက်';
$ec_lang['lpn_find_value']='တန်ဖိုး';
$ec_lang['lpn_find_btn']='ရှာဖွေရန်';
// THE TABLE FILTER (Task 597). {q} is the query line as the reader wrote it, {n} and {all} are
// whole numbers. Tom, 2026-09-06: "Maybe Find could have next to the Find button a Filter in tables
// button ... with a selector for which table." Task 708, 2026-09-23: the button sits on the
// same line as Find. R-197 (2026-09-25), after the selector was cut and Tom reported "We lost the
// selector now": "I think what is simplest and closest to what we have is a simple 'Filter in
// table' button ... I think it implies that we filter all tables insofar as we can if 'Everything'
// is selected." One button, no selector; which table(s) it fills follows the scope in
// buildFilterRow()/applyTableFilter(), never a control of its own.
$ec_lang['lpn_find_filter_btn']='လက်ရှိဇယားတွင် စစ်ထုတ်ရန်';
$ec_lang['lpn_find_filter_tip']='ရှာဖွေသည့် ဇယားတစ်ခုစီတွင် အထက်ရှိ "မည်သည်ကို ရှာမည်" နှင့် ကိုက်ညီသော အတန်းများကိုသာ ပြပါ။';
// The multi-table receipt, printed when "Everything" (or a typed compound query) filters more than
// one table at once: one {table}: {n} of {all} row per table the query could be asked of, joined
// into {rows} of the summary line below. Every number is a count already shown on the table's own
// banner; this line only says which tables got one.
$ec_lang['lpn_find_filter_row']='{table}: {all} အနက် {n}';
$ec_lang['lpn_find_filter_summary']='{q} ဖြင့် စစ်ထုတ်ထားသည်။ {rows}။';
// The one case a typed query can reach with no table left to fill: every property it names is one
// no table on this page carries (Everything.Connectivity, filtering junctions and reservoirs and
// tanks, does not reach this line; it is here for a future property that names nothing at all).
$ec_lang['lpn_find_filter_none']='ဤရှာဖွေချက်သည် မည်သည့်ဇယားနှင့်မျှ သက်ဆိုင်မှု မရှိပါ။';
// The conditions read as the middle of a sentence: "ID contains 12", "Pressure below 20".
// Keep them lowercase, so the three pull-downs read left to right, and keep them COPULA-FREE
// (Task 438 Wave 0): a finite verb has to agree with the property noun chosen in the select above
// it, and no one fixed fragment can agree with Diameter, Elevation and Status at once.
// **THE COMPARISON WORDS ARE EPANET'S** (Tom, 2026-09-06: "EPANET uses Below, Equal to, and Above
// for filter comparisons. I like this."). They were "greater than" and "less than" until the table
// filter shipped (Task 597), and one vocabulary across the two boxes is the whole point: a filter
// and a search that teach different words for one idea are two things to learn. The old spellings
// are still ACCEPTED by the query parser, so a line written down before the change still reads.
$ec_lang['lpn_find_op_contains']='ပါဝင်သည်';
$ec_lang['lpn_find_op_equals']='နှင့်ညီသည်';
$ec_lang['lpn_find_op_gt']='ထက်ကြီးသည်';
$ec_lang['lpn_find_op_lt']='ထက်နည်းသည်';
// A condition that takes no value: it asks whether the asset states this property at all.
$ec_lang['lpn_find_op_empty']='ဗလာဖြစ်သည်';
// {n} is a whole number.
$ec_lang['lpn_find_count']='{n} ခု တွေ့ရှိသည်။ ၎င်းသို့သွားရန် တစ်ခုကို ရွေးချယ်ပါ။';
$ec_lang['lpn_find_shift_hint']='ရွေးထားစုတွင် မပါလျှင် ထည့်ရန်၊ ပါပြီးသားဖြစ်လျှင် ဖယ်ရှားရန် အသွင်ပြောင်းရန် Shift+click နှိပ်ပါ။';
$ec_lang['lpn_find_none']='မည်သည့်အရာမျှ မကိုက်ညီပါ။';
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
$ec_lang['lpn_find_op_top']='အမြင့်ဆုံး {n}';
$ec_lang['lpn_find_op_bottom']='အနိမ့်ဆုံး {n}';
// EPANET's Map Finder calls this "Adjacent Links". Said plainly here: the pipes, pumps and valves
// that meet at the node you found.
$ec_lang['lpn_find_no_value']='ရှာလိုသည်ကို ထည့်သွင်းပါ။';
// Task 540: the disconnected-node report. "Disconnected" is three different faults and each is
// said as a CONDITION on one property, so the report is the Find panel with a different condition
// rather than a second tool. Each op completes the sentence "Junction.Connection ___".
$ec_lang['lpn_find_prop_connection']='ဆက်စပ်မှု';
$ec_lang['lpn_find_prop_demand_desc']='လိုအင် အမျိုးအစား ဖော်ပြချက်';
// **ALL FOUR ARE TOM'S OWN WORDS, 2026-08-26**, and so is the ORDER. His frame: *"I see two
// points, sources and this node. And I see either no connection (missing link) or no open
// connection."* Two points x two kinds of break, plus his original local question, is this menu.
// They NEST -- each row is the one above plus one more way to be cut off -- which is what a
// searcher wants: pick how wide to cast. Earlier wordings ("is cut off for any reason", "is
// behind closed links", "reaches no source") presented four mutually exclusive cases he did not
// recognise, and "is behind closed links" never said behind them RELATIVE TO WHAT. Do not restore.
$ec_lang['lpn_find_op_conn_unlinked']='နေရာတွင် မျဉ်း မရှိ';
$ec_lang['lpn_find_op_conn_noopen']='နေရာတွင် ဖွင့်ထားသော မျဉ်း မရှိ';
$ec_lang['lpn_find_op_conn_nolinksource']='ရင်းမြစ်သို့ မျဉ်း လမ်းကြောင်း မရှိ';
$ec_lang['lpn_find_op_conn_noopensource']='ရင်းမြစ်သို့ ဖွင့်ထားသော လမ်းကြောင်း မရှိ';
// A result row prints the NARROWEST condition true of that node beside its id, because "no links"
// says more than "no open path to a source" and both are true of the same node. It prints the
// SAME four keys above with the first letter capitalized in code (findConnLabel()), not a second
// capitalized copy of each (Task 699, Tom 2026-09-30: "do the Find redesign").
// "None" is the good news a report is run for, so it is said out loud rather than left as a blank
// box.
$ec_lang['lpn_find_conn_none']='နေရာတိုင်း ဆက်သွယ်ထားသည်။';
$ec_lang['lpn_find_conn_no_fixed']='ဤကွန်ရက်တွင် ရေကန် (သို့) ရေတိုက် မရှိသောကြောင့်၊ ရောက်ရန် ရင်းမြစ် မရှိပါ။ “နေရာတွင် မျဉ်း မရှိ” နှင့် “နေရာတွင် ဖွင့်ထားသော မျဉ်း မရှိ” ကိုသာ ရှာနိုင်သည်။';
// Task 540: the query written as one line, above the Find button -- and typed into. The controls
// write it and it writes the controls, so it teaches the shape of a search by being operated from
// either end.
$ec_lang['lpn_find_query_tip']='ပေးထားသော ရှာဖွေမှုကို စာသားမေးခွန်းအဖြစ်။ မေးခွန်းကို ပြောင်းလျှင် အထက်ရှိ ထိန်းချုပ်မှုများကို အပ်ဒိတ်လုပ်သည်။';
$ec_lang['lpn_find_query_label']='ရှာဖွေချက်';
// Tom's own line, 2026-08-26, and "expandable" is his word: it says the grammar will grow.
$ec_lang['lpn_find_query_hint']='အခြေအနေများကို “နှင့်”၊ “သို့မဟုတ်” နှင့် () တို့ဖြင့် ပေါင်းစပ်ပါ';
// The two joining words. They are TRANSLATED, like every other word in the query line -- but the
// English spellings are accepted in every language as well, so a query pasted from a colleague or
// from our documentation still runs.
$ec_lang['lpn_find_q_and']='နှင့်';
$ec_lang['lpn_find_q_or']='သို့မဟုတ်';
// When the typed query says more than three pull-downs can say, the pull-downs LEAVE rather than
// stand there describing a search that is not the one about to run.
$ec_lang['lpn_find_q_aside']='ထိန်းချုပ်ကိရိယာများသည် အောက်ပါ ရှာဖွေချက်ကို ဖော်ပြ၍မရသောကြောင့်၊ ၎င်းတို့ကို ဖျောက်ထားသည်။';
$ec_lang['lpn_find_q_restore']='ထိန်းချုပ်ကိရိယာများကို အစား အသုံးပြုပါ';
$ec_lang['lpn_replace_q_bad']='ဤရှာဖွေချက်ကို နားလည်၍မရသောကြောင့်၊ မည်သည့်အရာမျှ ပြောင်းလို့ မရပါ။ အပေါ်တွင် အရင် ပြင်ပါ။';
// The parse errors. Each says what could not be understood and where, and NONE of them is followed
// by a search: a query that cannot be read searches nothing.
// {n} is a whole number; {w} is the word the reader typed; {list} is a comma-separated list of the
// words that would have worked.
$ec_lang['lpn_find_q_err_pos']='(အက္ခရာ {n} တွင်)';
$ec_lang['lpn_find_q_err_empty']='ရှာဖွေချက် ဗလာဖြစ်နေသောကြောင့်၊ မည်သည့်အရာမျှ ရှာဖွေမည် မဟုတ်ပါ။';
$ec_lang['lpn_find_q_err_scope']='{w} ဟု ခေါ်သော ရှာဖွေရန် မည်သည့်အရာမျှ မရှိပါ။ အောက်ပါများထဲမှ တစ်ခုကို စမ်းကြည့်ပါ - {list}';
$ec_lang['lpn_find_q_err_dot']='ရှာဖွေမည့်အရာနှင့် ၎င်း၏ဂုဏ်သတ္တိကြား အစက်တစ်ခု ထားပါ၊ Junction.ID ကဲ့သို့။';
$ec_lang['lpn_find_q_err_prop']='{scope} ၏ ဂုဏ်သတ္တိ မဟုတ်ပါ - {w}။ အောက်ပါများထဲမှ တစ်ခုကို စမ်းကြည့်ပါ - {list}';
$ec_lang['lpn_find_q_err_op']='{prop} အတွက် အခြေအနေ မဟုတ်ပါ - {w}။ အောက်ပါများထဲမှ တစ်ခုကို စမ်းကြည့်ပါ - {list}';
$ec_lang['lpn_find_q_err_value']='ဤအခြေအနေသည် ၎င်းနောက်တွင် တန်ဖိုးတစ်ခု လိုအပ်သည် - {op}';
$ec_lang['lpn_find_q_err_quote']='စာသားတန်ဖိုးကို ကိုးကားပုဒ်ဖြင့် ခြံရံပါ - {w} သည် ဂဏန်း မဟုတ်ပါ။';
$ec_lang['lpn_find_q_err_quote_end']='ဤကိုးကားထားသော စာသားတွင် ပိတ်ကိုးကားပုဒ် မရှိပါ။';
$ec_lang['lpn_find_q_err_close']='ဤကွင်းဆင်း ( သည် ဖွင့်ထားပြီး တစ်ခါမျှ မပိတ်ခဲ့ပါ။';
$ec_lang['lpn_find_q_err_open']='ဤကွင်းဆင်း ) သည် မည်သည့်အရာကိုမျှ မပိတ်ပါ။';
$ec_lang['lpn_find_q_err_end']='ဤနောက်တွင် မည်သည့်အရာမျှ မမျှော်လင့်ထားပါ။ ရှာဖွေမှုနှစ်ခုကို {and} (သို့) {or} ဖြင့် ဆက်စပ်ပါ။';
// Replace (Task 389): the same search, plus a write. It sits inside the Find panel, so the heading
// says what the section does to the list above it rather than naming a second tool. "Assets" is the
// word this page already uses for its nodes and pipes.
$ec_lang['lpn_replace_title']='တွေ့ရှိသည့်အရာကို ပြောင်းရန်';
$ec_lang['lpn_replace_prop']='ပြောင်းမည့် ဂုဏ်သတ္တိ';
$ec_lang['lpn_replace_value']='တန်ဖိုးအသစ်';
$ec_lang['lpn_replace_source']='တန်ဖိုးအသစ် ရင်းမြစ်';
$ec_lang['lpn_replace_asked']='အမြင့်ကို တောင်းဆိုထားသော node များ ({n})။ လက်ခံရရှိသောအခါ ရလဒ်များ ပေါ်လာမည်။';
$ec_lang['lpn_replace_btn']='အစားထိုးရန်';
// The count IS the confirmation: a bulk write reaches assets spread over a map the user is not
// looking at, so it is shown, and answered, before anything is written. {n} is a whole number.
$ec_lang['lpn_replace_preview']='အစိတ်အပိုင်းများ ({n}) ကို ပြောင်းမလား။';
$ec_lang['lpn_replace_apply']='၎င်းတို့ကို ပြောင်းရန်';
$ec_lang['lpn_replace_done']='ပြောင်းထားသော အစိတ်အပိုင်းများ - {n}။ ၎င်းကို တစ်ဆင့်တည်းဖြင့် ပြန်ဖျက်နိုင်သည်။';
$ec_lang['lpn_replace_none']='မည်သည့်အရာမျှ ပြောင်းလဲမည် မဟုတ်ပါ။';
$ec_lang['lpn_replace_no_value']='တန်ဖိုးအသစ်ကို ထည့်သွင်းပါ။';
$ec_lang['lpn_replace_scope']='အထက်တွင် အစိတ်အပိုင်း အမျိုးအစားတစ်ခုကို ရွေးချယ်ပါ။ အစားထိုးရန် က ထိုအမျိုးအစားတွင်သာ တန်ဖိုးများကို ပြောင်းသည်။';
// ---- the profile view (ROADMAP Task 409) ------------------------------------------------------
// A drawing of the ground and the hydraulic grade line along one chosen route through the network.
// {u} is a unit name, {n} a count and {len} a length; they are substituted, not concatenated, so a
// language that puts the unit somewhere else can.
$ec_lang['lpn_profile_menu']='ပရိုဖိုင်း';
$ec_lang['lpn_graphs_menu']='ဂရပ်များ';
// **THE SYNONYMS ARE IN dev/plain-sentences.md, THE CHANNEL MEANT FOR THEM.** They
// shipped as `lpn_profile_tip_syn` / `lpn_profile_title_syn` -- ordinary $ec_lang keys with no call
// site, which nothing rendered and which a sprint would have translated into 26 languages for
// nobody to read. Sprint 459's Wave 0 found them; Tom ruled the move on 2026-08-24 ("these _syns
// are really needed. Are they simply keyed wrong? I guess 1. My mistake."), which is the written
// permission a plain sentence requires. Same text, correct channel.
$ec_lang['lpn_profile_title']='လမ်းကြောင်းတစ်လျှောက် Profile';
// Task 433 -- the path chooser. The gesture is Google Directions': click the start node, move over
// the map to see the path, click to add a stop, double-click to finish.
$ec_lang['lpn_profile_draw_start']='လမ်းကြောင်းစတင်ရာ node ကို ရွေးချယ်ပါ။';
$ec_lang['lpn_profile_draw_more']='လမ်းကြောင်းကို ကြည့်ရန် မြေပုံပေါ်တွင် ရွှေ့ပါ။ ထည့်ရန် node တစ်ခုကို ရွေးချယ်ပါ။ အပြီးသတ်ရန် နှစ်ချက်နှိပ်ပါ။ Esc က ပယ်ဖျက်သည်။';
$ec_lang['lpn_profile_draw_blocked']='{a} မှ {b} သို့ လမ်းကြောင်း မရှိပါ။ အခြားနေရာကို ရွေးပါ။';
$ec_lang['lpn_profile_tap_start']='လမ်းကြောင်းစတင်ရာ node ကို ရွေးချယ်ပါ။';
$ec_lang['lpn_profile_tap_more']='လမ်းကြောင်းကို ကြည့်ရန် node တစ်ခုကို ရွေးချယ်ပါ။ ထည့်ရန် ဖိထားပါ။ အပြီးသတ်ရန် နှစ်ချက်တို့ပါ။ ပယ်ဖျက်ရန် ပရိုဖိုင်းကို ထပ်နှိပ်ပါ။';
$ec_lang['lpn_profile_say_idle']='မြေပုံပေါ်တွင် လမ်းကြောင်းအသစ်ကို ရွေးရန် ပရိုဖိုင်း ကို ထပ်နှိပ်ပါ။';
$ec_lang['lpn_profile_none']='လမ်းကြောင်း မရှိသေးပါ။ မြေပုံပေါ်တွင် တစ်ခုရွေးရန် ပရိုဖိုင်း ကို ထပ်နှိပ်ပါ။';
$ec_lang['lpn_profile_choose']='အစနေရာနှင့် အဆုံးနေရာကို ရွေးပါ။';
$ec_lang['lpn_profile_no_path']='ဤနေရာနှစ်ခုသည် မည်သည့်လမ်းကြောင်းဖြင့်မျှ မချိတ်ဆက်ထားပါ။';
$ec_lang['lpn_profile_no_solve']='ရလဒ် မရှိသေးသောကြောင့် မြေကြောင်းကိုသာ ဆွဲပြထားသည်။';
$ec_lang['lpn_profile_summary']='နေရာ - {n}၊ အရှည် - {len} {u}';
$ec_lang['lpn_profile_axis_station']='လမ်းကြောင်းတစ်လျှောက် အကွာအဝေး ({u})';
$ec_lang['lpn_profile_axis_elev']='အမြင့်နှင့် ဖိမြင့်ဆင့် ({u})';
$ec_lang['lpn_profile_ground']='မြေမျက်နှာပြင်';
$ec_lang['lpn_profile_hgl']='ဖိမြင့်ဆင့် မျဉ်း (HGL)';
// ---- Task 509: the two operations the control column took with it ----------------------------
// Task 506 removed the From/To pull-downs and the waypoint chips, and with them the only way to
// change ONE end of a path or take ONE node off it. They come back in an overlay box over the map,
// reached by this button, so the panel stays one line and the map keeps its full width. The four
// keys above (`_from`, `_to`, `_through`, `_clear`) are the box's own labels again.
$ec_lang['lpn_profile_edit']='ပြင်ဆင်ရန်';
$ec_lang['lpn_profile_edit_tip']='လမ်းကြောင်းတစ်ဖက်ကို ပြောင်းလဲပါ၊ (သို့) ၎င်းမှ အမှတ်တစ်ခုကို ဖယ်ရှားပါ၊ လမ်းကြောင်းတစ်ခုလုံးကို ပြန်ဆွဲစရာ မလိုပါ။';
// **A POINTER/TOUCH PAIR, and the suffix is the VERB each one uses.** `_click` was `_say` until
// Tom read it (2026-08-27: *"What is '_say' supposed to mean? Don't you mean '_click'?"*). He is
// right: its twin is `_tap`, so the only thing the two names can honestly differ by is the word
// inside them, and `_say` named nothing at all.
$ec_lang['lpn_profile_edit_click']='လမ်းကြောင်းပေါ်ရှိ အမှတ်တစ်ခုကို ရွှေ့ရန် ဆွဲပါ။ သင်ထည့်ခဲ့သော အမှတ်ကို ဖယ်ရန် ရွေးချယ်ပါ။';
$ec_lang['lpn_profile_edit_tap']='လမ်းကြောင်းပေါ်ရှိ အမှတ်တစ်ခုကို ရွှေ့ရန် ဆွဲပါ။ သင်ထည့်ခဲ့သော အမှတ်ကို ဖယ်ရန် ရွေးချယ်ပါ။';
$ec_lang['lpn_profile_edit_nowhere']='လမ်းကြောင်းပေါ်ရှိ အမှတ်တစ်ခုသည် အမှတ် ဖြစ်ရမည်။ လမ်းကြောင်း မပြောင်းလဲပါ။';
// ---- Task 510: paths kept in the project, by name ---------------------------------------------
// A client report carries the same three or four profiles every time, so a path is worth keeping.
// {n} is a count, {name} a name the user typed and {ids} a list of node names; all substituted.
$ec_lang['lpn_profile_saved']='သိမ်းဆည်းထားသော လမ်းကြောင်းများ';
$ec_lang['lpn_profile_new']='လမ်းကြောင်းအသစ် သိမ်းရန်…';
$ec_lang['lpn_profile_new_name']='လမ်းကြောင်း {n}';
$ec_lang['lpn_profile_rename']='လမ်းကြောင်း အမည်ပြောင်းရန်…';
$ec_lang['lpn_profile_delete']='လမ်းကြောင်း ဖျက်ရန်';
$ec_lang['lpn_profile_open']='EPANET ပရိုဖိုင်းဖိုင် ဖွင့်ရန်…';
$ec_lang['lpn_profile_file_done']='ဖိုင်မှ ပရိုဖိုင်းကို ဖတ်ပြီး - ဤကွန်ရက်တွင် node {total} ခုအနက် {used} ခု တွေ့ရှိသည်။';
$ec_lang['lpn_profile_file_missing']='ဖိုင်တွင် အမည်ပါသော်လည်း ဤကွန်ရက်တွင် မရှိသည်များ - {ids}။';
$ec_lang['lpn_profile_file_short']='ဖိုင်တွင် ဤကွန်ရက်ရှိ node နှစ်ခုထက်နည်း အမည်ပါသဖြင့် ရေးဆွဲရန် ပရိုဖိုင်း မရှိပါ။';
$ec_lang['lpn_profile_prompt_name']='ဤလမ်းကြောင်းအတွက် အမည်';
$ec_lang['lpn_profile_delete_confirm']='သိမ်းဆည်းထားသော လမ်းကြောင်း {name} ကို ဖျက်မလား? ပုံဆွဲချက်ကိုယ်တိုင် မပြောင်းလဲပါ။';
$ec_lang['lpn_profile_none_saved']='သိမ်းဆည်းထားသော လမ်းကြောင်း မရှိသေးပါ';
$ec_lang['lpn_profile_missing']='သိမ်းဆည်းထားသော လမ်းကြောင်း {name} သည် ဤပရောဂျက်တွင် မရှိသော အမှတ်များကို အသုံးပြုသည် - {ids}';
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
$ec_lang['lpn_ts_menu']='အချိန်စီးရီး';
$ec_lang['lpn_ts_tip']='အချိန်ကာလရှည် simulation တစ်လျှောက် အစိတ်အပိုင်းတစ်ခု သို့မဟုတ် တစ်ခုထက်ပိုသည်၏ ရလဒ်များကို ဂရပ်ဆွဲပါ။';
$ec_lang['lpn_ts_title']='အချိန်ပေါ် တန်ဖိုးများ';
$ec_lang['lpn_ts_group_nodes']='အမှတ်များ';
$ec_lang['lpn_ts_group_links']='မျဉ်းများ';
$ec_lang['lpn_pgraph_none']='ဤအစိတ်အပိုင်းတွင် လက်ရှိ run၌ ရလဒ် မရှိပါ။';
// The Properties graph's own selector entry for a source share (Tom, 2026-09-30: "In selector, use
// 'Source share from {trace node}'"). Distinct from the shared lpn_result_source_share, which still
// labels the bare quantity everywhere else -- the Tables column, Find's property list, the Labels
// popover and the colour legend -- where naming the trace node in every heading would be clutter.
$ec_lang['lpn_pgraph_source_share_from']='{node} မှ ရင်းမြစ်ဝေစု';
$ec_lang['lpn_result_pump_head_tip']='ရေတင်စက်က စုပ်ဘက်မှ ထုတ်ဘက်သို့ ပေါင်းထည့်ပေးသော ဖိမြင့်ဆင့်ကို အပေါင်းကိန်းအဖြစ် ပြထားသည်။ ဖြေရှင်းစက်နှင့် EPANET ဖိုင်များတွင် ၎င်းကို အနှုတ်လက္ခဏာ ဖိမြင့်ဆင့်ဆုံးရှုံးမှုအဖြစ် သိမ်းဆည်းသည်။';
// The Full report puts every node and link in one table, where a node's Head column already sits, so a
// pump's column there says whose head it is. Elsewhere the pump's own row or tab says so, and lpn_result_pump_head is enough.
$ec_lang['lpn_report_pump_head']='ရေတင်စက် ဖိမြင့်ဆင့်';
$ec_lang['lpn_ts_add']='ရွေးထားသည်များကို ထည့်ရန်';
// Said out loud rather than ignored: a button that does nothing cannot be told from a broken one.
$ec_lang['lpn_ts_add_none']='ထည့်စရာ မတွေ့ပါ။';
$ec_lang['lpn_ts_clear']='အားလုံး ဖယ်ရှားရန်';
$ec_lang['lpn_ts_chip_tip']='{id} ကို ဂရပ်မှ ဖယ်ရှားရန်';
$ec_lang['lpn_ts_none']='ဂရပ်ဆွဲရန် မည်သည့်အရာမျှ မရှိသေးပါ။ မြေပုံပေါ်တွင် အစိတ်အပိုင်းများကို ရွေးချယ်ပြီး ရွေးထားသည်များကို ထည့်ရန် ကို နှိပ်ပါ။';
// The run belongs to EPANET alone, so this is also what a page whose engine is unreachable lands
// on; the status bar says why in that case, and lpn_time_no_period covers the project that has set
// no run time at all.
$ec_lang['lpn_ts_no_frames']='အချိန်ကာလ အတုယူတွက်ချက်မှု အဖြေများ မရှိသေးပါ။ ပုံဖော်တွက်ချက်မှုကို လည်ပတ်ရန် တွက်ချက်ရန် ကို နှိပ်ပါ။';
$ec_lang['lpn_ts_summary']='အစိတ်အပိုင်းများ - {n}၊ အစီရင်ခံ အချိန်များ - {steps}';
$ec_lang['lpn_ts_axis_time']='ကုန်ဆုံးအချိန်';
// EPANET's Frequency Plot (Task 600): one value over every junction or every pipe, at the time the
// map shows, against the percent of them less than it. "Percent less than" is EPANET's own axis
// title. {n} and {total} are counts, {time} an elapsed time; all substituted, never concatenated.
// The Junctions/Pipes choice reuses lpn_pane_tab_junctions and lpn_pane_tab_pipes.
$ec_lang['lpn_freq_menu']='ကြိမ်နှုန်း';
$ec_lang['lpn_freq_tip']='ဂုဏ်သတ္တိတစ်ခု၏ ကြိမ်နှုန်းဖြန့်ဝေမှု';
$ec_lang['lpn_freq_title']='တန်ဖိုးများ ဖြန့်ဝေမှု';
$ec_lang['lpn_freq_none']='ဤတန်ဖိုးအတွက် အဖြေများ မရှိသေးသောကြောင့်၊ ဂရပ်ဆွဲစရာ မရှိပါ။';
$ec_lang['lpn_freq_summary']='ဂရပ်ဆွဲထားသည် - {total} အနက် {n}';
$ec_lang['lpn_freq_summary_time']='ဂရပ်ဆွဲထားသည် - {total} အနက် {n}၊ {time} တွင်';
$ec_lang['lpn_freq_axis_percent']='ထက်နည်းသော ရာခိုင်နှုန်း';
// EPANET's Contour Plot (Task 600), drawn as a layer under the map rather than in a window of its
// own, from the pipes outward. {n} and {p} are counts, {k} and {i} numbers, {u} a unit symbol, {m} a
// distance in metres; all substituted. lpn_contour_buffer_unit follows the Buffer number box.
// lpn_contour_consent_1..4 are the terrain question's four paragraphs, reworded for what the contour
// plot sends: tile numbers for the network's area, not each node's latitude and longitude.
$ec_lang['lpn_contour_menu']='တန်ဖိုးတူမျဉ်း';
$ec_lang['lpn_contour_tip']='မြေပုံပေါ်တွင် တန်ဖိုးတူမျဉ်း ပုံကို ပြရန် - ပိုက်လိုင်းများ တစ်လျှောက်နှင့် ၎င်းတို့၏ ဘေးတွင် အမှတ် အရောင်များ ပျံ့နှံ့ပြီး၊ အမည်တပ်ထားသော တန်ဖိုးတူမျဉ်းများ ပါသည်။ ချိန်ညှိရန် (သို့) ပိတ်ရန် ဘောက်စ်တစ်ခု ပွင့်လာသည်။';
$ec_lang['lpn_contour_plot']='တန်ဖိုးတူမျဉ်း ပုံ';
$ec_lang['lpn_contour_show']='ပုံပြရန်';
$ec_lang['lpn_contour_fill']='အရောင်ဖြည့်ပုံ';
$ec_lang['lpn_contour_fill_tip']='ချောမွေ့ ဆိုသည်မှာ အရောင်များကို အတန်းတစ်ခုမှ နောက်တစ်ခုသို့ ဖြည်းဖြည်း ရောနှောပေးခြင်း။ အလွှာများ ဆိုသည်မှာ အရောင်ကီးရှိ အတန်းတစ်ခုစီကို အရောင်တစ်မျိုးတည်းဖြင့် ပြားပြားဖြည့်ခြင်း။';
$ec_lang['lpn_contour_fill_smooth']='ချောမွေ့';
$ec_lang['lpn_contour_fill_bands']='အလွှာများ';
$ec_lang['lpn_contour_opacity']='အရောင်ဖြည့် မှုန်မှိုင်းမှု';
$ec_lang['lpn_contour_lines']='တန်ဖိုးတူမျဉ်းများ';
$ec_lang['lpn_contour_interval']='အကွာအဝေး';
$ec_lang['lpn_contour_buffer']='ကြားခံ (× အလယ်ကိန်း ပိုက်အလျား)';
$ec_lang['lpn_contour_buffer_unit']='× ပိုက်လိုင်းအလျား အလယ်တန်ဖိုး';
$ec_lang['lpn_contour_buffer_tip']='ပိုက်လိုင်းတစ်ခုစီမှ အရောင်၏ ကျယ်ဝန်းမှု၊ ပိုက်လိုင်းအရှည်၏ မီဒီယံ၏ အဆအဖြစ်။ ၎င်းသည် အပြင်ဘက်အပိုင်းတွင် တဖြည်းဖြည်း ဖျော့သွားသည်။';
$ec_lang['lpn_contour_few']='တန်ဖိုးတူမျဉ်းဆွဲရန် ဆက်စပ်အမှတ် အလွန်နည်းနေသည်။';
$ec_lang['lpn_contour_support']='တန်ဖိုးတူမျဉ်း ပုံ - အမှတ် {n} ခု၊ ပိုက်လိုင်း {p} လိုင်းတစ်လျှောက်နှင့် ၎င်းတို့၏ ဘေးတွင် ပိုက်လိုင်းအလျား အလယ်တန်ဖိုး၏ {k} ဆအထိ တန်ဖိုးကြားဖြည့်ထားသည်။ ရေတင်စက်များ၊ ဗားလ်များ၊ (သို့) ပိတ်ထားသော မျဉ်းများကို ဖြတ်၍ အရောင် မရှိပါ။';
$ec_lang['lpn_contour_support_lines']='တန်ဖိုးတူမျဉ်းများကို {i} {u} တိုင်း ဆွဲထားသည်။';
$ec_lang['lpn_contour_too_many']='ဤအကွာအဝေးတွင် တန်ဖိုးတူမျဉ်း များလွန်းသည်။ ဆွဲနိုင်ရန် အကွာအဝေးကို ကျယ်ပါ။';
$ec_lang['lpn_contour_dem']='အမှတ်များကြားရှိ မြေပြင်ကို Mapbox DEM မှ ယူရန်';
$ec_lang['lpn_contour_dem_tip']='အမှတ်များကြားတွင် ဖိအားသည် တန်ဖိုးကြားဖြည့်ထားသော ဖိမြင့်ဆင့်မှ Mapbox DEM ၏ မြေပြင်အမြင့်ကို နုတ်ထားသော တန်ဖိုး ဖြစ်လာသည်။ ထို့ကြောင့် ကွန်ရက်တွင် အမှတ်မရှိသော တောင်ကုန်းတစ်ခုပေါ်၌ အနိမ့်ဆုံး အမှတ် ဖိအားထက်ပင် ကျဆင်းနိုင်သည်။ မြေပြင်ကို တိုင်းတာမှုမဟုတ်ဘဲ တန်ဖိုးတူမျဉ်း မြေပုံတစ်ခုအဖြစ် ယူဆပါ။';
$ec_lang['lpn_contour_support_dem']='အမှတ်များကြားတွင် ဖိအားသည် တန်ဖိုးကြားဖြည့်ထားသော ဖိမြင့်ဆင့်မှ Mapbox DEM ၏ မြေပြင်အမြင့်ကို နုတ်ထားသော တန်ဖိုးဖြစ်ပြီး၊ ခန့်မှန်း {m} မီတာ တိုင်း နမူနာယူထားသည်။';
$ec_lang['lpn_contour_dem_failed']='Mapbox DEM မှ မြေပြင်ကို ဖတ်၍ မရခဲ့ပါ။ ထို့ကြောင့် ဖိအားကို အမှတ်များကြားတွင်သာ တန်ဖိုးကြားဖြည့်ထားသည်။';
$ec_lang['lpn_contour_consent_1']='မြေပြင်ပေါ်တွင် ဖိအားကို ဆွဲရန်၊ သင့်ကွန်ရက် ဖုံးလွှမ်းသော ဧရိယာကို Mapbox မြေပုံ အကွက်နံပါတ်များအဖြစ် api.mapbox.com သို့ ပို့ရသည်။ ထိုနေရာ၏ မြေပြင်အမြင့်ကို ဖတ်ရန် ဖြစ်သည်။';
$ec_lang['lpn_contour_consent_2']='ဤသည်မှာ သင့်ပရောဂျက်နောက်ခံရှိ မြေပုံပုံများနှင့် မတူသော မေးခွန်းတစ်ခုဖြစ်သည်။ ထိုပုံများက သင်ကြည့်နေသော နေရာကိုသာ ပြောပြသည်။ ဤအကွက်များက သင့်ကွန်ရက် ရှိရာနေရာကို ပြောပြသည်။ Mapbox သည် ထိုအကွက်နံပါတ်များနှင့် သင့် IP လိပ်စာကို လက်ခံရရှိမည်။ အခြားအရာ မည်သည့်အရာမျှ မပို့ပါ - အမည်၊ ပိုက်လိုင်းများ၊ ပရောဂျက် မပါပါ။ ကျွန်ုပ်တို့ မှတ်တမ်းမထားပါ၊ ဤမေးခွန်းအတွက် သင့်အဖြေမှလွဲ၍ ဤစက်ပေါ်တွင် မည်သည့်အရာမျှ မသိမ်းဆည်းပါ။';
$ec_lang['lpn_contour_consent_3']='သင့်ကွန်ရက်ဧရိယာ၏ အကွက်နံပါတ်များကို Mapbox သို့ ပို့ရမလား။';
$ec_lang['lpn_contour_consent_4']='မပို့ရန် ဆိုပါက ဤစာမျက်နှာရှိ အခြားအရာအားလုံးသည် ယခုကဲ့သို့ပင် ဆက်လည်ပတ်ပြီး၊ တန်ဖိုးတူမျဉ်း ပုံကို အမှတ်များကြားတွင်သာ ဆွဲမည်။ "ပို့ပါ" ဟု ဆိုလျှင် နောက်ထပ်မမေးရန် မှတ်ထားမည်။ "မပို့ပါ" ဟူသော အဖြေကို လုံးဝ မသိမ်းဆည်းပါ။';
// EPANET's System Flow plot (Task 600). "System flow" is its Graph Selection name, "System flow
// balance" its window title, "Produced" and "Consumed" its series. The definition is its own code
// (Fgraph.pas GetSysFlow): junction and reservoir demands only, split by sign; tanks in neither.
// The axis reuses lpn_result_flow and lpn_ts_axis_time.
$ec_lang['lpn_sysflow_menu']='ရေစီးနှုန်း ချိန်ခွင်လျှာ';
$ec_lang['lpn_sysflow_tip']='အချိန်ကာလ အတုယူတွက်ချက်မှု တစ်လျှောက် ထုတ်လုပ်ပေးသော စုစုပေါင်း ရေစီးနှုန်းနှင့် သုံးစွဲသော စုစုပေါင်း ရေစီးနှုန်းကို အချိန်ပေါ်အခြေခံ၍ ဂရပ်ဆွဲရန်။ ရေတိုက်များသည် စုစုပေါင်းနှစ်ခုလုံးတွင် မပါသောကြောင့်၊ မျဉ်းနှစ်ကြောင်း ကွဲထွက်သည့်နေရာတွင် ရေတိုက်များ ရေတက်နေသည် (သို့) ရေကျနေသည်။';
$ec_lang['lpn_sysflow_title']='ရေစီးနှုန်း ဟန်ချက်';
$ec_lang['lpn_sysflow_produced']='ထုတ်လုပ်သည်';
$ec_lang['lpn_sysflow_produced_tip']='ရေကန်များနှင့် အနုတ်လိုအင်များမှ ကွန်ရက်ထဲသို့ ဝင်သော စုစုပေါင်း ရေစီးနှုန်း။';
$ec_lang['lpn_sysflow_consumed']='သုံးစွဲသည်';
$ec_lang['lpn_sysflow_consumed_tip']='အပေါင်းလိုအင် အားလုံး၏ စုစုပေါင်း - ဆက်စပ်နေရာများတွင် ကွန်ရက်မှ ထုတ်ယူသော ရေနှင့် ရေကန်ထဲသို့ ဝင်သော ရေစီးနှုန်း မှန်သမျှ။';
$ec_lang['lpn_view_units']='ယူနစ်များ';
// Offered only when more than one file has unsaved changes, which is the only time it beats Save.
$ec_lang['lpn_file_saveall']='အားလုံးကို သိမ်းရန်';
// {n} is a whole number. Assigned at creation as a real, renameable name -- and it is the LOWEST
// number not currently in use, so closing Project 2 makes the next new project Project 2 again. A
// counter that only ever went up would reach "Project 47" in an afternoon and read as a fault.
$ec_lang['lpn_project_numbered']='ပရောဂျက်{n}';
$ec_lang['lpn_project_copy_suffix']='(မိတ္တူ)';
$ec_lang['lpn_project_rename']='အမည်ပြောင်းရန်';
// The File menu. "New" is the same act as the + tab, deliberately: one function, two doors.
$ec_lang['lpn_file_new']='ပရောဂျက်အသစ်…';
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
$ec_lang['lpn_new_coordsys']='သြဒီနိတ်စနစ်';
$ec_lang['lpn_new_coordsys_tip']='သင့်ကွန်ရက်၏ သြဒီနိတ်စနစ်ကို ရွေးချယ်ပါ။ ဤရွေးချယ်မှုကို ပြောင်းနိုင်သည့် တစ်ခုတည်းသောနည်းမှာ ပရောဂျက်အသစ်သို့ "ဖိုင်၊ ပြောင်းလဲရန်…" ဖြစ်ပြီး ထိုပြောင်းလဲမှုသည် ခန့်မှန်းသာဖြစ်သည်။';
// **DELETED 2026-09-25: lpn_new_coordsys_geo / lpn_new_coordsys_geo_tip.** Don't expose the word
// "projection" (dev/session-handoff.md RULINGS); once reworded, both were the identical string
// lpn_convas_epsg / lpn_convas_epsg_tip already carries, so the radio reuses those keys rather than
// keeping a second copy that could drift from Convert as's own wording of the same thing.
$ec_lang['lpn_new_coordsys_local']='ဒေသဆိုင်ရာ၊ ပုံစံဇယား သို့မဟုတ် စိတ်ကြိုက်';
$ec_lang['lpn_new_coordsys_local_tip']='ပထဝီရည်ညွှန်း မပြုလုပ်ထားပါ။ သင့်ကိုယ်ပိုင် နောက်ခံပုံကို တွဲထည့်ပါ (သို့) မထည့်ပါနှင့်။';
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
$ec_lang['lpn_crs_view']='မြေပုံမြင်ကွင်းဖြင့် စစ်ထုတ်ရန်';
$ec_lang['lpn_crs_view_tip']='မြေပုံကြည့်နေသည့် နေရာကို လွှမ်းခြုံသော သြဒီနိတ်စနစ်များကိုသာ ပေးပါ။ စာရင်းတစ်ခုလုံးကို ဖတ်ရန် ၎င်းကို ရှင်းလင်းပါ။';
$ec_lang['lpn_crs_place']='နေရာအမည် ရှာဖွေရန်';
$ec_lang['lpn_crs_place_tip']='ရှာဖွေမှုများကို OpenStreetMap နေရာအမည် ဝန်ဆောင်မှုသို့ ပို့ပြီး ပထမအကြိမ်တွင် ခွင့်ပြုချက် တောင်းသည်။ ပထဝီပရောဂျက်အသစ်သည်လည်း ဤနေရာတွင် တွေ့ရှိသော နေရာမှ စတင်သည်။';
$ec_lang['lpn_crs_search']='ရှာဖွေရန်';
$ec_lang['lpn_crs_name']='သြဒီနိတ်စနစ် အမည် စစ်ထုတ်ရန်';
$ec_lang['lpn_crs_name_tip']='စာရင်းကို စစ်ထုတ်သော စာသား - အမည် သို့မဟုတ် EPSG ကုဒ်တွင် ၎င်းပါသော သြဒီနိတ်စနစ်များကိုသာ ပြသည်။';
$ec_lang['lpn_crs_list_tip']='အထက်ပါ စစ်ထုတ်မှုများကို ကျော်လွန်သော သြဒီနိတ်စနစ်များ။ တစ်ခုကို ရွေးပြီး အိုကေ ကို နှိပ်ပါ။';
// Said rather than left blank: a filter that is on and filtering nothing looks broken.
$ec_lang['lpn_crs_noview']='နေရာတစ်ခုမျှ ရှာဖွေထားခြင်း မရှိသေးသောကြောင့်၊ စာရင်းအပြည့်ကို ပေးထားသည်။ အထက်တွင် နေရာတစ်ခု ရှာဖွေပါ (သို့) စာရင်းကို ကျဉ်းစေရန် မြေပုံကို ဇူးမ်ချဲ့ပါ။';
$ec_lang['lpn_crs_count']='သြဒီနိတ်စနစ် {total} အနက် {n} ခုကို စာရင်းပြုထားသည်။';
// The same count when the list is filtered by the whole network's extent (File, Convert as, Tom
// 2026-09-26: "should automatically filter EPSG CRSes for the displayed area or network extents"),
// so the reader knows why the list is short. The Filter by map view box above still shows them all.
$ec_lang['lpn_crs_count_network']='သြဒီနိတ်စနစ် {total} အနက် {n} ခုသည် ဤကွန်ရက်ကို လွှမ်းခြုံသည်။';
// Shown beside a coordinate system in the chooser, and beside the chosen one in the New project box,
// when this page has no transform for it. Short on purpose: it sits at the end of a register name
// that can already run to 50 characters.
$ec_lang['lpn_crs_unplaceable_mark']='(မြေပုံ မရှိ)';
// Shown beside WGS 84 (EPSG:4326) in the chooser only (Task 775), never on the status strip.
$ec_lang['lpn_crs_suggested_mark']='(အကြံပြုထားသည်)';
// The same fact in a sentence: when such a project is created, and when Go to or place name search
// is used on one. File, Convert as says it in its own words (lpn_convas_no_transform).
$ec_lang['lpn_crs_unplaceable']='{crs} သည် အသုံးပြုနိုင်သော ပရိုဂျက်ရှင် အချက်အလက် မပါသော စာရင်းပါ သြဒီနိတ်စနစ် အနည်းငယ်အနက် တစ်ခု ဖြစ်သည်။ ဆိုလိုသည်မှာ ကမ္ဘာ့မြေပုံ၊ နေရာအမည် ရှာဖွေခြင်းနှင့် DEM အမြင့်များ အလုပ်မလုပ်ပါ။ သင့် သြဒီနိတ်များကို မထိခိုက်ပါ။';
// What the status strip says when a project has no projection at all. The local grid is a plane the
// user declared the meaning of, and it sits nowhere on the Earth.
// **AND WHAT IT SAYS WHEN THE WORLD MAP IS ATTACHED BUT NAMES NO COORDINATE SYSTEM** (Tom,
// 2026-09-17). The custom georeference wizard defines a coordinate system of its own -- an anchor
// point, a scale and a turn -- and no register has a name or a number for it, so the strip says
// that it has one and that it is nobody's. Lower case: it is not a proper name.
$ec_lang['lpn_crs_unnamed']='အမည်မဲ့';
$ec_lang['lpn_crs_none']='ပထဝီရည်ညွှန်း မပြုလုပ်ထားပါ';
// **THE ONE PLACE THIS PAGE NAMES A lat/lon PROJECT'S COORDINATE SYSTEM** (R-218/2026-09-25: Tom
// asked for WGS 84 (EPSG:4326) as an ordinary catalogue entry, so this now reads that entry
// (`crsDisplayName()` in js/looped-network.js) instead of carrying its own wording -- the register's
// own name for 4326 already says what R-218 needed said, and a second string that could drift from
// the catalogue's is one this page no longer needs.
// Edited by TGH 2026-09-07
// Task 584: the page-wide rule stated where it is decided. A new project gets the hard-coded
// defaults; a preference is a template FILE rather than an invisible saved setting.
// Edited by TGH 2026-09-07
$ec_lang['lpn_new_units_tip']='ယူနစ်များနှင့် အခြားဆက်တင်များကို ပရောဂျက်တစ်ခုစီနှင့်အတူ သိမ်းသဖြင့် ဤရွေးချယ်မှုသည် ဤပရောဂျက်တွင်သာ သက်ရောက်ပြီး ဘရောက်ဇာဆက်တင်အဖြစ် မသိမ်းပါ။ ဦးစားပေးချက်များကို ပြန်သုံးရန် အလွတ်ပရောဂျက်ကို ပုံစံပလိတ်အဖြစ် သိမ်းပြီး ပရောဂျက်အသစ်တိုင်းကို ၎င်းမှ စတင်ပါ။';
// A worked example rather than an instruction, in the placeholder where an instruction would be
// read as the answer. Petaluma is the example js/lpn-search.js already uses.
$ec_lang['lpn_new_place_hint']='မန္တလေး၊ မြန်မာ';
// The button that does the thing. "Create", not "OK": a dialog's OK says nothing about what is
// about to happen, and this one makes a project.
$ec_lang['lpn_new_create']='ဖန်တီးရန်';
$ec_lang['lpn_file_open']='ဖွင့်ရန်…';
$ec_lang['lpn_file_save']='သိမ်းရန်';
$ec_lang['lpn_file_saveas']='တခြားအမည်ဖြင့် သိမ်းရန်…';
$ec_lang['lpn_file_revert']='မူရင်းပြန်ယူရန်';
// Recent files (Task 258). "Files", not "projects": a project you closed was discarded, but the file
// it was saved to is still on the disk, and that is what this list reopens.
$ec_lang['lpn_file_recent']='လတ်တလော ဖွင့်ခဲ့သော ဖိုင်များ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_recent_denied']='ထိုဖိုင်ကိုဖွင့်ရန် ခွင့်ပြုချက်မရခဲ့သောကြောင့် မဖွင့်နိုင်ခဲ့ပါ။';
$ec_lang['lpn_recent_gone']='{file} ကို ဖွင့်၍မရပါ။ ၎င်းကို နေရာရွှေ့ထား၊ အမည်ပြောင်းထား သို့မဟုတ် ဖျက်ထားနိုင်သောကြောင့်၊ လတ်တလောစာရင်းမှ ဖယ်ရှားလိုက်ပါသည်။';
// The tab strip. These are titles on small controls, so each has to stand alone with no sentence
// around it.
$ec_lang['lpn_tab_new']='ပရောဂျက်အသစ်';
$ec_lang['lpn_tab_all']='ပရောဂျက်အားလုံး';
$ec_lang['lpn_tab_menu']='ပရောဂျက် မီနူး';
$ec_lang['lpn_tab_duplicate']='ပွားယူရန်';
$ec_lang['lpn_tab_move_left']='ဘယ်ဘက်ရွှေ့ရန်';
$ec_lang['lpn_tab_move_right']='ညာဘက်ရွှေ့ရန်';
$ec_lang['lpn_tab_unsaved']='ဖိုင်တစ်ခုအဖြစ် မသိမ်းဆည်းရသေးပါ';
$ec_lang['lpn_import_bad_file']='ထိုဖိုင်ကို ဤစာမျက်နှာမှ သိမ်းဆည်းထားသော ပရောဂျက်တစ်ခုအဖြစ် ဖတ်၍မရပါ။';
$ec_lang['lpn_import_no_room']='ဤပရောဂျက်ကို ထည့်ရန် ဘရောက်ဇာသိုလှောင်ခန်း လုံလောက်စွာ ကျန်မရှိတော့ပါ။ မလိုအပ်တော့သော ပရောဂျက်တစ်ခုကို ဖျက်ပြီး ထပ်ကြိုးစားပါ။';
// ---- EPANET .inp import (ROADMAP Task 196) ----
// The import REPORTS every difference between the file and what this page can hold, so each
// lpn_inp_drop_* key is one whole sentence naming one thing that changed and why. They are joined
// to a list of asset IDs at render time and to nothing else -- no key here is a fragment of
// another sentence, and none may become one.
// {file} is a file name; {nodes}, {links} and {units} are numbers and a unit name. Word order is
// the translator's to choose.
$ec_lang['lpn_dialog_ok']='အိုကေ';
// **TASK 718** (Tom, 2026-09-25: *"We have three import items. It's probably time for an Import
// sub-menu."*). The three rows -- surveyed points, an EPANET file, and libraries -- now open as a
// fly-out off one row, the same submenu idiom Help > Toolbar already uses. Each row keeps its
// own existing key and tip; only this one row is new.
$ec_lang['lpn_file_import_menu']='တင်သွင်းရန်…';
$ec_lang['lpn_file_import_inp']='EPANET ဖိုင်…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_import_inp_tip']='EPANET ဖိုင်မှ စီမံကိန်းသစ်တစ်ခု ဖန်တီးပါ၊ သို့မဟုတ် စီမံကိန်းတစ်ခု ဖွင့်ထားလျှင် ဖိုင်မှ ၎င်းကို မွမ်းမံပါ။ ဖိုင်သည် .inp ထုတ်ယူမှုပုံစံ (ဦးစားပေး) သို့မဟုတ် မူလ .net ပုံစံ (နောက်ဆုံးရွေးချယ်စရာ) ဖြစ်သည်။ EPANET-MSX မော်ဒယ်ကိုပါ ဖွင့်ရန် ၎င်း၏ .msx ဖိုင်ကို တစ်ပြိုင်နက် ရွေးပါ။';
// The other direction (Task 281). A DOWNLOAD, so the word is Export rather than Save: this page
// keeps no handle on an `.inp` and never writes back to one.
// File > Export is a submenu (Tom, 2026-10-06), so its rows drop the verb the heading carries. The
// two keys above are what the rows were called before it.
$ec_lang['lpn_file_export_menu']='ထုတ်ယူရန်…';
$ec_lang['lpn_file_export_item_inp']='EPANET ဖိုင်…';
$ec_lang['lpn_file_export_item_geojson']='GeoJSON ဖိုင်…';
$ec_lang['lpn_file_export_item_ods']='ODS ဖိုင်…';
$ec_lang['lpn_file_export_item_xlsx']='XLSX ဖိုင်…';
$ec_lang['lpn_file_export_item_csv']='CSV ဖိုင်…';
$ec_lang['lpn_file_export_tables_tip']='ဇယားများ ပင်န်တွင် ပြသည့်အတိုင်း ဇယားများကို ဒေါင်းလုဒ်လုပ်ပါ၊ ဇယားတစ်ခုစီအတွက် (နှင့် သင်ရွေးသော အခြေအနေတစ်ခုစီအတွက်) စာရွက်တစ်ခုစီပါသော အလုပ်စာအုပ်တစ်အုပ်တွင် ဖြစ်ပြီး အချက်အလက်ရှိသော စာရင်းတစ်ခုစီအတွက်လည်း စာရွက်တစ်ခုစီ ပါသည်: ပုံစံများ၊ မျဉ်းကွေးများ၊ ပိုက်အမျိုးအစားများ၊ ဖစ်တင်များ၊ ထိန်းချုပ်မှုများနှင့် စည်းမျဉ်းများ။ ရလဒ်များကို နောက်ဆုံးတွက်ချက်ခဲ့သော အခြေအနေအတွက်သာ ထည့်သွင်းထားသည်။';
$ec_lang['lpn_file_export_csv_tip']='ဇယားများ ပင်န်တွင် ပြသည့်အတိုင်း ဇယားတစ်ခုကို ဒေါင်းလုဒ်လုပ်ပါ။ ဇယားတစ်ခုသည် စာရင်းမပါသော CSV ဖိုင်တစ်ခုအဖြစ် ထွက်သည်။ ဇယားအများ သို့မဟုတ် အခြေအနေအများသည် CSV ဖိုင်များပါ zip ဖိုင်တစ်ခုအဖြစ် ထွက်ပြီး အချက်အလက်ရှိသော စာရင်းတစ်ခုစီအတွက် ဖိုင်တစ်ခုစီ ပါသည်။ ရလဒ်များကို နောက်ဆုံးတွက်ချက်ခဲ့သော အခြေအနေအတွက်သာ ထည့်သွင်းထားသည်။';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_export_inp_tip']='ဤကွန်ရက်ကို EPANET .inp ဖိုင်အဖြစ် ဒေါင်းလုဒ်လုပ်ပါ (သက်ဆိုင်ပါက ၎င်း၏ပုံနှင့်အတူ zip ဖိုင်ထဲတွင်)။ .inp ဖော်မတ်က မသိမ်းနိုင်သည်များကို နောက်မှ စာရင်းပြပေးသည်။';
$ec_lang['lpn_status_inp_exported']='{file} ကို ထုတ်ပြီးပါပြီ။';
$ec_lang['lpn_status_inp_exported_picture']='{zip} ကို ထုတ်ယူပြီး - EPANET ဖိုင် {file}၊ ၎င်း၏ နောက်ခံပုံ {picture} နှင့် ပုံနေရာသတ်မှတ်ဖိုင် {world} တို့ ပါသည်။ ဖိုင်သုံးခုလုံးကို ဖိုလ်ဒါတစ်ခုတည်းတွင် ဖြေချပြီး EPANET တွင် .inp ကို ဖွင့်ပါ၊ ပုံလည်း ၎င်းနှင့်အတူ လာမည်။';
$ec_lang['lpn_status_inp_exported_no_picture']='{file} ကို ထုတ်ယူပြီး။ နောက်ခံပုံကို သိမ်း၍ မရသဖြင့် .inp တွင် မည်သည့်ပုံမျှ မပါပါ၊ EPANET တွင် View > Backdrop > Load ဖြင့် ထည့်ပါ။';
// {n} is a whole number. Said plainly rather than hidden: a file that quietly loses a pump curve is
// the failure this whole feature exists to prevent.
$ec_lang['lpn_inp_export_flat_customers_inactive']='ဤဖောက်သည်များအနက် {n} ဦးကို ဤအခြေအနေတွင် အသက်မဝင်သော ဆက်စပ်နေရာတစ်ခုသို့ သတ်မှတ်ထားသောကြောင့် ၎င်းတို့၏ လိုအင်သည် ဖိုင်ထဲတွင် မပါပါ။';
$ec_lang['lpn_inp_export_flat_inactive_controls']='ဤထိန်းချုပ်မှုများနှင့် စည်းမျဉ်းများသည် ဤအခြေအနေတွင် အသက်မဝင်သော အစိတ်အပိုင်းတစ်ခုကို ရည်ညွှန်းသောကြောင့် ဖိုင်ထဲတွင် မပါပါ - {ids}';
$ec_lang['lpn_inp_export_differences']='.inp ဖော်မတ်က မသိမ်းနိုင်သည့် အရာ {n} ခု။';
$ec_lang['lpn_inp_export_difference_one']='.inp ဖော်မတ်က မသိမ်းနိုင်သော အချက်တစ်ခု။';
$ec_lang['lpn_inp_export_refused']='ဤပရောဂျက်ကို EPANET ဖိုင်အဖြစ် ရေး၍မရပါ - {detail}';
// Task 772: File > Export DXF file. The model's data for AutoCAD and other CAD programs.
$ec_lang['lpn_file_export_item_dxf']='DXF ဖိုင်…';
$ec_lang['lpn_file_export_dxf_tip']='ဤကွန်ရက်ကို AutoCAD နှင့် အခြား CAD ပရိုဂရမ်များအတွက် ဒေါင်းလုဒ်လုပ်ပါ။ node များကို သင်္ကေတ ဘလောက်များအဖြစ်၊ ပိုက်လိုင်းများ၊ ရေတင်စက်များနှင့် ဗားလ်များကို polyline များအဖြစ် ရေးသားပြီး အစိတ်အပိုင်းတိုင်းတွင် ၎င်း၏ ID နှင့် ဂုဏ်သတ္တိတန်ဖိုးများကို ပရောဂျက်ယူနစ်များဖြင့် ဘလောက် attribute များအဖြစ် ထည့်သည်။';
$ec_lang['lpn_dxf_export_no_utm']='DXF ဖိုင်ကို မရေးသားခဲ့ပါ - ဤကွန်ရက်သည် UTM ကာမိသော လတ္တီတွဒ်များ (80° S မှ 84° N) ပြင်ပတွင် ရှိပြီး ပုံဆွဲရန်အတွက် ပြားချပ်သော ဂရစ်တစ်ခု လိုအပ်သည်။';
$ec_lang['lpn_dxf_export_refused']='DXF ဖိုင်ကို မရေးသားခဲ့ပါ - လိုအပ်သော ကိုအော်ဒိနိတ် ပြောင်းလဲမှု မတင်နိုင်ခဲ့ပါ။ ချိတ်ဆက်မှုကို စစ်ဆေးပြီး ထပ်ကြိုးစားပါ။';
$ec_lang['lpn_dxf_export_failed']='DXF ဖိုင်ကို မရေးသားခဲ့ပါ - ဤစာမျက်နှာရှိ အမှားတစ်ခုကြောင့် ရပ်သွားသည် ({error})။';
// The read-me written into the file as a block of attributes, on a layer that does not plot; the
// file writes it in capital letters. Each says what
// the coordinates are and claims no coordinate system the file does not have. {unit} is a length
// unit as written in English (ft, m), not translated; {crs} is a coordinate system name with its EPSG code.
$ec_lang['lpn_dxf_note_grid']='သြဒီနိတ်များ - ဤပရောဂျက်၏ X နှင့် Y ကို {unit} ဖြင့်။ သြဒီနိတ်စနစ် မဖော်ပြထားပါ။';
$ec_lang['lpn_dxf_note_crs']='ကိုအော်ဒိနိတ်များ - {crs}၊ ဤပရောဂျက်က ဖော်ပြထားသည့်အတိုင်း။';
$ec_lang['lpn_dxf_note_geo']='ကိုအော်ဒိနိတ်များ - {crs}၊ မီတာဖြင့်၊ လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ် မဟုတ်ပါ။ ပရောဂျက်၏ လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ်များကို ထိုဂရစ်သို့ ပြောင်းထားသည်။';
$ec_lang['lpn_dxf_exported_geo']='{file} ကို ထုတ်ယူပြီးပါပြီ။ ၎င်း၏ ကိုအော်ဒိနိတ်များမှာ {crs} ဖြစ်ပြီး မီတာဖြင့်ဖြစ်ကာ လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ် မဟုတ်ပါ။';
// {prefix} is the layer-name prefix, C-WATR-MODL-; {example} is a whole layer name such as
// C-WATR-MODL-NODE-BASE.
$ec_lang['lpn_dxf_note_blocks']='အလွှာများကို {prefix}၊ အစိတ်အပိုင်းကုဒ်၊ ကြားကပ်မျဉ်းတို နှင့် အစားထိုးရွေးချယ်မှု အစီအစဉ်ဖြင့် အမည်ပေးထားသည်၊ ဥပမာ {example}။ အစိတ်အပိုင်းတစ်ခုစီသည် စကေး 1 ဖြင့် ထည့်ထားသော ဘလောက်တစ်ခုဖြစ်ပြီး attribute များသည် အမြင့် ယူနစ် 1 ရှိသည်၊ စာလုံးအမြင့်ကို သတ်မှတ်ရန် ဘလောက်များကို စကေးချဲ့ပါ။ attribute တိုင်းကို မြင်ရပြီး အစိတ်အပိုင်းတစ်ခု၏ attribute များကို ၎င်း၏ သင်္ကေတဘေးတွင် ကော်လံတစ်ခုအဖြစ် ထပ်ထားသည်။';
// {n} is a whole number; {max} is 2049. Each shortened value ends in three periods (...).
$ec_lang['lpn_dxf_note_shortened']='DXF ဖိုင်က ခွင့်ပြုသည်ထက် ပိုရှည်သော တန်ဖိုးများ ({max} လုံး) - {n}။ တစ်ခုစီကို အတိုချုံ့ပြီး အစက်သုံးစက်ဖြင့် အဆုံးသတ်ထားသည်။';
// {n} is a whole number; {tag} is an attribute tag in capitals, BASE_DEMAND in English.
$ec_lang['lpn_dxf_note_categories']='လိုအင်အမျိုးအစား တစ်ခုထက်ပိုရှိသော ဆက်စပ်နေရာများ - {n}။ ၎င်းတို့၏ {tag} attribute သည် အမျိုးအစားအားလုံး၏ အခြေခံလိုအင်များ၏ ပေါင်းလဒ်ကို ထိန်းထားသည်။';
// GeoJSON export (Task 728). The command is worded like Export EPANET file. Positions in a GeoJSON
// file are always longitude and latitude (RFC 7946), so a project with no place on the Earth is
// refused and told how to get one, never written with an invented coordinate system.
$ec_lang['lpn_file_export_geojson_tip']='QGIS၊ ArcGIS Pro နှင့် အခြား GIS ပရိုဂရမ်များအတွက် ဤကွန်ရက်ကို GeoJSON ဖိုင်အဖြစ် ဒေါင်းလုဒ်လုပ်ပါ။ ဆက်စပ်နေရာများ၊ ရေတိုက်များနှင့် ရေကန်များသည် အမှတ်များ ဖြစ်ပြီး ပိုက်လိုင်းများ၊ ရေတင်စက်များနှင့် ဗားလ်များသည် ၎င်းတို့၏ အကွေ့မှတ်များအတိုင်း လိုက်သော မျဉ်းများ ဖြစ်သည်။ တည်နေရာများသည် လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ် ဖြစ်သည်။ ရလဒ်များကို ကွန်ရက် ဖြေရှင်းပြီးမှသာ ထည့်သွင်းသည်။';
// Workspace export and import (Tom, 2026-10-07). {file}, {n}, {r}, {u} and {version} are filled in by the page.
$ec_lang['lpn_file_export_item_workspace']='လုပ်ငန်းခွင်…';
$ec_lang['lpn_file_export_workspace_tip']='ဤစာမျက်နှာ၏ အပြင်အဆင်ကို ကိုင်ထားသော ဖိုင်သေးတစ်ခုကို ဒေါင်းလုဒ်လုပ်ပါ: ပင်န်များ၊ ဇယားကော်လံများနှင့် သေတ္တာများ ထားရှိရာ၊ ၎င်းတို့၏ အရွယ်အစားများ၊ မည်သည့်အရာများ ဖွင့်ထား၊ ဒေါ့ခ်ချထား သို့မဟုတ် ဝှက်ထားသည်နှင့် မည်သည့် အကူအညီ ပူဖောင်းများနှင့် ညွှန်ပြကတ်ကို ပြသည်ကဲ့သို့ ဤစာမျက်နှာ၏ ပြသမှု ရွေးချယ်စရာများ။ သင့်စီမံကိန်းများ၊ စီမံကိန်း ဆက်တင်များနှင့် ကွတ်ကီးများ (ဘာသာစကား၊ ခွင့်ပြုချက်၊ ယူနစ်များ) မပါဝင်ပါ။ အခြားဖန်သားပြင် သို့မဟုတ် ဘရောက်ဇာတွင် ဖိုင်၊ တင်သွင်းရန်၊ လုပ်ငန်းခွင်ဖြင့် တင်ပါ။';
$ec_lang['lpn_file_import_workspace']='လုပ်ငန်းခွင်…';
$ec_lang['lpn_file_import_workspace_tip']='ဖိုင်၊ ထုတ်ယူရန်၊ လုပ်ငန်းခွင်ဖြင့် သိမ်းထားသော လုပ်ငန်းခွင်ဖိုင်ကို အသုံးချပါ: ပင်န်များ၊ ဇယားကော်လံများနှင့် သေတ္တာများ၏ အပြင်အဆင်နှင့် မည်သည့် အကူအညီ ပူဖောင်းများနှင့် ညွှန်ပြကတ်ကို ပြသည်ကဲ့သို့ ဤစာမျက်နှာ၏ ပြသမှု ရွေးချယ်စရာများ။ သင့်စီမံကိန်းများနှင့် ကွတ်ကီးများကို မထိပါ။';
$ec_lang['lpn_workspace_exported']='လုပ်ငန်းခွင်ကို {file} သို့ သိမ်းပြီးပါပြီ - ဆက်တင် {n} ခု။';
$ec_lang['lpn_workspace_imported']='လုပ်ငန်းခွင်ကို {file} မှ အသုံးပြုပြီးပါပြီ။ အသုံးပြုထားသော ဆက်တင်များ - {n}။ မူလတန်ဖိုးသို့ ပြန်ထားသည်များ - {r}။';
$ec_lang['lpn_workspace_ignored']='အသိအမှတ်မပြုသောကြောင့် လျစ်လျူရှုထားသော ထည့်သွင်းချက်များ - {u}။';
$ec_lang['lpn_workspace_refused_unreadable']='ဤဖိုင်ကို လုပ်ငန်းခွင်အဖြစ် ဖတ်၍မရသဖြင့် ဘာမျှ မပြောင်းလဲခဲ့ပါ။';
$ec_lang['lpn_workspace_refused_format']='ဤစာမျက်နှာက သိမ်းထားသော လုပ်ငန်းခွင်ဖိုင် မဟုတ်သဖြင့် ဘာမျှ မပြောင်းလဲခဲ့ပါ။';
$ec_lang['lpn_workspace_refused_newer']='ဤလုပ်ငန်းခွင်ဖိုင်ကို ဤစာမျက်နှာ၏ ဗားရှင်းအသစ်က သိမ်းထားသဖြင့် (ဖော်မတ် {version}) ဘာမျှ မပြောင်းလဲခဲ့ပါ။';
$ec_lang['lpn_workspace_confirm']='ဤဘရောက်ဇာ၏ လုပ်ငန်းခွင် အပြင်အဆင်ကို ဖိုင်ထဲရှိ အပြင်အဆင်ဖြင့် အစားထိုးမလား။';
$ec_lang['lpn_workspace_refused_storage']='ဘရောက်ဇာ သိုလှောင်ခန်း ပြည့်နေသည် သို့မဟုတ် မရနိုင်သဖြင့် လုပ်ငန်းခွင်ကို မအသုံးပြုခဲ့ပါ။';
$ec_lang['lpn_geojson_refused_local']='GeoJSON ဖိုင်တွင် လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ်သာ ရှိပြီး ဤပရောဂျက်ကို ကမ္ဘာမြေပေါ်တွင် နေရာမရှိသော ဒေသတွင်းကွက်ကွက်ပေါ်တွင် ရေးဆွဲထားသည်။ အရင်ဆုံး မြေပုံ၊ ကမ္ဘာ့မြေပုံ၊ တွဲထည့်ရန် ဖြင့် ကမ္ဘာမြေပေါ်သို့ တွဲပြီးမှ ထပ်မံထုတ်ယူပါ။';
$ec_lang['lpn_geojson_refused_range']='ဤတည်နေရာများသည် မှန်ကန်သော လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ် မဟုတ်ပါ - {detail}';
$ec_lang['lpn_geojson_refused_crs']='ဤပရောဂျက်၏ သြဒီနိတ်စနစ် ({detail}) ကို ဤစာမျက်နှာက မသိသဖြင့် ၎င်း၏ တည်နေရာများကို လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ်သို့ ပြောင်း၍ မရပါ။ ဤစာမျက်နှာ သိသောစနစ်တစ်ခုသို့ ပရောဂျက်ကို ကူးရန် ပြောင်းလဲရန်… ကို အသုံးပြုပြီးမှ ထပ်မံထုတ်ယူပါ။';
$ec_lang['lpn_geojson_refused_empty']='ထုတ်ယူစရာ မရှိသေးပါ။ အရင်ဆုံး ကွန်ရက်တစ်ခု ရေးဆွဲပါ သို့မဟုတ် ဖွင့်ပါ။';
$ec_lang['lpn_geojson_results_in']='မျက်နှာပြင်ပေါ်ရှိ ရလဒ်များ ပါဝင်သည်။';
$ec_lang['lpn_geojson_results_out']='ကွန်ရက်ကို မဖြေရှင်းရသေးသဖြင့် ရလဒ်များ မပါဝင်ပါ။';
$ec_lang['lpn_inp_bad_file']='ထိုဖိုင်ကို EPANET ကွန်ရက်ဖိုင်တစ်ခုအဖြစ် ဖတ်၍မရပါ။';
// EPANET has two file formats. This one is about the BINARY .net that its Windows program saves;
// the way out named here always works, so keep the instruction in the message rather than leaving
// the reader to guess.
$ec_lang['lpn_net_bad_file']='ဤဖိုင်သည် EPANET .net ဖိုင်နှင့် တူပါသည်၊ သို့သော် ဤစာမျက်နှာက ၎င်းကို ဖတ်၍မရပါ။ EPANET တွင် ၎င်းကိုဖွင့်ပြီး ဖိုင် > တင်ပို့ရန် > ကွန်ရက် ညွှန်ကြားချက်ကို သုံး၍ .inp ဖိုင်တစ်ခုအဖြစ် သိမ်းဆည်းပြီးမှ ထိုဖိုင်ကို တင်သွင်းပါ။';
$ec_lang['lpn_inp_report_heading']='{file} ကို တင်သွင်းပြီးပါပြီ';
$ec_lang['lpn_inp_report_counts']='ဆက်စပ်နေရာ၊ ရေကန်နှင့် ရေတိုက် {nodes} ခု၊ ပိုက်လိုင်း၊ ရေတင်စက်နှင့် ဗားလ် {links} ခု၊ {units} ဖြင့်။';
$ec_lang['lpn_inp_report_clean']='ဖိုင်ရှိ ဒေတာအားလုံးကို တင်သွင်းခဲ့သည်။ မည်သည့်အရာမျှ မချန်ခဲ့ပါ။';
$ec_lang['lpn_inp_report_label_anchor']='စာသား အညွှန်းများကို EPANET ချထားသည့်အတိုင်း၊ ၎င်းတို့၏ ဘယ်ဘက်အပေါ်ထောင့်မှစ၍ ချထားပါသည်။';
// **R-219; Tom, 2026-09-24, answering R-190**: dropping the "These are already lat/lon" button in
// favor of typing 1 for Step 2's Ground distance field means both Import and Convert as have to say
// that door still exists. Shown for any file that lands as a plain XY drawing -- Feet, Meters, None
// or no [BACKDROP] line at all, never only "None" -- because none of those states a real coordinate
// system either. See showInpReport() in js/looped-network.js.
$ec_lang['lpn_inp_report_no_crs']='EPANET ဖိုင်များတွင် သြဒီနိတ်စနစ် မပါဝင်ပါ၊ သို့ဖြစ်၍ ဤဖိုင်ကို အစပိုင်းတွင် ပထဝီအညွှန်း မတပ်ထားပါ။ ကမ္ဘာ့မြေပုံပေါ်တွင် ချထားလိုပါက၊ မြေပုံ > ကမ္ဘာ့မြေပုံ… ကို သုံးပါ။ ၎င်း၏ သြဒီနိတ်များကို ပြောင်းလဲလိုပါက၊ ဖိုင် > ပြောင်းလဲရန်… ကို သုံးပါ။';
$ec_lang['lpn_inp_backdrop_attach']='{file} ကို တွဲထည့်ရန်…';
$ec_lang['lpn_inp_backdrop_attach_tip']='ဝဘ်စာမျက်နှာသည် ဆက်စပ်ဖိုင်ကို အလိုအလျောက် မဖွင့်နိုင်ပါ။ သတ်မှတ်ထားသည့်အတိုင်း နေရာချထားရန် နောက်ခံဖိုင်ကို ရွေးပါ။';
$ec_lang['lpn_inp_backdrop_attached']='{file} ကို တွဲထည့်ပြီး၊ ဖိုင်က သတ်မှတ်ထားသည့် နေရာတွင် ထားသည်။';
$ec_lang['lpn_inp_backdrop_attached_other']='{picked} ကို တွဲထည့်ပြီး၊ ဖိုင်က သတ်မှတ်ထားသည့် နေရာတွင် ထားသည်။ ဖိုင်တွင် အမည်ပါသည်မှာ {file} ဖြစ်ပြီး မတူညီသော အမည်ဖြစ်သည်။';
$ec_lang['lpn_inp_report_lead']='ဤစာမျက်နှာသည် EPANET ၏ အင်္ဂါရပ်အားလုံးကို မသုံးသော်လည်း ဖိုင်ရှိ ဒေတာတစ်ခုမျှ မဖယ်ပစ်ပါ။ အောက်ပါစာရင်းသည် ဖိုင်တွင်ရှိပြီး ထိန်းထားသော်လည်း မသုံးသည့် ဒေတာနှင့် တင်သွင်းစဉ်အတွင်း ပြုလုပ်ခဲ့သော ပြောင်းလဲမှုများကို ပြသည် -';
$ec_lang['lpn_inp_drop_headloss']='ဤဖိုင်သည် Hazen-Williams ဖော်မြူလာကို မသုံးပါ။ ဤစာမျက်နှာသည် Hazen-Williams ဖြင့် တွက်ချက်သဖြင့် ပိုက်လိုင်းကြမ်းတမ်းမှုဂဏန်းများကို ရေးထားသည့်အတိုင်း ထားသော်လည်း ဤနေရာရှိ ရလဒ်များသည် EPANET ရှိ ရလဒ်များနှင့် မကိုက်ညီပါ။';
$ec_lang['lpn_inp_drop_tank_curve']='ဤရေတိုက်များသည် နံရံတည့်သော ရေတိုက်များ မဟုတ်ပါ - ဖိုင်သည် ၎င်းတို့၏ ပုံသဏ္ဍာန်ကို ပမာဏကွေးမျဉ်းအဖြစ် ပေးထားသည်။ ကွေးမျဉ်းကို စာရင်းများ ဘောက်စ်တွင် ထားပြီး ရေတိုက်က ၎င်းကို ဆက်ရည်ညွှန်းကာ extended period simulation သည် ရေတိုက်ပြည့်ခြင်း၊ ကျခြင်းအတွက် ရေအနက်ကို တွက်ရာတွင် သုံးသည်။ ရေမျက်နှာပြင်သည် ဖိုင်တွင် ဖော်ပြထားသော အနက်တွင် ရှိသဖြင့် တစ်ကာလတည်း ခွဲခြမ်းစိတ်ဖြာမှုကို မထိခိုက်ပါ။ ဖိုင်ရှိ အချင်းကို ကွေးမျဉ်းဘေးတွင် ထားပြီး ကွေးမျဉ်းမရှိသော ရေတိုက်ကို ရေးဆွဲရန်နှင့် ဖြေရှင်းရန် သုံးသည်။';
// Three outcomes a valve in a file can meet, one string each (Task 248 phase 2). Only the last is
// a loss; the first two are reported because the reader deserves to know what became of a valve
// their file states, not because anything was thrown away.
$ec_lang['lpn_inp_drop_tcv']='ဤညှစ်ဗားလ်များကို ဖိုင်တွင် ဖော်ပြထားသော ဆုံးရှုံးမှုဖြင့် ညှစ်ဗားလ်များအဖြစ် တင်သွင်းခဲ့သည်။';
$ec_lang['lpn_inp_drop_valve_active']='ဤဗားလ်များသည် ဖိအား သို့မဟုတ် ရေစီးနှုန်းကို ထိန်းပြီး ၎င်းတို့၏ အနေအထားသည် ဟိုက်ဒရောလစ် အခြေအနေအလိုက် ပြောင်းသည်။ ၎င်းတို့ကို ဒေတာ မဆုံးရှုံးဘဲ တင်သွင်းခဲ့ပြီး ဤစာမျက်နှာက ၎င်းတို့ကို ဖြေရှင်းသည်။';
$ec_lang['lpn_inp_drop_valve']='ဤဗားလ်များကို ကွေးမျဉ်းဖြင့် သို့မဟုတ် ပုံသေဖိအားကျဆင်းမှုဖြင့် ဖော်ပြထားပြီး တင်သွင်းသည့်အခါ ဤစာမျက်နှာက ၎င်းတို့ကို မသိမ်းနိုင်ခဲ့ပါ။ ၎င်းတို့ကို ဖွင့်ထားသော ပိုက်လိုင်းများအဖြစ် တင်သွင်းခဲ့သဖြင့် ကွန်ရက်သည် ချိတ်ဆက်နေသော်လည်း ထိုနေရာများတွင် ဖိအားနှင့် ရေစီးနှုန်းကို မထိန်းပါ။';
$ec_lang['lpn_inp_drop_cv']='EPANET တွင် ဤပိုက်လိုင်းများသည် ရေစီးနှုန်းကို တစ်ဖက်တည်းသာ ခွင့်ပြုသည် (စစ်ဗားလ်များ)။ ၎င်းတို့ကို သာမန်ပိုက်လိုင်းများအဖြစ် တင်သွင်းခဲ့သဖြင့် ယခု ရေစီးနှုန်းသည် မည်သည့်လမ်းကြောင်းဖြင့်မဆို ဖြတ်နိုင်သည်။';
$ec_lang['lpn_inp_drop_demands']='ဤဆက်စပ်နေရာများတွင် လိုအင် တစ်ခုထက်ပို၍ ရှိခဲ့ပါသည်။ လိုအင်များကို ဤစာမျက်နှာက ကိုင်ဆောင်သည့် တစ်ခုတည်းသော လိုအင်ထဲသို့ ပေါင်းထည့်လိုက်ပါသည်။';
$ec_lang['lpn_inp_drop_patterns']='extended period simulation မော်ဂျူး မတင်နိုင်သဖြင့် ဤစာမျက်နှာသည် လိုအင်ပုံစံများကို မဖတ်ခဲ့ပါ။ လိုအင်တိုင်းသည် ဖိုင်တွင် ဖော်ပြထားသော တန်ဖိုး ဖြစ်သည်။';
$ec_lang['lpn_inp_drop_demand_pattern']='ဤဆက်စပ်နေရာများတွင် လည်ပတ်မှုတစ်လျှောက် ပြောင်းလဲသော လိုအင်များ ရှိသည်။ ၎င်းတို့၏ ပုံစံများကို အပြည့်အဝ တင်သွင်းခဲ့ပြီး ပြထားသော လိုအင်သည် နာရီပေါ်ရှိ အချိန်၏ တန်ဖိုးဖြစ်သည်။';
$ec_lang['lpn_inp_drop_emitters']='ဤဆက်စပ်နေရာများတွင် ရေဖျန်းစက် (သို့) ယိုစိမ့်မှု ကိန်းရှိပါသည်။ ၎င်းကို ဆက်ထားပြီး ဖြေရှင်းလျက်ရှိသော်လည်း၊ ၎င်းကို ကြည့်ရန် (သို့) ပြောင်းလဲရန် ဤစာမျက်နှာတွင် နေရာမရှိသေးပါ။';
$ec_lang['lpn_inp_drop_curve_long']='ဤရေတင်စက် ကွေးမျဉ်းတွင် အမှတ် သုံးခုထက် ပိုရှိခဲ့ပါသည်။ ဤစာမျက်နှာသည် အများဆုံး အမှတ်သုံးခုအထိသာ ကွေးမျဉ်းကို လိုက်လျောညီထွေဖြစ်အောင် ချိန်ညှိသောကြောင့်၊ ၎င်း၏ အနိမ့်ဆုံး၊ အလယ်အလတ်နှင့် အမြင့်ဆုံး အမှတ်များကို ဆက်ထားပါသည်။';
$ec_lang['lpn_inp_drop_curve_missing']='ဤရေတင်စက်သည် ဖိုင်တွင်မရှိသော ကွေးမျဉ်းတစ်ခုကို ရည်ညွှန်းသည်။ ရေတင်စက်ကို ကွေးမျဉ်းမပါဘဲ တင်သွင်းခဲ့သဖြင့် ဖိမြင့်ဆင့် မပေါင်းထည့်ပါ။';
$ec_lang['lpn_inp_drop_head_pattern']='ဤရေကန်များတွင် လည်ပတ်မှုတစ်လျှောက် ပြောင်းလဲသော ဖိမြင့်ဆင့် ရှိသည်။ ၎င်းတို့၏ ပုံစံများကို အပြည့်အဝ တင်သွင်းခဲ့ပြီး ပြထားသော ရေမျက်နှာပြင်အမြင့်သည် နာရီပေါ်ရှိ အချိန်၏ တန်ဖိုးဖြစ်သည်။';
$ec_lang['lpn_inp_drop_pump_speed']='ဤရေတင်စက်များသည် ၎င်းတို့၏ ကွေးမျဉ်းကို တိုင်းတာခဲ့သော မြန်နှုန်းမဟုတ်သည့် မြန်နှုန်းဖြင့် လည်ပတ်သည်၊ သို့မဟုတ် လည်ပတ်မှုတစ်လျှောက် မြန်နှုန်း ပြောင်းလဲသည်။ မြန်နှုန်းနှင့် ၎င်း၏ပုံစံကို အပြည့်အဝ တင်သွင်းခဲ့ပြီး ပြထားသော ဖိမြင့်ဆင့်သည် နာရီပေါ်ရှိ အချိန်၏ တန်ဖိုးဖြစ်သည်။';
$ec_lang['lpn_inp_drop_setting']='ဤပိုက်လိုင်း၊ ရေတင်စက်နှင့် ဗားလ်များတွင် ဤစာမျက်နှာ မသိမ်းနိုင်သော ဆက်တင်တစ်ခု ရှိသည်။ ၎င်းတို့ကို ဖွင့်ထားသည့်အတိုင်း တင်သွင်းခဲ့သည်။';
$ec_lang['lpn_inp_drop_rules']='ဤဖိုင်တွင် စည်းမျဉ်းအခြေပြု ထိန်းချုပ်မှုများ ရှိသည်။ ဤစာမျက်နှာသည် ၎င်းတို့ကို ဖတ်ပြီး အသုံးပြုသည်။ မော်ဒယ်ကို လည်ပတ်သောအခါ စည်းမျဉ်းများကို အသုံးပြုပြီး ၎င်းတို့ရှိ ရေအနက်၊ ဖိအားနှင့် ရေစီးနှုန်းတိုင်းကို ဤပရောဂျက် ပြသသော ယူနစ်များသို့ ပြောင်းသည်။ စည်းမျဉ်းကို ကြည့်ရန် သို့မဟုတ် တည်းဖြတ်ရန် စာရင်းများ၊ စည်းမျဉ်းများ ကို ဖွင့်ပါ။ စည်းမျဉ်းများကို ဖိုင်တွင် ဖော်ပြထားသည့်အတိုင်း ထားပြီး EPANET ဖိုင်သိမ်းလျှင် ပြန်ရေးသည်။';
$ec_lang['lpn_inp_drop_eps']='ဤဖိုင်သည် အချိန်ကာလရှည် တုပတွက်ချက်မှု (extended period simulation) ကို ဖော်ပြသည်။ ဤစာမျက်နှာ၏ extended period simulation မော်ဂျူး မတင်နိုင်သဖြင့် စတင်အခြေအနေများကိုသာ တင်သွင်းခဲ့သည်။';
$ec_lang['lpn_inp_drop_quality']='ဤဖိုင်သည် ရေအရည်အသွေးကို ဖော်ပြသည် - ပိုက်များနှင့် ရေတိုက်များရှိ စတင်ပါဝင်ပမာဏများနှင့် တုံ့ပြန်မှုနှုန်းများ။ ဤစာမျက်နှာသည် ထိုတန်ဖိုးများကို ဖတ်ပြီး သုံးသည်။ ဆက်တင်များ၊ တွက်ချက်မှု၊ ရေအရည်အသွေး တွင် ဓာတုပစ္စည်းတစ်ခု ရွေးပြီး မော်ဒယ်ကို လည်ပတ်ပါက လည်ပတ်မှုတစ်လျှောက် ကွန်ရက်တစ်ခုလုံးရှိ ပါဝင်ပမာဏများကို တွက်ချက်သည်။ လိုင်းများကို ထားပြီး EPANET ဖိုင်သိမ်းလျှင် ပြန်ရေးသည်။';
$ec_lang['lpn_inp_drop_sources_mixing']='ဤဖိုင်သည် ဓာတုပစ္စည်းတစ်ခုကို ကွန်ရက်ထဲသို့ ထည့်သည့်နေရာနှင့် ရေတိုက်တစ်ခုစီတွင် ရေ မည်သို့ရောနှောသည်ကို ဖော်ပြသည်။ ရင်းမြစ်တစ်ခုစီကို ၎င်းသက်ရောက်သော node တွင် ပြပြီး ရေတိုက်တစ်ခုစီသည် ၎င်း၏ ရောနှောမှုမော်ဒယ်ကို ပြသည်။ နှစ်ခုလုံးကို စုစုပေါင်း လည်ပတ်ချိန်ဖြင့် ကွန်ရက်ကို လည်ပတ်သည့်အခါ သုံးသည်။';
$ec_lang['lpn_inp_drop_energy']='ဤ EPANET ဖိုင်တွင် ရေတင်ကုန်ကျစရိတ် မော်ဒယ်လုပ်ခြင်း ဒေတာများ ပါဝင်သည်။ ဤစာမျက်နှာက ၎င်းကို ဖတ်ပြီး အသုံးပြုသည်။ EPANET အင်ဂျင်ဖြင့် မော်ဒယ်ကို run လုပ်ပြီးနောက်၊ ရေတင်စက်တစ်ခုစီ မည်မျှကြာ run လုပ်ခဲ့သည်၊ မည်မျှ ပါဝါ သုံးခဲ့သည်၊ မည်မျှ စွမ်းအင် သုံးခဲ့သည်၊ ကုန်ကျစရိတ် မည်မျှ ရှိသည်ကို ကြည့်ရန် ရေ၊ အစီရင်ခံစာများ၊ ရေတင်စက် စွမ်းအင် ကို ဖွင့်ပါ။ ဤစာကြောင်းများကို ဆက်ထိန်းသိမ်းထားပြီး EPANET ဖိုင်တစ်ခု သိမ်းလိုက်ပါက ၎င်းတို့ကို ပြန်ရေးပေးမည်။';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_tags']='ဤဖိုင်သည် ဆက်စပ်နေရာ၊ ပိုက်လိုင်း သို့မဟုတ် အခြားအစိတ်အပိုင်း အချို့သို့ တဂ်များ သတ်မှတ်သည်။ တဂ်တိုင်းကို တင်သွင်းခဲ့ပြီး ၎င်း၏ အစိတ်အပိုင်း၏ ဂုဏ်သတ္တိများတွင် ပေါ်ကာ ကြည့်ရှုနိုင်သည် သို့မဟုတ် တည်းဖြတ်နိုင်သည်။';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_report']='ဤဖိုင်တွင် EPANET အစီရင်ခံစာဖော်မတ် ဆက်တင်များ ပါသည်။ လည်ပတ်မှု အစီရင်ခံစာကို အစီရင်ခံစာများ၊ လည်ပတ်မှု တွင် ရနိုင်သော်လည်း ဤဆက်တင်များ သတ်မှတ်သော ဖော်မတ်အစား စံ EPANET ဖော်မတ်ကို သုံးသည်။ လိုင်းများကို ထားပြီး EPANET ဖိုင်သိမ်းလျှင် ပြန်ရေးသည်။';
$ec_lang['lpn_inp_drop_sections']='ဤဖိုင်တွင် ဤစာမျက်နှာက လုံးဝ မဖတ်သော အပိုင်းတစ်ခု ပါရှိသည်။ ဤနေရာတွင် ၎င်းကို အသုံးမပြုပါ။ ၎င်းကို အပြည့်အစုံ ဆက်ထိန်းသိမ်းထားပြီး၊ EPANET ဖိုင်တစ်ခု သိမ်းလိုက်ပါက ၎င်းကို ပြန်ရေးပေးမည်။';
$ec_lang['lpn_inp_drop_comments']='ဤဖိုင်၏ ပုံစံများတွင် ပါရှိသော ဤမှတ်ချက်လိုင်းများကို မတင်သွင်းခဲ့ပါ၊ အကြောင်းမှာ ဤစာမျက်နှာတွင် ၎င်းတို့ကို ထားရန် နေရာမရှိသောကြောင့် ဖြစ်သည် (ဥပမာ ပုံစံတစ်ခု၏ အတန်းများကြား)။ ပုံစံတိုင်းကို အပြည့်အဝ တင်သွင်းခဲ့သည်။';
$ec_lang['lpn_inp_drop_file_options']='ဤဖိုင်သည် အကူအညီဖိုင်တစ်ခုကို ရည်ညွှန်းသည် - သြဒီနိတ်များပါသော Map သို့မဟုတ် ယခင်တွက်ချက်ပြီး ဟိုက်ဒရောလစ်များပါသော Hydraulics။ ဤစာမျက်နှာသည် နှစ်ခုလုံးကို မဖွင့်နိုင်သဖြင့် လိုင်းများကို ရှိသည့်အတိုင်း ထားပြီး EPANET ဖိုင်သိမ်းလျှင် ပြန်ရေးသည်။';
$ec_lang['lpn_inp_drop_other_options']='ဤဖိုင်သည် ဤစာမျက်နှာက မဖတ်သော ရွေးချယ်စရာများကို ဖော်ပြသည်။ ဤနေရာတွင် ၎င်းတို့ကို အသုံးမပြုပါ။ ၎င်းတို့ကို ဆက်ထိန်းသိမ်းထားပြီး၊ EPANET ဖိုင်တစ်ခု သိမ်းလိုက်ပါက ၎င်းတို့ကို ပြန်ရေးပေးမည်။';
$ec_lang['lpn_inp_drop_net_options']='ဤ EPANET .net ဖိုင်သည် ဤစာမျက်နှာတွင် ထိန်းချုပ်မှု မရှိသော ဆက်တင်များကို ဖော်ပြထားသောကြောင့်၊ ၎င်းတို့၏ တန်ဖိုးများကို ဆက်ကူးမည့်အစား ဤနေရာတွင် စာရင်းပြုစုထားသည်။ ကျန်အားလုံးကို ဆက်ကူးထားသည်။ ၎င်းတို့ လိုအပ်ပါက EPANET တွင် ဖိုင်ကို ဖွင့်ပြီး File, Export, Network ကို သုံးကာ .inp ဖိုင်တစ်ခုအဖြစ် သိမ်းပြီး၊ ထိုဖိုင်ကို တင်သွင်းပါ။';
// Edited by TGH 2026-09-07
$ec_lang['lpn_net_emergency']='ဤသည် EPANET .net ဖိုင်၊ EPANET ၏ မူလပရောဂျက်ဖော်မတ် ဖြစ်သည်။ ထိုဖော်မတ်အတွက် ထုတ်ပြန်ထားသော သတ်မှတ်ချက် မရှိပါ။ ဤစာမျက်နှာသည် နမူနာဖိုင်များမှ ခန့်မှန်းထားသော ဖော်မတ်ကို သုံး၍ ဖတ်သဖြင့် .inp ဖိုင် မရနိုင်မှသာ သုံးပါ။ .inp ဖိုင်သည် အခြားပရိုဂရမ်များ ဖတ်သော မှတ်တမ်းတင်ထားသည့် ဖော်မတ်ဖြစ်သည် - EPANET တွင် File, Export, Network ဖြင့် တစ်ခုရေးပြီး ဖြစ်နိုင်လျှင် ထိုဖိုင်ကို အစားတင်သွင်းပါ။';
$ec_lang['lpn_inp_drop_backdrop']='ဤဖိုင်သည် နောက်ခံပုံတစ်ခု၏အမည်ကို ဖော်ပြထားသော်လည်း ပုံကိုယ်တိုင်ကို မပါဝင်ပါ။ ဖိုင် > နောက်ခံပုံ > ပုံထည့်ရန် ကို အသုံးပြု၍ ကိုယ်တိုင်ထည့်ပါ။';
$ec_lang['lpn_inp_drop_dangling']='ဤပိုက်လိုင်းများသည် ဖိုင်ထဲတွင် မပါသော ဆက်စပ်နေရာတစ်ခု၏အမည်ကို ဖော်ပြထားသောကြောင့်၊ ၎င်းတို့ကို ချန်ထားခဲ့ပါသည်။';
$ec_lang['lpn_inp_drop_units']='ဤဖိုင်တွင် အမည်ပေးထားသော ရေစီးနှုန်းယူနစ်ကို ဤစာမျက်နှာ မသိသဖြင့် ဂဏန်းတိုင်းကို မိနစ်လျှင် ဂါလံအဖြစ် ဖတ်ခဲ့သည်။ ရလဒ်များကို မသုံးမီ တန်ဖိုးတိုင်းကို စစ်ဆေးပါ။';
$ec_lang['lpn_inp_drop_anchor_missing']='ဤစာသားကို ဖိုင်တွင်မရှိသော ဆက်စပ်နေရာ၊ ရေကန် သို့မဟုတ် ရေတိုက်တစ်ခုနှင့် တွဲထားသည်။ ၎င်းကို ဖိုင်တွင် ဖော်ပြထားသော တည်နေရာတွင် လွတ်လပ်စာသားအဖြစ် တင်သွင်းခဲ့ပြီး မည်သည့်အစိတ်အပိုင်းနှင့်မျှ မတွဲထားပါ။';
$ec_lang['lpn_import_notes_heading']='ဤပရောဂျက်ကို EPANET ဖိုင်တစ်ခုမှ ဖတ်ယူထားသည်။ ထိုဖိုင် ကိုင်ဆောင်ထားသော အချို့အရာများကို ထိန်းသိမ်းထားသော်လည်း ဤစာမျက်နှာတွင် အသုံးမပြုပါ။';
// {name} is a project name; word order is the translator's to choose. Says where the user landed,
// the same way lpn_status_deleted_opened does -- an opened file becomes a NEW project here, and
// that is the part a user cannot see for themselves.
$ec_lang['lpn_status_imported']='{name} ကို ဖိုင်တစ်ခုမှ ဖွင့်ပြီး၊ ဤဘရောက်ဇာထဲသို့ ပရောဂျက်အသစ်တစ်ခုအဖြစ် ထည့်သွင်းလိုက်ပါသည်။';
// Live file link (Task 195 Phase 2). Only reachable where the browser has the File System Access
// API -- Chromium today, not Firefox or Safari -- so a translator will not find these on every
// browser they test in. That is expected, not a bug.
// {file} is a file name and {name} a project name; word order is the translator's to choose.
$ec_lang['lpn_file_type_desc']='ပရောဂျက်ဖိုင်';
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
$ec_lang['lpn_file_upload_explain']='ဤဘရောက်ဇာသည် ဖိုင်တစ်ခုသို့ ချိတ်ဆက်၍ မရသဖြင့် ဤနေရာတွင် ဖိုင်ဖွင့်ခြင်းသည် အပ်လုဒ်တစ်ခု ဖြစ်သည် - ပရောဂျက်ကို ဤဘရောက်ဇာထဲသို့ ကူးထားပြီး ပြောင်းလဲမှုများကို ဖိုင်သို့ ပြန်သိမ်းနိုင်သည့် တစ်ခုတည်းသော နည်းလမ်းမှာ ဖိုင်၊ တခြားအမည်ဖြင့် သိမ်းရန် ဖြင့် အပေါ်ရေးခြင်းဖြစ်သည်။';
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
$ec_lang['lpn_file_saveas_tip_download']='သင့်ဘရောက်ဇာ၏ ဒေါင်းလုဒ်ဆက်တင်များကို သုံး၍ သိမ်းပါ။ ဤဘရောက်ဇာသည် ဖိုင်တစ်ခုသို့ ချိတ်ဆက်၍ မရသဖြင့် သိမ်းရန် ကို ပိတ်ထားပြီး တခြားအမည်ဖြင့် သိမ်းရန် ကိုသာ သုံးနိုင်သည်။ သင့်ဘရောက်ဇာဆက်တင် "ဖိုင်တစ်ခုစီကို မည်သည့်နေရာတွင် သိမ်းမည်ကို မေးပါ" ဖွင့်ထားလျှင် မူရင်းဖိုင်ကို ရွေး၍ အပေါ်ရေးနိုင်သည်။';
$ec_lang['lpn_status_uploaded']='ပရောဂျက်ဖိုင်ကို တင်ပို့ပြီးပါပြီ။ ၎င်းနှင့် ဆက်လက်ချိတ်ဆက်၍မရသောကြောင့်၊ ၎င်းထဲသို့ ပြန်သိမ်းနိုင်သော တစ်ခုတည်းသောနည်းလမ်းမှာ ဖိုင် > တခြားအမည်ဖြင့် သိမ်းရန် ကို အသုံးပြုရန်သာ ဖြစ်သည်။';
$ec_lang['lpn_status_downloaded']='{file} ကို ဒေါင်းလုတ်ဆွဲပြီးပါပြီ။ ဤဘရောက်ဇာသည် ဖိုင်တစ်ခုနှင့် ချိတ်ဆက်၍မရသောကြောင့်၊ ဤပရောဂျက်ကို ဖိုင်တစ်ခုသို့ မသိမ်းရသေးဟု ဆက်လက် အမှတ်အသားပြုထားပါသည်။';
$ec_lang['lpn_status_file_opened']='{file} ကို ဖွင့်ပြီးပါပြီ။';
$ec_lang['lpn_status_already_open']='ထိုဖိုင်ကို ဤနေရာတွင် {name} အဖြစ် ဖွင့်ထားပြီးသားဖြစ်သောကြောင့်၊ ဒုတိယမိတ္တူတစ်ခု ထပ်မဖွင့်ဘဲ ထိုဖိုင်ဆီသို့ ပြောင်းလိုက်ပါသည်။';
$ec_lang['lpn_status_already_open_dirty']='ထိုဖိုင်ကို ဤနေရာတွင် {name} အဖြစ် ဖွင့်ထားပြီးသားဖြစ်ပြီး၊ ၎င်းထဲသို့ မသိမ်းရသေးသော ပြောင်းလဲမှုများပါရှိသည်။ ဒုတိယမိတ္တူတစ်ခု ထပ်မဖွင့်ဘဲ ထိုဖိုင်ဆီသို့ ပြောင်းလိုက်ပါသည်။ ဒစ်စ်ခ်ပေါ်ရှိ ဗားရှင်းကို အလိုရှိပါက ဖိုင် > မူရင်းပြန်ယူရန် ကို အသုံးပြုပါ။';
$ec_lang['lpn_status_saved']='{file} ကို သိမ်းဆည်းပြီးပါပြီ။';
$ec_lang['lpn_status_reverted']='{file} ကို ဒစ်စ်ခ်မှ ထပ်မံ ဖွင့်ယူလိုက်ပါသည်။';
// Nothing is written to a file except when the user asks (Task 211). Autosave to the file is gone on
// purpose: a program that writes your file behind your back takes away your right to walk away from
// a session. So these three carry the whole close/discard/revert conversation.
// {name} is a project name and {file} a file name; word order is the translator\'s to choose.
$ec_lang['lpn_close_save_confirm']='{name} ကို မပိတ်မီ သင့်ပြောင်းလဲမှုများကို သိမ်းမလား။';
// A browser project is in no file at all, so closing it really is the end of it. Said plainly rather
// than softened -- this is the one destructive act left on the page.
$ec_lang['lpn_close_browser_confirm']='{name} ကို ဤဘရောက်ဇာတွင်သာ သိမ်းထားသည်။ ဖိုင်သို့ မသိမ်းဘဲ ပိတ်လိုက်လျှင် အပြီးအပိုင် ဆုံးရှုံးမည်။';
$ec_lang['lpn_close_discard']='မသိမ်းဘဲ ပိတ်ရန်';
$ec_lang['lpn_cancel']='ပယ်ဖျက်ရန်';
$ec_lang['lpn_revert_confirm']='ပြောင်းလဲမှုများကို ပယ်ပြီး {file} ကို ဒစ်ခ်မှ ပြန်တင်မလား။';
// A file project whose page has been reloaded. Browsers do not stay connected to a file across a
// page load, so the link is gone even though we still know the name. Says what to do, not just what
// happened.
$ec_lang['lpn_file_needs_reopen']='ဤပရောဂျက်သည် {file} မှ လာခဲ့သော်လည်း၊ ထိုဖိုင်နှင့် ချိတ်ဆက်မှု ပြတ်တောက်သွားပါသည်။ ၎င်းနှင့် ပြန်ချိတ်ဆက်ရန် ဖိုင်ကို ထပ်မံရွေးချယ်ပါ။';
// Says what is still safe before it says what failed: the reassurance is the part a worried user
// needs, and it is true -- the browser copy is written on every edit regardless.
$ec_lang['lpn_file_write_failed']='ဖိုင်ထဲသို့ ရေးသွင်း၍မရပါ။ ၎င်းကို နေရာရွှေ့ထား၊ အမည်ပြောင်းထားနိုင်သည် သို့မဟုတ် ခွင့်ပြုချက် ရုပ်သိမ်းခံရနိုင်ပါသည်။ သင့်အလုပ်ကို ဤဘရောက်ဇာတွင် ဆက်လက်သိမ်းဆည်းထားပါသည်။';
$ec_lang['lpn_file_changed_elsewhere']='သင်ဖွင့်ပြီးနောက် အခြားအသုံးပြုသူတစ်ဦးက ဤဖိုင်သို့ သိမ်းထားသဖြင့် ယခုသိမ်းလျှင် ထိုအလုပ်ကို ဖျက်ထားမည်။ သင့်ပြောင်းလဲမှုများကို သီးခြားဖိုင်တစ်ခုသို့ သိမ်းရန် ဖိုင်၊ တခြားအမည်ဖြင့် သိမ်းရန် ကို သုံးပါ၊ သို့မဟုတ် သင့်ပြောင်းလဲမှုများကို ပယ်ပြီး သိမ်းထားသည့်ဗားရှင်းကို တင်ရန် ဖိုင်၊ မူရင်းပြန်ယူရန် ကို သုံးပါ။';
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
$ec_lang['lpn_lock_somebody']='တခြားတစ်ဦး';
// Opening a file somebody else has open is a CHOICE, not a surprise (Task 211). One question at the
// moment of opening, with both real answers on it -- the way every drawing and document program has
// always done it.
$ec_lang['lpn_lock_open_heading']='{name} က ဤဖိုင်ကို ဖွင့်ထားသည်။';
$ec_lang['lpn_lock_open_readonly']='ဖတ်ရန်သာ ဖွင့်ရန်';
// "Create a copy", not "my own copy" (Tom, 2026-08-04): two projects cannot share one name, and
// "my own copy" quietly promises a personal one of everything -- the proliferation this page keeps
// trying not to encourage. "Create a copy" says what happens and claims nothing.
$ec_lang['lpn_lock_break']='သော့ချိုးရန်';
// **TASK 667(b): NOBODY IS ASKED FOR A NAME UNTIL A COLLEAGUE ACTUALLY WANTS THE FILE** (Tom,
// 2026-09-17). The page used to ask the FIRST user for initials the first time they saved, for a
// name nobody would ever read unless a colleague happened to collide with them -- and on a site
// with no login and no account, that reads as a registration. So the lock is taken anonymously and
// the four sentences below are what a second user gets instead: the ages, then the answers.
// **He conceded the trade rather than denying it** -- *"Of course saving initials with the lock is
// better. But asking user A for their initials the first time they save a file is a bit startling,
// not to mention easily confused with a login or account registration."* Asking up front is the
// REJECTED ALTERNATIVE, not an improvement waiting to be proposed.
$ec_lang['lpn_lock_open_inuse']='ဤဖိုင်ကို အသုံးပြုနေဆဲ ဖြစ်ဟန်တူသည်။';
$ec_lang['lpn_lock_open_care']='ဒေတာ ဆုံးရှုံးမှု ရှောင်ရှားရန်၊ အောက်ပါ ရွေးချယ်စရာများမှ သေချာစွာ ရွေးချယ်ပါ။';
// THREE AGES, EACH ITS OWN SENTENCE, AND EACH SAID ONLY WHERE IT IS KNOWN. A dialog that decides
// whether somebody interrupts a colleague must never carry a number it had to invent: an age the
// server has no record of is simply not stated. `lpn_lock_age_inuse` is the server's own clock;
// the other two are the holder's, reported with every heartbeat.
$ec_lang['lpn_lock_age_inuse']='၎င်းကို {x} ကြာ အသုံးပြုထားသည်။';
$ec_lang['lpn_lock_age_edited']='၎င်းကို {x} အရင်က နောက်ဆုံး တည်းဖြတ်ခဲ့သည်။';
$ec_lang['lpn_lock_age_saved']='၎င်းကို {x} အရင်က နောက်ဆုံး သိမ်းဆည်းခဲ့သည်။';
$ec_lang['lpn_lock_age_never_saved']='ဤဖိုင်သို့ မည်သည့်အရာမျှ မသိမ်းဆည်းရသေးပါ။';
$ec_lang['lpn_lock_age_unknown']='၎င်းကို မည်မျှကြာ အသုံးပြုထားသည်၊ သို့မဟုတ် နောက်ဆုံး မည်သည့်အခါ သိမ်းဆည်း (သို့) တည်းဖြတ်ခဲ့သည်ကို မှတ်တမ်း မရှိပါ။';
// Four answers now, in Tom's own order, so the prose and the button row read the same way.
// **IN THE BUTTON ROW'S OWN ORDER** (2026-09-17): Ask, Open read-only, Break lock. The prose and
// the row have to read the same way down the page, or the sentence a person is reading is about
// a different button from the one their eye has landed on. Cancel is not described, because a
// Cancel that needed a sentence would not be a Cancel.
$ec_lang['lpn_lock_open_choices_ask']='“မေးမြန်းရန်” သည် ဤဖိုင်ကို ဖွင့်ထားသူကို သင်လိုချင်ကြောင်း ပြောပြပေးပြီး၊ အခြားမည်သည့်အရာကိုမျှ ပြောင်းလဲမည် မဟုတ်ပါ။ “ဖတ်ရန်သီးသန့် ဖွင့်ရန်” က သင့်အား ၎င်းကို ကြည့်ခွင့်နှင့် မည်သည့်အရာကိုမဆို လိုသလို ပြောင်းလဲခွင့် ပေးသော်လည်း၊ ဤနေရာတွင် သိမ်းဆည်း၍ မရပါ။ “လော့ခ် ချိုးဖျက်ရန်” က သင့်အား ဖိုင်အပေါ်မှ ထပ်၍ သိမ်းဆည်းခွင့် ပေးသည်၊ ၎င်းတို့၏ မသိမ်းရသေးသော အလုပ်ကို ဆုံးရှုံးမည် မဟုတ်သော်လည်း၊ ၎င်းတို့သည် ဤနေရာတွင် နောက်တစ်ကြိမ် မသိမ်းနိုင်တော့ပါ၊ တစ်ယောက်ယောက်က နှစ်ခုကို လက်ဖြင့် ပေါင်းစည်းပေးရန် လိုအပ်နိုင်သည်။';
$ec_lang['lpn_lock_ask']='မေးမြန်းရန်';
// Asked at the one moment the name is useful. Nothing is written to this computer for it; the lock
// broker keeps it in that file's lock record for the holder to read (Tom, 2026-09-29, correcting a
// prompt that said "stored only in this browser").
$ec_lang['lpn_lock_ask_prompt']='မည်သူက တောင်းဆိုနေသည်ဟု ပြောရမည်နည်း။ ဥပမာ သင့်အမည်ကြီးစာလုံးအတိုကောက်ကို ထည့်သွင်းပါ။ ၎င်းတို့ကို ဖိုင်ဖွင့်ထားသူအတွက် ကျွန်ုပ်တို့ဆာဗာရှိ ဤဖိုင်၏ သော့နှင့်အတူ ထားပြီး ရက် ၃၀ အတွင်း ဖျက်သည်။';
$ec_lang['lpn_lock_ask_sent']='ဤဖိုင်ကို ဖွင့်ထားသူအား ပိတ်ပေးရန် မေးမြန်းလိုက်ပါပြီ။ ၎င်းတို့၏ စာမျက်နှာ ဖွင့်ထားဆဲဖြစ်ပါက၊ တစ်မိနစ်အတွင်း တွေ့ရပါလိမ့်မည်။ အခြားမည်သည့်အရာမျှ ပြောင်းလဲခြင်း မရှိပါ၊ ၎င်းတို့ မပိတ်မချင်း ဖိုင်သည် ၎င်းတို့ပိုင်ဆိုင်ဆဲ ဖြစ်သည်။';
$ec_lang['lpn_lock_ask_failed']='သင့်စာကို ပေးပို့၍ မရပါ။ ယခု ဤဖိုင်ကို ဖွင့်ထားသူ တစ်ဦးမျှ မရှိခြင်း (သို့) ဆာဗာသို့ မရောက်ရှိနိုင်ခြင်း ဖြစ်နိုင်သည်။';
// **A CANCEL THAT LEAVES NO RESIDUE IS THE DEFECT** (ROADMAP Task 704, Ida's diagnosis). Backing
// out of the locked-file dialog used to say nothing at all, so a reader who pressed Cancel by
// reflex had no way to learn what had just been offered. It says what did not happen, and why.
$ec_lang['lpn_lock_open_cancelled']='ထိုဖိုင်ကို မဖွင့်ခဲ့ပါ၊ ဤနေရာတွင် မည်သည့်အရာမျှ ပြောင်းလဲခြင်း မရှိပါ။ အခြားတစ်ဦးက ၎င်းကို ဖွင့်ထားဆဲ ဖြစ်သည်။';
// Task 747: a file copied outside this page keeps its original's document ID, and so its lock. Asked
// whenever this browser cannot guarantee it already knows the file (Tom, 2026-09-30). {date} is when
// the ID was minted, in the visitor's own regional date-time format.
$ec_lang['lpn_copy_title']='ဖိုင်ကို မိတ္တူအသစ်အဖြစ် မှတ်မလား။';
$ec_lang['lpn_copy_body']='ဤဖိုင်က {date} တွင် ဖန်တီးခဲ့သည်ဟု ဆိုပြီး၊ ဤဘရောင်ဇာက ၎င်းကို မသိပါ။ ၎င်းသည် မူရင်းဖိုင် (သော့တူ ဆက်ထားရန်) လား၊ မိတ္တူ (သော့အသစ် ပြုလုပ်ရန်) လား။';
$ec_lang['lpn_copy_body_nodate']='ဤဘရောင်ဇာက ဤဖိုင်ကို မသိပါ။ ၎င်းသည် မူရင်းဖိုင် (သော့တူ ဆက်ထားရန်) လား၊ မိတ္တူ (သော့အသစ် ပြုလုပ်ရန်) လား။';
$ec_lang['lpn_copy_original']='မူရင်း၊ သော့တူ ဆက်ထားရန်';
$ec_lang['lpn_copy_copy']='မိတ္တူ၊ သော့အသစ် ပြုလုပ်ရန်';
// What "Original" does when the file's id is already open in a tab here with a different file:
// switch to the tab, without changing the tab's file.
$ec_lang['lpn_copy_kept_link']='{name} ကို မူရင်းအဖြစ် ဖွင့်ပြီးပါပြီ။ ၎င်းကို နေရာအသစ်သို့ ရွှေ့ထားသည်။ ယခု သိမ်းလျှင် ဤဖိုင်ထဲသို့ ရေးမည်။';
// Tom, 2026-10-05: the copy is saved the moment it is chosen, so nobody has to remember to.
$ec_lang['lpn_copy_opened']='{file} ကို မိတ္တူအဖြစ် ဖွင့်ပြီး သိမ်းထားပြီး၊ သော့အသစ်တစ်ခု ပါသည်။';
// Said only when that save did not happen (permission refused, file gone); the tab stays unsaved.
$ec_lang['lpn_copy_opened_unsaved']='{file} ကို မိတ္တူအဖြစ် ဖွင့်ပြီး၊ နောက်ဖိုင်သိမ်းချိန်တွင် သိမ်းမည့် သော့အသစ်တစ်ခု ပါသည်။';
// The other end of the back channel, shown to the holder.
$ec_lang['lpn_lock_requested']='{name} က ဤဖိုင်ကို တည်းဖြတ်လိုသည်။ အဆင်သင့်ဖြစ်လျှင်၊ သင့်အလုပ်ကို သိမ်းဆည်းပြီး လွှဲပြောင်းပေးရန် ဖိုင် > ပရောဂျက် ပိတ်ရန် ကို သုံးပါ။';
$ec_lang['lpn_ago_seconds']='{n} စက္ကန့်';
$ec_lang['lpn_ago_minutes']='{n} မိနစ်';
$ec_lang['lpn_ago_hours']='{n} နာရီ';
$ec_lang['lpn_ago_days']='{n} ရက်';
$ec_lang['lpn_ago_unknown']='မသိသောအချိန်';
// ---- The message log (ROADMAP Task 704) ----
// A notice is on screen for eight seconds and is then gone; these name the place it went. Kept in
// memory only, for as long as the page is open.
$ec_lang['lpn_msglog_name']='မက်ဆေ့ချ်များ';
$ec_lang['lpn_msglog_heading']='လတ်တလော မက်ဆေ့ချ်များ';
$ec_lang['lpn_msglog_empty']='မက်ဆေ့ချ် မရှိသေးပါ။';
// The wrapper around lpn_ago_seconds and its siblings, so a language can put the word for "ago"
// wherever its own grammar wants it.
$ec_lang['lpn_msglog_ago']='{x} အရင်က';
$ec_lang['lpn_msglog_note']='အသစ်ဆုံးကို ပထမ ဖော်ပြသည်။ ဤစာမျက်နှာသည် ဖွင့်ထားစဉ် နောက်ဆုံး မက်ဆေ့ချ် {n} ခုကို ထိန်းထားပြီး သင့်ကွန်ပျူတာတွင် မသိမ်းဆည်းပါ။';
// Read-only means read-only: it never turns itself back into an editable file while you are looking
// at it, and it never offers to save over the other person\'s file. It cannot -- their file has moved
// on since you opened it, so writing yours over it would destroy their work. What you CAN do is
// everything else, including changing the network and keeping it as a file of your own.
$ec_lang['lpn_lock_readonly_banner']='ဖတ်ရန်သာ - {name} က ဤဖိုင်ကို ဖွင့်ထားသည်။ ဤနေရာရှိ မည်သည့်အရာကိုမဆို ပြောင်းနိုင်သော်လည်း မသိမ်းနိုင်ပါ။ အခြားဖိုင်သို့ သိမ်းရန် ဖိုင်၊ တခြားအမည်ဖြင့် သိမ်းရန် ကို သုံးပါ။';
// Opening a file we could not lock is the moment of danger (Tom, 2026-08-03): from then on nothing
// stops a colleague editing the same file. Editing still works -- an unreachable server must never
// take the calculator away -- so this warns rather than blocks, and promises the follow-up that
// lpn_lock_restored keeps.
$ec_lang['lpn_lock_unavailable']='သတိပေးချက် - ဤပရောဂျက်ရှိ သော့ကို စစ်ဆေးရန် သို့မဟုတ် ဖန်တီးရန် ဆာဗာသို့ မရောက်နိုင်သဖြင့် အခြားအသုံးပြုသူတစ်ဦးက တူညီသောဖိုင်ကို တစ်ချိန်တည်း တည်းဖြတ်နိုင်သည်။ သော့ခတ်ခြင်း ပြန်စလျှင် မက်ဆေ့ချ်တစ်ခု ပေါ်လာမည်။';
$ec_lang['lpn_lock_storage_error']='သတိပေးချက် - ဤဆိုက်သည် သော့မှတ်တမ်းများကို သိမ်း၍ မရသဖြင့် အခြားအသုံးပြုသူတစ်ဦးက တူညီသောဖိုင်ကို တစ်ချိန်တည်း တည်းဖြတ်နိုင်သည်။ ၎င်းသည် ဤစာမျက်နှာမှ မပြင်နိုင်သော ဆာဗာ ဖွဲ့စည်းပုံ အမှားဖြစ်သည် - သော့ဖိုလ်ဒါကို ဝဘ်ဆာဗာက ရေး၍မရပါ။';
$ec_lang['lpn_lock_full_error']='သတိပေးချက် - ဤဆိုက်တွင် သော့မှတ်တမ်းများအတွက် သိုလှောင်နေရာ မကျန်တော့သဖြင့် အခြားအသုံးပြုသူတစ်ဦးက တူညီသောဖိုင်ကို တစ်ချိန်တည်း တည်းဖြတ်နိုင်သည်။ ၎င်းသည် ဤစာမျက်နှာမှ မပြင်နိုင်သော ဆာဗာ ဖွဲ့စည်းပုံ အမှားဖြစ်သည်။';
$ec_lang['lpn_lock_not_asked']='ဤပရောဂျက်အတွက် သော့ခတ်ခြင်း မလုပ်ဆောင်ပါ၊ ထို့ကြောင့် အခြားအသုံးပြုသူတစ်ဦးက တူညီသောဖိုင်ကို တစ်ချိန်တည်း တည်းဖြတ်နိုင်သည်။ ဤပရောဂျက်တွင် သတ်မှတ်အမှတ် မရှိသေးပါ၊ ဖိုင်သို့ သိမ်းလျှင် တစ်ခု သတ်မှတ်ပေးသည်။';
$ec_lang['lpn_lock_restored']='သော့ခတ်ခြင်း ပြန်လည်ရရှိပြီး ဤဖိုင်ကို ယခု သိမ်းနိုင်ပြီ။';
$ec_lang['lpn_lock_dismiss']='ဤစာကို ဖျောက်ရန်';
// Shown once per browser, before the first file picker opens. Three short paragraphs on purpose:
// this is the one place the whole file-and-lock idea is explained, and it has to survive translation
// into 26 languages, so it says one thing per sentence and avoids every word of jargon it can.
$ec_lang['lpn_file_training_1']='ပရောဂျက်ကို ဤကွန်ပျူတာပေါ်ရှိ ဖိုင်တစ်ခုတွင် သိမ်းမည်။ သင်သိမ်းမှသာ သိမ်းပြီး အခြားအချိန်တွင် မသိမ်းပါ။';
$ec_lang['lpn_file_training_2']='လူနှစ်ဦး ဖိုင်တစ်ခုကို တစ်ချိန်တည်း မတည်းဖြတ်မိစေရန် ဤဆိုက်က မည်သူဖွင့်ထားသည်ကို မှတ်သားထားသည်။ တစ်စုံတစ်ယောက်က ဖွင့်ထားပြီးဖြစ်လျှင်လည်း ကြည့်ရန် ဖွင့်နိုင်သေးပြီး သိမ်းထားရန် မိတ္တူကူးနိုင်သည်။';
// Said BEFORE it happens, because it is alarming and unexplained when it happens (Tom, 2026-08-04:
// "hawsedc.com will be able to edit ... is a canned browser warning whose confusing meaning we
// cannot fix"). He is right that we cannot fix it -- it is the browser asking, in the browser\'s
// own words, and there is no way to reword it, suppress it, or pre-approve it. What we CAN do is
// warn that it is coming and say it is normal, which is what this line is for.
$ec_lang['lpn_file_training_permission']='ပထမအကြိမ် သိမ်းသောအခါ ဤဆိုက်က ဖိုင်ကို တည်းဖြတ်ခွင့်ရှိမရှိ ဘရောက်ဇာက မေးသည်။ ထိုတောင်းဆိုမှုသည် ဤဆိုက်မှ မဟုတ်ဘဲ ဘရောက်ဇာမှ လာပြီး သိမ်းရန်က ဖိုင်သို့ ရေးနိုင်ရန် ခွင့်ပြုချက် လိုအပ်သည်။ ပုံမှန်အားဖြင့် ဖိုင်တစ်ခုလျှင် တစ်ကြိမ်သာ တောင်းသည်။';
// Corrected 2026-08-04: the old wording said anyone you SEND THE FILE TO can see this name, which is
// false -- the name is never written into the project file. It is held in this browser and on this
// site, and it is shown to whoever opens the SAME file. That is still public enough to be worth
// saying, so the warning stays and only the claim changes.
// Recovery when the linked file has moved, been renamed, or been deleted. The button does the
// finding; the message never tells someone to go hunting through a menu.
$ec_lang['lpn_file_relink']='ဖိုင်ကို ထပ်မံရွေးချယ်ရန်';
$ec_lang['lpn_file_reconnect']='ဤဖိုင်နှင့် ပြန်ချိတ်ဆက်ရန်';
$ec_lang['lpn_file_reconnect_alert']='ဤပရောဂျက်သည် {file} မှ လာခဲ့ပါသည်။ ၎င်းထဲသို့ ရေးသွင်းနိုင်ရန် သင့်ဘရောက်ဇာက သင့်ခွင့်ပြုချက်ကို ထပ်မံလိုအပ်ပါသည်။ အောက်တွင် ပြန်ချိတ်ဆက်ပါ။';
// Read-only means read-only, so Save as from a read-only project refuses the file it came from --
// the one file it must never write. handle.isSameEntry() is what makes this checkable at all.
$ec_lang['lpn_saveas_same_file']='ထိုဖိုင်သည် တခြားတစ်ဦး ဖွင့်ထားသော ဖိုင်တစ်ခုတည်း ဖြစ်သောကြောင့်၊ ၎င်းအပေါ် ပြန်ရေးသိမ်း၍မရပါ။ တခြားဖိုင် (သို့) တခြားအမည်တစ်ခုကို ရွေးချယ်ပါ။';
$ec_lang['lpn_saveas_overwrites_project']='ထိုဖိုင်တွင် တခြားပရောဂျက်တစ်ခု {name} ရှိနှင့်ပြီးသားဖြစ်သည်။ ဤနေရာတွင် သိမ်းလိုက်ပါက ၎င်းကို လုံးဝ အစားထိုးလိုက်ပါလိမ့်မည်။ ဆက်လုပ်မလား။';
$ec_lang['lpn_saveas_overwrites_newer']='သင်နောက်ဆုံးမြင်ခဲ့သည့်အချိန်မှစ၍ ထိုဖိုင်သည် ပြောင်းလဲသွားပါသည်၊ သို့ဖြစ်၍ တစ်စုံတစ်ဦးက ၎င်းထဲသို့ သိမ်းဆည်းခဲ့ခြင်း ဖြစ်နိုင်ချေများပါသည်။ ဤနေရာတွင် သိမ်းလိုက်ပါက ၎င်းတို့၏ဗားရှင်းကို သင့်ဗားရှင်းဖြင့် အစားထိုးလိုက်ပါလိမ့်မည်။ ဆက်လုပ်မလား။';
// The "Save to file every N seconds" setting and its 60-180 second range are GONE (Task 211). One
// number was doing three jobs -- the write interval, the lock heartbeat, and the how-long-until-a
// -colleague-may-take-over threshold -- so the range was protecting a coupling rather than the user.
// Nothing is written to a file on a timer any more, so there is no interval to set.
$ec_lang['lpn_prompt_project_name']='ဤပရောဂျက်အတွက် အမည်';
// Closing the CURRENT project opens the most recently updated survivor, so a network the user did
// not ask for appears. Tom, 2026-07-31: do NOT warn beforehand -- say afterwards where you landed.
// (Task 211 renamed the act from Delete to Close: closing IS the removal, and there is no longer a
// separate Delete for it to be confused with.)
// {closed} and {opened} are project names; word order is the translator's to choose.
$ec_lang['lpn_status_closed_opened']='{closed} ကို ပိတ်လိုက်ပါသည်။ ယခု {opened} ကို ပြသနေပါသည်။';
$ec_lang['lpn_status_closed_empty']='{closed} ကို ပိတ်လိုက်ပါသည်။ ပရောဂျက်အသစ် ဗလာတစ်ခု စတင်လိုက်ပါသည်။';
$ec_lang['lpn_storage_full']='မသိမ်းရသေးပါ။ ဘရောက်ဇာသိုလှောင်ခန်း ပြည့်နေခြင်း (သို့) မရရှိနိုင်ခြင်းကြောင့်၊ ဤတဲ့ဘ်ကို ပိတ်လိုက်သောအခါ သင့်လတ်တလော ပြောင်းလဲမှုများ ပျောက်ဆုံးသွားပါလိမ့်မည်။';
$ec_lang['lpn_storage_unreadable']='မသိမ်းရသေးပါ။ ဤပရောဂျက်ကို ဘရောက်ဇာသိုလှောင်ခန်းမှ ဖတ်၍ မရနိုင်ခဲ့ပါ။ ၎င်း၏ သိမ်းဆည်းထားသော မိတ္တူကို ရှိနေသည့်အတိုင်း ချန်ထားပြီး ပြန်ရေးမည် မဟုတ်ပါ၊ သို့ဖြစ်၍ ဤတဲ့ဘ်ပေါ်ရှိ မည်သည့်အရာမျှ သိမ်းဆည်းခြင်း မရှိပါ။ ဆက်လက်အလုပ်လုပ်ရန် ဖိုင်တစ်ခု ဖွင့်ပါ (သို့) ပရောဂျက်အသစ် ဖန်တီးပါ။';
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
$ec_lang['lpn_about_credits']='ကျေးဇူးတင်လွှာ';
$ec_lang['lpn_about_source']='ရင်းမြစ်ကုဒ်';
$ec_lang['lpn_help_welcome']='ကြိုဆိုစာမျက်နှာ';
$ec_lang['lpn_about_license']='GNU General Public License v3.0 (သို့) ထို့နောက်ပိုင်း ဗားရှင်း အောက်တွင် လိုင်စင်ရထားသည်။';
$ec_lang['lpn_about_dedication']='သင်သည် ထာဝရ ချစ်ခြင်းနှင့် တန်ဖိုးထားခြင်း ခံရသူဖြစ်သည်၊ ကြောက်စရာ ဘာမှမရှိပါ၊ အရာအားလုံးကိုလည်း သင် ပျက်စီးစေနေခြင်း မဟုတ်ပါ။';
$ec_lang['lpn_notes_1_term']='မည်သို့ ဖြေရှင်းသည်';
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
$ec_lang['lpn_notes_1_def']='ပုံမှန်အားဖြင့် ကွန်ရက်ကို EPANET ဖြေရှင်းစက်က ဖြေရှင်းသည်။ စုစုပေါင်း လည်ပတ်ချိန် သတ်မှတ်ထားလျှင် အစီရင်ခံချိန်အဆင့်တိုင်းကို အစဉ်လိုက် တွက်ချက်သည်: ရေတိုက်များ ပြည့်ပြီး ကျသည်၊ လိုအင်များသည် ၎င်းတို့၏ ပုံစံများကို လိုက်နာသည်၊ ကိရိယာဘားက လည်ပတ်မှုကို ပြန်ဖွင့်ပြသည်။ <strong>ဖြစ်နိုင်သည့်နေရာတွင် တွင်ပါ ဖြေရှင်းစက်ကို သုံးရန်</strong>ကို အမှန်ခြစ်ထားလျှင် အချိန်တစ်ခုတည်း ဖြေရှင်းချက်ကို တွင်ပါ ဖြေရှင်းစက်ဖြင့် ဖြေရှင်းနိုင်သော်လည်း အချိန်ကာလရှည် ပုံတူလည်ပတ်မှုကို EPANET ဖြေရှင်းစက်ဖြင့်သာ အမြဲ ဖြေရှင်းသည်။';
$ec_lang['lpn_notes_2_term']='မလုပ်ဆောင်သောအရာများ';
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
$ec_lang['lpn_notes_2_def']='ရုတ်တရက် ဖိအားတက်ခြင်းနှင့် ရေတွန်းအားကို မော်ဒယ်မပြုပါ: ရလဒ်အားလုံးသည် တည်ငြိမ် သို့မဟုတ် ဖြည်းဖြည်းပြောင်းသော စီးနှုန်းအတွက်ဖြစ်ပြီး ဗားလ်ကို လျင်မြန်စွာ ပိတ်ခြင်းကြောင့် ဖြစ်သော ယာယီ ဖိအားလှိုင်းအတွက် မဟုတ်ပါ။ <strong>ရေအသက်</strong>၊ ရင်းမြစ်လိုက်ခြင်း၊ ဓာတ်ပြုသော ဓာတုပစ္စည်းတစ်ခု၊ ပူးတွဲထားသော EPANET-MSX ဖိုင်မှ အမျိုးစုံ ရေအရည်အသွေးတို့ကို မော်ဒယ်ပြုသည်။';
$ec_lang['lpn_notes_3_term']='ပရောဂျက်များ သိမ်းဆည်းခြင်း';
$ec_lang['lpn_notes_3_def']='ပရောဂျက်တိုင်းသည် တဘ်တစ်ခုဖြစ်ပြီး တဘ်တိုင်းကို အလုပ်လုပ်နေစဉ် ဤဘရောက်ဇာတွင် သိမ်းထားသည်။ ဘရောက်ဇာဒေတာကို ရှင်းလင်းလိုက်ပါက ၎င်းတို့အားလုံးကို ဖျက်ပစ်မည်ဖြစ်သဖြင့် အလုပ်ကို ဖိုင်တစ်ခုထဲတွင် ထားသင့်သည်- <strong>ဖိုင်</strong>၊ <strong>တခြားအမည်ဖြင့် သိမ်းရန်</strong>။ တဘ်ပေါ်ရှိ ကြယ်ပွင့်အမှတ်အသားသည် ဖိုင်ထဲတွင် မပါသော ပြောင်းလဲမှုများ ရှိကြောင်း ဆိုလိုပြီး ထိုတဘ်ကို ပိတ်လျှင် ဦးစွာမေးသည်။ <strong>သိမ်းရန်</strong> သို့မဟုတ် <strong>တခြားအမည်ဖြင့် သိမ်းရန်</strong> ကို မရွေးချယ်မချင်း ဖိုင်ထဲသို့ မည်သည့်အရာမျှ မရေးပါ။ အချို့ဘရောက်ဇာများတွင် ပရောဂျက်သည် ၎င်းသိမ်းထားသော ဖိုင်နှင့် ချိတ်ဆက်သွားပြီး <strong>ဖိုင်</strong>၊ <strong>သိမ်းရန်</strong> က ထိုအချိန်မှစ၍ ထိုဖိုင်တစ်ခုတည်းသို့ ပြန်ရေးသည်။ အခြားများတွင် ချိတ်ဆက်၍ မရနိုင်သောကြောင့် <strong>သိမ်းရန်</strong> ကို ပိတ်ထားပြီး <strong>တခြားအမည်ဖြင့် သိမ်းရန်</strong> ကိုသာ သုံးနိုင်သည်။ ဤဆိုဒ်သည် ပရောဂျက်ဖိုင်တစ်ခုကို မည်သူက ဖွင့်ထားသည်ကို မှတ်သားထားသဖြင့် လူနှစ်ဦးသည် တစ်ဦးအပေါ်တစ်ဦး ထပ်ရေးမိမည် မဟုတ်ပါ။ လုပ်ဖော်ကိုင်ဖက်တစ်ဦး ဖွင့်ထားပြီးသော ဖိုင်ကို ဖွင့်လျှင် <strong>မေးမြန်းရန်</strong>၊ <strong>ဖတ်ရန်သာ ဖွင့်ရန်</strong>နှင့် <strong>သော့ချိုးရန်</strong> ကို ပေးသည်။ ဆာဗာကို ဆက်သွယ်၍ မရလျှင် အခြားအသုံးပြုသူတစ်ဦးက တူညီသောဖိုင်ကို တစ်ပြိုင်နက် တည်းဖြတ်နိုင်ကြောင်း သတိပေးချက်တစ်ခုက ဖော်ပြသည်။';
// Pump curve documentation (Tom, 2026-07-30: "How should we document the curve equations?").
// It lives in the Notes list, not in the pump popup: the popup is a small floating panel that has
// to stay readable on a phone, while the Notes section is already this page's documentation home,
// prints with the page, and is translated with everything else. **The popup no longer carries even
// a pointer to here** (Tom, 2026-09-06): it holds a curve REFERENCE and nothing else, and the
// Library's Curves section is where a curve is read and edited.
// H and Q are symbols -- keep them as they are in every language.
$ec_lang['lpn_notes_5_term']='ရေတင်စက် ကွေးမျဉ်း';
// Edited by TGH 2026-09-07
$ec_lang['lpn_notes_5_def']='ရေတင်စက် ကွေးမျဉ်းကို <strong>ရေ</strong>၊ <strong>စာရင်းများ</strong> တွင် <strong>ရေတင်စက် ဖိမြင့်ဆင့်</strong> ကွေးမျဉ်းအဖြစ် ထည့်ပြီး ရေတင်စက်က ထိုကွေးမျဉ်းကို <strong>ဂုဏ်သတ္တိများ</strong> တွင် ဖော်ပြသည်။ ဖြေရှင်းစက်နှစ်ခုစလုံးသည် EPANET ဖတ်သည့်အတိုင်း ၎င်းကို ဖတ်သည်။ အမှတ်တစ်ခုက EPANET ၏ စည်းမျဉ်းကို သုံးသည် - ရေစီးနှုန်းသုညရှိ ဖိမြင့်ဆင့်သည် ထည့်သော ဖိမြင့်ဆင့်၏ 1.33334 ဆဖြစ်ပြီး အမြင့်ဆုံး ရေစီးနှုန်းသည် ထည့်သော ရေစီးနှုန်း၏ 2 ဆဖြစ်သည်။ အမှတ်တစ်ခုပါ ကွေးမျဉ်းနှင့် ရေစီးနှုန်းသုညမှ စသော အမှတ်သုံးခုပါ ကွေးမျဉ်းကို H = H₀ − aQ^b အဖြစ် ကိုက်ညီအောင် တွက်ပြီး H သည် ရေတင်စက်က ပေါင်းထည့်ပေးသော ဖိမြင့်ဆင့်၊ Q သည် ၎င်းမှတစ်ဆင့် ရေစီးနှုန်းဖြစ်ကာ <strong>ညီမျှခြင်း</strong> လိုင်းက ထိုကိုက်ညီမှုကို ပြသသည်။ အခြားကွေးမျဉ်းမည်သည့်အရာမဆို (အမှတ်နှစ်ခု၊ ရေစီးနှုန်းသုညမှ မစသော အမှတ်သုံးခု၊ သို့မဟုတ် အမှတ်လေးခု သို့မဟုတ် ထို့ထက်ပို) ကို ၎င်း၏ အမှတ်များကြား မျဉ်းဖြောင့်များအဖြစ် သုံးပြီး ပထမနှင့် နောက်ဆုံး မျဉ်းများကို ကွေးမျဉ်း၏ အဆုံးများထက် ကျော်၍ ဆန့်ထုတ်သည်။ ကွေးမျဉ်းနှင့် ပါဝါ မည်သည့်အရာမျှ မဖော်ပြထားသော ရေတင်စက်က ဖိမြင့်ဆင့် မပေါင်းထည့်ပါ။ ကွေးမျဉ်းကို ဖိမြင့်ဆင့် သုညရောက်သည့်နေရာတွင် မဖြတ်တောက်သောကြောင့် ကွေးမျဉ်းက ပေးနိုင်သည်ထက် ပိုသော ရေစီးနှုန်းသည် အနုတ် ဖိမြင့်ဆင့်ကို ထုတ်ပေးသည်။ ဖြေရှင်းချက်မှာ ပိုကြီးသော ရေတင်စက် သို့မဟုတ် ပိုသေးသော လိုအင်ဖြစ်ပြီး မတူညီသော ကွေးမျဉ်း မဟုတ်ပါ။';
// WAS "Planned additions", NAMING THREE THINGS THAT NOW SHIP (scenarios, result tables, .inp
// export). A planned-additions list is stale the moment it is right, and it tells a returning
// user the tool is less capable than it is, so this slot now points at what is here instead.
// The invitation it used to carry lives in Help > Fix something.
$ec_lang['lpn_notes_6_term']='ဇယား ကော်လံများ အကူအညီ';
// The Paste as new rows row (R-312) went with the command (Tom, 2026-12-21: one Paste, the ID decides).
// **GESTURE FIRST, THEN ACTION, SINCE 2026-10-06** (Ida, User guide): the cells were
// swapped in all 27 files, by script and unchanged, so this table reads in the same order as the
// key-then-action tables beside it (lpn_notes_7_def, lpn_hotkeys_map_def).
$ec_lang['lpn_notes_6_def']='<table class="lpn-notes-table"><tbody><tr><td>ခေါင်းစီးကို နှိပ်ပါ</td><td>ကော်လံကို ရွေးချယ်ရန်</td></tr><tr><td>အခြားခေါင်းစီးကို Ctrl+click (သို့) Shift+click နှိပ်ပါ</td><td>ကော်လံ ရွေးချယ်မှုကို ထပ်ထည့်ရန် (သို့) ချဲ့ရန်</td></tr><tr><td>ဖိဆွဲပါ (သို့) right-click (သို့) ⋮ မီနူးရှိ <strong>ကော်လံများ စီမံရန်…</strong> ကို သုံးပါ</td><td>ရွေးထားသော ကော်လံ(များ)ကို ရွှေ့ရန် (စီစဉ်ပြန်ရန်)</td></tr><tr><td>ခေါင်းစီး၏ ထောင့်အပေါ်ကို ကာဆာထားပါ၊ (သို့) ခေါင်းစီးထဲသို့ ရွေးချယ် (သို့) Tab ဖြင့် ဝင်ပါ</td><td>မီနူး ⋮ နှင့် စီမြှားညွှန်။</td></tr><tr><td>ခေါင်းစီးကို right-click နှိပ်ပါ (သို့) ခေါင်းစီး၏ ညာဘက်အပေါ်ထောင့်ရှိ ⋮ မီနူး</td><td>ဖျောက်ရန်၊ <strong>အားလုံး ပြရန်</strong>၊ (သို့) မြင်နိုင်မှုနှင့် အစီအစဉ်ကို စီမံရန်</td></tr><tr><td>ခေါင်းစီး၏ ညာဘက်အပေါ်ထောင့်ရှိ မြှားသင်္ကေတ</td><td>ကော်လံအလိုက် စီရန်</td></tr></tbody></table>';
$ec_lang['lpn_notes_7_term']='ဇယား ကီးဘုတ် ဖြတ်လမ်းများ';
// Ctrl+Shift+V (Tom, 2026-12-21): Paste as new rows went with one Paste, the ID decides; Ctrl+Shift+V is plain text, the browser's own meaning.
$ec_lang['lpn_notes_7_def']='<table class="lpn-notes-table"><tbody><tr><td>မြှားခလုတ်များ</td><td>ရွှေ့ရန်။</td></tr><tr><td>Tab, Enter</td><td>ထည့်သွင်းမှုကို ပြီးဆုံးပြီး ဆဲလ်တစ်ခု ဘေးသို့ (Tab) သို့မဟုတ် အောက်သို့ (Enter) ရွှေ့ရန်။</td></tr><tr><td>Shift+Tab, Shift+Enter</td><td>ဆဲလ်တစ်ခု နောက်သို့ (Shift+Tab) သို့မဟုတ် အပေါ်သို့ (Shift+Enter) ရွှေ့ရန်။</td></tr><tr><td>Shift+မြှားခလုတ်များ</td><td>ရွေးချယ်မှုကို ချဲ့ရန်။</td></tr><tr><td>Ctrl+C</td><td>ရွေးချယ်ထားသည်ကို ကူးယူရန်။</td></tr><tr><td>Ctrl+D</td><td>ရွေးချယ်ထားသည်ကို ၎င်း၏ထိပ်ဆုံးအတန်းမှ အောက်သို့ ဖြည့်ရန်။</td></tr><tr><td>Ctrl+Enter</td><td>ရွေးချယ်ထားသည်ကို လက်ရှိဆဲလ်၏ တန်ဖိုးဖြင့် ဖြည့်ရန်။</td></tr><tr><td>Ctrl+A</td><td>ဇယားတစ်ခုလုံးကို ရွေးချယ်ရန်။</td></tr><tr><td>Ctrl+Shift+V</td><td>ဆဲလ်မှ စတင်၍ ရိုးရိုးစာသားအဖြစ် နေရာအလိုက် ကူးထည့်ရန်။ ID ကို ပြောင်းလဲနိုင်သော တစ်ခုတည်းသော ကူးထည့်ခြင်း။</td></tr><tr><td>Ctrl+Shift+PageDown, Ctrl+Shift+PageUp</td><td>ဇယား သို့မဟုတ် ဂရပ် ဖြစ်စေ နောက် သို့မဟုတ် ယခင် တဘ်သို့ ပြောင်းရန်။</td></tr><tr><td><strong>Delete</strong></td><td>လက်ရှိဆဲလ်ကို ရှင်းလင်းရန်။ ရွေးထားသော အပိုင်းအခြားကို ရှင်းရန် ညာဘက်ကလစ်နှိပ်ပြီး <strong>ဖျက်ရန်</strong> ကို ရွေးပါ။</td></tr><tr><td>F2</td><td>ဆဲလ်တစ်ခုကို တည်းဖြတ်ရန် ဖွင့်ရန်။</td></tr><tr><td>Esc</td><td>တည်းဖြတ်မှုကို <strong>ပယ်ဖျက်ရန်</strong>။</td></tr></tbody></table>';
// COLOR BAND LIMITS ARE FROZEN, NOT LIVE (Task 448). Tom, 2026-08-19: *"colors are subconsciously
// expected to be stable through an animation... recomputing at each time step gives a wrong
// impression of the system. In this we are ratifying EPANET."* The mechanism is
// settings.colorFrozenBreaks in js/looped-network.js.
$ec_lang['lpn_notes_color_term']='အရောင်အပိုင်း နယ်နိမိတ်များ မပြောင်းလဲပါ';
$ec_lang['lpn_notes_color_def']='<strong>အရောင်အပိုင်း နယ်နိမိတ်များ</strong>ကို ဒေတာခွဲခြားနည်းလမ်းတစ်ခု ရွေးချယ်သည့်အခါ သတ်မှတ်သည်။ အချိန်အဆင့်တိုင်းတွင် ထပ်မသတ်မှတ်ပါ၊ ထိုသို့လုပ်လျှင် အဆင့်တိုင်းတွင် အရောင်များသည် အဓိပ္ပာယ်အသစ်ဖြစ်ပြီး စနစ်ကို မြင်သာစေရာတွင် အကျိုးမရှိပါ။ အခြေအနေတစ်ခုသည် အခြေခံ ၏ နယ်နိမိတ်များကို ပြသည်။ EPANET သည်လည်း ထိုနည်းအတိုင်း လုပ်သည်။ နယ်နိမိတ်အသစ်ရရန် နည်းလမ်းတစ်ခုကို ထပ်ရွေးချယ်ပါ သို့မဟုတ် နယ်နိမိတ်များ ထည့်သွင်းပါ။';
$ec_lang['lpn_notes_engine_term']='ဤစာမျက်နှာက အသုံးပြုသော EPANET ဗားရှင်း';
$ec_lang['lpn_notes_engine_def']='ဤစာမျက်နှာရှိ EPANET ဖြေရှင်းစက်သည် 2025 ခုနှစ် ဖေဖော်ဝါရီ 20 ရက်တွင် ထုတ်ဝေသော OWA-EPANET 2.3.5 ဖြစ်သည်။ EPANET ကို အမေရိကန်ပြည်ထောင်စု ပတ်ဝန်းကျင်ကာကွယ်ရေးအေဂျင်စီနှင့် လက်တွဲလုပ်ကိုင်သော Open Water Analytics အသိုင်းအဝိုင်းက ဖန်တီးပြီး ဗားရှင်း 2.2.0 ကို 2019 ခုနှစ် ဒီဇင်ဘာတွင် ထုတ်ဝေခဲ့သည်။ အင်ဂျင်သည် နောက်ဆုံးနံပါတ်ကို ဂဏန်းနှစ်လုံးဖြင့် ရေးသောကြောင့် လည်ပတ်မှုအစီရင်ခံစာသည် ၎င်းကို 2.3.05 ဟု ခေါ်သည်။ ၎င်းကို Luke Butler ၏ epanet-js 0.9.0 မှတစ်ဆင့် MIT လိုင်စင်အောက်တွင် ဤစာမျက်နှာသို့ ပေးပို့ပြီး ဘရောက်ဇာထဲတွင် လည်ပတ်သည် - ဖြေရှင်းရန် ကွန်ရက်ကို ဆာဗာသို့ ဘယ်တော့မျှ မပို့ပါ။';
// The Notes example (Task 785). Held by dev/lpn-spike/user-guide-notes-harness.js.
$ec_lang['lpn_guide_nt_example_term']='Net1 ပေါ်ရှိ ဥပမာ - ကွေးမျဉ်းကို ကျော်လွန်သော ရေတင်စက်';
$ec_lang['lpn_guide_nt_example_def']='Net1 ဥပမာကို ဖွင့်ပြီး <strong>ရေ</strong>၊ <strong>စာရင်းများ</strong> ကို ရွေးချယ်ပါ။ ကွေးမျဉ်း 1၊ Pump 9 အတွက် Pump Curve တွင် 250 ft တွင် 1500 gpm ဟူသော အမှတ်တစ်ခုရှိသည်။ ရေစီးနှုန်းသုညတွင် ဖိမြင့်ဆင့်မှာ 333.3 ft ဖြစ်ပြီး အမြင့်ဆုံးရေစီးနှုန်းမှာ 3000 gpm ဖြစ်သည်။ ကွေးမျဉ်း၏ အဆုံးကို ကျော်လွန်သော 3500 gpm တွင် ကွေးမျဉ်းက −120.4 ft ဖိမြင့်ဆင့်ကို ပေးသည်။ EPANET ဖြေရှင်းစက်သည် ထိုဖိမြင့်ဆင့်အတိုင်း အစီရင်ခံပြီး ရေတင်စက်တစ်လျှောက် 120.4 ft ဆုံးရှုံးမှုဟု ဆိုကာ ရေတင်စက်များသည် လုံလောက်သော ရေစီးနှုန်း သို့မဟုတ် ဖိမြင့်ဆင့် မပေးနိုင်ကြောင်း သတိပေးသည်။';
// The user manual's own entry (Task 785). Held by dev/lpn-spike/user-guide-own-harness.js.
$ec_lang['lpn_guide_own_example_def']='<p>Net1 ဥပမာကို ဖွင့်ပြီး Ctrl+K နှိပ်ကာ critical ဟု ရိုက်ပါ။ မီနူးများ က <strong>ရေ</strong>၊ <strong>ခွဲခြမ်းစိတ်ဖြာရန်</strong> အောက်ရှိ <strong>အရေးပါမှု ခွဲခြမ်းစိတ်ဖြာမှု…</strong> တန်းကို ပြသည်။ ဘောက်စ်များ က ၎င်းကို ဖော်ပြသော ထည့်သွင်းချက်များကို ပြသည်၊ ၎င်းတို့အနက် <strong>ရှာဖွေရန်နှင့် အစားထိုးရန်</strong>၊ <strong>မီးငြိမ်းသတ်ရေးစီးနှုန်း ခွဲခြမ်းစိတ်ဖြာချက်</strong>၊ <strong>အရေးပါမှု ခွဲခြမ်းစိတ်ဖြာမှု</strong>နှင့် ဤထည့်သွင်းချက်တို့ ပါဝင်သည်။ တန်းကို ရွေးချယ်လျှင် <strong>အရေးပါမှု ခွဲခြမ်းစိတ်ဖြာမှု…</strong> သည် <strong>ခွဲခြမ်းစိတ်ဖြာရန်</strong> မီနူးတွင် ရှိရာကို ပြပြီး ၎င်းကို မလည်ပတ်ပါ။</p>';
$ec_lang['lpn_id_invalid']='နေရာလွတ်နှင့် ကိုးကားအမှတ်အသား မပါသော ID တစ်ခုကို ရိုက်ထည့်ပါ။';
$ec_lang['lpn_id_taken']='ထို ID ကို အသုံးပြုပြီးဖြစ်ပါသည်။';
$ec_lang['lpn_diag_no_fixed_head']='ရေကန် (သို့) ရေတိုက်တစ်ခု ထည့်ပါ။ ကွန်ရက်ကို မဖြေရှင်းနိုင်မီ သိရှိပြီးသား ရေမျက်နှာပြင်အဆင့် အနည်းဆုံး တစ်ခု လိုအပ်ပါသည်။';
$ec_lang['lpn_diag_dangling_link']='ပိုက်လိုင်း (သို့) ရေတင်စက်တစ်ခုသည် မရှိတော့သော နေရာတစ်ခုနှင့် ချိတ်ဆက်နေသည် -';
$ec_lang['lpn_diag_unreachable']='ဤနေရာများတွင် ရေကန် သို့မဟုတ် ရေတိုက်သို့ လမ်းကြောင်း မရှိပါ -';
// Tom, 2026-10-09: a node nothing connects to a source is left out of the run, not refused. The
// ids stand in the status bar until the network changes. Said in EPANET's own terms (junction,
// reservoir, tank) and never as an error, because the run happened.
$ec_lang['lpn_omitted_note']='ရေကန် သို့မဟုတ် ရေတိုက်သို့ လမ်းကြောင်း မရှိသောကြောင့် ဤအတွက် မထည့်သွင်းထားပါ - {ids}';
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
$ec_lang['lpn_engine_fetching']='EPANET ဖြေရှင်းစက်ကို ဒေါင်းလုဒ်လုပ်နေသည်။ တစ်ကြိမ်သာ ဒေါင်းလုဒ်လုပ်ပြီး ဤစက်ပေါ်တွင် သိမ်းထားသဖြင့် နောက်ပိုင်းတွင် အင်တာနက်မလိုဘဲ အလုပ်လုပ်သည်။';
$ec_lang['lpn_engine_ready']='EPANET ဖြေရှင်းစက်ကို ယခု ဤစက်ပေါ်တွင် သိမ်းထားပြီး အင်တာနက်မလိုဘဲ အလုပ်လုပ်သည်။';
$ec_lang['lpn_engine_unavailable']='ဤကွန်ရက်ကို ဖြေရှင်းရန် လိုအပ်သော EPANET ဖြေရှင်းစက်ကို ဒေါင်းလုဒ်မလုပ်နိုင်ခဲ့ပါ။ အင်တာနက်သို့ တစ်ကြိမ်ချိတ်ဆက်ပြီးနောက် ဖြေရှင်းစက်ကို ဤစက်ပေါ်တွင် သိမ်းထားသည်။';
// The cause-specific sibling: {reason} is lpn_time_engine_fetch_failed (only a download can reach this notice).
// Offline keeps the sentence above. {wrong} in lpn_time_engine_run_failed is filled with lpn_wrong_btn.
$ec_lang['lpn_engine_unavailable_why']='EPANET ဖြေရှင်းစက်မပါဘဲ ဤကွန်ရက်ကို ဖြေရှင်း၍မရပါ။ {reason}';
$ec_lang['lpn_engine_needed_loading']='သင်တည်ဆောက်နေစဉ် EPANET ဖြေရှင်းစက်ကို ဖွင့်နေသည်။ အပြည့်အဝ ဖွင့်ပြီးသောအခါ အဖြေများ ရရှိနိုင်ပါလိမ့်မည်။';
// **THE WAIT, SAID OUT LOUD, WITH A NUMBER ON IT** (ROADMAP Task 608). The first sentence is Tom's
// own, 2026-09-08, and "Continue working" is the half that matters: it says the page is not frozen.
// The other two are the progress readout, which is a whole sentence of its own so a language can
// put the number where it belongs. There is no invented percentage: where the transfer does not
// state a total, the kilobytes are reported instead and the reader is told why.
// The bar under that sentence is named for a screen reader, which cannot see it fill.
$ec_lang['lpn_engine_bar_label']='ဖြေရှင်းစက် ဖွင့်နေမှု တိုးတက်မှု';
$ec_lang['lpn_engine_wait']='ဖြေရှင်းစက် ဖွင့်နေသည်။ အဖြေများ ခဏအတွင်း နှောင့်နှေးမည်။ ဆက်လက် အလုပ်လုပ်ပါ။';
$ec_lang['lpn_engine_wait_pct']='ဖြေရှင်းစက် {percent}% ဖွင့်ပြီးပါပြီ။';
$ec_lang['lpn_engine_wait_bytes']='ဖြေရှင်းစက် {kb} KB ယခုအထိ ဖွင့်ပြီးပါပြီ။ စုစုပေါင်း မရနိုင်သောကြောင့်၊ ပြီးဆုံးသည့် ရာခိုင်နှုန်းကို မသိနိုင်ပါ။';
$ec_lang['lpn_engine_needed_failed']='EPANET ဖြေရှင်းစက်ကို မရရှိသေးပါ၊ ဖွင့်၍လည်း မရနိုင်ပါ၊ ဤကွန်ရက်ကို ၎င်းဖြင့်သာ ဖြေရှင်းနိုင်ပါသည်။ အင်တာနက်ချိတ်ဆက်ထားသောအခါ ၎င်းကို ဖွင့်ပါလိမ့်မည်။';
$ec_lang['lpn_engine_needed_failed_why']='ဤကွန်ရက်ကို EPANET ဖြေရှင်းစက်ဖြင့်သာ ဖြေရှင်းနိုင်သည်။ {reason}';
$ec_lang['lpn_diag_valve_on_fixed_head']='ဤဗားလ်များသည် ရေကန် သို့မဟုတ် ရေတိုက်သို့ တိုက်ရိုက်ချိတ်ထားပြီး ထို node ၏ HGL ကို ပုံသေသတ်မှတ်ထားသဖြင့် ဗားလ်တွင် ထိန်းချုပ်စရာ မရှိပါ။ ဗားလ်နှင့် ရေကန် သို့မဟုတ် ရေတိုက်ကြားတွင် ပိုက်လိုင်းတိုတစ်ခု ထည့်ပါ -';
$ec_lang['lpn_diag_not_converged']='အဖြေ မတွေ့ရှိခဲ့ပါ။ အချင်းသုည ကဲ့သို့ လက်တွေ့ဘဝတွင် မဖြစ်နိုင်သော တန်ဖိုးများကို စစ်ဆေးပါ။';
// **THE NUMBERS ARE DRAWN AND MARKED, NOT THROWN AWAY** (ROADMAP Task 565). A solve that did not
// converge still produced the last iterate, and that is every number this page has -- refusing to
// draw it leaves nothing on screen and tells the user less, not more. So it is drawn and the status
// bar leads with this. `lpn_diag_not_converged` above is still the message for a solve that gave us
// nothing at all; these are for one that gave us something we do not vouch for.
// "Converge" is the profession's word and EPANET's own, and is deliberately not simplified.
$ec_lang['lpn_diag_not_converged_drawn']='ဖြေရှင်းမှု အဖြေ မတွေ့ရှိခဲ့ပါ။ ဤဂဏန်းများသည် နောက်ဆုံး ထပ်ခါထပ်ခါ တွက်ချက်မှုသာ ဖြစ်ပြီး အဖြေ မဟုတ်ပါ။ ၎င်းတို့ကို အသုံးမပြုပါနှင့်။';
$ec_lang['lpn_diag_not_converged_trials']='ထပ်ခါထပ်ခါ တွက်ချက်မှု {iterations} ကြိမ်ပြီးနောက် ရပ်တန့်သွားသည်။';
// Both numbers are EPANET's own, read back from the engine after the run. The accuracy is the one
// the engine actually used, which is not always the one the project asked for.
$ec_lang['lpn_diag_not_converged_error']='ထပ်ခါထပ်ခါ တွက်ချက်မှု {iterations} ကြိမ်ပြီးနောက်၊ တိကျမှု သတ်မှတ်ချက် {accuracy} သို့ မရောက်ရှိသေးသော အချိုးအားဖြင့် အမှား {error} တွင် ရပ်တန့်သွားသည်။';
$ec_lang['lpn_field_roughness']='ကြမ်းတမ်းမှု';
// Which coefficient this is was invisible: assembleModel() hardcodes Hazen-Williams, so a user
// typing a Manning n of 0.013 into it got nonsense with no warning. Revisit when a friction-method
// selector lands (see numberFieldPlain()'s own note).
$ec_lang['lpn_field_roughness_tip']='Hazen-Williams C။ ဂဏန်းမြင့်လေ ပိုက်ချောမွေ့လေဖြစ်သည် - ပလပ်စတစ်အသစ်အတွက် ခန့်မှန်းခြေ 150၊ သံမဏိ (သို့) သံအသစ်အတွက် 130 နှင့် ပိုက်ဟောင်းအတွက် 100 ခန့်ဖြစ်သည်။';
$ec_lang['lpn_field_length']='အလျား';
// Task 643 (Tom, 2026-10-14): an Auto length is the slope distance. No claim about accuracy (Task 641).
$ec_lang['lpn_field_length_slope_tip']='ပိုက်အလျား။ အလိုအလျောက် ကို Check လုပ်ထားလျှင် အလျားကို ဆင်ခြေလျှောတစ်လျှောက် တိုင်းသည် - ဆွဲထားသော အလျားကို အဆုံး node နှစ်ခုကြား အမြင့်ကွာခြားချက်နှင့် ပေါင်းစပ်ထားသည်။';
$ec_lang['lpn_field_from']='မှ';
$ec_lang['lpn_field_to']='သို့';
// Tom, 2026-10-09: From and To are editable text. Said in the box a refused ID is said in.
$ec_lang['lpn_link_end_unknown']='ID {id} ဖြင့် နေရာ မရှိပါ။';
$ec_lang['lpn_link_end_same']='မှ နှင့် သို့ သည် မတူညီသော နေရာများ ဖြစ်ရမည်။';
// Tom, 2026-10-09: "Break link for node?", adapted to name the pipe. The two answers are Yes and No
// because No is not a cancel: it places the node where it was pressed, joined to nothing.
$ec_lang['lpn_split_pipe_ask']='ပိုက်လိုင်း {id} ကို ဤနေရာတွင် ခွဲမလား။';
// Object snap (Task 782). The tip beside the snap glyph on a pipe vertex: "Pipe 10, vertex 2". A node
// or a pipe is named by its type word and ID alone.
$ec_lang['lpn_snap_vertex']='{link}၊ အကွေ့မှတ် {n}';
// A tank, reservoir or junction snapped onto a node of another type is placed at exactly that
// position. Two nodes at one point are legal in EPANET, and the map cannot show that they are separate.
$ec_lang['lpn_snap_node_on_node']='{new} ကို {target} ၏ တည်နေရာတွင် ထားခဲ့သည်။ နေရာနှစ်ခုကို မချိတ်ဆက်ထားပါ။';
// The same, for a node DRAGGED onto another node.
$ec_lang['lpn_snap_moved_on_node']='{moved} ကို {target} ၏ တည်နေရာသို့ ရွှေ့ခဲ့သည်။ နေရာနှစ်ခုကို မချိတ်ဆက်ထားပါ။';
// The Shape (Task 779): map annotation, a point, a polyline or a polygon. Tom, 2026-10-06: "Either
// way, we call it a 'Shape'". The tip beside the snap glyph on a Shape point: "Shape S1, point 2".
$ec_lang['lpn_snap_shape_point']='{shape}၊ အမှတ် {n}';
// Plain-text wording of the concept mphl_total_junction_k/mphl_junction_loss already own (their
// values carry k<sub>m</sub> markup, incompatible with this popup's textContent-only fields) --
// Tom, 2026-07-30, "default to 2" matches mphl_total_junction_k_tip's own stated default exactly.
// ---- Valve fields (Task 248 phase 2) ----
// THE SETTING IS A DIFFERENT QUANTITY FOR EACH TYPE, which is why there are three labels here and
// not one "Setting". A pressure, a flow and a bare loss coefficient are not the same number in
// different units, and one shared label would have to be vague enough to cover all three.
$ec_lang['lpn_field_valve_type']='ဗားလ် အမျိုးအစား';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_type_tip']='ဗားလ်အမျိုးအစား။ ညှစ်ဗားလ် (TCV) သည် ပုံသေ ဆုံးရှုံးမှုတစ်ခုကို သက်ရောက်စေသည်။ PRV, PSV နှင့် FCV တို့သည် ဖိအား သို့မဟုတ် ရေစီးနှုန်းကို ထိန်းပြီး ဟိုက်ဒရောလစ် အခြေအနေ ပြောင်းလဲသည်နှင့်အမျှ အပြည့်ဖွင့်၊ ပိတ် သို့မဟုတ် တစ်စိတ်တစ်ပိုင်း ပိတ်သည်။ PBV သည် ပုံသေဖိအားတစ်ခုကို ဖယ်ရှားပြီး GPV သည် ဖိမြင့်ဆင့်ဆုံးရှုံးမှု ကွေးမျဉ်းကို လိုက်သည်။ အမျိုးအစားတို့သည် မတူညီသော ဟိုက်ဒရောလစ် ဂုဏ်သတ္တိများကို ထိန်းသဖြင့် အမျိုးအစား ပြောင်းလျှင် သတ်မှတ်ချက်များ ဆုံးရှုံးနိုင်သည်။';
// THE ENGLISH IS ELLIPTICAL ON PURPOSE -- the noun "valve" is dropped because the dropdown above
// already says "Valve type" -- so a translator meets a bare modifier with no head noun, and
// "throttle" alone pulls hard toward a car accelerator. Each _syn supplies the noun plus alternates
// (Wave 0, sprint 316; wording approved by Tom 2026-08-14, who rejected "pressure holding" for PSV).
$ec_lang['lpn_valve_type_tcv']='ညှစ်ဗားလ် (TCV)';
$ec_lang['lpn_valve_type_prv']='ဖိအားလျှော့ ဗားလ် (PRV)';
$ec_lang['lpn_valve_type_psv']='ဖိအားထိန်း ဗားလ် (PSV)';
$ec_lang['lpn_valve_type_fcv']='ရေစီးနှုန်းထိန်းချုပ် ဗားလ် (FCV)';
// The two EPANET valve types this page used to substitute with an open pipe (Task 248, 2026-08-17).
// Both keep EPANET's own name and initials, for the same reason the four above do: an engineer who
// knows the model knows these letters, and a name of our own invention would make them look up ours.
$ec_lang['lpn_valve_type_pbv']='ဖိအားချိုးဗားလ် (PBV)';
$ec_lang['lpn_valve_type_gpv']='အထွေထွေအသုံးပြု ဗားလ် (GPV)';
$ec_lang['lpn_field_valve_setting_drop']='ဖိအားကျဆင်းမှု';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_drop_tip']='ဗားလ်က ဖယ်ရှားလိုက်သော ဖိအား။ ဖိအားချိုးဗားလ်သည် ရေမည်သို့ပင်စီးနေစေ ဤပမာဏအတိုင်း ဖိအားကို အမြဲတမ်း ဖယ်ရှားသည်။ ၎င်းသည် ဗားလ်ကို ဖြတ်သန်းသော ကျဆင်းမှုဖြစ်ပြီး ထိန်းထားရမည့်ဖိအား မဟုတ်ပါ။';
$ec_lang['lpn_inp_drop_gpv_curve']='ဤဗားလ်သည် ဖိုင်တွင်မရှိသော ဖိမြင့်ဆင့်ဆုံးရှုံးမှု ကွေးမျဉ်းတစ်ခုကို ရည်ညွှန်းသည်။ ဗားလ်ကို ကွေးမျဉ်းမပါဘဲ တင်သွင်းခဲ့သဖြင့် ကွေးမျဉ်းတစ်ခု မရွေးမချင်း အပြည့်ဖွင့်ထားသည်။';
$ec_lang['lpn_gpv_curve_source']='ဗားလ် ဖိမြင့်ဆင့်ဆုံးရှုံးမှု ကွေးမျဉ်း';
// Edited by TGH 2026-09-07
$ec_lang['lpn_gpv_curve_source_tip']='စာရင်းများ ဘောက်စ်ရှိ ကွေးမျဉ်းတစ်ခုသည် ရေစီးနှုန်းတစ်ခုစီတွင် ဤဗားလ်မှတစ်ဆင့် ဖိမြင့်ဆင့်ဆုံးရှုံးမှုကို ပေးသည်။ ဗားလ်အများအပြားသည် တူညီသော ကွေးမျဉ်းကို သုံးနိုင်ပြီး ထိုနေရာတွင် တည်းဖြတ်လျှင် ၎င်းတို့အားလုံး ပြောင်းလဲသည်။';
$ec_lang['lpn_field_valve_setting_pressure']='ဖိအား ဆက်တင်';
$ec_lang['lpn_field_valve_setting_pressure_tip']='ဖိအားလျှော့ဗားလ်သည် ၎င်း၏ အောက်ရေစီးဘက်ရှိ ဖိအားကို ဤတန်ဖိုး သို့မဟုတ် ထိုထက်နိမ့်စွာ ထိန်းသည်။ ဖိအားထိန်းဗားလ်သည် ၎င်း၏ အထက်ရေစီးဘက်ရှိ ဖိအားကို ဤတန်ဖိုး သို့မဟုတ် ထိုထက်မြင့်စွာ ထိန်းသည်။';
$ec_lang['lpn_field_valve_setting_flow']='ရေစီးနှုန်း ဆက်တင်';
$ec_lang['lpn_field_valve_setting_flow_tip']='ဗားလ်ကို ဖြတ်သန်းနိုင်သော အများဆုံး ရေစီးနှုန်း။ ရေစီးနှုန်းသည် ဤတန်ဖိုးထက် နည်းလျှင် ဗားလ်သည် အပြည့်ဖွင့်ထားပြီး ဆုံးရှုံးမှု မထည့်ပါ။';
$ec_lang['lpn_field_valve_setting']='သတ်မှတ်ချက်';
$ec_lang['lpn_field_valve_setting_loss']='ဆုံးရှုံးမှု ကိန်း';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_loss_tip']='ညှစ်ဗားလ်က ဖယ်ရှားသော ဖိမြင့်ဆင့်၊ ရေအလျင် ဖိမြင့်ဆင့်၏ အဆအဖြစ်။ ဗားလ်အပြည့်ဖွင့်ထားလျှင် 0 ကို သုံးပါ။ ဤတန်ဖိုးတစ်ခုတည်းသည် ညှစ်ဗားလ်၏ ဆုံးရှုံးမှုတစ်ခုလုံး ဖြစ်သည်။';
$ec_lang['lpn_field_valve_diameter_tip']='ဗားလ်ပေါက်၏ အချင်း။ ဗားလ်ကို ဖြတ်သန်းသော ရေအလျင်နှုန်းကို ဤအချင်းမှ တွက်ချက်ပြီး ဆုံးရှုံးမှုကို ထိုရေအလျင်နှုန်းမှ တွက်ချက်သည်။';
$ec_lang['lpn_field_valve_km_tip']='ဗားလ်ကို အပြည့်ဖွင့်ထားချိန်တွင် ဗားလ်ကိုယ်ထည်ကြောင့် ဖြစ်သော ဆုံးရှုံးမှု၊ ဗားလ်သတ်မှတ်ချက်ကြောင့် ဖြစ်သော ဆုံးရှုံးမှုအပြင် ထပ်ပေါင်းသည်။ ၎င်းကို ရေအလျင် ဖိမြင့်ဆင့်၏ အဆအဖြစ် ဖော်ပြသည်။ လျစ်လျူရှုရန် 0 ကို သုံးပါ။';
$ec_lang['lpn_field_km']='ဒေသဆိုင်ရာ ဆုံးရှုံးမှု ကိန်း၊ k';
// Short form of the same concept, for the two NARROW uses: the Labels checkbox list and the on-map
// legend beside it. Per CLAUDE.md's rule that a shared label must fit its narrowest use, these get
// their own key rather than being asked to carry the full popup-field wording -- an on-map legend
// entry reading "Minor (local) loss coefficient, km" would set the width of the whole legend box.
$ec_lang['lpn_field_km_short']='ဒေသဆိုင်ရာ ဆုံးရှုံးမှု၊ k';
// **A PUMP NAMES A CURVE IN THE LIBRARY** (Task 586, Tom: *"move all pump curve data to the Library
// under curves and leave only curve references in the pump properties"*). `lpn_pump_curve_own` and
// `lpn_pump_curve_ref_note` went with the change: they were the two halves of `curveRef`, which
// named ANOTHER PUMP to copy points from because there was nothing else to point at. Two pumps on
// one curve name the same curve now, so there is no borrow to describe.
$ec_lang['lpn_pump_curve_source']='ရေတင်စက် ဖိမြင့်ဆင့် ကွေးမျဉ်း';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pump_curve_source_tip']='စာရင်းများ ဘောက်စ်ရှိ ကွေးမျဉ်းတစ်ခုသည် ရေစီးနှုန်းတစ်ခုစီတွင် ဤရေတင်စက်က ပေါင်းထည့်ပေးသော ဖိမြင့်ဆင့်ကို ပေးသည်။ ရေတင်စက်အများအပြားသည် တူညီသော ကွေးမျဉ်းကို သုံးနိုင်ပြီး ထိုနေရာတွင် တည်းဖြတ်လျှင် ၎င်းတို့အားလုံး ပြောင်းလဲသည်။';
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
$ec_lang['lpn_field_desc']='ဖော်ပြချက်';
// THE THREE THINGS SOMEBODY HAS TO KNOW, and the third is the one nothing else on the page says: a
// description is free text, so the tag's one-word rule does NOT apply to it, but a line break cannot
// be written as a trailing comment and is turned into a space. The tip says what the field is for
// first, because that is what a reader of a blank box wants.
// **THE ELEMENT'S TAG** (Task 579, EPANET's `[TAGS]`). Deliberately not called a "label": on this
// page a Label is our own annotation and a Text is EPANET's label, and a third word in that
// neighbourhood is the collision CLAUDE.md's vocabulary rule exists to stop. Tag is EPANET's own
// word for this and a hydraulic engineer already knows it.
$ec_lang['lpn_field_tag']='တဂ်';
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
$ec_lang['lpn_field_tag_tip']='Tag သည် ဖိအားဇုန် (သို့) အလုပ်အမိန့်စာ ကဲ့သို့ သင်လိုသလို မည်သည့်အဓိပ္ပါယ်မဆို ဆောင်နိုင်သည်။ ဤနေရာ (သို့) EPANET ရှိ မည်သည့် တွက်ချက်မှုမျှ ၎င်းကို မဖတ်ပါ။ Tag သည် စကားလုံးတစ်လုံးသာ ဖြစ်ရမည် - EPANET သည် ကွက်လပ်ပထမဆုံးတွင် ဖတ်ရှုမှု ရပ်တန့်သောကြောင့်၊ သင်ရိုက်နေစဉ် ကွက်လပ်ကို ငြင်းပယ်မည်။ ၎င်းကို EPANET ဖိုင်ထဲသို့ သယ်ဆောင်ပြီး ထုတ်ဆောင်သည်။';
$ec_lang['lpn_pump_effic_curve']='ရေတင်စက် ထိရောက်မှု ကွေးမျဉ်း';
$ec_lang['lpn_pump_effic_curve_tip']='စာရင်းများ ဘောက်စ်ရှိ ကွေးမျဉ်းတစ်ခုသည် ရေစီးနှုန်းတစ်ခုစီတွင် ဤရေတင်စက်၏ ထိရောက်မှုကို ပေးသည်။ ရေတင်စက်အများအပြားသည် တူညီသော ကွေးမျဉ်းကို သုံးနိုင်ပြီး ထိုနေရာတွင် တည်းဖြတ်လျှင် ၎င်းတို့အားလုံး ပြောင်းလဲသည်။ ဤရေတင်စက်တွင် ကိုးကားချက်သာ ရှိသည်၊ အမှတ်များကို စာရင်းများ၊ ကွေးမျဉ်းများ တွင် ဖတ်ပြီး တည်းဖြတ်သည်။';
// **THE STRINGS EVERY CURVE CONTROL SHARES** (Task 586). One chooser serves a pump's head curve, a
// pump's efficiency curve and a valve's head-loss curve, so its fixed entries are keyed once.
$ec_lang['lpn_curve_none']='ကွေးမျဉ်း မရွေးချယ်ရသေးပါ';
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
$ec_lang['lpn_curve_kind_head']='ရေတင်စက် ဖိမြင့်ဆင့်';
$ec_lang['lpn_curve_kind_effic']='ရေတင်စက် ထိရောက်မှု';
$ec_lang['lpn_curve_kind_volume']='ရေတိုက် ပမာဏ';
$ec_lang['lpn_curve_kind_headloss']='ဗားလ် ဖိမြင့်ဆင့်ဆုံးရှုံးမှု';
// **NOT A FIFTH KIND.** A curve whose file states no type comment and which nothing references, so
// there is nothing to state. It is never offered as a choice; it is only shown, already selected,
// on a curve in that state, so it can be seen and changed.
$ec_lang['lpn_curve_kind_generic']='အမျိုးအစား မဖော်ပြထားပါ';
// A volume curve's second column. It has no unit family on this page and is carried as the file's
// own number, so the heading names the quantity and no unit.
$ec_lang['lpn_curve_volume_col']='ပမာဏ';
$ec_lang['lpn_pump_effic_col']='ထိရောက်မှု';
// The pump's own efficiency curve, editable since Task 585. Growable where the head curve's table
// is three fixed rows, because this page FITS a head curve from at most three points while EPANET
// reads an efficiency curve directly: truncating an imported five-point curve would be rewriting
// numbers that are the user's.
$ec_lang['lpn_pump_effic_global']='ဤရေတင်စက်တွင် ထိရောက်မှု ကွေးမျဉ်း ရွေးမထားသောကြောင့် ကွန်ရက်တစ်ခုလုံးအတွက် သတ်မှတ်ထားသော ထိရောက်မှု {percent} ဖြင့် လည်ပတ်သည်။';
$ec_lang['lpn_pump_effic_unstated']='ဤရေတင်စက်သည် {name} ဟု ခေါ်သော ထိရောက်မှု ကွေးမျဉ်းတစ်ခုကို ရည်ညွှန်းနေသော်လည်း၊ ဤပရောဂျက်တွင် ၎င်းကို အဓိပ္ပါယ်ဖွင့်ဆိုထားခြင်း မရှိသောကြောင့်၊ ကွန်ရက်တစ်ခုလုံးအတွက် သတ်မှတ်ထားသော ထိရောက်မှု {percent} ဖြင့် လည်ပတ်သည်။';
// Persistent mode-hint line (Task 146.01 follow-up, 2026-07-30): whole sentences, not composed
// from a "Mode:" prefix + the tool's own label, per CLAUDE.md's concept-level label reuse rule --
// word order/grammar around a mode name varies by language, so each mode gets its own full string.
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_select']='မုဒ် - ရွေးချယ်ရန်။ အစိတ်အပိုင်း၊ အညွှန်း သို့မဟုတ် စာသားတစ်ခုကို ကြည့်ရန် သို့မဟုတ် ပြောင်းရန် ရွေးချယ်ပါ။ node၊ အညွှန်း သို့မဟုတ် စာသားတစ်ခုကို ရွှေ့ရန် ဆွဲပါ။ ပိုက်လိုင်းတစ်ခု၏ အကွေ့များကို ထည့်ရန် သို့မဟုတ် ဖယ်ရန် အကွေ့မှတ်များ ကိရိယာကို သုံးပါ။';
$ec_lang['lpn_mode_delete']='မုဒ် - ဖျက်ရန်။ အစိတ်အပိုင်းတစ်ခုကို ဖျက်ရန် မြေပုံပေါ်တွင် ၎င်းကို နှိပ်ပါ။';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_vertices']='မုဒ် - အကွေ့မှတ်များ။ ပိုက်လိုင်းတိုင်း၏ အကွေ့မှတ်များကို လေးထောင့်သေးသေး လက်ကိုင်များအဖြစ် ပြသည်။ အကွေ့မှတ်ထည့်ရန် ပိုက်လိုင်းပေါ်ရှိ အမှတ်တစ်ခု သတ်မှတ်ပါ၊ ဖယ်ရန် လက်ကိုင်ကို ရွေးချယ်ပါ၊ သို့မဟုတ် ရွှေ့ရန် လက်ကိုင်ကို ဆွဲပါ။ ဤမုဒ်တွင် မြေပုံပေါ်ရှိ အခြားအရာများကို ပြောင်း၍ မရပါ။';
$ec_lang['lpn_mode_zoom_window']='မုဒ် - ဇူးမ်ဝင်းဒိုး။ မြေပုံပေါ်တွင် ဘောက်စ်တစ်ခု၏ ဆန့်ကျင်ဘက်ထောင့်နှစ်ခုကို သတ်မှတ်ပါ၊ သို့မဟုတ် တစ်ခုကို ဆွဲ၍ ၎င်းကို ဇူးမ်ဝင်ပါ။';
// One-shot notice when the Delete key is pressed with nothing picked (Task 415). It has to name the
// gesture, because the whole point of the change is that the order is now subject, then verb.
$ec_lang['lpn_select_first']='မည်သည့်အရာမျှ မရွေးချယ်ထားပါ။ မြေပုံပေါ်ရှိ အစိတ်အပိုင်းတစ်ခုကို အရင်ရွေးချယ်ပြီး Delete ကို နှိပ်ပါ။';
$ec_lang['lpn_mode_add_junction']='မုဒ် - ဆက်စပ်နေရာ ထည့်ရန်။ ဆက်စပ်နေရာတစ်ခု ထားရန် မြေပုံပေါ်တွင် တည်နေရာတစ်ခု သတ်မှတ်ပါ။ အစိတ်အပိုင်းများ၊ အညွှန်းများနှင့် စာသားများကို ပြောင်းရန် သို့မဟုတ် ရွှေ့ရန် ရွေးချယ်ရန် မုဒ်သို့ ပြောင်းပါ။';
$ec_lang['lpn_mode_add_reservoir']='မုဒ် - ရေကန် ထည့်ရန်။ ရေကန်တစ်ခု ထားရန် မြေပုံပေါ်တွင် တည်နေရာတစ်ခု သတ်မှတ်ပါ။ အစိတ်အပိုင်းများ၊ အညွှန်းများနှင့် စာသားများကို ပြောင်းရန် သို့မဟုတ် ရွှေ့ရန် ရွေးချယ်ရန် မုဒ်သို့ ပြောင်းပါ။';
$ec_lang['lpn_mode_add_tank']='မုဒ် - ရေတိုက် ထည့်ရန်။ ရေတိုက်တစ်ခု ထားရန် မြေပုံပေါ်တွင် တည်နေရာတစ်ခု သတ်မှတ်ပါ။ အစိတ်အပိုင်းများ၊ အညွှန်းများနှင့် စာသားများကို ပြောင်းရန် သို့မဟုတ် ရွှေ့ရန် ရွေးချယ်ရန် မုဒ်သို့ ပြောင်းပါ။';
$ec_lang['lpn_mode_add_pipe']='မုဒ် - ပိုက်လိုင်း ထည့်ရန်။ စတင် node တစ်ခုကို ရွေးပြီး ၎င်းတို့ကို ချိတ်ရန် ဆုံးမည့် node ကို ရွေးချယ်ပါ။ မျဉ်းကို ကွေ့စေရန် ကြားရှိ နေရာလွတ်တွင် အမှတ်များ သတ်မှတ်ပါ၊ သို့မဟုတ် ပြန်စရန် Escape နှိပ်ပါ။ အစိတ်အပိုင်းများ၊ အညွှန်းများနှင့် စာသားများကို ပြောင်းရန် သို့မဟုတ် ရွှေ့ရန် ရွေးချယ်ရန် မုဒ်သို့ ပြောင်းပါ။';
$ec_lang['lpn_mode_add_pump']='မုဒ် - ရေတင်စက် ထည့်ရန်။ စတင် node တစ်ခုကို ရွေးပြီး ၎င်းတို့ကို ချိတ်ရန် ဆုံးမည့် node ကို ရွေးချယ်ပါ။ မျဉ်းကို ကွေ့စေရန် ကြားရှိ နေရာလွတ်တွင် အမှတ်များ သတ်မှတ်ပါ၊ သို့မဟုတ် ပြန်စရန် Escape နှိပ်ပါ။ အစိတ်အပိုင်းများ၊ အညွှန်းများနှင့် စာသားများကို ပြောင်းရန် သို့မဟုတ် ရွှေ့ရန် ရွေးချယ်ရန် မုဒ်သို့ ပြောင်းပါ။';
$ec_lang['lpn_mode_add_valve']='မုဒ် - ဗားလ် ထည့်ရန်။ စတင် node တစ်ခုကို ရွေးပြီး ၎င်းတို့ကို ချိတ်ရန် ဆုံးမည့် node ကို ရွေးချယ်ပါ။ မျဉ်းကို ကွေ့စေရန် ကြားရှိ နေရာလွတ်တွင် အမှတ်များ သတ်မှတ်ပါ၊ သို့မဟုတ် ပြန်စရန် Escape နှိပ်ပါ။ အစိတ်အပိုင်းများ၊ အညွှန်းများနှင့် စာသားများကို ပြောင်းရန် သို့မဟုတ် ရွှေ့ရန် ရွေးချယ်ရန် မုဒ်သို့ ပြောင်းပါ။';
// Text was wrong (Tom, 2026-07-30): "click a node first to anchor it there" implied a two-click
// sequence (click node, THEN click to place), but placing near a node anchors it in that ONE click.
$ec_lang['lpn_mode_add_text']='မုဒ် - စာသား ထည့်ရန်။ စာသားတစ်ခု ထားရန် မြေပုံပေါ်တွင် တည်နေရာတစ်ခု သတ်မှတ်ပါ။ စာသားကို node တစ်ခုနှင့် တွဲရန် ထို node အနီးရှိ တည်နေရာကို သတ်မှတ်ပါ။ အစိတ်အပိုင်းများ၊ အညွှန်းများနှင့် စာသားများကို ပြောင်းရန် သို့မဟုတ် ရွှေ့ရန် ရွေးချယ်ရန် မုဒ်သို့ ပြောင်းပါ။';
$ec_lang['lpn_mode_add_chain']='မုဒ် - ဆက်စပ်နေရာ ပိုက်လိုင်း ဆက်တိုက်။ ဆက်စပ်နေရာတစ်ခု ထည့်ရန် မြေပုံပေါ်တွင် အမှတ်တစ်ခု သတ်မှတ်ပါ၊ ထို့နောက် ပိုက်လိုင်းတစ်ခုနှင့် ဆက်စပ်နေရာတစ်ခု ထည့်ရန် နောက်အမှတ်တစ်ခုစီကို သတ်မှတ်ပါ။ ရှိပြီးသား node တစ်ခုကို သတ်မှတ်၍ ၎င်းမှ ဆက်လက်နိုင်သည်။ ဆက်တိုက်ကို အဆုံးသတ်ရန် Escape နှိပ်ပါ။ အစိတ်အပိုင်းများ၊ အညွှန်းများနှင့် စာသားများကို ပြောင်းရန် သို့မဟုတ် ရွှေ့ရန် ရွေးချယ်ရန် မုဒ်သို့ ပြောင်းပါ။';
$ec_lang['lpn_mode_add_shape']='မုဒ် - ရေးဆွဲပုံ ထည့်ခြင်း။ အမှတ်တစ်ခုစီကို သတ်မှတ်ပါ။ အပြီးသတ်ရန် နောက်ဆုံးအမှတ်ကို ထပ်မံသတ်မှတ်ပါ (သို့) Enter နှိပ်ပါ၊ ပိုလီဂွန်ကို ပိတ်ရန် ပထမအမှတ်ကို သတ်မှတ်ပါ။';
// Toolbar button tips (Tom, 2026-07-30): hover/tap explanations on the two buttons a new user is
// most likely to miss the point of -- that Select is what you use to edit/move things, and that a
// label itself can be dragged. Both economize on translation for later, per CLAUDE.md's tip-only
// whole-label-wrap convention -- the button itself is already the click target (no separate "?"
// glyph needed), so the tip goes straight on the button as a title, matched to the .ec-help class.
$ec_lang['lpn_tip_select']='မြေပုံပေါ်ရှိ အစိတ်အပိုင်းများနှင့် စာသားများကို ရွေးချယ်ရန်၊ ရွှေ့ရန်၊ ဆွဲရန် သို့မဟုတ် မြေပုံကို ရွှေ့ရန် ဤမုဒ်ကို သုံးပါ။ ၎င်းသည် မူလမုဒ်ဖြစ်သည်။ လုပ်ဆောင်နေသော လုပ်ဆောင်ချက်ကို ပယ်ဖျက်ရန် Esc ကို တစ်ကြိမ်နှိပ်ပါ၊ ရွေးချယ်မှုကို ရှင်းရန် Esc ကို ထပ်နှိပ်ပါ။';
// Edited by TGH 2026-09-07
$ec_lang['lpn_method_switch_confirm']='ပွတ်တိုက်မှုနည်းလမ်း ပြောင်းခြင်းသည် သင့်ပိုက်လိုင်းများတွင် ထည့်ထားပြီးသော ကြမ်းတမ်းမှုဂဏန်းများကို မပြောင်းလဲပါ၊ နည်းလမ်းတစ်ခုအတွက် ကြမ်းတမ်းမှုသည် အခြားနည်းလမ်းအတွက် အဓိပ္ပာယ်မရှိပါ။ ဤနောက် ပိုက်လိုင်းတိုင်းကို စစ်ဆေးပါ။ ဤသို့ဖြစ်စေ ပြောင်းမလား။';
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
$ec_lang['lpn_field_closed']='ပိတ်';
$ec_lang['lpn_field_closed_tip']='ရေဖြတ်သန်း၍ မရစေရန် ဤပိုက်လိုင်းကို ပိတ်ပါ။ ပိုက်လိုင်းသည် မြေပုံပေါ်တွင် ဆက်ရှိပြီး ၎င်း၏ ဂဏန်းအားလုံးကို ဆက်ထားကာ မည်သည့်အချိန်မဆို ပြန်ဖွင့်နိုင်သည်။';
$ec_lang['lpn_field_x']='X';
$ec_lang['lpn_field_y']='Y';
// A geographic project's coordinates (Task 145). The SAME two rows as X and Y, in the vocabulary
// that project uses -- longitude is the x one and latitude the y one, which is the opposite order
// from the "lat, long" a person says out loud.
$ec_lang['lpn_field_lon']='လောင်ဂျီတွဒ်';
$ec_lang['lpn_field_lat']='လတ်တီကျုဒ်';
// The two axes of a projected coordinate system, named as a surveyor names them. Read in PUBLIC
// order, northing first, which is the same order the latitude above is read in.
$ec_lang['lpn_field_northing']='မြောက်ဘက် ကိုဩဒိနိတ်';
$ec_lang['lpn_field_easting']='အရှေ့ဘက် ကိုဩဒိနိတ်';
// layout: status strip. The one-line readout at the bottom of the map, where the full words
// spend most of the line. A surveyor reads these off a single letter; use your language's own.
$ec_lang['lpn_field_northing_abbr']='N';
$ec_lang['lpn_field_easting_abbr']='E';
// layout: table heading, the Vertices column's order hint "(Lat/Lon|Lat/Lon|...)" (Tom, 2026-09-28).
// The short forms of Latitude and Longitude above, in a narrow column heading; use your language's
// own customary abbreviation.
$ec_lang['lpn_field_lat_abbr']='လတ်';
$ec_lang['lpn_field_lon_abbr']='လောင်';
// Task 674: the coordinate rows on a node are typeable, so the six axis names above now label an
// INPUT as well as a readout. One tip for both boxes, because one sentence is true of both, and it
// states the thing a reader cannot see: a position is shared by every scenario, exactly as it is
// when the node is dragged.
$ec_lang['lpn_field_coord_tip']='ဤ node ကို အတိအကျ ချထားရန် သြဒီနိတ်တည်နေရာတစ်ခု ထည့်သွင်းပါ။ အခြေအနေတစ်ခုတွင် ဤတည်နေရာသည် ဆွဲရွှေ့ခြင်းကဲ့သို့ပင် ထိုအခြေအနေတွင်သာ သက်ရောက်သည်၊ Base တွင် node ကို အခြေအနေတိုင်းတွင် ချထားသည်။';
// Refused, and it says what the range is. Only a geographic project has one: Web Mercator has no
// finite y at the poles, so a latitude past the cut-off would put the node nowhere at all.
$ec_lang['lpn_coord_off_world']='၎င်းသည် မြေပုံပြင်ပ ဖြစ်နေသည်။ Pseudo Mercator လတ္တီတွဒ်သည် -85.05 မှ 85.05 အတွင်းနှင့် လောင်ဂျီတွဒ်သည် -180 မှ 180 အတွင်း ရှိသည်။';
$ec_lang['lpn_field_text_size']='အရွယ်အစား အဆများကိန်း';
// **SHOW AT ALL ZOOM LEVELS** (Task 705). A Text object is authored content, so it ships exempt
// from the labeling threshold and this switch is how a note is made to fade out with the generated
// labels instead. Unticking it is the only way a Text object has ever hidden because of the zoom.
$ec_lang['lpn_field_text_all_zoom']='ဇူးမ် အဆင့်တိုင်းတွင် ပြရန်';
$ec_lang['lpn_field_text_all_zoom_tip']='မည်မျှပင် ဇူးမ်ဖြင့် ဝေးထွက်သွားစေကာမူ ဤစာသားကို ရေးဆွဲမှုပေါ်တွင် ထားပါ။ မြင်ကွင်းသည် မြေပုံအောက်တွင် သတ်မှတ်ထားသော အညွှန်းပြခြင်း အတိုင်းအတာထက် ပိုကျယ်သွားသောအခါ အခြားအညွှန်းများနှင့်အတူ စာသားကို ဝှက်ရန် ၎င်းကို အမှန်ခြစ်ဖြုတ်ပါ။';
$ec_lang['lpn_tool_labels']='အညွှန်းများ';
$ec_lang['lpn_labels_heading_node']='နေရာ အညွှန်းများ';
$ec_lang['lpn_labels_heading_link']='မျဉ်း အညွှန်းများ';
// "Apply to all" beside each ID prefix (ROADMAP Task 345): an ID prefix normally governs only the assets
// you draw from now on, and this is the way to say "I meant the ones already here". {n} and
// {skipped} are whole numbers; {prefix} is the text the user typed.
$ec_lang['lpn_settings_apply_to_all']='အားလုံးအပေါ် အသုံးချရန်';
$ec_lang['lpn_settings_apply_to_all_tip']='ဆွဲပြီးသား ဤအမျိုးအစား အစိတ်အပိုင်းတိုင်း၏ ID ရှေ့ဆက်ကို ဤစာသားဖြင့် အစားထိုးသည်။ တစ်ခုစီသည် ၎င်း၏ ID အဆုံးရှိ နံပါတ်ကို ထိန်းထားသည်။ နံပါတ်ဖြင့် မဆုံးသော ID ကို မပြောင်းပါ။';
$ec_lang['lpn_confirm_apply_prefix']='{n} ခုသော အစိတ်အပိုင်းများ၏ ID များသည် {prefix} ဖြင့် စစေရန် အမည်ပြောင်းမလား။ တစ်ခုစီသည် ၎င်း၏ ID အဆုံးရှိ နံပါတ်ကို ထိန်းထားသည်။';
$ec_lang['lpn_prefix_applied']='အမည်ပြောင်းထားသော အစိတ်အပိုင်းများ - {n}။ မပြောင်းထားသော အစိတ်အပိုင်းများ - {skipped}။';
$ec_lang['lpn_labels_suffix_gradient_tip']='မြေပုံအညွှန်းများပေါ်ရှိ ဖိမြင့်ဆင့်ဆုံးရှုံးမှု အဆင့်အနားနောက်သို့ ထည့်သော စာသား။ ဤနေရာတွင် ရာခိုင်နှုန်းသင်္ကေတ မထည့်ပါနှင့်။ ယူနစ်သည် ရာခိုင်နှုန်းဖြစ်လျှင် အလိုအလျောက် ထည့်သည်။';
$ec_lang['lpn_labels_separator']='တန်ဖိုးများကြား စာသား';
$ec_lang['lpn_labels_separator_tip']='အညွှန်းတစ်ခုပေါ်ရှိ တန်ဖိုးတစ်ခုနှင့် နောက်တစ်ခုကြား စာသား။ မူလအားဖြင့် ကွက်လပ်တစ်ခု။';
// The Drop column in the Labels box (ROADMAP Task 397; inverted by Task 445). Both tips say "1 is
// dropped first", because that one sentence is what the two columns share; what differs is WHAT the
// number orders, and each tip says which. Kept plain and short: these sit on a small box in a
// crowded row. 'lpn_labels_priority' is the term of art and is used only inside the two tips now --
// the column itself is headed by the word below.
$ec_lang['lpn_labels_priority']='ဖယ်ရှားမည့် အစီအစဉ်';
// Edited by TGH 2026-09-07
// NAMES ALL THREE RULES, because they are not settable and so the tip is the only place a user can
// learn them (Tom, 2026-08-16). His own draft of this sentence said "lowest flow"; a flow is a link
// value and this box is on a node row, so it reads as demand here.
// Edited by TGH 2026-09-07
$ec_lang['lpn_labels_priority_node_tip']='အညွှန်းတစ်ခု မဆံ့သည့်အခါ တန်ဖိုးများကို ချန်လှပ်သည့် အစီအစဉ်။ နံပါတ် 1 ပေးထားသော တန်ဖိုးကို ပထမဆုံး ချန်လှပ်သည်။ တန်ဖိုးတစ်ခုသာ ကျန်ပြီး အညွှန်းနှစ်ခု ထပ်နေသေးလျှင် တစ်ခုကို ဖျောက်သည် - လိုအင်နိမ့်သော၊ ဖိအားက အပိုင်းအခြားအလယ်နှင့် ပိုနီးသော၊ သို့မဟုတ် အမြင့် သို့မဟုတ် ဖိမြင့်ဆင့်က အနီးအနား node များနှင့် ပိုတူသော အညွှန်း။';
// Column headings for the Labels box rows. Short because they sit over boxes 3.5 to 4.5 em wide, and
// the row's own field name is the wide column beside them.
$ec_lang['lpn_labels_col_before']='ရှေ့';
$ec_lang['lpn_labels_col_after']='နောက်';
$ec_lang['lpn_labels_col_decimals']='ဒဿမ';
// ---- R-326..R-334 (2026-09-26): Show order, Use units, the customer Drop column, the new rows ----
// "Show" heads the Show order column beside Drop (Tom, R-329: "I don't like that ID needs to
// display first, but also may need to drop first."). As short as "Drop" and for the same reason:
// it heads a box about three characters wide, and its tip carries the whole meaning.
$ec_lang['lpn_labels_show_tip']='အညွှန်းပေါ်တွင် တန်ဖိုးများ ပေါ်လာသည့် အစီအစဉ်။ နံပါတ် 1 ရသော တန်ဖိုးသည် ပထမဆုံး လာသည် - အထပ်ခွဲအညွှန်း၏ ထိပ်ဆုံးတွင်၊ တစ်ကြောင်းတည်းအညွှန်း၏ အစတွင်။';
// Tom's own words for the control (R-331: "a code or a toggle to 'Use units' for the After string").
// It heads a narrow column and names each row's tick box.
$ec_lang['lpn_labels_use_units']='ယူနစ် သုံးရန်';
$ec_lang['lpn_labels_use_units_tip']='နောက်မှ ဘောက်စ်နှင့် အညွှန်းပေါ်တွင် ယူနစ်ကို ပြရန်နှင့် ယူနစ်များပြောင်းလျှင် အပ်ဒိတ်လုပ်ရန် ရွေးချယ်ပါ။ စိတ်ကြိုက် နောက်မှ စာသား ထည့်ရန် ရွေးချယ်မှု ဖယ်ရှားပါ။';
// EPANET's own name for a link's starting state, beside the Status row, which is the run's answer.
$ec_lang['lpn_labels_init_status']='အစပြု အနေအထား';
// The Symbology index, reworked (Tom, R-333: "Node labels, Node colors, Link labels, Link colors,
// Customer"). The two label entries reuse lpn_labels_heading_node/_link.
$ec_lang['lpn_settings_sym_node_colors']='အမှတ် အရောင်များ';
$ec_lang['lpn_settings_sym_link_colors']='မျဉ်း အရောင်များ';
$ec_lang['lpn_field_id']='ID';
$ec_lang['lpn_backdrop_menu']='နောက်ခံပုံ…';
$ec_lang['lpn_backdrop_add']='ထည့်ရန်';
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
$ec_lang['lpn_backdrop_scale']='ရွေးချယ်၍ အတိုင်းအတာ သတ်မှတ်ရန်';
$ec_lang['lpn_backdrop_scale_entry']='ပုံနေရာသတ်မှတ်ဖိုင် (သို့) မြေပုံပေါ်ရှိ ပစ်ဆယ်တစ်ခု၏ အရွယ်အစားဖြင့် အတိုင်းအတာ သတ်မှတ်ရန်';
// Scale FROM CURRENT, about a picked point (Tom, 2026-08-16). The relative sibling of the two
// absolute scale commands above: it changes the size by a factor and holds one point still, which
// is what the last stage of fitting an aerial photograph actually needs.
$ec_lang['lpn_backdrop_scale_from']='လက်ရှိအရွယ်အစားမှ၊ သင်ရွေးချယ်သော အမှတ်တစ်ခုပတ်လည် အတိုင်းအတာ ပြောင်းရန်';
$ec_lang['lpn_backdrop_scale_from_prompt1']='နောက်ခံပုံပေါ်တွင် နေရာမရွေ့စေလိုသော အမှတ်ကို သတ်မှတ်ပါ။';
$ec_lang['lpn_backdrop_scale_from_prompt2']='၎င်း၏ လက်ရှိအရွယ်အစားမှ အတိုင်းအတာ ပြောင်းပါ။ 1 က အတိုင်းထားမည်၊ 1.1 က 10% ပိုကြီးစေမည်၊ 0.9 က 10% ပိုသေးစေမည်။';
$ec_lang['lpn_backdrop_scale_entry_prompt']='မြေပုံပေါ်ရှိ ပစ်ဆယ်တစ်ခု၏ အရွယ်အစားကို ရိုက်ထည့်ပါ၊ (သို့) ပုံအတွက် ပုံနေရာသတ်မှတ်ဖိုင်၏ အကြောင်းအရာအပြည့်အစုံကို ကူးထည့်ပါ';
$ec_lang['lpn_backdrop_scale_entry_bad']='မြေပုံပေါ်ရှိ ပစ်ဆယ်တစ်ခု၏ အရွယ်အစားအတွက် ဂဏန်းတစ်လုံးကို ထည့်သွင်းပါ၊ သို့မဟုတ် ပုံနေရာသတ်မှတ်ဖိုင်၏ လိုင်းခြောက်ကြောင်းလုံးကို ကူးထည့်ပါ။';
$ec_lang['lpn_backdrop_wld_bad']='ဤပုံနေရာသတ်မှတ်ဖိုင်သည် ပုံကို လှည့်စေခြင်း၊ ပြောင်းပြန်ထင်ဟပ်စေခြင်း (သို့) ဒေါင်လိုက်၊ အလျားလိုက် မတူညီစွာ ဆန့်တန်းစေခြင်းများ ပြုလုပ်ပါသည်။ မြေပုံသည် ပုံတစ်ခုကို ရွှေ့ခြင်းနှင့် လမ်းကြောင်းနှစ်ခုစလုံးတွင် အချိုးတူ အရွယ်အစားပြောင်းခြင်းကိုသာ ပြုလုပ်နိုင်သောကြောင့်၊ ဤဖိုင်ကို အသုံးမပြုခဲ့ပါ။';
$ec_lang['lpn_backdrop_unreadable']='ဤပုံကို သင့်ဘရောက်ဇာက ပြသနိုင်ခြင်း မရှိပါ။ ပုံကို PNG သို့မဟုတ် JPEG အဖြစ် သိမ်းပြီး ထပ်မံထည့်သွင်းပါ။';
$ec_lang['lpn_backdrop_position']='ရွှေ့ရန်';
$ec_lang['lpn_backdrop_remove']='ဖယ်ရှားရန်';
$ec_lang['lpn_backdrop_remove_confirm']='နောက်ခံပုံကို ဖယ်ရှားမလား။';
// **THE WORLD MAP BEHIND A GRID DRAWING** (Task 646). Tom's own sentence is the tip, because the
// point of these rows is that the project's own numbers are untouched, which is the whole of what
// separates this from the placement wizard that converts a project.
// **ONE ROW WITH A SUBMENU, BUILT TO MATCH Background image** (Tom, 2026-09-18: *"Change Map,
// Custom georeference to Map, World map... (to be parallel with Background image). And can it have
// a submenu with Attach (at top), Move, Scale by picking, Scale from the current size..., Detach,
// similar to the Background map submenu."*). The two rows this replaces named the WIZARD and named
// the UNDOING of it, which is a pair of commands rather than a thing; a picture behind the drawing
// and a map behind the drawing are the same kind of thing to a reader, so they read the same way.
$ec_lang['lpn_map_attach_menu']='ကမ္ဘာ့မြေပုံ…';
$ec_lang['lpn_map_attach_tip']='ဤပရောဂျက်ကို အခြားနည်းလမ်းဖြင့် မပြောင်းလဲဘဲ ကမ္ဘာ့မြေပုံကို တွဲထည့်ရန်။';
$ec_lang['lpn_map_attach_add']='တွဲထည့်ရန်';
$ec_lang['lpn_map_attach_readjust']='ပြန်လည် ချိန်ညှိရန်';
$ec_lang['lpn_map_attach_readjust_tip']='မြေပုံ တွဲထည့်ခြင်း လုပ်ငန်းစဉ်၏ အဆင့် ၂ သို့ ပြန်သွားရန်။';
$ec_lang['lpn_map_attach_scale_from']='လက်ရှိအရွယ်အစားမှ အတိုင်းအတာချိန်ညှိရန်…';
$ec_lang['lpn_map_attach_scale_from_prompt']='မြေပုံကို ၎င်း၏ လက်ရှိအရွယ်အစားမှ၊ သင့်ပုံ၏ အလယ်ဗဟိုအနီးတွင် အတိုင်းအတာချိန်ညှိပါ။ 1 က တူအောင်ထားပြီး၊ 1.1 က 10% ပိုကြီးအောင် ပြုလုပ်ပြီး၊ 0.9 က 10% ပိုသေးအောင် ပြုလုပ်သည်။';
$ec_lang['lpn_map_attach_scale_from_bad']='သုညထက်ကြီးသော ဂဏန်းတစ်လုံးတည်းကို ထည့်သွင်းပါ။';
$ec_lang['lpn_map_attach_scale_from_done']='မြေပုံကို အရွယ်အစား ပြန်ချိန်ညှိပြီးပါပြီ၊ သင့်ပုံနှင့် ၎င်းအတွင်းရှိ ကိုဩဒိနိတ်တိုင်းသည် ရှိနေသည့်အတိုင်းပင် ဖြစ်နေသည်။';
$ec_lang['lpn_map_attach_none']='ဤပရောဂျက်တွင် ကမ္ဘာ့မြေပုံ တွဲထည့်ထားခြင်း မရှိသေးပါ။ ဦးစွာ မြေပုံ > ကမ္ဘာ့မြေပုံ > တွဲထည့်ရန် ကို သုံးပါ။';
$ec_lang['lpn_map_attach_remove']='ဖြုတ်ရန်';
$ec_lang['lpn_map_attach_remove_tip']='ကမ္ဘာ့မြေပုံကို ဖြုတ်ပါ။ ကွန်ရက်ကို မထိခိုက်ပါ။';
$ec_lang['lpn_map_attach_done']='ကမ္ဘာ့မြေပုံကို ယခု ပုံဆွဲမှုနောက်ကွယ်တွင် ပြထားပြီး ပရောဂျက်ကို မပြောင်းလဲပါ။ ၎င်းကို ဖယ်ရှားရန် မြေပုံ၊ ကမ္ဘာ့မြေပုံ၊ ဖြုတ်ရန် ကို သုံးပါ။';
// Edited by TGH 2026-10-07
$ec_lang['lpn_map_attach_removed']='ကမ္ဘာ့မြေပုံကို ဖြုတ်ပြီး ကွန်ရက်ကို မထိခိုက်ပါ။';
// **THE CUSTOM GEOREFERENCE WIZARD, IN TOM'S OWN THREE STEPS** (2026-09-18, and
// dev/tom-coordinate-vocabulary-2026-09-16.md). Georeferencing here means attaching the world map,
// never converting a coordinate, so every sentence below says what stays still as well as what
// moves: the drawing does not move, the ground does.
$ec_lang['lpn_mapgeo_intro']='ပုံဆွဲမှုသည် ကမ္ဘာတစ်ခုလုံးမြေပုံပေါ်၌ လတ္တီတွဒ်သုညနှင့် လောင်ဂျီတွဒ်သုညရှိ သမုဒ္ဒရာထဲတွင် ရှိသည်။ ပရောဂျက်တည်နေရာကို ဦးစွာရှာပါ - ပုံဆွဲမှုနောက်ကွယ်ရှိ မြေပုံကို ရွှေ့ပြီး ဇူးမ်လုပ်ပါ၊ နေရာအမည်ကို ရှာပါ၊ သို့မဟုတ် လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ် ထည့်သွင်းပါ။ ပုံဆွဲမှုကိုယ်တိုင် မရွေ့ပါ။';
$ec_lang['lpn_mapgeo_step1']='အဆင့် ၂ ခုအနက် ၁ - ပရောဂျက်တည်နေရာကို ရှာပါ';
$ec_lang['lpn_mapgeo_step2']='အဆင့် ၂ ခုအနက် ၂: ပုံနောက်ကွယ်ရှိ မြေပုံကို ညီအောင် ချိန်ရန်';
$ec_lang['lpn_mapgeo_hint1']='ပုံဆွဲမှုနောက်ကွယ်ရှိ မြေပုံကို ရွှေ့ပြီး ဇူးမ်လုပ်ပါ၊ နေရာတစ်ခုကို ရှာပါ၊ သို့မဟုတ် လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ် ထည့်သွင်းပါ။ ထို့နောက် ခန့်မှန်းချထားရန် ကို ရွေးချယ်ပါ။';
$ec_lang['lpn_mapgeo_readjust_intro']='ပုံဆွဲမှုသည် သင်နောက်ဆုံးချထားသည့်နေရာတွင် ရှိသည်။ အခြားနေရာသို့ ရွှေ့ရန် ပုံဆွဲမှုနောက်ကွယ်ရှိ မြေပုံကို ရွှေ့ပြီး ဇူးမ်လုပ်ပါ၊ နေရာအမည်ကို ရှာပါ၊ သို့မဟုတ် လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ် ထည့်သွင်းပါ။ ပုံဆွဲမှုကိုယ်တိုင် မရွေ့ပါ။';
$ec_lang['lpn_mapgeo_hint2']='မြေပုံကို သင့်ပုံအောက်တွင် ရွှေ့ရန် မည်သည့်နေရာကိုမဆို ဖိဆွဲပါ။ သင့်ပုံနှင့် ၎င်းအတွင်းရှိ ကိုဩဒိနိတ်တိုင်းသည် ရှိနေရာတွင်ပင် ဆက်ရှိနေမည်။ မြေပုံမှန်ကန်လာသောအခါ ဤနေရာတွင် ပထဝီအညွှန်း တပ်ရန် ကို နှိပ်ပါ။';
$ec_lang['lpn_mapgeo_gestures']='ဇူးမ်သည် ပုံဆွဲမှုနှင့် မြေပုံကို အတူရွှေ့ပြီး ၎င်းတို့ မည်မျှကောင်းစွာ ကိုက်ညီသည်ကို ပြသည်။ ဆွဲလျှင် မြေပုံကိုသာ ရွှေ့သည်။';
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
$ec_lang['lpn_mapgeo_dial_turn']='မြေပုံကို လှည့်ရန်';
$ec_lang['lpn_mapgeo_dial_turn_read']='ဒီဂရီ {d}';
$ec_lang['lpn_mapgeo_dial_size']='မြေပုံ အရွယ်အစား';
$ec_lang['lpn_mapgeo_dial_size_read']='{f} ဆ';
$ec_lang['lpn_mapgeo_dial_help']='မြေပုံကို ပိုကြီးစေရန် သို့မဟုတ် ပိုသေးစေရန်နှင့် လှည့်ရန် ဘားနှစ်ခုကို ရွှေ့ပါ၊ သို့မဟုတ် ၎င်းတို့အထက်ရှိ ဘောက်စ်များတွင် ဂဏန်းများ ထည့်သွင်းပါ။ ဘားတစ်ခုစီ၏ အလယ်သည် အဆင့် ၁ မှ ကိုက်ညီမှုကို ထိန်းထားသဖြင့် အရွယ် 1 နှင့် လှည့်ထောင့် 0 သည် ပြောင်းလဲမှု မရှိကြောင်း ဆိုလိုသည်။ မြှားကီးများသည် နှစ်ခုလုံးတွင် အလုပ်လုပ်သည်။';
$ec_lang['lpn_mapgeo_place']='ခန့်မှန်းချထားရန်';
$ec_lang['lpn_mapgeo_finish']='ဤနေရာတွင် ပထဝီအညွှန်း တပ်ရန်';
$ec_lang['lpn_mapgeo_cancelled']='ကမ္ဘာ့မြေပုံကို ယခင်တည်နေရာသို့ ပြန်ထားပြီး ပုံဆွဲမှုကို မရွှေ့ခဲ့ပါ။';
$ec_lang['lpn_mapgeo_locked']='ပရောဂျက် ပြောင်းခြင်း (သို့) သိမ်းဆည်းခြင်း မပြုလုပ်မီ ဤနေရာတွင် ပထဝီအညွှန်း တပ်ရန် ခလုတ်ဖြင့် ပြီးဆုံးအောင်လုပ်ပါ၊ (သို့) ပယ်ဖျက်ရန် ကို နှိပ်ပါ။ ကမ္ဘာ့မြေပုံကို ချထားနေဆဲ ဖြစ်သည်။';
$ec_lang['lpn_backdrop_scale_prompt1']='အတိုင်းအတာတန်း၏ အစွန်းနှစ်ဖက်ကဲ့သို့ အမှတ်နှစ်ခုကို နောက်ခံပုံပေါ်တွင် သတ်မှတ်ပါ။ ထို့နောက် ၎င်းတို့အကြား အမှန်တကယ် အကွာအဝေးကို ထည့်သွင်းပါ။';
$ec_lang['lpn_backdrop_scale_prompt2']='အမှတ်နှစ်ခုအကြား အမှန်တကယ် အကွာအဝေး';
// Tom's own wording, 2026-08-16. "Base point" is the drafting term and it is what the second step
// then has a destination FOR; "any point on the background image" did not say that the two steps are
// one move. The second names the panel it is about to show, so the alert and the panel read as one
// step rather than two.
$ec_lang['lpn_backdrop_position_prompt1']='ရွှေ့ရန်အတွက် အခြေခံအမှတ် (ပုံပေါ်ရှိ) ကို သတ်မှတ်ပါ။';
$ec_lang['lpn_backdrop_position_prompt2']='ဦးတည်ရာအမှတ်အတွက် နည်းလမ်းကို ရွေးပြီး ဆက်လုပ်ရန် ကို နှိပ်ပါ။';
// The standing "you are in the middle of something" bar, shown while a background-image scale or
// move is waiting for a click. It carries the only visible way out of that state.
$ec_lang['lpn_backdrop_busy']='နောက်ခံပုံကို ချိန်ညှိနေသည်။';
$ec_lang['lpn_backdrop_target_label']='ထိုအမှတ်ကို ရွှေ့ရန် -';
$ec_lang['lpn_backdrop_target_node']='နေရာတစ်ခု';
$ec_lang['lpn_backdrop_target_free']='မြေပုံပေါ်ရှိ မည်သည့်အမှတ်မဆို';
$ec_lang['lpn_backdrop_target_coords']='သင်ထည့်သွင်းသော သြဒီနိတ်များ';
$ec_lang['lpn_backdrop_coords_prompt']='ထိုအမှတ် ရွှေ့ရမည့် X,Y ကို ထည့်သွင်းပါ';
$ec_lang['lpn_backdrop_continue']='ဆက်လုပ်ရန်';
// "Settings" rather than Tools -> Options (Windows) or Preferences (Mac): nobody has ever settled
// this one, and of the three, Settings is the word a person is most likely to look for first.
// One key for the toolbar button, the Project menu row and the Settings box's own title (Task 699).
$ec_lang['lpn_tool_settings']='ဆက်တင်များ';
$ec_lang['lpn_settings_show_titles']='စာမျက်နှာ ခေါင်းစဉ်များ ပြရန်';
// Edited by TGH 2026-09-07
// The link that rides on the headings themselves (Tom's 2026-09-08 worklist). It throws the switch AND opens the
// box at the row that holds it, so the way back is learned in the same gesture.
$ec_lang['lpn_hide_titles']='ဤခေါင်းစဉ်များကို ဖျောက်ရန်';
// The Settings row that turns the selection bubble back on. Its sibling checkbox lives in the
// bubble and reads 'Show this'; this one has to name what it is talking about.
$ec_lang['lpn_settings_area_hint']='ရွေးချယ်မှု အကူအညီကို ပြရန်';
$ec_lang['lpn_settings_area_hint_tip']='ဧရိယာတစ်ခု ရွေးချယ်နေစဉ် နောက်အဆင့်ကို ပေးသော အချက်ပြစာကို မြေပုံပေါ်တွင် ပြပါ။';
$ec_lang['lpn_settings_hover_card']='ညွှန်တံရပ်ထားလျှင် ဂုဏ်သတ္တိအားလုံးကို ပြရန်';
$ec_lang['lpn_settings_hover_card_tip']='နေရာ၊ မျဉ်း သို့မဟုတ် ဖောက်သည်တစ်ခုပေါ်တွင် ညွှန်တံကို ရပ်ထားလျှင် ၎င်း၏ ဂုဏ်သတ္တိအားလုံးကို ဆက်တင်များတွင် သတ်မှတ်ထားသည့်အတိုင်း ပုံစံချ၍ မည်သည့်စကေးတွင်မဆို၊ အညွှန်းသည် မြေပုံပေါ်တွင် ဆန့်သည်ဖြစ်စေ မဆန့်သည်ဖြစ်စေ ကြည့်နိုင်သည်။ ၎င်းသည် ပရောဂျက်အတွက် မဟုတ်ဘဲ ဤဘရောက်ဇာအတွက် ဆက်တင်ဖြစ်သည်။';
// Task 805 (Tom, 2026-10-15, R-396: "It would be good to be able to hide the amber override
// indicators from the map. Maybe a Map, Clean map button is a good idea after all"). The rings'
// own switch, in Settings, Map and page, Page; and the Map menu row that hides them with the
// controls over the drawing. Both are browser settings.
$ec_lang['lpn_settings_override_marks']='မြေပုံပေါ်တွင် ကိုယ်ပိုင်တန်ဖိုး အမှတ်အသားများ ပြရန်';
$ec_lang['lpn_settings_override_marks_tip']='ဖွင့်ထားသော အခြေအနေတွင် ကိုယ်ပိုင်တန်ဖိုးရှိသော အစိတ်အပိုင်းပေါ်တွင် အမ်ဘာရောင် စက်ဝိုင်းကိုလည်းကောင်း၊ ကိုယ်ပိုင်တန်ဖိုး ဆက်ခံထားသော အစိတ်အပိုင်းပေါ်တွင် မီးခိုးရောင် မျဉ်းပြတ်စက်ဝိုင်းကိုလည်းကောင်း ပြပါ။ ဇယားများ ဘောင်က နည်းလမ်းနှစ်မျိုးလုံးဖြင့် ကိုယ်ပိုင်တန်ဖိုးများကို အမှတ်အသားပြုသည်။ မြေပုံ၊ မြေပုံ သန့်ရှင်းစေရန် ကို အမှန်ခြစ်ထားစဉ် စက်ဝိုင်းများကို ဖျောက်ထားသည်။ ၎င်းသည် ပရောဂျက်အတွက် မဟုတ်ဘဲ ဤဘရောက်ဇာအတွက် ဆက်တင်ဖြစ်သည်။';
$ec_lang['lpn_clean_map']='မြေပုံ သန့်ရှင်းစေရန်';
$ec_lang['lpn_clean_map_tip']='အမှန်ခြစ်ထားလျှင်: ဇူးမ်ခလုတ်များ၊ လမ်းမြေပုံနှင့် ဂြိုဟ်တုပုံ ခလုတ်၊ မုဒ်စာကြောင်း၊ မက်ဆေ့ချ်များနှင့် မက်ဆေ့ချ်များ ခလုတ်၊ တုံ့ပြန်ချက်ခလုတ်နှင့် ကိုယ်ပိုင်တန်ဖိုး ကွင်းဝိုင်းများကို ဝှက်ထားသည်။ အမှန်ခြစ်ဖြုတ်ထားလျှင်: ၎င်းတို့ကို ပြသည်။ လည်ပတ်မှုတစ်ခုက အဖြေမပေးခဲ့ကြောင်း ပြောသော မက်ဆေ့ချ်တစ်ခုသာ မြေပုံပေါ်တွင် ဆက်ရှိနေသည်။ ဝှက်ထားသော မက်ဆေ့ချ်များကို ဆက်သိမ်းထားပြီး ၎င်းကို အမှန်ခြစ်ဖြုတ်သောအခါ မက်ဆေ့ချ်များက ပြန်ပြသည်။ ဤသည်မှာ စီမံကိန်းအတွက် မဟုတ်ဘဲ ဤဘရောက်ဇာအတွက် ဆက်တင်ဖြစ်သည်။';
$ec_lang['lpn_settings_theme']='အသွင်အပြင်ပုံစံ';
$ec_lang['lpn_settings_theme_tip']='စာမျက်နှာ၏ အသွင်အပြင်ကို ရွေးပါ: ၎င်း၏ အရောင်များနှင့် အချို့သော အသွင်အပြင်များတွင် ပုံသဏ္ဍာန်နှင့် စာလုံးပုံစံ။ ကတ်တစ်ခုစီသည် မရွေးမီ ဤစာမျက်နှာပေါ်တွင် အသွင်အပြင်ကို ပြသည်။ စနစ်က စက်၏ ဆက်တင်များကို လိုက်နာသည်။ ဖန်သားပြင်ပေါ်တွင် မြေပုံသည်လည်း အသွင်အပြင်ကို လိုက်နာသည်။ ပုံနှိပ်ထားသော စာမျက်နှာများ၊ ဖန်သားပြင်ပုံများနှင့် ထုတ်ယူထားသော ဖိုင်များကို အမြဲ အလင်းဖြင့် ရေးဆွဲသည်။ ဤသည်မှာ စီမံကိန်းအတွက် မဟုတ်ဘဲ ဤဘရောက်ဇာအတွက် ဆက်တင်ဖြစ်သည်။';
$ec_lang['lpn_theme_system']='စနစ်';
$ec_lang['lpn_theme_light']='အလင်း';
$ec_lang['lpn_theme_dark']='အမှောင်';
$ec_lang['lpn_settings_id_prefixes']='ID ရှေ့ဆက်များ';
// NEVER "Starting values" (Tom, 2026-08-19: "The problem is that it's misleading"). These are what
// a NEW asset is created with; "starting" reads as the initial condition of a run, which on a
// page that now has a duration and a clock is a different thing entirely -- and a tank really does
// have one. The heading is the bare word because it sits inside the "New assets" section; the
// three push strings below it stopped saying "starting values" in sprint 438's Wave 0, which found
// them still carrying the rejected wording.
$ec_lang['lpn_settings_defaults']='ဖန်တီးစဉ် တန်ဖိုးများ';
$ec_lang['lpn_settings_defaults_note']='ယခုမှစ၍ သင်ဖန်တီးမည့် အစိတ်အပိုင်းများအတွက် အသုံးပြုသည်။ ရှိပြီးသား အစိတ်အပိုင်းများကို မပြောင်းလဲပါ။';
$ec_lang['lpn_settings_push_note']='ယခုအညွှန်းပြထားသော ဂုဏ်သတ္တိများကိုသာ အသုံးချမည်။';
$ec_lang['lpn_settings_push_btn']='ဤ အစိတ်အပိုင်းအသစ် တန်ဖိုးများကို ရှိပြီးသား အစိတ်အပိုင်း အားလုံးအပေါ် အသုံးချရန်';
$ec_lang['lpn_push_confirm']='ဤဂုဏ်သတ္တိများကို ရှိပြီးသား အစိတ်အပိုင်းတိုင်းတွင် အစိတ်အပိုင်းအသစ်များအတွက် ယခုသတ်မှတ်ထားသော တန်ဖိုးများဖြင့် အစားထိုးမလား။ ထည့်သွင်းထားသော တန်ဖိုးများကို အစားထိုးမည်။ ၎င်းကို ပြန်ဖျက်နိုင်သည်။';
$ec_lang['lpn_push_properties']='ဂုဏ်သတ္တိများ -';
$ec_lang['lpn_push_assets']='နေရာများနှင့် ပိုက်လိုင်းများ -';
$ec_lang['lpn_push_none_displayed']='ယခု အစပြုတန်ဖိုး တစ်ခုမျှ အညွှန်းအဖြစ် ပြသနေခြင်း မရှိသောကြောင့်၊ အသုံးချစရာ တစ်ခုမျှ မရှိပါ။ အညွှန်းများ ပြားတွင် သင်လိုချင်သော ဂုဏ်သတ္တိများ၏ အညွှန်းများကို ဖွင့်ပြီး ထပ်ကြိုးစားပါ။';
$ec_lang['lpn_push_nothing']='အသုံးချနေသော ဂုဏ်သတ္တိများထဲမှ မည်သည့်တစ်ခုမျှ ရှိပြီးသား အစိတ်အပိုင်း မည်သည့်တစ်ခုတွင်မျှ မရှိပါ။';
$ec_lang['lpn_push_no_change']='အစိတ်အပိုင်း အားလုံးတွင် ဤတန်ဖိုးများ ရှိပြီးသားဖြစ်၍ မည်သည့်အရာမျှ ပြောင်းလဲမည် မဟုတ်ပါ။';
// ---- Custom properties (ROADMAP Task 636) ----
// A field the user invents, designed one row at a time in Settings > Assets, and then carried by
// every asset kind the row applies to. The key a document stores is ALWAYS namespaced, so a custom
// property can never collide with a built-in field; the visible key is what the reader types and
// the prefix is added for them.
$ec_lang['lpn_settings_custom_props']='စိတ်ကြိုက် ဂုဏ်သတ္တိများ';
// **THE HEADING'S OWN TIP, AND IT IS TOM'S SENTENCE** (2026-09-13, revision 1 of eleven): it says
// what a custom property is FOR and that it behaves like every other property, which is the whole
// of what a reader needs before opening the design table.
$ec_lang['lpn_settings_custom_props_note']='အသုံးပြုသူသတ်မှတ်ထားသော ဂုဏ်သတ္တိများ။ အခြားဂုဏ်သတ္တိအားလုံးကဲ့သို့ ပရောဂျက်နှင့် အခြေအနေများနှင့်အတူ သိမ်းသည်။';
$ec_lang['lpn_cp_design']='ဒီဇိုင်း';
$ec_lang['lpn_cp_design_tip']='စိတ်ကြိုက် ဂုဏ်သတ္တိတစ်ခုလျှင် တစ်တန်းစီရှိပြီး၊ တစ်ခုစီကို ဖွင့်လိုက်လျှင် ဤအရာများကို ပြသသည် - ကီး၊ အညွှန်း၊ သက်ဆိုင်သည်၊ အတည်ပြုနည်း၊ ခွင့်ပြု (သို့) ကန့်သတ်ရန်၊ ထိုရွေးချယ်မှုက အမည်ပေးထားသော အက္ခရာဘောက်စ်၊ အလျား အနိမ့်ဆုံး ကန့်သတ်ချက်၊ အလျား အများဆုံး ကန့်သတ်ချက်၊ အနိမ့်ဆုံး ကန့်သတ်ချက်၊ အမြင့်ဆုံး ကန့်သတ်ချက်။';
$ec_lang['lpn_cp_add']='စိတ်ကြိုက် ဂုဏ်သတ္တိ ထည့်ရန်';
$ec_lang['lpn_cp_add_tip']='ဒီဇိုင်းဇယားသို့ အတန်းတစ်ခု ထည့်ပြီး တည်းဖြတ်ရန် ဖွင့်ပါ။';
$ec_lang['lpn_cp_remove_tip']='ဤစိတ်ကြိုက် ဂုဏ်သတ္တိကို စိတ်ကြိုက် ဂုဏ်သတ္တိများစာရင်းမှ ဖယ်ရှားပါ။ အစိတ်အပိုင်းများပေါ်တွင် ထည့်သွင်းပြီးသား တန်ဖိုးများသည် ပရောဂျက်ထဲတွင် ဆက်ရှိပြီး ကီးတူသော ဂုဏ်သတ္တိကို ထပ်မံသတ်မှတ်လျှင် ပြန်လာသည်။';
$ec_lang['lpn_cp_none']='စိတ်ကြိုက် ဂုဏ်သတ္တိ တစ်ခုမျှ ဒီဇိုင်းရေးဆွဲထားခြင်း မရှိသေးပါ။';
$ec_lang['lpn_cp_unnamed']='အမည်မပေးရသေးပါ';
// **EVERY COLUMN TIP LEADS WITH THE NAME OF ITS COLUMN** (Tom, 2026-09-13, revision 4). The heading
// above it is truncated to keep twenty rows readable at once, so the tip is the only place the
// full name of the column is ever written out.
$ec_lang['lpn_cp_key']='ကီး';
$ec_lang['lpn_cp_key_tip']='ကီး - ဂုဏ်သတ္တိတစ်ခုကို ဤအမည်အောက်တွင် သိမ်းဆည်းသည်။ ကွက်လပ်များ ခွင့်မပြုပါ၊ သင့်ကီးသည် တည်ဆောက်ပါ ဘောက်စ်တစ်ခုနှင့် အဘယ်အခါမျှ မတိုက်မိစေရန် ရှေ့ဆက်တစ်ခုကို သင့်အတွက် ထည့်ပေးထားသည်။';
$ec_lang['lpn_cp_label']='အညွှန်း';
$ec_lang['lpn_cp_label_tip']='အညွှန်း - ဂုဏ်သတ္တိဘောက်စ်၊ ရှာဖွေရန်နှင့် ဇယားကော်လံ၏ ထိပ်တွင် ပေါ်သည်။';
$ec_lang['lpn_cp_applies']='သက်ဆိုင်သည်';
$ec_lang['lpn_cp_applies_tip']='သက်ဆိုင်သည် - ဤဂုဏ်သတ္တိကို အသုံးပြုသော အစိတ်အပိုင်းများအတွက် ID ရှေ့ဆက် စာရင်းကို ကော်မာဖြင့် ပိုင်းခြားရေးရန်၊ ဥပမာ J,L,R။';
$ec_lang['lpn_cp_validate']='အတည်ပြုနည်း';
$ec_lang['lpn_cp_validate_tip']='အတည်ပြုရန် ပုံစံ - မှန်ကန်သော တန်ဖိုးတစ်ခု ရှိရမည့် ဖော်မတ်။ စာလုံးအကြီးအသေး စည်းမျဉ်းများသည် အင်္ဂလိပ်အက္ခရာများတွင်သာ သက်ရောက်သည်။ မည်သည့်တန်ဖိုးကိုမဆို လက်ခံရန် အတည်မပြုပါနှင့် ကို ရွေးပါ။';
$ec_lang['lpn_cp_restrict']='ဤအက္ခရာများကို ကန့်သတ်ရန်';
$ec_lang['lpn_cp_restrict_tip']='ဤစာလုံးများကို ကန့်သတ်ရန် -';
$ec_lang['lpn_cp_allow_tip']='ဤစာလုံးများကိုသာ ခွင့်ပြုရန် -';
$ec_lang['lpn_cp_characters_tip']='"@" သည် မည်သည့်အက္ခရာမဆို၊ "#" သည် မည်သည့်ဂဏန်းမဆို ဆိုလိုသည်။ "-"၊ "." နှင့် "," တို့ကို ခွင့်ပြုလိုပါက သီးခြား စာရင်းပြုစုရမည်။ ကွက်လပ်စာလုံးများသည် အခြားစာလုံးများကြားတွင်သာ ရှိရမည်။';
$ec_lang['lpn_cp_restrict_mode']='ခွင့်ပြု (သို့) ကန့်သတ်ရန်';
$ec_lang['lpn_cp_restrict_mode_tip']='ခွင့်ပြု (သို့) ကန့်သတ်ရန် - ပေးထားသော အက္ခရာများသည် တန်ဖိုးတစ်ခု အသုံးပြုနိုင်သည့် တစ်ခုတည်းသော အက္ခရာများ ဖြစ်စေ၊ (သို့) အသုံးမပြုနိုင်သည့် အက္ခရာများ ဖြစ်စေ ဖြစ်သည်။';
$ec_lang['lpn_cp_restrict_allow']='ဤအက္ခရာများကိုသာ ခွင့်ပြုရန်';
$ec_lang['lpn_cp_minlength']='အလျား အနိမ့်ဆုံး ကန့်သတ်ချက်';
$ec_lang['lpn_cp_minlength_tip']='အရှည် အနိမ့်ဆုံးကန့်သတ်ချက် - ၎င်းထက် တိုသော ထည့်သွင်းချက်ကို အမှတ်အသားပြုသည်။ အလွတ်နှင့် မပြည့်စုံသော ထည့်သွင်းချက်များကို ရှာရန် အသုံးပြုပါ။';
$ec_lang['lpn_cp_length']='အလျား အများဆုံး ကန့်သတ်ချက်';
$ec_lang['lpn_cp_length_tip']='အလျား အများဆုံး ကန့်သတ်ချက် - ၎င်းထက် ရှည်သော ထည့်သွင်းချက်ကို အမှတ်အသားပြုမည်။';
$ec_lang['lpn_cp_low']='အနိမ့်ဆုံး ကန့်သတ်ချက်';
$ec_lang['lpn_cp_low_tip']='အနိမ့်ဆုံး ကန့်သတ်ချက် - ဤသည်မှာ သင်မျှော်လင့်ထားသော အသေးဆုံးတန်ဖိုး ဖြစ်သည်။ ဂဏန်းများကို ဂဏန်းများအဖြစ်နှင့် စာသားများကို အဘိဓာန်အစီအစဉ်ဖြင့် နှိုင်းယှဉ်သည်။';
$ec_lang['lpn_cp_high']='အမြင့်ဆုံး ကန့်သတ်ချက်';
$ec_lang['lpn_cp_high_tip']='အမြင့်ဆုံး ကန့်သတ်ချက် - ဤသည်မှာ သင်မျှော်လင့်ထားသော အကြီးဆုံးတန်ဖိုး ဖြစ်သည်။ ဂဏန်းများကို ဂဏန်းများအဖြစ်နှင့် စာသားများကို အဘိဓာန်အစီအစဉ်ဖြင့် နှိုင်းယှဉ်သည်။';
$ec_lang['lpn_cp_val_none']='အတည်မပြုပါနှင့်';
// **TWO NUMERIC TYPES, TOLD APART BY THE DECIMAL MARK** (Tom, 2026-09-13, revision 11: *"make
// Number into 'Number .', and add also a 'Number ,'"*). The separator is shown rather than named,
// so the option reads the same in every language this suite ships in.
$ec_lang['lpn_cp_val_number']='ဂဏန်း .';
$ec_lang['lpn_cp_val_number_comma']='ဂဏန်း ,';
$ec_lang['lpn_cp_val_integer']='ကိန်းပြည့်';
$ec_lang['lpn_cp_val_upper']='စာလုံးကြီးအားလုံး';
$ec_lang['lpn_cp_val_camel']='camelCase';
$ec_lang['lpn_cp_val_pascal']='PascalCase';
$ec_lang['lpn_cp_val_snake']='snake_case';
$ec_lang['lpn_cp_val_hyphen']='hyphen-case';
// **A VALUE THAT BREAKS ITS OWN DESIGN IS FLAGGED AND KEPT** (Tom, 2026-09-13). Tightening a limit
// is a way of asking a question about the data, so nothing is ever cleared or refused: the value
// stays exactly as it was typed and says what is wrong with it.
$ec_lang['lpn_cp_flag']='{label}: {reason} တန်ဖိုးကို ထည့်သွင်းခဲ့သည့်အတိုင်း အတိအကျ ဆက်ထားသည်။';
$ec_lang['lpn_valwarn_diameter']='ပိုက်လိုင်း သို့မဟုတ် ဗားလ် အချင်းသည် ပုံမှန်အားဖြင့် {min} နှင့် {max} {unit} ကြားတွင် ရှိသည်။ ဂဏန်းနှင့် အချင်းယူနစ်ကို စစ်ဆေးပါ။';
$ec_lang['lpn_valwarn_hw']='Hazen-Williams C သည် ပုံမှန်အားဖြင့် {min} နှင့် {max} ကြားတွင် ရှိသည်။ ထိုအပိုင်းအခြားပြင်ပ ဂဏန်းသည် အခြား ပွတ်တိုက်မှု နည်းလမ်းအတွက် ရည်ရွယ်သော ကြမ်းတမ်းမှု ဖြစ်တတ်သည်။';
$ec_lang['lpn_valwarn_manning']='Manning n သည် ပုံမှန်အားဖြင့် {min} နှင့် {max} ကြားတွင် ရှိသည်။ ထိုအပိုင်းအခြားပြင်ပ ဂဏန်းသည် အခြား ပွတ်တိုက်မှု နည်းလမ်းအတွက် ရည်ရွယ်သော ကြမ်းတမ်းမှု ဖြစ်တတ်သည်။';
$ec_lang['lpn_valwarn_dw']='Darcy-Weisbach ကြမ်းတမ်းမှုသည် ပုံမှန်အားဖြင့် 0 ထက်ကြီးပြီး အများဆုံး {max} {unit} ဖြစ်သည်။ ပိုကြီးသော ဂဏန်းသည် Hazen-Williams C သို့မဟုတ် Manning n ဖြစ်တတ်သည်။';
$ec_lang['lpn_valwarn_positive']='EPANET သည် ဤနေရာတွင် သုညကို သို့မဟုတ် အနှုတ်ဂဏန်းကို လက်မခံပါ။';
$ec_lang['lpn_valwarn_negative']='EPANET သည် ဤနေရာတွင် အနှုတ်ဂဏန်းကို လက်မခံပါ။';
$ec_lang['lpn_valwarn_tank_levels']='EPANET သည် ဤရေတိုက်ကို လက်မခံပါ။ အနိမ့်ဆုံးရေအနက်သည် ရေအနက်ထက် မကြီးရ၊ ရေအနက်သည် အမြင့်ဆုံးရေအနက်ထက် မကြီးရပါ။';
$ec_lang['lpn_cp_bad_number']='ဤတန်ဖိုးသည် ဤဂုဏ်သတ္တိအတွက် လိုအပ်သည့်အတိုင်း ဂဏန်းတစ်ခု မဟုတ်ပါ။';
$ec_lang['lpn_cp_bad_integer']='ဤတန်ဖိုးသည် ဤဂုဏ်သတ္တိအတွက် လိုအပ်သည့်အတိုင်း ကိန်းပြည့်တစ်ခု မဟုတ်ပါ။';
$ec_lang['lpn_cp_bad_case']='ဤတန်ဖိုးသည် ဤဂုဏ်သတ္တိအတွက် လိုအပ်သည့်အတိုင်း စာလုံးကြီးအားလုံး မဟုတ်ပါ။';
$ec_lang['lpn_cp_bad_chars']='ဤတန်ဖိုးသည် ဤဂုဏ်သတ္တိက ခွင့်မပြုသော အက္ခရာတစ်ခုကို သုံးထားသည်။';
$ec_lang['lpn_cp_bad_space']='ကွက်လပ်ကို အခြားအက္ခရာများကြားတွင်သာ ခွင့်ပြုသည်။';
$ec_lang['lpn_cp_bad_minlength']='ဤတန်ဖိုးသည် ဤဂုဏ်သတ္တိ ခွင့်ပြုသည်ထက် တိုသည်။';
$ec_lang['lpn_cp_bad_length']='ဤတန်ဖိုးသည် ဤဂုဏ်သတ္တိ ခွင့်ပြုသည်ထက် ရှည်သည်။';
$ec_lang['lpn_cp_bad_low']='ဤတန်ဖိုးသည် ဤဂုဏ်သတ္တိ၏ အနိမ့်ဆုံး ကန့်သတ်ချက်ထက် နိမ့်နေသည်။';
$ec_lang['lpn_cp_bad_high']='ဤတန်ဖိုးသည် ဤဂုဏ်သတ္တိ၏ အမြင့်ဆုံး ကန့်သတ်ချက်ထက် မြင့်နေသည်။';
$ec_lang['lpn_cp_key_needed']='ဤစိတ်ကြိုက် ဂုဏ်သတ္တိကို ကွက်လပ်မပါသော ကီးတစ်ခု ပေးပါ။';
$ec_lang['lpn_cp_key_taken']='အခြားစိတ်ကြိုက် ဂုဏ်သတ္တိတစ်ခုက ထိုကီးကို အသုံးပြုပြီးသားဖြစ်သည်။';
// ---- Scenarios (ROADMAP Task 184) ----
// A project holds one drawing and a list of scenarios. Base is the drawing itself; every other
// scenario is nothing but a set of values of its own, laid over Base.
// "Own values", not "overrides": the readout sits in an 11px status strip beside the units, and the
// question it answers is how much of this scenario is its own rather than inherited.
$ec_lang['lpn_scenario_label']='အခြေအနေ';
$ec_lang['lpn_scenario_base']='အခြေခံ';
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
$ec_lang['lpn_scenario_overrides']='ကိုယ်ပိုင်တန်ဖိုး အရေအတွက်';
// ROADMAP Task 512. The amber ring was designed, correct, and silent: two independent users read it
// as a stuck highlight they could not turn off. These two strings are the ring's own explanation and
// the readout's, so neither requires clicking the element to find out what is going on.
// {name} is the active scenario's display name -- the ring is a fact about WHICH SCENARIO is
// showing, not a state of the element, and naming the scenario is what makes that recoverable.
$ec_lang['lpn_scenario_mark_tip']='အမ်ဘာရောင်စက်ဝိုင်းသည် ဤအစိတ်အပိုင်းတွင် အခြေအနေ {name} ၌ ကိုယ်ပိုင်တန်ဖိုး ရှိကြောင်း ဆိုလိုသည်။';
$ec_lang['lpn_scenario_mark_inh_tip']='မီးခိုးရောင် မျဉ်းပြတ်စက်ဝိုင်းသည် အခြေအနေ {name} က ဤအစိတ်အပိုင်းအတွက် ကိုယ်ပိုင်တန်ဖိုးတစ်ခုကို ၎င်း၏ မိဘ အခြေအနေ သို့မဟုတ် အစားထိုးရွေးချယ်မှုမှ ဆက်ခံထားကြောင်း ဆိုလိုသည်။';
$ec_lang['lpn_scenario_overrides_tip']='ကိုယ်ပိုင်တန်ဖိုးတစ်ခုစီကို မြေပုံပေါ်တွင် အမ်ဘာရောင် စက်ဝိုင်းဖြင့် အမှတ်အသားပြုသည်။ ၎င်းတို့မပါဘဲ ပုံဆွဲမှုကို ကြည့်ရန် {base} သို့မဟုတ် အခြားမိဘအခြေအနေသို့ ပြောင်းပါ။';
$ec_lang['lpn_scenario_menu']='အခြေအနေများ';
$ec_lang['lpn_scenario_tip']='ပုံတွင် ပြသနေပြီး၊ ဤစာမျက်နှာက ယခုဖြေရှင်းနေသော တန်ဖိုးအစုအဝေး။ အခြေအနေများ ပြောင်းရန်၊ (သို့) တစ်ခု ထပ်ထည့်ရန်၊ အမည်ပြောင်းရန်၊ ဖျက်ရန် နှိပ်ပါ။';
$ec_lang['lpn_scenario_new']='အခြေအနေအသစ်…';
$ec_lang['lpn_scenario_new_name']='အခြေအနေ {n}';
$ec_lang['lpn_scenario_prompt_name']='ဤအခြေအနေအတွက် အမည်';
$ec_lang['lpn_scenario_rename']='အခြေအနေ အမည်ပြောင်းရန်…';
$ec_lang['lpn_scenario_delete']='အခြေအနေ ဖျက်ရန်';
$ec_lang['lpn_scenario_delete_ask']='အခြေအနေ {name} ကို ဖျက်မလား။ ပုံဆွဲမှုကိုယ်တိုင်ကို မပြောင်းပါ။';
$ec_lang['lpn_scenario_delete_goes']='၎င်း၏ ကိုယ်ပိုင်တန်ဖိုးများ ({n}) ကိုလည်း အတူတကွ ဖျက်ပါမည်။';
$ec_lang['lpn_scenario_delete_stays']='၎င်းသုံးသော ဤအစားထိုးရွေးချယ်မှုများသည် ပရောဂျက်တွင် ဆက်ရှိသည်- {list}။';
$ec_lang['lpn_scenario_delete_has_children']='အခြေအနေ {name} တွင် ကလေးများရှိသောကြောင့် ဖျက်၍ မရပါ- {list}။ ၎င်းတို့ကို ဦးစွာဖျက်ပါ သို့မဟုတ် အခြားမိဘထံသို့ ရွှေ့ပါ။';
// Edited by TGH 2026-09-07
// "Base scenario", not bare "Base" -- an ENGLISH fix, so this needs no _syn either. This is the one
// place the polysemy genuinely bites: here the word sits beside a NUMBER, in a field popup with no
// scenario dropdown nearby to frame it, which is exactly the reading that invites "base amount".
// The dropdown keeps the short name (lpn_scenario_base); only the exposed use is disambiguated.
// Same label-versus-sentence distinction that decided the eigenvalue fixes in sprint 316.
$ec_lang['lpn_scenario_deactivated']='{id} ကို {scenario} တွင် ကွန်ရက်မှ ဖယ်ထားသည်။ ၎င်းသည် ပုံဆွဲမှုတွင်နှင့် အခြားအခြေအနေများတွင် ဆက်ရှိသည်။';
$ec_lang['lpn_scenario_delete_in_base']='ပုံဆွဲမှုမှ ဖယ်ရှားရန် {base} အခြေအနေတွင် ဖျက်ပါ။';
$ec_lang['lpn_scenario_only_deleted']='{id} ကို ဖျက်ပြီးပါပြီ။ ၎င်းသည် {scenario} တွင်သာ ပါဝင်ခဲ့သည်။';
$ec_lang['lpn_scenario_delete_blocked']='{id} ကို မဖျက်ခဲ့ပါ၊ အကြောင်းမှာ ပိုက်လိုင်း {link} သည် ၎င်းတွင် အဆုံးသတ်ပြီး ထိုပိုက်လိုင်းသည် {scenario} ပြင်ပတွင်လည်း ရှိသောကြောင့် ဖြစ်သည်။ နှစ်ခုစလုံးကို ဖျက်ရန် {base} အခြေအနေတွင် ဖျက်ပါ။';
// Edited by TGH 2026-09-07
$ec_lang['lpn_scenario_basic']='အခြေခံ မုဒ်';
$ec_lang['lpn_scenario_basic_tip']='အမှန်ခြစ်ထားလျှင်: အစားထိုးရွေးချယ်မှုများကို ဝှက်ပြီး အလိုအလျောက်ဖြစ်သည်၊ အခြေအနေတိုင်းသည် ၎င်း၏ ကိုယ်ပိုင်တန်ဖိုးများကို ကိုယ်ပိုင်အဖြစ် ပြသည်၊ အခြေအနေသစ်အားလုံးသည် အခြေခံ အခြေအနေ၏ ကလေးများ ဖြစ်သည်၊ အခြေအနေ စီမံခန့်ခွဲမှုက အခြေအနေများ၏ စာရင်းကို ပြပြီး အခြေအနေများ ဇယားကို မပြပါ။ အမှန်ခြစ်ဖြုတ်ထားလျှင်: အခြေအနေ စီမံခန့်ခွဲမှုက ၎င်း၏ သစ်ပင်ကို ပြပြီး အခြေအနေများ ဇယားကို ပြကာ အစားထိုးရွေးချယ်မှုများကို အခြေအနေများကြား မျှဝေနိုင်သည်။ စီမံကိန်းတစ်ခုတွင် အခြေခံ မုဒ်က မပြနိုင်သော အခြေအနေနှင့် အစားထိုးရွေးချယ်မှု ဆက်နွယ်မှုများ ရှိလျှင် အခြေခံ မုဒ်ကို ပိတ်ထားသည်။';
$ec_lang['lpn_scenario_basic_misfit']='ဤပရောဂျက်တွင် အခြေအနေများ အခြေခံ မုဒ်နှင့် မကိုက်ညီသော အခြေအနေများနှင့် အစားထိုးရွေးချယ်မှုများ၏ ဆက်နွှယ်မှုများ ရှိသောကြောင့် အခြေခံ မုဒ်ကို ပိတ်ထားသည်။';
$ec_lang['lpn_scenario_basic_misfit_base']='အခြေခံ အခြေအနေသည် အခြေခံ မဟုတ်သော အစားထိုးရွေးချယ်မှုတစ်ခုကို သုံးသည်။';
$ec_lang['lpn_scenario_copy']='အခြေအနေ ကူးယူရန်';
$ec_lang['lpn_scenario_copy_tip']='ဖွင့်ထားသော အခြေအနေနှင့် ၎င်း၏ ကိုယ်ပိုင်တန်ဖိုးများကို ကူးယူပြီး မိတ္တူကို ဖွင့်သည်။';
$ec_lang['lpn_scenario_copy_off']='အခြေအနေ ကူးယူရန် သည် အခြေခံ မုဒ်တွင် အလုပ်လုပ်သည်။ အခြေခံ မုဒ်ကို ပိတ်ထားလျှင် အခြေအနေတစ်ခု ထည့်ပြီး ၎င်း၏ အစားထိုးရွေးချယ်မှုများကို အခြေအနေများ ဇယားတွင် ရွေးချယ်ပါ။';
$ec_lang['lpn_sm_title']='အခြေအနေ စီမံခန့်ခွဲမှု';
$ec_lang['lpn_sm_menu']='အခြေအနေ စီမံခန့်ခွဲမှု…';
$ec_lang['lpn_pane_tab_scenarios']='အခြေအနေများ';
$ec_lang['lpn_sm_col_parent']='မိဘ';
$ec_lang['lpn_sm_add_child']='ကလေး ထည့်ရန်';
$ec_lang['lpn_sm_add_base']='အခြေခံ ထည့်ရန်';
$ec_lang['lpn_sm_add_base_tip']='အခြား အခြေခံ အခြေအနေတစ်ခု ထပ်ထည့်ပါ။ ၎င်းသည် အခြေခံ ၏ မိတ္တူအဖြစ် ကိုယ်ပိုင်အစားထိုးရွေးချယ်မှုများဖြင့် စပြီး နောက်ပိုင်း အခြေခံ ကို တည်းဖြတ်သည့်အရာများက ၎င်းကို မပြောင်းပါ။';
$ec_lang['lpn_sm_add_base_alt_tip']='အခြား အခြေခံ အစားထိုးရွေးချယ်မှုတစ်ခု ထပ်ထည့်ပါ။ ၎င်းသည် ဤအမျိုးအစားရှိ အခြေခံ ၏ တန်ဖိုးများ၏ မိတ္တူအဖြစ် စပြီး နောက်ပိုင်း အခြေခံ ကို တည်းဖြတ်သည့်အရာများက ၎င်းကို မပြောင်းပါ။';
$ec_lang['lpn_sm_delete']='ရွေးထားသော အရာကို ဖျက်ပါ။ သုံးနေဆဲ အရာကို မဖျက်ပါ။';
$ec_lang['lpn_sm_base_kept']='သစ်ပင်တစ်ခု၏ အခြေခံ ကို မဖျက်ပါ။ အခြေခံ ထည့်ရန် ဖြင့် ထည့်သော အခြား အခြေခံ ကို မည်သည့်အရာကမျှ မသုံးသောအခါ ဖျက်သည်။';
$ec_lang['lpn_sm_rename']='အမည်ပြောင်းရန်';
$ec_lang['lpn_sm_rename_alts_ask']='အမည်တူ အစားထိုးရွေးချယ်မှုများကို အမည်ပြောင်းမလား။';
$ec_lang['lpn_sm_make_current']='လက်ရှိအဖြစ် သတ်မှတ်ရန်';
// Tips on greyed Scenario manager commands, saying why they are greyed (Perry, 2026-10-11).
$ec_lang['lpn_sm_current_already']='ဤအခြေအနေသည် လက်ရှိအခြေအနေ ဖြစ်ပြီးသားဖြစ်သည်။';
$ec_lang['lpn_sm_none_selected']='သစ်ပင်ထဲမှ အရာတစ်ခုကို ဦးစွာ ရွေးပါ။';
$ec_lang['lpn_sm_base_named']='သစ်ပင်တစ်ခု၏ အခြေခံ ကို အမည်မပြောင်းပါ။';
$ec_lang['lpn_sm_merge_up']='အထက်သို့ ပေါင်းစည်းရန်';
$ec_lang['lpn_sm_merge_up_tip']='ရွေးထားသော အစားထိုးရွေးချယ်မှု၏ ကိုယ်ပိုင်တန်ဖိုးများကို သစ်ပင်တွင် ၎င်းအထက်ရှိ အစားထိုးရွေးချယ်မှုတစ်ခုထဲသို့ ရွှေ့ပါ။ ထို့နောက် ရွေးထားသော အစားထိုးရွေးချယ်မှုသည် ထိုတန်ဖိုးများကို ဆက်ခံသည်။';
$ec_lang['lpn_sm_merge_up_root']='အခြေခံ အစားထိုးရွေးချယ်မှုတစ်ခုအထက်တွင် ပေါင်းစည်းရန် မည်သည့်အရာမျှ မရှိပါ။';
$ec_lang['lpn_sm_merge_none']='အစားထိုးရွေးချယ်မှု {name} တွင် ပေါင်းစည်းရန် ကိုယ်ပိုင်တန်ဖိုး မရှိပါ။';
$ec_lang['lpn_sm_merge_pick']='{name} ၏ ကိုယ်ပိုင်တန်ဖိုးများကို မည်သည့်အစားထိုးရွေးချယ်မှုထဲသို့ ပေါင်းစည်းမလဲ။ ၎င်း၏ မိဘကို ဦးစွာ စာရင်းပြထားသည်။';
$ec_lang['lpn_sm_merge_ask']='{name} ၏ ကိုယ်ပိုင်တန်ဖိုးများ ({n}) ကို {target} ထဲသို့ အထက်သို့ ရွှေ့မလား။ ထို့နောက် ၎င်းသည် ထိုတန်ဖိုးများကို ကိုယ်ပိုင်သတ်မှတ်မည့်အစား ဆက်ခံမည်။ ၎င်းကို ပြန်ဖျက်နိုင်သည်။';
$ec_lang['lpn_sm_merge_skipped']='{between} ကလည်း ဤတန်ဖိုးများကို ကိုယ်ပိုင်သတ်မှတ်ထားသည်။ ၎င်းကို ကျော်ပြီး မပြောင်းပါ၊ ထို့ကြောင့် {name} သည် ၎င်းတို့ကို {target} မှမဟုတ်ဘဲ {between} မှ ဖတ်မည်-';
$ec_lang['lpn_sm_merge_line']='{asset}: {property}';
$ec_lang['lpn_sm_copy_up']='အထက်သို့ ကူးယူရန်';
$ec_lang['lpn_sm_copy_up_tip']='ရွေးထားသော အစားထိုးရွေးချယ်မှု၏ ကိုယ်ပိုင်တန်ဖိုးများကို သစ်ပင်တွင် ၎င်းအထက်ရှိ အစားထိုးရွေးချယ်မှုတစ်ခုထဲသို့ ကူးယူပါ။ ရွေးထားသော အစားထိုးရွေးချယ်မှုသည် ၎င်း၏ ကိုယ်ပိုင်တန်ဖိုးများကို ဆက်ထားသည်။';
$ec_lang['lpn_sm_copy_up_root']='အခြေခံ အစားထိုးရွေးချယ်မှုတစ်ခုအထက်တွင် ကူးယူရန် မည်သည့်အရာမျှ မရှိပါ။';
$ec_lang['lpn_sm_copy_none']='အစားထိုးရွေးချယ်မှု {name} တွင် ကူးယူရန် ကိုယ်ပိုင်တန်ဖိုး မရှိပါ။';
$ec_lang['lpn_sm_copy_pick']='{name} ၏ ကိုယ်ပိုင်တန်ဖိုးများကို မည်သည့်အစားထိုးရွေးချယ်မှုထဲသို့ ကူးယူမလဲ။ ၎င်း၏ မိဘကို ဦးစွာ စာရင်းပြထားသည်။';
$ec_lang['lpn_sm_copy_ask']='{name} ၏ ကိုယ်ပိုင်တန်ဖိုးများ ({n}) ကို {target} ထဲသို့ အထက်သို့ ကူးယူမလား။ {name} သည် ၎င်းတို့ကို ၎င်း၏ ကိုယ်ပိုင်တန်ဖိုးများအဖြစ် ဆက်ထားသည်။ ၎င်းကို ပြန်ဖျက်နိုင်သည်။';
$ec_lang['lpn_sm_copy_skipped']='{between} ကလည်း ဤတန်ဖိုးများကို ကိုယ်ပိုင်သတ်မှတ်ထားသည်။ ၎င်းကို ကျော်ပြီး မပြောင်းပါ၊ ထို့ကြောင့် ၎င်းတို့အတွက် ၎င်း၏ ကိုယ်ပိုင်တန်ဖိုးများကို ဆက်ထားသည်-';
$ec_lang['lpn_sm_list_overrides']='ကိုယ်ပိုင်တန်ဖိုး စီမံခန့်ခွဲမှု…';
$ec_lang['lpn_sm_list_overrides_tip']='အခြေအနေ၏ ကိုယ်ပိုင်တန်ဖိုးများကို အမျိုးအစားအလိုက် စာရင်းပြပါ၊ တစ်ခုစီနှင့်အတူ ၎င်းအစားထိုးသော ဆက်ခံတန်ဖိုး ပါပြီး တစ်ခုခုကို ဖယ်ရှားနိုင်သည်။';
$ec_lang['lpn_sm_list_overrides_none']='ဤအခြေအနေတွင် ကိုယ်ပိုင်တန်ဖိုး မရှိပါ။';
$ec_lang['lpn_ovl_title']='ကိုယ်ပိုင်တန်ဖိုး စီမံခန့်ခွဲမှု - {name}';
$ec_lang['lpn_ovl_note']='ဤအရာများသည် ဤအခြေအနေက ၎င်းသုံးသော အစားထိုးရွေးချယ်မှုများတွင် ကိုယ်တိုင်သတ်မှတ်ထားသော တန်ဖိုးများဖြစ်ပြီး တစ်ခုစီနှင့်အတူ ၎င်းအစားထိုးသော တန်ဖိုး ပါသည်။ ဆက်ခံထားသော တန်ဖိုးများကို စာရင်းမပြသလို ရေတွက်လည်း မရေတွက်ပါ။ ဆက်ခံတန်ဖိုးကို ပြန်ယူရန် ကိုယ်ပိုင်တန်ဖိုးကို ဖယ်ရှားပါ၊ ပြန်ဖျက်ရန် က ၎င်းကို ပြန်ပြောင်းပေးသည်။ မြေပုံပေါ်ရှိ အစိတ်အပိုင်းသို့ သွားရန် ID တစ်ခုကို ရွေးပါ။';
$ec_lang['lpn_ovl_clear_selected']='ရွေးထားသော ကိုယ်ပိုင်တန်ဖိုးများ ဖယ်ရှားရန်';
$ec_lang['lpn_ovl_clear_all']='ကိုယ်ပိုင်တန်ဖိုးအားလုံး ဖယ်ရှားရန်';
$ec_lang['lpn_ovl_clear_all_ask']='{name} ၏ ကိုယ်ပိုင်တန်ဖိုးအားလုံး ({n}) ကို ဖယ်ရှားမလား။ တန်ဖိုးတစ်ခုစီသည် ဆက်ခံတန်ဖိုးသို့ ပြန်ရောက်သည်။ ပြန်ဖျက်ရန် က ၎င်းကို ပြန်ပြောင်းပေးသည်။';
$ec_lang['lpn_ovl_pick_tip']='ကိုယ်ပိုင်တန်ဖိုးများ ဖယ်ရှားရန် (ရွေးထားသည်) ခလုတ်အတွက် ဤကိုယ်ပိုင်တန်ဖိုးကို ရွေးပါ။';
$ec_lang['lpn_ovl_bubble_off']='မြေပုံပေါ်တွင် မရှိပါ';
$ec_lang['lpn_ovl_bubble_moved']='{quantity}၊ ရွှေ့ထားသည် သို့မဟုတ် အရွယ်အစားပြောင်းထားသည်';
$ec_lang['lpn_ovl_group']='{category}: {alternative}';
$ec_lang['lpn_ovl_col_override']='ကိုယ်ပိုင်တန်ဖိုး';
$ec_lang['lpn_ovl_col_inherited']='ဆက်ခံတန်ဖိုး';
$ec_lang['lpn_ovl_col_inherited_tip']='ကိုယ်ပိုင်တန်ဖိုးမပါလျှင် ဤအခြေအနေ ဖတ်မည့်တန်ဖိုး- အစားထိုးရွေးချယ်မှု၏ မိဘ၏ တန်ဖိုး သို့မဟုတ် အခြေခံ တန်ဖိုး။';
$ec_lang['lpn_ovl_same']='(တူ)';
$ec_lang['lpn_ovl_same_tip']='ဆက်ခံတန်ဖိုးနှင့် ညီသည်။ ၎င်းသည် ကိုယ်ပိုင်တန်ဖိုးဖြစ်သေးပြီး ရေတွက်သည်။';
$ec_lang['lpn_sm_help']='အခြေအနေများနှင့် အစားထိုးရွေးချယ်မှုများ မည်သို့ အလုပ်လုပ်ပုံ:\n\nအခြေခံ မုဒ်တွင် အစားထိုးရွေးချယ်မှုများကို ဝှက်ပြီး အလိုအလျောက်ဖြစ်ကာ အခြေအနေသစ်အားလုံးသည် အခြေခံ အခြေအနေ၏ ကလေးများ ဖြစ်သည်။\n\nအခြေခံ မုဒ်ကို ပိတ်ထားလျှင် ရှုပ်ထွေးသော အမွေခံ သစ်ပင်ကို သုံးနိုင်ပြီး အစားထိုးရွေးချယ်မှုများကို အခြေအနေများကြား မျှဝေနိုင်သည်။ သို့သော် အစားထိုးရွေးချယ်မှု ဆက်နွယ်မှုသစ် လိုအပ်သည့်အခါ တည်းဖြတ်မှုများ၏ ပုံမှန် အပြုအမူ (သုံးစွဲသူက ကြိုတင် စီမံခန့်ခွဲမှု မရှိလျှင်) မှာ လက်ရှိ အခြေအနေကဲ့သို့ အမည်ပေးထားသော အစားထိုးရွေးချယ်မှုတစ်ခု ဖန်တီးခြင်းဖြစ်ပြီး အခြေအနေတိုင်းကို ၎င်း၏ ကိုယ်ပိုင် အစားထိုးရွေးချယ်မှုအစုံ ပေးသည်။\n\nဂုဏ်သတ္တိများနှင့် ဆက်တင်များသည် အခြေအနေများနှင့် အစားထိုးရွေးချယ်မှုများ ဇယား၏ ကော်လံများအဖြစ်လည်းကောင်း၊ အခြေအနေ စီမံခန့်ခွဲမှုရှိ စီမံခန့်ခွဲမှု ရွေးချယ်စရာများအဖြစ်လည်းကောင်း ပေါ်လာသော အစားထိုးရွေးချယ်မှု အမျိုးအစားများတွင် ပါဝင်သည်။\n\nကိုယ်ပိုင်တန်ဖိုးများကို အခြေအနေများတွင် ဖန်တီးသော်လည်း ၎င်းတို့သည် အခြေအနေနှင့် ဆက်စပ်သော သက်ဆိုင်ရာ အစားထိုးရွေးချယ်မှုများနှင့် တကယ် သက်ဆိုင်သည်၊ ထို့ကြောင့် အခြေအနေသည် ၎င်း၏ အစားထိုးရွေးချယ်မှုများသို့ ပြတင်းပေါက်ကဲ့သို့ ဖြစ်သည်။ အစားထိုးရွေးချယ်မှုများနှင့် အခြေအနေများ၏ ဆက်နွယ်မှုများကို အခြေအနေ စီမံခန့်ခွဲမှု၏ ဒုတိယ ပင်န်တွင် သို့မဟုတ် အောက်ခြေ ပင်န်ရှိ အခြေအနေများ ဇယားတွင် စီမံခန့်ခွဲသည်။ အခြေအနေသစ်တစ်ခု ဖန်တီးခြင်းက အစားထိုးရွေးချယ်မှု မဖန်တီးပါ၊ အစားထိုးရွေးချယ်မှုသစ် လိုအပ်သော ကိုယ်ပိုင်တန်ဖိုးများ ဖန်တီးသည်အထိ အခြေအနေသစ်သည် ၎င်း၏ မိဘ၏ အစားထိုးရွေးချယ်မှုများကို သုံးသည်။ အခြေအနေတစ်ခုတွင် ကိုယ်ပိုင်တန်ဖိုးများ ဖန်တီးသောအခါ ၎င်းတို့ကို အခြေအနေအတွက် သက်ဆိုင်ရာ အစားထိုးရွေးချယ်မှုတွင် သိမ်းဆည်းသည်၊ အခြေအနေတွင် ထိုအစားထိုးရွေးချယ်မှု မရှိလျှင် အခြေအနေ၏ အမည်ကို သုံး၍ အစားထိုးရွေးချယ်မှုသစ်တစ်ခု ဖန်တီးသည်။\n\nဥပမာ: သင်သည် "Figure: Node and link IDs" အခြေအနေကို ဖန်တီးပြီး စာသားတစ်ခုကို "Node and Link IDs." ဟု ပြောင်းတည်းဖြတ်သည်။ အခြေအနေကို ဖန်တီးသောအခါ အစားထိုးရွေးချယ်မှု မဖန်တီးပါ။ သို့သော် စာသားကို သိမ်းဆည်းသည့် အချိန်တွင် စာသား တန်ဖိုး၏ ကိုယ်ပိုင်တန်ဖိုးပါ "Figure: Node and link IDs" ဟု ခေါ်သော စာသား အစားထိုးရွေးချယ်မှု ဖန်တီးသည်။ အခြေခံ မုဒ်တွင် ၎င်းကို အခြေအနေကိုယ်တိုင်တွင် ကိုယ်ပိုင်တန်ဖိုးတစ်ခုအဖြစ်သာ တွေ့ရသည်။\n\nဂုဏ်သတ္တိများ ကူးရန်သည် ကိုယ်ပိုင်တန်ဖိုးများကိုသာ ကူးသည်။ အခြေခံမှလွဲ၍ မည်သည့်အခြေအနေတွင်မဆို အစိတ်အပိုင်းက ထိုအခြေအနေတွင် ရှိသော ကိုယ်ပိုင်တန်ဖိုးများကိုသာ ကူးသည်။\n\nအခြေအနေများကို စီမံခန့်ခွဲပုံ:\n\n- သစ်ပင်ကို ပြရန် ထိပ်ရှိ စာရင်းတွင် အခြေအနေများ သို့မဟုတ် အစားထိုးရွေးချယ်မှု အမျိုးအစားတစ်ခုကို ရွေးပါ။\n\n- ရွေးထားသောပစ္စည်း၏ ကလေးကို ကလေးထည့်ရန်ဖြင့် ဖန်တီးပါ။ အခြေခံ ထည့်ရန်က လက်ရှိအတိုင်း အခြေခံ၏ မိတ္တူအဖြစ် စတင်သော အခြား အခြေခံတစ်ခု ထည့်သည်၊ နောက်ပိုင်း အခြေခံကို တည်းဖြတ်ခြင်းက ၎င်းကို မပြောင်းပါ။ ကလေးသစ်ကို ၎င်း၏ မိဘအမည်ဖြင့် အမည်ပေးထားသည်၊ အမည်ပြောင်းရန် အမည်တစ်ခု ရိုက်ပါ။ ကော်ပီက ရွေးထားသော အစားထိုးရွေးချယ်မှုကို ကူးသည်။ အထက်သို့ ပေါင်းစည်းရန်က ရွေးထားသော အစားထိုးရွေးချယ်မှု၏ ကိုယ်ပိုင်တန်ဖိုးများကို အမည်ဖြင့်ရွေးထားသော အထက်ရှိ အစားထိုးရွေးချယ်မှုတစ်ခုထဲသို့ ရွှေ့ပြီး ရွေးထားသော အစားထိုးရွေးချယ်မှုက ၎င်းတို့ကို အမွေရသည်၊ ၎င်းက ကျော်သွားသည့် အစားထိုးရွေးချယ်မှုတစ်ခုခုက ကိုယ်ပိုင်ပြုထားသော တန်ဖိုးတစ်ခုခုကို ပထမဆုံး အမည်ပေးပြီး ၎င်းကို မပြောင်းပါ။ အခြေအနေတစ်ခုကို ကော်ပီကူးရန် အခြေခံ မုဒ်တွင် အခြေအနေများ မီနူးရှိ အခြေအနေ ကော်ပီကူးရန်ကို သုံးပါ။ ၎င်းက အခြေအနေ၏ ကိုယ်ပိုင်တန်ဖိုးများကို ၎င်းတို့ကိုင်ထားသော အစားထိုးရွေးချယ်မှုများနှင့်အတူ ကူးသည်။ အခြေခံ ထည့်ရန်နှင့် အခြေအနေ ကော်ပီကူးရန်တို့သည် အစားထိုးရွေးချယ်မှုများ ဖန်တီးကြသည်: အခြေခံ ထည့်ရန်က တန်ဖိုးများ ကိုင်ထားသော အမျိုးအစားတိုင်းတွင် အခြေခံသစ်အတွက် အခြေခံ အစားထိုးရွေးချယ်မှုတစ်ခု ဖန်တီးပြီး အခြေအနေ ကော်ပီကူးရန်က အခြေအနေ၏ ကိုယ်ပိုင်တန်ဖိုးများကို ကိုင်ထားသော အစားထိုးရွေးချယ်မှုတိုင်းအတွက် ကော်ပီကဲ့သို့ အမည်ပေးထားသော အစားထိုးရွေးချယ်မှုသစ်တစ်ခု ဖန်တီးသည်။\n\n- ပစ္စည်းတစ်ခုကို အခြားတစ်ခုပေါ်သို့ ဆွဲခြင်းဖြင့် ၎င်းကို ထိုပစ္စည်း၏ ကလေး ဖြစ်စေပါ။ မိဘသစ်သို့ ရွှေ့ထားသော အခြေအနေသည် ၎င်းက ကိုယ်ပိုင်မပြုထားသည့် အရာအားလုံးကို ထိုမိဘထံမှ အမွေရသည်၊ ကိုယ်ပိုင်ပြုထားသည့်အရာမှာ မပြောင်းပါ။ ပစ္စည်းနှစ်ခုကြားသို့ ဆွဲခြင်းဖြင့် ၎င်းတို့ကို ပြန်စီပါ။\n\n- ပစ္စည်းတစ်ခုကို နှိပ်၍ ရွေးပါ။ ရွေးထားသောပစ္စည်းကို အမည်ပြောင်းရန် F2 နှိပ်ပါ သို့မဟုတ် အမည်ပြောင်းရန်ကို ရွေးပါ။ အခြေအနေတစ်ခုကို အမည်ပြောင်းလျှင် ၎င်း၏အမည်ကို ယူထားသော အစားထိုးရွေးချယ်မှုများကိုပါ အမည်ပြောင်းမလားဟု မေးသည်၊ အခြေခံ မုဒ်တွင် မမေးဘဲ ၎င်းနှင့်အတူ အမည်ပြောင်းသည်။ အခြေအနေတစ်ခုကို နှစ်ချက်နှိပ်ပါ သို့မဟုတ် Enter နှိပ်၍ လက်ရှိ ဖြစ်စေပါ။ ပစ္စည်းဘေးရှိ မြှားကို နှိပ်ပါ သို့မဟုတ် Left သို့မဟုတ် Right နှိပ်၍ ကျုံ့ပါ သို့မဟုတ် ချဲ့ပါ။ ခလုတ်များနှင့် တူညီသော အမိန့်များအတွက် ပစ္စည်းကို ညာဘက်ကလစ်နှိပ်ပါ။\n\n- ရွေးထားသောပစ္စည်းကို ဖျက်ရန် Delete နှိပ်ပါ သို့မဟုတ် အနုတ်ခလုတ်ကို နှိပ်ပါ။ အသုံးပြုနေသော ပစ္စည်းကို မဖျက်ပါ၊ မက်ဆေ့ချ်က ၎င်းကို အသုံးပြုသည့်အရာကို အမည်ပေးသည်။ အခြေခံ မုဒ်ပိတ်ထားစဉ် အခြေအနေတစ်ခုကို ဖျက်လျှင် ၎င်းသုံးသော အစားထိုးရွေးချယ်မှုများကို ထားရှိသည်။ အခြေခံ မုဒ်ဖွင့်ထားစဉ် အခြေအနေတစ်ခုကို ဖျက်လျှင် အခြားအခြေအနေက မသုံးသော ၎င်း၏ အစားထိုးရွေးချယ်မှုတိုင်းကိုပါ ဖျက်သည်။\n\n- အခြေအနေတစ်ခုကို အခြားအစားထိုးရွေးချယ်မှုတစ်ခု (အခြေခံအပါအဝင်) သုံးစေရန် အခြေအနေ စီမံခန့်ခွဲမှု၏ ဒုတိယ ပင်န် သို့မဟုတ် အခြေအနေများ ဇယားရှိ အခြေအနေ၏ တန်းတွင် ၎င်းကို ရွေးပါ။ မျှဝေထားသော အစားထိုးရွေးချယ်မှုတွင် ပြုလုပ်သော ကိုယ်ပိုင်တန်ဖိုးသည် ၎င်းကိုသုံးသော အခြေအနေတိုင်းကို ပြောင်းလဲစေသည်။';
$ec_lang['lpn_sm_delete_alt_ask']='အစားထိုးရွေးချယ်မှု {name} ကို ဖျက်မလား။';
$ec_lang['lpn_sm_in_use']='{item}\nကို {list}\nက သုံးနေစဉ် ဖျက်၍ မရပါ';
$ec_lang['lpn_sm_alt_delete_has_children']='အစားထိုးရွေးချယ်မှု {name} တွင် ကလေးများရှိသောကြောင့် ဖျက်၍ မရပါ- {list}။ ၎င်းတို့ကို ဦးစွာဖျက်ပါ သို့မဟုတ် အခြားမိဘထံသို့ ရွှေ့ပါ။';
$ec_lang['lpn_sm_item_scenario']='အခြေအနေ {name}';
$ec_lang['lpn_sm_item_alternative']='အစားထိုးရွေးချယ်မှု {name}';
$ec_lang['lpn_sm_name_taken']='အမည် {name} ကို ဤသစ်ပင်တွင် သုံးပြီးဖြစ်သည်။';
$ec_lang['lpn_sm_cycle']='{name} ကို ၎င်း၏ ကိုယ်ပိုင်ကလေးတစ်ခုအောက်သို့ ရွှေ့၍ မရပါ။';
$ec_lang['lpn_sm_used_by']='သုံးသော အခြေအနေများ- {n}';
$ec_lang['lpn_sm_used_by_tip']='သုံးသူများ- {list}';
$ec_lang['lpn_sm_used_by_none']='မည်သည့်အခြေအနေကမျှ မသုံးပါ';
$ec_lang['lpn_sm_tree_all']='အားလုံး';
$ec_lang['lpn_sm_tree_unused']='မသုံးသည်အားလုံး';
$ec_lang['lpn_sm_unused_none']='မရှိ';
$ec_lang['lpn_sm_all_row_tip']='၎င်း၏ အမျိုးအစားသစ်ပင်တွင် ဖွင့်ရန် နှစ်ချက်နှိပ်ပါ။';
$ec_lang['lpn_sm_compare_tip']='အခြေအနေ နှိုင်းယှဉ်ချက်တွင် ထည့်သွင်းရန်';
$ec_lang['lpn_sm_inherited']='ဆက်ခံထားသည်';
$ec_lang['lpn_sm_shared_note']='မျှဝေထားသူများ- {list}';
$ec_lang['lpn_scncmp_none_checked']='နှိုင်းယှဉ်ရန် အမှန်ခြစ်ထားသော အခြေအနေ မရှိပါ။ အခြေအနေ စီမံခန့်ခွဲမှုတွင် အခြေအနေများကို အမှန်ခြစ်ပါ။';
$ec_lang['lpn_time_scn_overrides']='အခြေအနေ၏ ကိုယ်ပိုင်တန်ဖိုးများ -';
$ec_lang['lpn_settings_table_major']='ခေါင်းစဉ်ကြီး';
$ec_lang['lpn_settings_table_minor']='ခေါင်းစဉ်ခွဲ';
$ec_lang['lpn_settings_table_category']='အမျိုးအစား';
// The Settings table's third heading level, between Minor heading and Setting: the label field, coloured
// field, asset or custom property a group of settings belongs to (Tom, 2026-10-07: "We could call it
// 'Owner'.").
$ec_lang['lpn_settings_table_owner']='ပိုင်ရှင်';
$ec_lang['lpn_settings_table_setting']='ဆက်တင်';
$ec_lang['lpn_settings_table_yes']='ဟုတ်ကဲ့';
$ec_lang['lpn_settings_table_no']='မဟုတ်ပါ';
$ec_lang['lpn_settings_row_of']='{setting}၊ {member}';
$ec_lang['lpn_settings_row_labels_field']='{labels} - {field}';
$ec_lang['lpn_settings_row_labels_part']='{labels} - {field}၊ {part}';
$ec_lang['lpn_settings_row_labels_customer']='ဖောက်သည် အညွှန်းများ';
$ec_lang['lpn_settings_row_label_before']='ရှေ့ စာသား';
$ec_lang['lpn_settings_row_label_after']='နောက် စာသား';
// A label field's settings, named in the Setting column with the field itself in the Owner column
// (Tom, 2026-10-07: "Symbology.Node labels.ID.Is Active", "Show order", "Drop order"). Whether the
// value appears on the label at all; where it sits on the label (1 first); which value is given up
// first when labels crowd (1 first).
$ec_lang['lpn_settings_row_label_on']='အသက်ဝင်သည်';
$ec_lang['lpn_settings_row_label_show']='ပြသမည့် အစီအစဉ်';
$ec_lang['lpn_settings_row_label_drop']='ချန်လှပ်မည့် အစီအစဉ်';
// The Setting column of an ID prefix row; the asset it applies to is in the Owner column.
$ec_lang['lpn_settings_row_id_prefix']='ID ရှေ့ဆက်';
$ec_lang['lpn_settings_row_symbol_cap_multiple']='အကြီးဆုံး သင်္ကေတ၊ ပုံမှန်ပိုက်အလျား၏ အဆအဖြစ်';
$ec_lang['lpn_settings_row_symbol_cap_percentile']='ပုံမှန်ပိုက်အလျား၊ ပိုက်အလျားအားလုံး၏ ရာခိုင်နှုန်းအဆင့်အဖြစ်';
$ec_lang['lpn_settings_row_contour_labels']='တန်ဖိုးတူမျဉ်း အညွှန်းများ';
$ec_lang['lpn_settings_row_check_freq']='အနေအထား စစ်ဆေးမှု ကြိမ်နှုန်း';
$ec_lang['lpn_settings_row_max_check']='အများဆုံး အနေအထား စစ်ဆေးမှုများ';
$ec_lang['lpn_settings_row_status_report']='အနေအထား အစီရင်ခံစာ';
$ec_lang['lpn_settings_row_pda_src']='ဖိုင်တွင် ဖော်ပြထားသော ဖိအားအခြေပြု ရွေးချယ်စရာများ';
$ec_lang['lpn_settings_row_quality_option']='ဖိုင်က ဖော်ပြထားသည့်အတိုင်း ရေအရည်အသွေး ရွေးချယ်စရာ';
$ec_lang['lpn_settings_row_tolerance']='တိကျမှု (ပရောဂျက်အဟောင်းများ)';
$ec_lang['lpn_settings_row_emitter_exponent_old']='ထုတ်လွှတ်ပေါက် ထပ်ညွှန်း (ပရောဂျက်အဟောင်းများ)';
$ec_lang['lpn_settings_row_elev_source_old']='အမြင့်ရင်းမြစ် (ပရောဂျက်အဟောင်းများ)';
$ec_lang['lpn_settings_row_basemap']='နောက်ခံမြေပုံ';
$ec_lang['lpn_settings_row_basemap_last']='ပြန်သွားမည့် နောက်ခံမြေပုံ';
$ec_lang['lpn_settings_row_customer_max_width']='ဤမြေပုံအကျယ် သို့မဟုတ် ထို့ထက်ကျဉ်းသောအခါ ဖောက်သည် အညွှန်းများ ပြရန်';
$ec_lang['lpn_settings_row_quality_step']='ရေအရည်အသွေး အချိန်အဆင့်';
$ec_lang['lpn_settings_row_view']='မြေပုံမြင်ကွင်း (ဗဟိုနှင့် စကေး)';
$ec_lang['lpn_settings_row_bubbles']='မြေပုံပေါ်ရှိ အချိန်စီးရီး ဂရပ်များ';
$ec_lang['lpn_settings_row_contour_fill']='တန်ဖိုးတူမျဉ်း အရောင်ဖြည့်မှု';
$ec_lang['lpn_settings_row_contour_opacity']='တန်ဖိုးတူမျဉ်း အရောင်ဖြည့် မှုန်မှိုင်းမှု';
$ec_lang['lpn_settings_row_contour_interval']='တန်ဖိုးတူမျဉ်း အကွာအဝေး';
$ec_lang['lpn_settings_row_contour_buffer']='တန်ဖိုးတူမျဉ်း ပတ်ဝန်းကျင်အကွာ';
$ec_lang['lpn_settings_row_contour_terrain']='Mapbox DEM မှ နေရာများကြား မြေပြင်ကို တန်ဖိုးတူမျဉ်းဆွဲရန်';
$ec_lang['lpn_settings_row_new_asset']='အစိတ်အပိုင်းအသစ်များ - {setting}';
$ec_lang['lpn_settings_row_default']='{value} (မူလ)';
$ec_lang['lpn_settings_row_view_value']='ဗဟို {x}၊ {y}၊ စကေး {s}';
$ec_lang['lpn_settings_held_in']='{scenario} တွင် ကိုယ်ပိုင်တန်ဖိုး။';
$ec_lang['lpn_settings_view_center']='မြေပုံဗဟို';
$ec_lang['lpn_settings_view_scale']='မြေပုံစကေး';
$ec_lang['lpn_settings_view_scale_tip']='မြေပုံ၏ ဗဟိုရှိ စကေးကို 1:N အဖြစ် ဖော်ပြသည်။ ထိုစကေးသို့ ဇူးမ်လုပ်ရန် 1:2000 သို့မဟုတ် 2000 ဟု ရိုက်ပါ။';
$ec_lang['lpn_settings_view_top_left']='ဘယ်အပေါ်ထောင့်';
$ec_lang['lpn_settings_view_bottom_right']='ညာအောက်ထောင့်';
$ec_lang['lpn_settings_view_save']='ဤမြင်ကွင်းကို ဤအခြေအနေတွင် သိမ်းရန်';
$ec_lang['lpn_settings_view_save_tip']='ဤမြေပုံဗဟိုနှင့် စကေးကို ဖွင့်ထားသော အခြေအနေတွင် သိမ်းထားသဖြင့် ထိုအခြေအနေကို ဖွင့်လျှင် မြေပုံသည် ဤနေရာသို့ ရွှေ့သွားသည်။ နောက်ပိုင်း မြေပုံကို ရွှေ့သော်လည်း ဤခလုတ်ကို ထပ်မနှိပ်မချင်း ဘာမှ မပြောင်းပါ။ {base} မြင်ကွင်းကို ပြန်လိုက်ရန် ကိုယ်ပိုင်တန်ဖိုးကို ဖယ်ရှားပါ။';
$ec_lang['lpn_settings_row_basemap_osm']='လမ်းမြေပုံ';
$ec_lang['lpn_settings_row_basemap_satellite']='ဂြိုဟ်တုပုံများ';
$ec_lang['lpn_settings_row_basemap_topo']='မြေအနေအထား မြေပုံ';
$ec_lang['lpn_settings_units_one_project']='ယူနစ်များသည် အခြေအနေတိုင်းတွင် တူညီသည်။';
$ec_lang['lpn_settings_restore_base_only']='ပုံမှန်သို့ ပြန်ယူရန် အခြေခံ သို့ ပြောင်းပါ။';
$ec_lang['lpn_alt_cat_physical']='ရုပ်ပိုင်းဆိုင်ရာ';
$ec_lang['lpn_alt_cat_demand']='လိုအင်';
$ec_lang['lpn_alt_cat_topology']='အစိတ်အပိုင်း ဖွင့်ပိတ်မှု';
$ec_lang['lpn_alt_cat_topology_tip']='အစိတ်အပိုင်း အသက်ဝင်မှု';
$ec_lang['lpn_alt_cat_initial']='စတင်ချိန် ဆက်တင်များ';
$ec_lang['lpn_alt_cat_constituent']='ပါဝင်ပစ္စည်း';
$ec_lang['lpn_alt_cat_fireflow']='မီးငြိမ်းသတ်ရေးစီးနှုန်း';
$ec_lang['lpn_alt_cat_energy']='စွမ်းအင် ကုန်ကျစရိတ်';
$ec_lang['lpn_alt_cat_text']='စာသား';
$ec_lang['lpn_alt_cat_presentation']='တင်ပြမှု';
// Edited by TGH 2026-09-07
// Task 721: the scenarios every new project starts with. Keep the leading number: the list sorts
// by name, and the numbers hold Tom's order in every language.
$ec_lang['lpn_scenario_preset_flow_static']='1. ရေစီးနှုန်း စမ်းသပ်မှု - တည်ငြိမ်';
$ec_lang['lpn_scenario_preset_flow_static_tip']='ရေစီးနှုန်း 0 ဖြင့် ဒီဇိုင်းကွန်ရက်တစ်ခုအတွက် ရေစီးနှုန်း စမ်းသပ်မှု ချိန်ညှိခြင်း။ ဤအခြေအနေတွင် ဆက်စပ်နေရာအားလုံးရှိ လိုအင်ကို 0 အဖြစ် သတ်မှတ်ပါ။';
$ec_lang['lpn_scenario_preset_flow_mid']='2. ရေစီးနှုန်း စမ်းသပ်မှု - အလယ်';
$ec_lang['lpn_scenario_preset_flow_mid_tip']='ပထမဆုံး အစီရင်ခံသော ရေစီးနှုန်းဖြင့် ဒီဇိုင်းကွန်ရက်တစ်ခုအတွက် ရေစီးနှုန်း စမ်းသပ်မှု ချိန်ညှိခြင်း။ ဤအခြေအနေတွင် ရေစီးနေသော ဆက်စပ်နေရာရှိ လိုအင်ကို တိုင်းတာထားသော ပထမဆုံး ရေစီးနှုန်းအဖြစ်၊ အခြားဆက်စပ်နေရာအားလုံးရှိ လိုအင်ကို 0 အဖြစ် သတ်မှတ်ပါ။';
$ec_lang['lpn_scenario_preset_flow_max']='3. ရေစီးနှုန်း စမ်းသပ်မှု - အမြင့်ဆုံး';
$ec_lang['lpn_scenario_preset_flow_max_tip']='အစီရင်ခံထားသော အမြင့်ဆုံးရေစီးနှုန်းဖြင့် ဒီဇိုင်းကွန်ရက်တစ်ခုအတွက် ရေစီးနှုန်း စမ်းသပ်မှု ချိန်ညှိခြင်း။ ဤအခြေအနေတွင် ရေစီးနေသော ဆက်စပ်နေရာရှိ လိုအင်ကို တိုင်းတာထားသော အမြင့်ဆုံးရေစီးနှုန်းအဖြစ်၊ အခြားဆက်စပ်နေရာအားလုံးရှိ လိုအင်ကို 0 အဖြစ် သတ်မှတ်ပါ။';
$ec_lang['lpn_scenario_preset_average_day']='4. ပျမ်းမျှနေ့';
$ec_lang['lpn_scenario_preset_average_day_tip']='လိုအင် မြှောက်ကိန်း 1 - လိုအင်တိုင်းကို ထည့်သွင်းထားသည့်အတိုင်း ယူသည်၊ ၎င်းကို ပျမ်းမျှနေ့ လိုအင်ဟု မှတ်ယူသည်။';
$ec_lang['lpn_scenario_preset_max_day']='5. အမြင့်ဆုံးနေ့';
$ec_lang['lpn_scenario_preset_mult_tip']='လိုအင် မြှောက်ကိန်း {mult} ဆသည် ပျမ်းမျှနေ့၏ ယာယီတန်ဖိုးဖြစ်သည်။ စနစ်အများစုသည် {lo} နှင့် {hi} ကြားတွင် ရှိသည် (National Research Council, 2006)။ မော်ဒယ်လုပ်နေသော စနစ်အတွက် တန်ဖိုးကို ဆက်တင်များ၊ တွက်ချက်မှု၊ ဟိုက်ဒရောလစ်၊ လိုအင် မြှောက်ကိန်း တွင် သတ်မှတ်ပါ။';
$ec_lang['lpn_scenario_preset_peak_hour']='6. အထွတ်အထိပ်နာရီ';
$ec_lang['lpn_delete_drops_overrides']='ဤအစိတ်အပိုင်းကို ဖျက်လျှင် ၎င်း၏ အခြေအနေအလိုက် ကိုယ်ပိုင်တန်ဖိုးများ ({n}) ကိုလည်း ဖျက်မည်။ ဆက်လုပ်မလား။';
$ec_lang['lpn_push_base_only']='ဤလုပ်ဆောင်ချက်သည် ပုံကိုယ်တိုင်ကို ပြောင်းလဲသောကြောင့်၊ {base} တွင်သာ ပြုလုပ်နိုင်သည်။ {base} သို့ ပြောင်းပြီး ထပ်ကြိုးစားပါ။';
$ec_lang['lpn_field_active']='အသက်ဝင်သလား။';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_active_tip']='အစိတ်အပိုင်းကို ပုံပေါ်တွင် ထားပြီး ကွန်ရက်မှ ထုတ်ထားရန် ဤဘောက်စ်ကို ရှင်းလင်းပါ - ၎င်းကို မီးခိုးရောင်ဖြင့် ဆွဲပြီး ဖြေရှင်းစက်က လျစ်လျူရှုသည်။ အခြေအနေတစ်ခုတွင် ပိုက်လိုင်းတစ်ခုကို လှုပ်ရှားမှုရှိ သို့မဟုတ် မရှိအောင် ပြုလုပ်ရန် ဤနည်းကို သုံးသည်။';
// ---- Task 412: a Base-wide property SAYS it is Base-wide ----
// Shown only inside a scenario, on the rows that have no "Only in this scenario" box, so the two
// states are read the same way. Before this, a Base-wide row was announced by an ABSENCE, and an
// absence cannot be told from an oversight (Tom, 2026-08-17: "How do they know, other than trial
// and error, that position applies to all?"). Static text, never a permanently-unticked box.
// Carries the sentence Task 338 owes: the drawing belongs to the network, not to the scenario.
// A scenario is a set of water values; two scenarios of one network must look the same, or you
// cannot compare them.
$ec_lang['lpn_settings_emitter_exponent']='ဖျန်းစက် ထပ်ကိန်း';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_emitter_exponent_tip']='ဖျန်းစက်များနှင့် ယိုစိမ့်မှုအတွက် EPANET emitter ညီမျှခြင်းရှိ ထပ်ကိန်း - ရေစီးနှုန်း = ကိန်း x ဖိအားကို ဤထပ်ကိန်းအထိ တင်ထားသည်။ emitter ကိန်းပါသော node များတွင်သာ ရလဒ်ကို သက်ရောက်သည်။';
// The Settings panel's Computation section (Tom, 2026-08-10). "Computation", not "Solver": what the
// two rows under it decide is the arithmetic the user gets, and "solver" names the internals.
$ec_lang['lpn_elev_dem_sample']='DEM ဖတ်ရန်';
$ec_lang['lpn_elev_dem_sample_tip']='ဤ node ရှိ DEM ၏ အမြင့်ကို ဖတ်ပြီး အောက်တွင် ပြပါ။ အမြင့်ဘောက်စ်ရှိ မည်သည့်အရာမျှ မပြောင်းလဲပါ။ DEM ၏ အလျားလိုက် ရီဇော်လူးရှင်းသည် ကမ္ဘာ့နေရာအများစုတွင် 30 မီတာခန့်ဖြစ်ပြီး ပိုကောင်းသော ဒေတာရှိသည့်နေရာတွင် ပိုသေးသည်။';
$ec_lang['lpn_elev_dem_use']='DEM သုံးရန်';
$ec_lang['lpn_elev_dem_use_tip']='ဤ node ရှိ DEM ၏ အမြင့်ကို ရှိပြီးသားတန်ဖိုးအစား အထက်ရှိ အမြင့်ဘောက်စ်ထဲသို့ ထည့်ပါ။ DEM ကို မဖတ်ရသေးလျှင် ဦးစွာ ဖတ်သည်။ ပြန်ဖျက်ရန် တစ်ကြိမ်ဖြင့် ၎င်းကို ပြန်ထားနိုင်သည်။';
$ec_lang['lpn_elev_dem_none']='DEM တွင် ဤအမှတ်အတွက် ရေအမြင့် မရှိပါ။';
$ec_lang['lpn_elev_dem_said']='Mapbox DEM အမြင့်: {v} {u}။';
$ec_lang['lpn_settings_elev_source']='ရေအမြင့် ရင်းမြစ်';
$ec_lang['lpn_settings_elev_source_tip']='2026 ခုနှစ်တွင် Mapbox DEM ၏ တိကျမှု၊ အလျားလိုက်နှင့် ဒေါင်လိုက် အစီအစဉ်ဖြင့် - အမေရိကန်တွင် 1–10 မီတာနှင့် 1 မီတာအောက်၊ ဥရောပနှင့် ဂျပန်တွင် 2–10 မီတာနှင့် 1–3 မီတာ၊ ကမ္ဘာတစ်ဝှမ်းတွင် 30 မီတာနှင့် 10–16 မီတာ၊ ဝင်ရိုးစွန်းတွင် 90 မီတာနှင့် 16 မီတာကျော်။';
$ec_lang['lpn_settings_elev_source_typed']='ရိုက်ထည့်သော တန်ဖိုး';
$ec_lang['lpn_settings_elev_source_dem']='Mapbox DEM (မြေပြင်ဒေတာ)';
$ec_lang['lpn_settings_accuracy']='တိကျမှု';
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
$ec_lang['lpn_settings_default_is']='ပုံမှန်တန်ဖိုးမှာ {n} ဖြစ်သည်။';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_accuracy_tip']='ဖြေရှင်းစက် မရပ်မီ ရောက်ရမည့် converge ကန့်သတ်ချက်၊ ထပ်ခါထပ်ခါတွက်ချက်မှုတစ်ခုမှ နောက်တစ်ခုသို့ ရေစီးနှုန်း၏ စုစုပေါင်းပြောင်းလဲမှုကို link များရှိ စုစုပေါင်းရေစီးနှုန်းဖြင့် စားထားသည်ကို တိုင်းတာသည်။ ဂဏန်းငယ်လေ ပိုတိကျပြီး ပိုကြာသည်။';
$ec_lang['lpn_settings_specific_gravity']='အထူးဆွဲငင်အား';
// **THE PASHTO COLLISION THIS ANSWERS IS REAL AND IS INSIDE PASHTO** (sprint 584-wave1). ps renders
// this key with the word غلظت, which carries BOTH viscosity/thickness AND concentration -- so it
// collided with the word the same sprint used for lpn_result_concentration, on the same screen.
// Tom approved a synonym on 2026-09-06. **HIS FIRST WORDING WAS 'Relative rate of diffusion' and it
// is NOT what shipped**: that is diffusivity, and this key is viscosity. He was given a friction
// entry that quoted a translator's mistaken description of the key without anyone checking it
// against this file -- so the note below says what the number IS and what it is NOT, because two
// separate readers have now reached for a transport coefficient on a fluid property.
$ec_lang['lpn_settings_trials']='အများဆုံး ထပ်ခါထပ်ခါ တွက်ချက်မှု အကြိမ်ရေ';
$ec_lang['lpn_settings_trials_tip']='converge မဖြစ်သော ကွန်ရက်တွင် ဖြေရှင်းစက် မရပ်မီ ထပ်ခါထပ်ခါတွက်ချက်မှု အများဆုံးအရေအတွက်။';
// **THE REST OF EPANET'S HYDRAULIC OPTIONS GET A ROW EACH** (Tom, 2026-08-29: *"every setting from
// EPANET must be added and implemented unless research says otherwise"*). Written in OUR words and
// not EPANET's -- there is no "Unbalanced" or "DampLimit" on the page, because a name only a person
// who already reads .inp files can parse teaches nobody anything.
//
// **EACH TIP SAYS WHICH SOLVER READS THE BOX, AND THAT IS THE LOAD-BEARING SENTENCE.** These five
// act inside EPANET's iteration and the built-in solver has no equivalent term, so a user who does
// not know which engine is answering cannot tell a control that did nothing from a setting that had
// no effect. Saying it in the tip is cheaper than a second Settings section, and honest.
$ec_lang['lpn_settings_unbalanced']='အဖြေ မတွေ့ပါက';
$ec_lang['lpn_settings_unbalanced_tip']='ထပ်ခါထပ်ခါတွက်ချက်မှုများ ကုန်သွားပြီး converge မဖြစ်သေးသော ကွန်ရက်အတွက် လုပ်ဆောင်ချက်။ ထပ်ခါထပ်ခါတွက်ချက်မှုများ ထပ်ခွင့်ပြုလျှင် converge ဖြစ်လေ့ရှိသည်။ ရပ်လျှင် နောက်ဆုံးထပ်ခါတွက်ချက်မှုကို ရှိသည့်အတိုင်း အစီရင်ခံပြီး ၎င်းသည် ဖြေရှင်းချက် မဟုတ်ပါ။';
$ec_lang['lpn_settings_unbalanced_continue']='ထပ်ခါထပ်ခါ တွက်ချက်မှု ထပ်ခွင့်ပြုရန်';
$ec_lang['lpn_settings_unbalanced_stop']='ရပ်တန့်ပြီး နောက်ဆုံး ထပ်ခါထပ်ခါ တွက်ချက်မှုကို အစီရင်ခံရန်';
$ec_lang['lpn_settings_unbalanced_trials']='အစီရင်ခံမီ ထပ်ခါထပ်ခါ တွက်ချက်မှု ထပ်အကြိမ်ရေ';
$ec_lang['lpn_settings_unbalanced_trials_tip']='အထက်ပါ အများဆုံးကို အသုံးပြုပြီးနောက် နောက်ဆုံးထပ်ခါတွက်ချက်မှုကို မအစီရင်ခံမီ ခွင့်ပြုထားသော ထပ်ခါထပ်ခါတွက်ချက်မှုအရေအတွက်။';
$ec_lang['lpn_settings_head_error']='ဖိမြင့်ဆင့် အမှား ကန့်သတ်ချက်';
$ec_lang['lpn_settings_head_error_tip']='ဖြေရှင်းစက် ရပ်တန့်မီ ဖြတ်သန်းရမည့် နောက်ထပ် စစ်ဆေးမှုတစ်ခု - ပိုက်လိုင်းတစ်ခုတည်းတွင် ကျန်ရှိနေသော အကြီးဆုံး ဖိမြင့်ဆင့် အမှား။ သုညဆိုလျှင် ဤစစ်ဆေးမှုကို အသုံးမပြုပါ။ EPANET ဖြေရှင်းစက်ကသာ ဤဘောက်စ်ကို ဖတ်ယူသည်။';
$ec_lang['lpn_settings_flow_change']='ရေစီးနှုန်း ပြောင်းလဲမှု ကန့်သတ်ချက်';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_flow_change_tip']='ဖြေရှင်းစက် ရပ်တန့်မီ ဖြတ်သန်းရမည့် နောက်ထပ် စစ်ဆေးမှုတစ်ခု - ပိုက်လိုင်းတစ်ခုတည်း၏ ရေစီးနှုန်းတွင် ထပ်ခါထပ်ခါ တွက်ချက်မှု တစ်ခုနှင့်တစ်ခုကြား အများဆုံး ပြောင်းလဲမှု။ သုညဆိုလျှင် ဤစစ်ဆေးမှုကို အသုံးမပြုပါ။ EPANET ဖြေရှင်းစက်ကသာ ဤဘောက်စ်ကို ဖတ်ယူသည်။';
$ec_lang['lpn_settings_damp_limit']='ဖိနှိပ်မှု (damping) စတင်သည့်နေရာ';
$ec_lang['lpn_settings_damp_limit_tip']='ဖြေရှင်းစက်သည် ငယ်ငယ်သော အဆင့်များ စတင်ယူမည့် တိကျမှု အဆင့်၊ ၎င်းသည် တုန်ခါနေသော ကွန်ရက်တစ်ခု အဖြေ တွေ့စေရန် ကူညီနိုင်သည်။ သုညဆိုလျှင် ဖြေရှင်းစက်သည် ဘယ်သောအခါမျှ ဖိနှိပ်မှု (damp) မပြုလုပ်ပါ။ EPANET ဖြေရှင်းစက်ကသာ ဤဘောက်စ်ကို ဖတ်ယူသည်။';
$ec_lang['lpn_settings_option_unset']='မဖော်ပြထားပါ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_demand_multiplier_tip']='ကွန်ရက်ရှိ လိုအင်တိုင်းကို တစ်ပြိုင်နက် အသုံးပြုသော ကိန်းတစ်ခုတည်း။ အခြေအနေတစ်ခုစီတွင် သီးခြားတန်ဖိုး ရှိနိုင်သဖြင့် ဤဆက်တင်ကိုသာ ပြောင်း၍ ပျမ်းမျှနေ့၊ အများဆုံးနေ့ သို့မဟုတ် အထွတ်အထိပ်နာရီကို ဖန်တီးနိုင်သည်။';
$ec_lang['lpn_settings_engine_native']='ဖြစ်နိုင်သည့်နေရာတွင် တွင်ပါ ဖြေရှင်းစက်ကို သုံးရန်';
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
$ec_lang['lpn_settings_engine_native_tip']='တွင်ပါ ဖြေရှင်းစက်ကို သုံးရန် ၎င်းကို အမှန်ခြစ်ပါ။ မဟုတ်လျှင် US EPA ၏ EPANET ဖြေရှင်းစက်ကို သုံးသည်။ တွင်ပါ ဖြေရှင်းစက်သည် စာမျက်နှာက တည်ဆောက်သော ကွန်ရက်တိုင်းကို လည်ပတ်ပေးပြီး ကာလရှည် ပုံတူလည်ပတ်မှုနှင့် EPANET-MSX ခွဲခြမ်းစိတ်ဖြာမှုလည်း ပါဝင်ကာ အခြေအနေပြ ဘားက မည်သည့်ဖြေရှင်းစက်ကို သုံးခဲ့သည်ကို ပြသည်။ EPANET လက်မခံသော ထည့်သွင်းချက်ကို တွင်ပါ ဖြေရှင်းစက်ကလည်း လက်မခံပါ၊ အခြေအနေပြ ဘားက ၎င်းကို အစီရင်ခံသည်။ EPANET ဖြေရှင်းစက်ကို ပထမဆုံး သုံးသောအခါ 650 KB ခန့် ဒေါင်းလုဒ်လုပ်ပြီး ဤစက်ပေါ်တွင် သိမ်းထားသည်။';
$ec_lang['lpn_engine_loading']='EPANET ဖြေရှင်းစက်ကို ဖွင့်နေသည်…';
$ec_lang['lpn_engine_failed']='EPANET ဖြေရှင်းစက်ကို ဖွင့်၍မရခဲ့ပါ။ ယင်းအစား တွဲထားသော ဖြေရှင်းစက်ကို ပြသနေပါသည်။';
$ec_lang['lpn_engine_failed_why']='{reason} ထိုကြောင့် တွင်ပါ ဖြေရှင်းစက်ကို ပြထားသည်။';
// Said out loud, never silently: the user picked the built-in solver and this network was sent to
// the EPANET solver anyway, because it holds a valve the built-in solver does not calculate. The
// setting is not changed, so removing the valve puts the page straight back on the chosen engine.
$ec_lang['lpn_unit_unknown']='ဤပုံသည် ဤစာမျက်နှာ မပံ့ပိုးသော ယူနစ်တစ်ခုကို ဖော်ပြသည် - {unit}။ တန်ဖိုးအားလုံးကို တင်သွင်းသည့်အတိုင်း ထားပြီး ပြသကာ မည်သည့်အရာမျှ မပြောင်းပါ။ ယူနစ်ကို မပံ့ပိုးမချင်း ၎င်း၏ ပြောင်းလဲကိန်းမသိသဖြင့် မည်သည့်အရာမျှ တွက်ချက်၍ မရပါ။';
$ec_lang['lpn_engine_manning_note']='မှတ်ချက် - Manning ကြမ်းတမ်းမှုကို သုံးလျှင် EPANET သည် Manning ညီမျှခြင်းရှိ ကိန်းသေကို ဝိုင်းထားသဖြင့် ဖိမြင့်ဆင့်ဆုံးရှုံးမှုသည် တိကျသောပုံစံထက် ၀.၆% ခန့် နိမ့်သည်။';
// ---- EPANET said no (ROADMAP Task 471) -------------------------------------------------------
// Three sentences for three different facts, on the model of lpn_unit_unknown: what would not
// happen, what the solver itself objected to, and where the numbers on screen actually came from.
// A user told only the first goes looking for a broken pipe; a user told none of them -- which is
// what shipped until now -- reads our own solver's answer as EPANET's.
$ec_lang['lpn_engine_refused']='EPANET ဖြေရှင်းစက်က ဤကွန်ရက်ကို လက်မခံသဖြင့် လည်ပတ်မှု မစတင်ခဲ့ပါ။';
// {message} is EPANET's own text and is NOT translated: it names what the solver choked on, which
// is the only part a user can act on, and nothing of ours could reconstruct it.
$ec_lang['lpn_engine_refused_why']='EPANET ဖြေရှင်းစက် မက်ဆေ့ချ် - {message}';
$ec_lang['lpn_engine_refused_fallback']='စခရင်ပေါ်ရှိ ဂဏန်းများသည် တွင်းထဲပါ ဖြေရှင်းစက်မှ ရခဲ့ခြင်း ဖြစ်သည်။';
// A run EPANET started and could not finish, for example when a tank empties and the junctions it
// fed have no other source (Error 110). {time} is the run time it stopped at, H:MM.
$ec_lang['lpn_time_run_stopped']='EPANET လည်ပတ်မှုသည် {time} တွင် မအောင်မြင်ခဲ့သဖြင့် ရလဒ် မရှိပါ။ အကြောင်းရင်းကို လည်ပတ်မှု အစီရင်ခံစာ တွင် ဖော်ပြထားသည်။';
$ec_lang['lpn_time_stat_stopped']='{statistic} ကို မပြပါ - ကာလမပြီးမီ လည်ပတ်မှု ရပ်သွားသည်။';
$ec_lang['lpn_time_stopped_no_quality']='ရေအရည်အသွေး ခွဲခြမ်းစိတ်ဖြာမှုသည် ဟိုက်ဒရောလစ် လည်ပတ်မှု ပြီးဆုံးပြီးမှ စတင်သောကြောင့် ရေအရည်အသွေး ရလဒ်များကို မတွက်ချက်ခဲ့ပါ။';
$ec_lang['lpn_energy_stopped']='EPANET လည်ပတ်မှုသည် ကာလမပြီးမီ ရပ်သွားသဖြင့် ရေတင်စက် စွမ်းအင် ရလဒ်များကို မတွက်ချက်ခဲ့ပါ။';
$ec_lang['lpn_time_run_stopped_kept']='EPANET လည်ပတ်မှုသည် {time} တွင် ရပ်သွားသည်။ ရလဒ်များကို ၎င်းဖြေရှင်းနိုင်သော နောက်ဆုံးကာလ {solved} အထိ ပြထားပြီး ထိုနောက်ပိုင်းအတွက် မည်သည့်ရလဒ်မျှ မပြပါ။ အကြောင်းရင်းကို လည်ပတ်မှု အစီရင်ခံစာ တွင် ဖော်ပြထားသည်။';
// Why a stopped run stopped, read from EPANET's own run report (R-402). {link} is the link EPANET
// had just closed, {tank} the tank at one end of it, {nodes} the ids of the nodes EPANET then could
// not solve for, comma-separated. Follows lpn_time_run_stopped or lpn_time_run_stopped_kept.
$ec_lang['lpn_time_run_cut_off']='EPANET က {link} ကို ပိတ်လိုက်ပြီး ထို့နောက် {nodes} အတွက် ဖြေရှင်း၍ မရတော့ပါ။';
$ec_lang['lpn_time_run_cut_off_full']='ရေတိုက် {tank} ပြည့်နေသောကြောင့် EPANET က ရေမဝင်စေရန် {link} ကို ပိတ်လိုက်ပြီး ထို့နောက် {nodes} အတွက် ဖြေရှင်း၍ မရတော့ပါ။ ပြည့်နေသော ရေတိုက်မှ ရေ မထွက်သောအခါ၊ ဥပမာ လိုအင်အားလုံး သုညဖြစ်သောအခါ ၎င်းဖြစ်နိုင်သည်။ သုညထက် အနည်းငယ်မြင့်သော လိုအင် သို့မဟုတ် အမြင့်ဆုံးထက် အနည်းငယ်နိမ့်သော ရေတိုက်အနက်က ၎င်းကို ရှောင်နိုင်သည်။';
$ec_lang['lpn_time_run_cut_off_empty']='ရေတိုက် {tank} ကွက်လပ်ဖြစ်နေသောကြောင့် EPANET က ထပ်မံမကျစေရန် {link} ကို ပိတ်လိုက်ပြီး ထို့နောက် {nodes} အတွက် ဖြေရှင်း၍ မရတော့ပါ။';
// The run's own version of that last sentence: a period run has a moment and a tank level to name,
// and a one-moment solve does not, which is where the shared label stops.
$ec_lang['lpn_time_run_fell_back']='မျက်နှာပြင်ပေါ်ရှိ ဂဏန်းများသည် တွင်ပါ ဖြေရှင်းစက်မှ ရခဲ့သည်။ ၎င်းသည် တစ်ကြိမ်လျှင် အချိန်တစ်ခုကို ဖြေရှင်းသဖြင့် ဤသည်မှာ {time} ရှိ ကွန်ရက်သာဖြစ်ပြီး ရေတိုက်တိုင်းသည် စတင်အဆင့်တွင် ရှိသည်။';
// ---- controls we could not use (ROADMAP Task 466) ---------------------------------------------
// A control naming an element that is no longer drawn has to be left out -- EPANET rejects the
// whole network over one of them -- and {ids} names which, because "a control was ignored" with
// nothing to point at leaves the user reading every sentence they ever wrote.
// Edited by TGH 2026-09-07
$ec_lang['lpn_control_dangling_note']='ဤထိန်းချုပ်မှုများသည် ဤပရောဂျက်ထဲတွင် မရှိတော့သော အစိတ်အပိုင်းတစ်ခု၏ အမည်ကို ဆောင်ထားသောကြောင့် ချန်ခဲ့သည် - {ids}';
$ec_lang['lpn_control_unreadable_note']='ဤထိန်းချုပ်မှုများကို ဖတ်၍ မရသောကြောင့် ချန်ခဲ့သည် - {ids}';
$ec_lang['lpn_control_inactive_note']='ဤထိန်းချုပ်မှုများသည် ဤအခြေအနေတွင် အသက်မဝင်သော အစိတ်အပိုင်းတစ်ခုကို ရည်ညွှန်းသောကြောင့် ၎င်း၏ လည်ပတ်မှုတွင် လျစ်လျူရှုထားသည်- {ids}';
$ec_lang['lpn_rule_inactive_note']='ဤစည်းမျဉ်းများသည် ဤအခြေအနေတွင် အသက်မဝင်သော အစိတ်အပိုင်းတစ်ခုကို ရည်ညွှန်းသောကြောင့် ၎င်း၏ လည်ပတ်မှုတွင် လျစ်လျူရှုထားသည်- {ids}';
$ec_lang['lpn_rule_dangling_note']='ဤစည်းမျဉ်းများသည် ဤပရောဂျက်တွင် မရှိတော့သော အစိတ်အပိုင်းတစ်ခုကို ရည်ညွှန်းထားသောကြောင့်၊ ဤ run တွင် လျစ်လျူရှုခဲ့သည် - {ids}';
$ec_lang['lpn_rule_unreadable_note']='ဤစည်းမျဉ်းများကို မဖတ်နိုင်ခဲ့သောကြောင့်၊ ဤ run တွင် လျစ်လျူရှုခဲ့သည် - {ids}';
$ec_lang['lpn_settings_text_size']='စာသား အရွယ်အစား (ပစ်ဆယ်များ)';
// Symbols (node circles, pipe width, flow arrows, vertex handles) are sized as a MULTIPLE of the
// text size rather than in their own units (Tom, 2026-07-30), so one number changes how big
// everything on the map is and symbols follow the text into map-vs-screen units automatically.
$ec_lang['lpn_settings_symbol_size']='သင်္ကေတ အရွယ်အစား (ပစ်ဆယ်များ)';
$ec_lang['lpn_settings_link_width']='မျဉ်း အကျယ် (ပစ်ဆယ်များ)';
// Task 549: turning the flow arrows off. "Flow direction" is the profession's own phrase and
// EPANET's own display option, so it is named rather than explained; the tip carries the two things
// the label cannot say, which are that the arrows only appear once there are results and that the
// setting travels with the project.
$ec_lang['lpn_settings_show_arrows']='ရေစီးဦးတည်ချက် မြားများ';
$ec_lang['lpn_settings_show_arrows_tip']='ပိုက်လိုင်းတစ်ခုစီပေါ်တွင် ရေစီးရာလမ်းကြောင်းကို ပြသော မြားတစ်ခု ဆွဲပါ။ မြားများသည် လည်ပတ်မှုပြီးနောက် ပေါ်ပြီး ပိတ်ထားလျှင် ရလဒ်များ မပြောင်းပါ။';
$ec_lang['lpn_settings_align_labels']='မျဉ်း အညွှန်းများကို မျဉ်းနှင့် ညီညွတ်အောင် တန်းရန်';
$ec_lang['lpn_settings_readability_bias']='အညွှန်းသည် ဒေါင်လိုက်မှ ဘယ်ဘက်သို့ ဒီဂရီ ဤမျှထက်ပိုစောင်းလျှင် အောက်ခေါင်းစိုက် ပြန်လှည့်ပါ';
$ec_lang['lpn_settings_readability_bias_tip']='အညွှန်းသည် ဒေါင်လိုက်မှ ဘယ်ဘက်သို့ ဤဒီဂရီအရေအတွက်ထက် ပိုစောင်းနေလျှင်၊ တည့်မတ်နေစေရန် အညွှန်းကို ပြန်လှည့်ပေးသည်။';
$ec_lang['lpn_settings_mask_labels']='အညွှန်းများ၏နောက်ကွယ်တွင် အစိုင်အခဲ နောက်ခံ';
$ec_lang['lpn_settings_text_halo']='စာသား အနားကွပ်အကျယ် (စာသားအရွယ်အစား၏ ရာခိုင်နှုန်း)';
$ec_lang['lpn_settings_text_halo_tip']='မြေပုံစာသား၏ နောက်ကွယ်ရှိ အစိုင်အခဲ အနားကွပ်၏ အကျယ်ကို စာသားအရွယ်အစား၏ ရာခိုင်နှုန်းဖြင့် ဖော်ပြသည်။ အညွှန်းများ၏နောက်ကွယ်တွင် အစိုင်အခဲ နောက်ခံ ကို ဖွင့်ထားသောအခါ သက်ရောက်သည်။';
// Task 408: dragging a label away from its node draws a leader line, and this pulls that line onto
// a round angle when the drag comes close to one. The values are numbers and the degree sign, which
// need no translation; "Off" borrows lpn_settings_legend_off, the same word for the same idea.
// **NOT "snap to grid"** -- nothing here snaps to a grid of positions, and a reader who has used a
// drawing program would expect exactly that from those words.
$ec_lang['lpn_settings_leader_snap']='ခေါင်းဆောင်မျဉ်းများကို သတ်မှတ်ထားသော ထောင့်များသို့ ကပ်စေရန်';
// Edited by TGH 2026-09-07
// **THE LABELING THRESHOLD** (Tasks 669 and 705). The row's name is Tom's own wording from the
// Task 705 restorations. Its capture button reuses lpn_settings_label_use_view, the customer
// row's key, because it is the same button doing the same thing. The placeholder is the only place
// on screen that says what a blank box means. The length unit is shown beside the box at run time.
$ec_lang['lpn_settings_label_max_width']='ဤမြေပုံ အကျယ် (သို့) ၎င်းထက်နည်းသို့ ဇူးမ်လုပ်သောအခါ အညွှန်းများ ပြရန်';
// **NO LONGER SAYS ANYTHING ABOUT SYMBOL SIZE** (Task 705, Tom, 2026-09-22: *"I'd prefer not to have
// two rules"*, removing the "piggyback" where a blank box here also decided where symbols stopped
// growing). That rule now lives entirely in lpn_settings_symbol_cap_tip below.
// **0 IS NEVER, IN THE CUSTOMER TIP'S OWN WORDING** (2026-09-23, replacing "Thematic map
// (colors only)"). See lpn_labels_customer_width_tip above for the pattern this follows.
// **LAST SENTENCE REMOVED** (Tom, 2026-09-23 (c): "similar to the all labels tip, but with the
// last sentence removed since it's misleading") -- "Text you placed yourself stays, and your label
// choices are kept either way" implied this row decides what survives, which it does not.
$ec_lang['lpn_settings_label_max_width_tip']='မြေပုံမြင်ကွင်းသည် ဤအကျယ် သို့မဟုတ် ထို့ထက်ကျဉ်းသည့်အခါမှသာ အညွှန်းများကို ဆွဲသည်။ ဇူးမ်အဆင့်တိုင်းတွင် ဆွဲရန် ဘောက်စ်ကို အလွတ်ထားပါ။ မည်သည့်ဇူးမ်တွင်မျှ အညွှန်း မဆွဲရန် 0 ထည့်ပါ။';
// **"ALWAYS SHOW", NOT "ALWAYS SHOW LABELS"** (Tom, 2026-09-23 (a)) -- shared as the placeholder
// for both the all-labels row above and the customer row (lpn_labels_customer_width_tip's row),
// so a word this generic does not need "labels" or "customer labels" to say what a blank box means.
$ec_lang['lpn_settings_label_always']='အမြဲ ပြရန်';
// **THE ONE MAXIMUM-SYMBOL-SIZE RULE** (Task 705, his own wording, 2026-09-22: *"Prevent nodes from
// scaling larger than __ times the length of the __ percentile pipe"*). Split across three keys
// because the row holds two number boxes; the row label is the leading fragment, `_mid` sits
// between the boxes and `_post` follows the second one (which is shown as a percentage, so "20"
// reads as "20% percentile pipe").
$ec_lang['lpn_settings_symbol_cap_sentence']='အမှတ်များကို ဤထက် ပိုမကြီးစေရန် ကန့်သတ်ရန် - {n} ဆမြောက်အထိ ရာခိုင်နှုန်း {p} ရှိ ပိုက်၏ အလျား';
$ec_lang['lpn_settings_symbol_cap_tip']='ဆက်စပ်နေရာတစ်ခု၏ မြေပုံအချင်းသည် ကွန်ရက်ရှိ ပိုက်လိုင်းအရှည်အားလုံး၏ ဤရာခိုင်နှုန်းအမှတ် (percentile) ရှိ ပိုက်လိုင်းအရှည်၏ ဤအဆရှိလာသည်နှင့် ၎င်း၏ မျက်နှာပြင်အရွယ်ကို မထိန်းတော့ပါ။ မြေပုံပေါ်တွင် ထိုအမှတ်ကျော်လျှင် ဇူးမ်ထွက်သည်နှင့်အမျှ ဆက်စပ်နေရာ၊ ပိုက်လိုင်းနှင့် အခြားသင်္ကေတများသည် မျက်နှာပြင်ပေါ်တွင် ကျုံ့သည်။ ရေကန်နှင့် ရေတိုက်များသည် ခြွင်းချက်ဖြစ်ပြီး ဇူးမ်အဆင့်တိုင်းတွင် မျက်နှာပြင်အရွယ်ကို ထိန်းသည်။';
// Fading the symbols (not the labels) is a LAYOUT aid: it lets a backdrop aerial or plan show
// through the network while you place nodes on top of it (Tom, 2026-07-30).
$ec_lang['lpn_settings_symbol_opacity']='သင်္ကေတ မြင်နိုင်မှု (0 မှ 1)';
// The counterpart control: fade the backdrop image so a busy or dark one stops swallowing the
// network drawn over it (Tom, 2026-07-30).
$ec_lang['lpn_settings_backdrop_opacity']='နောက်ခံပုံ မြင်နိုင်မှု (0 မှ 1)';
// Task 617: a display-time filter on the street or satellite tiles only; the drawing and the credit are untouched.
$ec_lang['lpn_settings_basemap_style']='မြေပုံနောက်ခံ ပုံစံ';
$ec_lang['lpn_basemap_style_normal']='ပုံမှန်';
$ec_lang['lpn_basemap_style_muted']='မှိန်သော';
$ec_lang['lpn_basemap_style_faded']='ဖျော့သော';
$ec_lang['lpn_basemap_style_grayscale']='မီးခိုးရောင်ဆင့်';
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
$ec_lang['lpn_settings_legend_position']='အညွှန်းများ သော့ချက် တည်နေရာ';
// ROADMAP Task 529. Tom, 2026-08-25, after a phone session: *"one of the legend placement options
// must be 'Off'... Especially the labels legend. With all the control we have given the user, the
// legend is of less value now compared to when we were distinguishing coloured numbers."*
// It sits in the placement dropdown, not beside it as a checkbox, because where the box goes and
// whether it goes anywhere are one decision.
$ec_lang['lpn_settings_legend_off']='မရှိ';
// Split from `lpn_settings_legend_off` 2026-09-02 (Task 573 Wave 0). One key served a legend
// POSITION list and a leader-snap ANGLE list; English 'Off' covers both and Spanish does not
// (Ninguno for a position, Desactivado for a switch), so one of the two selects was going to be
// wrong in most of the 26.
$ec_lang['lpn_settings_snap_off']='ပိတ်ထားသည်';
$ec_lang['lpn_settings_legend_top_left']='ဘယ်ဘက်အပေါ်';
$ec_lang['lpn_settings_legend_top_right']='ညာဘက်အပေါ်';
$ec_lang['lpn_settings_legend_middle_left']='ဘယ်ဘက် အလယ်';
$ec_lang['lpn_settings_legend_middle_right']='ညာဘက် အလယ်';
$ec_lang['lpn_settings_legend_bottom_left']='ဘယ်ဘက်အောက်';
$ec_lang['lpn_settings_legend_bottom_right']='ညာဘက်အောက်';
$ec_lang['lpn_settings_color_node_field']='အမှတ် အရောင်';
$ec_lang['lpn_settings_color_link_field']='ပိုက်လိုင်း အရောင်';
$ec_lang['lpn_settings_color_ramp']='အရောင်အစီအစဉ်';
$ec_lang['lpn_settings_color_credits']='ကျေးဇူးတင်စကား';
$ec_lang['lpn_color_ramp_epanet']='အပြာမှ အနီသို့ (EPANET)';
$ec_lang['lpn_color_ramp_viridis']='ခရမ်းရောင်မှ အဝါရောင်သို့ (အရောင်တစ်ခုနှင့် တစ်ခု ခွဲခြားရန် ပိုလွယ်သည်)';
$ec_lang['lpn_color_ramp_gray']='ဖျော့သောမှ အနက်ရောင် မီးခိုးရောင်သို့';
$ec_lang['lpn_settings_color_reverse']='အရောင်အစီအစဉ်ကို ပြောင်းပြန်လှန်ရန်';
$ec_lang['lpn_color_none']='အရောင် မထားရန်';
$ec_lang['lpn_settings_color_key_position']='အရောင် သော့ချက် တည်နေရာ';
$ec_lang['lpn_settings_color_breaks']='အရောင်အပိုင်း နယ်နိမိတ်များ';
$ec_lang['lpn_settings_color_equal_intervals']='အကွာအဝေး တူညီစွာ ခွဲရန်';
$ec_lang['lpn_settings_color_equal_counts']='အရေအတွက် တူညီစွာ ခွဲရန်';
$ec_lang['lpn_settings_color_no_values']='အသုံးပြုရန် တန်ဖိုးများ မရှိသေးပါ။ ကွန်ရက်ကို အရင်ဖြေရှင်းပါ။';
$ec_lang['lpn_confirm_restore_defaults']='ဆက်တင်အားလုံး (ID ရှေ့ဆက်များ၊ စတင်တန်ဖိုးများ၊ ဖြေရှင်းစက် ဆက်တင်များ၊ မြေပုံ အသွင်အပြင်၊ ရှင်းလင်းချက် တည်နေရာနှင့် မြင်ရသော အညွှန်းများ) ကို မူလတန်ဖိုးများသို့ ပြန်ထားမလား။ သင့်ကွန်ရက်ကို မပြောင်းလဲပါ။ ဆက်တင်များသည် ဖွင့်ထားသော ပရောဂျက်နှင့် သက်ဆိုင်သဖြင့် အခြားပရောဂျက်များ မထိခိုက်ပါ။';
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
$ec_lang['lpn_settings_wipe_btn']='အသစ်ပြန်စရန်';
$ec_lang['lpn_confirm_wipe']='အသစ်ပြန်စရန်၊ ဤစာမျက်နှာအတွက် သိမ်းဆည်းထားသော အရာအားလုံး — ပရောဂျက်တိုင်း၊ နောက်ခံပုံတိုင်း၊ ဆက်တင်အားလုံးနှင့် သင့်ယူနစ်ရွေးချယ်မှုများ — ကို ဖျက်မလား။ စာမျက်နှာသည် လာရောက်ကြည့်ရှုသူ လုံးဝအသစ်တစ်ဦးက မြင်ရသည့်အတိုင်း အတိအကျ ပြန်ဖွင့်ပါလိမ့်မည်။ ၎င်းကို နောက်ပြန်ပြင်၍မရပါ။';

// Share this calculation (ROADMAP Task 228). template_share_link and template_share_copied were
// RETIRED in Task 438 Wave 0: the duplicate control under the Printable Title is gone, the
// navbar's calc_copy_link is the only way to copy a link, and two labels for one behaviour would
// have invited 26 translators to invent a distinction the code does not have. This one survives
// because lib/Menus.lib.php still reads it for the manual-copy box.
$ec_lang['template_share_manual']='ဤလင့်ခ်ကို ကူးယူပါ -';

// Extended-period simulation: the clock, the run, and the control that steps through it
// (ROADMAP Task 248 and its 248.01 child). The seven settings keep EPANET's own names, because a
// reader who has used EPANET recognises them and a reader who has not is no worse off for a plain
// two-word phrase. Times are written the way EPANET writes them, so the tip has to say that a
// plain number means hours.
$ec_lang['lpn_time_menu']='အချိန်';
// lpn_time_menu_tip was DELETED on 2026-09-08 (Tom: "Time menu tip: Delete."). It named the bottom
// pane's Time tab, that tab is gone, and it had been supplied to pageConfig and read by nothing
// since. Removed from all 27 language files and from the pageConfig supply in the same pass.
$ec_lang['lpn_time_duration']='စုစုပေါင်း လည်ပတ်ချိန်';
$ec_lang['lpn_time_hyd_step']='ဟိုက်ဒရောလစ် အချိန်အဆင့်';
$ec_lang['lpn_time_pattern_step']='ပုံစံ အချိန်အဆင့်';
$ec_lang['lpn_time_pattern_start']='ပုံစံ စတင်ချိန်';
$ec_lang['lpn_time_report_step']='အစီရင်ခံ အချိန်အဆင့်';
$ec_lang['lpn_time_report_start']='အစီရင်ခံ စတင်ချိန်';
$ec_lang['lpn_time_clock_start']='အစတွင် နာရီအချိန်';
$ec_lang['lpn_time_statistic']='ကိန်းဂဏန်းစာရင်း';
$ec_lang['lpn_time_stat_none']='မရှိ';
$ec_lang['lpn_time_stat_averaged']='ပျမ်းမျှ';
$ec_lang['lpn_time_stat_minimum']='အနည်းဆုံး';
$ec_lang['lpn_time_stat_maximum']='အများဆုံး';
$ec_lang['lpn_time_stat_range']='အပိုင်းအခြား';
$ec_lang['lpn_time_clock_day']='နေ့ {day}၊ {clock}';
$ec_lang['lpn_time_format_tip']='အချိန်ကို 2:30 ကဲ့သို့ နာရီနှင့် မိနစ်ဖြင့် ရေးပါ။ ဂဏန်းရိုးရိုးသည် နာရီကို ဆိုလိုသည်၊ ထို့ကြောင့် 8 ဆိုလျှင် ရှစ်နာရီ ဖြစ်သည်။ တစ်နာရီ ထက်ဝက်ကို 0:30 ဟု ရေးသည်။';
$ec_lang['lpn_time_running']='extended period simulation ကို လည်ပတ်နေသည်။';
// lpn_time_no_engine says "connect to the internet", which is true only offline. For the other causes
// of a failed extended period run the same note ends in {reason}, one of the three sentences below.
$ec_lang['lpn_time_engine_fetch_failed']='EPANET ဖြေရှင်းစက် ဒေါင်းလုဒ်လုပ်ခြင်း မအောင်မြင်ပါ။ ထပ်မံကြိုးစားရန် စာမျက်နှာကို ပြန်လည်ဖွင့်ပါ၊ ဖိုင်ယာဝေါ၊ ပရောက်စီ သို့မဟုတ် ဘရောက်ဇာ တိုးချဲ့ဆော့ဖ်ဝဲက ပိတ်ဆို့နေနိုင်သည်။';
$ec_lang['lpn_time_engine_start_failed']='ဘရောက်ဇာက EPANET ဖြေရှင်းစက်ကို စတင်ရန် ငြင်းပယ်သည်။ လုံခြုံရေးဆက်တင် သို့မဟုတ် တိုးချဲ့ဆော့ဖ်ဝဲကြောင့် WebAssembly ပိတ်ထားနိုင်သည်။';
$ec_lang['lpn_time_engine_run_failed']='EPANET run မအောင်မြင်ပါ။ ၎င်းသည် ဤစာမျက်နှာ၏ အမှားတစ်ခုဖြစ်သည်၊ တင်ပြရန် {wrong} လင့်ခ်ကို အသုံးပြုပါ။';
$ec_lang['lpn_time_slider']='ကုန်လွန်သွားသော simulation အချိန်';
$ec_lang['lpn_time_no_period']='ဤပရောဂျက်တွင် အချိန်ကာလ အတုယူတွက်ချက်မှု သတ်မှတ်ထားခြင်း မရှိသောကြောင့်၊ ပြရန် အခိုက်တစ်ခုသာ ရှိသည်။ အချိန်ကာလ အတုယူတွက်ချက်မှုတစ်ခု run လုပ်ရန်၊ ဆက်တင်များ၊ တွက်ချက်မှု၊ အချိန် တွင် စုစုပေါင်း လည်ပတ်ချိန် ကို သတ်မှတ်ပါ။';
$ec_lang['lpn_time_first']='အစသို့ သွားရန်';
$ec_lang['lpn_time_prev']='တစ်ဆင့် နောက်ပြန်';
$ec_lang['lpn_time_play']='ဖွင့်ရန်';
$ec_lang['lpn_time_play_tip']='လှုပ်ရှားပြသမှု ဖွင့်ရန်';
$ec_lang['lpn_time_pause_tip']='လှုပ်ရှားပြသမှု ခေတ္တရပ်ရန်';
$ec_lang['lpn_time_pause']='ခေတ္တရပ်ရန်';
$ec_lang['lpn_time_next']='တစ်ဆင့် ရှေ့ဆက်';
$ec_lang['lpn_time_last']='အဆုံးသို့ သွားရန်';
$ec_lang['lpn_time_tank']='ရေတိုက်';
$ec_lang['lpn_time_level']='ရေအမြင့်';
$ec_lang['lpn_time_run']='တွက်ချက်ရန်';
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
$ec_lang['lpn_time_run_done']='လည်ပတ်မှု ပြီးဆုံးပါပြီ။ အစီရင်ခံချိန်များ - {frames}။ ကြာချိန် - {secs} စက္ကန့်။';
$ec_lang['lpn_time_runbox_hide']='ဤဘောက်စ်ကို နောက်ထပ် မပြပါနှင့်';
$ec_lang['lpn_settings_runbox']='run တိုးတက်မှု ဘောက်စ်ကို ပြရန်';
$ec_lang['lpn_settings_runbox_tip']='လည်ပတ်မှုတစ်ခု၏ တိုးတက်မှုနှင့် ရလဒ်ကို အစီရင်ခံသော ဘောက်စ်။ ပိတ်ထားလျှင် ပြီးသွားသော လည်ပတ်မှုသည် အခြေအနေလိုင်းတွင် စက္ကန့်အနည်းငယ် ထိုအချက်ကိုပင် ပြောသည်။ ၎င်းသည် ပရောဂျက်အတွက် မဟုတ်ဘဲ ဤဘရောက်ဇာအတွက် ဆက်တင်ဖြစ်သည်။';
$ec_lang['lpn_time_run_failed']='လည်ပတ်မှု မပြီးဆုံးခဲ့သောကြောင့်၊ နောက်ပိုင်းချိန်များအတွက် ရလဒ် မရှိပါ။';
$ec_lang['lpn_time_run_report']='လည်ပတ်မှု အစီရင်ခံစာ';
$ec_lang['lpn_time_run_report_copied']='ကူးယူပြီးပါပြီ';
$ec_lang['lpn_time_run_report_tip']='နောက်ဆုံးလည်ပတ်မှုအတွက် EPANET ရေးသော အစီရင်ခံစာကို စာလုံးအတိုင်း - converge ဖြစ်မဖြစ်နှင့် သတိပေးချက်များ။ စာသားကို ဤစာမျက်နှာမှ မဟုတ်ဘဲ EPANET ဖြေရှင်းစက်က ထုတ်သည်။';

$ec_lang['lpn_time_speed']='မြန်နှုန်း';
$ec_lang['lpn_time_speed_tip']='ပြန်ဖွင့်ပြမှု မြန်နှုန်း';

// ---- The Settings box (ROADMAP Task 441) ----------------------------------------------------
// One box for everything that belongs to the whole project: Labels, Settings, Time and Coloring,
// with an index down the left and a search across the top. The section titles are not new keys --
// each borrows the name it already had (lpn_tool_labels, lpn_tool_settings, lpn_time_menu,
// lpn_settings_colors), so the box cannot drift from the doors that open it.
$ec_lang['lpn_settings_search']='ဆက်တင်များ ရှာဖွေရန်';
// **AND-OF-WORDS, STATED AS SUCH** (Tom, 2026-09-23 (g): "can Settings filter work as an AND word
// search? I think it currently works as an entire string search."). It did -- filterSetboxContainer()
// tested the whole typed string as one substring. It now splits on whitespace and requires every
// word somewhere in a row's own searchable text (setboxUnitText()'s name+tip+aria-label+placeholder
// join), so "zoom label" finds a row without either word next to the other. His own sentence is the
// tip, verbatim.
$ec_lang['lpn_settings_search_tip']='စကားလုံးတစ်လုံး သို့မဟုတ် အများအပြား ထည့်သွင်း၍ ၎င်းတို့အားလုံးပါသော ဆက်တင်များကို ကြည့်ပါ။';
$ec_lang['lpn_settings_no_match']='ထိုစကားလုံးပါဝင်သော ဆက်တင် မရှိပါ။';
// The grab strip between the two panes (ROADMAP Task 576). An aria-label, so it is a NAME rather
// than an instruction: what the control adjusts, not how to operate it.
$ec_lang['lpn_setbox_divider']='ဆက်တင်များ အပိုင်း စာရင်း၏ အကျယ်';
$ec_lang['lpn_rpane_empty']='ဤနေရာတွင် မည်သည့်အရာမျှ မတပ်ဆင်ရသေးပါ။ ပရောဂျက်တစ်ခုလုံးနှင့် သက်ဆိုင်သော အရာအားလုံးသည် ဆက်တင်များတွင် ရှိသည်။';
$ec_lang['lpn_time_settings_open']='အချိန် ဆက်တင်များ';

// ---- The Settings box's four categories (ROADMAP Task 441, restructured) ---------------------
// Tom, 2026-08-18, using the box for the first time: the four sections it opened with were the
// four panels it had absorbed, which is a history rather than a structure. These are his own
// groupings. THERE IS NO SECTION CALLED "SETTINGS": the box is Settings, so nothing inside it
// repeats the word.
// "Symbology" is the standard word -- QGIS, ArcGIS and Bentley all use it -- and covers both the
// colour a value is drawn in and the label printed beside it.
// "Hydraulics" is EPANET's own name for the friction-method/accuracy/engine group, which also
// leaves room for its siblings (Quality, Reactions) as they arrive.
$ec_lang['lpn_settings_sec_symbology']='ပုံရိပ်ပြသမှု';
$ec_lang['lpn_settings_sec_assets']='အစိတ်အပိုင်းများ';
$ec_lang['lpn_settings_sec_calculation']='တွက်ချက်မှု';
// ROADMAP Task 247. A customer label's CONTENT is the node rows above it (Tom: "Customer labels
// would follow Node styles"), so this section has one control and no checkboxes: how close the
// view has to be before a service is worth lettering.
$ec_lang['lpn_settings_sym_customer']='ဖောက်သည်';
$ec_lang['lpn_labels_customer_note']='ဖောက်သည်အညွှန်းသည် ဤနေရာတွင် ရွေးချယ်ထားသော တန်ဖိုးများကို ပြသည်။ ၎င်းကို မြေပုံပေါ်ရှိ အခြားအညွှန်းတိုင်းနှင့် စာလုံးအရွယ်အစား တူညီစွာ ဆွဲသည်။';
// **THE ROW NAME IS lpn_settings_label_max_width NOW, NOT A KEY OF ITS OWN** (Tom, 2026-09-23:
// "Make the Customer labels and All labels zoom limits settings interfaces identical... Both to
// say 'Show labels when zoomed to this map width or less'"). KEY DELETED: lpn_labels_customer_width
// -- nothing renders it and nothing checks it; it was untranslated in every other language, so
// deleting it costs no translation. The tip stays its own key, since its WORDS differ from the
// all-labels tip (this row's own gate, plus the (e) qualifier that the all-labels limit wins).
$ec_lang['lpn_labels_customer_width_tip']='ဖောက်သည်အညွှန်းများကို မြေပုံမြင်ကွင်းသည် ဤအကျယ် သို့မဟုတ် ထို့ထက်ကျဉ်းသည့်အခါမှသာ ဆွဲသည်။ ဇူးမ်အဆင့်တိုင်းတွင် ဆွဲရန် ဘောက်စ်ကို အလွတ်ထားပါ။ မည်သည့်ဇူးမ်တွင်မျှ ဖောက်သည်အညွှန်း မဆွဲရန် 0 ထည့်ပါ။ အညွှန်းအားလုံးအတွက် ဆင်တူဆက်တင်ထက် ကြီးလျှင် သက်ရောက်မှု မရှိပါ။';
// ROADMAP Task 247. The capture button beside the width above (Tom, 2026-09-19: "Widest view: Add a
// 'Use current view' button like the other one we restored in a different branch."). The SAME key
// name and the same words as that control, deliberately: it is one idea and a reader who has met it
// once must not have to learn a second wording for it.
$ec_lang['lpn_settings_label_use_view']='လက်ရှိ ကြည့်ရှုမှုကို သုံးရန်';
$ec_lang['lpn_settings_page']='စာမျက်နှာ';
$ec_lang['lpn_saved_project']='ပရောဂျက်နှင့်အတူ သိမ်းထားသည်';
$ec_lang['lpn_saved_browser']='ဤဘရောက်ဇာတွင် သိမ်းထားသည်';
$ec_lang['lpn_saved_session']='မသိမ်းထားပါ';
$ec_lang['lpn_settings_hydraulics']='ဟိုက်ဒရောလစ်';
$ec_lang['lpn_settings_quality']='ရေအရည်အသွေး';
$ec_lang['lpn_settings_quality_track']='အရည်အသွေး ကန့်သတ်ချက်';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_quality_track_tip']='run တစ်ခုသည် ပိုက်လိုင်းများ တစ်လျှောက် မည်သည့်အရာကို ခြေရာခံသင့်သည်ကို ရွေးပါ - ရေသည် စနစ်ထဲတွင် မည်မျှကြာအောင် ရှိနေခဲ့သည်၊ မည်သည့်နေရာမှ လာသည်၊ (သို့) ခရီးသွားစဉ် တုံ့ပြန်သော ဓာတုပစ္စည်းတစ်ခု။ ဓာတုပစ္စည်းသာလျှင် ကိန်းများ လိုအပ်သည်။';
$ec_lang['lpn_settings_quality_source']='ခြေရာခံ အမှတ်';
$ec_lang['lpn_settings_quality_source_tip']='ရေကို ခြေရာခံမည့် အမှတ်။ အခြားအမှတ်တိုင်းသည် ထိုနေရာမှ လာသော ၎င်းတို့၏ ရေ ပါဝင်နှုန်းကို ပြသပါလိမ့်မည်။';
$ec_lang['lpn_quality_none']='မရှိ';
$ec_lang['lpn_quality_trace']='ရင်းမြစ် ခြေရာခံမှု';
$ec_lang['lpn_quality_chemical']='တုံ့ပြန်သော ဓာတုပစ္စည်း';
$ec_lang['lpn_quality_needs_run']='ရေအရည်အသွေးကို ရေသည် ခရီးသွားသည်နှင့်အမျှ ပိုက်များတစ်လျှောက် သယ်ဆောင်သွားသောကြောင့်၊ EPANET အင်ဂျင်နှင့် စုစုပေါင်း run အချိန် ပါဝင်သော အချိန်ကာလ အတုယူတွက်ချက်မှု လိုအပ်သည်။ အချိန် အောက်တွင် စုစုပေါင်း လည်ပတ်ချိန် ကို သတ်မှတ်ပြီး တွက်ချက်ရန် ခလုတ်ကို နှိပ်ပါ။';
// **THE CHEMICAL / REACTION MODE** (ROADMAP Task 566, dev/water-quality.md). EPANET's own words
// throughout: bulk and wall reaction coefficient, initial quality, concentration. The unit of a
// concentration is TEXT the document states beside the chemical name and is never converted, which
// is why there is no unit family and no unit key here.
// R-323: "Our interface is very clear that these don't matter to the calculations. But
// explanation aside, our interface is arguably less friendly than EPANET because they have a
// dropdown for Mass Units ... and they don't 'require' the chemical name." Split into a name (this
// key) and a Mass units dropdown (lpn_quality_mass_units) below, matching EPANET's own Parameter
// and Mass Units fields; the name is optional, exactly as EPANET's own is.
$ec_lang['lpn_quality_chemical_name']='ဓာတုပစ္စည်းနှင့် ယူနစ်';
$ec_lang['lpn_quality_chemical_name_tip']='ခြေရာခံနေသော ဓာတုပစ္စည်း၊ ဥပမာ ကလိုရင်း။ EPANET ၏ မူလအညွှန်း Chemical ကို သုံးရန် အလွတ်ထားပါ။ အစီရင်ခံစာများတွင် ပြသော်လည်း တွက်ချက်မှုများတွင် မသုံးပါ။';
$ec_lang['lpn_quality_mass_units']='ဒြပ်ထု ယူနစ်များ';
$ec_lang['lpn_quality_mass_units_tip']='EPANET ရွေးချယ်စရာနှစ်ခုမှ အရည်အသွေးထည့်သွင်းချက်၏ ယူနစ်အပိုင်း။';
$ec_lang['lpn_quality_unit_ug']='µg/L';
// R-322: "Quality tolerance: I don't see this in our interface. Is it missing?" "Relative
// diffusivity: I don't see this in our interface. Is it missing?" Both were carried in the file
// and handed to the engine with no box to read or change them from; EPANET's own names and its own
// defaults (0.01 and 1.0), shown only for a chemical, which is all either one means anything to.
$ec_lang['lpn_quality_tolerance']='အရည်အသွေး သည်းခံနိုင်မှု';
$ec_lang['lpn_quality_tolerance_tip']='ကပ်လျက်ရေအစုနှစ်ခုကို EPANET က တစ်ခုတည်းအဖြစ် သဘောထားသည့် ပါဝင်ပမာဏ ကွာခြားချက်အောက်ကန့်သတ်။ အလွတ်ထားလျှင် EPANET မူလ 0.01 ကို သုံးသည်။';
// R-323: "We could put it in Properties, Find, and Tables as '{chemical} concentration', and that
// would be very cool." One template, read by qualityLabel() everywhere a concentration is named.
$ec_lang['lpn_quality_named_concentration']='{chemical} ပါဝင်ပမာဏ';
// R-349, the link half of R-323: linkQualityLabel()'s named-chemical case. A whole template
// ("Average" is never glued to lpn_quality_named_concentration's own string at render time).
$ec_lang['lpn_quality_named_avg_concentration']='ပျမ်းမျှ {chemical} ပါဝင်ပမာဏ';
$ec_lang['lpn_quality_initial']='အစပိုင်း အရည်အသွေး';
// Edited by TGH 2026-09-07
$ec_lang['lpn_quality_initial_tip']='လည်ပတ်မှု စတင်သည့်အခါ ဤ node ရှိ ဓာတုပစ္စည်းပမာဏ။ ရေကန်သည် ဤတန်ဖိုးကို လည်ပတ်မှုတစ်ခုလုံး ထိန်းထားပြီး ရေသန့်စင်စက်ရုံမှ ထွက်သော ကျန်ရှိပမာဏကို များသောအားဖြင့် ဤသို့ ဖော်ပြသည်။ အလွတ်ထားလျှင် 0 ဖြစ်သည်။';
$ec_lang['lpn_result_concentration']='ပါဝင်ပမာဏ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_concentration_tip']='သယ်ယူပို့ဆောင်ပြီး တုံ့ပြန်ပြီးနောက် ဤအမှတ်တွင် ကျန်ရှိသော ဓာတုပစ္စည်းပမာဏ။ ယူနစ်များသည် ဆက်တင်များ၊ တွက်ချက်မှု၊ ရေအရည်အသွေး တွင် ဓာတုပစ္စည်းအမည်နှင့်အတူ ထည့်သွင်းထားသော ယူနစ်များ ဖြစ်သည်။';
// **THE BOOSTER DOSE AND THE TANK MIXING MODEL** (ROADMAP Task 579), EPANET's `[SOURCES]` and
// `[MIXING]`. EPANET's own words throughout, and its own four source types and four mixing models,
// because an engineer choosing between them is choosing between real pieces of equipment and real
// tank behaviour. A source strength has no unit family for the same reason an initial quality has
// none: it is written in the units named beside the chemical, and nobody converts it.
$ec_lang['lpn_source_type']='ရင်းမြစ် အမျိုးအစား';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_type_tip']='ဤနေရာသည် ၎င်းကို ဖြတ်၍ စီးဆင်းနေသော ရေအပေါ် မည်သည့် အမျိုးအစား ဆေးထည့်မှုကို အသုံးချသည်။ Concentration သည် ဤနေရာမှ ကွန်ရက်ထဲသို့ ဝင်လာသော ရေကို Source quality တန်ဖိုးဖြင့် ရောက်ရှိလာသည်ဟု သတ်မှတ်သည်။ Mass booster သည် စီးဆင်းမှု မည်မျှ ရှိသည်ဖြစ်စေ၊ မိနစ်တိုင်း ဓာတုပစ္စည်း ထုထည်တစ်ခု ထပ်ပေါင်းသည်။ Setpoint booster သည် ဤနေရာမှ ထွက်ခွာသော ပါဝင်ပမာဏကို Source quality တန်ဖိုးအထိသာ မြှင့်တင်သည်။ Flow-paced booster သည် ရေထဲတွင် ရှိပြီးသားအပေါ် Source quality တန်ဖိုးကို ထပ်ပေါင်းသည်။';
// R-350: "Source type should default to none... it's ignored if Source Quality is blank." The
// disabled state's own word, shown only while the box beside it carries no quality.
$ec_lang['lpn_source_type_none']='မရှိ';
$ec_lang['lpn_source_type_concen']='ပါဝင်ပမာဏ (Concentration)';
$ec_lang['lpn_source_type_mass']='ထုထည် တိုးမြှင့်ခြင်း (Mass booster)';
$ec_lang['lpn_source_type_setpoint']='ကန့်သတ်ချက် တိုးမြှင့်ခြင်း (Setpoint booster)';
$ec_lang['lpn_source_type_flowpaced']='စီးဆင်းမှုအလိုက် တိုးမြှင့်ခြင်း (Flow-paced booster)';
$ec_lang['lpn_source_quality']='ရင်းမြစ် အရည်အသွေး';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_quality_tip']='ပမာဏ၏ ပြင်းအား။ mass booster မှလွဲ၍ အမျိုးအစားတိုင်းအတွက် ၎င်းသည် ဆက်တင်များ၊ တွက်ချက်မှု၊ ရေအရည်အသွေး တွင် ဓာတုပစ္စည်းဘေးတွင် အမည်ပေးထားသော ယူနစ်များဖြင့် ပါဝင်ပမာဏဖြစ်သည်။ mass booster အတွက် မိနစ်လျှင် ထုထည်စီးနှုန်းဖြစ်သည်။ အလွတ်ဆိုလျှင် ဓာတုပစ္စည်းရင်းမြစ် မရှိပါ၊ လုပ်ငန်းဆောင်တာအရ 0 နှင့် ညီမျှသည်။';
$ec_lang['lpn_source_pattern']='ရင်းမြစ် ပုံစံ';
$ec_lang['lpn_source_pattern_tip']='run တစ်လျှောက် ဆေးထည့်မှုကို ချိန်ညှိပေးသော အချိန် ပုံစံ၊ တသမတ်တည်း မဟုတ်သော ဆေးထည့်မှုအတွက်။ ပုံစံ မရှိပါက ဆေးထည့်မှုသည် အဆင့်တိုင်းတွင် တူညီသည်ဟု ဆိုလိုသည်။';
$ec_lang['lpn_mixing_model']='ရောနှောမှု မော်ဒယ်';
$ec_lang['lpn_mixing_model_tip']='ဤရေတိုက်ထဲတွင် ရှိပြီးသား ရေသည် ဝင်လာသော ရေနှင့် မည်သို့ ရောနှောသည်ကို ဖော်ပြသော မော်ဒယ်။ Complete mixing သည် ဝင်ရေအားလုံးကို ရေတိုက်ပမာဏတစ်ခုလုံးနှင့် ချက်ချင်း ရောသည်။ Two-compartment mixing သည် ဝင်ပေါက်ဇုန်ကို ဦးစွာဖြည့်ပြီး လျှံရေကို ပင်မဇုန်သို့ ပို့သည်။ FIFO plug flow သည် ရေကို ရောက်ရှိသည့်အစီအစဉ်အတိုင်း ထုတ်ပေးသည်။ LIFO plug flow သည် ၎င်းကို အထပ်လိုက်ထားသဖြင့် နောက်ဆုံးဝင်ရေသည် ပထမဆုံးထွက်ရေ ဖြစ်သည်။ ရွေးချယ်မှုသည် ရေအသက်နှင့် ကျန်ရှိပမာဏကို သက်ရောက်ပြီး ဖိအား သို့မဟုတ် ရေစီးနှုန်းကို မသက်ရောက်ပါ။';
$ec_lang['lpn_mixing_mixed']='အပြည့်အဝ ရောနှောမှု (Complete mixing)';
$ec_lang['lpn_mixing_2comp']='နှစ်ပိုင်း ရောနှောမှု (Two-compartment mixing)';
$ec_lang['lpn_mixing_fifo']='FIFO plug flow';
$ec_lang['lpn_mixing_lifo']='LIFO plug flow';
$ec_lang['lpn_mixing_fraction']='ရောနှောမှု ဆက်စပ်ကိန်း';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mixing_fraction_tip']='ဝင်ပေါက်ဇုန်ကသုံးသော ရေတိုက် ပမာဏ၏ ဝေစုကို 0 နှင့် 1 ကြားတွင် ဖော်ပြသည်။ Two-compartment mixing တစ်ခုတည်းသာ ၎င်းကို သုံးသည်။ ဗလာထားလိုက်ပါက ရေတိုက်တစ်ခုလုံးသည် ဝင်ပေါက်ဇုန် ဖြစ်သွားမည်ဖြစ်ပြီး၊ ၎င်းသည် EPANET က ယူဆထားသည့်အတိုင်း ဖြစ်သည်။';
$ec_lang['lpn_reaction_bulk']='အားလုံးထဲ တုံ့ပြန်မှု ကိန်း';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_bulk_tip']='ရေကိုယ်ထည်အတွင်း တုံ့ပြန်မှု (EPANET အကူအညီကို ကြည့်ပါ)၊ ကိုယ်ပိုင်ကိန်း မရှိသော ပိုက်လိုင်းနှင့် ရေတိုက်တိုင်းအတွက် သုံးသည်။ အနှုတ်ဂဏန်းသည် ဓာတုပစ္စည်းကို ယိုယွင်းစေပြီး အပေါင်းဂဏန်းသည် တိုးစေသည်။ အလွတ်ဆိုလျှင် ရေကိုယ်ထည်တုံ့ပြန်မှု မရှိပါ။';
$ec_lang['lpn_reaction_wall']='နံရံ တုံ့ပြန်မှု ကိန်း';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_wall_tip']='ကိုယ်ပိုင် တန်ဖိုး မကိုင်ဆောင်သော ပိုက်တိုင်းအတွက် အသုံးပြုသော၊ ပိုက်နံရံ၌ ဖြစ်ပေါ်သည့် တုံ့ပြန်မှု။ အနုတ်ဂဏန်းသည် ဓာတုပစ္စည်းကို ယိုယွင်းစေသည်။ တင်သွင်းထားသော EPANET ဖိုင်တစ်ခုက အခြားအဆင့်ကို ဖော်ပြထားခြင်း မရှိလျှင်၊ တုံ့ပြန်မှုသည် ပထမအဆင့် ဖြစ်ပြီး၊ ကိန်းသည် ပရောဂျက် အလျားယူနစ်ဖြင့် ရေးထားသော တစ်နေ့လျှင် အလျား ဖြစ်သည်။ ဗလာထားသော ဘောက်စ်သည် နံရံ တုံ့ပြန်မှု မရှိကြောင်း ဆိုလိုသည်။';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_pipe_tip']='ဤပိုက်တစ်ခုတည်း ကိုယ်တိုင်။ ဗလာထားလိုက်ပါက ဤပိုက်သည် ဆက်တင်များ၊ ရေအရည်အသွေး အောက်ရှိ ကွန်ရက်တစ်ခုလုံးအတွက် သတ်မှတ်ထားသော ကိန်းကို သုံးသည်။';
// The tank's own coefficient. EPANET's Tank properties call it exactly this, and the popup it
// stands in is a tank's, so the word "tank" would only be said twice.
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_tank_tip']='ဤရေတိုက်ထဲရှိ ရေ၏ တုံ့ပြန်မှု၊ 1/day နှုန်းအဖြစ်။ အနှုတ်ဂဏန်းသည် ဓာတုပစ္စည်းကို ယိုယွင်းစေပြီး အပေါင်းဂဏန်းသည် တိုးစေသည်။ ရေသည် ရေတိုက်ထဲတွင် မည်သည့်ပိုက်ထက်မဆို ပိုကြာစွာ နေသဖြင့် ကျန်ရှိပမာဏ ဆုံးရှုံးသည့်နေရာ ဖြစ်လေ့ရှိသည်။ အလွတ်ထားလျှင် ဆက်တင်များ၊ တွက်ချက်မှု၊ ရေအရည်အသွေး အောက်တွင် ကွန်ရက်တစ်ခုလုံးအတွက် သတ်မှတ်ထားသော ရေကိုယ်ထည်တုံ့ပြန်မှုကိန်းကို သုံးသည်။';
// Three column headings, in tables whose tab already says what the parts are. Column width is king,
// so each drops the word "coefficient" that the popup label carries in full.
$ec_lang['lpn_reaction_bulk_short']='အားလုံးထဲ တုံ့ပြန်မှု';
$ec_lang['lpn_reaction_wall_short']='နံရံ တုံ့ပြန်မှု';
$ec_lang['lpn_reaction_tank_short']='တုံ့ပြန်မှု';
// The two unit words the coefficient labels are built from. Translatable, because the abbreviation
// for a day is not the same word everywhere.
$ec_lang['lpn_reaction_per_day']='1/ရက်';
$ec_lang['lpn_reaction_day']='ရက်';
// **THE FIVE A FILE COULD STATE AND NOTHING COULD SHOW** (Task 593). Net2 and Net3 both state all
// five; they parsed, round-tripped and reached the engine all along, and only the reader was
// missing. **Each tip says what the number DOES to the coefficients rather than restating the
// label**, because every one of these changes what a coefficient MEANS rather than scaling it --
// which is the whole reason the roadmap called a bare row worse than no row.
$ec_lang['lpn_reaction_order_bulk']='အားလုံးထဲ တုံ့ပြန်မှု အဆင့်';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_order_bulk_tip']='ရေ၏ ကိုယ်ထည်အတွင်း တုံ့ပြန်မှုအတွက် ပြင်းအား (concentration) ကို ချီးမြှင့်သည့် ထပ်ကိန်း (exponent)။ အစစ်ဂဏန်း မည်သည့်တန်ဖိုးမဆို ခွင့်ပြုသည်။ 1 သည် ပုံမှန်တန်ဖိုးဖြစ်ပြီး ကလိုရင်း ယိုယွင်းမှု မော်ဒယ်တင်ခြင်း အများစုတွင် သုံးသည်။ 0 က ဓာတုပစ္စည်း မည်မျှရှိသည်နှင့် မသက်ဆိုင်ဘဲ နှုန်းကို ထားရှိစေသည်။';
$ec_lang['lpn_reaction_order_tank']='ရေတိုက် တုံ့ပြန်မှု အဆင့်';
// **TANK REACTION ORDER EXISTS, AND THE TIP NOW SAYS WHERE** (Tom, 2026-09-07:
// "I am not finding that there is such a thing as tank reaction order. Please investigate."). It is
// EPANET's own `ORDER TANK` line in `[REACTIONS]`, and `EN_TANKORDER` in the toolkit; what it is
// missing is a box in EPANET's own interface, which is why looking for it there finds nothing. The
// tip carried a byte-identical copy of the BULK order tip until 2026-09-08, so it also never said
// what makes a tank order a separate number from a bulk one.
//
// The EPANET mention earns its place under the 2026-09-06 rule: a reader standing on this row who
// went looking for it in EPANET and did not find it is experiencing exactly that right now.
$ec_lang['lpn_reaction_order_tank_tip']='ရေတိုက်ထဲရှိ ရေ၏ တုံ့ပြန်မှုအတွက် ပါဝင်ပမာဏကို တင်ပေးသော ထပ်ကိန်း၊ ရေတိုက်သည် ပိုက်လိုင်းများနှင့် မတူသော အဆင့်ဖြင့် တုံ့ပြန်နိုင်စေရန် ရေကိုယ်ထည်တုံ့ပြန်မှုအဆင့်နှင့် သီးခြားထားသည်။ ကိန်းစစ်ဂဏန်း မည်သည့်တန်ဖိုးမဆို ရပြီး 1 သည် ပုံမှန်ဖြစ်သည်။ EPANET သည် ဖိုင်ထဲတွင် ORDER TANK ဟု ဖော်ပြပြီး EPANET အင်တာဖေ့စ်တွင် ထည့်သွင်းရန် မရှိပါ။';
$ec_lang['lpn_reaction_order_wall']='နံရံ တုံ့ပြန်မှု အဆင့်';
// Edited by TGH 2026-09-07
// R-324: "Our Wall reaction order tip is wrong. We need to say '1 means that the wall reaction is
// dependent on the concentration in the bulk flow. 0 means it is not.'" His exact words.
$ec_lang['lpn_reaction_order_wall_tip']='1 ဆိုသည်မှာ ပေးထားသော ကိန်း(များ)အတိုင်း နံရံတုံ့ပြန်မှု ဖြစ်ပေါ်သည်ဟု ဆိုလိုသည်။ 0 ဆိုသည်မှာ မဖြစ်ပေါ်ပါ။ ၎င်းသည် ဖွင့်/ပိတ် ခလုတ်တစ်ခု ဖြစ်သည်။ ပုံမှန်တန်ဖိုးမှာ 1 ဖြစ်သည်။';
$ec_lang['lpn_reaction_order_zero']='0၊ သုည အဆင့်';
$ec_lang['lpn_reaction_order_first']='1၊ ပထမ အဆင့်';
// **EPANET'S OWN HELP SAYS "Limiting Concentration"** (Tom, 2026-09-08, having checked it:
// *"Purge 'potential' from this subject."*). Three translators independently rendered the old
// English as a concentration, against the words in front of them, which is what sent him to the
// help. `Limiting Potential` is still the KEYWORD in an EPANET file's [REACTIONS] section and is
// still written and read verbatim there; this is the label a person reads.
$ec_lang['lpn_reaction_limiting']='ကန့်သတ် စွမ်းရည်';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_limiting_tip']='ဓာတုပစ္စည်းသည် သုညသို့ ယိုယွင်းသွားခြင်း (သို့) အဆုံးမရှိ တိုးပွားသွားခြင်းအစား ရွေ့လျားသွားသည့် ပြင်းအားတစ်ခု။ ရေသည် ၎င်းအနီးသို့ ရောက်လာသည်နှင့်အမျှ တုံ့ပြန်မှုသည် နှေးလာပြီး ထိုနေရာတွင် ရပ်တန့်သွားသည်။ တသမတ်တည်း ယူနစ်များကို သုံးပါ။ ဗလာထားပါက ကန့်သတ်ချက် မရှိပါ။';
$ec_lang['lpn_reaction_rough_corr']='ကြမ်းတမ်းမှု ဆက်စပ်ချက်';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_rough_corr_tip']='နံရံတုံ့ပြန်မှုကိန်းကို ပိုက်လိုင်းတစ်ခုစီ၏ ကြမ်းတမ်းမှုနှင့် ဆက်စပ်သော ကိန်း၊ ထို့ကြောင့် ပိုကြမ်းသော ပိုက်သည် ပိုမြန်စွာ တုံ့ပြန်သည်။ သတ်မှတ်ထားလျှင် ပိုက်တစ်ခုစီအတွက် နံရံကိန်းကို ၎င်း၏ကြမ်းတမ်းမှုမှ တွက်ပြီး အထက်ရှိ တစ်ခုတည်းသော နံရံကိန်းကို မသုံးပါ။ အလွတ်ဆိုလျှင် မသုံးပါ။';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_note']='ဤစာမျက်နှာသည် ကိုယ်ပိုင် တုံ့ပြန်မှု ကိန်း တစ်ခုမျှ မပေးပါ။ ၎င်းအတွက် စံသတ်မှတ်ထားသော စမ်းသပ်မှု မရှိသကဲ့သို့၊ ထုတ်ဝေထားသော လက်တွေ့ကွင်းဆင်း တန်ဖိုးများသည် ရေအမျိုးအစားတူညီသော်လည်း ဆယ်ဆအထိ ကွာခြားနိုင်သောကြောင့်၊ ဤနေရာတွင် ပေးသော ဂဏန်းတစ်ခုကို အကြံပြုချက်တစ်ခုအဖြစ် ဖတ်မှတ်ပါလိမ့်မည်။ သင်ကိုယ်တိုင် တိုင်းတာထားသော (သို့) ကိုးကားနိုင်သော တန်ဖိုးတစ်ခုကို ထည့်ပါ၊ (သို့) မတုံ့ပြန်သော ဓာတုပစ္စည်းတစ်ခုအတွက် ဘောက်စ်များကို ဗလာထားပါ။';
// **PUMP ENERGY AND COST** (ROADMAP Task 566, dev/pump-energy.md). EPANET's own words: efficiency,
// price, demand charge, energy pattern. The one section of this page whose answer is money, so the
// wording has to be careful in two places: there is no default price and the note says why, and the
// currency is a LABEL the user types, never a unit this page converts.
$ec_lang['lpn_settings_energy']='စွမ်းအင်';
// The Reports fly-out (Tom, 2026-09-04). The parent says "report" once, so no row under it has to;
// the BOX titles still name the objects themselves, which is why lpn_energy_title and
// lpn_time_run_report keep the word and lpn_energy_menu and lpn_reports_epanet do not.
$ec_lang['lpn_reports_menu']='အစီရင်ခံစာများ';
// Edited by TGH 2026-09-07
// Row label only (the box title is lpn_time_run_report). Tom, 2026-10-07: no row carries '(EPANET)';
// the tips say where a report comes from. Run is EPANET's verbatim report.
$ec_lang['lpn_reports_epanet']='လည်ပတ်မှု';
$ec_lang['lpn_energy_title']='ရေတင်စက် စွမ်းအင် အစီရင်ခံစာ';
$ec_lang['lpn_energy_menu']='ရေတင်စက် စွမ်းအင်';
$ec_lang['lpn_energy_efficiency']='ရေတင်စက် ထိရောက်မှု (ရာခိုင်နှုန်း)';
$ec_lang['lpn_energy_efficiency_tip']='ထိရောက်မှုကွေးမျဉ်း မရှိသော ရေတင်စက်တိုင်းအတွက် သုံးသည့် ဝါယာမှရေအထိ ထိရောက်မှု။ တန်ဖိုး မဖော်ပြထားလျှင် EPANET သည် ၇၅ ရာခိုင်နှုန်းကို သုံးသည်။';
$ec_lang['lpn_energy_price']='ပါဝါ ဈေးနှုန်း';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_tip']='ကီလိုဝပ်နာရီတစ်ခု၏ ကုန်ကျစရိတ်။ ကိုယ်ပိုင်ဈေးနှုန်း မရှိသော ရေတင်စက်တိုင်းတွင် သက်ရောက်သည်။ အလွတ်ထားလျှင် 0 ဖြစ်သည်။';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_pump_price_tip']='ဤရေတင်စက်တွင် ကီလိုဝပ်နာရီတစ်ခု၏ ကုန်ကျစရိတ်။ အလွတ်ထားလျှင် ဆက်တင်များ၊ စွမ်းအင်အောက်တွင် ကွန်ရက်တစ်ခုလုံးအတွက် သတ်မှတ်ထားသော ဈေးနှုန်းကို သုံးသည်။';
$ec_lang['lpn_energy_price_pattern']='ဈေးနှုန်း ပုံစံ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_pattern_tip']='ပုံစံ အဆင့်တိုင်းတွင် ဈေးနှုန်းကို မြှောက်ပေးသော ပုံစံတစ်ခု၊ အလုပ်များချိန်မဟုတ်သော နှုန်းထားတစ်ခုကို ဖော်ပြသည့်နည်း ဖြစ်သည်။ run တစ်လျှောက် ဈေးနှုန်းတစ်ခုတည်းအတွက် ဗလာထားပါ။';
$ec_lang['lpn_energy_demand_charge']='အမြင့်ဆုံး လိုအင် ကုန်ကျစရိတ်';
$ec_lang['lpn_energy_demand_charge_tip']='ရေတင်စက်များ လိုအပ်သော အမြင့်ဆုံးဝန်အတွက် kW တစ်ခုလျှင်';
$ec_lang['lpn_energy_currency']='ငွေကြေး';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_currency_tip']='ကုန်ကျစရိတ်တန်ဖိုးတိုင်း၏ဘေးတွင် ပုံနှိပ်သော စာသား။ ၎င်းသည် အညွှန်းသာဖြစ်သည်၊ ငွေကြေးတစ်မျိုးတည်းကို တစ်လျှောက်လုံး သုံးပါ။';
$ec_lang['lpn_energy_kwh']='kWh';
$ec_lang['lpn_energy_kw']='kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_note']='ဤစာမျက်နှာသည် ကိုယ်ပိုင် ဈေးနှုန်း တစ်ခုမျှ မပေးပါ။ ပါဝါ ကုန်ကျစရိတ်သည် ဌာန၊ နိုင်ငံ၊ အချိန်နှင့် နှစ်ပေါ် မူတည်သောကြောင့်၊ ဤနေရာတွင် ပေးသော ဂဏန်းတစ်ခုကို အကြံပြုချက်တစ်ခုအဖြစ် ဖတ်မှတ်ပါလိမ့်မည်။ သင့်ကိုယ်ပိုင် နှုန်းထားမှ ဈေးနှုန်းကို ထည့်ပါ။';
$ec_lang['lpn_energy_needs_run']='ရေတင်စက် စွမ်းအင်သည် run တစ်လျှောက် ပေါင်းစည်းထားသော ပါဝါ ဖြစ်သောကြောင့်၊ EPANET အင်ဂျင်နှင့် စုစုပေါင်း run အချိန် ပါဝင်သော အချိန်ကာလ အတုယူတွက်ချက်မှု လိုအပ်သည်။ ဆက်တင်များ၊ တွက်ချက်မှု၊ အချိန် တွင် စုစုပေါင်း လည်ပတ်ချိန် ကို သတ်မှတ်ပြီး၊ တွက်ချက်ရန် ခလုတ်ကို နှိပ်ပါ၊ ထို့နောက် ရေ၊ အစီရင်ခံစာများ၊ ရေတင်စက် စွမ်းအင် ကို ဖွင့်ပါ။';
$ec_lang['lpn_energy_no_pumps']='ဤကွန်ရက်တွင် ရေတင်စက် မရှိသောကြောင့်၊ ပါဝါ ဆွဲသုံးနေသည့်အရာ မရှိပါ။';

// ---- The scenario comparison (the planning engineer's wish-list row 2) ------------------------
// One row per scenario, solved from a copy. The two column headings this borrows rather than
// re-keying are lpn_scenario_label and lpn_scenario_overrides, which already name the same two
// things in the scenario menu.
$ec_lang['lpn_scncmp_title']='အခြေအနေ နှိုင်းယှဉ်ချက်';
$ec_lang['lpn_scncmp_menu_tip']='အခြေအနေတစ်ခုစီ၏ ကိုယ်ပိုင်တန်ဖိုး အရေအတွက်၊ အနိမ့်ဆုံး ဖိအားနှင့် အမြင့်ဆုံး ရေအလျင်နှုန်း ပါသော အခြေအနေများ ဇယားနှင့် စာရင်းဇယားသို့ ကူးယူနိုင်သော အစိတ်အပိုင်းအလိုက် ရလဒ်များ ဇယား';
$ec_lang['lpn_scncmp_running']='အခြေအနေတိုင်းကို ဖြေရှင်းနေသည်…';
$ec_lang['lpn_scncmp_empty']='မည်သည့်အရာမျှ မရေးဆွဲထားသေးသောကြောင့်၊ ဖြေရှင်းရန် မည်သည့်အရာမျှ မရှိပါ။';
$ec_lang['lpn_scncmp_col_maxvelocity']='အမြင့်ဆုံးအလျင်';
$ec_lang['lpn_scncmp_same']='အခြေအနေတိုင်းတွင် တူညီသည်';
$ec_lang['lpn_scncmp_period_note']='အခြေအနေတစ်ခုတွင် စုစုပေါင်း လည်ပတ်ချိန် ရှိလျှင် ၎င်း၏ အနိမ့်ဆုံးဖိအားနှင့် အမြင့်ဆုံးရေအလျင်နှုန်းသည် ပြထားသောအချိန်တွင် ကွန်ရက်တစ်ခုလုံး၏ အစွန်းတန်ဖိုးများ ဖြစ်သည်။';
$ec_lang['lpn_scncmp_current']='(ယခုဖွင့်ထားသည်)';
$ec_lang['lpn_scncmp_note']='အခြေအနေတိုင်းကို ပုံကြမ်း၏ မိတ္တူတစ်စောင်မှ ဖြေရှင်းသည်။ ဤနေရာရှိ မည်သည့်အရာမျှ ပရောဂျက်ကို မပြောင်းလဲစေပါ၊ သင်အလုပ်လုပ်နေသော အခြေအနေကိုလည်း ယခင်အတိုင်းပင် ချန်ထားသည်။';
$ec_lang['lpn_energy_over']='{time} ၏ အချိန်ကာလ အတုယူတွက်ချက်မှုအတွက်';
$ec_lang['lpn_energy_col_pump']='ရေတင်စက်';
$ec_lang['lpn_energy_col_running']='run ၏ %';
$ec_lang['lpn_energy_col_effic']='ထိရောက်မှု';
$ec_lang['lpn_energy_col_avg_kw']='ပျမ်းမျှ kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_col_avg_kw_tip']='ဤရေတင်စက် လည်ပတ်နေစဉ် သုံးသော ပျမ်းမျှ ပါဝါ။ အလုပ်မလုပ်သော ကာလများကို ပျမ်းမျှမတွက်ထားသောကြောင့်၊ အချိန်ကာလ အတုယူတွက်ချက်မှု အများစုတွင် အလုပ်မလုပ်ခဲ့သော ရေတင်စက်တစ်ခုသည်လည်း ၎င်း လည်ပတ်စဉ် သုံးခဲ့သော ပါဝါကို ဖော်ပြသေးသည်။';
$ec_lang['lpn_energy_col_peak_kw']='အမြင့်ဆုံး kW';
$ec_lang['lpn_energy_col_cost']='ကုန်ကျစရိတ်';
$ec_lang['lpn_energy_total_kwh']='သုံးစွဲခဲ့သော စွမ်းအင်';
$ec_lang['lpn_energy_total_energy_cost']='စွမ်းအင် ကုန်ကျစရိတ်';
$ec_lang['lpn_energy_peak_kw']='အမြင့်ဆုံး ပါဝါ သုံးစွဲမှု';
$ec_lang['lpn_energy_total_demand_charge']='အမြင့်ဆုံး လိုအင် ကုန်ကျစရိတ်';
$ec_lang['lpn_energy_total_cost']='စုစုပေါင်း ကုန်ကျစရိတ်';

// ---- The Status report (ROADMAP Task 716) and the Full report (ROADMAP Task 715) --------------
// EPANET's own Report menu, Status and Full: Status lists what changed over an extended period
// simulation, in time order; Full lists every node and every link at every reporting time step.
// Both read the run's own frames (js/lpn-time.js), so neither is a second computation.
// **THE ROW AND THE BOX TITLE BOTH SAY "Status changes"** (Tom, 2026-10-07), so menu and box agree.
$ec_lang['lpn_reports_status']='အနေအထား ပြောင်းလဲမှုများ';
$ec_lang['lpn_reports_status_tip']='နောက်ဆုံး extended period simulation ၏ EPANET အချိန်အဆင့်များမှ ဖတ်ထားသော အနေအထားပြောင်းလဲမှုများ၏ အချိန်စဉ်ဇယား - ရေတင်စက်များနှင့် ဗားလ်များ ဖွင့်ခြင်း သို့မဟုတ် ပိတ်ခြင်း၊ ရေတိုက်များ ပြည့်ခြင်း၊ ကုန်ခြင်း၊ ပြည့်သွားခြင်း သို့မဟုတ် ခန်းခြောက်ခြင်း၊ ပြီးပြည့်စုံစွာ converge မဖြစ်သော အဆင့်များ။';
$ec_lang['lpn_status_title']='အနေအထား ပြောင်းလဲမှုများ';
$ec_lang['lpn_status_needs_run']='အနေအထားအစီရင်ခံစာသည် extended period simulation အတွင်း ပြောင်းလဲသည်များကို စာရင်းပြသည်။ ဆက်တင်များ၊ တွက်ချက်မှု၊ အချိန် တွင် စုစုပေါင်း လည်ပတ်ချိန် သတ်မှတ်ပြီး တွက်ချက်ရန် ကို နှိပ်ကာ ရေ၊ အစီရင်ခံစာများ၊ အနေအထား ပြောင်းလဲမှုများ ကို ဖွင့်ပါ။';
$ec_lang['lpn_status_empty']='ဤ run အတွင်း မည်သည့်အနေအထားမျှ မပြောင်းလဲခဲ့ပါ။';
$ec_lang['lpn_status_col_event']='ဖြစ်ရပ်';
$ec_lang['lpn_status_opened']='{type} {id} ယခု ဖွင့်ထားသည်';
$ec_lang['lpn_status_closed']='{type} {id} ယခု ပိတ်ထားသည်';
$ec_lang['lpn_status_filling']='{type} {id} ယခု ရေတက်နေသည်';
$ec_lang['lpn_status_emptying']='{type} {id} ယခု ရေကျနေသည်';
$ec_lang['lpn_status_full']='{type} {id} ယခု ပြည့်နေသည်';
$ec_lang['lpn_status_dry']='{type} {id} ယခု ခန်းခြောက်နေသည်';
$ec_lang['lpn_status_no_converge']='ဤအဆင့်ရှိ ဟိုက်ဒရောလစ် အဖြေသည် အပြည့်အဝ မစုစည်းနိုင်ခဲ့ပါ; ပြထားသော ကိန်းများသည် ၎င်း၏ နောက်ဆုံး ထပ်ခါထပ်ခါ တွက်ချက်မှု ဖြစ်သည်။';
$ec_lang['lpn_status_note']='ဇယားများ panel နှင့် အပြည့်အစုံ အစီရင်ခံစာ တို့ကို ဖတ်ရာ အချိန်ကာလ အတုယူတွက်ချက်မှု run တစ်ခုတည်းမှ ဖတ်ထားသည်။ ပြောင်းလဲမှုတစ်ခုကိုသာ စာရင်းပြုစုထားပြီး၊ အဆင့်တိုင်းကို မဟုတ်ပါ။';

// Same rule as Status above: the row says "Full", the box says "Full report".
$ec_lang['lpn_reports_full']='အပြည့်အစုံ';
$ec_lang['lpn_reports_full_tip']='နောက်ဆုံးလည်ပတ်မှု၏ အစီရင်ခံသည့် အချိန်အဆင့်တိုင်းရှိ node နှင့် link အားလုံး၏ ဇယား';
$ec_lang['lpn_full_title']='အပြည့်အစုံ အစီရင်ခံစာ';
$ec_lang['lpn_full_needs_run']='အပြည့်အစုံ အစီရင်ခံစာသည် အစီရင်ခံချိန်အဆင့်တိုင်းရှိ အမှတ်တိုင်းနှင့် မျဉ်းတိုင်းကို စာရင်းပြသည်။ တွက်ချက်ရန်ကို နှိပ်ပြီး ရေ၊ အစီရင်ခံစာများ၊ အပြည့်အစုံကို ဖွင့်ပါ။';
$ec_lang['lpn_full_note']='အစီရင်ခံချိန်အဆင့်တစ်ခုစီတွင် အမှတ် သို့မဟုတ် မျဉ်းတစ်ခုလျှင် တန်းတစ်ခုစီ၊ ဇယားများ ပင်န်တွင် ပြသော ယူနစ်များဖြင့်။ အမှတ် သို့မဟုတ် မျဉ်းတွင် ထိုပမာဏ မရှိလျှင် ဆဲလ်ကို လွတ်ထားသည်။ ဒေါင်းလုဒ်၊ ကော်ပီ သို့မဟုတ် ပုံနှိပ်ခြင်းတွင် အချိန်အဆင့်အားလုံး ပါသော်လည်း အောက်ပါ ဇယားတွင် တစ်ကြိမ်လျှင် တစ်ခုသာ ပြသည်။';
$ec_lang['lpn_full_step_label']='အချိန် အဆင့်';
$ec_lang['lpn_full_download_csv']='CSV ဒေါင်းလုတ်ချရန်';
$ec_lang['lpn_full_print']='အစီရင်ခံစာ ပရင့်ထုတ်ရန်';
$ec_lang['lpn_full_col_time']='အချိန် (hr)';
$ec_lang['lpn_full_col_type']='အမျိုးအစား';
$ec_lang['lpn_heading_unit']='{label} ({unit})';
$ec_lang['lpn_result_concentration_short']='ပါဝင်ပမာဏ';
$ec_lang['lpn_quality_named_concentration_short']='{chemical} ပါဝင်ပမာဏ';
$ec_lang['lpn_full_row_count']='အတန်းများ ({n})။';

// ---- The Calibration report (ROADMAP Task 601) -------------------------------------------------
// EPANET's Report > Calibration and its three tabbed pages, with EPANET's own column names (EPANET
// 2.2 manual, section 9.6). Mean error is EPANET's term for the mean ABSOLUTE difference. "Num obs"
// is EPANET's own column heading, kept short because results columns are narrow.
// lpn_calib_missing: keep in step with feat/profile-file's lpn_profile_file_missing (Task 604), the same sentence.
$ec_lang['lpn_reports_calib']='ချိန်ညှိမှု';
$ec_lang['lpn_reports_calib_tip']='ချိန်ညှိမှု ဖိုင်မှ ကွင်းဆင်း တိုင်းတာထားသော အချက်အလက်များကို နောက်ဆုံး တွက်ချက်မှုနှင့် နှိုင်းယှဉ်ရန် - စာရင်းအင်းများ၊ ဆက်စပ်မှု ပုံနှင့် ပျမ်းမျှတန်ဖိုး နှိုင်းယှဉ်ချက်များ။';
$ec_lang['lpn_calib_title']='ချိန်ညှိမှု အစီရင်ခံစာ';
$ec_lang['lpn_calib_param']='ပါရာမီတာ';
$ec_lang['lpn_calib_param_tip']='ချိန်ညှိမှု ဖိုင်က တိုင်းတာထားသော ပမာဏ။ ပါရာမီတာတစ်ခုစီအတွက် ဖိုင်တစ်ခုကို ထိန်းထားသည်။';
$ec_lang['lpn_calib_load']='ချိန်ညှိမှု ဖိုင် ဖွင့်ရန်…';
$ec_lang['lpn_calib_load_tip']='စာကြောင်းတစ်ကြောင်းစီတွင် တည်နေရာ ID၊ အချိန်နှင့် တိုင်းတာထားသော တန်ဖိုး ပါသည့် စာသားဖိုင်။ အချိန်ကို အတုယူတွက်ချက်မှု စတင်ချိန်မှ စ၍ ဒသမနာရီ (သို့) နာရီ:မိနစ် ဖြင့် တိုင်းသည်။ ဆီမီကိုလံ တစ်ခုက မှတ်ချက်ကို စသည်။ အချိန်နှင့် တန်ဖိုးသာ ပါသော စာကြောင်းသည် ၎င်း၏ အထက်ရှိ တည်နေရာနှင့် သက်ဆိုင်သည်။';
$ec_lang['lpn_calib_none']='ဤပါရာမီတာအတွက် ချိန်ညှိမှု ဖိုင် မဖွင့်ထားပါ။';
$ec_lang['lpn_calib_session']='ချိန်ညှိမှု ဖိုင်ကို ဤအသုံးပြုမှုကာလအတွက်သာ ထိန်းထားသည်။ ပရောဂျက်နှင့်အတူ (သို့) ဤစက်ပေါ်တွင် မသိမ်းဆည်းပါ။';
$ec_lang['lpn_calib_file']='{file} - တိုင်းတာမှုများ ({n}) ၊ တည်နေရာများ ({m})။';
$ec_lang['lpn_calib_units']='ဖိုင်၏ တန်ဖိုးများကို ဤပရောဂျက်၏ ယူနစ်ဖြင့် ဖတ်သည် - {unit}။';
$ec_lang['lpn_calib_missing']='ဖိုင်တွင် အမည်ပါသော်လည်း ဤကွန်ရက်တွင် မရှိသည်များ - {ids}။';
$ec_lang['lpn_calib_missing_count']='တည်နေရာသည် ဤကွန်ရက်တွင် မရှိသောကြောင့် ကျော်ခဲ့သော တိုင်းတာမှုများ - {n}။';
$ec_lang['lpn_calib_bad_lines']='ဖတ်၍မရသောကြောင့် ကျော်ခဲ့သော စာကြောင်းများ - {lines}';
$ec_lang['lpn_calib_outside']='ဤတွက်ချက်မှု အစီရင်ခံသော အချိန်များ၏ ပြင်ပရှိသောကြောင့် ကျော်ခဲ့သော တိုင်းတာမှုများ - {n}။';
$ec_lang['lpn_calib_no_value']='ထိုအချိန်တွင် တွက်ချက်ထားသော တန်ဖိုး မရှိသောကြောင့် ကျော်ခဲ့သော တိုင်းတာမှုများ - {n}။';
$ec_lang['lpn_calib_single']='ဤသည်မှာ အချိန်ကာလတစ်ခုတည်း တွက်ချက်မှုဖြစ်သောကြောင့်၊ ဖိုင်က မည်သည့်အချိန်ကို ပေးထားသည်ဖြစ်စေ တိုင်းတာမှုတိုင်းကို ၎င်း၏ တစ်ခုတည်းသော ရလဒ်နှင့် နှိုင်းယှဉ်သည်။';
$ec_lang['lpn_calib_needs_run']='နှိုင်းယှဉ်ရန် ရလဒ်များ မရှိသေးပါ။ ကွန်ရက်ကို တွက်ချက်ပြီးသည်နှင့် အစီရင်ခံစာ ပြည့်စုံလာမည်။';
$ec_lang['lpn_calib_no_pairs']='နှိုင်းယှဉ်နိုင်သော တိုင်းတာမှု မရှိသောကြောင့် ဆွဲရန် မည်သည့်အရာမျှ မရှိပါ။';
$ec_lang['lpn_calib_tab_stats']='စာရင်းအင်းများ';
$ec_lang['lpn_calib_tab_corr']='ဆက်စပ်မှု ပုံ';
$ec_lang['lpn_calib_tab_means']='ပျမ်းမျှတန်ဖိုး နှိုင်းယှဉ်ချက်များ';
$ec_lang['lpn_calib_col_location']='တည်နေရာ';
$ec_lang['lpn_calib_col_n']='တိုင်းတာမှု အရေအတွက်';
$ec_lang['lpn_calib_col_obs_mean']='တိုင်းတာထားသော ပျမ်းမျှ';
$ec_lang['lpn_calib_col_sim_mean']='တွက်ချက်ထားသော ပျမ်းမျှ';
$ec_lang['lpn_calib_col_mean_err']='ပျမ်းမျှ အမှား';
$ec_lang['lpn_calib_col_mean_err_tip']='တိုင်းတာထားသော တန်ဖိုးတစ်ခုစီနှင့် ထိုအချိန်တူရှိ တွက်ချက်ထားသော တန်ဖိုးတို့အကြား ပကတိ ကွာခြားချက်များ၏ ပျမ်းမျှ။';
$ec_lang['lpn_calib_col_rms_err']='RMS အမှား';
$ec_lang['lpn_calib_col_rms_err_tip']='ပျမ်းမျှ ကိန်းနှစ်ထပ်၏ နှစ်ထပ်ကိန်းရင်း အမှား - တိုင်းတာထားသော တန်ဖိုးနှင့် တွက်ချက်ထားသော တန်ဖိုးတို့၏ ကွာခြားချက်များကို နှစ်ထပ်ကိန်းတင်ပြီး ပျမ်းမျှယူကာ ရလဒ်၏ နှစ်ထပ်ကိန်းရင်းကို ယူခြင်း။';
$ec_lang['lpn_calib_network']='ကွန်ရက်';
$ec_lang['lpn_calib_corr_means']='ပျမ်းမျှတန်ဖိုးများ အကြား ဆက်စပ်မှု - {r}';
$ec_lang['lpn_calib_corr_none']='ပျမ်းမျှတန်ဖိုးများ အကြား ဆက်စပ်မှု - ပျမ်းမျှတန်ဖိုး ကွဲပြားသော တည်နေရာ အနည်းဆုံး နှစ်ခု လိုအပ်သည်။';
$ec_lang['lpn_calib_axis_obs']='တိုင်းတာထားသည် - {q}';
$ec_lang['lpn_calib_axis_sim']='တွက်ချက်ထားသည် - {q}';
$ec_lang['lpn_calib_observed']='တိုင်းတာထားသည်';
$ec_lang['lpn_calib_computed']='တွက်ချက်ထားသည်';
$ec_lang['lpn_calib_point']='{id}၊ {time} - တိုင်းတာထားသည် {o}၊ တွက်ချက်ထားသည် {s}';
$ec_lang['lpn_calib_corr_note']='အမှတ်တစ်ခုစီသည် တိုင်းတာမှု တစ်ခုစီဖြစ်သည်။ အမှတ်များ ထောင့်ဖြတ်မျဉ်းနှင့် ပိုနီးလေ၊ တွက်ချက်ထားသော တန်ဖိုးများသည် တိုင်းတာထားသော တန်ဖိုးများနှင့် ပိုကိုက်ညီလေ ဖြစ်သည်။';
$ec_lang['lpn_calib_ts_point']='{id} တွင် တိုင်းတာထားသည်၊ {time} - {v}';
$ec_lang['lpn_calib_ts_note']='စက်ဝိုင်းကွင်းများသည် ချိန်ညှိမှု ဖိုင်မှ တိုင်းတာထားသော တန်ဖိုးများ ဖြစ်သည်။';
$ec_lang['lpn_energy_no_price']='ပါဝါ ဈေးနှုန်း မဖော်ပြထားသောကြောင့်၊ ဤနေရာရှိ ကုန်ကျစရိတ်တိုင်းသည် သုည ဖြစ်သည်။ ဆက်တင်များ၊ စွမ်းအင် အောက်တွင် တစ်ခု သတ်မှတ်ပါ။';
// The sibling of the line above, and the difference between them is the whole of Task 581: a file
// that states a price of zero is not a file that states no price, and the report must not say the
// second when the document says the first. All three EPA reference networks state zero.
$ec_lang['lpn_energy_price_zero']='ဤကွန်ရက်သည် ဈေးနှုန်း သုညဟု ဖော်ပြထားသောကြောင့်၊ ဤနေရာရှိ ကုန်ကျစရိတ်တိုင်းသည် သုည ဖြစ်သည်။ ဆက်တင်များ၊ စွမ်းအင် အောက်တွင် ပြောင်းပါ။';
$ec_lang['lpn_energy_curve_note']='ဤရေတင်စက်များသည် အမှတ်မပါသော ထိရောက်မှု ကွေးမျဉ်းကို ရည်ညွှန်းသည် - {ids}။ ၎င်းတို့သည် ကွန်ရက်တစ်ခုလုံးအတွက် သတ်မှတ်ထားသော ထိရောက်မှုဖြင့် လည်ပတ်ခဲ့သည်။';
// The Labels lists' two narrowest column headings, which are a column three characters wide each.
// The decimals column is headed by an EXAMPLE of what it does -- and the example is translatable
// because the DECIMAL SEPARATOR is a locale fact (Tom, 2026-08-18: "We could translate to '0,000'
// where needed"), not punctuation to copy. Write your own locale's separator; keep three decimals.
// "Drop" heads the priority column (Task 445): the number says the order values and labels are
// given up in, and the term of art, Priority, lives in the heading's own tip. It replaced an icon,
// so it must stay about as short as one -- a heading that needs a wider box is the wrong word.
$ec_lang['lpn_labels_col_decimals_example']='0.000';
$ec_lang['lpn_labels_col_drop']='ချန်ရန်';

// ---- Task 441 follow-up: the two symbology groups each carry a colour scheme -----------------
// A third sub-heading over the two controls that are about a node label and a link label alike.
// "Node and link" rather than "Both": it names the two things, which survives translation into a
// language with no single word for the pair.
$ec_lang['lpn_settings_sym_all']='အမှတ်နှင့် မျဉ်း';
// THE RANGE ALLOCATION MODES, which decide where one colour stops and the next begins. Named for
// what they DO to the numbers, in the vocabulary QGIS, ArcGIS and every GIS textbook already use --
// a translator should reach for their own discipline's standard term rather than a literal
// rendering. Two carry the method's own proper name in brackets (Jenks is a person); keep it.
// "Pressure" is not an algorithm at all: it is a set of thresholds out of a design standard, and it
// is offered only while pressure is the quantity being coloured.
$ec_lang['lpn_color_mode_equal']='ညီမျှသော အကွာအဝေး';
$ec_lang['lpn_color_mode_quantile']='Quantile (အရေအတွက် ညီမျှ)';
$ec_lang['lpn_color_mode_jenks']='သဘာဝ ပိုင်းခြားမှု (Jenks)';
$ec_lang['lpn_color_mode_stddev']='စံသွေဖည်မှု';
$ec_lang['lpn_color_mode_pretty']='လှပသော (ဂဏန်းလုံး)';
$ec_lang['lpn_color_mode_log']='လော်ဂရစ်သမ်';
$ec_lang['lpn_color_mode_manual']='ကိုယ်တိုင် သတ်မှတ်ရန်';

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
$ec_lang['lpn_library_menu']='စာရင်းများ';
// The three section names. Each is the word EPANET's own input file uses for the section, because
// that is the word every water-network user and every tutorial already has -- see the note in
// dev/scripts/glossary.json about deferring to a discipline's standard term.
$ec_lang['lpn_library_patterns']='ပုံစံများ';
// **THE SYNONYMS ARE TOM'S OWN, GIVEN 2026-08-24**, which is the written permission this array
// requires. "Pattern" is the discipline's standard term and stays the label; the payload exists so
// a translator who cannot recover the concept from that one word has the shape of it.
//
// "Run" was on his list and he struck it the same day, on the collision: this page's Run is the
// button that plays an extended-period simulation back, so a translator reaching for their word for
// a program run would have named the wrong thing. Tom: *"Yes. It's not the best term."*
$ec_lang['lpn_library_patterns_tip']='ပုံစံတစ်ခုသည် ထပ်ခါထပ်ခါ ဖြစ်နေသော မြှောက်ကိန်း စာရင်းတစ်ခု ဖြစ်သည်။ တစ်ခုစီသည် ပုံစံ အချိန်ခြေလှမ်း တစ်ခုအတွက် အသုံးပြုသဖြင့်၊ တစ်နာရီ ခြေလှမ်းဖြင့် ဂဏန်း 24 လုံးသည် ထပ်ခါထပ်ခါ ဖြစ်နေသော တစ်နေ့တာ ဖြစ်လာသည်။ 1.5 မြှောက်ကိန်းရှိသော လိုအင် 10 သည် ထိုအခိုက်အတန့်တွင် 15 ဖြစ်သည်။';
$ec_lang['lpn_library_curves']='မျဉ်းကွေးများ';
$ec_lang['lpn_library_curves_tip']='ရေတင်စက်၏ ဖိမြင့်ဆင့် သို့မဟုတ် ထိရောက်မှု နှင့် ရေစီးနှုန်း၊ ဗားလ်ဆုံးရှုံးမှု နှင့် ရေစီးနှုန်း၊ သို့မဟုတ် ရေတိုက်ပမာဏ နှင့် ရေအနက်';
// **CURVES IS AN EDITOR** (Task 586). It was a read-only report about pumps until the curves became
// document objects of their own, and the note said so; it now says what the box does and where a
// curve is pointed at an element from.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curves_note']='ကွေးမျဉ်းများကို ရေတင်စက်များနှင့် ဗားလ်များတွင် တွဲထားသည်။ ရေတင်စက် ဖိမြင့်ဆင့် ကွေးမျဉ်းအတွက်၊ run သည် ပြထားသည့်အတိုင်း အမှတ်များကို ဖြတ်၍ ကိုက်ညီအောင်ဆွဲထားသော ကွေးမျဉ်းကို အသုံးပြုသည်; အခြားအမျိုးအစားတိုင်းအတွက်မူ ပြထားသည့်အတိုင်း အမှတ်များကို တည့်တည့်မျဉ်းများဖြင့် ချိတ်ဆက်သည်။';
$ec_lang['lpn_library_curve_add']='ကွေးမျဉ်း ထည့်ရန်';
// **THE HEADER READS LIKE EPANET'S OWN CURVE EDITOR** (Tom, 2026-09-05: *"Just to be parallel with
// EPANET, put pump ID (with new ID label above it) and Description on row/line 1 and Type selector
// and Equation (for pump head) on row/line 2."*). EPANET calls the control "Curve Type", so that is
// what it is called here; `lpn_library_curve_type_tip` above stays as its tip, where the longer sentence
// belongs.
$ec_lang['lpn_library_curve_type']='ကွေးမျဉ်း အမျိုးအစား';
// **THE FIT, WRITTEN OUT, AND IT IS DERIVED AND STORED NOWHERE.** EPANET's curve editor prints the
// fitted equation under the type; this one prints the same thing for a pump head curve and nothing
// at all for a kind that has no equation, because a placeholder there would be a promise of an
// answer that does not exist.
$ec_lang['lpn_library_curve_equation']='ညီမျှခြင်း';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curve_equation_tip']='အမှတ်များကို ဖြတ်၍ ကိုက်ညီအောင်ဆွဲထားသော ကွေးမျဉ်းနှင့် အောက်ပါ ဇယားပေါ်တွင် ဆွဲထားသော မျဉ်း။ ၎င်းကို ပြသတိုင်း အမှတ်များမှ ပြန်လည် တွက်ချက်ပြီး၊ မည်သည့်အခါမျှ မသိမ်းဆည်းထားပါ။ ၎င်း၏ ဂဏန်းများသည် အထက်ရှိ ဇယားပြသည့် ယူနစ်များ ဖြစ်သည်။ တွင်ပါ ဖြေရှင်းစက်သည် ဤညီမျှခြင်းအပေါ် အခြေခံ run လုပ်ပြီး; EPANET အင်ဂျင်ကမူ အမှတ်များကိုယ်တိုင်ကို ဖတ်သည်။';
// **NOW A GRID, SO THIS SENTENCE IS ABOUT PASTING INTO ONE** (Tom, 2026-09-05: *"The line given is
// worse than EPANET, and it really can't take a spreadsheet paste."*). Shown once under the section
// heading rather than once per curve, so it is a note and no longer a tip.
$ec_lang['lpn_library_curve_values_tip']='spreadsheet ရှိ ကော်လံတစ်ခု သို့မဟုတ် နှစ်ခုကို ရွေးပြီး ကူး၍ ပထမပစ်မှတ်ကွက်ထဲသို့ ကူးထည့်ပါ။ လိုအပ်သလို အတန်းများ ထပ်ထည့်သည်။ ကွေးမျဉ်းအမည်အပါအဝင် EPANET ဖိုင်မှ တိုက်ရိုက်ကူးထားသော လိုင်းများကိုလည်း ကူးထည့်နိုင်သည်။';
// EPANET states a curve's description in the comment above its rows, and this page has read it and
// written it back since Task 586 without showing it to anybody.
$ec_lang['lpn_library_curve_remove_point']='ဤအမှတ်ကို ဖယ်ရှားရန်';
// The OUT direction of ROADMAP Task 186: two columns, tab separated, ready to paste into a
// spreadsheet. The prompt is what a browser that refuses the clipboard gets instead.
$ec_lang['lpn_library_curve_copy']='အမှတ်များ ကူးယူရန်';
$ec_lang['lpn_library_curve_copy_tip']='အမှတ်တိုင်းကို ကော်လံနှစ်ခုအဖြစ် ကူးယူပါ၊ spreadsheet ထဲသို့ ကူးထည့်ရန် အသင့်ဖြစ်သည်။';
$ec_lang['lpn_library_curve_copy_manual']='ဤအမှတ်များကို ကူးယူရန်';
$ec_lang['lpn_library_curve_used_by']='ဤကွေးမျဉ်းကို အသုံးပြုနေသော အစိတ်အပိုင်းများ';
$ec_lang['lpn_library_curve_unused']='ဤကွေးမျဉ်းကို မည်သည့်အရာမျှ မသုံးပါ။';
// **A CURVE IN USE IS NOT DELETED.** A junction with no pattern still has a steady demand, so
// clearing a pattern reference is harmless; a pump with no curve is a lossless connection, so the
// same gesture would quietly turn a pumped system into an open one. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_curve_in_use']='ဤကွေးမျဉ်းကို အသုံးပြုသော အစိတ်အပိုင်းများ ({count}) - {ids}။ ၎င်းတို့ကို အခြားကွေးမျဉ်းတစ်ခု အရင်သတ်မှတ်ပြီးမှ ဤတစ်ခုကို ဖျက်ပါ။';
// The two column headings for a curve this page does not compute with -- a tank volume curve, or one
// a file stated that nothing here reads. Naming a quantity would be inventing one.
$ec_lang['lpn_library_curve_x']='X';
$ec_lang['lpn_library_curve_y']='Y';
// ---- THE PIPE TYPE LIBRARY (Task 465) --------------------------------------------------------
// A definition several pipes refer to for their physical properties. Bound by ID and never by name:
// a library that matches its items by LABEL re-points every reference the moment two labels collide
// (dev/pipe-library-design.md §4), so the picker shows the name and the document stores the id.
$ec_lang['lpn_library_pipetypes']='ပိုက်အမျိုးအစားများ';
$ec_lang['lpn_library_pipetypes_tip']='ပိုက်အမျိုးအစားတစ်ခုသည် ပိုက်များစွာ ၎င်းတို့၏ အချင်း၊ ကြမ်းတမ်းမှုနှင့် တုံ့ပြန်မှု ကိန်းများအတွက် ကိုးကားနိုင်သော အနက်ဖွင့်ဆိုချက် ဖြစ်သည်။ အနက်ဖွင့်ဆိုချက်ကို တည်းဖြတ်ခြင်းက ၎င်းကို အသုံးပြုသော ပိုက်တိုင်းကို တည်းဖြတ်စေသည်။';
// **WHAT A DEFINITION CONTAINS IS THE USER\'S CHOICE**, and the note has to say so: a type that
// states a roughness and no diameter is the way a real approved-materials table handles two ages of
// the same material, and it is the half of Tom\'s shape that makes the feature work.
$ec_lang['lpn_library_pipetypes_note']='ပရောဂျက်တစ်ခုစီတွင် သီးခြား ပိုက်အမျိုးအစား စာကြည့်တိုက် ရှိသည်။ ပိုက်အမျိုးအစား အဓိပ္ပာယ်ဖွင့်ဆိုချက်တွင် ဂုဏ်သတ္တိများကို အလွတ်ထားနိုင်သည်၊ ဥပမာ ပိုက်အမျိုးအစားတစ်ခုသည် ကြမ်းတမ်းမှုကို သတ်မှတ်ပြီး အချင်းကို မသတ်မှတ်နိုင်ပါ။ ပိုက်အမျိုးအစားများကို ပိုက်ဂုဏ်သတ္တိများတွင် ပိုက်လိုင်းများသို့ သတ်မှတ်သည်။ ဤနေရာတွင် အဓိပ္ပာယ်ဖွင့်ဆိုချက်ကို တည်းဖြတ်လျှင် ၎င်းကို ကိုးကားသော ပိုက်လိုင်းတိုင်း ပြောင်းလဲသည်။';
$ec_lang['lpn_library_pipetype_add']='ပိုက်အမျိုးအစား ထည့်ရန်';
$ec_lang['lpn_library_pipetype_blank_tip']='ပိုက်အမျိုးအစား အနက်ဖွင့်ဆိုချက်ရှိ ဗလာ ဂုဏ်သတ္တိများကို ပိုက်တစ်ခုစီအတွက် သီးခြား ရိုက်ထည့်ရန် ချန်ထားခြင်း ဖြစ်သည်။';
$ec_lang['lpn_library_pipetype_used_by']='ဤအမျိုးအစားကို အသုံးပြုနေသော ပိုက်များ';
$ec_lang['lpn_library_pipetype_unused']='ဤပိုက်အမျိုးအစားကို မည်သည့်အရာမျှ မသုံးပါ။';
// A TYPE IN USE IS NOT DELETED, for the reason the curve above is not: deleting it would change the
// diameter and the roughness of every pipe that stated it, in silence. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_pipetype_in_use']='ဤပိုက်အမျိုးအစားကို အသုံးပြုသော ပိုက်များ ({count}) - {ids}။ ဖျက်ခြင်းမပြုမီ ၎င်းတို့မှ ဖြုတ်ချပါ။';
// The pipe popup\'s own selector and the two controls beside it.
$ec_lang['lpn_field_pipetype']='ပိုက်အမျိုးအစား';
$ec_lang['lpn_field_pipetype_tip']='ဤပိုက် အသုံးပြုနေသော ပရောဂျက် စာရင်းရှိ ပိုက်အမျိုးအစား။ ပိုက်အမျိုးအစားတွင် ပါဝင်သော ဂုဏ်သတ္တိများကို ဤနေရာတွင် တည်းဖြတ်၍မရအောင် ပိတ်ထားသည်။ ဤနေရာတွင် တည်းဖြတ်နိုင်ရန် ပိုက်အမျိုးအစားမှ ဖြုတ်ချပါ။';
$ec_lang['lpn_pipetype_none']='ပိုက်အမျိုးအစား မရွေးချယ်ရသေးပါ';
$ec_lang['lpn_pipetype_detach']='ပိုက်အမျိုးအစားမှ ဖြုတ်ချရန်';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pipetype_detach_tip']='ဤပိုက်လိုင်း ၎င်း၏အမျိုးအစားမှ ဖတ်သော တန်ဖိုးများကို ပိုက်လိုင်းထဲသို့ ကူးပြီး အမျိုးအစားကို မသုံးတော့ပါ။ ပိုက်လိုင်း၏ တန်ဖိုးများ ယခု မပြောင်းပါ၊ ယခုမှစ၍ ဤတန်ဖိုးများကို ဤနေရာတွင် တည်းဖြတ်သည်။';
// ---- THE FITTINGS LIBRARY (ROADMAP Task 590, dev/pipe-library-design.md §3) ----
// A pipe's minor loss is a SUM of named fittings and quantities -- Crane Technical Paper 410's
// additive-K method, which is what Bentley's Minor Loss Collection and KYPipe's SigmaM both offer.
// Bound by id like the pipe types above it, and for the same Bentley finding.
$ec_lang['lpn_library_fittings']='ချိတ်ဆက်ပစ္စည်းများ';
$ec_lang['lpn_library_fittings_tip']='ဒေသဆိုင်ရာ ဆုံးရှုံးမှုကိန်းပါသော ချိတ်ဆက်ပစ္စည်းများကို စာရင်းများအဖြစ် စုထားသည်';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_fittings_note']='ပရောဂျက်တစ်ခုစီတွင် သီးခြား ချိတ်ဆက်ပစ္စည်းစာကြည့်တိုက်ရှိသည်။ ချိတ်ဆက်ပစ္စည်းစာရင်းတွင် တစ်ခုစီအတွက် အရေအတွက်ပါသော ချိတ်ဆက်ပစ္စည်းများ ရှိပြီး ဒေသဆိုင်ရာ ဆုံးရှုံးမှုကိန်းတစ်ခုတည်းအဖြစ် ပေါင်းသည်။ ပိုက်လိုင်းများနှင့် ပိုက်အမျိုးအစားများ နှစ်မျိုးစလုံး စာရင်းတစ်ခုကို ရည်ညွှန်းနိုင်သည်။';
// **WHERE THE OFFERED NUMBERS CAME FROM, STATED TO THE READER RATHER THAN ONLY IN THE SOURCE.** An
// unsourced coefficient is worse than none, because it looks authoritative; and a coefficient is a
// starting point, since the real one depends on the size and the make of the fitting. This names
// EPANET because the reader is looking at its numbers right now, which is the test that mention has
// to pass (dev/language-strings.md).
$ec_lang['lpn_library_fittings_source']='ဤနေရာတွင် ပေးထားသော ချိတ်ဆက်ပစ္စည်းများသည် EPANET 2.2 အသုံးပြုသူလက်စွဲ ဇယား 3.3 ရှိ ဆယ့်သုံးမျိုး ဖြစ်သည်။ တစ်ခုကို ရွေးလျှင် ၎င်း၏ကိန်းကို အတန်းထဲသို့ ကူးပြီး ပြောင်းလဲနိုင်သည်။ ကိန်းသည် ချိတ်ဆက်ပစ္စည်း၏ အရွယ်အစားနှင့် ထုတ်လုပ်သူပေါ် မူတည်သဖြင့် ဇယားကို နောက်ဆုံးတန်ဖိုးများအဖြစ် မဟုတ်ဘဲ စတင်ရန်အချက်အဖြစ် သဘောထားပါ။';
$ec_lang['lpn_library_fittings_add']='ချိတ်ဆက်ပစ္စည်း စာရင်း ထည့်ရန်';
$ec_lang['lpn_library_fittings_used_by']='ဤချိတ်ဆက်ပစ္စည်း စာရင်းကို အသုံးပြုနေသော ပိုက်များ';
$ec_lang['lpn_library_fittings_unused']='ဤချိတ်ဆက်ပစ္စည်း စာရင်းကို မည်သည့်အရာမျှ မသုံးပါ။';
// A LIST IN USE IS NOT DELETED, for the reason a pipe type in use is not: it would change the minor
// loss of every pipe that referred to it, in silence. {count} and {ids} are placeholders (Task 193).
$ec_lang['lpn_library_fittings_in_use']='ဤချိတ်ဆက်ပစ္စည်း စာရင်းကို အသုံးပြုသော ပိုက်များ ({count}) - {ids}။ ဖျက်ခြင်းမပြုမီ ၎င်းတို့မှ ဖြုတ်ချပါ။';
// Importing libraries out of another project file (ROADMAP Task 611). ONE WIZARD, ONE DOOR: the
// Import libraries row under File, and nothing in the Libraries box (Tom, 2026-09-18: 'Remove
// buttons except at the File menu.'). The label and its tip name no particular library, because
// the FILE decides what is on offer rather than whatever section anybody was looking at.
$ec_lang['lpn_library_import']='စာရင်းများ…';
$ec_lang['lpn_library_import_tip']='အခြားပရောဂျက်ဖိုင်တစ်ခုကို ရွေးချယ်ပြီး ၎င်းမှ စာရင်းများတစ်ခုလုံးကို ဤပရောဂျက်ထဲသို့ ကူးယူပါ။ ဤနေရာတွင် အမည်တူ ရှိပြီးသားအရာများကို ကျော်သွားပြီး စာရင်းပြုစုသည်၊ သို့ဖြစ်၍ သင့်တွင် ရှိပြီးသား မည်သည့်အရာမျှ ပြောင်းလဲမည် မဟုတ်ပါ။';
// The chooser, which is step 2 of the wizard: what the chosen file turned out to hold. The count
// beside each name is the only thing on that screen that says what the file actually has in it.
$ec_lang['lpn_library_import_choose']='{file} မှ ကူးယူမည့်အရာကို ရွေးချယ်ပါ';
$ec_lang['lpn_library_import_count']='{name} ({count})';
$ec_lang['lpn_library_import_note']='သင် အမှန်ခြစ်ထားသော စာရင်းတစ်ခုစီကို တစ်ခုလုံး ကူးယူသည်။ နောက်ပိုင်းတွင် မလိုချင်သည်များကို၊ အခြားမှတ်တမ်းတစ်ခုကို ဖျက်သကဲ့သို့ ဖျက်ပါ။';
$ec_lang['lpn_library_import_go']='တင်သွင်းရန်';
$ec_lang['lpn_library_import_no_libraries']='ထိုပရောဂျက်ဖိုင်တွင် ကူးယူရန် စာရင်းများ မရှိပါ။';
$ec_lang['lpn_library_import_heading']='{file} မှ တင်သွင်းခဲ့သည်';
$ec_lang['lpn_library_import_added']='ကူးယူခဲ့သည် - {names}';
$ec_lang['lpn_library_import_conflict']='ကျော်သွားခဲ့သည်၊ အကြောင်းမှာ ဤပရောဂျက်တွင် အမည်တူ တစ်ခု ရှိပြီးသားဖြစ်သည် - {names}။ ဤနေရာတွင် မည်သည့်အရာမျှ မပြောင်းလဲခဲ့ပါ။ နှစ်ခုလုံး လိုချင်ပါက တစ်ခုခု၏ အမည်ကို ပြောင်းပြီး ထပ်မံတင်သွင်းပါ။';
// Said under ONE library's heading in the receipt, where 'these' is that library. The whole-file
// case is lpn_library_import_no_libraries above, which has no heading over it to lean on.
$ec_lang['lpn_library_import_none']='ထိုပရောဂျက်ဖိုင်တွင် ကူးယူရန် ၎င်းတို့ထဲမှ တစ်ခုမျှ မရှိပါ။';
$ec_lang['lpn_library_import_curve_shape']='ဤကွေးမျဉ်းများကို ဖိုင်တွင် ရေးထားသည့်အတိုင်း အတိအကျ တင်သွင်းခဲ့ပြီး ၎င်းတို့၏ ပထမကော်လံသည် အမှတ်တစ်ခုမှ နောက်တစ်ခုသို့ မမြင့်တက်မချင်း လည်ပတ်မှုတစ်ခုက မသုံးနိုင်ပါ - {names}';
$ec_lang['lpn_library_import_needs_fittings']='ဤပိုက်အမျိုးအစားများသည် ဤပရောဂျက်တွင် မရှိသော ချိတ်ဆက်ပစ္စည်းစာရင်းကို ရည်ညွှန်းသည် - {names}။ ဤကိုးကားချက်များကို ဖြေရှင်းရန် တူညီသောဖိုင်မှ ချိတ်ဆက်ပစ္စည်းစာကြည့်တိုက်ကို တင်သွင်းပါ။';
// Said in the CHOOSER, above the Import button, and never in the receipt: it is a fact to weigh
// before importing, not a note about what has already been done. A DISCLOSURE and not an offer to
// convert, because changing a unit on this page reinterprets a typed number rather than converting
// it, and a number that came from a file is the user's. {name} is the quantity, {mine} and {theirs}
// the two unit labels, each read off this project's own unit selector.
// WORDED BY TOM, 2026-09-18, after using it: 'This is too wordy and confusing. Have mercy on the
// humans.' It opens with the word Warning and says Not recommended because he wants the
// discouragement explicit; the per-quantity lines below carry the whole of the detail. Do not
// restore the longer explanation, and do not add a convert button it would read as offering.
$ec_lang['lpn_library_import_units']='သတိပေးချက် - ယူနစ် မကိုက်ညီပါ။ ရှိသည့်အတိုင်း တင်သွင်းပါမည်။ အကြံပြု မထားပါ။';
$ec_lang['lpn_library_import_units_line']='{name}: ဤပရောဂျက်က {mine} ကို ပြသည်၊ ဖိုင်က {theirs} ကို ပြသည်။';
$ec_lang['lpn_fitting_qty']='အရေအတွက်';
$ec_lang['lpn_fitting_name']='ချိတ်ဆက်ပစ္စည်း';
$ec_lang['lpn_fitting_k']='ကိန်း';
$ec_lang['lpn_fitting_add']='ချိတ်ဆက်ပစ္စည်း ထည့်ရန်';
$ec_lang['lpn_fitting_remove']='ဖယ်ရှားရန်';
$ec_lang['lpn_fitting_total']='စုစုပေါင်း ဒေသဆိုင်ရာ ဆုံးရှုံးမှု ကိန်း၊ k';
// The pipe popup\'s own selector.
$ec_lang['lpn_field_fittings']='ချိတ်ဆက်ပစ္စည်း စာရင်း';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_fittings_tip']='ပရောဂျက်စာကြည့်တိုက်မှ ချိတ်ဆက်ပစ္စည်းစာရင်း။ ၎င်း၏ အရေအတွက်နှင့် ကိန်းများကို ဤပိုက်လိုင်း၏ ဒေသဆိုင်ရာ ဆုံးရှုံးမှုကိန်းအဖြစ် ပေါင်းထည့်ပြီး ကိန်းကွက်သည် ဖတ်ရန်သာ ဖြစ်လာသည်။ ကိန်းကို ကိုယ်တိုင်ထည့်ရန် စာရင်းကို မရွေးဘဲ ထားပါ။';
$ec_lang['lpn_fittings_none']='ချိတ်ဆက်ပစ္စည်း စာရင်း မရွေးချယ်ရသေးပါ';
// EPANET 2.2 user manual, Table 3.3, Minor Loss Coefficients for Selected Fittings. THE MANUAL\'S
// OWN THIRTEEN NAMES, in its own order. CLAUDE.md: default to the EPANET terminology, since a
// hydraulic engineer has to recognise every one of these.
$ec_lang['lpn_fitting_globe']='ဂလုတ် ဗားလ်၊ အပြည့်ဖွင့်ထားသော';
$ec_lang['lpn_fitting_angle']='ထောင့် ဗားလ်၊ အပြည့်ဖွင့်ထားသော';
$ec_lang['lpn_fitting_swingcheck']='ခါးဝိုက် ချက်ဗားလ်၊ အပြည့်ဖွင့်ထားသော';
$ec_lang['lpn_fitting_gate']='ဂိတ် ဗားလ်၊ အပြည့်ဖွင့်ထားသော';
$ec_lang['lpn_fitting_elbow_short']='အနံနည်း ဒေါင့်ကွေ့';
$ec_lang['lpn_fitting_elbow_medium']='အလယ်အလတ် ဒေါင့်ကွေ့';
$ec_lang['lpn_fitting_elbow_long']='အနံများ ဒေါင့်ကွေ့';
$ec_lang['lpn_fitting_elbow_45']='45 ဒီဂရီ ဒေါင့်ကွေ့';
$ec_lang['lpn_fitting_return_bend']='ပိတ်ထားသော ပြန်ကွေ့';
$ec_lang['lpn_fitting_tee_run']='စံ တီးချိတ်၊ တန်းလိုက်ဖြတ်၍ စီးဆင်းခြင်း';
$ec_lang['lpn_fitting_tee_branch']='စံ တီးချိတ်၊ အကိုင်းမှ ဖြတ်၍ စီးဆင်းခြင်း';
$ec_lang['lpn_fitting_entrance']='စတုရန်း ဝင်ပေါက်';
// Tom, 2026-09-30, ruling sprint 2026-09-30-golf item 1: _syn = "All junctions" / "Selected junctions".
$ec_lang['lpn_fitting_exit']='ထွက်ပေါက်';
// THE ONE ROW THAT IS NOT THE MANUAL\'S: a fitting the table does not carry, whose coefficient the
// user states. Without it the picker would quietly refuse every fitting nobody could source.
$ec_lang['lpn_fitting_other']='အခြား ချိတ်ဆက်ပစ္စည်း';
// ---- THE EXPORT ALERT (ROADMAP Task 465 slice 5) ----
// The same discipline js/lpn-inp.js applies on IMPORT, pointed the other way: report the
// difference, never drop it silently. **TWO THINGS FLATTEN AND THEY DO NOT SHARE A MESSAGE** -- a
// pipe type loses its INDIRECTION while every number still goes out byte for byte, and a fittings
// list loses its ITEMISATION while the total goes out exactly as it stood. It names EPANET because
// the reader has just asked for an EPANET file, which is the test a mention has to pass.
$ec_lang['lpn_inp_export_flat_lead']='ထုတ်ယူထားသော EPANET ဖိုင်သည် ဤပရောဂျက်နှင့် ဂဏန်းအရ ညီမျှသည်။ သို့သော် အောက်ပါအရာများအတွက် နေရာမရှိပါ -';
$ec_lang['lpn_inp_export_flat_types']='ဤနေရာရှိ ပိုက်လိုင်းများ ({n}) သည် ပိုက်အမျိုးအစားများ ({t}) ကို ရည်ညွှန်းသည်။ ဖိုင်တွင် ထိုပိုက်လိုင်းတစ်ခုစီသည် ဂဏန်းများ၏ ကိုယ်ပိုင်မိတ္တူကို ဆောင်သဖြင့် အဖြေများ တူညီသည်။ ဖိုင်က မသိမ်းနိုင်သည်မှာ ပိုက်အမျိုးအစားကိုယ်တိုင်ဖြစ်သဖြင့် အဓိပ္ပာယ်ဖွင့်ဆိုချက်တစ်ခုနှင့် ၎င်းကိုသုံးသော ပိုက်လိုင်းတိုင်းကြား ချိတ်ဆက်မှုကို ပရောဂျက်ဖိုင်တွင်သာ မှတ်တမ်းတင်သည်။';
$ec_lang['lpn_inp_export_flat_coords']='EPANET ဖိုင်သည် node တစ်ခုစီအတွက် တည်နေရာတစ်ခုကို သိမ်းသည်။ ဤအခြေအနေသည် ၎င်းတို့အနက် {n} ခုကို အခြားနေရာတွင် ထားပြီး ဖိုင်ရှိ တည်နေရာများမှာ ထိုနေရာများဖြစ်သည်။ အခြားအခြေအနေတိုင်းသည် ၎င်း၏ တည်နေရာများကို ပရောဂျက်ဖိုင်တွင်သာ ထားသည်။';
$ec_lang['lpn_inp_export_flat_fittings']='EPANET ဖိုင်သည် သင့်ပရောဂျက်ဖိုင်ရှိ ဒေါင့်ကွေ့၊ ဗားလ်နှင့် တီးချိတ်များ၏ စာရင်းကို မထားနိုင်ပါ။ ဤနေရာရှိ ပိုက်များ ({n}) ၏ ဒေသဆိုင်ရာ ဆုံးရှုံးမှု ကိန်းကို ချိတ်ဆက်ပစ္စည်း စာရင်းမှ ပေါင်းလဒ်ထုတ်ထားသည်။ စုစုပေါင်းသည် ရှိနေသည့်အတိုင်း ဖိုင်ထဲသို့ ဝင်သောကြောင့် အဖြေများအတွက် မည်သည့်အရာမျှ မပြောင်းလဲပါ။';
$ec_lang['lpn_library_controls']='ထိန်းချုပ်မှုများ';
$ec_lang['lpn_library_controls_tip']='ထိန်းချုပ်မှုတစ်ခုသည် ရေတိုက်ရေအနက်၊ node ဖိအား သို့မဟုတ် အချိန်အပေါ် အခြေခံ၍ link တစ်ခုကို ဖွင့်ခြင်း၊ ပိတ်ခြင်း သို့မဟုတ် ၎င်း၏ သတ်မှတ်ချက်ကို ပြောင်းခြင်း ပြုသော ဖော်ပြချက်တစ်ခု ဖြစ်သည်။';
// A verb and its object, not a bare "Add": a bare imperative is the hardest kind of string to
// translate well, and there are two of these buttons a few centimetres apart.
$ec_lang['lpn_library_pattern_add']='ပုံစံတစ်ခု ထည့်ရန်';
$ec_lang['lpn_library_pattern_values']='မြှောက်ကိန်းများ';
$ec_lang['lpn_library_pattern_values_tip']='မြှောက်ကိန်းများကို space (သို့) comma ဖြင့် ခြားပါ။ spreadsheet ကော်လံတစ်ခု ရှိပါက ကူးထည့်နိုင်သည်။ စာရင်းသည် လည်ပတ်မှု ကြာချိန်တစ်လျှောက် ထပ်ခါထပ်ခါ ဖြစ်နေသောကြောင့်၊ လည်ပတ်မှု တစ်ခုလုံးကို လွှမ်းခြုံရန် မလိုအပ်ပါ။';
// {n} values, {step} apart, covering {span}. Placeholders rather than three joined fragments
// (Task 193): the order of the three differs by language and a sandwich cannot express that.
$ec_lang['lpn_library_pattern_span']='မြှောက်ကိန်းများ ({n})၊ {step} စီ ကွာဝေး၍ {span} ကို လွှမ်းခြုံသည်';
// Under the pattern graph, beside the clock-time row: the ordinal of each time period (1, 2, 3).
$ec_lang['lpn_library_pattern_axis_step']='အဆင့်';
$ec_lang['lpn_library_pattern_none']='ပုံစံ မရှိပါ';
// The blank first option of a selector whose blank follows a project-wide default (a junction's or
// customer's demand pattern, a pump's price pattern and efficiency curve). Tom, 2026-10-04.
$ec_lang['lpn_choice_default']='ပုံမှန်';
$ec_lang['lpn_settings_default_pattern']='မူလ လိုအင် ပုံစံ';
$ec_lang['lpn_settings_default_pattern_tip']='ပုံစံ မရှိသော ဆက်စပ်နေရာတိုင်းသည် ဤတစ်ခုကို အသုံးပြုသည်။';
$ec_lang['lpn_junction_pattern_unknown']='ဤပရောဂျက်တွင် ID {id} ပါသော ပုံစံ မရှိသဖြင့် ဆက်စပ်နေရာကို ယခင်အတိုင်း ထားခဲ့သည်။';
$ec_lang['lpn_settings_default_pattern_none']='မရှိ (ကိန်းသေ)';
$ec_lang['lpn_demand_pattern_default']='(မူလ - {id})';
$ec_lang['lpn_demand_pattern_constant']='(ကိန်းသေ)';
$ec_lang['lpn_library_pattern_default_mark']='(မူလ)';
$ec_lang['lpn_library_pattern_default_tip']='မူလ လိုအင်ပုံစံ။ ဆက်တင်များ၊ မူလ လိုအင်ပုံစံ တွင် ပြောင်းပါ။';
$ec_lang['lpn_library_pattern_default_deleted_to']='ပုံစံ {id} သည် မူလ လိုအင်ပုံစံ ဖြစ်ခဲ့သည်။ ပုံစံမရှိသော ဆက်စပ်နေရာများသည် ယခု ပုံစံ {now} ကို သုံးသည်။';
$ec_lang['lpn_library_pattern_default_deleted_none']='ပုံစံ {id} သည် မူလ လိုအင်ပုံစံ ဖြစ်ခဲ့သည်။ ပုံစံမရှိသော ဆက်စပ်နေရာများသည် ယခု ကိန်းသေ လိုအင်ကို သုံးသည်။';
$ec_lang['lpn_library_pattern_default_deleted_also']='၎င်းကို မူလအဖြစ် သုံးခဲ့သော အခြားအခြေအနေများ- {list}။';
$ec_lang['lpn_library_pattern_default_deleted_in']='ပုံစံ {id} သည် ဤအခြေအနေများတွင် မူလ လိုအင်ပုံစံ ဖြစ်ခဲ့သည်- {list}။';
$ec_lang['lpn_library_control_add']='ထိန်းချုပ်မှုတစ်ခု ထည့်ရန်';
// THE KEYWORDS IN THE EXAMPLES ARE NOT TRANSLATED and must be left exactly as they are: LINK,
// OPEN, CLOSED, IF, NODE, ABOVE, BELOW, AT, TIME and CLOCKTIME are what the reader types into the
// box, and the page reads back only those words. Translate the sentence around them.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_control_tip']='EPANET syntax သုံးထားသော စာကြောင်းတစ်ကြောင်းပါ စည်းမျဉ်း။ ပရောဂျက်ယူနစ်များကို တသမတ်တည်း အသုံးပြုပါ။ သော့ချက်စာလုံးများကို အင်္ဂလိပ်ဘာသာဖြင့်သာ ရေးရပါမည်။ ဥပမာများ - LINK 12 CLOSED IF NODE 23 ABOVE 20 (ရေတိုက် 23 ၏ အဆင့်သည် ပေ 20 ကျော်လွန်သောအခါ Link 12 ကို ပိတ်လိုက်ပါမည်); LINK 12 OPEN IF NODE 130 BELOW 30 (Node 130 ရှိ ဖိအားသည် psi 30 အောက်ကျဆင်းသောအခါ Link 12 ကို ဖွင့်လိုက်ပါမည်); LINK PUMP02 1.5 AT TIME 16 (simulation စတင်ပြီး ၁၆ နာရီ ကြာချိန်တွင် ရေတင်စက် PUMP02 ၏ အချိုးကျ အမြန်နှုန်းကို 1.5 ဟု သတ်မှတ်ပါမည်); LINK 12 CLOSED AT CLOCKTIME 10 AM LINK 12 OPEN AT CLOCKTIME 8 PM (စည်းမျဉ်းနှစ်ခု - Link 12 ကို simulation တစ်လျှောက် နံနက် 10 နာရီတိုင်း ပိတ်ပြီး ညနေ 8 နာရီတိုင်း ဖွင့်ပါမည်)';
$ec_lang['lpn_library_control_ok']='✓ နားလည်ပါပြီ';
$ec_lang['lpn_library_control_bad']='⚠ နားမလည်ပါ';
$ec_lang['lpn_library_control_missing']='⚠ ဤကွန်ရက်တွင် {id} ဟု ခေါ်သော အရာ မရှိပါ';
$ec_lang['lpn_library_rules']='စည်းမျဉ်းများ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rules_tip']='စည်းမျဉ်းတစ်ခုသည် ရေအနက်၊ ဖိအား၊ ရေစီးနှုန်း သို့မဟုတ် အချိန်သည် သတ်မှတ်တန်ဖိုးသို့ ရောက်သောအခါ link တစ်ခုကို ဖွင့်သည်၊ ပိတ်သည် သို့မဟုတ် ၎င်း၏ သတ်မှတ်ချက်ကို ပြောင်းသည်။ စည်းမျဉ်းတစ်ခုသည် အခြေအနေတစ်ခုထက်ပို၍ စမ်းနိုင်ပြီး အခြေအနေ မမှန်သောအခါ လုပ်ဆောင်ရမည့်အရာကို သတ်မှတ်နိုင်သည်။';
$ec_lang['lpn_library_rule_add']='စည်းမျဉ်း ထည့်ရန်';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rule_tip']='တစ်လိုင်းလျှင် ဝါကျတစ်ပိုင်း။ "ALL CAPS" ဖြင့် ဥပမာများပါသော ဖော်ပြချက်များ အောက်တွင် ဆက်သည်။ လိုင်း 1 - စည်းမျဉ်းအမည်၊ "RULE 1"။ လိုင်း 2 - အခြေအနေ၊ "IF TANK 2 LEVEL BELOW 17.1"။ လိုင်း 3 - လုပ်ဆောင်ချက်၊ "THEN PUMP 9 STATUS IS OPEN"။ လိုင်း 4 - ဦးစားပေး၊ "PRIORITY 1"။ အခြေအနေတစ်ခုထက်ပို၍ စမ်းရန် "AND" သို့မဟုတ် "OR" လိုင်းများ ထည့်ပြီး အခြေအနေ မမှန်သောအခါ လုပ်ဆောင်ချက်ကို သတ်မှတ်ရန် "ELSE" လိုင်းများ ထည့်ပါ။ အခြေအနေတစ်ခုသည် node တစ်ခုပေါ်ရှိ LEVEL, HEAD, GRADE, PRESSURE သို့မဟုတ် DEMAND၊ link တစ်ခုပေါ်ရှိ FLOW, STATUS သို့မဟုတ် SETTING၊ သို့မဟုတ် SYSTEM ပေါ်ရှိ TIME နှင့် CLOCKTIME ကို ဖတ်နိုင်သည်။ ပရောဂျက်ယူနစ်များကို တသမတ်တည်း သုံးပါ။ သော့ချက်စကားလုံးများသည် အင်္ဂလိပ်လို ဖြစ်ရမည်။';
$ec_lang['lpn_library_rule_ok']='✓ ဤစည်းမျဉ်းကို ဖတ်ခဲ့ပါသည်';
$ec_lang['lpn_library_rule_bad']='⚠ ဤစည်းမျဉ်းကို မဖတ်နိုင်ခဲ့ပါ';
// PER JUNCTION, so it is in the property popup and not in this box -- the Settings rule ("if it is
// for the entire project it is in Settings") drawn on its other side. Without it a pattern you
// author can only be used by making it the default one, which is not what a library is for.
// TWO DIFFERENT QUANTITIES, and the page shows both (Tom, 2026-08-25). The BASE demand is the
// number the user typed or the file stated; the DEMAND is that number with its pattern applied at
// the moment on the clock, which is what the pipes around the node actually carry. Reading Net3's
// junctions as "Demand" while the pipes carried 1.34 times as much made a labelling defect look
// like a solver defect. 'Demand' itself stays bpn_demand -- the concept-level label reuse this page
// already makes for it.
$ec_lang['lpn_field_base_demand']='အခြေခံ လိုအင်';
// **REWORDED BY TOM, 2026-08-27**, for demand categories (Task 468): a junction's base demand is a
// LIST now, so "the base demand multiplied by its pattern" was true only of a one-category
// junction. The first sentence is his wording verbatim; the second is the one that was already
// there and is untouched, because it says the other thing this tip exists for -- that the number
// is a RESULT and not a field. The key has never been translated, so the reword cost nothing.
$ec_lang['lpn_result_demand_tip']='ပြထားသော အချိန်အဆင့်တွင် ဤ node ထုတ်ယူသော ရေစီးနှုန်း - အခြေခံလိုအင်တစ်ခုစီကို ၎င်း၏ပုံစံနှင့် မြှောက်ပြီး ပေါင်းထားသည်။ ၎င်းသည် ရလဒ်ဖြစ်ပြီး ထည့်သွင်းချက် မဟုတ်ပါ။';
$ec_lang['lpn_field_demand_pattern']='လိုအင် ပုံစံ';
// A JUNCTION’S DEMAND IS A LIST (Task 468). The PATTERN says what KIND of user this is
// (“residential”); the CATEGORY says WHO it is (“Elm Acres”). Nothing validates a category and there
// is no list to choose one from, which is why the tip describes it rather than instructing.
$ec_lang['lpn_demand_add']='လိုအင် အမျိုးအစား ထည့်ရန်';
$ec_lang['lpn_demand_remove']='ဤလိုအင်ကို ဖယ်ရှားရန်';
// A RESERVOIR AND A PUMP TAKE A PATTERN TOO, on the same rule: whole-project settings live in the
// Libraries box, one asset’s own choice lives in its property popup.
$ec_lang['lpn_field_head_pattern']='ဖိမြင့်ဆင့် ပုံစံ';
$ec_lang['lpn_field_head_pattern_tip']='ဤရေကန်၏ ရေမျက်နှာပြင်အမြင့် လည်ပတ်မှုတစ်လျှောက် ပုံစံ။ အထက်ပါ ဖိမြင့်ဆင့်ကို ပုံစံဖြင့် မြှောက်သည်။';
$ec_lang['lpn_field_pump_speed']='နှိုင်းရ မြန်နှုန်း';
$ec_lang['lpn_field_pump_speed_tip']='ထုတ်ဝေထားသော စွမ်းဆောင်ရည်ကွေးမျဉ်းကို ထုတ်လုပ်ရာတွင် သုံးသော လည်ပတ်မြန်နှုန်းနှင့် နှိုင်းယှဉ်သည်။ မြန်နှုန်းပုံစံ ရှိလျှင် လျစ်လျူရှုသည် (မြှောက်ခြင်း မပြုပါ)။';
$ec_lang['lpn_field_speed_pattern']='မြန်နှုန်း ပုံစံ';
$ec_lang['lpn_field_speed_pattern_tip']='ပုံစံထည့်သွင်းချက်တစ်ခုစီသည် အခြေခံတန်ဖိုးကို မြှောက်ခြင်းထက် လည်ပတ်မှု၏ ထိုအပိုင်းအတွက် နှိုင်းရမြန်နှုန်းကို ပေးသည်။';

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
$ec_lang['lpn_search_menu']='နေရာအမည်ဖြင့် ရှာဖွေရန်…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_search_tip']='ရှာဖွေမှုများကို OpenStreetMap နေရာအမည်ဝန်ဆောင်မှုသို့ ပို့သဖြင့် ပထမအသုံးပြုချိန်တွင် ခွင့်ပြုချက် တောင်းသည်။';
$ec_lang['lpn_search_bar']='အမည်ဖြင့် ရှာဖွေရန်…';
// The four paragraphs of the ask: what is sent and to whom; why this is a separate question from
// the map pictures; the question itself; and what a no costs (nothing).
$ec_lang['lpn_search_consent_1']='နေရာအမည်ဖြင့် ရှာဖွေခြင်းသည် ထည့်သွင်းသော စကားလုံးများကို OpenStreetMap Foundation ၏ အခမဲ့ နေရာအမည်ဝန်ဆောင်မှု nominatim.openstreetmap.org သို့ ပို့သည်။';
$ec_lang['lpn_search_consent_2']='ဤသည်မှာ ပရောဂျက်နောက်ကွယ်ရှိ လမ်းမြေပုံပုံများနှင့် မတူသော ဝန်ဆောင်မှု ဖြစ်သည်။ ပုံများက သင်ကြည့်နေသည့်နေရာကိုသာ ဖော်ပြသည်။ ရှာဖွေမှုက သင်ထည့်သွင်းသည့်အရာကို ဖော်ပြသည်။ နေရာအမည်ဝန်ဆောင်မှုသည် သင့်ရှာဖွေမှုစကားလုံးများနှင့် IP လိပ်စာကို လက်ခံရရှိမည်။ အခြားမည်သည့်အရာမျှ မပို့ပါ၊ သင့်ရှာဖွေမှုများကို မှတ်တမ်းမထားပါ။';
$ec_lang['lpn_search_consent_3']='သင်၏ ရှာဖွေမှုများကို နေရာအမည် ဝန်ဆောင်မှုသို့ ပို့ခွင့်ပြုပါမည်လား။';
$ec_lang['lpn_search_consent_4']='သင် မဟုတ်ပါ ဟု ဆိုပါက၊ ဤစာမျက်နှာပေါ်ရှိ အခြားအရာအားလုံးသည် ယခုအတိုင်း ဆက်အလုပ်လုပ်နေမည်ဖြစ်ပြီး၊ လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ်တစ်ခုသို့ သွားရန် အပါအဝင် ဖြစ်သည်။ ဟုတ်ကဲ့ ဟူသော အဖြေကို နောက်တစ်ကြိမ် မမေးရန် မှတ်ထားပါမည်။ မဟုတ်ပါ ဟူသော အဖြေကို လုံးဝ မသိမ်းဆည်းပါ။';
$ec_lang['lpn_search_refused']='နေရာအမည်ရှာဖွေမှု ပိတ်ထားပြီး မည်သည့်အရာမျှ မပို့ခဲ့ပါ။ လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ်သို့ သွားရန် အမိန့်သည် ဆက်လက်အလုပ်လုပ်သည်။';
$ec_lang['lpn_search_prompt']='နေရာအမည်ဖြင့် ရှာဖွေပါ။ မြို့၊ လမ်း၊ အထိမ်းအမှတ် - ဥပမာ Petaluma, California';
$ec_lang['lpn_search_empty']='ရှာရန် နေရာအမည်ကို ထည့်သွင်းပါ။';
$ec_lang['lpn_search_working']='ရှာဖွေနေသည်…';
$ec_lang['lpn_search_busy']='ရှာဖွေမှုတစ်ခု လည်ပတ်နေပြီ။ ၎င်းပြီးဆုံးသည်အထိ စောင့်ပါ။';
$ec_lang['lpn_search_choose']='နေရာတစ်ခုထက်ပို၍ ကိုက်ညီသည်။ မည်သည်ကို ရွေးမလဲ။';
$ec_lang['lpn_search_nochoice']='မည်သည့်အရာမျှ မရွေးချယ်ခဲ့သောကြောင့်၊ မြေပုံ မရွှေ့ခဲ့ပါ။';
$ec_lang['lpn_search_badchoice']='ထိုအရာသည် စာရင်းထဲရှိ ဂဏန်းများထဲမှ တစ်ခု မဟုတ်ပါ။';
$ec_lang['lpn_search_none']='ထိုအမည်အတွက် မည်သည့်အရာမျှ ရှာမတွေ့ပါ။';
// Five different failures, five different next actions. Keep them distinct in translation too --
// "search failed" for all five is exactly what this set exists to avoid.
$ec_lang['lpn_search_rate']='နေရာအမည်ဝန်ဆောင်မှုက တောင်းဆိုမှုနှုန်းကို ကန့်သတ်ထားသည်။ တစ်မိနစ်စောင့်ပြီး ထပ်ကြိုးစားပါ။';
$ec_lang['lpn_search_http']='နေရာအမည်ဝန်ဆောင်မှုက အမှားတစ်ခု ပြန်ပေးခဲ့သည်။';
$ec_lang['lpn_search_timeout']='နေရာအမည်ဝန်ဆောင်မှုက အချိန်မီ မတုံ့ပြန်ပါ။ ဤစာမျက်နှာရှိ အခြားအရာအားလုံးသည် ၎င်းမပါဘဲ အလုပ်လုပ်သည်။';
$ec_lang['lpn_search_unreadable']='နေရာအမည်ဝန်ဆောင်မှုက ဤစာမျက်နှာ ဖတ်၍မရသော တုံ့ပြန်ချက်ကို ပြန်ပေးခဲ့သည်။';
$ec_lang['lpn_search_offline']='နေရာအမည် ဝန်ဆောင်မှုကို ရောက်ရှိနိုင်ခြင်း မရှိခဲ့ပါ။ သင် အော့ဖ်လိုင်း ဖြစ်နေနိုင်သည်။ ဤစာမျက်နှာပေါ်ရှိ အခြားအရာအားလုံးသည်၊ လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ်တစ်ခုသို့ သွားရန် အပါအဝင်၊ ၎င်းမပါဘဲ အလုပ်လုပ်သည်။';
$ec_lang['lpn_search_toofast']='နေရာအမည်ဝန်ဆောင်မှုသည် တစ်စက္ကန့်လျှင် ရှာဖွေမှုတစ်ခုကို ခွင့်ပြုသည်။ ခဏနေမှ ထပ်ကြိုးစားပါ။';
$ec_lang['lpn_search_nofetch']='ဤဘရောက်ဇာသည် နေရာအမည် ဝန်ဆောင်မှုကို ရောက်ရှိနိုင်ခြင်း မရှိပါ။';
// Shown three times -- the menu tip, the confirm and the result notice -- so that the three cannot
// drift into three different claims about the same data. One sentence, translated once.
$ec_lang['lpn_terrain_accuracy']='Mapbox သည် အများပြည်သူ အမြင့်ဒေတာအစုများစွာမှ ဤအရာကို စုစည်းသဖြင့် ၎င်း၏ တိကျမှုသည် တည်နေရာပေါ် မူတည်သည်။ အမေရိကန်အများစုရှိ USGS 3DEP နှင့် အခြားနေရာရှိ ၎င်းနှင့်ညီမျှသည့် အမျိုးသားလိုက်ဒါ စစ်တမ်းရှိလျှင် အလျားလိုက် 1 မီတာထက်ပိုကောင်းပြီး ဒေါင်လိုက် မီတာဒဿမအနည်းငယ်အထိ ရနိုင်သည်။ ကမ္ဘာလုံးဆိုင်ရာဒေတာသာရှိလျှင် အလျားလိုက် 30 မီတာခန့်နှင့် ဒေါင်လိုက် မီတာအနည်းငယ်ရှိသည်။ မည်သည့်ရင်းမြစ် သက်ဆိုင်ကြောင်း Mapbox က မအစီရင်ခံပါ။ ၎င်းကို စစ်တမ်းမဟုတ်ဘဲ အမြင့်မျဉ်းမြေပုံအဖြစ် သဘောထားပြီး ဒီဇိုင်းမှီခိုသော မည်သည့်တန်ဖိုးကိုမဆို အတည်ပြုပါ။';
$ec_lang['lpn_terrain_consent_1']='ရေအမြင့်များ ဖြည့်ခြင်းသည် လိုအပ်သော အမှတ်တစ်ခုစီ၏ တည်နေရာ - ၎င်း၏ လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ် - ကို ထိုနေရာ၏ မြေပြင်အမြင့် ရှာရန် api.mapbox.com သို့ ပို့သည်။';
$ec_lang['lpn_terrain_consent_2']='ဤသည် သင့်ပရောဂျက်နောက်ကွယ်ရှိ မြေပုံ ပုံရိပ်များနှင့် မတူသော မေးခွန်းတစ်ခု ဖြစ်သည်။ ပုံရိပ်များက သင် ကြည့်နေသောနေရာကိုသာ ပြောသည်။ ဤတည်နေရာများသည် သင့်ကွန်ရက်ပင် ဖြစ်သည်။ Mapbox သည် ထိုကိုသော်များနှင့် သင်၏ IP address ကို လက်ခံရရှိမည်။ ကျွန်ုပ်တို့ အခြားမည်သည့်အရာမျှ မပို့ပါ - အမည်မရှိ၊ ပိုက်မရှိ၊ ပရောဂျက် မရှိ။ ကျွန်ုပ်တို့ ၎င်း၏ မှတ်တမ်းလည်း မထားဘဲ၊ ဤမေးခွန်း၏ အဖြေမှလွဲ၍ ဤစက်ပေါ်တွင် မည်သည့်အရာမျှ မသိမ်းဆည်းပါ။';
$ec_lang['lpn_terrain_consent_3']='သင်၏ အမှတ် တည်နေရာများကို Mapbox သို့ ပို့ခွင့်ပြုပါမည်လား။';
$ec_lang['lpn_terrain_consent_4']='မဟုတ်ပါဟု ဆိုလျှင် ဤစာမျက်နှာရှိ အခြားအရာအားလုံးသည် ယခုကဲ့သို့ပင် ဆက်အလုပ်လုပ်ပြီး အမြင့်များကို ယခင်ကဲ့သို့ လက်ဖြင့် ထည့်သွင်းနိုင်သည်။ ထပ်မမေးရန် ဟုတ်ကဲ့ကို မှတ်ထားသည်။ မဟုတ်ပါကို လုံးဝ မသိမ်းပါ။';
$ec_lang['lpn_terrain_refused']='အမြင့်များကို မဖြည့်ခဲ့ဘဲ မည်သည့်အရာမျှ မပို့ခဲ့ပါ။ ၎င်းတို့ကို ယခင်ကဲ့သို့ လက်ဖြင့် ထည့်သွင်းနိုင်သည်။';
// {n} is a whole number, {k} a whole number, {v} an elevation with its unit, {m} and {f} whole
// numbers. Substituted, never concatenated.
$ec_lang['lpn_terrain_confirm']='အမှတ် {n} ခု၏ ရေအမြင့်ကို Mapbox DEM မှ ဖြည့်မလား?';
$ec_lang['lpn_terrain_confirm_default_1']='node တိုင်းတွင် အမြင့် ရှိပြီးဖြစ်ပြီး ၎င်းတို့အနက် {n} ခုသည် သင်ထည့်သွင်းထားသော တန်ဖိုးမဟုတ်ဘဲ node အသစ်စတင်သည့် အမြင့်ဖြစ်သော {v} တွင် ရှိနေဆဲဖြစ်သည်။';
$ec_lang['lpn_terrain_confirm_default_2']='ထို node များ ({n}) ၏ အမြင့်ကို Mapbox DEM မှ တန်ဖိုးများဖြင့် အစားထိုးမလား?';
$ec_lang['lpn_terrain_keep']='node {k} ခုတွင် အမြင့်ရှိပြီးဖြစ်သဖြင့် မပြောင်းပါ။';
$ec_lang['lpn_terrain_undo']='Undo တစ်ကြိမ် (Ctrl-Z) ဖြင့် ၎င်းတို့အားလုံးကို ပြန်ရောက်စေနိုင်သည်။';
$ec_lang['lpn_terrain_requests']='api.mapbox.com သို့ တောင်းဆိုမှု {n} ခု။';
$ec_lang['lpn_terrain_busy']='အမြင့်များကို ဖြည့်နေဆဲ ဖြစ်သည်။ ၎င်းပြီးဆုံးသည်အထိ စောင့်ပါ။';
$ec_lang['lpn_terrain_offmap']='ဤအမှတ် တည်နေရာများသည် မြေပြင်မြေပုံပေါ်တွင် မရှိသောကြောင့်၊ မည်သည့်အရာမျှ မပို့ခဲ့ပါ။';
$ec_lang['lpn_terrain_too_wide']='ဤ node များသည် တစ်ကြိမ်တည်းဖတ်ရန် ကမ္ဘာ၏ နေရာအလွန်ကျယ်သည် (tile တောင်းဆိုမှု {n} ခု)။ မည်သည့်အရာမျှ မပို့ခဲ့ပါ။';
$ec_lang['lpn_terrain_cancelled']='မည်သည့်အရာမျှ မပြောင်းလဲခဲ့ဘဲ၊ မည်သည့်အရာမျှ မပို့ခဲ့ပါ။';
$ec_lang['lpn_terrain_nofetch']='ဤဘရောက်ဇာသည် မြေပြင် ဝန်ဆောင်မှုကို ရောက်ရှိနိုင်ခြင်း မရှိပါ။';
$ec_lang['lpn_terrain_working']='မြေပြင်ကို ဖတ်နေသည်…';
// {status} is a number the service sent back, such as 403.
$ec_lang['lpn_terrain_denied']='မြေပြင် ဝန်ဆောင်မှုသည် တောင်းဆိုမှုကို ပယ်ချခဲ့သဖြင့် ({status})၊ မည်သည့် ရေအမြင့်မျှ ပြောင်းလဲမခံရပါ။ ဤဆိုက်အသုံးပြုသော Mapbox token သည် သင်ရှိနေသော ဝဘ်လိပ်စာကို ခွင့်မပြုပေလိမ့်မည်။';
$ec_lang['lpn_terrain_failed']='မြေပြင် ဝန်ဆောင်မှုကို ရောက်ရှိနိုင်ခြင်း မရှိသောကြောင့်၊ မည်သည့် ရေအမြင့်မျှ မပြောင်းလဲခဲ့ပါ။ သင် အော့ဖ်လိုင်း ဖြစ်နေနိုင်သည်။ ဤစာမျက်နှာပေါ်ရှိ အခြားအရာအားလုံးသည် ၎င်းမပါဘဲ အလုပ်လုပ်သည်။';
// A 429 is the service asking us to slow down. It is not a refusal and not a lost network, so it
// gets its own sentence: the same request works in a minute.
$ec_lang['lpn_terrain_rate_limited']='မြေမျက်နှာသွင်ပြင်ဝန်ဆောင်မှုက တောင်းဆိုမှုနှုန်းကို ကန့်သတ်ထားသဖြင့် (429) မည်သည့်အမြင့်မျှ မပြောင်းပါ။ တစ်မိနစ်အကြာ ထပ်ကြိုးစားပါ။';
// Any other status the service sent back. {status} is that number.
$ec_lang['lpn_terrain_http']='မြေပြင် ဝန်ဆောင်မှုက အမှားတစ်ခုနှင့် ပြန်လည်ဖြေကြားခဲ့သည် ({status})၊ သို့ဖြစ်၍ မည်သည့် ရေအမြင့်မျှ မပြောင်းလဲခဲ့ပါ။ သင့်ကွန်ရက်တွင် မည်သည့်အရာမျှ မမှားပါ။';
// Said when the nodes asked about have no position on the Earth at all, which is what a projected
// project reports when this page has no transform for its coordinate system.
$ec_lang['lpn_terrain_no_place']='ထိုအမှတ်များ တစ်ခုမျှ ကမ္ဘာမြေပေါ်တွင် တည်နေရာ မရှိသောကြောင့်၊ မည်သည့်အရာမျှ မပို့ခဲ့ပြီး မည်သည့် ရေအမြင့်မျှ မပြောင်းလဲခဲ့ပါ။ မြေပြင်ကို ဖတ်ရှုရန်အတွက် လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ်ဖြင့် ရှိသော ပရောဂျက်၊ (သို့) ဤစာမျက်နှာ ချထားနိုင်သော ပရိုဂျက်ရှင်တစ်ခုပေါ်ရှိ ပရောဂျက်တစ်ခု လိုအပ်သည်။';
$ec_lang['lpn_terrain_done']='ရေအမြင့် {n} ခု ဖြည့်ပြီးပါပြီ။';
$ec_lang['lpn_terrain_missed']='{m} ခုကို ဖတ်၍မရခဲ့သဖြင့် အလွတ်ဖြစ်နေဆဲ ဖြစ်သည်။';
$ec_lang['lpn_terrain_partial']='မြေမျက်နှာသွင်ပြင် tile {f} ခု မတုံ့ပြန်ပါ။';
$ec_lang['lpn_terrain_will_ids']='ဤအမှတ်များသည် ရေအမြင့် ရရှိပါလိမ့်မည် - {ids}';
$ec_lang['lpn_terrain_keep_ids']='ထိုအမှတ်များမှာ - {ids}';
$ec_lang['lpn_terrain_filled_ids']='ဤအမှတ်များသည် ရေအမြင့် ရရှိခဲ့သည် - {ids}';
$ec_lang['lpn_terrain_blank_ids']='ဤအမှတ်များတွင် ရေအမြင့် လုံးဝ မရှိသေးပါ - {ids}';
$ec_lang['lpn_terrain_ids_more']='{ids}၊ နှင့် နောက်ထပ် {n} ခု';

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
$ec_lang['lpn_analyze_menu']='ခွဲခြမ်းစိတ်ဖြာရန်';
$ec_lang['lpn_analyze_menu_tip']='ကွန်ရက်၏ မိတ္တူပေါ်တွင် လည်ပတ်စေသော ခွဲခြမ်းစိတ်ဖြာမှုများ - ဆက်စပ်နေရာတစ်ခုစီရှိ မီးငြိမ်းသတ်ရေးစီးနှုန်း၊ ပိုက်လိုင်း၊ ရေတင်စက်နှင့် ဗားလ်တစ်ခုစီ၏ ဆုံးရှုံးမှုနှင့် အတိုးအလျှော့ လုပ်ထားသော လိုအင်များ။';
$ec_lang['lpn_ff_menu']='မီးငြိမ်းသတ်ရေးစီးနှုန်း ခွဲခြမ်းစိတ်ဖြာချက်…';
$ec_lang['lpn_ff_menu_tip']='ရွေးချယ်ထားသော ဆက်စပ်နေရာတစ်ခုစီကို မီးငြိမ်းသတ်ရေးစီးနှုန်းအတွက် စမ်းသပ်ပြီး စနစ်၏ ကျန်အပိုင်းအပေါ် သက်ရောက်မှုကို စစ်ဆေးပါ';
$ec_lang['lpn_ff_title']='မီးငြိမ်းသတ်ရေးစီးနှုန်း ခွဲခြမ်းစိတ်ဖြာမှု';
$ec_lang['lpn_ff_intro']='ဆက်စပ်နေရာတစ်ခုစီသည် ၎င်း၏ ရှိပြီးသား လိုအင်အပေါ် မီးငြိမ်းသတ်ရေးစီးနှုန်းကို အလှည့်ကျ ထုတ်ယူသည်။ လည်ပတ်မှုသည် ဖန်သားပြင်ပေါ်ရှိ အချိန်အဆင့်တွင် ကွန်ရက်၏ မိတ္တူကို သုံးသဖြင့် စီမံကိန်းတွင် မည်သည့်အရာမျှ မပြောင်းလဲပါ။\n\nစီမံကိန်းတွင် အချိန်ကာလရှည် ပုံတူလည်ပတ်မှု ရှိလျှင် စမ်းသပ်သော အစီရင်ခံချိန်အဆင့်က အခြေအနေကို ရွေးသည်: ဖန်သားပြင်ပေါ်ရှိ အချိန်အဆင့်၊ ရွေးထားသော အစီရင်ခံချိန်အဆင့်၊ စမ်းသပ်သော ဆက်စပ်နေရာများအကြား အနိမ့်ဆုံး ဖိအားရှိ အစီရင်ခံချိန်အဆင့်၊ သို့မဟုတ် အစီရင်ခံချိန်အဆင့်တိုင်း။ နောက်ဆုံးရွေးချယ်စရာသည် အစီရင်ခံချိန်အဆင့်တိုင်းတွင် ထိုအဆင့်၏ ရေတိုက်အဆင့်များ၊ လိုအင်ပုံစံများနှင့် မျဉ်းအနေအထားများဖြင့် ဆက်တိုက်စစ်ဆေးမှုကို လည်ပတ်ပြီး ဆက်စပ်နေရာတိုင်းကို ၎င်း၏ ကိုယ်ပိုင် အဆိုးဆုံးအဆင့်၊ အနိမ့်ဆုံး ရရှိနိုင်သော စီးနှုန်းရှိ အဆင့်ဖြင့် အနိမ့်ဆုံး စီးနှုန်း အဆင့် ကော်လံတွင် ပြသည်။\n\nမီးငြိမ်းသတ်ရေးစီးနှုန်းကို ပုံမှန်အားဖြင့် အများဆုံးနေ့ လိုအင်တွင် စမ်းသပ်သဖြင့် ကွန်ရက်ကို ထိုအခြေအနေသို့ အရင်သတ်မှတ်ပါ။\n\nစမ်းသပ်သော ဆက်စပ်နေရာတစ်ခုစီသည် ကွန်ရက်တစ်ခုလုံးကို ခန့်မှန်းခြေ ဖြေရှင်းမှု 16 ကြိမ် ယူသဖြင့် စနစ်ကြီးသည် မိနစ်ပေါင်းများစွာ ကြာသည်: မလည်ပတ်မီ ဆက်စပ်နေရာများကို ရွေးပါ၊ တစ်စိတ်တစ်ပိုင်း ရလဒ်များကို ထားရန် မည်သည့်အချိန်တွင်မဆို ရပ်ပါ။';
$ec_lang['lpn_ff_scope']='စစ်ဆေးမည့် ဆက်စပ်နေရာများ';
$ec_lang['lpn_ff_all']='ဆက်စပ်နေရာအားလုံး';
$ec_lang['lpn_ff_selected']='ရွေးချယ်ထားသော ဆက်စပ်နေရာများ';
$ec_lang['lpn_ff_no_junctions']='ဤပရောဂျက်တွင် ဆက်စပ်နေရာ မရှိသေးသောကြောင့်၊ စစ်ဆေးစရာ မရှိပါ။';
$ec_lang['lpn_ff_no_selection']='ဆက်စပ်နေရာ မည်သည်ကိုမျှ မရွေးထားပါ။ ဆက်စပ်နေရာများကို ရွေးချယ်ပါ၊ (သို့) ဆက်စပ်နေရာအားလုံး ကို ရွေးပါ။';
$ec_lang['lpn_ff_skipped']='ရွေးထားသော အစိတ်အပိုင်း {n} ခုသည် ဆက်စပ်နေရာများ မဟုတ်သောကြောင့်၊ ၎င်းတို့ကို မစမ်းသပ်ခဲ့ပါ။';
$ec_lang['lpn_ff_required']='လိုအပ်သော မီးငြိမ်းသတ်ရေးစီးနှုန်း';
$ec_lang['lpn_ff_required_tip']='သက်ဆိုင်ရာ မီးဘေးကာကွယ်ရေးကုဒ် သို့မဟုတ် မီးသတ်အာဏာပိုင်က ဟိုက်ဒရင့်တွင် လိုအပ်သော ရေစီးနှုန်း။ ဆက်စပ်နေရာအတွက် လိုအပ်သော မီးငြိမ်းသတ်ရေးစီးနှုန်း ထည့်သွင်းထားခြင်း မရှိလျှင် ဆက်စပ်နေရာတစ်ခုစီကို ဤတန်ဖိုးဖြင့် စမ်းသပ်သည်။';
$ec_lang['lpn_ff_required_own']='ကိုယ်ပိုင် လိုအပ်သော မီးငြိမ်းသတ်ရေးစီးနှုန်း ရှိသည့် ဆက်စပ်နေရာများကို ထိုတန်ဖိုးဖြင့် အစားထိုး စမ်းသပ်သည်။ ၎င်းတို့၏ အရေအတွက် - {n}။';
$ec_lang['lpn_ff_required_node_tip']='ဤဆက်စပ်နေရာ ဝန်ဆောင်သော မြေအသုံးချမှုအတွက် သက်ဆိုင်ရာ မီးဘေးကာကွယ်ရေးကုဒ် သို့မဟုတ် မီးသတ်အာဏာပိုင်ထံမှ လိုအပ်သော မီးငြိမ်းသတ်ရေးစီးနှုန်း။ ဆက်စပ်နေရာကို မီးငြိမ်းသတ်ရေးစီးနှုန်း ခွဲခြမ်းစိတ်ဖြာမှု ဘောက်စ်ရှိ တန်ဖိုးဖြင့် စမ်းသပ်ရန် အလွတ်ထားပါ။';
$ec_lang['lpn_ff_residual']='ဆက်ထိန်းထားရမည့် ကျန်ရှိဖိအား';
$ec_lang['lpn_ff_residual_tip']='မီးငြိမ်းသတ်ရေးစီးနှုန်း ပေးဆောင်နေစဉ် ဆက်စပ်နေရာက ဆက်ထိန်းထားရမည့် ဖိအား။ AWWA M31 နှင့် NFPA 291 တို့သည် 20 psi (140 kPa) ကို သုံးသည်။';
$ec_lang['lpn_ff_design']='ဒီဇိုင်း စစ်ဆေးမှု (စနစ်အပေါ် သက်ရောက်မှု)';
$ec_lang['lpn_ff_design_tip']='ဆက်စပ်နေရာက ထိုရေစီးနှုန်းကို ပေးနိုင်မနိုင်ဆိုသည့် မေးခွန်းနှင့် သီးခြားမေးခွန်း - ထိုနေရာတွင် ထိုရေစီးနှုန်းကို ဆွဲယူထားစဉ် အခြားဆက်စပ်နေရာတစ်ခုခုသည် ၎င်း၏ အနည်းဆုံးဖိအားအောက် ကျသလား၊ သို့မဟုတ် ပိုက်လိုင်းတစ်ခုခုသည် ၎င်း၏ ရေအလျင်နှုန်းကန့်သတ်ချက်ကို ကျော်သလား။ ဤစစ်ဆေးမှုသည် နောက်ထပ်တွက်ချက်မှု မလိုအပ်ပါ။';
$ec_lang['lpn_ff_design_off']='မရှိ';
$ec_lang['lpn_ff_design_all']='အားလုံး';
$ec_lang['lpn_ff_design_selected']='ရွေးထားသည်များ';
$ec_lang['lpn_ff_design_no_selection']='ဒီဇိုင်းစစ်ဆေးမှု နယ်ပယ်ကို ရွေးချယ်ထားသည်များ အဖြစ် သတ်မှတ်ထားသော်လည်း အစိတ်အပိုင်း မည်သည့်အရာမျှ မရွေးချယ်ထားပါ။ မြေပုံပေါ်တွင် အစိတ်အပိုင်းများကို ရွေးချယ်ပါ သို့မဟုတ် အားလုံးကို ရွေးပါ။';
$ec_lang['lpn_ff_minpressure']='ခွင့်ပြုသော အနိမ့်ဆုံး စနစ် ဖိအား';
$ec_lang['lpn_ff_minpressure_tip']='အခြားဆက်စပ်နေရာတစ်ခုက ၎င်း၏ မီးငြိမ်းသတ်ရေးစီးနှုန်းကို ဆွဲယူနေစဉ်၊ ဤဖိအားအောက် ကျဆင်းသွားသော ဆက်စပ်နေရာကို ဒီဇိုင်းပြဿနာတစ်ခုအဖြစ် အစီရင်ခံမည်။';
$ec_lang['lpn_ff_maxvelocity']='ခွင့်ပြုထားသော အမြင့်ဆုံးအလျင်';
$ec_lang['lpn_ff_maxvelocity_tip']='မီးငြိမ်းသတ်ရေးစီးနှုန်းကို ဆွဲယူနေစဉ်၊ ဤအလျင်အထက် ရေစီးနေသော ပိုက်လိုင်းကို ဒီဇိုင်းပြဿနာတစ်ခုအဖြစ် အစီရင်ခံမည်။';
// HOW HYDRANT LOSSES ARE ACCOUNTED FOR, STATED IN THE INTERFACE rather than left to be assumed
// (Tom, 2026-08-25: "I want to be very explicit and transparent... about how we account if at all
// for hydrant losses beyond the node."). IT LEADS WITH THE METHOD, NOT WITH THE ABSENCE: Tom read
// the first wording as "no losses are accounted for at the raw node", which is a hole in the tool
// rather than the deliberate and standard choice it actually is.
$ec_lang['lpn_ff_accounting']='ဖိအားကို ဆက်စပ်နေရာတွင်ပင် မော်ဒယ်လုပ်သည်၊ ၎င်းမှာ ပုံမှန်နည်းလမ်းဖြစ်သည်။ ဟိုက်ဒရင့်၊ ၎င်း၏ ဘေးပိုက်နှင့် ၎င်း၏ နော်ဇယ်ကို မော်ဒယ်မလုပ်ထားသဖြင့် နော်ဇယ်ရှိ ဖိအားသည် node ရှိ ဖိအားထက် နည်းသည်။';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_native']='တွင်ပါ ဖြေရှင်းစက်ကို အသုံးပြုထားသည်။';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_epanet']='EPANET အင်ဂျင်ကို အသုံးပြုထားသည်။';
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
$ec_lang['lpn_ff_run_title']='မီးငြိမ်းသတ်ရေးစီးနှုန်း run';
$ec_lang['lpn_ff_calculate']='စတင်ရန်';
$ec_lang['lpn_ff_stop']='ရပ်တန့်ရန်';
$ec_lang['lpn_ff_working']='လုပ်ဆောင်နေဆဲ - ဆက်စပ်နေရာ {total} ခုအနက် {done} ခု။';
$ec_lang['lpn_ff_stopped']='ဆက်စပ်နေရာ {total} ခုအနက် {done} ခု ပြီးနောက် ရပ်တန့်သွားသည်။ အောက်ပါ အဖြေများသည် ပြီးစီးပြီးသား အဖြေများ ဖြစ်သည်။';
$ec_lang['lpn_ff_cost']='ဤ run သည် ကွန်ရက်တစ်ခုလုံးကို {solves} ကြိမ် ဖြေရှင်းခဲ့သည်။';
// The results are about the network as it stood when the run finished. Opening a different network
// still clears them; an edit to THIS one no longer does (Tom, 2026-09-21) -- the user decides when
// to look at fresh rings, with the Clear button below for whenever they want to do it themselves.
$ec_lang['lpn_ff_stale']='ပုံဆွဲချက် ပြောင်းလဲသွားသောကြောင့်၊ မီးငြိမ်းသတ်ရေးစီးနှုန်း အဖြေများကို ရှင်းလင်းလိုက်သည်။ ထပ်မံ Run ပါ။';
// Clears the rings on purpose -- the reader's own decision, not news the page has to break to them.
$ec_lang['lpn_ff_clear']='ဝိုင်းကွင်းများ ရှင်းလင်းရန်';
// **COUNTED THE SAME WAY THE ROWS ARE READ, or the summary contradicts the table above it.** The
// two failure modes are independent -- a junction can miss its fire flow AND pull its neighbours
// down -- so these three do not add up to the number of junctions, and that is correct rather than
// a rounding slip. Said as three separate facts for that reason.
$ec_lang['lpn_ff_summary']='ဆက်စပ်နေရာ {clean} ခုသည် စစ်ဆေးမှုအားလုံး အောင်မြင်သည်။ ဆက်စပ်နေရာ {fire} ခုသည် မီးငြိမ်းသတ်ရေးစီးနှုန်း မအောင်မြင်ပါ။ ဆက်စပ်နေရာ {design} ခုသည် စနစ်၏ ကျန်အပိုင်းကို ထိခိုက်သည်။';
$ec_lang['lpn_ff_summary_error']='ဖြေရှင်း၍ မရခဲ့သော ဆက်စပ်နေရာများ ({n})။';
// ONE WIDE TABLE, NOT TWO REPORTS (Tom, 2026-08-30, with a competitor's own table in front of him:
// "Normally they are kind of wide and they include the information from both tables in one table.")
// One run has always produced one result set holding both answers per junction, so two headings
// were this page showing its own architecture rather than the answer.
//
// THE HEADINGS ARE OURS, NOT THE COMPETITOR'S. Every column below is the MEANING of one of theirs
// written in this page's own words, and each is kept as narrow as the meaning allows: column width
// is king, and mid-word wrap is cheaper than a wide column.
$ec_lang['lpn_ff_report_all']='စစ်ဆေးခဲ့သော ဆက်စပ်နေရာ အားလုံး';
$ec_lang['lpn_ff_col_junction']='ဆက်စပ်နေရာ';
$ec_lang['lpn_ff_col_static']='တည်ငြိမ်ဖိအား';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_col_static_tip']='မီးငြိမ်းသတ်ရေးစီးနှုန်း မဆွဲယူမီ၊ စနစ်၏ ပုံမှန် လိုအင်များ ဆက်လည်ပတ်နေဆဲ ဤဆက်စပ်နေရာရှိ ဖိအား။ ၎င်းကို တိုင်းတာရန် မည်သည့်အရာမျှ ပိတ်ထားခြင်း မရှိသောကြောင့်၊ ၎င်းသည် စနစ်အတွက် စီးဆင်းမှုသုည ဖိအား မဟုတ်ပါ - ၎င်းသည် မြေပုံက ဤဆက်စပ်နေရာတွင် ပြသနေသော ဖိအားပင် ဖြစ်သည်။ AWWA M31 နှင့် NFPA 291 နှစ်ခုစလုံးက ဤဖတ်ချက်ကို static pressure ဟု ခေါ်ဆိုပြီး၊ မီးငြိမ်းသတ်ရေးစီးနှုန်း စမ်းသပ်မှု တစ်ခု၏ အစပြု နေရာ ဖြစ်သည်။';
$ec_lang['lpn_ff_col_available']='ရနိုင်သော စီးနှုန်း';
$ec_lang['lpn_ff_col_required']='လိုအပ်သော စီးနှုန်း';
$ec_lang['lpn_ff_col_residual']='ကျန်ရှိဖိအား';
$ec_lang['lpn_ff_col_atrequired']='လိုအပ်သည့်စီးနှုန်းတွင် ဖိအား';
$ec_lang['lpn_ff_col_affected']='အဆိုးဆုံး သက်ရောက်မှု';
$ec_lang['lpn_ff_col_limit']='ဒီဇိုင်း ကန့်သတ်ချက်';
// **THE CELL THAT SAYS THE QUESTION WAS NEVER ASKED.** A junction that cannot deliver the required
// flow is never checked for what it would pull down, because the design question is not asked at a
// flow that cannot be drawn (js/lpn-fireflow.js). That cell used to print the same dash a PASSING
// junction prints, where the dash means "checked, and nothing was pulled down" -- good news drawn
// as no news.
$ec_lang['lpn_ff_not_checked']='မစစ်ဆေးရသေးပါ';
// **THE CELL FOR A JUNCTION THAT FAILED BEFORE THE TEST BEGAN.** If the residual is already unmet
// with nothing drawn, no fire flow test is run at all -- there is no available flow, no residual at
// it and no pressure at the required flow, because none of those was ever measured. A dash said
// that in a way nobody could read. Tom, 2026-09-02: *"I agree that a word or two is better."*
$ec_lang['lpn_ff_static_failed']='တည်ငြိမ်ဖိအား မအောင်မြင်သောကြောင့် မစစ်ဆေးရပါ';
// **THE LAST COLUMN NAMES WHAT WENT WRONG RATHER THAN GRADING THE JUNCTION** (Tom, 2026-09-02:
// *"What if we call it Failure modes and it can have two words, Fire and Design?"*). The two are
// independent: a junction can fail to deliver its fire flow AND pull its neighbours down, and the
// old single verdict could only name one of them.
$ec_lang['lpn_ff_col_modes']='မအောင်မြင်မှု အမျိုးအစား';
$ec_lang['lpn_ff_mode_fire']='မီး';
$ec_lang['lpn_ff_mode_design']='ဒီဇိုင်း';
// Nothing went wrong. A word, not a blank: a blank in this column would read as "not tested".
$ec_lang['lpn_ff_mode_none']='မရှိ';
$ec_lang['lpn_ff_col_solves']='Run အကြိမ်ရေ';
// Which criterion the junction broke while drawing the required flow. A junction that broke nothing
// shows a dash, never one of these words.
$ec_lang['lpn_ff_limit_both']='ဖိအားနှင့် အလျင်';
$ec_lang['lpn_ff_atleast']='{flow} ထက် ပို၍';
$ec_lang['lpn_ff_more']='နှင့် ထပ်မံ {n} ခု ထိခိုက်ခဲ့သည်';
// Split from `lpn_ff_more` 2026-09-02 (Task 573 Wave 0). One string counted affected assets in
// the Worst effect cell and undisplayed junctions under the table; a gendered language must
// agree with one noun and would have been wrong at the other call site.
$ec_lang['lpn_ff_rows_more']='ဆက်စပ်နေရာ ထပ်မံ {n} ခုကို မပြပါ။';
$ec_lang['lpn_ff_rows_more_links']='မပြထားသော မျဉ်းများ - {n}။';
$ec_lang['lpn_ff_design_none']='စမ်းသပ်သော ဆက်စပ်နေရာတစ်ခုစီ၏ မီးငြိမ်းသတ်ရေးစီးနှုန်းကို အလှည့်ကျ ဆွဲယူစဉ် ဒီဇိုင်းစစ်ဆေးမှု နယ်ပယ်ရှိ မည်သည့်အရာမျှ ၎င်း၏ ကန့်သတ်ချက်များကို မကျော်လွန်ခဲ့ပါ။';
$ec_lang['lpn_ff_design_off_note']='ဤ run တွင် စနစ်၏ ကျန်အစိတ်အပိုင်းအပေါ် သက်ရောက်မှုကို မစစ်ဆေးခဲ့ပါ။';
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
$ec_lang['lpn_ff_iso']='Insurance Services Office (ISO) သည် ဟိုက်ဒရင့်တစ်ခုကို အများဆုံး {flow} အထိသာ တွက်ယူသည်။ ဆက်စပ်နေရာတစ်ခုသည် ဟိုက်ဒရင့် တစ်ခုထက်ပို၍ ကိုယ်စားပြုနိုင်သဖြင့် ထိုကန့်သတ်ချက်ကို ဤနေရာတွင် မသုံးပါ။';
// Every way a junction can fail to produce a number is named. None of them is ever shown as a flow
// of zero: "there is no available fire flow" and "the available fire flow is zero" are different
// facts, and only the first one is ever true.
$ec_lang['lpn_ff_err_at_rest']='မီးငြိမ်းသတ်ရေးစီးနှုန်း မဆွဲယူမီကတည်းက ကျန်ရှိဖိအားအောက် ကျဆင်းနေပြီ';
$ec_lang['lpn_ff_err_converge']='ကွန်ရက်၏ အဖြေ မတွေ့ရှိခဲ့ပါ။';
$ec_lang['lpn_ff_err_solve']='ဖြေရှင်းစက်က အမှားတစ်ခု အစီရင်ခံပြီး အဖြေ မပေးခဲ့ပါ။';
$ec_lang['lpn_ff_err_not_junction']='ဆက်စပ်နေရာ မဟုတ်ပါ';
$ec_lang['lpn_ff_err_unknown']='ရလဒ် မရှိပါ။ အမှားကုဒ် - {code}';

// ---- Water > Criticality analysis (Tom, 2026-09-30) -------------------------------------------
//
// Break each asset in turn, on a copy, and report what the system loses. "Criticality analysis" is
// the industry's term (WaterGEMS, InfoWater); EPANET has no such tool and no word for it. The run
// dialog, Run, Stop, the engine sentence and the cost line are fire flow's own keys.
//
// {n}, {done} and {total} are whole numbers; {pressure} is a pressure with its unit.
$ec_lang['lpn_crit_menu']='အရေးပါမှု ခွဲခြမ်းစိတ်ဖြာမှု…';
$ec_lang['lpn_crit_menu_tip']='ပိုက်လိုင်း၊ ရေတင်စက်နှင့် ဗားလ်တစ်ခုစီကို ကွန်ရက်မှ တစ်ခုပြီးတစ်ခု ဖယ်ရှားပြီး စနစ်အပေါ် သက်ရောက်မှုကို အစီရင်ခံပါ။';
$ec_lang['lpn_crit_title']='အရေးပါမှု ခွဲခြမ်းစိတ်ဖြာမှု';
$ec_lang['lpn_crit_intro']='အစိတ်အပိုင်းတစ်ခုစီကို ကွန်ရက်မှ အလှည့်ကျ ထုတ်ပယ်ပြီး ကွန်ရက်ကို ဖန်သားပြင်ပေါ်ရှိ အချိန်အဆင့်တွင် လှုပ်ရှားသော အခြေအနေ၌ ဖြေရှင်းသည်။ စီမံကိန်းတွင် မည်သည့်အရာမျှ မပြောင်းလဲပါ၊ လည်ပတ်မှုတစ်ခုလုံးကို မိတ္တူပေါ်တွင် ပြုလုပ်သည်။\n\nစီမံကိန်းတွင် အချိန်ကာလရှည် ပုံတူလည်ပတ်မှု ရှိလျှင် စမ်းသပ်သော အစီရင်ခံချိန်အဆင့်ကို လည်ပတ်မှုတစ်ခုလုံး ဟု သတ်မှတ်နိုင်သည်။ ထို့နောက် ပြတ်တောက်မှုတစ်ခုစီကို လည်ပတ်မှုအပြည့်အတွက် ပုံတူလည်ပတ်ပြီး ဇယားက အနိမ့်ဆုံး ဖိအားနှင့် ၎င်းဖြစ်ပေါ်သော အစီရင်ခံချိန်အဆင့်၊ ဆက်စပ်နေရာတစ်ခုခုက ခွင့်ပြုသော အနိမ့်ဆုံး ဖိအားအောက်တွင် ကုန်ဆုံးသော နာရီများ၊ ရေတိုက်တစ်ခု ပထမဆုံး ဗလာဖြစ်သော အစီရင်ခံချိန်အဆင့်နှင့် လည်ပတ်မှုတစ်လျှောက် မဖြည့်ဆည်းနိုင်သော အကြီးဆုံး လိုအင်တို့ကို အစီရင်ခံသည်။ အနိမ့်ဆုံး ဖိအားများကို ရေတိုက်တစ်ခု မဗလာဖြစ်မီမှသာ ဖတ်သည်။';
$ec_lang['lpn_crit_scope']='ဖြတ်တောက်မည့် မျဉ်းများ';
$ec_lang['lpn_crit_scope_tip']='ပိုက်လိုင်း၊ ရေတင်စက်နှင့် ဗားလ် အားလုံး၊ (သို့) မြေပုံပေါ်တွင် ရွေးထားသည်များသာ။ လည်ပတ်မစမီ အစုအဝေးကို ရွေးပါ။';
$ec_lang['lpn_crit_scope_all']='မျဉ်းအားလုံး';
$ec_lang['lpn_crit_scope_selected']='ရွေးထားသော မျဉ်းများ';
$ec_lang['lpn_crit_minpressure']='ခွင့်ပြုထားသော အနိမ့်ဆုံးဖိအား';
$ec_lang['lpn_crit_minpressure_tip']='၎င်းသည် မီးငြိမ်းသတ်ရေးစီးနှုန်း ခွဲခြမ်းစိတ်ဖြာမှု၏ ခွင့်ပြုသော အနိမ့်ဆုံး စနစ် ဖိအား သေတ္တာနှင့် တူညီသော ကိန်းဂဏန်းဖြစ်သည်။ ဤနေရာတွင် ပြောင်းလျှင် ထိုနေရာတွင်လည်း ပြောင်းသည်။';
$ec_lang['lpn_crit_col_asset']='အစိတ်အပိုင်း';
$ec_lang['lpn_crit_col_unserved']='ဝန်ဆောင်မှု မရသော လိုအင်';
$ec_lang['lpn_crit_col_cutoff']='ဖြတ်တောက်ခံရသော ဆက်စပ်နေရာများ';
$ec_lang['lpn_crit_col_below']='အနိမ့်ဆုံးအောက် ဆက်စပ်နေရာများ';
$ec_lang['lpn_crit_summary']='လိုအင်ကို ဝန်ဆောင်မှု မပေးနိုင်စေသော၊ ဆက်စပ်နေရာတစ်ခုကို ပေးသွင်းမှု မရှိစေသော သို့မဟုတ် ဆက်စပ်နေရာတစ်ခုကို {pressure} အောက် ကျဆင်းစေသော အစိတ်အပိုင်းများ ({n} / {total})။';
$ec_lang['lpn_crit_baseline_below']='ဘာမျှ မပျက်စီးဘဲ ၎င်းအောက် ရှိပြီးသား ဆက်စပ်နေရာများ - {n}။ ၎င်းတို့ကို မရေတွက်ပါ။';
$ec_lang['lpn_crit_working']='လုပ်ဆောင်နေသည် - အစိတ်အပိုင်း {total} ခုအနက် {done} ခု။';
$ec_lang['lpn_crit_stopped']='အစိတ်အပိုင်း {total} ခုအနက် {done} ခုပြီးနောက် ရပ်လိုက်သည်။ အောက်ပါ ရလဒ်များသည် ပြီးစီးပြီးသားများ ဖြစ်သည်။';
$ec_lang['lpn_crit_no_selection']='မည်သည့်မျဉ်းကိုမျှ မရွေးထားပါ။ မျဉ်းများကို ရွေးချယ်ပါ၊ (သို့) မျဉ်းအားလုံး ကို ရွေးပါ။';
$ec_lang['lpn_crit_no_links']='ဤပရောဂျက်တွင် မျဉ်း မရှိသေးသောကြောင့် ဖြတ်တောက်ရန် မည်သည့်အရာမျှ မရှိပါ။';
$ec_lang['lpn_crit_busy']='အခြား ခွဲခြမ်းစိတ်ဖြာမှုတစ်ခု လည်ပတ်နေသည်။ ၎င်းကို ရပ်ပါ၊ (သို့) ပြီးသည်အထိ စောင့်ပါ။';
$ec_lang['lpn_crit_skipped']='ရွေးထားသော အစိတ်အပိုင်း {n} ခုသည် မျဉ်းမဟုတ်သောကြောင့် ဖြတ်တောက်ခြင်း မပြုခဲ့ပါ။';
$ec_lang['lpn_crit_stale']='ပုံဆွဲထားမှု ပြောင်းလဲသွားသောကြောင့် အရေးပါမှု ခွဲခြမ်းစိတ်ဖြာမှု ရလဒ်များကို ရှင်းလင်းလိုက်သည်။ ထပ်မံ လည်ပတ်ပါ။';
$ec_lang['lpn_crit_skipdead']='အဆုံးသတ်ပိတ်ပိုက်များကို ကျော်ရန်';
$ec_lang['lpn_crit_skipdead_tip']='အဆုံးသတ်ပိတ်မျဉ်းဆိုသည်မှာ ၎င်းကို ဖယ်ထုတ်လျှင် ၎င်းမှတစ်ဆင့်သာ ရောက်နိုင်သော ဆက်စပ်နေရာများ ဖြတ်တောက်ခံရပြီး၊ ၎င်း၏ အဝေးဘက်တွင် ရေကန် (သို့) ရေတိုက် မရှိသော မျဉ်း ဖြစ်သည်။ ၎င်း၏ ဆုံးရှုံးမှုသည် ၎င်းနောက်ရှိ အရာအားလုံး ဖြစ်သောကြောင့် ၎င်းကို မဖြေရှင်းပါ။ အနှစ်ချုပ်က မည်မျှ ကျော်ခဲ့သည်ကို ပြောပြသည်။';
$ec_lang['lpn_crit_skipped_dead']='ကျော်ခဲ့သော အဆုံးသတ်ပိတ်မျဉ်းများ - {n}။ တစ်ခုစီသည် ၎င်းနောက်ရှိ အရာအားလုံးကို ဖြတ်တောက်သည်။';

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
$ec_lang['lpn_ds_menu']='လိုအင် စကေးချဲ့ခြင်း…';
$ec_lang['lpn_ds_menu_tip']='ကွန်ရက်မိတ္တူတစ်ခုပေါ်တွင် လိုအင်များကို မြှောက်ပြီး ဖိအားများနှင့် ရေအလျင်နှုန်းများကို ကြည့်ပါ၊ သို့မဟုတ် စနစ်ထမ်းနိုင်သော အကြီးဆုံး လိုအင်စကေးကို ရှာပါ။';
$ec_lang['lpn_ds_title']='လိုအင် စကေးချဲ့ခြင်း';
$ec_lang['lpn_ds_intro']='ရွေးထားသော ဆက်စပ်နေရာများရှိ လိုအင်များကို လိုအင် စကေးဖြင့် မြှောက်ပြီး ဖိအားများနှင့် အလျင်များကို ကြည့်ရန် လည်ပတ်ရန် ခလုတ်ကို နှိပ်ပါ။\n\nဤဆက်စပ်နေရာအားလုံးက ခွင့်ပြုသော အနိမ့်ဆုံး ဖိအားကို အနည်းဆုံး ထိန်းထားနိုင်သည့် အကြီးဆုံး လိုအင် စကေးကို {step} အနီးဆုံးသို့ ရှာရန် ရှာဖွေရန် ခလုတ်ကို နှိပ်ပါ၊ ၎င်းသည် 0 မှ {max} အထိ ရှာသည်။\n\nနှစ်ခုစလုံးသည် ကွန်ရက်၏ မိတ္တူပေါ်တွင် ဖန်သားပြင်ပေါ်ရှိ အချိန်အဆင့်၌ လှုပ်ရှားသော အခြေအနေတွင် ဖြေရှင်းသဖြင့် သင့်စီမံကိန်းတွင် မည်သည့်အရာမျှ မပြောင်းလဲပါ။ ပုံမှန်အားဖြင့် ဖန်သားပြင်ပေါ်ရှိ အချိန်အဆင့်ကိုသာ စကေးချဲ့ပြီး အဆင့်များနှင့် အနေအထားများကို ၎င်းမှ ယူသည်။ စီမံကိန်းတွင် အချိန်ကာလရှည် ပုံတူလည်ပတ်မှု ရှိလျှင် လည်ပတ်မှုတစ်ခုလုံးတွင် လိုအင်များကို စကေးချဲ့ရန် စမ်းသပ်သော အစီရင်ခံချိန်အဆင့်ကို လည်ပတ်မှုတစ်ခုလုံး ဟု သတ်မှတ်ပါ: အစီရင်ခံချိန်အဆင့်တိုင်းကို အကဲဖြတ်ပြီး ဗလာဖြစ်သော ရေတိုက်သည် စကေးကို ကျရှုံးစေကာ အဖြေက ကန့်သတ်သော အစီရင်ခံချိန်အဆင့်ကို အမည်ပေးသည်။';
$ec_lang['lpn_ds_scope']='စကေးချဲ့မည့် ဆက်စပ်နေရာများ';
$ec_lang['lpn_ds_head_scale']='လိုအင်များကို စကေးချဲ့ရန်';
$ec_lang['lpn_ds_multiplier']='လိုအင်စကေး';
$ec_lang['lpn_ds_multiplier_tip']='လိုအင်တစ်ခုစီကို မြှောက်သည့် ကိန်း၊ 1.5 သည် 50% တိုးခြင်း ဖြစ်သည်။ ၎င်းသည် လက်ရှိအခြေအနေ၏ လိုအင်မြှောက်ကိန်းအပြင် ထပ်မံသက်ရောက်ပြီး ထိုမြှောက်ကိန်းသည် လိုအင်များထဲတွင် ပါပြီးသားဖြစ်သည်၊ ၎င်းကို ပရောဂျက်တွင် ဘယ်တော့မျှ မသိမ်းပါ။';
$ec_lang['lpn_ds_head_search']='စနစ်က မည်သည့် လိုအင်စကေးကို ထမ်းနိုင်သနည်း။';
$ec_lang['lpn_ds_head_search_selected']='ဤဆက်စပ်နေရာများက မည်သည့် လိုအင်စကေးကို ထမ်းနိုင်သနည်း။';
$ec_lang['lpn_ds_outside_below']='လိုအင်စကေး {m} တွင် မရွေးချယ်ထားသော ဆက်စပ်နေရာများအနက် {pressure} အောက်ရှိသည်များ - {n} ({ids})။ ၎င်းတို့သည် ဤအဖြေကို မကန့်သတ်ပါ။';
$ec_lang['lpn_ds_holds_max']='✓ ရှာဖွေမှု၏ အပေါ်ဆုံး လိုအင်စကေး {max} အထိ ဆက်စပ်နေရာတိုင်းတွင် {pressure} ကို ထိန်းထားသည်။';
$ec_lang['lpn_ds_below_zero']='⚠ စကေးချဲ့ထားသော လိုအင်များ သုညဖြစ်နေသည့်တိုင် အနည်းဆုံး ဆက်စပ်နေရာတစ်ခုသည် {pressure} အောက်တွင် ရှိသည်။';
$ec_lang['lpn_ds_found']='✓ စစ်ဆေးထားသော ဆက်စပ်နေရာတိုင်းသည် လိုအင်စကေး {m} အထိ အနည်းဆုံး {pressure} ကို ထိန်းထားသည်။';
$ec_lang['lpn_ds_found_below']='⚠ ထည့်သွင်းထားသည့်အတိုင်း လိုအင်များ (လိုအင်စကေး 1) တွင် အနည်းဆုံး ဆက်စပ်နေရာတစ်ခုသည် {pressure} အောက်တွင် ရှိသည်။ ဆက်စပ်နေရာတိုင်းကို {pressure} သို့မဟုတ် ထို့ထက်မြင့်စွာ ထိန်းထားသည့် အကြီးဆုံး လိုအင်စကေးမှာ {m} ဖြစ်သည်။';
$ec_lang['lpn_ds_search_stopped']='အဖြေမတွေ့မီ ရှာဖွေမှုကို ရပ်လိုက်သည်။';
$ec_lang['lpn_ds_lowest_at']='လိုအင်စကေး {m} တွင် အနိမ့်ဆုံးဖိအားမှာ ဆက်စပ်နေရာ {id} တွင် {pressure} ဖြစ်သည်။';
$ec_lang['lpn_ds_nosolve_at']='လိုအင်စကေး {m} တွင် ကွန်ရက်က အဖြေ မပေးပါ။ {reason}';
$ec_lang['lpn_ds_scale_ok']='✓ လိုအင်စကေး {m} တွင် ဆက်စပ်နေရာတိုင်းသည် {pressure} ကို ထိန်းထားသည်။';
$ec_lang['lpn_ds_scale_below']='⚠ လိုအင်စကေး {m} တွင် {pressure} အောက်ရှိသော ဆက်စပ်နေရာများ - {n}။';
$ec_lang['lpn_ds_scaled_selected']='စကေးချဲ့ပြီး စစ်ဆေးထားသော ဆက်စပ်နေရာများ - {n}။';
$ec_lang['lpn_ds_head_lowest']='အနိမ့်ဆုံးဖိအားများ';
$ec_lang['lpn_ds_head_velocity']='အမြင့်ဆုံး ရေအလျင်နှုန်းများ';
$ec_lang['lpn_ds_col_link']='မျဉ်း';
$ec_lang['lpn_ds_col_scaled']='စကေးချဲ့';
$ec_lang['lpn_ds_col_scaled_tip']='လိုအင်များကို လိုအင်စကေးဖြင့် မြှောက်ထားသည့်အခါ။';
$ec_lang['lpn_ds_col_unscaled']='မချဲ့';
$ec_lang['lpn_ds_col_unscaled_tip']='ဤအချိန်အဆင့်တွင် လက်ရှိအခြေအနေ၏ လိုအင်များ ရှိသည့်အတိုင်း၊ မြေပုံပြသော တန်ဖိုးအတိုင်း။';
$ec_lang['lpn_ds_no_junctions']='ဤပရောဂျက်တွင် ဆက်စပ်နေရာ မရှိသေးသဖြင့် စကေးချဲ့စရာ လိုအင် မရှိပါ။';
$ec_lang['lpn_ds_skipped']='ဆက်စပ်နေရာ မဟုတ်သဖြင့် မူလအတိုင်း ထားခဲ့သော ရွေးချယ်ထားသည့် အစိတ်အပိုင်းများ - {n}။';
$ec_lang['lpn_ds_bad_multiplier']='သုည သို့မဟုတ် ထို့ထက်ကြီးသော လိုအင်စကေးကို ထည့်သွင်းပါ၊ ဥပမာ 1.5။';
$ec_lang['lpn_ds_stale']='ပုံဆွဲမှု ပြောင်းလဲသွားသဖြင့် လိုအင်စကေးချဲ့ခြင်း ရလဒ်များကို ရှင်းလင်းလိုက်သည်။ ထပ်မံ လည်ပတ်ပါ။';
$ec_lang['lpn_analyze_at_time']='အချိန်အဆင့် - {time}။';
$ec_lang['lpn_analyze_time_moved']='⚠ ဤသည်ကို {time} တွင် တွက်ချက်ခဲ့ပြီး ယခု နာရီသည် {now} တွင် ရှိသည်။ မျက်နှာပြင်ပေါ်ရှိ အချိန်အဆင့်အတွက် ထပ်မံ လည်ပတ်ပါ။';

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
$ec_lang['lpn_file_import_survey']='တိုင်းတာထားသော အမှတ်များ…';
$ec_lang['lpn_file_import_survey_tip']='စာသားဖိုင်မှ စစ်တမ်းကောက်ယူထားသော အမှတ်စာရင်းကို ဖတ်ပြီး အမှတ်တစ်ခုစီတွင် ဆက်စပ်နေရာတစ်ခု ပြုလုပ်ပါ၊ ဖိုင်က မဖော်ပြသည့်အရာအားလုံးအတွက် အစိတ်အပိုင်းအသစ် ဆက်တင်များကို သုံးသည်။ ဖော်ပြချက်ကို ကွင်းဆင်းကုဒ်များအဖြစ် ဖတ်ရန် ကို အမှန်ခြစ်မထားလျှင် ပိုက်လိုင်း မဆွဲပါ၊ ကျော်သွားသော အတန်းတိုင်းကို အစီရင်ခံသည်။ သြဒီနိတ်များကို ဤပရောဂျက် သုံးပြီးသား သြဒီနိတ်စနစ်ဖြင့် ဖတ်ပြီး ပထဝီအညွှန်းတပ်ထားသည်ဖြစ်စေ မဖြစ်စေ အတူတူဖြစ်သည်။';
// GeoJSON import of Shapes (Task 779). Only points, lines and polygons come in, as Shapes; the
// network is imported from an EPANET file. Every feature not imported is named in the report.
$ec_lang['lpn_file_import_shapes']='GeoJSON ဖိုင်…';
$ec_lang['lpn_file_import_shapes_tip']='GeoJSON ဖိုင်၏ အမှတ်များ၊ မျဉ်းများနှင့် ပိုလီဂွန်များကို ဤစီမံကိန်းထဲသို့ ရေးဆွဲပုံများအဖြစ် ဖတ်ပါ။ ဖိုင်ရှိ ကွန်ရက် အစိတ်အပိုင်းများကို မတင်သွင်းပါ၊ ကွန်ရက်ကို ဖိုင်၊ တင်သွင်းရန်၊ ကွန်ရက်၊ EPANET ဖိုင် သို့မဟုတ် ဖိုင်၊ တင်သွင်းရန်၊ ကွန်ရက်၊ GeoJSON ဖိုင်ဖြင့် တင်သွင်းပါ။ စီမံကိန်းသည် ဘူမိနေရာချထားပြီး ဖြစ်ရမည် သို့မဟုတ် သြဒီနိတ်စနစ်ကို ဖော်ပြထားရမည်။';
$ec_lang['lpn_file_import_gjnet']='GeoJSON ဖိုင်…';
$ec_lang['lpn_file_import_gjnet_tip']='GeoJSON ဖိုင်တစ်ခုကို ပရောဂျက်အသစ်အဖြစ် ဖွင့်ပါ။ အမှတ်များကို ဆက်စပ်နေရာများ၊ ရေကန်များ သို့မဟုတ် ရေတိုက်များအဖြစ်လည်းကောင်း၊ လိုင်းများကို ပိုက်များအဖြစ်လည်းကောင်း တင်သွင်းသည်။ ဤစာမျက်နှာမှ ထုတ်ယူထားသော ဖိုင်ကို ရေးထားသည့်အတိုင်း ဖတ်သည်၊ အခြားဖိုင်တိုင်းအတွက် အဆင့်တစ်ခုက ၎င်း၏ ကွက်များကို ဂုဏ်သတ္တိများနှင့် ယူနစ်များသို့ ချိတ်ဆက်ပေးသည်။';
$ec_lang['lpn_gjnet_refuse_crs']='{file} က သြဒီနိတ်စနစ် {crs} ကို ဖော်ပြသည်။ GeoJSON တည်နေရာများသည် WGS 84 လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ် (RFC 7946) ဖြစ်ပြီး ဤစာမျက်နှာသည် အခြားစနစ်မှ GeoJSON ဖိုင်ကို မပြောင်းပေးပါ။ GIS မှ အလွှာကို EPSG:4326 (WGS 84) ဖြင့် ထုတ်ယူပြီး ထိုဖိုင်ကို တင်သွင်းပါ။';
$ec_lang['lpn_gjnet_refuse_empty']='{file} တွင် အမှတ် သို့မဟုတ် လိုင်း မပါပါ။';
$ec_lang['lpn_gjnet_target_node_type']='နေရာ အမျိုးအစား';
$ec_lang['lpn_gjnet_target_custom']='စိတ်ကြိုက် ဂုဏ်သတ္တိ';
$ec_lang['lpn_gjnet_target_skip']='မတင်သွင်းပါနှင့်';
$ec_lang['lpn_gjnet_points_heading']='အမှတ်ကွက်များ (ဆက်စပ်နေရာများ၊ ရေကန်များနှင့် ရေတိုက်များ)';
$ec_lang['lpn_gjnet_lines_heading']='လိုင်းကွက်များ (ပိုက်များ)';
$ec_lang['lpn_gjnet_no_fields']='ဤအင်္ဂါရပ်များတွင် ဂုဏ်ရည်ကွက်များ မရှိပါ။';
$ec_lang['lpn_gjnet_col_field']='ကွက်';
$ec_lang['lpn_gjnet_col_example']='ဥပမာ';
$ec_lang['lpn_gjnet_col_fills']='ဖြည့်သည်';
$ec_lang['lpn_gjnet_col_unit']='ယူနစ်';
$ec_lang['lpn_gjnet_beta']='Beta - အကြံပြုချက် တောင်းခံသည်';
$ec_lang['lpn_gjnet_beta_tip']='ဤတင်သွင်းမှုကို GIS ပရိုဂရမ်များမှ ဖိုင်အနည်းငယ်တွင်သာ စမ်းသပ်ထားသည်။ ပြဿနာတစ်ခု အစီရင်ခံရန် သို့မဟုတ် ပြောင်းလဲမှုတစ်ခု အကြံပြုရန် စာမျက်နှာပေါ်ရှိ {button} ကို နှိပ်ပြီး ဖိုင်ကို ဖော်ပြပါ။';
$ec_lang['lpn_gjnet_intro']='အမှတ် {points} ခုနှင့် လိုင်း {lines} ခု တွေ့ရှိသည်။ အမှတ်များကို ဆက်စပ်နေရာများ၊ ရေကန်များ သို့မဟုတ် ရေတိုက်များအဖြစ်လည်းကောင်း၊ လိုင်းများကို ပိုက်များအဖြစ်လည်းကောင်း တင်သွင်းသည်။ ကွက်တစ်ခုစီ ဖြည့်မည့် ဂုဏ်သတ္တိနှင့် ဂဏန်းတစ်ခုစီ၏ ယူနစ်ကို ရွေးပါ။';
$ec_lang['lpn_gjnet_other']='အင်္ဂါရပ် {n} ခုသည် အမှတ်လည်းမဟုတ် လိုင်းလည်းမဟုတ်သဖြင့် မတင်သွင်းပါ၊ အစီရင်ခံစာက ၎င်းတို့ကို စာရင်းပြသည်။';
$ec_lang['lpn_gjnet_tolerance']='ဆက်သွယ်ခွင့်ပြုအကွာ (m)';
$ec_lang['lpn_gjnet_tolerance_tip']='အမှတ်တစ်ခု သို့မဟုတ် အခြားလိုင်းအဆုံးတစ်ခုနှင့် ဤအကွာအဝေးအတွင်းရှိ လိုင်းအဆုံးကို ၎င်းနှင့် ချိတ်ဆက်သည်။ အမှတ်တိုင်းမှ ဤထက်ပိုဝေးသော လိုင်းအဆုံးသည် ဆက်စပ်နေရာအသစ်တစ်ခု ရသည်။';
$ec_lang['lpn_gjnet_working']='{file} ကို တင်သွင်းနေသည်…';
$ec_lang['lpn_gjnet_title']='GeoJSON ကွန်ရက် တင်သွင်းခြင်း - {file}';
$ec_lang['lpn_gjnet_report_lead']='တင်သွင်းစဉ်အတွင်း ပြုလုပ်ခဲ့သော ပြောင်းလဲမှုတိုင်းနှင့် မတင်သွင်းသော အင်္ဂါရပ်တိုင်းကို အကြောင်းရင်းနှင့်အတူ အောက်တွင် စာရင်းပြထားသည်-';
$ec_lang['lpn_gjnet_and_more']='နှင့် နောက်ထပ် {n} ခု';
$ec_lang['lpn_gjnet_note_crs']='ဖိုင်က သြဒီနိတ်စနစ် {crs} ကို ဖော်ပြသည်၊ ၎င်းမှာ RFC 7946 လိုအပ်သော စနစ်ဖြစ်သည့် WGS 84 လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ် ဖြစ်သည်။ တည်နေရာများကို ဖော်ပြထားသည့်အတိုင်း ဖတ်ခဲ့သည်။';
$ec_lang['lpn_gjnet_note_crs_nad83']='ဖိုင်က NAD83 (EPSG:4269) ကို ဖော်ပြသည်။ ၎င်း၏ တည်နေရာများကို WGS 84 အဖြစ် ဖတ်ခဲ့ပြီး NAD83 နေရာချထားသည့်နေရာမှ 1 မှ 2 m ခန့်အတွင်း ရောက်သည်။';
$ec_lang['lpn_gjnet_note_skip_geometry']='မတင်သွင်းခဲ့ပါ- အင်္ဂါရပ်သည် အမှတ် သို့မဟုတ် လိုင်း မဟုတ်ပါ။';
$ec_lang['lpn_gjnet_note_skip_kind']='မတင်သွင်းခဲ့ပါ- အင်္ဂါရပ်က node_type သို့မဟုတ် link_type မဖော်ပြထားပါ။';
$ec_lang['lpn_gjnet_note_skip_position']='မတင်သွင်းခဲ့ပါ- တည်နေရာသည် မှန်ကန်သော လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ် မဟုတ်ပါ။';
$ec_lang['lpn_gjnet_note_skip_id']='မတင်သွင်းခဲ့ပါ- အမည်သည် မှန်ကန်သော ID မဟုတ်ပါ၊ သို့မဟုတ် အမျိုးအစားတူ အခြားအစိတ်အပိုင်းက ၎င်းကို သုံးထားသည်။';
$ec_lang['lpn_gjnet_note_skip_no_node']='မတင်သွင်းခဲ့ပါ- အမည်ပေးထားသော အစ သို့မဟုတ် အဆုံးနေရာသည် ဖိုင်ထဲတွင် မရှိပါ။';
$ec_lang['lpn_gjnet_note_skip_loop']='မတင်သွင်းခဲ့ပါ- လိုင်း၏ အဆုံးနှစ်ဖက်စလုံးသည် တူညီသောနေရာနှင့် ချိတ်ဆက်သည်။';
$ec_lang['lpn_gjnet_note_id_new']='ဤအင်္ဂါရပ်များက မှန်ကန်သော ID မဖော်ပြထားသဖြင့် ကွင်းစကွင်းပိတ်ထဲတွင် ပြထားသော ID ကို သတ်မှတ်ပေးခဲ့သည်။';
$ec_lang['lpn_gjnet_note_id_dup']='ဤ ID များကို အမျိုးအစားတူ အင်္ဂါရပ်တစ်ခုထက်ပိုက ဖော်ပြထားသည်။ နောက်ပိုင်း အင်္ဂါရပ်တစ်ခုစီကို ကွင်းစကွင်းပိတ်ထဲတွင် ပြထားသော ID ဖြင့် သတ်မှတ်ပေးခဲ့သည်။';
$ec_lang['lpn_gjnet_note_unmapped_id_point']='အမှတ် ID အတွက် ကွက်တစ်ခုမျှ မရွေးခဲ့သဖြင့် အမှတ်မှ တင်သွင်းသော နေရာတိုင်းကို ID တစ်ခု သတ်မှတ်ပေးခဲ့သည်။';
$ec_lang['lpn_gjnet_note_unmapped_id_line']='လိုင်း ID အတွက် ကွက်တစ်ခုမျှ မရွေးခဲ့သဖြင့် ပိုက်တိုင်းကို ID တစ်ခု သတ်မှတ်ပေးခဲ့သည်။';
$ec_lang['lpn_gjnet_note_skip_short']='မတင်သွင်းခဲ့ပါ- လိုင်းတစ်ခုတွင် တည်နေရာ အနည်းဆုံး နှစ်ခု လိုအပ်သည်။';
$ec_lang['lpn_gjnet_note_elev_taken']='ဤနေရာများက အမြင့် မဖော်ပြထားပါ။ တစ်ခုစီကို ကွင်းစကွင်းပိတ်ထဲတွင် ပြထားသော နေရာ၏ အမြင့်ကို ပေးခဲ့သည်- လိုင်းအဆုံးတွင် ထည့်ထားသော ဆက်စပ်နေရာအတွက် ၎င်း၏ပိုက်၏ တစ်ဖက်အဆုံးရှိ နေရာ၊ မဟုတ်လျှင် အမြင့်ကို ဖော်ပြထားသော အနီးဆုံးနေရာ။';
$ec_lang['lpn_gjnet_note_default_elev_added']='ဤဆက်စပ်နေရာများကို လိုင်းအဆုံးများတွင် ထည့်ထားပြီး ဖိုင်ထဲရှိ နေရာတစ်ခုမျှ အမြင့်မဖော်ပြထားသောကြောင့် မူလအမြင့် {value} ရှိသည်။';
$ec_lang['lpn_gjnet_note_demand_kept']='ရေကန် သို့မဟုတ် ရေတိုက်တွင် လိုအင် မရှိသောကြောင့် ဤနေရာများတွင် ဖော်ပြထားသော လိုအင်ကို စိတ်ကြိုက် ဂုဏ်သတ္တိ {key} အဖြစ် ထိန်းထားခဲ့သည်။';
$ec_lang['lpn_gjnet_note_parts']='အပိုင်းများစွာပါ ဤလိုင်းများတွင် မချိတ်ဆက်ထားသော အပိုင်းများ ရှိပြီး အပိုင်းတစ်ခုစီအတွက် ပိုက်တစ်ခုစီအဖြစ် တင်သွင်းခဲ့သည်။';
$ec_lang['lpn_gjnet_note_parts_points']='အမှတ်များစွာပါ ဤအင်္ဂါရပ်များကို အမှတ်တစ်ခုစီအတွက် နေရာတစ်ခုစီအဖြစ် တင်သွင်းခဲ့သည်။';
$ec_lang['lpn_gjnet_note_junction_added']='လိုင်းအဆုံးသည် အမှတ်တစ်ခု၏ {tol} အတွင်း မရှိသည့်နေရာတွင် ဤဆက်စပ်နေရာများကို ထည့်ခဲ့သည်။ တစ်ခုစီတွင် မူလ အခြေခံလိုအင် ရှိသည်။';
$ec_lang['lpn_gjnet_note_end_moved']='ဤပိုက်များတွင် အမှတ်တစ်ခု သို့မဟုတ် အခြားလိုင်းအဆုံးတစ်ခု၏ {tol} အတွင်း၌ အဆုံးတစ်ခုရှိသော်လည်း ၎င်းပေါ်တွင် မဟုတ်ပါ။ အဆုံးကို ၎င်းနှင့် ချိတ်ဆက်ခဲ့သည်၊ အကြီးဆုံးအကွာအဝေးမှာ {dist} ဖြစ်သည်။';
$ec_lang['lpn_gjnet_note_end_on_pipe']='ဤလိုင်းအဆုံးများသည် ကွင်းစကွင်းပိတ်ထဲတွင် ပြထားသော ပိုက်ပေါ်တွင် ရှိသော်လည်း ၎င်း၏အဆုံးတွင် မဟုတ်သဖြင့် ၎င်းနှင့် မချိတ်ဆက်ပါ။';
$ec_lang['lpn_gjnet_note_z']='ဤအမှတ်များက တတိယသြဒီနိတ်တစ်ခု ဖော်ပြထားသော်လည်း မတင်သွင်းခဲ့ပါ။';
$ec_lang['lpn_gjnet_note_default_elev']='ဤနေရာများက အမြင့် မဖော်ပြထားသဖြင့် မူလအမြင့် {value} ရှိသည်။';
$ec_lang['lpn_gjnet_note_unmapped_elev']='အမြင့်အတွက် ကွက်တစ်ခုမျှ မရွေးခဲ့သဖြင့် နေရာတိုင်းတွင် မူလအမြင့် {value} ရှိပြီး အလိုအလျောက် အလျားများတွင် အမြင့်ကွာခြားချက် မပါပါ။';
$ec_lang['lpn_gjnet_note_default_demand']='ဤဆက်စပ်နေရာများက အခြေခံလိုအင် မဖော်ပြထားသဖြင့် မူလ အခြေခံလိုအင် {value} ရှိသည်။';
$ec_lang['lpn_gjnet_note_unmapped_demand']='အခြေခံလိုအင်အတွက် ကွက်တစ်ခုမျှ မရွေးခဲ့သဖြင့် ဆက်စပ်နေရာတိုင်းတွင် မူလ အခြေခံလိုအင် {value} ရှိသည်။';
$ec_lang['lpn_gjnet_note_default_diameter']='ဤပိုက်များက အချင်း မဖော်ပြထားသဖြင့် မူလအချင်း {value} ရှိသည်။';
$ec_lang['lpn_gjnet_note_unmapped_diameter']='အချင်းအတွက် ကွက်တစ်ခုမျှ မရွေးခဲ့သဖြင့် ပိုက်တိုင်းတွင် မူလအချင်း {value} ရှိသည်။';
$ec_lang['lpn_gjnet_note_default_roughness']='ဤပိုက်များက ကြမ်းတမ်းမှု မဖော်ပြထားသဖြင့် မူလကြမ်းတမ်းမှု {value} ရှိသည်။';
$ec_lang['lpn_gjnet_note_unmapped_roughness']='ကြမ်းတမ်းမှုအတွက် ကွက်တစ်ခုမျှ မရွေးခဲ့သဖြင့် ပိုက်တိုင်းတွင် မူလကြမ်းတမ်းမှု {value} ရှိသည်။';
$ec_lang['lpn_gjnet_note_default_k']='ဤပိုက်များက ဒေသဆိုင်ရာ ဆုံးရှုံးမှုကိန်း မဖော်ပြထားသဖြင့် EPANET ဖိုင်တစ်ခုက မဖော်ပြသည့်အခါကဲ့သို့ တစ်ခုစီတွင် 0 ရှိသည်။';
$ec_lang['lpn_gjnet_note_unmapped_k']='ဒေသဆိုင်ရာ ဆုံးရှုံးမှုကိန်းအတွက် ကွက်တစ်ခုမျှ မရွေးခဲ့သဖြင့် EPANET ဖိုင်တစ်ခုက မဖော်ပြသည့်အခါကဲ့သို့ ပိုက်တိုင်းတွင် 0 ရှိသည်။';
$ec_lang['lpn_gjnet_note_default_tank']='ဤရေတိုက်များတွင် မူလရေအနက်များနှင့် ရေတိုက်အချင်း ရှိသည်။';
$ec_lang['lpn_gjnet_note_length_auto']='ဤပိုက်များက အလျား မဖော်ပြထားပါ။ အလျားတစ်ခုစီကို လိုင်းမှ တွက်ချက်သည် (အလိုအလျောက်)။';
$ec_lang['lpn_gjnet_note_unmapped_length']='အလျားအတွက် ကွက်တစ်ခုမျှ မရွေးခဲ့သဖြင့် ပိုက်အလျားတိုင်းကို လိုင်းမှ တွက်ချက်သည် (အလိုအလျောက်)။';
$ec_lang['lpn_gjnet_note_value_unread']='ဤတန်ဖိုးများသည် ဂဏန်းမဟုတ်ပါ သို့မဟုတ် မသိရှိသဖြင့် မသုံးခဲ့ပါ။';
$ec_lang['lpn_gjnet_note_field_skipped']='ဤကွက်များကို ရွေးချယ်ထားသည့်အတိုင်း မတင်သွင်းခဲ့ပါ။';
$ec_lang['lpn_gjnet_note_field_custom']='ဤကွက်များကို စိတ်ကြိုက် ဂုဏ်သတ္တိများအဖြစ် တင်သွင်းခဲ့သည်။';
$ec_lang['lpn_gjnet_note_results']='ဖိုင်ထဲရှိ ရလဒ်များကို မတင်သွင်းခဲ့ပါ။ တွက်ချက်ရန် က ၎င်းတို့ကို ပြန်တွက်သည်။';
$ec_lang['lpn_gjnet_note_demand_rows']='ဤဆက်စပ်နေရာများတွင် လိုအင်တန်း တစ်ခုထက်ပို ရှိခဲ့သည်။ GeoJSON ဖိုင်တွင် ပထမတစ်ခုသာ ထားနိုင်သဖြင့် ၎င်းကို တင်သွင်းခဲ့သည်။';
$ec_lang['lpn_gjnet_note_pipe_type']='ဤပိုက်များက ကွင်းစကွင်းပိတ်ထဲတွင် ပြထားသော ပိုက်အမျိုးအစားကို ဖော်ပြထားပြီး GeoJSON ဖိုင်သည် ၎င်း၏ အဓိပ္ပာယ်ဖွင့်ဆိုချက်ကို မသိမ်းထားပါ။ ပိုက်အမျိုးအစားကို မတင်သွင်းခဲ့ပါ၊ ဖိုင်ထဲတွင် ဖော်ပြထားသော အချင်းနှင့် ကြမ်းတမ်းမှုကိုသာ တင်သွင်းခဲ့သည်။';
$ec_lang['lpn_gjnet_note_pattern_conflict']='ဤပုံစံများကို မတူသော အင်္ဂါရပ်များတွင် မတူသော မြှောက်ကိန်းများဖြင့် ဖော်ပြထားသည်။ ပထမတစ်ခုကို သုံးခဲ့သည်။';
$ec_lang['lpn_gjnet_note_end_off_node']='ဤမျဉ်းတစ်ခုစီ၏ လိုင်းသည် ၎င်း၏နေရာတွင် မစသလို မဆုံးပါ။ နေရာ၏ တည်နေရာကို သုံးခဲ့သည်။';
$ec_lang['lpn_gjnet_note_not_held']='GeoJSON ဖိုင်တွင် ထိန်းချုပ်မှုများ၊ စည်းမျဉ်းများ၊ အချိန်ဆက်တင်များ၊ စာသား အစိတ်အပိုင်းများ၊ EPANET ရွေးချယ်စရာများ သို့မဟုတ် ပိုက်အမျိုးအစား၊ ဖစ်တင်များနှင့် ထိရောက်မှု မျဉ်းကွေး စာရင်းများ မပါသဖြင့် ၎င်းတို့တစ်ခုမျှ မတင်သွင်းခဲ့ပါ။';
$ec_lang['lpn_geojson_import_done']='{file} မှ ရေးဆွဲပုံ {n} ခု တင်သွင်းခဲ့သည်။';
$ec_lang['lpn_geojson_import_done_one']='{file} မှ ရေးဆွဲပုံ တစ်ခု တင်သွင်းခဲ့သည်။';
$ec_lang['lpn_geojson_import_renamed']='ဖီးချာအမည် {n} ခုကို ရေးဆွဲပုံ ID အဖြစ် သုံး၍မရပါ။ ရေးဆွဲပုံတစ်ခုစီကို အခြား ID ပေးထားပြီး ၎င်း၏ ဖီးချာအမည်ကို ဆက်ထားသည် - {list}။';
$ec_lang['lpn_geojson_import_renamed_one']='ဖီးချာအမည် တစ်ခုကို ရေးဆွဲပုံ ID အဖြစ် သုံး၍မရပါ။ ရေးဆွဲပုံကို အခြား ID ပေးထားပြီး ၎င်း၏ ဖီးချာအမည်ကို ဆက်ထားသည် - {list}။';
$ec_lang['lpn_geojson_import_skipped']='ဖီးချာ {n} ခု မတင်သွင်းခဲ့ပါ - {list}။';
$ec_lang['lpn_geojson_import_skipped_one']='ဖီးချာ တစ်ခု မတင်သွင်းခဲ့ပါ - {list}။';
$ec_lang['lpn_geojson_import_why_network']='ကွန်ရက်အစိတ်အပိုင်း';
$ec_lang['lpn_geojson_import_why_geometry']='အမှတ်၊ လိုင်း (သို့) ပိုလီဂွန် မဟုတ်ပါ';
$ec_lang['lpn_geojson_import_why_position']='တည်နေရာသည် မှန်ကန်သော လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ် မဟုတ်ပါ';
$ec_lang['lpn_geojson_import_holes']='ပိုလီဂွန်အပေါက် {n} ခု မတင်သွင်းခဲ့ပါ။ ရေးဆွဲပုံတစ်ခုတွင် နယ်နိမိတ်တစ်ခုသာ ရှိသည်။';
$ec_lang['lpn_geojson_import_holes_one']='ပိုလီဂွန်အပေါက် တစ်ခု မတင်သွင်းခဲ့ပါ။ ရေးဆွဲပုံတစ်ခုတွင် နယ်နိမိတ်တစ်ခုသာ ရှိသည်။';
$ec_lang['lpn_geojson_import_parts']='အပိုင်းစုံပါ ဖီးချာ {n} ခုကို အပိုင်းတစ်ခုစီအတွက် ရေးဆွဲပုံတစ်ခုစီအဖြစ် တင်သွင်းခဲ့သည်။';
$ec_lang['lpn_geojson_import_parts_one']='အပိုင်းစုံပါ ဖီးချာ တစ်ခုကို အပိုင်းတစ်ခုစီအတွက် ရေးဆွဲပုံတစ်ခုစီအဖြစ် တင်သွင်းခဲ့သည်။';
$ec_lang['lpn_geojson_import_local']='GeoJSON တည်နေရာများသည် လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ် ဖြစ်ပြီး ဤပရောဂျက်တွင် ၎င်းတို့ကို ပြောင်းလဲနိုင်မည့် ကမ္ဘာမြေပေါ်နေရာ မရှိပါ။ အရင်ဆုံး မြေပုံ၊ ကမ္ဘာ့မြေပုံ၊ တွဲထည့်ရန် ဖြင့် ကမ္ဘာမြေပေါ်သို့ တွဲပြီးမှ ထပ်မံတင်သွင်းပါ။';
$ec_lang['lpn_geojson_import_unreadable']='{file} သည် GeoJSON ဖိုင် မဟုတ်ပါ - {detail}';
$ec_lang['lpn_file_import_dxf']='DXF ဖိုင်…';
$ec_lang['lpn_file_import_dxf_tip']='ASCII DXF ဖိုင်တစ်ခုရှိ အမှတ်များ၊ လိုင်းများနှင့် polyline များကို ဤပရောဂျက်ထဲသို့ ရေးဆွဲပုံများအဖြစ် ဖတ်ယူပြီး အလွှာအမည်တစ်ခုစီကို ဂုဏ်သတ္တိတစ်ခုအဖြစ် ထားသည်။ အခြားအရာများကို ရေတွက်၍ စာရင်းပြုလုပ်သည်၊ မတင်သွင်းပါ။ သြဒီနိတ်များကို ပြောင်းလဲခြင်းမရှိဘဲ ဤပရောဂျက်၏ X နှင့် Y အဖြစ် ဖတ်သည်။';
$ec_lang['lpn_file_import_shp']='Shapefile…';
$ec_lang['lpn_file_import_shp_tip']='ESRI shapefile တစ်ခုရှိ အမှတ်များ၊ လိုင်းများနှင့် ပိုလီဂွန်များကို ဤပရောဂျက်ထဲသို့ ရေးဆွဲပုံများအဖြစ် ဖတ်ယူပြီး အရည်အချင်းကော်လံများကို ဂုဏ်သတ္တိများအဖြစ် ထားသည်။ .zip (သို့) .shp နှင့်အတူ ၎င်း၏ .shx၊ .dbf နှင့် .prj ကို ရွေးချယ်ပါ (အများအပြားရွေးရန် Ctrl (သို့) Shift ကို ဖိထားပါ)။ ပရောဂျက်နှင့် မတူသော သြဒီနိတ်စနစ်ရှိ သြဒီနိတ်များကို ပြောင်းလဲပေးပြီး အကြောင်းကြားချက်တွင် ဖော်ပြသည်။';
$ec_lang['lpn_dxf_import_skipped']='အရာ {n} ခု မတင်သွင်းခဲ့ပါ - {list}။';
$ec_lang['lpn_dxf_import_skipped_one']='အရာ တစ်ခု မတင်သွင်းခဲ့ပါ - {list}။';
$ec_lang['lpn_dxf_import_inblocks']='ဘလောက်အဓိပ္ပာယ်ဖွင့်ဆိုချက်များအတွင်း';
$ec_lang['lpn_dxf_import_bulge']='polyline {n} ခုတွင် ကွေးညွတ်အပိုင်းများ ပါဝင်ပြီး ၎င်းတို့ကို ထောင့်ချိုးအမှတ်များကြား တည့်မတ်သော အပိုင်းများအဖြစ် တင်သွင်းခဲ့သည်။';
$ec_lang['lpn_dxf_import_bulge_one']='polyline တစ်ခုတွင် ကွေးညွတ်အပိုင်းများ ပါဝင်ပြီး ၎င်းတို့ကို ထောင့်ချိုးအမှတ်များကြား တည့်မတ်သော အပိုင်းများအဖြစ် တင်သွင်းခဲ့သည်။';
$ec_lang['lpn_dxf_import_units']='ပုံဆွဲတွင် ယူနစ်ကို {theirs} ဟု ဖော်ပြထားပြီး ဤပရောဂျက်သည် {ours} ကို သုံးသည်။ ကိန်းဂဏန်းများကို မပြောင်းလဲခဲ့ပါ။';
$ec_lang['lpn_dxf_import_refuse_geo']='DXF ပုံဆွဲသည် ပြားချပ်သည်၊ ဤပရောဂျက်သည် လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ်ဖြင့် ဖြစ်သောကြောင့် {file} ၏ သြဒီနိတ်များသည် ဤပရောဂျက်တွင် နေရာမရှိပါ။ ပရောဂျက်ကို သြဒီနိတ်စနစ်တစ်ခုထဲသို့ ကူးယူရန် ပြောင်းလဲရန်… ကို သုံးပြီးမှ ထပ်မံတင်သွင်းပါ။';
$ec_lang['lpn_dxf_import_unreadable']='{file} သည် ASCII DXF ဖိုင် မဟုတ်ပါ။';
$ec_lang['lpn_dxf_import_binary']='{file} သည် binary DXF ဖြစ်သည်။ ၎င်းကို သင့် CAD ပရိုဂရမ်မှ ASCII DXF အဖြစ် သိမ်းပြီးမှ ထပ်မံတင်သွင်းပါ။';
$ec_lang['lpn_shapes_import_frame']='သြဒီနိတ်များကို {frame} အဖြစ် ပြောင်းလဲခြင်းမရှိဘဲ ဖတ်ခဲ့သည်။';
$ec_lang['lpn_shapes_frame_xy']='ဤပရောဂျက်၏ X နှင့် Y';
$ec_lang['lpn_shapes_frame_latlon']='လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ်';
$ec_lang['lpn_shp_import_skipped']='မှတ်တမ်း {n} ခုကို ၎င်းတို့၏ ရေးဆွဲပုံအမျိုးအစားကို မဖတ်နိုင်သောကြောင့် မတင်သွင်းခဲ့ပါ - {list}။';
$ec_lang['lpn_shp_import_skipped_one']='မှတ်တမ်း တစ်ခုကို ၎င်း၏ ရေးဆွဲပုံအမျိုးအစားကို မဖတ်နိုင်သောကြောင့် မတင်သွင်းခဲ့ပါ - {list}။';
$ec_lang['lpn_shp_import_attrs']='ရေးဆွဲပုံတစ်ခုစီ၏ ဂုဏ်သတ္တိများအဖြစ် ထားသော အရည်အချင်းကော်လံများ - {list}။';
$ec_lang['lpn_shp_import_noprj']='.prj ဖိုင် မရှိသောကြောင့် သြဒီနိတ်များကို {frame} အဖြစ် ပြောင်းလဲခြင်းမရှိဘဲ ဖတ်ခဲ့သည်။';
$ec_lang['lpn_shp_import_prj_same']='.prj တွင် {crs} ဟု ဖော်ပြထားပြီး ၎င်းသည် ဤပရောဂျက်၏ သြဒီနိတ်စနစ်ဖြစ်သောကြောင့် သြဒီနိတ်များကို မပြောင်းလဲခဲ့ပါ။';
$ec_lang['lpn_shp_import_converted']='သြဒီနိတ်များသည် လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ် ဖြစ်သည်။ မြေပုံသုံး ပြောင်းလဲမှုဖြင့် ၎င်းတို့ကို {crs} သို့ ပြောင်းလဲခဲ့သည်။';
$ec_lang['lpn_shp_import_prj_other']='.prj တွင် {theirs} ဟု ဖော်ပြထားသည်။ ဤပရောဂျက်တွင် သြဒီနိတ်စနစ် မသတ်မှတ်ထားသောကြောင့် သြဒီနိတ်များကို {frame} အဖြစ် ပြောင်းလဲခြင်းမရှိဘဲ ဖတ်ခဲ့သည်။';
$ec_lang['lpn_shp_import_refuse_local']='{file} သည် လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ်ဖြင့် ဖြစ်ပြီး ဤပရောဂျက်တွင် ၎င်းတို့ကို ပြောင်းလဲနိုင်မည့် ကမ္ဘာမြေပေါ်နေရာ မရှိပါ။ အရင်ဆုံး မြေပုံ၊ ကမ္ဘာ့မြေပုံ၊ တွဲထည့်ရန် ဖြင့် ကမ္ဘာမြေပေါ်သို့ တွဲပြီးမှ ထပ်မံတင်သွင်းပါ။';
$ec_lang['lpn_shp_import_refuse_crs']='{file} တွင် {theirs} ဟု ဖော်ပြထားပြီး ဤပရောဂျက်သည် {ours} ဖြင့် ဖြစ်သည်။ မည်သည့်အရာမျှ မတင်သွင်းခဲ့ပါ၊ မည်သည့်အရာမျှ မပြောင်းလဲခဲ့ပါ။';
$ec_lang['lpn_shp_import_refuse_range']='{file} တွင် .prj ဖိုင် မရှိပါ၊ ၎င်း၏ သြဒီနိတ်များသည် လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ် မဟုတ်သောကြောင့် ဤပရောဂျက်တွင် နေရာချ၍ မရပါ။';
$ec_lang['lpn_shp_import_noshp']='{file} တွင် .shp ဖိုင် မပါဝင်ပါ။ shapefile ၏ .zip (သို့) .shp နှင့်အတူ ၎င်း၏ .shx၊ .dbf နှင့် .prj ကို ရွေးချယ်ပါ (အများအပြားရွေးရန် Ctrl (သို့) Shift ကို ဖိထားပါ)။';
$ec_lang['lpn_shp_import_manyshp']='{file} တွင် shapefile တစ်ခုထက် ပိုပါဝင်သည်။ တစ်ကြိမ်လျှင် တစ်ခုစီ တင်သွင်းပါ။';
$ec_lang['lpn_shp_import_unreadable']='{file} သည် ဤစာမျက်နှာ ဖတ်နိုင်သော shapefile မဟုတ်ပါ - {detail}';
$ec_lang['lpn_shp_import_pick_hint']='shapefile သည် ဖိုင်များစွာ ဖြစ်သည်။ .shp နှင့်အတူ ၎င်း၏ .shx၊ .dbf နှင့် .prj ကို ရွေးချယ်ပါ (အများအပြားရွေးရန် Ctrl (သို့) Shift ကို ဖိထားပါ)၊ (သို့) .zip ကို ရွေးချယ်ပါ။';
$ec_lang['lpn_shp_import_webmerc_ask']='{file} တွင် .prj ဖိုင် မရှိပါ၊ ၎င်း၏ ကိန်းဂဏန်းများသည် လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ် မဟုတ်သော်လည်း QGIS နှင့် ဝဘ်မြေပုံများ သုံးသည့် Web Mercator မီတာ (EPSG:3857) နှင့် ကိုက်ညီသည်။ ၎င်းတို့ကို EPSG:3857 အဖြစ် တင်သွင်းပြီး ဤပရောဂျက်သို့ ပြောင်းလဲမလား။';
$ec_lang['lpn_shp_import_webmerc_ok']='EPSG:3857 အဖြစ် တင်သွင်းရန်';
$ec_lang['lpn_shp_import_webmerc_far_ask']='{file} တွင် {theirs} ဟု ဖော်ပြထားပြီး ထိုစနစ်ဖြင့် ဖတ်လျှင် ၎င်း၏ သြဒီနိတ်များသည် ဤပရောဂျက်မှ {km} ကီလိုမီတာ အကွာတွင် ကျသည်။ QGIS နှင့် ဝဘ်မြေပုံများ သုံးသည့် Web Mercator မီတာ (EPSG:3857) အဖြစ် ဖတ်လျှင် ၎င်းတို့သည် ဤပရောဂျက်ရှိရာ နေရာတွင် ကျသည်။ ၎င်းတို့ကို EPSG:3857 အဖြစ် တင်သွင်းပြီး ဤပရောဂျက်သို့ ပြောင်းလဲမလား။';
$ec_lang['lpn_shp_import_reprojected']='သြဒီနိတ်များကို {theirs} မှ {ours} သို့ ပြောင်းလဲခဲ့သည်။';
$ec_lang['lpn_shp_import_unplaced']='မှတ်တမ်း {n} ခုတွင် ဤပရောဂျက် နေရာမချနိုင်သော သြဒီနိတ်များ ရှိသည်၊ ဥပမာ မြေပုံ၏ ကန့်သတ်ချက်ကို ကျော်လွန်သော လတ္တီတွဒ်။ မှတ်တမ်းနံပါတ်များ - {list}။';
$ec_lang['lpn_shp_import_unplaced_one']='မှတ်တမ်း တစ်ခုတွင် ဤပရောဂျက် နေရာမချနိုင်သော သြဒီနိတ်များ ရှိသည်၊ ဥပမာ မြေပုံ၏ ကန့်သတ်ချက်ကို ကျော်လွန်သော လတ္တီတွဒ်။ မှတ်တမ်းနံပါတ် - {list}။';
$ec_lang['lpn_shapes_import_none']='{file} မှ မည်သည့်အရာမျှ မတင်သွင်းခဲ့ပါ။';
$ec_lang['lpn_shp_import_convert_hint']='ပရောဂျက်ကို {theirs} ထဲသို့ ကူးယူရန် ပြောင်းလဲရန်… ကို သုံးပြီးမှ ထပ်မံတင်သွင်းပါ။';
$ec_lang['lpn_shp_import_damaged']='{file} သည် ပျက်စီးနေသည် (သို့) အဆုံးမပါဘဲ ဖြတ်တောက်ခံထားရသောကြောင့် မည်သည့်အရာမျှ မတင်သွင်းခဲ့ပါ။';
$ec_lang['lpn_shp_import_deleted']='.dbf တွင် ဖျက်ပြီးဟု အမှတ်အသားပြုထားသော မှတ်တမ်း {n} ခုကို မတင်သွင်းခဲ့ပါ။';
$ec_lang['lpn_shp_import_deleted_one']='.dbf တွင် ဖျက်ပြီးဟု အမှတ်အသားပြုထားသော မှတ်တမ်း တစ်ခုကို မတင်သွင်းခဲ့ပါ။';
$ec_lang['lpn_dxf_import_paperspace']='စာရွက်နေရာအတွင်း';
$ec_lang['lpn_shapes_import_more']='နှင့် နောက်ထပ် {n} ခု';
$ec_lang['lpn_survey_read_error']='ထိုဖိုင်ကို သင့်ဒစ်စ်မှ ဖတ်၍ မရပါ။';
$ec_lang['lpn_survey_cancelled']='မည်သည့်အရာမျှ မဖန်တီးခဲ့ပြီး မည်သည့်အရာမျှ မပြောင်းလဲခဲ့ပါ။';
// What the project calls its two axes, for a sentence js/lpn-survey.js writes about a column. The
// page's own axisNames() answers this for a project that is open; these two are the fallback for a
// reading done before there is one, and they are the surveyor's own words rather than the map's.
// A column in a file that states no names of its own. Counted from 1, the way a spreadsheet does.
$ec_lang['lpn_survey_err_empty']='ထိုဖိုင်တွင် မည်သည့်အရာမျှ မပါဝင်ပါ။';
$ec_lang['lpn_survey_err_unreadable']='ထိုဖိုင်ကို စစ်တမ်းကောက်ယူထားသော အမှတ်စာရင်းအဖြစ် ဖတ်၍ မရပါ။';
$ec_lang['lpn_survey_err_ambiguous_coord']='ထိုဖိုင်ရှိ ကော်လံတစ်ခုထက်ပိုသည် {axis} ({detail}) ဖြစ်နိုင်ပြီး ဤစာမျက်နှာသည် ၎င်းတို့ကြား မရွေးပါ။ ၎င်းတို့အနက် တစ်ခုကိုသာ {axis} အဖြစ် အမည်ပေးထားပြီး ထပ်ကြိုးစားပါ။';
$ec_lang['lpn_survey_err_no_points']='ထိုဖိုင်ရှိ အတန်းတစ်ခုမျှ စစ်တမ်းကောက်ယူထားသော အမှတ်တစ်ခုအဖြစ် ဖတ်၍ မရခဲ့ပါ။ ဖတ်ခဲ့သော အတန်းများ - {detail}';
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
$ec_lang['lpn_survey_format_label']='ဖိုင် ပုံစံ -';
$ec_lang['lpn_survey_format_internal']='ဖိုင်တွင်းက သတ်မှတ်ထားသည်';
$ec_lang['lpn_survey_create']='အမှတ်များ ဖန်တီးရန်';
// Which of the two answered for THIS file, said out loud, so the reader can see that a header beat
// the chooser rather than taking it on trust.
$ec_lang['lpn_survey_note_header_unread']='ပထမစာကြောင်းကို ကျော်သွားခဲ့သည် - ၎င်းက ဤစာမျက်နှာ သိသော ကော်လံများကို အမည်ပေးမထားပါ။';
$ec_lang['lpn_survey_type_label']='Node အမျိုးအစား -';
$ec_lang['lpn_survey_confirm_junction']='ဆက်စပ်နေရာ {n} ခု တွေ့ရှိသည်။ ဆက်လက်လုပ်ဆောင်မလား။';
$ec_lang['lpn_survey_confirm_reservoir']='ရေကန် {n} ခု တွေ့ရှိသည်။ ဆက်လက်လုပ်ဆောင်မလား။';
$ec_lang['lpn_survey_confirm_tank']='ရေတိုက် {n} ခု တွေ့ရှိသည်။ ဆက်လက်လုပ်ဆောင်မလား။';
$ec_lang['lpn_survey_report_junction']='ဆက်စပ်နေရာ {n} ခု တင်သွင်းခဲ့သည်၊ {m} ခုတွင် အမြင့် ပါဝင်သည်။';
$ec_lang['lpn_survey_report_reservoir']='ရေကန် {n} ခု တင်သွင်းခဲ့သည်၊ {m} ခုတွင် အမြင့် ပါဝင်သည်။';
$ec_lang['lpn_survey_report_tank']='ရေတိုက် {n} ခု တင်သွင်းခဲ့သည်၊ {m} ခုတွင် အမြင့် ပါဝင်သည်။';
$ec_lang['lpn_survey_report_clean']='ဖိုင်ရှိ အမှတ်တိုင်းကို မပြောင်းလဲဘဲ တင်သွင်းခဲ့သည်။';
$ec_lang['lpn_survey_report_notes']='တင်သွင်းမှု အမှားများနှင့် မှတ်ချက်များ -';
$ec_lang['lpn_survey_sev_error']='အမှား';
$ec_lang['lpn_survey_sev_warning']='သတိပေးချက်';
$ec_lang['lpn_survey_note_line']='စာကြောင်း {line}: {sev}: {code}: {text}';
$ec_lang['lpn_survey_note_row_short']='အထက်ပါ ဖိုင် ပုံစံအတွက် ကော်လံ နည်းလွန်းသည်။';
$ec_lang['lpn_survey_note_coord_missing']='{axis} ဆဲလ်သည် ဗလာဖြစ်နေသည်။';
$ec_lang['lpn_survey_note_bad_coord']='{axis} ကို ဂဏန်းတစ်ခုအဖြစ် ဖတ်၍ မရပါ။';
$ec_lang['lpn_survey_note_coord_range']='{axis} သည် ဤပရောဂျက် ခွင့်ပြုသော အကွာအဝေးပြင်ပ ရှိသည်။';
$ec_lang['lpn_survey_note_bad_elev']='ဂဏန်းမဟုတ်သော အမြင့်။ အမြင့် မပါဘဲ တင်သွင်းခဲ့သည်။';
$ec_lang['lpn_survey_note_ambiguous_elev']='ကော်လံတစ်ခုထက်ပို၍ အမြင့် ဖြစ်နိုင်သောကြောင့်၊ ၎င်းတို့ထဲမှ တစ်ခုမျှ မဖတ်ခဲ့ပါ။';
$ec_lang['lpn_survey_note_blank_rows']='ဗလာ စာကြောင်းများ ကျော်သွားခဲ့သည် - {detail}။';
$ec_lang['lpn_survey_note_id_duplicate']='အမည်ကို ဤဖိုင်တွင် ယခင်က အသုံးပြုပြီးသားဖြစ်ပြီး၊ အမည်အသစ် သတ်မှတ်ပေးထားသည်။';
$ec_lang['lpn_survey_note_id_taken']='အမည်သည် ပရောဂျက်တွင် ရှိပြီးသားဖြစ်ပြီး၊ အမည်အသစ် သတ်မှတ်ပေးထားသည်။';
$ec_lang['lpn_survey_note_id_invalid']='အမည်ကို ဤနေရာတွင် အသုံးပြု၍ မရပါ၊ အမည်အသစ် သတ်မှတ်ပေးထားသည်။';
// Field codes (Task 771): the Description read as Carlson-style codes. See dev/survey-codes.md.
$ec_lang['lpn_survey_codes_toggle']='ဖော်ပြချက်ကို ကွင်းဆင်းကုဒ်များအဖြစ် ဖတ်ရန်';
$ec_lang['lpn_survey_codes_tip']='ဖော်ပြချက်တစ်ခုစီ၏ ပထမစကားလုံးကို ဇယားထဲမှ ကုဒ်အဖြစ် ဖတ်ပါ။ လိုင်းကုဒ်တူသော အမှတ်များကို ဖိုင်အစီအစဉ်အတိုင်း ပိုက်လိုင်းတစ်ခုအဖြစ် ဆက်ပြီး WL1 နှင့် WL2 သည် သီးခြားလိုင်းများ ဖြစ်သည်။ +0 သည် လိုင်းတစ်ခု စတင်ပြီး -0 က အဆုံးသတ်ကာ CLO က ပိတ်သည်။ JPN နောက်တွင် အမှတ်အမည်ပါလျှင် ထိုအမှတ်နှင့် ချိတ်သည် (Carlson)၊ Civil 3D က CPN ဟု ရေးသည်။';
$ec_lang['lpn_survey_codes_col_code']='ကုဒ်';
$ec_lang['lpn_survey_codes_col_type']='အစိတ်အပိုင်း အမျိုးအစား';
$ec_lang['lpn_survey_codes_add']='ကုဒ် ထည့်ရန်';
$ec_lang['lpn_survey_codes_remove']='ကုဒ် ဖယ်ရှားရန်';
$ec_lang['lpn_survey_confirm_coded']='ဆက်စပ်နေရာ {j} ခု၊ ရေကန် {r} ခု၊ ရေတိုက် {t} ခုနှင့် ပိုက်လိုင်း {p} ခု တွေ့ရှိသည်။ ဆက်လုပ်မလား။';
$ec_lang['lpn_survey_report_coded']='ဆက်စပ်နေရာ {j} ခု၊ ရေကန် {r} ခု၊ ရေတိုက် {t} ခုနှင့် ပိုက်လိုင်း {p} ခု တင်သွင်းပြီး၊ node များအနက် {m} ခုတွင် အမြင့် ပါသည်။';
$ec_lang['lpn_survey_note_code_unknown']='ကုဒ်ဇယားတွင် မပါသော ကုဒ်၊ အထက်တွင် ရွေးချယ်ထားသော node အမျိုးအစားအဖြစ် တင်သွင်းထားသည်။';
$ec_lang['lpn_survey_note_code_two_nodes']='node ကုဒ် တစ်ခုထက်ပို၍ ရှိသဖြင့် ပထမတစ်ခုကို သုံးထားသည်။';
$ec_lang['lpn_survey_note_code_unread']='စကားလုံးအားလုံးသည် ဤစာမျက်နှာ ဖတ်သော ကုဒ်မဟုတ်သဖြင့် ဖော်ပြချက်ထဲတွင် ဆက်ထားသည်။';
$ec_lang['lpn_survey_note_vertex_text']='စကားလုံးအားလုံးသည် ဤစာမျက်နှာ ဖတ်သော ကုဒ်မဟုတ်ပါ၊ အကွေ့မှတ်တွင် ဖော်ပြချက် မသိမ်းပါ။';
$ec_lang['lpn_survey_note_join_missing']='JPN သို့မဟုတ် CPN သည် ဤဖိုင် သို့မဟုတ် ပရောဂျက်တွင် မရှိသော အမှတ်ကို ညွှန်းသဖြင့် ၎င်းအတွက် ပိုက်လိုင်း မရေးဆွဲပါ။';
$ec_lang['lpn_survey_note_join_no_line']='လိုင်းကုဒ် မရှိသော အမှတ်ပေါ်တွင် JPN သို့မဟုတ် CPN ရှိသဖြင့် ၎င်းအတွက် ပိုက်လိုင်း မရေးဆွဲပါ။';
$ec_lang['lpn_survey_note_pipe_one_node']='ဤလိုင်းသည် အခြား node မကြားခံဘဲ node တူသို့ ပြန်လာသဖြင့် ၎င်းအတွက် ပိုက်လိုင်း မရေးဆွဲပါ။';
$ec_lang['lpn_survey_note_line_one_point']='ဤလိုင်းပေါ်တွင် အမှတ်တစ်ခုတည်း ရှိသဖြင့် ၎င်းမှ ပိုက်လိုင်း မရေးဆွဲပါ။';
$ec_lang['lpn_survey_note_vertices']='ပိုက်လိုင်း အကွေ့မှတ်များ ဖြစ်လာသော အမှတ်များ - {detail}။ အကွေ့မှတ်တွင် အမည်၊ အမြင့် သို့မဟုတ် ဖော်ပြချက် မသိမ်းပါ။';
$ec_lang['lpn_survey_note_no_desc']='ကွင်းဆင်းကုဒ်များ ဖွင့်ထားသော်လည်း ဤဖိုင်တွင် ဖော်ပြချက်ကော်လံ မရှိသဖြင့် ကုဒ်မဖတ်ခဲ့ပါ။';
$ec_lang['lpn_survey_note_ring_junction']='ကွင်းကို ပိတ်နိုင်ရန် ဤအမှတ်သည် ဆက်စပ်နေရာ ဖြစ်လာသည်။';
$ec_lang['lpn_survey_note_pipe_zero_length']='ဤအမှတ်သည် ၎င်းရှေ့ရှိ node နှင့် တူညီသောနေရာတွင် ရှိသဖြင့် ၎င်းတို့ကြားရှိ ပိုက်လိုင်း၏ အရှည် မရှိပါ။';
$ec_lang['lpn_survey_note_node_on_pipe']='ဤအမှတ်သည် ၎င်းနှင့် မချိတ်ထားသော ပိုက်လိုင်းတစ်ခု၏ အတိအကျ အပေါ်တွင် ရှိသည်။ ချိတ်ဆက်ထားလျှင် ဖော်ပြရန် JPN ထည့်ပါ။';
$ec_lang['lpn_settings_demand_model']='လိုအင် မော်ဒယ်';
$ec_lang['lpn_settings_demand_model_tip']='ဆက်စပ်နေရာများ ရေစီးနှုန်း မည်သို့ရရှိမည်ကို ရွေးချယ်ပါ။ လိုအင်ဖြင့်မောင်းသည် (DDA) သည် ဖိအား မည်သို့ပင်ဖြစ်စေ လိုအင်တိုင်းကို အပြည့်ပေးသည်။ ဖိအားဖြင့်မောင်းသည် (PDA) သည် ဖိအားသည် လိုအပ်သောဖိအားအောက်တွင် ရှိသည့်နေရာများ၌ လိုအင်ထက် လျော့၍ပေးပြီး EPANET ဖြေရှင်းစက်သာ ၎င်းကို တွက်ချက်နိုင်သည်။';
$ec_lang['lpn_settings_demand_model_dda']='လိုအင်ဖြင့်မောင်းသည်';
$ec_lang['lpn_settings_demand_model_pda']='ဖိအားဖြင့်မောင်းသည်';
$ec_lang['lpn_settings_min_pressure']='အနည်းဆုံး ဖိအား';
$ec_lang['lpn_settings_min_pressure_tip']='ဆက်စပ်နေရာတစ်ခုသည် ရေစီးနှုန်း လုံးဝ မရတော့သည့် ဖိအား (သို့မဟုတ် ထို့ထက်နိမ့်သည့်ဖိအား) ကို ထည့်သွင်းပါ။ ဤပရောဂျက်၏ ဖိအားယူနစ်ကို သုံးပါ။';
$ec_lang['lpn_settings_req_pressure']='လိုအပ်သော ဖိအား';
$ec_lang['lpn_settings_req_pressure_tip']='ဆက်စပ်နေရာတစ်ခုသည် ၎င်း၏ လိုအင်အပြည့်ကို ရရှိသည့် ဖိအား (သို့မဟုတ် ထို့ထက်မြင့်သည့်ဖိအား) ကို ထည့်သွင်းပါ။ ၎င်းသည် အနည်းဆုံးဖိအားထက် ကြီးရမည်။ ဤပရောဂျက်၏ ဖိအားယူနစ်ကို သုံးပါ။ EPANET ၏ မူလတန်ဖိုးကို သုံးရန် အလွတ်ထားပါ၊ ၎င်းသည် US ရေစီးနှုန်းယူနစ်များအတွက် psi ဖြစ်ပြီး အခြားအခါများတွင် မီတာ ဖြစ်သည်။';
$ec_lang['lpn_settings_pressure_exponent']='ဖိအား ထပ်ကိန်း';
$ec_lang['lpn_settings_pressure_exponent_tip']='အနည်းဆုံးဖိအားတွင် ရေစီးနှုန်းမရှိမှ လိုအပ်သောဖိအားတွင် လိုအင်အပြည့်သို့ တက်လာသော မျဉ်းကွေး၏ ထပ်ကိန်းကို ထည့်သွင်းပါ။';
$ec_lang['lpn_result_delivered_demand']='ပေးပို့သော လိုအင်';
$ec_lang['lpn_result_delivered_demand_tip']='ဖိအားဖြင့်မောင်းသည့် လိုအင်မော်ဒယ်အောက်တွင် ဤဆက်စပ်နေရာ အမှန်တကယ်ရရှိသော ရေစီးနှုန်း။ ဖိအားသည် လိုအပ်သောဖိအားအောက်တွင် ရှိလျှင် လိုအင်ထက် နည်းသည်။';
$ec_lang['lpn_result_demand_deficit']='လိုအင် လိုချက်';
$ec_lang['lpn_result_demand_deficit_tip']='ဖိအားသည် လိုအပ်သောဖိအားအောက်တွင် ရှိသောကြောင့် မပေးပို့နိုင်သည့် ဤဆက်စပ်နေရာ၏ လိုအင်။';
$ec_lang['lpn_pda_deficit_note']='၎င်းတို့၏ လိုအင်ထက်နည်း ရရှိသော ဆက်စပ်နေရာများ - {n}။';
$ec_lang['lpn_diag_pda_pressures']='လိုအပ်သော ဖိအားသည် အနည်းဆုံး ဖိအားထက် ကြီးရမည်။ ဆက်တင်များတွင် တစ်ခုကို ပြောင်းပါ။';
$ec_lang['lpn_inp_drop_pressure_unit']='ဤဖိုင်သည် ၎င်း၏ ရေစီးနှုန်းယူနစ်အတွက် ဤစာမျက်နှာ ဖတ်သော ဖိအားယူနစ် (US ယူနစ်များအတွက် psi၊ အခြားအခါများတွင် မီတာ) မဟုတ်သည့် ဖိအားယူနစ်ကို ဖော်ပြထားသည်။ ဖိုင်ရှိ ဖိအားတိုင်းကို ထိုနည်းဖြင့် ဖတ်သဖြင့် ၎င်းတွင်ပါသော ဗားလ်သတ်မှတ်ချက်များ၊ emitter များနှင့် ဖိအားဖြင့်မောင်းသည့် ကန့်သတ်ချက်များကို စစ်ဆေးပါ။ လိုင်းကို ဆက်ထားပြီး ပြန်ရေးသည်။';

// Map > Screenshot (Tom, 2026-10-05): a snipping tool that re-draws the dragged map area larger than its screen size (3x unless the Screenshot box says otherwise).
$ec_lang['lpn_screenshot_menu']='ဖန်သားပြင်ပုံ';
$ec_lang['lpn_screenshot_tip']='သင်ဆွဲသည့် မြေပုံနယ်ပယ်၏ ပုံကို မျက်နှာပြင်ထက် ပိုမြင့်သော ကြည်လင်ပြတ်သားမှုဖြင့် ရိုက်ယူပါ။ မှတ်သားပြီးနောက် ကူးယူရန် ခလုတ်ဖြင့် အစီရင်ခံစာထဲသို့ ကူးထည့်ပါ။ မဆွဲဘဲ နှိပ်လျှင် မြေပုံတစ်ခုလုံးကို ယူသည်။';
$ec_lang['lpn_screenshot_hint']='မြေပုံပေါ်တွင် လေးထောင့်ပုံ ဆွဲပါ၊ သို့မဟုတ် မြေပုံတစ်ခုလုံးအတွက် နှိပ်ပါ။ Esc က ပယ်ဖျက်သည်။';
$ec_lang['lpn_screenshot_copied']='ဖန်သားပြင်ပုံ ကူးယူပြီး။';
$ec_lang['lpn_screenshot_saved']='ဤနေရာတွင် ကလစ်ဘုတ် မရနိုင်သဖြင့် ဖန်သားပြင်ပုံကို PNG ဖိုင်အဖြစ် ဒေါင်းလုဒ်လုပ်ထားသည်။';
$ec_lang['lpn_screenshot_no_basemap']='လမ်းမြေပုံ သို့မဟုတ် ဂြိုဟ်တုပုံကို ထည့်သွင်း၍ မရခဲ့ပါ။';
$ec_lang['lpn_screenshot_failed']='ဖန်သားပြင်ပုံ ပြုလုပ်၍ မရခဲ့ပါ။';
$ec_lang['lpn_snip_hint_free']='ဖြတ်ယူမည့် နေရာပတ်လည်ကို ဆွဲပါ၊ သို့မဟုတ် မြေပုံတစ်ခုလုံးအတွက် နှိပ်ပါ။ Esc က ပယ်ဖျက်သည်။';
$ec_lang['lpn_snip_tip_rect']='လေးထောင့်ပုံ ဖြတ်ယူရန် (S)';
$ec_lang['lpn_snip_tip_free']='လွတ်လပ်သော ပုံသဏ္ဍာန် ဖြတ်ယူရန် (S)';
$ec_lang['lpn_snip_tip_mode']='ဖြတ်ယူမည့် ပုံသဏ္ဍာန်';
$ec_lang['lpn_snip_tip_map']='မြေပုံတစ်ခုလုံး၏ ဖန်သားပြင်ပုံ';
$ec_lang['lpn_snip_tip_pen']='ခဲတံ';
$ec_lang['lpn_snip_tip_eraser']='ခဲဖျက် - မျဉ်းတစ်ကြောင်းကို နှိပ်၍ ဖယ်ရှားရန် (E)';
$ec_lang['lpn_snip_tip_undo']='ပြန်ဖျက်ရန် (Ctrl+Z)';
$ec_lang['lpn_snip_tip_redo']='ပြန်လုပ်ရန် (Ctrl+Y)';
$ec_lang['lpn_snip_tip_copy']='ကူးယူရန် (Ctrl+C)';
$ec_lang['lpn_screenshot_scale_tip']='မျက်နှာပြင်ပေါ်ရှိ နယ်ပယ်၏ ဆအဖြစ် ပြသော ပုံအရွယ်။ ပိုကြီးလျှင် ပိုကြည်လင်ပြီး ဖိုင်ပိုကြီးသည်။';
$ec_lang['lpn_prop_label_unit']='{label} ({unit})';
$ec_lang['lpn_prop_label_symbol_unit']='{label}, {symbol} ({unit})';
$ec_lang['lpn_prop_label_symbol']='{label}, {symbol}';
$ec_lang['lpn_guide_page_open']='အပလီကေးရှင်းကို ဖွင့်ရန်';
$ec_lang['lpn_guide_page_desc']='{name} အသုံးပြုသူ လမ်းညွှန်: မြေပုံနှင့် ဂုဏ်သတ္တိများမှ အခြေအနေများ၊ မီးငြိမ်းသတ်ရေးစီးနှုန်း ခွဲခြမ်းစိတ်ဖြာမှုနှင့် အရေးပါမှု ခွဲခြမ်းစိတ်ဖြာမှုအထိ အခန်းတစ်ခုလျှင် စာမျက်နှာတစ်ခု။';
$ec_lang['lpn_guide_page_what']='{name} သည် EPANET ကို တိုးချဲ့ထားသော၊ ရေဖြန့်ဖြူးရေး ကွန်ရက်များကို မော်ဒယ်ပြုလုပ်ရန် အခမဲ့ ဝဘ်အပလီကေးရှင်း ဖြစ်သည်။';
$ec_lang['lpn_guide_page_missing']='ထိုအခန်း မရှိပါ။ အခန်းများကို အောက်တွင် စာရင်းပြထားသည်။';
$ec_lang['lpn_guide_text_demands_box']='ရွေးထားသော ဆက်စပ်နေရာ၏ လိုအင် အမျိုးအစားများကို တစ်ခုလျှင် တစ်တန်းစီ စာရင်းပြပြီး အမျိုးအစားတိုင်း၏ အခြေခံ လိုအင်နှင့် လိုအင် ပုံစံကို ပြသည်။ ပေါင်း ခလုတ်သည် အမျိုးအစားတစ်ခု ထည့်သည်။ အမျိုးအစား တစ်ခုထက်ပိုလျှင် ဂုဏ်သတ္တိများရှိ အခြေခံ လိုအင်သည် ၎င်းတို့၏ စုစုပေါင်းဖြစ်ပြီး ဖတ်ရန်သာ ဖြစ်သည်။ ဆက်စပ်နေရာတွင် စုပေါင်းထားသော ဖောက်သည်များကို ၎င်းတို့၏ လိုအင်နှင့်အတူ စာရင်းပြသည်။ အခြေအနေတစ်ခုတွင် တည်းဖြတ်ခြင်းသည် ကိုယ်ပိုင်တန်ဖိုး ဖြစ်ပြီး အခြေခံကို မပြောင်းပါ။';
$ec_lang['lpn_guide_scn_move_term']='အခြေအနေများအကြား ရွှေ့ခြင်း သို့မဟုတ် ပေါင်းစည်းခြင်း';
$ec_lang['lpn_guide_scn_move_def']='<p>အစိတ်အပိုင်းများကို အခြေအနေတစ်ခုမှ တစ်ခုသို့ ရွှေ့ရန် သို့မဟုတ် ပေါင်းစည်းရန် ၎င်းတို့၏ ဇယားကို ဖွင့်ပြီး ညာဘက်ကလစ် မီနူးမှ <strong>အခြေအနေများ ပြရန်</strong>ကို သုံးကာ အခြေအနေတစ်ခုစီတွင် <strong>အသက်ဝင်သည်</strong> ခလုတ်နှင့် <strong>ကိုယ်ပိုင်တန်ဖိုး ဖယ်ရှားရန်</strong> ကို လိုသလို သတ်မှတ်ပါ။</p>';
$ec_lang['lpn_guide_cmp_byasset_def']='<p>ဇယားအောက်ရှိ <strong>အစိတ်အပိုင်းအလိုက် ရလဒ်များ</strong>သည် <strong>အစိတ်အပိုင်း အမျိုးအစား</strong>တွင် ရွေးထားသော အမျိုးအစား၏ အစိတ်အပိုင်းတစ်ခုလျှင် တစ်တန်းစီ စာရင်းပြပြီး အခြေအနေတိုင်းရှိ အမှန်ခြစ်ထားသော ရလဒ်တစ်ခုစီအတွက် ကော်လံတစ်ခုစီ ပါသည် (ဥပမာ အခြေခံ၊ Max day နှင့် Peak hour တွင် ဆက်စပ်နေရာတိုင်း၏ ဖိအား)။ စုစုပေါင်း လည်ပတ်ချိန်ရှိ အခြေအနေကို ဖန်သားပြင်ပေါ်ရှိ အချိန်အဆင့်တွင် ဖတ်သည်၊ ၎င်း၏ လည်ပတ်မှု ပိုစောစွာ ပြီးလျှင် နောက်ဆုံး အချိန်အဆင့်တွင် ဖတ်ပြီး ခေါင်းစဉ်တိုင်းက ဖတ်သော အချိန်ကို ပြသည်။ ဖြေရှင်း၍မရသော အခြေအနေသည် ကော်လံများကို လွတ်ထားပြီး အကြောင်းရင်းကို ပြောသော မှတ်စုတစ်ခု ထားသည်။ ပေါင်းစည်းမှု မရောက်သော အခြေအနေကို ၎င်း၏ ခေါင်းစဉ်များတွင် (ပေါင်းစည်းမှု မရောက်ပါ) ဟု အမှတ်အသားပြုသည်။ ကော်ပီသည် ဇယားကို tab ခြားထားသော စာသားအဖြစ် ကလစ်ဘုတ်သို့ ထည့်ပေးသဖြင့် စာရင်းဇယားသို့ ကူးထည့်နိုင်သည်။ <strong>CSV ဒေါင်းလုတ်ချရန်</strong>သည် တူညီသော ဇယားကို ဖိုင်အဖြစ် သိမ်းသည်။ နှစ်ခုစလုံးတွင် ခေါင်းစဉ်များတွင် ယူနစ်များနှင့် သေတ္တာတွင် ပြသော ဖြတ်တောက်မှု မရှိဘဲ ကိန်းဂဏန်းများ အပြည့်အစုံ ပါသည်။ စီးနှုန်း၏ လက္ခဏာသည် ဖြေရှင်းစက်က ပိုက်လိုင်းအတွက် ယူဆထားသော လမ်းကြောင်းကိုသာ ပြသည်၊ အခြေအနေများကြား စီးနှုန်း လမ်းကြောင်းပြောင်း မပြောင်းကို ဤဇယားတွင် ပြရန်မှလွဲ၍ ဖြေရှင်းစက်အပြင်ဘက်တွင် အသုံးမဝင်ပါ။</p>';
$ec_lang['lpn_guide_ff_dur_def']='<p>စီမံကိန်းတွင် အချိန်ကာလရှည် ပုံတူလည်ပတ်မှု ရှိလျှင် <strong>စမ်းသပ်သော အစီရင်ခံချိန်အဆင့်</strong> အောက်တွင် <strong>သတ်မှတ်ထားသော ကြာချိန်အတွက် မီးလောင်မှု</strong>တစ်ခုကို ရွေးပါ။ ထို့နောက် <strong>လိုအပ်သော မီးငြိမ်းသတ်ရေးစီးနှုန်း</strong>ကို မြေပုံပေါ်တွင် ရွေးထားသော ဆက်စပ်နေရာတစ်ခုတွင် <strong>မီးစတင်သည့်အချိန်</strong>မှ စတင်ကာ <strong>မီးကြာချိန်</strong>အတိုင်း ထုတ်ယူပြီး နှစ်ခုစလုံးသည် ပုံစံ အချိန်အဆင့်၏ ကိန်းပြည့် အဆများ ဖြစ်သည်။ ပုံတူလည်ပတ်မှုတစ်ခုလုံးကို ကွန်ရက်၏ မိတ္တူပေါ်တွင် လည်ပတ်ပြီး မီးမလောင်သော တူညီသည့် ပုံတူလည်ပတ်မှုနှင့် နှိုင်းယှဉ်သည်။ အကျဉ်းချုပ်က ဆက်စပ်နေရာသည် မီးလောင်နေစဉ် <strong>ဆက်ထိန်းထားရမည့် ကျန်ရှိဖိအား</strong>ကို ထိန်းနိုင်ခြင်း ရှိမရှိ၊ မည်သည့်နေရာတွင်မဆို အနိမ့်ဆုံး ဖိအား၊ ရေတိုက်တစ်ခုခု ဗလာဖြစ်ခြင်း ရှိမရှိနှင့် မီးလောင်ပြီးနောက် စနစ်ပြန်ကောင်းခြင်း ရှိမရှိကို ဖော်ပြသည်။ ဇယားတစ်ခုက ရေတိုက်တစ်ခုစီ၏ အနိမ့်ဆုံး အဆင့်ကို ပေးပြီး နောက်တစ်ခုက မီးလောင်သော ဆက်စပ်နေရာရှိ ဖိအားကို အစီရင်ခံချိန်အဆင့်တိုင်းတွင် ပေးသည်။</p>';
$ec_lang['lpn_ex_valves_title']='ဗားလ် အမျိုးအစားများ၊ gpm (US)';
$ec_lang['lpn_ex_valves_desc']='တောင်ထိပ်ရေကန်တစ်ခုက PBV တစ်ခုမှတစ်ဆင့် ဟပ်တစ်ခုကို ရေပေးပြီး ၎င်းမှ ခွဲထွက်သော PRV၊ PSV၊ FCV၊ TCV နှင့် GPV တို့သည် ဖြေရှင်းထားသော ကွန်ရက်တွင် တစ်ခုစီ ထိန်းညှိနေသည်။ ဂါလံ/မိနစ်၊ ပေနှင့် လက်မ။';
$ec_lang['lpn_ex_extension_si_title']='ဂျွန်ဆန်စီးတီး တိုးချဲ့မှု၊ L/s (SI)';
$ec_lang['lpn_ex_extension_si_desc']='စမ်းသပ်ချိန်ညှိမှု အခြေအနေများပါ ပင်မပိုက် တိုးချဲ့မှု မော်ဒယ်။ ရှိပြီးသား စနစ်ကို တက်ဆက်စ်ပြည်နယ် ဂျွန်ဆန်စီးတီးရှိ ရေပေးဘောင်ပိုက် စီးနှုန်းစမ်းသပ်မှုအပေါ် အခြေခံသော ရေကန်တစ်ခုနှင့် ရေတင်စက်တစ်ခုအဖြစ် မော်ဒယ်ပြုထားသည်။ 300 mm နှင့် 200 mm ပင်မပိုက် ကွင်းသစ်တစ်ခုကို ၎င်းနှင့် ဆက်ထားသည်။ မီးသတ်ရေပေးဘောင်ပိုက် ဆက်စပ်နေရာတစ်ခုက ကျန်ရှိ ဖိအား 14 m ဖြင့် 95 L/s ပေးသည်။ လီတာ/စက္ကန့်၊ မီတာနှင့် မီလီမီတာ။';
$ec_lang['lpn_ex_extension_title']='ဂျွန်ဆန်စီးတီး တိုးချဲ့မှု၊ gpm (US)';
$ec_lang['lpn_ex_extension_desc']='စမ်းသပ်ချိန်ညှိမှု အခြေအနေများပါ ပင်မပိုက် တိုးချဲ့မှု မော်ဒယ်။ ရှိပြီးသား စနစ်ကို တက်ဆက်စ်ပြည်နယ် ဂျွန်ဆန်စီးတီးရှိ ရေပေးဘောင်ပိုက် စီးနှုန်းစမ်းသပ်မှုအပေါ် အခြေခံသော ရေကန်တစ်ခုနှင့် ရေတင်စက်တစ်ခုအဖြစ် မော်ဒယ်ပြုထားသည်။ 12 လက်မနှင့် 8 လက်မ ပင်မပိုက် ကွင်းသစ်တစ်ခုကို ၎င်းနှင့် ဆက်ထားသည်။ မီးသတ်ရေပေးဘောင်ပိုက် ဆက်စပ်နေရာတစ်ခုက ကျန်ရှိ ဖိအား 20 psi ဖြင့် 1,500 gpm ပေးသည်။ ဂါလံ/မိနစ်၊ ပေနှင့် လက်မ။';
$ec_lang['lpn_ex_well_si_title']='မွန်ဒေး တွင်းနှင့် ရေတိုက်၊ L/s (SI)';
$ec_lang['lpn_ex_well_si_desc']='တက်ဆက်စ်ပြည်နယ် မွန်ဒေးရှိ တွင်း၊ ရေတင်စက်၊ စစ်ဆေးဗားလ်၊ ကွင်းနှင့် မြင့်သော ရေတိုက်တို့ပါပြီး 24 နာရီ အချိန်ကာလရှည် ပုံတူလည်ပတ်မှုနှင့် Max day နှင့် Peak hour အတွက် အခြေအနေများ ပါသည်။ မီးသတ်ရေပေးဘောင်ပိုက် ဆက်စပ်နေရာတစ်ခုက ကျန်ရှိ ဖိအား 14 m ဖြင့် 32 L/s ပေးသည်။ လီတာ/စက္ကန့်၊ မီတာနှင့် မီလီမီတာ။';
$ec_lang['lpn_ex_well_title']='မွန်ဒေး တွင်းနှင့် ရေတိုက်၊ gpm (US)';
$ec_lang['lpn_ex_well_desc']='တက်ဆက်စ်ပြည်နယ် မွန်ဒေးရှိ တွင်း၊ ရေတင်စက်၊ စစ်ဆေးဗားလ်၊ ကွင်းနှင့် မြင့်သော ရေတိုက်တို့ပါပြီး 24 နာရီ အချိန်ကာလရှည် ပုံတူလည်ပတ်မှုနှင့် Max day နှင့် Peak hour အတွက် အခြေအနေများ ပါသည်။ မီးသတ်ရေပေးဘောင်ပိုက် ဆက်စပ်နေရာတစ်ခုက ကျန်ရှိ ဖိအား 20 psi ဖြင့် 500 gpm ပေးသည်။ ဂါလံ/မိနစ်၊ ပေနှင့် လက်မ။';
$ec_lang['lpn_result_status_cv']='CV';
$ec_lang['lpn_ovm_dot_clear_one']='ဤကိုယ်ပိုင်တန်ဖိုးကို ရှင်းလင်းရန် နှိပ်ပါ။';
$ec_lang['lpn_ovm_dot_alt']='ဤကိုယ်ပိုင်တန်ဖိုးကို အစားထိုးရွေးချယ်မှု "{alternative}" တွင် သိမ်းထားသည်။';
$ec_lang['lpn_ovm_dot_alt_shared']='ဤကိုယ်ပိုင်တန်ဖိုးကို အစားထိုးရွေးချယ်မှု "{alternative}" တွင် သိမ်းထားပြီး {list} ကလည်း သုံးသဖြင့် ၎င်းကို ရှင်းလင်းခြင်း သို့မဟုတ် တည်းဖြတ်ခြင်းက ၎င်းတို့ကိုပါ ပြောင်းလဲစေသည်။';
$ec_lang['lpn_ovm_dot_set_from']='{name} မှ အမွေရထားသည်။ ပြထားသော တန်ဖိုးကို ကိုင်ကာ ဤအခြေအနေတွင် ကိုယ်ပိုင်တန်ဖိုး ဖြစ်စေရန် နှိပ်ပါ။';
$ec_lang['lpn_morph_vertex']='အကွေ့မှတ်';
$ec_lang['lpn_morph_vertex_base']='ပိုက်လိုင်း၏ အကွေ့များသည် အခြေအနေတိုင်းတွင် တူညီသောကြောင့် ဆက်စပ်နေရာကို အခြေခံတွင်သာ အကွေ့မှတ်သို့ ပြောင်းနိုင်သည်။';
$ec_lang['lpn_morph_vertex_base_ask']='ပိုက်လိုင်း၏ အကွေ့များသည် အခြေအနေတိုင်းတွင် တူညီသောကြောင့် ဆက်စပ်နေရာကို အခြေခံတွင်သာ အကွေ့မှတ်သို့ ပြောင်းနိုင်သည်။ အခြေခံသို့ ပြောင်းပြီး ပြောင်းလဲမလား။';
$ec_lang['lpn_morph_vertex_switch']='အခြေခံသို့ ပြောင်းပြီး ပြောင်းလဲရန်';
$ec_lang['lpn_morph_vertex_type']='{id} ကို အကွေ့မှတ်သို့ မပြောင်းခဲ့ပါ: ဆက်စပ်နေရာသာ အကွေ့မှတ် ဖြစ်နိုင်သည်။';
$ec_lang['lpn_morph_vertex_links']='{id} ကို အကွေ့မှတ်သို့ မပြောင်းခဲ့ပါ: ၎င်းသည် ပိုက်လိုင်း {n} ခုကို ဆက်ထားပြီး အကွေ့မှတ်သည် ပိုက်လိုင်းတစ်ခုတည်းနှင့်သာ သက်ဆိုင်သဖြင့် ဆက်စပ်နေရာတစ်ခုသည် အတိအကျ နှစ်ခုကို ဆက်ထားရမည်။';
$ec_lang['lpn_morph_vertex_kind']='{id} ကို အကွေ့မှတ်သို့ မပြောင်းခဲ့ပါ: ၎င်းနှင့် ရေတင်စက် သို့မဟုတ် ဗားလ်တစ်ခု ချိတ်ဆက်ထားပြီး အကွေ့မှတ်သည် ပိုက်လိုင်းနှင့်သာ သက်ဆိုင်သည်။';
$ec_lang['lpn_morph_vertex_loop']='{id} ကို အကွေ့မှတ်သို့ မပြောင်းခဲ့ပါ: ၎င်း၏ ပိုက်လိုင်းနှစ်ခုသည် အခြားဆက်စပ်နေရာတစ်ခုတည်းသို့ ဆက်ထားပြီး ပိုက်လိုင်းတစ်ခုသည် တူညီသော ဆက်စပ်နေရာတွင် စတင်ပြီး အဆုံးသတ်၍ မရပါ။';
$ec_lang['lpn_morph_vertex_demand']='{id} ကို အကွေ့မှတ်သို့ မပြောင်းခဲ့ပါ: ၎င်းတွင် လိုအင် သို့မဟုတ် ရေထုတ်ကိရိယာ ကိန်းသေ ရှိပြီး အကွေ့မှတ်တွင် မရှိပါ။ ၎င်းတို့ကို 0 သို့ အရင်သတ်မှတ်ပါ။';
$ec_lang['lpn_morph_vertex_customers']='{id} ကို အကွေ့မှတ်သို့ မပြောင်းခဲ့ပါ: ၎င်းနှင့် ဖောက်သည်များ ချိတ်ဆက်ထားပြီး အကွေ့မှတ်တွင် မရှိပါ။';
$ec_lang['lpn_morph_vertex_text']='{id} ကို အကွေ့မှတ်သို့ မပြောင်းခဲ့ပါ: ၎င်းတွင် စာသားတစ်ခု တွဲထားသည်။';
$ec_lang['lpn_morph_vertex_pipes']='{id} ကို အကွေ့မှတ်သို့ မပြောင်းခဲ့ပါ: ၎င်း၏ ပိုက်လိုင်းနှစ်ခုသည် အချင်း သို့မဟုတ် ကြမ်းတမ်းမှု ကွာခြားပြီး ပိုက်လိုင်းတစ်ခုတွင် နှစ်ခုစလုံးကို ထားမရပါ။';
$ec_lang['lpn_morph_vertex_own']='{id} ကို အကွေ့မှတ်သို့ မပြောင်းခဲ့ပါ: ၎င်းတွင် ကိုယ်ပိုင် အမြင့်၊ တဂ်၊ ဖော်ပြချက် သို့မဟုတ် အခြားဒေတာ ရှိပြီး အကွေ့မှတ်တွင် မရှိပါ။ ထိုဒေတာကို အရင်ရှင်းလင်းပါ။';
$ec_lang['lpn_morph_vertex_clear_both']='{id} ရှိ အမြင့် {elev} နှင့် လိုအင်များ {demands} ကို ရှင်းလင်းမလား။';
$ec_lang['lpn_morph_vertex_clear_elev']='{id} ရှိ အမြင့် {elev} ကို ရှင်းလင်းမလား။';
$ec_lang['lpn_morph_vertex_clear_demand']='{id} ရှိ လိုအင်များ {demands} ကို ရှင်းလင်းမလား။';
$ec_lang['lpn_morph_vertex_clear_quality']='{id} ရှိ ကနဦး အရည်အသွေး {quality} ကို ရှင်းလင်းမလား။';
$ec_lang['lpn_morph_vertex_clear_also']='ကနဦး အရည်အသွေး {quality} ကိုလည်း ရှင်းလင်းသည်။';
$ec_lang['lpn_morph_vertex_done']='{n} ခုကို အကွေ့မှတ်များသို့ ပြောင်းပြီး ဖြစ်သည်။ တစ်ခုစီတွင် ပိုက်လိုင်းနှစ်ခုသည် ယခု ပိုက်လိုင်းတစ်ခု ဖြစ်ပြီး ပထမတစ်ခု၏ ID နှင့် တန်ဖိုးများကို ထားရှိသည်။';
$ec_lang['lpn_calc_hint']='“အလိုအလျောက် ပြန်တွက်ချက်ရန်” ကို ဖွင့်ထားလျှင် ဤအမိန့်ကို မလိုအပ်ပါ။';
$ec_lang['lpn_calc_hint_mute']='၎င်းကို ထပ်မပြပါနှင့်';
$ec_lang['lpn_replace_selected_only']='ရွေးထားသော အစိတ်အပိုင်းများသာ';
$ec_lang['lpn_dxf_note_headloss']='ဖိမြင့်ဆင့် ဆုံးရှုံးမှု ပုံသေနည်း: {formula} ({code})။ ROUGHNESS သည် ထိုပုံသေနည်း၏ ကြမ်းတမ်းမှု ကိန်းသေ ဖြစ်သည်။';
$ec_lang['lpn_dxf_note_demand_multiplier']='လိုအင် မြှောက်ကိန်း: {n}။';
$ec_lang['lpn_dxf_sections_header']='ဤကွန်ရက်၏ EPANET အပိုင်းများ: ပုံစံများ၊ ထိန်းချုပ်မှုများ၊ စည်းမျဉ်းများ၊ အချိန်များ၊ ရွေးချယ်စရာများနှင့် ဘလောက်များက မကိုင်ထားနိုင်သော အခြားဆက်တင်များ။ DXF ကို တင်သွင်းသောအခါ EPANET++ က ဤစာသားကို ပြန်ဖတ်သည်။ ဤစာသားကို ရွှေ့နိုင်သည် သို့မဟုတ် ၎င်း၏ အလွှာကို ရေခဲထားနိုင်သည်; ၎င်းကို အလွှာ {layer} တွင် ထားပါ။';
$ec_lang['lpn_dxf_curve_points']='ရေတင်စက် ဖိမြင့်ဆင့် မျဉ်းကွေး အမှတ်များ (စီးနှုန်း၊ ဖိမြင့်ဆင့်)';
$ec_lang['lpn_file_import_msx']='EPANET-MSX ဖိုင်…';
$ec_lang['lpn_file_import_msx_tip']='EPANET-MSX ဖိုင် (.msx) ကို ဤစီမံကိန်းတွင် ပူးတွဲပါ၊ သို့မဟုတ် ပူးတွဲပြီးသားကို ပြပါ။ ၎င်းကို စီမံကိန်းနှင့်အတူ သိမ်းထားပြီး မပြောင်းလဲဘဲ ပြန်ရေးကာ အချိန်ကာလရှည် ပုံတူလည်ပတ်မှုတွင် EPANET-MSX အင်ဂျင်က လည်ပတ်သည်။';
$ec_lang['lpn_file_export_item_msx']='EPANET-MSX ဖိုင်…';
$ec_lang['lpn_file_export_msx_tip']='ပူးတွဲထားသော EPANET-MSX ဖိုင်ကို တင်သွင်းခဲ့သည့်အတိုင်း အတိအကျ ဒေါင်းလုဒ်လုပ်ပါ။';
$ec_lang['lpn_msx_report_heading']='ပူးတွဲထားသည်: {file}';
$ec_lang['lpn_msx_report_kept']='ဤ EPANET-MSX ဖိုင်ကို စီမံကိန်းနှင့်အတူ သိမ်းထားပြီး EPANET-MSX ဖိုင်ကို ထုတ်ယူသောအခါ မပြောင်းလဲဘဲ ပြန်ရေးသည်။ ရေအရည်အသွေးကို ဆက်တင်များ၊ တွက်ချက်မှု၊ အရည်အသွေးအောက်တွင် အမျိုးစုံ (EPANET-MSX) ဟု သတ်မှတ်ထားသဖြင့် အချိန်ကာလရှည် ပုံတူလည်ပတ်မှုက ဖိုင်ရှိ မျိုးစိတ်တိုင်းကို လည်ပတ်သည်။';
$ec_lang['lpn_msx_report_species']='ဖိုင်ရှိ မျိုးစိတ်များ: {list}။';
$ec_lang['lpn_msx_report_no_species']='ဖိုင်တွင် မျိုးစိတ် မစာရင်းပြထားပါ။';
$ec_lang['lpn_msx_too_big']='{file} သည် ဘရောက်ဇာ သိုလှောင်မှုတွင် သိမ်းထားရန် ကြီးလွန်းသဖြင့် မပူးတွဲခဲ့ပါ။';
$ec_lang['lpn_msx_report_missing']='ဖိုင်ရှိ ဤကွန်ရက်တွင် မရှိသော ID များ: {ids}။';
$ec_lang['lpn_msx_not_msx']='{file} သည် EPANET-MSX ဖိုင်နှင့် မတူပါ: ၎င်းတွင် [SPECIES] အပိုင်း မရှိပါ။';
$ec_lang['lpn_msx_attached_heading']='ပူးတွဲထားသော EPANET-MSX ဖိုင်: {file}';
$ec_lang['lpn_msx_removed']='{file} ကို ဤစီမံကိန်းမှ ဖယ်ရှားပြီးပါပြီ။';
$ec_lang['lpn_quality_msx']='အမျိုးစုံ (EPANET-MSX)';
$ec_lang['lpn_quality_msx_species']='မျိုးစိတ်';
$ec_lang['lpn_quality_msx_species_tip']='မြေပုံ အရောင်များ၊ ဇယားများ ပင်န်နှင့် ဂရပ် ပင်န်တို့ ပြသသော EPANET-MSX မျိုးစိတ်။ ဖိုင်ရှိ မျိုးစိတ်တိုင်းကို တူညီသော လည်ပတ်မှုတွင် တွက်ချက်သဖြင့် ၎င်းကို ပြောင်းရာတွင် လည်ပတ်မှုသစ် မလိုပါ။ တန်ဖိုးများသည် EPANET-MSX ဖိုင်က ကြေညာထားသော ယူနစ်များဖြင့် ဖြစ်ပြီး ရေထဲရှိ (bulk) မျိုးစိတ်အတွက် တစ်လီတာလျှင် ဒြပ်ထု၊ နံရံ မျိုးစိတ်အတွက် ဧရိယာယူနစ်တစ်ခုလျှင် ဒြပ်ထု ဖြစ်သည်။';
$ec_lang['lpn_quality_msx_none']='ဤစီမံကိန်းတွင် EPANET-MSX ဖိုင် မပူးတွဲထားပါ။ ဖိုင်၊ တင်သွင်းရန်၊ ကွန်ရက်၊ EPANET-MSX ဖိုင်ဖြင့် တစ်ခု ပူးတွဲပါ။';
$ec_lang['lpn_result_msx_tip']='EPANET-MSX အင်ဂျင်က တွက်ချက်သော ဤ EPANET-MSX မျိုးစိတ်၏ တန်ဖိုး၊ EPANET-MSX ဖိုင်က ကြေညာထားသော ယူနစ်များဖြင့်။ မျဉ်းအတွက် ၎င်းသည် မျဉ်းတစ်လျှောက် ပျမ်းမျှ ဖြစ်သည်။';
$ec_lang['lpn_inpup_ask_title']='{file} ကို တင်သွင်းရန်';
$ec_lang['lpn_inpup_lead']='ဤ EPANET ဖိုင်ကို တင်သွင်းမည့်နေရာကို ရွေးပါ - ပရောဂျက်အသစ်ထဲသို့ သို့မဟုတ် ဤပရောဂျက်ထဲသို့။\n\nတင်သွင်းသောအခါ အစိတ်အပိုင်းများကို ID ဖြင့် တိုက်ဆိုင်သည်။ တိုက်ဆိုင်သော အစိတ်အပိုင်းများ၏ တန်ဖိုးများ ပြောင်းလဲသည်၊ ဖိုင်တွင်သာ တွေ့ရသော အစိတ်အပိုင်းများ ထည့်သည်၊ ဤပရောဂျက်တွင်သာ တွေ့ရသော အစိတ်အပိုင်းများကို မပြောင်းလဲဘဲ ထားသည်။';
$ec_lang['lpn_inpup_how']='ဤပရောဂျက်တွင် အစိတ်အပိုင်းများကို ID ဖြင့် တိုက်ဆိုင်သည်။ တိုက်ဆိုင်သော အစိတ်အပိုင်းများ၏ တန်ဖိုးများ ပြောင်းလဲသည်၊ ဖိုင်တွင်သာ တွေ့ရသော အစိတ်အပိုင်းများ ထည့်သည်၊ ဤပရောဂျက်တွင်သာ တွေ့ရသော အစိတ်အပိုင်းများကို မပြောင်းလဲဘဲ ထားသည်။';
$ec_lang['lpn_inpup_base_note']='အခြေခံကို ရွေးခြင်းသည် အခြေအနေ၏ ကိုယ်ပိုင်တန်ဖိုးများကို မရှင်းလင်းပါ။';
$ec_lang['lpn_inpup_btn_new']='စီမံကိန်းသစ်';
$ec_lang['lpn_inpup_btn_project']='ဤစီမံကိန်း၊ {project}';
$ec_lang['lpn_inpup_btn_scenario']='{scenario}၊ ယခု ဖွင့်ထားသည်';
$ec_lang['lpn_inpup_btn_newscn']='အခြေအနေသစ်၊ {parent} ၏ ကလေး';
$ec_lang['lpn_inpup_newscn_name']='အခြေအနေသစ်ကို ရွေးလျှင် အမည်';
$ec_lang['lpn_inpup_new_scn']='{parent} ၏ ကလေး ဖြစ်သော အခြေအနေ {scenario} ကို ဖန်တီးပြီး ဖွင့်ပြီးပါပြီ။';
$ec_lang['lpn_inpup_btn_newscn_basic']='အခြေအနေသစ်';
$ec_lang['lpn_inpup_new_scn_basic']='အခြေအနေ {scenario} ကို ဖန်တီးပြီး ဖွင့်ပြီးပါပြီ။';
$ec_lang['lpn_inpup_new_none']='အခြေအနေ မဖန်တီးခဲ့ပါ။';
$ec_lang['lpn_survey_where_title']='တိုင်းတာထားသော အမှတ်များ တင်သွင်းရန်';
$ec_lang['lpn_survey_where_lead']='အမှတ်တစ်ခုစီသည် အမှတ်တစ်ခု (node) ဖြစ်လာသည်။ အမှတ်များ ထားရှိမည့်နေရာကို ရွေးပါ။';
$ec_lang['lpn_survey_where_note']='အခြေအနေတစ်ခုတွင် အမှတ်များသည် အခြေခံတွင် လှုပ်ရှားမှုမရှိဘဲ ထိုနေရာတွင်သာ လှုပ်ရှားသည်။ အခြေခံကို ရွေးလျှင် ၎င်းတို့ကို အခြေခံသို့ ထည့်သဖြင့် အခြေအနေတိုင်းက အမွေရသည်။';
$ec_lang['lpn_inpup_title']='EPANET ဖိုင်မှ မွမ်းမံရန်';
$ec_lang['lpn_gjup_lead']='ဤ GeoJSON ဖိုင်ကို တင်သွင်းမည့်နေရာကို ရွေးပါ - ပရောဂျက်အသစ်ထဲသို့ သို့မဟုတ် ဤပရောဂျက်ထဲသို့။\n\nတင်သွင်းသောအခါ အစိတ်အပိုင်းများကို ID ဖြင့် တိုက်ဆိုင်သည်။ တိုက်ဆိုင်သော အစိတ်အပိုင်းများ၏ တန်ဖိုးများ ပြောင်းလဲသည်၊ ဖိုင်တွင်သာ တွေ့ရသော အစိတ်အပိုင်းများ ထည့်သည်၊ ဤပရောဂျက်တွင်သာ တွေ့ရသော အစိတ်အပိုင်းများကို မပြောင်းလဲဘဲ ထားသည်။';
$ec_lang['lpn_gjup_title']='GeoJSON ဖိုင်မှ မွမ်းမံရန်';
$ec_lang['lpn_gjup_h_notes']='တင်သွင်းမှု မှတ်စုများ';
$ec_lang['lpn_inpup_heading']='{project} ၏ {scenario} ထဲသို့ {file} ကို တင်သွင်းပြီး';
$ec_lang['lpn_inpup_counts']='ပြောင်းလဲသော တန်ဖိုးများ ({n})၊ အစိတ်အပိုင်းများပေါ်တွင် ({m})။ ထည့်သော အစိတ်အပိုင်းများ ({a})။ ဖိုင်တွင် မပါဘဲ ထားရှိသော အစိတ်အပိုင်းများ ({k})။';
$ec_lang['lpn_inpup_undo']='ပြန်ဖျက်ရန်က ၎င်းအားလုံးကို အဆင့်တစ်ဆင့်တည်းဖြင့် ပြန်ထားသည်။';
$ec_lang['lpn_inpup_nothing']='ဖိုင်ရှိ ဤနေရာရှိ အစိတ်အပိုင်းတစ်ခုနှင့် တိုက်ဆိုင်သော တန်ဖိုးတိုင်းသည် {scenario} တွင် တူညီပြီးသား ဖြစ်သည်။';
$ec_lang['lpn_inpup_status']='{project} ၏ {scenario} ထဲသို့ {file} ကို တင်သွင်းပြီး။ ပြောင်းလဲသော တန်ဖိုးများ ({n})။ ထည့်သော အစိတ်အပိုင်းများ ({a})။';
$ec_lang['lpn_inpup_h_changed']='ပြောင်းလဲသော တန်ဖိုးများ';
$ec_lang['lpn_inpup_row']='{id}၊ {property}: {old} မှ {new}';
$ec_lang['lpn_inpup_more']='နောက်ထပ် {n} ခု';
$ec_lang['lpn_inpup_blank']='လွတ်';
$ec_lang['lpn_inpup_h_added']='ထည့်သော အစိတ်အပိုင်းများ';
$ec_lang['lpn_inpup_h_kept']='ထားရှိသည်၊ ဖိုင်တွင် မပါ';
$ec_lang['lpn_inpup_h_na']='မအသုံးချပါ';
$ec_lang['lpn_inpup_na_general']='ဖိုင်တွင် {items} လည်း ပါသည်။ ၎င်းတို့ကို မအသုံးချခဲ့ပါ။';
$ec_lang['lpn_inpup_na_type']='ဖိုင်က ဤအစိတ်အပိုင်းများအတွက် မတူသော အမျိုးအစားကို ဖော်ပြထားသဖြင့် ၎င်းတို့၏ တန်ဖိုး တစ်ခုမျှ မပြောင်းခဲ့ပါ: {ids}';
$ec_lang['lpn_inpup_na_owned']='ပိုက်အမျိုးအစားက ဤပိုက်လိုင်းများ၏ တန်ဖိုးအချို့ကို ဖော်ပြထားသဖြင့် ထိုတန်ဖိုးများကို မပြောင်းခဲ့ပါ: {ids}';
$ec_lang['lpn_inpup_na_roughness']='ဤစီမံကိန်းသည် ဒါစီ-ဝိုင်စ်ဘတ် ပုံသေနည်းကို သုံးပြီး ထိုအခြေအနေတွင် ကြမ်းတမ်းမှုကို မနှိုင်းယှဉ်သဖြင့် ကြမ်းတမ်းမှုကို မအသုံးချခဲ့ပါ။';
$ec_lang['lpn_inpup_na_geo']='ဖိုင်နှင့် ဤစီမံကိန်းတို့သည် မတူသော သြဒီနိတ်စနစ်များကို သုံးသဖြင့် ဖိုင်တွင်သာ ရှိသော အစိတ်အပိုင်းများ ({n}) ကို မထည့်ခဲ့ပါ။';
$ec_lang['lpn_inpup_na_refs']='ထည့်ထားသော ဤအစိတ်အပိုင်းများသည် ဤစီမံကိန်းတွင် မရှိသော ပုံစံ သို့မဟုတ် မျဉ်းကွေးကို ရည်ညွှန်းသဖြင့် ရည်ညွှန်းချက်ကို ချန်လှပ်ခဲ့သည်: {ids}';
$ec_lang['lpn_inpup_na_msx']='ဤဖိုင်နှင့်အတူ ရွေးထားသော .msx ဖိုင်ကို မဖတ်ခဲ့ပါ။ ဤစီမံကိန်းတွင် ပူးတွဲရန် ၎င်းကို တစ်ဖိုင်တည်း ရွေးပါ။';
$ec_lang['lpn_inpup_refused_heading']='{project} တွင် ဘာမျှ မပြောင်းခဲ့ပါ။';
$ec_lang['lpn_inpup_refused_lead']='ဖိုင်၏ ယူနစ်များသည် ဤစီမံကိန်း၏ ယူနစ်များနှင့် ကွာခြားပြီး ဤစာမျက်နှာသည် ဖိုင်ရှိ ကိန်းဂဏန်းများကို မပြောင်းလဲပါ။ ဖိုင်ကို စီမံကိန်းသစ်အဖြစ် တင်သွင်းပါ၊ သို့မဟုတ် ယူနစ်တူ သုံးသော စီမံကိန်းကို ဖွင့်ပါ။';
$ec_lang['lpn_inpup_unit_row']='{family}: ဖိုင်က {file} ကို သုံးပြီး ဤစီမံကိန်းက {project} ကို သုံးသည်။';
$ec_lang['lpn_inpup_method_row']='ဖိမြင့်ဆင့် ဆုံးရှုံးမှု ပုံသေနည်း: ဖိုင်က {file} ကို သုံးပြီး ဤစီမံကိန်းက {project} ကို သုံးသည်။';
$ec_lang['lpn_inpup_refused_lead_formula']='ဖိုင်၏ ဖိမြင့်ဆင့် ဆုံးရှုံးမှု ပုံသေနည်းသည် ဤစီမံကိန်း၏ ပုံသေနည်းနှင့် ကွာခြားပြီး ဤစာမျက်နှာသည် ကြမ်းတမ်းမှု တန်ဖိုးများကို မပြောင်းလဲပါ။ ဖိုင်ကို စီမံကိန်းသစ်အဖြစ် တင်သွင်းပါ၊ သို့မဟုတ် ပုံသေနည်းတူ သုံးသော စီမံကိန်းကို ဖွင့်ပါ။';
$ec_lang['lpn_inpup_refused_lead_both']='ဖိုင်၏ ယူနစ်များနှင့် ဖိမြင့်ဆင့် ဆုံးရှုံးမှု ပုံသေနည်းသည် ဤစီမံကိန်း၏ အရာများနှင့် ကွာခြားပြီး ဤစာမျက်နှာသည် ဖိုင်ရှိ ကိန်းဂဏန်းများကို မပြောင်းလဲပါ။ ဖိုင်ကို စီမံကိန်းသစ်အဖြစ် တင်သွင်းပါ၊ သို့မဟုတ် ယူနစ်နှင့် ပုံသေနည်းတူ သုံးသော စီမံကိန်းကို ဖွင့်ပါ။';
$ec_lang['lpn_inpup_failed']='မွမ်းမံမှု မပြီးမီ ရပ်သွားသဖြင့် {project} တွင် ဘာမျှ မပြောင်းခဲ့ပါ။ ဖွင့်ရန် ဖိုင်ကို စီမံကိန်းသစ်အဖြစ် တင်သွင်းပါ။ အကြောင်းရင်း: {reason}';
$ec_lang['lpn_inpup_i_positions']='ရှိပြီးသား အစိတ်အပိုင်းများ၏ အနေအထားများ';
$ec_lang['lpn_inpup_i_connections']='ချိတ်ဆက်မှုများ';
$ec_lang['lpn_inpup_i_descriptions']='ဖော်ပြချက်များ';
$ec_lang['lpn_inpup_i_patterns']='ပုံစံများ';
$ec_lang['lpn_inpup_i_curves']='မျဉ်းကွေးများ';
$ec_lang['lpn_inpup_i_controls']='ထိန်းချုပ်မှုများ';
$ec_lang['lpn_inpup_i_rules']='စည်းမျဉ်းများ';
$ec_lang['lpn_inpup_i_options']='ရွေးချယ်စရာများ';
$ec_lang['lpn_roughness_method_note']='⚠ {method} အတွက် ပုံမှန်အကွာအဝေးအပြင်ရှိ ကြမ်းတမ်းမှုပါ ပိုက်လိုင်းများ: {n}။ တန်ဖိုးများ မပြောင်းလဲဘဲ အခြား ပွတ်တိုက်မှု နည်းလမ်းအတွက် ထည့်ထားခြင်း ဖြစ်နိုင်သည်။';
$ec_lang['lpn_field_cv_tip']='ဤပိုက်လိုင်းသည် စစ်ဆေးဗားလ်ကဲ့သို့ ရေကို ၎င်း၏ စတင်အမှတ်မှ အဆုံးအမှတ်သို့သာ ဖြတ်စီးစေသည်။ စီးနှုန်း ပြောင်းပြန်ဖြစ်မည့်အခါ ရှေ့သို့ ပြန်စီးနိုင်သည်အထိ ပိုက်လိုင်းပိတ်သည်။ EPANET က ဤအနေအထားကို CV ဟု ခေါ်သည်။';
$ec_lang['lpn_theme_hc']='အလင်းအမှောင်ကွာခြားမှု မြင့်';
$ec_lang['lpn_theme_amber']='ပယင်းရောင်';
$ec_lang['lpn_theme_green']='အစိမ်းရောင်';
$ec_lang['lpn_theme_platinum']='ပလက်တီနမ်';
$ec_lang['lpn_theme_rounded']='ထောင့်ဝိုင်း';
$ec_lang['lpn_theme_desktop']='ဒက်စ်တော့';
$ec_lang['lpn_theme_newspaper']='သတင်းစာ';
$ec_lang['lpn_theme_arcade']='အာကိတ်';
$ec_lang['lpn_theme_space']='အာကာသ';
$ec_lang['lpn_theme_prairie']='မြက်ခင်းပြင်';
$ec_lang['lpn_ovl_clear_same']='အမွေရတန်ဖိုးနှင့် တူသော ကိုယ်ပိုင်တန်ဖိုးများ ရှင်းလင်းရန်';
$ec_lang['lpn_ovl_clear_same_ask']='{name} ၏ အမွေရ တန်ဖိုးနှင့် တူသော ကိုယ်ပိုင်တန်ဖိုးများ (စုစုပေါင်း {n}) ကို ရှင်းလင်းမလား။ တန်ဖိုးတိုင်း ရှိသည့်အတိုင်း ဆက်ရှိပြီး အမွေရ ပြန်ဖြစ်သည်။ ပြန်ဖျက်ရန်က ၎င်းကို ပြန်ပြောင်းသည်။';
$ec_lang['lpn_settings_held_item']='{setting}: {restores}';
$ec_lang['lpn_ovm_restores']='ရှင်းလင်းခြင်းက {value}၊ {source} ကို ပြန်ထားသည်။';
$ec_lang['lpn_settings_held_from']='{parent} ရှိ တန်ဖိုး';
$ec_lang['lpn_settings_held_default']='ပုံမှန်';
$ec_lang['lpn_settings_held_none']='စာသား မရှိ';
$ec_lang['lpn_dem_scenario']='ဤနေရာတွင် ရေးသော အမြင့်များသည် အခြေအနေ {scenario} ရှိ ကိုယ်ပိုင်တန်ဖိုးများ ဖြစ်သည်။';
$ec_lang['lpn_dem_base']='ဤနေရာတွင် ရေးသော အမြင့်များသည် အခြေခံထဲသို့ ဝင်သဖြင့် အမြင့်ကို ကိုယ်ပိုင်မပြုရသေးသော အခြေအနေတိုင်းက ၎င်းတို့ကို အမွေရသည်။';
$ec_lang['lpn_settings_grp_size']='အရွယ်အစား';
$ec_lang['lpn_settings_grp_angle']='ထောင့်';
$ec_lang['lpn_settings_grp_zoom']='ဇူးမ်';
$ec_lang['lpn_settings_grp_positions']='အနေအထားများ';
$ec_lang['lpn_settings_grp_thematic']='အကြောင်းအရာဆိုင်ရာ';
$ec_lang['lpn_time_run_unbalanced']='မညီမျှသော အချိန်အဆင့်များ ({n})။';
$ec_lang['lpn_time_run_warnings']='သတိပေးချက်များ ({n})။';
$ec_lang['lpn_time_run_see_report']='{report} ကို ကြည့်ပါ။';
$ec_lang['lpn_scncmp_progress']='အခြေအနေ {total} ခုအနက် {done} ခုမြောက်ကို ဖြေရှင်းနေသည်…';
$ec_lang['lpn_scncmp_stopped']='အခြေအနေ {total} ခုအနက် {done} ခုပြီးနောက် ရပ်လိုက်သည်။ အောက်ပါ ရလဒ်များမှာ ပြီးပြီးသား ဖြစ်သည်။';
$ec_lang['lpn_scnres_title']='အစိတ်အပိုင်းအလိုက် ရလဒ်များ';
$ec_lang['lpn_scnres_col']='{quantity} ({unit})၊ {scenario}';
$ec_lang['lpn_scnres_none']='ပြရန် ရလဒ်အနည်းဆုံးတစ်ခုကို အမှန်ခြစ်ပါ။';
$ec_lang['lpn_scnres_empty']='ဤစီမံကိန်းတွင် ဤအစိတ်အပိုင်းများ မရှိပါ။';
$ec_lang['lpn_scnres_time_note']='စုစုပေါင်း လည်ပတ်ချိန်ရှိ အခြေအနေကို ဖန်သားပြင်ပေါ်ရှိ အချိန်အဆင့် {time} တွင် ဖတ်သည်၊ ၎င်း၏ လည်ပတ်မှု ပိုစောစွာ ပြီးလျှင် နောက်ဆုံး အချိန်အဆင့်တွင် ဖတ်သည်။ ခေါင်းစဉ်တိုင်းက ဖတ်သော အချိန်ကို ပြသည်။';
$ec_lang['lpn_scnres_at_time']='({time})';
$ec_lang['lpn_scnres_steady']='(တည်ငြိမ်အခြေအနေ)';
$ec_lang['lpn_scnres_not_converged']='(ပေါင်းစည်းမှု မရောက်ပါ)';
$ec_lang['lpn_scnres_not_converged_note']='{mark} ဟု အမှတ်အသားပြုထားသော ကော်လံသည် ဖြေရှင်းစက်က ပေါင်းစည်းမှုမရောက်ဘဲ ရပ်မတိုင်မီ ရောက်ခဲ့သော နောက်ဆုံး ရလဒ်များကို ပြသည်။';
$ec_lang['lpn_scnres_failed']='{scenario} ကို ဖြေရှင်း၍မရသဖြင့် ၎င်း၏ ကော်လံများ လွတ်နေသည်။ {why}';
$ec_lang['lpn_scnres_flow_tip']='စီးနှုန်း၏ လက္ခဏာသည် ဖြေရှင်းစက်၏ အတွင်းပိုင်း လမ်းကြောင်း လက္ခဏာဖြစ်သည်။ အခြေအနေများအကြား စီးနှုန်း လမ်းကြောင်းပြောင်း မပြောင်းကို ဤနေရာတွင် ပြရန်မှလွဲ၍ ဖြေရှင်းစက်အပြင်ဘက်တွင် အသုံးမဝင်ပါ။';
$ec_lang['lpn_scnres_stale']='ပြန်တွက်ချက်ရန်ကို ပိတ်ထားသဖြင့် မြေပုံပေါ်နှင့် ဇယားများ ပင်န်ရှိ ရလဒ်များသည် ယခင်ဖြေရှင်းမှုမှ ဖြစ်သည်။ ဤနေရာရှိ {scenario} ကော်လံများကို လက်ရှိ ထည့်သွင်းချက်များမှ ဖြေရှင်းထားသဖြင့် ၎င်းတို့နှင့် ကွာခြားနိုင်သည်။';
$ec_lang['lpn_report_copy_html']='HTML ကော်ပီ';
$ec_lang['lpn_demand_cats']='လိုအင် အမျိုးအစားများ';
$ec_lang['lpn_demand_total_tip']='ဤဆက်စပ်နေရာရှိ လိုအင် အမျိုးအစားအားလုံး၏ အခြေခံ လိုအင်များ၏ စုစုပေါင်း။ အမျိုးအစားတစ်ခုကို ပြောင်းရန် လိုအင် အမျိုးအစားများ သေတ္တာကို ဖွင့်ပါ။';
$ec_lang['lpn_when']='စမ်းသပ်သော အစီရင်ခံချိန်အဆင့်';
$ec_lang['lpn_when_now']='ဖန်သားပြင်ပေါ်ရှိ အစီရင်ခံချိန်အဆင့်';
$ec_lang['lpn_when_hour']='ရွေးထားသော အစီရင်ခံချိန်အဆင့်';
$ec_lang['lpn_when_minp']='အနိမ့်ဆုံး ဖိအားရှိ အစီရင်ခံချိန်အဆင့်';
$ec_lang['lpn_when_all']='အစီရင်ခံချိန်အဆင့်တိုင်း၊ အဆိုးဆုံးအခြေအနေ';
$ec_lang['lpn_when_step']='အစီရင်ခံချိန်အဆင့်';
$ec_lang['lpn_when_run']='လည်ပတ်မှုတစ်ခုလုံး';
$ec_lang['lpn_dur_option']='သတ်မှတ်ထားသော ကြာချိန်အတွက် မီးလောင်မှု';
$ec_lang['lpn_dur_start']='မီးစတင်သည့်အချိန်';
$ec_lang['lpn_dur_junction']='မီးလောင်သော ဆက်စပ်နေရာ';
$ec_lang['lpn_dur_junction_none']='မည်သည့်အရာမျှ မရွေးထားပါ။ မြေပုံပေါ်တွင် ဆက်စပ်နေရာတစ်ခုကို ရွေးပါ။';
$ec_lang['lpn_dur_junction_many']='အများအပြား ရွေးထားသည်။ မြေပုံပေါ်တွင် ဆက်စပ်နေရာတစ်ခုကို ရွေးပါ။';
$ec_lang['lpn_dur_length']='မီးကြာချိန်';
$ec_lang['lpn_dur_length_tip']='2:00 ကဲ့သို့ နာရီနှင့် မိနစ်။ မီးငြိမ်းသတ်ရေးစီးနှုန်းသည် မြေပုံပေါ်တွင် ရွေးထားသော ဆက်စပ်နေရာတစ်ခုတွင် စတင်ချိန်မှ ဤကြာချိန်အထိ ထုတ်ယူသော လိုအပ်သော မီးငြိမ်းသတ်ရေးစီးနှုန်း ဖြစ်သည်။ အချိန်ကာလရှည် ပုံတူလည်ပတ်မှုတစ်ခုလုံးကို ကွန်ရက်၏ မိတ္တူပေါ်တွင် လည်ပတ်ပြီး မီးမလောင်သော တူညီသည့် လည်ပတ်မှုနှင့် နှိုင်းယှဉ်သည်။ စတင်ချိန်နှင့် ကြာချိန်သည် ပုံစံ အချိန်အဆင့်၏ ကိန်းပြည့် အဆများ ဖြစ်ရမည်။ နောက်ဆုံး အစီရင်ခံချိန်အဆင့်တွင် ဆက်စပ်နေရာတစ်ခုမျှ မီးမလောင်သော လည်ပတ်မှုနှင့် 0.14 psi (1 kPa) ခန့်ထက် မကွာ၍ ရေတိုက်တစ်ခုမျှ 0.3 ft (0.1 m) ခန့်ထက် မကွာလျှင် စနစ်ပြန်ကောင်းသည်ဟု ယူဆသည်။';
$ec_lang['lpn_dur_no_junction']='မီးလောင်မှုအတွက် ဆက်စပ်နေရာတစ်ခု ရွေးပါ။';
$ec_lang['lpn_dur_bad_time']='စတင်ချိန်နှင့် ကြာချိန်သည် ပုံစံ အချိန်အဆင့် {step} ၏ ကိန်းပြည့် အဆများ ဖြစ်ရမည်ဖြစ်ပြီး မီးသည် လည်ပတ်မှုအတွင်း စတင်ရမည်။';
$ec_lang['lpn_dur_head']='ဆက်စပ်နေရာ {id} တွင် {start} မှ {end} အထိ မီးငြိမ်းသတ်ရေးစီးနှုန်း {flow}။';
$ec_lang['lpn_dur_holds']='✓ ဆက်စပ်နေရာ {id} သည် မီးလောင်နေစဉ် {time} တွင် အနည်းဆုံး {pressure} ကို ထိန်းထားနိုင်ပြီး ကျန်ရှိ ဖိအား {residual} ထက် မြင့်သည်။';
$ec_lang['lpn_dur_shortfall']='⚠ ဆက်စပ်နေရာ {id} တွင် {time} အချိန်၌ မီးငြိမ်းသတ်ရေးစီးနှုန်း {flow} အနက် {delivered} သာ ပေးစွမ်းနိုင်သဖြင့် ကျန်ရှိ ဖိအားသည် ထိုမီးလောင်မှုအတွက် စမ်းသပ်မှု မဟုတ်ပါ။';
$ec_lang['lpn_dur_fails']='⚠ ဆက်စပ်နေရာ {id} သည် မီးလောင်နေစဉ် {time} တွင် {pressure} သို့ ကျပြီး ကျန်ရှိ ဖိအား {residual} အောက်ဖြစ်သည်။';
$ec_lang['lpn_dur_lowest']='မည်သည့်နေရာတွင်မဆို အနိမ့်ဆုံး ဖိအားသည် {time} တွင် ဆက်စပ်နေရာ {id} ၌ {pressure} ဖြစ်သည်။';
$ec_lang['lpn_dur_no_empty']='✓ ရေတိုက်တစ်ခုမျှ မဗလာဖြစ်ပါ။';
$ec_lang['lpn_dur_empties']='⚠ ရေတိုက် {id} သည် {time} တွင် ဗလာဖြစ်သည်။ ထိုအဆင့်မှစ၍ ဖိအားများကို မဖတ်ပါ။';
$ec_lang['lpn_dur_recovers']='✓ မီးလောင်ပြီးနောက် စနစ်ပြန်ကောင်းသည်: နောက်ဆုံး အစီရင်ခံချိန်အဆင့် {time} တွင် ဆက်စပ်နေရာတစ်ခုမျှ မီးမလောင်သော လည်ပတ်မှုနှင့် {pressure} ထက်ပို၍ မကွာဘဲ ရေတိုက်တစ်ခုမျှ {level} ထက်ပို၍ မကွာပါ။';
$ec_lang['lpn_dur_not_back_tank']='⚠ နောက်ဆုံး အစီရင်ခံချိန်အဆင့် {time} တွင် ရေတိုက် {id} သည် မီးမလောင်သော အဆင့်သို့ မပြန်ရောက်သေးပါ။ ခွင့်ပြုသော ကွာဟချက် {tolerance} နှင့် နှိုင်းယှဉ်လျှင် ကွာခြားချက်မှာ {level} ဖြစ်သည်။';
$ec_lang['lpn_dur_not_back_junction']='⚠ နောက်ဆုံး အစီရင်ခံချိန်အဆင့် {time} တွင် ဆက်စပ်နေရာ {id} သည် မီးမလောင်သော ဖိအားသို့ မပြန်ရောက်သေးပါ။ ခွင့်ပြုသော ကွာဟချက် {tolerance} နှင့် နှိုင်းယှဉ်လျှင် ကွာခြားချက်မှာ {pressure} ဖြစ်သည်။';
$ec_lang['lpn_dur_recovery_to_end']='မီးသည် လည်ပတ်မှု အဆုံးအထိ ကြာသဖြင့် ၎င်းပြီးနောက် ပြန်ကောင်းမှုကို မအကဲဖြတ်ပါ။';
$ec_lang['lpn_dur_recovery_cut']='လည်ပတ်မှုသည် ၎င်း၏အဆုံးမတိုင်မီ ရပ်သွားသဖြင့် မီးလောင်ပြီးနောက် ပြန်ကောင်းမှုကို မအကဲဖြတ်ပါ။';
$ec_lang['lpn_dur_col_pressure']='မီးလောင်သော ဆက်စပ်နေရာရှိ ဖိအား';
$ec_lang['lpn_dur_col_nofire']='မီးမလောင်လျှင် ဖိအား';
$ec_lang['lpn_dur_col_low']='ရောက်ခဲ့သော အနိမ့်ဆုံး အဆင့်';
$ec_lang['lpn_col_level']='အဆင့်';
$ec_lang['lpn_dur_col_margin']='အနိမ့်ဆုံး ရေအနက်အထက်';
$ec_lang['lpn_dur_col_drop']='စတင်ချိန်မှ ကျဆင်းမှု';
$ec_lang['lpn_dur_col_end']='အဆုံးရှိ အဆင့်';
$ec_lang['lpn_dur_col_end_nofire']='မီးမလောင်လျှင် အဆုံးရှိ အဆင့်';
$ec_lang['lpn_crit_col_hours']='အနိမ့်ဆုံးအောက် နာရီ';
$ec_lang['lpn_crit_col_stopped']='လည်ပတ်မှု ရပ်သည့်အချိန်';
$ec_lang['lpn_crit_col_empty']='ရေတိုက် ဗလာဖြစ်သည်';
$ec_lang['lpn_ds_run_note']='အစီရင်ခံချိန်အဆင့်တိုင်းတွင် လည်ပတ်မှုတစ်ခုလုံးအပေါ် အကဲဖြတ်သည်။';
$ec_lang['lpn_ds_limit_at']='ကန့်သတ်သော အစီရင်ခံချိန်အဆင့်: {time}။';
$ec_lang['lpn_ds_empties_at']='⚠ လိုအင် စကေး {m} တွင် ရေတိုက်တစ်ခုသည် {time} တွင် ဗလာဖြစ်သည်။';
$ec_lang['lpn_ds_lowest_at_time']='လိုအင် စကေး {m} တွင် အနိမ့်ဆုံး ဖိအားသည် {time} အချိန်၌ ဆက်စပ်နေရာ {id} တွင် {pressure} ဖြစ်သည်။';
$ec_lang['lpn_crit_run_note']='ပြတ်တောက်မှုတစ်ခုစီကို ပုံတူလည်ပတ်မှုတစ်ခုလုံး ({n} အစီရင်ခံချိန်အဆင့်) အတွက် လည်ပတ်ခဲ့သည်။';
$ec_lang['lpn_ff_working_steps']='လုပ်ဆောင်နေသည်: အစီရင်ခံချိန်အဆင့် {steps} ခုအနက် {step} ခုမြောက်၊ ဆက်စပ်နေရာ {total} ခုအနက် {done} ခုမြောက်။';
$ec_lang['lpn_ff_col_hour']='အနိမ့်ဆုံး စီးနှုန်း အဆင့်';
$ec_lang['lpn_ds_col_hour']='အနိမ့်ဆုံး ဖိအား အဆင့်';
$ec_lang['lpn_ff_no_steps']='ပထမ အစီရင်ခံချိန်အဆင့်ကို မစမ်းသပ်နိုင်မီ {time} တွင် ရေတိုက်တစ်ခု ဗလာဖြစ်သဖြင့် မည်သည့်အဆင့်မျှ မစမ်းသပ်ခဲ့ပါ။';
$ec_lang['lpn_ff_tank_empties']='ရေတိုက်တစ်ခုသည် {time} တွင် ဗလာဖြစ်သည်။ ထိုအချိန်မှစ၍ အဆင့်များကို မစမ်းသပ်ခဲ့ပါ။';
$ec_lang['lpn_crit_col_lowest_tip']='ရေတိုက်တစ်ခု မဗလာဖြစ်မီမှသာ ဖတ်သည်။ ထိုအဆင့်ပြီးနောက် ရင်းမြစ်မရှိတော့သော ဆက်စပ်နေရာများသည် အဓိပ္ပာယ်မရှိသော ဖိအားများကို အစီရင်ခံသည်။ ရေတိုက် ဗလာဖြစ်သည် ကော်လံက ထိုအဆင့်ကို ပေးသည်။';
$ec_lang['lpn_crit_empty_note']='အနိမ့်ဆုံး ဖိအားများကို ရေတိုက်တစ်ခု မဗလာဖြစ်မီမှ ဖတ်သည်။ အနိမ့်ဆုံးအောက်ရှိ ဆက်စပ်နေရာများတွင် ထိုအဆင့်မှစ၍ ရင်းမြစ်မရှိတော့သော ဆက်စပ်နေရာများ ပါဝင်သည်။';
$ec_lang['lpn_ff_at_step']='အစီရင်ခံချိန်အဆင့် {time} တွင် စမ်းသပ်ခဲ့သည်။';
$ec_lang['lpn_ff_at_minp']='စမ်းသပ်သော ဆက်စပ်နေရာများအကြား အနိမ့်ဆုံး ဖိအားရှိ အစီရင်ခံချိန်အဆင့် {time} တွင် စမ်းသပ်ခဲ့သည်။';
$ec_lang['lpn_ff_at_all']='အစီရင်ခံချိန်အဆင့် {n} ခုအနက် အဆိုးဆုံး။ တန်းတစ်ခုစီသည် ထိုဆက်စပ်နေရာအတွက် အနိမ့်ဆုံး ရရှိနိုင်သော စီးနှုန်းရှိ အဆင့်ကို ပြသည်။';
$ec_lang['lpn_ff_col_more']='အခြား အရေအတွက်';
$ec_lang['lpn_crit_col_unserved_peak']='မဖြည့်ဆည်းနိုင်သော အကြီးဆုံး လိုအင်';
$ec_lang['lpn_file_import_dxfnet']='DXF ဖိုင်…';
$ec_lang['lpn_file_import_dxfnet_tip']='ဤစာမျက်နှာက ထုတ်ယူခဲ့သော DXF ဖိုင်မှ စီမံကိန်းသစ်တစ်ခု ဖန်တီးပါ။ C-WATR-MODL- ဖြင့် စသော အလွှာများရှိ ဘလောက်များနှင့် ပိုလီလိုင်းများကို ၎င်းတို့၏ ဂုဏ်ရည်များနှင့်အတူ ဖတ်သည်။ ပုံဆွဲထဲရှိ အခြားအရာမည်သည့်အရာကို စာရင်းပြပြီး မဖတ်ပါ။';
$ec_lang['lpn_dxfnet_note_layer_foreign']='ဤအလွှာများသည် {prefix} ဖြင့် မစသဖြင့် ၎င်းတို့ပေါ်ရှိ မည်သည့်အရာမျှ မဖတ်ခဲ့ပါ။';
$ec_lang['lpn_dxfnet_note_layer_unknown']='ဤအလွှာအမည်များသည် {prefix} ဖြင့် စသော်လည်း ဤစာမျက်နှာက ရေးသည့် အစိတ်အပိုင်း ကုဒ် (NODE၊ LINK၊ RESV၊ TANK၊ PUMP၊ VALV သို့မဟုတ် CUST) နှင့် ထို့နောက် အစားထိုးရွေးချယ်မှုတစ်ခုဖြင့် မဆက်သဖြင့် ၎င်းတို့ပေါ်ရှိ မည်သည့်အရာမျှ မဖတ်ခဲ့ပါ။';
$ec_lang['lpn_dxfnet_note_alternative']='ဤအလွှာများသည် ဖတ်ခဲ့သော အစားထိုးရွေးချယ်မှု {alt} မဟုတ်သည့် အခြားအစားထိုးရွေးချယ်မှုတစ်ခုနှင့် သက်ဆိုင်သဖြင့် ၎င်းတို့ပေါ်ရှိ မည်သည့်အရာမျှ မဖတ်ခဲ့ပါ။';
$ec_lang['lpn_dxfnet_note_alt_read']='ပုံဆွဲတွင် BASE အစားထိုးရွေးချယ်မှု မရှိပါ။ အစားထိုးရွေးချယ်မှု {alt} ကို ဖတ်ခဲ့သည်။';
$ec_lang['lpn_dxfnet_note_curve_differs']='ဤရေတင်စက်များသည် အခြားရေတင်စက်တစ်ခုက အမှတ်မတူဘဲ သုံးသော မျဉ်းကွေး ID ကို ဖော်ပြသည်။ ပထမမျဉ်းကွေးကို ထားရှိခဲ့သည်။';
$ec_lang['lpn_dxfnet_note_shapes']='ဤအလွှာများတွင် ဤတင်သွင်းမှုက မဖတ်သော ရေးဆွဲပုံများ ရှိသည်။ ၎င်းတို့အတွက် တင်သွင်းရန်၊ ရေးဆွဲပုံများ၊ DXF ဖိုင်ကို သုံးပါ။';
$ec_lang['lpn_dxfnet_note_entity_unread']='ဤအရာများသည် ၎င်းတို့၏ အလွှာတွင် ဤတင်သွင်းမှုက ဖတ်သော အမျိုးအစား မဟုတ်သဖြင့် မတင်သွင်းခဲ့ပါ။';
$ec_lang['lpn_dxfnet_note_paper_space']='စာရွက်နေရာရှိ အရာများကို မဖတ်ခဲ့ပါ: {n}။';
$ec_lang['lpn_dxfnet_note_tag_unknown']='ဤဂုဏ်ရည်တဂ်များသည် ၎င်းတို့၏ ဘလောက်အတွက် ဤစာမျက်နှာက ရေးသည့်အရာများ မဟုတ်သဖြင့် ၎င်းတို့၏ တန်ဖိုးများကို မတင်သွင်းခဲ့ပါ။';
$ec_lang['lpn_dxfnet_note_block_unknown']='ဤဘလောက်များသည် ၎င်းတို့၏ အလွှာအတွက် ဤစာမျက်နှာက ရေးသည့် ဘလောက် မဟုတ်သဖြင့် မတင်သွင်းခဲ့ပါ။';
$ec_lang['lpn_dxfnet_note_bad_id']='ဤအစိတ်အပိုင်းများ၏ ID သည် လွတ်နေသည်၊ စာလုံး 31 လုံးထက် ရှည်သည်၊ သို့မဟုတ် နေရာလွတ်၊ ဆီမီကိုလံ သို့မဟုတ် ကိုးကားအမှတ်အသား ပါသဖြင့် မတင်သွင်းခဲ့ပါ။';
$ec_lang['lpn_dxfnet_note_dup_id']='ဤ ID များကို အမျိုးအစားတူ အစိတ်အပိုင်းတစ်ခုထက်ပို၍ ဖော်ပြထားသည်။ ပထမတစ်ခုကိုသာ တင်သွင်းခဲ့သည်။';
$ec_lang['lpn_dxfnet_note_no_position']='ဤဘလောက်များတွင် အသုံးပြုနိုင်သော အနေအထား မရှိသဖြင့် မတင်သွင်းခဲ့ပါ။';
$ec_lang['lpn_dxfnet_note_link_no_block']='ဤပိုလီလိုင်းများ၏ အလယ်တွင် မျဉ်း၏ ID နှင့် ဂုဏ်သတ္တိများကို ဖော်ပြရန် ဘလောက် မရှိသဖြင့် မတင်သွင်းခဲ့ပါ။';
$ec_lang['lpn_dxfnet_note_block_no_line']='ဤမျဉ်း ဘလောက်များ၏ အလယ်ကို ဖြတ်သော ပိုလီလိုင်း မရှိသဖြင့် မတင်သွင်းခဲ့ပါ။';
$ec_lang['lpn_dxfnet_note_line_no_block']='ဤဝန်ဆောင်မှု မျဉ်းများသည် ဖောက်သည် ဘလောက်မရှိသည့်နေရာတွင် ဆုံးသဖြင့် မတင်သွင်းခဲ့ပါ။';
$ec_lang['lpn_dxfnet_note_end_ambiguous']='ဤမျဉ်းများ၏ အစွန်းတစ်ဖက်တွင် အမှတ်နှစ်ခုသည် တူညီသော အမှတ်ပေါ်တွင် ရှိနေသဖြင့် မျဉ်းသည် မည်သည့်အမှတ်တွင် အဆုံးသတ်သည်ကို မဆုံးဖြတ်နိုင်သောကြောင့် မတင်သွင်းခဲ့ပါ။';
$ec_lang['lpn_dxfnet_note_end_no_node']='ဤမျဉ်းများ၏ အစွန်းတစ်ဖက်တွင် အမှတ် မရှိသဖြင့် မတင်သွင်းခဲ့ပါ။';
$ec_lang['lpn_dxfnet_note_end_loop']='ဤမျဉ်းများသည် အမှတ်တစ်ခုတည်းတွင် စတင်ပြီး အဆုံးသတ်သဖြင့် မတင်သွင်းခဲ့ပါ။';
$ec_lang['lpn_dxfnet_note_pump_no_curve']='ဤရေတင်စက်များတွင် ဖိမြင့်ဆင့် မျဉ်းကွေး မဖော်ပြထားသဖြင့် တစ်ခုစီကို မျဉ်းကွေးမပေးမချင်း တွက်ချက်ရန်သည် မူလရလဒ်များကို မပေးပါ။';
$ec_lang['lpn_dxfnet_note_crs_unknown']='ဖတ်ပါ ဖိုင်သည် ဤစာမျက်နှာ မသိသော သြဒီနိတ်စနစ်ကို ဖော်ပြထားသဖြင့် ပုံဆွဲကို မြေပုံပေါ်တွင် နေရာမရှိဘဲ ဇယားကွက်အဖြစ် ဖွင့်ခဲ့သည်။';
$ec_lang['lpn_dxfnet_note_method']='ဖိမြင့်ဆင့် ဆုံးရှုံးမှု ပုံသေနည်းသည် ဖိုင်တွင် မပါသဖြင့် Hazen-Williams ဟု ယူဆခဲ့သည်။ ကြမ်းတမ်းမှု တန်ဖိုးများကို Hazen-Williams C အဖြစ် ဖတ်ခဲ့သည်။';
$ec_lang['lpn_dxfnet_note_geo_export']='ဤပုံဆွဲကို လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ် စီမံကိန်းမှ ထုတ်ယူခဲ့သည်။ ၎င်းသည် မြေပုံပေါ်တွင် တူညီသောနေရာတွင် မီတာဖြင့် {crs} တွင် ဖွင့်သည်။';
$ec_lang['lpn_dxfnet_note_sections_read']='ပုံဆွဲထဲတွင် ထည့်သွင်းထားသော EPANET အပိုင်းများကို ဖတ်ခဲ့သည်: {sections}။';
$ec_lang['lpn_dxfnet_note_sections_unread']='ပုံဆွဲထဲတွင် ထည့်သွင်းထားသော EPANET အပိုင်းများကို EPANET ဖိုင်အဖြစ် မဖတ်နိုင်သဖြင့် မည်သည့်အရာမျှ မတင်သွင်းခဲ့ပါ။';
$ec_lang['lpn_dxfnet_count_nodes']='ဆက်စပ်နေရာများ၊ ရေကန်များနှင့် ရေတိုက်များ {n} ခု။';
$ec_lang['lpn_dxfnet_count_links']='ပိုက်လိုင်းများ၊ ရေတင်စက်များနှင့် ဗားလ်များ {n} ခု။';
$ec_lang['lpn_dxfnet_count_customers']='ဖောက်သည် {n} ဦး။';
$ec_lang['lpn_dxfnet_held_custom']='စိတ်ကြိုက်ဂုဏ်သတ္တိများ';
$ec_lang['lpn_dxfnet_held_text']='မြေပုံ စာသား အစိတ်အပိုင်းများနှင့် လက်ဖြင့်ထားသော အညွှန်း အနေအထားများ';
$ec_lang['lpn_dxfnet_note_unit_unknown']='ပုံဆွဲက ဤစာမျက်နှာ မသိသော ဤယူနစ်များကို ဖော်ပြထားသည်။ ၎င်းတို့အတွက် သုံးနေသော ယူနစ်များကို ထားရှိခဲ့သည်။';
$ec_lang['lpn_dxfnet_note_coord_unit']='ပုံဆွဲက ၎င်း၏ သြဒီနိတ်များကို {coord} ဖြင့်နှင့် အလျားများကို {length} ဖြင့် ဖော်ပြထားသည်။ သြဒီနိတ်များကို {length} အဖြစ် ဖတ်ခဲ့သည်။';
$ec_lang['lpn_dxfnet_note_customer_loose']='ဤဖောက်သည်များ၏ ဝန်ဆောင်မှု မျဉ်းများသည် ပိုက်လိုင်းပေါ် သို့မဟုတ် အမှတ်တွင် မစတင်ပါ။ ဖောက်သည်များကို ချိတ်ဆက်မှုမရှိဘဲ ထားခဲ့သည်။';
$ec_lang['lpn_dxfnet_note_not_held']='DXF ဖိုင်တွင် ဤအရာများ မပါသဖြင့် မည်သည့်အရာမျှ မတင်သွင်းခဲ့ပါ:';
$ec_lang['lpn_dxfnet_none']='{file} မှ ဘာမျှ မတင်သွင်းခဲ့ပါ။ ၎င်းတွင် {prefix} ဖြင့် စသော အလွှာများပေါ်၌ ဤစာမျက်နှာ ဖတ်နိုင်သော ဘလောက်များ မရှိပါ။';
$ec_lang['lpn_dxfnet_report_lead']='မဖတ်ခဲ့သည့်အရာနှင့် တင်သွင်းစဉ် ပြုလုပ်သော ပြောင်းလဲမှုတိုင်းကို သက်ဆိုင်ရာ အလွှာ၊ ဘလောက် သို့မဟုတ် ID နှင့်အတူ အောက်တွင် စာရင်းပြထားသည်:';
$ec_lang['lpn_shapes_every_scenario']='ရေးဆွဲပုံများသည် အခြေအနေတိုင်းတွင် ပေါ်သည်။';
$ec_lang['lpn_shapes_this_scenario']='ရေးဆွဲပုံများသည် {scenario} တွင်သာ ပေါ်သည်။';
$ec_lang['lpn_library_import_every_scenario']='အခြေအနေတိုင်းက ၎င်းတို့ကို သုံးနိုင်သည်။';
$ec_lang['lpn_menu_back']='နောက်သို့';
$ec_lang['lpn_diag_valve_conflict']='ဤထိန်းချုပ်ဗားလ်များကို EPANET ခွင့်မပြုသော နည်းလမ်းဖြင့် တစ်ခုနှင့်တစ်ခု ချိတ်ဆက်ထားသည် (ဥပမာ ဖိအားလျှော့ ဗားလ်နှစ်ခု အတန်းလိုက်)။ ၎င်းတို့ကြားတွင် ပိုက်တိုတစ်ခု ထည့်ပါ:';
$ec_lang['lpn_diag_gpv_curve_order']='ဤအထွေထွေသုံး ဗားလ်များ၏ ဖိမြင့်ဆင့် ဆုံးရှုံးမှု မျဉ်းကွေးများကို ဖတ်၍မရပါ: စီးနှုန်းတစ်ခုစီသည် ယခင်တစ်ခုထက် ကြီးရမည်ဖြစ်ပြီး အမှတ်တစ်ခုပါ မျဉ်းကွေးတွင် စီးနှုန်းသည် သုညထက် ကြီးရမည်:';
$ec_lang['lpn_gpv_one_point_note']='⚠ ဤအထွေထွေသုံး ဗားလ်များ၏ ဖိမြင့်ဆင့် ဆုံးရှုံးမှု မျဉ်းကွေးတွင် အမှတ်တစ်ခုသာ ရှိသဖြင့် ၎င်းတို့၏ ဖိမြင့်ဆင့် ဆုံးရှုံးမှုကို ထိုအမှတ်မှတစ်ဆင့် စီးနှုန်းနှင့် အချိုးကျသည်ဟု ယူခဲ့သည်: {ids}';
$ec_lang['lpn_gis_title']='GIS ဆာဗာမှ နောက်ခံအလွှာများ';
$ec_lang['lpn_gis_unlocatable']='နောက်ခံအလွှာများအတွက် ကမ္ဘာမြေပေါ်တွင် နေရာချထားထားသော စီမံကိန်း လိုအပ်သည်။';
$ec_lang['lpn_gis_kind']='ဆာဗာ အမျိုးအစား';
$ec_lang['lpn_gis_kind_xyz']='တိုင်း URL';
$ec_lang['lpn_gis_kind_wms']='WMS';
$ec_lang['lpn_gis_kind_arcgis']='ArcGIS REST (MapServer)';
$ec_lang['lpn_gis_url']='ဆာဗာ လိပ်စာ';
$ec_lang['lpn_gis_wms_layers']='WMS အလွှာ အမည်များ (ကော်မာခြား)';
$ec_lang['lpn_gis_add']='အလွှာ ထည့်ရန်';
$ec_lang['lpn_gis_menu']='အလွှာ ထည့်ရန်…';
$ec_lang['lpn_gis_draw']='ပြရန်';
$ec_lang['lpn_gis_opacity']='ဖောက်ထွင်းမမြင်နိုင်မှု';
$ec_lang['lpn_gis_note']='အလွှာတစ်ခု ထည့်ခြင်းသည် ဖန်သားပြင်ပေါ်ရှိ ဧရိယာနှင့် သင့် IP လိပ်စာကို သင်အမည်ပေးသော ဆာဗာသို့ ပို့သည်။ အလွှာတစ်ခုပါသော စီမံကိန်းကို ဖွင့်ခြင်းသည် ၎င်းတို့ကို ထပ်ပို့သည်။';
$ec_lang['lpn_gis_err_address']='ဆာဗာ လိပ်စာသည် https:// ဖြင့် စရမည်။';
$ec_lang['lpn_gis_err_template']='တိုင်း URL တွင် {z}၊ {x} နှင့် {y} ပါရမည်။';
$ec_lang['lpn_gis_err_layers']='WMS အလွှာအမည် အနည်းဆုံးတစ်ခု ထည့်ပါ။';
$ec_lang['lpn_gis_err_mapserver']='ArcGIS လိပ်စာသည် /MapServer ဖြင့် အဆုံးသတ်ရမည်။';
$ec_lang['lpn_gis_unreachable']='ဆက်သွယ်၍မရပါ';
$ec_lang['lpn_gis_failed']='{host} က မြေပုံပုံ မပြန်ပေးခဲ့ပါ။ ၎င်း၏ အလွှာကို မရေးဆွဲပါ။';
$ec_lang['lpn_screenshot_no_gis']='GIS ဆာဗာမှ နောက်ခံအလွှာကို ထည့်သွင်း၍မရခဲ့ပါ။';
$ec_lang['lpn_export_holds_scenario']='၎င်းတွင် အခြေအနေ {scenario} သာ ပါသည်။';
$ec_lang['lpn_export_holds_base']='၎င်းတွင် အခြေခံ အခြေအနေသာ ပါသည်။';
$ec_lang['lpn_geojson_results_other']='ဖန်သားပြင်ပေါ်ရှိ ရလဒ်များသည် အခြေအနေ {scenario} နှင့် သက်ဆိုင်သဖြင့် ရလဒ်များ မထည့်သွင်းပါ။';
$ec_lang['lpn_survey_added_scenario']='အမှတ်များကို {scenario} သို့ ထည့်ခဲ့သည်။ အခြေခံတွင် ၎င်းတို့သည် လှုပ်ရှားမှုမရှိပါ။';
$ec_lang['lpn_pane_pasted_scenario']='ဤတန်ဖိုးများသည် အခြေအနေ {scenario} ရှိ ကိုယ်ပိုင်တန်ဖိုးများ ဖြစ်သည်။';
$ec_lang['lpn_pane_pasted_overrides']='ကိုယ်ပိုင်တန်ဖိုးသစ်များ ({n})။';
$ec_lang['lpn_run_of_scenario']='အခြေအနေ {scenario} ၏ ရလဒ်များ။';
$ec_lang['lpn_calib_scenario']='အခြေအနေ {scenario} ၏ ရလဒ်များနှင့် နှိုင်းယှဉ်ထားသည်။';
$ec_lang['lpn_export_leaves_alternatives']='ဤစီမံကိန်းတွင် သိမ်းထားသော အစားထိုးရွေးချယ်မှုများသည် ဖိုင်တွင် မပါပါ။';
$ec_lang['lpn_export_confirm_title']='{format} ကို ထုတ်ယူရန်';
$ec_lang['lpn_noscn_lead']='ဤစီမံကိန်းတွင် အခြေအနေ {n} ခု ရှိသော်လည်း {format} တွင် အခြေအနေများ သို့မဟုတ် အစားထိုးရွေးချယ်မှုများ မရှိပါ။';
$ec_lang['lpn_noscn_fmt_inp']='EPANET ဖိုင်';
$ec_lang['lpn_noscn_fmt_geojson']='GeoJSON ဖိုင်';
$ec_lang['lpn_noscn_fmt_dxf']='DXF ဖိုင်';
$ec_lang['lpn_export_goes_scenario']='အခြေအနေ "{scenario}" ကို သီးသန့်ဖိုင်အမည်ဖြင့် ထုတ်ယူနေသည်။';
$ec_lang['lpn_export_goes_base']='အခြေခံ အခြေအနေကို ထုတ်ယူနေသည်။';
$ec_lang['lpn_export_receipt_heading']='{project} ၏ {scenario} မှ {file} ကို ထုတ်ယူပြီး။';
$ec_lang['lpn_export_receipt_note']='ဤသည်မှာ သိမ်းဆည်းခြင်း မဟုတ်ဘဲ ထုတ်ယူခြင်း ဖြစ်သည်: ဤစီမံကိန်းသည် ဖိုင်နှင့် ချိတ်ဆက်မထားပါ။';
$ec_lang['lpn_dxf_exported_geo_tail']='၎င်း၏ သြဒီနိတ်များသည် လတ္တီတွဒ်နှင့် လောင်ဂျီတွဒ် မဟုတ်ဘဲ မီတာဖြင့် {crs} ဖြစ်သည်။';
$ec_lang['lpn_field_auto_length']='အလိုအလျောက် အလျား';
$ec_lang['lpn_field_auto_length_tip']='အလိုအလျောက် အလျား: အမှန်ခြစ်ထားလျှင် အလျားကို လျောစောင်းတစ်လျှောက် တိုင်းတာသည်။ ဆိုလိုသည်မှာ ရေးဆွဲထားသော မျဉ်းတစ်လျှောက် ဖြစ်ပြီး အစွန်းနှစ်ခု၏ အမြင့်ကြား မြင့်တက်ခြင်း သို့မဟုတ် ကျဆင်းခြင်းကိုပါ ထည့်သွင်းသည်။ အမှတ်ကို ရွှေ့သည့်အခါ သို့မဟုတ် အစွန်းအမြင့် ပြောင်းသည့်အခါ ရေးဆွဲမှုကို လိုက်သည်။ ကိုယ်ပိုင် အလျားကို ရိုက်ထည့်ရန် အမှန်ခြစ်ကို ဖြုတ်ပါ။';
$ec_lang['lpn_edit_pipetypes']='အမျိုးအစားများ တည်းဖြတ်ရန်…';
$ec_lang['lpn_edit_fittings']='ဖစ်တင်များ တည်းဖြတ်ရန်…';
$ec_lang['lpn_edit_curves']='မျဉ်းကွေးများ တည်းဖြတ်ရန်…';
$ec_lang['lpn_field_tank_level_short']='ကနဦး အနက်';
$ec_lang['lpn_field_tank_minlevel_short']='အနည်းဆုံး အနက်';
$ec_lang['lpn_field_tank_maxlevel_short']='အများဆုံး အနက်';
$ec_lang['lpn_field_active_short']='လှုပ်ရှားမှုရှိ';
$ec_lang['lpn_field_cv_short']='စစ်ဆေးဗားလ်';
$ec_lang['lpn_field_km_short_tip']='ဒေသဆိုင်ရာ ဆုံးရှုံးမှု ကိန်းသေ k: ပိုက်လိုင်းတစ်လျှောက် ဖစ်တင်များနှင့် အကွေ့များကြောင့် ဆုံးရှုံးသော ဖိမြင့်ဆင့်၊ အလျင် ဖိမြင့်ဆင့်၏ အဆအဖြစ်။';
$ec_lang['lpn_field_km_fittings_tip']='ဒေသဆိုင်ရာ ဆုံးရှုံးမှု ကိန်းသေ k: အထက်တွင် ရွေးထားသော ဖစ်တင် စာရင်း၏ ကိန်းသေများ၏ ပေါင်းလဒ်။ တန်ဖိုးတစ်ခု ရိုက်ထည့်ရန် "ဖစ်တင် စာရင်း မရွေးထားပါ" ကို ရွေးပါ။';
$ec_lang['lpn_field_valve_km_short_tip']='ဒေသဆိုင်ရာ ဆုံးရှုံးမှု ကိန်းသေ k: ဗားလ် အပြည့်ဖွင့်ထားသောအခါ ဗားလ်ကိုယ်ထည်ကြောင့် ဆုံးရှုံးမှု၊ ဗားလ် ဆက်တင်မှ ဆုံးရှုံးမှု အပြင် အလျင် ဖိမြင့်ဆင့်၏ အဆအဖြစ်။ မထည့်သွင်းရန် 0 ကို သုံးပါ။';
$ec_lang['lpn_reaction_bulk_pipe_tip']='ရေထဲရှိ (bulk) ဓာတ်ပြုမှု ကိန်းသေ: ဤပိုက်လိုင်းရှိ ရေကိုယ်ထည်အတွင်း ဓာတ်ပြုမှု နှုန်း (EPANET အကူအညီကို ကြည့်ပါ)။ အနှုတ်ကိန်းသည် ဓာတုပစ္စည်းကို ပျက်စီးစေပြီး အပေါင်းကိန်းသည် တိုးစေသည်။ လွတ်ထားလျှင် ဆက်တင်များ၊ တွက်ချက်မှု၊ အရည်အသွေးအောက်တွင် ကွန်ရက်တစ်ခုလုံးအတွက် သတ်မှတ်ထားသော ကိန်းသေကို သုံးသည်။';
$ec_lang['lpn_reaction_wall_pipe_tip']='နံရံ ဓာတ်ပြုမှု ကိန်းသေ: ဤပိုက်လိုင်း၏ နံရံတွင် ဓာတ်ပြုမှု နှုန်း (EPANET အကူအညီကို ကြည့်ပါ)။ အနှုတ်ကိန်းသည် ဓာတုပစ္စည်းကို ပျက်စီးစေသည်။ လွတ်ထားလျှင် ဆက်တင်များ၊ တွက်ချက်မှု၊ အရည်အသွေးအောက်တွင် ကွန်ရက်တစ်ခုလုံးအတွက် သတ်မှတ်ထားသော ကိန်းသေကို သုံးသည်။';
$ec_lang['lpn_reaction_tank_short_tip']='ဓာတ်ပြုမှု ကိန်းသေ: ဤရေတိုက်ထဲရှိ ရေ၏ ဓာတ်ပြုမှု နှုန်း၊ 1/day ဖြင့်။ အနှုတ်ကိန်းသည် ဓာတုပစ္စည်းကို ပျက်စီးစေပြီး အပေါင်းကိန်းသည် တိုးစေသည်။ လွတ်ထားလျှင် ဆက်တင်များ၊ တွက်ချက်မှု၊ အရည်အသွေးအောက်တွင် ကွန်ရက်တစ်ခုလုံးအတွက် သတ်မှတ်ထားသော ရေထဲရှိ (bulk) ဓာတ်ပြုမှု ကိန်းသေကို သုံးသည်။';
$ec_lang['lpn_field_tank_level_short_tip']='ကနဦး အနက်: လည်ပတ်မှု စတင်ချိန်တွင် ရေတိုက်ထဲရှိ ရေ၏ အနက်၊ ရေတိုက်အောက်ခြေမှ အထက်သို့ တိုင်းသည်။';
$ec_lang['lpn_field_tank_minlevel_short_tip']='အနည်းဆုံး အနက်: ရေတိုက်ထဲရှိ ရေ၏ ခွင့်ပြုသော အနိမ့်ဆုံး အနက်၊ ရေတိုက်အောက်ခြေမှ အထက်သို့ တိုင်းသည်။';
$ec_lang['lpn_field_tank_maxlevel_short_tip']='အများဆုံး အနက်: ရေတိုက်ထဲရှိ ရေ၏ ခွင့်ပြုသော အမြင့်ဆုံး အနက်၊ ရေတိုက်အောက်ခြေမှ အထက်သို့ တိုင်းသည်။';
$ec_lang['u_millifeet']='မီလီပေ';
$ec_lang['lpn_pane_paste_text_no_words']='အတန်း {row}: စာသားအသစ်တစ်ခုတွင် ၎င်း၏ စကားလုံးများ လိုအပ်သည်။';
$ec_lang['lpn_field_tank_minvol']='အနိမ့်ဆုံး ပမာဏ';
$ec_lang['lpn_field_tank_minvol_tip']='ကြမ်းပြင် ဆင်ခြေလျှောသော သို့မဟုတ် ကွေးသော ရေတိုက်အတွက် အနည်းဆုံး ရေနက်ရှိုင်းမှုတွင် ရေတိုက်ထဲရှိ ရေပမာဏ၊ ပမာဏ ယူနစ်ဖြင့် ဖြစ်သည်။ 0 က ရေတိုက်အချင်းနှင့် အနည်းဆုံး ရေနက်ရှိုင်းမှုကို သုံးပြီး ပမာဏ ကွေးမျဉ်းက ၎င်းထက် ဦးစားပေးသည်။';
$ec_lang['lpn_field_tank_overflow']='ပြည့်လျှံနိုင်သည်';
$ec_lang['lpn_field_tank_overflow_tip']='ပြည့်နေသော ရေတိုက်က မဆံ့နိုင်သည့် ရေကို လျှံထွက်စေပြီး ရေတိုက်ထဲသို့ ဝင်သော ပိုက်လိုင်းကို ဖွင့်ထားစေရန် ဟုတ်ကဲ့ ကို ရွေးပါ။ ပြည့်နေသော ရေတိုက်ထဲသို့ ဝင်သော ပိုက်လိုင်းကို ပိတ်စေရန် မဟုတ်ပါ ကို ရွေးပါ။ ကာလရှည် ပုံတူလည်ပတ်မှုသာ ဤဆက်တင်ကို သုံးသည်။';
$ec_lang['lpn_popup_boxtitle_of']='ဂုဏ်သတ္တိများ- {asset}';
$ec_lang['lpn_ovm_push_ask']='ဤကိုယ်ပိုင်တန်ဖိုးကို {target} သို့ အထက်သို့ ရွှေ့မလား။';
$ec_lang['lpn_ovm_push_others']=' ၎င်းကို အမွေရသော အခြေအနေ {n} ခု ပြောင်းလဲမည်။';
$ec_lang['lpn_ovm_push_ask_cur']='ဤကိုယ်ပိုင်တန်ဖိုးကို အထက်သို့ ရွှေ့မလား။ {target} ရှိ လက်ရှိတန်ဖိုး- {old}။';
$ec_lang['lpn_ovm_push_tip']='ဤကိုယ်ပိုင်တန်ဖိုးကို အထက်သို့ ရွှေ့ရန်';
$ec_lang['lpn_export_table_scn_keeps']='အားလုံး ကို ရွေးထားလျှင် ဖိုင်တွင် အခြေအနေတစ်ခုစီအတွက် စာရွက်တစ်ရွက်စီ ပါသည်။ မိဘ အခြေအနေများ၊ အစားထိုးရွေးချယ်မှုများနှင့် အမွေရခြင်းတို့သည် ဖိုင်ထဲတွင် မပါပါ။';
$ec_lang['lpn_contour_follows']='ပရောဂျက်၏ “{link}” ဆက်တင်များကို သုံးသည်။';
$ec_lang['lpn_contour_none_note']='ဆွဲရန် မရှိပါ- “အမှတ်များကို ဤအရာအလိုက် အရောင်ခြယ်ရန်” ကို “အရောင် မထားရန်” ဟု သတ်မှတ်ထားသည်။';
$ec_lang['lpn_file_export_item_wtg']='.wtg ဖိုင်…';
$ec_lang['lpn_file_export_wtg_tip']='ဤကွန်ရက်ကို .wtg ပရောဂျက်အဖြစ် ဒေါင်းလုဒ်လုပ်ပါ- .wtg ဖိုင်နှင့် ၎င်း၏ .wtg.sqlite ဒေတာဘေ့စ်ကို .zip တစ်ခုတည်းတွင် အတူထည့်ထားသည်။';
$ec_lang['lpn_wtg_export_lost_lead']='ဤထုတ်ယူမှုသည် အောက်ပါတို့ကို မရေးနိုင်သေးပါ-';
$ec_lang['lpn_wtg_export_lost_quality']='ရေအရည်အသွေး- ခွဲခြမ်းစိတ်ဖြာမှု၊ တုံ့ပြန်မှုများ၊ ရင်းမြစ်များနှင့် ရေတိုက်ရောနှောမှု။';
$ec_lang['lpn_wtg_export_lost_energy_price']='ပရောဂျက်က မသတ်မှတ်ထားသော စွမ်းအင်ဈေးနှုန်း ပုံစံ။';
$ec_lang['lpn_wtg_export_lost_rules']='မရေးထားသော စည်းမျဉ်းအခြေပြု ထိန်းချုပ်မှုများ (စည်းမျဉ်း {ids})။';
$ec_lang['lpn_wtg_export_lost_controls_pressure']='ဆက်စပ်နေရာ ဖိအား သို့မဟုတ် အခြားအခြေအနေတစ်ခုအပေါ် ထိန်းချုပ်မှုများ (မျဉ်း {ids})။ တစ်ခုစီကို EPANET လည်ပတ်မှုက မျဉ်းကို ဖွင့်ခဲ့သော သို့မဟုတ် ပိတ်ခဲ့သော ပုံသေနာရီအချိန်များအဖြစ် ရေးသည်။';
$ec_lang['lpn_wtg_export_lost_tank_mixing']='ရေတိုက်ရောနှောမှု မော်ဒယ် (ရေတိုက် {ids})။ ရေတိုက်များကို အပြည့်အဝ ရောနှောသည်ဟု ရေးသည်။';
$ec_lang['lpn_wtg_export_lost_positions']='မြေပုံပေါ်ရှိ အစစ်အမှန် တည်နေရာများ။ အစိတ်အပိုင်းများကို စကေးတစ်ခုတည်းဖြင့် ပေ ယူနစ်ဖြင့် ထားသဖြင့် ရေးဆွဲမှုသည် ပုံသဏ္ဍာန်ကို ထိန်းထားသော်လည်း တည်နေရာကို မထိန်းပါ။';
$ec_lang['lpn_wtg_export_lost_demand_multiplier']='လိုအင် မြှောက်ကိန်း {value}၊ ဆက်တင်တစ်ခုအဖြစ်။ လိုအင်တိုင်းကို ၎င်းဖြင့် မြှောက်ပြီးသားအဖြစ် ရေးသည်။';
$ec_lang['lpn_wtg_export_lost_demand_model']='လိုအင် မော်ဒယ် {value} (ဖိအားဖြင့်မောင်းသော ခွဲခြမ်းစိတ်ဖြာမှု)။ ၎င်းကို မရေးသဖြင့် လည်ပတ်မှုသည် လိုအင်များကို ဖော်ပြထားသည့်အတိုင်း သုံးသည်။';
$ec_lang['lpn_wtg_export_lost_texts']='မြေပုံပေါ်ရှိ စာသား။';
$ec_lang['lpn_wtg_export_lost_backdrop']='နောက်ခံပုံ။';
$ec_lang['lpn_wtg_export_t_layout']='ထုတ်ယူမှု ပုံစံခွက်သည် ဤထုတ်ယူမှုက ရေးသော ဖိုင်များ၏ ဖွဲ့စည်းပုံနှင့် မကိုက်ညီပါ။';
$ec_lang['lpn_wtg_export_t_gpv_curve']='ဗားလ် {id} တွင် ဤပရောဂျက်ထဲ ဖိမြင့်ဆင့်ဆုံးရှုံးမှု ကွေးမျဉ်း မရှိပါ။';
$ec_lang['lpn_wtg_export_t_vol_range']='ရေတိုက် {id} ၏ ပမာဏ ကွေးမျဉ်းသည် ရေတိုက်၏ ရေနက်ရှိုင်းမှု အပိုင်းအခြားကို မလွှမ်းခြုံပါ။';
$ec_lang['lpn_wtg_export_t_head_pattern']='ရေကန် {id} သည် ဤပရောဂျက်က မသတ်မှတ်ထားသော ဖိမြင့်ဆင့် ပုံစံကို ဖော်ပြထားသည်။';
$ec_lang['lpn_wtg_export_t_vol_missing']='ရေတိုက် {id} သည် ဤပရောဂျက်က မသတ်မှတ်ထားသော ပမာဏ ကွေးမျဉ်းကို ဖော်ပြထားသည်။';
$ec_lang['lpn_wtg_export_t_asset_kind']='အစိတ်အပိုင်း {id} သည် ဤထုတ်ယူမှုက မရေးသော အမျိုးအစား ဖြစ်သည်။';
$ec_lang['lpn_wtg_export_t_offline']='ပုံစံခွက်၊ ဒေတာဘေ့စ်အင်ဂျင်နှင့် EPANET အင်ဂျင်ကို တင်ရန် ထုတ်ယူမှုသည် ပထမအကြိမ်တွင် ဤဆိုက်သို့ ချိတ်ဆက်မှု လိုအပ်သည်။ ချိတ်ဆက်မှုကို စစ်ဆေးပြီး ထပ်ကြိုးစားပါ။';
$ec_lang['lpn_wtg_export_t_integrity']='ဖိုင်များကို ရေးပြီးနောက် ခိုင်မာမှုစစ်ဆေးမှု မအောင်မြင်သဖြင့် ဒေါင်းလုဒ်အတွက် မပေးခဲ့ပါ။';
$ec_lang['lpn_wtg_export_no_empty']='ဤပရောဂျက်တွင် အမှတ် မရှိသဖြင့် ထုတ်ယူစရာ မရှိပါ။';
$ec_lang['lpn_wtg_export_no_units']='ဤကွန်ရက်ကို မရေးနိုင်ပါ- ၎င်း၏ ရေစီးနှုန်းယူနစ်မှာ {unit} ဖြစ်ပြီး gpm ကိုသာ ရေးသည်။';
$ec_lang['lpn_wtg_export_no_headloss']='ဤကွန်ရက်ကို မရေးနိုင်ပါ- Hazen-Williams ဖိမြင့်ဆင့်ဆုံးရှုံးမှု ဖော်မြူလာကိုသာ ရေးပြီး ဤပရောဂျက်က {method} ကို သုံးသည်။';
$ec_lang['lpn_wtg_export_no_pump_curve']='ဤကွန်ရက်ကို မရေးနိုင်ပါ- ရေတင်စက် {ids} တွင် အမှတ်သုံးခု သို့မဟုတ် အမှတ်တစ်ခုပါ ဖိမြင့်ဆင့် ကွေးမျဉ်း မရှိပါ။ ပါဝါဖြင့်မောင်းသော ရေတင်စက် သို့မဟုတ် အခြား အမှတ်အရေအတွက်ပါ ဖိမြင့်ဆင့် ကွေးမျဉ်းကို မရေးပါ။';
$ec_lang['lpn_wtg_export_refused']='ဤပရောဂျက်ကို .wtg ပရောဂျက်အဖြစ် မရေးနိုင်ပါ- {detail}';
$ec_lang['lpn_wtg_export_working']='.wtg ပရောဂျက်ကို ရေးနေသည်…';
$ec_lang['lpn_wtg_export_failed']='.wtg ပရောဂျက်ကို မရေးခဲ့ပါ- {detail}';
$ec_lang['lpn_wtg_export_exported']='{zip} ကို ထုတ်ယူခဲ့ပြီး {wtg} နှင့် {sqlite} ပါသည်။';
$ec_lang['lpn_wtg_export_extract']='.zip ဖိုင်ကို ဖိုဒါတစ်ခုထဲသို့ ဖြေပြီး .wtg ဖိုင်ကို ဖွင့်ပါ။';
$ec_lang['lpn_wtg_export_left_out']='မရေးထားသည်- {items}';
$ec_lang['lpn_inp_drop_dup_pattern']='ဤပုံစံ ID များကို ဤဖိုင်တွင် နေရာတစ်ခုထက်ပို၍ သတ်မှတ်ထားသည်။ EPANET က နောက်ပိုင်း မြှောက်ကိန်းများကို ပထမတစ်ခုနောက်တွင် ဆက်ထည့်သဖြင့် တစ်ခုစီသည် ပုံစံတစ်ခု ဖြစ်ပြီး ဤစာမျက်နှာကလည်း ထိုနည်းတူ ဖတ်သည်။ ထည့်သွင်းချက်တစ်ခုစီက ၎င်း၏ မြှောက်ကိန်းများ စတင်သည့် လိုင်းများကို ပေးသည်။';
$ec_lang['lpn_inp_drop_dup_curve']='ဤကွေးမျဉ်း ID များကို ဤဖိုင်တွင် နေရာတစ်ခုထက်ပို၍ သတ်မှတ်ထားသည်။ EPANET က နောက်ပိုင်း အမှတ်များကို ပထမတစ်ခုနောက်တွင် ဆက်ထည့်သဖြင့် တစ်ခုစီသည် ကွေးမျဉ်းတစ်ခု ဖြစ်ပြီး ဤစာမျက်နှာကလည်း ထိုနည်းတူ ဖတ်သည်။ ထည့်သွင်းချက်တစ်ခုစီက ၎င်း၏ အမှတ်များ စတင်သည့် လိုင်းများကို ပေးသည်။';
$ec_lang['lpn_inp_dup_pattern_entry']='ပုံစံ {id} (လိုင်း {lines})';
$ec_lang['lpn_inp_dup_curve_entry']='ကွေးမျဉ်း {id} (လိုင်း {lines})';
$ec_lang['lpn_inp_dup_and']=' နှင့် ';
$ec_lang['lpn_inp_dup_comma']='၊ ';
$ec_lang['lpn_inp_drop_control_comments']='ထိန်းချုပ်မှုလိုင်းများ၏ အဆုံးရှိ ဤမှတ်ချက်များကို မတင်သွင်းခဲ့ပါ၊ အကြောင်းမှာ ထိုထိန်းချုပ်မှုများကို မတင်သွင်းခဲ့သောကြောင့် ဖြစ်သည်။ တင်သွင်းနိုင်သော ထိန်းချုပ်မှုတိုင်းကို တင်သွင်းခဲ့သည်။';
$ec_lang['lpn_inp_drop_quality_options']='ဤဖိုင်သည် EPANET ရေအရည်အသွေး ရွေးချယ်စရာများကို ဖော်ပြသည်- ရေအရည်အသွေး ခွဲခြမ်းစိတ်ဖြာမှု အမျိုးအစားကို ဖော်ပြသော Quality ရွေးချယ်စရာနှင့် ဓာတုပစ္စည်းနှင့် တွဲသော ဆက်တင်နှစ်ခုဖြစ်သည့် Diffusivity နှင့် Quality tolerance။ သုံးခုလုံးကို ဆက်ထားပြီး သုံးသည်။ ရေအသက်၊ ရင်းမြစ် ခြေရာခံမှုနှင့် ဓာတုပစ္စည်း ခွဲခြမ်းစိတ်ဖြာမှုကို ဤနေရာတွင် တစ်ခုစီ တွက်ချက်ပြီး ဓာတုပစ္စည်း ခွဲခြမ်းစိတ်ဖြာမှုကို တွက်ချက်သောအခါ ဓာတုပစ္စည်းဆိုင်ရာ ဆက်တင်နှစ်ခုကို သုံးသည်။ EPANET ဖိုင်တစ်ခု သိမ်းလျှင် ၎င်းတို့အားလုံးကို ပြန်ရေးသည်။';
$ec_lang['lpn_inpalt_lead']='ဤဖိုင်သည် အောက်ပါ အမျိုးအစားများရှိ တန်ဖိုးများကို ပြောင်းလဲသည်။ အမျိုးအစားတစ်ခုစီအတွက် ၎င်း၏ တန်ဖိုးများကို လက်ခံမည့် အစားထိုးရွေးချယ်မှုကို ရွေးပါ။';
$ec_lang['lpn_inpalt_base_note']='အခြေအနေတိုင်းသည် အခြေခံ အစားထိုးရွေးချယ်မှုကို အမွေရသဖြင့် ၎င်းကို ရွေးလျှင် အခြေအနေတိုင်းရှိ တန်ဖိုးများ ပြောင်းလဲသည်။';
$ec_lang['lpn_inpalt_heading']='{category} အတွက် အစားထိုးရွေးချယ်မှု';
$ec_lang['lpn_inpalt_own']='{scenario} ၏ ကိုယ်ပိုင် အစားထိုးရွေးချယ်မှု';
$ec_lang['lpn_inpalt_shared']='{alternative}၊ {scenarios} ကလည်း သုံးသည်';
$ec_lang['lpn_inpalt_more']='နှင့် အခြားများ ({n})';
$ec_lang['lpn_inpalt_new']='{parent} ၏ ကလေး ဖြစ်သော အစားထိုးရွေးချယ်မှု အသစ်';
$ec_lang['lpn_inpalt_name']='အစားထိုးရွေးချယ်မှုအသစ်၏ အမည်';
$ec_lang['lpn_inpalt_base']='အခြေခံ အစားထိုးရွေးချယ်မှု';
$ec_lang['lpn_inpalt_receipt']='တန်ဖိုးများ လက်ခံခဲ့သော အစားထိုးရွေးချယ်မှုများ- {list}';
$ec_lang['lpn_inpalt_cancelled']='မည်သည့်အရာမျှ မပြောင်းလဲခဲ့ပါ။';
$ec_lang['lpn_settings_row_contour_show']='တန်ဖိုးတူမျဉ်း ပုံ ပြရန်';
$ec_lang['lpn_settings_viscosity']='ပျစ်ဆိမ့်မှု';
$ec_lang['lpn_settings_viscosity_tip']='EPANET သည် 0.001 ထက်ကြီးသော တန်ဖိုးကို 20 ဒီဂရီ စင်တီဂရိတ်ရှိ ရေ၏ ပျစ်ဆိမ့်မှုနှင့် အချိုးအဖြစ်လည်းကောင်း၊ 0.001 သို့မဟုတ် ထို့ထက်နည်းသော တန်ဖိုးကို kinematic ပျစ်ဆိမ့်မှုကိုယ်တိုင်အဖြစ်လည်းကောင်း ဖတ်သည်၊ US ရေစီးနှုန်းယူနစ်များအတွက် ft²/s ဖြင့်၊ SI ရေစီးနှုန်းယူနစ်များအတွက် m²/s ဖြင့် ဖြစ်သည်။ ၎င်းသည် Darcy-Weisbach နည်းလမ်းအောက်တွင်သာ အဖြေကို ပြောင်းလဲသည်။';
$ec_lang['lpn_settings_color_node_field_tip']='ဤဂုဏ်သတ္တိမှ အမှတ်အရောင်များကို သတ်မှတ်သည်။ တန်ဖိုးတူမျဉ်း ပုံသည် တူညီသော ဂုဏ်သတ္တိကို သုံးသည်။';
$ec_lang['lpn_settings_color_ramp_node_tip']='အမှတ်များ၊ တန်ဖိုးတူမျဉ်း ပုံနှင့် ၎င်း၏ အရောင်သော့တို့၏ အရောင်များကို သတ်မှတ်သည်။';
$ec_lang['lpn_time_epanet_fallback']='EPANET ဖြေရှင်းစက်ကို မတင်နိုင်သဖြင့် တွင်ပါ ဖြေရှင်းစက်က ဤကွန်ရက်ကို လည်ပတ်ခဲ့သည်။';
$ec_lang['lpn_time_epanet_fallback_why']='EPANET ဖြေရှင်းစက်ကို မသုံးနိုင်သောကြောင့် တွင်ပါ ဖြေရှင်းစက်က ဤကွန်ရက်ကို လည်ပတ်ခဲ့သည်။ {reason}';
$ec_lang['lpn_settings_solver']='ဖြေရှင်းစက်';
$ec_lang['lpn_quality_diffusivity']='ပျံ့နှံ့နိုင်စွမ်း';
$ec_lang['lpn_quality_diffusivity_tip']='EPANET သည် 0.0001 ထက်ကြီးသော တန်ဖိုးကို ရေထဲရှိ ကလိုရင်း၏ ပျံ့နှံ့နိုင်စွမ်းနှင့် အချိုးအဖြစ်လည်းကောင်း၊ 0.0001 သို့မဟုတ် ထို့ထက်နည်းသော တန်ဖိုးကို ပျံ့နှံ့နိုင်စွမ်းကိုယ်တိုင်အဖြစ်လည်းကောင်း ဖတ်သည်၊ US ရေစီးနှုန်းယူနစ်များအတွက် ft²/s ဖြင့်၊ SI ရေစီးနှုန်းယူနစ်များအတွက် m²/s ဖြင့် ဖြစ်သည်။ အလွတ်ထားလျှင် EPANET မူလတန်ဖိုး 1.0 ကို သုံးသည်။';
$ec_lang['lpn_library_import_comments']='တင်သွင်းထားသော ပစ္စည်းများနှင့်အတူ ကူးယူခဲ့သော မှတ်ချက်တန်းများ- {n}';
$ec_lang['lpn_library_import_comments_left']='အောက်ရှိ ပစ္စည်းကို ကျော်ခဲ့သောကြောင့်၊ သို့မဟုတ် ၎င်းတို့နောက် မည်သည့်အရာမျှ မလိုက်သောကြောင့် ချန်ထားခဲ့သော မှတ်ချက်တန်းများ- {n}';
$ec_lang['lpn_inp_export_flat_label_semicolon']='ဤပရောဂျက်ရှိ စာသား ({n} ခု) တွင် ဆီမီကိုလံ ပါပြီး EPANET က စာသားတစ်ခုကို ၎င်း၏ ပထမဆုံး ဆီမီကိုလံတွင် ဖြတ်တောက်သည်။ တစ်ခုစီကို ဖိုင်တွင် အပြည့်အစုံ ရေးထားပြီး EPANET က ဆီမီကိုလံ၏ ရှေ့ပိုင်းကိုသာ ဖတ်မည်ဖြစ်သည်။';
$ec_lang['lpn_library_comment_add']='မှတ်ချက် ထည့်ရန်';
$ec_lang['lpn_library_comment']='မှတ်ချက်';
$ec_lang['lpn_library_move_top']='အပေါ်ဆုံးသို့ ရွှေ့ရန်';
$ec_lang['lpn_library_move_bottom']='အောက်ဆုံးသို့ ရွှေ့ရန်';
$ec_lang['lpn_library_move_group']='ရွေးထားသော ပစ္စည်းကို ရွှေ့ရန်';
$ec_lang['lpn_library_move_tip']='ရွေးထားသော ပစ္စည်းကို ရွှေ့သည်။ ပစ္စည်းတစ်ခုကို ရွေးရန် နှိပ်ပါ။ အစီအစဉ်ကို ပရောဂျက်နှင့်အတူ သိမ်းသည်။';
$ec_lang['lpn_library_move_tip_controls']='ထိန်းချုပ်မှုနှစ်ခုက တူညီသော မျဉ်းကို တူညီသောအချိန်တွင် ပြောင်းလဲလျှင် စာရင်း၏ အောက်ပိုင်းနှင့် ပိုနီးသော ထိန်းချုပ်မှုကို အသုံးပြုသည်။';
$ec_lang['lpn_library_move_tip_rules']='စည်းမျဉ်းနှစ်ခုက တူညီသော မျဉ်းတွင် ဆန့်ကျင်သော လုပ်ဆောင်ချက်များကို တောင်းဆိုလျှင် PRIORITY နံပါတ် ပိုကြီးသော စည်းမျဉ်းကို အသုံးပြုပြီး PRIORITY တူလျှင် စာရင်း၏ အပေါ်ပိုင်းနှင့် ပိုနီးသော စည်းမျဉ်းကို အသုံးပြုသည်။';
$ec_lang['lpn_library_move_tip_none']='အစီအစဉ်သည် လည်ပတ်မှုကို မပြောင်းလဲစေပါ။';
$ec_lang['lpn_guide_lib_order_none']='ပုံစံများ၊ ကွေးမျဉ်းများ၊ ပိုက်အမျိုးအစားများနှင့် ချိတ်ဆက်ပစ္စည်းများ စာရင်းများ၏ အစီအစဉ်သည် လည်ပတ်မှုကို ဘယ်တော့မှ မပြောင်းလဲစေပါ။';
$ec_lang['lpn_engine_native_used']='တွင်ပါ ဖြေရှင်းစက်ဖြင့် ဖြေရှင်းခဲ့သည်။';
$ec_lang['lpn_engine_epanet_used']='EPANET ဖြေရှင်းစက်ဖြင့် ဖြေရှင်းခဲ့သည်။';
$ec_lang['lpn_diag_rules_refused']='EPANET သည် ဤစည်းမျဉ်းများကို လက်မခံပါ။ တစ်ခုစီရှိ ပုဒ်ခွဲတစ်ခုသည် ၎င်းရည်ညွှန်းသော အစိတ်အပိုင်းအတွက် မမှန်ကန်ပါ၊ သို့မဟုတ် ဖတ်၍မရသော တန်ဖိုးကို ပေးထားသည်။ ၎င်းတို့ကို ပြင်ပါ သို့မဟုတ် ဖျက်ပါ-';
$ec_lang['lpn_diag_control_refused']='EPANET သည် ဤမျဉ်းများပေါ်ရှိ ထိန်းချုပ်မှုများကို လက်မခံပါ၊ အကြောင်းမှာ ထိန်းချုပ်မှုသည် စစ်ဗားလ်ပေါ်တွင် မလုပ်ဆောင်နိုင်၊ ကိန်းဂဏန်းသတ်မှတ်ချက်သည် အထွေထွေသုံး ဗားလ်ကို မထိန်းချုပ်နိုင်၊ ပိုက်လိုင်း သို့မဟုတ် ရေတင်စက်၏ သတ်မှတ်ချက်သည် အနှုတ် မဖြစ်နိုင်သောကြောင့် ဖြစ်သည်။ ထိုမျဉ်းများပေါ်ရှိ ထိန်းချုပ်မှုများကို ပြင်ပါ သို့မဟုတ် ဖျက်ပါ-';
$ec_lang['lpn_diag_rule_step_refused']='စည်းမျဉ်းများသည် ဟိုက်ဒရောလစ် အချိန်အဆင့် အနည်းဆုံး 10 စက္ကန့် လိုအပ်သည်။ EPANET သည် စည်းမျဉ်းများကို ဟိုက်ဒရောလစ် အချိန်အဆင့်၏ ဆယ်ပုံတစ်ပုံတွင် ကိန်းပြည့်စက္ကန့်ဖြင့် အကဲဖြတ်ပြီး 0 ရလဒ်ဖြင့် မလည်ပတ်နိုင်ပါ။ ဟိုက်ဒရောလစ် အချိန်အဆင့်ကို တိုးပါ သို့မဟုတ် စည်းမျဉ်းများကို ဖျက်ပါ။';
$ec_lang['lpn_diag_speed_pattern_refused']='ဤရေတင်စက်များသည် မရှိသော သို့မဟုတ် အနှုတ်တန်ဖိုး ပါသော မြန်နှုန်းပုံစံကို သုံးသည်။ မြန်နှုန်းပုံစံသည် ရှိရမည်ဖြစ်ပြီး 0 သို့မဟုတ် ထို့ထက်ကြီးသော တန်ဖိုးများ ပါရမည်-';
$ec_lang['lpn_diag_tank_curve_refused']='ဤရေတိုက်များ၏ ပမာဏ ကွေးမျဉ်းများကို မသုံးနိုင်ပါ။ ကွေးမျဉ်းတစ်ခုတွင် အမှတ် အနည်းဆုံး နှစ်ခု လိုအပ်ပြီး အဆင့်တစ်ခုစီသည် ယခင်တစ်ခုထက် ကြီးရမည်၊ ရေတိုက်၏ အနိမ့်ဆုံး အဆင့်မှ အမြင့်ဆုံး အဆင့်အထိ ရောက်သော အပိုင်းအခြား ရှိရမည်-';
$ec_lang['lpn_diag_tank_levels_refused']='ဤရေတိုက်များ၏ စတင်ရေနက်ရှိုင်းမှုသည် အနိမ့်ဆုံး ရေနက်ရှိုင်းမှုနှင့် အမြင့်ဆုံး ရေနက်ရှိုင်းမှုကြားတွင် မရှိပါ-';
$ec_lang['lpn_diag_quality_refused']='EPANET သည် ဤရေအရည်အသွေး ထည့်သွင်းချက်ကို လက်မခံပါ- မရှိသော ရင်းမြစ်အမျိုးအစား၊ ရင်းမြစ်ပုံစံ သို့မဟုတ် ရောနှောမှုမော်ဒယ်၊ 0 စက္ကန့် ရေအရည်အသွေး အချိန်အဆင့် (ရေအရည်အသွေး အချိန်အဆင့် မဖော်ပြဘဲ ဟိုက်ဒရောလစ် အချိန်အဆင့်သည် 10 စက္ကန့်အောက်ဖြစ်ခြင်း)၊ သို့မဟုတ် ဖတ်၍မရသော EPANET-MSX ဖိုင်။ ၎င်းတို့ကို ပြင်ပါ-';
$ec_lang['lpn_diag_energy_refused']='EPANET သည် ဤစွမ်းအင် ထည့်သွင်းချက်ကို လက်မခံပါ- အနှုတ်ဈေးနှုန်း သို့မဟုတ် လိုအင်ကောက်ခံမှု၊ 0 သို့မဟုတ် ထို့ထက်နည်းသော ထိရောက်မှု၊ မရှိသော ဈေးနှုန်းပုံစံ၊ သို့မဟုတ် ရေစီးနှုန်းများ မမြင့်တက်သော ထိရောက်မှု ကွေးမျဉ်း။ ၎င်းတို့ကို ပြင်ပါ-';
$ec_lang['lpn_diag_builtin_stopped']='တွင်ပါ ဖြေရှင်းစက် ရပ်သွားသဖြင့် လည်ပတ်မှုတွင် ရလဒ် မရှိပါ။ ဤကွန်ရက်ကို EPANET ဖြေရှင်းစက်ဖြင့် လည်ပတ်ရန် ဆက်တင်များ၊ တွက်ချက်မှု၊ ဖြေရှင်းစက် ရှိ ဆက်တင်ကို ပြောင်းပါ။';
$ec_lang['lpn_diag_builtin_stopped_at']='တွင်ပါ ဖြေရှင်းစက်သည် {time} တွင် ရပ်သွားသဖြင့် လည်ပတ်မှုတွင် ရလဒ် မရှိပါ။ ဤကွန်ရက်ကို EPANET ဖြေရှင်းစက်ဖြင့် လည်ပတ်ရန် ဆက်တင်များရှိ တွက်ချက်မှု၊ ဖြေရှင်းစက် အောက်ရှိ ဆက်တင်ကို ပြောင်းပါ။';
$ec_lang['lpn_diag_builtin_error']='တွင်ပါ ဖြေရှင်းစက်တွင် အမှားတစ်ခု ဖြစ်ပွားခဲ့သည်- {message}';
$ec_lang['lpn_velocity_warn']='⚠ ပိုက်လိုင်း {id} ၏ ရေအလျင်နှုန်းသည် {time} တွင် {velocity} ဖြစ်ပြီး ကန့်သတ်ချက်ထက် မြင့်နေသည်။';
$ec_lang['lpn_velocity_warn_steady']='⚠ ပိုက်လိုင်း {id} ၏ ရေအလျင်နှုန်းသည် {velocity} ဖြစ်သည်။';
$ec_lang['lpn_velocity_warn_more']='⚠ {limit} ထက် မြင့်သော အခြားပိုက်လိုင်းများ- {n}။';
$ec_lang['lpn_settings_velocity_limit']='ရေအလျင်နှုန်း သတိပေးချက် ကန့်သတ်ချက်';
$ec_lang['lpn_settings_velocity_limit_tip']='လည်ပတ်မှုတစ်ခုက အမြင့်ဆုံး ရေအလျင်နှုန်းရှိသော ပိုက်လိုင်းကိုနှင့် ၎င်းကိုလည်း ကျော်လွန်သော အခြားပိုက်လိုင်း မည်မျှရှိသည်ကို အစီရင်ခံသည့် ရေအလျင်နှုန်း။ အလွတ်ထားလျှင် မူလတန်ဖိုးကို သုံးသည်။ သုညက သတိပေးချက်ကို ပိတ်သည်။';
$ec_lang['lpn_diag_pda_pressure_gap']='EPANET သည် ဤဖိအားဖြင့်မောင်းသော လိုအင် ကန့်သတ်ချက်များကို လက်မခံပါ- လိုအပ်သော ဖိအားသည် အနည်းဆုံး ဖိအားထက် အနည်းဆုံး {limit} ပိုကြီးရမည်။';
$ec_lang['u_gal']='gal';
$ec_lang['u_mgal']='MG';
$ec_lang['u_l']='L';
$ec_lang['u_megaliter']='ML';
$ec_lang['lpn_tool_add_virtual']='ဗာချွယ် ပိုက်လိုင်း';
$ec_lang['lpn_tool_add_pumpplus']='ရေတင်စက်+';
$ec_lang['lpn_tool_add_pumpplus_tip']='ရေတင်စက်တစ်ခု၊ ၎င်း၏ ရေအထက်ဘက် node နှင့် ရေအောက်ဘက် node တို့ကို အမှတ်တစ်ခုတည်းတွင် ထည့်ပါ။ မြေပုံပေါ်ရှိ အမှတ်တစ်ခုကို သတ်မှတ်ပါ၊ သို့မဟုတ် ပိုက်လိုင်းတစ်ခုကို သတ်မှတ်၍ ခွဲပြီး ရေတင်စက်ကို ခွဲထားသောနေရာတွင် ထားပါ။';
$ec_lang['lpn_mode_add_pumpplus']='မုဒ် - ရေတင်စက်+ ထည့်ရန်။ ရေအထက်ဘက်နှင့် ရေအောက်ဘက် node များပါသော ရေတင်စက်တစ်ခု ထည့်ရန် မြေပုံပေါ်တွင် အမှတ်တစ်ခု သတ်မှတ်ပါ၊ သို့မဟုတ် ပိုက်လိုင်းတစ်ခုကို သတ်မှတ်၍ ခွဲပြီး ရေတင်စက်ကို ခွဲထားသောနေရာတွင် ထားပါ။ ရပ်ရန် Escape နှိပ်ပါ သို့မဟုတ် ရွေးချယ်ရန် မုဒ်သို့ ပြောင်းပါ။';
$ec_lang['lpn_tool_add_valveplus']='ဗားလ်+';
$ec_lang['lpn_tool_add_valveplus_tip']='ဗားလ်တစ်ခု၊ ၎င်း၏ ရေအထက်ဘက် node နှင့် ရေအောက်ဘက် node တို့ကို အမှတ်တစ်ခုတည်းတွင် ထည့်ပါ။ မြေပုံပေါ်ရှိ အမှတ်တစ်ခုကို သတ်မှတ်ပါ၊ သို့မဟုတ် ပိုက်လိုင်းတစ်ခုကို သတ်မှတ်၍ ခွဲပြီး ဗားလ်ကို ခွဲထားသောနေရာတွင် ထားပါ။';
$ec_lang['lpn_mode_add_valveplus']='မုဒ် - ဗားလ်+ ထည့်ရန်။ ရေအထက်ဘက်နှင့် ရေအောက်ဘက် node များပါသော ဗားလ်တစ်ခု ထည့်ရန် မြေပုံပေါ်တွင် အမှတ်တစ်ခု သတ်မှတ်ပါ၊ သို့မဟုတ် ပိုက်လိုင်းတစ်ခုကို သတ်မှတ်၍ ခွဲပြီး ဗားလ်ကို ခွဲထားသောနေရာတွင် ထားပါ။ ရပ်ရန် Escape နှိပ်ပါ သို့မဟုတ် ရွေးချယ်ရန် မုဒ်သို့ ပြောင်းပါ။';
$ec_lang['lpn_tool_add_well']='ရေတွင်း';
$ec_lang['lpn_tool_add_well_tip']='ရေတွင်းတစ်ခု ထည့်ပါ - ၎င်း၏ မြေအောက်ရေ ရေကန်၊ ရေအဆင့်ကျဆင်းမှု ဗားလ်၊ ရေတင်စက် node၊ ရေတင်စက်နှင့် ထုတ်လွှတ်ရာ node တို့ကို အမှတ်တစ်ခုတည်းတွင် ထည့်ပါ။ မြေပုံပေါ်ရှိ အမှတ်တစ်ခုကို သတ်မှတ်ပါ၊ သို့မဟုတ် ပိုက်လိုင်းတစ်ခုကို သတ်မှတ်၍ ခွဲပြီး ရေတွင်းကို ခွဲထားသောနေရာတွင် ထားပါ။ ရေတွင်း၏ ဖော်ပြချက်နှင့် တဂ်သည် ၎င်း၏ ထုတ်လွှတ်ရာ node ဖြစ်သော ရေတွင်း၏ ID ကို မျှဝေသည့် ဆက်စပ်နေရာ၏ ဖော်ပြချက်နှင့် တဂ် ဖြစ်သည်။';
$ec_lang['lpn_mode_add_well']='မုဒ် - ရေတွင်း ထည့်ရန်။ မြေအောက်ရေ ရေကန်၊ ရေအဆင့်ကျဆင်းမှု ဗားလ်၊ ရေတင်စက် node၊ ရေတင်စက်နှင့် ထုတ်လွှတ်ရာ node ပါသော ရေတွင်းတစ်ခု ထည့်ရန် မြေပုံပေါ်တွင် အမှတ်တစ်ခု သတ်မှတ်ပါ၊ သို့မဟုတ် ပိုက်လိုင်းတစ်ခုကို သတ်မှတ်၍ ခွဲပြီး ရေတွင်းကို ခွဲထားသောနေရာတွင် ထားပါ။ ရပ်ရန် Escape နှိပ်ပါ သို့မဟုတ် ရွေးချယ်ရန် မုဒ်သို့ ပြောင်းပါ။';
$ec_lang['lpn_tool_add_welltank']='ရေတွင်းနှင့် ရေတိုက်';
$ec_lang['lpn_tool_add_welltank_tip']='ရေတိုက်ပါသော ရေတွင်းတစ်ခု ထည့်ပါ - ရေတွင်း၊ ပိုက်တီနှင့် ရေတိုက်တို့ကို သင်သတ်မှတ်သော အမှတ်တစ်ခုစီတွင် ထည့်၍ ပိုက်လိုင်းများဖြင့် ချိတ်ဆက်သည်။ ရေတွင်း၏ ရေတင်စက်ကို ရေတိုက်ရေအဆင့်ဖြင့် ထိန်းချုပ်နိုင်သည်။ ရေတွင်းကို ဦးစွာ မြေပုံပေါ်တွင် သတ်မှတ်ပါ၊ သို့မဟုတ် ပိုက်လိုင်းတစ်ခုကို ခွဲ၍ သတ်မှတ်ပါ၊ ထို့နောက် ပိုက်တီ၊ ပြီးလျှင် ရေတိုက်ကို သတ်မှတ်ပါ။ ရေတွင်း၏ ဖော်ပြချက်နှင့် တဂ်သည် ၎င်း၏ ထုတ်လွှတ်ရာ node ဖြစ်သော ရေတွင်း၏ ID ကို မျှဝေသည့် ဆက်စပ်နေရာ၏ ဖော်ပြချက်နှင့် တဂ် ဖြစ်သည်။';
$ec_lang['lpn_mode_add_welltank']='မုဒ် - ရေတွင်းနှင့် ရေတိုက် ထည့်ရန်။ ရေတွင်းအတွက် မြေပုံပေါ်တွင် အမှတ်တစ်ခု သတ်မှတ်ပါ၊ သို့မဟုတ် ပိုက်လိုင်းတစ်ခုကို သတ်မှတ်၍ ခွဲပြီး ရေတွင်းကို ခွဲထားသောနေရာတွင် ထားပါ။ ထို့နောက် ပိုက်တီနှင့် ရေတိုက်ကို သတ်မှတ်ပါ။ ရပ်ရန် Escape နှိပ်ပါ သို့မဟုတ် ရွေးချယ်ရန် မုဒ်သို့ ပြောင်းပါ။';
$ec_lang['lpn_tool_add_welltankp']='ရေတွင်းနှင့် ဖိအားရေတိုက်';
$ec_lang['lpn_tool_add_welltankp_tip']='ဖိအားရေတိုက်ပါသော ရေတွင်းတစ်ခု ထည့်ပါ - ရေတွင်း၊ ပိုက်တီနှင့် ဘလက်ဒါ ရေတိုက်တို့ကို သင်သတ်မှတ်သော အမှတ်တစ်ခုစီတွင် ထည့်၍ ပိုက်လိုင်းများဖြင့် ချိတ်ဆက်သည်။ ရေတိုက်သည် ရေတွင်း၏ အမြင့်ရှိ မြေပေါ်တွင် တည်ရှိသည်။ ရေတင်စက် ဖွင့်ဖိအားနှင့် ပိတ်ဖိအား၊ ဗလာ ဖိအားနှင့် ရေတိုက် ပမာဏကို ထည့်ပါ။ ရေတွင်းသည် ရေတိုက်၏ ပမာဏ ကွေးမျဉ်းကို ဘွိုင်လ်နိယာမဖြင့် ရေးပြီး ရေတင်စက် ထိန်းချုပ်မှုများကို ဖိအားများမှ ရေးသည်။';
$ec_lang['lpn_mode_add_welltankp']='မုဒ် - ရေတွင်းနှင့် ဖိအားရေတိုက် ထည့်ရန်။ ရေတွင်းအတွက် မြေပုံပေါ်တွင် အမှတ်တစ်ခု သတ်မှတ်ပါ၊ သို့မဟုတ် ပိုက်လိုင်းတစ်ခုကို သတ်မှတ်၍ ခွဲပြီး ရေတွင်းကို ခွဲထားသောနေရာတွင် ထားပါ။ ထို့နောက် ပိုက်တီနှင့် ရေတိုက်ကို သတ်မှတ်ပါ။ ရပ်ရန် Escape နှိပ်ပါ သို့မဟုတ် ရွေးချယ်ရန် မုဒ်သို့ ပြောင်းပါ။';
$ec_lang['lpn_welltankp_tank_prompt']='ယခု ဖိအားရေတိုက်ကို သတ်မှတ်ပါ - မြေပုံပေါ်ရှိ အမှတ်တစ်ခု။ ရေတွင်းနှင့် ၎င်း၏ ပိုက်တီဖြင့် ရပ်ရန် Escape နှိပ်ပါ။';
$ec_lang['lpn_welltankp_tank_refused']='ဖိအားရေတိုက်ကို အသစ်ပြုလုပ်သည်။ ရှိပြီးသား ရေတိုက်မဟုတ်ဘဲ မြေပုံပေါ်ရှိ အမှတ်တစ်ခုကို သတ်မှတ်ပါ။';
$ec_lang['lpn_welltank_tee_prompt']='ယခု ပိုက်တီကို သတ်မှတ်ပါ - ဆက်စပ်နေရာတစ်ခု၊ ပိုက်လိုင်းပေါ်ရှိ အမှတ်တစ်ခု၊ သို့မဟုတ် ရေတွင်း၏ ကိုယ်ပိုင်အမှတ်။ ရေတွင်းတစ်ခုတည်းဖြင့် ရပ်ရန် Escape နှိပ်ပါ။';
$ec_lang['lpn_welltank_tank_prompt']='ယခု ရေတိုက်ကို သတ်မှတ်ပါ - ရေတိုက်တစ်ခု သို့မဟုတ် မြေပုံပေါ်ရှိ အမှတ်တစ်ခု။ ရေတွင်းနှင့် ၎င်း၏ ပိုက်တီဖြင့် ရပ်ရန် Escape နှိပ်ပါ။';
$ec_lang['lpn_welltank_tee_refused']='ပိုက်တီသည် အခြားအစုံတစ်ခု၏ အစိတ်အပိုင်း မဟုတ်သော ဆက်စပ်နေရာ ဖြစ်ရမည်။ ပိုက်တီကို ထပ်မံ သတ်မှတ်ပါ။';
$ec_lang['lpn_welltank_tank_refused']='ရေတိုက်သည် အခြားအစုံတစ်ခု၏ အစိတ်အပိုင်း မဟုတ်သော ရေတိုက် ဖြစ်ရမည်။ ရေတိုက်ကို ထပ်မံ သတ်မှတ်ပါ။';
$ec_lang['lpn_field_well_static']='ငြိမ်သက် ရေအဆင့် အမြင့်';
$ec_lang['lpn_field_well_static_tip']='ငြိမ်သက် ရေအဆင့်၏ အမြင့်၊ ရေတင်စက် ပိတ်ထားချိန် မြေအောက်ရေ မျက်နှာပြင်။ မြေအောက်ရေ ရေကန်နှင့် ရေတင်စက် node တို့သည် ဤအမြင့်တွင် တည်ရှိသည်။';
$ec_lang['lpn_well_identity_tip']='ရေတွင်း၏ ဖော်ပြချက်နှင့် တဂ်သည် ၎င်း၏ ထုတ်လွှတ်ရာ node ဖြစ်သော ရေတွင်း၏ ID ကို မျှဝေသည့် ဆက်စပ်နေရာ၏ ဖော်ပြချက်နှင့် တဂ် ဖြစ်သည်။';
$ec_lang['lpn_well_drawdown_valve']='ရေအဆင့်ကျဆင်းမှု ဗားလ်';
$ec_lang['lpn_well_drawdown_curve']='ရေအဆင့်ကျဆင်းမှု ကွေးမျဉ်း';
$ec_lang['lpn_well_drawdown_curve_tip']='စာရင်းများ ဘောက်စ်ရှိ ကွေးမျဉ်းတစ်ခုသည် စုပ်ယူနှုန်းတစ်ခုစီတွင် ငြိမ်သက် ရေအဆင့် အမြင့်အောက်သို့ ရေအဆင့်ကျဆင်းမှုကို ပေးသည်။ ၎င်းသည် ဖိမြင့်ဆင့်ဆုံးရှုံးမှု ကွေးမျဉ်းဖြစ်ပြီး 0, 0 အမှတ်ကို ပါဝင်သည်။';
$ec_lang['lpn_well_pump_curve_tip']='စာရင်းများ ဘောက်စ်ရှိ ကွေးမျဉ်းတစ်ခုသည် ရေစီးနှုန်းတစ်ခုစီတွင် ရေတင်စက်က ပေါင်းထည့်ပေးသော ဖိမြင့်ဆင့်ကို ပေးပြီး စုပ်ယူသည့်အဆင့် (ငြိမ်သက် ရေအဆင့် အမြင့်မှ ရေအဆင့်ကျဆင်းမှုကို နှုတ်ထားသော) မှ မြှင့်တင်သည်။ ရေတင်စက်အများအပြားသည် တူညီသော ကွေးမျဉ်းကို သုံးနိုင်ပြီး ထိုနေရာတွင် တည်းဖြတ်လျှင် ၎င်းတို့အားလုံး ပြောင်းလဲသည်။';
$ec_lang['lpn_assembly_explode_well_tip']='ဤအစုံကို ၎င်း၏ ရေကန်၊ ရေအဆင့်ကျဆင်းမှု ဗားလ်၊ ဗားလ်/ရေတင်စက် node၊ ရေတင်စက်နှင့် ထုတ်လွှတ်ရာ node တို့အဖြစ် ခွဲထုတ်ပါ။ ၎င်းတို့သည် ကွန်ရက်အတွင်းတွင် သာမန် အစိတ်အပိုင်းများအဖြစ် ဆက်ရှိနေသည်။';
$ec_lang['lpn_assembly_explode_welltank_tip']='ဤအစုံကို ၎င်း၏ ရေကန်၊ ရေအဆင့်ကျဆင်းမှု ဗားလ်၊ ဗားလ်/ရေတင်စက် node၊ ရေတင်စက်၊ ပိုက်တီ/ချိတ်ဆက် node၊ ဗာချွယ် ပိုက်လိုင်းနှင့် ရေတိုက်တို့အဖြစ် ခွဲထုတ်ပါ။ ၎င်းတို့သည် ကွန်ရက်အတွင်းတွင် သာမန် အစိတ်အပိုင်းများအဖြစ် ဆက်ရှိနေသည်။';
$ec_lang['lpn_tool_cycle_to']='{forms} သို့ ပြောင်းရန် ထပ်နှိပ်ပါ။';
$ec_lang['lpn_assembly_up_head']='ရေအထက်ဘက် ဖိမြင့်ဆင့်';
$ec_lang['lpn_assembly_down_head']='ရေအောက်ဘက် ဖိမြင့်ဆင့်';
$ec_lang['lpn_assembly_explode']='ခွဲထုတ်ရန်';
$ec_lang['lpn_assembly_explode_tip']='ဤအစုံကို ၎င်း၏ node နှစ်ခုနှင့် ရေတင်စက်အဖြစ် ခွဲထုတ်ပါ။ ၎င်းတို့သည် ကွန်ရက်အတွင်းတွင် သာမန် အစိတ်အပိုင်းများအဖြစ် ဆက်ရှိနေသည်။';
$ec_lang['lpn_assembly_explode_valve_tip']='ဤအစုံကို ၎င်း၏ node နှစ်ခုနှင့် ဗားလ်အဖြစ် ခွဲထုတ်ပါ။ ၎င်းတို့သည် ကွန်ရက်အတွင်းတွင် သာမန် အစိတ်အပိုင်းများအဖြစ် ဆက်ရှိနေသည်။';
$ec_lang['lpn_tool_add_virtual_tip']='ပိုက်လိုင်း အရှည်၊ ထုထည်၊ ရေအလျင်နှုန်း သို့မဟုတ် ဖိမြင့်ဆင့်ဆုံးရှုံးမှု မရှိသော ဗာချွယ် ပိုက်လိုင်းဖြင့် node နှစ်ခုကို ချိတ်ဆက်ပါ။ စတင် node ကို ရွေးချယ်ပြီး ထို့နောက် ဆုံး node ကို ရွေးချယ်ပါ။';
$ec_lang['lpn_mode_add_virtual']='မုဒ် - ဗာချွယ် ပိုက်လိုင်း ထည့်ရန်။ အရှည်၊ ထုထည်၊ ရေအလျင်နှုန်း သို့မဟုတ် ဖိမြင့်ဆင့်ဆုံးရှုံးမှု မရှိသော ပိုက်လိုင်းဖြင့် ချိတ်ဆက်ရန် စတင် node ကို ရွေးချယ်ပြီး ထို့နောက် ဆုံး node ကို ရွေးချယ်ပါ။ မျဉ်းကို ကွေးရန် ကြားရှိ ဖွင့်လပ်သောနေရာတွင် အမှတ်များ သတ်မှတ်ပါ၊ သို့မဟုတ် ပြန်စရန် Escape နှိပ်ပါ။ အစိတ်အပိုင်းများ၊ အညွှန်းများနှင့် စာသားများကို ပြောင်းရန် သို့မဟုတ် ရွှေ့ရန် ရွေးချယ်ရန် မုဒ်သို့ ပြောင်းပါ။';
$ec_lang['lpn_field_virtual_tip']='ဗာချွယ် ပိုက်လိုင်းတွင် အရှည်၊ ထုထည်၊ ခရီးအချိန်၊ ရေအလျင်နှုန်းနှင့် ဖိမြင့်ဆင့်ဆုံးရှုံးမှု သုညဖြစ်သည်။ အောက်ပါ အချင်း၊ ကြမ်းတမ်းမှု၊ ဒေသဆိုင်ရာ ဆုံးရှုံးမှုနှင့် အရှည်တို့ကို မသုံးပါ။ ရှင်းလင်းလိုက်လျှင် သာမန် ပိုက်လိုင်းပြန်ဖြစ်သည်။';
$ec_lang['lpn_field_virtual_length0']='ဗာချွယ် ပိုက်လိုင်း (အရှည် = 0)';
$ec_lang['lpn_pane_pasted_by_id']='အပ်ဒိတ်လုပ်ထားသော အတန်းများ ({updated})။ ကွန်ရက်သို့ ထည့်သွင်းထားသော အတန်းများ ({created})။';
$ec_lang['lpn_pane_pasted_by_id_skipped']='အပ်ဒိတ်လုပ်ထားသော အတန်းများ ({updated})။ ကွန်ရက်သို့ ထည့်သွင်းထားသော အတန်းများ ({created})။ မပြောင်းလဲသော ဆဲလ်များ ({skipped})။';
$ec_lang['lpn_pane_paste_mix']='ဤကူးထည့်မှုရှိ အတန်းများ ({n})။ ID သည် ဇယားတွင် ရှိပြီးသား အတန်းများ ({old}) - ကူးထည့်ခြင်းက ထိုအတန်းများရှိ တန်ဖိုးများကို အစားထိုးမည်။ ID အသစ်ပါသော အတန်းများ ({new}) - ကူးထည့်ခြင်းက ၎င်းတို့ကို ဇယား၏ အောက်ဆုံးတွင် ထည့်မည်။ နှစ်ခုစလုံး ပြုလုပ်ရန် ကူးထည့် ကို နှိပ်ပါ။ မည်သည့်အရာမျှ မပြောင်းလိုပါက ပယ်ဖျက်ရန် ကို နှိပ်ပါ။';
$ec_lang['lpn_pane_paste_cols_past']='ဇယား၏ အဆုံးထက် ကျော်လွန်သော ကော်လံများ ({n}) ကို မကူးထည့်ခဲ့ပါ။';
$ec_lang['lpn_pane_paste_rows_past']='ဇယား၏ အဆုံးထက် ကျော်လွန်သော အတန်းများ ({n}) ကို မကူးထည့်ခဲ့ပါ။';
$ec_lang['lpn_field_dem_follow']='DEM ကို လိုက်ရန်';
$ec_lang['lpn_field_dem_follow_tip']='အမှန်ခြစ်ထားလျှင် node ကို ထားသည့်အခါ သို့မဟုတ် ရွှေ့သည့်အခါနှင့် ပရောဂျက်ကို ဖွင့်တိုင်း မြေပြင် အမြင့်ကို Mapbox DEM မှ အပ်ဒိတ်လုပ်သည်။ အမြင့်တစ်ခု ရိုက်ထည့်လျှင် DEM ကို လိုက်ရန် ကို ရှင်းလင်းသည်။';
$ec_lang['lpn_field_tank_initvol']='ကနဦး ပမာဏ';
$ec_lang['lpn_popup_pressure_tank']='ဖိအားရေတိုက် {id}';
$ec_lang['lpn_guide_lib_cset_term']='ထိန်းချုပ်မှု အစုံများ';
$ec_lang['lpn_guide_lib_cset_def']='<p>ပရောဂျက်တစ်ခု၏ ထိန်းချုပ်မှုများနှင့် စည်းမျဉ်းများကို ထိန်းချုပ်မှု အစုံများတွင် သိမ်းထားသည်။ ပရောဂျက်တိုင်းသည် ပထမအစုံ ဟူသော အစုံတစ်ခုဖြင့် စတင်သည်။ <strong>ထိန်းချုပ်မှုများ</strong> နှင့် <strong>စည်းမျဉ်းများ</strong> ၏ အပေါ်ဆုံးတွင် <strong>ထိန်းချုပ်မှု အစုံ</strong> အတန်းက ပြသပြီး တည်းဖြတ်မည့် အစုံကို ရွေးသည်။ အစုံအလွတ်တစ်ခုအတွက် <strong>အစုံအသစ်</strong> ကို နှိပ်ပါ၊ သို့မဟုတ် ပြထားသော အစုံ၏ မိတ္တူအတွက် <strong>အစုံ ကူးယူရန်</strong> ကို နှိပ်ပါ၊ ထိုနည်းဖြင့် မတူညီသော လည်ပတ်မှု ပုံစံတစ်ခုကို ပြုလုပ်သည်။ <strong>အစုံ အမည်ပြောင်းရန်</strong> နှင့် <strong>အစုံ ဖျက်ရန်</strong> တို့သည် ပြထားသော အစုံအပေါ် လုပ်ဆောင်သည်။ ပထမအစုံကို အမည်ပြောင်းနိုင်သော်လည်း ဖျက်၍ မရပါ။</p><p><strong>ရေတွင်း</strong> က ရေးသားသော ရေတင်စက် ဖွင့်ပိတ် ထိန်းချုပ်မှုသည် ကွန်ရက်နှင့် သက်ဆိုင်သောကြောင့် အစုံတိုင်းတွင် သက်ရောက်ပြီး အစုံတိုင်း၌ ဖတ်ရန်သာ စာရင်းပြထားသည်။ လည်ပတ်မှုတစ်ခုက မည်သည့်အစုံကို သုံးသည်ကို <strong>ဆက်တင်များ</strong>၊ <strong>ဟိုက်ဒရောလစ်</strong> ရှိ <strong>ထိန်းချုပ်မှု အစုံ</strong> ဆက်တင်က ဆုံးဖြတ်သည်။ အခြေအနေတစ်ခုသည် မည်သည့်ဆက်တင်ကဲ့သို့ပင် ကိုယ်ပိုင်အစုံကို ဖော်ပြနိုင်ပြီး <strong>ကိုယ်ပိုင်တန်ဖိုး စီမံခန့်ခွဲမှု</strong> က ၎င်းကို စာရင်းပြသည်။ တစ်ခုမျှ မဖော်ပြသော အခြေအနေသည် ၎င်း ဆက်ခံသော အခြေအနေ၏ အစုံကို သုံးပြီး အခြေခံသည် အခြားတစ်ခု မဖော်ပြလျှင် ပထမအစုံကို သုံးသည်။ အစုံတစ်ခုကို ဖျက်လျှင် ၎င်းကို ဖော်ပြထားသော အခြေအနေတိုင်းမှ ရှင်းလင်းသည်။ .inp ဖိုင်တစ်ခုတွင် ထိန်းချုပ်မှု အစုံတစ်ခုသာ ပါသောကြောင့် ထုတ်ယူလျှင် ဖွင့်ထားသော အခြေအနေ သုံးသည့် အစုံကို ရေးပြီး .inp ဖိုင်ကို တင်သွင်းလျှင် ၎င်း၏ ထိန်းချုပ်မှုများကို ပထမအစုံတွင် ထည့်သည်။</p>';
$ec_lang['lpn_guide_prop_virtual_term']='ဗာချွယ် ပိုက်လိုင်းများ';
$ec_lang['lpn_guide_prop_virtual_def']='<p>ဗာချွယ် ပိုက်လိုင်းတွင် အရှည်၊ ထုထည်၊ ခရီးအချိန်၊ ရေအလျင်နှုန်းနှင့် ဖိမြင့်ဆင့်ဆုံးရှုံးမှု သုညဖြစ်သည်။ ပိုက်လိုင်း၏ <strong>ဗာချွယ် ပိုက်လိုင်း</strong> ကွက်ကို အမှန်ခြစ်ထားလျှင် သို့မဟုတ် ၎င်း၏ <strong>အလျား</strong> သည် 0 ဖြစ်လျှင် ပိုက်လိုင်းသည် ဗာချွယ် ဖြစ်သည်။ ထိုအခါ <strong>ဂုဏ်သတ္တိများ</strong> တွင် <strong>ဗာချွယ် ပိုက်လိုင်း (အရှည် = 0)</strong> ကို ပြသည်။ ပါဝင်ပြီးသား ဖြေရှင်းစက်က ၎င်းကို တိုက်ရိုက်ချိတ်ဆက်မှုအဖြစ် သတ်မှတ်ပြီး ၎င်း၏ ရေအလျင်နှုန်းကို 0 အဖြစ် အစီရင်ခံသည်။ EPANET သည် အလျား 0 ရှိသော ပိုက်လိုင်းကို လက်မခံသောကြောင့် EPANET နှင့် ထုတ်ယူသော .inp ဖိုင်တို့ကို 0.01 m အလျားရှိ အစားထိုးပိုက်လိုင်း ပေးသည်၊ ၎င်း၏ အချင်းသည် ပရောဂျက်ရှိ သာမန်ပိုက်လိုင်း အကြီးဆုံး၏ နှစ်ဆ (မရှိလျှင် 1000 mm) ဖြစ်ပြီး ဤနေရာတွင် ဗာချွယ် ပိုက်လိုင်းအဖြစ် ပြန်ဖွင့်ပေးသော ;VIRTUAL: မှတ်ချက်ပါသည်။ သာမန် EPANET က အစားထိုးပိုက်လိုင်းကို တိုတောင်းပြီး ကျယ်သော ပိုက်လိုင်းအဖြစ် ဖတ်သည်။</p>';
$ec_lang['lpn_units_convert_q']='ထည့်သွင်းချက်များကို {old} မှ {new} သို့ ပြောင်းလဲမလား။';
$ec_lang['lpn_units_keep']='ထားရှိရန်';
$ec_lang['lpn_units_convert_note']='ပြောင်းလဲရန် က ဂဏန်းတစ်ခုစီကို ယူနစ်အသစ်ဖြင့် ပြန်ရေးပြီး ပေးထားသော ဒဿမ အထိ ဝိုင်းသည်၊ ကွက်လပ်ဆိုသည်မှာ မဝိုင်းခြင်း။ ထားရှိရန် က ဂဏန်းတစ်ခုစီကို ရိုက်ထည့်ထားသည့်အတိုင်း ထားပြီး ယူနစ်အသစ်ဖြင့် ဖတ်သည်။ ပြန်ဖျက်ရန် က ပြောင်းလဲမှုကို ပြန်ထားပေးသည်။';
$ec_lang['lpn_units_convert_drawn']='ပိုက်လိုင်း အရှည်များ၊ ရေတိုက်အချင်းများနှင့် နံရံ ကိန်းသေတို့သည် ပုံကို အရှည်ယူနစ်ဖြင့် ဆွဲထားသောကြောင့် ရိုက်ထည့်ထားသည့်အတိုင်း ဆက်ရှိသည်။ ထားရှိရန် ခလုတ်က ထိုဂဏန်းများကို ယူနစ်အသစ်ဖြင့် ပြန်ဖတ်သည်။ ၎င်းတို့ကို ပုံနှင့်အတူ ပြောင်းလဲရန် ဖိုင်၊ ပြောင်းလဲရန်… ကို ရွေးပါ။';
$ec_lang['lpn_units_length_stayed']='အရှည်ယူနစ်သည် {unit} အတိုင်း ဆက်ရှိသည်။';
$ec_lang['lpn_field_pump_power']='ရေတင်စက် ပါဝါ';
$ec_lang['lpn_units_scn_settings']='အခြေအနေများတွင် ကိုယ်ပိုင်တန်ဖိုးပေးထားသော ဆက်တင်များ';
$ec_lang['lpn_units_zero_warn']='⚠ 0 သို့ ပြောင်းသွားမည့် တန်ဖိုးများ ({n}) ရှိသည်။';
$ec_lang['lpn_morph_exploded']='အမျိုးအစား ပြောင်းခြင်းက {ids} ကို ခွဲထုတ်ရန်ကဲ့သို့ သာမန် အစိတ်အပိုင်းများအဖြစ် ခွဲထုတ်ခဲ့သည်။ ပြန်ဖျက်ရန် က ပြန်ထားပေးသည်။';
$ec_lang['lpn_assembly_exploded']='{id} ကို သာမန် အစိတ်အပိုင်းများအဖြစ် ခွဲထုတ်ခဲ့သည်။ ပြန်ဖျက်ရန် က ပြန်ထားပေးသည်။';
$ec_lang['lpn_assembly_deleted']='{id} ကို {parts} နှင့်အတူ ဖျက်ခဲ့သည်။ ပြန်ဖျက်ရန် က ပြန်ထားပေးသည်။';
$ec_lang['lpn_edit_reverse']='လားရာ ပြောင်းပြန်လှန်ရန်';
$ec_lang['lpn_reverse_off_tip']='ပိုက်လိုင်း၊ ရေတင်စက် သို့မဟုတ် ဗားလ်တစ်ခုကို ဦးစွာ ရွေးချယ်ပါ။';
$ec_lang['lpn_reverse_none']='ပိုက်လိုင်း၊ ရေတင်စက် သို့မဟုတ် ဗားလ် အနည်းဆုံးတစ်ခုကို ဦးစွာ ရွေးချယ်ပါ။';
$ec_lang['lpn_reverse_done']='လားရာပြောင်းပြန်လှန်ထားသော မျဉ်းများ - {n}။';
$ec_lang['lpn_reverse_cv']='စစ်ဆေးဗားလ်များက ယခု ရေစီးနှုန်းကို ဆန့်ကျင်ဘက်သို့ ဖြတ်သန်းစေသည် - {n}။';
$ec_lang['lpn_reverse_skipped']='မပြောင်းပြန်လှန်ထားပါ - {n} (ရေတင်စက်+၊ ဗားလ်+ သို့မဟုတ် ရေတွင်း၏ အစိတ်အပိုင်း)။';
$ec_lang['lpn_pick_chooser_label']='ဤနေရာရှိ အစိတ်အပိုင်းများအနက် တစ်ခုကို ရွေးချယ်ပါ';
$ec_lang['lpn_paste_skip_pattern']='မကူးထည့်ခဲ့ပါ - {n} (ပုံစံသည် ဤပရောဂျက်တွင် မရှိပါ)။';
$ec_lang['lpn_pgraph_which']='မည်သည့် အပိုင်းခွဲကို ဂရပ်ဆွဲမလဲ။';
$ec_lang['lpn_wtg_export_lost_scenario']='အခြေအနေ {ids} ကို မရေးသားခဲ့ပါ - {value}';
$ec_lang['lpn_wtg_export_scn_root']='၎င်းသည် ကိုယ်ပိုင် အခြေခံတစ်ခု ဖြစ်ပြီး အခြေခံ၏ သားသမီးများကိုသာ ရေးသားသည်။';
$ec_lang['lpn_wtg_export_scn_nested']='အခြေခံ၏ သားသမီးများကိုသာ ရေးသားသည်။';
$ec_lang['lpn_wtg_export_scn_switching']='၎င်း၏ ရေတင်စက်များနှင့် ထိန်းချုပ်မှုများသည် အခြေခံနှင့် မတူသော အချိန်များတွင် ပြောင်းလဲပြီး ဖိုင်က အခြေခံ၏ ပြောင်းလဲမှု အချိန်ဇယားကိုသာ ဖော်ပြသည်။';
$ec_lang['lpn_wtg_export_scn_what_assets']='ထည့်သော သို့မဟုတ် ဖယ်ရှားသော အစိတ်အပိုင်းများ';
$ec_lang['lpn_wtg_export_scn_what_demand_rows']='လိုအင်အရေအတွက် သို့မဟုတ် လိုအင် ပုံစံ';
$ec_lang['lpn_wtg_export_scn_what_pv_elev']='ရေတင်စက် သို့မဟုတ် ဗားလ်ရှိ အမြင့်';
$ec_lang['lpn_wtg_export_scn_what_file']='ပရောဂျက် ဆက်တင်များ';
$ec_lang['lpn_wtg_export_scn_what_other']='အခြား ဂုဏ်သတ္တိများ';
$ec_lang['lpn_wtg_export_scn_unreadable']='၎င်း၏ ကွန်ရက်ကို ဖတ်၍ မရခဲ့ပါ။';
$ec_lang['lpn_wtg_export_scn_name']='၎င်း၏ အမည်ကို ဖိုင်ထဲရှိ အခြေအနေ သို့မဟုတ် အစားထိုးရွေးချယ်မှုတစ်ခုက သုံးပြီးဖြစ်သည်။';
$ec_lang['lpn_wtg_export_scn_layout']='နမူနာဖိုင်တွင် ကူးယူရန် အတန်းမရှိသောကြောင့် ၎င်းကို ရေးရန် နေရာမရှိပါ။';
$ec_lang['lpn_wtg_export_scn_unsupported']='၎င်းသည် ဤထုတ်ယူမှုက မရေးသားသော ဂုဏ်သတ္တိများတွင် အခြေခံနှင့် ကွဲပြားသည် - {value}။';
$ec_lang['lpn_wtg_export_scn_rule']='အခြေအနေတစ်ခုကို ပိုက်လိုင်းအချင်း၊ ပိုက်လိုင်းကြမ်းတမ်းမှု၊ ဆက်စပ်နေရာ အမြင့် သို့မဟုတ် ဆက်စပ်နေရာ လိုအင်တွင် အခြေခံနှင့် ကွဲပြားသည့်နေရာတွင်သာ ရေးသားသည်။';
$ec_lang['lpn_wtg_export_scn_autolength']='၎င်းသည် ဆက်စပ်နေရာ အမြင့်ကို ပြောင်းလဲပြီး ပုံအတိုင်း လိုက်သော ပိုက်လိုင်းများ၏ အရှည် ({value}) လည်း ၎င်းနှင့်အတူ ပြောင်းသည်။ ဤအခြေအနေကို ရေးရန် ထိုအရှည်များကို ရိုက်ထည့်ပါ။';
$ec_lang['lpn_wtg_export_scn_what_auto_length']='ပုံအတိုင်း လိုက်သော ပိုက်လိုင်းများ၏ အရှည်';
$ec_lang['lpn_wtg_export_holds_children']='၎င်းတွင် အခြေခံ အခြေအနေပါဝင်ပြီး အခြေခံ၏ သားသမီးများအဖြစ် အခြေအနေများ ({n}) ပါဝင်သည် - {scenarios}။';
$ec_lang['lpn_inp_drop_assembly']='ဖိုင်က ဤရေတင်စက်များကို မရှိသော node များနှင့် အုပ်စုဖွဲ့ထားသောကြောင့် အုပ်စုကို ပြန်မထားနိုင်ခဲ့ပါ။ ကျန် node များနှင့် ရေတင်စက်များကို သာမန် အစိတ်အပိုင်းများအဖြစ် တင်သွင်းခဲ့သည်။';
$ec_lang['lpn_inp_drop_assembly_id']='ဤအုပ်စုများသည် အခြားအုပ်စုတစ်ခုနှင့် ID တူနေသောကြောင့် ပြန်မထားနိုင်ခဲ့ပါ။ ၎င်းတို့၏ node များနှင့် မျဉ်းများကို သာမန် အစိတ်အပိုင်းများအဖြစ် တင်သွင်းခဲ့သည်။';
$ec_lang['lpn_inp_drop_assembly_kind']='ဤအုပ်စုများသည် အုပ်စုလိုအပ်သည့် အမျိုးအစားမဟုတ်သော အစိတ်အပိုင်းတစ်ခုကို ရည်ညွှန်းသည်၊ ဥပမာ ရေတင်စက်မဟုတ်သော ရေတင်စက် သို့မဟုတ် ရေတိုက်မဟုတ်သော ရေတိုက်တို့ ဖြစ်သောကြောင့် ပြန်မထားနိုင်ခဲ့ပါ။ ၎င်းတို့၏ node များနှင့် မျဉ်းများကို သာမန် အစိတ်အပိုင်းများအဖြစ် ထားရှိသည်။';
$ec_lang['lpn_inp_drop_assembly_malformed']='ဤ ;ASSEMBLY လိုင်းများသည် ဤစာမျက်နှာ ရေးသားသည့် ပုံစံမဟုတ်သောကြောင့် ၎င်းတို့မှ အုပ်စုတစ်ခုမျှ ပြန်မထားနိုင်ခဲ့ပါ။';
$ec_lang['lpn_inp_drop_well_tank']='ဤရေတွင်းများသည် ရေတိုက်ပါသော တစ်မှတ်တည်း ရေတွင်းများ ဖြစ်ပြီး ဤစာမျက်နှာက မဆွဲတော့သော ပုံစံဖြစ်သည်။ ၎င်းတို့၏ ရေကန်၊ ရေအဆင့်ကျဆင်းမှု ဗားလ်၊ ရေတင်စက်၊ ပိုက်တီ၊ ဗာချွယ် ပိုက်လိုင်းနှင့် ရေတိုက်တို့ကို သာမန် အစိတ်အပိုင်းများအဖြစ် ထားရှိပြီး ၎င်းတို့၏ ရေတင်စက် ထိန်းချုပ်မှုများကို သာမန် ထိန်းချုပ်မှုများအဖြစ် ထားရှိသည်။';
$ec_lang['lpn_inp_drop_missing_default_pattern']='ဤဖိုင်၏ ပုံစံ ရွေးစရာသည် ဖိုင်က မသတ်မှတ်ထားသော ပုံစံကို ရည်ညွှန်းသည်။ EPANET သည် ပုံစံမဖော်ပြသော လိုအင်ကို ပုံစံမသုံးသောကြောင့် ထိုလိုအင်များသည် ကိန်းသေ ဖြစ်ပြီး ဤစာမျက်နှာကလည်း ထိုနည်းတူ လုပ်သည်။';
$ec_lang['lpn_settings_elev_source_follow']='Mapbox DEM၊ DEM ကို လိုက်ရန်ဖြင့်';
$ec_lang['lpn_follow_kept']='ဤ node များအတွက် Mapbox DEM ကို မဖတ်ခဲ့သောကြောင့် ၎င်းတို့၏ အမြင့်ကို ထိန်းထားသည် - {ids}။';
$ec_lang['lpn_follow_unavailable']='DEM ကို လိုက်ရန် သည် ပထဝီအညွှန်းတပ်ထားသော ပရောဂျက်နှင့် Mapbox DEM လိုအပ်ပြီး ဤနေရာတွင် မရနိုင်ပါ။';
$ec_lang['lpn_follow_opened']='DEM ကို လိုက်ရန် ဖြင့် Mapbox DEM မှ အပ်ဒိတ်လုပ်ထားသော အမြင့်များ - {n}။';
$ec_lang['lpn_pane_paste_units_asis']='ယူနစ် မတူသော ခေါင်းစဉ်များ - {cols}။ ဂဏန်းများကို ဤပရောဂျက်၏ ယူနစ်များဖြင့် ရိုက်ထည့်ထားသည့်အတိုင်း ယူခဲ့သည်။';
$ec_lang['lpn_pane_paste_refs_unknown']='ဤပရောဂျက်တွင် မရှိသော ပုံစံများ - {ids}။ ထိုဆဲလ်များကို မပြောင်းလဲဘဲ ထားခဲ့သည်။';
$ec_lang['lpn_settings_control_set']='ထိန်းချုပ်မှု အစုံ';
$ec_lang['lpn_settings_control_set_tip']='ဤအခြေအနေ လည်ပတ်သော ထိန်းချုပ်မှုများနှင့် စည်းမျဉ်းများ။ ထိန်းချုပ်မှု အစုံများကို စာရင်းများ၊ ထိန်းချုပ်မှုများ အောက်တွင် ပြုလုပ်သည်။';
$ec_lang['lpn_ctlset_new']='အစုံအသစ်';
$ec_lang['lpn_ctlset_new_tip']='ထိန်းချုပ်မှု အစုံအလွတ်တစ်ခု ပြုလုပ်ပါ။';
$ec_lang['lpn_ctlset_new_prompt']='ထိန်းချုပ်မှု အစုံအသစ်၏ အမည်။';
$ec_lang['lpn_ctlset_copy']='အစုံ ကူးယူရန်';
$ec_lang['lpn_ctlset_copy_tip']='ကွဲပြားစေရန် ပြထားသော ထိန်းချုပ်မှု အစုံ၏ မိတ္တူတစ်ခု ပြုလုပ်ပါ။';
$ec_lang['lpn_ctlset_copy_prompt']='ထိန်းချုပ်မှု အစုံ {name} ၏ မိတ္တူအမည်။';
$ec_lang['lpn_ctlset_rename']='အစုံ အမည်ပြောင်းရန်';
$ec_lang['lpn_ctlset_rename_tip']='ပြထားသော ထိန်းချုပ်မှု အစုံ၏ အမည်ကို ပြောင်းပါ။ ၎င်းကို သုံးသော အခြေအနေများသည် အမည်အသစ်ကို လိုက်သည်။';
$ec_lang['lpn_ctlset_rename_prompt']='ထိန်းချုပ်မှု အစုံ {name} ၏ အမည်အသစ်။';
$ec_lang['lpn_ctlset_delete']='အစုံ ဖျက်ရန်';
$ec_lang['lpn_ctlset_delete_tip']='ပြထားသော ထိန်းချုပ်မှု အစုံကို ၎င်း၏ ထိန်းချုပ်မှုများနှင့် စည်းမျဉ်းများနှင့်အတူ ဖျက်ပါ။';
$ec_lang['lpn_ctlset_delete_first_tip']='ပထမ ထိန်းချုပ်မှု အစုံကို ဖျက်၍ မရပါ။ ၎င်း၏ အမည်ကို ပြောင်းနိုင်သည်။';
$ec_lang['lpn_ctlset_delete_confirm']='ထိန်းချုပ်မှု အစုံ {name} နှင့် ၎င်းတွင်ပါသော ထိန်းချုပ်မှုများနှင့် စည်းမျဉ်းများ၏ လိုင်းများ ({n}) ကို ဖျက်မလား။';
$ec_lang['lpn_ctlset_delete_users']='ဤအခြေအနေများသည် ၎င်းကို ဖော်ပြထားပြီး ၎င်းအစား ဆက်ခံသော အစုံကို သုံးမည် - {list}။';
$ec_lang['lpn_ctlset_name_empty']='ထိန်းချုပ်မှု အစုံတစ်ခုတွင် အမည်တစ်ခု လိုအပ်သည်။';
$ec_lang['lpn_ctlset_name_taken']='{name} အမည်ရှိ ထိန်းချုပ်မှု အစုံတစ်ခု ရှိပြီးသား ဖြစ်သည်။';
$ec_lang['lpn_ctlset_import']='အခြား ထိန်းချုပ်မှု အစုံများ';
$ec_lang['lpn_ctlset_import_renamed']='ဤပရောဂျက်တွင် အမည်တူ အစုံတစ်ခု ရှိပြီးဖြစ်သောကြောင့် အမည်ပြောင်းခဲ့သည် - {names}။';
$ec_lang['lpn_ctlset_runs_note']='ဖွင့်ထားသော အခြေအနေသည် ပြထားသော အစုံမဟုတ်ဘဲ {name} ကို သုံးသည်။';
$ec_lang['lpn_ctlset_load_renamed']='ဤထိန်းချုပ်မှု အစုံများသည် အခြားအစုံတစ်ခုနှင့် အမည်တူနေသောကြောင့် အမည်ပြောင်းခဲ့သည် - {names}။';
$ec_lang['lpn_ctlset_missing']='⚠ {name} အမည်ရှိ ထိန်းချုပ်မှု အစုံ မရှိပါ။ လည်ပတ်သော အစုံမှာ {used} ဖြစ်သည်။';
$ec_lang['lpn_ctlset_import_made']='ဖိုင်ရှိ ပထမ ထိန်းချုပ်မှု အစုံ၏ အမည်မှာ {name} ဖြစ်သည်။ ဤပရောဂျက်တွင် ထိုအမည်ရှိ အစုံ မရှိသောကြောင့် အစုံအသစ်အဖြစ် တင်သွင်းခဲ့သည်။';
$ec_lang['lpn_field_pump_power_kw']='ပါဝါ (kW)';
$ec_lang['lpn_field_pump_power_hp']='ပါဝါ (hp)';
$ec_lang['lpn_field_pump_power_tip']='ရေစီးနှုန်း မည်မျှရှိစေ ရေတင်စက်က ရေသို့ ပေးပို့သော ကိန်းသေ ပါဝါ (ရေတင်စက်အတွက် EPANET ၏ POWER ဆက်တင်)။ US ရေစီးနှုန်း ယူနစ်များအောက်တွင် မြင်းကောင်ရေအား (hp)၊ မဟုတ်လျှင် ကီလိုဝပ် (kW)။ ရေတင်စက်တစ်ခုသည် ပါဝါ သို့မဟုတ် ဖိမြင့်ဆင့် ကွေးမျဉ်းကို ဖော်ပြသည်၊ တစ်ခုကို ထည့်လျှင် အခြားတစ်ခုကို ရှင်းလင်းသည်။';
$ec_lang['lpn_inp_drop_pump_power_invalid']='ဤရေတင်စက်များက သုညထက်ကြီးသော ဂဏန်း မဟုတ်သည့် ပါဝါကို ဖော်ပြထားသည်။ EPANET သည် ထိုဖိုင်ကို လက်မခံပါ။ စာသားကို ရေးထားသည့်အတိုင်း ထားခဲ့ပြီး ပါဝါ သို့မဟုတ် ဖိမြင့်ဆင့် ကွေးမျဉ်းကို မဖော်ပြမချင်း ကွန်ရက်ကို ဖြေရှင်းသောအခါ ရေတင်စက်များကို လက်မခံပါ။';
$ec_lang['lpn_diag_pump_power_invalid']='ဤရေတင်စက်များ၏ ပါဝါသည် သုညထက်ကြီးသော ဂဏန်း မဟုတ်ပါ။ သုညထက်ကြီးသော ပါဝါကို ဖော်ပြပါ သို့မဟုတ် ဖိမြင့်ဆင့် ကွေးမျဉ်းကို ရွေးပါ -';
$ec_lang['lpn_inp_drop_pump_power_curve']='ဤရေတင်စက်များက ပါဝါနှင့် ဖိမြင့်ဆင့် ကွေးမျဉ်း နှစ်ခုလုံးကို ဖော်ပြထားသည်။ EPANET တွင်ကဲ့သို့ နောက်ဆုံးဖော်ပြထားသည်ကို ထားရှိပြီး အခြားတစ်ခုကို ချန်ခဲ့သည်။';
$ec_lang['lpn_crit_nosupply']='ပေးသွင်းမှု မရှိဘဲ ကျန်ရစ်သော';
$ec_lang['lpn_diag_well_no_curve']='ဤရေတွင်းများတွင် ရေအဆင့်ကျဆင်းမှု ကွေးမျဉ်းနှင့် ရေတင်စက် ဖိမြင့်ဆင့် ကွေးမျဉ်း လိုအပ်သည်။ ရေတွင်းတစ်ခုစီ၏ ဂုဏ်သတ္တိများ ဘောက်စ်တွင် နှစ်ခုလုံးကို ရွေးပါ -';
$ec_lang['lpn_diag_well_levels']='ဤရေတွင်းများတွင် ရေတိုက်၏ အနည်းဆုံးနှင့် အများဆုံး ရေနက်ရှိုင်းမှုကြား၊ ရေတင်စက် ပိတ်သည့်အဆင့်အောက်ရှိ ရေတင်စက် ဖွင့်သည့်အဆင့် လိုအပ်သည်။ ရေတွင်းတစ်ခုစီ၏ ဂုဏ်သတ္တိများ ဘောက်စ်တွင် ပြင်ဆင်ပါ -';
$ec_lang['lpn_field_well_pump_on']='ရေတင်စက် ဖွင့် (အောက်)';
$ec_lang['lpn_field_well_pump_on_tip']='ရေတင်စက် စတင်သော ရေတိုက် ရေနက်ရှိုင်းမှု။ အလိုအလျောက် ထိန်းချုပ်မှု မလိုလျှင် နှစ်ခုလုံးကို ကွက်လပ်ထားပါ။ ရေတွင်းသည် ၎င်းနှင့် ရေတင်စက် ပိတ်သည့်အဆင့်ကို ရေတင်စက်ပေါ်ရှိ ထိန်းချုပ်မှုနှစ်ခုအဖြစ် ရေးသားပြီး စာရင်းများ ဘောက်စ်၊ ထိန်းချုပ်မှုများ အောက်တွင် ပြသည်။';
$ec_lang['lpn_field_well_pump_off']='ရေတင်စက် ပိတ် (အထက်)';
$ec_lang['lpn_field_well_pump_off_tip']='ရေတင်စက် ရပ်သော ရေတိုက် ရေနက်ရှိုင်းမှု။ ၎င်းသည် ရေတင်စက် ဖွင့်သည့်အဆင့်ထက် ပိုကြီးရမည်ဖြစ်ပြီး နှစ်ခုလုံးသည် ရေတိုက်၏ အနည်းဆုံးနှင့် အများဆုံး ရေနက်ရှိုင်းမှုကြား ရှိရမည်။';
$ec_lang['lpn_field_well_pt_on_tip']='ရေတင်စက် စတင်သော ဂေ့ဂျ်ဖိအား။ ၎င်းကို စာရင်းများ ဘောက်စ်၊ ထိန်းချုပ်မှုများ အောက်ရှိ ရေတင်စက် ထိန်းချုပ်မှုတစ်ခုတွင် ဖိအား ဖိမြင့်ဆင့် (ရေတိုက်၏ ရေအဆင့်) အဖြစ် သိမ်းထားသည်။';
$ec_lang['lpn_field_well_pt_off_tip']='ရေတင်စက် ရပ်သော ဂေ့ဂျ်ဖိအား။ ၎င်းသည် ရေတင်စက် ဖွင့်သည့် ဖိအားထက် ပိုကြီးရမည်။';
$ec_lang['lpn_field_well_pt_empty']='ဗလာ ဖိအား';
$ec_lang['lpn_field_well_pt_empty_tip']='ရေတိုက်တွင် ရေမရှိသောအခါ လေဖြည့်ထားသည့် ဂေ့ဂျ်ဖိအား၊ ကြိုတင်ဖိအား။ ရေတင်စက် ဖွင့်သည့် ဖိအားထက် 2 psi နိမ့်စေလိုလျှင် ကွက်လပ်ထားပါ။';
$ec_lang['lpn_field_well_pt_volume']='ရေတိုက် စုစုပေါင်း ပမာဏ';
$ec_lang['lpn_field_well_pt_volume_tip']='ရေတိုက်၏ စုစုပေါင်း ပမာဏ၊ ရေနှင့် လေ အတူ။ ကနဦး ရေတိုက်အရွယ်သည် 20 ဂါလံ (2.7 ကုဗပေ) သို့မဟုတ် 76 လီတာ (0.076 ကုဗမီတာ) ဖြစ်ပြီး အိမ်တစ်အိမ်စာ အသုံးများသော အရွယ်ဖြစ်သည်။ ရေတွင်းသည် ဤပမာဏ၊ ဖိအားများနှင့် ဘွိုင်လ်နိယာမတို့မှ ရေတိုက်၏ ပမာဏ ကွေးမျဉ်းကို ရေးပြီး လေထုဖိအားကို 14.7 psi ဟု ယူသည်။';
$ec_lang['lpn_field_well_pt_on_head']='ရေတင်စက် ဖွင့် ဖိအား ဖိမြင့်ဆင့်';
$ec_lang['lpn_field_well_pt_off_head']='ရေတင်စက် ပိတ် ဖိအား ဖိမြင့်ဆင့်';
$ec_lang['lpn_field_well_pt_head_tip']='ရေတင်စက် ဖွင့်သော သို့မဟုတ် ပိတ်သော ဖိအားကို ရေဖိမြင့်ဆင့်အဖြစ် ဖော်ပြသည်။ ၎င်းသည် ရေတိုက်၏ ရေအဆင့်ဖြစ်ပြီး ရေတင်စက် ထိန်းချုပ်မှုများကို လှုံ့ဆော်သည်။';
$ec_lang['lpn_tank_associated']='ရေတွင်း {id} နှင့် ဆက်စပ်နေသည်။ ပမာဏနှင့် ထိန်းချုပ်မှု ဂုဏ်သတ္တိများကို ထိုနေရာတွင် ပြောင်းပါ။';
$ec_lang['lpn_diag_demand_pattern_refused']='ဤဆက်စပ်နေရာများက မရှိသော လိုအင် ပုံစံကို ရည်ညွှန်းသည်။ ဆက်စပ်နေရာတစ်ခုစီ၏ ဂုဏ်သတ္တိများ ဘောက်စ်တွင် စာရင်းထဲရှိ ပုံစံတစ်ခုကို ရွေးပါ သို့မဟုတ် ပုံစံကို ရှင်းလင်းပါ -';
