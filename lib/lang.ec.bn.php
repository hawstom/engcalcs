<?php

// বাংলা — All missing text declarations will fall back to English.

$ec_lang['u_depthFrac']='ভগ্নাংশ';
$ec_lang['u_depthPercent']='%';
$ec_lang['u_ft2']='ft^2';
$ec_lang['u_ft3ps']='cfs';
$ec_lang['u_ft']='ft';
$ec_lang['u_fth2o']='ft H2O';
$ec_lang['u_ftps']='ft/s';
$ec_lang['u_gpm']='gpm';
$ec_lang['u_gradePercent']='% উচ্চতা/দৈর্ঘ্য';
$ec_lang['u_grade']='উচ্চতা/দৈর্ঘ্য';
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
$ec_lang['u_mld']='ML/দিন';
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
$ec_lang['u_s']='সেকেন্ড';
$ec_lang['u_hr']='ঘণ্টা';
$ec_lang['u_day']='দিন';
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
$ec_lang['menu_brand']='HawsEDC ক্যালকুলেটর';
$ec_lang['menu_main_hydraulics']='হাইড্রোলিক্স';
$ec_lang['menu_help']='সাহায্য';
$ec_lang['menu_libre']='মুক্ত সফটওয়্যার';
$ec_lang['template_welcome']='দরজায় ভয় রেখে আসুন; এখানে ভালোবাসাই আমাদের ভাষা। আপনি সব কিছু নষ্ট করছেন না। <a target="_blank" href="https://hawsedc.com/download.php">বিনামূল্যে HawsEDC AutoCAD টুলগুলো</a>ও উপভোগ করুন।';
$ec_lang['template_feedback']='আপনি কি এই পাতার ভাষা আরও ভালো করার পরামর্শ দিতে পারেন, বা অন্য কিছু বলতে চান? আপনি কি সাহায্য করতে চান, নাকি এই ধরনের সরঞ্জাম তৈরি করতে শিখতে চান? দয়া করে আমার সাথে যোগাযোগ করুন।';
$ec_lang['template_printable_title']='মুদ্রণযোগ্য শিরোনাম';
$ec_lang['template_printable_subtitle']='মুদ্রণযোগ্য উপশিরোনাম';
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
$ec_lang['consent_body']='এই ব্রাউজারে আমরা কি একটি এলোমেলো কোড সংরক্ষণ করতে পারি, যাতে আপনাকে আবার গণনা না করা হয়? কোডটি সেই মুহূর্তেই তৈরি করা হয়, আপনার বা আপনার ডিভাইসের সম্পর্কে কিছুই বলে না, এবং আপনি যা লেখেন তার কিছুই রেকর্ড করে না।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_time_run_tip']='প্রতিটি হাইড্রোলিক সময় ধাপে এই নেটওয়ার্কটি সমাধান করুন।';
$ec_lang['consent_accept']='এটি গ্রহণ করুন';
$ec_lang['consent_accept_all']='সর্বদা গ্রহণ করুন';
$ec_lang['consent_decline']='সর্বদা প্রত্যাখ্যান করুন';
$ec_lang['consent_current_granted']='আপনি এটির অনুমতি দিয়েছেন। এই ব্রাউজার একটি এলোমেলো কোড রাখে, যাতে আমরা এটিকে গণনা করতে পারি।';
$ec_lang['consent_current_denied']='আপনি এটি প্রত্যাখ্যান করেছেন। এই ব্রাউজার প্রোফাইলের লগিং সীমিত করতে আমরা কিছুই সংরক্ষণ করি না।';
$ec_lang['consent_region_label']='গণনার কোড সম্পর্কে আপনার সিদ্ধান্ত।';
$ec_lang['consent_settings_link']='কুকি সেটিংস';
$ec_lang['privacy_link']='গোপনীয়তা নীতি';
$ec_lang['terms_link']='ব্যবহারের শর্তাবলী';
$ec_lang['index_main_title']='বিনামূল্যে অনলাইন ইঞ্জিনিয়ারিং ক্যালকুলেটর';
$ec_lang['index_meta_desc_plain']='পাইপ, চ্যানেল, উইয়ার এবং সেচের জন্য বিনামূল্যে হাইড্রোলিক ইঞ্জিনিয়ারিং ক্যালকুলেটর। এগুলো আপনার ব্রাউজারে চলে, ইন্টারনেট ছাড়াও (অফলাইনে) কাজ করে, এবং ২৭টি ভাষায় পাওয়া যায়।';
$ec_lang['calc_set_units']='একক নির্ধারণ করুন:';
$ec_lang['calc_set_units_tip']='একসাথে প্রতিটি ঘরের একক নির্ধারণ করে। অ-ধ্বংসাত্মক: আপনি যে সংখ্যাগুলো লিখেছেন তা ঠিক যেমন আছে তেমনই থাকে, এবং প্রতিটি এখন নতুন এককে পড়া হয়। একটি 6 6-ই থাকে, কিন্তু এখন তার অর্থ 6 মিলিমিটারের বদলে 6 ইঞ্চি।';
$ec_lang['calc_units_us']='US';
$ec_lang['calc_units_si']='SI';
$ec_lang['calc_defaults']='ডিফল্ট পুনরুদ্ধার করুন';
$ec_lang['calc_defaults_confirm']='ক্যালকুলেটরটি মূল ডিফল্ট মানে পুনরায় সেট করবেন?';
$ec_lang['points_data_note']='(অথবা ডেটা এলাকা ব্যবহার করে কপি/পেস্ট করুন)';
$ec_lang['points_data_heading']='ক্যালকুলেটর ডেটা<br />(ফরম্যাট দেখতে কপি ব্যবহার করুন)';
$ec_lang['points_data_points_heading']='পয়েন্ট ডেটা<br />(ফরম্যাট দেখতে কপি ব্যবহার করুন)';
$ec_lang['points_data_copy']='কপি';
$ec_lang['points_data_paste']='পেস্ট';
$ec_lang['points_data_msg_line']='কিছু পেস্ট করা হয়নি। লাইন {n} স্টেশন ও উচ্চতার জোড়া হিসেবে পড়া যায়নি।';
$ec_lang['points_data_msg_none']='কিছু পেস্ট করা হয়নি। স্টেশন ও উচ্চতার কোনো জোড়া পাওয়া যায়নি।';
$ec_lang['calc_inputs']='ইনপুট';
$ec_lang['calc_results']='ফলাফল';
$ec_lang['view_hide_line']='এই লাইনটি লুকান';
$ec_lang['view_printable']='মুদ্রণযোগ্য সংস্করণ (পুনরুদ্ধারের জন্য পুনরায় লোড করুন)';
$ec_lang['ec_name_label']='এই গণনা সংরক্ষণ করুন:';
$ec_lang['ec_name_placeholder']='নাম';
$ec_lang['ec_name_tip']='এই ইনপুটগুলি বুকমার্কিং, ইতিহাস পুনরুদ্ধার এবং শেয়ারিংয়ের জন্য URL-এ সংরক্ষণ করে';
$ec_lang['calc_copy_link']='লিঙ্ক কপি করুন';
$ec_lang['ec_related_calcs']='সম্পর্কিত ক্যালকুলেটর:';
$ec_lang['calc_copy_link_done']='কপি করা হয়েছে!';
// Darcy-Weisbach. See mphl_ for missing text.
$ec_lang['dw_main_menu']='ড্যার্সি-ওয়েইসবাখ পাইপ হেড ক্ষতি';
$ec_lang['dw_main_title']='বিনামূল্যে অনলাইন ড্যার্সি-ওয়েইসবাখ পাইপ হেড ক্ষতি ক্যালকুলেটর';
$ec_lang['dw_main_desc']='নির্দিষ্ট ব্যাস, রুক্ষতা ও প্রবাহে ড্যার্সি-ওয়েইসবাখ পাইপ হেড ক্ষতি';
$ec_lang['dw_roughness']='e';
$ec_lang['dw_roughness_tip']='পাইপের দেয়ালের পরম রুক্ষতার উচ্চতা, e। সাধারণ মান: ইস্পাত (নতুন) 0.046 mm, ইস্পাত (ব্যবহৃত) 0.15 mm, HDPE 0.003 mm, PVC/uPVC 0.0015 mm, কংক্রিট 0.3–3 mm।';
$ec_lang['dw_kinematic_viscosity']='<span class="ec-help" title="1×10⁻⁶ m²/s, ২০°সে তাপমাত্রায় বিশুদ্ধ পানির জন্য">গতিগত সান্দ্রতা, ν <span class="ec-tip">?</span></span>';
$ec_lang['dw_kinematic_viscosity_short']='গতিগত সান্দ্রতা, ν';
$ec_lang['dw_kinematic_viscosity_tip']='1×10⁻⁶ m²/s, ২০°সে তাপমাত্রায় বিশুদ্ধ পানির জন্য';
$ec_lang['dw_reynolds_number']='রেনোল্ডস সংখ্যা, Re';
$ec_lang['dw_flow_regime']='প্রবাহ ব্যবস্থা';
$ec_lang['dw_regime_laminar']='স্তরীয়';
$ec_lang['dw_regime_transitional']='ক্রান্তিকালীন';
$ec_lang['dw_regime_turbulent']='অশান্ত';
$ec_lang['dw_friction_factor_method']='ঘর্ষণ গুণাঙ্ক পদ্ধতি';
$ec_lang['dw_friction_factor']='ঘর্ষণ গুণাঙ্ক, f';
// Hazen-Williams. See mphl_ for missing text.
$ec_lang['hw_main_menu']='হেজেন-উইলিয়ামস পাইপ হেড ক্ষতি';
$ec_lang['hw_main_title']='বিনামূল্যে অনলাইন হেজেন-উইলিয়ামস পাইপ হেড ক্ষতি ক্যালকুলেটর';
$ec_lang['hw_main_desc']='নির্দিষ্ট ব্যাস, রুক্ষতা ও প্রবাহে হেজেন-উইলিয়ামস পাইপ হেড ক্ষতি';
$ec_lang['hw_hgl_1']='ভাটির HGL';
$ec_lang['hw_hgl_2']='উজানের HGL';
$ec_lang['hw_elev_up']='উজানের উচ্চতা';
$ec_lang['hw_pressure_up']='উজানের চাপ';
$ec_lang['hw_elev_down']='ভাটির উচ্চতা';
$ec_lang['hw_pressure_down']='ভাটির চাপ';
$ec_lang['hw_pressure_check']='চাপ পরীক্ষা';
$ec_lang['hw_pressure_ok_short']='ধনাত্মক চাপ';
$ec_lang['hw_pressure_neg_short']='ঋণাত্মক চাপ';
$ec_lang['hw_pressure_neg']='ভাটির চাপ শূন্যের নিচে। হাইড্রোলিক গ্রেড লাইন পাইপের নিচে নেমে যায়, তাই পাইপ পূর্ণ প্রবাহিত হবে না এবং এই ফলাফল বৈধ নাও হতে পারে।';
$ec_lang['hw_roughness']='হেজেন-উইলিয়ামস সহগ, C';
$ec_lang['hw_note_1']='<dl><dt>এই ক্যালকুলেটর দুই প্রান্তের মধ্যে পাইপের প্রোফাইল অনুকরণ করে না।</dt><dd>এটি শুধুমাত্র আপনার দেওয়া উজান ও ভাটির উচ্চতা ব্যবহার করে। যদি মাঝখানে কোথাও ভূমি যেকোনো প্রান্তের চেয়ে উঁচু হয়ে ওঠে, তবে সেই উঁচু বিন্দুর চাপ এখানে দেখানো যেকোনো চাপের চেয়ে কম হবে। তা যাচাই করতে উজান প্রান্ত থেকে উঁচু বিন্দু পর্যন্ত দৈর্ঘ্য দিয়ে আবার হিসাব করুন।</dd><dd>যেখানে হাইড্রোলিক গ্রেড লাইন পাইপের নিচে নেমে যায়, সেখানে পানি ঋণাত্মক চাপে থাকে। দ্রবীভূত বাতাস বের হয়ে আসে, পাতলা দেয়ালের পাইপ চুপসে যেতে পারে, এবং জোড়ার মধ্য দিয়ে দূষিত ভূগর্ভস্থ পানি প্রবেশ করতে পারে। সর্বত্র লাইনটি ধনাত্মক চাপে রাখুন এবং প্রতিটি উঁচু বিন্দুতে একটি এয়ার ভালভ বিবেচনা করুন।</dd><dt>উজানের চাপ আপনার দেওয়া একটি সীমানা শর্ত।</dt><dd>এটি একটি গেজ থেকে, ট্যাংকের পানির স্তর (পাইপের উপরে পানির উচ্চতা) থেকে, অথবা একটি পাম্প কার্ভ থেকে পড়ুন। প্রবাহ বাড়ার সাথে সাথে পাম্প কম চাপ সরবরাহ করে, তাই উপরে দেওয়া প্রবাহের সাথে মিলে যাওয়া কার্ভের বিন্দুটি ব্যবহার করুন।</dd><dt>ক্ষুদ্র (স্থানীয়) ক্ষতির সহগগুলো নিজে যোগ করুন।</dt><dd>লাইনের প্রতিটি ভালভ, বাঁক, টি, মিটার এবং প্রবেশপথের জন্য K মান যোগ করুন এবং সেই মোট মান লিখুন। সাধারণ মানের জন্য সেই ইনপুটের লিংক অনুসরণ করুন। একটি দীর্ঘ ট্রান্সমিশন মেইনে এই ক্ষতিগুলো ঘর্ষণের তুলনায় ছোট, কিন্তু ছোট স্টেশন পাইপিং-এ এগুলোই বেশিরভাগ ক্ষতি হতে পারে।</dd></dl>';
// Manning Irregular
$ec_lang['mi_menu']='ম্যানিং অনিয়মিত চ্যানেল';
$ec_lang['mi_main_title']='বিনামূল্যে অনলাইন ম্যানিং অনিয়মিত প্রস্থচ্ছেদ চ্যানেল ক্যালকুলেটর';
$ec_lang['mi_main_desc']='অনিয়মিত প্রস্থচ্ছেদের চ্যানেলে ম্যানিং সমরূপ প্রবাহ ক্যালকুলেটর';
$ec_lang['mi_waterSurfaceElevation']='পানির পৃষ্ঠ উচ্চতা';
$ec_lang['mi_q_617']='<span class="ec-help" title="Chow 6-17 অনুযায়ী প্রতিটি অঞ্চলের জন্য যৌগিক n ব্যবহার করে, সমান বেগ অনুমানে গণনা করা যৌগিক প্রবাহ, Q">Q <span class="ec-tip">?</span></span>';
$ec_lang['mi_xSecPoints']='প্রস্থচ্ছেদ পয়েন্ট';
$ec_lang['mi_groupPoint']='পয়েন্ট';
$ec_lang['mi_groupSegment']='সেগমেন্ট';
$ec_lang['mi_groupRegion']='অঞ্চল';
$ec_lang['mi_station']='স্টা';
$ec_lang['mi_elevation']='উচ্চতা';
$ec_lang['mi_n']='n';
$ec_lang['mi_is_bank']='R<sub>h</sub>, Q<br />অঞ্চল<br />সীমানা<br />(তীর)';
$ec_lang['mi_tau']='তলদেশ<br />কৃন্তন<br />τ';
$ec_lang['mi_t']='T';
$ec_lang['mi_pw']='P<sub>w</sub>';
$ec_lang['mi_a']='A';
$ec_lang['mi_rh']='R<sub>h</sub>';
$ec_lang['mi_n617']='যৌগিক<br />n';
$ec_lang['mi_v617']='v';
$ec_lang['mi_fr617']='Fr';
$ec_lang['mi_hv617']='h<sub>v</sub>';
$ec_lang['mi_q617']='Q';
$ec_lang['mi_notes_1_term']='যৌগিক n';
$ec_lang['mi_notes_1_def']='এই ক্যালকুলেটর HEC-RAS রেফারেন্স ম্যানুয়াল অনুসরণ করে, Chow 1959, পৃষ্ঠা 136, সমীকরণ 6-17 (6-18 নয়) ব্যবহার করে প্রতিটি অঞ্চলের যৌগিক n গণনা করে।';


$ec_lang['mi_notes_2_term']='পাথরের আস্তরণ';
$ec_lang['mi_notes_2_def']='পাথরের আস্তরণ ডিজাইন করতে ম্যানিং ট্র্যাপিজোয়েডাল চ্যানেল ক্যালকুলেটর ব্যবহার করুন। এই ক্যালকুলেটরটি প্রাকৃতিক প্রস্থচ্ছেদের জন্য বেশি উপযোগী।';
// Manning Pipe Flow
$ec_lang['mpf_main_menu']='ম্যানিং পাইপ প্রবাহ';
$ec_lang['mpf_main_title']='বিনামূল্যে অনলাইন ম্যানিং পাইপ প্রবাহ ক্যালকুলেটর';
$ec_lang['mpf_main_desc']='নির্দিষ্ট ঢাল ও গভীরতায় ম্যানিং ফর্মুলা সুষম পাইপ প্রবাহ';
$ec_lang['mpf_pipe_diameter']='পাইপ ব্যাস, d<sub>0</sub>';
$ec_lang['mpf_manningRoughness']='ম্যানিং রুক্ষতা, n';
$ec_lang['mpf_friction_slope']='<a target="_blank" href="../frictionslope.php">ঘর্ষণ ঢাল, S<sub>f</sub></a><span class="ec-help" title="কখনও কখনও পাইপ ঢালের সমান। ব্যাখ্যার জন্য লিঙ্ক অনুসরণ করুন (শুধুমাত্র ইংরেজিতে)।"><span class="ec-tip">?</span></span>';
$ec_lang['mpf_depth_ratio']='আপেক্ষিক প্রবাহ গভীরতা, y/d<sub>0</sub>';
$ec_lang['mpf_flow']='প্রবাহ, Q';
$ec_lang['mpf_flow_tip']='প্রবাহ ও গভীরতা একটি অসীম দৈর্ঘ্যের পাইপের জন্য গণনা করা হয়েছে। এই প্রবাহ পাইপে প্রবেশ করাতে বেশি হেডওয়াটার গভীরতার প্রয়োজন হতে পারে। বিস্তারিত ও একটি টিউটোরিয়াল ভিডিওর জন্য নিচের নোট দেখুন।';
$ec_lang['mpf_velocity']='বেগ, v';
$ec_lang['mpf_velocity_head']='<span class="ec-help" title="পানির স্তম্ভের উচ্চতা হিসেবে গতিশক্তি, v²/2g">বেগ হেড, h<sub>v</sub> <span class="ec-tip">?</span></span>';
$ec_lang['mpf_flow_area']='প্রবাহ ক্ষেত্রফল, A';
$ec_lang['mpf_pipe_area']='পাইপ ক্ষেত্রফল, A<sub>0</sub>';
$ec_lang['mpf_area_ratio']='আপেক্ষিক ক্ষেত্রফল, A/A<sub>0</sub>';
$ec_lang['mpf_wetted_perimeter']='ভেজা পরিধি, P<sub>w</sub>';
$ec_lang['mpf_hydraulic_radius']='হাইড্রোলিক ব্যাসার্ধ, R<sub>h</sub>';
$ec_lang['mpf_top_width']='শীর্ষ প্রস্থ, T';
$ec_lang['mpf_froude_number']='ফ্রুড সংখ্যা, Fr';
$ec_lang['mpf_shear_stress']='গড় কৃন্তন পীড়ন, τ';
$ec_lang['mpf_full_flow']='পূর্ণ প্রবাহ, Q<sub>0</sub>';
$ec_lang['mpf_full_flow_ratio']='পূর্ণ প্রবাহের অনুপাত, Q/Q<sub>0</sub>';
$ec_lang['mpf_note_1']='<dl><dt>এটি একটি <em>অসীম দীর্ঘ</em> পাইপের মধ্যে প্রবাহ ও গভীরতা।</dt><dd>পাইপে প্রবাহ প্রবেশ করাতে উল্লেখযোগ্যভাবে বেশি হেডওয়াটার গভীরতার প্রয়োজন হতে পারে। হেডওয়াটার গভীরতা আনুমানিক করতে বেগ হেডের অন্তত ১.৫ গুণ যোগ করুন, অথবা স্ট্যান্ডার্ড কালভার্ট হেডওয়াটার গণনার জন্য <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">আমার ২ মিনিটের টিউটোরিয়াল</a> দেখুন, যেখানে <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a> ব্যবহার করা হয়েছে, যা মার্কিন যুক্তরাষ্ট্রের ফেডারেল হাইওয়ে অ্যাডমিনিস্ট্রেশনের বিনামূল্যের কালভার্ট প্রোগ্রাম।</dd>';
$ec_lang['mpf_sewer_ref']='<dl><dt>স্যানিটারি স্যুয়ার ডিজাইন করছেন?</dt><dd>৪ থেকে ৯৬ ইঞ্চি (১০০ থেকে ২৪০০ মিমি) পাইপের জন্য <a target="_blank" href="/sewslope.php">ন্যূনতম স্যুয়ার ঢাল সারণী</a> দেখুন, যা m/m, mm/m এবং শতাংশে দেওয়া আছে, এবং <a target="_blank" href="/peakfact.php">অতি নিম্ন প্রবাহের পিকিং ফ্যাক্টর</a> সংক্রান্ত গবেষণাটি দেখুন। উভয়ই শুধুমাত্র ইংরেজি ভাষার তথ্যসূত্র নথি।</dd></dl>';
$ec_lang['mpf_solver_enter_positive_q']='একটি ধনাত্মক লক্ষ্য Q প্রবেশ করান।';
$ec_lang['mpf_solver_no_solution']='কোনো সমাধান নেই: y/d0 = 93.8%-এ Q পাইপের ধারণক্ষমতা অতিক্রম করে (Qmax = {qmax} নির্বাচিত এককে)।';
$ec_lang['mpf_solve_btn']='সমাধান করুন';
$ec_lang['mpf_solve_for_flow']='প্রবাহের জন্য, Q =';
// Manning Pipe Head Loss. See mpf_ for missing text.
$ec_lang['mphl_main_menu']='ম্যানিং পাইপ হেড ক্ষতি';
$ec_lang['mphl_main_title']='বিনামূল্যে অনলাইন ম্যানিং পাইপ হেড ক্ষতি ক্যালকুলেটর';
$ec_lang['mphl_main_desc']='নির্দিষ্ট পূর্ণ প্রবাহে ম্যানিং ফর্মুলা হেড ক্ষতি';
$ec_lang['mphl_pipe_length']='দৈর্ঘ্য, L';
$ec_lang['mphl_area']='ক্ষেত্রফল, A';
$ec_lang['mphl_total_junction_k']='স্থানীয় ক্ষতি সহগ, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_short']='ক্ষতি সহগ, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_tip']='স্থানীয় ক্ষতি সহগ, km। এই ক্ষতিগুলি পাইপ সংযোগস্থল, প্রবেশপথ, নির্গমপথ, বাঁক এবং ভালভে ঘটে — "গৌণ" শব্দটি প্রচলিত হলেও বিভ্রান্তিকর হতে পারে; একটি ছোট লাইনে এগুলি ঘর্ষণজনিত ক্ষতির সমান বা তার চেয়ে বেশি হতে পারে। সাধারণ k মান: তীক্ষ্ণ প্রবেশমুখ 0.5, প্রতিটি 45° বাঁক 0.2–0.3, গেট ভালভ (সম্পূর্ণ খোলা) 0.1, প্রজাপতি ভালভ 0.2, নির্গমপথ (জলাধার বা বায়ুমণ্ডলে) 1.0। মোট km পেতে সব ফিটিং যোগ করুন। ডিফল্ট মান 2.0 একটি প্রবেশপথ, একটি নির্গমপথ এবং দুটি 45° বাঁক ধরে নেয়।';
$ec_lang['mphl_friction_slope']='ঘর্ষণ ঢাল';
$ec_lang['mphl_friction_loss']='ঘর্ষণ ক্ষতি, h<sub>f</sub>';
$ec_lang['mphl_junction_loss']='স্থানীয় ক্ষতি, h<sub>m</sub>';
$ec_lang['mphl_total_loss']='মোট ক্ষতি, h<sub>L</sub>';
$ec_lang['mphl_egl_1']='ভাটির EGL';
$ec_lang['mphl_egl_2']='উজানের EGL';
$ec_lang['mphl_hgl_egl_tip']='যেখানে পাইপ হাইড্রোলিক গ্রেড লাইনের উপরে উঠে যায়, সেখানে এই ফলাফল বৈধ নাও হতে পারে।';
$ec_lang['mphl_note_1']='<dl><dt>এই ক্যালকুলেটর দুই প্রান্তের মধ্যে পাইপের প্রোফাইল অনুকরণ করে না।</dt><dd>যদি কোনো বিন্দুতে HGL পাইপের শীর্ষের নিচে চলে যায়, তবে এই গণনা বৈধ নাও হতে পারে।</dd><dt>উন্মুক্ত ইনলেট (কালভার্ট) অবস্থার জন্য ইনলেট নিয়ন্ত্রণ পরিস্থিতি পরীক্ষা করা প্রয়োজন।</dt><dd>১. উজানের HGL অবশ্যই উজানের স্বাভাবিক গভীরতা প্রবাহ উচ্চতার উপরে থাকতে হবে (এবং পাইপের চেয়েও উঁচু হতে হবে!)।</dd><dd>২. একটি কালভার্টের হেডওয়াটার উজানের HGL-এর চেয়ে উজানের EGL দ্বারা আরও ভালোভাবে প্রকাশ করা হয়।</dd><dd>৩. সহজ স্ট্যান্ডার্ড কালভার্ট হেডওয়াটার গণনার জন্য <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">আমার ২ মিনিটের টিউটোরিয়াল</a> দেখুন, যেখানে <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a> ব্যবহার করা হয়েছে, যা মার্কিন যুক্তরাষ্ট্রের ফেডারেল হাইওয়ে অ্যাডমিনিস্ট্রেশনের বিনামূল্যের কালভার্ট প্রোগ্রাম।</dd><dd>৪. এই পৃষ্ঠাটি শুধুমাত্র আউটলেট নিয়ন্ত্রণের ক্ষেত্রে সমাধান করে: একটি সম্পূর্ণ পূর্ণ পাইপ, যেখানে ডাউনস্ট্রিম অবস্থা হেড নির্ধারণ করে। কালভার্ট ডিজাইনের কাজ হলো ইনলেট নিয়ন্ত্রণ নাকি আউটলেট নিয়ন্ত্রণ প্রাধান্য পাচ্ছে তা নির্ধারণ করা, তাই যেকোনো একটি সম্ভাবনা থাকলেই HY-8 ব্যবহার করুন।</dd></dl>';
// Manning Trapezoid. See mpf_ for missing text.
$ec_lang['mtc_menu']='ম্যানিং ট্র্যাপিজোয়েডাল চ্যানেল';
$ec_lang['mtc_main_title']='বিনামূল্যে অনলাইন ম্যানিং ফর্মুলা ট্র্যাপিজোয়েডাল চ্যানেল ক্যালকুলেটর';
$ec_lang['mtc_main_desc']='নির্দিষ্ট ঢাল ও গভীরতায় ম্যানিং ফর্মুলা অভিন্ন ট্র্যাপিজোয়েডাল চ্যানেল প্রবাহ';
$ec_lang['mtc_bottom_width']='তলার প্রস্থ, b';
$ec_lang['mtc_side_slope_1']='পার্শ্ব ঢাল ১, z<sub>1</sub> (অনুভূমিক/উল্লম্ব)';
$ec_lang['mtc_side_slope_2']='পার্শ্ব ঢাল ২, z<sub>2</sub> (অনুভূমিক/উল্লম্ব)';
$ec_lang['mtc_channel_slope']='চ্যানেল ঢাল, S';
$ec_lang['mtc_flow_depth']='প্রবাহ গভীরতা, y';
$ec_lang['mtc_bend_angle']='<a target="_blank" href="riprap-bend-angle.png">বাঁক কোণ, β</a><span class="ec-help" title="পাথরের স্তরের আকার নির্ধারণের জন্য। চিত্রের জন্য লিঙ্ক অনুসরণ করুন।"><span class="ec-tip">?</span></span>';
$ec_lang['mtc_sgrock']='<span class="ec-help" title="পানির সাপেক্ষে ঘনত্ব। চূর্ণ পাথরের জন্য সাধারণত ≈ 2.65।">পাথরের আপেক্ষিক গুরুত্ব, sg <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_in']='নকশা পাথরের আকার, D<sub>50</sub>';
$ec_lang['mtc_n_strickler']='নকশা পাথরের আকারের জন্য n (স্ট্রিকলার পদ্ধতি)';
// Edited by TGH 2026-09-07
$ec_lang['mtc_n_blodgett']='নকশা পাথরের আকারের জন্য n (ব্লডগেট পদ্ধতি)';
$ec_lang['mtc_n_bathurst']='নকশা পাথরের আকারের জন্য n (বাথার্স্ট পদ্ধতি)';
$ec_lang['mtc_n_pi']='নকশা পাথরের আকারের জন্য n (P&I, Phillips & Ingersoll পদ্ধতি)';
$ec_lang['mtc_blodgett_v_bathurst']='ব্লডগেট বনাম বাথার্স্ট';
$ec_lang['mtc_pi_range_check']='P&I পরিসর যাচাই';
$ec_lang['mtc_pi_ok']='d50, P&I পরিসরের মধ্যে';
$ec_lang['mtc_pi_ok_tip']='0.28–0.36 ft (Phillips & Ingersoll, 1998)';
$ec_lang['mtc_not_applicable']='প্রযোজ্য নয়';
$ec_lang['mtc_pi_out_of_range']='পরিসরের বাইরে';
$ec_lang['mtc_pi_tip']='এই সমীকরণটি যে 0.28–0.36 ft তথ্য-পরিসর থেকে তৈরি করা হয়েছে, তার বাইরে বহির্বিস্তার করা হচ্ছে — একে সঠিক নকশার ভিত্তি নয়, বরং একটি মোটামুটি যাচাই হিসেবে বিবেচনা করুন';
$ec_lang['mtc_d50_bottom']='<span class="ec-help" title="Isbash (1936) এবং Maricopa County, Arizona, US অনুযায়ী।">তলদেশের জন্য প্রয়োজনীয় কৌণিক পাথরের আকার, D<sub>50</sub> (Isbash ও MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z1']='<span class="ec-help" title="Isbash (1936) এবং Maricopa County, Arizona, US অনুযায়ী।">পার্শ্ব ঢাল ১-এর জন্য প্রয়োজনীয় কৌণিক পাথরের আকার, D<sub>50</sub> (Isbash ও MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z2']='<span class="ec-help" title="Isbash (1936) এবং Maricopa County, Arizona, US অনুযায়ী।">পার্শ্ব ঢাল ২-এর জন্য প্রয়োজনীয় কৌণিক পাথরের আকার, D<sub>50</sub> (Isbash ও MC) <span class="ec-tip">?</span></span>';
// Edited by TGH 2026-09-07
$ec_lang['mtc_d50_mra']='<span class="ec-help" title="Maynord, Ruff, এবং Abt (1989) অনুযায়ী। একটি বাঁকে পাথরকে গড়ের ৪/৩ গুণ বাঁক বেগের জন্য আকার দেওয়া হয়, California Division of Highways (1970) অনুযায়ী; Maynord-এর নিজস্ব ১.৫ প্রাকৃতিক চ্যানেলে প্রযোজ্য।">প্রয়োজনীয় কৌণিক পাথরের আকার, D<sub>50</sub> (Maynord, Ruff, এবং Abt 1989) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_searcy']='প্রয়োজনীয় কৌণিক পাথরের আকার, D<sub>50</sub> (Searcy 1967)';
$ec_lang['mtc_vel_ok']='অভিন্ন-প্রবাহ অনুমানের জন্য বেগ যুক্তিসঙ্গত।';
$ec_lang['mtc_vel_low']='বেগ কম; পলি জমার ঝুঁকি।';
$ec_lang['mtc_vel_high']='বেগ বেশি এবং তা বাস্তবসম্মত নাও হতে পারে; নালার আস্তরণের ক্ষয়, বাঁকে অতিরিক্ত গভীরতা এবং প্রসারণ বা বাধার স্থানে শক্তি ক্ষয় পরীক্ষা করুন।';
$ec_lang['mtc_iteration_tip']='স্বয়ংক্রিয় পুনরাবৃত্তির মাধ্যমে আপনার লক্ষ্য প্রবাহের জন্য একটি সমান পাথরের আকারে পৌঁছাতে একটি রুক্ষতা বিকল্প (B/B, অর্থাৎ Blodgett–Bathurst, প্রস্তাবিত) এবং একটি পাথরের আকার বিকল্প (Isbash প্রস্তাবিত) বেছে নিন। সম্পূর্ণ পদ্ধতির জন্য নিচের নোট দেখুন। পুনরাবৃত্তি এড়াতে নিজের রুক্ষতার মান (নির্দেশনার জন্য লিংক দেখুন) লিখুন এবং পাথরের আকার উপেক্ষা করুন।';
$ec_lang['mtc_note_1']='<dl><dt>স্বয়ংক্রিয় পাথরের আকার ও রুক্ষতা নকশা পুনরাবৃত্তি</dt><dd>একটি রুক্ষতা বিকল্প (B/B, অর্থাৎ Blodgett–Bathurst, প্রস্তাবিত) এবং একটি নকশা পাথরের আকার বিকল্প (Isbash প্রস্তাবিত) বেছে নিন। একটি সমান পাথরের আকার দিয়ে আপনার লক্ষ্য প্রবাহে পৌঁছাতে গভীরতা ও পাথরের আকারের নিরাপত্তা গুণক সমন্বয় করুন। আপনি যখনই একটি ইনপুট বদলান, ক্যালকুলেটরটি এই ধাপগুলো পুনরাবৃত্তি করে: ১. নকশা পাথরের আকার থেকে রুক্ষতা গণনা করা হয়। ২. আপনার বেছে নেওয়া পদ্ধতির রুক্ষতার মানটি রুক্ষতা ইনপুটে কপি করা হয়। ৩. চ্যানেল প্রবাহ ও প্রয়োজনীয় পাথরের আকার গণনা করা হয়। ৪. নকশা পাথরের আকার সমন্বয় করা হয়। ৫. নকশা পাথরের আকারের ত্রুটি খুব ছোট না হওয়া পর্যন্ত ধাপগুলো পুনরাবৃত্তি করা হয়।</dd><dt>মৌলিক ক্যালকুলেটর (পুনরাবৃত্তি ছাড়া)</dt><dd>আপনার কাঙ্ক্ষিত রুক্ষতার মান লিখুন। নকশা পাথরের আকার ইনপুট এলাকা উপেক্ষা করুন।</dd></dl>';
$ec_lang['mtc_note_2_term']='বেগ পরীক্ষা';
$ec_lang['mtc_note_2_def']='উচ্চ বেগ নির্দেশ করে যে একটি বড় উচ্চতা পতন ঘটেছে যা এত উচ্চ নির্দিষ্ট শক্তি সৃষ্টি করেছে। প্রসারণ, বাঁক বা বাধার স্থানে সেই শক্তি দ্রুত ক্ষয় হতে পারে। এই স্থানের জন্য এটি যুক্তিসঙ্গত কিনা যাচাই করুন।';
$ec_lang['mtc_solver_no_solution']='এই চ্যানেল ইনপুট দিয়ে প্রদত্ত Q-এর জন্য কোনো সমাধান পাওয়া যায়নি।';
// Weir Flow Simple
$ec_lang['ws_main_menu']='সহজ ওয়্যার বা বাঁধ প্রবাহ';
$ec_lang['ws_main_title']='বিনামূল্যে অনলাইন সহজ বিস্তৃত-ক্রেস্ট ওয়্যার প্রবাহ ক্যালকুলেটর';
$ec_lang['ws_main_desc']='সহজ বিস্তৃত-ক্রেস্ট ওয়্যার বা বাঁধ প্রবাহ ক্যালকুলেটর';
$ec_lang['ws_weirLength']='ওয়্যার দৈর্ঘ্য, L';
$ec_lang['ws_headWaterHeight']='<span class="ec-help" title="পানির একক ওজনপ্রতি শক্তি — পানির স্তম্ভের একটি উচ্চতা, চাপ নয়">হেড, h <span class="ec-tip">?</span></span>';
$ec_lang['ws_weirCoefficient']='ওয়্যার সহগ, C<sub>w</sub>';
$ec_lang['ws_notes_heading']='নোট';
$ec_lang['ws_notes_we_term']='ওয়্যার সমীকরণ';
// Weir Flow Irregular. See ws_ for missing text.
$ec_lang['wi_menu']='অসমান ক্রেস্টের ওয়্যার প্রবাহ';
$ec_lang['wi_main_title']='বিনামূল্যে অনলাইন বিভাজিত, পরিবর্তনশীল গভীরতার অনিয়মিত ওয়্যার প্রবাহ ক্যালকুলেটর';
$ec_lang['wi_main_desc']='অনিয়মিত ওয়্যার বা বাঁধ প্রবাহ ক্যালকুলেটর';
$ec_lang['wi_weirPoints']='ওয়্যার বিন্দু';
$ec_lang['wi_pondingHeight']='পন্ডিং উচ্চতা';
$ec_lang['wi_incrementalFlow']='বৃদ্ধিমূলক প্রবাহ';
$ec_lang['wi_cumulativeFlow']='ক্রমবর্ধমান প্রবাহ';
$ec_lang['wi_notes_we_def']='q = যদি (দৈর্ঘ্য = 0) তাহলে 0 অন্যথায় যদি (ঢাল=0) তাহলে cw*দৈর্ঘ্য*d<sub>0</sub><sup>1.5</sup> অন্যথায় cw/(2.5*ঢাল) * (d<sub>0</sub><sup>2.5</sup> - d<sub>1</sub><sup>2.5</sup>) যেখানে d<sub>1</sub> এবং d<sub>0</sub> সর্বদা শূন্য বা ধনাত্মক';
// Orifice Flow
$ec_lang['or_main_menu']='অরিফিস বা ছিদ্র প্রবাহ';
$ec_lang['or_main_title']='বিনামূল্যে অনলাইন অরিফিস বা ছিদ্র প্রবাহ ক্যালকুলেটর';
$ec_lang['or_main_desc']='অরিফিস বা ছিদ্র প্রবাহ — মুক্ত বা নিমজ্জিত';
$ec_lang['or_shape_circular']='গোলাকার';
$ec_lang['or_shape_rectangular']='আয়তাকার';
$ec_lang['or_diameter']='<span class="ec-help" title="গোলাকারের জন্য ব্যাস; আয়তাকারের জন্য উচ্চতা">ব্যাস বা উচ্চতা, D <span class="ec-tip">?</span></span>';
$ec_lang['or_width']='<span class="ec-help" title="শুধুমাত্র আয়তাকার খোলার জন্য">প্রস্থ, W <span class="ec-tip">?</span></span>';
$ec_lang['or_invert']='<span class="ec-help" title="খোলার সর্বনিম্ন বিন্দু">ইনভার্ট উচ্চতা <span class="ec-tip">?</span></span>';
$ec_lang['or_hwe']='উজানের পানির উচ্চতা';
$ec_lang['or_twe']='ভাটির পানির উচ্চতা';
$ec_lang['or_cd']='স্রাব সহগ, C<sub>d</sub>';
$ec_lang['or_centroid_elev']='কেন্দ্রবিন্দুর উচ্চতা';
$ec_lang['or_head']='<span class="ec-help" title="পানির একক ওজনপ্রতি শক্তি — পানির স্তম্ভের একটি উচ্চতা, চাপ নয়">কার্যকর হেড, h <span class="ec-tip">?</span></span>';
$ec_lang['or_area']='খোলার ক্ষেত্রফল, A';
$ec_lang['or_regime']='অরিফিস ব্যবস্থা পরীক্ষা';
$ec_lang['or_regime_valid']='মুক্ত বহির্গমন';
$ec_lang['or_regime_submerged']='নিমজ্জিত অরিফিস';
$ec_lang['or_regime_submerged_tip']='TWE কেন্দ্রবিন্দুর উপরে — অরিফিস ব্যবস্থা তবুও বৈধ';
$ec_lang['or_regime_warn']='অরিফিস ব্যবস্থার বাইরে';
$ec_lang['or_regime_warn_tip']='উজানের পানির স্তর খোলার ক্রাউনের (শীর্ষ, সর্বোচ্চ ভেতরের বিন্দু) নিচে';
$ec_lang['or_regime_twe_above_hwe']='ইনপুট পরীক্ষা করুন';
$ec_lang['or_regime_twe_above_hwe_tip']='ভাটির পানি (TWE) উজানের পানির (HWE) উপরে';
$ec_lang['or_notes_1_term']='অরিফিস সমীকরণ';
$ec_lang['or_notes_1_def']='Q = C<sub>d</sub> × A × √(2gh)। মুক্ত বহির্গমন: h = HWE − কেন্দ্রবিন্দু। নিমজ্জিত প্রবাহ (ইনভার্টের উপরে TWE): h = HWE − TWE।';
$ec_lang['or_notes_2_term']='অরিফিস ব্যবস্থা';
$ec_lang['or_notes_2_def']='অরিফিস প্রবাহ সমীকরণ প্রযোজ্য হয় যখন উজানের পানির পৃষ্ঠ খোলার ক্রাউনের (শীর্ষের) উপরে থাকে। উজানের পানি ক্রাউনের নিচে থাকলে, ওয়্যার সমীকরণ ব্যবহার করুন।';
$ec_lang['or_notes_3_term']='স্রাব সহগ';
$ec_lang['or_notes_3_def']='তীক্ষ্ণ-প্রান্ত অরিফিসের জন্য C<sub>d</sub> প্রায় 0.60–0.65 পর্যন্ত। গোলাকার বা পুনঃপ্রবেশী ইনলেট ভিন্ন মান ব্যবহার করে। নির্দেশিকার জন্য <a target="_blank" href="https://www.engineeringtoolbox.com/orifice-nozzle-venturi-d_590.html">Engineering Toolbox</a> বা HEC-RAS হাইড্রোলিক রেফারেন্স ম্যানুয়াল দেখুন।';
$ec_lang['or_notes_4_term']='নিমজ্জন';
$ec_lang['or_notes_4_def']='যখন TWE খোলার ইনভার্টের উপরে থাকে, এই ক্যালকুলেটর স্বয়ংক্রিয়ভাবে h = HWE − TWE ব্যবহার করে নিমজ্জিত অরিফিস সমীকরণ প্রয়োগ করে। যখন TWE ইনভার্টে বা তার নিচে থাকে, মুক্ত বহির্গমন ধরে নেওয়া হয় এবং h = HWE − কেন্দ্রবিন্দু।';
// Micro-Hydro Power
$ec_lang['mhp_main_menu']='মাইক্রো-হাইড্রো বিদ্যুৎ';
$ec_lang['mhp_main_title']='বিনামূল্যে অনলাইন মাইক্রো-হাইড্রো বিদ্যুৎ ক্যালকুলেটর';
$ec_lang['mhp_main_desc']='স্বাভাবিক নদীপ্রবাহ (রান-অব-রিভার) মাইক্রো-হাইড্রো বিদ্যুৎ উৎপাদন ক্যালকুলেটর';
$ec_lang['mhp_gross_head']='মোট হেড, H<sub>gross</sub>';
$ec_lang['mhp_diameter']='<span class="ec-help" title="চাপ পাইপ (সরবরাহ পাইপ) ব্যাস">চাপ পাইপ ব্যাস, D <span class="ec-tip">?</span></span>';
$ec_lang['mhp_efficiency']='প্লান্ট দক্ষতা, η (0–1)';
$ec_lang['mhp_vel_check']='বেগ পরীক্ষা';
$ec_lang['mhp_hl_check']='হেড ক্ষতি পরীক্ষা';
$ec_lang['mhp_hnet']='নিট হেড, H<sub>net</sub>';
$ec_lang['mhp_power']='শক্তি আউটপুট, P';
$ec_lang['mhp_annual_kwh']='বার্ষিক শক্তি (P)';
$ec_lang['mhp_vel_low']='বেগ কম; পলি জমা ও বাতাস প্রবেশের ঝুঁকি।';
$ec_lang['mhp_vel_high']='বেগ বেশি; রূপান্তর ক্ষতি, উপলব্ধ শক্তি এবং জল-হাতুড়ির (ওয়াটার হ্যামার) ঝুঁকি পরীক্ষা করুন।';
$ec_lang['mhp_vel_ok_short']='ঠিক আছে';
$ec_lang['mhp_vel_high_short']='বেশি';
$ec_lang['mhp_vel_low_short']='কম';
$ec_lang['mhp_vel_ok_tip']='বেগ চাপ পাইপ নকশার জন্য কার্যকর সীমার মধ্যে রয়েছে।';
$ec_lang['mhp_hl_ok_tip']='হেড ক্ষতি মোট হেডের ১০%-এর কম। এই পাইপের আকারটি অর্থনৈতিক।';
$ec_lang['mhp_hl_warn_tip']='হেড ক্ষতি মোট হেডের ১০%-এর বেশি। একটি বড় পাইপ বিবেচনা করুন।';
$ec_lang['mhp_hl_bad_tip']='হেড ক্ষতি মোট হেডের ২০%-এর বেশি। পাইপের আকার পরিবর্তন করুন।';
$ec_lang['mhp_notes_1_term']='হেড ক্ষতি';
$ec_lang['mhp_notes_1_def']='মোট চাপ পাইপ (সরবরাহ পাইপ) ক্ষতি h<sub>L</sub> = h<sub>f</sub> + h<sub>m</sub>, যেখানে h<sub>f</sub> = f(L/D)(v²/2g) হলো ডার্সি-ওয়েইসবাক ঘর্ষণ ক্ষতি এবং h<sub>m</sub> = k<sub>m</sub>·v²/2g প্রবেশ, বাঁক ও ভালভের ক্ষতি অন্তর্ভুক্ত করে। নিট হেড H<sub>net</sub> = H<sub>gross</sub> − h<sub>L</sub>।';
$ec_lang['mhp_notes_2_term']='বেগ';
$ec_lang['mhp_notes_2_def']='উপলব্ধ পতন ও পাইপ খরচের জন্য বেগ যুক্তিসঙ্গত কিনা তা পরীক্ষা করুন। খুব কম বেগ অতিরিক্ত বড় আকারের ইঙ্গিত দিতে পারে; খুব বেশি বেগ ঘর্ষণ ক্ষতি ও জল-হাতুড়ির (ওয়াটার হ্যামার) ঝুঁকি বাড়াতে পারে।';
$ec_lang['mhp_notes_3_term']='হেড ক্ষতির লক্ষ্যমাত্রা';
$ec_lang['mhp_notes_3_def']='মোট হেডের 10% এর নিচে পেনস্টক (সরবরাহ পাইপ) ক্ষতি সাধারণত অর্থনৈতিক। পাইপ খরচ ও হারানো শক্তির মধ্যে সর্বোত্তম ভারসাম্য প্রায়ই সেসব স্থানে 4–6% এর কাছাকাছি হয় যেখানে বিদ্যুতের দাম বেশি সীমার দিকে থাকে।';
$ec_lang['mhp_notes_6_term']='দক্ষতা';
$ec_lang['mhp_notes_6_def']='মাইক্রো-হাইড্রোতে প্রচলিত Pelton ও ক্রস-ফ্লো টার্বাইনের জন্য সাধারণ প্লান্ট দক্ষতা η সাধারণত 0.70 থেকে 0.85 পর্যন্ত হয়। রক্ষণশীল প্রাথমিক অনুমান হিসেবে 0.75 ব্যবহার করুন।';
$ec_lang['mhp_notes_7_term']='বার্ষিক শক্তি';
$ec_lang['mhp_notes_7_def']='বার্ষিক শক্তি ক্রমাগত পূর্ণ-প্রবাহ পরিচালনার (8760 ঘণ্টা/বছর) অনুমানে গণনা করা হয়। ঋতুভিত্তিক প্রবাহ পরিবর্তন, রক্ষণাবেক্ষণের কারণে বন্ধ থাকা এবং লোড ফ্যাক্টরের কারণে প্রকৃত উৎপাদন কম হবে।';

// Orifice Drain Time
$ec_lang['odt_main_menu']='পুকুর ও ট্যাংক নিষ্কাশন সময়';
$ec_lang['odt_main_title']='বিনামূল্যে অনলাইন পুকুর, বেসিন ও ট্যাংক নিষ্কাশন সময় ক্যালকুলেটর (অরিফিস)';
$ec_lang['odt_main_desc']='পুকুর, বেসিন বা ট্যাংক নিষ্কাশন সময় — অরিফিস আউটলেট, শঙ্কু আয়তন পদ্ধতি';
$ec_lang['odt_h1_elev']='শুরুর জলপৃষ্ঠ উচ্চতা';
$ec_lang['odt_a1']='শুরুর ক্ষেত্রফল, A<sub>1</sub>';
$ec_lang['odt_h2_elev']='শেষ জলপৃষ্ঠ উচ্চতা';
$ec_lang['odt_a0']='অরিফিস স্তরের ক্ষেত্রফল, A<sub>0</sub>';
$ec_lang['odt_a_ending']='<span class="ec-help" title="শঙ্কু মডেল থেকে শেষ উচ্চতায় ইন্টারপোলেট করা">শেষ ক্ষেত্রফল, A<sub>2</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_h2_check']='শেষ উচ্চতা পরীক্ষা';
$ec_lang['odt_h2_ok']='শেষ উচ্চতা অরিফিস ক্রাউনের উপরে';
$ec_lang['odt_h2_warn']='শেষ উচ্চতা অরিফিস ক্রাউনে বা তার নিচে';
$ec_lang['odt_h2_warn_tip']='অরিফিসের ক্রাউন = কেন্দ্রচ্যুতি + D/2';
$ec_lang['odt_d']='<span class="ec-help" title="ব্যাস (গোলাকার) বা উচ্চতা (আয়তাকার)">অরিফিস D <span class="ec-tip">?</span></span>';
$ec_lang['odt_w']='<span class="ec-help" title="শুধুমাত্র আয়তাকার">অরিফিস প্রস্থ, W <span class="ec-tip">?</span></span>';
$ec_lang['odt_t_sec']='নিষ্কাশন সময় (সেকেন্ড)';
$ec_lang['odt_t_min']='নিষ্কাশন সময় (মিনিট)';
$ec_lang['odt_t_hr']='নিষ্কাশন সময় (ঘণ্টা)';
$ec_lang['odt_t_day']='নিষ্কাশন সময় (দিন)';
$ec_lang['odt_notes_1_term']='সূত্র';
$ec_lang['odt_notes_1_def']='t = √H<sub>1</sub> / (C<sub>d</sub> A<sub>or</sub> √(2g)) × (2A<sub>x</sub>/5 + 8√(A<sub>x</sub>A<sub>0</sub>)/15 + 16A<sub>0</sub>/15) হেড H থেকে অরিফিস পর্যন্ত নিষ্কাশন সময় দেয়। নিষ্কাশন সময় = t(H<sub>1</sub>,A<sub>1</sub>,A<sub>0</sub>) − t(H<sub>2</sub>,A<sub>2</sub>,A<sub>0</sub>), যেখানে H<sub>1</sub> = শুরুর উচ্চতা − অরিফিস উচ্চতা, H<sub>2</sub> = শেষ উচ্চতা − অরিফিস উচ্চতা।';
$ec_lang['odt_notes_2_term']='পদ্ধতি';
$ec_lang['odt_notes_2_def']='শঙ্কু আয়তন পদ্ধতি পুকুর বা বেসিনকে প্রাথমিক জলের পৃষ্ঠে A<sub>1</sub> এবং অরিফিস কেন্দ্রচ্যুতি উচ্চতায় A<sub>0</sub> এর মধ্যে একটি শঙ্কু অংশ হিসাবে মডেল করে। A<sub>2</sub>, শেষ উচ্চতায় পুকুর ক্ষেত্রফল, শঙ্কু অংশ মডেল ব্যবহার করে A<sub>1</sub> এবং A<sub>0</sub> থেকে ইন্টারপোলেট করা হয়। শুরু থেকে শেষ উচ্চতা পর্যন্ত নিষ্কাশন সময় H<sub>1</sub> থেকে অরিফিস পর্যন্ত মোট নিষ্কাশন সময় বিয়োগ H<sub>2</sub> থেকে অরিফিস পর্যন্ত অবশিষ্ট নিষ্কাশন সময়ের সমান।';
$ec_lang['odt_h1']='<span class="ec-help" title="শুরুর জলপৃষ্ঠ উচ্চতা বিয়োগ অরিফিস কেন্দ্রচ্যুতি উচ্চতা">শুরুর হেড, H<sub>1</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_q_max']='সর্বোচ্চ প্রবাহ, Q<sub>max</sub>';
$ec_lang['odt_vol']='নিষ্কাশিত আয়তন';
$ec_lang['odt_sketch_start']='শুরু';
$ec_lang['odt_sketch_end']='শেষ';
// Contact us.

// Irrigation
// Drip / Sprinkler Application Rate
$ec_lang['ip_se']='ড্রিপার ব্যবধান, S<sub>e</sub>';
$ec_lang['ip_sl']='ল্যাটারাল ব্যবধান, S<sub>l</sub>';
$ec_lang['ip_n_e']='প্রতি ল্যাটারালে ড্রিপার, n<sub>e</sub>';
$ec_lang['ip_n_l']='প্রতি জোনে ল্যাটারাল, n<sub>l</sub>';
$ec_lang['ip_d']='লক্ষ্য প্রয়োগ গভীরতা, d';
$ec_lang['ip_a_e']='প্রতি ড্রিপারে ক্ষেত্রফল, A<sub>e</sub>';
$ec_lang['ip_pr']='পানি প্রয়োগ হার, PR';
$ec_lang['ip_q_lat']='প্রতি ল্যাটারালে প্রবাহ, Q<sub>lat</sub>';
$ec_lang['ip_q_sys']='জোন প্রবাহ, Q<sub>zone</sub>';
$ec_lang['ip_t_run']='চলমান সময় (ঘণ্টা)';
// Canal Seepage / Conveyance Efficiency. Prefix cs_.
$ec_lang['cs_main_menu']='খাল অনুস্রবণ';
$ec_lang['cs_main_title']='বিনামূল্যে অনলাইন খাল অনুস্রবণ ও পরিবহন দক্ষতা ক্যালকুলেটর';
$ec_lang['cs_main_desc']='খাল অনুস্রবণ ক্ষতি & পরিবহন দক্ষতা — প্রবাহ-প্রবেশ-প্রবাহ-বহির্গমন পদ্ধতি';
$ec_lang['cs_Q_in']='প্রবাহ-প্রবেশ, Q<sub>in</sub>';
$ec_lang['cs_Q_out']='প্রবাহ-বহির্গমন, Q<sub>out</sub>';
$ec_lang['cs_L']='অংশের দৈর্ঘ্য, L';
$ec_lang['cs_Q_loss']='অনুস্রবণ ক্ষতির হার, Q<sub>loss</sub>';
$ec_lang['cs_loss_check']='পরিমাপ যাচাই';
$ec_lang['cs_pct_loss']='হারানো ভগ্নাংশ';
$ec_lang['cs_Ec']='পরিবহন দক্ষতা, E<sub>c</sub>';
$ec_lang['cs_Ec_check']='দক্ষতা মূল্যায়ন';
$ec_lang['cs_Vol_day']='দৈনিক হারানো আয়তন';
$ec_lang['cs_Vol_year']='বার্ষিক হারানো আয়তন';
$ec_lang['cs_Q_loss_per_L']='প্রতি একক দৈর্ঘ্যে ক্ষতি, Q<sub>loss</sub>/L';
$ec_lang['cs_water_value']='পানির মূল্য';
$ec_lang['cs_lining_cost']='আস্তরণ খরচ';
$ec_lang['cs_Ec_target']='<span class="ec-help" title="আস্তরণের পর পরিবহন দক্ষতার লক্ষ্য; ভগ্নাংশ 0–1">আস্তরণ লক্ষ্য, E<sub>c,target</sub> <span class="ec-tip">?</span></span>';
$ec_lang['cs_lining_area']='আস্তরণ ক্ষেত্রফল, L × P<sub>w</sub>';
$ec_lang['cs_annual_value_lost']='বার্ষিক হারানো মূল্য';
$ec_lang['cs_annual_value_recovered']='বার্ষিক পুনরুদ্ধারকৃত মূল্য';
$ec_lang['cs_lining_total_cost']='মোট আস্তরণ খরচ';
$ec_lang['cs_payback_years']='<span class="ec-help" title="সরল পেব্যাক = মোট আস্তরণ খরচ ÷ বার্ষিক পুনরুদ্ধারকৃত মূল্য">পেব্যাক সময়কাল <span class="ec-tip">?</span></span>';
$ec_lang['cs_loss_positive']='Q<sub>in</sub> > Q<sub>out</sub> — অনুস্রবণ শনাক্ত হয়েছে';
$ec_lang['cs_loss_zero']='Q<sub>in</sub> = Q<sub>out</sub> — পরিমাপযোগ্য ক্ষতি নেই';
$ec_lang['cs_loss_negative']='Q<sub>out</sub> > Q<sub>in</sub> — পরিমাপ যাচাই করুন';
$ec_lang['cs_Ec_good']='ভালো — E<sub>c</sub> ≥ 80%';
$ec_lang['cs_Ec_fair']='মোটামুটি — E<sub>c</sub> 60–80%';
$ec_lang['cs_Ec_poor']='খারাপ — E<sub>c</sub> < 60%';
$ec_lang['cs_notes_1_def']='প্রবাহ-প্রবেশ-প্রবাহ-বহির্গমন পদ্ধতি একটি খাল অংশের মাথা ও লেজে প্রবাহ পরিমাপ করে অনুস্রবণ অনুমান করে: Q<sub>loss</sub> = Q<sub>in</sub> − Q<sub>out</sub>। পরিবহন দক্ষতা E<sub>c</sub> = Q<sub>out</sub> / Q<sub>in</sub>। বার্ষিক আয়তন ক্রমাগত পূর্ণ-প্রবাহ পরিচালনা ধরে নেয়; মৌসুমি বা আংশিক-প্রবাহ খালে প্রকৃত ক্ষতি কম হয়।';
$ec_lang['cs_notes_2_term']='দক্ষতা রেটিং';
$ec_lang['cs_notes_2_def']='সাধারণ অরক্ষিত মাটির খাল: E<sub>c</sub> = 60–80%। সুরক্ষিত মাটির খাল: 75–85%। কংক্রিট-আস্তরণযুক্ত খাল: 90–98%। প্রবাহ-প্রবেশের ৩০%-এর বেশি অনুস্রবণ ক্ষতি প্রায়ই আস্তরণ বিনিয়োগকে ন্যায্যতা দেয়। (USBR, FAO)';
$ec_lang['cs_notes_3_term']='আস্তরণ পেব্যাক';
$ec_lang['cs_notes_3_def']='যেকোনো সামঞ্জস্যপূর্ণ মুদ্রায় পানির মূল্য ও আস্তরণ খরচ লিখুন। আস্তরণ ক্ষেত্রফল = অংশের দৈর্ঘ্য × ভেজা পরিধি — পরিমাপকৃত প্রবাহ গভীরতায় খালের প্রস্থচ্ছেদের ভেজা পরিধি (তলার প্রস্থ প্লাস উভয় ভেজা ঢাল)। বার্ষিক পুনরুদ্ধারকৃত মূল্য ধরে নেয় যে আস্তরণযুক্ত খাল ক্রমাগতভাবে লক্ষ্য E<sub>c</sub> অর্জন করে। মৌসুমি খালের ক্ষেত্রে বা আস্তরণ লক্ষ্য দক্ষতায় না পৌঁছালে প্রকৃত পেব্যাক দীর্ঘতর হবে।';
$ec_lang['cs_notes_4_def']='USBR <em>Water Measurement Manual</em>, ৩য় সংস্করণ (2001)। FAO সেচ ও নিষ্কাশন পেপার 57 (1999)।';
// About
$ec_lang['about_main_menu']='সম্পর্কে';
$ec_lang['install_main_menu']='ইনস্টল করুন';
$ec_lang['install_main_title']='EngCalcs ইনস্টল করুন';
$ec_lang['install_main_desc']='অফলাইন ব্যবহারের জন্য আপনার ডিভাইসে যোগ করুন';
$ec_lang['install_intro']='EngCalcs একটি প্রোগ্রেসিভ ওয়েব অ্যাপ (PWA)। একবার ইনস্টল করলে, সব ক্যালকুলেটর সম্পূর্ণ অফলাইনে কাজ করে — কোনো ইন্টারনেট সংযোগের প্রয়োজন হয় না।';
$ec_lang['install_android_heading']='Android (Chrome)';
$ec_lang['install_android_steps_html']='<li>Chrome-এ যেকোনো ক্যালকুলেটর পৃষ্ঠা খুলুন।</li><li>উপরের নেভিগেশন বারে <strong>⬇ ইনস্টল</strong> বোতামে চাপুন, অথবা ব্রাউজার মেনুতে (⋮) চাপুন এবং <strong>হোম স্ক্রিনে যোগ করুন</strong> নির্বাচন করুন।</li><li>প্রদর্শিত প্রম্পটে <strong>ইনস্টল</strong>-এ চাপুন।</li><li>EngCalcs আপনার হোম স্ক্রিনে দেখা যাবে এবং অফলাইনে কাজ করবে।</li>';
$ec_lang['install_now_btn']='⬇ এখনই ইনস্টল করুন';
$ec_lang['install_prompt_unavailable']='ইনস্টল প্রম্পট পাওয়া যাচ্ছে না — এর পরিবর্তে আপনার ব্রাউজার মেনু ব্যবহার করুন।';
$ec_lang['install_ios_heading']='iOS (Safari)';
$ec_lang['install_ios_steps_html']='<li>Safari-তে যেকোনো ক্যালকুলেটর পৃষ্ঠা খুলুন।</li><li><strong>শেয়ার</strong> বোতামে চাপুন (উপরের দিকে তীরচিহ্নযুক্ত বাক্স)।</li><li>নিচে স্ক্রল করুন এবং <strong>Add to Home Screen</strong>-এ চাপুন।</li><li><strong>Add</strong>-এ চাপুন। EngCalcs আপনার হোম স্ক্রিনে দেখা যাবে।</li>';
$ec_lang['install_ios_note']='iOS-এ, ইনস্টল করতে সবসময় শেয়ার মেনু ব্যবহার করতে হয় — এখানে কোনো স্বয়ংক্রিয় ইনস্টল প্রম্পট নেই।';
$ec_lang['install_desktop_heading']='ডেস্কটপ (Chrome / Edge)';
// Edited by TGH 2026-09-07
$ec_lang['install_desktop_steps_html']='<li>যেকোনো ক্যালকুলেটর পৃষ্ঠা খুলুন।</li><li>ব্রাউজারের অ্যাড্রেস বারে <strong>ইনস্টল আইকনে</strong> (⊕ বা কম্পিউটার আইকন) ক্লিক করুন, অথবা ব্রাউজার মেনু খুলে <strong>Install EngCalcs…</strong> নির্বাচন করুন।</li><li><strong>ইনস্টল</strong>-এ ক্লিক করুন। EngCalcs একটি স্বতন্ত্র অ্যাপ উইন্ডো হিসেবে খুলবে।</li>';
$ec_lang['install_firefox_heading']='Firefox / অন্যান্য ব্রাউজার';
$ec_lang['install_firefox_body']='ব্রাউজার কোনো ইনস্টল অপশন না দিলে ক্যালকুলেটরগুলো ব্রাউজারে যথারীতি ব্যবহার করুন। প্রথমবার দেখার পর পেজগুলো অফলাইন ব্যবহারের জন্য স্বয়ংক্রিয়ভাবে ক্যাশ হয়ে যায়। ডেস্কটপে Firefox-এ এটিই সাধারণ ক্ষেত্র।';
$ec_lang['install_cached_heading']='কী কী সংরক্ষিত (ক্যাশ) হয়';
$ec_lang['install_cached_body']='EngCalcs প্রথমবার ইনস্টল করার সময়, সব ক্যালকুলেটর পৃষ্ঠা এবং তাদের সহায়ক ফাইল (স্ক্রিপ্ট, স্টাইল) স্বয়ংক্রিয়ভাবে আপনার ডিভাইসে সংরক্ষিত হয়। এরপর, ইন্টারনেট সংযোগ ছাড়াই সবকিছু কাজ করে। আপনার সর্বশেষ অনলাইন ব্যবহারের ভাষা পছন্দ মনে রাখা হয়।';
$ec_lang['contact_main_menu']='যোগাযোগ';
$ec_lang['about_main_title']='HawsEDC ইঞ্জিনিয়ারিং ক্যালকুলেটর সম্পর্কে';
$ec_lang['about_main_desc']='লক্ষ্য, মুক্ত সফটওয়্যার এবং অবদান';
// Edited by TGH 2026-09-07
$ec_lang['about_body_html']='<h3>লক্ষ্য</h3><p>HawsEDC ইঞ্জিনিয়ারিং ক্যালকুলেটর ২০১০ সাল থেকে অনলাইনে বিনামূল্যে দেওয়া হচ্ছে। এগুলো বিশ্বজুড়ে প্রকৌশলী ও মাঠকর্মীদের সেবার জন্য আছে — বিশেষত যারা পানি-সংকটগ্রস্ত, সীমিত সম্পদের বা অবহেলিত অঞ্চলে কাজ করেন। এই সরঞ্জামগুলো একটি বৃহত্তর মানবিক লক্ষ্যের অংশ: প্রতিটি মানুষকে সবচেয়ে ব্যবহারিক ও কার্যকর উপায়ে জানানো <a target="_blank" href="https://tomsthird.blogspot.com/2026/10/why-engineering-calculator-needs-to.html">যে তারা চিরকাল ভালোবাসার ও লালিত, তাদের ভয় পাওয়ার কিছু নেই, এবং তারা সব কিছু নষ্ট করে ফেলবে না</a>।</p><p>ক্যালকুলেটরগুলো মাধ্যম মাত্র। গন্তব্য একটি কষ্টমুক্ত বিশ্ব।</p><h3>মুক্ত ও ওপেন সোর্স লাইসেন্স</h3><p>সমস্ত কোড <a target="_blank" href="https://www.gnu.org/licenses/gpl-3.0.html">GNU General Public License v3.0 বা পরবর্তী</a> সংস্করণের অধীনে প্রকাশিত — স্বাধীনতার অর্থে মুক্ত। আপনি একই শর্তে কোড ব্যবহার, অধ্যয়ন, পরিবর্তন এবং পুনরায় বিতরণ করতে পারেন।</p><p>যে ওয়েবসাইট এটি পরিবেশন করে তা আজ এবং ২০১০ সাল থেকে বিনামূল্যে দেওয়া হচ্ছে; কোনো দিন যদি তা সম্ভব না হয়, তবু সফটওয়্যারটি চালানোর অধিকার আপনার থাকবে।</p><p>Copyright © 2009–2026 Thomas Gail Haws.</p><h3>সোর্স কোড</h3><p>সম্পূর্ণ সোর্স কোড GitHub-এ সর্বজনীনভাবে পাওয়া যায়:</p><p><a target="_blank" href="https://github.com/hawstom/engcalcs">github.com/hawstom/engcalcs</a></p><p>আপনি সেখানে কোড ব্রাউজ করতে, সমস্যা দাখিল করতে বা রিপোজিটরি ফোর্ক করতে পারেন।</p><h3>অবদান</h3><p>সব ধরনের সাহায্য স্বাগত। <a href="contact.php">Tom Haws-এর সাথে যোগাযোগ করুন</a>।</p><ul><li><strong>অনুবাদ:</strong> ভালো শব্দচয়নের পরামর্শ দিন। কোনো ভাষা উন্নত করুন বা নতুন ভাষা যোগ করুন।</li><li><strong>বাগ রিপোর্ট:</strong> যেকোনো ক্যালকুলেটর পৃষ্ঠায় ফিডব্যাক ফর্ম ব্যবহার করুন, অথবা GitHub-এ একটি ইস্যু দাখিল করুন।</li><li><strong>নতুন ক্যালকুলেটর:</strong> মাঠকর্মী ও সেচ পেশাদারদের সেবাদানকারী হাইড্রোলিক ইঞ্জিনিয়ারিং সরঞ্জামের ধারণা বিশেষভাবে স্বাগত।</li><li><strong>হোস্টিং:</strong> সীমিত সংযোগযুক্ত অঞ্চলের জন্য এই ক্যালকুলেটরগুলোর একটি মিরর চালাতে পারলে, দয়া করে আমার সাথে যোগাযোগ করুন।</li></ul><h3>অফলাইন ব্যবহার</h3><p>অনলাইন থাকা অবস্থায় যেকোনো একটি ক্যালকুলেটর একবার খুলুন, তাহলে অনলাইনে না থাকলেও সবগুলো কাজ করতে থাকবে: আপনার ব্রাউজার চলতে চলতে পুরো সংগ্রহটি জমা করে রাখে। এর কৌশলটি একটি <strong>প্রোগ্রেসিভ ওয়েব অ্যাপ (PWA)</strong>। এরপর সব ক্যালকুলেটর অফলাইনে কাজ করে — ইন্টারনেট সংযোগের প্রয়োজন নেই।</p><p>Android বা iOS-এ, আপনার ডিভাইসে EngCalcs অ্যাপ হিসেবে ইনস্টল করতে আপনার ব্রাউজারের "হোম স্ক্রিনে যোগ করুন" অপশন ব্যবহার করুন। ডেস্কটপে, আপনার ব্রাউজারের অ্যাড্রেস বারে ইনস্টল আইকন খুঁজুন।</p><p>আপনি আপনার ব্রাউজারের "এভাবে সংরক্ষণ করুন…" মেনু ব্যবহার করে এককালীন অফলাইন ব্যবহারের জন্য যেকোনো একক ক্যালকুলেটরও সংরক্ষণ করতে পারেন।</p><h3>যোগাযোগ</h3><p>Tom Haws, হাইড্রোলিক ইঞ্জিনিয়ার এবং এই ক্যালকুলেটরগুলোর প্রতিষ্ঠাতা।<br />যেকোনো ক্যালকুলেটর পৃষ্ঠায় ফিডব্যাক ফর্ম ব্যবহার করুন, অথবা <a target="_blank" href="https://github.com/hawstom/engcalcs">GitHub</a>-এ সোর্স কোড দেখুন।</p>';
$ec_lang['contactSendMessage']='Tom Haws-কে বার্তা পাঠান';
$ec_lang['contactYourName']='আপনার নাম:';
$ec_lang['contactYourEmail']='আপনার ই-মেইল ঠিকানা:';
$ec_lang['contactSubject']='বিষয়:';
$ec_lang['contact_message']='বার্তা:';
$ec_lang['contactSpamPrefix']='পাঁচ যোগ এক সমান';
$ec_lang['contactSpamPostfix']='(ইংরেজিতে বানান করুন। 1=one 2=two 3=three 4=four 5=five 6=six 7=seven +=plus 5+1=6)';
$ec_lang['contactSubmitButton']='বার্তা পাঠান';
$ec_lang['contact_success']='সময় দিয়ে লেখার জন্য আপনাকে ধন্যবাদ।';
// Rock Chute Design (Robinson, Rice & Kadavy 1998). Prefix rc_.
$ec_lang['rc_main_menu']='পাথর-আবৃত খাড়া নালা ডিজাইন (Robinson)';
$ec_lang['rc_main_title']='বিনামূল্যে অনলাইন পাথর-আবৃত খাড়া নালা ডিজাইন ক্যালকুলেটর — Robinson (1998)';
$ec_lang['rc_main_desc']='খাড়া নালার পাথর স্তরের আকার — Robinson, Rice & Kadavy (1998)';
$ec_lang['rc_S0']='খাড়া নালার তলদেশের ঢাল, S<sub>0</sub>';
$ec_lang['rc_qt']='<span class="ec-help" title="খাড়া নালার ইনলেটে একক প্রস্থ প্রতি প্রবাহ। তলদেশের প্রস্থ B ও মোট প্রবাহ Q সহ একটি চ্যানেলের জন্য, q_t = Q / B ব্যবহার করুন।">মোট একক প্রবাহ, q<sub>t</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_np']='পাথরের স্তরের ছিদ্রতা, n<sub>p</sub>';
$ec_lang['rc_sg']='<span class="ec-help" title="পানির সাপেক্ষে ঘনত্ব। সাধারণ চূর্ণ গ্র্যানাইট বা ব্যাসাল্ট ≈ 2.65। Robinson বৈধ সীমা: 2.54 থেকে 2.82।">পাথরের আপেক্ষিক গুরুত্ব, sg <span class="ec-tip">?</span></span>';
$ec_lang['rc_SD']='<span class="ec-help" title="গ্রেডেশনের মানক বিচ্যুতি। একসমান পাথরের জন্য ≈ 1.25। Robinson বৈধ সীমা: 1.15 থেকে 1.47।">গ্রেডেশন SD = D<sub>84.1</sub>/D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_yn']='<span class="ec-help" title="পানি জমা (Hp > yn) কাম্য, কারণ এটি উজানের ক্ষয় কমায়। (USDA)">ইনলেট চ্যানেলে স্বাভাবিক গভীরতা, y<sub>n</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_D50']='<span class="ec-help" title="সমীকরণ 1 (S0 < 0.10) অথবা সমীকরণ 2 (0.10-0.40)। বৈধ সীমা: D50 15-278 mm, S0 0.02-0.40। সীমার বাইরে হলে: বহির্বিস্তারিত (এক্সট্রাপোলেটেড)।">প্রয়োজনীয় মধ্যমা পাথরের আকার, D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_eq_used']='প্রযুক্ত সমীকরণ';
$ec_lang['rc_sg_check']='আপেক্ষিক গুরুত্ব পরীক্ষা';
$ec_lang['rc_SD_check']='গ্রেডেশন SD পরীক্ষা';
$ec_lang['rc_sg_ok']='sg বৈধ সীমার মধ্যে';
$ec_lang['rc_sg_ok_tip']='2.54–2.82 (Robinson)';
$ec_lang['rc_sg_low']='sg Robinson সীমার নিচে';
$ec_lang['rc_sg_high']='sg Robinson সীমার উপরে';
$ec_lang['rc_sg_high_tip']='বৈধ সীমা: 2.54–2.82';
$ec_lang['rc_SD_ok']='SD বৈধ সীমার মধ্যে';
$ec_lang['rc_SD_ok_tip']='1.15–1.47 (Robinson)';
$ec_lang['rc_SD_low']='SD Robinson সীমার নিচে';
$ec_lang['rc_SD_high']='SD Robinson সীমার উপরে';
$ec_lang['rc_SD_high_tip']='বৈধ সীমা: 1.15–1.47';
$ec_lang['rc_layer']='পাথরের স্তর পুরুত্ব (2 × D<sub>50</sub>)';
$ec_lang['rc_crest_radius']='শীর্ষ ক্রেস্ট বক্ররেখার ব্যাসার্ধ (40 × D<sub>50</sub>)';
$ec_lang['rc_crest_length']='শীর্ষ ক্রেস্ট বক্রচাপের দৈর্ঘ্য';
$ec_lang['rc_apron_length']='<span class="ec-help" title="পাথরের স্তরের কাঠামোগত সহায়তার জন্য প্রয়োজনীয়। “আউটলেট রিচ ও ভাটির চ্যানেল প্রতিরোধের ফলে যে ন্যূনতম ভাটির পানিস্তর সৃষ্টি হয়, তা আউটলেট রিচে পাথরের স্তরের স্থিতিশীলতা নিশ্চিত করার জন্য যথেষ্ট।” (Robinson)">আউটলেট এপ্রনের দৈর্ঘ্য (15 × D<sub>50</sub>) <span class="ec-tip">?</span></span>';
$ec_lang['rc_n_chute']='খাড়া নালায় Manning রুক্ষতা, n';
$ec_lang['rc_Vm']='<span class="ec-help" title="q_t-এর যে অংশ পাথরের ছিদ্রের মধ্য দিয়ে প্রবাহিত হয়। অবশিষ্ট q_s পৃষ্ঠের উপর দিয়ে প্রবাহিত হয়। কোণাকার ভাঙা পাথরের জন্য ডিফল্ট np = 0.45।">পাথরের আবরণের মধ্য দিয়ে বেগ, V<sub>m</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_qm']='আবরণের মধ্য দিয়ে একক প্রবাহ, q<sub>m</sub>';
$ec_lang['rc_qs']='পৃষ্ঠ একক প্রবাহ, q<sub>s</sub> (q<sub>t</sub> − q<sub>m</sub>)';
$ec_lang['rc_d']='পাথরের স্তরের পৃষ্ঠের উপরে প্রবাহ গভীরতা, d';
$ec_lang['rc_Hp']='<span class="ec-help" title="পানি জমা (Hp > yn) কাম্য, কারণ এটি উজানের ক্ষয় কমায়। (USDA)">ইনলেট ওয়্যার হেড, H<sub>p</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_ponding_check']='ইনলেট পানি সঞ্চয় পরীক্ষা';
$ec_lang['rc_pond_ok']='H<sub>p</sub> > y<sub>n</sub> — উজানে পানি সঞ্চয়';
$ec_lang['rc_pond_ok_tip']='খাড়া চ্যানেলের ইনলেটের উজানে পানি জমা কাম্য; এটি উজানের ক্ষয় কমায়। (USDA)';
$ec_lang['rc_pond_warn']='H<sub>p</sub> ≤ y<sub>n</sub> — পানি সঞ্চয় নেই — ইনলেটে ক্ষয়ের সম্ভাবনা';
$ec_lang['rc_pond_warn_tip']='খাড়া নালার ইনলেটের উজানে পানি সঞ্চয় নেই; উজানে ক্ষয় হতে পারে। (USDA)';
$ec_lang['rc_eq1']='সমীকরণ 1 (S<sub>0</sub> < 0.10) — মৃদু ঢাল';
$ec_lang['rc_eq2']='সমীকরণ 2 (0.10 ≤ S<sub>0</sub> ≤ 0.40) — খাড়া ঢাল';
$ec_lang['rc_eq_warn_low']='S<sub>0</sub> < 0.02 — Robinson যাচাইকৃত সীমার নিচে';
$ec_lang['rc_eq_warn_high']='S<sub>0</sub> > 0.40 — Robinson যাচাইকৃত সীমার উপরে';
$ec_lang['rc_notes_1_term']='পাথরের আকার নির্ধারণের সমীকরণ';
$ec_lang['rc_notes_1_def']='Robinson, Rice ও Kadavy (1998) চ্যানেল ঢাল ও একক প্রবাহ থেকে মধ্যক পাথর আস্তরণের আকার D<sub>50</sub> নির্ণয়ের জন্য দুটি অভিজ্ঞতামূলক সমীকরণ তৈরি করেছেন। সমীকরণ ১ মৃদু ঢালের জন্য প্রযোজ্য (S<sub>0</sub> < 0.10); সমীকরণ ২ খাড়া ঢালের জন্য প্রযোজ্য (0.10 ≤ S<sub>0</sub> ≤ 0.40)। উভয় সমীকরণেই q<sub>t</sub> m²/s এককে দরকার এবং D<sub>50</sub> mm এককে ফেরত দেয়। যাচাইকৃত পরিসীমা হলো 0.02 ≤ S<sub>0</sub> ≤ 0.40।';
$ec_lang['rc_notes_2_term']='একক প্রবাহ';
$ec_lang['rc_notes_2_def']='q<sub>t</sub> হলো খাড়া নালার ক্রেস্টে মোট একক প্রবাহ (প্রতি একক প্রস্থে মোট প্রবাহ)। তলদেশের প্রস্থ B সহ মোট প্রবাহ Q বহনকারী একটি চ্যানেলের জন্য, q<sub>t</sub> ≈ Q / B আনুমানিক ধরুন, অথবা খাড়া নালার ইনলেটে সংকট-গভীরতা (ক্রিটিক্যাল ডেপথ) শর্ত থেকে এটি গণনা করুন।';
$ec_lang['rc_notes_3_term']='পাথরের আবরণের মধ্য দিয়ে প্রবাহ';
$ec_lang['rc_notes_3_def']='মোট প্রবাহের একটি অংশ পাথরের স্তরের ছিদ্রের মধ্য দিয়ে চলাচল করে (আবরণ প্রবাহ q<sub>m</sub>); অবশিষ্ট অংশ পাথরের পৃষ্ঠের উপর দিয়ে প্রবাহিত হয় (q<sub>s</sub> = q<sub>t</sub> − q<sub>m</sub>)। প্রবাহ গভীরতা d, খাড়া নালার রুক্ষতা n ব্যবহার করে পৃষ্ঠ প্রবাহ q<sub>s</sub>-এর উপর Manning-এর সমীকরণ প্রয়োগ করে গণনা করা হয়। কোণাকার ভাঙা পাথরের জন্য ডিফল্ট ছিদ্রতা n<sub>p</sub> = 0.45 স্বাভাবিক।';
$ec_lang['rc_notes_5_term']='বৈধ পাথরের আকারের সীমা';
$ec_lang['rc_notes_5_def']='সমীকরণগুলো D<sub>50</sub>-এর 15 mm থেকে 278 mm সীমা ব্যবহার করে তৈরি করা হয়েছে। এই সীমার বাইরের ফলাফল বহির্বিস্তারিত (এক্সট্রাপোলেটেড) এবং অতিরিক্ত প্রকৌশল বিচার-বিবেচনার সাথে ব্যবহার করা উচিত।';
$ec_lang['rc_notes_6_term']='আউটলেট এপ্রনের উচ্চতা';
$ec_lang['rc_notes_6_def']='আউটলেট রিচে পাথরের স্তরের শীর্ষের উচ্চতা ভাটির চ্যানেল তলদেশের উচ্চতার সমান বা তার নিচে থাকা উচিত। এর বেশি হলে আউটলেটের পাথর অস্থিতিশীল হবে।';

$ec_lang['rc_notes_7_def']='যখন ইনলেট চ্যানেলের স্বাভাবিক গভীরতা q<sub>t</sub> পার করার জন্য প্রয়োজনীয় ওয়্যার হেড (H<sub>p</sub>)-এর চেয়ে কম হয়, তখন খাড়া নালার ইনলেটের উজানে সীমাবদ্ধ প্রবাহ বা পানি সঞ্চয় ঘটে। এটি সাধারণত গ্রহণযোগ্য — পানি সঞ্চয় বেগ কমায় এবং উজানের ক্ষয় প্রতিরোধ করে। পরীক্ষা করতে: প্রদত্ত q<sub>t</sub> ও ক্রেস্ট প্রস্থের জন্য H<sub>p</sub> নির্ণয় করতে একটি ওয়্যার প্রবাহ ক্যালকুলেটর ব্যবহার করুন এবং তা ইনলেট চ্যানেলের স্বাভাবিক গভীরতার সাথে তুলনা করুন। H<sub>p</sub> স্বাভাবিক গভীরতার চেয়ে বেশি হলে পানি সঞ্চয় ঘটবে।';
$ec_lang['rc_notes_4_term']='তথ্যসূত্র';
$ec_lang['rc_notes_4_def']='Robinson, K.M., Rice, C.E., and Kadavy, K.C. (1998). “<a target="_blank" href="https://www.fs.usda.gov/biology/nsaec/fishxing/fplibrary/Robinson_1998_Design_of_Rock_Chutes.pdf">পাথর-আবৃত খাড়া নালার ডিজাইন</a>.” <em>Transactions of the ASAE</em>, 41(3), 621–626. USDA ARS একই পদ্ধতির উপর ভিত্তি করে একটি <a target="_blank" href="https://data.nal.usda.gov/dataset/rock-chute-design">Excel স্প্রেডশিট</a>ও প্রকাশ করে।';
// Sketch labels
$ec_lang['rc_sketch_filter']          = 'ফিল্টার';
$ec_lang['rc_sketch_top_crest_curve'] = 'শীর্ষ ক্রেস্ট বক্র';
$ec_lang['rc_sketch_outlet_apron']    = 'আউটলেট এপ্রন';
$ec_lang['rc_sketch_radius']          = 'ব্যাসার্ধ';
// Irrigation Pressure Calculator (branch pipe-network pressure/DU estimate). Prefix ip_.
$ec_lang['ip_main_menu']='সেচ চাপ';
$ec_lang['ip_main_title']='বিনামূল্যে অনলাইন সেচ চাপ & বিতরণ সমতা ক্যালকুলেটর';
$ec_lang['ip_main_desc']='পরীক্ষা শাখা চাপ ও সমতা অনুমান';
$ec_lang['ip_h_supply']='সরবরাহ চাপ';
$ec_lang['ip_elev_supply']='সরবরাহ উচ্চতা, z<sub>supply</sub>';
$ec_lang['ip_q_design']='ড্রিপার নকশা প্রবাহ, q<sub>design</sub>';
$ec_lang['ip_h_design']='ড্রিপার নকশা চাপ';
$ec_lang['ip_x']='<span class="ec-help" title="মানক অ-ক্ষতিপূরণকারী ড্রিপারের জন্য 0.5; চাপ-ক্ষতিপূরণকারী ড্রিপারের জন্য 0-এর কাছাকাছি">ড্রিপার নিঃসরণ সূচক, x <span class="ec-tip">?</span></span>';
$ec_lang['ip_reach_table_heading']='পরীক্ষা পথ';
$ec_lang['ip_group_reach']='অংশ';
$ec_lang['ip_group_upstream']='উজান';
$ec_lang['ip_group_downstream']='ভাটি';
$ec_lang['ip_group_loss']='ক্ষতি';
$ec_lang['ip_is_lateral']='<span class="ec-help" title="টিক দেওয়া: এই অংশ পরীক্ষা ল্যাটারালের একটি সেগমেন্ট, যেখান থেকে পৃথক ড্রিপার পানি নেয়। টিক ছাড়া: এই অংশ একটি মেইন, যা শুধু পরীক্ষার পথে নেই এমন ল্যাটারালে প্রবাহ পাঠায়।">ল্যাট. <span class="ec-tip">?</span></span>';
$ec_lang['ip_count']='<span class="ec-help" title="ল্যাটারাল সারি: শুধুমাত্র এই অংশের ড্রিপার। প্রধান লাইন সারি: এই অংশ থেকে শাখা নেওয়া, এই ল্যাটারাল ব্যতীত অন্য ল্যাটারালগুলোর মোট ড্রিপার। পরীক্ষা ল্যাটারাল লাইনে শেষ হওয়া প্রধান লাইনের অংশের জন্য, এতে সেই বিন্দুর পরে প্রধান লাইন বরাবর যেকোনো ল্যাটারাল, বা একই জাংশন শেয়ার করা (যেমন বিপরীত-পাশের ল্যাটারাল) অন্তর্ভুক্ত হয় — তাদের প্রবাহও এই একই অংশ থেকে শাখা নেয়।">ড্রিপার <span class="ec-tip">?</span></span>';
$ec_lang['ip_length']='L';
$ec_lang['ip_diameter']='D';
$ec_lang['ip_roughness']='e';
$ec_lang['ip_elev_ds']='<span class="ec-help" title="এই অংশের ভাটি-প্রান্তের উচ্চতা। অভ্যন্তরীণ সারিতে ঐচ্ছিক (ফাঁকা রাখলে সমতল / উপরের নোডের মতো ডিফল্ট হয়)। শেষ সারিতে আবশ্যক: সেই মান শেষ ড্রিপারের উচ্চতা, যা সরাসরি প্রয়োজনীয় সরবরাহ চাপ নির্ধারণ করে।">ভাটি উচ্চতা <span class="ec-tip">?</span></span>';
$ec_lang['ip_elev_ds_missing_warn']='শেষ ড্রিপারের উচ্চতা (শেষ সারি) ফাঁকা রাখা হয়েছিল এবং সমতল হিসেবে ডিফল্ট হয়েছে — নির্ভুল ফলাফলের জন্য এটি লিখুন';
$ec_lang['ip_press']='চাপ';
$ec_lang['ip_hf']='h<sub>f</sub>';
$ec_lang['ip_hm']='h<sub>m</sub>';
$ec_lang['ip_hl']='<span class="ec-help" title="মোট অংশ ক্ষতি, h_f + h_m">h<sub>L</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_pressure_warn']='নিম্ন/নেতিবাচক চাপ — বায়ুমণ্ডলীয় চাপের নিচের অবস্থা পরীক্ষা করুন';
$ec_lang['ip_pressure_warn_short']='নিম্ন';
$ec_lang['ip_pressure_high']='উচ্চ চাপের স্থানে চাপ হ্রাস প্রয়োজন';
$ec_lang['ip_pressure_high_short']='উচ্চ';
$ec_lang['ip_max_head']='সর্বোচ্চ অনু. পাইপ চাপ';
$ec_lang['ip_max_head_tip']='যেসব লাইনের চাপ এই মান অতিক্রম করে সেগুলো চিহ্নিত করা হয়। উচ্চ-চাপ পরীক্ষা এড়িয়ে যেতে ফাঁকা রাখুন।';
$ec_lang['ip_h_far']='শেষ ড্রিপার চাপ';
$ec_lang['ip_q_supply']='<span class="ec-help" title="শুধুমাত্র মডেল করা পরীক্ষা পথে প্রবেশকারী প্রবাহ — সম্পূর্ণ জোন/সিস্টেমের জন্য, নিচে প্রয়োগ ডিজাইনে Q_zone দেখুন।">পরীক্ষা পথ সরবরাহ প্রবাহ, Q<sub>supply</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_critical']='শেষ ড্রিপার প্রবাহ, q<sub>last</sub>';
$ec_lang['ip_q_avg_lateral']='গড় ড্রিপার প্রবাহ (পরীক্ষা ল্যাটারাল), q<sub>avg</sub>';
$ec_lang['ip_dp_avg']='<span class="ec-help" title="একটি সাধারণ ল্যাটারাল এই পরীক্ষা ল্যাটারালের তুলনায় কতটা বেশি (বা কম) চাপে চলে বলে আপনি অনুমান করেন। পরীক্ষা ল্যাটারালকে ইচ্ছাকৃতভাবে সবচেয়ে খারাপ ক্ষেত্র ধরে নেওয়া হয়, তাই এর নিজস্ব গড় মাঠ-গড়ের একটি অবমূল্যায়ন — 0-এ রেখে দিলে, নিচের সমতা পরীক্ষা ও প্রয়োগ-ডিজাইন সংখ্যাগুলো পরীক্ষা ল্যাটারালের নিজস্ব (সম্ভবত আশাবাদী) গড়কে যথাযথভাবে ব্যবহার করে।">আনু. Δচাপ, গড় বনাম পরীক্ষা ল্যাটারাল <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_avg_field']='<span class="ec-help" title="প্রতিটি ল্যাটারাল সারির চাপে প্লাস উপরে প্রবেশ করা চাপ পার্থক্য যোগ করে q_avg_lateral পুনর্মূল্যায়ন করা হয় — পরীক্ষা ল্যাটারাল প্রতিনিধিত্বমূলক না হয়ে সবচেয়ে খারাপ ক্ষেত্র ধরে নেওয়ার সংশোধনের একটি প্রচেষ্টা। নিচের সমতা পরীক্ষা ও প্রয়োগ-ডিজাইন উভয় অংশে ব্যবহৃত হয়।">আনু. মাঠ-গড় ড্রিপার প্রবাহ, q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_du_estimate']='<span class="ec-help" title="শেষ ড্রিপারের গণিত প্রবাহকে আনুমানিক মাঠ-গড় ড্রিপার প্রবাহ দিয়ে ভাগ করা হয় — এটি প্রমিত নিম্ন-চতুর্থাংশ বিতরণ সমতা (নিম্ন-গ্রুপ গড় ÷ জনসংখ্যার গড়)-এর একটি আনুমানিক রূপ; এটি একটি ছোট মডেলকৃত নমুনা এবং ব্যবহারকারী-অনুমিত সংশোধন থেকে পাওয়া, সম্পূর্ণ-মাঠ পরিসংখ্যানগত নমুনা থেকে নয়। 1 বা তার বেশি মান সম্ভব ও গ্রহণযোগ্য: এর অর্থ শুধু এই যে শেষ ড্রিপারের চাপ আনুমানিক মাঠ-গড়ের সমান বা তার বেশি, তাই অন্য কোনো ড্রিপার সর্বনিম্ন চাপের বিন্দু। এটি হতে পারে কারণ শেষ ড্রিপারটি নিচু জমিতে আছে, অথবা কারণ Δচাপের অনুমান খুব ছোট।">সমতা পরীক্ষা, q<sub>last</sub>/q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_worst_case_warn']='পরীক্ষা ড্রিপারের চাপ ≥ সরবরাহ চাপ। এটি সম্ভবত সবচেয়ে খারাপ ক্ষেত্রের ড্রিপার নয়, অথবা পাইপগুলো ছোট করা যেতে পারে।';
$ec_lang['ip_q_ratio']='<span class="ec-help" title="এটি প্রমিত সমতা পরিমাপের আমাদের আনুমানিক রূপ থেকে ভিন্ন।">শেষ ড্রিপার প্রবাহ ÷ নকশা প্রবাহ, q<sub>last</sub>/q<sub>design</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_no_solution']='কোনো সমাধান নেই: প্রয়োজনীয় সরবরাহ চাপ প্রবেশ করা সরবরাহ চাপকে ছাড়িয়ে যায়। সরবরাহ চাপ বাড়ান, চাহিদা কমান, অথবা বড় পাইপ ব্যবহার করুন।';
$ec_lang['ip_notes_1_def']='শেষ (সবচেয়ে দূরবর্তী) ড্রিপারে চাপ অনুমান করে, তারপর এনার্জি গ্রেড লাইন ধাপে ধাপে সরবরাহের দিকে ফিরিয়ে নিয়ে যায়, অংশ অনুযায়ী অংশ, পথে ঘর্ষণ ও স্থানীয় ক্ষতি যোগ করতে করতে। প্রতিটি নোডে প্রকৃত চাপ জানাতে উচ্চতা ও বেগ হেড বিয়োগ করা হয়। অনুমিত দূর-প্রান্তের চাপ সমন্বয় করা হয় (দ্বিভাজন) যতক্ষণ না গণিত প্রয়োজনীয় সরবরাহ চাপ প্রবেশ করা সরবরাহ চাপের সাথে মেলে — ম্যানিং পাইপ ফ্লো ক্যালকুলেটরের পাইপ-প্রবাহ সমাধানকারী দ্বারা সমাধান করা একই বদ্ধ-লুপ সমস্যা, একটি শাখাযুক্ত নেটওয়ার্কে বিস্তৃত।';
$ec_lang['ip_notes_2_term']='প্রধান বনাম ল্যাটারাল অংশ';
$ec_lang['ip_notes_2_def']='প্রতিটি সারি সরবরাহ থেকে শেষ ড্রিপার পর্যন্ত একক হাইড্রলিকভাবে সবচেয়ে খারাপ পথের (পরীক্ষা পথের) একটি অংশ। একটি প্রধান লাইন অংশ শুধুমাত্র পরীক্ষা পথে নেই এমন ল্যাটারালে প্রবাহ পাঠায়, তাই এর গ্রহণ একটি সরল গুণফল (নকশা প্রবাহ × অংশের মোট ড্রিপার সংখ্যা) — কোনো স্থানীয় চাপ সংবেদনশীলতা নেই। প্রধান লাইন একটি ভাগ করা ট্রাঙ্ক পাইপ, তাই পরীক্ষা ল্যাটারাল লাইনে শেষ হওয়া প্রধান লাইনের অংশে শুধু নিজের প্রান্তবিন্দুর মধ্যবর্তী ল্যাটারালই নয়, বরং সেই বিন্দুর পরে প্রধান লাইন বরাবর যেকোনো ল্যাটারাল, বা একই জাংশন শেয়ার করা (যেমন বিপরীত-পাশের ল্যাটারাল)ও অন্তর্ভুক্ত করতে হবে — তাদের প্রবাহ বিচ্ছিন্ন হওয়ার আগে এই একই অংশের মধ্য দিয়ে যায়, এই টেবিলে অন্য কোথাও দেখা যাক বা না যাক। একটি ল্যাটারাল অংশ পরীক্ষা ল্যাটারালের নিজেরই একটি সেগমেন্ট: ড্রিপার নিঃসরণ প্রকৃত স্থানীয় চাপ থেকে q = k·H<sup>x</sup> দিয়ে গণনা করা হয়, এবং প্রতিটি ড্রিপার পানি গ্রহণ করায় প্রবাহ কমে যাওয়ার হিসাব রাখতে ঘর্ষণ ক্ষতি ক্রিস্টিয়ানসেনের F(n) ফ্যাক্টর দ্বারা হ্রাস করা হয়।';
$ec_lang['ip_notes_3_term']='সীমাবদ্ধতা';
$ec_lang['ip_notes_3_def']='একটি স্থির সরবরাহ চাপ (কোনো পাম্প কার্ভ নেই), শুধুমাত্র একটি পরীক্ষা পথ (সম্পূর্ণ মাঠ নয়), এবং একটি ২-প্যারামিটার ড্রিপার কার্ভ (একটি চাপ-ক্ষতিপূরণকারী ড্রিপার আনুমানিক করতে সূচক 0-এর কাছাকাছি সেট করুন) মডেল করে। দুটি ভিন্ন সমতা অনুপাত রিপোর্ট করা হয়, ইচ্ছাকৃতভাবে আলাদা রাখা হয়: q<sub>last</sub>/q<sub>avg,field</sub> প্রমিত নিম্ন-চতুর্থাংশ বিতরণ সমতা (নিম্ন-গ্রুপ গড় ÷ জনসংখ্যার গড়)-এর একটি আনুমানিক রূপ; কিন্তু এটি প্রমিত সম্পূর্ণ-মাঠ পরিসংখ্যানগত নমুনার পরিবর্তে একটি ছোট মডেলকৃত নমুনা ও ব্যবহারকারী-অনুমিত সংশোধন থেকে পাওয়া। এছাড়া, পরীক্ষা ল্যাটারালকে ইচ্ছাকৃতভাবে সবচেয়ে খারাপ ক্ষেত্র ধরে নেওয়া হয়, তাই এর কাঁচা, অসংশোধিত গড় প্রকৃত মাঠ-গড়কে কম দেখাবে এবং সমতাকে প্রকৃতের চেয়ে ভালো দেখাবে; Δচাপ ইনপুট বিশেষভাবে সেই পক্ষপাত প্রতিরোধ করতে বিদ্যমান। সমতার জন্য 1 বা তার বেশি মান তবুও সম্ভব: এর অর্থ শুধু এই যে শেষ ড্রিপারের চাপ আনুমানিক মাঠ-গড়ের সমান বা তার বেশি, তাই অন্য কোনো ড্রিপার সর্বনিম্ন চাপের বিন্দু। এটি হতে পারে কারণ শেষ ড্রিপারটি নিচু জমিতে আছে, অথবা কারণ Δচাপের অনুমান খুব ছোট। q<sub>last</sub>/q<sub>design</sub> হলো একটি ভিন্ন, অ-সমতা পরীক্ষা যা প্রস্তুতকারকের রেটকৃত প্রবাহের বিপরীতে করা হয় — সামগ্রিকভাবে অতিরিক্ত- বা কম-চাপযুক্ত সিস্টেম শনাক্ত করতে উপযোগী, কিন্তু এটি সমতা সংখ্যার পাশাপাশি পড়ার জন্য একটি পৃথক পরীক্ষা, যেহেতু নকশা/রেটকৃত প্রবাহ সিস্টেমের প্রকৃত গড় পরিচালন চাপ থেকে স্বাধীন।';
$ec_lang['ip_notes_4_def']='Christiansen, J.E. (1942)। “স্প্রিংকলিং দ্বারা সেচ।” California Agricultural Experiment Station Bulletin 670। ASAE/ASABE মাইক্রো-সেচ নকশার মান একই বহু-আউটলেট ঘর্ষণ-ক্ষতি পদ্ধতি ব্যবহার করে।';
$ec_lang['ip_notes_5_term']='প্রয়োগ ডিজাইন';
$ec_lang['ip_notes_5_def']='প্রয়োগ হার এবং সিস্টেম/জোন প্রবাহ আনুমানিক মাঠ-গড় ড্রিপার প্রবাহ ব্যবহার করে (q<sub>avg,field</sub> — পরীক্ষা ল্যাটারালের নিজস্ব গড়, প্রবেশ করা Δচাপের অনুমান দ্বারা সংশোধিত), কোনো অনুমিত হার নয়: PR = q<sub>avg,field</sub> / A<sub>e</sub>, সংশোধিত মডেলকৃত মান দ্বারা চালিত। ব্যবধান এবং সিস্টেম-ব্যাপী ল্যাটারাল/ড্রিপার সংখ্যা এখানে আলাদা ইনপুট কারণ পরীক্ষা পথ শুধুমাত্র একটি সবচেয়ে-খারাপ-ক্ষেত্র শাখা মডেল করে, মাঠের প্রতিটি ল্যাটারাল নয়।';



// --- Branched Pipe Network (bpn_) --- English source ---
$ec_lang['bpn_main_menu']='শাখাযুক্ত পাইপ নেটওয়ার্ক';
$ec_lang['bpn_main_title']='বিনামূল্যে অনলাইন শাখাযুক্ত পাইপ নেটওয়ার্ক চাপ ক্যালকুলেটর (কোনো লুপ নেই)';
$ec_lang['bpn_main_desc']='শাখাযুক্ত (বৃক্ষ-আকৃতির) পাইপ নেটওয়ার্কের প্রবাহ ও চাপ';
// Edited by TGH 2026-09-07
$ec_lang['bpn_h_source_tip']='স্থির সরবরাহ হেড: শূন্য প্রবাহে উৎসের হেড। সরবরাহ উচ্চতার উপরে জলাধার বা ট্যাংকের পানির স্তর, অথবা পাম্পের শাটঅফ হেড। পাম্প বা পরিবর্তনশীল-সরবরাহ কার্ভ নির্ধারণ করতে সরবরাহ বিন্দু 2 ও 3 যোগ করুন; টুলটি ডিজাইন প্রবাহে হেড পড়ে নেয়।';
$ec_lang['bpn_elev_source']='সরবরাহ উচ্চতা';
$ec_lang['bpn_q_total']='মোট প্রবাহ';
$ec_lang['bpn_q_total_tip']='উৎস থেকে নির্গত মোট প্রবাহ (নেটওয়ার্কের সব চাহিদার সমষ্টি)।';
$ec_lang['bpn_p_min']='সর্বনিম্ন চাপ';
$ec_lang['bpn_p_min_tip']='নেটওয়ার্কের যেকোনো স্থানে সর্বনিম্ন ভাটির চাপ; সংকটপূর্ণ সরবরাহ বিন্দু।';
$ec_lang['bpn_method']='ঘর্ষণ পদ্ধতি';
$ec_lang['bpn_method_hw']='Hazen-Williams';
$ec_lang['bpn_method_dw']='Darcy-Weisbach';
$ec_lang['bpn_method_manning']='Manning';
$ec_lang['bpn_line_table_heading']='পাইপ লাইন';
$ec_lang['bpn_id_tip']='এই পাইপ লাইনের নাম। অন্যান্য লাইন উজান কলামে এটির উল্লেখ করে।';
$ec_lang['bpn_upstream']='উজান ID';
// Edited by TGH 2026-09-07
$ec_lang['bpn_upstream_tip']='যে লাইন এটিতে প্রবাহ সরবরাহ করে তার ID। ঠিক উপরের লাইন অনুসরণ করতে (সাধারণ সিরিজ পাইপলাইন) ফাঁকা রাখুন। ভিন্ন লাইন থেকে শাখা বের করতে এখানে একটি ID লিখুন।';
$ec_lang['bpn_roughness_tip']='নির্বাচিত ঘর্ষণ পদ্ধতির জন্য পাইপের রুক্ষতা: Manning n, Hazen-Williams C, অথবা Darcy-Weisbach রুক্ষতার উচ্চতা e (একটি দৈর্ঘ্য)। সাধারণ মসৃণ প্লাস্টিক পাইপ: n প্রায় 0.009, C প্রায় 150, e প্রায় 0.0015 mm।';
$ec_lang['bpn_demand']='চাহিদা';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_tip']='এই লাইনের ভাটি প্রান্তে সরবরাহকৃত নির্দিষ্ট প্রবাহ।';
$ec_lang['bpn_demand_mult']='চাহিদা গুণক';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_mult_tip']='পিক-আওয়ার বা ভবিষ্যৎ বৃদ্ধির জন্য একবারে প্রতিটি লাইনের চাহিদা স্কেল করে। প্রবেশকৃত চাহিদার জন্য 1 ব্যবহার করুন।';
$ec_lang['bpn_elev_down']='ভাটি উচ্চ.';
// Edited by TGH 2026-09-07
$ec_lang['bpn_q_line']='লাইন প্রবাহ';
$ec_lang['bpn_q_line_tip']='এই লাইন দ্বারা বাহিত মোট প্রবাহ: এর নিজস্ব চাহিদা এবং এটি যেসব ভাটির চাহিদা সরবরাহ করে তার সমষ্টি।';
$ec_lang['bpn_p_down']='ভাটি চাপ';
// Edited by TGH 2026-09-07
// Edited by TGH 2026-09-07
$ec_lang['bpn_p_down_tip']='এই লাইনের ভাটি নোডে গেজ চাপ হেড। ঋণাত্মক মান (চিহ্নিত) বায়ুমণ্ডলীয় চাপের নিচের অবস্থা নির্দেশ করে; নকশা পরীক্ষা করুন।';
$ec_lang['bpn_sketch_heading']='নেটওয়ার্ক চিত্র';
$ec_lang['bpn_source_label']='উৎস';
$ec_lang['bpn_line_problem']='এই লাইনটি উৎসের সাথে সংযুক্ত নয়: এটি একটি অজানা উজান ID নির্দেশ করে, নিজেকে নির্দেশ করে, অন্য একটি লাইন ইতিমধ্যে ব্যবহার করা একটি ID পুনরাবৃত্তি করে, অথবা একটি লুপ তৈরি করে। সংযুক্ত নয় এমন লাইনগুলো সমাধান করা হয় না।';
$ec_lang['bpn_bad_id_short']='ভুল ID';


$ec_lang['bpn_pressure_warn']='নিম্ন/নেতিবাচক চাপ; বায়ুমণ্ডলীয় চাপের নিচের অবস্থা পরীক্ষা করুন';
$ec_lang['bpn_pressure_warn_short']='নিম্ন';
$ec_lang['bpn_notes_1_term']='ডিফল্টরূপে সিরিজ, ব্যতিক্রমে শাখা';
// Edited by TGH 2026-09-07
$ec_lang['bpn_notes_1_def']='উজান ID ফাঁকা রাখলে লাইনটি তার ওপরের লাইনকে সিরিজ পাইপলাইন হিসেবে অনুসরণ করে। কোনো উজান লাইন থেকে শাখা বের করতে তার ID লিখুন। ডিফল্ট একটি সিরিজ পাইপলাইন; শাখা লিখলেই কেবল একটি বৃক্ষ গঠিত হয়।';
$ec_lang['bpn_notes_2_term']='শুধুমাত্র শাখাযুক্ত নেটওয়ার্ক, কোনো লুপ নেই';
$ec_lang['bpn_notes_2_def']='প্রতিটি লাইনের ঠিক একটি উজান লাইন থাকে (একটি বৃক্ষ)। এই টুল লুপযুক্ত নেটওয়ার্ক সমাধান করে না; সেগুলোর জন্য পুনরাবৃত্তিমূলক পদ্ধতি (EPANET বা অনুরূপ) প্রয়োজন। নেটওয়ার্কে কোনো লুপ না থাকায় সমাধান সরাসরি ও নির্ভুল।';
$ec_lang['bpn_notes_3_term']='কোনো সক্রিয় চাপ নিয়ন্ত্রণ নেই';
$ec_lang['bpn_notes_3_def']='আপনি একটি নির্দিষ্ট স্থানীয়-ক্ষতি ভালভ (একটি k-মান) যোগ করতে পারেন, কিন্তু চাপ-হ্রাসকারী বা চাপ-স্থিতিশীল ভালভ (PRV/PSV) নয়। তাদের খোলা/বন্ধ অবস্থা প্রবাহ ও চাপের উপর নির্ভর করে, যা পুনরাবৃত্তি প্রয়োজন করবে।';
$ec_lang['bpn_supply2_q']='সরবরাহ প্রবাহ 2';
$ec_lang['bpn_supply2_h']='সরবরাহ হেড 2';
$ec_lang['bpn_supply3_q']='সরবরাহ প্রবাহ 3';
$ec_lang['bpn_supply3_h']='সরবরাহ হেড 3';
$ec_lang['bpn_supply_pt_tip']='ঐচ্ছিক সরবরাহ-কার্ভ বিন্দু 2 ও 3। একটি পাম্প, বা এমন কোনো উৎস যার হেড বেশি সরবরাহ করলে কমে যায়, তা মডেল করতে প্রতিটির জন্য একটি প্রবাহ ও হেড লিখুন; টুলটি ডিজাইন প্রবাহে হেড পড়ে নেয়। উপরের বিন্দু 1 হলো শূন্য প্রবাহে স্থির হেড। স্থির জলাধার হেডের জন্য 2 ও 3 ফাঁকা রাখুন।';
$ec_lang['bpn_h_supply']='সরবরাহ হেড';
$ec_lang['bpn_h_supply_tip']='ডিজাইন প্রবাহে উৎসের হেড, সরবরাহ কার্ভ থেকে পড়া হয়েছে। কার্ভ সমতল হলে (একটি জলাধার) এটি প্রবেশ করা উৎস হেডের সমান।';
$ec_lang['bpn_supply1_h']='স্থির সরবরাহ হেড';
$ec_lang['lpn_main_menu']='পানি সরবরাহ নেটওয়ার্ক';
$ec_lang['lpn_main_title']='EPANET সমাধানকারীসহ বিনামূল্যে অনলাইন পানি সরবরাহ নেটওয়ার্ক মডেলিং';
$ec_lang['lpn_main_desc']='পানি সরবরাহ নেটওয়ার্ক বিশ্লেষণ: একটি লুপযুক্ত পাইপ নেটওয়ার্ক আঁকুন অথবা EPANET ফাইল আমদানি করুন';
$ec_lang['lpn_title_units']='{units} একক';
$ec_lang['lpn_tool_select']='নির্বাচন';
$ec_lang['lpn_tool_add_junction']='সংযোগস্থল';
$ec_lang['lpn_tool_add_reservoir']='জলাধার';
// A TANK is a separate asset from a reservoir (ROADMAP Task 248, 2026-08-14), not a
// reservoir with a level typed into it. A reservoir never runs down; a tank does. A
// steady-state solve cannot tell them apart, which is exactly why the two need different
// names on screen -- the difference is in what happens next, not in this instant.
$ec_lang['lpn_tool_add_tank']='ট্যাংক';
$ec_lang['lpn_tool_add_pipe']='পাইপ';
$ec_lang['lpn_tool_add_pump']='পাম্প';
// A VALVE is a LINK, like a pipe and a pump -- it sits in the line between two nodes, not on a
// node (ROADMAP Task 248 phase 2, 2026-08-14). Four types are offered and the page names each one
// by what it does as well as by the abbreviation an engineer already knows, because the letters
// alone teach nobody and the words alone are longer than a modeller wants to read every time.
$ec_lang['lpn_tool_add_valve']='ভালভ';
$ec_lang['lpn_tool_add_text']='টেক্সট';
// Junction and Pipe (Task 719): Tom's WaterCAD command, a junction, a pipe, a junction, a pipe, until Escape.
$ec_lang['lpn_tool_add_chain']='সংযোগস্থল পাইপ চেইন';
$ec_lang['lpn_tool_vertices']='শীর্ষবিন্দুসমূহ';
// ---- CUSTOMERS: metered demands, lumped at the nearest node (ROADMAP Task 247) ----
// **THE FEATURE IS CALLED CUSTOMER AND NOTHING A PERSON READS SAYS METER** (Tom, 2026-09-18:
// *"This feature's name is Customer"*, and *"we are changing 'Meter' to 'Customer' all over in
// the interface"*). The key names still say meter and that is deliberate: renaming 26 translated
// files buys nothing a reader can see. A Customer is OURS -- EPANET has no such object, so there
// is no industry term to defer to. Everything hydraulic in these strings is EPANET's own word all
// the same -- demand, junction, pipe -- because inventing language an engineer does not recognise
// has been struck here three times. "Station along the pipe" is the survey word for a distance
// measured along a route, which is what it is.
$ec_lang['lpn_tool_add_meter']='গ্রাহক';
$ec_lang['lpn_tool_add_meter_tip']='গ্রাহকের বিন্দু নির্দিষ্ট করুন, তারপর তার সংযোগ: একটি লিংক বা নোড। গ্রাহককে আপনি যে চাহিদা দেন তা সেই লিংকের নিকটতম প্রান্তের নোডে যোগ হয়।';
$ec_lang['lpn_mode_add_meter']='গ্রাহক: গ্রাহক কোথায় তা নির্দিষ্ট করুন, তারপর তাকে সেবা দেয় এমন পাইপ বা নোড নির্বাচন করুন। অথবা বাতিল করতে Esc ব্যবহার করুন।';
$ec_lang['lpn_pane_tab_customers']='গ্রাহক';
// The Shape table (Task 779). Closed is a polygon's closure, not a pipe's or valve's status, so it
// is a key of its own and not lpn_field_closed: many languages use different words for the two.
// Points is the column of the Shape's points, "Shape S1, point 2" in lpn_snap_shape_point.
$ec_lang['lpn_pane_tab_shapes']='চিত্র';
$ec_lang['lpn_pane_shape_closed']='বন্ধ';
$ec_lang['lpn_pane_shape_points']='বিন্দু';
$ec_lang['lpn_customer_heading']='গ্রাহক {id}';
// ROADMAP Task 247. lpn_field_account and lpn_field_account_tip were DELETED 2026-09-19 (Tom:
// "Didn't I say to trash Account number since they can just make a Custom property for that or
// anything else?" and "Since Customer is a pseudo-node, what if we provide existing properties like
// Description and Tag instead of Account number? Then we aren't inventing something, and we incur no
// language debt."). A customer now carries lpn_field_desc and lpn_field_tag, the two identity
// strings every node and link already uses. Do not re-add an account key: a utility that wants a
// field of its own name makes a custom property.
$ec_lang['lpn_field_meter_demand']='প্রতি সংযোগে চাহিদা';
$ec_lang['lpn_field_meter_count']='সংযোগের সংখ্যা';
$ec_lang['lpn_field_meter_total']='মোট চাহিদা';
$ec_lang['lpn_field_meter_total_tip']='নিচে উল্লেখ করা সংযোগস্থলে যোগ হওয়া মোট।';
$ec_lang['lpn_field_meter_pipe']='সংযুক্ত উপাদান';
$ec_lang['lpn_field_meter_pipe_suggest']='নিকটতম উপাদান {id}। এই গ্রাহককে এটির সাথে যুক্ত করতে এখানে এর ID লিখুন।';
// Task 247, Tom, 2026-09-25: a service connected exactly to a node reads as a node, never as a
// pipe at station 0 or 100. Shown in place of lpn_field_meter_pipe/station/offset, never beside
// them (renderCustomerFields()).
$ec_lang['lpn_field_meter_node']='সংযুক্ত';
$ec_lang['lpn_field_meter_node_tip']='এই গ্রাহক যে জাংশনে সংযুক্ত। এর বদলে সেই পাইপ ধরে কোনো স্টেশন থেকে সেবা দিতে সংযোগ বিন্দুটি টেনে সেই পাইপের উপর নিয়ে যান।';
$ec_lang['lpn_meter_pipe_unknown']='এই প্রকল্পে {id} নামে কিছু নেই, তাই গ্রাহককে যেখানে ছিল সেখানেই রাখা হয়েছে।';
// ROADMAP Task 247. A customer's demand follows a pattern exactly as a junction's does, so the
// heading is the junction's own whole label reused and only the tip is new: what it says that the
// junction's does not is that the number the pattern multiplies is the TOTAL, count included.
$ec_lang['lpn_meter_pattern_unknown']='এই প্রকল্পে {id} নামে কোনো প্যাটার্ন নেই, তাই গ্রাহককে যেমন ছিল তেমনই রাখা হয়েছে।';
$ec_lang['lpn_meter_placed']='গ্রাহক {id} যোগ করা হয়েছে। এর বিবরণ ও চাহিদা গ্রাহক সারণিতে লিখুন, অথবা এর বৈশিষ্ট্য বাক্স খুলতে নির্বাচন মোডে এটি নির্বাচন করুন।';
$ec_lang['lpn_field_meter_pipe_tip']='এই গ্রাহকের সংযোগ যে উপাদানের সাথে যুক্ত। এটি বদলাতে এখানে বা গ্রাহক সারণিতে অন্য একটি উপাদানের ID লিখুন, অথবা সংযোগ বিন্দুটি অন্য উপাদানে টেনে আনুন।';
$ec_lang['lpn_field_meter_station']='পাইপ বরাবর অবস্থান (%)';
$ec_lang['lpn_field_meter_station_tip']='পাইপ ধরে সেবা সংযোগ পর্যন্ত দূরত্ব, পাইপের প্রথম নোড থেকে দ্বিতীয় নোড পর্যন্ত পাইপের শতাংশ হিসেবে। 0 এক প্রান্তে এবং 100 অন্য প্রান্তে। পাইপের ওপরের বৃত্তটি পয়েন্টার দিয়ে একই কাজ করে।';
$ec_lang['lpn_field_meter_offset']='পাইপ থেকে অফসেট';
$ec_lang['lpn_field_meter_offset_tip']='পাইপের প্রথম নোড থেকে দ্বিতীয় নোডের দিকে তাকালে পাইপের ডান পাশ ধনাত্মক। এখানে মান লিখলে গ্রাহক মেইনের অন্য পাশে সরে যেতে পারে, এবং এটি সংযোগ লাইনকে সবসময় মেইনের সাথে লম্ব করে।';
$ec_lang['lpn_field_meter_lumped']='নোডে যোগ করা হয়েছে';
$ec_lang['lpn_field_meter_lumped_tip']='নিকটতম নোড; এই গ্রাহকের চাহিদা সেখানে যোগ করা হয়।';
$ec_lang['lpn_node_customers']='গ্রাহকের চাহিদা';
$ec_lang['lpn_node_customers_tip']='এখানে যোগ হওয়া গ্রাহকদের তালিকা, কারণ এটিই তাদের নিকটতম নোড ছিল। গ্রাহকের চাহিদা এখানে তালিকাভুক্ত অন্যান্য চাহিদার অতিরিক্ত। একজন গ্রাহককে মানচিত্রে যেখানে সে আছে সেখানে অথবা গ্রাহক সারণিতে সম্পাদনা করা হয়।';
$ec_lang['lpn_node_customers_sum']='গ্রাহক ({n}) থেকে {total} {unit}';
$ec_lang['lpn_customer_detached']='⚠ এই গ্রাহক কোনো পাইপে সংযুক্ত নয়, তাই এর চাহিদা উত্তরে নেই। এটি মুছে ফেলুন, অথবা একটি পাইপ এঁকে গ্রাহককে তার উপর নিয়ে যান।';
$ec_lang['lpn_customer_fixed_head']='⚠ সেই পাইপের কাছের প্রান্তে একটি স্থির পানির উপরিতল আছে, তাই এই চাহিদা সিমুলেশনকে প্রভাবিত করে না।';
$ec_lang['lpn_customer_node_inactive']='এই গ্রাহক এমন একটি সংযোগস্থলে নির্ধারিত যা এই দৃশ্যকল্পে নিষ্ক্রিয়, তাই এর চাহিদা সমাধানের অংশ নয়।';
$ec_lang['lpn_customer_detached_count']='পাইপে সংযুক্ত নয় এমন গ্রাহক ({n})। তাদের চাহিদা হিসাবে নেওয়া হয়নি।';
$ec_lang['lpn_meter_pick_pipe']='এখন এই গ্রাহককে সেবা দেয় এমন পাইপ বা নোড নির্বাচন করুন। গ্রাহক আপনি যেখানে রেখেছেন সেখানেই থাকে। বাতিল করতে Escape চাপুন।';
$ec_lang['lpn_inp_export_flat_customers']='একটি EPANET ফাইলে কোনো গ্রাহক থাকে না। এই প্রকল্পের গ্রাহকদের ({n}) চাহিদা প্রতিটি গ্রাহক যে সংযোগস্থলে নির্ধারিত সেখানে একটি চাহিদার সারি হিসেবে লেখা হয়, গ্রাহকের ট্যাগ দিয়ে নামকরণ করে। ফাইল গ্রাহককে নিজে রেকর্ড করে না: তার অবস্থান, যে পাইপ তাকে সেবা দেয়, সেই পাইপের কোথায় সংযোগ লাগে, বা সে কতগুলো সংযোগের প্রতিনিধিত্ব করে। সেই তথ্য প্রকল্পে থাকে; তা রাখতে প্রকল্প ফাইল সংরক্ষণ করুন।';

$ec_lang['lpn_area_hint_window_start']='উইন্ডোর এক কোণ নির্দিষ্ট করুন।';
$ec_lang['lpn_area_hint_window_go']='শেষ করতে বিপরীত কোণ নির্দিষ্ট করুন।';
$ec_lang['lpn_area_hint_lasso_start']='রূপরেখা শুরু করতে একটি বিন্দু নির্দিষ্ট করুন।';
$ec_lang['lpn_area_hint_lasso_go']='রূপরেখা আঁকতে সরান। শেষ করতে শেষ বিন্দু নির্দিষ্ট করুন।';
$ec_lang['lpn_area_hint_polygon_start']='বহুভুজ এলাকার প্রথম কোণ নির্দিষ্ট করুন। শেষ করতে ডাবল-ক্লিক করুন।';
$ec_lang['lpn_area_hint_polygon_go']='প্রতিটি কোণ নির্দিষ্ট করুন। শেষ করতে শেষ কোণে ডাবল-ক্লিক করুন।';
// Tom, 2026-09-08, his own sentence: *"Hold Shift during selection to preserve the existing
// selection set and toggle (add/remove) affected assets."* Reworded so "toggle" needs no gloss.
$ec_lang['lpn_area_hint_shift']='নির্বাচন করার সময় Shift চেপে ধরে রাখলে আগের নির্বাচন বজায় থাকে, এবং আপনি যা নির্বাচন করেন তা যোগ বা বাদ (টগল) হয়।';
// On a finger a window or a lasso is press, drag, lift (Tom, 2026-09-08); the polygon keeps its
// taps and its own two sentences above.
$ec_lang['lpn_area_hint_touch_start']='মানচিত্রের উপর চাপ দিন এবং আপনি যা চান তার চারপাশে টেনে আনুন, তারপর ছেড়ে দিন।';
$ec_lang['lpn_area_hint_touch_go']='আপনি যা চান তার চারপাশে টেনে আনুন, তারপর শেষ করতে ছেড়ে দিন।';
// The bubble's own dismissal (Tom, 2026-09-08: *"we better make the area help bubble
// dismissable with a 'Show this' checkbox"*). His words, unchanged. The way back is the
// Settings row below, because a checkbox that hides the box it sits in cannot undo itself.
$ec_lang['lpn_area_hint_show']='এটি দেখান';
$ec_lang['lpn_multi_title']='{n}টি নির্বাচিত';
$ec_lang['lpn_multi_varies']='বিভিন্ন';
$ec_lang['lpn_multi_applied']='{n}-এ {prop} নির্ধারণ করা হয়েছে।';
$ec_lang['lpn_multi_no_fields']='এগুলোর এমন কিছু নেই যা এখানে একসাথে নির্ধারণ করা যায়।';
$ec_lang['lpn_pane_pasted']='পেস্ট করা ঘর ({n})। যে ঘর পরিবর্তিত হয়নি ({skipped})।';
// Added after "This network has none of these yet." on an empty table, which is where a paste lands.
$ec_lang['lpn_pane_paste_here']='সারি যোগ করতে এই এলাকা নির্বাচন করুন এবং স্প্রেডশিট থেকে সারি পেস্ট করুন।';
// Asked before a paste as plain text (Ctrl+Shift+V, the one paste that can change IDs) would change the ID of {n} rows
// that already exist; the buttons are Paste and Cancel. Tom asked it to say what will happen (2026-12-21).
$ec_lang['lpn_pane_paste_ids_differ']='এই পেস্ট যে ID বদলাবে ({n})। সেই সারিগুলোর নাম বদলাতে পেস্ট-এ ক্লিক করুন। কিছু না বদলাতে বাতিল-এ ক্লিক করুন।';
// A paste that would add rows is refused whole when any row fails. {reasons} is one or more of the
// Row sentences below, each naming the row of the pasted block, counted from 1.
$ec_lang['lpn_pane_paste_refused']='কিছুই পেস্ট করা হয়নি। {reasons}';
$ec_lang['lpn_pane_paste_more']='সমস্যাযুক্ত যেসব সারি এখানে দেখানো হয়নি: {n}টি।';
$ec_lang['lpn_pane_paste_no_id']='সারি {row}: একটি নতুন সারির একটি ID প্রয়োজন।';
$ec_lang['lpn_pane_paste_bad_id']='সারি {row}: ID {id}-তে একটি স্পেস বা উদ্ধৃতি চিহ্ন আছে।';
$ec_lang['lpn_pane_paste_id_taken']='সারি {row}: ID {id} ইতিমধ্যে ব্যবহৃত হচ্ছে।';
$ec_lang['lpn_pane_paste_id_twice']='সারি {row}: ID {id} এই পেস্টে দুইবার ব্যবহৃত হয়েছে।';
// {first} and {second} are the project's two coordinate names, such as Latitude and Longitude.
$ec_lang['lpn_pane_paste_no_position']='সারি {row}: একটি নতুন নোডের {first} ও {second} উভয়ই প্রয়োজন।';
$ec_lang['lpn_pane_paste_no_ends']='সারি {row}: একটি নতুন লিংকের একটি From নোড ও একটি To নোড প্রয়োজন।';
$ec_lang['lpn_pane_paste_no_node']='সারি {row}: নোড {id} এখনও নেই। প্রথমে আপনার নোড পেস্ট করুন, তারপর আপনার লিংক।';
$ec_lang['lpn_pane_paste_same_ends']='সারি {row}: From ও To একই নোড।';
// {text} is what was pasted and {col} is the column heading, with its unit, such as Diameter (in).
$ec_lang['lpn_pane_paste_bad_cell']='সারি {row}: {text} একটি বৈধ {col} নয়।';
// A new Text's position, the same rule paste-creates-rows gives a new node ({first}/{second} are
// the project's two coordinate names).
$ec_lang['lpn_pane_paste_text_no_position']='সারি {row}: একটি নতুন টেক্সটের {first} ও {second} উভয়ই প্রয়োজন।';
// {id} is what the Text table's own Attached to cell named.
$ec_lang['lpn_pane_paste_no_anchor']='সারি {row}: {id} এই নেটওয়ার্কে এখনও কোনো নোড বা পাইপ নয়। প্রথমে এটি পেস্ট করুন, তারপর এই টেক্সট।';
$ec_lang['lpn_pane_paste_customer_no_position']='সারি {row}: একটি নতুন গ্রাহকের {first} ও {second} উভয়ই প্রয়োজন।';
$ec_lang['lpn_pane_paste_shape_no_points']='সারি {row}: একটি নতুন চিত্রের জন্য এর বিন্দুগুলো প্রয়োজন।';
// {pair} is the Points heading's own pair in this project's axis words: X/Y, N/E or Lat/Lon.
$ec_lang['lpn_pane_paste_shape_bad_points']='সারি {row}: {text} বিন্দুর তালিকা নয়। প্রতিটি বিন্দু {pair} আকারে লিখুন, দশমিক চিহ্ন হিসেবে বিন্দু (.) ব্যবহার করে, এবং বিন্দুগুলো | দিয়ে আলাদা করুন।';
$ec_lang['lpn_pane_paste_shape_closed_few']='সারি {row}: একটি বন্ধ চিত্রের জন্য কমপক্ষে তিনটি বিন্দু প্রয়োজন।';
$ec_lang['lpn_pane_paste_no_customer_ref']='সারি {row}: একটি নতুন গ্রাহকের একটি সংযুক্ত পাইপ বা নোড প্রয়োজন।';
$ec_lang['lpn_pane_paste_no_pipe']='সারি {row}: পাইপ {id} এখনও নেই। প্রথমে আপনার পাইপ পেস্ট করুন, তারপর আপনার গ্রাহক।';
$ec_lang['lpn_pane_paste_no_customer_node']='সারি {row}: নোড {id} এখনও নেই। প্রথমে আপনার সংযোগস্থল পেস্ট করুন, তারপর আপনার গ্রাহক।';
$ec_lang['lpn_pane_paste_customer_node_no_pipe']='সারি {row}: নোড {id}-তে গ্রাহক সংযুক্ত করার মতো কোনো পাইপ নেই।';
$ec_lang['lpn_pane_filled']='নিচে পূরণ করা ঘর ({n})। যে ঘর পরিবর্তিত হয়নি ({skipped})।';
$ec_lang['lpn_pane_filldown']='নিচে পূরণ করুন';
$ec_lang['lpn_pane_delete_element']='উপাদান মুছুন';
$ec_lang['lpn_pane_delete_elements']='উপাদানগুলো মুছুন';
$ec_lang['lpn_pane_fill_none']='এই নির্বাচনে নিচে পূরণ করার মতো কিছু নেই।';
$ec_lang['lpn_pane_ctrlenter_filled']='পূরণ করা ঘর ({n})। যে ঘর পরিবর্তিত হয়নি ({skipped})।';
$ec_lang['lpn_pane_hide_col']='এই কলাম লুকান';
$ec_lang['lpn_pane_hide_cols']='এই কলামগুলো লুকান';
$ec_lang['lpn_pane_show_all_cols']='সব কলাম দেখান';
$ec_lang['lpn_pane_sort_asc']='ঊর্ধ্বক্রমে সাজান';
$ec_lang['lpn_pane_sort_desc']='অধঃক্রমে সাজান';
$ec_lang['lpn_pane_manage_cols']='কলাম পরিচালনা করুন…';
$ec_lang['lpn_pane_manage_cols_title']='কলাম পরিচালনা করুন';
$ec_lang['lpn_pane_manage_cols_show']='দেখান';
$ec_lang['lpn_pane_manage_cols_up']='উপরে সরান';
$ec_lang['lpn_pane_manage_cols_down']='নিচে সরান';
$ec_lang['lpn_pane_manage_cols_top']='শুরুতে সরান';
$ec_lang['lpn_pane_manage_cols_bottom']='শেষে সরান';
$ec_lang['lpn_pane_manage_cols_width']='প্রস্থ (em)';
$ec_lang['lpn_pane_width_tip']='কলামের প্রস্থ এই ব্রাউজারে সংরক্ষিত হয়, প্রকল্পে নয়। ডিফল্ট প্রস্থ ফিরিয়ে আনতে কলামের বিভাজকে ডাবল-ক্লিক করুন।';
$ec_lang['lpn_pane_colmenu_tip']='কলাম লুকান বা পরিচালনা করুন';
$ec_lang['lpn_tool_area_window']='একটি উইন্ডো নির্বাচন করুন';
$ec_lang['lpn_tool_area_lasso']='একটি লাসো নির্বাচন করুন';
$ec_lang['lpn_tool_area_polygon']='একটি বহুভুজ নির্বাচন করুন';
$ec_lang['lpn_tool_delete']='মুছুন';
$ec_lang['lpn_tool_zoom_extent']='সম্পূর্ণ অঙ্কন দেখান';
$ec_lang['lpn_tool_zoom_selection']='নির্বাচিতে জুম করুন';
$ec_lang['lpn_tool_zoom_window']='জুম উইন্ডো';
$ec_lang['lpn_zoom_in']='জুম ইন';
$ec_lang['lpn_zoom_out']='জুম আউট';
$ec_lang['lpn_field_text_bold']='বোল্ড টেক্সট';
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
$ec_lang['lpn_field_text_anchor']='সংযুক্ত';
$ec_lang['lpn_field_text_align']='অনুভূমিক প্রান্তিককরণ';
$ec_lang['lpn_field_text_align_left']='বামে';
$ec_lang['lpn_field_text_align_center']='মাঝে';
$ec_lang['lpn_field_text_align_right']='ডানে';
$ec_lang['lpn_field_text_valign']='উল্লম্ব প্রান্তিককরণ';
$ec_lang['lpn_field_text_valign_top']='উপরে';
$ec_lang['lpn_field_text_valign_middle']='মাঝে';
$ec_lang['lpn_field_text_valign_bottom']='নিচে';
$ec_lang['lpn_field_text_rotation']='কোণ (ডিগ্রি)';
$ec_lang['lpn_field_text_match_pipe']='নিকটতম লিংকের কোণে ঘুরে যান';
$ec_lang['lpn_field_text_flip']='180° ঘোরান';
// A Text object may follow a junction, reservoir or tank, or a station along a pipe, pump or
// valve (Task 502). This row names what it is following. OUR VOCABULARY: the element is a Text.
$ec_lang['lpn_field_text_attached']='যার সাথে যুক্ত';
// **THE TIP CARRIES THE MISSING ROWS** (Tom, 2026-09-08: *"in its properties, there are no
// alignment selectors. An old text does have alignment selectors."*). A Text placed near a node or
// a pipe follows it, and an attached Text is not offered the two alignment rows (his own 2026-08-18
// ruling: the leader decides). Nothing said so, so two Texts that look alike offered different
// controls; this row already states the attachment, so it is where the consequence belongs.
$ec_lang['lpn_field_text_attached_tip']='এই টেক্সটটি একটি উপাদানের এত কাছে বসানো হয়েছিল যে এটি সেটিকে অনুসরণ করে, তাই এটি সেই উপাদানের সাথে সরে যায় এবং এর একটি লিডার থাকে। লিডারযুক্ত টেক্সট তার অনুভূমিক ও উল্লম্ব প্রান্তিককরণ যে পাশে বসে আছে তা থেকেই নেয়, তাই যুক্ত থাকা অবস্থায় ওই দুটি সারি দেখানো হয় না।';
// **A JUNCTION'S OWN EMITTER, THE ROW THAT WAS MISSING** (Task 191; Tom, 2026-09-08: *"emitter
// coeff. ... should be under Node properties."*). EPANET states the coefficient per junction and
// the exponent once for the whole model, which is why only the second had a control.
// runtime: units appended -- the page writes the flow and pressure unit tokens after the label, so
// the value names no unit itself.
$ec_lang['lpn_field_emitter']='ড্রিপার সহগ';
$ec_lang['lpn_field_emitter_tip']='চাপের উপর নির্ভরশীল একটি অতিরিক্ত বহিঃপ্রবাহ, একটি স্প্রিংকলার, একটি খোলা আউটলেট বা একটি মডেল করা লিকের জন্য। এটি যে প্রবাহ ছাড়ে তা এই সহগ গুণ চাপকে ড্রিপার সূচকের ঘাতে উন্নীত করলে যা পাওয়া যায়, যা Settings, Calculation, Hydraulics-এর অধীনে পুরো নেটওয়ার্কের জন্য একবার নির্ধারণ করা হয়। সাধারণ জাংশনে এটি খালি রাখুন।';
$ec_lang['lpn_field_elev']='উচ্চতা';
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
$ec_lang['lpn_field_head']='হেড';
// 'head' is a documented trap term in glossary.json (anatomical head; pressure). The tip says
// outright that it is a height and not a pressure, which is the exact confusion the glossary's
// avoid list guards against.
$ec_lang['lpn_field_head_tip']='জলাধারে পানির উপরিতলের স্তর, উচ্চতা হিসেবে পরিমাপ করা হয়, চাপ হিসেবে নয়। খালি রাখলে পানির উপরিতল জলাধারের উচ্চতায় বসবে।';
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
$ec_lang['lpn_field_tank_base_elev']='তলার উচ্চতা';
$ec_lang['lpn_field_tank_base_elev_tip']='ট্যাংকের তলার উচ্চতা, যা থেকে পানির গভীরতা ও আয়তন পরিমাপ করা হয়। ফাঁকা রাখলে তলা ভূমির উচ্চতায় থাকে।';
$ec_lang['lpn_tank_ground_elev_tip']='ট্যাংকের স্থানের ভূমির উচ্চতা। সংযোগস্থলের মতোই ট্যাংকের চাপ এখান থেকে পরিমাপ করা হয়।';
$ec_lang['lpn_field_tank_level']='প্রাথমিক গভীরতা';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_level_tip']='ট্যাংকে দাঁড়িয়ে থাকা পানির গভীরতা, ট্যাংকের তলা থেকে উপরের দিকে পরিমাপ করা। পানির উপরিতল হলো ট্যাংকের তলার উচ্চতা যোগ এই গভীরতা।';
$ec_lang['lpn_field_tank_minlevel']='সর্বনিম্ন পানির গভীরতা';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_minlevel_tip']='যে পানির গভীরতায় ট্যাংকটিকে খালি ধরা হয়, ট্যাংকের তলা থেকে উপরের দিকে পরিমাপ করা।';
$ec_lang['lpn_field_tank_maxlevel']='সর্বোচ্চ পানির গভীরতা';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_maxlevel_tip']='যে পানির গভীরতায় ট্যাংকটি পূর্ণ ধরা হয়, ট্যাংকের তলা থেকে উপরের দিকে পরিমাপ করা।';
$ec_lang['lpn_field_tank_diameter']='ট্যাংকের ব্যাস';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_diameter_tip']='ট্যাংকের এক পাশ থেকে অন্য পাশ পর্যন্ত প্রস্থ। এটি উচ্চতার এককে পরিমাপ করা হয়, পাইপের ব্যাসের এককে নয়। এটি নির্ধারণ করে একটি নির্দিষ্ট গভীরতায় কতটা পানি ধরে।';
// 'head' is a documented trap term in glossary.json. This tip names it as a level, which is the
// same guard lpn_field_head_tip carries for the reservoir.
// Edited by TGH 2026-09-07
$ec_lang['lpn_tank_head_tip']='ট্যাংকে পানির উপরিতলের উচ্চতা: ট্যাংকের তলার উচ্চতা যোগ পানির গভীরতা।';
$ec_lang['lpn_close']='বন্ধ করুন';
// The corner buttons beside every standing box's X (Task 441). Each is an icon-only button, so the
// value is its name: the hover tip and the screen reader's label at once. Auto-hide is a toggle and
// says its state through aria-pressed, so one wording serves both states (AutoCAD's own word).
$ec_lang['lpn_dock_left']='মানচিত্রের বামে ডক করুন';
$ec_lang['lpn_dock_right']='মানচিত্রের ডানে ডক করুন';
$ec_lang['lpn_dock_float']='ভাসমান';
$ec_lang['lpn_dock_autohide']='স্বয়ংক্রিয়ভাবে লুকান';
// The property popup's own name, in its drag bar (Tom, 2026-09-08: *"maybe the right title is
// 'Properties'"*). It names the BOX, not the element in it: lpn_popup_title below the bar carries
// the element's id and its rename box, and the two are read one under the other.
$ec_lang['lpn_popup_boxtitle']='বৈশিষ্ট্যসমূহ';
// What a docked Properties box says while nothing is selected: it stays in its dock (Tom, 2026-10-07).
$ec_lang['lpn_popup_none']='কিছু নির্বাচিত নেই। এর বৈশিষ্ট্য দেখতে মানচিত্রে একটি উপাদান নির্বাচন করুন।';
$ec_lang['lpn_empty_hint']='একটি উদাহরণ খুলতে ফাইল, নতুন প্রকল্প ব্যবহার করুন। অথবা টুলবার থেকে একটি জলাধার, জাংশন এবং পাইপ যোগ করে শুরু করুন।';
// ROADMAP Task 647, Tom 2026-09-13: a project with elements, none of which the current view can
// see, reads exactly like a lost project unless something says otherwise. Shown in a centred
// overlay on the map (see #lpn_offscreen_notice in Looped-Network.php), paired with a "Zoom to
// fit" button that reuses lpn_tool_zoom_extent rather than a second copy of that string.
$ec_lang['lpn_offscreen_intact']='আপনার নেটওয়ার্ক অক্ষত আছে।';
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
$ec_lang['lpn_examples_welcome']='EPANET সমাধানকারী দিয়ে পানি সরবরাহ নেটওয়ার্ক মডেলিংয়ে স্বাগতম';
$ec_lang['lpn_examples_heading']='একটি উদাহরণের অনুলিপি খুলুন';
$ec_lang['lpn_examples_sub']='প্রতিটি উদাহরণ একটি অনুলিপি হিসেবে খোলে। এটি সম্পাদনা ও সংরক্ষণ করুন, অথবা আবার শুরু করতে একটি নতুন অনুলিপি খুলুন।';
$ec_lang['lpn_examples_open']='খুলুন';
$ec_lang['lpn_examples_menu']='উদাহরণ খুলুন…';
$ec_lang['lpn_examples_blank']='অথবা একটি খালি মানচিত্র দিয়ে শুরু করুন';
// The SAME exit, worded for the other way in, is lpn_close (Task 699 merged its own 'Close' key
// into it). Opened from File the user already has work on screen, so "start with a blank map"
// reads as "discard it" and they do not dare press the only button that leaves (Tom, 2026-08-17:
// "I can't back out of the gallery... I am forced to open an example"). Closing never touches a
// project either way.
$ec_lang['lpn_examples_size']='নোড: {nodes}, লিংক: {links}';
$ec_lang['lpn_examples_failed']='উদাহরণগুলো লোড করা যায়নি। অঙ্কন শুরু করতে ফাইল, নতুন প্রকল্প ব্যবহার করুন।';
$ec_lang['lpn_examples_loading']='উদাহরণ লোড হচ্ছে…';
// Two new Help rows (Tom, 2026-08-14). "Fix something" is a VERB, which is the point: it invites
// the small correction people actually send -- a wrong word, a bad number -- rather than sounding
// like a request for money or code, which is what "Contribute" reads as to most visitors. It opens
// contact.php, the same place the old page-bottom invitation went.
$ec_lang['lpn_help_fix']='কিছু ঠিক করুন';
$ec_lang['lpn_help_notes']='এই পৃষ্ঠা সম্পর্কে নোট';
$ec_lang['lpn_guide_about_heading']='এই ক্যালকুলেটর সম্পর্কে';
$ec_lang['lpn_guide_group_from']='{menu} থেকে';
$ec_lang['lpn_guide_menu_named']='{menu} মেনু';
// **THE NEW BOX, TASK 745** (Tom, 2026-09-29: reorganize Help into three groups, with a new
// "Tables and Hotkeys" box gathering all table help and all keyboard shortcuts). One key names
// both the Help row and the box's own title bar, the same pattern lpn_help_notes already carries
// for the Notes box.
$ec_lang['lpn_help_hotkeys']='টেবিল ও হটকি';
// **THE USER GUIDE** (Tom, 2026-10-06: "Maybe items 2 and 3 combined into a simple User Manual or
// whatever the 2026 thing is?"; Ida's design). Names both the Help row and the box's title bar. It
// replaces lpn_help_hotkeys and the Help > Toolbar fly-out (lpn_help_icons, which still heads the
// box's Toolbar section).
$ec_lang['lpn_help_manual']='নির্দেশিকা';
// The Guide's contents rail, its search, its Boxes section and the "?" in every box's title bar.
$ec_lang['lpn_guide_contents']='সূচিপত্র';
$ec_lang['lpn_guide_rail_hide']='সূচিপত্র লুকান';
$ec_lang['lpn_guide_rail_show']='সূচিপত্র দেখান';
$ec_lang['lpn_guide_search']='নির্দেশিকায় অনুসন্ধান করুন';
$ec_lang['lpn_guide_boxes_heading']='বাক্স';
$ec_lang['lpn_guide_boxes_intro']='প্রতিটি বাক্স সরানো, আকার বদলানো, মানচিত্রের বামে বা ডানে ডক করা, অথবা বন্ধ করা যায়। বাক্সের টাইটেল বারের ? সেই বাক্সের সহায়তা খোলে।';
// Tom's own wording, 2026-10-07 (his typo "to not" corrected). Below lpn_guide_boxes_intro.
$ec_lang['lpn_guide_boxes_autohide']='পয়েন্টার সরে গেলে ফোকাসহীন একটি বাক্স অল্প বিলম্বের পর লুকিয়ে যায়। ফোকাসযুক্ত একটি বাক্স লুকায় যখন আপনি এর বাইরে ক্লিক করেন, Esc চাপেন, অথবা পয়েন্টার অন্যত্র থাকা অবস্থায় Tab দিয়ে এর বাইরে যান।';
$ec_lang['lpn_guide_box_help']='এই বাক্সের সহায়তা';
// A Boxes entry whose box shares its name with a section of the Guide ("Screenshot"), in the Guide
// only, so its Contents list does not show one word twice. Keep {box} as it is.
$ec_lang['lpn_guide_box_named']='{box} বাক্স';
// Above the Toolbar rows, shown only while some are dimmed (on a phone, or Calculate while
// Recalculate automatically is on): a grey name otherwise reads as a disabled button.
$ec_lang['lpn_guide_dimmed']='ধূসর করা একটি নাম এমন একটি বোতাম, যা এখন টুলবারে লুকানো আছে।';
// One entry in the Guide's Boxes section for each box, shown by the "?" in its title bar. Fire flow,
// Critical assets, and Demand scaling carry theirs in lpn_ff_intro and the keys that follow it.
$ec_lang['lpn_guide_text_popup']='নির্বাচিত উপাদানের, অথবা একাধিক নির্বাচিত উপাদানের, বৈশিষ্ট্য দেখায়। বাক্সটি নির্বাচনের পাশে, অথবা সর্বশেষ যেখানে সরানো হয়েছিল সেখানে খোলে। সম্পাদিত একটি মান তৎক্ষণাৎ নেটওয়ার্ক বদলায়, এবং উপাদানের মানচিত্র লেবেল ও সারণি প্যানেল তার সাথে হালনাগাদ হয়। গণনা করা ফলাফল শুধু পড়ার সারি হিসেবে দেখানো হয় এবং সম্পাদনা করা যায় না।';
$ec_lang['lpn_guide_text_find_popup']='একটি শর্ত পূরণকারী উপাদান খুঁজে বের করে, যেমন 8 in.-এর চেয়ে ছোট প্রতিটি পাইপ বা 40 psi-এর নিচের প্রতিটি সংযোগস্থল, এবং সবগুলোর একটি বৈশিষ্ট্য এক ক্রিয়ায় বদলাতে পারে। সমাধানের আগে মডেল যাচাই করতে (অনুপস্থিত উচ্চতা, ভুল এককে লেখা ব্যাস), সমাধানের পরে সমস্যার স্থানগুলো তালিকাভুক্ত করতে (কম চাপ, বেশি বেগ), এবং অনেক উপাদানে একটি সংশোধন করতে এটি ব্যবহার করুন।\n\nকী অনুসন্ধান করবেন, বৈশিষ্ট্য, শর্ত এবং মান তালিকাগুলো মিলে একটি শর্ত তৈরি করে এবং সেটিকে কোয়েরি বাক্সে এক লাইনের টেক্সট হিসেবে লেখে। লাইনটি সরাসরিও সম্পাদনা করা যায়, এবং তালিকাগুলো তা অনুসরণ করে। তালিকাগুলো দিয়ে প্রকাশ করা যায় না এমন কোয়েরি, যেমন OR দিয়ে যুক্ত দুটি শর্ত, পরিবর্তে নিয়ন্ত্রণ ব্যবহার করুন বোতামে ক্লিক না করা পর্যন্ত তালিকাগুলো লুকিয়ে রাখে। অনুসন্ধান করতে কোয়েরি বাক্সে Enter চাপুন অথবা খুঁজুন বোতামে ক্লিক করুন।';
$ec_lang['lpn_guide_text_settings_box']='প্রকল্পের ও এই ব্রাউজারের সেটিংস বিভাগ অনুযায়ী সাজিয়ে ধারণ করে। খুলতে পানি, সেটিংস বেছে নিন। ডিফল্ট পুনরুদ্ধার করুন এবং এই পৃষ্ঠার সবকিছু মুছে ফেলুন, এই দুটি বোতাম সেটিংস রিসেট করে। বাক্সে অনুসন্ধান করা যায়: সেটিংস অনুসন্ধান করুন-এ এক বা একাধিক শব্দ লিখলে শুধু সেই সেটিংসগুলো তালিকাভুক্ত হয় যেগুলোতে সব শব্দ আছে। এই বাক্সের অবস্থান ও আকার শুধু এই ব্রাউজারে রাখা হয়।';
$ec_lang['lpn_guide_text_library_box']='প্রকল্পের প্যাটার্ন, কার্ভ, পাইপের ধরন, ফিটিংস তালিকা, নিয়ন্ত্রণ ও নিয়ম ধারণ করে, প্রতিটির জন্য একটি করে বিভাগ। খুলতে পানি, লাইব্রেরি বেছে নিন। একটি উপাদান প্যাটার্ন, কার্ভ, পাইপের ধরন বা ফিটিংস তালিকাকে সেই আইটেমের ID দিয়ে উল্লেখ করে, এবং আইটেমটি এখানে তৈরি, সম্পাদনা ও মোছা হয়। সবকিছু প্রকল্পের সাথে সংরক্ষিত হয়, এবং এখানে করা সম্পাদনা পূর্বাবস্থায় ফিরুন দিয়ে ফেরানো যায়। বাক্সের অবস্থান ও আকার শুধু এই ব্রাউজারে রাখা হয়।';
$ec_lang['lpn_guide_text_energy_box']='সর্বশেষ বর্ধিত সময়কাল সিমুলেশনে প্রতিটি পাম্পের শক্তি ব্যবহার, সর্বোচ্চ ক্ষমতা ও খরচ জানায়, প্রতিটি পাম্পের দক্ষতা এবং সেটিংস, শক্তি-এর অধীনে নির্ধারিত শক্তির দাম ব্যবহার করে। এর জন্য সেটিংসে মোট রান সময় এবং একটি সমাধান করা নেটওয়ার্ক দরকার। এটি নেটওয়ার্ক বদলায় না।';
$ec_lang['lpn_guide_text_contour_box']='"নোড রঙের ভিত্তি"-এ বেছে নেওয়া নোড বৈশিষ্ট্য থেকে মানচিত্রে আঁকা কনটুর প্লট নিয়ন্ত্রণ করে, সেটিংস, ভিজ্যুয়ালাইজেশন, নোডের রঙ-এ বেছে নেওয়া রঙের স্কিমে: ভরাট ও তার অস্বচ্ছতা, প্রতিটি পাইপ থেকে রঙ কতদূর পর্যন্ত পৌঁছায়, এবং কনটুর রেখার ব্যবধান ও লেবেল। "কোনো রঙ নেই" বেছে নিলে আঁকার মতো কোনো বৈশিষ্ট্য থাকে না এবং কিছুই আঁকা হয় না। "প্লট দেখান" প্লট আঁকে বা লুকায় এবং অন্য কোনো সেটিং বদলায় না; নোডের রঙ যেমন আছে তেমন থাকে। এটি শুধু প্রদর্শন বদলায়, নেটওয়ার্ক নয়।';
$ec_lang['lpn_guide_text_scncmp_box']='দৃশ্যকল্প ব্যবস্থাপকে যে দৃশ্যকল্পগুলোতে টিক দেওয়া আছে, টিক সরানো না হলে সবগুলো, অঙ্কনের একটি কপি থেকে সমাধান করে এবং প্রতিটির জন্য নিজস্ব মানের সংখ্যা, চাহিদা গুণক, মোট চলার সময়, হাইড্রোলিক টাইম স্টেপ, সর্বনিম্ন চাপ ও সর্বোচ্চ বেগ সারণিবদ্ধ করে। খুলতে পানি, প্রতিবেদন, দৃশ্যকল্প তুলনা বেছে নিন। বাক্স খুললে তুলনা শুরু হয়, এবং বাক্স খোলা থাকাকালে প্রতিটি সম্পাদনার পরে আবার শুরু হয়।\n\nএটি প্রকল্প বদলায় না, এবং খোলা দৃশ্যকল্পটি যেমন ছিল তেমনই থাকে।';
$ec_lang['lpn_guide_text_rptbox']='সর্বশেষ রানের EPANET টেক্সট প্রতিবেদন দেখায়, এর সতর্কতা ও নেটওয়ার্ক সারাংশসহ। যেকোনো সমাধানকারী এটি লেখে, একক মুহূর্তের জন্য বা বর্ধিত সময়কাল সিমুলেশনের জন্য। প্রতিটি রান এটিকে প্রতিস্থাপন করে, এবং রান না করা কোনো সম্পাদনা আগের প্রতিবেদন যেমন ছিল তেমন রাখে।';
$ec_lang['lpn_guide_text_status_box']='সময়ের ক্রমে সর্বশেষ বর্ধিত সময়কাল সিমুলেশনের সময় প্রতিটি পরিবর্তন তালিকাভুক্ত করে: একটি পাম্প, ভালভ বা পাইপের খোলা বা বন্ধ হওয়া, একটি ট্যাংকের ভরা বা খালি হওয়া শুরু করা বা পূর্ণ বা খালি হয়ে যাওয়া, এবং যেকোনো সময় ধাপ যা পুরোপুরি কনভার্জ করেনি। শুধু পরিবর্তনগুলো তালিকাভুক্ত হয়, প্রতিটি সময় ধাপ নয়।';
$ec_lang['lpn_guide_text_full_box']='টেবিল প্যানেলে দেখানো এককে প্রতিটি প্রতিবেদন সময় ধাপে প্রতিটি নোড ও প্রতিটি লিংক তালিকাভুক্ত করে। বর্ধিত সময়কাল সিমুলেশন ছাড়া এটি একক মুহূর্তের বর্তমান সমাধান দেখায়। ডাউনলোড, কপি বা প্রিন্টে প্রতিটি সময় ধাপ থাকে, আর টেবিল একবারে একটি দেখায়।';
$ec_lang['lpn_guide_text_calib_box']='মাঠ পরিমাপের একটি ফাইলকে একই স্থান ও সময়ের গণনা করা ফলাফলের সাথে তুলনা করে, প্রতিটি প্যারামিটারের জন্য একটি ফাইল। ফাইলটি শুধু বর্তমান সেশনের জন্য রাখা হয় এবং প্রকল্পের সাথে সংরক্ষিত হয় না।';
$ec_lang['lpn_guide_text_hotkeys_popup']='ব্যবহার নির্দেশিকা। এর বিভাগগুলো হলো ব্যবহার নির্দেশিকা কীভাবে ব্যবহার করবেন, টুলবার, মেনু, মানচিত্র, স্ক্রিনশট, সারণি, বাক্স, এই ক্যালকুলেটর সম্পর্কে এবং এই পৃষ্ঠার নোট। টুলবার ও মেনু বিভাগে প্রতিটি টুলবার বোতাম ও মেনু সারি কীবোর্ড শর্টকাটসহ তালিকাভুক্ত, বাক্স বিভাগে প্রতিটি বাক্সের জন্য একটি এন্ট্রি আছে, এবং বাকি বিভাগগুলো বলে পৃষ্ঠাটি কী করে। একটি সারি বেছে নিলে সেই নিয়ন্ত্রণ কোথায় আছে তা দেখায়; এটি কখনো সেটি চালায় না। অনুসন্ধান করতে Ctrl+K চাপুন, অথবা ব্যবহার নির্দেশিকায় ফোকাস থাকলে / চাপুন। কোনো প্রশ্ন খোলা থাকাকালে Ctrl+K অনুসন্ধান করে না।';
// The Find and replace chapter beyond its opening paragraphs, in the Guide's Boxes section
// (Tom, 2026-10-07). Each _def is HTML: keep the tags. A query inside <code> runs as written in
// English on a page in any language; translate it with the words the Find box shows in your
// language, or leave it in English. Asset IDs (60, 247, 330) and the numbers are measured on Net1
// and Net3 by dev/lpn-spike/user-guide-find-harness.js: never change them in translation.
$ec_lang['lpn_guide_find_query_term']='কোয়েরি ভাষা';
$ec_lang['lpn_guide_find_query_def']='<table class="lpn-notes-table"><tbody><tr><td><code>Scope.Property condition value</code></td><td>একটি শর্ত। Scope হলো সবকিছু, সংযোগস্থল, জলাধার, ট্যাংক, পাইপ, পাম্প, ভালভ, টেক্সট, গ্রাহক বা উৎস। Property হলো সেই scope-এর <strong>বৈশিষ্ট্য</strong> তালিকার যেকোনো এন্ট্রি।</td></tr><tr><td>শর্ত</td><td>সমান, বেশি, কম, ধারণ করে, n-টি সর্বোচ্চ, n-টি সর্বনিম্ন এবং খালি (কোয়েরিতে equal to, above, below, contains, n highest, n lowest এবং empty)। ধারণ করে শুধু লেখার ক্ষেত্রে প্রযোজ্য। n-টি সর্বোচ্চ ও n-টি সর্বনিম্নে n একটি গণনা, যেমন 5 highest। <strong>মান</strong> বাক্স খালি থাকলে, অথবা n অক্ষরটি নিজে লিখলে, যেমন <code>Pipe.Velocity n highest</code>, 10টি উপাদান তালিকাভুক্ত হয়। খালি সেই উপাদানগুলো খুঁজে বের করে যাদের ওই বৈশিষ্ট্যের কোনো মান নেই। সংযোগের চারটি শর্ত আছে এবং কোনো মান নেয় না।</td></tr><tr><td>মানগুলো</td><td>একটি সংখ্যা এককছাড়া লেখা হয়, যে এককে তা <strong>বৈশিষ্ট্যসমূহ</strong> বাক্সে ও <strong>টেবিল</strong> প্যানেলে দেখানো হয়: 40, 40 psi নয়। ID সহ লেখা একক বা দ্বৈত উদ্ধৃতি চিহ্নে ঘিরে লেখা হয়: <code>\'60\'</code>।</td></tr><tr><td>AND, OR ও বন্ধনী</td><td>AND-এর মূল্যায়ন OR-এর আগে হয়, এবং বন্ধনী শর্তগুলো গোষ্ঠীবদ্ধ করে। NOT পাওয়া যায় না।</td></tr><tr><td>বানান</td><td>শব্দগুলো ছোট-বড় হাতের অক্ষরে সংবেদনশীল নয়। ইংরেজি শব্দগুলো প্রতিটি ভাষায় গ্রহণ করা হয়, তাই এই ব্যবহার নির্দেশিকা থেকে কপি করা কোয়েরি যেকোনো ভাষার পৃষ্ঠায় চলে।</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_examples_term']='Net3-এ উদাহরণ';
$ec_lang['lpn_guide_find_examples_def']='<p>এগুলো অনুসরণ করতে Net3 উদাহরণটি খুলুন। চাপ psi-তে এবং বেগ ft/s-এ।</p><table class="lpn-notes-table"><tbody><tr><td><code>Everything.ID equal to \'60\'</code></td><td>সংযোগস্থল 60 ও পাইপ 60। একটি সংযোগস্থল ও একটি পাইপের ID একই হতে পারে, তাই সবকিছুর অধীনে ID অনুসন্ধানে একাধিক উপাদান আসতে পারে।</td></tr><tr><td><code>Junction.Pressure below 40</code></td><td>সংযোগস্থল 10, 40, 50, 20 ও 153, সর্বনিম্ন চাপ প্রথমে। সংযোগস্থল 10-এ চাপ -0.6 psi, একটি ঋণাত্মক চাপ যা পর্যালোচনা প্রয়োজন।</td></tr><tr><td><code>Pipe.Velocity 5 highest</code></td><td>পাইপ 60, 125, 329, 123 ও 149, সর্বোচ্চ বেগ প্রথমে। পাইপ 60 বহন করে 9.3 ft/s।</td></tr><tr><td><code>Junction.Pressure below 20 OR Pipe.Velocity above 5</code></td><td>সংযোগস্থল 10, 20, 40 ও 50, এবং পাইপ 60, 125 ও 329: কম চাপ ও বেশি বেগ একটি তালিকায়।</td></tr><tr><td><code>Junction.Pressure below 40 AND Junction.Elevation above 100</code></td><td>সংযোগস্থল 10, 20, 40 ও 50, উঁচু জমিতে কম চাপ। দুটি শর্তই একই ধরনের উপাদানের ক্ষেত্রে প্রযোজ্য হতে হবে: <code>Junction.Pressure below 40 AND Pipe.Velocity above 3</code> কিছুই মেলে না, কারণ কোনো উপাদান একই সাথে সংযোগস্থল ও পাইপ নয়।</td></tr><tr><td><code>Pipe.Closed equal to \'closed\'</code></td><td>পাইপ 330, Net3 ফাইলে বন্ধ থাকা একমাত্র পাইপ।</td></tr><tr><td><code>Junction.Connectivity no open path to a source</code></td><td>ফাইলটি যেভাবে বিতরণ করা হয় সেভাবে কিছুই নয়। পাইপ 247 বন্ধ থাকলে (প্রতিস্থাপন ও পূর্বাবস্থায় ফিরুন দেখুন), সংযোগস্থল 215, 217, 219 ও 225: পাইপ 247-এ ভাঙন হলে যে সংযোগস্থলগুলো সরবরাহ ছাড়া থাকত। প্রতিটি পাইপের জন্য এটি পুনরাবৃত্তি করা হলো গুরুত্ব বিশ্লেষণ।</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_results_term']='ফলাফল, নির্বাচন ও টেবিল';
$ec_lang['lpn_guide_find_results_def']='<p>মিলে যাওয়া উপাদানগুলো <strong>খুঁজুন</strong> বোতামের নিচে তালিকাভুক্ত হয়। বেশি ও n-টি সর্বোচ্চ সর্বোচ্চ মান প্রথমে তালিকাভুক্ত করে, কম ও n-টি সর্বনিম্ন সর্বনিম্ন মান প্রথমে, এবং অন্য শর্তগুলো প্রাপ্ত মান অনুযায়ী, তারপর ID অনুযায়ী তালিকাভুক্ত করে। AND বা OR সহ একটি কোয়েরি প্রথমে নোড, তারপর লিংক তালিকাভুক্ত করে, প্রতিটি ID অনুযায়ী। একটি মাত্র মিল তৎক্ষণাৎ মানচিত্রে দেখানো হয়। মানচিত্রকে সেই উপাদানে কেন্দ্রীভূত করতে একটি সারি নির্বাচন করুন। কিছু নির্বাচিত না থাকলে উপাদানটিও নির্বাচিত হয়; কিছু নির্বাচিত থাকলে উপাদানটি হাইলাইট হয় এবং নির্বাচন বদলায় না। একটি সারিকে নির্বাচনে যোগ বা তা থেকে বাদ দিতে সারিতে Shift+ক্লিক বা Ctrl+ক্লিক করুন। <strong>খুঁজুন</strong> নিজে থেকে সব মিল নির্বাচন করে না।</p><p><strong>বর্তমান সারণিতে ফিল্টার করুন</strong> বোতাম একই কোয়েরি <strong>টেবিল</strong> প্যানেলে প্রয়োগ করে। কোয়েরি যে টেবিলগুলোতে প্রযোজ্য, প্রতিটি শুধু মিলে যাওয়া সারি দেখায়, ওপরে কোয়েরি ও সারির সংখ্যাসহ। মানচিত্রে সব মিল নির্বাচন করতে সেই সারিগুলো নির্বাচন করুন এবং রাইট-ক্লিক মেনু থেকে <strong>মানচিত্রে নির্বাচন করুন</strong> বেছে নিন। একটি টেবিল ফিল্টার প্রকল্পের সাথে সংরক্ষিত হয় না এবং পৃষ্ঠা পুনরায় লোড করলে শেষ হয়ে যায়। যে সারি সম্পাদনার পর আর মেলে না, সেটি টেবিলে থেকে যায়, ধূসর হয়ে এবং একটি সতর্কচিহ্ন নিয়ে, যতক্ষণ না <strong>বর্তমান সারণিতে ফিল্টার করুন</strong> বোতাম আবার চাপা হয়।</p>';
$ec_lang['lpn_guide_find_replace_term']='পরিবর্তন করুন ও পূর্বাবস্থায় ফিরুন';
$ec_lang['lpn_guide_find_replace_def']='<p>বাক্সের <strong>যা পাওয়া গেছে তা পরিবর্তন করুন</strong> অংশ কোয়েরি যে প্রতিটি উপাদান খুঁজে পেয়েছে তাতে একটি বৈশিষ্ট্য লেখে। <strong>পরিবর্তনযোগ্য বৈশিষ্ট্য</strong> তালিকা থেকে বৈশিষ্ট্যটি বেছে নিন, <strong>নতুন মান</strong> বাক্সে প্রদর্শিত এককে নতুন মান লিখুন, এবং <strong>পরিবর্তন করুন</strong> বোতামে ক্লিক করুন। তখন বাক্সটি জানায় কতগুলো উপাদান বদলাবে, যেগুলোতে ইতিমধ্যে নতুন মান আছে সেগুলো গণনা না করে। পরিবর্তন প্রয়োগ করতে <strong>সেগুলো পরিবর্তন করুন</strong> বোতামে ক্লিক করুন, অথবা <strong>বাতিল</strong> করুন। একবার <strong>পূর্বাবস্থায় ফিরুন</strong> দিলে পুরো পরিবর্তন ফিরে যায়।</p><p>Net1-এ উদাহরণ: <code>Pipe.Diameter below 10</code> পাইপ 31, 122, 113 ও 121 খুঁজে পায়। <strong>ব্যাস</strong> বেছে নিন, 10 লিখুন এবং <strong>পরিবর্তন করুন</strong>-এ ক্লিক করুন; বাক্সটি "4টি উপাদান পরিবর্তন করবেন?" দেখায়। চারটি পাইপকেই 10 in. করতে <strong>সেগুলো পরিবর্তন করুন</strong>-এ ক্লিক করুন। একবার <strong>পূর্বাবস্থায় ফিরুন</strong> দিলে সেগুলো 6 ও 8 in.-এ ফিরে যায়।</p><p>Net3-এ উদাহরণ: <code>Pipe.ID equal to \'247\'</code> পাইপ 247 খুঁজে পায়। <strong>পরিবর্তনযোগ্য বৈশিষ্ট্য</strong> তালিকায় <strong>বন্ধ</strong> বেছে নিন, <strong>নতুন মান</strong> তালিকায় আবার <strong>বন্ধ</strong> বেছে নিন, এবং <strong>পরিবর্তন করুন</strong>, তারপর <strong>সেগুলো পরিবর্তন করুন</strong>-এ ক্লিক করুন, ওপরের সংযোগ উদাহরণের জন্য পাইপটি বন্ধ করতে। <strong>পূর্বাবস্থায় ফিরুন</strong> দিলে এটি আবার খোলে।</p><p><strong>পরিবর্তন করুন</strong>-এর জন্য এক ধরনের উপাদান দরকার, তাই সবকিছুর ক্ষেত্রে প্রথমে <strong>কী অনুসন্ধান করবেন</strong> তালিকায় একটি উপাদানের ধরন বেছে নিন। ভিত্তি ছাড়া অন্য দৃশ্যকল্পে, <strong>বৈশিষ্ট্যসমূহ</strong> বাক্সে একই সম্পাদনার মতোই, পরিবর্তনটি সেই দৃশ্যকল্পে সংরক্ষিত হয়। যেখানে Mapbox উচ্চতা পাওয়া যায়, সেখানে <strong>উচ্চতা</strong> টাইপ করা মানের বদলে Mapbox DEM থেকে পরিবর্তন করা যায়।</p>';
$ec_lang['lpn_guide_find_notes_def']='<ul><li>মানগুলো পূর্ণ নির্ভুলতায় তুলনা করা হয় এবং চার দশমিক স্থান পর্যন্ত তালিকাভুক্ত হয়। সমান গণনা করা ফলাফলের সাথে কদাচিৎ মেলে; বেশি ও কম ব্যবহার করুন।</li><li>চাপ, হেড, প্রবাহ, বেগ ও অন্যান্য ফলাফল সর্বশেষ গণনার। <strong>স্বয়ংক্রিয়ভাবে পুনরায় গণনা করুন</strong> সেটিংয়ে টিক না থাকলে, এগুলো সর্বশেষ <strong>চালান</strong>-এর সময় নেটওয়ার্ক যেমন ছিল তার বর্ণনা দেয়।</li><li>লেখায় বেশি ও কম অভিধান ক্রম ব্যবহার করে, সংখ্যা সাংখ্যিক ক্রমে: Net1-এ <code>Junction.ID above \'20\'</code> সংযোগস্থল 21, 22, 23, 31 ও 32 খুঁজে পায়।</li><li><strong>সবকিছু</strong>-এর অধীনে শুধু ID, <strong>বিবরণ</strong>, <strong>ট্যাগ</strong> ও <strong>সংযোগ</strong> দেওয়া হয়। একটি উপাদানের পূর্ণ বৈশিষ্ট্য তালিকা দেখতে <strong>কী অনুসন্ধান করবেন</strong> তালিকায় একটি উপাদানের ধরন বেছে নিন।</li><li>একটি টেক্সট আইটেমের ID নেই। এটি তার শব্দ দিয়ে <strong>অনুসন্ধান করুন</strong>, যেমন <code>Text.Text contains \'pump\'</code>।</li><li>একটি নোডের <strong>সংযোগ</strong>-এর চারটি শর্ত হলো নোডে কোনো লিংক নেই, নোডে কোনো খোলা লিংক নেই, উৎস পর্যন্ত কোনো লিংক পথ নেই এবং উৎস পর্যন্ত কোনো খোলা পথ নেই। উৎস হলো একটি জলাধার বা ট্যাংক।</li></ul>';
// The Scenarios chapter, in the entry for the Scenario manager box (Task 785). Written from the code of
// feat/bentley-interop and held by dev/lpn-spike/user-guide-scenarios-harness.js. The box's own help
// (lpn_sm_help, Tom's wording of 2026-10-16) comes first in the entry; nothing here restates or
// contradicts it. Terms follow the Find and replace chapter's pattern.
$ec_lang['lpn_guide_scn_use_term']='দৃশ্যকল্প কীসের জন্য';
$ec_lang['lpn_guide_scn_use_def']='<p>দৃশ্যকল্প একই প্রকল্পে অনেক নকশা, দৃশ্য বা পরিস্থিতি সংরক্ষণ করে, যেমন গড় দিন, সর্বোচ্চ দিন, পিক ঘণ্টা, প্রতিবেদনের উপস্থাপনা চিত্র, সেবার বাইরে থাকা একটি প্রধান পাইপ, বা প্রস্তাবিত প্রতিস্থাপন। নেটওয়ার্ক একবারই আঁকা হয়, ভিত্তি দৃশ্যকল্পে। অন্য প্রতিটি দৃশ্যকল্প শুধু তার নিজস্ব মান ধারণ করে, অর্থাৎ যে দৃশ্যকল্প থেকে সে উত্তরাধিকার পায় তার থেকে যে মানগুলো আলাদা, এবং বাকি সবকিছু সেই দৃশ্যকল্প থেকে পড়ে। তাই ভিত্তিতে একটি সম্পাদনা সেই সব দৃশ্যকল্পে পৌঁছায় যেগুলো ওই মানের নিজস্ব মান দেয়নি।</p><p>একটি নতুন প্রকল্প ছয়টি তৈরি-করা দৃশ্যকল্প নিয়ে শুরু হয়: 1. প্রবাহ পরীক্ষা: স্থির, 2. প্রবাহ পরীক্ষা: মধ্য, 3. প্রবাহ পরীক্ষা: সর্বোচ্চ, 4. গড় দিন, 5. সর্বোচ্চ দিন, এবং 6. পিক ঘণ্টা। এগুলো সাধারণ দৃশ্যকল্প যার নাম বদলানো, সম্পাদনা ও মোছা যায়। প্রতিটি একটি নিজস্ব মান নিয়ে শুরু হয়, তার চাহিদা গুণক: প্রবাহ পরীক্ষা ও গড় দিনের জন্য ১, সর্বোচ্চ দিনের জন্য ২, এবং পিক ঘণ্টার জন্য ৩। গুণকগুলো সাময়িক মান, যে সিস্টেম মডেল করা হচ্ছে তার মান দিয়ে বদলানোর জন্য। একটি ফাইল থেকে খোলা প্রকল্প, প্রতিটি উদাহরণসহ, অথবা EPANET ফাইল থেকে আমদানি করা প্রকল্পে শুধু ভিত্তি থাকে।</p><p>অগ্নিনির্বাপণ প্রবাহ <strong>অগ্নিনির্বাপণ প্রবাহ বিশ্লেষণ</strong> দিয়ে পরীক্ষা করা হয়, যা প্রতিটি সংযোগস্থল বা নির্বাচিত সংযোগস্থল পরীক্ষা করে। সাধারণত এটি চালানোর সময় সর্বোচ্চ দিন দৃশ্যকল্পটি খোলা থাকে।</p>';
$ec_lang['lpn_guide_scn_open_term']='খোলা দৃশ্যকল্প';
$ec_lang['lpn_guide_scn_open_def']='<p>মানচিত্রের নিচের স্ট্যাটাস স্ট্রিপের <strong>দৃশ্যকল্প</strong> বোতামটি খোলা দৃশ্যকল্পের নাম বলে এবং তার নিজস্ব মান গোনে, যেমন দৃশ্যকল্প: ভিত্তি | <strong>নিজস্ব মানের সংখ্যা</strong>: 0। দৃশ্যকল্প বদলাতে, অথবা একটি যোগ, কপি, নাম বদল বা মুছতে, এতে ক্লিক করুন, অথবা <strong>পানি</strong>, <strong>দৃশ্যকল্প</strong> বেছে নিন। তালিকার প্রতিটি দৃশ্যকল্প বন্ধনীতে তার নিজস্ব মানের সংখ্যা দেখায়, এবং খোলা দৃশ্যকল্পটির পাশে একটি টিক চিহ্ন থাকে। <strong>দৃশ্যকল্প ব্যবস্থাপক</strong> সারিটি দৃশ্যকল্প ও বিকল্পের গাছ খোলে, অথবা <strong>সাধারণ মোড</strong>-এ টিক দেওয়া থাকলে শুধু দৃশ্যকল্পের তালিকা খোলে।</p><p>অঙ্কন, লেবেল, <strong>বৈশিষ্ট্যসমূহ</strong>, <strong>টেবিল</strong> ও ফলাফল সবই খোলা দৃশ্যকল্পের, এবং পৃষ্ঠা শুধু খোলা দৃশ্যকল্পটিই সমাধান করে। <strong>তুলনা: দৃশ্যকল্প</strong>, যা তার নিজস্ব এন্ট্রিতে বর্ণিত, অন্যগুলো কপি থেকে সমাধান করে। খোলা দৃশ্যকল্প প্রকল্পের সাথে সংরক্ষিত হয়।</p>';
$ec_lang['lpn_guide_scn_marks_term']='নিজস্ব মান কোথায় দেখা যায়';
$ec_lang['lpn_guide_scn_marks_def']='<p>মানচিত্রে, খোলা দৃশ্যকল্পে যে উপাদানের নিজস্ব মান আছে তা অ্যাম্বার বৃত্তে ঘেরা থাকে, এবং যে উপাদান মূল দৃশ্যকল্প বা বিকল্প থেকে একটি নিজস্ব মান উত্তরাধিকারসূত্রে পায় তা ধূসর ড্যাশ বৃত্তে ঘেরা থাকে। চাহিদা, ব্যাস, রুক্ষতা, স্থানীয় ক্ষতি সহগ ও দৈর্ঘ্যের জন্য, <strong>সেটিংস</strong>, <strong>ভিজ্যুয়ালাইজেশন</strong>, <strong>নোড লেবেল</strong> বা <strong>লিংক লেবেল</strong> মানচিত্রে সেই মান দেখানোর সময়ই শুধু বৃত্ত দেখা যায়; অন্য যেকোনো বৈশিষ্ট্যের নিজস্ব মানের বৃত্ত সবসময় থাকে। <strong>টেবিল</strong>-এ, খোলা দৃশ্যকল্প যে মান সেট করেছে তা ধারণকারী ঘরের বাঁয়ে ভরাট বিন্দু এবং নিচে বর্ণিত তীর থাকে, এবং সেগুলো <strong>বৈশিষ্ট্যসমূহ</strong>-এ যেভাবে কাজ করে সেভাবেই কাজ করে। এর টিপ সেটি ধারণকারী বিকল্পের নাম দেখায়, যেমন Physical alt.: Larger main। একটি টেবিলের ঘর মেনুর <strong>দৃশ্যকল্প দেখান</strong> প্রতিটি উপাদানকে প্রতিটি দৃশ্যকল্পের জন্য একবার করে তালিকাভুক্ত করে।</p><p><strong>বৈশিষ্ট্যসমূহ</strong>-এর যে প্রতিটি সারি দৃশ্যকল্প নিজস্ব মান দিয়ে বদলাতে পারে তার বাঁয়ে একটি চিহ্ন থাকে। একটি ভরাট বিন্দুর মানে খোলা দৃশ্যকল্প মানটির নিজস্ব মান দিয়েছে; নিজস্ব মান সরাতে এতে ক্লিক করুন। ভরাট বিন্দুর ওপরের একটি তীর নিজস্ব মানটিকে ওপরে সরায়: এতে ক্লিক করুন, এবং মানটি কোথায় যাবে তা বলা একটি নিশ্চিতকরণের পরে, এটি এখানে মুছে যায় এবং মূল দৃশ্যকল্পে বসে। একটি ফাঁপা বিন্দুর মানে মানটি উত্তরাধিকারসূত্রে পাওয়া; দেখানো মানটিকে নিজস্ব মান করতে এতে ক্লিক করুন। একটি ত্রিভুজের মানে এর নিচের দৃশ্যকল্পগুলো মানটির নিজস্ব মান দিয়েছে; নিশ্চিতকরণের পরে তাদের নিজস্ব মান সরাতে এতে ক্লিক করুন। নিজস্ব মান দেওয়া সারির নিচে থাকে মুছুন কী ফিরিয়ে আনে, যেমন মুছুন ফিরিয়ে আনে 18 in, ভিত্তির মান। <strong>সেটিংস</strong> বাক্সে শুধু ভরাট বিন্দু ও ত্রিভুজ থাকে, কারণ সেখানে একটি মান টাইপ করাই নিজস্ব মান তৈরি করে।</p><p>বৃত্তগুলো লুকাতে <strong>সেটিংস</strong>, <strong>পৃষ্ঠা</strong>-য় <strong>মানচিত্রে নিজস্ব মানের চিহ্ন দেখান</strong>-এর টিক তুলে নিন, অথবা <strong>মানচিত্র</strong>, <strong>মানচিত্র পরিষ্কার করুন</strong> বেছে নিন। দুটোই এই ব্রাউজারে রাখা হয়, প্রকল্পে নয়। <strong>টেবিল</strong> যেকোনো ক্ষেত্রেই নিজস্ব মান চিহ্নিত করে।</p>';
$ec_lang['lpn_guide_scn_make_term']='নিজস্ব মান তৈরি ও সরানো';
$ec_lang['lpn_guide_scn_make_def']='<p>ভিত্তি ছাড়া অন্য একটি দৃশ্যকল্প খোলা থাকলে, দৃশ্যকল্প যে মান নিজস্ব মান দিয়ে বদলাতে পারে তাতে একটি সম্পাদনা, যেভাবেই করা হোক, খোলা দৃশ্যকল্পে নিজস্ব মান হিসেবে সংরক্ষিত হয়: <strong>বৈশিষ্ট্যসমূহ</strong>-এ টাইপ করা, <strong>টেবিল</strong>-এ একটি ঘর সম্পাদনা, <strong>খুঁজুন ও প্রতিস্থাপন করুন</strong>-এ <strong>পরিবর্তন করুন</strong>, একটি নোড টানা বা তার স্থানাঙ্ক লেখা, <strong>ধরন পরিবর্তন করুন</strong> (নতুন ধরনটিই নিজস্ব মান), অথবা <strong>নির্বাচনে বৈশিষ্ট্য পেস্ট করুন</strong>। <strong>সেটিংস</strong> বাক্সে টাইপ করা একটি সেটিং, দৃশ্যকল্প সেই সেটিং নিজস্ব মান দিয়ে বদলাতে পারলে, নিজস্ব মান হিসেবে সংরক্ষিত হয়। ভিত্তি বদলায় না। ভিত্তিতে একই সম্পাদনা নেটওয়ার্ককেই বদলায় এবং সেই সব দৃশ্যকল্পে পৌঁছায় যেগুলো মানটির নিজস্ব মান দেয়নি।</p><p><strong>মুছুন</strong> আলাদাভাবে কাজ করে। একটি দৃশ্যকল্পে, <strong>মুছুন</strong> ভিত্তিতে থাকা কোনো উপাদান সরায় না। এটি উপাদানটিকে খোলা দৃশ্যকল্পে নিষ্ক্রিয় করে, এবং উপাদানটি নোড হলে তার পাইপগুলোকেও, এবং একটি বার্তা তা জানায়। উপাদানটি তখনও অঙ্কনে এবং অন্য দৃশ্যকল্পগুলোতে আছে। একটি দৃশ্যকল্প খোলা থাকাকালে আঁকা উপাদান ভিত্তিতে নিষ্ক্রিয় এবং সেই দৃশ্যকল্পে সক্রিয়, এবং সেই দৃশ্যকল্পে <strong>মুছুন</strong> তা সরিয়ে দেয়। ভিত্তিতে একটি উপাদান মুছলে প্রতিটি দৃশ্যকল্পে তার নিজস্ব মানগুলোও মুছে যায়, সেগুলো গুনে একটি প্রশ্নের পরে। একটি আকৃতি উপাদানের মতো একই নিয়ম মানে। গ্রাহক কোনো দৃশ্যকল্পের নয় এবং সরাসরি মুছে ফেলা হয়।</p><p><strong>দৃশ্যকল্প</strong> তালিকার <strong>নিজস্ব মান ব্যবস্থাপক</strong> সারিটি খোলা দৃশ্যকল্পের প্রতিটি নিজস্ব মানের তালিকা খোলে, বিভাগ অনুযায়ী, প্রতিটির পাশে সে যে উত্তরাধিকারসূত্রে পাওয়া মান প্রতিস্থাপন করেছে তা সহ। দৃশ্যকল্প যে মানচিত্রে সময় সিরিজ গ্রাফ খুলেছে, সরিয়েছে বা বদলেছে তা আলাদা একটি সারি। সারিগুলোতে টিক দিন এবং <strong>নির্বাচিত নিজস্ব মান মুছুন</strong>-এ ক্লিক করুন, অথবা একটি সারিতে <strong>নিজস্ব মান মুছুন</strong>-এ ক্লিক করুন, অথবা <strong>সব নিজস্ব মান মুছুন</strong>-এ ক্লিক করুন। প্রতিটি মান তখন উত্তরাধিকারসূত্রে পাওয়া মানে ফিরে যায়, এবং <strong>পূর্বাবস্থায় ফিরুন</strong> তা ফেরায়। মানচিত্রে উপাদানটিতে যেতে তালিকায় একটি ID নির্বাচন করুন। <strong>বৈশিষ্ট্যসমূহ</strong>-এর বিন্দু এবং <strong>টেবিল</strong>-এর ঘর মেনুর <strong>নিজস্ব মান মুছুন</strong> সারি একবারে একটি নিজস্ব মান সরায়।</p>';
$ec_lang['lpn_guide_scn_scope_term']='একটি দৃশ্যকল্প কী নিজস্বভাবে বদলাতে পারে এবং কী পারে না';
$ec_lang['lpn_guide_scn_scope_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>বৈশিষ্ট্যসমূহ</strong></td><td>নিচে তালিকাভুক্ত বাদে একটি নোড বা লিংকের প্রতিটি বৈশিষ্ট্য, তার অবস্থান, সক্রিয় কি না, এবং তার ধরন (<strong>ধরন পরিবর্তন করুন</strong>) সহ। একটি টেক্সট তার শব্দ, অবস্থান, আকার, প্রান্তিককরণ, গাঢ়, কোণ এবং দেখানো হবে কি না তা নিজস্ব মান দিয়ে বদলাতে পারে। একটি আকৃতি দেখানো হবে কি না তা নিজস্ব মান দিয়ে বদলাতে পারে। একটি কাস্টম বৈশিষ্ট্য সবসময় নিজস্ব মান দিয়ে বদলানো যায়। বৈশিষ্ট্যগুলো <strong>ভৌত</strong>, <strong>চাহিদা</strong>, <strong>সক্রিয় টপোলজি</strong>, <strong>প্রাথমিক সেটিংস</strong>, <strong>উপাদান-পদার্থ</strong>, <strong>অগ্নিনির্বাপণ প্রবাহ</strong>, <strong>শক্তি খরচ</strong>, <strong>কাস্টম বৈশিষ্ট্য</strong>, টেক্সট, <strong>উপস্থাপনা</strong> এবং <strong>হিসাব</strong> বিভাগে রাখা হয়।</td></tr><tr><td><strong>সেটিংস</strong></td><td>প্রকল্পের সাথে সংরক্ষিত সেটিংস, নিচে তালিকাভুক্ত বাদে: গণনার বিকল্পগুলো (যেমন চাহিদা গুণক, মোট চলার সময়, হাইড্রোলিক টাইম স্টেপ ও ঘর্ষণ পদ্ধতি), ডিফল্ট চাহিদা প্যাটার্ন, নতুন উপাদানকে দেওয়া মান, এবং উপস্থাপনার সেটিংস (আকার, রং, লেবেল, কনটুর, মানচিত্রের দৃশ্য, এবং মানচিত্রে সময় সিরিজ গ্রাফ)।</td></tr><tr><td><strong>প্রতিটি দৃশ্যকল্পে একই</strong></td><td>একটি উপাদানের ID, <strong>বিবরণ</strong> ও <strong>ট্যাগ</strong>; একটি লিংকের প্রান্ত নোড ও বাঁক; গ্রাহক ও একটি আকৃতির বিন্দু; একক ও স্থানাঙ্ক ব্যবস্থা; এবং <strong>লাইব্রেরি</strong>র বিষয়বস্তু (প্যাটার্ন, কার্ভ, পাইপের ধরন, ফিটিংস তালিকা, এবং প্রতিটি নিয়ন্ত্রণ সেটের নিয়ন্ত্রণ ও নিয়ম)। এগুলোর যেকোনোটিতে একটি সম্পাদনা প্রতিটি দৃশ্যকল্প বদলায়। একটি দৃশ্যকল্প একটি উপাদানকে ভিন্ন কার্ভ, পাইপের ধরন, ফিটিংস তালিকা বা প্যাটার্নের দিকে নির্দেশ করতে পারে, এবং ভিন্ন একটি নিয়ন্ত্রণ সেট বেছে নিতে পারে, কিন্তু সেগুলোর ভেতরের বিষয় বদলাতে পারে না।</td></tr></tbody></table>';
$ec_lang['lpn_guide_scn_example_term']='Net1-এ উদাহরণ';
$ec_lang['lpn_guide_scn_example_def']='<p>Net1 উদাহরণটি খুলুন। নিচের তুলনায় উদাহরণটির নিজস্ব দৃশ্যকল্প Max day, Peak hour এবং তাদের প্রধান পাইপ ভাঙনের শাখাগুলোও তালিকাভুক্ত, যেগুলো এখানে ব্যবহার হয় না। <strong>পানি</strong>, <strong>দৃশ্যকল্প</strong>, <strong>নতুন দৃশ্যকল্প…</strong> বেছে নিন, Larger main টাইপ করুন, এবং <strong>ঠিক আছে</strong>-তে ক্লিক করুন। মানচিত্রে পাইপ 10 নির্বাচন করুন এবং <strong>বৈশিষ্ট্যসমূহ</strong>-এ <strong>ব্যাস</strong>-এর জন্য 24 লিখুন; ভিত্তিতে 18 ইঞ্চি আছে, যা ঘরের নিচে ভিত্তি দৃশ্যকল্প: 18 হিসেবে দেখানো। <strong>দৃশ্যকল্প</strong> তালিকায় ভিত্তি বেছে নিন, আবার <strong>নতুন দৃশ্যকল্প…</strong> বেছে নিন, Max day 1.8 টাইপ করুন, এবং <strong>সেটিংস</strong>, <strong>হিসাব</strong>, <strong>হাইড্রোলিক্স</strong>-এ <strong>চাহিদা গুণক</strong>-এর জন্য 1.8 লিখুন। তারপর <strong>পানি</strong>, <strong>প্রতিবেদন</strong>, <strong>তুলনা: দৃশ্যকল্প</strong> বেছে নিন।</p><table class="lpn-notes-table"><tbody><tr><td></td><td></td><td></td><td colspan="3"><strong>সর্বনিম্ন চাপ</strong></td><td colspan="3"><strong>সর্বোচ্চ বেগ</strong></td></tr><tr><td><strong>দৃশ্যকল্প</strong></td><td><strong>নিজস্ব মানের সংখ্যা</strong></td><td><strong>চাহিদা গুণক</strong></td><td><strong>সংযোগস্থল</strong></td><td><strong>চাপ (psi)</strong></td><td><strong>সময় (hr)</strong></td><td><strong>লিংক</strong></td><td><strong>বেগ (ft/sec)</strong></td><td><strong>সময় (hr)</strong></td></tr><tr><td>ভিত্তি</td><td>0</td><td>1</td><td>N32</td><td>108</td><td>14:00</td><td>L11</td><td>2.76</td><td>16:00</td></tr><tr><td>Larger main</td><td>1</td><td>1</td><td>N32</td><td>109</td><td>14:00</td><td>L11</td><td>2.87</td><td>16:00</td></tr><tr><td>Max day 1.8</td><td>1</td><td>1.8</td><td>N32</td><td>15.78</td><td>9:00</td><td>L10</td><td>3.49</td><td>9:00</td></tr></tbody></table><p>সবগুলোতেই মোট চলার সময় 24:00, তাই প্রতিটি সর্বনিম্ন চাপ ও সর্বোচ্চ বেগ হলো দেখানো সময়ে সারা দিনের চরম মান। বড় পাইপ সর্বনিম্ন চাপ প্রায় 1 psi বাড়ায়। 1.8 গুণক তা 9:00-এ 15.78 psi-তে নামায়, এবং সর্বোচ্চ বেগ পাইপ 10-এ চলে যায়। এখানে তৈরি প্রতিটি দৃশ্যকল্প একটি করে নিজস্ব মান ধারণ করে, এবং ভিত্তি তার মান রাখে।</p>';
$ec_lang['lpn_guide_scn_notes_term']='লক্ষণীয় বিষয়';
$ec_lang['lpn_guide_scn_notes_def']='<ul><li>উত্তরাধিকারসূত্রে পাওয়া মানের সমান একটি নিজস্ব মানও নিজস্ব মান। এটি গোনা হয়, এবং <strong>নিজস্ব মান ব্যবস্থাপক</strong> এটিকে চিহ্নিত করে (same)।</li><li><strong>সাধারণ মোড</strong> এই ব্রাউজারের একটি সেটিং, প্রকল্পের নয়। যে প্রকল্পের দৃশ্যকল্প ও বিকল্প এটি দেখাতে পারে না তার জন্য এটি নিষ্ক্রিয়। বিকল্প এবং <strong>দৃশ্যকল্প ব্যবস্থাপক</strong> এই এন্ট্রির শীর্ষে দৃশ্যকল্প ও বিকল্প কীভাবে কাজ করে এবং দৃশ্যকল্প কীভাবে পরিচালনা করবেন অংশে বর্ণিত।</li><li><strong>পূর্বাবস্থায় ফিরুন</strong> 20টি ধাপ রাখে। প্রতিটি ধাপ অঙ্কনের সাথে দৃশ্যকল্প এবং খোলা দৃশ্যকল্পও ফিরিয়ে আনে, তাই একটি দৃশ্যকল্প যোগ, নাম বদল ও মোছা ফেরানো যায়।</li><li>একটি EPANET ফাইল রপ্তানি করলে শুধু খোলা দৃশ্যকল্পটি লেখা হয়, সেই দৃশ্যকল্প যে মান ও নোড অবস্থান পড়ে তা সহ। দৃশ্যকল্পগুলো নিজে শুধু প্রকল্প ফাইলে রেকর্ড করা থাকে।</li></ul>';
// The Scenario comparison chapter beyond its opening paragraphs (lpn_guide_text_scncmp_box), copied into
// the box's entry by renderGuideBoxes() from <template id="lpn_guide_more_lpn_scncmp_box">. Task 785.
$ec_lang['lpn_guide_cmp_cols_term']='সারণিতে কী থাকে';
$ec_lang['lpn_guide_cmp_cols_def']='<table class="lpn-notes-table"><tbody><tr><td>দৃশ্যকল্প</td><td>দৃশ্যকল্পের নাম। খোলা দৃশ্যকল্পটি (বর্তমানে খোলা) দিয়ে চিহ্নিত।</td></tr><tr><td><strong>নিজস্ব মানের সংখ্যা</strong></td><td>দৃশ্যকল্পের নিজের নিজস্ব মান, <strong>দৃশ্যকল্প</strong> তালিকার মতোই গোনা। চাহিদা গুণকের মতো একটি গণনার বিকল্প একটি হিসেবে গোনা হয়, এবং উত্তরাধিকারসূত্রে পাওয়া মানের সমান একটি নিজস্ব মানও গোনা হয়।</td></tr><tr><td><strong>চাহিদা গুণক</strong>, <strong>মোট চলার সময়</strong>, <strong>হাইড্রোলিক টাইম স্টেপ</strong></td><td>যে মানগুলোর অধীনে দৃশ্যকল্পটি সমাধান করা হয়েছে, তার নিজের বা প্রকল্পের। একটি স্থির-অবস্থার দৃশ্যকল্প টাইম স্টেপের জন্য একটি ড্যাশ দেখায়।</td></tr><tr><td><strong>সর্বনিম্ন চাপ</strong>: <strong>সংযোগস্থল</strong>, <strong>চাপ</strong>, <strong>সময় (hr)</strong></td><td>একটি সংযোগস্থলে সর্বনিম্ন চাপ, তিনটি কলামে: সংযোগস্থলের ID, চাপ এবং যে সময়ে ঘটে। জলাধার ও ট্যাংক বাদ যায় কারণ প্রতিটির হেড স্থির।</td></tr><tr><td><strong>সর্বোচ্চ বেগ</strong>: লিংক, <strong>বেগ</strong>, <strong>সময় (hr)</strong></td><td>একটি পাইপ বা ভালভে সর্বোচ্চ বেগ, তিনটি কলামে: লিংকের ID, বেগ এবং যে সময়ে ঘটে। পাম্প বাদ যায়।</td></tr></tbody></table>';
$ec_lang['lpn_guide_cmp_run_term']='স্থির-অবস্থা ও বর্ধিত-সময়কালের দৃশ্যকল্প';
$ec_lang['lpn_guide_cmp_run_def']='<p>0-এর চেয়ে বেশি <strong>মোট চলার সময়</strong>ের একটি দৃশ্যকল্প EPANET ইঞ্জিনের মাধ্যমে পুরো সময়কাল ধরে চালানো হয়। তার সর্বনিম্ন চাপ ও সর্বোচ্চ বেগ হলো প্রতিটি টাইম স্টেপের চরম মান, প্রতিটি তার সময়সহ দেখানো। <strong>মোট চলার সময়</strong> 0-এর একটি দৃশ্যকল্প একটি মুহূর্তে সমাধান করা হয়। মোট চলার সময় এমন একটি বিকল্প যা দৃশ্যকল্প নিজস্বভাবে বদলাতে পারে, তাই একটি সারণিতে দুই ধরনই থাকতে পারে।</p>';
$ec_lang['lpn_guide_cmp_notes_def']='<ul><li>যে দৃশ্যকল্প সমাধান করা যায় না তা তার দুটি ফলাফলের জায়গায় কারণ দেখায়, যেমন একটি পাইপ নিষ্ক্রিয় করার পরে একটি সংযোগস্থলের উৎস পর্যন্ত কোনো পথ নেই। অন্য দৃশ্যকল্পগুলো তবুও সমাধান করা হয়। যে দৃশ্যকল্প কনভার্জ করেনি তা তার সর্বশেষ ফলাফল ও একটি বার্তা দেখায়।</li><li>সারণির ওপরের ব্লক, <strong>প্রতিটি দৃশ্যকল্পে একই</strong>, ঘর্ষণ পদ্ধতি, একক, নির্ভুলতা ও সর্বোচ্চ চেষ্টা জানায়। যে সেটিং দৃশ্যকল্পভেদে আলাদা তা ব্লক থেকে বাদ যায়।</li><li>পাস বা ফেলের কোনো সীমা নেই। সংখ্যাগুলো মডেল করা সিস্টেমের নকশা মানদণ্ডের সাথে মিলিয়ে পড়ুন।</li><li><strong>দৃশ্যকল্প ব্যবস্থাপক</strong> এন্ট্রিতে দেওয়া উদাহরণ Net1-এ দৃশ্যকল্প তুলনা করে।</li></ul>';
// The Libraries chapter, in the entry for the Libraries box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_library_box">. Written from the code and held by
// dev/lpn-spike/user-guide-library-harness.js.
$ec_lang['lpn_guide_lib_kinds_term']='প্রতিটি বিভাগে কী থাকে';
$ec_lang['lpn_guide_lib_kinds_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>প্যাটার্ন</strong></td><td>গুণকের একটি তালিকা যা একটি চালানো যতক্ষণ চলে ততক্ষণ পুনরাবৃত্ত হয়, প্রতিটি প্যাটার্ন টাইম স্টেপের জন্য একটি গুণক। একটি নতুন প্যাটার্ন হলো 1-এর 24টি গুণক। একটি স্প্রেডশিট কলাম পেস্ট করলে <strong>গুণক</strong> বাক্স ভরে যায়। ডিফল্ট চাহিদা প্যাটার্ন (ডিফল্ট) দিয়ে চিহ্নিত এবং <strong>সেটিংস</strong>, <strong>হিসাব</strong>, <strong>হাইড্রোলিক্স</strong>-এ বেছে নেওয়া হয়।</td></tr><tr><td><strong>কার্ভ</strong></td><td>চার ধরন, <strong>কার্ভের ধরন</strong> হিসেবে বেছে নেওয়া: <strong>পাম্প হেড</strong>, <strong>পাম্প দক্ষতা</strong>, <strong>ট্যাংক আয়তন</strong> এবং <strong>ভালভ হেড ক্ষতি</strong>। বিন্দুগুলো একটি গ্রিডে লেখা হয় যা পেস্ট করা স্প্রেডশিট কলাম বা EPANET ফাইল থেকে কপি করা লাইন গ্রহণ করে। একটি বিন্দু বা শূন্য প্রবাহ থেকে শুরু হওয়া তিনটি বিন্দুর একটি পাম্প হেড কার্ভ ফিট করা হয়, এবং <strong>সমীকরণ</strong> লাইন ফিটটি দেখায়; একটি বিন্দুকে নকশা বিন্দু হিসেবে পড়া হয়, যার শাটঅফ হেড তার হেডের 1.33334 গুণ এবং সর্বোচ্চ প্রবাহ তার প্রবাহের 2 গুণ, যেভাবে EPANET পড়ে। অন্য যেকোনো পাম্প হেড কার্ভ এবং অন্য প্রতিটি ধরন তাদের বিন্দু সরলরেখা দিয়ে যোগ করে। একটি পাম্প বা ভালভ <strong>বৈশিষ্ট্যসমূহ</strong>-এ তার কার্ভ জানায়, যেখানে কার্ভ তালিকার শেষ বিকল্প, <strong>কার্ভ সম্পাদনা…</strong>, এই বিভাগ খোলে।</td></tr><tr><td><strong>পাইপের ধরন</strong></td><td>ব্যাস, রাফনেস ও বিক্রিয়া সহগের একটি সংজ্ঞা যা একাধিক পাইপ উল্লেখ করে। সংজ্ঞায় একটি বৈশিষ্ট্য ফাঁকা রাখা যায় এবং তখন প্রতিটি পাইপের জন্য লেখা হয়। <strong>বৈশিষ্ট্যসমূহ</strong>-এ, পাইপের ধরন যে মানগুলো জানায় তা নিষ্ক্রিয় থাকে, এবং <strong>পাইপের ধরন থেকে বিচ্ছিন্ন করুন</strong> সেগুলো পাইপে কপি করে এবং পাইপকে ধরনটি ব্যবহার করা বন্ধ করায়।</td></tr><tr><td><strong>ফিটিংস</strong></td><td>ফিটিংসের তালিকা, প্রতিটির একটি পরিমাণসহ, একটি পাইপ বা পাইপের ধরনের জন্য একটি স্থানীয় ক্ষতি সহগ, k, হিসেবে যোগ করা। প্রস্তাবিত ফিটিংস হলো EPANET 2.2 ব্যবহারকারী ম্যানুয়ালের টেবিল 3.3-এর তেরোটি এবং <strong>অন্য ফিটিং</strong>। একটি বেছে নিলে তার সহগ সারিতে কপি হয়, যেখানে তা বদলানো যায়।</td></tr><tr><td><strong>নিয়ন্ত্রণ</strong></td><td>প্রতিটি EPANET সিনট্যাক্সে একটি করে বিবৃতি, যেমন <code>LINK id OPEN IF NODE id BELOW value</code>। প্রতিটির নিচে বাক্সটি জানায় সেটি বোঝা গেছে কি না।</td></tr><tr><td><strong>নিয়ম</strong></td><td>প্রতিটি EPANET সিনট্যাক্সে একাধিক লাইন: RULE, IF, AND, OR, THEN, ELSE এবং PRIORITY। প্রতিটির নিচে বাক্সটি জানায় সেটি পড়া গেছে কি না।</td></tr></tbody></table>';
$ec_lang['lpn_guide_lib_refs_term']='নাম বদল, মোছা এবং কোন কিছু একটি আইটেমকে উল্লেখ করে';
$ec_lang['lpn_guide_lib_refs_def']='<p>একটি ID তার বিভাগে বদলানো হয়। একটি ফাঁকা ID, অথবা একই বিভাগে ইতিমধ্যে ব্যবহৃত একটি ID, গ্রহণ করা হয় না। একটি আইটেমের নাম বদলালে ভিত্তি ও প্রতিটি দৃশ্যকল্পে তার প্রতিটি উল্লেখ সরে যায়। একটি প্যাটার্নের জন্য উল্লেখগুলো হলো একটি সংযোগস্থলের চাহিদা প্যাটার্ন এবং তার প্রতিটি চাহিদা শ্রেণির প্যাটার্ন, একটি গ্রাহকের চাহিদা প্যাটার্ন, একটি জলাধারের হেড প্যাটার্ন, একটি পাম্পের গতি প্যাটার্ন এবং ডিফল্ট চাহিদা প্যাটার্ন।</p><p>ব্যবহারে থাকা একটি প্যাটার্ন মোছা যায়, এবং তার প্রতিটি উল্লেখ সরে যায়। সেটি ডিফল্ট চাহিদা প্যাটার্ন হলে একটি নোটিশ জানায় প্যাটার্নবিহীন সংযোগস্থলগুলো এখন কী ব্যবহার করে। ব্যবহারে থাকা একটি কার্ভ, পাইপের ধরন বা ফিটিংস তালিকা মোছা হয় না। বার্তাটি সেটি ব্যবহারকারী উপাদানগুলোর নাম বলে, এবং আগে প্রতিটিকে অন্য একটি কার্ভ দিতে হবে, অথবা ধরন বা তালিকা থেকে বিচ্ছিন্ন করতে হবে।</p>';
$ec_lang['lpn_guide_lib_scn_term']='লাইব্রেরি ও দৃশ্যকল্প';
$ec_lang['lpn_guide_lib_scn_def']='<p><strong>লাইব্রেরি</strong> প্রতিটি দৃশ্যকল্পে একই। একটি দৃশ্যকল্প একটি উপাদানকে ভিন্ন কার্ভ, পাইপের ধরন, ফিটিংস তালিকা বা প্যাটার্নের দিকে নির্দেশ করতে পারে, যা সেই উপাদানের একটি নিজস্ব মান, কিন্তু একটি আইটেমের বিষয়বস্তুতে নিজস্ব মান দেওয়া যায় না। একটি প্যাটার্ন, কার্ভ, পাইপের ধরন বা ফিটিংস তালিকায় একটি সম্পাদনা প্রতিটি দৃশ্যকল্পের জন্য তা বদলায়, যে দৃশ্যকল্পই খোলা থাকুক। নিয়ন্ত্রণ সেটের ক্ষেত্রেও একই কথা: একটি দৃশ্যকল্প বেছে নেয় কোন নিয়ন্ত্রণ সেট সে ব্যবহার করবে, কিন্তু একটি সেটের ভেতরের নিয়ন্ত্রণ ও নিয়মে একটি সম্পাদনা সেই সেট যে প্রতিটি দৃশ্যকল্প চালায় তার জন্য সেটটি বদলায়। ডিফল্ট চাহিদা প্যাটার্ন একটি আইটেম নয়, একটি সেটিং, এবং একটি দৃশ্যকল্পের নিজের একটি থাকতে পারে।</p><p>খোলা দৃশ্যকল্পে নিষ্ক্রিয় একটি উপাদানের নাম থাকা একটি নিয়ন্ত্রণ বা নিয়ম সেই দৃশ্যকল্পের রানে উপেক্ষিত হয়, এবং <strong>লাইব্রেরি</strong> বাক্স সেটি তালিকাভুক্ত করে। প্রকল্পে নেই এমন একটি উপাদানের নাম থাকা নিয়ন্ত্রণ বা নিয়মও একটি সতর্কতাসহ উপেক্ষিত হয়।</p>';
$ec_lang['lpn_guide_lib_ctl_term']='চালানোয় নিয়ন্ত্রণ ও নিয়ম';
$ec_lang['lpn_guide_lib_ctl_def']='<p>একটি নিয়ন্ত্রণ একটি একক বিবৃতি, যেমন LINK 10 OPEN AT TIME 1। একটি নিয়ম হলো RULE দিয়ে শুরু হওয়া কয়েকটি লাইনের ব্লক। পৃষ্ঠার ভাষা যা-ই হোক, কিওয়ার্ডগুলো ইংরেজিতে এবং সংখ্যাগুলো প্রকল্পের এককে টাইপ করুন। <strong>একটি নিয়ন্ত্রণ যোগ করুন</strong> এই নেটওয়ার্ক থেকে তৈরি একটি বিবৃতি বসায়, সম্পাদনার জন্য প্রস্তুত।</p><p>নিয়ন্ত্রণ ও নিয়ম শুধু বর্ধিত সময়কাল সিমুলেশনে ফলাফল বদলায়, অর্থাৎ যখন <strong>মোট চলার সময়</strong> 0-এর চেয়ে বেশি। কোনোটিই স্থির-অবস্থার সমাধান বদলায় না। দুটোই প্রকল্পের সাথে সংরক্ষিত হয় এবং একটি EPANET ফাইলে লেখা হয়।</p>';
$ec_lang['lpn_guide_lib_import_term']='অন্য প্রকল্প থেকে লাইব্রেরি আমদানি';
$ec_lang['lpn_guide_lib_import_def']='<p><strong>ফাইল</strong>, <strong>আমদানি করুন…</strong>, <strong>লাইব্রেরি…</strong> অন্য একটি প্রকল্প ফাইল খোলে এবং তার থেকে সম্পূর্ণ লাইব্রেরি এই প্রকল্পে কপি করে। যে আইটেমের নাম এখানে ইতিমধ্যে ব্যবহৃত তা বাদ দিয়ে তালিকাভুক্ত করা হয়, তাই এখানে যা আছে তার কিছুই বদলায় না। ফাইল ও প্রকল্প একটি রাশি ভিন্ন এককে জানালে একটি সতর্কতা দেখানো হয়, এবং আইটেমগুলো যেমন লেখা আছে তেমনই আমদানি হয়। যে <strong>পাইপের ধরন</strong> এই প্রকল্পে নেই এমন ফিটিংস তালিকা উল্লেখ করে সেগুলো তালিকাভুক্ত হয়; সমাধানের জন্য একই ফাইল থেকে ফিটিংস লাইব্রেরি আমদানি করুন।</p>';
$ec_lang['lpn_guide_lib_example_def']='<p>Net1 উদাহরণটি খুলুন এবং <strong>পানি</strong>, <strong>লাইব্রেরি</strong> বেছে নিন। <strong>প্যাটার্ন</strong>-এ প্যাটার্ন 1, Demand Pattern আছে, 2:00 ব্যবধানে 12টি গুণকসহ, 24:00 জুড়ে, (ডিফল্ট) দিয়ে চিহ্নিত। <strong>কার্ভ</strong>-এ কার্ভ 1, Pump Curve for Pump 9 আছে, এক বিন্দুর একটি <strong>পাম্প হেড</strong> কার্ভ, 250 ft-এ 1500 gpm। <strong>নিয়ন্ত্রণ</strong>-এ দুটি বিবৃতি আছে: প্রথমটি নোড 2 110-এর নিচে নামলে লিংক 9 খোলে, এবং দ্বিতীয়টি নোড 2 140-এর ওপরে উঠলে তা বন্ধ করে। <strong>নিয়ম</strong>-এ দুটি নিয়ম আছে যা ঘড়ির সময় এবং ট্যাংক 2-এর স্তর পরীক্ষা করে।</p><p><strong>পানি</strong>, <strong>চালান</strong>, তারপর <strong>পানি</strong>, <strong>প্রতিবেদন</strong>, <strong>অবস্থার পরিবর্তন</strong> বেছে নিন। পাম্প L9 এখন 10:00-এ বন্ধ, 15:00-এ খোলা, এবং 21:00-এ বন্ধ, আর ট্যাংক N2 এখন 22:00-এ খালি হচ্ছে। <strong>নিয়ন্ত্রণ</strong>-এ দ্বিতীয় নিয়ন্ত্রণে 140 বদলে 135 করুন এবং আবার <strong>পানি</strong>, <strong>চালান</strong> বেছে নিন। শেষ বন্ধ হওয়া 20:00-এ সরে যায়, এবং ট্যাংক N2 এখন 21:00-এ খালি হচ্ছে।</p>';
$ec_lang['lpn_guide_lib_notes_def']='<ul><li>একটি প্যাটার্ন একটি চালানো যতক্ষণ চলে ততক্ষণ পুনরাবৃত্ত হয়, তাই এটিকে পুরো চালানো জুড়ে থাকতে হয় না।</li><li>একটি EPANET ফাইলে পাইপের ধরন বা ফিটিংস তালিকার কোনো জায়গা নেই। ফাইল প্রতিটি পাইপ যে সংখ্যা পড়ে তা বহন করে, এবং রপ্তানি বলে কোন পাইপগুলো সমতল করা হয়েছে।</li><li><strong>লাইব্রেরি</strong> বাক্সের অবস্থান ও আকার এই ব্রাউজারে রাখা হয়। আইটেমগুলো প্রকল্পের সাথে সংরক্ষিত হয়।</li></ul>';
// The Properties chapter, in the entry for the Properties box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_popup">. Held by dev/lpn-spike/user-guide-properties-harness.js.
$ec_lang['lpn_guide_prop_open_term']='বৈশিষ্ট্য খোলা';
$ec_lang['lpn_guide_prop_open_def']='<p><strong>নির্বাচন</strong> মোডে, একটি নোড, লিংক, টেক্সট বা গ্রাহকের পাশে, অথবা বাক্সটি সর্বশেষ যেখানে সরানো হয়েছিল সেখানে, <strong>বৈশিষ্ট্যসমূহ</strong> খুলতে সেটিতে ক্লিক করুন। নির্বাচনে আরেকটি উপাদান যোগ করতে Shift-ক্লিক করুন। একাধিক উপাদান নির্বাচিত থাকলে বাক্সটি সেগুলোর সবগুলোতে একসাথে কী সেট করা যায় তা তালিকাভুক্ত করে (নিচে একাধিক উপাদান নির্বাচিত দেখুন)। একটি আকৃতির <strong>বৈশিষ্ট্যসমূহ</strong> বাক্স নেই, কারণ তার বিন্দুগুলো মানচিত্রে সম্পাদনা করা হয়।</p><p>একটি নোড বা লিংকের রাইট-ক্লিক মেনুতে <strong>বৈশিষ্ট্য কপি করুন</strong>, <strong>নির্বাচনে বৈশিষ্ট্য পেস্ট করুন</strong> এবং <strong>সময় সিরিজ গ্রাফ</strong> আছে। টাচ স্ক্রিনে একই মেনুর জন্য উপাদানটি চেপে ধরে রাখুন। <strong>সময় সিরিজ গ্রাফ</strong>-এর জন্য বর্ধিত-সময়কালের সিমুলেশনের ফলাফল দরকার।</p>';
$ec_lang['lpn_guide_prop_edit_term']='একটি মান সম্পাদনা';
$ec_lang['lpn_guide_prop_edit_def']='<p>ঘর ছেড়ে বেরিয়ে বা Enter চেপে ঘরটি চূড়ান্ত করলে মান কার্যকর হয়। এটি তার লেবেলে উল্লিখিত এককে, কোনো রূপান্তর ছাড়া পড়া হয়, এবং মানচিত্র লেবেল, <strong>টেবিল</strong> ও ফলাফল তা অনুসরণ করে। গণনা করা মান শুধু পড়ার সারি, টাইপ করার কোনো বাক্স নেই। একটি লিংকের জন্য এগুলো তার ইনপুটের পরে আসে, এবং একটি নোডের জন্য ইনপুটের মধ্যে বসে। এগুলো সর্বশেষ গণনার ফলাফল, দেখানো সময়ে, এবং <strong>স্বয়ংক্রিয়ভাবে পুনরায় গণনা করুন</strong>-এর টিক সরানো থাকলে এগুলো সর্বশেষ <strong>চালান</strong>-এর।</p><p>একটি পাইপের ধরন ব্যবহার করা পাইপ ধরনটি যে মানগুলো জানায় তা নিষ্ক্রিয় দেখায়। সেই মানগুলো পাইপে কপি করে সেখানে সম্পাদনা করতে <strong>পাইপের ধরন থেকে বিচ্ছিন্ন করুন</strong>-এ ক্লিক করুন।</p>';
$ec_lang['lpn_guide_prop_id_term']='ID';
$ec_lang['lpn_guide_prop_id_def']='<p>ID শিরোনাম বারে সম্পাদনা করা হয়। এতে স্পেস বা উদ্ধৃতি চিহ্ন থাকতে পারে না, এবং একটি নোডের ID অন্য নোডের ID হতে পারে না, একটি লিংকেরও অন্য লিংকের ID নয়। একটি নোড ও একটি লিংকের একই ID থাকতে পারে। প্রত্যাখ্যাত একটি ID পুরোনোটি যেমন ছিল তেমন রেখে একটি বার্তা দেখায়। একটি উপাদানের নাম বদলালে তার দৃশ্যকল্পের নিজস্ব মানগুলো তার সাথে যায়।</p>';
$ec_lang['lpn_guide_prop_scn_term']='একটি দৃশ্যকল্পে';
$ec_lang['lpn_guide_prop_scn_def']='<p>ভিত্তি ছাড়া অন্য একটি দৃশ্যকল্পে, দৃশ্যকল্প নিজস্ব মান দিয়ে বদলাতে পারে এমন একটি মানে সম্পাদনা খোলা দৃশ্যকল্পের নিজস্ব মান হিসেবে সংরক্ষিত হয়, এবং সারিটির বাঁয়ে চিহ্ন পড়ে। <strong>দৃশ্যকল্প ব্যবস্থাপক</strong> এন্ট্রি চিহ্নগুলো বর্ণনা করে এবং কোনগুলো প্রতিটি দৃশ্যকল্পে একই তা তালিকাভুক্ত করে: ID, <strong>বিবরণ</strong> ও <strong>ট্যাগ</strong> তাই। একটি গ্রাহকের কোনো দৃশ্যকল্প মান নেই। দৃশ্যকল্প বদলালে <strong>বৈশিষ্ট্যসমূহ</strong> একই উপাদানে খোলা থাকে, এখন খোলা দৃশ্যকল্পের মান দেখিয়ে।</p>';
$ec_lang['lpn_guide_prop_multi_term']='একাধিক উপাদান নির্বাচিত';
$ec_lang['lpn_guide_prop_multi_def']='<p>শিরোনামে যেমন লেখা থাকে 2 নির্বাচিত। নির্বাচনের প্রতিটি উপাদান ধরনের জন্য বাক্সে একটি করে বিভাগ থাকে, ধরনের নাম এবং সেই ধরনের উপাদানের সংখ্যা সহ শিরোনাম, যেমন পাইপ (2), এবং প্রতিটি বিভাগ ভাঁজ করা যায়। একটি বিভাগ সেই বৈশিষ্ট্যগুলো তালিকাভুক্ত করে যা <strong>টেবিল</strong>-এ কলাম হিসেবে আছে এবং যা তার প্রতিটি উপাদানে সেট করা যায়। ফলাফল এবং পাইপের ধরন যে মান জানায় তা তালিকাভুক্ত নয়। একটি সারি উপাদানগুলো যে মান ভাগ করে তা দেখায়, অথবা যেখানে তারা আলাদা সেখানে বিভিন্ন।</p><p>একটি সারিতে মান লিখলে নির্বাচনে সেই ধরনের প্রতিটি উপাদানে তা সেট হয়। যে সারি ছোঁয়া হয়নি তা কিছু লেখে না। একটি নোটিশ গণনা জানায়, যেমন 2-এ ব্যাস (in) সেট করা হয়েছে, এবং একবার <strong>পূর্বাবস্থায় ফিরুন</strong> দিলে পুরো সারিটি ফেরে। ভিত্তি ছাড়া অন্য দৃশ্যকল্পে মানগুলো নিজস্ব মান হিসেবে সংরক্ষিত হয়।</p>';
$ec_lang['lpn_guide_prop_example_def']='<p>Net1 উদাহরণটি খুলুন এবং পাইপ 10-এ ক্লিক করুন। <strong>বৈশিষ্ট্যসমূহ</strong> তার ইনপুট এবং তারপর দেখানো সময়ে ফলাফল তালিকাভুক্ত করে: <strong>প্রবাহ</strong> 1866.2 gpm, <strong>বেগ</strong> 2.4 ft/sec এবং <strong>হেড ক্ষতি</strong> 19.12 ft H2O।</p><p>পাইপ 113-এ ক্লিক করুন এবং পাইপ 31-এ Shift-ক্লিক করুন। শিরোনামে লেখা থাকে 2 নির্বাচিত, একমাত্র বিভাগ পাইপ (2), এবং <strong>ব্যাস</strong> বিভিন্ন দেখায়, কারণ পাইপ 31 হলো 6 in. এবং পাইপ 113 হলো 8 in.। <strong>ব্যাস</strong>-এর জন্য 10 লিখুন। নোটিশে লেখা থাকে 2-এ <strong>ব্যাস</strong> (in) সেট করা হয়েছে, দুটি পাইপই 10 in., এবং একটি <strong>পূর্বাবস্থায় ফিরুন</strong> সেগুলোকে 6 ও 8 in.-এ ফেরায়।</p>';
// The Settings chapter, in the entry for the Settings box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_settings_box">. Held by dev/lpn-spike/user-guide-settings-harness.js.
$ec_lang['lpn_guide_set_where_term']='বিভাগ, এবং সেটিংস কোথায় সংরক্ষিত হয়';
$ec_lang['lpn_guide_set_where_def']='<p>বাক্সের বাঁয়ের তালিকা একটি বিভাগ বা উপশিরোনামে যায়। বিভাগগুলো হলো <strong>ভিজ্যুয়ালাইজেশন</strong> (<strong>নোড লেবেল</strong>, <strong>নোডের রঙ</strong>, <strong>লিংক লেবেল</strong>, <strong>লিংকের রঙ</strong>, <strong>গ্রাহক</strong> এবং <strong>সব</strong>), <strong>মানচিত্র</strong>, <strong>পৃষ্ঠা</strong>, <strong>উপাদান</strong> (<strong>ID উপসর্গ</strong>, <strong>শুরুর মান</strong> এবং <strong>কাস্টম বৈশিষ্ট্য</strong>), <strong>হিসাব</strong> (<strong>সমাধানকারী</strong>, <strong>একক</strong>, <strong>সময়</strong>, <strong>হাইড্রোলিক্স</strong>, <strong>শক্তি</strong> এবং <strong>পানির গুণমান</strong>) এবং <strong>কৃতজ্ঞতা</strong>। প্রতিটি উপশিরোনাম জানায় এর সেটিংস <strong>প্রকল্পের সাথে সংরক্ষিত</strong> নাকি <strong>এই ব্রাউজারে সংরক্ষিত</strong>। <strong>পৃষ্ঠা</strong>-র সেটিংস এবং <strong>সমাধানকারী</strong>-এর একটি সারি, <strong>চালানোর অগ্রগতির বাক্স দেখান</strong>, যা সারিটিতেই <strong>এই ব্রাউজারে সংরক্ষিত</strong> বলে চিহ্নিত, এগুলো ছাড়া সবকিছু প্রকল্পের সাথে সংরক্ষিত হয়।</p><p><strong>টেবিল</strong>-এর <strong>সেটিংস</strong> ট্যাব একই সেটিংস সারি হিসেবে তালিকাভুক্ত করে, তাদের <strong>বিভাগ</strong> ও <strong>মান</strong>সহ, তাই একটি সেটিং সেখানেও খুঁজে যাচাই করা যায়।</p>';
$ec_lang['lpn_guide_set_search_term']='অনুসন্ধান';
$ec_lang['lpn_guide_set_search_def']='<p><strong>সেটিংস অনুসন্ধান করুন</strong>-এ এক বা একাধিক শব্দ লিখলে শুধু সেই সেটিংসগুলো তালিকাভুক্ত হয় যেগুলোর নামে বা টিপে সব শব্দ আছে। একটি শিরোনামের সাথে মেলা শব্দ সেই শিরোনামের অধীনের প্রতিটি সেটিং দেখায়। উদাহরণস্বরূপ, opacity <strong>প্রতীকের অস্বচ্ছতা (0 থেকে 1)</strong> এবং <strong>পটভূমি চিত্রের অস্বচ্ছতা (0 থেকে 1)</strong> তালিকাভুক্ত করে; opacity symbol শুধু প্রথমটি; এবং sprinklers <strong>এমিটার সূচক</strong> তালিকাভুক্ত করে, যার টিপে sprinklers আছে অথচ নামে নেই। অনুসন্ধান কোনো সেটিং বদলায় না।</p>';
$ec_lang['lpn_guide_set_scn_term']='একটি দৃশ্যকল্পে সেটিংস';
$ec_lang['lpn_guide_set_scn_def']='<p>ভিত্তি ছাড়া অন্য একটি দৃশ্যকল্পে, দৃশ্যকল্প নিজস্ব মান দিয়ে বদলাতে পারে এমন সেটিংয়ে টাইপ করা মান নিজস্ব মান হিসেবে সংরক্ষিত হয়, এবং সারিটি একটি ভরাট বিন্দু দিয়ে চিহ্নিত হয়। একটি ত্রিভুজ এমন একটি সেটিং চিহ্নিত করে যা খোলা দৃশ্যকল্পের নিচের দৃশ্যকল্পগুলো নিজস্ব মান দিয়ে বদলায়। <strong>দৃশ্যকল্প ব্যবস্থাপক</strong> এন্ট্রি তালিকাভুক্ত করে কোন সেটিং নিজস্ব মান দিয়ে বদলানো যায়। একক প্রতিটি দৃশ্যকল্পে একই। ডিফল্ট পুনরুদ্ধার করুন ভিত্তির বাইরে ধূসর থাকে, এবং এই নতুন-উপাদান মানগুলো প্রতিটি বিদ্যমান উপাদানে প্রয়োগ করুন সেখানে প্রত্যাখ্যাত হয়, কারণ এটি অঙ্কনকেই বদলায়।</p>';
$ec_lang['lpn_guide_set_units_term']='একটি একক বদলানো';
$ec_lang['lpn_guide_set_units_def']='<p><strong>একক</strong>-এ প্রতিটি রাশির নিজস্ব একক আছে। প্রকল্পের মান সেই এককে লেখা থাকলে, তা বদলানোর আগে একটি প্রশ্ন করা হয়। <strong>রূপান্তর করুন</strong> সংখ্যাগুলো রূপান্তর করে নতুন করে লেখে, আপনার দেওয়া <strong>দশমিক</strong> পর্যন্ত রাউন্ড করে (ফাঁকা মানে রাউন্ডিং নেই), যাতে নেটওয়ার্ক ভৌতভাবে একই থাকে; একবার <strong>পূর্বাবস্থায় ফিরুন</strong> দিলে সংখ্যা ও একক দুটোই ফিরে আসে। <strong>রেখে দিন</strong> প্রতিটি সংখ্যা যেমন টাইপ করা তেমন রাখে এবং নতুন এককে পড়ে। <strong>বাতিল</strong> সবকিছু যেমন ছিল তেমন রাখে।</p><p>Net1-এ উদাহরণ: <strong>একক</strong>-এ <strong>ব্যাস</strong>-এর জন্য mm বেছে নিন। ঘরটি ফাঁকা থাকলে <strong>রূপান্তর করুন</strong> 13টি মান নতুন করে লেখে, এবং পাইপ 10 পড়ে 457.2 mm। <strong>রেখে দিন</strong> 13টি মান ছেড়ে দেয়, এবং পাইপ 10 পড়ে 18 mm।</p>';
$ec_lang['lpn_guide_set_assets_term']='নতুন উপাদান, এবং বিদ্যমান উপাদানে মান প্রয়োগ';
$ec_lang['lpn_guide_set_assets_def']='<p><strong>ID উপসর্গ</strong> ও <strong>শুরুর মান</strong> এখন থেকে আঁকা উপাদানের জন্য। এগুলো ইতিমধ্যে আঁকা উপাদান বদলায় না। একটি <strong>ID উপসর্গ</strong>-এর পাশের <strong>সব কিছুতে প্রয়োগ করুন</strong> সেই ধরনের প্রতিটি বিদ্যমান উপাদানকে উপসর্গ দিয়ে শুরু হওয়া একটি ID দেয়; প্রতিটি তার নম্বর রাখে, এবং যে ID সংখ্যা দিয়ে শেষ হয় না তা বদলায় না। এই নতুন-উপাদান মানগুলো প্রতিটি বিদ্যমান উপাদানে প্রয়োগ করুন একটি প্রশ্নের পরে প্রতিটি বিদ্যমান উপাদানের সেই বৈশিষ্ট্যগুলো প্রতিস্থাপন করে, কিন্তু শুধু সেই বৈশিষ্ট্যগুলোর জন্য যাদের লেবেল মানচিত্রে দেখানো হচ্ছে। <strong>পূর্বাবস্থায় ফিরুন</strong> তা ফেরায়।</p>';
$ec_lang['lpn_guide_set_reset_term']='ডিফল্ট পুনরুদ্ধার করুন এবং এই পৃষ্ঠার সবকিছু মুছে ফেলুন';
$ec_lang['lpn_guide_set_reset_def']='<p>ডিফল্ট পুনরুদ্ধার করুন আগে জিজ্ঞাসা করে, তারপর খোলা প্রকল্পের <strong>ID উপসর্গ</strong>, নতুন-উপাদান মান, সমাধানকারীর সেটিংস, মানচিত্রের চেহারা, লিজেন্ডের অবস্থান এবং দৃশ্যমান লেবেল তাদের আসল মানে ফিরিয়ে দেয়। নেটওয়ার্ক বদলায় না, অন্য প্রকল্প প্রভাবিত হয় না, এবং একবার <strong>পূর্বাবস্থায় ফিরুন</strong> দিলে সেটিংস ফিরে আসে।</p><p><strong>এই পৃষ্ঠার সবকিছু মুছে ফেলুন</strong> আগে জিজ্ঞাসা করে, তারপর এই ব্রাউজারে সংরক্ষিত প্রতিটি প্রকল্প, প্রতিটি পটভূমি চিত্র, সব সেটিংস এবং এককের পছন্দ মুছে ফেলে, এবং পৃষ্ঠাটি এমনভাবে পুনরায় লোড করে যেমন একজন নতুন দর্শক দেখবেন। এটি ফেরানো যায় না।</p>';
// The Toolbar chapter (Task 785), terms in the Toolbar section above its rows. Held by
// dev/lpn-spike/user-guide-toolbar-harness.js.
$ec_lang['lpn_guide_tb_row_term']='একটি সারি পড়া';
$ec_lang['lpn_guide_tb_row_def']='<p>প্রতিটি সারি একটি টুলবার বোতাম, স্ট্রিপের ক্রম অনুযায়ী, গোষ্ঠীগুলোর মাঝে একটি রেখা সহ। একটি সারি বোতামের আইকন, নাম ও টিপ দেখায়, তারপর তার কী। যেখানে একটি মেনু সারি একই কাজ করে, সেখানে সারিটি আরও শব্দটি দিয়ে মেনুর পথও দেখায়। একটি সারিতে ক্লিক করলে টুলবারের বোতামটি নির্দেশ করা হয়। এটি কখনো বোতামটি চালায় না। বোতামটি পর্দায় না থাকলে, সারিটি একই কাজ করা মেনু সারিটি খোলে।</p>';
$ec_lang['lpn_guide_tb_dim_term']='ধূসর নাম';
$ec_lang['lpn_guide_tb_dim_def']='<p>একটি ধূসর নাম এমন একটি বোতামের যা এখন পর্দায় নেই। পর্দায় থাকা একটি বোতাম ধূসর নয়, সেই মুহূর্তে তা কাজ করতে পারুক বা না পারুক। <strong>স্বয়ংক্রিয়ভাবে পুনরায় গণনা করুন</strong>-এ টিক দেওয়া থাকলে <strong>চালান</strong> ধূসর থাকে, কারণ ওই সেটিংয়ের টিক সরানো থাকলেই শুধু বোতামটি দেখা যায়।</p><p>খাড়া মোডে একটি ফোনে, শুধু পাঁচটি চালানোর নিয়ন্ত্রণ টুলবারে থাকে। অন্য প্রতিটি নাম ধূসর, এবং একটিতে ক্লিক করলে একই কাজ করা মেনু সারিটি খোলে। <strong>নিচের প্যানেল</strong> বোতামের কোনো মেনু সারি নেই, তাই তার সারি শুধু বলতে পারে যে নিয়ন্ত্রণটি পর্দায় নেই।</p>';
$ec_lang['lpn_guide_tb_two_term']='কোণে ত্রিভুজ থাকা বোতাম';
$ec_lang['lpn_guide_tb_two_def']='<p><strong>সম্পূর্ণ অঙ্কন দেখান</strong> এবং <strong>একটি উইন্ডো নির্বাচন করুন</strong>-এর নিচের ডান কোণে একটি ছোট ত্রিভুজ আছে। মাঝে কিছু না চেপে বোতামটি দ্বিতীয়বার চাপলে তা বদলে যায়: <strong>সম্পূর্ণ অঙ্কন দেখান</strong> হয়ে যায় <strong>জুম উইন্ডো</strong>, এবং <strong>একটি উইন্ডো নির্বাচন করুন</strong> উইন্ডো, লাসো ও বহুভুজ আকারের মধ্যে ঘোরে। <strong>সম্পূর্ণ অঙ্কন দেখান</strong>-এর কোণে ক্লিক করলে দৃশ্য না মিলিয়ে সঙ্গে সঙ্গে <strong>জুম উইন্ডো</strong> চালু হয়।</p>';
// The Menus chapter (Task 785), two terms after the ruled keys table. Held by dev/lpn-spike/user-guide-menus-harness.js.
$ec_lang['lpn_guide_mn_list_term']='মেনু তালিকা পড়া';
$ec_lang['lpn_guide_mn_list_def']='<p>তালিকাটি মেনুগুলো থেকেই আঁকা: <strong>ফাইল</strong>, <strong>সম্পাদনা</strong>, <strong>মানচিত্র</strong>, <strong>পানি</strong> ও <strong>সহায়তা</strong>, প্রতিটি নিজের শিরোনামের অধীনে, একটি ফ্লাই-আউটের সারিগুলো যে সারি সেটি খোলে তার নিচে ভেতরে সরানো এবং গোষ্ঠীগুলোর মাঝে একটি রেখা সহ। এখন লুকানো সারি, একটি মেনুর ভেতরের শিরোনাম, এবং প্রকল্প বা ব্রাউজার থেকে নাম নেওয়া সারি, যেমন দৃশ্যকল্পের নাম, বাদ যায়। এটি একটি ফ্লাই-আউট পর্যন্ত যায়, এবং ভাষা মেনুর কোনো এন্ট্রি নেই। এখন নিষ্ক্রিয় একটি সারি তবুও তালিকাভুক্ত থাকে, নিষ্ক্রিয় বোঝানোর কোনো চিহ্ন ছাড়া। একটি সারিতে ক্লিক করলে সেই সারিটি নির্দেশ করে মেনু ও ফ্লাই-আউট খোলে। এটি কখনো সারিটি চালায় না।</p>';
$ec_lang['lpn_guide_mn_kbd_term']='কীবোর্ড থেকে মেনু';
$ec_lang['lpn_guide_mn_kbd_def']='<p>Alt+Shift-এর পরের অক্ষরগুলো নির্দিষ্ট অবস্থানের কী, F <strong>ফাইল</strong>ের জন্য, E <strong>সম্পাদনা</strong>র জন্য, M <strong>মানচিত্র</strong>ের জন্য, W <strong>পানি</strong>র জন্য, H <strong>সহায়তা</strong>র জন্য এবং L ভাষার জন্য, প্রতিটি কীবোর্ড লেআউটে ও প্রতিটি ভাষায়। F10-এর পরে, একটি মেনুর অক্ষর একাই তা খোলে, এবং মেনু বারে Esc ফোকাস যেখানে ছিল সেখানে ফিরিয়ে দেয়।</p><p>যে সারি শুধু পয়েন্টার দিয়ে ব্যবহার করা যায় তাদের কোনো অক্ষর নেই, এবং তীর কী সেগুলো এড়িয়ে যায়। এর মধ্যে আছে <strong>শীর্ষবিন্দুসমূহ</strong>, তিনটি এলাকা নির্বাচন, <strong>সন্নিবেশ</strong> টুল, <strong>জুম উইন্ডো</strong> এবং <strong>স্ক্রিনশট</strong>।</p>';
// The Map chapter (Task 785): terms after the ruled keys table. Held by dev/lpn-spike/user-guide-map-harness.js.
$ec_lang['lpn_guide_map_undo_term']='পূর্বাবস্থায় ফিরুন ও পুনরায় করুন';
$ec_lang['lpn_guide_map_undo_def']='<p>Ctrl+Z শেষ পরিবর্তন ফেরায়, এবং Ctrl+Y বা Ctrl+Shift+Z তা আবার করে। একটি <strong>টেবিল</strong> ঘরে, ঘর শুধু নির্বাচিত থাকাকালে কী প্রকল্পের, এবং টাইপ শুরু হলে ঘরের লেখার। পৃষ্ঠা শেষ 20টি ধাপ রাখে, শুধু মেমোরিতে, এবং প্রকল্প বদলালে সেগুলো মুছে যায়। একটি ধাপ অঙ্কনের সাথে দৃশ্যকল্প, খোলা দৃশ্যকল্প ও একক ফিরিয়ে আনে।</p>';
$ec_lang['lpn_guide_map_del_def']='<p>Delete বা Backspace নির্বাচন মোছে, একটি ঘরে টাইপ করার সময় বাদে, যেখানে কী ঘরের টেক্সট সম্পাদনা করে। কিছু নির্বাচিত না থাকলে Delete জানায় যে কিছু নির্বাচিত নেই, এবং Backspace কিছু করে না। একবার <strong>পূর্বাবস্থায় ফিরুন</strong> দিলে একাধিক উপাদান মোছা ফিরে আসে। ভিত্তি ছাড়া অন্য দৃশ্যকল্পে, Delete ভিত্তিতে থাকা কোনো উপাদান সরায় না; <strong>দৃশ্যকল্প ব্যবস্থাপক</strong> এন্ট্রি বর্ণনা করে এটি কী করে।</p>';
$ec_lang['lpn_guide_map_esc_term']='Esc';
$ec_lang['lpn_guide_map_esc_def']='<p>একটি মেনু, পুল-ডাউন বা বাক্স বন্ধ করা Esc আর কিছু করে না। <strong>বৈশিষ্ট্যসমূহ</strong>, <strong>সেটিংস</strong> ও <strong>লাইব্রেরি</strong> বাক্স শুধু তখনই বন্ধ হয় যখন ফোকাস বাক্সে থাকে এবং পয়েন্টার তার ওপর থাকে। এগুলোর কোনোটি খোলা না থাকলে, Esc সক্রিয় টুলকে <strong>নির্বাচন</strong>-এ ফেরায়, এবং <strong>নির্বাচন</strong>-এ তা নির্বাচন সরায়। অর্ধেক আঁকা একটি পাইপ বাতিল করতে একটি Esc লাগে এবং <strong>নির্বাচন</strong>-এ ফিরতে দ্বিতীয়টি। একটি ঘরে, Esc ঘরের।</p>';
$ec_lang['lpn_guide_map_letters_term']='অক্ষর, অঙ্ক ও জুম কী';
$ec_lang['lpn_guide_map_letters_def']='<p>W <strong>জুম উইন্ডো</strong> শুরু করে, A একটি এলাকা নির্বাচন শুরু করে (আবার A চাপলে উইন্ডো, লাসো ও বহুভুজ ঘোরে), এবং F একটি চিত্র আঁকে। প্লাস বা সমান কী জুম ইন করে, এবং মাইনাস কী জুম আউট করে, এক চাকা ধাপে। অন্য কী এগুলোকে শর্টকাট বানালে, যেমন Ctrl+C, এই কী এবং 0 থেকে 9 অঙ্কগুলো মানচিত্রে কিছু করে না, একটি ঘরে টাইপ করার সময় কিছু করে না, এবং খোলা মেনুর অক্ষরগুলো তার সারিগুলোর জন্য ছেড়ে দেয়। একটি নির্বাচিত <strong>টেবিল</strong> ঘরে টাইপ করা অঙ্ক টুল বেছে নেওয়ার বদলে ঘরটি ওভাররাইট করে।</p>';
// The Tables chapter (Task 785): terms after the two ruled key tables. Held by dev/lpn-spike/user-guide-tables-harness.js.
$ec_lang['lpn_guide_tbl_tabs_term']='ট্যাবগুলো';
$ec_lang['lpn_guide_tbl_tabs_def']='<p>প্যানটি খুলতে <strong>নিচের প্যানেল</strong> বোতামে ক্লিক করুন অথবা <strong>পানি</strong>, <strong>টেবিল</strong> বেছে নিন। এর ট্যাবগুলো, বাঁ থেকে ডানে, হলো <strong>জাংশন</strong>, <strong>জলাধার</strong>, <strong>ট্যাংক</strong>, <strong>পাইপ</strong>, <strong>পাম্প</strong>, <strong>ভালভ</strong>, টেক্সট, <strong>গ্রাহক</strong>, <strong>চিত্র</strong>, <strong>সেটিংস</strong>, <strong>দৃশ্যকল্প</strong>, <strong>সময় সিরিজ</strong>, <strong>প্রোফাইল</strong>, <strong>ফ্রিকোয়েন্সি</strong> এবং <strong>প্রবাহের ভারসাম্য</strong>। <strong>সাধারণ মোড</strong>-এর টিক সরানো থাকলে <strong>দৃশ্যকল্প</strong> ট্যাব দেখানো হয়। কলামের প্রস্থ, ক্রম ও দৃশ্যমানতা এই ব্রাউজারে রাখা হয়, প্রকল্পে নয়।</p>';
$ec_lang['lpn_guide_tbl_cell_term']='একটি ঘর নির্বাচন, লেখা ও সম্পাদনা';
$ec_lang['lpn_guide_tbl_cell_def']='<p>একটি ঘর তিনটি অবস্থার একটিতে থাকে। যখন তা শুধু নির্বাচিত, তীর কী ঘর থেকে ঘরে যায়, এবং Ctrl+Z প্রকল্পের <strong>পূর্বাবস্থায় ফিরুন</strong>। একটি নির্বাচিত ঘরের ওপর একটি অক্ষর টাইপ করলে একটি এন্ট্রি শুরু হয়: টাইপ করা লেখা মানটি প্রতিস্থাপন করে, এবং একটি তীর কী তা চূড়ান্ত করে পরের ঘরে যায়। F2 বা ডাবল-ক্লিক ঘরটি সম্পাদনার জন্য খোলে: ক্যারেট মানের ভেতরে থাকে, এবং তীর কী ক্যারেট সরায়। একটি এন্ট্রিতে ও একটি সম্পাদনায়, Ctrl+Z টাইপ করা ফেরায়। Esc এন্ট্রি বা সম্পাদনা বাতিল করে এবং ঘরটি নির্বাচিত রাখে।</p>';
$ec_lang['lpn_guide_tbl_fill_term']='ভরাট, ফিল্টার ও দৃশ্যকল্প';
$ec_lang['lpn_guide_tbl_fill_def']='<p>Ctrl+D একটি নির্বাচিত পরিসর তার ওপরের সারি থেকে নিচে ভরে, এবং Ctrl+Enter তা সক্রিয় ঘরের মান দিয়ে ভরে। দুটোই <strong>ID</strong> কলাম ও শুধু-পড়ার ঘর ছেড়ে যায়, এবং একটি নোটিশ জানায় কতগুলো ঘর ভরা হয়েছে এবং কতগুলো বদলায়নি। Ctrl+Shift+L শুধু মানচিত্রে নির্বাচিত উপাদান দেখায়। একটি ফিল্টার চালু থাকলে, Ctrl+A ও Ctrl+D শুধু দেখানো সারিগুলোতে কাজ করে, এবং সম্পাদনা করে যে সারি আর মেলে না সেটি ফিল্টার আবার প্রয়োগ না হওয়া পর্যন্ত থাকে।</p><p>ভিত্তি ছাড়া অন্য একটি দৃশ্যকল্পে, একটি ঘর সম্পাদনা, Ctrl+D, Ctrl+Enter এবং একটি পেস্ট খোলা দৃশ্যকল্পের নিজস্ব মান হিসেবে সংরক্ষিত হয়।</p>';
// The Boxes chapter (Task 785): terms after Tom's two paragraphs. Held by dev/lpn-spike/user-guide-boxes-harness.js.
$ec_lang['lpn_guide_bx_dock_term']='ডকিং ও ট্যাব';
$ec_lang['lpn_guide_bx_dock_def']='<p>একটি বাক্সের শিরোনাম বারের কোণে <strong>মানচিত্রের বামে ডক করুন</strong>, <strong>মানচিত্রের ডানে ডক করুন</strong> এবং <strong>ভাসমান</strong> আছে, আর বাক্সটি ডক হওয়ার পরে <strong>স্বয়ংক্রিয়ভাবে লুকান</strong>। একটি ডক করা বাক্স মানচিত্রের পাশের একটি কলাম। <strong>স্বয়ংক্রিয়ভাবে লুকান</strong> থাকলে, এটি মানচিত্রের প্রান্তের একটি সরু স্ট্রিপে একটি ট্যাব। মাউস বা পেনে 150 ms পরে হোভারে, অথবা একটি ক্লিক বা ট্যাপে ট্যাবটি বাক্স খোলে। পয়েন্টার বাক্স ছেড়ে গেলে এবং ফোকাস তার ভেতরে না থাকলে, বাইরে যেকোনো জায়গায় চাপলে, অথবা Esc চাপলে বাক্সটি তার ট্যাবে গুটিয়ে যায়। একটি গুটানো বাক্স তবুও খোলা। একটি মেনু সারি বা টুলবার বোতাম যা এটি খোলে তা এটিকে ট্যাব থেকে বের করে আনে।</p><p>একটি ডক করা বাক্সকে শিরোনাম বার ধরে টানলে তা ভাসমান হয় এবং স্বয়ংক্রিয়ভাবে লুকান বন্ধ হয়। একই পাশে ডক করা বাক্সগুলো একটি প্রস্থ ভাগ করে, এবং মানচিত্র কমপক্ষে 320 px রাখে। ট্যাবগুলো টেনে, অথবা একটি ফোকাস করা ট্যাবে Alt+Up বা Alt+Down চেপে, পুনর্বিন্যাস করা হয়।</p>';
$ec_lang['lpn_guide_bx_keep_term']='একটি বাক্স কী মনে রাখে';
$ec_lang['lpn_guide_bx_keep_def']='<p>প্রতিটি বাক্স এই ব্রাউজারে রাখে সে কোথায় ভাসে, তার আকার, সে খোলা কি না, তার ডক পাশ, সে স্বয়ংক্রিয়ভাবে লুকায় কি না, তার ডক করা প্রস্থ এবং তার ট্যাবের স্থান। <strong>বৈশিষ্ট্যসমূহ</strong>, <strong>গুরুত্ব বিশ্লেষণ</strong>, <strong>চাহিদা স্কেলিং</strong> এবং <strong>ক্যালিব্রেশন</strong> শুধু তাদের ডক পাশ, স্বয়ংক্রিয়ভাবে লুকানো, ট্যাবের স্থান এবং খোলা কি না রাখে; তারা কোথায় ভাসে তা একটি পৃষ্ঠা লোড পর্যন্ত থাকে। সংরক্ষিত লেআউট নেই এমন একটি ব্রাউজার কিছু বাক্স ট্যাব হিসেবে ডক করে শুরু হয়, এবং একটি বাক্স বদলানো পর্যন্ত কিছু সংরক্ষিত হয় না।</p>';
$ec_lang['lpn_guide_bx_phone_term']='একটি ফোনে';
$ec_lang['lpn_guide_bx_phone_def']='<p>640 px বা তার চেয়ে সংকীর্ণ হলে, একটি ডক করা বাক্স সবসময় একটি স্বয়ংক্রিয়ভাবে লুকানো ট্যাব, এবং তা মানচিত্রের ওপর একটি প্যানেল হিসেবে খোলে। কিছুই স্থির থাকে না। যে বাক্স ডক করা নয় তা উইন্ডো ভরে।</p>';
// The Fire flow analysis chapter (Task 785), in the entry for its box. Held by dev/lpn-spike/user-guide-fireflow-harness.js.
$ec_lang['lpn_guide_ff_asks_term']='প্রতিটি সংযোগস্থলের কাছে কী চাওয়া হয়';
$ec_lang['lpn_guide_ff_asks_def']='<p>পরীক্ষা করা প্রতিটি সংযোগস্থল দুটি পরীক্ষা পায়, নেটওয়ার্কের একটি কপিতে, পর্দায় থাকা টাইম স্টেপে এবং খোলা দৃশ্যকল্পে। প্রথমটি জানতে চায় সংযোগস্থলটি অবশিষ্ট চাপ ধরে রেখে কত প্রবাহ দিতে পারে। সংযোগস্থলে একটি প্রবাহ টানা হয়, এবং বারবার সমাধান একে সংকুচিত করে, 10000 gpm-এর সমান একটি সীমা পর্যন্ত। যে সংযোগস্থল সীমাতেও অবশিষ্ট চাপ ধরে রাখে তা সীমার চেয়ে বেশি দিচ্ছে বলে প্রতিবেদিত হয়। দ্বিতীয় পরীক্ষা, নকশা পরীক্ষা, সংযোগস্থলে প্রয়োজনীয় প্রবাহ টানে এবং জানতে চায় তার পরিসরের অন্য কোনো সংযোগস্থল <strong>অনুমোদিত সর্বনিম্ন সিস্টেম চাপ</strong>-এর নিচে নামে কি না, অথবা তার পরিসরের কোনো পাইপ <strong>অনুমোদিত সর্বোচ্চ বেগ</strong>-এর ওপরে চলে কি না। পরিসর <strong>কিছু নেই</strong> হলে নকশা পরীক্ষা করা হয় না।</p><p>নিজস্ব <strong>প্রয়োজনীয় অগ্নিনির্বাপণ প্রবাহ</strong> বৈশিষ্ট্যযুক্ত একটি সংযোগস্থল সেই মানের বিপরীতে পরীক্ষা করা হয়, এবং অন্য প্রতিটি সংযোগস্থল বাক্সের মানের বিপরীতে।</p>';
$ec_lang['lpn_guide_ff_result_term']='ফলাফল পড়া';
$ec_lang['lpn_guide_ff_result_def']='<p>সারসংক্ষেপ গোনে কতগুলো সংযোগস্থল সব পরীক্ষায় উত্তীর্ণ, কতগুলো অগ্নিনির্বাপণ প্রবাহে ব্যর্থ, এবং কতগুলো বাকি সিস্টেমকে প্রভাবিত করেছে। সারণি পরীক্ষা করা প্রতিটি সংযোগস্থলের জন্য তালিকাভুক্ত করে: কোনো অগ্নিনির্বাপণ প্রবাহ টানার আগের <strong>স্থির চাপ</strong>, <strong>প্রয়োজনীয় প্রবাহ</strong>, <strong>প্রয়োজনীয় প্রবাহে চাপ</strong>, <strong>উপলভ্য প্রবাহ</strong>, <strong>অবশিষ্ট চাপ</strong>, নকশা পরীক্ষার <strong>সবচেয়ে খারাপ প্রভাব</strong> ও <strong>ডিজাইন সীমা</strong>, <strong>রান</strong> সংখ্যা, যা সমগ্র নেটওয়ার্কের সমাধানের সংখ্যা, এবং <strong>ব্যর্থতার ধরন</strong>। সংখ্যাহীন একটি ঘরে একটি ড্যাশ দেখায়, কখনো শূন্য নয়। যে সংযোগস্থল সমাধান করা যায়নি তা সংখ্যার জায়গায় তার কারণ দেখায়। সারণি সর্বোচ্চ 200টি সংযোগস্থল ছাপে এবং কতগুলো ছাপেনি তা জানায়।</p>';
$ec_lang['lpn_guide_ff_marks_term']='বৃত্ত, থামুন, এবং একবারে একটি বিশ্লেষণ';
$ec_lang['lpn_guide_ff_marks_def']='<p>একটি রানের পরে, পরীক্ষা করা প্রতিটি সংযোগস্থলের বৃত্ত তার ফলাফল অনুযায়ী মানচিত্রে রূপরেখা করা হয়, এবং রূপরেখাগুলো রঙের সাথে ড্যাশের ধরনেও আলাদা। শুধু মানচিত্রে নির্বাচিত সংযোগস্থল পরীক্ষা করতে <strong>নির্বাচিত সংযোগস্থল</strong> বেছে নিন; নির্বাচিত অন্য সবকিছু গোনা হয় কিন্তু পরীক্ষা করা হয় না। <strong>থামুন</strong> একটি রান শেষ করে এবং ইতিমধ্যে শেষ হওয়া সংযোগস্থলগুলো রাখে। অগ্নিনির্বাপণ প্রবাহ, গুরুত্ব এবং চাহিদা স্কেলিং বিশ্লেষণের মধ্যে একবারে শুধু একটি চলে।</p>';
$ec_lang['lpn_guide_ff_example_def']='<p>Net1 উদাহরণটি খুলুন, <strong>পানি</strong>, <strong>বিশ্লেষণ</strong>, <strong>অগ্নিনির্বাপণ প্রবাহ বিশ্লেষণ…</strong> বেছে নিন, এবং বাক্সটি যেমন খোলে তেমনই রেখে <strong>রান করুন</strong>-এ ক্লিক করুন। টাইম স্টেপ 0:00, এবং রান পুরো নেটওয়ার্ক 135 বার সমাধান করে। নয়টি সংযোগস্থলের আটটি সব পরীক্ষায় উত্তীর্ণ। সংযোগস্থল N32 অগ্নিনির্বাপণ প্রবাহে ব্যর্থ: এর স্থির চাপ 111 psi, প্রয়োজনীয় 1000 gpm-এ মাত্র 1.19 psi বাকি থাকে, এবং এর উপলভ্য প্রবাহ 892 gpm। সংযোগস্থল N31 1339 gpm দিতে পারে, এবং সংযোগস্থল N12 10000 gpm-এর বেশি।</p>';
// The Criticality analysis chapter (Task 785). Held by dev/lpn-spike/user-guide-criticality-harness.js.
$ec_lang['lpn_guide_cr_case_term']='প্রতিটি ক্ষেত্র কী করে';
$ec_lang['lpn_guide_cr_case_def']='<p>পরিসরের প্রতিটি লিংকের জন্য, লিংকটি নেটওয়ার্কের একটি কপিতে নিষ্ক্রিয় করা হয়, এবং কপিটি পর্দায় থাকা টাইম স্টেপে খোলা দৃশ্যকল্পে সমাধান করা হয়। একটি রান হলো প্রতিটি লিংকের জন্য একটি সমাধান এবং কিছু না ভেঙে আরও একটি। যে সংযোগস্থলের কোনো জলাধার বা ট্যাংক পর্যন্ত খোলা পথ থাকে না তা বিচ্ছিন্ন: সমাধানের আগে তা সরানো হয়, এবং তার চাহিদা <strong>অসরবরাহকৃত চাহিদা</strong> হিসেবে গোনা হয়। ট্যাংক উৎস নয়। যে লিংকের ক্ষতির ফলে চাহিদাযুক্ত একটি সংযোগস্থলের কোনো জলাধার বা সরবরাহ সংযোগস্থল (ঋণাত্মক চাহিদাযুক্ত সংযোগস্থল) পর্যন্ত খোলা পথ থাকে না, সেটি চাপ যাই হোক ব্যর্থ হিসেবে মূল্যায়িত হয়, এবং সেই সংযোগস্থলগুলো বিচ্ছিন্ন কলামে সরবরাহ ছাড়া থাকল শব্দগুলোর পরে তালিকাভুক্ত হয়; যে সরবরাহ সংযোগস্থল নিজেই বিচ্ছিন্ন হয় তাও সেখানে তালিকাভুক্ত হয়। পুরো সিমুলেশন জুড়ে একটি ট্যাংক খালি না হওয়া পর্যন্ত সরবরাহ করে, যা ট্যাংক-খালি কলাম জানায়, তাই শুধু একটি ট্যাংক থেকে সরবরাহ পাওয়া সংযোগস্থল সরবরাহ ছাড়া হিসেবে তালিকাভুক্ত হয় না। এখনও সংযুক্ত সংযোগস্থলগুলোর মধ্যে, <strong>সর্বনিম্নের নিচে সংযোগস্থল</strong> তাদের তালিকাভুক্ত করে যাদের চাপ <strong>অনুমোদিত সর্বনিম্ন চাপ</strong>-এর নিচে নামে। যে সংযোগস্থল কিছু না ভেঙেই ইতিমধ্যে এর নিচে তা কোনো লিংকের বিপরীতে গোনা হয় না, এবং সারসংক্ষেপ জানায় এমন কতগুলো আছে। <strong>অনুমোদিত সর্বনিম্ন চাপ</strong> হলো <strong>অগ্নিনির্বাপণ প্রবাহ বিশ্লেষণ</strong>-এর <strong>অনুমোদিত সর্বনিম্ন সিস্টেম চাপ</strong> বাক্সের একই সেটিং।</p>';
$ec_lang['lpn_guide_cr_dead_term']='প্রান্তিক লিংক, এবং তালিকা';
$ec_lang['lpn_guide_cr_dead_def']='<p>একটি প্রান্তিক লিংক হলো এমন একটি যার সরানো এমন সংযোগস্থল বিচ্ছিন্ন করে যেগুলোতে শুধু তার মধ্য দিয়েই পৌঁছানো যায়। এর ওপারের সবকিছু তার ক্ষতি, তাই <strong>প্রান্তিক লিংক বাদ দিন</strong>-এ টিক দেওয়া থাকলে লিংকটি সমাধান করা হয় না, এবং সারসংক্ষেপ জানায় কতগুলো বাদ গেছে। তালিকা প্রতিটি লিংকের জন্য <strong>অসরবরাহকৃত চাহিদা</strong>, <strong>বিচ্ছিন্ন সংযোগস্থল</strong> এবং <strong>সর্বনিম্নের নিচে সংযোগস্থল</strong> দেখায়, প্রতিটি সংখ্যা ও প্রথম পাঁচটি ID সহ, এবং একটি ID-তে ক্লিক করলে মানচিত্রে তাতে যাওয়া যায়। যে লিংকগুলো সিস্টেমের কিছু খরচ করে সেগুলো প্রথমে তালিকাভুক্ত হয় যতক্ষণ না একটি কলাম শিরোনামে ক্লিক করে সাজানো হয়, এবং সারসংক্ষেপ পরীক্ষা করা লিংকের সংখ্যার বিপরীতে সেগুলো গোনে। শুধু মানচিত্রে নির্বাচিত লিংক ভাঙতে <strong>নির্বাচিত লিংক</strong> বেছে নিন।</p>';
$ec_lang['lpn_guide_cr_example_def']='<p>Net1 উদাহরণটি খুলুন, <strong>পানি</strong>, <strong>বিশ্লেষণ</strong>, <strong>গুরুত্ব বিশ্লেষণ…</strong> বেছে নিন, <strong>অনুমোদিত সর্বনিম্ন চাপ</strong>-এর জন্য 116 লিখুন, এবং <strong>রান করুন</strong>-এ ক্লিক করুন। টাইম স্টেপ 0:00, এবং রান পুরো নেটওয়ার্ক 14 বার সমাধান করে। L9 (পাম্প) ও L10 নেটওয়ার্ক সরবরাহের জন্য শুধু ট্যাংক রেখে যায়, তাই প্রতিটি ব্যর্থ হিসেবে মূল্যায়িত হয় এবং সংযোগস্থলগুলোকে সরবরাহ ছাড়া হিসেবে তালিকাভুক্ত করে। 13টি লিংকের চারটি বন্ধ থাকলে একটি সংযোগস্থলকে 116 psi-এর নিচে নামায়: L9 (N10, N11 ও N21), L10 (N11 ও N21), L111 (N21 ও N22), এবং L112 (N21 ও N22)। দুটি সংযোগস্থল কিছু না ভেঙেই ইতিমধ্যে 116 psi-এর নিচে এবং গোনা হয় না। Net1 লুপযুক্ত বলে, একটি লিংক হারালে কোনো সংযোগস্থল কখনো বিচ্ছিন্ন হয় না।</p>';
// The Demand scaling chapter (Task 785). Held by dev/lpn-spike/user-guide-demandscale-harness.js.
$ec_lang['lpn_guide_ds_run_def']='<p><strong>রান করুন</strong> বোতাম নেটওয়ার্কের একটি কপিতে, পর্দায় থাকা টাইম স্টেপে এবং খোলা দৃশ্যকল্পে, বেছে নেওয়া সংযোগস্থলের চাহিদাকে <strong>চাহিদা স্কেল</strong> দিয়ে গুণ করে। এটি দুটি সমাধান করে, একটি চাহিদা যেমন আছে তেমন এবং একটি স্কেল করা। ফলাফল <strong>সর্বনিম্ন চাপ</strong> ও <strong>সর্বোচ্চ বেগ</strong> তালিকাভুক্ত করে, প্রতিটিতে <strong>স্কেল করা</strong> মান <strong>স্কেল ছাড়া</strong> মানের পাশে, যা মানচিত্র যে মান দেখায়। প্রতিটি তালিকায় দশটি সারি, এবং বাক্সটি জানায় কতগুলো লিংক দেখায় না। <strong>চাহিদা স্কেল</strong> খোলা দৃশ্যকল্পের চাহিদা গুণকের অতিরিক্ত হিসেবে প্রয়োগ হয়, এবং এটি কখনো প্রকল্পে সংরক্ষিত হয় না।</p>';
$ec_lang['lpn_guide_ds_find_def']='<p><strong>খুঁজুন</strong> 0 থেকে 20 পর্যন্ত চাহিদা স্কেল, নিকটতম 0.01 পর্যন্ত, অনুসন্ধান করে সবচেয়ে বড়টির জন্য যেখানে বেছে নেওয়া প্রতিটি সংযোগস্থল অন্তত <strong>অনুমোদিত সর্বনিম্ন চাপ</strong> রাখে। এটি স্কেল এবং সেখানে সর্বনিম্ন চাপ প্রতিবেদন করে, এবং পরের ধাপের জন্যও একই, যেখানে চাপ প্রথম সীমার নিচে নামে। যেমন লেখা চাহিদাই যদি ইতিমধ্যে একটি সংযোগস্থলকে সীমার নিচে রাখে, উত্তরটি একটি সতর্কতা চিহ্ন দিয়ে চিহ্নিত হয়। 20-তেও প্রতিটি সংযোগস্থল সীমা রাখলে, উত্তর তা বলে। <strong>থামুন</strong> উত্তর ছাড়া একটি অনুসন্ধান শেষ করে। <strong>অনুমোদিত সর্বনিম্ন চাপ</strong> হলো <strong>অগ্নিনির্বাপণ প্রবাহ বিশ্লেষণ</strong>-এর <strong>অনুমোদিত সর্বনিম্ন সিস্টেম চাপ</strong> বাক্সের একই সেটিং।</p>';
$ec_lang['lpn_guide_ds_scope_term']='সংযোগস্থল, এবং টাইম স্টেপ';
$ec_lang['lpn_guide_ds_scope_def']='<p><strong>নির্বাচিত সংযোগস্থল</strong> দিয়ে, শুধু মানচিত্রে নির্বাচিত সংযোগস্থল স্কেল ও পরীক্ষা করা হয়। অন্য সংযোগস্থল যেমন আছে তেমন থাকে, এবং যেগুলো সীমার নিচে নামে সেগুলো উত্তর সীমিত না করেই তালিকাভুক্ত হয়। শুধু পর্দায় থাকা টাইম স্টেপ স্কেল করা হয়, এবং স্তর ও অবস্থা তা থেকে নেওয়া হয়। শীর্ষ পরীক্ষা করতে, রান করার আগে ঘড়ি শীর্ষ চাহিদায় সরান।</p>';
$ec_lang['lpn_guide_ds_example_def']='<p>Net1 উদাহরণটি খুলুন এবং <strong>পানি</strong>, <strong>বিশ্লেষণ</strong>, <strong>চাহিদা স্কেলিং…</strong> বেছে নিন। টাইম স্টেপ 0:00-এ, বাক্সটি যেমন খোলে তেমনই রেখে <strong>খুঁজুন</strong>-এ ক্লিক করুন। প্রতিটি সংযোগস্থল 5.76 <strong>চাহিদা স্কেল</strong> পর্যন্ত অন্তত 20 psi রাখে, যেখানে সর্বনিম্ন চাপ সংযোগস্থল N32-এ 20.11 psi। 5.77-এ তা 19.8 psi, এবং অনুসন্ধানে 13টি সমাধান লেগেছে। চাহিদা স্কেলের জন্য 3 লিখুন এবং <strong>রান করুন</strong>-এ ক্লিক করুন: সংযোগস্থল N32 স্কেল ছাড়া 111 psi থেকে 85.99 psi-তে নামে, এবং লিংক L112 0.535 ft/sec থেকে 3.13 ft/sec-এ ওঠে।</p>';
// The Pump energy chapter (Task 785). Held by dev/lpn-spike/user-guide-energy-harness.js.
$ec_lang['lpn_guide_en_read_term']='প্রতিবেদন পড়া';
$ec_lang['lpn_guide_en_read_def']='<p><strong>পানি</strong>, <strong>প্রতিবেদন</strong>, <strong>পাম্প শক্তি</strong> বেছে নিন। প্রতিবেদনটি শেষ বর্ধিত-সময়কালের সিমুলেশনে প্রতিটি পাম্পের ক্ষমতা সমাকলন করে, তাই এর জন্য 0-এর চেয়ে বেশি <strong>মোট চলার সময়</strong> ও একটি গণনা দরকার। প্রতিটি পাম্পের জন্য এটি তালিকাভুক্ত করে <strong>চালানোর %</strong>, দক্ষ., <strong>গড় kW</strong>, <strong>সর্বোচ্চ kW</strong>, kWh এবং <strong>খরচ</strong>। <strong>গড় kW</strong> হলো পাম্প চলার সময়ের গড়, অলস সময়ের নয়। সারণির নিচে আছে <strong>ব্যবহৃত শক্তি</strong>, <strong>শক্তির খরচ</strong>, <strong>সর্বোচ্চ শক্তি ব্যবহার</strong>, <strong>সর্বোচ্চ চাহিদার খরচ</strong> এবং <strong>মোট খরচ</strong>। যে নেটওয়ার্কে পাম্প নেই তার প্রতিবেদন করার কিছু নেই।</p>';
$ec_lang['lpn_guide_en_set_term']='কী সংখ্যাগুলো ঠিক করে';
$ec_lang['lpn_guide_en_set_def']='<p><strong>সেটিংস</strong>, <strong>শক্তি</strong>-তে আছে <strong>পাম্প দক্ষতা (শতাংশ)</strong>, যা দক্ষতা কার্ভ নেই এমন প্রতিটি পাম্পের জন্য ব্যবহৃত হয়, এক কিলোওয়াট ঘণ্টার <strong>বিদ্যুতের দাম</strong>, একটি <strong>দামের প্যাটার্ন</strong> যা প্রতিটি প্যাটার্ন ধাপে দামকে গুণ করে, প্রতি kW <strong>সর্বোচ্চ চাহিদা মাশুল</strong>, এবং একটি <strong>মুদ্রা</strong> লেখা যা খরচের পাশে ছাপা হয় এবং খরচ রূপান্তর করে না। <strong>বৈশিষ্ট্যসমূহ</strong>-এ একটি পাম্পের নিজস্ব দাম, দামের প্যাটার্ন ও দক্ষতা কার্ভ থাকতে পারে। দাম, প্যাটার্ন, সর্বোচ্চ চাহিদা মাশুল, <strong>পাম্প দক্ষতা (শতাংশ)</strong> এবং একটি পাম্পের নিজস্ব মানগুলো <strong>শক্তি খরচ</strong> বিভাগে আছে, তাই একটি দৃশ্যকল্প সেগুলোর নিজস্ব মান দিতে পারে। কোনো দাম দেওয়া না থাকলে, অথবা দাম শূন্য হলে, প্রতিটি খরচ শূন্য এবং প্রতিবেদন তা জানায়। অ্যাপ্লিকেশন কোনো দাম সুপারিশ করে না।</p>';
$ec_lang['lpn_guide_en_example_def']='<p>Net1 উদাহরণটি খুলুন, যার মোট চলার সময় 24:00, এবং গণনা করুন। <strong>পানি</strong>, <strong>প্রতিবেদন</strong>, <strong>পাম্প শক্তি</strong> বেছে নিন। পাম্প L9 চালানোর 65.71% সময় 75% দক্ষতায় চলে, এবং গড়ে 96.22 kW, শীর্ষে 96.71 kW এবং 1518 kWh ব্যবহার করে। কোনো দাম দেওয়া নেই, তাই খরচ 0 এবং প্রতিবেদন তা জানায়। <strong>সেটিংস</strong>, <strong>শক্তি</strong>-তে <strong>বিদ্যুতের দাম</strong>-এর জন্য 0.12 লিখুন এবং আবার গণনা করুন: L9-এর খরচ 182, <strong>মোট খরচ</strong>।</p>';
// The Contour plot chapter (Task 785). Held by dev/lpn-spike/user-guide-contour-harness.js.
$ec_lang['lpn_guide_ct_what_term']='প্লটটি কী';
$ec_lang['lpn_guide_ct_what_def']='<p><strong>পানি</strong>, <strong>গ্রাফ</strong>, <strong>কনটুর</strong> বেছে নিন। সারিটি খোলা দৃশ্যকল্পে <strong>প্লট দেখান</strong>-এ টিক দেয় এবং বাক্সটি খোলে; প্লটটি <strong>ভরাট</strong> ও কনটুর রেখাসহ আঁকা হয়, বাক্সে যেভাবে সেট করা, যা নতুন প্রকল্পের জন্য লেবেলযুক্ত রেখাসহ একটি মসৃণ ভরাট। প্লটটি নোডের রং পাইপ বরাবর এবং তাদের পাশে মধ্যমা পাইপ দৈর্ঘ্যের একটি নির্দিষ্ট গুণিতক পর্যন্ত ছড়িয়ে দেয়, বাইরের অংশে ফিকে হয়ে। এর বৈশিষ্ট্য হলো <strong>নোড রঙের ভিত্তি</strong>-এ বেছে নেওয়াটি, <strong>সেটিংস</strong>, <strong>ভিজ্যুয়ালাইজেশন</strong>, <strong>নোডের রঙ</strong>-এ; <strong>কোনো রঙ নেই</strong> হলে আঁকার কিছু নেই, এবং বাক্সটি তা বলে। এটি পাম্প, ভালভ বা বন্ধ লিংক পেরিয়ে রঙ করে না। রঙের চাবির নিচের লাইনটি জানায় প্লট কতগুলো নোড ও পাইপ ব্যবহার করে, পাইপের পাশে বিস্তার, এবং রেখাগুলোর ব্যবধান। খুব কম নোড থাকলে, এটি তা বলে।</p>';
$ec_lang['lpn_guide_ct_box_term']='বাক্সটি';
$ec_lang['lpn_guide_ct_box_def']='<p>বাক্সের প্রথম লাইনে লেখা থাকে প্রকল্পের "<strong>নোডের রঙ</strong>" সেটিংস ব্যবহার করে, এবং <strong>নোডের রঙ</strong> একটি লিংক যা <strong>সেটিংস</strong>-এর <strong>ভিজ্যুয়ালাইজেশন</strong>, <strong>নোডের রঙ</strong> খোলে। প্লটটি <strong>নোড রঙের ভিত্তি</strong>-এ বেছে নেওয়া নোড বৈশিষ্ট্যকে <strong>রঙের স্কিম</strong>-এ ছড়িয়ে দেয়, দুটোই সেখানে; বাক্সটির নিজের কোনো বৈশিষ্ট্য বা স্কিম নেই, এবং <strong>সেটিংস</strong>-এ পরিবর্তন প্লটে সাথে সাথে দেখা যায়। <strong>কোনো রঙ নেই</strong> বেছে নিলে দ্বিতীয় একটি লাইন জানায় আঁকার কিছু নেই, কিছুই আঁকা হয় না, এবং আবার একটি বৈশিষ্ট্য বেছে নিলে প্লট ফিরে আসে। <strong>প্লট দেখান</strong> প্লট আঁকে বা লুকায় এবং আর কিছু বদলায় না: এর টিক সরানো থাকলে <strong>ভরাট</strong>, <strong>কনটুর রেখা</strong>, <strong>লেবেল</strong> ও অন্য সেটিংসগুলো তাদের মান রাখে কিন্তু কোনো প্রভাব ফেলে না, আর টিক দেওয়া থাকলে সেগুলো যেমন সেট করা তেমন কাজ করে; দুই ক্ষেত্রেই নোডের রঙ থেকে যায়। বাক্সে আছে <strong>ভরাট</strong> (<strong>কিছু নেই</strong>, <strong>মসৃণ</strong>, অথবা <strong>ব্যান্ড</strong>, যা প্রতিটি শ্রেণিকে একটি সমতল রঙে রাঙায়), <strong>ভরাটের অস্বচ্ছতা</strong>, <strong>বাফার (× মধ্যমা পাইপ দৈর্ঘ্য)</strong>, এবং <strong>কনটুর রেখা</strong>, তার <strong>ব্যবধান</strong> ও <strong>লেবেল</strong> সহ। পৃথিবীতে স্থাপিত একটি প্রকল্পে, দর্শক নেটওয়ার্কের এলাকার টাইল নম্বর পাঠাতে সম্মত হলে বাক্সটি নোডগুলোর মধ্যবর্তী ভূমি Mapbox DEM থেকেও নিতে পারে। এই সেটিংসগুলো প্রকল্পের সাথে সংরক্ষিত হয় এবং একটি দৃশ্যকল্প তাদের নিজস্ব মান দিতে পারে। প্লট শুধু প্রদর্শন বদলায়, নেটওয়ার্ক নয়।</p>';
$ec_lang['lpn_guide_ct_example_def']='<p>Net1 উদাহরণটি খুলুন, <strong>সেটিংস</strong>, <strong>ভিজ্যুয়ালাইজেশন</strong>, <strong>নোডের রঙ</strong> বেছে নিন, এবং <strong>নোড রঙের ভিত্তি</strong>-এর অধীনে <strong>চাপ</strong> বেছে নিন। তারপর <strong>পানি</strong>, <strong>গ্রাফ</strong>, <strong>কনটুর</strong> বেছে নিন। কনটুর প্লট চাপ দেখায়, এবং রঙের চাবির নিচের লাইন জানায় 9টি নোড, 11টি পাইপ, তাদের পাশে মধ্যমা পাইপ দৈর্ঘ্যের 2.5 গুণ বিস্তার, এবং প্রতি 5 psi অন্তর রেখা। পাম্প, লিংক 9, সেই 11টি পাইপের একটি নয়। <strong>প্লট দেখান</strong>-এর টিক সরানোর পরেও নোডগুলো তাদের রঙ রাখে, এবং আবার টিক দিলে কাজে লাগার জন্য <strong>ভরাট</strong> ও কনটুর রেখা তাদের সেটিং রাখে।</p>';
// The Run report, Status changes, and Full report chapters (Task 785). Held by dev/lpn-spike/user-guide-reports-harness.js.
$ec_lang['lpn_guide_rr_what_term']='প্রতিবেদনে কী থাকে';
$ec_lang['lpn_guide_rr_what_def']='<p><strong>পানি</strong>, <strong>প্রতিবেদন</strong>, <strong>রান</strong> বেছে নিন। <strong>রান প্রতিবেদন</strong> হলো EPANET প্রতিবেদনের বিন্যাস ও শব্দে একটি রানের ছাপা প্রতিবেদন। নেটওয়ার্ক রান না হওয়া পর্যন্ত সারিটি ধূসর থাকে। যেকোনো সমাধানকারী এটি লেখে, একক মুহূর্তের জন্য বা বর্ধিত সময়কাল সিমুলেশনের জন্য, এবং এর শিরোনাম বলে কোন সমাধানকারী ব্যবহৃত হয়েছে। এটি সেই শিরোনাম ও নেটওয়ার্কের নাম দিয়ে শুরু হয়, তারপর সংযোগস্থল, জলাধার, ট্যাংক, পাইপ, পাম্প ও ভালভ গোনে, তারপর বিশ্লেষণের বিকল্পগুলো জানায়, এবং তারপর রানের হাইড্রোলিক অবস্থা তার সতর্কতাসহ তালিকাভুক্ত করে। কপি করুন বোতাম লেখাটি কপি করে।</p>';
$ec_lang['lpn_guide_rr_example_def']='<p>Net1 উদাহরণটি খুলুন, যা ইতিমধ্যে গণনা করা হয়েছে, এবং <strong>পানি</strong>, <strong>প্রতিবেদন</strong>, <strong>রান</strong> বেছে নিন। সারসংক্ষেপ গোনে 9টি সংযোগস্থল, 1টি জলাধার, 1টি ট্যাংক, 12টি পাইপ, 1টি পাম্প এবং 0টি ভালভ। হেড ক্ষতির সূত্র Hazen-Williams, হাইড্রোলিক টাইম স্টেপ 1.00 hrs, এবং মোট সময়কাল 24.00 hrs।</p>';
$ec_lang['lpn_guide_st_what_term']='কী তালিকাভুক্ত হয়';
$ec_lang['lpn_guide_st_what_def']='<p><strong>পানি</strong>, <strong>প্রতিবেদন</strong>, <strong>অবস্থার পরিবর্তন</strong> বেছে নিন। প্রতিটি সারি একটি পরিবর্তনের সময় ও পরিবর্তনটি দেয়: একটি পাম্প, ভালভ বা পাইপ এখন খোলা বা এখন বন্ধ, অথবা একটি ট্যাংক এখন ভরছে, খালি হচ্ছে, পূর্ণ বা খালি। যে টাইম স্টেপ পুরোপুরি কনভার্জ করেনি তাও তালিকাভুক্ত হয়। তালিকাটি সময়ের ক্রমে এবং শুধু পরিবর্তন ধারণ করে, প্রতিটি ধাপ নয়। এটি <strong>টেবিল</strong> প্যানেল ও <strong>পূর্ণাঙ্গ প্রতিবেদন</strong>-এর মতো একই বর্ধিত-সময়কালের রান থেকে পড়া হয়।</p>';
$ec_lang['lpn_guide_st_example_def']='<p>Net1 উদাহরণটি খুলুন এবং <strong>পানি</strong>, <strong>প্রতিবেদন</strong>, <strong>অবস্থার পরিবর্তন</strong> বেছে নিন। ট্যাংক N2 এখন 1:00-এ ভরছে, 11:00-এ খালি হচ্ছে, 16:00-এ ভরছে এবং 22:00-এ খালি হচ্ছে। পাম্প L9 এখন 10:00-এ বন্ধ, 15:00-এ খোলা এবং 21:00-এ বন্ধ।</p>';
$ec_lang['lpn_guide_fr_what_def']='<p><strong>পানি</strong>, <strong>প্রতিবেদন</strong>, <strong>পূর্ণাঙ্গ</strong> বেছে নিন। সারণিতে প্রতিটি প্রতিবেদন টাইম স্টেপে প্রতিটি নোড ও লিংকের জন্য একটি সারি থাকে, <strong>টেবিল</strong> প্যানেলের এককে। এর কলামগুলো হলো <strong>ধরন</strong>, <strong>ID</strong>, <strong>চাহিদা</strong>, <strong>হেড</strong>, <strong>চাপ</strong>, <strong>ক্লোরিনের ঘনত্ব</strong>, <strong>প্রবাহ</strong>, <strong>বেগ</strong>, <strong>হেড ক্ষতি</strong>, <strong>পাম্প হেড</strong> এবং <strong>অবস্থা</strong>, এবং উপাদানে এমন রাশি না থাকলে ঘরটি ফাঁকা। <strong>সময় ধাপ</strong> তালিকা দেখানো ধাপটি বেছে নেয়, এবং <strong>CSV ডাউনলোড করুন</strong>, <strong>HTML কপি করুন</strong> ও <strong>প্রতিবেদন প্রিন্ট করুন</strong> প্রতিটি ধাপ বহন করে। বর্ধিত সময়কালের সিমুলেশন ছাড়া, সারণি একটি মুহূর্তে বর্তমান সমাধান দেখায়।</p>';
$ec_lang['lpn_guide_fr_example_def']='<p>Net1 উদাহরণটি খুলুন এবং <strong>পানি</strong>, <strong>প্রতিবেদন</strong>, <strong>পূর্ণাঙ্গ</strong> বেছে নিন। 24টি উপাদান 25টি প্রতিবেদন ধাপে, 0:00 থেকে 24:00, তালিকাভুক্ত, যা 600টি সারি। 0:00-এ সংযোগস্থল 11-এর চাহিদা 150 gpm, হেড 985.23 ft H2O এবং চাপ 119.26 psi।</p>';
// The Calibration chapter (Task 785). Held by dev/lpn-spike/user-guide-calibration-harness.js.
$ec_lang['lpn_guide_cal_what_term']='প্রতিবেদন কী তুলনা করে';
$ec_lang['lpn_guide_cal_what_def']='<p><strong>পানি</strong>, <strong>প্রতিবেদন</strong>, <strong>ক্যালিব্রেশন</strong> বেছে নিন। <strong>প্যারামিটার</strong> তালিকা বেছে নেয় ফাইলটি কী পরিমাপ করে: <strong>চাহিদা</strong>, <strong>হেড</strong>, <strong>চাপ</strong>, <strong>ক্লোরিনের ঘনত্ব</strong>, <strong>প্রবাহ</strong> বা <strong>বেগ</strong>। প্রতিটি প্যারামিটারের জন্য একটি ফাইল রাখা হয়, এবং <strong>ক্যালিব্রেশন ফাইল লোড করুন…</strong> বোতাম একটি ফাইল বাছাইকারী খোলে। প্রতিবেদনে তিনটি পৃষ্ঠা আছে। <strong>পরিসংখ্যান</strong> প্রতিটি অবস্থানের জন্য পর্যবেক্ষণের সংখ্যা, পর্যবেক্ষিত গড়, গণনা করা গড়, গড় ত্রুটি এবং <strong>RMS ত্রুটি</strong> দেয়, তারপর সব অবস্থান একসাথে নিয়ে একটি <strong>নেটওয়ার্ক</strong> সারি এবং গড়গুলোর মধ্যে সহসম্পর্ক। <strong>সম্পর্ক প্লট</strong> প্রতিটি পরিমাপকে আড়াআড়ি তার পর্যবেক্ষিত মানে ও ওপরের দিকে তার গণনা করা মানে বসায়, যেখানে দুটি মেলে সেখানে একটি কর্ণ রেখা সহ। <strong>গড়ের তুলনা</strong> প্রতিটি অবস্থানের জন্য পর্যবেক্ষিত ও গণনা করা গড়কে একজোড়া দণ্ড হিসেবে আঁকে।</p><p>গণনা করা মান বর্ধিত-সময়কালের রান থেকে পড়া হয়, এবং দুটি প্রতিবেদন ধাপের মাঝের একটি পরিমাপ তাদের মধ্যে ইন্টারপোলেট করা মানের সাথে তুলনা করা হয়। রান যে সময়গুলো প্রতিবেদন করেছে তার বাইরের একটি পরিমাপ বাদ দেওয়া হয় ও গোনা হয়। একটি একক মুহূর্তের সমাধানে, ফাইল যে সময়ই দিক, প্রতিটি পরিমাপ সেই একটি ফলাফলের সাথে তুলনা করা হয়। নেটওয়ার্ক গণনা করার পরে প্রতিবেদন পূর্ণ হয়।</p>';
$ec_lang['lpn_guide_cal_file_term']='ক্যালিব্রেশন ফাইল';
$ec_lang['lpn_guide_cal_file_def']='<p>প্রতিটি লাইনে একটি অবস্থানের ID, একটি সময় এবং একটি পরিমাপ করা মান সহ একটি টেক্সট ফাইল। সময় সিমুলেশনের শুরু থেকে মাপা হয়, দশমিক ঘণ্টায় বা ঘণ্টা:মিনিটে। একটি সেমিকোলন একটি মন্তব্য শুরু করে। শুধু সময় ও মান থাকা একটি লাইন তার ওপরের অবস্থানের। মানগুলো প্রকল্পের এককে পড়া হয়, এবং প্রতিবেদন বলে কোন একক। নেটওয়ার্কে নেই এমন একটি অবস্থান তালিকাভুক্ত হয় এবং তার পরিমাপগুলো বাদ হিসেবে গোনা হয়, যে লাইন পড়া যায় না তা লাইন নম্বর দিয়ে তালিকাভুক্ত হয়, এবং ফাইলের বাকি অংশ ব্যবহার করা হয়। একটি ফাইল খোলা প্রকল্পের জন্য এবং শুধু এই পৃষ্ঠা লোডের জন্য মেমোরিতে রাখা হয়। এটি প্রকল্পের সাথে বা এই ডিভাইসে সংরক্ষিত হয় না। <strong>সময় সিরিজ</strong> চার্ট একই রাশি দেখালে, পরিমাপ করা মানগুলো তাতে বৃত্ত হিসেবে আঁকা হয়।</p>';
$ec_lang['lpn_guide_cal_example_def']='<p>Net1 উদাহরণটি খুলুন, গণনা করুন, এবং <strong>পানি</strong>, <strong>প্রতিবেদন</strong>, <strong>ক্যালিব্রেশন</strong> বেছে নিন। <strong>চাপ</strong> বেছে নিয়ে, এমন একটি ফাইল লোড করুন যা সংযোগস্থল 11-কে 0:00-এ 118.5 psi ও 12:00-এ 121.0 psi, সংযোগস্থল 31-কে 6:00-এ 110.2 psi ও 18:00-এ 108.7 psi, এবং সংযোগস্থল 99-কে 0:00-এ 50 psi দেয়, এরপর ডেটা নয় এমন একটি লাইন। প্রতিবেদন বলে ফাইলে 3টি অবস্থানে 5টি পরিমাপ আছে, সংযোগস্থল 99-কে নেটওয়ার্কে নেই বলে নাম দেয় এবং 1টি পরিমাপ বাদ গেছে, এবং পড়া-যায়-না এমন লাইনটি তালিকাভুক্ত করে। <strong>পরিসংখ্যান</strong> সংযোগস্থল 11 দেখায় 2টি পর্যবেক্ষণ, পর্যবেক্ষিত গড় 119.75 psi, গণনা করা গড় 116.53 psi, গড় ত্রুটি 3.98 এবং <strong>RMS ত্রুটি</strong> 5.12 সহ। সংযোগস্থল 31-এর আছে 109.45, 118.71, 9.26 এবং 9.79। <strong>নেটওয়ার্ক</strong> সারিতে 4টি পর্যবেক্ষণ, গড় ত্রুটি 6.62 এবং <strong>RMS ত্রুটি</strong> 7.81।</p>';
// Where the Guide lists its own keys, so that a search for one finds it.
$ec_lang['lpn_guide_using_heading']='নির্দেশিকা ব্যবহার';
$ec_lang['lpn_guide_keys_term']='নির্দেশিকার কীবোর্ড শর্টকাট';
$ec_lang['lpn_guide_keys_def']='<table class="lpn-notes-table"><tbody><tr><td>?</td><td>পয়েন্টারের নিচের বা ফোকাস থাকা টুলবার বোতাম বা মেনু সারিতে ব্যবহার নির্দেশিকা খুলুন। অন্য জায়গায়, অনুসন্ধান ক্ষেত্র নির্বাচিত অবস্থায় তা খুলুন। একটি ক্ষেত্রে টাইপ করার সময় বা একটি প্রশ্ন খোলা থাকাকালে কী এটি খোলে না।</td></tr><tr><td>F1</td><td>ফোকাস থাকা বাক্সের এন্ট্রিতে ব্যবহার নির্দেশিকা খুলুন।</td></tr><tr><td>Ctrl+K</td><td>অনুসন্ধান ক্ষেত্র নির্বাচিত অবস্থায়, এবং নির্বাচিত যেকোনো লেখা, সর্বোচ্চ 80 অক্ষর, তাতে নিয়ে ব্যবহার নির্দেশিকা খুলুন। এটি ব্রাউজারের নিজের Ctrl+K প্রতিস্থাপন করে, একটি প্রশ্ন খোলা থাকাকালে বাদে, যখন ব্যবহার নির্দেশিকা খোলে না।</td></tr><tr><td>/</td><td>ব্যবহার নির্দেশিকায় ফোকাস থাকলে অনুসন্ধান ক্ষেত্র নির্বাচন করুন।</td></tr><tr><td>Esc</td><td>ব্যবহার নির্দেশিকায় ফোকাস থাকলে তা বন্ধ করুন এবং ফোকাস যেখানে ছিল সেখানে ফিরিয়ে দিন।</td></tr></tbody></table>';
$ec_lang['lpn_guide_use_term']='অনুসন্ধান, লিংক এবং কী মনে রাখা হয়';
$ec_lang['lpn_guide_use_def']='<p>অনুসন্ধান বড় হাতের অক্ষর ও অ্যাকসেন্ট উপেক্ষা করে এবং টাইপ করা লেখা আছে এমন সারি ও এন্ট্রি তালিকাভুক্ত করে। একটি সারি বেছে নিলে সেই নিয়ন্ত্রণ কোথায় আছে তা দেখায়। এটি কখনো নিয়ন্ত্রণটি চালায় না। একটি ফোনে, যেখানে টুলবার গুটানো, একটি টুলবার সারি একই কাজ করা মেনু সারিটি খোলে।</p><p>পৃষ্ঠার ঠিকানা পড়া এন্ট্রিটি অনুসরণ করে, যেমন <code>Looped-Network.php#guide</code>, তাই সেটি ওই এন্ট্রির লিংক হিসেবে কপি করা যায়। ব্যবহার নির্দেশিকা বন্ধ করলে তা মুছে যায়। ব্যবহার নির্দেশিকা এই ব্রাউজারে মনে রাখে এটি খোলা ছিল কি না, তার অবস্থান ও আকার, এবং তার সূচিপত্র লুকানো কি না। একটি ফোনে সূচিপত্র লুকানো অবস্থায় শুরু হয়।</p>';
// Under a toolbar button in the User guide, naming the menu row that does the same thing.
// {menu} becomes a path such as "Edit > Delete", drawn with chevrons; keep {menu} as it is.
$ec_lang['lpn_guide_also']='{menu}-এ আরও';
$ec_lang['lpn_guide_how_popup']='আপনি কোনো উপাদান বা টেক্সট আইটেম নির্বাচন করলে বৈশিষ্ট্য খোলে।';
$ec_lang['lpn_guide_not_shown']='এই নিয়ন্ত্রণ এখন পর্দায় নেই।';
// The box's two context headings. "Tables" holds the two table-help entries that used to sit only
// in the Notes list (lpn_notes_6/7, moved rather than duplicated); "Map" is new -- the digit tool
// keys, Undo and the zoom keys had never been gathered anywhere before.
$ec_lang['lpn_hotkeys_tables_heading']='সারণি';
$ec_lang['lpn_hotkeys_map_heading']='মানচিত্র';
$ec_lang['lpn_hotkeys_map_term']='মানচিত্রের কীবোর্ড শর্টকাট';
// Same shape as lpn_notes_7_def: one table, one row per key. The ten digits are LPN_TOOL_KEYS in
// js/looped-network.js; Select also answers to Esc and Delete to the Delete key
// (LPN_TOOL_ALT_KEYS); Ctrl+Z is undo(); +/- and = are keyZoom() (ROADMAP Task 682).
$ec_lang['lpn_hotkeys_map_def']='<table class="lpn-notes-table"><tbody><tr><td>0 বা Esc</td><td>নির্বাচন করুন।</td></tr><tr><td>2</td><td>একটি সংযোগস্থল যোগ করুন।</td></tr><tr><td>3</td><td>একটি জলাধার যোগ করুন।</td></tr><tr><td>4</td><td>একটি ট্যাংক যোগ করুন।</td></tr><tr><td>5</td><td>একটি পাইপ যোগ করুন।</td></tr><tr><td>6</td><td>একটি পাম্প যোগ করুন।</td></tr><tr><td>7</td><td>একটি ভালভ যোগ করুন।</td></tr><tr><td>8</td><td>একজন গ্রাহক যোগ করুন।</td></tr><tr><td>9</td><td>টেক্সট যোগ করুন।</td></tr><tr><td>Delete</td><td>নির্বাচিত অংশ মুছুন।</td></tr><tr><td>Ctrl+Z</td><td>শেষ পরিবর্তনটি পূর্বাবস্থায় ফিরিয়ে আনুন।</td></tr><tr><td>+ বা =</td><td>জুম ইন করুন।</td></tr><tr><td>-</td><td>জুম আউট করুন।</td></tr></tbody></table>';
// The W row of the Map table. Its own key, spliced into the table by Looped-Network.php, because a new row in
// lpn_hotkeys_map_def is new markup that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_zoomwin_def']='<strong>জুম উইন্ডো</strong>: সেই এলাকায় জুম করতে মানচিত্রে একটি আয়তক্ষেত্র টানুন।';
// The menu chords (Task 748): Alt+Shift+letter on Windows and Linux, Ctrl+Option on a Mac, and F10.
// Exactly two rows (Tom, 2026-10-03: "show only the Alt+Shift and the F10"); the letters themselves
// are assigned per language by menuMnemonics() and shown on the menus, never listed here.
// A separate block rather than rows in lpn_hotkeys_map_def, because a new row there is new markup
// that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_menu_heading']='মেনু';
$ec_lang['lpn_hotkeys_menu_term']='মেনুর কীবোর্ড শর্টকাট';
$ec_lang['lpn_hotkeys_menu_def']='<table class="lpn-notes-table"><tbody><tr><td>Alt+Shift+অক্ষর</td><td>সেই অক্ষরের মেনুটি খুলুন, তারপর কোনো সারি বেছে নিতে তার অক্ষরটি চাপুন। কীবোর্ড ব্যবহারের সময় অক্ষরগুলো দেখা যায়। Mac-এ Ctrl+Option ব্যবহার করুন।</td></tr><tr><td>F10</td><td>মেনু বারে যান।</td></tr></tbody></table>';
// The Screenshot keys. A separate block, for the reason given above the menu block.
$ec_lang['lpn_hotkeys_snip_heading']='স্ক্রিনশট';
$ec_lang['lpn_hotkeys_snip_term']='স্ক্রিনশটের কীবোর্ড শর্টকাট';
$ec_lang['lpn_hotkeys_snip_def']='<table class="lpn-notes-table"><tbody><tr><td>S</td><td>স্নিপ, <strong>স্ক্রিনশট</strong> খোলা থাকলে।</td></tr><tr><td>E</td><td>ইরেজার, মার্কআপ ভিউতে।</td></tr><tr><td>Ctrl+Z, Ctrl+Y</td><td><strong>পূর্বাবস্থায় ফিরুন</strong> ও পুনরায় করা, মার্কআপ ভিউতে।</td></tr><tr><td>Esc</td><td>স্নিপ <strong>বাতিল</strong> করুন, অথবা ইরেজার থেকে বের হন। মার্কআপ ভিউতে কিছু আঁকা না থাকলে সেটি বন্ধ করুন।</td></tr></tbody></table>';
// ---- "Something wrong here?" (ROADMAP Tasks 207 and 768) ----
// Two sites, one behaviour -- a standing cell in the map's bottom strip, and the same control inside
// the solver's diagnostic box when one is on screen. The first click opens a box; Send is the second.
// The thank-you must never imply an answer: a reply comes only to somebody who left an address.
$ec_lang['lpn_wrong_btn']='এখানে কিছু ভুল আছে?';
// The standing message's own Hide control. A hidden message leaves the map and waits as the top row of the
// message history (the down-arrow glyph), marked by lpn_msglog_hidden, with lpn_msglog_unhide to bring it back.
$ec_lang['lpn_msglog_hidden']='লুকানো';
$ec_lang['lpn_msglog_unhide']='দেখান';
$ec_lang['lpn_status_hidden_tip']='লুকানো বার্তাটি আবার মানচিত্রে দেখান।';
// Rewritten for the two-click box (Task 768); TGH's 2026-09-07 wording described one press.
$ec_lang['lpn_wrong_tip']='এই পেজের একটি ত্রুটি জানান। এটি একটি বাক্স খোলে, যেখানে সমস্যাটি বেছে নেওয়া, মন্তব্য যোগ করা এবং উত্তর চাইলে ইমেইল ঠিকানা লেখা যায়। সব ঘর ঐচ্ছিক, এবং পাঠান চাপার আগে কিছুই পাঠানো হয় না।';
$ec_lang['lpn_wrong_thanks']='ধন্যবাদ। আপনার প্রতিবেদন পাওয়া গেছে।';
// The box "Something wrong here?" opens (ROADMAP Task 768). Every field is optional; Send with
// nothing in it posts only the anonymous tally the button always posted. The four picks are canned
// phrases a visitor may toggle in any combination. lpn_fb_sends must stay true to send-feedback.php
// and to the "Messages you send us" row of privacy.php.
$ec_lang['lpn_fb_intro']='তৈরি করা বার্তা (ঐচ্ছিক)। পাঠান বোতাম চাপার আগে কিছুই পাঠানো হয় না।';
$ec_lang['lpn_fb_pick_numbers']='সংখ্যাগুলো ভুল মনে হচ্ছে';
$ec_lang['lpn_fb_pick_broken']='কিছু কাজ করেনি';
$ec_lang['lpn_fb_pick_wording']='শব্দচয়ন বা অনুবাদ ভুল';
$ec_lang['lpn_fb_pick_confusing']='এটি বিভ্রান্তিকর';
$ec_lang['lpn_fb_comment']='মন্তব্য (ঐচ্ছিক)';
$ec_lang['lpn_fb_email']='ইমেইল (ঐচ্ছিক, শুধু উত্তর চাইলে)';
$ec_lang['lpn_fb_sends']='এটি যা পাঠায়: এই পৃষ্ঠার নাম, আপনার ভাষা, সাইটের সংস্করণ, মানচিত্রে বার্তা থাকলে তার কোড, এবং আপনি যা বেছে নিয়েছেন বা লিখেছেন। আপনার অঙ্কন বা আপনার নেটওয়ার্ক কখনোই নয়। আপনার ইমেইল ঠিকানা শুধু আপনাকে উত্তর দেওয়ার জন্য ব্যবহার করা হয়।';
$ec_lang['lpn_fb_send']='পাঠান';
$ec_lang['lpn_fb_sending']='পাঠানো হচ্ছে…';
$ec_lang['lpn_fb_failed']='এটি আমাদের কাছে পৌঁছায়নি। আপনি যা লিখেছেন তা এখানেই আছে, তাই আবার চেষ্টা করতে পারেন।';
$ec_lang['lpn_fb_bad_email']='ইমেইল ঠিকানাটি সঠিক মনে হচ্ছে না। এটি শুধরে নিন, অথবা ফাঁকা রাখুন।';
$ec_lang['lpn_fb_busy']='গত কয়েক মিনিটে অনেক বার্তা এসেছে। আপনি যা লিখেছেন তা এখানেই আছে, তাই পরে আবার চেষ্টা করতে পারেন।';
$ec_lang['lpn_status_example_opened']='{name} একটি অনুলিপি হিসেবে খোলা হয়েছে। ফাইল, নতুন নামে সংরক্ষণ করুন দিয়ে এটি সংরক্ষণ করুন।';
// Stands while the fault stands, rather than expiring like every other notice on the map: it
// reports a page that cannot lay itself out, which is true until a measurement recovers.
$ec_lang['lpn_map_unmeasurable']='এই পেজ অঙ্কন এলাকার আকার নির্ধারণ করতে পারেনি, তাই মানচিত্র সর্বশেষ যে দৃশ্য হিসাব করতে পেরেছিল সেটি দেখাচ্ছে। উইন্ডোর আকার বদলালে পরিমাপ আবার হয়। এটি চলতে থাকলে সাধারণ কারণ এমন একটি ব্রাউজার এক্সটেনশন যা পেজের পরিমাপ আটকায়।';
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
$ec_lang['lpn_ex_net1_title']='EPANET Net1, দৃশ্যকল্প ও নিয়ন্ত্রণ, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net1_desc']='ভিত্তির অধীনে চারটি দৃশ্যকল্প, গড় দিন: Max day (চাহিদা গুণক 1.5) এবং Peak hour (2.25), প্রতিটির একটি প্রধান পাইপ ভাঙনের শাখাসহ। ক্লোরিন, 1টি জলাধার, 1টি ট্যাংক, 1টি পাম্প এবং দুটি নিয়মভিত্তিক নিয়ন্ত্রণসহ একটি কাল্পনিক EPANET উদাহরণ। গ্যালন প্রতি মিনিট, ফুট ও ইঞ্চিসহ।';
$ec_lang['lpn_ex_net1_si_title']='EPANET Net1, দৃশ্যকল্প ও নিয়ন্ত্রণ, L/s (SI)';
$ec_lang['lpn_ex_net1_si_desc']='ভিত্তির অধীনে চারটি দৃশ্যকল্প, গড় দিন: Max day (চাহিদা গুণক 1.5) এবং Peak hour (2.25), প্রতিটির একটি প্রধান পাইপ ভাঙনের শাখাসহ। ক্লোরিন, 1টি জলাধার, 1টি ট্যাংক, 1টি পাম্প এবং দুটি নিয়মভিত্তিক নিয়ন্ত্রণসহ একটি কাল্পনিক EPANET উদাহরণ। লিটার প্রতি সেকেন্ড, মিটার ও মিলিমিটারসহ।';
$ec_lang['lpn_ex_net2_si_title']='EPANET Net2, L/s (SI)';
$ec_lang['lpn_ex_net2_si_desc']='কানেকটিকাটের ব্র্যানফোর্ডে একটি EPANET উদাহরণ, গ্যালন প্রতি মিনিট, ফুট ও ইঞ্চি থেকে রূপান্তরিত: 35টি সংযোগস্থল ও 1টি ট্যাংক, কোনো জলাধার, পাম্প বা ভালভ নেই, প্রায় 2 কিমি বাই 4 কিমি। ফ্লুরাইড, একটি অপ্রতিক্রিয়াশীল পদার্থ, একটি উৎসে প্রবেশ করে। লিটার প্রতি সেকেন্ড, মিটার ও মিলিমিটারসহ।';
$ec_lang['lpn_ex_net2_title']='EPANET Net2, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net2_desc']='কানেকটিকাটের ব্র্যানফোর্ডে একটি EPANET উদাহরণ: 35টি সংযোগস্থল ও 1টি ট্যাংক, কোনো জলাধার, পাম্প বা ভালভ নেই, প্রায় 1 মাইল বাই 2 মাইল। ফ্লুরাইড, একটি অপ্রতিক্রিয়াশীল পদার্থ, একটি উৎসে প্রবেশ করে। গ্যালন প্রতি মিনিট, ফুট ও ইঞ্চিসহ।';
$ec_lang['lpn_ex_net3_si_title']='EPANET Net3, L/s (SI)';
$ec_lang['lpn_ex_net3_si_desc']='ক্যালিফোর্নিয়ার নোভাটোতে একটি EPANET উদাহরণ, গ্যালন প্রতি মিনিট, ফুট ও ইঞ্চি থেকে রূপান্তরিত, পেছনে বিশ্ব মানচিত্রসহ: 92টি সংযোগস্থল, 3টি ট্যাংক ও 2টি জলাধার, কোনো ভালভ নেই, প্রায় 8 কিমি বর্গাকার। একটি 24 ঘণ্টার বর্ধিত সময়কাল সিমুলেশন, হ্রদ থেকে একটি উৎস ট্রেসসহ। লিটার প্রতি সেকেন্ড, মিটার ও মিলিমিটারসহ।';
$ec_lang['lpn_ex_net3_title']='EPANET Net3, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net3_desc']='ক্যালিফোর্নিয়ার নোভাটোতে একটি EPANET উদাহরণ, পেছনে বিশ্ব মানচিত্রসহ: 92টি সংযোগস্থল, 3টি ট্যাংক ও 2টি জলাধার, কোনো ভালভ নেই, প্রায় 5 মাইল বর্গাকার। একটি 24 ঘণ্টার বর্ধিত সময়কাল সিমুলেশন, হ্রদ থেকে একটি উৎস ট্রেসসহ। গ্যালন প্রতি মিনিট, ফুট ও ইঞ্চিসহ।';
$ec_lang['lpn_ex_elm_street_title']='Elm Street Center, gpm (US)';
$ec_lang['lpn_ex_elm_street_desc']='পটভূমির ছবি, ভৌগোলিক স্থানাঙ্কে বসানো নয়। 17টি সংযোগস্থল, 1টি জলাধার ও 1টি পাম্প। একটি বাণিজ্যিক সাইট, সর্বোচ্চ দিনের চাহিদার পাশাপাশি অগ্নিনির্বাপণ প্রবাহের জন্য সমাধান করা, একটি নির্দিষ্ট মুহূর্তে, একটি সাইট পরিকল্পনার ওপর আঁকা। গ্যালন প্রতি মিনিট, ফুট ও ইঞ্চিসহ।';
$ec_lang['lpn_tool_undo']='পূর্বাবস্থায় ফিরুন';
$ec_lang['lpn_confirm_example']='এটি আপনার বিদ্যমান নেটওয়ার্কে উদাহরণটি যোগ করবে। চালিয়ে যাবেন?';
$ec_lang['lpn_field_diameter']='ব্যাস';
$ec_lang['lpn_demand_tip']='এই নোডে নেটওয়ার্ক থেকে নেওয়া প্রবাহ। এখানে নেটওয়ার্কে প্রবাহ যোগ করতে ঋণাত্মক সংখ্যা লিখুন।';
// **THE UNITS STRIP IS TWO GROUPS** (Task 422). The first decides what the numbers in the document
// MEAN, so changing one is a model change and the page asks first; the second is how results are
// read, and changes with no fanfare. Three quantities appear in both because they serve both sides.
// {n} is a whole number.
$ec_lang['lpn_status_reinterpreted']='যে মান এখন {unit} বোঝায় ({n})। কিছুই নতুন করে লেখা হয়নি।';
$ec_lang['lpn_status_converted']='যে মান {unit}-এ নতুন করে লেখা হয়েছে ({n})।';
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
$ec_lang['lpn_units_length']='দৈর্ঘ্য';
// The derived line: degrees for lat/lon, the coordinate system's own unit for an EPSG plane, and
// the length unit for a local grid. A display of what the coordinate system says, never an input.
$ec_lang['lpn_units_mapcoords']='মানচিত্র স্থানাঙ্ক';
$ec_lang['lpn_units_mapcoords_deg']='ডিগ্রি';
$ec_lang['lpn_units_usft']='US survey ft';
$ec_lang['lpn_units_elevhead']='উচ্চতা ও হেড';
// Head loss GRADIENT (headloss/length, dimensionless -- grade or gradePercent, same options as
// mpf_/mphl_'s 'slope' family but lpn_'s own 'gradient' family so it can default to gradePercent)
// alongside the existing total head loss (ROADMAP Task 177, Tom agreed 2026-07-30) -- matches
// mpf_/mphl_'s own friction-slope convention rather than inventing a per-1000-length form.
$ec_lang['lpn_result_gradient']='হেড ক্ষতির ঢাল';
$ec_lang['lpn_result_gradient_tip']='পাইপের দৈর্ঘ্য দিয়ে ভাগ করা হেড ক্ষতি। ভিন্ন দৈর্ঘ্যের পাইপগুলোকে একই নকশা সীমার সাথে তুলনা করতে এটি ব্যবহার করুন।';
$ec_lang['lpn_result_water_age']='পানির বয়স';
$ec_lang['lpn_result_water_age_tip']='এই বিন্দুতে পৌঁছানো পানি সিস্টেমে যে সময় কাটিয়েছে। যেখানে প্রবাহ মেলে, সংখ্যাটি আগত বয়সগুলোর প্রবাহ-ভারযুক্ত গড়। ট্যাংকে এটি ধরে রাখা পানির গড় বয়স, তাই যে ট্যাংকে পানি ধীরে বদলায় সেটি সাধারণত নেটওয়ার্কের সবচেয়ে পুরোনো পানি ধরে রাখে। তুলনা করার মতো কোনো নিয়ন্ত্রক সীমা নেই, তাই মডেল করা সিস্টেমের অবস্থার সাপেক্ষে এটি মূল্যায়ন করুন।';
$ec_lang['lpn_result_source_share']='উৎস অংশ';
$ec_lang['lpn_result_source_share_tip']='এই বিন্দুতে পৌঁছানো পানির যে অংশ ট্রেস নোড থেকে এসেছে। উৎস ট্রেস বিশ্লেষণ এটিই জানায়।';
// **THE LINK HALF OF THE THREE QUALITY ANSWERS** (ROADMAP Task 638). EPANET reports a node's own
// value and a LINK's AVERAGE over the water standing in it, so the two are different quantities and
// take different words. Three whole names rather than one name built from a word and a heading: a
// label composed at render time breaks in a gendered, a word-order and a right-to-left language,
// which is the rule in CLAUDE.md under Concept-level label reuse.
$ec_lang['lpn_result_avg_water_age']='গড় পানির বয়স';
$ec_lang['lpn_result_avg_source_share']='গড় উৎস অংশ';
$ec_lang['lpn_result_avg_concentration']='গড় ঘনত্ব';
// EPANET's own two link report columns, in EPANET's own words. A friction factor is the
// dimensionless Darcy-Weisbach f the head loss along this link works out to, whichever friction
// method produced the loss, so it has no unit and never crosses one.
$ec_lang['lpn_result_friction_factor']='ঘর্ষণ গুণাঙ্ক';
// **EPANET'S OWN COLUMN NAME, AND THE FIFTH OF ITS LINK REPORT COLUMNS** (ROADMAP Task 652). Not a
// plainer synonym: reaction rate is the term of art an engineer reads on a report, and the number
// shown IS EPANET's own, read off the binary output file it prints that report from. One key and
// no tip beside it, because a link result has no popup row to hang one on -- the two facts a
// reader needs (that it is a MAGNITUDE, and that its unit is the stated concentration per day) are
// carried by the unit mark the legend prints and by dev/water-quality.md until there is a row.
$ec_lang['lpn_result_reaction_rate']='বিক্রিয়ার হার';
$ec_lang['lpn_result_status']='অবস্থা';
$ec_lang['lpn_result_status_open']='খোলা';
$ec_lang['lpn_result_status_closed']='বন্ধ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_head_tip']='এই নোডে পানির বিভব শক্তি, পানির স্তম্ভের উচ্চতা হিসেবে লেখা। এটি একটি পরম উচ্চতা, যেখানে চাপ একটি গেজ পরিমাপ।';
// A tank's depth and usable volume (Task 783). Depth is head minus the tank bottom, which is our
// Elevation. Volume is zero at the Lowest water depth, so it is NOT EPANET's tank volume, which also
// counts the water below the lowest water depth (that water is in the mixing volume, it just cannot be drawn down).
$ec_lang['lpn_result_depth']='গভীরতা';
$ec_lang['lpn_result_depth_tip']='দেখানো সময়ে ট্যাংকের পানির গভীরতা, ট্যাংকের তলা থেকে ওপরের দিকে পরিমাপ করা: হেড বিয়োগ ট্যাংকের উচ্চতা।';
$ec_lang['lpn_result_tank_volume']='ব্যবহারযোগ্য আয়তন';
$ec_lang['lpn_result_tank_volume_tip']='সর্বনিম্ন পানির গভীরতার ওপরের পানির আয়তন, তাই সেই গভীরতায় এটি শূন্য। EPANET ট্যাংক আয়তনে সর্বনিম্ন পানির গভীরতার নিচের পানিও থাকে, যা এখনও মিশ্রণ ও পানির বয়সে গণনা হয়, তাই ট্যাংকের উচ্চতা ট্যাংকের তলায় থাকে।';
$ec_lang['lpn_result_pressure']='চাপ';
$ec_lang['lpn_result_flow']='প্রবাহ';
$ec_lang['lpn_result_velocity']='বেগ';
$ec_lang['lpn_result_headloss']='হেড ক্ষতি';
// The three reset controls -- Clear project (toolbar), Restore all settings and Delete all projects
// (Settings panel) -- get THREE tips, not one shared one. The shared version claimed they had to be
// "used together" to reach a first-time-visitor state; that is false (Tom caught it 2026-07-31).
// Settings live INSIDE each project document, so deleting every project deletes every setting too:
// Delete all projects alone is the full reset, exactly as init()'s own comment says. Each tip now
// states only its own scope, so none of them can be wrong about the others -- and no tip quotes
// another button's label, which is the cross-key dependency lpn_empty_hint was fixed for.
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_restore_tip']='শুধু এই প্রকল্পের সেটিংস রিসেট করুন। অঙ্কন ও অন্যান্য প্রকল্প বদলায় না। একসেট সেটিংস পুনরায় ব্যবহার করতে শুধু সেটিংস ধারণকারী একটি প্রকল্প ফাইল সংরক্ষণ করুন।';
$ec_lang['lpn_reset_all_tip']='প্রতিটি প্রকল্প, প্রতিটি পটভূমি চিত্র, প্রতিটি সেটিং এবং আপনার এককের পছন্দ মুছে ফেলুন, তারপর পেজটি ঠিক প্রথমবার আসা দর্শক যেভাবে দেখেন সেভাবে আবার লোড করুন। এটিই একমাত্র রিসেট যা সবকিছু মুছে ফেলে।';
// `lpn_tool_clear`, `lpn_tool_clear_tip` and `lpn_confirm_clear` were REMOVED by Task 211 with the
// "Clear project" command itself -- see lpn_edit_delete_network for what replaced it and why.
// Task 263's one-time migration offer. Shown ONCE, on opening a project saved before inputs
// stopped being converted, and never again whatever the answer. Plain text only -- it is built with
// textContent into the dialog body.
$ec_lang['lpn_v2_restore_confirm']='এই ক্যালকুলেটর প্রকল্পের একক ও ইনপুট যেমন লেখা হয়েছে তেমন সংরক্ষণ করে, কিন্তু আগে সংরক্ষণের জন্য সংখ্যাগুলো SI-তে রূপান্তর করত। এই প্রকল্প সেই পরিবর্তনের আগে সংরক্ষিত, তাই এর সংখ্যাগুলো SI-তে সংরক্ষিত ছিল। এগুলো শেষবারের মতো বর্তমান এককে রূপান্তর করবেন? বিচারে সাহায্য করতে, রূপান্তরিত হবে এমন কিছু ব্যাস রূপান্তরের আগে ও পরের মানসহ এখানে দেওয়া হলো:';
$ec_lang['lpn_v2_restore_yes']='রূপান্তর করুন';
$ec_lang['lpn_v2_restore_never']='না। আর কখনো জিজ্ঞাসা করবেন না।';
$ec_lang['lpn_v2_restore_no']='বন্ধ করুন, যাতে আমি আগে বর্তমান একক পরীক্ষা করতে পারি';
$ec_lang['lpn_storage_too_new']='এই প্রকল্পটি পৃষ্ঠার একটি নতুন সংস্করণ দিয়ে সংরক্ষিত হয়েছিল, তাই এটি এখানে খোলা যাবে না।';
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
$ec_lang['lpn_tool_file']='ফাইল';
$ec_lang['lpn_menu_edit']='সম্পাদনা';
$ec_lang['lpn_menu_insert']='সন্নিবেশ';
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
$ec_lang['lpn_menu_map']='মানচিত্র';
// The street map behind a geographic project (ROADMAP Task 145). "Street map" rather than
// "basemap": a person who has never used GIS knows what a street map is.
//
// **THE MENU'S OWN HIDE/SHOW ROWS RETIRED 2026-09-22** (Tom: "I think we can retire the Hide/Show
// street map and satellite images rows. Detach and attach provide the same functionality."). Map,
// World map, Attach/Detach is now the on/off switch for every project kind. These two SHOW keys
// stay because the corner teaser (refreshBasemapTeaser()) still uses them for its street/satellite
// swap; lpn_basemap_hide, lpn_basemap_satellite_hide, lpn_basemap_tip and lpn_basemap_satellite_tip
// were deleted with the rows -- nothing else read them.
$ec_lang['lpn_basemap_show']='রাস্তার মানচিত্র দেখান';
$ec_lang['lpn_basemap_satellite_show']='উপগ্রহ চিত্র দেখান';
$ec_lang['lpn_basemap_topo_show']='টোপো মানচিত্র দেখান';
// **THE PAIR OF NOUNS IS 'local' and 'georeferenced', LOWER CASE** (Tom's own edit of this block,
// 2026-09-16, dev/tom-coordinate-vocabulary-2026-09-16.md: *"The terms we need to use are
// 'Georeferenced' vs. 'Local or Arbitrary'"*). They replaced 'lat/lon' and 'xy'. Nothing renders
// these two: they are the ONE rendering of each project kind that every other string naming it must
// agree with, inside each language, and dev/scripts/mode_name_check.php reads them for exactly that.
$ec_lang['lpn_geomap']='জিওরেফারেন্সড';
$ec_lang['lpn_xymap']='স্থানীয়';
// **ONE ROW FOR UNITS AND COORDINATES** (Task 696, Tom 2026-09-23: *"Combine: 693 and 688 with 696
// as a single wizard"*). The placement steps follow only when the coordinate system changes.
$ec_lang['lpn_file_convert_as']='এভাবে রূপান্তর করুন…';
// **HIS OWN NAME FOR THE COPY** (Tom, 2026-09-18): the command belongs to the Save as family,
// so its result is a second version of this project and is named the way a second version is.
$ec_lang['lpn_copy_of']='{name}-এর কপি';
// ---- THE CONVERT AS BOX (Task 696) ------------------------------------------------------------
// The three coordinate cases are Tom's own (R-155, 2026-09-22): "EPSG, unnamed (local) georeference,
// and not georeferenced". lat/lon is one EPSG system (EPSG:4326), not a fourth case; EPSG:3857 is a
// projected system in meters since Task 775.
$ec_lang['lpn_convas_title']='এভাবে রূপান্তর করুন';
$ec_lang['lpn_convas_coordsys_tip']='কপিটি যে স্থানাঙ্ক পদ্ধতিতে রূপান্তরিত হয়। এটি এই প্রকল্পের পদ্ধতি থেকে ভিন্ন হলে দুটি স্থাপন ধাপ অনুসরণ করে। যে প্রকল্প ইতিমধ্যে জিওরেফারেন্স করা, তার জন্য দুটি ধাপই সম্পন্ন অবস্থায় খোলে, গ্রহণ বা পরিবর্তনের জন্য প্রস্তুত।';
// {crs} is the name the map status strip shows for this project's coordinate system.
$ec_lang['lpn_convas_from']='বর্তমান: {crs}';
$ec_lang['lpn_convas_epsg']='EPSG স্থানাঙ্ক পদ্ধতি';
$ec_lang['lpn_convas_epsg_tip']='EPSG রেজিস্টার থেকে একটি স্থানাঙ্ক পদ্ধতি বেছে নিন। অক্ষাংশ ও দ্রাঘিমাংশের WGS 84 (EPSG:4326) প্রস্তাবিত পছন্দ। সাধারণত ওয়েব মার্কেটর নামে পরিচিত WGS 84 / Pseudo-Mercator (EPSG:3857) x ও y মিটারে দেয়, এবং বিষুবরেখা থেকে দূরে এর মানচিত্র দূরত্ব ভূমির দূরত্বের চেয়ে বেশি হয়। দুই পদ্ধতিতেই পাইপের দৈর্ঘ্য ভূমির দূরত্ব হিসেবে হিসাব করা হয়।';
$ec_lang['lpn_convas_unnamed']='নামহীন (স্থানীয়) জিওরেফারেন্স';
$ec_lang['lpn_convas_unnamed_tip']='দৈর্ঘ্যের এককে স্থানীয় স্থানাঙ্ক, বিশ্ব মানচিত্র সংযুক্ত অবস্থায়।';
$ec_lang['lpn_convas_none_tip']='দৈর্ঘ্যের এককে স্থানীয় স্থানাঙ্ক, আপাতত কোনো বিশ্ব মানচিত্র ছাড়া।';
$ec_lang['lpn_convas_units_tip']='কপিটি যে এককে রূপান্তরিত হয়।';
$ec_lang['lpn_convas_round']='রূপান্তরিত মান রাউন্ড করুন';
$ec_lang['lpn_convas_round_tip']='যে ধাপে রাউন্ড করা হবে, শুধু এই রূপান্তর যে সংখ্যাগুলো নতুন করে লেখে সেগুলোর ক্ষেত্রে প্রযোজ্য। যে মানগুলোর একক বদলায় না সেগুলো যেমন আছে তেমনই থাকে।';
$ec_lang['lpn_convas_round_none']='কোনো রাউন্ডিং নয়';
$ec_lang['lpn_convas_round_flow']='চাহিদা ও প্রবাহ';
$ec_lang['lpn_convas_label_col']='প্রত্যয়';
$ec_lang['lpn_convas_label_tip']='কপির মানচিত্র লেবেলে এই মানের পরে যোগ করা লেখা, যেমন \' mm\' বা \' gpm\'। উপরে বেছে নেওয়া একক থেকে আগে থেকে পূরণ করা; কোনো প্রত্যয় না চাইলে এটি খালি করুন।';
$ec_lang['lpn_convas_oneway']='ফিরিয়ে রূপান্তর করা একটি দ্বিতীয় রূপান্তর, আনডু নয়। রূপান্তরিত এবং আবার ফিরিয়ে রূপান্তরিত একটি সংখ্যা ঠিক যেমন লেখা হয়েছিল তেমন নাও ফিরতে পারে।';
$ec_lang['lpn_convas_ok']='রূপান্তর করুন';
// {crs} is the coordinate system's own name, or its code if this build does not know it (Tom,
// 2026-09-25: "What, specifically, is 'that coordinate system'?").
$ec_lang['lpn_convas_no_transform']='{crs} তালিকাভুক্ত অল্প কয়েকটি স্থানাঙ্ক পদ্ধতির একটি যার ব্যবহারযোগ্য প্রক্ষেপণ তথ্য নেই, তাই এটি থেকে বা এতে রূপান্তর করা যায় না। কিছুই রূপান্তরিত হয়নি।';
// {name} is the new project's name.
$ec_lang['lpn_convas_done']='রূপান্তরিত কপিটি হলো {name}। মূল প্রকল্পটি অপরিবর্তিত আছে।';
$ec_lang['lpn_convas_cancelled']='কিছুই রূপান্তরিত হয়নি। কপিটি বন্ধ করা হয়েছে, এবং মূল প্রকল্পটি অপরিবর্তিত আছে।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_convert_as_tip']='এই প্রকল্পটি একটি নতুন ট্যাবে কপি করুন এবং কপিটি আপনার বেছে নেওয়া স্থানাঙ্ক পদ্ধতি ও এককে রূপান্তর করুন। স্থানাঙ্ক পদ্ধতি বদলালে একটি উইজার্ড আপনাকে ধাপে ধাপে নেটওয়ার্কের পেছনের মানচিত্র আনুমানিকভাবে জুম করতে, তারপর মানচিত্রে নেটওয়ার্ককে আরও নিখুঁতভাবে স্কেল ও ঘোরাতে সাহায্য করে। এই প্রকল্প ঠিক যেমন আছে তেমনই থাকে। কিছু রূপান্তর না করে জিওরেফারেন্স করতে এর বদলে মানচিত্র, বিশ্ব মানচিত্র, সংযুক্ত করুন ব্যবহার করুন।';
// Task 696: a project that already knows where it is (lat/lon, an EPSG coordinate system, or an
// attached world map) opens the placement steps already answered. Tom's own sentence for this case
// from his 2026-09-16 edits, with the step 1 button added because the wizard opens at step 1.
$ec_lang['lpn_georef_answered']='এই প্রকল্পটি ইতিমধ্যে জিওরেফারেন্সড, তাই নেটওয়ার্কটি ইতিমধ্যে মানচিত্রে আছে এবং কিছুই সরানো হয়নি। এটি সঠিক জায়গায় আছে কিনা পরীক্ষা করুন, তারপর মডেলটি এখানে বসান বোতাম এবং এই অবস্থান রাখুন বোতাম চাপুন।';
$ec_lang['lpn_georef_intro']='মডেলটি বসাতে দুটি ধাপ লাগে। ধাপ 1 আনুমানিক: আপনি যখন এর পেছনের মানচিত্র প্যান ও জুম করেন, মডেলটি স্ক্রিনে স্থির থাকে, যতক্ষণ না সাইটটি মোটামুটি সঠিক স্কেলে মডেলের নিচে আসে। এই ধাপে কোনো ঘূর্ণন নেই। ধাপ 2 নিখুঁত: মডেলটি নিজেই টেনে আনুন, আকার বদলান ও ঘোরান। প্রকল্পটি সারা পৃথিবীর মানচিত্রে শুরু হয়, তাই আগে অবস্থান খুঁজে নিন, তারপর মডেলটি এখানে বসান বোতাম চাপুন।';
$ec_lang['lpn_georef_adjust']='মডেলটি এখন মানচিত্রের সাথে সংযুক্ত, তাই এটি মানচিত্রের সাথে সরে। মডেলটি সরাতে টেনে আনুন, আকার বদলাতে একটি কোণ টেনে আনুন, অথবা ঘোরাতে মডেলের ওপরের গোল হাতলটি টেনে আনুন। অথবা নিচে ভূমির দূরত্ব ও ঘূর্ণন কোণ লিখুন।';
$ec_lang['lpn_georef_step1']='ধাপ ১ এর ২ — দ্রুত';
$ec_lang['lpn_georef_step2']='ধাপ ২ এর ২ — নিখুঁত';
$ec_lang['lpn_georef_step1_hint']='প্রকল্পটি স্ক্রিনে স্থির থাকে। এর নিচের মানচিত্র প্যান ও জুম করুন, যতক্ষণ না মানচিত্র মোটামুটি সঠিক স্কেলে মোটামুটি সঠিক অবস্থান দেখায়, তারপর মডেলটি এখানে বসান বোতাম চাপুন।';
$ec_lang['lpn_georef_detach']='আবার তুলে নিন';
$ec_lang['lpn_georef_size_prompt']='পূর্ব থেকে পশ্চিমে প্রকল্পের আনুমানিক প্রস্থ কত?';
// ---- The icon-only toolbar (dev/toolbar-icons.md) ----
$ec_lang['lpn_tool_add_chain_tip']='সংযোগস্থল ও পাইপ পরপর যোগ করুন: একটি সংযোগস্থল যোগ করতে মানচিত্রে একটি বিন্দু নির্দিষ্ট করুন, তারপর প্রতিটি পরের বিন্দু নির্দিষ্ট করে একটি পাইপ ও একটি সংযোগস্থল যোগ করুন। কোনো বিদ্যমান নোড থেকে চালিয়ে যেতে সেটি নির্দিষ্ট করুন। চেইন শেষ করতে Esc চাপুন।';
// The Shape tool (Task 779). The word is Tom's: "we call it a 'Shape'".
$ec_lang['lpn_tool_add_shape']='চিত্র';
$ec_lang['lpn_tool_add_shape_tip']='মানচিত্রে একটি বিন্দু, একটি পলিলাইন বা একটি বহুভুজ আঁকুন। চিত্র একটি টীকা এবং নেটওয়ার্কের অংশ নয়। প্রতিটি বিন্দু নির্দিষ্ট করুন, তারপর শেষ করতে শেষ বিন্দুটি আবার নির্দিষ্ট করুন, Enter চাপুন, বা রাইট-ক্লিক করুন। চিত্রটিকে বহুভুজে বন্ধ করতে প্রথম বিন্দুটি আবার নির্দিষ্ট করুন।';
// Edited by TGH 2026-09-07; the Shift sentence rewritten 2026-09-08 on his ruling that Shift keeps
// the selection and toggles what the shape catches (it used to say "add").
$ec_lang['lpn_tool_area_tip']='এলাকা নির্বাচন: উইন্ডো/লাসো/বহুভুজ।';
$ec_lang['lpn_area_selected']='{n}টি নির্বাচিত।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_area_none']='সেই এলাকায় কিছুই পাওয়া যায়নি।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_vertices_tip']='পাইপের শীর্ষবিন্দু যোগ ও সরান। শীর্ষবিন্দু যোগ করতে পাইপে একটি বিন্দু নির্দিষ্ট করুন, সরাতে একটি শীর্ষবিন্দু নির্বাচন করুন, এবং স্থানান্তর করতে একটি শীর্ষবিন্দু টেনে আনুন। শীর্ষবিন্দু স্বয়ংক্রিয় দৈর্ঘ্য বদলায়, কিন্তু স্থানীয় ক্ষতি যোগ বা পরিবর্তন করে না।';
$ec_lang['lpn_tool_undo_tip']='পূর্বাবস্থায় ফেরার ইতিহাসের দৈর্ঘ্য = 20টি কাজ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_zoom_extent_tip']='পুরো নেটওয়ার্ক মানচিত্র উইন্ডোতে ধরান। এর বদলে টেনে একটি আয়তক্ষেত্রে জুম করতে W চাপুন, অথবা সম্পূর্ণ অঙ্কন দেখান টুলবার বোতামের কোণের ছোট ত্রিভুজটি নির্বাচন করুন। মানচিত্রের ওপরের ডানের জুম নিয়ন্ত্রণও দেখুন।';
$ec_lang['lpn_tool_zoom_selection_tip']='নির্বাচিত উপাদানগুলো মানচিত্র উইন্ডো জুড়ে ধরানোর জন্য মানচিত্র জুম করুন। আগে এক বা একাধিক উপাদান নির্বাচন করুন।';
$ec_lang['lpn_tool_zoom_window_tip']='কোণ নির্দিষ্ট করুন অথবা একটি আয়তক্ষেত্র টানুন। সম্পূর্ণ অঙ্কন দেখান-এর জন্য আবার চাপুন।';
// Tom's wording, 2026-09-25.
// Tom's wording, 2026-09-25.
// Edited by TGH 2026-09-07
$ec_lang['lpn_find_menu_tip']='সহজ বা জটিল খুঁজুন ও প্রতিস্থাপন করুন';
// **"Toolbar"** (Tom renamed it from "Toolbar key" to "Toolbar" on 2026-09-30).
// The row is not a second toolbar and not a repeat of one -- it is the LEGEND for an icon-only
// strip, derived from toolbarIconIndex, and on a touch screen it is the only way to read the
// strip at all without a deliberate press-and-hold. The row earns its place.
$ec_lang['lpn_help_icons']='টুলবার';
// ---- The right panel: Visibility ----
$ec_lang['lpn_pane_right_toggle']='দৃশ্যমানতা';
$ec_lang['lpn_color_legend_open_tip']='রঙের সেটিংস খুলে এই রঙগুলো পরিবর্তন করতে চাপুন।';
$ec_lang['lpn_color_node_field']='নোড রঙের ভিত্তি';
$ec_lang['lpn_color_link_field']='লিংকের রঙ';
$ec_lang['lpn_color_ramp_sequential']='অনুক্রমিক';
$ec_lang['lpn_color_ramp_diverging']='বিপরীতমুখী';
// The ramp picker (ROADMAP Tasks 427 and 429). The RAMPS themselves carry no names on screen --
// the picker is pictures -- so the only strings here are the family headings, the controls beside
// them, and the three ways a typed range limit can be refused.
$ec_lang['lpn_settings_color_classes']='ব্যান্ডের সংখ্যা';
// "Data classification method", the trade's own term -- ArcGIS Pro's help page is titled
// "Data classification methods" and QGIS calls the act "Classify"; quantile, natural breaks
// (Jenks) and equal interval are all named there. "Range allocation" was our own coinage and
// appears in none of the reference tools. Tom, 2026-08-19: "Don't drop the 'method'. That's the
// point of this control." -- the dropdown holds METHODS, and the noun alone would name the result.
$ec_lang['lpn_color_mode']='ব্যান্ড বণ্টন';
$ec_lang['lpn_color_ranges_note']='নিচের সীমাগুলো একবার নির্ধারিত হলে স্থির থাকে; ফলাফল পরিবর্তিত হলেও সেগুলো তা অনুসরণ করে না। উপরে একটি ডেটা শ্রেণিবিন্যাস পদ্ধতি বেছে নিলে সিস্টেমের বর্তমান অবস্থা থেকে সীমাগুলো নির্ধারিত হয়। আপনি হাতে কোনো মান পরিবর্তন করলে, উপরের পদ্ধতিটি নিজে নির্ধারিত হয়ে যায়।';
$ec_lang['lpn_color_criterion_note']='এই পদ্ধতি তার সীমাগুলো একটি নকশা মানদণ্ড থেকে নেয়, তাই এই পদ্ধতি বেছে নেওয়া অবস্থায় রঙের সংখ্যা স্থির থাকে।';
$ec_lang['lpn_color_break_number']='একটি সীমা অবশ্যই একটি সংখ্যা হতে হবে। মানচিত্র অপরিবর্তিত আছে।';
$ec_lang['lpn_color_break_order']='প্রতিটি সীমা তার আগেরটির চেয়ে বড় হতে হবে। মানচিত্র অপরিবর্তিত আছে।';
$ec_lang['lpn_color_break_count']='রঙের সংখ্যার চেয়ে একটি কম সীমা থাকতে হবে। মানচিত্র অপরিবর্তিত আছে।';
$ec_lang['lpn_color_ramp_qualitative']='গুণগত';
$ec_lang['lpn_color_ramp_rainbow']='রংধনু';
$ec_lang['lpn_color_ramp_rainbow_eg']='EPANET-এর সাথে মেলে';
$ec_lang['lpn_color_example_material']='সামগ্রী';
$ec_lang['lpn_color_ramp_ylgnbu']='হলুদ থেকে নীল';
$ec_lang['lpn_color_ramp_rdylbu']='লাল থেকে নীল, হলুদের মধ্য দিয়ে';
$ec_lang['lpn_georef_drop']='মডেলটি এখানে বসান';
$ec_lang['lpn_georef_finish']='এই অবস্থান রাখুন';
$ec_lang['lpn_georef_scale']='অঙ্কন এককপ্রতি ভূমির দূরত্ব';
// Edited by TGH 2026-09-07
// R-219 (Tom, 2026-09-24, answering R-190): the sentence that replaces the retired "These are
// already lat/lon" button -- typing 1 here reaches the same result the button used to, for a file
// whose own numbers should be used unchanged.
$ec_lang['lpn_georef_scale_tip']='স্বয়ংক্রিয়ভাবে হিসাব করা হয়। বদলাতে সম্পাদনা করুন। ফাইলের স্থানাঙ্ককে অপরিবর্তিত ভূমির দূরত্ব হিসেবে ব্যবহার করতে 1 লিখুন, যেমন স্থানাঙ্ক পদ্ধতিহীন ফাইলের জন্য।';
$ec_lang['lpn_georef_rotation']='ঘড়ির কাঁটার বিপরীতে ঘোরান (ডিগ্রি)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_rotation_tip']='নতুন স্থানাঙ্ক পদ্ধতির সাথে মেলাতে পুরো মডেলের ঘড়ির কাঁটার বিপরীতে ঘূর্ণন।';
// Tom's own wording for these two, from his 2026-09-16 edits (dev/tom-coordinate-vocabulary-2026-09-16.md):
// the wizard now ends on whichever coordinate system File, Convert as chose, not always lat/lon.
$ec_lang['lpn_georef_confirm']='মডেলটি মানচিত্রের এই স্থানে বসাবেন? পরেও উপাদানগুলো একটি একটি করে টেনে আনা যাবে। এগিয়ে গেলে সব স্থানাঙ্ক একসাথে রূপান্তরিত হয়। পুরোনো স্থানাঙ্ক ফিরে পেতে এই প্রকল্পটি সংরক্ষণ না করে বন্ধ করুন এবং মূল প্রকল্পটি খুলুন।';
$ec_lang['lpn_georef_done']='এই প্রকল্প এখন নতুন স্থানাঙ্ক পদ্ধতিতে আছে। আরও সমন্বয় দরকার এমন যেকোনো উপাদান আপনি টেনে সরাতে পারেন।';
$ec_lang['lpn_georef_backdrop_unrotated']='পটভূমি চিত্রটি মডেলের সাথে সরানো ও আকার পরিবর্তন করা হয়েছে, কিন্তু ঘোরানো যায়নি। এটি ঠিক করতে মানচিত্র, পটভূমি চিত্র, সরান ব্যবহার করুন।';
$ec_lang['lpn_georef_empty']='সেই ফাইলে কোনো নেটওয়ার্ক নেই, তাই বসানোর মতো কিছু নেই।';
$ec_lang['lpn_georef_unavailable']='বসানোর টুলটি লোড হয়নি। পৃষ্ঠাটি পুনরায় লোড করে আবার চেষ্টা করুন।';
// Switching projects while a model is being placed corrupted BOTH of them (Tom, 2026-09-08),
// so the strip refuses and says which two commands end the wizard.
$ec_lang['lpn_georef_tab_locked']='প্রকল্প বদলানোর আগে "এই অবস্থান রাখুন" বোতাম দিয়ে রূপান্তর শেষ করুন, অথবা বাতিল চাপুন। অবস্থান নির্ধারণ শুধু এই প্রকল্পের জন্য প্রযোজ্য।';
// Saving during the wizard writes a document whose coordinates are half moved, so Save takes the
// same refusal (Tom, 2026-09-08: *"Maybe the Save button should be disabled for consistency."*).
// Its own sentence rather than the one above: the two commands that end the wizard are the same,
// and "before you switch projects" is not true of a save.
$ec_lang['lpn_georef_save_locked']='সংরক্ষণ করার আগে "এই স্থাপনা রাখুন" বোতাম দিয়ে স্থাপনা শেষ করুন, অথবা Cancel চাপুন। প্রকল্পটি এখনও বসানো হচ্ছে, তাই পর্দায় যা আছে তা এখনও ফাইলে যা লেখা হবে তা নয়।';
$ec_lang['lpn_goto_menu']='একটি অক্ষাংশ ও দ্রাঘিমাংশে যান…';
// Edited by TGH 2026-09-07
// **TOM'S OWN TWO SENTENCES, 2026-09-08**, replacing a longer pair and an explanation he struck:
// *"The tip clarification is pointless IMO because nobody thinks that a single number is a
// lat/lon."* The parser accepts `38,122` and `38.122` as a pair on his ruling of the same day; the
// examples in lpn_goto_bad show all three shapes, which is where somebody whose last attempt failed
// is actually reading.
$ec_lang['lpn_goto_prompt']='অক্ষাংশ ও দ্রাঘিমাংশ, এই ক্রমে';
$ec_lang['lpn_goto_bad']='এটি একটি অক্ষাংশ ও একটি দ্রাঘিমাংশ নয়। 38 -122 এর মতো চেষ্টা করুন, মাঝে একটি ফাঁকা স্থান দিয়ে।';
$ec_lang['lpn_georef_goto']='যান…';
$ec_lang['lpn_georef_twopt']='দুটি জানা বিন্দু ব্যবহার করুন';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_twopt_tip']='অঙ্কনের দুটি বিন্দুর প্রকৃত অক্ষাংশ ও দ্রাঘিমাংশ জানা থাকলে মডেলটি সঠিকভাবে বসান। তাদের একটি নির্দিষ্ট করুন, এর অক্ষাংশ ও দ্রাঘিমাংশ লিখুন, তারপর দ্বিতীয় বিন্দুর জন্য একই করুন। অবস্থান, স্কেল ও ঘূর্ণন সেই দুটি বিন্দু থেকে হিসাব করা হয়। বাতিল করতে আবার চাপুন, অথবা Esc চাপুন।';
$ec_lang['lpn_georef_twopt_pick1']='অঙ্কনে এমন একটি বিন্দু নির্দিষ্ট করুন যার অক্ষাংশ ও দ্রাঘিমাংশ আপনি জানেন।';
$ec_lang['lpn_georef_twopt_pick2']='এখন দ্বিতীয় একটি জানা বিন্দু নির্দিষ্ট করুন, প্রথমটি থেকে যতটা সম্ভব দূরে।';
$ec_lang['lpn_georef_twopt_same']='এটি আপনি প্রথমে যে বিন্দু বেছে নিয়েছিলেন। একটি ভিন্ন বিন্দু বেছে নিন।';
$ec_lang['lpn_georef_twopt_done']='মডেলটি এখন আপনার দেওয়া দুটি বিন্দুতে বসানো হয়েছে। এটি যাচাই করুন, তারপর এই অবস্থান রাখুন বোতাম চাপুন।';

// ---- The bottom pane (ROADMAP Task 434) ----
// One panel below the map, holding a tab for each thing that is read while the map is edited: the
// profile first, tables later. The toggle is on the toolbar because it is the strip a reader
// scans for "what else can this page show me".
$ec_lang['lpn_pane_toggle']='নিচের প্যানেল';
$ec_lang['lpn_pane_toggle_tip']='মানচিত্রের নিচের প্যানেল দেখান বা লুকান। এতে প্রতিটি ধরনের উপাদানের জন্য একটি সারণি এবং গ্রাফ থাকে।';
$ec_lang['lpn_pane_resize']='প্যানেলটি লম্বা বা খাটো করতে টেনে আনুন';
$ec_lang['lpn_pane_tab_junctions']='জাংশন';
$ec_lang['lpn_pane_tab_reservoirs']='জলাধার';
$ec_lang['lpn_pane_tab_tanks']='ট্যাংক';
$ec_lang['lpn_pane_tab_pipes']='পাইপ';
$ec_lang['lpn_pane_tab_pumps']='পাম্প';
$ec_lang['lpn_pane_tab_valves']='ভালভ';
$ec_lang['lpn_pane_tab_tip']='স্প্রেডশিটের মতো সারণিতে উপাদান সম্পাদনা করুন। ফলাফলের কলাম সম্পাদনা করা যায় না। কীবোর্ড শর্টকাটের জন্য সহায়তা, নোট দেখুন।';
$ec_lang['lpn_pane_popout']='একটি বাক্সে খুলুন';
$ec_lang['lpn_pane_none']='এই নেটওয়ার্কে এখনও এগুলোর কোনোটিই নেই।';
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
$ec_lang['lpn_pane_text_attached']='সংযুক্ত';
$ec_lang['lpn_pane_not_used']='ব্যবহৃত হয়নি';
// What a filtered table says above its rows, so hidden rows always have a visible cause. {q} is the
// query line, {n} how many rows are showing and {all} how many the table holds unfiltered.
$ec_lang['lpn_pane_filter_note']='{q} দ্বারা ফিল্টার করা হয়েছে। {all}টির মধ্যে {n}টি দেখানো হচ্ছে।';
$ec_lang['lpn_pane_filter_clear']='সব দেখান';
// Added to the filtered table's line (Task 738): rows edited since Filter in table was pressed stay
// in the table even when they no longer match, dimmed and marked, until it is pressed again. {n} is
// how many. Worded as a label and a count so no plural form is needed.
$ec_lang['lpn_pane_filter_stale']='যে সারিগুলো আর মেলে না: {n}।';
// Not lpn_pane_none: the network may be full of pipes and none of them match the filter, which is a
// different fact and the one the reader needs.
$ec_lang['lpn_pane_filter_none']='এই সারণিতে ফিল্টারের সাথে কিছুই মেলে না।';
// Selection only (Task 757): the Tables pane filtered to what is selected on the map. Parallel to
// lpn_pane_filter_note. The line names the Find filter too when both are on.
$ec_lang['lpn_pane_filter_sel_note']='শুধু নির্বাচন। {all}টির মধ্যে {n}টি দেখানো হচ্ছে।';
$ec_lang['lpn_pane_filter_sel_and']='{q} দ্বারা ফিল্টার করা এবং শুধু নির্বাচন। {all}টির মধ্যে {n}টি দেখানো হচ্ছে।';
$ec_lang['lpn_pane_filter_sel_none']='নির্বাচিত উপাদানগুলোর কোনোটিই এই সারণিতে নেই।';
$ec_lang['lpn_pane_sel_only']='শুধু নির্বাচন';
$ec_lang['lpn_pane_sel_only_none']='কোনো উপাদান নির্বাচিত নেই। আগে মানচিত্রে উপাদান নির্বাচন করুন।';
// Show scenarios (Tom, 2026-10-05): the table's cell menu switch that lists every asset once per
// scenario, with a Scenario column after ID.
$ec_lang['lpn_pane_scn_show']='দৃশ্যকল্প দেখান';
// Two switches on the cell menu while Show scenarios is on (Tom, 2026-10-07): keep only the rows whose
// scenario holds a value of its own in this table, and keep only the open scenario's rows.
$ec_lang['lpn_pane_scn_ov_only']='শুধু নিজস্ব মান';
$ec_lang['lpn_pane_scn_cur_only']='শুধু বর্তমান দৃশ্যকল্প';
$ec_lang['lpn_pane_inactive_show']='নিষ্ক্রিয় টপোলজি অন্তর্ভুক্ত করুন';
// The line above a table while either switch is on, beside the filter's own Show all. {filters} is one
// or both of the two switch names, joined by a comma; {n} the rows showing, {all} the rows without them.
$ec_lang['lpn_pane_scn_filter_note']='{filters}। {all}-এর মধ্যে {n}টি দেখানো হচ্ছে।';
// The cell menu's item that removes the selected cells' scenario overrides, so each reads what its
// scenario inherits (Tom, 2026-10-06). Greyed when no selected cell holds one.
$ec_lang['lpn_ovm_child_ask']='অধস্তন নিজস্ব মান মুছবেন (মোট {n}টি)?';
$ec_lang['lpn_ovm_child_tip']='অধস্তন দৃশ্যকল্পগুলো এই মানের নিজস্ব মান দেয় (মোট {n}টি)। তাদের নিজস্ব মান মুছতে ক্লিক করুন।';
$ec_lang['lpn_ovm_dot_clear']='মুছতে ক্লিক করুন।';
$ec_lang['lpn_ovm_dot_set']='উত্তরাধিকারসূত্রে পাওয়া। দেখানো মান ধরে রেখে এই দৃশ্যকল্পে এটিকে নিজস্ব মান করতে ক্লিক করুন।';
$ec_lang['lpn_pane_clear_override']='নিজস্ব মান মুছুন';
// The tip on a table cell holding a value set in its row's scenario (Tom, 2026-10-06: "Demand alt.:
// Max day"). {category} is an lpn_alt_cat_* name; {alternative} is the alternative's name, which
// in Basic mode is its scenario's.
$ec_lang['lpn_pane_scn_alt_tip']='{category} বিক.: {alternative}';
// The pin beside the ID in the first column. The ID itself was this control until 2026-09-19,
// underlined and turning link blue; the ID is an ordinary editable cell now and this is the way
// back to the map. It is the button's ONLY name, the button having no text, so it is both the tip
// and what a screen reader says, with the ID read after it.
$ec_lang['lpn_pane_goto_tip']='জুম ও নির্বাচন করুন';
$ec_lang['lpn_goto_on_map']='মানচিত্রে দেখান';
$ec_lang['lpn_pane_select_on_map']='মানচিত্রে নির্বাচন করুন';
$ec_lang['lpn_pane_unselect_on_map']='মানচিত্রে নির্বাচন বাতিল করুন';
$ec_lang['lpn_pane_print']='টেবিল প্রিন্ট করুন';
// Tom, 2026-10-06. Copy with headings puts the heading line, unit included, above the selected cells; plain
// Copy never does. The two Export rows download the whole table as shown.
$ec_lang['lpn_pane_copy_heads']='কলামের শিরোনামসহ কপি করুন';
// Tom, 2026-10-07. File, Export to, ODS/XLSX/CSV file: a box asking which tables and which scenarios.
// {format} is ODS, XLSX or CSV, the file format's own name, never translated.
$ec_lang['lpn_export_table_title']='{format}-এ এক্সপোর্ট করুন';
$ec_lang['lpn_export_table_current']='বর্তমান';
$ec_lang['lpn_export_table_all']='সব';
$ec_lang['lpn_export_table_go']='এক্সপোর্ট';
$ec_lang['lpn_export_table_scn_note']='ফলাফল শুধু সর্বশেষ গণনা করা দৃশ্যকল্পের জন্য এক্সপোর্ট করা হয়।';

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
$ec_lang['lpn_menu_project']='পানি';
// THE ONE MENU-BAR ITEM WITH A TIP (Task 499.02). The other five are the words every application
// uses; this one is ours, and the tip says what a person gains by opening it. **The value is TOM'S
// OWN FINAL WORDING, 2026-08-24, and it is set verbatim** -- an earlier draft added "under the map"
// to his sentence, which was both an edit he did not make and factually wrong: the transport sits in
// the TOOLBAR, above the map. Do not qualify this sentence again. The rule it states is in
// dev/looped-network-calculator-scope.md: every command lives in the menu bar, the transport is the
// one exception, and it is exempt because it is a position in a run rather than a command.
$ec_lang['lpn_menu_project_tip']='পানি নেটওয়ার্ক মডেলিংয়ের সাথে সংশ্লিষ্ট সবকিছু (অ্যানিমেশন চালানোর নিয়ন্ত্রণ বাদে)';
$ec_lang['lpn_tables_menu']='টেবিল';
// Water > Morph (Task 781; Tom, 2026-10-14: *"I like the term 'Morph' (Transform) for this feature"*;
// first built as Change type, Tom, 2026-10-05: *"It would be nice to provide a tool under Water or Tables
// to Change node type for any asset, where if it has information that can't be ported to the new
// type, we alert and ask."*). The fly-out reuses lpn_tool_add_junction/_reservoir/_tank. The box it
// asks in lists one line per value lost: {id} is the asset's ID, {property} a field label the
// popup already uses, {value} the number or name with its unit, {scenario} a scenario's name.
// dev/asset-type.md.
$ec_lang['lpn_morph_menu']='ধরন পরিবর্তন করুন';
$ec_lang['lpn_morph_tip']='নির্বাচিত নোডগুলোকে সংযোগস্থল, জলাধার বা ট্যাংকে, অথবা নির্বাচিত লিংকগুলোকে পাইপ, পাম্প বা ভালভে পরিবর্তন করুন। প্রতিটি তার ID, অবস্থান, সংযোগ এবং নতুন ধরনেও থাকা সব মান বজায় রাখে। ভিত্তিতে উপাদানটিই বদলায়, এবং কোনো মান হারিয়ে গেলে আগে আপনাকে জিজ্ঞাসা করা হয়। অন্য যেকোনো দৃশ্যকল্পে নতুন ধরনটি শুধু সেই দৃশ্যকল্পে একটি নিজস্ব মান, এবং শুধু নতুন ধরনে থাকা মানগুলো সেটিংস > উপাদান > শুরুর মান থেকে শুরু হয়।';
$ec_lang['lpn_morph_ok']='পরিবর্তন করুন';
// {ids} lists the selected assets of the other kind (nodes when a link type was chosen, and links
// when a node type was chosen), separated by commas.
$ec_lang['lpn_morph_other_kind']='একটি নোডকে শুধু অন্য ধরনের নোডে, এবং একটি লিংককে শুধু অন্য ধরনের লিংকে পরিবর্তন করা যায়। পরিবর্তন করা হয়নি: {ids}';
// The Properties row shown where a scenario morphs the asset (Task 781): the type it is in this
// scenario, beside the override marker.
$ec_lang['lpn_field_type_tip']='এই দৃশ্যকল্পে এই উপাদানের ধরন, ধরন পরিবর্তন করুন দিয়ে সেট করা। মূল দৃশ্যকল্পের ধরন ব্যবহার করতে নিজস্ব মান মুছুন।';
$ec_lang['lpn_change_type_lost']='এই মানগুলো হারিয়ে যাবে:';
// The key to the lines under it (Tom, 2026-10-06: *"Provide a key for the loss report. 'ID: Lost entry'."*).
$ec_lang['lpn_change_type_key']='প্রতিটি লাইন: ID: যে বৈশিষ্ট্য ও মান হারিয়ে যাবে';
$ec_lang['lpn_change_type_line']='{id}: {property}, {value}';
$ec_lang['lpn_change_type_line_scenario']='{id}: {property} {value}, দৃশ্যকল্প {scenario}-এ';
$ec_lang['lpn_change_type_line_alternative']='{id}: {property} {value}, বিকল্প {alternative}-এ';
$ec_lang['lpn_change_type_more']='আরও {n}টি।';
// Heads the lines a tank-to-reservoir or reservoir-to-tank change states rather than loses: the
// water surface is carried, so the new head or water depth is listed with its value.
$ec_lang['lpn_change_type_surface']='এগুলো পানির তল আগের জায়গায় রাখে। জলাধারের হেড হলো ট্যাংকের উচ্চতা ও তার পানির গভীরতার যোগফল, আর ট্যাংকের পানির গভীরতা হলো জলাধারের হেড থেকে তার উচ্চতা বিয়োগ করলে যা থাকে:';
$ec_lang['lpn_change_type_meaning']='এই কন্ট্রোল ও রুলগুলো পরিবর্তনাধীন একটি নোডকে পরীক্ষা করে, এবং সেটিকে ভিন্নভাবে পড়বে: সংযোগস্থল পরীক্ষিত হয় চাপ দিয়ে, আর ট্যাংক বা জলাধার পানির স্তর দিয়ে।';
// The link half (Tom, 2026-10-06: "Proceed."). Each heads a list of "ID: entry" lines.
$ec_lang['lpn_change_type_born']='এই মানগুলো নতুন, নতুন আঁকা উপাদানের মতো নির্ধারিত:';
$ec_lang['lpn_change_type_no_curve']='{id}: পাম্পের হেড কার্ভ বেছে নেওয়া নেই, তাই একটি বেছে না নেওয়া পর্যন্ত পাম্প কোনো হেড যোগ করে না, এবং .inp এক্সপোর্টে এটি পাইপ হিসেবে লেখা হয়';
$ec_lang['lpn_change_type_becomes']='{id}: {property} {value}, দৃশ্যকল্প {scenario}-এ, হয়ে যায় {new}';
$ec_lang['lpn_change_type_customers']='শুধু পাইপ গ্রাহককে সেবা দেয়, তাই এই গ্রাহকরা বদলে বন্ধনীতে দেখানো নোডের সাথে যুক্ত হয়, যেখানে তাদের চাহিদা ইতিমধ্যেই প্রয়োগ করা আছে। তারা যেখানে আঁকা আছে সেখানেই থাকে, এবং তাদের চাহিদা অপরিবর্তিত থাকে:';
$ec_lang['lpn_change_type_setting']='এই কন্ট্রোল ও রুলগুলো পরিবর্তনাধীন একটি লিংকের সেটিং দেয় বা পরীক্ষা করে। সেটিং পাইপ, পাম্প ও ভালভে ভিন্ন রাশি, তাই এগুলো সেটিংটি ভিন্নভাবে পড়বে:';
$ec_lang['lpn_change_type_rules']='এই রুল লাইনগুলো একটি লিংককে তার ধরন দিয়ে নির্দেশ করে, এবং এর পরিবর্তে তার নতুন ধরন নির্দেশ করবে:';
$ec_lang['lpn_tables_menu_tip']='নিচের প্যানেলে টেবিলে উপাদান দেখুন ও সম্পাদনা করুন।';
// The Run row's own tip, NOT lpn_time_run_tip: this row exists partly to answer "where is my Run
// button?" for somebody whose project recalculates by itself, and that sentence is not true of the
// toolbar button, which is the one that goes away.
// Edited by TGH 2026-09-07
$ec_lang['lpn_run_menu_tip']='সিমুলেশন রান করে। সেটিংস, হিসাব, সমাধানকারী-এ "স্বয়ংক্রিয়ভাবে পুনরায় গণনা করুন" চালু থাকলে প্রয়োজন নেই। সেটি বন্ধ থাকলে টুলবারে একটি "চালান" বোতাম দেখা যায়।';
// ---- automatic recalculation (Task 467) ----
// "Simulation" rather than "network" or "results": it is the word EPANET uses for working a network
// out over time, and this switch is about the run, not about the drawing.
$ec_lang['lpn_settings_auto_run']='স্বয়ংক্রিয়ভাবে পুনরায় গণনা করুন';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_auto_run_tip']='পুনরায় গণনা খুব ধীর হলে বন্ধ করুন। এটি চালু থাকলে চালান বোতাম লুকানো থাকে।';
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
$ec_lang['lpn_time_run_slow']='এই নেটওয়ার্ক গণনা করতে {secs} সেকেন্ড লেগেছে, এবং "স্বয়ংক্রিয়ভাবে পুনরায় গণনা করুন" চালু আছে, তাই প্রতিটি পরিবর্তনের পর এটি গণনা করে। এটি থামাতে এবং "চালান" বোতাম দেখাতে, সেটিংস, হিসাব, সমাধানকারী-এ "স্বয়ংক্রিয়ভাবে পুনরায় গণনা করুন" বন্ধ করুন।';
// Moved out of the suite-wide More menu, 2026-08-13 (Tom: "the walkthrough is a little
// incongruous... Should it go in the lpn menu instead?"). It should, for two reasons the More menu
// could not satisfy. The post is entirely about THIS calculator, so beside About/Install/Contact
// the plural read as "guides to the calculators" and overstated it; here it needs no qualifier.
// And every other menu-bar item acts on the project, while this one leaves the site -- unremarkable
// as a row inside Help, out of place as a sixth document verb.
$ec_lang['lpn_menu_help']='সহায়তা';
// PLURAL is literally true and is not aspirational (Tom, 2026-08-13): the single post contains
// three use-case walkthroughs of this calculator. So the row links straight to the post; no blog
// label page is needed to make the plural honest.
//
// The post is in English and the label does NOT say so (Tom, 2026-08-13): "I am inclined to take my
// chances with automatic browser translators and not flag it as English." Browser translation is
// good enough on a blog page, and a permanent "(in English)" cost more, constantly, than the
// occasional reader who meets it untranslated.
$ec_lang['lpn_help_screenshots']='স্ক্রিনশট গ্যালারি';
$ec_lang['lpn_help_walkthroughs']='ধাপে ধাপে নির্দেশিকা';
// Replaces "Clear project" (Task 211). Tom, 2026-08-04: that command was a vestige of the days when
// this page held ONE project -- with tabs, emptying a project is not a thing anyone needs, because
// starting a new tab and closing the old one is the same act in fewer ideas. What is genuinely still
// wanted is emptying the DRAWING while keeping the project: duplicate a project, delete its network,
// keep its settings and its background image.
$ec_lang['lpn_edit_delete_network']='নেটওয়ার্ক মুছুন';
$ec_lang['lpn_confirm_delete_network']='এই প্রকল্পের প্রতিটি নোড, পাইপ ও টেক্সট মুছবেন? পটভূমি চিত্র, প্রকল্পের নাম ও সেটিংস রাখা হয়।';
// Find and replace (Tasks 420, 353 and 389). One panel does all three jobs: an exact ID lookup,
// which is what EPANET's Map Finder does; a condition on a value, which nothing else offers; and a
// write to everything the condition matched. **It is called by the standard name** -- Tom,
// 2026-08-24: "call it the standard 'Find and replace'. Do that under Edit. Very conventional,
// though deceptively understated for such a powerful thing, as always." The understatement is the
// point: a conventional name is what makes a powerful command findable by somebody who has never
// read a word about this page.
$ec_lang['lpn_find_menu']='খুঁজুন ও প্রতিস্থাপন করুন';
// Copy and Paste properties (Task 782; Tom, 2026-10-12: a clipboard, no confirmation). Identity and
// placement are never pasted.
$ec_lang['lpn_copy_props_menu']='বৈশিষ্ট্য কপি করুন';
$ec_lang['lpn_copy_props_done']='{id}-এর বৈশিষ্ট্য কপি করা হয়েছে।';
$ec_lang['lpn_copy_props_no_overrides']='কপি করার মতো কোনো নিজস্ব মান নেই।';
$ec_lang['lpn_copy_props_done_ov']='এই দৃশ্যকল্পে {id}-এর নিজস্ব মান কপি করা হয়েছে।';
$ec_lang['lpn_paste_alt_created']='এই দৃশ্যকল্পের জন্য {category} বিকল্প {name} তৈরি করা হয়েছে।';
$ec_lang['lpn_paste_props_menu']='নির্বাচনে বৈশিষ্ট্য পেস্ট করুন';
$ec_lang['lpn_paste_props_off_none']='কিছু কপি করা নেই। একটি উপাদানে রাইট-ক্লিক বা লং প্রেস করে বৈশিষ্ট্য কপি করুন বেছে নিন।';
$ec_lang['lpn_paste_props_off_select']='যেগুলোতে পেস্ট করবেন সেই উপাদান নির্বাচন করুন, তারপর নির্বাচনে বৈশিষ্ট্য পেস্ট করুন বেছে নিন।';
$ec_lang['lpn_paste_props_off_kind']='কপি করা বৈশিষ্ট্য গ্রহণ করতে পারে এমন কোনো নির্বাচিত উপাদান নেই।';
$ec_lang['lpn_tsb_menu']='সময় সিরিজ গ্রাফ';
// The map's right-click (and long press) menu on a Text and on a dragged label (2026-10-14). Edit text
// opens the in-place editor; Reset position sends a dragged label or an attached Text home.
$ec_lang['lpn_ctx_edit_text']='টেক্সট সম্পাদনা করুন';
$ec_lang['lpn_ctx_reset_position']='অবস্থান রিসেট করুন';
$ec_lang['lpn_ctx_reset_position_off_tip']='শুধু একটি লেবেল বা একটি সংযুক্ত টেক্সট, যা তার নিজের অবস্থান থেকে টেনে সরানো হয়েছে, রিসেট করা যায়।';
$ec_lang['lpn_tsb_off_tip']='বর্ধিত-সময়কালের ফলাফল দরকার। সেটিংস, হিসাব, সময়-এ মোট চলার সময় সেট করুন এবং গণনা করুন।';
$ec_lang['lpn_tsb_close']='গ্রাফ বন্ধ করুন';
$ec_lang['lpn_tsb_resize']='আকার বদলাতে টানুন';
$ec_lang['lpn_tsb_quantity']='গ্রাফের জন্য রাশি';
$ec_lang['lpn_tsb_max']='আরেকটি খোলার আগে একটি গ্রাফ বন্ধ করুন। সর্বোচ্চ {n}টি খোলা থাকে।';
$ec_lang['lpn_paste_done_one']='{id}-এর বৈশিষ্ট্য {to}-এ পেস্ট করা হয়েছে। বদলানো মান: {n}।';
$ec_lang['lpn_paste_done_many']='{id}-এর বৈশিষ্ট্য {m}টি উপাদানে পেস্ট করা হয়েছে। বদলানো মান: {n}।';
$ec_lang['lpn_paste_skip_breakdown']='পেস্ট করা হয়নি: {n} (চাহিদা শ্রেণির একটি তালিকা)।';
$ec_lang['lpn_paste_skip_valve']='পেস্ট করা হয়নি: {n} (ভালভের ধরন আলাদা)।';
$ec_lang['lpn_find_title']='খুঁজুন ও প্রতিস্থাপন করুন';
$ec_lang['lpn_find_scope']='কী অনুসন্ধান করবেন';
$ec_lang['lpn_find_scope_all']='সবকিছু';
$ec_lang['lpn_find_scope_source']='উৎস';
$ec_lang['lpn_find_source_no_chemical']='কোনো রাসায়নিক অনুসরণ করা হচ্ছে না, তাই কোনো নোডের উৎস নেই।';
$ec_lang['lpn_find_property']='বৈশিষ্ট্য';
$ec_lang['lpn_find_condition']='শর্ত';
$ec_lang['lpn_find_value']='মান';
$ec_lang['lpn_find_btn']='খুঁজুন';
// THE TABLE FILTER (Task 597). {q} is the query line as the reader wrote it, {n} and {all} are
// whole numbers. Tom, 2026-09-06: "Maybe Find could have next to the Find button a Filter in tables
// button ... with a selector for which table." Task 708, 2026-09-23: the button sits on the
// same line as Find. R-197 (2026-09-25), after the selector was cut and Tom reported "We lost the
// selector now": "I think what is simplest and closest to what we have is a simple 'Filter in
// table' button ... I think it implies that we filter all tables insofar as we can if 'Everything'
// is selected." One button, no selector; which table(s) it fills follows the scope in
// buildFilterRow()/applyTableFilter(), never a control of its own.
$ec_lang['lpn_find_filter_btn']='বর্তমান সারণিতে ফিল্টার করুন';
$ec_lang['lpn_find_filter_tip']='অনুসন্ধান করা প্রতিটি সারণিতে ওপরের "কী অনুসন্ধান করবেন"-এর সাথে মেলে শুধু সেই সারিগুলো দেখান।';
// The multi-table receipt, printed when "Everything" (or a typed compound query) filters more than
// one table at once: one {table}: {n} of {all} row per table the query could be asked of, joined
// into {rows} of the summary line below. Every number is a count already shown on the table's own
// banner; this line only says which tables got one.
$ec_lang['lpn_find_filter_row']='{table}: {all}-এর মধ্যে {n}';
$ec_lang['lpn_find_filter_summary']='{q} দিয়ে ফিল্টার করা হয়েছে। {rows}।';
// The one case a typed query can reach with no table left to fill: every property it names is one
// no table on this page carries (Everything.Connectivity, filtering junctions and reservoirs and
// tanks, does not reach this line; it is here for a future property that names nothing at all).
$ec_lang['lpn_find_filter_none']='এই কোয়েরি কোনো টেবিলে প্রযোজ্য নয়।';
// The conditions read as the middle of a sentence: "ID contains 12", "Pressure below 20".
// Keep them lowercase, so the three pull-downs read left to right, and keep them COPULA-FREE
// (Task 438 Wave 0): a finite verb has to agree with the property noun chosen in the select above
// it, and no one fixed fragment can agree with Diameter, Elevation and Status at once.
// **THE COMPARISON WORDS ARE EPANET'S** (Tom, 2026-09-06: "EPANET uses Below, Equal to, and Above
// for filter comparisons. I like this."). They were "greater than" and "less than" until the table
// filter shipped (Task 597), and one vocabulary across the two boxes is the whole point: a filter
// and a search that teach different words for one idea are two things to learn. The old spellings
// are still ACCEPTED by the query parser, so a line written down before the change still reads.
$ec_lang['lpn_find_op_contains']='ধারণ করে';
$ec_lang['lpn_find_op_equals']='সমান';
$ec_lang['lpn_find_op_gt']='বেশি';
$ec_lang['lpn_find_op_lt']='কম';
// A condition that takes no value: it asks whether the asset states this property at all.
$ec_lang['lpn_find_op_empty']='খালি';
// {n} is a whole number.
$ec_lang['lpn_find_count']='{n}টি পাওয়া গেছে। একটিতে যেতে সেটি নির্বাচন করুন।';
$ec_lang['lpn_find_shift_hint']='নির্বাচন সেটে না থাকলে যোগ করতে, আর থাকলে অপসারণ করতে টগল করতে Shift+ক্লিক করুন।';
$ec_lang['lpn_find_none']='কিছুই মেলেনি।';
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
$ec_lang['lpn_find_op_top']='{n}টি সর্বোচ্চ';
$ec_lang['lpn_find_op_bottom']='{n}টি সর্বনিম্ন';
// EPANET's Map Finder calls this "Adjacent Links". Said plainly here: the pipes, pumps and valves
// that meet at the node you found.
$ec_lang['lpn_find_no_value']='কী খুঁজতে হবে তা লিখুন।';
// Task 540: the disconnected-node report. "Disconnected" is three different faults and each is
// said as a CONDITION on one property, so the report is the Find panel with a different condition
// rather than a second tool. Each op completes the sentence "Junction.Connection ___".
$ec_lang['lpn_find_prop_connection']='সংযোগ';
$ec_lang['lpn_find_prop_demand_desc']='চাহিদা বিভাগের বিবরণ';
// **ALL FOUR ARE TOM'S OWN WORDS, 2026-08-26**, and so is the ORDER. His frame: *"I see two
// points, sources and this node. And I see either no connection (missing link) or no open
// connection."* Two points x two kinds of break, plus his original local question, is this menu.
// They NEST -- each row is the one above plus one more way to be cut off -- which is what a
// searcher wants: pick how wide to cast. Earlier wordings ("is cut off for any reason", "is
// behind closed links", "reaches no source") presented four mutually exclusive cases he did not
// recognise, and "is behind closed links" never said behind them RELATIVE TO WHAT. Do not restore.
$ec_lang['lpn_find_op_conn_unlinked']='নোডে কোনো লিংক নেই';
$ec_lang['lpn_find_op_conn_noopen']='নোডে কোনো খোলা লিংক নেই';
$ec_lang['lpn_find_op_conn_nolinksource']='উৎস পর্যন্ত কোনো লিংক পথ নেই';
$ec_lang['lpn_find_op_conn_noopensource']='উৎস পর্যন্ত কোনো খোলা পথ নেই';
// A result row prints the NARROWEST condition true of that node beside its id, because "no links"
// says more than "no open path to a source" and both are true of the same node. It prints the
// SAME four keys above with the first letter capitalized in code (findConnLabel()), not a second
// capitalized copy of each (Task 699, Tom 2026-09-30: "do the Find redesign").
// "None" is the good news a report is run for, so it is said out loud rather than left as a blank
// box.
$ec_lang['lpn_find_conn_none']='প্রতিটি নোড সংযুক্ত।';
$ec_lang['lpn_find_conn_no_fixed']='এই নেটওয়ার্কে কোনো জলাধার বা ট্যাংক নেই, তাই পৌঁছানোর মতো কোনো উৎস নেই। শুধু নোডে কোনো লিংক নেই এবং নোডে কোনো খোলা লিংক নেই অনুসন্ধান করা যাবে।';
// Task 540: the query written as one line, above the Find button -- and typed into. The controls
// write it and it writes the controls, so it teaches the shape of a search by being operated from
// either end.
$ec_lang['lpn_find_query_tip']='লেখা কোয়েরি হিসেবে দেওয়া অনুসন্ধান। কোয়েরি বদলালে ওপরের নিয়ন্ত্রণগুলো হালনাগাদ হয়।';
$ec_lang['lpn_find_query_label']='কোয়েরি';
// Tom's own line, 2026-08-26, and "expandable" is his word: it says the grammar will grow.
$ec_lang['lpn_find_query_hint']='শর্তগুলোকে এবং, অথবা ও () দিয়ে একত্র করুন';
// The two joining words. They are TRANSLATED, like every other word in the query line -- but the
// English spellings are accepted in every language as well, so a query pasted from a colleague or
// from our documentation still runs.
$ec_lang['lpn_find_q_and']='এবং';
$ec_lang['lpn_find_q_or']='অথবা';
// When the typed query says more than three pull-downs can say, the pull-downs LEAVE rather than
// stand there describing a search that is not the one about to run.
$ec_lang['lpn_find_q_aside']='নিচের কোয়েরিটি নিয়ন্ত্রণ দিয়ে প্রকাশ করা যায় না, তাই সেগুলো লুকানো আছে।';
$ec_lang['lpn_find_q_restore']='পরিবর্তে নিয়ন্ত্রণ ব্যবহার করুন';
$ec_lang['lpn_replace_q_bad']='এই কোয়েরিটি বোঝা যাচ্ছে না, তাই কিছুই পরিবর্তন করা যাবে না। প্রথমে উপরে এটি ঠিক করুন।';
// The parse errors. Each says what could not be understood and where, and NONE of them is followed
// by a search: a query that cannot be read searches nothing.
// {n} is a whole number; {w} is the word the reader typed; {list} is a comma-separated list of the
// words that would have worked.
$ec_lang['lpn_find_q_err_pos']='(অক্ষর {n}-এ)';
$ec_lang['lpn_find_q_err_empty']='কোয়েরিটি খালি, তাই কিছুই অনুসন্ধান করা হবে না।';
$ec_lang['lpn_find_q_err_scope']='{w} নামে অনুসন্ধানের মতো কিছু নেই। এর একটি চেষ্টা করুন: {list}';
$ec_lang['lpn_find_q_err_dot']='যা অনুসন্ধান করবেন এবং তার বৈশিষ্ট্যের মাঝে একটি বিন্দু (.) দিন, যেমন Junction.ID';
$ec_lang['lpn_find_q_err_prop']='{scope}-এর কোনো বৈশিষ্ট্য নয়: {w}। এর একটি চেষ্টা করুন: {list}';
$ec_lang['lpn_find_q_err_op']='{prop}-এর জন্য কোনো শর্ত নয়: {w}। এর একটি চেষ্টা করুন: {list}';
$ec_lang['lpn_find_q_err_value']='এই শর্তের পরে একটি মান দরকার: {op}';
$ec_lang['lpn_find_q_err_quote']='লেখা মানের চারপাশে উদ্ধৃতি চিহ্ন দিন: {w} কোনো সংখ্যা নয়।';
$ec_lang['lpn_find_q_err_quote_end']='এই উদ্ধৃত লেখার কোনো সমাপনী উদ্ধৃতি চিহ্ন নেই।';
$ec_lang['lpn_find_q_err_close']='এই বন্ধনী ( খোলা হয়েছিল কিন্তু কখনো বন্ধ হয়নি।';
$ec_lang['lpn_find_q_err_open']='এই বন্ধনী ) কিছুই বন্ধ করে না।';
$ec_lang['lpn_find_q_err_end']='এর পরে কিছু আশা করা হয়নি। দুটি অনুসন্ধান {and} বা {or} দিয়ে জোড়া দিন।';
// Replace (Task 389): the same search, plus a write. It sits inside the Find panel, so the heading
// says what the section does to the list above it rather than naming a second tool. "Assets" is the
// word this page already uses for its nodes and pipes.
$ec_lang['lpn_replace_title']='যা পাওয়া গেছে তা পরিবর্তন করুন';
$ec_lang['lpn_replace_prop']='পরিবর্তনযোগ্য বৈশিষ্ট্য';
$ec_lang['lpn_replace_value']='নতুন মান';
$ec_lang['lpn_replace_source']='নতুন মানের উৎস';
$ec_lang['lpn_replace_asked']='যে নোডগুলোর উচ্চতা অনুরোধ করা হয়েছে ({n})। পাওয়া গেলে ফলাফল দেখা যাবে।';
$ec_lang['lpn_replace_btn']='পরিবর্তন করুন';
// The count IS the confirmation: a bulk write reaches assets spread over a map the user is not
// looking at, so it is shown, and answered, before anything is written. {n} is a whole number.
$ec_lang['lpn_replace_preview']='উপাদান পরিবর্তন করবেন ({n})?';
$ec_lang['lpn_replace_apply']='সেগুলো পরিবর্তন করুন';
$ec_lang['lpn_replace_done']='যে উপাদান পরিবর্তিত হয়েছে: {n}। এটি এক ধাপে পূর্বাবস্থায় ফেরানো যায়।';
$ec_lang['lpn_replace_none']='কিছুই পরিবর্তিত হবে না।';
$ec_lang['lpn_replace_no_value']='নতুন মানটি লিখুন।';
$ec_lang['lpn_replace_scope']='ওপরে এক ধরনের উপাদান বেছে নিন। পরিবর্তন করুন শুধু সেই ধরনের মান বদলায়।';
// ---- the profile view (ROADMAP Task 409) ------------------------------------------------------
// A drawing of the ground and the hydraulic grade line along one chosen route through the network.
// {u} is a unit name, {n} a count and {len} a length; they are substituted, not concatenated, so a
// language that puts the unit somewhere else can.
$ec_lang['lpn_profile_menu']='প্রোফাইল';
$ec_lang['lpn_graphs_menu']='গ্রাফ';
// **THE SYNONYMS ARE IN dev/plain-sentences.md, THE CHANNEL MEANT FOR THEM.** They
// shipped as `lpn_profile_tip_syn` / `lpn_profile_title_syn` -- ordinary $ec_lang keys with no call
// site, which nothing rendered and which a sprint would have translated into 26 languages for
// nobody to read. Sprint 459's Wave 0 found them; Tom ruled the move on 2026-08-24 ("these _syns
// are really needed. Are they simply keyed wrong? I guess 1. My mistake."), which is the written
// permission a plain sentence requires. Same text, correct channel.
$ec_lang['lpn_profile_title']='একটি পথ ধরে প্রোফাইল';
// Task 433 -- the path chooser. The gesture is Google Directions': click the start node, move over
// the map to see the path, click to add a stop, double-click to finish.
$ec_lang['lpn_profile_draw_start']='যে নোড থেকে পথ শুরু হবে সেটি নির্বাচন করুন।';
$ec_lang['lpn_profile_draw_more']='পথ দেখতে মানচিত্রের ওপর সরান। একটি নোড যোগ করতে সেটি নির্বাচন করুন। শেষ করতে ডাবল-ক্লিক করুন। Esc বাতিল করে।';
$ec_lang['lpn_profile_draw_blocked']='{a} থেকে {b} পর্যন্ত কোনো পথ নেই। অন্য একটি নোড নির্বাচন করুন।';
$ec_lang['lpn_profile_tap_start']='যে নোড থেকে পথ শুরু হবে সেটি নির্বাচন করুন।';
$ec_lang['lpn_profile_tap_more']='পথ দেখতে একটি নোড নির্বাচন করুন। এটি যোগ করতে চেপে ধরে রাখুন। শেষ করতে ডাবল-ট্যাপ করুন। বাতিল করতে আবার প্রোফাইল চাপুন।';
$ec_lang['lpn_profile_say_idle']='মানচিত্রে নতুন একটি পথ নির্বাচন করতে আবার প্রোফাইল চাপুন।';
$ec_lang['lpn_profile_none']='এখনও কোনো পথ নেই। মানচিত্রে একটি নির্বাচন করতে আবার প্রোফাইল চাপুন।';
$ec_lang['lpn_profile_choose']='একটি শুরুর নোড ও একটি শেষের নোড নির্বাচন করুন।';
$ec_lang['lpn_profile_no_path']='এই দুটি নোড কোনো পথ দিয়ে সংযুক্ত নয়।';
$ec_lang['lpn_profile_no_solve']='এখনও কোনো ফলাফল নেই, তাই শুধু ভূমির রেখাটিই আঁকা হয়েছে।';
$ec_lang['lpn_profile_summary']='নোড: {n}, দৈর্ঘ্য: {len} {u}';
$ec_lang['lpn_profile_axis_station']='পথ ধরে দূরত্ব ({u})';
$ec_lang['lpn_profile_axis_elev']='উচ্চতা ও হেড ({u})';
$ec_lang['lpn_profile_ground']='ভূপৃষ্ঠ';
$ec_lang['lpn_profile_hgl']='হাইড্রোলিক গ্রেড লাইন';
// ---- Task 509: the two operations the control column took with it ----------------------------
// Task 506 removed the From/To pull-downs and the waypoint chips, and with them the only way to
// change ONE end of a path or take ONE node off it. They come back in an overlay box over the map,
// reached by this button, so the panel stays one line and the map keeps its full width. The four
// keys above (`_from`, `_to`, `_through`, `_clear`) are the box's own labels again.
$ec_lang['lpn_profile_edit']='সম্পাদনা';
$ec_lang['lpn_profile_edit_tip']='পথের পুরোটা আবার না এঁকে এর একটি প্রান্ত পরিবর্তন করুন, অথবা এটি থেকে একটি নোড সরিয়ে দিন।';
// **A POINTER/TOUCH PAIR, and the suffix is the VERB each one uses.** `_click` was `_say` until
// Tom read it (2026-08-27: *"What is '_say' supposed to mean? Don't you mean '_click'?"*). He is
// right: its twin is `_tap`, so the only thing the two names can honestly differ by is the word
// inside them, and `_say` named nothing at all.
$ec_lang['lpn_profile_edit_click']='পথের যেকোনো বিন্দু সরাতে টেনে আনুন। আপনার যোগ করা কোনো বিন্দু সরাতে সেটি নির্বাচন করুন।';
$ec_lang['lpn_profile_edit_tap']='পথের যেকোনো বিন্দু সরাতে টেনে আনুন। আপনার যোগ করা কোনো বিন্দু সরাতে সেটি নির্বাচন করুন।';
$ec_lang['lpn_profile_edit_nowhere']='পথের একটি বিন্দুকে অবশ্যই একটি নোড হতে হবে। পথটি অপরিবর্তিত রইল।';
// ---- Task 510: paths kept in the project, by name ---------------------------------------------
// A client report carries the same three or four profiles every time, so a path is worth keeping.
// {n} is a count, {name} a name the user typed and {ids} a list of node names; all substituted.
$ec_lang['lpn_profile_saved']='সংরক্ষিত পথসমূহ';
$ec_lang['lpn_profile_new']='নতুন সংরক্ষিত পথ…';
$ec_lang['lpn_profile_new_name']='পথ {n}';
$ec_lang['lpn_profile_rename']='পথের নাম পরিবর্তন করুন…';
$ec_lang['lpn_profile_delete']='পথ মুছুন';
$ec_lang['lpn_profile_open']='EPANET প্রোফাইল ফাইল খুলুন…';
$ec_lang['lpn_profile_file_done']='ফাইল থেকে প্রোফাইল পড়া হয়েছে: এই নেটওয়ার্কে {total}টি নোডের মধ্যে {used}টি পাওয়া গেছে।';
$ec_lang['lpn_profile_file_missing']='ফাইলে উল্লেখ আছে কিন্তু এই নেটওয়ার্কে নেই: {ids}।';
$ec_lang['lpn_profile_file_short']='ফাইলে এই নেটওয়ার্কের দুটির কম নোডের উল্লেখ আছে, তাই আঁকার মতো কোনো প্রোফাইল নেই।';
$ec_lang['lpn_profile_prompt_name']='এই পথের নাম';
$ec_lang['lpn_profile_delete_confirm']='সংরক্ষিত পথ {name} মুছবেন? অঙ্কনটি নিজে পরিবর্তিত হবে না।';
$ec_lang['lpn_profile_none_saved']='এখনও কোনো সংরক্ষিত পথ নেই';
$ec_lang['lpn_profile_missing']='সংরক্ষিত পথ {name} এমন নোড ব্যবহার করে যা এই প্রকল্পে নেই: {ids}';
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
$ec_lang['lpn_ts_menu']='সময় সিরিজ';
$ec_lang['lpn_ts_tip']='একটি বর্ধিত সময়কালের সিমুলেশন জুড়ে এক বা একাধিক উপাদানের ফলাফলের গ্রাফ আঁকুন।';
$ec_lang['lpn_ts_title']='মান বনাম সময়';
$ec_lang['lpn_ts_group_nodes']='নোড';
$ec_lang['lpn_ts_group_links']='লিংক';
$ec_lang['lpn_pgraph_none']='বর্তমান রানে এই উপাদানের কোনো ফলাফল নেই।';
// The Properties graph's own selector entry for a source share (Tom, 2026-09-30: "In selector, use
// 'Source share from {trace node}'"). Distinct from the shared lpn_result_source_share, which still
// labels the bare quantity everywhere else -- the Tables column, Find's property list, the Labels
// popover and the colour legend -- where naming the trace node in every heading would be clutter.
$ec_lang['lpn_pgraph_source_share_from']='{node} থেকে উৎস অংশ';
$ec_lang['lpn_result_pump_head_tip']='পাম্প সাকশন থেকে ডিসচার্জ পর্যন্ত যে হেড যোগ করে, ধনাত্মক সংখ্যা হিসেবে দেখানো। সমাধানকারী ও EPANET ফাইল এটিকে ঋণাত্মক হেড ক্ষতি হিসেবে ধারণ করে।';
// The Full report puts every node and link in one table, where a node's Head column already sits, so a
// pump's column there says whose head it is. Elsewhere the pump's own row or tab says so, and lpn_result_pump_head is enough.
$ec_lang['lpn_report_pump_head']='পাম্প হেড';
$ec_lang['lpn_ts_add']='নির্বাচিতগুলো যোগ করুন';
// Said out loud rather than ignored: a button that does nothing cannot be told from a broken one.
$ec_lang['lpn_ts_add_none']='যোগ করার মতো কিছু পাওয়া যায়নি।';
$ec_lang['lpn_ts_clear']='সব সরিয়ে ফেলুন';
$ec_lang['lpn_ts_chip_tip']='গ্রাফ থেকে {id} সরিয়ে ফেলুন';
$ec_lang['lpn_ts_none']='এখনও গ্রাফ করার মতো কিছু নেই। মানচিত্রে উপাদান নির্বাচন করুন এবং নির্বাচিতগুলো যোগ করুন-এ ক্লিক করুন।';
// The run belongs to EPANET alone, so this is also what a page whose engine is unreachable lands
// on; the status bar says why in that case, and lpn_time_no_period covers the project that has set
// no run time at all.
$ec_lang['lpn_ts_no_frames']='এখনও কোনো বর্ধিত সময়কাল ফলাফল নেই। সিমুলেশন চালাতে চালান চাপুন।';
$ec_lang['lpn_ts_summary']='উপাদান: {n}, প্রতিবেদনের সময়: {steps}';
$ec_lang['lpn_ts_axis_time']='অতিবাহিত সময়';
// EPANET's Frequency Plot (Task 600): one value over every junction or every pipe, at the time the
// map shows, against the percent of them less than it. "Percent less than" is EPANET's own axis
// title. {n} and {total} are counts, {time} an elapsed time; all substituted, never concatenated.
// The Junctions/Pipes choice reuses lpn_pane_tab_junctions and lpn_pane_tab_pipes.
$ec_lang['lpn_freq_menu']='ফ্রিকোয়েন্সি';
$ec_lang['lpn_freq_tip']='একটি বৈশিষ্ট্যের ফ্রিকোয়েন্সি বিতরণ';
$ec_lang['lpn_freq_title']='মানের বিতরণ';
$ec_lang['lpn_freq_none']='এই মানের জন্য এখনও কোনো ফলাফল নেই, তাই গ্রাফ করার মতো কিছু নেই।';
$ec_lang['lpn_freq_summary']='প্লট করা হয়েছে: {total}-এর মধ্যে {n}';
$ec_lang['lpn_freq_summary_time']='প্লট করা হয়েছে: {total}-এর মধ্যে {n}, {time}-এ';
$ec_lang['lpn_freq_axis_percent']='কম মানের শতাংশ';
// EPANET's Contour Plot (Task 600), drawn as a layer under the map rather than in a window of its
// own, from the pipes outward. {n} and {p} are counts, {k} and {i} numbers, {u} a unit symbol, {m} a
// distance in metres; all substituted. lpn_contour_buffer_unit follows the Buffer number box.
// lpn_contour_consent_1..4 are the terrain question's four paragraphs, reworded for what the contour
// plot sends: tile numbers for the network's area, not each node's latitude and longitude.
$ec_lang['lpn_contour_menu']='কনটুর';
$ec_lang['lpn_contour_tip']='মানচিত্রে একটি কনটুর প্লট দেখান: নোডের রংগুলো পাইপ বরাবর ও তার পাশে ছড়িয়ে পড়ে, সাথে লেবেলযুক্ত কনটুর রেখা। এটি ঠিক করতে বা বন্ধ করতে একটি বাক্স খোলে।';
$ec_lang['lpn_contour_plot']='কনটুর প্লট';
$ec_lang['lpn_contour_show']='প্লট দেখান';
$ec_lang['lpn_contour_fill']='ভরাট';
$ec_lang['lpn_contour_fill_tip']='মসৃণ এক শ্রেণি থেকে পরের শ্রেণিতে রংগুলো মিশিয়ে দেয়। ব্যান্ড রঙের কী-এর প্রতিটি শ্রেণিকে সমতলভাবে রাঙায়।';
$ec_lang['lpn_contour_fill_smooth']='মসৃণ';
$ec_lang['lpn_contour_fill_bands']='ব্যান্ড';
$ec_lang['lpn_contour_opacity']='ভরাটের অস্বচ্ছতা';
$ec_lang['lpn_contour_lines']='কনটুর রেখা';
$ec_lang['lpn_contour_interval']='ব্যবধান';
$ec_lang['lpn_contour_buffer']='বাফার (× মধ্যমা পাইপ দৈর্ঘ্য)';
$ec_lang['lpn_contour_buffer_unit']='× পাইপের মধ্যক দৈর্ঘ্য';
$ec_lang['lpn_contour_buffer_tip']='প্রতিটি পাইপ থেকে রঙের পৌঁছানোর দূরত্ব, পাইপের মধ্যক দৈর্ঘ্যের গুণিতক হিসেবে। বাইরের অংশে এটি ক্রমশ মিলিয়ে যায়।';
$ec_lang['lpn_contour_few']='কনটুর আঁকার জন্য নোড খুব কম।';
$ec_lang['lpn_contour_support']='কনটুর প্লট: {n}টি নোড, {p}টি পাইপ বরাবর এবং তাদের পাশে পাইপের মধ্যক দৈর্ঘ্যের {k} গুণ পর্যন্ত ইন্টারপোলেট করা হয়েছে। পাম্প, ভালভ বা বন্ধ লিংকের ওপর দিয়ে কোনো রং নেই।';
$ec_lang['lpn_contour_support_lines']='প্রতি {i} {u} অন্তর কনটুর রেখা।';
$ec_lang['lpn_contour_too_many']='এই ব্যবধানে কনটুর রেখা অনেক বেশি; আঁকতে ব্যবধান বাড়ান।';
$ec_lang['lpn_contour_dem']='নোডগুলোর মাঝের ভূমি Mapbox DEM থেকে';
$ec_lang['lpn_contour_dem_tip']='নোডগুলোর মাঝখানে চাপ হয়ে যায় ইন্টারপোলেট করা হেড বিয়োগ Mapbox DEM থেকে পাওয়া ভূমির উচ্চতা, তাই যে পাহাড়ে নেটওয়ার্কের কোনো নোড নেই সেখানে এটি সর্বনিম্ন নোড চাপের নিচে নামতে পারে। ভূমিকে কনটুর মানচিত্র হিসেবে ধরুন, জরিপ হিসেবে নয়।';
$ec_lang['lpn_contour_support_dem']='নোডগুলোর মাঝখানে চাপ হলো ইন্টারপোলেট করা হেড বিয়োগ Mapbox DEM থেকে পাওয়া ভূমির উচ্চতা, প্রায় প্রতি {m} মিটারে নমুনা নেওয়া।';
$ec_lang['lpn_contour_dem_failed']='Mapbox DEM থেকে ভূমি পড়া যায়নি, তাই চাপ শুধু নোডগুলোর মাঝে ইন্টারপোলেট করা হয়েছে।';
$ec_lang['lpn_contour_consent_1']='ভূমির ওপর চাপ আঁকতে আপনার নেটওয়ার্ক যে এলাকা জুড়ে আছে তা Mapbox মানচিত্র টাইলের নম্বর হিসেবে api.mapbox.com-এ পাঠানো হয়, সেখানকার ভূমির উচ্চতা পড়ার জন্য।';
$ec_lang['lpn_contour_consent_2']='এটি আপনার প্রকল্পের পেছনের মানচিত্রের ছবিগুলোর থেকে আলাদা প্রশ্ন। ছবিগুলো কেবল বলে আপনি কোথায় তাকিয়ে আছেন। এই টাইলগুলো বলে আপনার নেটওয়ার্ক কোথায়। Mapbox সেই টাইল নম্বর এবং আপনার IP ঠিকানা পাবে। আমরা আর কিছু পাঠাই না: কোনো নাম নয়, কোনো পাইপ নয়, কোনো প্রকল্প নয়। আমরা এর কোনো রেকর্ড রাখি না, এবং এই ডিভাইসে এই প্রশ্নের আপনার উত্তর ছাড়া আর কিছু সংরক্ষিত হয় না।';
$ec_lang['lpn_contour_consent_3']='আমরা কি আপনার নেটওয়ার্কের এলাকার টাইল নম্বর Mapbox-কে পাঠাতে পারি?';
$ec_lang['lpn_contour_consent_4']='আপনি না বললে, এই পৃষ্ঠার বাকি সবকিছু এখনকার মতোই ঠিকঠাক কাজ করবে, এবং কনটুর প্লট শুধু নোডগুলোর মাঝে আঁকা হবে। আমরা হ্যাঁ উত্তরটি মনে রাখি, যাতে আবার জিজ্ঞেস করতে না হয়। না উত্তরটি একেবারেই সংরক্ষিত হয় না।';
// EPANET's System Flow plot (Task 600). "System flow" is its Graph Selection name, "System flow
// balance" its window title, "Produced" and "Consumed" its series. The definition is its own code
// (Fgraph.pas GetSysFlow): junction and reservoir demands only, split by sign; tanks in neither.
// The axis reuses lpn_result_flow and lpn_ts_axis_time.
$ec_lang['lpn_sysflow_menu']='প্রবাহের ভারসাম্য';
$ec_lang['lpn_sysflow_tip']='বর্ধিত সময়কাল সিমুলেশন জুড়ে সময়ের বিপরীতে মোট উৎপাদিত প্রবাহ ও মোট ব্যবহৃত প্রবাহ গ্রাফে দেখান। ট্যাংক কোনো যোগফলেই ধরা হয় না, তাই যেখানে রেখা দুটি আলাদা হয়ে যায়, সেখানে ট্যাংকগুলো ভরাট বা খালি হচ্ছে।';
$ec_lang['lpn_sysflow_title']='প্রবাহের ভারসাম্য';
$ec_lang['lpn_sysflow_produced']='উৎপাদিত';
$ec_lang['lpn_sysflow_produced_tip']='জলাধার থেকে এবং ঋণাত্মক চাহিদা থেকে নেটওয়ার্কে প্রবেশ করা মোট প্রবাহ।';
$ec_lang['lpn_sysflow_consumed']='ব্যবহৃত';
$ec_lang['lpn_sysflow_consumed_tip']='প্রতিটি ধনাত্মক চাহিদার মোট: সংযোগস্থলে নেটওয়ার্ক থেকে টানা পানি, এবং জলাধারে প্রবেশ করা যেকোনো প্রবাহ।';
$ec_lang['lpn_view_units']='একক';
// Offered only when more than one file has unsaved changes, which is the only time it beats Save.
$ec_lang['lpn_file_saveall']='সব সংরক্ষণ করুন';
// {n} is a whole number. Assigned at creation as a real, renameable name -- and it is the LOWEST
// number not currently in use, so closing Project 2 makes the next new project Project 2 again. A
// counter that only ever went up would reach "Project 47" in an afternoon and read as a fault.
$ec_lang['lpn_project_numbered']='প্রকল্প{n}';
$ec_lang['lpn_project_copy_suffix']='(কপি)';
$ec_lang['lpn_project_rename']='নাম পরিবর্তন';
// The File menu. "New" is the same act as the + tab, deliberately: one function, two doors.
$ec_lang['lpn_file_new']='নতুন প্রকল্প…';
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
$ec_lang['lpn_new_coordsys']='স্থানাঙ্ক পদ্ধতি';
$ec_lang['lpn_new_coordsys_tip']='আপনার নেটওয়ার্কের স্থানাঙ্ক পদ্ধতি বেছে নিন। এই পছন্দ বদলানোর একমাত্র উপায় হলো ফাইল, এভাবে রূপান্তর করুন… দিয়ে নতুন প্রকল্পে যাওয়া, এবং সেই রূপান্তর আনুমানিক।';
// **DELETED 2026-09-25: lpn_new_coordsys_geo / lpn_new_coordsys_geo_tip.** Don't expose the word
// "projection" (dev/session-handoff.md RULINGS); once reworded, both were the identical string
// lpn_convas_epsg / lpn_convas_epsg_tip already carries, so the radio reuses those keys rather than
// keeping a second copy that could drift from Convert as's own wording of the same thing.
$ec_lang['lpn_new_coordsys_local']='স্থানীয়, স্কিমাটিক, বা কাস্টম';
$ec_lang['lpn_new_coordsys_local_tip']='জিওরেফারেন্সড নয়। আপনার নিজের ব্যাকগ্রাউন্ড ইমেজ যুক্ত করুন অথবা কোনোটিই নয়।';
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
$ec_lang['lpn_crs_view']='মানচিত্র দৃশ্য দিয়ে ফিল্টার করুন';
$ec_lang['lpn_crs_view_tip']='মানচিত্র যে স্থানটি দেখছে তা কভার করে এমন স্থানাঙ্ক পদ্ধতিগুলোই কেবল দেখান। পুরো তালিকা দেখতে টিক তুলে দিন।';
$ec_lang['lpn_crs_place']='স্থানের নাম অনুসন্ধান';
$ec_lang['lpn_crs_place_tip']='অনুসন্ধান OpenStreetMap-এর স্থান-নাম সেবায় পাঠানো হয়, এবং প্রথমবার অনুমতি চাওয়া হয়। একটি নতুন ভৌগোলিক প্রকল্পও এখানে পাওয়া স্থান থেকে শুরু হয়।';
$ec_lang['lpn_crs_search']='অনুসন্ধান করুন';
$ec_lang['lpn_crs_name']='স্থানাঙ্ক ব্যবস্থার নাম ফিল্টার';
$ec_lang['lpn_crs_name_tip']='তালিকা ফিল্টার করার লেখা: শুধু যাদের নামে বা EPSG কোডে এটি আছে সেই স্থানাঙ্ক পদ্ধতিগুলো দেখানো হয়।';
$ec_lang['lpn_crs_list_tip']='ওপরের ফিল্টারগুলো পেরিয়ে আসা স্থানাঙ্ক পদ্ধতিগুলো। একটি বেছে নিন, তারপর ঠিক আছে চাপুন।';
// Said rather than left blank: a filter that is on and filtering nothing looks broken.
$ec_lang['lpn_crs_noview']='এখনও কোনো স্থান অনুসন্ধান করা হয়নি, তাই পুরো তালিকা দেখানো হচ্ছে। উপরে একটি স্থান খুঁজুন অথবা তালিকা সংকীর্ণ করতে মানচিত্র জুম করুন।';
$ec_lang['lpn_crs_count']='{total}টির মধ্যে {n}টি স্থানাঙ্ক ব্যবস্থা তালিকাভুক্ত।';
// The same count when the list is filtered by the whole network's extent (File, Convert as, Tom
// 2026-09-26: "should automatically filter EPSG CRSes for the displayed area or network extents"),
// so the reader knows why the list is short. The Filter by map view box above still shows them all.
$ec_lang['lpn_crs_count_network']='{total}টি স্থানাঙ্ক পদ্ধতির মধ্যে {n}টি এই নেটওয়ার্ককে ধারণ করে।';
// Shown beside a coordinate system in the chooser, and beside the chosen one in the New project box,
// when this page has no transform for it. Short on purpose: it sits at the end of a register name
// that can already run to 50 characters.
$ec_lang['lpn_crs_unplaceable_mark']='(কোনো মানচিত্র নেই)';
// Shown beside WGS 84 (EPSG:4326) in the chooser only (Task 775), never on the status strip.
$ec_lang['lpn_crs_suggested_mark']='(প্রস্তাবিত)';
// The same fact in a sentence: when such a project is created, and when Go to or place name search
// is used on one. File, Convert as says it in its own words (lpn_convas_no_transform).
$ec_lang['lpn_crs_unplaceable']='{crs} তালিকাভুক্ত অল্প কয়েকটি স্থানাঙ্ক পদ্ধতির একটি যার ব্যবহারযোগ্য প্রক্ষেপণ তথ্য নেই। এর অর্থ বিশ্ব মানচিত্র, স্থানের নাম অনুসন্ধান, এবং DEM উচ্চতা কাজ করে না। আপনার স্থানাঙ্কগুলো প্রভাবিত হয় না।';
// What the status strip says when a project has no projection at all. The local grid is a plane the
// user declared the meaning of, and it sits nowhere on the Earth.
// **AND WHAT IT SAYS WHEN THE WORLD MAP IS ATTACHED BUT NAMES NO COORDINATE SYSTEM** (Tom,
// 2026-09-17). The custom georeference wizard defines a coordinate system of its own -- an anchor
// point, a scale and a turn -- and no register has a name or a number for it, so the strip says
// that it has one and that it is nobody's. Lower case: it is not a proper name.
$ec_lang['lpn_crs_unnamed']='নামহীন';
$ec_lang['lpn_crs_none']='জিওরেফারেন্সড নয়';
// **THE ONE PLACE THIS PAGE NAMES A lat/lon PROJECT'S COORDINATE SYSTEM** (R-218/2026-09-25: Tom
// asked for WGS 84 (EPSG:4326) as an ordinary catalogue entry, so this now reads that entry
// (`crsDisplayName()` in js/looped-network.js) instead of carrying its own wording -- the register's
// own name for 4326 already says what R-218 needed said, and a second string that could drift from
// the catalogue's is one this page no longer needs.
// Edited by TGH 2026-09-07
// Task 584: the page-wide rule stated where it is decided. A new project gets the hard-coded
// defaults; a preference is a template FILE rather than an invisible saved setting.
// Edited by TGH 2026-09-07
$ec_lang['lpn_new_units_tip']='একক ও অন্যান্য সেটিং প্রতিটি প্রকল্পের সাথে সংরক্ষিত হয়, তাই এই পছন্দ শুধু এই প্রকল্পের জন্য প্রযোজ্য এবং ব্রাউজার সেটিং হিসেবে সংরক্ষিত হয় না। পছন্দ পুনরায় ব্যবহার করতে একটি খালি প্রকল্প টেমপ্লেট হিসেবে সংরক্ষণ করুন এবং প্রতিটি নতুন প্রকল্প তা থেকে শুরু করুন।';
// A worked example rather than an instruction, in the placeholder where an instruction would be
// read as the answer. Petaluma is the example js/lpn-search.js already uses.
$ec_lang['lpn_new_place_hint']='ঢাকা, বাংলাদেশ';
// The button that does the thing. "Create", not "OK": a dialog's OK says nothing about what is
// about to happen, and this one makes a project.
$ec_lang['lpn_new_create']='তৈরি করুন';
$ec_lang['lpn_file_open']='খুলুন…';
$ec_lang['lpn_file_save']='সংরক্ষণ করুন';
$ec_lang['lpn_file_saveas']='নতুন নামে সংরক্ষণ করুন…';
$ec_lang['lpn_file_revert']='সংরক্ষিত সংস্করণে ফিরুন';
// Recent files (Task 258). "Files", not "projects": a project you closed was discarded, but the file
// it was saved to is still on the disk, and that is what this list reopens.
$ec_lang['lpn_file_recent']='সাম্প্রতিক ফাইল';
// Edited by TGH 2026-09-07
$ec_lang['lpn_recent_denied']='সেই ফাইল খোলার অনুমতি দেওয়া হয়নি, তাই এটি খোলা হয়নি।';
$ec_lang['lpn_recent_gone']='{file} খোলা যায়নি। এটি সরানো, নাম পরিবর্তন বা মুছে ফেলা হয়ে থাকতে পারে, তাই এটি সাম্প্রতিক তালিকা থেকে বাদ দেওয়া হয়েছে।';
// The tab strip. These are titles on small controls, so each has to stand alone with no sentence
// around it.
$ec_lang['lpn_tab_new']='নতুন প্রকল্প';
$ec_lang['lpn_tab_all']='সব প্রকল্প';
$ec_lang['lpn_tab_menu']='প্রকল্প মেনু';
$ec_lang['lpn_tab_duplicate']='অনুলিপি করুন';
$ec_lang['lpn_tab_move_left']='বামে সরান';
$ec_lang['lpn_tab_move_right']='ডানে সরান';
$ec_lang['lpn_tab_unsaved']='ফাইলে সংরক্ষিত হয়নি';
$ec_lang['lpn_import_bad_file']='সেই ফাইলটি এই পৃষ্ঠা থেকে সংরক্ষিত প্রকল্প হিসেবে পড়া যায়নি।';
$ec_lang['lpn_import_no_room']='এই প্রকল্প যোগ করার জন্য যথেষ্ট ব্রাউজার সংরক্ষণাগার অবশিষ্ট নেই। আপনার আর প্রয়োজন নেই এমন একটি প্রকল্প মুছে ফেলে আবার চেষ্টা করুন।';
// ---- EPANET .inp import (ROADMAP Task 196) ----
// The import REPORTS every difference between the file and what this page can hold, so each
// lpn_inp_drop_* key is one whole sentence naming one thing that changed and why. They are joined
// to a list of asset IDs at render time and to nothing else -- no key here is a fragment of
// another sentence, and none may become one.
// {file} is a file name; {nodes}, {links} and {units} are numbers and a unit name. Word order is
// the translator's to choose.
$ec_lang['lpn_dialog_ok']='ঠিক আছে';
// **TASK 718** (Tom, 2026-09-25: *"We have three import items. It's probably time for an Import
// sub-menu."*). The three rows -- surveyed points, an EPANET file, and libraries -- now open as a
// fly-out off one row, the same submenu idiom Help > Toolbar already uses. Each row keeps its
// own existing key and tip; only this one row is new.
$ec_lang['lpn_file_import_menu']='আমদানি করুন…';
$ec_lang['lpn_file_import_inp']='EPANET ফাইল…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_import_inp_tip']='একটি EPANET ফাইল থেকে একটি নতুন প্রকল্প তৈরি করুন, অথবা কোনো প্রকল্প খোলা থাকলে ফাইল থেকে সেটি হালনাগাদ করুন। ফাইলটি হয় .inp রপ্তানি ফরম্যাট (পছন্দের) অথবা নেটিভ .net ফরম্যাট (শেষ উপায়)। একটি EPANET-MSX মডেলও খুলতে একই সময়ে তার .msx ফাইলটি বেছে নিন।';
// The other direction (Task 281). A DOWNLOAD, so the word is Export rather than Save: this page
// keeps no handle on an `.inp` and never writes back to one.
// File > Export is a submenu (Tom, 2026-10-06), so its rows drop the verb the heading carries. The
// two keys above are what the rows were called before it.
$ec_lang['lpn_file_export_menu']='এক্সপোর্ট…';
$ec_lang['lpn_file_export_item_inp']='EPANET ফাইল…';
$ec_lang['lpn_file_export_item_geojson']='GeoJSON ফাইল…';
$ec_lang['lpn_file_export_item_ods']='ODS ফাইল…';
$ec_lang['lpn_file_export_item_xlsx']='XLSX ফাইল…';
$ec_lang['lpn_file_export_item_csv']='CSV ফাইল…';
$ec_lang['lpn_file_export_tables_tip']='টেবিল প্যানেল যেভাবে টেবিলগুলো দেখায় সেভাবে ডাউনলোড করুন, একটি ওয়ার্কবুকে প্রতিটি টেবিলের জন্য (এবং আপনার বেছে নেওয়া প্রতিটি দৃশ্যকল্পের জন্য) একটি শিট সহ, এবং এন্ট্রি আছে এমন প্রতিটি লাইব্রেরির জন্য একটি শিট: প্যাটার্ন, কার্ভ, পাইপের ধরন, ফিটিংস, নিয়ন্ত্রণ ও নিয়ম। ফলাফল শুধু সর্বশেষ গণনা করা দৃশ্যকল্পের জন্য থাকে।';
$ec_lang['lpn_file_export_csv_tip']='টেবিল প্যানেল যেভাবে একটি টেবিল দেখায় সেভাবে ডাউনলোড করুন। একটি টেবিল লাইব্রেরি ছাড়া একটি CSV ফাইল হিসেবে আসে। একাধিক টেবিল বা দৃশ্যকল্প CSV ফাইলের একটি zip ফাইল হিসেবে আসে, এন্ট্রি আছে এমন প্রতিটি লাইব্রেরির জন্য একটি ফাইলসহ। ফলাফল শুধু সর্বশেষ গণনা করা দৃশ্যকল্পের জন্য থাকে।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_export_inp_tip']='এই নেটওয়ার্কটি EPANET .inp ফাইল হিসেবে ডাউনলোড করুন (প্রযোজ্য হলে ছবিসহ একটি zip ফাইলে)। .inp ফরম্যাট যা ধারণ করতে পারে না তা পরে আপনাকে তালিকা আকারে দেখানো হয়।';
$ec_lang['lpn_status_inp_exported']='{file} এক্সপোর্ট করা হয়েছে।';
$ec_lang['lpn_status_inp_exported_picture']='{zip} এক্সপোর্ট করা হয়েছে, যাতে আছে EPANET ফাইল {file}, তার পটভূমি ছবি {picture} এবং ওয়ার্ল্ড ফাইল {world}। তিনটিই একটি ফোল্ডারে এক্সট্র্যাক্ট করুন, তারপর সেখানকার .inp EPANET-এ খুলুন; ছবিটি সাথেই আসবে।';
$ec_lang['lpn_status_inp_exported_no_picture']='{file} এক্সপোর্ট করা হয়েছে। পটভূমি ছবিটি সংরক্ষণ করা যায়নি, তাই .inp-তে কোনো ছবির উল্লেখ নেই; EPANET-এ View > Backdrop > Load দিয়ে এটি যোগ করুন।';
// {n} is a whole number. Said plainly rather than hidden: a file that quietly loses a pump curve is
// the failure this whole feature exists to prevent.
$ec_lang['lpn_inp_export_flat_customers_inactive']='এই গ্রাহকদের {n}টি এমন একটি সংযোগস্থলে নির্ধারিত যা এই দৃশ্যকল্পে নিষ্ক্রিয়, তাই তাদের চাহিদা ফাইলে নেই।';
$ec_lang['lpn_inp_export_flat_inactive_controls']='এই নিয়ন্ত্রণ ও নিয়মগুলো এমন একটি উপাদানকে উল্লেখ করে যা এই দৃশ্যকল্পে নিষ্ক্রিয়, তাই সেগুলো ফাইলে নেই: {ids}';
$ec_lang['lpn_inp_export_differences']='{n}টি জিনিস যা .inp ফরম্যাট ধারণ করতে পারে না।';
$ec_lang['lpn_inp_export_difference_one']='.inp ফরম্যাট যা ধারণ করতে পারে না এমন একটি বিষয়।';
$ec_lang['lpn_inp_export_refused']='এই প্রকল্পটি EPANET ফাইল হিসেবে লেখা যায় না: {detail}';
// Task 772: File > Export DXF file. The model's data for AutoCAD and other CAD programs.
$ec_lang['lpn_file_export_item_dxf']='DXF ফাইল…';
$ec_lang['lpn_file_export_dxf_tip']='এই নেটওয়ার্কটি AutoCAD ও অন্যান্য CAD প্রোগ্রামের জন্য ডাউনলোড করুন। নোড প্রতীক ব্লক হিসেবে, পাইপ, পাম্প ও ভালভ পলিলাইন হিসেবে লেখা হয়, এবং প্রতিটি উপাদান তার ID ও বৈশিষ্ট্যের মান, প্রকল্পের এককে, ব্লক অ্যাট্রিবিউট হিসেবে বহন করে।';
$ec_lang['lpn_dxf_export_no_utm']='DXF ফাইল লেখা হয়নি: এই নেটওয়ার্ক UTM যে অক্ষাংশ কভার করে (80° S থেকে 84° N) তার বাইরে, এবং একটি ড্রয়িং আঁকার জন্য সমতল গ্রিড দরকার।';
$ec_lang['lpn_dxf_export_refused']='DXF ফাইল লেখা হয়নি: এর জন্য প্রয়োজনীয় স্থানাঙ্ক রূপান্তর লোড হয়নি। সংযোগ পরীক্ষা করে আবার চেষ্টা করুন।';
$ec_lang['lpn_dxf_export_failed']='DXF ফাইল লেখা হয়নি: এই পৃষ্ঠার একটি ত্রুটি এটি থামিয়ে দিয়েছে ({error})।';
// The read-me written into the file as a block of attributes, on a layer that does not plot; the
// file writes it in capital letters. Each says what
// the coordinates are and claims no coordinate system the file does not have. {unit} is a length
// unit as written in English (ft, m), not translated; {crs} is a coordinate system name with its EPSG code.
$ec_lang['lpn_dxf_note_grid']='স্থানাঙ্ক: এই প্রকল্পের X ও Y, {unit}-এ। কোনো স্থানাঙ্ক ব্যবস্থা উল্লেখ করা নেই।';
$ec_lang['lpn_dxf_note_crs']='স্থানাঙ্ক: {crs}, এই প্রকল্প যেভাবে উল্লেখ করেছে হুবহু সেভাবে।';
$ec_lang['lpn_dxf_note_geo']='স্থানাঙ্ক: {crs}, মিটারে, অক্ষাংশ ও দ্রাঘিমাংশে নয়। প্রকল্পের অক্ষাংশ ও দ্রাঘিমাংশ সেই গ্রিডে রূপান্তর করা হয়েছে।';
$ec_lang['lpn_dxf_exported_geo']='{file} এক্সপোর্ট করা হয়েছে। এর স্থানাঙ্ক {crs}, মিটারে, অক্ষাংশ ও দ্রাঘিমাংশে নয়।';
// {prefix} is the layer-name prefix, C-WATR-MODL-; {example} is a whole layer name such as
// C-WATR-MODL-NODE-BASE.
$ec_lang['lpn_dxf_note_blocks']='লেয়ারের নাম {prefix}, উপাদানের কোড, একটি হাইফেন এবং বিকল্প নিয়ে গঠিত, যেমন {example}। প্রতিটি উপাদান স্কেল 1-এ বসানো একটি ব্লক, যার অ্যাট্রিবিউটের উচ্চতা 1 একক; লেখার উচ্চতা ঠিক করতে ব্লকগুলো স্কেল করুন। প্রতিটি অ্যাট্রিবিউট দৃশ্যমান; একটি উপাদানের অ্যাট্রিবিউটগুলো তার প্রতীকের পাশে একটি কলামে সাজানো থাকে।';
// {n} is a whole number; {max} is 2049. Each shortened value ends in three periods (...).
$ec_lang['lpn_dxf_note_shortened']='DXF ফাইলের অনুমোদিত দৈর্ঘ্যের ({max} অক্ষর) চেয়ে লম্বা মান: {n}। প্রতিটি ছোট করা হয়েছে এবং তিনটি বিন্দুতে শেষ হয়।';
// {n} is a whole number; {tag} is an attribute tag in capitals, BASE_DEMAND in English.
$ec_lang['lpn_dxf_note_categories']='একাধিক চাহিদা শ্রেণিযুক্ত সংযোগস্থল: {n}। তাদের {tag} অ্যাট্রিবিউটে সব শ্রেণির মূল চাহিদার যোগফল থাকে।';
// GeoJSON export (Task 728). The command is worded like Export EPANET file. Positions in a GeoJSON
// file are always longitude and latitude (RFC 7946), so a project with no place on the Earth is
// refused and told how to get one, never written with an invented coordinate system.
$ec_lang['lpn_file_export_geojson_tip']='এই নেটওয়ার্কটি QGIS, ArcGIS Pro ও অন্যান্য GIS প্রোগ্রামের জন্য GeoJSON ফাইল হিসেবে ডাউনলোড করুন। সংযোগস্থল, ট্যাংক ও জলাধার বিন্দু, আর পাইপ, পাম্প ও ভালভ হলো শীর্ষবিন্দু অনুসরণকারী রেখা। অবস্থান অক্ষাংশ ও দ্রাঘিমাংশে। নেটওয়ার্ক সমাধান করা থাকলেই শুধু ফলাফল অন্তর্ভুক্ত হয়।';
// Workspace export and import (Tom, 2026-10-07). {file}, {n}, {r}, {u} and {version} are filled in by the page.
$ec_lang['lpn_file_export_item_workspace']='ওয়ার্কস্পেস…';
$ec_lang['lpn_file_export_workspace_tip']='এই পৃষ্ঠার বিন্যাস ধারণকারী একটি ছোট ফাইল ডাউনলোড করুন: প্যানেল, টেবিল কলাম ও বাক্সগুলো কোথায় আছে, তাদের আকার, এবং কোনগুলো খোলা, ডক করা বা লুকানো, সাথে এই পৃষ্ঠার প্রদর্শন বিকল্প, যেমন কোন সহায়তা বাবল ও হোভার কার্ড দেখানো হবে। আপনার প্রকল্প, প্রকল্প সেটিংস ও কুকি (ভাষা, সম্মতি, একক) এতে থাকে না। অন্য স্ক্রিনে বা ব্রাউজারে ফাইল, আমদানি, ওয়ার্কস্পেস দিয়ে এটি লোড করুন।';
$ec_lang['lpn_file_import_workspace']='ওয়ার্কস্পেস…';
$ec_lang['lpn_file_import_workspace_tip']='ফাইল, রপ্তানি, ওয়ার্কস্পেস দিয়ে সংরক্ষিত একটি ওয়ার্কস্পেস ফাইল প্রয়োগ করুন: প্যানেল, টেবিল কলাম ও বাক্সগুলোর বিন্যাস এবং এই পৃষ্ঠার প্রদর্শন বিকল্প, যেমন কোন সহায়তা বাবল ও হোভার কার্ড দেখানো হবে। আপনার প্রকল্প ও কুকি স্পর্শ করা হয় না।';
$ec_lang['lpn_workspace_exported']='ওয়ার্কস্পেস {file}-এ সংরক্ষিত হয়েছে: {n}টি সেটিং।';
$ec_lang['lpn_workspace_imported']='{file} থেকে ওয়ার্কস্পেস প্রয়োগ করা হয়েছে। প্রয়োগ করা সেটিং: {n}। ডিফল্টে ফিরেছে: {r}।';
$ec_lang['lpn_workspace_ignored']='চেনা না যাওয়ায় উপেক্ষা করা এন্ট্রি: {u}।';
$ec_lang['lpn_workspace_refused_unreadable']='এই ফাইলটি ওয়ার্কস্পেস হিসেবে পড়া যায়নি, তাই কিছুই বদলানো হয়নি।';
$ec_lang['lpn_workspace_refused_format']='এটি এই পৃষ্ঠার সংরক্ষিত কোনো ওয়ার্কস্পেস ফাইল নয়, তাই কিছুই বদলানো হয়নি।';
$ec_lang['lpn_workspace_refused_newer']='এই ওয়ার্কস্পেস ফাইলটি এই পৃষ্ঠার একটি নতুন সংস্করণে সংরক্ষিত হয়েছিল (ফরম্যাট {version}), তাই কিছুই বদলানো হয়নি।';
$ec_lang['lpn_workspace_confirm']='এই ব্রাউজারের ওয়ার্কস্পেস লেআউট ফাইলের লেআউট দিয়ে প্রতিস্থাপন করবেন?';
$ec_lang['lpn_workspace_refused_storage']='ব্রাউজারের সঞ্চয়স্থান পূর্ণ বা অনুপলব্ধ, তাই ওয়ার্কস্পেস প্রয়োগ করা হয়নি।';
$ec_lang['lpn_geojson_refused_local']='GeoJSON ফাইলে শুধু অক্ষাংশ ও দ্রাঘিমাংশ থাকে, আর এই প্রকল্প পৃথিবীর কোনো স্থানের সাথে সম্পর্কহীন একটি স্থানীয় গ্রিডে আঁকা। আগে মানচিত্র, বিশ্ব মানচিত্র, সংযুক্ত করুন দিয়ে এটি জিওরেফারেন্স করুন, তারপর আবার এক্সপোর্ট করুন।';
$ec_lang['lpn_geojson_refused_range']='এই অবস্থানগুলো বৈধ অক্ষাংশ ও দ্রাঘিমাংশ নয়: {detail}';
$ec_lang['lpn_geojson_refused_crs']='এই প্রকল্পের স্থানাঙ্ক ব্যবস্থা ({detail}) এই পেজের পরিচিত নয়, তাই এর অবস্থানগুলো অক্ষাংশ ও দ্রাঘিমাংশে রূপান্তর করা যায় না। এই পেজের পরিচিত একটিতে প্রকল্পের একটি অনুলিপি তৈরি করতে এভাবে রূপান্তর করুন… ব্যবহার করুন, তারপর আবার এক্সপোর্ট করুন।';
$ec_lang['lpn_geojson_refused_empty']='এক্সপোর্ট করার মতো কিছু এখনও নেই। আগে একটি নেটওয়ার্ক আঁকুন বা খুলুন।';
$ec_lang['lpn_geojson_results_in']='স্ক্রিনে দেখানো ফলাফল অন্তর্ভুক্ত করা হয়েছে।';
$ec_lang['lpn_geojson_results_out']='কোনো ফলাফল অন্তর্ভুক্ত নেই, কারণ নেটওয়ার্ক সমাধান করা হয়নি।';
$ec_lang['lpn_inp_bad_file']='সেই ফাইলটি একটি EPANET নেটওয়ার্ক ফাইল হিসেবে পড়া যায়নি।';
// EPANET has two file formats. This one is about the BINARY .net that its Windows program saves;
// the way out named here always works, so keep the instruction in the message rather than leaving
// the reader to guess.
$ec_lang['lpn_net_bad_file']='এটি একটি EPANET .net ফাইলের মতো দেখাচ্ছে, কিন্তু এই পৃষ্ঠা এটি পড়তে পারেনি। EPANET-এ এটি খুলুন এবং সেখানকার ফাইল, রপ্তানি, নেটওয়ার্ক কমান্ড ব্যবহার করে .inp ফাইল হিসেবে সংরক্ষণ করুন, তারপর সেটি আমদানি করুন।';
$ec_lang['lpn_inp_report_heading']='{file} আমদানি করা হয়েছে';
$ec_lang['lpn_inp_report_counts']='{nodes}টি জাংশন, জলাধার ও ট্যাংক, {links}টি পাইপ, পাম্প ও ভালভ, {units} এককে।';
$ec_lang['lpn_inp_report_clean']='ফাইলের সব তথ্য আমদানি করা হয়েছে। কিছুই বাদ পড়েনি।';
$ec_lang['lpn_inp_report_label_anchor']='টেক্সটগুলো EPANET যেভাবে বসায় সেভাবেই বসানো হয়েছে, তাদের উপরের বাম কোণ থেকে।';
// **R-219; Tom, 2026-09-24, answering R-190**: dropping the "These are already lat/lon" button in
// favor of typing 1 for Step 2's Ground distance field means both Import and Convert as have to say
// that door still exists. Shown for any file that lands as a plain XY drawing -- Feet, Meters, None
// or no [BACKDROP] line at all, never only "None" -- because none of those states a real coordinate
// system either. See showInpReport() in js/looped-network.js.
$ec_lang['lpn_inp_report_no_crs']='EPANET ফাইলে কোনো স্থানাঙ্ক পদ্ধতি থাকে না, তাই এই ফাইলটি শুরুতে জিওরেফারেন্সড থাকবে না। এটি বিশ্ব মানচিত্রে বসাতে, মানচিত্র, বিশ্ব মানচিত্র… ব্যবহার করুন। এর স্থানাঙ্ক রূপান্তর করতে, ফাইল, এভাবে রূপান্তর করুন… ব্যবহার করুন।';
$ec_lang['lpn_inp_backdrop_attach']='{file} সংযুক্ত করুন…';
$ec_lang['lpn_inp_backdrop_attach_tip']='একটি ওয়েব পেজ স্বয়ংক্রিয়ভাবে কোনো সংশ্লিষ্ট ফাইল খুলতে পারে না। ব্যাকড্রপ ফাইলটি বেছে নিন, তাহলে নির্দিষ্ট করা অনুযায়ী বসানো হবে।';
$ec_lang['lpn_inp_backdrop_attached']='{file} সংযুক্ত করা হয়েছে, ফাইলে যেখানে থাকার কথা বলা আছে সেখানে বসানো হয়েছে।';
$ec_lang['lpn_inp_backdrop_attached_other']='{picked} সংযুক্ত করা হয়েছে, ফাইলে যেখানে থাকার কথা বলা আছে সেখানে বসানো হয়েছে। ফাইলে {file} নাম আছে, যা ভিন্ন একটি নাম।';
$ec_lang['lpn_inp_report_lead']='এই পেজ EPANET-এর প্রতিটি বৈশিষ্ট্য ব্যবহার করে না, কিন্তু ফাইলের কোনো তথ্য বাতিল করা হয় না। নিচের তালিকা দেখায় ফাইলের কোন তথ্য রাখা হয়েছে কিন্তু ব্যবহার করা হয়নি, এবং আমদানির সময় কী কী পরিবর্তন করা হয়েছে:';
$ec_lang['lpn_inp_drop_headloss']='এই ফাইল হেজেন-উইলিয়ামস সূত্র ব্যবহার করে না। এই পেজ হেজেন-উইলিয়ামস হিসাব করে, তাই পাইপের রাফনেস সংখ্যাগুলো ঠিক যেমন লেখা ছিল তেমন রাখা হয়েছে, কিন্তু এখানকার ফলাফল EPANET-এর ফলাফলের সাথে মিলবে না।';
$ec_lang['lpn_inp_drop_tank_curve']='এই ট্যাংকগুলোর পাশ সোজা নয়: ফাইল তাদের আকৃতি একটি আয়তন কার্ভ হিসেবে দেয়। কার্ভটি লাইব্রেরি বাক্সে রাখা হয়, ট্যাংক এখনও সেটির উল্লেখ করে, এবং ট্যাংক ভরা ও খালি হওয়ার সময় স্তর হিসাব করতে বর্ধিত সময়কাল সিমুলেশন এটি ব্যবহার করে। একক-সময়কাল বিশ্লেষণ প্রভাবিত হয় না, কারণ পানির তল ফাইলে উল্লেখ করা স্তরে থাকে। ফাইলের ব্যাস কার্ভের পাশে রাখা হয় এবং কার্ভহীন ট্যাংক আঁকতে ও সমাধান করতে ব্যবহৃত হয়।';
// Three outcomes a valve in a file can meet, one string each (Task 248 phase 2). Only the last is
// a loss; the first two are reported because the reader deserves to know what became of a valve
// their file states, not because anything was thrown away.
$ec_lang['lpn_inp_drop_tcv']='এই থ্রটল ভালভগুলো ফাইলে উল্লেখ করা ক্ষতিসহ থ্রটল ভালভ হিসেবে আমদানি করা হয়েছে।';
$ec_lang['lpn_inp_drop_valve_active']='এই ভালভগুলো চাপ বা প্রবাহ নিয়ন্ত্রণ করে, এবং হাইড্রোলিক অবস্থার সাথে তাদের অবস্থা বদলায়। এগুলো কোনো তথ্য না হারিয়ে আমদানি করা হয়েছে, এবং এই পেজ সেগুলো সমাধান করে।';
$ec_lang['lpn_inp_drop_valve']='এই ভালভগুলো একটি কার্ভ বা নির্দিষ্ট চাপ পতন দিয়ে বর্ণিত, যা এই পৃষ্ঠা আমদানির সময় ধারণ করতে পারেনি। এগুলো খোলা পাইপ হিসেবে আমদানি করা হয়েছে, তাই নেটওয়ার্ক সংযুক্ত থাকে, কিন্তু সেই স্থানগুলোতে চাপ ও প্রবাহ নিয়ন্ত্রিত হয় না।';
$ec_lang['lpn_inp_drop_cv']='EPANET-এ এই পাইপগুলো শুধু এক দিকে প্রবাহ অনুমোদন করে (চেক ভালভ)। এগুলো সাধারণ পাইপ হিসেবে আমদানি করা হয়েছে, তাই এখন প্রবাহ যেকোনো দিকে যেতে পারে।';
$ec_lang['lpn_inp_drop_demands']='এই জাংশনগুলোর একাধিক চাহিদা ছিল। চাহিদাগুলো যোগ করে এই পৃষ্ঠা যে একক চাহিদা ধরে রাখে তাতে মিলিয়ে দেওয়া হয়েছে।';
$ec_lang['lpn_inp_drop_patterns']='এই পেজ চাহিদার প্যাটার্ন পড়েনি, কারণ বর্ধিত সময়কাল সিমুলেশন মডিউল লোড হয়নি। প্রতিটি চাহিদা ফাইলে উল্লেখ করা মান।';
$ec_lang['lpn_inp_drop_demand_pattern']='এই সংযোগস্থলগুলোর চাহিদা রান জুড়ে বদলায়। তাদের প্যাটার্ন পুরোপুরি আমদানি করা হয়েছে, এবং দেখানো চাহিদা ঘড়ির সময়ের মান।';
$ec_lang['lpn_inp_drop_emitters']='এই জাংশনগুলোতে স্প্রিংকলার বা লিক সহগ আছে। এটি রাখা হয়েছে, এটি সমাধান করা হচ্ছে, এবং সেগুলোর প্রতিটির বৈশিষ্ট্যে Emitter coefficient বাক্সে এটি দেখানো হয়।';
$ec_lang['lpn_inp_drop_curve_long']='এই পাম্প কার্ভয় তিনটির বেশি বিন্দু ছিল। এর সর্বনিম্ন, মধ্যম ও সর্বোচ্চ বিন্দু রাখা হয়েছে, কারণ এই পৃষ্ঠা সর্বোচ্চ তিনটি বিন্দুতে একটি কার্ভ মেলায়।';
$ec_lang['lpn_inp_drop_curve_missing']='এই পাম্প এমন একটি কার্ভের উল্লেখ করে যা ফাইলে নেই। পাম্পটি কার্ভ ছাড়াই আমদানি করা হয়েছে, তাই এটি কোনো হেড যোগ করে না।';
$ec_lang['lpn_inp_drop_head_pattern']='এই জলাধারগুলোর হেড রান জুড়ে বদলায়। তাদের প্যাটার্ন পুরোপুরি আমদানি করা হয়েছে, এবং দেখানো পানির স্তর ঘড়ির সময়ের মান।';
$ec_lang['lpn_inp_drop_pump_speed']='এই পাম্পগুলো তাদের কার্ভ যে গতিতে পরিমাপ করা হয়েছিল তার ভিন্ন গতিতে চলে, অথবা রান জুড়ে গতি বদলায়। গতি ও তার প্যাটার্ন পুরোপুরি আমদানি করা হয়েছে, এবং দেখানো হেড ঘড়ির সময়ের মান।';
$ec_lang['lpn_inp_drop_setting']='এই পাইপ, পাম্প ও ভালভের এমন একটি সেটিং আছে যা এই পেজ ধারণ করতে পারে না। এগুলো খোলা হিসেবে আমদানি করা হয়েছে।';
$ec_lang['lpn_inp_drop_rules']='এই ফাইলে রুলভিত্তিক কন্ট্রোল আছে। এই পেজ সেগুলো পড়ে এবং প্রয়োগ করে। মডেল রান করলে রুলগুলো প্রয়োগ হয়, এবং এতে থাকা প্রতিটি স্তর, চাপ ও প্রবাহ এই প্রকল্পের প্রদর্শিত এককে রূপান্তরিত হয়। কোনো রুল দেখতে বা সম্পাদনা করতে লাইব্রেরির অধীনে রুল খুলুন। রুলগুলো ঠিক ফাইলে উল্লেখ করা অবস্থায় রাখা হয় এবং EPANET ফাইল সংরক্ষণ করলে আবার লেখা হয়।';
$ec_lang['lpn_inp_drop_eps']='এই ফাইলটি একটি বর্ধিত সময়কাল সিমুলেশন বর্ণনা করে। এই পেজের বর্ধিত সময়কাল সিমুলেশন মডিউল লোড হয়নি, তাই শুধু প্রাথমিক অবস্থা আমদানি করা হয়েছে।';
$ec_lang['lpn_inp_drop_quality']='এই ফাইল পানির গুণমান বর্ণনা করে: পাইপ ও ট্যাংকে প্রাথমিক ঘনমাত্রা ও বিক্রিয়ার হার। এই পেজ সেই মানগুলো পড়ে এবং ব্যবহার করে। সেটিংস, হিসাব, গুণমান-এ একটি রাসায়নিক বেছে নিন, তারপর রান জুড়ে সমগ্র নেটওয়ার্কের ঘনমাত্রা হিসাব করতে মডেলটি রান করুন। লাইনগুলো রাখা হয় এবং EPANET ফাইল সংরক্ষণ করলে আবার লেখা হয়।';
$ec_lang['lpn_inp_drop_sources_mixing']='এই ফাইল বলে নেটওয়ার্কে কোথায় একটি রাসায়নিক প্রয়োগ করা হয় এবং প্রতিটি ট্যাংকে পানি কীভাবে মেশে। প্রতিটি উৎস যে নোডে প্রয়োগ করা হয় সেখানে দেখানো হয়, এবং প্রতিটি ট্যাংক তার মিশ্রণ মডেল দেখায়। নেটওয়ার্ক মোট রান সময়ে রান করলে দুটিই ব্যবহৃত হয়।';
$ec_lang['lpn_inp_drop_energy']='এই EPANET ফাইলে পাম্পিং খরচের মডেলিং তথ্য আছে। এই পৃষ্ঠা তা পড়ে এবং ব্যবহার করে। EPANET সমাধানকারী দিয়ে মডেলটি চালান, তারপর পানি, প্রতিবেদন, পাম্প শক্তি খুলে দেখুন প্রতিটি পাম্প কতক্ষণ চলেছে, কতটা শক্তি টেনেছে, কতটা শক্তি ব্যবহার করেছে এবং তার খরচ কত। লাইনগুলো রাখা হয়, এবং আপনি একটি EPANET ফাইল সংরক্ষণ করলে সেগুলো আবার লেখা হয়।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_tags']='এই ফাইল কিছু সংযোগস্থল, পাইপ বা অন্যান্য উপাদানে ট্যাগ বরাদ্দ করে। প্রতিটি ট্যাগ আমদানি করা হয়েছে এবং তার উপাদানের বৈশিষ্ট্যে দেখা যায়, যেখানে তা দেখা বা সম্পাদনা করা যায়।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_report']='এই ফাইলে EPANET রিপোর্ট-ফরম্যাট সেটিং আছে। রান প্রতিবেদন প্রতিবেদন, রান-এর অধীনে পাওয়া যায়, কিন্তু এটি এই সেটিংসের নির্দিষ্ট করা ফরম্যাটের বদলে প্রমিত EPANET ফরম্যাট ব্যবহার করে। লাইনগুলো রাখা হয় এবং EPANET ফাইল সংরক্ষণ করলে আবার লেখা হয়।';
$ec_lang['lpn_inp_drop_sections']='এই ফাইলে একটি অংশ আছে যা এই পৃষ্ঠা মোটেও পড়ে না। এখানে এটি ব্যবহার করা হয় না। এটি অক্ষত রাখা হয়, এবং আপনি একটি EPANET ফাইল সংরক্ষণ করলে এটি আবার লেখা হয়।';
$ec_lang['lpn_inp_drop_comments']='এই ফাইলের প্যাটার্নের এই মন্তব্যের লাইনগুলো আমদানি করা হয়নি, কারণ এই পেজে সেগুলো রাখার জায়গা নেই (যেমন, একটি প্যাটার্নের সারিগুলোর মাঝখানে)। প্রতিটি প্যাটার্ন পুরোপুরি আমদানি করা হয়েছে।';
$ec_lang['lpn_inp_drop_file_options']='এই ফাইল একটি সহায়ক ফাইলের উল্লেখ করে: স্থানাঙ্ক ধারণকারী Map, অথবা আগে হিসাব করা হাইড্রোলিক্স ধারণকারী Hydraulics। এই পেজ কোনোটিই খুলতে পারে না, তাই লাইনগুলো যেমন আছে তেমন রাখা হয় এবং EPANET ফাইল সংরক্ষণ করলে আবার লেখা হয়।';
$ec_lang['lpn_inp_drop_other_options']='এই ফাইলে এমন বিকল্প বলা আছে যা এই পৃষ্ঠা পড়ে না। এখানে সেগুলো ব্যবহার করা হয় না। সেগুলো রাখা হয় এবং আপনি একটি EPANET ফাইল সংরক্ষণ করলে আবার লেখা হয়।';
$ec_lang['lpn_inp_drop_net_options']='এই EPANET .net ফাইলে এমন সেটিংস বলা আছে যার জন্য এই পৃষ্ঠায় কোনো নিয়ন্ত্রণ নেই, তাই সেগুলোর মান বহন করার বদলে এখানে তালিকাভুক্ত করা হয়েছে। বাকি সবকিছু চলে এসেছে। এগুলো দরকার হলে, EPANET-এ ফাইলটি খুলুন এবং ফাইল, রপ্তানি, নেটওয়ার্ক ব্যবহার করে এটি একটি .inp ফাইল হিসেবে সংরক্ষণ করুন, তারপর সেটি আমদানি করুন।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_net_emergency']='এটি একটি EPANET .net ফাইল ছিল, EPANET-এর নিজস্ব প্রকল্প ফরম্যাট। এই ফরম্যাটের কোনো প্রকাশিত স্পেসিফিকেশন নেই; এই পেজ উদাহরণ ফাইল থেকে অনুমান করা একটি ফরম্যাটে এটি পড়ে, তাই কোনো .inp ফাইল না থাকলেই কেবল এটি ব্যবহার করুন। .inp ফাইল হলো নথিভুক্ত ফরম্যাট যা অন্যান্য প্রোগ্রাম পড়ে: EPANET-এ একটি লিখতে ফাইল, এক্সপোর্ট, নেটওয়ার্ক ব্যবহার করুন, এবং যখনই সম্ভব সেই ফাইলটি আমদানি করুন।';
$ec_lang['lpn_inp_drop_backdrop']='এই ফাইল একটি পটভূমি চিত্রের নাম বলে কিন্তু চিত্রটি নিজেই ধারণ করে না। ফাইল, পটভূমি চিত্র, চিত্র যোগ করুন দিয়ে নিজে এটি যোগ করুন।';
$ec_lang['lpn_inp_drop_dangling']='এই পাইপগুলো এমন একটি জাংশনের নাম বলে যা ফাইলে নেই, তাই সেগুলো বাদ দেওয়া হয়েছে।';
$ec_lang['lpn_inp_drop_units']='এই ফাইলে উল্লেখ করা প্রবাহের একক এই পেজের পরিচিত নয়, তাই প্রতিটি সংখ্যা গ্যালন প্রতি মিনিট হিসেবে পড়া হয়েছে। ফলাফল ব্যবহারের আগে প্রতিটি মান পরীক্ষা করুন।';
$ec_lang['lpn_inp_drop_anchor_missing']='এই টেক্সট এমন একটি সংযোগস্থল, জলাধার বা ট্যাংকের সাথে যুক্ত ছিল যা ফাইলে নেই। ফাইলে উল্লেখ করা অবস্থানে এটি মুক্ত টেক্সট হিসেবে আমদানি করা হয়েছে এবং কোনো উপাদানের সাথে যুক্ত নয়।';
$ec_lang['lpn_import_notes_heading']='এই প্রকল্পটি একটি EPANET ফাইল থেকে পড়া হয়েছে। সেই ফাইলে যা আছে তার কিছু রাখা হয়েছে কিন্তু এই পৃষ্ঠায় ব্যবহার করা হয় না।';
// {name} is a project name; word order is the translator's to choose. Says where the user landed,
// the same way lpn_status_deleted_opened does -- an opened file becomes a NEW project here, and
// that is the part a user cannot see for themselves.
$ec_lang['lpn_status_imported']='একটি ফাইল থেকে {name} খোলা হয়েছে, এবং এটি এই ব্রাউজারে একটি নতুন প্রকল্প হিসেবে যোগ করা হয়েছে।';
// Live file link (Task 195 Phase 2). Only reachable where the browser has the File System Access
// API -- Chromium today, not Firefox or Safari -- so a translator will not find these on every
// browser they test in. That is expected, not a bug.
// {file} is a file name and {name} a project name; word order is the translator's to choose.
$ec_lang['lpn_file_type_desc']='প্রকল্প ফাইল';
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
$ec_lang['lpn_file_upload_explain']='এই ব্রাউজার কোনো ফাইলের সাথে সংযুক্ত হতে পারে না, তাই এখানে ফাইল খোলা একটি আপলোড: প্রকল্পটি এই ব্রাউজারে কপি করা হয়, এবং পরিবর্তন ফাইলে ফেরত সংরক্ষণের একমাত্র উপায় ফাইল, নতুন নামে সংরক্ষণ করুন দিয়ে ফাইলটি প্রতিস্থাপন করা।';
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
$ec_lang['lpn_file_saveas_tip_download']='ব্রাউজারের ডাউনলোড সেটিং ব্যবহার করে সংরক্ষণ করুন। এই ব্রাউজার কোনো ফাইলের সাথে সংযুক্ত হতে পারে না, তাই সংরক্ষণ করুন নিষ্ক্রিয় এবং শুধু নতুন নামে সংরক্ষণ করুন পাওয়া যায়। ব্রাউজারের "প্রতিটি ফাইল কোথায় সংরক্ষণ করবেন জিজ্ঞাসা করুন" সেটিং চালু থাকলে মূল ফাইলটি বেছে নিয়ে প্রতিস্থাপন করা যায়।';
$ec_lang['lpn_status_uploaded']='প্রকল্প ফাইল আপলোড হয়েছে। এর সাথে কোনো সংযোগ বজায় রাখা যায় না, তাই এতে ফিরিয়ে সংরক্ষণ করার একমাত্র উপায় হলো ফাইল, নতুন নামে সংরক্ষণ করুন ব্যবহার করা।';
$ec_lang['lpn_status_downloaded']='{file} ডাউনলোড হয়েছে। এই ব্রাউজার কোনো ফাইলের সাথে সংযুক্ত হতে পারে না, তাই এই প্রকল্পটি ফাইলে সংরক্ষিত হয়নি হিসেবে চিহ্নিত থাকে।';
$ec_lang['lpn_status_file_opened']='{file} খোলা হয়েছে।';
$ec_lang['lpn_status_already_open']='সেই ফাইলটি ইতিমধ্যে এখানে {name} হিসেবে খোলা আছে, তাই দ্বিতীয় কপি খোলার বদলে এটিতে পরিবর্তন করা হয়েছে।';
$ec_lang['lpn_status_already_open_dirty']='সেই ফাইলটি ইতিমধ্যে এখানে {name} হিসেবে খোলা আছে, যাতে সংরক্ষণ না করা পরিবর্তন আছে। দ্বিতীয় কপি খোলার বদলে এটিতে পরিবর্তন করা হয়েছে। ডিস্কের সংস্করণ চাইলে ফাইল, সংরক্ষিত সংস্করণে ফিরুন ব্যবহার করুন।';
$ec_lang['lpn_status_saved']='{file} সংরক্ষণ করা হয়েছে।';
$ec_lang['lpn_status_reverted']='{file} ডিস্ক থেকে আবার লোড করা হয়েছে।';
// Nothing is written to a file except when the user asks (Task 211). Autosave to the file is gone on
// purpose: a program that writes your file behind your back takes away your right to walk away from
// a session. So these three carry the whole close/discard/revert conversation.
// {name} is a project name and {file} a file name; word order is the translator\'s to choose.
$ec_lang['lpn_close_save_confirm']='বন্ধ করার আগে {name}-এ আপনার পরিবর্তনগুলো সংরক্ষণ করবেন?';
// A browser project is in no file at all, so closing it really is the end of it. Said plainly rather
// than softened -- this is the one destructive act left on the page.
$ec_lang['lpn_close_browser_confirm']='{name} শুধু এই ব্রাউজারে রাখা আছে। ফাইলে সংরক্ষণ না করে বন্ধ করলে এটি চিরতরে হারিয়ে যায়।';
$ec_lang['lpn_close_discard']='সংরক্ষণ না করে বন্ধ করুন';
$ec_lang['lpn_cancel']='বাতিল';
$ec_lang['lpn_revert_confirm']='আপনার করা পরিবর্তন বাতিল করে ডিস্ক থেকে {file} আবার লোড করবেন?';
// A file project whose page has been reloaded. Browsers do not stay connected to a file across a
// page load, so the link is gone even though we still know the name. Says what to do, not just what
// happened.
$ec_lang['lpn_file_needs_reopen']='এই প্রকল্পটি {file} থেকে এসেছিল, কিন্তু সেই ফাইলের সাথে সংযোগ হারিয়ে গেছে। সংযুক্ত হতে ফাইলটি আবার বেছে নিন।';
// Says what is still safe before it says what failed: the reassurance is the part a worried user
// needs, and it is true -- the browser copy is written on every edit regardless.
$ec_lang['lpn_file_write_failed']='ফাইলে লেখা যায়নি। এটি সরানো বা নাম পরিবর্তন করা হয়ে থাকতে পারে, অথবা অনুমতি প্রত্যাহার করা হতে পারে। আপনার কাজ এখনো এই ব্রাউজারে সংরক্ষিত আছে।';
$ec_lang['lpn_file_changed_elsewhere']='আপনি খোলার পর অন্য একজন ব্যবহারকারী এই ফাইলে সংরক্ষণ করেছেন, তাই এখন সংরক্ষণ করলে সেই কাজ মুছে যাবে। আপনার পরিবর্তন আলাদা ফাইলে সংরক্ষণ করতে ফাইল, নতুন নামে সংরক্ষণ করুন ব্যবহার করুন, অথবা আপনার পরিবর্তন বাতিল করে সংরক্ষিত সংস্করণ লোড করতে ফাইল, সংরক্ষিত সংস্করণে ফিরুন ব্যবহার করুন।';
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
$ec_lang['lpn_lock_somebody']='অন্য কেউ';
// Opening a file somebody else has open is a CHOICE, not a surprise (Task 211). One question at the
// moment of opening, with both real answers on it -- the way every drawing and document program has
// always done it.
$ec_lang['lpn_lock_open_heading']='{name} এই ফাইলটি খোলা রেখেছে।';
$ec_lang['lpn_lock_open_readonly']='শুধু-পঠন খুলুন';
// "Create a copy", not "my own copy" (Tom, 2026-08-04): two projects cannot share one name, and
// "my own copy" quietly promises a personal one of everything -- the proliferation this page keeps
// trying not to encourage. "Create a copy" says what happens and claims nothing.
$ec_lang['lpn_lock_break']='লক ভাঙুন';
// **TASK 667(b): NOBODY IS ASKED FOR A NAME UNTIL A COLLEAGUE ACTUALLY WANTS THE FILE** (Tom,
// 2026-09-17). The page used to ask the FIRST user for initials the first time they saved, for a
// name nobody would ever read unless a colleague happened to collide with them -- and on a site
// with no login and no account, that reads as a registration. So the lock is taken anonymously and
// the four sentences below are what a second user gets instead: the ages, then the answers.
// **He conceded the trade rather than denying it** -- *"Of course saving initials with the lock is
// better. But asking user A for their initials the first time they save a file is a bit startling,
// not to mention easily confused with a login or account registration."* Asking up front is the
// REJECTED ALTERNATIVE, not an improvement waiting to be proposed.
$ec_lang['lpn_lock_open_inuse']='এই ফাইলটি ব্যবহৃত হচ্ছে বলে মনে হচ্ছে।';
$ec_lang['lpn_lock_open_care']='তথ্য হারানো এড়াতে, নিচের বিকল্পগুলো থেকে সাবধানে বেছে নিন।';
// THREE AGES, EACH ITS OWN SENTENCE, AND EACH SAID ONLY WHERE IT IS KNOWN. A dialog that decides
// whether somebody interrupts a colleague must never carry a number it had to invent: an age the
// server has no record of is simply not stated. `lpn_lock_age_inuse` is the server's own clock;
// the other two are the holder's, reported with every heartbeat.
$ec_lang['lpn_lock_age_inuse']='এটি {x} ধরে ব্যবহৃত হচ্ছে।';
$ec_lang['lpn_lock_age_edited']='এটি সর্বশেষ {x} আগে সম্পাদনা করা হয়েছিল।';
$ec_lang['lpn_lock_age_saved']='এটি সর্বশেষ {x} আগে সংরক্ষণ করা হয়েছিল।';
$ec_lang['lpn_lock_age_never_saved']='এখনও এই ফাইলে কিছুই সংরক্ষণ করা হয়নি।';
$ec_lang['lpn_lock_age_unknown']='এটি কতক্ষণ ধরে ব্যবহৃত হচ্ছে, অথবা কখন সর্বশেষ সংরক্ষণ বা সম্পাদনা করা হয়েছিল তার কোনো রেকর্ড নেই।';
// Four answers now, in Tom's own order, so the prose and the button row read the same way.
// **IN THE BUTTON ROW'S OWN ORDER** (2026-09-17): Ask, Open read-only, Break lock. The prose and
// the row have to read the same way down the page, or the sentence a person is reading is about
// a different button from the one their eye has landed on. Cancel is not described, because a
// Cancel that needed a sentence would not be a Cancel.
$ec_lang['lpn_lock_open_choices_ask']='"জিজ্ঞাসা করুন" যার কাছে এই ফাইলটি খোলা আছে তাকে জানায় যে আপনি এটি চান, আর অন্য কিছু পরিবর্তন করে না। "শুধু-পঠন খুলুন" আপনাকে এটি দেখতে এবং আপনার ইচ্ছেমতো যেকোনো কিছু পরিবর্তন করতে দেয়, কিন্তু এখানে সংরক্ষণ করতে পারবেন না। "তাদের লক ভেঙে দিন" আপনাকে ফাইলটির উপর সংরক্ষণ করতে দেয়; তাদের অসংরক্ষিত কাজ হারায় না, কিন্তু তারা আর এখানে এটি সংরক্ষণ করতে পারবে না, এবং কাউকে হয়তো দুটো হাতে করে মেলাতে হবে।';
$ec_lang['lpn_lock_ask']='জিজ্ঞাসা করুন';
// Asked at the one moment the name is useful. Nothing is written to this computer for it; the lock
// broker keeps it in that file's lock record for the holder to read (Tom, 2026-09-29, correcting a
// prompt that said "stored only in this browser").
$ec_lang['lpn_lock_ask_prompt']='আমরা কাকে অনুরোধকারী বলব? উদাহরণস্বরূপ, আপনার নামের আদ্যক্ষর লিখুন। এগুলো আমাদের সার্ভারে এই ফাইলের লকের সাথে রাখা হয়, যার কাছে ফাইলটি খোলা আছে তার জন্য, এবং 30 দিনের মধ্যে মুছে ফেলা হয়।';
$ec_lang['lpn_lock_ask_sent']='যার কাছে এই ফাইলটি খোলা আছে তাকে এটি বন্ধ করতে আমরা অনুরোধ করেছি। তাদের পৃষ্ঠা এখনও খোলা থাকলে তারা এক মিনিটের মধ্যে এটি দেখবে। আর কিছু পরিবর্তিত হয়নি, এবং তারা এটি বন্ধ না করা পর্যন্ত ফাইলটি এখনও তাদেরই।';
$ec_lang['lpn_lock_ask_failed']='আপনার বার্তাটি পৌঁছানো যায়নি। হয় এখন কারও কাছে এই ফাইলটি খোলা নেই, অথবা সার্ভারে পৌঁছানো যায়নি।';
// **A CANCEL THAT LEAVES NO RESIDUE IS THE DEFECT** (ROADMAP Task 704, Ida's diagnosis). Backing
// out of the locked-file dialog used to say nothing at all, so a reader who pressed Cancel by
// reflex had no way to learn what had just been offered. It says what did not happen, and why.
$ec_lang['lpn_lock_open_cancelled']='সেই ফাইলটি খোলা হয়নি, এবং এখানে কিছুই পরিবর্তিত হয়নি। অন্য কেউ এখনও এটি খুলে রেখেছে।';
// Task 747: a file copied outside this page keeps its original's document ID, and so its lock. Asked
// whenever this browser cannot guarantee it already knows the file (Tom, 2026-09-30). {date} is when
// the ID was minted, in the visitor's own regional date-time format.
$ec_lang['lpn_copy_title']='ফাইলটিকে নতুন কপি হিসেবে চিহ্নিত করবেন?';
$ec_lang['lpn_copy_body']='এই ফাইলটি বলছে এটি {date} তারিখে তৈরি হয়েছে, এবং এই ব্রাউজার এটিকে চিনতে পারছে না। এটি কি মূল ফাইল (একই লক রাখুন) নাকি একটি কপি (নতুন লক তৈরি করুন)?';
$ec_lang['lpn_copy_body_nodate']='এই ব্রাউজার এই ফাইলটিকে চিনতে পারছে না। এটি কি মূল ফাইল (একই লক রাখুন) নাকি একটি কপি (নতুন লক তৈরি করুন)?';
$ec_lang['lpn_copy_original']='মূল; একই লক রাখুন';
$ec_lang['lpn_copy_copy']='একটি কপি; নতুন লক তৈরি করুন';
// What "Original" does when the file's id is already open in a tab here with a different file:
// switch to the tab, without changing the tab's file.
$ec_lang['lpn_copy_kept_link']='{name} মূল ফাইল হিসেবে খোলা হয়েছে, নতুন জায়গায় সরানো। এখন সংরক্ষণ করলে এই ফাইলেই লেখা হবে।';
// Tom, 2026-10-05: the copy is saved the moment it is chosen, so nobody has to remember to.
$ec_lang['lpn_copy_opened']='{file} একটি অনুলিপি হিসেবে খোলা ও সংরক্ষিত হয়েছে, একটি নতুন লকসহ।';
// Said only when that save did not happen (permission refused, file gone); the tab stays unsaved.
$ec_lang['lpn_copy_opened_unsaved']='{file} একটি অনুলিপি হিসেবে খোলা হয়েছে, একটি নতুন লকসহ যা পরের ফাইল সংরক্ষণের সাথে সংরক্ষিত হবে।';
// The other end of the back channel, shown to the holder.
$ec_lang['lpn_lock_requested']='{name} এই ফাইলটি সম্পাদনা করতে চায়। আপনি প্রস্তুত হলে, আপনার কাজ সংরক্ষণ করুন এবং এটি হস্তান্তর করতে ফাইল, বন্ধ করুন ব্যবহার করুন।';
$ec_lang['lpn_ago_seconds']='{n} সেকেন্ড';
$ec_lang['lpn_ago_minutes']='{n} মিনিট';
$ec_lang['lpn_ago_hours']='{n} ঘণ্টা';
$ec_lang['lpn_ago_days']='{n} দিন';
$ec_lang['lpn_ago_unknown']='অজানা সময়';
// ---- The message log (ROADMAP Task 704) ----
// A notice is on screen for eight seconds and is then gone; these name the place it went. Kept in
// memory only, for as long as the page is open.
$ec_lang['lpn_msglog_name']='বার্তা';
$ec_lang['lpn_msglog_heading']='সাম্প্রতিক বার্তা';
$ec_lang['lpn_msglog_empty']='এখনও কোনো বার্তা নেই।';
// The wrapper around lpn_ago_seconds and its siblings, so a language can put the word for "ago"
// wherever its own grammar wants it.
$ec_lang['lpn_msglog_ago']='{x} আগে';
$ec_lang['lpn_msglog_note']='সবচেয়ে নতুনটি প্রথমে। এই পৃষ্ঠা খোলা থাকা অবস্থায় সর্বশেষ {n}টি বার্তা রাখে এবং সেগুলো আপনার কম্পিউটারে সংরক্ষণ করে না।';
// Read-only means read-only: it never turns itself back into an editable file while you are looking
// at it, and it never offers to save over the other person\'s file. It cannot -- their file has moved
// on since you opened it, so writing yours over it would destroy their work. What you CAN do is
// everything else, including changing the network and keeping it as a file of your own.
$ec_lang['lpn_lock_readonly_banner']='শুধু পড়ার জন্য: {name} এই ফাইলটি খুলে রেখেছেন। এখানে যেকোনো কিছু বদলানো যায়, কিন্তু সংরক্ষণ করা যায় না। অন্য ফাইলে সংরক্ষণ করতে ফাইল, নতুন নামে সংরক্ষণ করুন ব্যবহার করুন।';
// Opening a file we could not lock is the moment of danger (Tom, 2026-08-03): from then on nothing
// stops a colleague editing the same file. Editing still works -- an unreachable server must never
// take the calculator away -- so this warns rather than blocks, and promises the follow-up that
// lpn_lock_restored keeps.
$ec_lang['lpn_lock_unavailable']='সতর্কতা: এই প্রকল্পের লক পরীক্ষা বা তৈরি করতে সার্ভারে পৌঁছানো যায়নি, তাই অন্য একজন ব্যবহারকারী একই সময়ে একই ফাইল সম্পাদনা করতে পারেন। লকিং আবার শুরু হলে একটি বার্তা দেখা যাবে।';
$ec_lang['lpn_lock_storage_error']='সতর্কতা: এই সাইট লক রেকর্ড সংরক্ষণ করতে পারে না, তাই অন্য একজন ব্যবহারকারী একই সময়ে একই ফাইল সম্পাদনা করতে পারেন। এটি সার্ভার কনফিগারেশনের ত্রুটি, যা এই পেজ থেকে সংশোধন করা যায় না: ওয়েব সার্ভার লক ফোল্ডারে লিখতে পারে না।';
$ec_lang['lpn_lock_full_error']='সতর্কতা: লক রেকর্ডের জন্য এই সাইটে আর সংরক্ষণ স্থান নেই, তাই অন্য একজন ব্যবহারকারী একই সময়ে একই ফাইল সম্পাদনা করতে পারেন। এটি সার্ভার কনফিগারেশনের ত্রুটি, যা এই পেজ থেকে সংশোধন করা যায় না।';
$ec_lang['lpn_lock_not_asked']='এই প্রকল্পের জন্য লকিং সক্রিয় নেই, তাই অন্য একজন ব্যবহারকারী একই সময়ে একই ফাইল সম্পাদনা করতে পারেন। এই প্রকল্পের এখনও কোনো শনাক্তকারী নেই; ফাইলে সংরক্ষণ করলে একটি বরাদ্দ হয়।';
$ec_lang['lpn_lock_restored']='লকিং পুনরুদ্ধার হয়েছে, এবং এই ফাইল এখন সংরক্ষণ করা যায়।';
$ec_lang['lpn_lock_dismiss']='এই বার্তাটি লুকান';
// Shown once per browser, before the first file picker opens. Three short paragraphs on purpose:
// this is the one place the whole file-and-lock idea is explained, and it has to survive translation
// into 26 languages, so it says one thing per sentence and avoids every word of jargon it can.
$ec_lang['lpn_file_training_1']='প্রকল্পটি এই কম্পিউটারের একটি ফাইলে সংরক্ষিত হবে। এটি শুধু আপনি সংরক্ষণ করলেই সংরক্ষিত হয়, অন্য কোনো সময় নয়।';
$ec_lang['lpn_file_training_2']='যাতে দুজন কখনো একই সময়ে একটি ফাইল সম্পাদনা না করেন, এই সাইট হিসাব রাখে কে ফাইলটি খুলে রেখেছে। কেউ ইতিমধ্যে খুলে রাখলেও এটি দেখার জন্য খোলা যায়, অথবা রাখার জন্য অনুলিপি করা যায়।';
// Said BEFORE it happens, because it is alarming and unexplained when it happens (Tom, 2026-08-04:
// "hawsedc.com will be able to edit ... is a canned browser warning whose confusing meaning we
// cannot fix"). He is right that we cannot fix it -- it is the browser asking, in the browser\'s
// own words, and there is no way to reword it, suppress it, or pre-approve it. What we CAN do is
// warn that it is coming and say it is normal, which is what this line is for.
$ec_lang['lpn_file_training_permission']='প্রথমবার সংরক্ষণ করলে ব্রাউজার জিজ্ঞাসা করে এই সাইট ফাইলটি সম্পাদনা করতে পারবে কিনা। অনুরোধটি আসে ব্রাউজার থেকে, এই সাইট থেকে নয়, এবং সংরক্ষণ করুন ফাইলে লিখতে হলে অনুমতি প্রয়োজন। সাধারণত প্রতি ফাইলে একবারই অনুরোধ করা হয়।';
// Corrected 2026-08-04: the old wording said anyone you SEND THE FILE TO can see this name, which is
// false -- the name is never written into the project file. It is held in this browser and on this
// site, and it is shown to whoever opens the SAME file. That is still public enough to be worth
// saying, so the warning stays and only the claim changes.
// Recovery when the linked file has moved, been renamed, or been deleted. The button does the
// finding; the message never tells someone to go hunting through a menu.
$ec_lang['lpn_file_relink']='ফাইলটি আবার বেছে নিন';
$ec_lang['lpn_file_reconnect']='এই ফাইলের সাথে পুনরায় সংযুক্ত করুন';
$ec_lang['lpn_file_reconnect_alert']='এই প্রকল্পটি {file} থেকে এসেছিল। এতে লেখার আগে আপনার ব্রাউজারের আবার আপনার অনুমতি প্রয়োজন। নিচে পুনরায় সংযুক্ত করুন।';
// Read-only means read-only, so Save as from a read-only project refuses the file it came from --
// the one file it must never write. handle.isSameEntry() is what makes this checkable at all.
$ec_lang['lpn_saveas_same_file']='এটি সেই একই ফাইল যা অন্য কেউ খুলে রেখেছে, তাই এর উপর সংরক্ষণ করা যাবে না। ভিন্ন ফাইল বা ভিন্ন নাম বেছে নিন।';
$ec_lang['lpn_saveas_overwrites_project']='সেই ফাইলে ইতিমধ্যে একটি ভিন্ন প্রকল্প আছে, {name}। এখানে সংরক্ষণ করলে এটি সম্পূর্ণ প্রতিস্থাপিত হবে। চালিয়ে যাবেন?';
$ec_lang['lpn_saveas_overwrites_newer']='আপনি শেষবার দেখার পর সেই ফাইলটি পরিবর্তিত হয়েছে, তাই প্রায় নিশ্চিতভাবেই অন্য কেউ এতে সংরক্ষণ করেছে। এখানে সংরক্ষণ করলে তাদের সংস্করণ আপনারটি দিয়ে প্রতিস্থাপিত হবে। চালিয়ে যাবেন?';
// The "Save to file every N seconds" setting and its 60-180 second range are GONE (Task 211). One
// number was doing three jobs -- the write interval, the lock heartbeat, and the how-long-until-a
// -colleague-may-take-over threshold -- so the range was protecting a coupling rather than the user.
// Nothing is written to a file on a timer any more, so there is no interval to set.
$ec_lang['lpn_prompt_project_name']='এই প্রকল্পের নাম';
// Closing the CURRENT project opens the most recently updated survivor, so a network the user did
// not ask for appears. Tom, 2026-07-31: do NOT warn beforehand -- say afterwards where you landed.
// (Task 211 renamed the act from Delete to Close: closing IS the removal, and there is no longer a
// separate Delete for it to be confused with.)
// {closed} and {opened} are project names; word order is the translator's to choose.
$ec_lang['lpn_status_closed_opened']='{closed} বন্ধ করা হয়েছে। এখন {opened} দেখানো হচ্ছে।';
$ec_lang['lpn_status_closed_empty']='{closed} বন্ধ করা হয়েছে। একটি নতুন খালি প্রকল্প শুরু করা হয়েছে।';
$ec_lang['lpn_storage_full']='সংরক্ষিত হয়নি। ব্রাউজার সংরক্ষণাগার পূর্ণ বা অনুপলব্ধ, তাই এই ট্যাব বন্ধ করলে আপনার সাম্প্রতিক পরিবর্তনগুলো হারিয়ে যাবে।';
$ec_lang['lpn_storage_unreadable']='সংরক্ষণ করা হয়নি। এই প্রকল্পটি ব্রাউজার সংরক্ষণাগার থেকে পড়া যায়নি। এর সংরক্ষিত কপি ঠিক যেমন আছে তেমনই রাখা হয়েছে এবং তার উপর কিছু লেখা হবে না, তাই এই ট্যাবে কিছুই সংরক্ষণ করা হচ্ছে না। কাজ চালিয়ে যেতে একটি ফাইল খুলুন অথবা একটি নতুন প্রকল্প তৈরি করুন।';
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
$ec_lang['lpn_about_credits']='কৃতজ্ঞতা';
$ec_lang['lpn_about_source']='সোর্স কোড';
$ec_lang['lpn_help_welcome']='স্বাগত পাতা';
$ec_lang['lpn_about_license']='GNU General Public License v3.0 বা পরবর্তী সংস্করণের অধীনে লাইসেন্সপ্রাপ্ত।';
$ec_lang['lpn_about_dedication']='তুমি চিরকাল ভালোবাসার ও আদরের, তোমার ভয় পাওয়ার কিছু নেই, আর তুমি সবকিছু নষ্ট করে ফেলছ না।';
$ec_lang['lpn_notes_1_term']='এটি কীভাবে সমাধান করা হয়';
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
$ec_lang['lpn_notes_1_def']='ডিফল্টভাবে নেটওয়ার্ক EPANET সমাধানকারী দিয়ে সমাধান করা হয়। মোট চলার সময় নির্ধারণ করা থাকলে প্রতিটি প্রতিবেদন টাইম স্টেপ পরপর গণনা করা হয়: ট্যাংক ভরে ও খালি হয়, চাহিদা তাদের প্যাটার্ন অনুসরণ করে, এবং টুলবার রানটি প্লে-ব্যাক করে। <strong>সম্ভব হলে বিল্ট-ইন সমাধানকারী ব্যবহার করুন</strong>-এ টিক দেওয়া থাকলে, একটি একক মুহূর্তের সমাধান এর বদলে বিল্ট-ইন সমাধানকারী দিয়ে সমাধান করা যেতে পারে, কিন্তু একটি বর্ধিত সময়কাল সিমুলেশন সবসময় EPANET সমাধানকারী দিয়ে সমাধান করা হয়।';
$ec_lang['lpn_notes_2_term']='এটি যা করে না';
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
$ec_lang['lpn_notes_2_def']='সার্জ ও ওয়াটার হ্যামার মডেল করা হয় না: সব ফলাফল স্থির বা ধীরে পরিবর্তনশীল প্রবাহের জন্য, দ্রুত ভালভ বন্ধ হওয়ায় সৃষ্ট ক্ষণস্থায়ী চাপ তরঙ্গের জন্য নয়। <strong>পানির বয়স</strong>, উৎস ট্রেস, একটি বিক্রিয়াশীল রাসায়নিক এবং সংযুক্ত EPANET-MSX ফাইল থেকে বহু-প্রজাতি পানির গুণমান মডেল করা হয়।';
$ec_lang['lpn_notes_3_term']='প্রকল্প সংরক্ষণ';
$ec_lang['lpn_notes_3_def']='প্রতিটি প্রকল্প একটি ট্যাব, এবং কাজ এগোনোর সাথে সাথে প্রতিটি ট্যাব এই ব্রাউজারে সংরক্ষিত হয়। ব্রাউজারের ডেটা মুছে ফেললে এগুলো সব মুছে যায়, তাই কাজটি একটি ফাইলে রাখা উচিত: <strong>ফাইল</strong>, <strong>নতুন নামে সংরক্ষণ করুন</strong>। একটি ট্যাবে তারকাচিহ্ন মানে এতে এমন পরিবর্তন আছে যা কোনো ফাইলে নেই, এবং সেই ট্যাব বন্ধ করার আগে প্রশ্ন করা হয়। <strong>সংরক্ষণ করুন</strong> বা <strong>নতুন নামে সংরক্ষণ করুন</strong> বেছে না নিলে কখনোই কোনো ফাইলে কিছু লেখা হয় না। কিছু ব্রাউজারে একটি প্রকল্প যে ফাইলে সংরক্ষিত হয় তার সাথে সংযুক্ত হয়, এবং <strong>ফাইল</strong>, <strong>সংরক্ষণ করুন</strong> তখন থেকে সেই একই ফাইলে ফিরিয়ে লেখে; অন্যগুলোতে কোনো সংযোগ সম্ভব নয়, তাই <strong>সংরক্ষণ করুন</strong> নিষ্ক্রিয় থাকে এবং শুধু <strong>নতুন নামে সংরক্ষণ করুন</strong> পাওয়া যায়। এই সাইট ট্র্যাক রাখে কে একটি প্রকল্প ফাইল খুলে রেখেছে, যাতে দুজন একে অপরের কাজের ওপর না লেখেন। একজন সহকর্মী ইতিমধ্যে খুলে রেখেছেন এমন একটি ফাইল খুললে <strong>জিজ্ঞাসা করুন</strong>, <strong>শুধু-পঠন খুলুন</strong> এবং <strong>লক ভাঙুন</strong> দেওয়া হয়। সার্ভারে পৌঁছানো না গেলে, একটি সতর্কতা জানায় যে অন্য একজন ব্যবহারকারী একই সময়ে একই ফাইল সম্পাদনা করতে পারেন।';
// Pump curve documentation (Tom, 2026-07-30: "How should we document the curve equations?").
// It lives in the Notes list, not in the pump popup: the popup is a small floating panel that has
// to stay readable on a phone, while the Notes section is already this page's documentation home,
// prints with the page, and is translated with everything else. **The popup no longer carries even
// a pointer to here** (Tom, 2026-09-06): it holds a curve REFERENCE and nothing else, and the
// Library's Curves section is where a curve is read and edited.
// H and Q are symbols -- keep them as they are in every language.
$ec_lang['lpn_notes_5_term']='পাম্প কার্ভ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_notes_5_def']='একটি পাম্প কার্ভ <strong>পানি</strong>, <strong>লাইব্রেরি</strong>-তে একটি <strong>পাম্প হেড</strong> কার্ভ হিসেবে লেখা হয়, এবং পাম্প <strong>বৈশিষ্ট্যসমূহ</strong>-এ সেই কার্ভ জানায়। দুটি সমাধানকারীই এটি EPANET যেভাবে পড়ে সেভাবে পড়ে। একটি বিন্দু EPANET-এর নিয়ম ব্যবহার করে: শূন্য প্রবাহে হেড লেখা হেডের 1.33334 গুণ, এবং সর্বোচ্চ প্রবাহ লেখা প্রবাহের 2 গুণ। একটি বিন্দুর কার্ভ এবং শূন্য প্রবাহ থেকে শুরু হওয়া তিনটি বিন্দুর কার্ভ H = H₀ − aQ^b হিসেবে ফিট করা হয়, যেখানে H হলো পাম্প যে হেড যোগ করে এবং Q হলো এর মধ্য দিয়ে প্রবাহ, এবং <strong>সমীকরণ</strong> লাইন ফিটটি দেখায়। অন্য যেকোনো কার্ভ (দুটি বিন্দু, শূন্য প্রবাহ থেকে শুরু না হওয়া তিনটি বিন্দু, অথবা চার বা ততোধিক বিন্দু) তার বিন্দুগুলোর মধ্যে সরলরেখা হিসেবে ব্যবহৃত হয়, এবং প্রথম ও শেষ রেখা কার্ভের প্রান্তের বাইরে বাড়ানো হয়। কার্ভ বা ক্ষমতা কোনোটিই উল্লেখ না করা পাম্প কোনো হেড যোগ করে না। হেড শূন্যে পৌঁছালে কার্ভ ছাঁটা হয় না, তাই কার্ভ যা সরবরাহ করতে পারে তার চেয়ে বেশি প্রবাহ ঋণাত্মক হেড তৈরি করে। প্রতিকার হলো বড় পাম্প বা ছোট চাহিদা, ভিন্ন কার্ভ নয়।';
// WAS "Planned additions", NAMING THREE THINGS THAT NOW SHIP (scenarios, result tables, .inp
// export). A planned-additions list is stale the moment it is right, and it tells a returning
// user the tool is less capable than it is, so this slot now points at what is here instead.
// The invitation it used to carry lives in Help > Fix something.
$ec_lang['lpn_notes_6_term']='টেবিল কলাম সহায়তা';
// The Paste as new rows row (R-312) went with the command (Tom, 2026-12-21: one Paste, the ID decides).
// **GESTURE FIRST, THEN ACTION, SINCE 2026-10-06** (Ida, User guide): the cells were
// swapped in all 27 files, by script and unchanged, so this table reads in the same order as the
// key-then-action tables beside it (lpn_notes_7_def, lpn_hotkeys_map_def).
$ec_lang['lpn_notes_6_def']='<table class="lpn-notes-table"><tbody><tr><td>শিরোনামে ক্লিক করুন</td><td>কলাম নির্বাচন করুন</td></tr><tr><td>Ctrl+ক্লিক অথবা Shift+ক্লিক অন্য শিরোনামে</td><td>কলাম নির্বাচন যোগ বা প্রসারিত করুন</td></tr><tr><td>টেনে আনুন অথবা রাইট-ক্লিক বা ⋮ মেনুতে <strong>কলাম পরিচালনা করুন…</strong> ব্যবহার করুন</td><td>নির্বাচিত কলাম(গুলো) সরান (পুনর্বিন্যাস করুন)</td></tr><tr><td>একটি শিরোনামের ওপরের কোণে হোভার করুন, অথবা একটি শিরোনামে নির্বাচন করুন বা Tab করুন</td><td>মেনু ⋮ ও সাজানোর তীরচিহ্ন।</td></tr><tr><td>শিরোনামে রাইট-ক্লিক করুন বা শিরোনামের ওপরের ডান কোণে ⋮ মেনু</td><td>লুকান, <strong>সব দেখান</strong>, অথবা দৃশ্যমানতা ও ক্রম পরিচালনা করুন</td></tr><tr><td>শিরোনামের ওপরের ডান কোণে তীরচিহ্ন আইকন</td><td>কলাম অনুসারে সাজান</td></tr></tbody></table>';
$ec_lang['lpn_notes_7_term']='টেবিল কিবোর্ড শর্টকাট';
// Ctrl+Shift+V (Tom, 2026-12-21): Paste as new rows went with one Paste, the ID decides; Ctrl+Shift+V is plain text, the browser's own meaning.
$ec_lang['lpn_notes_7_def']='<table class="lpn-notes-table"><tbody><tr><td>তীর কী</td><td>নেভিগেট করুন।</td></tr><tr><td>Tab, Enter</td><td>এন্ট্রি শেষ করুন এবং একটি কক্ষ পাশে (Tab) বা নিচে (Enter) যান।</td></tr><tr><td>Shift+Tab, Shift+Enter</td><td>একটি কক্ষ পেছনে (Shift+Tab) বা ওপরে (Shift+Enter) যান।</td></tr><tr><td>Shift+তীর কী</td><td>নির্বাচন প্রসারিত করুন।</td></tr><tr><td>Ctrl+C</td><td>নির্বাচন কপি করুন।</td></tr><tr><td>Ctrl+D</td><td>নির্বাচনকে এর ওপরের সারি থেকে নিচে পূরণ করুন।</td></tr><tr><td>Ctrl+Enter</td><td>নির্বাচনকে সক্রিয় কক্ষের মান দিয়ে পূরণ করুন।</td></tr><tr><td>Ctrl+A</td><td>পুরো টেবিল নির্বাচন করুন।</td></tr><tr><td>Ctrl+Shift+V</td><td>কক্ষ থেকে শুরু করে, অবস্থান অনুযায়ী, সাধারণ টেক্সট হিসেবে পেস্ট করুন। শুধু এই পেস্টই একটি ID বদলাতে পারে।</td></tr><tr><td>Ctrl+Shift+PageDown, Ctrl+Shift+PageUp</td><td>পরবর্তী বা পূর্ববর্তী ট্যাবে যান, তা টেবিল হোক বা গ্রাফ।</td></tr><tr><td><strong>Delete</strong></td><td>সক্রিয় কক্ষ খালি করুন। নির্বাচিত পরিসর খালি করতে রাইট-ক্লিক করে <strong>মুছুন</strong> বেছে নিন।</td></tr><tr><td>F2</td><td>সম্পাদনার জন্য একটি কক্ষ খুলুন।</td></tr><tr><td>Esc</td><td>সম্পাদনা <strong>বাতিল</strong> করুন।</td></tr></tbody></table>';
// COLOR BAND LIMITS ARE FROZEN, NOT LIVE (Task 448). Tom, 2026-08-19: *"colors are subconsciously
// expected to be stable through an animation... recomputing at each time step gives a wrong
// impression of the system. In this we are ratifying EPANET."* The mechanism is
// settings.colorFrozenBreaks in js/looped-network.js.
$ec_lang['lpn_notes_color_term']='রঙের ব্যান্ড সীমা একই থাকে';
$ec_lang['lpn_notes_color_def']='একটি ডেটা শ্রেণিবিন্যাস পদ্ধতি বেছে নেওয়ার সময় <strong>রঙের ব্যান্ড সীমা</strong> নির্ধারিত হয়। প্রতিটি টাইম স্টেপে সেগুলো আবার নির্ধারিত হয় না, কারণ তাতে প্রতিটি ধাপে রঙের অর্থ নতুন হয়ে যেত, যা একটি সিস্টেম কল্পনা করতে সহায়ক নয়। একটি দৃশ্যকল্প ভিত্তির সীমা দেখায়। EPANET একইভাবে কাজ করে। নতুন সীমা পেতে আবার একটি পদ্ধতি বেছে নিন অথবা সীমা লিখুন।';
$ec_lang['lpn_notes_engine_term']='এই পৃষ্ঠা কোন EPANET চালায়';
$ec_lang['lpn_notes_engine_def']='এই পেজের EPANET সমাধানকারী হলো OWA-EPANET 2.3.5, যা 20 ফেব্রুয়ারি 2025 তারিখে প্রকাশিত। EPANET তৈরি করে Open Water Analytics, একটি কমিউনিটি যা মার্কিন যুক্তরাষ্ট্রের পরিবেশ সুরক্ষা সংস্থার সাথে কাজ করে, যে সংস্থা ডিসেম্বর 2019-এ 2.2.0 সংস্করণ প্রকাশ করেছিল। রান প্রতিবেদন একে 2.3.05 বলে, কারণ ইঞ্জিন শেষ সংখ্যাটি দুই অঙ্কে লেখে। এটি Luke Butler-এর epanet-js 0.9.0-এর মাধ্যমে MIT লাইসেন্সের অধীনে এই পেজে পৌঁছায়, এবং ব্রাউজারেই চলে: সমাধানের জন্য নেটওয়ার্ক কখনো কোনো সার্ভারে পাঠানো হয় না।';
// The Notes example (Task 785). Held by dev/lpn-spike/user-guide-notes-harness.js.
$ec_lang['lpn_guide_nt_example_term']='Net1-এ উদাহরণ: কার্ভ পেরিয়ে যাওয়া একটি পাম্প';
$ec_lang['lpn_guide_nt_example_def']='Net1 উদাহরণটি খুলুন এবং <strong>পানি</strong>, <strong>লাইব্রেরি</strong> বেছে নিন। কার্ভ 1, Pump Curve for Pump 9, এর একটি বিন্দু আছে, 250 ft-এ 1500 gpm। শূন্য প্রবাহে হেড 333.3 ft এবং সর্বোচ্চ প্রবাহ 3000 gpm। 3500 gpm-এ, যা কার্ভের শেষ ছাড়িয়ে, কার্ভ −120.4 ft হেড দেয়। EPANET সমাধানকারী সেই একই হেড, পাম্প জুড়ে 120.4 ft ক্ষতি, প্রতিবেদন করে এবং সতর্ক করে যে পাম্পগুলো যথেষ্ট প্রবাহ বা হেড দিতে পারছে না।';
// The user manual's own entry (Task 785). Held by dev/lpn-spike/user-guide-own-harness.js.
$ec_lang['lpn_guide_own_example_def']='<p>Net1 উদাহরণটি খুলুন, Ctrl+K চাপুন, এবং critical টাইপ করুন। মেনু <strong>পানি</strong>, <strong>বিশ্লেষণ</strong>-এর অধীনে <strong>গুরুত্ব বিশ্লেষণ…</strong> সারিটি দেখায়। বাক্স সেগুলোর এন্ট্রি দেখায় যেগুলো এটি উল্লেখ করে, তাদের মধ্যে <strong>খুঁজুন ও প্রতিস্থাপন করুন</strong>, <strong>অগ্নিনির্বাপণ প্রবাহ বিশ্লেষণ</strong> এবং <strong>গুরুত্ব বিশ্লেষণ</strong>, এবং এই এন্ট্রি। সারিটি বেছে নিলে <strong>বিশ্লেষণ</strong> মেনুতে <strong>গুরুত্ব বিশ্লেষণ…</strong> কোথায় আছে তা দেখায়, এবং সেটি চালায় না।</p>';
$ec_lang['lpn_id_invalid']='কোনো ফাঁকা স্থান বা উদ্ধৃতি চিহ্ন ছাড়া একটি ID লিখুন।';
$ec_lang['lpn_id_taken']='সেই ID ইতিমধ্যে ব্যবহৃত হচ্ছে।';
$ec_lang['lpn_diag_no_fixed_head']='একটি জলাধার বা একটি ট্যাংক যোগ করুন। সমাধান করার আগে নেটওয়ার্কে অন্তত একটি জানা পানির স্তর থাকা প্রয়োজন।';
$ec_lang['lpn_diag_dangling_link']='একটি পাইপ বা পাম্প এমন একটি নোডের সাথে সংযুক্ত যা আর নেই:';
$ec_lang['lpn_diag_unreachable']='এই নোডগুলো থেকে কোনো জলাধার বা ট্যাংকে যাওয়ার পথ নেই:';
// Tom, 2026-10-09: a node nothing connects to a source is left out of the run, not refused. The
// ids stand in the status bar until the network changes. Said in EPANET's own terms (junction,
// reservoir, tank) and never as an error, because the run happened.
$ec_lang['lpn_omitted_note']='এই রান থেকে বাদ দেওয়া হয়েছে, কারণ এগুলো থেকে কোনো জলাধার বা ট্যাংকে যাওয়ার পথ নেই: {ids}';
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
$ec_lang['lpn_engine_fetching']='EPANET সমাধানকারী ডাউনলোড করা হচ্ছে। এটি একবার ডাউনলোড হয় এবং তারপর এই ডিভাইসে সংরক্ষিত থাকে, তাই পরে এটি অফলাইনেও কাজ করে।';
$ec_lang['lpn_engine_ready']='EPANET সমাধানকারী এখন এই ডিভাইসে সংরক্ষিত এবং অফলাইনে কাজ করে।';
$ec_lang['lpn_engine_unavailable']='EPANET সমাধানকারী ডাউনলোড করা যায়নি, যা এই নেটওয়ার্ক সমাধান করতে প্রয়োজন। ইন্টারনেটে একবার সংযুক্ত হলে সমাধানকারী এই ডিভাইসে সংরক্ষিত থাকে।';
// The cause-specific sibling: {reason} is lpn_time_engine_fetch_failed (only a download can reach this notice).
// Offline keeps the sentence above. {wrong} in lpn_time_engine_run_failed is filled with lpn_wrong_btn.
$ec_lang['lpn_engine_unavailable_why']='EPANET সমাধানকারী ছাড়া এই নেটওয়ার্ক সমাধান করা যায় না। {reason}';
$ec_lang['lpn_engine_needed_loading']='আপনি তৈরি করার সময় EPANET সমাধানকারী লোড হচ্ছে। সম্পূর্ণ লোড হলে ফলাফল পাওয়া যাবে।';
// **THE WAIT, SAID OUT LOUD, WITH A NUMBER ON IT** (ROADMAP Task 608). The first sentence is Tom's
// own, 2026-09-08, and "Continue working" is the half that matters: it says the page is not frozen.
// The other two are the progress readout, which is a whole sentence of its own so a language can
// put the number where it belongs. There is no invented percentage: where the transfer does not
// state a total, the kilobytes are reported instead and the reader is told why.
// The bar under that sentence is named for a screen reader, which cannot see it fill.
$ec_lang['lpn_engine_bar_label']='সমাধানকারী লোডিং অগ্রগতি';
$ec_lang['lpn_engine_wait']='সমাধানকারী লোড হচ্ছে। ফলাফল সাময়িকভাবে বিলম্বিত। কাজ চালিয়ে যান।';
$ec_lang['lpn_engine_wait_pct']='সমাধানকারী {percent}% লোড হয়েছে।';
$ec_lang['lpn_engine_wait_bytes']='সমাধানকারী এখন পর্যন্ত {kb} KB লোড হয়েছে। মোট পরিমাণ পাওয়া যাচ্ছে না, তাই সম্পূর্ণতার শতাংশ অজানা।';
$ec_lang['lpn_engine_needed_failed']='EPANET সমাধানকারী এখনও লোড হয়নি, লোড করা যাচ্ছে না, এবং এই নেটওয়ার্ক শুধুমাত্র এটি দিয়েই সমাধান করা যায়। আপনি ইন্টারনেটে সংযুক্ত থাকলে এটি লোড হবে।';
$ec_lang['lpn_engine_needed_failed_why']='এই নেটওয়ার্ক শুধু EPANET সমাধানকারী দিয়েই সমাধান করা যায়। {reason}';
$ec_lang['lpn_diag_valve_on_fixed_head']='এই ভালভগুলো সরাসরি একটি জলাধার বা ট্যাংকের সাথে যুক্ত, যা ওই নোডে হাইড্রোলিক গ্রেড নির্ধারণ করে দেয়, তাই ভালভের নিয়ন্ত্রণ করার মতো কিছু নেই। ভালভ এবং জলাধার বা ট্যাংকের মাঝে একটি ছোট পাইপ বসান:';
$ec_lang['lpn_diag_not_converged']='কোনো সমাধান পাওয়া যায়নি। বাস্তবে অসম্ভব মান আছে কিনা পরীক্ষা করুন, যেমন শূন্য ব্যাস।';
// **THE NUMBERS ARE DRAWN AND MARKED, NOT THROWN AWAY** (ROADMAP Task 565). A solve that did not
// converge still produced the last iterate, and that is every number this page has -- refusing to
// draw it leaves nothing on screen and tells the user less, not more. So it is drawn and the status
// bar leads with this. `lpn_diag_not_converged` above is still the message for a solve that gave us
// nothing at all; these are for one that gave us something we do not vouch for.
// "Converge" is the profession's word and EPANET's own, and is deliberately not simplified.
$ec_lang['lpn_diag_not_converged_drawn']='সমাধানটি কনভার্জ করেনি। এই সংখ্যাগুলো শেষ পুনরাবৃত্তির (ইটারেশন), কোনো উত্তর নয়। এগুলো ব্যবহার করবেন না।';
$ec_lang['lpn_diag_not_converged_trials']='এটি {iterations} পুনরাবৃত্তির পর থেমে গেছে।';
// Both numbers are EPANET's own, read back from the engine after the run. The accuracy is the one
// the engine actually used, which is not always the one the project asked for.
$ec_lang['lpn_diag_not_converged_error']='এটি {iterations} পুনরাবৃত্তির পর {error} আপেক্ষিক ত্রুটিতে থেমে গেছে, যা {accuracy}-এর নির্ভুলতা সেটিং-এ পৌঁছায়নি।';
$ec_lang['lpn_field_roughness']='রাফনেস';
// Which coefficient this is was invisible: assembleModel() hardcodes Hazen-Williams, so a user
// typing a Manning n of 0.013 into it got nonsense with no warning. Revisit when a friction-method
// selector lands (see numberFieldPlain()'s own note).
$ec_lang['lpn_field_roughness_tip']='হেজেন-উইলিয়ামস C। একটি বড় সংখ্যা মানে একটি মসৃণ পাইপ: নতুন প্লাস্টিকের জন্য প্রায় ১৫০, নতুন স্টিল বা লোহার জন্য ১৩০, এবং পুরনো পাইপের জন্য ১০০।';
$ec_lang['lpn_field_length']='দৈর্ঘ্য';
// Task 643 (Tom, 2026-10-14): an Auto length is the slope distance. No claim about accuracy (Task 641).
$ec_lang['lpn_field_length_slope_tip']='পাইপের দৈর্ঘ্য। স্বয়ংক্রিয় চেক করা থাকলে দৈর্ঘ্য ঢাল বরাবর মাপা হয়: অঙ্কিত দৈর্ঘ্য এবং দুই প্রান্ত নোডের উচ্চতার পার্থক্য একত্রে বিবেচনা করে।';
$ec_lang['lpn_field_from']='থেকে';
$ec_lang['lpn_field_to']='পর্যন্ত';
// Tom, 2026-10-09: From and To are editable text. Said in the box a refused ID is said in.
$ec_lang['lpn_link_end_unknown']='{id} ID-এর কোনো নোড নেই।';
$ec_lang['lpn_link_end_same']='শুরু ও শেষ ভিন্ন নোড হতে হবে।';
// Tom, 2026-10-09: "Break link for node?", adapted to name the pipe. The two answers are Yes and No
// because No is not a cancel: it places the node where it was pressed, joined to nothing.
$ec_lang['lpn_split_pipe_ask']='এই নোডে {id} পাইপ ভাগ করবেন?';
// Object snap (Task 782). The tip beside the snap glyph on a pipe vertex: "Pipe 10, vertex 2". A node
// or a pipe is named by its type word and ID alone.
$ec_lang['lpn_snap_vertex']='{link}, শীর্ষবিন্দু {n}';
// A tank, reservoir or junction snapped onto a node of another type is placed at exactly that
// position. Two nodes at one point are legal in EPANET, and the map cannot show that they are separate.
$ec_lang['lpn_snap_node_on_node']='{new} {target}-এর অবস্থানে বসানো হয়েছে। নোড দুটি সংযুক্ত নয়।';
// The same, for a node DRAGGED onto another node.
$ec_lang['lpn_snap_moved_on_node']='{moved} {target}-এর অবস্থানে সরানো হয়েছে। নোড দুটি সংযুক্ত নয়।';
// The Shape (Task 779): map annotation, a point, a polyline or a polygon. Tom, 2026-10-06: "Either
// way, we call it a 'Shape'". The tip beside the snap glyph on a Shape point: "Shape S1, point 2".
$ec_lang['lpn_snap_shape_point']='{shape}, বিন্দু {n}';
// Plain-text wording of the concept mphl_total_junction_k/mphl_junction_loss already own (their
// values carry k<sub>m</sub> markup, incompatible with this popup's textContent-only fields) --
// Tom, 2026-07-30, "default to 2" matches mphl_total_junction_k_tip's own stated default exactly.
// ---- Valve fields (Task 248 phase 2) ----
// THE SETTING IS A DIFFERENT QUANTITY FOR EACH TYPE, which is why there are three labels here and
// not one "Setting". A pressure, a flow and a bare loss coefficient are not the same number in
// different units, and one shared label would have to be vague enough to cover all three.
$ec_lang['lpn_field_valve_type']='ভালভের ধরন';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_type_tip']='ভালভের ধরন। থ্রটল ভালভ (TCV) একটি নির্দিষ্ট ক্ষতি প্রয়োগ করে। PRV, PSV ও FCV একটি চাপ বা প্রবাহ বজায় রাখে, এবং হাইড্রোলিক অবস্থা বদলালে পুরোপুরি খোলে, বন্ধ হয় বা আংশিক বন্ধ হয়। PBV একটি নির্দিষ্ট চাপ অপসারণ করে, এবং GPV একটি হেড ক্ষতি কার্ভ অনুসরণ করে। ধরনগুলো ভিন্ন হাইড্রোলিক বৈশিষ্ট্য নিয়ন্ত্রণ করে, তাই ধরন বদলালে সেটিং হারিয়ে যেতে পারে।';
// THE ENGLISH IS ELLIPTICAL ON PURPOSE -- the noun "valve" is dropped because the dropdown above
// already says "Valve type" -- so a translator meets a bare modifier with no head noun, and
// "throttle" alone pulls hard toward a car accelerator. Each _syn supplies the noun plus alternates
// (Wave 0, sprint 316; wording approved by Tom 2026-08-14, who rejected "pressure holding" for PSV).
$ec_lang['lpn_valve_type_tcv']='থ্রটল (TCV)';
$ec_lang['lpn_valve_type_prv']='চাপ হ্রাসকারী (PRV)';
$ec_lang['lpn_valve_type_psv']='চাপ বজায়কারী (PSV)';
$ec_lang['lpn_valve_type_fcv']='প্রবাহ নিয়ন্ত্রণকারী (FCV)';
// The two EPANET valve types this page used to substitute with an open pipe (Task 248, 2026-08-17).
// Both keep EPANET's own name and initials, for the same reason the four above do: an engineer who
// knows the model knows these letters, and a name of our own invention would make them look up ours.
$ec_lang['lpn_valve_type_pbv']='চাপ ভাঙার ভালভ (PBV)';
$ec_lang['lpn_valve_type_gpv']='সাধারণ উদ্দেশ্য (GPV)';
$ec_lang['lpn_field_valve_setting_drop']='চাপ পতন';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_drop_tip']='ভালভটি যে চাপ কমিয়ে দেয়। একটি চাপ ভাঙার ভালভ পানি যেদিকেই যাক না কেন, সবসময় ঠিক এই পরিমাণ চাপ সরিয়ে দেয়। এটি ভালভ জুড়ে একটি পতন, ধরে রাখার মতো কোনো চাপ নয়।';
$ec_lang['lpn_inp_drop_gpv_curve']='এই ভালভ এমন একটি হেড ক্ষতি কার্ভের উল্লেখ করে যা ফাইলে নেই। ভালভটি কার্ভ ছাড়াই আমদানি করা হয়েছে, তাই কার্ভ নির্বাচন না করা পর্যন্ত এটি পুরোপুরি খোলা থাকে।';
$ec_lang['lpn_gpv_curve_source']='ভালভ হেড ক্ষতির কার্ভ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_gpv_curve_source_tip']='লাইব্রেরি বাক্সের যে কার্ভ প্রতিটি প্রবাহে এই ভালভের মধ্য দিয়ে হেড ক্ষতি দেয়। একাধিক ভালভ একই কার্ভ ব্যবহার করতে পারে, এবং সেখানে সম্পাদনা করলে সবগুলো বদলায়।';
$ec_lang['lpn_field_valve_setting_pressure']='চাপ সেটিং';
$ec_lang['lpn_field_valve_setting_pressure_tip']='চাপ হ্রাসকারী ভালভ তার ভাটির দিকের চাপ এই মানের সমান বা কম রাখে। চাপ ধারণকারী ভালভ তার উজানের দিকের চাপ এই মানের সমান বা বেশি রাখে।';
$ec_lang['lpn_field_valve_setting_flow']='প্রবাহ সেটিং';
$ec_lang['lpn_field_valve_setting_flow_tip']='ভালভ দিয়ে সর্বোচ্চ প্রবাহ। প্রবাহ এই মানের কম হলে ভালভ পুরোপুরি খোলা থাকে এবং কোনো ক্ষতি যোগ করে না।';
$ec_lang['lpn_field_valve_setting']='সেটিং';
$ec_lang['lpn_field_valve_setting_loss']='ক্ষতি সহগ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_loss_tip']='থ্রটল ভালভ যে হেড অপসারণ করে, বেগ হেডের গুণিতক হিসেবে। পুরোপুরি খোলা ভালভের জন্য 0 ব্যবহার করুন। এই একটি মানই থ্রটল ভালভের সম্পূর্ণ ক্ষতি।';
$ec_lang['lpn_field_valve_diameter_tip']='ভালভের খোলা অংশের ব্যাস। ভালভের মধ্য দিয়ে বেগ এই ব্যাস থেকে এবং ক্ষতি সেই বেগ থেকে হিসাব করা হয়।';
$ec_lang['lpn_field_valve_km_tip']='ভালভ পুরোপুরি খোলা থাকলে ভালভ বডি দিয়ে ক্ষতি, ভালভ সেটিং থেকে হওয়া যেকোনো ক্ষতির অতিরিক্ত। এটি বেগ হেডের গুণিতক হিসেবে প্রকাশ করা হয়। এটি উপেক্ষা করতে 0 ব্যবহার করুন।';
$ec_lang['lpn_field_km']='স্থানীয় ক্ষতি সহগ, k';
// Short form of the same concept, for the two NARROW uses: the Labels checkbox list and the on-map
// legend beside it. Per CLAUDE.md's rule that a shared label must fit its narrowest use, these get
// their own key rather than being asked to carry the full popup-field wording -- an on-map legend
// entry reading "Minor (local) loss coefficient, km" would set the width of the whole legend box.
$ec_lang['lpn_field_km_short']='স্থানীয় ক্ষতি, k';
// **A PUMP NAMES A CURVE IN THE LIBRARY** (Task 586, Tom: *"move all pump curve data to the Library
// under curves and leave only curve references in the pump properties"*). `lpn_pump_curve_own` and
// `lpn_pump_curve_ref_note` went with the change: they were the two halves of `curveRef`, which
// named ANOTHER PUMP to copy points from because there was nothing else to point at. Two pumps on
// one curve name the same curve now, so there is no borrow to describe.
$ec_lang['lpn_pump_curve_source']='পাম্প হেড কার্ভ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pump_curve_source_tip']='লাইব্রেরি বাক্সের যে কার্ভ প্রতিটি প্রবাহে এই পাম্প যে হেড যোগ করে তা দেয়। একাধিক পাম্প একই কার্ভ ব্যবহার করতে পারে, এবং সেখানে সম্পাদনা করলে সবগুলো বদলায়।';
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
$ec_lang['lpn_field_desc']='বিবরণ';
// THE THREE THINGS SOMEBODY HAS TO KNOW, and the third is the one nothing else on the page says: a
// description is free text, so the tag's one-word rule does NOT apply to it, but a line break cannot
// be written as a trailing comment and is turned into a space. The tip says what the field is for
// first, because that is what a reader of a blank box wants.
// **THE ELEMENT'S TAG** (Task 579, EPANET's `[TAGS]`). Deliberately not called a "label": on this
// page a Label is our own annotation and a Text is EPANET's label, and a third word in that
// neighbourhood is the collision CLAUDE.md's vocabulary rule exists to stop. Tag is EPANET's own
// word for this and a hydraulic engineer already knows it.
$ec_lang['lpn_field_tag']='ট্যাগ';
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
$ec_lang['lpn_field_tag_tip']='একটি ট্যাগের যেকোনো অর্থ হতে পারে যা আপনার প্রয়োজন, যেমন একটি চাপ অঞ্চল বা একটি কাজের আদেশ। এখানে বা EPANET-এ কোনো হিসাব এটি পড়ে না। একটি ট্যাগ একটি শব্দ: EPANET প্রথম স্পেসেই পড়া বন্ধ করে দেয়, তাই টাইপ করার সময় একটি স্পেস প্রত্যাখ্যান করা হয়। এটি EPANET ফাইলে এবং তা থেকে বহন করা হয়।';
$ec_lang['lpn_pump_effic_curve']='পাম্প দক্ষতার কার্ভ';
$ec_lang['lpn_pump_effic_curve_tip']='লাইব্রেরি বাক্সের যে কার্ভ প্রতিটি প্রবাহে এই পাম্পের দক্ষতা দেয়। একাধিক পাম্প একই কার্ভ ব্যবহার করতে পারে, এবং সেখানে সম্পাদনা করলে সবগুলো বদলায়। এই পাম্প শুধু রেফারেন্স রাখে; বিন্দুগুলো লাইব্রেরি, কার্ভ-এর অধীনে পড়া ও সম্পাদনা করা হয়।';
// **THE STRINGS EVERY CURVE CONTROL SHARES** (Task 586). One chooser serves a pump's head curve, a
// pump's efficiency curve and a valve's head-loss curve, so its fixed entries are keyed once.
$ec_lang['lpn_curve_none']='কোনো কার্ভ বেছে নেওয়া হয়নি';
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
$ec_lang['lpn_curve_kind_head']='পাম্প হেড';
$ec_lang['lpn_curve_kind_effic']='পাম্প দক্ষতা';
$ec_lang['lpn_curve_kind_volume']='ট্যাংক আয়তন';
$ec_lang['lpn_curve_kind_headloss']='ভালভ হেড ক্ষতি';
// **NOT A FIFTH KIND.** A curve whose file states no type comment and which nothing references, so
// there is nothing to state. It is never offered as a choice; it is only shown, already selected,
// on a curve in that state, so it can be seen and changed.
$ec_lang['lpn_curve_kind_generic']='ধরন বলা নেই';
// A volume curve's second column. It has no unit family on this page and is carried as the file's
// own number, so the heading names the quantity and no unit.
$ec_lang['lpn_curve_volume_col']='আয়তন';
$ec_lang['lpn_pump_effic_col']='দক্ষতা';
// The pump's own efficiency curve, editable since Task 585. Growable where the head curve's table
// is three fixed rows, because this page FITS a head curve from at most three points while EPANET
// reads an efficiency curve directly: truncating an imported five-point curve would be rewriting
// numbers that are the user's.
$ec_lang['lpn_pump_effic_global']='এই পাম্পের জন্য কোনো দক্ষতার কার্ভ বেছে নেওয়া হয়নি, তাই এটি পুরো নেটওয়ার্কের জন্য নির্ধারিত দক্ষতা, {percent}-এ চলে।';
$ec_lang['lpn_pump_effic_unstated']='এই পাম্প {name} নামের একটি দক্ষতার কার্ভের কথা বলে, যা এই প্রকল্পে কিছুই নির্ধারণ করে না, তাই এটি পুরো নেটওয়ার্কের জন্য নির্ধারিত দক্ষতা, {percent}-এ চলে।';
// Persistent mode-hint line (Task 146.01 follow-up, 2026-07-30): whole sentences, not composed
// from a "Mode:" prefix + the tool's own label, per CLAUDE.md's concept-level label reuse rule --
// word order/grammar around a mode name varies by language, so each mode gets its own full string.
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_select']='মোড: নির্বাচন। একটি উপাদান, লেবেল বা টেক্সট দেখতে বা পরিবর্তন করতে সেটি নির্বাচন করুন। একটি নোড, লেবেল বা টেক্সট সরাতে টেনে আনুন। পাইপের বাঁক যোগ বা সরাতে শীর্ষবিন্দুসমূহ টুল ব্যবহার করুন।';
$ec_lang['lpn_mode_delete']='মোড: মুছুন। একটি উপাদান মুছতে মানচিত্রে সেটিতে ক্লিক করুন।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_vertices']='মোড: শীর্ষবিন্দুসমূহ। প্রতিটি পাইপের শীর্ষবিন্দু ছোট বর্গাকার হাতল হিসেবে দেখানো হয়। শীর্ষবিন্দু যোগ করতে পাইপে একটি বিন্দু নির্দিষ্ট করুন, সরাতে একটি হাতল নির্বাচন করুন, অথবা স্থানান্তর করতে একটি হাতল টেনে আনুন। এই মোডে মানচিত্রের আর কিছু বদলানো যায় না।';
$ec_lang['lpn_mode_zoom_window']='মোড: জুম উইন্ডো। জুম ইন করতে মানচিত্রে একটি বাক্সের দুটি বিপরীত কোণ নির্দিষ্ট করুন, অথবা একটি টেনে আনুন।';
// One-shot notice when the Delete key is pressed with nothing picked (Task 415). It has to name the
// gesture, because the whole point of the change is that the order is now subject, then verb.
$ec_lang['lpn_select_first']='কিছু নির্বাচিত নেই। আগে মানচিত্রে একটি উপাদান নির্বাচন করুন, তারপর Delete চাপুন।';
$ec_lang['lpn_mode_add_junction']='মোড: সংযোগস্থল যোগ করুন। একটি সংযোগস্থল বসাতে মানচিত্রে একটি অবস্থান নির্দিষ্ট করুন। উপাদান, লেবেল ও টেক্সট পরিবর্তন বা সরাতে নির্বাচন মোডে যান।';
$ec_lang['lpn_mode_add_reservoir']='মোড: জলাধার যোগ করুন। একটি জলাধার বসাতে মানচিত্রে একটি অবস্থান নির্দিষ্ট করুন। উপাদান, লেবেল ও টেক্সট পরিবর্তন বা সরাতে নির্বাচন মোডে যান।';
$ec_lang['lpn_mode_add_tank']='মোড: ট্যাংক যোগ করুন। একটি ট্যাংক বসাতে মানচিত্রে একটি অবস্থান নির্দিষ্ট করুন। উপাদান, লেবেল ও টেক্সট পরিবর্তন বা সরাতে নির্বাচন মোডে যান।';
$ec_lang['lpn_mode_add_pipe']='মোড: পাইপ যোগ করুন। একটি শুরুর নোড, তারপর একটি শেষ নোড নির্বাচন করে তাদের সংযুক্ত করুন। রেখা বাঁকাতে মাঝখানে খোলা জায়গায় বিন্দু নির্দিষ্ট করুন, অথবা নতুন করে শুরু করতে Escape চাপুন। উপাদান, লেবেল ও টেক্সট পরিবর্তন বা সরাতে নির্বাচন মোডে যান।';
$ec_lang['lpn_mode_add_pump']='মোড: পাম্প যোগ করুন। একটি শুরুর নোড, তারপর একটি শেষ নোড নির্বাচন করে তাদের সংযুক্ত করুন। রেখা বাঁকাতে মাঝখানে খোলা জায়গায় বিন্দু নির্দিষ্ট করুন, অথবা নতুন করে শুরু করতে Escape চাপুন। উপাদান, লেবেল ও টেক্সট পরিবর্তন বা সরাতে নির্বাচন মোডে যান।';
$ec_lang['lpn_mode_add_valve']='মোড: ভালভ যোগ করুন। একটি শুরুর নোড, তারপর একটি শেষ নোড নির্বাচন করে তাদের সংযুক্ত করুন। রেখা বাঁকাতে মাঝখানে খোলা জায়গায় বিন্দু নির্দিষ্ট করুন, অথবা নতুন করে শুরু করতে Escape চাপুন। উপাদান, লেবেল ও টেক্সট পরিবর্তন বা সরাতে নির্বাচন মোডে যান।';
// Text was wrong (Tom, 2026-07-30): "click a node first to anchor it there" implied a two-click
// sequence (click node, THEN click to place), but placing near a node anchors it in that ONE click.
$ec_lang['lpn_mode_add_text']='মোড: টেক্সট যোগ করুন। একটি টেক্সট বসাতে মানচিত্রে একটি অবস্থান নির্দিষ্ট করুন। টেক্সটটি কোনো নোডের সাথে যুক্ত করতে সেই নোডের কাছে একটি অবস্থান নির্দিষ্ট করুন। উপাদান, লেবেল ও টেক্সট পরিবর্তন বা সরাতে নির্বাচন মোডে যান।';
$ec_lang['lpn_mode_add_chain']='মোড: সংযোগস্থল পাইপ চেইন। একটি সংযোগস্থল যোগ করতে মানচিত্রে একটি বিন্দু নির্দিষ্ট করুন, তারপর প্রতিটি পরের বিন্দু নির্দিষ্ট করে একটি পাইপ ও একটি সংযোগস্থল যোগ করুন। কোনো বিদ্যমান নোড থেকে চালিয়ে যেতে সেটি নির্দিষ্ট করুন। চেইন শেষ করতে Escape চাপুন। উপাদান, লেবেল ও টেক্সট পরিবর্তন বা সরাতে নির্বাচন মোডে যান।';
$ec_lang['lpn_mode_add_shape']='মোড: চিত্র যোগ করুন। প্রতিটি বিন্দু নির্দিষ্ট করুন। শেষ করতে শেষ বিন্দুটি আবার নির্দিষ্ট করুন বা Enter চাপুন; বহুভুজ বন্ধ করতে প্রথম বিন্দুটি নির্দিষ্ট করুন।';
// Toolbar button tips (Tom, 2026-07-30): hover/tap explanations on the two buttons a new user is
// most likely to miss the point of -- that Select is what you use to edit/move things, and that a
// label itself can be dragged. Both economize on translation for later, per CLAUDE.md's tip-only
// whole-label-wrap convention -- the button itself is already the click target (no separate "?"
// glyph needed), so the tip goes straight on the button as a title, matched to the .ec-help class.
$ec_lang['lpn_tip_select']='মানচিত্রের উপাদান ও টেক্সট আইটেম নির্বাচন, সরানো ও টেনে আনতে অথবা মানচিত্র প্যান করতে এই মোড ব্যবহার করুন। এটি ডিফল্ট মোড। চলমান ক্রিয়া বাতিল করতে Esc একবার চাপুন; নির্বাচন সরাতে Esc আবার চাপুন।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_method_switch_confirm']='ঘর্ষণ পদ্ধতি বদলালে পাইপে ইতিমধ্যে লেখা রাফনেস সংখ্যা বদলায় না, এবং এক পদ্ধতির রাফনেস অন্য পদ্ধতির জন্য অর্থহীন। এরপর প্রতিটি পাইপ পরীক্ষা করুন। তবুও বদলাবেন?';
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
$ec_lang['lpn_field_closed']='বন্ধ';
$ec_lang['lpn_field_closed_tip']='এই পাইপটি বন্ধ করুন যাতে এর মধ্য দিয়ে পানি যেতে না পারে। পাইপটি মানচিত্রে থাকে এবং তার সব সংখ্যা বজায় রাখে, এবং যেকোনো সময় আবার খোলা যায়।';
$ec_lang['lpn_field_x']='X';
$ec_lang['lpn_field_y']='Y';
// A geographic project's coordinates (Task 145). The SAME two rows as X and Y, in the vocabulary
// that project uses -- longitude is the x one and latitude the y one, which is the opposite order
// from the "lat, long" a person says out loud.
$ec_lang['lpn_field_lon']='দ্রাঘিমাংশ';
$ec_lang['lpn_field_lat']='অক্ষাংশ';
// The two axes of a projected coordinate system, named as a surveyor names them. Read in PUBLIC
// order, northing first, which is the same order the latitude above is read in.
$ec_lang['lpn_field_northing']='নর্দিং';
$ec_lang['lpn_field_easting']='ইস্টিং';
// layout: status strip. The one-line readout at the bottom of the map, where the full words
// spend most of the line. A surveyor reads these off a single letter; use your language's own.
$ec_lang['lpn_field_northing_abbr']='N';
$ec_lang['lpn_field_easting_abbr']='E';
// layout: table heading, the Vertices column's order hint "(Lat/Lon|Lat/Lon|...)" (Tom, 2026-09-28).
// The short forms of Latitude and Longitude above, in a narrow column heading; use your language's
// own customary abbreviation.
$ec_lang['lpn_field_lat_abbr']='অক্ষা.';
$ec_lang['lpn_field_lon_abbr']='দ্রাঘি.';
// Task 674: the coordinate rows on a node are typeable, so the six axis names above now label an
// INPUT as well as a readout. One tip for both boxes, because one sentence is true of both, and it
// states the thing a reader cannot see: a position is shared by every scenario, exactly as it is
// when the node is dragged.
$ec_lang['lpn_field_coord_tip']='এই নোডটি ঠিক জায়গায় বসাতে একটি স্থানাঙ্ক অবস্থান লিখুন। একটি দৃশ্যকল্পে এই অবস্থান শুধু সেই দৃশ্যকল্পেই প্রযোজ্য, টেনে আনার মতোই; ভিত্তিতে এটি প্রতিটি দৃশ্যকল্পে নোডটি বসায়।';
// Refused, and it says what the range is. Only a geographic project has one: Web Mercator has no
// finite y at the poles, so a latitude past the cut-off would put the node nowhere at all.
$ec_lang['lpn_coord_off_world']='সেটি মানচিত্রের বাইরে। Pseudo Mercator-এ অক্ষাংশের সীমা -85.05 থেকে 85.05 এবং দ্রাঘিমাংশের সীমা -180 থেকে 180।';
$ec_lang['lpn_field_text_size']='আকার গুণক';
// **SHOW AT ALL ZOOM LEVELS** (Task 705). A Text object is authored content, so it ships exempt
// from the labeling threshold and this switch is how a note is made to fade out with the generated
// labels instead. Unticking it is the only way a Text object has ever hidden because of the zoom.
$ec_lang['lpn_field_text_all_zoom']='সব জুম স্তরে দেখান';
$ec_lang['lpn_field_text_all_zoom_tip']='যত দূরেই জুম আউট করুন, এই টেক্সট অঙ্কনে রাখুন। মানচিত্র-এর অধীনে নির্ধারিত লেবেলিং সীমার চেয়ে দৃশ্য প্রশস্ত হলে অন্য লেবেলগুলোর সাথে টেক্সটটি লুকাতে টিক তুলে দিন।';
$ec_lang['lpn_tool_labels']='লেবেল';
$ec_lang['lpn_labels_heading_node']='নোড লেবেল';
$ec_lang['lpn_labels_heading_link']='লিংক লেবেল';
// "Apply to all" beside each ID prefix (ROADMAP Task 345): an ID prefix normally governs only the assets
// you draw from now on, and this is the way to say "I meant the ones already here". {n} and
// {skipped} are whole numbers; {prefix} is the text the user typed.
$ec_lang['lpn_settings_apply_to_all']='সব কিছুতে প্রয়োগ করুন';
$ec_lang['lpn_settings_apply_to_all_tip']='এই ধরনের ইতিমধ্যে আঁকা প্রতিটি উপাদানের ID-র উপসর্গ এই লেখা দিয়ে বদলে যায়। প্রতিটি তার ID-র শেষের সংখ্যা ধরে রাখে। সংখ্যায় শেষ হয় না এমন ID বদলায় না।';
$ec_lang['lpn_confirm_apply_prefix']='{n}টি উপাদানের নাম বদলে তাদের ID {prefix} দিয়ে শুরু করবেন? প্রতিটি তার ID-র শেষের সংখ্যা ধরে রাখবে।';
$ec_lang['lpn_prefix_applied']='যে উপাদানের নাম বদলানো হয়েছে: {n}। যে উপাদান বদলানো হয়নি: {skipped}।';
$ec_lang['lpn_labels_suffix_gradient_tip']='মানচিত্র লেবেলে হেড ক্ষতির ঢালের পরে যোগ করা লেখা। এখানে শতাংশ চিহ্ন লিখবেন না। একক শতাংশ হলে এটি স্বয়ংক্রিয়ভাবে যোগ হয়।';
$ec_lang['lpn_labels_separator']='মানগুলোর মধ্যে লেখা';
$ec_lang['lpn_labels_separator_tip']='একটি লেবেলে একটি বৈশিষ্ট্য থেকে পরেরটির মধ্যে লেখা। ডিফল্টে একটি স্পেস।';
// The Drop column in the Labels box (ROADMAP Task 397; inverted by Task 445). Both tips say "1 is
// dropped first", because that one sentence is what the two columns share; what differs is WHAT the
// number orders, and each tip says which. Kept plain and short: these sit on a small box in a
// crowded row. 'lpn_labels_priority' is the term of art and is used only inside the two tips now --
// the column itself is headed by the word below.
$ec_lang['lpn_labels_priority']='বাদ দেওয়ার ক্রম';
// Edited by TGH 2026-09-07
// NAMES ALL THREE RULES, because they are not settable and so the tip is the only place a user can
// learn them (Tom, 2026-08-16). His own draft of this sentence said "lowest flow"; a flow is a link
// value and this box is on a node row, so it reads as demand here.
// Edited by TGH 2026-09-07
$ec_lang['lpn_labels_priority_node_tip']='লেবেল জায়গায় না ধরলে মানগুলো যে ক্রমে বাদ দেওয়া হয়। 1 নম্বরের মান প্রথমে বাদ যায়। শুধু একটি মান বাকি থাকলে এবং দুটি লেবেল তখনও ওভারল্যাপ করলে একটি লুকানো হয়: যেটির চাহিদা কম, চাপ সীমার মাঝামাঝির কাছে, অথবা উচ্চতা বা হেড প্রতিবেশী নোডগুলোর মতো বেশি।';
// Column headings for the Labels box rows. Short because they sit over boxes 3.5 to 4.5 em wide, and
// the row's own field name is the wide column beside them.
$ec_lang['lpn_labels_col_before']='আগে';
$ec_lang['lpn_labels_col_after']='পরে';
$ec_lang['lpn_labels_col_decimals']='দশমিক';
// ---- R-326..R-334 (2026-09-26): Show order, Use units, the customer Drop column, the new rows ----
// "Show" heads the Show order column beside Drop (Tom, R-329: "I don't like that ID needs to
// display first, but also may need to drop first."). As short as "Drop" and for the same reason:
// it heads a box about three characters wide, and its tip carries the whole meaning.
$ec_lang['lpn_labels_show_tip']='লেবেলে মানগুলো যে ক্রমে দেখা যায়। ১ নম্বর মানটি প্রথমে আসে: একটি স্তূপীকৃত লেবেলের উপরে, এবং এক লাইনের লেবেলের শুরুতে।';
// Tom's own words for the control (R-331: "a code or a toggle to 'Use units' for the After string").
// It heads a narrow column and names each row's tick box.
$ec_lang['lpn_labels_use_units']='একক ব্যবহার করুন';
$ec_lang['lpn_labels_use_units_tip']='পরে বাক্সে ও লেবেলে একক দেখাতে, এবং একক বদলালে তা হালনাগাদ করতে টিক দিন। নিজের পরে লেখা লিখতে টিক তুলে দিন।';
// EPANET's own name for a link's starting state, beside the Status row, which is the run's answer.
$ec_lang['lpn_labels_init_status']='শুরুর অবস্থা';
// The Symbology index, reworked (Tom, R-333: "Node labels, Node colors, Link labels, Link colors,
// Customer"). The two label entries reuse lpn_labels_heading_node/_link.
$ec_lang['lpn_settings_sym_node_colors']='নোডের রঙ';
$ec_lang['lpn_settings_sym_link_colors']='লিংকের রঙ';
$ec_lang['lpn_field_id']='ID';
$ec_lang['lpn_backdrop_menu']='পটভূমি চিত্র…';
$ec_lang['lpn_backdrop_add']='যোগ করুন';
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
$ec_lang['lpn_backdrop_scale']='বেছে স্কেল করুন';
$ec_lang['lpn_backdrop_scale_entry']='ওয়ার্ল্ড ফাইল বা মানচিত্রে এক পিক্সেলের আকার দিয়ে স্কেল করুন';
// Scale FROM CURRENT, about a picked point (Tom, 2026-08-16). The relative sibling of the two
// absolute scale commands above: it changes the size by a factor and holds one point still, which
// is what the last stage of fitting an aerial photograph actually needs.
$ec_lang['lpn_backdrop_scale_from']='বর্তমান আকার থেকে স্কেল করুন, আপনার বাছাই করা একটি বিন্দুকে কেন্দ্র করে';
$ec_lang['lpn_backdrop_scale_from_prompt1']='পটভূমি চিত্রের যে বিন্দুটি তার জায়গায় থেকে যাবে সেটি নির্দিষ্ট করুন।';
$ec_lang['lpn_backdrop_scale_from_prompt2']='এর বর্তমান আকার থেকে স্কেল করুন। 1 এটিকে অপরিবর্তিত রাখে, 1.1 এটিকে ১০% বড় করে, 0.9 এটিকে ১০% ছোট করে।';
$ec_lang['lpn_backdrop_scale_entry_prompt']='মানচিত্রে এক পিক্সেলের আকার লিখুন, অথবা চিত্রের ওয়ার্ল্ড ফাইলের সম্পূর্ণ বিষয়বস্তু পেস্ট করুন';
$ec_lang['lpn_backdrop_scale_entry_bad']='মানচিত্রে এক পিক্সেলের আকারের জন্য একটি সংখ্যা লিখুন, অথবা ওয়ার্ল্ড ফাইলের সবকটি (ছয়টি) লাইন পেস্ট করুন।';
$ec_lang['lpn_backdrop_wld_bad']='এই ওয়ার্ল্ড ফাইলটি চিত্রকে ঘোরায়, উল্টে দেয় বা অসমভাবে টেনে বড় করে। মানচিত্র শুধু একটি চিত্র সরাতে এবং উভয় দিকে সমান পরিমাণে আকার পরিবর্তন করতে পারে, তাই ফাইলটি ব্যবহার করা হয়নি।';
$ec_lang['lpn_backdrop_unreadable']='আপনার ব্রাউজার এই ছবিটি দেখাতে পারে না। ছবিটি PNG বা JPEG হিসেবে সংরক্ষণ করে আবার যোগ করুন।';
$ec_lang['lpn_backdrop_position']='সরান';
$ec_lang['lpn_backdrop_remove']='সরিয়ে ফেলুন';
$ec_lang['lpn_backdrop_remove_confirm']='পটভূমি চিত্রটি সরিয়ে ফেলবেন?';
// **THE WORLD MAP BEHIND A GRID DRAWING** (Task 646). Tom's own sentence is the tip, because the
// point of these rows is that the project's own numbers are untouched, which is the whole of what
// separates this from the placement wizard that converts a project.
// **ONE ROW WITH A SUBMENU, BUILT TO MATCH Background image** (Tom, 2026-09-18: *"Change Map,
// Custom georeference to Map, World map... (to be parallel with Background image). And can it have
// a submenu with Attach (at top), Move, Scale by picking, Scale from the current size..., Detach,
// similar to the Background map submenu."*). The two rows this replaces named the WIZARD and named
// the UNDOING of it, which is a pair of commands rather than a thing; a picture behind the drawing
// and a map behind the drawing are the same kind of thing to a reader, so they read the same way.
$ec_lang['lpn_map_attach_menu']='বিশ্ব মানচিত্র…';
$ec_lang['lpn_map_attach_tip']='এই প্রকল্পের সাথে বিশ্ব মানচিত্র সংযুক্ত করুন, অন্য কোনোভাবে এটি পরিবর্তন না করে।';
$ec_lang['lpn_map_attach_add']='সংযুক্ত করুন';
$ec_lang['lpn_map_attach_readjust']='পুনরায় সমন্বয় করুন';
$ec_lang['lpn_map_attach_readjust_tip']='মানচিত্র সংযুক্তি প্রক্রিয়ার ধাপ ২-এ ফিরে যান।';
$ec_lang['lpn_map_attach_scale_from']='বর্তমান আকার থেকে স্কেল করুন…';
$ec_lang['lpn_map_attach_scale_from_prompt']='আপনার অঙ্কনের মাঝামাঝি কেন্দ্র করে, মানচিত্রটিকে তার বর্তমান আকার থেকে স্কেল করুন। 1 এটিকে একই রাখে, 1.1 এটিকে ১০% বড় করে, 0.9 এটিকে ১০% ছোট করে।';
$ec_lang['lpn_map_attach_scale_from_bad']='শূন্যের চেয়ে বড় একটিমাত্র সংখ্যা লিখুন।';
$ec_lang['lpn_map_attach_scale_from_done']='মানচিত্রটির আকার পরিবর্তন করা হয়েছে, এবং আপনার অঙ্কন ও তার প্রতিটি স্থানাঙ্ক ঠিক যেমন ছিল তেমনই আছে।';
$ec_lang['lpn_map_attach_none']='এই প্রকল্পের সাথে এখনও কোনো বিশ্ব মানচিত্র সংযুক্ত নেই। প্রথমে মানচিত্র, বিশ্ব মানচিত্র, সংযুক্ত করুন ব্যবহার করুন।';
$ec_lang['lpn_map_attach_remove']='বিচ্ছিন্ন করুন';
$ec_lang['lpn_map_attach_remove_tip']='বিশ্ব মানচিত্র বিচ্ছিন্ন করুন। নেটওয়ার্কের ওপর এর কোনো প্রভাব নেই।';
$ec_lang['lpn_map_attach_done']='বিশ্ব মানচিত্র এখন অঙ্কনের পেছনে দেখানো হচ্ছে, এবং প্রকল্প অপরিবর্তিত। এটি সরাতে মানচিত্র, বিশ্ব মানচিত্র, বিচ্ছিন্ন করুন ব্যবহার করুন।';
// Edited by TGH 2026-10-07
$ec_lang['lpn_map_attach_removed']='বিশ্ব মানচিত্র বিচ্ছিন্ন করা হয়েছে, এবং নেটওয়ার্ক অপ্রভাবিত।';
// **THE CUSTOM GEOREFERENCE WIZARD, IN TOM'S OWN THREE STEPS** (2026-09-18, and
// dev/tom-coordinate-vocabulary-2026-09-16.md). Georeferencing here means attaching the world map,
// never converting a coordinate, so every sentence below says what stays still as well as what
// moves: the drawing does not move, the ground does.
$ec_lang['lpn_mapgeo_intro']='অঙ্কনটি সারা বিশ্বের একটি মানচিত্রে, শূন্য অক্ষাংশ ও শূন্য দ্রাঘিমাংশে সমুদ্রে আছে। আগে প্রকল্পের অবস্থান খুঁজুন: অঙ্কনের পেছনের মানচিত্র প্যান ও জুম করুন, একটি স্থানের নাম অনুসন্ধান করুন, অথবা একটি অক্ষাংশ ও দ্রাঘিমাংশ লিখুন। অঙ্কন নিজে সরে না।';
$ec_lang['lpn_mapgeo_step1']='ধাপ 1/2: প্রকল্পের অবস্থান খুঁজুন';
$ec_lang['lpn_mapgeo_step2']='ধাপ ২ এর ২: আপনার অঙ্কনের পেছনে মানচিত্রটি মানানসই করুন';
$ec_lang['lpn_mapgeo_hint1']='অঙ্কনের পেছনের মানচিত্র প্যান ও জুম করুন, অথবা একটি স্থান অনুসন্ধান করুন, অথবা একটি অক্ষাংশ ও দ্রাঘিমাংশ লিখুন। তারপর আনুমানিক বসান চাপুন।';
$ec_lang['lpn_mapgeo_readjust_intro']='অঙ্কনটি আপনি সর্বশেষ যেখানে বসিয়েছিলেন সেখানেই আছে। এটি অন্য কোথাও সরাতে অঙ্কনের পেছনের মানচিত্র প্যান ও জুম করুন, একটি স্থানের নাম অনুসন্ধান করুন, অথবা একটি অক্ষাংশ ও দ্রাঘিমাংশ লিখুন। অঙ্কন নিজে সরে না।';
$ec_lang['lpn_mapgeo_hint2']='আপনার অঙ্কনের নিচে মানচিত্রটি সরাতে যেকোনো জায়গায় টেনে আনুন। আপনার অঙ্কন ও তার প্রতিটি স্থানাঙ্ক ঠিক যেখানে আছে সেখানেই থাকে। মানচিত্রটি ঠিক হলে এখানে জিওরেফারেন্স করুন চাপুন।';
$ec_lang['lpn_mapgeo_gestures']='জুম আপনার অঙ্কন ও মানচিত্রকে একসাথে সরায়, তারা কতটা মিলছে তা দেখাতে। টেনে আনলে শুধু মানচিত্র সরে।';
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
$ec_lang['lpn_mapgeo_dial_turn']='মানচিত্রটি ঘোরান';
$ec_lang['lpn_mapgeo_dial_turn_read']='{d} ডিগ্রি';
$ec_lang['lpn_mapgeo_dial_size']='মানচিত্রের আকার';
$ec_lang['lpn_mapgeo_dial_size_read']='{f} গুণ';
$ec_lang['lpn_mapgeo_dial_help']='মানচিত্র বড় বা ছোট করতে এবং ঘোরাতে দুটি বার সরান, অথবা এগুলোর ওপরের বাক্সে সংখ্যা লিখুন। প্রতিটি বারের মাঝখান ধাপ 1-এর ফিট ধরে রাখে, তাই আকার 1 ও ঘূর্ণন 0 মানে কোনো পরিবর্তন নেই। তীর কী দুটিতেই কাজ করে।';
$ec_lang['lpn_mapgeo_place']='আনুমানিক বসান';
$ec_lang['lpn_mapgeo_finish']='এখানে জিওরেফারেন্স করুন';
$ec_lang['lpn_mapgeo_cancelled']='বিশ্ব মানচিত্র আগের অবস্থানে ফিরিয়ে আনা হয়েছে, এবং অঙ্কন সরানো হয়নি।';
$ec_lang['lpn_mapgeo_locked']='প্রকল্প পরিবর্তন করা বা সংরক্ষণ করার আগে এখানে জিওরেফারেন্স করুন বোতাম দিয়ে শেষ করুন, অথবা বাতিল করুন চাপুন। বিশ্ব মানচিত্রটি এখনও বসানো হচ্ছে।';
$ec_lang['lpn_backdrop_scale_prompt1']='পটভূমি চিত্রে দুটি বিন্দু নির্দিষ্ট করুন, যেমন একটি বার স্কেলের দুই প্রান্ত। তারপর তাদের মধ্যের প্রকৃত দূরত্ব লিখুন।';
$ec_lang['lpn_backdrop_scale_prompt2']='দুই বিন্দুর মধ্যে প্রকৃত দূরত্ব';
// Tom's own wording, 2026-08-16. "Base point" is the drafting term and it is what the second step
// then has a destination FOR; "any point on the background image" did not say that the two steps are
// one move. The second names the panel it is about to show, so the alert and the panel read as one
// step rather than two.
$ec_lang['lpn_backdrop_position_prompt1']='সরানোর জন্য (ছবির ওপর) ভিত্তি বিন্দু নির্দিষ্ট করুন।';
$ec_lang['lpn_backdrop_position_prompt2']='গন্তব্য বিন্দুর পদ্ধতি বেছে নিন, তারপর চালিয়ে যান চাপুন।';
// The standing "you are in the middle of something" bar, shown while a background-image scale or
// move is waiting for a click. It carries the only visible way out of that state.
$ec_lang['lpn_backdrop_busy']='পটভূমি চিত্র সমন্বয় করা হচ্ছে।';
$ec_lang['lpn_backdrop_target_label']='সেই বিন্দুটি এখানে সরান:';
$ec_lang['lpn_backdrop_target_node']='একটি নোড';
$ec_lang['lpn_backdrop_target_free']='মানচিত্রের যেকোনো বিন্দু';
$ec_lang['lpn_backdrop_target_coords']='আপনার লেখা স্থানাঙ্ক';
$ec_lang['lpn_backdrop_coords_prompt']='সেই বিন্দুটি যেখানে যাবে সেই X,Y লিখুন';
$ec_lang['lpn_backdrop_continue']='চালিয়ে যান';
// "Settings" rather than Tools -> Options (Windows) or Preferences (Mac): nobody has ever settled
// this one, and of the three, Settings is the word a person is most likely to look for first.
// One key for the toolbar button, the Project menu row and the Settings box's own title (Task 699).
$ec_lang['lpn_tool_settings']='সেটিংস';
$ec_lang['lpn_settings_show_titles']='পৃষ্ঠার শিরোনাম দেখান';
// Edited by TGH 2026-09-07
// The link that rides on the headings themselves (Tom's 2026-09-08 worklist). It throws the switch AND opens the
// box at the row that holds it, so the way back is learned in the same gesture.
$ec_lang['lpn_hide_titles']='এই শিরোনামগুলো লুকান';
// The Settings row that turns the selection bubble back on. Its sibling checkbox lives in the
// bubble and reads 'Show this'; this one has to name what it is talking about.
$ec_lang['lpn_settings_area_hint']='নির্বাচন সহায়তা দেখান';
$ec_lang['lpn_settings_area_hint_tip']='এলাকা নির্বাচন করার সময় পরবর্তী ধাপ জানানোর প্রম্পট মানচিত্রের ওপর দেখান।';
$ec_lang['lpn_settings_hover_card']='হোভারে সব বৈশিষ্ট্য দেখান';
$ec_lang['lpn_settings_hover_card_tip']='কোনো নোড, লিংক বা গ্রাহকের ওপর পয়েন্টার রাখলে তার সব বৈশিষ্ট্য দেখা যায়, সেটিংসে যেভাবে নির্ধারিত সেভাবে সাজানো, যেকোনো স্কেলে, লেবেলটি মানচিত্রে খাপ খাক বা না খাক। এটি এই ব্রাউজারের সেটিং, প্রকল্পের নয়।';
// Task 805 (Tom, 2026-10-15, R-396: "It would be good to be able to hide the amber override
// indicators from the map. Maybe a Map, Clean map button is a good idea after all"). The rings'
// own switch, in Settings, Map and page, Page; and the Map menu row that hides them with the
// controls over the drawing. Both are browser settings.
$ec_lang['lpn_settings_override_marks']='মানচিত্রে নিজস্ব মানের চিহ্ন দেখান';
$ec_lang['lpn_settings_override_marks_tip']='খোলা দৃশ্যকল্পে নিজস্ব মান আছে এমন উপাদানে অ্যাম্বার বৃত্ত এবং যে উপাদান একটি নিজস্ব মান উত্তরাধিকারসূত্রে পায় তাতে ধূসর ড্যাশ বৃত্ত দেখান। সারণি প্যানেল যেকোনো ক্ষেত্রেই নিজস্ব মান চিহ্নিত করে। মানচিত্র, মানচিত্র পরিষ্কার করুন-এ টিক দেওয়া থাকলে বৃত্তগুলো লুকায়। এটি এই ব্রাউজারের সেটিং, প্রকল্পের নয়।';
$ec_lang['lpn_clean_map']='মানচিত্র পরিষ্কার করুন';
$ec_lang['lpn_clean_map_tip']='টিক দেওয়া: জুম বোতাম, রাস্তার মানচিত্র ও স্যাটেলাইট বোতাম, মোড লাইন, বার্তা ও বার্তা বোতাম, মতামত বোতাম এবং নিজস্ব মানের বৃত্ত লুকানো থাকে। টিক সরানো: সেগুলো দেখানো হয়। শুধু যে বার্তা বলে একটি রান উত্তর দেয়নি তা মানচিত্রে থাকে। লুকানো বার্তাগুলো তবুও রাখা হয়, এবং টিক সরালে বার্তা সেগুলো আবার দেখায়। এটি এই ব্রাউজারের সেটিং, প্রকল্পের নয়।';
$ec_lang['lpn_settings_theme']='থিম';
$ec_lang['lpn_settings_theme_tip']='পৃষ্ঠার চেহারা বেছে নিন: এর রং এবং কিছু থিমে এর আকার ও টাইপ। প্রতিটি কার্ড বেছে নেওয়ার আগে এই পৃষ্ঠায় থিমটি দেখায়। সিস্টেম আপনার ডিভাইসের সেটিং অনুসরণ করে। পর্দায় মানচিত্রও থিম অনুসরণ করে; প্রিন্ট করা পৃষ্ঠা, স্ক্রিনশট ও রপ্তানি করা ফাইল সবসময় হালকা থিমে আঁকা হয়। এটি এই ব্রাউজারের সেটিং, প্রকল্পের নয়।';
$ec_lang['lpn_theme_system']='সিস্টেম';
$ec_lang['lpn_theme_light']='হালকা';
$ec_lang['lpn_theme_dark']='গাঢ়';
$ec_lang['lpn_settings_id_prefixes']='ID উপসর্গ';
// NEVER "Starting values" (Tom, 2026-08-19: "The problem is that it's misleading"). These are what
// a NEW asset is created with; "starting" reads as the initial condition of a run, which on a
// page that now has a duration and a clock is a different thing entirely -- and a tank really does
// have one. The heading is the bare word because it sits inside the "New assets" section; the
// three push strings below it stopped saying "starting values" in sprint 438's Wave 0, which found
// them still carrying the rejected wording.
$ec_lang['lpn_settings_defaults']='শুরুর মান';
$ec_lang['lpn_settings_defaults_note']='এখন থেকে আপনার তৈরি উপাদানগুলোর জন্য ব্যবহৃত হয়। বিদ্যমান উপাদান পরিবর্তিত হয় না।';
$ec_lang['lpn_settings_push_note']='শুধুমাত্র যেসব বৈশিষ্ট্যের লেবেল এখন দেখানো হচ্ছে সেগুলোই প্রয়োগ করা হয়।';
$ec_lang['lpn_settings_push_btn']='নতুন-উপাদান মানগুলো প্রতিটি বিদ্যমান উপাদানে প্রয়োগ করুন';
$ec_lang['lpn_push_confirm']='বিদ্যমান প্রতিটি উপাদানে এই বৈশিষ্ট্যগুলো এখন নতুন উপাদানের জন্য নির্ধারিত মান দিয়ে প্রতিস্থাপন করবেন? আপনার লেখা মানগুলো ওভাররাইট হবে। এটি পূর্বাবস্থায় ফেরানো যায়।';
$ec_lang['lpn_push_properties']='বৈশিষ্ট্য:';
$ec_lang['lpn_push_assets']='নোড ও পাইপ:';
$ec_lang['lpn_push_none_displayed']='এখন কোনো শুরুর মান লেবেল হিসেবে দেখানো হচ্ছে না, তাই প্রয়োগ করার কিছু নেই। লেবেল প্যানেলে আপনার চাওয়া বৈশিষ্ট্যগুলোর লেবেল চালু করুন, তারপর আবার চেষ্টা করুন।';
$ec_lang['lpn_push_nothing']='কোনো বিদ্যমান উপাদানের প্রয়োগ করা বৈশিষ্ট্যগুলোর কোনোটিই নেই।';
$ec_lang['lpn_push_no_change']='প্রতিটি উপাদানের ইতিমধ্যে এই মানগুলো আছে, তাই কিছুই পরিবর্তিত হবে না।';
// ---- Custom properties (ROADMAP Task 636) ----
// A field the user invents, designed one row at a time in Settings > Assets, and then carried by
// every asset kind the row applies to. The key a document stores is ALWAYS namespaced, so a custom
// property can never collide with a built-in field; the visible key is what the reader types and
// the prefix is added for them.
$ec_lang['lpn_settings_custom_props']='কাস্টম বৈশিষ্ট্য';
// **THE HEADING'S OWN TIP, AND IT IS TOM'S SENTENCE** (2026-09-13, revision 1 of eleven): it says
// what a custom property is FOR and that it behaves like every other property, which is the whole
// of what a reader needs before opening the design table.
$ec_lang['lpn_settings_custom_props_note']='ব্যবহারকারী-সংজ্ঞায়িত বৈশিষ্ট্য। অন্য সব বৈশিষ্ট্যের মতো প্রকল্প ও দৃশ্যকল্পের সাথে সংরক্ষিত হয়।';
$ec_lang['lpn_cp_design']='ডিজাইন';
$ec_lang['lpn_cp_design_tip']='প্রতিটি কাস্টম বৈশিষ্ট্যের জন্য একটি সারি, এবং প্রতিটি খুললে দেখায়: Key, Label, Applies to, Validate as, Allow or restrict, সেই নির্বাচন দ্বারা নামকরণ করা অক্ষর ক্ষেত্র, Length lower limit, Length upper limit, Low limit, High limit।';
$ec_lang['lpn_cp_add']='কাস্টম বৈশিষ্ট্য যোগ করুন';
$ec_lang['lpn_cp_add_tip']='ডিজাইন সারণিতে একটি সারি যোগ করে এবং সম্পাদনার জন্য খোলে।';
$ec_lang['lpn_cp_remove_tip']='কাস্টম বৈশিষ্ট্যের তালিকা থেকে এই কাস্টম বৈশিষ্ট্যটি সরান। উপাদানগুলোতে ইতিমধ্যে লেখা মানগুলো প্রকল্পে রাখা থাকে এবং একই Key দিয়ে বৈশিষ্ট্য আবার সংজ্ঞায়িত করলে ফিরে আসে।';
$ec_lang['lpn_cp_none']='এখনও কোনো কাস্টম বৈশিষ্ট্য ডিজাইন করা হয়নি।';
$ec_lang['lpn_cp_unnamed']='এখনও নামকরণ করা হয়নি';
// **EVERY COLUMN TIP LEADS WITH THE NAME OF ITS COLUMN** (Tom, 2026-09-13, revision 4). The heading
// above it is truncated to keep twenty rows readable at once, so the tip is the only place the
// full name of the column is ever written out.
$ec_lang['lpn_cp_key']='Key';
$ec_lang['lpn_cp_key_tip']='Key: একটি বৈশিষ্ট্য এই নামে সংরক্ষিত হয়। স্পেস অনুমোদিত নয়, এবং আপনার জন্য একটি প্রিফিক্স যোগ করা হয় যাতে আপনার Key কখনো কোনো বিল্ট-ইন ক্ষেত্রের সাথে সংঘর্ষ না করে।';
$ec_lang['lpn_cp_label']='লেবেল';
$ec_lang['lpn_cp_label_tip']='লেবেল: বৈশিষ্ট্যের বাক্সে, Find-এ এবং সারণি কলামের শিরোনামে দেখা যায়।';
$ec_lang['lpn_cp_applies']='প্রযোজ্য';
$ec_lang['lpn_cp_applies_tip']='প্রযোজ্য: এই বৈশিষ্ট্য ব্যবহার করে এমন উপাদানের ID উপসর্গের কমা দিয়ে পৃথক করা তালিকা, যেমন J,L,R।';
$ec_lang['lpn_cp_validate']='যাচাইয়ের ধরন';
$ec_lang['lpn_cp_validate_tip']='যাচাইয়ের ধরন: একটি বৈধ মানের যে ফরম্যাট থাকতে হবে। কেসের নিয়ম কেবল ইংরেজি বর্ণমালার জন্য প্রযোজ্য। যেকোনো মান গ্রহণ করতে যাচাই করবেন না নির্বাচন করুন।';
$ec_lang['lpn_cp_restrict']='এই অক্ষরগুলো সীমাবদ্ধ করুন';
$ec_lang['lpn_cp_restrict_tip']='এই অক্ষরগুলো সীমাবদ্ধ করুন:';
$ec_lang['lpn_cp_allow_tip']='শুধু এই অক্ষরগুলো অনুমোদন করুন:';
$ec_lang['lpn_cp_characters_tip']='"@" মানে যেকোনো অক্ষর; "#" মানে যেকোনো সংখ্যা, আর "-", ".", "," অনুমোদিত হলে সেগুলো আলাদাভাবে তালিকাভুক্ত করতে হবে; এবং যেকোনো ফাঁকা স্থান অন্য অক্ষরগুলোর মাঝখানে থাকতে হবে।';
$ec_lang['lpn_cp_restrict_mode']='অনুমতি দিন অথবা সীমাবদ্ধ করুন';
$ec_lang['lpn_cp_restrict_mode_tip']='Allow or restrict: দেওয়া অক্ষরগুলো হয় একটি মান ব্যবহার করতে পারে এমন একমাত্র অক্ষর, অথবা এটি ব্যবহার করতে পারে না এমন অক্ষর।';
$ec_lang['lpn_cp_restrict_allow']='কেবল এই অক্ষরগুলোর অনুমতি দিন';
$ec_lang['lpn_cp_minlength']='দৈর্ঘ্যের নিম্ন সীমা';
$ec_lang['lpn_cp_minlength_tip']='দৈর্ঘ্যের নিম্ন সীমা: এর চেয়ে ছোট যেকোনো এন্ট্রি চিহ্নিত করা হয়। খালি ও অসম্পূর্ণ এন্ট্রি খুঁজে পেতে এটি ব্যবহার করুন।';
$ec_lang['lpn_cp_length']='দৈর্ঘ্যের ঊর্ধ্ব সীমা';
$ec_lang['lpn_cp_length_tip']='Length upper limit: এর চেয়ে লম্বা যেকোনো এন্ট্রি চিহ্নিত করা হয়।';
$ec_lang['lpn_cp_low']='নিম্ন সীমা';
$ec_lang['lpn_cp_low_tip']='Low limit: এটি আপনার প্রত্যাশিত সবচেয়ে ছোট মান। সংখ্যাগুলো সংখ্যা হিসেবে এবং লেখা অভিধানের ক্রমে তুলনা করা হয়।';
$ec_lang['lpn_cp_high']='ঊর্ধ্ব সীমা';
$ec_lang['lpn_cp_high_tip']='High limit: এটি আপনার প্রত্যাশিত সবচেয়ে বড় মান। সংখ্যাগুলো সংখ্যা হিসেবে এবং লেখা অভিধানের ক্রমে তুলনা করা হয়।';
$ec_lang['lpn_cp_val_none']='যাচাই করবেন না';
// **TWO NUMERIC TYPES, TOLD APART BY THE DECIMAL MARK** (Tom, 2026-09-13, revision 11: *"make
// Number into 'Number .', and add also a 'Number ,'"*). The separator is shown rather than named,
// so the option reads the same in every language this suite ships in.
$ec_lang['lpn_cp_val_number']='সংখ্যা .';
$ec_lang['lpn_cp_val_number_comma']='সংখ্যা ,';
$ec_lang['lpn_cp_val_integer']='পূর্ণ সংখ্যা';
$ec_lang['lpn_cp_val_upper']='সব বড় হাতের অক্ষর';
$ec_lang['lpn_cp_val_camel']='camelCase';
$ec_lang['lpn_cp_val_pascal']='PascalCase';
$ec_lang['lpn_cp_val_snake']='snake_case';
$ec_lang['lpn_cp_val_hyphen']='hyphen-case';
// **A VALUE THAT BREAKS ITS OWN DESIGN IS FLAGGED AND KEPT** (Tom, 2026-09-13). Tightening a limit
// is a way of asking a question about the data, so nothing is ever cleared or refused: the value
// stays exactly as it was typed and says what is wrong with it.
$ec_lang['lpn_cp_flag']='{label}: {reason} মানটি ঠিক যেমন আপনি লিখেছেন তেমনই রাখা হয়।';
$ec_lang['lpn_valwarn_diameter']='পাইপ বা ভালভের ব্যাস সাধারণত {min} থেকে {max} {unit}-এর মধ্যে থাকে। সংখ্যা ও ব্যাসের একক পরীক্ষা করুন।';
$ec_lang['lpn_valwarn_hw']='হেজেন-উইলিয়ামস C সাধারণত {min} থেকে {max}-এর মধ্যে থাকে। এই পরিসরের বাইরের সংখ্যা প্রায়ই অন্য ঘর্ষণ পদ্ধতির জন্য নির্ধারিত রাফনেস।';
$ec_lang['lpn_valwarn_manning']='ম্যানিং n সাধারণত {min} থেকে {max}-এর মধ্যে থাকে। এই পরিসরের বাইরের সংখ্যা প্রায়ই অন্য ঘর্ষণ পদ্ধতির জন্য নির্ধারিত রাফনেস।';
$ec_lang['lpn_valwarn_dw']='ডার্সি-ওয়েইসবাখ রাফনেস সাধারণত 0-এর বেশি এবং সর্বোচ্চ {max} {unit}। এর চেয়ে বড় সংখ্যা প্রায়ই হেজেন-উইলিয়ামস C বা ম্যানিং n।';
$ec_lang['lpn_valwarn_positive']='EPANET এখানে শূন্য বা ঋণাত্মক সংখ্যা গ্রহণ করে না।';
$ec_lang['lpn_valwarn_negative']='EPANET এখানে ঋণাত্মক সংখ্যা গ্রহণ করে না।';
$ec_lang['lpn_valwarn_tank_levels']='EPANET এই ট্যাংক গ্রহণ করে না। সর্বনিম্ন পানির গভীরতা পানির গভীরতার বেশি হওয়া চলবে না, এবং পানির গভীরতা সর্বোচ্চ পানির গভীরতার বেশি হওয়া চলবে না।';
$ec_lang['lpn_cp_bad_number']='এই মানটি এই বৈশিষ্ট্যের জন্য প্রয়োজনীয় একটি সংখ্যা নয়।';
$ec_lang['lpn_cp_bad_integer']='এই মানটি এই বৈশিষ্ট্যের জন্য প্রয়োজনীয় একটি পূর্ণ সংখ্যা নয়।';
$ec_lang['lpn_cp_bad_case']='এই মানটি এই বৈশিষ্ট্যের জন্য প্রয়োজনীয় সব বড় হাতের অক্ষরে নেই।';
$ec_lang['lpn_cp_bad_chars']='এই মানটি এমন একটি অক্ষর ব্যবহার করে যা এই বৈশিষ্ট্য অনুমোদন করে না।';
$ec_lang['lpn_cp_bad_space']='হোয়াইট স্পেস কেবল অন্য অক্ষরগুলোর মাঝখানেই অনুমোদিত।';
$ec_lang['lpn_cp_bad_minlength']='এই মানটি এই বৈশিষ্ট্য অনুমোদন করে তার চেয়ে ছোট।';
$ec_lang['lpn_cp_bad_length']='এই মানটি এই বৈশিষ্ট্য অনুমোদন করে তার চেয়ে লম্বা।';
$ec_lang['lpn_cp_bad_low']='এই মানটি এই বৈশিষ্ট্যের নিম্ন সীমার চেয়ে কম।';
$ec_lang['lpn_cp_bad_high']='এই মানটি এই বৈশিষ্ট্যের ঊর্ধ্ব সীমার চেয়ে বেশি।';
$ec_lang['lpn_cp_key_needed']='এই কাস্টম বৈশিষ্ট্যকে স্পেস ছাড়া একটি Key দিন।';
$ec_lang['lpn_cp_key_taken']='অন্য একটি কাস্টম বৈশিষ্ট্য ইতিমধ্যে সেই Key ব্যবহার করছে।';
// ---- Scenarios (ROADMAP Task 184) ----
// A project holds one drawing and a list of scenarios. Base is the drawing itself; every other
// scenario is nothing but a set of values of its own, laid over Base.
// "Own values", not "overrides": the readout sits in an 11px status strip beside the units, and the
// question it answers is how much of this scenario is its own rather than inherited.
$ec_lang['lpn_scenario_label']='দৃশ্যকল্প';
$ec_lang['lpn_scenario_base']='ভিত্তি';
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
$ec_lang['lpn_scenario_overrides']='নিজস্ব মানের সংখ্যা';
// ROADMAP Task 512. The amber ring was designed, correct, and silent: two independent users read it
// as a stuck highlight they could not turn off. These two strings are the ring's own explanation and
// the readout's, so neither requires clicking the element to find out what is going on.
// {name} is the active scenario's display name -- the ring is a fact about WHICH SCENARIO is
// showing, not a state of the element, and naming the scenario is what makes that recoverable.
$ec_lang['lpn_scenario_mark_tip']='অ্যাম্বার বৃত্তের অর্থ {name} দৃশ্যকল্পে এই উপাদানের একটি নিজস্ব মান আছে।';
$ec_lang['lpn_scenario_mark_inh_tip']='ধূসর ড্যাশ বৃত্তের মানে {name} দৃশ্যকল্প এই উপাদানের একটি নিজস্ব মান তার মূল দৃশ্যকল্প বা বিকল্প থেকে উত্তরাধিকারসূত্রে পায়।';
$ec_lang['lpn_scenario_overrides_tip']='প্রতিটি নিজস্ব মান মানচিত্রে একটি হলুদ বলয় দিয়ে চিহ্নিত। সেগুলো ছাড়া অঙ্কন দেখতে {base} বা অন্য কোনো ভিত্তি দৃশ্যকল্পে যান।';
$ec_lang['lpn_scenario_menu']='দৃশ্যকল্প';
$ec_lang['lpn_scenario_tip']='অঙ্কনটি এখন যে মানগুলো দেখাচ্ছে এবং পাতাটি যে মানগুলো সমাধান করছে, তার সেট। দৃশ্যকল্প পরিবর্তন করতে, অথবা একটি যোগ, নাম পরিবর্তন, বা মুছে ফেলতে ক্লিক করুন।';
$ec_lang['lpn_scenario_new']='নতুন দৃশ্যকল্প…';
$ec_lang['lpn_scenario_new_name']='দৃশ্যকল্প {n}';
$ec_lang['lpn_scenario_prompt_name']='এই দৃশ্যকল্পের নাম';
$ec_lang['lpn_scenario_rename']='দৃশ্যকল্পের নাম পরিবর্তন করুন…';
$ec_lang['lpn_scenario_delete']='দৃশ্যকল্প মুছুন';
$ec_lang['lpn_scenario_delete_ask']='{name} দৃশ্যকল্পটি মুছবেন? অঙ্কন নিজে বদলায় না।';
$ec_lang['lpn_scenario_delete_goes']='এর নিজস্ব মান ({n}টি) এর সাথে মুছে যায়।';
$ec_lang['lpn_scenario_delete_stays']='এটি যে বিকল্পগুলো ব্যবহার করে সেগুলো প্রকল্পে থাকে: {list}।';
$ec_lang['lpn_scenario_delete_has_children']='{name} দৃশ্যকল্পটি মোছা যায় না কারণ এর অধস্তন আছে: {list}। আগে সেগুলো মুছুন, অথবা অন্য একটি মূল দৃশ্যকল্পের অধীনে সরান।';
// Edited by TGH 2026-09-07
// "Base scenario", not bare "Base" -- an ENGLISH fix, so this needs no _syn either. This is the one
// place the polysemy genuinely bites: here the word sits beside a NUMBER, in a field popup with no
// scenario dropdown nearby to frame it, which is exactly the reading that invites "base amount".
// The dropdown keeps the short name (lpn_scenario_base); only the exposed use is disambiguated.
// Same label-versus-sentence distinction that decided the eigenvalue fixes in sprint 316.
$ec_lang['lpn_scenario_deactivated']='{scenario}-এ {id} নেটওয়ার্ক থেকে বাদ দেওয়া হয়েছে। এটি অঙ্কনে এবং অন্য দৃশ্যকল্পগুলোতে থাকে।';
$ec_lang['lpn_scenario_delete_in_base']='অঙ্কন থেকে সরাতে {base} দৃশ্যকল্পে এটি মুছুন।';
$ec_lang['lpn_scenario_only_deleted']='{id} মুছে ফেলা হয়েছে। এটি শুধু {scenario}-এর অংশ ছিল।';
$ec_lang['lpn_scenario_delete_blocked']='{id} মোছা হয়নি, কারণ {link} লিংক এতে শেষ হয়, এবং সেই লিংক {scenario}-এর বাইরেও আছে। দুটোই মুছতে {base} দৃশ্যকল্পে মুছুন।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_scenario_basic']='সাধারণ মোড';
$ec_lang['lpn_scenario_basic_tip']='টিক দেওয়া: বিকল্পগুলো লুকানো ও স্বয়ংক্রিয়, প্রতিটি দৃশ্যকল্প তার নিজস্ব মানগুলোকে নিজের হিসেবে দেখায়, এবং সব নতুন দৃশ্যকল্প ভিত্তি দৃশ্যকল্পের অধস্তন; দৃশ্যকল্প ব্যবস্থাপক দৃশ্যকল্পের একটি তালিকা দেখায়, এবং দৃশ্যকল্প সারণি দেখানো হয় না। টিক সরানো: দৃশ্যকল্প ব্যবস্থাপক তার গাছ দেখায় এবং দৃশ্যকল্প সারণি দেখানো হয়, এবং বিকল্প দৃশ্যকল্পগুলোর মধ্যে ভাগ করা যায়। যে প্রকল্পে দৃশ্যকল্প ও বিকল্পের এমন সম্পর্ক আছে যা সাধারণ মোড দেখাতে পারে না, সেখানে সাধারণ মোড নিষ্ক্রিয় থাকে।';
$ec_lang['lpn_scenario_basic_misfit']='এই প্রকল্পে দৃশ্যকল্প ও বিকল্পের এমন সম্পর্ক আছে যা দৃশ্যকল্পের সাধারণ মোডের সাথে সামঞ্জস্যপূর্ণ নয়, তাই সাধারণ মোড নিষ্ক্রিয়।';
$ec_lang['lpn_scenario_basic_misfit_base']='ভিত্তি দৃশ্যকল্প ভিত্তি ছাড়া অন্য একটি বিকল্প ব্যবহার করে।';
$ec_lang['lpn_scenario_copy']='দৃশ্যকল্প কপি করুন';
$ec_lang['lpn_scenario_copy_tip']='খোলা দৃশ্যকল্প ও তার নিজস্ব মান কপি করে এবং কপিটি খোলে।';
$ec_lang['lpn_scenario_copy_off']='দৃশ্যকল্প কপি করুন সাধারণ মোডে কাজ করে। সাধারণ মোড বন্ধ থাকলে, একটি দৃশ্যকল্প যোগ করুন এবং দৃশ্যকল্প সারণিতে তার বিকল্পগুলো বেছে নিন।';
$ec_lang['lpn_sm_title']='দৃশ্যকল্প ব্যবস্থাপক';
$ec_lang['lpn_sm_menu']='দৃশ্যকল্প ব্যবস্থাপক…';
$ec_lang['lpn_pane_tab_scenarios']='দৃশ্যকল্প';
$ec_lang['lpn_sm_col_parent']='মূল';
$ec_lang['lpn_sm_add_child']='অধস্তন যোগ করুন';
$ec_lang['lpn_sm_add_base']='ভিত্তি যোগ করুন';
$ec_lang['lpn_sm_add_base_tip']='আরেকটি ভিত্তি দৃশ্যকল্প যোগ করুন। এটি ভিত্তির একটি কপি হিসেবে, নিজস্ব বিকল্প নিয়ে শুরু হয়, এবং ভিত্তিতে পরে করা সম্পাদনা একে বদলায় না।';
$ec_lang['lpn_sm_add_base_alt_tip']='আরেকটি ভিত্তি বিকল্প যোগ করুন। এটি এই বিভাগে ভিত্তির মানগুলোর একটি কপি হিসেবে শুরু হয়, এবং ভিত্তিতে পরে করা সম্পাদনা একে বদলায় না।';
$ec_lang['lpn_sm_delete']='নির্বাচিত আইটেম মুছুন। ব্যবহারে থাকা আইটেম মোছা হয় না।';
$ec_lang['lpn_sm_base_kept']='একটি গাছের ভিত্তি মোছা হয় না। ভিত্তি যোগ করুন দিয়ে যোগ করা আরেকটি ভিত্তি কিছু ব্যবহার না করলে মুছে যায়।';
$ec_lang['lpn_sm_rename']='নাম পরিবর্তন';
$ec_lang['lpn_sm_rename_alts_ask']='একই নামের বিকল্পগুলোর নাম পরিবর্তন করবেন?';
$ec_lang['lpn_sm_make_current']='বর্তমান করুন';
// Tips on greyed Scenario manager commands, saying why they are greyed (Perry, 2026-10-11).
$ec_lang['lpn_sm_current_already']='এই দৃশ্যকল্পই ইতিমধ্যে বর্তমান দৃশ্যকল্প।';
$ec_lang['lpn_sm_none_selected']='আগে গাছে একটি আইটেম নির্বাচন করুন।';
$ec_lang['lpn_sm_base_named']='একটি গাছের ভিত্তির নাম বদলানো যায় না।';
$ec_lang['lpn_sm_merge_up']='ওপরে মার্জ করুন';
$ec_lang['lpn_sm_merge_up_tip']='নির্বাচিত বিকল্পের নিজস্ব মানগুলো গাছে তার ওপরের একটি বিকল্পে সরান। নির্বাচিত বিকল্প তখন সেই মানগুলো উত্তরাধিকারসূত্রে পায়।';
$ec_lang['lpn_sm_merge_up_root']='একটি ভিত্তি বিকল্পের ওপরে মার্জ করার মতো কিছু নেই।';
$ec_lang['lpn_sm_merge_none']='{name} বিকল্পের মার্জ করার মতো কোনো নিজস্ব মান নেই।';
$ec_lang['lpn_sm_merge_pick']='{name}-এর নিজস্ব মানগুলো কোন বিকল্পে মার্জ করবেন? তার মূলটি প্রথমে তালিকাভুক্ত।';
$ec_lang['lpn_sm_merge_ask']='{name}-এর নিজস্ব মানগুলো ({n}টি) {target}-এ ওপরে সরাবেন? এরপর এটি সেগুলোর নিজস্ব মান না দিয়ে উত্তরাধিকারসূত্রে পাবে। আপনি এটি পূর্বাবস্থায় ফেরাতে পারেন।';
$ec_lang['lpn_sm_merge_skipped']='{between}ও এই মানগুলোর নিজস্ব মান দেয়। এটি বাদ দেওয়া হয়েছে ও বদলানো হয়নি, তাই {name} সেগুলো {target} থেকে নয়, {between} থেকে পড়বে:';
$ec_lang['lpn_sm_merge_line']='{asset}: {property}';
$ec_lang['lpn_sm_copy_up']='ওপরে কপি করুন';
$ec_lang['lpn_sm_copy_up_tip']='নির্বাচিত বিকল্পের নিজস্ব মানগুলো গাছে তার ওপরের একটি বিকল্পে কপি করুন। নির্বাচিত বিকল্প তার নিজস্ব মান রাখে।';
$ec_lang['lpn_sm_copy_up_root']='একটি ভিত্তি বিকল্পের ওপরে কপি করার মতো কিছু নেই।';
$ec_lang['lpn_sm_copy_none']='{name} বিকল্পের কপি করার মতো কোনো নিজস্ব মান নেই।';
$ec_lang['lpn_sm_copy_pick']='{name}-এর নিজস্ব মানগুলো কোন বিকল্পে কপি করবেন? তার মূলটি প্রথমে তালিকাভুক্ত।';
$ec_lang['lpn_sm_copy_ask']='{name}-এর নিজস্ব মানগুলো ({n}টি) {target}-এ ওপরে কপি করবেন? {name} সেগুলো তার নিজস্ব মান হিসেবে রাখে। আপনি এটি পূর্বাবস্থায় ফেরাতে পারেন।';
$ec_lang['lpn_sm_copy_skipped']='{between}ও এই মানগুলোর নিজস্ব মান দেয়। এটি বাদ দেওয়া হয়েছে ও বদলানো হয়নি, তাই সেগুলোর জন্য এটি তার নিজের মান রাখে:';
$ec_lang['lpn_sm_list_overrides']='নিজস্ব মান ব্যবস্থাপক…';
$ec_lang['lpn_sm_list_overrides_tip']='দৃশ্যকল্পের নিজস্ব মানগুলো বিভাগ অনুযায়ী তালিকাভুক্ত করুন, প্রতিটির সাথে সে যে উত্তরাধিকারসূত্রে পাওয়া মান প্রতিস্থাপন করেছে তা সহ, এবং যেকোনোটি মুছুন।';
$ec_lang['lpn_sm_list_overrides_none']='এই দৃশ্যকল্পের কোনো নিজস্ব মান নেই।';
$ec_lang['lpn_ovl_title']='নিজস্ব মান ব্যবস্থাপক: {name}';
$ec_lang['lpn_ovl_note']='এগুলো সেই মান যা এই দৃশ্যকল্প নিজে তার ব্যবহৃত বিকল্পগুলোতে সেট করে, প্রতিটির সাথে সে যে মান প্রতিস্থাপন করেছে তা সহ। উত্তরাধিকারসূত্রে পাওয়া মান তালিকাভুক্ত বা গোনা হয় না। উত্তরাধিকারসূত্রে পাওয়া মান ফিরিয়ে আনতে একটি নিজস্ব মান মুছুন; পূর্বাবস্থায় ফিরুন তা ফেরায়। মানচিত্রে উপাদানটিতে যেতে একটি ID নির্বাচন করুন।';
$ec_lang['lpn_ovl_clear_selected']='নির্বাচিত নিজস্ব মান মুছুন';
$ec_lang['lpn_ovl_clear_all']='সব নিজস্ব মান মুছুন';
$ec_lang['lpn_ovl_clear_all_ask']='{name}-এর সব নিজস্ব মান ({n}টি) মুছবেন? প্রতিটি মান উত্তরাধিকারসূত্রে পাওয়া মানে ফিরে যায়। পূর্বাবস্থায় ফিরুন তা ফেরায়।';
$ec_lang['lpn_ovl_pick_tip']='নির্বাচিত নিজস্ব মান মুছুন বোতামের জন্য এই নিজস্ব মান নির্বাচন করুন।';
$ec_lang['lpn_ovl_bubble_off']='মানচিত্রে নেই';
$ec_lang['lpn_ovl_bubble_moved']='{quantity}, সরানো বা আকার বদলানো';
$ec_lang['lpn_ovl_group']='{category}: {alternative}';
$ec_lang['lpn_ovl_col_override']='নিজস্ব মান';
$ec_lang['lpn_ovl_col_inherited']='উত্তরাধিকারসূত্রে পাওয়া মান';
$ec_lang['lpn_ovl_col_inherited_tip']='নিজস্ব মান ছাড়া এই দৃশ্যকল্প যে মান পড়ে: বিকল্পের মূলের মান, অথবা ভিত্তির মান।';
$ec_lang['lpn_ovl_same']='(একই)';
$ec_lang['lpn_ovl_same_tip']='উত্তরাধিকারসূত্রে পাওয়া মানের সমান। এটি তবুও একটি নিজস্ব মান, এবং এটি গোনা হয়।';
$ec_lang['lpn_sm_help']='দৃশ্যকল্প ও বিকল্প কীভাবে কাজ করে:\n\nসাধারণ মোডে, বিকল্পগুলো লুকানো ও স্বয়ংক্রিয়, এবং সব নতুন দৃশ্যকল্প ভিত্তি দৃশ্যকল্পের অধস্তন।\n\nসাধারণ মোড বন্ধ থাকলে একটি জটিল উত্তরাধিকার গাছ পাওয়া যায়, এবং বিকল্প দৃশ্যকল্পগুলোর মধ্যে ভাগ করা যায়। কিন্তু একটি নতুন বিকল্প সংযোগ দরকার হলে সম্পাদনার ডিফল্ট আচরণ (ব্যবহারকারীর সক্রিয় ব্যবস্থাপনা না থাকলে) হলো বর্তমান দৃশ্যকল্পের নামে একটি বিকল্প তৈরি করা, যা প্রতিটি দৃশ্যকল্পকে বিকল্পের নিজস্ব একটি সেট দেয়।\n\nবৈশিষ্ট্য ও সেটিংস বিকল্পের বিভাগের অন্তর্গত, যা দৃশ্যকল্প ও বিকল্পের সারণির কলাম হিসেবে এবং দৃশ্যকল্প ব্যবস্থাপকে ব্যবস্থাপনার বিকল্প হিসেবে দেখা যায়।\n\nনিজস্ব মান দৃশ্যকল্পে তৈরি হয়, কিন্তু সেগুলো আসলে দৃশ্যকল্পের সাথে যুক্ত সংশ্লিষ্ট বিকল্পের; তাই একটি দৃশ্যকল্প তার বিকল্পগুলোর একটি জানালার মতো। দৃশ্যকল্পের সাথে বিকল্পের সংযোগ দৃশ্যকল্প ব্যবস্থাপকের দ্বিতীয় প্যানে বা নিচের প্যানের দৃশ্যকল্প সারণিতে পরিচালিত হয়। একটি নতুন দৃশ্যকল্প তৈরি করলে কোনো বিকল্প তৈরি হয় না; নতুন বিকল্প লাগে এমন নিজস্ব মান তৈরি না হওয়া পর্যন্ত নতুন দৃশ্যকল্প তার মূলের বিকল্প ব্যবহার করে। একটি দৃশ্যকল্পে নিজস্ব মান তৈরি হলে সেগুলো দৃশ্যকল্পের জন্য সংশ্লিষ্ট বিকল্পে সংরক্ষিত হয়; দৃশ্যকল্পের সেই বিকল্প না থাকলে দৃশ্যকল্পের নাম ব্যবহার করে একটি নতুন বিকল্প তৈরি হয়।\n\nউদাহরণ: আপনি একটি "Figure: Node and link IDs" দৃশ্যকল্প তৈরি করেন এবং একটি টেক্সট সম্পাদনা করে "Node and Link IDs" লেখেন। দৃশ্যকল্প তৈরির সময় কোনো বিকল্প তৈরি হয় না। কিন্তু টেক্সটটি সংরক্ষণের মুহূর্তে টেক্সট মানের নিজস্ব মান সহ "Figure: Node and link IDs" নামে একটি টেক্সট বিকল্প তৈরি হয়। সাধারণ মোডে আপনি এটি দৃশ্যকল্পেরই একটি সাধারণ নিজস্ব মান হিসেবে দেখেন।\n\nবৈশিষ্ট্য কপি করুন শুধু নিজস্ব মান কপি করে। ভিত্তি ছাড়া যেকোনো দৃশ্যকল্পে, এটি অ্যাসেটের সেই দৃশ্যকল্পে থাকা নিজস্ব মানগুলোই শুধু কপি করে।\n\nদৃশ্যকল্প কীভাবে পরিচালনা করবেন:\n\n- একটি গাছ দেখাতে ওপরের তালিকায় দৃশ্যকল্প বা একটি বিকল্প বিভাগ বেছে নিন।\n\n- অধস্তন যোগ করুন দিয়ে নির্বাচিত আইটেমের একটি অধস্তন তৈরি করুন। ভিত্তি যোগ করুন আরেকটি ভিত্তি যোগ করে, যা ভিত্তি এখন যেমন আছে তার একটি কপি হিসেবে শুরু হয়; ভিত্তিতে পরে করা সম্পাদনা একে বদলায় না। একটি নতুন অধস্তনের নাম তার মূলের নামে হয়; নাম বদলাতে একটি নাম টাইপ করুন। কপি করুন নির্বাচিত বিকল্প কপি করে। ওপরে মার্জ করুন নির্বাচিত বিকল্পের নিজস্ব মানগুলো তার ওপরের নাম দিয়ে বেছে নেওয়া একটি বিকল্পে সরায়, এবং নির্বাচিত বিকল্প তখন সেগুলো উত্তরাধিকারসূত্রে পায়; যে বিকল্প এটি এড়িয়ে যায় সেটিও কোনো মানের নিজস্ব মান দিলে তা আগে জানায়, যা বদলানো হয় না। একটি দৃশ্যকল্প কপি করতে, সাধারণ মোডে, দৃশ্যকল্প মেনুর দৃশ্যকল্প কপি করুন ব্যবহার করুন; এটি দৃশ্যকল্পের নিজস্ব মান, সেগুলো ধারণকারী বিকল্পসহ, কপি করে। ভিত্তি যোগ করুন ও দৃশ্যকল্প কপি করুন প্রতিটি বিকল্প তৈরি করে: ভিত্তি যোগ করুন মান ধারণকারী প্রতিটি বিভাগে নতুন ভিত্তির জন্য একটি ভিত্তি বিকল্প তৈরি করে, এবং দৃশ্যকল্প কপি করুন দৃশ্যকল্পের নিজস্ব মান ধারণকারী প্রতিটি বিকল্পের জন্য কপির নামে একটি নতুন বিকল্প তৈরি করে।\n\n- একটি আইটেমকে আরেকটির ওপর টেনে এনে সেটিকে ওই আইটেমের অধস্তন করুন। একটি দৃশ্যকল্প নতুন মূলে সরালে, যা সে নিজস্বভাবে বদলায়নি তার সবকিছু সেখান থেকে উত্তরাধিকারসূত্রে পায়; যা সে নিজস্বভাবে বদলেছে তা বদলায় না। দুটি আইটেমের মাঝে একটি আইটেম টেনে আনলে সেগুলোর ক্রম বদলায়।\n\n- একটি আইটেম নির্বাচন করতে তাতে ক্লিক করুন। নির্বাচিত আইটেমের নাম বদলাতে F2 চাপুন বা নাম পরিবর্তন বেছে নিন। একটি দৃশ্যকল্পের নাম বদলালে জিজ্ঞাসা করা হয় তার নাম বহনকারী বিকল্পগুলোর নামও বদলাবে কি না; সাধারণ মোডে সেগুলো না জিজ্ঞাসা করেই তার সাথে নাম বদলায়। একটি দৃশ্যকল্পকে বর্তমান করতে তাতে ডাবল-ক্লিক করুন বা Enter চাপুন। একটি আইটেম গুটাতে বা মেলতে তার পাশের তীরে ক্লিক করুন বা Left বা Right চাপুন। বোতামগুলোর একই কমান্ডের জন্য একটি আইটেমে রাইট-ক্লিক করুন।\n\n- নির্বাচিত আইটেম মুছতে Delete চাপুন বা বিয়োগ বোতামে ক্লিক করুন। ব্যবহারে থাকা একটি আইটেম মোছা হয় না, এবং বার্তাটি নাম বলে কে এটি ব্যবহার করে। সাধারণ মোড বন্ধ থাকলে একটি দৃশ্যকল্প মুছলে তার ব্যবহৃত বিকল্পগুলো থেকে যায়। সাধারণ মোড চালু থাকলে একটি দৃশ্যকল্প মুছলে তার প্রতিটি বিকল্প যা অন্য কোনো দৃশ্যকল্প ব্যবহার করে না তাও মুছে যায়।\n\n- একটি দৃশ্যকল্পকে অন্য বিকল্প, ভিত্তিসহ, ব্যবহার করাতে, দৃশ্যকল্প ব্যবস্থাপকের দ্বিতীয় প্যানে বা দৃশ্যকল্প সারণিতে দৃশ্যকল্পের সারিতে সেটি বেছে নিন। একটি ভাগ করা বিকল্পে তৈরি নিজস্ব মান সেটি ব্যবহার করা প্রতিটি দৃশ্যকল্প বদলায়।';
$ec_lang['lpn_sm_delete_alt_ask']='{name} বিকল্পটি মুছবেন?';
$ec_lang['lpn_sm_in_use']='{item}\nমোছা যায় না কারণ এটি ব্যবহার করছে\n{list}';
$ec_lang['lpn_sm_alt_delete_has_children']='{name} বিকল্পটি মোছা যায় না কারণ এর অধস্তন আছে: {list}। আগে সেগুলো মুছুন, অথবা অন্য একটি মূলের অধীনে সরান।';
$ec_lang['lpn_sm_item_scenario']='দৃশ্যকল্প {name}';
$ec_lang['lpn_sm_item_alternative']='বিকল্প {name}';
$ec_lang['lpn_sm_name_taken']='{name} নামটি এই গাছে ইতিমধ্যে ব্যবহৃত।';
$ec_lang['lpn_sm_cycle']='{name}-কে তার নিজের কোনো অধস্তনের অধীনে সরানো যায় না।';
$ec_lang['lpn_sm_used_by']='ব্যবহার করছে এমন দৃশ্যকল্প: {n}';
$ec_lang['lpn_sm_used_by_tip']='ব্যবহার করছে: {list}';
$ec_lang['lpn_sm_used_by_none']='কোনো দৃশ্যকল্প ব্যবহার করছে না';
$ec_lang['lpn_sm_tree_all']='সব';
$ec_lang['lpn_sm_tree_unused']='সব অব্যবহৃত';
$ec_lang['lpn_sm_unused_none']='কিছু নেই';
$ec_lang['lpn_sm_all_row_tip']='এটি তার বিভাগের গাছে খুলতে ডাবল-ক্লিক করুন।';
$ec_lang['lpn_sm_compare_tip']='দৃশ্যকল্প তুলনায় অন্তর্ভুক্ত করুন';
$ec_lang['lpn_sm_inherited']='উত্তরাধিকারসূত্রে পাওয়া';
$ec_lang['lpn_sm_shared_note']='ভাগ করা হয়েছে: {list}';
$ec_lang['lpn_scncmp_none_checked']='তুলনার জন্য কোনো দৃশ্যকল্পে টিক দেওয়া নেই। দৃশ্যকল্প ব্যবস্থাপকে দৃশ্যকল্পে টিক দিন।';
$ec_lang['lpn_time_scn_overrides']='দৃশ্যকল্পের নিজস্ব মান:';
$ec_lang['lpn_settings_table_major']='প্রধান শিরোনাম';
$ec_lang['lpn_settings_table_minor']='উপশিরোনাম';
$ec_lang['lpn_settings_table_category']='বিভাগ';
// The Settings table's third heading level, between Minor heading and Setting: the label field, coloured
// field, asset or custom property a group of settings belongs to (Tom, 2026-10-07: "We could call it
// 'Owner'.").
$ec_lang['lpn_settings_table_owner']='মালিক';
$ec_lang['lpn_settings_table_setting']='সেটিং';
$ec_lang['lpn_settings_table_yes']='হ্যাঁ';
$ec_lang['lpn_settings_table_no']='না';
$ec_lang['lpn_settings_row_of']='{setting}, {member}';
$ec_lang['lpn_settings_row_labels_field']='{labels}: {field}';
$ec_lang['lpn_settings_row_labels_part']='{labels}: {field}, {part}';
$ec_lang['lpn_settings_row_labels_customer']='গ্রাহক লেবেল';
$ec_lang['lpn_settings_row_label_before']='আগের লেখা';
$ec_lang['lpn_settings_row_label_after']='পরের লেখা';
// A label field's settings, named in the Setting column with the field itself in the Owner column
// (Tom, 2026-10-07: "Symbology.Node labels.ID.Is Active", "Show order", "Drop order"). Whether the
// value appears on the label at all; where it sits on the label (1 first); which value is given up
// first when labels crowd (1 first).
$ec_lang['lpn_settings_row_label_on']='সক্রিয়';
$ec_lang['lpn_settings_row_label_show']='দেখানোর ক্রম';
$ec_lang['lpn_settings_row_label_drop']='বাদ দেওয়ার ক্রম';
// The Setting column of an ID prefix row; the asset it applies to is in the Owner column.
$ec_lang['lpn_settings_row_id_prefix']='ID উপসর্গ';
$ec_lang['lpn_settings_row_symbol_cap_multiple']='বৃহত্তম প্রতীক, একটি সাধারণ পাইপ দৈর্ঘ্যের গুণিতক হিসেবে';
$ec_lang['lpn_settings_row_symbol_cap_percentile']='সাধারণ পাইপ দৈর্ঘ্য, সব পাইপ দৈর্ঘ্যের পার্সেন্টাইল হিসেবে';
$ec_lang['lpn_settings_row_contour_labels']='কনটুর লেবেল';
$ec_lang['lpn_settings_row_check_freq']='অবস্থা পরীক্ষার ফ্রিকোয়েন্সি';
$ec_lang['lpn_settings_row_max_check']='সর্বোচ্চ অবস্থা পরীক্ষা';
$ec_lang['lpn_settings_row_status_report']='অবস্থা প্রতিবেদন';
$ec_lang['lpn_settings_row_pda_src']='ফাইলে জানানো চাপ-চালিত বিকল্প';
$ec_lang['lpn_settings_row_quality_option']='ফাইলে জানানো গুণমান বিকল্প';
$ec_lang['lpn_settings_row_tolerance']='নির্ভুলতা (পুরোনো প্রকল্প)';
$ec_lang['lpn_settings_row_emitter_exponent_old']='এমিটার সূচক (পুরোনো প্রকল্প)';
$ec_lang['lpn_settings_row_elev_source_old']='উচ্চতার উৎস (পুরোনো প্রকল্প)';
$ec_lang['lpn_settings_row_basemap']='বেসম্যাপ';
$ec_lang['lpn_settings_row_basemap_last']='যে বেসম্যাপে ফিরবে';
$ec_lang['lpn_settings_row_customer_max_width']='মানচিত্রের এই প্রস্থ বা তার কম জুম করা থাকলে গ্রাহক লেবেল দেখান';
$ec_lang['lpn_settings_row_quality_step']='গুণমান টাইম স্টেপ';
$ec_lang['lpn_settings_row_view']='মানচিত্রের দৃশ্য (কেন্দ্র ও স্কেল)';
$ec_lang['lpn_settings_row_bubbles']='মানচিত্রে সময় সিরিজ গ্রাফ';
$ec_lang['lpn_settings_row_contour_fill']='কনটুর ভরাট';
$ec_lang['lpn_settings_row_contour_opacity']='কনটুর ভরাটের অস্বচ্ছতা';
$ec_lang['lpn_settings_row_contour_interval']='কনটুর ব্যবধান';
$ec_lang['lpn_settings_row_contour_buffer']='কনটুর বাফার';
$ec_lang['lpn_settings_row_contour_terrain']='Mapbox DEM থেকে নোডগুলোর মধ্যবর্তী ভূমির কনটুর';
$ec_lang['lpn_settings_row_new_asset']='নতুন উপাদান: {setting}';
$ec_lang['lpn_settings_row_default']='{value} (ডিফল্ট)';
$ec_lang['lpn_settings_row_view_value']='কেন্দ্র {x}, {y}; স্কেল {s}';
$ec_lang['lpn_settings_held_in']='{scenario}-এ নিজস্ব মান।';
$ec_lang['lpn_settings_view_center']='মানচিত্রের কেন্দ্র';
$ec_lang['lpn_settings_view_scale']='মানচিত্রের স্কেল';
$ec_lang['lpn_settings_view_scale_tip']='মানচিত্রের কেন্দ্রে স্কেল, 1:N হিসেবে। সেই স্কেলে জুম করতে 1:2000 টাইপ করুন, অথবা শুধু 2000।';
$ec_lang['lpn_settings_view_top_left']='ওপরের বাঁ কোণ';
$ec_lang['lpn_settings_view_bottom_right']='নিচের ডান কোণ';
$ec_lang['lpn_settings_view_save']='এই দৃশ্য এই দৃশ্যকল্পে সংরক্ষণ করুন';
$ec_lang['lpn_settings_view_save_tip']='এই মানচিত্র কেন্দ্র ও স্কেল খোলা দৃশ্যকল্পে সংরক্ষণ করে, যাতে সেই দৃশ্যকল্প খুললে মানচিত্র এখানে সরে আসে। পরে মানচিত্র সরালে আপনি এটি আবার না চাপা পর্যন্ত কিছুই বদলায় না। আবার {base} দৃশ্য অনুসরণ করতে নিজস্ব মান মুছুন।';
$ec_lang['lpn_settings_row_basemap_osm']='রাস্তার মানচিত্র';
$ec_lang['lpn_settings_row_basemap_satellite']='স্যাটেলাইট চিত্র';
$ec_lang['lpn_settings_row_basemap_topo']='টোপো মানচিত্র';
$ec_lang['lpn_settings_units_one_project']='একক প্রতিটি দৃশ্যকল্পে একই।';
$ec_lang['lpn_settings_restore_base_only']='ডিফল্ট পুনরুদ্ধার করতে ভিত্তিতে যান।';
$ec_lang['lpn_alt_cat_physical']='ভৌত';
$ec_lang['lpn_alt_cat_demand']='চাহিদা';
$ec_lang['lpn_alt_cat_topology']='সক্রিয় টপোলজি';
$ec_lang['lpn_alt_cat_topology_tip']='উপাদান সক্রিয়করণ';
$ec_lang['lpn_alt_cat_initial']='প্রাথমিক সেটিংস';
$ec_lang['lpn_alt_cat_constituent']='উপাদান-পদার্থ';
$ec_lang['lpn_alt_cat_fireflow']='অগ্নিনির্বাপণ প্রবাহ';
$ec_lang['lpn_alt_cat_energy']='শক্তি খরচ';
$ec_lang['lpn_alt_cat_text']='টেক্সট';
$ec_lang['lpn_alt_cat_presentation']='উপস্থাপনা';
// Edited by TGH 2026-09-07
// Task 721: the scenarios every new project starts with. Keep the leading number: the list sorts
// by name, and the numbers hold Tom's order in every language.
$ec_lang['lpn_scenario_preset_flow_static']='1. প্রবাহ পরীক্ষা: স্থির';
$ec_lang['lpn_scenario_preset_flow_static_tip']='শূন্য প্রবাহে একটি ডিজাইন নেটওয়ার্কের জন্য প্রবাহ পরীক্ষার ক্যালিব্রেশন। এই দৃশ্যকল্পে সব সংযোগস্থলের চাহিদা ০ সেট করুন।';
$ec_lang['lpn_scenario_preset_flow_mid']='2. প্রবাহ পরীক্ষা: মধ্য';
$ec_lang['lpn_scenario_preset_flow_mid_tip']='প্রথম প্রতিবেদিত প্রবাহে একটি ডিজাইন নেটওয়ার্কের জন্য প্রবাহ পরীক্ষার ক্যালিব্রেশন। এই দৃশ্যকল্পে প্রবাহিত সংযোগস্থলের চাহিদা পরিমাপ করা প্রথম প্রবাহে এবং অন্য সব সংযোগস্থলের চাহিদা ০ সেট করুন।';
$ec_lang['lpn_scenario_preset_flow_max']='3. প্রবাহ পরীক্ষা: সর্বোচ্চ';
$ec_lang['lpn_scenario_preset_flow_max_tip']='প্রতিবেদিত সর্বোচ্চ প্রবাহে একটি ডিজাইন নেটওয়ার্কের জন্য প্রবাহ পরীক্ষার ক্যালিব্রেশন। এই দৃশ্যকল্পে প্রবাহিত সংযোগস্থলের চাহিদা পরিমাপ করা সর্বোচ্চ প্রবাহে এবং অন্য সব সংযোগস্থলের চাহিদা ০ সেট করুন।';
$ec_lang['lpn_scenario_preset_average_day']='4. গড় দিন';
$ec_lang['lpn_scenario_preset_average_day_tip']='চাহিদা গুণক ১: প্রতিটি চাহিদা যেমন লেখা হয়েছে তেমনই, যা গড় দিনের চাহিদা বলে ধরা হয়।';
$ec_lang['lpn_scenario_preset_max_day']='5. সর্বোচ্চ দিন';
$ec_lang['lpn_scenario_preset_mult_tip']='চাহিদা গুণক {mult} গুণ গড় দিন, একটি স্থানধারক মান। বেশিরভাগ সিস্টেম {lo} থেকে {hi}-এর মধ্যে পড়ে (National Research Council, 2006)। মডেল করা সিস্টেমের মান সেটিংস, হিসাব, হাইড্রোলিক্স, চাহিদা গুণকে নির্ধারণ করুন।';
$ec_lang['lpn_scenario_preset_peak_hour']='6. পিক ঘণ্টা';
$ec_lang['lpn_delete_drops_overrides']='এই উপাদানটি মুছলে এর দৃশ্যকল্প নিজস্ব মানও ({n}) মুছে যায়। চালিয়ে যাবেন?';
$ec_lang['lpn_push_base_only']='এই কাজটি অঙ্কনটিকেই পরিবর্তন করে, তাই এটি শুধুমাত্র {base}-এ করা যায়। {base}-এ যান এবং আবার চেষ্টা করুন।';
$ec_lang['lpn_field_active']='সক্রিয়?';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_active_tip']='উপাদানটি অঙ্কনে রেখে নেটওয়ার্কের বাইরে রাখতে এই বাক্সের টিক তুলে দিন: এটি ধূসর রঙে আঁকা হয় এবং সমাধানকারী এটি উপেক্ষা করে। একটি দৃশ্যকল্পে এভাবেই একটি পাইপ সক্রিয় বা নিষ্ক্রিয় করা হয়।';
// ---- Task 412: a Base-wide property SAYS it is Base-wide ----
// Shown only inside a scenario, on the rows that have no "Only in this scenario" box, so the two
// states are read the same way. Before this, a Base-wide row was announced by an ABSENCE, and an
// absence cannot be told from an oversight (Tom, 2026-08-17: "How do they know, other than trial
// and error, that position applies to all?"). Static text, never a permanently-unticked box.
// Carries the sentence Task 338 owes: the drawing belongs to the network, not to the scenario.
// A scenario is a set of water values; two scenarios of one network must look the same, or you
// cannot compare them.
$ec_lang['lpn_settings_emitter_exponent']='এমিটার সূচক';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_emitter_exponent_tip']='স্প্রিংকলার ও ফুটোর জন্য EPANET-এর এমিটার সমীকরণের সূচক: প্রবাহ = সহগ x চাপ এই সূচকে উন্নীত। এটি শুধু এমিটার সহগযুক্ত নোডের ফলাফলে প্রভাব ফেলে।';
// The Settings panel's Computation section (Tom, 2026-08-10). "Computation", not "Solver": what the
// two rows under it decide is the arithmetic the user gets, and "solver" names the internals.
$ec_lang['lpn_elev_dem_sample']='DEM পড়ুন';
$ec_lang['lpn_elev_dem_sample_tip']='এই নোডে DEM-এর উচ্চতা পড়ে নিচে দেখান। উচ্চতা বাক্সে কিছুই বদলায় না। DEM-এর অনুভূমিক রেজল্যুশন পৃথিবীর বেশিরভাগ জায়গায় প্রায় 30 মিটার, এবং ভালো তথ্য থাকা জায়গায় আরও সূক্ষ্ম।';
$ec_lang['lpn_elev_dem_use']='DEM ব্যবহার করুন';
$ec_lang['lpn_elev_dem_use_tip']='এই নোডে DEM-এর উচ্চতা ওপরের উচ্চতা বাক্সে বসান, সেখানে যা আছে তা প্রতিস্থাপন করে। DEM এখনও পড়া না হয়ে থাকলে প্রথমে তা পড়া হয়। একবার পূর্বাবস্থায় ফিরলে তা ফিরে আসে।';
$ec_lang['lpn_elev_dem_none']='এই নোডের জন্য DEM-এ কোনো উচ্চতা নেই।';
$ec_lang['lpn_elev_dem_said']='Mapbox DEM উচ্চতা: {v} {u}।';
$ec_lang['lpn_settings_elev_source']='উচ্চতার উৎস';
$ec_lang['lpn_settings_elev_source_tip']='2026 সালে Mapbox DEM-এর নির্ভুলতা, প্রথমে অনুভূমিক তারপর উল্লম্ব: যুক্তরাষ্ট্রে 1–10 মিটার ও 1 মিটারের কম, ইউরোপ ও জাপানে 2–10 মিটার ও 1–3 মিটার, বিশ্বব্যাপী 30 মিটার ও 10–16 মিটার, এবং মেরু অঞ্চলে 90 মিটার ও 16 মিটারের বেশি।';
$ec_lang['lpn_settings_elev_source_typed']='লেখা মান';
$ec_lang['lpn_settings_elev_source_dem']='Mapbox DEM ডেটা';
$ec_lang['lpn_settings_accuracy']='নির্ভুলতা';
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
$ec_lang['lpn_settings_default_is']='ডিফল্ট হলো {n}।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_accuracy_tip']='থামার আগে সমাধানকারীকে যে কনভার্জেন্স সীমায় পৌঁছাতে হবে, যা এক ট্রায়াল থেকে পরের ট্রায়ালে প্রবাহের মোট পরিবর্তনকে লিংকগুলোর মোট প্রবাহ দিয়ে ভাগ করে মাপা হয়। ছোট সংখ্যা বেশি নির্ভুল এবং বেশি সময় নেয়।';
$ec_lang['lpn_settings_specific_gravity']='আপেক্ষিক ঘনত্ব';
// **THE PASHTO COLLISION THIS ANSWERS IS REAL AND IS INSIDE PASHTO** (sprint 584-wave1). ps renders
// this key with the word غلظت, which carries BOTH viscosity/thickness AND concentration -- so it
// collided with the word the same sprint used for lpn_result_concentration, on the same screen.
// Tom approved a synonym on 2026-09-06. **HIS FIRST WORDING WAS 'Relative rate of diffusion' and it
// is NOT what shipped**: that is diffusivity, and this key is viscosity. He was given a friction
// entry that quoted a translator's mistaken description of the key without anyone checking it
// against this file -- so the note below says what the number IS and what it is NOT, because two
// separate readers have now reached for a transport coefficient on a fluid property.
$ec_lang['lpn_settings_trials']='সর্বোচ্চ ট্রায়াল';
$ec_lang['lpn_settings_trials_tip']='কনভার্জ করে না এমন নেটওয়ার্কে সমাধানকারী থামার আগে ট্রায়ালের সর্বোচ্চ সংখ্যা।';
// **THE REST OF EPANET'S HYDRAULIC OPTIONS GET A ROW EACH** (Tom, 2026-08-29: *"every setting from
// EPANET must be added and implemented unless research says otherwise"*). Written in OUR words and
// not EPANET's -- there is no "Unbalanced" or "DampLimit" on the page, because a name only a person
// who already reads .inp files can parse teaches nobody anything.
//
// **EACH TIP SAYS WHICH SOLVER READS THE BOX, AND THAT IS THE LOAD-BEARING SENTENCE.** These five
// act inside EPANET's iteration and the built-in solver has no equivalent term, so a user who does
// not know which engine is answering cannot tell a control that did nothing from a setting that had
// no effect. Saying it in the tip is cheaper than a second Settings section, and honest.
$ec_lang['lpn_settings_unbalanced']='কনভার্জ না হলে';
$ec_lang['lpn_settings_unbalanced_tip']='যে নেটওয়ার্ক তার ট্রায়াল শেষ করেও কনভার্জ করেনি তার জন্য ক্রিয়া। অতিরিক্ত ট্রায়াল অনুমোদন করলে প্রায়ই কনভার্জেন্স পাওয়া যায়। থামালে শেষ ট্রায়ালটি যেমন আছে তেমন প্রতিবেদন করা হয়, যা কোনো সমাধান নয়।';
$ec_lang['lpn_settings_unbalanced_continue']='অতিরিক্ত ট্রায়ালের অনুমতি দিন';
$ec_lang['lpn_settings_unbalanced_stop']='থামুন এবং শেষ ট্রায়াল প্রতিবেদন করুন';
$ec_lang['lpn_settings_unbalanced_trials']='প্রতিবেদনের আগে অতিরিক্ত ট্রায়াল';
$ec_lang['lpn_settings_unbalanced_trials_tip']='ওপরের সর্বোচ্চ সংখ্যা শেষ হওয়ার পর, শেষ ট্রায়াল প্রতিবেদন করার আগে আর কতগুলো ট্রায়াল অনুমোদিত।';
$ec_lang['lpn_settings_head_error']='হেড ত্রুটির সীমা';
$ec_lang['lpn_settings_head_error_tip']='থামার আগে সমাধানকারীকে যে অতিরিক্ত পরীক্ষা পাস করতে হবে: যেকোনো একটি পাইপে অবশিষ্ট সবচেয়ে বড় হেড ত্রুটি। শূন্যের অর্থ এই পরীক্ষাটি প্রয়োগ করবেন না। শুধুমাত্র EPANET সমাধানকারী এই বাক্সটি পড়ে।';
$ec_lang['lpn_settings_flow_change']='প্রবাহ পরিবর্তনের সীমা';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_flow_change_tip']='থামার আগে সমাধানকারীকে যে অতিরিক্ত পরীক্ষা পাস করতে হবে: এক ট্রায়াল থেকে পরের ট্রায়ালে যেকোনো একটি পাইপের প্রবাহে সর্বোচ্চ পরিবর্তন। শূন্যের অর্থ এই পরীক্ষাটি প্রয়োগ করবেন না। শুধুমাত্র EPANET সমাধানকারী এই বাক্সটি পড়ে।';
$ec_lang['lpn_settings_damp_limit']='ড্যাম্পিং শুরু হয়';
$ec_lang['lpn_settings_damp_limit_tip']='যে নির্ভুলতায় সমাধানকারী ছোট ধাপ নেওয়া শুরু করে, যা একটি দোদুল্যমান নেটওয়ার্ককে কনভার্জ হতে সাহায্য করতে পারে। শূন্যের অর্থ সমাধানকারী কখনো ড্যাম্প করে না। শুধুমাত্র EPANET সমাধানকারী এই বাক্সটি পড়ে।';
$ec_lang['lpn_settings_option_unset']='উল্লেখ নেই';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_demand_multiplier_tip']='নেটওয়ার্কের প্রতিটি চাহিদায় একসাথে প্রয়োগ করা একটি একক গুণক। প্রতিটি দৃশ্যকল্পের আলাদা মান থাকতে পারে, তাই শুধু এই সেটিং বদলে গড় দিন, সর্বোচ্চ দিন বা সর্বোচ্চ ঘণ্টা তৈরি করা যায়।';
$ec_lang['lpn_settings_engine_native']='সম্ভব হলে বিল্ট-ইন সমাধানকারী ব্যবহার করুন';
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
$ec_lang['lpn_settings_engine_native_tip']='বিল্ট-ইন সমাধানকারী ব্যবহার করতে এটি বেছে নিন। অন্যথায় US EPA-এর EPANET সমাধানকারী ব্যবহৃত হয়। এই পেজ যত নেটওয়ার্ক তৈরি করে, বিল্ট-ইন সমাধানকারী প্রতিটি চালায়, বর্ধিত সময়কাল সিমুলেশন ও EPANET-MSX বিশ্লেষণসহ, এবং স্ট্যাটাস বার জানায় কোন সমাধানকারী ব্যবহৃত হয়েছে। EPANET যে ইনপুট গ্রহণ করে না, বিল্ট-ইন সমাধানকারীও তা গ্রহণ করে না, এবং স্ট্যাটাস বার তা জানায়। EPANET সমাধানকারী প্রথমবার ব্যবহারের সময় প্রায় 650 KB ডাউনলোড হয় এবং তারপর এই ডিভাইসে রাখা হয়।';
$ec_lang['lpn_engine_loading']='EPANET সমাধানকারী লোড হচ্ছে…';
$ec_lang['lpn_engine_failed']='EPANET সমাধানকারী লোড করা যায়নি। এর পরিবর্তে বিল্ট-ইন সমাধানকারী দেখানো হচ্ছে।';
$ec_lang['lpn_engine_failed_why']='{reason} এর পরিবর্তে বিল্ট-ইন সমাধানকারী দেখানো হচ্ছে।';
// Said out loud, never silently: the user picked the built-in solver and this network was sent to
// the EPANET solver anyway, because it holds a valve the built-in solver does not calculate. The
// setting is not changed, so removing the valve puts the page straight back on the chosen engine.
$ec_lang['lpn_unit_unknown']='এই অঙ্কনে এমন একটি একক উল্লেখ আছে যা এই পেজ সমর্থন করে না: {unit}। সব মান যেমন আমদানি করা হয়েছে ঠিক তেমন রাখা ও দেখানো হয়েছে, এবং কিছুই বদলানো হয়নি। একক সমর্থিত না হওয়া পর্যন্ত কিছু হিসাব করা যায় না, কারণ এর রূপান্তর গুণক জানা নেই।';
$ec_lang['lpn_engine_manning_note']='দ্রষ্টব্য: ম্যানিং রাফনেসের ক্ষেত্রে EPANET ম্যানিং সমীকরণের ধ্রুবকটি রাউন্ড করে, তাই হেড ক্ষতি সঠিক রূপের চেয়ে প্রায় 0.6% কম হয়।';
// ---- EPANET said no (ROADMAP Task 471) -------------------------------------------------------
// Three sentences for three different facts, on the model of lpn_unit_unknown: what would not
// happen, what the solver itself objected to, and where the numbers on screen actually came from.
// A user told only the first goes looking for a broken pipe; a user told none of them -- which is
// what shipped until now -- reads our own solver's answer as EPANET's.
$ec_lang['lpn_engine_refused']='EPANET সমাধানকারী এই নেটওয়ার্কটি প্রত্যাখ্যান করেছে, তাই রান শুরু হয়নি।';
// {message} is EPANET's own text and is NOT translated: it names what the solver choked on, which
// is the only part a user can act on, and nothing of ours could reconstruct it.
$ec_lang['lpn_engine_refused_why']='EPANET সমাধানকারীর বার্তা: {message}';
$ec_lang['lpn_engine_refused_fallback']='স্ক্রিনে দেখানো সংখ্যাগুলো এসেছে বিল্ট-ইন সমাধানকারী থেকে।';
// A run EPANET started and could not finish, for example when a tank empties and the junctions it
// fed have no other source (Error 110). {time} is the run time it stopped at, H:MM.
$ec_lang['lpn_time_run_stopped']='{time}-এ EPANET রান ব্যর্থ হয়েছে, তাই এর কোনো ফলাফল নেই। রান প্রতিবেদন কারণটি জানায়।';
$ec_lang['lpn_time_stat_stopped']='{statistic} দেখানো হয়নি: রান সময়কালের শেষের আগেই থেমে গেছে।';
$ec_lang['lpn_time_stopped_no_quality']='পানির গুণমানের কোনো ফলাফল হিসাব করা হয়নি, কারণ গুণমান বিশ্লেষণ হাইড্রোলিক রান শেষ হওয়ার পরে শুরু হয়।';
$ec_lang['lpn_energy_stopped']='EPANET রান সময়কালের শেষের আগেই থেমে গেছে, তাই পাম্পের শক্তির কোনো ফলাফল হিসাব করা হয়নি।';
$ec_lang['lpn_time_run_stopped_kept']='{time}-এ EPANET রান থেমে গেছে। ফলাফল {solved} পর্যন্ত দেখানো হয়েছে, যা এটি সমাধান করা শেষ সময়কাল, এবং এর পরে কিছুই দেখানো হয় না। রান প্রতিবেদন কারণটি জানায়।';
// Why a stopped run stopped, read from EPANET's own run report (R-402). {link} is the link EPANET
// had just closed, {tank} the tank at one end of it, {nodes} the ids of the nodes EPANET then could
// not solve for, comma-separated. Follows lpn_time_run_stopped or lpn_time_run_stopped_kept.
$ec_lang['lpn_time_run_cut_off']='EPANET {link} বন্ধ করেছিল এবং তারপর {nodes}-এর জন্য সমাধান করতে পারেনি।';
$ec_lang['lpn_time_run_cut_off_full']='ট্যাংক {tank} পূর্ণ ছিল, তাই EPANET তাতে পানি ঢোকা ঠেকাতে {link} বন্ধ করেছিল, এবং তারপর {nodes}-এর জন্য সমাধান করতে পারেনি। পূর্ণ ট্যাংক থেকে কোনো পানি বেরোয় না এমন হলে, যেমন প্রতিটি চাহিদা শূন্য হলে, এটি হতে পারে। শূন্যের সামান্য বেশি একটি চাহিদা, অথবা সর্বোচ্চের সামান্য নিচে একটি ট্যাংক স্তর, এটি এড়ায়।';
$ec_lang['lpn_time_run_cut_off_empty']='ট্যাংক {tank} খালি ছিল, তাই EPANET তা আর খালি হওয়া ঠেকাতে {link} বন্ধ করেছিল, এবং তারপর {nodes}-এর জন্য সমাধান করতে পারেনি।';
// The run's own version of that last sentence: a period run has a moment and a tank level to name,
// and a one-moment solve does not, which is where the shared label stops.
$ec_lang['lpn_time_run_fell_back']='স্ক্রিনে দেখানো সংখ্যাগুলো এসেছে বিল্ট-ইন সমাধানকারী থেকে। এটি একবারে একটি মুহূর্ত সমাধান করে, তাই এটি কেবল {time}-এর নেটওয়ার্ক, প্রতিটি ট্যাংক তার প্রাথমিক স্তরে।';
// ---- controls we could not use (ROADMAP Task 466) ---------------------------------------------
// A control naming an element that is no longer drawn has to be left out -- EPANET rejects the
// whole network over one of them -- and {ids} names which, because "a control was ignored" with
// nothing to point at leaves the user reading every sentence they ever wrote.
// Edited by TGH 2026-09-07
$ec_lang['lpn_control_dangling_note']='এই নিয়ন্ত্রণগুলো এমন একটি উপাদানের নাম বলে যা আর এই প্রকল্পে নেই, তাই সেগুলো বাদ দেওয়া হয়েছে: {ids}';
$ec_lang['lpn_control_unreadable_note']='এই নিয়ন্ত্রণগুলো পড়া যায়নি, তাই সেগুলো বাদ দেওয়া হয়েছে: {ids}';
$ec_lang['lpn_control_inactive_note']='এই নিয়ন্ত্রণগুলো এমন একটি উপাদানকে উল্লেখ করে যা এই দৃশ্যকল্পে নিষ্ক্রিয়, তাই এর রানে সেগুলো উপেক্ষিত হয়: {ids}';
$ec_lang['lpn_rule_inactive_note']='এই নিয়মগুলো এমন একটি উপাদানকে উল্লেখ করে যা এই দৃশ্যকল্পে নিষ্ক্রিয়, তাই এর রানে সেগুলো উপেক্ষিত হয়: {ids}';
$ec_lang['lpn_rule_dangling_note']='এই নিয়মগুলো এমন একটি উপাদানের কথা বলে যা আর এই প্রকল্পে নেই, তাই এই চালানোয় সেগুলো উপেক্ষা করা হয়েছে: {ids}';
$ec_lang['lpn_rule_unreadable_note']='এই নিয়মগুলো পড়া যায়নি, তাই এই চালানোয় সেগুলো উপেক্ষা করা হয়েছে: {ids}';
$ec_lang['lpn_settings_text_size']='টেক্সটের আকার (পিক্সেল)';
// Symbols (node circles, pipe width, flow arrows, vertex handles) are sized as a MULTIPLE of the
// text size rather than in their own units (Tom, 2026-07-30), so one number changes how big
// everything on the map is and symbols follow the text into map-vs-screen units automatically.
$ec_lang['lpn_settings_symbol_size']='প্রতীকের আকার (পিক্সেল)';
$ec_lang['lpn_settings_link_width']='লিংক রেখার প্রস্থ (পিক্সেল)';
// Task 549: turning the flow arrows off. "Flow direction" is the profession's own phrase and
// EPANET's own display option, so it is named rather than explained; the tip carries the two things
// the label cannot say, which are that the arrows only appear once there are results and that the
// setting travels with the project.
$ec_lang['lpn_settings_show_arrows']='প্রবাহ দিকের তীর';
$ec_lang['lpn_settings_show_arrows_tip']='প্রতিটি পাইপে একটি তীর আঁকুন যা দেখায় পানি কোন দিকে চলছে। তীরগুলো রানের পর দেখা যায়, এবং বন্ধ করলে ফলাফল অপরিবর্তিত থাকে।';
$ec_lang['lpn_settings_align_labels']='লিংক লেবেল লিংকের সাথে সারিবদ্ধ করুন';
$ec_lang['lpn_settings_readability_bias']='একটি লেবেল উল্টে দেওয়ার আগে উলম্ব থেকে বামে কত ডিগ্রি';
$ec_lang['lpn_settings_readability_bias_tip']='একটি লেবেল উলম্ব থেকে এই সংখ্যক ডিগ্রির বেশি বামে হেলে গেলে তা সোজা রাখতে উল্টে দেয়।';
$ec_lang['lpn_settings_mask_labels']='লেবেলের পেছনে নিরেট পটভূমি';
$ec_lang['lpn_settings_text_halo']='টেক্সটের রূপরেখার প্রস্থ (টেক্সটের আকারের শতাংশ)';
$ec_lang['lpn_settings_text_halo_tip']='মানচিত্রের টেক্সটের পিছনের নিরেট রূপরেখার প্রস্থ, টেক্সটের আকারের শতাংশ হিসেবে। লেবেলের পিছনে নিরেট পটভূমি চালু থাকলে প্রযোজ্য।';
// Task 408: dragging a label away from its node draws a leader line, and this pulls that line onto
// a round angle when the drag comes close to one. The values are numbers and the degree sign, which
// need no translation; "Off" borrows lpn_settings_legend_off, the same word for the same idea.
// **NOT "snap to grid"** -- nothing here snaps to a grid of positions, and a reader who has used a
// drawing program would expect exactly that from those words.
$ec_lang['lpn_settings_leader_snap']='লিডার রেখা নির্ধারিত কোণে স্ন্যাপ করুন';
// Edited by TGH 2026-09-07
// **THE LABELING THRESHOLD** (Tasks 669 and 705). The row's name is Tom's own wording from the
// Task 705 restorations. Its capture button reuses lpn_settings_label_use_view, the customer
// row's key, because it is the same button doing the same thing. The placeholder is the only place
// on screen that says what a blank box means. The length unit is shown beside the box at run time.
$ec_lang['lpn_settings_label_max_width']='মানচিত্রের প্রস্থ এই বা এর কম হলে লেবেল দেখান';
// **NO LONGER SAYS ANYTHING ABOUT SYMBOL SIZE** (Task 705, Tom, 2026-09-22: *"I'd prefer not to have
// two rules"*, removing the "piggyback" where a blank box here also decided where symbols stopped
// growing). That rule now lives entirely in lpn_settings_symbol_cap_tip below.
// **0 IS NEVER, IN THE CUSTOMER TIP'S OWN WORDING** (2026-09-23, replacing "Thematic map
// (colors only)"). See lpn_labels_customer_width_tip above for the pattern this follows.
// **LAST SENTENCE REMOVED** (Tom, 2026-09-23 (c): "similar to the all labels tip, but with the
// last sentence removed since it's misleading") -- "Text you placed yourself stays, and your label
// choices are kept either way" implied this row decides what survives, which it does not.
$ec_lang['lpn_settings_label_max_width_tip']='মানচিত্রের দৃশ্য এই প্রশস্ততা বা তার চেয়ে সংকীর্ণ থাকলেই কেবল লেবেল আঁকা হয়। প্রতিটি জুমে আঁকতে বাক্সটি ফাঁকা রাখুন। যেকোনো জুমে কখনো লেবেল না আঁকতে 0 লিখুন।';
// **"ALWAYS SHOW", NOT "ALWAYS SHOW LABELS"** (Tom, 2026-09-23 (a)) -- shared as the placeholder
// for both the all-labels row above and the customer row (lpn_labels_customer_width_tip's row),
// so a word this generic does not need "labels" or "customer labels" to say what a blank box means.
$ec_lang['lpn_settings_label_always']='সবসময় দেখান';
// **THE ONE MAXIMUM-SYMBOL-SIZE RULE** (Task 705, his own wording, 2026-09-22: *"Prevent nodes from
// scaling larger than __ times the length of the __ percentile pipe"*). Split across three keys
// because the row holds two number boxes; the row label is the leading fragment, `_mid` sits
// between the boxes and `_post` follows the second one (which is shown as a percentage, so "20"
// reads as "20% percentile pipe").
$ec_lang['lpn_settings_symbol_cap_sentence']='নোডকে এর চেয়ে বড় স্কেল হতে বাধা দিন {n} এর দৈর্ঘ্যের গুণ {p} পার্সেন্টাইল পাইপ';
$ec_lang['lpn_settings_symbol_cap_tip']='সংযোগস্থলের মানচিত্র ব্যাস নেটওয়ার্কের সব পাইপ দৈর্ঘ্যের এই পার্সেন্টাইলের পাইপ দৈর্ঘ্যের এতগুণ হলে সংযোগস্থল আর তার স্ক্রিন আকার ধরে রাখে না। মানচিত্রে সেই বিন্দুর পরে জুম আউট করলে সংযোগস্থল, পাইপ ও অন্যান্য প্রতীক স্ক্রিনে ছোট হয়ে যায়। জলাধার ও ট্যাংক ব্যতিক্রম এবং প্রতিটি জুমে তাদের স্ক্রিন আকার ধরে রাখে।';
// Fading the symbols (not the labels) is a LAYOUT aid: it lets a backdrop aerial or plan show
// through the network while you place nodes on top of it (Tom, 2026-07-30).
$ec_lang['lpn_settings_symbol_opacity']='প্রতীকের অস্বচ্ছতা (0 থেকে 1)';
// The counterpart control: fade the backdrop image so a busy or dark one stops swallowing the
// network drawn over it (Tom, 2026-07-30).
$ec_lang['lpn_settings_backdrop_opacity']='পটভূমি চিত্রের অস্বচ্ছতা (0 থেকে 1)';
// Task 617: a display-time filter on the street or satellite tiles only; the drawing and the credit are untouched.
$ec_lang['lpn_settings_basemap_style']='বেসম্যাপের স্টাইল';
$ec_lang['lpn_basemap_style_normal']='স্বাভাবিক';
$ec_lang['lpn_basemap_style_muted']='ম্লান';
$ec_lang['lpn_basemap_style_faded']='বিবর্ণ';
$ec_lang['lpn_basemap_style_grayscale']='ধূসর';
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
$ec_lang['lpn_settings_legend_position']='লেবেল কী-টেবিলের অবস্থান';
// ROADMAP Task 529. Tom, 2026-08-25, after a phone session: *"one of the legend placement options
// must be 'Off'... Especially the labels legend. With all the control we have given the user, the
// legend is of less value now compared to when we were distinguishing coloured numbers."*
// It sits in the placement dropdown, not beside it as a checkbox, because where the box goes and
// whether it goes anywhere are one decision.
$ec_lang['lpn_settings_legend_off']='কোনোটিই নয়';
// Split from `lpn_settings_legend_off` 2026-09-02 (Task 573 Wave 0). One key served a legend
// POSITION list and a leader-snap ANGLE list; English 'Off' covers both and Spanish does not
// (Ninguno for a position, Desactivado for a switch), so one of the two selects was going to be
// wrong in most of the 26.
$ec_lang['lpn_settings_snap_off']='বন্ধ';
$ec_lang['lpn_settings_legend_top_left']='উপরে বামে';
$ec_lang['lpn_settings_legend_top_right']='উপরে ডানে';
$ec_lang['lpn_settings_legend_middle_left']='মাঝে বামে';
$ec_lang['lpn_settings_legend_middle_right']='মাঝে ডানে';
$ec_lang['lpn_settings_legend_bottom_left']='নিচে বামে';
$ec_lang['lpn_settings_legend_bottom_right']='নিচে ডানে';
$ec_lang['lpn_settings_color_node_field']='নোডের রঙ';
$ec_lang['lpn_settings_color_link_field']='পাইপের রঙ';
$ec_lang['lpn_settings_color_ramp']='রঙের স্কিম';
$ec_lang['lpn_settings_color_credits']='কৃতজ্ঞতা স্বীকার';
$ec_lang['lpn_color_ramp_epanet']='নীল থেকে লাল (EPANET)';
$ec_lang['lpn_color_ramp_viridis']='বেগুনি থেকে হলুদ (একটি রঙ থেকে পরেরটি আলাদা করা সহজ)';
$ec_lang['lpn_color_ramp_gray']='হালকা থেকে গাঢ় ধূসর';
$ec_lang['lpn_settings_color_reverse']='রঙের ক্রম উল্টে দিন';
$ec_lang['lpn_color_none']='কোনো রঙ নেই';
$ec_lang['lpn_settings_color_key_position']='রঙের কী-টেবিলের অবস্থান';
$ec_lang['lpn_settings_color_breaks']='রঙের ব্যান্ড সীমা';
$ec_lang['lpn_settings_color_equal_intervals']='সমান ব্যবধান';
$ec_lang['lpn_settings_color_equal_counts']='সমান সংখ্যা';
$ec_lang['lpn_settings_color_no_values']='কাজ করার মতো কোনো মান এখনও নেই। প্রথমে নেটওয়ার্কটি সমাধান করুন।';
$ec_lang['lpn_confirm_restore_defaults']='সব সেটিংস (ID উপসর্গ, শুরুর মান, সমাধানকারীর সেটিংস, মানচিত্রের চেহারা, কী-টেবিলের অবস্থান ও দৃশ্যমান লেবেল) মূল মানে ফিরিয়ে আনবেন? আপনার নেটওয়ার্ক বদলায় না। সেটিংস খোলা প্রকল্পের অংশ, তাই অন্যান্য প্রকল্প প্রভাবিত হয় না।';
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
$ec_lang['lpn_settings_wipe_btn']='এই পৃষ্ঠার সবকিছু মুছে ফেলুন';
$ec_lang['lpn_confirm_wipe']='এই পৃষ্ঠার জন্য সংরক্ষিত সবকিছু — প্রতিটি প্রকল্প, প্রতিটি পটভূমি চিত্র, সব সেটিংস, ও আপনার একক নির্বাচন — মুছে ফেলে পৃষ্ঠাটি একজন সম্পূর্ণ নতুন দর্শক যেভাবে দেখেন সেভাবে পুনরায় লোড করবেন? এটি পূর্বাবস্থায় ফেরানো যাবে না।';

// Share this calculation (ROADMAP Task 228). template_share_link and template_share_copied were
// RETIRED in Task 438 Wave 0: the duplicate control under the Printable Title is gone, the
// navbar's calc_copy_link is the only way to copy a link, and two labels for one behaviour would
// have invited 26 translators to invent a distinction the code does not have. This one survives
// because lib/Menus.lib.php still reads it for the manual-copy box.
$ec_lang['template_share_manual']='এই লিংকটি কপি করুন:';

// Extended-period simulation: the clock, the run, and the control that steps through it
// (ROADMAP Task 248 and its 248.01 child). The seven settings keep EPANET's own names, because a
// reader who has used EPANET recognises them and a reader who has not is no worse off for a plain
// two-word phrase. Times are written the way EPANET writes them, so the tip has to say that a
// plain number means hours.
$ec_lang['lpn_time_menu']='সময়';
// lpn_time_menu_tip was DELETED on 2026-09-08 (Tom: "Time menu tip: Delete."). It named the bottom
// pane's Time tab, that tab is gone, and it had been supplied to pageConfig and read by nothing
// since. Removed from all 27 language files and from the pageConfig supply in the same pass.
$ec_lang['lpn_time_duration']='মোট চলার সময়';
$ec_lang['lpn_time_hyd_step']='হাইড্রোলিক টাইম স্টেপ';
$ec_lang['lpn_time_pattern_step']='প্যাটার্ন টাইম স্টেপ';
$ec_lang['lpn_time_pattern_start']='প্যাটার্নের শুরুর সময়';
$ec_lang['lpn_time_report_step']='রিপোর্ট টাইম স্টেপ';
$ec_lang['lpn_time_report_start']='রিপোর্টের শুরুর সময়';
$ec_lang['lpn_time_clock_start']='শুরুতে ঘড়ির সময়';
$ec_lang['lpn_time_statistic']='পরিসংখ্যান';
$ec_lang['lpn_time_stat_none']='নেই';
$ec_lang['lpn_time_stat_averaged']='গড়';
$ec_lang['lpn_time_stat_minimum']='সর্বনিম্ন';
$ec_lang['lpn_time_stat_maximum']='সর্বোচ্চ';
$ec_lang['lpn_time_stat_range']='পরিসর';
$ec_lang['lpn_time_clock_day']='দিন {day}, {clock}';
$ec_lang['lpn_time_format_tip']='একটি সময় ঘণ্টা ও মিনিট আকারে লিখুন, যেমন 2:30। একটি সাধারণ সংখ্যা মানে ঘণ্টা, তাই 8 মানে আট ঘণ্টা। আধা ঘণ্টা হলো 0:30।';
$ec_lang['lpn_time_running']='বর্ধিত সময়কাল সিমুলেশন রান করা হচ্ছে।';
// lpn_time_no_engine says "connect to the internet", which is true only offline. For the other causes
// of a failed extended period run the same note ends in {reason}, one of the three sentences below.
$ec_lang['lpn_time_engine_fetch_failed']='EPANET সমাধানকারী ডাউনলোড ব্যর্থ হয়েছে। আবার চেষ্টা করতে পেজটি রিলোড করুন; ফায়ারওয়াল, প্রক্সি বা ব্রাউজার এক্সটেনশন এটি আটকে দিতে পারে।';
$ec_lang['lpn_time_engine_start_failed']='ব্রাউজার EPANET সমাধানকারী চালু করতে অস্বীকার করেছে। কোনো নিরাপত্তা সেটিং বা এক্সটেনশন WebAssembly বন্ধ করে রাখতে পারে।';
$ec_lang['lpn_time_engine_run_failed']='EPANET রান ব্যর্থ হয়েছে। এটি এই পেজের একটি ত্রুটি; এটি জানাতে {wrong} লিংক ব্যবহার করুন।';
$ec_lang['lpn_time_slider']='অতিবাহিত সিমুলেশন সময়';
$ec_lang['lpn_time_no_period']='এই প্রকল্পে কোনো বর্ধিত সময়কাল সিমুলেশন নির্ধারিত নেই, তাই দেখানোর মতো শুধু একটি মুহূর্ত আছে। একটি বর্ধিত সময়কাল সিমুলেশন চালাতে সেটিংস, হিসাব, সময়-এ একটি মোট চলার সময় নির্ধারণ করুন।';
$ec_lang['lpn_time_first']='শুরুতে যান';
$ec_lang['lpn_time_prev']='পেছনে যান';
$ec_lang['lpn_time_play']='চালান';
$ec_lang['lpn_time_play_tip']='অ্যানিমেশন চালান';
$ec_lang['lpn_time_pause_tip']='অ্যানিমেশন বিরতি দিন';
$ec_lang['lpn_time_pause']='বিরতি';
$ec_lang['lpn_time_next']='সামনে যান';
$ec_lang['lpn_time_last']='শেষে যান';
$ec_lang['lpn_time_tank']='ট্যাংক';
$ec_lang['lpn_time_level']='পানির স্তর';
$ec_lang['lpn_time_run']='চালান';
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
$ec_lang['lpn_time_run_done']='চালানো শেষ হয়েছে। প্রতিবেদনের সময়সমূহ: {frames}। ব্যয়িত সময়: {secs} সেকেন্ড।';
$ec_lang['lpn_time_runbox_hide']='এই বাক্সটি আর দেখাবেন না';
$ec_lang['lpn_settings_runbox']='চালানোর অগ্রগতির বাক্স দেখান';
$ec_lang['lpn_settings_runbox_tip']='একটি বাক্স যা একটি রানের অগ্রগতি ও ফলাফল জানায়। এটি বন্ধ থাকলে শেষ হওয়া রান কয়েক সেকেন্ডের জন্য স্ট্যাটাস লাইনে একই কথা জানায়। এটি এই ব্রাউজারের সেটিং, প্রকল্পের নয়।';
$ec_lang['lpn_time_run_failed']='চালানো শেষ হয়নি, তাই পরের সময়গুলোর কোনো ফলাফল নেই।';
$ec_lang['lpn_time_run_report']='রান প্রতিবেদন';
$ec_lang['lpn_time_run_report_copied']='কপি করা হয়েছে';
$ec_lang['lpn_time_run_report_tip']='EPANET শেষ রানের জন্য যে প্রতিবেদন লিখেছে, হুবহু: এটি কনভার্জ করেছে কিনা, এবং কোনো সতর্কতা। টেক্সটটি EPANET সমাধানকারী তৈরি করে, এই পেজ নয়।';

$ec_lang['lpn_time_speed']='গতি';
$ec_lang['lpn_time_speed_tip']='প্লেব্যাক গতি';

// ---- The Settings box (ROADMAP Task 441) ----------------------------------------------------
// One box for everything that belongs to the whole project: Labels, Settings, Time and Coloring,
// with an index down the left and a search across the top. The section titles are not new keys --
// each borrows the name it already had (lpn_tool_labels, lpn_tool_settings, lpn_time_menu,
// lpn_settings_colors), so the box cannot drift from the doors that open it.
$ec_lang['lpn_settings_search']='সেটিংস অনুসন্ধান করুন';
// **AND-OF-WORDS, STATED AS SUCH** (Tom, 2026-09-23 (g): "can Settings filter work as an AND word
// search? I think it currently works as an entire string search."). It did -- filterSetboxContainer()
// tested the whole typed string as one substring. It now splits on whitespace and requires every
// word somewhere in a row's own searchable text (setboxUnitText()'s name+tip+aria-label+placeholder
// join), so "zoom label" finds a row without either word next to the other. His own sentence is the
// tip, verbatim.
$ec_lang['lpn_settings_search_tip']='একটি শব্দ বা একাধিক শব্দ লিখুন, সেগুলো সবগুলো উল্লেখ করে এমন সেটিংস দেখতে।';
$ec_lang['lpn_settings_no_match']='কোনো সেটিংসে সেই শব্দের উল্লেখ নেই।';
// The grab strip between the two panes (ROADMAP Task 576). An aria-label, so it is a NAME rather
// than an instruction: what the control adjusts, not how to operate it.
$ec_lang['lpn_setbox_divider']='সেটিংস বিভাগ তালিকার প্রস্থ';
$ec_lang['lpn_rpane_empty']='এখানে এখনও কিছু ডক করা নেই। পুরো প্রকল্পের সাথে সম্পর্কিত সবকিছু সেটিংসে আছে।';
$ec_lang['lpn_time_settings_open']='সময়ের সেটিংস';

// ---- The Settings box's four categories (ROADMAP Task 441, restructured) ---------------------
// Tom, 2026-08-18, using the box for the first time: the four sections it opened with were the
// four panels it had absorbed, which is a history rather than a structure. These are his own
// groupings. THERE IS NO SECTION CALLED "SETTINGS": the box is Settings, so nothing inside it
// repeats the word.
// "Symbology" is the standard word -- QGIS, ArcGIS and Bentley all use it -- and covers both the
// colour a value is drawn in and the label printed beside it.
// "Hydraulics" is EPANET's own name for the friction-method/accuracy/engine group, which also
// leaves room for its siblings (Quality, Reactions) as they arrive.
$ec_lang['lpn_settings_sec_symbology']='ভিজ্যুয়ালাইজেশন';
$ec_lang['lpn_settings_sec_assets']='উপাদান';
$ec_lang['lpn_settings_sec_calculation']='হিসাব';
// ROADMAP Task 247. A customer label's CONTENT is the node rows above it (Tom: "Customer labels
// would follow Node styles"), so this section has one control and no checkboxes: how close the
// view has to be before a service is worth lettering.
$ec_lang['lpn_settings_sym_customer']='গ্রাহক';
$ec_lang['lpn_labels_customer_note']='একটি গ্রাহক লেবেল এখানে বেছে নেওয়া মানগুলো দেখায়। এটি মানচিত্রের অন্য প্রতিটি লেবেলের মতো একই টেক্সট আকারে আঁকা হয়।';
// **THE ROW NAME IS lpn_settings_label_max_width NOW, NOT A KEY OF ITS OWN** (Tom, 2026-09-23:
// "Make the Customer labels and All labels zoom limits settings interfaces identical... Both to
// say 'Show labels when zoomed to this map width or less'"). KEY DELETED: lpn_labels_customer_width
// -- nothing renders it and nothing checks it; it was untranslated in every other language, so
// deleting it costs no translation. The tip stays its own key, since its WORDS differ from the
// all-labels tip (this row's own gate, plus the (e) qualifier that the all-labels limit wins).
$ec_lang['lpn_labels_customer_width_tip']='মানচিত্রের দৃশ্য এই প্রশস্ততা বা তার চেয়ে সংকীর্ণ থাকলেই কেবল গ্রাহক লেবেল আঁকা হয়। প্রতিটি জুমে আঁকতে বাক্সটি ফাঁকা রাখুন। যেকোনো জুমে কখনো গ্রাহক লেবেল না আঁকতে 0 লিখুন। সব লেবেলের অনুরূপ সেটিংয়ের চেয়ে এটি বড় হলে এর কোনো প্রভাব নেই।';
// ROADMAP Task 247. The capture button beside the width above (Tom, 2026-09-19: "Widest view: Add a
// 'Use current view' button like the other one we restored in a different branch."). The SAME key
// name and the same words as that control, deliberately: it is one idea and a reader who has met it
// once must not have to learn a second wording for it.
$ec_lang['lpn_settings_label_use_view']='বর্তমান দৃশ্য ব্যবহার করুন';
$ec_lang['lpn_settings_page']='পৃষ্ঠা';
$ec_lang['lpn_saved_project']='প্রকল্পের সাথে সংরক্ষিত';
$ec_lang['lpn_saved_browser']='এই ব্রাউজারে সংরক্ষিত';
$ec_lang['lpn_saved_session']='সংরক্ষিত নয়';
$ec_lang['lpn_settings_hydraulics']='হাইড্রোলিক্স';
$ec_lang['lpn_settings_quality']='পানির গুণমান';
$ec_lang['lpn_settings_quality_track']='গুণমান প্যারামিটার';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_quality_track_tip']='চালানো পাইপগুলোর মধ্য দিয়ে কী অনুসরণ করবে তা বেছে নিন: পানি সিস্টেমে কতক্ষণ ধরে আছে, এটি কোথা থেকে এসেছে, নাকি ভ্রমণের সময় বিক্রিয়া করা একটি রাসায়নিক। শুধু রাসায়নিকের জন্যই সহগ দরকার।';
$ec_lang['lpn_settings_quality_source']='ট্রেস নোড';
$ec_lang['lpn_settings_quality_source_tip']='যে নোডের পানি ট্রেস করা হয়। এরপর অন্য প্রতিটি নোড দেখায় তার কতটা পানি সেই নোড থেকে এসেছে।';
$ec_lang['lpn_quality_none']='কিছুই না';
$ec_lang['lpn_quality_trace']='উৎস ট্রেস';
$ec_lang['lpn_quality_chemical']='বিক্রিয়াশীল একটি রাসায়নিক';
$ec_lang['lpn_quality_needs_run']='পানির গুণমান পাইপগুলোর মধ্য দিয়ে পানি চলার সাথে সাথে বহন করা হয়, তাই এর জন্য একটি বর্ধিত সময়কাল সিমুলেশন দরকার: EPANET সমাধানকারী ও একটি মোট চলার সময়। সময়-এর অধীনে একটি মোট চলার সময় নির্ধারণ করুন, তারপর চালান বোতাম চাপুন।';
// **THE CHEMICAL / REACTION MODE** (ROADMAP Task 566, dev/water-quality.md). EPANET's own words
// throughout: bulk and wall reaction coefficient, initial quality, concentration. The unit of a
// concentration is TEXT the document states beside the chemical name and is never converted, which
// is why there is no unit family and no unit key here.
// R-323: "Our interface is very clear that these don't matter to the calculations. But
// explanation aside, our interface is arguably less friendly than EPANET because they have a
// dropdown for Mass Units ... and they don't 'require' the chemical name." Split into a name (this
// key) and a Mass units dropdown (lpn_quality_mass_units) below, matching EPANET's own Parameter
// and Mass Units fields; the name is optional, exactly as EPANET's own is.
$ec_lang['lpn_quality_chemical_name']='রাসায়নিক ও একক';
$ec_lang['lpn_quality_chemical_name_tip']='যে রাসায়নিক অনুসরণ করা হচ্ছে, যেমন ক্লোরিন। EPANET-এর ডিফল্ট লেবেল Chemical ব্যবহার করতে ফাঁকা রাখুন। প্রতিবেদনে দেখানো হয়, কিন্তু হিসাবে ব্যবহৃত হয় না।';
$ec_lang['lpn_quality_mass_units']='ভরের একক';
$ec_lang['lpn_quality_mass_units_tip']='গুণমান এন্ট্রির এককের অংশ, EPANET-এর দুটি পছন্দ থেকে।';
$ec_lang['lpn_quality_unit_ug']='µg/L';
// R-322: "Quality tolerance: I don't see this in our interface. Is it missing?" "Relative
// diffusivity: I don't see this in our interface. Is it missing?" Both were carried in the file
// and handed to the engine with no box to read or change them from; EPANET's own names and its own
// defaults (0.01 and 1.0), shown only for a chemical, which is all either one means anything to.
$ec_lang['lpn_quality_tolerance']='গুণমান সহনশীলতা';
$ec_lang['lpn_quality_tolerance_tip']='যে ঘনমাত্রা পার্থক্যের নিচে EPANET পানির দুটি সংলগ্ন অংশকে একটি হিসেবে গণ্য করে। ফাঁকা রাখলে EPANET-এর ডিফল্ট 0.01 ব্যবহৃত হয়।';
// R-323: "We could put it in Properties, Find, and Tables as '{chemical} concentration', and that
// would be very cool." One template, read by qualityLabel() everywhere a concentration is named.
$ec_lang['lpn_quality_named_concentration']='{chemical} ঘনমাত্রা';
// R-349, the link half of R-323: linkQualityLabel()'s named-chemical case. A whole template
// ("Average" is never glued to lpn_quality_named_concentration's own string at render time).
$ec_lang['lpn_quality_named_avg_concentration']='গড় {chemical} ঘনমাত্রা';
$ec_lang['lpn_quality_initial']='শুরুর গুণমান';
// Edited by TGH 2026-09-07
$ec_lang['lpn_quality_initial_tip']='রান শুরুর সময় এই নোডে রাসায়নিকের পরিমাণ। জলাধার পুরো রান জুড়ে এই মান ধরে রাখে, যেভাবে সাধারণত পরিশোধন কেন্দ্র থেকে বের হওয়া অবশিষ্ট বলা হয়। ফাঁকা মানে 0।';
$ec_lang['lpn_result_concentration']='ঘনমাত্রা';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_concentration_tip']='পরিবহন ও বিক্রিয়ার পর এই বিন্দুতে রাসায়নিকের অবশিষ্ট পরিমাণ। একক হলো সেটিংস, হিসাব, গুণমান-এর অধীনে রাসায়নিকের নামের সাথে লেখা একক।';
// **THE BOOSTER DOSE AND THE TANK MIXING MODEL** (ROADMAP Task 579), EPANET's `[SOURCES]` and
// `[MIXING]`. EPANET's own words throughout, and its own four source types and four mixing models,
// because an engineer choosing between them is choosing between real pieces of equipment and real
// tank behaviour. A source strength has no unit family for the same reason an initial quality has
// none: it is written in the units named beside the chemical, and nobody converts it.
$ec_lang['lpn_source_type']='উৎসের ধরন';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_type_tip']='এই নোড দিয়ে যাওয়া পানিতে কোন ধরনের ডোজ প্রয়োগ করা হয়। ঘনমাত্রা এখানে নেটওয়ার্কে প্রবেশ করা পানিকে উৎসের গুণমান মানে পৌঁছানো হিসেবে ধরে। ভর বুস্টার প্রবাহ যাই হোক না কেন প্রতি মিনিটে রাসায়নিকের একটি ভর যোগ করে। সেটপয়েন্ট বুস্টার এই নোড ছেড়ে যাওয়া ঘনমাত্রাকে উৎসের গুণমান মান পর্যন্ত তোলে, তার বেশি নয়। প্রবাহ-অনুপাতী বুস্টার পানিতে ইতিমধ্যে যা আছে তার সাথে উৎসের গুণমান মান যোগ করে।';
// R-350: "Source type should default to none... it's ignored if Source Quality is blank." The
// disabled state's own word, shown only while the box beside it carries no quality.
$ec_lang['lpn_source_type_none']='কিছুই না';
$ec_lang['lpn_source_type_concen']='ঘনমাত্রা';
$ec_lang['lpn_source_type_mass']='ভর বুস্টার';
$ec_lang['lpn_source_type_setpoint']='সেটপয়েন্ট বুস্টার';
$ec_lang['lpn_source_type_flowpaced']='প্রবাহ-অনুপাতী বুস্টার';
$ec_lang['lpn_source_quality']='উৎসের গুণমান';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_quality_tip']='ডোজের পরিমাণ। ভর বুস্টার ছাড়া প্রতিটি ধরনের জন্য এটি একটি ঘনমাত্রা, সেটিংস, হিসাব, গুণমান-এর অধীনে রাসায়নিকের পাশে উল্লেখ করা এককে; ভর বুস্টারের জন্য এটি প্রতি মিনিটে ভর প্রবাহ। ফাঁকা মানে কোনো রাসায়নিক উৎস নেই, কার্যত 0-এর সমতুল্য।';
$ec_lang['lpn_source_pattern']='উৎসের প্যাটার্ন';
$ec_lang['lpn_source_pattern_tip']='একটি সময় প্যাটার্ন যা চালানো জুড়ে ডোজটিকে স্কেল করে, এমন একটি ফিডের জন্য যা ধ্রুবক নয়। কোনো প্যাটার্ন না থাকা মানে প্রতিটি ধাপে ডোজটি একই থাকে।';
$ec_lang['lpn_mixing_model']='মিশ্রণ মডেল';
$ec_lang['lpn_mixing_model_tip']='এই ট্যাংকে ইতিমধ্যে থাকা পানি প্রবেশকারী প্রবাহের সাথে কীভাবে মেশে তার মডেল। সম্পূর্ণ মিশ্রণ সব প্রবেশকারী প্রবাহকে তাৎক্ষণিকভাবে ট্যাংকের সমগ্র আয়তনের সাথে মেশায়। দুই-প্রকোষ্ঠ মিশ্রণ প্রথমে একটি প্রবেশ অঞ্চল ভরে এবং উপচে পড়া অংশ মূল অঞ্চলে পাঠায়। FIFO প্লাগ ফ্লো পানি যে ক্রমে এসেছে সেই ক্রমে ছাড়ে। LIFO প্লাগ ফ্লো পানি স্তূপ করে, তাই শেষে ঢোকা পানি সবার আগে বের হয়। এই পছন্দ পানির বয়স ও অবশিষ্ট প্রভাবিত করে, চাপ বা প্রবাহ নয়।';
$ec_lang['lpn_mixing_mixed']='সম্পূর্ণ মিশ্রণ';
$ec_lang['lpn_mixing_2comp']='দুই-প্রকোষ্ঠ মিশ্রণ';
$ec_lang['lpn_mixing_fifo']='FIFO প্লাগ ফ্লো';
$ec_lang['lpn_mixing_lifo']='LIFO প্লাগ ফ্লো';
$ec_lang['lpn_mixing_fraction']='মিশ্রণ ভগ্নাংশ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mixing_fraction_tip']='ট্যাংক আয়তনের যে অংশ প্রবেশ অঞ্চল দখল করে, 0 থেকে 1 এর মধ্যে। শুধু দুই-প্রকোষ্ঠ মিশ্রণ এটি ব্যবহার করে। এটি খালি রাখলে পুরো ট্যাংকই প্রবেশ অঞ্চল হয়ে যায়, যা EPANET ধরে নেয়।';
$ec_lang['lpn_reaction_bulk']='বাল্ক বিক্রিয়া সহগ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_bulk_tip']='পানির মূল অংশে বিক্রিয়া (EPANET সহায়তা দেখুন), যে প্রতিটি পাইপ ও ট্যাংকের আলাদা সহগ নেই তার জন্য ব্যবহৃত। ঋণাত্মক সংখ্যা রাসায়নিকটিকে ক্ষয় করে এবং ধনাত্মক সংখ্যা বাড়ায়। ফাঁকা মানে কোনো বাল্ক বিক্রিয়া নেই।';
$ec_lang['lpn_reaction_wall']='দেয়াল বিক্রিয়া সহগ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_wall_tip']='পাইপের দেয়ালে বিক্রিয়া, প্রতিটি পাইপের জন্য ব্যবহৃত হয় যার নিজস্ব কোনো মান নেই। একটি ঋণাত্মক সংখ্যা রাসায়নিকটিকে ক্ষয় করে। একটি আমদানি করা EPANET ফাইল অন্য একটি ক্রম না বললে বিক্রিয়াটি প্রথম ক্রমের, তাই সহগটি প্রতি দিনে একটি দৈর্ঘ্য, প্রকল্পের দৈর্ঘ্য এককে লেখা। একটি খালি বাক্স মানে কোনো দেয়াল বিক্রিয়া নেই।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_pipe_tip']='শুধু এই পাইপের নিজস্ব মান। এটি খালি রাখলে পাইপটি সেটিংস, পানির গুণমান-এর অধীনে পুরো নেটওয়ার্কের জন্য নির্ধারিত সহগ ব্যবহার করে।';
// The tank's own coefficient. EPANET's Tank properties call it exactly this, and the popup it
// stands in is a tank's, so the word "tank" would only be said twice.
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_tank_tip']='এই ট্যাংকে ধরে রাখা পানিতে বিক্রিয়া, 1/day হার হিসেবে। ঋণাত্মক সংখ্যা রাসায়নিকটিকে ক্ষয় করে এবং ধনাত্মক সংখ্যা বাড়ায়। পানি যেকোনো পাইপের চেয়ে ট্যাংকে অনেক বেশি সময় থাকে, তাই প্রায়ই এখানেই অবশিষ্ট হারিয়ে যায়। ফাঁকা মানে সেটিংস, হিসাব, গুণমান-এর অধীনে পুরো নেটওয়ার্কের জন্য নির্ধারিত বাল্ক বিক্রিয়া সহগ ব্যবহার করা।';
// Three column headings, in tables whose tab already says what the parts are. Column width is king,
// so each drops the word "coefficient" that the popup label carries in full.
$ec_lang['lpn_reaction_bulk_short']='বাল্ক বিক্রিয়া';
$ec_lang['lpn_reaction_wall_short']='দেয়াল বিক্রিয়া';
$ec_lang['lpn_reaction_tank_short']='বিক্রিয়া';
// The two unit words the coefficient labels are built from. Translatable, because the abbreviation
// for a day is not the same word everywhere.
$ec_lang['lpn_reaction_per_day']='১/দিন';
$ec_lang['lpn_reaction_day']='দিন';
// **THE FIVE A FILE COULD STATE AND NOTHING COULD SHOW** (Task 593). Net2 and Net3 both state all
// five; they parsed, round-tripped and reached the engine all along, and only the reader was
// missing. **Each tip says what the number DOES to the coefficients rather than restating the
// label**, because every one of these changes what a coefficient MEANS rather than scaling it --
// which is the whole reason the roadmap called a bare row worse than no row.
$ec_lang['lpn_reaction_order_bulk']='বাল্ক বিক্রিয়ার ক্রম';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_order_bulk_tip']='পানির মূল অংশে বিক্রিয়ার জন্য ঘনমাত্রাকে যে সূচকে উন্নীত করা হয়। যেকোনো বাস্তব সংখ্যা গ্রহণযোগ্য। ডিফল্ট মান 1, এবং বেশিরভাগ ক্লোরিন ক্ষয় মডেলিংয়ে ব্যবহৃত হয়। 0 হলে হারটি সেখানে কতটা রাসায়নিক আছে তার থেকে স্বাধীন হয়ে যায়।';
$ec_lang['lpn_reaction_order_tank']='ট্যাংক বিক্রিয়ার ক্রম';
// **TANK REACTION ORDER EXISTS, AND THE TIP NOW SAYS WHERE** (Tom, 2026-09-07:
// "I am not finding that there is such a thing as tank reaction order. Please investigate."). It is
// EPANET's own `ORDER TANK` line in `[REACTIONS]`, and `EN_TANKORDER` in the toolkit; what it is
// missing is a box in EPANET's own interface, which is why looking for it there finds nothing. The
// tip carried a byte-identical copy of the BULK order tip until 2026-09-08, so it also never said
// what makes a tank order a separate number from a bulk one.
//
// The EPANET mention earns its place under the 2026-09-06 rule: a reader standing on this row who
// went looking for it in EPANET and did not find it is experiencing exactly that right now.
$ec_lang['lpn_reaction_order_tank_tip']='ট্যাংকে ধরে রাখা পানিতে বিক্রিয়ার জন্য ঘনমাত্রা যে সূচকে উন্নীত হয়, বাল্ক বিক্রিয়ার ক্রম থেকে আলাদা, যাতে ট্যাংক পাইপের চেয়ে ভিন্ন ক্রমে বিক্রিয়া করতে পারে। যেকোনো বাস্তব সংখ্যা অনুমোদিত, এবং ডিফল্ট 1। EPANET এটি ফাইলে ORDER TANK হিসেবে উল্লেখ করে এবং EPANET ইন্টারফেসে এর জন্য কোনো ইনপুট নেই।';
$ec_lang['lpn_reaction_order_wall']='দেয়াল বিক্রিয়ার ক্রম';
// Edited by TGH 2026-09-07
// R-324: "Our Wall reaction order tip is wrong. We need to say '1 means that the wall reaction is
// dependent on the concentration in the bulk flow. 0 means it is not.'" His exact words.
$ec_lang['lpn_reaction_order_wall_tip']='1 মানে দেয়াল বিক্রিয়া নির্ধারিত সহগ(গুলো) অনুযায়ী ঘটে। 0 মানে ঘটে না। এটি একটি চালু-বন্ধ সুইচ। ডিফল্ট মান 1।';
$ec_lang['lpn_reaction_order_zero']='0, শূন্য ক্রম';
$ec_lang['lpn_reaction_order_first']='1, প্রথম ক্রম';
// **EPANET'S OWN HELP SAYS "Limiting Concentration"** (Tom, 2026-09-08, having checked it:
// *"Purge 'potential' from this subject."*). Three translators independently rendered the old
// English as a concentration, against the words in front of them, which is what sent him to the
// help. `Limiting Potential` is still the KEYWORD in an EPANET file's [REACTIONS] section and is
// still written and read verbatim there; this is the label a person reads.
$ec_lang['lpn_reaction_limiting']='সীমাবদ্ধকারী সম্ভাবনা';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_limiting_tip']='একটি ঘনমাত্রা যার দিকে রাসায়নিকটি এগোয়, শূন্যে ক্ষয় হওয়া বা সীমাহীন বাড়ার বদলে। পানি এর কাছাকাছি পৌঁছানোর সাথে সাথে বিক্রিয়া ধীর হয় এবং সেখানে থেমে যায়। সামঞ্জস্যপূর্ণ একক ব্যবহার করুন। খালি রাখলে কোনো সীমা থাকে না।';
$ec_lang['lpn_reaction_rough_corr']='রুক্ষতা সহসম্পর্ক';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_rough_corr_tip']='দেয়াল বিক্রিয়া সহগকে প্রতিটি পাইপের রাফনেসের সাথে সম্পর্কিত করার গুণক, যাতে বেশি রুক্ষ পাইপ দ্রুত বিক্রিয়া করে। এটি নির্ধারিত হলে প্রতিটি পাইপের জন্য তার রাফনেস থেকে একটি দেয়াল সহগ হিসাব করা হয়, এবং ওপরের একক দেয়াল সহগ ব্যবহৃত হয় না। ফাঁকা থাকলে ব্যবহৃত হয় না।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_note']='এই পৃষ্ঠা নিজস্ব কোনো বিক্রিয়া সহগ দেয় না। এর জন্য কোনো প্রমিত পরীক্ষা নেই, এবং একই ধরনের পানির জন্য প্রকাশিত মাঠ পর্যায়ের মান দশ গুণ পর্যন্ত ভিন্ন হয়, তাই এখানে দেওয়া একটি সংখ্যা একটি সুপারিশ হিসেবে পড়া হবে। আপনি যা পরিমাপ করেছেন বা উদ্ধৃত করতে পারেন তা লিখুন, অথবা বিক্রিয়া না করা একটি রাসায়নিকের জন্য বাক্সগুলো খালি রাখুন।';
// **PUMP ENERGY AND COST** (ROADMAP Task 566, dev/pump-energy.md). EPANET's own words: efficiency,
// price, demand charge, energy pattern. The one section of this page whose answer is money, so the
// wording has to be careful in two places: there is no default price and the note says why, and the
// currency is a LABEL the user types, never a unit this page converts.
$ec_lang['lpn_settings_energy']='শক্তি';
// The Reports fly-out (Tom, 2026-09-04). The parent says "report" once, so no row under it has to;
// the BOX titles still name the objects themselves, which is why lpn_energy_title and
// lpn_time_run_report keep the word and lpn_energy_menu and lpn_reports_epanet do not.
$ec_lang['lpn_reports_menu']='প্রতিবেদন';
// Edited by TGH 2026-09-07
// Row label only (the box title is lpn_time_run_report). Tom, 2026-10-07: no row carries '(EPANET)';
// the tips say where a report comes from. Run is EPANET's verbatim report.
$ec_lang['lpn_reports_epanet']='রান';
$ec_lang['lpn_energy_title']='পাম্প শক্তি প্রতিবেদন';
$ec_lang['lpn_energy_menu']='পাম্প শক্তি';
$ec_lang['lpn_energy_efficiency']='পাম্প দক্ষতা (শতাংশ)';
$ec_lang['lpn_energy_efficiency_tip']='যে প্রতিটি পাম্পের দক্ষতার কার্ভ নেই তার জন্য ব্যবহৃত ওয়্যার-টু-ওয়াটার দক্ষতা। কোনো মান না দিলে EPANET 75 শতাংশ ব্যবহার করে।';
$ec_lang['lpn_energy_price']='বিদ্যুতের দাম';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_tip']='এক কিলোওয়াট ঘণ্টার খরচ। এটি এমন প্রতিটি পাম্পে প্রযোজ্য যার আলাদা কোনো দাম নেই। ফাঁকা মানে 0।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_pump_price_tip']='এই পাম্পে এক কিলোওয়াট ঘণ্টার খরচ। ফাঁকা থাকলে সেটিংস, শক্তি-এর অধীনে পুরো নেটওয়ার্কের জন্য নির্ধারিত দাম ব্যবহার করা হয়।';
$ec_lang['lpn_energy_price_pattern']='দামের প্যাটার্ন';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_pattern_tip']='একটি প্যাটার্ন যা প্রতিটি প্যাটার্ন ধাপে দামকে গুণ করে, এভাবেই একটি অফ-পিক হার নির্ধারণ করা হয়। পুরো চালানো জুড়ে একটি দামের জন্য এটি খালি রাখুন।';
$ec_lang['lpn_energy_demand_charge']='সর্বোচ্চ চাহিদা মাশুল';
$ec_lang['lpn_energy_demand_charge_tip']='প্রতি kW, পাম্পগুলোর দাবি করা সর্বোচ্চ লোডের জন্য';
$ec_lang['lpn_energy_currency']='মুদ্রা';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_currency_tip']='প্রতিটি খরচের মানের পাশে ছাপা হওয়া লেখা। এটি শুধু একটি লেবেল; সর্বত্র একটিই মুদ্রা ব্যবহার করুন।';
$ec_lang['lpn_energy_kwh']='kWh';
$ec_lang['lpn_energy_kw']='kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_note']='এই পৃষ্ঠা নিজস্ব কোনো দাম দেয় না। বিদ্যুতের দাম ইউটিলিটি, দেশ, সময় ও বছরের উপর নির্ভর করে, তাই এখানে দেওয়া একটি সংখ্যা একটি সুপারিশ হিসেবে পড়া হবে। আপনার নিজস্ব ট্যারিফ থেকে দামটি লিখুন।';
$ec_lang['lpn_energy_needs_run']='পাম্প শক্তি হলো চালানো জুড়ে ইন্টিগ্রেট করা ক্ষমতা, তাই এর জন্য একটি বর্ধিত সময়কাল সিমুলেশন দরকার: EPANET সমাধানকারী ও একটি মোট চলার সময়। সেটিংস, হিসাব, সময়-এ একটি মোট চলার সময় নির্ধারণ করুন, চালান বোতাম চাপুন, তারপর পানি, প্রতিবেদন, পাম্প শক্তি খুলুন।';
$ec_lang['lpn_energy_no_pumps']='এই নেটওয়ার্কে কোনো পাম্প নেই, তাই শক্তি টানার মতো কিছু নেই।';

// ---- The scenario comparison (the planning engineer's wish-list row 2) ------------------------
// One row per scenario, solved from a copy. The two column headings this borrows rather than
// re-keying are lpn_scenario_label and lpn_scenario_overrides, which already name the same two
// things in the scenario menu.
$ec_lang['lpn_scncmp_title']='তুলনা: দৃশ্যকল্প';
$ec_lang['lpn_scncmp_menu_tip']='নিজস্ব মানের সংখ্যা, সর্বনিম্ন চাপ ও সর্বোচ্চ বেগসহ দৃশ্যকল্পের সারণি, এবং উপাদান অনুযায়ী ফলাফলের একটি সারণি যা স্প্রেডশিটে কপি করা যায়';
$ec_lang['lpn_scncmp_running']='প্রতিটি দৃশ্যকল্প সমাধান করা হচ্ছে…';
$ec_lang['lpn_scncmp_empty']='এখনও কিছু আঁকা হয়নি, তাই সমাধান করার মতো কিছু নেই।';
$ec_lang['lpn_scncmp_col_maxvelocity']='সর্বোচ্চ বেগ';
$ec_lang['lpn_scncmp_same']='প্রতিটি দৃশ্যকল্পে একই';
$ec_lang['lpn_scncmp_period_note']='যেখানে দৃশ্যকল্পের মোট রান সময় আছে, সেখানে তার সর্বনিম্ন চাপ ও সর্বোচ্চ বেগ হলো দেখানো সময়ে সমগ্র নেটওয়ার্কের চরম মান।';
$ec_lang['lpn_scncmp_current']='(বর্তমানে খোলা)';
$ec_lang['lpn_scncmp_note']='প্রতিটি দৃশ্যকল্প অঙ্কনের একটি কপি থেকে সমাধান করা হয়। এখানে কিছুই প্রকল্প পরিবর্তন করে না, এবং আপনি যে দৃশ্যকল্পে কাজ করছেন তা যেমন ছিল তেমনই থেকে যায়।';
$ec_lang['lpn_energy_over']='{time}-এর বর্ধিত সময়কাল সিমুলেশনের জন্য';
$ec_lang['lpn_energy_col_pump']='পাম্প';
$ec_lang['lpn_energy_col_running']='চালানোর %';
$ec_lang['lpn_energy_col_effic']='দক্ষ.';
$ec_lang['lpn_energy_col_avg_kw']='গড় kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_col_avg_kw_tip']='এই পাম্প চালু থাকাকালীন ব্যবহৃত গড় শক্তি। এটি নিষ্ক্রিয় সময়ের উপর গড় করা হয় না, তাই বর্ধিত সময়কাল সিমুলেশনের বেশিরভাগ সময় নিষ্ক্রিয় থাকা একটি পাম্পও চালু থাকাকালীন ব্যবহৃত শক্তিই দেখায়।';
$ec_lang['lpn_energy_col_peak_kw']='সর্বোচ্চ kW';
$ec_lang['lpn_energy_col_cost']='খরচ';
$ec_lang['lpn_energy_total_kwh']='ব্যবহৃত শক্তি';
$ec_lang['lpn_energy_total_energy_cost']='শক্তির খরচ';
$ec_lang['lpn_energy_peak_kw']='সর্বোচ্চ শক্তি ব্যবহার';
$ec_lang['lpn_energy_total_demand_charge']='সর্বোচ্চ চাহিদার খরচ';
$ec_lang['lpn_energy_total_cost']='মোট খরচ';

// ---- The Status report (ROADMAP Task 716) and the Full report (ROADMAP Task 715) --------------
// EPANET's own Report menu, Status and Full: Status lists what changed over an extended period
// simulation, in time order; Full lists every node and every link at every reporting time step.
// Both read the run's own frames (js/lpn-time.js), so neither is a second computation.
// **THE ROW AND THE BOX TITLE BOTH SAY "Status changes"** (Tom, 2026-10-07), so menu and box agree.
$ec_lang['lpn_reports_status']='অবস্থার পরিবর্তন';
$ec_lang['lpn_reports_status_tip']='সর্বশেষ বর্ধিত সময়কাল সিমুলেশনের EPANET টাইম স্টেপ থেকে পড়া অবস্থার পরিবর্তনের কালানুক্রমিক সারণি: পাম্প ও ভালভ খোলা বা বন্ধ হওয়া, ট্যাংক ভরা, খালি হওয়া, পূর্ণ হয়ে যাওয়া বা শুকিয়ে যাওয়া, এবং যে ধাপগুলো পুরোপুরি কনভার্জ করেনি।';
$ec_lang['lpn_status_title']='অবস্থার পরিবর্তন';
$ec_lang['lpn_status_needs_run']='অবস্থা প্রতিবেদন একটি বর্ধিত সময়কাল সিমুলেশনের সময় কী বদলেছে তা তালিকাভুক্ত করে। সেটিংস, হিসাব, সময়-এ মোট রান সময় নির্ধারণ করুন, গণনা করুন চাপুন, তারপর পানি, প্রতিবেদন, অবস্থার পরিবর্তন খুলুন।';
$ec_lang['lpn_status_empty']='এই রানের সময় কোনো অবস্থা পরিবর্তিত হয়নি।';
$ec_lang['lpn_status_col_event']='ঘটনা';
$ec_lang['lpn_status_opened']='{type} {id} এখন খোলা';
$ec_lang['lpn_status_closed']='{type} {id} এখন বন্ধ';
$ec_lang['lpn_status_filling']='{type} {id} এখন ভরাট হচ্ছে';
$ec_lang['lpn_status_emptying']='{type} {id} এখন খালি হচ্ছে';
$ec_lang['lpn_status_full']='{type} {id} এখন ভর্তি';
$ec_lang['lpn_status_dry']='{type} {id} এখন খালি';
$ec_lang['lpn_status_no_converge']='এই ধাপে হাইড্রোলিক সমাধান পুরোপুরি কনভার্জ করেনি; দেখানো সংখ্যাগুলো এর সর্বশেষ পুনরাবৃত্তির।';
$ec_lang['lpn_status_note']='টেবিল প্যানেল ও পূর্ণাঙ্গ প্রতিবেদন-এর মতোই একই বর্ধিত সময়কাল রান থেকে পড়া হয়। শুধু একটি পরিবর্তন তালিকাভুক্ত করা হয়, প্রতিটি ধাপ নয়।';

// Same rule as Status above: the row says "Full", the box says "Full report".
$ec_lang['lpn_reports_full']='পূর্ণাঙ্গ';
$ec_lang['lpn_reports_full_tip']='সর্বশেষ রানের প্রতিটি রিপোর্টিং টাইম স্টেপে সব নোড ও লিংকের সারণি';
$ec_lang['lpn_full_title']='পূর্ণাঙ্গ প্রতিবেদন';
$ec_lang['lpn_full_needs_run']='পূর্ণাঙ্গ প্রতিবেদন প্রতিটি প্রতিবেদন সময় ধাপে প্রতিটি নোড ও প্রতিটি লিংক তালিকাভুক্ত করে। গণনা করুন-এ ক্লিক করুন, তারপর পানি, প্রতিবেদন, পূর্ণাঙ্গ খুলুন।';
$ec_lang['lpn_full_note']='প্রতিটি প্রতিবেদন সময় ধাপে প্রতি নোড বা লিংকে একটি সারি, টেবিল প্যানেলে দেখানো এককে। নোড বা লিংকে এমন রাশি না থাকলে ঘরটি ফাঁকা। ডাউনলোড, কপি বা প্রিন্ট প্রতিটি সময় ধাপ বহন করে; নিচের টেবিলটি একবারে একটি দেখায়।';
$ec_lang['lpn_full_step_label']='সময় ধাপ';
$ec_lang['lpn_full_download_csv']='CSV ডাউনলোড করুন';
$ec_lang['lpn_full_print']='প্রতিবেদন প্রিন্ট করুন';
$ec_lang['lpn_full_col_time']='সময় (hr)';
$ec_lang['lpn_full_col_type']='ধরন';
$ec_lang['lpn_heading_unit']='{label} ({unit})';
$ec_lang['lpn_result_concentration_short']='ঘনমাত্রা';
$ec_lang['lpn_quality_named_concentration_short']='{chemical} ঘনমাত্রা';
$ec_lang['lpn_full_row_count']='সারি ({n})।';

// ---- The Calibration report (ROADMAP Task 601) -------------------------------------------------
// EPANET's Report > Calibration and its three tabbed pages, with EPANET's own column names (EPANET
// 2.2 manual, section 9.6). Mean error is EPANET's term for the mean ABSOLUTE difference. "Num obs"
// is EPANET's own column heading, kept short because results columns are narrow.
// lpn_calib_missing: keep in step with feat/profile-file's lpn_profile_file_missing (Task 604), the same sentence.
$ec_lang['lpn_reports_calib']='ক্যালিব্রেশন';
$ec_lang['lpn_reports_calib_tip']='একটি ক্যালিব্রেশন ফাইলের পরিমাপ করা মাঠ ডেটার সাথে সর্বশেষ রানের তুলনা করুন: পরিসংখ্যান, একটি সম্পর্ক প্লট, এবং গড়ের তুলনা।';
$ec_lang['lpn_calib_title']='ক্যালিব্রেশন প্রতিবেদন';
$ec_lang['lpn_calib_param']='প্যারামিটার';
$ec_lang['lpn_calib_param_tip']='ক্যালিব্রেশন ফাইল যে রাশিটি পরিমাপ করে। প্রতিটি প্যারামিটারের জন্য একটি করে ফাইল রাখা হয়।';
$ec_lang['lpn_calib_load']='ক্যালিব্রেশন ফাইল লোড করুন…';
$ec_lang['lpn_calib_load_tip']='একটি টেক্সট ফাইল, যার প্রতিটি লাইনে একটি স্থানের নাম, একটি সময় এবং একটি পরিমাপ করা মান থাকে। সময় সিমুলেশনের শুরু থেকে মাপা হয়, দশমিক ঘণ্টায় বা ঘণ্টা:মিনিটে। একটি সেমিকোলন মন্তব্য শুরু করে। শুধু একটি সময় ও একটি মান থাকা লাইন তার ওপরের স্থানের।';
$ec_lang['lpn_calib_none']='এই প্যারামিটারের জন্য কোনো ক্যালিব্রেশন ফাইল লোড করা নেই।';
$ec_lang['lpn_calib_session']='একটি ক্যালিব্রেশন ফাইল শুধু এই সেশনের জন্য রাখা হয়। এটি প্রকল্পের সাথে বা এই ডিভাইসে সংরক্ষিত হয় না।';
$ec_lang['lpn_calib_file']='{file}: পরিমাপ ({n}), স্থান ({m})।';
$ec_lang['lpn_calib_units']='ফাইলের মানগুলো এই প্রকল্পের একক অনুযায়ী পড়া হয়: {unit}।';
$ec_lang['lpn_calib_missing']='ফাইলে নাম আছে কিন্তু এই নেটওয়ার্কে নেই: {ids}।';
$ec_lang['lpn_calib_missing_count']='যেসব পরিমাপের স্থান এই নেটওয়ার্কে নেই সেগুলো বাদ দেওয়া হয়েছে: {n}।';
$ec_lang['lpn_calib_bad_lines']='যেসব লাইন পড়া যায়নি, বাদ দেওয়া হয়েছে: {lines}';
$ec_lang['lpn_calib_outside']='এই রান যে সময়গুলোর জন্য প্রতিবেদন করেছে তার বাইরের পরিমাপ বাদ দেওয়া হয়েছে: {n}।';
$ec_lang['lpn_calib_no_value']='যেসব পরিমাপের সময়ে কোনো গণনা করা মান নেই সেগুলো বাদ দেওয়া হয়েছে: {n}।';
$ec_lang['lpn_calib_single']='এটি একক-সময়কালের রান, তাই ফাইলে যে সময়ই দেওয়া থাকুক, প্রতিটি পরিমাপকে এর একমাত্র ফলাফলের সাথে তুলনা করা হয়।';
$ec_lang['lpn_calib_needs_run']='তুলনা করার মতো এখনও কোনো ফলাফল নেই। নেটওয়ার্ক হিসাব করা হলে প্রতিবেদনটি পূর্ণ হবে।';
$ec_lang['lpn_calib_no_pairs']='কোনো পরিমাপের তুলনা করা যায়নি, তাই প্লট করার কিছু নেই।';
$ec_lang['lpn_calib_tab_stats']='পরিসংখ্যান';
$ec_lang['lpn_calib_tab_corr']='সম্পর্ক প্লট';
$ec_lang['lpn_calib_tab_means']='গড়ের তুলনা';
$ec_lang['lpn_calib_col_location']='স্থান';
$ec_lang['lpn_calib_col_n']='পর্যবেক্ষণ সংখ্যা';
$ec_lang['lpn_calib_col_obs_mean']='পর্যবেক্ষিত গড়';
$ec_lang['lpn_calib_col_sim_mean']='গণনা করা গড়';
$ec_lang['lpn_calib_col_mean_err']='গড় ত্রুটি';
$ec_lang['lpn_calib_col_mean_err_tip']='প্রতিটি পর্যবেক্ষিত মান এবং একই সময়ের গণনা করা মানের মধ্যে পরম পার্থক্যগুলোর গড়।';
$ec_lang['lpn_calib_col_rms_err']='RMS ত্রুটি';
$ec_lang['lpn_calib_col_rms_err_tip']='রুট মিন স্কয়ার ত্রুটি: পর্যবেক্ষিত ও গণনা করা মানের মধ্যে পার্থক্যের বর্গগুলোর গড়ের বর্গমূল।';
$ec_lang['lpn_calib_network']='নেটওয়ার্ক';
$ec_lang['lpn_calib_corr_means']='গড়গুলোর মধ্যে সম্পর্ক: {r}';
$ec_lang['lpn_calib_corr_none']='গড়গুলোর মধ্যে সম্পর্ক: এর জন্য অন্তত দুটি স্থান লাগে যাদের গড় আলাদা।';
$ec_lang['lpn_calib_axis_obs']='পর্যবেক্ষিত: {q}';
$ec_lang['lpn_calib_axis_sim']='গণনা করা: {q}';
$ec_lang['lpn_calib_observed']='পর্যবেক্ষিত';
$ec_lang['lpn_calib_computed']='গণনা করা';
$ec_lang['lpn_calib_point']='{id}, {time}: পর্যবেক্ষিত {o}, গণনা করা {s}';
$ec_lang['lpn_calib_corr_note']='প্রতিটি বিন্দু একটি পরিমাপ। বিন্দুগুলো কর্ণ রেখার যত কাছে থাকে, গণনা করা মান পর্যবেক্ষিত মানের তত কাছাকাছি।';
$ec_lang['lpn_calib_ts_point']='{id}-এ পরিমাপ, {time}: {v}';
$ec_lang['lpn_calib_ts_note']='বলয়গুলো ক্যালিব্রেশন ফাইলের পরিমাপ করা মান।';
$ec_lang['lpn_energy_no_price']='বিদ্যুতের কোনো দাম বলা নেই, তাই এখানকার প্রতিটি খরচ শূন্য। সেটিংস, শক্তি-এর অধীনে একটি নির্ধারণ করুন।';
// The sibling of the line above, and the difference between them is the whole of Task 581: a file
// that states a price of zero is not a file that states no price, and the report must not say the
// second when the document says the first. All three EPA reference networks state zero.
$ec_lang['lpn_energy_price_zero']='এই নেটওয়ার্ক শূন্য দাম বলছে, তাই এখানকার প্রতিটি খরচ শূন্য। সেটিংস, শক্তি-এর অধীনে এটি পরিবর্তন করুন।';
$ec_lang['lpn_energy_curve_note']='এই পাম্পগুলো একটি দক্ষতার কার্ভের কথা বলে যাতে কোনো বিন্দু নেই: {ids}। এগুলো পুরো নেটওয়ার্কের জন্য নির্ধারিত দক্ষতায় চলেছে।';
// The Labels lists' two narrowest column headings, which are a column three characters wide each.
// The decimals column is headed by an EXAMPLE of what it does -- and the example is translatable
// because the DECIMAL SEPARATOR is a locale fact (Tom, 2026-08-18: "We could translate to '0,000'
// where needed"), not punctuation to copy. Write your own locale's separator; keep three decimals.
// "Drop" heads the priority column (Task 445): the number says the order values and labels are
// given up in, and the term of art, Priority, lives in the heading's own tip. It replaced an icon,
// so it must stay about as short as one -- a heading that needs a wider box is the wrong word.
$ec_lang['lpn_labels_col_decimals_example']='0.000';
$ec_lang['lpn_labels_col_drop']='বাদ';

// ---- Task 441 follow-up: the two symbology groups each carry a colour scheme -----------------
// A third sub-heading over the two controls that are about a node label and a link label alike.
// "Node and link" rather than "Both": it names the two things, which survives translation into a
// language with no single word for the pair.
$ec_lang['lpn_settings_sym_all']='নোড ও লিংক';
// THE RANGE ALLOCATION MODES, which decide where one colour stops and the next begins. Named for
// what they DO to the numbers, in the vocabulary QGIS, ArcGIS and every GIS textbook already use --
// a translator should reach for their own discipline's standard term rather than a literal
// rendering. Two carry the method's own proper name in brackets (Jenks is a person); keep it.
// "Pressure" is not an algorithm at all: it is a set of thresholds out of a design standard, and it
// is offered only while pressure is the quantity being coloured.
$ec_lang['lpn_color_mode_equal']='সমান ব্যবধান';
$ec_lang['lpn_color_mode_quantile']='কোয়ান্টাইল (সমান সংখ্যা)';
$ec_lang['lpn_color_mode_jenks']='স্বাভাবিক বিরতি (Jenks)';
$ec_lang['lpn_color_mode_stddev']='আদর্শ বিচ্যুতি';
$ec_lang['lpn_color_mode_pretty']='সুন্দর (গোলাকার)';
$ec_lang['lpn_color_mode_log']='লগারিদমিক';
$ec_lang['lpn_color_mode_manual']='নিজে নির্ধারিত';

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
$ec_lang['lpn_library_menu']='লাইব্রেরি';
// The three section names. Each is the word EPANET's own input file uses for the section, because
// that is the word every water-network user and every tutorial already has -- see the note in
// dev/scripts/glossary.json about deferring to a discipline's standard term.
$ec_lang['lpn_library_patterns']='প্যাটার্ন';
// **THE SYNONYMS ARE TOM'S OWN, GIVEN 2026-08-24**, which is the written permission this array
// requires. "Pattern" is the discipline's standard term and stays the label; the payload exists so
// a translator who cannot recover the concept from that one word has the shape of it.
//
// "Run" was on his list and he struck it the same day, on the collision: this page's Run is the
// button that plays an extended-period simulation back, so a translator reaching for their word for
// a program run would have named the wrong thing. Tom: *"Yes. It's not the best term."*
$ec_lang['lpn_library_patterns_tip']='একটি প্যাটার্ন হলো পুনরাবৃত্ত গুণকের একটি তালিকা। প্রতিটি একটি প্যাটার্ন সময়-ধাপের জন্য প্রযোজ্য, তাই এক ঘণ্টার ধাপে ২৪টি সংখ্যা এমন একটি দিন তৈরি করে যা পুনরাবৃত্ত হয়। ১.৫ গুণক সহ ১০ চাহিদা সেই মুহূর্তে ১৫ হয়ে যায়।';
$ec_lang['lpn_library_curves']='কার্ভ';
$ec_lang['lpn_library_curves_tip']='প্রবাহের বিপরীতে পাম্প হেড বা দক্ষতা, প্রবাহের বিপরীতে ভালভ ক্ষতি, অথবা গভীরতার বিপরীতে ট্যাংকের আয়তন';
// **CURVES IS AN EDITOR** (Task 586). It was a read-only report about pumps until the curves became
// document objects of their own, and the note said so; it now says what the box does and where a
// curve is pointed at an element from.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curves_note']='একটি কার্ভ একটি প্রকল্পের অংশ, এবং একটি পাম্প বা ভালভ তার নিজস্ব বৈশিষ্ট্যে জানায় সে কোনটি ব্যবহার করে। একাধিক উপাদান একই কার্ভ ব্যবহার করতে পারে, এবং এখানে সেটি পরিবর্তন করলে সবগুলোই বদলে যায়। একটি পাম্প হেড কার্ভের জন্য চালানো বিন্দুগুলোর মধ্য দিয়ে মেলানো একটি কার্ভ ব্যবহার করে; অন্য প্রতিটি ধরনের জন্য এটি দেখানো বিন্দুগুলোকে সরলরেখা দিয়ে যুক্ত করে।';
$ec_lang['lpn_library_curve_add']='একটি কার্ভ যোগ করুন';
// **THE HEADER READS LIKE EPANET'S OWN CURVE EDITOR** (Tom, 2026-09-05: *"Just to be parallel with
// EPANET, put pump ID (with new ID label above it) and Description on row/line 1 and Type selector
// and Equation (for pump head) on row/line 2."*). EPANET calls the control "Curve Type", so that is
// what it is called here; `lpn_library_curve_type_tip` above stays as its tip, where the longer sentence
// belongs.
$ec_lang['lpn_library_curve_type']='কার্ভের ধরন';
// **THE FIT, WRITTEN OUT, AND IT IS DERIVED AND STORED NOWHERE.** EPANET's curve editor prints the
// fitted equation under the type; this one prints the same thing for a pump head curve and nothing
// at all for a kind that has no equation, because a placeholder there would be a promise of an
// answer that does not exist.
$ec_lang['lpn_library_curve_equation']='সমীকরণ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curve_equation_tip']='বিন্দুগুলোর মধ্য দিয়ে মেলানো কার্ভ, এবং নিচের প্লটে আঁকা রেখা। এটি প্রতিবার দেখানোর সময় বিন্দুগুলো থেকে বের করা হয় এবং কখনো সংরক্ষণ করা হয় না, এবং এর সংখ্যাগুলো উপরের সারণি যে এককে দেখায় সেই এককে। বিল্ট-ইন সমাধানকারী এই সমীকরণের উপর চলে; EPANET সমাধানকারী বিন্দুগুলো নিজেই পড়ে।';
// **NOW A GRID, SO THIS SENTENCE IS ABOUT PASTING INTO ONE** (Tom, 2026-09-05: *"The line given is
// worse than EPANET, and it really can't take a spreadsheet paste."*). Shown once under the section
// heading rather than once per curve, so it is a note and no longer a tip.
$ec_lang['lpn_library_curve_values_tip']='স্প্রেডশিটে এক বা দুটি কলাম নির্বাচন করুন, কপি করুন, এবং প্রথম লক্ষ্য কক্ষে পেস্ট করুন। প্রয়োজন অনুযায়ী সারি যোগ হয়। কার্ভের নামসহ সরাসরি EPANET ফাইল থেকে কপি করা লাইনও পেস্ট করা যায়।';
// EPANET states a curve's description in the comment above its rows, and this page has read it and
// written it back since Task 586 without showing it to anybody.
$ec_lang['lpn_library_curve_remove_point']='এই বিন্দুটি সরিয়ে ফেলুন';
// The OUT direction of ROADMAP Task 186: two columns, tab separated, ready to paste into a
// spreadsheet. The prompt is what a browser that refuses the clipboard gets instead.
$ec_lang['lpn_library_curve_copy']='বিন্দুগুলো কপি করুন';
$ec_lang['lpn_library_curve_copy_tip']='প্রতিটি বিন্দু দুটি কলাম হিসেবে কপি করুন, স্প্রেডশিটে পেস্ট করার জন্য প্রস্তুত।';
$ec_lang['lpn_library_curve_copy_manual']='এই বিন্দুগুলো কপি করুন';
$ec_lang['lpn_library_curve_used_by']='এই কার্ভ ব্যবহার করা উপাদান';
$ec_lang['lpn_library_curve_unused']='কিছুই এই কার্ভ ব্যবহার করে না।';
// **A CURVE IN USE IS NOT DELETED.** A junction with no pattern still has a steady demand, so
// clearing a pattern reference is harmless; a pump with no curve is a lossless connection, so the
// same gesture would quietly turn a pumped system into an open one. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_curve_in_use']='এই কার্ভ যেসব উপাদান ব্যবহার করে ({count}): {ids}। আগে সেগুলোতে অন্য একটি কার্ভ নির্ধারণ করুন, তারপর এটি মুছুন।';
// The two column headings for a curve this page does not compute with -- a tank volume curve, or one
// a file stated that nothing here reads. Naming a quantity would be inventing one.
$ec_lang['lpn_library_curve_x']='X';
$ec_lang['lpn_library_curve_y']='Y';
// ---- THE PIPE TYPE LIBRARY (Task 465) --------------------------------------------------------
// A definition several pipes refer to for their physical properties. Bound by ID and never by name:
// a library that matches its items by LABEL re-points every reference the moment two labels collide
// (dev/pipe-library-design.md §4), so the picker shows the name and the document stores the id.
$ec_lang['lpn_library_pipetypes']='পাইপের ধরন';
$ec_lang['lpn_library_pipetypes_tip']='একটি পাইপের ধরন এমন একটি সংজ্ঞা যা একাধিক পাইপ তাদের ব্যাস, রুক্ষতা ও বিক্রিয়া সহগের জন্য নির্দেশ করতে পারে। সংজ্ঞা সম্পাদনা করলে এটি ব্যবহার করা প্রতিটি পাইপ সম্পাদিত হয়।';
// **WHAT A DEFINITION CONTAINS IS THE USER\'S CHOICE**, and the note has to say so: a type that
// states a roughness and no diameter is the way a real approved-materials table handles two ages of
// the same material, and it is the half of Tom\'s shape that makes the feature work.
$ec_lang['lpn_library_pipetypes_note']='প্রতিটি প্রকল্পের একটি আলাদা পাইপের ধরন লাইব্রেরি আছে। পাইপের ধরনের সংজ্ঞায় বৈশিষ্ট্য ফাঁকা রাখা যায়; যেমন, একটি পাইপের ধরন রাফনেস নির্দিষ্ট করতে পারে কিন্তু ব্যাস নয়। পাইপের ধরন পাইপের বৈশিষ্ট্যে পাইপে নির্ধারণ করা হয়। এখানে একটি সংজ্ঞা সম্পাদনা করলে তা উল্লেখকারী প্রতিটি পাইপ বদলায়।';
$ec_lang['lpn_library_pipetype_add']='একটি পাইপের ধরন যোগ করুন';
$ec_lang['lpn_library_pipetype_blank_tip']='একটি পাইপের ধরন সংজ্ঞায় খালি বৈশিষ্ট্য প্রতিটি পাইপের জন্য আলাদাভাবে প্রবেশ করানোর জন্য রাখা হয়।';
$ec_lang['lpn_library_pipetype_used_by']='এই ধরন ব্যবহার করা পাইপ';
$ec_lang['lpn_library_pipetype_unused']='কিছুই এই পাইপের ধরন ব্যবহার করে না।';
// A TYPE IN USE IS NOT DELETED, for the reason the curve above is not: deleting it would change the
// diameter and the roughness of every pipe that stated it, in silence. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_pipetype_in_use']='এই পাইপের ধরন যেসব পাইপ ব্যবহার করে ({count}): {ids}। মুছে ফেলার আগে এটি তাদের থেকে বিচ্ছিন্ন করুন।';
// The pipe popup\'s own selector and the two controls beside it.
$ec_lang['lpn_field_pipetype']='পাইপের ধরন';
$ec_lang['lpn_field_pipetype_tip']='প্রকল্প লাইব্রেরির যে পাইপের ধরন এই পাইপটি ব্যবহার করে। পাইপের ধরনে অন্তর্ভুক্ত বৈশিষ্ট্যগুলো এখানে সম্পাদনার জন্য নিষ্ক্রিয় থাকে। এখানে সম্পাদনা সক্রিয় করতে পাইপের ধরন থেকে বিচ্ছিন্ন করুন।';
$ec_lang['lpn_pipetype_none']='কোনো পাইপের ধরন বেছে নেওয়া হয়নি';
$ec_lang['lpn_pipetype_detach']='পাইপের ধরন থেকে বিচ্ছিন্ন করুন';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pipetype_detach_tip']='এই পাইপ তার ধরন থেকে যে মান পড়ে তা পাইপের মধ্যে কপি করুন এবং ধরন ব্যবহার বন্ধ করুন। পাইপের মান এখন বদলায় না, এবং এখন থেকে এই মানগুলো এখানে সম্পাদনা করা হয়।';
// ---- THE FITTINGS LIBRARY (ROADMAP Task 590, dev/pipe-library-design.md §3) ----
// A pipe's minor loss is a SUM of named fittings and quantities -- Crane Technical Paper 410's
// additive-K method, which is what Bentley's Minor Loss Collection and KYPipe's SigmaM both offer.
// Bound by id like the pipe types above it, and for the same Bentley finding.
$ec_lang['lpn_library_fittings']='ফিটিংস';
$ec_lang['lpn_library_fittings_tip']='স্থানীয় ক্ষতি সহগসহ ফিটিং, তালিকায় সাজানো';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_fittings_note']='প্রতিটি প্রকল্পের একটি আলাদা ফিটিংস লাইব্রেরি আছে। একটি ফিটিংস তালিকায় ফিটিং থাকে এবং প্রতিটির একটি পরিমাণ থাকে, আর তা যোগ হয়ে একটি স্থানীয় ক্ষতি সহগ হয়। পাইপ ও পাইপের ধরন উভয়ই একটি তালিকার উল্লেখ করতে পারে।';
// **WHERE THE OFFERED NUMBERS CAME FROM, STATED TO THE READER RATHER THAN ONLY IN THE SOURCE.** An
// unsourced coefficient is worse than none, because it looks authoritative; and a coefficient is a
// starting point, since the real one depends on the size and the make of the fitting. This names
// EPANET because the reader is looking at its numbers right now, which is the test that mention has
// to pass (dev/language-strings.md).
$ec_lang['lpn_library_fittings_source']='এখানে দেওয়া ফিটিংগুলো EPANET 2.2 ব্যবহারকারী নির্দেশিকার সারণি 3.3-এর তেরোটি। একটি বেছে নিলে এর সহগ সারিতে কপি হয়, যেখানে তা বদলানো যায়। সহগ ফিটিংয়ের আকার ও নির্মাতার ওপর নির্ভর করে, তাই সারণিকে চূড়ান্ত মান নয়, শুরুর বিন্দু হিসেবে ধরুন।';
$ec_lang['lpn_library_fittings_add']='একটি ফিটিংস তালিকা যোগ করুন';
$ec_lang['lpn_library_fittings_used_by']='এই ফিটিংস তালিকা ব্যবহার করা পাইপ';
$ec_lang['lpn_library_fittings_unused']='কিছুই এই ফিটিংস তালিকা ব্যবহার করে না।';
// A LIST IN USE IS NOT DELETED, for the reason a pipe type in use is not: it would change the minor
// loss of every pipe that referred to it, in silence. {count} and {ids} are placeholders (Task 193).
$ec_lang['lpn_library_fittings_in_use']='এই ফিটিংস তালিকা যেসব পাইপ ব্যবহার করে ({count}): {ids}। মুছে ফেলার আগে এটি তাদের থেকে বিচ্ছিন্ন করুন।';
// Importing libraries out of another project file (ROADMAP Task 611). ONE WIZARD, ONE DOOR: the
// Import libraries row under File, and nothing in the Libraries box (Tom, 2026-09-18: 'Remove
// buttons except at the File menu.'). The label and its tip name no particular library, because
// the FILE decides what is on offer rather than whatever section anybody was looking at.
$ec_lang['lpn_library_import']='লাইব্রেরি…';
$ec_lang['lpn_library_import_tip']='অন্য একটি প্রকল্প ফাইল বেছে নিন এবং সেখান থেকে সম্পূর্ণ লাইব্রেরি এই প্রকল্পে কপি করুন। যার নাম এখানে ইতিমধ্যে ব্যবহৃত হয়ে গেছে তা বাদ দিয়ে তালিকাভুক্ত করা হয়, তাই আপনার ইতিমধ্যে থাকা কিছুই পরিবর্তিত হয় না।';
// The chooser, which is step 2 of the wizard: what the chosen file turned out to hold. The count
// beside each name is the only thing on that screen that says what the file actually has in it.
$ec_lang['lpn_library_import_choose']='{file} থেকে কী কপি করবেন তা বেছে নিন';
$ec_lang['lpn_library_import_count']='{name} ({count})';
$ec_lang['lpn_library_import_note']='আপনি যে লাইব্রেরিগুলো টিক দেন সেগুলো সম্পূর্ণভাবে কপি করা হয়। পরে আপনি যা চান না তা মুছে ফেলুন, অন্য যেকোনো এন্ট্রি মোছার মতোই।';
$ec_lang['lpn_library_import_go']='ইম্পোর্ট করুন';
$ec_lang['lpn_library_import_no_libraries']='সেই প্রকল্প ফাইলে কপি করার মতো কোনো লাইব্রেরি নেই।';
$ec_lang['lpn_library_import_heading']='{file} থেকে ইম্পোর্ট করা হয়েছে';
$ec_lang['lpn_library_import_added']='কপি করা হয়েছে: {names}';
$ec_lang['lpn_library_import_conflict']='বাদ দেওয়া হয়েছে, কারণ এই প্রকল্পে ইতিমধ্যে একই নামে একটি আছে: {names}। এখানে কিছুই পরিবর্তিত হয়নি। দুটোই চাইলে যেকোনো একটির নাম পরিবর্তন করে আবার ইম্পোর্ট করুন।';
// Said under ONE library's heading in the receipt, where 'these' is that library. The whole-file
// case is lpn_library_import_no_libraries above, which has no heading over it to lean on.
$ec_lang['lpn_library_import_none']='সেই প্রকল্প ফাইলে কপি করার মতো এগুলোর কোনোটিই নেই।';
$ec_lang['lpn_library_import_curve_shape']='এই কার্ভগুলো ফাইলে যেমন লেখা ছিল ঠিক তেমন আমদানি করা হয়েছে, এবং এর প্রথম কলাম প্রতিটি বিন্দু থেকে পরের বিন্দুতে না বাড়া পর্যন্ত কোনো রান এর কোনোটি ব্যবহার করতে পারে না: {names}';
$ec_lang['lpn_library_import_needs_fittings']='এই পাইপের ধরনগুলো এমন একটি ফিটিংস তালিকার উল্লেখ করে যা এই প্রকল্পে নেই: {names}। এই উল্লেখগুলো সমাধান করতে একই ফাইল থেকে ফিটিংস লাইব্রেরি ইম্পোর্ট করুন।';
// Said in the CHOOSER, above the Import button, and never in the receipt: it is a fact to weigh
// before importing, not a note about what has already been done. A DISCLOSURE and not an offer to
// convert, because changing a unit on this page reinterprets a typed number rather than converting
// it, and a number that came from a file is the user's. {name} is the quantity, {mine} and {theirs}
// the two unit labels, each read off this project's own unit selector.
// WORDED BY TOM, 2026-09-18, after using it: 'This is too wordy and confusing. Have mercy on the
// humans.' It opens with the word Warning and says Not recommended because he wants the
// discouragement explicit; the per-quantity lines below carry the whole of the detail. Do not
// restore the longer explanation, and do not add a convert button it would read as offering.
$ec_lang['lpn_library_import_units']='সতর্কতা: একক মেলে না। যেমন আছে তেমনই ইম্পোর্ট করা হবে। সুপারিশ করা হয় না।';
$ec_lang['lpn_library_import_units_line']='{name}: এই প্রকল্প {mine} দেখায়, ফাইলটি {theirs} দেখায়।';
$ec_lang['lpn_fitting_qty']='পরিমাণ';
$ec_lang['lpn_fitting_name']='ফিটিং';
$ec_lang['lpn_fitting_k']='সহগ';
$ec_lang['lpn_fitting_add']='একটি ফিটিং যোগ করুন';
$ec_lang['lpn_fitting_remove']='সরান';
$ec_lang['lpn_fitting_total']='মোট স্থানীয় ক্ষতি সহগ, k';
// The pipe popup\'s own selector.
$ec_lang['lpn_field_fittings']='ফিটিংস তালিকা';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_fittings_tip']='প্রকল্প লাইব্রেরির ফিটিংসের একটি তালিকা। এর পরিমাণ ও সহগ যোগ হয়ে এই পাইপের স্থানীয় ক্ষতি সহগ হয়, এবং তখন সহগের বাক্সটি শুধু পড়ার জন্য থাকে। সহগ নিজে লিখতে এটি অনির্বাচিত রাখুন।';
$ec_lang['lpn_fittings_none']='কোনো ফিটিংস তালিকা বেছে নেওয়া হয়নি';
// EPANET 2.2 user manual, Table 3.3, Minor Loss Coefficients for Selected Fittings. THE MANUAL\'S
// OWN THIRTEEN NAMES, in its own order. CLAUDE.md: default to the EPANET terminology, since a
// hydraulic engineer has to recognise every one of these.
$ec_lang['lpn_fitting_globe']='গ্লোব ভালভ, সম্পূর্ণ খোলা';
$ec_lang['lpn_fitting_angle']='অ্যাঙ্গেল ভালভ, সম্পূর্ণ খোলা';
$ec_lang['lpn_fitting_swingcheck']='সুইং চেক ভালভ, সম্পূর্ণ খোলা';
$ec_lang['lpn_fitting_gate']='গেট ভালভ, সম্পূর্ণ খোলা';
$ec_lang['lpn_fitting_elbow_short']='ছোট ব্যাসার্ধের এলবো';
$ec_lang['lpn_fitting_elbow_medium']='মাঝারি ব্যাসার্ধের এলবো';
$ec_lang['lpn_fitting_elbow_long']='লম্বা ব্যাসার্ধের এলবো';
$ec_lang['lpn_fitting_elbow_45']='৪৫ ডিগ্রি এলবো';
$ec_lang['lpn_fitting_return_bend']='বদ্ধ রিটার্ন বেন্ড';
$ec_lang['lpn_fitting_tee_run']='স্ট্যান্ডার্ড টি, সরাসরি পথে প্রবাহ';
$ec_lang['lpn_fitting_tee_branch']='স্ট্যান্ডার্ড টি, শাখা পথে প্রবাহ';
$ec_lang['lpn_fitting_entrance']='বর্গাকার প্রবেশপথ';
// Tom, 2026-09-30, ruling sprint 2026-09-30-golf item 1: _syn = "All junctions" / "Selected junctions".
$ec_lang['lpn_fitting_exit']='প্রস্থান';
// THE ONE ROW THAT IS NOT THE MANUAL\'S: a fitting the table does not carry, whose coefficient the
// user states. Without it the picker would quietly refuse every fitting nobody could source.
$ec_lang['lpn_fitting_other']='অন্য ফিটিং';
// ---- THE EXPORT ALERT (ROADMAP Task 465 slice 5) ----
// The same discipline js/lpn-inp.js applies on IMPORT, pointed the other way: report the
// difference, never drop it silently. **TWO THINGS FLATTEN AND THEY DO NOT SHARE A MESSAGE** -- a
// pipe type loses its INDIRECTION while every number still goes out byte for byte, and a fittings
// list loses its ITEMISATION while the total goes out exactly as it stood. It names EPANET because
// the reader has just asked for an EPANET file, which is the test a mention has to pass.
$ec_lang['lpn_inp_export_flat_lead']='রপ্তানি করা EPANET ফাইলটি এই প্রকল্পের সংখ্যাগতভাবে সমতুল্য। কিন্তু এতে নিম্নলিখিত জিনিসগুলোর কোনো স্থান নেই:';
$ec_lang['lpn_inp_export_flat_types']='এখানকার পাইপ ({n}) পাইপের ধরনের ({t}) উল্লেখ করে। ফাইলে ওই প্রতিটি পাইপ সংখ্যাগুলোর নিজস্ব অনুলিপি বহন করে, তাই উত্তর একই থাকে। ফাইল যা ধারণ করতে পারে না তা হলো পাইপের ধরন নিজে, তাই একটি সংজ্ঞা এবং তা ব্যবহারকারী প্রতিটি পাইপের মধ্যকার যোগসূত্র শুধু প্রকল্প ফাইলে রেকর্ড থাকে।';
$ec_lang['lpn_inp_export_flat_coords']='একটি EPANET ফাইল প্রতিটি নোডের জন্য একটি অবস্থান ধারণ করে। এই দৃশ্যকল্প তাদের {n}টি অন্য কোথাও বসায়, এবং ফাইলে সেই অবস্থানগুলোই থাকে। অন্য প্রতিটি দৃশ্যকল্প তার অবস্থান শুধু প্রকল্প ফাইলে রাখে।';
$ec_lang['lpn_inp_export_flat_fittings']='একটি EPANET ফাইল আপনার প্রকল্প ফাইলের এলবো, ভালভ ও টি-এর তালিকা ধরে রাখতে পারে না। এখানকার পাইপের ({n}) স্থানীয় ক্ষতি সহগ একটি ফিটিংস তালিকা থেকে যোগ করা হয়। মোটটি ফাইলে ঠিক যেমন আছে তেমনই যায়, তাই উত্তরগুলো সম্পর্কে কিছুই পরিবর্তিত হয় না।';
$ec_lang['lpn_library_controls']='নিয়ন্ত্রণ';
$ec_lang['lpn_library_controls_tip']='একটি কন্ট্রোল হলো একটি বিবৃতি যা ট্যাংকের পানির স্তর, নোডের চাপ বা সময়ের ভিত্তিতে একটি লিংক খোলে বা বন্ধ করে, অথবা তার সেটিং বদলায়।';
// A verb and its object, not a bare "Add": a bare imperative is the hardest kind of string to
// translate well, and there are two of these buttons a few centimetres apart.
$ec_lang['lpn_library_pattern_add']='একটি প্যাটার্ন যোগ করুন';
$ec_lang['lpn_library_pattern_values']='গুণক';
$ec_lang['lpn_library_pattern_values_tip']='গুণকগুলো, ফাঁকা স্থান বা কমা দিয়ে আলাদা করা। আপনার কাছে থাকলে স্প্রেডশিট থেকে একটি কলাম পেস্ট করুন। তালিকাটি চালানো যতক্ষণ চলে ততক্ষণ পুনরাবৃত্ত হয়, তাই এটি পুরো চালানোটি ঢেকে রাখার দরকার নেই।';
// {n} values, {step} apart, covering {span}. Placeholders rather than three joined fragments
// (Task 193): the order of the three differs by language and a sandwich cannot express that.
$ec_lang['lpn_library_pattern_span']='গুণক: {n}, ব্যবধান {step}, {span} জুড়ে';
// Under the pattern graph, beside the clock-time row: the ordinal of each time period (1, 2, 3).
$ec_lang['lpn_library_pattern_axis_step']='ধাপ';
$ec_lang['lpn_library_pattern_none']='কোনো প্যাটার্ন নেই';
// The blank first option of a selector whose blank follows a project-wide default (a junction's or
// customer's demand pattern, a pump's price pattern and efficiency curve). Tom, 2026-10-04.
$ec_lang['lpn_choice_default']='ডিফল্ট';
$ec_lang['lpn_settings_default_pattern']='চাহিদার শুরুর প্যাটার্ন';
$ec_lang['lpn_settings_default_pattern_tip']='যে কোনো জাংশনের নিজস্ব প্যাটার্ন না থাকলে এটি ব্যবহার করে।';
$ec_lang['lpn_junction_pattern_unknown']='এই প্রকল্পে {id} ID-এর কোনো প্যাটার্ন নেই, তাই সংযোগস্থলটি যেমন ছিল তেমনই রাখা হয়েছে।';
$ec_lang['lpn_settings_default_pattern_none']='কোনোটি নয় (ধ্রুবক)';
$ec_lang['lpn_demand_pattern_default']='(ডিফল্ট: {id})';
$ec_lang['lpn_demand_pattern_constant']='(ধ্রুবক)';
$ec_lang['lpn_library_pattern_default_mark']='(ডিফল্ট)';
$ec_lang['lpn_library_pattern_default_tip']='ডিফল্ট চাহিদা প্যাটার্ন। সেটিংস, ডিফল্ট চাহিদা প্যাটার্ন-এ এটি বদলান।';
$ec_lang['lpn_library_pattern_default_deleted_to']='{id} প্যাটার্নটি ডিফল্ট চাহিদা প্যাটার্ন ছিল। প্যাটার্নবিহীন সংযোগস্থলগুলো এখন {now} প্যাটার্ন ব্যবহার করে।';
$ec_lang['lpn_library_pattern_default_deleted_none']='{id} প্যাটার্নটি ডিফল্ট চাহিদা প্যাটার্ন ছিল। প্যাটার্নবিহীন সংযোগস্থলগুলো এখন ধ্রুবক চাহিদা ব্যবহার করে।';
$ec_lang['lpn_library_pattern_default_deleted_also']='যে দৃশ্যকল্পগুলোও এটিকে তাদের ডিফল্ট হিসেবে ব্যবহার করত: {list}।';
$ec_lang['lpn_library_pattern_default_deleted_in']='প্যাটার্ন {id} এই দৃশ্যকল্পগুলোতে ডিফল্ট চাহিদা প্যাটার্ন ছিল: {list}।';
$ec_lang['lpn_library_control_add']='একটি নিয়ন্ত্রণ যোগ করুন';
// THE KEYWORDS IN THE EXAMPLES ARE NOT TRANSLATED and must be left exactly as they are: LINK,
// OPEN, CLOSED, IF, NODE, ABOVE, BELOW, AT, TIME and CLOCKTIME are what the reader types into the
// box, and the page reads back only those words. Translate the sentence around them.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_control_tip']='EPANET সিনট্যাক্স ব্যবহার করে একটি একক লাইনের নিয়ম। প্রকল্পের একক ধারাবাহিকভাবে ব্যবহার করুন। মূল শব্দগুলো (কীওয়ার্ড) অবশ্যই ইংরেজিতে হতে হবে। উদাহরণ: LINK 12 CLOSED IF NODE 23 ABOVE 20 (ট্যাংক 23-এর স্তর 20 ft ছাড়িয়ে গেলে Link 12 বন্ধ হয়ে যাবে); LINK 12 OPEN IF NODE 130 BELOW 30 (Node 130-এ চাপ 30 psi-এর নিচে নামলে Link 12 খুলে যাবে); LINK PUMP02 1.5 AT TIME 16 (সিমুলেশন শুরুর 16 ঘণ্টা পর PUMP02 পাম্পের আপেক্ষিক গতি 1.5-এ নির্ধারিত হয়); LINK 12 CLOSED AT CLOCKTIME 10 AM LINK 12 OPEN AT CLOCKTIME 8 PM (দুটি নিয়ম: পুরো সিমুলেশন জুড়ে Link 12 বারবার সকাল 10টায় বন্ধ এবং রাত 8টায় খোলা হয়)';
$ec_lang['lpn_library_control_ok']='✓ বোঝা গেছে';
$ec_lang['lpn_library_control_bad']='⚠ বোঝা যায়নি';
$ec_lang['lpn_library_control_missing']='⚠ এই নেটওয়ার্কে {id} নামে কিছু নেই';
$ec_lang['lpn_library_rules']='নিয়ম';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rules_tip']='পানির স্তর, চাপ, প্রবাহ বা সময় একটি নির্ধারিত মানে পৌঁছালে একটি রুল একটি লিংক খোলে বা বন্ধ করে, অথবা তার সেটিং বদলায়। একটি রুল একাধিক শর্ত পরীক্ষা করতে পারে এবং শর্ত মিথ্যা হলে কোন ক্রিয়া নেওয়া হবে তাও নির্দিষ্ট করতে পারে।';
$ec_lang['lpn_library_rule_add']='একটি নিয়ম যোগ করুন';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rule_tip']='প্রতি লাইনে একটি ধারা। "ALL CAPS" উদাহরণসহ বর্ণনা নিচে। লাইন 1: রুলের নাম, "RULE 1"। লাইন 2: একটি শর্ত, "IF TANK 2 LEVEL BELOW 17.1"। লাইন 3: একটি ক্রিয়া, "THEN PUMP 9 STATUS IS OPEN"। লাইন 4: একটি অগ্রাধিকার, "PRIORITY 1"। একাধিক শর্ত পরীক্ষা করতে "AND" বা "OR" লাইন যোগ করুন, এবং শর্ত মিথ্যা হলে ক্রিয়া নির্দিষ্ট করতে "ELSE" লাইন যোগ করুন। একটি শর্ত নোডে LEVEL, HEAD, GRADE, PRESSURE বা DEMAND, লিংকে FLOW, STATUS বা SETTING, অথবা SYSTEM-এ TIME ও CLOCKTIME পড়তে পারে। প্রকল্পের এককগুলো সামঞ্জস্যপূর্ণভাবে ব্যবহার করুন। কিওয়ার্ড ইংরেজিতে থাকতে হবে।';
$ec_lang['lpn_library_rule_ok']='✓ এই নিয়মটি পড়া হয়েছে';
$ec_lang['lpn_library_rule_bad']='⚠ এই নিয়মটি পড়া যায়নি';
// PER JUNCTION, so it is in the property popup and not in this box -- the Settings rule ("if it is
// for the entire project it is in Settings") drawn on its other side. Without it a pattern you
// author can only be used by making it the default one, which is not what a library is for.
// TWO DIFFERENT QUANTITIES, and the page shows both (Tom, 2026-08-25). The BASE demand is the
// number the user typed or the file stated; the DEMAND is that number with its pattern applied at
// the moment on the clock, which is what the pipes around the node actually carry. Reading Net3's
// junctions as "Demand" while the pipes carried 1.34 times as much made a labelling defect look
// like a solver defect. 'Demand' itself stays bpn_demand -- the concept-level label reuse this page
// already makes for it.
$ec_lang['lpn_field_base_demand']='মূল চাহিদা';
// **REWORDED BY TOM, 2026-08-27**, for demand categories (Task 468): a junction's base demand is a
// LIST now, so "the base demand multiplied by its pattern" was true only of a one-category
// junction. The first sentence is his wording verbatim; the second is the one that was already
// there and is untouched, because it says the other thing this tip exists for -- that the number
// is a RESULT and not a field. The key has never been translated, so the reword cost nothing.
$ec_lang['lpn_result_demand_tip']='প্রদর্শিত টাইম স্টেপে এই নোড যে প্রবাহ নেয়: প্রতিটি মূল চাহিদা তার নিজস্ব প্যাটার্ন দিয়ে গুণ করে যোগ করা। এটি একটি ফলাফল, ইনপুট নয়।';
$ec_lang['lpn_field_demand_pattern']='চাহিদার প্যাটার্ন';
// A JUNCTION’S DEMAND IS A LIST (Task 468). The PATTERN says what KIND of user this is
// (“residential”); the CATEGORY says WHO it is (“Elm Acres”). Nothing validates a category and there
// is no list to choose one from, which is why the tip describes it rather than instructing.
$ec_lang['lpn_demand_add']='চাহিদা শ্রেণি যোগ করুন';
$ec_lang['lpn_demand_remove']='এই চাহিদা সরান';
// A RESERVOIR AND A PUMP TAKE A PATTERN TOO, on the same rule: whole-project settings live in the
// Libraries box, one asset’s own choice lives in its property popup.
$ec_lang['lpn_field_head_pattern']='হেডের প্যাটার্ন';
$ec_lang['lpn_field_head_pattern_tip']='রান জুড়ে এই জলাধারের পানির স্তরের প্যাটার্ন। ওপরের হেডকে প্যাটার্ন দিয়ে গুণ করা হয়।';
$ec_lang['lpn_field_pump_speed']='আপেক্ষিক গতি';
$ec_lang['lpn_field_pump_speed_tip']='পাম্পের প্রকাশিত কর্মক্ষমতা কার্ভ তৈরিতে ব্যবহৃত ঘূর্ণন গতির সাপেক্ষে। গতির প্যাটার্ন থাকলে উপেক্ষা করা হয় (স্কেল করা হয় না)।';
$ec_lang['lpn_field_speed_pattern']='গতির প্যাটার্ন';
$ec_lang['lpn_field_speed_pattern_tip']='প্যাটার্নের প্রতিটি এন্ট্রি কোনো ভিত্তি মান স্কেল করার বদলে রানের সেই অংশের আপেক্ষিক গতি দেয়।';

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
$ec_lang['lpn_search_menu']='নাম দিয়ে একটি জায়গা খুঁজুন…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_search_tip']='প্রথমবার ব্যবহারে অনুমতি চাওয়া হয়, কারণ অনুসন্ধান OpenStreetMap স্থান-নাম সেবায় পাঠানো হয়।';
$ec_lang['lpn_search_bar']='নাম দিয়ে খুঁজুন…';
// The four paragraphs of the ask: what is sent and to whom; why this is a separate question from
// the map pictures; the question itself; and what a no costs (nothing).
$ec_lang['lpn_search_consent_1']='স্থানের নাম দিয়ে অনুসন্ধান আপনার লেখা শব্দগুলো nominatim.openstreetmap.org-এ পাঠায়, যা OpenStreetMap Foundation-এর বিনামূল্যের স্থান-নাম সেবা।';
$ec_lang['lpn_search_consent_2']='এটি আপনার প্রকল্পের পেছনের রাস্তার মানচিত্র ছবির সেবা থেকে আলাদা একটি সেবা। ছবিগুলো শুধু জানায় আপনি কোথায় দেখছেন। একটি অনুসন্ধান জানায় আপনি কী লিখেছেন। স্থান-নাম সেবা আপনার অনুসন্ধানের শব্দ ও আপনার IP ঠিকানা পাবে। আমরা আর কিছু পাঠাই না, এবং আপনার অনুসন্ধানের কোনো রেকর্ড রাখি না।';
$ec_lang['lpn_search_consent_3']='আমরা কি আপনার খোঁজগুলো স্থান-নাম সেবায় পাঠাতে পারি?';
$ec_lang['lpn_search_consent_4']='আপনি না বললে, এই পাতার বাকি সবকিছু এখন যেমন কাজ করছে ঠিক তেমনই কাজ করতে থাকবে, একটি অক্ষাংশ ও দ্রাঘিমাংশে যান সহ। আমরা একটি হ্যাঁ মনে রাখি যাতে আবার জিজ্ঞাসা করতে না হয়। একটি না মোটেও সংরক্ষণ করা হয় না।';
$ec_lang['lpn_search_refused']='স্থান-নাম অনুসন্ধান বন্ধ আছে, এবং কিছু পাঠানো হয়নি। একটি অক্ষাংশ ও দ্রাঘিমাংশে যান কমান্ড এখনও কাজ করে।';
$ec_lang['lpn_search_prompt']='নাম দিয়ে একটি জায়গা খুঁজুন। একটি শহর, রাস্তা, চিহ্নিত স্থান — উদাহরণস্বরূপ: Petaluma, California';
$ec_lang['lpn_search_empty']='অনুসন্ধানের জন্য একটি স্থানের নাম লিখুন।';
$ec_lang['lpn_search_working']='খোঁজা হচ্ছে…';
$ec_lang['lpn_search_busy']='একটি অনুসন্ধান ইতিমধ্যে চলছে। শেষ হওয়া পর্যন্ত অপেক্ষা করুন।';
$ec_lang['lpn_search_choose']='একাধিক জায়গা মিলেছে। কোনটি?';
$ec_lang['lpn_search_nochoice']='কিছুই বেছে নেওয়া হয়নি, তাই মানচিত্র সরেনি।';
$ec_lang['lpn_search_badchoice']='এটি তালিকার সংখ্যাগুলোর একটি নয়।';
$ec_lang['lpn_search_none']='সেই নামে কিছু পাওয়া যায়নি।';
// Five different failures, five different next actions. Keep them distinct in translation too --
// "search failed" for all five is exactly what this set exists to avoid.
$ec_lang['lpn_search_rate']='স্থান-নাম সেবা অনুরোধের হার সীমিত করেছে। এক মিনিট অপেক্ষা করে আবার চেষ্টা করুন।';
$ec_lang['lpn_search_http']='স্থান-নাম সেবা একটি ত্রুটি ফেরত দিয়েছে।';
$ec_lang['lpn_search_timeout']='স্থান-নাম সেবা সময়মতো সাড়া দেয়নি। এই পেজের বাকি সবকিছু এটি ছাড়াই কাজ করে।';
$ec_lang['lpn_search_unreadable']='স্থান-নাম সেবা এমন একটি উত্তর ফেরত দিয়েছে যা এই পেজ পড়তে পারেনি।';
$ec_lang['lpn_search_offline']='আমরা স্থান-নাম সেবাটিতে পৌঁছাতে পারিনি। আপনি হয়তো অফলাইনে আছেন। এই পাতার বাকি সবকিছু এটি ছাড়াই কাজ করে, একটি অক্ষাংশ ও দ্রাঘিমাংশে যান সহ।';
$ec_lang['lpn_search_toofast']='স্থান-নাম সেবা প্রতি সেকেন্ডে একটি অনুসন্ধানের অনুমতি দেয়। কিছুক্ষণ পরে আবার চেষ্টা করুন।';
$ec_lang['lpn_search_nofetch']='এই ব্রাউজার স্থান-নাম সেবাটিতে পৌঁছাতে পারে না।';
// Shown three times -- the menu tip, the confirm and the result notice -- so that the three cannot
// drift into three different claims about the same data. One sentence, translated once.
$ec_lang['lpn_terrain_accuracy']='Mapbox এটি অনেক সর্বজনীন উচ্চতা ডেটাসেট থেকে সংযোজন করে, তাই এর নির্ভুলতা অবস্থানের ওপর নির্ভর করে। যেখানে জাতীয় লিডার জরিপ আছে, যেমন যুক্তরাষ্ট্রের অনেক জায়গায় USGS 3DEP এবং অন্যত্র তার সমতুল্য, সেখানে এটি অনুভূমিকভাবে 1 মিটারের চেয়ে ভালো এবং উল্লম্বভাবে মিটারের কয়েক দশমাংশ হতে পারে। যেখানে শুধু বৈশ্বিক ডেটা আছে, সেখানে এটি অনুভূমিকভাবে প্রায় 30 মিটার এবং উল্লম্বভাবে কয়েক মিটার। কোন উৎস প্রযোজ্য তা Mapbox জানায় না। এটিকে জরিপ নয়, কনটুর মানচিত্র হিসেবে ধরুন, এবং ডিজাইন যে মানের ওপর নির্ভর করে তা যাচাই করুন।';
$ec_lang['lpn_terrain_consent_1']='উচ্চতা পূরণ করলে, যে প্রতিটি নোডের একটি উচ্চতা দরকার তার অবস্থান — এর অক্ষাংশ ও দ্রাঘিমাংশ — api.mapbox.com-এ পাঠানো হয়, সেখানকার ভূমির উচ্চতা জানতে।';
$ec_lang['lpn_terrain_consent_2']='এটি আপনার প্রকল্পের পেছনের মানচিত্র চিত্র থেকে আলাদা একটি বিষয়। সেই চিত্রগুলো শুধু বলে আপনি কোথায় দেখছেন। এই অবস্থানগুলো হলো আপনার নেটওয়ার্ক নিজেই। Mapbox সেই স্থানাঙ্ক ও আপনার IP ঠিকানা পাবে। আমরা আর কিছু পাঠাই না: কোনো নাম নয়, কোনো পাইপ নয়, কোনো প্রকল্প নয়। আমরা এর কোনো রেকর্ড রাখি না, এবং এই প্রশ্নের আপনার উত্তর ছাড়া এই ডিভাইসে কিছুই সংরক্ষণ করা হয় না।';
$ec_lang['lpn_terrain_consent_3']='আমরা কি আপনার নোডগুলোর অবস্থান Mapbox-এ পাঠাতে পারি?';
$ec_lang['lpn_terrain_consent_4']='আপনি না বললে এই পেজের বাকি সবকিছু ঠিক এখনকার মতোই কাজ করে, এবং আগের মতো হাতে উচ্চতা লেখা যায়। আমরা হ্যাঁ মনে রাখি, যাতে আবার জিজ্ঞাসা করতে না হয়। না মোটেই সংরক্ষণ করা হয় না।';
$ec_lang['lpn_terrain_refused']='উচ্চতা পূরণ করা হয়নি, এবং কিছু পাঠানো হয়নি। আগের মতো হাতে লেখা যায়।';
// {n} is a whole number, {k} a whole number, {v} an elevation with its unit, {m} and {f} whole
// numbers. Substituted, never concatenated.
$ec_lang['lpn_terrain_confirm']='Mapbox DEM থেকে {n}টি নোডের উচ্চতা পূরণ করবেন?';
$ec_lang['lpn_terrain_confirm_default_1']='প্রতিটি নোডের ইতিমধ্যে একটি উচ্চতা আছে, এবং তাদের {n}টি এখনও {v}-তে, যা আপনার লেখা মান নয়, বরং নতুন নোড যে উচ্চতা নিয়ে শুরু হয় সেটি।';
$ec_lang['lpn_terrain_confirm_default_2']='সেই নোডগুলোর ({n}) উচ্চতা Mapbox DEM-এর মান দিয়ে প্রতিস্থাপন করবেন?';
$ec_lang['lpn_terrain_keep']='{k}টি নোডের ইতিমধ্যে একটি উচ্চতা আছে এবং সেগুলো বদলানো হবে না।';
$ec_lang['lpn_terrain_undo']='একবার পূর্বাবস্থায় ফেরান (Ctrl-Z) সবগুলোই ফিরিয়ে আনে।';
$ec_lang['lpn_terrain_requests']='{n}টি অনুরোধ api.mapbox.com-এ।';
$ec_lang['lpn_terrain_busy']='উচ্চতা ইতিমধ্যে পূরণ করা হচ্ছে। তা শেষ হওয়া পর্যন্ত অপেক্ষা করুন।';
$ec_lang['lpn_terrain_offmap']='এই নোডগুলোর অবস্থান ভূমিরূপ মানচিত্রের মধ্যে নেই, তাই কিছু পাঠানো হয়নি।';
$ec_lang['lpn_terrain_too_wide']='এই নোডগুলো পৃথিবীর এত বড় অংশ জুড়ে যে একটি অপারেশনে পড়া যায় না ({n}টি টাইল অনুরোধ)। কিছু পাঠানো হয়নি।';
$ec_lang['lpn_terrain_cancelled']='কিছু পরিবর্তিত হয়নি এবং কিছু পাঠানো হয়নি।';
$ec_lang['lpn_terrain_nofetch']='এই ব্রাউজার ভূমিরূপ সেবাটিতে পৌঁছাতে পারে না।';
$ec_lang['lpn_terrain_working']='ভূমির স্তর পড়া হচ্ছে…';
// {status} is a number the service sent back, such as 403.
$ec_lang['lpn_terrain_denied']='ভূমিরূপ সেবাটি অনুরোধ প্রত্যাখ্যান করেছে ({status}), তাই কোনো উচ্চতা পরিবর্তিত হয়নি। এই সাইটটি যে Mapbox টোকেন ব্যবহার করে তা আপনি যে ওয়েব ঠিকানায় আছেন তা অনুমোদন নাও করতে পারে।';
$ec_lang['lpn_terrain_failed']='আমরা ভূমিরূপ সেবাটিতে পৌঁছাতে পারিনি, তাই কোনো উচ্চতা পরিবর্তিত হয়নি। আপনি হয়তো অফলাইনে আছেন। এই পাতার বাকি সবকিছু এটি ছাড়াই কাজ করে।';
// A 429 is the service asking us to slow down. It is not a refusal and not a lost network, so it
// gets its own sentence: the same request works in a minute.
$ec_lang['lpn_terrain_rate_limited']='ভূমিরূপ সেবা অনুরোধের হার সীমিত করেছে (429), তাই কোনো উচ্চতা বদলানো হয়নি। এক মিনিট পরে আবার চেষ্টা করুন।';
// Any other status the service sent back. {status} is that number.
$ec_lang['lpn_terrain_http']='ভূভাগ পরিষেবা একটি ত্রুটি ({status}) দিয়ে উত্তর দিয়েছে, তাই কোনো উচ্চতা পরিবর্তিত হয়নি। আপনার নেটওয়ার্কে কোনো সমস্যা নেই।';
// Said when the nodes asked about have no position on the Earth at all, which is what a projected
// project reports when this page has no transform for its coordinate system.
$ec_lang['lpn_terrain_no_place']='সেই নোডগুলোর কোনোটিরই পৃথিবীতে অবস্থান নেই, তাই কিছুই পাঠানো হয়নি এবং কোনো উচ্চতা পরিবর্তিত হয়নি। ভূপৃষ্ঠ পড়তে অক্ষাংশ ও দ্রাঘিমাংশে একটি প্রকল্প প্রয়োজন, অথবা এমন একটি প্রক্ষেপণে যা এই পৃষ্ঠা বসাতে পারে।';
$ec_lang['lpn_terrain_done']='{n}টি উচ্চতা পূরণ করা হয়েছে।';
$ec_lang['lpn_terrain_missed']='{m}টি পড়া যায়নি এবং এখনও ফাঁকা আছে।';
$ec_lang['lpn_terrain_partial']='{f}টি ভূমিরূপ টাইল সাড়া দেয়নি।';
$ec_lang['lpn_terrain_will_ids']='এই নোডগুলো একটি উচ্চতা পাবে: {ids}';
$ec_lang['lpn_terrain_keep_ids']='সেই নোডগুলো হলো: {ids}';
$ec_lang['lpn_terrain_filled_ids']='এই নোডগুলো একটি উচ্চতা পেয়েছে: {ids}';
$ec_lang['lpn_terrain_blank_ids']='এই নোডগুলোর এখনও কোনো উচ্চতা নেই: {ids}';
$ec_lang['lpn_terrain_ids_more']='{ids}, এবং আরও {n}টি';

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
$ec_lang['lpn_analyze_menu']='বিশ্লেষণ';
$ec_lang['lpn_analyze_menu_tip']='যেসব বিশ্লেষণ নেটওয়ার্কের একটি কপির ওপর চলে: প্রতিটি সংযোগস্থলে অগ্নিনির্বাপণ প্রবাহ, প্রতিটি পাইপ, পাম্প ও ভালভের ক্ষতি, এবং বাড়ানো বা কমানো চাহিদা।';
$ec_lang['lpn_ff_menu']='অগ্নিনির্বাপণ প্রবাহ বিশ্লেষণ…';
$ec_lang['lpn_ff_menu_tip']='অগ্নিনির্বাপণ প্রবাহের জন্য নির্বাচিত প্রতিটি সংযোগস্থল পরীক্ষা করুন, এবং সিস্টেমের বাকি অংশে প্রভাব যাচাই করুন';
$ec_lang['lpn_ff_title']='অগ্নিনির্বাপণ প্রবাহ বিশ্লেষণ';
$ec_lang['lpn_ff_intro']='প্রতিটি সংযোগস্থল পালাক্রমে তার বিদ্যমান চাহিদার ওপর একটি অগ্নিনির্বাপণ প্রবাহ টানে। রানটি পর্দায় দেখানো টাইম স্টেপে নেটওয়ার্কের একটি কপি ব্যবহার করে, তাই প্রকল্পের কিছুই বদলায় না।\n\nপ্রকল্পে বর্ধিত সময়কাল সিমুলেশন থাকলে, পরীক্ষা করা প্রতিবেদন ধাপ শর্তটি বেছে নেয়: পর্দায় দেখানো টাইম স্টেপ, একটি বেছে নেওয়া প্রতিবেদন ধাপ, পরীক্ষা করা সংযোগস্থলগুলোর মধ্যে সর্বনিম্ন চাপের প্রতিবেদন ধাপ, অথবা প্রতিটি প্রতিবেদন ধাপ। শেষ বিকল্পটি প্রতিটি প্রতিবেদন ধাপে সেই ধাপের ট্যাংক স্তর, চাহিদা প্যাটার্ন ও লিংক অবস্থা নিয়ে সুইপ চালায়, এবং প্রতিটি সংযোগস্থলকে তার নিজস্ব সবচেয়ে খারাপ ধাপে, অর্থাৎ সর্বনিম্ন প্রাপ্য প্রবাহের ধাপে, সর্বনিম্ন প্রবাহের ধাপ কলামে দেখায়।\n\nঅগ্নিনির্বাপণ প্রবাহ সাধারণত সর্বোচ্চ দিনের চাহিদায় পরীক্ষা করা হয়, তাই আগে নেটওয়ার্ককে সেই অবস্থায় নিয়ে যান।\n\nপরীক্ষিত প্রতিটি সংযোগস্থলে সমগ্র নেটওয়ার্কের প্রায় 16টি সমাধান লাগে, তাই বড় সিস্টেমে কয়েক মিনিট লাগে: রান করার আগে সংযোগস্থলগুলো বেছে নিন, এবং আংশিক ফলাফল রাখতে যেকোনো সময় থামান।';
$ec_lang['lpn_ff_scope']='যেসব সংযোগস্থল পরীক্ষা করতে হবে';
$ec_lang['lpn_ff_all']='সব সংযোগস্থল';
$ec_lang['lpn_ff_selected']='নির্বাচিত সংযোগস্থল';
$ec_lang['lpn_ff_no_junctions']='এই প্রকল্পে এখনও কোনো সংযোগস্থল নেই, তাই পরীক্ষা করার মতো কিছু নেই।';
$ec_lang['lpn_ff_no_selection']='কোনো সংযোগস্থল নির্বাচিত নেই। সংযোগস্থল নির্বাচন করুন, অথবা সব সংযোগস্থল বেছে নিন।';
$ec_lang['lpn_ff_skipped']='{n}টি নির্বাচিত উপাদান জাংশন নয়, তাই সেগুলো পরীক্ষা করা হয়নি।';
$ec_lang['lpn_ff_required']='প্রয়োজনীয় অগ্নিনির্বাপণ প্রবাহ';
$ec_lang['lpn_ff_required_tip']='প্রযোজ্য ফায়ার কোড বা ফায়ার কর্তৃপক্ষের দাবি অনুযায়ী একটি হাইড্রেন্টে প্রয়োজনীয় প্রবাহ। কোনো সংযোগস্থলের জন্য প্রয়োজনীয় অগ্নিনির্বাপণ প্রবাহ লেখা না থাকলে প্রতিটি সংযোগস্থল এই মানের বিপরীতে পরীক্ষা করা হয়।';
$ec_lang['lpn_ff_required_own']='যেসব সংযোগস্থলের আলাদা প্রয়োজনীয় অগ্নিনির্বাপণ প্রবাহ আছে, সেগুলো এর বদলে সেই মানের বিপরীতে পরীক্ষা করা হয়। তাদের সংখ্যা: {n}।';
$ec_lang['lpn_ff_required_node_tip']='এই সংযোগস্থল যে ভূমি ব্যবহারকে সেবা দেয় তার জন্য এখানে প্রয়োজনীয় অগ্নিনির্বাপণ প্রবাহ, প্রযোজ্য ফায়ার কোড বা ফায়ার কর্তৃপক্ষ থেকে। অগ্নিনির্বাপণ প্রবাহ বিশ্লেষণ বাক্সের মানের বিপরীতে সংযোগস্থলটি পরীক্ষা করতে এটি ফাঁকা রাখুন।';
$ec_lang['lpn_ff_residual']='ধরে রাখতে হবে এমন অবশিষ্ট চাপ';
$ec_lang['lpn_ff_residual_tip']='অগ্নিনির্বাপণ প্রবাহ সরবরাহ করার সময়ও সংযোগস্থলটিকে যে চাপ ধরে রাখতে হবে। AWWA M31 ও NFPA 291-এ ২০ psi (১৪০ kPa) ব্যবহার করা হয়।';
$ec_lang['lpn_ff_design']='ডিজাইন যাচাই (সিস্টেমে প্রভাব)';
$ec_lang['lpn_ff_design_tip']='সংযোগস্থলটি প্রবাহ সরবরাহ করতে পারে কিনা তার থেকে আলাদা একটি প্রশ্ন: সেখানে সেই প্রবাহ টানলে অন্য কোনো সংযোগস্থল কি তার সর্বনিম্ন চাপের নিচে নামে, বা কোনো পাইপ কি তার বেগের সীমা ছাড়ায়? এই যাচাইয়ে কোনো বাড়তি হিসাব লাগে না।';
$ec_lang['lpn_ff_design_off']='নেই';
$ec_lang['lpn_ff_design_all']='সব';
$ec_lang['lpn_ff_design_selected']='নির্বাচিত';
$ec_lang['lpn_ff_design_no_selection']='ডিজাইন যাচাইয়ের পরিসর নির্বাচিত-তে সেট করা আছে, কিন্তু কোনো উপাদান নির্বাচিত নেই। মানচিত্রে উপাদান নির্বাচন করুন, অথবা সব বেছে নিন।';
$ec_lang['lpn_ff_minpressure']='অনুমোদিত সর্বনিম্ন সিস্টেম চাপ';
$ec_lang['lpn_ff_minpressure_tip']='অন্য একটি সংযোগস্থল তার অগ্নিনির্বাপণ প্রবাহ টানার সময় যে সংযোগস্থল এর নিচে নেমে যায় তা একটি ডিজাইন সমস্যা হিসেবে প্রতিবেদন করা হয়।';
$ec_lang['lpn_ff_maxvelocity']='অনুমোদিত সর্বোচ্চ বেগ';
$ec_lang['lpn_ff_maxvelocity_tip']='অগ্নিনির্বাপণ প্রবাহ টানার সময় এর উপরে চলা একটি পাইপ একটি ডিজাইন সমস্যা হিসেবে প্রতিবেদন করা হয়।';
// HOW HYDRANT LOSSES ARE ACCOUNTED FOR, STATED IN THE INTERFACE rather than left to be assumed
// (Tom, 2026-08-25: "I want to be very explicit and transparent... about how we account if at all
// for hydrant losses beyond the node."). IT LEADS WITH THE METHOD, NOT WITH THE ABSENCE: Tom read
// the first wording as "no losses are accounted for at the raw node", which is a hole in the tool
// rather than the deliberate and standard choice it actually is.
$ec_lang['lpn_ff_accounting']='চাপ সংযোগস্থলেই মডেল করা হয়, যা প্রচলিত পদ্ধতি। হাইড্রেন্ট, এর ল্যাটারাল ও এর নজল মডেল করা হয় না, এবং নজলে চাপ নোডের চাপের চেয়ে কম।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_native']='বিল্ট-ইন সমাধানকারী ব্যবহৃত হয়।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_epanet']='এটি EPANET ইঞ্জিন ব্যবহৃত হয়।';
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
$ec_lang['lpn_ff_run_title']='অগ্নিনির্বাপণ প্রবাহ রান';
$ec_lang['lpn_ff_calculate']='রান করুন';
$ec_lang['lpn_ff_stop']='থামুন';
$ec_lang['lpn_ff_working']='কাজ চলছে: {total}টির মধ্যে {done}টি সংযোগস্থল।';
$ec_lang['lpn_ff_stopped']='{total}টির মধ্যে {done}টি সংযোগস্থলের পর থামানো হয়েছে। নিচের ফলাফলগুলো যেগুলো ইতিমধ্যে শেষ হয়েছে।';
$ec_lang['lpn_ff_cost']='এই রানটি পুরো নেটওয়ার্ক {solves} বার সমাধান করেছে।';
// The results are about the network as it stood when the run finished. Opening a different network
// still clears them; an edit to THIS one no longer does (Tom, 2026-09-21) -- the user decides when
// to look at fresh rings, with the Clear button below for whenever they want to do it themselves.
$ec_lang['lpn_ff_stale']='অঙ্কনটি পরিবর্তিত হয়েছে, তাই অগ্নিনির্বাপণ প্রবাহের ফলাফল মুছে ফেলা হয়েছে। এটি আবার রান করুন।';
// Clears the rings on purpose -- the reader's own decision, not news the page has to break to them.
$ec_lang['lpn_ff_clear']='রিং পরিষ্কার করুন';
// **COUNTED THE SAME WAY THE ROWS ARE READ, or the summary contradicts the table above it.** The
// two failure modes are independent -- a junction can miss its fire flow AND pull its neighbours
// down -- so these three do not add up to the number of junctions, and that is correct rather than
// a rounding slip. Said as three separate facts for that reason.
$ec_lang['lpn_ff_summary']='{clean}টি সংযোগস্থল সব যাচাই পেরিয়েছে। {fire}টি সংযোগস্থল অগ্নিনির্বাপণ প্রবাহে ব্যর্থ হয়েছে। {design}টি সংযোগস্থল সিস্টেমের বাকি অংশকে প্রভাবিত করেছে।';
$ec_lang['lpn_ff_summary_error']='যে সংযোগস্থলগুলো সমাধান করা যায়নি ({n})।';
// ONE WIDE TABLE, NOT TWO REPORTS (Tom, 2026-08-30, with a competitor's own table in front of him:
// "Normally they are kind of wide and they include the information from both tables in one table.")
// One run has always produced one result set holding both answers per junction, so two headings
// were this page showing its own architecture rather than the answer.
//
// THE HEADINGS ARE OURS, NOT THE COMPETITOR'S. Every column below is the MEANING of one of theirs
// written in this page's own words, and each is kept as narrow as the meaning allows: column width
// is king, and mid-word wrap is cheaper than a wide column.
$ec_lang['lpn_ff_report_all']='প্রতিটি পরীক্ষিত সংযোগস্থল';
$ec_lang['lpn_ff_col_junction']='সংযোগস্থল';
$ec_lang['lpn_ff_col_static']='স্থির চাপ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_col_static_tip']='কোনো অগ্নিনির্বাপণ প্রবাহ টানার আগে এই সংযোগস্থলে চাপ, সিস্টেমের সাধারণ চাহিদা তখনও চলমান অবস্থায়। এটি মাপার জন্য কিছু বন্ধ করা হয় না, তাই এটি সিস্টেমের জন্য শূন্য-প্রবাহ চাপ নয়; এটি সেই একই চাপ যা মানচিত্র এই সংযোগস্থলে দেখায়। AWWA M31 ও NFPA 291 উভয়ই এই পাঠকে স্থির চাপ বলে, এবং এখান থেকেই একটি অগ্নিনির্বাপণ প্রবাহ পরীক্ষা শুরু হয়।';
$ec_lang['lpn_ff_col_available']='উপলভ্য প্রবাহ';
$ec_lang['lpn_ff_col_required']='প্রয়োজনীয় প্রবাহ';
$ec_lang['lpn_ff_col_residual']='অবশিষ্ট চাপ';
$ec_lang['lpn_ff_col_atrequired']='প্রয়োজনীয় প্রবাহে চাপ';
$ec_lang['lpn_ff_col_affected']='সবচেয়ে খারাপ প্রভাব';
$ec_lang['lpn_ff_col_limit']='ডিজাইন সীমা';
// **THE CELL THAT SAYS THE QUESTION WAS NEVER ASKED.** A junction that cannot deliver the required
// flow is never checked for what it would pull down, because the design question is not asked at a
// flow that cannot be drawn (js/lpn-fireflow.js). That cell used to print the same dash a PASSING
// junction prints, where the dash means "checked, and nothing was pulled down" -- good news drawn
// as no news.
$ec_lang['lpn_ff_not_checked']='যাচাই করা হয়নি';
// **THE CELL FOR A JUNCTION THAT FAILED BEFORE THE TEST BEGAN.** If the residual is already unmet
// with nothing drawn, no fire flow test is run at all -- there is no available flow, no residual at
// it and no pressure at the required flow, because none of those was ever measured. A dash said
// that in a way nobody could read. Tom, 2026-09-02: *"I agree that a word or two is better."*
$ec_lang['lpn_ff_static_failed']='স্থির চাপ ব্যর্থ, তাই যাচাই করা হয়নি';
// **THE LAST COLUMN NAMES WHAT WENT WRONG RATHER THAN GRADING THE JUNCTION** (Tom, 2026-09-02:
// *"What if we call it Failure modes and it can have two words, Fire and Design?"*). The two are
// independent: a junction can fail to deliver its fire flow AND pull its neighbours down, and the
// old single verdict could only name one of them.
$ec_lang['lpn_ff_col_modes']='ব্যর্থতার ধরন';
$ec_lang['lpn_ff_mode_fire']='অগ্নি';
$ec_lang['lpn_ff_mode_design']='ডিজাইন';
// Nothing went wrong. A word, not a blank: a blank in this column would read as "not tested".
$ec_lang['lpn_ff_mode_none']='নেই';
$ec_lang['lpn_ff_col_solves']='রান';
// Which criterion the junction broke while drawing the required flow. A junction that broke nothing
// shows a dash, never one of these words.
$ec_lang['lpn_ff_limit_both']='চাপ ও বেগ';
$ec_lang['lpn_ff_atleast']='{flow}-এর বেশি';
$ec_lang['lpn_ff_more']='এবং আরও {n}টি প্রভাবিত';
// Split from `lpn_ff_more` 2026-09-02 (Task 573 Wave 0). One string counted affected assets in
// the Worst effect cell and undisplayed junctions under the table; a gendered language must
// agree with one noun and would have been wrong at the other call site.
$ec_lang['lpn_ff_rows_more']='দেখানো হয়নি এমন সংযোগস্থল: {n}।';
$ec_lang['lpn_ff_rows_more_links']='দেখানো হয়নি এমন লিংক: {n}।';
$ec_lang['lpn_ff_design_none']='পরীক্ষিত প্রতিটি সংযোগস্থলের অগ্নিনির্বাপণ প্রবাহ পালাক্রমে টানা হলে, ডিজাইন যাচাইয়ের পরিসরের কোনো কিছুই তার সীমা লঙ্ঘন করেনি।';
$ec_lang['lpn_ff_design_off_note']='এই রানে সিস্টেমের বাকি অংশে প্রভাব যাচাই করা হয়নি।';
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
$ec_lang['lpn_ff_iso']='ইন্স্যুরেন্স সার্ভিসেস অফিস (ISO) একটি একক হাইড্রেন্টকে সর্বোচ্চ {flow} স্বীকৃতি দেয়। সেই সীমা এখানে প্রয়োগ করা হয়নি, কারণ একটি সংযোগস্থল একাধিক হাইড্রেন্টের প্রতিনিধিত্ব করতে পারে।';
// Every way a junction can fail to produce a number is named. None of them is ever shown as a flow
// of zero: "there is no available fire flow" and "the available fire flow is zero" are different
// facts, and only the first one is ever true.
$ec_lang['lpn_ff_err_at_rest']='কোনো অগ্নিনির্বাপণ প্রবাহ টানার আগেই অবশিষ্ট চাপের নিচে';
$ec_lang['lpn_ff_err_converge']='নেটওয়ার্কটি কনভার্জ করেনি।';
$ec_lang['lpn_ff_err_solve']='সমাধানকারী একটি ত্রুটির প্রতিবেদন করেছে এবং কোনো উত্তর দেয়নি।';
$ec_lang['lpn_ff_err_not_junction']='সংযোগস্থল নয়';
$ec_lang['lpn_ff_err_unknown']='কোনো ফলাফল নেই। ত্রুটি কোড: {code}';

// ---- Water > Criticality analysis (Tom, 2026-09-30) -------------------------------------------
//
// Break each asset in turn, on a copy, and report what the system loses. "Criticality analysis" is
// the industry's term (WaterGEMS, InfoWater); EPANET has no such tool and no word for it. The run
// dialog, Run, Stop, the engine sentence and the cost line are fire flow's own keys.
//
// {n}, {done} and {total} are whole numbers; {pressure} is a pressure with its unit.
$ec_lang['lpn_crit_menu']='গুরুত্ব বিশ্লেষণ…';
$ec_lang['lpn_crit_menu_tip']='নেটওয়ার্ক থেকে প্রতিটি পাইপ, পাম্প ও ভালভ একে একে সরান এবং সিস্টেমের ওপর প্রভাব জানান।';
$ec_lang['lpn_crit_title']='গুরুত্ব বিশ্লেষণ';
$ec_lang['lpn_crit_intro']='প্রতিটি অ্যাসেট একে একে নেটওয়ার্ক থেকে সরানো হয়, এবং সক্রিয় দৃশ্যকল্পে পর্দায় দেখানো টাইম স্টেপে নেটওয়ার্কটি সমাধান করা হয়। প্রকল্পে কিছুই পরিবর্তিত হয় না; পুরো রানটি একটি কপির ওপর চলে।\n\nপ্রকল্পে বর্ধিত সময়কাল সিমুলেশন থাকলে, পরীক্ষা করা প্রতিবেদন ধাপ পুরো রান-এ সেট করা যায়। তখন প্রতিটি বিচ্ছিন্নতা পুরো রান জুড়ে সিমুলেট করা হয়, এবং সারণি সর্বনিম্ন চাপ ও যে প্রতিবেদন ধাপে তা ঘটে, কোনো সংযোগস্থল অনুমোদিত সর্বনিম্ন চাপের নিচে যত ঘণ্টা থাকে, যে প্রতিবেদন ধাপে একটি ট্যাংক প্রথম খালি হয়, এবং রান জুড়ে সবচেয়ে বড় অসরবরাহকৃত চাহিদা জানায়। সর্বনিম্ন চাপ শুধু ট্যাংক খালি হওয়ার আগে পড়া হয়।';
$ec_lang['lpn_crit_scope']='যেসব লিংক ভাঙা হবে';
$ec_lang['lpn_crit_scope_tip']='সব পাইপ, পাম্প ও ভালভ, অথবা শুধু মানচিত্রে নির্বাচিতগুলো। চালানোর আগে সেটটি বেছে নিন।';
$ec_lang['lpn_crit_scope_all']='সব লিংক';
$ec_lang['lpn_crit_scope_selected']='নির্বাচিত লিংক';
$ec_lang['lpn_crit_minpressure']='অনুমোদিত সর্বনিম্ন চাপ';
$ec_lang['lpn_crit_minpressure_tip']='এটি অগ্নিনির্বাপণ প্রবাহ বিশ্লেষণের অনুমোদিত সর্বনিম্ন সিস্টেম চাপ বাক্সের মতোই একই সংখ্যা। এখানে বদলালে সেখানেও বদলে যায়।';
$ec_lang['lpn_crit_col_asset']='উপাদান';
$ec_lang['lpn_crit_col_unserved']='অসরবরাহকৃত চাহিদা';
$ec_lang['lpn_crit_col_cutoff']='বিচ্ছিন্ন সংযোগস্থল';
$ec_lang['lpn_crit_col_below']='সর্বনিম্নের নিচে সংযোগস্থল';
$ec_lang['lpn_crit_summary']='যেসব উপাদান চাহিদা অসরবরাহকৃত রাখে, কোনো সংযোগস্থলকে সরবরাহ ছাড়া রাখে, বা কোনো সংযোগস্থলকে {pressure}-এর নিচে নামিয়ে দেয় ({total}-এর মধ্যে {n})।';
$ec_lang['lpn_crit_baseline_below']='কিছুই না ভেঙে আগে থেকেই এর নিচে থাকা সংযোগস্থল: {n}। এগুলো গোনা হয়নি।';
$ec_lang['lpn_crit_working']='কাজ চলছে: {total}টি উপাদানের মধ্যে {done}টি।';
$ec_lang['lpn_crit_stopped']='{total}টি উপাদানের মধ্যে {done}টির পর থামানো হয়েছে। নিচের ফলাফলগুলো ইতিমধ্যে শেষ হওয়াগুলোর।';
$ec_lang['lpn_crit_no_selection']='কোনো লিংক নির্বাচিত নেই। লিংক নির্বাচন করুন অথবা সব লিংক বেছে নিন।';
$ec_lang['lpn_crit_no_links']='এই প্রকল্পে এখনও কোনো লিংক নেই, তাই ভাঙার মতো কিছু নেই।';
$ec_lang['lpn_crit_busy']='আরেকটি বিশ্লেষণ চলছে। সেটি থামান, অথবা শেষ হওয়া পর্যন্ত অপেক্ষা করুন।';
$ec_lang['lpn_crit_skipped']='নির্বাচিত উপাদানগুলোর {n}টি লিংক নয়, তাই সেগুলো ভাঙা হয়নি।';
$ec_lang['lpn_crit_stale']='অঙ্কন পরিবর্তিত হয়েছে, তাই গুরুত্ব বিশ্লেষণের ফলাফল মুছে ফেলা হয়েছে। আবার চালান।';
$ec_lang['lpn_crit_skipdead']='প্রান্তিক লিংক বাদ দিন';
$ec_lang['lpn_crit_skipdead_tip']='প্রান্তিক লিংক হলো এমন একটি লিংক যা সরালে এমন সংযোগস্থলগুলো বিচ্ছিন্ন হয়ে যায় যেগুলোতে শুধু এর মধ্য দিয়েই পৌঁছানো যায়, এর ওপারে কোনো জলাধার বা ট্যাংক নেই। এর ক্ষতি হলো এর ওপারের সবকিছু, তাই এটি সমাধান করা হয় না। সারসংক্ষেপে বলা থাকে কয়টি বাদ দেওয়া হয়েছে।';
$ec_lang['lpn_crit_skipped_dead']='বাদ দেওয়া প্রান্তিক লিংক: {n}। প্রতিটি তার ওপারের সবকিছু বিচ্ছিন্ন করে।';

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
$ec_lang['lpn_ds_menu']='চাহিদা স্কেলিং…';
$ec_lang['lpn_ds_menu_tip']='নেটওয়ার্কের একটি অনুলিপিতে চাহিদাগুলো গুণ করে চাপ ও বেগ দেখুন, অথবা সিস্টেম সর্বোচ্চ কত চাহিদা স্কেল বহন করতে পারে তা খুঁজে বের করুন।';
$ec_lang['lpn_ds_title']='স্কেলিং: চাহিদা';
$ec_lang['lpn_ds_intro']='নির্বাচিত সংযোগস্থলগুলোর চাহিদাকে চাহিদা স্কেল দিয়ে গুণ করে চাপ ও বেগ দেখতে রান বোতামে ক্লিক করুন।\n\nসর্বোচ্চ চাহিদা স্কেল খুঁজতে খুঁজুন বোতামে ক্লিক করুন, {step}-এর নিকটতম মানে, যে স্কেলে এই সব সংযোগস্থল অন্তত অনুমোদিত সর্বনিম্ন চাপ বজায় রাখে; এটি 0 থেকে {max} পর্যন্ত খোঁজে।\n\nদুটিই নেটওয়ার্কের একটি কপিতে কাজ করে, যা সক্রিয় দৃশ্যকল্পে পর্দায় দেখানো টাইম স্টেপে সমাধান করা হয়, তাই আপনার প্রকল্পের কিছুই বদলায় না। ডিফল্টভাবে শুধু পর্দায় দেখানো টাইম স্টেপ স্কেল করা হয়, আর স্তর ও অবস্থা সেখান থেকে নেওয়া হয়। প্রকল্পে বর্ধিত সময়কাল সিমুলেশন থাকলে, পুরো রান জুড়ে চাহিদা স্কেল করতে পরীক্ষা করা প্রতিবেদন ধাপ পুরো রান-এ সেট করুন: প্রতিটি প্রতিবেদন ধাপ বিচার করা হয়, খালি হয়ে যাওয়া ট্যাংক স্কেলটিকে ব্যর্থ করে, এবং উত্তরটি সীমাবদ্ধকারী প্রতিবেদন ধাপের নাম বলে।';
$ec_lang['lpn_ds_scope']='স্কেল করার সংযোগস্থল';
$ec_lang['lpn_ds_head_scale']='চাহিদা স্কেল করুন';
$ec_lang['lpn_ds_multiplier']='চাহিদা স্কেল';
$ec_lang['lpn_ds_multiplier_tip']='প্রতিটি চাহিদাকে যে গুণক দিয়ে গুণ করা হয়; 1.5 মানে 50% বৃদ্ধি। এটি সক্রিয় দৃশ্যকল্পের চাহিদা গুণকের অতিরিক্ত হিসেবে প্রযোজ্য, যা ইতিমধ্যে চাহিদাগুলোতে ধরা আছে, এবং এটি প্রকল্পে কখনো সংরক্ষিত হয় না।';
$ec_lang['lpn_ds_head_search']='সিস্টেম কোন চাহিদা স্কেল সামলাতে পারে?';
$ec_lang['lpn_ds_head_search_selected']='এই সংযোগস্থলগুলো কোন চাহিদা স্কেল সামলাতে পারে?';
$ec_lang['lpn_ds_outside_below']='চাহিদা স্কেল {m}-এ, নির্বাচিত নয় এমন যেসব সংযোগস্থল {pressure}-এর নিচে: {n} ({ids})। এগুলো এই উত্তরকে সীমিত করে না।';
$ec_lang['lpn_ds_holds_max']='✓ প্রতিটি সংযোগস্থল চাহিদা স্কেল {max} পর্যন্ত {pressure} বজায় রাখে, যা অনুসন্ধানের সর্বোচ্চ সীমা।';
$ec_lang['lpn_ds_below_zero']='⚠ স্কেল করা চাহিদা শূন্য হলেও অন্তত একটি সংযোগস্থল {pressure}-এর নিচে।';
$ec_lang['lpn_ds_found']='✓ পরীক্ষিত প্রতিটি সংযোগস্থল চাহিদা স্কেল {m} পর্যন্ত অন্তত {pressure} বজায় রাখে।';
$ec_lang['lpn_ds_found_below']='⚠ যেমন লেখা চাহিদা (চাহিদা স্কেল 1) অন্তত একটি সংযোগস্থলকে {pressure}-এর নিচে রাখে। প্রতিটি সংযোগস্থলকে {pressure} বা তার ওপরে রাখে এমন সর্বোচ্চ চাহিদা স্কেল হলো {m}।';
$ec_lang['lpn_ds_search_stopped']='উত্তর পাওয়ার আগেই অনুসন্ধান থামানো হয়েছে।';
$ec_lang['lpn_ds_lowest_at']='চাহিদা স্কেল {m}-এ সর্বনিম্ন চাপ {pressure}, সংযোগস্থল {id}-এ।';
$ec_lang['lpn_ds_nosolve_at']='চাহিদা স্কেল {m}-এ নেটওয়ার্ক কোনো উত্তর দেয়নি। {reason}';
$ec_lang['lpn_ds_scale_ok']='✓ চাহিদা স্কেল {m}-এ প্রতিটি সংযোগস্থল {pressure} বজায় রাখে।';
$ec_lang['lpn_ds_scale_below']='⚠ চাহিদা স্কেল {m}-এ {pressure}-এর নিচের সংযোগস্থল: {n}টি।';
$ec_lang['lpn_ds_scaled_selected']='স্কেল ও পরীক্ষা করা সংযোগস্থল: {n}টি।';
$ec_lang['lpn_ds_head_lowest']='সর্বনিম্ন চাপ';
$ec_lang['lpn_ds_head_velocity']='সর্বোচ্চ বেগ';
$ec_lang['lpn_ds_col_link']='লিংক';
$ec_lang['lpn_ds_col_scaled']='স্কেল করা';
$ec_lang['lpn_ds_col_scaled_tip']='চাহিদাগুলো চাহিদা স্কেল দিয়ে গুণ করার পর।';
$ec_lang['lpn_ds_col_unscaled']='স্কেল ছাড়া';
$ec_lang['lpn_ds_col_unscaled_tip']='এই সময় ধাপে সক্রিয় দৃশ্যকল্পে চাহিদাগুলো যেমন আছে তেমন রেখে, মানচিত্র যে মান দেখায় সেটিই।';
$ec_lang['lpn_ds_no_junctions']='এই প্রকল্পে এখনও কোনো সংযোগস্থল নেই, তাই স্কেল করার মতো চাহিদা নেই।';
$ec_lang['lpn_ds_skipped']='নির্বাচিত যে উপাদানগুলো সংযোগস্থল নয়, সেগুলো যেমন আছে তেমন রাখা হয়েছে: {n}টি।';
$ec_lang['lpn_ds_bad_multiplier']='শূন্য বা তার বেশি একটি চাহিদা স্কেল লিখুন, যেমন 1.5।';
$ec_lang['lpn_ds_stale']='অঙ্কন বদলে গেছে, তাই চাহিদা স্কেলিংয়ের ফলাফল মুছে ফেলা হয়েছে। আবার রান করুন।';
$ec_lang['lpn_analyze_at_time']='সময় ধাপ: {time}।';
$ec_lang['lpn_analyze_time_moved']='⚠ এটি {time}-এ হিসাব করা হয়েছিল, আর ঘড়ি এখন {now}-এ। স্ক্রিনে দেখানো সময় ধাপের জন্য আবার রান করুন।';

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
$ec_lang['lpn_file_import_survey']='জরিপ করা বিন্দু…';
$ec_lang['lpn_file_import_survey_tip']='একটি টেক্সট ফাইল থেকে জরিপ করা বিন্দুর তালিকা পড়ুন এবং প্রতিটি বিন্দুতে একটি সংযোগস্থল তৈরি করুন; ফাইল যা উল্লেখ করে না তার জন্য নতুন-উপাদানের সেটিং নেওয়া হয়। বিবরণকে ফিল্ড কোড হিসেবে পড়ুন-এ টিক না দিলে কোনো পাইপ আঁকা হয় না, এবং বাদ পড়া প্রতিটি সারি জানানো হয়। এই প্রকল্প ইতিমধ্যে যে স্থানাঙ্ক পদ্ধতি ব্যবহার করছে, জিওরেফারেন্স করা হোক বা না হোক, সেটিই পড়া হয়।';
// GeoJSON import of Shapes (Task 779). Only points, lines and polygons come in, as Shapes; the
// network is imported from an EPANET file. Every feature not imported is named in the report.
$ec_lang['lpn_file_import_shapes']='GeoJSON ফাইল…';
$ec_lang['lpn_file_import_shapes_tip']='একটি GeoJSON ফাইলের বিন্দু, রেখা ও বহুভুজ এই প্রকল্পে আকৃতি হিসেবে পড়ুন। ফাইলের নেটওয়ার্ক উপাদান আমদানি করা হয় না; নেটওয়ার্ক ফাইল, আমদানি, নেটওয়ার্ক, EPANET ফাইল অথবা ফাইল, আমদানি, নেটওয়ার্ক, GeoJSON ফাইল দিয়ে আমদানি করুন। প্রকল্পটি জিওরেফারেন্সড হতে হবে অথবা একটি স্থানাঙ্ক ব্যবস্থা উল্লেখ করতে হবে।';
$ec_lang['lpn_file_import_gjnet']='GeoJSON ফাইল…';
$ec_lang['lpn_file_import_gjnet_tip']='একটি GeoJSON ফাইল নতুন প্রকল্প হিসেবে খুলুন। বিন্দু সংযোগস্থল, জলাধার বা ট্যাংক হিসেবে এবং রেখা পাইপ হিসেবে ইম্পোর্ট হয়। এই পৃষ্ঠা থেকে রপ্তানি করা একটি ফাইল যেমন লেখা তেমন পড়া হয়; অন্য যেকোনো ফাইলের জন্য একটি ধাপ তার ক্ষেত্রগুলোকে বৈশিষ্ট্য ও এককে মেলায়।';
$ec_lang['lpn_gjnet_refuse_crs']='{file} স্থানাঙ্ক পদ্ধতি {crs} জানায়। GeoJSON অবস্থান হলো WGS 84 অক্ষাংশ ও দ্রাঘিমাংশ (RFC 7946), এবং এই পৃষ্ঠা অন্য পদ্ধতির GeoJSON ফাইল রূপান্তর করে না। GIS থেকে স্তরটি EPSG:4326 (WGS 84)-এ রপ্তানি করুন, তারপর সেই ফাইল ইম্পোর্ট করুন।';
$ec_lang['lpn_gjnet_refuse_empty']='{file}-এ কোনো বিন্দু বা রেখা নেই।';
$ec_lang['lpn_gjnet_target_node_type']='নোডের ধরন';
$ec_lang['lpn_gjnet_target_custom']='কাস্টম বৈশিষ্ট্য';
$ec_lang['lpn_gjnet_target_skip']='ইম্পোর্ট করবেন না';
$ec_lang['lpn_gjnet_points_heading']='বিন্দুর ক্ষেত্র (সংযোগস্থল, জলাধার ও ট্যাংক)';
$ec_lang['lpn_gjnet_lines_heading']='রেখার ক্ষেত্র (পাইপ)';
$ec_lang['lpn_gjnet_no_fields']='এই ফিচারগুলোর কোনো অ্যাট্রিবিউট ক্ষেত্র নেই।';
$ec_lang['lpn_gjnet_col_field']='ক্ষেত্র';
$ec_lang['lpn_gjnet_col_example']='উদাহরণ';
$ec_lang['lpn_gjnet_col_fills']='পূরণ করে';
$ec_lang['lpn_gjnet_col_unit']='একক';
$ec_lang['lpn_gjnet_beta']='বিটা: মতামত চাই';
$ec_lang['lpn_gjnet_beta_tip']='এই ইম্পোর্ট GIS প্রোগ্রামের অল্প কিছু ফাইলে পরীক্ষা করা হয়েছে। সমস্যা জানাতে বা পরিবর্তনের পরামর্শ দিতে, পৃষ্ঠায় {button} চাপুন এবং ফাইলটির বর্ণনা দিন।';
$ec_lang['lpn_gjnet_intro']='{points}টি বিন্দু ও {lines}টি রেখা পাওয়া গেছে। বিন্দু সংযোগস্থল, জলাধার বা ট্যাংক হিসেবে এবং রেখা পাইপ হিসেবে ইম্পোর্ট হয়। প্রতিটি ক্ষেত্র কোন বৈশিষ্ট্য পূরণ করে এবং প্রতিটি সংখ্যার একক বেছে নিন।';
$ec_lang['lpn_gjnet_other']='{n}টি ফিচার বিন্দুও নয়, রেখাও নয় এবং ইম্পোর্ট হবে না; প্রতিবেদন সেগুলো তালিকাভুক্ত করে।';
$ec_lang['lpn_gjnet_tolerance']='সংযোগ সহনসীমা (m)';
$ec_lang['lpn_gjnet_tolerance_tip']='একটি বিন্দুর, বা অন্য একটি রেখার প্রান্তের, এই দূরত্বের মধ্যে থাকা রেখার প্রান্ত তার সাথে যুক্ত হয়। প্রতিটি বিন্দু থেকে এর চেয়ে দূরে থাকা রেখার প্রান্ত একটি নতুন সংযোগস্থল পায়।';
$ec_lang['lpn_gjnet_working']='{file} ইম্পোর্ট হচ্ছে…';
$ec_lang['lpn_gjnet_title']='GeoJSON নেটওয়ার্ক ইম্পোর্ট করুন: {file}';
$ec_lang['lpn_gjnet_report_lead']='ইম্পোর্টের সময় করা প্রতিটি পরিবর্তন এবং ইম্পোর্ট না হওয়া প্রতিটি ফিচার কারণসহ নিচে তালিকাভুক্ত:';
$ec_lang['lpn_gjnet_and_more']='এবং আরও {n}টি';
$ec_lang['lpn_gjnet_note_crs']='ফাইলটি স্থানাঙ্ক পদ্ধতি {crs} জানায়, যা WGS 84 অক্ষাংশ ও দ্রাঘিমাংশ, RFC 7946 যে পদ্ধতি দাবি করে। অবস্থানগুলো যেমন জানানো তেমন পড়া হয়েছে।';
$ec_lang['lpn_gjnet_note_crs_nad83']='ফাইলটি NAD83 (EPSG:4269) জানায়। এর অবস্থানগুলো WGS 84 হিসেবে পড়া হয়েছে, যা সেগুলোকে NAD83 যেখানে রাখে তার প্রায় 1 থেকে 2 m-এর মধ্যে বসায়।';
$ec_lang['lpn_gjnet_note_skip_geometry']='ইম্পোর্ট করা হয়নি: ফিচারটি বিন্দু বা রেখা নয়।';
$ec_lang['lpn_gjnet_note_skip_kind']='ইম্পোর্ট করা হয়নি: ফিচারটি কোনো node_type বা link_type জানায় না।';
$ec_lang['lpn_gjnet_note_skip_position']='ইম্পোর্ট করা হয়নি: একটি অবস্থান বৈধ অক্ষাংশ ও দ্রাঘিমাংশ নয়।';
$ec_lang['lpn_gjnet_note_skip_id']='ইম্পোর্ট করা হয়নি: নামটি বৈধ ID নয়, অথবা একই ধরনের আরেকটি উপাদানের তা আছে।';
$ec_lang['lpn_gjnet_note_skip_no_node']='ইম্পোর্ট করা হয়নি: নাম দেওয়া শুরু বা শেষ নোড ফাইলে নেই।';
$ec_lang['lpn_gjnet_note_skip_loop']='ইম্পোর্ট করা হয়নি: রেখাটির দুই প্রান্তই একই নোডে যুক্ত।';
$ec_lang['lpn_gjnet_note_id_new']='এই ফিচারগুলো কোনো বৈধ ID জানায় না এবং বন্ধনীতে দেখানো ID দেওয়া হয়েছে।';
$ec_lang['lpn_gjnet_note_id_dup']='এই ID-গুলো একই ধরনের একাধিক ফিচার জানায়। পরের প্রতিটি ফিচারকে বন্ধনীতে দেখানো ID দেওয়া হয়েছে।';
$ec_lang['lpn_gjnet_note_unmapped_id_point']='বিন্দুর ID-এর জন্য কোনো ক্ষেত্র বেছে নেওয়া হয়নি, তাই বিন্দু থেকে ইম্পোর্ট হওয়া প্রতিটি নোডকে একটি ID দেওয়া হয়েছে।';
$ec_lang['lpn_gjnet_note_unmapped_id_line']='রেখার ID-এর জন্য কোনো ক্ষেত্র বেছে নেওয়া হয়নি, তাই প্রতিটি পাইপকে একটি ID দেওয়া হয়েছে।';
$ec_lang['lpn_gjnet_note_skip_short']='ইম্পোর্ট করা হয়নি: একটি রেখার অন্তত দুটি অবস্থান দরকার।';
$ec_lang['lpn_gjnet_note_elev_taken']='এই নোডগুলো কোনো উচ্চতা জানায় না। প্রতিটিকে বন্ধনীতে দেখানো নোডের উচ্চতা দেওয়া হয়েছে: রেখার প্রান্তে যোগ করা সংযোগস্থলের জন্য তার পাইপের অন্য প্রান্তের নোড, নইলে উচ্চতা জানায় এমন নিকটতম নোড।';
$ec_lang['lpn_gjnet_note_default_elev_added']='এই সংযোগস্থলগুলো রেখার প্রান্তে যোগ করা হয়েছে এবং ডিফল্ট উচ্চতা, {value}, আছে, কারণ ফাইলের কোনো নোড উচ্চতা জানায় না।';
$ec_lang['lpn_gjnet_note_demand_kept']='একটি জলাধার বা ট্যাংকের কোনো চাহিদা নেই, তাই এই নোডগুলোতে জানানো চাহিদা কাস্টম বৈশিষ্ট্য {key} হিসেবে রাখা হয়েছে।';
$ec_lang['lpn_gjnet_note_parts']='এই বহু-অংশের রেখাগুলোর এমন অংশ আছে যা সংযুক্ত নয়, এবং প্রতিটি অংশের জন্য একটি করে পাইপ হিসেবে ইম্পোর্ট করা হয়েছে।';
$ec_lang['lpn_gjnet_note_parts_points']='এই বহু-বিন্দুর ফিচারগুলো প্রতিটি বিন্দুর জন্য একটি করে নোড হিসেবে ইম্পোর্ট করা হয়েছে।';
$ec_lang['lpn_gjnet_note_junction_added']='যেখানে একটি রেখার প্রান্ত কোনো বিন্দুর {tol}-এর মধ্যে নেই সেখানে এই সংযোগস্থলগুলো যোগ করা হয়েছে। প্রতিটিতে ডিফল্ট মূল চাহিদা আছে।';
$ec_lang['lpn_gjnet_note_end_moved']='এই পাইপগুলোর একটি প্রান্ত একটি বিন্দু বা অন্য রেখার প্রান্তের {tol}-এর মধ্যে আছে, কিন্তু তার ওপর নেই। প্রান্তটি তার সাথে যুক্ত করা হয়েছে; সবচেয়ে বড় দূরত্ব {dist}।';
$ec_lang['lpn_gjnet_note_end_on_pipe']='এই রেখার প্রান্তগুলো বন্ধনীতে দেখানো পাইপের ওপর আছে, কিন্তু তার প্রান্তে নয়, এবং তার সাথে সংযুক্ত নয়।';
$ec_lang['lpn_gjnet_note_z']='এই বিন্দুগুলো একটি তৃতীয় স্থানাঙ্ক জানায়, যা ইম্পোর্ট করা হয়নি।';
$ec_lang['lpn_gjnet_note_default_elev']='এই নোডগুলো কোনো উচ্চতা জানায় না এবং ডিফল্ট উচ্চতা, {value}, আছে।';
$ec_lang['lpn_gjnet_note_unmapped_elev']='উচ্চতার জন্য কোনো ক্ষেত্র বেছে নেওয়া হয়নি, তাই প্রতিটি নোডে ডিফল্ট উচ্চতা, {value}, আছে এবং স্বয়ংক্রিয় দৈর্ঘ্যে কোনো উচ্চতার পার্থক্য ধরা হয় না।';
$ec_lang['lpn_gjnet_note_default_demand']='এই সংযোগস্থলগুলো কোনো মূল চাহিদা জানায় না এবং ডিফল্ট মূল চাহিদা, {value}, আছে।';
$ec_lang['lpn_gjnet_note_unmapped_demand']='মূল চাহিদার জন্য কোনো ক্ষেত্র বেছে নেওয়া হয়নি, তাই প্রতিটি সংযোগস্থলে ডিফল্ট মূল চাহিদা, {value}, আছে।';
$ec_lang['lpn_gjnet_note_default_diameter']='এই পাইপগুলো কোনো ব্যাস জানায় না এবং ডিফল্ট ব্যাস, {value}, আছে।';
$ec_lang['lpn_gjnet_note_unmapped_diameter']='ব্যাসের জন্য কোনো ক্ষেত্র বেছে নেওয়া হয়নি, তাই প্রতিটি পাইপে ডিফল্ট ব্যাস, {value}, আছে।';
$ec_lang['lpn_gjnet_note_default_roughness']='এই পাইপগুলো কোনো রাফনেস জানায় না এবং ডিফল্ট রাফনেস, {value}, আছে।';
$ec_lang['lpn_gjnet_note_unmapped_roughness']='রাফনেসের জন্য কোনো ক্ষেত্র বেছে নেওয়া হয়নি, তাই প্রতিটি পাইপে ডিফল্ট রাফনেস, {value}, আছে।';
$ec_lang['lpn_gjnet_note_default_k']='এই পাইপগুলো কোনো স্থানীয় ক্ষতি সহগ জানায় না, তাই প্রতিটিতে 0 আছে, যেমন কিছু না জানানো একটি EPANET ফাইলে।';
$ec_lang['lpn_gjnet_note_unmapped_k']='স্থানীয় ক্ষতি সহগের জন্য কোনো ক্ষেত্র বেছে নেওয়া হয়নি, তাই প্রতিটি পাইপে 0 আছে, যেমন কিছু না জানানো একটি EPANET ফাইলে।';
$ec_lang['lpn_gjnet_note_default_tank']='এই ট্যাংকগুলোতে ডিফল্ট পানির গভীরতা ও ট্যাংকের ব্যাস আছে।';
$ec_lang['lpn_gjnet_note_length_auto']='এই পাইপগুলো কোনো দৈর্ঘ্য জানায় না। প্রতিটি দৈর্ঘ্য রেখা থেকে গণনা করা হয় (স্বয়ংক্রিয়)।';
$ec_lang['lpn_gjnet_note_unmapped_length']='দৈর্ঘ্যের জন্য কোনো ক্ষেত্র বেছে নেওয়া হয়নি, তাই প্রতিটি পাইপের দৈর্ঘ্য রেখা থেকে গণনা করা হয় (স্বয়ংক্রিয়)।';
$ec_lang['lpn_gjnet_note_value_unread']='এই মানগুলো সংখ্যা নয় বা চেনা যায়নি, এবং ব্যবহার করা হয়নি।';
$ec_lang['lpn_gjnet_note_field_skipped']='এই ক্ষেত্রগুলো, যেমন বেছে নেওয়া হয়েছিল, ইম্পোর্ট করা হয়নি।';
$ec_lang['lpn_gjnet_note_field_custom']='এই ক্ষেত্রগুলো কাস্টম বৈশিষ্ট্য হিসেবে ইম্পোর্ট করা হয়েছে।';
$ec_lang['lpn_gjnet_note_results']='ফাইলের ফলাফল ইম্পোর্ট করা হয়নি। চালান সেগুলো আবার গণনা করে।';
$ec_lang['lpn_gjnet_note_demand_rows']='এই সংযোগস্থলগুলোর একাধিক চাহিদা সারি ছিল। একটি GeoJSON ফাইল শুধু প্রথমটি ধারণ করে, যা ইম্পোর্ট করা হয়েছে।';
$ec_lang['lpn_gjnet_note_pipe_type']='এই পাইপগুলো বন্ধনীতে দেখানো পাইপের ধরন জানায়, যার সংজ্ঞা একটি GeoJSON ফাইল ধারণ করে না। পাইপের ধরন ইম্পোর্ট করা হয়নি; ফাইলে জানানো ব্যাস ও রাফনেস করা হয়েছে।';
$ec_lang['lpn_gjnet_note_pattern_conflict']='এই প্যাটার্নগুলো বিভিন্ন ফিচারে ভিন্ন গুণকসহ জানানো হয়েছে। প্রথমটি ব্যবহার করা হয়েছে।';
$ec_lang['lpn_gjnet_note_end_off_node']='এই লিংকগুলোর প্রতিটির রেখা তার নোডে শুরু বা শেষ হয় না। নোডের অবস্থান ব্যবহার করা হয়েছে।';
$ec_lang['lpn_gjnet_note_not_held']='একটি GeoJSON ফাইল নিয়ন্ত্রণ, নিয়ম, সময়ের সেটিং, টেক্সট, EPANET বিকল্প, বা পাইপের ধরন, ফিটিংস ও দক্ষতা কার্ভ লাইব্রেরি ধারণ করে না, তাই এগুলোর কোনোটি আমদানি করা হয়নি।';
$ec_lang['lpn_geojson_import_done']='{file} থেকে {n}টি চিত্র ইম্পোর্ট করা হয়েছে।';
$ec_lang['lpn_geojson_import_done_one']='{file} থেকে একটি চিত্র ইম্পোর্ট করা হয়েছে।';
$ec_lang['lpn_geojson_import_renamed']='{n}টি ফিচারের নাম চিত্রের ID হিসেবে ব্যবহার করা যায় না। প্রতিটি চিত্রকে অন্য একটি ID দেওয়া হয়েছে এবং সেটি তার ফিচারের নাম ধরে রেখেছে: {list}।';
$ec_lang['lpn_geojson_import_renamed_one']='একটি ফিচারের নাম চিত্রের ID হিসেবে ব্যবহার করা যায় না। চিত্রটিকে অন্য একটি ID দেওয়া হয়েছে এবং সেটি তার ফিচারের নাম ধরে রেখেছে: {list}।';
$ec_lang['lpn_geojson_import_skipped']='{n}টি ফিচার ইম্পোর্ট করা হয়নি: {list}।';
$ec_lang['lpn_geojson_import_skipped_one']='একটি ফিচার ইম্পোর্ট করা হয়নি: {list}।';
$ec_lang['lpn_geojson_import_why_network']='নেটওয়ার্ক উপাদান';
$ec_lang['lpn_geojson_import_why_geometry']='বিন্দু, রেখা বা বহুভুজ নয়';
$ec_lang['lpn_geojson_import_why_position']='অবস্থান বৈধ অক্ষাংশ ও দ্রাঘিমাংশ নয়';
$ec_lang['lpn_geojson_import_holes']='{n}টি বহুভুজ ছিদ্র ইম্পোর্ট করা হয়নি। একটি চিত্রের একটিই সীমানা থাকে।';
$ec_lang['lpn_geojson_import_holes_one']='একটি বহুভুজ ছিদ্র ইম্পোর্ট করা হয়নি। একটি চিত্রের একটিই সীমানা থাকে।';
$ec_lang['lpn_geojson_import_parts']='{n}টি বহু-অংশের ফিচার প্রতিটি অংশের জন্য একটি করে চিত্র হিসেবে ইম্পোর্ট করা হয়েছে।';
$ec_lang['lpn_geojson_import_parts_one']='একটি বহু-অংশের ফিচার প্রতিটি অংশের জন্য একটি করে চিত্র হিসেবে ইম্পোর্ট করা হয়েছে।';
$ec_lang['lpn_geojson_import_local']='GeoJSON অবস্থান অক্ষাংশ ও দ্রাঘিমাংশে, আর এই প্রকল্পের পৃথিবীতে এমন কোনো স্থান নেই যাতে সেগুলো রূপান্তর করা যায়। আগে মানচিত্র, বিশ্ব মানচিত্র, সংযুক্ত করুন দিয়ে এটি জিওরেফারেন্স করুন, তারপর আবার ইম্পোর্ট করুন।';
$ec_lang['lpn_geojson_import_unreadable']='{file} একটি GeoJSON ফাইল নয়: {detail}';
$ec_lang['lpn_file_import_dxf']='DXF ফাইল…';
$ec_lang['lpn_file_import_dxf_tip']='একটি ASCII DXF ফাইলের বিন্দু, রেখা ও পলিলাইন এই প্রকল্পে চিত্র হিসেবে পড়ুন, প্রতিটি লেয়ারের নাম একটি বৈশিষ্ট্য হিসেবে রেখে। অন্য এন্টিটি গণনা করে তালিকাভুক্ত করা হয়, ইম্পোর্ট করা হয় না। স্থানাঙ্ক কোনো রূপান্তর ছাড়াই এই প্রকল্পের X ও Y হিসেবে পড়া হয়।';
$ec_lang['lpn_file_import_shp']='শেপফাইল…';
$ec_lang['lpn_file_import_shp_tip']='একটি ESRI শেপফাইলের বিন্দু, রেখা ও বহুভুজ এই প্রকল্পে চিত্র হিসেবে পড়ুন, অ্যাট্রিবিউট কলামগুলো বৈশিষ্ট্য হিসেবে রেখে। হয় .zip, নয়তো .shp এবং তার সাথে .shx, .dbf ও .prj নির্বাচন করুন (একাধিক নির্বাচন করতে Ctrl বা Shift ধরে রাখুন)। প্রকল্পের চেয়ে ভিন্ন স্থানাঙ্ক পদ্ধতির স্থানাঙ্ক রূপান্তর করা হয়, এবং বিজ্ঞপ্তিতে তা জানানো হয়।';
$ec_lang['lpn_dxf_import_skipped']='{n}টি এন্টিটি ইম্পোর্ট করা হয়নি: {list}।';
$ec_lang['lpn_dxf_import_skipped_one']='একটি এন্টিটি ইম্পোর্ট করা হয়নি: {list}।';
$ec_lang['lpn_dxf_import_inblocks']='ব্লক সংজ্ঞায়';
$ec_lang['lpn_dxf_import_bulge']='{n}টি পলিলাইনে চাপ অংশ আছে, যেগুলো তাদের শীর্ষবিন্দুর মধ্যে সরল অংশ হিসেবে ইম্পোর্ট করা হয়েছে।';
$ec_lang['lpn_dxf_import_bulge_one']='একটি পলিলাইনে চাপ অংশ আছে, যেগুলো তার শীর্ষবিন্দুর মধ্যে সরল অংশ হিসেবে ইম্পোর্ট করা হয়েছে।';
$ec_lang['lpn_dxf_import_units']='ড্রয়িংটি তার একক {theirs} বলে উল্লেখ করে এবং এই প্রকল্প {ours} ব্যবহার করে। সংখ্যাগুলো পরিবর্তন করা হয়নি।';
$ec_lang['lpn_dxf_import_refuse_geo']='একটি DXF ড্রয়িং সমতল, আর এই প্রকল্প অক্ষাংশ ও দ্রাঘিমাংশে, তাই {file}-এর স্থানাঙ্কের এতে কোনো স্থান নেই। প্রকল্পটি একটি স্থানাঙ্ক পদ্ধতিতে কপি করতে এভাবে রূপান্তর করুন… ব্যবহার করুন, তারপর আবার ইম্পোর্ট করুন।';
$ec_lang['lpn_dxf_import_unreadable']='{file} একটি ASCII DXF ফাইল নয়।';
$ec_lang['lpn_dxf_import_binary']='{file} একটি বাইনারি DXF। আপনার CAD প্রোগ্রাম থেকে এটি ASCII DXF হিসেবে সংরক্ষণ করুন, তারপর আবার ইম্পোর্ট করুন।';
$ec_lang['lpn_shapes_import_frame']='স্থানাঙ্ক কোনো রূপান্তর ছাড়াই {frame} হিসেবে পড়া হয়েছে।';
$ec_lang['lpn_shapes_frame_xy']='এই প্রকল্পের X ও Y';
$ec_lang['lpn_shapes_frame_latlon']='অক্ষাংশ ও দ্রাঘিমাংশ';
$ec_lang['lpn_shp_import_skipped']='{n}টি রেকর্ড ইম্পোর্ট করা হয়নি, কারণ তাদের শেপের ধরন পড়া হয় না: {list}।';
$ec_lang['lpn_shp_import_skipped_one']='একটি রেকর্ড ইম্পোর্ট করা হয়নি, কারণ তার শেপের ধরন পড়া হয় না: {list}।';
$ec_lang['lpn_shp_import_attrs']='প্রতিটি চিত্রের বৈশিষ্ট্য হিসেবে রাখা অ্যাট্রিবিউট কলাম: {list}।';
$ec_lang['lpn_shp_import_noprj']='কোনো .prj ফাইল নেই, তাই স্থানাঙ্ক কোনো রূপান্তর ছাড়াই {frame} হিসেবে পড়া হয়েছে।';
$ec_lang['lpn_shp_import_prj_same']='.prj {crs} উল্লেখ করে, যা এই প্রকল্পের স্থানাঙ্ক পদ্ধতি, তাই স্থানাঙ্ক পরিবর্তন করা হয়নি।';
$ec_lang['lpn_shp_import_converted']='স্থানাঙ্ক অক্ষাংশ ও দ্রাঘিমাংশে। মানচিত্র যে রূপান্তর ব্যবহার করে তা দিয়ে সেগুলো {crs}-এ রূপান্তর করা হয়েছে।';
$ec_lang['lpn_shp_import_prj_other']='.prj {theirs} উল্লেখ করে। এই প্রকল্প কোনো স্থানাঙ্ক পদ্ধতি উল্লেখ করে না, তাই স্থানাঙ্ক কোনো রূপান্তর ছাড়াই {frame} হিসেবে পড়া হয়েছে।';
$ec_lang['lpn_shp_import_refuse_local']='{file} অক্ষাংশ ও দ্রাঘিমাংশে, আর এই প্রকল্পের পৃথিবীতে এমন কোনো স্থান নেই যাতে সেগুলো রূপান্তর করা যায়। আগে মানচিত্র, বিশ্ব মানচিত্র, সংযুক্ত করুন দিয়ে এটি জিওরেফারেন্স করুন, তারপর আবার ইম্পোর্ট করুন।';
$ec_lang['lpn_shp_import_refuse_crs']='{file} {theirs} উল্লেখ করে, আর এই প্রকল্প {ours}-এ। কিছুই ইম্পোর্ট বা রূপান্তর করা হয়নি।';
$ec_lang['lpn_shp_import_refuse_range']='{file}-এর কোনো .prj ফাইল নেই, এবং এর স্থানাঙ্ক অক্ষাংশ ও দ্রাঘিমাংশ নয়, তাই সেগুলো এই প্রকল্পে বসানো যায় না।';
$ec_lang['lpn_shp_import_noshp']='{file}-এ কোনো .shp ফাইল নেই। হয় একটি শেপফাইলের .zip, নয়তো .shp এবং তার সাথে .shx, .dbf ও .prj নির্বাচন করুন (একাধিক নির্বাচন করতে Ctrl বা Shift ধরে রাখুন)।';
$ec_lang['lpn_shp_import_manyshp']='{file}-এ একাধিক শেপফাইল আছে। একবারে একটি ইম্পোর্ট করুন।';
$ec_lang['lpn_shp_import_unreadable']='{file} এমন একটি শেপফাইল নয় যা এই পেজ পড়তে পারে: {detail}';
$ec_lang['lpn_shp_import_pick_hint']='একটি শেপফাইল কয়েকটি ফাইল নিয়ে গঠিত। .shp এবং তার সাথে .shx, .dbf ও .prj নির্বাচন করুন (একাধিক নির্বাচন করতে Ctrl বা Shift ধরে রাখুন), অথবা .zip নির্বাচন করুন।';
$ec_lang['lpn_shp_import_webmerc_ask']='{file}-এর কোনো .prj ফাইল নেই, এবং এর সংখ্যাগুলো অক্ষাংশ ও দ্রাঘিমাংশ নয়, কিন্তু সেগুলো ওয়েব মার্কেটর মিটারের (EPSG:3857) সাথে মেলে, যে পদ্ধতি QGIS ও ওয়েব মানচিত্র ব্যবহার করে। সেগুলো EPSG:3857 হিসেবে ইম্পোর্ট করে এই প্রকল্পে রূপান্তর করবেন?';
$ec_lang['lpn_shp_import_webmerc_ok']='EPSG:3857 হিসেবে ইম্পোর্ট করুন';
$ec_lang['lpn_shp_import_webmerc_far_ask']='{file} {theirs} উল্লেখ করে, এবং সেই পদ্ধতিতে পড়লে এর স্থানাঙ্ক এই প্রকল্প থেকে {km} কিমি দূরে পড়ে। ওয়েব মার্কেটর মিটার (EPSG:3857) হিসেবে পড়লে, যে পদ্ধতি QGIS ও ওয়েব মানচিত্র ব্যবহার করে, সেগুলো এই প্রকল্প যেখানে সেখানে পড়ে। সেগুলো EPSG:3857 হিসেবে ইম্পোর্ট করে এই প্রকল্পে রূপান্তর করবেন?';
$ec_lang['lpn_shp_import_reprojected']='স্থানাঙ্ক {theirs} থেকে {ours}-এ রূপান্তর করা হয়েছে।';
$ec_lang['lpn_shp_import_unplaced']='{n}টি রেকর্ডের স্থানাঙ্ক এই প্রকল্প বসাতে পারে না, যেমন মানচিত্রের সীমার বাইরের অক্ষাংশ। রেকর্ড নম্বর: {list}।';
$ec_lang['lpn_shp_import_unplaced_one']='একটি রেকর্ডের স্থানাঙ্ক এই প্রকল্প বসাতে পারে না, যেমন মানচিত্রের সীমার বাইরের অক্ষাংশ। রেকর্ড নম্বর: {list}।';
$ec_lang['lpn_shapes_import_none']='{file} থেকে কিছুই ইম্পোর্ট করা হয়নি।';
$ec_lang['lpn_shp_import_convert_hint']='প্রকল্পটি {theirs}-এ কপি করতে এভাবে রূপান্তর করুন… ব্যবহার করুন, তারপর আবার ইম্পোর্ট করুন।';
$ec_lang['lpn_shp_import_damaged']='{file} ক্ষতিগ্রস্ত বা অসম্পূর্ণ, তাই কিছুই ইম্পোর্ট করা হয়নি।';
$ec_lang['lpn_shp_import_deleted']='.dbf-এ মুছে ফেলা হিসেবে চিহ্নিত {n}টি রেকর্ড ইম্পোর্ট করা হয়নি।';
$ec_lang['lpn_shp_import_deleted_one']='.dbf-এ মুছে ফেলা হিসেবে চিহ্নিত একটি রেকর্ড ইম্পোর্ট করা হয়নি।';
$ec_lang['lpn_dxf_import_paperspace']='পেপার স্পেসে';
$ec_lang['lpn_shapes_import_more']='এবং আরও {n}টি';
$ec_lang['lpn_survey_read_error']='সেই ফাইলটি আপনার ডিস্ক থেকে পড়া যায়নি।';
$ec_lang['lpn_survey_cancelled']='কিছুই তৈরি করা হয়নি এবং কিছুই পরিবর্তিত হয়নি।';
// What the project calls its two axes, for a sentence js/lpn-survey.js writes about a column. The
// page's own axisNames() answers this for a project that is open; these two are the fallback for a
// reading done before there is one, and they are the surveyor's own words rather than the map's.
// A column in a file that states no names of its own. Counted from 1, the way a spreadsheet does.
$ec_lang['lpn_survey_err_empty']='সেই ফাইলে কিছুই নেই।';
$ec_lang['lpn_survey_err_unreadable']='সেই ফাইলটি জরিপকৃত বিন্দু তালিকা হিসেবে পড়া যায়নি।';
$ec_lang['lpn_survey_err_ambiguous_coord']='সেই ফাইলের একাধিক কলাম {axis} ({detail}) হতে পারে, এবং এই পেজ তাদের মধ্যে বেছে নেয় না। তাদের মধ্যে শুধু একটিকে {axis} নামে রেখে আবার চেষ্টা করুন।';
$ec_lang['lpn_survey_err_no_points']='সেই ফাইলের একটি সারিও জরিপকৃত বিন্দু হিসেবে পড়া যায়নি। পড়া সারি: {detail}';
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
$ec_lang['lpn_survey_format_label']='ফাইল ফরম্যাট:';
$ec_lang['lpn_survey_format_internal']='অভ্যন্তরীণভাবে নির্দিষ্ট';
$ec_lang['lpn_survey_create']='নোড তৈরি করুন';
// Which of the two answered for THIS file, said out loud, so the reader can see that a header beat
// the chooser rather than taking it on trust.
$ec_lang['lpn_survey_note_header_unread']='প্রথম লাইনটি বাদ দেওয়া হয়েছে: এটি এই পৃষ্ঠা জানে এমন কোনো কলামের নাম দেয় না।';
$ec_lang['lpn_survey_type_label']='নোডের ধরন:';
$ec_lang['lpn_survey_confirm_junction']='{n}টি জাংশন পাওয়া গেছে। এগিয়ে যাবেন?';
$ec_lang['lpn_survey_confirm_reservoir']='{n}টি জলাধার পাওয়া গেছে। এগিয়ে যাবেন?';
$ec_lang['lpn_survey_confirm_tank']='{n}টি ট্যাংক পাওয়া গেছে। এগিয়ে যাবেন?';
$ec_lang['lpn_survey_report_junction']='{n}টি জাংশন ইম্পোর্ট করা হয়েছে, {m}টি উচ্চতাসহ।';
$ec_lang['lpn_survey_report_reservoir']='{n}টি জলাধার ইম্পোর্ট করা হয়েছে, {m}টি উচ্চতাসহ।';
$ec_lang['lpn_survey_report_tank']='{n}টি ট্যাংক ইম্পোর্ট করা হয়েছে, {m}টি উচ্চতাসহ।';
$ec_lang['lpn_survey_report_clean']='ফাইলের প্রতিটি বিন্দু কোনো পরিবর্তন ছাড়াই আমদানি করা হয়েছে।';
$ec_lang['lpn_survey_report_notes']='ইম্পোর্ট ত্রুটি ও নোট:';
$ec_lang['lpn_survey_sev_error']='ত্রুটি';
$ec_lang['lpn_survey_sev_warning']='সতর্কতা';
$ec_lang['lpn_survey_note_line']='লাইন {line}: {sev}: {code}: {text}';
$ec_lang['lpn_survey_note_row_short']='উপরের ফাইল ফরম্যাটের জন্য খুবই কম কলাম।';
$ec_lang['lpn_survey_note_coord_missing']='{axis} কক্ষটি খালি।';
$ec_lang['lpn_survey_note_bad_coord']='{axis} একটি সংখ্যা হিসেবে পড়া যায় না।';
$ec_lang['lpn_survey_note_coord_range']='{axis} এই প্রকল্পের অনুমোদিত সীমার বাইরে।';
$ec_lang['lpn_survey_note_bad_elev']='অ-সাংখ্যিক উচ্চতা। উচ্চতা ছাড়া ইম্পোর্ট করা হয়েছে।';
$ec_lang['lpn_survey_note_ambiguous_elev']='একাধিক কলাম উচ্চতা হতে পারে, তাই তাদের কোনোটিই পড়া হয়নি।';
$ec_lang['lpn_survey_note_blank_rows']='খালি লাইন বাদ দেওয়া হয়েছে: {detail}।';
$ec_lang['lpn_survey_note_id_duplicate']='নামটি এই ফাইলে আগেই ব্যবহৃত হয়েছে, নতুন নাম নির্ধারণ করা হয়েছে।';
$ec_lang['lpn_survey_note_id_taken']='নামটি ইতিমধ্যে প্রকল্পে আছে, নতুন নাম নির্ধারণ করা হয়েছে।';
$ec_lang['lpn_survey_note_id_invalid']='নামটি এখানে ব্যবহার করা যায় না, নতুন নাম নির্ধারণ করা হয়েছে।';
// Field codes (Task 771): the Description read as Carlson-style codes. See dev/survey-codes.md.
$ec_lang['lpn_survey_codes_toggle']='বিবরণকে ফিল্ড কোড হিসেবে পড়ুন';
$ec_lang['lpn_survey_codes_tip']='প্রতিটি বিবরণের প্রথম শব্দটিকে সারণির একটি কোড হিসেবে পড়ুন। একই লাইন কোডের বিন্দুগুলো ফাইলের ক্রমে একটি পাইপে যুক্ত হয়, আর WL1 ও WL2 আলাদা লাইন। +0 একটি লাইন শুরু করে, -0 একটি শেষ করে, এবং CLO একটি বন্ধ করে। JPN-এর পরে একটি বিন্দুর নাম থাকলে সেই বিন্দুর সাথে যুক্ত হয় (Carlson), আর Civil 3D এটি CPN লেখে।';
$ec_lang['lpn_survey_codes_col_code']='কোড';
$ec_lang['lpn_survey_codes_col_type']='উপাদানের ধরন';
$ec_lang['lpn_survey_codes_add']='কোড যোগ করুন';
$ec_lang['lpn_survey_codes_remove']='কোড সরান';
$ec_lang['lpn_survey_confirm_coded']='{j}টি সংযোগস্থল, {r}টি জলাধার, {t}টি ট্যাংক ও {p}টি পাইপ পাওয়া গেছে। এগিয়ে যাবেন?';
$ec_lang['lpn_survey_report_coded']='{j}টি সংযোগস্থল, {r}টি জলাধার, {t}টি ট্যাংক ও {p}টি পাইপ আমদানি করা হয়েছে, নোডগুলোর মধ্যে {m}টির উচ্চতা আছে।';
$ec_lang['lpn_survey_note_code_unknown']='কোড সারণিতে নেই, ওপরে বেছে নেওয়া নোডের ধরন হিসেবে আমদানি করা হয়েছে।';
$ec_lang['lpn_survey_note_code_two_nodes']='একাধিক নোড কোড আছে, প্রথমটি ব্যবহার করা হয়েছে।';
$ec_lang['lpn_survey_note_code_unread']='প্রতিটি শব্দ এই পেজের পড়া কোড নয়, বিবরণে রাখা হয়েছে।';
$ec_lang['lpn_survey_note_vertex_text']='প্রতিটি শব্দ এই পেজের পড়া কোড নয়, এবং শীর্ষবিন্দু কোনো বিবরণ রাখে না।';
$ec_lang['lpn_survey_note_join_missing']='JPN বা CPN এমন একটি বিন্দুর নাম দিয়েছে যা এই ফাইল বা প্রকল্পে নেই, এর জন্য কোনো পাইপ আঁকা হয়নি।';
$ec_lang['lpn_survey_note_join_no_line']='লাইন কোড ছাড়া একটি বিন্দুতে JPN বা CPN আছে, এর জন্য কোনো পাইপ আঁকা হয়নি।';
$ec_lang['lpn_survey_note_pipe_one_node']='এই লাইন মাঝখানে অন্য কোনো নোড ছাড়াই একই নোডে ফিরে আসে, এর জন্য কোনো পাইপ আঁকা হয়নি।';
$ec_lang['lpn_survey_note_line_one_point']='লাইনে একমাত্র বিন্দু, এ থেকে কোনো পাইপ আঁকা হয়নি।';
$ec_lang['lpn_survey_note_vertices']='যে বিন্দুগুলো পাইপের শীর্ষবিন্দু হয়েছে: {detail}। শীর্ষবিন্দু কোনো নাম, উচ্চতা বা বিবরণ রাখে না।';
$ec_lang['lpn_survey_note_no_desc']='ফিল্ড কোড চালু আছে, কিন্তু এই ফাইলে কোনো বিবরণ কলাম নেই, তাই কোনো কোড পড়া হয়নি।';
$ec_lang['lpn_survey_note_ring_junction']='বৃত্তটি বন্ধ করার জন্য এই বিন্দুটি একটি সংযোগস্থল হয়েছে।';
$ec_lang['lpn_survey_note_pipe_zero_length']='এই বিন্দুটি আগের নোডের একই স্থানে, তাই তাদের মধ্যবর্তী পাইপের কোনো দৈর্ঘ্য নেই।';
$ec_lang['lpn_survey_note_node_on_pipe']='এই বিন্দুটি ঠিক এমন একটি পাইপের ওপর, যার সাথে এটি যুক্ত নয়। তারা সংযুক্ত হলে তা বোঝাতে JPN যোগ করুন।';
$ec_lang['lpn_settings_demand_model']='চাহিদা মডেল';
$ec_lang['lpn_settings_demand_model_tip']='সংযোগস্থল কীভাবে প্রবাহ পায় তা বেছে নিন। চাহিদা-চালিত (DDA) চাপ যা-ই হোক, প্রতিটি চাহিদা পূর্ণ মাত্রায় সরবরাহ করে। চাপ-চালিত (PDA) প্রয়োজনীয় চাপের নিচে চাপ থাকলে চাহিদার চেয়ে কম সরবরাহ করে, এবং শুধু EPANET সমাধানকারী এটি হিসাব করে।';
$ec_lang['lpn_settings_demand_model_dda']='চাহিদা-চালিত';
$ec_lang['lpn_settings_demand_model_pda']='চাপ-চালিত';
$ec_lang['lpn_settings_min_pressure']='সর্বনিম্ন চাপ';
$ec_lang['lpn_settings_min_pressure_tip']='যে চাপে বা তার নিচে একটি সংযোগস্থল কোনো প্রবাহ পায় না তা লিখুন। প্রকল্পের চাপের একক ব্যবহার করুন।';
$ec_lang['lpn_settings_req_pressure']='প্রয়োজনীয় চাপ';
$ec_lang['lpn_settings_req_pressure_tip']='যে চাপে বা তার ওপরে একটি সংযোগস্থল পূর্ণ চাহিদা পায় তা লিখুন। এটি সর্বনিম্ন চাপের চেয়ে বেশি হতে হবে। প্রকল্পের চাপের একক ব্যবহার করুন। EPANET-এর ডিফল্ট ব্যবহার করতে ফাঁকা রাখুন, যা US প্রবাহ এককের জন্য psi এবং অন্যথায় মিটার।';
$ec_lang['lpn_settings_pressure_exponent']='চাপের সূচক';
$ec_lang['lpn_settings_pressure_exponent_tip']='সেই কার্ভের সূচক লিখুন যা সর্বনিম্ন চাপে শূন্য প্রবাহ থেকে প্রয়োজনীয় চাপে পূর্ণ চাহিদা পর্যন্ত ওঠে।';
$ec_lang['lpn_result_delivered_demand']='সরবরাহকৃত চাহিদা';
$ec_lang['lpn_result_delivered_demand_tip']='চাপ-চালিত চাহিদা মডেলে এই সংযোগস্থল প্রকৃতপক্ষে যে প্রবাহ পায়। প্রয়োজনীয় চাপের নিচে চাপ থাকলে এটি চাহিদার চেয়ে কম হয়।';
$ec_lang['lpn_result_demand_deficit']='চাহিদার ঘাটতি';
$ec_lang['lpn_result_demand_deficit_tip']='এই সংযোগস্থলের যে চাহিদা সরবরাহ করা হয় না, কারণ চাপ প্রয়োজনীয় চাপের নিচে।';
$ec_lang['lpn_pda_deficit_note']='চাহিদার চেয়ে কম পাওয়া সংযোগস্থল: {n}টি।';
$ec_lang['lpn_diag_pda_pressures']='প্রয়োজনীয় চাপ সর্বনিম্ন চাপের চেয়ে বেশি হতে হবে। সেটিংসে একটি বদলান।';
$ec_lang['lpn_inp_drop_pressure_unit']='এই ফাইলে এমন একটি চাপের একক আছে যা এই পেজ তার প্রবাহ এককের জন্য যা পড়ে তার চেয়ে ভিন্ন, অর্থাৎ US এককের জন্য psi এবং অন্যথায় মিটার। ফাইলের প্রতিটি চাপ সেভাবেই পড়া হয়, তাই এতে থাকা ভালভ সেটিং, এমিটার ও চাপ-চালিত সীমা পরীক্ষা করুন। লাইনটি রাখা হয়েছে এবং আবার লেখা হয়।';

// Map > Screenshot (Tom, 2026-10-05): a snipping tool that re-draws the dragged map area larger than its screen size (3x unless the Screenshot box says otherwise).
$ec_lang['lpn_screenshot_menu']='স্ক্রিনশট';
$ec_lang['lpn_screenshot_tip']='আপনি যে মানচিত্র এলাকা টেনে নেন তার ছবি তুলুন, স্ক্রিনের চেয়ে বেশি রেজোলিউশনে। এতে চিহ্ন দিন, তারপর কপি বোতাম দিয়ে রিপোর্টে কপি করুন। না টেনে ক্লিক করলে পুরো মানচিত্র নেওয়া হয়।';
$ec_lang['lpn_screenshot_hint']='মানচিত্রের ওপর একটি আয়তক্ষেত্র টানুন, অথবা পুরো মানচিত্রের জন্য ক্লিক করুন। Esc বাতিল করে।';
$ec_lang['lpn_screenshot_copied']='স্ক্রিনশট কপি করা হয়েছে।';
$ec_lang['lpn_screenshot_saved']='এখানে ক্লিপবোর্ড পাওয়া যায় না, তাই স্ক্রিনশটটি PNG ফাইল হিসেবে ডাউনলোড করা হয়েছে।';
$ec_lang['lpn_screenshot_no_basemap']='রাস্তার মানচিত্র বা স্যাটেলাইট চিত্র অন্তর্ভুক্ত করা যায়নি।';
$ec_lang['lpn_screenshot_failed']='স্ক্রিনশট তৈরি করা যায়নি।';
$ec_lang['lpn_snip_hint_free']='স্নিপ করার এলাকার চারপাশে টানুন, অথবা পুরো মানচিত্রের জন্য ক্লিক করুন। Esc বাতিল করে।';
$ec_lang['lpn_snip_tip_rect']='একটি আয়তক্ষেত্র স্নিপ করুন (S)';
$ec_lang['lpn_snip_tip_free']='একটি মুক্তহস্ত আকৃতি স্নিপ করুন (S)';
$ec_lang['lpn_snip_tip_mode']='স্নিপের আকৃতি';
$ec_lang['lpn_snip_tip_map']='পুরো মানচিত্রের স্ক্রিনশট';
$ec_lang['lpn_snip_tip_pen']='কলম';
$ec_lang['lpn_snip_tip_eraser']='ইরেজার: একটি আঁচড় সরাতে সেটিতে ক্লিক করুন (E)';
$ec_lang['lpn_snip_tip_undo']='পূর্বাবস্থায় ফিরুন (Ctrl+Z)';
$ec_lang['lpn_snip_tip_redo']='পুনরায় করুন (Ctrl+Y)';
$ec_lang['lpn_snip_tip_copy']='কপি করুন (Ctrl+C)';
$ec_lang['lpn_screenshot_scale_tip']='স্ক্রিনের এলাকার গুণিতক হিসেবে ছবির আকার। বড়টি বেশি স্পষ্ট এবং ফাইল বড় করে।';
$ec_lang['lpn_prop_label_unit']='{label} ({unit})';
$ec_lang['lpn_prop_label_symbol_unit']='{label}, {symbol} ({unit})';
$ec_lang['lpn_prop_label_symbol']='{label}, {symbol}';
$ec_lang['lpn_guide_page_open']='অ্যাপ্লিকেশনটি খুলুন';
$ec_lang['lpn_guide_page_desc']='{name} ব্যবহারকারী নির্দেশিকা: প্রতিটি অধ্যায়ের জন্য একটি পৃষ্ঠা, মানচিত্র ও বৈশিষ্ট্য থেকে শুরু করে দৃশ্যকল্প, অগ্নিনির্বাপণ প্রবাহ বিশ্লেষণ এবং গুরুত্ব বিশ্লেষণ পর্যন্ত।';
$ec_lang['lpn_guide_page_what']='{name} হলো পানি বিতরণ নেটওয়ার্ক মডেলিংয়ের জন্য একটি বিনামূল্যের ওয়েব অ্যাপ্লিকেশন, EPANET-এর একটি সম্প্রসারণ।';
$ec_lang['lpn_guide_page_missing']='এমন কোনো অধ্যায় নেই। অধ্যায়গুলো নিচে তালিকাভুক্ত।';
$ec_lang['lpn_guide_text_demands_box']='নির্বাচিত সংযোগস্থলের চাহিদা বিভাগগুলো তালিকাভুক্ত করে, প্রতিটির জন্য একটি সারি, প্রতিটি বিভাগের মূল চাহিদা ও চাহিদা প্যাটার্নসহ। যোগ চিহ্নের বোতামটি একটি বিভাগ যোগ করে। একাধিক বিভাগ থাকলে বৈশিষ্ট্যে মূল চাহিদা হলো তাদের যোগফল এবং তা কেবল পড়ার জন্য। সংযোগস্থলে একত্র করা গ্রাহকরা তাদের চাহিদাসহ তালিকাভুক্ত হয়। একটি দৃশ্যকল্পে সম্পাদনা হলো একটি নিজস্ব মান এবং ভিত্তি বদলায় না।';
$ec_lang['lpn_guide_scn_move_term']='দৃশ্যকল্পের মধ্যে সরানো বা একত্র করা';
$ec_lang['lpn_guide_scn_move_def']='<p>এক দৃশ্যকল্প থেকে অন্য দৃশ্যকল্পে উপাদান সরাতে বা একত্র করতে, তাদের সারণি খুলুন, ডান-ক্লিকের প্রসঙ্গ মেনু থেকে <strong>দৃশ্যকল্প দেখান</strong> বেছে নিন, তারপর প্রতিটি দৃশ্যকল্পে প্রয়োজন মতো তাদের <strong>সক্রিয়</strong> কি না? সুইচ ও <strong>নিজস্ব মান মুছুন</strong> ঠিক করুন।</p>';
$ec_lang['lpn_guide_cmp_byasset_def']='<p>সারণির নিচে, <strong>উপাদান অনুযায়ী ফলাফল</strong> <strong>উপাদানের ধরন</strong>-এ বেছে নেওয়া ধরনের প্রতিটি উপাদানের জন্য একটি সারি তালিকাভুক্ত করে, প্রতিটি দৃশ্যকল্পে টিক দেওয়া প্রতিটি ফলাফলের জন্য একটি কলামসহ, যেমন ভিত্তি, Max day ও Peak hour-এ প্রতিটি সংযোগস্থলের চাপ। মোট চলার সময় আছে এমন একটি দৃশ্যকল্প পর্দায় দেখানো টাইম স্টেপে পড়া হয়, অথবা তার রান আগে শেষ হলে তার শেষ টাইম স্টেপে, এবং প্রতিটি শিরোনাম পড়া সময়টি দেখায়। যে দৃশ্যকল্প সমাধান করা যায় না তার কলামগুলো ফাঁকা থাকে এবং কেন তা বলে একটি নোট থাকে, এবং যে দৃশ্যকল্প কনভার্জ করেনি তা তার শিরোনামে (কনভার্জ করেনি) দিয়ে চিহ্নিত হয়। কপি সারণিটিকে ট্যাব-বিভক্ত টেক্সট হিসেবে ক্লিপবোর্ডে রাখে, স্প্রেডশিটে পেস্ট করার জন্য প্রস্তুত। <strong>CSV ডাউনলোড করুন</strong> একই সারণি একটি ফাইল হিসেবে সংরক্ষণ করে। দুটোতেই শিরোনামে একক থাকে এবং সংখ্যাগুলো পুরোপুরি থাকে, বাক্সে দেখানো রাউন্ডিং ছাড়া। একটি প্রবাহের চিহ্ন শুধু সেই দিক দেখায় যা সলভার পাইপের জন্য ধরে নিয়েছে; সলভারের বাইরে এর একমাত্র ব্যবহার হলো এই সারণিতে দেখানো যে দৃশ্যকল্পগুলোর মধ্যে কোনো প্রবাহের দিক বদলেছে কি না।</p>';
$ec_lang['lpn_guide_ff_dur_def']='<p>প্রকল্পে বর্ধিত সময়কাল সিমুলেশন থাকলে, <strong>পরীক্ষা করা প্রতিবেদন ধাপ</strong>-এর অধীনে <strong>নির্দিষ্ট সময়কালের জন্য একটি অগ্নিকাণ্ড</strong> বেছে নিন। তখন <strong>প্রয়োজনীয় অগ্নিনির্বাপণ প্রবাহ</strong> মানচিত্রে নির্বাচিত একটি সংযোগস্থলে টানা হয়, <strong>অগ্নিকাণ্ড শুরুর সময়</strong>-এ দেওয়া সময় থেকে শুরু করে <strong>অগ্নিকাণ্ডের সময়কাল</strong> পর্যন্ত চলে, দুটিই প্যাটার্ন টাইম স্টেপের পূর্ণ গুণিতক। পুরো সিমুলেশন নেটওয়ার্কের একটি কপিতে চালানো হয় এবং অগ্নিকাণ্ড ছাড়া একই সিমুলেশনের সাথে তুলনা করা হয়। সারসংক্ষেপ জানায় সংযোগস্থলটি অগ্নিকাণ্ডের সময় <strong>ধরে রাখতে হবে এমন অবশিষ্ট চাপ</strong> ধরে রাখে কি না, যেকোনো জায়গায় সর্বনিম্ন চাপ কত, কোনো ট্যাংক খালি হয় কি না, এবং অগ্নিকাণ্ডের পরে সিস্টেম স্বাভাবিক হয় কি না। একটি সারণি প্রতিটি ট্যাংকের সর্বনিম্ন স্তর দেয়, আরেকটি প্রতিটি প্রতিবেদন ধাপে অগ্নিকাণ্ডের সংযোগস্থলের চাপ দেয়।</p>';
$ec_lang['lpn_ex_valves_title']='ভালভের ধরন, gpm (US)';
$ec_lang['lpn_ex_valves_desc']='একটি পাহাড়চূড়ার জলাধার একটি PBV-র মাধ্যমে একটি হাবকে সরবরাহ করে, যার থেকে একটি PRV, PSV, FCV, TCV ও GPV শাখা বের হয়েছে, প্রতিটিই সমাধান করা নেটওয়ার্কে নিয়ন্ত্রণ করছে। গ্যালন প্রতি মিনিট, ফুট ও ইঞ্চিসহ।';
$ec_lang['lpn_ex_extension_si_title']='জনসন সিটি সম্প্রসারণ, L/s (SI)';
$ec_lang['lpn_ex_extension_si_desc']='পরীক্ষামূলক ক্যালিব্রেশন দৃশ্যকল্পসহ একটি প্রধান পাইপ সম্প্রসারণের মডেল। টেক্সাসের জনসন সিটিতে হাইড্রান্ট প্রবাহ পরীক্ষার ভিত্তিতে বিদ্যমান সিস্টেমকে একটি জলাধার ও একটি পাম্প হিসেবে মডেল করা হয়েছে। 300 মিমি ও 200 মিমি প্রধান পাইপের একটি নতুন লুপ এর সাথে যুক্ত। একটি অগ্নিনির্বাপণ হাইড্রান্ট সংযোগস্থল 14 মিটার অবশিষ্ট চাপে 95 L/s সরবরাহ করে। লিটার প্রতি সেকেন্ড, মিটার ও মিলিমিটারসহ।';
$ec_lang['lpn_ex_extension_title']='জনসন সিটি সম্প্রসারণ, gpm (US)';
$ec_lang['lpn_ex_extension_desc']='পরীক্ষামূলক ক্যালিব্রেশন দৃশ্যকল্পসহ একটি প্রধান পাইপ সম্প্রসারণের মডেল। টেক্সাসের জনসন সিটিতে হাইড্রান্ট প্রবাহ পরীক্ষার ভিত্তিতে বিদ্যমান সিস্টেমকে একটি জলাধার ও একটি পাম্প হিসেবে মডেল করা হয়েছে। 12 ইঞ্চি ও 8 ইঞ্চি প্রধান পাইপের একটি নতুন লুপ এর সাথে যুক্ত। একটি অগ্নিনির্বাপণ হাইড্রান্ট সংযোগস্থল 20 psi অবশিষ্ট চাপে 1,500 gpm সরবরাহ করে। গ্যালন প্রতি মিনিট, ফুট ও ইঞ্চিসহ।';
$ec_lang['lpn_ex_well_si_title']='মান্ডে কূপ ও ট্যাংক, L/s (SI)';
$ec_lang['lpn_ex_well_si_desc']='টেক্সাসের মান্ডেতে একটি কূপ, পাম্প, চেক ভালভ, লুপ ও উঁচু ট্যাংক, একটি 24 ঘণ্টার বর্ধিত সময়কাল সিমুলেশন এবং Max day ও Peak hour-এর দৃশ্যকল্পসহ। একটি অগ্নিনির্বাপণ হাইড্রান্ট সংযোগস্থল 14 মিটার অবশিষ্ট চাপে 32 L/s সরবরাহ করে। লিটার প্রতি সেকেন্ড, মিটার ও মিলিমিটারসহ।';
$ec_lang['lpn_ex_well_title']='মান্ডে কূপ ও ট্যাংক, gpm (US)';
$ec_lang['lpn_ex_well_desc']='টেক্সাসের মান্ডেতে একটি কূপ, পাম্প, চেক ভালভ, লুপ ও উঁচু ট্যাংক, একটি 24 ঘণ্টার বর্ধিত সময়কাল সিমুলেশন এবং Max day ও Peak hour-এর দৃশ্যকল্পসহ। একটি অগ্নিনির্বাপণ হাইড্রান্ট সংযোগস্থল 20 psi অবশিষ্ট চাপে 500 gpm সরবরাহ করে। গ্যালন প্রতি মিনিট, ফুট ও ইঞ্চিসহ।';
$ec_lang['lpn_result_status_cv']='CV';
$ec_lang['lpn_ovm_dot_clear_one']='এই নিজস্ব মান মুছতে ক্লিক করুন।';
$ec_lang['lpn_ovm_dot_alt']='এই নিজস্ব মান "{alternative}" বিকল্পে সংরক্ষিত।';
$ec_lang['lpn_ovm_dot_alt_shared']='এই নিজস্ব মান "{alternative}" বিকল্পে সংরক্ষিত, যা {list}-ও ব্যবহার করে, তাই এটি মুছলে বা বদলালে সেগুলোও বদলায়।';
$ec_lang['lpn_ovm_dot_set_from']='{name} থেকে উত্তরাধিকারসূত্রে পাওয়া। দেখানো মান ধরে রেখে এই দৃশ্যকল্পে এটিকে নিজস্ব মান করতে ক্লিক করুন।';
$ec_lang['lpn_morph_vertex']='শীর্ষবিন্দু';
$ec_lang['lpn_morph_vertex_base']='একটি সংযোগস্থলকে শীর্ষবিন্দুতে পরিবর্তন করা যায় শুধু ভিত্তিতে, কারণ পাইপের বাঁকগুলো প্রতিটি দৃশ্যকল্পে একই।';
$ec_lang['lpn_morph_vertex_base_ask']='একটি সংযোগস্থলকে শীর্ষবিন্দুতে পরিবর্তন করা যায় শুধু ভিত্তিতে, কারণ পাইপের বাঁকগুলো প্রতিটি দৃশ্যকল্পে একই। ভিত্তিতে গিয়ে পরিবর্তন করবেন?';
$ec_lang['lpn_morph_vertex_switch']='ভিত্তিতে গিয়ে পরিবর্তন করুন';
$ec_lang['lpn_morph_vertex_type']='{id} শীর্ষবিন্দুতে পরিবর্তিত হয়নি: শুধু একটি সংযোগস্থল শীর্ষবিন্দু হতে পারে।';
$ec_lang['lpn_morph_vertex_links']='{id} শীর্ষবিন্দুতে পরিবর্তিত হয়নি: এটি {n}টি পাইপ যুক্ত করে, এবং একটি শীর্ষবিন্দু ঠিক একটি পাইপের অংশ, তাই একটি সংযোগস্থলকে ঠিক দুটি পাইপ যুক্ত করতে হবে।';
$ec_lang['lpn_morph_vertex_kind']='{id} শীর্ষবিন্দুতে পরিবর্তিত হয়নি: এর সাথে একটি পাম্প বা ভালভ যুক্ত, এবং একটি শীর্ষবিন্দু শুধু একটি পাইপের অংশ।';
$ec_lang['lpn_morph_vertex_loop']='{id} শীর্ষবিন্দুতে পরিবর্তিত হয়নি: এর দুটি পাইপ একই অন্য সংযোগস্থলে মিলেছে, এবং একটি পাইপ একই সংযোগস্থলে শুরু ও শেষ হতে পারে না।';
$ec_lang['lpn_morph_vertex_demand']='{id} শীর্ষবিন্দুতে পরিবর্তিত হয়নি: এর চাহিদা বা এমিটার সহগ আছে, এবং একটি শীর্ষবিন্দুর তা নেই। আগে সেগুলো 0 করুন।';
$ec_lang['lpn_morph_vertex_customers']='{id} শীর্ষবিন্দুতে পরিবর্তিত হয়নি: এর সাথে গ্রাহক যুক্ত, এবং একটি শীর্ষবিন্দুর তা নেই।';
$ec_lang['lpn_morph_vertex_text']='{id} শীর্ষবিন্দুতে পরিবর্তিত হয়নি: এর সাথে একটি টেক্সট সংযুক্ত।';
$ec_lang['lpn_morph_vertex_pipes']='{id} শীর্ষবিন্দুতে পরিবর্তিত হয়নি: এর দুটি পাইপের ব্যাস বা রাফনেস আলাদা, এবং একটি পাইপ দুটিই ধারণ করতে পারে না।';
$ec_lang['lpn_morph_vertex_own']='{id} শীর্ষবিন্দুতে পরিবর্তিত হয়নি: এর নিজস্ব উচ্চতা, ট্যাগ, বিবরণ বা অন্য তথ্য আছে, এবং একটি শীর্ষবিন্দুর তা নেই। আগে সেই তথ্য মুছুন।';
$ec_lang['lpn_morph_vertex_clear_both']='{id}-এ উচ্চতা {elev} ও চাহিদা {demands} মুছবেন?';
$ec_lang['lpn_morph_vertex_clear_elev']='{id}-এ উচ্চতা {elev} মুছবেন?';
$ec_lang['lpn_morph_vertex_clear_demand']='{id}-এ চাহিদা {demands} মুছবেন?';
$ec_lang['lpn_morph_vertex_clear_quality']='{id}-এ প্রাথমিক গুণমান {quality} মুছবেন?';
$ec_lang['lpn_morph_vertex_clear_also']='প্রাথমিক গুণমান {quality}-ও মুছে যায়।';
$ec_lang['lpn_morph_vertex_done']='{n}টিকে শীর্ষবিন্দুতে পরিবর্তন করা হয়েছে। প্রতিটিতে দুটি পাইপ এখন একটি পাইপ, যা প্রথমটির ID ও মান রাখে।';
$ec_lang['lpn_calc_hint']='“স্বয়ংক্রিয়ভাবে পুনরায় গণনা করুন” চালু থাকলে এই কমান্ডের প্রয়োজন নেই।';
$ec_lang['lpn_calc_hint_mute']='এটি আর দেখাবেন না';
$ec_lang['lpn_replace_selected_only']='শুধু নির্বাচিত উপাদান';
$ec_lang['lpn_dxf_note_headloss']='হেড ক্ষতির সূত্র: {formula} ({code})। ROUGHNESS হলো সেই সূত্রের রাফনেস সহগ।';
$ec_lang['lpn_dxf_note_demand_multiplier']='চাহিদা গুণক: {n}।';
$ec_lang['lpn_dxf_sections_header']='এই নেটওয়ার্কের EPANET বিভাগ: প্যাটার্ন, নিয়ন্ত্রণ, নিয়ম, সময়, বিকল্প এবং ব্লক যা ধারণ করতে পারে না এমন অন্য সেটিংস। DXF আমদানির সময় EPANET++ এই টেক্সট আবার পড়ে। আপনি এই টেক্সট সরাতে বা এর স্তর ফ্রিজ করতে পারেন; এটি {layer} স্তরে রাখুন।';
$ec_lang['lpn_dxf_curve_points']='পাম্প হেড কার্ভের বিন্দু (প্রবাহ, হেড)';
$ec_lang['lpn_file_import_msx']='EPANET-MSX ফাইল…';
$ec_lang['lpn_file_import_msx_tip']='এই প্রকল্পে একটি EPANET-MSX ফাইল (.msx) সংযুক্ত করুন, অথবা ইতিমধ্যে সংযুক্তটি দেখান। এটি প্রকল্পের সাথে রাখা হয়, অপরিবর্তিত অবস্থায় আবার লেখা হয়, এবং একটি বর্ধিত সময়কাল সিমুলেশনে EPANET-MSX ইঞ্জিন দিয়ে চালানো হয়।';
$ec_lang['lpn_file_export_item_msx']='EPANET-MSX ফাইল…';
$ec_lang['lpn_file_export_msx_tip']='সংযুক্ত EPANET-MSX ফাইলটি আমদানির সময়ে যেমন ছিল ঠিক তেমনই ডাউনলোড করুন।';
$ec_lang['lpn_msx_report_heading']='সংযুক্ত {file}';
$ec_lang['lpn_msx_report_kept']='এই EPANET-MSX ফাইলটি প্রকল্পের সাথে রাখা হয় এবং EPANET-MSX ফাইল রপ্তানির সময় অপরিবর্তিত অবস্থায় আবার লেখা হয়। সেটিংস, হিসাব, গুণমান-এর অধীনে পানির গুণমান বহু-প্রজাতি (EPANET-MSX)-তে সেট করা হয়েছে, তাই একটি বর্ধিত সময়কাল সিমুলেশন ফাইলের প্রতিটি প্রজাতি চালায়।';
$ec_lang['lpn_msx_report_species']='ফাইলের প্রজাতি: {list}।';
$ec_lang['lpn_msx_report_no_species']='ফাইলে কোনো প্রজাতি তালিকাভুক্ত নেই।';
$ec_lang['lpn_msx_too_big']='{file} ব্রাউজার সংরক্ষণে রাখার জন্য খুব বড়, তাই এটি সংযুক্ত করা হয়নি।';
$ec_lang['lpn_msx_report_missing']='ফাইলের যে ID এই নেটওয়ার্কে নেই: {ids}।';
$ec_lang['lpn_msx_not_msx']='{file} একটি EPANET-MSX ফাইল বলে মনে হয় না: এতে কোনো [SPECIES] বিভাগ নেই।';
$ec_lang['lpn_msx_attached_heading']='সংযুক্ত EPANET-MSX ফাইল: {file}';
$ec_lang['lpn_msx_removed']='এই প্রকল্প থেকে {file} সরানো হয়েছে।';
$ec_lang['lpn_quality_msx']='বহু-প্রজাতি (EPANET-MSX)';
$ec_lang['lpn_quality_msx_species']='প্রজাতি';
$ec_lang['lpn_quality_msx_species_tip']='যে EPANET-MSX প্রজাতি মানচিত্রের রং, সারণি প্যানেল ও গ্রাফ প্যানেল দেখায়। ফাইলের প্রতিটি প্রজাতি একই রানে গণনা করা হয়, তাই এটি বদলাতে নতুন রান লাগে না। মান EPANET-MSX ফাইল যে এককে ঘোষণা করে সেই এককে: বাল্ক প্রজাতির জন্য প্রতি লিটারে ভর, প্রাচীর প্রজাতির জন্য প্রতি একক ক্ষেত্রফলে ভর।';
$ec_lang['lpn_quality_msx_none']='এই প্রকল্পে কোনো EPANET-MSX ফাইল সংযুক্ত নেই। ফাইল, আমদানি, নেটওয়ার্ক, EPANET-MSX ফাইল দিয়ে একটি সংযুক্ত করুন।';
$ec_lang['lpn_result_msx_tip']='এই EPANET-MSX প্রজাতির মান, EPANET-MSX ইঞ্জিন দিয়ে গণনা করা, EPANET-MSX ফাইল যে এককে ঘোষণা করে সেই এককে। একটি লিংকের জন্য এটি লিংক বরাবর গড়।';
$ec_lang['lpn_inpup_ask_title']='{file} আমদানি করুন';
$ec_lang['lpn_inpup_lead']='এই EPANET ফাইলটি কোথায় আমদানি করবেন তা বেছে নিন: একটি নতুন প্রকল্পে, অথবা এই প্রকল্পে।\n\nআমদানির সময় উপাদানগুলো ID দিয়ে মেলানো হয়। মিলে যাওয়া উপাদানের মান বদলায়, শুধু ফাইলে থাকা উপাদান যোগ হয়, এবং শুধু এই প্রকল্পে থাকা উপাদান অপরিবর্তিত থাকে।';
$ec_lang['lpn_inpup_how']='এই প্রকল্পে উপাদানগুলো ID দিয়ে মেলানো হয়। মিলে যাওয়া উপাদানের মান বদলায়, শুধু ফাইলে থাকা উপাদান যোগ হয়, এবং শুধু এই প্রকল্পে থাকা উপাদান অপরিবর্তিত থাকে।';
$ec_lang['lpn_inpup_base_note']='ভিত্তি বেছে নিলে কোনো দৃশ্যকল্পের নিজস্ব মান মুছে যায় না।';
$ec_lang['lpn_inpup_btn_new']='একটি নতুন প্রকল্প';
$ec_lang['lpn_inpup_btn_project']='এই প্রকল্প, {project}';
$ec_lang['lpn_inpup_btn_scenario']='{scenario}, এখন খোলা';
$ec_lang['lpn_inpup_btn_newscn']='একটি নতুন দৃশ্যকল্প, {parent}-এর শাখা';
$ec_lang['lpn_inpup_newscn_name']='নাম, যদি আপনি নতুন দৃশ্যকল্প বেছে নেন';
$ec_lang['lpn_inpup_new_scn']='{scenario} দৃশ্যকল্প তৈরি করা হয়েছে, {parent}-এর শাখা হিসেবে, এবং খোলা হয়েছে।';
$ec_lang['lpn_inpup_btn_newscn_basic']='একটি নতুন দৃশ্যকল্প';
$ec_lang['lpn_inpup_new_scn_basic']='{scenario} দৃশ্যকল্প তৈরি করা হয়েছে এবং খোলা হয়েছে।';
$ec_lang['lpn_inpup_new_none']='কোনো দৃশ্যকল্প তৈরি করা হয়নি।';
$ec_lang['lpn_survey_where_title']='জরিপ করা বিন্দু আমদানি করুন';
$ec_lang['lpn_survey_where_lead']='প্রতিটি বিন্দু একটি নোড হয়। নোডগুলো কোথায় যাবে তা বেছে নিন।';
$ec_lang['lpn_survey_where_note']='একটি দৃশ্যকল্পে নোডগুলো ভিত্তিতে নিষ্ক্রিয় এবং শুধু সেখানে সক্রিয়। ভিত্তি বেছে নিলে সেগুলো ভিত্তিতে যোগ হয়, তাই প্রতিটি দৃশ্যকল্প সেগুলো উত্তরাধিকারসূত্রে পায়।';
$ec_lang['lpn_inpup_title']='EPANET ফাইল থেকে হালনাগাদ করুন';
$ec_lang['lpn_gjup_lead']='এই GeoJSON ফাইলটি কোথায় আমদানি করবেন তা বেছে নিন: একটি নতুন প্রকল্পে, অথবা এই প্রকল্পে।\n\nআমদানির সময় উপাদানগুলো ID দিয়ে মেলানো হয়। মিলে যাওয়া উপাদানের মান বদলায়, শুধু ফাইলে থাকা উপাদান যোগ হয়, এবং শুধু এই প্রকল্পে থাকা উপাদান অপরিবর্তিত থাকে।';
$ec_lang['lpn_gjup_title']='GeoJSON ফাইল থেকে হালনাগাদ করুন';
$ec_lang['lpn_gjup_h_notes']='আমদানির নোট';
$ec_lang['lpn_inpup_heading']='{file} আমদানি করা হয়েছে {project}-এর {scenario}-এ';
$ec_lang['lpn_inpup_counts']='পরিবর্তিত মান ({n}), উপাদানে ({m})। যোগ করা উপাদান ({a})। ফাইলে নেই এমন রাখা উপাদান ({k})।';
$ec_lang['lpn_inpup_undo']='পূর্বাবস্থায় ফিরুন এর সবকিছু এক ধাপে ফেরায়।';
$ec_lang['lpn_inpup_nothing']='এখানকার কোনো উপাদানের সাথে মেলে ফাইলের এমন প্রতিটি মান {scenario}-এ ইতিমধ্যে একই।';
$ec_lang['lpn_inpup_status']='{file} আমদানি করা হয়েছে {project}-এর {scenario}-এ। পরিবর্তিত মান ({n})। যোগ করা উপাদান ({a})।';
$ec_lang['lpn_inpup_h_changed']='পরিবর্তিত মান';
$ec_lang['lpn_inpup_row']='{id}, {property}: {old} থেকে {new}';
$ec_lang['lpn_inpup_more']='আরও {n}টি';
$ec_lang['lpn_inpup_blank']='ফাঁকা';
$ec_lang['lpn_inpup_h_added']='যোগ করা উপাদান';
$ec_lang['lpn_inpup_h_kept']='রাখা হয়েছে, ফাইলে নেই';
$ec_lang['lpn_inpup_h_na']='প্রয়োগ করা হয়নি';
$ec_lang['lpn_inpup_na_general']='ফাইলে {items}-ও আছে। সেগুলো প্রয়োগ করা হয়নি।';
$ec_lang['lpn_inpup_na_type']='ফাইল এই উপাদানগুলোর জন্য ভিন্ন ধরন জানায়, তাই তাদের কোনো মান বদলানো হয়নি: {ids}';
$ec_lang['lpn_inpup_na_owned']='পাইপের ধরন এই পাইপগুলোর কিছু মান জানায়, তাই সেই মানগুলো বদলানো হয়নি: {ids}';
$ec_lang['lpn_inpup_na_roughness']='রাফনেস প্রয়োগ করা হয়নি, কারণ এই প্রকল্প ডার্সি-ভাইসবাখ সূত্র ব্যবহার করে এবং সেই ক্ষেত্রে রাফনেস তুলনা করা হয় না।';
$ec_lang['lpn_inpup_na_geo']='শুধু ফাইলে থাকা উপাদান ({n}) যোগ করা হয়নি, কারণ ফাইল ও এই প্রকল্প ভিন্ন স্থানাঙ্ক ব্যবস্থা ব্যবহার করে।';
$ec_lang['lpn_inpup_na_refs']='যোগ করা এই উপাদানগুলো এমন একটি প্যাটার্ন বা কার্ভের উল্লেখ করে যা এই প্রকল্পে নেই, তাই উল্লেখটি বাদ দেওয়া হয়েছে: {ids}';
$ec_lang['lpn_inpup_na_msx']='এই ফাইলের সাথে বেছে নেওয়া .msx ফাইলটি পড়া হয়নি। এটি এই প্রকল্পে সংযুক্ত করতে, এটি একা বেছে নিন।';
$ec_lang['lpn_inpup_refused_heading']='{project}-এ কিছুই বদলানো হয়নি।';
$ec_lang['lpn_inpup_refused_lead']='ফাইলের একক এই প্রকল্পের এককের থেকে আলাদা, এবং এই পৃষ্ঠা ফাইলের সংখ্যা রূপান্তর করে না। ফাইলটি নতুন প্রকল্প হিসেবে আমদানি করুন, অথবা একই একক ব্যবহার করা একটি প্রকল্প খুলুন।';
$ec_lang['lpn_inpup_unit_row']='{family}: ফাইল {file} ব্যবহার করে এবং এই প্রকল্প {project} ব্যবহার করে।';
$ec_lang['lpn_inpup_method_row']='হেড ক্ষতির সূত্র: ফাইল {file} ব্যবহার করে এবং এই প্রকল্প {project} ব্যবহার করে।';
$ec_lang['lpn_inpup_refused_lead_formula']='ফাইলের হেড ক্ষতির সূত্র এই প্রকল্পের সূত্র থেকে আলাদা, এবং এই পৃষ্ঠা রাফনেস মান রূপান্তর করে না। ফাইলটি নতুন প্রকল্প হিসেবে আমদানি করুন, অথবা একই সূত্র ব্যবহার করা একটি প্রকল্প খুলুন।';
$ec_lang['lpn_inpup_refused_lead_both']='ফাইলের একক ও হেড ক্ষতির সূত্র এই প্রকল্পের থেকে আলাদা, এবং এই পৃষ্ঠা ফাইলের সংখ্যা রূপান্তর করে না। ফাইলটি নতুন প্রকল্প হিসেবে আমদানি করুন, অথবা একই একক ও সূত্র ব্যবহার করা একটি প্রকল্প খুলুন।';
$ec_lang['lpn_inpup_failed']='হালনাগাদ শেষ হওয়ার আগেই থেমে গেছে, তাই {project}-এ কিছুই বদলানো হয়নি। এটি খুলতে ফাইলটি নতুন প্রকল্প হিসেবে আমদানি করুন। কারণ: {reason}';
$ec_lang['lpn_inpup_i_positions']='বিদ্যমান উপাদানের অবস্থান';
$ec_lang['lpn_inpup_i_connections']='সংযোগ';
$ec_lang['lpn_inpup_i_descriptions']='বিবরণ';
$ec_lang['lpn_inpup_i_patterns']='প্যাটার্ন';
$ec_lang['lpn_inpup_i_curves']='কার্ভ';
$ec_lang['lpn_inpup_i_controls']='নিয়ন্ত্রণ';
$ec_lang['lpn_inpup_i_rules']='নিয়ম';
$ec_lang['lpn_inpup_i_options']='বিকল্প';
$ec_lang['lpn_roughness_method_note']='⚠ {method}-এর জন্য স্বাভাবিক পরিসরের বাইরে রাফনেসযুক্ত পাইপ: {n}। মানগুলো অপরিবর্তিত এবং হয়তো অন্য ঘর্ষণ পদ্ধতির জন্য লেখা হয়েছিল।';
$ec_lang['lpn_field_cv_tip']='এই পাইপ চেক ভালভের মতো শুধু তার শুরুর নোড থেকে শেষের নোডে পানি যেতে দেয়। প্রবাহ উল্টে যেতে চাইলে পাইপটি বন্ধ হয়ে যায়, যতক্ষণ না আবার সামনের দিকে প্রবাহিত হতে পারে। EPANET এই অবস্থাকে CV বলে।';
$ec_lang['lpn_theme_hc']='উচ্চ বৈসাদৃশ্য';
$ec_lang['lpn_theme_amber']='অ্যাম্বার';
$ec_lang['lpn_theme_green']='সবুজ';
$ec_lang['lpn_theme_platinum']='প্ল্যাটিনাম';
$ec_lang['lpn_theme_rounded']='গোলাকার';
$ec_lang['lpn_theme_desktop']='ডেস্কটপ';
$ec_lang['lpn_theme_newspaper']='সংবাদপত্র';
$ec_lang['lpn_theme_arcade']='আর্কেড';
$ec_lang['lpn_theme_space']='মহাকাশ';
$ec_lang['lpn_theme_prairie']='প্রেইরি';
$ec_lang['lpn_ovl_clear_same']='উত্তরাধিকারসূত্রে পাওয়া মানের সমান নিজস্ব মান মুছুন';
$ec_lang['lpn_ovl_clear_same_ask']='{name}-এর যে নিজস্ব মানগুলো উত্তরাধিকারসূত্রে পাওয়া মানের সমান সেগুলো মুছবেন (মোট {n}টি)? প্রতিটি মান যেমন আছে তেমনই থাকে এবং আবার উত্তরাধিকারসূত্রে পাওয়া হয়। পূর্বাবস্থায় ফিরুন এটি ফেরায়।';
$ec_lang['lpn_settings_held_item']='{setting}: {restores}';
$ec_lang['lpn_ovm_restores']='মুছুন ফিরিয়ে আনে {value}, {source}।';
$ec_lang['lpn_settings_held_from']='{parent}-এর মান';
$ec_lang['lpn_settings_held_default']='ডিফল্ট';
$ec_lang['lpn_settings_held_none']='কোনো টেক্সট নেই';
$ec_lang['lpn_dem_scenario']='এখানে লেখা উচ্চতা {scenario} দৃশ্যকল্পে নিজস্ব মান হয়।';
$ec_lang['lpn_dem_base']='এখানে লেখা উচ্চতা ভিত্তিতে যায়, তাই যে দৃশ্যকল্প উচ্চতার নিজস্ব মান দেয়নি তারা সবাই সেগুলো উত্তরাধিকারসূত্রে পায়।';
$ec_lang['lpn_settings_grp_size']='আকার';
$ec_lang['lpn_settings_grp_angle']='কোণ';
$ec_lang['lpn_settings_grp_zoom']='জুম';
$ec_lang['lpn_settings_grp_positions']='অবস্থান';
$ec_lang['lpn_settings_grp_thematic']='থিমভিত্তিক';
$ec_lang['lpn_time_run_unbalanced']='টাইম স্টেপ ভারসাম্যহীন ({n})।';
$ec_lang['lpn_time_run_warnings']='সতর্কতা ({n})।';
$ec_lang['lpn_time_run_see_report']='{report} দেখুন।';
$ec_lang['lpn_scncmp_progress']='{total}টির মধ্যে {done}তম দৃশ্যকল্প সমাধান করা হচ্ছে…';
$ec_lang['lpn_scncmp_stopped']='{total}টির মধ্যে {done}টি দৃশ্যকল্পের পরে থামানো হয়েছে। নিচের ফলাফলগুলো ইতিমধ্যে শেষ হওয়া ফলাফল।';
$ec_lang['lpn_scnres_title']='উপাদান অনুযায়ী ফলাফল';
$ec_lang['lpn_scnres_col']='{quantity} ({unit}), {scenario}';
$ec_lang['lpn_scnres_none']='দেখানোর জন্য অন্তত একটি ফলাফলে টিক দিন।';
$ec_lang['lpn_scnres_empty']='এই প্রকল্পে এই উপাদানগুলোর কোনোটিই নেই।';
$ec_lang['lpn_scnres_time_note']='মোট চলার সময় আছে এমন একটি দৃশ্যকল্প পর্দায় দেখানো টাইম স্টেপ {time}-এ পড়া হয়, অথবা তার চালানো আগে শেষ হলে তার শেষ টাইম স্টেপে। প্রতিটি শিরোনাম পড়া সময়টি দেখায়।';
$ec_lang['lpn_scnres_at_time']='({time})';
$ec_lang['lpn_scnres_steady']='(স্থির অবস্থা)';
$ec_lang['lpn_scnres_not_converged']='(কনভার্জ করেনি)';
$ec_lang['lpn_scnres_not_converged_note']='{mark} চিহ্নিত একটি কলাম সমাধানকারী কনভার্জ না করেই থামার আগে সর্বশেষ যে ফলাফলে পৌঁছেছিল তা দেখায়।';
$ec_lang['lpn_scnres_failed']='{scenario} সমাধান করা যায়নি, তাই তার কলামগুলো ফাঁকা। {why}';
$ec_lang['lpn_scnres_flow_tip']='একটি প্রবাহের চিহ্ন হলো সমাধানকারীর অভ্যন্তরীণ দিকচিহ্ন। সমাধানকারীর বাইরে এর কোনো ব্যবহার নেই, শুধু এখানে দেখানো ছাড়া যে দৃশ্যকল্পগুলোর মধ্যে কোনো প্রবাহের দিক বদলেছে কি না।';
$ec_lang['lpn_scnres_stale']='পুনরায় গণনা বন্ধ, তাই মানচিত্রে ও সারণি প্যানেলের ফলাফল আগের সমাধান থেকে। এখানকার {scenario} কলামগুলো বর্তমান ইনপুট থেকে সমাধান করা এবং সেগুলো থেকে আলাদা হতে পারে।';
$ec_lang['lpn_report_copy_html']='HTML কপি করুন';
$ec_lang['lpn_demand_cats']='চাহিদা বিভাগ';
$ec_lang['lpn_demand_total_tip']='এই সংযোগস্থলের সব চাহিদা বিভাগের মূল চাহিদার যোগফল। একটি বিভাগ বদলাতে চাহিদা বিভাগ বাক্সটি খুলুন।';
$ec_lang['lpn_when']='পরীক্ষা করা প্রতিবেদন ধাপ';
$ec_lang['lpn_when_now']='পর্দায় দেখানো প্রতিবেদন ধাপ';
$ec_lang['lpn_when_hour']='একটি বেছে নেওয়া প্রতিবেদন ধাপ';
$ec_lang['lpn_when_minp']='সর্বনিম্ন চাপের প্রতিবেদন ধাপ';
$ec_lang['lpn_when_all']='প্রতিটি প্রতিবেদন ধাপ, সবচেয়ে খারাপ ক্ষেত্র';
$ec_lang['lpn_when_step']='প্রতিবেদন ধাপ';
$ec_lang['lpn_when_run']='পুরো রান';
$ec_lang['lpn_dur_option']='নির্দিষ্ট সময়কালের জন্য একটি অগ্নিকাণ্ড';
$ec_lang['lpn_dur_start']='অগ্নিকাণ্ড শুরুর সময়';
$ec_lang['lpn_dur_junction']='অগ্নিকাণ্ডের সংযোগস্থল';
$ec_lang['lpn_dur_junction_none']='কোনোটি নির্বাচিত নয়। মানচিত্রে একটি সংযোগস্থল নির্বাচন করুন।';
$ec_lang['lpn_dur_junction_many']='একাধিক নির্বাচিত। মানচিত্রে একটি সংযোগস্থল নির্বাচন করুন।';
$ec_lang['lpn_dur_length']='অগ্নিকাণ্ডের সময়কাল';
$ec_lang['lpn_dur_length_tip']='ঘণ্টা ও মিনিট, যেমন 2:00। অগ্নিনির্বাপণ প্রবাহ হলো প্রয়োজনীয় অগ্নিনির্বাপণ প্রবাহ, যা মানচিত্রে নির্বাচিত একটি সংযোগস্থলে শুরুর সময় থেকে এই সময় ধরে টানা হয়। পুরো বর্ধিত সময়কাল সিমুলেশন নেটওয়ার্কের একটি কপিতে চালানো হয় এবং অগ্নিকাণ্ড ছাড়া একই রানের সাথে তুলনা করা হয়। শুরুর সময় ও সময়কাল প্যাটার্ন টাইম স্টেপের পূর্ণ গুণিতক হতে হবে। সর্বশেষ প্রতিবেদন ধাপে কোনো সংযোগস্থল অগ্নিকাণ্ডহীন রান থেকে প্রায় 0.14 psi (1 kPa)-এর বেশি এবং কোনো ট্যাংক প্রায় 0.3 ft (0.1 m)-এর বেশি দূরে না থাকলে সিস্টেম স্বাভাবিক হয়েছে ধরা হয়।';
$ec_lang['lpn_dur_no_junction']='অগ্নিকাণ্ডের জন্য একটি সংযোগস্থল নির্বাচন করুন।';
$ec_lang['lpn_dur_bad_time']='শুরুর সময় ও সময়কাল প্যাটার্ন টাইম স্টেপ {step}-এর পূর্ণ গুণিতক হতে হবে, এবং অগ্নিকাণ্ড রানের মধ্যে শুরু হতে হবে।';
$ec_lang['lpn_dur_head']='সংযোগস্থল {id}-এ {flow} অগ্নিনির্বাপণ প্রবাহ, {start} থেকে {end} পর্যন্ত।';
$ec_lang['lpn_dur_holds']='✓ সংযোগস্থল {id} অগ্নিকাণ্ডের সময় অন্তত {pressure} ধরে রাখে, {residual}-এর অবশিষ্ট চাপের ওপরে, {time}-এ।';
$ec_lang['lpn_dur_shortfall']='⚠ সংযোগস্থল {id}-এ {time}-এ {flow} অগ্নিনির্বাপণ প্রবাহের মধ্যে মাত্র {delivered} সরবরাহ হয়, তাই অবশিষ্ট চাপ সেই অগ্নিকাণ্ডের পরীক্ষা নয়।';
$ec_lang['lpn_dur_fails']='⚠ সংযোগস্থল {id} অগ্নিকাণ্ডের সময় {pressure}-এ নেমে যায়, {residual}-এর অবশিষ্ট চাপের নিচে, {time}-এ।';
$ec_lang['lpn_dur_lowest']='যেকোনো জায়গায় সর্বনিম্ন চাপ {pressure}, সংযোগস্থল {id}-এ, {time}-এ।';
$ec_lang['lpn_dur_no_empty']='✓ কোনো ট্যাংক খালি হয় না।';
$ec_lang['lpn_dur_empties']='⚠ ট্যাংক {id} {time}-এ খালি হয়। সেই ধাপ থেকে চাপ পড়া হয় না।';
$ec_lang['lpn_dur_recovers']='✓ অগ্নিকাণ্ডের পরে সিস্টেম স্বাভাবিক হয়: {time}-এ, সর্বশেষ প্রতিবেদন ধাপে, কোনো সংযোগস্থল অগ্নিকাণ্ডহীন রান থেকে {pressure}-এর বেশি এবং কোনো ট্যাংক {level}-এর বেশি আলাদা নয়।';
$ec_lang['lpn_dur_not_back_tank']='⚠ {time}-এ, সর্বশেষ প্রতিবেদন ধাপে, ট্যাংক {id} অগ্নিকাণ্ড ছাড়া তার স্তরে ফেরেনি। পার্থক্য {level}, সহনসীমা {tolerance}।';
$ec_lang['lpn_dur_not_back_junction']='⚠ {time}-এ, সর্বশেষ প্রতিবেদন ধাপে, সংযোগস্থল {id} অগ্নিকাণ্ড ছাড়া তার চাপে ফেরেনি। পার্থক্য {pressure}, সহনসীমা {tolerance}।';
$ec_lang['lpn_dur_recovery_to_end']='অগ্নিকাণ্ড রানের শেষ পর্যন্ত চলে, তাই এর পরে স্বাভাবিক হওয়া মূল্যায়ন করা হয় না।';
$ec_lang['lpn_dur_recovery_cut']='রান শেষ হওয়ার আগেই থেমে গেছে, তাই অগ্নিকাণ্ডের পরে স্বাভাবিক হওয়া মূল্যায়ন করা হয় না।';
$ec_lang['lpn_dur_col_pressure']='অগ্নিকাণ্ডের সংযোগস্থলে চাপ';
$ec_lang['lpn_dur_col_nofire']='অগ্নিকাণ্ড ছাড়া চাপ';
$ec_lang['lpn_dur_col_low']='সর্বনিম্ন পৌঁছানো স্তর';
$ec_lang['lpn_col_level']='স্তর';
$ec_lang['lpn_dur_col_margin']='সর্বনিম্ন পানির গভীরতার ওপরে';
$ec_lang['lpn_dur_col_drop']='শুরু থেকে পতন';
$ec_lang['lpn_dur_col_end']='শেষে স্তর';
$ec_lang['lpn_dur_col_end_nofire']='অগ্নিকাণ্ড ছাড়া শেষে স্তর';
$ec_lang['lpn_crit_col_hours']='সর্বনিম্নের নিচে ঘণ্টা';
$ec_lang['lpn_crit_col_stopped']='রান থামে';
$ec_lang['lpn_crit_col_empty']='ট্যাংক খালি হয়';
$ec_lang['lpn_ds_run_note']='পুরো রান জুড়ে, প্রতিটি প্রতিবেদন ধাপে বিচার করা।';
$ec_lang['lpn_ds_limit_at']='সীমাবদ্ধকারী প্রতিবেদন ধাপ: {time}।';
$ec_lang['lpn_ds_empties_at']='⚠ {m} চাহিদা স্কেলে একটি ট্যাংক {time}-এ খালি হয়।';
$ec_lang['lpn_ds_lowest_at_time']='{m} চাহিদা স্কেলে সর্বনিম্ন চাপ {pressure}, সংযোগস্থল {id}-এ, {time}-এ।';
$ec_lang['lpn_crit_run_note']='প্রতিটি বিচ্ছিন্নতা পুরো সিমুলেশন জুড়ে চালানো হয়েছে ({n}টি প্রতিবেদন ধাপ)।';
$ec_lang['lpn_ff_working_steps']='কাজ চলছে: {steps}টির মধ্যে প্রতিবেদন ধাপ {step}, {total}টির মধ্যে সংযোগস্থল {done}।';
$ec_lang['lpn_ff_col_hour']='সর্বনিম্ন প্রবাহের ধাপ';
$ec_lang['lpn_ds_col_hour']='সর্বনিম্ন চাপের ধাপ';
$ec_lang['lpn_ff_no_steps']='প্রথম প্রতিবেদন ধাপ পরীক্ষা করার আগেই {time}-এ একটি ট্যাংক খালি হয়, তাই কোনো ধাপ পরীক্ষা করা হয়নি।';
$ec_lang['lpn_ff_tank_empties']='{time}-এ একটি ট্যাংক খালি হয়; তারপর থেকে ধাপগুলো পরীক্ষা করা হয়নি।';
$ec_lang['lpn_crit_col_lowest_tip']='শুধু ট্যাংক খালি হওয়ার আগে পড়া হয়। সেই ধাপের পরে, উৎসহীন হয়ে যাওয়া সংযোগস্থলগুলো অর্থহীন চাপ প্রতিবেদন করে; ট্যাংক খালি হয় কলাম ধাপটি দেয়।';
$ec_lang['lpn_crit_empty_note']='সর্বনিম্ন চাপ ট্যাংক খালি হওয়ার আগে পড়া হয়। সর্বনিম্নের নিচে সংযোগস্থল-এ সেই ধাপ থেকে উৎসহীন হয়ে যাওয়া সংযোগস্থলগুলোও ধরা হয়।';
$ec_lang['lpn_ff_at_step']='প্রতিবেদন ধাপ {time}-এ পরীক্ষা করা হয়েছে।';
$ec_lang['lpn_ff_at_minp']='{time}-এ পরীক্ষা করা হয়েছে, পরীক্ষিত সংযোগস্থলগুলোর মধ্যে সর্বনিম্ন চাপের প্রতিবেদন ধাপ।';
$ec_lang['lpn_ff_at_all']='{n}টি প্রতিবেদন ধাপের মধ্যে সবচেয়ে খারাপ। প্রতিটি সারি সেই সংযোগস্থলের সর্বনিম্ন প্রাপ্য প্রবাহের ধাপ দেখায়।';
$ec_lang['lpn_ff_col_more']='আরও কতগুলি';
$ec_lang['lpn_crit_col_unserved_peak']='সবচেয়ে বড় অসরবরাহকৃত চাহিদা';
$ec_lang['lpn_file_import_dxfnet']='DXF ফাইল…';
$ec_lang['lpn_file_import_dxfnet_tip']='এই পৃষ্ঠা যে DXF ফাইল রপ্তানি করেছে তা থেকে একটি নতুন প্রকল্প তৈরি করুন। C-WATR-MODL- দিয়ে শুরু হওয়া স্তরের ব্লক ও পলিলাইন তাদের অ্যাট্রিবিউটসহ পড়া হয়। অঙ্কনের অন্য সবকিছু তালিকাভুক্ত করা হয় এবং পড়া হয় না।';
$ec_lang['lpn_dxfnet_note_layer_foreign']='এই স্তরগুলো {prefix} দিয়ে শুরু হয় না, তাই সেগুলোর কিছুই পড়া হয়নি।';
$ec_lang['lpn_dxfnet_note_layer_unknown']='এই স্তরগুলোর নাম {prefix} দিয়ে শুরু হয় কিন্তু তার পরে এই পৃষ্ঠার লেখা কোনো উপাদান কোড (NODE, LINK, RESV, TANK, PUMP, VALV বা CUST) ও তারপর একটি বিকল্প নেই, তাই সেগুলোর কিছুই পড়া হয়নি।';
$ec_lang['lpn_dxfnet_note_alternative']='এই স্তরগুলো {alt}-এর বাইরের একটি বিকল্পের, যেটি পড়া হয়েছে, তাই সেগুলোর কিছুই পড়া হয়নি।';
$ec_lang['lpn_dxfnet_note_alt_read']='অঙ্কনে কোনো BASE বিকল্প নেই। {alt} বিকল্প পড়া হয়েছে।';
$ec_lang['lpn_dxfnet_note_curve_differs']='এই পাম্পগুলো এমন একটি কার্ভ ID জানায় যা অন্য একটি পাম্প ভিন্ন বিন্দুসহ ব্যবহার করে। প্রথম কার্ভটি রাখা হয়েছে।';
$ec_lang['lpn_dxfnet_note_shapes']='এই স্তরগুলোতে আকৃতি আছে, যা এই আমদানি পড়ে না। সেগুলোর জন্য আমদানি, আকৃতি, DXF ফাইল ব্যবহার করুন।';
$ec_lang['lpn_dxfnet_note_entity_unread']='এই এনটিটিগুলো এই আমদানি তাদের স্তরে পড়ে এমন ধরনের নয়, এবং আমদানি করা হয়নি।';
$ec_lang['lpn_dxfnet_note_paper_space']='পেপার স্পেসের এনটিটি পড়া হয়নি: {n}।';
$ec_lang['lpn_dxfnet_note_tag_unknown']='এই অ্যাট্রিবিউট ট্যাগগুলো এই পৃষ্ঠা তাদের ব্লকের জন্য লেখে না, এবং তাদের মান আমদানি করা হয়নি।';
$ec_lang['lpn_dxfnet_note_block_unknown']='এই ব্লকগুলো এই পৃষ্ঠা তাদের স্তরের জন্য যে ব্লক লেখে সেটি নয়, এবং আমদানি করা হয়নি।';
$ec_lang['lpn_dxfnet_note_bad_id']='এই উপাদানগুলোর ID ফাঁকা, 31 অক্ষরের বেশি লম্বা, অথবা তাতে স্পেস, সেমিকোলন বা উদ্ধৃতি চিহ্ন আছে, এবং আমদানি করা হয়নি।';
$ec_lang['lpn_dxfnet_note_dup_id']='এই ID গুলো একই ধরনের একাধিক উপাদান জানায়। শুধু প্রথমটি আমদানি করা হয়েছে।';
$ec_lang['lpn_dxfnet_note_no_position']='এই ব্লকগুলোর ব্যবহারযোগ্য অবস্থান নেই এবং আমদানি করা হয়নি।';
$ec_lang['lpn_dxfnet_note_link_no_block']='এই পলিলাইনগুলোর মাঝখানে লিংকের ID ও বৈশিষ্ট্য জানানোর কোনো ব্লক নেই, এবং আমদানি করা হয়নি।';
$ec_lang['lpn_dxfnet_note_block_no_line']='এই লিংক ব্লকগুলোর মাঝখান দিয়ে কোনো পলিলাইন যায়নি, এবং আমদানি করা হয়নি।';
$ec_lang['lpn_dxfnet_note_line_no_block']='এই সার্ভিস লাইনগুলো যেখানে শেষ হয়েছে সেখানে কোনো গ্রাহক ব্লক নেই, এবং আমদানি করা হয়নি।';
$ec_lang['lpn_dxfnet_note_end_ambiguous']='এই লিংকগুলোর একটি প্রান্তে একই বিন্দুতে দুটি নোড আছে, তাই লিংকটি কোন নোডে শেষ হয়েছে তা নির্ণয় করা যায় না, এবং আমদানি করা হয়নি।';
$ec_lang['lpn_dxfnet_note_end_no_node']='এই লিংকগুলোর একটি প্রান্তে কোনো নোড নেই, এবং আমদানি করা হয়নি।';
$ec_lang['lpn_dxfnet_note_end_loop']='এই লিংকগুলো একই নোডে শুরু ও শেষ হয়, এবং আমদানি করা হয়নি।';
$ec_lang['lpn_dxfnet_note_pump_no_curve']='এই পাম্পগুলো কোনো হেড কার্ভ জানায় না, তাই প্রতিটিকে একটি কার্ভ না দেওয়া পর্যন্ত গণনা করুন মূল ফলাফল দেবে না।';
$ec_lang['lpn_dxfnet_note_crs_unknown']='রিড-মি এমন একটি স্থানাঙ্ক ব্যবস্থা জানায় যা এই পৃষ্ঠা চেনে না, তাই অঙ্কনটি মানচিত্রে কোনো স্থান ছাড়া একটি গ্রিড হিসেবে খোলা হয়েছে।';
$ec_lang['lpn_dxfnet_note_method']='ফাইলে হেড ক্ষতির সূত্র নেই, তাই হ্যাজেন-উইলিয়ামস ধরা হয়েছে। রাফনেস মান হ্যাজেন-উইলিয়ামস C হিসেবে পড়া হয়েছে।';
$ec_lang['lpn_dxfnet_note_geo_export']='এই অঙ্কনটি একটি অক্ষাংশ ও দ্রাঘিমাংশের প্রকল্প থেকে রপ্তানি করা হয়েছিল। এটি মানচিত্রে একই স্থানে, মিটারে, {crs}-এ খোলে।';
$ec_lang['lpn_dxfnet_note_sections_read']='অঙ্কনে এমবেড করা EPANET বিভাগ পড়া হয়েছে: {sections}।';
$ec_lang['lpn_dxfnet_note_sections_unread']='অঙ্কনে এমবেড করা EPANET বিভাগ একটি EPANET ফাইল হিসেবে পড়া যায়নি, তাই কিছুই আমদানি করা হয়নি।';
$ec_lang['lpn_dxfnet_count_nodes']='{n}টি সংযোগস্থল, জলাধার ও ট্যাংক।';
$ec_lang['lpn_dxfnet_count_links']='{n}টি পাইপ, পাম্প ও ভালভ।';
$ec_lang['lpn_dxfnet_count_customers']='{n} জন গ্রাহক।';
$ec_lang['lpn_dxfnet_held_custom']='কাস্টম বৈশিষ্ট্য';
$ec_lang['lpn_dxfnet_held_text']='মানচিত্রের টেক্সট এবং হাতে বসানো লেবেলের অবস্থান';
$ec_lang['lpn_dxfnet_note_unit_unknown']='অঙ্কন এমন একক জানায় যা এই পৃষ্ঠা চেনে না। সেগুলোর জন্য ব্যবহৃত একক রাখা হয়েছে।';
$ec_lang['lpn_dxfnet_note_coord_unit']='অঙ্কন তার স্থানাঙ্ক {coord}-এ এবং তার দৈর্ঘ্য {length}-এ জানায়। স্থানাঙ্ক {length} হিসেবে পড়া হয়েছে।';
$ec_lang['lpn_dxfnet_note_customer_loose']='এই গ্রাহকদের সার্ভিস লাইন কোনো পাইপে বা নোডে শুরু হয় না। গ্রাহকদের কোনো সংযোগ ছাড়াই বসানো হয়েছে।';
$ec_lang['lpn_dxfnet_note_not_held']='একটি DXF ফাইল এগুলো ধারণ করে না, তাই কিছুই আমদানি করা হয়নি:';
$ec_lang['lpn_dxfnet_none']='{file} থেকে কিছুই আমদানি করা হয়নি। এতে {prefix} দিয়ে শুরু হওয়া স্তরে এই পৃষ্ঠা পড়তে পারে এমন কোনো ব্লক নেই।';
$ec_lang['lpn_dxfnet_report_lead']='যা পড়া হয়নি, এবং আমদানির সময় করা প্রতিটি পরিবর্তন, সংশ্লিষ্ট স্তর, ব্লক বা ID সহ নিচে তালিকাভুক্ত:';
$ec_lang['lpn_shapes_every_scenario']='আকৃতি প্রতিটি দৃশ্যকল্পে দেখা যায়।';
$ec_lang['lpn_shapes_this_scenario']='আকৃতি শুধু {scenario}-এ দেখা যায়।';
$ec_lang['lpn_library_import_every_scenario']='প্রতিটি দৃশ্যকল্প এগুলো ব্যবহার করতে পারে।';
$ec_lang['lpn_menu_back']='পেছনে';
$ec_lang['lpn_diag_valve_conflict']='এই নিয়ন্ত্রণ ভালভগুলো এমনভাবে পরস্পরের সাথে যুক্ত যা EPANET অনুমতি দেয় না, যেমন সিরিজে দুটি চাপ হ্রাস ভালভ। তাদের মাঝে একটি ছোট পাইপ বসান:';
$ec_lang['lpn_diag_gpv_curve_order']='এই সাধারণ-উদ্দেশ্য ভালভগুলোর হেড ক্ষতি কার্ভ পড়া যায় না: প্রতিটি প্রবাহ আগেরটির চেয়ে বড় হতে হবে, এবং একটি বিন্দুর কার্ভে প্রবাহ শূন্যের ওপরে হতে হবে:';
$ec_lang['lpn_gpv_one_point_note']='⚠ এই সাধারণ-উদ্দেশ্য ভালভগুলোর হেড ক্ষতি কার্ভে মাত্র একটি বিন্দু আছে, তাই তাদের হেড ক্ষতি সেই বিন্দুর মধ্য দিয়ে প্রবাহের সমানুপাতিক ধরা হয়েছে: {ids}';
$ec_lang['lpn_gis_title']='GIS সার্ভার থেকে পটভূমি স্তর';
$ec_lang['lpn_gis_unlocatable']='পটভূমি স্তরের জন্য পৃথিবীতে স্থাপিত একটি প্রকল্প লাগে।';
$ec_lang['lpn_gis_kind']='সার্ভারের ধরন';
$ec_lang['lpn_gis_kind_xyz']='টাইল URL';
$ec_lang['lpn_gis_kind_wms']='WMS';
$ec_lang['lpn_gis_kind_arcgis']='ArcGIS REST (MapServer)';
$ec_lang['lpn_gis_url']='সার্ভারের ঠিকানা';
$ec_lang['lpn_gis_wms_layers']='WMS স্তরের নাম (কমা দিয়ে আলাদা)';
$ec_lang['lpn_gis_add']='স্তর যোগ করুন';
$ec_lang['lpn_gis_menu']='স্তর যোগ করুন…';
$ec_lang['lpn_gis_draw']='দেখান';
$ec_lang['lpn_gis_opacity']='অস্বচ্ছতা';
$ec_lang['lpn_gis_note']='একটি স্তর যোগ করলে পর্দায় থাকা এলাকা এবং আপনার IP ঠিকানা আপনার দেওয়া সার্ভারে পাঠানো হয়। একটি স্তর ধারণকারী প্রকল্প খুললে সেগুলো আবার পাঠানো হয়।';
$ec_lang['lpn_gis_err_address']='সার্ভারের ঠিকানা https:// দিয়ে শুরু হতে হবে।';
$ec_lang['lpn_gis_err_template']='একটি টাইল URL-এ {z}, {x} এবং {y} থাকতে হবে।';
$ec_lang['lpn_gis_err_layers']='অন্তত একটি WMS স্তরের নাম লিখুন।';
$ec_lang['lpn_gis_err_mapserver']='একটি ArcGIS ঠিকানা /MapServer দিয়ে শেষ হতে হবে।';
$ec_lang['lpn_gis_unreachable']='পৌঁছানো যায়নি';
$ec_lang['lpn_gis_failed']='{host} কোনো মানচিত্র ছবি ফেরত দেয়নি। এর স্তর আঁকা হয়নি।';
$ec_lang['lpn_screenshot_no_gis']='একটি GIS সার্ভার থেকে পটভূমি স্তর অন্তর্ভুক্ত করা যায়নি।';
$ec_lang['lpn_export_holds_scenario']='এতে শুধু {scenario} দৃশ্যকল্প আছে।';
$ec_lang['lpn_export_holds_base']='এতে শুধু ভিত্তি দৃশ্যকল্প আছে।';
$ec_lang['lpn_geojson_results_other']='কোনো ফলাফল অন্তর্ভুক্ত করা হয়নি, কারণ পর্দার ফলাফল {scenario} দৃশ্যকল্পের।';
$ec_lang['lpn_survey_added_scenario']='নোডগুলো {scenario}-এ যোগ করা হয়েছে। ভিত্তিতে সেগুলো নিষ্ক্রিয়।';
$ec_lang['lpn_pane_pasted_scenario']='এই মানগুলো {scenario} দৃশ্যকল্পে নিজস্ব মান।';
$ec_lang['lpn_pane_pasted_overrides']='নতুন নিজস্ব মান ({n})।';
$ec_lang['lpn_run_of_scenario']='{scenario} দৃশ্যকল্পের ফলাফল।';
$ec_lang['lpn_calib_scenario']='{scenario} দৃশ্যকল্পের ফলাফলের সাথে তুলনা করা হয়েছে।';
$ec_lang['lpn_export_leaves_alternatives']='এই প্রকল্পে সংরক্ষিত বিকল্পগুলো ফাইলে নেই।';
$ec_lang['lpn_export_confirm_title']='{format} রপ্তানি করুন';
$ec_lang['lpn_noscn_lead']='এই প্রকল্পে {n}টি দৃশ্যকল্প আছে, কিন্তু {format}-এ কোনো দৃশ্যকল্প বা বিকল্প নেই।';
$ec_lang['lpn_noscn_fmt_inp']='একটি EPANET ফাইল';
$ec_lang['lpn_noscn_fmt_geojson']='একটি GeoJSON ফাইল';
$ec_lang['lpn_noscn_fmt_dxf']='একটি DXF ফাইল';
$ec_lang['lpn_export_goes_scenario']='"{scenario}" দৃশ্যকল্প একটি অনন্য ফাইলের নামে রপ্তানি করা হচ্ছে।';
$ec_lang['lpn_export_goes_base']='ভিত্তি দৃশ্যকল্প রপ্তানি করা হচ্ছে।';
$ec_lang['lpn_export_receipt_heading']='{project}-এর {scenario} থেকে {file} রপ্তানি করা হয়েছে।';
$ec_lang['lpn_export_receipt_note']='এটি একটি রপ্তানি, সংরক্ষণ নয়: এই প্রকল্প ফাইলের সাথে যুক্ত নয়।';
$ec_lang['lpn_dxf_exported_geo_tail']='এর স্থানাঙ্ক {crs}, মিটারে, অক্ষাংশ ও দ্রাঘিমাংশে নয়।';
$ec_lang['lpn_field_auto_length']='স্বয়ংক্রিয় দৈর্ঘ্য';
$ec_lang['lpn_edit_pipetypes']='ধরন সম্পাদনা…';
$ec_lang['lpn_edit_fittings']='ফিটিংস সম্পাদনা…';
$ec_lang['lpn_edit_curves']='কার্ভ সম্পাদনা…';
$ec_lang['lpn_field_tank_level_short']='প্রাথমিক গভীরতা';
$ec_lang['lpn_field_tank_minlevel_short']='সর্বনিম্ন গভীরতা';
$ec_lang['lpn_field_tank_maxlevel_short']='সর্বোচ্চ গভীরতা';
$ec_lang['lpn_field_active_short']='সক্রিয়';
$ec_lang['lpn_field_cv_short']='চেক ভালভ';
$ec_lang['lpn_field_km_short_tip']='স্থানীয় ক্ষতি সহগ, k: পাইপ বরাবর ফিটিংস ও বাঁকে হারানো হেড, বেগ হেডের গুণিতক হিসেবে।';
$ec_lang['lpn_field_km_fittings_tip']='স্থানীয় ক্ষতি সহগ, k: ওপরে বেছে নেওয়া ফিটিংস তালিকার সহগগুলোর যোগফল। একটি মান লিখতে "কোনো ফিটিংস তালিকা বেছে নেওয়া হয়নি" বেছে নিন।';
$ec_lang['lpn_field_valve_km_short_tip']='স্থানীয় ক্ষতি সহগ, k: ভালভ পুরোপুরি খোলা থাকলে ভালভের দেহের ক্ষতি, বেগ হেডের গুণিতক হিসেবে, ভালভ সেটিং থেকে আসা যেকোনো ক্ষতির অতিরিক্ত। এটি উপেক্ষা করতে 0 ব্যবহার করুন।';
$ec_lang['lpn_reaction_bulk_pipe_tip']='বাল্ক বিক্রিয়া সহগ: এই পাইপের পানির অভ্যন্তরে বিক্রিয়ার হার (EPANET সহায়তা দেখুন)। ঋণাত্মক সংখ্যা রাসায়নিককে ক্ষয় করে এবং ধনাত্মক সংখ্যা তা বাড়ায়। ফাঁকা মানে সেটিংস, হিসাব, গুণমান-এর অধীনে সমগ্র নেটওয়ার্কের জন্য নির্ধারিত সহগ ব্যবহার করা।';
$ec_lang['lpn_reaction_wall_pipe_tip']='প্রাচীর বিক্রিয়া সহগ: এই পাইপের প্রাচীরে বিক্রিয়ার হার (EPANET সহায়তা দেখুন)। ঋণাত্মক সংখ্যা রাসায়নিককে ক্ষয় করে। ফাঁকা মানে সেটিংস, হিসাব, গুণমান-এর অধীনে সমগ্র নেটওয়ার্কের জন্য নির্ধারিত সহগ ব্যবহার করা।';
$ec_lang['lpn_reaction_tank_short_tip']='বিক্রিয়া সহগ: এই ট্যাংকে রাখা পানিতে বিক্রিয়ার হার, 1/দিন এককে। ঋণাত্মক সংখ্যা রাসায়নিককে ক্ষয় করে এবং ধনাত্মক সংখ্যা তা বাড়ায়। ফাঁকা মানে সেটিংস, হিসাব, গুণমান-এর অধীনে সমগ্র নেটওয়ার্কের জন্য নির্ধারিত বাল্ক বিক্রিয়া সহগ ব্যবহার করা।';
$ec_lang['lpn_field_tank_level_short_tip']='প্রাথমিক গভীরতা: রানের শুরুতে ট্যাংকে পানির গভীরতা, ট্যাংকের তলা থেকে ওপরে মাপা।';
$ec_lang['lpn_field_tank_minlevel_short_tip']='সর্বনিম্ন গভীরতা: ট্যাংকে পানির সর্বনিম্ন অনুমোদিত গভীরতা, ট্যাংকের তলা থেকে ওপরে মাপা।';
$ec_lang['lpn_field_tank_maxlevel_short_tip']='সর্বোচ্চ গভীরতা: ট্যাংকে পানির সর্বোচ্চ অনুমোদিত গভীরতা, ট্যাংকের তলা থেকে ওপরে মাপা।';
$ec_lang['lpn_field_auto_length_tip']='স্বয়ংক্রিয় দৈর্ঘ্য: টিক দেওয়া থাকলে দৈর্ঘ্য ঢাল বরাবর মাপা হয়: আঁকা রেখা বরাবর, দুই প্রান্তের উচ্চতার মধ্যে ওঠা বা নামা সহ, এবং একটি নোড সরালে বা প্রান্তের উচ্চতা বদলালে অঙ্কনকে অনুসরণ করে। নিজের দৈর্ঘ্য লিখতে টিক সরান।';
$ec_lang['u_millifeet']='মিলিফুট';
$ec_lang['lpn_pane_paste_text_no_words']='সারি {row}: একটি নতুন টেক্সটের লেখা প্রয়োজন।';
$ec_lang['lpn_field_tank_minvol']='সর্বনিম্ন আয়তন';
$ec_lang['lpn_field_tank_minvol_tip']='ঢালু বা বাঁকা তলাযুক্ত ট্যাংকের জন্য, সর্বনিম্ন গভীরতায় ট্যাংকে থাকা পানির আয়তন, আয়তনের এককে; 0 দিলে ট্যাংকের ব্যাস ও সর্বনিম্ন গভীরতা ব্যবহৃত হয়, এবং একটি আয়তন কার্ভ থাকলে তা এটিকে বাতিল করে।';
$ec_lang['lpn_field_tank_overflow']='উপচে পড়তে পারে';
$ec_lang['lpn_field_tank_overflow_tip']='পূর্ণ ট্যাংক যা ধরতে পারে না তা উপচে পড়তে দিতে হ্যাঁ বেছে নিন, যাতে তাতে ঢোকা পাইপ খোলা থাকে। পূর্ণ ট্যাংকে ঢোকা পাইপ বন্ধ করতে না বেছে নিন। শুধু বর্ধিত সময়কাল সিমুলেশন এই সেটিং ব্যবহার করে।';
$ec_lang['lpn_popup_boxtitle_of']='বৈশিষ্ট্যসমূহ: {asset}';
$ec_lang['lpn_ovm_push_ask']='এই নিজস্ব মান {target}-এ উপরে সরাবেন?';
$ec_lang['lpn_ovm_push_others']='এটি উত্তরাধিকারসূত্রে পাওয়া {n}টি দৃশ্যকল্প বদলে যাবে।';
$ec_lang['lpn_ovm_push_ask_cur']='এই নিজস্ব মান উপরে সরাবেন? {target}-এ বর্তমান মান: {old}।';
$ec_lang['lpn_ovm_push_tip']='এই নিজস্ব মান উপরে সরান';
$ec_lang['lpn_export_table_scn_keeps']='সব বেছে নিলে ফাইলে প্রতিটি দৃশ্যকল্পের জন্য একটি করে শিট থাকে। মূল দৃশ্যকল্প, বিকল্প ও উত্তরাধিকার ফাইলে থাকে না।';
$ec_lang['lpn_contour_follows']='প্রকল্পের "{link}" সেটিংস ব্যবহার করে।';
$ec_lang['lpn_contour_none_note']='আঁকার মতো কিছু নেই: "নোড রঙের ভিত্তি" সেট করা আছে "কোনো রঙ নেই"-তে।';
$ec_lang['lpn_file_export_item_wtg']='.wtg ফাইল…';
$ec_lang['lpn_file_export_wtg_tip']='এই নেটওয়ার্কটি একটি .wtg প্রকল্প হিসেবে ডাউনলোড করুন: একটি .wtg ফাইল ও তার .wtg.sqlite ডেটাবেস, একসাথে একটি .zip ফাইলে।';
$ec_lang['lpn_wtg_export_lost_lead']='এই এক্সপোর্ট এখনও নিচের বিষয়গুলো লেখে না:';
$ec_lang['lpn_wtg_export_lost_quality']='পানির গুণমান: বিশ্লেষণ, বিক্রিয়া, উৎস ও ট্যাংকের মিশ্রণ।';
$ec_lang['lpn_wtg_export_lost_energy_price']='প্রকল্পে সংজ্ঞায়িত নয় এমন একটি শক্তি মূল্যের প্যাটার্ন।';
$ec_lang['lpn_wtg_export_lost_rules']='রুলভিত্তিক কন্ট্রোল যা লেখা হয়নি (রুল {ids})।';
$ec_lang['lpn_wtg_export_lost_controls_pressure']='নোডের চাপ বা অন্য কোনো অবস্থার ওপর নির্ভর করা কন্ট্রোল (লিংক {ids})। প্রতিটি লেখা হয় সেই নির্দিষ্ট ঘড়ির সময়গুলো হিসেবে, যে সময়গুলোতে EPANET রান লিংকটি খুলেছিল বা বন্ধ করেছিল।';
$ec_lang['lpn_wtg_export_lost_tank_mixing']='ট্যাংকের মিশ্রণ মডেল (ট্যাংক {ids})। ট্যাংকগুলো সম্পূর্ণ মিশ্রিত হিসেবে লেখা হয়।';
$ec_lang['lpn_wtg_export_lost_positions']='মানচিত্রে প্রকৃত অবস্থান। উপাদানগুলো একটি স্কেলে ফুটে বসানো হয়, তাই অঙ্কনের আকৃতি থাকে কিন্তু অবস্থান থাকে না।';
$ec_lang['lpn_wtg_export_lost_demand_multiplier']='চাহিদা গুণক {value}, একটি সেটিং হিসেবে। প্রতিটি চাহিদা তা দিয়ে আগেই গুণ করা অবস্থায় লেখা হয়।';
$ec_lang['lpn_wtg_export_lost_demand_model']='চাহিদা মডেল {value} (চাপনির্ভর বিশ্লেষণ)। এটি লেখা হয় না, তাই রান চাহিদাগুলো যেমন বলা আছে তেমন ব্যবহার করে।';
$ec_lang['lpn_wtg_export_lost_texts']='মানচিত্রের টেক্সট।';
$ec_lang['lpn_wtg_export_lost_backdrop']='পটভূমির ছবি।';
$ec_lang['lpn_wtg_export_t_layout']='এক্সপোর্ট টেমপ্লেট এই এক্সপোর্টের লেখা ফাইলগুলোর কাঠামোর সাথে মেলে না।';
$ec_lang['lpn_wtg_export_t_gpv_curve']='এই প্রকল্পে ভালভ {id}-এর কোনো হেড ক্ষতি কার্ভ নেই।';
$ec_lang['lpn_wtg_export_t_vol_range']='ট্যাংক {id}-এর আয়তন কার্ভ ট্যাংকের পানির গভীরতার পুরো পরিসর ঢাকে না।';
$ec_lang['lpn_wtg_export_t_head_pattern']='জলাধার {id} এমন একটি হেড প্যাটার্ন উল্লেখ করে যা এই প্রকল্পে সংজ্ঞায়িত নয়।';
$ec_lang['lpn_wtg_export_t_vol_missing']='ট্যাংক {id} এমন একটি আয়তন কার্ভ উল্লেখ করে যা এই প্রকল্পে সংজ্ঞায়িত নয়।';
$ec_lang['lpn_wtg_export_t_asset_kind']='উপাদান {id} এমন ধরনের যা এই রপ্তানি লেখে না।';
$ec_lang['lpn_wtg_export_t_offline']='প্রথমবার এক্সপোর্টের জন্য এই সাইটের সাথে সংযোগ দরকার, এর টেমপ্লেট, ডেটাবেস ইঞ্জিন ও EPANET ইঞ্জিন লোড করতে। সংযোগ পরীক্ষা করে আবার চেষ্টা করুন।';
$ec_lang['lpn_wtg_export_t_integrity']='ফাইলগুলো লেখার পর অখণ্ডতা পরীক্ষায় ব্যর্থ হয়েছে, তাই সেগুলো ডাউনলোডের জন্য দেওয়া হয়নি।';
$ec_lang['lpn_wtg_export_no_empty']='এই প্রকল্পে কোনো নোড নেই, তাই এক্সপোর্ট করার কিছু নেই।';
$ec_lang['lpn_wtg_export_no_units']='এই নেটওয়ার্ক লেখা যায় না: এর প্রবাহের একক {unit}, এবং শুধু gpm লেখা হয়।';
$ec_lang['lpn_wtg_export_no_headloss']='এই নেটওয়ার্ক লেখা যায় না: শুধু হেজেন-উইলিয়ামস হেড ক্ষতি সূত্র লেখা হয়, আর এই প্রকল্প {method} ব্যবহার করে।';
$ec_lang['lpn_wtg_export_no_pump_curve']='এই নেটওয়ার্ক লেখা যায় না: পাম্প {ids}-এর তিন-বিন্দু বা এক-বিন্দু হেড কার্ভ নেই। পাওয়ার পাম্প, অথবা অন্য সংখ্যক বিন্দুর হেড কার্ভ লেখা হয় না।';
$ec_lang['lpn_wtg_export_refused']='এই প্রকল্প .wtg প্রকল্প হিসেবে লেখা যায় না: {detail}';
$ec_lang['lpn_wtg_export_working']='.wtg প্রকল্প লেখা হচ্ছে…';
$ec_lang['lpn_wtg_export_failed']='.wtg প্রকল্প লেখা হয়নি: {detail}';
$ec_lang['lpn_wtg_export_exported']='{zip} এক্সপোর্ট করা হয়েছে, যাতে {wtg} ও {sqlite} আছে।';
$ec_lang['lpn_wtg_export_extract']='.zip ফাইলটি একটি ফোল্ডারে আনজিপ করুন, তারপর .wtg ফাইলটি খুলুন।';
$ec_lang['lpn_wtg_export_left_out']='লেখা হয়নি: {items}';
$ec_lang['lpn_inp_drop_dup_pattern']='এই প্যাটার্ন আইডিগুলো ফাইলে একাধিক জায়গায় সংজ্ঞায়িত। EPANET পরের গুণকগুলো প্রথমটির সাথে জুড়ে দেয়, তাই প্রতিটি একটি প্যাটার্ন, এবং এই পেজ এটিকে একইভাবে পড়ে। প্রতিটি এন্ট্রি সেই লাইনগুলো দেয় যেখানে তার গুণক শুরু হয়।';
$ec_lang['lpn_inp_drop_dup_curve']='এই কার্ভ আইডিগুলো ফাইলে একাধিক জায়গায় সংজ্ঞায়িত। EPANET পরের বিন্দুগুলো প্রথমটির সাথে জুড়ে দেয়, তাই প্রতিটি একটি কার্ভ, এবং এই পেজ এটিকে একইভাবে পড়ে। প্রতিটি এন্ট্রি সেই লাইনগুলো দেয় যেখানে তার বিন্দু শুরু হয়।';
$ec_lang['lpn_inp_dup_pattern_entry']='প্যাটার্ন {id} (লাইন {lines})';
$ec_lang['lpn_inp_dup_curve_entry']='কার্ভ {id} (লাইন {lines})';
$ec_lang['lpn_inp_dup_and']=' ও ';
$ec_lang['lpn_inp_dup_comma']=', ';
$ec_lang['lpn_inp_drop_control_comments']='কন্ট্রোল লাইনের শেষের এই মন্তব্যগুলো আমদানি করা হয়নি, কারণ সেই কন্ট্রোলগুলো আমদানি করা হয়নি। যে কন্ট্রোলগুলো আমদানি করা সম্ভব ছিল, প্রতিটিই করা হয়েছে।';
$ec_lang['lpn_inp_drop_quality_options']='এই ফাইল EPANET পানির গুণমানের বিকল্প বলে: পানির গুণমান বিশ্লেষণের ধরন বলা Quality বিকল্প, এবং রাসায়নিকের সাথে যাওয়া দুটি সেটিং, Diffusivity ও Quality tolerance। তিনটিই রাখা হয়েছে এবং ব্যবহৃত হয়। পানির বয়স, উৎস ট্রেস ও রাসায়নিক বিশ্লেষণ প্রতিটি এখানে হিসাব করা হয়, এবং রাসায়নিক বিশ্লেষণ হিসাব করার সময় দুটি রাসায়নিক সেটিং ব্যবহৃত হয়। আপনি একটি EPANET ফাইল সংরক্ষণ করলে সবগুলো আবার লেখা হয়।';
$ec_lang['lpn_inpalt_lead']='এই ফাইল নিচের বিভাগগুলোর মান বদলায়। প্রতিটি বিভাগের জন্য সেই বিকল্প বেছে নিন যা এর মানগুলো পাবে।';
$ec_lang['lpn_inpalt_base_note']='প্রতিটি দৃশ্যকল্প ভিত্তি বিকল্পটি উত্তরাধিকারসূত্রে পায়, তাই এটি বেছে নিলে প্রতিটি দৃশ্যকল্পের মান বদলে যায়।';
$ec_lang['lpn_inpalt_heading']='{category}-এর জন্য বিকল্প';
$ec_lang['lpn_inpalt_own']='{scenario}-এর নিজস্ব বিকল্প';
$ec_lang['lpn_inpalt_shared']='{alternative}, যা {scenarios}-ও ব্যবহার করে';
$ec_lang['lpn_inpalt_more']='এবং আরও ({n}টি)';
$ec_lang['lpn_inpalt_new']='একটি নতুন বিকল্প, {parent}-এর সন্তান';
$ec_lang['lpn_inpalt_name']='নতুন বিকল্পের নাম';
$ec_lang['lpn_inpalt_base']='ভিত্তি বিকল্প';
$ec_lang['lpn_inpalt_receipt']='যে বিকল্পগুলো মান পেয়েছে: {list}';
$ec_lang['lpn_inpalt_cancelled']='কিছুই বদলানো হয়নি।';
$ec_lang['lpn_settings_row_contour_show']='কনটুর প্লট দেখান';
$ec_lang['lpn_settings_viscosity']='সান্দ্রতা';
$ec_lang['lpn_settings_viscosity_tip']='EPANET 0.001-এর চেয়ে বড় মানকে 20 ডিগ্রি সেলসিয়াসে পানির সান্দ্রতার অনুপাত হিসেবে পড়ে, আর 0.001 বা তার কম মানকে সরাসরি গতিশীল সান্দ্রতা হিসেবে পড়ে, মার্কিন প্রবাহ এককে ft²/s এবং SI প্রবাহ এককে m²/s-এ। এটি শুধু ডার্সি-ওয়াইসবাখ পদ্ধতিতে উত্তর বদলায়।';
$ec_lang['lpn_settings_color_node_field_tip']='এই বৈশিষ্ট্য থেকে নোডের রঙ ঠিক করে। কনটুর প্লটও একই বৈশিষ্ট্য ব্যবহার করে।';
$ec_lang['lpn_settings_color_ramp_node_tip']='নোড, কনটুর প্লট ও তার ব্যাখ্যার রঙ ঠিক করে।';
$ec_lang['lpn_time_epanet_fallback']='EPANET সমাধানকারী লোড করা যায়নি, তাই বিল্ট-ইন সমাধানকারী এই নেটওয়ার্ক চালিয়েছে।';
$ec_lang['lpn_time_epanet_fallback_why']='EPANET সমাধানকারী ব্যবহার করা যায়নি, তাই বিল্ট-ইন সমাধানকারী এই নেটওয়ার্ক চালিয়েছে। {reason}';
$ec_lang['lpn_settings_solver']='সমাধানকারী';
$ec_lang['lpn_quality_diffusivity']='ব্যাপনশীলতা';
$ec_lang['lpn_quality_diffusivity_tip']='EPANET 0.0001-এর চেয়ে বড় মানকে পানিতে ক্লোরিনের ব্যাপনশীলতার অনুপাত হিসেবে পড়ে, আর 0.0001 বা তার কম মানকে সরাসরি ব্যাপনশীলতা হিসেবে পড়ে, মার্কিন প্রবাহ এককে ft²/s এবং SI প্রবাহ এককে m²/s-এ। ফাঁকা রাখলে EPANET-এর ডিফল্ট 1.0 ব্যবহৃত হয়।';
$ec_lang['lpn_library_import_comments']='আমদানি করা আইটেমের সাথে কপি হওয়া মন্তব্যের সারি: {n}';
$ec_lang['lpn_library_import_comments_left']='যে মন্তব্যের সারি বাদ পড়েছে, কারণ প্রতিটির নিচের আইটেম বাদ দেওয়া হয়েছে বা তার পরে কিছু নেই: {n}';
$ec_lang['lpn_inp_export_flat_label_semicolon']='এই প্রকল্পের টেক্সট ({n}টি) সেমিকোলন ধারণ করে, এবং EPANET একটি টেক্সটকে তার প্রথম সেমিকোলনে কেটে দেয়। প্রতিটি ফাইলে পুরোটা লেখা হয়, এবং EPANET শুধু সেমিকোলনের আগের অংশটুকু পড়বে।';
$ec_lang['lpn_library_comment_add']='একটি মন্তব্য যোগ করুন';
$ec_lang['lpn_library_comment']='মন্তব্য';
$ec_lang['lpn_library_move_top']='একদম উপরে সরান';
$ec_lang['lpn_library_move_bottom']='একদম নিচে সরান';
$ec_lang['lpn_library_move_group']='বাছাই করা আইটেম সরান';
$ec_lang['lpn_library_move_tip']='বাছাই করা আইটেম সরায়। একটি আইটেম বাছাই করতে তাতে ক্লিক করুন। ক্রম প্রকল্পের সাথে সংরক্ষিত হয়।';
$ec_lang['lpn_library_move_tip_controls']='দুটি নিয়ন্ত্রণ একই সময়ে একই লিংক বদলালে, তালিকার নিচের দিকের নিয়ন্ত্রণটি প্রয়োগ হয়।';
$ec_lang['lpn_library_move_tip_rules']='দুটি নিয়ম একই লিংকে পরস্পরবিরোধী কাজ চাইলে, বড় PRIORITY সংখ্যার নিয়মটি প্রয়োগ হয়, আর PRIORITY সমান হলে তালিকার উপরের দিকের নিয়মটি প্রয়োগ হয়।';
$ec_lang['lpn_library_move_tip_none']='ক্রম রানের ফলাফল বদলায় না।';
$ec_lang['lpn_guide_lib_order_none']='প্যাটার্ন, কার্ভ, পাইপের ধরন ও ফিটিংসের তালিকার ক্রম রানের ফলাফল কখনো বদলায় না।';
$ec_lang['lpn_engine_native_used']='বিল্ট-ইন সমাধানকারী দিয়ে সমাধান করা হয়েছে।';
$ec_lang['lpn_engine_epanet_used']='EPANET সমাধানকারী দিয়ে সমাধান করা হয়েছে।';
$ec_lang['lpn_diag_rules_refused']='EPANET এই রুলগুলো গ্রহণ করে না। প্রতিটিতে একটি ক্লজ তার উল্লেখ করা উপাদানের জন্য বৈধ নয়, অথবা এমন মান দেয় যা পড়া যায় না। সংশোধন করুন বা মুছুন:';
$ec_lang['lpn_diag_control_refused']='EPANET এই লিংকগুলোর কন্ট্রোল গ্রহণ করে না, কারণ একটি কন্ট্রোল চেক ভালভের ওপর কাজ করতে পারে না, একটি সংখ্যাসূচক সেটিং সাধারণ উদ্দেশ্যের ভালভ নিয়ন্ত্রণ করতে পারে না, এবং পাইপ বা পাম্পের সেটিং ঋণাত্মক হতে পারে না। এগুলোর কন্ট্রোল সংশোধন করুন বা মুছুন:';
$ec_lang['lpn_diag_rule_step_refused']='রুলের জন্য কমপক্ষে 10 সেকেন্ডের হাইড্রোলিক টাইম স্টেপ দরকার। EPANET রুল মূল্যায়ন করে হাইড্রোলিক টাইম স্টেপের এক-দশমাংশে, পূর্ণ সেকেন্ডে, এবং 0 ফল চালানো যায় না। হাইড্রোলিক টাইম স্টেপ বাড়ান বা রুলগুলো মুছুন।';
$ec_lang['lpn_diag_speed_pattern_refused']='এই পাম্পগুলো এমন গতির প্যাটার্ন ব্যবহার করে যা নেই, অথবা যাতে ঋণাত্মক মান আছে। গতির প্যাটার্ন থাকতে হবে এবং তাতে 0 বা তার বেশি মান থাকতে হবে:';
$ec_lang['lpn_diag_tank_curve_refused']='এই ট্যাংকগুলোর আয়তন কার্ভ ব্যবহার করা যায় না। একটি কার্ভে অন্তত দুটি বিন্দু লাগে, প্রতিটি স্তর আগেরটির চেয়ে বেশি হতে হয়, এবং পরিসর ট্যাংকের সর্বনিম্ন স্তর থেকে সর্বোচ্চ স্তর পর্যন্ত পৌঁছাতে হয়:';
$ec_lang['lpn_diag_tank_levels_refused']='এই ট্যাংকগুলোর প্রাথমিক স্তর সর্বনিম্ন স্তর ও সর্বোচ্চ স্তরের মধ্যে নয়:';
$ec_lang['lpn_diag_quality_refused']='EPANET পানির গুণমানের এই ইনপুট গ্রহণ করে না: এমন উৎসের ধরন, উৎসের প্যাটার্ন বা মিশ্রণ মডেল যা নেই, 0 সেকেন্ডের গুণমান টাইম স্টেপ (গুণমান টাইম স্টেপ ছাড়া 10 সেকেন্ডের কম হাইড্রোলিক টাইম স্টেপ), অথবা পড়া যায় না এমন EPANET-MSX ফাইল। এগুলো সংশোধন করুন:';
$ec_lang['lpn_diag_energy_refused']='EPANET শক্তির এই ইনপুট গ্রহণ করে না: ঋণাত্মক মূল্য বা চাহিদা চার্জ, 0 বা তার কম দক্ষতা, এমন একটি মূল্যের প্যাটার্ন যা নেই, অথবা এমন একটি দক্ষতা কার্ভ যার প্রবাহ বাড়ছে না। এগুলো সংশোধন করুন:';
$ec_lang['lpn_diag_builtin_stopped']='বিল্ট-ইন সমাধানকারী থেমে গেছে, তাই রানের কোনো ফলাফল নেই। এই নেটওয়ার্ক EPANET সমাধানকারী দিয়ে চালাতে সেটিংস, হিসাব, সমাধানকারী-এ সেটিংটি বদলান।';
$ec_lang['lpn_diag_builtin_stopped_at']='বিল্ট-ইন সমাধানকারী {time}-এ থেমে গেছে, তাই রানের কোনো ফলাফল নেই। এই নেটওয়ার্ক EPANET সমাধানকারী দিয়ে চালাতে সেটিংসে হিসাব, সমাধানকারী-এর অধীনে সেটিংটি বদলান।';
$ec_lang['lpn_diag_builtin_error']='বিল্ট-ইন সমাধানকারীতে একটি ত্রুটি ঘটেছে: {message}';
$ec_lang['lpn_velocity_warn']='⚠ পাইপ {id}-এর বেগ {time}-এ {velocity}, সীমার ওপরে।';
$ec_lang['lpn_velocity_warn_steady']='⚠ পাইপ {id}-এর বেগ {velocity}।';
$ec_lang['lpn_velocity_warn_more']='⚠ {limit}-এর ওপরে অন্য পাইপ: {n}টি।';
$ec_lang['lpn_settings_velocity_limit']='বেগ সতর্কতার সীমা';
$ec_lang['lpn_settings_velocity_limit_tip']='যে বেগের ওপরে রান সবচেয়ে বেশি বেগের পাইপটি এবং আরও কতগুলো পাইপ তা ছাড়িয়েছে জানায়। ফাঁকা রাখলে ডিফল্ট ব্যবহৃত হয়। শূন্য দিলে সতর্কতা বন্ধ হয়।';
$ec_lang['lpn_diag_pda_pressure_gap']='EPANET চাপনির্ভর চাহিদার এই সীমা গ্রহণ করে না: প্রয়োজনীয় চাপ সর্বনিম্ন চাপের চেয়ে কমপক্ষে {limit} বেশি হতে হবে।';
$ec_lang['u_gal']='gal';
$ec_lang['u_mgal']='MG';
$ec_lang['u_l']='L';
$ec_lang['u_megaliter']='ML';
$ec_lang['lpn_tool_add_virtual']='ভার্চুয়াল পাইপ';
$ec_lang['lpn_tool_add_pumpplus']='পাম্প+';
$ec_lang['lpn_tool_add_pumpplus_tip']='একটি বিন্দুতে একটি পাম্প এবং তার উজান নোড ও ভাটি নোড যোগ করুন। মানচিত্রে একটি বিন্দু নির্দিষ্ট করুন, অথবা একটি পাইপ নির্দিষ্ট করে সেটিকে ভেঙে ভাঙনের স্থানে পাম্প বসান।';
$ec_lang['lpn_mode_add_pumpplus']='মোড: পাম্প+ যোগ করুন। উজান ও ভাটি নোডসহ একটি পাম্প যোগ করতে মানচিত্রে একটি বিন্দু নির্দিষ্ট করুন, অথবা একটি পাইপ নির্দিষ্ট করে সেটিকে ভেঙে ভাঙনের স্থানে পাম্প বসান। থামাতে Escape চাপুন অথবা নির্বাচন মোডে যান।';
$ec_lang['lpn_tool_add_valveplus']='ভালভ+';
$ec_lang['lpn_tool_add_valveplus_tip']='একটি বিন্দুতে একটি ভালভ এবং তার উজান নোড ও ভাটি নোড যোগ করুন। মানচিত্রে একটি বিন্দু নির্দিষ্ট করুন, অথবা একটি পাইপ নির্দিষ্ট করে সেটিকে ভেঙে ভাঙনের স্থানে ভালভ বসান।';
$ec_lang['lpn_mode_add_valveplus']='মোড: ভালভ+ যোগ করুন। উজান ও ভাটি নোডসহ একটি ভালভ যোগ করতে মানচিত্রে একটি বিন্দু নির্দিষ্ট করুন, অথবা একটি পাইপ নির্দিষ্ট করে সেটিকে ভেঙে ভাঙনের স্থানে ভালভ বসান। থামাতে Escape চাপুন অথবা নির্বাচন মোডে যান।';
$ec_lang['lpn_tool_add_well']='কূপ';
$ec_lang['lpn_tool_add_well_tip']='একটি বিন্দুতে একটি কূপ যোগ করুন: তার ভূগর্ভস্থ জলাধার, ড্রডাউন ভালভ, পাম্প নোড, পাম্প ও নিঃসরণ নোডসহ। মানচিত্রে একটি বিন্দু নির্দিষ্ট করুন, অথবা একটি পাইপ নির্দিষ্ট করে সেটিকে ভেঙে ভাঙনের স্থানে কূপ বসান। কূপের বিবরণ ও ট্যাগ হলো তার নিঃসরণ নোডের, অর্থাৎ কূপের ID-র সমান ID-র সংযোগস্থলের।';
$ec_lang['lpn_mode_add_well']='মোড: কূপ যোগ করুন। ভূগর্ভস্থ জলাধার, ড্রডাউন ভালভ, পাম্প নোড, পাম্প ও নিঃসরণ নোডসহ একটি কূপ যোগ করতে মানচিত্রে একটি বিন্দু নির্দিষ্ট করুন, অথবা একটি পাইপ নির্দিষ্ট করে সেটিকে ভেঙে ভাঙনের স্থানে কূপ বসান। থামাতে Escape চাপুন অথবা নির্বাচন মোডে যান।';
$ec_lang['lpn_tool_add_welltank']='ট্যাংকসহ কূপ';
$ec_lang['lpn_tool_add_welltank_tip']='ট্যাংকসহ একটি কূপ যোগ করুন: একটি কূপ, একটি টি ও একটি ট্যাংক, প্রতিটি আপনার নির্দিষ্ট করা বিন্দুতে, পাইপ দিয়ে যুক্ত। কূপের পাম্প ট্যাংকের স্তর দিয়ে নিয়ন্ত্রণ করা যায়। প্রথমে মানচিত্রে অথবা ভাঙার জন্য একটি পাইপে কূপ নির্দিষ্ট করুন, তারপর টি, তারপর ট্যাংক। কূপের বিবরণ ও ট্যাগ হলো তার নিঃসরণ নোডের, অর্থাৎ কূপের ID-র সমান ID-র সংযোগস্থলের।';
$ec_lang['lpn_mode_add_welltank']='মোড: ট্যাংকসহ কূপ যোগ করুন। কূপের জন্য মানচিত্রে একটি বিন্দু নির্দিষ্ট করুন, অথবা একটি পাইপ নির্দিষ্ট করে সেটিকে ভেঙে ভাঙনের স্থানে কূপ বসান। তারপর টি ও ট্যাংক নির্দিষ্ট করুন। থামাতে Escape চাপুন অথবা নির্বাচন মোডে যান।';
$ec_lang['lpn_tool_add_welltankp']='চাপ ট্যাংকসহ কূপ';
$ec_lang['lpn_tool_add_welltankp_tip']='চাপ ট্যাংকসহ একটি কূপ যোগ করুন: একটি কূপ, একটি টি ও একটি ব্লাডার ট্যাংক, প্রতিটি আপনার নির্দিষ্ট করা বিন্দুতে, পাইপ দিয়ে যুক্ত। ট্যাংকটি কূপের উচ্চতায় মাটির ওপর দাঁড়িয়ে থাকে। পাম্প চালু ও পাম্প বন্ধের চাপ, খালি অবস্থার চাপ এবং ট্যাংকের আয়তন দিন। কূপ বয়েলের সূত্র থেকে ট্যাংকের আয়তন কার্ভ লেখে, এবং চাপ থেকে পাম্পের নিয়ন্ত্রণ লেখে।';
$ec_lang['lpn_mode_add_welltankp']='মোড: চাপ ট্যাংকসহ কূপ যোগ করুন। কূপের জন্য মানচিত্রে একটি বিন্দু নির্দিষ্ট করুন, অথবা একটি পাইপ নির্দিষ্ট করে সেটিকে ভেঙে ভাঙনের স্থানে কূপ বসান। তারপর টি ও ট্যাংক নির্দিষ্ট করুন। থামাতে Escape চাপুন অথবা নির্বাচন মোডে যান।';
$ec_lang['lpn_welltankp_tank_prompt']='এখন চাপ ট্যাংক নির্দিষ্ট করুন: মানচিত্রে একটি বিন্দু। কূপ ও তার টি নিয়ে থামতে Escape চাপুন।';
$ec_lang['lpn_welltankp_tank_refused']='চাপ ট্যাংক নতুন তৈরি হয়। মানচিত্রে একটি বিন্দু নির্দিষ্ট করুন, বিদ্যমান ট্যাংক নয়।';
$ec_lang['lpn_welltank_tee_prompt']='এখন টি নির্দিষ্ট করুন: একটি সংযোগস্থল, একটি পাইপের ওপর একটি বিন্দু, অথবা কূপের নিজের বিন্দু। শুধু কূপ নিয়ে থামতে Escape চাপুন।';
$ec_lang['lpn_welltank_tank_prompt']='এখন ট্যাংক নির্দিষ্ট করুন: একটি ট্যাংক অথবা মানচিত্রে একটি বিন্দু। কূপ ও তার টি নিয়ে থামতে Escape চাপুন।';
$ec_lang['lpn_welltank_tee_refused']='টি অবশ্যই এমন একটি সংযোগস্থল হতে হবে যা অন্য কোনো সংযোজনের অংশ নয়। টি আবার নির্দিষ্ট করুন।';
$ec_lang['lpn_welltank_tank_refused']='ট্যাংক অবশ্যই এমন একটি ট্যাংক হতে হবে যা অন্য কোনো সংযোজনের অংশ নয়। ট্যাংক আবার নির্দিষ্ট করুন।';
$ec_lang['lpn_field_well_static']='স্থির পানিস্তরের উচ্চতা';
$ec_lang['lpn_field_well_static_tip']='স্থির পানিস্তরের উচ্চতা, অর্থাৎ পাম্প বন্ধ থাকা অবস্থায় ভূগর্ভস্থ পানির তল। ভূগর্ভস্থ জলাধার ও পাম্প নোড এই উচ্চতায় অবস্থিত।';
$ec_lang['lpn_well_identity_tip']='কূপের বিবরণ ও ট্যাগ হলো তার নিঃসরণ নোডের, অর্থাৎ কূপের ID-র সমান ID-র সংযোগস্থলের।';
$ec_lang['lpn_well_drawdown_valve']='ড্রডাউন ভালভ';
$ec_lang['lpn_well_drawdown_curve']='ড্রডাউন কার্ভ';
$ec_lang['lpn_well_drawdown_curve_tip']='লাইব্রেরি বক্সের যে কার্ভ প্রতিটি পাম্পিং হারে স্থির পানিস্তরের উচ্চতার নিচে ড্রডাউন দেয়। এটি একটি হেড ক্ষতি কার্ভ এবং এতে 0, 0 বিন্দু অন্তর্ভুক্ত।';
$ec_lang['lpn_well_pump_curve_tip']='লাইব্রেরি বক্সের যে কার্ভ প্রতিটি প্রবাহে পাম্প কত হেড যোগ করে তা দেয়, পাম্পিং স্তর (স্থির পানিস্তরের উচ্চতা বিয়োগ ড্রডাউন) থেকে তোলা হিসেবে। একাধিক পাম্প একই কার্ভ ব্যবহার করতে পারে, এবং সেখানে সম্পাদনা করলে সবগুলো বদলে যায়।';
$ec_lang['lpn_assembly_explode_well_tip']='এটিকে তার জলাধার, ড্রডাউন ভালভ, ভালভ/পাম্প নোড, পাম্প ও নিঃসরণ নোডে আলাদা করুন, যা সাধারণ উপাদান হিসেবে নেটওয়ার্কে থেকে যায়।';
$ec_lang['lpn_assembly_explode_welltank_tip']='এটিকে তার জলাধার, ড্রডাউন ভালভ, ভালভ/পাম্প নোড, পাম্প, টি/সংযোগ নোড, ভার্চুয়াল পাইপ ও ট্যাংকে আলাদা করুন, যা সাধারণ উপাদান হিসেবে নেটওয়ার্কে থেকে যায়।';
$ec_lang['lpn_tool_cycle_to']='{forms}-এ যেতে আবার চাপুন।';
$ec_lang['lpn_assembly_up_head']='উজান হেড';
$ec_lang['lpn_assembly_down_head']='ভাটি হেড';
$ec_lang['lpn_assembly_explode']='আলাদা করুন';
$ec_lang['lpn_assembly_explode_tip']='এটিকে তার দুটি নোড ও পাম্পে আলাদা করুন, যা সাধারণ উপাদান হিসেবে নেটওয়ার্কে থেকে যায়।';
$ec_lang['lpn_assembly_explode_valve_tip']='এটিকে তার দুটি নোড ও ভালভে আলাদা করুন, যা সাধারণ উপাদান হিসেবে নেটওয়ার্কে থেকে যায়।';
$ec_lang['lpn_tool_add_virtual_tip']='দুটি নোডকে একটি ভার্চুয়াল পাইপ দিয়ে যুক্ত করুন, যার দৈর্ঘ্য, আয়তন, বেগ বা হেড ক্ষতি নেই। একটি শুরুর নোড, তারপর একটি শেষ নোড নির্বাচন করুন।';
$ec_lang['lpn_mode_add_virtual']='মোড: ভার্চুয়াল পাইপ যোগ করুন। দৈর্ঘ্য, আয়তন, বেগ বা হেড ক্ষতি নেই এমন একটি পাইপ দিয়ে যুক্ত করতে একটি শুরুর নোড, তারপর একটি শেষ নোড নির্বাচন করুন। রেখা বাঁকাতে মাঝখানে খোলা জায়গায় বিন্দু নির্দিষ্ট করুন, অথবা নতুন করে শুরু করতে Escape চাপুন। উপাদান, লেবেল ও টেক্সট পরিবর্তন বা সরাতে নির্বাচন মোডে যান।';
$ec_lang['lpn_field_virtual_tip']='একটি ভার্চুয়াল পাইপের দৈর্ঘ্য, আয়তন, প্রবাহ-সময়, বেগ ও হেড ক্ষতি শূন্য। নিচের ব্যাস, রুক্ষতা, স্থানীয় ক্ষতি ও দৈর্ঘ্য ব্যবহৃত হয় না। টিক তুলে নিলে এটি আবার সাধারণ পাইপ হয়ে যায়।';
$ec_lang['lpn_field_virtual_length0']='ভার্চুয়াল পাইপ (দৈর্ঘ্য = 0)';
$ec_lang['lpn_pane_pasted_by_id']='হালনাগাদ করা সারি ({updated})। নেটওয়ার্কে যোগ করা সারি ({created})।';
$ec_lang['lpn_pane_pasted_by_id_skipped']='হালনাগাদ করা সারি ({updated})। নেটওয়ার্কে যোগ করা সারি ({created})। যে ঘর বদলানো হয়নি ({skipped})।';
$ec_lang['lpn_pane_paste_mix']='এই পেস্টের সারি ({n})। যে সারির ID টেবিলে আগে থেকেই আছে ({old}): পেস্ট সেই সারিগুলোর মান বদলে দেবে। যে সারির ID নতুন ({new}): পেস্ট সেগুলো টেবিলের নিচে যোগ করবে। দুটোই করতে পেস্ট-এ ক্লিক করুন। কিছু না বদলাতে বাতিল-এ ক্লিক করুন।';
$ec_lang['lpn_pane_paste_cols_past']='টেবিলের শেষের পরের কলাম ({n}) পেস্ট করা হয়নি।';
$ec_lang['lpn_pane_paste_rows_past']='টেবিলের শেষের পরের সারি ({n}) পেস্ট করা হয়নি।';
$ec_lang['lpn_field_dem_follow']='DEM অনুসরণ করুন';
$ec_lang['lpn_field_dem_follow_tip']='টিক দেওয়া থাকলে নোড বসানো বা সরানোর সময় এবং প্রকল্প খোলার প্রতিবার মাটির উচ্চতা Mapbox DEM থেকে হালনাগাদ হয়। উচ্চতা টাইপ করলে DEM অনুসরণ করুন-এর টিক উঠে যায়।';
$ec_lang['lpn_field_tank_initvol']='প্রাথমিক আয়তন';
$ec_lang['lpn_popup_pressure_tank']='চাপ ট্যাংক {id}';
$ec_lang['lpn_guide_lib_cset_term']='নিয়ন্ত্রণ সেট';
$ec_lang['lpn_guide_lib_cset_def']='<p>একটি প্রকল্পের নিয়ন্ত্রণ ও নিয়ম নিয়ন্ত্রণ সেটে রাখা হয়। প্রতিটি প্রকল্প একটি সেট নিয়ে শুরু হয়, যা প্রথম সেট। <strong>নিয়ন্ত্রণ</strong> ও <strong>নিয়ম</strong>-এর ওপরে <strong>নিয়ন্ত্রণ সেট</strong> সারি বেছে নেয় কোন সেট দেখানো ও সম্পাদনা করা হবে। একটি খালি সেটের জন্য <strong>নতুন সেট</strong>, অথবা দেখানো সেটের একটি কপির জন্য <strong>সেট অনুলিপি</strong>-এ ক্লিক করুন; এভাবেই একটি ভিন্ন পরিচালন ব্যবস্থা তৈরি হয়। <strong>সেটের নাম বদলান</strong> ও <strong>সেট মুছুন</strong> দেখানো সেটের ওপর কাজ করে। প্রথম সেটের নাম বদলানো যায়, কিন্তু মোছা যায় না।</p><p>একটি <strong>কূপ</strong> যে পাম্প চালু ও বন্ধ নিয়ন্ত্রণ লেখে তা নেটওয়ার্কের অংশ, তাই তা প্রতিটি সেটে প্রযোজ্য এবং প্রতিটিতে শুধু পড়ার জন্য তালিকাভুক্ত। একটি রান কোন সেট ব্যবহার করে তা <strong>সেটিংস</strong>, <strong>হাইড্রোলিক্স</strong>-এর <strong>নিয়ন্ত্রণ সেট</strong> সেটিং। যেকোনো সেটিংয়ের মতো একটি দৃশ্যকল্প নিজের সেট উল্লেখ করতে পারে, এবং <strong>নিজস্ব মান ব্যবস্থাপক</strong> তা তালিকাভুক্ত করে। যে দৃশ্যকল্প কোনোটি উল্লেখ করে না সে যে দৃশ্যকল্প থেকে উত্তরাধিকার পায় তার সেট ব্যবহার করে, এবং ভিত্তি অন্য কোনোটি উল্লেখ না করলে প্রথম সেট ব্যবহার করে। একটি সেট মুছলে যে প্রতিটি দৃশ্যকল্প সেটি উল্লেখ করেছিল সেখান থেকে তা মুছে যায়। একটি .inp ফাইলে এক সেট নিয়ন্ত্রণ থাকে, তাই রপ্তানিতে খোলা দৃশ্যকল্প যে সেট ব্যবহার করে সেটি লেখা হয়, এবং একটি .inp ফাইল আমদানিতে তার নিয়ন্ত্রণ প্রথম সেটে বসে।</p>';
$ec_lang['lpn_guide_prop_virtual_term']='ভার্চুয়াল পাইপ';
$ec_lang['lpn_guide_prop_virtual_def']='<p>একটি ভার্চুয়াল পাইপের দৈর্ঘ্য, আয়তন, প্রবাহ-সময়, বেগ ও হেড ক্ষতি শূন্য। একটি পাইপ ভার্চুয়াল হয় যখন তার <strong>ভার্চুয়াল পাইপ</strong> বাক্সে টিক দেওয়া থাকে অথবা তার <strong>দৈর্ঘ্য</strong> 0 হয়। তখন <strong>বৈশিষ্ট্যসমূহ</strong> <strong>ভার্চুয়াল পাইপ (দৈর্ঘ্য = 0)</strong> দেখায়। অন্তর্নির্মিত সমাধানকারী এটিকে সরাসরি সংযোগ হিসেবে গণ্য করে এবং এর বেগ 0 জানায়। EPANET 0 দৈর্ঘ্যের পাইপ প্রত্যাখ্যান করে, তাই EPANET-কে এবং রপ্তানি করা .inp ফাইলে একটি বদলি পাইপ দেওয়া হয়, যা 0.01 m লম্বা এবং প্রকল্পের সবচেয়ে বড় সাধারণ পাইপের দ্বিগুণ চওড়া (কোনোটি না থাকলে 1000 mm), সাথে একটি ;VIRTUAL: নোট থাকে যা এখানে সেটিকে আবার ভার্চুয়াল পাইপ হিসেবে খোলে। সাধারণ EPANET বদলি পাইপটিকে একটি ছোট, চওড়া পাইপ হিসেবে পড়ে।</p>';
$ec_lang['lpn_units_convert_q']='ইনপুট {old} থেকে {new}-এ রূপান্তর করবেন?';
$ec_lang['lpn_units_keep']='রেখে দিন';
$ec_lang['lpn_units_convert_note']='রূপান্তর করুন প্রতিটি সংখ্যা নতুন এককে নতুন করে লেখে, দেওয়া দশমিক পর্যন্ত রাউন্ড করে; ফাঁকা মানে রাউন্ডিং নেই। রেখে দিন প্রতিটি সংখ্যা যেমন টাইপ করা তেমন রাখে এবং নতুন এককে পড়ে। পূর্বাবস্থায় ফিরুন রূপান্তর ফিরিয়ে আনে।';
$ec_lang['lpn_units_convert_drawn']='পাইপের দৈর্ঘ্য, ট্যাংকের ব্যাস ও দেয়াল সহগ যেমন টাইপ করা তেমনই থাকে, কারণ অঙ্কনটি দৈর্ঘ্যের এককে। রেখে দিন বোতাম সেই সংখ্যাগুলো নতুন এককে নতুনভাবে ব্যাখ্যা করে। অঙ্কনের সাথে সেগুলোও রূপান্তর করতে ফাইল, এভাবে রূপান্তর করুন বেছে নিন।';
$ec_lang['lpn_units_length_stayed']='দৈর্ঘ্যের একক {unit}-ই থেকে গেছে।';
$ec_lang['lpn_field_pump_power']='পাম্পের ক্ষমতা';
$ec_lang['lpn_field_pump_power_tip']='যেকোনো প্রবাহে পাম্প পানিকে যে স্থির ক্ষমতা দেয় (পাম্পের জন্য EPANET-এর POWER সেটিং)। US প্রবাহ এককে অশ্বশক্তি (hp), অন্যথায় কিলোওয়াট (kW)। একটি পাম্প হয় একটি ক্ষমতা, নয় একটি হেড কার্ভ উল্লেখ করে; একটি দিলে অন্যটি মুছে যায়।';
$ec_lang['lpn_units_scn_settings']='দৃশ্যকল্পে নিজস্ব মান দেওয়া সেটিংস';
$ec_lang['lpn_units_zero_warn']='⚠ এমন মান আছে ({n}) যা রূপান্তরে 0 হয়ে যাবে।';
$ec_lang['lpn_morph_exploded']='ধরন পরিবর্তন {ids}-কে আলাদা করে সাধারণ উপাদান করেছে, যেমন আলাদা করুন করে। পূর্বাবস্থায় ফিরুন তা ফিরিয়ে আনে।';
$ec_lang['lpn_assembly_exploded']='{id}-কে আলাদা করে সাধারণ উপাদান করা হয়েছে। পূর্বাবস্থায় ফিরুন তা ফিরিয়ে আনে।';
$ec_lang['lpn_assembly_deleted']='{id} মুছে ফেলা হয়েছে, সাথে {parts}। পূর্বাবস্থায় ফিরুন তা ফিরিয়ে আনে।';
$ec_lang['lpn_edit_reverse']='দিক উল্টান';
$ec_lang['lpn_reverse_off_tip']='আগে একটি পাইপ, পাম্প বা ভালভ নির্বাচন করুন।';
$ec_lang['lpn_reverse_none']='আগে কমপক্ষে একটি পাইপ, পাম্প বা ভালভ নির্বাচন করুন।';
$ec_lang['lpn_reverse_done']='যে লিংকের দিক উল্টানো হয়েছে: {n}।';
$ec_lang['lpn_reverse_cv']='এখন উল্টো দিকে প্রবাহ পাঠায় এমন চেক ভালভ: {n}।';
$ec_lang['lpn_reverse_skipped']='দিক উল্টানো হয়নি: {n} (পাম্প+, ভালভ+ বা কূপের অংশ)।';
$ec_lang['lpn_pick_chooser_label']='এখানকার উপাদানগুলোর একটি নির্বাচন করুন';
$ec_lang['lpn_paste_skip_pattern']='পেস্ট করা হয়নি: {n} (প্যাটার্নটি এই প্রকল্পে নেই)।';
$ec_lang['lpn_pgraph_which']='কোন উপ-উপাদানের গ্রাফ আঁকবেন?';
$ec_lang['lpn_wtg_export_lost_scenario']='দৃশ্যকল্প {ids} লেখা হয়নি: {value}';
$ec_lang['lpn_wtg_export_scn_root']='এটি নিজেই একটি ভিত্তি, এবং শুধু ভিত্তির সন্তান লেখা হয়।';
$ec_lang['lpn_wtg_export_scn_nested']='শুধু ভিত্তির সন্তান লেখা হয়।';
$ec_lang['lpn_wtg_export_scn_switching']='এর পাম্প ও নিয়ন্ত্রণ ভিত্তির চেয়ে ভিন্ন সময়ে চালু-বন্ধ হয়, এবং ফাইলে শুধু ভিত্তির চালু-বন্ধের সূচি থাকে।';
$ec_lang['lpn_wtg_export_scn_what_assets']='যোগ বা সরানো উপাদান';
$ec_lang['lpn_wtg_export_scn_what_demand_rows']='চাহিদার সংখ্যা, অথবা একটি চাহিদা প্যাটার্ন';
$ec_lang['lpn_wtg_export_scn_what_pv_elev']='একটি পাম্প বা ভালভের উচ্চতা';
$ec_lang['lpn_wtg_export_scn_what_file']='প্রকল্পের সেটিংস';
$ec_lang['lpn_wtg_export_scn_what_other']='অন্যান্য বৈশিষ্ট্য';
$ec_lang['lpn_wtg_export_scn_unreadable']='এর নেটওয়ার্ক পড়া যায়নি।';
$ec_lang['lpn_wtg_export_scn_name']='এর নাম ফাইলে একটি দৃশ্যকল্প বা বিকল্প ইতিমধ্যে ব্যবহার করছে।';
$ec_lang['lpn_wtg_export_scn_layout']='টেমপ্লেট ফাইলে কপি করার মতো কোনো সারি নেই, তাই এটি লেখার কোনো জায়গা নেই।';
$ec_lang['lpn_wtg_export_scn_unsupported']='এটি ভিত্তি থেকে এমন বৈশিষ্ট্যে ভিন্ন যা এই রপ্তানি লেখে না: {value}।';
$ec_lang['lpn_wtg_export_scn_rule']='একটি দৃশ্যকল্প শুধু তখনই লেখা হয় যখন সে পাইপের ব্যাস, পাইপের রুক্ষতা, সংযোগস্থলের উচ্চতা বা সংযোগস্থলের চাহিদায় ভিত্তি থেকে ভিন্ন।';
$ec_lang['lpn_wtg_export_scn_autolength']='এটি সংযোগস্থলের উচ্চতা বদলায়, এবং অঙ্কন অনুসরণকারী পাইপের দৈর্ঘ্য ({value}) তার সাথে বদলে যায়। এই দৃশ্যকল্প লিখতে সেই দৈর্ঘ্যগুলো টাইপ করুন।';
$ec_lang['lpn_wtg_export_scn_what_auto_length']='অঙ্কন অনুসরণকারী পাইপের দৈর্ঘ্য';
$ec_lang['lpn_wtg_export_holds_children']='এতে ভিত্তি দৃশ্যকল্প এবং ভিত্তির সন্তান হিসেবে দৃশ্যকল্প ({n}) আছে: {scenarios}।';
$ec_lang['lpn_inp_drop_assembly']='ফাইলটি এই পাম্পগুলোকে অস্তিত্বহীন নোডের সাথে গোষ্ঠীবদ্ধ করেছে, তাই গোষ্ঠীটি পুনরুদ্ধার করা হয়নি। অন্য নোড ও পাম্প সাধারণ উপাদান হিসেবে আমদানি করা হয়েছে।';
$ec_lang['lpn_inp_drop_assembly_id']='এই গোষ্ঠীগুলো অন্য একটি গোষ্ঠীর সাথে একই ID ভাগ করে, তাই সেগুলো পুনরুদ্ধার করা হয়নি। তাদের নোড ও লিংক সাধারণ উপাদান হিসেবে আমদানি করা হয়েছে।';
$ec_lang['lpn_inp_drop_assembly_kind']='এই গোষ্ঠীগুলো এমন একটি উপাদানের উল্লেখ করে যা গোষ্ঠীর প্রয়োজনীয় ধরনের নয়, যেমন পাম্প নয় এমন একটি পাম্প বা ট্যাংক নয় এমন একটি ট্যাংক, তাই সেগুলো পুনরুদ্ধার করা হয়নি। তাদের নোড ও লিংক সাধারণ উপাদান হিসেবে রাখা হয়েছে।';
$ec_lang['lpn_inp_drop_assembly_malformed']='এই ;ASSEMBLY লাইনগুলো এই পৃষ্ঠা যে আকারে লেখে সেই আকারে নেই, তাই এগুলো থেকে কোনো গোষ্ঠী পুনরুদ্ধার করা হয়নি।';
$ec_lang['lpn_inp_drop_well_tank']='এগুলো ট্যাংকসহ এক-বিন্দুর কূপ, যে রূপ এই পৃষ্ঠা আর আঁকে না। এদের জলাধার, ড্রডাউন ভালভ, পাম্প, টি, ভার্চুয়াল পাইপ ও ট্যাংক সাধারণ উপাদান হিসেবে রাখা হয়েছে, এবং এদের পাম্প নিয়ন্ত্রণ সাধারণ নিয়ন্ত্রণ হিসেবে।';
$ec_lang['lpn_inp_drop_missing_default_pattern']='এই ফাইলের Pattern অপশন এমন একটি প্যাটার্নের উল্লেখ করে যা ফাইলে সংজ্ঞায়িত নেই। কোনো প্যাটার্ন উল্লেখ না করা চাহিদায় EPANET কোনো প্যাটার্ন প্রয়োগ করে না, তাই সেই চাহিদাগুলো ধ্রুবক, এবং এই পৃষ্ঠাও তাই করে।';
$ec_lang['lpn_settings_elev_source_follow']='Mapbox DEM, DEM অনুসরণ করুন সহ';
$ec_lang['lpn_follow_kept']='এই নোডগুলোর জন্য Mapbox DEM পড়া হয়নি, তাই তারা তাদের উচ্চতা রাখে: {ids}।';
$ec_lang['lpn_follow_unavailable']='DEM অনুসরণ করুন-এর জন্য একটি ভৌগোলিক প্রকল্প এবং Mapbox DEM দরকার, যা এখানে পাওয়া যায় না।';
$ec_lang['lpn_follow_opened']='DEM অনুসরণ করুন দ্বারা Mapbox DEM থেকে হালনাগাদ করা উচ্চতা: {n}।';
$ec_lang['lpn_pane_paste_units_asis']='ভিন্ন এককের শিরোনাম: {cols}। সংখ্যাগুলো যেমন টাইপ করা তেমনই, এই প্রকল্পের এককে ধরা হয়েছে।';
$ec_lang['lpn_pane_paste_refs_unknown']='এই প্রকল্পে নেই এমন প্যাটার্ন: {ids}। সেই ঘরগুলো অপরিবর্তিত রাখা হয়েছে।';
$ec_lang['lpn_settings_control_set']='নিয়ন্ত্রণ সেট';
$ec_lang['lpn_settings_control_set_tip']='এই দৃশ্যকল্প যে নিয়ন্ত্রণ ও নিয়ম চালায়। নিয়ন্ত্রণ সেট তৈরি হয় লাইব্রেরি-তে, নিয়ন্ত্রণ-এর অধীনে।';
$ec_lang['lpn_ctlset_new']='নতুন সেট';
$ec_lang['lpn_ctlset_new_tip']='একটি খালি নিয়ন্ত্রণ সেট তৈরি করুন।';
$ec_lang['lpn_ctlset_new_prompt']='নতুন নিয়ন্ত্রণ সেটের নাম।';
$ec_lang['lpn_ctlset_copy']='সেট অনুলিপি';
$ec_lang['lpn_ctlset_copy_tip']='দেখানো নিয়ন্ত্রণ সেটের একটি কপি তৈরি করুন, তা পরিবর্তন করার জন্য।';
$ec_lang['lpn_ctlset_copy_prompt']='নিয়ন্ত্রণ সেট {name}-এর কপির নাম।';
$ec_lang['lpn_ctlset_rename']='সেটের নাম বদলান';
$ec_lang['lpn_ctlset_rename_tip']='দেখানো নিয়ন্ত্রণ সেটের নাম বদলান। যে দৃশ্যকল্প এটি ব্যবহার করে সেগুলো নতুন নাম অনুসরণ করে।';
$ec_lang['lpn_ctlset_rename_prompt']='নিয়ন্ত্রণ সেট {name}-এর নতুন নাম।';
$ec_lang['lpn_ctlset_delete']='সেট মুছুন';
$ec_lang['lpn_ctlset_delete_tip']='দেখানো নিয়ন্ত্রণ সেটটি তার নিয়ন্ত্রণ ও নিয়মসহ মুছুন।';
$ec_lang['lpn_ctlset_delete_first_tip']='প্রথম নিয়ন্ত্রণ সেট মোছা যায় না। এর নাম বদলানো যায়।';
$ec_lang['lpn_ctlset_delete_confirm']='নিয়ন্ত্রণ সেট {name} এবং এতে থাকা নিয়ন্ত্রণ ও নিয়মের লাইন ({n}) মুছবেন?';
$ec_lang['lpn_ctlset_delete_users']='এই দৃশ্যকল্পগুলো এটি উল্লেখ করে এবং এর বদলে তারা যে সেট উত্তরাধিকার সূত্রে পায় তা ব্যবহার করবে: {list}।';
$ec_lang['lpn_ctlset_name_empty']='একটি নিয়ন্ত্রণ সেটের নাম থাকতে হবে।';
$ec_lang['lpn_ctlset_name_taken']='{name} নামে একটি নিয়ন্ত্রণ সেট ইতিমধ্যে আছে।';
$ec_lang['lpn_ctlset_import']='অন্যান্য নিয়ন্ত্রণ সেট';
$ec_lang['lpn_ctlset_import_renamed']='নাম বদলানো হয়েছে, কারণ এই প্রকল্পে একই নামের একটি সেট ইতিমধ্যে আছে: {names}।';
$ec_lang['lpn_ctlset_runs_note']='খোলা দৃশ্যকল্প {name} ব্যবহার করে, দেখানো সেটটি নয়।';
$ec_lang['lpn_ctlset_load_renamed']='এই নিয়ন্ত্রণ সেটগুলো অন্য একটি সেটের সাথে একই নাম ভাগ করেছিল, তাই তাদের নাম বদলানো হয়েছে: {names}।';
$ec_lang['lpn_ctlset_missing']='⚠ {name} নামে কোনো নিয়ন্ত্রণ সেট নেই। রানে ব্যবহৃত সেট {used}।';
$ec_lang['lpn_ctlset_import_made']='ফাইলের প্রথম নিয়ন্ত্রণ সেটের নাম {name}। এই প্রকল্পে সেই নামের কোনো সেট নেই, তাই এটি একটি নতুন সেট হিসেবে আমদানি করা হয়েছে।';
$ec_lang['lpn_field_pump_power_kw']='ক্ষমতা (kW)';
$ec_lang['lpn_field_pump_power_hp']='ক্ষমতা (hp)';
$ec_lang['lpn_inp_drop_pump_power_invalid']='এই পাম্পগুলো এমন একটি ক্ষমতা উল্লেখ করে যা শূন্যের বেশি কোনো সংখ্যা নয়। EPANET এমন ফাইল প্রত্যাখ্যান করে। লেখাটি যেমন লেখা ছিল তেমন রাখা হয়েছে, এবং আপনি একটি ক্ষমতা বা হেড কার্ভ উল্লেখ না করা পর্যন্ত নেটওয়ার্ক সমাধানের সময় পাম্পগুলো প্রত্যাখ্যাত হয়।';
$ec_lang['lpn_diag_pump_power_invalid']='এই পাম্পগুলোর ক্ষমতা শূন্যের বেশি কোনো সংখ্যা নয়। শূন্যের বেশি একটি ক্ষমতা উল্লেখ করুন অথবা একটি হেড কার্ভ বেছে নিন:';
$ec_lang['lpn_inp_drop_pump_power_curve']='এই পাম্পগুলো একটি ক্ষমতা ও একটি হেড কার্ভ দুটোই উল্লেখ করে। EPANET-এর মতোই, যেটি শেষে উল্লেখ করা হয়েছে সেটি রাখা হয়েছে এবং অন্যটি বাদ দেওয়া হয়েছে।';
$ec_lang['lpn_crit_nosupply']='সরবরাহ ছাড়া থাকল';
$ec_lang['lpn_diag_well_no_curve']='এই কূপগুলোর একটি ড্রডাউন কার্ভ ও একটি পাম্প হেড কার্ভ দরকার। প্রতিটি কূপের বৈশিষ্ট্যসমূহ বাক্সে দুটোই বেছে নিন:';
$ec_lang['lpn_diag_well_levels']='এই কূপগুলোর পাম্প চালুর স্তর পাম্প বন্ধের স্তরের নিচে হতে হবে, এবং দুটোই ট্যাংকের সর্বনিম্ন ও সর্বোচ্চ গভীরতার মধ্যে থাকতে হবে। প্রতিটি কূপের বৈশিষ্ট্যসমূহ বাক্সে সেগুলো সংশোধন করুন:';
$ec_lang['lpn_field_well_pump_on']='এর নিচে পাম্প চালু';
$ec_lang['lpn_field_well_pump_on_tip']='ট্যাংকের যে গভীরতার নিচে পাম্প চালু হয়। স্বয়ংক্রিয় নিয়ন্ত্রণ না চাইলে দুটোই ফাঁকা রাখুন। কূপ এটি এবং পাম্প বন্ধের স্তর পাম্পের দুটি নিয়ন্ত্রণ হিসেবে লেখে, যা লাইব্রেরি বাক্সে নিয়ন্ত্রণ-এর অধীনে দেখানো হয়।';
$ec_lang['lpn_field_well_pump_off']='এর ওপরে পাম্প বন্ধ';
$ec_lang['lpn_field_well_pump_off_tip']='ট্যাংকের যে গভীরতার ওপরে পাম্প বন্ধ হয়। এটি পাম্প চালুর স্তরের চেয়ে বেশি হতে হবে, এবং দুটোই ট্যাংকের সর্বনিম্ন ও সর্বোচ্চ গভীরতার মধ্যে থাকতে হবে।';
$ec_lang['lpn_field_well_pt_on_tip']='যে গেজ চাপের নিচে পাম্প চালু হয়। এটি লাইব্রেরি বাক্সে নিয়ন্ত্রণ-এর অধীনে একটি পাম্প নিয়ন্ত্রণে চাপ হেড (ট্যাংকের স্তর) হিসেবে সংরক্ষিত হয়।';
$ec_lang['lpn_field_well_pt_off_tip']='যে গেজ চাপের ওপরে পাম্প বন্ধ হয়। এটি পাম্প চালুর চাপের চেয়ে বেশি হতে হবে।';
$ec_lang['lpn_field_well_pt_empty']='খালি অবস্থার চাপ';
$ec_lang['lpn_field_well_pt_empty_tip']='ট্যাংকে পানি না থাকলে বায়ু চার্জের গেজ চাপ, অর্থাৎ প্রি-চার্জ। পাম্প চালুর চাপের চেয়ে 2 psi কম রাখতে ফাঁকা রাখুন।';
$ec_lang['lpn_field_well_pt_volume']='ট্যাংকের মোট আয়তন';
$ec_lang['lpn_field_well_pt_volume_tip']='ট্যাংকের মোট আয়তন, পানি ও বায়ু মিলিয়ে। ট্যাংকের শুরুর আকার 20 গ্যালন (2.7 ঘনফুট) বা 76 লিটার (0.076 ঘনমিটার), যা একটি সাধারণ একক-বাড়ির আকার। কূপ এই আয়তন, চাপ ও বয়েলের সূত্র থেকে ট্যাংকের আয়তন কার্ভ লেখে, বায়ুমণ্ডলীয় চাপ 14.7 psi ধরে।';
$ec_lang['lpn_field_well_pt_on_head']='পাম্প চালুর চাপ হেড';
$ec_lang['lpn_field_well_pt_off_head']='পাম্প বন্ধের চাপ হেড';
$ec_lang['lpn_field_well_pt_head_tip']='পাম্প চালু বা পাম্প বন্ধের চাপ পানির হেড হিসেবে। এটি ট্যাংকের স্তর, যা পাম্প নিয়ন্ত্রণ চালু করে।';
$ec_lang['lpn_tank_associated']='কূপ {id}-এর সাথে যুক্ত। আয়তন ও নিয়ন্ত্রণ বৈশিষ্ট্য সেখানে বদলান।';
$ec_lang['lpn_diag_demand_pattern_refused']='এই সংযোগস্থলগুলো এমন একটি চাহিদা প্যাটার্নের উল্লেখ করে যা নেই। প্রতিটির বৈশিষ্ট্যসমূহ বাক্সে লাইব্রেরি-তে থাকা একটি প্যাটার্ন বেছে নিন, অথবা প্যাটার্নটি মুছে দিন:';
