<?php

// All missing text declarations will fall back to English.

$ec_lang['u_depthFrac']='ប្រភាគ';
$ec_lang['u_depthPercent']='%';
$ec_lang['u_ft2']='ft^2';
$ec_lang['u_ft3ps']='cfs';
$ec_lang['u_ft']='ft';
$ec_lang['u_fth2o']='ft H2O';
$ec_lang['u_ftps']='ft/sec';
$ec_lang['u_gpm']='gpm';
$ec_lang['u_gradePercent']='% ឡើង/ចម្ងាយផ្ដេក';
$ec_lang['u_grade']='ឡើង/ចម្ងាយផ្ដេក';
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
$ec_lang['u_afd']='ac-ft/ថ្ងៃ';
$ec_lang['u_lpm']='L/នាទី';
$ec_lang['u_cmh']='m^3/h';
$ec_lang['u_cmd']='m^3/ថ្ងៃ';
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
$ec_lang['menu_brand']='HawsEDC ម៉ាស៊ីនគណនា';
$ec_lang['menu_main_hydraulics']='វិស្វកម្មហ៊ីដ្រូលីក';
$ec_lang['menu_help']='ជំនួយ';
$ec_lang['menu_libre']='កម្មវិធីសេរី';
$ec_lang['template_welcome']='ទម្លាក់ការភ័យខ្លាចរបស់អ្នកនៅក្រៅទ្វារ; ក្ដីស្រឡាញ់ត្រូវបានប្រើសម្រាប់ភាសាទីនេះ។ អ្នកមិនបំផ្លាញអ្វីទាំងអស់ឡើយ។ រីករាយជាមួយ <a target="_blank" href="https://hawsedc.com/download.php">ឧបករណ៍ HawsEDC AutoCAD ឥតគិតថ្លៃ</a> ផងដែរ។';
$ec_lang['template_feedback']='តើអ្នកអាចណែនាំពាក្យសម្ដីឱ្យប្រសើរជាងនេះនៅលើទំព័រនេះ ឬអ្វីផ្សេងទៀតបានទេ? តើអ្នកចង់ជួយ ឬចង់រៀនបង្កើតឧបករណ៍បែបនេះដែរឬទេ? សូមទាក់ទងខ្ញុំ។';
$ec_lang['template_printable_title']='ចំណងជើងដែលអាចបោះពុម្ព';
$ec_lang['template_printable_subtitle']='ចំណងជើងរងដែលអាចបោះពុម្ព';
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
$ec_lang['consent_body']='តើយើងអាចរក្សាទុកកូដចៃដន្យមួយក្នុងកម្មវិធីរុករកនេះ ដើម្បីកុំរាប់អ្នកម្ដងទៀតបានទេ? កូដនេះត្រូវបានបង្កើតឡើងភ្លាមៗ មិនប្រាប់អ្វីអំពីអ្នក ឬឧបករណ៍របស់អ្នកទេ ហើយមិនកត់ត្រាអ្វីដែលអ្នកបញ្ចូលឡើយ។';
// Edited by TGH 2026-09-07
$ec_lang['lpn_time_run_tip']='ដោះស្រាយបណ្ដាញនេះនៅរាល់ជំហានពេលវេលាធារាសាស្ត្ររបស់វា។';
$ec_lang['consent_accept']='យល់ព្រមលើសំណើនេះ';
$ec_lang['consent_accept_all']='យល់ព្រមជានិច្ច';
$ec_lang['consent_decline']='បដិសេធជានិច្ច';
$ec_lang['consent_current_granted']='អ្នកបានអនុញ្ញាតរឿងនេះ។ កម្មវិធីរុករកនេះរក្សាកូដចៃដន្យមួយ ដើម្បីឲ្យយើងអាចរាប់វា។';
$ec_lang['consent_current_denied']='អ្នកបានបដិសេធរឿងនេះ។ យើងមិនរក្សាទុកអ្វីទាំងអស់ ដើម្បីកំណត់ការកត់ត្រាសម្រាប់ទម្រង់កម្មវិធីរុករកនេះ។';
$ec_lang['consent_region_label']='ជម្រើសរបស់អ្នកអំពីកូដរាប់។';
$ec_lang['consent_settings_link']='ការកំណត់ខូគី';
$ec_lang['privacy_link']='សេចក្ដីជូនដំណឹងឯកជនភាព';
$ec_lang['terms_link']='លក្ខខណ្ឌប្រើប្រាស់';
$ec_lang['index_main_title']='ម៉ាស៊ីនគណនាវិស្វកម្មតាមអ៊ីនធឺណិតឥតគិតថ្លៃ';
$ec_lang['index_meta_desc_plain']='ម៉ាស៊ីនគណនាវិស្វកម្មធារាសាស្ត្រឥតគិតថ្លៃ សម្រាប់បំពង់ ប្រឡាយ ស្ទីង និងការស្រោចស្រព។ វាដំណើរការនៅក្នុងកម្មវិធីរុករករបស់អ្នក ដំណើរការបានទោះមិនមានអ៊ីនធឺណិត ហើយមានជាភាសាចំនួន 27។';
$ec_lang['calc_set_units']='កំណត់ឯកតា:';
$ec_lang['calc_set_units_tip']='កំណត់ឯកតារបស់រាល់ចន្លោះបញ្ចូលក្នុងពេលតែមួយ។ មិនកែប្រែលេខ៖ លេខដែលអ្នកបានវាយបញ្ចូលនៅតែដដែលគ្រប់យ៉ាង គ្រាន់តែឥឡូវអានក្នុងឯកតាថ្មី។ លេខ 6 នៅតែជា 6 ប៉ុន្តែឥឡូវមានន័យ 6 អ៊ីង ជំនួសឱ្យ 6 មីលីម៉ែត្រ។';
$ec_lang['calc_units_us']='US';
$ec_lang['calc_units_si']='SI';
$ec_lang['calc_defaults']='កំណត់ឡើងវិញតម្លៃលំនាំដើម';
$ec_lang['calc_defaults_confirm']='កំណត់ឡើងវិញម៉ាស៊ីនគណនាទៅតម្លៃលំនាំដើមដែលបានកំណត់ដើម?';
$ec_lang['points_data_note']='(ឬ ចម្លង/បិទភ្ជាប់ ដោយប្រើផ្ទៃទិន្នន័យ)';
$ec_lang['points_data_heading']='ទិន្នន័យម៉ាស៊ីនគណនា<br />(ប្រើ ចម្លង ដើម្បីមើលទម្រង់)';
$ec_lang['points_data_points_heading']='ទិន្នន័យចំណុច<br />(ប្រើ ចម្លង ដើម្បីមើលទម្រង់)';
$ec_lang['points_data_copy']='ចម្លង';
$ec_lang['points_data_paste']='បិទភ្ជាប់';
$ec_lang['points_data_msg_line']='គ្មានអ្វីត្រូវបានបិទភ្ជាប់ទេ។ មិនអាចអានបន្ទាត់ {n} ជាស្ថានីយ និងកម្ពស់បានទេ។';
$ec_lang['points_data_msg_none']='គ្មានអ្វីត្រូវបានបិទភ្ជាប់ទេ។ រកមិនឃើញគូស្ថានីយ និងកម្ពស់ទេ។';
$ec_lang['calc_inputs']='ទិន្នន័យបញ្ចូល';
$ec_lang['calc_results']='លទ្ធផល';
$ec_lang['view_hide_line']='លាក់បន្ទាត់នេះ';
$ec_lang['view_printable']='កំណែដែលអាចបោះពុម្ព (ផ្ទុកឡើងវិញ/ធ្វើឱ្យស្រស់ ដើម្បីស្ដារ)';
$ec_lang['ec_name_label']='រក្សាទុកការគណនានេះ៖';
$ec_lang['ec_name_placeholder']='ឈ្មោះ';
$ec_lang['ec_name_tip']='រក្សាទុកទិន្នន័យបញ្ចូលនេះទៅក្នុង URL សម្រាប់ការចាប់ផ្តើមវិញ ប្រវត្តិ ឬការចែងលែង';
$ec_lang['calc_copy_link']='ចម្លងតំណ';
$ec_lang['ec_related_calcs']='ម៉ាស៊ីនគណនាដែលពាក់ព័ន្ធ៖';
$ec_lang['calc_copy_link_done']='បានចម្លង!';
// Darcy-Weisbach. See mphl_ for missing text.
$ec_lang['dw_main_menu']='Darcy-Weisbach ការបាត់បង់ក្បាលទឹកក្នុងបំពង់';
$ec_lang['dw_main_title']='ម៉ាស៊ីនគណនា Darcy-Weisbach ការបាត់បង់ក្បាលទឹកក្នុងបំពង់ ឥតគិតថ្លៃ';
$ec_lang['dw_main_desc']='ការបាត់បង់ក្បាលទឹកក្នុងបំពង់ Darcy-Weisbach តាមប្រឡោះ ភាពរញ៉េរញ៉ៃ និងលំហូរដែលបានកំណត់';
$ec_lang['dw_roughness']='e';
$ec_lang['dw_roughness_tip']='កម្ពស់ភាពរញ៉េរញ៉ៃដាច់ខាត, e, នៃជញ្ជាំងបំពង់។ តម្លៃធម្មតា: ដែកថែប (ថ្មី) 0.046 mm, ដែកថែប (ចាស់) 0.15 mm, HDPE 0.003 mm, PVC/uPVC 0.0015 mm, បេតុង 0.3–3 mm។';
$ec_lang['dw_kinematic_viscosity']='<span class="ec-help" title="1×10⁻⁶ m²/s សម្រាប់ទឹកស្អាតនៅ 20°C">ភាពខាប់ស៊ីណេម៉ាទិក, ν <span class="ec-tip">?</span></span>';
$ec_lang['dw_kinematic_viscosity_short']='ភាពខាប់ស៊ីណេម៉ាទិក, ν';
$ec_lang['dw_kinematic_viscosity_tip']='1×10⁻⁶ m²/s សម្រាប់ទឹកស្អាតនៅ 20°C';
$ec_lang['dw_reynolds_number']='លេខ Reynolds, Re';
$ec_lang['dw_flow_regime']='របៀបហូរ';
$ec_lang['dw_regime_laminar']='លំហូរស្រទប់';
$ec_lang['dw_regime_transitional']='លំហូរផ្លាស់ប្ដូរ';
$ec_lang['dw_regime_turbulent']='លំហូររញ្ជួយ';
$ec_lang['dw_friction_factor_method']='វិធីសាស្ត្រកត្តាកកិត';
$ec_lang['dw_friction_factor']='កត្តាកកិត, f';
// Hazen-Williams. See mphl_ for missing text.
$ec_lang['hw_main_menu']='Hazen-Williams ការបាត់បង់ក្បាលទឹកក្នុងបំពង់';
$ec_lang['hw_main_title']='ម៉ាស៊ីនគណនា Hazen-Williams ការបាត់បង់ក្បាលទឹកក្នុងបំពង់ ឥតគិតថ្លៃ';
$ec_lang['hw_main_desc']='ការបាត់បង់ក្បាលទឹកក្នុងបំពង់ Hazen-Williams តាមប្រឡោះ ភាពរញ៉េរញ៉ៃ និងលំហូរដែលបានកំណត់';
$ec_lang['hw_hgl_1']='HGL ចំហៀងក្រោម';
$ec_lang['hw_hgl_2']='HGL ចំហៀងលើ';
$ec_lang['hw_elev_up']='កម្ពស់ចំហៀងលើ';
$ec_lang['hw_pressure_up']='សម្ពាធចំហៀងលើ';
$ec_lang['hw_elev_down']='កម្ពស់ចំហៀងក្រោម';
$ec_lang['hw_pressure_down']='សម្ពាធចំហៀងក្រោម';
$ec_lang['hw_pressure_check']='ត្រួតពិនិត្យសម្ពាធ';
$ec_lang['hw_pressure_ok_short']='សម្ពាធវិជ្ជមាន';
$ec_lang['hw_pressure_neg_short']='សម្ពាធអវិជ្ជមាន';
$ec_lang['hw_pressure_neg']='សម្ពាធចំហៀងក្រោមទាបជាងសូន្យ។ HGL ធ្លាក់ចុះក្រោមបំពង់ ដូច្នេះបំពង់នឹងមិនហូរពេញទេ ហើយលទ្ធផលនេះអាចមិនត្រឹមត្រូវ។';
$ec_lang['hw_roughness']='មេគុណ Hazen-Williams, C';
$ec_lang['hw_note_1']='<dl><dt>ម៉ាស៊ីនគណនានេះមិនធ្វើគំរូទម្រង់បំពង់រវាងចុងទាំងពីរទេ។</dt><dd>វាប្រើតែកម្ពស់ចំហៀងលើ និងចំហៀងក្រោមដែលអ្នកបញ្ចូលប៉ុណ្ណោះ។ ប្រសិនបើដីលើកកម្ពស់ខ្ពស់ជាងចុងទាំងពីរនៅចំណុចណាមួយចន្លោះនោះ សម្ពាធនៅចំណុចខ្ពស់នោះនឹងទាបជាងសម្ពាធណាមួយដែលបានរាយការណ៍នៅទីនេះ។ សូមគណនាម្ដងទៀតសម្រាប់ប្រវែងពីចុងខាងលើដល់ចំណុចខ្ពស់នោះ ដើម្បីត្រួតពិនិត្យ។</dd><dd>កន្លែងណាដែល HGL ធ្លាក់ចុះក្រោមបំពង់ ទឹកស្ថិតនៅក្រោមសម្ពាធអវិជ្ជមាន។ ខ្យល់នឹងចេញពីទឹក បំពង់ជញ្ជាំងស្ដើងអាចរលំបាក់ ហើយទឹកក្រោមដីកខ្វក់អាចត្រូវបានទាញចូលតាមថ្នាំបំពង់។ រក្សាបំពង់ឲ្យស្ថិតនៅក្រោមសម្ពាធវិជ្ជមានគ្រប់ទីកន្លែង ហើយពិចារណាដាក់វ៉ាល់ខ្យល់ (air valve) នៅរាល់ចំណុចខ្ពស់។</dd><dt>សម្ពាធចំហៀងលើ គឺជាលក្ខខណ្ឌព្រំដែនដែលអ្នកផ្ដល់ឲ្យ។</dt><dd>អានតម្លៃពីម៉ែត្រ (gauge) ពីកម្រិតទឹកក្នុងធុងស្តុក (កម្ពស់ទឹកខាងលើបំពង់) ឬពីខ្សែកោងម៉ាស៊ីនបូម។ ម៉ាស៊ីនបូមផ្ដល់សម្ពាធតិចជាងនៅពេលលំហូរកើនឡើង ដូច្នេះសូមប្រើចំណុចលើខ្សែកោងដែលត្រូវនឹងលំហូរដែលបានបញ្ចូលខាងលើ។</dd><dt>សូមបូកសរុបមេគុណការបាត់បង់មូលដ្ឋាន (local) ដោយខ្លួនអ្នក។</dt><dd>បូកសរុបតម្លៃ K សម្រាប់រាល់វ៉ាល់ ចំណុចកោង តភ្ជាប់បីផ្លូវ (tee) ម៉ែត្រ និងច្រកចូលនីមួយៗនៅលើបន្ទាត់ ហើយបញ្ចូលផលបូកនោះ។ តាមតំណភ្ជាប់នៅចំណុចបញ្ចូលនោះ ដើម្បីមើលតម្លៃធម្មតា។ លើបំពង់មេបញ្ជូនទឹកវែង ការបាត់បង់ទាំងនេះមានទំហំតូចបើប្រៀបធៀបនឹងកកិត ប៉ុន្តែក្នុងបំពង់ខាងក្នុងស្ថានីយខ្លីៗ ការបាត់បង់ទាំងនេះអាចជាភាគច្រើននៃការបាត់បង់សរុប។</dd></dl>';
// Manning Irregular
$ec_lang['mi_menu']='Manning ប្រឡាយខណ្ឌកាត់មិនទៀងទាត់';
$ec_lang['mi_main_title']='ម៉ាស៊ីនគណនា Manning សម្រាប់ប្រឡាយខណ្ឌកាត់មិនទៀងទាត់ ឥតគិតថ្លៃ';
$ec_lang['mi_main_desc']='ម៉ាស៊ីនគណនាលំហូរឯកសណ្ឋាន Manning សម្រាប់ប្រឡាយខណ្ឌកាត់មិនទៀងទាត់';
$ec_lang['mi_waterSurfaceElevation']='កម្ពស់ផ្ទៃទឹក';
$ec_lang['mi_q_617']='<span class="ec-help" title="លំហូរផ្សំ Q ដោយប្រើ n ផ្សំសម្រាប់ក្នុងតំបន់និមួយៗ តាមរូបមន្ត Chow 6-17 ដែលមានល្បឿនស្មើគ្នា">Q <span class="ec-tip">?</span></span>';
$ec_lang['mi_xSecPoints']='ចំណុចខណ្ឌកាត់';
$ec_lang['mi_groupPoint']='ចំណុច';
$ec_lang['mi_groupSegment']='ផ្នែក';
$ec_lang['mi_groupRegion']='តំបន់';
$ec_lang['mi_station']='ស្ថា';
$ec_lang['mi_elevation']='កម្ពស់';
$ec_lang['mi_n']='n';
$ec_lang['mi_is_bank']='R<sub>h</sub>, Q<br />ព្រំដែន<br />តំបន់<br />(ច្រាំង)';
$ec_lang['mi_tau']='ភាពកិន<br />បាត<br />τ';
$ec_lang['mi_t']='T';
$ec_lang['mi_pw']='P<sub>w</sub>';
$ec_lang['mi_a']='A';
$ec_lang['mi_rh']='R<sub>h</sub>';
$ec_lang['mi_n617']='n<br />ផ្សំ';
$ec_lang['mi_v617']='v';
$ec_lang['mi_fr617']='Fr';
$ec_lang['mi_hv617']='h<sub>v</sub>';
$ec_lang['mi_q617']='Q';
$ec_lang['mi_notes_1_term']='n ផ្សំ';
$ec_lang['mi_notes_1_def']='ម៉ាស៊ីនគណនានេះអនុវត្តតាមសៀវភៅណែនាំ HEC-RAS ក្នុងការគណនា n ផ្សំសម្រាប់តំបន់ ដោយប្រើវិធីសាស្ត្រ Chow 1959, ទំព័រ 136, សមីការ 6-17 (មិនមែន 6-18)។';


$ec_lang['mi_notes_2_term']='ស្រទាប់ថ្មការពារ';
$ec_lang['mi_notes_2_def']='ប្រើម៉ាស៊ីនគណនា Manning ប្រឡាយជ្រូងចតុកោណ ដើម្បីរចនាស្រទាប់ថ្មការពារ។ ម៉ាស៊ីនគណនានេះសមស្របជាងសម្រាប់ខណ្ឌធម្មជាតិ។';
// Manning Pipe Flow
$ec_lang['mpf_main_menu']='Manning ការហូរទឹកក្នុងបំពង់';
$ec_lang['mpf_main_title']='ម៉ាស៊ីនគណនា Manning ការហូរទឹកក្នុងបំពង់ ឥតគិតថ្លៃ';
$ec_lang['mpf_main_desc']='រូបមន្ត Manning ការហូរទឹកបំពង់ឯកសណ្ឋានជាមួយ ជម្រាល និងជម្រៅដែលបានកំណត់';
$ec_lang['mpf_pipe_diameter']='ប្រឡោះបំពង់, d<sub>0</sub>';
$ec_lang['mpf_manningRoughness']='ភាពក្រញ៉ោងម៉ាន់នីង, n';
$ec_lang['mpf_friction_slope']='<a target="_blank" href="../frictionslope.php">ជម្រាលកកិត, S<sub>f</sub></a><span class="ec-help" title="ជួនកាល ស្មើនឹងជម្រាលបំពង់។ តាមតំណភ្ជាប់សម្រាប់ការពន្យល់ (ជាភាសាអង់គ្លេសតែប៉ុណ្ណោះ)។"><span class="ec-tip">?</span></span>';
$ec_lang['mpf_depth_ratio']='សមាមាត្រជម្រៅហូរ, y/d<sub>0</sub>';
$ec_lang['mpf_flow']='លំហូរ, Q';
$ec_lang['mpf_flow_tip']='លំហូរ និងជម្រៅត្រូវបានគណនាសម្រាប់បំពង់វែងគ្មានទីបញ្ចប់។ ដើម្បីទាញលំហូរនេះចូលទៅក្នុងបំពង់ ប្រហែលជាត្រូវការជម្រៅទឹកខាងលើខ្ពស់ជាងនេះ។ សូមមើលចំណាំខាងក្រោមសម្រាប់ព័ត៌មានលម្អិត និងវីដេអូបង្រៀន។';
$ec_lang['mpf_velocity']='ល្បឿន, v';
$ec_lang['mpf_velocity_head']='<span class="ec-help" title="ថាមពលស៊ីនេទិចជាកម្ពស់ជួរឈរទឹក, v²/2g">ក្បាលទឹកល្បឿន, h<sub>v</sub> <span class="ec-tip">?</span></span>';
$ec_lang['mpf_flow_area']='ផ្ទៃហូរ, A';
$ec_lang['mpf_pipe_area']='ផ្ទៃបំពង់, A<sub>0</sub>';
$ec_lang['mpf_area_ratio']='សមាមាត្រផ្ទៃ, A/A<sub>0</sub>';
$ec_lang['mpf_wetted_perimeter']='បរិវេណសើម, P<sub>w</sub>';
$ec_lang['mpf_hydraulic_radius']='កាំធារ, R<sub>h</sub>';
$ec_lang['mpf_top_width']='ទទឹងខាងលើ, T';
$ec_lang['mpf_froude_number']='លេខ Froude, Fr';
$ec_lang['mpf_shear_stress']='តានតឹងកាត់មធ្យម, τ';
$ec_lang['mpf_full_flow']='ហូរពេញ, Q<sub>0</sub>';
$ec_lang['mpf_full_flow_ratio']='សមាមាត្រទៅនឹងហូរពេញ, Q/Q<sub>0</sub>';
$ec_lang['mpf_note_1']='<dl><dt>នេះជាការហូរ និងជម្រៅនៅខាងក្នុងបំពង់ <em>វែងឥតកំណត់</em>។</dt><dd>ការទទួលទឹកចូលបំពង់អាចត្រូវការជម្រៅទឹកខាងលើខ្ពស់ជាងច្រើន។ បន្ថែមយ៉ាងហោចណាស់ 1.5 ដងក្បាលទឹកល្បឿន ដើម្បីទទួលបានជម្រៅទឹកខាងលើ ឬ <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">មើលការណែនាំ 2 នាទីរបស់ខ្ញុំ</a> សម្រាប់ការគណនាទឹកខាងលើ culvert ស្ដង់ដារ ដោយប្រើ <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a> ដែលជាកម្មវិធីគណនា culvert ឥតគិតថ្លៃ ពីរដ្ឋបាលផ្លូវហាយវេសហព័ន្ធសហរដ្ឋអាមេរិក។</dd>';
$ec_lang['mpf_sewer_ref']='<dl><dt>តើអ្នកកំពុងរចនាបំពង់លូទឹកកខ្វក់ (sanitary sewer)?</dt><dd>សូមមើល <a target="_blank" href="/sewslope.php">តារាងជម្រាលអប្បបរមាបំពង់លូ</a> សម្រាប់បំពង់ទំហំ 4 ដល់ 96 អ៊ិន្ឈ៍ (100 ដល់ 2400 mm) ដែលបានផ្ដល់ជា m/m, mm/m និងភាគរយ ព្រមទាំង <a target="_blank" href="/peakfact.php">ការសិក្សាអំពីមេគុណកំពូល (peaking factors) សម្រាប់លំហូរទាបខ្លាំង</a>។ ឯកសារយោងទាំងពីរនេះមានតែជាភាសាអង់គ្លេសប៉ុណ្ណោះ។</dd></dl>';
$ec_lang['mpf_solver_enter_positive_q']='សូមបញ្ចូល Q គោលដៅជាចំនួនវិជ្ជមាន។';
$ec_lang['mpf_solver_no_solution']='គ្មានដំណោះស្រាយ៖ Q លើសសមត្ថភាពបំពង់នៅ y/d0 = 93.8% (Qmax = {qmax} គិតជាឯកតាដែលបានជ្រើសរើស)។';
$ec_lang['mpf_solve_btn']='ដោះស្រាយ';
$ec_lang['mpf_solve_for_flow']='សម្រាប់លំហូរ, Q =';
// Manning Pipe Head Loss. See mpf_ for missing text.
$ec_lang['mphl_main_menu']='Manning ការបាត់បង់ក្បាលទឹកក្នុងបំពង់';
$ec_lang['mphl_main_title']='ម៉ាស៊ីនគណនា Manning ការបាត់បង់ក្បាលទឹកក្នុងបំពង់ ឥតគិតថ្លៃ';
$ec_lang['mphl_main_desc']='រូបមន្ត Manning ការបាត់បង់ក្បាលទឹក ជាមួយការហូរពេញ';
$ec_lang['mphl_pipe_length']='ប្រវែង, L';
$ec_lang['mphl_area']='ផ្ទៃ, A';
$ec_lang['mphl_total_junction_k']='មេគុណការបាត់បង់មូលដ្ឋាន, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_short']='មេគុណការបាត់បង់, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_tip']='ការបាត់បង់មូលដ្ឋាន (ការបាត់បង់ក្នុងតំបន់) មេគុណ, km។ ការបាត់បង់ទាំងនេះកើតឡើងនៅចំណុចតភ្ជាប់បំពង់ ច្រកចូល ច្រកចេញ ចំណុចបត់ និងសន្ទះបិទបើក — ពាក្យអង់គ្លេស "minor" (មានន័យត្រង់ថា តូច) ត្រូវបានប្រើតាមទម្លាប់ ប៉ុន្តែអាចធ្វើឲ្យយល់ច្រឡំ ព្រោះនៅក្នុងបំពង់ខ្លី ការបាត់បង់ទាំងនេះអាចស្មើ ឬច្រើនជាងការបាត់បង់ដោយកកិត។ តម្លៃ k ធម្មតា: ច្រកចូលមុតស្រួច 0.5, ចំណុចបត់ 45° នីមួយៗ 0.2–0.3, សន្ទះទ្វារ (បើកពេញ) 0.1, សន្ទះមេអំបៅ 0.2, ច្រកចេញ (ទៅអាងស្តុក ឬបរិយាកាស) 1.0។ បូកសរុបគ្រឿងបំពាក់ទាំងអស់ ដើម្បីទទួលបាន km សរុប។ លំនាំដើម 2.0 សន្មតថាមានច្រកចូលមួយ ច្រកចេញមួយ និងចំណុចបត់ 45° ពីរ។';
$ec_lang['mphl_friction_slope']='ជម្រាលកកិត';
$ec_lang['mphl_friction_loss']='ការបាត់បង់ដោយកកិត, h<sub>f</sub>';
$ec_lang['mphl_junction_loss']='ការបាត់បង់មូលដ្ឋាន, h<sub>m</sub>';
$ec_lang['mphl_total_loss']='ការបាត់បង់សរុប, h<sub>L</sub>';
$ec_lang['mphl_egl_1']='EGL ចំហៀងក្រោម';
$ec_lang['mphl_egl_2']='EGL ចំហៀងលើ';
$ec_lang['mphl_hgl_egl_tip']='លទ្ធផលនេះអាចមិនត្រឹមត្រូវ ក្នុងករណីបំពង់ឡើងខ្ពស់លើសខ្សែក្បាលទឹកធារាសាស្ត្រ។';
$ec_lang['mphl_note_1']='<dl><dt>ម៉ាស៊ីនគណនានេះមិនធ្វើគំរូទម្រង់បំពង់រវាងចុងទាំងពីរទេ។</dt><dd>ប្រសិនបើ HGL ធ្លាក់ចុះក្រោមផ្នែកខាងលើនៃបំពង់ត្រង់ចំណុចណាមួយ ការគណនានេះអាចមិនត្រឹមត្រូវ។</dd><dt>សម្រាប់លក្ខខណ្ឌចំហ (culvert) ចាំបាច់ត្រូវពិនិត្យលក្ខខណ្ឌត្រួតពិនិត្យធាតុចូល។</dt><dd>1. HGL ខាងលើ មិនអាចទាបជាងកម្ពស់ហូរជម្រៅធម្មតា ខាងលើ (ឬទាបជាងបំពង់!)។</dd><dd>2. ទឹកខាងលើ culvert ត្រូវបានតំណាងប្រសើរជាងដោយ EGL ខាងលើ ជាជាង HGL ខាងលើ។</dd><dd>3. មើល <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">ការណែនាំ 2 នាទីរបស់ខ្ញុំ</a> សម្រាប់ការគណនាទឹកខាងលើ culvert ស្ដង់ដារ ដោយប្រើ <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a> ដែលជាកម្មវិធីគណនា culvert ឥតគិតថ្លៃ ពីរដ្ឋបាលផ្លូវហាយវេសហព័ន្ធសហរដ្ឋអាមេរិក។</dd><dd>4. ទំព័រនេះដោះស្រាយតែករណីត្រួតពិនិត្យផ្នែកចេញ (outlet control) ប៉ុណ្ណោះ គឺករណីបំពង់ហូរពេញ ដែលលក្ខខណ្ឌនៅខាងក្រោមជាអ្នកកំណត់ទឹកខាងលើ។ ការរចនា culvert គឺជាការសម្រេចថាតើត្រួតពិនិត្យផ្នែកចូល (inlet control) ឬត្រួតពិនិត្យផ្នែកចេញ (outlet control) ជាអ្នកគ្រប់គ្រង ដូច្នេះប្រើ HY-8 រាល់ពេលដែលអាចជាករណីណាមួយក្នុងចំណោមទាំងពីរ។</dd></dl>';
// Manning Trapezoid. See mpf_ for missing text.
$ec_lang['mtc_menu']='Manning ប្រឡាយជ្រូងចតុកោណ';
$ec_lang['mtc_main_title']='ម៉ាស៊ីនគណនា Manning ប្រឡាយជ្រូងចតុកោណ ឥតគិតថ្លៃ';
$ec_lang['mtc_main_desc']='រូបមន្ត Manning សម្រាប់លំហូរឯកសណ្ឋានក្នុងប្រឡាយជ្រូងចតុកោណ តាមជម្រាល និងជម្រៅដែលបានកំណត់';
$ec_lang['mtc_bottom_width']='ទទឹងខាងក្រោម, b';
$ec_lang['mtc_side_slope_1']='ជម្រាលចំហៀង 1, z<sub>1</sub> (ផ្ដេក/បញ្ឈរ)';
$ec_lang['mtc_side_slope_2']='ជម្រាលចំហៀង 2, z<sub>2</sub> (ផ្ដេក/បញ្ឈរ)';
$ec_lang['mtc_channel_slope']='ជម្រាលប្រឡាយ, S';
$ec_lang['mtc_flow_depth']='ជម្រៅហូរ, y';
$ec_lang['mtc_bend_angle']='<a target="_blank" href="riprap-bend-angle.png">មុំបត់, β</a><span class="ec-help" title="សម្រាប់ការកំណត់ទំហំថ្មការពារ។ តាមតំណភ្ជាប់សម្រាប់គំនូសតាង។"><span class="ec-tip">?</span></span>';
$ec_lang['mtc_sgrock']='<span class="ec-help" title="ដង់ស៊ីតេធៀបនឹងទឹក។ ជាធម្មតា ≈ 2.65 សម្រាប់ថ្មកិន។">ទម្ងន់ជាក់លាក់ថ្ម, sg <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_in']='ទំហំថ្មរចនា, D<sub>50</sub>';
$ec_lang['mtc_n_strickler']='n ពីទំហំថ្មរចនា (វិធីសាស្ត្រ Strickler)';
// Edited by TGH 2026-09-07
$ec_lang['mtc_n_blodgett']='n ពីទំហំថ្មរចនា (វិធីសាស្ត្រ Blodgett)';
$ec_lang['mtc_n_bathurst']='n ពីទំហំថ្មរចនា (វិធីសាស្ត្រ Bathurst)';
$ec_lang['mtc_n_pi']='n ពីទំហំថ្មរចនា (P&I, វិធីសាស្ត្រ Phillips & Ingersoll)';
$ec_lang['mtc_blodgett_v_bathurst']='Blodgett ទល់នឹង Bathurst';
$ec_lang['mtc_pi_range_check']='ការត្រួតពិនិត្យដែនកំណត់ P&I';
$ec_lang['mtc_pi_ok']='d50 ស្ថិតក្នុងដែនកំណត់ P&I';
$ec_lang['mtc_pi_ok_tip']='0.28–0.36 ហ្វីត (Phillips & Ingersoll, 1998)';
$ec_lang['mtc_not_applicable']='មិនអនុវត្ត';
$ec_lang['mtc_pi_out_of_range']='ក្រៅដែនកំណត់';
$ec_lang['mtc_pi_tip']='កំពុងប៉ាន់ស្មានលើសពីដែនទិន្នន័យ 0.28–0.36 ហ្វីត ដែលសមីការនេះបានមកពី — សូមចាត់ទុកជាការត្រួតពិនិត្យប្រហាក់ប្រហែល មិនមែនជាមូលដ្ឋានរចនាឡើយ';
$ec_lang['mtc_d50_bottom']='<span class="ec-help" title="តាមលោក Isbash (1936) និង Maricopa County រដ្ឋ Arizona សហរដ្ឋអាមេរិក។">ទំហំថ្មខ្ចាញ់ខាងក្រោមដែលត្រូវការ, D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z1']='<span class="ec-help" title="តាមលោក Isbash (1936) និង Maricopa County រដ្ឋ Arizona សហរដ្ឋអាមេរិក។">ទំហំថ្មខ្ចាញ់ជម្រាលចំហៀង 1 ដែលត្រូវការ, D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z2']='<span class="ec-help" title="តាមលោក Isbash (1936) និង Maricopa County រដ្ឋ Arizona សហរដ្ឋអាមេរិក។">ទំហំថ្មខ្ចាញ់ជម្រាលចំហៀង 2 ដែលត្រូវការ, D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
// Edited by TGH 2026-09-07
$ec_lang['mtc_d50_mra']='<span class="ec-help" title="តាមលោក Maynord, Ruff, and Abt (1989)។ នៅចំណុចបត់ ថ្មត្រូវបានកំណត់ទំហំសម្រាប់ល្បឿននៅចំណុចបត់ស្មើនឹង 4/3 នៃល្បឿនមធ្យម តាម California Division of Highways (1970); ចំណែកតម្លៃ 1.5 ផ្ទាល់ខ្លួនរបស់ Maynord អនុវត្តចំពោះប្រឡាយធម្មជាតិ។">ទំហំថ្មខ្ចាញ់ដែលត្រូវការ, D<sub>50</sub> (Maynord, Ruff, and Abt 1989) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_searcy']='ទំហំថ្មខ្ចាញ់ដែលត្រូវការ, D<sub>50</sub> (Searcy 1967)';
$ec_lang['mtc_vel_ok']='ល្បឿនសមស្របសម្រាប់សន្មតការហូរឯកសណ្ឋាន។';
$ec_lang['mtc_vel_low']='ល្បឿនទាប បង្កហានិភ័យឲ្យមានការស្រកកកនៃដីល្បាប់។';
$ec_lang['mtc_vel_high']='ល្បឿនខ្ពស់ ហើយអាចមិនសមហេតុផល។ សូមពិនិត្យការហូរច្រោះនៃស្រទាប់ការពារប្រឡាយ ជម្រៅបន្ថែមនៅកន្លែងបត់ និងការបាត់បង់ថាមពលនៅតំបន់ពង្រីក ឬកន្លែងស្ទះ។';
$ec_lang['mtc_iteration_tip']='ជ្រើសរើសជម្រើសភាពក្រញ៉ោង (ណែនាំ B/B សម្រាប់ Blodgett–Bathurst) និងជម្រើសទំហំថ្ម (ណែនាំ Isbash) ដើម្បីធ្វើម្ដងទៀតដោយស្វ័យប្រវត្តិរហូតដល់បានទំហំថ្មឯកសណ្ឋានសម្រាប់លំហូរគោលដៅរបស់អ្នក។ សូមមើលកំណត់ចំណាំខាងក្រោមសម្រាប់វិធីសាស្ត្រពេញលេញ។ ដើម្បីរំលងការធ្វើម្ដងទៀត សូមបញ្ចូលតម្លៃភាពក្រញ៉ោងផ្ទាល់ខ្លួន (សូមមើលតំណភ្ជាប់សម្រាប់ការណែនាំ) ហើយមិនអើពើនឹងទំហំថ្ម។';
$ec_lang['mtc_note_1']='<dl><dt>ការធ្វើម្ដងទៀតដោយស្វ័យប្រវត្តិនៃការរចនាទំហំថ្ម និងភាពក្រញ៉ោង</dt><dd>ជ្រើសរើសជម្រើសភាពក្រញ៉ោង (ណែនាំ B/B សម្រាប់ Blodgett–Bathurst) និងជម្រើសទំហំថ្មរចនា (ណែនាំ Isbash)។ កែសម្រួលជម្រៅ និងកត្តាសុវត្ថិភាពទំហំថ្ម ដើម្បីទទួលបានលំហូរគោលដៅជាមួយទំហំថ្មឯកសណ្ឋាន។ រាល់ពេលអ្នកផ្លាស់ប្ដូរតម្លៃបញ្ចូលណាមួយ ម៉ាស៊ីនគណនានឹងធ្វើជំហានទាំងនេះម្ដងទៀត៖ 1. ភាពក្រញ៉ោងត្រូវបានគណនាពីទំហំថ្មរចនា។ 2. តម្លៃភាពក្រញ៉ោងពីវិធីសាស្ត្រដែលអ្នកបានជ្រើសរើសត្រូវបានចម្លងទៅក្នុងតម្លៃភាពក្រញ៉ោងបញ្ចូល។ 3. លំហូរប្រឡាយ និងទំហំថ្មដែលត្រូវការត្រូវបានគណនា។ 4. ទំហំថ្មរចនាត្រូវបានកែសម្រួល។ 5. ជំហានទាំងនេះត្រូវបានធ្វើម្ដងទៀតរហូតដល់កំហុសនៃទំហំថ្មរចនាមានតម្លៃតូចណាស់។</dd><dt>ម៉ាស៊ីនគណនាមូលដ្ឋាន (គ្មានការធ្វើម្ដងទៀត)</dt><dd>បញ្ចូលតម្លៃភាពក្រញ៉ោងដែលអ្នកចង់បាន។ មិនអើពើនឹងតំបន់បញ្ចូលទំហំថ្មរចនា។</dd></dl>';
$ec_lang['mtc_note_2_term']='ការពិនិត្យល្បឿន';
$ec_lang['mtc_note_2_def']='ល្បឿនខ្ពស់បង្ហាញថាមានការធ្លាក់កម្ពស់ដ៏ធំដែលបង្កើតថាមពលជាក់លាក់ខ្ពស់បែបនេះ។ ថាមពលនោះអាចបាត់បង់យ៉ាងឆាប់រហ័សនៅតំបន់ពង្រីក ការបត់ ឬការស្ទះ។ សូមផ្ទៀងផ្ទាត់ថាតើនេះសមហេតុផលសម្រាប់ទីតាំងនេះ។';
$ec_lang['mtc_solver_no_solution']='រកមិនឃើញដំណោះស្រាយសម្រាប់ Q ដែលបានផ្ដល់ ជាមួយនឹងធាតុចូលប្រឡាយទាំងនេះ។';
// Weir Flow Simple
$ec_lang['ws_main_menu']='ការហូរស្ទីងសាមញ្ញ';
$ec_lang['ws_main_title']='ម៉ាស៊ីនគណនាការហូរស្ទីងកំពូលទទឹងសាមញ្ញតាមអនឡាញ ឥតគិតថ្លៃ';
$ec_lang['ws_main_desc']='ម៉ាស៊ីនគណនាការហូរស្ទីងកំពូលទទឹងសាមញ្ញ';
$ec_lang['ws_weirLength']='ប្រវែងស្ទីង, L';
$ec_lang['ws_headWaterHeight']='<span class="ec-help" title="ថាមពលក្នុងមួយឯកតាទម្ងន់ទឹក — កម្ពស់ជួរឈរទឹក មិនមែនសម្ពាធទេ">ក្បាលទឹក, h <span class="ec-tip">?</span></span>';
$ec_lang['ws_weirCoefficient']='មេគុណស្ទីង, C<sub>w</sub>';
$ec_lang['ws_notes_heading']='កំណត់ចំណាំ';
$ec_lang['ws_notes_we_term']='សមីការស្ទីង';
// Weir Flow Irregular. See ws_ for missing text.
$ec_lang['wi_menu']='ការហូរស្ទីងកំពូលមិនទៀងទាត់';
$ec_lang['wi_main_title']='ម៉ាស៊ីនគណនាការហូរស្ទីងតាមអនឡាញ ឥតគិតថ្លៃ — ចែកជាចម្រៀក ជម្រៅប្រែប្រួល និងកំពូលមិនទៀងទាត់';
$ec_lang['wi_main_desc']='ម៉ាស៊ីនគណនាការហូរស្ទីងកំពូលមិនទៀងទាត់';
$ec_lang['wi_weirPoints']='ចំណុចស្ទីង';
$ec_lang['wi_pondingHeight']='កម្ពស់ទឹកជាំ';
$ec_lang['wi_incrementalFlow']='លំហូរជាដំណាក់កាល';
$ec_lang['wi_cumulativeFlow']='លំហូរសរុប';
$ec_lang['wi_notes_we_def']='q = ប្រសិនបើ (ចម្ងាយ = 0) នោះ 0 បើមិនដូច្នេះទេ ប្រសិនបើ (ជម្រាល=0) នោះ cw*ចម្ងាយ*d<sub>0</sub><sup>1.5</sup> បើមិនដូច្នេះទេ cw/(2.5*ជម្រាល) * (d<sub>0</sub><sup>2.5</sup> - d<sub>1</sub><sup>2.5</sup>) ដែល d<sub>1</sub> និង d<sub>0</sub> តែងតែវិជ្ជមាន ឬ សូន្យ';
// Orifice Flow
$ec_lang['or_main_menu']='ការហូរប្រហោង';
$ec_lang['or_main_title']='ម៉ាស៊ីនគណនាការហូរប្រហោងតាមអនឡាញ ឥតគិតថ្លៃ';
$ec_lang['or_main_desc']='ការហូរប្រហោង — សេរី ឬ ជ្រុក';
$ec_lang['or_shape_circular']='មូល';
$ec_lang['or_shape_rectangular']='ចតុកោណ';
$ec_lang['or_diameter']='<span class="ec-help" title="អង្កត់ផ្ចិតសម្រាប់រន្ធមូល; កម្ពស់សម្រាប់រន្ធចតុកោណ">អង្កត់ផ្ចិត ឬ កម្ពស់, D <span class="ec-tip">?</span></span>';
$ec_lang['or_width']='<span class="ec-help" title="សម្រាប់រន្ធចតុកោណប៉ុណ្ណោះ">ទទឹង, W <span class="ec-tip">?</span></span>';
$ec_lang['or_invert']='<span class="ec-help" title="បាតនៃរន្ធ">កម្ពស់បាតរន្ធ <span class="ec-tip">?</span></span>';
$ec_lang['or_hwe']='កម្ពស់ទឹកខាងលើ';
$ec_lang['or_twe']='កម្ពស់ទឹកខាងក្រោម';
$ec_lang['or_cd']='មេគុណលំហូរ, C<sub>d</sub>';
$ec_lang['or_centroid_elev']='កម្ពស់ចំណុចកណ្ដាល';
$ec_lang['or_head']='<span class="ec-help" title="ថាមពលក្នុងមួយឯកតាទម្ងន់ទឹក — កម្ពស់ជួរឈរទឹក មិនមែនសម្ពាធទេ">ក្បាលទឹកប្រសិទ្ធិ, h <span class="ec-tip">?</span></span>';
$ec_lang['or_area']='ផ្ទៃរន្ធ, A';
$ec_lang['or_regime']='ការពិនិត្យរបបហូរប្រហោង';
$ec_lang['or_regime_valid']='ហូរចេញសេរី';
$ec_lang['or_regime_submerged']='ប្រហោងជ្រុក';
$ec_lang['or_regime_submerged_tip']='កម្ពស់ទឹកខាងក្រោមនៅលើចំណុចកណ្ដាល — របបហូរប្រហោងនៅតែត្រឹមត្រូវ';
$ec_lang['or_regime_warn']='ក្រៅរបបហូរប្រហោង';
$ec_lang['or_regime_warn_tip']='កម្ពស់ទឹកខាងលើនៅក្រោមកំពូល';
$ec_lang['or_regime_twe_above_hwe']='ពិនិត្យទិន្នន័យបញ្ចូល';
$ec_lang['or_regime_twe_above_hwe_tip']='កម្ពស់ទឹកខាងក្រោម (TWE) នៅលើកម្ពស់ទឹកខាងលើ (HWE)';
$ec_lang['or_notes_1_term']='សមីការប្រហោង';
$ec_lang['or_notes_1_def']='Q = C<sub>d</sub> × A × √(2gh)។ សម្រាប់ការហូរចេញសេរី: h = HWE − ចំណុចកណ្ដាល។ សម្រាប់ការហូរជ្រុក (TWE លើបាតរន្ធ): h = HWE − TWE។';
$ec_lang['or_notes_2_term']='របបហូរប្រហោង';
$ec_lang['or_notes_2_def']='សមីការការហូរប្រហោងអនុវត្តនៅពេលផ្ទៃទឹកខាងលើស្ថិតនៅលើកំពូល (ខាងលើ) នៃរន្ធ។ នៅពេលទឹកខាងលើនៅក្រោមកំពូល សូមប្រើសមីការស្ទីងជំនួសវិញ។';
$ec_lang['or_notes_3_term']='មេគុណលំហូរ';
$ec_lang['or_notes_3_def']='C<sub>d</sub> ស្ថិតក្នុងចន្លោះប្រហែល 0.60–0.65 សម្រាប់ប្រហោងគែមមុត។ ធាតុចូលមូល ឬបញ្ច្រាស (re-entrant) ប្រើតម្លៃខុសគ្នា។ សូមមើល <a target="_blank" href="https://www.engineeringtoolbox.com/orifice-nozzle-venturi-d_590.html">Engineering Toolbox</a> ឬ HEC-RAS Hydraulic Reference Manual សម្រាប់ការណែនាំបន្ថែម។';
$ec_lang['or_notes_4_term']='ការជ្រុក';
$ec_lang['or_notes_4_def']='នៅពេល TWE ស្ថិតនៅលើបាតរន្ធ ម៉ាស៊ីនគណនានេះនឹងអនុវត្តសមីការប្រហោងជ្រុកដោយស្វ័យប្រវត្តិ ដោយប្រើ h = HWE − TWE។ នៅពេល TWE ស្ថិតនៅ ឬ ក្រោមបាតរន្ធ ការហូរចេញសេរីត្រូវបានសន្មត និង h = HWE − ចំណុចកណ្ដាល។';
// Micro-Hydro Power
$ec_lang['mhp_main_menu']='ថាមពលវារីអគ្គិសនីខ្នាតតូច';
$ec_lang['mhp_main_title']='ម៉ាស៊ីនគណនាថាមពលវារីអគ្គិសនីខ្នាតតូចលើអនឡាញ ឥតគិតថ្លៃ';
$ec_lang['mhp_main_desc']='ម៉ាស៊ីនគណនាផលិតថាមពលវារីអគ្គិសនីខ្នាតតូច ថាមពលទឹករត់';
$ec_lang['mhp_gross_head']='ក្បាលទឹកសរុប, H<sub>gross</sub>';
$ec_lang['mhp_diameter']='<span class="ec-help" title="អង្កត់ផ្ចិតបំពង់សម្ពាធ (បំពង់ផ្គត់ផ្គង់)">អង្កត់ផ្ចិតបំពង់សម្ពាធ, D <span class="ec-tip">?</span></span>';
$ec_lang['mhp_efficiency']='ប្រសិទ្ធភាពរោងចក្រ, η (0–1)';
$ec_lang['mhp_vel_check']='ការត្រួតពិនិត្យល្បឿន';
$ec_lang['mhp_hl_check']='ការត្រួតពិនិត្យការបាត់បង់ក្បាលទឹក';
$ec_lang['mhp_hnet']='ក្បាលទឹកសុទ្ធ, H<sub>net</sub>';
$ec_lang['mhp_power']='ថាមពលផ្តល់ចេញ, P';
$ec_lang['mhp_annual_kwh']='P ជាថាមពលប្រចាំឆ្នាំ';
$ec_lang['mhp_vel_low']='ល្បឿនទាប — ហានិភ័យនៃការស្រកកករបាតកករ និងការចូលខ្យល់ក្នុងទឹក។';
$ec_lang['mhp_vel_high']='ល្បឿនខ្ពស់ — ត្រួតពិនិត្យការបាត់បង់ដោយផ្លាស់ប្តូរផ្នែក ថាមពលដែលមាន និងហានិភ័យការទះទឹកក្នុងបំពង់ (water hammer)។';
$ec_lang['mhp_vel_ok_short']='ល្អ';
$ec_lang['mhp_vel_high_short']='ខ្ពស់';
$ec_lang['mhp_vel_low_short']='ទាប';
$ec_lang['mhp_vel_ok_tip']='ល្បឿននេះស្ថិតក្នុងចន្លោះមានប្រសិទ្ធភាពសម្រាប់ការរចនាបំពង់សម្ពាធ។';
$ec_lang['mhp_hl_ok_tip']='ការបាត់បង់ក្បាលទឹកក្រោម 10% នៃក្បាលទឹកសរុប។ ទំហំបំពង់នេះមានប្រសិទ្ធភាពសេដ្ឋកិច្ច។';
$ec_lang['mhp_hl_warn_tip']='ការបាត់បង់ក្បាលទឹកលើសពី 10% នៃក្បាលទឹកសរុប។ សូមពិចារណាប្រើបំពង់ធំជាងនេះ។';
$ec_lang['mhp_hl_bad_tip']='ការបាត់បង់ក្បាលទឹកលើសពី 20% នៃក្បាលទឹកសរុប។ សូមប្ដូរទំហំបំពង់។';
$ec_lang['mhp_notes_1_term']='ការបាត់បង់ក្បាលទឹក';
$ec_lang['mhp_notes_1_def']='ការបាត់បង់សរុបក្នុងបំពង់សម្ពាធ h<sub>L</sub> = h<sub>f</sub> + h<sub>m</sub>, ដែល h<sub>f</sub> = f(L/D)(v²/2g) ជាការបាត់បង់ដោយកកិតតាមរូបមន្ត Darcy-Weisbach ហើយ h<sub>m</sub> = k<sub>m</sub>·v²/2g គ្របដណ្ដប់ការបាត់បង់នៅច្រកចូល ការបត់ និងវ៉ាល់។ ក្បាលទឹកសុទ្ធ H<sub>net</sub> = H<sub>gross</sub> − h<sub>L</sub>។';
$ec_lang['mhp_notes_2_term']='ល្បឿន';
$ec_lang['mhp_notes_2_def']='ត្រួតពិនិត្យថាតើល្បឿនសមស្របតាមកម្ពស់ធ្លាក់ដែលមាន និងតម្លៃបំពង់។ ល្បឿនទាបពេកអាចបញ្ជាក់ថាបំពង់ធំពេក ចំណែកល្បឿនលឿនពេកអាចបង្កើនការបាត់បង់ដោយកកិត និងហានិភ័យនៃការទះទឹកក្នុងបំពង់ (water hammer)។';
$ec_lang['mhp_notes_3_term']='គោលដៅការបាត់បង់ក្បាលទឹក';
$ec_lang['mhp_notes_3_def']='ការបាត់បង់ក្នុងបំពង់ផ្គត់ផ្គង់ (Penstock) ក្រោម 10% នៃក្បាលទឹកសរុប ជាទូទៅមានប្រសិទ្ធភាពសេដ្ឋកិច្ចល្អ។ តុល្យភាពដ៏ល្អបំផុតរវាងតម្លៃបំពង់ និងថាមពលដែលបាត់បង់ ជាធម្មតាធ្លាក់ចន្លោះ 4–6% ក្នុងករណីអគ្គិសនីមានតម្លៃខ្ពស់។';
$ec_lang['mhp_notes_6_term']='ប្រសិទ្ធភាព';
$ec_lang['mhp_notes_6_def']='ប្រសិទ្ធភាពរោងចក្រធម្មតា η ស្ថិតចន្លោះ 0.70 ដល់ 0.85 សម្រាប់ទួរប៊ីនប្រភេទ Pelton និង cross-flow ដែលប្រើជាទូទៅក្នុងប្រព័ន្ធវារីអគ្គិសនីខ្នាតតូច។ ប្រើ 0.75 ជាការប៉ាន់ស្មានដំបូងបែបប្រុងប្រយ័ត្ន។';
$ec_lang['mhp_notes_7_term']='ថាមពលប្រចាំឆ្នាំ';
$ec_lang['mhp_notes_7_def']='ថាមពលប្រចាំឆ្នាំសន្មតថាមានប្រតិបត្តិការហូរពេញជានិច្ច (8760 ម៉ោង/ឆ្នាំ)។ ការផលិតជាក់ស្តែងនឹងទាបជាងនេះ ដោយសារការប្រែប្រួលលំហូរតាមរដូវ ការឈប់ថែទាំ និងកត្តាបន្ទុក (load factor)។';

// Orifice Drain Time
$ec_lang['odt_main_menu']='ស្រះ និងធុង — ពេលបង្ហូរទឹក';
$ec_lang['odt_main_title']='ម៉ាស៊ីនគណនាពេលបង្ហូរទឹកស្រះ អាង ឬ ធុងតាមអនឡាញ ឥតគិតថ្លៃ (ប្រហោង)';
$ec_lang['odt_main_desc']='ស្រះ អាង ឬ ធុង — ពេលបង្ហូរទឹកតាមច្រកចេញប្រហោង, វិធីសាស្ត្របរិមាណកោណ';
$ec_lang['odt_h1_elev']='កម្ពស់ផ្ទៃទឹកចាប់ផ្ដើម';
$ec_lang['odt_a1']='ផ្ទៃចាប់ផ្ដើម, A<sub>1</sub>';
$ec_lang['odt_h2_elev']='កម្ពស់ផ្ទៃទឹកចុងក្រោយ';
$ec_lang['odt_a0']='ផ្ទៃនៅកម្ពស់ប្រហោង, A<sub>0</sub>';
$ec_lang['odt_a_ending']='<span class="ec-help" title="គណនាដោយ interpolation ពីគំរូ conic នៅកម្ពស់ចុងក្រោយ">ផ្ទៃចុងក្រោយ, A<sub>2</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_h2_check']='ការពិនិត្យកម្ពស់ចុងក្រោយ';
$ec_lang['odt_h2_ok']='កម្ពស់ចុងក្រោយនៅលើកំពូលប្រហោង';
$ec_lang['odt_h2_warn']='កម្ពស់ចុងក្រោយស្ថិតនៅ ឬ ក្រោមកំពូលប្រហោង';
$ec_lang['odt_h2_warn_tip']='កំពូលប្រហោង = ចំណុចកណ្ដាល + D/2';
$ec_lang['odt_d']='<span class="ec-help" title="អង្កត់ផ្ចិត (ករណីមូល) ឬ កម្ពស់ (ករណីចតុកោណ)">ប្រហោង D <span class="ec-tip">?</span></span>';
$ec_lang['odt_w']='<span class="ec-help" title="សម្រាប់ចតុកោណប៉ុណ្ណោះ">ទទឹងប្រហោង, W <span class="ec-tip">?</span></span>';
$ec_lang['odt_t_sec']='ពេលបង្ហូរ (វ)';
$ec_lang['odt_t_min']='ពេលបង្ហូរ (នាទី)';
$ec_lang['odt_t_hr']='ពេលបង្ហូរ (ម៉ោង)';
$ec_lang['odt_t_day']='ពេលបង្ហូរ (ថ្ងៃ)';
$ec_lang['odt_notes_1_term']='រូបមន្ត';
$ec_lang['odt_notes_1_def']='t = √H<sub>1</sub> / (C<sub>d</sub> A<sub>or</sub> √(2g)) × (2A<sub>x</sub>/5 + 8√(A<sub>x</sub>A<sub>0</sub>)/15 + 16A<sub>0</sub>/15) ផ្តល់ពេលបង្ហូរពីក្បាលទឹក H ទៅប្រហោង។ ពេលបង្ហូរ = t(H<sub>1</sub>,A<sub>1</sub>,A<sub>0</sub>) − t(H<sub>2</sub>,A<sub>2</sub>,A<sub>0</sub>), ដែល H<sub>1</sub> = កម្ពស់ចាប់ផ្ដើម − កម្ពស់ប្រហោង, H<sub>2</sub> = កម្ពស់ចុងក្រោយ − កម្ពស់ប្រហោង។';
$ec_lang['odt_notes_2_term']='វិធីសាស្ត្រ';
$ec_lang['odt_notes_2_def']='វិធីសាស្ត្រ conic volume ចាត់ទុកស្រះ ឬ អាង ជាផ្នែក conic រវាងផ្ទៃដំបូង A<sub>1</sub> នៅផ្ទៃទឹកដំបូង និងផ្ទៃ A<sub>0</sub> នៅកម្ពស់ចំណុចកណ្ដាលប្រហោង។ A<sub>2</sub> ជាផ្ទៃស្រះនៅកម្ពស់ចុងក្រោយ ត្រូវបានគណនាដោយ interpolation ពី A<sub>1</sub> និង A<sub>0</sub> ដោយប្រើគំរូ conic section។ ពេលបង្ហូរពីកម្ពស់ដំបូងដល់កម្ពស់ចុងក្រោយ ស្មើនឹងពេលបង្ហូរសរុបពី H<sub>1</sub> ដល់ប្រហោង ដកពេលបង្ហូរនៅសល់ពី H<sub>2</sub> ដល់ប្រហោង។';
$ec_lang['odt_h1']='<span class="ec-help" title="កម្ពស់ផ្ទៃទឹកចាប់ផ្ដើម ដក កម្ពស់ចំណុចកណ្ដាលប្រហោង">ក្បាលទឹកចាប់ផ្ដើម, H<sub>1</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_q_max']='លំហូរអតិបរមា, Q<sub>max</sub>';
$ec_lang['odt_vol']='បរិមាណដែលបានបង្ហូរ';
$ec_lang['odt_sketch_start']='ចាប់ផ្ដើម';
$ec_lang['odt_sketch_end']='ចប់';
// Contact us.

// Irrigation
// Drip / Sprinkler Application Rate
$ec_lang['ip_se']='គម្លាតរវាងក្បាលបញ្ចេញទឹក, S<sub>e</sub>';
$ec_lang['ip_sl']='គម្លាតរវាងបំពង់រង, S<sub>l</sub>';
$ec_lang['ip_n_e']='ចំនួនក្បាលបញ្ចេញទឹកក្នុងបំពង់រងមួយ, n<sub>e</sub>';
$ec_lang['ip_n_l']='ចំនួនបំពង់រងក្នុងតំបន់មួយ, n<sub>l</sub>';
$ec_lang['ip_d']='ជម្រៅដាក់ទឹកគោលដៅ, d';
$ec_lang['ip_a_e']='ផ្ទៃដីក្នុងក្បាលបញ្ចេញទឹកមួយ, A<sub>e</sub>';
$ec_lang['ip_pr']='អត្រាដាក់ទឹក, PR';
$ec_lang['ip_q_lat']='លំហូរក្នុងបំពង់រងមួយ, Q<sub>lat</sub>';
$ec_lang['ip_q_sys']='លំហូរតំបន់, Q<sub>zone</sub>';
$ec_lang['ip_t_run']='ពេលដំណើរការ (ម៉ោង)';
// Canal Seepage / Conveyance Efficiency. Prefix cs_.
$ec_lang['cs_main_menu']='ការជ្រាបទឹកប្រឡាយ';
$ec_lang['cs_main_title']='ម៉ាស៊ីនគណនាការជ្រាបទឹកប្រឡាយ និងប្រសិទ្ធភាពដឹកជញ្ជូនឥតគិតថ្លៃតាមអ៊ីនធឺណិត';
$ec_lang['cs_main_desc']='ការបាត់បង់ដោយការជ្រាបទឹកប្រឡាយ និងប្រសិទ្ធភាពដឹកជញ្ជូន — វិធីសាស្ត្រលំហូរចូល-ចេញ';
$ec_lang['cs_Q_in']='លំហូរចូល, Q<sub>in</sub>';
$ec_lang['cs_Q_out']='លំហូរចេញ, Q<sub>out</sub>';
$ec_lang['cs_L']='ប្រវែងចម្រៀកប្រឡាយ, L';
$ec_lang['cs_Q_loss']='អត្រាការជ្រាបទឹក, Q<sub>loss</sub>';
$ec_lang['cs_loss_check']='ការត្រួតពិនិត្យការវាស់ស្ទង់';
$ec_lang['cs_pct_loss']='ប្រភាគនៃការជ្រាបទឹក';
$ec_lang['cs_Ec']='ប្រសិទ្ធភាពដឹកជញ្ជូន, E<sub>c</sub>';
$ec_lang['cs_Ec_check']='ការវាយតម្លៃប្រសិទ្ធភាព';
$ec_lang['cs_Vol_day']='បរិមាណជ្រាបទឹកប្រចាំថ្ងៃ';
$ec_lang['cs_Vol_year']='បរិមាណជ្រាបទឹកប្រចាំឆ្នាំ';
$ec_lang['cs_Q_loss_per_L']='អត្រាជ្រាបទឹកក្នុងមួយឯកតាប្រវែង, Q<sub>loss</sub>/L';
$ec_lang['cs_water_value']='តម្លៃទឹក';
$ec_lang['cs_lining_cost']='ថ្លៃស្រទាប់';
$ec_lang['cs_Ec_target']='<span class="ec-help" title="គោលដៅប្រសិទ្ធភាពដឹកជញ្ជូនក្រោយពេលធ្វើស្រទាប់; ប្រភាគ 0–1">គោលដៅស្រទាប់, E<sub>c,target</sub> <span class="ec-tip">?</span></span>';
$ec_lang['cs_lining_area']='ផ្ទៃស្រទាប់, L × P<sub>w</sub>';
$ec_lang['cs_annual_value_lost']='តម្លៃប្រចាំឆ្នាំដែលបាត់បង់';
$ec_lang['cs_annual_value_recovered']='តម្លៃប្រចាំឆ្នាំដែលទទួលបានមកវិញ';
$ec_lang['cs_lining_total_cost']='ថ្លៃស្រទាប់សរុប';
$ec_lang['cs_payback_years']='<span class="ec-help" title="ការសងវិញសាមញ្ញ = ថ្លៃស្រទាប់សរុប ÷ តម្លៃប្រចាំឆ្នាំដែលទទួលបានមកវិញ">រយៈពេលសងវិញ <span class="ec-tip">?</span></span>';
$ec_lang['cs_loss_positive']='Q<sub>in</sub> > Q<sub>out</sub> — រកឃើញការជ្រាបទឹក';
$ec_lang['cs_loss_zero']='Q<sub>in</sub> = Q<sub>out</sub> — គ្មានការជ្រាបទឹកអាចវាស់បាន';
$ec_lang['cs_loss_negative']='Q<sub>out</sub> > Q<sub>in</sub> — ពិនិត្យការវាស់ស្ទង់';
$ec_lang['cs_Ec_good']='ល្អ — E<sub>c</sub> ≥ 80%';
$ec_lang['cs_Ec_fair']='មធ្យម — E<sub>c</sub> 60–80%';
$ec_lang['cs_Ec_poor']='ខ្សោយ — E<sub>c</sub> < 60%';
$ec_lang['cs_notes_1_def']='វិធីសាស្ត្រលំហូរចូល-ចេញ ប៉ាន់ស្មានការជ្រាបទឹកដោយវាស់លំហូរនៅក្បាល និងចុងចម្រៀកប្រឡាយ: Q<sub>loss</sub> = Q<sub>in</sub> − Q<sub>out</sub>។ ប្រសិទ្ធភាពដឹកជញ្ជូន E<sub>c</sub> = Q<sub>out</sub> / Q<sub>in</sub>។ បរិមាណប្រចាំឆ្នាំសន្មតថាប្រតិបត្តិការហូរពេញជានិច្ច; ការជ្រាបទឹកជាក់ស្តែងទាបជាងនេះសម្រាប់ប្រឡាយប្រើតាមរដូវ ឬហូរមិនពេញ។';
$ec_lang['cs_notes_2_term']='ការវាយតម្លៃប្រសិទ្ធភាព';
$ec_lang['cs_notes_2_def']='ប្រឡាយដីធម្មតាគ្មានស្រទាប់ការពារ: E<sub>c</sub> = 60–80%។ ប្រឡាយដីដែលថែទាំបានល្អ: 75–85%។ ប្រឡាយស្រទាប់បេតុង: 90–98%។ ការជ្រាបទឹកលើសពី 30% នៃលំហូរចូល ជាទូទៅសមស្របនឹងវិនិយោគលើការធ្វើស្រទាប់ការពារ។ (USBR, FAO)';
$ec_lang['cs_notes_3_term']='ការត្រឡប់វិនិយោគស្រទាប់';
$ec_lang['cs_notes_3_def']='បញ្ចូលតម្លៃទឹក និងថ្លៃដើមស្រទាប់ជារូបិយប័ណ្ណណាមួយ ដោយប្រើឲ្យស្របគ្នា។ ផ្ទៃស្រទាប់ = ប្រវែងចម្រៀកប្រឡាយ × បរិវេណសើម — បរិវេណសើមនៃផ្នែកកាត់ខ្នាតប្រឡាយនៅជម្រៅលំហូរដែលបានវាស់ (ទទឹងបាត បូកនឹងជម្រាលសើមទាំងពីរចំហៀង)។ តម្លៃប្រចាំឆ្នាំដែលទទួលបានមកវិញសន្មតថាប្រឡាយដែលបានស្រទាប់សម្រេចបាននូវគោលដៅ E<sub>c</sub> ជាប់ជានិច្ច។ រយៈពេលសងវិញជាក់ស្តែងនឹងវែងជាងនេះ សម្រាប់ប្រឡាយប្រើតាមរដូវ ឬប្រសិនបើស្រទាប់មិនឈានដល់ប្រសិទ្ធភាពគោលដៅ។';
$ec_lang['cs_notes_4_def']='USBR <em>Water Measurement Manual</em>, ការបោះពុម្ពទី 3 (2001)។ FAO Irrigation and Drainage Paper 57 (1999)។';
// About
$ec_lang['about_main_menu']='អំពី';
$ec_lang['install_main_menu']='ដំឡើង';
$ec_lang['install_main_title']='ដំឡើង EngCalcs';
$ec_lang['install_main_desc']='បន្ថែមទៅឧបករណ៍របស់អ្នកសម្រាប់ប្រើដោយគ្មានអ៊ីនធឺណិត';
$ec_lang['install_intro']='EngCalcs គឺជាកម្មវិធីវេបទំនើប (Progressive Web App - PWA)។ នៅពេលដំឡើងរួច ម៉ាស៊ីនគណនាទាំងអស់អាចដំណើរការពេញលេញដោយគ្មានអ៊ីនធឺណិត — មិនចាំបាច់មានការតភ្ជាប់អ៊ីនធឺណិតទេ។';
$ec_lang['install_android_heading']='Android (Chrome)';
$ec_lang['install_android_steps_html']='<li>បើកទំព័រម៉ាស៊ីនគណនាណាមួយក្នុងកម្មវិធី Chrome។</li><li>ចុចប៊ូតុង <strong>⬇ ដំឡើង</strong> នៅលើរបារនាំផ្លូវខាងលើ ឬចុចម៉ឺនុយកម្មវិធីរុករក (⋮) ហើយជ្រើសរើស <strong>បន្ថែមទៅអេក្រង់ដើម</strong>។</li><li>ចុច <strong>ដំឡើង</strong> នៅក្នុងសារដែលបង្ហាញឡើង។</li><li>EngCalcs នឹងបង្ហាញនៅលើអេក្រង់ដើមរបស់អ្នក ហើយអាចដំណើរការដោយគ្មានអ៊ីនធឺណិត។</li>';
$ec_lang['install_now_btn']='⬇ ដំឡើងឥឡូវនេះ';
$ec_lang['install_prompt_unavailable']='សារដំឡើងមិនអាចប្រើបានទេ — សូមប្រើម៉ឺនុយកម្មវិធីរុករករបស់អ្នកជំនួសវិញ។';
$ec_lang['install_ios_heading']='iOS (Safari)';
$ec_lang['install_ios_steps_html']='<li>បើកទំព័រម៉ាស៊ីនគណនាណាមួយក្នុងកម្មវិធី Safari។</li><li>ចុចប៊ូតុង <strong>ចែករំលែក</strong> (រូបប្រអប់មានព្រួញចង្អុលឡើងលើ)។</li><li>រំកិលចុះក្រោម ហើយចុច <strong>បន្ថែមទៅអេក្រង់ដើម</strong>។</li><li>ចុច <strong>បន្ថែម</strong>។ EngCalcs នឹងបង្ហាញនៅលើអេក្រង់ដើមរបស់អ្នក។</li>';
$ec_lang['install_ios_note']='នៅលើ iOS ការដំឡើងតែងតែប្រើម៉ឺនុយចែករំលែក — គ្មានសារដំឡើងស្វ័យប្រវត្តិទេ។';
$ec_lang['install_desktop_heading']='កុំព្យូទ័រតុ (Chrome / Edge)';
// Edited by TGH 2026-09-07
$ec_lang['install_desktop_steps_html']='<li>បើកទំព័រម៉ាស៊ីនគណនាណាមួយ។</li><li>ចុច <strong>រូបតំណាងដំឡើង</strong> (⊕ ឬរូបតំណាងកុំព្យូទ័រ) នៅក្នុងរបារអាសយដ្ឋានរបស់កម្មវិធីរុករក ឬបើកម៉ឺនុយកម្មវិធីរុករក ហើយជ្រើសរើស <strong>ដំឡើង EngCalcs…</strong></li><li>ចុច <strong>ដំឡើង</strong>។ EngCalcs នឹងបើកជាបង្អួចកម្មវិធីដាច់ដោយឡែក។</li>';
$ec_lang['install_firefox_heading']='Firefox / កម្មវិធីរុករកផ្សេងទៀត';
$ec_lang['install_firefox_body']='ប្រសិនបើកម្មវិធីរុករកមិនផ្ដល់ជម្រើសដំឡើងទេ សូមប្រើម៉ាស៊ីនគណនាក្នុងកម្មវិធីរុករកដូចធម្មតា។ បន្ទាប់ពីការចូលមើលលើកដំបូង ទំព័រនានាត្រូវបានរក្សាទុកក្នុងឃ្លាំងសម្ងាត់ដោយស្វ័យប្រវត្តិសម្រាប់ការប្រើប្រាស់ក្រៅបណ្ដាញ។ Firefox លើកុំព្យូទ័រតុគឺជាករណីទូទៅ។';
$ec_lang['install_cached_heading']='អ្វីខ្លះត្រូវបានរក្សាទុកជាមុន';
$ec_lang['install_cached_body']='នៅពេលអ្នកដំឡើង EngCalcs ជាលើកដំបូង ទំព័រម៉ាស៊ីនគណនាទាំងអស់ និងឯកសារគាំទ្ររបស់វា (script, style) នឹងត្រូវបានរក្សាទុកនៅលើឧបករណ៍របស់អ្នកដោយស្វ័យប្រវត្តិ។ បន្ទាប់ពីនោះ អ្វីៗទាំងអស់នឹងដំណើរការដោយគ្មានការតភ្ជាប់អ៊ីនធឺណិត។ ជម្រើសភាសារបស់អ្នកនឹងត្រូវបានចងចាំពីការចូលមើលតាមអនឡាញចុងក្រោយរបស់អ្នក។';
$ec_lang['contact_main_menu']='ទំនាក់ទំនង';
$ec_lang['about_main_title']='អំពី HawsEDC ម៉ាស៊ីនគណនាវិស្វកម្ម';
$ec_lang['about_main_desc']='បេសកកម្ម កម្មវិធីសេរី និងការចូលរួម';
// Edited by TGH 2026-09-07
$ec_lang['about_body_html']='<h3>បេសកកម្ម</h3><p>ម៉ាស៊ីនគណនាវិស្វកម្ម HawsEDC ត្រូវបានផ្ដល់ជូនដោយឥតគិតថ្លៃតាមអ៊ីនធឺណិតតាំងពីឆ្នាំ 2010។ ពួកវាមានឡើងដើម្បីបម្រើដល់វិស្វករ និងកម្មករវាលទូទាំងពិភពលោក — ជាពិសេសសម្រាប់អ្នកដែលធ្វើការនៅក្នុងតំបន់ខ្វះខាតទឹក ធនធានមានកំណត់ ឬតំបន់ដែលខ្វះការបម្រើ។ ឧបករណ៍ទាំងនេះជាផ្នែកមួយនៃបេសកកម្មមនុស្សធម៌ទូលំទូលាយ: ប្រាប់មនុស្សគ្រប់រូបតាមវិធីដ៏ជាក់ស្ដែង និងមានប្រសិទ្ធភាពបំផុតថា <a target="_blank" href="https://tomsthird.blogspot.com/2026/10/why-engineering-calculator-needs-to.html">ពួកគេត្រូវបានស្រឡាញ់ និងឲ្យតម្លៃជារៀងរហូត ថាពួកគេមិនមានអ្វីត្រូវខ្លាចទេ ហើយថាពួកគេនឹងមិនបំផ្លាញអ្វីទាំងអស់ទេ</a>។</p><p>ម៉ាស៊ីនគណនាជាយានជំនិះ។ ទិសដៅគឺពិភពលោកមួយដែលគ្មានទុក្ខវេទនា។</p><h3>អាជ្ញាប័ណ្ណកម្មវិធីសេរី និងប្រភពបើកចំហ</h3><p>កូដទាំងអស់ត្រូវបានចេញផ្សាយក្រោម <a target="_blank" href="https://www.gnu.org/licenses/gpl-3.0.html">GNU General Public License v3.0 ឬក្រោយ</a> — សេរីក្នុងន័យសេរីភាព។ អ្នកអាចប្រើប្រាស់ សិក្សា កែប្រែ និងចែកចាយកូដឡើងវិញក្រោមលក្ខខណ្ឌដូចគ្នា។</p><p>គេហទំព័រដែលបម្រើកូដនេះ ត្រូវបានផ្ដល់ជូនដោយឥតគិតថ្លៃនៅថ្ងៃនេះ និងតាំងពីឆ្នាំ 2010។ ប្រសិនបើថ្ងៃណាមួយវាមិនអាចបន្តបាន កម្មវិធីនៅតែជារបស់អ្នកដើម្បីដំណើរការ។</p><p>Copyright © 2009–2026 Thomas Gail Haws.</p><h3>កូដប្រភព</h3><p>កូដប្រភពពេញលេញអាចរកបានជាសាធារណៈនៅ GitHub:</p><p><a target="_blank" href="https://github.com/hawstom/engcalcs">github.com/hawstom/engcalcs</a></p><p>អ្នកអាចរុករកកូដ ដាក់ស្នើបញ្ហា ឬ fork repository នៅទីនោះ។</p><h3>ការចូលរួម</h3><p>ជំនួយគ្រប់ប្រភេទត្រូវបានស្វាគមន៍។ <a href="contact.php">ទាក់ទង Tom Haws</a>។</p><ul><li><strong>ការបកប្រែ:</strong> ស្នើពាក្យសម្តីល្អជាងមុន។ កែលម្អ ឬបន្ថែមភាសាថ្មី។</li><li><strong>របាយការណ៍កំហុស:</strong> ប្រើទម្រង់មតិកែលម្អនៅក្នុងទំព័រម៉ាស៊ីនគណនាណាមួយ ឬដាក់ស្នើបញ្ហានៅ GitHub។</li><li><strong>ម៉ាស៊ីនគណនាថ្មី:</strong> គំនិតសម្រាប់ឧបករណ៍វិស្វកម្មអ៊ីដ្រូលីកដែលបម្រើដល់កម្មករវាល និងអ្នកជំនាញស្រោចស្រព ត្រូវបានស្វាគមន៍ជាពិសេស។</li><li><strong>ការបង្ហោះ:</strong> ប្រសិនបើអ្នកអាចធ្វើ mirror ម៉ាស៊ីនគណនាទាំងនេះសម្រាប់តំបន់ដែលមានការតភ្ជាប់អ៊ីនធឺណិតមានកំណត់ សូមទាក់ទងខ្ញុំ។</li></ul><h3>ការប្រើប្រាស់ក្រៅបណ្តាញ</h3><p>បើកម៉ាស៊ីនគណនាណាមួយម្ដងពេលអ្នកនៅលើអ៊ីនធឺណិត នោះទាំងអស់នឹងបន្តដំណើរការ ពេលអ្នកមិនមានអ៊ីនធឺណិត៖ កម្មវិធីរុករករបស់អ្នករក្សាទុកឈុតទាំងមូលតាមដែលអ្នកប្រើ។ យន្តការនេះគឺ <strong>កម្មវិធីវេបជឿនលឿន (Progressive Web App - PWA)</strong>។ បន្ទាប់ពីនោះ ម៉ាស៊ីនគណនាទាំងអស់ដំណើរការក្រៅបណ្តាញ — មិនចាំបាច់ប្រើអ៊ីនធឺណិតទេ។</p><p>នៅលើ Android ឬ iOS ប្រើជម្រើស "បន្ថែមទៅអេក្រង់ដើម" ក្នុងកម្មវិធីរុករករបស់អ្នក ដើម្បីដំឡើង EngCalcs ជាកម្មវិធីនៅលើឧបករណ៍របស់អ្នក។ នៅលើកុំព្យូទ័រ ស្វែងរករូបតំណាងដំឡើងនៅក្នុងរបារអាសយដ្ឋានកម្មវិធីរុករករបស់អ្នក។</p><p>អ្នកក៏អាចរក្សាទុកម៉ាស៊ីនគណនាណាមួយដោយប្រើម៉ឺនុយ "រក្សាទុកជា…" ក្នុងកម្មវិធីរុករករបស់អ្នកសម្រាប់ការប្រើប្រាស់ក្រៅបណ្តាញម្តងម្កាល។</p><h3>ទំនាក់ទំនង</h3><p>Tom Haws — វិស្វករធារាសាស្ត្រ និងអ្នកបង្កើតម៉ាស៊ីនគណនាទាំងនេះ។<br />ប្រើទម្រង់មតិនៅក្នុងទំព័រម៉ាស៊ីនគណនាណាមួយ ឬចូលទៅកាន់កូដប្រភពនៅ <a target="_blank" href="https://github.com/hawstom/engcalcs">GitHub</a>។</p>';
$ec_lang['contactSendMessage']='ផ្ញើសារទៅ Tom Haws';
$ec_lang['contactYourName']='ឈ្មោះ​ របស់​ អ្នក:';
$ec_lang['contactYourEmail']='អាសយ​ ដ្ឋាន​ អ៊ីម៉ែល​ របស់​ អ្នក:';
$ec_lang['contactSubject']='ប្រធានបទ:';
$ec_lang['contact_message']='សារ:';
$ec_lang['contactSpamPrefix']='ប្រាំ​ បូក​ មួយ​ ស្មើ​ នឹង';
$ec_lang['contactSpamPostfix']='(សូម​ សរសេរ​ ជា​ ពាក្យ​។ 1=one 2=two 3=three 4=four 5=five 6=six 7=seven +=plus 5+1=6)';
$ec_lang['contactSubmitButton']='ផ្ញើ​ សារ';
$ec_lang['contact_success']='សូមថ្លែងអរគុណដែលបានចំណាយពេលសរសេរ។';
// Rock Chute Design (Robinson, Rice & Kadavy 1998). Prefix rc_.
$ec_lang['rc_main_menu']='រចនាប្រឡាយថ្មជម្រាល (Robinson)';
$ec_lang['rc_main_title']='ម៉ាស៊ីនគណនារចនាប្រឡាយថ្មជម្រាលលើអនឡាញ ឥតគិតថ្លៃ — Robinson (1998)';
$ec_lang['rc_main_desc']='ការកំណត់ទំហំថ្មការពារសម្រាប់ប្រឡាយថ្មជម្រាល — Robinson, Rice & Kadavy (1998)';
$ec_lang['rc_S0']='ជម្រាលបាតច្រក, S<sub>0</sub>';
$ec_lang['rc_qt']='<span class="ec-help" title="លំហូរក្នុងមួយឯកតាទទឹងនៅច្រកចូលប្រឡាយថ្មជម្រាល។ សម្រាប់ប្រឡាយដែលមានទទឹងបាត B និងលំហូរសរុប Q ប្រើ q_t = Q / B។">ចំណុះប្រតិបត្តិការក្នុងមួយអង្គងសរុប, q<sub>t</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_np']='ភាពប្រហោងថ្មការពារ, n<sub>p</sub>';
$ec_lang['rc_sg']='<span class="ec-help" title="ដង់ស៊ីតេធៀបនឹងទឹក។ ថ្មក្រានីត ឬបាសាល់កិនធម្មតា ≈ 2.65។ ជួរត្រឹមត្រូវតាម Robinson: 2.54 ដល់ 2.82។">ទំងន់ចំពោះថ្ម, sg <span class="ec-tip">?</span></span>';
$ec_lang['rc_SD']='<span class="ec-help" title="គម្លាតស្តង់ដារនៃការចាត់ថ្នាក់ទំហំថ្ម។ ថ្មសមភាព ≈ 1.25។ ជួរត្រឹមត្រូវតាម Robinson: 1.15 ដល់ 1.47។">ការចាត់ថ្នាក់ទំហំថ្ម SD = D<sub>84.1</sub>/D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_yn']='<span class="ec-help" title="ទឹកដាំង (Hp > yn) គួរឲ្យចង់បាន ព្រោះវាកាត់បន្ថយការហូរច្រោះខាងលើទឹក។ (USDA)">ជម្រៅធម្មតានៅក្នុងប្រឡាយច្រកចូល, y<sub>n</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_D50']='<span class="ec-help" title="សមីការ 1 (S0 < 0.10) ឬសមីការ 2 (0.10-0.40)។ ជួរត្រឹមត្រូវ: D50 15-278 mm, S0 0.02-0.40។ ក្រៅជួរ: ជាតម្លៃប៉ាន់ស្មានពីក្រៅជួរ។">ទំហំថ្មមធ្យមដែលត្រូវការ, D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_eq_used']='សមីការដែលបានប្រើ';
$ec_lang['rc_sg_check']='ការត្រួតពិនិត្យទំងន់ចំពោះ';
$ec_lang['rc_SD_check']='ការត្រួតពិនិត្យការចាត់ថ្នាក់ទំហំថ្ម SD';
$ec_lang['rc_sg_ok']='sg ស្ថិតក្នុងជួរត្រឹមត្រូវ';
$ec_lang['rc_sg_ok_tip']='2.54–2.82 (Robinson)';
$ec_lang['rc_sg_low']='sg ក្រោមជួរ Robinson';
$ec_lang['rc_sg_high']='sg លើសជួរ Robinson';
$ec_lang['rc_sg_high_tip']='ជួរត្រឹមត្រូវ: 2.54–2.82';
$ec_lang['rc_SD_ok']='SD ស្ថិតក្នុងជួរត្រឹមត្រូវ';
$ec_lang['rc_SD_ok_tip']='1.15–1.47 (Robinson)';
$ec_lang['rc_SD_low']='SD ក្រោមជួរ Robinson';
$ec_lang['rc_SD_high']='SD លើសជួរ Robinson';
$ec_lang['rc_SD_high_tip']='ជួរត្រឹមត្រូវ: 1.15–1.47';
$ec_lang['rc_layer']='កម្រាស់ស្រទាប់ថ្ម (2 × D<sub>50</sub>)';
$ec_lang['rc_crest_radius']='កាំខ្សែកោងកំពូល (40 × D<sub>50</sub>)';
$ec_lang['rc_crest_length']='ប្រវែងធ្នូនៃខ្សែកោងកំពូល';
$ec_lang['rc_apron_length']='<span class="ec-help" title="ត្រូវការសម្រាប់ការទ្រទ្រង់រចនាសម្ព័ន្ធនៃថ្មនៅច្រក។ “ទឹកខាងក្រោមអប្បបរមាដែលកើតឡើងដោយសារតែផលនៃចម្រៀកច្រកចេញ និងភាពទប់ទល់នៃប្រឡាយខាងក្រោម គឺគ្រប់គ្រាន់ដើម្បីធានាស្ថិរភាពនៃថ្មការពារនៅចម្រៀកច្រកចេញ។” (Robinson)">ប្រវែងបន្ទះការពារច្រកចេញ (15 × D<sub>50</sub>) <span class="ec-tip">?</span></span>';
$ec_lang['rc_n_chute']='ភាពរដុប Manning ក្នុងច្រក, n';
$ec_lang['rc_Vm']='<span class="ec-help" title="ចំណែកនៃ qt ដែលហូរកាត់ប្រហោងថ្ម។ ចំណែកនៅសល់ qs ហូរនៅលើផ្ទៃ។ np លំនាំដើម = 0.45 សម្រាប់ថ្មកិនជ្រួញកែងជ្រុង។">ល្បឿនហូរកាត់ស្រទាប់ថ្មការពារ, V<sub>m</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_qm']='លំហូរក្នុងមួយអង្គងតាមស្រទាប់ថ្ម, q<sub>m</sub>';
$ec_lang['rc_qs']='លំហូរក្នុងមួយអង្គងលើផ្ទៃ, q<sub>s</sub> (q<sub>t</sub> − q<sub>m</sub>)';
$ec_lang['rc_d']='ជម្រៅទឹកលើផ្ទៃថ្មការពារ, d';
$ec_lang['rc_Hp']='<span class="ec-help" title="ទឹកដាំង (Hp > yn) គួរឲ្យចង់បាន ព្រោះវាកាត់បន្ថយការហូរច្រោះខាងលើទឹក។ (USDA)">ក្បាលទឹកស្ទីងច្រកចូល, H<sub>p</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_ponding_check']='ការត្រួតពិនិត្យទឹកដាំងច្រកចូល';
$ec_lang['rc_pond_ok']='H<sub>p</sub> > y<sub>n</sub> — មានទឹកដាំងខាងលើ';
$ec_lang['rc_pond_ok_tip']='ទឹកដាំងនៅខាងលើទឹកនៃច្រកចូលប្រឡាយចោទគួរឲ្យចង់បាន។ វាកាត់បន្ថយការហូរច្រោះខាងលើទឹក។ (USDA)';
$ec_lang['rc_pond_warn']='H<sub>p</sub> ≤ y<sub>n</sub> — គ្មានទឹកដាំង — អាចមានការហូរច្រោះនៅច្រកចូល';
$ec_lang['rc_pond_warn_tip']='គ្មានទឹកដាំងខាងលើច្រកចូល; ការហូរច្រោះអាចកើតមានខាងលើ។ (USDA)';
$ec_lang['rc_eq1']='សមីការ 1 (S<sub>0</sub> < 0.10) — ជម្រាលស្រាល';
$ec_lang['rc_eq2']='សមីការ 2 (0.10 ≤ S<sub>0</sub> ≤ 0.40) — ជម្រាលចោត';
$ec_lang['rc_eq_warn_low']='S<sub>0</sub> < 0.02 — ក្រោមជួរផ្ទៀងផ្ទាត់របស់ Robinson';
$ec_lang['rc_eq_warn_high']='S<sub>0</sub> > 0.40 — លើសជួរផ្ទៀងផ្ទាត់របស់ Robinson';
$ec_lang['rc_notes_1_term']='សមីការកំណត់ទំហំថ្ម';
$ec_lang['rc_notes_1_def']='Robinson, Rice & Kadavy (1998) បានបង្កើតសមីការជាក់ស្តែងពីរសម្រាប់កំណត់ទំហំថ្មការពារមធ្យម D<sub>50</sub> ដោយផ្អែកលើជម្រាលច្រក និងចំណុះប្រតិបត្តិការក្នុងមួយអង្គង។ សមីការទី 1 ប្រើសម្រាប់ជម្រាលស្រាល (S<sub>0</sub> < 0.10); សមីការទី 2 ប្រើសម្រាប់ជម្រាលចោត (0.10 ≤ S<sub>0</sub> ≤ 0.40)។ សមីការទាំងពីរត្រូវការ q<sub>t</sub> ជា m²/s ហើយផ្តល់លទ្ធផល D<sub>50</sub> ជា mm។ ជួរផ្ទៀងផ្ទាត់គឺ 0.02 ≤ S<sub>0</sub> ≤ 0.40។';
$ec_lang['rc_notes_2_term']='ចំណុះប្រតិបត្តិការក្នុងមួយអង្គង';
$ec_lang['rc_notes_2_def']='q<sub>t</sub> គឺជាចំណុះប្រតិបត្តិការក្នុងមួយអង្គងសរុបនៅកំពូលច្រក (លំហូរសរុបក្នុងមួយឯកតាទទឹង)។ សម្រាប់ប្រឡាយដែលមានទទឹងបាត B ដឹកលំហូរសរុប Q ប៉ាន់ស្មាន q<sub>t</sub> ≈ Q / B ឬគណនាវាពីលក្ខខណ្ឌជម្រៅសំខាន់ (critical depth) នៅច្រកចូល។';
$ec_lang['rc_notes_3_term']='លំហូរកាត់ស្រទាប់ថ្មការពារ';
$ec_lang['rc_notes_3_def']='ចំណែកមួយនៃលំហូរសរុបហូរកាត់ប្រហោងនៃថ្មការពារ (លំហូរតាមស្រទាប់ q<sub>m</sub>); ចំណែកនៅសល់ហូរនៅលើផ្ទៃថ្ម (q<sub>s</sub> = q<sub>t</sub> − q<sub>m</sub>)។ ជម្រៅទឹក d ត្រូវបានគណនាពីសមីការ Manning អនុវត្តទៅលើលំហូរផ្ទៃ q<sub>s</sub> ដោយប្រើភាពរដុបច្រក n។ ភាពប្រហោងលំនាំដើម n<sub>p</sub> = 0.45 ជាតម្លៃធម្មតាសម្រាប់ថ្មកិនជ្រួញកែងជ្រុង។';
$ec_lang['rc_notes_5_term']='ជួរទំហំថ្មត្រឹមត្រូវ';
$ec_lang['rc_notes_5_def']='សមីការទាំងនេះត្រូវបានបង្កើតឡើងដោយប្រើជួរ D<sub>50</sub> ពី 15 mm ដល់ 278 mm។ លទ្ធផលក្រៅជួរនេះជាតម្លៃប៉ាន់ស្មានពីក្រៅជួរ (extrapolated) ហើយគួរប្រើដោយផ្អែកលើការវិនិច្ឆ័យបន្ថែមរបស់វិស្វករ។';
$ec_lang['rc_notes_6_term']='កម្ពស់បន្ទះការពារច្រកចេញ';
$ec_lang['rc_notes_6_def']='កម្ពស់កំពូលនៃថ្មការពារនៅចម្រៀកច្រកចេញ គួរស្ថិតនៅកម្ពស់ ឬក្រោមកម្ពស់បាតប្រឡាយខាងក្រោម។ ប្រសិនបើខ្ពស់ជាងនេះ ថ្មនៅច្រកចេញនឹងមិនមានស្ថិរភាព។';

$ec_lang['rc_notes_7_def']='នៅពេលជម្រៅធម្មតានៅក្នុងប្រឡាយច្រកចូល តូចជាងក្បាលទឹកស្ទីង (H<sub>p</sub>) ដែលត្រូវការសម្រាប់ឲ្យ q<sub>t</sub> ហូរកាត់បាន នោះលំហូរនឹងចង្អៀត ឬកើតមានទឹកដាំងខាងលើច្រកចូល។ ជាទូទៅនេះអាចទទួលយកបាន — ទឹកដាំងកាត់បន្ថយល្បឿន និងទប់ស្កាត់ការហូរច្រោះខាងលើ។ ដើម្បីត្រួតពិនិត្យ: ប្រើម៉ាស៊ីនគណនាលំហូរស្ទីង ដើម្បីរកតម្លៃ H<sub>p</sub> សម្រាប់ q<sub>t</sub> និងទទឹងកំពូល ដែលបានផ្ដល់ ហើយប្រៀបធៀបជាមួយជម្រៅធម្មតានៃប្រឡាយច្រកចូល។ ប្រសិនបើ H<sub>p</sub> លើសជម្រៅធម្មតា នោះទឹកដាំងនឹងកើតមាន។';
$ec_lang['rc_notes_4_term']='ឯកសារយោង';
$ec_lang['rc_notes_4_def']='Robinson, K.M., Rice, C.E., and Kadavy, K.C. (1998). "<a target="_blank" href="https://www.fs.usda.gov/biology/nsaec/fishxing/fplibrary/Robinson_1998_Design_of_Rock_Chutes.pdf">Design of rock chutes</a>." <em>Transactions of the ASAE</em>, 41(3), 621–626. USDA ARS ក៏បានបោះពុម្ពផ្សាយ <a target="_blank" href="https://data.nal.usda.gov/dataset/rock-chute-design">សន្លឹកកិច្ចការ Excel</a> ដោយផ្អែកលើវិធីសាស្ត្រដូចគ្នា។';
// Sketch labels
$ec_lang['rc_sketch_filter']='តម្រង';
$ec_lang['rc_sketch_top_crest_curve']='ខ្សែកោងកំពូល';
$ec_lang['rc_sketch_outlet_apron']='បន្ទះការពារច្រកចេញ';
$ec_lang['rc_sketch_radius']='កាំ';
// Irrigation Pressure Calculator (branch pipe-network pressure/DU estimate). Prefix ip_.
$ec_lang['ip_main_menu']='សម្ពាធស្រោចស្រព';
$ec_lang['ip_main_title']='ម៉ាស៊ីនគណនាសម្ពាធស្រោចស្រព និងឯកសណ្ឋានភាពចែកចាយ ឥតគិតថ្លៃតាមអ៊ីនធឺណិត';
$ec_lang['ip_main_desc']='សម្ពាធសាខាសាកល្បង និងការប៉ាន់ស្មានឯកសណ្ឋានភាព';
$ec_lang['ip_h_supply']='សម្ពាធផ្គត់ផ្គង់';
$ec_lang['ip_elev_supply']='កម្ពស់ផ្គត់ផ្គង់, z<sub>supply</sub>';
$ec_lang['ip_q_design']='លំហូររចនារបស់ក្បាលបញ្ចេញទឹក, q<sub>design</sub>';
$ec_lang['ip_h_design']='សម្ពាធរចនារបស់ក្បាលបញ្ចេញទឹក';
$ec_lang['ip_x']='<span class="ec-help" title="0.5 សម្រាប់ក្បាលបញ្ចេញទឹកធម្មតាដែលមិនទូទាត់សម្ពាធ; ជិត 0 សម្រាប់ក្បាលបញ្ចេញទឹកដែលទូទាត់សម្ពាធ">និទស្សន្តលំហូររបស់ក្បាលបញ្ចេញទឹក, x <span class="ec-tip">?</span></span>';
$ec_lang['ip_reach_table_heading']='ផ្លូវសាកល្បង';
$ec_lang['ip_group_reach']='ចម្រៀកបំពង់';
$ec_lang['ip_group_upstream']='ខាងលើទឹក';
$ec_lang['ip_group_downstream']='ខាងក្រោមទឹក';
$ec_lang['ip_group_loss']='ការបាត់បង់';
$ec_lang['ip_is_lateral']='<span class="ec-help" title="បានធីក: ចម្រៀកនេះជាផ្នែកនៃបំពង់រងសាកល្បង ដែលក្បាលបញ្ចេញទឹកនីមួយៗទាញយកទឹកចេញ។ មិនបានធីក: ចម្រៀកនេះជាបំពង់មេ ដែលគ្រាន់តែបញ្ជូនលំហូរទៅបំពង់រងដែលមិនស្ថិតលើផ្លូវសាកល្បង។">បំពង់រង <span class="ec-tip">?</span></span>';
$ec_lang['ip_count']='<span class="ec-help" title="ជួរបំពង់រង: ក្បាលបញ្ចេញទឹកក្នុងចម្រៀកនេះតែប៉ុណ្ណោះ។ ជួរបំពង់មេ: ចំនួនសរុបនៃក្បាលបញ្ចេញទឹកលើបំពង់រងផ្សេងទៀតដែលបែកចេញពីចម្រៀកនេះ។ សម្រាប់ចម្រៀកនៅត្រង់កន្លែងបែកចេញរបស់បំពង់រងសាកល្បងខ្លួនឯង ត្រូវរាប់បញ្ចូលទាំងបំពង់រងទាំងឡាយដែលនៅបន្តទៀតតាមបំពង់មេហួសពីចំណុចនោះ ឬដែលចែករំលែកថ្នាំងតែមួយ (ឧ. បំពង់រងនៅម្ខាងទៀត) — លំហូររបស់វាក៏ឆ្លងកាត់ចម្រៀកនេះដែរ។">ក្បាលបញ្ចេញទឹក <span class="ec-tip">?</span></span>';
$ec_lang['ip_length']='L';
$ec_lang['ip_diameter']='D';
$ec_lang['ip_roughness']='e';
$ec_lang['ip_elev_ds']='<span class="ec-help" title="កម្ពស់ចុងខាងក្រោមទឹកនៃចម្រៀកនេះ។ ជាជម្រើសសម្រាប់ជួរខាងក្នុង (បើទុកទទេ នឹងចាត់ទុកជារាបស្មើ / ស្មើនឹងថ្នាំងខាងលើ)។ ចាំបាច់សម្រាប់ជួរចុងក្រោយ: តម្លៃនោះជាកម្ពស់ក្បាលបញ្ចេញទឹកចុងក្រោយ ដែលកំណត់ដោយផ្ទាល់នូវសម្ពាធផ្គត់ផ្គង់ដែលត្រូវការ។">កម្ពស់ក្រោម <span class="ec-tip">?</span></span>';
$ec_lang['ip_elev_ds_missing_warn']='កម្ពស់ក្បាលបញ្ចេញទឹកចុងក្រោយ (ជួរចុងក្រោយ) ត្រូវបានទុកទទេ និងបានកំណត់លំនាំដើមទៅរាបស្មើ — សូមបញ្ចូលវាដើម្បីទទួលបានលទ្ធផលត្រឹមត្រូវ';
$ec_lang['ip_press']='សម្ពាធ';
$ec_lang['ip_hf']='h<sub>f</sub>';
$ec_lang['ip_hm']='h<sub>m</sub>';
$ec_lang['ip_hl']='<span class="ec-help" title="ការបាត់បង់សរុបនៃចម្រៀក, h_f + h_m">h<sub>L</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_pressure_warn']='សម្ពាធទាប/អវិជ្ជមាន — ពិនិត្យលក្ខខណ្ឌក្រោមបរិយាកាស';
$ec_lang['ip_pressure_warn_short']='ទាប';
$ec_lang['ip_pressure_high']='កន្លែងសម្ពាធខ្ពស់ត្រូវការការកាត់បន្ថយសម្ពាធ';
$ec_lang['ip_pressure_high_short']='ខ្ពស់';
$ec_lang['ip_max_head']='សម្ពាធអនុញ្ញាតអតិបរមា';
$ec_lang['ip_max_head_tip']='ខ្សែបំពង់ដែលមានសម្ពាធលើសពីតម្លៃនេះនឹងត្រូវបានសម្គាល់។ ទុកទទេដើម្បីរំលងការត្រួតពិនិត្យសម្ពាធខ្ពស់។';
$ec_lang['ip_h_far']='សម្ពាធក្បាលបញ្ចេញទឹកចុងក្រោយ';
$ec_lang['ip_q_supply']='<span class="ec-help" title="លំហូរដែលចូលតែក្នុងផ្លូវសាកល្បងដែលបានធ្វើគំរូប៉ុណ្ណោះ មិនមែនតំបន់/ប្រព័ន្ធទាំងមូលទេ — សម្រាប់សរុបទាំងប្រព័ន្ធ សូមមើល Q_zone ក្នុងផ្នែករចនាខាងក្រោម។">លំហូរផ្គត់ផ្គង់នៃផ្លូវសាកល្បង, Q<sub>supply</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_critical']='លំហូរក្បាលបញ្ចេញទឹកចុងក្រោយ, q<sub>last</sub>';
$ec_lang['ip_q_avg_lateral']='លំហូរមធ្យមរបស់ក្បាលបញ្ចេញទឹក (បំពង់រងសាកល្បង), q<sub>avg</sub>';
$ec_lang['ip_dp_avg']='<span class="ec-help" title="តាមការប៉ាន់ស្មានរបស់អ្នក បំពង់រងធម្មតា/មធ្យមដំណើរការនៅសម្ពាធខ្ពស់ជាង (ឬទាបជាង) បំពង់រងសាកល្បងនេះប៉ុន្មាន។ បំពង់រងសាកល្បងត្រូវបានជ្រើសដោយចេតនាជាករណីអាក្រក់បំផុតដែលសន្មត ដូច្នេះមធ្យមរបស់វាខ្លួនឯងជាតំណាងលម្អៀងទាបនៃមធ្យមទាំងវាល — បើទុកនៅ 0 ការត្រួតពិនិត្យឯកសណ្ឋានភាព និងតួលេខរចនាខាងក្រោមនឹងប្រើមធ្យម (ប្រហែលជាសុទិដ្ឋិនិយម) របស់បំពង់រងសាកល្បងដូចដើម។">ប៉ាន់ស្មាន Δសម្ពាធ, មធ្យមធៀបនឹងបំពង់រងសាកល្បង <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_avg_field']='<span class="ec-help" title="q_avg_lateral ត្រូវបានគណនាឡើងវិញនៅសម្ពាធនៃជួរបំពង់រងនីមួយៗ បូកនឹងភាពខុសគ្នានៃសម្ពាធដែលបានបញ្ចូលខាងលើ — ជាការប៉ុនប៉ងកែតម្រូវការដែលបំពង់រងសាកល្បងជាករណីអាក្រក់បំផុតដែលសន្មត មិនមែនជាតំណាង។ ផ្គត់ផ្គង់ទាំងការត្រួតពិនិត្យឯកសណ្ឋានភាព ទាំងផ្នែករចនាខាងក្រោម។">ប៉ាន់ស្មានលំហូរមធ្យមរបស់ក្បាលបញ្ចេញទឹកទាំងវាល, q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_du_estimate']='<span class="ec-help" title="លំហូរដែលបានគណនានៃក្បាលបញ្ចេញទឹកចុងក្រោយ ចែកនឹងលំហូរមធ្យមប៉ាន់ស្មានរបស់ក្បាលបញ្ចេញទឹកទាំងវាល — នេះជាការប៉ាន់ស្មាននៃឯកសណ្ឋានភាពចែកចាយមួយភាគបួនក្រោមតាមស្តង់ដារ (មធ្យមក្រុមទាប ÷ មធ្យមសរុប) ប៉ុន្តែមកពីគំរូតូចមួយ និងការកែតម្រូវដែលអ្នកប្រើប៉ាន់ស្មាន មិនមែនពីគំរូស្ថិតិទាំងវាលទេ។ តម្លៃ 1 ឬលើសអាចកើតមាន ហើយត្រឹមត្រូវ: វាគ្រាន់តែមានន័យថាសម្ពាធរបស់ក្បាលបញ្ចេញទឹកចុងក្រោយស្ថិតនៅស្មើ ឬលើសមធ្យមទាំងវាលដែលបានប៉ាន់ស្មាន ដូច្នេះក្បាលបញ្ចេញទឹកផ្សេងទៀតទើបជាចំណុចទាបបំផុត។ អាចដោយសារក្បាលបញ្ចេញទឹកចុងក្រោយស្ថិតលើដីទាប ឬដោយសារការប៉ាន់ស្មាន Δសម្ពាធតូចពេក។">ការត្រួតពិនិត្យឯកសណ្ឋានភាព, q<sub>last</sub>/q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_worst_case_warn']='សម្ពាធនៅក្បាលបញ្ចេញទឹកសាកល្បង ស្មើ ឬលើសសម្ពាធផ្គត់ផ្គង់។ វាទំនងជាមិនមែនក្បាលបញ្ចេញទឹកករណីអាក្រក់បំផុតទេ ឬមួយក៏អាចប្រើបំពង់តូចជាងនេះបាន។';
$ec_lang['ip_q_ratio']='<span class="ec-help" title="ខុសពីការប៉ាន់ស្មានស្តង់ដារនៃរង្វាស់ឯកសណ្ឋានភាពរបស់យើង។">លំហូរក្បាលបញ្ចេញទឹកចុងក្រោយ ÷ លំហូររចនា, q<sub>last</sub>/q<sub>design</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_no_solution']='គ្មានដំណោះស្រាយ៖ សម្ពាធផ្គត់ផ្គង់ដែលត្រូវការលើសពីសម្ពាធផ្គត់ផ្គង់ដែលបានបញ្ចូល។ បង្កើនសម្ពាធផ្គត់ផ្គង់ កាត់បន្ថយតម្រូវការ ឬប្រើបំពង់ធំជាង។';
$ec_lang['ip_notes_1_def']='ប៉ាន់ស្មានសម្ពាធនៅក្បាលបញ្ចេញទឹកចុងក្រោយ (ឆ្ងាយបំផុត) បន្ទាប់មកតាមដានខ្សែថាមពលត្រឡប់ទៅរកការផ្គត់ផ្គង់វិញ ចម្រៀកម្ដងមួយៗ ដោយបូកបន្ថែមការបាត់បង់ដោយកកិត និងការបាត់បង់មូលដ្ឋានតាមផ្លូវ។ កម្ពស់ និងក្បាលទឹកល្បឿនត្រូវបានដកចេញនៅថ្នាំងនីមួយៗ ដើម្បីរាយការណ៍សម្ពាធពិតប្រាកដនៅទីនោះ។ សម្ពាធចុងឆ្ងាយដែលបានប៉ាន់ស្មានត្រូវបានកែតម្រូវ (វិធីចែកពាក់កណ្ដាល) រហូតដល់សម្ពាធផ្គត់ផ្គង់ដែលត្រូវការដែលបានគណនា ស្មើនឹងសម្ពាធផ្គត់ផ្គង់ដែលបានបញ្ចូល — ជាបញ្ហារង្វិលបិទដូចគ្នាដែលដោះស្រាយដោយកម្មវិធីគណនាលំហូរបំពង់លើម៉ាស៊ីនគណនា Manning Pipe Flow ដែលពង្រីកទៅបណ្ដាញបែកសាខា។';
$ec_lang['ip_notes_2_term']='ចម្រៀកបំពង់មេ ធៀបនឹងចម្រៀកបំពង់រង';
$ec_lang['ip_notes_2_def']='ជួរនីមួយៗជាចម្រៀកមួយតាមផ្លូវអាក្រក់បំផុតខាងធារាសាស្ត្រតែមួយ (ផ្លូវសាកល្បង) ពីការផ្គត់ផ្គង់ដល់ក្បាលបញ្ចេញទឹកចុងក្រោយ។ ចម្រៀកបំពង់មេគ្រាន់តែបញ្ជូនលំហូរទៅបំពង់រងដែលមិនស្ថិតលើផ្លូវសាកល្បង ដូច្នេះការទាញយកទឹករបស់វាជាការគុណធម្មតា (លំហូររចនា × ចំនួនក្បាលបញ្ចេញទឹកសរុបនៃចម្រៀក) — គ្មានភាពរសើបនឹងសម្ពាធមូលដ្ឋានទេ។ បំពង់មេជាបំពង់ដើមរួម ដូច្នេះចម្រៀកនៅត្រង់កន្លែងបែកចេញរបស់បំពង់រងសាកល្បងខ្លួនឯង ត្រូវរាប់បញ្ចូលមិនត្រឹមតែបំពង់រងរវាងចុងទាំងពីររបស់វាទេ ប៉ុន្តែទាំងបំពង់រងទាំងឡាយដែលនៅបន្តទៀតតាមបំពង់មេហួសពីកន្លែងបែកចេញនោះ ឬដែលចែករំលែកថ្នាំងតែមួយ (ឧ. បំពង់រងនៅម្ខាងទៀត) — លំហូររបស់វាឆ្លងកាត់ចម្រៀកដដែលនោះមុននឹងបែកចេញ ទោះបីវាមាននៅកន្លែងផ្សេងក្នុងតារាងនេះឬអត់ក៏ដោយ។ ចម្រៀកបំពង់រងជាផ្នែកនៃបំពង់រងសាកល្បងខ្លួនឯង: លំហូរក្បាលបញ្ចេញទឹកត្រូវបានគណនាពីសម្ពាធមូលដ្ឋានពិតតាម q = k·H<sup>x</sup> ហើយការបាត់បង់ដោយកកិតត្រូវបានកាត់បន្ថយដោយមេគុណ F(n) របស់ Christiansen ដើម្បីគិតបញ្ចូលការថយចុះលំហូរនៅពេលក្បាលបញ្ចេញទឹកនីមួយៗក្នុងចម្រៀកទាញយកទឹក។';
$ec_lang['ip_notes_3_term']='ដែនកំណត់';
$ec_lang['ip_notes_3_def']='ធ្វើគំរូសម្ពាធផ្គត់ផ្គង់ថេរមួយ (គ្មានខ្សែកោងម៉ាស៊ីនបូម) ផ្លូវសាកល្បងតែមួយ (មិនមែនវាលទាំងមូល) និងខ្សែកោងក្បាលបញ្ចេញទឹកពីរប៉ារ៉ាម៉ែត្រ (កំណត់និទស្សន្តជិត 0 ដើម្បីប្រហាក់ប្រហែលក្បាលបញ្ចេញទឹកទូទាត់សម្ពាធ)។ សមាមាត្រពីរផ្សេងគ្នាត្រូវបានរាយការណ៍ ដោយបំបែកដោយចេតនា: q<sub>last</sub>/q<sub>avg,field</sub> ជាការប៉ាន់ស្មាននៃឯកសណ្ឋានភាពចែកចាយមួយភាគបួនក្រោមតាមស្តង់ដារ (មធ្យមក្រុមទាប ÷ មធ្យមសរុប) ប៉ុន្តែគណនាពីក្បាលបញ្ចេញទឹកដែលបានធ្វើគំរូរបស់បំពង់រងសាកល្បងខ្លួនឯង ហើយកែតម្រូវដោយការប៉ាន់ស្មាន Δសម្ពាធដែលបានបញ្ចូល មិនមែនពីគំរូស្ថិតិទាំងវាលទេ — បំពង់រងសាកល្បងត្រូវបានជ្រើសដោយចេតនាជាករណីអាក្រក់បំផុតដែលសន្មត ដូច្នេះមធ្យមឆៅមិនកែតម្រូវរបស់វានឹងបន្ថយមធ្យមទាំងវាលពិត ហើយធ្វើឲ្យឯកសណ្ឋានភាពមើលទៅល្អជាងការពិត; ប្រអប់ Δសម្ពាធមានឡើងជាពិសេសដើម្បីទប់ទល់នឹងភាពលម្អៀងនោះ។ តម្លៃ 1 ឬលើសនៅតែអាចកើតមាន (ឧ. ការប៉ាន់ស្មាន Δសម្ពាធតូចពេក ឬផ្លូវចុះជម្រាលអំណោយផល)។ q<sub>last</sub>/q<sub>design</sub> ជាការត្រួតពិនិត្យផ្សេង ដែលមិនទាក់ទងនឹងឯកសណ្ឋានភាព ធៀបនឹងលំហូរកំណត់របស់ក្រុមហ៊ុនផលិត — មានប្រយោជន៍សម្រាប់រកឃើញប្រព័ន្ធដែលមានសម្ពាធខ្ពស់ពេក ឬទាបពេកជារួម ប៉ុន្តែមិនអាចជំនួសតួលេខឯកសណ្ឋានភាពទេ ព្រោះលំហូររចនា/កំណត់គ្មានទំនាក់ទំនងចាំបាច់ជាមួយសម្ពាធប្រតិបត្តិការមធ្យមពិតរបស់ប្រព័ន្ធ។';
$ec_lang['ip_notes_4_def']='Christiansen, J.E. (1942)។ “ស្រោចស្រពដោយបាញ់ស្រោច។” California Agricultural Experiment Station Bulletin 670។ ស្តង់ដារ ASAE/ASABE សម្រាប់ការរចនាប្រព័ន្ធស្រោចស្រពខ្នាតតូច ប្រើវិធីសាស្ត្រការបាត់បង់ដោយកកិតច្រើនច្រកដូចគ្នា។';
$ec_lang['ip_notes_5_term']='ការរចនាការដាក់ទឹក';
$ec_lang['ip_notes_5_def']='អត្រាដាក់ទឹក និងលំហូរប្រព័ន្ធ/តំបន់ ប្រើលំហូរមធ្យមប៉ាន់ស្មានរបស់ក្បាលបញ្ចេញទឹកទាំងវាល (q<sub>avg,field</sub> — មធ្យមរបស់បំពង់រងសាកល្បងខ្លួនឯង កែតម្រូវដោយការប៉ាន់ស្មាន Δសម្ពាធដែលបានបញ្ចូល) មិនមែនអត្រាទាយស្មានទេ: PR = q<sub>avg,field</sub> / A<sub>e</sub> ផ្គត់ផ្គង់ដោយតម្លៃគំរូដែលបានកែតម្រូវ។ គម្លាត និងចំនួនបំពង់រង/ក្បាលបញ្ចេញទឹកទាំងប្រព័ន្ធជាការបញ្ចូលដាច់ដោយឡែកនៅទីនេះ ព្រោះផ្លូវសាកល្បងធ្វើគំរូតែសាខាករណីអាក្រក់បំផុតមួយប៉ុណ្ណោះ មិនមែនបំពង់រងនីមួយៗក្នុងវាលទេ។';



// --- Branched Pipe Network (bpn_) --- English source ---
$ec_lang['bpn_main_menu']='បណ្ដាញបំពង់បែកសាខា';
$ec_lang['bpn_main_title']='ម៉ាស៊ីនគណនាសម្ពាធបណ្ដាញបំពង់បែកសាខា ឥតគិតថ្លៃតាមអ៊ីនធឺណិត (គ្មានរង្វិលបិទ)';
$ec_lang['bpn_main_desc']='លំហូរ និងសម្ពាធនៃបណ្ដាញបំពង់បែកសាខា (ដូចមែកឈើ)';
// Edited by TGH 2026-09-07
$ec_lang['bpn_h_source_tip']='ក្បាលទឹកផ្គត់ផ្គង់ថេរ: ក្បាលទឹកនៃប្រភពទឹកនៅពេលគ្មានលំហូរ (លំហូរសូន្យ)។ កម្រិតទឹកអាងស្តុក ឬធុងទឹកខ្ពស់ជាងកម្ពស់ចំណុចផ្គត់ផ្គង់ ឬក្បាលទឹកបិទរបស់ម៉ាស៊ីនបូម។ បន្ថែមចំណុចផ្គត់ផ្គង់ទី ២ និង ៣ ដើម្បីកំណត់ខ្សែកោងម៉ាស៊ីនបូម ឬខ្សែកោងផ្គត់ផ្គង់ប្រែប្រួល; ឧបករណ៍នេះអានយកក្បាលទឹកត្រង់លំហូររចនា។';
$ec_lang['bpn_elev_source']='កម្ពស់ផ្គត់ផ្គង់';
$ec_lang['bpn_q_total']='លំហូរសរុប';
$ec_lang['bpn_q_total_tip']='លំហូរសរុបចេញពីប្រភព (ផលបូកនៃតម្រូវការទាំងអស់ក្នុងបណ្ដាញ)។';
$ec_lang['bpn_p_min']='សម្ពាធទាបបំផុត';
$ec_lang['bpn_p_min_tip']='សម្ពាធក្រោមទាបបំផុតនៅកន្លែងណាមួយក្នុងបណ្ដាញ; ជាចំណុចផ្ដល់ទឹកសំខាន់បំផុតដែលត្រូវប្រុងប្រយ័ត្ន។';
$ec_lang['bpn_method']='វិធីសាស្ត្រកកិត';
$ec_lang['bpn_method_hw']='Hazen-Williams';
$ec_lang['bpn_method_dw']='Darcy-Weisbach';
$ec_lang['bpn_method_manning']='Manning';
$ec_lang['bpn_line_table_heading']='ខ្សែបំពង់';
$ec_lang['bpn_id_tip']='ឈ្មោះខ្សែបំពង់នេះ។ ខ្សែបំពង់ផ្សេងទៀតយោងទៅវានៅក្នុងជួរឈរ ID ខាងលើ។';
$ec_lang['bpn_upstream']='ID ខាងលើ';
// Edited by TGH 2026-09-07
$ec_lang['bpn_upstream_tip']='ID នៃខ្សែបំពង់ដែលផ្គត់ផ្គង់ទឹកមកខ្សែនេះ។ ទុកទទេ ដើម្បីឲ្យខ្សែនេះបន្តពីខ្សែដែលនៅពីលើដោយផ្ទាល់ (បំពង់ជាប់គ្នាធម្មតា)។ បញ្ចូល ID នៅទីនេះ ដើម្បីបែកសាខាចេញពីខ្សែផ្សេង។';
$ec_lang['bpn_roughness_tip']='ភាពរញ៉េរញ៉ៃបំពង់សម្រាប់វិធីសាស្ត្រកកិតដែលបានជ្រើសរើស: Manning n, Hazen-Williams C, ឬកម្ពស់ភាពរញ៉េរញ៉ៃ Darcy-Weisbach e (ជារង្វាស់ប្រវែង)។ បំពង់ប្លាស្ទិករលោងធម្មតា: n ប្រហែល 0.009, C ប្រហែល 150, e ប្រហែល 0.0015 mm។';
$ec_lang['bpn_demand']='តម្រូវការ';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_tip']='លំហូរថេរដែលបញ្ជូនចេញត្រង់ចុងក្រោមទឹករបស់ខ្សែបំពង់នេះ។';
$ec_lang['bpn_demand_mult']='កត្តាគុណតម្រូវការ';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_mult_tip']='គុណតម្រូវការគ្រប់ខ្សែបំពង់ក្នុងពេលតែមួយ សម្រាប់ការគណនាម៉ោងខ្ពស់បំផុត ឬកំណើនអនាគត។ ប្រើ 1 សម្រាប់តម្រូវការដូចដែលបានបញ្ចូល។';
$ec_lang['bpn_elev_down']='កម្ពស់ក្រោម';
// Edited by TGH 2026-09-07
$ec_lang['bpn_q_line']='លំហូរខ្សែបំពង់';
$ec_lang['bpn_q_line_tip']='លំហូរសរុបដែលខ្សែបំពង់នេះផ្ទុក: រួមទាំងតម្រូវការផ្ទាល់ខ្លួន បូកនឹងគ្រប់តម្រូវការនៅខាងក្រោមទាំងអស់ដែលវាផ្គត់ផ្គង់។';
$ec_lang['bpn_p_down']='សម្ពាធក្រោម';
// Edited by TGH 2026-09-07
// Edited by TGH 2026-09-07
$ec_lang['bpn_p_down_tip']='សម្ពាធវាស់ (gauge) នៅថ្នាំងខាងក្រោមទឹករបស់ខ្សែបំពង់នេះ។ តម្លៃអវិជ្ជមាន (ដែលបានសម្គាល់) មានន័យថាសម្ពាធក្រោមបរិយាកាស; សូមពិនិត្យការរចនា។';
$ec_lang['bpn_sketch_heading']='ប្លង់បណ្ដាញ';
$ec_lang['bpn_source_label']='ប្រភព';
$ec_lang['bpn_line_problem']='បន្ទាត់នេះមិនបានភ្ជាប់ទៅប្រភពទេ៖ វាចង្អុលទៅ ID ដើមទឹកមួយដែលមិនស្គាល់ ចង្អុលទៅខ្លួនឯង ធ្វើម្ដងទៀត ID ដែលបន្ទាត់មួយផ្សេងទៀតបានប្រើរួច ឬបង្កើតជារង្វិលបិទ។ បន្ទាត់ដែលមិនបានភ្ជាប់ត្រូវបានទុកមិនដោះស្រាយ។';
$ec_lang['bpn_bad_id_short']='ID មិនត្រឹមត្រូវ';


$ec_lang['bpn_pressure_warn']='សម្ពាធទាប/អវិជ្ជមាន; ពិនិត្យលក្ខខណ្ឌក្រោមបរិយាកាស';
$ec_lang['bpn_pressure_warn_short']='ទាប';
$ec_lang['bpn_notes_1_term']='តភ្ជាប់ជាប់គ្នាជាលំនាំដើម បែកសាខាតែពេលចាំបាច់';
// Edited by TGH 2026-09-07
$ec_lang['bpn_notes_1_def']='ប្រសិនបើ ID ខាងលើត្រូវបានទុកទទេ ខ្សែបំពង់ដើរតាមខ្សែដែលនៅពីលើវាជាបំពង់ជាប់គ្នា។ បញ្ចូល ID នៃខ្សែខាងលើ ដើម្បីបែកសាខាចេញពីវា។ លំនាំដើមគឺបំពង់ជាប់គ្នា ហើយមែកធាងត្រូវបានបង្កើតតែនៅកន្លែងដែលសាខាត្រូវបានបញ្ចូលប៉ុណ្ណោះ។';
$ec_lang['bpn_notes_2_term']='តែបណ្ដាញបែកសាខា គ្មានរង្វិលបិទ';
$ec_lang['bpn_notes_2_def']='ខ្សែបំពង់នីមួយៗមានខ្សែខាងលើតែមួយប៉ុណ្ណោះ (មែកធាង)។ ឧបករណ៍នេះមិនដោះស្រាយបណ្ដាញរង្វិលបិទទេ ដែលត្រូវការវិធីសាស្ត្រធ្វើម្ដងទៀត (EPANET ឬស្រដៀងគ្នា)។ ដោយសារបណ្ដាញគ្មានរង្វិលបិទ ដំណោះស្រាយគឺផ្ទាល់ និងពិតប្រាកដ។';
$ec_lang['bpn_notes_3_term']='គ្មានឧបករណ៍បញ្ជាសម្ពាធសកម្ម';
$ec_lang['bpn_notes_3_def']='អ្នកអាចបន្ថែមវ៉ាល់បាត់បង់មូលដ្ឋានថេរមួយ (តម្លៃ k) ប៉ុន្តែមិនអាចបន្ថែមវ៉ាល់កាត់បន្ថយសម្ពាធ ឬវ៉ាល់រក្សាសម្ពាធ (PRV/PSV) បានទេ។ ស្ថានភាពបើក/បិទរបស់វ៉ាល់ទាំងនោះអាស្រ័យលើលំហូរ និងសម្ពាធ ដែលនឹងបង្ខំឲ្យធ្វើការគណនាម្ដងទៀត។';
$ec_lang['bpn_supply2_q']='លំហូរផ្គត់ផ្គង់ ២';
$ec_lang['bpn_supply2_h']='ក្បាលទឹកផ្គត់ផ្គង់ ២';
$ec_lang['bpn_supply3_q']='លំហូរផ្គត់ផ្គង់ ៣';
$ec_lang['bpn_supply3_h']='ក្បាលទឹកផ្គត់ផ្គង់ ៣';
$ec_lang['bpn_supply_pt_tip']='ចំណុចខ្សែកោងផ្គត់ផ្គង់ ២ និង ៣ ជាជម្រើស។ បញ្ចូលលំហូរ និងក្បាលទឹកសម្រាប់ចំណុចនីមួយៗ ដើម្បីតំណាងឲ្យម៉ាស៊ីនបូម ឬប្រភពណាមួយដែលក្បាលទឹកថយចុះនៅពេលបញ្ជូនទឹកកាន់តែច្រើន; ឧបករណ៍នេះអានយកក្បាលទឹកត្រង់លំហូររចនា។ ចំណុចទី ១ ខាងលើជាក្បាលទឹកថេរនៅពេលគ្មានលំហូរ (លំហូរសូន្យ)។ ទុកចំណុចទី ២ និង ៣ ទទេ សម្រាប់ក្បាលទឹកអាងស្តុកថេរ។';
$ec_lang['bpn_h_supply']='ក្បាលទឹកផ្គត់ផ្គង់';
$ec_lang['bpn_h_supply_tip']='ក្បាលទឹកប្រភពត្រង់លំហូររចនា អានពីខ្សែកោងផ្គត់ផ្គង់។ ស្មើនឹងក្បាលទឹកប្រភពដែលបានបញ្ចូល ពេលខ្សែកោងរាបស្មើ (អាងស្តុក)។';
$ec_lang['bpn_supply1_h']='ក្បាលទឹកផ្គត់ផ្គង់ថេរ';
$ec_lang['lpn_main_menu']='បណ្ដាញផ្គត់ផ្គង់ទឹក';
$ec_lang['lpn_main_title']='ការធ្វើគំរូបណ្ដាញចែកចាយទឹកឥតគិតថ្លៃតាមអ៊ីនធឺណិត ដោយប្រើឧបករណ៍ដោះស្រាយ EPANET';
$ec_lang['lpn_main_desc']='ការវិភាគបណ្ដាញផ្គត់ផ្គង់ទឹក៖ គូរបណ្ដាញបំពង់រង្វិលបិទ ឬនាំចូលឯកសារ EPANET';
$ec_lang['lpn_title_units']='ខ្នាតវាស់ {units}';
$ec_lang['lpn_tool_select']='ជ្រើសរើស';
$ec_lang['lpn_tool_add_junction']='ថ្នាំង';
$ec_lang['lpn_tool_add_reservoir']='អាងស្តុក';
// A TANK is a separate asset from a reservoir (ROADMAP Task 248, 2026-08-14), not a
// reservoir with a level typed into it. A reservoir never runs down; a tank does. A
// steady-state solve cannot tell them apart, which is exactly why the two need different
// names on screen -- the difference is in what happens next, not in this instant.
$ec_lang['lpn_tool_add_tank']='ធុងទឹក';
$ec_lang['lpn_tool_add_pipe']='ខ្សែបំពង់';
$ec_lang['lpn_tool_add_pump']='ម៉ាស៊ីនបូម';
// A VALVE is a LINK, like a pipe and a pump -- it sits in the line between two nodes, not on a
// node (ROADMAP Task 248 phase 2, 2026-08-14). Four types are offered and the page names each one
// by what it does as well as by the abbreviation an engineer already knows, because the letters
// alone teach nobody and the words alone are longer than a modeller wants to read every time.
$ec_lang['lpn_tool_add_valve']='វ៉ាល់';
$ec_lang['lpn_tool_add_text']='អត្ថបទ';
// Junction and Pipe (Task 719): Tom's WaterCAD command, a junction, a pipe, a junction, a pipe, until Escape.
$ec_lang['lpn_tool_add_chain']='ខ្សែសង្វាក់ថ្នាំង-បំពង់';
$ec_lang['lpn_tool_vertices']='ចំណុចកំណត់';
// ---- CUSTOMERS: metered demands, lumped at the nearest node (ROADMAP Task 247) ----
// **THE FEATURE IS CALLED CUSTOMER AND NOTHING A PERSON READS SAYS METER** (Tom, 2026-09-18:
// *"This feature's name is Customer"*, and *"we are changing 'Meter' to 'Customer' all over in
// the interface"*). The key names still say meter and that is deliberate: renaming 26 translated
// files buys nothing a reader can see. A Customer is OURS -- EPANET has no such object, so there
// is no industry term to defer to. Everything hydraulic in these strings is EPANET's own word all
// the same -- demand, junction, pipe -- because inventing language an engineer does not recognise
// has been struck here three times. "Station along the pipe" is the survey word for a distance
// measured along a route, which is what it is.
$ec_lang['lpn_tool_add_meter']='អតិថិជន';
$ec_lang['lpn_tool_add_meter_tip']='ចុចចំណុចអតិថិជន បន្ទាប់មកការតភ្ជាប់របស់វា៖ តំណ ឬថ្នាំង។ តម្រូវការដែលអ្នកផ្ដល់ឲ្យអតិថិជនត្រូវបានបន្ថែមទៅថ្នាំងនៅចុងដែលនៅជិតបំផុតនៃតំណនោះ។';
$ec_lang['lpn_mode_add_meter']='អតិថិជន៖ ចុចលើកន្លែងដែលអតិថិជននៅ រួចចុចលើបំពង់ ឬថ្នាំងដែលបម្រើវា។ ឬចុច Esc ដើម្បីបោះបង់។';
$ec_lang['lpn_pane_tab_customers']='អតិថិជន';
// The Shape table (Task 779). Closed is a polygon's closure, not a pipe's or valve's status, so it
// is a key of its own and not lpn_field_closed: many languages use different words for the two.
// Points is the column of the Shape's points, "Shape S1, point 2" in lpn_snap_shape_point.
$ec_lang['lpn_pane_tab_shapes']='រូបគូរ';
$ec_lang['lpn_pane_shape_closed']='បិទ';
$ec_lang['lpn_pane_shape_points']='ចំណុច';
$ec_lang['lpn_customer_heading']='អតិថិជន {id}';
// ROADMAP Task 247. lpn_field_account and lpn_field_account_tip were DELETED 2026-09-19 (Tom:
// "Didn't I say to trash Account number since they can just make a Custom property for that or
// anything else?" and "Since Customer is a pseudo-node, what if we provide existing properties like
// Description and Tag instead of Account number? Then we aren't inventing something, and we incur no
// language debt."). A customer now carries lpn_field_desc and lpn_field_tag, the two identity
// strings every node and link already uses. Do not re-add an account key: a utility that wants a
// field of its own name makes a custom property.
$ec_lang['lpn_field_meter_demand']='តម្រូវការក្នុងមួយសេវា';
$ec_lang['lpn_field_meter_count']='ចំនួនសេវា';
$ec_lang['lpn_field_meter_total']='តម្រូវការសរុប';
$ec_lang['lpn_field_meter_total_tip']='សរុបដែលបន្ថែមទៅថ្នាំងដែលមានឈ្មោះខាងក្រោម។';
$ec_lang['lpn_field_meter_pipe']='ធាតុដែលបានភ្ជាប់';
$ec_lang['lpn_field_meter_pipe_suggest']='ធាតុដែលនៅជិតបំផុតគឺ {id}។ វាយបញ្ចូលលេខសម្គាល់របស់វានៅទីនេះដើម្បីភ្ជាប់អតិថិជននេះទៅវា។';
// Task 247, Tom, 2026-09-25: a service connected exactly to a node reads as a node, never as a
// pipe at station 0 or 100. Shown in place of lpn_field_meter_pipe/station/offset, never beside
// them (renderCustomerFields()).
$ec_lang['lpn_field_meter_node']='ភ្ជាប់ទៅ';
$ec_lang['lpn_field_meter_node_tip']='ថ្នាំងដែលអតិថិជននេះភ្ជាប់ទៅ។ អូសចំណុចតភ្ជាប់ទៅលើបំពង់មួយ ដើម្បីបម្រើវាពីចំណុចមួយតាមបណ្ដោយបំពង់នោះជំនួសវិញ។';
$ec_lang['lpn_meter_pipe_unknown']='គ្មានអ្វីនៅក្នុងគម្រោងនេះមានឈ្មោះ {id} ទេ ដូច្នេះអតិថិជននេះត្រូវបានទុកនៅកន្លែងដដែល។';
// ROADMAP Task 247. A customer's demand follows a pattern exactly as a junction's does, so the
// heading is the junction's own whole label reused and only the tip is new: what it says that the
// junction's does not is that the number the pattern multiplies is the TOTAL, count included.
$ec_lang['lpn_meter_pattern_unknown']='គ្មានលំនាំណាមួយនៅក្នុងគម្រោងនេះមានឈ្មោះ {id} ទេ ដូច្នេះអតិថិជននេះត្រូវបានទុកដដែល។';
$ec_lang['lpn_meter_placed']='អតិថិជន {id} ត្រូវបានបន្ថែម។ ការពិពណ៌នា និងតម្រូវការរបស់វាអាចវាយបញ្ចូលនៅក្នុងតារាងអតិថិជន ឬចុចលើវានៅក្នុងរបៀបជ្រើសរើសដើម្បីបើកប្រអប់របស់វា។';
$ec_lang['lpn_field_meter_pipe_tip']='ធាតុដែលសេវារបស់អតិថិជននេះភ្ជាប់ទៅ។ វាយបញ្ចូលលេខសម្គាល់របស់ធាតុផ្សេងមួយនៅទីនេះ ឬក្នុងតារាងអតិថិជនដើម្បីផ្លាស់ប្ដូរវា ឬអូសចំណុចតភ្ជាប់ទៅធាតុផ្សេងមួយ។';
$ec_lang['lpn_field_meter_station']='ចំណុចតាមបណ្ដោយបំពង់ (%)';
$ec_lang['lpn_field_meter_station_tip']='ចម្ងាយប៉ុន្មានតាមបណ្ដោយបំពង់ដែលសេវានេះភ្ជាប់ទៅ គិតជាភាគរយនៃបំពង់ គិតពីថ្នាំងទីមួយរបស់វាទៅដល់ថ្នាំងទីពីរ។ 0 គឺនៅចុងម្ខាង ហើយ 100 គឺនៅចុងម្ខាងទៀត។ រង្វង់នៅលើបំពង់ធ្វើដូចគ្នាដោយប្រើទ្រនិចចង្អុល។';
$ec_lang['lpn_field_meter_offset']='គម្លាតពីបំពង់';
$ec_lang['lpn_field_meter_offset_tip']='តម្លៃវិជ្ជមាននៅខាងស្ដាំបំពង់ ពេលក្រឡេកមើលពីថ្នាំងទីមួយរបស់វាទៅថ្នាំងទីពីរ។ ការវាយបញ្ចូលតម្លៃនៅទីនេះអាចផ្លាស់ទីអតិថិជនទៅម្ខាងទៀតនៃបំពង់មេ ហើយវាតែងតែធ្វើឲ្យបន្ទាត់សេវាកែងនឹងបំពង់មេ។';
$ec_lang['lpn_field_meter_lumped']='បន្ថែមទៅថ្នាំង';
$ec_lang['lpn_field_meter_lumped_tip']='ថ្នាំងដែលនៅជិតបំផុត; តម្រូវការរបស់អតិថិជននេះត្រូវបានបន្ថែមទៅទីនោះ។';
$ec_lang['lpn_node_customers']='តម្រូវការអតិថិជន';
$ec_lang['lpn_node_customers_tip']='បញ្ជីអតិថិជនដែលបានបន្ថែមនៅថ្នាំងនេះ (ព្រោះនេះជាថ្នាំងដែលនៅជិតបំផុត)។ តម្រូវការអតិថិជនគឺបន្ថែមលើតម្រូវការផ្សេងទៀតដែលរាយនៅទីនេះ។ អតិថិជនមួយត្រូវបានកែសម្រួលនៅកន្លែងវាស្ថិតនៅលើផែនទី ឬនៅក្នុងតារាងអតិថិជន។';
$ec_lang['lpn_node_customers_sum']='{total} {unit} ពីអតិថិជន ({n})';
$ec_lang['lpn_customer_detached']='⚠ អតិថិជននេះមិនបានភ្ជាប់ទៅបំពង់ណាមួយទេ ដូច្នេះតម្រូវការរបស់វាមិននៅក្នុងចម្លើយទេ។ លុបវាចោល ឬគូរបំពង់មួយ រួចផ្លាស់ទីអតិថិជនទៅលើវា។';
$ec_lang['lpn_customer_fixed_head']='⚠ ចុងដែលនៅជិតនៃបំពង់នោះមានផ្ទៃទឹកថេរមួយ ដូច្នេះតម្រូវការនេះមិនប៉ះពាល់ដល់ការក្លែងធ្វើទេ។';
$ec_lang['lpn_customer_node_inactive']='អតិថិជននេះត្រូវបានកំណត់ទៅថ្នាំងមួយដែលមិនសកម្មក្នុងសេណារីយ៉ូនេះ ដូច្នេះតម្រូវការរបស់វាមិនស្ថិតក្នុងការដោះស្រាយទេ។';
$ec_lang['lpn_customer_detached_count']='អតិថិជនដែលមិនបានភ្ជាប់ទៅបំពង់ ({n})។ តម្រូវការរបស់ពួកគេមិនត្រូវបានរាប់បញ្ចូលទេ។';
$ec_lang['lpn_meter_pick_pipe']='ឥឡូវជ្រើសរើសបំពង់ ឬថ្នាំងដែលបម្រើអតិថិជននេះ។ អតិថិជននៅកន្លែងដែលអ្នកបានដាក់វា។ ចុច Esc ដើម្បីបោះបង់។';
$ec_lang['lpn_inp_export_flat_customers']='ឯកសារ EPANET គ្មានអតិថិជនទេ។ តម្រូវការរបស់អតិថិជនក្នុងគម្រោងនេះ ({n}) ត្រូវបានសរសេរជាជួរតម្រូវការលើថ្នាំងដែលអតិថិជននីមួយៗត្រូវបានកំណត់ ដោយដាក់ឈ្មោះតាមស្លាកសម្គាល់របស់អតិថិជន។ ឯកសារមិនកត់ត្រាអតិថិជនខ្លួនឯងទេ៖ ទីតាំងរបស់វា បំពង់ដែលបម្រើវា កន្លែងតាមបណ្ដោយបំពង់ដែលសេវាភ្ជាប់ ឬចំនួនសេវាដែលវាតំណាង។ ព័ត៌មានទាំងនោះនៅក្នុងគម្រោង។ សូមរក្សាទុកឯកសារគម្រោងដើម្បីរក្សាវា។';

$ec_lang['lpn_area_hint_window_start']='ចុចលើជ្រុងមួយនៃបង្អួច។';
$ec_lang['lpn_area_hint_window_go']='ចុចលើជ្រុងម្ខាងទៀតដើម្បីបញ្ចប់។';
$ec_lang['lpn_area_hint_lasso_start']='ចុចចំណុចមួយដើម្បីចាប់ផ្ដើមរាងគ្រោង។';
$ec_lang['lpn_area_hint_lasso_go']='ផ្លាស់ទីដើម្បីគូររាងគ្រោង។ ចុចចំណុចចុងក្រោយដើម្បីបញ្ចប់។';
$ec_lang['lpn_area_hint_polygon_start']='ចុចជ្រុងដំបូងនៃផ្ទៃពហុកោណ។ ចុចទ្វេដងដើម្បីបញ្ចប់។';
$ec_lang['lpn_area_hint_polygon_go']='ចុចលើជ្រុងនីមួយៗ។ ចុចទ្វេដងលើជ្រុងចុងក្រោយដើម្បីបញ្ចប់។';
// Tom, 2026-09-08, his own sentence: *"Hold Shift during selection to preserve the existing
// selection set and toggle (add/remove) affected assets."* Reworded so "toggle" needs no gloss.
$ec_lang['lpn_area_hint_shift']='សង្កត់គ្រាប់ចុច Shift ខណៈកំពុងជ្រើសរើស ដើម្បីបន្តជាមួយការជ្រើសរើសដែលមានស្រាប់ ដោយបន្ថែម ឬដកអ្វីដែលអ្នកជ្រើសរើស (ត្រឡប់)។';
// On a finger a window or a lasso is press, drag, lift (Tom, 2026-09-08); the polygon keeps its
// taps and its own two sentences above.
$ec_lang['lpn_area_hint_touch_start']='ចុចលើផែនទី ហើយអូសព័ទ្ធជុំវិញអ្វីដែលអ្នកចង់បាន រួចលើកម្រាមដៃ។';
$ec_lang['lpn_area_hint_touch_go']='អូសព័ទ្ធជុំវិញអ្វីដែលអ្នកចង់បាន រួចលើកម្រាមដៃដើម្បីបញ្ចប់។';
// The bubble's own dismissal (Tom, 2026-09-08: *"we better make the area help bubble
// dismissable with a 'Show this' checkbox"*). His words, unchanged. The way back is the
// Settings row below, because a checkbox that hides the box it sits in cannot undo itself.
$ec_lang['lpn_area_hint_show']='បង្ហាញនេះ';
$ec_lang['lpn_multi_title']='បានជ្រើសរើស {n}';
$ec_lang['lpn_multi_varies']='ខុសៗគ្នា';
$ec_lang['lpn_multi_applied']='បានកំណត់ {prop} លើ {n}។';
$ec_lang['lpn_multi_no_fields']='ធាតុទាំងនេះគ្មានអ្វីអាចកំណត់ជាមួយគ្នានៅទីនេះទេ។';
$ec_lang['lpn_pane_pasted']='ក្រឡាដែលបានបិទភ្ជាប់ ({n})។ ក្រឡាដែលមិនបានផ្លាស់ប្ដូរ ({skipped})។';
// Added after "This network has none of these yet." on an empty table, which is where a paste lands.
$ec_lang['lpn_pane_paste_here']='ជ្រើសរើសតំបន់នេះ ហើយបិទភ្ជាប់ជួរដេកពីសៀវភៅបញ្ជីដើម្បីបន្ថែមពួកវា។';
// Asked before a paste as plain text (Ctrl+Shift+V, the one paste that can change IDs) would change the ID of {n} rows
// that already exist; the buttons are Paste and Cancel. Tom asked it to say what will happen (2026-12-21).
$ec_lang['lpn_pane_paste_ids_differ']='លេខសម្គាល់ដែលការបិទភ្ជាប់នេះផ្លាស់ប្ដូរ ({n})។ ចុចបិទភ្ជាប់ដើម្បីប្ដូរឈ្មោះជួរដេកទាំងនោះ។ ចុចបោះបង់ដើម្បីកុំឲ្យផ្លាស់ប្ដូរអ្វី។';
// A paste that would add rows is refused whole when any row fails. {reasons} is one or more of the
// Row sentences below, each naming the row of the pasted block, counted from 1.
$ec_lang['lpn_pane_paste_refused']='គ្មានអ្វីត្រូវបានបិទភ្ជាប់ទេ។ {reasons}';
$ec_lang['lpn_pane_paste_more']='ជួរដេកដែលមានបញ្ហាមិនបានបង្ហាញនៅទីនេះ៖ {n}។';
$ec_lang['lpn_pane_paste_no_id']='ជួរដេក {row}៖ ជួរដេកថ្មីមួយត្រូវការលេខសម្គាល់។';
$ec_lang['lpn_pane_paste_bad_id']='ជួរដេក {row}៖ លេខសម្គាល់ {id} មានដកឃ្លា ឬសញ្ញាសម្រង់នៅក្នុងវា។';
$ec_lang['lpn_pane_paste_id_taken']='ជួរដេក {row}៖ លេខសម្គាល់ {id} កំពុងប្រើរួចហើយ។';
$ec_lang['lpn_pane_paste_id_twice']='ជួរដេក {row}៖ លេខសម្គាល់ {id} ត្រូវបានប្រើពីរដងនៅក្នុងការបិទភ្ជាប់នេះ។';
// {first} and {second} are the project's two coordinate names, such as Latitude and Longitude.
$ec_lang['lpn_pane_paste_no_position']='ជួរដេក {row}៖ ថ្នាំងថ្មីមួយត្រូវការទាំង {first} និង {second}។';
$ec_lang['lpn_pane_paste_no_ends']='ជួរដេក {row}៖ តំណថ្មីមួយត្រូវការថ្នាំង ពី និងថ្នាំង ទៅ។';
$ec_lang['lpn_pane_paste_no_node']='ជួរដេក {row}៖ ថ្នាំង {id} មិនទាន់មាននៅឡើយទេ។ សូមបិទភ្ជាប់ថ្នាំងរបស់អ្នកមុនសិន រួចទើបតំណរបស់អ្នក។';
$ec_lang['lpn_pane_paste_same_ends']='ជួរដេក {row}៖ ថ្នាំង ពី និង ទៅ គឺជាថ្នាំងតែមួយ។';
// {text} is what was pasted and {col} is the column heading, with its unit, such as Diameter (in).
$ec_lang['lpn_pane_paste_bad_cell']='ជួរដេក {row}៖ {text} មិនមែនជា {col} ត្រឹមត្រូវទេ។';
// A new Text's position, the same rule paste-creates-rows gives a new node ({first}/{second} are
// the project's two coordinate names).
$ec_lang['lpn_pane_paste_text_no_position']='ជួរដេក {row}៖ អត្ថបទថ្មីមួយត្រូវការទាំង {first} និង {second}។';
// {id} is what the Text table's own Attached to cell named.
$ec_lang['lpn_pane_paste_no_anchor']='ជួរដេក {row}៖ {id} មិនមែនជាថ្នាំង ឬបំពង់នៅក្នុងបណ្ដាញនេះនៅឡើយទេ។ សូមបិទភ្ជាប់វាមុនសិន រួចទើបអត្ថបទនេះ។';
$ec_lang['lpn_pane_paste_customer_no_position']='ជួរដេក {row}៖ អតិថិជនថ្មីម្នាក់ត្រូវការទាំង {first} និង {second}។';
$ec_lang['lpn_pane_paste_shape_no_points']='ជួរដេក {row}៖ រូបគូរថ្មីត្រូវការចំណុចរបស់វា។';
// {pair} is the Points heading's own pair in this project's axis words: X/Y, N/E or Lat/Lon.
$ec_lang['lpn_pane_paste_shape_bad_points']='ជួរដេក {row}៖ {text} មិនមែនជាបញ្ជីចំណុចទេ។ សរសេរចំណុចនីមួយៗជា {pair} ដោយប្រើចំណុច (.) ជាសញ្ញាទសភាគ ហើយបំបែកចំណុចដោយ |។';
$ec_lang['lpn_pane_paste_shape_closed_few']='ជួរដេក {row}៖ រូបគូរបិទត្រូវការចំណុចយ៉ាងតិចបី។';
$ec_lang['lpn_pane_paste_no_customer_ref']='ជួរដេក {row}៖ អតិថិជនថ្មីម្នាក់ត្រូវការបំពង់ ឬថ្នាំងដែលបានភ្ជាប់មួយ។';
$ec_lang['lpn_pane_paste_no_pipe']='ជួរដេក {row}៖ បំពង់ {id} មិនទាន់មាននៅឡើយទេ។ សូមបិទភ្ជាប់បំពង់របស់អ្នកមុនសិន រួចទើបអតិថិជនរបស់អ្នក។';
$ec_lang['lpn_pane_paste_no_customer_node']='ជួរដេក {row}៖ ថ្នាំង {id} មិនទាន់មាននៅឡើយទេ។ សូមបិទភ្ជាប់ថ្នាំងរបស់អ្នកមុនសិន រួចទើបអតិថិជនរបស់អ្នក។';
$ec_lang['lpn_pane_paste_customer_node_no_pipe']='ជួរដេក {row}៖ ថ្នាំង {id} គ្មានបំពង់ណាមួយសម្រាប់អតិថិជនម្នាក់ភ្ជាប់ចូលទេ។';
$ec_lang['lpn_pane_filled']='ក្រឡាដែលបានបំពេញចុះក្រោម ({n})។ ក្រឡាដែលមិនបានផ្លាស់ប្ដូរ ({skipped})។';
$ec_lang['lpn_pane_filldown']='បំពេញចុះក្រោម';
$ec_lang['lpn_pane_delete_element']='លុបធាតុ';
$ec_lang['lpn_pane_delete_elements']='លុបធាតុទាំងនេះ';
$ec_lang['lpn_pane_fill_none']='គ្មានអ្វីនៅក្នុងជម្រើសនេះអាចបំពេញចុះក្រោមបានទេ។';
$ec_lang['lpn_pane_ctrlenter_filled']='ក្រឡាដែលបានបំពេញ ({n})។ ក្រឡាដែលមិនបានផ្លាស់ប្ដូរ ({skipped})។';
$ec_lang['lpn_pane_hide_col']='លាក់ជួរឈរនេះ';
$ec_lang['lpn_pane_hide_cols']='លាក់ជួរឈរទាំងនេះ';
$ec_lang['lpn_pane_show_all_cols']='បង្ហាញជួរឈរទាំងអស់';
$ec_lang['lpn_pane_sort_asc']='តម្រៀបឡើង';
$ec_lang['lpn_pane_sort_desc']='តម្រៀបចុះ';
$ec_lang['lpn_pane_manage_cols']='គ្រប់គ្រងជួរឈរ…';
$ec_lang['lpn_pane_manage_cols_title']='គ្រប់គ្រងជួរឈរ';
$ec_lang['lpn_pane_manage_cols_show']='បង្ហាញ';
$ec_lang['lpn_pane_manage_cols_up']='ផ្លាស់ទីឡើងលើ';
$ec_lang['lpn_pane_manage_cols_down']='ផ្លាស់ទីចុះក្រោម';
$ec_lang['lpn_pane_manage_cols_top']='ផ្លាស់ទីទៅដើម';
$ec_lang['lpn_pane_manage_cols_bottom']='ផ្លាស់ទីទៅចុង';
$ec_lang['lpn_pane_manage_cols_width']='ទទឹង (em)';
$ec_lang['lpn_pane_width_tip']='ទទឹងជួរឈរត្រូវបានរក្សាទុកក្នុងកម្មវិធីរុករកនេះ មិនមែនក្នុងគម្រោងទេ។ ចុចទ្វេដងលើខ្សែបែងចែកជួរឈរ ដើម្បីស្ដារទទឹងលំនាំដើម។';
$ec_lang['lpn_pane_colmenu_tip']='លាក់ ឬគ្រប់គ្រងជួរឈរ';
$ec_lang['lpn_tool_area_window']='ជ្រើសរើសបង្អួច';
$ec_lang['lpn_tool_area_lasso']='ជ្រើសរើសដោយខ្សែរូបភាព';
$ec_lang['lpn_tool_area_polygon']='ជ្រើសរើសពហុកោណ';
$ec_lang['lpn_tool_delete']='លុប';
$ec_lang['lpn_tool_zoom_extent']='ពង្រីកឲ្យសមនឹងអេក្រង់';
$ec_lang['lpn_tool_zoom_selection']='ពង្រីកទៅធាតុដែលបានជ្រើស';
$ec_lang['lpn_tool_zoom_window']='បង្អួចពង្រីក';
$ec_lang['lpn_zoom_in']='ពង្រីក';
$ec_lang['lpn_zoom_out']='បង្រួម';
$ec_lang['lpn_field_text_bold']='អក្សរដិត';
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
$ec_lang['lpn_field_text_anchor']='ភ្ជាប់ទៅ';
$ec_lang['lpn_field_text_align']='ការតម្រឹមផ្ដេក';
$ec_lang['lpn_field_text_align_left']='ខាងឆ្វេង';
$ec_lang['lpn_field_text_align_center']='កណ្ដាល';
$ec_lang['lpn_field_text_align_right']='ខាងស្ដាំ';
$ec_lang['lpn_field_text_valign']='ការតម្រឹមបញ្ឈរ';
$ec_lang['lpn_field_text_valign_top']='ខាងលើ';
$ec_lang['lpn_field_text_valign_middle']='កណ្ដាល';
$ec_lang['lpn_field_text_valign_bottom']='ខាងក្រោម';
$ec_lang['lpn_field_text_rotation']='មុំ (អង្សា)';
$ec_lang['lpn_field_text_match_pipe']='បង្វិលទៅតាមមុំនៃតំណជិតបំផុត';
$ec_lang['lpn_field_text_flip']='បង្វិល 180°';
// A Text object may follow a junction, reservoir or tank, or a station along a pipe, pump or
// valve (Task 502). This row names what it is following. OUR VOCABULARY: the element is a Text.
$ec_lang['lpn_field_text_attached']='ភ្ជាប់ជាប់នឹង';
// **THE TIP CARRIES THE MISSING ROWS** (Tom, 2026-09-08: *"in its properties, there are no
// alignment selectors. An old text does have alignment selectors."*). A Text placed near a node or
// a pipe follows it, and an attached Text is not offered the two alignment rows (his own 2026-08-18
// ruling: the leader decides). Nothing said so, so two Texts that look alike offered different
// controls; this row already states the attachment, so it is where the consequence belongs.
$ec_lang['lpn_field_text_attached_tip']='អត្ថបទនេះត្រូវបានដាក់នៅជិតធាតុមួយល្មមដើម្បីដើរតាមវា ដូច្នេះវាផ្លាស់ទីជាមួយធាតុនោះ ហើយមានបន្ទាត់នាំ។ អត្ថបទនៅលើបន្ទាត់នាំយកការតម្រឹមផ្ដេក និងបញ្ឈររបស់វាពីជ្រុងដែលវាស្ថិតនៅ ដែលជាមូលហេតុដែលជួរទាំងពីរនោះមិនត្រូវបានផ្ដល់ឲ្យនៅពេលវាភ្ជាប់ជាប់។';
// **A JUNCTION'S OWN EMITTER, THE ROW THAT WAS MISSING** (Task 191; Tom, 2026-09-08: *"emitter
// coeff. ... should be under Node properties."*). EPANET states the coefficient per junction and
// the exponent once for the whole model, which is why only the second had a control.
// runtime: units appended -- the page writes the flow and pressure unit tokens after the label, so
// the value names no unit itself.
$ec_lang['lpn_field_emitter']='មេគុណឧបករណ៍បាញ់';
$ec_lang['lpn_field_emitter_tip']='លំហូរបន្ថែមមួយដែលអាស្រ័យលើសម្ពាធ សម្រាប់ឧបករណ៍បាញ់ទឹក ច្រកចេញបើក ឬការលេចធ្លាយដែលបានធ្វើគំរូ។ លំហូរដែលវាបញ្ចេញគឺមេគុណនេះគុណនឹងសម្ពាធលើកជាស្វ័យគុណនៃឧបករណ៍បាញ់ ដែលកំណត់តែម្ដងសម្រាប់បណ្ដាញទាំងមូលនៅក្រោម ការកំណត់, ការគណនា, ធារាសាស្ត្រ។ ទុកឲ្យនៅទទេនៅលើថ្នាំងធម្មតាមួយ។';
$ec_lang['lpn_field_elev']='កម្ពស់';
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
$ec_lang['lpn_field_head']='ក្បាលទឹក';
// 'head' is a documented trap term in glossary.json (anatomical head; pressure). The tip says
// outright that it is a height and not a pressure, which is the exact confusion the glossary's
// avoid list guards against.
$ec_lang['lpn_field_head_tip']='កម្រិតផ្ទៃទឹកនៅក្នុងអាងស្តុក វាស់ជាកម្ពស់ មិនមែនជាសម្ពាធទេ។ ទុកទទេ ដើម្បីឲ្យផ្ទៃទឹកស្ថិតនៅកម្ពស់អាងស្តុក។';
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
$ec_lang['lpn_field_tank_base_elev']='កម្ពស់បាត';
$ec_lang['lpn_field_tank_base_elev_tip']='កម្ពស់បាតធុងទឹក ដែលជម្រៅទឹក និងទំហំត្រូវបានវាស់ពីទីនោះ។ ប្រសិនបើទុកទទេ បាតស្ថិតនៅកម្ពស់ដី។';
$ec_lang['lpn_tank_ground_elev_tip']='កម្ពស់ដីនៅធុងទឹក។ សម្ពាធនៅធុងទឹកត្រូវបានវាស់ពីទីនេះ ដូចនៅថ្នាំង។';
$ec_lang['lpn_field_tank_level']='ជម្រៅដំបូង';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_level_tip']='ជម្រៅទឹកនៅក្នុងធុងទឹក វាស់ឡើងលើពីបាតធុង។ ផ្ទៃទឹកគឺជាកម្ពស់បាតធុងបូកនឹងជម្រៅនេះ។';
$ec_lang['lpn_field_tank_minlevel']='ជម្រៅទឹកទាបបំផុត';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_minlevel_tip']='ជម្រៅទឹកដែលធុងទឹកត្រូវបានចាត់ទុកជាទទេ វាស់ឡើងលើពីបាតធុង។';
$ec_lang['lpn_field_tank_maxlevel']='ជម្រៅទឹកខ្ពស់បំផុត';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_maxlevel_tip']='ជម្រៅទឹកដែលធុងទឹកត្រូវបានចាត់ទុកជាពេញ វាស់ឡើងលើពីបាតធុង។';
$ec_lang['lpn_field_tank_diameter']='អង្កត់ផ្ចិតធុងទឹក';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_diameter_tip']='ទទឹងធុងទឹកពីចំហៀងមួយទៅចំហៀងមួយ។ វាមានខ្នាតវាស់ដូចខ្នាតវាស់កម្ពស់ មិនមែនខ្នាតវាស់អង្កត់ផ្ចិតបំពង់ទេ។ វាកំណត់ថាជម្រៅដែលបានផ្ដល់មួយផ្ទុកទឹកបានប៉ុន្មាន។';
// 'head' is a documented trap term in glossary.json. This tip names it as a level, which is the
// same guard lpn_field_head_tip carries for the reservoir.
// Edited by TGH 2026-09-07
$ec_lang['lpn_tank_head_tip']='កម្ពស់ផ្ទៃទឹកក្នុងធុងទឹក៖ កម្ពស់បាតបូកជម្រៅទឹក។';
$ec_lang['lpn_close']='បិទ';
// The corner buttons beside every standing box's X (Task 441). Each is an icon-only button, so the
// value is its name: the hover tip and the screen reader's label at once. Auto-hide is a toggle and
// says its state through aria-pressed, so one wording serves both states (AutoCAD's own word).
$ec_lang['lpn_dock_left']='ភ្ជាប់នៅខាងឆ្វេងនៃផែនទី';
$ec_lang['lpn_dock_right']='ភ្ជាប់នៅខាងស្ដាំនៃផែនទី';
$ec_lang['lpn_dock_float']='អណ្ដែត';
$ec_lang['lpn_dock_autohide']='លាក់ស្វ័យប្រវត្តិ';
// The property popup's own name, in its drag bar (Tom, 2026-09-08: *"maybe the right title is
// 'Properties'"*). It names the BOX, not the element in it: lpn_popup_title below the bar carries
// the element's id and its rename box, and the two are read one under the other.
$ec_lang['lpn_popup_boxtitle']='លក្ខណៈសម្បត្តិ';
// What a docked Properties box says while nothing is selected: it stays in its dock (Tom, 2026-10-07).
$ec_lang['lpn_popup_none']='គ្មានអ្វីត្រូវបានជ្រើសរើសទេ។ ជ្រើសរើសធាតុមួយនៅលើផែនទី ដើម្បីមើលលក្ខណៈសម្បត្តិរបស់វា។';
$ec_lang['lpn_empty_hint']='ប្រើម៉ឺនុយឯកសារ, គម្រោងថ្មី ដើម្បីបើកគំរូមួយ។ ឬចាប់ផ្ដើមដោយបន្ថែមអាងស្តុក ថ្នាំង និងបំពង់ពីរបារឧបករណ៍។';
// ROADMAP Task 647, Tom 2026-09-13: a project with elements, none of which the current view can
// see, reads exactly like a lost project unless something says otherwise. Shown in a centred
// overlay on the map (see #lpn_offscreen_notice in Looped-Network.php), paired with a "Zoom to
// fit" button that reuses lpn_tool_zoom_extent rather than a second copy of that string.
$ec_lang['lpn_offscreen_intact']='បណ្ដាញរបស់អ្នកនៅដដែល។';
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
$ec_lang['lpn_examples_welcome']='សូមស្វាគមន៍មកកាន់ការធ្វើគំរូបណ្ដាញផ្គត់ផ្គង់ទឹក ដោយប្រើឧបករណ៍ដោះស្រាយ EPANET';
$ec_lang['lpn_examples_heading']='បើកច្បាប់ចម្លងនៃគំរូមួយ';
$ec_lang['lpn_examples_sub']='គំរូនីមួយៗបើកជាច្បាប់ចម្លង។ កែសម្រួល និងរក្សាទុកវា ឬបើកច្បាប់ចម្លងថ្មីដើម្បីចាប់ផ្ដើមម្ដងទៀត។';
$ec_lang['lpn_examples_open']='បើក';
$ec_lang['lpn_examples_menu']='បើកគំរូ…';
$ec_lang['lpn_examples_blank']='ឬចាប់ផ្ដើមជាមួយផែនទីទទេ';
// The SAME exit, worded for the other way in, is lpn_close (Task 699 merged its own 'Close' key
// into it). Opened from File the user already has work on screen, so "start with a blank map"
// reads as "discard it" and they do not dare press the only button that leaves (Tom, 2026-08-17:
// "I can't back out of the gallery... I am forced to open an example"). Closing never touches a
// project either way.
$ec_lang['lpn_examples_size']='ថ្នាំង៖ {nodes}, តំណ៖ {links}';
$ec_lang['lpn_examples_failed']='មិនអាចផ្ទុកគំរូបានទេ។ សូមប្រើម៉ឺនុយឯកសារ, គម្រោងថ្មី ដើម្បីចាប់ផ្ដើមគំនូរមួយ។';
$ec_lang['lpn_examples_loading']='កំពុងផ្ទុកគំរូ…';
// Two new Help rows (Tom, 2026-08-14). "Fix something" is a VERB, which is the point: it invites
// the small correction people actually send -- a wrong word, a bad number -- rather than sounding
// like a request for money or code, which is what "Contribute" reads as to most visitors. It opens
// contact.php, the same place the old page-bottom invitation went.
$ec_lang['lpn_help_fix']='ជួសជុលអ្វីមួយ';
$ec_lang['lpn_help_notes']='កំណត់ចំណាំអំពីទំព័រនេះ';
$ec_lang['lpn_guide_about_heading']='អំពីម៉ាស៊ីនគណនានេះ';
$ec_lang['lpn_guide_group_from']='ពីម៉ឺនុយ {menu}';
$ec_lang['lpn_guide_menu_named']='ម៉ឺនុយ {menu}';
// **THE NEW BOX, TASK 745** (Tom, 2026-09-29: reorganize Help into three groups, with a new
// "Tables and Hotkeys" box gathering all table help and all keyboard shortcuts). One key names
// both the Help row and the box's own title bar, the same pattern lpn_help_notes already carries
// for the Notes box.
$ec_lang['lpn_help_hotkeys']='តារាង និងគ្រាប់ចុចផ្លូវកាត់';
// **THE USER GUIDE** (Tom, 2026-10-06: "Maybe items 2 and 3 combined into a simple User Manual or
// whatever the 2026 thing is?"; Ida's design). Names both the Help row and the box's title bar. It
// replaces lpn_help_hotkeys and the Help > Toolbar fly-out (lpn_help_icons, which still heads the
// box's Toolbar section).
$ec_lang['lpn_help_manual']='មគ្គុទ្ទេសក៍';
// The Guide's contents rail, its search, its Boxes section and the "?" in every box's title bar.
$ec_lang['lpn_guide_contents']='មាតិកា';
$ec_lang['lpn_guide_rail_hide']='លាក់មាតិកា';
$ec_lang['lpn_guide_rail_show']='បង្ហាញមាតិកា';
$ec_lang['lpn_guide_search']='ស្វែងរកក្នុងមគ្គុទ្ទេសក៍';
$ec_lang['lpn_guide_boxes_heading']='ប្រអប់';
$ec_lang['lpn_guide_boxes_intro']='ប្រអប់នីមួយៗអាចត្រូវបានផ្លាស់ទី ប្ដូរទំហំ ភ្ជាប់នៅខាងឆ្វេង ឬខាងស្ដាំនៃផែនទី ឬបិទ។ ? នៅរបារចំណងជើងរបស់ប្រអប់បើកជំនួយរបស់វា។';
// Tom's own wording, 2026-10-07 (his typo "to not" corrected). Below lpn_guide_boxes_intro.
$ec_lang['lpn_guide_boxes_autohide']='នៅពេលទ្រនិចចេញទៅ ប្រអប់ដែលគ្មានការផ្ដោតនឹងលាក់បន្ទាប់ពីពេលខ្លីមួយ។ ប្រអប់ដែលមានការផ្ដោតលាក់នៅពេលអ្នកចុចខាងក្រៅវា ចុច Esc ឬចុច Tab ចេញពីវា ខណៈទ្រនិចនៅកន្លែងផ្សេង។';
$ec_lang['lpn_guide_box_help']='ជំនួយសម្រាប់ប្រអប់នេះ';
// A Boxes entry whose box shares its name with a section of the Guide ("Screenshot"), in the Guide
// only, so its Contents list does not show one word twice. Keep {box} as it is.
$ec_lang['lpn_guide_box_named']='ប្រអប់ {box}';
// Above the Toolbar rows, shown only while some are dimmed (on a phone, or Calculate while
// Recalculate automatically is on): a grey name otherwise reads as a disabled button.
$ec_lang['lpn_guide_dimmed']='ឈ្មោះដែលស្រអាប់គឺជាប៊ូតុងដែលកំពុងត្រូវបានលាក់នៅលើរបារឧបករណ៍។';
// One entry in the Guide's Boxes section for each box, shown by the "?" in its title bar. Fire flow,
// Critical assets, and Demand scaling carry theirs in lpn_ff_intro and the keys that follow it.
$ec_lang['lpn_guide_text_popup']='បង្ហាញលក្ខណៈសម្បត្តិរបស់ធាតុដែលបានជ្រើសរើស ឬរបស់ធាតុជាច្រើនដែលបានជ្រើសរើស។ ប្រអប់នេះបើកនៅជាប់នឹងការជ្រើសរើស ឬនៅកន្លែងដែលវាត្រូវបានផ្លាស់ទីចុងក្រោយ។ តម្លៃដែលបានកែប្រែផ្លាស់ប្ដូរបណ្ដាញភ្លាមៗ ហើយស្លាកផែនទីរបស់ធាតុ និងផ្ទាំងតារាងត្រូវបានធ្វើបច្ចុប្បន្នភាពតាមវា។ លទ្ធផលដែលបានគណនាត្រូវបានបង្ហាញជាជួរដេកសម្រាប់អានតែប៉ុណ្ណោះ ហើយមិនអាចកែសម្រួលបានទេ។';
$ec_lang['lpn_guide_text_find_popup']='រកធាតុដែលបំពេញលក្ខខណ្ឌមួយ ដូចជាបំពង់ទាំងអស់ដែលតូចជាង 8 in. ឬថ្នាំងទាំងអស់ដែលមានសម្ពាធក្រោម 40 psi ហើយអាចប្ដូរលក្ខណៈសម្បត្តិមួយនៅលើធាតុទាំងអស់នោះក្នុងប្រតិបត្តិការតែមួយ។ ប្រើវាដើម្បីពិនិត្យគំរូមុនពេលដោះស្រាយ (កម្ពស់ដែលខ្វះ ឬអង្កត់ផ្ចិតដែលបញ្ចូលក្នុងឯកតាខុស) ដើម្បីរាយទីតាំងដែលមានបញ្ហាបន្ទាប់ពីដោះស្រាយ (សម្ពាធទាប ល្បឿនខ្ពស់) និងដើម្បីកែតែមួយលើធាតុជាច្រើន។\n\nបញ្ជី អ្វីត្រូវរក លក្ខណៈសម្បត្តិ លក្ខខណ្ឌ និង តម្លៃ បង្កើតលក្ខខណ្ឌមួយ ហើយសរសេរវាជាបន្ទាត់អត្ថបទក្នុងប្រអប់ សំណួរ។ បន្ទាត់នេះក៏អាចកែសម្រួលដោយផ្ទាល់បានដែរ ហើយបញ្ជីធ្វើតាម។ សំណួរដែលបញ្ជីមិនអាចបង្ហាញបាន ដូចជាលក្ខខណ្ឌពីរភ្ជាប់ដោយ OR លាក់បញ្ជី រហូតដល់ប៊ូតុង ប្រើប្រដាប់ត្រួតត្រាវិញ ត្រូវបានចុច។ ដើម្បីស្វែងរក ចុច Enter ក្នុងប្រអប់ សំណួរ ឬចុចប៊ូតុង រក។';
$ec_lang['lpn_guide_text_settings_box']='រក្សាការកំណត់នៃគម្រោងដែលបានបើក និងនៃកម្មវិធីរុករកនេះ ដែលរៀបចំជាផ្នែក។ ជ្រើសរើស ទឹក, ការកំណត់ ដើម្បីបើកវា។ ប៊ូតុងពីរ គឺ កំណត់ឡើងវិញតម្លៃលំនាំដើម និង លុបអ្វីៗទាំងអស់នៅលើទំព័រនេះ កំណត់ការកំណត់ទាំងនោះឡើងវិញ។ ប្រអប់នេះអាចស្វែងរកបាន៖ វាយពាក្យមួយ ឬច្រើនក្នុង ស្វែងរកការកំណត់ ដើម្បីរាយតែការកំណត់ដែលនិយាយពីពាក្យទាំងនោះទាំងអស់។ ទីតាំង និងទំហំរបស់ប្រអប់នេះត្រូវបានរក្សាទុកក្នុងកម្មវិធីរុករកនេះតែប៉ុណ្ណោះ។';
$ec_lang['lpn_guide_text_library_box']='រក្សាលំនាំ ខ្សែកោង ប្រភេទបំពង់ បញ្ជីគ្រឿងបំពង់ ច្បាប់ត្រួតពិនិត្យ និងក្បួនរបស់គម្រោង មួយផ្នែកសម្រាប់ម្នាក់ៗ។ ជ្រើសរើស ទឹក, បណ្ណាល័យ ដើម្បីបើកវា។ ធាតុមួយសំដៅទៅលំនាំ ខ្សែកោង ប្រភេទបំពង់ ឬបញ្ជីគ្រឿងបំពង់ដោយលេខសម្គាល់របស់ធាតុនោះ ហើយធាតុនោះត្រូវបានបង្កើត កែសម្រួល និងលុបនៅទីនេះ។ ទាំងអស់ត្រូវបានរក្សាទុកជាមួយគម្រោង ហើយ ត្រឡប់ក្រោយ ត្រឡប់ការកែសម្រួលដែលបានធ្វើនៅទីនេះ។ ទីតាំង និងទំហំរបស់ប្រអប់ត្រូវបានរក្សាទុកក្នុងកម្មវិធីរុករកនេះតែប៉ុណ្ណោះ។';
$ec_lang['lpn_guide_text_energy_box']='រាយការណ៍ការប្រើប្រាស់ថាមពល ថាមពលកំពូល និងថ្លៃដើមរបស់ម៉ាស៊ីនបូមនីមួយៗ លើការក្លែងធ្វើរយៈពេលបន្តបន្ទាប់ចុងក្រោយ ដោយប្រើប្រសិទ្ធភាពរបស់ម៉ាស៊ីនបូមនីមួយៗ និងតម្លៃថាមពលដែលបានកំណត់ក្រោម ការកំណត់ ថាមពល។ វាត្រូវការ រយៈពេលដំណើរការសរុប ក្នុងការកំណត់ និងបណ្ដាញដែលបានដោះស្រាយ។ វាមិនផ្លាស់ប្ដូរបណ្ដាញទេ។';
$ec_lang['lpn_guide_text_contour_box']='គ្រប់គ្រងផែនទីបន្ទាត់ស្មើតម្លៃដែលគូរលើផែនទីពីលក្ខណៈសម្បត្តិថ្នាំងដែលបានជ្រើសក្នុង ដាក់ពណ៌ថ្នាំងតាម តាមគម្រោងពណ៌ដែលបានជ្រើសក្នុង ការកំណត់, ការមើលឃើញទិន្នន័យ, ពណ៌ថ្នាំង៖ ការបំពេញ និងភាពស្រអាប់របស់វា ចម្ងាយដែលពណ៌លាតសន្ធឹងចេញពីបំពង់នីមួយៗ និងចន្លោះ និងស្លាកនៃបន្ទាត់ស្មើតម្លៃ។ ពេលជ្រើសរើស គ្មានពណ៌ គ្មានលក្ខណៈសម្បត្តិត្រូវគ្រោង ហើយគ្មានអ្វីត្រូវបានគូរទេ។ បង្ហាញផ្ទាំងគ្រោង គូរ ឬលាក់ផ្ទាំងគ្រោង ហើយមិនផ្លាស់ប្ដូរការកំណត់ផ្សេងទៀតទេ ពណ៌ថ្នាំងនៅដដែល។ វាផ្លាស់ប្ដូរតែការបង្ហាញ មិនមែនបណ្ដាញទេ។';
$ec_lang['lpn_guide_text_scncmp_box']='ដោះស្រាយគ្រប់សេណារីយ៉ូដែលបានធីកក្នុង កម្មវិធីគ្រប់គ្រងសេណារីយ៉ូ ទាំងអស់លើកលែងតែការធីកត្រូវបានដោះចេញ ពីច្បាប់ចម្លងនៃគំនូរ ហើយរៀបជាតារាងសម្រាប់សេណារីយ៉ូនីមួយៗ នូវចំនួនតម្លៃផ្ទាល់ខ្លួន កត្តាគុណតម្រូវការ រយៈពេលដំណើរការសរុប ចន្លោះពេលធារាសាស្ត្រ សម្ពាធទាបបំផុត និងល្បឿនខ្ពស់បំផុត។ ជ្រើសរើស ទឹក, របាយការណ៍, ការប្រៀបធៀបសេណារីយ៉ូ ដើម្បីបើកវា។ ការប្រៀបធៀបចាប់ផ្ដើមពេលវាបើក ហើយចាប់ផ្ដើមម្ដងទៀតបន្ទាប់ពីការកែសម្រួលនីមួយៗ ខណៈដែលវានៅបើក។\n\nវាមិនផ្លាស់ប្ដូរគម្រោងទេ ហើយសេណារីយ៉ូដែលកំពុងបើកនៅដដែល។';
$ec_lang['lpn_guide_text_rptbox']='បង្ហាញរបាយការណ៍អត្ថបទដែលសរសេរដោយម៉ាស៊ីន EPANET សម្រាប់ការក្លែងធ្វើរយៈពេលបន្តបន្ទាប់ចុងក្រោយ រួមទាំងការព្រមាន និងសេចក្តីសង្ខេបបណ្ដាញ។ ការក្លែងធ្វើរយៈពេលបន្តបន្ទាប់នីមួយៗជំនួសវា ការដោះស្រាយនៅពេលតែមួយមិនជំនួសទេ ហើយការកែសម្រួលទុករបាយការណ៍មុននៅនឹងកន្លែង។';
$ec_lang['lpn_guide_text_status_box']='រាយតាមលំដាប់ពេលវេលា រាល់ការផ្លាស់ប្ដូរក្នុងការក្លែងធ្វើរយៈពេលបន្តបន្ទាប់ចុងក្រោយ៖ ម៉ាស៊ីនបូម វ៉ាល់ ឬបំពង់បើក ឬបិទ ធុងទឹកចាប់ផ្ដើមបំពេញ ឬបន្ទោរបង់ ឬពេញ ឬទទេ និងជំហានពេលវេលាណាមួយដែលមិនបានប្រសព្វគ្នាពេញលេញ។ មានតែការផ្លាស់ប្ដូរប៉ុណ្ណោះដែលត្រូវបានរាយ មិនមែនគ្រប់ជំហានពេលវេលាទេ។';
$ec_lang['lpn_guide_text_full_box']='រាយគ្រប់ថ្នាំង និងគ្រប់តំណនៅគ្រប់ជំហានពេលវេលារាយការណ៍ ក្នុងឯកតាដែលបង្ហាញលើផ្ទាំងតារាង។ បើគ្មានការក្លែងធ្វើរយៈពេលបន្តបន្ទាប់ វាបង្ហាញដំណោះស្រាយបច្ចុប្បន្ននៅពេលតែមួយ។ ទាញយក ចម្លង ឬបោះពុម្ពមានគ្រប់ជំហានពេលវេលា ហើយតារាងបង្ហាញម្ដងមួយ។';
$ec_lang['lpn_guide_text_calib_box']='ប្រៀបធៀបឯកសារនៃការវាស់នៅវាល ជាមួយលទ្ធផលដែលបានគណនានៅទីតាំង និងពេលវេលាដូចគ្នា ឯកសារមួយសម្រាប់ប៉ារ៉ាម៉ែត្រនីមួយៗ។ ឯកសារត្រូវបានរក្សាទុកសម្រាប់សម័យបច្ចុប្បន្នតែប៉ុណ្ណោះ ហើយមិនត្រូវបានរក្សាទុកជាមួយគម្រោងទេ។';
$ec_lang['lpn_guide_text_hotkeys_popup']='មគ្គុទ្ទេសក៍។ ផ្នែករបស់វាគឺ ការប្រើមគ្គុទ្ទេសក៍ របារឧបករណ៍ ម៉ឺនុយ ផែនទី រូបថតអេក្រង់ តារាង ប្រអប់ អំពីម៉ាស៊ីនគណនានេះ និង កំណត់ចំណាំអំពីទំព័រនេះ។ របារឧបករណ៍ និង ម៉ឺនុយ រាយគ្រប់ប៊ូតុងរបារឧបករណ៍ និងជួរដេកម៉ឺនុយជាមួយផ្លូវកាត់ក្តារចុចរបស់វា ប្រអប់ មានធាតុសម្រាប់ប្រអប់នីមួយៗ ហើយផ្នែកផ្សេងទៀតបញ្ជាក់ពីអ្វីដែលទំព័រធ្វើ។ ការជ្រើសរើសជួរដេកមួយបង្ហាញកន្លែងដែលការគ្រប់គ្រងនោះនៅ ហើយមិនដំណើរការវាទេ។ ចុច Ctrl+K ដើម្បីស្វែងរក ឬចុច / ពេលមគ្គុទ្ទេសក៍មានការផ្ដោត។ Ctrl+K មិនស្វែងរកទេ ពេលសំណួរមួយកំពុងបើក។';
// The Find and replace chapter beyond its opening paragraphs, in the Guide's Boxes section
// (Tom, 2026-10-07). Each _def is HTML: keep the tags. A query inside <code> runs as written in
// English on a page in any language; translate it with the words the Find box shows in your
// language, or leave it in English. Asset IDs (60, 247, 330) and the numbers are measured on Net1
// and Net3 by dev/lpn-spike/user-guide-find-harness.js: never change them in translation.
$ec_lang['lpn_guide_find_query_term']='ភាសាសំណួរ';
$ec_lang['lpn_guide_find_query_def']='<table class="lpn-notes-table"><tbody><tr><td><code>Scope.Property condition value</code></td><td>លក្ខខណ្ឌមួយ។ វិសាលភាពគឺ ទាំងអស់ ថ្នាំង អាងស្តុក ធុងទឹក បំពង់ ម៉ាស៊ីនបូម វ៉ាល់ អត្ថបទ អតិថិជន ឬ ប្រភព។ លក្ខណៈសម្បត្តិគឺធាតុណាមួយក្នុងបញ្ជី <strong>លក្ខណៈសម្បត្តិ</strong> សម្រាប់វិសាលភាពនោះ។</td></tr><tr><td>លក្ខខណ្ឌ</td><td>ស្មើនឹង ធំជាង តូចជាង មាន ខ្ពស់បំផុត n ទាបបំផុត n និង ទទេ។ មាន អនុវត្តចំពោះអត្ថបទតែប៉ុណ្ណោះ។ ក្នុង ខ្ពស់បំផុត n និង ទាបបំផុត n n ជាចំនួន ដូចក្នុង ខ្ពស់បំផុត 5។ ប្រសិនបើប្រអប់ <strong>តម្លៃ</strong> ទទេ ឬ n ជាអក្សរ n ខ្លួនឯង ដូចក្នុង <code>Pipe.Velocity n highest</code> ធាតុ 10 ត្រូវបានរាយ។ ទទេ រកធាតុដែលគ្មានតម្លៃសម្រាប់លក្ខណៈសម្បត្តិ។ ការតភ្ជាប់មានលក្ខខណ្ឌបួន ហើយមិនយកតម្លៃទេ។</td></tr><tr><td>តម្លៃ</td><td>លេខត្រូវបានបញ្ចូលដោយគ្មានឯកតា ក្នុងឯកតាដែលបង្ហាញក្នុង <strong>លក្ខណៈសម្បត្តិ</strong> និងលើផ្ទាំង<strong>តារាង</strong>៖ 40 មិនមែន 40 psi។ អត្ថបទ រួមទាំងលេខសម្គាល់ ត្រូវបានដាក់ក្នុងសញ្ញាអញ្ញប្រកាសតែមួយ ឬពីរ៖ <code>\'60\'</code>។</td></tr><tr><td>AND, OR និងវង់ក្រចក</td><td>AND ត្រូវបានគណនាមុន OR ហើយវង់ក្រចកដាក់លក្ខខណ្ឌជាក្រុម។ NOT មិនមានទេ។</td></tr><tr><td>ការប្រកប</td><td>ពាក្យមិនប្រកាន់អក្សរធំតូចទេ។ ពាក្យអង់គ្លេសត្រូវបានទទួលយកក្នុងគ្រប់ភាសា ដូច្នេះសំណួរដែលចម្លងពីមគ្គុទ្ទេសក៍នេះដំណើរការលើទំព័រក្នុងភាសាណាក៏បាន។</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_examples_term']='ឧទាហរណ៍លើ Net3';
$ec_lang['lpn_guide_find_examples_def']='<p>បើកឧទាហរណ៍ Net3 ដើម្បីធ្វើតាម។ សម្ពាធជា psi ហើយល្បឿនជា ft/s។</p><table class="lpn-notes-table"><tbody><tr><td><code>Everything.ID equal to \'60\'</code></td><td>ថ្នាំង 60 និងបំពង់ 60។ ថ្នាំងមួយ និងបំពង់មួយអាចមានលេខសម្គាល់ដូចគ្នា ដូច្នេះការស្វែងរកលេខសម្គាល់ក្រោម ទាំងអស់ អាចត្រឡប់ធាតុច្រើនជាងមួយ។</td></tr><tr><td><code>Junction.Pressure below 40</code></td><td>ថ្នាំង 10, 40, 50, 20 និង 153 សម្ពាធទាបបំផុតមុន។ ថ្នាំង 10 នៅ -0.6 psi ជាសម្ពាធអវិជ្ជមានដែលត្រូវពិនិត្យឡើងវិញ។</td></tr><tr><td><code>Pipe.Velocity 5 highest</code></td><td>បំពង់ 60, 125, 329, 123 និង 149 ល្បឿនខ្ពស់បំផុតមុន។ បំពង់ 60 ដឹក 9.3 ft/s។</td></tr><tr><td><code>Junction.Pressure below 20 OR Pipe.Velocity above 5</code></td><td>ថ្នាំង 10, 20, 40 និង 50 និងបំពង់ 60, 125 និង 329៖ សម្ពាធទាប និងល្បឿនខ្ពស់ក្នុងបញ្ជីតែមួយ។</td></tr><tr><td><code>Junction.Pressure below 40 AND Junction.Elevation above 100</code></td><td>ថ្នាំង 10, 20, 40 និង 50 ជាសម្ពាធទាបនៅលើដីខ្ពស់។ លក្ខខណ្ឌទាំងពីរត្រូវតែអនុវត្តចំពោះប្រភេទធាតុតែមួយ៖ <code>Junction.Pressure below 40 AND Pipe.Velocity above 3</code> មិនត្រូវនឹងអ្វីទេ ព្រោះគ្មានធាតុណាជាទាំងថ្នាំង និងបំពង់ទេ។</td></tr><tr><td><code>Pipe.Closed equal to \'closed\'</code></td><td>បំពង់ 330 ជាបំពង់តែមួយដែលបិទក្នុងឯកសារ Net3។</td></tr><tr><td><code>Junction.Connectivity no open path to a source</code></td><td>គ្មានអ្វីទេ ដូចឯកសារដែលបានចែកចាយ។ ជាមួយបំពង់ 247 បិទ (មើល ជំនួស និងត្រឡប់ក្រោយ) ថ្នាំង 215, 217, 219 និង 225៖ ថ្នាំងដែលការបែកបំពង់ 247 នឹងទុកដោយគ្មានការផ្គត់ផ្គង់។ ការធ្វើបែបនេះម្ដងទៀតសម្រាប់បំពង់នីមួយៗគឺជាការវិភាគភាពសំខាន់។</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_results_term']='លទ្ធផល ការជ្រើសរើស និងតារាង';
$ec_lang['lpn_guide_find_results_def']='<p>ធាតុដែលត្រូវគ្នាត្រូវបានរាយនៅខាងក្រោមប៊ូតុង <strong>រក</strong>។ ធំជាង និង ខ្ពស់បំផុត n រាយតម្លៃខ្ពស់បំផុតមុន តូចជាង និង ទាបបំផុត n រាយតម្លៃទាបបំផុតមុន ហើយលក្ខខណ្ឌផ្សេងទៀតរាយតាមតម្លៃដែលរកឃើញ បន្ទាប់មកតាមលេខសម្គាល់។ សំណួរដែលមាន AND ឬ OR រាយថ្នាំង បន្ទាប់មកតំណ ម្នាក់ៗតាមលេខសម្គាល់។ ការត្រូវគ្នាតែមួយត្រូវបានបង្ហាញលើផែនទីភ្លាមៗ។ ជ្រើសរើសជួរដេកមួយដើម្បីដាក់ផែនទីនៅចំកណ្ដាលធាតុនោះ។ បើគ្មានអ្វីត្រូវបានជ្រើសរើស ធាតុក៏ត្រូវបានជ្រើសរើសដែរ បើមាន ធាតុត្រូវបានគូសបញ្ជាក់ ហើយការជ្រើសរើសមិនប្ដូរទេ។ Shift+click ឬ Ctrl+click ជួរដេកមួយដើម្បីបន្ថែមវាទៅការជ្រើសរើស ឬដកវាចេញ។ ប៊ូតុង <strong>រក</strong> មិនជ្រើសរើសការត្រូវគ្នាទាំងអស់ដោយខ្លួនឯងទេ។</p><p>ប៊ូតុង <strong>ត្រងក្នុងតារាងបច្ចុប្បន្ន</strong> អនុវត្តសំណួរដូចគ្នាទៅផ្ទាំង<strong>តារាង</strong>។ តារាងនីមួយៗដែលសំណួរអនុវត្តបង្ហាញតែជួរដេកដែលត្រូវគ្នា ជាមួយសំណួរ និងចំនួនជួរដេកនៅខាងលើ។ ដើម្បីជ្រើសរើសការត្រូវគ្នាទាំងអស់លើផែនទី ជ្រើសរើសជួរដេកទាំងនោះ ហើយជ្រើស <strong>ជ្រើសរើសលើផែនទី</strong> ពីម៉ឺនុយចុចស្ដាំ។ តម្រងតារាងមិនត្រូវបានរក្សាទុកជាមួយគម្រោងទេ ហើយបញ្ចប់ពេលទំព័រត្រូវបានផ្ទុកឡើងវិញ។ ជួរដេកដែលត្រូវបានកែរហូតមិនត្រូវគ្នាទៀតនៅក្នុងតារាង ស្រអាប់ និងមានសញ្ញាព្រមាន រហូតដល់ប៊ូតុង <strong>ត្រងក្នុងតារាងបច្ចុប្បន្ន</strong> ត្រូវបានចុចម្ដងទៀត។</p>';
$ec_lang['lpn_guide_find_replace_term']='ជំនួស និងត្រឡប់ក្រោយ';
$ec_lang['lpn_guide_find_replace_def']='<p>ផ្នែក <strong>ប្ដូរអ្វីដែលបានរកឃើញ</strong> នៃប្រអប់សរសេរលក្ខណៈសម្បត្តិមួយលើគ្រប់ធាតុដែលសំណួររកឃើញ។ ជ្រើសលក្ខណៈសម្បត្តិក្នុងបញ្ជី <strong>លក្ខណៈសម្បត្តិត្រូវប្ដូរ</strong> បញ្ចូលតម្លៃថ្មីក្នុងប្រអប់ <strong>តម្លៃថ្មី</strong> ក្នុងឯកតាដែលបង្ហាញ ហើយចុចប៊ូតុង <strong>ជំនួស</strong>។ បន្ទាប់មកប្រអប់ប្រាប់ចំនួនធាតុដែលនឹងផ្លាស់ប្ដូរ មិនរាប់ធាតុដែលមានតម្លៃថ្មីរួចហើយ។ ចុចប៊ូតុង <strong>ប្ដូរពួកវា</strong> ដើម្បីអនុវត្តការផ្លាស់ប្ដូរ ឬ <strong>បោះបង់</strong>។ ការ<strong>ត្រឡប់ក្រោយ</strong>ម្ដងដកចេញការជំនួសទាំងមូល។</p><p>ឧទាហរណ៍លើ Net1៖ <code>Pipe.Diameter below 10</code> រកឃើញបំពង់ 31, 122, 113 និង 121។ ជ្រើស <strong>អង្កត់ផ្ចិត</strong> បញ្ចូល 10 ហើយចុច <strong>ជំនួស</strong>៖ ប្រអប់បង្ហាញ "ប្ដូរធាតុ 4?"។ ចុច <strong>ប្ដូរពួកវា</strong> ដើម្បីកំណត់បំពង់ទាំងបួនទៅ 10 in.។ ការ<strong>ត្រឡប់ក្រោយ</strong>ម្ដងប្ដូរពួកវាត្រឡប់ទៅ 6 និង 8 in.។</p><p>ឧទាហរណ៍លើ Net3៖ <code>Pipe.ID equal to \'247\'</code> រកឃើញបំពង់ 247។ ជ្រើស <strong>បិទ</strong> ក្នុងបញ្ជី <strong>លក្ខណៈសម្បត្តិត្រូវប្ដូរ</strong> ជ្រើស <strong>បិទ</strong> ម្ដងទៀតក្នុងបញ្ជី <strong>តម្លៃថ្មី</strong> ហើយចុច <strong>ជំនួស</strong> បន្ទាប់មក <strong>ប្ដូរពួកវា</strong> ដើម្បីបិទបំពង់សម្រាប់ឧទាហរណ៍ការតភ្ជាប់ខាងលើ។ <strong>ត្រឡប់ក្រោយ</strong>បើកវាម្ដងទៀត។</p><p><strong>ជំនួស</strong>ត្រូវការប្រភេទធាតុតែមួយ ដូច្នេះក្រោម ទាំងអស់ ជ្រើសប្រភេទធាតុជាមុនក្នុងបញ្ជី <strong>អ្វីត្រូវរក</strong>។ ក្នុងសេណារីយ៉ូក្រៅពី មូលដ្ឋាន ការជំនួសត្រូវបានរក្សាទុកក្នុងសេណារីយ៉ូនោះ ដូចការកែដូចគ្នាក្នុង <strong>លក្ខណៈសម្បត្តិ</strong>។ កន្លែងដែលកម្ពស់ Mapbox មាន <strong>កម្ពស់</strong>អាចត្រូវបានជំនួសពី Mapbox DEM ជំនួសតម្លៃដែលវាយ។</p>';
$ec_lang['lpn_guide_find_notes_def']='<ul><li>តម្លៃត្រូវបានប្រៀបធៀបដោយភាពជាក់លាក់ពេញលេញ ហើយរាយដល់ខ្ទង់ទសភាគបួន។ ស្មើនឹង កម្រត្រូវនឹងលទ្ធផលដែលបានគណនាណាស់ ដូច្នេះប្រើ ធំជាង និង តូចជាង។</li><li>សម្ពាធ ក្បាលទឹក លំហូរ ល្បឿន និងលទ្ធផលផ្សេងទៀតគឺជារបស់ការគណនាចុងក្រោយ។ ពេលការកំណត់ <strong>គណនាឡើងវិញដោយស្វ័យប្រវត្តិ</strong> ត្រូវបានសម្អាត វាពិពណ៌នាបណ្ដាញដូចដែលវាជានៅ <strong>ដំណើរការ</strong> ចុងក្រោយ។</li><li>ធំជាង និង តូចជាង លើអត្ថបទប្រើលំដាប់វចនានុក្រម ជាមួយលេខតាមលំដាប់លេខ៖ លើ Net1 <code>Junction.ID above \'20\'</code> រកឃើញថ្នាំង 21, 22, 23, 31 និង 32។</li><li>ក្រោម <strong>ទាំងអស់</strong> មានតែ លេខសម្គាល់ <strong>ការពិពណ៌នា</strong> <strong>ស្លាកសម្គាល់</strong> និង <strong>ការតភ្ជាប់</strong> ប៉ុណ្ណោះដែលផ្ដល់ជូន។ ជ្រើសប្រភេទធាតុក្នុងបញ្ជី <strong>អ្វីត្រូវរក</strong> ដើម្បីមើលបញ្ជីលក្ខណៈសម្បត្តិពេញលេញរបស់វា។</li><li>ធាតុអត្ថបទមិនមានលេខសម្គាល់ទេ។ <strong>ស្វែងរក</strong>វាតាមពាក្យរបស់វា ដូចក្នុង <code>Text.Text contains \'pump\'</code>។</li><li>លក្ខខណ្ឌ <strong>ការតភ្ជាប់</strong> បួនសម្រាប់ថ្នាំងគឺ គ្មានតំណភ្ជាប់នៅថ្នាំង គ្មានតំណភ្ជាប់បើកនៅថ្នាំង គ្មានផ្លូវតំណភ្ជាប់ទៅប្រភព និង គ្មានផ្លូវបើកទៅប្រភព។ ប្រភពគឺអាងស្តុក ឬធុងទឹក។</li></ul>';
// The Scenarios chapter, in the entry for the Scenario manager box (Task 785). Written from the code of
// feat/bentley-interop and held by dev/lpn-spike/user-guide-scenarios-harness.js. The box's own help
// (lpn_sm_help, Tom's wording of 2026-10-16) comes first in the entry; nothing here restates or
// contradicts it. Terms follow the Find and replace chapter's pattern.
$ec_lang['lpn_guide_scn_use_term']='សេណារីយ៉ូប្រើសម្រាប់អ្វី';
$ec_lang['lpn_guide_scn_use_def']='<p>សេណារីយ៉ូរក្សាទុករចនាសម្ព័ន្ធ ទិដ្ឋភាព ឬស្ថានភាពជាច្រើននៅក្នុងគម្រោងតែមួយ ដូចជាថ្ងៃមធ្យម ថ្ងៃអតិបរមា ម៉ោងកំពូល តួលេខបទបង្ហាញរបាយការណ៍ បំពង់មេមួយដែលឈប់ដំណើរការ ឬការជំនួសដែលបានស្នើ។ បណ្ដាញត្រូវបានគូរតែម្ដងក្នុងសេណារីយ៉ូ មូលដ្ឋាន។ សេណារីយ៉ូផ្សេងទៀតទាំងអស់រក្សាតែតម្លៃផ្ទាល់ខ្លួនរបស់វា គឺតម្លៃដែលខុសពីសេណារីយ៉ូដែលវាទទួលមរតក ហើយអានអ្វីៗផ្សេងទៀតពីសេណារីយ៉ូនោះ។ ដូច្នេះការកែសម្រួលមូលដ្ឋានទៅដល់គ្រប់សេណារីយ៉ូដែលមិនទាន់មានតម្លៃផ្ទាល់ខ្លួនសម្រាប់តម្លៃនោះ។</p><p>គម្រោងថ្មីចាប់ផ្ដើមជាមួយសេណារីយ៉ូដែលរៀបចំជាស្រេចប្រាំមួយ៖ 1. តេស្តលំហូរ៖ ឋិតិ 2. តេស្តលំហូរ៖ កណ្ដាល 3. តេស្តលំហូរ៖ អតិបរមា 4. ថ្ងៃមធ្យម 5. ថ្ងៃអតិបរមា និង 6. ម៉ោងកំពូល។ ពួកវាជាសេណារីយ៉ូធម្មតាដែលអាចប្ដូរឈ្មោះ កែសម្រួល និងលុបបាន។ នីមួយៗចាប់ផ្ដើមជាមួយតម្លៃផ្ទាល់ខ្លួនមួយ គឺកត្តាគុណតម្រូវការរបស់វា៖ 1 សម្រាប់តេស្តលំហូរ និងថ្ងៃមធ្យម 2 សម្រាប់ថ្ងៃអតិបរមា និង 3 សម្រាប់ម៉ោងកំពូល។ កត្តាគុណទាំងនោះជាតម្លៃបណ្ដោះអាសន្នដែលត្រូវជំនួសដោយតម្លៃសម្រាប់ប្រព័ន្ធដែលកំពុងធ្វើគំរូ។ គម្រោងដែលបានបើកពីឯកសារ រួមទាំងឧទាហរណ៍នីមួយៗ ឬដែលបាននាំចូលពីឯកសារ EPANET មានតែ មូលដ្ឋាន ប៉ុណ្ណោះ។</p><p>លំហូរពន្លត់អគ្គីភ័យត្រូវបានត្រួតពិនិត្យដោយ <strong>ការវិភាគលំហូរពន្លត់អគ្គីភ័យ</strong> ដែលសាកល្បងគ្រប់ថ្នាំង ឬថ្នាំងដែលបានជ្រើសរើស។ ថ្ងៃអតិបរមា ជាសេណារីយ៉ូដែលជាធម្មតាបើកនៅពេលវាដំណើរការ។</p>';
$ec_lang['lpn_guide_scn_open_term']='សេណារីយ៉ូដែលបើក';
$ec_lang['lpn_guide_scn_open_def']='<p>ប៊ូតុង <strong>សេណារីយ៉ូ</strong> នៅក្នុងរបារស្ថានភាពខាងក្រោមផែនទី ប្រាប់ឈ្មោះសេណារីយ៉ូដែលបើក និងរាប់តម្លៃផ្ទាល់ខ្លួនរបស់វា ដូចក្នុង សេណារីយ៉ូ៖ មូលដ្ឋាន | <strong>ចំនួនតម្លៃផ្ទាល់ខ្លួន</strong>៖ 0។ ចុចវា ឬជ្រើសរើស <strong>ទឹក</strong>, <strong>សេណារីយ៉ូ</strong> ដើម្បីប្ដូរសេណារីយ៉ូ ឬដើម្បីបន្ថែម ចម្លង ប្ដូរឈ្មោះ ឬលុបសេណារីយ៉ូមួយ។ សេណារីយ៉ូនីមួយៗក្នុងបញ្ជីបង្ហាញចំនួនតម្លៃផ្ទាល់ខ្លួនរបស់វាក្នុងវង់ក្រចក ហើយមានសញ្ញាធីកនៅសេណារីយ៉ូដែលបើក។ ជួរដេក <strong>សេណារីយ៉ូ៖ កម្មវិធីគ្រប់គ្រង</strong> បើកដើមឈើនៃសេណារីយ៉ូ និងជម្រើសជំនួស ឬបើកតែបញ្ជីសេណារីយ៉ូប៉ុណ្ណោះ ពេល <strong>របៀបមូលដ្ឋាន</strong> ត្រូវបានធីក។</p><p>គំនូរ ស្លាក <strong>លក្ខណៈសម្បត្តិ</strong> <strong>តារាង</strong> និងលទ្ធផល ទាំងអស់ជារបស់សេណារីយ៉ូដែលបើក ហើយទំព័រដោះស្រាយតែសេណារីយ៉ូដែលបើកប៉ុណ្ណោះ។ <strong>ការប្រៀបធៀបសេណារីយ៉ូ</strong> ដែលបានពិពណ៌នាក្នុងធាតុផ្ទាល់ខ្លួនរបស់វា ដោះស្រាយសេណារីយ៉ូផ្សេងទៀតពីច្បាប់ចម្លង។ សេណារីយ៉ូដែលបើកត្រូវបានរក្សាទុកជាមួយគម្រោង។</p>';
$ec_lang['lpn_guide_scn_marks_term']='កន្លែងដែលតម្លៃផ្ទាល់ខ្លួនបង្ហាញ';
$ec_lang['lpn_guide_scn_marks_def']='<p>នៅលើផែនទី ធាតុដែលមានតម្លៃផ្ទាល់ខ្លួនក្នុងសេណារីយ៉ូដែលបើកត្រូវបានព័ទ្ធដោយរង្វង់ពណ៌លឿងទុំ ហើយធាតុដែលទទួលមរតកតម្លៃផ្ទាល់ខ្លួនពីសេណារីយ៉ូមេ ឬជម្រើសជំនួសត្រូវបានព័ទ្ធដោយរង្វង់ខ្សែដាច់ពណ៌ប្រផេះ។ សម្រាប់តម្រូវការ អង្កត់ផ្ចិត ភាពរដិបរដុប មេគុណការបាត់បង់មូលដ្ឋាន និងប្រវែង រង្វង់លេចឡើងតែពេល <strong>ការកំណត់</strong>, <strong>ការមើលឃើញទិន្នន័យ</strong>, <strong>ស្លាកថ្នាំង</strong> ឬ <strong>ស្លាកតំណ</strong> បង្ហាញតម្លៃនោះលើផែនទី។ តម្លៃផ្ទាល់ខ្លួននៃ<strong>លក្ខណៈសម្បត្តិ</strong>ផ្សេងទៀតតែងតែមានរង្វង់។ ក្នុង <strong>តារាង</strong> ក្រឡាដែលមានតម្លៃដែលកំណត់ដោយសេណារីយ៉ូដែលបើកមានពណ៌លឿងទុំ ហើយព័ត៌មានជំនួយរបស់វាបង្ហាញជម្រើសជំនួសដែលរក្សាវា ដូចក្នុង រូបវន្ត ជម្រើសជំនួស៖ Larger main។ <strong>បង្ហាញសេណារីយ៉ូ</strong> ក្នុងម៉ឺនុយក្រឡានៃតារាងមួយ រាយគ្រប់ធាតុម្ដងសម្រាប់សេណារីយ៉ូនីមួយៗ។</p><p>ជួរដេកនីមួយៗនៃ <strong>លក្ខណៈសម្បត្តិ</strong> ដែលសេណារីយ៉ូអាចជំនួសបាន មានសញ្ញាសម្គាល់នៅខាងឆ្វេង។ ចំណុចពេញមានន័យថាសេណារីយ៉ូដែលបើកមានតម្លៃផ្ទាល់ខ្លួនសម្រាប់តម្លៃនោះ ចុចវាដើម្បីសម្អាតតម្លៃផ្ទាល់ខ្លួននោះ។ ព្រួញលើចំណុចពេញរុញតម្លៃផ្ទាល់ខ្លួនឡើងលើ៖ ចុចវា ហើយបន្ទាប់ពីការបញ្ជាក់ដែលចែងថាតម្លៃទៅកន្លែងណា វាត្រូវបានសម្អាតនៅទីនេះ ហើយបញ្ចូលក្នុងសេណារីយ៉ូមេ។ ចំណុចទទេមានន័យថាតម្លៃត្រូវបានទទួលមរតក ចុចវាដើម្បីធ្វើឲ្យតម្លៃដែលបង្ហាញជាតម្លៃផ្ទាល់ខ្លួន។ ត្រីកោណមានន័យថាសេណារីយ៉ូខាងក្រោមសេណារីយ៉ូនេះមានតម្លៃផ្ទាល់ខ្លួនសម្រាប់តម្លៃនោះ ចុចវាដើម្បីសម្អាតតម្លៃផ្ទាល់ខ្លួនរបស់ពួកវា បន្ទាប់ពីការបញ្ជាក់។ នៅក្រោមជួរដេកដែលមានតម្លៃផ្ទាល់ខ្លួនគឺអ្វីដែល សម្អាត ស្ដារឡើងវិញ ដូចក្នុង សម្អាតស្ដារ 18 in ជាតម្លៃក្នុង មូលដ្ឋាន។ ប្រអប់ <strong>ការកំណត់</strong> មានតែចំណុចពេញ និងត្រីកោណប៉ុណ្ណោះ ពីព្រោះការវាយតម្លៃនៅទីនោះគឺជាអ្វីដែលបង្កើតតម្លៃផ្ទាល់ខ្លួន។</p><p>ដើម្បីលាក់រង្វង់ សូមដោះធីក <strong>បង្ហាញសញ្ញាតម្លៃផ្ទាល់ខ្លួនលើផែនទី</strong> ក្នុង <strong>ការកំណត់</strong>, <strong>ទំព័រ</strong> ឬជ្រើសរើស <strong>ផែនទី</strong>, <strong>ផែនទីស្អាត</strong>។ ទាំងពីរត្រូវបានរក្សាទុកក្នុងកម្មវិធីរុករកនេះ មិនមែនក្នុងគម្រោងទេ។ <strong>តារាង</strong> សម្គាល់តម្លៃផ្ទាល់ខ្លួនទាំងពីរករណី។</p>';
$ec_lang['lpn_guide_scn_make_term']='ការបង្កើត និងសម្អាតតម្លៃផ្ទាល់ខ្លួន';
$ec_lang['lpn_guide_scn_make_def']='<p>ពេលសេណារីយ៉ូផ្សេងក្រៅពី មូលដ្ឋាន បើក ការកែសម្រួលតម្លៃដែលសេណារីយ៉ូអាចជំនួសបាន ត្រូវបានរក្សាទុកជាតម្លៃផ្ទាល់ខ្លួនក្នុងសេណារីយ៉ូដែលបើក មិនថាធ្វើតាមរបៀបណាក៏ដោយ៖ វាយក្នុង <strong>លក្ខណៈសម្បត្តិ</strong> កែសម្រួលក្រឡាក្នុង <strong>តារាង</strong> <strong>ជំនួស</strong> ក្នុង <strong>រក និងជំនួស</strong> អូសថ្នាំងឬបញ្ចូលកូអរដោនេរបស់វា <strong>ប្ដូរប្រភេទ</strong> (ប្រភេទថ្មីគឺជាតម្លៃផ្ទាល់ខ្លួន) ឬ <strong>បិទភ្ជាប់លក្ខណៈសម្បត្តិទៅការជ្រើសរើស</strong>។ ការកំណត់ដែលបានវាយក្នុងប្រអប់ <strong>ការកំណត់</strong> ត្រូវបានរក្សាទុកជាតម្លៃផ្ទាល់ខ្លួន ពេលសេណារីយ៉ូអាចជំនួសការកំណត់នោះបាន។ មូលដ្ឋាន មិនត្រូវបានផ្លាស់ប្ដូរទេ។ ក្នុង មូលដ្ឋាន ការកែសម្រួលដូចគ្នាផ្លាស់ប្ដូរបណ្ដាញខ្លួនឯង ហើយទៅដល់គ្រប់សេណារីយ៉ូដែលមិនទាន់មានតម្លៃផ្ទាល់ខ្លួនសម្រាប់តម្លៃនោះ។</p><p>ការ<strong>លុប</strong>ធ្វើសកម្មភាពខុសគ្នា។ ក្នុងសេណារីយ៉ូមួយ ការ<strong>លុប</strong> មិនដកធាតុដែលមានក្នុង មូលដ្ឋាន ចេញទេ។ វាធ្វើឲ្យធាតុនោះមិនសកម្មក្នុងសេណារីយ៉ូដែលបើក ហើយនៅពេលធាតុជាថ្នាំង ក៏ធ្វើឲ្យបំពង់របស់វាមិនសកម្មដែរ ហើយសារមួយចែងពីរឿងនេះ។ ធាតុនៅតែស្ថិតក្នុងគំនូរ និងក្នុងសេណារីយ៉ូផ្សេងទៀត។ ធាតុដែលបានគូរពេលសេណារីយ៉ូមួយបើក គឺមិនសកម្មក្នុង មូលដ្ឋាន និងសកម្មក្នុងសេណារីយ៉ូនោះ ហើយការ<strong>លុប</strong>ក្នុងសេណារីយ៉ូនោះដកវាចេញ។ ការលុបធាតុក្នុង មូលដ្ឋាន ក៏លុបតម្លៃផ្ទាល់ខ្លួនរបស់វាក្នុងគ្រប់សេណារីយ៉ូ បន្ទាប់ពីសំណួរដែលរាប់ពួកវា។ រូបគូរធ្វើតាមច្បាប់ដូចធាតុ។ អតិថិជនមិនជារបស់សេណារីយ៉ូណាមួយទេ ហើយត្រូវបានលុបទាំងស្រុង។</p><p>ជួរដេក <strong>កម្មវិធីគ្រប់គ្រងតម្លៃផ្ទាល់ខ្លួន</strong> នៃបញ្ជី<strong>សេណារីយ៉ូ</strong> បើកបញ្ជីតម្លៃផ្ទាល់ខ្លួនទាំងអស់នៃសេណារីយ៉ូដែលបើកតាមប្រភេទ នីមួយៗនៅជាប់នឹងតម្លៃដែលទទួលមរតកដែលវាជំនួស។ ក្រាបស៊េរីពេលវេលាលើផែនទីដែលសេណារីយ៉ូបានបើក ផ្លាស់ទី ឬផ្លាស់ប្ដូរ គឺជាជួរដេកមួយផ្ទាល់ខ្លួន។ ធីកជួរដេក ហើយចុច <strong>សម្អាតតម្លៃផ្ទាល់ខ្លួនដែលបានជ្រើសរើស</strong> ចុច <strong>សម្អាតតម្លៃផ្ទាល់ខ្លួន</strong> ក្នុងជួរដេកមួយ ឬចុច <strong>សម្អាតតម្លៃផ្ទាល់ខ្លួនទាំងអស់</strong>។ បន្ទាប់មកតម្លៃនីមួយៗត្រឡប់ទៅតម្លៃដែលទទួលមរតក ហើយ <strong>ត្រឡប់ក្រោយ</strong> ត្រឡប់វាវិញ។ ជ្រើសរើសលេខសម្គាល់ក្នុងបញ្ជី ដើម្បីទៅកាន់ធាតុលើផែនទី។ ចំណុចក្នុង <strong>លក្ខណៈសម្បត្តិ</strong> និងជួរដេក <strong>សម្អាតតម្លៃផ្ទាល់ខ្លួន</strong> ក្នុងម៉ឺនុយក្រឡានៃ <strong>តារាង</strong> សម្អាតតម្លៃផ្ទាល់ខ្លួនម្ដងមួយ។</p>';
$ec_lang['lpn_guide_scn_scope_term']='អ្វីដែលសេណារីយ៉ូអាច និងមិនអាចជំនួស';
$ec_lang['lpn_guide_scn_scope_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>លក្ខណៈសម្បត្តិ</strong></td><td>គ្រប់លក្ខណៈសម្បត្តិរបស់ថ្នាំង ឬតំណ លើកលែងតែអ្វីដែលបានរាយខាងក្រោម រួមទាំងទីតាំងរបស់វា ថាតើវាសកម្មឬអត់ និងប្រភេទរបស់វា (<strong>ប្ដូរប្រភេទ</strong>)។ អត្ថបទអាចជំនួសពាក្យ ទីតាំង ទំហំ ការតម្រឹម ដិត មុំ និងថាតើវាត្រូវបានបង្ហាញឬអត់។ រូបគូរអាចជំនួសថាតើវាត្រូវបានបង្ហាញឬអត់។ លក្ខណៈសម្បត្តិផ្ទាល់ខ្លួនអាចជំនួសបានជានិច្ច។ លក្ខណៈសម្បត្តិត្រូវបានរក្សាក្នុងប្រភេទ <strong>រូបវន្ត</strong> <strong>តម្រូវការ</strong> <strong>រចនាសម្ព័ន្ធសកម្ម</strong> <strong>ការកំណត់ដំបូង</strong> <strong>សមាសធាតុ</strong> <strong>លំហូរពន្លត់អគ្គីភ័យ</strong> <strong>ថ្លៃថាមពល</strong> <strong>លក្ខណៈសម្បត្តិផ្ទាល់ខ្លួន</strong> អត្ថបទ <strong>ការបង្ហាញ</strong> និង <strong>ការគណនា</strong>។</td></tr><tr><td><strong>ការកំណត់</strong></td><td>ការកំណត់ដែលបានរក្សាទុកជាមួយគម្រោង លើកលែងតែអ្វីដែលបានរាយខាងក្រោម៖ ជម្រើសគណនា (ឧទាហរណ៍ កត្តាគុណតម្រូវការ រយៈពេលដំណើរការសរុប ចន្លោះពេលធារាសាស្ត្រ និងវិធីសាស្ត្រកកិត) លំនាំតម្រូវការលំនាំដើម តម្លៃដែលផ្ដល់ឲ្យធាតុថ្មី និងការកំណត់ការបង្ហាញ (ទំហំ ពណ៌ ស្លាក បន្ទាត់ស្មើតម្លៃ ទិដ្ឋភាពផែនទី និងក្រាបស៊េរីពេលវេលាលើផែនទី)។</td></tr><tr><td><strong>ដូចគ្នានៅក្នុងសេណារីយ៉ូគ្រប់មួយ</strong></td><td>លេខសម្គាល់ <strong>ការពិពណ៌នា</strong> និង<strong>ស្លាកសម្គាល់</strong>នៃធាតុមួយ ថ្នាំងចុង និងចំណុចកំណត់នៃតំណមួយ អតិថិជន និងចំណុចនៃរូបគូរ ខ្នាត និងប្រព័ន្ធកូអរដោនេ និងមាតិកានៃ<strong>បណ្ណាល័យ</strong> (លំនាំ ខ្សែកោង ប្រភេទបំពង់ បញ្ជីគ្រឿងបំពង់ ច្បាប់ត្រួតពិនិត្យ និងក្បួន)។ ការកែសម្រួលណាមួយនៃទាំងនេះផ្លាស់ប្ដូរគ្រប់សេណារីយ៉ូ។ សេណារីយ៉ូអាចសំដៅធាតុមួយទៅខ្សែកោង ប្រភេទបំពង់ បញ្ជីគ្រឿងបំពង់ ឬលំនាំផ្សេង ប៉ុន្តែមិនអាចផ្លាស់ប្ដូរអ្វីដែលនៅក្នុងពួកវាបានទេ។</td></tr></tbody></table>';
$ec_lang['lpn_guide_scn_example_term']='ឧទាហរណ៍លើ Net1';
$ec_lang['lpn_guide_scn_example_def']='<p>បើកឧទាហរណ៍ Net1។ ការប្រៀបធៀបខាងក្រោមក៏រាយសេណារីយ៉ូរបស់ឧទាហរណ៍ផ្ទាល់ គឺ Max day, Peak hour និងកូនរបស់ពួកវាដែលជាការបែកបំពង់មេ ដែលមិនត្រូវបានប្រើនៅទីនេះ។ ជ្រើសរើស <strong>ទឹក</strong>, <strong>សេណារីយ៉ូ</strong>, <strong>សេណារីយ៉ូថ្មី…</strong> វាយ Larger main ហើយចុច <strong>យល់ព្រម</strong>។ ជ្រើសរើសបំពង់ 10 លើផែនទី ហើយបញ្ចូល 24 សម្រាប់ <strong>អង្កត់ផ្ចិត</strong> ក្នុង <strong>លក្ខណៈសម្បត្តិ</strong> មូលដ្ឋាន មាន 18 in. ដែលបង្ហាញនៅក្រោមវាលជា សេណារីយ៉ូមូលដ្ឋាន៖ 18។ ជ្រើសរើស មូលដ្ឋាន ក្នុងបញ្ជី<strong>សេណារីយ៉ូ</strong> ជ្រើសរើស <strong>សេណារីយ៉ូថ្មី…</strong> ម្ដងទៀត វាយ Max day 1.8 ហើយបញ្ចូល 1.8 សម្រាប់ <strong>កត្តាគុណតម្រូវការ</strong> ក្នុង <strong>ការកំណត់</strong>, <strong>ការគណនា</strong>, <strong>ធារាសាស្ត្រ</strong>។ បន្ទាប់មកជ្រើសរើស <strong>ទឹក</strong>, <strong>របាយការណ៍</strong>, <strong>ការប្រៀបធៀបសេណារីយ៉ូ</strong>។</p><table class="lpn-notes-table"><tbody><tr><td></td><td></td><td></td><td colspan="3"><strong>សម្ពាធទាបបំផុត</strong></td><td colspan="3"><strong>ល្បឿនខ្ពស់បំផុត</strong></td></tr><tr><td><strong>សេណារីយ៉ូ</strong></td><td><strong>ចំនួនតម្លៃផ្ទាល់ខ្លួន</strong></td><td><strong>កត្តាគុណតម្រូវការ</strong></td><td><strong>ថ្នាំង</strong></td><td><strong>សម្ពាធ (psi)</strong></td><td><strong>ពេលវេលា (hr)</strong></td><td><strong>តំណ</strong></td><td><strong>ល្បឿន (ft/sec)</strong></td><td><strong>ពេលវេលា (hr)</strong></td></tr><tr><td>មូលដ្ឋាន</td><td>0</td><td>1</td><td>N32</td><td>108</td><td>14:00</td><td>L11</td><td>2.76</td><td>16:00</td></tr><tr><td>Larger main</td><td>1</td><td>1</td><td>N32</td><td>109</td><td>14:00</td><td>L11</td><td>2.87</td><td>16:00</td></tr><tr><td>Max day 1.8</td><td>1</td><td>1.8</td><td>N32</td><td>15.78</td><td>9:00</td><td>L10</td><td>3.49</td><td>9:00</td></tr></tbody></table><p>រយៈពេលដំណើរការសរុបគឺ 24:00 ក្នុងសេណារីយ៉ូទាំងអស់ ដូច្នេះសម្ពាធទាបបំផុត និងល្បឿនខ្ពស់បំផុតនីមួយៗជាតម្លៃខ្លាំងបំផុតក្នុងមួយថ្ងៃ នៅពេលដែលបានបង្ហាញ។ បំពង់មេធំជាងនេះបង្កើនសម្ពាធទាបបំផុតប្រហែល 1 psi។ កត្តាគុណ 1.8 បន្ថយវាមក 15.78 psi នៅម៉ោង 9:00 ហើយល្បឿនខ្ពស់បំផុតផ្លាស់ទៅបំពង់ 10។ សេណារីយ៉ូនីមួយៗដែលបង្កើតនៅទីនេះមានតម្លៃផ្ទាល់ខ្លួនមួយ ហើយមូលដ្ឋានរក្សាតម្លៃរបស់វា។</p>';
$ec_lang['lpn_guide_scn_notes_term']='ចំណុចដែលត្រូវកត់សម្គាល់';
$ec_lang['lpn_guide_scn_notes_def']='<ul><li>តម្លៃផ្ទាល់ខ្លួនដែលស្មើនឹងតម្លៃដែលទទួលមរតក នៅតែជាតម្លៃផ្ទាល់ខ្លួន។ វាត្រូវបានរាប់ ហើយ <strong>កម្មវិធីគ្រប់គ្រងតម្លៃផ្ទាល់ខ្លួន</strong> សម្គាល់វា (ដូចគ្នា)។</li><li><strong>របៀបមូលដ្ឋាន</strong> គឺជាការកំណត់សម្រាប់កម្មវិធីរុករកនេះ មិនមែនសម្រាប់គម្រោងទេ។ វាត្រូវបានបិទសម្រាប់គម្រោងដែលមានសេណារីយ៉ូ និងជម្រើសជំនួសដែលវាមិនអាចបង្ហាញបាន។ ជម្រើសជំនួស និង <strong>សេណារីយ៉ូ៖ កម្មវិធីគ្រប់គ្រង</strong> ត្រូវបានពិពណ៌នាក្រោម របៀបដែលសេណារីយ៉ូ និងជម្រើសជំនួសដំណើរការ និង របៀបគ្រប់គ្រងសេណារីយ៉ូ នៅខាងលើធាតុនេះ។</li><li><strong>ត្រឡប់ក្រោយ</strong> រក្សា 20 ជំហាន។ ជំហាននីមួយៗស្ដារសេណារីយ៉ូ និងសេណារីយ៉ូដែលបើក រួមជាមួយគំនូរ ដូច្នេះការបន្ថែម ការប្ដូរឈ្មោះ និងការលុបសេណារីយ៉ូអាចត្រូវបានត្រឡប់វិញ។</li><li>ការនាំចេញឯកសារ EPANET សរសេរតែសេណារីយ៉ូដែលបើកប៉ុណ្ណោះ ជាមួយតម្លៃ និងទីតាំងថ្នាំងដែលសេណារីយ៉ូនោះអាន។ សេណារីយ៉ូខ្លួនឯងត្រូវបានកត់ត្រាក្នុងឯកសារគម្រោងតែប៉ុណ្ណោះ។</li></ul>';
// The Scenario comparison chapter beyond its opening paragraphs (lpn_guide_text_scncmp_box), copied into
// the box's entry by renderGuideBoxes() from <template id="lpn_guide_more_lpn_scncmp_box">. Task 785.
$ec_lang['lpn_guide_cmp_cols_term']='អ្វីដែលតារាងមាន';
$ec_lang['lpn_guide_cmp_cols_def']='<table class="lpn-notes-table"><tbody><tr><td>សេណារីយ៉ូ</td><td>ឈ្មោះរបស់សេណារីយ៉ូ។ សេណារីយ៉ូដែលបើកត្រូវបានសម្គាល់ (បើកបច្ចុប្បន្ន)។</td></tr><tr><td><strong>ចំនួនតម្លៃផ្ទាល់ខ្លួន</strong></td><td>តម្លៃផ្ទាល់ខ្លួនរបស់សេណារីយ៉ូខ្លួនឯង ដែលរាប់ដូចក្នុងបញ្ជី <strong>សេណារីយ៉ូ</strong>។ ជម្រើសគណនាដូចជាកត្តាគុណតម្រូវការរាប់ជាមួយ ហើយតម្លៃផ្ទាល់ខ្លួនដែលស្មើនឹងតម្លៃដែលទទួលមរតកក៏រាប់ដែរ។</td></tr><tr><td><strong>កត្តាគុណតម្រូវការ</strong>, <strong>រយៈពេលដំណើរការសរុប</strong>, <strong>ចន្លោះពេលធារាសាស្ត្រ</strong></td><td>តម្លៃដែលសេណារីយ៉ូត្រូវបានដោះស្រាយក្រោមវា គឺតម្លៃរបស់វាផ្ទាល់ ឬតម្លៃរបស់គម្រោង។ សេណារីយ៉ូស្ថិរភាពបង្ហាញសញ្ញាដាសសម្រាប់ចន្លោះពេល។</td></tr><tr><td><strong>សម្ពាធទាបបំផុត</strong>៖ <strong>ថ្នាំង</strong>, <strong>សម្ពាធ</strong>, <strong>ពេលវេលា (hr)</strong></td><td>សម្ពាធទាបបំផុតនៅថ្នាំងមួយ ក្នុងបីជួរឈរ៖ លេខសម្គាល់របស់ថ្នាំង សម្ពាធ និងពេលវេលាដែលវាកើតឡើង។ អាងស្តុក និងធុងទឹកត្រូវបានលើកលែង ពីព្រោះនីមួយៗមានក្បាលទឹកថេរ។</td></tr><tr><td><strong>ល្បឿនខ្ពស់បំផុត</strong>៖ តំណ, <strong>ល្បឿន</strong>, <strong>ពេលវេលា (hr)</strong></td><td>ល្បឿនខ្ពស់បំផុតក្នុងបំពង់ ឬវ៉ាល់ ក្នុងបីជួរឈរ៖ លេខសម្គាល់របស់តំណ ល្បឿន និងពេលវេលាដែលវាកើតឡើង។ ម៉ាស៊ីនបូមត្រូវបានលើកលែង។</td></tr></tbody></table>';
$ec_lang['lpn_guide_cmp_run_term']='សេណារីយ៉ូស្ថិរភាព និងសេណារីយ៉ូលើរយៈពេលមួយ';
$ec_lang['lpn_guide_cmp_run_def']='<p>សេណារីយ៉ូដែលមាន <strong>រយៈពេលដំណើរការសរុប</strong> ធំជាង 0 ត្រូវបានដំណើរការពេញរយៈពេលទាំងមូលតាមរយៈម៉ាស៊ីន EPANET។ សម្ពាធទាបបំផុត និងល្បឿនខ្ពស់បំផុតរបស់វា គឺជាតម្លៃខ្លាំងបំផុតលើគ្រប់ជំហានពេលវេលា ដែលនីមួយៗបង្ហាញជាមួយពេលវេលារបស់វា។ សេណារីយ៉ូដែលមាន <strong>រយៈពេលដំណើរការសរុប</strong> ស្មើ 0 ត្រូវបានដោះស្រាយនៅពេលតែមួយ។ រយៈពេលដំណើរការសរុបគឺជាជម្រើសមួយដែលសេណារីយ៉ូអាចជំនួសបាន ដូច្នេះតារាងមួយអាចមានទាំងពីរប្រភេទ។</p>';
$ec_lang['lpn_guide_cmp_notes_def']='<ul><li>សេណារីយ៉ូដែលមិនអាចដោះស្រាយបានបង្ហាញមូលហេតុជំនួសលទ្ធផលទាំងពីររបស់វា ឧទាហរណ៍ថាថ្នាំងមួយគ្មានផ្លូវទៅកាន់ប្រភពបន្ទាប់ពីបំពង់មួយត្រូវបានធ្វើឲ្យមិនសកម្ម។ សេណារីយ៉ូផ្សេងទៀតនៅតែត្រូវបានដោះស្រាយ។ សេណារីយ៉ូដែលមិនបានបង្រួមបង្ហាញលទ្ធផលចុងក្រោយរបស់វា និងសារមួយ។</li><li>ប្លុកខាងលើតារាង <strong>ដូចគ្នានៅក្នុងសេណារីយ៉ូគ្រប់មួយ</strong> ចែងវិធីសាស្ត្រកកិត ខ្នាត ភាពត្រឹមត្រូវ និងចំនួនសាកល្បងអតិបរមា។ ការកំណត់ដែលខុសគ្នារវាងសេណារីយ៉ូត្រូវបានលើកលែងពីប្លុកនោះ។</li><li>មិនមានកម្រិតជាប់ ឬធ្លាក់ទេ។ សូមអានលេខដោយផ្អែកលើលក្ខណៈវិនិច្ឆ័យរចនានៃប្រព័ន្ធដែលកំពុងធ្វើគំរូ។</li><li>ឧទាហរណ៍ដែលបានផ្ដល់ក្នុងធាតុ <strong>សេណារីយ៉ូ៖ កម្មវិធីគ្រប់គ្រង</strong> ប្រៀបធៀបសេណារីយ៉ូលើ Net1។</li></ul>';
// The Libraries chapter, in the entry for the Libraries box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_library_box">. Written from the code and held by
// dev/lpn-spike/user-guide-library-harness.js.
$ec_lang['lpn_guide_lib_kinds_term']='អ្វីដែលផ្នែកនីមួយៗមាន';
$ec_lang['lpn_guide_lib_kinds_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>លំនាំ</strong></td><td>បញ្ជីកត្តាគុណដែលធ្វើម្ដងទៀតដរាបណាការដំណើរការមួយនៅបន្ត មួយកត្តាគុណសម្រាប់ជំហានពេលវេលាលំនាំនីមួយៗ។ លំនាំថ្មីគឺកត្តាគុណ 1 ចំនួន 24។ ការបិទភ្ជាប់ជួរឈរពីសៀវភៅបញ្ជីបំពេញប្រអប់ <strong>តម្គុណ</strong>។ លំនាំតម្រូវការលំនាំដើមត្រូវបានសម្គាល់ (លំនាំដើម) ហើយត្រូវបានជ្រើសរើសក្នុង <strong>ការកំណត់</strong>, <strong>ការគណនា</strong>, <strong>ធារាសាស្ត្រ</strong>។</td></tr><tr><td><strong>ខ្សែកោង</strong></td><td>បួនប្រភេទ ដែលត្រូវបានជ្រើសរើសជា <strong>ប្រភេទខ្សែកោង</strong>៖ <strong>ក្បាលទឹកម៉ាស៊ីនបូម</strong> <strong>ប្រសិទ្ធភាពម៉ាស៊ីនបូម</strong> <strong>ទំហំធុងទឹក</strong> និង<strong>ការបាត់បង់ក្បាលទឹកវ៉ាល់</strong>។ ចំណុចត្រូវបានបញ្ចូលក្នុងក្រឡាចត្រង្គដែលទទួលជួរឈរពីសៀវភៅបញ្ជីដែលបានបិទភ្ជាប់ ឬបន្ទាត់ដែលបានចម្លងពីឯកសារ EPANET។ ខ្សែកោងក្បាលទឹកម៉ាស៊ីនបូមដែលមានចំណុចមួយ ឬបីចំណុចដែលចាប់ផ្ដើមពីលំហូរសូន្យ ត្រូវបានសម្របតាមចំណុចរបស់វា ហើយបន្ទាត់ <strong>សមីការ</strong> បង្ហាញការសម្រប។ ចំណុចមួយត្រូវបានអានជាចំណុចរចនា ដោយមានក្បាលទឹកបិទជិត 1.33334 ដងនៃក្បាលទឹករបស់វា និងលំហូរអតិបរមា 2 ដងនៃលំហូររបស់វា ដូច EPANET អានវា។ ខ្សែកោងក្បាលទឹកម៉ាស៊ីនបូមផ្សេងទៀត និងប្រភេទផ្សេងទៀតនីមួយៗ ភ្ជាប់ចំណុចរបស់វាដោយបន្ទាត់ត្រង់។ ម៉ាស៊ីនបូម ឬវ៉ាល់មួយចែងខ្សែកោងរបស់វាក្នុង <strong>លក្ខណៈសម្បត្តិ</strong> ដែលជម្រើសចុងក្រោយក្នុងបញ្ជីខ្សែកោង <strong>កែខ្សែកោង…</strong> បើកផ្នែកនេះ។</td></tr><tr><td><strong>ប្រភេទបំពង់</strong></td><td>និយមន័យនៃអង្កត់ផ្ចិត ភាពរដិបរដុប និងមេគុណប្រតិកម្ម ដែលបំពង់ជាច្រើនសំដៅទៅ។ លក្ខណៈសម្បត្តិអាចត្រូវបានទុកទទេក្នុងនិយមន័យ ហើយបន្ទាប់មកបញ្ចូលសម្រាប់បំពង់នីមួយៗ។ ក្នុង <strong>លក្ខណៈសម្បត្តិ</strong> តម្លៃដែលប្រភេទបំពង់ចែងត្រូវបានបិទ ហើយ <strong>ផ្ដាច់ចេញពីប្រភេទបំពង់</strong> ចម្លងវាចូលក្នុងបំពង់ ហើយបញ្ឈប់បំពង់មិនឲ្យប្រើប្រភេទនោះ។</td></tr><tr><td><strong>គ្រឿងបំពង់</strong></td><td>បញ្ជីគ្រឿងបំពង់ជាមួយបរិមាណសម្រាប់នីមួយៗ ដែលបូកបញ្ចូលគ្នាជាមេគុណការបាត់បង់មូលដ្ឋាន (ក្នុងតំបន់) មួយ k សម្រាប់បំពង់ ឬប្រភេទបំពង់។ គ្រឿងបំពង់ដែលផ្ដល់ជូនគឺដប់បីក្នុងតារាង 3.3 នៃសៀវភៅណែនាំអ្នកប្រើ EPANET 2.2 និង <strong>គ្រឿងបំពង់ផ្សេងទៀត</strong>។ ការជ្រើសរើសមួយចម្លងមេគុណរបស់វាចូលក្នុងជួរដេក ដែលអាចផ្លាស់ប្ដូរបាន។</td></tr><tr><td><strong>ច្បាប់ត្រួតពិនិត្យ</strong></td><td>សេចក្ដីថ្លែងមួយសម្រាប់នីមួយៗ ក្នុងវាក្យសម្ព័ន្ធ EPANET ដូចក្នុង <code>LINK id OPEN IF NODE id BELOW value</code>។ នៅក្រោមនីមួយៗ ប្រអប់ចែងថាតើវាត្រូវបានយល់ឬអត់។</td></tr><tr><td><strong>ក្បួន</strong></td><td>ច្រើនបន្ទាត់សម្រាប់នីមួយៗ ក្នុងវាក្យសម្ព័ន្ធ EPANET៖ RULE, IF, AND, OR, THEN, ELSE និង PRIORITY។ នៅក្រោមនីមួយៗ ប្រអប់ចែងថាតើវាត្រូវបានអានឬអត់។</td></tr></tbody></table>';
$ec_lang['lpn_guide_lib_refs_term']='ការប្ដូរឈ្មោះ ការលុប និងអ្វីដែលសំដៅទៅធាតុមួយ';
$ec_lang['lpn_guide_lib_refs_def']='<p>លេខសម្គាល់ត្រូវបានផ្លាស់ប្ដូរក្នុងផ្នែករបស់វា។ លេខសម្គាល់ទទេ ឬលេខសម្គាល់ដែលប្រើរួចហើយក្នុងផ្នែកតែមួយ មិនត្រូវបានទទួលយកទេ។ ការប្ដូរឈ្មោះធាតុមួយផ្លាស់ទីគ្រប់ការសំដៅទៅវា ក្នុង មូលដ្ឋាន និងក្នុងគ្រប់សេណារីយ៉ូ។ សម្រាប់លំនាំ ការសំដៅរួមមានលំនាំតម្រូវការរបស់ថ្នាំងមួយ និងលំនាំនៃប្រភេទតម្រូវការនីមួយៗរបស់វា លំនាំតម្រូវការរបស់អតិថិជនមួយ លំនាំក្បាលទឹករបស់អាងស្តុកមួយ លំនាំល្បឿនរបស់ម៉ាស៊ីនបូមមួយ និងលំនាំតម្រូវការលំនាំដើម។</p><p>លំនាំដែលកំពុងប្រើអាចត្រូវបានលុប ហើយគ្រប់ការសំដៅទៅវាត្រូវបានសម្អាត។ ប្រសិនបើវាជាលំនាំតម្រូវការលំនាំដើម សេចក្ដីជូនដំណឹងមួយចែងថាថ្នាំងដែលគ្មានលំនាំប្រើអ្វីឥឡូវនេះ។ ខ្សែកោង ប្រភេទបំពង់ ឬបញ្ជីគ្រឿងបំពង់ដែលកំពុងប្រើមិនត្រូវបានលុបទេ។ សារនោះដាក់ឈ្មោះធាតុដែលប្រើវា ហើយនីមួយៗត្រូវតែផ្ដល់ខ្សែកោងផ្សេង ឬត្រូវបានផ្ដាច់ពីប្រភេទ ឬបញ្ជីជាមុនសិន។</p>';
$ec_lang['lpn_guide_lib_scn_term']='បណ្ណាល័យ និងសេណារីយ៉ូ';
$ec_lang['lpn_guide_lib_scn_def']='<p><strong>បណ្ណាល័យ</strong>ដូចគ្នាក្នុងគ្រប់សេណារីយ៉ូ។ សេណារីយ៉ូអាចសំដៅធាតុមួយទៅខ្សែកោង ប្រភេទបំពង់ បញ្ជីគ្រឿងបំពង់ ឬលំនាំផ្សេង ដែលជាតម្លៃផ្ទាល់ខ្លួនរបស់ធាតុនោះ ប៉ុន្តែមាតិកានៃធាតុមួយមិនត្រូវបានជំនួសទេ។ ការកែសម្រួលលំនាំ ខ្សែកោង ប្រភេទបំពង់ បញ្ជីគ្រឿងបំពង់ ច្បាប់ត្រួតពិនិត្យ ឬក្បួន ផ្លាស់ប្ដូរវាសម្រាប់គ្រប់សេណារីយ៉ូ មិនថាសេណារីយ៉ូណាបើកក៏ដោយ។ លំនាំតម្រូវការលំនាំដើមគឺជាការកំណត់ មិនមែនជាធាតុទេ ហើយសេណារីយ៉ូអាចមានលំនាំផ្ទាល់ខ្លួនរបស់វា។</p><p>ច្បាប់ត្រួតពិនិត្យ ឬក្បួនដែលយោងទៅធាតុដែលមិនសកម្មក្នុងសេណារីយ៉ូដែលបើក ត្រូវបានមិនអើពើក្នុងការដំណើរការរបស់សេណារីយ៉ូនោះ ហើយប្រអប់ <strong>បណ្ណាល័យ</strong> រាយវា។ ច្បាប់ដែលយោងទៅធាតុដែលគម្រោងមិនមានក៏ត្រូវបានមិនអើពើដែរ ជាមួយការព្រមាន។</p>';
$ec_lang['lpn_guide_lib_ctl_term']='ច្បាប់ត្រួតពិនិត្យ និងក្បួនក្នុងការដំណើរការ';
$ec_lang['lpn_guide_lib_ctl_def']='<p>ច្បាប់ត្រួតពិនិត្យមួយគឺជាសេចក្ដីថ្លែងតែមួយ ឧទាហរណ៍ LINK 10 OPEN AT TIME 1។ ក្បួនមួយគឺជាប្លុកបន្ទាត់ដែលចាប់ផ្ដើមដោយ RULE។ មិនថាភាសានៃទំព័រជាអ្វីក៏ដោយ សូមវាយពាក្យគន្លឹះជាភាសាអង់គ្លេស ហើយវាយលេខជាខ្នាតរបស់គម្រោង។ <strong>បន្ថែមច្បាប់ត្រួតពិនិត្យមួយ</strong> បញ្ចូលសេចក្ដីថ្លែងមួយដែលបង្កើតពីបណ្ដាញនេះ ដែលរួចរាល់សម្រាប់កែសម្រួល។</p><p>ច្បាប់ត្រួតពិនិត្យ និងក្បួនផ្លាស់ប្ដូរលទ្ធផលតែក្នុងការក្លែងធ្វើលើរយៈពេលមួយប៉ុណ្ណោះ គឺនៅពេល <strong>រយៈពេលដំណើរការសរុប</strong> ធំជាង 0។ ដំណោះស្រាយស្ថិរភាពមិនត្រូវបានផ្លាស់ប្ដូរដោយទាំងពីរទេ។ ទាំងពីរត្រូវបានរក្សាទុកជាមួយគម្រោង និងសរសេរទៅក្នុងឯកសារ EPANET។</p>';
$ec_lang['lpn_guide_lib_import_term']='ការនាំចូលបណ្ណាល័យពីគម្រោងផ្សេង';
$ec_lang['lpn_guide_lib_import_def']='<p><strong>ឯកសារ</strong>, <strong>នាំចូល…</strong>, <strong>បណ្ណាល័យ…</strong> បើកឯកសារគម្រោងផ្សេង ហើយចម្លងបណ្ណាល័យទាំងមូលពីវាចូលក្នុងគម្រោងនេះ។ ធាតុដែលឈ្មោះរបស់វាត្រូវបានប្រើរួចហើយនៅទីនេះ ត្រូវបានរំលង និងរាយបញ្ជី ដូច្នេះគ្មានអ្វីដែលមានស្រាប់នៅទីនេះត្រូវបានផ្លាស់ប្ដូរទេ។ ការព្រមាននឹងបង្ហាញពេលឯកសារ និងគម្រោងចែងបរិមាណក្នុងខ្នាតខុសគ្នា ហើយធាតុត្រូវបាននាំចូលដូចដែលបានសរសេរ។ <strong>ប្រភេទបំពង់</strong>ដែលសំដៅទៅបញ្ជីគ្រឿងបំពង់ដែលគម្រោងនេះមិនមាន ត្រូវបានរាយបញ្ជី សូមនាំចូលបណ្ណាល័យគ្រឿងបំពង់ពីឯកសារតែមួយ ដើម្បីដោះស្រាយវា។</p>';
$ec_lang['lpn_guide_lib_example_def']='<p>បើកឧទាហរណ៍ Net1 ហើយជ្រើសរើស <strong>ទឹក</strong>, <strong>បណ្ណាល័យ</strong>។ <strong>លំនាំ</strong> មានលំនាំ 1, Demand Pattern ជាមួយកត្តាគុណ 12 ដែលដាច់ពីគ្នា 2:00 គ្របដណ្ដប់ 24:00 ហើយត្រូវបានសម្គាល់ (លំនាំដើម)។ <strong>ខ្សែកោង</strong> មានខ្សែកោង 1, Pump Curve for Pump 9 ជាខ្សែកោង<strong>ក្បាលទឹកម៉ាស៊ីនបូម</strong>ដែលមានចំណុចមួយ គឺ 1500 gpm នៅ 250 ft។ <strong>ច្បាប់ត្រួតពិនិត្យ</strong> មានសេចក្ដីថ្លែងពីរ៖ ទីមួយបើកតំណ 9 ពេលថ្នាំង 2 ធ្លាក់ក្រោម 110 ហើយទីពីរបិទវាពេលថ្នាំង 2 ឡើងលើស 140។ <strong>ក្បួន</strong> មានក្បួនពីរដែលសាកល្បងម៉ោងនាឡិកា និងកម្រិតនៃធុងទឹក 2។</p><p>ជ្រើសរើស <strong>ទឹក</strong>, <strong>ដំណើរការ</strong> ហើយបន្ទាប់មក <strong>ទឹក</strong>, <strong>របាយការណ៍</strong>, <strong>ការផ្លាស់ប្ដូរស្ថានភាព</strong>។ ម៉ាស៊ីនបូម L9 ឥឡូវបិទនៅម៉ោង 10:00 ឥឡូវបើកនៅម៉ោង 15:00 និងឥឡូវបិទនៅម៉ោង 21:00 ហើយធុងទឹក N2 ឥឡូវកំពុងបញ្ចេញនៅម៉ោង 22:00។ ក្នុង <strong>ច្បាប់ត្រួតពិនិត្យ</strong> ប្ដូរ 140 ទៅ 135 ក្នុងច្បាប់ទីពីរ ហើយជ្រើសរើស <strong>ទឹក</strong>, <strong>ដំណើរការ</strong> ម្ដងទៀត។ ការបិទចុងក្រោយផ្លាស់ទីទៅម៉ោង 20:00 ហើយធុងទឹក N2 ឥឡូវកំពុងបញ្ចេញនៅម៉ោង 21:00។</p>';
$ec_lang['lpn_guide_lib_notes_def']='<ul><li>លំនាំធ្វើម្ដងទៀតដរាបណាការដំណើរការមួយនៅបន្ត ដូច្នេះវាមិនចាំបាច់គ្របដណ្ដប់ការដំណើរការទាំងមូលទេ។</li><li>ឯកសារ EPANET មិនមានកន្លែងសម្រាប់ប្រភេទបំពង់ ឬបញ្ជីគ្រឿងបំពង់ទេ។ ឯកសារផ្ទុកលេខដែលបំពង់នីមួយៗអាន ហើយការនាំចេញប្រាប់ថាបំពង់ណាខ្លះត្រូវបានធ្វើឲ្យរាបស្មើ។</li><li>ទីតាំង និងទំហំនៃប្រអប់ <strong>បណ្ណាល័យ</strong> ត្រូវបានរក្សាទុកក្នុងកម្មវិធីរុករកនេះ។ ធាតុត្រូវបានរក្សាទុកជាមួយគម្រោង។</li></ul>';
// The Properties chapter, in the entry for the Properties box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_popup">. Held by dev/lpn-spike/user-guide-properties-harness.js.
$ec_lang['lpn_guide_prop_open_term']='ការបើកលក្ខណៈសម្បត្តិ';
$ec_lang['lpn_guide_prop_open_def']='<p>ក្នុងរបៀប<strong>ជ្រើសរើស</strong> ចុចថ្នាំង តំណ អត្ថបទ ឬអតិថិជន ដើម្បីបើក <strong>លក្ខណៈសម្បត្តិ</strong> នៅជាប់វា ឬនៅកន្លែងដែលប្រអប់ត្រូវបានផ្លាស់ទីចុងក្រោយ។ ចុចជាមួយ Shift លើធាតុមួយទៀតដើម្បីបន្ថែមវាទៅការជ្រើសរើស។ នៅពេលជ្រើសរើសធាតុច្រើនជាងមួយ ប្រអប់រាយអ្វីដែលអាចកំណត់លើពួកវាទាំងអស់ក្នុងពេលតែមួយ (សូមមើល ធាតុច្រើនត្រូវបានជ្រើសរើស ខាងក្រោម)។ រូបគូរមិនមានប្រអប់ <strong>លក្ខណៈសម្បត្តិ</strong> ទេ ពីព្រោះចំណុចរបស់វាត្រូវបានកែសម្រួលលើផែនទី។</p><p>ម៉ឺនុយចុចខាងស្ដាំនៃថ្នាំង ឬតំណមាន <strong>ចម្លងលក្ខណៈសម្បត្តិ</strong> <strong>បិទភ្ជាប់លក្ខណៈសម្បត្តិទៅការជ្រើសរើស</strong> និង <strong>ក្រាបស៊េរីពេលវេលា</strong>។ នៅលើអេក្រង់ប៉ះ សូមចុចឱ្យជាប់លើធាតុដើម្បីបានម៉ឺនុយដូចគ្នា។ <strong>ក្រាបស៊េរីពេលវេលា</strong> ត្រូវការលទ្ធផលនៃការក្លែងធ្វើលើរយៈពេលមួយ។</p>';
$ec_lang['lpn_guide_prop_edit_term']='ការកែសម្រួលតម្លៃ';
$ec_lang['lpn_guide_prop_edit_def']='<p>តម្លៃចូលជាធរមានពេលវាលត្រូវបានបញ្ជាក់ ដោយចាកចេញពីវា ឬចុច Enter។ វាត្រូវបានអានក្នុងខ្នាតដែលបានដាក់ឈ្មោះក្នុងស្លាករបស់វា ដោយគ្មានការបំប្លែង ហើយស្លាកផែនទី <strong>តារាង</strong> និងលទ្ធផលធ្វើតាម។ តម្លៃដែលបានគណនាគឺជាជួរដេកសម្រាប់អានតែប៉ុណ្ណោះ គ្មានប្រអប់ឲ្យវាយ។ សម្រាប់តំណ ពួកវាធ្វើតាមធាតុបញ្ចូលរបស់វា ហើយសម្រាប់ថ្នាំង ពួកវាស្ថិតក្នុងចំណោមធាតុបញ្ចូល។ ពួកវាជាលទ្ធផលនៃការគណនាចុងក្រោយ នៅពេលដែលបានបង្ហាញ ហើយពេល <strong>គណនាឡើងវិញដោយស្វ័យប្រវត្តិ</strong> ត្រូវបានដោះធីក ពួកវាជាលទ្ធផលនៃ <strong>ដំណើរការ</strong> ចុងក្រោយ។</p><p>បំពង់ដែលប្រើប្រភេទបំពង់បង្ហាញតម្លៃដែលប្រភេទនោះចែងថាត្រូវបានបិទ។ ចុច <strong>ផ្ដាច់ចេញពីប្រភេទបំពង់</strong> ដើម្បីចម្លងតម្លៃទាំងនោះចូលក្នុងបំពង់ ហើយកែសម្រួលវានៅទីនោះ។</p>';
$ec_lang['lpn_guide_prop_id_term']='លេខសម្គាល់';
$ec_lang['lpn_guide_prop_id_def']='<p>លេខសម្គាល់ត្រូវបានកែសម្រួលក្នុងរបារចំណងជើង។ វាមិនអាចមានចន្លោះស្រកឬសញ្ញាសម្រង់ទេ ហើយលេខសម្គាល់របស់ថ្នាំងមិនអាចជារបស់ថ្នាំងផ្សេង ឬលេខសម្គាល់របស់តំណមិនអាចជារបស់តំណផ្សេងទេ។ ថ្នាំងមួយ និងតំណមួយអាចមានលេខសម្គាល់ដូចគ្នា។ លេខសម្គាល់ដែលត្រូវបានបដិសេធទុកលេខសម្គាល់ចាស់នៅដដែល ហើយបង្ហាញសារមួយ។ ការប្ដូរឈ្មោះធាតុមួយនាំតម្លៃផ្ទាល់ខ្លួនរបស់សេណារីយ៉ូទៅជាមួយវា។</p>';
$ec_lang['lpn_guide_prop_scn_term']='ក្នុងសេណារីយ៉ូមួយ';
$ec_lang['lpn_guide_prop_scn_def']='<p>ក្នុងសេណារីយ៉ូផ្សេងក្រៅពី មូលដ្ឋាន ការកែសម្រួលតម្លៃដែលសេណារីយ៉ូអាចជំនួសបានត្រូវបានរក្សាទុកជាតម្លៃផ្ទាល់ខ្លួនរបស់សេណារីយ៉ូដែលបើក ហើយជួរដេកត្រូវបានសម្គាល់នៅខាងឆ្វេងរបស់វា។ ធាតុ <strong>សេណារីយ៉ូ៖ កម្មវិធីគ្រប់គ្រង</strong> ពិពណ៌នាអំពីសញ្ញាសម្គាល់ ហើយរាយអ្វីដែលដូចគ្នាក្នុងគ្រប់សេណារីយ៉ូ៖ លេខសម្គាល់ <strong>ការពិពណ៌នា</strong> និង<strong>ស្លាកសម្គាល់</strong>គឺដូចគ្នា។ អតិថិជនមិនមានតម្លៃសេណារីយ៉ូទេ។ ការប្ដូរសេណារីយ៉ូទុក <strong>លក្ខណៈសម្បត្តិ</strong> បើកនៅលើធាតុតែមួយ ដោយបង្ហាញតម្លៃនៃសេណារីយ៉ូដែលឥឡូវនេះបើក។</p>';
$ec_lang['lpn_guide_prop_multi_term']='ធាតុច្រើនត្រូវបានជ្រើសរើស';
$ec_lang['lpn_guide_prop_multi_def']='<p>ចំណងជើងអាន ឧទាហរណ៍ ជ្រើសរើស 2។ ប្រអប់មានមួយផ្នែកសម្រាប់ប្រភេទធាតុនីមួយៗក្នុងការជ្រើសរើស ដែលមានក្បាលជាឈ្មោះប្រភេទ និងចំនួនធាតុនៃប្រភេទនោះ ដូចក្នុង បំពង់ (2) ហើយផ្នែកនីមួយៗអាចបត់បាន។ ផ្នែកមួយរាយលក្ខណៈសម្បត្តិដែល <strong>តារាង</strong> មានជាជួរឈរ ហើយដែលអាចកំណត់លើគ្រប់ធាតុក្នុងវា។ លទ្ធផល និងតម្លៃដែលប្រភេទបំពង់ចែងមិនត្រូវបានរាយទេ។ ជួរដេកមួយបង្ហាញតម្លៃដែលធាតុចែករំលែក ឬ ខុសៗគ្នា ដែលវាខុសគ្នា។</p><p>ការវាយតម្លៃទៅក្នុងជួរដេកមួយកំណត់វាលើគ្រប់ធាតុនៃប្រភេទនោះក្នុងការជ្រើសរើស។ ជួរដេកដែលមិនត្រូវបានប៉ះមិនសរសេរអ្វីទេ។ សេចក្ដីជូនដំណឹងមួយចែងចំនួន ដូចក្នុង Set Diameter (in) on 2. ហើយ <strong>ត្រឡប់ក្រោយ</strong> មួយដងត្រឡប់ជួរដេកទាំងមូល។ ក្នុងសេណារីយ៉ូផ្សេងក្រៅពី មូលដ្ឋាន តម្លៃត្រូវបានរក្សាទុកជាតម្លៃផ្ទាល់ខ្លួន។</p>';
$ec_lang['lpn_guide_prop_example_def']='<p>បើកឧទាហរណ៍ Net1 ហើយចុចបំពង់ 10។ <strong>លក្ខណៈសម្បត្តិ</strong> រាយធាតុបញ្ចូល ហើយបន្ទាប់មកលទ្ធផលនៅពេលដែលបានបង្ហាញ៖ <strong>លំហូរ</strong> 1866.2 gpm <strong>ល្បឿន</strong> 2.4 ft/sec និង<strong>ការបាត់បង់ក្បាលទឹក</strong> 19.12 ft H2O។</p><p>ចុចបំពង់ 113 ហើយចុចជាមួយ Shift លើបំពង់ 31។ ចំណងជើងអាន ជ្រើសរើស 2 ផ្នែកតែមួយគឺ បំពង់ (2) ហើយ <strong>អង្កត់ផ្ចិត</strong> បង្ហាញ ខុសៗគ្នា ពីព្រោះបំពង់ 31 គឺ 6 in. ហើយបំពង់ 113 គឺ 8 in.។ បញ្ចូល 10 សម្រាប់ <strong>អង្កត់ផ្ចិត</strong>។ សេចក្ដីជូនដំណឹងអាន Set <strong>Diameter</strong> (in) on 2. បំពង់ទាំងពីរឥឡូវនេះ 10 in. ហើយ <strong>ត្រឡប់ក្រោយ</strong> មួយដងត្រឡប់ពួកវាទៅ 6 និង 8 in.។</p>';
// The Settings chapter, in the entry for the Settings box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_settings_box">. Held by dev/lpn-spike/user-guide-settings-harness.js.
$ec_lang['lpn_guide_set_where_term']='ផ្នែក និងកន្លែងដែលការកំណត់ត្រូវបានរក្សាទុក';
$ec_lang['lpn_guide_set_where_def']='<p>បញ្ជីនៅខាងឆ្វេងនៃប្រអប់លោតទៅផ្នែកមួយ ឬចំណងជើងរងមួយ។ ផ្នែកទាំងនោះគឺ <strong>ការមើលឃើញទិន្នន័យ</strong> (<strong>ស្លាកថ្នាំង</strong> <strong>ពណ៌ថ្នាំង</strong> <strong>ស្លាកតំណ</strong> <strong>ពណ៌តំណ</strong> <strong>អតិថិជន</strong> និង <strong>ទាំងអស់</strong>) <strong>ផែនទី</strong> <strong>ទំព័រ</strong> <strong>ធាតុ</strong> (<strong>បុព្វបទលេខសម្គាល់</strong> <strong>តម្លៃពេលបង្កើតថ្មី</strong> និង <strong>លក្ខណៈសម្បត្តិផ្ទាល់ខ្លួន</strong>) <strong>ការគណនា</strong> (<strong>ឧបករណ៍ដោះស្រាយ</strong> <strong>ខ្នាតវាស់</strong> <strong>ពេលវេលា</strong> <strong>ធារាសាស្ត្រ</strong> <strong>ថាមពល</strong> និង<strong>គុណភាពទឹក</strong>) និង <strong>កិត្តិយស</strong>។ ចំណងជើងរងនីមួយៗសម្គាល់ថាតើការកំណត់របស់វា <strong>បានរក្សាទុកជាមួយគម្រោង</strong> ឬ <strong>បានរក្សាទុកក្នុងកម្មវិធីរុករកនេះ</strong>។ អ្វីៗទាំងអស់ត្រូវបានរក្សាទុកជាមួយគម្រោង លើកលែងតែការកំណត់ក្រោម <strong>ទំព័រ</strong> និងជួរដេកមួយក្នុង <strong>ឧបករណ៍ដោះស្រាយ</strong> គឺ <strong>បង្ហាញប្រអប់វឌ្ឍនភាពដំណើរការ</strong> ដែលត្រូវបានសម្គាល់ <strong>បានរក្សាទុកក្នុងកម្មវិធីរុករកនេះ</strong> នៅលើជួរដេកនោះផ្ទាល់។</p><p>ផ្ទាំង <strong>ការកំណត់</strong> ក្នុង <strong>តារាង</strong> រាយការកំណត់ដូចគ្នាជាជួរដេក ជាមួយ <strong>ប្រភេទ</strong> និង <strong>តម្លៃ</strong> របស់វា ដូច្នេះការកំណត់ក៏អាចត្រូវបានរក និងត្រួតពិនិត្យនៅទីនោះដែរ។</p>';
$ec_lang['lpn_guide_set_search_term']='ការស្វែងរក';
$ec_lang['lpn_guide_set_search_def']='<p>វាយពាក្យមួយ ឬច្រើនក្នុង <strong>ស្វែងរកការកំណត់</strong> ដើម្បីរាយតែការកំណត់ដែលនិយាយពីពាក្យទាំងនោះទាំងអស់ ក្នុងឈ្មោះ ឬក្នុងព័ត៌មានជំនួយ។ ពាក្យដែលត្រូវនឹងចំណងជើងមួយ បង្ហាញគ្រប់ការកំណត់ក្រោមចំណងជើងនោះ។ ឧទាហរណ៍ opacity រាយ <strong>ភាពស្រអាប់សញ្ញា (០ ដល់ ១)</strong> និង <strong>ភាពស្រអាប់រូបភាពផ្ទៃខាងក្រោយ (០ ដល់ ១)</strong> opacity symbol រាយតែមួយទីមួយ ហើយ sprinklers រាយ <strong>និទស្សន្តកន្លែងលេច</strong> ដែលព័ត៌មានជំនួយរបស់វានិយាយពី sprinklers ប៉ុន្តែឈ្មោះរបស់វាមិននិយាយទេ។ ការស្វែងរកមិនផ្លាស់ប្ដូរការកំណត់ណាមួយទេ។</p>';
$ec_lang['lpn_guide_set_scn_term']='ការកំណត់ក្នុងសេណារីយ៉ូមួយ';
$ec_lang['lpn_guide_set_scn_def']='<p>ក្នុងសេណារីយ៉ូផ្សេងក្រៅពី មូលដ្ឋាន តម្លៃដែលបានវាយសម្រាប់ការកំណត់ដែលសេណារីយ៉ូអាចជំនួសបាន ត្រូវបានរក្សាទុកជាតម្លៃផ្ទាល់ខ្លួន ហើយជួរដេកត្រូវបានសម្គាល់ដោយចំណុចពេញ។ ត្រីកោណសម្គាល់ការកំណត់ដែលសេណារីយ៉ូខាងក្រោមសេណារីយ៉ូដែលបើកមានតម្លៃផ្ទាល់ខ្លួន។ ធាតុ <strong>សេណារីយ៉ូ៖ កម្មវិធីគ្រប់គ្រង</strong> រាយថាតើការកំណត់ណាអាចត្រូវបានជំនួស។ ខ្នាតវាស់ដូចគ្នាក្នុងគ្រប់សេណារីយ៉ូ។ កំណត់ឡើងវិញតម្លៃលំនាំដើម ត្រូវបានបិទពន្លឺក្រៅ មូលដ្ឋាន ហើយ អនុវត្តតម្លៃធាតុថ្មីទាំងនេះទៅគ្រប់ធាតុដែលមានស្រាប់ ត្រូវបានបដិសេធនៅទីនោះ ពីព្រោះវាផ្លាស់ប្ដូរគំនូរខ្លួនឯង។</p>';
$ec_lang['lpn_guide_set_units_term']='ការផ្លាស់ប្ដូរខ្នាត';
$ec_lang['lpn_guide_set_units_def']='<p>បរិមាណនីមួយៗមានខ្នាតផ្ទាល់ខ្លួនក្នុង <strong>ខ្នាតវាស់</strong>។ ពេលតម្លៃក្នុងគម្រោងត្រូវបានបញ្ចូលក្នុងខ្នាតនោះ ការផ្លាស់ប្ដូរវាសួរសំណួរមួយជាមុនសិន។ <strong>បម្លែង</strong> សរសេរលេខឡើងវិញដោយការបម្លែង ដោយបង្គត់ទៅតាម <strong>ខ្ទង់ទសភាគ</strong> ដែលអ្នកផ្ដល់ (ទទេមានន័យថាមិនបង្គត់) ដូច្នេះបណ្ដាញនៅដដែលតាមរូបវន្ត៖ <strong>ត្រឡប់ក្រោយ</strong> មួយដងស្ដារលេខ និងខ្នាត។ <strong>រក្សា</strong> ទុកគ្រប់លេខដូចដែលបានវាយ ហើយអានវាក្នុងខ្នាតថ្មី។ <strong>បោះបង់</strong> ទុកអ្វីៗនៅដដែល។</p><p>ឧទាហរណ៍លើ Net1៖ ជ្រើសរើស mm សម្រាប់ <strong>អង្កត់ផ្ចិត</strong> ក្នុង <strong>ខ្នាតវាស់</strong>។ ពេលវាលទទេ <strong>បម្លែង</strong> សរសេរតម្លៃ 13 ឡើងវិញ ហើយបំពង់ 10 អាន 457.2 mm។ <strong>រក្សា</strong> ទុកតម្លៃ 13 ដដែល ហើយបំពង់ 10 អាន 18 mm។</p>';
$ec_lang['lpn_guide_set_assets_term']='ធាតុថ្មី និងការអនុវត្តតម្លៃទៅធាតុដែលមានស្រាប់';
$ec_lang['lpn_guide_set_assets_def']='<p><strong>បុព្វបទលេខសម្គាល់</strong> និង <strong>តម្លៃពេលបង្កើតថ្មី</strong> គឺសម្រាប់ធាតុដែលនឹងត្រូវបានគូរពីពេលនេះទៅ។ ពួកវាមិនផ្លាស់ប្ដូរធាតុដែលបានគូររួចហើយទេ។ <strong>អនុវត្តទៅគ្រប់ធាតុ</strong> នៅជាប់ <strong>បុព្វបទលេខសម្គាល់</strong> ផ្ដល់ឲ្យគ្រប់ធាតុដែលមានស្រាប់នៃប្រភេទនោះនូវលេខសម្គាល់ដែលចាប់ផ្ដើមដោយបុព្វបទ ហើយនីមួយៗរក្សាលេខរបស់វា ហើយលេខសម្គាល់ដែលមិនបញ្ចប់ដោយលេខមិនត្រូវបានផ្លាស់ប្ដូរទេ។ អនុវត្តតម្លៃធាតុថ្មីទាំងនេះទៅគ្រប់ធាតុដែលមានស្រាប់ ជំនួសលក្ខណៈសម្បត្តិទាំងនោះលើគ្រប់ធាតុដែលមានស្រាប់ បន្ទាប់ពីសំណួរមួយ ប៉ុន្តែសម្រាប់តែលក្ខណៈសម្បត្តិដែលស្លាករបស់វាកំពុងបង្ហាញលើផែនទី។ <strong>ត្រឡប់ក្រោយ</strong> ត្រឡប់វា។</p>';
$ec_lang['lpn_guide_set_reset_term']='កំណត់ឡើងវិញតម្លៃលំនាំដើម និងលុបអ្វីៗទាំងអស់នៅលើទំព័រនេះ';
$ec_lang['lpn_guide_set_reset_def']='<p>កំណត់ឡើងវិញតម្លៃលំនាំដើម សួរជាមុនសិន ហើយបន្ទាប់មកត្រឡប់<strong>បុព្វបទលេខសម្គាល់</strong> តម្លៃធាតុថ្មី ការកំណត់ឧបករណ៍ដោះស្រាយ រូបរាងផែនទី ទីតាំងសញ្ញាពន្យល់ និងស្លាកដែលអាចមើលឃើញរបស់គម្រោងដែលបានបើក ទៅតម្លៃដើមរបស់វា។ បណ្ដាញមិនត្រូវបានផ្លាស់ប្ដូរទេ គម្រោងផ្សេងទៀតមិនរងផលប៉ះពាល់ទេ ហើយ <strong>ត្រឡប់ក្រោយ</strong> មួយដងដាក់ការកំណត់ត្រឡប់មកវិញ។</p><p><strong>លុបអ្វីៗទាំងអស់នៅលើទំព័រនេះ</strong> សួរជាមុនសិន ហើយបន្ទាប់មកលុបគ្រប់គម្រោង គ្រប់រូបភាពផ្ទៃខាងក្រោយ គ្រប់ការកំណត់ និងជម្រើសខ្នាតដែលបានរក្សាទុកក្នុងកម្មវិធីរុករកនេះ ហើយផ្ទុកទំព័រឡើងវិញដូចអ្វីដែលអ្នកទស្សនាថ្មីនឹងឃើញ។ វាមិនអាចត្រឡប់វិញបានទេ។</p>';
// The Toolbar chapter (Task 785), terms in the Toolbar section above its rows. Held by
// dev/lpn-spike/user-guide-toolbar-harness.js.
$ec_lang['lpn_guide_tb_row_term']='ការអានជួរដេកមួយ';
$ec_lang['lpn_guide_tb_row_def']='<p>ជួរដេកនីមួយៗគឺជាប៊ូតុងរបារឧបករណ៍មួយ តាមលំដាប់នៃរបារ ជាមួយបន្ទាត់ខណ្ឌរវាងក្រុម។ ជួរដេកមួយបង្ហាញរូបតំណាង ឈ្មោះ និងព័ត៌មានជំនួយរបស់ប៊ូតុង ហើយបន្ទាប់មកគ្រាប់ចុចរបស់វា។ ពេលជួរដេកម៉ឺនុយធ្វើរឿងដូចគ្នា ជួរដេកក៏បង្ហាញផ្លូវម៉ឺនុយបន្ទាប់ពីពាក្យ ក៏នៅក្នុងម៉ឺនុយ។ ការចុចជួរដេកមួយចង្អុលទៅប៊ូតុងលើរបារឧបករណ៍។ វាមិនដំណើរការប៊ូតុងទេ។ ពេលប៊ូតុងមិនស្ថិតលើអេក្រង់ ជួរដេកបើកជួរដេកម៉ឺនុយដែលធ្វើរឿងដូចគ្នា។</p>';
$ec_lang['lpn_guide_tb_dim_term']='ឈ្មោះដែលបិទពន្លឺ';
$ec_lang['lpn_guide_tb_dim_def']='<p>ឈ្មោះដែលបិទពន្លឺជារបស់ប៊ូតុងដែលមិនស្ថិតលើអេក្រង់ឥឡូវនេះ។ ប៊ូតុងដែលស្ថិតលើអេក្រង់មិនត្រូវបានបិទពន្លឺទេ មិនថាវាអាចធ្វើសកម្មភាពនៅពេលនោះឬអត់។ <strong>ដំណើរការ</strong> ត្រូវបានបិទពន្លឺពេល <strong>គណនាឡើងវិញដោយស្វ័យប្រវត្តិ</strong> ត្រូវបានធីក ពីព្រោះប៊ូតុងលេចឡើងតែពេលការកំណត់នោះត្រូវបានដោះធីក។</p><p>លើទូរស័ព្ទក្នុងរបៀបបញ្ឈរ មានតែការគ្រប់គ្រងដំណើរការប្រាំប៉ុណ្ណោះដែលនៅលើរបារឧបករណ៍។ គ្រប់ឈ្មោះផ្សេងទៀតត្រូវបានបិទពន្លឺ ហើយការចុចមួយបើកជួរដេកម៉ឺនុយដែលធ្វើរឿងដូចគ្នា។ ប៊ូតុង <strong>ផ្ទាំងខាងក្រោម</strong> គ្មានជួរដេកម៉ឺនុយទេ ដូច្នេះជួរដេករបស់វាអាចនិយាយបានតែថា ការគ្រប់គ្រងមិនស្ថិតលើអេក្រង់។</p>';
$ec_lang['lpn_guide_tb_two_term']='ប៊ូតុងដែលមានត្រីកោណជ្រុង';
$ec_lang['lpn_guide_tb_two_def']='<p><strong>ពង្រីកឲ្យសមនឹងអេក្រង់</strong> និង <strong>ជ្រើសរើសបង្អួច</strong> មានត្រីកោណតូចមួយនៅជ្រុងខាងក្រោមស្ដាំ។ ការចុចប៊ូតុងជាលើកទីពីរ ដោយគ្មានអ្វីត្រូវបានចុចរវាងនោះ ផ្លាស់ប្ដូរវា៖ <strong>ពង្រីកឲ្យសមនឹងអេក្រង់</strong> ក្លាយជា <strong>បង្អួចពង្រីក</strong> ហើយ <strong>ជ្រើសរើសបង្អួច</strong> វិលតាមរូបរាងបង្អួច ខ្សែរូបភាព និងពហុកោណ។ ការចុចជ្រុងនៃ <strong>ពង្រីកឲ្យសមនឹងអេក្រង់</strong> ចូលរបៀប <strong>បង្អួចពង្រីក</strong> ភ្លាមៗ ដោយមិនពង្រីកឲ្យសមនឹងទិដ្ឋភាព។</p>';
// The Menus chapter (Task 785), two terms after the ruled keys table. Held by dev/lpn-spike/user-guide-menus-harness.js.
$ec_lang['lpn_guide_mn_list_term']='ការអានបញ្ជីម៉ឺនុយ';
$ec_lang['lpn_guide_mn_list_def']='<p>បញ្ជីត្រូវបានគូរពីម៉ឺនុយខ្លួនឯង៖ <strong>ឯកសារ</strong> <strong>កែសម្រួល</strong> <strong>ផែនទី</strong> <strong>ទឹក</strong> និង <strong>ជំនួយ</strong> ក្រោមចំណងជើងរៀងៗខ្លួន ដោយជួរដេកនៃម៉ឺនុយរងត្រូវបានចូលបន្ទាត់ក្រោមជួរដេកដែលបើកវា និងមានបន្ទាត់ខណ្ឌរវាងក្រុម។ វាលើកលែងជួរដេកដែលត្រូវបានលាក់ឥឡូវនេះ ចំណងជើងក្នុងម៉ឺនុយ និងជួរដេកដែលដាក់ឈ្មោះពីគម្រោង ឬកម្មវិធីរុករក ដូចជាឈ្មោះសេណារីយ៉ូ។ វាទៅជម្រៅម៉ឺនុយរងតែមួយកម្រិត ហើយវាមិនមានធាតុសម្រាប់ម៉ឺនុយភាសាទេ។ ជួរដេកដែលត្រូវបានបិទឥឡូវនេះនៅតែត្រូវបានរាយ ដោយគ្មានសញ្ញាបង្ហាញថាវាត្រូវបានបិទ។ ការចុចជួរដេកមួយបើកម៉ឺនុយ និងម៉ឺនុយរងជាមួយជួរដេកនោះត្រូវបានចង្អុល។ វាមិនដំណើរការជួរដេកនោះទេ។</p>';
$ec_lang['lpn_guide_mn_kbd_term']='ម៉ឺនុយពីក្តារចុច';
$ec_lang['lpn_guide_mn_kbd_def']='<p>អក្សរបន្ទាប់ពី Alt+Shift គឺជាគ្រាប់ចុចនៅទីតាំងថេរ F សម្រាប់ <strong>ឯកសារ</strong> E សម្រាប់ <strong>កែសម្រួល</strong> M សម្រាប់ <strong>ផែនទី</strong> W សម្រាប់ <strong>ទឹក</strong> H សម្រាប់ <strong>ជំនួយ</strong> និង L សម្រាប់ ភាសា លើគ្រប់ប្លង់ក្តារចុច និងក្នុងគ្រប់ភាសា។ បន្ទាប់ពី F10 អក្សរនៃម៉ឺនុយតែឯងបើកវា ហើយ Esc លើរបារម៉ឺនុយត្រឡប់ការផ្ដោតទៅកន្លែងដែលវានៅ។</p><p>ជួរដេកដែលមានតែទ្រនិចអាចប្រើបាន គ្មានអក្សរទេ ហើយគ្រាប់ចុចព្រួញរំលងពួកវា។ ពួកវារួមមាន <strong>ចំណុចកំណត់</strong> ការជ្រើសរើសតំបន់បី ឧបករណ៍<strong>បញ្ចូល</strong> <strong>បង្អួចពង្រីក</strong> និង<strong>រូបថតអេក្រង់</strong>។</p>';
// The Map chapter (Task 785): terms after the ruled keys table. Held by dev/lpn-spike/user-guide-map-harness.js.
$ec_lang['lpn_guide_map_undo_term']='ត្រឡប់ក្រោយ និងធ្វើឡើងវិញ';
$ec_lang['lpn_guide_map_undo_def']='<p>Ctrl+Z ត្រឡប់ការផ្លាស់ប្ដូរចុងក្រោយ ហើយ Ctrl+Y ឬ Ctrl+Shift+Z ធ្វើវាឡើងវិញ។ ក្នុងក្រឡា <strong>តារាង</strong> គ្រាប់ចុចជារបស់គម្រោងពេលក្រឡាត្រូវបានជ្រើសរើសប៉ុណ្ណោះ ហើយជារបស់អត្ថបទក្នុងក្រឡាពេលការវាយចាប់ផ្ដើម។ ទំព័ររក្សា 20 ជំហានចុងក្រោយ ក្នុងអង្គចងចាំតែប៉ុណ្ណោះ ហើយការប្ដូរគម្រោងសម្អាតពួកវា។ ជំហានមួយស្ដារសេណារីយ៉ូ សេណារីយ៉ូដែលបើក និងខ្នាត រួមជាមួយគំនូរ។</p>';
$ec_lang['lpn_guide_map_del_def']='<p>Delete ឬ Backspace លុបការជ្រើសរើស លើកលែងតែពេលកំពុងវាយក្នុងវាល ដែលគ្រាប់ចុចកែអត្ថបទរបស់វាល។ ពេលគ្មានអ្វីត្រូវបានជ្រើសរើស Delete បង្ហាញសារថាគ្មានអ្វីត្រូវបានជ្រើសរើស ហើយ Backspace មិនធ្វើអ្វីទេ។ <strong>ត្រឡប់ក្រោយ</strong> មួយដងត្រឡប់ការលុបធាតុច្រើន។ ក្នុងសេណារីយ៉ូផ្សេងក្រៅពី មូលដ្ឋាន Delete មិនដកធាតុដែលមានក្នុង មូលដ្ឋាន ទេ ធាតុ <strong>សេណារីយ៉ូ៖ កម្មវិធីគ្រប់គ្រង</strong> ពិពណ៌នាអ្វីដែលវាធ្វើ។</p>';
$ec_lang['lpn_guide_map_esc_term']='Esc';
$ec_lang['lpn_guide_map_esc_def']='<p>Esc ដែលបិទម៉ឺនុយ បញ្ជីទម្លាក់ចុះ ឬប្រអប់ មិនធ្វើអ្វីផ្សេងទៀតទេ។ ប្រអប់ <strong>លក្ខណៈសម្បត្តិ</strong> <strong>ការកំណត់</strong> និង <strong>បណ្ណាល័យ</strong> បិទតែពេលការផ្ដោតនៅក្នុងប្រអប់ ហើយទ្រនិចនៅលើវា។ ពេលគ្មានអ្វីទាំងនោះបើក Esc ត្រឡប់ឧបករណ៍សកម្មទៅ <strong>ជ្រើសរើស</strong> ហើយក្នុង <strong>ជ្រើសរើស</strong> វាសម្អាតការជ្រើសរើស។ បំពង់ដែលគូរពាក់កណ្ដាលត្រូវការ Esc មួយដងដើម្បីបោះបង់ និងទីពីរដើម្បីត្រឡប់ទៅ <strong>ជ្រើសរើស</strong>។ ក្នុងវាល Esc ជារបស់វាល។</p>';
$ec_lang['lpn_guide_map_letters_term']='អក្សរ ខ្ទង់ និងគ្រាប់ចុចពង្រីក';
$ec_lang['lpn_guide_map_letters_def']='<p>W ចាប់ផ្ដើម <strong>បង្អួចពង្រីក</strong> A ចាប់ផ្ដើមជ្រើសរើសតំបន់ (ការចុច A ម្ដងទៀតវិលតាមបង្អួច ខ្សែរូបភាព និងពហុកោណ) ហើយ F គូររូបគូរ។ គ្រាប់ចុចបូក ឬស្មើពង្រីកចូល ហើយគ្រាប់ចុចដកពង្រីកចេញ ម្ដងមួយជំហានកង់។ គ្រាប់ចុចទាំងនេះ និងខ្ទង់ 0 ដល់ 9 មិនធ្វើអ្វីលើផែនទីទេ ពេលគ្រាប់ចុចផ្សេងធ្វើឲ្យវាជាផ្លូវកាត់ ដូចជា Ctrl+C មិនធ្វើអ្វីពេលកំពុងវាយក្នុងវាល ហើយទុកអក្សរនៃម៉ឺនុយដែលបើកឲ្យជួរដេករបស់វា។ ខ្ទង់ដែលបានវាយលើក្រឡា <strong>តារាង</strong> ដែលបានជ្រើសរើស សរសេរជាន់ក្រឡាជំនួសឲ្យការជ្រើសរើសឧបករណ៍។</p>';
// The Tables chapter (Task 785): terms after the two ruled key tables. Held by dev/lpn-spike/user-guide-tables-harness.js.
$ec_lang['lpn_guide_tbl_tabs_term']='ផ្ទាំងរង';
$ec_lang['lpn_guide_tbl_tabs_def']='<p>ដើម្បីបើកផ្ទាំង ចុចប៊ូតុង <strong>ផ្ទាំងខាងក្រោម</strong> ឬជ្រើសរើស <strong>ទឹក</strong>, <strong>តារាង</strong>។ ផ្ទាំងរងរបស់វា ពីឆ្វេងទៅស្ដាំ គឺ <strong>ថ្នាំង</strong> <strong>អាងស្តុក</strong> <strong>ធុងទឹក</strong> <strong>បំពង់</strong> <strong>ម៉ាស៊ីនបូម</strong> <strong>វ៉ាល់</strong> អត្ថបទ <strong>អតិថិជន</strong> <strong>រូបគូរ</strong> <strong>ការកំណត់</strong> <strong>សេណារីយ៉ូ</strong> <strong>ស៊េរីពេលវេលា</strong> <strong>ទម្រង់បណ្ដោយ</strong> <strong>ប្រេកង់</strong> និង <strong>តុល្យភាពលំហូរ</strong>។ ផ្ទាំងរង <strong>សេណារីយ៉ូ</strong> ត្រូវបានបង្ហាញពេល <strong>របៀបមូលដ្ឋាន</strong> ត្រូវបានដោះធីក។ ទទឹងជួរឈរ លំដាប់ និងភាពមើលឃើញត្រូវបានរក្សាទុកក្នុងកម្មវិធីរុករកនេះ មិនមែនក្នុងគម្រោងទេ។</p>';
$ec_lang['lpn_guide_tbl_cell_term']='ការជ្រើសរើស ការបញ្ចូល និងការកែសម្រួលក្រឡាមួយ';
$ec_lang['lpn_guide_tbl_cell_def']='<p>ក្រឡាមួយស្ថិតក្នុងស្ថានភាពមួយក្នុងចំណោមបី។ ពេលវាត្រូវបានជ្រើសរើសប៉ុណ្ណោះ គ្រាប់ចុចព្រួញផ្លាស់ទីពីក្រឡាមួយទៅក្រឡាមួយ ហើយ Ctrl+Z គឺ <strong>ត្រឡប់ក្រោយ</strong> របស់គម្រោង។ ការវាយតួអក្សរលើក្រឡាដែលបានជ្រើសរើសចាប់ផ្ដើមការបញ្ចូល៖ អត្ថបទដែលបានវាយជំនួសតម្លៃ ហើយគ្រាប់ចុចព្រួញបញ្ជាក់វា និងផ្លាស់ទីទៅក្រឡាបន្ទាប់។ F2 ឬការចុចទ្វេដងបើកក្រឡាដើម្បីកែសម្រួលវា៖ ទ្រនិចអក្សរស្ថិតក្នុងតម្លៃ ហើយគ្រាប់ចុចព្រួញផ្លាស់ទីទ្រនិចអក្សរ។ ក្នុងការបញ្ចូល និងក្នុងការកែសម្រួល Ctrl+Z ត្រឡប់ការវាយ។ Esc បោះបង់ការបញ្ចូល ឬការកែសម្រួល ហើយទុកក្រឡាឲ្យត្រូវបានជ្រើសរើស។</p>';
$ec_lang['lpn_guide_tbl_fill_term']='ការបំពេញ តម្រង និងសេណារីយ៉ូ';
$ec_lang['lpn_guide_tbl_fill_def']='<p>Ctrl+D បំពេញជួរដែលបានជ្រើសរើសចុះក្រោមពីជួរដេកខាងលើរបស់វា ហើយ Ctrl+Enter បំពេញវាដោយតម្លៃនៃក្រឡាសកម្ម។ ទាំងពីរទុកជួរឈរ<strong>លេខសម្គាល់</strong> និងក្រឡាសម្រាប់អានតែប៉ុណ្ណោះ ហើយសេចក្ដីជូនដំណឹងមួយចែងថាតើក្រឡាប៉ុន្មានត្រូវបានបំពេញ និងប៉ុន្មានមិនត្រូវបានផ្លាស់ប្ដូរ។ Ctrl+Shift+L បង្ហាញតែធាតុដែលបានជ្រើសរើសលើផែនទី។ ពេលតម្រងបើក Ctrl+A និង Ctrl+D ធ្វើលើជួរដេកដែលបានបង្ហាញតែប៉ុណ្ណោះ ហើយជួរដេកដែលត្រូវបានកែសម្រួលរហូតលែងត្រូវនឹងនៅដដែលរហូតដល់តម្រងត្រូវបានអនុវត្តម្ដងទៀត។</p><p>ក្នុងសេណារីយ៉ូផ្សេងក្រៅពី មូលដ្ឋាន ការកែសម្រួលក្រឡា Ctrl+D Ctrl+Enter និងការបិទភ្ជាប់ ត្រូវបានរក្សាទុកជាតម្លៃផ្ទាល់ខ្លួនរបស់សេណារីយ៉ូដែលបើក។</p>';
// The Boxes chapter (Task 785): terms after Tom's two paragraphs. Held by dev/lpn-spike/user-guide-boxes-harness.js.
$ec_lang['lpn_guide_bx_dock_term']='ការភ្ជាប់ និងផ្ទាំងរង';
$ec_lang['lpn_guide_bx_dock_def']='<p>ជ្រុងនៃរបារចំណងជើងរបស់ប្រអប់មាន <strong>ភ្ជាប់នៅខាងឆ្វេងនៃផែនទី</strong> <strong>ភ្ជាប់នៅខាងស្ដាំនៃផែនទី</strong> និង <strong>អណ្ដែត</strong> ហើយពេលប្រអប់ត្រូវបានភ្ជាប់ មាន <strong>លាក់ស្វ័យប្រវត្តិ</strong>។ ប្រអប់ដែលបានភ្ជាប់គឺជាជួរឈរមួយនៅជាប់ផែនទី។ ជាមួយ <strong>លាក់ស្វ័យប្រវត្តិ</strong> វាជាផ្ទាំងរងមួយលើបន្ទះស្តើងនៅគែមផែនទី។ ផ្ទាំងរងបើកប្រអប់ពេលដាក់ទ្រនិចពីលើ បន្ទាប់ពី 150 ms ជាមួយកណ្ដុរ ឬប៊ិច ឬពេលចុច ឬប៉ះ។ ប្រអប់បត់ទៅជាផ្ទាំងរងរបស់វា ពេលទ្រនិចចាកចេញពីវា ហើយការផ្ដោតមិននៅក្នុងវា ពេលអ្នកចុចកន្លែងណាក៏បានខាងក្រៅវា ឬពេលអ្នកចុច Esc។ ប្រអប់ដែលបានបត់នៅតែបើក។ ជួរដេកម៉ឺនុយ ឬប៊ូតុងរបារឧបករណ៍ដែលបើកវា ពង្រីកវាពីផ្ទាំងរងរបស់វា។</p><p>ការអូសប្រអប់ដែលបានភ្ជាប់ដោយរបារចំណងជើងរបស់វា ធ្វើឲ្យវាអណ្ដែត ហើយបិទការលាក់ស្វ័យប្រវត្តិ។ ប្រអប់ដែលភ្ជាប់នៅខាងតែមួយចែករំលែកទទឹងតែមួយ ហើយផែនទីរក្សាយ៉ាងតិច 320 px។ ផ្ទាំងរងត្រូវបានតម្រៀបឡើងវិញដោយការអូសពួកវា ឬដោយចុច Alt+Up ឬ Alt+Down លើផ្ទាំងរងដែលមានការផ្ដោត។</p>';
$ec_lang['lpn_guide_bx_keep_term']='អ្វីដែលប្រអប់ចងចាំ';
$ec_lang['lpn_guide_bx_keep_def']='<p>ប្រអប់នីមួយៗរក្សាក្នុងកម្មវិធីរុករកនេះ នូវកន្លែងដែលវាអណ្ដែត ទំហំរបស់វា ថាតើវាបើក ខាងដែលវាភ្ជាប់ ថាតើវាលាក់ស្វ័យប្រវត្តិ ទទឹងដែលបានភ្ជាប់របស់វា និងទីតាំងនៃផ្ទាំងរងរបស់វា។ <strong>លក្ខណៈសម្បត្តិ</strong>, <strong>ការវិភាគភាពសំខាន់</strong>, <strong>ការធ្វើមាត្រដ្ឋានតម្រូវការ</strong> និង <strong>ការក្រិតតាមទិន្នន័យ</strong> រក្សាតែខាងដែលវាភ្ជាប់ ការលាក់ស្វ័យប្រវត្តិ ទីតាំងផ្ទាំងរង និងថាតើវាបើក កន្លែងដែលវាអណ្ដែតមានតែមួយការផ្ទុកទំព័រប៉ុណ្ណោះ។ កម្មវិធីរុករកដែលគ្មានប្លង់ដែលបានរក្សាទុក ចាប់ផ្ដើមដោយប្រអប់មួយចំនួនភ្ជាប់ជាផ្ទាំងរង ហើយគ្មានអ្វីត្រូវបានរក្សាទុកទេ រហូតដល់ប្រអប់មួយត្រូវបានផ្លាស់ប្ដូរ។</p>';
$ec_lang['lpn_guide_bx_phone_term']='លើទូរស័ព្ទ';
$ec_lang['lpn_guide_bx_phone_def']='<p>នៅ 640 px ឬតូចជាងនេះ ប្រអប់ដែលបានភ្ជាប់តែងតែជាផ្ទាំងរងលាក់ស្វ័យប្រវត្តិ ហើយវាបើកជាផ្ទាំងមួយពីលើផែនទី។ គ្មានអ្វីត្រូវបានខ្ទាស់ទេ។ ប្រអប់ដែលមិនបានភ្ជាប់ពេញបង្អួច។</p>';
// The Fire flow analysis chapter (Task 785), in the entry for its box. Held by dev/lpn-spike/user-guide-fireflow-harness.js.
$ec_lang['lpn_guide_ff_asks_term']='អ្វីដែលត្រូវបានសួរពីថ្នាំងនីមួយៗ';
$ec_lang['lpn_guide_ff_asks_def']='<p>ថ្នាំងនីមួយៗដែលបានសាកល្បងទទួលការធ្វើតេស្តពីរ លើច្បាប់ចម្លងនៃបណ្ដាញនៅជំហានពេលវេលាលើអេក្រង់ និងក្នុងសេណារីយ៉ូដែលបើក។ ទីមួយសួរថាតើថ្នាំងអាចបញ្ជូនលំហូរប៉ុន្មានខណៈរក្សាសម្ពាធសល់។ លំហូរមួយត្រូវបានដកនៅថ្នាំង ហើយការដោះស្រាយម្ដងហើយម្ដងទៀតបង្រួមវា រហូតដល់ពិដានស្មើនឹង 10000 gpm។ ថ្នាំងដែលនៅតែរក្សាសម្ពាធសល់នៅពិដាន ត្រូវបានរាយការណ៍ថាបញ្ជូនលើសពិដាន។ ការធ្វើតេស្តទីពីរ ការត្រួតពិនិត្យរចនា ដកលំហូរដែលត្រូវការនៅថ្នាំង ហើយសួរថាតើថ្នាំងផ្សេងទៀតណាមួយក្នុងវិសាលភាពរបស់វាធ្លាក់ក្រោម <strong>សម្ពាធទាបបំផុតរបស់ប្រព័ន្ធដែលអនុញ្ញាត</strong> ឬបំពង់ណាមួយក្នុងវិសាលភាពរបស់វាដំណើរការលើស <strong>ល្បឿនខ្ពស់បំផុតដែលអនុញ្ញាត</strong>។ ការត្រួតពិនិត្យរចនាមិនត្រូវបានធ្វើទេ ពេលវិសាលភាពរបស់វាគឺ <strong>គ្មាន</strong>។</p><p>ថ្នាំងដែលមានលក្ខណៈសម្បត្តិ <strong>លំហូរពន្លត់អគ្គីភ័យដែលត្រូវការ</strong> ផ្ទាល់ខ្លួនរបស់វា ត្រូវបានសាកល្បងតាមតម្លៃនោះ ហើយថ្នាំងផ្សេងទៀតទាំងអស់តាមតម្លៃក្នុងប្រអប់។</p>';
$ec_lang['lpn_guide_ff_result_term']='ការអានលទ្ធផល';
$ec_lang['lpn_guide_ff_result_def']='<p>សេចក្ដីសង្ខេបរាប់ថ្នាំងដែលជាប់ការត្រួតពិនិត្យទាំងអស់ ថ្នាំងដែលធ្លាក់លំហូរពន្លត់អគ្គីភ័យ និងថ្នាំងដែលប៉ះពាល់ដល់ផ្នែកផ្សេងទៀតនៃប្រព័ន្ធ។ តារាងរាយ សម្រាប់ថ្នាំងនីមួយៗដែលបានសាកល្បង <strong>សម្ពាធថេរ</strong> មុនពេលលំហូរពន្លត់អគ្គីភ័យណាមួយត្រូវបានដក <strong>លំហូរដែលត្រូវការ</strong> <strong>សម្ពាធនៅលំហូរដែលត្រូវការ</strong> <strong>លំហូរដែលអាចមាន</strong> <strong>សម្ពាធសល់ដែលបានរក្សា</strong> <strong>ផលប៉ះពាល់អាក្រក់បំផុត</strong> និង <strong>ដែនកំណត់រចនា</strong> នៃការត្រួតពិនិត្យរចនា ចំនួន <strong>ការដំណើរការ</strong> ដែលជាចំនួននៃការដោះស្រាយបណ្ដាញទាំងមូល និង <strong>របៀបបរាជ័យ</strong>។ ក្រឡាដែលគ្មានលេខបង្ហាញសញ្ញាដាស មិនដែលជាសូន្យទេ។ ថ្នាំងដែលមិនអាចដោះស្រាយបានបង្ហាញមូលហេតុរបស់វាជំនួសលេខ។ តារាងបោះពុម្ពយ៉ាងច្រើន 200 ថ្នាំង ហើយចែងថាតើវាមិនបានបោះពុម្ពប៉ុន្មាន។</p>';
$ec_lang['lpn_guide_ff_marks_term']='រង្វង់ បញ្ឈប់ និងការវិភាគម្ដងមួយ';
$ec_lang['lpn_guide_ff_marks_def']='<p>បន្ទាប់ពីការដំណើរការ រង្វង់នៃថ្នាំងនីមួយៗដែលបានសាកល្បងត្រូវបានគូសរាងគ្រោងលើផែនទីតាមលទ្ធផលរបស់វា ហើយរាងខុសគ្នាតាមលំនាំបន្ទាត់ដាច់ ក៏ដូចជាតាមពណ៌។ ជ្រើសរើស <strong>ថ្នាំងដែលបានជ្រើសរើស</strong> ដើម្បីសាកល្បងតែថ្នាំងដែលបានជ្រើសរើសលើផែនទី អ្វីផ្សេងទៀតដែលត្រូវបានជ្រើសរើសត្រូវបានរាប់ ហើយមិនត្រូវបានសាកល្បងទេ។ <strong>បញ្ឈប់</strong> បញ្ចប់ការដំណើរការ ហើយរក្សាថ្នាំងដែលបានបញ្ចប់រួចហើយ។ មានតែការវិភាគមួយក្នុងចំណោមការវិភាគលំហូរពន្លត់អគ្គីភ័យ ភាពសំខាន់ និងការធ្វើមាត្រដ្ឋានតម្រូវការ ដំណើរការម្ដងមួយ។</p>';
$ec_lang['lpn_guide_ff_example_def']='<p>បើកឧទាហរណ៍ Net1 ជ្រើសរើស <strong>ទឹក</strong>, <strong>វិភាគ</strong>, <strong>ការវិភាគលំហូរពន្លត់អគ្គីភ័យ…</strong> ហើយចុច <strong>ដំណើរការ</strong> ជាមួយប្រអប់ដូចដែលវាបើក។ ជំហានពេលវេលាគឺ 0:00 ហើយការដំណើរការដោះស្រាយបណ្ដាញទាំងមូល 135 ដង។ ថ្នាំងប្រាំបីក្នុងចំណោមប្រាំបួនជាប់ការត្រួតពិនិត្យទាំងអស់។ ថ្នាំង N32 ធ្លាក់លំហូរពន្លត់អគ្គីភ័យ៖ សម្ពាធថេររបស់វាគឺ 111 psi នៅសល់ត្រឹមតែ 1.19 psi ត្រង់ 1000 gpm ដែលត្រូវការ ហើយលំហូរដែលអាចមានរបស់វាគឺ 892 gpm។ ថ្នាំង N31 អាចបញ្ជូន 1339 gpm ហើយថ្នាំង N12 លើសពី 10000 gpm។</p>';
// The Criticality analysis chapter (Task 785). Held by dev/lpn-spike/user-guide-criticality-harness.js.
$ec_lang['lpn_guide_cr_case_term']='អ្វីដែលករណីនីមួយៗធ្វើ';
$ec_lang['lpn_guide_cr_case_def']='<p>សម្រាប់តំណនីមួយៗក្នុងវិសាលភាព តំណត្រូវបានធ្វើឲ្យមិនសកម្មលើច្បាប់ចម្លងនៃបណ្ដាញ ហើយច្បាប់ចម្លងត្រូវបានដោះស្រាយនៅជំហានពេលវេលាលើអេក្រង់ក្នុងសេណារីយ៉ូដែលបើក។ ការដំណើរការមួយគឺជាការដោះស្រាយម្ដងសម្រាប់តំណនីមួយៗ និងម្ដងទៀតដោយគ្មានអ្វីខូច។ ថ្នាំងដែលនៅសល់គ្មានផ្លូវបើកទៅអាងស្តុក ឬធុងទឹក ត្រូវបានផ្ដាច់៖ វាត្រូវបានដកចេញមុនការដោះស្រាយ ហើយតម្រូវការរបស់វាត្រូវបានរាប់ជា <strong>តម្រូវការមិនបានបម្រើ</strong>។ ធុងទឹកមិនមែនជាប្រភពទេ។ តំណដែលការបាត់បង់របស់វាទុកថ្នាំងដែលមានតម្រូវការដោយគ្មានផ្លូវបើកទៅអាងស្តុក ឬថ្នាំងផ្គត់ផ្គង់ (ថ្នាំងដែលមានតម្រូវការអវិជ្ជមាន) ត្រូវបានវាយតម្លៃថាបរាជ័យ មិនថាសម្ពាធយ៉ាងណាក៏ដោយ ហើយថ្នាំងទាំងនោះត្រូវបានរាយក្នុងជួរឈរផ្ដាច់ក្រោយពាក្យ ត្រូវបានទុកចោលដោយគ្មានការផ្គត់ផ្គង់ ថ្នាំងផ្គត់ផ្គង់ដែលខ្លួនវាត្រូវបានផ្ដាច់ក៏ត្រូវបានរាយនៅទីនោះដែរ។ ពេញការក្លែងធ្វើលើរយៈពេលមួយ ធុងទឹកផ្គត់ផ្គង់រហូតដល់វាទទេ ដែលជួរឈរធុងទឹកទទេរាយការណ៍ ដូច្នេះថ្នាំងដែលមានតែធុងទឹកផ្គត់ផ្គង់មិនត្រូវបានរាយថាត្រូវបានទុកចោលដោយគ្មានការផ្គត់ផ្គង់ទេ។ ក្នុងចំណោមថ្នាំងដែលនៅតភ្ជាប់ <strong>ថ្នាំងក្រោមអប្បបរមា</strong> រាយថ្នាំងដែលសម្ពាធរបស់វាធ្លាក់ក្រោម <strong>សម្ពាធទាបបំផុតដែលអនុញ្ញាត</strong>។ ថ្នាំងដែលនៅក្រោមវារួចហើយដោយគ្មានអ្វីខូច មិនត្រូវបានរាប់ទល់នឹងតំណណាមួយទេ ហើយសេចក្ដីសង្ខេបចែងថាមានប៉ុន្មាន។ <strong>សម្ពាធទាបបំផុតដែលអនុញ្ញាត</strong> គឺជាការកំណត់ដូចគ្នានឹងប្រអប់ <strong>សម្ពាធទាបបំផុតរបស់ប្រព័ន្ធដែលអនុញ្ញាត</strong> នៃ <strong>ការវិភាគលំហូរពន្លត់អគ្គីភ័យ</strong>។</p>';
$ec_lang['lpn_guide_cr_dead_term']='ចុងបំពង់តន់ និងបញ្ជី';
$ec_lang['lpn_guide_cr_dead_def']='<p>តំណចុងបំពង់តន់គឺតំណដែលការដកវាចេញផ្ដាច់ថ្នាំងដែលអាចទៅដល់បានតែតាមរយៈវា។ អ្វីៗទាំងអស់នៅលើសពីវាគឺជាការខាតបង់របស់វា ដូច្នេះពេល <strong>រំលងចុងបំពង់តន់</strong> ត្រូវបានធីក តំណមិនត្រូវបានដោះស្រាយទេ ហើយសេចក្ដីសង្ខេបចែងថាមានប៉ុន្មានត្រូវបានរំលង។ បញ្ជីបង្ហាញសម្រាប់តំណនីមួយៗ <strong>តម្រូវការមិនបានបម្រើ</strong> <strong>ថ្នាំងដែលត្រូវផ្ដាច់</strong> និង <strong>ថ្នាំងក្រោមអប្បបរមា</strong> ដោយនីមួយៗមានលេខ និងលេខសម្គាល់ប្រាំដំបូង ហើយការចុចលេខសម្គាល់ទៅកាន់វាលើផែនទី។ តំណដែលធ្វើឲ្យប្រព័ន្ធខាតបង់អ្វីមួយត្រូវបានរាយមុន រហូតដល់ក្បាលជួរឈរមួយត្រូវបានចុចដើម្បីតម្រៀប ហើយសេចក្ដីសង្ខេបរាប់ពួកវាទល់នឹងចំនួនតំណដែលបានសាកល្បង។ ជ្រើសរើស <strong>តំណដែលបានជ្រើសរើស</strong> ដើម្បីបំបែកតែតំណដែលបានជ្រើសរើសលើផែនទី។</p>';
$ec_lang['lpn_guide_cr_example_def']='<p>បើកឧទាហរណ៍ Net1 ជ្រើសរើស <strong>ទឹក</strong>, <strong>វិភាគ</strong>, <strong>ការវិភាគភាពសំខាន់…</strong> បញ្ចូល 116 សម្រាប់ <strong>សម្ពាធទាបបំផុតដែលអនុញ្ញាត</strong> ហើយចុច <strong>ដំណើរការ</strong>។ ជំហានពេលវេលាគឺ 0:00 ហើយការដំណើរការដោះស្រាយបណ្ដាញទាំងមូល 14 ដង។ L9 (ម៉ាស៊ីនបូម) និង L10 ទុកតែធុងទឹកដើម្បីផ្គត់ផ្គង់បណ្ដាញ ដូច្នេះនីមួយៗត្រូវបានវាយតម្លៃថាបរាជ័យ ហើយរាយថ្នាំងថាត្រូវបានទុកចោលដោយគ្មានការផ្គត់ផ្គង់។ តំណបួនក្នុងចំណោម 13 ទម្លាក់ថ្នាំងមួយក្រោម 116 psi ពេលពួកវាមិនដំណើរការ៖ L9 (N10, N11 និង N21) L10 (N11 និង N21) L111 (N21 និង N22) និង L112 (N21 និង N22)។ ថ្នាំងពីរនៅក្រោម 116 psi រួចហើយដោយគ្មានអ្វីខូច ហើយមិនត្រូវបានរាប់ទេ។ ដោយសារ Net1 ជាបណ្ដាញរង្វិល ការបាត់តំណមួយមិនដែលផ្ដាច់ថ្នាំងណាមួយទេ។</p>';
// The Demand scaling chapter (Task 785). Held by dev/lpn-spike/user-guide-demandscale-harness.js.
$ec_lang['lpn_guide_ds_run_def']='<p><strong>ដំណើរការ</strong> គុណតម្រូវការនៅថ្នាំងដែលបានជ្រើសរើសនឹង <strong>មាត្រដ្ឋានតម្រូវការ</strong> លើច្បាប់ចម្លងនៃបណ្ដាញនៅជំហានពេលវេលាលើអេក្រង់ និងក្នុងសេណារីយ៉ូដែលបើក។ វាធ្វើការដោះស្រាយពីរ មួយជាមួយតម្រូវការដូចដែលវាមាន ហើយមួយទៀតបានធ្វើមាត្រដ្ឋាន។ លទ្ធផលរាយ <strong>សម្ពាធទាបបំផុត</strong> និង <strong>ល្បឿនខ្ពស់បំផុត</strong> ដោយនីមួយៗមានតម្លៃ <strong>ធ្វើមាត្រដ្ឋាន</strong> នៅជាប់តម្លៃ <strong>មិនធ្វើមាត្រដ្ឋាន</strong> ដែលជាតម្លៃដែលផែនទីបង្ហាញ។ បញ្ជីនីមួយៗមានដប់ជួរដេក ហើយប្រអប់ចែងថាតើវាមិនបង្ហាញតំណប៉ុន្មាន។ <strong>មាត្រដ្ឋានតម្រូវការ</strong>ត្រូវបានអនុវត្តបន្ថែមលើកត្តាគុណតម្រូវការរបស់សេណារីយ៉ូដែលបើក ហើយវាមិនត្រូវបានរក្សាទុកក្នុងគម្រោងទេ។</p>';
$ec_lang['lpn_guide_ds_find_def']='<p><strong>រក</strong> ស្វែងរកមាត្រដ្ឋានតម្រូវការពី 0 ដល់ 20 ទៅ 0.01 ជិតបំផុត សម្រាប់មាត្រដ្ឋានធំបំផុតដែលគ្រប់ថ្នាំងដែលបានជ្រើសរើសរក្សាយ៉ាងតិច <strong>សម្ពាធទាបបំផុតដែលអនុញ្ញាត</strong>។ វារាយការណ៍មាត្រដ្ឋាន និងសម្ពាធទាបបំផុតនៅទីនោះ ហើយដូចគ្នាសម្រាប់ជំហានបន្ទាប់ឡើងលើ ដែលសម្ពាធធ្លាក់ក្រោមដែនកំណត់ជាលើកដំបូង។ ប្រសិនបើតម្រូវការដូចដែលបានបញ្ចូលទុកថ្នាំងមួយនៅក្រោមដែនកំណត់រួចហើយ ចម្លើយត្រូវបានសម្គាល់ដោយសញ្ញាព្រមាន។ ប្រសិនបើគ្រប់ថ្នាំងរក្សាដែនកំណត់នៅ 20 ចម្លើយនិយាយដូច្នេះ។ <strong>បញ្ឈប់</strong> បញ្ចប់ការស្វែងរកដោយគ្មានចម្លើយ។ <strong>សម្ពាធទាបបំផុតដែលអនុញ្ញាត</strong> គឺជាការកំណត់ដូចគ្នានឹងប្រអប់ <strong>សម្ពាធទាបបំផុតរបស់ប្រព័ន្ធដែលអនុញ្ញាត</strong> នៃ <strong>ការវិភាគលំហូរពន្លត់អគ្គីភ័យ</strong>។</p>';
$ec_lang['lpn_guide_ds_scope_term']='ថ្នាំង និងជំហានពេលវេលា';
$ec_lang['lpn_guide_ds_scope_def']='<p>ជាមួយ <strong>ថ្នាំងដែលបានជ្រើសរើស</strong> មានតែថ្នាំងដែលបានជ្រើសរើសលើផែនទីប៉ុណ្ណោះដែលត្រូវបានធ្វើមាត្រដ្ឋាន និងត្រួតពិនិត្យ។ ថ្នាំងផ្សេងទៀតត្រូវបានទុកដូចដែលវាមាន ហើយថ្នាំងដែលធ្លាក់ក្រោមដែនកំណត់ត្រូវបានរាយដោយមិនកំណត់ចម្លើយ។ មានតែជំហានពេលវេលាលើអេក្រង់ប៉ុណ្ណោះដែលត្រូវបានធ្វើមាត្រដ្ឋាន ហើយកម្រិត និងស្ថានភាពត្រូវបានយកពីវា។ ដើម្បីសាកល្បងកំពូល សូមផ្លាស់ទីនាឡិកាទៅតម្រូវការកំពូលមុនពេលដំណើរការ។</p>';
$ec_lang['lpn_guide_ds_example_def']='<p>បើកឧទាហរណ៍ Net1 ហើយជ្រើសរើស <strong>ទឹក</strong>, <strong>វិភាគ</strong>, <strong>ការធ្វើមាត្រដ្ឋានតម្រូវការ…</strong>។ នៅជំហានពេលវេលា 0:00 ចុច <strong>រក</strong> ជាមួយប្រអប់ដូចដែលវាបើក។ គ្រប់ថ្នាំងរក្សាយ៉ាងតិច 20 psi រហូតដល់មាត្រដ្ឋានតម្រូវការ 5.76 ដែលសម្ពាធទាបបំផុតគឺ 20.11 psi នៅថ្នាំង N32។ នៅ 5.77 វាគឺ 19.8 psi ហើយការស្វែងរកត្រូវការការដោះស្រាយ 13 ដង។ បញ្ចូល 3 សម្រាប់ <strong>មាត្រដ្ឋានតម្រូវការ</strong> ហើយចុច <strong>ដំណើរការ</strong>៖ ថ្នាំង N32 ធ្លាក់ពី 111 psi មិនធ្វើមាត្រដ្ឋាន ទៅ 85.99 psi ហើយតំណ L112 កើនពី 0.535 ft/sec ទៅ 3.13 ft/sec។</p>';
// The Pump energy chapter (Task 785). Held by dev/lpn-spike/user-guide-energy-harness.js.
$ec_lang['lpn_guide_en_read_term']='ការអានរបាយការណ៍';
$ec_lang['lpn_guide_en_read_def']='<p>ជ្រើសរើស <strong>ទឹក</strong>, <strong>របាយការណ៍</strong>, <strong>ថាមពលម៉ាស៊ីនបូម</strong>។ របាយការណ៍ធ្វើអាំងតេក្រាលកម្លាំងរបស់ម៉ាស៊ីនបូមនីមួយៗលើការក្លែងធ្វើលើរយៈពេលមួយចុងក្រោយ ដូច្នេះវាត្រូវការ <strong>រយៈពេលដំណើរការសរុប</strong> ធំជាង 0 និងការគណនាមួយ។ សម្រាប់ម៉ាស៊ីនបូមនីមួយៗ វារាយ <strong>% នៃការដំណើរការ</strong> ប្រសិទ្ធភាព <strong>kW មធ្យម</strong> <strong>kW កំពូល</strong> kWh និង <strong>ចំណាយ</strong>។ <strong>kW មធ្យម</strong> គឺជាមធ្យមខណៈម៉ាស៊ីនបូមកំពុងដំណើរការ មិនមែនលើរយៈពេលទំនេរទេ។ នៅក្រោមតារាងគឺ <strong>ថាមពលបានប្រើ</strong> <strong>ចំណាយថាមពល</strong> <strong>ការប្រើប្រាស់កម្លាំងអគ្គិសនីកំពូល</strong> <strong>ថ្លៃតម្រូវការកំពូល</strong> និង <strong>ចំណាយសរុប</strong>។ បណ្ដាញដែលគ្មានម៉ាស៊ីនបូមគ្មានអ្វីត្រូវរាយការណ៍ទេ។</p>';
$ec_lang['lpn_guide_en_set_term']='អ្វីដែលកំណត់លេខ';
$ec_lang['lpn_guide_en_set_def']='<p><strong>ការកំណត់</strong>, <strong>ថាមពល</strong> មាន <strong>ប្រសិទ្ធភាពម៉ាស៊ីនបូម (ភាគរយ)</strong> ដែលប្រើសម្រាប់ម៉ាស៊ីនបូមនីមួយៗដែលគ្មានខ្សែកោងប្រសិទ្ធភាព <strong>តម្លៃអគ្គិសនី</strong> សម្រាប់មួយគីឡូវ៉ាត់ម៉ោង <strong>លំនាំតម្លៃ</strong> ដែលគុណតម្លៃនៅជំហានលំនាំនីមួយៗ <strong>ថ្លៃតម្រូវការកំពូល</strong> ក្នុងមួយ kW និងអត្ថបទ <strong>រូបិយប័ណ្ណ</strong> ដែលត្រូវបានបោះពុម្ពនៅជាប់ថ្លៃ ហើយមិនបំប្លែងថ្លៃទេ។ ម៉ាស៊ីនបូមមួយអាចមានតម្លៃ លំនាំតម្លៃ និងខ្សែកោងប្រសិទ្ធភាពផ្ទាល់ខ្លួនក្នុង <strong>លក្ខណៈសម្បត្តិ</strong>។ តម្លៃ លំនាំ ថ្លៃតម្រូវការកំពូល <strong>ប្រសិទ្ធភាពម៉ាស៊ីនបូម (ភាគរយ)</strong> និងតម្លៃផ្ទាល់ខ្លួនរបស់ម៉ាស៊ីនបូម ស្ថិតក្នុងប្រភេទ <strong>ថ្លៃថាមពល</strong> ដូច្នេះសេណារីយ៉ូអាចជំនួសពួកវាបាន។ ពេលមិនមានតម្លៃដែលបានចែង ឬតម្លៃជាសូន្យ គ្រប់ថ្លៃជាសូន្យ ហើយរបាយការណ៍ប្រាប់ដូច្នេះ។ កម្មវិធីមិនណែនាំតម្លៃណាមួយទេ។</p>';
$ec_lang['lpn_guide_en_example_def']='<p>បើកឧទាហរណ៍ Net1 ដែលមានរយៈពេលដំណើរការសរុប 24:00 ហើយគណនា។ ជ្រើសរើស <strong>ទឹក</strong>, <strong>របាយការណ៍</strong>, <strong>ថាមពលម៉ាស៊ីនបូម</strong>។ ម៉ាស៊ីនបូម L9 ដំណើរការ 65.71% នៃការដំណើរការ ដោយប្រសិទ្ធភាព 75% ហើយប្រើ 96.22 kW ជាមធ្យម 96.71 kW នៅកំពូល និង 1518 kWh។ គ្មានតម្លៃត្រូវបានចែងទេ ដូច្នេះថ្លៃគឺ 0 ហើយរបាយការណ៍ប្រាប់ដូច្នេះ។ បញ្ចូល 0.12 សម្រាប់ <strong>តម្លៃអគ្គិសនី</strong> ក្នុង <strong>ការកំណត់</strong>, <strong>ថាមពល</strong> ហើយគណនាម្ដងទៀត៖ ថ្លៃរបស់ L9 គឺ 182 ដែលជា <strong>ចំណាយសរុប</strong>។</p>';
// The Contour plot chapter (Task 785). Held by dev/lpn-spike/user-guide-contour-harness.js.
$ec_lang['lpn_guide_ct_what_term']='អ្វីជាផែនទីបន្ទាត់ស្មើតម្លៃ';
$ec_lang['lpn_guide_ct_what_def']='<p>ជ្រើសរើស <strong>ទឹក</strong>, <strong>ក្រាប</strong>, <strong>បន្ទាត់ស្មើតម្លៃ</strong>។ ជួរដេកធីក <strong>បង្ហាញផ្ទាំងគ្រោង</strong> ក្នុងសេណារីយ៉ូដែលបើក ហើយបើកប្រអប់ ផ្ទាំងគ្រោងត្រូវបានគូរដោយ <strong>ការបំពេញពណ៌</strong> និងបន្ទាត់ស្មើតម្លៃដូចដែលប្រអប់បានកំណត់ ដែលសម្រាប់គម្រោងថ្មីគឺការបំពេញរលូនជាមួយបន្ទាត់ដែលមានស្លាក។ ផ្ទាំងគ្រោងពង្រាយពណ៌ថ្នាំងតាមបំពង់ និងរហូតដល់ពហុគុណកំណត់នៃប្រវែងបំពង់មធ្យមនៅជាប់ពួកវា ដោយរសាត់បាត់លើផ្នែកខាងក្រៅ។ លក្ខណៈសម្បត្តិរបស់វាគឺជាមួយដែលបានជ្រើសក្នុង <strong>ដាក់ពណ៌ថ្នាំងតាម</strong> ក្នុង <strong>ការកំណត់</strong>, <strong>ការមើលឃើញទិន្នន័យ</strong>, <strong>ពណ៌ថ្នាំង</strong> ជាមួយ <strong>គ្មានពណ៌</strong> គ្មានអ្វីត្រូវគ្រោង ហើយប្រអប់ប្រាប់ដូច្នេះ។ វាមិនដាក់ពណ៌ឆ្លងកាត់ម៉ាស៊ីនបូម វ៉ាល់ ឬតំណដែលបិទទេ។ បន្ទាត់ក្រោមសញ្ញាពន្យល់ពណ៌ចែងថាតើថ្នាំង និងបំពង់ប៉ុន្មានដែលផ្ទាំងគ្រោងប្រើ ចម្ងាយជុំវិញបំពង់ និងចន្លោះនៃបន្ទាត់។ ពេលថ្នាំងតិចពេក វានិយាយដូច្នេះ។</p>';
$ec_lang['lpn_guide_ct_box_term']='ប្រអប់';
$ec_lang['lpn_guide_ct_box_def']='<p>បន្ទាត់ដំបូងនៃប្រអប់ចែងថា ប្រើការកំណត់គម្រោង “<strong>ពណ៌ថ្នាំង</strong>” ហើយ <strong>ពណ៌ថ្នាំង</strong> គឺជាតំណដែលបើក <strong>ការកំណត់</strong> នៅ <strong>ការមើលឃើញទិន្នន័យ</strong>, <strong>ពណ៌ថ្នាំង</strong>។ ផ្ទាំងគ្រោងពង្រាយលក្ខណៈសម្បត្តិថ្នាំងដែលបានជ្រើសក្នុង <strong>ដាក់ពណ៌ថ្នាំងតាម</strong> តាម <strong>ប្រព័ន្ធពណ៌</strong> ទាំងពីរនៅទីនោះ ប្រអប់មិនមានលក្ខណៈសម្បត្តិ ឬប្រព័ន្ធផ្ទាល់ខ្លួនទេ ហើយការផ្លាស់ប្ដូរក្នុង <strong>ការកំណត់</strong> បង្ហាញក្នុងផ្ទាំងគ្រោងភ្លាមៗ។ ពេលជ្រើសរើស <strong>គ្មានពណ៌</strong> បន្ទាត់ទីពីរប្រាប់ថាគ្មានអ្វីត្រូវគ្រោង គ្មានអ្វីត្រូវបានគូរ ហើយផ្ទាំងគ្រោងត្រឡប់មកវិញពេលលក្ខណៈសម្បត្តិមួយត្រូវបានជ្រើសរើសម្ដងទៀត។ <strong>បង្ហាញផ្ទាំងគ្រោង</strong> គូរ ឬលាក់ផ្ទាំងគ្រោង ហើយមិនផ្លាស់ប្ដូរអ្វីផ្សេងទៀតទេ៖ ពេលវាត្រូវបានដោះធីក <strong>ការបំពេញពណ៌</strong> <strong>បន្ទាត់ស្មើតម្លៃ</strong> <strong>ស្លាក</strong> និងការកំណត់ផ្សេងទៀតរក្សាតម្លៃរបស់វា ហើយគ្មានអានុភាព ហើយពេលវាត្រូវបានធីក ពួកវាដំណើរការតាមការកំណត់ ពណ៌ថ្នាំងនៅដដែលទាំងពីរករណី។ ប្រអប់មាន <strong>ការបំពេញពណ៌</strong> (<strong>គ្មាន</strong> <strong>រលូន</strong> ឬ <strong>ជាក្រុម</strong> ដែលលាបពណ៌រាបស្មើមួយសម្រាប់ថ្នាក់នីមួយៗ) <strong>ភាពស្រអាប់នៃការបំពេញ</strong> <strong>ចម្ងាយជុំវិញ (× ប្រវែងបំពង់មធ្យម)</strong> និង <strong>បន្ទាត់ស្មើតម្លៃ</strong> ជាមួយ <strong>ចន្លោះ</strong> និង <strong>ស្លាក</strong>។ ក្នុងគម្រោងដែលដាក់លើផែនដី ប្រអប់ក៏អាចយកដីរវាងថ្នាំងពី Mapbox DEM បន្ទាប់ពីអ្នកទស្សនាយល់ព្រមផ្ញើលេខក្រឡាផែនទីនៃតំបន់របស់បណ្ដាញ។ ការកំណត់ទាំងនេះត្រូវបានរក្សាទុកជាមួយគម្រោង ហើយអាចត្រូវបានជំនួសដោយសេណារីយ៉ូ។ ផ្ទាំងគ្រោងផ្លាស់ប្ដូរតែការបង្ហាញ មិនមែនបណ្ដាញទេ។</p>';
$ec_lang['lpn_guide_ct_example_def']='<p>បើកឧទាហរណ៍ Net1 ជ្រើសរើស <strong>ការកំណត់</strong>, <strong>ការមើលឃើញទិន្នន័យ</strong>, <strong>ពណ៌ថ្នាំង</strong> ហើយក្រោម <strong>ដាក់ពណ៌ថ្នាំងតាម</strong> ជ្រើសរើស <strong>សម្ពាធ</strong>។ បន្ទាប់មកជ្រើសរើស <strong>ទឹក</strong>, <strong>ក្រាប</strong>, <strong>បន្ទាត់ស្មើតម្លៃ</strong>។ ផ្ទាំងគ្រោងបន្ទាត់ស្មើតម្លៃបង្ហាញសម្ពាធ ហើយបន្ទាត់ក្រោមសញ្ញាពន្យល់ពណ៌ចែង 9 ថ្នាំង 11 បំពង់ ចម្ងាយជុំវិញ 2.5 ដងនៃប្រវែងបំពង់មធ្យមនៅជាប់ពួកវា និងបន្ទាត់រៀងរាល់ 5 psi។ ម៉ាស៊ីនបូម តំណ 9 មិនមែនជាមួយក្នុងចំណោមបំពង់ទាំង 11 ទេ។ ថ្នាំងរក្សាពណ៌របស់វាក្រោយពេល <strong>បង្ហាញផ្ទាំងគ្រោង</strong> ត្រូវបានដោះធីក ហើយ <strong>ការបំពេញពណ៌</strong> និងបន្ទាត់ស្មើតម្លៃរក្សាការកំណត់របស់វា សម្រាប់ពេលវាត្រូវបានធីកម្ដងទៀត។</p>';
// The Run report, Status changes, and Full report chapters (Task 785). Held by dev/lpn-spike/user-guide-reports-harness.js.
$ec_lang['lpn_guide_rr_what_term']='អ្វីដែលរបាយការណ៍មាន';
$ec_lang['lpn_guide_rr_what_def']='<p>ជ្រើសរើស <strong>ទឹក</strong>, <strong>របាយការណ៍</strong>, <strong>ការដំណើរការ</strong>។ <strong>ការដំណើរការ៖ របាយការណ៍</strong> គឺជារបាយការណ៍ដែលបានបោះពុម្ពនៃការដំណើរការមួយ ក្នុងប្លង់ និងពាក្យរបស់របាយការណ៍ EPANET។ ជួរដេកមានពណ៌ប្រផេះរហូតដល់បណ្ដាញត្រូវបានដំណើរការ។ ឧបករណ៍ដោះស្រាយណាមួយសរសេរវា សម្រាប់ពេលតែមួយ ឬសម្រាប់ការក្លែងធ្វើលើរយៈពេលមួយ ហើយបឋមកថារបស់វាចែងឧបករណ៍ដោះស្រាយដែលបានប្រើ។ វាចាប់ផ្ដើមដោយបឋមកថានោះ និងឈ្មោះបណ្ដាញ បន្ទាប់មករាប់ថ្នាំង អាងស្តុក ធុងទឹក បំពង់ ម៉ាស៊ីនបូម និងវ៉ាល់ បន្ទាប់មកចែងជម្រើសវិភាគ ហើយបន្ទាប់មករាយស្ថានភាពធារាសាស្ត្រនៃការដំណើរការជាមួយការព្រមានរបស់វា។ ប៊ូតុង ចម្លង ចម្លងអត្ថបទ។</p>';
$ec_lang['lpn_guide_rr_example_def']='<p>បើកឧទាហរណ៍ Net1 ដែលបានគណនារួចហើយ ហើយជ្រើសរើស <strong>ទឹក</strong>, <strong>របាយការណ៍</strong>, <strong>ការដំណើរការ</strong>។ សេចក្ដីសង្ខេបរាប់ 9 ថ្នាំង 1 អាងស្តុក 1 ធុងទឹក 12 បំពង់ 1 ម៉ាស៊ីនបូម និង 0 វ៉ាល់។ រូបមន្តការបាត់បង់ក្បាលទឹកគឺ Hazen-Williams ជំហានពេលវេលាធារាសាស្ត្រគឺ 1.00 hrs ហើយរយៈពេលសរុបគឺ 24.00 hrs។</p>';
$ec_lang['lpn_guide_st_what_term']='អ្វីដែលត្រូវបានរាយ';
$ec_lang['lpn_guide_st_what_def']='<p>ជ្រើសរើស <strong>ទឹក</strong>, <strong>របាយការណ៍</strong>, <strong>ការផ្លាស់ប្ដូរស្ថានភាព</strong>។ ជួរដេកនីមួយៗផ្ដល់ពេលនៃការផ្លាស់ប្ដូរ និងការផ្លាស់ប្ដូរនោះ៖ ម៉ាស៊ីនបូម វ៉ាល់ ឬបំពង់ឥឡូវបើក ឬឥឡូវបិទ ឬធុងទឹកឥឡូវកំពុងបំពេញ កំពុងបញ្ចេញ ពេញ ឬទទេ។ ជំហានពេលវេលាដែលមិនបានបង្រួមទាំងស្រុងក៏ត្រូវបានរាយដែរ។ បញ្ជីតាមលំដាប់ពេលវេលា ហើយមានតែការផ្លាស់ប្ដូរប៉ុណ្ណោះ មិនមែនគ្រប់ជំហានទេ។ វាត្រូវបានអានពីការដំណើរការលើរយៈពេលមួយដូចគ្នានឹងផ្ទាំង<strong>តារាង</strong> និង<strong>របាយការណ៍ពេញលេញ</strong>។</p>';
$ec_lang['lpn_guide_st_example_def']='<p>បើកឧទាហរណ៍ Net1 ហើយជ្រើសរើស <strong>ទឹក</strong>, <strong>របាយការណ៍</strong>, <strong>ការផ្លាស់ប្ដូរស្ថានភាព</strong>។ ធុងទឹក N2 ឥឡូវកំពុងបំពេញនៅម៉ោង 1:00 កំពុងបញ្ចេញនៅម៉ោង 11:00 កំពុងបំពេញនៅម៉ោង 16:00 និងកំពុងបញ្ចេញនៅម៉ោង 22:00។ ម៉ាស៊ីនបូម L9 ឥឡូវបិទនៅម៉ោង 10:00 ឥឡូវបើកនៅម៉ោង 15:00 និងឥឡូវបិទនៅម៉ោង 21:00។</p>';
$ec_lang['lpn_guide_fr_what_def']='<p>ជ្រើសរើស <strong>ទឹក</strong>, <strong>របាយការណ៍</strong>, <strong>ពេញលេញ</strong>។ តារាងមានមួយជួរដេកសម្រាប់ថ្នាំង និងតំណនីមួយៗនៅជំហានពេលវេលារាយការណ៍នីមួយៗ ក្នុងខ្នាតរបស់ផ្ទាំង<strong>តារាង</strong>។ ជួរឈររបស់វាគឺ <strong>ប្រភេទ</strong> <strong>លេខសម្គាល់</strong> <strong>តម្រូវការ</strong> <strong>ក្បាលទឹក</strong> <strong>សម្ពាធ</strong> <strong>កំហាប់ក្លរីន</strong> <strong>លំហូរ</strong> <strong>ល្បឿន</strong> <strong>ការបាត់បង់ក្បាលទឹក</strong> <strong>ក្បាលទឹកម៉ាស៊ីនបូម</strong> និង <strong>ស្ថានភាព</strong> ហើយក្រឡាទទេកន្លែងដែលធាតុគ្មានបរិមាណបែបនោះ។ បញ្ជី <strong>ជំហានពេលវេលា</strong> ជ្រើសរើសជំហានដែលបានបង្ហាញ ហើយ <strong>ទាញយក CSV</strong> <strong>ចម្លង HTML</strong> និង <strong>បោះពុម្ពរបាយការណ៍</strong> ផ្ទុកគ្រប់ជំហាន។ បើគ្មានការក្លែងធ្វើរយៈពេលបន្តបន្ទាប់ តារាងបង្ហាញដំណោះស្រាយបច្ចុប្បន្ននៅពេលតែមួយ។</p>';
$ec_lang['lpn_guide_fr_example_def']='<p>បើកឧទាហរណ៍ Net1 ហើយជ្រើសរើស <strong>ទឹក</strong>, <strong>របាយការណ៍</strong>, <strong>ពេញលេញ</strong>។ ធាតុទាំង 24 ត្រូវបានរាយនៅ 25 ជំហានរាយការណ៍ ពី 0:00 ដល់ 24:00 ដែលជា 600 ជួរដេក។ នៅម៉ោង 0:00 ថ្នាំង 11 មានតម្រូវការ 150 gpm ក្បាលទឹក 985.23 ft H2O និងសម្ពាធ 119.26 psi។</p>';
// The Calibration chapter (Task 785). Held by dev/lpn-spike/user-guide-calibration-harness.js.
$ec_lang['lpn_guide_cal_what_term']='អ្វីដែលរបាយការណ៍ប្រៀបធៀប';
$ec_lang['lpn_guide_cal_what_def']='<p>ជ្រើសរើស <strong>ទឹក</strong>, <strong>របាយការណ៍</strong>, <strong>ការក្រិតតាមទិន្នន័យ</strong>។ បញ្ជី <strong>ប៉ារ៉ាម៉ែត្រ</strong> ជ្រើសរើសអ្វីដែលឯកសារវាស់៖ <strong>តម្រូវការ</strong> <strong>ក្បាលទឹក</strong> <strong>សម្ពាធ</strong> <strong>កំហាប់ក្លរីន</strong> <strong>លំហូរ</strong> ឬ<strong>ល្បឿន</strong>។ ឯកសារមួយត្រូវបានរក្សាសម្រាប់ប៉ារ៉ាម៉ែត្រនីមួយៗ ហើយប៊ូតុង <strong>ផ្ទុកឯកសារក្រិត…</strong> បើកប្រអប់ជ្រើសរើសឯកសារ។ របាយការណ៍មានបីទំព័រ។ <strong>ស្ថិតិ</strong> ផ្ដល់ សម្រាប់ទីតាំងនីមួយៗ ចំនួនការសង្កេត មធ្យមដែលបានសង្កេត មធ្យមដែលបានគណនា កំហុសមធ្យម និង<strong>កំហុស RMS</strong> បន្ទាប់មកជួរដេក <strong>បណ្ដាញ</strong> សម្រាប់ទីតាំងទាំងអស់ជាមួយគ្នា និងទំនាក់ទំនងរវាងមធ្យម។ <strong>ក្រាបទំនាក់ទំនង</strong> ដាក់ការវាស់នីមួយៗនៅតម្លៃដែលបានសង្កេតរបស់វាដោយផ្ដេក និងតម្លៃដែលបានគណនាដោយបញ្ឈរ ជាមួយបន្ទាត់ទ្រេតកន្លែងដែលទាំងពីរត្រូវគ្នា។ <strong>ការប្រៀបធៀបមធ្យម</strong> គូរមធ្យមដែលបានសង្កេត និងដែលបានគណនាជាគូរបារសម្រាប់ទីតាំងនីមួយៗ។</p><p>តម្លៃដែលបានគណនាត្រូវបានអានពីការដំណើរការលើរយៈពេលមួយ ហើយការវាស់រវាងជំហានរាយការណ៍ពីរត្រូវបានប្រៀបធៀបជាមួយតម្លៃដែលបានប៉ាន់ស្មានរវាងពួកវា។ ការវាស់ដែលនៅក្រៅពេលវេលាដែលការដំណើរការបានរាយការណ៍ត្រូវបានរំលង និងរាប់។ ជាមួយដំណោះស្រាយនៅពេលតែមួយ ការវាស់នីមួយៗត្រូវបានប្រៀបធៀបជាមួយលទ្ធផលតែមួយនោះ មិនថាពេលវេលាដែលឯកសារផ្ដល់ជាអ្វីក៏ដោយ។ របាយការណ៍បំពេញបន្ទាប់ពីបណ្ដាញត្រូវបានគណនា។</p>';
$ec_lang['lpn_guide_cal_file_term']='ឯកសារក្រិត';
$ec_lang['lpn_guide_cal_file_def']='<p>ឯកសារអត្ថបទដែលមានលេខសម្គាល់ទីតាំង ពេលវេលា និងតម្លៃដែលបានវាស់នៅលើបន្ទាត់នីមួយៗ។ ពេលវេលាត្រូវបានវាស់ពីការចាប់ផ្ដើមនៃការក្លែងធ្វើ ជាម៉ោងទសភាគ ឬម៉ោង:នាទី។ សញ្ញាចុចក្បៀសចាប់ផ្ដើមមតិយោបល់។ បន្ទាត់ដែលមានតែពេលវេលា និងតម្លៃជារបស់ទីតាំងខាងលើវា។ តម្លៃត្រូវបានអានក្នុងខ្នាតរបស់គម្រោង ហើយរបាយការណ៍ប្រាប់ថាខ្នាតអ្វី។ ទីតាំងដែលមិនមានក្នុងបណ្ដាញត្រូវបានរាយ ហើយការវាស់របស់វាត្រូវបានរាប់ជាបានរំលង បន្ទាត់ដែលមិនអាចអានបានត្រូវបានរាយតាមលេខបន្ទាត់ ហើយឯកសារដែលនៅសល់ត្រូវបានប្រើ។ ឯកសារត្រូវបានរក្សាក្នុងអង្គចងចាំសម្រាប់គម្រោងដែលបើក និងការផ្ទុកទំព័រនេះតែប៉ុណ្ណោះ។ វាមិនត្រូវបានរក្សាទុកជាមួយគម្រោង ឬលើឧបករណ៍នេះទេ។ ពេលតារាង <strong>ស៊េរីពេលវេលា</strong> បង្ហាញបរិមាណដូចគ្នា តម្លៃដែលបានវាស់ត្រូវបានគូរលើវាជារង្វង់។</p>';
$ec_lang['lpn_guide_cal_example_def']='<p>បើកឧទាហរណ៍ Net1 គណនាវា ហើយជ្រើសរើស <strong>ទឹក</strong>, <strong>របាយការណ៍</strong>, <strong>ការក្រិតតាមទិន្នន័យ</strong>។ ជាមួយ <strong>សម្ពាធ</strong> ត្រូវបានជ្រើសរើស សូមផ្ទុកឯកសារដែលផ្ដល់ថ្នាំង 11 ជា 118.5 psi នៅម៉ោង 0:00 និង 121.0 psi នៅម៉ោង 12:00 ថ្នាំង 31 ជា 110.2 psi នៅម៉ោង 6:00 និង 108.7 psi នៅម៉ោង 18:00 និងថ្នាំង 99 ជា 50 psi នៅម៉ោង 0:00 តាមពីក្រោយដោយបន្ទាត់ដែលមិនមែនជាទិន្នន័យ។ របាយការណ៍ប្រាប់ថាឯកសារមានការវាស់ 5 នៅ 3 ទីតាំង ដាក់ឈ្មោះថ្នាំង 99 ថាមិនមានក្នុងបណ្ដាញ ដោយមានការវាស់ 1 ត្រូវបានរំលង ហើយរាយបន្ទាត់ដែលមិនអាចអានបាន។ <strong>ស្ថិតិ</strong> បង្ហាញថ្នាំង 11 ជាមួយការសង្កេត 2 មធ្យមដែលបានសង្កេត 119.75 psi មធ្យមដែលបានគណនា 116.53 psi កំហុសមធ្យម 3.98 និង<strong>កំហុស RMS</strong> 5.12។ ថ្នាំង 31 មាន 109.45 118.71 9.26 និង 9.79។ ជួរដេក <strong>បណ្ដាញ</strong> មានការសង្កេត 4 កំហុសមធ្យម 6.62 និង<strong>កំហុស RMS</strong> 7.81។</p>';
// Where the Guide lists its own keys, so that a search for one finds it.
$ec_lang['lpn_guide_using_heading']='ការប្រើមគ្គុទ្ទេសក៍';
$ec_lang['lpn_guide_keys_term']='ផ្លូវកាត់ក្តារចុចមគ្គុទ្ទេសក៍';
$ec_lang['lpn_guide_keys_def']='<table class="lpn-notes-table"><tbody><tr><td>?</td><td>បើកមគ្គុទ្ទេសក៍នៅប៊ូតុងរបារឧបករណ៍ ឬជួរដេកម៉ឺនុយក្រោមទ្រនិច ឬដែលមានការផ្ដោត។ ក្នុងទីកន្លែងផ្សេង បើកវាដោយជ្រើសរើសវាលស្វែងរក។ គ្រាប់ចុចនេះមិនបើកវាទេ ពេលកំពុងវាយក្នុងវាល ឬពេលសំណួរមួយកំពុងបើក។</td></tr><tr><td>F1</td><td>បើកមគ្គុទ្ទេសក៍នៅធាតុសម្រាប់ប្រអប់ដែលមានការផ្ដោត។</td></tr><tr><td>Ctrl+K</td><td>បើកមគ្គុទ្ទេសក៍ដោយជ្រើសរើសវាលស្វែងរក និងដាក់អត្ថបទដែលបានជ្រើសរើសណាមួយ ដល់ 80 តួអក្សរ ក្នុងវា។ វាជំនួស Ctrl+K របស់កម្មវិធីរុករកផ្ទាល់ លើកលែងតែពេលសំណួរមួយកំពុងបើក ដែលមគ្គុទ្ទេសក៍មិនត្រូវបានបើក។</td></tr><tr><td>/</td><td>ជ្រើសរើសវាលស្វែងរកពេលមគ្គុទ្ទេសក៍មានការផ្ដោត។</td></tr><tr><td>Esc</td><td>ពេលមគ្គុទ្ទេសក៍មានការផ្ដោត សូមបិទវា ហើយត្រឡប់ការផ្ដោតទៅកន្លែងដែលវានៅ។</td></tr></tbody></table>';
$ec_lang['lpn_guide_use_term']='ការស្វែងរក តំណ និងអ្វីដែលត្រូវបានចងចាំ';
$ec_lang['lpn_guide_use_def']='<p>ការស្វែងរកមិនអើពើអក្សរធំ និងសញ្ញាសម្គាល់ ហើយរាយជួរដេក និងធាតុដែលមានអត្ថបទដែលបានវាយ។ ការជ្រើសរើសជួរដេកមួយបង្ហាញកន្លែងដែលការគ្រប់គ្រងនោះនៅ។ វាមិនដំណើរការការគ្រប់គ្រងនោះទេ។ លើទូរស័ព្ទ ដែលរបារឧបករណ៍ត្រូវបានបត់ចេញ ជួរដេករបារឧបករណ៍បើកជួរដេកម៉ឺនុយដែលធ្វើរឿងដូចគ្នា។</p><p>អាសយដ្ឋាននៃទំព័រធ្វើតាមធាតុដែលកំពុងអាន ដូចក្នុង <code>Looped-Network.php#guide</code> ដូច្នេះវាអាចត្រូវបានចម្លងជាតំណទៅធាតុនោះ។ ការបិទមគ្គុទ្ទេសក៍សម្អាតវា។ មគ្គុទ្ទេសក៍ចងចាំក្នុងកម្មវិធីរុករកនេះថាតើវាបានបើក ទីតាំង និងទំហំរបស់វា និងថាតើបញ្ជីមាតិការបស់វាត្រូវបានលាក់។ លើទូរស័ព្ទ បញ្ជីមាតិកាចាប់ផ្ដើមដោយត្រូវបានលាក់។</p>';
// Under a toolbar button in the User guide, naming the menu row that does the same thing.
// {menu} becomes a path such as "Edit > Delete", drawn with chevrons; keep {menu} as it is.
$ec_lang['lpn_guide_also']='ក៏នៅក្នុងម៉ឺនុយ {menu}';
$ec_lang['lpn_guide_how_popup']='លក្ខណៈសម្បត្តិបើកនៅពេលអ្នកជ្រើសរើសធាតុ ឬអត្ថបទ។';
$ec_lang['lpn_guide_not_shown']='ការគ្រប់គ្រងនេះមិននៅលើអេក្រង់ឥឡូវនេះទេ។';
// The box's two context headings. "Tables" holds the two table-help entries that used to sit only
// in the Notes list (lpn_notes_6/7, moved rather than duplicated); "Map" is new -- the digit tool
// keys, Undo and the zoom keys had never been gathered anywhere before.
$ec_lang['lpn_hotkeys_tables_heading']='តារាង';
$ec_lang['lpn_hotkeys_map_heading']='ផែនទី';
$ec_lang['lpn_hotkeys_map_term']='ផ្លូវកាត់ក្តារចុចផែនទី';
// Same shape as lpn_notes_7_def: one table, one row per key. The ten digits are LPN_TOOL_KEYS in
// js/looped-network.js; Select also answers to Esc and Delete to the Delete key
// (LPN_TOOL_ALT_KEYS); Ctrl+Z is undo(); +/- and = are keyZoom() (ROADMAP Task 682).
$ec_lang['lpn_hotkeys_map_def']='<table class="lpn-notes-table"><tbody><tr><td>0 ឬ Esc</td><td>ជ្រើសរើស។</td></tr><tr><td>2</td><td>បន្ថែមថ្នាំង។</td></tr><tr><td>3</td><td>បន្ថែមអាងស្តុក។</td></tr><tr><td>4</td><td>បន្ថែមធុងទឹក។</td></tr><tr><td>5</td><td>បន្ថែមបំពង់។</td></tr><tr><td>6</td><td>បន្ថែមម៉ាស៊ីនបូម។</td></tr><tr><td>7</td><td>បន្ថែមវ៉ាល់។</td></tr><tr><td>8</td><td>បន្ថែមអតិថិជន។</td></tr><tr><td>9</td><td>បន្ថែមអត្ថបទ។</td></tr><tr><td>Delete</td><td>លុបអ្វីដែលបានជ្រើសរើស។</td></tr><tr><td>Ctrl+Z</td><td>ត្រឡប់ការផ្លាស់ប្ដូរចុងក្រោយ។</td></tr><tr><td>+ ឬ =</td><td>ពង្រីក។</td></tr><tr><td>-</td><td>បង្រួម។</td></tr></tbody></table>';
// The W row of the Map table. Its own key, spliced into the table by Looped-Network.php, because a new row in
// lpn_hotkeys_map_def is new markup that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_zoomwin_def']='<strong>បង្អួចពង្រីក</strong>៖ អូសចតុកោណលើផែនទីដើម្បីពង្រីកទៅតំបន់នោះ។';
// The menu chords (Task 748): Alt+Shift+letter on Windows and Linux, Ctrl+Option on a Mac, and F10.
// Exactly two rows (Tom, 2026-10-03: "show only the Alt+Shift and the F10"); the letters themselves
// are assigned per language by menuMnemonics() and shown on the menus, never listed here.
// A separate block rather than rows in lpn_hotkeys_map_def, because a new row there is new markup
// that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_menu_heading']='ម៉ឺនុយ';
$ec_lang['lpn_hotkeys_menu_term']='ផ្លូវកាត់ក្តារចុចម៉ឺនុយ';
$ec_lang['lpn_hotkeys_menu_def']='<table class="lpn-notes-table"><tbody><tr><td>Alt+Shift+អក្សរ</td><td>បើកម៉ឺនុយដែលមានអក្សរនោះ រួចចុចអក្សររបស់ជួរដេកណាមួយ ដើម្បីជ្រើសយកវា។ អក្សរទាំងនោះបង្ហាញពេលអ្នកប្រើក្តារចុច។ នៅលើ Mac សូមប្រើ Ctrl+Option។</td></tr><tr><td>F10</td><td>ទៅកាន់របារម៉ឺនុយ។</td></tr></tbody></table>';
// The Screenshot keys. A separate block, for the reason given above the menu block.
$ec_lang['lpn_hotkeys_snip_heading']='រូបថតអេក្រង់';
$ec_lang['lpn_hotkeys_snip_term']='ផ្លូវកាត់ក្តារចុចសម្រាប់រូបថតអេក្រង់';
$ec_lang['lpn_hotkeys_snip_def']='<table class="lpn-notes-table"><tbody><tr><td>S</td><td>កាត់យក ខណៈពេល<strong>រូបថតអេក្រង់</strong>កំពុងបើក។</td></tr><tr><td>E</td><td>ជ័រលុប នៅក្នុងទិដ្ឋភាពគូសចំណាំ។</td></tr><tr><td>Ctrl+Z, Ctrl+Y</td><td><strong>ត្រឡប់ក្រោយ</strong> និងធ្វើឡើងវិញ នៅក្នុងទិដ្ឋភាពគូសចំណាំ។</td></tr><tr><td>Esc</td><td><strong>បោះបង់</strong>ការកាត់យក ឬចាកចេញពីជ័រលុប។ នៅក្នុងទិដ្ឋភាពគូសចំណាំ បិទវា នៅពេលមិនទាន់មានអ្វីត្រូវបានគូរ។</td></tr></tbody></table>';
// ---- "Something wrong here?" (ROADMAP Tasks 207 and 768) ----
// Two sites, one behaviour -- a standing cell in the map's bottom strip, and the same control inside
// the solver's diagnostic box when one is on screen. The first click opens a box; Send is the second.
// The thank-you must never imply an answer: a reply comes only to somebody who left an address.
$ec_lang['lpn_wrong_btn']='មានអ្វីខុសនៅទីនេះ?';
// The standing message's own Hide control. A hidden message leaves the map and waits as the top row of the
// message history (the down-arrow glyph), marked by lpn_msglog_hidden, with lpn_msglog_unhide to bring it back.
$ec_lang['lpn_msglog_hidden']='បានលាក់';
$ec_lang['lpn_msglog_unhide']='បង្ហាញ';
$ec_lang['lpn_status_hidden_tip']='បង្ហាញសារដែលបានលាក់លើផែនទីម្ដងទៀត។';
// Rewritten for the two-click box (Task 768); TGH's 2026-09-07 wording described one press.
$ec_lang['lpn_wrong_tip']='រាយការណ៍កំហុសនៅលើទំព័រនេះ។ វាបើកប្រអប់មួយដើម្បីជ្រើសរើសបញ្ហា បន្ថែមមតិយោបល់ និងបញ្ចូលអាសយដ្ឋានអ៊ីមែលប្រសិនបើចង់បានចម្លើយតប។ គ្រប់វាលទាំងអស់ជាស្រេចចិត្ត ហើយគ្មានអ្វីត្រូវបានផ្ញើទេ រហូតដល់អ្នកចុច ផ្ញើ។';
$ec_lang['lpn_wrong_thanks']='អរគុណ។ របាយការណ៍របស់អ្នកបានទទួលហើយ។';
// The box "Something wrong here?" opens (ROADMAP Task 768). Every field is optional; Send with
// nothing in it posts only the anonymous tally the button always posted. The four picks are canned
// phrases a visitor may toggle in any combination. lpn_fb_sends must stay true to send-feedback.php
// and to the "Messages you send us" row of privacy.php.
$ec_lang['lpn_fb_intro']='សារដែលបានរៀបចំទុកជាមុន (ស្រេចចិត្ត)។ គ្មានអ្វីត្រូវបានផ្ញើទេ រហូតដល់អ្នកចុច ផ្ញើ។';
$ec_lang['lpn_fb_pick_numbers']='លេខមើលទៅមិនត្រឹមត្រូវ';
$ec_lang['lpn_fb_pick_broken']='មានអ្វីមួយមិនដំណើរការ';
$ec_lang['lpn_fb_pick_wording']='ពាក្យសម្ដី ឬការបកប្រែមិនត្រឹមត្រូវ';
$ec_lang['lpn_fb_pick_confusing']='នេះធ្វើឲ្យច្រឡំ';
$ec_lang['lpn_fb_comment']='មតិយោបល់ (ស្រេចចិត្ត)';
$ec_lang['lpn_fb_email']='អ៊ីមែល (ស្រេចចិត្ត ដាក់តែបើអ្នកចង់បានចម្លើយតប)';
$ec_lang['lpn_fb_sends']='អ្វីដែលនេះផ្ញើ៖ ឈ្មោះទំព័រនេះ ភាសារបស់អ្នក កំណែនៃគេហទំព័រ លេខកូដនៃសារនៅលើផែនទី ប្រសិនបើមាន និងអ្វីដែលអ្នកបានជ្រើសរើស ឬវាយ។ មិនដែលផ្ញើគំនូរ ឬបណ្ដាញរបស់អ្នកទេ។ អាសយដ្ឋានអ៊ីមែលរបស់អ្នកត្រូវបានប្រើតែដើម្បីឆ្លើយតបទៅអ្នកប៉ុណ្ណោះ។';
$ec_lang['lpn_fb_send']='ផ្ញើ';
$ec_lang['lpn_fb_sending']='កំពុងផ្ញើ…';
$ec_lang['lpn_fb_failed']='សារនោះមិនបានទៅដល់យើងទេ។ អ្វីដែលអ្នកបានសរសេរនៅតែនៅទីនេះ ដូច្នេះអ្នកអាចព្យាយាមម្ដងទៀត។';
$ec_lang['lpn_fb_bad_email']='អាសយដ្ឋានអ៊ីមែលនោះមើលទៅមិនត្រឹមត្រូវ។ សូមកែវា ឬទុកឲ្យទទេ។';
$ec_lang['lpn_fb_busy']='សារច្រើនពេកបានមកដល់ក្នុងប៉ុន្មាននាទីចុងក្រោយនេះ។ អ្វីដែលអ្នកបានសរសេរនៅតែនៅទីនេះ ដូច្នេះអ្នកអាចព្យាយាមម្ដងទៀតនៅពេលក្រោយ។';
$ec_lang['lpn_status_example_opened']='បានបើក {name} ជាច្បាប់ចម្លង។ រក្សាទុកវាដោយ ឯកសារ, រក្សាទុកជា។';
// Stands while the fault stands, rather than expiring like every other notice on the map: it
// reports a page that cannot lay itself out, which is true until a measurement recovers.
$ec_lang['lpn_map_unmeasurable']='ទំព័រនេះមិនអាចកំណត់ទំហំតំបន់គំនូរបានទេ ដូច្នេះផែនទីបង្ហាញទិដ្ឋភាពចុងក្រោយដែលវាអាចគណនាបាន។ ការប្ដូរទំហំបង្អួចធ្វើការវាស់ម្ដងទៀត។ ប្រសិនបើបញ្ហានេះនៅតែមាន មូលហេតុធម្មតាគឺផ្នែកបន្ថែមកម្មវិធីរុករកដែលទប់ស្កាត់ការវាស់ទំព័រ។';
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
$ec_lang['lpn_ex_net1_title']='EPANET Net1 សេណារីយ៉ូ និងការគ្រប់គ្រង gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net1_desc']='សេណារីយ៉ូបួនក្រោម មូលដ្ឋាន ថ្ងៃមធ្យម៖ Max day (កត្តាគុណតម្រូវការ 1.5) និង Peak hour (2.25) នីមួយៗមានកូនជាការបែកបំពង់មេ។ ឧទាហរណ៍ EPANET ប្រឌិតមួយដែលមានក្លរីន អាងស្តុក 1 ធុងទឹក 1 ម៉ាស៊ីនបូម 1 និងការគ្រប់គ្រងផ្អែកលើច្បាប់ពីរ។ ហ្គាឡុងក្នុងមួយនាទី ជាមួយហ្វីត និងអ៊ីញ។';
$ec_lang['lpn_ex_net1_si_title']='EPANET Net1 សេណារីយ៉ូ និងការគ្រប់គ្រង L/s (SI)';
$ec_lang['lpn_ex_net1_si_desc']='សេណារីយ៉ូបួនក្រោម មូលដ្ឋាន ថ្ងៃមធ្យម៖ Max day (កត្តាគុណតម្រូវការ 1.5) និង Peak hour (2.25) នីមួយៗមានកូនជាការបែកបំពង់មេ។ ឧទាហរណ៍ EPANET ប្រឌិតមួយដែលមានក្លរីន អាងស្តុក 1 ធុងទឹក 1 ម៉ាស៊ីនបូម 1 និងការគ្រប់គ្រងផ្អែកលើច្បាប់ពីរ។ លីត្រក្នុងមួយវិនាទី ជាមួយម៉ែត្រ និងមីលីម៉ែត្រ។';
$ec_lang['lpn_ex_net2_si_title']='EPANET Net2, L/s (ប្រព័ន្ធម៉ែត្រិក)';
$ec_lang['lpn_ex_net2_si_desc']='ឧទាហរណ៍ EPANET នៅ Branford រដ្ឋ Connecticut បម្លែងពីហ្គាឡុងក្នុងមួយនាទី ហ្វីត និងអ៊ីញ៖ ថ្នាំង 35 និងធុងទឹក 1 ដោយគ្មានអាងស្តុក គ្មានម៉ាស៊ីនបូម និងគ្មានវ៉ាល់ ប្រហែល 2 km គុណ 4 km។ ហ្វ្លុយអូរ ជាសារធាតុមិនមានប្រតិកម្ម ចូលនៅប្រភពមួយ។ លីត្រក្នុងមួយវិនាទី ជាមួយម៉ែត្រ និងមីលីម៉ែត្រ។';
$ec_lang['lpn_ex_net2_title']='EPANET Net2, gpm (សហរដ្ឋអាមេរិក)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net2_desc']='ឧទាហរណ៍ EPANET នៅ Branford រដ្ឋ Connecticut៖ ថ្នាំង 35 និងធុងទឹក 1 ដោយគ្មានអាងស្តុក គ្មានម៉ាស៊ីនបូម និងគ្មានវ៉ាល់ ប្រហែល 1 ម៉ាយ គុណ 2 ម៉ាយ។ ហ្វ្លុយអូរ ជាសារធាតុមិនមានប្រតិកម្ម ចូលនៅប្រភពមួយ។ ហ្គាឡុងក្នុងមួយនាទី ជាមួយហ្វីត និងអ៊ីញ។';
$ec_lang['lpn_ex_net3_si_title']='EPANET Net3, L/s (ប្រព័ន្ធម៉ែត្រិក)';
$ec_lang['lpn_ex_net3_si_desc']='ឧទាហរណ៍ EPANET នៅ Novato រដ្ឋ California បម្លែងពីហ្គាឡុងក្នុងមួយនាទី ហ្វីត និងអ៊ីញ ជាមួយផែនទីពិភពលោកនៅពីក្រោយ៖ ថ្នាំង 92 ធុងទឹក 3 និងអាងស្តុក 2 គ្មានវ៉ាល់ ប្រហែលការេ 8 km។ ការក្លែងធ្វើរយៈពេលបន្តបន្ទាប់ 24 ម៉ោង ជាមួយការតាមដានប្រភពពីបឹង។ លីត្រក្នុងមួយវិនាទី ជាមួយម៉ែត្រ និងមីលីម៉ែត្រ។';
$ec_lang['lpn_ex_net3_title']='EPANET Net3, gpm (សហរដ្ឋអាមេរិក)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net3_desc']='ឧទាហរណ៍ EPANET នៅ Novato រដ្ឋ California ជាមួយផែនទីពិភពលោកនៅពីក្រោយ៖ ថ្នាំង 92 ធុងទឹក 3 និងអាងស្តុក 2 គ្មានវ៉ាល់ ប្រហែលការេ 5 ម៉ាយ។ ការក្លែងធ្វើរយៈពេលបន្តបន្ទាប់ 24 ម៉ោង ជាមួយការតាមដានប្រភពពីបឹង។ ហ្គាឡុងក្នុងមួយនាទី ជាមួយហ្វីត និងអ៊ីញ។';
$ec_lang['lpn_ex_elm_street_title']='មជ្ឈមណ្ឌល Elm Street, gpm (សហរដ្ឋអាមេរិក)';
$ec_lang['lpn_ex_elm_street_desc']='រូបភាពផ្ទៃខាងក្រោយ មិនមានភូមិសាស្ត្រយោង។ ថ្នាំង 17 អាងស្តុក 1 និងម៉ាស៊ីនបូម 1។ តំបន់ពាណិជ្ជកម្មមួយ ដែលបានដោះស្រាយសម្រាប់លំហូរពន្លត់អគ្គីភ័យ បន្ថែមលើតម្រូវការទឹកខ្ពស់បំផុតប្រចាំថ្ងៃ នៅពេលតែមួយ គូរលើផែនការទីតាំង។ ហ្គាឡុងក្នុងមួយនាទី ជាមួយហ្វីត និងអ៊ីញ។';
$ec_lang['lpn_tool_undo']='ត្រឡប់ក្រោយ';
$ec_lang['lpn_confirm_example']='នេះនឹងបន្ថែមគំរូទៅបណ្ដាញដែលអ្នកមានស្រាប់។ បន្តទេ?';
$ec_lang['lpn_field_diameter']='អង្កត់ផ្ចិត';
$ec_lang['lpn_demand_tip']='លំហូរដែលទាញយកចេញពីបណ្ដាញនៅថ្នាំងនេះ។ បញ្ចូលលេខអវិជ្ជមាន សម្រាប់លំហូរដែលបញ្ចូលទៅក្នុងបណ្ដាញត្រង់ចំណុចនេះ។';
// **THE UNITS STRIP IS TWO GROUPS** (Task 422). The first decides what the numbers in the document
// MEAN, so changing one is a model change and the page asks first; the second is how results are
// read, and changes with no fanfare. Three quantities appear in both because they serve both sides.
// {n} is a whole number.
$ec_lang['lpn_status_reinterpreted']='តម្លៃ ({n}) ឥឡូវនេះមានន័យ {unit}។ គ្មានអ្វីត្រូវបានសរសេរឡើងវិញឡើយ។';
$ec_lang['lpn_status_converted']='តម្លៃ ({n}) ត្រូវបានសរសេរឡើងវិញទៅជា {unit}។';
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
$ec_lang['lpn_units_length']='ប្រវែង';
// The derived line: degrees for lat/lon, the coordinate system's own unit for an EPSG plane, and
// the length unit for a local grid. A display of what the coordinate system says, never an input.
$ec_lang['lpn_units_mapcoords']='កូអរដោនេផែនទី';
$ec_lang['lpn_units_mapcoords_deg']='អង្សា';
$ec_lang['lpn_units_usft']='ហ្វីតស្ទង់សហរដ្ឋអាមេរិក';
$ec_lang['lpn_units_elevhead']='កម្ពស់ និងក្បាលទឹក';
// Head loss GRADIENT (headloss/length, dimensionless -- grade or gradePercent, same options as
// mpf_/mphl_'s 'slope' family but lpn_'s own 'gradient' family so it can default to gradePercent)
// alongside the existing total head loss (ROADMAP Task 177, Tom agreed 2026-07-30) -- matches
// mpf_/mphl_'s own friction-slope convention rather than inventing a per-1000-length form.
$ec_lang['lpn_result_gradient']='ជម្រាលការបាត់បង់ក្បាលទឹក';
$ec_lang['lpn_result_gradient_tip']='ការបាត់បង់ក្បាលទឹកចែកនឹងប្រវែងបំពង់។ ប្រើវាដើម្បីប្រៀបធៀបបំពង់ដែលមានប្រវែងខុសគ្នា ធៀបនឹងដែនកំណត់រចនាតែមួយ។';
$ec_lang['lpn_result_water_age']='អាយុទឹក';
$ec_lang['lpn_result_water_age_tip']='ពេលវេលាដែលទឹកដែលមកដល់ចំណុចនេះបានស្ថិតនៅក្នុងប្រព័ន្ធ។ កន្លែងលំហូរជួបគ្នា លេខគឺជាមធ្យមនៃអាយុទឹកដែលមកដល់ ថ្លឹងតាមលំហូរ។ នៅក្នុងធុងទឹក វាជាអាយុមធ្យមនៃទឹកដែលផ្ទុក ដូច្នេះធុងទឹកដែលផ្លាស់ប្ដូរទឹកយឺតជាធម្មតាមានទឹកចាស់បំផុតក្នុងបណ្ដាញ។ គ្មានដែនកំណត់បទប្បញ្ញត្តិសម្រាប់ប្រៀបធៀបនឹងវាទេ ដូច្នេះសូមវាយតម្លៃវាធៀបនឹងលក្ខខណ្ឌក្នុងប្រព័ន្ធដែលកំពុងធ្វើគំរូ។';
$ec_lang['lpn_result_source_share']='ចំណែកប្រភព';
$ec_lang['lpn_result_source_share_tip']='ចំណែកនៃទឹកដែលមកដល់ចំណុចនេះដែលមកពីថ្នាំងតាមដាន។ នេះជាអ្វីដែលការវិភាគ ការតាមដានប្រភព រាយការណ៍។';
// **THE LINK HALF OF THE THREE QUALITY ANSWERS** (ROADMAP Task 638). EPANET reports a node's own
// value and a LINK's AVERAGE over the water standing in it, so the two are different quantities and
// take different words. Three whole names rather than one name built from a word and a heading: a
// label composed at render time breaks in a gendered, a word-order and a right-to-left language,
// which is the rule in CLAUDE.md under Concept-level label reuse.
$ec_lang['lpn_result_avg_water_age']='អាយុទឹកជាមធ្យម';
$ec_lang['lpn_result_avg_source_share']='ចំណែកប្រភពជាមធ្យម';
$ec_lang['lpn_result_avg_concentration']='កំហាប់ជាមធ្យម';
// EPANET's own two link report columns, in EPANET's own words. A friction factor is the
// dimensionless Darcy-Weisbach f the head loss along this link works out to, whichever friction
// method produced the loss, so it has no unit and never crosses one.
$ec_lang['lpn_result_friction_factor']='មេគុណកកិត';
// **EPANET'S OWN COLUMN NAME, AND THE FIFTH OF ITS LINK REPORT COLUMNS** (ROADMAP Task 652). Not a
// plainer synonym: reaction rate is the term of art an engineer reads on a report, and the number
// shown IS EPANET's own, read off the binary output file it prints that report from. One key and
// no tip beside it, because a link result has no popup row to hang one on -- the two facts a
// reader needs (that it is a MAGNITUDE, and that its unit is the stated concentration per day) are
// carried by the unit mark the legend prints and by dev/water-quality.md until there is a row.
$ec_lang['lpn_result_reaction_rate']='អត្រាប្រតិកម្ម';
$ec_lang['lpn_result_status']='ស្ថានភាព';
$ec_lang['lpn_result_status_open']='បើក';
$ec_lang['lpn_result_status_closed']='បិទ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_head_tip']='ថាមពលទឹកនៅថ្នាំងនេះ សរសេរជាកម្ពស់ជួរឈរទឹក។ វាជាកម្ពស់ដាច់ខាត ខណៈសម្ពាធជារង្វាស់ដោយប្រដាប់វាស់ (gauge)។';
// A tank's depth and usable volume (Task 783). Depth is head minus the tank bottom, which is our
// Elevation. Volume is zero at the Lowest water depth, so it is NOT EPANET's tank volume, which also
// counts the water below the lowest water depth (that water is in the mixing volume, it just cannot be drawn down).
$ec_lang['lpn_result_depth']='ជម្រៅ';
$ec_lang['lpn_result_depth_tip']='ជម្រៅទឹកក្នុងធុងទឹកនៅពេលដែលបានបង្ហាញ វាស់ឡើងលើពីបាតធុង៖ ក្បាលទឹកដកកម្ពស់ធុងទឹក។';
$ec_lang['lpn_result_tank_volume']='ទំហំដែលអាចប្រើបាន';
$ec_lang['lpn_result_tank_volume_tip']='ទំហំទឹកខាងលើជម្រៅទឹកទាបបំផុត ដូច្នេះវាជាសូន្យនៅជម្រៅនោះ។ ទំហំធុងទឹក EPANET ក៏រួមទាំងទឹកខាងក្រោមជម្រៅទឹកទាបបំផុតដែរ ដែលនៅតែរាប់សម្រាប់ការលាយ និងអាយុទឹក ដូច្នេះកម្ពស់ធុងទឹកនៅបាតធុង។';
$ec_lang['lpn_result_pressure']='សម្ពាធ';
$ec_lang['lpn_result_flow']='លំហូរ';
$ec_lang['lpn_result_velocity']='ល្បឿន';
$ec_lang['lpn_result_headloss']='ការបាត់បង់ក្បាលទឹក';
// The three reset controls -- Clear project (toolbar), Restore all settings and Delete all projects
// (Settings panel) -- get THREE tips, not one shared one. The shared version claimed they had to be
// "used together" to reach a first-time-visitor state; that is false (Tom caught it 2026-07-31).
// Settings live INSIDE each project document, so deleting every project deletes every setting too:
// Delete all projects alone is the full reset, exactly as init()'s own comment says. Each tip now
// states only its own scope, so none of them can be wrong about the others -- and no tip quotes
// another button's label, which is the cross-key dependency lpn_empty_hint was fixed for.
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_restore_tip']='កំណត់ឡើងវិញតែការកំណត់របស់គម្រោងនេះប៉ុណ្ណោះ។ គំនូរ និងគម្រោងផ្សេងទៀតរបស់អ្នកមិនផ្លាស់ប្ដូរទេ។ ដើម្បីរក្សាទុកការកំណត់ដែលអ្នកចូលចិត្តសម្រាប់ប្រើឡើងវិញ សូមរក្សាទុកឯកសារគម្រោងដែលមានតែការកំណត់ប៉ុណ្ណោះ។';
$ec_lang['lpn_reset_all_tip']='លុបគម្រោងទាំងអស់ រូបភាពផ្ទៃខាងក្រោយទាំងអស់ ការកំណត់ទាំងអស់ និងជម្រើសខ្នាតវាស់របស់អ្នក រួចផ្ទុកទំព័រឡើងវិញដូចអ្នកចូលមើលលើកដំបូង។ នេះជាការកំណត់ឡើងវិញតែមួយគត់ដែលលុបអ្វីៗទាំងអស់។';
// `lpn_tool_clear`, `lpn_tool_clear_tip` and `lpn_confirm_clear` were REMOVED by Task 211 with the
// "Clear project" command itself -- see lpn_edit_delete_network for what replaced it and why.
// Task 263's one-time migration offer. Shown ONCE, on opening a project saved before inputs
// stopped being converted, and never again whatever the answer. Plain text only -- it is built with
// textContent into the dialog body.
$ec_lang['lpn_v2_restore_confirm']='ម៉ាស៊ីនគណនានេះរក្សាទុកខ្នាតវាស់ និងតម្លៃបញ្ចូលរបស់គម្រោងតាមអ្វីដែលបានវាយបញ្ចូល ប៉ុន្តែពីមុនវាបំប្លែងលេខទៅជា SI សម្រាប់ការផ្ទុក។ គម្រោងនេះត្រូវបានរក្សាទុកមុនពេលមានការផ្លាស់ប្ដូរនោះ ដូច្នេះលេខរបស់វាត្រូវបានផ្ទុកជា SI។ តើបំប្លែងវាម្ដងចុងក្រោយទៅជាខ្នាតវាស់បច្ចុប្បន្នទេ? ដើម្បីឲ្យអ្នកវិនិច្ឆ័យ នេះជាអង្កត់ផ្ចិតមួយចំនួនដែលនឹងត្រូវបំប្លែង ជាមួយតម្លៃមុន និងក្រោយ:';
$ec_lang['lpn_v2_restore_yes']='បំប្លែង';
$ec_lang['lpn_v2_restore_never']='ទេ។ កុំសួរម្ដងទៀត។';
$ec_lang['lpn_v2_restore_no']='បិទ ដើម្បីឲ្យខ្ញុំពិនិត្យខ្នាតវាស់បច្ចុប្បន្នសិន';
$ec_lang['lpn_storage_too_new']='គម្រោងនេះត្រូវបានរក្សាទុកដោយកំណែថ្មីជាងនៃទំព័រនេះ ដូច្នេះមិនអាចបើកនៅទីនេះបានទេ។';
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
$ec_lang['lpn_tool_file']='ឯកសារ';
$ec_lang['lpn_menu_edit']='កែសម្រួល';
$ec_lang['lpn_menu_insert']='បញ្ចូល';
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
$ec_lang['lpn_menu_map']='ផែនទី';
// The street map behind a geographic project (ROADMAP Task 145). "Street map" rather than
// "basemap": a person who has never used GIS knows what a street map is.
//
// **THE MENU'S OWN HIDE/SHOW ROWS RETIRED 2026-09-22** (Tom: "I think we can retire the Hide/Show
// street map and satellite images rows. Detach and attach provide the same functionality."). Map,
// World map, Attach/Detach is now the on/off switch for every project kind. These two SHOW keys
// stay because the corner teaser (refreshBasemapTeaser()) still uses them for its street/satellite
// swap; lpn_basemap_hide, lpn_basemap_satellite_hide, lpn_basemap_tip and lpn_basemap_satellite_tip
// were deleted with the rows -- nothing else read them.
$ec_lang['lpn_basemap_show']='បង្ហាញផែនទីផ្លូវ';
$ec_lang['lpn_basemap_satellite_show']='បង្ហាញរូបភាពផ្កាយរណប';
$ec_lang['lpn_basemap_topo_show']='បង្ហាញផែនទីសណ្ឋានដី';
// **THE PAIR OF NOUNS IS 'local' and 'georeferenced', LOWER CASE** (Tom's own edit of this block,
// 2026-09-16, dev/tom-coordinate-vocabulary-2026-09-16.md: *"The terms we need to use are
// 'Georeferenced' vs. 'Local or Arbitrary'"*). They replaced 'lat/lon' and 'xy'. Nothing renders
// these two: they are the ONE rendering of each project kind that every other string naming it must
// agree with, inside each language, and dev/scripts/mode_name_check.php reads them for exactly that.
$ec_lang['lpn_geomap']='ភូមិសាស្ត្រ';
$ec_lang['lpn_xymap']='មូលដ្ឋាន';
// **ONE ROW FOR UNITS AND COORDINATES** (Task 696, Tom 2026-09-23: *"Combine: 693 and 688 with 696
// as a single wizard"*). The placement steps follow only when the coordinate system changes.
$ec_lang['lpn_file_convert_as']='បម្លែងជា…';
// **HIS OWN NAME FOR THE COPY** (Tom, 2026-09-18): the command belongs to the Save as family,
// so its result is a second version of this project and is named the way a second version is.
$ec_lang['lpn_copy_of']='ច្បាប់ចម្លងនៃ {name}';
// ---- THE CONVERT AS BOX (Task 696) ------------------------------------------------------------
// The three coordinate cases are Tom's own (R-155, 2026-09-22): "EPSG, unnamed (local) georeference,
// and not georeferenced". lat/lon is one EPSG system (EPSG:4326), not a fourth case; EPSG:3857 is a
// projected system in meters since Task 775.
$ec_lang['lpn_convas_title']='បម្លែងជា';
$ec_lang['lpn_convas_coordsys_tip']='ប្រព័ន្ធកូអរដោនេដែលច្បាប់ចម្លងត្រូវបានបម្លែងទៅ។ នៅពេលវាខុសពីប្រព័ន្ធរបស់គម្រោងនេះ ជំហានកំណត់ទីតាំងពីរតាមក្រោយមក។ គម្រោងមួយដែលដឹងរួចហើយថាខ្លួនស្ថិតនៅទីណា បើកជំហានទាំងពីរនោះជាមួយចម្លើយរួចហើយ ដូច្នេះអ្នកអាចទទួលយកវាដូចដែលវាមាន ឬធ្វើការផ្លាស់ប្ដូរ។';
// {crs} is the name the map status strip shows for this project's coordinate system.
$ec_lang['lpn_convas_from']='បច្ចុប្បន្ន៖ {crs}';
$ec_lang['lpn_convas_epsg']='ប្រព័ន្ធកូអរដោនេ EPSG';
$ec_lang['lpn_convas_epsg_tip']='ជ្រើសរើសប្រព័ន្ធកូអរដោនេមួយពីបញ្ជី EPSG។ WGS 84 (EPSG:4326) ទទឹង និងបណ្ដោយ គឺជាជម្រើសដែលបានស្នើ។ WGS 84 / Pseudo-Mercator (EPSG:3857) ដែលច្រើនតែហៅថា Web Mercator ផ្ដល់ x និង y ជាម៉ែត្រ ហើយចម្ងាយលើផែនទីរបស់វាលើសចម្ងាយលើដីនៅឆ្ងាយពីអេក្វាទ័រ។ ប្រវែងបំពង់ត្រូវបានគណនាជាចម្ងាយលើដីក្នុងប្រព័ន្ធទាំងពីរ។';
$ec_lang['lpn_convas_unnamed']='តម្រៀបភូមិសាស្ត្រគ្មានឈ្មោះ (មូលដ្ឋាន)';
$ec_lang['lpn_convas_unnamed_tip']='កូអរដោនេមូលដ្ឋាននៅក្នុងឯកតាប្រវែង ជាមួយផែនទីពិភពលោកភ្ជាប់។';
$ec_lang['lpn_convas_none_tip']='កូអរដោនេមូលដ្ឋាននៅក្នុងឯកតាប្រវែង ដោយគ្មានផែនទីពិភពលោកឥឡូវនេះ។';
$ec_lang['lpn_convas_units_tip']='ខ្នាតដែលច្បាប់ចម្លងត្រូវបានបម្លែងទៅ។';
$ec_lang['lpn_convas_round']='បង្គត់តម្លៃដែលបានបម្លែង';
$ec_lang['lpn_convas_round_tip']='បង្គត់តែលេខដែលការបម្លែងនេះសរសេរឡើងវិញប៉ុណ្ណោះ ទៅជំហានដែលនៅជិតបំផុតដែលអ្នកជ្រើសរើស។ តម្លៃដែលឯកតារបស់វាមិនផ្លាស់ប្ដូរ ត្រូវបានទុកដូចដើម។';
$ec_lang['lpn_convas_round_none']='គ្មានការបង្គត់';
$ec_lang['lpn_convas_round_flow']='តម្រូវការ និងលំហូរ';
$ec_lang['lpn_convas_label_col']='បច្ច័យ';
$ec_lang['lpn_convas_label_tip']='អក្សរបន្ថែមបន្ទាប់ពីតម្លៃនេះនៅលើស្លាកផែនទីរបស់ច្បាប់ចម្លង ដូចជា \' mm\' ឬ \' gpm\'។ បំពេញមុនពីឯកតាដែលបានជ្រើសរើសខាងលើ; សម្អាតវាចោលសម្រាប់គ្មានបច្ច័យ។';
$ec_lang['lpn_convas_oneway']='ការបម្លែងត្រឡប់មកវិញគឺជាការបម្លែងលើកទីពីរ មិនមែនជាការមិនធ្វើវិញទេ។ លេខមួយដែលបានបម្លែង ហើយបម្លែងត្រឡប់មកវិញ អាចនឹងមិនត្រឡប់មកដូចវាយបញ្ចូលដើមឡើយ។';
$ec_lang['lpn_convas_ok']='បម្លែង';
// {crs} is the coordinate system's own name, or its code if this build does not know it (Tom,
// 2026-09-25: "What, specifically, is 'that coordinate system'?").
$ec_lang['lpn_convas_no_transform']='{crs} គឺជាមួយក្នុងចំណោមប្រព័ន្ធកូអរដោនេមួយចំនួនតូចដែលរាយក្នុងបញ្ជី ដោយគ្មានព័ត៌មានប្រែក្លាយដែលអាចប្រើបាន ដូច្នេះវាមិនអាចបម្លែងទៅ ឬពីវាបានទេ។ គ្មានអ្វីត្រូវបានបម្លែងទេ។';
// {name} is the new project's name.
$ec_lang['lpn_convas_done']='ច្បាប់ចម្លងដែលបានបម្លែងគឺ {name}។ គម្រោងដើមមិនផ្លាស់ប្ដូរទេ។';
$ec_lang['lpn_convas_cancelled']='គ្មានអ្វីត្រូវបានបម្លែងទេ។ ច្បាប់ចម្លងត្រូវបានបិទ ហើយគម្រោងដើមមិនផ្លាស់ប្ដូរទេ។';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_convert_as_tip']='ចម្លងគម្រោងនេះទៅផ្ទាំងថ្មីមួយ ហើយបម្លែងច្បាប់ចម្លងទៅប្រព័ន្ធកូអរដោនេ និងឯកតាដែលអ្នកជ្រើសរើស។ នៅពេលប្រព័ន្ធកូអរដោនេផ្លាស់ប្ដូរ អ្នកជំនួយការមួយនាំអ្នកឲ្យពង្រីក/បង្រួមផែនទីនៅពីក្រោយបណ្ដាញរបស់អ្នកប្រហែល រួចប្ដូរទំហំ និងបង្វិលបណ្ដាញរបស់អ្នកលើផែនទីឲ្យកាន់តែជិតបំផុត។ គម្រោងនេះនៅតែដូចវាមានយ៉ាងពិតប្រាកដ។ ដើម្បីតម្រៀបភូមិសាស្ត្រដោយមិនបម្លែងអ្វីទាំងអស់ សូមប្រើ ផែនទី, ផែនទីពិភពលោក, ភ្ជាប់ជំនួសវិញ។';
// Task 696: a project that already knows where it is (lat/lon, an EPSG coordinate system, or an
// attached world map) opens the placement steps already answered. Tom's own sentence for this case
// from his 2026-09-16 edits, with the step 1 button added because the wizard opens at step 1.
$ec_lang['lpn_georef_answered']='គម្រោងនេះត្រូវបានតម្រៀបភូមិសាស្ត្ររួចហើយ ដូច្នេះបណ្ដាញនេះនៅលើផែនទីរួចហើយ ហើយគ្មានអ្វីត្រូវបានផ្លាស់ទីទេ។ ពិនិត្យមើលថាវានៅត្រឹមកន្លែងត្រឹមត្រូវ រួចចុចប៊ូតុង ដាក់គំរូនៅទីនេះ និងប៊ូតុង រក្សាទីតាំងនេះ។';
$ec_lang['lpn_georef_intro']='ការដាក់គំរូមានពីរជំហាន។ ជំហានទី 1 ជាប្រហែល៖ គំរូនៅថេរលើអេក្រង់ ខណៈអ្នកអូស និងពង្រីកផែនទីនៅពីក្រោយវា រហូតដល់តំបន់នៅក្រោមគំរូតាមមាត្រដ្ឋានប្រហែលត្រឹមត្រូវ។ ជំហាននេះគ្មានការបង្វិលទេ។ ជំហានទី 2 ជាត្រឹមត្រូវ៖ អូស ប្ដូរទំហំ និងបង្វិលគំរូខ្លួនវា។ គម្រោងចាប់ផ្ដើមលើផែនទីនៃពិភពលោកទាំងមូល ដូច្នេះរកទីតាំងជាមុនសិន រួចចុចប៊ូតុង ដាក់គំរូនៅទីនេះ។';
$ec_lang['lpn_georef_adjust']='ឥឡូវនេះគំរូត្រូវបានភ្ជាប់ទៅផែនទី ដូច្នេះវាផ្លាស់ទីជាមួយផែនទី។ អូសគំរូដើម្បីផ្លាស់ទីវា អូសជ្រុងមួយដើម្បីប្ដូរទំហំវា ឬអូសដងមូលខាងលើគំរូដើម្បីបង្វិលវា។ ឬបញ្ចូលចម្ងាយលើដី និងមុំបង្វិលខាងក្រោម។';
$ec_lang['lpn_georef_step1']='ជំហានទី ១ នៃ ២ — លឿន';
$ec_lang['lpn_georef_step2']='ជំហានទី ២ នៃ ២ — ត្រឹមត្រូវ';
$ec_lang['lpn_georef_step1_hint']='គម្រោងនៅថេរលើអេក្រង់។ អូស និងពង្រីកផែនទីនៅពីក្រោមវា រហូតដល់ផែនទីបង្ហាញទីតាំងប្រហែលត្រឹមត្រូវតាមមាត្រដ្ឋានប្រហែលត្រឹមត្រូវ រួចចុចប៊ូតុង ដាក់គំរូនៅទីនេះ។';
$ec_lang['lpn_georef_detach']='លើកយកមកវិញ';
$ec_lang['lpn_georef_size_prompt']='ទទឹងគម្រោងប្រហែលប៉ុន្មាន ពីខាងកើតទៅខាងលិច?';
// ---- The icon-only toolbar (dev/toolbar-icons.md) ----
$ec_lang['lpn_tool_add_chain_tip']='ភ្ជាប់ថ្នាំង និងបំពង់ជាខ្សែសង្វាក់៖ ចុចចំណុចមួយនៅលើផែនទីដើម្បីបន្ថែមថ្នាំង បន្ទាប់មកចុចចំណុចបន្ទាប់នីមួយៗដើម្បីបន្ថែមបំពង់ និងថ្នាំង។ ចុចថ្នាំងដែលមានស្រាប់ ដើម្បីបន្តពីវា។ ចុច Esc ដើម្បីបញ្ចប់ខ្សែសង្វាក់។';
// The Shape tool (Task 779). The word is Tom's: "we call it a 'Shape'".
$ec_lang['lpn_tool_add_shape']='រូបគូរ';
$ec_lang['lpn_tool_add_shape_tip']='គូរចំណុច ខ្សែពហុបន្ទាត់ ឬពហុកោណលើផែនទី។ រូបគូរជាចំណារពន្យល់ ហើយមិនមែនជាផ្នែកនៃបណ្ដាញទេ។ ចុចចំណុចនីមួយៗ បន្ទាប់មកចុចចំណុចចុងក្រោយម្ដងទៀត ចុច Enter ឬចុចស្ដាំ ដើម្បីបញ្ចប់។ ចុចចំណុចដំបូងម្ដងទៀត ដើម្បីបិទរូបគូរជាពហុកោណ។';
// Edited by TGH 2026-09-07; the Shift sentence rewritten 2026-09-08 on his ruling that Shift keeps
// the selection and toggles what the shape catches (it used to say "add").
$ec_lang['lpn_tool_area_tip']='ជ្រើសរើសតំបន់ដោយបង្អួច ខ្សែរូបភាព ឬពហុកោណ។';
$ec_lang['lpn_area_selected']='បានជ្រើសរើស {n}។';
// Edited by TGH 2026-09-07
$ec_lang['lpn_area_none']='រកមិនឃើញអ្វីនៅក្នុងតំបន់នោះទេ។';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_vertices_tip']='បន្ថែម និងដកចំណុចកំណត់នៃបំពង់។ ចុចចំណុចលើបំពង់ដើម្បីបន្ថែមចំណុចកំណត់ ជ្រើសរើសចំណុចកំណត់ដើម្បីដកវាចេញ ហើយអូសចំណុចកំណត់ដើម្បីផ្លាស់ទីវា។ ចំណុចកំណត់ប្ដូរប្រវែងស្វ័យប្រវត្តិ ប៉ុន្តែមិនបន្ថែម ឬប្ដូរការបាត់បង់មូលដ្ឋាន (local) ទេ។';
$ec_lang['lpn_tool_undo_tip']='ប្រវែងប្រវត្តិត្រឡប់ក្រោយ = 20 សកម្មភាព';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_zoom_extent_tip']='ដាក់បណ្ដាញទាំងមូលឲ្យសមនឹងបង្អួចផែនទី។ ដើម្បីពង្រីកទៅចតុកោណកែងដែលអ្នកអូសជំនួសវិញ ចុច W ឬជ្រើសរើសត្រីកោណតូចនៅជ្រុងនៃប៊ូតុងរបារឧបករណ៍ ពង្រីកឲ្យសមនឹងអេក្រង់។ មើលផងដែរការគ្រប់គ្រងពង្រីកផែនទីនៅខាងស្ដាំខាងលើ។';
$ec_lang['lpn_tool_zoom_selection_tip']='ពង្រីកផែនទីដើម្បីឲ្យធាតុដែលបានជ្រើសរើសពេញបង្អួចផែនទី។ សូមជ្រើសរើសធាតុមួយ ឬច្រើនជាមុនសិន។';
$ec_lang['lpn_tool_zoom_window_tip']='ចុចជ្រុង ឬអូសចតុកោណកែង។ ចុចម្ដងទៀតសម្រាប់ ពង្រីកឲ្យសមនឹងអេក្រង់។';
// Tom's wording, 2026-09-25.
// Tom's wording, 2026-09-25.
// Edited by TGH 2026-09-07
$ec_lang['lpn_find_menu_tip']='រក និងជំនួសបែបសាមញ្ញ ឬស្មុគស្មាញ';
// **"Toolbar"** (Tom renamed it from "Toolbar key" to "Toolbar" on 2026-09-30).
// The row is not a second toolbar and not a repeat of one -- it is the LEGEND for an icon-only
// strip, derived from toolbarIconIndex, and on a touch screen it is the only way to read the
// strip at all without a deliberate press-and-hold. The row earns its place.
$ec_lang['lpn_help_icons']='អត្ថន័យរបារឧបករណ៍';
// ---- The right panel: Visibility ----
$ec_lang['lpn_pane_right_toggle']='ភាពមើលឃើញ';
$ec_lang['lpn_color_legend_open_tip']='ចុចដើម្បីបើកការកំណត់ពណ៌ ហើយប្ដូរពណ៌ទាំងនេះ។';
$ec_lang['lpn_color_node_field']='ដាក់ពណ៌ថ្នាំងតាម';
$ec_lang['lpn_color_link_field']='ដាក់ពណ៌តំណតាម';
$ec_lang['lpn_color_ramp_sequential']='លំដាប់';
$ec_lang['lpn_color_ramp_diverging']='ពីរទិស';
// The ramp picker (ROADMAP Tasks 427 and 429). The RAMPS themselves carry no names on screen --
// the picker is pictures -- so the only strings here are the family headings, the controls beside
// them, and the three ways a typed range limit can be refused.
$ec_lang['lpn_settings_color_classes']='ចំនួនជួរ';
// "Data classification method", the trade's own term -- ArcGIS Pro's help page is titled
// "Data classification methods" and QGIS calls the act "Classify"; quantile, natural breaks
// (Jenks) and equal interval are all named there. "Range allocation" was our own coinage and
// appears in none of the reference tools. Tom, 2026-08-19: "Don't drop the 'method'. That's the
// point of this control." -- the dropdown holds METHODS, and the noun alone would name the result.
$ec_lang['lpn_color_mode']='របៀបចែកជួរ';
$ec_lang['lpn_color_ranges_note']='ព្រំដែនខាងក្រោមត្រូវបានកំណត់ថេរនៅពេលកំណត់រួច; ពួកវាមិនតាមលទ្ធផលនៅពេលវាផ្លាស់ប្ដូរទេ។ ការជ្រើសរើសវិធីសាស្ត្រចាត់ថ្នាក់ទិន្នន័យខាងលើ កំណត់ព្រំដែនពីស្ថានភាពបច្ចុប្បន្នរបស់ប្រព័ន្ធ។ ប្រសិនបើអ្នកផ្លាស់ប្ដូរតម្លៃណាមួយដោយដៃ វិធីសាស្ត្រខាងលើនឹងក្លាយទៅជា ដោយដៃ។';
$ec_lang['lpn_color_criterion_note']='វិធីនេះយកព្រំដែនរបស់វាពីស្តង់ដារការរចនាមួយ ដូច្នេះចំនួនពណ៌ថេរ ខណៈវិធីនេះត្រូវបានជ្រើសរើស។';
$ec_lang['lpn_color_break_number']='ព្រំដែនជួរមួយត្រូវតែជាលេខ។ ផែនទីមិនផ្លាស់ប្ដូរទេ។';
$ec_lang['lpn_color_break_order']='ព្រំដែនជួរនីមួយៗត្រូវធំជាងព្រំដែនមុន។ ផែនទីមិនផ្លាស់ប្ដូរទេ។';
$ec_lang['lpn_color_break_count']='ត្រូវមានព្រំដែនតិចជាងចំនួនជួរមួយ។ ផែនទីមិនផ្លាស់ប្ដូរទេ។';
$ec_lang['lpn_color_ramp_qualitative']='ចំណាត់ថ្នាក់';
$ec_lang['lpn_color_ramp_rainbow']='ឥន្ទធនូ';
$ec_lang['lpn_color_ramp_rainbow_eg']='ដូច EPANET';
$ec_lang['lpn_color_example_material']='សម្ភារៈ';
$ec_lang['lpn_color_ramp_ylgnbu']='លឿងទៅខៀវ';
$ec_lang['lpn_color_ramp_rdylbu']='ក្រហមទៅខៀវ ឆ្លងកាត់លឿង';
$ec_lang['lpn_georef_drop']='ដាក់គំរូនៅទីនេះ';
$ec_lang['lpn_georef_finish']='រក្សាទីតាំងនេះ';
$ec_lang['lpn_georef_scale']='ចម្ងាយដីក្នុងឯកតាគំនូរមួយ';
// Edited by TGH 2026-09-07
// R-219 (Tom, 2026-09-24, answering R-190): the sentence that replaces the retired "These are
// already lat/lon" button -- typing 1 here reaches the same result the button used to, for a file
// whose own numbers should be used unchanged.
$ec_lang['lpn_georef_scale_tip']='គណនាដោយស្វ័យប្រវត្តិ។ កែសម្រួលដើម្បីផ្លាស់ប្ដូរ។ បញ្ចូល 1 ដើម្បីប្រើកូអរដោនេឯកសារដោយមិនផ្លាស់ប្ដូរជាចម្ងាយលើដី ឧទាហរណ៍សម្រាប់ឯកសារដែលគ្មានប្រព័ន្ធកូអរដោនេ។';
$ec_lang['lpn_georef_rotation']='បង្វិលច្រាសទ្រនិចនាឡិកា (អង្សា)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_rotation_tip']='ការបង្វិលច្រាសទ្រនិចនាឡិកានៃគំរូទាំងមូល ដើម្បីតម្រឹមវាជាមួយប្រព័ន្ធកូអរដោនេថ្មី។';
// Tom's own wording for these two, from his 2026-09-16 edits (dev/tom-coordinate-vocabulary-2026-09-16.md):
// the wizard now ends on whichever coordinate system File, Convert as chose, not always lat/lon.
$ec_lang['lpn_georef_confirm']='ដាក់គំរូនៅទីតាំងនេះលើផែនទីឬ? ធាតុនៅតែអាចអូសម្ដងមួយៗក្រោយមក។ ការបន្តបម្លែងកូអរដោនេទាំងអស់ក្នុងពេលតែមួយ។ ដើម្បីយកកូអរដោនេចាស់មកវិញ សូមបិទគម្រោងនេះដោយមិនរក្សាទុក ហើយបើកគម្រោងដើម។';
$ec_lang['lpn_georef_done']='នេះជាគម្រោង lat/lon ហើយ។ អូសធាតុណាមួយដើម្បីផ្លាស់វាទៅជិតកន្លែងពិតរបស់វា។';
$ec_lang['lpn_georef_backdrop_unrotated']='រូបភាពផ្ទៃខាងក្រោយត្រូវបានផ្លាស់ទី និងប្ដូរទំហំតាមគំរូ ប៉ុន្តែមិនអាចបង្វិលបានទេ។ សូមប្រើ ផែនទី, រូបភាពផ្ទៃខាងក្រោយ, ផ្លាស់ទី ដើម្បីតម្រឹមវា។';
$ec_lang['lpn_georef_empty']='ឯកសារនោះគ្មានបណ្ដាញនៅក្នុងវាទេ ដូច្នេះគ្មានអ្វីត្រូវដាក់ទេ។';
$ec_lang['lpn_georef_unavailable']='ឧបករណ៍ដាក់ទីតាំងមិនបានផ្ទុកឡើយ។ សូមផ្ទុកទំព័រឡើងវិញ ហើយសាកល្បងម្ដងទៀត។';
// Switching projects while a model is being placed corrupted BOTH of them (Tom, 2026-09-08),
// so the strip refuses and says which two commands end the wizard.
$ec_lang['lpn_georef_tab_locked']='សូមបញ្ចប់ការបម្លែងជាមួយប៊ូតុង "រក្សាទីតាំងនេះ" ឬចុច បោះបង់ មុនពេលអ្នកប្ដូរគម្រោង។ ការដាក់ទីតាំងអនុវត្តតែចំពោះគម្រោងនេះប៉ុណ្ណោះ។';
// Saving during the wizard writes a document whose coordinates are half moved, so Save takes the
// same refusal (Tom, 2026-09-08: *"Maybe the Save button should be disabled for consistency."*).
// Its own sentence rather than the one above: the two commands that end the wizard are the same,
// and "before you switch projects" is not true of a save.
$ec_lang['lpn_georef_save_locked']='សូមបញ្ចប់ការដាក់ទីតាំងជាមួយប៊ូតុង "រក្សាទីតាំងនេះ" ឬចុច បោះបង់ មុននឹងរក្សាទុក។ គម្រោងនេះនៅតែកំពុងដាក់ទីតាំង ដូច្នេះអ្វីដែលនៅលើអេក្រង់មិនទាន់ជាអ្វីដែលនឹងសរសេរទៅឯកសារនោះទេ។';
$ec_lang['lpn_goto_menu']='ទៅកាន់ទទឹង និងបណ្ដោយ…';
// Edited by TGH 2026-09-07
// **TOM'S OWN TWO SENTENCES, 2026-09-08**, replacing a longer pair and an explanation he struck:
// *"The tip clarification is pointless IMO because nobody thinks that a single number is a
// lat/lon."* The parser accepts `38,122` and `38.122` as a pair on his ruling of the same day; the
// examples in lpn_goto_bad show all three shapes, which is where somebody whose last attempt failed
// is actually reading.
$ec_lang['lpn_goto_prompt']='ទទឹង និងបណ្ដោយ តាមលំដាប់នេះ';
$ec_lang['lpn_goto_bad']='នេះមិនមែនជាទទឹងមួយ និងបណ្ដោយមួយទេ។ សូមសាកល្បង 38 -122 ដោយមានចន្លោះមួយរវាងពួកវា។';
$ec_lang['lpn_georef_goto']='ទៅកាន់…';
$ec_lang['lpn_georef_twopt']='ប្រើចំណុចដែលដឹងស្រាប់ពីរ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_twopt_tip']='ដាក់គំរូឲ្យបានត្រឹមត្រូវ នៅពេលស្គាល់ទទឹង និងបណ្ដោយពិតនៃចំណុចពីរលើគំនូរ។ ចុចមួយក្នុងចំណោមនោះ បញ្ចូលទទឹង និងបណ្ដោយរបស់វា រួចធ្វើដូចគ្នាសម្រាប់ចំណុចទីពីរ។ ទីតាំង មាត្រដ្ឋាន និងការបង្វិលត្រូវបានគណនាពីចំណុចទាំងពីរនោះ។ ចុចម្ដងទៀតដើម្បីបោះបង់ ឬចុច Esc។';
$ec_lang['lpn_georef_twopt_pick1']='ចុចចំណុចមួយលើគំនូររបស់អ្នកដែលអ្នកដឹងទទឹង និងបណ្ដោយរបស់វា។';
$ec_lang['lpn_georef_twopt_pick2']='ឥឡូវចុចចំណុចដែលស្គាល់ទីពីរ ឲ្យឆ្ងាយពីចំណុចទីមួយបំផុតតាមដែលអាចធ្វើបាន។';
$ec_lang['lpn_georef_twopt_same']='នោះជាចំណុចដែលអ្នកបានជ្រើសរើសមុន។ សូមជ្រើសរើសចំណុចផ្សេង។';
$ec_lang['lpn_georef_twopt_done']='ឥឡូវនេះគំរូត្រូវបានដាក់នៅលើចំណុចទាំងពីរដែលបានបញ្ចូល។ សូមពិនិត្យវា រួចចុចប៊ូតុង រក្សាទីតាំងនេះ។';

// ---- The bottom pane (ROADMAP Task 434) ----
// One panel below the map, holding a tab for each thing that is read while the map is edited: the
// profile first, tables later. The toggle is on the toolbar because it is the strip a reader
// scans for "what else can this page show me".
$ec_lang['lpn_pane_toggle']='ផ្ទាំងខាងក្រោម';
$ec_lang['lpn_pane_toggle_tip']='បង្ហាញ ឬលាក់ផ្ទាំងនៅខាងក្រោមផែនទី។ វាមានតារាងសម្រាប់ប្រភេទធាតុនីមួយៗ និងក្រាប។';
$ec_lang['lpn_pane_resize']='អូសដើម្បីធ្វើឲ្យផ្ទាំងខ្ពស់ ឬទាបជាង';
$ec_lang['lpn_pane_tab_junctions']='ថ្នាំង';
$ec_lang['lpn_pane_tab_reservoirs']='អាងស្តុក';
$ec_lang['lpn_pane_tab_tanks']='ធុងទឹក';
$ec_lang['lpn_pane_tab_pipes']='បំពង់';
$ec_lang['lpn_pane_tab_pumps']='ម៉ាស៊ីនបូម';
$ec_lang['lpn_pane_tab_valves']='វ៉ាល់';
$ec_lang['lpn_pane_tab_tip']='កែសម្រួលធាតុជាតារាងដូចសៀវភៅបញ្ជី។ ជួរឈរលទ្ធផលមិនអាចកែសម្រួលបានទេ។ មើល ជំនួយ, កំណត់ចំណាំ សម្រាប់ផ្លូវកាត់ក្តារចុច។';
$ec_lang['lpn_pane_popout']='បើកក្នុងប្រអប់មួយ';
$ec_lang['lpn_pane_none']='បណ្ដាញនេះមិនទាន់មានធាតុទាំងនេះនៅឡើយទេ។';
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
$ec_lang['lpn_pane_text_attached']='បានភ្ជាប់';
$ec_lang['lpn_pane_not_used']='មិនបានប្រើ';
// What a filtered table says above its rows, so hidden rows always have a visible cause. {q} is the
// query line, {n} how many rows are showing and {all} how many the table holds unfiltered.
$ec_lang['lpn_pane_filter_note']='បានត្រងដោយ {q}។ កំពុងបង្ហាញ {n} ក្នុងចំណោម {all}។';
$ec_lang['lpn_pane_filter_clear']='បង្ហាញទាំងអស់';
// Added to the filtered table's line (Task 738): rows edited since Filter in table was pressed stay
// in the table even when they no longer match, dimmed and marked, until it is pressed again. {n} is
// how many. Worded as a label and a count so no plural form is needed.
$ec_lang['lpn_pane_filter_stale']='ជួរដេកដែលលែងត្រូវគ្នា៖ {n}។';
// Not lpn_pane_none: the network may be full of pipes and none of them match the filter, which is a
// different fact and the one the reader needs.
$ec_lang['lpn_pane_filter_none']='គ្មានអ្វីនៅក្នុងតារាងនេះត្រូវនឹងតម្រងទេ។';
// Selection only (Task 757): the Tables pane filtered to what is selected on the map. Parallel to
// lpn_pane_filter_note. The line names the Find filter too when both are on.
$ec_lang['lpn_pane_filter_sel_note']='ការជ្រើសរើសតែប៉ុណ្ណោះ។ កំពុងបង្ហាញ {n} ក្នុងចំណោម {all}។';
$ec_lang['lpn_pane_filter_sel_and']='បានត្រងដោយ {q} និងការជ្រើសរើសតែប៉ុណ្ណោះ។ កំពុងបង្ហាញ {n} ក្នុងចំណោម {all}។';
$ec_lang['lpn_pane_filter_sel_none']='ធាតុដែលបានជ្រើសរើសគ្មានមួយណានៅក្នុងតារាងនេះទេ។';
$ec_lang['lpn_pane_sel_only']='ការជ្រើសរើសតែប៉ុណ្ណោះ';
$ec_lang['lpn_pane_sel_only_none']='គ្មានធាតុណាមួយត្រូវបានជ្រើសរើសទេ។ សូមជ្រើសរើសធាតុនៅលើផែនទីជាមុនសិន។';
// Show scenarios (Tom, 2026-10-05): the table's cell menu switch that lists every asset once per
// scenario, with a Scenario column after ID.
$ec_lang['lpn_pane_scn_show']='បង្ហាញសេណារីយ៉ូ';
// Two switches on the cell menu while Show scenarios is on (Tom, 2026-10-07): keep only the rows whose
// scenario holds a value of its own in this table, and keep only the open scenario's rows.
$ec_lang['lpn_pane_scn_ov_only']='តម្លៃផ្ទាល់ខ្លួនតែប៉ុណ្ណោះ';
$ec_lang['lpn_pane_scn_cur_only']='សេណារីយ៉ូបច្ចុប្បន្នតែប៉ុណ្ណោះ';
$ec_lang['lpn_pane_inactive_show']='រួមទាំងរចនាសម្ព័ន្ធមិនសកម្ម';
// The line above a table while either switch is on, beside the filter's own Show all. {filters} is one
// or both of the two switch names, joined by a comma; {n} the rows showing, {all} the rows without them.
$ec_lang['lpn_pane_scn_filter_note']='{filters}។ បង្ហាញ {n} ក្នុងចំណោម {all}។';
// The cell menu's item that removes the selected cells' scenario overrides, so each reads what its
// scenario inherits (Tom, 2026-10-06). Greyed when no selected cell holds one.
$ec_lang['lpn_ovm_child_ask']='សម្អាតតម្លៃផ្ទាល់ខ្លួនរបស់កូន ({n} សរុប)?';
$ec_lang['lpn_ovm_child_tip']='សេណារីយ៉ូកូនមានតម្លៃផ្ទាល់ខ្លួនសម្រាប់តម្លៃនេះ ({n} សរុប)។ ចុចដើម្បីសម្អាតតម្លៃផ្ទាល់ខ្លួនរបស់ពួកវា។';
$ec_lang['lpn_ovm_dot_clear']='ចុចដើម្បីសម្អាតវា។';
$ec_lang['lpn_ovm_dot_set']='បានទទួលមរតក។ ចុចដើម្បីធ្វើឲ្យវាជាតម្លៃផ្ទាល់ខ្លួនក្នុងសេណារីយ៉ូនេះ ដោយរក្សាតម្លៃដែលបានបង្ហាញ។';
$ec_lang['lpn_pane_clear_override']='សម្អាតតម្លៃផ្ទាល់ខ្លួន';
// The tip on a table cell holding a value set in its row's scenario (Tom, 2026-10-06: "Demand alt.:
// Max day"). {category} is an lpn_alt_cat_* name; {alternative} is the alternative's name, which
// in Basic mode is its scenario's.
$ec_lang['lpn_pane_scn_alt_tip']='{category} ជម្រើសជំនួស៖ {alternative}';
// The pin beside the ID in the first column. The ID itself was this control until 2026-09-19,
// underlined and turning link blue; the ID is an ordinary editable cell now and this is the way
// back to the map. It is the button's ONLY name, the button having no text, so it is both the tip
// and what a screen reader says, with the ID read after it.
$ec_lang['lpn_pane_goto_tip']='ពង្រីក និងជ្រើសរើស';
$ec_lang['lpn_goto_on_map']='បង្ហាញលើផែនទី';
$ec_lang['lpn_pane_select_on_map']='ជ្រើសរើសលើផែនទី';
$ec_lang['lpn_pane_unselect_on_map']='ដកជ្រើសរើសលើផែនទី';
$ec_lang['lpn_pane_print']='បោះពុម្ពតារាង';
// Tom, 2026-10-06. Copy with headings puts the heading line, unit included, above the selected cells; plain
// Copy never does. The two Export rows download the whole table as shown.
$ec_lang['lpn_pane_copy_heads']='ចម្លងជាមួយក្បាលជួរឈរ';
// Tom, 2026-10-07. File, Export to, ODS/XLSX/CSV file: a box asking which tables and which scenarios.
// {format} is ODS, XLSX or CSV, the file format's own name, never translated.
$ec_lang['lpn_export_table_title']='នាំចេញទៅ {format}';
$ec_lang['lpn_export_table_current']='បច្ចុប្បន្ន';
$ec_lang['lpn_export_table_all']='ទាំងអស់';
$ec_lang['lpn_export_table_go']='នាំចេញ';
$ec_lang['lpn_export_table_scn_note']='លទ្ធផលត្រូវបាននាំចេញសម្រាប់សេណារីយ៉ូដែលបានគណនាចុងក្រោយតែប៉ុណ្ណោះ។';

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
$ec_lang['lpn_menu_project']='ទឹក';
// THE ONE MENU-BAR ITEM WITH A TIP (Task 499.02). The other five are the words every application
// uses; this one is ours, and the tip says what a person gains by opening it. **The value is TOM'S
// OWN FINAL WORDING, 2026-08-24, and it is set verbatim** -- an earlier draft added "under the map"
// to his sentence, which was both an edit he did not make and factually wrong: the transport sits in
// the TOOLBAR, above the map. Do not qualify this sentence again. The rule it states is in
// dev/looped-network-calculator-scope.md: every command lives in the menu bar, the transport is the
// one exception, and it is exempt because it is a position in a run rather than a command.
$ec_lang['lpn_menu_project_tip']='អ្វីៗទាំងអស់ដែលជាក់លាក់ចំពោះការធ្វើគំរូបណ្ដាញទឹក (លើកលែងតែប៊ូតុងបញ្ជាចាក់ចលនា)';
$ec_lang['lpn_tables_menu']='តារាង';
// Water > Morph (Task 781; Tom, 2026-10-14: *"I like the term 'Morph' (Transform) for this feature"*;
// first built as Change type, Tom, 2026-10-05: *"It would be nice to provide a tool under Water or Tables
// to Change node type for any asset, where if it has information that can't be ported to the new
// type, we alert and ask."*). The fly-out reuses lpn_tool_add_junction/_reservoir/_tank. The box it
// asks in lists one line per value lost: {id} is the asset's ID, {property} a field label the
// popup already uses, {value} the number or name with its unit, {scenario} a scenario's name.
// dev/asset-type.md.
$ec_lang['lpn_morph_menu']='ប្ដូរប្រភេទ';
$ec_lang['lpn_morph_tip']='ប្ដូរថ្នាំងដែលបានជ្រើសរើសទៅជាថ្នាំង អាងស្តុក ឬធុងទឹក ឬប្ដូរតំណដែលបានជ្រើសរើសទៅជាបំពង់ ម៉ាស៊ីនបូម ឬវ៉ាល់។ នីមួយៗរក្សាលេខសម្គាល់ ទីតាំង ការតភ្ជាប់ និងគ្រប់តម្លៃដែលប្រភេទថ្មីក៏មានដែរ។ ក្នុងមូលដ្ឋាន ធាតុខ្លួនឯងត្រូវបានផ្លាស់ប្ដូរ ហើយអ្នកត្រូវបានសួរជាមុនប្រសិនបើមានតម្លៃណាមួយនឹងបាត់បង់។ ក្នុងសេណារីយ៉ូផ្សេងទៀត ប្រភេទថ្មីគឺជាតម្លៃផ្ទាល់ខ្លួនក្នុងសេណារីយ៉ូនោះតែប៉ុណ្ណោះ ហើយតម្លៃដែលមានតែប្រភេទថ្មីចាប់ផ្ដើមពី ការកំណត់ > ធាតុ > តម្លៃពេលបង្កើតថ្មី។';
$ec_lang['lpn_morph_ok']='ប្ដូរ';
// {ids} lists the selected assets of the other kind (nodes when a link type was chosen, and links
// when a node type was chosen), separated by commas.
$ec_lang['lpn_morph_other_kind']='ថ្នាំងអាចត្រូវបានប្ដូរប្រភេទទៅជាប្រភេទថ្នាំងផ្សេងប៉ុណ្ណោះ ហើយតំណទៅជាប្រភេទតំណផ្សេងប៉ុណ្ណោះ។ មិនបានប្ដូរប្រភេទ៖ {ids}';
// The Properties row shown where a scenario morphs the asset (Task 781): the type it is in this
// scenario, beside the override marker.
$ec_lang['lpn_field_type_tip']='ប្រភេទនៃធាតុនេះក្នុងសេណារីយ៉ូនេះ ដែលកំណត់ដោយ ប្ដូរប្រភេទ។ សម្អាតតម្លៃផ្ទាល់ខ្លួនដើម្បីប្រើប្រភេទរបស់សេណារីយ៉ូមេ។';
$ec_lang['lpn_change_type_lost']='តម្លៃទាំងនេះនឹងបាត់បង់៖';
// The key to the lines under it (Tom, 2026-10-06: *"Provide a key for the loss report. 'ID: Lost entry'."*).
$ec_lang['lpn_change_type_key']='មួយបន្ទាត់ៗ៖ លេខសម្គាល់៖ លក្ខណៈសម្បត្តិ និងតម្លៃដែលនឹងបាត់បង់';
$ec_lang['lpn_change_type_line']='{id}៖ {property} {value}';
$ec_lang['lpn_change_type_line_scenario']='{id}៖ {property} {value} ក្នុងសេណារីយ៉ូ {scenario}';
$ec_lang['lpn_change_type_line_alternative']='{id}៖ {property} {value} ក្នុងជម្រើសជំនួស {alternative}';
$ec_lang['lpn_change_type_more']='និងច្រើនទៀត {n}។';
// Heads the lines a tank-to-reservoir or reservoir-to-tank change states rather than loses: the
// water surface is carried, so the new head or water depth is listed with its value.
$ec_lang['lpn_change_type_surface']='ទាំងនេះរក្សាផ្ទៃទឹកនៅកន្លែងដដែល។ ក្បាលទឹករបស់អាងស្តុកគឺកម្ពស់របស់ធុងទឹកបូកនឹងជម្រៅទឹករបស់វា ហើយជម្រៅទឹករបស់ធុងទឹកគឺក្បាលទឹករបស់អាងស្តុកដកនឹងកម្ពស់របស់វា៖';
$ec_lang['lpn_change_type_meaning']='ច្បាប់ត្រួតពិនិត្យ និងក្បួនទាំងនេះសាកល្បងថ្នាំងដែលកំពុងត្រូវបានប្ដូរ ហើយនឹងអានវាខុសគ្នា៖ ថ្នាំងត្រូវបានសាកល្បងដោយសម្ពាធរបស់វា ហើយធុងទឹក ឬអាងស្តុកត្រូវបានសាកល្បងដោយកម្រិតទឹករបស់វា។';
// The link half (Tom, 2026-10-06: "Proceed."). Each heads a list of "ID: entry" lines.
$ec_lang['lpn_change_type_born']='តម្លៃទាំងនេះថ្មី ត្រូវបានកំណត់ដូចធាតុដែលទើបគូរថ្មី៖';
$ec_lang['lpn_change_type_no_curve']='{id}៖ គ្មានខ្សែកោងក្បាលទឹកម៉ាស៊ីនបូម ដូច្នេះម៉ាស៊ីនបូមមិនបន្ថែមក្បាលទឹកទេ រហូតដល់ខ្សែកោងមួយត្រូវបានជ្រើសរើស ហើយការនាំចេញ .inp សរសេរវាជាបំពង់';
$ec_lang['lpn_change_type_becomes']='{id}៖ {property} {value} ក្នុងសេណារីយ៉ូ {scenario} ក្លាយជា {new}';
$ec_lang['lpn_change_type_customers']='មានតែបំពង់ប៉ុណ្ណោះដែលបម្រើអតិថិជន ដូច្នេះអតិថិជនទាំងនេះត្រូវបានភ្ជាប់ជំនួសទៅថ្នាំងដែលបង្ហាញក្នុងវង់ក្រចក ដែលតម្រូវការរបស់ពួកគេត្រូវបានអនុវត្តរួចហើយ។ ពួកគេនៅកន្លែងដែលពួកគេត្រូវបានគូរ ហើយតម្រូវការរបស់ពួកគេមិនផ្លាស់ប្ដូរទេ៖';
$ec_lang['lpn_change_type_setting']='ច្បាប់ត្រួតពិនិត្យ និងក្បួនទាំងនេះផ្ដល់ ឬសាកល្បងការកំណត់នៃតំណដែលកំពុងត្រូវបានប្ដូរ។ ការកំណត់ជាបរិមាណផ្សេងគ្នាលើបំពង់ ម៉ាស៊ីនបូម និងវ៉ាល់ ដូច្នេះទាំងនេះនឹងអានវាខុសគ្នា៖';
$ec_lang['lpn_change_type_rules']='បន្ទាត់ក្បួនទាំងនេះដាក់ឈ្មោះតំណតាមប្រភេទរបស់វា ហើយនឹងដាក់ឈ្មោះប្រភេទថ្មីរបស់វាជំនួសវិញ៖';
$ec_lang['lpn_tables_menu_tip']='មើល និងកែធាតុក្នុងតារាងនៅក្នុងផ្ទាំងខាងក្រោម។';
// The Run row's own tip, NOT lpn_time_run_tip: this row exists partly to answer "where is my Run
// button?" for somebody whose project recalculates by itself, and that sentence is not true of the
// toolbar button, which is the one that goes away.
// Edited by TGH 2026-09-07
$ec_lang['lpn_run_menu_tip']='ដំណើរការការក្លែងធ្វើ។ មិនចាំបាច់ទេ ពេល “គណនាឡើងវិញដោយស្វ័យប្រវត្តិ” ត្រូវបានធីកក្នុង ការកំណត់, ការគណនា, ឧបករណ៍ដោះស្រាយ។ ពេលវាត្រូវបានដោះធីក ប៊ូតុង ដំណើរការ លេចឡើងលើរបារឧបករណ៍។';
// ---- automatic recalculation (Task 467) ----
// "Simulation" rather than "network" or "results": it is the word EPANET uses for working a network
// out over time, and this switch is about the run, not about the drawing.
$ec_lang['lpn_settings_auto_run']='គណនាឡើងវិញដោយស្វ័យប្រវត្តិ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_auto_run_tip']='បិទប្រសិនបើការគណនាឡើងវិញយឺតពេក។ នៅពេលវាបើក ប៊ូតុង ដំណើរការ ត្រូវបានលាក់។';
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
$ec_lang['lpn_time_run_slow']='បណ្ដាញនេះចំណាយពេល {secs} វិនាទីដើម្បីគណនា ហើយ “គណនាឡើងវិញដោយស្វ័យប្រវត្តិ” ត្រូវបានធីក ដូច្នេះវាគណនាបន្ទាប់ពីរាល់ការផ្លាស់ប្ដូរ។ ដើម្បីបញ្ឈប់វា ហើយបង្ហាញប៊ូតុង ដំណើរការ សូមដោះធីក “គណនាឡើងវិញដោយស្វ័យប្រវត្តិ” ក្នុង ការកំណត់, ការគណនា, ឧបករណ៍ដោះស្រាយ។';
// Moved out of the suite-wide More menu, 2026-08-13 (Tom: "the walkthrough is a little
// incongruous... Should it go in the lpn menu instead?"). It should, for two reasons the More menu
// could not satisfy. The post is entirely about THIS calculator, so beside About/Install/Contact
// the plural read as "guides to the calculators" and overstated it; here it needs no qualifier.
// And every other menu-bar item acts on the project, while this one leaves the site -- unremarkable
// as a row inside Help, out of place as a sixth document verb.
$ec_lang['lpn_menu_help']='ជំនួយ';
// PLURAL is literally true and is not aspirational (Tom, 2026-08-13): the single post contains
// three use-case walkthroughs of this calculator. So the row links straight to the post; no blog
// label page is needed to make the plural honest.
//
// The post is in English and the label does NOT say so (Tom, 2026-08-13): "I am inclined to take my
// chances with automatic browser translators and not flag it as English." Browser translation is
// good enough on a blog page, and a permanent "(in English)" cost more, constantly, than the
// occasional reader who meets it untranslated.
$ec_lang['lpn_help_screenshots']='វិចិត្រសាលរូបភាពអេក្រង់';
$ec_lang['lpn_help_walkthroughs']='មគ្គុទ្ទេសក៍';
// Replaces "Clear project" (Task 211). Tom, 2026-08-04: that command was a vestige of the days when
// this page held ONE project -- with tabs, emptying a project is not a thing anyone needs, because
// starting a new tab and closing the old one is the same act in fewer ideas. What is genuinely still
// wanted is emptying the DRAWING while keeping the project: duplicate a project, delete its network,
// keep its settings and its background image.
$ec_lang['lpn_edit_delete_network']='លុបបណ្ដាញ';
$ec_lang['lpn_confirm_delete_network']='លុបថ្នាំង ខ្សែបំពង់ និងអត្ថបទទាំងអស់ក្នុងគម្រោងនេះមែនទេ? រូបភាពផ្ទៃខាងក្រោយ ឈ្មោះគម្រោង និងការកំណត់របស់អ្នកនៅតែរក្សាទុក។';
// Find and replace (Tasks 420, 353 and 389). One panel does all three jobs: an exact ID lookup,
// which is what EPANET's Map Finder does; a condition on a value, which nothing else offers; and a
// write to everything the condition matched. **It is called by the standard name** -- Tom,
// 2026-08-24: "call it the standard 'Find and replace'. Do that under Edit. Very conventional,
// though deceptively understated for such a powerful thing, as always." The understatement is the
// point: a conventional name is what makes a powerful command findable by somebody who has never
// read a word about this page.
$ec_lang['lpn_find_menu']='រក និងជំនួស';
// Copy and Paste properties (Task 782; Tom, 2026-10-12: a clipboard, no confirmation). Identity and
// placement are never pasted.
$ec_lang['lpn_copy_props_menu']='ចម្លងលក្ខណៈសម្បត្តិ';
$ec_lang['lpn_copy_props_done']='បានចម្លងលក្ខណៈសម្បត្តិរបស់ {id}។';
$ec_lang['lpn_copy_props_no_overrides']='គ្មានតម្លៃផ្ទាល់ខ្លួនដើម្បីចម្លងទេ។';
$ec_lang['lpn_copy_props_done_ov']='បានចម្លងតម្លៃផ្ទាល់ខ្លួនរបស់ {id} ក្នុងសេណារីយ៉ូនេះ។';
$ec_lang['lpn_paste_alt_created']='បានបង្កើតជម្រើសជំនួស {category} ឈ្មោះ {name} សម្រាប់សេណារីយ៉ូនេះ។';
$ec_lang['lpn_paste_props_menu']='បិទភ្ជាប់លក្ខណៈសម្បត្តិទៅការជ្រើសរើស';
$ec_lang['lpn_paste_props_off_none']='គ្មានអ្វីត្រូវបានចម្លងទេ។ ចុចខាងស្ដាំ ឬចុចឲ្យជាប់លើធាតុមួយ ហើយជ្រើសរើស ចម្លងលក្ខណៈសម្បត្តិ។';
$ec_lang['lpn_paste_props_off_select']='ជ្រើសរើសធាតុដែលត្រូវបិទភ្ជាប់ទៅ បន្ទាប់មកជ្រើសរើស បិទភ្ជាប់លក្ខណៈសម្បត្តិទៅការជ្រើសរើស។';
$ec_lang['lpn_paste_props_off_kind']='គ្មានធាតុដែលបានជ្រើសរើសណាអាចទទួលលក្ខណៈសម្បត្តិដែលបានចម្លងទេ។';
$ec_lang['lpn_tsb_menu']='ក្រាបស៊េរីពេលវេលា';
// The map's right-click (and long press) menu on a Text and on a dragged label (2026-10-14). Edit text
// opens the in-place editor; Reset position sends a dragged label or an attached Text home.
$ec_lang['lpn_ctx_edit_text']='កែសម្រួលអត្ថបទ';
$ec_lang['lpn_ctx_reset_position']='កំណត់ទីតាំងឡើងវិញ';
$ec_lang['lpn_ctx_reset_position_off_tip']='មានតែស្លាក ឬអត្ថបទដែលភ្ជាប់ដែលត្រូវបានអូសចេញពីទីតាំងរបស់វាផ្ទាល់ប៉ុណ្ណោះដែលអាចត្រូវបានកំណត់ឡើងវិញ។';
$ec_lang['lpn_tsb_off_tip']='ត្រូវការលទ្ធផលលើរយៈពេលមួយ។ កំណត់ រយៈពេលដំណើរការសរុប ក្នុង ការកំណត់, ការគណនា, ពេលវេលា ហើយគណនា។';
$ec_lang['lpn_tsb_close']='បិទក្រាប';
$ec_lang['lpn_tsb_resize']='អូសដើម្បីប្ដូរទំហំ';
$ec_lang['lpn_tsb_quantity']='បរិមាណដែលត្រូវគូរក្រាប';
$ec_lang['lpn_tsb_max']='បិទក្រាបមួយ មុនពេលបើកក្រាបមួយទៀត។ អតិបរមា {n} នៅបើក។';
$ec_lang['lpn_paste_done_one']='បានបិទភ្ជាប់លក្ខណៈសម្បត្តិរបស់ {id} ទៅ {to}។ តម្លៃដែលបានផ្លាស់ប្ដូរ៖ {n}។';
$ec_lang['lpn_paste_done_many']='បានបិទភ្ជាប់លក្ខណៈសម្បត្តិរបស់ {id} ទៅធាតុ {m}។ តម្លៃដែលបានផ្លាស់ប្ដូរ៖ {n}។';
$ec_lang['lpn_paste_skip_breakdown']='មិនបានបិទភ្ជាប់៖ {n} (តម្រូវការជាបញ្ជីនៃប្រភេទ)។';
$ec_lang['lpn_paste_skip_valve']='មិនបានបិទភ្ជាប់៖ {n} (ប្រភេទវ៉ាល់ខុសគ្នា)។';
$ec_lang['lpn_find_title']='រក និងជំនួស';
$ec_lang['lpn_find_scope']='អ្វីត្រូវរក';
$ec_lang['lpn_find_scope_all']='ទាំងអស់';
$ec_lang['lpn_find_scope_source']='ប្រភព';
$ec_lang['lpn_find_source_no_chemical']='គ្មានសារធាតុគីមីណាមួយកំពុងត្រូវបានតាមដានទេ ដូច្នេះគ្មានថ្នាំងណាមានប្រភពទេ។';
$ec_lang['lpn_find_property']='លក្ខណៈសម្បត្តិ';
$ec_lang['lpn_find_condition']='លក្ខខណ្ឌ';
$ec_lang['lpn_find_value']='តម្លៃ';
$ec_lang['lpn_find_btn']='រក';
// THE TABLE FILTER (Task 597). {q} is the query line as the reader wrote it, {n} and {all} are
// whole numbers. Tom, 2026-09-06: "Maybe Find could have next to the Find button a Filter in tables
// button ... with a selector for which table." Task 708, 2026-09-23: the button sits on the
// same line as Find. R-197 (2026-09-25), after the selector was cut and Tom reported "We lost the
// selector now": "I think what is simplest and closest to what we have is a simple 'Filter in
// table' button ... I think it implies that we filter all tables insofar as we can if 'Everything'
// is selected." One button, no selector; which table(s) it fills follows the scope in
// buildFilterRow()/applyTableFilter(), never a control of its own.
$ec_lang['lpn_find_filter_btn']='ត្រងក្នុងតារាងបច្ចុប្បន្ន';
$ec_lang['lpn_find_filter_tip']='បង្ហាញតែជួរដេកដែលត្រូវនឹង "អ្វីត្រូវរក" ខាងលើ នៅក្នុងតារាងនីមួយៗដែលបានស្វែងរក។';
// The multi-table receipt, printed when "Everything" (or a typed compound query) filters more than
// one table at once: one {table}: {n} of {all} row per table the query could be asked of, joined
// into {rows} of the summary line below. Every number is a count already shown on the table's own
// banner; this line only says which tables got one.
$ec_lang['lpn_find_filter_row']='{table}៖ {n} នៃ {all}';
$ec_lang['lpn_find_filter_summary']='បានត្រងដោយ {q}។ {rows}។';
// The one case a typed query can reach with no table left to fill: every property it names is one
// no table on this page carries (Everything.Connectivity, filtering junctions and reservoirs and
// tanks, does not reach this line; it is here for a future property that names nothing at all).
$ec_lang['lpn_find_filter_none']='សំណួរនេះមិនអនុវត្តចំពោះតារាងណាមួយទេ។';
// The conditions read as the middle of a sentence: "ID contains 12", "Pressure below 20".
// Keep them lowercase, so the three pull-downs read left to right, and keep them COPULA-FREE
// (Task 438 Wave 0): a finite verb has to agree with the property noun chosen in the select above
// it, and no one fixed fragment can agree with Diameter, Elevation and Status at once.
// **THE COMPARISON WORDS ARE EPANET'S** (Tom, 2026-09-06: "EPANET uses Below, Equal to, and Above
// for filter comparisons. I like this."). They were "greater than" and "less than" until the table
// filter shipped (Task 597), and one vocabulary across the two boxes is the whole point: a filter
// and a search that teach different words for one idea are two things to learn. The old spellings
// are still ACCEPTED by the query parser, so a line written down before the change still reads.
$ec_lang['lpn_find_op_contains']='មាន';
$ec_lang['lpn_find_op_equals']='ស្មើនឹង';
$ec_lang['lpn_find_op_gt']='ធំជាង';
$ec_lang['lpn_find_op_lt']='តូចជាង';
// A condition that takes no value: it asks whether the asset states this property at all.
$ec_lang['lpn_find_op_empty']='ទទេ';
// {n} is a whole number.
$ec_lang['lpn_find_count']='{n} ត្រូវបានរកឃើញ។ ចុចមួយដើម្បីទៅកាន់វា។';
$ec_lang['lpn_find_shift_hint']='ចុច Shift ព្រមទាំងចុច ដើម្បីបិទ/បើក៖ បន្ថែមប្រសិនបើវាមិននៅក្នុងសំណុំដែលបានជ្រើសរើស ឬដកចេញប្រសិនបើវានៅក្នុងសំណុំនោះរួចហើយ។';
$ec_lang['lpn_find_none']='គ្មានអ្វីត្រូវគ្នាទេ។';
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
$ec_lang['lpn_find_op_top']='ខ្ពស់បំផុត {n}';
$ec_lang['lpn_find_op_bottom']='ទាបបំផុត {n}';
// EPANET's Map Finder calls this "Adjacent Links". Said plainly here: the pipes, pumps and valves
// that meet at the node you found.
$ec_lang['lpn_find_no_value']='បញ្ចូលអ្វីដែលត្រូវរក។';
// Task 540: the disconnected-node report. "Disconnected" is three different faults and each is
// said as a CONDITION on one property, so the report is the Find panel with a different condition
// rather than a second tool. Each op completes the sentence "Junction.Connection ___".
$ec_lang['lpn_find_prop_connection']='ការតភ្ជាប់';
$ec_lang['lpn_find_prop_demand_desc']='ការពិពណ៌នាអំពីប្រភេទតម្រូវការ';
// **ALL FOUR ARE TOM'S OWN WORDS, 2026-08-26**, and so is the ORDER. His frame: *"I see two
// points, sources and this node. And I see either no connection (missing link) or no open
// connection."* Two points x two kinds of break, plus his original local question, is this menu.
// They NEST -- each row is the one above plus one more way to be cut off -- which is what a
// searcher wants: pick how wide to cast. Earlier wordings ("is cut off for any reason", "is
// behind closed links", "reaches no source") presented four mutually exclusive cases he did not
// recognise, and "is behind closed links" never said behind them RELATIVE TO WHAT. Do not restore.
$ec_lang['lpn_find_op_conn_unlinked']='គ្មានតំណភ្ជាប់នៅថ្នាំង';
$ec_lang['lpn_find_op_conn_noopen']='គ្មានតំណភ្ជាប់បើកនៅថ្នាំង';
$ec_lang['lpn_find_op_conn_nolinksource']='គ្មានផ្លូវតំណភ្ជាប់ទៅប្រភព';
$ec_lang['lpn_find_op_conn_noopensource']='គ្មានផ្លូវបើកទៅប្រភព';
// A result row prints the NARROWEST condition true of that node beside its id, because "no links"
// says more than "no open path to a source" and both are true of the same node. It prints the
// SAME four keys above with the first letter capitalized in code (findConnLabel()), not a second
// capitalized copy of each (Task 699, Tom 2026-09-30: "do the Find redesign").
// "None" is the good news a report is run for, so it is said out loud rather than left as a blank
// box.
$ec_lang['lpn_find_conn_none']='ថ្នាំងទាំងអស់ត្រូវបានតភ្ជាប់។';
$ec_lang['lpn_find_conn_no_fixed']='បណ្ដាញនេះគ្មានអាងស្តុក ឬធុងទឹកទេ ដូច្នេះគ្មានប្រភពត្រូវទៅដល់ទេ។ អាចស្វែងរកបានតែ គ្មានតំណភ្ជាប់នៅថ្នាំង និង គ្មានតំណភ្ជាប់បើកនៅថ្នាំង ប៉ុណ្ណោះ។';
// Task 540: the query written as one line, above the Find button -- and typed into. The controls
// write it and it writes the controls, so it teaches the shape of a search by being operated from
// either end.
$ec_lang['lpn_find_query_tip']='ការស្វែងរកដែលបានផ្ដល់ជាសំណួរអត្ថបទ។ ការផ្លាស់ប្ដូរសំណួរធ្វើឲ្យប្រដាប់ត្រួតត្រាខាងលើទាន់សម័យ។';
$ec_lang['lpn_find_query_label']='សំណួរ';
// Tom's own line, 2026-08-26, and "expandable" is his word: it says the grammar will grow.
$ec_lang['lpn_find_query_hint']='រួមបញ្ចូលលក្ខខណ្ឌជាមួយ AND, OR និង ()';
// The two joining words. They are TRANSLATED, like every other word in the query line -- but the
// English spellings are accepted in every language as well, so a query pasted from a colleague or
// from our documentation still runs.
$ec_lang['lpn_find_q_and']='និង';
$ec_lang['lpn_find_q_or']='ឬ';
// When the typed query says more than three pull-downs can say, the pull-downs LEAVE rather than
// stand there describing a search that is not the one about to run.
$ec_lang['lpn_find_q_aside']='ប្រដាប់ត្រួតត្រាមិនអាចបង្ហាញសំណួរខាងក្រោមបានទេ ដូច្នេះពួកវាត្រូវបានលាក់។';
$ec_lang['lpn_find_q_restore']='ប្រើប្រដាប់ត្រួតត្រាវិញ';
$ec_lang['lpn_replace_q_bad']='សំណួរនេះមិនអាចយល់បានទេ ដូច្នេះគ្មានអ្វីអាចផ្លាស់ប្ដូរបានទេ។ សូមកែវាខាងលើសិន។';
// The parse errors. Each says what could not be understood and where, and NONE of them is followed
// by a search: a query that cannot be read searches nothing.
// {n} is a whole number; {w} is the word the reader typed; {list} is a comma-separated list of the
// words that would have worked.
$ec_lang['lpn_find_q_err_pos']='(នៅតួអក្សរ {n})';
$ec_lang['lpn_find_q_err_empty']='សំណួរនេះទទេ ដូច្នេះគ្មានអ្វីនឹងត្រូវបានស្វែងរកទេ។';
$ec_lang['lpn_find_q_err_scope']='គ្មានអ្វីមានឈ្មោះ {w} ត្រូវស្វែងរកទេ។ សូមសាកល្បងមួយក្នុងចំណោម៖ {list}';
$ec_lang['lpn_find_q_err_dot']='ដាក់ចំណុចរវាងអ្វីត្រូវស្វែងរក និងលក្ខណៈសម្បត្តិរបស់វា ដូចជា Junction.ID';
$ec_lang['lpn_find_q_err_prop']='មិនមែនជាលក្ខណៈសម្បត្តិរបស់ {scope} ទេ៖ {w}។ សូមសាកល្បងមួយក្នុងចំណោម៖ {list}';
$ec_lang['lpn_find_q_err_op']='មិនមែនជាលក្ខខណ្ឌសម្រាប់ {prop} ទេ៖ {w}។ សូមសាកល្បងមួយក្នុងចំណោម៖ {list}';
$ec_lang['lpn_find_q_err_value']='លក្ខខណ្ឌនេះត្រូវការតម្លៃមួយបន្ទាប់ពីវា៖ {op}';
$ec_lang['lpn_find_q_err_quote']='ដាក់សញ្ញាសម្រង់ជុំវិញតម្លៃអត្ថបទ៖ {w} មិនមែនជាលេខទេ។';
$ec_lang['lpn_find_q_err_quote_end']='អត្ថបទដែលមានសញ្ញាសម្រង់នេះគ្មានសញ្ញាសម្រង់បិទទេ។';
$ec_lang['lpn_find_q_err_close']='វង់ក្រចក ( នេះត្រូវបានបើក ប៉ុន្តែមិនដែលបិទទេ។';
$ec_lang['lpn_find_q_err_open']='វង់ក្រចក ) នេះមិនបានបិទអ្វីទេ។';
$ec_lang['lpn_find_q_err_end']='គ្មានអ្វីត្រូវរំពឹងទុកបន្ទាប់ពីនេះទេ។ ភ្ជាប់ការស្វែងរកពីរដោយ {and} ឬ {or}។';
// Replace (Task 389): the same search, plus a write. It sits inside the Find panel, so the heading
// says what the section does to the list above it rather than naming a second tool. "Assets" is the
// word this page already uses for its nodes and pipes.
$ec_lang['lpn_replace_title']='ប្ដូរអ្វីដែលបានរកឃើញ';
$ec_lang['lpn_replace_prop']='លក្ខណៈសម្បត្តិត្រូវប្ដូរ';
$ec_lang['lpn_replace_value']='តម្លៃថ្មី';
$ec_lang['lpn_replace_source']='ប្រភពតម្លៃថ្មី';
$ec_lang['lpn_replace_asked']='កម្ពស់ដែលបានស្នើសុំសម្រាប់ថ្នាំង ({n})។ លទ្ធផលនឹងបង្ហាញនៅពេលទទួលបាន។';
$ec_lang['lpn_replace_btn']='ជំនួស';
// The count IS the confirmation: a bulk write reaches assets spread over a map the user is not
// looking at, so it is shown, and answered, before anything is written. {n} is a whole number.
$ec_lang['lpn_replace_preview']='ប្ដូរធាតុ ({n}) មែនទេ?';
$ec_lang['lpn_replace_apply']='ប្ដូរពួកវា';
$ec_lang['lpn_replace_done']='ធាតុដែលបានប្ដូរ៖ {n}។ សកម្មភាពនេះអាចត្រឡប់ក្រោយក្នុងជំហានតែមួយ។';
$ec_lang['lpn_replace_none']='គ្មានអ្វីនឹងផ្លាស់ប្ដូរទេ។';
$ec_lang['lpn_replace_no_value']='បញ្ចូលតម្លៃថ្មី។';
$ec_lang['lpn_replace_scope']='ជ្រើសរើសប្រភេទធាតុមួយខាងលើ។ ការជំនួសប្ដូរតម្លៃលើប្រភេទនោះតែប៉ុណ្ណោះ។';
// ---- the profile view (ROADMAP Task 409) ------------------------------------------------------
// A drawing of the ground and the hydraulic grade line along one chosen route through the network.
// {u} is a unit name, {n} a count and {len} a length; they are substituted, not concatenated, so a
// language that puts the unit somewhere else can.
$ec_lang['lpn_profile_menu']='ទម្រង់បណ្ដោយ';
$ec_lang['lpn_graphs_menu']='ក្រាប';
// **THE SYNONYMS ARE IN dev/plain-sentences.md, THE CHANNEL MEANT FOR THEM.** They
// shipped as `lpn_profile_tip_syn` / `lpn_profile_title_syn` -- ordinary $ec_lang keys with no call
// site, which nothing rendered and which a sprint would have translated into 26 languages for
// nobody to read. Sprint 459's Wave 0 found them; Tom ruled the move on 2026-08-24 ("these _syns
// are really needed. Are they simply keyed wrong? I guess 1. My mistake."), which is the written
// permission a plain sentence requires. Same text, correct channel.
$ec_lang['lpn_profile_title']='ទម្រង់បណ្ដោយតាមផ្លូវមួយ';
// Task 433 -- the path chooser. The gesture is Google Directions': click the start node, move over
// the map to see the path, click to add a stop, double-click to finish.
$ec_lang['lpn_profile_draw_start']='ចុចថ្នាំងកន្លែងផ្លូវចាប់ផ្ដើម។';
$ec_lang['lpn_profile_draw_more']='ផ្លាស់ទីលើផែនទីដើម្បីមើលផ្លូវ។ ជ្រើសរើសថ្នាំងមួយដើម្បីបន្ថែមវា។ ចុចទ្វេដងដើម្បីបញ្ចប់។ Esc បោះបង់។';
$ec_lang['lpn_profile_draw_blocked']='គ្មានផ្លូវពី {a} ទៅ {b} ទេ។ ជ្រើសរើសថ្នាំងផ្សេងទៀត។';
$ec_lang['lpn_profile_tap_start']='ប៉ះថ្នាំងកន្លែងផ្លូវចាប់ផ្ដើម។';
$ec_lang['lpn_profile_tap_more']='ប៉ះថ្នាំងមួយដើម្បីមើលផ្លូវ។ ចុចសង្កត់ឲ្យបានយូរដើម្បីបន្ថែមវា។ ប៉ះទ្វេដងដើម្បីបញ្ចប់។ ចុច ទម្រង់បណ្ដោយ ម្ដងទៀតដើម្បីលុបចោល។';
$ec_lang['lpn_profile_say_idle']='ចុច ទម្រង់បណ្ដោយ ម្ដងទៀត ដើម្បីជ្រើសរើសផ្លូវថ្មីលើផែនទី។';
$ec_lang['lpn_profile_none']='មិនទាន់មានផ្លូវនៅឡើយទេ។ ចុច ទម្រង់បណ្ដោយ ម្ដងទៀត ដើម្បីជ្រើសរើសមួយលើផែនទី។';
$ec_lang['lpn_profile_choose']='ជ្រើសរើសថ្នាំងចាប់ផ្ដើម និងថ្នាំងបញ្ចប់។';
$ec_lang['lpn_profile_no_path']='ថ្នាំងទាំងពីរនេះមិនត្រូវបានភ្ជាប់ដោយផ្លូវណាមួយទេ។';
$ec_lang['lpn_profile_no_solve']='មិនទាន់មានលទ្ធផលនៅឡើយទេ ដូច្នេះមានតែខ្សែផ្ទៃដីត្រូវបានគូរប៉ុណ្ណោះ។';
$ec_lang['lpn_profile_summary']='ថ្នាំង៖ {n}, ប្រវែង៖ {len} {u}';
$ec_lang['lpn_profile_axis_station']='ចម្ងាយតាមផ្លូវ ({u})';
$ec_lang['lpn_profile_axis_elev']='កម្ពស់ និងក្បាលទឹក ({u})';
$ec_lang['lpn_profile_ground']='ផ្ទៃដី';
$ec_lang['lpn_profile_hgl']='ខ្សែក្បាលទឹកធារាសាស្ត្រ';
// ---- Task 509: the two operations the control column took with it ----------------------------
// Task 506 removed the From/To pull-downs and the waypoint chips, and with them the only way to
// change ONE end of a path or take ONE node off it. They come back in an overlay box over the map,
// reached by this button, so the panel stays one line and the map keeps its full width. The four
// keys above (`_from`, `_to`, `_through`, `_clear`) are the box's own labels again.
$ec_lang['lpn_profile_edit']='កែសម្រួល';
$ec_lang['lpn_profile_edit_tip']='ប្ដូរចុងម្ខាងនៃផ្លូវ ឬដកថ្នាំងមួយចេញពីវា ដោយមិនចាំបាច់គូរផ្លូវទាំងមូលឡើងវិញ។';
// **A POINTER/TOUCH PAIR, and the suffix is the VERB each one uses.** `_click` was `_say` until
// Tom read it (2026-08-27: *"What is '_say' supposed to mean? Don't you mean '_click'?"*). He is
// right: its twin is `_tap`, so the only thing the two names can honestly differ by is the word
// inside them, and `_say` named nothing at all.
$ec_lang['lpn_profile_edit_click']='អូសចំណុចណាមួយលើផ្លូវដើម្បីផ្លាស់ទីវា។ ចុចលើចំណុចដែលអ្នកបានបន្ថែម ដើម្បីដកវាចេញ។';
$ec_lang['lpn_profile_edit_tap']='អូសចំណុចណាមួយលើផ្លូវដើម្បីផ្លាស់ទីវា។ ប៉ះលើចំណុចដែលអ្នកបានបន្ថែម ដើម្បីដកវាចេញ។';
$ec_lang['lpn_profile_edit_nowhere']='ចំណុចនៅលើផ្លូវត្រូវតែជាថ្នាំងមួយ។ ផ្លូវនៅដដែលមិនផ្លាស់ប្ដូរទេ។';
// ---- Task 510: paths kept in the project, by name ---------------------------------------------
// A client report carries the same three or four profiles every time, so a path is worth keeping.
// {n} is a count, {name} a name the user typed and {ids} a list of node names; all substituted.
$ec_lang['lpn_profile_saved']='ផ្លូវដែលបានរក្សាទុក';
$ec_lang['lpn_profile_new']='ផ្លូវរក្សាទុកថ្មី…';
$ec_lang['lpn_profile_new_name']='ផ្លូវ {n}';
$ec_lang['lpn_profile_rename']='ប្ដូរឈ្មោះផ្លូវ…';
$ec_lang['lpn_profile_delete']='លុបផ្លូវ';
$ec_lang['lpn_profile_open']='បើកឯកសារទម្រង់បណ្ដោយ EPANET…';
$ec_lang['lpn_profile_file_done']='ទម្រង់បណ្ដោយត្រូវបានអានពីឯកសារ៖ រកឃើញថ្នាំង {used} ក្នុងចំណោម {total} នៅក្នុងបណ្ដាញនេះ។';
$ec_lang['lpn_profile_file_missing']='មានឈ្មោះក្នុងឯកសារ ប៉ុន្តែមិននៅក្នុងបណ្ដាញនេះ៖ {ids}។';
$ec_lang['lpn_profile_file_short']='ឯកសារនេះដាក់ឈ្មោះថ្នាំងតិចជាងពីរនៅក្នុងបណ្ដាញនេះ ដូច្នេះគ្មានទម្រង់បណ្ដោយត្រូវគូរទេ។';
$ec_lang['lpn_profile_prompt_name']='ឈ្មោះសម្រាប់ផ្លូវនេះ';
$ec_lang['lpn_profile_delete_confirm']='លុបផ្លូវដែលបានរក្សាទុក {name} មែនទេ? គំនូរខ្លួនវាមិនត្រូវបានផ្លាស់ប្ដូរទេ។';
$ec_lang['lpn_profile_none_saved']='មិនទាន់មានផ្លូវដែលបានរក្សាទុកនៅឡើយទេ';
$ec_lang['lpn_profile_missing']='ផ្លូវដែលបានរក្សាទុក {name} ប្រើថ្នាំងដែលមិននៅក្នុងគម្រោងនេះ៖ {ids}';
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
$ec_lang['lpn_ts_menu']='ស៊េរីពេលវេលា';
$ec_lang['lpn_ts_tip']='គូរក្រាបលទ្ធផលសម្រាប់ធាតុមួយ ឬច្រើនពេញការក្លែងធ្វើលើរយៈពេលមួយ។';
$ec_lang['lpn_ts_title']='តម្លៃតាមពេលវេលា';
$ec_lang['lpn_ts_group_nodes']='ថ្នាំង';
$ec_lang['lpn_ts_group_links']='តំណ';
$ec_lang['lpn_pgraph_none']='ធាតុនេះគ្មានលទ្ធផលក្នុងការដំណើរការបច្ចុប្បន្នទេ។';
// The Properties graph's own selector entry for a source share (Tom, 2026-09-30: "In selector, use
// 'Source share from {trace node}'"). Distinct from the shared lpn_result_source_share, which still
// labels the bare quantity everywhere else -- the Tables column, Find's property list, the Labels
// popover and the colour legend -- where naming the trace node in every heading would be clutter.
$ec_lang['lpn_pgraph_source_share_from']='ចំណែកប្រភពពី {node}';
$ec_lang['lpn_result_pump_head_tip']='ក្បាលទឹកដែលម៉ាស៊ីនបូមបន្ថែមពីចំណុចបឺតទៅចំណុចបញ្ចេញ បង្ហាញជាលេខវិជ្ជមាន។ ឧបករណ៍ដោះស្រាយ និងឯកសារ EPANET កត់ត្រាវាជាការបាត់បង់ក្បាលទឹកអវិជ្ជមាន។';
// The Full report puts every node and link in one table, where a node's Head column already sits, so a
// pump's column there says whose head it is. Elsewhere the pump's own row or tab says so, and lpn_result_pump_head is enough.
$ec_lang['lpn_report_pump_head']='ក្បាលទឹកម៉ាស៊ីនបូម';
$ec_lang['lpn_ts_add']='បន្ថែមអ្វីបានជ្រើស';
// Said out loud rather than ignored: a button that does nothing cannot be told from a broken one.
$ec_lang['lpn_ts_add_none']='រកមិនឃើញអ្វីដើម្បីបន្ថែមទេ។';
$ec_lang['lpn_ts_clear']='លុបទាំងអស់';
$ec_lang['lpn_ts_chip_tip']='ដក {id} ចេញពីក្រាប';
$ec_lang['lpn_ts_none']='មិនទាន់មានអ្វីត្រូវគូរក្រាបនៅឡើយទេ។ ជ្រើសរើសធាតុនៅលើផែនទី រួចចុចបន្ថែមអ្វីបានជ្រើស។';
// The run belongs to EPANET alone, so this is also what a page whose engine is unreachable lands
// on; the status bar says why in that case, and lpn_time_no_period covers the project that has set
// no run time at all.
$ec_lang['lpn_ts_no_frames']='មិនទាន់មានលទ្ធផលការក្លែងធ្វើលើរយៈពេលមួយនៅឡើយទេ។ ចុច ដំណើរការ ដើម្បីធ្វើការក្លែងធ្វើនេះ។';
$ec_lang['lpn_ts_summary']='ធាតុ៖ {n} ពេលវេលារាយការណ៍៖ {steps}';
$ec_lang['lpn_ts_axis_time']='ពេលវេលាកន្លងផុត';
// EPANET's Frequency Plot (Task 600): one value over every junction or every pipe, at the time the
// map shows, against the percent of them less than it. "Percent less than" is EPANET's own axis
// title. {n} and {total} are counts, {time} an elapsed time; all substituted, never concatenated.
// The Junctions/Pipes choice reuses lpn_pane_tab_junctions and lpn_pane_tab_pipes.
$ec_lang['lpn_freq_menu']='ប្រេកង់';
$ec_lang['lpn_freq_tip']='ការចែកចាយប្រេកង់សម្រាប់លក្ខណៈមួយ';
$ec_lang['lpn_freq_title']='ការចែកចាយតម្លៃ';
$ec_lang['lpn_freq_none']='មិនទាន់មានលទ្ធផលសម្រាប់តម្លៃនេះនៅឡើយទេ ដូច្នេះគ្មានអ្វីត្រូវគូរទេ។';
$ec_lang['lpn_freq_summary']='បានគូរ៖ {n} នៃ {total}';
$ec_lang['lpn_freq_summary_time']='បានគូរ៖ {n} នៃ {total} នៅ {time}';
$ec_lang['lpn_freq_axis_percent']='ភាគរយតិចជាង';
// EPANET's Contour Plot (Task 600), drawn as a layer under the map rather than in a window of its
// own, from the pipes outward. {n} and {p} are counts, {k} and {i} numbers, {u} a unit symbol, {m} a
// distance in metres; all substituted. lpn_contour_buffer_unit follows the Buffer number box.
// lpn_contour_consent_1..4 are the terrain question's four paragraphs, reworded for what the contour
// plot sends: tile numbers for the network's area, not each node's latitude and longitude.
$ec_lang['lpn_contour_menu']='បន្ទាត់ស្មើតម្លៃ';
$ec_lang['lpn_contour_tip']='បង្ហាញផែនទីបន្ទាត់ស្មើតម្លៃលើផែនទី៖ ពណ៌របស់ថ្នាំងលាតសន្ធឹងតាមបណ្ដោយ និងនៅជាប់នឹងបំពង់ ជាមួយបន្ទាត់ស្មើតម្លៃដែលមានស្លាក។ បើកប្រអប់មួយដើម្បីកែតម្រូវ ឬបិទវា។';
$ec_lang['lpn_contour_plot']='បន្ទាត់ស្មើតម្លៃ៖ ផ្ទាំងគ្រោង';
$ec_lang['lpn_contour_show']='បង្ហាញផ្ទាំងគ្រោង';
$ec_lang['lpn_contour_fill']='ការបំពេញពណ៌';
$ec_lang['lpn_contour_fill_tip']='រលូន លាយពណ៌ពីថ្នាក់មួយទៅថ្នាក់មួយទៀត។ ជាក្រុម បំពេញពណ៌ថ្នាក់នីមួយៗនៃកូនសោពណ៌ឲ្យស្មើគ្នា។';
$ec_lang['lpn_contour_fill_smooth']='រលូន';
$ec_lang['lpn_contour_fill_bands']='ជាក្រុម';
$ec_lang['lpn_contour_opacity']='ភាពស្រអាប់នៃការបំពេញ';
$ec_lang['lpn_contour_lines']='បន្ទាត់ស្មើតម្លៃ';
$ec_lang['lpn_contour_interval']='ចន្លោះ';
$ec_lang['lpn_contour_buffer']='ចម្ងាយជុំវិញ (× ប្រវែងបំពង់មធ្យម)';
$ec_lang['lpn_contour_buffer_unit']='× ប្រវែងបំពង់មធ្យម';
$ec_lang['lpn_contour_buffer_tip']='ចម្ងាយដែលពណ៌លាតសន្ធឹងចេញពីបំពង់នីមួយៗ ជាច្រើនដងនៃប្រវែងបំពង់មធ្យម។ វាស្រពិចស្រពោលបន្តិចម្ដងៗនៅផ្នែកខាងក្រៅ។';
$ec_lang['lpn_contour_few']='ថ្នាំងតិចពេកមិនអាចធ្វើបន្ទាត់ស្មើតម្លៃបានទេ។';
$ec_lang['lpn_contour_support']='ផែនទីបន្ទាត់ស្មើតម្លៃ៖ ថ្នាំង {n} ត្រូវបានគណនាចន្លោះតាមបណ្ដោយបំពង់ {p} និងរហូតដល់ {k} ដងនៃប្រវែងបំពង់មធ្យមនៅជាប់នឹងវា។ គ្មានពណ៌កាត់តាមម៉ាស៊ីនបូម វ៉ាល់ ឬតំណដែលបានបិទទេ។';
$ec_lang['lpn_contour_support_lines']='បន្ទាត់ស្មើតម្លៃរៀងរាល់ {i} {u}។';
$ec_lang['lpn_contour_too_many']='មានបន្ទាត់ស្មើតម្លៃច្រើនពេកនៅចន្លោះនេះ សូមបង្កើនចន្លោះដើម្បីគូរវា។';
$ec_lang['lpn_contour_dem']='ដីរវាងថ្នាំងពី Mapbox DEM';
$ec_lang['lpn_contour_dem_tip']='រវាងថ្នាំង សម្ពាធក្លាយជាក្បាលទឹកដែលបានគណនាចន្លោះ ដកកម្ពស់ដីពី Mapbox DEM ដូច្នេះវាអាចធ្លាក់ទាបជាងសម្ពាធថ្នាំងទាបបំផុត នៅលើភ្នំដែលបណ្ដាញគ្មានថ្នាំង។ សូមចាត់ទុកដីជាផែនទីបន្ទាត់ស្មើតម្លៃ មិនមែនជាការស្ទង់វាស់ទេ។';
$ec_lang['lpn_contour_support_dem']='រវាងថ្នាំង សម្ពាធគឺជាក្បាលទឹកដែលបានគណនាចន្លោះ ដកកម្ពស់ដីពី Mapbox DEM ដែលយកគំរូប្រហែលរៀងរាល់ {m} ម៉ែត្រ។';
$ec_lang['lpn_contour_dem_failed']='មិនអាចអានដីពី Mapbox DEM បានទេ ដូច្នេះសម្ពាធត្រូវបានគណនាចន្លោះរវាងថ្នាំងតែប៉ុណ្ណោះ។';
$ec_lang['lpn_contour_consent_1']='ការគូរសម្ពាធលើដី ផ្ញើតំបន់ដែលបណ្ដាញរបស់អ្នកគ្របដណ្ដប់ ជាលេខក្រឡាផែនទី Mapbox ទៅ api.mapbox.com ដើម្បីអានកម្ពស់ដីនៅទីនោះ។';
$ec_lang['lpn_contour_consent_2']='នេះជាសំណួរខុសពីរូបភាពផែនទីនៅពីក្រោយគម្រោងរបស់អ្នក។ រូបភាពទាំងនោះគ្រាន់តែប្រាប់ថាអ្នកកំពុងមើលកន្លែងណា។ ក្រឡាទាំងនេះប្រាប់ថាបណ្ដាញរបស់អ្នកនៅឯណា។ Mapbox នឹងទទួលបានលេខក្រឡាទាំងនោះ និងអាសយដ្ឋាន IP របស់អ្នក។ យើងមិនផ្ញើអ្វីផ្សេងទៀតឡើយ៖ គ្មានឈ្មោះ គ្មានបំពង់ គ្មានគម្រោង។ យើងមិនរក្សាកំណត់ត្រាអំពីរឿងនេះទេ ហើយគ្មានអ្វីត្រូវបានរក្សាទុកនៅលើឧបករណ៍នេះ លើកលែងតែចម្លើយរបស់អ្នកចំពោះសំណួរនេះ។';
$ec_lang['lpn_contour_consent_3']='តើយើងអាចផ្ញើលេខក្រឡានៃតំបន់បណ្ដាញរបស់អ្នកទៅ Mapbox បានទេ?';
$ec_lang['lpn_contour_consent_4']='ប្រសិនបើអ្នកឆ្លើយថាទេ អ្វីៗផ្សេងទៀតនៅលើទំព័រនេះនៅតែដំណើរការដូចឥឡូវនេះ ហើយផែនទីបន្ទាត់ស្មើតម្លៃត្រូវបានគូរចន្លោះរវាងថ្នាំងតែប៉ុណ្ណោះ។ យើងចងចាំចម្លើយថាបាន ដើម្បីកុំឲ្យសួរម្ដងទៀត។ ចម្លើយថាទេ មិនត្រូវបានរក្សាទុកទាល់តែសោះ។';
// EPANET's System Flow plot (Task 600). "System flow" is its Graph Selection name, "System flow
// balance" its window title, "Produced" and "Consumed" its series. The definition is its own code
// (Fgraph.pas GetSysFlow): junction and reservoir demands only, split by sign; tanks in neither.
// The axis reuses lpn_result_flow and lpn_ts_axis_time.
$ec_lang['lpn_sysflow_menu']='តុល្យភាពលំហូរ';
$ec_lang['lpn_sysflow_tip']='គូរក្រាបលំហូរសរុបដែលផលិត និងលំហូរសរុបដែលប្រើប្រាស់ ទល់នឹងពេលវេលា ពេញការក្លែងធ្វើរយៈពេលបន្ត។ ធុងទឹកមិនស្ថិតក្នុងផលបូកណាមួយទេ ដូច្នេះកន្លែងណាដែលបន្ទាត់ទាំងពីរបែកគ្នា ធុងទឹកកំពុងបំពេញ ឬបង្ហូរចេញ។';
$ec_lang['lpn_sysflow_title']='តុល្យភាពលំហូរ';
$ec_lang['lpn_sysflow_produced']='ផលិត';
$ec_lang['lpn_sysflow_produced_tip']='លំហូរសរុបចូលបណ្ដាញពីអាងស្តុក និងពីតម្រូវការអវិជ្ជមាន។';
$ec_lang['lpn_sysflow_consumed']='ប្រើប្រាស់';
$ec_lang['lpn_sysflow_consumed_tip']='ផលបូកនៃតម្រូវការវិជ្ជមានទាំងអស់៖ ទឹកដែលដកចេញពីបណ្ដាញនៅថ្នាំង និងលំហូរណាមួយចូលអាងស្តុក។';
$ec_lang['lpn_view_units']='ខ្នាតវាស់';
// Offered only when more than one file has unsaved changes, which is the only time it beats Save.
$ec_lang['lpn_file_saveall']='រក្សាទុកទាំងអស់';
// {n} is a whole number. Assigned at creation as a real, renameable name -- and it is the LOWEST
// number not currently in use, so closing Project 2 makes the next new project Project 2 again. A
// counter that only ever went up would reach "Project 47" in an afternoon and read as a fault.
$ec_lang['lpn_project_numbered']='គម្រោង{n}';
$ec_lang['lpn_project_copy_suffix']='(ច្បាប់ចម្លង)';
$ec_lang['lpn_project_rename']='ប្ដូរឈ្មោះ';
// The File menu. "New" is the same act as the + tab, deliberately: one function, two doors.
$ec_lang['lpn_file_new']='គម្រោងថ្មី…';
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
$ec_lang['lpn_new_coordsys']='ប្រព័ន្ធកូអរដោនេ';
$ec_lang['lpn_new_coordsys_tip']='ជ្រើសរើសប្រព័ន្ធកូអរដោនេនៃបណ្ដាញរបស់អ្នក។ មធ្យោបាយតែមួយគត់ដើម្បីប្ដូរជម្រើសនេះគឺដោយ “ឯកសារ, បម្លែងជា…” ទៅគម្រោងថ្មី ហើយការបម្លែងនោះប្រហាក់ប្រហែល។';
// **DELETED 2026-09-25: lpn_new_coordsys_geo / lpn_new_coordsys_geo_tip.** Don't expose the word
// "projection" (dev/session-handoff.md RULINGS); once reworded, both were the identical string
// lpn_convas_epsg / lpn_convas_epsg_tip already carries, so the radio reuses those keys rather than
// keeping a second copy that could drift from Convert as's own wording of the same thing.
$ec_lang['lpn_new_coordsys_local']='មូលដ្ឋាន, គំនូសតាង ឬផ្ទាល់ខ្លួន';
$ec_lang['lpn_new_coordsys_local_tip']='មិនមានប្រព័ន្ធតម្រៀបភូមិសាស្ត្រទេ។ ភ្ជាប់រូបភាពផ្ទៃខាងក្រោយផ្ទាល់ខ្លួនរបស់អ្នក ឬគ្មានទាល់តែសោះ។';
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
$ec_lang['lpn_crs_view']='ត្រងតាមទិដ្ឋភាពផែនទី';
$ec_lang['lpn_crs_view_tip']='ផ្ដល់ជូនតែប្រព័ន្ធកូអរដោនេដែលគ្របដណ្ដប់កន្លែងដែលផែនទីបង្ហាញ។ ដោះធីកដើម្បីមើលបញ្ជីទាំងមូល។';
$ec_lang['lpn_crs_place']='ស្វែងរកឈ្មោះកន្លែង';
$ec_lang['lpn_crs_place_tip']='ការស្វែងរកត្រូវបានផ្ញើទៅសេវាឈ្មោះកន្លែងរបស់ OpenStreetMap ហើយការអនុញ្ញាតត្រូវបានស្នើសុំលើកទីមួយ។ គម្រោងភូមិសាស្ត្រថ្មីក៏ចាប់ផ្ដើមនៅកន្លែងដែលរកឃើញនៅទីនេះដែរ។';
$ec_lang['lpn_crs_search']='ស្វែងរក';
$ec_lang['lpn_crs_name']='តម្រងឈ្មោះប្រព័ន្ធកូអរដោនេ';
$ec_lang['lpn_crs_name_tip']='អត្ថបទដែលត្រងបញ្ជី៖ បង្ហាញតែប្រព័ន្ធកូអរដោនេដែលឈ្មោះ ឬលេខកូដ EPSG របស់វាមានអត្ថបទនេះ។';
$ec_lang['lpn_crs_list_tip']='ប្រព័ន្ធកូអរដោនេដែលឆ្លងកាត់តម្រងខាងលើ។ ជ្រើសរើសមួយ រួចចុច យល់ព្រម។';
// Said rather than left blank: a filter that is on and filtering nothing looks broken.
$ec_lang['lpn_crs_noview']='មិនទាន់មានកន្លែងណាមួយត្រូវបានស្វែងរកនៅឡើយទេ ដូច្នេះបញ្ជីទាំងមូលត្រូវបានផ្ដល់ជូន។ ស្វែងរកកន្លែងមួយខាងលើ ឬពង្រីកផែនទីដើម្បីបង្រួមបញ្ជី។';
$ec_lang['lpn_crs_count']='ប្រព័ន្ធកូអរដោនេ {n} ក្នុងចំណោម {total} ត្រូវបានរាយ។';
// The same count when the list is filtered by the whole network's extent (File, Convert as, Tom
// 2026-09-26: "should automatically filter EPSG CRSes for the displayed area or network extents"),
// so the reader knows why the list is short. The Filter by map view box above still shows them all.
$ec_lang['lpn_crs_count_network']='{n} នៃប្រព័ន្ធកូអរដោនេ {total} គ្របដណ្ដប់លើបណ្ដាញនេះ។';
// Shown beside a coordinate system in the chooser, and beside the chosen one in the New project box,
// when this page has no transform for it. Short on purpose: it sits at the end of a register name
// that can already run to 50 characters.
$ec_lang['lpn_crs_unplaceable_mark']='(គ្មានផែនទី)';
// Shown beside WGS 84 (EPSG:4326) in the chooser only (Task 775), never on the status strip.
$ec_lang['lpn_crs_suggested_mark']='(ដែលបានស្នើ)';
// The same fact in a sentence: when such a project is created, and when Go to or place name search
// is used on one. File, Convert as says it in its own words (lpn_convas_no_transform).
$ec_lang['lpn_crs_unplaceable']='{crs} គឺជាមួយក្នុងចំណោមប្រព័ន្ធកូអរដោនេមួយចំនួនតូចដែលរាយក្នុងបញ្ជី ដោយគ្មានព័ត៌មានប្រែក្លាយដែលអាចប្រើបាន។ នេះមានន័យថា ផែនទីពិភពលោក ការស្វែងរកឈ្មោះកន្លែង និងកម្ពស់ DEM មិនដំណើរការទេ។ កូអរដោនេរបស់អ្នកមិនរងផលប៉ះពាល់ទេ។';
// What the status strip says when a project has no projection at all. The local grid is a plane the
// user declared the meaning of, and it sits nowhere on the Earth.
// **AND WHAT IT SAYS WHEN THE WORLD MAP IS ATTACHED BUT NAMES NO COORDINATE SYSTEM** (Tom,
// 2026-09-17). The custom georeference wizard defines a coordinate system of its own -- an anchor
// point, a scale and a turn -- and no register has a name or a number for it, so the strip says
// that it has one and that it is nobody's. Lower case: it is not a proper name.
$ec_lang['lpn_crs_unnamed']='គ្មានឈ្មោះ';
$ec_lang['lpn_crs_none']='មិនមានប្រព័ន្ធតម្រៀបភូមិសាស្ត្រ';
// **THE ONE PLACE THIS PAGE NAMES A lat/lon PROJECT'S COORDINATE SYSTEM** (R-218/2026-09-25: Tom
// asked for WGS 84 (EPSG:4326) as an ordinary catalogue entry, so this now reads that entry
// (`crsDisplayName()` in js/looped-network.js) instead of carrying its own wording -- the register's
// own name for 4326 already says what R-218 needed said, and a second string that could drift from
// the catalogue's is one this page no longer needs.
// Edited by TGH 2026-09-07
// Task 584: the page-wide rule stated where it is decided. A new project gets the hard-coded
// defaults; a preference is a template FILE rather than an invisible saved setting.
// Edited by TGH 2026-09-07
$ec_lang['lpn_new_units_tip']='ខ្នាត និងការកំណត់ផ្សេងទៀតត្រូវបានរក្សាទុកជាមួយគម្រោងនីមួយៗ ដូច្នេះជម្រើសនេះអនុវត្តចំពោះគម្រោងនេះប៉ុណ្ណោះ ហើយមិនត្រូវបានរក្សាទុកជាការកំណត់កម្មវិធីរុករកទេ។ ដើម្បីប្រើចំណូលចិត្តឡើងវិញ សូមរក្សាទុកគម្រោងទទេជាគំរូ ហើយចាប់ផ្ដើមគម្រោងថ្មីនីមួយៗពីវា។';
// A worked example rather than an instruction, in the placeholder where an instruction would be
// read as the answer. Petaluma is the example js/lpn-search.js already uses.
$ec_lang['lpn_new_place_hint']='សៀមរាប, កម្ពុជា';
// The button that does the thing. "Create", not "OK": a dialog's OK says nothing about what is
// about to happen, and this one makes a project.
$ec_lang['lpn_new_create']='បង្កើត';
$ec_lang['lpn_file_open']='បើក…';
$ec_lang['lpn_file_save']='រក្សាទុក';
$ec_lang['lpn_file_saveas']='រក្សាទុកជា…';
$ec_lang['lpn_file_revert']='ត្រឡប់មកវិញ';
// Recent files (Task 258). "Files", not "projects": a project you closed was discarded, but the file
// it was saved to is still on the disk, and that is what this list reopens.
$ec_lang['lpn_file_recent']='ឯកសារថ្មីៗ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_recent_denied']='សិទ្ធិបើកឯកសារនោះមិនត្រូវបានផ្ដល់ឲ្យទេ ដូច្នេះវាមិនត្រូវបានបើកទេ។';
$ec_lang['lpn_recent_gone']='មិនអាចបើក {file} បានទេ។ វាប្រហែលជាត្រូវបានផ្លាស់ទី ប្ដូរឈ្មោះ ឬលុប ដូច្នេះវាត្រូវបានដកចេញពីបញ្ជីឯកសារថ្មីៗ។';
// The tab strip. These are titles on small controls, so each has to stand alone with no sentence
// around it.
$ec_lang['lpn_tab_new']='គម្រោងថ្មី';
$ec_lang['lpn_tab_all']='គម្រោងទាំងអស់';
$ec_lang['lpn_tab_menu']='ម៉ឺនុយគម្រោង';
$ec_lang['lpn_tab_duplicate']='ចម្លង';
$ec_lang['lpn_tab_move_left']='ផ្លាស់ទីទៅឆ្វេង';
$ec_lang['lpn_tab_move_right']='ផ្លាស់ទីទៅស្ដាំ';
$ec_lang['lpn_tab_unsaved']='មិនទាន់រក្សាទុកទៅឯកសារ';
$ec_lang['lpn_import_bad_file']='ឯកសារនោះមិនអាចអានជាគម្រោងដែលរក្សាទុកពីទំព័រនេះបានទេ។';
$ec_lang['lpn_import_no_room']='ទំហំផ្ទុករបស់កម្មវិធីរុករកមិនគ្រប់គ្រាន់ដើម្បីបន្ថែមគម្រោងនេះទេ។ សូមលុបគម្រោងដែលអ្នកលែងត្រូវការ រួចសាកល្បងម្ដងទៀត។';
// ---- EPANET .inp import (ROADMAP Task 196) ----
// The import REPORTS every difference between the file and what this page can hold, so each
// lpn_inp_drop_* key is one whole sentence naming one thing that changed and why. They are joined
// to a list of asset IDs at render time and to nothing else -- no key here is a fragment of
// another sentence, and none may become one.
// {file} is a file name; {nodes}, {links} and {units} are numbers and a unit name. Word order is
// the translator's to choose.
$ec_lang['lpn_dialog_ok']='យល់ព្រម';
// **TASK 718** (Tom, 2026-09-25: *"We have three import items. It's probably time for an Import
// sub-menu."*). The three rows -- surveyed points, an EPANET file, and libraries -- now open as a
// fly-out off one row, the same submenu idiom Help > Toolbar already uses. Each row keeps its
// own existing key and tip; only this one row is new.
$ec_lang['lpn_file_import_menu']='នាំចូល…';
$ec_lang['lpn_file_import_inp']='ឯកសារ EPANET…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_import_inp_tip']='បង្កើតគម្រោងថ្មីពីឯកសារ EPANET ឬនៅពេលគម្រោងមួយបើក ធ្វើបច្ចុប្បន្នភាពវាពីឯកសារ។ ឯកសារគឺជាទ្រង់ទ្រាយនាំចេញ .inp (ពេញចិត្ត) ឬទ្រង់ទ្រាយដើម .net (ជម្រើសចុងក្រោយ)។ ដើម្បីបើកគំរូ EPANET-MSX ផងដែរ សូមជ្រើសរើសឯកសារ .msx របស់វាក្នុងពេលតែមួយ។';
// The other direction (Task 281). A DOWNLOAD, so the word is Export rather than Save: this page
// keeps no handle on an `.inp` and never writes back to one.
// File > Export is a submenu (Tom, 2026-10-06), so its rows drop the verb the heading carries. The
// two keys above are what the rows were called before it.
$ec_lang['lpn_file_export_menu']='នាំចេញ…';
$ec_lang['lpn_file_export_item_inp']='ឯកសារ EPANET…';
$ec_lang['lpn_file_export_item_geojson']='ឯកសារ GeoJSON…';
$ec_lang['lpn_file_export_item_ods']='ឯកសារ ODS…';
$ec_lang['lpn_file_export_item_xlsx']='ឯកសារ XLSX…';
$ec_lang['lpn_file_export_item_csv']='ឯកសារ CSV…';
$ec_lang['lpn_file_export_tables_tip']='ទាញយកតារាងដូចផ្ទាំងតារាងបង្ហាញ ក្នុងសៀវភៅការងារតែមួយ ដែលមានសន្លឹកមួយសម្រាប់តារាងនីមួយៗ (និងសម្រាប់សេណារីយ៉ូនីមួយៗដែលអ្នកជ្រើស) បូកសន្លឹកមួយសម្រាប់បណ្ណាល័យនីមួយៗដែលមានធាតុ៖ លំនាំ ខ្សែកោង ប្រភេទបំពង់ គ្រឿងបំពង់ ច្បាប់ត្រួតពិនិត្យ និងក្បួន។ លទ្ធផលត្រូវបានរួមបញ្ចូលសម្រាប់សេណារីយ៉ូដែលបានគណនាចុងក្រោយតែប៉ុណ្ណោះ។';
$ec_lang['lpn_file_export_csv_tip']='ទាញយកតារាងមួយដូចផ្ទាំងតារាងបង្ហាញ។ តារាងមួយមកជាឯកសារ CSV តែមួយ ដោយគ្មានបណ្ណាល័យ។ តារាង ឬសេណារីយ៉ូច្រើនមកជាឯកសារ zip មួយនៃឯកសារ CSV ជាមួយឯកសារមួយសម្រាប់បណ្ណាល័យនីមួយៗដែលមានធាតុ។ លទ្ធផលត្រូវបានរួមបញ្ចូលសម្រាប់សេណារីយ៉ូដែលបានគណនាចុងក្រោយតែប៉ុណ្ណោះ។';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_export_inp_tip']='ទាញយកបណ្ដាញនេះជាឯកសារ EPANET .inp (ក្នុងឯកសារ zip ជាមួយរូបភាពរបស់វា ប្រសិនបើមាន)។ អ្វីៗដែលទម្រង់ .inp មិនអាចផ្ទុកបាន ត្រូវបានរាយនៅពេលក្រោយ។';
$ec_lang['lpn_status_inp_exported']='បាននាំចេញ {file}។';
$ec_lang['lpn_status_inp_exported_picture']='បាននាំចេញ {zip} ដែលផ្ទុកឯកសារ EPANET {file} រូបភាពផ្ទៃខាងក្រោយរបស់វា {picture} និងឯកសារកូអរដោនេផែនទី {world}។ ស្រង់ចេញទាំងបីទៅក្នុងថតតែមួយ រួចបើក .inp នៅទីនោះក្នុង EPANET ហើយរូបភាពនឹងមកជាមួយ។';
$ec_lang['lpn_status_inp_exported_no_picture']='បាននាំចេញ {file}។ មិនអាចរក្សាទុករូបភាពផ្ទៃខាងក្រោយបានទេ ដូច្នេះ .inp មិនដាក់ឈ្មោះរូបភាពណាមួយទេ។ ក្នុង EPANET សូមបន្ថែមវាដោយ View > Backdrop > Load។';
// {n} is a whole number. Said plainly rather than hidden: a file that quietly loses a pump curve is
// the failure this whole feature exists to prevent.
$ec_lang['lpn_inp_export_flat_customers_inactive']='អតិថិជន {n} ក្នុងចំណោមទាំងនេះត្រូវបានកំណត់ទៅថ្នាំងមួយដែលមិនសកម្មក្នុងសេណារីយ៉ូនេះ ដូច្នេះតម្រូវការរបស់ពួកគេមិនស្ថិតក្នុងឯកសារទេ។';
$ec_lang['lpn_inp_export_flat_inactive_controls']='ច្បាប់ត្រួតពិនិត្យ និងក្បួនទាំងនេះសំដៅទៅធាតុមួយដែលមិនសកម្មក្នុងសេណារីយ៉ូនេះ ដូច្នេះវាមិនស្ថិតក្នុងឯកសារទេ៖ {ids}';
$ec_lang['lpn_inp_export_differences']='{n} រឿងដែលទម្រង់ .inp មិនអាចផ្ទុកបាន។';
$ec_lang['lpn_inp_export_difference_one']='រឿងមួយដែលទម្រង់ .inp មិនអាចផ្ទុកបាន។';
$ec_lang['lpn_inp_export_refused']='គម្រោងនេះមិនអាចសរសេរជាឯកសារ EPANET បានទេ៖ {detail}';
// Task 772: File > Export DXF file. The model's data for AutoCAD and other CAD programs.
$ec_lang['lpn_file_export_item_dxf']='ឯកសារ DXF…';
$ec_lang['lpn_file_export_dxf_tip']='ទាញយកបណ្ដាញនេះសម្រាប់ AutoCAD និងកម្មវិធី CAD ផ្សេងទៀត។ ថ្នាំងត្រូវបានសរសេរជាប្លុកសញ្ញា បំពង់ ម៉ាស៊ីនបូម និងវ៉ាល់ត្រូវបានសរសេរជា polyline ហើយធាតុនីមួយៗមានលេខសម្គាល់ និងតម្លៃលក្ខណៈសម្បត្តិរបស់វា ក្នុងខ្នាតគម្រោង ជាគុណលក្ខណៈប្លុក។';
$ec_lang['lpn_dxf_export_no_utm']='ឯកសារ DXF មិនត្រូវបានសរសេរទេ៖ បណ្ដាញនេះស្ថិតនៅក្រៅរយៈទទឹងដែល UTM គ្របដណ្ដប់ (80° S ដល់ 84° N) ហើយគំនូរត្រូវការក្រឡាចត្រង្គសំប៉ែតដើម្បីគូរលើ។';
$ec_lang['lpn_dxf_export_refused']='ឯកសារ DXF មិនត្រូវបានសរសេរទេ៖ ការបំលែងកូអរដោនេដែលវាត្រូវការមិនបានផ្ទុកទេ។ ពិនិត្យការតភ្ជាប់ ហើយព្យាយាមម្ដងទៀត។';
$ec_lang['lpn_dxf_export_failed']='ឯកសារ DXF មិនត្រូវបានសរសេរទេ៖ កំហុសក្នុងទំព័រនេះបានបញ្ឈប់វា ({error})។';
// The read-me written into the file as a block of attributes, on a layer that does not plot; the
// file writes it in capital letters. Each says what
// the coordinates are and claims no coordinate system the file does not have. {unit} is a length
// unit as written in English (ft, m), not translated; {crs} is a coordinate system name with its EPSG code.
$ec_lang['lpn_dxf_note_grid']='កូអរដោនេ៖ X និង Y របស់គម្រោងនេះ ក្នុង {unit}។ គ្មានប្រព័ន្ធកូអរដោនេត្រូវបានបញ្ជាក់ទេ។';
$ec_lang['lpn_dxf_note_crs']='កូអរដោនេ៖ {crs} ដូចដែលគម្រោងនេះបញ្ជាក់ទាំងស្រុង។';
$ec_lang['lpn_dxf_note_geo']='កូអរដោនេ៖ {crs} ក្នុងម៉ែត្រ មិនមែនរយៈទទឹង និងរយៈបណ្ដោយទេ។ រយៈទទឹង និងរយៈបណ្ដោយរបស់គម្រោងត្រូវបានបំលែងទៅក្រឡាចត្រង្គនោះ។';
$ec_lang['lpn_dxf_exported_geo']='បាននាំចេញ {file}។ កូអរដោនេរបស់វាគឺ {crs} ក្នុងម៉ែត្រ មិនមែនរយៈទទឹង និងរយៈបណ្ដោយទេ។';
// {prefix} is the layer-name prefix, C-WATR-MODL-; {example} is a whole layer name such as
// C-WATR-MODL-NODE-BASE.
$ec_lang['lpn_dxf_note_blocks']='ស្រទាប់ត្រូវបានដាក់ឈ្មោះ {prefix} កូដធាតុ សហសញ្ញា និងជម្រើសជំនួស ដូចក្នុង {example}។ ធាតុនីមួយៗជាប្លុកដែលបញ្ចូលនៅមាត្រដ្ឋាន 1 ជាមួយគុណលក្ខណៈខ្ពស់ 1 ឯកតា៖ ធ្វើមាត្រដ្ឋានប្លុកដើម្បីកំណត់កម្ពស់អក្សរ។ រាល់គុណលក្ខណៈមើលឃើញ គុណលក្ខណៈរបស់ធាតុមួយត្រូវបានជង់ក្នុងជួរឈរមួយនៅជាប់និមិត្តសញ្ញារបស់វា។';
// {n} is a whole number; {max} is 2049. Each shortened value ends in three periods (...).
$ec_lang['lpn_dxf_note_shortened']='តម្លៃដែលវែងជាងដែលឯកសារ DXF អនុញ្ញាត ({max} តួអក្សរ) ({n})។ នីមួយៗត្រូវបានកាត់ខ្លី ហើយបញ្ចប់ដោយចុចបីដង។';
// {n} is a whole number; {tag} is an attribute tag in capitals, BASE_DEMAND in English.
$ec_lang['lpn_dxf_note_categories']='ថ្នាំងដែលមានប្រភេទតម្រូវការច្រើនជាងមួយ ({n})។ គុណលក្ខណៈ {tag} របស់ពួកវាផ្ទុកផលបូកនៃតម្រូវការមូលដ្ឋានរបស់គ្រប់ប្រភេទ។';
// GeoJSON export (Task 728). The command is worded like Export EPANET file. Positions in a GeoJSON
// file are always longitude and latitude (RFC 7946), so a project with no place on the Earth is
// refused and told how to get one, never written with an invented coordinate system.
$ec_lang['lpn_file_export_geojson_tip']='ទាញយកបណ្ដាញនេះជាឯកសារ GeoJSON សម្រាប់ QGIS, ArcGIS Pro និងកម្មវិធី GIS ផ្សេងទៀត។ ថ្នាំង ធុងទឹក និងអាងស្តុកជាចំណុច ហើយបំពង់ ម៉ាស៊ីនបូម និងវ៉ាល់ជាបន្ទាត់ដែលដើរតាមចំណុចកំណត់របស់វា។ ទីតាំងជាទទឹង និងបណ្ដោយ។ លទ្ធផលត្រូវបានបញ្ចូលតែនៅពេលបណ្ដាញត្រូវបានដោះស្រាយប៉ុណ្ណោះ។';
// Workspace export and import (Tom, 2026-10-07). {file}, {n}, {r}, {u} and {version} are filled in by the page.
$ec_lang['lpn_file_export_item_workspace']='កន្លែងធ្វើការ…';
$ec_lang['lpn_file_export_workspace_tip']='ទាញយកឯកសារតូចមួយដែលផ្ទុកប្លង់នៃទំព័រនេះ៖ កន្លែងដែលផ្ទាំង ជួរឈរតារាង និងប្រអប់នៅ ទំហំរបស់ពួកវា និងអ្វីណាបើក ភ្ជាប់ ឬលាក់ បូកជម្រើសបង្ហាញនៃទំព័រនេះ ដូចជាពពុះជំនួយ និងកាតពេលដាក់ទ្រនិចណាដែលបង្ហាញ។ គម្រោង ការកំណត់គម្រោង និងខូគី (ភាសា ការយល់ព្រម ឯកតា) មិននៅក្នុងវាទេ។ ផ្ទុកវាលើអេក្រង់ ឬកម្មវិធីរុករកផ្សេងដោយ ឯកសារ, នាំចូល, កន្លែងធ្វើការ។';
$ec_lang['lpn_file_import_workspace']='កន្លែងធ្វើការ…';
$ec_lang['lpn_file_import_workspace_tip']='អនុវត្តឯកសារកន្លែងធ្វើការដែលបានរក្សាទុកដោយ ឯកសារ, នាំចេញ, កន្លែងធ្វើការ៖ ប្លង់នៃផ្ទាំង ជួរឈរតារាង និងប្រអប់ និងជម្រើសបង្ហាញនៃទំព័រនេះ ដូចជាពពុះជំនួយ និងកាតពេលដាក់ទ្រនិចណាដែលបង្ហាញ។ គម្រោង និងខូគីរបស់អ្នកមិនត្រូវបានប៉ះពាល់ទេ។';
$ec_lang['lpn_workspace_exported']='កន្លែងធ្វើការត្រូវបានរក្សាទុកទៅ {file}៖ ការកំណត់ {n}។';
$ec_lang['lpn_workspace_imported']='កន្លែងធ្វើការត្រូវបានអនុវត្តពី {file}។ ការកំណត់ដែលបានអនុវត្ត៖ {n}។ ត្រឡប់ទៅលំនាំដើម៖ {r}។';
$ec_lang['lpn_workspace_ignored']='ធាតុដែលមិនបានអើពើ ព្រោះមិនត្រូវបានទទួលស្គាល់៖ {u}។';
$ec_lang['lpn_workspace_refused_unreadable']='ឯកសារនេះមិនអាចអានជាកន្លែងធ្វើការបានទេ ដូច្នេះគ្មានអ្វីត្រូវបានផ្លាស់ប្ដូរ។';
$ec_lang['lpn_workspace_refused_format']='នេះមិនមែនជាឯកសារកន្លែងធ្វើការដែលរក្សាទុកដោយទំព័រនេះទេ ដូច្នេះគ្មានអ្វីត្រូវបានផ្លាស់ប្ដូរ។';
$ec_lang['lpn_workspace_refused_newer']='ឯកសារកន្លែងធ្វើការនេះត្រូវបានរក្សាទុកដោយកំណែថ្មីជាងនៃទំព័រនេះ (ទម្រង់ {version}) ដូច្នេះគ្មានអ្វីត្រូវបានផ្លាស់ប្ដូរ។';
$ec_lang['lpn_workspace_confirm']='ជំនួសប្លង់កន្លែងធ្វើការរបស់កម្មវិធីរុករកនេះដោយប្លង់ក្នុងឯកសារ?';
$ec_lang['lpn_workspace_refused_storage']='ទំហំផ្ទុករបស់កម្មវិធីរុករកពេញ ឬមិនមាន ដូច្នេះកន្លែងធ្វើការមិនត្រូវបានអនុវត្តទេ។';
$ec_lang['lpn_geojson_refused_local']='ឯកសារ GeoJSON ផ្ទុកតែទទឹង និងបណ្ដោយប៉ុណ្ណោះ ហើយគម្រោងនេះត្រូវបានគូរលើក្រឡាចត្រង្គមូលដ្ឋានដែលគ្មានទីតាំងលើផែនដី។ ដាក់តម្រៀបភូមិសាស្ត្រវាជាមុនសិនដោយ ផែនទី, ផែនទីពិភពលោក, ភ្ជាប់ រួចនាំចេញម្ដងទៀត។';
$ec_lang['lpn_geojson_refused_range']='ទីតាំងទាំងនេះមិនមែនជាទទឹង និងបណ្ដោយត្រឹមត្រូវទេ៖ {detail}';
$ec_lang['lpn_geojson_refused_crs']='ទំព័រនេះមិនស្គាល់ប្រព័ន្ធកូអរដោនេនៃគម្រោងនេះ ({detail}) ដូច្នេះទីតាំងរបស់វាមិនអាចបម្លែងទៅជាទទឹង និងបណ្ដោយបានទេ។ ប្រើ បម្លែងជា… ដើម្បីចម្លងគម្រោងទៅក្នុងប្រព័ន្ធដែលទំព័រនេះស្គាល់ រួចនាំចេញម្ដងទៀត។';
$ec_lang['lpn_geojson_refused_empty']='មិនទាន់មានអ្វីត្រូវនាំចេញទេ។ សូមគូរ ឬបើកបណ្ដាញជាមុនសិន។';
$ec_lang['lpn_geojson_results_in']='លទ្ធផលនៅលើអេក្រង់ត្រូវបានបញ្ចូល។';
$ec_lang['lpn_geojson_results_out']='គ្មានលទ្ធផលត្រូវបានបញ្ចូលទេ ព្រោះបណ្ដាញមិនទាន់ត្រូវបានដោះស្រាយ។';
$ec_lang['lpn_inp_bad_file']='ឯកសារនោះមិនអាចអានជាឯកសារបណ្ដាញ EPANET បានទេ។';
// EPANET has two file formats. This one is about the BINARY .net that its Windows program saves;
// the way out named here always works, so keep the instruction in the message rather than leaving
// the reader to guess.
$ec_lang['lpn_net_bad_file']='នេះមើលទៅដូចជាឯកសារ .net របស់ EPANET ប៉ុន្តែទំព័រនេះមិនអាចអានវាបានទេ។ សូមបើកវានៅក្នុង EPANET ហើយប្រើពាក្យបញ្ជាឯកសារ, នាំចេញ, បណ្ដាញ នៅទីនោះ ដើម្បីរក្សាទុកជាឯកសារ .inp រួចនាំចូលឯកសារនោះ។';
$ec_lang['lpn_inp_report_heading']='បាននាំចូល {file}';
$ec_lang['lpn_inp_report_counts']='{nodes} ថ្នាំង អាងស្តុក និងធុងទឹក, {links} បំពង់ ម៉ាស៊ីនបូម និងវ៉ាល់, គិតជា {units}។';
$ec_lang['lpn_inp_report_clean']='ទិន្នន័យទាំងអស់ក្នុងឯកសារត្រូវបាននាំចូល។ គ្មានអ្វីត្រូវបានលុបចោលទេ។';
$ec_lang['lpn_inp_report_label_anchor']='អត្ថបទត្រូវបានដាក់តាមរបៀបដែល EPANET ដាក់ពួកវា គិតចាប់ពីជ្រុងខាងលើឆ្វេងរបស់វា។';
// **R-219; Tom, 2026-09-24, answering R-190**: dropping the "These are already lat/lon" button in
// favor of typing 1 for Step 2's Ground distance field means both Import and Convert as have to say
// that door still exists. Shown for any file that lands as a plain XY drawing -- Feet, Meters, None
// or no [BACKDROP] line at all, never only "None" -- because none of those states a real coordinate
// system either. See showInpReport() in js/looped-network.js.
$ec_lang['lpn_inp_report_no_crs']='ឯកសារ EPANET មិនមានប្រព័ន្ធកូអរដោនេទេ ដូច្នេះឯកសារនេះនឹងមិនត្រូវបានតម្រៀបភូមិសាស្ត្រតាំងពីដំបូងទេ។ ដើម្បីដាក់វានៅលើផែនទីពិភពលោក សូមប្រើ ផែនទី, ផែនទីពិភពលោក… ដើម្បីបម្លែងកូអរដោនេរបស់វា សូមប្រើ ឯកសារ, បម្លែងជា…';
$ec_lang['lpn_inp_backdrop_attach']='ភ្ជាប់ {file}…';
$ec_lang['lpn_inp_backdrop_attach_tip']='ទំព័រគេហទំព័រមិនអាចបើកឯកសារដែលពាក់ព័ន្ធដោយស្វ័យប្រវត្តិបានទេ។ ជ្រើសរើសឯកសារផ្ទៃខាងក្រោយ ដើម្បីឲ្យវាត្រូវបានដាក់ដូចដែលបានបញ្ជាក់។';
$ec_lang['lpn_inp_backdrop_attached']='បានភ្ជាប់ {file} ដាក់នៅកន្លែងដែលឯកសារបញ្ជាក់ថាវាស្ថិតនៅ។';
$ec_lang['lpn_inp_backdrop_attached_other']='បានភ្ជាប់ {picked} ដាក់នៅកន្លែងដែលឯកសារបញ្ជាក់ថាវាស្ថិតនៅ។ ឯកសារនេះដាក់ឈ្មោះ {file} ដែលជាឈ្មោះផ្សេង។';
$ec_lang['lpn_inp_report_lead']='ទំព័រនេះមិនប្រើគ្រប់លក្ខណៈពិសេសរបស់ EPANET ទេ ប៉ុន្តែគ្មានទិន្នន័យក្នុងឯកសារត្រូវបានបោះបង់ទេ។ បញ្ជីខាងក្រោមបង្ហាញទិន្នន័យក្នុងឯកសារដែលត្រូវបានរក្សាទុកប៉ុន្តែមិនបានប្រើ និងការផ្លាស់ប្ដូរណាមួយដែលបានធ្វើអំឡុងពេលនាំចូល៖';
$ec_lang['lpn_inp_drop_headloss']='ឯកសារនេះមិនប្រើរូបមន្ត Hazen-Williams ទេ។ ទំព័រនេះគណនា Hazen-Williams ដូច្នេះលេខភាពរដិបរដុបបំពង់ត្រូវបានរក្សាទុកដូចដែលបានសរសេរ ប៉ុន្តែលទ្ធផលនៅទីនេះនឹងមិនត្រូវនឹងលទ្ធផលក្នុង EPANET ទេ។';
$ec_lang['lpn_inp_drop_tank_curve']='ធុងទឹកទាំងនេះមិនមានជ្រុងត្រង់ទេ៖ ឯកសារផ្ដល់រូបរាងរបស់វាជាខ្សែកោងមាឌ។ ខ្សែកោងត្រូវបានរក្សាទុកក្នុងប្រអប់ បណ្ណាល័យ ធុងទឹកនៅតែសំដៅទៅវា ហើយការក្លែងធ្វើលើរយៈពេលមួយប្រើវាដើម្បីគណនាកម្រិតទឹកនៅពេលធុងទឹកបំពេញ និងបង្ហូរ។ ការវិភាគរយៈពេលតែមួយមិនត្រូវបានប៉ះពាល់ទេ ព្រោះផ្ទៃទឹកស្ថិតនៅកម្រិតដែលបានចែងក្នុងឯកសារ។ អង្កត់ផ្ចិតក្នុងឯកសារត្រូវបានរក្សាទុកនៅជាប់ខ្សែកោង ហើយត្រូវបានប្រើដើម្បីគូរ និងដោះស្រាយធុងទឹកដែលគ្មានខ្សែកោង។';
// Three outcomes a valve in a file can meet, one string each (Task 248 phase 2). Only the last is
// a loss; the first two are reported because the reader deserves to know what became of a valve
// their file states, not because anything was thrown away.
$ec_lang['lpn_inp_drop_tcv']='វ៉ាល់ប្រភេទការបាត់បង់ថេរ (TCV) ទាំងនេះត្រូវបាននាំចូលជាវ៉ាល់ប្រភេទការបាត់បង់ថេរ ជាមួយការបាត់បង់ដែលបានចែងក្នុងឯកសារ។';
$ec_lang['lpn_inp_drop_valve_active']='វ៉ាល់ទាំងនេះត្រួតត្រាសម្ពាធ ឬលំហូរ ហើយស្ថានភាពរបស់វាប្ដូរតាមលក្ខខណ្ឌធារាសាស្ត្រ។ ពួកវាត្រូវបាននាំចូលដោយគ្មានការបាត់បង់ទិន្នន័យ ហើយទំព័រនេះដោះស្រាយវា។';
$ec_lang['lpn_inp_drop_valve']='វ៉ាល់ទាំងនេះត្រូវបានពិពណ៌នាដោយខ្សែកោង ឬដោយការធ្លាក់សម្ពាធថេរ ដែលទំព័រនេះមិនអាចផ្ទុកបាននៅពេលនាំចូល។ ពួកវាត្រូវបាននាំចូលជាបំពង់បើក ដូច្នេះបណ្ដាញនៅតែភ្ជាប់ ប៉ុន្តែសម្ពាធ និងលំហូរមិនត្រូវបានត្រួតត្រានៅទីតាំងទាំងនោះទេ។';
$ec_lang['lpn_inp_drop_cv']='នៅក្នុង EPANET បំពង់ទាំងនេះអនុញ្ញាតលំហូរតែទិសដៅមួយ (វ៉ាល់ពិនិត្យ)។ ពួកវាត្រូវបាននាំចូលជាបំពង់ធម្មតា ដូច្នេះលំហូរអាចឆ្លងកាត់ក្នុងទិសណាក៏បានឥឡូវនេះ។';
$ec_lang['lpn_inp_drop_demands']='ថ្នាំងទាំងនេះមានតម្រូវការច្រើនជាងមួយ។ តម្រូវការត្រូវបានបូកបញ្ចូលគ្នាទៅជាតម្រូវការតែមួយដែលទំព័រនេះផ្ទុក។';
$ec_lang['lpn_inp_drop_patterns']='ទំព័រនេះមិនបានអានលំនាំតម្រូវការទេ ព្រោះម៉ូឌុលការក្លែងធ្វើលើរយៈពេលមួយមិនបានផ្ទុក។ តម្រូវការនីមួយៗគឺជាតម្លៃដែលបានចែងក្នុងឯកសារ។';
$ec_lang['lpn_inp_drop_demand_pattern']='ថ្នាំងទាំងនេះមានតម្រូវការដែលប្រែប្រួលពេញការដំណើរការ។ លំនាំរបស់វាត្រូវបាននាំចូលទាំងស្រុង ហើយតម្រូវការដែលបង្ហាញគឺតម្លៃនៅពេលវេលានៅលើនាឡិកា។';
$ec_lang['lpn_inp_drop_emitters']='ថ្នាំងទាំងនេះមានមេគុណលិចទឹក ឬកន្លែងលេច។ វាត្រូវបានរក្សាទុក និងកំពុងត្រូវបានដោះស្រាយ ហើយថ្នាំងនីមួយៗបង្ហាញវានៅក្នុងប្រអប់ មេគុណឧបករណ៍បាញ់ ក្នុងលក្ខណៈសម្បត្តិផ្ទាល់ខ្លួនរបស់វា។';
$ec_lang['lpn_inp_drop_curve_long']='ខ្សែកោងម៉ាស៊ីនបូមនេះមានចំណុចច្រើនជាងបី។ ចំណុចទាបបំផុត កណ្ដាល និងខ្ពស់បំផុតត្រូវបានរក្សាទុក ព្រោះទំព័រនេះសម្របខ្សែកោងទៅនឹងចំណុចបីជាអតិបរមា។';
$ec_lang['lpn_inp_drop_curve_missing']='ម៉ាស៊ីនបូមនេះសំដៅទៅខ្សែកោងដែលមិននៅក្នុងឯកសារ។ ម៉ាស៊ីនបូមត្រូវបាននាំចូលដោយគ្មានខ្សែកោង ដូច្នេះវាមិនបន្ថែមក្បាលទឹកទេ។';
$ec_lang['lpn_inp_drop_head_pattern']='អាងស្តុកទាំងនេះមានក្បាលទឹកដែលប្រែប្រួលពេញការដំណើរការ។ លំនាំរបស់វាត្រូវបាននាំចូលទាំងស្រុង ហើយកម្រិតទឹកដែលបង្ហាញគឺតម្លៃនៅពេលវេលានៅលើនាឡិកា។';
$ec_lang['lpn_inp_drop_pump_speed']='ម៉ាស៊ីនបូមទាំងនេះដំណើរការក្នុងល្បឿនផ្សេងពីល្បឿនដែលខ្សែកោងរបស់វាត្រូវបានវាស់ ឬប្ដូរល្បឿនពេញការដំណើរការ។ ល្បឿន និងលំនាំរបស់វាត្រូវបាននាំចូលទាំងស្រុង ហើយក្បាលទឹកដែលបង្ហាញគឺតម្លៃនៅពេលវេលានៅលើនាឡិកា។';
$ec_lang['lpn_inp_drop_setting']='បំពង់ ម៉ាស៊ីនបូម និងវ៉ាល់ទាំងនេះមានការកំណត់ដែលទំព័រនេះមិនអាចផ្ទុកបាន។ ពួកវាត្រូវបាននាំចូលជាបើក។';
$ec_lang['lpn_inp_drop_rules']='ឯកសារនេះមានច្បាប់ត្រួតពិនិត្យតាមក្បួន។ ទំព័រនេះអាន និងអនុវត្តវា។ នៅពេលគំរូត្រូវបានដំណើរការ ក្បួនត្រូវបានអនុវត្ត ដោយកម្រិតទឹក សម្ពាធ និងលំហូរនីមួយៗក្នុងនោះត្រូវបានបម្លែងទៅខ្នាតដែលគម្រោងនេះបង្ហាញ។ បើក ក្បួន ក្រោម បណ្ណាល័យ ដើម្បីមើល ឬកែសម្រួលក្បួន។ ក្បួនត្រូវបានរក្សាទុកយ៉ាងពិតប្រាកដតាមដែលបានចែងក្នុងឯកសារ ហើយសរសេរត្រឡប់វិញ ប្រសិនបើអ្នករក្សាទុកជាឯកសារ EPANET។';
$ec_lang['lpn_inp_drop_eps']='ឯកសារនេះពិពណ៌នាការក្លែងធ្វើលើរយៈពេលមួយ។ ម៉ូឌុលការក្លែងធ្វើលើរយៈពេលមួយនៃទំព័រនេះមិនបានផ្ទុកទេ ដូច្នេះមានតែលក្ខខណ្ឌចាប់ផ្ដើមប៉ុណ្ណោះដែលត្រូវបាននាំចូល។';
$ec_lang['lpn_inp_drop_quality']='ឯកសារនេះពិពណ៌នាគុណភាពទឹក៖ កំហាប់ដំបូង និងអត្រាប្រតិកម្មក្នុងបំពង់ និងធុងទឹក។ ទំព័រនេះអាន និងប្រើតម្លៃទាំងនោះ។ ជ្រើសរើសសារធាតុគីមីមួយក្រោម ការកំណត់, ការគណនា, គុណភាពទឹក រួចដំណើរការគំរូ ដើម្បីគណនាកំហាប់ពេញបណ្ដាញក្នុងអំឡុងការដំណើរការ។ បន្ទាត់ទាំងនោះត្រូវបានរក្សាទុក ហើយសរសេរត្រឡប់វិញ ប្រសិនបើអ្នករក្សាទុកជាឯកសារ EPANET។';
$ec_lang['lpn_inp_drop_sources_mixing']='ឯកសារនេះចែងកន្លែងដែលសារធាតុគីមីត្រូវបានចាក់ចូលបណ្ដាញ និងរបៀបដែលទឹកលាយក្នុងធុងទឹកនីមួយៗ។ ប្រភពនីមួយៗត្រូវបានបង្ហាញលើថ្នាំងដែលវាត្រូវបានអនុវត្ត ហើយធុងទឹកនីមួយៗបង្ហាញគំរូលាយរបស់វា។ ទាំងពីរត្រូវបានប្រើនៅពេលបណ្ដាញត្រូវបានដំណើរការលើរយៈពេលដំណើរការសរុប។';
$ec_lang['lpn_inp_drop_energy']='ឯកសារ EPANET នេះមានទិន្នន័យគំរូចំណាយថាមពលបូម។ ទំព័រនេះអាន ហើយប្រើវា។ ដំណើរការគំរូជាមួយឧបករណ៍ដោះស្រាយ EPANET រួចបើក ទឹក, របាយការណ៍, ថាមពលបូម ដើម្បីមើលថាតើម៉ាស៊ីនបូមនីមួយៗដំណើរការប៉ុន្មាន វាទាញថាមពលប៉ុន្មាន វាប្រើថាមពលប៉ុន្មាន និងវាចំណាយប៉ុន្មាន។ បន្ទាត់ទាំងនោះត្រូវបានរក្សាទុក ហើយត្រូវបានសរសេរត្រឡប់វិញ ប្រសិនបើអ្នករក្សាទុកជាឯកសារ EPANET។';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_tags']='ឯកសារនេះកំណត់ស្លាកសម្គាល់ទៅថ្នាំង បំពង់ ឬធាតុផ្សេងទៀតមួយចំនួន។ ស្លាកសម្គាល់នីមួយៗត្រូវបាននាំចូល ហើយបង្ហាញក្នុងលក្ខណៈសម្បត្តិរបស់ធាតុរបស់វា ដែលអាចមើល ឬកែសម្រួលបាន។';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_report']='ឯកសារនេះមានការកំណត់ទ្រង់ទ្រាយរបាយការណ៍របស់ EPANET។ របាយការណ៍ការដំណើរការមាននៅក្រោម របាយការណ៍, ការដំណើរការ ប៉ុន្តែវាប្រើទ្រង់ទ្រាយស្ដង់ដារ EPANET ជាជាងទ្រង់ទ្រាយដែលការកំណត់ទាំងនេះបញ្ជាក់។ បន្ទាត់ទាំងនោះត្រូវបានរក្សាទុក ហើយសរសេរត្រឡប់វិញ ប្រសិនបើអ្នករក្សាទុកជាឯកសារ EPANET។';
$ec_lang['lpn_inp_drop_sections']='ឯកសារនេះផ្ទុកផ្នែកមួយដែលទំព័រនេះមិនអានទាល់តែសោះ។ គ្មានអ្វីនៅទីនេះប្រើវាទេ។ វាត្រូវបានរក្សាទុកទាំងស្រុង ហើយត្រូវបានសរសេរត្រឡប់វិញ ប្រសិនបើអ្នករក្សាទុកជាឯកសារ EPANET។';
$ec_lang['lpn_inp_drop_comments']='បន្ទាត់មតិយោបល់ទាំងនេះក្នុងលំនាំនៃឯកសារនេះមិនត្រូវបាននាំចូលទេ ព្រោះទំព័រនេះគ្មានកន្លែងរក្សាទុកពួកវា (ឧទាហរណ៍ រវាងជួរដេកនៃលំនាំមួយ)។ លំនាំទាំងអស់ត្រូវបាននាំចូលពេញលេញ។';
$ec_lang['lpn_inp_drop_file_options']='ឯកសារនេះយោងទៅឯកសារជំនួយមួយ៖ Map ដែលផ្ទុកកូអរដោនេ ឬ Hydraulics ដែលផ្ទុកលទ្ធផលធារាសាស្ត្រដែលបានគណនារួច។ ទំព័រនេះមិនអាចបើកឯកសារទាំងពីរប្រភេទនេះទេ ដូច្នេះបន្ទាត់ទាំងនោះត្រូវបានរក្សាទុកដដែល ហើយត្រូវបានសរសេរត្រឡប់វិញ ប្រសិនបើអ្នករក្សាទុកជាឯកសារ EPANET។';
$ec_lang['lpn_inp_drop_other_options']='ឯកសារនេះចែងជម្រើសដែលទំព័រនេះមិនអានទេ។ គ្មានអ្វីនៅទីនេះប្រើវាទេ។ ពួកវាត្រូវបានរក្សាទុក ហើយត្រូវបានសរសេរត្រឡប់វិញ ប្រសិនបើអ្នករក្សាទុកជាឯកសារ EPANET។';
$ec_lang['lpn_inp_drop_net_options']='ឯកសារ .net EPANET នេះចែងការកំណត់ដែលទំព័រនេះគ្មានប្រដាប់ត្រួតត្រា ដូច្នេះតម្លៃរបស់ពួកវាត្រូវបានរាយនៅទីនេះជាជាងត្រូវបានយកមកប្រើ។ អ្វីៗផ្សេងទៀតបានចូលមកទាំងអស់។ ប្រសិនបើអ្នកត្រូវការពួកវា សូមបើកឯកសារនោះនៅក្នុង EPANET ហើយប្រើ File, Export, Network ដើម្បីរក្សាទុកជាឯកសារ .inp រួចនាំចូលឯកសារនោះវិញ។';
// Edited by TGH 2026-09-07
$ec_lang['lpn_net_emergency']='នេះជាឯកសារ .net របស់ EPANET ដែលជាទម្រង់គម្រោងដើមរបស់ EPANET។ ទម្រង់នេះគ្មានលក្ខណៈបច្ចេកទេសដែលបានផ្សព្វផ្សាយទេ។ ទំព័រនេះអានវាដោយប្រើទម្រង់ដែលបានសន្និដ្ឋានពីឯកសារគំរូ ដូច្នេះសូមប្រើវាតែនៅពេលគ្មានឯកសារ .inp ប៉ុណ្ណោះ។ ឯកសារ .inp គឺជាទម្រង់ដែលមានឯកសារពិពណ៌នា ដែលកម្មវិធីផ្សេងទៀតអាន៖ នៅក្នុង EPANET ប្រើ File, Export, Network ដើម្បីសរសេរមួយ ហើយនាំចូលឯកសារនោះជំនួសវិញនៅពេលណាដែលអាចធ្វើបាន។';
$ec_lang['lpn_inp_drop_backdrop']='ឯកសារនេះហៅឈ្មោះរូបភាពផ្ទៃខាងក្រោយមួយ ប៉ុន្តែមិនផ្ទុករូបភាពនោះខ្លួនឯងទេ។ សូមបន្ថែមវាដោយខ្លួនអ្នកតាមរយៈ ឯកសារ, រូបភាពផ្ទៃខាងក្រោយ, បន្ថែមរូបភាព។';
$ec_lang['lpn_inp_drop_dangling']='បំពង់ទាំងនេះហៅឈ្មោះថ្នាំងមួយដែលមិននៅក្នុងឯកសារ ដូច្នេះវាត្រូវបានលុបចោល។';
$ec_lang['lpn_inp_drop_units']='ខ្នាតលំហូរដែលបានដាក់ឈ្មោះក្នុងឯកសារនេះ មិនមែនជាខ្នាតដែលទំព័រនេះស្គាល់ទេ ដូច្នេះលេខទាំងអស់ត្រូវបានអានជាហ្គាឡុងក្នុងមួយនាទី។ សូមពិនិត្យតម្លៃទាំងអស់មុនពេលប្រើលទ្ធផល។';
$ec_lang['lpn_inp_drop_anchor_missing']='អត្ថបទនេះត្រូវបានភ្ជាប់ទៅថ្នាំង អាងស្តុក ឬធុងទឹកដែលមិននៅក្នុងឯកសារ។ វាត្រូវបាននាំចូលជាអត្ថបទសេរីនៅទីតាំងដែលបានចែងក្នុងឯកសារ ហើយមិនត្រូវបានភ្ជាប់ទៅធាតុណាមួយទេ។';
$ec_lang['lpn_import_notes_heading']='គម្រោងនេះត្រូវបានអានចេញពីឯកសារ EPANET។ អ្វីមួយចំនួនដែលឯកសារនោះផ្ទុក ត្រូវបានរក្សាទុក ប៉ុន្តែមិនត្រូវបានប្រើនៅលើទំព័រនេះទេ។';
// {name} is a project name; word order is the translator's to choose. Says where the user landed,
// the same way lpn_status_deleted_opened does -- an opened file becomes a NEW project here, and
// that is the part a user cannot see for themselves.
$ec_lang['lpn_status_imported']='បានបើក {name} ពីឯកសារមួយ ហើយបានបន្ថែមវាទៅកម្មវិធីរុករកនេះជាគម្រោងថ្មី។';
// Live file link (Task 195 Phase 2). Only reachable where the browser has the File System Access
// API -- Chromium today, not Firefox or Safari -- so a translator will not find these on every
// browser they test in. That is expected, not a bug.
// {file} is a file name and {name} a project name; word order is the translator's to choose.
$ec_lang['lpn_file_type_desc']='ឯកសារគម្រោង';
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
$ec_lang['lpn_file_upload_explain']='កម្មវិធីរុករកនេះមិនអាចភ្ជាប់ទៅឯកសារបានទេ ដូច្នេះការបើកឯកសារនៅទីនេះគឺជាការផ្ទុកឡើងជាក់ស្ដែង៖ គម្រោងត្រូវបានចម្លងចូលទៅកម្មវិធីរុករកនេះ ហើយមធ្យោបាយតែមួយគត់ដើម្បីរក្សាទុកការងាររបស់អ្នកត្រឡប់ទៅឯកសារវិញគឺសរសេរជាន់ពីលើឯកសារនោះដោយប្រើ ឯកសារ, រក្សាទុកជា។';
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
$ec_lang['lpn_file_saveas_tip_download']='រក្សាទុកដោយប្រើការកំណត់ទាញយករបស់កម្មវិធីរុករក។ កម្មវិធីរុករកនេះមិនអាចភ្ជាប់ទៅឯកសារបានទេ ដូច្នេះ រក្សាទុក ត្រូវបានបិទ ហើយមានតែ រក្សាទុកជា ប៉ុណ្ណោះដែលអាចប្រើបាន។ ប្រសិនបើការកំណត់កម្មវិធីរុករក "សួរកន្លែងរក្សាទុកសម្រាប់ឯកសារនីមួយៗ" បើក អាចជ្រើសរើសឯកសារដើម ហើយសរសេរជាន់ពីលើវាបាន។';
$ec_lang['lpn_status_uploaded']='ឯកសារគម្រោងត្រូវបានផ្ទុកឡើង។ គ្មានការភ្ជាប់ណាមួយអាចរក្សាបានទេ ដូច្នេះមធ្យោបាយតែមួយគត់ដើម្បីរក្សាទុកត្រឡប់ទៅវាវិញគឺដោយប្រើ ឯកសារ, រក្សាទុកជា។';
$ec_lang['lpn_status_downloaded']='បានទាញយក {file}។ កម្មវិធីរុករកនេះមិនអាចភ្ជាប់ទៅឯកសារបានទេ ដូច្នេះគម្រោងនេះនៅតែសម្គាល់ថាមិនទាន់រក្សាទុកទៅឯកសារ។';
$ec_lang['lpn_status_file_opened']='បានបើក {file}។';
$ec_lang['lpn_status_already_open']='ឯកសារនោះកំពុងបើកនៅទីនេះជា {name} រួចហើយ ដូច្នេះនេះបានប្ដូរទៅវាជាជាងបើកច្បាប់ចម្លងទីពីរ។';
$ec_lang['lpn_status_already_open_dirty']='ឯកសារនោះកំពុងបើកនៅទីនេះជា {name} រួចហើយ ជាមួយការផ្លាស់ប្ដូរដែលអ្នកមិនទាន់រក្សាទុកទៅវា។ នេះបានប្ដូរទៅវាជាជាងបើកច្បាប់ចម្លងទីពីរ។ ប្រើ ឯកសារ, ត្រឡប់មកវិញ បើអ្នកចង់បានកំណែនៅលើថាសវិញ។';
$ec_lang['lpn_status_saved']='បានរក្សាទុក {file}។';
$ec_lang['lpn_status_reverted']='បានផ្ទុក {file} ម្ដងទៀតពីថាស។';
// Nothing is written to a file except when the user asks (Task 211). Autosave to the file is gone on
// purpose: a program that writes your file behind your back takes away your right to walk away from
// a session. So these three carry the whole close/discard/revert conversation.
// {name} is a project name and {file} a file name; word order is the translator\'s to choose.
$ec_lang['lpn_close_save_confirm']='រក្សាទុកការផ្លាស់ប្ដូររបស់អ្នកទៅ {name} មុននឹងបិទវាទេ?';
// A browser project is in no file at all, so closing it really is the end of it. Said plainly rather
// than softened -- this is the one destructive act left on the page.
$ec_lang['lpn_close_browser_confirm']='{name} ត្រូវបានរក្សាទុកនៅក្នុងកម្មវិធីរុករកនេះតែប៉ុណ្ណោះ។ បើអ្នកបិទវាដោយមិនរក្សាទុកទៅឯកសារមួយ វានឹងបាត់អស់កល្បជានិច្ច។';
$ec_lang['lpn_close_discard']='បិទដោយមិនរក្សាទុក';
$ec_lang['lpn_cancel']='បោះបង់';
$ec_lang['lpn_revert_confirm']='បោះបង់ការផ្លាស់ប្ដូរដែលអ្នកបានធ្វើ ហើយផ្ទុក {file} ម្ដងទៀតពីថាសមែនទេ?';
// A file project whose page has been reloaded. Browsers do not stay connected to a file across a
// page load, so the link is gone even though we still know the name. Says what to do, not just what
// happened.
$ec_lang['lpn_file_needs_reopen']='គម្រោងនេះមកពី {file} ប៉ុន្តែការភ្ជាប់ទៅឯកសារនោះបានបាត់ទៅហើយ។ សូមជ្រើសរើសឯកសារនោះម្ដងទៀត ដើម្បីភ្ជាប់ទៅវា។';
// Says what is still safe before it says what failed: the reassurance is the part a worried user
// needs, and it is true -- the browser copy is written on every edit regardless.
$ec_lang['lpn_file_write_failed']='មិនអាចសរសេរទៅឯកសារបានទេ។ វាប្រហែលជាត្រូវបានផ្លាស់ទី ប្ដូរឈ្មោះ ឬសិទ្ធិត្រូវបានដកហូតវិញ។ ការងាររបស់អ្នកនៅតែត្រូវបានរក្សាទុកនៅក្នុងកម្មវិធីរុករកនេះ។';
$ec_lang['lpn_file_changed_elsewhere']='អ្នកប្រើប្រាស់ផ្សេងទៀតបានរក្សាទុកទៅឯកសារនេះចាប់តាំងពីអ្នកបានបើកវា ដូច្នេះការរក្សាទុកឥឡូវនេះនឹងសរសេរជាន់ពីលើការងាររបស់ពួកគេ។ ប្រើ ឯកសារ, រក្សាទុកជា ដើម្បីរក្សាការផ្លាស់ប្ដូររបស់អ្នកនៅក្នុងឯកសារផ្ទាល់ខ្លួន ឬ ឯកសារ, ត្រឡប់មកវិញ ដើម្បីបោះបង់ការផ្លាស់ប្ដូររបស់អ្នក ហើយផ្ទុកកំណែដែលបានរក្សាទុកវិញ។';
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
$ec_lang['lpn_lock_somebody']='អ្នកណាម្នាក់ផ្សេងទៀត';
// Opening a file somebody else has open is a CHOICE, not a surprise (Task 211). One question at the
// moment of opening, with both real answers on it -- the way every drawing and document program has
// always done it.
$ec_lang['lpn_lock_open_heading']='{name} កំពុងបើកឯកសារនេះ។';
$ec_lang['lpn_lock_open_readonly']='បើកបានតែអានប៉ុណ្ណោះ';
// "Create a copy", not "my own copy" (Tom, 2026-08-04): two projects cannot share one name, and
// "my own copy" quietly promises a personal one of everything -- the proliferation this page keeps
// trying not to encourage. "Create a copy" says what happens and claims nothing.
$ec_lang['lpn_lock_break']='បំបែកសោ';
// **TASK 667(b): NOBODY IS ASKED FOR A NAME UNTIL A COLLEAGUE ACTUALLY WANTS THE FILE** (Tom,
// 2026-09-17). The page used to ask the FIRST user for initials the first time they saved, for a
// name nobody would ever read unless a colleague happened to collide with them -- and on a site
// with no login and no account, that reads as a registration. So the lock is taken anonymously and
// the four sentences below are what a second user gets instead: the ages, then the answers.
// **He conceded the trade rather than denying it** -- *"Of course saving initials with the lock is
// better. But asking user A for their initials the first time they save a file is a bit startling,
// not to mention easily confused with a login or account registration."* Asking up front is the
// REJECTED ALTERNATIVE, not an improvement waiting to be proposed.
$ec_lang['lpn_lock_open_inuse']='ឯកសារនេះហាក់ដូចជាកំពុងប្រើ។';
$ec_lang['lpn_lock_open_care']='ដើម្បីជៀសវាងការបាត់បង់ទិន្នន័យ សូមជ្រើសរើសដោយប្រុងប្រយ័ត្នពីជម្រើសខាងក្រោម។';
// THREE AGES, EACH ITS OWN SENTENCE, AND EACH SAID ONLY WHERE IT IS KNOWN. A dialog that decides
// whether somebody interrupts a colleague must never carry a number it had to invent: an age the
// server has no record of is simply not stated. `lpn_lock_age_inuse` is the server's own clock;
// the other two are the holder's, reported with every heartbeat.
$ec_lang['lpn_lock_age_inuse']='វាត្រូវបានប្រើអស់រយៈពេល {x}។';
$ec_lang['lpn_lock_age_edited']='វាត្រូវបានកែសម្រួលចុងក្រោយ {x} មុន។';
$ec_lang['lpn_lock_age_saved']='វាត្រូវបានរក្សាទុកចុងក្រោយ {x} មុន។';
$ec_lang['lpn_lock_age_never_saved']='គ្មានអ្វីត្រូវបានរក្សាទុកទៅឯកសារនេះនៅឡើយទេ។';
$ec_lang['lpn_lock_age_unknown']='គ្មានកំណត់ត្រាអំពីរយៈពេលដែលវាត្រូវបានប្រើ ឬពេលដែលវាត្រូវបានរក្សាទុក ឬកែសម្រួលចុងក្រោយឡើយ។';
// Four answers now, in Tom's own order, so the prose and the button row read the same way.
// **IN THE BUTTON ROW'S OWN ORDER** (2026-09-17): Ask, Open read-only, Break lock. The prose and
// the row have to read the same way down the page, or the sentence a person is reading is about
// a different button from the one their eye has landed on. Cancel is not described, because a
// Cancel that needed a sentence would not be a Cancel.
$ec_lang['lpn_lock_open_choices_ask']='"សួរ" ប្រាប់អ្នកណាដែលកំពុងបើកឯកសារនេះថាអ្នកចង់បានវា ហើយមិនផ្លាស់ប្ដូរអ្វីផ្សេងទៀតទេ។ "បើកបានតែអាន" អនុញ្ញាតឲ្យអ្នកមើលវា និងផ្លាស់ប្ដូរអ្វីក៏ដោយ ដោយមិនអាចរក្សាទុកនៅទីនេះបានទេ។ "បំបែកការចាក់សោ" អនុញ្ញាតឲ្យអ្នករក្សាទុកជាន់ពីលើឯកសារ; ការងារដែលពួកគេមិនទាន់រក្សាទុករបស់ពួកគេមិនបាត់បង់ទេ ប៉ុន្តែពួកគេនឹងលែងអាចរក្សាទុកវានៅទីនេះទៀតហើយ ហើយនរណាម្នាក់ប្រហែលជាត្រូវបញ្ចូលគ្នាទាំងពីរដោយដៃ។';
$ec_lang['lpn_lock_ask']='សួរ';
// Asked at the one moment the name is useful. Nothing is written to this computer for it; the lock
// broker keeps it in that file's lock record for the holder to read (Tom, 2026-09-29, correcting a
// prompt that said "stored only in this browser").
$ec_lang['lpn_lock_ask_prompt']='តើយើងគួរប្រាប់ថាអ្នកណាកំពុងសួរ? ឧទាហរណ៍ បញ្ចូលអក្សរកាត់ឈ្មោះរបស់អ្នក។ វាត្រូវបានរក្សាទុកជាមួយសោនៃឯកសារនេះនៅលើម៉ាស៊ីនមេរបស់យើង សម្រាប់អ្នកណាដែលបើកវា ហើយត្រូវបានលុបក្នុងរយៈពេល 30 ថ្ងៃ។';
$ec_lang['lpn_lock_ask_sent']='យើងបានសួរអ្នកណាដែលកំពុងបើកឯកសារនេះឲ្យបិទវា។ ពួកគេនឹងឃើញវាក្នុងរយៈពេលមិនដល់មួយនាទី ប្រសិនបើទំព័ររបស់ពួកគេនៅតែបើក។ គ្មានអ្វីផ្សេងទៀតបានផ្លាស់ប្ដូរទេ ហើយឯកសារនេះនៅតែជារបស់ពួកគេរហូតដល់ពួកគេបិទវា។';
$ec_lang['lpn_lock_ask_failed']='សារបស់អ្នកមិនអាចផ្ញើបានទេ។ ប្រហែលជាគ្មាននរណាម្នាក់កំពុងបើកឯកសារនេះឥឡូវនេះទេ ឬម៉ាស៊ីនមេមិនអាចទាក់ទងបានទេ។';
// **A CANCEL THAT LEAVES NO RESIDUE IS THE DEFECT** (ROADMAP Task 704, Ida's diagnosis). Backing
// out of the locked-file dialog used to say nothing at all, so a reader who pressed Cancel by
// reflex had no way to learn what had just been offered. It says what did not happen, and why.
$ec_lang['lpn_lock_open_cancelled']='ឯកសារនោះមិនត្រូវបានបើកទេ ហើយគ្មានអ្វីនៅទីនេះផ្លាស់ប្ដូរទេ។ អ្នកណាម្នាក់ផ្សេងទៀតនៅតែកំពុងបើកវា។';
// Task 747: a file copied outside this page keeps its original's document ID, and so its lock. Asked
// whenever this browser cannot guarantee it already knows the file (Tom, 2026-09-30). {date} is when
// the ID was minted, in the visitor's own regional date-time format.
$ec_lang['lpn_copy_title']='សម្គាល់ឯកសារជាច្បាប់ចម្លងថ្មីឬ?';
$ec_lang['lpn_copy_body']='ឯកសារនេះប្រាប់ថាវាត្រូវបានបង្កើតនៅ {date} ហើយកម្មវិធីរុករកនេះមិនស្គាល់វាទេ។ តើនេះជាឯកសារដើម (រក្សាសោដដែល) ឬជាច្បាប់ចម្លង (បង្កើតសោថ្មី)?';
$ec_lang['lpn_copy_body_nodate']='កម្មវិធីរុករកនេះមិនស្គាល់ឯកសារនេះទេ។ តើនេះជាឯកសារដើម (រក្សាសោដដែល) ឬជាច្បាប់ចម្លង (បង្កើតសោថ្មី)?';
$ec_lang['lpn_copy_original']='ឯកសារដើម៖ រក្សាសោដដែល';
$ec_lang['lpn_copy_copy']='ច្បាប់ចម្លង៖ បង្កើតសោថ្មី';
// What "Original" does when the file's id is already open in a tab here with a different file:
// switch to the tab, without changing the tab's file.
$ec_lang['lpn_copy_kept_link']='បានបើក {name} ជាឯកសារដើមដែលបានផ្លាស់ទៅកន្លែងថ្មី។ ការរក្សាទុកឥឡូវនេះសរសេរទៅឯកសារនេះ។';
// Tom, 2026-10-05: the copy is saved the moment it is chosen, so nobody has to remember to.
$ec_lang['lpn_copy_opened']='បានបើក {file} ជាច្បាប់ចម្លង ហើយរក្សាទុកវា ជាមួយសោថ្មី។';
// Said only when that save did not happen (permission refused, file gone); the tab stays unsaved.
$ec_lang['lpn_copy_opened_unsaved']='បានបើក {file} ជាច្បាប់ចម្លង ជាមួយសោថ្មីដែលនឹងត្រូវបានរក្សាទុកនៅពេលរក្សាទុកឯកសារលើកក្រោយ។';
// The other end of the back channel, shown to the holder.
$ec_lang['lpn_lock_requested']='{name} ចង់កែសម្រួលឯកសារនេះ។ នៅពេលអ្នកត្រៀមរួច សូមរក្សាទុកការងាររបស់អ្នក ហើយប្រើ ឯកសារ, បិទគម្រោង ដើម្បីប្រគល់វា។';
$ec_lang['lpn_ago_seconds']='{n} វិនាទី';
$ec_lang['lpn_ago_minutes']='{n} នាទី';
$ec_lang['lpn_ago_hours']='{n} ម៉ោង';
$ec_lang['lpn_ago_days']='{n} ថ្ងៃ';
$ec_lang['lpn_ago_unknown']='ពេលវេលាមិនស្គាល់';
// ---- The message log (ROADMAP Task 704) ----
// A notice is on screen for eight seconds and is then gone; these name the place it went. Kept in
// memory only, for as long as the page is open.
$ec_lang['lpn_msglog_name']='សារ';
$ec_lang['lpn_msglog_heading']='សារថ្មីៗ';
$ec_lang['lpn_msglog_empty']='មិនទាន់មានសារនៅឡើយទេ។';
// The wrapper around lpn_ago_seconds and its siblings, so a language can put the word for "ago"
// wherever its own grammar wants it.
$ec_lang['lpn_msglog_ago']='{x} មុន';
$ec_lang['lpn_msglog_note']='ថ្មីបំផុតមុន។ ទំព័រនេះរក្សាសារចុងក្រោយ {n} ខណៈវាបើក ហើយមិនរក្សាទុកពួកវានៅលើកុំព្យូទ័ររបស់អ្នកទេ។';
// Read-only means read-only: it never turns itself back into an editable file while you are looking
// at it, and it never offers to save over the other person\'s file. It cannot -- their file has moved
// on since you opened it, so writing yours over it would destroy their work. What you CAN do is
// everything else, including changing the network and keeping it as a file of your own.
$ec_lang['lpn_lock_readonly_banner']='អានបានតែប៉ុណ្ណោះ៖ {name} កំពុងបើកឯកសារនេះ។ អ្វីៗនៅទីនេះអាចផ្លាស់ប្ដូរបាន ប៉ុន្តែមិនអាចរក្សាទុកបានទេ។ ប្រើ ឯកសារ, រក្សាទុកជា ដើម្បីរក្សាទុកទៅឯកសារផ្សេង។';
// Opening a file we could not lock is the moment of danger (Tom, 2026-08-03): from then on nothing
// stops a colleague editing the same file. Editing still works -- an unreachable server must never
// take the calculator away -- so this warns rather than blocks, and promises the follow-up that
// lpn_lock_restored keeps.
$ec_lang['lpn_lock_unavailable']='ការព្រមាន៖ មិនអាចទាក់ទងម៉ាស៊ីនមេដើម្បីពិនិត្យ ឬបង្កើតសោលើគម្រោងនេះបានទេ ដូច្នេះអ្នកប្រើប្រាស់ផ្សេងទៀតអាចកែសម្រួលឯកសារដូចគ្នានៅពេលតែមួយ។ សារមួយនឹងបង្ហាញប្រសិនបើការចាក់សោដំណើរការឡើងវិញ។';
$ec_lang['lpn_lock_storage_error']='ការព្រមាន៖ គេហទំព័រនេះមិនអាចរក្សាទុកកំណត់ត្រាសោបានទេ ដូច្នេះអ្នកប្រើប្រាស់ផ្សេងទៀតអាចកែសម្រួលឯកសារដូចគ្នានៅពេលតែមួយ។ នេះជាកំហុសការកំណត់រចនាសម្ព័ន្ធម៉ាស៊ីនមេ ដែលមិនអាចកែតម្រូវបានពីទំព័រនេះទេ៖ ម៉ាស៊ីនមេគេហទំព័រមិនអាចសរសេរក្នុងថតសោបានទេ។';
$ec_lang['lpn_lock_full_error']='ការព្រមាន៖ គេហទំព័រនេះអស់ទំហំផ្ទុកសម្រាប់កំណត់ត្រាសោ ដូច្នេះអ្នកប្រើប្រាស់ផ្សេងទៀតអាចកែសម្រួលឯកសារដូចគ្នានៅពេលតែមួយ។ នេះជាកំហុសការកំណត់រចនាសម្ព័ន្ធម៉ាស៊ីនមេ ដែលមិនអាចកែតម្រូវបានពីទំព័រនេះទេ។';
$ec_lang['lpn_lock_not_asked']='ការចាក់សោមិនសកម្មសម្រាប់គម្រោងនេះទេ ដូច្នេះអ្នកប្រើប្រាស់ផ្សេងទៀតអាចកែសម្រួលឯកសារដូចគ្នានៅពេលតែមួយ។ គម្រោងនេះមិនទាន់មានអត្តសញ្ញាណនៅឡើយទេ។ ការរក្សាទុកវាទៅឯកសារកំណត់ឲ្យវាមួយ។';
$ec_lang['lpn_lock_restored']='ការចាក់សោត្រូវបានស្ដារឡើងវិញ ហើយឯកសារនេះអាចរក្សាទុកបានឥឡូវនេះ។';
$ec_lang['lpn_lock_dismiss']='លាក់សារនេះ';
// Shown once per browser, before the first file picker opens. Three short paragraphs on purpose:
// this is the one place the whole file-and-lock idea is explained, and it has to survive translation
// into 26 languages, so it says one thing per sentence and avoids every word of jargon it can.
$ec_lang['lpn_file_training_1']='គម្រោងនឹងត្រូវបានរក្សាទុកក្នុងឯកសារមួយនៅលើកុំព្យូទ័រនេះ។ វាត្រូវបានរក្សាទុកតែនៅពេលអ្នករក្សាទុកវាប៉ុណ្ណោះ ហើយមិនមែនពេលផ្សេងទេ។';
$ec_lang['lpn_file_training_2']='ដើម្បីកុំឲ្យមនុស្សពីរនាក់កែប្រែឯកសារតែមួយក្នុងពេលតែមួយ គេហទំព័រនេះកត់ត្រាថាអ្នកណាកំពុងបើកវា។ ប្រសិនបើអ្នកណាម្នាក់កំពុងបើកវារួចហើយ អ្នកនៅតែអាចបើក និងមើលវាបាន ឬរក្សាទុកច្បាប់ចម្លងផ្ទាល់ខ្លួន។';
// Said BEFORE it happens, because it is alarming and unexplained when it happens (Tom, 2026-08-04:
// "hawsedc.com will be able to edit ... is a canned browser warning whose confusing meaning we
// cannot fix"). He is right that we cannot fix it -- it is the browser asking, in the browser\'s
// own words, and there is no way to reword it, suppress it, or pre-approve it. What we CAN do is
// warn that it is coming and say it is normal, which is what this line is for.
$ec_lang['lpn_file_training_permission']='លើកទីមួយដែលអ្នករក្សាទុក កម្មវិធីរុករកសួរថាតើគេហទំព័រនេះអាចកែប្រែឯកសារបានឬទេ។ សំណើនោះមកពីកម្មវិធីរុករក មិនមែនមកពីគេហទំព័រនេះទេ ហើយត្រូវការការអនុញ្ញាតដើម្បីឲ្យការរក្សាទុកសរសេរទៅឯកសារ។ ជាធម្មតាវាត្រូវបានស្នើសុំតែម្ដងក្នុងមួយឯកសារ។';
// Corrected 2026-08-04: the old wording said anyone you SEND THE FILE TO can see this name, which is
// false -- the name is never written into the project file. It is held in this browser and on this
// site, and it is shown to whoever opens the SAME file. That is still public enough to be worth
// saying, so the warning stays and only the claim changes.
// Recovery when the linked file has moved, been renamed, or been deleted. The button does the
// finding; the message never tells someone to go hunting through a menu.
$ec_lang['lpn_file_relink']='ជ្រើសរើសឯកសារម្ដងទៀត';
$ec_lang['lpn_file_reconnect']='ភ្ជាប់ទៅឯកសារនេះឡើងវិញ';
$ec_lang['lpn_file_reconnect_alert']='គម្រោងនេះមកពី {file}។ កម្មវិធីរុករករបស់អ្នកត្រូវការសិទ្ធិពីអ្នកម្ដងទៀត មុននឹងអាចសរសេរទៅវាបាន។ ភ្ជាប់ឡើងវិញខាងក្រោម។';
// Read-only means read-only, so Save as from a read-only project refuses the file it came from --
// the one file it must never write. handle.isSameEntry() is what makes this checkable at all.
$ec_lang['lpn_saveas_same_file']='នោះជាឯកសារដូចគ្នាដែលអ្នកណាម្នាក់ផ្សេងទៀតកំពុងបើក ដូច្នេះមិនអាចរក្សាទុកជាន់ពីលើវាបានទេ។ ជ្រើសរើសឯកសារ ឬឈ្មោះផ្សេង។';
$ec_lang['lpn_saveas_overwrites_project']='ឯកសារនោះកំពុងផ្ទុកគម្រោងផ្សេងមួយរួចហើយ គឺ {name}។ ការរក្សាទុកនៅទីនេះនឹងជំនួសវាទាំងស្រុង។ បន្តទេ?';
$ec_lang['lpn_saveas_overwrites_newer']='ឯកសារនោះបានផ្លាស់ប្ដូរចាប់តាំងពីអ្នកបានឃើញវាចុងក្រោយ ដូច្នេះស្ទើរតែប្រាកដថាមានអ្នកណាម្នាក់ផ្សេងទៀតបានរក្សាទុកទៅវារួចហើយ។ ការរក្សាទុកនៅទីនេះនឹងជំនួសកំណែរបស់ពួកគេដោយកំណែរបស់អ្នក។ បន្តទេ?';
// The "Save to file every N seconds" setting and its 60-180 second range are GONE (Task 211). One
// number was doing three jobs -- the write interval, the lock heartbeat, and the how-long-until-a
// -colleague-may-take-over threshold -- so the range was protecting a coupling rather than the user.
// Nothing is written to a file on a timer any more, so there is no interval to set.
$ec_lang['lpn_prompt_project_name']='ឈ្មោះសម្រាប់គម្រោងនេះ';
// Closing the CURRENT project opens the most recently updated survivor, so a network the user did
// not ask for appears. Tom, 2026-07-31: do NOT warn beforehand -- say afterwards where you landed.
// (Task 211 renamed the act from Delete to Close: closing IS the removal, and there is no longer a
// separate Delete for it to be confused with.)
// {closed} and {opened} are project names; word order is the translator's to choose.
$ec_lang['lpn_status_closed_opened']='បានបិទ {closed}។ ឥឡូវនេះកំពុងបង្ហាញ {opened}។';
$ec_lang['lpn_status_closed_empty']='បានបិទ {closed}។ បានចាប់ផ្ដើមគម្រោងទទេថ្មីមួយ។';
$ec_lang['lpn_storage_full']='មិនបានរក្សាទុកទេ។ ទំហំផ្ទុករបស់កម្មវិធីរុករកពេញ ឬមិនអាចប្រើបាន ដូច្នេះការផ្លាស់ប្ដូរថ្មីៗរបស់អ្នកនឹងបាត់ នៅពេលអ្នកបិទផ្ទាំងនេះ។';
$ec_lang['lpn_storage_unreadable']='មិនបានរក្សាទុកទេ។ គម្រោងនេះមិនអាចអានពីទំហំផ្ទុករបស់កម្មវិធីរុករកបានទេ។ ច្បាប់ចម្លងដែលបានផ្ទុករបស់វានៅតែដដែលបេះបិទ ហើយនឹងមិនត្រូវបានសរសេរជាន់ពីលើទេ ដូច្នេះគ្មានអ្វីនៅលើផ្ទាំងនេះកំពុងត្រូវបានរក្សាទុកទេ។ បើកឯកសារមួយ ឬបង្កើតគម្រោងថ្មីមួយ ដើម្បីបន្តធ្វើការ។';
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
$ec_lang['lpn_about_credits']='កិត្តិយស';
$ec_lang['lpn_about_source']='កូដប្រភព';
$ec_lang['lpn_help_welcome']='ទំព័រស្វាគមន៍';
$ec_lang['lpn_about_license']='ត្រូវបានផ្ដល់អាជ្ញាប័ណ្ណក្រោម GNU General Public License v3.0 ឬក្រោយ។';
$ec_lang['lpn_about_dedication']='អ្នកត្រូវបានគេស្រឡាញ់ និងឲ្យតម្លៃជារៀងរហូត អ្នកគ្មានអ្វីត្រូវខ្លាចទេ ហើយអ្នកមិនកំពុងបំផ្លាញអ្វីៗទាំងអស់ទេ។';
$ec_lang['lpn_notes_1_term']='របៀបដែលវាត្រូវបានដោះស្រាយ';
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
$ec_lang['lpn_notes_1_def']='តាមលំនាំដើម បណ្ដាញត្រូវបានដោះស្រាយដោយឧបករណ៍ដោះស្រាយ EPANET។ ពេលរយៈពេលដំណើរការសរុបត្រូវបានកំណត់ ជំហានពេលវេលារាយការណ៍នីមួយៗត្រូវបានគណនាតាមលំដាប់៖ ធុងទឹកបំពេញ និងបញ្ចេញ តម្រូវការធ្វើតាមលំនាំរបស់វា ហើយរបារឧបករណ៍ចាក់ឡើងវិញនូវការដំណើរការ។ ពេល <strong>ប្រើឧបករណ៍ដោះស្រាយខាងក្នុងនៅទីណាដែលអាចធ្វើបាន</strong> ត្រូវបានធីក ដំណោះស្រាយនៅពេលតែមួយអាចត្រូវបានដោះស្រាយដោយឧបករណ៍ដោះស្រាយខាងក្នុងជំនួសវិញ ប៉ុន្តែការក្លែងធ្វើរយៈពេលបន្តបន្ទាប់តែងតែត្រូវបានដោះស្រាយដោយឧបករណ៍ដោះស្រាយ EPANET។';
$ec_lang['lpn_notes_2_term']='អ្វីដែលវាមិនធ្វើ';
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
$ec_lang['lpn_notes_2_def']='ការឡើងសម្ពាធភ្លាមៗ (surge) និងការប៉ះទឹក (water hammer) មិនត្រូវបានធ្វើគំរូទេ៖ លទ្ធផលទាំងអស់គឺសម្រាប់លំហូរស្ថិរភាព ឬប្រែប្រួលយឺតៗ មិនមែនសម្រាប់រលកសម្ពាធបណ្ដោះអាសន្នដែលបណ្ដាលមកពីការបិទវ៉ាល់ភ្លាមៗនោះទេ។ <strong>អាយុទឹក</strong> ការតាមដានប្រភព សារធាតុគីមីមានប្រតិកម្មមួយ និងគុណភាពទឹកច្រើនប្រភេទសារធាតុពីឯកសារ EPANET-MSX ដែលភ្ជាប់មកជាមួយ ត្រូវបានធ្វើគំរូ។';
$ec_lang['lpn_notes_3_term']='ការរក្សាទុកគម្រោង';
$ec_lang['lpn_notes_3_def']='គម្រោងនីមួយៗគឺជាផ្ទាំងរងមួយ ហើយផ្ទាំងរងនីមួយៗត្រូវបានរក្សាទុកក្នុងកម្មវិធីរុករកនេះ ខណៈពេលការងារដំណើរការ។ ការសម្អាតទិន្នន័យរបស់កម្មវិធីរុករកលុបពួកវាទាំងអស់ ដូច្នេះការងារគួរស្ថិតក្នុងឯកសារ៖ <strong>ឯកសារ</strong>, <strong>រក្សាទុកជា</strong>។ ផ្កាយលើផ្ទាំងរងមួយមានន័យថាវាមានការផ្លាស់ប្ដូរដែលមិនស្ថិតក្នុងឯកសារ ហើយការបិទផ្ទាំងរងនោះសួរជាមុន។ គ្មានអ្វីត្រូវបានសរសេរទៅឯកសារទេ លើកលែងតែ <strong>រក្សាទុក</strong> ឬ <strong>រក្សាទុកជា</strong> ត្រូវបានជ្រើសរើស។ ក្នុងកម្មវិធីរុករកខ្លះ គម្រោងភ្ជាប់ទៅឯកសារដែលវាត្រូវបានរក្សាទុកទៅ ហើយ <strong>ឯកសារ</strong>, <strong>រក្សាទុក</strong> សរសេរត្រឡប់ទៅឯកសារតែមួយនោះពីពេលនោះទៅ ក្នុងកម្មវិធីផ្សេងទៀតមិនអាចភ្ជាប់បានទេ ដូច្នេះ <strong>រក្សាទុក</strong> ត្រូវបានបិទ ហើយមានតែ <strong>រក្សាទុកជា</strong> ប៉ុណ្ណោះដែលអាចប្រើបាន។ គេហទំព័រនេះតាមដានថាតើអ្នកណាមានឯកសារគម្រោងបើក ដើម្បីកុំឲ្យមនុស្សពីរនាក់សរសេរជាន់គ្នា។ ការបើកឯកសារដែលសហសេវិកបើករួចហើយ ផ្ដល់ជូន <strong>សួរ</strong> <strong>បើកបានតែអានប៉ុណ្ណោះ</strong> និង <strong>បំបែកសោ</strong>។ ប្រសិនបើមិនអាចទាក់ទងម៉ាស៊ីនមេបាន ការព្រមានមួយចែងថាអ្នកប្រើផ្សេងអាចកែសម្រួលឯកសារតែមួយក្នុងពេលតែមួយ។';
// Pump curve documentation (Tom, 2026-07-30: "How should we document the curve equations?").
// It lives in the Notes list, not in the pump popup: the popup is a small floating panel that has
// to stay readable on a phone, while the Notes section is already this page's documentation home,
// prints with the page, and is translated with everything else. **The popup no longer carries even
// a pointer to here** (Tom, 2026-09-06): it holds a curve REFERENCE and nothing else, and the
// Library's Curves section is where a curve is read and edited.
// H and Q are symbols -- keep them as they are in every language.
$ec_lang['lpn_notes_5_term']='ខ្សែកោងម៉ាស៊ីនបូម';
// Edited by TGH 2026-09-07
$ec_lang['lpn_notes_5_def']='ខ្សែកោងម៉ាស៊ីនបូមត្រូវបានបញ្ចូលក្នុង <strong>ទឹក</strong>, <strong>បណ្ណាល័យ</strong> ជាខ្សែកោង <strong>ក្បាលទឹកម៉ាស៊ីនបូម</strong> ហើយម៉ាស៊ីនបូមចែងខ្សែកោងនោះក្នុង <strong>លក្ខណៈសម្បត្តិ</strong>។ ឧបករណ៍ដោះស្រាយទាំងពីរអានវាដូច EPANET អាន។ ចំណុចមួយប្រើច្បាប់របស់ EPANET៖ ក្បាលទឹកនៅលំហូរសូន្យគឺ 1.33334 ដងនៃក្បាលទឹកដែលបានបញ្ចូល ហើយលំហូរខ្ពស់បំផុតគឺ 2 ដងនៃលំហូរដែលបានបញ្ចូល។ ខ្សែកោងមួយចំណុច និងខ្សែកោងបីចំណុចដែលចាប់ផ្ដើមពីលំហូរសូន្យ ត្រូវបានសម្របតាម H = H₀ − aQ^b ដែល H គឺជាក្បាលទឹកដែលម៉ាស៊ីនបូមបន្ថែម ហើយ Q គឺជាលំហូរឆ្លងកាត់វា ហើយបន្ទាត់ <strong>សមីការ</strong> បង្ហាញការសម្រប។ ខ្សែកោងផ្សេងទៀត (ពីរចំណុច បីចំណុចដែលមិនចាប់ផ្ដើមពីលំហូរសូន្យ ឬបួនចំណុចឡើងទៅ) ត្រូវបានប្រើជាបន្ទាត់ត្រង់រវាងចំណុចរបស់វា ហើយបន្ទាត់ទីមួយ និងចុងក្រោយត្រូវបានពង្រីកហួសចុងខ្សែកោង។ ម៉ាស៊ីនបូមដែលមិនចែងទាំងខ្សែកោង ទាំងថាមពល មិនបន្ថែមក្បាលទឹកទេ។ ខ្សែកោងមិនត្រូវបានកាត់ត្រង់កន្លែងដែលក្បាលទឹកដល់សូន្យ ដូច្នេះលំហូរធំជាងអ្វីដែលខ្សែកោងអាចបញ្ជូនបង្កើតក្បាលទឹកអវិជ្ជមាន។ ដំណោះស្រាយគឺម៉ាស៊ីនបូមធំជាង ឬតម្រូវការតូចជាង មិនមែនខ្សែកោងផ្សេងទេ។';
// WAS "Planned additions", NAMING THREE THINGS THAT NOW SHIP (scenarios, result tables, .inp
// export). A planned-additions list is stale the moment it is right, and it tells a returning
// user the tool is less capable than it is, so this slot now points at what is here instead.
// The invitation it used to carry lives in Help > Fix something.
$ec_lang['lpn_notes_6_term']='ជំនួយជួរឈរតារាង';
// The Paste as new rows row (R-312) went with the command (Tom, 2026-12-21: one Paste, the ID decides).
// **GESTURE FIRST, THEN ACTION, SINCE 2026-10-06** (Ida, User guide): the cells were
// swapped in all 27 files, by script and unchanged, so this table reads in the same order as the
// key-then-action tables beside it (lpn_notes_7_def, lpn_hotkeys_map_def).
$ec_lang['lpn_notes_6_def']='<table class="lpn-notes-table"><tbody><tr><td>ចុចលើក្បាល</td><td>ជ្រើសរើសជួរឈរ</td></tr><tr><td>Ctrl+ចុច ឬ Shift+ចុចលើក្បាលមួយទៀត</td><td>បន្ថែម ឬពង្រីកជម្រើសជួរឈរ</td></tr><tr><td>អូស ឬប្រើ <strong>គ្រប់គ្រងជួរឈរ…</strong> នៅក្នុងម៉ឺនុយចុចខាងស្ដាំ ឬ ⋮</td><td>ផ្លាស់ទី (តម្រៀបលំដាប់ឡើងវិញ) ជួរឈរដែលបានជ្រើសរើស</td></tr><tr><td>ដាក់ទ្រនិចលើជ្រុងខាងលើនៃក្បាលមួយ ឬជ្រើសរើស ឬចុច Tab ចូលក្បាលមួយ</td><td>ម៉ឺនុយ ⋮ និងព្រួញតម្រៀប។</td></tr><tr><td>ចុចស្ដាំលើក្បាល ឬម៉ឺនុយ ⋮ នៅជ្រុងខាងលើស្ដាំនៃក្បាល</td><td>លាក់ <strong>បង្ហាញទាំងអស់</strong> ឬគ្រប់គ្រងភាពមើលឃើញ និងលំដាប់</td></tr><tr><td>រូបតំណាងព្រួញនៅជ្រុងខាងលើស្ដាំនៃក្បាល</td><td>តម្រៀបតាមជួរឈរ</td></tr></tbody></table>';
$ec_lang['lpn_notes_7_term']='ផ្លូវកាត់ក្តារចុចតារាង';
// Ctrl+Shift+V (Tom, 2026-12-21): Paste as new rows went with one Paste, the ID decides; Ctrl+Shift+V is plain text, the browser's own meaning.
$ec_lang['lpn_notes_7_def']='<table class="lpn-notes-table"><tbody><tr><td>Arrow keys</td><td>រុករក។</td></tr><tr><td>Tab, Enter</td><td>បញ្ចប់ការបញ្ចូល ហើយផ្លាស់ទីមួយក្រឡាទៅចំហៀង (Tab) ឬចុះក្រោម (Enter)។</td></tr><tr><td>Shift+Tab, Shift+Enter</td><td>ផ្លាស់ទីថយក្រោយមួយក្រឡា (Shift+Tab) ឬឡើងលើ (Shift+Enter)។</td></tr><tr><td>Shift+arrow keys</td><td>ពង្រីកជម្រើស។</td></tr><tr><td>Ctrl+C</td><td>ចម្លងជម្រើស។</td></tr><tr><td>Ctrl+D</td><td>បំពេញជម្រើសចុះពីជួរដេកខាងលើរបស់វា។</td></tr><tr><td>Ctrl+Enter</td><td>បំពេញជម្រើសដោយតម្លៃរបស់ក្រឡាសកម្ម។</td></tr><tr><td>Ctrl+A</td><td>ជ្រើសរើសតារាងទាំងមូល។</td></tr><tr><td>Ctrl+Shift+V</td><td>បិទភ្ជាប់ជាអត្ថបទធម្មតា តាមទីតាំង ចាប់ពីក្រឡា។ ការបិទភ្ជាប់តែមួយគត់ដែលអាចប្ដូរលេខសម្គាល់។</td></tr><tr><td>Ctrl+Shift+PageDown, Ctrl+Shift+PageUp</td><td>ប្តូរទៅផ្ទាំងបន្ទាប់ ឬផ្ទាំងមុន ទោះជាតារាង ឬក្រាហ្វ។</td></tr><tr><td><strong>Delete</strong></td><td>សម្អាតក្រឡាសកម្ម។ ដើម្បីសម្អាតជួរដែលបានជ្រើសរើស ចុចស្ដាំ ហើយជ្រើស <strong>លុប</strong>។</td></tr><tr><td>F2</td><td>បើកក្រឡាមួយដើម្បីកែសម្រួលវា។</td></tr><tr><td>Esc</td><td><strong>បោះបង់</strong>ការកែសម្រួល។</td></tr></tbody></table>';
// COLOR BAND LIMITS ARE FROZEN, NOT LIVE (Task 448). Tom, 2026-08-19: *"colors are subconsciously
// expected to be stable through an animation... recomputing at each time step gives a wrong
// impression of the system. In this we are ratifying EPANET."* The mechanism is
// settings.colorFrozenBreaks in js/looped-network.js.
$ec_lang['lpn_notes_color_term']='ព្រំដែនក្រុមពណ៌នៅតែដដែល';
$ec_lang['lpn_notes_color_def']='<strong>ព្រំដែនជួរពណ៌</strong>ត្រូវបានកំណត់ពេលវិធីសាស្ត្រចាត់ថ្នាក់ទិន្នន័យមួយត្រូវបានជ្រើសរើស។ វាមិនត្រូវបានកំណត់ម្ដងទៀតនៅជំហានពេលវេលានីមួយៗទេ ពីព្រោះនោះធ្វើឲ្យពណ៌មានន័យថ្មីនៅគ្រប់ជំហាន ដែលមិនជួយដល់ការមើលឃើញប្រព័ន្ធមួយ។ សេណារីយ៉ូបង្ហាញព្រំដែនរបស់ មូលដ្ឋាន។ EPANET ធ្វើតាមរបៀបដូចគ្នា។ ដើម្បីទទួលបានព្រំដែនថ្មី សូមជ្រើសរើសវិធីសាស្ត្រម្ដងទៀត ឬបញ្ចូលព្រំដែន។';
$ec_lang['lpn_notes_engine_term']='EPANET មួយណាដែលទំព័រនេះប្រើ';
$ec_lang['lpn_notes_engine_def']='ឧបករណ៍ដោះស្រាយ EPANET នៅលើទំព័រនេះគឺ OWA-EPANET 2.3.5 ចេញផ្សាយថ្ងៃទី 20 ខែកុម្ភៈ ឆ្នាំ 2025។ EPANET ត្រូវបានបង្កើតឡើងដោយ Open Water Analytics ដែលជាសហគមន៍ធ្វើការជាមួយទីភ្នាក់ងារការពារបរិស្ថានសហរដ្ឋអាមេរិក (US EPA) ដែលបានចេញផ្សាយកំណែ 2.2.0 នៅខែធ្នូ ឆ្នាំ 2019។ របាយការណ៍ដំណើរការហៅវាថា 2.3.05 ព្រោះម៉ាស៊ីននេះសរសេរលេខចុងក្រោយជាពីរខ្ទង់។ វាមកដល់ទំព័រនេះតាមរយៈ epanet-js 0.9.0 ដោយ Luke Butler ក្រោមអាជ្ញាប័ណ្ណ MIT ហើយវាដំណើរការនៅក្នុងកម្មវិធីរុករករបស់អ្នក៖ បណ្ដាញរបស់អ្នកមិនត្រូវបានផ្ញើទៅកន្លែងណាមួយដើម្បីដោះស្រាយឡើយ។';
// The Notes example (Task 785). Held by dev/lpn-spike/user-guide-notes-harness.js.
$ec_lang['lpn_guide_nt_example_term']='ឧទាហរណ៍លើ Net1៖ ម៉ាស៊ីនបូមហួសខ្សែកោងរបស់វា';
$ec_lang['lpn_guide_nt_example_def']='បើកឧទាហរណ៍ Net1 ហើយជ្រើសរើស <strong>ទឹក</strong>, <strong>បណ្ណាល័យ</strong>។ ខ្សែកោង 1, Pump Curve for Pump 9 មានចំណុចមួយ គឺ 1500 gpm នៅ 250 ft។ ក្បាលទឹកនៅលំហូរសូន្យគឺ 333.3 ft ហើយលំហូរខ្ពស់បំផុតគឺ 3000 gpm។ នៅ 3500 gpm ដែលហួសចុងខ្សែកោង ខ្សែកោងផ្ដល់ក្បាលទឹក −120.4 ft។ ឧបករណ៍ដោះស្រាយ EPANET រាយការណ៍ក្បាលទឹកដូចគ្នានោះ គឺការបាត់បង់ 120.4 ft ឆ្លងកាត់ម៉ាស៊ីនបូម ហើយព្រមានថាម៉ាស៊ីនបូមមិនអាចបញ្ជូនលំហូរ ឬក្បាលទឹកគ្រប់គ្រាន់។';
// The user manual's own entry (Task 785). Held by dev/lpn-spike/user-guide-own-harness.js.
$ec_lang['lpn_guide_own_example_def']='<p>បើកឧទាហរណ៍ Net1 ចុច Ctrl+K ហើយវាយ critical។ ម៉ឺនុយ បង្ហាញជួរដេក <strong>ការវិភាគភាពសំខាន់…</strong> ក្រោម <strong>ទឹក</strong>, <strong>វិភាគ</strong>។ ប្រអប់ បង្ហាញធាតុដែលនិយាយពីវា រួមមាន <strong>រក និងជំនួស</strong> <strong>ការវិភាគលំហូរពន្លត់អគ្គីភ័យ</strong> <strong>ការវិភាគភាពសំខាន់</strong> និងធាតុនេះ។ ការជ្រើសរើសជួរដេកបង្ហាញកន្លែងដែល <strong>ការវិភាគភាពសំខាន់…</strong> នៅក្នុងម៉ឺនុយ <strong>វិភាគ</strong> ហើយមិនដំណើរការវាទេ។</p>';
$ec_lang['lpn_id_invalid']='បញ្ចូលលេខសម្គាល់ដោយគ្មានចន្លោះ និងគ្មានសញ្ញាសម្រង់។';
$ec_lang['lpn_id_taken']='លេខសម្គាល់នោះកំពុងប្រើរួចហើយ។';
$ec_lang['lpn_diag_no_fixed_head']='បន្ថែមអាងស្តុក ឬធុងទឹកមួយ។ បណ្ដាញនេះត្រូវការកម្រិតទឹកដែលដឹងហើយយ៉ាងតិចមួយ មុននឹងអាចដោះស្រាយបាន។';
$ec_lang['lpn_diag_dangling_link']='បំពង់ ឬម៉ាស៊ីនបូមមួយភ្ជាប់ទៅថ្នាំងមួយដែលលែងមានទៀតហើយ៖';
$ec_lang['lpn_diag_unreachable']='ថ្នាំងទាំងនេះគ្មានផ្លូវទៅអាងស្តុក ឬធុងទឹកទេ៖';
// Tom, 2026-10-09: a node nothing connects to a source is left out of the run, not refused. The
// ids stand in the status bar until the network changes. Said in EPANET's own terms (junction,
// reservoir, tank) and never as an error, because the run happened.
$ec_lang['lpn_omitted_note']='ត្រូវបានលុបចេញពីការដំណើរការនេះ ព្រោះគ្មានផ្លូវពីពួកវាទៅអាងស្តុក ឬធុងទឹក៖ {ids}';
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
$ec_lang['lpn_engine_fetching']='កំពុងទាញយកឧបករណ៍ដោះស្រាយ EPANET។ វាត្រូវបានទាញយកតែម្ដង ហើយបន្ទាប់មករក្សាទុកនៅក្នុងឧបករណ៍នេះ ដូច្នេះវាដំណើរការដោយគ្មានអ៊ីនធឺណិតបន្ទាប់ពីនោះ។';
$ec_lang['lpn_engine_ready']='ឧបករណ៍ដោះស្រាយ EPANET ស្ថិតនៅក្នុងឧបករណ៍នេះឥឡូវនេះ ហើយដំណើរការដោយគ្មានអ៊ីនធឺណិត។';
$ec_lang['lpn_engine_unavailable']='មិនអាចទាញយកឧបករណ៍ដោះស្រាយ EPANET បានទេ ដែលត្រូវការដើម្បីដោះស្រាយបណ្ដាញនេះ។ បន្ទាប់ពីតភ្ជាប់អ៊ីនធឺណិតម្ដង ឧបករណ៍ដោះស្រាយត្រូវបានរក្សាទុកនៅលើឧបករណ៍នេះ។';
// The cause-specific sibling: {reason} is lpn_time_engine_fetch_failed (only a download can reach this notice).
// Offline keeps the sentence above. {wrong} in lpn_time_engine_run_failed is filled with lpn_wrong_btn.
$ec_lang['lpn_engine_unavailable_why']='បណ្ដាញនេះមិនអាចដោះស្រាយបានដោយគ្មានឧបករណ៍ដោះស្រាយ EPANET ទេ។ {reason}';
$ec_lang['lpn_engine_needed_loading']='កំពុងផ្ទុកឧបករណ៍ដោះស្រាយ EPANET ខណៈអ្នកកំពុងកសាង។ លទ្ធផលនឹងអាចប្រើបានពេលផ្ទុករួចទាំងស្រុង។';
// **THE WAIT, SAID OUT LOUD, WITH A NUMBER ON IT** (ROADMAP Task 608). The first sentence is Tom's
// own, 2026-09-08, and "Continue working" is the half that matters: it says the page is not frozen.
// The other two are the progress readout, which is a whole sentence of its own so a language can
// put the number where it belongs. There is no invented percentage: where the transfer does not
// state a total, the kilobytes are reported instead and the reader is told why.
// The bar under that sentence is named for a screen reader, which cannot see it fill.
$ec_lang['lpn_engine_bar_label']='វឌ្ឍនភាពផ្ទុកឧបករណ៍ដោះស្រាយ';
$ec_lang['lpn_engine_wait']='កំពុងផ្ទុកឧបករណ៍ដោះស្រាយ។ លទ្ធផលពន្យារពេលមួយភ្លែត។ បន្តធ្វើការ។';
$ec_lang['lpn_engine_wait_pct']='ឧបករណ៍ដោះស្រាយបានផ្ទុក {percent}%។';
$ec_lang['lpn_engine_wait_bytes']='ឧបករណ៍ដោះស្រាយបានផ្ទុក {kb} KB រហូតមកដល់ពេលនេះ។ ចំនួនសរុបមិនមានទេ ដូច្នេះភាគរយនៃការបញ្ចប់មិនស្គាល់ទេ។';
$ec_lang['lpn_engine_needed_failed']='ឧបករណ៍ដោះស្រាយ EPANET មិនទាន់ត្រូវបានផ្ទុកនៅឡើយទេ មិនអាចផ្ទុកបានទេ ហើយបណ្ដាញនេះអាចដោះស្រាយបានដោយវាតែប៉ុណ្ណោះ។ វានឹងត្រូវបានផ្ទុកនៅពេលអ្នកភ្ជាប់អ៊ីនធឺណិត។';
$ec_lang['lpn_engine_needed_failed_why']='បណ្ដាញនេះអាចដោះស្រាយបានដោយឧបករណ៍ដោះស្រាយ EPANET តែប៉ុណ្ណោះ។ {reason}';
$ec_lang['lpn_diag_valve_on_fixed_head']='វ៉ាល់ទាំងនេះតភ្ជាប់ដោយផ្ទាល់ទៅអាងស្តុក ឬធុងទឹក ដែលកំណត់ក្បាលទឹកនៅថ្នាំងនោះ ដូច្នេះវ៉ាល់គ្មានអ្វីត្រូវត្រួតត្រាទេ។ សូមដាក់បំពង់ខ្លីមួយរវាងវ៉ាល់ និងអាងស្តុក ឬធុងទឹក៖';
$ec_lang['lpn_diag_not_converged']='រកមិនឃើញដំណោះស្រាយទេ។ សូមពិនិត្យរកតម្លៃដែលមិនអាចមានក្នុងជីវិតពិត ដូចជាអង្កត់ផ្ចិតសូន្យ។';
// **THE NUMBERS ARE DRAWN AND MARKED, NOT THROWN AWAY** (ROADMAP Task 565). A solve that did not
// converge still produced the last iterate, and that is every number this page has -- refusing to
// draw it leaves nothing on screen and tells the user less, not more. So it is drawn and the status
// bar leads with this. `lpn_diag_not_converged` above is still the message for a solve that gave us
// nothing at all; these are for one that gave us something we do not vouch for.
// "Converge" is the profession's word and EPANET's own, and is deliberately not simplified.
$ec_lang['lpn_diag_not_converged_drawn']='ដំណោះស្រាយមិនប្រសព្វគ្នាទេ។ លេខទាំងនេះជាជុំចុងក្រោយ មិនមែនជាចម្លើយទេ។ សូមកុំប្រើវា។';
$ec_lang['lpn_diag_not_converged_trials']='វាឈប់បន្ទាប់ពី {iterations} ជុំ។';
// Both numbers are EPANET's own, read back from the engine after the run. The accuracy is the one
// the engine actually used, which is not always the one the project asked for.
$ec_lang['lpn_diag_not_converged_error']='វាឈប់បន្ទាប់ពី {iterations} ជុំ ដោយមានកំហុសដែលទាក់ទងស្មើ {error} ដែលមិនទាន់ដល់ការកំណត់ភាពត្រឹមត្រូវ {accuracy}។';
$ec_lang['lpn_field_roughness']='ភាពរដិបរដុប';
// Which coefficient this is was invisible: assembleModel() hardcodes Hazen-Williams, so a user
// typing a Manning n of 0.013 into it got nonsense with no warning. Revisit when a friction-method
// selector lands (see numberFieldPlain()'s own note).
$ec_lang['lpn_field_roughness_tip']='Hazen-Williams C។ លេខខ្ពស់ជាងមានន័យថាបំពង់រលោងជាង៖ ប្រហែល ១៥០ សម្រាប់ប្លាស្ទិកថ្មី ១៣០ សម្រាប់ដែក ឬដែកថ្មី និង ១០០ សម្រាប់បំពង់ចាស់។';
$ec_lang['lpn_field_length']='ប្រវែង';
// Task 643 (Tom, 2026-10-14): an Auto length is the slope distance. No claim about accuracy (Task 641).
$ec_lang['lpn_field_length_slope_tip']='ប្រវែងបំពង់។ នៅពេលបានធីក ស្វ័យប្រវត្តិ ប្រវែងត្រូវបានវាស់តាមជម្រាល៖ ប្រវែងដែលបានគូរផ្សំនឹងភាពខុសគ្នានៃកម្ពស់រវាងថ្នាំងចុងទាំងពីរ។';
$ec_lang['lpn_field_from']='ពី';
$ec_lang['lpn_field_to']='ទៅ';
// Tom, 2026-10-09: From and To are editable text. Said in the box a refused ID is said in.
$ec_lang['lpn_link_end_unknown']='គ្មានថ្នាំងណាមានលេខសម្គាល់ {id} ទេ។';
$ec_lang['lpn_link_end_same']='ចំណុចចាប់ផ្ដើម និងចំណុចបញ្ចប់ត្រូវតែជាថ្នាំងផ្សេងគ្នា។';
// Tom, 2026-10-09: "Break link for node?", adapted to name the pipe. The two answers are Yes and No
// because No is not a cancel: it places the node where it was pressed, joined to nothing.
$ec_lang['lpn_split_pipe_ask']='បំបែកបំពង់ {id} នៅថ្នាំងនេះ?';
// Object snap (Task 782). The tip beside the snap glyph on a pipe vertex: "Pipe 10, vertex 2". A node
// or a pipe is named by its type word and ID alone.
$ec_lang['lpn_snap_vertex']='{link} ចំណុចកំណត់ {n}';
// A tank, reservoir or junction snapped onto a node of another type is placed at exactly that
// position. Two nodes at one point are legal in EPANET, and the map cannot show that they are separate.
$ec_lang['lpn_snap_node_on_node']='{new} ត្រូវបានដាក់នៅទីតាំងរបស់ {target}។ ថ្នាំងទាំងពីរមិនត្រូវបានតភ្ជាប់ទេ។';
// The same, for a node DRAGGED onto another node.
$ec_lang['lpn_snap_moved_on_node']='{moved} ត្រូវបានផ្លាស់ទីទៅទីតាំងរបស់ {target}។ ថ្នាំងទាំងពីរមិនត្រូវបានតភ្ជាប់ទេ។';
// The Shape (Task 779): map annotation, a point, a polyline or a polygon. Tom, 2026-10-06: "Either
// way, we call it a 'Shape'". The tip beside the snap glyph on a Shape point: "Shape S1, point 2".
$ec_lang['lpn_snap_shape_point']='{shape}, ចំណុច {n}';
// Plain-text wording of the concept mphl_total_junction_k/mphl_junction_loss already own (their
// values carry k<sub>m</sub> markup, incompatible with this popup's textContent-only fields) --
// Tom, 2026-07-30, "default to 2" matches mphl_total_junction_k_tip's own stated default exactly.
// ---- Valve fields (Task 248 phase 2) ----
// THE SETTING IS A DIFFERENT QUANTITY FOR EACH TYPE, which is why there are three labels here and
// not one "Setting". A pressure, a flow and a bare loss coefficient are not the same number in
// different units, and one shared label would have to be vague enough to cover all three.
$ec_lang['lpn_field_valve_type']='ប្រភេទវ៉ាល់';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_type_tip']='ប្រភេទវ៉ាល់។ វ៉ាល់ប្រភេទការបាត់បង់ថេរ (TCV) អនុវត្តការបាត់បង់ថេរ។ PRV, PSV និង FCV រក្សាសម្ពាធ ឬលំហូរ ហើយបើកពេញ បិទ ឬបិទមួយផ្នែក ទៅតាមការផ្លាស់ប្ដូរលក្ខខណ្ឌធារាសាស្ត្រ។ PBV ដកសម្ពាធថេរ ហើយ GPV ដើរតាមខ្សែកោងការបាត់បង់ក្បាលទឹក។ ប្រភេទទាំងនេះត្រួតត្រាលក្ខណៈធារាសាស្ត្រខុសគ្នា ដូច្នេះការកំណត់អាចបាត់បង់នៅពេលប្ដូរប្រភេទ។';
// THE ENGLISH IS ELLIPTICAL ON PURPOSE -- the noun "valve" is dropped because the dropdown above
// already says "Valve type" -- so a translator meets a bare modifier with no head noun, and
// "throttle" alone pulls hard toward a car accelerator. Each _syn supplies the noun plus alternates
// (Wave 0, sprint 316; wording approved by Tom 2026-08-14, who rejected "pressure holding" for PSV).
$ec_lang['lpn_valve_type_tcv']='ការបាត់បង់ថេរ (TCV)';
$ec_lang['lpn_valve_type_prv']='កាត់បន្ថយសម្ពាធ (PRV)';
$ec_lang['lpn_valve_type_psv']='រក្សាសម្ពាធ (PSV)';
$ec_lang['lpn_valve_type_fcv']='ត្រួតត្រាលំហូរ (FCV)';
// The two EPANET valve types this page used to substitute with an open pipe (Task 248, 2026-08-17).
// Both keep EPANET's own name and initials, for the same reason the four above do: an engineer who
// knows the model knows these letters, and a name of our own invention would make them look up ours.
$ec_lang['lpn_valve_type_pbv']='ការកាត់បន្ថយសម្ពាធថេរ (PBV)';
$ec_lang['lpn_valve_type_gpv']='គោលបំណងទូទៅ (GPV)';
$ec_lang['lpn_field_valve_setting_drop']='ការធ្លាក់សម្ពាធ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_drop_tip']='សម្ពាធដែលវ៉ាល់ដកចេញ។ វ៉ាល់កាត់បន្ថយសម្ពាធថេរដកចេញនូវសម្ពាធនេះជានិច្ច មិនថាទឹកហូរទិសណាទេ។ វាជាការធ្លាក់សម្ពាធឆ្លងកាត់វ៉ាល់ មិនមែនជាសម្ពាធត្រូវរក្សាទេ។';
$ec_lang['lpn_inp_drop_gpv_curve']='វ៉ាល់នេះសំដៅទៅខ្សែកោងការបាត់បង់ក្បាលទឹកដែលមិននៅក្នុងឯកសារ។ វ៉ាល់ត្រូវបាននាំចូលដោយគ្មានខ្សែកោង ដូច្នេះវានៅបើកពេញ រហូតដល់ខ្សែកោងមួយត្រូវបានជ្រើសរើស។';
$ec_lang['lpn_gpv_curve_source']='ខ្សែកោងការបាត់បង់ក្បាលទឹកវ៉ាល់';
// Edited by TGH 2026-09-07
$ec_lang['lpn_gpv_curve_source_tip']='ខ្សែកោងក្នុងប្រអប់ បណ្ណាល័យ ដែលផ្ដល់ការបាត់បង់ក្បាលទឹកកាត់វ៉ាល់នេះនៅលំហូរនីមួយៗ។ វ៉ាល់ជាច្រើនអាចប្រើខ្សែកោងតែមួយ ហើយការកែសម្រួលវានៅទីនោះផ្លាស់ប្ដូរពួកវាទាំងអស់។';
$ec_lang['lpn_field_valve_setting_pressure']='ការកំណត់សម្ពាធ';
$ec_lang['lpn_field_valve_setting_pressure_tip']='វ៉ាល់កាត់បន្ថយសម្ពាធរក្សាសម្ពាធនៅខាងក្រោមទឹករបស់វា ស្មើ ឬទាបជាងតម្លៃនេះ។ វ៉ាល់រក្សាសម្ពាធរក្សាសម្ពាធនៅខាងលើទឹករបស់វា ស្មើ ឬខ្ពស់ជាងតម្លៃនេះ។';
$ec_lang['lpn_field_valve_setting_flow']='ការកំណត់លំហូរ';
$ec_lang['lpn_field_valve_setting_flow_tip']='លំហូរអតិបរមាកាត់វ៉ាល់។ នៅពេលលំហូរតិចជាងតម្លៃនេះ វ៉ាល់បើកពេញ ហើយមិនបន្ថែមការបាត់បង់ទេ។';
$ec_lang['lpn_field_valve_setting']='ការកំណត់';
$ec_lang['lpn_field_valve_setting_loss']='មេគុណការបាត់បង់';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_loss_tip']='ក្បាលទឹកដែលវ៉ាល់ប្រភេទការបាត់បង់ថេរ (TCV) ដកចេញ ជាពហុគុណនៃក្បាលទឹកល្បឿន។ ប្រើ 0 សម្រាប់វ៉ាល់បើកពេញ។ តម្លៃតែមួយនេះគឺជាការបាត់បង់ទាំងអស់របស់វ៉ាល់ប្រភេទនេះ។';
$ec_lang['lpn_field_valve_diameter_tip']='អង្កត់ផ្ចិតនៃច្រកបើកវ៉ាល់។ ល្បឿនកាត់វ៉ាល់ត្រូវបានគណនាពីអង្កត់ផ្ចិតនេះ ហើយការបាត់បង់ត្រូវបានគណនាពីល្បឿននោះ។';
$ec_lang['lpn_field_valve_km_tip']='ការបាត់បង់កាត់តួវ៉ាល់ នៅពេលវ៉ាល់បើកពេញ បន្ថែមលើការបាត់បង់ណាមួយពីការកំណត់វ៉ាល់។ វាត្រូវបានបង្ហាញជាពហុគុណនៃក្បាលទឹកល្បឿន។ ប្រើ 0 ដើម្បីមិនអើពើវា។';
$ec_lang['lpn_field_km']='មេគុណការបាត់បង់មូលដ្ឋាន, k';
// Short form of the same concept, for the two NARROW uses: the Labels checkbox list and the on-map
// legend beside it. Per CLAUDE.md's rule that a shared label must fit its narrowest use, these get
// their own key rather than being asked to carry the full popup-field wording -- an on-map legend
// entry reading "Minor (local) loss coefficient, km" would set the width of the whole legend box.
$ec_lang['lpn_field_km_short']='ការបាត់បង់មូលដ្ឋាន, k';
// **A PUMP NAMES A CURVE IN THE LIBRARY** (Task 586, Tom: *"move all pump curve data to the Library
// under curves and leave only curve references in the pump properties"*). `lpn_pump_curve_own` and
// `lpn_pump_curve_ref_note` went with the change: they were the two halves of `curveRef`, which
// named ANOTHER PUMP to copy points from because there was nothing else to point at. Two pumps on
// one curve name the same curve now, so there is no borrow to describe.
$ec_lang['lpn_pump_curve_source']='ខ្សែកោងក្បាលទឹកម៉ាស៊ីនបូម';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pump_curve_source_tip']='ខ្សែកោងក្នុងប្រអប់ បណ្ណាល័យ ដែលផ្ដល់ក្បាលទឹកដែលម៉ាស៊ីនបូមនេះបន្ថែមនៅលំហូរនីមួយៗ។ ម៉ាស៊ីនបូមជាច្រើនអាចប្រើខ្សែកោងតែមួយ ហើយការកែសម្រួលវានៅទីនោះផ្លាស់ប្ដូរពួកវាទាំងអស់។';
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
$ec_lang['lpn_field_desc']='ការពិពណ៌នា';
// THE THREE THINGS SOMEBODY HAS TO KNOW, and the third is the one nothing else on the page says: a
// description is free text, so the tag's one-word rule does NOT apply to it, but a line break cannot
// be written as a trailing comment and is turned into a space. The tip says what the field is for
// first, because that is what a reader of a blank box wants.
// **THE ELEMENT'S TAG** (Task 579, EPANET's `[TAGS]`). Deliberately not called a "label": on this
// page a Label is our own annotation and a Text is EPANET's label, and a third word in that
// neighbourhood is the collision CLAUDE.md's vocabulary rule exists to stop. Tag is EPANET's own
// word for this and a hydraulic engineer already knows it.
$ec_lang['lpn_field_tag']='ស្លាកសម្គាល់';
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
$ec_lang['lpn_field_tag_tip']='ស្លាកសម្គាល់អាចមានអត្ថន័យអ្វីក៏បានតាមតម្រូវការរបស់អ្នក ដូចជាតំបន់សម្ពាធ ឬលេខបញ្ជាការងារ។ គ្មានការគណនានៅទីនេះ ឬនៅក្នុង EPANET អានវាទេ។ ស្លាកសម្គាល់ជាពាក្យតែមួយ៖ EPANET ឈប់អានត្រង់ដកឃ្លាដំបូង ដូច្នេះដកឃ្លាមួយត្រូវបានបដិសេធនៅពេលអ្នកវាយបញ្ចូល។ វាចូល និងចេញជាមួយឯកសារ EPANET។';
$ec_lang['lpn_pump_effic_curve']='ខ្សែកោងប្រសិទ្ធភាពម៉ាស៊ីនបូម';
$ec_lang['lpn_pump_effic_curve_tip']='ខ្សែកោងនៅក្នុងប្រអប់ បណ្ណាល័យ ដែលប្រាប់ថាម៉ាស៊ីនបូមនេះមានប្រសិទ្ធភាពប៉ុន្មាននៅលំហូរនីមួយៗ។ ម៉ាស៊ីនបូមជាច្រើនអាចប្រើខ្សែកោងតែមួយ ហើយការកែប្រែវានៅទីនោះផ្លាស់ប្ដូរពួកវាទាំងអស់។ ម៉ាស៊ីនបូមនេះមានតែសេចក្ដីយោងប៉ុណ្ណោះ ចំណុចខ្លួនឯងត្រូវបានអាន និងកែសម្រួលនៅក្រោម បណ្ណាល័យ, ខ្សែកោង។';
// **THE STRINGS EVERY CURVE CONTROL SHARES** (Task 586). One chooser serves a pump's head curve, a
// pump's efficiency curve and a valve's head-loss curve, so its fixed entries are keyed once.
$ec_lang['lpn_curve_none']='គ្មានខ្សែកោងត្រូវបានជ្រើសរើស';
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
$ec_lang['lpn_curve_kind_head']='ក្បាលទឹកម៉ាស៊ីនបូម';
$ec_lang['lpn_curve_kind_effic']='ប្រសិទ្ធភាពម៉ាស៊ីនបូម';
$ec_lang['lpn_curve_kind_volume']='ទំហំធុងទឹក';
$ec_lang['lpn_curve_kind_headloss']='ការបាត់បង់ក្បាលទឹកវ៉ាល់';
// **NOT A FIFTH KIND.** A curve whose file states no type comment and which nothing references, so
// there is nothing to state. It is never offered as a choice; it is only shown, already selected,
// on a curve in that state, so it can be seen and changed.
$ec_lang['lpn_curve_kind_generic']='មិនបានចែងប្រភេទ';
// A volume curve's second column. It has no unit family on this page and is carried as the file's
// own number, so the heading names the quantity and no unit.
$ec_lang['lpn_curve_volume_col']='ទំហំ';
$ec_lang['lpn_pump_effic_col']='ប្រសិទ្ធភាព';
// The pump's own efficiency curve, editable since Task 585. Growable where the head curve's table
// is three fixed rows, because this page FITS a head curve from at most three points while EPANET
// reads an efficiency curve directly: truncating an imported five-point curve would be rewriting
// numbers that are the user's.
$ec_lang['lpn_pump_effic_global']='ម៉ាស៊ីនបូមនេះគ្មានខ្សែកោងប្រសិទ្ធភាពត្រូវបានជ្រើសរើសទេ ដូច្នេះវាដំណើរការនៅប្រសិទ្ធភាពដែលបានកំណត់សម្រាប់បណ្ដាញទាំងមូល គឺ {percent}។';
$ec_lang['lpn_pump_effic_unstated']='ម៉ាស៊ីនបូមនេះសំដៅលើខ្សែកោងប្រសិទ្ធភាពមួយឈ្មោះ {name} ដែលគ្មានអ្វីនៅក្នុងគម្រោងនេះកំណត់ ដូច្នេះវាដំណើរការនៅប្រសិទ្ធភាពដែលបានកំណត់សម្រាប់បណ្ដាញទាំងមូល គឺ {percent}។';
// Persistent mode-hint line (Task 146.01 follow-up, 2026-07-30): whole sentences, not composed
// from a "Mode:" prefix + the tool's own label, per CLAUDE.md's concept-level label reuse rule --
// word order/grammar around a mode name varies by language, so each mode gets its own full string.
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_select']='របៀប៖ ជ្រើសរើស។ ចុចធាតុ ស្លាក ឬអត្ថបទមួយ ដើម្បីមើល ឬផ្លាស់ប្ដូរវា។ អូសដើម្បីផ្លាស់ទីថ្នាំង ស្លាក ឬអត្ថបទមួយ។ ប្រើឧបករណ៍ ចំណុចកំណត់ ដើម្បីបន្ថែម ឬដកចំណុចកោងក្នុងបំពង់មួយ។';
$ec_lang['lpn_mode_delete']='របៀប៖ លុប។ ចុចធាតុមួយលើផែនទីដើម្បីលុបវា។';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_vertices']='របៀប៖ ចំណុចកំណត់។ ចំណុចកំណត់របស់បំពង់នីមួយៗត្រូវបានបង្ហាញជាដងអូសការ៉េតូចៗ។ ចុចលើបំពង់ដើម្បីបន្ថែមចំណុចកំណត់ ចុចលើដងអូសដើម្បីលុបវា ឬអូសដងអូសដើម្បីផ្លាស់ទីវា។ គ្មានអ្វីផ្សេងទៀតនៅលើផែនទីត្រូវបានផ្លាស់ប្ដូរនៅក្នុងរបៀបនេះទេ។';
$ec_lang['lpn_mode_zoom_window']='របៀប៖ បង្អួចពង្រីក។ ចុចជ្រុងទល់មុខគ្នាពីរនៃប្រអប់មួយ ឬអូសមួយ នៅលើផែនទី ដើម្បីពង្រីកចូលទៅវា។';
// One-shot notice when the Delete key is pressed with nothing picked (Task 415). It has to name the
// gesture, because the whole point of the change is that the order is now subject, then verb.
$ec_lang['lpn_select_first']='គ្មានអ្វីត្រូវបានជ្រើសរើសទេ។ ចុចលើធាតុមួយនៅលើផែនទីជាមុនសិន រួចចុច លុប។';
$ec_lang['lpn_mode_add_junction']='របៀប៖ បន្ថែមថ្នាំង។ ចុចលើផែនទីដើម្បីដាក់ថ្នាំងមួយ។ ប្ដូរទៅរបៀបជ្រើសរើសដើម្បីផ្លាស់ប្ដូរ ឬផ្លាស់ទីធាតុ ស្លាក និងអត្ថបទ។';
$ec_lang['lpn_mode_add_reservoir']='របៀប៖ បន្ថែមអាងស្តុក។ ចុចលើផែនទីដើម្បីដាក់អាងស្តុកមួយ។ ប្ដូរទៅរបៀបជ្រើសរើសដើម្បីផ្លាស់ប្ដូរ ឬផ្លាស់ទីធាតុ ស្លាក និងអត្ថបទ។';
$ec_lang['lpn_mode_add_tank']='របៀប៖ បន្ថែមធុងទឹក។ ចុចលើផែនទីដើម្បីដាក់ធុងទឹកមួយ។ ប្ដូរទៅរបៀបជ្រើសរើសដើម្បីផ្លាស់ប្ដូរ ឬផ្លាស់ទីធាតុ ស្លាក និងអត្ថបទ។';
$ec_lang['lpn_mode_add_pipe']='របៀប៖ បន្ថែមបំពង់។ ចុចថ្នាំងមួយ រួចថ្នាំងមួយទៀត ដើម្បីភ្ជាប់វា។ ចុចលើទំហំទំនេររវាងវា ដើម្បីបត់បន្ទាត់ ឬចុច Esc ដើម្បីចាប់ផ្ដើមឡើងវិញ។ ប្ដូរទៅរបៀបជ្រើសរើសដើម្បីផ្លាស់ប្ដូរ ឬផ្លាស់ទីធាតុ ស្លាក និងអត្ថបទ។';
$ec_lang['lpn_mode_add_pump']='របៀប៖ បន្ថែមម៉ាស៊ីនបូម។ ចុចថ្នាំងមួយ រួចថ្នាំងមួយទៀត ដើម្បីភ្ជាប់វា។ ចុចលើទំហំទំនេររវាងវា ដើម្បីបត់បន្ទាត់ ឬចុច Esc ដើម្បីចាប់ផ្ដើមឡើងវិញ។ ប្ដូរទៅរបៀបជ្រើសរើសដើម្បីផ្លាស់ប្ដូរ ឬផ្លាស់ទីធាតុ ស្លាក និងអត្ថបទ។';
$ec_lang['lpn_mode_add_valve']='របៀប៖ បន្ថែមវ៉ាល់។ ចុចលើថ្នាំងមួយ បន្ទាប់មកថ្នាំងមួយទៀត ដើម្បីភ្ជាប់ពួកវា។ ចុចលើទំហំទំនេររវាងវា ដើម្បីបត់បន្ទាត់ ឬចុច Esc ដើម្បីចាប់ផ្ដើមឡើងវិញ។ ប្ដូរទៅរបៀបជ្រើសរើសដើម្បីផ្លាស់ប្ដូរ ឬផ្លាស់ទីធាតុ ស្លាក និងអត្ថបទ។';
// Text was wrong (Tom, 2026-07-30): "click a node first to anchor it there" implied a two-click
// sequence (click node, THEN click to place), but placing near a node anchors it in that ONE click.
$ec_lang['lpn_mode_add_text']='របៀប៖ បន្ថែមអត្ថបទ។ ចុចលើផែនទីដើម្បីដាក់អត្ថបទមួយ។ ចុចជិតថ្នាំងមួយដើម្បីភ្ជាប់អត្ថបទនោះទៅថ្នាំងនោះ។ ប្ដូរទៅរបៀបជ្រើសរើសដើម្បីផ្លាស់ប្ដូរ ឬផ្លាស់ទីធាតុ ស្លាក និងអត្ថបទ។';
$ec_lang['lpn_mode_add_chain']='របៀប៖ ខ្សែសង្វាក់ថ្នាំង-បំពង់។ ចុចចំណុចមួយនៅលើផែនទីដើម្បីបន្ថែមថ្នាំង បន្ទាប់មកចុចចំណុចបន្ទាប់នីមួយៗដើម្បីបន្ថែមបំពង់ និងថ្នាំង។ ចុចថ្នាំងដែលមានស្រាប់ ដើម្បីបន្តពីវា។ ចុច Esc ដើម្បីបញ្ចប់ខ្សែសង្វាក់។ ប្ដូរទៅរបៀបជ្រើសរើសដើម្បីផ្លាស់ប្ដូរ ឬផ្លាស់ទីធាតុ ស្លាក និងអត្ថបទ។';
$ec_lang['lpn_mode_add_shape']='របៀប៖ បន្ថែមរូបគូរ។ ចុចចំណុចនីមួយៗ។ ចុចចំណុចចុងក្រោយម្ដងទៀត ឬចុច Enter ដើម្បីបញ្ចប់ ចុចចំណុចដំបូងដើម្បីបិទពហុកោណ។';
// Toolbar button tips (Tom, 2026-07-30): hover/tap explanations on the two buttons a new user is
// most likely to miss the point of -- that Select is what you use to edit/move things, and that a
// label itself can be dragged. Both economize on translation for later, per CLAUDE.md's tip-only
// whole-label-wrap convention -- the button itself is already the click target (no separate "?"
// glyph needed), so the tip goes straight on the button as a title, matched to the .ec-help class.
$ec_lang['lpn_tip_select']='ប្រើរបៀបនេះដើម្បីជ្រើសរើស ផ្លាស់ទី និងអូសធាតុ និងធាតុអត្ថបទលើផែនទី ឬរំកិលផែនទី។ នេះជារបៀបលំនាំដើម។ ចុច Esc ម្ដងដើម្បីបោះបង់សកម្មភាពដែលកំពុងធ្វើ ចុច Esc ម្ដងទៀតដើម្បីសម្អាតការជ្រើសរើស។';
// Edited by TGH 2026-09-07
$ec_lang['lpn_method_switch_confirm']='ការប្ដូរវិធីសាស្ត្រកកិតមិនផ្លាស់ប្ដូរលេខភាពក្រញ៉ោងដែលបានវាយបញ្ចូលរួចលើបំពង់របស់អ្នកទេ ហើយភាពក្រញ៉ោងសម្រាប់វិធីសាស្ត្រមួយគ្មានន័យសម្រាប់វិធីសាស្ត្រមួយទៀតឡើយ។ សូមត្រួតពិនិត្យបំពង់ទាំងអស់បន្ទាប់ពីនេះ។ ប្ដូរវាទោះជាយ៉ាងណា?';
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
$ec_lang['lpn_field_closed']='បិទ';
$ec_lang['lpn_field_closed_tip']='បិទបំពង់នេះ ដើម្បីកុំឲ្យទឹកអាចហូរកាត់វាបាន។ បំពង់នៅតែស្ថិតលើផែនទី និងរក្សាលេខទាំងអស់របស់វា ហើយអ្នកអាចបើកវាម្ដងទៀតបានគ្រប់ពេល។';
$ec_lang['lpn_field_x']='X';
$ec_lang['lpn_field_y']='Y';
// A geographic project's coordinates (Task 145). The SAME two rows as X and Y, in the vocabulary
// that project uses -- longitude is the x one and latitude the y one, which is the opposite order
// from the "lat, long" a person says out loud.
$ec_lang['lpn_field_lon']='បណ្ដោយ';
$ec_lang['lpn_field_lat']='ទទឹង';
// The two axes of a projected coordinate system, named as a surveyor names them. Read in PUBLIC
// order, northing first, which is the same order the latitude above is read in.
$ec_lang['lpn_field_northing']='ទិសខាងជើង';
$ec_lang['lpn_field_easting']='ទិសខាងកើត';
// layout: status strip. The one-line readout at the bottom of the map, where the full words
// spend most of the line. A surveyor reads these off a single letter; use your language's own.
$ec_lang['lpn_field_northing_abbr']='ជ';
$ec_lang['lpn_field_easting_abbr']='ក';
// layout: table heading, the Vertices column's order hint "(Lat/Lon|Lat/Lon|...)" (Tom, 2026-09-28).
// The short forms of Latitude and Longitude above, in a narrow column heading; use your language's
// own customary abbreviation.
$ec_lang['lpn_field_lat_abbr']='ទ';
$ec_lang['lpn_field_lon_abbr']='ប';
// Task 674: the coordinate rows on a node are typeable, so the six axis names above now label an
// INPUT as well as a readout. One tip for both boxes, because one sentence is true of both, and it
// states the thing a reader cannot see: a position is shared by every scenario, exactly as it is
// when the node is dragged.
$ec_lang['lpn_field_coord_tip']='វាយបញ្ចូលទីតាំងកូអរដោនេមួយ ដើម្បីដាក់ថ្នាំងនេះឲ្យបានច្បាស់លាស់។ នៅក្នុងសេណារីយ៉ូមួយ ទីតាំងនេះអនុវត្តតែក្នុងសេណារីយ៉ូនោះប៉ុណ្ណោះ ដូចការអូសវាដែរ; នៅក្នុង មូលដ្ឋាន វាដាក់ថ្នាំងនេះនៅគ្រប់សេណារីយ៉ូ។';
// Refused, and it says what the range is. Only a geographic project has one: Web Mercator has no
// finite y at the poles, so a latitude past the cut-off would put the node nowhere at all.
$ec_lang['lpn_coord_off_world']='នោះនៅក្រៅផែនទី។ រយៈទទឹង Pseudo Mercator មានចន្លោះពី -85.05 ដល់ 85.05 ហើយបណ្ដោយមានចន្លោះពី -180 ដល់ 180។';
$ec_lang['lpn_field_text_size']='កត្តាគុណទំហំ';
// **SHOW AT ALL ZOOM LEVELS** (Task 705). A Text object is authored content, so it ships exempt
// from the labeling threshold and this switch is how a note is made to fade out with the generated
// labels instead. Unticking it is the only way a Text object has ever hidden because of the zoom.
$ec_lang['lpn_field_text_all_zoom']='បង្ហាញនៅគ្រប់កម្រិតពង្រីកទាំងអស់';
$ec_lang['lpn_field_text_all_zoom_tip']='រក្សាអត្ថបទនេះនៅលើគំនូរ ទោះបីអ្នកបង្រួមឆ្ងាយប៉ុនណាក៏ដោយ។ ដកធីកវាចេញ ដើម្បីលាក់អត្ថបទជាមួយស្លាកផ្សេងទៀត នៅពេលទិដ្ឋភាពទូលាយជាងកម្រិតកំណត់ស្លាកដែលបានកំណត់នៅក្រោម ផែនទី។';
$ec_lang['lpn_tool_labels']='ស្លាក';
$ec_lang['lpn_labels_heading_node']='ស្លាកថ្នាំង';
$ec_lang['lpn_labels_heading_link']='ស្លាកតំណ';
// "Apply to all" beside each ID prefix (ROADMAP Task 345): an ID prefix normally governs only the assets
// you draw from now on, and this is the way to say "I meant the ones already here". {n} and
// {skipped} are whole numbers; {prefix} is the text the user typed.
$ec_lang['lpn_settings_apply_to_all']='អនុវត្តទៅគ្រប់ធាតុ';
$ec_lang['lpn_settings_apply_to_all_tip']='ធាតុគ្រប់មួយប្រភេទនេះដែលបានគូររួចហើយ មានបុព្វបទនៃលេខសម្គាល់របស់វាត្រូវបានជំនួសដោយអត្ថបទនេះ។ នីមួយៗរក្សាលេខនៅចុងលេខសម្គាល់របស់វា។ លេខសម្គាល់ដែលមិនបញ្ចប់ដោយលេខមិនត្រូវបានផ្លាស់ប្ដូរទេ។';
$ec_lang['lpn_confirm_apply_prefix']='ប្ដូរឈ្មោះធាតុ {n} ដើម្បីឲ្យលេខសម្គាល់របស់វាចាប់ផ្ដើមដោយ {prefix} មែនទេ? នីមួយៗរក្សាលេខនៅចុងលេខសម្គាល់របស់វា។';
$ec_lang['lpn_prefix_applied']='ធាតុដែលបានប្ដូរឈ្មោះ៖ {n}។ ធាតុដែលមិនបានផ្លាស់ប្ដូរ៖ {skipped}។';
$ec_lang['lpn_labels_suffix_gradient_tip']='អត្ថបទដែលបន្ថែមនៅក្រោយជម្រាលនៃការបាត់បង់ក្បាលទឹកលើស្លាកផែនទី។ កុំបញ្ចូលសញ្ញាភាគរយនៅទីនេះ។ វាត្រូវបានបន្ថែមដោយស្វ័យប្រវត្តិនៅពេលខ្នាតជាភាគរយ។';
$ec_lang['lpn_labels_separator']='អត្ថបទរវាងតម្លៃ';
$ec_lang['lpn_labels_separator_tip']='អត្ថបទរវាងតម្លៃមួយ និងតម្លៃបន្ទាប់នៅលើស្លាកមួយ។ លំនាំដើមជាចន្លោះមួយ។';
// The Drop column in the Labels box (ROADMAP Task 397; inverted by Task 445). Both tips say "1 is
// dropped first", because that one sentence is what the two columns share; what differs is WHAT the
// number orders, and each tip says which. Kept plain and short: these sit on a small box in a
// crowded row. 'lpn_labels_priority' is the term of art and is used only inside the two tips now --
// the column itself is headed by the word below.
$ec_lang['lpn_labels_priority']='លំដាប់ទម្លាក់';
// Edited by TGH 2026-09-07
// NAMES ALL THREE RULES, because they are not settable and so the tip is the only place a user can
// learn them (Tom, 2026-08-16). His own draft of this sentence said "lowest flow"; a flow is a link
// value and this box is on a node row, so it reads as demand here.
// Edited by TGH 2026-09-07
$ec_lang['lpn_labels_priority_node_tip']='លំដាប់ដែលតម្លៃត្រូវបានលុបចោល នៅពេលស្លាកមួយមិនសមនឹងទំហំ។ តម្លៃដែលមានលេខ 1 ត្រូវបានលុបចោលមុនគេ។ នៅពេលនៅសល់តម្លៃតែមួយ ហើយស្លាកពីរនៅតែត្រួតគ្នា ស្លាកមួយត្រូវបានលាក់៖ ស្លាកដែលមានតម្រូវការទាបជាង មានសម្ពាធនៅជិតកណ្ដាលជួរជាង ឬមានកម្ពស់ ឬក្បាលទឹកជិតនឹងតម្លៃរបស់ថ្នាំងជិតខាងជាង។';
// Column headings for the Labels box rows. Short because they sit over boxes 3.5 to 4.5 em wide, and
// the row's own field name is the wide column beside them.
$ec_lang['lpn_labels_col_before']='មុន';
$ec_lang['lpn_labels_col_after']='ក្រោយ';
$ec_lang['lpn_labels_col_decimals']='ខ្ទង់ទសភាគ';
// ---- R-326..R-334 (2026-09-26): Show order, Use units, the customer Drop column, the new rows ----
// "Show" heads the Show order column beside Drop (Tom, R-329: "I don't like that ID needs to
// display first, but also may need to drop first."). As short as "Drop" and for the same reason:
// it heads a box about three characters wide, and its tip carries the whole meaning.
$ec_lang['lpn_labels_show_tip']='លំដាប់ដែលតម្លៃលេចឡើងនៅលើស្លាកមួយ។ តម្លៃដែលមានលេខ 1 មកមុនគេ៖ នៅកំពូលនៃស្លាកដែលមានច្រើនជាន់ និងនៅដើមស្លាកមួយបន្ទាត់។';
// Tom's own words for the control (R-331: "a code or a toggle to 'Use units' for the After string").
// It heads a narrow column and names each row's tick box.
$ec_lang['lpn_labels_use_units']='ប្រើឯកតា';
$ec_lang['lpn_labels_use_units_tip']='ធីកដើម្បីបង្ហាញឯកតានៅក្នុងប្រអប់ បន្ទាប់ និងនៅលើស្លាក ហើយរក្សាវាឲ្យស្របគ្នានៅពេលឯកតាផ្លាស់ប្ដូរ។ ដកធីកចេញដើម្បីវាយបញ្ចូលអក្សរ បន្ទាប់ ផ្ទាល់ខ្លួនរបស់អ្នក។';
// EPANET's own name for a link's starting state, beside the Status row, which is the run's answer.
$ec_lang['lpn_labels_init_status']='ស្ថានភាពដំបូង';
// The Symbology index, reworked (Tom, R-333: "Node labels, Node colors, Link labels, Link colors,
// Customer"). The two label entries reuse lpn_labels_heading_node/_link.
$ec_lang['lpn_settings_sym_node_colors']='ពណ៌ថ្នាំង';
$ec_lang['lpn_settings_sym_link_colors']='ពណ៌តំណ';
$ec_lang['lpn_field_id']='លេខសម្គាល់';
$ec_lang['lpn_backdrop_menu']='រូបភាពផ្ទៃខាងក្រោយ…';
$ec_lang['lpn_backdrop_add']='បន្ថែម';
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
$ec_lang['lpn_backdrop_scale']='កំណត់មាត្រដ្ឋានដោយចុចចំណុច';
$ec_lang['lpn_backdrop_scale_entry']='កំណត់មាត្រដ្ឋានតាមឯកសារកូអរដោនេផែនទី ឬតាមទំហំភីកសែលមួយលើផែនទី';
// Scale FROM CURRENT, about a picked point (Tom, 2026-08-16). The relative sibling of the two
// absolute scale commands above: it changes the size by a factor and holds one point still, which
// is what the last stage of fitting an aerial photograph actually needs.
$ec_lang['lpn_backdrop_scale_from']='កំណត់មាត្រដ្ឋានពីទំហំបច្ចុប្បន្ន ជុំវិញចំណុចមួយដែលអ្នកជ្រើសរើស';
$ec_lang['lpn_backdrop_scale_from_prompt1']='ចុចលើចំណុចនៅលើរូបភាពផ្ទៃខាងក្រោយ ដែលគួរស្ថិតនៅកន្លែងដដែល។';
$ec_lang['lpn_backdrop_scale_from_prompt2']='កំណត់មាត្រដ្ឋានពីទំហំបច្ចុប្បន្នរបស់វា។ 1 រក្សាវាដដែល 1.1 ធ្វើឲ្យវាធំជាង 10% រីឯ 0.9 ធ្វើឲ្យវាតូចជាង 10%។';
$ec_lang['lpn_backdrop_scale_entry_prompt']='បញ្ចូលទំហំភីកសែលមួយលើផែនទី ឬបិទភ្ជាប់មាតិកាពេញលេញនៃឯកសារកូអរដោនេផែនទីសម្រាប់រូបភាព';
$ec_lang['lpn_backdrop_scale_entry_bad']='វាយបញ្ចូលលេខមួយសម្រាប់ទំហំភីកសែលមួយលើផែនទី ឬបិទភ្ជាប់ទាំងប្រាំមួយបន្ទាត់នៃឯកសារកូអរដោនេផែនទី។';
$ec_lang['lpn_backdrop_wld_bad']='ឯកសារកូអរដោនេផែនទីនេះបង្វិល ត្រឡប់ ឬលាតសន្ធឹងរូបភាពមិនស្មើគ្នា។ ផែនទីអាចផ្លាស់ទី និងប្តូរទំហំរូបភាពដោយកម្រិតដូចគ្នាទាំងពីរទិសប៉ុណ្ណោះ ដូច្នេះឯកសារនេះមិនត្រូវបានប្រើទេ។';
$ec_lang['lpn_backdrop_unreadable']='កម្មវិធីរុករករបស់អ្នកមិនអាចបង្ហាញរូបភាពនេះបានទេ។ សូមរក្សាទុកជា PNG ឬ JPEG រួចបញ្ចូលម្ដងទៀត។';
$ec_lang['lpn_backdrop_position']='ផ្លាស់ទី';
$ec_lang['lpn_backdrop_remove']='លុប';
$ec_lang['lpn_backdrop_remove_confirm']='លុបរូបភាពផ្ទៃខាងក្រោយមែនទេ?';
// **THE WORLD MAP BEHIND A GRID DRAWING** (Task 646). Tom's own sentence is the tip, because the
// point of these rows is that the project's own numbers are untouched, which is the whole of what
// separates this from the placement wizard that converts a project.
// **ONE ROW WITH A SUBMENU, BUILT TO MATCH Background image** (Tom, 2026-09-18: *"Change Map,
// Custom georeference to Map, World map... (to be parallel with Background image). And can it have
// a submenu with Attach (at top), Move, Scale by picking, Scale from the current size..., Detach,
// similar to the Background map submenu."*). The two rows this replaces named the WIZARD and named
// the UNDOING of it, which is a pair of commands rather than a thing; a picture behind the drawing
// and a map behind the drawing are the same kind of thing to a reader, so they read the same way.
$ec_lang['lpn_map_attach_menu']='ផែនទីពិភពលោក…';
$ec_lang['lpn_map_attach_tip']='ភ្ជាប់ផែនទីពិភពលោកទៅគម្រោងនេះ ដោយមិនផ្លាស់ប្ដូរវាតាមមធ្យោបាយផ្សេងទៀតទេ។';
$ec_lang['lpn_map_attach_add']='ភ្ជាប់';
$ec_lang['lpn_map_attach_readjust']='លៃតម្រូវឡើងវិញ';
$ec_lang['lpn_map_attach_readjust_tip']='ត្រឡប់ទៅជំហានទី 2 នៃដំណើរការភ្ជាប់ផែនទី។';
$ec_lang['lpn_map_attach_scale_from']='ធ្វើមាត្រដ្ឋានពីទំហំបច្ចុប្បន្ន…';
$ec_lang['lpn_map_attach_scale_from_prompt']='ធ្វើមាត្រដ្ឋានផែនទីពីទំហំបច្ចុប្បន្នរបស់វា ជុំវិញកណ្ដាលគំនូររបស់អ្នក។ 1 រក្សាវាដដែល 1.1 ធ្វើឲ្យវាធំជាង 10% 0.9 ធ្វើឲ្យវាតូចជាង 10%។';
$ec_lang['lpn_map_attach_scale_from_bad']='វាយបញ្ចូលលេខតែមួយធំជាងសូន្យ។';
$ec_lang['lpn_map_attach_scale_from_done']='ផែនទីត្រូវបានប្ដូរទំហំ ហើយគំនូររបស់អ្នក និងកូអរដោនេគ្រប់មួយនៅក្នុងវានៅដដែលយ៉ាងពិតប្រាកដ។';
$ec_lang['lpn_map_attach_none']='មិនទាន់មានផែនទីពិភពលោកភ្ជាប់ទៅគម្រោងនេះនៅឡើយទេ។ សូមប្រើ ផែនទី, ផែនទីពិភពលោក, ភ្ជាប់ មុនសិន។';
$ec_lang['lpn_map_attach_remove']='ផ្ដាច់';
$ec_lang['lpn_map_attach_remove_tip']='ផ្ដាច់ផែនទីពិភពលោក។ មិនប៉ះពាល់ដល់បណ្ដាញទេ។';
$ec_lang['lpn_map_attach_done']='ឥឡូវនេះផែនទីពិភពលោកត្រូវបានបង្ហាញនៅពីក្រោយគំនូរ ហើយគម្រោងមិនផ្លាស់ប្ដូរទេ។ ប្រើ ផែនទី, ផែនទីពិភពលោក, ផ្ដាច់ ដើម្បីដកវាចេញ។';
// Edited by TGH 2026-10-07
$ec_lang['lpn_map_attach_removed']='ផែនទីពិភពលោកត្រូវបានផ្ដាច់ ហើយបណ្ដាញមិនត្រូវបានប៉ះពាល់ទេ។';
// **THE CUSTOM GEOREFERENCE WIZARD, IN TOM'S OWN THREE STEPS** (2026-09-18, and
// dev/tom-coordinate-vocabulary-2026-09-16.md). Georeferencing here means attaching the world map,
// never converting a coordinate, so every sentence below says what stays still as well as what
// moves: the drawing does not move, the ground does.
$ec_lang['lpn_mapgeo_intro']='គំនូរស្ថិតនៅលើផែនទីនៃពិភពលោកទាំងមូល ក្នុងមហាសមុទ្រត្រង់ទទឹងសូន្យ និងបណ្ដោយសូន្យ។ រកទីតាំងគម្រោងជាមុនសិន៖ អូស និងពង្រីកផែនទីនៅពីក្រោយគំនូរ ស្វែងរកឈ្មោះកន្លែង ឬបញ្ចូលទទឹង និងបណ្ដោយ។ គំនូរខ្លួនវាមិនផ្លាស់ទីទេ។';
$ec_lang['lpn_mapgeo_step1']='ជំហានទី 1 នៃ 2៖ រកទីតាំងគម្រោង';
$ec_lang['lpn_mapgeo_step2']='ជំហានទី 2 នៃ 2៖ ដាក់ផែនទីឲ្យសមនឹងគំនូររបស់អ្នក';
$ec_lang['lpn_mapgeo_hint1']='អូស និងពង្រីកផែនទីនៅពីក្រោយគំនូរ ឬស្វែងរកទីកន្លែង ឬបញ្ចូលទទឹង និងបណ្ដោយ។ បន្ទាប់មកចុច ដាក់ប្រហែល។';
$ec_lang['lpn_mapgeo_readjust_intro']='គំនូរស្ថិតនៅកន្លែងដែលអ្នកបានដាក់វាចុងក្រោយ។ ដើម្បីផ្លាស់ទីវាទៅកន្លែងផ្សេង សូមអូស និងពង្រីកផែនទីនៅពីក្រោយគំនូរ ស្វែងរកឈ្មោះកន្លែង ឬបញ្ចូលទទឹង និងបណ្ដោយ។ គំនូរខ្លួនវាមិនផ្លាស់ទីទេ។';
$ec_lang['lpn_mapgeo_hint2']='អូសកន្លែងណាមួយដើម្បីរអិលផែនទីនៅក្រោមគំនូររបស់អ្នក។ គំនូររបស់អ្នក និងកូអរដោនេគ្រប់មួយនៅក្នុងវានៅតែនៅកន្លែងដដែលយ៉ាងពិតប្រាកដ។ ចុច តម្រៀបភូមិសាស្ត្រនៅទីនេះ នៅពេលផែនទីត្រឹមត្រូវហើយ។';
$ec_lang['lpn_mapgeo_gestures']='ការពង្រីកផ្លាស់ទីគំនូរ និងផែនទីជាមួយគ្នា ដើម្បីបង្ហាញពីរបៀបដែលពួកវាតម្រឹមគ្នា។ ការអូសផ្លាស់ទីតែផែនទី។';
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
$ec_lang['lpn_mapgeo_dial_turn']='បង្វិលផែនទី';
$ec_lang['lpn_mapgeo_dial_turn_read']='{d} អង្សា';
$ec_lang['lpn_mapgeo_dial_size']='ទំហំផែនទី';
$ec_lang['lpn_mapgeo_dial_size_read']='{f} ដង';
$ec_lang['lpn_mapgeo_dial_help']='អូសរបារទាំងពីរ ឬបញ្ចូលលេខក្នុងប្រអប់ខាងលើវា ដើម្បីធ្វើឲ្យផែនទីធំ ឬតូចជាង និងបង្វិលវា។ កណ្ដាលនៃរបារនីមួយៗរក្សាការសម្របពីជំហានទី 1 ដូច្នេះទំហំ 1 និងការបង្វិល 0 មានន័យថាគ្មានការផ្លាស់ប្ដូរ។ គ្រាប់ចុចព្រួញដំណើរការលើទាំងពីរ។';
$ec_lang['lpn_mapgeo_place']='ដាក់ប្រហែល';
$ec_lang['lpn_mapgeo_finish']='តម្រៀបភូមិសាស្ត្រនៅទីនេះ';
$ec_lang['lpn_mapgeo_cancelled']='ផែនទីពិភពលោកត្រូវបានស្ដារទៅទីតាំងមុនរបស់វា ហើយគំនូរមិនត្រូវបានផ្លាស់ទីទេ។';
$ec_lang['lpn_mapgeo_locked']='បញ្ចប់ជាមួយប៊ូតុង តម្រៀបភូមិសាស្ត្រនៅទីនេះ ឬចុច បោះបង់ មុននឹងប្ដូរគម្រោង ឬរក្សាទុក។ ផែនទីពិភពលោកនៅតែកំពុងត្រូវបានដាក់។';
$ec_lang['lpn_backdrop_scale_prompt1']='ចុចពីរចំណុចលើរូបភាពផ្ទៃខាងក្រោយ ដូចជាចុងទាំងពីរនៃរបារមាត្រដ្ឋាន។ បន្ទាប់មកវាយចម្ងាយពិតប្រាកដរវាងចំណុចទាំងពីរ។';
$ec_lang['lpn_backdrop_scale_prompt2']='ចម្ងាយពិតប្រាកដរវាងចំណុចទាំងពីរ';
// Tom's own wording, 2026-08-16. "Base point" is the drafting term and it is what the second step
// then has a destination FOR; "any point on the background image" did not say that the two steps are
// one move. The second names the panel it is about to show, so the alert and the panel read as one
// step rather than two.
$ec_lang['lpn_backdrop_position_prompt1']='ចុចចំណុចគោល (លើរូបភាព) សម្រាប់ការផ្លាស់ទី។';
$ec_lang['lpn_backdrop_position_prompt2']='ជ្រើសរើសវិធីសម្រាប់ចំណុចគោលដៅ រួចចុច បន្ត។';
// The standing "you are in the middle of something" bar, shown while a background-image scale or
// move is waiting for a click. It carries the only visible way out of that state.
$ec_lang['lpn_backdrop_busy']='កំពុងកែសម្រួលរូបភាពផ្ទៃខាងក្រោយ។';
$ec_lang['lpn_backdrop_target_label']='ផ្លាស់ទីចំណុចនោះទៅ៖';
$ec_lang['lpn_backdrop_target_node']='ថ្នាំងមួយ';
$ec_lang['lpn_backdrop_target_free']='ចំណុចណាមួយលើផែនទី';
$ec_lang['lpn_backdrop_target_coords']='កូអរដោនេដែលអ្នកវាយបញ្ចូល';
$ec_lang['lpn_backdrop_coords_prompt']='វាយ X,Y ដែលចំណុចនោះគួរផ្លាស់ទីទៅ';
$ec_lang['lpn_backdrop_continue']='បន្ត';
// "Settings" rather than Tools -> Options (Windows) or Preferences (Mac): nobody has ever settled
// this one, and of the three, Settings is the word a person is most likely to look for first.
// One key for the toolbar button, the Project menu row and the Settings box's own title (Task 699).
$ec_lang['lpn_tool_settings']='ការកំណត់';
$ec_lang['lpn_settings_show_titles']='បង្ហាញចំណងជើងទំព័រ';
// Edited by TGH 2026-09-07
// The link that rides on the headings themselves (Tom's 2026-09-08 worklist). It throws the switch AND opens the
// box at the row that holds it, so the way back is learned in the same gesture.
$ec_lang['lpn_hide_titles']='លាក់ចំណងជើងទាំងនេះ';
// The Settings row that turns the selection bubble back on. Its sibling checkbox lives in the
// bubble and reads 'Show this'; this one has to name what it is talking about.
$ec_lang['lpn_settings_area_hint']='បង្ហាញជំនួយការជ្រើសរើស';
$ec_lang['lpn_settings_area_hint_tip']='បង្ហាញការជំរុញលើផែនទីដែលផ្ដល់ជំហានបន្ទាប់ ខណៈអ្នកកំពុងជ្រើសរើសតំបន់។';
$ec_lang['lpn_settings_hover_card']='បង្ហាញលក្ខណៈសម្បត្តិទាំងអស់ពេលដាក់ទ្រនិចពីលើ';
$ec_lang['lpn_settings_hover_card_tip']='ដាក់ទ្រនិចលើថ្នាំង តំណ ឬអតិថិជន ដើម្បីមើលលក្ខណៈសម្បត្តិទាំងអស់របស់វា ដែលមានទ្រង់ទ្រាយតាមការកំណត់ក្នុង ការកំណត់ នៅមាត្រដ្ឋានណាក៏បាន មិនថាស្លាកសមលើផែនទីឬអត់។ នេះគឺជាការកំណត់សម្រាប់កម្មវិធីរុករកនេះ មិនមែនសម្រាប់គម្រោងទេ។';
// Task 805 (Tom, 2026-10-15, R-396: "It would be good to be able to hide the amber override
// indicators from the map. Maybe a Map, Clean map button is a good idea after all"). The rings'
// own switch, in Settings, Map and page, Page; and the Map menu row that hides them with the
// controls over the drawing. Both are browser settings.
$ec_lang['lpn_settings_override_marks']='បង្ហាញសញ្ញាតម្លៃផ្ទាល់ខ្លួនលើផែនទី';
$ec_lang['lpn_settings_override_marks_tip']='បង្ហាញរង្វង់ពណ៌លឿងទុំលើធាតុដែលមានតម្លៃផ្ទាល់ខ្លួនក្នុងសេណារីយ៉ូដែលបើក និងរង្វង់ខ្សែដាច់ពណ៌ប្រផេះលើធាតុដែលទទួលមរតកមួយ។ ផ្ទាំងតារាងសម្គាល់តម្លៃផ្ទាល់ខ្លួនទាំងពីរករណី។ ផែនទី, ផែនទីស្អាត លាក់រង្វង់ខណៈវាត្រូវបានធីក។ នេះគឺជាការកំណត់សម្រាប់កម្មវិធីរុករកនេះ មិនមែនសម្រាប់គម្រោងទេ។';
$ec_lang['lpn_clean_map']='ផែនទីស្អាត';
$ec_lang['lpn_clean_map_tip']='បានធីក៖ ប៊ូតុងពង្រីក ប៊ូតុងផែនទីផ្លូវ និងផ្កាយរណប បន្ទាត់ របៀប សារ និងប៊ូតុង សារ ប៊ូតុងមតិយោបល់ និងរង្វង់តម្លៃផ្ទាល់ខ្លួន ត្រូវបានលាក់។ បានដោះធីក៖ ពួកវាត្រូវបានបង្ហាញ។ មានតែសារដែលនិយាយថាការដំណើរការមិនមានចម្លើយប៉ុណ្ណោះដែលនៅលើផែនទី។ សារដែលបានលាក់នៅតែត្រូវបានរក្សា ហើយ សារ បង្ហាញពួកវាម្ដងទៀតពេលនេះត្រូវបានដោះធីក។ នេះគឺជាការកំណត់សម្រាប់កម្មវិធីរុករកនេះ មិនមែនសម្រាប់គម្រោងទេ។';
$ec_lang['lpn_settings_theme']='ស្បែកទំព័រ';
$ec_lang['lpn_settings_theme_tip']='ជ្រើសរើសរូបរាងនៃទំព័រ៖ ពណ៌របស់វា និងក្នុងស្បែកខ្លះ រូបរាង និងអក្សររបស់វា។ កាតនីមួយៗបង្ហាញស្បែកលើទំព័រនេះមុនពេលត្រូវបានជ្រើសរើស។ ប្រព័ន្ធ ធ្វើតាមការកំណត់របស់ឧបករណ៍។ លើអេក្រង់ ផែនទីក៏ធ្វើតាមស្បែកដែរ ទំព័របោះពុម្ព រូបថតអេក្រង់ និងឯកសារនាំចេញត្រូវបានគូរជា ភ្លឺ ជានិច្ច។ នេះគឺជាការកំណត់សម្រាប់កម្មវិធីរុករកនេះ មិនមែនសម្រាប់គម្រោងទេ។';
$ec_lang['lpn_theme_system']='ប្រព័ន្ធ';
$ec_lang['lpn_theme_light']='ភ្លឺ';
$ec_lang['lpn_theme_dark']='ងងឹត';
$ec_lang['lpn_settings_id_prefixes']='បុព្វបទលេខសម្គាល់';
// NEVER "Starting values" (Tom, 2026-08-19: "The problem is that it's misleading"). These are what
// a NEW asset is created with; "starting" reads as the initial condition of a run, which on a
// page that now has a duration and a clock is a different thing entirely -- and a tank really does
// have one. The heading is the bare word because it sits inside the "New assets" section; the
// three push strings below it stopped saying "starting values" in sprint 438's Wave 0, which found
// them still carrying the rejected wording.
$ec_lang['lpn_settings_defaults']='តម្លៃពេលបង្កើតថ្មី';
$ec_lang['lpn_settings_defaults_note']='ប្រើសម្រាប់ធាតុដែលអ្នកបង្កើតចាប់ពីពេលនេះតទៅ។ ធាតុដែលមានស្រាប់មិនផ្លាស់ប្ដូរទេ។';
$ec_lang['lpn_settings_push_note']='មានតែលក្ខណៈសម្បត្តិដែលស្លាករបស់វាកំពុងបង្ហាញឥឡូវនេះប៉ុណ្ណោះដែលត្រូវបានអនុវត្ត។';
$ec_lang['lpn_settings_push_btn']='អនុវត្តតម្លៃចាប់ផ្ដើមទៅធាតុទាំងអស់';
$ec_lang['lpn_push_confirm']='ជំនួសលក្ខណៈសម្បត្តិទាំងនេះនៅលើធាតុដែលមានស្រាប់ទាំងអស់ដោយតម្លៃដែលបានកំណត់សម្រាប់ធាតុថ្មីឥឡូវនេះមែនទេ? តម្លៃដែលអ្នកបានបញ្ចូលនឹងត្រូវបានសរសេរជាន់។ សកម្មភាពនេះអាចត្រឡប់ក្រោយបាន។';
$ec_lang['lpn_push_properties']='លក្ខណៈសម្បត្តិ៖';
$ec_lang['lpn_push_assets']='ថ្នាំង និងបំពង់៖';
$ec_lang['lpn_push_none_displayed']='គ្មានតម្លៃចាប់ផ្ដើមណាមួយកំពុងបង្ហាញជាស្លាកឥឡូវនេះទេ ដូច្នេះគ្មានអ្វីត្រូវអនុវត្តទេ។ បើកស្លាកសម្រាប់លក្ខណៈសម្បត្តិដែលអ្នកចង់បាននៅក្នុងបន្ទះស្លាក រួចសាកល្បងម្ដងទៀត។';
$ec_lang['lpn_push_nothing']='គ្មានធាតុមានស្រាប់ណាមួយមានលក្ខណៈសម្បត្តិណាមួយក្នុងចំណោមដែលកំពុងអនុវត្តទេ។';
$ec_lang['lpn_push_no_change']='ធាតុគ្រប់យ៉ាងមានតម្លៃទាំងនេះរួចហើយ ដូច្នេះគ្មានអ្វីនឹងផ្លាស់ប្ដូរទេ។';
// ---- Custom properties (ROADMAP Task 636) ----
// A field the user invents, designed one row at a time in Settings > Assets, and then carried by
// every asset kind the row applies to. The key a document stores is ALWAYS namespaced, so a custom
// property can never collide with a built-in field; the visible key is what the reader types and
// the prefix is added for them.
$ec_lang['lpn_settings_custom_props']='លក្ខណៈសម្បត្តិផ្ទាល់ខ្លួន';
// **THE HEADING'S OWN TIP, AND IT IS TOM'S SENTENCE** (2026-09-13, revision 1 of eleven): it says
// what a custom property is FOR and that it behaves like every other property, which is the whole
// of what a reader needs before opening the design table.
$ec_lang['lpn_settings_custom_props_note']='លក្ខណៈសម្បត្តិកំណត់ដោយអ្នកប្រើ។ រក្សាទុកជាមួយគម្រោង និងសេណារីយ៉ូ ដូចលក្ខណៈសម្បត្តិផ្សេងទៀតទាំងអស់។';
$ec_lang['lpn_cp_design']='ការរចនា';
$ec_lang['lpn_cp_design_tip']='មួយជួរក្នុងមួយលក្ខណៈសម្បត្តិផ្ទាល់ខ្លួន ហើយនីមួយៗបើកឲ្យបង្ហាញ៖ លេខសម្គាល់, ស្លាក, អនុវត្តចំពោះ, ផ្ទៀងផ្ទាត់ជា, អនុញ្ញាត ឬដាក់កម្រិត, វាលអក្សរដែលដាក់ឈ្មោះដោយជម្រើសនោះ, ដែនកំណត់ចំនួនតួអក្សរទាប, ដែនកំណត់ចំនួនតួអក្សរខ្ពស់, ដែនកំណត់ទាប, ដែនកំណត់ខ្ពស់។';
$ec_lang['lpn_cp_add']='បន្ថែមលក្ខណៈសម្បត្តិផ្ទាល់ខ្លួន';
$ec_lang['lpn_cp_add_tip']='បន្ថែមជួរមួយទៅតារាងរចនា ហើយបើកវាសម្រាប់ការកែសម្រួល។';
$ec_lang['lpn_cp_remove_tip']='លុបលក្ខណៈសម្បត្តិផ្ទាល់ខ្លួននេះចេញពីបញ្ជីលក្ខណៈសម្បត្តិផ្ទាល់ខ្លួន។ តម្លៃដែលបានវាយបញ្ចូលរួចហើយលើធាតុនៅតែស្ថិតក្នុងគម្រោង ហើយត្រឡប់មកវិញប្រសិនបើលក្ខណៈសម្បត្តិដែលមានសោដូចគ្នាត្រូវបានកំណត់ម្ដងទៀត។';
$ec_lang['lpn_cp_none']='មិនទាន់មានលក្ខណៈសម្បត្តិផ្ទាល់ខ្លួនណាមួយត្រូវបានរចនានៅឡើយទេ។';
$ec_lang['lpn_cp_unnamed']='មិនទាន់មានឈ្មោះនៅឡើយទេ';
// **EVERY COLUMN TIP LEADS WITH THE NAME OF ITS COLUMN** (Tom, 2026-09-13, revision 4). The heading
// above it is truncated to keep twenty rows readable at once, so the tip is the only place the
// full name of the column is ever written out.
$ec_lang['lpn_cp_key']='លេខសម្គាល់';
$ec_lang['lpn_cp_key_tip']='លេខសម្គាល់៖ លក្ខណៈសម្បត្តិមួយត្រូវបានរក្សាទុកក្រោមឈ្មោះនេះ។ គ្មានចន្លោះស្រកត្រូវបានអនុញ្ញាតទេ ហើយបុព្វបទមួយត្រូវបានបន្ថែមឲ្យអ្នកដោយស្វ័យប្រវត្តិ ដូច្នេះលេខសម្គាល់របស់អ្នកមិនអាចប៉ះទង្គិចជាមួយវាលដែលមានស្រាប់បានឡើយ។';
$ec_lang['lpn_cp_label']='ស្លាក';
$ec_lang['lpn_cp_label_tip']='ស្លាក៖ បង្ហាញនៅក្នុងប្រអប់លក្ខណៈសម្បត្តិ នៅក្នុង រក និងនៅក្បាលជួរឈរតារាង។';
$ec_lang['lpn_cp_applies']='អនុវត្តចំពោះ';
$ec_lang['lpn_cp_applies_tip']='អនុវត្តចំពោះ៖ បញ្ជីបុព្វបទលេខសម្គាល់ដែលបំបែកដោយក្បៀស សម្រាប់ធាតុដែលប្រើលក្ខណៈសម្បត្តិនេះ ដូចជា J,L,R។';
$ec_lang['lpn_cp_validate']='ផ្ទៀងផ្ទាត់ជា';
$ec_lang['lpn_cp_validate_tip']='ផ្ទៀងផ្ទាត់ជា៖ ទម្រង់ដែលតម្លៃត្រឹមត្រូវត្រូវតែមាន។ ច្បាប់អក្សរធំតូចអនុវត្តចំពោះអក្ខរក្រមអង់គ្លេសប៉ុណ្ណោះ។ ជ្រើសរើស កុំផ្ទៀងផ្ទាត់ ដើម្បីទទួលយកតម្លៃណាមួយ។';
$ec_lang['lpn_cp_restrict']='ដាក់កម្រិតតួអក្សរទាំងនេះ';
$ec_lang['lpn_cp_restrict_tip']='ដាក់កម្រិតតួអក្សរទាំងនេះ៖';
$ec_lang['lpn_cp_allow_tip']='អនុញ្ញាតតែតួអក្សរទាំងនេះ៖';
$ec_lang['lpn_cp_characters_tip']='"@" មានន័យថាអក្សរណាមួយ; "#" មានន័យថាខ្ទង់លេខណាមួយ ហើយអ្នកត្រូវរាយ "-", ".", និង "," ដោយឡែកពីគ្នា ប្រសិនបើវាត្រូវបានអនុញ្ញាត; ហើយចន្លោះណាមួយត្រូវនៅរវាងតួអក្សរផ្សេងទៀត។';
$ec_lang['lpn_cp_restrict_mode']='អនុញ្ញាត ឬដាក់កម្រិត';
$ec_lang['lpn_cp_restrict_mode_tip']='អនុញ្ញាត ឬដាក់កម្រិត៖ តួអក្សរដែលបានផ្ដល់ ជាតួដែលតម្លៃមួយអាចប្រើបានតែប៉ុណ្ណោះ ឬតួដែលវាមិនអាចប្រើបានឡើយ។';
$ec_lang['lpn_cp_restrict_allow']='អនុញ្ញាតតែតួអក្សរទាំងនេះ';
$ec_lang['lpn_cp_minlength']='ដែនកំណត់ចំនួនតួអក្សរទាប';
$ec_lang['lpn_cp_minlength_tip']='ដែនកំណត់ចំនួនតួអក្សរទាប៖ ការវាយបញ្ចូលខ្លីជាងនេះនឹងត្រូវបានសម្គាល់ ដែលជាមធ្យោបាយអ្នករកឃើញការវាយបញ្ចូលទទេ និងពាក់កណ្ដាល។';
$ec_lang['lpn_cp_length']='ដែនកំណត់ចំនួនតួអក្សរខ្ពស់';
$ec_lang['lpn_cp_length_tip']='ដែនកំណត់ចំនួនតួអក្សរខ្ពស់៖ ការវាយបញ្ចូលវែងជាងនេះនឹងត្រូវបានសម្គាល់។';
$ec_lang['lpn_cp_low']='ដែនកំណត់ទាប';
$ec_lang['lpn_cp_low_tip']='ដែនកំណត់ទាប៖ នេះជាតម្លៃតូចបំផុតដែលអ្នករំពឹងទុក។ លេខត្រូវបានប្រៀបធៀបជាលេខ ហើយអត្ថបទត្រូវបានប្រៀបធៀបតាមលំដាប់វចនានុក្រម។';
$ec_lang['lpn_cp_high']='ដែនកំណត់ខ្ពស់';
$ec_lang['lpn_cp_high_tip']='ដែនកំណត់ខ្ពស់៖ នេះជាតម្លៃធំបំផុតដែលអ្នករំពឹងទុក។ លេខត្រូវបានប្រៀបធៀបជាលេខ ហើយអត្ថបទត្រូវបានប្រៀបធៀបតាមលំដាប់វចនានុក្រម។';
$ec_lang['lpn_cp_val_none']='កុំផ្ទៀងផ្ទាត់';
// **TWO NUMERIC TYPES, TOLD APART BY THE DECIMAL MARK** (Tom, 2026-09-13, revision 11: *"make
// Number into 'Number .', and add also a 'Number ,'"*). The separator is shown rather than named,
// so the option reads the same in every language this suite ships in.
$ec_lang['lpn_cp_val_number']='លេខ .';
$ec_lang['lpn_cp_val_number_comma']='លេខ ,';
$ec_lang['lpn_cp_val_integer']='លេខគត់';
$ec_lang['lpn_cp_val_upper']='អក្សរធំទាំងអស់';
$ec_lang['lpn_cp_val_camel']='camelCase';
$ec_lang['lpn_cp_val_pascal']='PascalCase';
$ec_lang['lpn_cp_val_snake']='snake_case';
$ec_lang['lpn_cp_val_hyphen']='hyphen-case';
// **A VALUE THAT BREAKS ITS OWN DESIGN IS FLAGGED AND KEPT** (Tom, 2026-09-13). Tightening a limit
// is a way of asking a question about the data, so nothing is ever cleared or refused: the value
// stays exactly as it was typed and says what is wrong with it.
$ec_lang['lpn_cp_flag']='{label}៖ {reason} តម្លៃនេះនៅតែដដែលដូចអ្នកបានវាយបញ្ចូល។';
$ec_lang['lpn_valwarn_diameter']='អង្កត់ផ្ចិតបំពង់ ឬវ៉ាល់ជាធម្មតាស្ថិតនៅចន្លោះ {min} និង {max} {unit}។ សូមពិនិត្យលេខ និងខ្នាតអង្កត់ផ្ចិត។';
$ec_lang['lpn_valwarn_hw']='តម្លៃ C របស់ Hazen-Williams ជាធម្មតាស្ថិតនៅចន្លោះ {min} និង {max}។ លេខនៅក្រៅជួរនោះច្រើនតែជាភាពរដិបរដុបសម្រាប់វិធីសាស្ត្រកកិតផ្សេង។';
$ec_lang['lpn_valwarn_manning']='តម្លៃ n របស់ Manning ជាធម្មតាស្ថិតនៅចន្លោះ {min} និង {max}។ លេខនៅក្រៅជួរនោះច្រើនតែជាភាពរដិបរដុបសម្រាប់វិធីសាស្ត្រកកិតផ្សេង។';
$ec_lang['lpn_valwarn_dw']='ភាពរដិបរដុបរបស់ Darcy-Weisbach ជាធម្មតាធំជាង 0 និងមិនលើស {max} {unit}។ លេខធំជាងនេះច្រើនតែជា C របស់ Hazen-Williams ឬ n របស់ Manning។';
$ec_lang['lpn_valwarn_positive']='EPANET មិនទទួលយកលេខសូន្យ ឬលេខអវិជ្ជមាននៅទីនេះទេ។';
$ec_lang['lpn_valwarn_negative']='EPANET មិនទទួលយកលេខអវិជ្ជមាននៅទីនេះទេ។';
$ec_lang['lpn_valwarn_tank_levels']='EPANET មិនទទួលយកធុងទឹកនេះទេ។ ជម្រៅទឹកទាបបំផុតមិនត្រូវលើសពីជម្រៅទឹក ហើយជម្រៅទឹកមិនត្រូវលើសពីជម្រៅទឹកខ្ពស់បំផុតទេ។';
$ec_lang['lpn_cp_bad_number']='តម្លៃនេះមិនមែនជាលេខតាមដែលលក្ខណៈសម្បត្តិនេះទាមទារឡើយ។';
$ec_lang['lpn_cp_bad_integer']='តម្លៃនេះមិនមែនជាលេខគត់តាមដែលលក្ខណៈសម្បត្តិនេះទាមទារឡើយ។';
$ec_lang['lpn_cp_bad_case']='តម្លៃនេះមិនមែនជាអក្សរធំទាំងអស់តាមដែលលក្ខណៈសម្បត្តិនេះទាមទារឡើយ។';
$ec_lang['lpn_cp_bad_chars']='តម្លៃនេះប្រើតួអក្សរដែលលក្ខណៈសម្បត្តិនេះមិនអនុញ្ញាត។';
$ec_lang['lpn_cp_bad_space']='ចន្លោះស្រកត្រូវបានអនុញ្ញាតតែនៅចន្លោះតួអក្សរផ្សេងទៀតប៉ុណ្ណោះ។';
$ec_lang['lpn_cp_bad_minlength']='តម្លៃនេះខ្លីជាងអ្វីដែលលក្ខណៈសម្បត្តិនេះអនុញ្ញាត។';
$ec_lang['lpn_cp_bad_length']='តម្លៃនេះវែងជាងអ្វីដែលលក្ខណៈសម្បត្តិនេះអនុញ្ញាត។';
$ec_lang['lpn_cp_bad_low']='តម្លៃនេះទាបជាងដែនកំណត់ទាបនៃលក្ខណៈសម្បត្តិនេះ។';
$ec_lang['lpn_cp_bad_high']='តម្លៃនេះខ្ពស់ជាងដែនកំណត់ខ្ពស់នៃលក្ខណៈសម្បត្តិនេះ។';
$ec_lang['lpn_cp_key_needed']='សូមផ្ដល់លេខសម្គាល់មួយដែលគ្មានចន្លោះស្រកឲ្យលក្ខណៈសម្បត្តិផ្ទាល់ខ្លួននេះ។';
$ec_lang['lpn_cp_key_taken']='លក្ខណៈសម្បត្តិផ្ទាល់ខ្លួនផ្សេងទៀតកំពុងប្រើលេខសម្គាល់នោះរួចហើយ។';
// ---- Scenarios (ROADMAP Task 184) ----
// A project holds one drawing and a list of scenarios. Base is the drawing itself; every other
// scenario is nothing but a set of values of its own, laid over Base.
// "Own values", not "overrides": the readout sits in an 11px status strip beside the units, and the
// question it answers is how much of this scenario is its own rather than inherited.
$ec_lang['lpn_scenario_label']='សេណារីយ៉ូ';
$ec_lang['lpn_scenario_base']='មូលដ្ឋាន';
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
$ec_lang['lpn_scenario_overrides']='ចំនួនតម្លៃផ្ទាល់ខ្លួន';
// ROADMAP Task 512. The amber ring was designed, correct, and silent: two independent users read it
// as a stuck highlight they could not turn off. These two strings are the ring's own explanation and
// the readout's, so neither requires clicking the element to find out what is going on.
// {name} is the active scenario's display name -- the ring is a fact about WHICH SCENARIO is
// showing, not a state of the element, and naming the scenario is what makes that recoverable.
$ec_lang['lpn_scenario_mark_tip']='រង្វង់ពណ៌លឿងទុំមានន័យថាធាតុនេះមានតម្លៃផ្ទាល់ខ្លួនក្នុងសេណារីយ៉ូ {name}។';
$ec_lang['lpn_scenario_mark_inh_tip']='រង្វង់ខ្សែដាច់ពណ៌ប្រផេះមានន័យថាសេណារីយ៉ូ {name} ទទួលមរតកតម្លៃផ្ទាល់ខ្លួនសម្រាប់ធាតុនេះពីសេណារីយ៉ូមេ ឬជម្រើសជំនួសរបស់វា។';
$ec_lang['lpn_scenario_overrides_tip']='តម្លៃផ្ទាល់ខ្លួននីមួយៗត្រូវបានសម្គាល់លើផែនទីដោយរង្វង់ពណ៌លឿងទុំ។ ប្ដូរទៅ {base} ឬសេណារីយ៉ូមេផ្សេងទៀតដើម្បីមើលគំនូរដោយគ្មានពួកវា។';
$ec_lang['lpn_scenario_menu']='សេណារីយ៉ូ';
$ec_lang['lpn_scenario_tip']='សំណុំតម្លៃដែលគំនូរកំពុងបង្ហាញ និងទំព័រកំពុងដោះស្រាយឥឡូវនេះ។ ចុចដើម្បីប្ដូរសេណារីយ៉ូ ឬដើម្បីបន្ថែម ប្ដូរឈ្មោះ ឬលុបមួយ។';
$ec_lang['lpn_scenario_new']='សេណារីយ៉ូថ្មី…';
$ec_lang['lpn_scenario_new_name']='សេណារីយ៉ូ {n}';
$ec_lang['lpn_scenario_prompt_name']='ឈ្មោះសម្រាប់សេណារីយ៉ូនេះ';
$ec_lang['lpn_scenario_rename']='ប្ដូរឈ្មោះសេណារីយ៉ូ…';
$ec_lang['lpn_scenario_delete']='លុបសេណារីយ៉ូ';
$ec_lang['lpn_scenario_delete_ask']='លុបសេណារីយ៉ូ {name} ឬទេ? គំនូរខ្លួនឯងមិនត្រូវបានផ្លាស់ប្ដូរទេ។';
$ec_lang['lpn_scenario_delete_goes']='តម្លៃផ្ទាល់ខ្លួនរបស់វា ({n}) ត្រូវបានលុបជាមួយវា។';
$ec_lang['lpn_scenario_delete_stays']='ជម្រើសជំនួសទាំងនេះដែលវាប្រើនៅតែស្ថិតក្នុងគម្រោង៖ {list}។';
$ec_lang['lpn_scenario_delete_has_children']='សេណារីយ៉ូ {name} មិនអាចលុបបានទេ ពីព្រោះវាមានកូន៖ {list}។ សូមលុបកូនទាំងនោះជាមុន ឬផ្លាស់ទីពួកវាទៅមេផ្សេង។';
// Edited by TGH 2026-09-07
// "Base scenario", not bare "Base" -- an ENGLISH fix, so this needs no _syn either. This is the one
// place the polysemy genuinely bites: here the word sits beside a NUMBER, in a field popup with no
// scenario dropdown nearby to frame it, which is exactly the reading that invites "base amount".
// The dropdown keeps the short name (lpn_scenario_base); only the exposed use is disambiguated.
// Same label-versus-sentence distinction that decided the eigenvalue fixes in sprint 316.
$ec_lang['lpn_scenario_deactivated']='{id} ត្រូវបានដកចេញពីបណ្ដាញក្នុង {scenario}។ វានៅតែស្ថិតក្នុងគំនូរ និងក្នុងសេណារីយ៉ូផ្សេងទៀត។';
$ec_lang['lpn_scenario_delete_in_base']='ដើម្បីដកវាចេញពីគំនូរ សូមលុបវាក្នុងសេណារីយ៉ូ {base}។';
$ec_lang['lpn_scenario_only_deleted']='{id} ត្រូវបានលុប។ វាជាផ្នែកនៃ {scenario} តែប៉ុណ្ណោះ។';
$ec_lang['lpn_scenario_delete_blocked']='{id} មិនត្រូវបានលុបទេ ព្រោះតំណ {link} បញ្ចប់នៅលើវា ហើយតំណនោះក៏មានក្រៅ {scenario} ដែរ។ ដើម្បីលុបទាំងពីរ សូមលុបពួកវាក្នុងសេណារីយ៉ូ {base}។';
// Edited by TGH 2026-09-07
$ec_lang['lpn_scenario_basic']='របៀបមូលដ្ឋាន';
$ec_lang['lpn_scenario_basic_tip']='បានធីក៖ ជម្រើសជំនួសត្រូវបានលាក់ និងស្វ័យប្រវត្តិ សេណារីយ៉ូនីមួយៗបង្ហាញតម្លៃផ្ទាល់ខ្លួនរបស់វាជារបស់ខ្លួនឯង ហើយសេណារីយ៉ូថ្មីទាំងអស់ជាកូនរបស់សេណារីយ៉ូ មូលដ្ឋាន កម្មវិធីគ្រប់គ្រងសេណារីយ៉ូបង្ហាញបញ្ជីសេណារីយ៉ូ ហើយតារាងសេណារីយ៉ូមិនត្រូវបានបង្ហាញទេ។ បានដោះធីក៖ កម្មវិធីគ្រប់គ្រងសេណារីយ៉ូបង្ហាញដើមឈើរបស់វា ហើយតារាងសេណារីយ៉ូត្រូវបានបង្ហាញ ហើយជម្រើសជំនួសអាចត្រូវបានចែករំលែករវាងសេណារីយ៉ូ។ របៀបមូលដ្ឋាន ត្រូវបានបិទពេលគម្រោងមានទំនាក់ទំនងសេណារីយ៉ូ និងជម្រើសជំនួសដែលរបៀបមូលដ្ឋានមិនអាចបង្ហាញបាន។';
$ec_lang['lpn_scenario_basic_misfit']='គម្រោងនេះមានទំនាក់ទំនងសេណារីយ៉ូ និងជម្រើសជំនួសដែលមិនត្រូវគ្នានឹងរបៀបមូលដ្ឋាននៃសេណារីយ៉ូ ដូច្នេះរបៀបមូលដ្ឋានត្រូវបានបិទ។';
$ec_lang['lpn_scenario_basic_misfit_base']='សេណារីយ៉ូ មូលដ្ឋាន ប្រើជម្រើសជំនួសក្រៅពី មូលដ្ឋាន។';
$ec_lang['lpn_scenario_copy']='ចម្លងសេណារីយ៉ូ';
$ec_lang['lpn_scenario_copy_tip']='ចម្លងសេណារីយ៉ូដែលបើក និងតម្លៃផ្ទាល់ខ្លួនរបស់វា ហើយបើកច្បាប់ចម្លង។';
$ec_lang['lpn_scenario_copy_off']='ចម្លងសេណារីយ៉ូ ដំណើរការក្នុងរបៀបមូលដ្ឋាន។ ពេលបិទរបៀបមូលដ្ឋាន សូមបន្ថែមសេណារីយ៉ូមួយ ហើយជ្រើសរើសជម្រើសជំនួសរបស់វាក្នុងតារាងសេណារីយ៉ូ។';
$ec_lang['lpn_sm_title']='សេណារីយ៉ូ៖ កម្មវិធីគ្រប់គ្រង';
$ec_lang['lpn_sm_menu']='កម្មវិធីគ្រប់គ្រងសេណារីយ៉ូ…';
$ec_lang['lpn_pane_tab_scenarios']='សេណារីយ៉ូ';
$ec_lang['lpn_sm_col_parent']='មេ';
$ec_lang['lpn_sm_add_child']='បន្ថែមកូន';
$ec_lang['lpn_sm_add_base']='បន្ថែមមូលដ្ឋាន';
$ec_lang['lpn_sm_add_base_tip']='បន្ថែមសេណារីយ៉ូ មូលដ្ឋាន មួយទៀត។ វាចាប់ផ្ដើមជាច្បាប់ចម្លងនៃ មូលដ្ឋាន ជាមួយជម្រើសជំនួសផ្ទាល់ខ្លួនរបស់វា ហើយការកែសម្រួលនៅពេលក្រោយចំពោះ មូលដ្ឋាន មិនផ្លាស់ប្ដូរវាទេ។';
$ec_lang['lpn_sm_add_base_alt_tip']='បន្ថែមជម្រើសជំនួស មូលដ្ឋាន មួយទៀត។ វាចាប់ផ្ដើមជាច្បាប់ចម្លងនៃតម្លៃរបស់ មូលដ្ឋាន ក្នុងប្រភេទនេះ ហើយការកែសម្រួលនៅពេលក្រោយចំពោះ មូលដ្ឋាន មិនផ្លាស់ប្ដូរវាទេ។';
$ec_lang['lpn_sm_delete']='លុបធាតុដែលបានជ្រើសរើស។ ធាតុដែលកំពុងប្រើមិនត្រូវបានលុបទេ។';
$ec_lang['lpn_sm_base_kept']='មូលដ្ឋានរបស់ដើមឈើមិនត្រូវបានលុបទេ។ មូលដ្ឋានមួយទៀតដែលបានបន្ថែមដោយ បន្ថែមមូលដ្ឋាន ត្រូវបានលុបពេលគ្មានអ្វីប្រើវា។';
$ec_lang['lpn_sm_rename']='ប្ដូរឈ្មោះ';
$ec_lang['lpn_sm_rename_alts_ask']='ប្ដូរឈ្មោះជម្រើសជំនួសដែលមានឈ្មោះដូចគ្នាដែរឬទេ?';
$ec_lang['lpn_sm_make_current']='ធ្វើឲ្យជាបច្ចុប្បន្ន';
// Tips on greyed Scenario manager commands, saying why they are greyed (Perry, 2026-10-11).
$ec_lang['lpn_sm_current_already']='សេណារីយ៉ូនេះជាសេណារីយ៉ូបច្ចុប្បន្នរួចហើយ។';
$ec_lang['lpn_sm_none_selected']='ជ្រើសរើសធាតុមួយក្នុងដើមឈើជាមុនសិន។';
$ec_lang['lpn_sm_base_named']='មូលដ្ឋានរបស់ដើមឈើមិនត្រូវបានប្ដូរឈ្មោះទេ។';
$ec_lang['lpn_sm_merge_up']='បញ្ចូលឡើងលើ';
$ec_lang['lpn_sm_merge_up_tip']='ផ្លាស់ទីតម្លៃផ្ទាល់ខ្លួនរបស់ជម្រើសជំនួសដែលបានជ្រើសរើសទៅក្នុងជម្រើសជំនួសមួយខាងលើវាក្នុងដើមឈើ។ បន្ទាប់មកជម្រើសជំនួសដែលបានជ្រើសរើសទទួលមរតកតម្លៃទាំងនោះ។';
$ec_lang['lpn_sm_merge_up_root']='ជម្រើសជំនួស មូលដ្ឋាន គ្មានអ្វីនៅខាងលើវាដើម្បីបញ្ចូលទៅក្នុងទេ។';
$ec_lang['lpn_sm_merge_none']='ជម្រើសជំនួស {name} គ្មានតម្លៃផ្ទាល់ខ្លួនដើម្បីបញ្ចូលទេ។';
$ec_lang['lpn_sm_merge_pick']='បញ្ចូលតម្លៃផ្ទាល់ខ្លួនរបស់ {name} ទៅក្នុងជម្រើសជំនួសមួយណា? មេរបស់វាត្រូវបានរាយមុន។';
$ec_lang['lpn_sm_merge_ask']='ផ្លាស់ទីតម្លៃផ្ទាល់ខ្លួន ({n}) របស់ {name} ឡើងទៅក្នុង {target} ឬទេ? បន្ទាប់មក វាទទួលមរតកពួកវាជំនួសឲ្យការជំនួសពួកវា។ អ្នកអាចត្រឡប់ក្រោយបាន។';
$ec_lang['lpn_sm_merge_skipped']='{between} ក៏មានតម្លៃផ្ទាល់ខ្លួនសម្រាប់តម្លៃទាំងនេះដែរ។ វាត្រូវបានរំលង ហើយមិនត្រូវបានផ្លាស់ប្ដូរទេ ដូច្នេះ {name} នឹងអានពួកវាពី {between} មិនមែនពី {target} ទេ៖';
$ec_lang['lpn_sm_merge_line']='{asset}៖ {property}';
$ec_lang['lpn_sm_copy_up']='ចម្លងឡើងលើ';
$ec_lang['lpn_sm_copy_up_tip']='ចម្លងតម្លៃផ្ទាល់ខ្លួនរបស់ជម្រើសជំនួសដែលបានជ្រើសរើសទៅក្នុងជម្រើសជំនួសមួយខាងលើវាក្នុងដើមឈើ។ ជម្រើសជំនួសដែលបានជ្រើសរើសរក្សាតម្លៃផ្ទាល់ខ្លួនរបស់វា។';
$ec_lang['lpn_sm_copy_up_root']='ជម្រើសជំនួស មូលដ្ឋាន គ្មានអ្វីនៅខាងលើវាដើម្បីចម្លងទៅក្នុងទេ។';
$ec_lang['lpn_sm_copy_none']='ជម្រើសជំនួស {name} គ្មានតម្លៃផ្ទាល់ខ្លួនដើម្បីចម្លងទេ។';
$ec_lang['lpn_sm_copy_pick']='ចម្លងតម្លៃផ្ទាល់ខ្លួនរបស់ {name} ទៅក្នុងជម្រើសជំនួសមួយណា? មេរបស់វាត្រូវបានរាយមុន។';
$ec_lang['lpn_sm_copy_ask']='ចម្លងតម្លៃផ្ទាល់ខ្លួន ({n}) របស់ {name} ឡើងទៅក្នុង {target} ឬទេ? {name} រក្សាពួកវាជាតម្លៃផ្ទាល់ខ្លួនរបស់វា។ អ្នកអាចត្រឡប់ក្រោយបាន។';
$ec_lang['lpn_sm_copy_skipped']='{between} ក៏មានតម្លៃផ្ទាល់ខ្លួនសម្រាប់តម្លៃទាំងនេះដែរ។ វាត្រូវបានរំលង ហើយមិនត្រូវបានផ្លាស់ប្ដូរទេ ដូច្នេះវារក្សាតម្លៃផ្ទាល់ខ្លួនរបស់វាសម្រាប់ពួកវា៖';
$ec_lang['lpn_sm_list_overrides']='កម្មវិធីគ្រប់គ្រងតម្លៃផ្ទាល់ខ្លួន…';
$ec_lang['lpn_sm_list_overrides_tip']='រាយតម្លៃផ្ទាល់ខ្លួនរបស់សេណារីយ៉ូតាមប្រភេទ ដោយនីមួយៗមានតម្លៃដែលទទួលមរតកដែលវាជំនួស ហើយសម្អាតណាមួយក្នុងចំណោមពួកវា។';
$ec_lang['lpn_sm_list_overrides_none']='សេណារីយ៉ូនេះគ្មានតម្លៃផ្ទាល់ខ្លួនទេ។';
$ec_lang['lpn_ovl_title']='កម្មវិធីគ្រប់គ្រងតម្លៃផ្ទាល់ខ្លួន៖ {name}';
$ec_lang['lpn_ovl_note']='ទាំងនេះគឺជាតម្លៃដែលសេណារីយ៉ូនេះកំណត់ដោយខ្លួនឯងក្នុងជម្រើសជំនួសដែលវាប្រើ ដោយនីមួយៗមានតម្លៃដែលវាជំនួស។ តម្លៃដែលវាទទួលមរតកមិនត្រូវបានរាយ ឬរាប់ទេ។ សម្អាតតម្លៃផ្ទាល់ខ្លួនដើម្បីស្ដារតម្លៃដែលទទួលមរតក ហើយ ត្រឡប់ក្រោយ ត្រឡប់វាវិញ។ ជ្រើសរើសលេខសម្គាល់ដើម្បីទៅកាន់ធាតុលើផែនទី។';
$ec_lang['lpn_ovl_clear_selected']='សម្អាតតម្លៃផ្ទាល់ខ្លួនដែលបានជ្រើសរើស';
$ec_lang['lpn_ovl_clear_all']='សម្អាតតម្លៃផ្ទាល់ខ្លួនទាំងអស់';
$ec_lang['lpn_ovl_clear_all_ask']='សម្អាតតម្លៃផ្ទាល់ខ្លួនទាំងអស់ ({n}) របស់ {name} ឬទេ? តម្លៃនីមួយៗត្រឡប់ទៅតម្លៃដែលទទួលមរតក។ ត្រឡប់ក្រោយ ត្រឡប់វាវិញ។';
$ec_lang['lpn_ovl_pick_tip']='ជ្រើសរើសតម្លៃផ្ទាល់ខ្លួននេះសម្រាប់ប៊ូតុង សម្អាតតម្លៃផ្ទាល់ខ្លួនដែលបានជ្រើសរើស។';
$ec_lang['lpn_ovl_bubble_off']='មិនមែនលើផែនទី';
$ec_lang['lpn_ovl_bubble_moved']='{quantity} បានផ្លាស់ទី ឬប្ដូរទំហំ';
$ec_lang['lpn_ovl_group']='{category}៖ {alternative}';
$ec_lang['lpn_ovl_col_override']='តម្លៃផ្ទាល់ខ្លួន';
$ec_lang['lpn_ovl_col_inherited']='តម្លៃដែលទទួលមរតក';
$ec_lang['lpn_ovl_col_inherited_tip']='តម្លៃដែលសេណារីយ៉ូនេះអានដោយគ្មានតម្លៃផ្ទាល់ខ្លួន៖ តម្លៃរបស់មេនៃជម្រើសជំនួស ឬតម្លៃ មូលដ្ឋាន។';
$ec_lang['lpn_ovl_same']='(ដូចគ្នា)';
$ec_lang['lpn_ovl_same_tip']='ស្មើនឹងតម្លៃដែលទទួលមរតក។ វានៅតែជាតម្លៃផ្ទាល់ខ្លួន ហើយវាត្រូវបានរាប់។';
$ec_lang['lpn_sm_help']='របៀបដែលសេណារីយ៉ូ និងជម្រើសជំនួសដំណើរការ៖\n\nក្នុងរបៀបមូលដ្ឋាន ជម្រើសជំនួសត្រូវបានលាក់ និងស្វ័យប្រវត្តិ ហើយសេណារីយ៉ូថ្មីទាំងអស់ជាកូនរបស់សេណារីយ៉ូ មូលដ្ឋាន។\n\nពេលបិទរបៀបមូលដ្ឋាន ដើមឈើទទួលមរតកស្មុគស្មាញអាចប្រើបាន ហើយជម្រើសជំនួសអាចត្រូវបានចែករំលែករវាងសេណារីយ៉ូ។ ប៉ុន្តែអាកប្បកិរិយាលំនាំដើមនៃការកែសម្រួលពេលត្រូវការទំនាក់ទំនងជម្រើសជំនួសថ្មី (ក្នុងករណីគ្មានការគ្រប់គ្រងសកម្មពីអ្នកប្រើ) គឺបង្កើតជម្រើសជំនួសមួយដែលមានឈ្មោះដូចសេណារីយ៉ូបច្ចុប្បន្ន ដែលផ្ដល់ឲ្យសេណារីយ៉ូនីមួយៗនូវសំណុំជម្រើសជំនួសតែមួយគត់របស់វា។\n\nលក្ខណៈសម្បត្តិ និងការកំណត់ជារបស់ប្រភេទជម្រើសជំនួស ដែលបង្ហាញជាជួរឈរនៃតារាងសេណារីយ៉ូ និងជម្រើសជំនួស ហើយជាជម្រើសគ្រប់គ្រងក្នុង កម្មវិធីគ្រប់គ្រងសេណារីយ៉ូ។\n\nតម្លៃផ្ទាល់ខ្លួនត្រូវបានបង្កើតក្នុងសេណារីយ៉ូ ប៉ុន្តែពួកវាពិតជារបស់ជម្រើសជំនួសរៀងៗខ្លួនដែលទាក់ទងនឹងសេណារីយ៉ូ ដូច្នេះសេណារីយ៉ូប្រៀបដូចជាបង្អួចទៅកាន់ជម្រើសជំនួសរបស់វា។ ទំនាក់ទំនងរវាងជម្រើសជំនួសនិងសេណារីយ៉ូត្រូវបានគ្រប់គ្រងក្នុងផ្ទាំងទីពីរនៃ កម្មវិធីគ្រប់គ្រងសេណារីយ៉ូ ឬក្នុងតារាងសេណារីយ៉ូនៅផ្ទាំងខាងក្រោម។ ការបង្កើតសេណារីយ៉ូថ្មីមិនបង្កើតជម្រើសជំនួសទេ សេណារីយ៉ូថ្មីប្រើជម្រើសជំនួសរបស់មេរបស់វា រហូតដល់តម្លៃផ្ទាល់ខ្លួនដែលត្រូវការជម្រើសជំនួសថ្មីត្រូវបានបង្កើត។ ពេលតម្លៃផ្ទាល់ខ្លួនត្រូវបានបង្កើតក្នុងសេណារីយ៉ូ ពួកវាត្រូវបានរក្សាទុកក្នុងជម្រើសជំនួសរៀងៗខ្លួនសម្រាប់សេណារីយ៉ូ ប្រសិនបើសេណារីយ៉ូគ្មានជម្រើសជំនួសបែបនោះទេ ជម្រើសជំនួសថ្មីត្រូវបានបង្កើតដោយប្រើឈ្មោះរបស់សេណារីយ៉ូ។\n\nឧទាហរណ៍៖ អ្នកបង្កើតសេណារីយ៉ូ "Figure: Node and link IDs" ហើយកែសម្រួលអត្ថបទមួយឲ្យនិយាយថា "Node and Link IDs"។ ពេលអ្នកបង្កើតសេណារីយ៉ូ គ្មានជម្រើសជំនួសណាត្រូវបានបង្កើតទេ។ ប៉ុន្តែនៅពេលអ្នករក្សាទុកអត្ថបទ ជម្រើសជំនួសអត្ថបទមួយឈ្មោះ "Figure: Node and link IDs" ត្រូវបានបង្កើតជាមួយតម្លៃផ្ទាល់ខ្លួនសម្រាប់តម្លៃអត្ថបទ។ ក្នុងរបៀបមូលដ្ឋាន អ្នកឃើញវាជាតម្លៃផ្ទាល់ខ្លួនធម្មតាក្នុងសេណារីយ៉ូខ្លួនឯង។\n\nចម្លងលក្ខណៈសម្បត្តិ ចម្លងតែតម្លៃផ្ទាល់ខ្លួនប៉ុណ្ណោះ។ ក្នុងសេណារីយ៉ូណាក៏ដោយក្រៅពី មូលដ្ឋាន វាចម្លងតែតម្លៃផ្ទាល់ខ្លួនដែលធាតុមានក្នុងសេណារីយ៉ូនោះ។\n\nរបៀបគ្រប់គ្រងសេណារីយ៉ូ៖\n\n- ជ្រើសរើស សេណារីយ៉ូ ឬប្រភេទជម្រើសជំនួសក្នុងបញ្ជីនៅខាងលើ ដើម្បីបង្ហាញដើមឈើរបស់វា។\n\n- បង្កើតកូនរបស់ធាតុដែលបានជ្រើសរើសដោយ បន្ថែមកូន។ បន្ថែមមូលដ្ឋាន បន្ថែម មូលដ្ឋាន មួយទៀត ដែលចាប់ផ្ដើមជាច្បាប់ចម្លងនៃ មូលដ្ឋាន ដូចដែលវាជាឥឡូវ ការកែសម្រួលនៅពេលក្រោយចំពោះ មូលដ្ឋាន មិនផ្លាស់ប្ដូរវាទេ។ កូនថ្មីត្រូវបានដាក់ឈ្មោះតាមមេរបស់វា វាយឈ្មោះដើម្បីប្ដូរឈ្មោះ។ ចម្លង ចម្លងជម្រើសជំនួសដែលបានជ្រើសរើស។ បញ្ចូលឡើងលើ ផ្លាស់ទីតម្លៃផ្ទាល់ខ្លួនរបស់ជម្រើសជំនួសដែលបានជ្រើសរើសទៅក្នុងជម្រើសជំនួសមួយខាងលើវា ដែលជ្រើសរើសតាមឈ្មោះ ហើយបន្ទាប់មកជម្រើសជំនួសដែលបានជ្រើសរើសទទួលមរតកពួកវា វាដាក់ឈ្មោះមុនសិននូវតម្លៃណាមួយដែលជម្រើសជំនួសដែលវារំលងក៏មានតម្លៃផ្ទាល់ខ្លួនដែរ ដែលមិនត្រូវបានផ្លាស់ប្ដូរ។ ដើម្បីចម្លងសេណារីយ៉ូ សូមប្រើ ចម្លងសេណារីយ៉ូ ក្នុងម៉ឺនុយសេណារីយ៉ូ ក្នុងរបៀបមូលដ្ឋាន វាចម្លងតម្លៃផ្ទាល់ខ្លួនរបស់សេណារីយ៉ូ ជាមួយជម្រើសជំនួសដែលរក្សាពួកវា។ បន្ថែមមូលដ្ឋាន និង ចម្លងសេណារីយ៉ូ នីមួយៗបង្កើតជម្រើសជំនួស៖ បន្ថែមមូលដ្ឋាន បង្កើតជម្រើសជំនួស មូលដ្ឋាន សម្រាប់មូលដ្ឋានថ្មីក្នុងគ្រប់ប្រភេទដែលមានតម្លៃ ហើយ ចម្លងសេណារីយ៉ូ បង្កើតជម្រើសជំនួសថ្មីដែលមានឈ្មោះដូចច្បាប់ចម្លង សម្រាប់ជម្រើសជំនួសនីមួយៗដែលរក្សាតម្លៃផ្ទាល់ខ្លួនរបស់សេណារីយ៉ូ។\n\n- អូសធាតុមួយទៅលើធាតុមួយទៀតដើម្បីធ្វើឲ្យវាជាកូនរបស់ធាតុនោះ។ សេណារីយ៉ូដែលត្រូវបានផ្លាស់ទីទៅមេថ្មីទទួលមរតកពីមេនោះនូវអ្វីៗទាំងអស់ដែលវាមិនទាន់មានតម្លៃផ្ទាល់ខ្លួន អ្វីដែលវាមានតម្លៃផ្ទាល់ខ្លួនរួចហើយមិនផ្លាស់ប្ដូរទេ។ អូសធាតុមួយរវាងធាតុពីរដើម្បីតម្រៀបឡើងវិញ។\n\n- ចុចធាតុមួយដើម្បីជ្រើសរើសវា។ ចុច F2 ឬជ្រើសរើស ប្ដូរឈ្មោះ ដើម្បីប្ដូរឈ្មោះធាតុដែលបានជ្រើសរើស។ ការប្ដូរឈ្មោះសេណារីយ៉ូសួរថាតើត្រូវប្ដូរឈ្មោះជម្រើសជំនួសដែលមានឈ្មោះរបស់វាដែរឬទេ ក្នុងរបៀបមូលដ្ឋាន ពួកវាត្រូវបានប្ដូរឈ្មោះជាមួយវា ដោយមិនសួរ។ ចុចទ្វេដងលើសេណារីយ៉ូ ឬចុច Enter ដើម្បីធ្វើឲ្យវាជាបច្ចុប្បន្ន។ ចុចព្រួញនៅជាប់ធាតុមួយ ឬចុច Left ឬ Right ដើម្បីបត់ ឬពង្រីកវា។ ចុចខាងស្ដាំលើធាតុមួយសម្រាប់ពាក្យបញ្ជាដូចគ្នានឹងប៊ូតុង។\n\n- ចុច Delete ឬចុចប៊ូតុងដកដើម្បីលុបធាតុដែលបានជ្រើសរើស។ ធាតុដែលកំពុងប្រើមិនត្រូវបានលុបទេ ហើយសារដាក់ឈ្មោះអ្វីដែលប្រើវា។ ការលុបសេណារីយ៉ូពេលបិទរបៀបមូលដ្ឋានរក្សាជម្រើសជំនួសដែលវាប្រើ។ ការលុបសេណារីយ៉ូពេលបើករបៀបមូលដ្ឋានក៏លុបជម្រើសជំនួសនីមួយៗរបស់វាដែលគ្មានសេណារីយ៉ូផ្សេងប្រើដែរ។\n\n- ដើម្បីធ្វើឲ្យសេណារីយ៉ូប្រើជម្រើសជំនួសមួយទៀត រួមទាំង មូលដ្ឋាន សូមជ្រើសរើសវាក្នុងជួរដេករបស់សេណារីយ៉ូនៅផ្ទាំងទីពីរនៃ កម្មវិធីគ្រប់គ្រងសេណារីយ៉ូ ឬតារាងសេណារីយ៉ូ។ តម្លៃផ្ទាល់ខ្លួនដែលធ្វើក្នុងជម្រើសជំនួសដែលចែករំលែកផ្លាស់ប្ដូរគ្រប់សេណារីយ៉ូដែលប្រើវា។';
$ec_lang['lpn_sm_delete_alt_ask']='លុបជម្រើសជំនួស {name} ឬទេ?';
$ec_lang['lpn_sm_in_use']='{item}\nមិនអាចលុបបានទេ ខណៈវាត្រូវបានប្រើដោយ\n{list}';
$ec_lang['lpn_sm_alt_delete_has_children']='ជម្រើសជំនួស {name} មិនអាចលុបបានទេ ពីព្រោះវាមានកូន៖ {list}។ សូមលុបកូនទាំងនោះជាមុន ឬផ្លាស់ទីពួកវាទៅមេផ្សេង។';
$ec_lang['lpn_sm_item_scenario']='សេណារីយ៉ូ {name}';
$ec_lang['lpn_sm_item_alternative']='ជម្រើសជំនួស {name}';
$ec_lang['lpn_sm_name_taken']='ឈ្មោះ {name} ត្រូវបានប្រើរួចហើយក្នុងដើមឈើនេះ។';
$ec_lang['lpn_sm_cycle']='{name} មិនអាចផ្លាស់ទីក្រោមកូនណាមួយរបស់ខ្លួនបានទេ។';
$ec_lang['lpn_sm_used_by']='ប្រើដោយសេណារីយ៉ូ៖ {n}';
$ec_lang['lpn_sm_used_by_tip']='ប្រើដោយ៖ {list}';
$ec_lang['lpn_sm_used_by_none']='មិនត្រូវបានប្រើដោយសេណារីយ៉ូណាមួយទេ';
$ec_lang['lpn_sm_tree_all']='ទាំងអស់';
$ec_lang['lpn_sm_tree_unused']='ទាំងអស់ដែលមិនប្រើ';
$ec_lang['lpn_sm_unused_none']='គ្មាន';
$ec_lang['lpn_sm_all_row_tip']='ចុចទ្វេដងដើម្បីបើកវាក្នុងដើមឈើប្រភេទរបស់វា។';
$ec_lang['lpn_sm_compare_tip']='រួមបញ្ចូលក្នុងការប្រៀបធៀបសេណារីយ៉ូ';
$ec_lang['lpn_sm_inherited']='បានទទួលមរតក';
$ec_lang['lpn_sm_shared_note']='ចែករំលែកជាមួយ៖ {list}';
$ec_lang['lpn_scncmp_none_checked']='គ្មានសេណារីយ៉ូណាត្រូវបានធីកសម្រាប់ការប្រៀបធៀបទេ។ ធីកសេណារីយ៉ូក្នុង កម្មវិធីគ្រប់គ្រងសេណារីយ៉ូ។';
$ec_lang['lpn_time_scn_overrides']='តម្លៃផ្ទាល់ខ្លួនរបស់សេណារីយ៉ូ៖';
$ec_lang['lpn_settings_table_major']='ចំណងជើងធំ';
$ec_lang['lpn_settings_table_minor']='ចំណងជើងរង';
$ec_lang['lpn_settings_table_category']='ប្រភេទ';
// The Settings table's third heading level, between Minor heading and Setting: the label field, coloured
// field, asset or custom property a group of settings belongs to (Tom, 2026-10-07: "We could call it
// 'Owner'.").
$ec_lang['lpn_settings_table_owner']='ម្ចាស់';
$ec_lang['lpn_settings_table_setting']='ការកំណត់';
$ec_lang['lpn_settings_table_yes']='បាទ/ចាស';
$ec_lang['lpn_settings_table_no']='ទេ';
$ec_lang['lpn_settings_row_of']='{setting}, {member}';
$ec_lang['lpn_settings_row_labels_field']='{labels}៖ {field}';
$ec_lang['lpn_settings_row_labels_part']='{labels}៖ {field}, {part}';
$ec_lang['lpn_settings_row_labels_customer']='ស្លាកអតិថិជន';
$ec_lang['lpn_settings_row_label_before']='អត្ថបទមុន';
$ec_lang['lpn_settings_row_label_after']='អត្ថបទក្រោយ';
// A label field's settings, named in the Setting column with the field itself in the Owner column
// (Tom, 2026-10-07: "Symbology.Node labels.ID.Is Active", "Show order", "Drop order"). Whether the
// value appears on the label at all; where it sits on the label (1 first); which value is given up
// first when labels crowd (1 first).
$ec_lang['lpn_settings_row_label_on']='សកម្ម';
$ec_lang['lpn_settings_row_label_show']='លំដាប់បង្ហាញ';
$ec_lang['lpn_settings_row_label_drop']='លំដាប់លុបចោល';
// The Setting column of an ID prefix row; the asset it applies to is in the Owner column.
$ec_lang['lpn_settings_row_id_prefix']='បុព្វបទលេខសម្គាល់';
$ec_lang['lpn_settings_row_symbol_cap_multiple']='សញ្ញាធំបំផុត ជាពហុគុណនៃប្រវែងបំពង់ធម្មតា';
$ec_lang['lpn_settings_row_symbol_cap_percentile']='ប្រវែងបំពង់ធម្មតា ជាភាគរយទីនៃប្រវែងបំពង់ទាំងអស់';
$ec_lang['lpn_settings_row_contour_labels']='ស្លាកបន្ទាត់ស្មើតម្លៃ';
$ec_lang['lpn_settings_row_check_freq']='ប្រេកង់ពិនិត្យស្ថានភាព';
$ec_lang['lpn_settings_row_max_check']='ការពិនិត្យស្ថានភាពអតិបរមា';
$ec_lang['lpn_settings_row_status_report']='របាយការណ៍ស្ថានភាព';
$ec_lang['lpn_settings_row_pda_src']='ជម្រើសផ្អែកលើសម្ពាធដែលបានចែងក្នុងឯកសារ';
$ec_lang['lpn_settings_row_quality_option']='ជម្រើសគុណភាពទឹកដូចដែលឯកសារចែង';
$ec_lang['lpn_settings_row_tolerance']='ភាពត្រឹមត្រូវ (គម្រោងចាស់ៗ)';
$ec_lang['lpn_settings_row_emitter_exponent_old']='និទស្សន្តកន្លែងលេច (គម្រោងចាស់ៗ)';
$ec_lang['lpn_settings_row_elev_source_old']='ប្រភពកម្ពស់ (គម្រោងចាស់ៗ)';
$ec_lang['lpn_settings_row_basemap']='ផែនទីមូលដ្ឋាន';
$ec_lang['lpn_settings_row_basemap_last']='ផែនទីមូលដ្ឋានដែលត្រូវត្រឡប់ទៅ';
$ec_lang['lpn_settings_row_customer_max_width']='បង្ហាញស្លាកអតិថិជនពេលពង្រីកដល់ទទឹងផែនទីនេះ ឬតូចជាងនេះ';
$ec_lang['lpn_settings_row_quality_step']='ចន្លោះពេលគុណភាពទឹក';
$ec_lang['lpn_settings_row_view']='ទិដ្ឋភាពផែនទី (ចំណុចកណ្ដាល និងមាត្រដ្ឋាន)';
$ec_lang['lpn_settings_row_bubbles']='ក្រាបស៊េរីពេលវេលាលើផែនទី';
$ec_lang['lpn_settings_row_contour_fill']='ការបំពេញបន្ទាត់ស្មើតម្លៃ';
$ec_lang['lpn_settings_row_contour_opacity']='ភាពស្រអាប់នៃការបំពេញបន្ទាត់ស្មើតម្លៃ';
$ec_lang['lpn_settings_row_contour_interval']='ចន្លោះបន្ទាត់ស្មើតម្លៃ';
$ec_lang['lpn_settings_row_contour_buffer']='ចម្ងាយជុំវិញបំពង់នៃបន្ទាត់ស្មើតម្លៃ';
$ec_lang['lpn_settings_row_contour_terrain']='ដីរវាងថ្នាំងនៃបន្ទាត់ស្មើតម្លៃពី Mapbox DEM';
$ec_lang['lpn_settings_row_new_asset']='ធាតុថ្មី៖ {setting}';
$ec_lang['lpn_settings_row_default']='{value} (លំនាំដើម)';
$ec_lang['lpn_settings_row_view_value']='ចំណុចកណ្ដាល {x}, {y}; មាត្រដ្ឋាន {s}';
$ec_lang['lpn_settings_held_in']='តម្លៃផ្ទាល់ខ្លួនក្នុង {scenario}។';
$ec_lang['lpn_settings_view_center']='ចំណុចកណ្ដាលផែនទី';
$ec_lang['lpn_settings_view_scale']='មាត្រដ្ឋានផែនទី';
$ec_lang['lpn_settings_view_scale_tip']='មាត្រដ្ឋាននៅចំណុចកណ្ដាលនៃផែនទី ជា 1:N។ វាយ 1:2000 ឬគ្រាន់តែ 2000 ដើម្បីពង្រីកទៅមាត្រដ្ឋាននោះ។';
$ec_lang['lpn_settings_view_top_left']='ជ្រុងខាងលើឆ្វេង';
$ec_lang['lpn_settings_view_bottom_right']='ជ្រុងខាងក្រោមស្ដាំ';
$ec_lang['lpn_settings_view_save']='រក្សាទុកទិដ្ឋភាពនេះក្នុងសេណារីយ៉ូនេះ';
$ec_lang['lpn_settings_view_save_tip']='រក្សាទុកចំណុចកណ្ដាល និងមាត្រដ្ឋានផែនទីនេះក្នុងសេណារីយ៉ូដែលបើក ដូច្នេះការបើកសេណារីយ៉ូនោះផ្លាស់ទីផែនទីមកទីនេះ។ ការផ្លាស់ទីផែនទីបន្ទាប់មកមិនផ្លាស់ប្ដូរអ្វីទេ រហូតដល់អ្នកចុចវាម្ដងទៀត។ សម្អាតតម្លៃផ្ទាល់ខ្លួនដើម្បីធ្វើតាមទិដ្ឋភាព {base} ម្ដងទៀត។';
$ec_lang['lpn_settings_row_basemap_osm']='ផែនទីផ្លូវ';
$ec_lang['lpn_settings_row_basemap_satellite']='រូបភាពផ្កាយរណប';
$ec_lang['lpn_settings_row_basemap_topo']='ផែនទីសណ្ឋានដី';
$ec_lang['lpn_settings_units_one_project']='ខ្នាតវាស់ដូចគ្នាក្នុងគ្រប់សេណារីយ៉ូ។';
$ec_lang['lpn_settings_restore_base_only']='ប្ដូរទៅ មូលដ្ឋាន ដើម្បីស្ដារតម្លៃលំនាំដើម។';
$ec_lang['lpn_alt_cat_physical']='រូបវន្ត';
$ec_lang['lpn_alt_cat_demand']='តម្រូវការ';
$ec_lang['lpn_alt_cat_topology']='រចនាសម្ព័ន្ធសកម្ម';
$ec_lang['lpn_alt_cat_topology_tip']='ការធ្វើឲ្យធាតុសកម្ម';
$ec_lang['lpn_alt_cat_initial']='ការកំណត់ដំបូង';
$ec_lang['lpn_alt_cat_constituent']='សមាសធាតុ';
$ec_lang['lpn_alt_cat_fireflow']='លំហូរពន្លត់អគ្គីភ័យ';
$ec_lang['lpn_alt_cat_energy']='ថ្លៃថាមពល';
$ec_lang['lpn_alt_cat_text']='អត្ថបទ';
$ec_lang['lpn_alt_cat_presentation']='ការបង្ហាញ';
// Edited by TGH 2026-09-07
// Task 721: the scenarios every new project starts with. Keep the leading number: the list sorts
// by name, and the numbers hold Tom's order in every language.
$ec_lang['lpn_scenario_preset_flow_static']='1. តេស្តលំហូរ៖ ឋិតិ';
$ec_lang['lpn_scenario_preset_flow_static_tip']='ការក្រិតតាមតេស្តលំហូរសម្រាប់បណ្ដាញរចនាមួយនៅលំហូរ 0។ នៅក្នុងសេណារីយ៉ូនេះ សូមកំណត់តម្រូវការនៅថ្នាំងទាំងអស់ទៅ 0។';
$ec_lang['lpn_scenario_preset_flow_mid']='2. តេស្តលំហូរ៖ កណ្ដាល';
$ec_lang['lpn_scenario_preset_flow_mid_tip']='ការក្រិតតាមតេស្តលំហូរសម្រាប់បណ្ដាញរចនាមួយនៅលំហូរដំបូងដែលបានរាយការណ៍។ នៅក្នុងសេណារីយ៉ូនេះ សូមកំណត់តម្រូវការនៅថ្នាំងដែលមានលំហូរទៅលំហូរដំបូងដែលបានវាស់ ហើយតម្រូវការនៅថ្នាំងផ្សេងទៀតទាំងអស់ទៅ 0។';
$ec_lang['lpn_scenario_preset_flow_max']='3. តេស្តលំហូរ៖ អតិបរមា';
$ec_lang['lpn_scenario_preset_flow_max_tip']='ការក្រិតតាមតេស្តលំហូរសម្រាប់បណ្ដាញរចនាមួយនៅលំហូរអតិបរមាដែលបានរាយការណ៍។ នៅក្នុងសេណារីយ៉ូនេះ សូមកំណត់តម្រូវការនៅថ្នាំងដែលមានលំហូរទៅលំហូរអតិបរមាដែលបានវាស់ ហើយតម្រូវការនៅថ្នាំងផ្សេងទៀតទាំងអស់ទៅ 0។';
$ec_lang['lpn_scenario_preset_average_day']='4. ថ្ងៃមធ្យម';
$ec_lang['lpn_scenario_preset_average_day_tip']='កត្តាគុណតម្រូវការ 1៖ តម្រូវការនីមួយៗដូចដែលបានបញ្ចូល ដែលត្រូវបានចាត់ទុកថាជាតម្រូវការថ្ងៃមធ្យម។';
$ec_lang['lpn_scenario_preset_max_day']='5. ថ្ងៃអតិបរមា';
$ec_lang['lpn_scenario_preset_mult_tip']='កត្តាគុណតម្រូវការ {mult} ដងនៃថ្ងៃមធ្យម ជាតម្លៃកន្លែងទុក។ ប្រព័ន្ធភាគច្រើនស្ថិតនៅចន្លោះ {lo} និង {hi} (National Research Council, 2006)។ កំណត់តម្លៃសម្រាប់ប្រព័ន្ធដែលកំពុងធ្វើគំរូ នៅក្នុង ការកំណត់, ការគណនា, ធារាសាស្ត្រ, កត្តាគុណតម្រូវការ។';
$ec_lang['lpn_scenario_preset_peak_hour']='6. ម៉ោងកំពូល';
$ec_lang['lpn_delete_drops_overrides']='ការលុបធាតុនេះក៏លុបតម្លៃផ្ទាល់ខ្លួនរបស់សេណារីយ៉ូសម្រាប់វា ({n}) ដែរ។ បន្តទេ?';
$ec_lang['lpn_push_base_only']='សកម្មភាពនេះផ្លាស់ប្ដូរគំនូរខ្លួនវា ដូច្នេះវាអាចធ្វើបានតែនៅក្នុង {base} ប៉ុណ្ណោះ។ សូមប្ដូរទៅ {base} ហើយសាកល្បងម្ដងទៀត។';
$ec_lang['lpn_field_active']='សកម្មឬទេ?';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_active_tip']='ដកធីកចេញពីប្រអប់នេះដើម្បីទុកធាតុនៅលើគំនូរ ប៉ុន្តែនៅក្រៅបណ្ដាញ៖ វាត្រូវបានគូរជាពណ៌ប្រផេះ ហើយឧបករណ៍ដោះស្រាយមិនរាប់វាទេ។ នៅក្នុងសេណារីយ៉ូមួយ នេះជាវិធីដែលបំពង់ត្រូវបានធ្វើឲ្យសកម្ម ឬអសកម្ម។';
// ---- Task 412: a Base-wide property SAYS it is Base-wide ----
// Shown only inside a scenario, on the rows that have no "Only in this scenario" box, so the two
// states are read the same way. Before this, a Base-wide row was announced by an ABSENCE, and an
// absence cannot be told from an oversight (Tom, 2026-08-17: "How do they know, other than trial
// and error, that position applies to all?"). Static text, never a permanently-unticked box.
// Carries the sentence Task 338 owes: the drawing belongs to the network, not to the scenario.
// A scenario is a set of water values; two scenarios of one network must look the same, or you
// cannot compare them.
$ec_lang['lpn_settings_emitter_exponent']='និទស្សន្តកន្លែងលេច';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_emitter_exponent_tip']='និទស្សន្តក្នុងសមីការឧបករណ៍ចំណោចទឹករបស់ EPANET សម្រាប់ឧបករណ៍បាញ់ទឹក និងការលេច៖ លំហូរ = មេគុណ x សម្ពាធលើកដល់និទស្សន្តនេះ។ វាប៉ះពាល់ដល់លទ្ធផលតែនៅថ្នាំងដែលមានមេគុណឧបករណ៍ចំណោចទឹកប៉ុណ្ណោះ។';
// The Settings panel's Computation section (Tom, 2026-08-10). "Computation", not "Solver": what the
// two rows under it decide is the arithmetic the user gets, and "solver" names the internals.
$ec_lang['lpn_elev_dem_sample']='អាន DEM';
$ec_lang['lpn_elev_dem_sample_tip']='អានកម្ពស់ DEM នៅថ្នាំងនេះ ហើយបង្ហាញវានៅខាងក្រោម។ គ្មានអ្វីនៅក្នុងប្រអប់ កម្ពស់ ត្រូវបានផ្លាស់ប្ដូរទេ។ គុណភាពដោះស្រាយផ្ដេកនៃ DEM មានប្រហែល 30 ម៉ែត្រ សម្រាប់ភាគច្រើននៃផែនដី ហើយកាន់តែល្អិតជាងនេះនៅកន្លែងដែលមានទិន្នន័យប្រសើរជាង។';
$ec_lang['lpn_elev_dem_use']='ប្រើ DEM';
$ec_lang['lpn_elev_dem_use_tip']='ដាក់កម្ពស់ DEM នៅថ្នាំងនេះទៅក្នុងប្រអប់ កម្ពស់ ខាងលើ ដោយជំនួសអ្វីដែលមាននៅទីនោះ។ DEM ត្រូវបានអានជាមុនសិន ប្រសិនបើមិនទាន់បានអាន។ ត្រឡប់ក្រោយម្ដងនាំវាត្រឡប់មកវិញ។';
$ec_lang['lpn_elev_dem_none']='DEM គ្មានកម្ពស់សម្រាប់ថ្នាំងនេះទេ។';
$ec_lang['lpn_elev_dem_said']='កម្ពស់ពី Mapbox DEM៖ {v} {u}។';
$ec_lang['lpn_settings_elev_source']='ប្រភពកម្ពស់';
$ec_lang['lpn_settings_elev_source_tip']='ភាពត្រឹមត្រូវរបស់ Mapbox DEM ក្នុងឆ្នាំ 2026 ផ្ដេកបន្ទាប់មកបញ្ឈរ៖ 1–10 m និងក្រោម 1 m នៅសហរដ្ឋអាមេរិក, 2–10 m និង 1–3 m នៅអឺរ៉ុប និងជប៉ុន, 30 m និង 10–16 m នៅទូទាំងពិភពលោក, និង 90 m និងលើស 16 m នៅតំបន់ប៉ូល។';
$ec_lang['lpn_settings_elev_source_typed']='តម្លៃដែលបានវាយ';
$ec_lang['lpn_settings_elev_source_dem']='ស្រទាប់ Mapbox DEM';
$ec_lang['lpn_settings_accuracy']='ភាពត្រឹមត្រូវ';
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
$ec_lang['lpn_settings_default_is']='តម្លៃលំនាំដើមគឺ {n}។';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_accuracy_tip']='ដែនកំណត់ប្រសព្វដែលឧបករណ៍ដោះស្រាយត្រូវឈានដល់មុនពេលឈប់ វាស់ជាការផ្លាស់ប្ដូរសរុបនៃលំហូរពីជុំមួយទៅជុំបន្ទាប់ ចែកនឹងលំហូរសរុបក្នុងតំណ។ លេខតូចជាងត្រឹមត្រូវជាង ប៉ុន្តែចំណាយពេលយូរជាង។';
$ec_lang['lpn_settings_specific_gravity']='ទម្ងន់ជាក់លាក់';
// **THE PASHTO COLLISION THIS ANSWERS IS REAL AND IS INSIDE PASHTO** (sprint 584-wave1). ps renders
// this key with the word غلظت, which carries BOTH viscosity/thickness AND concentration -- so it
// collided with the word the same sprint used for lpn_result_concentration, on the same screen.
// Tom approved a synonym on 2026-09-06. **HIS FIRST WORDING WAS 'Relative rate of diffusion' and it
// is NOT what shipped**: that is diffusivity, and this key is viscosity. He was given a friction
// entry that quoted a translator's mistaken description of the key without anyone checking it
// against this file -- so the note below says what the number IS and what it is NOT, because two
// separate readers have now reached for a transport coefficient on a fluid property.
$ec_lang['lpn_settings_trials']='ជុំអតិបរមា';
$ec_lang['lpn_settings_trials_tip']='ចំនួនជុំអតិបរមាមុនពេលឧបករណ៍ដោះស្រាយឈប់លើបណ្ដាញដែលមិនប្រសព្វ។';
// **THE REST OF EPANET'S HYDRAULIC OPTIONS GET A ROW EACH** (Tom, 2026-08-29: *"every setting from
// EPANET must be added and implemented unless research says otherwise"*). Written in OUR words and
// not EPANET's -- there is no "Unbalanced" or "DampLimit" on the page, because a name only a person
// who already reads .inp files can parse teaches nobody anything.
//
// **EACH TIP SAYS WHICH SOLVER READS THE BOX, AND THAT IS THE LOAD-BEARING SENTENCE.** These five
// act inside EPANET's iteration and the built-in solver has no equivalent term, so a user who does
// not know which engine is answering cannot tell a control that did nothing from a setting that had
// no effect. Saying it in the tip is cheaper than a second Settings section, and honest.
$ec_lang['lpn_settings_unbalanced']='ប្រសិនបើវាមិនប្រសព្វគ្នា';
$ec_lang['lpn_settings_unbalanced_tip']='សកម្មភាពសម្រាប់បណ្ដាញដែលបានប្រើអស់ជុំ ហើយនៅតែមិនទាន់ប្រសព្វ។ ការអនុញ្ញាតជុំបន្ថែមច្រើនតែនាំឲ្យប្រសព្វ។ ការឈប់ រាយការណ៍ជុំចុងក្រោយតាមស្ថានភាពរបស់វា ដែលមិនមែនជាដំណោះស្រាយទេ។';
$ec_lang['lpn_settings_unbalanced_continue']='អនុញ្ញាតឲ្យមានជុំបន្ថែម';
$ec_lang['lpn_settings_unbalanced_stop']='ឈប់ ហើយរាយការណ៍ជុំចុងក្រោយ';
$ec_lang['lpn_settings_unbalanced_trials']='ជុំបន្ថែមមុននឹងរាយការណ៍';
$ec_lang['lpn_settings_unbalanced_trials_tip']='ចំនួនជុំបន្ថែមទៀតដែលអនុញ្ញាតបន្ទាប់ពីអតិបរមាខាងលើត្រូវបានប្រើអស់ មុនពេលជុំចុងក្រោយត្រូវបានរាយការណ៍។';
$ec_lang['lpn_settings_head_error']='កម្រិតកំហុសក្បាលទឹក';
$ec_lang['lpn_settings_head_error_tip']='ការធ្វើតេស្តបន្ថែមមួយដែលឧបករណ៍ដោះស្រាយត្រូវតែឆ្លងកាត់ មុននឹងឈប់៖ កំហុសក្បាលទឹកធំបំផុតដែលនៅសល់ក្នុងបំពង់មួយណាមួយ។ សូន្យមានន័យថាកុំអនុវត្តតេស្តនេះ។ មានតែឧបករណ៍ដោះស្រាយ EPANET ប៉ុណ្ណោះដែលអានប្រអប់នេះ។';
$ec_lang['lpn_settings_flow_change']='កម្រិតការផ្លាស់ប្ដូរលំហូរ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_flow_change_tip']='ការធ្វើតេស្តបន្ថែមមួយដែលឧបករណ៍ដោះស្រាយត្រូវតែឆ្លងកាត់ មុននឹងឈប់៖ ការផ្លាស់ប្ដូរអតិបរមានៃលំហូរបំពង់មួយណាមួយ ពីជុំមួយទៅជុំបន្ទាប់។ សូន្យមានន័យថាកុំអនុវត្តតេស្តនេះ។ មានតែឧបករណ៍ដោះស្រាយ EPANET ប៉ុណ្ណោះដែលអានប្រអប់នេះ។';
$ec_lang['lpn_settings_damp_limit']='ការបន្ធូរចាប់ផ្ដើមនៅ';
$ec_lang['lpn_settings_damp_limit_tip']='ភាពត្រឹមត្រូវដែលឧបករណ៍ដោះស្រាយចាប់ផ្ដើមប្រើជំហានតូចជាង ដែលអាចជួយបណ្ដាញកំពុងញ័រឲ្យប្រសព្វគ្នា។ សូន្យមានន័យថាឧបករណ៍ដោះស្រាយមិនដែលបន្ធូរទេ។ មានតែឧបករណ៍ដោះស្រាយ EPANET ប៉ុណ្ណោះដែលអានប្រអប់នេះ។';
$ec_lang['lpn_settings_option_unset']='មិនបានចែង';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_demand_multiplier_tip']='កត្តាតែមួយដែលអនុវត្តចំពោះតម្រូវការទាំងអស់ក្នុងបណ្ដាញក្នុងពេលតែមួយ។ សេណារីយ៉ូនីមួយៗអាចមានតម្លៃដាច់ដោយឡែក ដូច្នេះថ្ងៃមធ្យម ថ្ងៃអតិបរមា ឬម៉ោងកំពូលអាចបង្កើតបានដោយប្ដូរតែការកំណត់នេះ។';
$ec_lang['lpn_settings_engine_native']='ប្រើឧបករណ៍ដោះស្រាយខាងក្នុងនៅទីណាដែលអាចធ្វើបាន';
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
$ec_lang['lpn_settings_engine_native_tip']='ធីកវាដើម្បីប្រើឧបករណ៍ដោះស្រាយខាងក្នុង។ បើមិនដូច្នោះទេ ឧបករណ៍ដោះស្រាយ EPANET ពី US EPA ត្រូវបានប្រើ។ ឧបករណ៍ដោះស្រាយខាងក្នុងដំណើរការគ្រប់បណ្ដាញដែលទំព័រកសាង រួមទាំងការក្លែងធ្វើលើរយៈពេលមួយ និងការវិភាគ EPANET-MSX ហើយរបារស្ថានភាពបង្ហាញថាឧបករណ៍ដោះស្រាយមួយណាត្រូវបានប្រើ។ ទិន្នន័យបញ្ចូលដែល EPANET មិនទទួលយក ក៏មិនត្រូវបានទទួលយកដោយឧបករណ៍ដោះស្រាយខាងក្នុងដែរ ហើយរបារស្ថានភាពរាយការណ៍វា។ លើកដំបូងដែលឧបករណ៍ដោះស្រាយ EPANET ត្រូវបានប្រើ ប្រហែល 650 KB ត្រូវបានទាញយក ហើយបន្ទាប់មកត្រូវបានរក្សាទុកលើឧបករណ៍នេះ។';
$ec_lang['lpn_engine_loading']='កំពុងផ្ទុកឧបករណ៍ដោះស្រាយ EPANET…';
$ec_lang['lpn_engine_failed']='មិនអាចផ្ទុកឧបករណ៍ដោះស្រាយ EPANET បានទេ។ កំពុងបង្ហាញឧបករណ៍ដោះស្រាយដែលភ្ជាប់មកជាមួយជំនួសវិញ។';
$ec_lang['lpn_engine_failed_why']='{reason} កំពុងបង្ហាញឧបករណ៍ដោះស្រាយដែលភ្ជាប់មកជាមួយជំនួសវិញ។';
// Said out loud, never silently: the user picked the built-in solver and this network was sent to
// the EPANET solver anyway, because it holds a valve the built-in solver does not calculate. The
// setting is not changed, so removing the valve puts the page straight back on the chosen engine.
$ec_lang['lpn_unit_unknown']='គំនូរនេះចែងខ្នាតដែលទំព័រនេះមិនគាំទ្រ៖ {unit}។ តម្លៃទាំងអស់ត្រូវបានរក្សាទុក និងបង្ហាញយ៉ាងពិតប្រាកដតាមដែលបាននាំចូល ហើយគ្មានអ្វីត្រូវបានផ្លាស់ប្ដូរទេ។ គ្មានអ្វីអាចគណនាបានទេ រហូតដល់ខ្នាតត្រូវបានគាំទ្រ ព្រោះកត្តាបម្លែងរបស់វាមិនស្គាល់។';
$ec_lang['lpn_engine_manning_note']='ចំណាំ៖ ជាមួយភាពក្រញ៉ោងម៉ាន់នីង EPANET បង្គត់ថេរក្នុងសមីការម៉ាន់នីង ដូច្នេះការបាត់បង់ក្បាលទឹកទាបជាងទម្រង់ពិតប្រាកដប្រហែល 0.6%។';
// ---- EPANET said no (ROADMAP Task 471) -------------------------------------------------------
// Three sentences for three different facts, on the model of lpn_unit_unknown: what would not
// happen, what the solver itself objected to, and where the numbers on screen actually came from.
// A user told only the first goes looking for a broken pipe; a user told none of them -- which is
// what shipped until now -- reads our own solver's answer as EPANET's.
$ec_lang['lpn_engine_refused']='ឧបករណ៍ដោះស្រាយ EPANET មិនទទួលយកបណ្ដាញនេះទេ ដូច្នេះវាមិនបានដំណើរការឡើយ។';
// {message} is EPANET's own text and is NOT translated: it names what the solver choked on, which
// is the only part a user can act on, and nothing of ours could reconstruct it.
$ec_lang['lpn_engine_refused_why']='សារពីឧបករណ៍ដោះស្រាយ EPANET៖ {message}';
$ec_lang['lpn_engine_refused_fallback']='លេខនៅលើអេក្រង់មកពីឧបករណ៍ដោះស្រាយដែលភ្ជាប់មកជាមួយជំនួសវិញ។';
// A run EPANET started and could not finish, for example when a tank empties and the junctions it
// fed have no other source (Error 110). {time} is the run time it stopped at, H:MM.
$ec_lang['lpn_time_run_stopped']='ការដំណើរការ EPANET បានបរាជ័យនៅ {time} ដូច្នេះវាគ្មានលទ្ធផលទេ។ របាយការណ៍ ការដំណើរការ ប្រាប់មូលហេតុ។';
$ec_lang['lpn_time_stat_stopped']='{statistic} មិនបង្ហាញ៖ ការដំណើរការបានឈប់មុនចុងបញ្ចប់នៃរយៈពេល។';
$ec_lang['lpn_time_stopped_no_quality']='គ្មានលទ្ធផលគុណភាពទឹកត្រូវបានគណនាទេ ព្រោះការវិភាគគុណភាពចាប់ផ្ដើមបន្ទាប់ពីការដំណើរការធារាសាស្ត្រចប់។';
$ec_lang['lpn_energy_stopped']='ការដំណើរការ EPANET បានឈប់មុនចុងបញ្ចប់នៃរយៈពេល ដូច្នេះគ្មានលទ្ធផលថាមពលម៉ាស៊ីនបូមត្រូវបានគណនាទេ។';
$ec_lang['lpn_time_run_stopped_kept']='ការដំណើរការ EPANET បានឈប់នៅ {time}។ លទ្ធផលត្រូវបានបង្ហាញរហូតដល់ {solved} ជារយៈពេលចុងក្រោយដែលវាបានដោះស្រាយ ហើយគ្មានលទ្ធផលបង្ហាញបន្ទាប់ពីនោះទេ។ របាយការណ៍ ការដំណើរការ ប្រាប់មូលហេតុ។';
// Why a stopped run stopped, read from EPANET's own run report (R-402). {link} is the link EPANET
// had just closed, {tank} the tank at one end of it, {nodes} the ids of the nodes EPANET then could
// not solve for, comma-separated. Follows lpn_time_run_stopped or lpn_time_run_stopped_kept.
$ec_lang['lpn_time_run_cut_off']='EPANET បានបិទ {link} ហើយបន្ទាប់មកមិនអាចដោះស្រាយសម្រាប់ {nodes} បានទេ។';
$ec_lang['lpn_time_run_cut_off_full']='ធុងទឹក {tank} ពេញ ដូច្នេះ EPANET បានបិទ {link} ដើម្បីរក្សាទឹកមិនឲ្យចូលវា ហើយបន្ទាប់មកមិនអាចដោះស្រាយសម្រាប់ {nodes} បានទេ។ នេះអាចកើតឡើងពេលធុងទឹកពេញគ្មានទឹកចេញពីវា ដូចពេលគ្រប់តម្រូវការជាសូន្យ។ តម្រូវការលើសសូន្យបន្តិច ឬកម្រិតធុងទឹកទាបជាងអតិបរមាបន្តិច ជៀសវាងវា។';
$ec_lang['lpn_time_run_cut_off_empty']='ធុងទឹក {tank} ទទេ ដូច្នេះ EPANET បានបិទ {link} ដើម្បីរក្សាវាមិនឲ្យបញ្ចេញបន្ថែមទៀត ហើយបន្ទាប់មកមិនអាចដោះស្រាយសម្រាប់ {nodes} បានទេ។';
// The run's own version of that last sentence: a period run has a moment and a tank level to name,
// and a one-moment solve does not, which is where the shared label stops.
$ec_lang['lpn_time_run_fell_back']='លេខនៅលើអេក្រង់មកពីឧបករណ៍ដោះស្រាយដែលភ្ជាប់មកជាមួយជំនួសវិញ។ វាគណនាតែមួយភ្លែតម្ដងៗ ដូច្នេះនេះជាបណ្ដាញនៅ {time} ប៉ុណ្ណោះ ជាមួយធុងទឹកនីមួយៗនៅតែជាប់នឹងកម្រិតចាប់ផ្ដើមរបស់វា។';
// ---- controls we could not use (ROADMAP Task 466) ---------------------------------------------
// A control naming an element that is no longer drawn has to be left out -- EPANET rejects the
// whole network over one of them -- and {ids} names which, because "a control was ignored" with
// nothing to point at leaves the user reading every sentence they ever wrote.
// Edited by TGH 2026-09-07
$ec_lang['lpn_control_dangling_note']='ច្បាប់ត្រួតពិនិត្យទាំងនេះនិយាយពីធាតុមួយដែលលែងមាននៅក្នុងគម្រោងនេះទៀតហើយ ដូច្នេះពួកវាត្រូវបានលុបចេញ៖ {ids}';
$ec_lang['lpn_control_unreadable_note']='ច្បាប់ត្រួតពិនិត្យទាំងនេះមិនអាចអានបានទេ ដូច្នេះពួកវាត្រូវបានលុបចេញ៖ {ids}';
$ec_lang['lpn_control_inactive_note']='ច្បាប់ត្រួតពិនិត្យទាំងនេះសំដៅទៅធាតុមួយដែលមិនសកម្មក្នុងសេណារីយ៉ូនេះ ដូច្នេះពួកវាត្រូវបានមិនអើពើក្នុងការដំណើរការរបស់វា៖ {ids}';
$ec_lang['lpn_rule_inactive_note']='ក្បួនទាំងនេះសំដៅទៅធាតុមួយដែលមិនសកម្មក្នុងសេណារីយ៉ូនេះ ដូច្នេះពួកវាត្រូវបានមិនអើពើក្នុងការដំណើរការរបស់វា៖ {ids}';
$ec_lang['lpn_rule_dangling_note']='ក្បួនទាំងនេះសំដៅលើធាតុមួយដែលលែងមាននៅក្នុងគម្រោងនេះទៀតហើយ ដូច្នេះពួកវាត្រូវបានមិនអើពើក្នុងការដំណើរការនេះ៖ {ids}';
$ec_lang['lpn_rule_unreadable_note']='ក្បួនទាំងនេះមិនអាចអានបានទេ ដូច្នេះពួកវាត្រូវបានមិនអើពើក្នុងការដំណើរការនេះ៖ {ids}';
$ec_lang['lpn_settings_text_size']='ទំហំអក្សរ (ភិចសែល)';
// Symbols (node circles, pipe width, flow arrows, vertex handles) are sized as a MULTIPLE of the
// text size rather than in their own units (Tom, 2026-07-30), so one number changes how big
// everything on the map is and symbols follow the text into map-vs-screen units automatically.
$ec_lang['lpn_settings_symbol_size']='ទំហំសញ្ញា (ភិចសែល)';
$ec_lang['lpn_settings_link_width']='ទទឹងខ្សែតំណ (ភិចសែល)';
// Task 549: turning the flow arrows off. "Flow direction" is the profession's own phrase and
// EPANET's own display option, so it is named rather than explained; the tip carries the two things
// the label cannot say, which are that the arrows only appear once there are results and that the
// setting travels with the project.
$ec_lang['lpn_settings_show_arrows']='ព្រួញទិសលំហូរ';
$ec_lang['lpn_settings_show_arrows_tip']='គូរព្រួញលើបំពង់នីមួយៗបង្ហាញទិសដែលទឹកហូរ។ ព្រួញបង្ហាញបន្ទាប់ពីការដំណើរការ ហើយការបិទវាមិនផ្លាស់ប្ដូរលទ្ធផលទេ។';
$ec_lang['lpn_settings_align_labels']='តម្រឹមស្លាកតំណតាមខ្សែតំណ';
$ec_lang['lpn_settings_readability_bias']='អង្សាពីខាងឆ្វេងបន្ទាត់បញ្ឈរ មុននឹងស្លាកមួយត្រូវបានបង្វិលត្រឡប់';
$ec_lang['lpn_settings_readability_bias_tip']='បង្វិលស្លាកមួយត្រឡប់ ដើម្បីរក្សាទុកឲ្យវានៅត្រង់ នៅពេលវាទេពីខាងឆ្វេងបន្ទាត់បញ្ឈរលើសពីចំនួនអង្សានេះ។';
$ec_lang['lpn_settings_mask_labels']='ផ្ទៃខាងក្រោយតាន់ពណ៌ពីក្រោយស្លាក';
$ec_lang['lpn_settings_text_halo']='ទទឹងគ្រោងជុំវិញអក្សរ (ភាគរយនៃទំហំអក្សរ)';
$ec_lang['lpn_settings_text_halo_tip']='ទទឹងនៃគ្រោងរឹងនៅពីក្រោយអក្សរលើផែនទី ជាភាគរយនៃទំហំអក្សរ។ អនុវត្តនៅពេលបើក ផ្ទៃខាងក្រោយរឹងនៅពីក្រោយស្លាក។';
// Task 408: dragging a label away from its node draws a leader line, and this pulls that line onto
// a round angle when the drag comes close to one. The values are numbers and the degree sign, which
// need no translation; "Off" borrows lpn_settings_legend_off, the same word for the same idea.
// **NOT "snap to grid"** -- nothing here snaps to a grid of positions, and a reader who has used a
// drawing program would expect exactly that from those words.
$ec_lang['lpn_settings_leader_snap']='ស្អិតបន្ទាត់នាំទៅមុំកំណត់';
// Edited by TGH 2026-09-07
// **THE LABELING THRESHOLD** (Tasks 669 and 705). The row's name is Tom's own wording from the
// Task 705 restorations. Its capture button reuses lpn_settings_label_use_view, the customer
// row's key, because it is the same button doing the same thing. The placeholder is the only place
// on screen that says what a blank box means. The length unit is shown beside the box at run time.
$ec_lang['lpn_settings_label_max_width']='បង្ហាញស្លាកនៅពេលពង្រីកដល់ទទឹងផែនទីនេះ ឬតូចជាង';
// **NO LONGER SAYS ANYTHING ABOUT SYMBOL SIZE** (Task 705, Tom, 2026-09-22: *"I'd prefer not to have
// two rules"*, removing the "piggyback" where a blank box here also decided where symbols stopped
// growing). That rule now lives entirely in lpn_settings_symbol_cap_tip below.
// **0 IS NEVER, IN THE CUSTOMER TIP'S OWN WORDING** (2026-09-23, replacing "Thematic map
// (colors only)"). See lpn_labels_customer_width_tip above for the pattern this follows.
// **LAST SENTENCE REMOVED** (Tom, 2026-09-23 (c): "similar to the all labels tip, but with the
// last sentence removed since it's misleading") -- "Text you placed yourself stays, and your label
// choices are kept either way" implied this row decides what survives, which it does not.
$ec_lang['lpn_settings_label_max_width_tip']='ស្លាកត្រូវបានគូរតែខណៈទិដ្ឋភាពផែនទីមានទទឹងនេះ ឬតូចជាងប៉ុណ្ណោះ។ ទុកប្រអប់ទទេ ដើម្បីគូរពួកវានៅគ្រប់កម្រិតពង្រីក។ វាយបញ្ចូល 0 ដើម្បីមិនដែលគូរស្លាកមួយ នៅកម្រិតពង្រីកណាមួយឡើយ។';
// **"ALWAYS SHOW", NOT "ALWAYS SHOW LABELS"** (Tom, 2026-09-23 (a)) -- shared as the placeholder
// for both the all-labels row above and the customer row (lpn_labels_customer_width_tip's row),
// so a word this generic does not need "labels" or "customer labels" to say what a blank box means.
$ec_lang['lpn_settings_label_always']='បង្ហាញជានិច្ច';
// **THE ONE MAXIMUM-SYMBOL-SIZE RULE** (Task 705, his own wording, 2026-09-22: *"Prevent nodes from
// scaling larger than __ times the length of the __ percentile pipe"*). Split across three keys
// because the row holds two number boxes; the row label is the leading fragment, `_mid` sits
// between the boxes and `_post` follows the second one (which is shown as a percentage, so "20"
// reads as "20% percentile pipe").
$ec_lang['lpn_settings_symbol_cap_sentence']='ការពារថ្នាំងមិនឲ្យពង្រីកលើសពី {n} ដង នៃប្រវែងនៃ {p} បំពង់ភាគរយទី';
$ec_lang['lpn_settings_symbol_cap_tip']='ថ្នាំងឈប់រក្សាទំហំអេក្រង់របស់វា នៅពេលអង្កត់ផ្ចិតលើផែនទីរបស់វាស្មើនឹងចំនួនដងនេះនៃប្រវែងបំពង់នៅភាគរយនេះនៃប្រវែងបំពង់ទាំងអស់ក្នុងបណ្ដាញ។ លើសពីចំណុចនោះលើផែនទី ថ្នាំង បំពង់ និងនិមិត្តសញ្ញាផ្សេងទៀតតូចចុះលើអេក្រង់ខណៈអ្នកពង្រីកចេញ។ អាងស្តុក និងធុងទឹកជាករណីលើកលែង ហើយរក្សាទំហំអេក្រង់របស់ពួកវានៅគ្រប់កម្រិតពង្រីក។';
// Fading the symbols (not the labels) is a LAYOUT aid: it lets a backdrop aerial or plan show
// through the network while you place nodes on top of it (Tom, 2026-07-30).
$ec_lang['lpn_settings_symbol_opacity']='ភាពស្រអាប់សញ្ញា (០ ដល់ ១)';
// The counterpart control: fade the backdrop image so a busy or dark one stops swallowing the
// network drawn over it (Tom, 2026-07-30).
$ec_lang['lpn_settings_backdrop_opacity']='ភាពស្រអាប់រូបភាពផ្ទៃខាងក្រោយ (០ ដល់ ១)';
// Task 617: a display-time filter on the street or satellite tiles only; the drawing and the credit are untouched.
$ec_lang['lpn_settings_basemap_style']='រចនាប័ទ្មផែនទីមូលដ្ឋាន';
$ec_lang['lpn_basemap_style_normal']='ធម្មតា';
$ec_lang['lpn_basemap_style_muted']='ស្រទន់';
$ec_lang['lpn_basemap_style_faded']='ស្រាល';
$ec_lang['lpn_basemap_style_grayscale']='ពណ៌ប្រផេះ';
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
$ec_lang['lpn_settings_legend_position']='ទីតាំងតារាងសញ្ញាស្លាក';
// ROADMAP Task 529. Tom, 2026-08-25, after a phone session: *"one of the legend placement options
// must be 'Off'... Especially the labels legend. With all the control we have given the user, the
// legend is of less value now compared to when we were distinguishing coloured numbers."*
// It sits in the placement dropdown, not beside it as a checkbox, because where the box goes and
// whether it goes anywhere are one decision.
$ec_lang['lpn_settings_legend_off']='គ្មាន';
// Split from `lpn_settings_legend_off` 2026-09-02 (Task 573 Wave 0). One key served a legend
// POSITION list and a leader-snap ANGLE list; English 'Off' covers both and Spanish does not
// (Ninguno for a position, Desactivado for a switch), so one of the two selects was going to be
// wrong in most of the 26.
$ec_lang['lpn_settings_snap_off']='បិទ';
$ec_lang['lpn_settings_legend_top_left']='កំពូលឆ្វេង';
$ec_lang['lpn_settings_legend_top_right']='កំពូលស្ដាំ';
$ec_lang['lpn_settings_legend_middle_left']='កណ្ដាលឆ្វេង';
$ec_lang['lpn_settings_legend_middle_right']='កណ្ដាលស្ដាំ';
$ec_lang['lpn_settings_legend_bottom_left']='បាតឆ្វេង';
$ec_lang['lpn_settings_legend_bottom_right']='បាតស្ដាំ';
$ec_lang['lpn_settings_color_node_field']='ពណ៌ថ្នាំង';
$ec_lang['lpn_settings_color_link_field']='ពណ៌បំពង់';
$ec_lang['lpn_settings_color_ramp']='ប្រព័ន្ធពណ៌';
$ec_lang['lpn_settings_color_credits']='ការទទួលស្គាល់';
$ec_lang['lpn_color_ramp_epanet']='ខៀវទៅក្រហម (EPANET)';
$ec_lang['lpn_color_ramp_viridis']='ស្វាយទៅលឿង (ងាយសម្គាល់ពណ៌មួយពីមួយទៀត)';
$ec_lang['lpn_color_ramp_gray']='ប្រផេះស្រាលទៅប្រផេះខ្មៅ';
$ec_lang['lpn_settings_color_reverse']='បញ្ច្រាសលំដាប់ពណ៌';
$ec_lang['lpn_color_none']='គ្មានពណ៌';
$ec_lang['lpn_settings_color_key_position']='ទីតាំងតារាងសញ្ញាពណ៌';
$ec_lang['lpn_settings_color_breaks']='ព្រំដែនជួរពណ៌';
$ec_lang['lpn_settings_color_equal_intervals']='ចន្លោះស្មើគ្នា';
$ec_lang['lpn_settings_color_equal_counts']='ចំនួនស្មើគ្នា';
$ec_lang['lpn_settings_color_no_values']='មិនទាន់មានតម្លៃសម្រាប់ប្រើនៅឡើយទេ។ សូមដោះស្រាយបណ្ដាញជាមុនសិន។';
$ec_lang['lpn_confirm_restore_defaults']='កំណត់ការកំណត់ទាំងអស់ឡើងវិញ (បុព្វបទលេខសម្គាល់ តម្លៃចាប់ផ្ដើម ការកំណត់ឧបករណ៍ដោះស្រាយ រូបរាងផែនទី ទីតាំងតារាងសញ្ញា និងស្លាកដែលមើលឃើញ) ទៅតម្លៃដើមរបស់វាមែនទេ? បណ្ដាញរបស់អ្នកមិនផ្លាស់ប្ដូរទេ។ ការកំណត់ជារបស់គម្រោងដែលកំពុងបើក ដូច្នេះគម្រោងផ្សេងទៀតរបស់អ្នករក្សាការកំណត់ផ្ទាល់ខ្លួនរបស់វា។';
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
$ec_lang['lpn_settings_wipe_btn']='លុបអ្វីៗទាំងអស់នៅលើទំព័រនេះ';
$ec_lang['lpn_confirm_wipe']='លុបអ្វីៗទាំងអស់ដែលបានរក្សាទុកសម្រាប់ទំព័រនេះ — គម្រោងគ្រប់មួយ រូបភាពផ្ទៃខាងក្រោយគ្រប់មួយ ការកំណត់ទាំងអស់ និងជម្រើសខ្នាតវាស់របស់អ្នក — រួចផ្ទុកទំព័រឡើងវិញដូចអ្នកចូលមើលថ្មីម្នាក់នឹងឃើញមែនទេ? សកម្មភាពនេះមិនអាចត្រឡប់វិញបានទេ។';

// Share this calculation (ROADMAP Task 228). template_share_link and template_share_copied were
// RETIRED in Task 438 Wave 0: the duplicate control under the Printable Title is gone, the
// navbar's calc_copy_link is the only way to copy a link, and two labels for one behaviour would
// have invited 26 translators to invent a distinction the code does not have. This one survives
// because lib/Menus.lib.php still reads it for the manual-copy box.
$ec_lang['template_share_manual']='ចម្លងតំណនេះ៖';

// Extended-period simulation: the clock, the run, and the control that steps through it
// (ROADMAP Task 248 and its 248.01 child). The seven settings keep EPANET's own names, because a
// reader who has used EPANET recognises them and a reader who has not is no worse off for a plain
// two-word phrase. Times are written the way EPANET writes them, so the tip has to say that a
// plain number means hours.
$ec_lang['lpn_time_menu']='ពេលវេលា';
// lpn_time_menu_tip was DELETED on 2026-09-08 (Tom: "Time menu tip: Delete."). It named the bottom
// pane's Time tab, that tab is gone, and it had been supplied to pageConfig and read by nothing
// since. Removed from all 27 language files and from the pageConfig supply in the same pass.
$ec_lang['lpn_time_duration']='រយៈពេលដំណើរការសរុប';
$ec_lang['lpn_time_hyd_step']='ចន្លោះពេលធារាសាស្ត្រ';
$ec_lang['lpn_time_pattern_step']='ចន្លោះពេលលំនាំ';
$ec_lang['lpn_time_pattern_start']='ពេលចាប់ផ្ដើមលំនាំ';
$ec_lang['lpn_time_report_step']='ចន្លោះពេលរបាយការណ៍';
$ec_lang['lpn_time_report_start']='ពេលចាប់ផ្ដើមរបាយការណ៍';
$ec_lang['lpn_time_clock_start']='ម៉ោងនាឡិកានៅពេលចាប់ផ្ដើម';
$ec_lang['lpn_time_statistic']='ស្ថិតិ';
$ec_lang['lpn_time_stat_none']='គ្មាន';
$ec_lang['lpn_time_stat_averaged']='មធ្យម';
$ec_lang['lpn_time_stat_minimum']='អប្បបរមា';
$ec_lang['lpn_time_stat_maximum']='អតិបរមា';
$ec_lang['lpn_time_stat_range']='ជួរ';
$ec_lang['lpn_time_clock_day']='ថ្ងៃទី {day}, {clock}';
$ec_lang['lpn_time_format_tip']='សរសេរពេលវេលាជាម៉ោង និងនាទី ដូចជា 2:30។ លេខធម្មតាមានន័យជាម៉ោង ដូច្នេះ 8 មានន័យប្រាំបីម៉ោង។ កន្លះម៉ោងគឺ 0:30។';
$ec_lang['lpn_time_running']='កំពុងគណនាការក្លែងធ្វើលើរយៈពេលមួយ។';
// lpn_time_no_engine says "connect to the internet", which is true only offline. For the other causes
// of a failed extended period run the same note ends in {reason}, one of the three sentences below.
$ec_lang['lpn_time_engine_fetch_failed']='ការទាញយកឧបករណ៍ដោះស្រាយ EPANET បានបរាជ័យ។ ផ្ទុកទំព័រឡើងវិញដើម្បីព្យាយាមម្ដងទៀត។ ជញ្ជាំងភ្លើង ប្រូកស៊ី ឬផ្នែកបន្ថែមកម្មវិធីរុករកអាចកំពុងទប់ស្កាត់វា។';
$ec_lang['lpn_time_engine_start_failed']='កម្មវិធីរុករកមិនព្រមចាប់ផ្ដើមឧបករណ៍ដោះស្រាយ EPANET ទេ។ WebAssembly អាចត្រូវបានបិទដោយការកំណត់សុវត្ថិភាព ឬផ្នែកបន្ថែម។';
$ec_lang['lpn_time_engine_run_failed']='ការដំណើរការ EPANET បានបរាជ័យ។ នោះជាកំហុសនៅក្នុងទំព័រនេះ។ ប្រើតំណ {wrong} ដើម្បីរាយការណ៍វា។';
$ec_lang['lpn_time_slider']='ពេលវេលាកន្លងទៅនៃការក្លែងធ្វើ';
$ec_lang['lpn_time_no_period']='គម្រោងនេះមិនមានការក្លែងធ្វើលើរយៈពេលមួយកំណត់ទេ ដូច្នេះមានតែភ្លែតមួយប៉ុណ្ណោះដែលត្រូវបង្ហាញ។ កំណត់ រយៈពេលដំណើរការសរុប នៅក្នុង ការកំណត់, ការគណនា, ពេលវេលា ដើម្បីដំណើរការការក្លែងធ្វើលើរយៈពេលមួយ។';
$ec_lang['lpn_time_first']='ទៅដើម';
$ec_lang['lpn_time_prev']='ថយក្រោយ';
$ec_lang['lpn_time_play']='លេង';
$ec_lang['lpn_time_play_tip']='លេងចលនា';
$ec_lang['lpn_time_pause_tip']='ផ្អាកចលនា';
$ec_lang['lpn_time_pause']='ផ្អាក';
$ec_lang['lpn_time_next']='ទៅមុខ';
$ec_lang['lpn_time_last']='ទៅចុង';
$ec_lang['lpn_time_tank']='ធុងទឹក';
$ec_lang['lpn_time_level']='កម្រិតទឹក';
$ec_lang['lpn_time_run']='ដំណើរការ';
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
$ec_lang['lpn_time_run_done']='ការដំណើរការបានបញ្ចប់។ ពេលវេលារបាយការណ៍៖ {frames}។ ពេលវេលាចំណាយ៖ {secs} វិនាទី។';
$ec_lang['lpn_time_runbox_hide']='កុំបង្ហាញប្រអប់នេះទៀត';
$ec_lang['lpn_settings_runbox']='បង្ហាញប្រអប់វឌ្ឍនភាពដំណើរការ';
$ec_lang['lpn_settings_runbox_tip']='ប្រអប់ដែលរាយការណ៍វឌ្ឍនភាព និងលទ្ធផលនៃការដំណើរការ។ នៅពេលបិទ ការដំណើរការដែលបានបញ្ចប់ប្រាប់អ្វីដដែលក្នុងបន្ទាត់ស្ថានភាពរយៈពេលពីរបីវិនាទីជំនួសវិញ។ នេះជាការកំណត់សម្រាប់កម្មវិធីរុករកនេះ មិនមែនសម្រាប់គម្រោងទេ។';
$ec_lang['lpn_time_run_failed']='ការដំណើរការមិនបានបញ្ចប់ទេ ដូច្នេះគ្មានលទ្ធផលសម្រាប់ពេលវេលាក្រោយៗទេ។';
$ec_lang['lpn_time_run_report']='ការដំណើរការ៖ របាយការណ៍';
$ec_lang['lpn_time_run_report_copied']='បានចម្លង';
$ec_lang['lpn_time_run_report_tip']='របាយការណ៍ដែល EPANET សរសេរសម្រាប់ការដំណើរការចុងក្រោយ ពាក្យតាមពាក្យ៖ ថាតើវាប្រសព្វ និងការព្រមានណាមួយ។ អត្ថបទត្រូវបានផលិតដោយឧបករណ៍ដោះស្រាយ EPANET មិនមែនដោយទំព័រនេះទេ។';

$ec_lang['lpn_time_speed']='ល្បឿន';
$ec_lang['lpn_time_speed_tip']='ល្បឿននៃការចាក់ត្រឡប់';

// ---- The Settings box (ROADMAP Task 441) ----------------------------------------------------
// One box for everything that belongs to the whole project: Labels, Settings, Time and Coloring,
// with an index down the left and a search across the top. The section titles are not new keys --
// each borrows the name it already had (lpn_tool_labels, lpn_tool_settings, lpn_time_menu,
// lpn_settings_colors), so the box cannot drift from the doors that open it.
$ec_lang['lpn_settings_search']='ស្វែងរកការកំណត់';
// **AND-OF-WORDS, STATED AS SUCH** (Tom, 2026-09-23 (g): "can Settings filter work as an AND word
// search? I think it currently works as an entire string search."). It did -- filterSetboxContainer()
// tested the whole typed string as one substring. It now splits on whitespace and requires every
// word somewhere in a row's own searchable text (setboxUnitText()'s name+tip+aria-label+placeholder
// join), so "zoom label" finds a row without either word next to the other. His own sentence is the
// tip, verbatim.
$ec_lang['lpn_settings_search_tip']='បញ្ចូលពាក្យមួយ ឬច្រើន ដើម្បីមើលការកំណត់ដែលលើកឡើងពីពួកវាទាំងអស់។';
$ec_lang['lpn_settings_no_match']='គ្មានការកំណត់ណាមួយនិយាយពីពាក្យនោះទេ។';
// The grab strip between the two panes (ROADMAP Task 576). An aria-label, so it is a NAME rather
// than an instruction: what the control adjusts, not how to operate it.
$ec_lang['lpn_setbox_divider']='ទទឹងបញ្ជីផ្នែក ការកំណត់';
$ec_lang['lpn_rpane_empty']='មិនទាន់មានអ្វីនៅទីនេះនៅឡើយទេ។ អ្វីៗដែលជារបស់គម្រោងទាំងមូល នៅក្នុងការកំណត់។';
$ec_lang['lpn_time_settings_open']='ការកំណត់ពេលវេលា';

// ---- The Settings box's four categories (ROADMAP Task 441, restructured) ---------------------
// Tom, 2026-08-18, using the box for the first time: the four sections it opened with were the
// four panels it had absorbed, which is a history rather than a structure. These are his own
// groupings. THERE IS NO SECTION CALLED "SETTINGS": the box is Settings, so nothing inside it
// repeats the word.
// "Symbology" is the standard word -- QGIS, ArcGIS and Bentley all use it -- and covers both the
// colour a value is drawn in and the label printed beside it.
// "Hydraulics" is EPANET's own name for the friction-method/accuracy/engine group, which also
// leaves room for its siblings (Quality, Reactions) as they arrive.
$ec_lang['lpn_settings_sec_symbology']='ការមើលឃើញទិន្នន័យ';
$ec_lang['lpn_settings_sec_assets']='ធាតុ';
$ec_lang['lpn_settings_sec_calculation']='ការគណនា';
// ROADMAP Task 247. A customer label's CONTENT is the node rows above it (Tom: "Customer labels
// would follow Node styles"), so this section has one control and no checkboxes: how close the
// view has to be before a service is worth lettering.
$ec_lang['lpn_settings_sym_customer']='អតិថិជន';
$ec_lang['lpn_labels_customer_note']='ស្លាកអតិថិជនបង្ហាញតម្លៃដែលបានជ្រើសរើសនៅទីនេះ។ វាត្រូវបានគូរនៅទំហំអក្សរដូចគ្នានឹងស្លាកផ្សេងទៀតទាំងអស់នៅលើផែនទី។';
// **THE ROW NAME IS lpn_settings_label_max_width NOW, NOT A KEY OF ITS OWN** (Tom, 2026-09-23:
// "Make the Customer labels and All labels zoom limits settings interfaces identical... Both to
// say 'Show labels when zoomed to this map width or less'"). KEY DELETED: lpn_labels_customer_width
// -- nothing renders it and nothing checks it; it was untranslated in every other language, so
// deleting it costs no translation. The tip stays its own key, since its WORDS differ from the
// all-labels tip (this row's own gate, plus the (e) qualifier that the all-labels limit wins).
$ec_lang['lpn_labels_customer_width_tip']='ស្លាកអតិថិជនត្រូវបានគូរតែខណៈទិដ្ឋភាពផែនទីមានទទឹងនេះ ឬតូចជាងប៉ុណ្ណោះ។ ទុកប្រអប់ទទេ ដើម្បីគូរពួកវានៅគ្រប់កម្រិតពង្រីក។ វាយបញ្ចូល 0 ដើម្បីមិនដែលគូរស្លាកអតិថិជនមួយ នៅកម្រិតពង្រីកណាមួយឡើយ។ វាគ្មានប្រសិទ្ធិភាពទេ ប្រសិនបើវាធំជាងការកំណត់ស្រដៀងគ្នាសម្រាប់ស្លាកទាំងអស់។';
// ROADMAP Task 247. The capture button beside the width above (Tom, 2026-09-19: "Widest view: Add a
// 'Use current view' button like the other one we restored in a different branch."). The SAME key
// name and the same words as that control, deliberately: it is one idea and a reader who has met it
// once must not have to learn a second wording for it.
$ec_lang['lpn_settings_label_use_view']='ប្រើទិដ្ឋភាពបច្ចុប្បន្ន';
$ec_lang['lpn_settings_page']='ទំព័រ';
$ec_lang['lpn_saved_project']='បានរក្សាទុកជាមួយគម្រោង';
$ec_lang['lpn_saved_browser']='បានរក្សាទុកក្នុងកម្មវិធីរុករកនេះ';
$ec_lang['lpn_saved_session']='មិនបានរក្សាទុក';
$ec_lang['lpn_settings_hydraulics']='ធារាសាស្ត្រ';
$ec_lang['lpn_settings_quality']='គុណភាពទឹក';
$ec_lang['lpn_settings_quality_track']='ប៉ារ៉ាម៉ែត្រគុណភាព';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_quality_track_tip']='ជ្រើសរើសអ្វីដែលការដំណើរការគួរតាមដានតាមបំពង់៖ រយៈពេលប៉ុន្មានដែលទឹកបាននៅក្នុងប្រព័ន្ធ វាមកពីណា ឬសារធាតុគីមីមួយដែលប្រតិកម្មខណៈវាធ្វើដំណើរ។ មានតែសារធាតុគីមីប៉ុណ្ណោះដែលត្រូវការមេគុណ។';
$ec_lang['lpn_settings_quality_source']='ថ្នាំងតាមដាន';
$ec_lang['lpn_settings_quality_source_tip']='ថ្នាំងដែលទឹករបស់វាត្រូវបានតាមដាន។ ថ្នាំងផ្សេងទៀតទាំងអស់នឹងបង្ហាញចំណែកទឹករបស់វាដែលមកពីថ្នាំងនោះ។';
$ec_lang['lpn_quality_none']='គ្មានអ្វី';
$ec_lang['lpn_quality_trace']='ការតាមដានប្រភព';
$ec_lang['lpn_quality_chemical']='សារធាតុគីមីមួយដែលប្រតិកម្ម';
$ec_lang['lpn_quality_needs_run']='គុណភាពទឹកត្រូវបានផ្ទុកតាមបំពង់ ខណៈទឹកធ្វើដំណើរ ដូច្នេះវាត្រូវការការក្លែងធ្វើលើរយៈពេលមួយ៖ ឧបករណ៍ដោះស្រាយ EPANET និងរយៈពេលដំណើរការសរុប។ កំណត់ រយៈពេលដំណើរការសរុប នៅក្រោម ពេលវេលា រួចចុច ដំណើរការ។';
// **THE CHEMICAL / REACTION MODE** (ROADMAP Task 566, dev/water-quality.md). EPANET's own words
// throughout: bulk and wall reaction coefficient, initial quality, concentration. The unit of a
// concentration is TEXT the document states beside the chemical name and is never converted, which
// is why there is no unit family and no unit key here.
// R-323: "Our interface is very clear that these don't matter to the calculations. But
// explanation aside, our interface is arguably less friendly than EPANET because they have a
// dropdown for Mass Units ... and they don't 'require' the chemical name." Split into a name (this
// key) and a Mass units dropdown (lpn_quality_mass_units) below, matching EPANET's own Parameter
// and Mass Units fields; the name is optional, exactly as EPANET's own is.
$ec_lang['lpn_quality_chemical_name']='សារធាតុគីមី និងឯកតា';
$ec_lang['lpn_quality_chemical_name_tip']='សារធាតុគីមីដែលកំពុងតាមដាន ឧទាហរណ៍ ក្លរីន។ ទុកឲ្យទទេដើម្បីប្រើស្លាកលំនាំដើមរបស់ EPANET គឺ Chemical។ បង្ហាញនៅលើរបាយការណ៍ ប៉ុន្តែមិនត្រូវបានប្រើក្នុងការគណនាទេ។';
$ec_lang['lpn_quality_mass_units']='ឯកតាម៉ាស់';
$ec_lang['lpn_quality_mass_units_tip']='ផ្នែកខ្នាតនៃធាតុគុណភាព ពីជម្រើស EPANET ពីរ។';
$ec_lang['lpn_quality_unit_ug']='µg/L';
// R-322: "Quality tolerance: I don't see this in our interface. Is it missing?" "Relative
// diffusivity: I don't see this in our interface. Is it missing?" Both were carried in the file
// and handed to the engine with no box to read or change them from; EPANET's own names and its own
// defaults (0.01 and 1.0), shown only for a chemical, which is all either one means anything to.
$ec_lang['lpn_quality_tolerance']='ភាពអត់ធ្មត់គុណភាព';
$ec_lang['lpn_quality_tolerance_tip']='ភាពខុសគ្នានៃកំហាប់ក្រោមតម្លៃដែល EPANET ចាត់ទុកទឹកពីរដុំជាប់គ្នាជាមួយ។ ទទេប្រើលំនាំដើមរបស់ EPANET គឺ 0.01។';
// R-323: "We could put it in Properties, Find, and Tables as '{chemical} concentration', and that
// would be very cool." One template, read by qualityLabel() everywhere a concentration is named.
$ec_lang['lpn_quality_named_concentration']='កំហាប់ {chemical}';
// R-349, the link half of R-323: linkQualityLabel()'s named-chemical case. A whole template
// ("Average" is never glued to lpn_quality_named_concentration's own string at render time).
$ec_lang['lpn_quality_named_avg_concentration']='កំហាប់ {chemical} មធ្យម';
$ec_lang['lpn_quality_initial']='គុណភាពដំបូង';
// Edited by TGH 2026-09-07
$ec_lang['lpn_quality_initial_tip']='បរិមាណសារធាតុគីមីនៅថ្នាំងនេះនៅពេលការដំណើរការចាប់ផ្ដើម។ អាងស្តុករក្សាតម្លៃនេះពេញការដំណើរការទាំងមូល ដែលជារបៀបធម្មតាដើម្បីចែងកម្រិតសល់ចេញពីរោងចក្រប្រព្រឹត្តកម្ម។ ទទេមានន័យថា 0។';
$ec_lang['lpn_result_concentration']='កំហាប់';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_concentration_tip']='បរិមាណសារធាតុគីមីដែលនៅសល់នៅចំណុចនេះ បន្ទាប់ពីដឹកជញ្ជូន និងប្រតិកម្ម។ ខ្នាតគឺខ្នាតដែលបានបញ្ចូលជាមួយឈ្មោះសារធាតុគីមី ក្រោម ការកំណត់, ការគណនា, គុណភាពទឹក។';
// **THE BOOSTER DOSE AND THE TANK MIXING MODEL** (ROADMAP Task 579), EPANET's `[SOURCES]` and
// `[MIXING]`. EPANET's own words throughout, and its own four source types and four mixing models,
// because an engineer choosing between them is choosing between real pieces of equipment and real
// tank behaviour. A source strength has no unit family for the same reason an initial quality has
// none: it is written in the units named beside the chemical, and nobody converts it.
$ec_lang['lpn_source_type']='ប្រភេទប្រភព';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_type_tip']='ប្រភេទដូសដែលថ្នាំងនេះដាក់ទៅលើទឹកឆ្លងកាត់វា។ កំហាប់ចាត់ទុកទឹកចូលបណ្ដាញត្រង់ទីនេះថាមកដល់នៅតម្លៃ គុណភាពប្រភព។ ម៉ាស៊ីនបន្ថែមម៉ាស់ បន្ថែមម៉ាស់សារធាតុគីមីរាល់នាទី មិនថាលំហូរប៉ុន្មានទេ។ ម៉ាស៊ីនកំណត់ចំណុចដល់ លើកកំហាប់ចេញពីថ្នាំងនេះឡើងដល់តម្លៃ គុណភាពប្រភព ហើយមិនលើសពីនោះទេ។ ម៉ាស៊ីនតាមអត្រាលំហូរ បន្ថែមតម្លៃ គុណភាពប្រភព ទៅនឹងអ្វីដែលមាននៅក្នុងទឹករួចហើយ។';
// R-350: "Source type should default to none... it's ignored if Source Quality is blank." The
// disabled state's own word, shown only while the box beside it carries no quality.
$ec_lang['lpn_source_type_none']='គ្មាន';
$ec_lang['lpn_source_type_concen']='កំហាប់';
$ec_lang['lpn_source_type_mass']='ម៉ាស៊ីនបន្ថែមម៉ាស់';
$ec_lang['lpn_source_type_setpoint']='ម៉ាស៊ីនកំណត់ចំណុចដល់';
$ec_lang['lpn_source_type_flowpaced']='ម៉ាស៊ីនតាមអត្រាលំហូរ';
$ec_lang['lpn_source_quality']='គុណភាពប្រភព';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_quality_tip']='កម្លាំងនៃដូស។ សម្រាប់គ្រប់ប្រភេទលើកលែងម៉ាស៊ីនបន្ថែមម៉ាស់ នេះជាកំហាប់ ជាខ្នាតដែលដាក់ឈ្មោះនៅជាប់សារធាតុគីមី ក្រោម ការកំណត់, ការគណនា, គុណភាពទឹក; សម្រាប់ម៉ាស៊ីនបន្ថែមម៉ាស់ វាជាលំហូរម៉ាស់ក្នុងមួយនាទី។ ទទេមានន័យថាគ្មានប្រភពសារធាតុគីមី ដែលសមមូលនឹង 0 តាមមុខងារ។';
$ec_lang['lpn_source_pattern']='លំនាំប្រភព';
$ec_lang['lpn_source_pattern_tip']='លំនាំពេលវេលាមួយដែលធ្វើមាត្រដ្ឋានដូសនេះពេញការដំណើរការ សម្រាប់ម៉ាស៊ីនដែលមិនថេរ។ គ្មានលំនាំមានន័យថាដូសនេះដូចគ្នារាល់ជំហាន។';
$ec_lang['lpn_mixing_model']='គំរូការលាយ';
$ec_lang['lpn_mixing_model_tip']='របៀបដែលទឹកដែលមាននៅក្នុងធុងទឹកនេះរួចហើយ លាយជាមួយទឹកចូលថ្មី។ ការលាយពេញលេញកូរធុងទឹកទាំងមូលក្នុងពេលតែមួយ។ ការលាយពីរផ្នែក បំពេញតំបន់ចូលមុន រួចហើយបញ្ជូនផ្នែកនៅសល់បន្ត។ លំហូរចេញមុនចូលមុន (FIFO) ផ្លាស់ទីទឹកតាមលំដាប់ដែលវាបានមកដល់។ លំហូរចេញក្រោយចូលមុន (LIFO) ជង់វា ដូច្នេះទឹកចូលចុងក្រោយគឺជាទឹកចេញមុនគេ។ ជម្រើសនេះផ្លាស់ប្ដូរអាយុទឹក និងកំហាប់នៅសល់ ហើយវាមិនផ្លាស់ប្ដូរសម្ពាធ ឬលំហូរណាមួយឡើយ។';
$ec_lang['lpn_mixing_mixed']='ការលាយពេញលេញ';
$ec_lang['lpn_mixing_2comp']='ការលាយពីរផ្នែក';
$ec_lang['lpn_mixing_fifo']='លំហូរចេញមុនចូលមុន (FIFO)';
$ec_lang['lpn_mixing_lifo']='លំហូរចេញក្រោយចូលមុន (LIFO)';
$ec_lang['lpn_mixing_fraction']='ចំណែកនៃការលាយ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mixing_fraction_tip']='ចំណែកនៃទំហំធុងទឹកដែលតំបន់ចូលកាន់កាប់ រវាង 0 និង 1។ មានតែការលាយពីរផ្នែកប៉ុណ្ណោះដែលប្រើវា។ ទុកវាទទេ ហើយធុងទឹកទាំងមូលក្លាយជាតំបន់ចូល ដែលជាអ្វីដែល EPANET សន្មត។';
$ec_lang['lpn_reaction_bulk']='មេគុណប្រតិកម្មក្នុងខ្លួនទឹក';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_bulk_tip']='ប្រតិកម្មនៅក្នុងខ្លួនទឹក (មើលជំនួយ EPANET) ប្រើសម្រាប់បំពង់ និងធុងទឹកគ្រប់មួយដែលគ្មានមេគុណផ្ទាល់ខ្លួន។ លេខអវិជ្ជមានបំបែកសារធាតុគីមី ហើយលេខវិជ្ជមានបង្កើនវា។ ទទេមានន័យថាគ្មានប្រតិកម្មក្នុងខ្លួនទឹក។';
$ec_lang['lpn_reaction_wall']='មេគុណប្រតិកម្មនៅជញ្ជាំងបំពង់';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_wall_tip']='ប្រតិកម្មនៅជញ្ជាំងបំពង់ ប្រើសម្រាប់បំពង់គ្រប់មួយដែលគ្មានតម្លៃផ្ទាល់ខ្លួន។ លេខអវិជ្ជមានបំបែកសារធាតុគីមី។ ប្រតិកម្មនេះជាលំដាប់ទីមួយ លុះត្រាតែឯកសារ EPANET ដែលបាននាំចូលចែងលំដាប់ផ្សេង ដូច្នេះមេគុណនេះជាប្រវែងក្នុងមួយថ្ងៃ សរសេរជាឯកតាប្រវែងរបស់គម្រោង។ ប្រអប់ទទេមានន័យថាគ្មានប្រតិកម្មនៅជញ្ជាំងទេ។';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_pipe_tip']='បំពង់នេះតែម្នាក់ឯង។ ទុកវាទទេ ហើយបំពង់នេះប្រើមេគុណដែលបានកំណត់សម្រាប់បណ្ដាញទាំងមូល ក្រោម ការកំណត់, គុណភាពទឹក។';
// The tank's own coefficient. EPANET's Tank properties call it exactly this, and the popup it
// stands in is a tank's, so the word "tank" would only be said twice.
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_tank_tip']='ប្រតិកម្មក្នុងទឹកដែលផ្ទុកក្នុងធុងទឹកនេះ ជាអត្រាគិតជា 1/ថ្ងៃ។ លេខអវិជ្ជមានបំបែកសារធាតុគីមី ហើយលេខវិជ្ជមានបង្កើនវា។ ទឹកស្ថិតក្នុងធុងទឹកយូរជាងស្ថិតក្នុងបំពង់ណាមួយ ដូច្នេះច្រើនតែជាកន្លែងដែលកម្រិតសល់បាត់បង់។ ទទេមានន័យថាប្រើមេគុណប្រតិកម្មក្នុងខ្លួនទឹកដែលបានកំណត់សម្រាប់បណ្ដាញទាំងមូល ក្រោម ការកំណត់, ការគណនា, គុណភាពទឹក។';
// Three column headings, in tables whose tab already says what the parts are. Column width is king,
// so each drops the word "coefficient" that the popup label carries in full.
$ec_lang['lpn_reaction_bulk_short']='ប្រតិកម្មក្នុងខ្លួនទឹក';
$ec_lang['lpn_reaction_wall_short']='ប្រតិកម្មនៅជញ្ជាំង';
$ec_lang['lpn_reaction_tank_short']='ប្រតិកម្ម';
// The two unit words the coefficient labels are built from. Translatable, because the abbreviation
// for a day is not the same word everywhere.
$ec_lang['lpn_reaction_per_day']='1/ថ្ងៃ';
$ec_lang['lpn_reaction_day']='ថ្ងៃ';
// **THE FIVE A FILE COULD STATE AND NOTHING COULD SHOW** (Task 593). Net2 and Net3 both state all
// five; they parsed, round-tripped and reached the engine all along, and only the reader was
// missing. **Each tip says what the number DOES to the coefficients rather than restating the
// label**, because every one of these changes what a coefficient MEANS rather than scaling it --
// which is the whole reason the roadmap called a bare row worse than no row.
$ec_lang['lpn_reaction_order_bulk']='លំដាប់ប្រតិកម្មក្នុងខ្លួនទឹក';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_order_bulk_tip']='ដឺក្រេដែលកំហាប់ត្រូវបានលើកអំណាចនៅក្នុងប្រតិកម្មក្នុងខ្លួនទឹក។ មួយគឺជាលំដាប់ទីមួយ ដែលជាអ្វីដែលការបំបែកក្លរីនភាគច្រើនត្រូវបានធ្វើគំរូ ហើយជាអ្វីដែល EPANET សន្មតនៅពេលគ្មានអ្វីត្រូវបានចែង។ សូន្យធ្វើឲ្យអត្រានេះថេរ ដោយមិនអាស្រ័យលើបរិមាណសារធាតុគីមីនៅទីនោះទេ។ នេះមិនមែនជាមេគុណទេ៖ វាផ្លាស់ប្ដូរអត្ថន័យរបស់មេគុណក្នុងខ្លួនទឹក ដូច្នេះការប្ដូរវាផ្លាស់ប្ដូរចម្លើយគ្រប់មួយ ទោះបីមេគុណមិនបានផ្លាស់ប្ដូរក៏ដោយ។';
$ec_lang['lpn_reaction_order_tank']='លំដាប់ប្រតិកម្មធុងទឹក';
// **TANK REACTION ORDER EXISTS, AND THE TIP NOW SAYS WHERE** (Tom, 2026-09-07:
// "I am not finding that there is such a thing as tank reaction order. Please investigate."). It is
// EPANET's own `ORDER TANK` line in `[REACTIONS]`, and `EN_TANKORDER` in the toolkit; what it is
// missing is a box in EPANET's own interface, which is why looking for it there finds nothing. The
// tip carried a byte-identical copy of the BULK order tip until 2026-09-08, so it also never said
// what makes a tank order a separate number from a bulk one.
//
// The EPANET mention earns its place under the 2026-09-06 rule: a reader standing on this row who
// went looking for it in EPANET and did not find it is experiencing exactly that right now.
$ec_lang['lpn_reaction_order_tank_tip']='និទស្សន្តដែលកំហាប់ត្រូវលើកដល់ សម្រាប់ប្រតិកម្មក្នុងទឹកដែលផ្ទុកក្នុងធុងទឹក ដាច់ពីលំដាប់ប្រតិកម្មក្នុងខ្លួនទឹក ដូច្នេះធុងទឹកអាចធ្វើប្រតិកម្មតាមលំដាប់ខុសពីបំពង់។ លេខពិតណាក៏អនុញ្ញាត ហើយ 1 គឺជាលំនាំដើម។ EPANET ចែងវាជា ORDER TANK ក្នុងឯកសារ ហើយគ្មានកន្លែងបញ្ចូលវាក្នុងចំណុចប្រទាក់ EPANET ទេ។';
$ec_lang['lpn_reaction_order_wall']='លំដាប់ប្រតិកម្មនៅជញ្ជាំង';
// Edited by TGH 2026-09-07
// R-324: "Our Wall reaction order tip is wrong. We need to say '1 means that the wall reaction is
// dependent on the concentration in the bulk flow. 0 means it is not.'" His exact words.
$ec_lang['lpn_reaction_order_wall_tip']='តើប្រតិកម្មនៅជញ្ជាំងបំពង់អាស្រ័យលើបរិមាណសារធាតុគីមីនៅក្នុងទឹកដែរឬទេ។ លំដាប់ទីមួយមានន័យថាមែន ហើយមេគុណនៅជញ្ជាំងគឺជាប្រវែងក្នុងមួយថ្ងៃ។ លំដាប់សូន្យមានន័យថាមិនមែនទេ ហើយមេគុណក្លាយជាម៉ាស់ក្នុងផ្ទៃក្នុងមួយថ្ងៃវិញ។ EPANET អនុញ្ញាតតែពីរនេះប៉ុណ្ណោះ ដែលជាមូលហេតុដែលនេះជាប្រអប់ជ្រើសរើស មិនមែនជាលេខទេ។ វាក៏កំណត់ថាទំព័រនេះបំលែងមេគុណនៅជញ្ជាំងយ៉ាងណាដែរ ដូច្នេះជួរខាងលើវាមានអត្ថន័យខុសគ្នាទៅតាមអ្វីដែលអ្នកជ្រើសរើសនៅទីនេះ។';
$ec_lang['lpn_reaction_order_zero']='0, លំដាប់សូន្យ';
$ec_lang['lpn_reaction_order_first']='1, លំដាប់ទីមួយ';
// **EPANET'S OWN HELP SAYS "Limiting Concentration"** (Tom, 2026-09-08, having checked it:
// *"Purge 'potential' from this subject."*). Three translators independently rendered the old
// English as a concentration, against the words in front of them, which is what sent him to the
// help. `Limiting Potential` is still the KEYWORD in an EPANET file's [REACTIONS] section and is
// still written and read verbatim there; this is the label a person reads.
$ec_lang['lpn_reaction_limiting']='សក្ដានុពលកំណត់';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_limiting_tip']='កំហាប់មួយដែលសារធាតុគីមីផ្លាស់ទីទៅរក ជាជាងបំបែកទៅសូន្យ ឬកើនឡើងគ្មានទីបញ្ចប់។ ប្រតិកម្មយឺតចុះនៅពេលទឹកកាន់តែជិតវា ហើយឈប់នៅទីនោះ។ វាត្រូវបានសរសេរជាឯកតាដូចគ្នានឹងសារធាតុគីមីខ្លួនឯង ហើយ EPANET មិនបំលែងកំហាប់ឲ្យនរណាម្នាក់ទេ ដូច្នេះសរសេរវាជាឯកតាដែលបានចែងនៅជាប់សារធាតុគីមីនោះ។ ទុកវាទទេ ហើយគ្មានដែនកំណត់ទេ។';
$ec_lang['lpn_reaction_rough_corr']='ទំនាក់ទំនងជាមួយភាពក្រញ៉ោង';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_rough_corr_tip']='កត្តាដែលទាក់ទងមេគុណប្រតិកម្មនៅជញ្ជាំងជាមួយភាពរដិបរដុបនៃបំពង់នីមួយៗ ដូច្នេះបំពង់រដិបរដុបជាងធ្វើប្រតិកម្មលឿនជាង។ នៅពេលវាត្រូវបានកំណត់ មេគុណនៅជញ្ជាំងត្រូវបានគណនាសម្រាប់បំពង់នីមួយៗពីភាពរដិបរដុបរបស់វា ហើយមេគុណនៅជញ្ជាំងតែមួយខាងលើមិនត្រូវបានប្រើទេ។ មិនប្រើប្រសិនបើទទេ។';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_note']='ទំព័រនេះមិនផ្ដល់មេគុណប្រតិកម្មផ្ទាល់ខ្លួនរបស់វាទេ។ គ្មានតេស្តស្តង់ដារសម្រាប់វាទេ ហើយតម្លៃដែលបានបោះពុម្ពផ្សាយសម្រាប់ទឹកប្រភេទដូចគ្នាខុសគ្នារហូតដល់ដប់ដង ដូច្នេះលេខមួយផ្ដល់ជូននៅទីនេះនឹងត្រូវបានអានថាជាការណែនាំមួយ។ បញ្ចូលលេខមួយដែលអ្នកបានវាស់ ឬអាចដកស្រង់បាន ឬទុកប្រអប់ទទេសម្រាប់សារធាតុគីមីដែលមិនធ្វើប្រតិកម្ម។';
// **PUMP ENERGY AND COST** (ROADMAP Task 566, dev/pump-energy.md). EPANET's own words: efficiency,
// price, demand charge, energy pattern. The one section of this page whose answer is money, so the
// wording has to be careful in two places: there is no default price and the note says why, and the
// currency is a LABEL the user types, never a unit this page converts.
$ec_lang['lpn_settings_energy']='ថាមពល';
// The Reports fly-out (Tom, 2026-09-04). The parent says "report" once, so no row under it has to;
// the BOX titles still name the objects themselves, which is why lpn_energy_title and
// lpn_time_run_report keep the word and lpn_energy_menu and lpn_reports_epanet do not.
$ec_lang['lpn_reports_menu']='របាយការណ៍';
// Edited by TGH 2026-09-07
// Row label only (the box title is lpn_time_run_report). Tom, 2026-10-07: no row carries '(EPANET)';
// the tips say where a report comes from. Run is EPANET's verbatim report.
$ec_lang['lpn_reports_epanet']='ការដំណើរការ';
$ec_lang['lpn_energy_title']='ម៉ាស៊ីនបូម៖ របាយការណ៍ថាមពល';
$ec_lang['lpn_energy_menu']='ថាមពលម៉ាស៊ីនបូម';
$ec_lang['lpn_energy_efficiency']='ប្រសិទ្ធភាពម៉ាស៊ីនបូម (ភាគរយ)';
$ec_lang['lpn_energy_efficiency_tip']='ប្រសិទ្ធភាពពីខ្សែភ្លើងទៅទឹក ប្រើសម្រាប់ម៉ាស៊ីនបូមគ្រប់គ្រឿងដែលគ្មានខ្សែកោងប្រសិទ្ធភាពផ្ទាល់ខ្លួន។ EPANET ប្រើ 75 ភាគរយ នៅពេលគ្មានតម្លៃត្រូវបានចែង។';
$ec_lang['lpn_energy_price']='តម្លៃអគ្គិសនី';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_tip']='កម្លាំងអគ្គិសនីមួយគីឡូវ៉ាត់ម៉ោងចំណាយប៉ុន្មាន។ វាអនុវត្តចំពោះម៉ាស៊ីនបូមគ្រប់គ្រឿងដែលគ្មានតម្លៃផ្ទាល់ខ្លួន។ ទុកវាទទេ ហើយចំណាយគ្រប់យ៉ាងនៅក្នុងរបាយការណ៍ស្មើសូន្យ។';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_pump_price_tip']='កម្លាំងអគ្គិសនីមួយគីឡូវ៉ាត់ម៉ោងចំណាយប៉ុន្មាននៅម៉ាស៊ីនបូមនេះ។ ទុកវាទទេ ហើយម៉ាស៊ីនបូមនេះប្រើតម្លៃដែលបានកំណត់សម្រាប់បណ្ដាញទាំងមូល ក្រោម ការកំណត់, ថាមពល។';
$ec_lang['lpn_energy_price_pattern']='លំនាំតម្លៃ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_pattern_tip']='លំនាំមួយដែលគុណតម្លៃនៅជំហាននីមួយៗនៃលំនាំ ដែលជារបៀបចែងអត្រាក្រៅម៉ោងខ្ពស់។ ទុកវាទទេសម្រាប់តម្លៃតែមួយពេញការដំណើរការទាំងមូល។';
$ec_lang['lpn_energy_demand_charge']='ថ្លៃតម្រូវការកំពូល';
$ec_lang['lpn_energy_demand_charge_tip']='ក្នុងមួយ kW សម្រាប់បន្ទុកកំពូលដែលម៉ាស៊ីនបូមទាមទារ';
$ec_lang['lpn_energy_currency']='រូបិយប័ណ្ណ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_currency_tip']='អត្ថបទដែលបោះពុម្ពនៅជាប់តម្លៃចំណាយនីមួយៗ។ វាជាស្លាកតែប៉ុណ្ណោះ។ សូមប្រើរូបិយប័ណ្ណតែមួយពេញទាំងគម្រោង។';
$ec_lang['lpn_energy_kwh']='kWh';
$ec_lang['lpn_energy_kw']='kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_note']='ទំព័រនេះមិនផ្ដល់តម្លៃផ្ទាល់ខ្លួនរបស់វាទេ។ អ្វីដែលកម្លាំងអគ្គិសនីចំណាយអាស្រ័យលើក្រុមហ៊ុនផ្គត់ផ្គង់ ប្រទេស ម៉ោង និងឆ្នាំ ដូច្នេះលេខមួយផ្ដល់ជូននៅទីនេះនឹងត្រូវបានអានថាជាការណែនាំមួយ។ បញ្ចូលតម្លៃពីអត្រាកម្រិតរបស់អ្នកផ្ទាល់។';
$ec_lang['lpn_energy_needs_run']='ថាមពលម៉ាស៊ីនបូមគឺជាកម្លាំងអគ្គិសនីបូកសរុបពេញការដំណើរការ ដូច្នេះវាត្រូវការការគណនាឆ្លងកាត់ពេលវេលា៖ ឧបករណ៍ដោះស្រាយ EPANET និងរយៈពេលដំណើរការសរុប។ កំណត់ រយៈពេលដំណើរការសរុប នៅក្នុង ការកំណត់, ការគណនា, ពេលវេលា ចុចប៊ូតុង ដំណើរការ រួចបើក ទឹក, របាយការណ៍, ថាមពលម៉ាស៊ីនបូម។';
$ec_lang['lpn_energy_no_pumps']='បណ្ដាញនេះគ្មានម៉ាស៊ីនបូមទេ ដូច្នេះគ្មានអ្វីកំពុងប្រើកម្លាំងអគ្គិសនីទេ។';

// ---- The scenario comparison (the planning engineer's wish-list row 2) ------------------------
// One row per scenario, solved from a copy. The two column headings this borrows rather than
// re-keying are lpn_scenario_label and lpn_scenario_overrides, which already name the same two
// things in the scenario menu.
$ec_lang['lpn_scncmp_title']='ការប្រៀបធៀបសេណារីយ៉ូ';
$ec_lang['lpn_scncmp_menu_tip']='តារាងសេណារីយ៉ូដែលមានចំនួនតម្លៃផ្ទាល់ខ្លួន សម្ពាធទាបបំផុត និងល្បឿនខ្ពស់បំផុតនៃសេណារីយ៉ូនីមួយៗ និងតារាងលទ្ធផលតាមធាតុដែលអាចចម្លងទៅសៀវភៅបញ្ជី';
$ec_lang['lpn_scncmp_running']='កំពុងដោះស្រាយសេណារីយ៉ូគ្រប់មួយ…';
$ec_lang['lpn_scncmp_empty']='គ្មានអ្វីត្រូវបានគូរនៅឡើយទេ ដូច្នេះគ្មានអ្វីត្រូវដោះស្រាយឡើយ។';
$ec_lang['lpn_scncmp_col_maxvelocity']='ល្បឿនខ្ពស់បំផុត';
$ec_lang['lpn_scncmp_same']='ដូចគ្នានៅក្នុងសេណារីយ៉ូគ្រប់មួយ';
$ec_lang['lpn_scncmp_period_note']='នៅកន្លែងដែលសេណារីយ៉ូមានរយៈពេលដំណើរការសរុប សម្ពាធទាបបំផុត និងល្បឿនខ្ពស់បំផុតរបស់វាជាតម្លៃខ្លាំងនៃបណ្ដាញទាំងមូល នៅពេលវេលាដែលបានបង្ហាញ។';
$ec_lang['lpn_scncmp_current']='(កំពុងបើកឥឡូវនេះ)';
$ec_lang['lpn_scncmp_note']='សេណារីយ៉ូគ្រប់មួយត្រូវបានដោះស្រាយពីច្បាប់ចម្លងនៃគំនូរ។ គ្មានអ្វីនៅទីនេះផ្លាស់ប្ដូរគម្រោងទេ ហើយសេណារីយ៉ូដែលអ្នកកំពុងធ្វើការនៅត្រូវបានទុកឲ្យនៅដដែល។';
$ec_lang['lpn_energy_over']='សម្រាប់ការគណនាឆ្លងកាត់ពេលវេលា {time}';
$ec_lang['lpn_energy_col_pump']='ម៉ាស៊ីនបូម';
$ec_lang['lpn_energy_col_running']='% នៃការដំណើរការ';
$ec_lang['lpn_energy_col_effic']='ប្រសិទ្ធភាព';
$ec_lang['lpn_energy_col_avg_kw']='kW មធ្យម';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_col_avg_kw_tip']='កម្លាំងអគ្គិសនីជាមធ្យមដែលប្រើនៅពេលម៉ាស៊ីនបូមនេះកំពុងបើក។ វាមិនត្រូវបានយកមធ្យមលើពេលឈប់ដំណើរការទេ ដូច្នេះម៉ាស៊ីនបូមមួយដែលឈប់ដំណើរការភាគច្រើននៃការគណនាឆ្លងកាត់ពេលវេលា នៅតែរាយការណ៍កម្លាំងអគ្គិសនីដែលវាបានប្រើពេលកំពុងបើក។';
$ec_lang['lpn_energy_col_peak_kw']='kW កំពូល';
$ec_lang['lpn_energy_col_cost']='ចំណាយ';
$ec_lang['lpn_energy_total_kwh']='ថាមពលបានប្រើ';
$ec_lang['lpn_energy_total_energy_cost']='ចំណាយថាមពល';
$ec_lang['lpn_energy_peak_kw']='ការប្រើប្រាស់កម្លាំងអគ្គិសនីកំពូល';
$ec_lang['lpn_energy_total_demand_charge']='ថ្លៃតម្រូវការកំពូល';
$ec_lang['lpn_energy_total_cost']='ចំណាយសរុប';

// ---- The Status report (ROADMAP Task 716) and the Full report (ROADMAP Task 715) --------------
// EPANET's own Report menu, Status and Full: Status lists what changed over an extended period
// simulation, in time order; Full lists every node and every link at every reporting time step.
// Both read the run's own frames (js/lpn-time.js), so neither is a second computation.
// **THE ROW AND THE BOX TITLE BOTH SAY "Status changes"** (Tom, 2026-10-07), so menu and box agree.
$ec_lang['lpn_reports_status']='ការផ្លាស់ប្ដូរស្ថានភាព';
$ec_lang['lpn_reports_status_tip']='តារាងតាមលំដាប់ពេលវេលានៃការផ្លាស់ប្ដូរស្ថានភាពដែលអានពីជំហានពេលវេលា EPANET នៃការក្លែងធ្វើលើរយៈពេលចុងក្រោយ៖ ម៉ាស៊ីនបូម និងវ៉ាល់បើក ឬបិទ ធុងទឹកបំពេញ ទទេ ពេញ ឬស្ងួត និងជំហានដែលមិនប្រសព្វពេញលេញ។';
$ec_lang['lpn_status_title']='ស្ថានភាព៖ ការផ្លាស់ប្ដូរ';
$ec_lang['lpn_status_needs_run']='របាយការណ៍ស្ថានភាពរាយអ្វីដែលបានផ្លាស់ប្ដូរអំឡុងការក្លែងធ្វើលើរយៈពេលមួយ។ កំណត់ រយៈពេលដំណើរការសរុប ក្នុង ការកំណត់, ការគណនា, ពេលវេលា ចុច ដំណើរការ រួចបើក ទឹក, របាយការណ៍, ការផ្លាស់ប្ដូរស្ថានភាព។';
$ec_lang['lpn_status_empty']='គ្មានអ្វីផ្លាស់ប្ដូរស្ថានភាពក្នុងអំឡុងការដំណើរការនេះទេ។';
$ec_lang['lpn_status_col_event']='ព្រឹត្តិការណ៍';
$ec_lang['lpn_status_opened']='{type} {id} ឥឡូវបើកហើយ';
$ec_lang['lpn_status_closed']='{type} {id} ឥឡូវបិទហើយ';
$ec_lang['lpn_status_filling']='{type} {id} ឥឡូវកំពុងបំពេញ';
$ec_lang['lpn_status_emptying']='{type} {id} ឥឡូវកំពុងបង្ហូរចេញ';
$ec_lang['lpn_status_full']='{type} {id} ឥឡូវពេញហើយ';
$ec_lang['lpn_status_dry']='{type} {id} ឥឡូវទទេហើយ';
$ec_lang['lpn_status_no_converge']='ដំណោះស្រាយធារាសាស្ត្រនៅជំហាននេះមិនប្រសព្វគ្នាពេញលេញទេ; លេខដែលបានបង្ហាញគឺជុំចុងក្រោយរបស់វា។';
$ec_lang['lpn_status_note']='អានពីការដំណើរការលើរយៈពេលដូចគ្នានឹងផ្ទាំងតារាង និងរបាយការណ៍ពេញលេញ។ មានតែការផ្លាស់ប្ដូរប៉ុណ្ណោះដែលបានរាយ មិនមែនរាល់ជំហានទេ។';

// Same rule as Status above: the row says "Full", the box says "Full report".
$ec_lang['lpn_reports_full']='ពេញលេញ';
$ec_lang['lpn_reports_full_tip']='តារាងថ្នាំង និងតំណទាំងអស់នៅគ្រប់ជំហានពេលវេលារាយការណ៍នៃការដំណើរការចុងក្រោយ';
$ec_lang['lpn_full_title']='របាយការណ៍ពេញលេញ';
$ec_lang['lpn_full_needs_run']='របាយការណ៍ពេញលេញរាយថ្នាំង និងតំណគ្រប់មួយ នៅជំហានពេលវេលារាយការណ៍គ្រប់ជំហាន។ ចុច ដំណើរការ រួចបើក ទឹក, របាយការណ៍, ពេញលេញ។';
$ec_lang['lpn_full_note']='ជួរដេកមួយក្នុងមួយថ្នាំង ឬតំណ ក្នុងមួយជំហានពេលវេលារាយការណ៍ ក្នុងឯកតាដែលបានបង្ហាញនៅលើផ្ទាំងតារាង។ ក្រឡាទទេកន្លែងដែលថ្នាំង ឬតំណគ្មានបរិមាណនោះ។ ទាញយក ចម្លង ឬបោះពុម្ពនាំយកគ្រប់ជំហានពេលវេលា ហើយតារាងខាងក្រោមបង្ហាញម្ដងមួយ។';
$ec_lang['lpn_full_step_label']='ជំហានពេលវេលា';
$ec_lang['lpn_full_download_csv']='ទាញយក CSV';
$ec_lang['lpn_full_print']='បោះពុម្ពរបាយការណ៍';
$ec_lang['lpn_full_col_time']='ពេលវេលា (hr)';
$ec_lang['lpn_full_col_type']='ប្រភេទ';
$ec_lang['lpn_heading_unit']='{label} ({unit})';
$ec_lang['lpn_result_concentration_short']='កំហាប់';
$ec_lang['lpn_quality_named_concentration_short']='កំហាប់ {chemical}';
$ec_lang['lpn_full_row_count']='ជួរដេក ({n})។';

// ---- The Calibration report (ROADMAP Task 601) -------------------------------------------------
// EPANET's Report > Calibration and its three tabbed pages, with EPANET's own column names (EPANET
// 2.2 manual, section 9.6). Mean error is EPANET's term for the mean ABSOLUTE difference. "Num obs"
// is EPANET's own column heading, kept short because results columns are narrow.
// lpn_calib_missing: keep in step with feat/profile-file's lpn_profile_file_missing (Task 604), the same sentence.
$ec_lang['lpn_reports_calib']='ការក្រិតតាមទិន្នន័យ';
$ec_lang['lpn_reports_calib_tip']='ប្រៀបធៀបទិន្នន័យវាលដែលបានវាស់ពីឯកសារក្រិត ជាមួយការដំណើរការចុងក្រោយ៖ ស្ថិតិ ក្រាបទំនាក់ទំនង និងការប្រៀបធៀបមធ្យម។';
$ec_lang['lpn_calib_title']='ការក្រិត៖ របាយការណ៍';
$ec_lang['lpn_calib_param']='ប៉ារ៉ាម៉ែត្រ';
$ec_lang['lpn_calib_param_tip']='បរិមាណដែលឯកសារក្រិតវាស់។ ឯកសារមួយត្រូវបានរក្សាទុកសម្រាប់ប៉ារ៉ាម៉ែត្រនីមួយៗ។';
$ec_lang['lpn_calib_load']='ផ្ទុកឯកសារក្រិត…';
$ec_lang['lpn_calib_load_tip']='ឯកសារអត្ថបទដែលមានលេខសម្គាល់ទីតាំង ពេលវេលា និងតម្លៃដែលបានវាស់ នៅលើបន្ទាត់នីមួយៗ។ ពេលវេលាត្រូវបានវាស់ពីការចាប់ផ្ដើមនៃការក្លែងធ្វើ ជាម៉ោងទសភាគ ឬម៉ោង៖នាទី។ សញ្ញាចុចក្បៀសចាប់ផ្ដើមមតិយោបល់។ បន្ទាត់ដែលមានតែពេលវេលា និងតម្លៃ ជារបស់ទីតាំងនៅខាងលើវា។';
$ec_lang['lpn_calib_none']='គ្មានឯកសារក្រិតត្រូវបានផ្ទុកសម្រាប់ប៉ារ៉ាម៉ែត្រនេះទេ។';
$ec_lang['lpn_calib_session']='ឯកសារក្រិតត្រូវបានរក្សាទុកសម្រាប់សម័យនេះតែប៉ុណ្ណោះ។ វាមិនត្រូវបានរក្សាទុកជាមួយគម្រោង ឬនៅលើឧបករណ៍នេះទេ។';
$ec_lang['lpn_calib_file']='{file}៖ ការវាស់ ({n}) នៅទីតាំង ({m})។';
$ec_lang['lpn_calib_units']='តម្លៃរបស់ឯកសារត្រូវបានអានជាឯកតារបស់គម្រោងនេះ៖ {unit}។';
$ec_lang['lpn_calib_missing']='មានឈ្មោះនៅក្នុងឯកសារ ប៉ុន្តែមិនមាននៅក្នុងបណ្ដាញនេះ៖ {ids}។';
$ec_lang['lpn_calib_missing_count']='ការវាស់ដែលត្រូវបានរំលង ព្រោះទីតាំងរបស់វាមិននៅក្នុងបណ្ដាញនេះ៖ {n}។';
$ec_lang['lpn_calib_bad_lines']='បន្ទាត់ដែលមិនអាចអានបាន ត្រូវបានរំលង៖ {lines}';
$ec_lang['lpn_calib_outside']='ការវាស់ក្រៅពេលវេលាដែលការដំណើរការនេះបានរាយការណ៍ ត្រូវបានរំលង៖ {n}។';
$ec_lang['lpn_calib_no_value']='ការវាស់ដែលគ្មានតម្លៃគណនានៅពេលរបស់វា ត្រូវបានរំលង៖ {n}។';
$ec_lang['lpn_calib_single']='នេះជាការដំណើរការរយៈពេលតែមួយ ដូច្នេះការវាស់នីមួយៗត្រូវបានប្រៀបធៀបជាមួយលទ្ធផលតែមួយរបស់វា ទោះបីឯកសារផ្ដល់ពេលវេលាអ្វីក៏ដោយ។';
$ec_lang['lpn_calib_needs_run']='មិនទាន់មានលទ្ធផលដើម្បីប្រៀបធៀបនៅឡើយទេ។ របាយការណ៍នឹងបំពេញបន្ទាប់ពីបណ្ដាញត្រូវបានគណនា។';
$ec_lang['lpn_calib_no_pairs']='គ្មានការវាស់ណាមួយអាចប្រៀបធៀបបានទេ ដូច្នេះគ្មានអ្វីត្រូវគូរទេ។';
$ec_lang['lpn_calib_tab_stats']='ស្ថិតិ';
$ec_lang['lpn_calib_tab_corr']='ក្រាបទំនាក់ទំនង';
$ec_lang['lpn_calib_tab_means']='ការប្រៀបធៀបមធ្យម';
$ec_lang['lpn_calib_col_location']='ទីតាំង';
$ec_lang['lpn_calib_col_n']='ចំនួនការសង្កេត';
$ec_lang['lpn_calib_col_obs_mean']='មធ្យមសង្កេត';
$ec_lang['lpn_calib_col_sim_mean']='មធ្យមគណនា';
$ec_lang['lpn_calib_col_mean_err']='កំហុសមធ្យម';
$ec_lang['lpn_calib_col_mean_err_tip']='មធ្យមនៃភាពខុសគ្នាដាច់ខាតរវាងតម្លៃសង្កេតនីមួយៗ និងតម្លៃគណនានៅពេលដូចគ្នា។';
$ec_lang['lpn_calib_col_rms_err']='កំហុស RMS';
$ec_lang['lpn_calib_col_rms_err_tip']='កំហុសឫសការ៉េមធ្យម៖ ឫសការ៉េនៃមធ្យមនៃការ៉េនៃភាពខុសគ្នារវាងតម្លៃសង្កេត និងតម្លៃគណនា។';
$ec_lang['lpn_calib_network']='បណ្ដាញ';
$ec_lang['lpn_calib_corr_means']='ទំនាក់ទំនងរវាងមធ្យម៖ {r}';
$ec_lang['lpn_calib_corr_none']='ទំនាក់ទំនងរវាងមធ្យម៖ វាត្រូវការទីតាំងយ៉ាងតិចពីរ ដែលមធ្យមខុសគ្នា។';
$ec_lang['lpn_calib_axis_obs']='សង្កេត៖ {q}';
$ec_lang['lpn_calib_axis_sim']='គណនា៖ {q}';
$ec_lang['lpn_calib_observed']='សង្កេត';
$ec_lang['lpn_calib_computed']='គណនា';
$ec_lang['lpn_calib_point']='{id}, {time}៖ សង្កេត {o} គណនា {s}';
$ec_lang['lpn_calib_corr_note']='ចំណុចនីមួយៗជាការវាស់មួយ។ ចំណុចកាន់តែនៅជិតបន្ទាត់ទ្រេត តម្លៃគណនាកាន់តែត្រូវនឹងតម្លៃសង្កេត។';
$ec_lang['lpn_calib_ts_point']='បានវាស់នៅ {id}, {time}៖ {v}';
$ec_lang['lpn_calib_ts_note']='រង្វង់ជាតម្លៃដែលបានវាស់ពីឯកសារក្រិត។';
$ec_lang['lpn_energy_no_price']='គ្មានតម្លៃអគ្គិសនីត្រូវបានចែងទេ ដូច្នេះចំណាយគ្រប់យ៉ាងនៅទីនេះស្មើសូន្យ។ កំណត់មួយនៅក្រោម ការកំណត់, ថាមពល។';
// The sibling of the line above, and the difference between them is the whole of Task 581: a file
// that states a price of zero is not a file that states no price, and the report must not say the
// second when the document says the first. All three EPA reference networks state zero.
$ec_lang['lpn_energy_price_zero']='បណ្ដាញនេះចែងតម្លៃស្មើសូន្យ ដូច្នេះចំណាយគ្រប់យ៉ាងនៅទីនេះស្មើសូន្យ។ ប្ដូរវានៅក្រោម ការកំណត់, ថាមពល។';
$ec_lang['lpn_energy_curve_note']='ម៉ាស៊ីនបូមទាំងនេះហៅខ្សែកោងប្រសិទ្ធភាពដែលគ្មានចំណុចទេ៖ {ids}។ ពួកវាបានដំណើរការនៅប្រសិទ្ធភាពដែលបានកំណត់សម្រាប់បណ្ដាញទាំងមូល។';
// The Labels lists' two narrowest column headings, which are a column three characters wide each.
// The decimals column is headed by an EXAMPLE of what it does -- and the example is translatable
// because the DECIMAL SEPARATOR is a locale fact (Tom, 2026-08-18: "We could translate to '0,000'
// where needed"), not punctuation to copy. Write your own locale's separator; keep three decimals.
// "Drop" heads the priority column (Task 445): the number says the order values and labels are
// given up in, and the term of art, Priority, lives in the heading's own tip. It replaced an icon,
// so it must stay about as short as one -- a heading that needs a wider box is the wrong word.
$ec_lang['lpn_labels_col_decimals_example']='0.000';
$ec_lang['lpn_labels_col_drop']='ដក';

// ---- Task 441 follow-up: the two symbology groups each carry a colour scheme -----------------
// A third sub-heading over the two controls that are about a node label and a link label alike.
// "Node and link" rather than "Both": it names the two things, which survives translation into a
// language with no single word for the pair.
$ec_lang['lpn_settings_sym_all']='ថ្នាំង និងតំណ';
// THE RANGE ALLOCATION MODES, which decide where one colour stops and the next begins. Named for
// what they DO to the numbers, in the vocabulary QGIS, ArcGIS and every GIS textbook already use --
// a translator should reach for their own discipline's standard term rather than a literal
// rendering. Two carry the method's own proper name in brackets (Jenks is a person); keep it.
// "Pressure" is not an algorithm at all: it is a set of thresholds out of a design standard, and it
// is offered only while pressure is the quantity being coloured.
$ec_lang['lpn_color_mode_equal']='ចន្លោះស្មើគ្នា';
$ec_lang['lpn_color_mode_quantile']='Quantile (ចំនួនស្មើគ្នា)';
$ec_lang['lpn_color_mode_jenks']='ការបំបែកធម្មជាតិ (Jenks)';
$ec_lang['lpn_color_mode_stddev']='គម្លាតគំរូ';
$ec_lang['lpn_color_mode_pretty']='ស្អាត (បង្គត់)';
$ec_lang['lpn_color_mode_log']='លោការីត';
$ec_lang['lpn_color_mode_manual']='ដោយដៃ';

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
$ec_lang['lpn_library_menu']='បណ្ណាល័យ';
// The three section names. Each is the word EPANET's own input file uses for the section, because
// that is the word every water-network user and every tutorial already has -- see the note in
// dev/scripts/glossary.json about deferring to a discipline's standard term.
$ec_lang['lpn_library_patterns']='លំនាំ';
// **THE SYNONYMS ARE TOM'S OWN, GIVEN 2026-08-24**, which is the written permission this array
// requires. "Pattern" is the discipline's standard term and stays the label; the payload exists so
// a translator who cannot recover the concept from that one word has the shape of it.
//
// "Run" was on his list and he struck it the same day, on the collision: this page's Run is the
// button that plays an extended-period simulation back, so a translator reaching for their word for
// a program run would have named the wrong thing. Tom: *"Yes. It's not the best term."*
$ec_lang['lpn_library_patterns_tip']='លំនាំគឺជាបញ្ជីតម្គុណដែលធ្វើម្ដងទៀត។ តម្គុណនីមួយៗអនុវត្តសម្រាប់ចន្លោះពេលលំនាំមួយ ដូច្នេះលេខ 24 ក្នុងជំហានមួយម៉ោង បង្កើតជាថ្ងៃមួយដែលធ្វើម្ដងទៀត។ តម្រូវការ 10 ជាមួយតម្គុណ 1.5 គឺស្មើ 15 នៅភ្លែតនោះ។';
$ec_lang['lpn_library_curves']='ខ្សែកោង';
$ec_lang['lpn_library_curves_tip']='ក្បាលទឹក ឬប្រសិទ្ធភាពម៉ាស៊ីនបូមធៀបនឹងលំហូរ ការបាត់បង់វ៉ាល់ធៀបនឹងលំហូរ ឬមាឌធុងទឹកធៀបនឹងជម្រៅ';
// **CURVES IS AN EDITOR** (Task 586). It was a read-only report about pumps until the curves became
// document objects of their own, and the note said so; it now says what the box does and where a
// curve is pointed at an element from.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curves_note']='ខ្សែកោងត្រូវបានភ្ជាប់ទៅនឹងម៉ាស៊ីនបូម និងវ៉ាល់។ សម្រាប់ខ្សែកោងក្បាលទឹកម៉ាស៊ីនបូម ការដំណើរការប្រើខ្សែកោងដែលសមតាមចំណុចទាំងនោះ ដូចបានបង្ហាញ; សម្រាប់ប្រភេទផ្សេងទៀតទាំងអស់ វាភ្ជាប់ចំណុចទាំងនោះដោយបន្ទាត់ត្រង់ ដូចបានបង្ហាញ។';
$ec_lang['lpn_library_curve_add']='បន្ថែមខ្សែកោង';
// **THE HEADER READS LIKE EPANET'S OWN CURVE EDITOR** (Tom, 2026-09-05: *"Just to be parallel with
// EPANET, put pump ID (with new ID label above it) and Description on row/line 1 and Type selector
// and Equation (for pump head) on row/line 2."*). EPANET calls the control "Curve Type", so that is
// what it is called here; `lpn_library_curve_type_tip` above stays as its tip, where the longer sentence
// belongs.
$ec_lang['lpn_library_curve_type']='ប្រភេទខ្សែកោង';
// **THE FIT, WRITTEN OUT, AND IT IS DERIVED AND STORED NOWHERE.** EPANET's curve editor prints the
// fitted equation under the type; this one prints the same thing for a pump head curve and nothing
// at all for a kind that has no equation, because a placeholder there would be a promise of an
// answer that does not exist.
$ec_lang['lpn_library_curve_equation']='សមីការ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curve_equation_tip']='ខ្សែកោងដែលបានសម្របតាមចំណុច និងបន្ទាត់ដែលបានគូរនៅលើក្រាបខាងក្រោម។ វាត្រូវបានគណនារាល់ពេលដែលវាត្រូវបានបង្ហាញ ហើយមិនត្រូវបានរក្សាទុកទេ ហើយលេខរបស់វាគឺជាឯកតាដែលតារាងខាងលើបង្ហាញ។ ឧបករណ៍ដោះស្រាយខាងក្នុងដំណើរការលើសមីការនេះ; ឧបករណ៍ដោះស្រាយ EPANET អានចំណុចខ្លួនឯង។';
// **NOW A GRID, SO THIS SENTENCE IS ABOUT PASTING INTO ONE** (Tom, 2026-09-05: *"The line given is
// worse than EPANET, and it really can't take a spreadsheet paste."*). Shown once under the section
// heading rather than once per curve, so it is a note and no longer a tip.
$ec_lang['lpn_library_curve_values_tip']='ជ្រើសរើសមួយ ឬពីរជួរឈរនៅក្នុងសៀវភៅបញ្ជី ចម្លងវា ហើយបិទភ្ជាប់ចូលទៅក្នុងក្រឡាទីមួយដែលអ្នកចង់ឲ្យវាចុះចត។ ជួរដេកត្រូវបានបន្ថែមតាមតម្រូវការ។ អ្នកក៏អាចបិទភ្ជាប់ជួរដែលបានចម្លងផ្ទាល់ពីឯកសារ EPANET បានដែរ រួមទាំងឈ្មោះខ្សែកោង។';
// EPANET states a curve's description in the comment above its rows, and this page has read it and
// written it back since Task 586 without showing it to anybody.
$ec_lang['lpn_library_curve_remove_point']='លុបចំណុចនេះ';
// The OUT direction of ROADMAP Task 186: two columns, tab separated, ready to paste into a
// spreadsheet. The prompt is what a browser that refuses the clipboard gets instead.
$ec_lang['lpn_library_curve_copy']='ចម្លងចំណុច';
$ec_lang['lpn_library_curve_copy_tip']='ចម្លងចំណុចនីមួយៗជាពីរជួរឈរ រួចរាល់សម្រាប់បិទភ្ជាប់ចូលទៅសៀវភៅបញ្ជីមួយ។';
$ec_lang['lpn_library_curve_copy_manual']='ចម្លងចំណុចទាំងនេះ';
$ec_lang['lpn_library_curve_used_by']='ធាតុដែលកំពុងប្រើខ្សែកោងនេះ';
$ec_lang['lpn_library_curve_unused']='គ្មានអ្វីកំពុងប្រើខ្សែកោងនេះទេ។';
// **A CURVE IN USE IS NOT DELETED.** A junction with no pattern still has a steady demand, so
// clearing a pattern reference is harmless; a pump with no curve is a lossless connection, so the
// same gesture would quietly turn a pumped system into an open one. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_curve_in_use']='ខ្សែកោងនេះកំពុងប្រើដោយធាតុ ({count})៖ {ids}។ សូមប្ដូរពួកវាឲ្យប្រើខ្សែកោងផ្សេងជាមុនសិន រួចលុបខ្សែកោងនេះ។';
// The two column headings for a curve this page does not compute with -- a tank volume curve, or one
// a file stated that nothing here reads. Naming a quantity would be inventing one.
$ec_lang['lpn_library_curve_x']='X';
$ec_lang['lpn_library_curve_y']='Y';
// ---- THE PIPE TYPE LIBRARY (Task 465) --------------------------------------------------------
// A definition several pipes refer to for their physical properties. Bound by ID and never by name:
// a library that matches its items by LABEL re-points every reference the moment two labels collide
// (dev/pipe-library-design.md §4), so the picker shows the name and the document stores the id.
$ec_lang['lpn_library_pipetypes']='ប្រភេទបំពង់';
$ec_lang['lpn_library_pipetypes_tip']='ប្រភេទបំពង់គឺជានិយមន័យមួយ ដែលបំពង់ច្រើនអាចយោងទៅសម្រាប់អង្កត់ផ្ចិត ភាពក្រញ៉ោង និងមេគុណប្រតិកម្មរបស់វា។ ការកែសម្រួលនិយមន័យនេះកែសម្រួលបំពង់ទាំងអស់ដែលប្រើវា។';
// **WHAT A DEFINITION CONTAINS IS THE USER\'S CHOICE**, and the note has to say so: a type that
// states a roughness and no diameter is the way a real approved-materials table handles two ages of
// the same material, and it is the half of Tom\'s shape that makes the feature work.
$ec_lang['lpn_library_pipetypes_note']='គម្រោងនីមួយៗមានបណ្ណាល័យប្រភេទបំពង់ផ្ទាល់ខ្លួន។ អ្នកអាចទុកលក្ខណៈសម្បត្តិខ្លះទទេនៅក្នុងនិយមន័យប្រភេទបំពង់មួយ។ ឧទាហរណ៍ ប្រភេទបំពង់ដែលចែងភាពក្រញ៉ោង តែគ្មានអង្កត់ផ្ចិត គឺអាចធ្វើបាន។ អ្នកភ្ជាប់ប្រភេទបំពង់ទៅបំពង់នៅក្នុងកម្មវិធីកែសម្រួលលក្ខណៈសម្បត្តិរបស់វា។ ការកែសម្រួលនិយមន័យនៅទីនេះផ្លាស់ប្ដូរបំពង់ទាំងអស់ដែលយោងទៅវា។';
$ec_lang['lpn_library_pipetype_add']='បន្ថែមប្រភេទបំពង់';
$ec_lang['lpn_library_pipetype_blank_tip']='លក្ខណៈសម្បត្តិទទេនៅក្នុងនិយមន័យប្រភេទបំពង់មួយ ត្រូវបានទុកឲ្យបញ្ចូលដោយឡែកសម្រាប់បំពង់នីមួយៗ។';
$ec_lang['lpn_library_pipetype_used_by']='បំពង់ដែលកំពុងប្រើប្រភេទនេះ';
$ec_lang['lpn_library_pipetype_unused']='គ្មានអ្វីកំពុងប្រើប្រភេទបំពង់នេះទេ។';
// A TYPE IN USE IS NOT DELETED, for the reason the curve above is not: deleting it would change the
// diameter and the roughness of every pipe that stated it, in silence. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_pipetype_in_use']='ប្រភេទបំពង់នេះកំពុងប្រើដោយបំពង់ ({count})៖ {ids}។ សូមផ្ដាច់វាចេញពីពួកវាមុននឹងលុប។';
// The pipe popup\'s own selector and the two controls beside it.
$ec_lang['lpn_field_pipetype']='ប្រភេទបំពង់';
$ec_lang['lpn_field_pipetype_tip']='ប្រភេទបំពង់នៅក្នុងបណ្ណាល័យគម្រោងដែលបំពង់នេះប្រើ។ លក្ខណៈសម្បត្តិដែលមាននៅក្នុងប្រភេទបំពង់ត្រូវបានបិទមិនឲ្យកែសម្រួលនៅទីនេះទេ។ ផ្ដាច់ប្រភេទបំពង់ដើម្បីបើកការកែសម្រួលនៅទីនេះ។';
$ec_lang['lpn_pipetype_none']='គ្មានប្រភេទបំពង់ត្រូវបានជ្រើសរើស';
$ec_lang['lpn_pipetype_detach']='ផ្ដាច់ចេញពីប្រភេទបំពង់';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pipetype_detach_tip']='ចម្លងតម្លៃដែលបំពង់នេះអានពីប្រភេទរបស់វា ចូលទៅក្នុងបំពង់ផ្ទាល់ខ្លួន ហើយឈប់ប្រើប្រភេទនោះ។ តម្លៃរបស់បំពង់មិនផ្លាស់ប្ដូរឥឡូវនេះទេ ហើយចាប់ពីពេលនេះទៅ អ្នកអាចកែសម្រួលតម្លៃទាំងនេះនៅទីនេះបាន។';
// ---- THE FITTINGS LIBRARY (ROADMAP Task 590, dev/pipe-library-design.md §3) ----
// A pipe's minor loss is a SUM of named fittings and quantities -- Crane Technical Paper 410's
// additive-K method, which is what Bentley's Minor Loss Collection and KYPipe's SigmaM both offer.
// Bound by id like the pipe types above it, and for the same Bentley finding.
$ec_lang['lpn_library_fittings']='គ្រឿងបំពង់';
$ec_lang['lpn_library_fittings_tip']='គ្រឿងបំពង់ដែលមានមេគុណការបាត់បង់មូលដ្ឋាន ដែលបានដាក់ជាក្រុមក្នុងបញ្ជី';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_fittings_note']='គម្រោងនីមួយៗមានបណ្ណាល័យគ្រឿងបំពង់ផ្ទាល់ខ្លួន។ បញ្ជីគ្រឿងបំពង់មួយមានគ្រឿងបំពង់ជាមួយបរិមាណសម្រាប់នីមួយៗ ហើយវារួមបូកបញ្ចូលគ្នាទៅជាមេគុណនៃការបាត់បង់មូលដ្ឋានតែមួយ។ ទាំងបំពង់ និងប្រភេទបំពង់អាចយោងទៅបញ្ជីមួយបាន។';
// **WHERE THE OFFERED NUMBERS CAME FROM, STATED TO THE READER RATHER THAN ONLY IN THE SOURCE.** An
// unsourced coefficient is worse than none, because it looks authoritative; and a coefficient is a
// starting point, since the real one depends on the size and the make of the fitting. This names
// EPANET because the reader is looking at its numbers right now, which is the test that mention has
// to pass (dev/language-strings.md).
$ec_lang['lpn_library_fittings_source']='គ្រឿងបំពង់ដែលបានផ្ដល់ជូននៅទីនេះ គឺជាដប់បីមុខនៅក្នុងតារាង 3.3 នៃសៀវភៅណែនាំអ្នកប្រើ EPANET 2.2។ ការជ្រើសរើសមួយចម្លងមេគុណរបស់វាចូលទៅជួរដេក ដែលអ្នកអាចផ្លាស់ប្ដូរបាន។ មេគុណមួយអាស្រ័យលើទំហំ និងម៉ាកនៃគ្រឿងបំពង់នោះ ដូច្នេះចាត់ទុកតារាងនេះជាចំណុចចាប់ផ្ដើម មិនមែនជាតម្លៃចុងក្រោយទេ។';
$ec_lang['lpn_library_fittings_add']='បន្ថែមបញ្ជីគ្រឿងបំពង់';
$ec_lang['lpn_library_fittings_used_by']='បំពង់ដែលកំពុងប្រើបញ្ជីគ្រឿងបំពង់នេះ';
$ec_lang['lpn_library_fittings_unused']='គ្មានអ្វីកំពុងប្រើបញ្ជីគ្រឿងបំពង់នេះទេ។';
// A LIST IN USE IS NOT DELETED, for the reason a pipe type in use is not: it would change the minor
// loss of every pipe that referred to it, in silence. {count} and {ids} are placeholders (Task 193).
$ec_lang['lpn_library_fittings_in_use']='បញ្ជីគ្រឿងបំពង់នេះកំពុងប្រើដោយបំពង់ ({count})៖ {ids}។ សូមផ្ដាច់វាចេញពីពួកវាមុននឹងលុប។';
// Importing libraries out of another project file (ROADMAP Task 611). ONE WIZARD, ONE DOOR: the
// Import libraries row under File, and nothing in the Libraries box (Tom, 2026-09-18: 'Remove
// buttons except at the File menu.'). The label and its tip name no particular library, because
// the FILE decides what is on offer rather than whatever section anybody was looking at.
$ec_lang['lpn_library_import']='បណ្ណាល័យ…';
$ec_lang['lpn_library_import_tip']='ជ្រើសរើសឯកសារគម្រោងមួយផ្សេងទៀត ហើយចម្លងបណ្ណាល័យទាំងមូលពីវាចូលទៅគម្រោងនេះ។ អ្វីៗដែលឈ្មោះរបស់វាត្រូវបានប្រើរួចហើយនៅទីនេះ ត្រូវបានរំលង ហើយបានរាយ ដូច្នេះគ្មានអ្វីដែលអ្នកមានរួចហើយត្រូវបានផ្លាស់ប្ដូរទេ។';
// The chooser, which is step 2 of the wizard: what the chosen file turned out to hold. The count
// beside each name is the only thing on that screen that says what the file actually has in it.
$ec_lang['lpn_library_import_choose']='ជ្រើសរើសអ្វីត្រូវចម្លងពី {file}';
$ec_lang['lpn_library_import_count']='{name} ({count})';
$ec_lang['lpn_library_import_note']='បណ្ណាល័យនីមួយៗដែលអ្នកធីក ត្រូវបានចម្លងទាំងមូល។ លុបអ្វីដែលអ្នកមិនចង់បានពេលក្រោយ តាមរបៀបដែលអ្នកលុបធាតុផ្សេងទៀតណាមួយ។';
$ec_lang['lpn_library_import_go']='នាំចូល';
$ec_lang['lpn_library_import_no_libraries']='ឯកសារគម្រោងនោះគ្មានបណ្ណាល័យត្រូវចម្លងទេ។';
$ec_lang['lpn_library_import_heading']='បាននាំចូលពី {file}';
$ec_lang['lpn_library_import_added']='បានចម្លងចូល៖ {names}';
$ec_lang['lpn_library_import_conflict']='បានរំលង ព្រោះគម្រោងនេះមានធាតុឈ្មោះដូចគ្នារួចហើយ៖ {names}។ គ្មានអ្វីនៅទីនេះត្រូវបានផ្លាស់ប្ដូរទេ។ ប្ដូរឈ្មោះមួយក្នុងចំណោមពួកវា រួចនាំចូលម្ដងទៀត ប្រសិនបើអ្នកចង់បានទាំងពីរ។';
// Said under ONE library's heading in the receipt, where 'these' is that library. The whole-file
// case is lpn_library_import_no_libraries above, which has no heading over it to lean on.
$ec_lang['lpn_library_import_none']='ឯកសារគម្រោងនោះគ្មានធាតុទាំងនេះត្រូវចម្លងទេ។';
$ec_lang['lpn_library_import_curve_shape']='ខ្សែកោងទាំងនេះត្រូវបាននាំចូលយ៉ាងពិតប្រាកដតាមដែលបានសរសេរក្នុងឯកសារ ហើយការដំណើរការមិនអាចប្រើមួយបានទេ លុះត្រាតែជួរឈរទីមួយរបស់វាកើនឡើងពីចំណុចមួយទៅចំណុចបន្ទាប់៖ {names}';
$ec_lang['lpn_library_import_needs_fittings']='ប្រភេទបំពង់ទាំងនេះយោងទៅបញ្ជីគ្រឿងបំពង់ដែលគម្រោងនេះគ្មាន៖ {names}។ នាំចូលបណ្ណាល័យគ្រឿងបំពង់ពីឯកសារដូចគ្នាដើម្បីដោះស្រាយការយោងទាំងនេះ។';
// Said in the CHOOSER, above the Import button, and never in the receipt: it is a fact to weigh
// before importing, not a note about what has already been done. A DISCLOSURE and not an offer to
// convert, because changing a unit on this page reinterprets a typed number rather than converting
// it, and a number that came from a file is the user's. {name} is the quantity, {mine} and {theirs}
// the two unit labels, each read off this project's own unit selector.
// WORDED BY TOM, 2026-09-18, after using it: 'This is too wordy and confusing. Have mercy on the
// humans.' It opens with the word Warning and says Not recommended because he wants the
// discouragement explicit; the per-quantity lines below carry the whole of the detail. Do not
// restore the longer explanation, and do not add a convert button it would read as offering.
$ec_lang['lpn_library_import_units']='ការព្រមាន៖ ឯកតាមិនត្រូវគ្នា។ នឹងត្រូវបាននាំចូលដូចមានស្រាប់។ មិនណែនាំទេ។';
$ec_lang['lpn_library_import_units_line']='{name}៖ គម្រោងនេះបង្ហាញ {mine} ឯកសារបង្ហាញ {theirs}។';
$ec_lang['lpn_fitting_qty']='បរិមាណ';
$ec_lang['lpn_fitting_name']='គ្រឿងបំពង់';
$ec_lang['lpn_fitting_k']='មេគុណ';
$ec_lang['lpn_fitting_add']='បន្ថែមគ្រឿងបំពង់';
$ec_lang['lpn_fitting_remove']='លុប';
$ec_lang['lpn_fitting_total']='មេគុណនៃការបាត់បង់មូលដ្ឋានសរុប, k';
// The pipe popup\'s own selector.
$ec_lang['lpn_field_fittings']='បញ្ជីគ្រឿងបំពង់';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_fittings_tip']='បញ្ជីគ្រឿងបំពង់ពីបណ្ណាល័យគម្រោង។ បរិមាណ និងមេគុណរបស់វាត្រូវបានបូកបញ្ចូលគ្នាទៅជាមេគុណនៃការបាត់បង់មូលដ្ឋានរបស់បំពង់នេះ ហើយបន្ទាប់មកប្រអប់មេគុណអានបានតែប៉ុណ្ណោះ។ កុំជ្រើសរើសបញ្ជីណាមួយ ដើម្បីបញ្ចូលមេគុណដោយខ្លួនឯង។';
$ec_lang['lpn_fittings_none']='គ្មានបញ្ជីគ្រឿងបំពង់ត្រូវបានជ្រើសរើស';
// EPANET 2.2 user manual, Table 3.3, Minor Loss Coefficients for Selected Fittings. THE MANUAL\'S
// OWN THIRTEEN NAMES, in its own order. CLAUDE.md: default to the EPANET terminology, since a
// hydraulic engineer has to recognise every one of these.
$ec_lang['lpn_fitting_globe']='វ៉ាល់ Globe, បើកពេញលេញ';
$ec_lang['lpn_fitting_angle']='វ៉ាល់ Angle, បើកពេញលេញ';
$ec_lang['lpn_fitting_swingcheck']='វ៉ាល់ Swing check, បើកពេញលេញ';
$ec_lang['lpn_fitting_gate']='វ៉ាល់ Gate, បើកពេញលេញ';
$ec_lang['lpn_fitting_elbow_short']='កែងកាំខ្លី';
$ec_lang['lpn_fitting_elbow_medium']='កែងកាំមធ្យម';
$ec_lang['lpn_fitting_elbow_long']='កែងកាំវែង';
$ec_lang['lpn_fitting_elbow_45']='កែង ៤៥ដឺក្រេ';
$ec_lang['lpn_fitting_return_bend']='ដងកោងត្រឡប់បិទ';
$ec_lang['lpn_fitting_tee_run']='សន្លាក់ T ស្តង់ដារ, លំហូរឆ្លងតាមខ្សែសំខាន់';
$ec_lang['lpn_fitting_tee_branch']='សន្លាក់ T ស្តង់ដារ, លំហូរឆ្លងតាមសាខា';
$ec_lang['lpn_fitting_entrance']='ច្រកចូលកែង';
// Tom, 2026-09-30, ruling sprint 2026-09-30-golf item 1: _syn = "All junctions" / "Selected junctions".
$ec_lang['lpn_fitting_exit']='ច្រកចេញ';
// THE ONE ROW THAT IS NOT THE MANUAL\'S: a fitting the table does not carry, whose coefficient the
// user states. Without it the picker would quietly refuse every fitting nobody could source.
$ec_lang['lpn_fitting_other']='គ្រឿងបំពង់ផ្សេងទៀត';
// ---- THE EXPORT ALERT (ROADMAP Task 465 slice 5) ----
// The same discipline js/lpn-inp.js applies on IMPORT, pointed the other way: report the
// difference, never drop it silently. **TWO THINGS FLATTEN AND THEY DO NOT SHARE A MESSAGE** -- a
// pipe type loses its INDIRECTION while every number still goes out byte for byte, and a fittings
// list loses its ITEMISATION while the total goes out exactly as it stood. It names EPANET because
// the reader has just asked for an EPANET file, which is the test a mention has to pass.
$ec_lang['lpn_inp_export_flat_lead']='ឯកសារ EPANET ដែលបាននាំចេញ ស្មើនឹងគម្រោងនេះខាងលេខ។ ប៉ុន្តែវាគ្មានកន្លែងសម្រាប់អ្វីៗខាងក្រោមទេ៖';
$ec_lang['lpn_inp_export_flat_types']='បំពង់នៅទីនេះ ({n}) យោងទៅប្រភេទបំពង់ ({t})។ នៅក្នុងឯកសារ បំពង់នីមួយៗមានច្បាប់ចម្លងលេខរបស់ខ្លួន ដូច្នេះលទ្ធផលដូចគ្នា។ អ្វីដែលឯកសារមិនអាចផ្ទុកបានគឺប្រភេទបំពង់ខ្លួនវា ដូច្នេះតំណរវាងនិយមន័យមួយ និងបំពង់ទាំងអស់ដែលប្រើវាត្រូវបានកត់ត្រាតែក្នុងឯកសារគម្រោងប៉ុណ្ណោះ។';
$ec_lang['lpn_inp_export_flat_coords']='ឯកសារ EPANET ផ្ទុកទីតាំងមួយសម្រាប់ថ្នាំងនីមួយៗ។ សេណារីយ៉ូនេះដាក់ {n} ក្នុងចំណោមវាទៅកន្លែងផ្សេង ហើយទាំងនោះគឺជាទីតាំងក្នុងឯកសារ។ សេណារីយ៉ូផ្សេងទៀតរក្សាទីតាំងរបស់វាក្នុងឯកសារគម្រោងប៉ុណ្ណោះ។';
$ec_lang['lpn_inp_export_flat_fittings']='ឯកសារ EPANET មិនអាចផ្ទុកបញ្ជីកែង វ៉ាល់ និងសន្លាក់ T នៅក្នុងឯកសារគម្រោងរបស់អ្នកបានទេ។ មេគុណនៃការបាត់បង់មូលដ្ឋានរបស់បំពង់នៅទីនេះ ({n}) ត្រូវបានរួមបូកពីបញ្ជីគ្រឿងបំពង់មួយ។ ចំនួនសរុបចូលទៅក្នុងឯកសារដូចវាឈរនោះឯង ដូច្នេះគ្មានអ្វីអំពីចម្លើយផ្លាស់ប្ដូរទេ។';
$ec_lang['lpn_library_controls']='ច្បាប់ត្រួតពិនិត្យ';
$ec_lang['lpn_library_controls_tip']='ច្បាប់ត្រួតពិនិត្យគឺជាសេចក្ដីមួយដែលបើក ឬបិទតំណ ឬប្ដូរការកំណត់របស់វា ដោយផ្អែកលើកម្រិតទឹកធុងទឹក សម្ពាធថ្នាំង ឬពេលវេលា។';
// A verb and its object, not a bare "Add": a bare imperative is the hardest kind of string to
// translate well, and there are two of these buttons a few centimetres apart.
$ec_lang['lpn_library_pattern_add']='បន្ថែមលំនាំមួយ';
$ec_lang['lpn_library_pattern_values']='តម្គុណ';
$ec_lang['lpn_library_pattern_values_tip']='តម្គុណនានា បំបែកដោយចន្លោះ ឬសញ្ញាក្បៀស។ បិទភ្ជាប់ជួរឈរពីសៀវភៅបញ្ជីអេឡិចត្រូនិកបើអ្នកមាន។ បញ្ជីនេះធ្វើម្ដងទៀតរហូតដល់ការដំណើរការចប់ ដូច្នេះវាមិនចាំបាច់គ្របដណ្ដប់ពេញការដំណើរការទាំងមូលទេ។';
// {n} values, {step} apart, covering {span}. Placeholders rather than three joined fragments
// (Task 193): the order of the three differs by language and a sandwich cannot express that.
$ec_lang['lpn_library_pattern_span']='តម្គុណ៖ {n}, ដាច់ពីគ្នា {step}, គ្របដណ្ដប់ {span}';
// Under the pattern graph, beside the clock-time row: the ordinal of each time period (1, 2, 3).
$ec_lang['lpn_library_pattern_axis_step']='ជំហាន';
$ec_lang['lpn_library_pattern_none']='គ្មានលំនាំ';
// The blank first option of a selector whose blank follows a project-wide default (a junction's or
// customer's demand pattern, a pump's price pattern and efficiency curve). Tom, 2026-10-04.
$ec_lang['lpn_choice_default']='លំនាំដើម';
$ec_lang['lpn_settings_default_pattern']='លំនាំតម្រូវការលំនាំដើម';
$ec_lang['lpn_settings_default_pattern_tip']='ថ្នាំងគ្រប់ដែលគ្មានលំនាំប្រើលំនាំនេះ។';
$ec_lang['lpn_junction_pattern_unknown']='គ្មានលំនាំណាក្នុងគម្រោងនេះមានលេខសម្គាល់ {id} ទេ ដូច្នេះថ្នាំងត្រូវបានទុកដូចដើម។';
$ec_lang['lpn_settings_default_pattern_none']='គ្មាន (ថេរ)';
$ec_lang['lpn_demand_pattern_default']='(លំនាំដើម៖ {id})';
$ec_lang['lpn_demand_pattern_constant']='(ថេរ)';
$ec_lang['lpn_library_pattern_default_mark']='(លំនាំដើម)';
$ec_lang['lpn_library_pattern_default_tip']='លំនាំតម្រូវការលំនាំដើម។ ប្ដូរវាក្នុង ការកំណត់ លំនាំតម្រូវការលំនាំដើម។';
$ec_lang['lpn_library_pattern_default_deleted_to']='លំនាំ {id} គឺជាលំនាំតម្រូវការលំនាំដើម។ ថ្នាំងដែលគ្មានលំនាំឥឡូវនេះប្រើលំនាំ {now}។';
$ec_lang['lpn_library_pattern_default_deleted_none']='លំនាំ {id} គឺជាលំនាំតម្រូវការលំនាំដើម។ ថ្នាំងដែលគ្មានលំនាំឥឡូវនេះប្រើតម្រូវការថេរ។';
$ec_lang['lpn_library_pattern_default_deleted_also']='សេណារីយ៉ូដែលក៏ប្រើវាជាលំនាំលំនាំដើមរបស់ពួកវា៖ {list}។';
$ec_lang['lpn_library_pattern_default_deleted_in']='លំនាំ {id} គឺជាលំនាំតម្រូវការលំនាំដើមក្នុងសេណារីយ៉ូទាំងនេះ៖ {list}។';
$ec_lang['lpn_library_control_add']='បន្ថែមច្បាប់ត្រួតពិនិត្យមួយ';
// THE KEYWORDS IN THE EXAMPLES ARE NOT TRANSLATED and must be left exactly as they are: LINK,
// OPEN, CLOSED, IF, NODE, ABOVE, BELOW, AT, TIME and CLOCKTIME are what the reader types into the
// box, and the page reads back only those words. Translate the sentence around them.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_control_tip']='ក្បួនមួយបន្ទាត់ ដោយប្រើវាក្យសម្ព័ន្ធរបស់ EPANET។ ប្រើឯកតារបស់គម្រោងឲ្យស្របគ្នា។ ពាក្យគន្លឹះត្រូវតែជាភាសាអង់គ្លេស។ ឧទាហរណ៍៖ LINK 12 CLOSED IF NODE 23 ABOVE 20 (តំណ 12 នឹងបិទ នៅពេលកម្រិតទឹកក្នុងធុងទឹក 23 លើសពី 20 ហ្វីត); LINK 12 OPEN IF NODE 130 BELOW 30 (តំណ 12 នឹងបើក ប្រសិនបើសម្ពាធនៅថ្នាំង 130 ធ្លាក់ចុះក្រោម 30 psi); LINK PUMP02 1.5 AT TIME 16 (ល្បឿនប្រែប្រួលរបស់ម៉ាស៊ីនបូម PUMP02 ត្រូវបានកំណត់ទៅ 1.5 នៅម៉ោង 16 ចូលទៅក្នុងការដំណើរការគំរូ); LINK 12 CLOSED AT CLOCKTIME 10 AM LINK 12 OPEN AT CLOCKTIME 8 PM (ក្បួនពីរ៖ តំណ 12 ត្រូវបានបិទដដែលៗនៅម៉ោង 10 ព្រឹក និងបើកនៅម៉ោង 8 យប់ពេញមួយការដំណើរការ)';
$ec_lang['lpn_library_control_ok']='✓ បានយល់';
$ec_lang['lpn_library_control_bad']='⚠ មិនបានយល់';
$ec_lang['lpn_library_control_missing']='⚠ បណ្ដាញនេះគ្មានអ្វីមួយឈ្មោះ {id} ទេ';
$ec_lang['lpn_library_rules']='ក្បួន';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rules_tip']='ក្បួនបើក ឬបិទតំណ ឬប្ដូរការកំណត់របស់វា នៅពេលកម្រិតទឹក សម្ពាធ លំហូរ ឬពេលវេលាឈានដល់តម្លៃដែលបានកំណត់។ ក្បួនអាចសាកល្បងលក្ខខណ្ឌច្រើនជាងមួយ ហើយអាចបញ្ជាក់សកម្មភាពដែលត្រូវធ្វើនៅពេលលក្ខខណ្ឌមិនពិត។';
$ec_lang['lpn_library_rule_add']='បន្ថែមក្បួន';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rule_tip']='មួយឃ្លាក្នុងមួយបន្ទាត់។ ការពិពណ៌នាជាមួយឧទាហរណ៍ជា "អក្សរធំទាំងអស់" មានដូចខាងក្រោម។ បន្ទាត់ទី 1៖ ឈ្មោះក្បួន "RULE 1"។ បន្ទាត់ទី 2៖ លក្ខខណ្ឌ "IF TANK 2 LEVEL BELOW 17.1"។ បន្ទាត់ទី 3៖ សកម្មភាព "THEN PUMP 9 STATUS IS OPEN"។ បន្ទាត់ទី 4៖ អាទិភាព "PRIORITY 1"។ បន្ថែមបន្ទាត់ "AND" ឬ "OR" ដើម្បីសាកល្បងលក្ខខណ្ឌច្រើនជាងមួយ និងបន្ទាត់ "ELSE" ដើម្បីបញ្ជាក់សកម្មភាពនៅពេលលក្ខខណ្ឌមិនពិត។ លក្ខខណ្ឌអាចអាន LEVEL, HEAD, GRADE, PRESSURE ឬ DEMAND លើថ្នាំង FLOW, STATUS ឬ SETTING លើតំណ ឬ TIME និង CLOCKTIME លើ SYSTEM។ ប្រើខ្នាតគម្រោងដែលស្របគ្នា។ ពាក្យគន្លឹះត្រូវតែជាភាសាអង់គ្លេស។';
$ec_lang['lpn_library_rule_ok']='✓ ក្បួននេះត្រូវបានអាន';
$ec_lang['lpn_library_rule_bad']='⚠ ក្បួននេះមិនអាចអានបានទេ';
// PER JUNCTION, so it is in the property popup and not in this box -- the Settings rule ("if it is
// for the entire project it is in Settings") drawn on its other side. Without it a pattern you
// author can only be used by making it the default one, which is not what a library is for.
// TWO DIFFERENT QUANTITIES, and the page shows both (Tom, 2026-08-25). The BASE demand is the
// number the user typed or the file stated; the DEMAND is that number with its pattern applied at
// the moment on the clock, which is what the pipes around the node actually carry. Reading Net3's
// junctions as "Demand" while the pipes carried 1.34 times as much made a labelling defect look
// like a solver defect. 'Demand' itself stays bpn_demand -- the concept-level label reuse this page
// already makes for it.
$ec_lang['lpn_field_base_demand']='តម្រូវការមូលដ្ឋាន';
// **REWORDED BY TOM, 2026-08-27**, for demand categories (Task 468): a junction's base demand is a
// LIST now, so "the base demand multiplied by its pattern" was true only of a one-category
// junction. The first sentence is his wording verbatim; the second is the one that was already
// there and is untouched, because it says the other thing this tip exists for -- that the number
// is a RESULT and not a field. The key has never been translated, so the reword cost nothing.
$ec_lang['lpn_result_demand_tip']='លំហូរដែលថ្នាំងនេះទាញនៅជំហានពេលវេលាដែលបានបង្ហាញ៖ តម្រូវការមូលដ្ឋាននីមួយៗគុណនឹងលំនាំរបស់វា រួចបូកបញ្ចូលគ្នា។ វាជាលទ្ធផល មិនមែនជាធាតុបញ្ចូលទេ។';
$ec_lang['lpn_field_demand_pattern']='លំនាំតម្រូវការ';
// A JUNCTION’S DEMAND IS A LIST (Task 468). The PATTERN says what KIND of user this is
// (“residential”); the CATEGORY says WHO it is (“Elm Acres”). Nothing validates a category and there
// is no list to choose one from, which is why the tip describes it rather than instructing.
$ec_lang['lpn_demand_add']='បន្ថែមប្រភេទតម្រូវការ';
$ec_lang['lpn_demand_remove']='ដកតម្រូវការនេះចេញ';
// A RESERVOIR AND A PUMP TAKE A PATTERN TOO, on the same rule: whole-project settings live in the
// Libraries box, one asset’s own choice lives in its property popup.
$ec_lang['lpn_field_head_pattern']='លំនាំក្បាលទឹក';
$ec_lang['lpn_field_head_pattern_tip']='លំនាំនៃកម្រិតទឹករបស់អាងស្តុកនេះពេញការដំណើរការ។ ក្បាលទឹកខាងលើត្រូវបានគុណនឹងលំនាំ។';
$ec_lang['lpn_field_pump_speed']='ល្បឿនប្រៀបធៀប';
$ec_lang['lpn_field_pump_speed_tip']='ធៀបនឹងល្បឿនបង្វិលដែលប្រើដើម្បីបង្កើតខ្សែកោងសមត្ថភាពដែលបានផ្សព្វផ្សាយរបស់វា។ ត្រូវបានមិនអើពើ (មិនធ្វើមាត្រដ្ឋាន) ប្រសិនបើមានលំនាំល្បឿន។';
$ec_lang['lpn_field_speed_pattern']='លំនាំល្បឿន';
$ec_lang['lpn_field_speed_pattern_tip']='ធាតុលំនាំនីមួយៗផ្ដល់ល្បឿនធៀបសម្រាប់ផ្នែកនោះនៃការដំណើរការ ជាជាងធ្វើមាត្រដ្ឋានតម្លៃមូលដ្ឋាន។';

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
$ec_lang['lpn_search_menu']='ស្វែងរកទីកន្លែងតាមឈ្មោះ…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_search_tip']='ការអនុញ្ញាតត្រូវបានស្នើសុំនៅការប្រើលើកដំបូង ព្រោះការស្វែងរកត្រូវបានផ្ញើទៅសេវាឈ្មោះទីកន្លែងរបស់ OpenStreetMap។';
$ec_lang['lpn_search_bar']='ស្វែងរកតាមឈ្មោះ…';
// The four paragraphs of the ask: what is sent and to whom; why this is a separate question from
// the map pictures; the question itself; and what a no costs (nothing).
$ec_lang['lpn_search_consent_1']='ការស្វែងរកតាមឈ្មោះទីកន្លែងផ្ញើពាក្យដែលអ្នកវាយបញ្ចូលទៅកាន់ nominatim.openstreetmap.org ដែលជាសេវាឈ្មោះទីកន្លែងឥតគិតថ្លៃរបស់ OpenStreetMap Foundation។';
$ec_lang['lpn_search_consent_2']='នេះជាសេវាផ្សេងពីរូបភាពផែនទីផ្លូវនៅពីក្រោយគម្រោងរបស់អ្នក។ រូបភាពទាំងនោះប្រាប់តែថាអ្នកកំពុងមើលទីណា។ ការស្វែងរកមួយប្រាប់ថាអ្នកបានវាយបញ្ចូលអ្វី។ សេវាឈ្មោះទីកន្លែងនឹងទទួលបានពាក្យស្វែងរករបស់អ្នក និងអាសយដ្ឋាន IP របស់អ្នក។ យើងផ្ញើគ្មានអ្វីផ្សេងទៀតទេ ហើយយើងមិនរក្សាកំណត់ត្រានៃការស្វែងរករបស់អ្នកឡើយ។';
$ec_lang['lpn_search_consent_3']='តើយើងអាចផ្ញើការស្វែងរករបស់អ្នកទៅសេវាឈ្មោះទីកន្លែងបានទេ?';
$ec_lang['lpn_search_consent_4']='ប្រសិនបើអ្នកឆ្លើយថាទេ អ្វីៗផ្សេងទៀតទាំងអស់នៅលើទំព័រនេះនៅតែដំណើរការដូចឥឡូវនេះជាក់លាក់ រួមទាំង ទៅកាន់រយៈទទឹង និងបណ្ដោយភូមិសាស្ត្រមួយ។ យើងចងចាំចម្លើយ បាទ/ចាស ដូច្នេះយើងមិនចាំបាច់សួរម្ដងទៀតទេ។ ចម្លើយ ទេ មិនត្រូវបានរក្សាទុកទាល់តែសោះ។';
$ec_lang['lpn_search_refused']='ការស្វែងរកតាមឈ្មោះទីកន្លែងត្រូវបានបិទ ហើយគ្មានអ្វីត្រូវបានផ្ញើទេ។ ពាក្យបញ្ជា ទៅកាន់ទទឹង និងបណ្ដោយ នៅតែដំណើរការ។';
$ec_lang['lpn_search_prompt']='ស្វែងរកទីកន្លែងតាមឈ្មោះ។ ទីក្រុង ផ្លូវ ចំណុចសម្គាល់ — ឧទាហរណ៍៖ Petaluma, California';
$ec_lang['lpn_search_empty']='វាយបញ្ចូលឈ្មោះទីកន្លែងដើម្បីស្វែងរក។';
$ec_lang['lpn_search_working']='កំពុងស្វែងរក…';
$ec_lang['lpn_search_busy']='ការស្វែងរកមួយកំពុងដំណើរការរួចហើយ។ សូមរង់ចាំឲ្យវាបញ្ចប់។';
$ec_lang['lpn_search_choose']='មានទីកន្លែងច្រើនជាងមួយត្រូវគ្នា។ មួយណា?';
$ec_lang['lpn_search_nochoice']='គ្មានអ្វីត្រូវបានជ្រើសរើសទេ ដូច្នេះផែនទីមិនបានផ្លាស់ទីទេ។';
$ec_lang['lpn_search_badchoice']='នោះមិនមែនជាលេខមួយក្នុងបញ្ជីទេ។';
$ec_lang['lpn_search_none']='រកមិនឃើញអ្វីសម្រាប់ឈ្មោះនោះទេ។';
// Five different failures, five different next actions. Keep them distinct in translation too --
// "search failed" for all five is exactly what this set exists to avoid.
$ec_lang['lpn_search_rate']='សេវាឈ្មោះទីកន្លែងបានកំណត់អត្រាសំណើ។ សូមរង់ចាំមួយនាទី ហើយសាកល្បងម្ដងទៀត។';
$ec_lang['lpn_search_http']='សេវាឈ្មោះទីកន្លែងបានត្រឡប់កំហុសមួយ។';
$ec_lang['lpn_search_timeout']='សេវាឈ្មោះទីកន្លែងមិនបានឆ្លើយតបទាន់ពេលទេ។ អ្វីៗផ្សេងទៀតទាំងអស់នៅលើទំព័រនេះដំណើរការដោយគ្មានវា។';
$ec_lang['lpn_search_unreadable']='សេវាឈ្មោះទីកន្លែងបានត្រឡប់ការឆ្លើយតបដែលទំព័រនេះមិនអាចអានបានទេ។';
$ec_lang['lpn_search_offline']='យើងមិនអាចទាក់ទងសេវាឈ្មោះទីកន្លែងបានទេ។ អ្នកប្រហែលជាកំពុងគ្មានអ៊ីនធឺណិត។ អ្វីៗផ្សេងទៀតទាំងអស់នៅលើទំព័រនេះដំណើរការដោយគ្មានវា រួមទាំង ទៅកាន់រយៈទទឹង និងបណ្ដោយភូមិសាស្ត្រមួយ។';
$ec_lang['lpn_search_toofast']='សេវាឈ្មោះទីកន្លែងអនុញ្ញាតការស្វែងរកមួយក្នុងមួយវិនាទី។ សាកល្បងម្ដងទៀតក្នុងពេលបន្តិចទៀត។';
$ec_lang['lpn_search_nofetch']='កម្មវិធីរុករកនេះមិនអាចទាក់ទងសេវាឈ្មោះទីកន្លែងបានទេ។';
// Shown three times -- the menu tip, the confirm and the result notice -- so that the three cannot
// drift into three different claims about the same data. One sentence, translated once.
$ec_lang['lpn_terrain_accuracy']='Mapbox ប្រមូលផ្ដុំវាមកពីសំណុំទិន្នន័យកម្ពស់សាធារណៈជាច្រើន ដូច្នេះភាពត្រឹមត្រូវរបស់វាអាស្រ័យលើទីតាំង។ កន្លែងណាដែលមានការស្ទង់ lidar ថ្នាក់ជាតិ ដូចជា USGS 3DEP ក្នុងផ្នែកភាគច្រើននៃសហរដ្ឋអាមេរិក និងសមមូលរបស់វានៅកន្លែងផ្សេងទៀត វាអាចល្អជាងមួយម៉ែត្រតាមផ្ដេក និងប៉ុន្មានភាគដប់នៃម៉ែត្រតាមបញ្ឈរ។ កន្លែងណាដែលមានតែទិន្នន័យសកលប៉ុណ្ណោះ វាមានប្រហែល 30 ម៉ែត្រតាមផ្ដេក និងច្រើនម៉ែត្រតាមបញ្ឈរ។ Mapbox មិនរាយការណ៍ថាប្រភពណាអនុវត្តទេ។ សូមចាត់ទុកវាដូចផែនទីខ្សែកម្ពស់ មិនមែនការស្ទង់មតិទេ៖ ផ្ទៀងផ្ទាត់តម្លៃណាដែលការរចនាពឹងផ្អែក។';
$ec_lang['lpn_terrain_consent_1']='ការបំពេញកម្ពស់ផ្ញើទីតាំងរបស់ថ្នាំងនីមួយៗដែលត្រូវការកម្ពស់មួយ — រយៈទទឹង និងបណ្ដោយភូមិសាស្ត្ររបស់វា — ទៅកាន់ api.mapbox.com ដើម្បីរកមើលកម្ពស់ដីនៅទីនោះ។';
$ec_lang['lpn_terrain_consent_2']='នេះជាសំណួរផ្សេងពីរូបភាពផែនទីនៅពីក្រោយគម្រោងរបស់អ្នក។ រូបភាពទាំងនោះប្រាប់តែថាអ្នកកំពុងមើលទីណា។ ទីតាំងទាំងនេះគឺជាបណ្ដាញរបស់អ្នកផ្ទាល់។ Mapbox នឹងទទួលបានកូអរដោនេទាំងនោះ និងអាសយដ្ឋាន IP របស់អ្នក។ យើងផ្ញើគ្មានអ្វីផ្សេងទៀតទេ៖ គ្មានឈ្មោះ គ្មានបំពង់ គ្មានគម្រោង។ យើងមិនរក្សាកំណត់ត្រាអំពីវាឡើយ ហើយគ្មានអ្វីត្រូវបានផ្ទុកទៅលើឧបករណ៍នេះទេ លើកលែងតែចម្លើយរបស់អ្នកចំពោះសំណួរនេះ។';
$ec_lang['lpn_terrain_consent_3']='តើយើងអាចផ្ញើទីតាំងថ្នាំងរបស់អ្នកទៅ Mapbox បានទេ?';
$ec_lang['lpn_terrain_consent_4']='ប្រសិនបើអ្នកឆ្លើយថាទេ អ្វីៗផ្សេងទៀតនៅលើទំព័រនេះនៅតែដំណើរការដូចឥឡូវនេះ ហើយកម្ពស់អាចបញ្ចូលដោយដៃដូចមុន។ យើងចងចាំចម្លើយថាបាទ/ចាស ដើម្បីកុំឲ្យសួរម្ដងទៀត។ ចម្លើយថាទេមិនត្រូវបានរក្សាទុកទាល់តែសោះ។';
$ec_lang['lpn_terrain_refused']='កម្ពស់មិនត្រូវបានបំពេញទេ ហើយគ្មានអ្វីត្រូវបានផ្ញើឡើយ។ អ្នកអាចវាយបញ្ចូលពួកវាដូចមុន។';
// {n} is a whole number, {k} a whole number, {v} an elevation with its unit, {m} and {f} whole
// numbers. Substituted, never concatenated.
$ec_lang['lpn_terrain_confirm']='បំពេញកម្ពស់ថ្នាំង {n} ពី Mapbox DEM មែនទេ?';
$ec_lang['lpn_terrain_confirm_default_1']='ថ្នាំងទាំងអស់មានកម្ពស់រួចហើយ ហើយ {n} ក្នុងចំណោមនោះនៅតែនៅ {v} ដែលជាកម្ពស់ដែលថ្នាំងថ្មីចាប់ផ្ដើម ជាជាងតម្លៃដែលអ្នកបានបញ្ចូល។';
$ec_lang['lpn_terrain_confirm_default_2']='ជំនួសកម្ពស់នៃថ្នាំងទាំងនោះ ({n}) ដោយតម្លៃពី Mapbox DEM មែនទេ?';
$ec_lang['lpn_terrain_keep']='ថ្នាំង {k} មានកម្ពស់រួចហើយ ហើយនឹងមិនត្រូវប៉ះពាល់ទេ។';
$ec_lang['lpn_terrain_undo']='ត្រឡប់ក្រោយម្ដង (Ctrl-Z) នាំពួកវាទាំងអស់មកវិញ។';
$ec_lang['lpn_terrain_requests']='{n} សំណើទៅ api.mapbox.com។';
$ec_lang['lpn_terrain_busy']='កម្ពស់កំពុងត្រូវបានបំពេញរួចហើយ។ សូមរង់ចាំឲ្យវាបញ្ចប់។';
$ec_lang['lpn_terrain_offmap']='ទីតាំងថ្នាំងទាំងនេះមិននៅលើផែនទីផ្ទៃដីទេ ដូច្នេះគ្មានអ្វីត្រូវបានផ្ញើឡើយ។';
$ec_lang['lpn_terrain_too_wide']='ថ្នាំងទាំងនេះលាតសន្ធឹងលើផែនដីច្រើនពេកមិនអាចអានក្នុងលើកតែមួយបានទេ (សំណើក្រឡាផែនទី {n})។ គ្មានអ្វីត្រូវបានផ្ញើឡើយ។';
$ec_lang['lpn_terrain_cancelled']='គ្មានអ្វីត្រូវបានផ្លាស់ប្ដូរទេ ហើយគ្មានអ្វីត្រូវបានផ្ញើឡើយ។';
$ec_lang['lpn_terrain_nofetch']='កម្មវិធីរុករកនេះមិនអាចទាក់ទងសេវាផ្ទៃដីបានទេ។';
$ec_lang['lpn_terrain_working']='កំពុងអានផ្ទៃដី…';
// {status} is a number the service sent back, such as 403.
$ec_lang['lpn_terrain_denied']='សេវាភូមិសណ្ឋានបានបដិសេធសំណើនេះ ({status}) ដូច្នេះគ្មានកម្ពស់ណាមួយត្រូវបានផ្លាស់ប្ដូរទេ។ សញ្ញាសម្គាល់ Mapbox ដែលគេហទំព័រនេះប្រើ ប្រហែលជាមិនអនុញ្ញាតអាសយដ្ឋានគេហទំព័រដែលអ្នកកំពុងប្រើទេ។';
$ec_lang['lpn_terrain_failed']='យើងមិនអាចទាក់ទងសេវាផ្ទៃដីបានទេ ដូច្នេះគ្មានកម្ពស់ត្រូវបានផ្លាស់ប្ដូរទេ។ អ្នកប្រហែលជាកំពុងគ្មានអ៊ីនធឺណិត។ អ្វីៗផ្សេងទៀតទាំងអស់នៅលើទំព័រនេះដំណើរការដោយគ្មានវា។';
// A 429 is the service asking us to slow down. It is not a refusal and not a lost network, so it
// gets its own sentence: the same request works in a minute.
$ec_lang['lpn_terrain_rate_limited']='សេវាភូមិសណ្ឋានបានកំណត់អត្រាសំណើ (429) ដូច្នេះគ្មានកម្ពស់ណាមួយត្រូវបានផ្លាស់ប្ដូរទេ។ សូមសាកល្បងម្ដងទៀតក្នុងមួយនាទី។';
// Any other status the service sent back. {status} is that number.
$ec_lang['lpn_terrain_http']='សេវាភូមិសណ្ឋានបានឆ្លើយតបដោយកំហុសមួយ ({status}) ដូច្នេះគ្មានកម្ពស់ណាមួយត្រូវបានផ្លាស់ប្ដូរទេ។ គ្មានអ្វីខុសជាមួយបណ្ដាញរបស់អ្នកទេ។';
// Said when the nodes asked about have no position on the Earth at all, which is what a projected
// project reports when this page has no transform for its coordinate system.
$ec_lang['lpn_terrain_no_place']='គ្មានថ្នាំងណាមួយក្នុងចំណោមទាំងនោះមានទីតាំងនៅលើផែនដីទេ ដូច្នេះគ្មានអ្វីត្រូវបានផ្ញើ ហើយគ្មានកម្ពស់ណាមួយត្រូវបានផ្លាស់ប្ដូរទេ។ ការអានផ្ទៃដីត្រូវការគម្រោងមួយនៅក្នុងរយៈទទឹង និងបណ្ដោយភូមិសាស្ត្រ ឬមួយនៅលើប្រែក្លាយមួយដែលទំព័រនេះអាចកំណត់ទីតាំងបាន។';
$ec_lang['lpn_terrain_done']='កម្ពស់ {n} ត្រូវបានបំពេញ។';
$ec_lang['lpn_terrain_missed']='{m} មិនអាចអានបានទេ ហើយនៅតែទទេ។';
$ec_lang['lpn_terrain_partial']='ក្រឡាផ្ទៃដី {f} មិនបានឆ្លើយតបទេ។';
$ec_lang['lpn_terrain_will_ids']='ថ្នាំងទាំងនេះនឹងទទួលបានកម្ពស់៖ {ids}';
$ec_lang['lpn_terrain_keep_ids']='ថ្នាំងទាំងនោះគឺ៖ {ids}';
$ec_lang['lpn_terrain_filled_ids']='ថ្នាំងទាំងនេះទទួលបានកម្ពស់៖ {ids}';
$ec_lang['lpn_terrain_blank_ids']='ថ្នាំងទាំងនេះនៅតែគ្មានកម្ពស់៖ {ids}';
$ec_lang['lpn_terrain_ids_more']='{ids} និងមានទៀត {n}';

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
$ec_lang['lpn_analyze_menu']='វិភាគ';
$ec_lang['lpn_analyze_menu_tip']='ការវិភាគដែលដំណើរការបណ្ដាញលើច្បាប់ចម្លង៖ លំហូរពន្លត់អគ្គីភ័យនៅថ្នាំងនីមួយៗ ការបាត់បង់របស់បំពង់ ម៉ាស៊ីនបូម និងវ៉ាល់នីមួយៗ និងតម្រូវការដែលបានគុណឡើង ឬចុះ។';
$ec_lang['lpn_ff_menu']='ការវិភាគលំហូរពន្លត់អគ្គីភ័យ…';
$ec_lang['lpn_ff_menu_tip']='សាកល្បងថ្នាំងដែលបានជ្រើសរើសនីមួយៗសម្រាប់លំហូរពន្លត់អគ្គីភ័យ ហើយពិនិត្យផលប៉ះពាល់លើផ្នែកផ្សេងទៀតនៃប្រព័ន្ធ';
$ec_lang['lpn_ff_title']='លំហូរពន្លត់អគ្គីភ័យ៖ ការវិភាគ';
$ec_lang['lpn_ff_intro']='ថ្នាំងនីមួយៗម្ដងមួយៗទាញលំហូរពន្លត់អគ្គីភ័យបន្ថែមលើតម្រូវការដែលមានរួចហើយរបស់វា។ ការដំណើរការប្រើច្បាប់ចម្លងនៃបណ្ដាញនៅជំហានពេលវេលាដែលនៅលើអេក្រង់ ដូច្នេះគ្មានអ្វីក្នុងគម្រោងត្រូវបានផ្លាស់ប្ដូរទេ។\n\nពេលគម្រោងមានការក្លែងធ្វើរយៈពេលបន្តបន្ទាប់ ជំហានរាយការណ៍ដែលបានសាកល្បង ជ្រើសរើសលក្ខខណ្ឌ៖ ជំហានពេលវេលាលើអេក្រង់ ជំហានរាយការណ៍ដែលបានជ្រើសរើស ជំហានរាយការណ៍ដែលមានសម្ពាធទាបបំផុតក្នុងចំណោមថ្នាំងដែលបានសាកល្បង ឬគ្រប់ជំហានរាយការណ៍។ ជម្រើសចុងក្រោយដំណើរការការបោសសម្អាតនៅជំហានរាយការណ៍នីមួយៗ ជាមួយកម្រិតធុងទឹក លំនាំតម្រូវការ និងស្ថានភាពតំណនៃជំហាននោះ ហើយបង្ហាញថ្នាំងនីមួយៗនៅជំហានអាក្រក់បំផុតរបស់វា គឺជំហានដែលមានលំហូរដែលអាចមានទាបបំផុត ក្នុងជួរឈរ ជំហាននៃលំហូរទាបបំផុត។\n\nលំហូរពន្លត់អគ្គីភ័យជាធម្មតាត្រូវបានសាកល្បងនៅតម្រូវការថ្ងៃអតិបរមា ដូច្នេះសូមកំណត់បណ្ដាញទៅលក្ខខណ្ឌនោះជាមុនសិន។\n\nថ្នាំងនីមួយៗដែលសាកល្បងត្រូវការដោះស្រាយបណ្ដាញទាំងមូលប្រហែល 16 ដង ដូច្នេះប្រព័ន្ធធំត្រូវការពេលជានាទី៖ ជ្រើសរើសថ្នាំងមុនពេលដំណើរការ ហើយបញ្ឈប់នៅពេលណាក៏បានដើម្បីរក្សាលទ្ធផលមួយផ្នែក។';
$ec_lang['lpn_ff_scope']='ថ្នាំងត្រូវធ្វើតេស្ត';
$ec_lang['lpn_ff_all']='ថ្នាំងទាំងអស់';
$ec_lang['lpn_ff_selected']='ថ្នាំងដែលបានជ្រើសរើស';
$ec_lang['lpn_ff_no_junctions']='គម្រោងនេះមិនទាន់មានថ្នាំងនៅឡើយទេ ដូច្នេះគ្មានអ្វីត្រូវធ្វើតេស្តទេ។';
$ec_lang['lpn_ff_no_selection']='គ្មានថ្នាំងណាមួយត្រូវបានជ្រើសរើសទេ។ សូមជ្រើសរើសថ្នាំង ឬជ្រើសរើស ថ្នាំងទាំងអស់។';
$ec_lang['lpn_ff_skipped']='ធាតុ {n} ដែលបានជ្រើសរើសមិនមែនជាថ្នាំងទេ ដូច្នេះពួកវាមិនត្រូវបានសាកល្បងទេ។';
$ec_lang['lpn_ff_required']='លំហូរពន្លត់អគ្គីភ័យដែលត្រូវការ';
$ec_lang['lpn_ff_required_tip']='លំហូរដែលតម្រូវនៅចំណុចទឹកអគ្គីភ័យដោយក្រមពន្លត់អគ្គីភ័យ ឬអាជ្ញាធរពន្លត់អគ្គីភ័យដែលពាក់ព័ន្ធ។ ថ្នាំងនីមួយៗត្រូវបានសាកល្បងធៀបនឹងតម្លៃនេះ លុះត្រាតែលំហូរពន្លត់អគ្គីភ័យដែលត្រូវការត្រូវបានបញ្ចូលសម្រាប់ថ្នាំងនោះ។';
$ec_lang['lpn_ff_required_own']='ថ្នាំងដែលមានលំហូរពន្លត់អគ្គីភ័យដែលត្រូវការផ្ទាល់ខ្លួន ត្រូវបានធ្វើតេស្តធៀបនឹងលេខនោះជំនួសវិញ។ ចំនួនរបស់ពួកវា៖ {n}។';
$ec_lang['lpn_ff_required_node_tip']='លំហូរពន្លត់អគ្គីភ័យដែលត្រូវការនៅថ្នាំងនេះសម្រាប់ការប្រើប្រាស់ដីដែលវាបម្រើ តាមក្រមពន្លត់អគ្គីភ័យ ឬអាជ្ញាធរពន្លត់អគ្គីភ័យដែលពាក់ព័ន្ធ។ ទុកឲ្យទទេដើម្បីសាកល្បងថ្នាំងធៀបនឹងតម្លៃក្នុងប្រអប់ លំហូរពន្លត់អគ្គីភ័យ៖ ការវិភាគ។';
$ec_lang['lpn_ff_residual']='សម្ពាធសល់ត្រូវរក្សា';
$ec_lang['lpn_ff_residual_tip']='សម្ពាធដែលថ្នាំងត្រូវតែនៅតែរក្សា ខណៈកំពុងផ្ដល់លំហូរពន្លត់អគ្គីភ័យ។ AWWA M31 និង NFPA 291 ប្រើ 20 psi (140 kPa)។';
$ec_lang['lpn_ff_design']='ត្រួតពិនិត្យការរចនា (ផលប៉ះពាល់លើប្រព័ន្ធ)';
$ec_lang['lpn_ff_design_tip']='ជាសំណួរដាច់ដោយឡែកពីថាតើថ្នាំងអាចផ្ដល់លំហូរបានឬអត់៖ ជាមួយលំហូរនោះត្រូវបានទាញនៅទីនោះ តើមានធាតុផ្សេងទៀតធ្លាក់ក្រោមសម្ពាធអប្បបរមារបស់វា ឬលើសដែនកំណត់ល្បឿនរបស់វាដែរឬទេ? ការត្រួតពិនិត្យនេះមិនត្រូវការការគណនាបន្ថែមទេ។';
$ec_lang['lpn_ff_design_off']='គ្មាន';
$ec_lang['lpn_ff_design_all']='ទាំងអស់';
$ec_lang['lpn_ff_design_selected']='ដែលបានជ្រើសរើស';
$ec_lang['lpn_ff_design_no_selection']='វិសាលភាពនៃការត្រួតពិនិត្យការរចនាត្រូវបានកំណត់ទៅ ថ្នាំងដែលបានជ្រើសរើស ប៉ុន្តែគ្មានធាតុណាមួយត្រូវបានជ្រើសរើសទេ។ សូមជ្រើសរើសធាតុនៅលើផែនទី ឬជ្រើសរើស ថ្នាំងទាំងអស់។';
$ec_lang['lpn_ff_minpressure']='សម្ពាធទាបបំផុតរបស់ប្រព័ន្ធដែលអនុញ្ញាត';
$ec_lang['lpn_ff_minpressure_tip']='ថ្នាំងមួយដែលធ្លាក់ក្រោមកម្រិតនេះ ខណៈមួយទៀតកំពុងទាញលំហូរពន្លត់អគ្គីភ័យរបស់វា ត្រូវបានរាយការណ៍ជាបញ្ហារចនា។';
$ec_lang['lpn_ff_maxvelocity']='ល្បឿនខ្ពស់បំផុតដែលអនុញ្ញាត';
$ec_lang['lpn_ff_maxvelocity_tip']='បំពង់មួយដែលរត់លើសកម្រិតនេះ ខណៈលំហូរពន្លត់អគ្គីភ័យកំពុងត្រូវបានទាញ ត្រូវបានរាយការណ៍ជាបញ្ហារចនា។';
// HOW HYDRANT LOSSES ARE ACCOUNTED FOR, STATED IN THE INTERFACE rather than left to be assumed
// (Tom, 2026-08-25: "I want to be very explicit and transparent... about how we account if at all
// for hydrant losses beyond the node."). IT LEADS WITH THE METHOD, NOT WITH THE ABSENCE: Tom read
// the first wording as "no losses are accounted for at the raw node", which is a hole in the tool
// rather than the deliberate and standard choice it actually is.
$ec_lang['lpn_ff_accounting']='សម្ពាធត្រូវបានធ្វើគំរូនៅថ្នាំងខ្លួនវាផ្ទាល់ ដែលជាវិធីសាស្ត្រធម្មតា។ ចំណុចទឹកអគ្គីភ័យ បំពង់ចំហៀងរបស់វា និងក្បាលបាញ់របស់វា មិនត្រូវបានធ្វើគំរូទេ ហើយសម្ពាធនៅក្បាលបាញ់តិចជាងនៅថ្នាំង។';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_native']='ឧបករណ៍ដោះស្រាយខាងក្នុងត្រូវបានប្រើ។';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_epanet']='ឧបករណ៍ដោះស្រាយ EPANET ត្រូវបានប្រើ។';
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
$ec_lang['lpn_ff_run_title']='ការដំណើរការលំហូរពន្លត់អគ្គីភ័យ';
$ec_lang['lpn_ff_calculate']='ដំណើរការ';
$ec_lang['lpn_ff_stop']='បញ្ឈប់';
$ec_lang['lpn_ff_working']='កំពុងធ្វើការ៖ {done} នៃ {total} ថ្នាំង។';
$ec_lang['lpn_ff_stopped']='បានបញ្ឈប់បន្ទាប់ពី {done} នៃ {total} ថ្នាំង។ លទ្ធផលខាងក្រោមគឺជាលទ្ធផលដែលបានបញ្ចប់រួច។';
$ec_lang['lpn_ff_cost']='ការដំណើរការនេះបានដោះស្រាយបណ្ដាញទាំងមូល {solves} ដង។';
// The results are about the network as it stood when the run finished. Opening a different network
// still clears them; an edit to THIS one no longer does (Tom, 2026-09-21) -- the user decides when
// to look at fresh rings, with the Clear button below for whenever they want to do it themselves.
$ec_lang['lpn_ff_stale']='គំនូរបានផ្លាស់ប្ដូរ ដូច្នេះលទ្ធផលលំហូរពន្លត់អគ្គីភ័យត្រូវបានលុបចោល។ សូមដំណើរការវាម្ដងទៀត។';
// Clears the rings on purpose -- the reader's own decision, not news the page has to break to them.
$ec_lang['lpn_ff_clear']='សម្អាតរង្វង់';
// **COUNTED THE SAME WAY THE ROWS ARE READ, or the summary contradicts the table above it.** The
// two failure modes are independent -- a junction can miss its fire flow AND pull its neighbours
// down -- so these three do not add up to the number of junctions, and that is correct rather than
// a rounding slip. Said as three separate facts for that reason.
$ec_lang['lpn_ff_summary']='{clean} ថ្នាំងបានឆ្លងកាត់ការត្រួតពិនិត្យទាំងអស់។ {fire} ថ្នាំងមិនបានឆ្លងកាត់លំហូរពន្លត់អគ្គីភ័យ។ {design} ថ្នាំងបានប៉ះពាល់ដល់ផ្នែកផ្សេងទៀតនៃប្រព័ន្ធ។';
$ec_lang['lpn_ff_summary_error']='ថ្នាំងដែលមិនអាចដោះស្រាយបាន ({n})។';
// ONE WIDE TABLE, NOT TWO REPORTS (Tom, 2026-08-30, with a competitor's own table in front of him:
// "Normally they are kind of wide and they include the information from both tables in one table.")
// One run has always produced one result set holding both answers per junction, so two headings
// were this page showing its own architecture rather than the answer.
//
// THE HEADINGS ARE OURS, NOT THE COMPETITOR'S. Every column below is the MEANING of one of theirs
// written in this page's own words, and each is kept as narrow as the meaning allows: column width
// is king, and mid-word wrap is cheaper than a wide column.
$ec_lang['lpn_ff_report_all']='ថ្នាំងគ្រប់ដែលបានធ្វើតេស្ត';
$ec_lang['lpn_ff_col_junction']='ថ្នាំង';
$ec_lang['lpn_ff_col_static']='សម្ពាធថេរ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_col_static_tip']='សម្ពាធនៅថ្នាំងនេះមុនពេលលំហូរពន្លត់អគ្គីភ័យណាមួយត្រូវបានទាញយក ខណៈតម្រូវការធម្មតារបស់ប្រព័ន្ធនៅតែដំណើរការ។ គ្មានអ្វីត្រូវបានបិទដើម្បីវាស់វាទេ ដូច្នេះនេះមិនមែនជាសម្ពាធលំហូរសូន្យសម្រាប់ប្រព័ន្ធទេ វាជាសម្ពាធដូចគ្នានឹងអ្វីដែលផែនទីបង្ហាញនៅថ្នាំងនេះ។ AWWA M31 និង NFPA 291 ទាំងពីរហៅការអានតម្លៃនេះថាសម្ពាធថេរ ហើយវាជាកន្លែងដែលការធ្វើតេស្តលំហូរពន្លត់អគ្គីភ័យចាប់ផ្ដើម។';
$ec_lang['lpn_ff_col_available']='លំហូរដែលអាចមាន';
$ec_lang['lpn_ff_col_required']='លំហូរដែលត្រូវការ';
$ec_lang['lpn_ff_col_residual']='សម្ពាធសល់ដែលបានរក្សា';
$ec_lang['lpn_ff_col_atrequired']='សម្ពាធនៅលំហូរដែលត្រូវការ';
$ec_lang['lpn_ff_col_affected']='ផលប៉ះពាល់អាក្រក់បំផុត';
$ec_lang['lpn_ff_col_limit']='ដែនកំណត់រចនា';
// **THE CELL THAT SAYS THE QUESTION WAS NEVER ASKED.** A junction that cannot deliver the required
// flow is never checked for what it would pull down, because the design question is not asked at a
// flow that cannot be drawn (js/lpn-fireflow.js). That cell used to print the same dash a PASSING
// junction prints, where the dash means "checked, and nothing was pulled down" -- good news drawn
// as no news.
$ec_lang['lpn_ff_not_checked']='មិនបានត្រួតពិនិត្យ';
// **THE CELL FOR A JUNCTION THAT FAILED BEFORE THE TEST BEGAN.** If the residual is already unmet
// with nothing drawn, no fire flow test is run at all -- there is no available flow, no residual at
// it and no pressure at the required flow, because none of those was ever measured. A dash said
// that in a way nobody could read. Tom, 2026-09-02: *"I agree that a word or two is better."*
$ec_lang['lpn_ff_static_failed']='សម្ពាធថេរបរាជ័យ ដូច្នេះមិនបានត្រួតពិនិត្យ';
// **THE LAST COLUMN NAMES WHAT WENT WRONG RATHER THAN GRADING THE JUNCTION** (Tom, 2026-09-02:
// *"What if we call it Failure modes and it can have two words, Fire and Design?"*). The two are
// independent: a junction can fail to deliver its fire flow AND pull its neighbours down, and the
// old single verdict could only name one of them.
$ec_lang['lpn_ff_col_modes']='របៀបបរាជ័យ';
$ec_lang['lpn_ff_mode_fire']='អគ្គីភ័យ';
$ec_lang['lpn_ff_mode_design']='រចនា';
// Nothing went wrong. A word, not a blank: a blank in this column would read as "not tested".
$ec_lang['lpn_ff_mode_none']='គ្មាន';
$ec_lang['lpn_ff_col_solves']='ការដំណើរការ';
// Which criterion the junction broke while drawing the required flow. A junction that broke nothing
// shows a dash, never one of these words.
$ec_lang['lpn_ff_limit_both']='សម្ពាធ និងល្បឿន';
$ec_lang['lpn_ff_atleast']='ច្រើនជាង {flow}';
$ec_lang['lpn_ff_more']='និងមានទៀត {n} ត្រូវបានប៉ះពាល់';
// Split from `lpn_ff_more` 2026-09-02 (Task 573 Wave 0). One string counted affected assets in
// the Worst effect cell and undisplayed junctions under the table; a gendered language must
// agree with one noun and would have been wrong at the other call site.
$ec_lang['lpn_ff_rows_more']='ថ្នាំងបន្ថែម {n} មិនត្រូវបានបង្ហាញទេ។';
$ec_lang['lpn_ff_rows_more_links']='តំណដែលមិនបានបង្ហាញ៖ {n}។';
$ec_lang['lpn_ff_design_none']='គ្មានធាតុណាមួយក្នុងសំណុំដែលបានជ្រើសរើសលើសដែនកំណត់របស់វា ខណៈថ្នាំងណាមួយកំពុងទាញលំហូរពន្លត់អគ្គីភ័យរបស់វានោះទេ។';
$ec_lang['lpn_ff_design_off_note']='ផលប៉ះពាល់ទៅលើផ្នែកផ្សេងទៀតរបស់ប្រព័ន្ធ មិនត្រូវបានត្រួតពិនិត្យក្នុងការដំណើរការនេះទេ។';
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
$ec_lang['lpn_ff_iso']='ការិយាល័យសេវាធានារ៉ាប់រង (ISO) ទទួលស្គាល់ចំណុចទឹកអគ្គីភ័យតែមួយត្រឹមយ៉ាងច្រើនបំផុត {flow}។ ដែនកំណត់នោះមិនត្រូវបានអនុវត្តនៅទីនេះទេ ព្រោះថ្នាំងមួយអាចតំណាងឲ្យចំណុចទឹកអគ្គីភ័យច្រើនជាងមួយ។';
// Every way a junction can fail to produce a number is named. None of them is ever shown as a flow
// of zero: "there is no available fire flow" and "the available fire flow is zero" are different
// facts, and only the first one is ever true.
$ec_lang['lpn_ff_err_at_rest']='ធ្លាក់ក្រោមសម្ពាធសល់រួចហើយ មុននឹងលំហូរពន្លត់អគ្គីភ័យណាមួយត្រូវបានទាញ';
$ec_lang['lpn_ff_err_converge']='បណ្ដាញមិនប្រសព្វគ្នាទេ។';
$ec_lang['lpn_ff_err_solve']='ឧបករណ៍ដោះស្រាយបានរាយការណ៍កំហុសមួយ ហើយមិនបានផ្ដល់ចម្លើយទេ។';
$ec_lang['lpn_ff_err_not_junction']='មិនមែនជាថ្នាំង';
$ec_lang['lpn_ff_err_unknown']='គ្មានលទ្ធផលទេ។ កូដកំហុស៖ {code}';

// ---- Water > Criticality analysis (Tom, 2026-09-30) -------------------------------------------
//
// Break each asset in turn, on a copy, and report what the system loses. "Criticality analysis" is
// the industry's term (WaterGEMS, InfoWater); EPANET has no such tool and no word for it. The run
// dialog, Run, Stop, the engine sentence and the cost line are fire flow's own keys.
//
// {n}, {done} and {total} are whole numbers; {pressure} is a pressure with its unit.
$ec_lang['lpn_crit_menu']='ការវិភាគភាពសំខាន់…';
$ec_lang['lpn_crit_menu_tip']='យកបំពង់ ម៉ាស៊ីនបូម និងវ៉ាល់នីមួយៗចេញពីបណ្ដាញម្ដងមួយៗ ហើយរាយការណ៍ពីផលប៉ះពាល់លើប្រព័ន្ធ។';
$ec_lang['lpn_crit_title']='ភាពសំខាន់៖ ការវិភាគ';
$ec_lang['lpn_crit_intro']='ធាតុនីមួយៗត្រូវបានយកចេញពីបណ្ដាញម្ដងមួយៗ ហើយបណ្ដាញត្រូវបានដោះស្រាយនៅជំហានពេលវេលាដែលកំពុងបង្ហាញលើអេក្រង់ ក្នុងសេណារីយ៉ូសកម្ម។ គ្មានអ្វីក្នុងគម្រោងត្រូវបានផ្លាស់ប្ដូរទេ៖ ការដំណើរការទាំងមូលធ្វើលើច្បាប់ចម្លង។\n\nពេលគម្រោងមានការក្លែងធ្វើរយៈពេលបន្តបន្ទាប់ ជំហានរាយការណ៍ដែលបានសាកល្បង អាចត្រូវបានកំណត់ទៅ ការដំណើរការទាំងមូល។ បន្ទាប់មកការដាច់ទឹកនីមួយៗត្រូវបានក្លែងធ្វើលើការដំណើរការពេញលេញ ហើយតារាងរាយការណ៍សម្ពាធទាបបំផុត និងជំហានរាយការណ៍ដែលវាកើតឡើង ម៉ោងដែលថ្នាំងណាមួយនៅក្រោមសម្ពាធទាបបំផុតដែលអនុញ្ញាត ជំហានរាយការណ៍ដែលធុងទឹករីងជាលើកដំបូង និងតម្រូវការមិនបានបម្រើធំបំផុតលើការដំណើរការ។ សម្ពាធទាបបំផុតត្រូវបានអានតែមុនពេលធុងទឹករីងប៉ុណ្ណោះ។';
$ec_lang['lpn_crit_scope']='តំណត្រូវកាត់ផ្ដាច់';
$ec_lang['lpn_crit_scope_tip']='បំពង់ ម៉ាស៊ីនបូម និងវ៉ាល់ទាំងអស់ ឬតែអ្វីដែលបានជ្រើសរើសលើផែនទី។ សូមជ្រើសយកសំណុំមុននឹងអ្នកដំណើរការ។';
$ec_lang['lpn_crit_scope_all']='តំណទាំងអស់';
$ec_lang['lpn_crit_scope_selected']='តំណដែលបានជ្រើសរើស';
$ec_lang['lpn_crit_minpressure']='សម្ពាធទាបបំផុតដែលអនុញ្ញាត';
$ec_lang['lpn_crit_minpressure_tip']='នេះជាលេខដូចគ្នានឹងប្រអប់ សម្ពាធទាបបំផុតរបស់ប្រព័ន្ធដែលអនុញ្ញាត នៃ លំហូរពន្លត់អគ្គីភ័យ៖ ការវិភាគ។ ការប្ដូរវានៅទីនេះប្ដូរវានៅទីនោះដែរ។';
$ec_lang['lpn_crit_col_asset']='ធាតុ';
$ec_lang['lpn_crit_col_unserved']='តម្រូវការមិនបានបម្រើ';
$ec_lang['lpn_crit_col_cutoff']='ថ្នាំងដែលត្រូវផ្ដាច់';
$ec_lang['lpn_crit_col_below']='ថ្នាំងក្រោមអប្បបរមា';
$ec_lang['lpn_crit_summary']='ធាតុដែលធ្វើឲ្យតម្រូវការមិនបានបម្រើ ថ្នាំងគ្មានការផ្គត់ផ្គង់ ឬថ្នាំងមួយធ្លាក់ក្រោម {pressure} ({n} ក្នុងចំណោម {total})។';
$ec_lang['lpn_crit_baseline_below']='ថ្នាំងដែលនៅក្រោមវារួចហើយ ពេលមិនមានអ្វីខូច៖ {n}។ ពួកវាមិនត្រូវបានរាប់ទេ។';
$ec_lang['lpn_crit_working']='កំពុងដំណើរការ៖ ធាតុ {done} ក្នុងចំណោម {total}។';
$ec_lang['lpn_crit_stopped']='បានបញ្ឈប់បន្ទាប់ពីធាតុ {done} ក្នុងចំណោម {total}។ លទ្ធផលខាងក្រោមគឺអ្វីដែលបានបញ្ចប់រួចហើយ។';
$ec_lang['lpn_crit_no_selection']='គ្មានតំណណាមួយត្រូវបានជ្រើសរើសទេ។ សូមជ្រើសរើសតំណ ឬជ្រើសរើស តំណទាំងអស់។';
$ec_lang['lpn_crit_no_links']='គម្រោងនេះមិនទាន់មានតំណទេ ដូច្នេះគ្មានអ្វីត្រូវកាត់ផ្ដាច់ឡើយ។';
$ec_lang['lpn_crit_busy']='ការវិភាគមួយទៀតកំពុងដំណើរការ។ សូមបញ្ឈប់វា ឬរង់ចាំឲ្យវាចប់។';
$ec_lang['lpn_crit_skipped']='ធាតុដែលបានជ្រើសរើស {n} មិនមែនជាតំណទេ ដូច្នេះមិនបានកាត់ផ្ដាច់ទេ។';
$ec_lang['lpn_crit_stale']='គំនូរបានផ្លាស់ប្ដូរ ដូច្នេះលទ្ធផលនៃការវិភាគភាពសំខាន់ត្រូវបានសម្អាត។ សូមដំណើរការម្ដងទៀត។';
$ec_lang['lpn_crit_skipdead']='រំលងចុងបំពង់តន់';
$ec_lang['lpn_crit_skipdead_tip']='តំណចុងបំពង់តន់ គឺតំណដែលការយកវាចេញផ្ដាច់ថ្នាំងដែលអាចទៅដល់បានតែតាមរយៈវា ដោយគ្មានអាងស្តុក ឬធុងទឹកនៅពីក្រោយ។ ការបាត់បង់របស់វាគឺអ្វីៗទាំងអស់នៅពីក្រោយវា ដូច្នេះវាមិនត្រូវបានដោះស្រាយទេ។ សេចក្ដីសង្ខេបប្រាប់ថាមានប៉ុន្មានត្រូវបានរំលង។';
$ec_lang['lpn_crit_skipped_dead']='តំណចុងបំពង់តន់ដែលបានរំលង៖ {n}។ នីមួយៗផ្ដាច់អ្វីៗទាំងអស់នៅពីក្រោយវា។';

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
$ec_lang['lpn_ds_menu']='ការធ្វើមាត្រដ្ឋានតម្រូវការ…';
$ec_lang['lpn_ds_menu_tip']='គុណតម្រូវការលើច្បាប់ចម្លងនៃបណ្ដាញ ហើយមើលសម្ពាធ និងល្បឿន ឬរកមាត្រដ្ឋានតម្រូវការធំបំផុតដែលប្រព័ន្ធអាចទទួលបាន។';
$ec_lang['lpn_ds_title']='តម្រូវការ៖ ការធ្វើមាត្រដ្ឋាន';
$ec_lang['lpn_ds_intro']='ចុចប៊ូតុង ដំណើរការ ដើម្បីគុណតម្រូវការនៅថ្នាំងដែលបានជ្រើសរើស ដោយមាត្រដ្ឋានតម្រូវការ ហើយមើលសម្ពាធ និងល្បឿន។\n\nចុចប៊ូតុង រក ដើម្បីរកមាត្រដ្ឋានតម្រូវការធំបំផុត ដល់ {step} ជិតបំផុត ដែលថ្នាំងទាំងនេះទាំងអស់រក្សាសម្ពាធទាបបំផុតដែលអនុញ្ញាតយ៉ាងតិច។ វារកពី 0 ដល់ {max}។\n\nទាំងពីរធ្វើការលើច្បាប់ចម្លងនៃបណ្ដាញ ដែលដោះស្រាយនៅជំហានពេលវេលាដែលនៅលើអេក្រង់ក្នុងសេណារីយ៉ូសកម្ម ដូច្នេះគ្មានអ្វីក្នុងគម្រោងរបស់អ្នកត្រូវបានផ្លាស់ប្ដូរទេ។ តាមលំនាំដើម មានតែជំហានពេលវេលានៅលើអេក្រង់ប៉ុណ្ណោះដែលត្រូវបានធ្វើមាត្រដ្ឋាន ហើយកម្រិត និងស្ថានភាពត្រូវបានយកពីវា។ ពេលគម្រោងមានការក្លែងធ្វើរយៈពេលបន្តបន្ទាប់ សូមកំណត់ ជំហានរាយការណ៍ដែលបានសាកល្បង ទៅ ការដំណើរការទាំងមូល ដើម្បីធ្វើមាត្រដ្ឋានតម្រូវការលើការដំណើរការទាំងមូល៖ គ្រប់ជំហានរាយការណ៍ត្រូវបានវិនិច្ឆ័យ ធុងទឹកដែលរីងធ្វើឲ្យមាត្រដ្ឋានមិនជាប់ ហើយចម្លើយដាក់ឈ្មោះជំហានរាយការណ៍កំណត់។';
$ec_lang['lpn_ds_scope']='ថ្នាំងដែលត្រូវធ្វើមាត្រដ្ឋាន';
$ec_lang['lpn_ds_head_scale']='ធ្វើមាត្រដ្ឋានតម្រូវការ';
$ec_lang['lpn_ds_multiplier']='មាត្រដ្ឋានតម្រូវការ';
$ec_lang['lpn_ds_multiplier_tip']='កត្តាដែលតម្រូវការនីមួយៗត្រូវបានគុណ។ 1.5 គឺការកើនឡើង 50%។ វាអនុវត្តបន្ថែមលើកត្តាគុណតម្រូវការនៃសេណារីយ៉ូសកម្ម ដែលមាននៅក្នុងតម្រូវការរួចហើយ ហើយវាមិនត្រូវបានរក្សាទុកក្នុងគម្រោងទេ។';
$ec_lang['lpn_ds_head_search']='តើប្រព័ន្ធអាចទទួលបានមាត្រដ្ឋានតម្រូវការប៉ុន្មាន?';
$ec_lang['lpn_ds_head_search_selected']='តើថ្នាំងទាំងនេះអាចទទួលបានមាត្រដ្ឋានតម្រូវការប៉ុន្មាន?';
$ec_lang['lpn_ds_outside_below']='នៅមាត្រដ្ឋានតម្រូវការ {m} ថ្នាំងដែលមិនបានជ្រើសរើសហើយទាបជាង {pressure}៖ {n} ({ids})។ ពួកវាមិនកំណត់ចម្លើយនេះទេ។';
$ec_lang['lpn_ds_holds_max']='✓ ថ្នាំងគ្រប់មួយរក្សា {pressure} រហូតដល់មាត្រដ្ឋានតម្រូវការ {max} ដែលជាកំពូលនៃការស្វែងរក។';
$ec_lang['lpn_ds_below_zero']='⚠ យ៉ាងតិចមានថ្នាំងមួយទាបជាង {pressure} ទោះបីតម្រូវការដែលបានធ្វើមាត្រដ្ឋានស្មើសូន្យក៏ដោយ។';
$ec_lang['lpn_ds_found']='✓ ថ្នាំងគ្រប់មួយដែលបានពិនិត្យរក្សា {pressure} យ៉ាងតិច រហូតដល់មាត្រដ្ឋានតម្រូវការ {m}។';
$ec_lang['lpn_ds_found_below']='⚠ តម្រូវការដូចដែលបានបញ្ចូល (មាត្រដ្ឋានតម្រូវការ 1) ទុកថ្នាំងយ៉ាងតិចមួយនៅក្រោម {pressure}។ មាត្រដ្ឋានតម្រូវការធំបំផុតដែលរក្សាគ្រប់ថ្នាំងនៅ {pressure} ឬលើសគឺ {m}។';
$ec_lang['lpn_ds_search_stopped']='ការស្វែងរកត្រូវបានបញ្ឈប់មុនពេលវារកឃើញចម្លើយ។';
$ec_lang['lpn_ds_lowest_at']='នៅមាត្រដ្ឋានតម្រូវការ {m} សម្ពាធទាបបំផុតគឺ {pressure} នៅថ្នាំង {id}។';
$ec_lang['lpn_ds_nosolve_at']='នៅមាត្រដ្ឋានតម្រូវការ {m} បណ្ដាញមិនបានផ្ដល់ចម្លើយទេ។ {reason}';
$ec_lang['lpn_ds_scale_ok']='✓ នៅមាត្រដ្ឋានតម្រូវការ {m} ថ្នាំងគ្រប់មួយរក្សា {pressure}។';
$ec_lang['lpn_ds_scale_below']='⚠ នៅមាត្រដ្ឋានតម្រូវការ {m} ថ្នាំងទាបជាង {pressure}៖ {n}។';
$ec_lang['lpn_ds_scaled_selected']='ថ្នាំងដែលបានធ្វើមាត្រដ្ឋាន និងពិនិត្យ៖ {n}។';
$ec_lang['lpn_ds_head_lowest']='សម្ពាធទាបបំផុត';
$ec_lang['lpn_ds_head_velocity']='ល្បឿនខ្ពស់បំផុត';
$ec_lang['lpn_ds_col_link']='តំណ';
$ec_lang['lpn_ds_col_scaled']='ធ្វើមាត្រដ្ឋាន';
$ec_lang['lpn_ds_col_scaled_tip']='ជាមួយតម្រូវការដែលគុណដោយមាត្រដ្ឋានតម្រូវការ។';
$ec_lang['lpn_ds_col_unscaled']='មិនធ្វើមាត្រដ្ឋាន';
$ec_lang['lpn_ds_col_unscaled_tip']='ជាមួយតម្រូវការដូចនៅក្នុងសេណារីយ៉ូសកម្មនៅជំហានពេលវេលានេះ ដែលជាតម្លៃដូចគ្នាដែលផែនទីបង្ហាញ។';
$ec_lang['lpn_ds_no_junctions']='គម្រោងនេះមិនទាន់មានថ្នាំងទេ ដូច្នេះគ្មានតម្រូវការត្រូវធ្វើមាត្រដ្ឋានទេ។';
$ec_lang['lpn_ds_skipped']='ធាតុដែលបានជ្រើសរើសដែលមិនមែនជាថ្នាំង ទុកដូចដើម៖ {n}។';
$ec_lang['lpn_ds_bad_multiplier']='បញ្ចូលមាត្រដ្ឋានតម្រូវការសូន្យ ឬច្រើនជាងនេះ ដូចជា 1.5។';
$ec_lang['lpn_ds_stale']='គំនូរបានផ្លាស់ប្ដូរ ដូច្នេះលទ្ធផលនៃការធ្វើមាត្រដ្ឋានតម្រូវការត្រូវបានសម្អាត។ សូមដំណើរការវាម្ដងទៀត។';
$ec_lang['lpn_analyze_at_time']='ជំហានពេលវេលា៖ {time}។';
$ec_lang['lpn_analyze_time_moved']='⚠ នេះត្រូវបានគណនានៅ {time} ហើយនាឡិកាឥឡូវនៅ {now}។ សូមដំណើរការវាម្ដងទៀតសម្រាប់ជំហានពេលវេលាដែលនៅលើអេក្រង់។';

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
$ec_lang['lpn_file_import_survey']='ចំណុចសំណង់…';
$ec_lang['lpn_file_import_survey_tip']='អានបញ្ជីចំណុចស្ទង់ពីឯកសារអត្ថបទ ហើយបង្កើតថ្នាំងមួយនៅចំណុចនីមួយៗ ដោយយកការកំណត់ធាតុថ្មីសម្រាប់អ្វីៗដែលឯកសារមិនបានចែង។ គ្មានបំពង់ត្រូវបានគូរទេ លុះត្រាតែអ្នកធីក អានការពិពណ៌នាជាលេខកូដវាល ហើយរាល់ជួរដេកដែលរំលងត្រូវបានរាយការណ៍។ កូអរដោនេត្រូវបានអានក្នុងប្រព័ន្ធកូអរដោនេដែលគម្រោងនេះប្រើរួចហើយ មិនថាគម្រោងមានតម្រៀបភូមិសាស្ត្រ ឬអត់ក៏ដោយ។';
// GeoJSON import of Shapes (Task 779). Only points, lines and polygons come in, as Shapes; the
// network is imported from an EPANET file. Every feature not imported is named in the report.
$ec_lang['lpn_file_import_shapes']='ឯកសារ GeoJSON…';
$ec_lang['lpn_file_import_shapes_tip']='អានចំណុច បន្ទាត់ និងពហុកោណនៃឯកសារ GeoJSON ចូលក្នុងគម្រោងនេះជារូបគូរ។ ធាតុបណ្ដាញក្នុងឯកសារមិនត្រូវបាននាំចូលទេ សូមនាំចូលបណ្ដាញដោយ ឯកសារ, នាំចូល, បណ្ដាញ, ឯកសារ EPANET ឬ ឯកសារ, នាំចូល, បណ្ដាញ, ឯកសារ GeoJSON។ គម្រោងត្រូវតែមានទីតាំងលើផែនដី ឬចែងប្រព័ន្ធកូអរដោនេ។';
$ec_lang['lpn_file_import_gjnet']='ឯកសារ GeoJSON…';
$ec_lang['lpn_file_import_gjnet_tip']='បើកឯកសារ GeoJSON ជាគម្រោងថ្មី។ ចំណុចត្រូវបាននាំចូលជាថ្នាំង អាងស្តុក ឬធុងទឹក ហើយបន្ទាត់ជាបំពង់។ ឯកសារដែលបាននាំចេញពីទំព័រនេះត្រូវបានអានដូចដែលបានសរសេរ សម្រាប់ឯកសារផ្សេងទៀត មួយជំហានភ្ជាប់វាលរបស់វាទៅលក្ខណៈសម្បត្តិ និងខ្នាត។';
$ec_lang['lpn_gjnet_refuse_crs']='{file} ចែងប្រព័ន្ធកូអរដោនេ {crs}។ ទីតាំង GeoJSON គឺជាទទឹង និងបណ្ដោយ WGS 84 (RFC 7946) ហើយទំព័រនេះមិនបំប្លែងឯកសារ GeoJSON ពីប្រព័ន្ធផ្សេងទេ។ នាំចេញស្រទាប់ពី GIS ក្នុង EPSG:4326 (WGS 84) ហើយបន្ទាប់មកនាំចូលឯកសារនោះ។';
$ec_lang['lpn_gjnet_refuse_empty']='{file} មិនមានចំណុច ឬបន្ទាត់ទេ។';
$ec_lang['lpn_gjnet_target_node_type']='ប្រភេទថ្នាំង';
$ec_lang['lpn_gjnet_target_custom']='លក្ខណៈសម្បត្តិផ្ទាល់ខ្លួន';
$ec_lang['lpn_gjnet_target_skip']='កុំនាំចូល';
$ec_lang['lpn_gjnet_points_heading']='វាលចំណុច (ថ្នាំង អាងស្តុក និងធុងទឹក)';
$ec_lang['lpn_gjnet_lines_heading']='វាលបន្ទាត់ (បំពង់)';
$ec_lang['lpn_gjnet_no_fields']='លក្ខណៈពិសេសទាំងនេះគ្មានវាលគុណលក្ខណៈទេ។';
$ec_lang['lpn_gjnet_col_field']='វាល';
$ec_lang['lpn_gjnet_col_example']='ឧទាហរណ៍';
$ec_lang['lpn_gjnet_col_fills']='បំពេញ';
$ec_lang['lpn_gjnet_col_unit']='ខ្នាត';
$ec_lang['lpn_gjnet_beta']='បេតា៖ ស្នើសុំមតិយោបល់';
$ec_lang['lpn_gjnet_beta_tip']='ការនាំចូលនេះត្រូវបានសាកល្បងលើឯកសារពីកម្មវិធី GIS តិចតួច។ ដើម្បីរាយការណ៍បញ្ហា ឬស្នើការផ្លាស់ប្ដូរ សូមចុច {button} លើទំព័រ ហើយពិពណ៌នាអំពីឯកសារ។';
$ec_lang['lpn_gjnet_intro']='បានរកឃើញចំណុច {points} និងបន្ទាត់ {lines}។ ចំណុចត្រូវបាននាំចូលជាថ្នាំង អាងស្តុក ឬធុងទឹក ហើយបន្ទាត់ជាបំពង់។ ជ្រើសរើសលក្ខណៈសម្បត្តិដែលវាលនីមួយៗបំពេញ និងខ្នាតនៃលេខនីមួយៗ។';
$ec_lang['lpn_gjnet_other']='លក្ខណៈពិសេស {n} មិនមែនជាចំណុច ឬបន្ទាត់ទេ ហើយនឹងមិនត្រូវបាននាំចូលទេ របាយការណ៍រាយពួកវា។';
$ec_lang['lpn_gjnet_tolerance']='ភាពអត់ធ្មត់ក្នុងការភ្ជាប់ (m)';
$ec_lang['lpn_gjnet_tolerance_tip']='ចុងបន្ទាត់ក្នុងចម្ងាយនេះពីចំណុចមួយ ឬពីចុងបន្ទាត់ផ្សេង ត្រូវបានភ្ជាប់ទៅវា។ ចុងបន្ទាត់ដែលឆ្ងាយជាងនេះពីគ្រប់ចំណុចទទួលបានថ្នាំងថ្មី។';
$ec_lang['lpn_gjnet_working']='កំពុងនាំចូល {file}…';
$ec_lang['lpn_gjnet_title']='នាំចូលបណ្ដាញ GeoJSON៖ {file}';
$ec_lang['lpn_gjnet_report_lead']='ការផ្លាស់ប្ដូរនីមួយៗដែលបានធ្វើអំឡុងពេលនាំចូល និងលក្ខណៈពិសេសនីមួយៗដែលមិនបាននាំចូល ត្រូវបានរាយខាងក្រោមជាមួយមូលហេតុ៖';
$ec_lang['lpn_gjnet_and_more']='និងច្រើនទៀត {n}';
$ec_lang['lpn_gjnet_note_crs']='ឯកសារចែងប្រព័ន្ធកូអរដោនេ {crs} ដែលជាទទឹង និងបណ្ដោយ WGS 84 គឺជាប្រព័ន្ធដែល RFC 7946 តម្រូវ។ ទីតាំងត្រូវបានអានដូចដែលបានចែង។';
$ec_lang['lpn_gjnet_note_crs_nad83']='ឯកសារចែង NAD83 (EPSG:4269)។ ទីតាំងរបស់វាត្រូវបានអានជា WGS 84 ដែលដាក់ពួកវាក្នុងរង្វង់ប្រហែល 1 ទៅ 2 m ពីកន្លែងដែល NAD83 ដាក់។';
$ec_lang['lpn_gjnet_note_skip_geometry']='មិនបាននាំចូល៖ លក្ខណៈពិសេសនេះមិនមែនជាចំណុច ឬបន្ទាត់ទេ។';
$ec_lang['lpn_gjnet_note_skip_kind']='មិនបាននាំចូល៖ លក្ខណៈពិសេសនេះមិនចែង node_type ឬ link_type ទេ។';
$ec_lang['lpn_gjnet_note_skip_position']='មិនបាននាំចូល៖ ទីតាំងមិនមែនជាអក្ខាភាព និងបណ្ដោយត្រឹមត្រូវទេ។';
$ec_lang['lpn_gjnet_note_skip_id']='មិនបាននាំចូល៖ ឈ្មោះមិនមែនជាលេខសម្គាល់ត្រឹមត្រូវទេ ឬធាតុផ្សេងប្រភេទដូចគ្នាមានវា។';
$ec_lang['lpn_gjnet_note_skip_no_node']='មិនបាននាំចូល៖ ថ្នាំងចាប់ផ្ដើម ឬចុងដែលបានដាក់ឈ្មោះមិនស្ថិតក្នុងឯកសារទេ។';
$ec_lang['lpn_gjnet_note_skip_loop']='មិនបាននាំចូល៖ ចុងទាំងពីរនៃបន្ទាត់ភ្ជាប់ទៅថ្នាំងតែមួយ។';
$ec_lang['lpn_gjnet_note_id_new']='លក្ខណៈពិសេសទាំងនេះមិនចែងលេខសម្គាល់ត្រឹមត្រូវទេ ហើយត្រូវបានផ្ដល់លេខសម្គាល់ដែលបង្ហាញក្នុងវង់ក្រចក។';
$ec_lang['lpn_gjnet_note_id_dup']='លេខសម្គាល់ទាំងនេះត្រូវបានចែងដោយលក្ខណៈពិសេសច្រើនជាងមួយនៃប្រភេទដូចគ្នា។ លក្ខណៈពិសេសនីមួយៗនៅពេលក្រោយត្រូវបានផ្ដល់លេខសម្គាល់ដែលបង្ហាញក្នុងវង់ក្រចក។';
$ec_lang['lpn_gjnet_note_unmapped_id_point']='គ្មានវាលណាត្រូវបានជ្រើសរើសសម្រាប់លេខសម្គាល់ចំណុចទេ ដូច្នេះថ្នាំងនីមួយៗដែលបាននាំចូលពីចំណុចត្រូវបានផ្ដល់លេខសម្គាល់។';
$ec_lang['lpn_gjnet_note_unmapped_id_line']='គ្មានវាលណាត្រូវបានជ្រើសរើសសម្រាប់លេខសម្គាល់បន្ទាត់ទេ ដូច្នេះបំពង់នីមួយៗត្រូវបានផ្ដល់លេខសម្គាល់។';
$ec_lang['lpn_gjnet_note_skip_short']='មិនបាននាំចូល៖ បន្ទាត់ត្រូវការទីតាំងយ៉ាងតិចពីរ។';
$ec_lang['lpn_gjnet_note_elev_taken']='ថ្នាំងទាំងនេះមិនចែងកម្ពស់ទេ។ នីមួយៗត្រូវបានផ្ដល់កម្ពស់នៃថ្នាំងដែលបង្ហាញក្នុងវង់ក្រចក៖ សម្រាប់ថ្នាំងដែលបានបន្ថែមនៅចុងបន្ទាត់ ថ្នាំងនៅចុងម្ខាងទៀតនៃបំពង់របស់វា បើមិនដូច្នោះទេ ថ្នាំងជិតបំផុតដែលចែងវា។';
$ec_lang['lpn_gjnet_note_default_elev_added']='ថ្នាំងទាំងនេះត្រូវបានបន្ថែមនៅចុងបន្ទាត់ ហើយមានកម្ពស់លំនាំដើម {value} ពីព្រោះគ្មានថ្នាំងណាក្នុងឯកសារចែងកម្ពស់ទេ។';
$ec_lang['lpn_gjnet_note_demand_kept']='អាងស្តុក ឬធុងទឹកគ្មានតម្រូវការទេ ដូច្នេះតម្រូវការដែលបានចែងលើថ្នាំងទាំងនេះត្រូវបានរក្សាជាលក្ខណៈសម្បត្តិផ្ទាល់ខ្លួន {key}។';
$ec_lang['lpn_gjnet_note_parts']='បន្ទាត់ពហុផ្នែកទាំងនេះមានផ្នែកដែលមិនបានភ្ជាប់ ហើយត្រូវបាននាំចូលជាបំពង់មួយសម្រាប់ផ្នែកនីមួយៗ។';
$ec_lang['lpn_gjnet_note_parts_points']='លក្ខណៈពិសេសពហុចំណុចទាំងនេះត្រូវបាននាំចូលជាថ្នាំងមួយសម្រាប់ចំណុចនីមួយៗ។';
$ec_lang['lpn_gjnet_note_junction_added']='ថ្នាំងទាំងនេះត្រូវបានបន្ថែមកន្លែងដែលចុងបន្ទាត់មិនស្ថិតក្នុង {tol} នៃចំណុចមួយ។ នីមួយៗមានតម្រូវការមូលដ្ឋានលំនាំដើម។';
$ec_lang['lpn_gjnet_note_end_moved']='បំពង់ទាំងនេះមានចុងមួយក្នុង {tol} នៃចំណុចមួយ ឬចុងបន្ទាត់ផ្សេង ប៉ុន្តែមិនស្ថិតលើវាទេ។ ចុងត្រូវបានភ្ជាប់ទៅវា ចម្ងាយធំបំផុតគឺ {dist}។';
$ec_lang['lpn_gjnet_note_end_on_pipe']='ចុងបន្ទាត់ទាំងនេះស្ថិតលើបំពង់ដែលបង្ហាញក្នុងវង់ក្រចក ប៉ុន្តែមិនមែននៅចុងរបស់វាទេ ហើយមិនត្រូវបានភ្ជាប់ទៅវាទេ។';
$ec_lang['lpn_gjnet_note_z']='ចំណុចទាំងនេះចែងកូអរដោនេទីបី ដែលមិនត្រូវបាននាំចូល។';
$ec_lang['lpn_gjnet_note_default_elev']='ថ្នាំងទាំងនេះមិនចែងកម្ពស់ទេ ហើយមានកម្ពស់លំនាំដើម {value}។';
$ec_lang['lpn_gjnet_note_unmapped_elev']='គ្មានវាលណាត្រូវបានជ្រើសរើសសម្រាប់កម្ពស់ទេ ដូច្នេះថ្នាំងនីមួយៗមានកម្ពស់លំនាំដើម {value} ហើយប្រវែងស្វ័យប្រវត្តិមិនរួមបញ្ចូលភាពខុសគ្នានៃកម្ពស់ទេ។';
$ec_lang['lpn_gjnet_note_default_demand']='ថ្នាំងទាំងនេះមិនចែងតម្រូវការមូលដ្ឋានទេ ហើយមានតម្រូវការមូលដ្ឋានលំនាំដើម {value}។';
$ec_lang['lpn_gjnet_note_unmapped_demand']='គ្មានវាលណាត្រូវបានជ្រើសរើសសម្រាប់តម្រូវការមូលដ្ឋានទេ ដូច្នេះថ្នាំងនីមួយៗមានតម្រូវការមូលដ្ឋានលំនាំដើម {value}។';
$ec_lang['lpn_gjnet_note_default_diameter']='បំពង់ទាំងនេះមិនចែងអង្កត់ផ្ចិតទេ ហើយមានអង្កត់ផ្ចិតលំនាំដើម {value}។';
$ec_lang['lpn_gjnet_note_unmapped_diameter']='គ្មានវាលណាត្រូវបានជ្រើសរើសសម្រាប់អង្កត់ផ្ចិតទេ ដូច្នេះបំពង់នីមួយៗមានអង្កត់ផ្ចិតលំនាំដើម {value}។';
$ec_lang['lpn_gjnet_note_default_roughness']='បំពង់ទាំងនេះមិនចែងភាពរដិបរដុបទេ ហើយមានភាពរដិបរដុបលំនាំដើម {value}។';
$ec_lang['lpn_gjnet_note_unmapped_roughness']='គ្មានវាលណាត្រូវបានជ្រើសរើសសម្រាប់ភាពរដិបរដុបទេ ដូច្នេះបំពង់នីមួយៗមានភាពរដិបរដុបលំនាំដើម {value}។';
$ec_lang['lpn_gjnet_note_default_k']='បំពង់ទាំងនេះមិនចែងមេគុណការបាត់បង់មូលដ្ឋានទេ ដូច្នេះនីមួយៗមាន 0 ដូចក្នុងឯកសារ EPANET ដែលមិនចែង។';
$ec_lang['lpn_gjnet_note_unmapped_k']='គ្មានវាលណាត្រូវបានជ្រើសរើសសម្រាប់មេគុណការបាត់បង់មូលដ្ឋានទេ ដូច្នេះបំពង់នីមួយៗមាន 0 ដូចក្នុងឯកសារ EPANET ដែលមិនចែង។';
$ec_lang['lpn_gjnet_note_default_tank']='ធុងទឹកទាំងនេះមានជម្រៅទឹក និងអង្កត់ផ្ចិតធុងទឹកលំនាំដើម។';
$ec_lang['lpn_gjnet_note_length_auto']='បំពង់ទាំងនេះមិនចែងប្រវែងទេ។ ប្រវែងនីមួយៗត្រូវបានគណនាពីបន្ទាត់ (ស្វ័យប្រវត្តិ)។';
$ec_lang['lpn_gjnet_note_unmapped_length']='គ្មានវាលណាត្រូវបានជ្រើសរើសសម្រាប់ប្រវែងទេ ដូច្នេះប្រវែងបំពង់នីមួយៗត្រូវបានគណនាពីបន្ទាត់ (ស្វ័យប្រវត្តិ)។';
$ec_lang['lpn_gjnet_note_value_unread']='តម្លៃទាំងនេះមិនមែនជាលេខ ឬមិនត្រូវបានទទួលស្គាល់ ហើយមិនត្រូវបានប្រើទេ។';
$ec_lang['lpn_gjnet_note_field_skipped']='វាលទាំងនេះមិនត្រូវបាននាំចូលទេ ដូចដែលបានជ្រើសរើស។';
$ec_lang['lpn_gjnet_note_field_custom']='វាលទាំងនេះត្រូវបាននាំចូលជាលក្ខណៈសម្បត្តិផ្ទាល់ខ្លួន។';
$ec_lang['lpn_gjnet_note_results']='លទ្ធផលក្នុងឯកសារមិនត្រូវបាននាំចូលទេ។ ដំណើរការ គណនាពួកវាម្ដងទៀត។';
$ec_lang['lpn_gjnet_note_demand_rows']='ថ្នាំងទាំងនេះមានជួរដេកតម្រូវការច្រើនជាងមួយ។ ឯកសារ GeoJSON មានតែជួរដំបូងប៉ុណ្ណោះ ដែលត្រូវបាននាំចូល។';
$ec_lang['lpn_gjnet_note_pipe_type']='បំពង់ទាំងនេះចែងប្រភេទបំពង់ដែលបង្ហាញក្នុងវង់ក្រចក ដែលឯកសារ GeoJSON មិនមាននិយមន័យរបស់វា។ ប្រភេទបំពង់មិនត្រូវបាននាំចូលទេ ប៉ុន្តែអង្កត់ផ្ចិត និងភាពរដិបរដុបដែលចែងក្នុងឯកសារត្រូវបាននាំចូល។';
$ec_lang['lpn_gjnet_note_pattern_conflict']='លំនាំទាំងនេះត្រូវបានចែងដោយមានកត្តាគុណខុសគ្នាលើលក្ខណៈពិសេសខុសគ្នា។ លំនាំទីមួយត្រូវបានប្រើ។';
$ec_lang['lpn_gjnet_note_end_off_node']='បន្ទាត់នៃតំណនីមួយៗទាំងនេះមិនចាប់ផ្ដើម ឬបញ្ចប់នៅថ្នាំងរបស់វាទេ។ ទីតាំងថ្នាំងត្រូវបានប្រើ។';
$ec_lang['lpn_gjnet_note_not_held']='ឯកសារ GeoJSON មិនមានច្បាប់ត្រួតពិនិត្យ ក្បួន ការកំណត់ពេលវេលា អត្ថបទ ជម្រើស EPANET ឬបណ្ណាល័យប្រភេទបំពង់ គ្រឿងបំពង់ និងខ្សែកោងប្រសិទ្ធភាពទេ ដូច្នេះគ្មានអ្វីក្នុងចំណោមទាំងនេះត្រូវបាននាំចូលទេ។';
$ec_lang['lpn_geojson_import_done']='រូបគូរ {n} ត្រូវបាននាំចូលពី {file}។';
$ec_lang['lpn_geojson_import_done_one']='រូបគូរមួយត្រូវបាននាំចូលពី {file}។';
$ec_lang['lpn_geojson_import_renamed']='ឈ្មោះលក្ខណៈពិសេស {n} មិនអាចប្រើជាលេខសម្គាល់រូបគូរបានទេ។ រូបគូរនីមួយៗត្រូវបានផ្ដល់លេខសម្គាល់ផ្សេង ហើយរក្សាឈ្មោះលក្ខណៈពិសេសរបស់វា៖ {list}។';
$ec_lang['lpn_geojson_import_renamed_one']='ឈ្មោះលក្ខណៈពិសេសមួយមិនអាចប្រើជាលេខសម្គាល់រូបគូរបានទេ។ រូបគូរត្រូវបានផ្ដល់លេខសម្គាល់ផ្សេង ហើយរក្សាឈ្មោះលក្ខណៈពិសេសរបស់វា៖ {list}។';
$ec_lang['lpn_geojson_import_skipped']='លក្ខណៈពិសេស {n} មិនត្រូវបាននាំចូលទេ៖ {list}។';
$ec_lang['lpn_geojson_import_skipped_one']='លក្ខណៈពិសេសមួយមិនត្រូវបាននាំចូលទេ៖ {list}។';
$ec_lang['lpn_geojson_import_why_network']='ធាតុបណ្ដាញ';
$ec_lang['lpn_geojson_import_why_geometry']='មិនមែនជាចំណុច បន្ទាត់ ឬពហុកោណ';
$ec_lang['lpn_geojson_import_why_position']='ទីតាំងមិនមែនជាទទឹង និងបណ្ដោយត្រឹមត្រូវ';
$ec_lang['lpn_geojson_import_holes']='រន្ធពហុកោណ {n} មិនត្រូវបាននាំចូលទេ។ រូបគូរមួយមានព្រំដែនតែមួយ។';
$ec_lang['lpn_geojson_import_holes_one']='រន្ធពហុកោណមួយមិនត្រូវបាននាំចូលទេ។ រូបគូរមួយមានព្រំដែនតែមួយ។';
$ec_lang['lpn_geojson_import_parts']='លក្ខណៈពិសេសច្រើនផ្នែក {n} ត្រូវបាននាំចូលជារូបគូរមួយសម្រាប់ផ្នែកនីមួយៗ។';
$ec_lang['lpn_geojson_import_parts_one']='លក្ខណៈពិសេសច្រើនផ្នែកមួយត្រូវបាននាំចូលជារូបគូរមួយសម្រាប់ផ្នែកនីមួយៗ។';
$ec_lang['lpn_geojson_import_local']='ទីតាំង GeoJSON ជាទទឹង និងបណ្ដោយ ហើយគម្រោងនេះគ្មានទីតាំងលើផែនដីដែលអាចបម្លែងទៅបានទេ។ ដាក់តម្រៀបភូមិសាស្ត្រវាជាមុនសិនដោយ ផែនទី, ផែនទីពិភពលោក, ភ្ជាប់ រួចនាំចូលម្ដងទៀត។';
$ec_lang['lpn_geojson_import_unreadable']='{file} មិនមែនជាឯកសារ GeoJSON ទេ៖ {detail}';
$ec_lang['lpn_file_import_dxf']='ឯកសារ DXF…';
$ec_lang['lpn_file_import_dxf_tip']='អានចំណុច បន្ទាត់ និងខ្សែពហុបន្ទាត់នៃឯកសារ ASCII DXF ចូលគម្រោងនេះជារូបគូរ ដោយរក្សាឈ្មោះស្រទាប់នីមួយៗជាលក្ខណៈសម្បត្តិ។ អង្គភាពផ្សេងទៀតត្រូវបានរាប់ និងរាយ មិនត្រូវបាននាំចូលទេ។ កូអរដោនេត្រូវបានអានជា X និង Y នៃគម្រោងនេះ ដោយគ្មានការបម្លែង។';
$ec_lang['lpn_file_import_shp']='Shapefile…';
$ec_lang['lpn_file_import_shp_tip']='អានចំណុច បន្ទាត់ និងពហុកោណនៃ ESRI shapefile ចូលគម្រោងនេះជារូបគូរ ដោយរក្សាជួរឈរគុណលក្ខណៈជាលក្ខណៈសម្បត្តិ។ ជ្រើសរើស .zip ឬ .shp រួមជាមួយ .shx, .dbf និង .prj របស់វា (សង្កត់ Ctrl ឬ Shift ដើម្បីជ្រើសរើសច្រើន)។ កូអរដោនេក្នុងប្រព័ន្ធកូអរដោនេផ្សេងពីគម្រោងត្រូវបានបម្លែង ហើយសេចក្តីជូនដំណឹងចែងអំពីរឿងនេះ។';
$ec_lang['lpn_dxf_import_skipped']='អង្គភាព {n} មិនត្រូវបាននាំចូលទេ៖ {list}។';
$ec_lang['lpn_dxf_import_skipped_one']='អង្គភាពមួយមិនត្រូវបាននាំចូលទេ៖ {list}។';
$ec_lang['lpn_dxf_import_inblocks']='ក្នុងនិយមន័យប្លុក';
$ec_lang['lpn_dxf_import_bulge']='ខ្សែពហុបន្ទាត់ {n} មានចម្រៀកធ្នូ ដែលត្រូវបាននាំចូលជាចម្រៀកត្រង់រវាងកំពូលរបស់វា។';
$ec_lang['lpn_dxf_import_bulge_one']='ខ្សែពហុបន្ទាត់មួយមានចម្រៀកធ្នូ ដែលត្រូវបាននាំចូលជាចម្រៀកត្រង់រវាងកំពូលរបស់វា។';
$ec_lang['lpn_dxf_import_units']='គំនូរចែងឯកតារបស់វាជា {theirs} ហើយគម្រោងនេះប្រើ {ours}។ លេខមិនត្រូវបានផ្លាស់ប្ដូរទេ។';
$ec_lang['lpn_dxf_import_refuse_geo']='គំនូរ DXF ជាប្លង់រាបស្មើ ហើយគម្រោងនេះនៅក្នុងទទឹង និងបណ្ដោយ ដូច្នេះកូអរដោនេនៃ {file} គ្មានទីតាំងក្នុងវាទេ។ ប្រើ បម្លែងជា… ដើម្បីចម្លងគម្រោងទៅក្នុងប្រព័ន្ធកូអរដោនេ រួចនាំចូលម្ដងទៀត។';
$ec_lang['lpn_dxf_import_unreadable']='{file} មិនមែនជាឯកសារ ASCII DXF ទេ។';
$ec_lang['lpn_dxf_import_binary']='{file} ជា DXF គោលពីរ។ រក្សាទុកវាពីកម្មវិធី CAD របស់អ្នកជា ASCII DXF រួចនាំចូលម្ដងទៀត។';
$ec_lang['lpn_shapes_import_frame']='កូអរដោនេត្រូវបានអានជា {frame} ដោយគ្មានការបម្លែង។';
$ec_lang['lpn_shapes_frame_xy']='X និង Y នៃគម្រោងនេះ';
$ec_lang['lpn_shapes_frame_latlon']='ទទឹង និងបណ្ដោយ';
$ec_lang['lpn_shp_import_skipped']='កំណត់ត្រា {n} មិនត្រូវបាននាំចូលទេ ព្រោះប្រភេទរូបរាងរបស់វាមិនត្រូវបានអាន៖ {list}។';
$ec_lang['lpn_shp_import_skipped_one']='កំណត់ត្រាមួយមិនត្រូវបាននាំចូលទេ ព្រោះប្រភេទរូបរាងរបស់វាមិនត្រូវបានអាន៖ {list}។';
$ec_lang['lpn_shp_import_attrs']='ជួរឈរគុណលក្ខណៈដែលរក្សាជាលក្ខណៈសម្បត្តិនៃរូបគូរនីមួយៗ៖ {list}។';
$ec_lang['lpn_shp_import_noprj']='គ្មានឯកសារ .prj ទេ ដូច្នេះកូអរដោនេត្រូវបានអានជា {frame} ដោយគ្មានការបម្លែង។';
$ec_lang['lpn_shp_import_prj_same']='.prj ចែង {crs} ជាប្រព័ន្ធកូអរដោនេនៃគម្រោងនេះ ដូច្នេះកូអរដោនេមិនត្រូវបានផ្លាស់ប្ដូរទេ។';
$ec_lang['lpn_shp_import_converted']='កូអរដោនេជាទទឹង និងបណ្ដោយ។ ពួកវាត្រូវបានបម្លែងទៅ {crs} ដោយការបំលែងដែលផែនទីប្រើ។';
$ec_lang['lpn_shp_import_prj_other']='.prj ចែង {theirs}។ គម្រោងនេះមិនចែងប្រព័ន្ធកូអរដោនេទេ ដូច្នេះកូអរដោនេត្រូវបានអានជា {frame} ដោយគ្មានការបម្លែង។';
$ec_lang['lpn_shp_import_refuse_local']='{file} នៅក្នុងទទឹង និងបណ្ដោយ ហើយគម្រោងនេះគ្មានទីតាំងលើផែនដីដែលអាចបម្លែងទៅបានទេ។ ដាក់តម្រៀបភូមិសាស្ត្រវាជាមុនសិនដោយ ផែនទី, ផែនទីពិភពលោក, ភ្ជាប់ រួចនាំចូលម្ដងទៀត។';
$ec_lang['lpn_shp_import_refuse_crs']='{file} ចែង {theirs} ហើយគម្រោងនេះនៅក្នុង {ours}។ គ្មានអ្វីត្រូវបាននាំចូល ហើយគ្មានអ្វីត្រូវបានបម្លែងទេ។';
$ec_lang['lpn_shp_import_refuse_range']='{file} គ្មានឯកសារ .prj ហើយកូអរដោនេរបស់វាមិនមែនជាទទឹង និងបណ្ដោយទេ ដូច្នេះមិនអាចដាក់ក្នុងគម្រោងនេះបានទេ។';
$ec_lang['lpn_shp_import_noshp']='{file} មិនមានឯកសារ .shp ទេ។ ជ្រើសរើស .zip របស់ shapefile ឬ .shp រួមជាមួយ .shx, .dbf និង .prj របស់វា (សង្កត់ Ctrl ឬ Shift ដើម្បីជ្រើសរើសច្រើន)។';
$ec_lang['lpn_shp_import_manyshp']='{file} មាន shapefile ច្រើនជាងមួយ។ នាំចូលម្ដងមួយៗ។';
$ec_lang['lpn_shp_import_unreadable']='{file} មិនមែនជា shapefile ដែលទំព័រនេះអានបានទេ៖ {detail}';
$ec_lang['lpn_shp_import_pick_hint']='shapefile មានច្រើនឯកសារ។ ជ្រើសរើស .shp រួមជាមួយ .shx, .dbf និង .prj របស់វា (សង្កត់ Ctrl ឬ Shift ដើម្បីជ្រើសរើសច្រើន) ឬជ្រើសរើស .zip។';
$ec_lang['lpn_shp_import_webmerc_ask']='{file} គ្មានឯកសារ .prj ហើយលេខរបស់វាមិនមែនជាទទឹង និងបណ្ដោយទេ ប៉ុន្តែសមនឹងម៉ែត្រ Web Mercator (EPSG:3857) ជាប្រព័ន្ធដែល QGIS និងផែនទីវេបប្រើ។ នាំចូលពួកវាជា EPSG:3857 ហើយបម្លែងទៅគម្រោងនេះឬទេ?';
$ec_lang['lpn_shp_import_webmerc_ok']='នាំចូលជា EPSG:3857';
$ec_lang['lpn_shp_import_webmerc_far_ask']='{file} ចែង {theirs} ហើយនៅពេលអានក្នុងប្រព័ន្ធនោះ កូអរដោនេរបស់វាធ្លាក់ឆ្ងាយ {km} km ពីគម្រោងនេះ។ នៅពេលអានជាម៉ែត្រ Web Mercator (EPSG:3857) ជាប្រព័ន្ធដែល QGIS និងផែនទីវេបប្រើ ពួកវាធ្លាក់នៅកន្លែងដែលគម្រោងនេះនៅ។ នាំចូលពួកវាជា EPSG:3857 ហើយបម្លែងទៅគម្រោងនេះឬទេ?';
$ec_lang['lpn_shp_import_reprojected']='កូអរដោនេត្រូវបានបម្លែងពី {theirs} ទៅ {ours}។';
$ec_lang['lpn_shp_import_unplaced']='កំណត់ត្រា {n} មានកូអរដោនេដែលគម្រោងនេះមិនអាចដាក់បាន ដូចជាទទឹងហួសដែនកំណត់នៃផែនទី។ លេខកំណត់ត្រា៖ {list}។';
$ec_lang['lpn_shp_import_unplaced_one']='កំណត់ត្រាមួយមានកូអរដោនេដែលគម្រោងនេះមិនអាចដាក់បាន ដូចជាទទឹងហួសដែនកំណត់នៃផែនទី។ លេខកំណត់ត្រា៖ {list}។';
$ec_lang['lpn_shapes_import_none']='គ្មានអ្វីត្រូវបាននាំចូលពី {file} ទេ។';
$ec_lang['lpn_shp_import_convert_hint']='ប្រើ បម្លែងជា… ដើម្បីចម្លងគម្រោងទៅក្នុង {theirs} រួចនាំចូលម្ដងទៀត។';
$ec_lang['lpn_shp_import_damaged']='{file} ខូច ឬត្រូវបានកាត់ខ្លី ដូច្នេះគ្មានអ្វីត្រូវបាននាំចូលទេ។';
$ec_lang['lpn_shp_import_deleted']='កំណត់ត្រា {n} ដែលសម្គាល់ថាបានលុបក្នុង .dbf មិនត្រូវបាននាំចូលទេ។';
$ec_lang['lpn_shp_import_deleted_one']='កំណត់ត្រាមួយដែលសម្គាល់ថាបានលុបក្នុង .dbf មិនត្រូវបាននាំចូលទេ។';
$ec_lang['lpn_dxf_import_paperspace']='ក្នុងលំហក្រដាស';
$ec_lang['lpn_shapes_import_more']='និងច្រើនទៀត {n}';
$ec_lang['lpn_survey_read_error']='ឯកសារនោះមិនអាចអានពីថាសរបស់អ្នកបានទេ។';
$ec_lang['lpn_survey_cancelled']='គ្មានអ្វីត្រូវបានបង្កើត ហើយគ្មានអ្វីត្រូវបានផ្លាស់ប្ដូរទេ។';
// What the project calls its two axes, for a sentence js/lpn-survey.js writes about a column. The
// page's own axisNames() answers this for a project that is open; these two are the fallback for a
// reading done before there is one, and they are the surveyor's own words rather than the map's.
// A column in a file that states no names of its own. Counted from 1, the way a spreadsheet does.
$ec_lang['lpn_survey_err_empty']='ឯកសារនោះគ្មានអ្វីនៅក្នុងវាទេ។';
$ec_lang['lpn_survey_err_unreadable']='ឯកសារនោះមិនអាចអានជាបញ្ជីចំណុចស្ទង់បានទេ។';
$ec_lang['lpn_survey_err_ambiguous_coord']='ជួរឈរច្រើនជាងមួយនៅក្នុងឯកសារនោះអាចជា {axis} ({detail}) ហើយទំព័រនេះនឹងមិនជ្រើសរើសរវាងពួកវាទេ។ ទុកមួយក្នុងចំណោមពួកវាឲ្យមានឈ្មោះថា {axis} រួចសាកល្បងម្ដងទៀត។';
$ec_lang['lpn_survey_err_no_points']='គ្មានជួរដេកណាមួយសោះនៃឯកសារនោះអាចអានជាចំណុចស្ទង់បានទេ។ ជួរដេកដែលបានអាន៖ {detail}';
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
$ec_lang['lpn_survey_format_label']='ទ្រង់ទ្រាយឯកសារ៖';
$ec_lang['lpn_survey_format_internal']='បានបញ្ជាក់ខាងក្នុង';
$ec_lang['lpn_survey_create']='បង្កើតថ្នាំង';
// Which of the two answered for THIS file, said out loud, so the reader can see that a header beat
// the chooser rather than taking it on trust.
$ec_lang['lpn_survey_note_header_unread']='បន្ទាត់ដំបូងត្រូវបានរំលង៖ វាមិនប្រាប់ឈ្មោះជួរឈរណាមួយដែលទំព័រនេះស្គាល់ទេ។';
$ec_lang['lpn_survey_type_label']='ប្រភេទថ្នាំង៖';
$ec_lang['lpn_survey_confirm_junction']='រកឃើញថ្នាំង {n}។ បន្តទេ?';
$ec_lang['lpn_survey_confirm_reservoir']='រកឃើញអាងស្តុក {n}។ បន្តទេ?';
$ec_lang['lpn_survey_confirm_tank']='រកឃើញធុងទឹក {n}។ បន្តទេ?';
$ec_lang['lpn_survey_report_junction']='បាននាំចូលថ្នាំង {n} ក្នុងនោះ {m} មានកម្ពស់។';
$ec_lang['lpn_survey_report_reservoir']='បាននាំចូលអាងស្តុក {n} ក្នុងនោះ {m} មានកម្ពស់។';
$ec_lang['lpn_survey_report_tank']='បាននាំចូលធុងទឹក {n} ក្នុងនោះ {m} មានកម្ពស់។';
$ec_lang['lpn_survey_report_clean']='ចំណុចទាំងអស់ក្នុងឯកសារត្រូវបាននាំចូលដោយគ្មានការផ្លាស់ប្ដូរ។';
$ec_lang['lpn_survey_report_notes']='កំហុស និងចំណាំនៃការនាំចូល៖';
$ec_lang['lpn_survey_sev_error']='កំហុស';
$ec_lang['lpn_survey_sev_warning']='ការព្រមាន';
$ec_lang['lpn_survey_note_line']='បន្ទាត់ {line}៖ {sev}៖ {code}៖ {text}';
$ec_lang['lpn_survey_note_row_short']='ជួរឈរតិចពេកសម្រាប់ទ្រង់ទ្រាយឯកសារខាងលើ។';
$ec_lang['lpn_survey_note_coord_missing']='ក្រឡា {axis} ទទេ។';
$ec_lang['lpn_survey_note_bad_coord']='{axis} មិនអានជាលេខទេ។';
$ec_lang['lpn_survey_note_coord_range']='{axis} នៅក្រៅដែនកំណត់ដែលគម្រោងនេះអនុញ្ញាត។';
$ec_lang['lpn_survey_note_bad_elev']='កម្ពស់មិនមែនជាលេខ។ បាននាំចូលដោយគ្មានកម្ពស់។';
$ec_lang['lpn_survey_note_ambiguous_elev']='ជួរឈរច្រើនជាងមួយអាចជាកម្ពស់ ដូច្នេះគ្មានមួយណាត្រូវបានអានទេ។';
$ec_lang['lpn_survey_note_blank_rows']='បន្ទាត់ទទេត្រូវបានរំលង៖ {detail}។';
$ec_lang['lpn_survey_note_id_duplicate']='ឈ្មោះត្រូវបានប្រើពីមុននៅក្នុងឯកសារនេះរួចហើយ ឈ្មោះថ្មីមួយត្រូវបានផ្ដល់ជូន។';
$ec_lang['lpn_survey_note_id_taken']='ឈ្មោះមាននៅក្នុងគម្រោងរួចហើយ ឈ្មោះថ្មីមួយត្រូវបានផ្ដល់ជូន។';
$ec_lang['lpn_survey_note_id_invalid']='ឈ្មោះនេះមិនអាចប្រើនៅទីនេះបានទេ ឈ្មោះថ្មីមួយត្រូវបានផ្ដល់ជូន។';
// Field codes (Task 771): the Description read as Carlson-style codes. See dev/survey-codes.md.
$ec_lang['lpn_survey_codes_toggle']='អានការពិពណ៌នាជាលេខកូដវាល';
$ec_lang['lpn_survey_codes_tip']='អានពាក្យទីមួយនៃការពិពណ៌នានីមួយៗជាលេខកូដពីតារាង។ ចំណុចដែលមានលេខកូដបន្ទាត់ដូចគ្នាភ្ជាប់គ្នាជាបំពង់មួយតាមលំដាប់ឯកសារ ហើយ WL1 និង WL2 ជាបន្ទាត់ដាច់ដោយឡែក។ +0 ចាប់ផ្ដើមបន្ទាត់ -0 បញ្ចប់មួយ ហើយ CLO បិទមួយ។ JPN បន្ទាប់ដោយឈ្មោះចំណុចភ្ជាប់ទៅចំណុចនោះ (Carlson) ហើយ Civil 3D សរសេរវាជា CPN។';
$ec_lang['lpn_survey_codes_col_code']='លេខកូដ';
$ec_lang['lpn_survey_codes_col_type']='ប្រភេទធាតុ';
$ec_lang['lpn_survey_codes_add']='បន្ថែមលេខកូដ';
$ec_lang['lpn_survey_codes_remove']='ដកលេខកូដចេញ';
$ec_lang['lpn_survey_confirm_coded']='រកឃើញថ្នាំង {j} អាងស្តុក {r} ធុងទឹក {t} និងបំពង់ {p}។ បន្តឬ?';
$ec_lang['lpn_survey_report_coded']='បាននាំចូលថ្នាំង {j} អាងស្តុក {r} ធុងទឹក {t} និងបំពង់ {p} ក្នុងចំណោមថ្នាំងទាំងនោះ {m} មានកម្ពស់។';
$ec_lang['lpn_survey_note_code_unknown']='លេខកូដមិនមានក្នុងតារាងលេខកូដទេ ត្រូវបាននាំចូលជាប្រភេទថ្នាំងដែលបានជ្រើសរើសខាងលើ។';
$ec_lang['lpn_survey_note_code_two_nodes']='មានលេខកូដថ្នាំងច្រើនជាងមួយ ត្រូវបានប្រើលេខកូដទីមួយ។';
$ec_lang['lpn_survey_note_code_unread']='មិនមែនគ្រប់ពាក្យជាលេខកូដដែលទំព័រនេះអានទេ ត្រូវបានរក្សាទុកក្នុងការពិពណ៌នា។';
$ec_lang['lpn_survey_note_vertex_text']='មិនមែនគ្រប់ពាក្យជាលេខកូដដែលទំព័រនេះអានទេ ហើយចំណុចកំណត់មិនរក្សាការពិពណ៌នាទេ។';
$ec_lang['lpn_survey_note_join_missing']='JPN ឬ CPN ដាក់ឈ្មោះចំណុចដែលមិនមាននៅក្នុងឯកសារ ឬគម្រោងនេះ គ្មានបំពង់ត្រូវបានគូរសម្រាប់វាទេ។';
$ec_lang['lpn_survey_note_join_no_line']='JPN ឬ CPN លើចំណុចដែលគ្មានលេខកូដបន្ទាត់ គ្មានបំពង់ត្រូវបានគូរសម្រាប់វាទេ។';
$ec_lang['lpn_survey_note_pipe_one_node']='បន្ទាត់នេះត្រឡប់ទៅថ្នាំងដដែលដោយគ្មានថ្នាំងផ្សេងនៅចន្លោះ គ្មានបំពង់ត្រូវបានគូរសម្រាប់វាទេ។';
$ec_lang['lpn_survey_note_line_one_point']='ចំណុចតែមួយគត់លើបន្ទាត់របស់វា គ្មានបំពង់ត្រូវបានគូរពីវាទេ។';
$ec_lang['lpn_survey_note_vertices']='ចំណុចដែលបានក្លាយជាចំណុចកំណត់នៃបំពង់៖ {detail}។ ចំណុចកំណត់មិនរក្សាឈ្មោះ កម្ពស់ ឬការពិពណ៌នាទេ។';
$ec_lang['lpn_survey_note_no_desc']='លេខកូដវាលត្រូវបានបើក ប៉ុន្តែឯកសារនេះគ្មានជួរឈរការពិពណ៌នា ដូច្នេះគ្មានលេខកូដត្រូវបានអានទេ។';
$ec_lang['lpn_survey_note_ring_junction']='ចំណុចនេះបានក្លាយជាថ្នាំង ដើម្បីឲ្យរង្វង់អាចបិទបាន។';
$ec_lang['lpn_survey_note_pipe_zero_length']='ចំណុចនេះនៅកន្លែងដូចគ្នានឹងថ្នាំងមុនវា ដូច្នេះបំពង់រវាងពួកវាគ្មានប្រវែងទេ។';
$ec_lang['lpn_survey_note_node_on_pipe']='ចំណុចនេះស្ថិតនៅពិតលើបំពង់ដែលវាមិនបានភ្ជាប់ទៅ។ ប្រសិនបើពួកវាតភ្ជាប់គ្នា សូមបន្ថែម JPN ដើម្បីបញ្ជាក់។';
$ec_lang['lpn_settings_demand_model']='គំរូតម្រូវការ';
$ec_lang['lpn_settings_demand_model_tip']='ជ្រើសរើសរបៀបដែលថ្នាំងទទួលលំហូរ។ ផ្អែកលើតម្រូវការ (DDA) ផ្ដល់តម្រូវការគ្រប់មួយពេញលេញ មិនថាសម្ពាធប៉ុន្មានទេ។ ផ្អែកលើសម្ពាធ (PDA) ផ្ដល់តិចជាងតម្រូវការ នៅកន្លែងដែលសម្ពាធទាបជាងសម្ពាធដែលត្រូវការ ហើយមានតែឧបករណ៍ដោះស្រាយ EPANET ប៉ុណ្ណោះដែលគណនាវា។';
$ec_lang['lpn_settings_demand_model_dda']='ផ្អែកលើតម្រូវការ';
$ec_lang['lpn_settings_demand_model_pda']='ផ្អែកលើសម្ពាធ';
$ec_lang['lpn_settings_min_pressure']='សម្ពាធអប្បបរមា';
$ec_lang['lpn_settings_min_pressure_tip']='បញ្ចូលសម្ពាធដែលត្រឹម ឬក្រោមនោះ ថ្នាំងមិនទទួលលំហូរទេ។ ប្រើខ្នាតសម្ពាធរបស់គម្រោងនេះ។';
$ec_lang['lpn_settings_req_pressure']='សម្ពាធដែលត្រូវការ';
$ec_lang['lpn_settings_req_pressure_tip']='បញ្ចូលសម្ពាធដែលត្រឹម ឬលើសនោះ ថ្នាំងទទួលតម្រូវការពេញលេញរបស់វា។ វាត្រូវតែធំជាងសម្ពាធអប្បបរមា។ ប្រើខ្នាតសម្ពាធរបស់គម្រោងនេះ។ ទុកឲ្យទទេដើម្បីប្រើលំនាំដើមរបស់ EPANET ដែលជា psi សម្រាប់ខ្នាតលំហូរអាមេរិក និងម៉ែត្រសម្រាប់ផ្សេងទៀត។';
$ec_lang['lpn_settings_pressure_exponent']='និទស្សន្តសម្ពាធ';
$ec_lang['lpn_settings_pressure_exponent_tip']='បញ្ចូលនិទស្សន្តនៃខ្សែកោងដែលឡើងពីគ្មានលំហូរនៅសម្ពាធអប្បបរមា ទៅតម្រូវការពេញលេញនៅសម្ពាធដែលត្រូវការ។';
$ec_lang['lpn_result_delivered_demand']='តម្រូវការដែលបានផ្ដល់';
$ec_lang['lpn_result_delivered_demand_tip']='លំហូរដែលថ្នាំងនេះទទួលបានពិតប្រាកដក្រោមគំរូតម្រូវការផ្អែកលើសម្ពាធ។ វាតិចជាងតម្រូវការ នៅពេលសម្ពាធទាបជាងសម្ពាធដែលត្រូវការ។';
$ec_lang['lpn_result_demand_deficit']='កង្វះតម្រូវការ';
$ec_lang['lpn_result_demand_deficit_tip']='តម្រូវការនៅថ្នាំងនេះដែលមិនត្រូវបានផ្ដល់ ព្រោះសម្ពាធទាបជាងសម្ពាធដែលត្រូវការ។';
$ec_lang['lpn_pda_deficit_note']='ថ្នាំងដែលទទួលតិចជាងតម្រូវការរបស់ពួកវា៖ {n}។';
$ec_lang['lpn_diag_pda_pressures']='សម្ពាធដែលត្រូវការត្រូវតែធំជាងសម្ពាធអប្បបរមា។ សូមប្ដូរមួយក្នុងចំណោមពួកវានៅក្នុង ការកំណត់។';
$ec_lang['lpn_inp_drop_pressure_unit']='ឯកសារនេះបញ្ជាក់ខ្នាតសម្ពាធក្រៅពីខ្នាតដែលទំព័រនេះអានសម្រាប់ខ្នាតលំហូររបស់វា ដែលជា psi សម្រាប់ខ្នាតអាមេរិក និងម៉ែត្រសម្រាប់ផ្សេងទៀត។ សម្ពាធទាំងអស់ក្នុងឯកសារត្រូវបានអានតាមរបៀបនោះ ដូច្នេះសូមពិនិត្យការកំណត់វ៉ាល់ ឧបករណ៍ចំណោចទឹក និងដែនកំណត់ផ្អែកលើសម្ពាធដែលវាមាន។ បន្ទាត់នេះត្រូវបានរក្សាទុក ហើយត្រូវបានសរសេរត្រឡប់វិញ។';

// Map > Screenshot (Tom, 2026-10-05): a snipping tool that re-draws the dragged map area larger than its screen size (3x unless the Screenshot box says otherwise).
$ec_lang['lpn_screenshot_menu']='រូបថតអេក្រង់';
$ec_lang['lpn_screenshot_tip']='ថតរូបភាពនៃតំបន់ផែនទីដែលអ្នកអូស ដោយច្បាស់ជាងអេក្រង់។ គូសចំណាំលើវា រួចចម្លងវាទៅក្នុងរបាយការណ៍ដោយប៊ូតុង ចម្លង។ ចុចដោយមិនអូសដើម្បីថតផែនទីទាំងមូល។';
$ec_lang['lpn_screenshot_hint']='អូសចតុកោណកែងលើផែនទី ឬចុចសម្រាប់ផែនទីទាំងមូល។ Esc បោះបង់។';
$ec_lang['lpn_screenshot_copied']='រូបថតអេក្រង់ត្រូវបានចម្លង។';
$ec_lang['lpn_screenshot_saved']='ក្ដារតម្បៀតខ្ទាស់មិនមាននៅទីនេះទេ ដូច្នេះរូបថតអេក្រង់ត្រូវបានទាញយកជាឯកសារ PNG។';
$ec_lang['lpn_screenshot_no_basemap']='មិនអាចបញ្ចូលផែនទីផ្លូវ ឬរូបភាពផ្កាយរណបបានទេ។';
$ec_lang['lpn_screenshot_failed']='មិនអាចបង្កើតរូបថតអេក្រង់បានទេ។';
$ec_lang['lpn_snip_hint_free']='អូសជុំវិញតំបន់ដើម្បីកាត់យក ឬចុចសម្រាប់ផែនទីទាំងមូល។ Esc បោះបង់។';
$ec_lang['lpn_snip_tip_rect']='កាត់យកចតុកោណកែង (S)';
$ec_lang['lpn_snip_tip_free']='កាត់យករាងសេរី (S)';
$ec_lang['lpn_snip_tip_mode']='រាងកាត់យក';
$ec_lang['lpn_snip_tip_map']='រូបថតអេក្រង់នៃផែនទីទាំងមូល';
$ec_lang['lpn_snip_tip_pen']='ប៊ិច';
$ec_lang['lpn_snip_tip_eraser']='ជ័រលុប៖ ចុចលើខ្សែដើម្បីដកវាចេញ (E)';
$ec_lang['lpn_snip_tip_undo']='ត្រឡប់ក្រោយ (Ctrl+Z)';
$ec_lang['lpn_snip_tip_redo']='ធ្វើឡើងវិញ (Ctrl+Y)';
$ec_lang['lpn_snip_tip_copy']='ចម្លង (Ctrl+C)';
$ec_lang['lpn_screenshot_scale_tip']='ទំហំរូបភាពជាច្រើនដងនៃតំបន់នៅលើអេក្រង់។ ធំជាងច្បាស់ជាង ហើយធ្វើឲ្យឯកសារធំជាង។';
$ec_lang['lpn_prop_label_unit']='{label} ({unit})';
$ec_lang['lpn_prop_label_symbol_unit']='{label}, {symbol} ({unit})';
$ec_lang['lpn_prop_label_symbol']='{label}, {symbol}';
$ec_lang['lpn_guide_page_open']='បើកកម្មវិធី';
$ec_lang['lpn_guide_page_desc']='សៀវភៅណែនាំអ្នកប្រើ {name}៖ មួយទំព័រសម្រាប់មួយជំពូក ចាប់ពីផែនទី និងលក្ខណៈសម្បត្តិ រហូតដល់សេណារីយ៉ូ ការវិភាគលំហូរពន្លត់អគ្គីភ័យ និងការវិភាគភាពសំខាន់។';
$ec_lang['lpn_guide_page_what']='{name} ជាកម្មវិធីបណ្ដាញឥតគិតថ្លៃសម្រាប់ធ្វើគំរូបណ្ដាញចែកចាយទឹក ដែលជាផ្នែកបន្ថែមនៃ EPANET។';
$ec_lang['lpn_guide_page_missing']='គ្មានជំពូកបែបនេះទេ។ ជំពូកទាំងអស់ត្រូវបានរាយខាងក្រោម។';
$ec_lang['lpn_guide_text_demands_box']='រាយប្រភេទតម្រូវការរបស់ថ្នាំងដែលបានជ្រើសរើស មួយជួរសម្រាប់មួយប្រភេទ ជាមួយតម្រូវការមូលដ្ឋាន និងលំនាំតម្រូវការនៃគ្រប់ប្រភេទ។ ប៊ូតុងបូកបន្ថែមប្រភេទមួយ។ បើមានច្រើនជាងមួយប្រភេទ តម្រូវការមូលដ្ឋានក្នុង លក្ខណៈសម្បត្តិ ជាផលបូករបស់ពួកវា ហើយអានបានតែប៉ុណ្ណោះ។ អតិថិជនដែលប្រមូលផ្តុំនៅថ្នាំងត្រូវបានរាយជាមួយតម្រូវការរបស់ពួកគេ។ ក្នុងសេណារីយ៉ូ ការកែសម្រួលជាតម្លៃផ្ទាល់ខ្លួន ហើយ មូលដ្ឋាន មិនត្រូវបានផ្លាស់ប្ដូរទេ។';
$ec_lang['lpn_guide_scn_move_term']='ការផ្លាស់ទី ឬការបញ្ចូលគ្នារវាងសេណារីយ៉ូ';
$ec_lang['lpn_guide_scn_move_def']='<p>ដើម្បីផ្លាស់ទី ឬបញ្ចូលធាតុពីសេណារីយ៉ូមួយទៅមួយទៀត សូមបើក តារាង របស់ពួកវា ប្រើម៉ឺនុយបរិបទចុចខាងស្តាំ ដើម្បី <strong>បង្ហាញសេណារីយ៉ូ</strong> បន្ទាប់មកកំណត់ប៊ូតុងបិទបើក <strong>សកម្ម</strong> និង <strong>សម្អាតតម្លៃផ្ទាល់ខ្លួន</strong> តាមត្រូវការក្នុងសេណារីយ៉ូនីមួយៗ។</p>';
$ec_lang['lpn_guide_cmp_byasset_def']='<p>ខាងក្រោមតារាង <strong>លទ្ធផលតាមធាតុ</strong> រាយមួយជួរដេកសម្រាប់មួយធាតុនៃប្រភេទដែលបានជ្រើសរើសក្នុង <strong>ប្រភេទធាតុ</strong> ដោយមានមួយជួរឈរសម្រាប់លទ្ធផលដែលបានធីកនីមួយៗក្នុងសេណារីយ៉ូនីមួយៗ ឧទាហរណ៍សម្ពាធនៅគ្រប់ថ្នាំងក្នុង មូលដ្ឋាន, Max day និង Peak hour។ សេណារីយ៉ូដែលមានរយៈពេលដំណើរការសរុបត្រូវបានអាននៅជំហានពេលវេលាលើអេក្រង់ ឬនៅជំហានពេលវេលាចុងក្រោយរបស់វា ប្រសិនបើការដំណើរការរបស់វាបញ្ចប់មុន ហើយចំណងជើងនីមួយៗបង្ហាញពេលវេលាដែលបានអាន។ សេណារីយ៉ូដែលមិនអាចដោះស្រាយបានរក្សាជួរឈរទទេ និងកំណត់ចំណាំដែលប្រាប់មូលហេតុ ហើយសេណារីយ៉ូដែលមិនបានបង្រួមត្រូវបានសម្គាល់ (មិនបានបង្រួម) ក្នុងចំណងជើងរបស់វា។ ចម្លង ដាក់តារាងលើក្ដារតម្បៀតខ្ទាស់ជាអត្ថបទបំបែកដោយថេប ដែលរួចរាល់សម្រាប់បិទភ្ជាប់ចូលសៀវភៅបញ្ជី។ <strong>ទាញយក CSV</strong> រក្សាទុកតារាងដូចគ្នាជាឯកសារ។ ទាំងពីរមានខ្នាតក្នុងចំណងជើង និងលេខពេញលេញ ដោយគ្មានការបង្គត់ដែលបង្ហាញក្នុងប្រអប់។ សញ្ញានៃលំហូរបង្ហាញតែទិសដៅដែលឧបករណ៍ដោះស្រាយសន្មតសម្រាប់បំពង់ប៉ុណ្ណោះ វាមានប្រយោជន៍នៅក្រៅឧបករណ៍ដោះស្រាយតែដើម្បីបង្ហាញក្នុងតារាងនេះថាតើលំហូរបានប្ដូរទិសរវាងសេណារីយ៉ូឬអត់។</p>';
$ec_lang['lpn_guide_ff_dur_def']='<p>ពេលគម្រោងមានការក្លែងធ្វើរយៈពេលបន្តបន្ទាប់ សូមជ្រើសរើស <strong>អគ្គីភ័យមួយសម្រាប់រយៈពេលដែលបានចែង</strong> ក្រោម <strong>ជំហានរាយការណ៍ដែលបានសាកល្បង</strong>។ បន្ទាប់មក <strong>លំហូរពន្លត់អគ្គីភ័យដែលត្រូវការ</strong> ត្រូវបានដកនៅថ្នាំងមួយដែលបានជ្រើសរើសលើផែនទី ចាប់ផ្ដើមនៅពេលវេលាក្នុង <strong>អគ្គីភ័យចាប់ផ្ដើមនៅ</strong> ហើយមានរយៈពេល <strong>រយៈពេលអគ្គីភ័យ</strong> ដែលទាំងពីរជាពហុគុណទាំងមូលនៃជំហានពេលវេលាលំនាំ។ ការក្លែងធ្វើទាំងមូលត្រូវបានដំណើរការលើច្បាប់ចម្លងនៃបណ្ដាញ ហើយប្រៀបធៀបជាមួយការក្លែងធ្វើដូចគ្នាដោយគ្មានអគ្គីភ័យ។ សេចក្ដីសង្ខេបចែងថាតើថ្នាំងរក្សា <strong>សម្ពាធសល់ត្រូវរក្សា</strong> ក្នុងអំឡុងអគ្គីភ័យឬអត់ សម្ពាធទាបបំផុតនៅកន្លែងណាក៏បាន ថាតើធុងទឹកណាមួយរីងឬអត់ និងថាតើប្រព័ន្ធងើបឡើងវិញក្រោយអគ្គីភ័យឬអត់។ តារាងមួយផ្ដល់កម្រិតទាបបំផុតរបស់ធុងទឹកនីមួយៗ ហើយតារាងមួយទៀតផ្ដល់សម្ពាធនៅថ្នាំងអគ្គីភ័យនៅគ្រប់ជំហានរាយការណ៍។</p>';
$ec_lang['lpn_ex_valves_title']='ប្រភេទវ៉ាល់ gpm (US)';
$ec_lang['lpn_ex_valves_desc']='អាងស្តុកនៅលើកំពូលភ្នំចិញ្ចឹមមជ្ឈមណ្ឌលមួយតាមរយៈ PBV ជាមួយ PRV, PSV, FCV, TCV និង GPV ចេញជាមែកពីវា នីមួយៗកំពុងគ្រប់គ្រងក្នុងបណ្ដាញដែលបានដោះស្រាយ។ ហ្គាឡុងក្នុងមួយនាទី ជាមួយហ្វីត និងអ៊ីញ។';
$ec_lang['lpn_ex_extension_si_title']='ផ្នែកបន្ថែម Johnson City L/s (SI)';
$ec_lang['lpn_ex_extension_si_desc']='គំរូនៃការពង្រីកបំពង់មេ ជាមួយសេណារីយ៉ូក្រិតតាមការធ្វើតេស្ត។ ប្រព័ន្ធដែលមានស្រាប់ត្រូវបានធ្វើគំរូជាអាងស្តុកមួយ និងម៉ាស៊ីនបូមមួយ ផ្អែកលើការធ្វើតេស្តលំហូរក្បាលទឹកពន្លត់អគ្គីភ័យ នៅ Johnson City រដ្ឋ Texas។ រង្វង់បំពង់មេថ្មីដែលមាន 300 mm និង 200 mm ត្រូវបានភ្ជាប់ចូលវា។ ថ្នាំងក្បាលទឹកពន្លត់អគ្គីភ័យមួយបញ្ជូន 95 L/s ជាមួយសម្ពាធសល់ 14 m។ លីត្រក្នុងមួយវិនាទី ជាមួយម៉ែត្រ និងមីលីម៉ែត្រ។';
$ec_lang['lpn_ex_extension_title']='ផ្នែកបន្ថែម Johnson City gpm (US)';
$ec_lang['lpn_ex_extension_desc']='គំរូនៃការពង្រីកបំពង់មេ ជាមួយសេណារីយ៉ូក្រិតតាមការធ្វើតេស្ត។ ប្រព័ន្ធដែលមានស្រាប់ត្រូវបានធ្វើគំរូជាអាងស្តុកមួយ និងម៉ាស៊ីនបូមមួយ ផ្អែកលើការធ្វើតេស្តលំហូរក្បាលទឹកពន្លត់អគ្គីភ័យ នៅ Johnson City រដ្ឋ Texas។ រង្វង់បំពង់មេថ្មីដែលមាន 12 inch និង 8 inch ត្រូវបានភ្ជាប់ចូលវា។ ថ្នាំងក្បាលទឹកពន្លត់អគ្គីភ័យមួយបញ្ជូន 1,500 gpm ជាមួយសម្ពាធសល់ 20 psi។ ហ្គាឡុងក្នុងមួយនាទី ជាមួយហ្វីត និងអ៊ីញ។';
$ec_lang['lpn_ex_well_si_title']='អណ្ដូង និងធុងទឹក Munday L/s (SI)';
$ec_lang['lpn_ex_well_si_desc']='អណ្ដូង ម៉ាស៊ីនបូម វ៉ាល់ទប់ទល់ត្រឡប់ រង្វង់ និងធុងទឹកលើកកម្ពស់ ជាមួយការក្លែងធ្វើរយៈពេលបន្តបន្ទាប់ 24 ម៉ោង និងសេណារីយ៉ូសម្រាប់ Max day និង Peak hour នៅ Munday រដ្ឋ Texas។ ថ្នាំងក្បាលទឹកពន្លត់អគ្គីភ័យមួយបញ្ជូន 32 L/s ជាមួយសម្ពាធសល់ 14 m។ លីត្រក្នុងមួយវិនាទី ជាមួយម៉ែត្រ និងមីលីម៉ែត្រ។';
$ec_lang['lpn_ex_well_title']='អណ្ដូង និងធុងទឹក Munday gpm (US)';
$ec_lang['lpn_ex_well_desc']='អណ្ដូង ម៉ាស៊ីនបូម វ៉ាល់ទប់ទល់ត្រឡប់ រង្វង់ និងធុងទឹកលើកកម្ពស់ ជាមួយការក្លែងធ្វើរយៈពេលបន្តបន្ទាប់ 24 ម៉ោង និងសេណារីយ៉ូសម្រាប់ Max day និង Peak hour នៅ Munday រដ្ឋ Texas។ ថ្នាំងក្បាលទឹកពន្លត់អគ្គីភ័យមួយបញ្ជូន 500 gpm ជាមួយសម្ពាធសល់ 20 psi។ ហ្គាឡុងក្នុងមួយនាទី ជាមួយហ្វីត និងអ៊ីញ។';
$ec_lang['lpn_result_status_cv']='CV';
$ec_lang['lpn_ovm_dot_clear_one']='ចុចដើម្បីសម្អាតតម្លៃផ្ទាល់ខ្លួននេះ។';
$ec_lang['lpn_ovm_dot_alt']='តម្លៃផ្ទាល់ខ្លួននេះត្រូវបានរក្សាទុកក្នុងជម្រើសជំនួស "{alternative}"។';
$ec_lang['lpn_ovm_dot_alt_shared']='តម្លៃផ្ទាល់ខ្លួននេះត្រូវបានរក្សាទុកក្នុងជម្រើសជំនួស "{alternative}" ដែល {list} ក៏ប្រើដែរ ដូច្នេះការសម្អាត ឬកែសម្រួលវាផ្លាស់ប្ដូរពួកវាផងដែរ។';
$ec_lang['lpn_ovm_dot_set_from']='ទទួលមរតកពី {name}។ ចុចដើម្បីធ្វើឲ្យវាជាតម្លៃផ្ទាល់ខ្លួនក្នុងសេណារីយ៉ូនេះ ដោយរក្សាតម្លៃដែលបានបង្ហាញ។';
$ec_lang['lpn_morph_vertex']='ចំណុចកំណត់';
$ec_lang['lpn_morph_vertex_base']='ថ្នាំងអាចត្រូវបានប្ដូរទៅជាចំណុចកំណត់បានតែក្នុង មូលដ្ឋាន ប៉ុណ្ណោះ ពីព្រោះចំណុចកំណត់នៃបំពង់ដូចគ្នាក្នុងគ្រប់សេណារីយ៉ូ។';
$ec_lang['lpn_morph_vertex_base_ask']='ថ្នាំងអាចត្រូវបានប្ដូរទៅជាចំណុចកំណត់បានតែក្នុង មូលដ្ឋាន ប៉ុណ្ណោះ ពីព្រោះចំណុចកំណត់នៃបំពង់ដូចគ្នាក្នុងគ្រប់សេណារីយ៉ូ។ ប្ដូរទៅ មូលដ្ឋាន ហើយប្ដូរប្រភេទឬ?';
$ec_lang['lpn_morph_vertex_switch']='ប្ដូរទៅ មូលដ្ឋាន ហើយប្ដូរប្រភេទ';
$ec_lang['lpn_morph_vertex_type']='{id} មិនត្រូវបានប្ដូរទៅជាចំណុចកំណត់ទេ៖ មានតែថ្នាំងប៉ុណ្ណោះដែលអាចក្លាយជាចំណុចកំណត់។';
$ec_lang['lpn_morph_vertex_links']='{id} មិនត្រូវបានប្ដូរទៅជាចំណុចកំណត់ទេ៖ វាភ្ជាប់បំពង់ {n} ហើយចំណុចកំណត់ជារបស់បំពង់តែមួយប៉ុណ្ណោះ ដូច្នេះថ្នាំងត្រូវតែភ្ជាប់បំពង់ពីរយ៉ាងពិតប្រាកដ។';
$ec_lang['lpn_morph_vertex_kind']='{id} មិនត្រូវបានប្ដូរទៅជាចំណុចកំណត់ទេ៖ ម៉ាស៊ីនបូម ឬវ៉ាល់ត្រូវបានភ្ជាប់នឹងវា ហើយចំណុចកំណត់ជារបស់បំពង់ប៉ុណ្ណោះ។';
$ec_lang['lpn_morph_vertex_loop']='{id} មិនត្រូវបានប្ដូរទៅជាចំណុចកំណត់ទេ៖ បំពង់ទាំងពីររបស់វាភ្ជាប់ទៅថ្នាំងផ្សេងទៀតតែមួយ ហើយបំពង់មួយមិនអាចចាប់ផ្ដើម និងបញ្ចប់នៅថ្នាំងតែមួយបានទេ។';
$ec_lang['lpn_morph_vertex_demand']='{id} មិនត្រូវបានប្ដូរទៅជាចំណុចកំណត់ទេ៖ វាមានតម្រូវការ ឬមេគុណឧបករណ៍ចំណោចទឹក ហើយចំណុចកំណត់គ្មានទេ។ សូមកំណត់ពួកវាទៅ 0 ជាមុនសិន។';
$ec_lang['lpn_morph_vertex_customers']='{id} មិនត្រូវបានប្ដូរទៅជាចំណុចកំណត់ទេ៖ អតិថិជនត្រូវបានភ្ជាប់នឹងវា ហើយចំណុចកំណត់គ្មានទេ។';
$ec_lang['lpn_morph_vertex_text']='{id} មិនត្រូវបានប្ដូរទៅជាចំណុចកំណត់ទេ៖ អត្ថបទមួយត្រូវបានភ្ជាប់នឹងវា។';
$ec_lang['lpn_morph_vertex_pipes']='{id} មិនត្រូវបានប្ដូរទៅជាចំណុចកំណត់ទេ៖ បំពង់ទាំងពីររបស់វាខុសគ្នាលើអង្កត់ផ្ចិត ឬភាពរដិបរដុប ហើយបំពង់មួយមិនអាចមានទាំងពីរបានទេ។';
$ec_lang['lpn_morph_vertex_own']='{id} មិនត្រូវបានប្ដូរទៅជាចំណុចកំណត់ទេ៖ វាមានកម្ពស់ ស្លាកសម្គាល់ ការពិពណ៌នា ឬទិន្នន័យផ្សេងទៀតផ្ទាល់ខ្លួន ហើយចំណុចកំណត់គ្មានទេ។ សូមសម្អាតទិន្នន័យនោះជាមុនសិន។';
$ec_lang['lpn_morph_vertex_clear_both']='សម្អាតកម្ពស់ {elev} និងតម្រូវការ {demands} លើ {id}?';
$ec_lang['lpn_morph_vertex_clear_elev']='សម្អាតកម្ពស់ {elev} លើ {id}?';
$ec_lang['lpn_morph_vertex_clear_demand']='សម្អាតតម្រូវការ {demands} លើ {id}?';
$ec_lang['lpn_morph_vertex_clear_quality']='សម្អាតគុណភាពដំបូង {quality} លើ {id}?';
$ec_lang['lpn_morph_vertex_clear_also']='គុណភាពដំបូង {quality} ក៏ត្រូវបានសម្អាតដែរ។';
$ec_lang['lpn_morph_vertex_done']='បានប្ដូរ {n} ទៅជាចំណុចកំណត់។ នៅចំណុចនីមួយៗ បំពង់ទាំងពីរឥឡូវនេះជាបំពង់តែមួយ ដែលរក្សាលេខសម្គាល់ និងតម្លៃរបស់បំពង់ទីមួយក្នុងចំណោមពួកវា។';
$ec_lang['lpn_calc_hint']='ពេល “គណនាឡើងវិញដោយស្វ័យប្រវត្តិ” បើក ពាក្យបញ្ជានេះមិនចាំបាច់ទេ។';
$ec_lang['lpn_calc_hint_mute']='កុំបង្ហាញម្ដងទៀត';
$ec_lang['lpn_replace_selected_only']='តែធាតុដែលបានជ្រើសរើសប៉ុណ្ណោះ';
$ec_lang['lpn_dxf_note_headloss']='រូបមន្តការបាត់បង់ក្បាលទឹក៖ {formula} ({code})។ ROUGHNESS គឺជាមេគុណភាពរដិបរដុបនៃរូបមន្តនោះ។';
$ec_lang['lpn_dxf_note_demand_multiplier']='កត្តាគុណតម្រូវការ៖ {n}។';
$ec_lang['lpn_dxf_sections_header']='ផ្នែក EPANET នៃបណ្ដាញនេះ៖ លំនាំ ច្បាប់ត្រួតពិនិត្យ ក្បួន ពេលវេលា ជម្រើស និងការកំណត់ផ្សេងទៀតដែលប្លុកមិនអាចផ្ទុកបាន។ EPANET++ អានអត្ថបទនេះត្រឡប់មកវិញ ពេល DXF ត្រូវបាននាំចូល។ អ្នកអាចផ្លាស់ទីអត្ថបទនេះ ឬបង្កក់ស្រទាប់របស់វា សូមរក្សាវាលើស្រទាប់ {layer}។';
$ec_lang['lpn_dxf_curve_points']='ចំណុចខ្សែកោងក្បាលទឹកម៉ាស៊ីនបូម (លំហូរ ក្បាលទឹក)';
$ec_lang['lpn_file_import_msx']='ឯកសារ EPANET-MSX…';
$ec_lang['lpn_file_import_msx_tip']='ភ្ជាប់ឯកសារ EPANET-MSX (.msx) ទៅគម្រោងនេះ ឬបង្ហាញឯកសារដែលបានភ្ជាប់រួចហើយ។ វាត្រូវបានរក្សាជាមួយគម្រោង សរសេរត្រឡប់មកវិញដោយមិនផ្លាស់ប្ដូរ និងដំណើរការដោយម៉ាស៊ីន EPANET-MSX ក្នុងការក្លែងធ្វើរយៈពេលបន្តបន្ទាប់។';
$ec_lang['lpn_file_export_item_msx']='ឯកសារ EPANET-MSX…';
$ec_lang['lpn_file_export_msx_tip']='ទាញយកឯកសារ EPANET-MSX ដែលបានភ្ជាប់ ដូចដែលវាត្រូវបាននាំចូលយ៉ាងពិតប្រាកដ។';
$ec_lang['lpn_msx_report_heading']='បានភ្ជាប់ {file}';
$ec_lang['lpn_msx_report_kept']='ឯកសារ EPANET-MSX នេះត្រូវបានរក្សាជាមួយគម្រោង ហើយសរសេរត្រឡប់មកវិញដោយមិនផ្លាស់ប្ដូរ ពេលឯកសារ EPANET-MSX ត្រូវបាននាំចេញ។ គុណភាពទឹកត្រូវបានកំណត់ទៅ ច្រើនប្រភេទសារធាតុ (EPANET-MSX) ក្រោម ការកំណត់, ការគណនា, គុណភាពទឹក ដូច្នេះការក្លែងធ្វើរយៈពេលបន្តបន្ទាប់ដំណើរការគ្រប់ប្រភេទសារធាតុក្នុងឯកសារ។';
$ec_lang['lpn_msx_report_species']='ប្រភេទសារធាតុក្នុងឯកសារ៖ {list}។';
$ec_lang['lpn_msx_report_no_species']='គ្មានប្រភេទសារធាតុត្រូវបានរាយក្នុងឯកសារទេ។';
$ec_lang['lpn_msx_too_big']='{file} ធំពេកមិនអាចរក្សាក្នុងការផ្ទុករបស់កម្មវិធីរុករកបានទេ ដូច្នេះវាមិនត្រូវបានភ្ជាប់ទេ។';
$ec_lang['lpn_msx_report_missing']='លេខសម្គាល់ក្នុងឯកសារដែលបណ្ដាញនេះមិនមាន៖ {ids}។';
$ec_lang['lpn_msx_not_msx']='{file} មិនមើលទៅដូចឯកសារ EPANET-MSX ទេ៖ វាគ្មានផ្នែក [SPECIES] ទេ។';
$ec_lang['lpn_msx_attached_heading']='ឯកសារ EPANET-MSX ដែលបានភ្ជាប់៖ {file}';
$ec_lang['lpn_msx_removed']='បានដក {file} ចេញពីគម្រោងនេះ។';
$ec_lang['lpn_quality_msx']='ច្រើនប្រភេទសារធាតុ (EPANET-MSX)';
$ec_lang['lpn_quality_msx_species']='ប្រភេទសារធាតុ';
$ec_lang['lpn_quality_msx_species_tip']='ប្រភេទសារធាតុ EPANET-MSX ដែលពណ៌ផែនទី ផ្ទាំងតារាង និងផ្ទាំងក្រាបបង្ហាញ។ គ្រប់ប្រភេទសារធាតុក្នុងឯកសារត្រូវបានគណនាក្នុងការដំណើរការតែមួយ ដូច្នេះការប្ដូរនេះមិនត្រូវការការដំណើរការថ្មីទេ។ តម្លៃគឺជាឯកតាដែលឯកសារ EPANET-MSX ប្រកាស៖ ម៉ាស់ក្នុងមួយលីត្រសម្រាប់ប្រភេទសារធាតុក្នុងទឹក ម៉ាស់ក្នុងមួយឯកតាផ្ទៃសម្រាប់ប្រភេទសារធាតុលើជញ្ជាំង។';
$ec_lang['lpn_quality_msx_none']='គ្មានឯកសារ EPANET-MSX ត្រូវបានភ្ជាប់ទៅគម្រោងនេះទេ។ ភ្ជាប់មួយដោយ ឯកសារ, នាំចូល, បណ្ដាញ, ឯកសារ EPANET-MSX។';
$ec_lang['lpn_result_msx_tip']='តម្លៃនៃប្រភេទសារធាតុ EPANET-MSX នេះ ដែលគណនាដោយម៉ាស៊ីន EPANET-MSX ក្នុងឯកតាដែលឯកសារ EPANET-MSX ប្រកាស។ សម្រាប់តំណ វាជាមធ្យមតាមបណ្ដោយតំណ។';
$ec_lang['lpn_inpup_ask_title']='នាំចូល {file}';
$ec_lang['lpn_inpup_lead']='ជ្រើសរើសកន្លែងនាំចូលឯកសារ EPANET នេះ៖ ចូលទៅគម្រោងថ្មី ឬចូលទៅគម្រោងនេះ។\n\nពេលនាំចូល ធាតុត្រូវបានផ្គូផ្គងតាមលេខសម្គាល់។ តម្លៃត្រូវបានប្ដូរលើធាតុដែលត្រូវគ្នា ធាតុដែលមានតែក្នុងឯកសារត្រូវបានបន្ថែម ហើយធាតុដែលមានតែក្នុងគម្រោងនេះត្រូវបានទុកដោយមិនផ្លាស់ប្ដូរ។';
$ec_lang['lpn_inpup_how']='ក្នុងគម្រោងនេះ ធាតុត្រូវបានផ្គូផ្គងតាមលេខសម្គាល់។ តម្លៃត្រូវបានប្ដូរលើធាតុដែលត្រូវគ្នា ធាតុដែលមានតែក្នុងឯកសារត្រូវបានបន្ថែម ហើយធាតុដែលមានតែក្នុងគម្រោងនេះត្រូវបានទុកដោយមិនផ្លាស់ប្ដូរ។';
$ec_lang['lpn_inpup_base_note']='ការជ្រើសរើស មូលដ្ឋាន មិនសម្អាតតម្លៃផ្ទាល់ខ្លួនរបស់សេណារីយ៉ូណាមួយទេ។';
$ec_lang['lpn_inpup_btn_new']='គម្រោងថ្មី';
$ec_lang['lpn_inpup_btn_project']='គម្រោងនេះ {project}';
$ec_lang['lpn_inpup_btn_scenario']='{scenario} ដែលបើកឥឡូវនេះ';
$ec_lang['lpn_inpup_btn_newscn']='សេណារីយ៉ូថ្មី ជាកូនរបស់ {parent}';
$ec_lang['lpn_inpup_newscn_name']='ឈ្មោះ ប្រសិនបើអ្នកជ្រើសរើសសេណារីយ៉ូថ្មី';
$ec_lang['lpn_inpup_new_scn']='បានបង្កើតសេណារីយ៉ូ {scenario} ជាកូនរបស់ {parent} ហើយបានបើកវា។';
$ec_lang['lpn_inpup_btn_newscn_basic']='សេណារីយ៉ូថ្មី';
$ec_lang['lpn_inpup_new_scn_basic']='បានបង្កើតសេណារីយ៉ូ {scenario} ហើយបានបើកវា។';
$ec_lang['lpn_inpup_new_none']='គ្មានសេណារីយ៉ូណាត្រូវបានបង្កើតទេ។';
$ec_lang['lpn_survey_where_title']='នាំចូលចំណុចសំណង់';
$ec_lang['lpn_survey_where_lead']='ចំណុចនីមួយៗក្លាយជាថ្នាំងមួយ។ ជ្រើសរើសកន្លែងដែលថ្នាំងត្រូវទៅ។';
$ec_lang['lpn_survey_where_note']='ក្នុងសេណារីយ៉ូមួយ ថ្នាំងមិនសកម្មក្នុង មូលដ្ឋាន ហើយសកម្មតែនៅទីនោះប៉ុណ្ណោះ។ ការជ្រើសរើស មូលដ្ឋាន បន្ថែមពួកវាទៅ មូលដ្ឋាន ដូច្នេះគ្រប់សេណារីយ៉ូទទួលមរតកពួកវា។';
$ec_lang['lpn_inpup_title']='ធ្វើបច្ចុប្បន្នភាពពីឯកសារ EPANET';
$ec_lang['lpn_gjup_lead']='ជ្រើសរើសកន្លែងនាំចូលឯកសារ GeoJSON នេះ៖ ចូលទៅគម្រោងថ្មី ឬចូលទៅគម្រោងនេះ។\n\nពេលនាំចូល ធាតុត្រូវបានផ្គូផ្គងតាមលេខសម្គាល់។ តម្លៃត្រូវបានប្ដូរលើធាតុដែលត្រូវគ្នា ធាតុដែលមានតែក្នុងឯកសារត្រូវបានបន្ថែម ហើយធាតុដែលមានតែក្នុងគម្រោងនេះត្រូវបានទុកដោយមិនផ្លាស់ប្ដូរ។';
$ec_lang['lpn_gjup_title']='ធ្វើបច្ចុប្បន្នភាពពីឯកសារ GeoJSON';
$ec_lang['lpn_gjup_h_notes']='កំណត់ចំណាំនាំចូល';
$ec_lang['lpn_inpup_heading']='បាននាំចូល {file} ទៅ {scenario} នៃ {project}';
$ec_lang['lpn_inpup_counts']='តម្លៃបានប្ដូរ ({n}) លើធាតុ ({m})។ ធាតុបានបន្ថែម ({a})។ ធាតុបានរក្សាទុកដែលឯកសារមិនមាន ({k})។';
$ec_lang['lpn_inpup_undo']='ត្រឡប់ក្រោយ ត្រឡប់ទាំងអស់ក្នុងជំហានតែមួយ។';
$ec_lang['lpn_inpup_nothing']='គ្រប់តម្លៃក្នុងឯកសារដែលត្រូវនឹងធាតុនៅទីនេះ ដូចគ្នារួចហើយក្នុង {scenario}។';
$ec_lang['lpn_inpup_status']='បាននាំចូល {file} ទៅ {scenario} នៃ {project}។ តម្លៃបានប្ដូរ ({n})។ ធាតុបានបន្ថែម ({a})។';
$ec_lang['lpn_inpup_h_changed']='តម្លៃបានប្ដូរ';
$ec_lang['lpn_inpup_row']='{id}, {property}៖ {old} ទៅ {new}';
$ec_lang['lpn_inpup_more']='ច្រើនទៀត {n}';
$ec_lang['lpn_inpup_blank']='ទទេ';
$ec_lang['lpn_inpup_h_added']='ធាតុបានបន្ថែម';
$ec_lang['lpn_inpup_h_kept']='បានរក្សាទុក មិនមានក្នុងឯកសារ';
$ec_lang['lpn_inpup_h_na']='មិនបានអនុវត្ត';
$ec_lang['lpn_inpup_na_general']='ឯកសារក៏មាន {items} ដែរ។ ពួកវាមិនត្រូវបានអនុវត្តទេ។';
$ec_lang['lpn_inpup_na_type']='ឯកសារចែងប្រភេទផ្សេងសម្រាប់ធាតុទាំងនេះ ដូច្នេះគ្មានតម្លៃណាមួយរបស់ពួកវាត្រូវបានប្ដូរទេ៖ {ids}';
$ec_lang['lpn_inpup_na_owned']='ប្រភេទបំពង់ចែងតម្លៃខ្លះរបស់បំពង់ទាំងនេះ ដូច្នេះតម្លៃទាំងនោះមិនត្រូវបានប្ដូរទេ៖ {ids}';
$ec_lang['lpn_inpup_na_roughness']='ភាពរដិបរដុបមិនត្រូវបានអនុវត្តទេ ពីព្រោះគម្រោងនេះប្រើរូបមន្ត Darcy-Weisbach ហើយភាពរដិបរដុបមិនត្រូវបានប្រៀបធៀបក្នុងករណីនោះ។';
$ec_lang['lpn_inpup_na_geo']='ធាតុដែលមានតែក្នុងឯកសារ ({n}) មិនត្រូវបានបន្ថែមទេ ពីព្រោះឯកសារ និងគម្រោងនេះប្រើប្រព័ន្ធកូអរដោនេខុសគ្នា។';
$ec_lang['lpn_inpup_na_refs']='ធាតុដែលបានបន្ថែមទាំងនេះសំដៅទៅលំនាំ ឬខ្សែកោងដែលគម្រោងនេះមិនមាន ដូច្នេះការសំដៅត្រូវបានលុបចេញ៖ {ids}';
$ec_lang['lpn_inpup_na_msx']='ឯកសារ .msx ដែលបានជ្រើសរើសជាមួយឯកសារនេះមិនត្រូវបានអានទេ។ ដើម្បីភ្ជាប់វាទៅគម្រោងនេះ សូមជ្រើសរើសវាតែម្នាក់ឯង។';
$ec_lang['lpn_inpup_refused_heading']='គ្មានអ្វីត្រូវបានប្ដូរក្នុង {project} ទេ។';
$ec_lang['lpn_inpup_refused_lead']='ឯកតារបស់ឯកសារខុសពីឯកតារបស់គម្រោងនេះ ហើយទំព័រនេះមិនបម្លែងលេខក្នុងឯកសារទេ។ សូមនាំចូលឯកសារជាគម្រោងថ្មី ឬបើកគម្រោងដែលប្រើឯកតាដូចគ្នា។';
$ec_lang['lpn_inpup_unit_row']='{family}៖ ឯកសារប្រើ {file} ហើយគម្រោងនេះប្រើ {project}។';
$ec_lang['lpn_inpup_method_row']='រូបមន្តការបាត់បង់ក្បាលទឹក៖ ឯកសារប្រើ {file} ហើយគម្រោងនេះប្រើ {project}។';
$ec_lang['lpn_inpup_refused_lead_formula']='រូបមន្តការបាត់បង់ក្បាលទឹករបស់ឯកសារខុសពីរូបមន្តរបស់គម្រោងនេះ ហើយទំព័រនេះមិនបម្លែងតម្លៃភាពរដិបរដុបទេ។ សូមនាំចូលឯកសារជាគម្រោងថ្មី ឬបើកគម្រោងដែលប្រើរូបមន្តដូចគ្នា។';
$ec_lang['lpn_inpup_refused_lead_both']='ឯកតា និងរូបមន្តការបាត់បង់ក្បាលទឹករបស់ឯកសារខុសពីរបស់គម្រោងនេះ ហើយទំព័រនេះមិនបម្លែងលេខក្នុងឯកសារទេ។ សូមនាំចូលឯកសារជាគម្រោងថ្មី ឬបើកគម្រោងដែលប្រើឯកតា និងរូបមន្តដូចគ្នា។';
$ec_lang['lpn_inpup_failed']='ការធ្វើបច្ចុប្បន្នភាពបានឈប់មុនពេលបញ្ចប់ ដូច្នេះគ្មានអ្វីក្នុង {project} ត្រូវបានប្ដូរទេ។ សូមនាំចូលឯកសារជាគម្រោងថ្មីដើម្បីបើកវា។ មូលហេតុ៖ {reason}';
$ec_lang['lpn_inpup_i_positions']='ទីតាំងរបស់ធាតុដែលមានស្រាប់';
$ec_lang['lpn_inpup_i_connections']='ការតភ្ជាប់';
$ec_lang['lpn_inpup_i_descriptions']='ការពិពណ៌នា';
$ec_lang['lpn_inpup_i_patterns']='លំនាំ';
$ec_lang['lpn_inpup_i_curves']='ខ្សែកោង';
$ec_lang['lpn_inpup_i_controls']='ច្បាប់ត្រួតពិនិត្យ';
$ec_lang['lpn_inpup_i_rules']='ក្បួន';
$ec_lang['lpn_inpup_i_options']='ជម្រើស';
$ec_lang['lpn_roughness_method_note']='⚠ បំពង់ដែលមានភាពរដិបរដុបក្រៅជួរធម្មតាសម្រាប់ {method}៖ {n}។ តម្លៃមិនត្រូវបានប្ដូរទេ ហើយអាចត្រូវបានបញ្ចូលសម្រាប់វិធីសាស្ត្រកកិតផ្សេង។';
$ec_lang['lpn_field_cv_tip']='បំពង់នេះឲ្យទឹកឆ្លងកាត់តែពីថ្នាំងចាប់ផ្ដើមទៅថ្នាំងបញ្ចប់របស់វា ដូចវ៉ាល់ទប់ទល់ត្រឡប់ដែរ។ ប្រសិនបើលំហូរនឹងត្រឡប់ទិស បំពង់បិទរហូតដល់វាអាចហូរទៅមុខម្ដងទៀត។ EPANET ហៅស្ថានភាពនេះថា CV។';
$ec_lang['lpn_theme_hc']='កម្រិតពណ៌ផ្ទុយខ្ពស់';
$ec_lang['lpn_theme_amber']='លឿងទុំ';
$ec_lang['lpn_theme_green']='បៃតង';
$ec_lang['lpn_theme_platinum']='ផ្លាទីន';
$ec_lang['lpn_theme_rounded']='មូល';
$ec_lang['lpn_theme_desktop']='ផ្ទៃតុ';
$ec_lang['lpn_theme_newspaper']='កាសែត';
$ec_lang['lpn_theme_arcade']='អាខេដ';
$ec_lang['lpn_theme_space']='អវកាស';
$ec_lang['lpn_theme_prairie']='វាលស្មៅ';
$ec_lang['lpn_ovl_clear_same']='សម្អាតតម្លៃផ្ទាល់ខ្លួនដែលស្មើនឹងតម្លៃដែលទទួលមរតក';
$ec_lang['lpn_ovl_clear_same_ask']='សម្អាតតម្លៃផ្ទាល់ខ្លួនរបស់ {name} ដែលស្មើនឹងតម្លៃដែលទទួលមរតក (សរុប {n})? តម្លៃនីមួយៗនៅដដែល ហើយត្រូវបានទទួលមរតកម្ដងទៀត។ ត្រឡប់ក្រោយ ត្រឡប់វាវិញ។';
$ec_lang['lpn_settings_held_item']='{setting}៖ {restores}';
$ec_lang['lpn_ovm_restores']='សម្អាតស្ដារ {value} {source}។';
$ec_lang['lpn_settings_held_from']='តម្លៃក្នុង {parent}';
$ec_lang['lpn_settings_held_default']='លំនាំដើម';
$ec_lang['lpn_settings_held_none']='គ្មានអត្ថបទ';
$ec_lang['lpn_dem_scenario']='កម្ពស់ដែលសរសេរនៅទីនេះជាតម្លៃផ្ទាល់ខ្លួនក្នុងសេណារីយ៉ូ {scenario}។';
$ec_lang['lpn_dem_base']='កម្ពស់ដែលសរសេរនៅទីនេះចូលទៅក្នុង មូលដ្ឋាន ដូច្នេះគ្រប់សេណារីយ៉ូដែលមិនទាន់មានតម្លៃផ្ទាល់ខ្លួនសម្រាប់កម្ពស់ ទទួលមរតកពួកវា។';
$ec_lang['lpn_settings_grp_size']='ទំហំ';
$ec_lang['lpn_settings_grp_angle']='មុំ';
$ec_lang['lpn_settings_grp_zoom']='ពង្រីក';
$ec_lang['lpn_settings_grp_positions']='ទីតាំង';
$ec_lang['lpn_settings_grp_thematic']='តាមប្រធានបទ';
$ec_lang['lpn_time_run_unbalanced']='ជំហានពេលវេលាមិនមានតុល្យភាព ({n})។';
$ec_lang['lpn_time_run_warnings']='ការព្រមាន ({n})។';
$ec_lang['lpn_time_run_see_report']='មើល {report}។';
$ec_lang['lpn_scncmp_progress']='កំពុងដោះស្រាយសេណារីយ៉ូ {done} នៃ {total}…';
$ec_lang['lpn_scncmp_stopped']='បានបញ្ឈប់បន្ទាប់ពី {done} នៃ {total} សេណារីយ៉ូ។ លទ្ធផលខាងក្រោមគឺជាលទ្ធផលដែលបានបញ្ចប់រួច។';
$ec_lang['lpn_scnres_title']='លទ្ធផលតាមធាតុ';
$ec_lang['lpn_scnres_col']='{quantity} ({unit}), {scenario}';
$ec_lang['lpn_scnres_none']='សូមធីកលទ្ធផលយ៉ាងតិចមួយដើម្បីបង្ហាញ។';
$ec_lang['lpn_scnres_empty']='គម្រោងនេះគ្មានធាតុទាំងនេះទេ។';
$ec_lang['lpn_scnres_time_note']='សេណារីយ៉ូដែលមានរយៈពេលដំណើរការសរុបត្រូវបានអាននៅជំហានពេលវេលាលើអេក្រង់ {time} ឬនៅជំហានពេលវេលាចុងក្រោយរបស់វា ប្រសិនបើការដំណើរការរបស់វាបញ្ចប់មុន។ ចំណងជើងនីមួយៗបង្ហាញពេលវេលាដែលបានអាន។';
$ec_lang['lpn_scnres_at_time']='({time})';
$ec_lang['lpn_scnres_steady']='(ស្ថិរភាព)';
$ec_lang['lpn_scnres_not_converged']='(មិនបានបង្រួម)';
$ec_lang['lpn_scnres_not_converged_note']='ជួរឈរដែលសម្គាល់ {mark} បង្ហាញលទ្ធផលចុងក្រោយដែលឧបករណ៍ដោះស្រាយទៅដល់ មុនពេលវាឈប់ដោយមិនបានបង្រួម។';
$ec_lang['lpn_scnres_failed']='{scenario} មិនអាចដោះស្រាយបានទេ ដូច្នេះជួរឈររបស់វាទទេ។ {why}';
$ec_lang['lpn_scnres_flow_tip']='សញ្ញានៃលំហូរគឺជាសញ្ញាទិសដៅខាងក្នុងរបស់ឧបករណ៍ដោះស្រាយ។ វាគ្មានប្រយោជន៍នៅក្រៅឧបករណ៍ដោះស្រាយទេ លើកលែងតែបង្ហាញនៅទីនេះថាតើលំហូរបានប្ដូរទិសរវាងសេណារីយ៉ូឬអត់។';
$ec_lang['lpn_scnres_stale']='គណនាឡើងវិញ ត្រូវបានបិទ ដូច្នេះលទ្ធផលលើផែនទី និងក្នុងផ្ទាំងតារាងមកពីការដោះស្រាយមុន។ ជួរឈរ {scenario} នៅទីនេះត្រូវបានដោះស្រាយពីធាតុបញ្ចូលបច្ចុប្បន្ន ហើយអាចខុសពីពួកវា។';
$ec_lang['lpn_report_copy_html']='ចម្លង HTML';
$ec_lang['lpn_demand_cats']='ប្រភេទតម្រូវការ';
$ec_lang['lpn_demand_total_tip']='ផលបូកនៃតម្រូវការមូលដ្ឋាននៃគ្រប់ប្រភេទតម្រូវការនៅថ្នាំងនេះ។ ដើម្បីប្ដូរប្រភេទមួយ សូមបើកប្រអប់ ប្រភេទតម្រូវការ។';
$ec_lang['lpn_when']='ជំហានរាយការណ៍ដែលបានសាកល្បង';
$ec_lang['lpn_when_now']='ជំហានរាយការណ៍លើអេក្រង់';
$ec_lang['lpn_when_hour']='ជំហានរាយការណ៍ដែលបានជ្រើសរើស';
$ec_lang['lpn_when_minp']='ជំហានរាយការណ៍ដែលមានសម្ពាធទាបបំផុត';
$ec_lang['lpn_when_all']='គ្រប់ជំហានរាយការណ៍ ករណីអាក្រក់បំផុត';
$ec_lang['lpn_when_step']='ជំហានរាយការណ៍';
$ec_lang['lpn_when_run']='ការដំណើរការទាំងមូល';
$ec_lang['lpn_dur_option']='អគ្គីភ័យមួយសម្រាប់រយៈពេលដែលបានចែង';
$ec_lang['lpn_dur_start']='អគ្គីភ័យចាប់ផ្ដើមនៅ';
$ec_lang['lpn_dur_junction']='ថ្នាំងអគ្គីភ័យ';
$ec_lang['lpn_dur_junction_none']='មិនបានជ្រើសរើសទេ។ សូមជ្រើសរើសថ្នាំងមួយលើផែនទី។';
$ec_lang['lpn_dur_junction_many']='មានច្រើនត្រូវបានជ្រើសរើស។ សូមជ្រើសរើសថ្នាំងមួយលើផែនទី។';
$ec_lang['lpn_dur_length']='រយៈពេលអគ្គីភ័យ';
$ec_lang['lpn_dur_length_tip']='ម៉ោង និងនាទី ដូចជា 2:00។ លំហូរអគ្គីភ័យគឺ លំហូរពន្លត់អគ្គីភ័យដែលត្រូវការ ដែលត្រូវបានដកនៅថ្នាំងមួយដែលបានជ្រើសរើសលើផែនទី ចាប់ពីពេលចាប់ផ្ដើមក្នុងរយៈពេលនេះ។ ការក្លែងធ្វើរយៈពេលបន្តបន្ទាប់ទាំងមូលត្រូវបានដំណើរការលើច្បាប់ចម្លងនៃបណ្ដាញ ហើយប្រៀបធៀបជាមួយការដំណើរការដូចគ្នាដោយគ្មានអគ្គីភ័យ។ ពេលចាប់ផ្ដើម និងរយៈពេលត្រូវតែជាពហុគុណទាំងមូលនៃជំហានពេលវេលាលំនាំ។ ប្រព័ន្ធត្រូវបានរាប់ថាងើបឡើងវិញ ពេលនៅជំហានរាយការណ៍ចុងក្រោយ គ្មានថ្នាំងណាលើសប្រហែល 0.14 psi (1 kPa) ហើយគ្មានធុងទឹកណាលើសប្រហែល 0.3 ft (0.1 m) ពីការដំណើរការដោយគ្មានអគ្គីភ័យ។';
$ec_lang['lpn_dur_no_junction']='សូមជ្រើសរើសថ្នាំងមួយសម្រាប់អគ្គីភ័យ។';
$ec_lang['lpn_dur_bad_time']='ពេលចាប់ផ្ដើម និងរយៈពេលត្រូវតែជាពហុគុណទាំងមូលនៃជំហានពេលវេលាលំនាំ {step} ហើយអគ្គីភ័យត្រូវតែចាប់ផ្ដើមក្នុងការដំណើរការ។';
$ec_lang['lpn_dur_head']='លំហូរអគ្គីភ័យ {flow} នៅថ្នាំង {id} ពី {start} ដល់ {end}។';
$ec_lang['lpn_dur_holds']='✓ ថ្នាំង {id} រក្សាយ៉ាងតិច {pressure} ក្នុងអំឡុងអគ្គីភ័យ ខ្ពស់ជាងសម្ពាធសល់ {residual} នៅ {time}។';
$ec_lang['lpn_dur_shortfall']='⚠ មានតែ {delivered} នៃលំហូរអគ្គីភ័យ {flow} ប៉ុណ្ណោះដែលត្រូវបានបញ្ជូននៅថ្នាំង {id} នៅ {time} ដូច្នេះសម្ពាធសល់មិនមែនជាការធ្វើតេស្តនៃអគ្គីភ័យនោះទេ។';
$ec_lang['lpn_dur_fails']='⚠ ថ្នាំង {id} ធ្លាក់ទៅ {pressure} ក្នុងអំឡុងអគ្គីភ័យ ទាបជាងសម្ពាធសល់ {residual} នៅ {time}។';
$ec_lang['lpn_dur_lowest']='សម្ពាធទាបបំផុតនៅកន្លែងណាក៏បានគឺ {pressure} នៅថ្នាំង {id} នៅ {time}។';
$ec_lang['lpn_dur_no_empty']='✓ គ្មានធុងទឹកណារីងទេ។';
$ec_lang['lpn_dur_empties']='⚠ ធុងទឹក {id} រីងនៅ {time}។ សម្ពាធចាប់ពីជំហាននោះមិនត្រូវបានអានទេ។';
$ec_lang['lpn_dur_recovers']='✓ ប្រព័ន្ធងើបឡើងវិញក្រោយអគ្គីភ័យ៖ នៅ {time} ជំហានរាយការណ៍ចុងក្រោយ គ្មានថ្នាំងណាខុសពីការដំណើរការដោយគ្មានអគ្គីភ័យលើសពី {pressure} ហើយគ្មានធុងទឹកណាលើសពី {level} ទេ។';
$ec_lang['lpn_dur_not_back_tank']='⚠ នៅ {time} ជំហានរាយការណ៍ចុងក្រោយ ធុងទឹក {id} មិនត្រឡប់ទៅកម្រិតរបស់វាដោយគ្មានអគ្គីភ័យទេ។ ភាពខុសគ្នាគឺ {level} ធៀបនឹងអត្រាអត់ឱន {tolerance}។';
$ec_lang['lpn_dur_not_back_junction']='⚠ នៅ {time} ជំហានរាយការណ៍ចុងក្រោយ ថ្នាំង {id} មិនត្រឡប់ទៅសម្ពាធរបស់វាដោយគ្មានអគ្គីភ័យទេ។ ភាពខុសគ្នាគឺ {pressure} ធៀបនឹងអត្រាអត់ឱន {tolerance}។';
$ec_lang['lpn_dur_recovery_to_end']='អគ្គីភ័យមានរយៈពេលដល់ចុងបញ្ចប់នៃការដំណើរការ ដូច្នេះការងើបឡើងវិញក្រោយវាមិនត្រូវបានវាយតម្លៃទេ។';
$ec_lang['lpn_dur_recovery_cut']='ការដំណើរការបានឈប់មុនចុងបញ្ចប់របស់វា ដូច្នេះការងើបឡើងវិញក្រោយអគ្គីភ័យមិនត្រូវបានវាយតម្លៃទេ។';
$ec_lang['lpn_dur_col_pressure']='សម្ពាធនៅថ្នាំងអគ្គីភ័យ';
$ec_lang['lpn_dur_col_nofire']='សម្ពាធដោយគ្មានអគ្គីភ័យ';
$ec_lang['lpn_dur_col_low']='កម្រិតទាបបំផុតដែលបានដល់';
$ec_lang['lpn_col_level']='កម្រិត';
$ec_lang['lpn_dur_col_margin']='លើសពីជម្រៅទឹកទាបបំផុត';
$ec_lang['lpn_dur_col_drop']='ធ្លាក់ពីដើម';
$ec_lang['lpn_dur_col_end']='កម្រិតនៅចុងបញ្ចប់';
$ec_lang['lpn_dur_col_end_nofire']='កម្រិតនៅចុងបញ្ចប់ដោយគ្មានអគ្គីភ័យ';
$ec_lang['lpn_crit_col_hours']='ម៉ោងក្រោមអប្បបរមា';
$ec_lang['lpn_crit_col_stopped']='ការដំណើរការឈប់នៅ';
$ec_lang['lpn_crit_col_empty']='ធុងទឹករីង';
$ec_lang['lpn_ds_run_note']='វិនិច្ឆ័យលើការដំណើរការទាំងមូល នៅគ្រប់ជំហានរាយការណ៍។';
$ec_lang['lpn_ds_limit_at']='ជំហានរាយការណ៍កំណត់៖ {time}។';
$ec_lang['lpn_ds_empties_at']='⚠ នៅមាត្រដ្ឋានតម្រូវការ {m} ធុងទឹកមួយរីងនៅ {time}។';
$ec_lang['lpn_ds_lowest_at_time']='នៅមាត្រដ្ឋានតម្រូវការ {m} សម្ពាធទាបបំផុតគឺ {pressure} នៅថ្នាំង {id} នៅ {time}។';
$ec_lang['lpn_crit_run_note']='ការដាច់ទឹកនីមួយៗត្រូវបានដំណើរការលើការក្លែងធ្វើទាំងមូល ({n} ជំហានរាយការណ៍)។';
$ec_lang['lpn_ff_working_steps']='កំពុងធ្វើការ៖ ជំហានរាយការណ៍ {step} នៃ {steps} ថ្នាំង {done} នៃ {total}។';
$ec_lang['lpn_ff_col_hour']='ជំហាននៃលំហូរទាបបំផុត';
$ec_lang['lpn_ds_col_hour']='ជំហាននៃសម្ពាធទាបបំផុត';
$ec_lang['lpn_ff_no_steps']='ធុងទឹកមួយរីងនៅ {time} មុនពេលជំហានរាយការណ៍ដំបូងអាចត្រូវបានសាកល្បង ដូច្នេះគ្មានជំហានណាត្រូវបានសាកល្បងទេ។';
$ec_lang['lpn_ff_tank_empties']='ធុងទឹកមួយរីងនៅ {time}។ ជំហានចាប់ពីពេលនោះមិនត្រូវបានសាកល្បងទេ។';
$ec_lang['lpn_crit_col_lowest_tip']='អានតែមុនពេលធុងទឹករីងប៉ុណ្ណោះ។ បន្ទាប់ពីជំហាននោះ ថ្នាំងដែលគ្មានប្រភពរាយការណ៍សម្ពាធគ្មានន័យ ជួរឈរ ធុងទឹករីង ផ្ដល់ជំហាននោះ។';
$ec_lang['lpn_crit_empty_note']='សម្ពាធទាបបំផុតត្រូវបានអានមុនពេលធុងទឹករីង។ ថ្នាំងក្រោមអប្បបរមារួមមានថ្នាំងដែលគ្មានប្រភពចាប់ពីជំហាននោះតទៅ។';
$ec_lang['lpn_ff_at_step']='បានសាកល្បងនៅជំហានរាយការណ៍ {time}។';
$ec_lang['lpn_ff_at_minp']='បានសាកល្បងនៅ {time} ជំហានរាយការណ៍ដែលមានសម្ពាធទាបបំផុតក្នុងចំណោមថ្នាំងដែលបានសាកល្បង។';
$ec_lang['lpn_ff_at_all']='អាក្រក់បំផុតក្នុងចំណោម {n} ជំហានរាយការណ៍។ ជួរដេកនីមួយៗបង្ហាញជំហានដែលមានលំហូរដែលអាចមានទាបបំផុតសម្រាប់ថ្នាំងនោះ។';
$ec_lang['lpn_ff_col_more']='ចំនួនផ្សេងទៀត';
$ec_lang['lpn_crit_col_unserved_peak']='តម្រូវការមិនបានបម្រើធំបំផុត';
$ec_lang['lpn_file_import_dxfnet']='ឯកសារ DXF…';
$ec_lang['lpn_file_import_dxfnet_tip']='បង្កើតគម្រោងថ្មីពីឯកសារ DXF ដែលទំព័រនេះបាននាំចេញ។ ប្លុក និងបន្ទាត់ច្រើនចំណុចលើស្រទាប់ដែលចាប់ផ្ដើមដោយ C-WATR-MODL- ត្រូវបានអានជាមួយគុណលក្ខណៈរបស់ពួកវា។ អ្វីផ្សេងទៀតក្នុងគំនូរត្រូវបានរាយ ហើយមិនត្រូវបានអានទេ។';
$ec_lang['lpn_dxfnet_note_layer_foreign']='ស្រទាប់ទាំងនេះមិនចាប់ផ្ដើមដោយ {prefix} ទេ ដូច្នេះគ្មានអ្វីលើពួកវាត្រូវបានអានទេ។';
$ec_lang['lpn_dxfnet_note_layer_unknown']='ឈ្មោះស្រទាប់ទាំងនេះចាប់ផ្ដើមដោយ {prefix} ប៉ុន្តែមិនត្រូវបានតាមពីក្រោយដោយកូដធាតុដែលទំព័រនេះសរសេរ (NODE, LINK, RESV, TANK, PUMP, VALV ឬ CUST) រួចជម្រើសជំនួសទេ ដូច្នេះគ្មានអ្វីលើពួកវាត្រូវបានអានទេ។';
$ec_lang['lpn_dxfnet_note_alternative']='ស្រទាប់ទាំងនេះជារបស់ជម្រើសជំនួសក្រៅពី {alt} ដែលជាជម្រើសដែលត្រូវបានអាន ដូច្នេះគ្មានអ្វីលើពួកវាត្រូវបានអានទេ។';
$ec_lang['lpn_dxfnet_note_alt_read']='គំនូរគ្មានជម្រើសជំនួស BASE ទេ។ ជម្រើសជំនួស {alt} ត្រូវបានអាន។';
$ec_lang['lpn_dxfnet_note_curve_differs']='ម៉ាស៊ីនបូមទាំងនេះចែងលេខសម្គាល់ខ្សែកោងដែលម៉ាស៊ីនបូមមួយទៀតប្រើជាមួយចំណុចខុសគ្នា។ ខ្សែកោងទីមួយត្រូវបានរក្សា។';
$ec_lang['lpn_dxfnet_note_shapes']='ស្រទាប់ទាំងនេះផ្ទុករូបគូរ ដែលការនាំចូលនេះមិនអាន។ សូមប្រើ នាំចូល, រូបគូរ, ឯកសារ DXF សម្រាប់ពួកវា។';
$ec_lang['lpn_dxfnet_note_entity_unread']='វត្ថុទាំងនេះមិនមែនជាប្រភេទដែលការនាំចូលនេះអានលើស្រទាប់របស់ពួកវាទេ ហើយមិនត្រូវបាននាំចូលទេ។';
$ec_lang['lpn_dxfnet_note_paper_space']='វត្ថុក្នុងលំហក្រដាសមិនត្រូវបានអានទេ៖ {n}។';
$ec_lang['lpn_dxfnet_note_tag_unknown']='ស្លាកគុណលក្ខណៈទាំងនេះមិនមែនជាស្លាកដែលទំព័រនេះសរសេរសម្រាប់ប្លុករបស់ពួកវាទេ ហើយតម្លៃរបស់ពួកវាមិនត្រូវបាននាំចូលទេ។';
$ec_lang['lpn_dxfnet_note_block_unknown']='ប្លុកទាំងនេះមិនមែនជាប្លុកដែលទំព័រនេះសរសេរសម្រាប់ស្រទាប់របស់ពួកវាទេ ហើយមិនត្រូវបាននាំចូលទេ។';
$ec_lang['lpn_dxfnet_note_bad_id']='ធាតុទាំងនេះមានលេខសម្គាល់ដែលទទេ វែងជាង 31 តួអក្សរ ឬមានដកឃ្លា សញ្ញាចុចក្បៀស ឬសញ្ញាបញ្ចេញសម្រង់ ហើយមិនត្រូវបាននាំចូលទេ។';
$ec_lang['lpn_dxfnet_note_dup_id']='លេខសម្គាល់ទាំងនេះត្រូវបានចែងដោយធាតុជាងមួយនៃប្រភេទដូចគ្នា។ មានតែធាតុទីមួយប៉ុណ្ណោះដែលត្រូវបាននាំចូល។';
$ec_lang['lpn_dxfnet_note_no_position']='ប្លុកទាំងនេះគ្មានទីតាំងដែលអាចប្រើបានទេ ហើយមិនត្រូវបាននាំចូលទេ។';
$ec_lang['lpn_dxfnet_note_link_no_block']='បន្ទាត់ច្រើនចំណុចទាំងនេះគ្មានប្លុកនៅកណ្ដាលរបស់វាដើម្បីចែងលេខសម្គាល់ និងលក្ខណៈសម្បត្តិរបស់តំណទេ ហើយមិនត្រូវបាននាំចូលទេ។';
$ec_lang['lpn_dxfnet_note_block_no_line']='ប្លុកតំណទាំងនេះគ្មានបន្ទាត់ច្រើនចំណុចឆ្លងកាត់កណ្ដាលរបស់វាទេ ហើយមិនត្រូវបាននាំចូលទេ។';
$ec_lang['lpn_dxfnet_note_line_no_block']='បំពង់សេវាទាំងនេះបញ្ចប់នៅកន្លែងដែលគ្មានប្លុកអតិថិជន ហើយមិនត្រូវបាននាំចូលទេ។';
$ec_lang['lpn_dxfnet_note_end_ambiguous']='តំណទាំងនេះមានចុងមួយដែលថ្នាំងពីរស្ថិតនៅចំណុចតែមួយ ដូច្នេះមិនអាចកំណត់ថាតំណបញ្ចប់នៅថ្នាំងណាបានទេ ហើយមិនត្រូវបាននាំចូលទេ។';
$ec_lang['lpn_dxfnet_note_end_no_node']='តំណទាំងនេះមានចុងមួយដែលគ្មានថ្នាំង ហើយមិនត្រូវបាននាំចូលទេ។';
$ec_lang['lpn_dxfnet_note_end_loop']='តំណទាំងនេះចាប់ផ្ដើម និងបញ្ចប់នៅថ្នាំងតែមួយ ហើយមិនត្រូវបាននាំចូលទេ។';
$ec_lang['lpn_dxfnet_note_pump_no_curve']='ម៉ាស៊ីនបូមទាំងនេះមិនចែងខ្សែកោងក្បាលទឹកទេ ដូច្នេះ ដំណើរការ នឹងមិនផ្ដល់លទ្ធផលដើមទេ រហូតដល់ម៉ាស៊ីនបូមនីមួយៗត្រូវបានផ្ដល់ខ្សែកោង។';
$ec_lang['lpn_dxfnet_note_crs_unknown']='ឯកសារ read-me ចែងប្រព័ន្ធកូអរដោនេដែលទំព័រនេះមិនស្គាល់ ដូច្នេះគំនូរត្រូវបានបើកជាក្រឡាចត្រង្គ ដោយគ្មានទីតាំងលើផែនទី។';
$ec_lang['lpn_dxfnet_note_method']='រូបមន្តការបាត់បង់ក្បាលទឹកមិនមាននៅក្នុងឯកសារទេ ដូច្នេះ Hazen-Williams ត្រូវបានសន្មត។ តម្លៃភាពរដិបរដុបត្រូវបានអានជា C របស់ Hazen-Williams។';
$ec_lang['lpn_dxfnet_note_geo_export']='គំនូរនេះត្រូវបាននាំចេញពីគម្រោងរយៈទទឹង និងរយៈបណ្ដោយ។ វាបើកក្នុង {crs} ជាម៉ែត្រ នៅទីតាំងដូចគ្នាលើផែនទី។';
$ec_lang['lpn_dxfnet_note_sections_read']='ផ្នែក EPANET ដែលបានបង្កប់ក្នុងគំនូរត្រូវបានអាន៖ {sections}។';
$ec_lang['lpn_dxfnet_note_sections_unread']='ផ្នែក EPANET ដែលបានបង្កប់ក្នុងគំនូរមិនអាចអានជាឯកសារ EPANET បានទេ ដូច្នេះគ្មានអ្វីត្រូវបាននាំចូលទេ។';
$ec_lang['lpn_dxfnet_count_nodes']='ថ្នាំង អាងស្តុក និងធុងទឹក {n}។';
$ec_lang['lpn_dxfnet_count_links']='បំពង់ ម៉ាស៊ីនបូម និងវ៉ាល់ {n}។';
$ec_lang['lpn_dxfnet_count_customers']='អតិថិជន {n}។';
$ec_lang['lpn_dxfnet_held_custom']='លក្ខណៈសម្បត្តិផ្ទាល់ខ្លួន';
$ec_lang['lpn_dxfnet_held_text']='អត្ថបទលើផែនទី និងទីតាំងស្លាកដែលដាក់ដោយដៃ';
$ec_lang['lpn_dxfnet_note_unit_unknown']='គំនូរចែងឯកតាទាំងនេះ ដែលទំព័រនេះមិនស្គាល់។ ឯកតាដែលកំពុងប្រើត្រូវបានរក្សាសម្រាប់ពួកវា។';
$ec_lang['lpn_dxfnet_note_coord_unit']='គំនូរចែងកូអរដោនេរបស់វាជា {coord} និងប្រវែងរបស់វាជា {length}។ កូអរដោនេត្រូវបានអានជា {length}។';
$ec_lang['lpn_dxfnet_note_customer_loose']='បំពង់សេវារបស់អតិថិជនទាំងនេះមិនចាប់ផ្ដើមលើបំពង់ ឬនៅថ្នាំងទេ។ អតិថិជនត្រូវបានដាក់ដោយគ្មានការតភ្ជាប់។';
$ec_lang['lpn_dxfnet_note_not_held']='ឯកសារ DXF មិនមានអ្វីទាំងនេះទេ ដូច្នេះគ្មានអ្វីត្រូវបាននាំចូលទេ៖';
$ec_lang['lpn_dxfnet_none']='គ្មានអ្វីត្រូវបាននាំចូលពី {file} ទេ។ វាគ្មានប្លុកលើស្រទាប់ដែលចាប់ផ្ដើមដោយ {prefix} ដែលទំព័រនេះអានបានទេ។';
$ec_lang['lpn_dxfnet_report_lead']='អ្វីដែលមិនត្រូវបានអាន និងការផ្លាស់ប្ដូរនីមួយៗដែលបានធ្វើក្នុងអំឡុងការនាំចូល ត្រូវបានរាយខាងក្រោមជាមួយស្រទាប់ ប្លុក ឬលេខសម្គាល់ដែលពាក់ព័ន្ធ៖';
$ec_lang['lpn_shapes_every_scenario']='រូបគូរលេចឡើងក្នុងគ្រប់សេណារីយ៉ូ។';
$ec_lang['lpn_shapes_this_scenario']='រូបគូរលេចឡើងក្នុង {scenario} ប៉ុណ្ណោះ។';
$ec_lang['lpn_library_import_every_scenario']='គ្រប់សេណារីយ៉ូអាចប្រើពួកវាបាន។';
$ec_lang['lpn_menu_back']='ថយក្រោយ';
$ec_lang['lpn_diag_valve_conflict']='វ៉ាល់ត្រួតពិនិត្យទាំងនេះត្រូវបានភ្ជាប់ទៅគ្នាតាមរបៀបដែល EPANET មិនអនុញ្ញាត ដូចជាវ៉ាល់បន្ថយសម្ពាធពីរជាស៊េរី។ សូមបញ្ចូលបំពង់ខ្លីមួយរវាងពួកវា៖';
$ec_lang['lpn_diag_gpv_curve_order']='ខ្សែកោងការបាត់បង់ក្បាលទឹករបស់វ៉ាល់គោលបំណងទូទៅទាំងនេះមិនអាចអានបានទេ៖ លំហូរនីមួយៗត្រូវតែធំជាងលំហូរមុនវា ហើយខ្សែកោងដែលមានចំណុចមួយត្រូវការលំហូរលើសសូន្យ៖';
$ec_lang['lpn_gpv_one_point_note']='⚠ វ៉ាល់គោលបំណងទូទៅទាំងនេះមានខ្សែកោងការបាត់បង់ក្បាលទឹកដែលមានតែមួយចំណុច ដូច្នេះការបាត់បង់ក្បាលទឹករបស់ពួកវាត្រូវបានយកជាសមាមាត្រនឹងលំហូរ តាមរយៈចំណុចនោះ៖ {ids}';
$ec_lang['lpn_gis_title']='ស្រទាប់ផ្ទៃខាងក្រោយពីម៉ាស៊ីនមេ GIS';
$ec_lang['lpn_gis_unlocatable']='ស្រទាប់ផ្ទៃខាងក្រោយត្រូវការគម្រោងដែលបានដាក់លើផែនដី។';
$ec_lang['lpn_gis_kind']='ប្រភេទម៉ាស៊ីនមេ';
$ec_lang['lpn_gis_kind_xyz']='URL ក្រឡាផែនទី';
$ec_lang['lpn_gis_kind_wms']='WMS';
$ec_lang['lpn_gis_kind_arcgis']='ArcGIS REST (MapServer)';
$ec_lang['lpn_gis_url']='អាសយដ្ឋានម៉ាស៊ីនមេ';
$ec_lang['lpn_gis_wms_layers']='ឈ្មោះស្រទាប់ WMS (បំបែកដោយសញ្ញាចុចក្បៀស)';
$ec_lang['lpn_gis_add']='បន្ថែមស្រទាប់';
$ec_lang['lpn_gis_menu']='បន្ថែមស្រទាប់…';
$ec_lang['lpn_gis_draw']='បង្ហាញ';
$ec_lang['lpn_gis_opacity']='ភាពស្រអាប់';
$ec_lang['lpn_gis_note']='ការបន្ថែមស្រទាប់ផ្ញើតំបន់លើអេក្រង់ និងអាសយដ្ឋាន IP របស់អ្នក ទៅម៉ាស៊ីនមេដែលអ្នកដាក់ឈ្មោះ។ ការបើកគម្រោងដែលមានស្រទាប់ផ្ញើពួកវាម្ដងទៀត។';
$ec_lang['lpn_gis_err_address']='អាសយដ្ឋានម៉ាស៊ីនមេត្រូវតែចាប់ផ្ដើមដោយ https://។';
$ec_lang['lpn_gis_err_template']='URL ក្រឡាផែនទីត្រូវតែមាន {z} {x} និង {y}។';
$ec_lang['lpn_gis_err_layers']='សូមបញ្ចូលឈ្មោះស្រទាប់ WMS យ៉ាងតិចមួយ។';
$ec_lang['lpn_gis_err_mapserver']='អាសយដ្ឋាន ArcGIS ត្រូវតែបញ្ចប់ដោយ /MapServer។';
$ec_lang['lpn_gis_unreachable']='មិនអាចទៅដល់បាន';
$ec_lang['lpn_gis_failed']='{host} មិនបានត្រឡប់រូបភាពផែនទីទេ។ ស្រទាប់របស់វាមិនត្រូវបានគូរទេ។';
$ec_lang['lpn_screenshot_no_gis']='ស្រទាប់ផ្ទៃខាងក្រោយពីម៉ាស៊ីនមេ GIS មិនអាចរួមបញ្ចូលបានទេ។';
$ec_lang['lpn_export_holds_scenario']='វាផ្ទុកតែសេណារីយ៉ូ {scenario} ប៉ុណ្ណោះ។';
$ec_lang['lpn_export_holds_base']='វាផ្ទុកតែសេណារីយ៉ូ មូលដ្ឋាន ប៉ុណ្ណោះ។';
$ec_lang['lpn_geojson_results_other']='គ្មានលទ្ធផលត្រូវបានរួមបញ្ចូលទេ ពីព្រោះលទ្ធផលលើអេក្រង់ជារបស់សេណារីយ៉ូ {scenario}។';
$ec_lang['lpn_survey_added_scenario']='ថ្នាំងត្រូវបានបន្ថែមទៅ {scenario}។ ក្នុង មូលដ្ឋាន ពួកវាមិនសកម្ម។';
$ec_lang['lpn_pane_pasted_scenario']='តម្លៃទាំងនេះជាតម្លៃផ្ទាល់ខ្លួនក្នុងសេណារីយ៉ូ {scenario}។';
$ec_lang['lpn_pane_pasted_overrides']='តម្លៃផ្ទាល់ខ្លួនថ្មី ({n})។';
$ec_lang['lpn_run_of_scenario']='លទ្ធផលនៃសេណារីយ៉ូ {scenario}។';
$ec_lang['lpn_calib_scenario']='បានប្រៀបធៀបជាមួយលទ្ធផលនៃសេណារីយ៉ូ {scenario}។';
$ec_lang['lpn_export_leaves_alternatives']='ជម្រើសជំនួសដែលរក្សាទុកក្នុងគម្រោងនេះមិននៅក្នុងឯកសារទេ។';
$ec_lang['lpn_export_confirm_title']='នាំចេញ {format}';
$ec_lang['lpn_noscn_lead']='គម្រោងនេះមានសេណារីយ៉ូ {n} ប៉ុន្តែ {format} គ្មានសេណារីយ៉ូ ឬជម្រើសជំនួសទេ។';
$ec_lang['lpn_noscn_fmt_inp']='ឯកសារ EPANET';
$ec_lang['lpn_noscn_fmt_geojson']='ឯកសារ GeoJSON';
$ec_lang['lpn_noscn_fmt_dxf']='ឯកសារ DXF';
$ec_lang['lpn_export_goes_scenario']='កំពុងនាំចេញសេណារីយ៉ូ "{scenario}" ទៅឈ្មោះឯកសារតែមួយគត់។';
$ec_lang['lpn_export_goes_base']='កំពុងនាំចេញសេណារីយ៉ូ មូលដ្ឋាន។';
$ec_lang['lpn_export_receipt_heading']='បាននាំចេញ {file} ពី {scenario} នៃ {project}។';
$ec_lang['lpn_export_receipt_note']='នេះជាការនាំចេញ មិនមែនការរក្សាទុកទេ៖ គម្រោងនេះមិនត្រូវបានភ្ជាប់ទៅឯកសារទេ។';
$ec_lang['lpn_dxf_exported_geo_tail']='កូអរដោនេរបស់វាគឺ {crs} ជាម៉ែត្រ មិនមែនរយៈទទឹង និងរយៈបណ្ដោយទេ។';
$ec_lang['lpn_field_auto_length']='ប្រវែងស្វ័យប្រវត្តិ';
$ec_lang['lpn_edit_pipetypes']='កែប្រភេទ…';
$ec_lang['lpn_edit_fittings']='កែគ្រឿងបំពង់…';
$ec_lang['lpn_edit_curves']='កែខ្សែកោង…';
$ec_lang['lpn_field_tank_level_short']='ជម្រៅដំបូង';
$ec_lang['lpn_field_tank_minlevel_short']='ជម្រៅអប្បបរមា';
$ec_lang['lpn_field_tank_maxlevel_short']='ជម្រៅអតិបរមា';
$ec_lang['lpn_field_active_short']='សកម្ម';
$ec_lang['lpn_field_cv_short']='វ៉ាល់ទប់ទល់ត្រឡប់';
$ec_lang['lpn_field_km_short_tip']='មេគុណការបាត់បង់មូលដ្ឋាន, k៖ ក្បាលទឹកដែលបាត់បង់ទៅគ្រឿងបំពង់ និងកោងតាមបំពង់ ជាពហុគុណនៃក្បាលល្បឿន។';
$ec_lang['lpn_field_km_fittings_tip']='មេគុណការបាត់បង់មូលដ្ឋាន, k៖ ផលបូកនៃមេគុណនៃបញ្ជីគ្រឿងបំពង់ដែលបានជ្រើសរើសខាងលើ។ ជ្រើសរើស "គ្មានបញ្ជីគ្រឿងបំពង់ត្រូវបានជ្រើសរើស" ដើម្បីវាយតម្លៃមួយ។';
$ec_lang['lpn_field_valve_km_short_tip']='មេគុណការបាត់បង់មូលដ្ឋាន, k៖ ការបាត់បង់តាមតួវ៉ាល់ពេលវ៉ាល់បើកពេញ ជាពហុគុណនៃក្បាលល្បឿន បន្ថែមលើការបាត់បង់ណាមួយពីការកំណត់វ៉ាល់។ ប្រើ 0 ដើម្បីមិនគិតវា។';
$ec_lang['lpn_reaction_bulk_pipe_tip']='មេគុណប្រតិកម្មក្នុងទឹក៖ អត្រាប្រតិកម្មក្នុងតួទឹកក្នុងបំពង់នេះ (មើលជំនួយ EPANET)។ លេខអវិជ្ជមានបង្កើនការរលួយនៃសារធាតុគីមី ហើយលេខវិជ្ជមានបង្កើនសារធាតុគីមី។ ទទេមានន័យថាប្រើមេគុណដែលបានកំណត់សម្រាប់បណ្ដាញទាំងមូលក្រោម ការកំណត់, ការគណនា, គុណភាពទឹក។';
$ec_lang['lpn_reaction_wall_pipe_tip']='មេគុណប្រតិកម្មនៅជញ្ជាំង៖ អត្រាប្រតិកម្មនៅជញ្ជាំងនៃបំពង់នេះ (មើលជំនួយ EPANET)។ លេខអវិជ្ជមានធ្វើឲ្យសារធាតុគីមីរលួយ។ ទទេមានន័យថាប្រើមេគុណដែលបានកំណត់សម្រាប់បណ្ដាញទាំងមូលក្រោម ការកំណត់, ការគណនា, គុណភាពទឹក។';
$ec_lang['lpn_reaction_tank_short_tip']='មេគុណប្រតិកម្ម៖ អត្រាប្រតិកម្មក្នុងទឹកដែលរក្សាក្នុងធុងទឹកនេះ ជា 1/ថ្ងៃ។ លេខអវិជ្ជមានធ្វើឲ្យសារធាតុគីមីរលួយ ហើយលេខវិជ្ជមានបង្កើនវា។ ទទេមានន័យថាប្រើមេគុណប្រតិកម្មក្នុងទឹកដែលបានកំណត់សម្រាប់បណ្ដាញទាំងមូលក្រោម ការកំណត់, ការគណនា, គុណភាពទឹក។';
$ec_lang['lpn_field_tank_level_short_tip']='ជម្រៅដំបូង៖ ជម្រៅទឹកក្នុងធុងទឹកនៅដើមការដំណើរការ វាស់ឡើងពីបាតធុងទឹក។';
$ec_lang['lpn_field_tank_minlevel_short_tip']='ជម្រៅអប្បបរមា៖ ជម្រៅទឹកទាបបំផុតដែលអនុញ្ញាតក្នុងធុងទឹក វាស់ឡើងពីបាតធុងទឹក។';
$ec_lang['lpn_field_tank_maxlevel_short_tip']='ជម្រៅអតិបរមា៖ ជម្រៅទឹកខ្ពស់បំផុតដែលអនុញ្ញាតក្នុងធុងទឹក វាស់ឡើងពីបាតធុងទឹក។';
$ec_lang['lpn_field_auto_length_tip']='ប្រវែងស្វ័យប្រវត្តិ៖ ពេលបានធីក ប្រវែងត្រូវបានវាស់តាមជម្រាល គឺតាមបន្ទាត់ដែលបានគូរ រួមទាំងការឡើង ឬចុះរវាងកម្ពស់ចុងទាំងពីរ ហើយធ្វើតាមគំនូរពេលថ្នាំងត្រូវបានផ្លាស់ទី ឬកម្ពស់ចុងផ្លាស់ប្ដូរ។ ដោះធីកប្រអប់ដើម្បីវាយប្រវែងផ្ទាល់ខ្លួនរបស់អ្នក។';
$ec_lang['u_millifeet']='មីលីហ្វីត';
$ec_lang['lpn_pane_paste_text_no_words']='ជួរដេក {row}៖ អត្ថបទថ្មីមួយត្រូវការពាក្យរបស់វា។';
$ec_lang['lpn_field_tank_minvol']='មាឌអប្បបរមា';
$ec_lang['lpn_field_tank_minvol_tip']='មាឌទឹកក្នុងធុងទឹកនៅជម្រៅអប្បបរមារបស់វា ក្នុងខ្នាតមាឌ សម្រាប់ធុងទឹកដែលមានបាតទំនោរ ឬកោង៖ 0 ប្រើអង្កត់ផ្ចិតធុងទឹក និងជម្រៅអប្បបរមា ហើយខ្សែកោងមាឌបដិសេធវា។';
$ec_lang['lpn_field_tank_overflow']='អាចហូរហៀរ';
$ec_lang['lpn_field_tank_overflow_tip']='ជ្រើសរើស បាទ/ចាស ដើម្បីឲ្យធុងទឹកពេញបង្ហូរទឹកដែលវាមិនអាចផ្ទុកបាន ដូច្នេះបំពង់ចូលទៅក្នុងវានៅតែបើក។ ជ្រើសរើស ទេ ដើម្បីបិទបំពង់ចូលទៅក្នុងធុងទឹកពេញ។ មានតែការក្លែងធ្វើលើរយៈពេលមួយប៉ុណ្ណោះដែលប្រើការកំណត់នេះ។';
$ec_lang['lpn_popup_boxtitle_of']='លក្ខណៈសម្បត្តិ៖ {asset}';
$ec_lang['lpn_ovm_push_ask']='ផ្លាស់ទីតម្លៃផ្ទាល់ខ្លួននេះឡើងទៅ {target} ឬ?';
$ec_lang['lpn_ovm_push_others']=' សេណារីយ៉ូ {n} ដែលទទួលមរតកវានឹងផ្លាស់ប្ដូរ។';
$ec_lang['lpn_ovm_push_ask_cur']='ផ្លាស់ទីតម្លៃផ្ទាល់ខ្លួននេះឡើងឬ? តម្លៃបច្ចុប្បន្នក្នុង {target}៖ {old}។';
$ec_lang['lpn_ovm_push_tip']='ផ្លាស់ទីតម្លៃផ្ទាល់ខ្លួននេះឡើង';
$ec_lang['lpn_export_table_scn_keeps']='ពេលជ្រើសរើស ទាំងអស់ ឯកសារមានសន្លឹកមួយសម្រាប់សេណារីយ៉ូនីមួយៗ។ សេណារីយ៉ូមេ ជម្រើសជំនួស និងការទទួលមរតក មិនស្ថិតក្នុងឯកសារទេ។';
$ec_lang['lpn_contour_follows']='ប្រើការកំណត់គម្រោង “{link}”។';
$ec_lang['lpn_contour_none_note']='គ្មានអ្វីត្រូវគ្រោងទេ៖ “ពណ៌ថ្នាំង” ត្រូវបានកំណត់ទៅ “គ្មានពណ៌”។';
$ec_lang['lpn_file_export_item_wtg']='ឯកសារ .wtg…';
$ec_lang['lpn_file_export_wtg_tip']='ទាញយកបណ្ដាញនេះជាគម្រោង .wtg៖ ឯកសារ .wtg និងមូលដ្ឋានទិន្នន័យ .wtg.sqlite របស់វា ជាមួយគ្នាក្នុងឯកសារ .zip មួយ។';
$ec_lang['lpn_wtg_export_lost_lead']='ការនាំចេញនេះមិនទាន់សរសេរអ្វីៗខាងក្រោមនេះទេ៖';
$ec_lang['lpn_wtg_export_lost_quality']='គុណភាពទឹក៖ ការវិភាគ ប្រតិកម្ម ប្រភព និងការលាយក្នុងធុងទឹក។';
$ec_lang['lpn_wtg_export_lost_energy_price']='លំនាំតម្លៃថាមពលដែលគម្រោងមិនបានកំណត់។';
$ec_lang['lpn_wtg_export_lost_rules']='ច្បាប់ត្រួតពិនិត្យតាមក្បួនដែលមិនត្រូវបានសរសេរ (ក្បួន {ids})។';
$ec_lang['lpn_wtg_export_lost_controls_pressure']='ច្បាប់ត្រួតពិនិត្យលើសម្ពាធថ្នាំង ឬលក្ខខណ្ឌផ្សេងទៀត (តំណ {ids})។ នីមួយៗត្រូវបានសរសេរជាម៉ោងនាឡិកាថេរ ដែលការដំណើរការ EPANET បានបើក ឬបិទតំណ។';
$ec_lang['lpn_wtg_export_lost_tank_mixing']='គំរូលាយក្នុងធុងទឹក (ធុងទឹក {ids})។ ធុងទឹកត្រូវបានសរសេរជាលាយពេញលេញ។';
$ec_lang['lpn_wtg_export_lost_positions']='ទីតាំងពិតនៅលើផែនទី។ ធាតុត្រូវបានដាក់ជាហ្វីតតាមមាត្រដ្ឋានតែមួយ ដូច្នេះគំនូររក្សារូបរាងរបស់វា ប៉ុន្តែមិនរក្សាទីតាំងទេ។';
$ec_lang['lpn_wtg_export_lost_demand_multiplier']='តម្គុណតម្រូវការ {value} ជាការកំណត់។ តម្រូវការនីមួយៗត្រូវបានសរសេរដោយគុណរួចហើយ។';
$ec_lang['lpn_wtg_export_lost_demand_model']='គំរូតម្រូវការ {value} (ការវិភាគតាមសម្ពាធ)។ វាមិនត្រូវបានសរសេរទេ ដូច្នេះការដំណើរការប្រើតម្រូវការដូចដែលបានចែង។';
$ec_lang['lpn_wtg_export_lost_texts']='អត្ថបទនៅលើផែនទី។';
$ec_lang['lpn_wtg_export_lost_backdrop']='រូបភាពផ្ទៃខាងក្រោយ។';
$ec_lang['lpn_wtg_export_t_layout']='ពុម្ពនាំចេញមិនត្រូវនឹងរចនាសម្ព័ន្ធនៃឯកសារដែលការនាំចេញនេះសរសេរទេ។';
$ec_lang['lpn_wtg_export_t_gpv_curve']='វ៉ាល់ {id} គ្មានខ្សែកោងការបាត់បង់ក្បាលទឹកក្នុងគម្រោងនេះទេ។';
$ec_lang['lpn_wtg_export_t_vol_range']='ខ្សែកោងមាឌនៃធុងទឹក {id} មិនគ្របដណ្ដប់ជួរជម្រៅទឹករបស់ធុងទឹកទេ។';
$ec_lang['lpn_wtg_export_t_head_pattern']='អាងស្តុក {id} ចែងលំនាំក្បាលទឹកដែលគម្រោងនេះមិនបានកំណត់។';
$ec_lang['lpn_wtg_export_t_vol_missing']='ធុងទឹក {id} ចែងខ្សែកោងមាឌដែលគម្រោងនេះមិនបានកំណត់។';
$ec_lang['lpn_wtg_export_t_asset_kind']='ធាតុ {id} ជាប្រភេទដែលការនាំចេញនេះមិនសរសេរ។';
$ec_lang['lpn_wtg_export_t_offline']='ការនាំចេញត្រូវការការតភ្ជាប់ទៅគេហទំព័រនេះលើកដំបូង ដើម្បីផ្ទុកពុម្ព ម៉ាស៊ីនមូលដ្ឋានទិន្នន័យ និងឧបករណ៍ដោះស្រាយ EPANET។ សូមពិនិត្យការតភ្ជាប់ ហើយសាកល្បងម្ដងទៀត។';
$ec_lang['lpn_wtg_export_t_integrity']='ឯកសារបរាជ័យក្នុងការត្រួតពិនិត្យភាពត្រឹមត្រូវបន្ទាប់ពីត្រូវបានសរសេរ ដូច្នេះវាមិនត្រូវបានផ្ដល់ឲ្យទាញយកទេ។';
$ec_lang['lpn_wtg_export_no_empty']='គម្រោងនេះគ្មានថ្នាំងទេ ដូច្នេះគ្មានអ្វីត្រូវនាំចេញទេ។';
$ec_lang['lpn_wtg_export_no_units']='បណ្ដាញនេះមិនអាចសរសេរបានទេ៖ ខ្នាតលំហូររបស់វាគឺ {unit} ហើយមានតែ gpm ប៉ុណ្ណោះដែលត្រូវបានសរសេរ។';
$ec_lang['lpn_wtg_export_no_headloss']='បណ្ដាញនេះមិនអាចសរសេរបានទេ៖ មានតែរូបមន្តការបាត់បង់ក្បាលទឹក Hazen-Williams ប៉ុណ្ណោះដែលត្រូវបានសរសេរ ហើយគម្រោងនេះប្រើ {method}។';
$ec_lang['lpn_wtg_export_no_pump_curve']='បណ្ដាញនេះមិនអាចសរសេរបានទេ៖ ម៉ាស៊ីនបូម {ids} គ្មានខ្សែកោងក្បាលទឹកបីចំណុច ឬមួយចំណុចទេ។ ម៉ាស៊ីនបូមថាមពល ឬខ្សែកោងក្បាលទឹកដែលមានចំនួនចំណុចផ្សេងទៀតណាមួយ មិនត្រូវបានសរសេរទេ។';
$ec_lang['lpn_wtg_export_refused']='គម្រោងនេះមិនអាចសរសេរជាគម្រោង .wtg បានទេ៖ {detail}';
$ec_lang['lpn_wtg_export_working']='កំពុងសរសេរគម្រោង .wtg…';
$ec_lang['lpn_wtg_export_failed']='គម្រោង .wtg មិនត្រូវបានសរសេរទេ៖ {detail}';
$ec_lang['lpn_wtg_export_exported']='បាននាំចេញ {zip} ដែលផ្ទុក {wtg} និង {sqlite}។';
$ec_lang['lpn_wtg_export_extract']='ពន្លាឯកសារ .zip ចូលទៅក្នុងថតតែមួយ រួចបើកឯកសារ .wtg។';
$ec_lang['lpn_wtg_export_left_out']='មិនបានសរសេរ៖ {items}';
$ec_lang['lpn_inp_drop_dup_pattern']='លេខសម្គាល់លំនាំទាំងនេះត្រូវបានកំណត់ក្នុងទីតាំងច្រើនជាងមួយក្នុងឯកសារនេះ។ EPANET បន្ថែមតម្គុណក្រោយៗទៅលើតម្គុណដំបូង ដូច្នេះនីមួយៗជាលំនាំតែមួយ ហើយទំព័រនេះអានវាតាមរបៀបដូចគ្នា។ ធាតុនីមួយៗផ្ដល់បន្ទាត់ដែលតម្គុណរបស់វាចាប់ផ្ដើម។';
$ec_lang['lpn_inp_drop_dup_curve']='លេខសម្គាល់ខ្សែកោងទាំងនេះត្រូវបានកំណត់ក្នុងទីតាំងច្រើនជាងមួយក្នុងឯកសារនេះ។ EPANET បន្ថែមចំណុចក្រោយៗទៅលើចំណុចដំបូង ដូច្នេះនីមួយៗជាខ្សែកោងតែមួយ ហើយទំព័រនេះអានវាតាមរបៀបដូចគ្នា។ ធាតុនីមួយៗផ្ដល់បន្ទាត់ដែលចំណុចរបស់វាចាប់ផ្ដើម។';
$ec_lang['lpn_inp_dup_pattern_entry']='លំនាំ {id} (បន្ទាត់ {lines})';
$ec_lang['lpn_inp_dup_curve_entry']='ខ្សែកោង {id} (បន្ទាត់ {lines})';
$ec_lang['lpn_inp_dup_and']=' និង ';
$ec_lang['lpn_inp_dup_comma']=', ';
$ec_lang['lpn_inp_drop_control_comments']='មតិយោបល់ទាំងនេះនៅចុងបន្ទាត់ច្បាប់ត្រួតពិនិត្យមិនត្រូវបាននាំចូលទេ ព្រោះច្បាប់ត្រួតពិនិត្យទាំងនោះមិនត្រូវបាននាំចូល។ ច្បាប់ត្រួតពិនិត្យទាំងអស់ដែលអាចនាំចូលបានត្រូវបាននាំចូលហើយ។';
$ec_lang['lpn_inp_drop_quality_options']='ឯកសារនេះចែងជម្រើសគុណភាពទឹករបស់ EPANET៖ ជម្រើស Quality ដែលចែងប្រភេទនៃការវិភាគគុណភាពទឹក និងការកំណត់ពីរដែលភ្ជាប់ជាមួយសារធាតុគីមី គឺ Diffusivity និង Quality tolerance។ ទាំងបីត្រូវបានរក្សាទុក និងប្រើ។ អាយុទឹក ការតាមដានប្រភព និងការវិភាគសារធាតុគីមី នីមួយៗត្រូវបានគណនានៅទីនេះ ហើយការកំណត់សារធាតុគីមីទាំងពីរត្រូវបានប្រើនៅពេលការវិភាគសារធាតុគីមីត្រូវបានគណនា។ ទាំងអស់ត្រូវបានសរសេរត្រឡប់វិញ ប្រសិនបើអ្នករក្សាទុកជាឯកសារ EPANET។';
$ec_lang['lpn_inpalt_lead']='ឯកសារនេះផ្លាស់ប្ដូរតម្លៃក្នុងប្រភេទខាងក្រោម។ សម្រាប់ប្រភេទនីមួយៗ សូមជ្រើសរើសជម្រើសជំនួសដែលទទួលតម្លៃរបស់វា។';
$ec_lang['lpn_inpalt_base_note']='សេណារីយ៉ូគ្រប់ទាំងអស់ទទួលមរតកជម្រើសជំនួស មូលដ្ឋាន ដូច្នេះការជ្រើសរើសវាផ្លាស់ប្ដូរតម្លៃក្នុងគ្រប់សេណារីយ៉ូ។';
$ec_lang['lpn_inpalt_heading']='ជម្រើសជំនួសសម្រាប់ {category}';
$ec_lang['lpn_inpalt_own']='ជម្រើសជំនួសផ្ទាល់ខ្លួនរបស់ {scenario}';
$ec_lang['lpn_inpalt_shared']='{alternative} ដែល {scenarios} ក៏ប្រើដែរ';
$ec_lang['lpn_inpalt_more']='និងផ្សេងទៀត ({n})';
$ec_lang['lpn_inpalt_new']='ជម្រើសជំនួសថ្មី ជាកូនរបស់ {parent}';
$ec_lang['lpn_inpalt_name']='ឈ្មោះនៃជម្រើសជំនួសថ្មី';
$ec_lang['lpn_inpalt_base']='ជម្រើសជំនួស មូលដ្ឋាន';
$ec_lang['lpn_inpalt_receipt']='ជម្រើសជំនួសដែលបានទទួលតម្លៃ៖ {list}';
$ec_lang['lpn_inpalt_cancelled']='គ្មានអ្វីត្រូវបានផ្លាស់ប្ដូរទេ។';
$ec_lang['lpn_settings_row_contour_show']='បង្ហាញផ្ទាំងគ្រោងបន្ទាត់ស្មើតម្លៃ';
$ec_lang['lpn_settings_viscosity']='ភាពខាប់';
$ec_lang['lpn_settings_viscosity_tip']='EPANET អានតម្លៃលើសពី 0.001 ជាសមាមាត្រទៅនឹងភាពខាប់របស់ទឹកនៅ 20 អង្សាសេ ហើយអានតម្លៃ 0.001 ឬតិចជាងជាភាពខាប់គីណេម៉ាទិកផ្ទាល់ ជា ft²/s សម្រាប់ខ្នាតលំហូរអាមេរិក និង m²/s សម្រាប់ខ្នាតលំហូរ SI។ វាផ្លាស់ប្ដូរចម្លើយតែក្រោមវិធីសាស្ត្រ Darcy-Weisbach ប៉ុណ្ណោះ។';
$ec_lang['lpn_settings_color_node_field_tip']='កំណត់ពណ៌ថ្នាំងពីលក្ខណៈសម្បត្តិនេះ។ ផ្ទាំងគ្រោងបន្ទាត់ស្មើតម្លៃប្រើលក្ខណៈសម្បត្តិដូចគ្នា។';
$ec_lang['lpn_settings_color_ramp_node_tip']='កំណត់ពណ៌នៃថ្នាំង ផ្ទាំងគ្រោងបន្ទាត់ស្មើតម្លៃ និងកូនសោរបស់វា។';
$ec_lang['lpn_time_epanet_fallback']='មិនអាចផ្ទុកឧបករណ៍ដោះស្រាយ EPANET បានទេ ដូច្នេះឧបករណ៍ដោះស្រាយខាងក្នុងបានដំណើរការបណ្ដាញនេះ។';
$ec_lang['lpn_time_epanet_fallback_why']='ឧបករណ៍ដោះស្រាយខាងក្នុងបានដំណើរការបណ្ដាញនេះ ព្រោះមិនអាចប្រើឧបករណ៍ដោះស្រាយ EPANET បានទេ។ {reason}';
$ec_lang['lpn_settings_solver']='ឧបករណ៍ដោះស្រាយ';
$ec_lang['lpn_quality_diffusivity']='ភាពសាយភាយ';
$ec_lang['lpn_quality_diffusivity_tip']='EPANET អានតម្លៃលើសពី 0.0001 ជាសមាមាត្រទៅនឹងភាពសាយភាយនៃក្លរក្នុងទឹក ហើយអានតម្លៃ 0.0001 ឬតិចជាងជាភាពសាយភាយផ្ទាល់ ជា ft²/s សម្រាប់ខ្នាតលំហូរអាមេរិក និង m²/s សម្រាប់ខ្នាតលំហូរ SI។ ទុកទទេដើម្បីប្រើលំនាំដើមរបស់ EPANET គឺ 1.0។';
$ec_lang['lpn_library_import_comments']='ជួរដេកមតិយោបល់ដែលបានចម្លងជាមួយធាតុដែលបាននាំចូល៖ {n}';
$ec_lang['lpn_library_import_comments_left']='ជួរដេកមតិយោបល់ដែលត្រូវបានទុកចោល ព្រោះធាតុខាងក្រោមមួយនីមួយៗត្រូវបានរំលង ឬគ្មានអ្វីបន្ទាប់ពីពួកវា៖ {n}';
$ec_lang['lpn_inp_export_flat_label_semicolon']='អត្ថបទ ({n}) ក្នុងគម្រោងនេះមានសញ្ញាចុចក្បៀស (;) ហើយ EPANET កាត់អត្ថបទនៅសញ្ញាចុចក្បៀសដំបូងរបស់វា។ នីមួយៗត្រូវបានសរសេរពេញលេញក្នុងឯកសារ ហើយ EPANET នឹងអានតែផ្នែកមុនសញ្ញាចុចក្បៀសប៉ុណ្ណោះ។';
$ec_lang['lpn_library_comment_add']='បន្ថែមមតិយោបល់';
$ec_lang['lpn_library_comment']='មតិយោបល់';
$ec_lang['lpn_library_move_top']='ផ្លាស់ទីទៅខាងលើបំផុត';
$ec_lang['lpn_library_move_bottom']='ផ្លាស់ទីទៅខាងក្រោមបំផុត';
$ec_lang['lpn_library_move_group']='ផ្លាស់ទីធាតុដែលបានជ្រើសរើស';
$ec_lang['lpn_library_move_tip']='ផ្លាស់ទីធាតុដែលបានជ្រើសរើស។ ចុចធាតុមួយដើម្បីជ្រើសរើសវា។ លំដាប់ត្រូវបានរក្សាទុកជាមួយគម្រោង។';
$ec_lang['lpn_library_move_tip_controls']='ពេលច្បាប់ត្រួតពិនិត្យពីរផ្លាស់ប្ដូរតំណតែមួយនៅពេលតែមួយ ច្បាប់ត្រួតពិនិត្យដែលនៅជិតបាតបញ្ជីជាងគឺជាមួយដែលត្រូវបានអនុវត្ត។';
$ec_lang['lpn_library_move_tip_rules']='ពេលក្បួនពីរទាមទារសកម្មភាពផ្ទុយគ្នាលើតំណតែមួយ ក្បួនដែលមានលេខ PRIORITY ធំជាងត្រូវបានអនុវត្ត ហើយនៅ PRIORITY ស្មើគ្នា ក្បួនដែលនៅជិតកំពូលបញ្ជីជាងត្រូវបានអនុវត្ត។';
$ec_lang['lpn_library_move_tip_none']='លំដាប់មិនផ្លាស់ប្ដូរការដំណើរការទេ។';
$ec_lang['lpn_guide_lib_order_none']='លំដាប់នៃបញ្ជីលំនាំ ខ្សែកោង ប្រភេទបំពង់ និងគ្រឿងបំពង់ មិនដែលផ្លាស់ប្ដូរការដំណើរការទេ។';
$ec_lang['lpn_engine_native_used']='បានដោះស្រាយដោយឧបករណ៍ដោះស្រាយខាងក្នុង។';
$ec_lang['lpn_engine_epanet_used']='បានដោះស្រាយដោយឧបករណ៍ដោះស្រាយ EPANET។';
$ec_lang['lpn_diag_rules_refused']='EPANET មិនទទួលយកក្បួនទាំងនេះទេ។ ឃ្លាមួយក្នុងនីមួយៗមិនត្រឹមត្រូវសម្រាប់ធាតុដែលវាយោងទៅ ឬផ្ដល់តម្លៃដែលមិនអាចអានបាន។ សូមកែ ឬលុបពួកវា៖';
$ec_lang['lpn_diag_control_refused']='EPANET មិនទទួលយកច្បាប់ត្រួតពិនិត្យលើតំណទាំងនេះទេ ព្រោះច្បាប់ត្រួតពិនិត្យមិនអាចធ្វើសកម្មភាពលើវ៉ាល់ពិនិត្យបានទេ ការកំណត់ជាលេខមិនអាចត្រួតត្រាវ៉ាល់ទូទៅបានទេ ហើយការកំណត់របស់បំពង់ ឬម៉ាស៊ីនបូមមិនអាចអវិជ្ជមានបានទេ។ សូមកែ ឬលុបច្បាប់ត្រួតពិនិត្យលើ៖';
$ec_lang['lpn_diag_rule_step_refused']='ក្បួនត្រូវការចន្លោះពេលធារាសាស្ត្រយ៉ាងតិច 10 វិនាទី។ EPANET វាយតម្លៃក្បួនត្រឹមមួយភាគដប់នៃចន្លោះពេលធារាសាស្ត្រ ជាវិនាទីទាំងមូល ហើយលទ្ធផល 0 មិនអាចដំណើរការបានទេ។ សូមបង្កើនចន្លោះពេលធារាសាស្ត្រ ឬលុបក្បួន។';
$ec_lang['lpn_diag_speed_pattern_refused']='ម៉ាស៊ីនបូមទាំងនេះប្រើលំនាំល្បឿនដែលមិនមាន ឬដែលមានតម្លៃអវិជ្ជមាន។ លំនាំល្បឿនត្រូវតែមាន ហើយមានតម្លៃ 0 ឬច្រើនជាងនេះ៖';
$ec_lang['lpn_diag_tank_curve_refused']='មិនអាចប្រើខ្សែកោងមាឌរបស់ធុងទឹកទាំងនេះបានទេ។ ខ្សែកោងត្រូវការយ៉ាងតិចពីរចំណុច កម្រិតនីមួយៗធំជាងកម្រិតមុននោះ និងជួរដែលលាតពីកម្រិតអប្បបរមាដល់កម្រិតអតិបរមារបស់ធុងទឹក៖';
$ec_lang['lpn_diag_tank_levels_refused']='កម្រិតដំបូងរបស់ធុងទឹកទាំងនេះមិនស្ថិតនៅចន្លោះកម្រិតអប្បបរមា និងកម្រិតអតិបរមាទេ៖';
$ec_lang['lpn_diag_quality_refused']='EPANET មិនទទួលយកទិន្នន័យបញ្ចូលគុណភាពទឹកនេះទេ៖ ប្រភេទប្រភព លំនាំប្រភព ឬគំរូលាយដែលមិនមាន ចន្លោះពេលគុណភាព 0 វិនាទី (ចន្លោះពេលធារាសាស្ត្រក្រោម 10 វិនាទី ដោយមិនបានចែងចន្លោះពេលគុណភាព) ឬឯកសារ EPANET-MSX ដែលមិនអាចអានបាន។ សូមកែទាំងនេះ៖';
$ec_lang['lpn_diag_energy_refused']='EPANET មិនទទួលយកទិន្នន័យបញ្ចូលថាមពលនេះទេ៖ តម្លៃ ឬថ្លៃតម្រូវការអវិជ្ជមាន ប្រសិទ្ធភាព 0 ឬតិចជាងនេះ លំនាំតម្លៃដែលមិនមាន ឬខ្សែកោងប្រសិទ្ធភាពដែលលំហូររបស់វាមិនកើនឡើង។ សូមកែទាំងនេះ៖';
$ec_lang['lpn_diag_builtin_stopped']='ឧបករណ៍ដោះស្រាយខាងក្នុងបានឈប់ ដូច្នេះការដំណើរការគ្មានលទ្ធផលទេ។ ដើម្បីដំណើរការបណ្ដាញនេះជាមួយឧបករណ៍ដោះស្រាយ EPANET សូមប្ដូរការកំណត់ក្នុង ការកំណត់, ការគណនា, ឧបករណ៍ដោះស្រាយ។';
$ec_lang['lpn_diag_builtin_stopped_at']='ឧបករណ៍ដោះស្រាយខាងក្នុងបានឈប់នៅ {time} ដូច្នេះការដំណើរការគ្មានលទ្ធផលទេ។ ដើម្បីដំណើរការបណ្ដាញនេះជាមួយឧបករណ៍ដោះស្រាយ EPANET សូមប្ដូរការកំណត់ក្រោម ការគណនា, ឧបករណ៍ដោះស្រាយ ក្នុង ការកំណត់។';
$ec_lang['lpn_diag_builtin_error']='កំហុសមួយបានកើតឡើងក្នុងឧបករណ៍ដោះស្រាយខាងក្នុង៖ {message}';
$ec_lang['lpn_velocity_warn']='⚠ ល្បឿនបំពង់ {id} គឺ {velocity} នៅ {time} ខ្ពស់ជាងដែនកំណត់។';
$ec_lang['lpn_velocity_warn_steady']='⚠ ល្បឿនបំពង់ {id} គឺ {velocity}។';
$ec_lang['lpn_velocity_warn_more']='⚠ បំពង់ផ្សេងទៀតខ្ពស់ជាង {limit}៖ {n}។';
$ec_lang['lpn_settings_velocity_limit']='ដែនកំណត់ការព្រមានល្បឿន';
$ec_lang['lpn_settings_velocity_limit_tip']='ល្បឿនដែលខ្ពស់ជាងនេះ ការដំណើរការរាយការណ៍បំពង់ដែលមានល្បឿនខ្ពស់បំផុត និងចំនួនបំពង់ផ្សេងទៀតដែលលើសដែរ។ ទុកទទេដើម្បីប្រើលំនាំដើម។ សូន្យបិទការព្រមាន។';
$ec_lang['lpn_diag_pda_pressure_gap']='EPANET មិនទទួលយកដែនកំណត់តម្រូវការតាមសម្ពាធទាំងនេះទេ៖ សម្ពាធដែលត្រូវការ ត្រូវតែលើសសម្ពាធអប្បបរមា យ៉ាងតិច {limit}។';
$ec_lang['u_gal']='gal';
$ec_lang['u_mgal']='MG';
$ec_lang['u_l']='L';
$ec_lang['u_megaliter']='ML';
$ec_lang['lpn_tool_add_virtual']='បំពង់និម្មិត';
$ec_lang['lpn_tool_add_pumpplus']='ម៉ាស៊ីនបូម+';
$ec_lang['lpn_tool_add_pumpplus_tip']='បន្ថែមម៉ាស៊ីនបូម ថ្នាំងខាងលើទឹករបស់វា និងថ្នាំងខាងក្រោមទឹករបស់វា នៅចំណុចតែមួយ។ ចុចចំណុចមួយលើផែនទី ឬចុចបំពង់មួយដើម្បីបំបែកវា ហើយដាក់ម៉ាស៊ីនបូមត្រង់ចំណុចបំបែក។';
$ec_lang['lpn_mode_add_pumpplus']='របៀប៖ បន្ថែមម៉ាស៊ីនបូម+។ ចុចចំណុចមួយលើផែនទីដើម្បីបន្ថែមម៉ាស៊ីនបូមជាមួយថ្នាំងខាងលើទឹក និងថ្នាំងខាងក្រោមទឹករបស់វា ឬចុចបំពង់មួយដើម្បីបំបែកវា ហើយដាក់ម៉ាស៊ីនបូមត្រង់ចំណុចបំបែក។ ចុច Esc ឬប្ដូរទៅរបៀបជ្រើសរើសដើម្បីឈប់។';
$ec_lang['lpn_tool_add_valveplus']='វ៉ាល់+';
$ec_lang['lpn_tool_add_valveplus_tip']='បន្ថែមវ៉ាល់ ថ្នាំងខាងលើទឹករបស់វា និងថ្នាំងខាងក្រោមទឹករបស់វា នៅចំណុចតែមួយ។ ចុចចំណុចមួយលើផែនទី ឬចុចបំពង់មួយដើម្បីបំបែកវា ហើយដាក់វ៉ាល់ត្រង់ចំណុចបំបែក។';
$ec_lang['lpn_mode_add_valveplus']='របៀប៖ បន្ថែមវ៉ាល់+។ ចុចចំណុចមួយលើផែនទីដើម្បីបន្ថែមវ៉ាល់ជាមួយថ្នាំងខាងលើទឹក និងថ្នាំងខាងក្រោមទឹករបស់វា ឬចុចបំពង់មួយដើម្បីបំបែកវា ហើយដាក់វ៉ាល់ត្រង់ចំណុចបំបែក។ ចុច Esc ឬប្ដូរទៅរបៀបជ្រើសរើសដើម្បីឈប់។';
$ec_lang['lpn_tool_add_well']='អណ្ដូង';
$ec_lang['lpn_tool_add_well_tip']='បន្ថែមអណ្ដូងមួយ៖ អាងទឹកក្រោមដីរបស់វា វ៉ាល់ការធ្លាក់កម្រិតទឹក ថ្នាំងម៉ាស៊ីនបូម ម៉ាស៊ីនបូម និងថ្នាំងបញ្ចេញ នៅចំណុចតែមួយ។ ចុចចំណុចមួយលើផែនទី ឬចុចបំពង់មួយដើម្បីបំបែកវា ហើយដាក់អណ្ដូងត្រង់ចំណុចបំបែក។ ការពិពណ៌នា និងស្លាកសម្គាល់របស់អណ្ដូងគឺជារបស់ថ្នាំងបញ្ចេញរបស់វា ជាថ្នាំងដែលមានលេខសម្គាល់ដូចអណ្ដូង។';
$ec_lang['lpn_mode_add_well']='របៀប៖ បន្ថែមអណ្ដូង។ ចុចចំណុចមួយលើផែនទីដើម្បីបន្ថែមអណ្ដូងជាមួយអាងទឹកក្រោមដី វ៉ាល់ការធ្លាក់កម្រិតទឹក ថ្នាំងម៉ាស៊ីនបូម ម៉ាស៊ីនបូម និងថ្នាំងបញ្ចេញរបស់វា ឬចុចបំពង់មួយដើម្បីបំបែកវា ហើយដាក់អណ្ដូងត្រង់ចំណុចបំបែក។ ចុច Esc ឬប្ដូរទៅរបៀបជ្រើសរើសដើម្បីឈប់។';
$ec_lang['lpn_tool_add_welltank']='អណ្ដូងមានធុងទឹក';
$ec_lang['lpn_tool_add_welltank_tip']='បន្ថែមអណ្ដូងមានធុងទឹក៖ អណ្ដូង ភ្ជាប់រាង T និងធុងទឹក ម្នាក់ៗនៅចំណុចដែលអ្នកចុច ភ្ជាប់គ្នាដោយបំពង់។ ម៉ាស៊ីនបូមរបស់អណ្ដូងអាចត្រូវបានគ្រប់គ្រងដោយកម្រិតទឹកក្នុងធុង។ ចុចអណ្ដូងមុនគេលើផែនទី ឬលើបំពង់មួយដើម្បីបំបែកវា បន្ទាប់មកភ្ជាប់រាង T រួចធុងទឹក។ ការពិពណ៌នា និងស្លាកសម្គាល់របស់អណ្ដូងគឺជារបស់ថ្នាំងបញ្ចេញរបស់វា ជាថ្នាំងដែលមានលេខសម្គាល់ដូចអណ្ដូង។';
$ec_lang['lpn_mode_add_welltank']='របៀប៖ បន្ថែមអណ្ដូងមានធុងទឹក។ ចុចចំណុចមួយលើផែនទីសម្រាប់អណ្ដូង ឬចុចបំពង់មួយដើម្បីបំបែកវា ហើយដាក់អណ្ដូងត្រង់ចំណុចបំបែក។ បន្ទាប់មកចុចភ្ជាប់រាង T និងធុងទឹក។ ចុច Esc ឬប្ដូរទៅរបៀបជ្រើសរើសដើម្បីឈប់។';
$ec_lang['lpn_tool_add_welltankp']='អណ្ដូងមានធុងសម្ពាធ';
$ec_lang['lpn_tool_add_welltankp_tip']='បន្ថែមអណ្ដូងមានធុងសម្ពាធ៖ អណ្ដូង ភ្ជាប់រាង T និងធុងថង់ជ័រ ម្នាក់ៗនៅចំណុចដែលអ្នកចុច ភ្ជាប់គ្នាដោយបំពង់។ ធុងស្ថិតនៅលើដីត្រង់កម្ពស់របស់អណ្ដូង។ បញ្ចូលសម្ពាធបើកម៉ាស៊ីនបូម និងសម្ពាធបិទម៉ាស៊ីនបូម សម្ពាធពេលទទេ និងមាឌធុង។ អណ្ដូងសរសេរខ្សែកោងមាឌរបស់ធុងពីច្បាប់ប៊យល៍ ហើយការគ្រប់គ្រងម៉ាស៊ីនបូមមកពីសម្ពាធទាំងនោះ។';
$ec_lang['lpn_mode_add_welltankp']='របៀប៖ បន្ថែមអណ្ដូងមានធុងសម្ពាធ។ ចុចចំណុចមួយលើផែនទីសម្រាប់អណ្ដូង ឬចុចបំពង់មួយដើម្បីបំបែកវា ហើយដាក់អណ្ដូងត្រង់ចំណុចបំបែក។ បន្ទាប់មកចុចភ្ជាប់រាង T និងធុង។ ចុច Esc ឬប្ដូរទៅរបៀបជ្រើសរើសដើម្បីឈប់។';
$ec_lang['lpn_welltankp_tank_prompt']='ឥឡូវចុចធុងសម្ពាធ៖ ចំណុចមួយលើផែនទី។ ចុច Esc ដើម្បីឈប់ជាមួយអណ្ដូង និងភ្ជាប់រាង T របស់វា។';
$ec_lang['lpn_welltankp_tank_refused']='ធុងសម្ពាធត្រូវបានបង្កើតថ្មី។ ចុចចំណុចមួយលើផែនទី មិនមែនធុងដែលមានស្រាប់ទេ។';
$ec_lang['lpn_welltank_tee_prompt']='ឥឡូវចុចភ្ជាប់រាង T៖ ថ្នាំងមួយ ចំណុចមួយលើបំពង់ ឬចំណុចរបស់អណ្ដូងខ្លួនឯង។ ចុច Esc ដើម្បីឈប់ជាមួយអណ្ដូងតែម្នាក់ឯង។';
$ec_lang['lpn_welltank_tank_prompt']='ឥឡូវចុចធុងទឹក៖ ធុងទឹកមួយ ឬចំណុចមួយលើផែនទី។ ចុច Esc ដើម្បីឈប់ជាមួយអណ្ដូង និងភ្ជាប់រាង T របស់វា។';
$ec_lang['lpn_welltank_tee_refused']='ភ្ជាប់រាង T ត្រូវតែជាថ្នាំងដែលមិនមែនជាផ្នែកនៃឧបករណ៍ផ្សំផ្សេងទៀត។ ចុចភ្ជាប់រាង T ម្ដងទៀត។';
$ec_lang['lpn_welltank_tank_refused']='ធុងត្រូវតែជាធុងទឹកដែលមិនមែនជាផ្នែកនៃឧបករណ៍ផ្សំផ្សេងទៀត។ ចុចធុងម្ដងទៀត។';
$ec_lang['lpn_field_well_static']='កម្ពស់កម្រិតទឹកឋិតិវន្ត';
$ec_lang['lpn_field_well_static_tip']='កម្ពស់នៃកម្រិតទឹកឋិតិវន្ត ជាផ្ទៃទឹកក្រោមដីពេលបិទម៉ាស៊ីនបូម។ អាងទឹកក្រោមដី និងថ្នាំងម៉ាស៊ីនបូមស្ថិតនៅត្រង់កម្ពស់នេះ។';
$ec_lang['lpn_well_identity_tip']='ការពិពណ៌នា និងស្លាកសម្គាល់របស់អណ្ដូងគឺជារបស់ថ្នាំងបញ្ចេញរបស់វា ជាថ្នាំងដែលមានលេខសម្គាល់ដូចអណ្ដូង។';
$ec_lang['lpn_well_drawdown_valve']='វ៉ាល់ការធ្លាក់កម្រិតទឹក';
$ec_lang['lpn_well_drawdown_curve']='ខ្សែកោងការធ្លាក់កម្រិតទឹក';
$ec_lang['lpn_well_drawdown_curve_tip']='ខ្សែកោងក្នុងប្រអប់បណ្ណាល័យ ដែលផ្ដល់ការធ្លាក់កម្រិតទឹកក្រោមកម្ពស់កម្រិតទឹកឋិតិវន្តត្រង់អត្រាបូមនីមួយៗ។ វាជាខ្សែកោងការបាត់បង់ក្បាលទឹក ហើយរួមបញ្ចូលចំណុច 0, 0។';
$ec_lang['lpn_well_pump_curve_tip']='ខ្សែកោងក្នុងប្រអប់បណ្ណាល័យ ដែលផ្ដល់ក្បាលទឹកដែលម៉ាស៊ីនបូមបន្ថែមត្រង់លំហូរនីមួយៗ ដែលលើកពីកម្រិតបូម (កម្ពស់កម្រិតទឹកឋិតិវន្ត ដកការធ្លាក់កម្រិតទឹក)។ ម៉ាស៊ីនបូមច្រើនអាចប្រើខ្សែកោងដូចគ្នា ហើយការកែវានៅទីនោះផ្លាស់ប្ដូរទាំងអស់។';
$ec_lang['lpn_assembly_explode_well_tip']='បំបែកវាទៅជាអាងស្តុក វ៉ាល់ការធ្លាក់កម្រិតទឹក ថ្នាំងវ៉ាល់/ម៉ាស៊ីនបូម ម៉ាស៊ីនបូម និងថ្នាំងបញ្ចេញរបស់វា ដែលនៅក្នុងបណ្ដាញជាធាតុធម្មតា។';
$ec_lang['lpn_assembly_explode_welltank_tip']='បំបែកវាទៅជាអាងស្តុក វ៉ាល់ការធ្លាក់កម្រិតទឹក ថ្នាំងវ៉ាល់/ម៉ាស៊ីនបូម ម៉ាស៊ីនបូម ថ្នាំងភ្ជាប់រាង T/ថ្នាំងតភ្ជាប់ បំពង់និម្មិត និងធុងទឹក ដែលនៅក្នុងបណ្ដាញជាធាតុធម្មតា។';
$ec_lang['lpn_tool_cycle_to']='ចុចម្ដងទៀតដើម្បីប្ដូរទៅ {forms}។';
$ec_lang['lpn_assembly_up_head']='ក្បាលទឹកខាងលើទឹក';
$ec_lang['lpn_assembly_down_head']='ក្បាលទឹកខាងក្រោមទឹក';
$ec_lang['lpn_assembly_explode']='បំបែក';
$ec_lang['lpn_assembly_explode_tip']='បំបែកវាទៅជាថ្នាំងទាំងពីរ និងម៉ាស៊ីនបូមរបស់វា ដែលនៅក្នុងបណ្ដាញជាធាតុធម្មតា។';
$ec_lang['lpn_assembly_explode_valve_tip']='បំបែកវាទៅជាថ្នាំងទាំងពីរ និងវ៉ាល់របស់វា ដែលនៅក្នុងបណ្ដាញជាធាតុធម្មតា។';
$ec_lang['lpn_tool_add_virtual_tip']='ភ្ជាប់ថ្នាំងពីរដោយបំពង់និម្មិត ដែលគ្មានប្រវែង មាឌ ល្បឿន ឬការបាត់បង់ក្បាលទឹក។ ជ្រើសរើសថ្នាំងចាប់ផ្ដើម រួចថ្នាំងបញ្ចប់។';
$ec_lang['lpn_mode_add_virtual']='របៀប៖ បន្ថែមបំពង់និម្មិត។ ជ្រើសរើសថ្នាំងចាប់ផ្ដើម រួចថ្នាំងបញ្ចប់ ដើម្បីភ្ជាប់វាដោយបំពង់ដែលគ្មានប្រវែង មាឌ ល្បឿន ឬការបាត់បង់ក្បាលទឹក។ ចុចចំណុចក្នុងទំហំទំនេររវាងវាដើម្បីបត់បន្ទាត់ ឬចុច Esc ដើម្បីចាប់ផ្ដើមឡើងវិញ។ ប្ដូរទៅរបៀបជ្រើសរើសដើម្បីផ្លាស់ប្ដូរ ឬផ្លាស់ទីធាតុ ស្លាក និងអត្ថបទ។';
$ec_lang['lpn_field_virtual_tip']='បំពង់និម្មិតមានប្រវែង មាឌ ពេលធ្វើដំណើរ ល្បឿន និងការបាត់បង់ក្បាលទឹកសូន្យ។ អង្កត់ផ្ចិត ភាពរដុប ការបាត់បង់មូលដ្ឋាន និងប្រវែងខាងក្រោមមិនត្រូវបានប្រើទេ។ ពេលសម្អាត វាជាបំពង់ធម្មតាវិញ។';
$ec_lang['lpn_field_virtual_length0']='បំពង់និម្មិត (ប្រវែង = 0)';
$ec_lang['lpn_pane_pasted_by_id']='ជួរដេកដែលបានធ្វើបច្ចុប្បន្នភាព ({updated})។ ជួរដេកដែលបានបន្ថែមទៅបណ្ដាញ ({created})។';
$ec_lang['lpn_pane_pasted_by_id_skipped']='ជួរដេកដែលបានធ្វើបច្ចុប្បន្នភាព ({updated})។ ជួរដេកដែលបានបន្ថែមទៅបណ្ដាញ ({created})។ ក្រឡាដែលមិនបានផ្លាស់ប្ដូរ ({skipped})។';
$ec_lang['lpn_pane_paste_mix']='ជួរដេកក្នុងការបិទភ្ជាប់នេះ ({n})។ ជួរដេកដែលមានលេខសម្គាល់ក្នុងតារាងរួចហើយ ({old})៖ ការបិទភ្ជាប់នឹងជំនួសតម្លៃក្នុងជួរដេកទាំងនោះ។ ជួរដេកដែលមានលេខសម្គាល់ថ្មី ({new})៖ ការបិទភ្ជាប់នឹងបន្ថែមពួកវាទៅខាងក្រោមតារាង។ ចុចបិទភ្ជាប់ដើម្បីធ្វើទាំងពីរ។ ចុចបោះបង់ដើម្បីកុំឲ្យផ្លាស់ប្ដូរអ្វី។';
$ec_lang['lpn_pane_paste_cols_past']='ជួរឈរហួសចុងតារាង ({n}) មិនត្រូវបានបិទភ្ជាប់ទេ។';
$ec_lang['lpn_pane_paste_rows_past']='ជួរដេកហួសចុងតារាង ({n}) មិនត្រូវបានបិទភ្ជាប់ទេ។';
$ec_lang['lpn_field_dem_follow']='ធ្វើតាម DEM';
$ec_lang['lpn_field_dem_follow_tip']='ពេលធីក កម្ពស់ដីត្រូវបានធ្វើបច្ចុប្បន្នភាពពី Mapbox DEM នៅពេលថ្នាំងត្រូវបានដាក់ ឬផ្លាស់ទី និងរាល់ពេលគម្រោងត្រូវបានបើក។ ការវាយកម្ពស់ដកធីកធ្វើតាម DEM។';
$ec_lang['lpn_field_tank_initvol']='មាឌដំបូង';
$ec_lang['lpn_popup_pressure_tank']='ធុងសម្ពាធ {id}';
$ec_lang['lpn_guide_lib_cset_term']='សំណុំច្បាប់ត្រួតពិនិត្យ';
$ec_lang['lpn_guide_lib_cset_def']='<p>ច្បាប់ត្រួតពិនិត្យ និងក្បួនរបស់គម្រោងត្រូវបានរក្សាទុកក្នុងសំណុំច្បាប់ត្រួតពិនិត្យ។ គម្រោងនីមួយៗចាប់ផ្ដើមដោយសំណុំមួយ គឺសំណុំទីមួយ។ នៅខាងលើនៃ <strong>ច្បាប់ត្រួតពិនិត្យ</strong> និង <strong>ក្បួន</strong> ជួរដេក <strong>សំណុំច្បាប់ត្រួតពិនិត្យ</strong> ជ្រើសរើសសំណុំដែលបង្ហាញ និងកែសម្រួល។ ចុច <strong>សំណុំថ្មី</strong> សម្រាប់សំណុំទទេ ឬ <strong>ចម្លងសំណុំ</strong> សម្រាប់ច្បាប់ចម្លងនៃសំណុំដែលបង្ហាញ ដែលជារបៀបបង្កើតរបបប្រតិបត្តិការផ្សេង។ <strong>ប្ដូរឈ្មោះសំណុំ</strong> និង <strong>លុបសំណុំ</strong> ធ្វើសកម្មភាពលើសំណុំដែលបង្ហាញ។ សំណុំទីមួយអាចប្ដូរឈ្មោះបាន ប៉ុន្តែលុបមិនបានទេ។</p><p>ច្បាប់ត្រួតពិនិត្យបើក និងបិទម៉ាស៊ីនបូមដែល <strong>អណ្ដូង</strong> សរសេរជារបស់បណ្ដាញ ដូច្នេះវាអនុវត្តក្នុងគ្រប់សំណុំ ហើយត្រូវបានរាយក្នុងសំណុំនីមួយៗសម្រាប់តែអាន។ សំណុំដែលការដំណើរការប្រើគឺការកំណត់ <strong>សំណុំច្បាប់ត្រួតពិនិត្យ</strong> ក្នុង <strong>ការកំណត់</strong>, <strong>ធារាសាស្ត្រ</strong>។ សេណារីយ៉ូអាចចែងសំណុំផ្ទាល់ខ្លួនរបស់វា ដូចការកំណត់ណាមួយដែរ ហើយ <strong>អ្នកគ្រប់គ្រងតម្លៃផ្ទាល់ខ្លួន</strong> រាយវា។ សេណារីយ៉ូដែលមិនចែងសំណុំណាមួយប្រើសំណុំរបស់សេណារីយ៉ូដែលវាទទួលមរតកពី ហើយ មូលដ្ឋាន ប្រើសំណុំទីមួយ លុះត្រាតែវាចែងសំណុំផ្សេង។ ការលុបសំណុំមួយដកវាចេញពីគ្រប់សេណារីយ៉ូដែលបានចែងវា។ ឯកសារ .inp មានសំណុំច្បាប់ត្រួតពិនិត្យតែមួយ ដូច្នេះការនាំចេញសរសេរសំណុំដែលសេណារីយ៉ូដែលបើកប្រើ ហើយការនាំចូលឯកសារ .inp ដាក់ច្បាប់ត្រួតពិនិត្យរបស់វាក្នុងសំណុំទីមួយ។</p>';
$ec_lang['lpn_guide_prop_virtual_term']='បំពង់និម្មិត';
$ec_lang['lpn_guide_prop_virtual_def']='<p>បំពង់និម្មិតមានប្រវែង មាឌ ពេលធ្វើដំណើរ ល្បឿន និងការបាត់បង់ក្បាលទឹកសូន្យ។ បំពង់មួយជាបំពង់និម្មិតនៅពេលប្រអប់ <strong>បំពង់និម្មិត</strong> របស់វាត្រូវបានធីក ឬនៅពេល <strong>ប្រវែង</strong> របស់វាជា 0។ បន្ទាប់មក <strong>លក្ខណៈសម្បត្តិ</strong> បង្ហាញ <strong>បំពង់និម្មិត (ប្រវែង = 0)</strong>។ ឧបករណ៍ដោះស្រាយដែលមានស្រាប់ចាត់ទុកវាជាការតភ្ជាប់ផ្ទាល់ ហើយរាយការណ៍ល្បឿនរបស់វាជា 0។ EPANET បដិសេធបំពង់ដែលមានប្រវែង 0 ដូច្នេះ EPANET និងឯកសារ .inp ដែលបាននាំចេញទទួលបំពង់ជំនួសប្រវែង 0.01 m ធំជាងបំពង់ធម្មតាធំបំផុតក្នុងគម្រោងពីរដង (1000 mm នៅពេលគ្មាន) ជាមួយកំណត់ចំណាំ ;VIRTUAL: ដែលបើកវាឡើងវិញជាបំពង់និម្មិតនៅទីនេះ។ EPANET ធម្មតាអានបំពង់ជំនួសជាបំពង់ខ្លី និងធំ។</p>';
$ec_lang['lpn_units_convert_q']='បម្លែងតម្លៃបញ្ចូលពី {old} ទៅ {new} ដែរឬទេ?';
$ec_lang['lpn_units_keep']='រក្សា';
$ec_lang['lpn_units_convert_note']='បម្លែងសរសេរលេខនីមួយៗឡើងវិញក្នុងខ្នាតថ្មី ដោយបង្គត់ទៅតាមខ្ទង់ទសភាគដែលបានផ្ដល់ ទទេមានន័យថាមិនបង្គត់។ រក្សាទុកលេខនីមួយៗដូចដែលបានវាយ ហើយអានវាក្នុងខ្នាតថ្មី។ ត្រឡប់ក្រោយស្ដារការបម្លែងវិញ។';
$ec_lang['lpn_units_convert_drawn']='ប្រវែងបំពង់ អង្កត់ផ្ចិតធុងទឹក និងមេគុណជញ្ជាំងនៅដដែលដូចដែលបានវាយ ព្រោះគំនូរស្ថិតក្នុងខ្នាតប្រវែង។ ប៊ូតុងរក្សាបកស្រាយលេខទាំងនោះក្នុងខ្នាតថ្មី។ ដើម្បីបម្លែងវាជាមួយគំនូរ សូមជ្រើសរើស ឯកសារ, បម្លែងជា។';
$ec_lang['lpn_units_length_stayed']='ខ្នាតប្រវែងនៅតែជា {unit}។';
$ec_lang['lpn_field_pump_power']='ថាមពលម៉ាស៊ីនបូម';
$ec_lang['lpn_units_scn_settings']='ការកំណត់ដែលត្រូវបានជំនួសក្នុងសេណារីយ៉ូ';
$ec_lang['lpn_units_zero_warn']='⚠ មានតម្លៃ ({n}) ដែលនឹងត្រូវបានបម្លែងទៅ 0។';
$ec_lang['lpn_morph_exploded']='ការប្ដូរប្រភេទបានបំបែក {ids} ទៅជាធាតុធម្មតា ដូចការបំបែកដែរ។ ត្រឡប់ក្រោយស្ដារវាវិញ។';
$ec_lang['lpn_assembly_exploded']='បានបំបែក {id} ទៅជាធាតុធម្មតា។ ត្រឡប់ក្រោយស្ដារវាវិញ។';
$ec_lang['lpn_assembly_deleted']='បានលុប {id} ជាមួយ {parts}។ ត្រឡប់ក្រោយស្ដារវាវិញ។';
$ec_lang['lpn_edit_reverse']='ត្រឡប់ទិសដៅ';
$ec_lang['lpn_reverse_off_tip']='ជ្រើសរើសបំពង់ ម៉ាស៊ីនបូម ឬវ៉ាល់មួយជាមុនសិន។';
$ec_lang['lpn_reverse_none']='ជ្រើសរើសបំពង់ ម៉ាស៊ីនបូម ឬវ៉ាល់យ៉ាងតិចមួយជាមុនសិន។';
$ec_lang['lpn_reverse_done']='តំណដែលបានត្រឡប់ទិស៖ {n}។';
$ec_lang['lpn_reverse_cv']='ឥឡូវវ៉ាល់ពិនិត្យអនុញ្ញាតលំហូរទៅទិសផ្ទុយ៖ {n}។';
$ec_lang['lpn_reverse_skipped']='មិនបានត្រឡប់ទិស៖ {n} (ជាផ្នែកនៃម៉ាស៊ីនបូម+ វ៉ាល់+ ឬអណ្ដូង)។';
$ec_lang['lpn_pick_chooser_label']='ជ្រើសរើសធាតុមួយនៅទីនេះ';
$ec_lang['lpn_paste_skip_pattern']='មិនបានបិទភ្ជាប់៖ {n} (លំនាំមិននៅក្នុងគម្រោងនេះទេ)។';
$ec_lang['lpn_pgraph_which']='គូរក្រាបធាតុរងមួយណា?';
$ec_lang['lpn_wtg_export_lost_scenario']='សេណារីយ៉ូ {ids} មិនត្រូវបានសរសេរទេ៖ {value}';
$ec_lang['lpn_wtg_export_scn_root']='វាជាមូលដ្ឋានមួយផ្សេងទៀត ហើយមានតែកូនរបស់មូលដ្ឋានប៉ុណ្ណោះដែលត្រូវបានសរសេរ។';
$ec_lang['lpn_wtg_export_scn_nested']='មានតែកូនរបស់មូលដ្ឋានប៉ុណ្ណោះដែលត្រូវបានសរសេរ។';
$ec_lang['lpn_wtg_export_scn_switching']='ម៉ាស៊ីនបូម និងច្បាប់ត្រួតពិនិត្យរបស់វាប្ដូរនៅពេលខុសពីក្នុងមូលដ្ឋាន ហើយឯកសារចែងតែកាលវិភាគប្ដូររបស់មូលដ្ឋានប៉ុណ្ណោះ។';
$ec_lang['lpn_wtg_export_scn_what_assets']='ធាតុដែលបានបន្ថែម ឬដកចេញ';
$ec_lang['lpn_wtg_export_scn_what_demand_rows']='ចំនួនតម្រូវការ ឬលំនាំតម្រូវការ';
$ec_lang['lpn_wtg_export_scn_what_pv_elev']='កម្ពស់នៅម៉ាស៊ីនបូម ឬវ៉ាល់';
$ec_lang['lpn_wtg_export_scn_what_file']='ការកំណត់គម្រោង';
$ec_lang['lpn_wtg_export_scn_what_other']='លក្ខណៈសម្បត្តិផ្សេងទៀត';
$ec_lang['lpn_wtg_export_scn_unreadable']='មិនអាចអានបណ្ដាញរបស់វាបានទេ។';
$ec_lang['lpn_wtg_export_scn_name']='ឈ្មោះរបស់វាត្រូវបានប្រើរួចហើយដោយសេណារីយ៉ូ ឬជម្រើសជំនួសក្នុងឯកសារ។';
$ec_lang['lpn_wtg_export_scn_layout']='ឯកសារពុម្ពគ្មានជួរដេកសម្រាប់ឲ្យវាចម្លង ដូច្នេះគ្មានកន្លែងសរសេរវាទេ។';
$ec_lang['lpn_wtg_export_scn_unsupported']='វាខុសពីមូលដ្ឋានក្នុងលក្ខណៈសម្បត្តិដែលការនាំចេញនេះមិនសរសេរ៖ {value}។';
$ec_lang['lpn_wtg_export_scn_rule']='សេណារីយ៉ូត្រូវបានសរសេរតែនៅពេលវាខុសពីមូលដ្ឋានក្នុងអង្កត់ផ្ចិតបំពង់ ភាពរដុបបំពង់ កម្ពស់ថ្នាំង ឬតម្រូវការថ្នាំងប៉ុណ្ណោះ។';
$ec_lang['lpn_wtg_export_scn_autolength']='វាប្ដូរកម្ពស់ថ្នាំង ហើយប្រវែងនៃបំពង់ដែលតាមគំនូរ ({value}) ប្ដូរតាមវា។ សូមវាយប្រវែងទាំងនោះដើម្បីសរសេរសេណារីយ៉ូនេះ។';
$ec_lang['lpn_wtg_export_scn_what_auto_length']='ប្រវែងនៃបំពង់ដែលតាមគំនូរ';
$ec_lang['lpn_wtg_export_holds_children']='វាមានសេណារីយ៉ូមូលដ្ឋាន និងជាកូនរបស់មូលដ្ឋាន សេណារីយ៉ូ ({n})៖ {scenarios}។';
$ec_lang['lpn_inp_drop_assembly']='ឯកសារដាក់ម៉ាស៊ីនបូមទាំងនេះជាក្រុមជាមួយថ្នាំងដែលមិនមាន ដូច្នេះក្រុមមិនត្រូវបានស្ដារទេ។ ថ្នាំង និងម៉ាស៊ីនបូមផ្សេងទៀតត្រូវបាននាំចូលជាធាតុធម្មតា។';
$ec_lang['lpn_inp_drop_assembly_id']='ក្រុមទាំងនេះមានលេខសម្គាល់ដូចក្រុមមួយផ្សេងទៀត ដូច្នេះវាមិនត្រូវបានស្ដារទេ។ ថ្នាំង និងតំណរបស់វាត្រូវបាននាំចូលជាធាតុធម្មតា។';
$ec_lang['lpn_inp_drop_assembly_kind']='ក្រុមទាំងនេះយោងទៅធាតុមួយដែលមិនមែនជាប្រភេទដែលក្រុមត្រូវការ ដូចជាម៉ាស៊ីនបូមដែលមិនមែនជាម៉ាស៊ីនបូម ឬធុងទឹកដែលមិនមែនជាធុងទឹក ដូច្នេះវាមិនត្រូវបានស្ដារទេ។ ថ្នាំង និងតំណរបស់វាត្រូវបានរក្សាទុកជាធាតុធម្មតា។';
$ec_lang['lpn_inp_drop_assembly_malformed']='បន្ទាត់ ;ASSEMBLY ទាំងនេះមិនមែនជាទម្រង់ដែលទំព័រនេះសរសេរទេ ដូច្នេះគ្មានក្រុមណាត្រូវបានស្ដារពីពួកវាទេ។';
$ec_lang['lpn_inp_drop_well_tank']='ទាំងនេះជាអណ្ដូងមួយចំណុចមានធុងទឹក ជាទម្រង់ដែលទំព័រនេះលែងគូរ។ អាងស្តុក វ៉ាល់ការធ្លាក់កម្រិតទឹក ម៉ាស៊ីនបូម ភ្ជាប់រាង T បំពង់និម្មិត និងធុងទឹករបស់វាត្រូវបានរក្សាទុកជាធាតុធម្មតា ហើយច្បាប់ត្រួតពិនិត្យម៉ាស៊ីនបូមរបស់វាជាច្បាប់ត្រួតពិនិត្យធម្មតា។';
$ec_lang['lpn_inp_drop_missing_default_pattern']='ជម្រើស Pattern នៃឯកសារនេះយោងទៅលំនាំមួយដែលឯកសារមិនបានកំណត់។ EPANET មិនអនុវត្តលំនាំណាមួយលើតម្រូវការដែលមិនបានចែង ដូច្នេះតម្រូវការទាំងនោះថេរ ហើយទំព័រនេះធ្វើដូចគ្នា។';
$ec_lang['lpn_settings_elev_source_follow']='Mapbox DEM ជាមួយធ្វើតាម DEM';
$ec_lang['lpn_follow_kept']='Mapbox DEM មិនត្រូវបានអានសម្រាប់ថ្នាំងទាំងនេះទេ ដែលរក្សាកម្ពស់របស់វា៖ {ids}។';
$ec_lang['lpn_follow_unavailable']='ធ្វើតាម DEM ត្រូវការគម្រោងភូមិសាស្ត្រ និង Mapbox DEM ដែលមិនមាននៅទីនេះ។';
$ec_lang['lpn_follow_opened']='កម្ពស់ដែលបានធ្វើបច្ចុប្បន្នភាពពី Mapbox DEM ដោយធ្វើតាម DEM៖ {n}។';
$ec_lang['lpn_pane_paste_units_asis']='ក្បាលជួរដែលមានខ្នាតខុសគ្នា៖ {cols}។ លេខត្រូវបានយកដូចដែលបានវាយ ក្នុងខ្នាតរបស់គម្រោងនេះ។';
$ec_lang['lpn_pane_paste_refs_unknown']='លំនាំដែលមិនមាននៅក្នុងគម្រោងនេះ៖ {ids}។ ក្រឡាទាំងនោះមិនត្រូវបានផ្លាស់ប្ដូរទេ។';
$ec_lang['lpn_settings_control_set']='សំណុំច្បាប់ត្រួតពិនិត្យ';
$ec_lang['lpn_settings_control_set_tip']='ច្បាប់ត្រួតពិនិត្យ និងក្បួនដែលសេណារីយ៉ូនេះដំណើរការ។ សំណុំច្បាប់ត្រួតពិនិត្យត្រូវបានបង្កើតក្នុងបណ្ណាល័យ ក្រោមច្បាប់ត្រួតពិនិត្យ។';
$ec_lang['lpn_ctlset_new']='សំណុំថ្មី';
$ec_lang['lpn_ctlset_new_tip']='បង្កើតសំណុំច្បាប់ត្រួតពិនិត្យទទេ។';
$ec_lang['lpn_ctlset_new_prompt']='ឈ្មោះនៃសំណុំច្បាប់ត្រួតពិនិត្យថ្មី។';
$ec_lang['lpn_ctlset_copy']='ចម្លងសំណុំ';
$ec_lang['lpn_ctlset_copy_tip']='បង្កើតច្បាប់ចម្លងនៃសំណុំច្បាប់ត្រួតពិនិត្យដែលបង្ហាញ ដើម្បីកែប្រែវា។';
$ec_lang['lpn_ctlset_copy_prompt']='ឈ្មោះនៃច្បាប់ចម្លងរបស់សំណុំច្បាប់ត្រួតពិនិត្យ {name}។';
$ec_lang['lpn_ctlset_rename']='ប្ដូរឈ្មោះសំណុំ';
$ec_lang['lpn_ctlset_rename_tip']='ផ្លាស់ប្ដូរឈ្មោះនៃសំណុំច្បាប់ត្រួតពិនិត្យដែលបង្ហាញ។ សេណារីយ៉ូដែលប្រើវាតាមឈ្មោះថ្មី។';
$ec_lang['lpn_ctlset_rename_prompt']='ឈ្មោះថ្មីសម្រាប់សំណុំច្បាប់ត្រួតពិនិត្យ {name}។';
$ec_lang['lpn_ctlset_delete']='លុបសំណុំ';
$ec_lang['lpn_ctlset_delete_tip']='លុបសំណុំច្បាប់ត្រួតពិនិត្យដែលបង្ហាញ ជាមួយច្បាប់ត្រួតពិនិត្យ និងក្បួនរបស់វា។';
$ec_lang['lpn_ctlset_delete_first_tip']='សំណុំច្បាប់ត្រួតពិនិត្យទីមួយមិនអាចលុបបានទេ។ ឈ្មោះរបស់វាអាចផ្លាស់ប្ដូរបាន។';
$ec_lang['lpn_ctlset_delete_confirm']='លុបសំណុំច្បាប់ត្រួតពិនិត្យ {name} និងបន្ទាត់នៃច្បាប់ត្រួតពិនិត្យ និងក្បួនដែលវាមាន ({n}) មែនទេ?';
$ec_lang['lpn_ctlset_delete_users']='សេណារីយ៉ូទាំងនេះបានចែងវា ហើយនឹងប្រើសំណុំដែលវាទទួលមរតកជំនួស៖ {list}។';
$ec_lang['lpn_ctlset_name_empty']='សំណុំច្បាប់ត្រួតពិនិត្យត្រូវការឈ្មោះ។';
$ec_lang['lpn_ctlset_name_taken']='សំណុំច្បាប់ត្រួតពិនិត្យឈ្មោះ {name} មានរួចហើយ។';
$ec_lang['lpn_ctlset_import']='សំណុំច្បាប់ត្រួតពិនិត្យផ្សេងទៀត';
$ec_lang['lpn_ctlset_import_renamed']='បានប្ដូរឈ្មោះ ព្រោះគម្រោងនេះមានសំណុំឈ្មោះដូចគ្នារួចហើយ៖ {names}។';
$ec_lang['lpn_ctlset_runs_note']='សេណារីយ៉ូដែលបើកប្រើ {name} មិនមែនសំណុំដែលបង្ហាញទេ។';
$ec_lang['lpn_ctlset_load_renamed']='សំណុំច្បាប់ត្រួតពិនិត្យទាំងនេះមានឈ្មោះដូចសំណុំមួយផ្សេងទៀត ដូច្នេះវាត្រូវបានប្ដូរឈ្មោះ៖ {names}។';
$ec_lang['lpn_ctlset_missing']='⚠ គ្មានសំណុំច្បាប់ត្រួតពិនិត្យឈ្មោះ {name} ទេ។ សំណុំដែលដំណើរការគឺ {used}។';
$ec_lang['lpn_ctlset_import_made']='សំណុំច្បាប់ត្រួតពិនិត្យទីមួយក្នុងឯកសារមានឈ្មោះ {name}។ គម្រោងនេះគ្មានសំណុំឈ្មោះនោះទេ ដូច្នេះវាត្រូវបាននាំចូលជាសំណុំថ្មី។';
$ec_lang['lpn_field_pump_power_kw']='ថាមពល (kW)';
$ec_lang['lpn_field_pump_power_hp']='ថាមពល (hp)';
$ec_lang['lpn_field_pump_power_tip']='ថាមពលថេរដែលម៉ាស៊ីនបូមផ្ដល់ឲ្យទឹកត្រង់លំហូរណាក៏ដោយ (ការកំណត់ POWER របស់ EPANET សម្រាប់ម៉ាស៊ីនបូម)។ សេះអំណាច (hp) សម្រាប់ខ្នាតលំហូរអាមេរិក ហើយគីឡូវ៉ាត់ (kW) សម្រាប់ខ្នាតផ្សេង។ ម៉ាស៊ីនបូមចែងថាមពល ឬខ្សែកោងក្បាលទឹក ការបញ្ចូលមួយសម្អាតមួយទៀត។';
$ec_lang['lpn_inp_drop_pump_power_invalid']='ម៉ាស៊ីនបូមទាំងនេះចែងថាមពលដែលមិនមែនជាលេខធំជាងសូន្យ។ EPANET បដិសេធឯកសារបែបនេះ។ អត្ថបទត្រូវបានរក្សាទុកដូចដែលបានសរសេរ ហើយម៉ាស៊ីនបូមត្រូវបានបដិសេធនៅពេលដោះស្រាយបណ្ដាញ រហូតដល់អ្នកចែងថាមពល ឬខ្សែកោងក្បាលទឹក។';
$ec_lang['lpn_diag_pump_power_invalid']='ថាមពលរបស់ម៉ាស៊ីនបូមទាំងនេះមិនមែនជាលេខធំជាងសូន្យទេ។ សូមចែងថាមពលធំជាងសូន្យ ឬជ្រើសរើសខ្សែកោងក្បាលទឹក៖';
$ec_lang['lpn_inp_drop_pump_power_curve']='ម៉ាស៊ីនបូមទាំងនេះចែងទាំងថាមពល និងខ្សែកោងក្បាលទឹក។ ដូចក្នុង EPANET ដែលចែងចុងក្រោយត្រូវបានរក្សាទុក ហើយមួយទៀតត្រូវបានទុកចោល។';
$ec_lang['lpn_crit_nosupply']='ត្រូវបានទុកចោលដោយគ្មានការផ្គត់ផ្គង់';
$ec_lang['lpn_diag_well_no_curve']='អណ្ដូងទាំងនេះត្រូវការខ្សែកោងការធ្លាក់កម្រិតទឹក និងខ្សែកោងក្បាលទឹកម៉ាស៊ីនបូម។ ជ្រើសរើសទាំងពីរក្នុងប្រអប់លក្ខណៈសម្បត្តិរបស់អណ្ដូងនីមួយៗ៖';
$ec_lang['lpn_diag_well_levels']='អណ្ដូងទាំងនេះត្រូវការកម្រិតបើកម៉ាស៊ីនបូមទាបជាងកម្រិតបិទម៉ាស៊ីនបូម ទាំងពីរនៅចន្លោះជម្រៅអប្បបរមា និងអតិបរមារបស់ធុងទឹក។ កែវាក្នុងប្រអប់លក្ខណៈសម្បត្តិរបស់អណ្ដូងនីមួយៗ៖';
$ec_lang['lpn_field_well_pump_on']='បើកម៉ាស៊ីនបូមពេលក្រោម';
$ec_lang['lpn_field_well_pump_on_tip']='ជម្រៅធុងទឹកដែលក្រោមនោះម៉ាស៊ីនបូមចាប់ផ្ដើម។ ទុកទទេទាំងពីរបើមិនត្រូវការការត្រួតត្រាស្វ័យប្រវត្តិ។ អណ្ដូងសរសេរវា និងកម្រិតបិទម៉ាស៊ីនបូមជាច្បាប់ត្រួតពិនិត្យពីរលើម៉ាស៊ីនបូម ដែលបង្ហាញក្នុងប្រអប់បណ្ណាល័យ ក្រោមច្បាប់ត្រួតពិនិត្យ។';
$ec_lang['lpn_field_well_pump_off']='បិទម៉ាស៊ីនបូមពេលលើស';
$ec_lang['lpn_field_well_pump_off_tip']='ជម្រៅធុងទឹកដែលលើសពីនោះម៉ាស៊ីនបូមឈប់។ វាត្រូវតែធំជាងកម្រិតបើកម៉ាស៊ីនបូម ហើយទាំងពីរត្រូវស្ថិតនៅចន្លោះជម្រៅអប្បបរមា និងអតិបរមារបស់ធុងទឹក។';
$ec_lang['lpn_field_well_pt_on_tip']='សម្ពាធរង្វាស់ដែលក្រោមនោះម៉ាស៊ីនបូមចាប់ផ្ដើម។ វាត្រូវបានរក្សាទុកជាក្បាលសម្ពាធ (កម្រិតទឹកក្នុងធុង) ក្នុងច្បាប់ត្រួតពិនិត្យម៉ាស៊ីនបូមក្នុងប្រអប់បណ្ណាល័យ ក្រោមច្បាប់ត្រួតពិនិត្យ។';
$ec_lang['lpn_field_well_pt_off_tip']='សម្ពាធរង្វាស់ដែលលើសពីនោះម៉ាស៊ីនបូមឈប់។ វាត្រូវតែធំជាងសម្ពាធបើកម៉ាស៊ីនបូម។';
$ec_lang['lpn_field_well_pt_empty']='សម្ពាធពេលទទេ';
$ec_lang['lpn_field_well_pt_empty_tip']='សម្ពាធរង្វាស់នៃបរិមាណខ្យល់ពេលធុងគ្មានទឹក គឺសម្ពាធបញ្ចូលមុន។ ទុកទទេសម្រាប់ទាបជាងសម្ពាធបើកម៉ាស៊ីនបូម 2 psi។';
$ec_lang['lpn_field_well_pt_volume']='មាឌធុងសរុប';
$ec_lang['lpn_field_well_pt_volume_tip']='មាឌសរុបនៃធុង ទឹក និងខ្យល់រួមគ្នា។ ទំហំធុងដំបូងគឺ 20 ហ្គាឡុង (2.7 ហ្វីតគូប) ឬ 76 លីត្រ (0.076 ម៉ែត្រគូប) ជាទំហំទូទៅសម្រាប់ផ្ទះតែមួយ។ អណ្ដូងសរសេរខ្សែកោងមាឌរបស់ធុងពីមាឌនេះ សម្ពាធទាំងនោះ និងច្បាប់ប៊យល៍ ដោយយកសម្ពាធបរិយាកាសជា 14.7 psi។';
$ec_lang['lpn_field_well_pt_on_head']='ក្បាលសម្ពាធបើកម៉ាស៊ីនបូម';
$ec_lang['lpn_field_well_pt_off_head']='ក្បាលសម្ពាធបិទម៉ាស៊ីនបូម';
$ec_lang['lpn_field_well_pt_head_tip']='សម្ពាធបើក ឬបិទម៉ាស៊ីនបូមជាក្បាលទឹក។ វាជាកម្រិតទឹកក្នុងធុង ដែលបង្កឲ្យច្បាប់ត្រួតពិនិត្យម៉ាស៊ីនបូមដំណើរការ។';
$ec_lang['lpn_tank_associated']='ភ្ជាប់ជាមួយអណ្ដូង {id}។ ផ្លាស់ប្ដូរមាឌ និងលក្ខណៈសម្បត្តិត្រួតត្រានៅទីនោះ។';
$ec_lang['lpn_diag_demand_pattern_refused']='ថ្នាំងទាំងនេះយោងទៅលំនាំតម្រូវការដែលមិនមាន។ ជ្រើសរើសលំនាំដែលមានក្នុងបណ្ណាល័យ ឬសម្អាតលំនាំ ក្នុងប្រអប់លក្ខណៈសម្បត្តិនីមួយៗ៖';
