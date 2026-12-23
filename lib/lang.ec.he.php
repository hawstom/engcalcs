<?php

// All missing text declarations will fall back to English.

$ec_lang['u_depthFrac']='חלק';
$ec_lang['u_depthPercent']='%';
$ec_lang['u_ft2']='ft^2';
$ec_lang['u_ft3ps']='cfs';
$ec_lang['u_ft']='ft';
$ec_lang['u_fth2o']='ft H2O';
$ec_lang['u_ftps']='ft/sec';
$ec_lang['u_gpm']='gpm';
$ec_lang['u_gradePercent']='% עלייה/מרחק אופקי';
$ec_lang['u_grade']='עלייה/מרחק אופקי';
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
$ec_lang['u_bar']='בר';
$ec_lang['u_kgfcm2']='קג"כ/סמ"ר';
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
$ec_lang['menu_brand']='מחשבוני HawsEDC';
$ec_lang['menu_main_hydraulics']='הידרוליקה';
$ec_lang['menu_help']='עזרה';
$ec_lang['menu_libre']='תוכנה חופשית';
$ec_lang['template_welcome']='השאירו את פחדיכם בדלת; כאן מדברים אהבה. אתם לא הורסים הכול. נהנו גם מ<a target="_blank" href="https://hawsedc.com/download.php">כלי ה-AutoCAD החינמיים של HawsEDC.</a>';
$ec_lang['template_feedback']='האם תוכלו להציע ניסוח טוב יותר לטקסט שבעמוד הזה, או כל דבר אחר? רוצים לעזור, או ללמוד ליצור כלים כאלה? אנא צרו איתי קשר.';
$ec_lang['template_printable_title']='אזור כותרת להדפסה';
$ec_lang['template_printable_subtitle']='אזור כותרת משנה להדפסה';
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
$ec_lang['consent_body']='האם נוכל לשמור קוד אקראי בדפדפן זה, כדי שלא נספור אתכם שוב? הקוד נוצר ברגע זה, אינו אומר דבר עליכם או על המכשיר שלכם, ואינו רושם דבר ממה שאתם מזינים.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_time_run_tip']='פתרו רשת זו בכל צעד זמן הידראולי.';
$ec_lang['consent_accept']='אשר בקשה זו';
$ec_lang['consent_accept_all']='אשר תמיד';
$ec_lang['consent_decline']='דחה תמיד';
$ec_lang['consent_current_granted']='אישרתם זאת. דפדפן זה שומר קוד אקראי כדי שנוכל לספור אותו.';
$ec_lang['consent_current_denied']='דחית זאת. איננו שומרים דבר כדי להגביל את הרישום עבור פרופיל דפדפן זה.';
$ec_lang['consent_region_label']='הבחירה שלכם לגבי קוד הספירה.';
$ec_lang['consent_settings_link']='הגדרות עוגיות';
$ec_lang['privacy_link']='הצהרת פרטיות';
$ec_lang['terms_link']='תנאי שימוש';
$ec_lang['index_main_title']='מחשבוני הנדסה חינמיים מקוונים';
$ec_lang['index_meta_desc_plain']='מחשבוני הנדסה הידראולית חינמיים לצינורות, תעלות, שפיכונים והשקיה. הם פועלים בדפדפן שלכם, עובדים גם ללא חיבור לאינטרנט, וזמינים ב-27 שפות.';
$ec_lang['calc_set_units']='הגדרת יחידות';
$ec_lang['calc_set_units_tip']='קובע את היחידה של כל השדות בבת אחת. לא הרסני: המספרים שהקלדתם נשארים בדיוק כפי שהם, וכל אחד מהם נקרא כעת ביחידה החדשה. 6 נשאר 6, אך כעת פירושו 6 אינץ׳ במקום 6 מילימטר.';
$ec_lang['calc_units_us']='US';
$ec_lang['calc_units_si']='SI';
$ec_lang['calc_defaults']='אפס לברירת מחדל';
$ec_lang['calc_defaults_confirm']='האם לאפס את המחשבון לערכי ברירת המחדל?';
$ec_lang['points_data_note']='(או העתק/הדבק באמצעות אזור הנתונים)';
$ec_lang['points_data_heading']='נתוני מחשבון<br />(השתמשו ב"העתק" כדי לראות את התבנית)';
$ec_lang['points_data_points_heading']='נתוני נקודות<br />(השתמשו ב"העתק" כדי לראות את התבנית)';
$ec_lang['points_data_copy']='העתק';
$ec_lang['points_data_paste']='הדבק';
$ec_lang['points_data_msg_line']='לא הודבק דבר. את שורה {n} לא ניתן היה לקרוא כתחנה ורום.';
$ec_lang['points_data_msg_none']='לא הודבק דבר. לא נמצאו זוגות של תחנה ורום.';
$ec_lang['calc_inputs']='נתוני קלט';
$ec_lang['calc_results']='תוצאות:';
$ec_lang['view_hide_line']='הסתר שורה זו';
$ec_lang['view_printable']='גרסה להדפסה (טען מחדש לשחזור)';
$ec_lang['ec_name_label']='שמור חישוב זה:';
$ec_lang['ec_name_placeholder']='שם';
$ec_lang['ec_name_tip']='שמירת הערכים האלה בכתובת עם סימניה, אחזור מהיסטוריה, ושיתוף';
$ec_lang['calc_copy_link']='העתק קישור';
$ec_lang['ec_related_calcs']='מחשבונים קשורים:';
$ec_lang['calc_copy_link_done']='הועתק!';
// Darcy-Weisbach. See mphl_ for missing text.
$ec_lang['dw_main_menu']='אובדן לחץ בצינור — Darcy-Weisbach';
$ec_lang['dw_main_title']='מחשבון אובדן לחץ בצינור Darcy-Weisbach — חינם מקוון';
$ec_lang['dw_main_desc']='אובדן לחץ בצינור Darcy-Weisbach בקוטר, גסות וספיקה נתונים';
$ec_lang['dw_roughness']='e';
$ec_lang['dw_roughness_tip']='גובה חספוס מוחלט, e, של דופן הצינור. ערכים אופייניים: פלדה (חדשה) 0.046 מ״מ, פלדה (משומשת) 0.15 מ״מ, HDPE 0.003 מ״מ, PVC/uPVC 0.0015 מ״מ, בטון 0.3–3 מ״מ.';
$ec_lang['dw_kinematic_viscosity']='<span class="ec-help" title="1×10⁻⁶ m²/s למים נקיים ב-20°C">צמיגות קינמטית, ν <span class="ec-tip">?</span></span>';
$ec_lang['dw_kinematic_viscosity_short']='צמיגות קינמטית, ν';
$ec_lang['dw_kinematic_viscosity_tip']='1×10⁻⁶ m²/s למים נקיים ב-20°C';
$ec_lang['dw_reynolds_number']='מספר Reynolds, Re';
$ec_lang['dw_flow_regime']='משטר זרימה';
$ec_lang['dw_regime_laminar']='למינרי';
$ec_lang['dw_regime_transitional']='מעברי';
$ec_lang['dw_regime_turbulent']='סוער';
$ec_lang['dw_friction_factor_method']='שיטת מקדם החיכוך';
$ec_lang['dw_friction_factor']='מקדם חיכוך, f';
// Hazen-Williams. See mphl_ for missing text.
$ec_lang['hw_main_menu']='אובדן לחץ בצינור — Hazen-Williams';
$ec_lang['hw_main_title']='מחשבון אובדן לחץ בצינור Hazen-Williams — חינם מקוון';
$ec_lang['hw_main_desc']='אובדן לחץ בצינור Hazen-Williams בקוטר, גסות וספיקה נתונים';
$ec_lang['hw_hgl_1']='HGL מורד';
$ec_lang['hw_hgl_2']='HGL מעלה';
$ec_lang['hw_elev_up']='רום מעלה';
$ec_lang['hw_pressure_up']='לחץ מעלה';
$ec_lang['hw_elev_down']='רום מורד';
$ec_lang['hw_pressure_down']='לחץ מורד';
$ec_lang['hw_pressure_check']='בדיקת לחץ';
$ec_lang['hw_pressure_ok_short']='לחץ חיובי';
$ec_lang['hw_pressure_neg_short']='לחץ שלילי';
$ec_lang['hw_pressure_neg']='לחץ המורד נמוך מאפס. קו העומד ההידראולי (HGL) יורד מתחת לצינור, כך שהצינור לא יזרום מלא, וייתכן שתוצאה זו אינה תקפה.';
$ec_lang['hw_roughness']='מקדם Hazen-Williams, C';
$ec_lang['hw_note_1']='<dl><dt>מחשבון זה אינו מדמה את פרופיל הצינור בין שני הקצוות.</dt><dd>הוא משתמש רק בגבהים במעלה ובמורד שהזנת. אם הקרקע עולה גבוה יותר משני הקצוות באמצע המסלול, הלחץ באותה נקודה גבוהה נמוך מכל לחץ המדווח כאן. הפעל את המחשבון שוב עבור האורך מהקצה במעלה ועד לנקודה הגבוהה כדי לבדוק זאת.</dd><dd>במקום שבו קו העומד ההידראולי (HGL) יורד מתחת לצינור, המים נמצאים בלחץ שלילי. אוויר משתחרר מהתמיסה, צינור דק-דופן עלול לקרוס, ומי תהום מזוהמים עלולים להישאב פנימה דרך המפרקים. שמור על לחץ חיובי לאורך כל הקו, ושקול התקנת שסתום אוויר בכל נקודה גבוהה.</dd><dt>לחץ המעלה הוא תנאי גבול שאתה מספק.</dt><dd>קרא אותו ממד לחץ, ממפלס המים במיכל (גובה המים מעל הצינור), או מעקומת משאבה. משאבה מספקת לחץ נמוך יותר ככל שהספיקה עולה, לכן השתמש בנקודה על העקומה המתאימה לספיקה שהוזנה למעלה.</dd><dt>סכם בעצמך את מקדמי ההפסד המקומי.</dt><dd>סכם את ערכי ה-K עבור כל שסתום, עיקול, מסתעף, מד ספיקה וכניסה בקו, והזן את הסכום. עקוב אחר הקישור בשדה זה לערכים טיפוסיים. בקו הולכה ראשי וארוך הפסדים אלה קטנים לעומת החיכוך, אך בצנרת קצרה בתחנה הם עשויים להוות את רוב ההפסד.</dd></dl>';
// Manning Irregular
$ec_lang['mi_menu']='תעלה בעלת חתך לא סדיר — Manning';
$ec_lang['mi_main_title']='מחשבון תעלה בעלת חתך לא סדיר לפי Manning — חינם מקוון';
$ec_lang['mi_main_desc']='זרימה אחידה בתעלה בעלת חתך לא סדיר לפי נוסחת Manning';
$ec_lang['mi_waterSurfaceElevation']='רום מפלס המים';
$ec_lang['mi_q_617']='<span class="ec-help" title="הספיקה המורכבת, Q, המחושבת באמצעות מקדם n מורכב לכל אזור, בהתאם למשוואה 6-17 של Chow (בהנחת מהירויות שוות)">Q <span class="ec-tip">?</span></span>';
$ec_lang['mi_xSecPoints']='נקודות חתך רוחב';
$ec_lang['mi_groupPoint']='נקודה';
$ec_lang['mi_groupSegment']='קטע';
$ec_lang['mi_groupRegion']='אזור';
$ec_lang['mi_station']='פיקטה';
$ec_lang['mi_elevation']='רום';
$ec_lang['mi_n']='n';
$ec_lang['mi_is_bank']='R<sub>h</sub>, Q<br />גבול<br />בין אזורים<br />(גדה)';
$ec_lang['mi_tau']='מאמץ<br />גזירה<br />תחתון<br />τ';
$ec_lang['mi_t']='T';
$ec_lang['mi_pw']='P<sub>w</sub>';
$ec_lang['mi_a']='A';
$ec_lang['mi_rh']='R<sub>h</sub>';
$ec_lang['mi_n617']='n<br />מורכב';
$ec_lang['mi_v617']='v';
$ec_lang['mi_fr617']='Fr';
$ec_lang['mi_hv617']='h<sub>v</sub>';
$ec_lang['mi_q617']='Q';
$ec_lang['mi_notes_1_term']='n מורכב';
$ec_lang['mi_notes_1_def']='מחשבון זה פועל לפי מדריך העיון (Reference Manual) של HEC-RAS בחישוב n מורכב לכל אזור, בהתאם ל-Chow 1959, עמוד 136, משוואה 6-17 (ולא 6-18).';


$ec_lang['mi_notes_2_term']='חיפוי סלע';
$ec_lang['mi_notes_2_def']='לתכנון חיפוי סלע יש להשתמש במחשבון תעלה טרפזואידית לפי Manning. מחשבון זה (תעלה בעלת חתך לא סדיר) מתאים יותר לחתכים טבעיים.';
// Manning Pipe Flow
$ec_lang['mpf_main_menu']='זרימה בצינור — Manning';
$ec_lang['mpf_main_title']='מחשבון זרימה בצינור לפי Manning — חינם מקוון';
$ec_lang['mpf_main_desc']='זרימה אחידה בצינור לפי נוסחת Manning בשיפוע ועומק נתונים';
$ec_lang['mpf_pipe_diameter']='קוטר הצינור, d<sub>0</sub>';
$ec_lang['mpf_manningRoughness']='מקדם החספוס של Manning, n';
$ec_lang['mpf_friction_slope']='<a target="_blank" href="../frictionslope.php">שיפוע חיכוך, S<sub>f</sub></a><span class="ec-help" title="לעתים שווה לשיפוע הצינור. עקוב אחר הקישור להסבר (באנגלית בלבד)."><span class="ec-tip">?</span></span>';
$ec_lang['mpf_depth_ratio']='עומק זרימה יחסי, y/d<sub>0</sub>';
$ec_lang['mpf_flow']='ספיקה, Q';
$ec_lang['mpf_flow_tip']='הזרימה והעומק מחושבים עבור צינור ארוך אינסופית. כדי להכניס זרימה זו בפועל לצינור, ייתכן שיידרש עומק מים גבוה יותר במעלה הזרם. ראו הערות למטה לפרטים ולסרטון הדרכה.';
$ec_lang['mpf_velocity']='מהירות, v';
$ec_lang['mpf_velocity_head']='<span class="ec-help" title="אנרגיה קינטית כגובה עמוד מים, v²/2g">עומד מהירות, h<sub>v</sub> <span class="ec-tip">?</span></span>';
$ec_lang['mpf_flow_area']='שטח זרימה, A';
$ec_lang['mpf_pipe_area']='שטח הצינור, A<sub>0</sub>';
$ec_lang['mpf_area_ratio']='שטח יחסי, A/A<sub>0</sub>';
$ec_lang['mpf_wetted_perimeter']='היקף רטוב, P<sub>w</sub>';
$ec_lang['mpf_hydraulic_radius']='רדיוס הידראולי, R<sub>h</sub>';
$ec_lang['mpf_top_width']='רוחב פני הנוזל, T';
$ec_lang['mpf_froude_number']='מספר Froude, Fr';
$ec_lang['mpf_shear_stress']='מאמץ גזירה ממוצע, τ';
$ec_lang['mpf_full_flow']='זרימה מלאה, Q<sub>0</sub>';
$ec_lang['mpf_full_flow_ratio']='יחס לזרימה מלאה, Q/Q<sub>0</sub>';
$ec_lang['mpf_note_1']='<dl><dt>זהו הזרימה והעומק בתוך צינור <em>ארוך אינסופית</em>.</dt><dd>כדי לקבל את הזרימה לתוך הצינור ייתכן שיידרש גובה מים עליון גבוה הרבה יותר. הוסף לפחות 1.5 פעמים עומד המהירות כדי לקבל את גובה המים העליון, או <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">ראה את המדריך הקצר שלי</a> לחישובי גובה מים עליון לתעלות ניקוז סטנדרטיות באמצעות <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a>, תוכנת תעלות הניקוז החינמית של מנהל הדרכים הפדרלי של ארצות הברית.</dd>';
$ec_lang['mpf_sewer_ref']='<dl><dt>מתכננים ביוב סניטרי?</dt><dd>ראה את <a target="_blank" href="/sewslope.php">טבלאות השיפוע המינימלי לביוב</a> עבור צינורות בקוטר 4 עד 96 אינץ׳ (100 עד 2400 מ״מ), נתונות במ׳/מ׳, מ״מ/מ׳ ובאחוזים, ואת מחקר <a target="_blank" href="/peakfact.php">מקדמי השיא לספיקות נמוכות מאוד</a>. שני המסמכים הם מסמכי עזר באנגלית בלבד.</dd></dl>';
$ec_lang['mpf_solver_enter_positive_q']='הזן ערך Q יעד חיובי.';
$ec_lang['mpf_solver_no_solution']='אין פתרון: Q עולה על קיבולת הצינור ב-y/d0 = 93.8% (Qmax = {qmax} ביחידות הנבחרות).';
$ec_lang['mpf_solve_btn']='חשב';
$ec_lang['mpf_solve_for_flow']='עבור ספיקה, Q =';
// Manning Pipe Head Loss. See mpf_ for missing text.
$ec_lang['mphl_main_menu']='אובדן לחץ בצינור — Manning';
$ec_lang['mphl_main_title']='מחשבון אובדן לחץ בצינור לפי Manning — חינם מקוון';
$ec_lang['mphl_main_desc']='אובדן לחץ לפי נוסחת Manning בזרימה מלאה נתונה';
$ec_lang['mphl_pipe_length']='אורך, L';
$ec_lang['mphl_area']='שטח, A';
$ec_lang['mphl_total_junction_k']='מקדם הפסד מקומי, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_short']='מקדם הפסד, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_tip']='מקדם הפסד מקומי, km. הפסדים אלו מתרחשים בצמתי צנרת, בכניסות, ביציאות, בעיקולים ובשסתומים — המונח "משני" מקובל אך עלול להטעות; בקו קצר הם יכולים להשתוות להפסדי החיכוך או לעלות עליהם. ערכי k אופייניים: כניסת יניקה חדה 0.5, כל עיקול של 45° 0.2–0.3, שסתום שער (פתוח לגמרי) 0.1, שסתום פרפר 0.2, יציאה (למאגר או לאטמוספרה) 1.0. יש לסכם את כל האביזרים לקבלת km הכולל. ברירת המחדל 2.0 מניחה כניסה אחת, יציאה אחת ושני עיקולים של 45°.';
$ec_lang['mphl_friction_slope']='שיפוע חיכוך';
$ec_lang['mphl_friction_loss']='הפסד חיכוך, h<sub>f</sub>';
$ec_lang['mphl_junction_loss']='הפסד מקומי, h<sub>m</sub>';
$ec_lang['mphl_total_loss'] = 'הפסד כולל, h<sub>L</sub>';
$ec_lang['mphl_egl_1']='EGL מורד';
$ec_lang['mphl_egl_2']='EGL מעלה';
$ec_lang['mphl_hgl_egl_tip']='תוצאה זו עלולה שלא להיות תקפה במקום שבו הצינור עולה מעל קו העומד ההידראולי (HGL).';
$ec_lang['mphl_note_1']='<dl><dt>מחשבון זה אינו מדמה את פרופיל הצינור בין שני הקצוות.</dt><dd>אם קו העומד ההידראולי (HGL) יורד מתחת לחלק העליון של הצינור בנקודה כלשהי, ייתכן שחישוב זה אינו תקף.</dd><dt>עבור כניסה פתוחה (תעלת ניקוז), יש לבדוק תנאי שליטה בכניסה.</dt><dd>1. HGL המעלה אינו יכול להיות נמוך מגובה זרימה נורמלית במעלה (ולא נמוך מהצינור!).</dd><dd>2. גובה המים העליון של תעלת ניקוז מיוצג טוב יותר על ידי EGL המעלה מאשר HGL המעלה.</dd><dd>3. ראה <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">את המדריך הקצר שלי</a> לחישובי גובה מים עליון פשוטים לתעלות ניקוז סטנדרטיות באמצעות <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a>, תוכנת תעלות הניקוז החינמית של מנהל הדרכים הפדרלי של ארצות הברית.</dd><dd>4. עמוד זה פותר רק את מקרה שליטת היציאה: צינור הזורם מלא, כאשר תנאי המורד קובעים את גובה המים. תכנון תעלת ניקוז כרוך בהחלטה האם שליטת הכניסה או שליטת היציאה קובעת, ולכן יש להשתמש ב-HY-8 בכל מקרה שבו אחת מהן עשויה לחול.</dd></dl>';
// Manning Trapezoid. See mpf_ for missing text.
$ec_lang['mtc_menu']='תעלה טרפזואידית — Manning';
$ec_lang['mtc_main_title']='מחשבון תעלה טרפזואידית לפי נוסחת Manning — חינם מקוון';
$ec_lang['mtc_main_desc']='זרימה אחידה בתעלה טרפזואידית לפי נוסחת Manning בשיפוע ועומק נתונים';
$ec_lang['mtc_bottom_width']='רוחב קרקעית, b';
$ec_lang['mtc_side_slope_1']='שיפוע צד 1, z<sub>1</sub> (אופקי/אנכי)';
$ec_lang['mtc_side_slope_2']= 'שיפוע צד 2, z<sub>2</sub> (אופקי/אנכי)';
$ec_lang['mtc_channel_slope']='שיפוע התעלה, S';
$ec_lang['mtc_flow_depth']='עומק הזרימה, y';
$ec_lang['mtc_bend_angle']='<a target="_blank" href="riprap-bend-angle.png">זווית כיפוף, β</a><span class="ec-help" title="לממדי שכבת הסלע. עקוב אחר הקישור לתרשים."><span class="ec-tip">?</span></span>';
$ec_lang['mtc_sgrock']='<span class="ec-help" title="צפיפות יחסית למים. ערך אופייני ≈ 2.65 עבור סלע מרוסק.">משקל סגולי של הסלע, sg <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_in']='גודל סלע התכן, D<sub>50</sub>';
$ec_lang['mtc_n_strickler']='n מגודל סלע התכן (שיטת Strickler)';
// Edited by TGH 2026-09-07
$ec_lang['mtc_n_blodgett']='n מגודל סלע התכן (שיטת Blodgett)';
$ec_lang['mtc_n_bathurst']='n מגודל סלע התכן (שיטת Bathurst)';
$ec_lang['mtc_n_pi']='n מגודל סלע התכן (שיטת P&I, פיליפס ואינגרסול)';
$ec_lang['mtc_blodgett_v_bathurst']='Blodgett לעומת Bathurst';
$ec_lang['mtc_pi_range_check']='בדיקת טווח P&I';
$ec_lang['mtc_pi_ok']='d50 בטווח P&I';
$ec_lang['mtc_pi_ok_tip']='0.28–0.36 ft (Phillips & Ingersoll, 1998)';
$ec_lang['mtc_not_applicable']='לא רלוונטי';
$ec_lang['mtc_pi_out_of_range']='מחוץ לטווח';
$ec_lang['mtc_pi_tip']='אקסטרפולציה מחוץ לטווח הנתונים 0.28–0.36 ft שממנו פותחה המשוואה — יש להתייחס לכך כבדיקת עזר גסה, לא כבסיס לתכנון';
$ec_lang['mtc_d50_bottom']='<span class="ec-help" title="לפי Isbash (1936) ו-Maricopa County, אריזונה, ארה״ב">גודל סלע זוויתי נדרש לקרקעית, D<sub>50</sub> (Isbash ו-MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z1']='<span class="ec-help" title="לפי Isbash (1936) ו-Maricopa County, אריזונה, ארה״ב">גודל סלע זוויתי נדרש לשיפוע צד 1, D<sub>50</sub> (Isbash ו-MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z2']='<span class="ec-help" title="לפי Isbash (1936) ו-Maricopa County, אריזונה, ארה״ב">גודל סלע זוויתי נדרש לשיפוע צד 2, D<sub>50</sub> (Isbash ו-MC) <span class="ec-tip">?</span></span>';
// Edited by TGH 2026-09-07
$ec_lang['mtc_d50_mra']='<span class="ec-help" title="לפי Maynord, Ruff ו-Abt (1989). בעיקול, גודל הסלע נקבע למהירות עיקול של 4/3 מהממוצע, לפי California Division of Highways (1970); הערך המקורי 1.5 של Maynord חל על ערוצים טבעיים.">גודל סלע זוויתי נדרש, D<sub>50</sub> (Maynord, Ruff ו-Abt 1989) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_searcy']='גודל סלע זוויתי נדרש, D<sub>50</sub> (Searcy 1967)';
$ec_lang['mtc_vel_ok']='המהירות סבירה בהתאם להנחות הזרימה האחידה.';
$ec_lang['mtc_vel_low']='מהירות נמוכה; קיים סיכון להשקעת סחף.';
$ec_lang['mtc_vel_high']='המהירות גבוהה ועשויה שלא להיות מציאותית; בדקו סחיפה של חיפוי התעלה, עומק נוסף בעקומות ואיבוד אנרגיה במעברי הרחבה או במכשולים.';
$ec_lang['mtc_iteration_tip']='בחרו אפשרות חספוס (מומלץ B/B, בלודג\'ט–בת\'רסט) ואפשרות גודל סלע (מומלץ Isbash) כדי לבצע איטרציה אוטומטית לגודל סלע אחיד עבור הספיקה הרצויה. הדרך המלאה מתוארת בהערות שלמטה. כדי לדלג על האיטרציה, הזינו ערך חספוס משלכם (הקישור מכוון להנחיה) והתעלמו מגודל הסלע.';
$ec_lang['mtc_note_1']='<dl><dt>איטרציה אוטומטית לתכנון גודל הסלע והחספוס</dt><dd>בחרו אפשרות חספוס (מומלץ B/B, בלודג\'ט–בת\'רסט) ואפשרות גודל סלע תכן (מומלץ Isbash). כווננו את העומק ואת מקדם הביטחון של גודל הסלע כדי להגיע לספיקה הרצויה עם גודל סלע אחיד. בכל פעם שמשנים קלט, המחשבון חוזר על השלבים האלה: 1. החספוס מחושב מגודל סלע התכן. 2. ערך החספוס מהשיטה שנבחרה מועתק לשדה החספוס. 3. מחושבים ספיקת התעלה וגודל הסלע הנדרש. 4. גודל סלע התכן מותאם. 5. השלבים חוזרים עד שהשגיאה בגודל סלע התכן קטנה מאוד.</dd><dt>מחשבון בסיסי (ללא איטרציה)</dt><dd>הזינו את ערך החספוס הרצוי. התעלמו מאזור הקלט של גודל סלע התכן.</dd></dl>';
$ec_lang['mtc_note_2_term']='בדיקת מהירות';
$ec_lang['mtc_note_2_def']='מהירות גבוהה מעידה על ירידת גובה משמעותית שיצרה אנרגיה סגולית גבוהה כל כך. אנרגיה זו עלולה להתבזבז במהירות במעברי הרחבה, בעקומות או במכשולים. יש לוודא שהדבר סביר עבור האתר.';
$ec_lang['mtc_solver_no_solution']='לא נמצא פתרון עבור ה-Q הנתון עם קלטי התעלה הללו.';
// Weir Flow Simple
$ec_lang['ws_main_menu']='זרימת שפיכון פשוט';
$ec_lang['ws_main_title']='מחשבון זרימת שפיכון רחב-כתר פשוט — חינם מקוון';
$ec_lang['ws_main_desc']='מחשבון זרימת שפיכון רחב-כתר פשוט';
$ec_lang['ws_weirLength']='אורך השפיכון, L';
$ec_lang['ws_headWaterHeight']='<span class="ec-help" title="אנרגיה ליחידת משקל של המים — גובה עמוד המים, ולא לחץ">עומק, h <span class="ec-tip">?</span></span>';
$ec_lang['ws_weirCoefficient']='מקדם השפיכון, C<sub>w</sub>';
$ec_lang['ws_notes_heading']='הערות';
$ec_lang['ws_notes_we_term']='משוואת השפיכון';
// Weir Flow Irregular. See ws_ for missing text.
$ec_lang['wi_menu']='זרימת שפיכון בעל כתר לא אחיד';
$ec_lang['wi_main_title']='מחשבון זרימת שפיכון מקוטע בעל עומק משתנה וכתר לא אחיד — חינם מקוון';
$ec_lang['wi_main_desc']='מחשבון זרימת שפיכון בעל כתר לא אחיד';
$ec_lang['wi_weirPoints']='נקודות השפיכון';
$ec_lang['wi_pondingHeight']='גובה הצטברות מים';
$ec_lang['wi_incrementalFlow']='ספיקה תוספתית';
$ec_lang['wi_cumulativeFlow']='ספיקה מצטברת';
$ec_lang['wi_notes_we_def']='q = אם (אורך = 0) אז 0; אחרת אם (שיפוע=0) אז cw*length*d<sub>0</sub><sup>1.5</sup>; אחרת cw/(2.5*slope) * (d<sub>0</sub><sup>2.5</sup> - d<sub>1</sub><sup>2.5</sup>) כאשר d<sub>1</sub> ו-d<sub>0</sub> תמיד חיוביים או אפס';
// Orifice Flow
$ec_lang['or_main_menu']='זרימה דרך פתח';
$ec_lang['or_main_title']='מחשבון זרימה דרך פתח — חינם מקוון';
$ec_lang['or_main_desc']='זרימה דרך פתח — חופשית או טבועה';
$ec_lang['or_shape_circular']='עגול';
$ec_lang['or_shape_rectangular']='מלבני';
$ec_lang['or_diameter']='<span class="ec-help" title="קוטר לצורה עגולה; גובה לצורה מלבנית">קוטר או גובה, D <span class="ec-tip">?</span></span>';
$ec_lang['or_width']='<span class="ec-help" title="פתחים מלבניים בלבד">רוחב, W <span class="ec-tip">?</span></span>';
$ec_lang['or_invert']='<span class="ec-help" title="תחתית הפתח">גובה תחתית הפתח <span class="ec-tip">?</span></span>';
$ec_lang['or_hwe']='רום מפלס מים עליון';
$ec_lang['or_twe']='רום מפלס מים תחתון';
$ec_lang['or_cd']='מקדם הספיקה, C<sub>d</sub>';
$ec_lang['or_centroid_elev']='רום הצנטרואיד';
$ec_lang['or_head']='<span class="ec-help" title="אנרגיה ליחידת משקל של המים — גובה עמוד המים, ולא לחץ">עומק יעיל, h <span class="ec-tip">?</span></span>';
$ec_lang['or_area']='שטח הפתח, A';
$ec_lang['or_regime']='בדיקת משטר הפתח';
$ec_lang['or_regime_valid']='זרימה חופשית';
$ec_lang['or_regime_submerged']='פתח טבוע';
$ec_lang['or_regime_submerged_tip']='TWE מעל לצנטרואיד — משטר הפתח עדיין תקף';
$ec_lang['or_regime_warn']='מחוץ למשטר הפתח';
$ec_lang['or_regime_warn_tip']='מפלס עליון מתחת לגג הפתח';
$ec_lang['or_regime_twe_above_hwe']='בדוק קלטים';
$ec_lang['or_regime_twe_above_hwe_tip']='מפלס מים תחתון (TWE) גבוה ממפלס מים עליון (HWE)';
$ec_lang['or_notes_1_term']='משוואת הפתח';
$ec_lang['or_notes_1_def']='Q = C<sub>d</sub> × A × √(2gh). זרימה חופשית: h = HWE − צנטרואיד. זרימה טבועה (TWE מעל לתחתית): h = HWE − TWE.';
$ec_lang['or_notes_2_term']='משטר הפתח';
$ec_lang['or_notes_2_def']='משוואות זרימה דרך פתח חלות כאשר המפלס העליון גבוה מגג הפתח. כאשר המפלס נמוך מהגג, יש להשתמש במשוואת השפיכון.';
$ec_lang['or_notes_3_term']='מקדם הספיקה';
$ec_lang['or_notes_3_def']='C<sub>d</sub> נע בין 0.60 ל-0.65 לפתחים עם קצה חד. כניסות מעוגלות או שקועות מקבלות ערכים שונים. ראה <a target="_blank" href="https://www.engineeringtoolbox.com/orifice-nozzle-venturi-d_590.html">Engineering Toolbox</a> או מדריך העיון ההידראולי של HEC-RAS.';
$ec_lang['or_notes_4_term']='טביעה';
$ec_lang['or_notes_4_def']='כאשר TWE גבוה מתחתית הפתח, המחשבון מיישם אוטומטית את משוואת הפתח הטבוע עם h = HWE − TWE. כאשר TWE שווה לתחתית הפתח או נמוך ממנה, מניחים זרימה חופשית ו-h = HWE − צנטרואיד.';
// Micro-Hydro Power
$ec_lang['mhp_main_menu']='הידרו-כוח זעיר';
$ec_lang['mhp_main_title']='מחשבון הידרו-כוח זעיר חינמי מקוון';
$ec_lang['mhp_main_desc']='מחשבון הספק הידרו-כוח זעיר עם זרימה טבעית בנהר';
$ec_lang['mhp_gross_head']='עומד ברוטו, H<sub>gross</sub>';
$ec_lang['mhp_diameter']='<span class="ec-help" title="קוטר צינור הלחץ (צינור אספקה)">קוטר צינור הלחץ, D <span class="ec-tip">?</span></span>';
$ec_lang['mhp_efficiency']='יעילות מתקן, η (0–1)';
$ec_lang['mhp_vel_check']='בדיקת מהירות';
$ec_lang['mhp_hl_check']='בדיקת אובדן לחץ';
$ec_lang['mhp_hnet']='עומד נטו, H<sub>net</sub>';
$ec_lang['mhp_power']='הספק יציאה, P';
$ec_lang['mhp_annual_kwh']='P כאנרגיה שנתית';
$ec_lang['mhp_vel_low']='מהירות נמוכה — סיכון של שקוע משקעים וסחיפת אוויר.';
$ec_lang['mhp_vel_high']='מהירות גבוהה — בדקו הפסדי מעברים, אנרגיה זמינה ופטיש מים.';
$ec_lang['mhp_vel_ok_short']='בסדר';
$ec_lang['mhp_vel_high_short']='גבוה';
$ec_lang['mhp_vel_low_short']='נמוך';
$ec_lang['mhp_vel_ok_tip']='המהירות בטווח היעיל לתכנון צינור הלחץ.';
$ec_lang['mhp_hl_ok_tip']='אובדן הלחץ נמוך מ-10% מהעומד הברוטו. גודל צינור זה כלכלי.';
$ec_lang['mhp_hl_warn_tip']='אובדן הלחץ עולה על 10% מהעומד הברוטו. שקלו צינור גדול יותר.';
$ec_lang['mhp_hl_bad_tip']='אובדן הלחץ עולה על 20% מהעומד הברוטו. שנו את גודל הצינור.';
$ec_lang['mhp_notes_1_term']='אובדן לחץ';
$ec_lang['mhp_notes_1_def']='סך אובדן צינור הלחץ h<sub>L</sub> = h<sub>f</sub> + h<sub>m</sub>, כאשר h<sub>f</sub> = f(L/D)(v²/2g) הוא אובדן חיכוך לפי דארסי-ויסבאך ו-h<sub>m</sub> = k<sub>m</sub>·v²/2g מכסה כניסה, עקומות ושסתומים. עומד נטו H<sub>net</sub> = H<sub>gross</sub> − h<sub>L</sub>.';
$ec_lang['mhp_notes_2_term']='מהירות';
$ec_lang['mhp_notes_2_def']='ודאו שהמהירות סבירה ביחס לעומד הזמין ולעלות הצינור. מהירות נמוכה מאוד עשויה להצביע על צינור גדול מדי; מהירות גבוהה מאוד עלולה להגביר אובדני חיכוך וסיכון לפגיעת פטיש מים.';
$ec_lang['mhp_notes_3_term']='יעד אובדן לחץ';
$ec_lang['mhp_notes_3_def']='אובדן בצינור האספקה (penstock) מתחת ל-10% מהעומד הברוטו הוא בדרך כלל כלכלי. האיזון האופטימלי בין עלות הצינור להספק שאבד נמצא לרוב סביב 4–6% במקומות שבהם מחיר החשמל גבוה.';
$ec_lang['mhp_notes_6_term']='יעילות';
$ec_lang['mhp_notes_6_def']='יעילות המתקן האופיינית η נעה בין 0.70 ל-0.85 לטורבינות Pelton ורוחב-זרימה הנפוצות בהידרו-כוח זעיר. השתמשו ב-0.75 כאומדן ראשוני שמרני.';
$ec_lang['mhp_notes_7_term']='אנרגיה שנתית';
$ec_lang['mhp_notes_7_def']='האנרגיה השנתית מניחה פעולה מתמשכת בזרימה מלאה (8760 שעות לשנה). התפוקה בפועל תהיה נמוכה יותר בשל שינויי זרימה עונתיים, זמן השבתה לתחזוקה ומקדם עומס.';

// Orifice Drain Time
$ec_lang['odt_main_menu']='זמן ריקון בריכה ומיכל';
$ec_lang['odt_main_title']='מחשבון חינם מקוון לזמן ריקון בריכה, אגן ומיכל (פתח)';
$ec_lang['odt_main_desc']='זמן ריקון בריכה, אגן או מיכל — יציאה דרך פתח, שיטת נפח קוני';
$ec_lang['odt_h1_elev']='רום מפלס המים ההתחלתי';
$ec_lang['odt_a1']='שטח התחלתי, A<sub>1</sub>';
$ec_lang['odt_h2_elev']='רום מפלס המים הסופי';
$ec_lang['odt_a0']='שטח בגובה הפתח, A<sub>0</sub>';
$ec_lang['odt_a_ending']='<span class="ec-help" title="מחושב באינטרפולציה ממודל חתך קוני בגובה הסופי">שטח סופי, A<sub>2</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_h2_check']='בדיקת גובה סופי';
$ec_lang['odt_h2_ok']='הגובה הסופי מעל לגג הפתח';
$ec_lang['odt_h2_warn']='הגובה הסופי שווה לגג הפתח או נמוך ממנו';
$ec_lang['odt_h2_warn_tip']='גג הפתח = צנטרואיד + D/2';
$ec_lang['odt_d']='<span class="ec-help" title="קוטר (עגול) או גובה (מלבני)">קוטר פתח D <span class="ec-tip">?</span></span>';
$ec_lang['odt_w']='<span class="ec-help" title="מלבני בלבד">רוחב פתח, W <span class="ec-tip">?</span></span>';
$ec_lang['odt_t_sec']='זמן ריקון (s)';
$ec_lang['odt_t_min']='זמן ריקון (min)';
$ec_lang['odt_t_hr']='זמן ריקון (hr)';
$ec_lang['odt_t_day']='זמן ריקון (days)';
$ec_lang['odt_notes_1_term']='נוסחה';
$ec_lang['odt_notes_1_def']='t = √H<sub>1</sub> / (C<sub>d</sub> A<sub>or</sub> √(2g)) × (2A<sub>x</sub>/5 + 8√(A<sub>x</sub>A<sub>0</sub>)/15 + 16A<sub>0</sub>/15) נותן את זמן הריקון מגובה ראש H עד לפתח. זמן ריקון = t(H<sub>1</sub>,A<sub>1</sub>,A<sub>0</sub>) − t(H<sub>2</sub>,A<sub>2</sub>,A<sub>0</sub>), כאשר H<sub>1</sub> = גובה התחלתי − גובה הפתח, H<sub>2</sub> = גובה סופי − גובה הפתח.';
$ec_lang['odt_notes_2_term']='שיטה';
$ec_lang['odt_notes_2_def']='שיטת הנפח הקוני מדמה את הבריכה או האגן כחתך קוני בין שטח התחלתי A<sub>1</sub> במפלס המים הראשוני לבין שטח A<sub>0</sub> בגובה צנטרואיד הפתח. A<sub>2</sub>, שטח הבריכה בגובה הסופי, מחושב באינטרפולציה מ-A<sub>1</sub> ו-A<sub>0</sub> לפי מודל החתך הקוני. זמן הריקון מגובה התחלתי לסופי שווה לזמן הריקון הכולל מ-H<sub>1</sub> לפתח פחות זמן הריקון הנותר מ-H<sub>2</sub> לפתח.';
$ec_lang['odt_h1']='<span class="ec-help" title="גובה מפלס המים ההתחלתי פחות גובה צנטרואיד הפתח">עומק התחלתי, H<sub>1</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_q_max']='זרימה מקסימלית, Q<sub>max</sub>';
$ec_lang['odt_vol']='נפח מרוקן';
$ec_lang['odt_sketch_start']='התחלה';
$ec_lang['odt_sketch_end']='סיום';
// Contact us.

// Irrigation
// Drip / Sprinkler Application Rate
$ec_lang['ip_se']='מרווח מטפטפים, S<sub>e</sub>';
$ec_lang['ip_sl']='מרווח שלוחות, S<sub>l</sub>';
$ec_lang['ip_n_e']='מטפטפים לשלוחה, n<sub>e</sub>';
$ec_lang['ip_n_l']='שלוחות לגוש, n<sub>l</sub>';
$ec_lang['ip_d']='עומק יישום יעד, d';
$ec_lang['ip_a_e']='שטח למטפטף, A<sub>e</sub>';
$ec_lang['ip_pr']='קצב יישום, PR';
$ec_lang['ip_q_lat']='ספיקה לשלוחה, Q<sub>lat</sub>';
$ec_lang['ip_q_sys']='ספיקת גוש, Q<sub>zone</sub>';
$ec_lang['ip_t_run']='משך הפעלה (שעות)';
// Canal Seepage / Conveyance Efficiency. Prefix cs_.
$ec_lang['cs_main_menu']='חלחול תעלה';
$ec_lang['cs_main_title']='מחשבון חינמי מקוון לאובדן חלחול בתעלה וליעילות הולכה';
$ec_lang['cs_main_desc']='אובדן חלחול בתעלה & יעילות הולכה — שיטת ספיקת כניסה-יציאה';
$ec_lang['cs_Q_in']='ספיקת כניסה, Q<sub>in</sub>';
$ec_lang['cs_Q_out']='ספיקת יציאה, Q<sub>out</sub>';
$ec_lang['cs_L']='אורך המקטע, L';
$ec_lang['cs_Q_loss']='קצב אובדן חלחול, Q<sub>loss</sub>';
$ec_lang['cs_loss_check']='בדיקת מדידה';
$ec_lang['cs_pct_loss']='שבר שאבד';
$ec_lang['cs_Ec']='יעילות הולכה, E<sub>c</sub>';
$ec_lang['cs_Ec_check']='דירוג יעילות';
$ec_lang['cs_Vol_day']='נפח יומי שאבד';
$ec_lang['cs_Vol_year']='נפח שנתי שאבד';
$ec_lang['cs_Q_loss_per_L']='אובדן ליחידת אורך, Q<sub>loss</sub>/L';
$ec_lang['cs_water_value']='ערך המים';
$ec_lang['cs_lining_cost']='עלות הריפוד';
$ec_lang['cs_Ec_target']='<span class="ec-help" title="יעד יעילות הולכה לאחר ריפוד; שבר 0–1">יעד ריפוד, E<sub>c,target</sub> <span class="ec-tip">?</span></span>';
$ec_lang['cs_lining_area']='שטח ריפוד, L × P<sub>w</sub>';
$ec_lang['cs_annual_value_lost']='ערך שנתי שאבד';
$ec_lang['cs_annual_value_recovered']='ערך שנתי מוחזר';
$ec_lang['cs_lining_total_cost']='סך עלות הריפוד';
$ec_lang['cs_payback_years']='<span class="ec-help" title="החזר פשוט = סך עלות הריפוד ÷ ערך שנתי מוחזר">תקופת החזר <span class="ec-tip">?</span></span>';
$ec_lang['cs_loss_positive']='Q<sub>in</sub> > Q<sub>out</sub> — זוהה חלחול';
$ec_lang['cs_loss_zero']='Q<sub>in</sub> = Q<sub>out</sub> — אין אובדן מדיד';
$ec_lang['cs_loss_negative']='Q<sub>out</sub> > Q<sub>in</sub> — בדקו את המדידות';
$ec_lang['cs_Ec_good']='טוב — E<sub>c</sub> ≥ 80%';
$ec_lang['cs_Ec_fair']='סביר — E<sub>c</sub> 60–80%';
$ec_lang['cs_Ec_poor']='גרוע — E<sub>c</sub> < 60%';
$ec_lang['cs_notes_1_def']='שיטת ספיקת הכניסה-יציאה אומדת את החלחול על ידי מדידת הספיקה בראש ובזנב של מקטע התעלה: Q<sub>loss</sub> = Q<sub>in</sub> − Q<sub>out</sub>. יעילות ההולכה E<sub>c</sub> = Q<sub>out</sub> / Q<sub>in</sub>. הנפח השנתי מניח הפעלה רציפה בזרימה מלאה; האובדן בפועל נמוך יותר בתעלות עונתיות או בזרימה חלקית.';
$ec_lang['cs_notes_2_term']='דירוגי יעילות';
$ec_lang['cs_notes_2_def']='תעלות עפר טיפוסיות ללא ריפוד: E<sub>c</sub> = 60–80%. תעלות עפר מתוחזקות היטב: 75–85%. תעלות מרופדות בבטון: 90–98%. אובדני חלחול מעל 30% מהספיקה הנכנסת מצדיקים לרוב השקעה בריפוד. (USBR, FAO)';
$ec_lang['cs_notes_3_term']='החזר השקעת הריפוד';
$ec_lang['cs_notes_3_def']='הזינו את ערך המים ואת עלות הריפוד בכל מטבע עקבי. שטח הריפוד = אורך המקטע × היקף רטוב — היקף הרטוב של חתך התעלה בעומק הזרימה הנמדד (רוחב התחתית בתוספת שני המדרונות הרטובים). הערך השנתי המוחזר מניח שהתעלה המרופדת משיגה את יעד E<sub>c</sub> ברציפות. ההחזר בפועל יהיה ארוך יותר בתעלות עונתיות או אם הריפוד אינו מגיע ליעד היעילות.';
$ec_lang['cs_notes_4_def']='USBR <em>Water Measurement Manual</em>, מהדורה 3 (2001). FAO Irrigation and Drainage Paper 57 (1999).';
// About
$ec_lang['about_main_menu']='אודות';
$ec_lang['install_main_menu']='התקן';
$ec_lang['install_main_title']='התקן את EngCalcs';
$ec_lang['install_main_desc']='הוסף למכשיר שלך לשימוש לא מקוון';
$ec_lang['install_intro']='‏EngCalcs היא אפליקציית אינטרנט מתקדמת (PWA). לאחר ההתקנה, כל המחשבונים פועלים במלואם גם ללא חיבור לאינטרנט.';
$ec_lang['install_android_heading']='אנדרואיד (Chrome)';
$ec_lang['install_android_steps_html']='<li>פתחו כל דף מחשבון ב-Chrome.</li><li>הקישו על כפתור <strong>⬇ התקנה</strong> בסרגל הניווט העליון, או הקישו על תפריט הדפדפן (⋮) ובחרו <strong>הוספה למסך הבית</strong>.</li><li>הקישו על <strong>התקנה</strong> בהודעה שתופיע.</li><li>‏EngCalcs יופיע במסך הבית שלכם ויפעל גם ללא אינטרנט.</li>';
$ec_lang['install_now_btn']='⬇ התקן עכשיו';
$ec_lang['install_prompt_unavailable']='הודעת ההתקנה אינה זמינה — השתמשו בתפריט הדפדפן במקום.';
$ec_lang['install_ios_heading']='iOS ‏(Safari)';
$ec_lang['install_ios_steps_html']='<li>פתחו כל דף מחשבון ב-Safari.</li><li>הקישו על כפתור <strong>שיתוף</strong> (ריבוע עם חץ כלפי מעלה).</li><li>גללו למטה והקישו על <strong>הוספה למסך הבית</strong>.</li><li>הקישו על <strong>הוספה</strong>. ‏EngCalcs יופיע במסך הבית שלכם.</li>';
$ec_lang['install_ios_note']='ב-iOS ההתקנה מתבצעת תמיד דרך תפריט השיתוף — אין הודעת התקנה אוטומטית.';
$ec_lang['install_desktop_heading']='מחשב שולחני (Chrome / Edge)';
// Edited by TGH 2026-09-07
$ec_lang['install_desktop_steps_html']='<li>פתחו כל דף מחשבון.</li><li>לחצו על <strong>סמל ההתקנה</strong> (⊕ או סמל מחשב) בשורת הכתובת של הדפדפן, או פתחו את תפריט הדפדפן ובחרו <strong>התקן את EngCalcs…</strong></li><li>לחצו על <strong>התקנה</strong>. ‏EngCalcs ייפתח כחלון אפליקציה עצמאי.</li>';
$ec_lang['install_firefox_heading']='Firefox / דפדפנים אחרים';
$ec_lang['install_firefox_body']='אם הדפדפן אינו מציע אפשרות התקנה, השתמשו במחשבונים בדפדפן כרגיל. לאחר הביקור הראשון הדפים נשמרים במטמון באופן אוטומטי לשימוש ללא חיבור לאינטרנט. Firefox במחשב שולחני הוא המקרה הנפוץ.';
$ec_lang['install_cached_heading']='מה נשמר במטמון';
$ec_lang['install_cached_body']='בפעם הראשונה שבה אתם מתקינים את EngCalcs, כל דפי המחשבונים והקבצים התומכים בהם (סקריפטים, עיצוב) נשמרים במכשיר שלכם באופן אוטומטי. לאחר מכן, הכול פועל ללא חיבור לאינטרנט. בחירת השפה שלכם נשמרת מהביקור המקוון האחרון שלכם.';
$ec_lang['contact_main_menu']='צור קשר';
$ec_lang['about_main_title']='אודות מחשבוני ההנדסה HawsEDC';
$ec_lang['about_main_desc']='שליחות, תוכנה חופשית, ותרומה';
// Edited by TGH 2026-09-07
$ec_lang['about_body_html']='<h3>שליחות</h3><p>מחשבוני ההנדסה של HawsEDC מוצעים בחינם באינטרנט מאז 2010. הם קיימים לשרת מהנדסים ועובדי שטח ברחבי העולם — ובמיוחד אלה הפועלים באזורים הסובלים מחוסר מים, מחסור במשאבים, או חסרי שירות מספק. כלים אלה הם חלק משליחות הומניטרית רחבה יותר: לומר לכל אדם בדרך המעשית והאפקטיבית ביותר <a target="_blank" href="https://tomsthird.blogspot.com/2026/10/why-engineering-calculator-needs-to.html">שהוא אהוב ויקיר לנצח, שאין לו מה לפחד, ושהוא לא ישחית הכל</a>.</p><p>המחשבונים הם הכלי. היעד הוא עולם נטול סבל.</p><h3>רישיון תוכנה חופשית וקוד פתוח</h3><p>כל הקוד מופץ תחת <a target="_blank" href="https://www.gnu.org/licenses/gpl-3.0.html">רישיון GNU הציבורי הכללי גרסה 3.0 ומעלה</a> — חופשי כמשמעות החופש. תוכלו להשתמש, ללמוד, לשנות ולהפיץ את הקוד תחת אותם תנאים.</p><p>האתר שמגיש אותו מוצע בחינם היום ומאז 2010; אם יום אחד לא יוכל להיות כך, התוכנה עדיין שלכם להפעלה.</p><p>Copyright © 2009–2026 Thomas Gail Haws.</p><h3>קוד מקור</h3><p>קוד המקור המלא זמין לציבור ב-GitHub:</p><p><a target="_blank" href="https://github.com/hawstom/engcalcs">github.com/hawstom/engcalcs</a></p><p>תוכלו לעיין בקוד, לדווח על בעיות, או לפצל את המאגר שם.</p><h3>תרומה</h3><p>כל עזרה תתקבל בברכה. <a href="contact.php">צרו קשר עם Tom Haws</a>.</p><ul><li><strong>תרגומים:</strong> הציעו ניסוח טוב יותר. שפרו או הוסיפו שפה.</li><li><strong>דיווח על באגים:</strong> השתמשו בטופס המשוב בכל עמוד מחשבון, או דווחו על בעיה ב-GitHub.</li><li><strong>מחשבונים חדשים:</strong> רעיונות לכלי הנדסה הידראולית המשרתים עובדי שטח ואנשי מקצוע בהשקיה מתקבלים בברכה מיוחדת.</li><li><strong>אירוח:</strong> אם תוכלו לשקף מחשבונים אלה לאזור בעל קישוריות מוגבלת, אנא צרו קשר.</li></ul><h3>שימוש ללא חיבור לאינטרנט</h3><p>פתחו כל מחשבון פעם אחת בזמן שאתם מחוברים, וכולם ימשיכו לפעול גם כשאינכם מחוברים: הדפדפן שלכם שומר את כל הסוויטה תוך כדי עבודה. המנגנון הוא <strong>אפליקציית ווב מתקדמת (PWA)</strong>. לאחר מכן כל המחשבונים פועלים ללא אינטרנט — אין צורך בחיבור.</p><p>ב-Android או iOS, השתמשו באפשרות "הוסף למסך הבית" בדפדפן שלכם כדי להתקין את EngCalcs כאפליקציה במכשירכם. במחשב שולחני, חפשו את סמל ההתקנה בשורת הכתובת של הדפדפן.</p><p>תוכלו גם לשמור כל מחשבון בנפרד באמצעות תפריט "שמור בשם…" בדפדפן שלכם לשימוש חד-פעמי ללא חיבור לאינטרנט.</p><h3>יצירת קשר</h3><p>Tom Haws — מהנדס הידראולי ומחבר מחשבונים אלה.<br />השתמשו בטופס המשוב בכל עמוד מחשבון, או גשו לקוד המקור ב<a target="_blank" href="https://github.com/hawstom/engcalcs">GitHub</a>.</p>';
$ec_lang['contactSendMessage']='שלח הודעה ל-Tom Haws';
$ec_lang['contactYourName']='שמך:';
$ec_lang['contactYourEmail']='כתובת הדוא"ל שלך:';
$ec_lang['contactSubject']='נושא:';
$ec_lang['contact_message']='הודעה:';
$ec_lang['contactSpamPrefix']='חמש ועוד אחת שווה';
$ec_lang['contactSpamPostfix']='(אנא כתוב במילים. 1=one 2=two 3=three 4=four 5=five 6=six 7=seven +=plus 5+1=6)';
$ec_lang['contactSubmitButton']='שלח הודעה';
$ec_lang['contact_success']='תודה שלקחת את הזמן לכתוב.';
// Rock Chute Design (Robinson, Rice & Kadavy 1998). Prefix rc_.
$ec_lang['rc_main_menu']='תכנון מגלשת סלעים (Robinson)';
$ec_lang['rc_main_title']='מחשבון חינמי לתכנון מגלשת סלעים — Robinson (1998)';
$ec_lang['rc_main_desc']='קביעת גודל שכבת הסלע במגלשת סלעים — Robinson, Rice & Kadavy (1998)';
$ec_lang['rc_S0']='שיפוע קרקעית המגלשה, S<sub>0</sub>';
$ec_lang['rc_qt']='<span class="ec-help" title="זרימה ליחידת רוחב בכניסת המגלשה. לתעלה ברוחב תחתון B עם ספיקה כוללת Q, השתמשו ב-q_t = Q / B.">ספיקה יחידתית כוללת, q<sub>t</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_np']='נקבוביות שכבת הסלע, n<sub>p</sub>';
$ec_lang['rc_sg']='<span class="ec-help" title="צפיפות יחסית למים. גרניט או בזלט כתוש טיפוסי ≈ 2.65. טווח תקף לפי Robinson: 2.54 עד 2.82.">משקל סגולי של הסלע, sg <span class="ec-tip">?</span></span>';
$ec_lang['rc_SD']='<span class="ec-help" title="סטיית תקן של הדרגות. סלע אחיד ≈ 1.25. טווח תקף לפי Robinson: 1.15 עד 1.47.">סטיית הדרגות SD = D<sub>84.1</sub>/D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_yn']='<span class="ec-help" title="הצטברות מים (Hp > yn) רצויה משום שהיא מפחיתה סחיפה במעלה הזרם. (USDA)">עומק נורמלי בתעלת הכניסה, y<sub>n</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_D50']='<span class="ec-help" title="מש׳ 1 (S0 < 0.10) או מש׳ 2 (0.10-0.40). תקף: D50 בין 15 ל-278 מ״מ, S0 בין 0.02 ל-0.40. מחוץ לטווח: ערכים מוחצנים.">גודל סלע חציוני נדרש, D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_eq_used']='משוואה שיושמה';
$ec_lang['rc_sg_check']='בדיקת משקל סגולי';
$ec_lang['rc_SD_check']='בדיקת סטיית דרגות SD';
$ec_lang['rc_sg_ok']   ='sg בטווח התקף';
$ec_lang['rc_sg_ok_tip']='2.54–2.82 (Robinson)';
$ec_lang['rc_sg_low']  ='sg מתחת לטווח Robinson';
$ec_lang['rc_sg_high'] ='sg מעל לטווח Robinson';
$ec_lang['rc_sg_high_tip']='טווח תקף: 2.54–2.82';
$ec_lang['rc_SD_ok']   ='SD בטווח התקף';
$ec_lang['rc_SD_ok_tip']='1.15–1.47 (Robinson)';
$ec_lang['rc_SD_low']  ='SD מתחת לטווח Robinson';
$ec_lang['rc_SD_high'] ='SD מעל לטווח Robinson';
$ec_lang['rc_SD_high_tip']='טווח תקף: 1.15–1.47';
$ec_lang['rc_layer']='עובי שכבת הסלע (2 × D<sub>50</sub>)';
$ec_lang['rc_crest_radius']='רדיוס עקמת הכתר העליון (40 × D<sub>50</sub>)';
$ec_lang['rc_crest_length']='אורך קשת עקמת הכתר העליון';
$ec_lang['rc_apron_length']='<span class="ec-help" title="נדרש לתמיכה מבנית בשכבת הסלע במגלשה. “מפלס המים התחתון המינימלי הנוצר כתוצאה מקטע היציאה והתנגדות הערוץ שבמורד מספיק כדי להבטיח את יציבות שכבת הסלע בקטע היציאה.” (Robinson)">אורך מצוע היציאה (15 × D<sub>50</sub>) <span class="ec-tip">?</span></span>';
$ec_lang['rc_n_chute']='מקדם גסות Manning במגלשה, n';
$ec_lang['rc_Vm']='<span class="ec-help" title="חלק מ-qt הזורם דרך נקבוביות הסלע. השאר qs זורם על פני השטח. ברירת מחדל np = 0.45 לסלע כתוש זוויתי.">מהירות דרך מעטפת הסלע, V<sub>m</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_qm']='ספיקה יחידתית דרך המעטפת, q<sub>m</sub>';
$ec_lang['rc_qs']='ספיקה יחידתית עילית, q<sub>s</sub> (q<sub>t</sub> − q<sub>m</sub>)';
$ec_lang['rc_d']='עומק הזרימה מעל פני שכבת הסלע, d';
$ec_lang['rc_Hp']='<span class="ec-help" title="הצטברות מים (Hp > yn) רצויה משום שהיא מפחיתה סחיפה במעלה הזרם. (USDA)">עומד על סף הכניסה, H<sub>p</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_ponding_check']='בדיקת הצטברות מים בכניסה';
$ec_lang['rc_pond_ok']  ='H<sub>p</sub> > y<sub>n</sub> — הצטברות מים במעלה הזרם';
$ec_lang['rc_pond_ok_tip']='הצטברות מים במעלה כניסת התעלה התלולה רצויה; היא מפחיתה סחיפה במעלה הזרם. (USDA)';
$ec_lang['rc_pond_warn']='H<sub>p</sub> ≤ y<sub>n</sub> — אין הצטברות מים — פוטנציאל סחיפה בכניסה';
$ec_lang['rc_pond_warn_tip']='אין הצטברות מים במעלה כניסת המגלשה; עלולה להתרחש סחיפה במעלה הזרם. (USDA)';
$ec_lang['rc_eq1']='מש׳ 1 (S<sub>0</sub> < 0.10) — שיפוע מתון';
$ec_lang['rc_eq2']='מש׳ 2 (0.10 ≤ S<sub>0</sub> ≤ 0.40) — שיפוע תלול';
$ec_lang['rc_eq_warn_low']='S<sub>0</sub> < 0.02 — מתחת לטווח האימות של Robinson';
$ec_lang['rc_eq_warn_high']='S<sub>0</sub> > 0.40 — מעל טווח האימות של Robinson';
$ec_lang['rc_notes_1_term']='משוואות לקביעת גודל הסלע';
$ec_lang['rc_notes_1_def']='Robinson, Rice & Kadavy (1998) פיתחו שתי משוואות אמפיריות לגודל שכבת הסלע החציוני D<sub>50</sub> על בסיס שיפוע המגלשה והספיקה היחידתית. משוואה 1 חלה לשיפועים מתונים (S<sub>0</sub> < 0.10); משוואה 2 חלה לשיפועים תלולים (0.10 ≤ S<sub>0</sub> ≤ 0.40). שתי המשוואות דורשות q<sub>t</sub> ביחידות m²/s ומחזירות D<sub>50</sub> במ״מ. הטווח המאומת הוא 0.02 ≤ S<sub>0</sub> ≤ 0.40.';
$ec_lang['rc_notes_2_term']='ספיקה יחידתית';
$ec_lang['rc_notes_2_def']='q<sub>t</sub> היא הספיקה היחידתית הכוללת בכתר המגלשה (ספיקה כוללת ליחידת רוחב). לתעלה ברוחב תחתון B הנושאת ספיקה כוללת Q, יש לאמוד q<sub>t</sub> ≈ Q / B, או לחשב זאת מתנאי העומק הקריטי בכניסת המגלשה.';
$ec_lang['rc_notes_3_term']='זרימה דרך מעטפת הסלע';
$ec_lang['rc_notes_3_def']='חלק מהזרימה הכוללת עובר דרך נקבוביות שכבת הסלע (ספיקת מעטפת q<sub>m</sub>); השאר זורם על פני הסלע (q<sub>s</sub> = q<sub>t</sub> − q<sub>m</sub>). עומק הזרימה d מחושב ממשוואת Manning המוחלת על ספיקת פני השטח q<sub>s</sub> תוך שימוש בגסות המגלשה n. נקבוביות ברירת מחדל n<sub>p</sub> = 0.45 אופיינית לסלע כתוש זוויתי.';
$ec_lang['rc_notes_5_term']='טווח גודל סלע תקף';
$ec_lang['rc_notes_5_def']='המשוואות פותחו בטווח D<sub>50</sub> שבין 15 מ״מ ל-278 מ״מ. תוצאות מחוץ לטווח זה הן החצנה ויש להשתמש בהן בשיקול דעת הנדסי נוסף.';
$ec_lang['rc_notes_6_term']='גובה מצוע המוצא';
$ec_lang['rc_notes_6_def']='גובה ראש שכבת הסלע במקטע המוצא צריך להיות שווה או נמוך מגובה קרקעית הערוץ המורד. אם הוא גבוה יותר, סלעי המוצא יהיו בלתי יציבים.';

$ec_lang['rc_notes_7_def']='כאשר העומק הנורמלי בתעלת הכניסה קטן מגובה המים בכתר (H<sub>p</sub>) הנדרש להעברת q<sub>t</sub>, נוצרת זרימה מוגבלת או הצטברות מים במעלה כניסת המגלשה. זה בדרך כלל מקובל — הצטברות מים מפחיתה מהירות ומונעת סחיפה במעלה הזרם. לבדיקה: השתמשו במחשבון ספיקת שפך כדי למצוא את H<sub>p</sub> עבור q<sub>t</sub> ורוחב הכתר הנתונים, והשוו לעומק הנורמלי של תעלת הכניסה. אם H<sub>p</sub> עולה על העומק הנורמלי, תהיה הצטברות מים.';
$ec_lang['rc_notes_4_term']='מקור';
$ec_lang['rc_notes_4_def']='Robinson, K.M., Rice, C.E., and Kadavy, K.C. (1998). "<a target="_blank" href="https://www.fs.usda.gov/biology/nsaec/fishxing/fplibrary/Robinson_1998_Design_of_Rock_Chutes.pdf">Design of rock chutes</a>." <em>Transactions of the ASAE</em>, 41(3), 621–626. USDA ARS מפרסמת גם <a target="_blank" href="https://data.nal.usda.gov/dataset/rock-chute-design">גיליון Excel</a> המבוסס על אותה שיטה.';
// Sketch labels
$ec_lang['rc_sketch_filter']          = 'מסנן';
$ec_lang['rc_sketch_top_crest_curve'] = 'עקומת הכתר העליון';
$ec_lang['rc_sketch_outlet_apron']    = 'מצוע יציאה';
$ec_lang['rc_sketch_radius']          = 'רדיוס';
// Irrigation Pressure Calculator (branch pipe-network pressure/DU estimate). Prefix ip_.
$ec_lang['ip_main_menu']='לחץ השקיה';
$ec_lang['ip_main_title']='מחשבון מקוון חינמי ללחץ השקיה & אחידות ההתפלגות';
$ec_lang['ip_main_desc']='לחץ ענף בדיקה ואומדן אחידות';
$ec_lang['ip_h_supply']='לחץ אספקה';
$ec_lang['ip_elev_supply']='רום אספקה, z<sub>supply</sub>';
$ec_lang['ip_q_design']='ספיקת תכנון המטפטף, q<sub>design</sub>';
$ec_lang['ip_h_design']='לחץ תכנון המטפטף';
$ec_lang['ip_x']='<span class="ec-help" title="0.5 למטפטפים רגילים ללא ויסות לחץ; קרוב ל-0 למטפטפים מווסתי לחץ">מעריך ספיקת המטפטף, x <span class="ec-tip">?</span></span>';
$ec_lang['ip_reach_table_heading']='נתיב בדיקה';
$ec_lang['ip_group_reach']='קטע';
$ec_lang['ip_group_upstream']='זרם מעלה';
$ec_lang['ip_group_downstream']='זרם מורד';
$ec_lang['ip_group_loss']='הפסד';
$ec_lang['ip_is_lateral']='<span class="ec-help" title="מסומן: קטע זה הוא חלק משלוחת הבדיקה, שממנה מטפטפים בודדים שואבים מים. לא מסומן: קטע זה הוא קו ראשי, המעביר ספיקה בלבד לשלוחות שאינן בנתיב הבדיקה.">שלוחה <span class="ec-tip">?</span></span>';
$ec_lang['ip_count']='<span class="ec-help" title="שורות שלוחה: המטפטפים בקטע זה בלבד. שורות קו ראשי: סך המטפטפים בשלוחות האחרות, השונות מזו, המסתעפות מקטע זה. עבור קטע קו הראשי המסתיים בשלוחת הבדיקה, נכללות גם כל השלוחות שמעבר לנקודה זו לאורך הקו הראשי, וכן שלוחות החולקות אותו צומת (למשל שלוחה מהצד הנגדי) — גם ספיקתן מסתעפת מקטע זה.">מטפטפים <span class="ec-tip">?</span></span>';
$ec_lang['ip_length']='L';
$ec_lang['ip_diameter']='D';
$ec_lang['ip_roughness']='e';
$ec_lang['ip_elev_ds']='<span class="ec-help" title="רום קצה מורד הזרם של קטע זה. אופציונלי בשורות פנימיות (אם נשאר ריק, ברירת המחדל אופקי / זהה לצומת שמעליו). חובה בשורה האחרונה: ערך זה הוא רום המטפטף האחרון, הקובע ישירות את לחץ האספקה הנדרש.">רום מורד <span class="ec-tip">?</span></span>';
$ec_lang['ip_elev_ds_missing_warn']='רום המטפטף האחרון (שורה אחרונה) נשאר ריק וברירת המחדל הוגדרה כאופקי — הזינו אותו לקבלת תוצאה מדויקת';
$ec_lang['ip_press']='לחץ';
$ec_lang['ip_hf']='h<sub>f</sub>';
$ec_lang['ip_hm']='h<sub>m</sub>';
$ec_lang['ip_hl']='<span class="ec-help" title="סך הפסד הקטע, h_f + h_m">h<sub>L</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_pressure_warn']='לחץ נמוך/שלילי — בדקו תנאים תת-אטמוספריים';
$ec_lang['ip_pressure_warn_short']='נמוך';
$ec_lang['ip_pressure_high']='במיקומים בעלי לחץ גבוה נדרשת הפחתת לחץ';
$ec_lang['ip_pressure_high_short']='גבוה';
$ec_lang['ip_max_head']='לחץ מקס׳ מותר לצינור';
$ec_lang['ip_max_head_tip']='קווים שהלחץ בהם עולה על ערך זה יסומנו. השאירו ריק כדי לדלג על בדיקת הלחץ הגבוה.';
$ec_lang['ip_h_far']='לחץ המטפטף האחרון';
$ec_lang['ip_q_supply']='<span class="ec-help" title="הספיקה הנכנסת לנתיב הבדיקה הממודל בלבד — לכל האזור/המערכת, ראו Q_zone בתכנון היישום למטה.">ספיקת אספקה של נתיב הבדיקה, Q<sub>supply</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_critical']='ספיקת המטפטף האחרון, q<sub>last</sub>';
$ec_lang['ip_q_avg_lateral']='ספיקת מטפטף ממוצעת (שלוחת בדיקה), q<sub>avg</sub>';
$ec_lang['ip_dp_avg']='<span class="ec-help" title="בכמה גבוה (או נמוך) אתם מעריכים ששלוחה טיפוסית פועלת בהשוואה לשלוחת בדיקה זו. שלוחת הבדיקה נבחרת בכוונה כמקרה הגרוע ביותר המשוער, כך שהממוצע שלה עצמה הוא הערכת חסר לממוצע השדה — אם נותר 0, בדיקת האחידות ומספרי תכנון היישום למטה משתמשים בממוצע של שלוחת הבדיקה עצמה (ככל הנראה אופטימי) כפי שהוא.">אומדן Δלחץ, ממוצע לעומת שלוחת הבדיקה <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_avg_field']='<span class="ec-help" title="q_avg_lateral מחושב מחדש בלחץ של כל שורת שלוחה, בתוספת הפרש הלחץ שהוזן למעלה — ניסיון לתקן את העובדה ששלוחת הבדיקה היא המקרה הגרוע המשוער, לא שלוחה מייצגת. מזין הן את בדיקת האחידות והן את סעיף תכנון היישום למטה.">אומדן ספיקת מטפטף ממוצעת לשדה, q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_du_estimate']='<span class="ec-help" title="הספיקה המחושבת של המטפטף האחרון חלקי אומדן ספיקת המטפטף הממוצעת לשדה — זהו קירוב לאחידות ההתפלגות ברבע התחתון המקובלת (ממוצע הקבוצה הנמוכה ÷ ממוצע האוכלוסייה); הקירוב מבוסס על מדגם ממודל קטן ותיקון שהמשתמש אמד, ולא על מדגם סטטיסטי של שדה מלא. ערכים של 1 ומעלה אפשריים ותקפים: פירושם רק שלחץ המטפטף האחרון נמצא בגובה או מעל אומדן ממוצע השדה, כך שמטפטף אחר הוא נקודת הלחץ הנמוכה ביותר. הדבר יכול לנבוע מכך שהמטפטף האחרון נמצא בקרקע נמוכה, או מכך שאומדן Δהלחץ קטן מדי.">בדיקת אחידות, q<sub>last</sub>/q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_worst_case_warn']='הלחץ במטפטף הבדיקה ≥ לחץ האספקה. סביר שזה אינו המטפטף במקרה הגרוע ביותר, או שניתן להקטין את הצינורות.';
$ec_lang['ip_q_ratio']='<span class="ec-help" title="זהו מדד שונה מהקירוב שלנו למדד האחידות המקובל.">ספיקת המטפטף האחרון ÷ ספיקת התכנון, q<sub>last</sub>/q<sub>design</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_no_solution']='אין פתרון: לחץ האספקה הנדרש חורג מלחץ האספקה שהוזן. הגדילו את לחץ האספקה, הפחיתו את הדרישה, או השתמשו בצינור גדול יותר.';
$ec_lang['ip_notes_1_def']='מנחש את הלחץ במטפטף האחרון (המרוחק ביותר), ולאחר מכן מתקדם עם קו גובה האנרגיה בחזרה לעבר האספקה, קטע אחר קטע, תוך הוספת הפסדי חיכוך והפסדים מקומיים בדרך. הרום ועומד המהירות מנוכים בכל צומת כדי לדווח את הלחץ בפועל שם. הלחץ המנוחש בקצה הרחוק מכוונן (בשיטת החצייה) עד שלחץ האספקה הנדרש המחושב תואם את לחץ האספקה שהוזן — אותה בעיית לולאה סגורה שפותר פותר זרימת הצינורות במחשבון זרימת צינור Manning, מורחבת לרשת מסתעפת.';
$ec_lang['ip_notes_2_term']='קטעי קו ראשי לעומת שלוחה';
$ec_lang['ip_notes_2_def']='כל שורה היא קטע אחד לאורך הנתיב ההידראולי הגרוע ביותר היחיד (נתיב הבדיקה) מהאספקה עד המטפטף האחרון. קטע קו ראשי מעביר ספיקה רק לשלוחות שאינן בנתיב הבדיקה, כך שהשאיבה שלו היא הכפלה פשוטה (ספיקת תכנון × סך מספר המטפטפים בקטע) — ללא רגישות ללחץ המקומי. הקו הראשי הוא צינור גזע משותף, ולכן קטע קו הראשי המסתיים בשלוחת הבדיקה חייב לכלול לא רק שלוחות שבין נקודות הקצה שלו אלא גם כל שלוחה נוספת בהמשך הקו הראשי מעבר לנקודה זו, או החולקת את אותו צומת (למשל שלוחה בצד הנגדי) — ספיקתן עוברת דרך אותו קטע לפני שהיא מתפצלת, בין שהן מופיעות במקום אחר בטבלה זו ובין שלא. קטע שלוחה הוא מקטע של שלוחת הבדיקה עצמה: ספיקת המטפטף מחושבת מהלחץ המקומי בפועל באמצעות q = k·H<sup>x</sup>, והפסד החיכוך מוקטן במקדם F(n) של Christiansen כדי לשקף את ירידת הספיקה ככל שכל מטפטף בקטע שואב מים.';
$ec_lang['ip_notes_3_term']='מגבלות';
$ec_lang['ip_notes_3_def']='מדגמן לחץ אספקה קבוע אחד (ללא עקומת משאבה), נתיב בדיקה יחיד בלבד (לא כל השדה), ועקומת מטפטף דו-פרמטרית (קבעו את המעריך קרוב ל-0 כדי לקרב מטפטף מווסת לחץ). מדווחים שני יחסי אחידות שונים, המופרדים בכוונה: q<sub>last</sub>/q<sub>avg,field</sub> הוא קירוב לאחידות ההתפלגות ברבע התחתון המקובלת (ממוצע הקבוצה הנמוכה ÷ ממוצע האוכלוסייה); אך קירוב זה מבוסס על מדגם ממודל קטן ותיקון שהמשתמש אמד, במקום המדגם הסטטיסטי המקובל של שדה מלא. כמו כן, שלוחת הבדיקה נבחרת בכוונה כמקרה הגרוע ביותר המשוער, כך שהממוצע הגולמי הבלתי-מתוקן שלה היה ממעיט בהערכת ממוצע השדה האמיתי וגורם לאחידות להיראות טובה יותר משהיא באמת; קלט Δהלחץ קיים בדיוק כדי לנטרל הטיה זו. ערכים של 1 ומעלה עדיין אפשריים לאחידות: פירושם רק שלחץ המטפטף האחרון נמצא בגובה או מעל אומדן ממוצע השדה, כך שמטפטף אחר הוא נקודת הלחץ הנמוכה ביותר. הדבר יכול לנבוע מכך שהמטפטף האחרון נמצא בקרקע נמוכה, או מכך שאומדן Δהלחץ קטן מדי. q<sub>last</sub>/q<sub>design</sub> היא בדיקה שונה, שאינה מדד אחידות, מול הספיקה הנקובה של היצרן — שימושית לזיהוי מערכת בעלת לחץ יתר או חסר באופן כללי, אך זו בדיקה נפרדת שיש לקרוא לצד מספר האחידות, מכיוון שספיקת התכנון/הנקובה אינה תלויה בלחץ העבודה הממוצע בפועל של המערכת.';
$ec_lang['ip_notes_4_def']='Christiansen, J.E. (1942). “Irrigation by sprinkling.” California Agricultural Experiment Station Bulletin 670. תקני ASAE/ASABE לתכנון מיקרו-השקיה משתמשים בגישת הפסד חיכוך רב-יציאה זהה.';
$ec_lang['ip_notes_5_term']='תכנון היישום';
$ec_lang['ip_notes_5_def']='קצב היישום וספיקת המערכת/הגוש משתמשים באומדן ספיקת המטפטף הממוצעת לשדה (q<sub>avg,field</sub> — הממוצע של שלוחת הבדיקה עצמה, מתוקן באומדן ה-Δלחץ שהוזן), ולא בקצב מנוחש: PR = q<sub>avg,field</sub> / A<sub>e</sub>, הניזון מהערך הממודל המתוקן. המרווחים ומספרי השלוחות/המטפטפים ברמת המערכת הם קלטים נפרדים כאן, מכיוון שנתיב הבדיקה מדגמן רק ענף אחד של המקרה הגרוע ביותר, לא כל שלוחה בשדה.';



// --- Branched Pipe Network (bpn_) --- English source ---
$ec_lang['bpn_main_menu']='רשת צנרת מסועפת';
$ec_lang['bpn_main_title']='מחשבון חינמי מקוון ללחץ ברשת צנרת מסועפת (ללא לולאות)';
$ec_lang['bpn_main_desc']='ספיקה ולחץ ברשת צנרת מסועפת (עצית)';
// Edited by TGH 2026-09-07
$ec_lang['bpn_h_source_tip']='עומד אספקה סטטי: עומד המקור בספיקה אפס. מפלס מים במאגר או במיכל מעל רום ההספקה, או עומד הסתימה של משאבה. הוסיפו נקודות אספקה 2 ו-3 כדי להגדיר עקומת משאבה או עקומת אספקה משתנה; הכלי קורא את העומד בספיקת התכנון.';
$ec_lang['bpn_elev_source']='רום אספקה';
$ec_lang['bpn_q_total']='ספיקה כוללת';
$ec_lang['bpn_q_total_tip']='הספיקה הכוללת היוצאת מהמקור (סכום כל הדרישות ברשת).';
$ec_lang['bpn_p_min']='הלחץ הנמוך ביותר';
$ec_lang['bpn_p_min_tip']='הלחץ הנמוך ביותר במורד הזרם בכל מקום ברשת; נקודת האספקה הקריטית.';
$ec_lang['bpn_method']='שיטת חיכוך';
$ec_lang['bpn_method_hw']='Hazen-Williams';
$ec_lang['bpn_method_dw']='Darcy-Weisbach';
$ec_lang['bpn_method_manning']='Manning';
$ec_lang['bpn_line_table_heading']='קווי צנרת';
$ec_lang['bpn_id_tip']='שם קו צנרת זה. קווים אחרים מתייחסים אליו בעמודת מזהה במעלה הזרם.';
$ec_lang['bpn_upstream']='מזהה במעלה הזרם';
// Edited by TGH 2026-09-07
$ec_lang['bpn_upstream_tip']='מזהה הקו המזין קו זה. השאירו ריק כדי לעקוב אחרי הקו שממש מעליו (קו טורי פשוט). הזינו כאן מזהה כדי להסתעף מקו אחר.';
$ec_lang['bpn_roughness_tip']='חספוס הצנרת עבור שיטת החיכוך שנבחרה: n של Manning, C של Hazen-Williams, או גובה חספוס e של Darcy-Weisbach (אורך). צינור פלסטיק חלק אופייני: n כ-0.009, C כ-150, e כ-0.0015 מ״מ.';
$ec_lang['bpn_demand']='דרישה';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_tip']='ספיקה קבועה המסופקת בקצה מורד הזרם של קו זה.';
$ec_lang['bpn_demand_mult']='מכפיל דרישה';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_mult_tip']='מכפיל את דרישת כל הקווים בבת אחת, להרצת שעת שיא או צמיחה עתידית. השתמשו ב-1 עבור הדרישות כפי שהוזנו.';
$ec_lang['bpn_elev_down']='רום מורד';
// Edited by TGH 2026-09-07
$ec_lang['bpn_q_line']='ספיקת הקו';
$ec_lang['bpn_q_line_tip']='הספיקה הכוללת שקו זה נושא: הדרישה שלו עצמו בתוספת כל דרישה במורד הזרם שהוא מזין.';
$ec_lang['bpn_p_down']='לחץ מורד';
// Edited by TGH 2026-09-07
// Edited by TGH 2026-09-07
$ec_lang['bpn_p_down_tip']='גובה הלחץ (מד לחץ) בצומת מורד הזרם של קו זה. ערך שלילי (מסומן) פירושו לחץ תת-אטמוספרי; יש לבדוק את התכנון.';
$ec_lang['bpn_sketch_heading']='תרשים הרשת';
$ec_lang['bpn_source_label']='מקור';
$ec_lang['bpn_line_problem']='קו זה אינו מחובר למקור: הוא מצביע על מזהה במעלה הזרם שאינו ידוע, מצביע על עצמו, חוזר על מזהה שקו אחר כבר משתמש בו, או יוצר לולאה. קווים שאינם מחוברים נשארים בלתי פתורים.';
$ec_lang['bpn_bad_id_short']='מזהה שגוי';


$ec_lang['bpn_pressure_warn']='לחץ נמוך/שלילי; בדקו תנאים תת-אטמוספריים';
$ec_lang['bpn_pressure_warn_short']='נמוך';
$ec_lang['bpn_notes_1_term']='טורי כברירת מחדל, הסתעפות כחריגה';
// Edited by TGH 2026-09-07
$ec_lang['bpn_notes_1_def']='אם מזהה במעלה הזרם נשאר ריק, הקו ממשיך את הקו שמעליו כצנרת טורית. הזינו מזהה של קו במעלה הזרם כדי להסתעף ממנו. ברירת המחדל היא צנרת טורית; עץ נוצר רק היכן שהוזנה הסתעפות.';
$ec_lang['bpn_notes_2_term']='רשתות מסועפות בלבד, ללא לולאות';
$ec_lang['bpn_notes_2_def']='לכל קו יש בדיוק קו אחד במעלה הזרם (עץ). כלי זה אינו פותר רשתות עם לולאות, הדורשות שיטות איטרטיביות (EPANET או דומה). מכיוון שברשת אין לולאות, הפתרון ישיר ומדויק.';
$ec_lang['bpn_notes_3_term']='ללא בקרות לחץ פעילות';
$ec_lang['bpn_notes_3_def']='ניתן להוסיף שסתום בעל הפסד מקומי קבוע (ערך k), אך לא שסתומי הפחתת לחץ או קיום לחץ (PRV/PSV). מצב הפתיחה/סגירה שלהם תלוי בספיקה ובלחץ, מה שהיה מחייב איטרציה.';
$ec_lang['bpn_supply2_q']='ספיקת אספקה 2';
$ec_lang['bpn_supply2_h']='עומד אספקה 2';
$ec_lang['bpn_supply3_q']='ספיקת אספקה 3';
$ec_lang['bpn_supply3_h']='עומד אספקה 3';
$ec_lang['bpn_supply_pt_tip']='נקודות עקומת אספקה 2 ו-3, אופציונליות. הזינו ספיקה ועומד לכל אחת כדי לדגם משאבה, או כל מקור שהעומד שלו יורד ככל שהוא מספק יותר; הכלי קורא את העומד בספיקת התכנון. נקודה 1 לעיל היא העומד הסטטי בספיקה אפס. השאירו את 2 ו-3 ריקות עבור עומד מאגר קבוע.';
$ec_lang['bpn_h_supply']='עומד אספקה';
$ec_lang['bpn_h_supply_tip']='עומד המקור בספיקת התכנון, נקרא מעקומת האספקה. שווה לעומד המקור שהוזן כאשר העקומה שטוחה (מאגר).';
$ec_lang['bpn_supply1_h']='עומד אספקה סטטי';
$ec_lang['lpn_main_menu']='רשת אספקת מים';
$ec_lang['lpn_main_title']='מידול חינמי מקוון לרשת חלוקת מים עם פותר EPANET';
$ec_lang['lpn_main_desc']='ניתוח רשת אספקת מים: ציירו רשת צנרת טבעתית או ייבאו קובצי EPANET';
$ec_lang['lpn_title_units']='יחידות {units}';
$ec_lang['lpn_tool_select']='בחירה';
$ec_lang['lpn_tool_add_junction']='צומת';
$ec_lang['lpn_tool_add_reservoir']='מאגר';
// A TANK is a separate asset from a reservoir (ROADMAP Task 248, 2026-08-14), not a
// reservoir with a level typed into it. A reservoir never runs down; a tank does. A
// steady-state solve cannot tell them apart, which is exactly why the two need different
// names on screen -- the difference is in what happens next, not in this instant.
$ec_lang['lpn_tool_add_tank']='מכל';
$ec_lang['lpn_tool_add_pipe']='צינור';
$ec_lang['lpn_tool_add_pump']='משאבה';
// A VALVE is a LINK, like a pipe and a pump -- it sits in the line between two nodes, not on a
// node (ROADMAP Task 248 phase 2, 2026-08-14). Four types are offered and the page names each one
// by what it does as well as by the abbreviation an engineer already knows, because the letters
// alone teach nobody and the words alone are longer than a modeller wants to read every time.
$ec_lang['lpn_tool_add_valve']='שסתום';
$ec_lang['lpn_tool_add_text']='טקסט';
// Junction and Pipe (Task 719): Tom's WaterCAD command, a junction, a pipe, a junction, a pipe, until Escape.
$ec_lang['lpn_tool_add_chain']='שרשרת צמתים וצינורות';
$ec_lang['lpn_tool_vertices']='נקודות עיקול';
// ---- CUSTOMERS: metered demands, lumped at the nearest node (ROADMAP Task 247) ----
// **THE FEATURE IS CALLED CUSTOMER AND NOTHING A PERSON READS SAYS METER** (Tom, 2026-09-18:
// *"This feature's name is Customer"*, and *"we are changing 'Meter' to 'Customer' all over in
// the interface"*). The key names still say meter and that is deliberate: renaming 26 translated
// files buys nothing a reader can see. A Customer is OURS -- EPANET has no such object, so there
// is no industry term to defer to. Everything hydraulic in these strings is EPANET's own word all
// the same -- demand, junction, pipe -- because inventing language an engineer does not recognise
// has been struck here three times. "Station along the pipe" is the survey word for a distance
// measured along a route, which is what it is.
$ec_lang['lpn_tool_add_meter']='לקוח';
$ec_lang['lpn_tool_add_meter_tip']='ציינו את נקודת הלקוח, ואז את החיבור שלו: קישור או צומת. הדרישה שמזינים ללקוח מתווספת לצומת בקצה הקרוב של אותו קישור.';
$ec_lang['lpn_mode_add_meter']='לקוח: ציינו היכן הלקוח, ואז בחרו את הצינור או הצומת המשרתים אותו. או הקישו Esc כדי לבטל.';
$ec_lang['lpn_pane_tab_customers']='לקוחות';
// The Shape table (Task 779). Closed is a polygon's closure, not a pipe's or valve's status, so it
// is a key of its own and not lpn_field_closed: many languages use different words for the two.
// Points is the column of the Shape's points, "Shape S1, point 2" in lpn_snap_shape_point.
$ec_lang['lpn_pane_tab_shapes']='צורות';
$ec_lang['lpn_pane_shape_closed']='סגורה';
$ec_lang['lpn_pane_shape_points']='נקודות';
$ec_lang['lpn_customer_heading']='לקוח {id}';
// ROADMAP Task 247. lpn_field_account and lpn_field_account_tip were DELETED 2026-09-19 (Tom:
// "Didn't I say to trash Account number since they can just make a Custom property for that or
// anything else?" and "Since Customer is a pseudo-node, what if we provide existing properties like
// Description and Tag instead of Account number? Then we aren't inventing something, and we incur no
// language debt."). A customer now carries lpn_field_desc and lpn_field_tag, the two identity
// strings every node and link already uses. Do not re-add an account key: a utility that wants a
// field of its own name makes a custom property.
$ec_lang['lpn_field_meter_demand']='דרישה לכל חיבור';
$ec_lang['lpn_field_meter_count']='מספר חיבורים';
$ec_lang['lpn_field_meter_total']='דרישה כוללת';
$ec_lang['lpn_field_meter_total_tip']='סך המתווסף לצומת הנקוב למטה.';
$ec_lang['lpn_field_meter_pipe']='אלמנט מחובר';
$ec_lang['lpn_field_meter_pipe_suggest']='האלמנט הקרוב ביותר הוא {id}. הקלידו כאן את המזהה שלו כדי לחבר אליו את הלקוח.';
// Task 247, Tom, 2026-09-25: a service connected exactly to a node reads as a node, never as a
// pipe at station 0 or 100. Shown in place of lpn_field_meter_pipe/station/offset, never beside
// them (renderCustomerFields()).
$ec_lang['lpn_field_meter_node']='מחובר אל';
$ec_lang['lpn_field_meter_node_tip']='הצומת שאליו לקוח זה מחובר. גררו את נקודת החיבור אל צינור כדי לספק לו במקום זאת מתחנה לאורך אותו צינור.';
$ec_lang['lpn_meter_pipe_unknown']='שום דבר בפרויקט זה אינו נקרא {id}, כך שהלקוח נשאר במקומו.';
// ROADMAP Task 247. A customer's demand follows a pattern exactly as a junction's does, so the
// heading is the junction's own whole label reused and only the tip is new: what it says that the
// junction's does not is that the number the pattern multiplies is the TOTAL, count included.
$ec_lang['lpn_meter_pattern_unknown']='שום תבנית בפרויקט זה אינה נקראת {id}, כך שהלקוח נשאר כפי שהיה.';
$ec_lang['lpn_meter_placed']='לקוח {id} נוסף. הזינו את התיאור והדרישה שלו בטבלת הלקוחות, או בחרו בו במצב בחירה כדי לפתוח את תיבת המאפיינים שלו.';
$ec_lang['lpn_field_meter_pipe_tip']='האלמנט שאליו מתחבר חיבור השירות של הלקוח. הקלידו כאן, או בטבלת הלקוחות, את המזהה של אלמנט אחר כדי לשנות אותו, או גררו את נקודת החיבור אל אלמנט אחר.';
$ec_lang['lpn_field_meter_station']='מיקום לאורך הצינור (%)';
$ec_lang['lpn_field_meter_station_tip']='המרחק לאורך הצינור עד חיבור השירות, באחוזים מהצינור מהצומת הראשון שלו עד השני. 0 הוא בקצה אחד ו-100 בקצה השני. העיגול על הצינור עושה את אותו הדבר בעזרת הסמן.';
$ec_lang['lpn_field_meter_offset']='היסט מהצינור';
$ec_lang['lpn_field_meter_offset_tip']='ערך חיובי הוא מימין לצינור, כשמסתכלים מהצומת הראשון שלו לעבר השני. הקלדת ערך כאן יכולה להעביר את הלקוח לצד השני של הקו הראשי, והיא תמיד מיישרת בניצב את קו החיבור אל הקו הראשי.';
$ec_lang['lpn_field_meter_lumped']='מתווסף לצומת';
$ec_lang['lpn_field_meter_lumped_tip']='הצומת הקרוב ביותר; דרישות הלקוח מתווספות שם.';
$ec_lang['lpn_node_customers']='דרישות לקוחות';
$ec_lang['lpn_node_customers_tip']='רשימת הלקוחות שנוספו כאן מפני שזה היה הצומת הקרוב ביותר שלהם. דרישות הלקוחות הן בנוסף לדרישות האחרות הרשומות כאן. לקוח נערך במקום שבו הוא נמצא על המפה או בטבלת הלקוחות.';
$ec_lang['lpn_node_customers_sum']='{total} {unit} מתוך לקוחות ({n})';
$ec_lang['lpn_customer_detached']='⚠ לקוח זה אינו מחובר לצינור, כך שדרישתו אינה כלולה בתוצאות. מחקו אותו, או ציירו צינור והעבירו את הלקוח אליו.';
$ec_lang['lpn_customer_fixed_head']='⚠ הקצה הקרוב של אותו צינור מחזיק מפלס מים קבוע, כך שדרישה זו אינה משפיעה על הסימולציה.';
$ec_lang['lpn_customer_node_inactive']='הלקוח הזה משויך לצומת שאינו פעיל בתרחיש זה, ולכן הדרישה שלו אינה חלק מהפתרון.';
$ec_lang['lpn_customer_detached_count']='לקוחות שאינם מחוברים לצינור ({n}). דרישתם אינה נכללת בחשבון.';
$ec_lang['lpn_meter_pick_pipe']='כעת בחרו את הצינור או הצומת המשרתים לקוח זה. הלקוח נשאר במקום שבו הוצב. הקישו Escape כדי לבטל.';
$ec_lang['lpn_inp_export_flat_customers']='לקובץ EPANET אין לקוחות. הדרישה של הלקוחות בפרויקט זה ({n}) נכתבת כשורת דרישה בצומת שכל לקוח משויך אליו, בשם תגית הלקוח. הקובץ אינו רושם את הלקוח עצמו: את מיקומו, את הצינור המשרת אותו, את המקום לאורך הצינור שבו חיבור השירות מתחבר, או כמה חיבורים הוא מייצג. מידע זה נשאר בפרויקט; שמרו את קובץ הפרויקט כדי לשמור אותו.';

$ec_lang['lpn_area_hint_window_start']='ציינו פינה אחת של החלון.';
$ec_lang['lpn_area_hint_window_go']='ציינו את הפינה הנגדית כדי לסיים.';
$ec_lang['lpn_area_hint_lasso_start']='ציינו נקודה כדי להתחיל את המתאר.';
$ec_lang['lpn_area_hint_lasso_go']='הזיזו כדי לצייר את המתאר. ציינו את הנקודה האחרונה כדי לסיים.';
$ec_lang['lpn_area_hint_polygon_start']='ציינו את הפינה הראשונה של שטח המצולע. לחצו פעמיים כדי לסיים.';
$ec_lang['lpn_area_hint_polygon_go']='ציינו כל פינה. לחצו פעמיים על האחרונה כדי לסיים.';
// Tom, 2026-09-08, his own sentence: *"Hold Shift during selection to preserve the existing
// selection set and toggle (add/remove) affected assets."* Reworded so "toggle" needs no gloss.
$ec_lang['lpn_area_hint_shift']='החזיקו את Shift בזמן הבחירה כדי להמשיך עם הבחירה הקיימת, ולהוסיף או להסיר (החלפה) את מה שאתם בוחרים.';
// On a finger a window or a lasso is press, drag, lift (Tom, 2026-09-08); the polygon keeps its
// taps and its own two sentences above.
$ec_lang['lpn_area_hint_touch_start']='לחצו על המפה וגררו סביב מה שאתם רוצים, ואז הרימו את האצבע.';
$ec_lang['lpn_area_hint_touch_go']='גררו סביב מה שאתם רוצים, ואז הרימו את האצבע כדי לסיים.';
// The bubble's own dismissal (Tom, 2026-09-08: *"we better make the area help bubble
// dismissable with a 'Show this' checkbox"*). His words, unchanged. The way back is the
// Settings row below, because a checkbox that hides the box it sits in cannot undo itself.
$ec_lang['lpn_area_hint_show']='הצג זאת';
$ec_lang['lpn_multi_title']='{n} נבחרו';
$ec_lang['lpn_multi_varies']='משתנה';
$ec_lang['lpn_multi_applied']='הוגדר {prop} עבור {n}.';
$ec_lang['lpn_multi_no_fields']='לאלה אין דבר שניתן להגדיר יחד כאן.';
$ec_lang['lpn_pane_pasted']='תאים שהודבקו ({n}). תאים שלא שונו ({skipped}).';
// Added after "This network has none of these yet." on an empty table, which is where a paste lands.
$ec_lang['lpn_pane_paste_here']='בחרו אזור זה והדביקו שורות מגיליון אלקטרוני כדי להוסיף אותן.';
// Asked before a paste as plain text (Ctrl+Shift+V, the one paste that can change IDs) would change the ID of {n} rows
// that already exist; the buttons are Paste and Cancel. Tom asked it to say what will happen (2026-12-21).
$ec_lang['lpn_pane_paste_ids_differ']='מזהים שההדבקה משנה ({n}). לחצו על הדבקה כדי לשנות את שמות השורות האלה. לחצו על ביטול כדי לא לשנות דבר.';
// A paste that would add rows is refused whole when any row fails. {reasons} is one or more of the
// Row sentences below, each naming the row of the pasted block, counted from 1.
$ec_lang['lpn_pane_paste_refused']='שום דבר לא הודבק. {reasons}';
$ec_lang['lpn_pane_paste_more']='שורות עם בעיות שלא מוצגות כאן: {n}.';
$ec_lang['lpn_pane_paste_no_id']='שורה {row}: שורה חדשה זקוקה למזהה.';
$ec_lang['lpn_pane_paste_bad_id']='שורה {row}: למזהה {id} יש רווח או גרש בתוכו.';
$ec_lang['lpn_pane_paste_id_taken']='שורה {row}: המזהה {id} כבר בשימוש.';
$ec_lang['lpn_pane_paste_id_twice']='שורה {row}: המזהה {id} משמש פעמיים בהדבקה זו.';
// {first} and {second} are the project's two coordinate names, such as Latitude and Longitude.
$ec_lang['lpn_pane_paste_no_position']='שורה {row}: צומת חדש זקוק גם ל-{first} וגם ל-{second}.';
$ec_lang['lpn_pane_paste_no_ends']='שורה {row}: קישור חדש זקוק לצומת מ- ולצומת אל.';
$ec_lang['lpn_pane_paste_no_node']='שורה {row}: הצומת {id} עדיין אינו קיים. הדביקו קודם את הצמתים שלכם, ולאחר מכן את הקישורים.';
$ec_lang['lpn_pane_paste_same_ends']='שורה {row}: מ- ואל הם אותו צומת.';
// {text} is what was pasted and {col} is the column heading, with its unit, such as Diameter (in).
$ec_lang['lpn_pane_paste_bad_cell']='שורה {row}: {text} אינו {col} תקין.';
// A new Text's position, the same rule paste-creates-rows gives a new node ({first}/{second} are
// the project's two coordinate names).
$ec_lang['lpn_pane_paste_text_no_position']='שורה {row}: טקסט חדש זקוק גם ל-{first} וגם ל-{second}.';
// {id} is what the Text table's own Attached to cell named.
$ec_lang['lpn_pane_paste_no_anchor']='שורה {row}: {id} אינו צומת או צינור ברשת זו עדיין. הדביקו אותו קודם, ולאחר מכן את הטקסט הזה.';
$ec_lang['lpn_pane_paste_customer_no_position']='שורה {row}: לקוח חדש זקוק גם ל-{first} וגם ל-{second}.';
$ec_lang['lpn_pane_paste_shape_no_points']='שורה {row}: צורה חדשה זקוקה לנקודות.';
// {pair} is the Points heading's own pair in this project's axis words: X/Y, N/E or Lat/Lon.
$ec_lang['lpn_pane_paste_shape_bad_points']='שורה {row}: {text} אינו רשימת נקודות. כתבו כל נקודה בצורה {pair}, עם נקודה (.) כסימן עשרוני, והפרידו בין הנקודות באמצעות |.';
$ec_lang['lpn_pane_paste_shape_closed_few']='שורה {row}: צורה סגורה זקוקה לשלוש נקודות לפחות.';
$ec_lang['lpn_pane_paste_no_customer_ref']='שורה {row}: לקוח חדש זקוק לצינור או צומת מחובר.';
$ec_lang['lpn_pane_paste_no_pipe']='שורה {row}: הצינור {id} עדיין אינו קיים. הדביקו קודם את הצינורות שלכם, ולאחר מכן את הלקוחות.';
$ec_lang['lpn_pane_paste_no_customer_node']='שורה {row}: הצומת {id} עדיין אינו קיים. הדביקו קודם את הצמתים שלכם, ולאחר מכן את הלקוחות.';
$ec_lang['lpn_pane_paste_customer_node_no_pipe']='שורה {row}: לצומת {id} אין צינור שאליו לקוח יכול להתחבר.';
$ec_lang['lpn_pane_filled']='תאים שמולאו למטה ({n}). תאים שלא שונו ({skipped}).';
$ec_lang['lpn_pane_filldown']='מילוי למטה';
$ec_lang['lpn_pane_delete_element']='מחיקת אלמנט';
$ec_lang['lpn_pane_delete_elements']='מחיקת אלמנטים';
$ec_lang['lpn_pane_fill_none']='שום דבר בבחירה זו לא ניתן למילוי למטה.';
$ec_lang['lpn_pane_ctrlenter_filled']='תאים שמולאו ({n}). תאים שלא שונו ({skipped}).';
$ec_lang['lpn_pane_hide_col']='הסתרת עמודה זו';
$ec_lang['lpn_pane_hide_cols']='הסתרת עמודות אלה';
$ec_lang['lpn_pane_show_all_cols']='הצגת כל העמודות';
$ec_lang['lpn_pane_sort_asc']='מיון עולה';
$ec_lang['lpn_pane_sort_desc']='מיון יורד';
$ec_lang['lpn_pane_manage_cols']='ניהול עמודות…';
$ec_lang['lpn_pane_manage_cols_title']='ניהול עמודות';
$ec_lang['lpn_pane_manage_cols_show']='הצגה';
$ec_lang['lpn_pane_manage_cols_up']='הזזה למעלה';
$ec_lang['lpn_pane_manage_cols_down']='הזזה למטה';
$ec_lang['lpn_pane_manage_cols_top']='הזזה להתחלה';
$ec_lang['lpn_pane_manage_cols_bottom']='הזזה לסוף';
$ec_lang['lpn_pane_manage_cols_width']='רוחב (em)';
$ec_lang['lpn_pane_width_tip']='רוחבי העמודות נשמרים בדפדפן זה ולא בפרויקט. לחצו פעמיים על מפריד עמודות כדי לשחזר את רוחב ברירת המחדל.';
$ec_lang['lpn_pane_colmenu_tip']='הסתרה או ניהול עמודות';
$ec_lang['lpn_tool_area_window']='בחירת חלון';
$ec_lang['lpn_tool_area_lasso']='בחירת לאסו';
$ec_lang['lpn_tool_area_polygon']='בחירת מצולע';
$ec_lang['lpn_tool_delete']='מחיקה';
$ec_lang['lpn_tool_zoom_extent']='התאמה לתצוגה';
$ec_lang['lpn_tool_zoom_selection']='תקריב לבחירה';
$ec_lang['lpn_tool_zoom_window']='תקריב לחלון';
$ec_lang['lpn_zoom_in']='הגדלה';
$ec_lang['lpn_zoom_out']='הקטנה';
$ec_lang['lpn_field_text_bold']='טקסט מודגש';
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
$ec_lang['lpn_field_text_anchor']='מחובר אל';
$ec_lang['lpn_field_text_align']='יישור אופקי';
$ec_lang['lpn_field_text_align_left']='שמאל';
$ec_lang['lpn_field_text_align_center']='מרכז';
$ec_lang['lpn_field_text_align_right']='ימין';
$ec_lang['lpn_field_text_valign']='יישור אנכי';
$ec_lang['lpn_field_text_valign_top']='למעלה';
$ec_lang['lpn_field_text_valign_middle']='אמצע';
$ec_lang['lpn_field_text_valign_bottom']='למטה';
$ec_lang['lpn_field_text_rotation']='זווית (מעלות)';
$ec_lang['lpn_field_text_match_pipe']='פנו לזווית הקישור הקרוב ביותר';
$ec_lang['lpn_field_text_flip']='סובב 180°';
// A Text object may follow a junction, reservoir or tank, or a station along a pipe, pump or
// valve (Task 502). This row names what it is following. OUR VOCABULARY: the element is a Text.
$ec_lang['lpn_field_text_attached']='מצורף אל';
// **THE TIP CARRIES THE MISSING ROWS** (Tom, 2026-09-08: *"in its properties, there are no
// alignment selectors. An old text does have alignment selectors."*). A Text placed near a node or
// a pipe follows it, and an attached Text is not offered the two alignment rows (his own 2026-08-18
// ruling: the leader decides). Nothing said so, so two Texts that look alike offered different
// controls; this row already states the attachment, so it is where the consequence belongs.
$ec_lang['lpn_field_text_attached_tip']='טקסט זה הוצב קרוב מספיק לאלמנט כדי לעקוב אחריו, ולכן הוא זז יחד עם אותו אלמנט ויש לו קו מוביל. טקסט על קו מוביל מקבל את היישור האופקי והאנכי שלו מהצד שבו הוא נמצא, ולכן שתי השורות האלה אינן מוצעות כשהוא מצורף.';
// **A JUNCTION'S OWN EMITTER, THE ROW THAT WAS MISSING** (Task 191; Tom, 2026-09-08: *"emitter
// coeff. ... should be under Node properties."*). EPANET states the coefficient per junction and
// the exponent once for the whole model, which is why only the second had a control.
// runtime: units appended -- the page writes the flow and pressure unit tokens after the label, so
// the value names no unit itself.
$ec_lang['lpn_field_emitter']='מקדם מטפטף';
$ec_lang['lpn_field_emitter_tip']='זרימת יציאה נוספת התלויה בלחץ, עבור ממטרה, פתח פתוח, או דליפה מדומה. הספיקה המשתחררת היא מקדם זה כפול הלחץ בחזקת מעריך המטפטף, הנקבע פעם אחת עבור הרשת כולה תחת הגדרות, חישוב, הידראוליקה. השאירו זאת ריק בצומת רגיל.';
$ec_lang['lpn_field_elev']='רום';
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
$ec_lang['lpn_field_head']='עומד';
// 'head' is a documented trap term in glossary.json (anatomical head; pressure). The tip says
// outright that it is a height and not a pressure, which is the exact confusion the glossary's
// avoid list guards against.
$ec_lang['lpn_field_head_tip']='מפלס פני המים במאגר, נמדד כעומד, לא כלחץ. השאירו ריק כדי להציב את פני המים ברום המאגר.';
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
$ec_lang['lpn_field_tank_base_elev']='רום תחתית';
$ec_lang['lpn_field_tank_base_elev_tip']='רום תחתית המכל, שממנו נמדדים עומק המים והנפח. אם נשאר ריק, התחתית נמצאת ברום הקרקע.';
$ec_lang['lpn_tank_ground_elev_tip']='רום הקרקע במכל. הלחץ במכל נמדד מכאן, כמו בצומת.';
$ec_lang['lpn_field_tank_level']='עומק התחלתי';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_level_tip']='עומק המים העומדים במכל, נמדד כלפי מעלה החל מתחתית המכל. פני המים הם רום תחתית המכל בתוספת עומק זה.';
$ec_lang['lpn_field_tank_minlevel']='עומק מים מזערי';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_minlevel_tip']='עומק המים שבו המכל נחשב ריק, נמדד כלפי מעלה החל מתחתית המכל.';
$ec_lang['lpn_field_tank_maxlevel']='עומק מים מרבי';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_maxlevel_tip']='עומק המים שבו המכל מלא, נמדד כלפי מעלה החל מתחתית המכל.';
$ec_lang['lpn_field_tank_diameter']='קוטר המכל';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_diameter_tip']='רוחב המכל מצד לצד. הוא ביחידות רום, לא ביחידות קוטר הצינורות. הוא קובע כמה מים עומק נתון מחזיק.';
// 'head' is a documented trap term in glossary.json. This tip names it as a level, which is the
// same guard lpn_field_head_tip carries for the reservoir.
// Edited by TGH 2026-09-07
$ec_lang['lpn_tank_head_tip']='רום פני המים במכל: רום התחתית בתוספת עומק המים.';
$ec_lang['lpn_close']='סגור';
// The corner buttons beside every standing box's X (Task 441). Each is an icon-only button, so the
// value is its name: the hover tip and the screen reader's label at once. Auto-hide is a toggle and
// says its state through aria-pressed, so one wording serves both states (AutoCAD's own word).
$ec_lang['lpn_dock_left']='עגינה בצד שמאל של המפה';
$ec_lang['lpn_dock_right']='עגינה בצד ימין של המפה';
$ec_lang['lpn_dock_float']='צף';
$ec_lang['lpn_dock_autohide']='הסתרה אוטומטית';
// The property popup's own name, in its drag bar (Tom, 2026-09-08: *"maybe the right title is
// 'Properties'"*). It names the BOX, not the element in it: lpn_popup_title below the bar carries
// the element's id and its rename box, and the two are read one under the other.
$ec_lang['lpn_popup_boxtitle']='מאפיינים';
// What a docked Properties box says while nothing is selected: it stays in its dock (Tom, 2026-10-07).
$ec_lang['lpn_popup_none']='לא נבחר דבר. בחרו אלמנט על המפה כדי לראות את מאפייניו.';
$ec_lang['lpn_empty_hint']='השתמשו בקובץ, פרויקט חדש כדי לפתוח דוגמה. או התחילו בהוספת מאגר, צומת וצינור מסרגל הכלים.';
// ROADMAP Task 647, Tom 2026-09-13: a project with elements, none of which the current view can
// see, reads exactly like a lost project unless something says otherwise. Shown in a centred
// overlay on the map (see #lpn_offscreen_notice in Looped-Network.php), paired with a "Zoom to
// fit" button that reuses lpn_tool_zoom_extent rather than a second copy of that string.
$ec_lang['lpn_offscreen_intact']='הרשת שלכם שלמה.';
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
$ec_lang['lpn_examples_welcome']='ברוכים הבאים למידול רשתות אספקת מים, עם פותר EPANET';
$ec_lang['lpn_examples_heading']='פתיחת עותק של דוגמה';
$ec_lang['lpn_examples_sub']='כל דוגמה נפתחת כעותק. ערכו ושמרו אותו, או פתחו עותק חדש כדי להתחיל מחדש.';
$ec_lang['lpn_examples_open']='פתח';
$ec_lang['lpn_examples_menu']='פתיחת דוגמה…';
$ec_lang['lpn_examples_blank']='או התחילו כאן';
// The SAME exit, worded for the other way in, is lpn_close (Task 699 merged its own 'Close' key
// into it). Opened from File the user already has work on screen, so "start with a blank map"
// reads as "discard it" and they do not dare press the only button that leaves (Tom, 2026-08-17:
// "I can't back out of the gallery... I am forced to open an example"). Closing never touches a
// project either way.
$ec_lang['lpn_examples_size']='צמתים: {nodes}, קישורים: {links}';
$ec_lang['lpn_examples_failed']='לא ניתן היה לטעון את הדוגמאות. השתמשו בקובץ, פרויקט חדש כדי להתחיל שרטוט.';
$ec_lang['lpn_examples_loading']='טוען דוגמאות…';
// Two new Help rows (Tom, 2026-08-14). "Fix something" is a VERB, which is the point: it invites
// the small correction people actually send -- a wrong word, a bad number -- rather than sounding
// like a request for money or code, which is what "Contribute" reads as to most visitors. It opens
// contact.php, the same place the old page-bottom invitation went.
$ec_lang['lpn_help_fix']='תיקון בעיה';
$ec_lang['lpn_help_notes']='הערות על עמוד זה';
$ec_lang['lpn_guide_about_heading']='על מחשבון זה';
$ec_lang['lpn_guide_group_from']='מתוך {menu}';
$ec_lang['lpn_guide_menu_named']='תפריט {menu}';
// **THE NEW BOX, TASK 745** (Tom, 2026-09-29: reorganize Help into three groups, with a new
// "Tables and Hotkeys" box gathering all table help and all keyboard shortcuts). One key names
// both the Help row and the box's own title bar, the same pattern lpn_help_notes already carries
// for the Notes box.
$ec_lang['lpn_help_hotkeys']='טבלאות ומקשי קיצור';
// **THE USER GUIDE** (Tom, 2026-10-06: "Maybe items 2 and 3 combined into a simple User Manual or
// whatever the 2026 thing is?"; Ida's design). Names both the Help row and the box's title bar. It
// replaces lpn_help_hotkeys and the Help > Toolbar fly-out (lpn_help_icons, which still heads the
// box's Toolbar section).
$ec_lang['lpn_help_manual']='מדריך';
// The Guide's contents rail, its search, its Boxes section and the "?" in every box's title bar.
$ec_lang['lpn_guide_contents']='תוכן העניינים';
$ec_lang['lpn_guide_rail_hide']='הסתרת תוכן העניינים';
$ec_lang['lpn_guide_rail_show']='הצגת תוכן העניינים';
$ec_lang['lpn_guide_search']='חיפוש במדריך';
$ec_lang['lpn_guide_boxes_heading']='תיבות';
$ec_lang['lpn_guide_boxes_intro']='ניתן להזיז כל תיבה, לשנות את גודלה, לעגן אותה בצד שמאל או ימין של המפה, או לסגור אותה. סימן ה-? בשורת הכותרת של תיבה פותח את העזרה שלה.';
// Tom's own wording, 2026-10-07 (his typo "to not" corrected). Below lpn_guide_boxes_intro.
$ec_lang['lpn_guide_boxes_autohide']='כשהמצביע עוזב, תיבה ללא מיקוד מוסתרת לאחר השהיה קצרה. תיבה עם מיקוד מוסתרת כשלוחצים מחוצה לה, לוחצים Esc, או עוברים ממנה ב-Tab כשהמצביע במקום אחר.';
$ec_lang['lpn_guide_box_help']='עזרה לתיבה זו';
// A Boxes entry whose box shares its name with a section of the Guide ("Screenshot"), in the Guide
// only, so its Contents list does not show one word twice. Keep {box} as it is.
$ec_lang['lpn_guide_box_named']='תיבת {box}';
// Above the Toolbar rows, shown only while some are dimmed (on a phone, or Calculate while
// Recalculate automatically is on): a grey name otherwise reads as a disabled button.
$ec_lang['lpn_guide_dimmed']='שם עמום הוא כפתור המוסתר כעת בסרגל הכלים.';
// One entry in the Guide's Boxes section for each box, shown by the "?" in its title bar. Fire flow,
// Critical assets, and Demand scaling carry theirs in lpn_ff_intro and the keys that follow it.
$ec_lang['lpn_guide_text_popup']='מציג את המאפיינים של האלמנט שנבחר, או של כמה אלמנטים שנבחרו. התיבה נפתחת לצד הבחירה או במקום שאליו הוזזה לאחרונה. ערך שנערך משנה את הרשת מיד, ותווית האלמנט במפה וחלונית הטבלאות מתעדכנות יחד איתו. תוצאות מחושבות מוצגות כשורות לקריאה בלבד ואי אפשר לערוך אותן.';
$ec_lang['lpn_guide_text_find_popup']='מאתר את האלמנטים העומדים בתנאי, כגון כל צינור קטן מ-8 אינץ\' או כל צומת מתחת ל-40 psi, ויכול לשנות מאפיין אחד בכולם בפעולה אחת. השתמשו בו כדי לבדוק מודל לפני פתרונו (רום חסר, קוטר שהוזן ביחידה שגויה), כדי לרשום מקומות בעייתיים לאחר פתרונו (לחץ נמוך, מהירות גבוהה) וכדי לבצע תיקון אחד באלמנטים רבים.\n\nהרשימות מה לחפש, מאפיין, תנאי וערך בונות תנאי אחד וכותבות אותו כשורת טקסט בתיבת השאילתה. אפשר גם לערוך את השורה ישירות, והרשימות עוקבות אחריה. שאילתה שהרשימות אינן יכולות להביע, כגון שני תנאים המחוברים ב-OR, מסתירה את הרשימות עד שלוחצים על הכפתור השתמשו בבקרות במקום. כדי לחפש, הקישו Enter בתיבת השאילתה או לחצו על הכפתור חפש.';
$ec_lang['lpn_guide_text_settings_box']='מכילה את ההגדרות של הפרויקט הפתוח ושל הדפדפן הזה, מסודרות בקטעים. בחרו מים, הגדרות כדי לפתוח אותה. שני כפתורים, שחזור ברירות מחדל והתחילו מחדש, מאפסים אותן. אפשר לחפש בתיבה: הקלידו מילה אחת או יותר בשדה חיפוש הגדרות כדי להציג רק את ההגדרות שמזכירות את כולן. המיקום והגודל של התיבה הזו נשמרים בדפדפן הזה בלבד.';
$ec_lang['lpn_guide_text_library_box']='מכילה את התבניות, העקומות, סוגי הצינורות, רשימות האביזרים, הבקרות והכללים של הפרויקט, כל אחד בקטע משלו. בחרו מים, ספריות כדי לפתוח אותה. אלמנט מפנה לתבנית, לעקומה, לסוג צינור או לרשימת אביזרים לפי המזהה של הפריט, והפריט נוצר, נערך ונמחק כאן. כולם נשמרים עם הפרויקט, וביטול מבטל עריכה שנעשתה כאן. המיקום והגודל של התיבה נשמרים בדפדפן הזה בלבד.';
$ec_lang['lpn_guide_text_energy_box']='מדווחת על צריכת האנרגיה, ההספק השיאי והעלות של כל משאבה בהדמיית התקופה המורחבת האחרונה, לפי היעילות של כל משאבה ומחיר האנרגיה שנקבע תחת הגדרות, אנרגיה. היא דורשת משך ריצה כולל בהגדרות ורשת פתורה. היא אינה משנה את הרשת.';
$ec_lang['lpn_guide_text_contour_box']='שולטת בתרשים קווי המתאר המצויר על המפה מהמאפיין של הצמתים שנבחר ב-”צביעת צמתים לפי”, בערכת הצבעים שנבחרה בהגדרות, הדמיה, צבעי צמתים: המילוי והאטימות שלו, עד כמה הצבע מתפשט מכל צינור, ומרווח קווי המתאר והתוויות שלהם. כשנבחר ”ללא צבע” אין מאפיין לשרטט ושום דבר אינו מצויר. ”הצגת התרשים” מציירת את התרשים או מסתירה אותו ואינה משנה שום הגדרה אחרת; צבעי הצמתים נשארים כפי שהם. היא משנה רק את התצוגה, לא את הרשת.';
$ec_lang['lpn_guide_text_scncmp_box']='פותרת כל תרחיש שסומן במנהל התרחישים, כולם אלא אם הסימונים נוקו, מעותק של השרטוט, ומציגה בטבלה לכל תרחיש את מספר הערכים המותאמים, מכפיל הדרישה, משך הריצה הכולל, צעד הזמן ההידראולי, הלחץ הנמוך ביותר והמהירות הגבוהה ביותר. בחרו מים, דוחות, השוואת תרחישים כדי לפתוח אותה. ההשוואה מתחילה כשהתיבה נפתחת, ומתחילה שוב אחרי כל עריכה כל עוד התיבה פתוחה.\n\nהיא אינה משנה את הפרויקט, והתרחיש הפתוח נשאר כפי שהיה.';
$ec_lang['lpn_guide_text_rptbox']='מציגה את דוח הטקסט שכתב מנוע EPANET עבור הדמיית התקופה המורחבת האחרונה, כולל האזהרות שלו וסיכום הרשת. כל הדמיית תקופה מורחבת מחליפה אותו; פתרון ברגע בודד אינו מחליף אותו, ועריכה משאירה את הדוח הקודם במקומו.';
$ec_lang['lpn_guide_text_status_box']='מפרטת, לפי סדר הזמן, כל שינוי במהלך הדמיית התקופה המורחבת האחרונה: משאבה, שסתום או צינור שנפתחים או נסגרים, מכל שמתחיל להתמלא או להתרוקן או שהופך למלא או לריק, וכל צעד זמן שלא התכנס במלואו. רק שינויים מפורטים, לא כל צעד זמן.';
$ec_lang['lpn_guide_text_full_box']='מפרטת כל צומת וכל קישור בכל צעד זמן דיווח, ביחידות המוצגות בחלונית טבלאות. ללא הדמיית תקופה מורחבת היא מציגה את הפתרון הנוכחי ברגע בודד. הורדה, העתקה או הדפסה כוללות כל צעד זמן, והטבלה מציגה אחד בכל פעם.';
$ec_lang['lpn_guide_text_calib_box']='משווה קובץ של מדידות שדה עם התוצאות המחושבות באותם מקומות ובאותם זמנים, קובץ אחד לכל פרמטר. הקובץ נשמר להפעלה הנוכחית בלבד ואינו נשמר עם הפרויקט.';
$ec_lang['lpn_guide_text_hotkeys_popup']='המדריך למשתמש. הקטעים שלו הם שימוש במדריך, סרגל כלים, תפריטים, מפה, צילום מסך, טבלאות, תיבות, על המחשבון הזה והערות על העמוד הזה. סרגל כלים ותפריטים מפרטים כל כפתור בסרגל הכלים וכל שורת תפריט עם קיצור המקלדת שלהם, בתיבות יש רשומה לכל תיבה, ושאר הקטעים מתארים מה העמוד עושה. בחירה בשורה מראה היכן הפקד נמצא; היא לעולם אינה מפעילה אותו. לחצו Ctrl+K כדי לחפש, או / כשהמדריך במיקוד. Ctrl+K אינו מחפש כשפתוחה שאלה.';
// The Find and replace chapter beyond its opening paragraphs, in the Guide's Boxes section
// (Tom, 2026-10-07). Each _def is HTML: keep the tags. A query inside <code> runs as written in
// English on a page in any language; translate it with the words the Find box shows in your
// language, or leave it in English. Asset IDs (60, 247, 330) and the numbers are measured on Net1
// and Net3 by dev/lpn-spike/user-guide-find-harness.js: never change them in translation.
$ec_lang['lpn_guide_find_query_term']='שפת השאילתה';
$ec_lang['lpn_guide_find_query_def']='<table class="lpn-notes-table"><tbody><tr><td><code>Scope.Property condition value</code></td><td>תנאי אחד. ההיקף הוא הכול, צומת, מאגר, מכל, צינור, משאבה, שסתום, טקסט, לקוח או מקור. המאפיין הוא כל רשומה ברשימה <strong>מאפיין</strong> עבור אותו היקף.</td></tr><tr><td>תנאים</td><td>שווה ל, גדול מ, קטן מ, מכיל, n הגבוהים ביותר, n הנמוכים ביותר וריק. התנאי מכיל חל על טקסט בלבד. בתנאים n הגבוהים ביותר ו-n הנמוכים ביותר, n הוא מספר, כמו ב-5 הגבוהים ביותר. עם האות n עצמה, כמו ב-<code>Pipe.Velocity n highest</code>, או כשתיבה <strong>ערך</strong> ריקה, מפורטים 10 אלמנטים. התנאי ריק מוצא את האלמנטים שאין להם ערך עבור המאפיין. לקישוריות יש ארבעה תנאים והיא אינה מקבלת ערך.</td></tr><tr><td>ערכים</td><td>מספר מוזן ללא יחידתו, ביחידה המוצגת ב<strong>מאפיינים</strong> ובחלונית <strong>טבלאות</strong>: 40, לא 40 psi. טקסט, כולל מזהה, מוקף במירכאות בודדות או כפולות: <code>\'60\'</code>.</td></tr><tr><td>וגם, או וסוגריים</td><td>וגם (AND) מוערך לפני או (OR), וסוגריים מקבצים תנאים. NOT אינו זמין.</td></tr><tr><td>איות</td><td>אין הבחנה בין אותיות גדולות לקטנות. המילים באנגלית מתקבלות בכל שפה, ולכן שאילתה שהועתקה ממדריך זה פועלת בעמוד בכל שפה.</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_examples_term']='דוגמאות על Net3';
$ec_lang['lpn_guide_find_examples_def']='<p>פתחו את הדוגמה Net3 כדי לעקוב אחר הדוגמאות. הלחץ ב-psi והמהירות ב-ft/s.</p><table class="lpn-notes-table"><tbody><tr><td><code>Everything.ID equal to \'60\'</code></td><td>צומת 60 וצינור 60. לצומת ולצינור יכול להיות אותו מזהה, ולכן חיפוש מזהה תחת הכול עשוי להחזיר יותר מאלמנט אחד.</td></tr><tr><td><code>Junction.Pressure below 40</code></td><td>צמתים 10, 40, 50, 20 ו-153, הלחץ הנמוך ביותר ראשון. בצומת 10 הלחץ הוא -0.6 psi, לחץ שלילי הדורש בדיקה.</td></tr><tr><td><code>Pipe.Velocity 5 highest</code></td><td>צינורות 60, 125, 329, 123 ו-149, המהירות הגבוהה ביותר ראשונה. בצינור 60 המהירות היא 9.3 ft/s.</td></tr><tr><td><code>Junction.Pressure below 20 OR Pipe.Velocity above 5</code></td><td>צמתים 10, 20, 40 ו-50, וצינורות 60, 125 ו-329: לחצים נמוכים ומהירויות גבוהות ברשימה אחת.</td></tr><tr><td><code>Junction.Pressure below 40 AND Junction.Elevation above 100</code></td><td>צמתים 10, 20, 40 ו-50, הלחצים הנמוכים בקרקע גבוהה. שני התנאים חייבים לחול על אותו סוג אלמנט: <code>Junction.Pressure below 40 AND Pipe.Velocity above 3</code> אינו תואם דבר, כי אין אלמנט שהוא גם צומת וגם צינור.</td></tr><tr><td><code>Pipe.Closed equal to \'closed\'</code></td><td>צינור 330, הצינור היחיד הסגור בקובץ Net3.</td></tr><tr><td><code>Junction.Connectivity no open path to a source</code></td><td>אף צומת, כפי שהקובץ מופץ. כשצינור 247 סגור (ראו החלפה וביטול), צמתים 215, 217, 219 ו-225: הצמתים שפיצוץ בצינור 247 היה משאיר ללא אספקה. חזרה על כך לכל צינור היא ניתוח קריטיות.</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_results_term']='תוצאות, הבחירה וטבלאות';
$ec_lang['lpn_guide_find_results_def']='<p>האלמנטים התואמים מפורטים מתחת לכפתור <strong>חפש</strong>. התנאים above ו-n highest מפרטים תחילה את הערך הגבוה ביותר, התנאים below ו-n lowest את הנמוך ביותר, ותנאים אחרים לפי הערך שנמצא ולאחר מכן לפי מזהה. שאילתה עם AND או OR מפרטת צמתים ולאחר מכן קישורים, כל אחד לפי מזהה. התאמה בודדת מוצגת במפה מיד. בחרו שורה כדי למרכז את המפה על אותו אלמנט. אם דבר אינו נבחר, האלמנט נבחר גם הוא; אם משהו נבחר, האלמנט מודגש והבחירה אינה משתנה. Shift+לחיצה או Ctrl+לחיצה על שורה מוסיפה אותה לבחירה או מסירה אותה. הכפתור <strong>חפש</strong> אינו בוחר את כל ההתאמות מעצמו.</p><p>הכפתור <strong>סינון בטבלה הנוכחית</strong> מחיל את אותה שאילתה על החלונית <strong>טבלאות</strong>. כל טבלה שהשאילתה חלה עליה מציגה רק את השורות התואמות, עם השאילתה ומספר השורות מעליהן. כדי לבחור את כל ההתאמות במפה, בחרו את השורות האלה ובחרו <strong>בחירה במפה</strong> מתפריט הלחיצה הימנית. מסנן טבלה אינו נשמר עם הפרויקט ומסתיים בטעינה מחדש של העמוד. שורה שנערכה כך שאינה תואמת עוד נשארת בטבלה, עמומה ומסומנת בסימן אזהרה, עד שיילחץ שוב הכפתור <strong>סינון בטבלה הנוכחית</strong>.</p>';
$ec_lang['lpn_guide_find_replace_term']='החלפה וביטול';
$ec_lang['lpn_guide_find_replace_def']='<p>החלק <strong>שינוי מה שנמצא</strong> בתיבה כותב מאפיין אחד בכל אלמנט שהשאילתה מצאה. בחרו את המאפיין ברשימה <strong>מאפיין לשינוי</strong>, הזינו את הערך החדש בתיבה <strong>ערך חדש</strong> ביחידה המוצגת, ולחצו על הכפתור <strong>החלף</strong>. התיבה מציינת אז כמה אלמנטים ישתנו, ללא אלה שכבר יש להם את הערך החדש. לחצו על הכפתור <strong>שנה אותם</strong> כדי להחיל את השינוי, או על <strong>בטל</strong>. <strong>ביטול</strong> אחד מבטל את ההחלפה כולה.</p><p>דוגמה על Net1: <code>Pipe.Diameter below 10</code> מוצאת את צינורות 31, 122, 113 ו-121. בחרו <strong>קוטר</strong>, הזינו 10 ולחצו על <strong>החלף</strong>; התיבה מציגה "לשנות 4 אלמנטים?". לחצו על <strong>שנה אותם</strong> כדי להגדיר את כל ארבעת הצינורות ל-10 אינץ\'. <strong>ביטול</strong> אחד מחזיר אותם ל-6 ול-8 אינץ\'.</p><p>דוגמה על Net3: <code>Pipe.ID equal to \'247\'</code> מוצאת את צינור 247. בחרו <strong>סגור</strong> ברשימה <strong>מאפיין לשינוי</strong>, בחרו שוב <strong>סגור</strong> ברשימה <strong>ערך חדש</strong>, ולחצו על <strong>החלף</strong> ולאחר מכן על <strong>שנה אותם</strong>, כדי לסגור את הצינור עבור דוגמת הקישוריות שלמעלה. <strong>ביטול</strong> פותח אותו שוב.</p><p><strong>החלפה</strong> דורשת סוג אלמנט אחד, ולכן תחת הכול בחרו תחילה סוג אלמנט ברשימה <strong>מה לחפש</strong>. בתרחיש שאינו בסיס, החלפה נשמרת בתרחיש זה, כמו אותה עריכה ב<strong>מאפיינים</strong>. כשזמינים רומים מ-Mapbox, ניתן להחליף את <strong>רום</strong> ב-DEM של Mapbox במקום בערך מוקלד.</p>';
$ec_lang['lpn_guide_find_notes_def']='<ul><li>ערכים מושווים בדיוק מלא ומפורטים בארבע ספרות אחרי הנקודה העשרונית. התנאי שווה ל כמעט אינו תואם תוצאה מחושבת; השתמשו בגדול מ ובקטן מ.</li><li>לחץ, עומד, ספיקה, מהירות ושאר התוצאות הם של החישוב האחרון. כשההגדרה <strong>חשב מחדש אוטומטית</strong> מנוקה, הם מתארים את הרשת כפי שהייתה בלחיצה האחרונה על <strong>חשב</strong>.</li><li>גדול מ וקטן מ על טקסט משתמשים בסדר מילוני, כשמספרים בסדר מספרי: ב-Net1, <code>Junction.ID above \'20\'</code> מוצאת את צמתים 21, 22, 23, 31 ו-32.</li><li>תחת <strong>הכול</strong> מוצעים רק מזהה, <strong>תיאור</strong>, <strong>תגית</strong> ו<strong>קישוריות</strong>. בחרו סוג אלמנט ברשימה <strong>מה לחפש</strong> כדי לראות את רשימת המאפיינים המלאה שלו.</li><li>לפריט טקסט אין מזהה. הפעילו <strong>חיפוש</strong> לפי המילים שלו, כמו ב-<code>Text.Text contains \'pump\'</code>.</li><li>ארבעת תנאי <strong>קישוריות</strong> לצומת הם אין קישורים בצומת, אין קישורים פתוחים בצומת, אין מסלול קישורים למקור ואין מסלול פתוח למקור. מקור הוא מאגר או מכל.</li></ul>';
// The Scenarios chapter, in the entry for the Scenario manager box (Task 785). Written from the code of
// feat/bentley-interop and held by dev/lpn-spike/user-guide-scenarios-harness.js. The box's own help
// (lpn_sm_help, Tom's wording of 2026-10-16) comes first in the entry; nothing here restates or
// contradicts it. Terms follow the Find and replace chapter's pattern.
$ec_lang['lpn_guide_scn_use_term']='למה משמש תרחיש';
$ec_lang['lpn_guide_scn_use_def']='<p>תרחישים שומרים תכנונים, תצוגות או מצבים רבים באותו פרויקט, כמו יום ממוצע, יום מרבי, שעת שיא, איור להצגה בדוח, קו ראשי שיצא משירות או החלפה מוצעת. הרשת משורטטת פעם אחת, בתרחיש הבסיס. כל תרחיש אחר מחזיק רק את הערכים המותאמים שלו, הערכים השונים מאלה של התרחיש שממנו הוא יורש, וקורא את כל השאר מאותו תרחיש. לכן עריכה בבסיס מגיעה לכל תרחיש שלא התאים את הערך הזה.</p><p>פרויקט חדש מתחיל בשישה תרחישים מוכנים: 1. מבחן ספיקה: סטטי, 2. מבחן ספיקה: בינוני, 3. מבחן ספיקה: מרבי, 4. יום ממוצע, 5. יום מרבי ו-6. שעת שיא. אלה תרחישים רגילים שאפשר לשנות להם שם, לערוך ולמחוק. כל אחד מתחיל בערך מותאם אחד, מכפיל הדרישה שלו: 1 במבחני הספיקה וביום ממוצע, 2 ביום מרבי ו-3 בשעת שיא. המכפילים הם ערכי מקום שיש להחליף בערכים של המערכת המודלת. פרויקט שנפתח מקובץ, כולל כל דוגמה, או שיובא מקובץ EPANET, מכיל את הבסיס בלבד.</p><p>ספיקת כיבוי אש נבדקת ב<strong>ניתוח ספיקת כיבוי אש</strong>, הבודק כל צומת או את הצמתים שנבחרו. יום מרבי הוא התרחיש הפתוח בדרך כלל כשמריצים אותו.</p>';
$ec_lang['lpn_guide_scn_open_term']='התרחיש הפתוח';
$ec_lang['lpn_guide_scn_open_def']='<p>הכפתור <strong>תרחיש</strong> ברצועת המצב שמתחת למפה נותן שם לתרחיש הפתוח וסופר את הערכים המותאמים שלו, כמו תרחיש: בסיס | <strong>מס׳ ערכים מותאמים</strong>: 0. לחצו עליו, או בחרו <strong>מים</strong>, <strong>תרחישים</strong>, כדי לעבור בין תרחישים או כדי להוסיף תרחיש, להעתיק, לשנות שם או למחוק. כל תרחיש ברשימה מציג בסוגריים את מספר הערכים המותאמים שלו, וסימון וי נמצא ליד הפתוח. השורה <strong>מנהל תרחישים</strong> פותחת את עץ התרחישים והחלופות, או רק את רשימת התרחישים כש<strong>מצב בסיסי</strong> מסומן.</p><p>השרטוט, התוויות, <strong>מאפיינים</strong>, <strong>טבלאות</strong> והתוצאות שייכים כולם לתרחיש הפתוח, והעמוד פותר את התרחיש הפתוח בלבד. <strong>תרחישים: השוואה</strong>, המתוארת ברשומה משלה, פותרת את האחרים מעותקים. התרחיש הפתוח נשמר עם הפרויקט.</p>';
$ec_lang['lpn_guide_scn_marks_term']='היכן מוצגים ערכים מותאמים';
$ec_lang['lpn_guide_scn_marks_def']='<p>במפה, אלמנט שיש לו ערך מותאם בתרחיש הפתוח מוקף בטבעת כתומה, ואלמנט שמקבל בירושה ערך מותאם מתרחיש אב או מחלופה מוקף בקו אפור מקווקו. בדרישה, בקוטר, בחספוס, במקדם ההפסד המקומי ובאורך מופיעה טבעת רק כש<strong>הגדרות</strong>, <strong>הדמיה</strong>, <strong>תוויות צמתים</strong> או <strong>תוויות קישורים</strong> מציגות את הערך הזה במפה; ערך מותאם של כל מאפיין אחר תמיד מקבל טבעת. ב<strong>טבלאות</strong>, תא שמחזיק ערך שנקבע בתרחיש הפתוח מציג בצדו את הנקודה המלאה ואת החץ המתוארים להלן, והם פועלים כמו ב<strong>מאפיינים</strong>. הטיפ שלו מציג את החלופה שמחזיקה אותו, כמו חלופה פיזיקלית: קו ראשי גדול יותר. <strong>הצגת תרחישים</strong>, בתפריט התא של טבלה, מפרטת כל אלמנט פעם אחת לכל תרחיש.</p><p>לכל שורה ב<strong>מאפיינים</strong> שתרחיש יכול להתאים יש סימן בצדה. נקודה מלאה פירושה שהתרחיש הפתוח מתאים את הערך; לחצו עליה כדי לנקות את הערך המותאם. חץ מעל הנקודה המלאה מעלה את הערך המותאם למעלה: לחצו עליו, ולאחר אישור שמציין לאן הערך עובר, הוא מנוקה כאן ומוזן בתרחיש האב. נקודה חלולה פירושה שהערך עובר בירושה; לחצו עליה כדי להפוך את הערך המוצג לערך מותאם. משולש פירושו שתרחישים מתחת לזה מתאימים את הערך; לחצו עליו כדי לנקות את הערכים המותאמים שלהם, לאחר אישור. מתחת לשורה מותאמת מופיע הערך שהניקוי משחזר, כמו הניקוי משחזר 18 אינץ׳, הערך בבסיס. בתיבה <strong>הגדרות</strong> יש רק את הנקודה המלאה ואת המשולש, כי הקלדת ערך שם היא שיוצרת ערך מותאם.</p><p>כדי להסתיר את הטבעות, בטלו את הסימון של <strong>הצגת סימוני ערכים מותאמים במפה</strong> ב<strong>הגדרות</strong>, <strong>עמוד</strong>, או בחרו <strong>מפה</strong>, <strong>מפה נקייה</strong>. שניהם נשמרים בדפדפן הזה ולא בפרויקט. <strong>טבלאות</strong> מסמנות ערכים מותאמים בכל מקרה.</p>';
$ec_lang['lpn_guide_scn_make_term']='יצירה וניקוי של ערכים מותאמים';
$ec_lang['lpn_guide_scn_make_def']='<p>כשפתוח תרחיש שאינו הבסיס, עריכה של ערך שתרחישים יכולים להתאים נשמרת כערך מותאם בתרחיש הפתוח, בכל דרך שבה היא נעשית: הקלדה ב<strong>מאפיינים</strong>, עריכת תא ב<strong>טבלאות</strong>, <strong>החלף</strong> ב<strong>חיפוש והחלפה</strong>, גרירת צומת או הזנת הקואורדינטות שלו, <strong>שינוי סוג</strong> (הסוג החדש הוא הערך המותאם) או <strong>הדבקת מאפיינים לבחירה</strong>. הגדרה שהוקלדה בתיבה <strong>הגדרות</strong> נשמרת כערך מותאם כשתרחישים יכולים להתאים את ההגדרה הזו. הבסיס אינו משתנה. בבסיס אותן עריכות משנות את הרשת עצמה ומגיעות לכל תרחיש שלא התאים את הערך.</p><p><strong>מחיקה</strong> פועלת אחרת. בתרחיש, <strong>מחיקה</strong> אינה מסירה אלמנט שקיים בבסיס. היא הופכת את האלמנט ללא פעיל בתרחיש הפתוח, וכשהאלמנט הוא צומת היא הופכת ללא פעילים גם את הצינורות שלו, והודעה מציינת זאת. האלמנט עדיין בשרטוט ובתרחישים האחרים. אלמנט ששורטט בעת שתרחיש פתוח אינו פעיל בבסיס ופעיל בתרחיש הזה, ו<strong>מחיקה</strong> באותו תרחיש מסירה אותו. מחיקת אלמנט בבסיס מוחקת גם את הערכים המותאמים שלו בכל תרחיש, לאחר שאלה שסופרת אותם. צורה פועלת לפי אותו כלל כמו אלמנט. לקוחות אינם שייכים לשום תרחיש ונמחקים לגמרי.</p><p>השורה <strong>מנהל ערכים מותאמים</strong> ברשימה <strong>תרחישים</strong> פותחת רשימה של כל הערכים המותאמים של התרחיש הפתוח לפי קטגוריה, כל אחד לצד הערך שעבר בירושה והוא מחליף. גרף סדרת זמן במפה שהתרחיש פתח, הזיז או שינה הוא שורה בפני עצמה. סמנו שורות ולחצו <strong>נקה ערכים מותאמים שנבחרו</strong>, לחצו <strong>ניקוי ערך מותאם</strong> בשורה אחת, או לחצו <strong>נקה את כל הערכים המותאמים</strong>. כל ערך חוזר אז לערך שעבר בירושה, ו<strong>ביטול</strong> מבטל זאת. בחרו מזהה ברשימה כדי לעבור לאלמנט במפה. הנקודה ב<strong>מאפיינים</strong> והשורה <strong>ניקוי ערך מותאם</strong> בתפריט התא של <strong>טבלאות</strong> מנקות ערך מותאם אחד בכל פעם.</p>';
$ec_lang['lpn_guide_scn_scope_term']='מה תרחיש יכול ומה אינו יכול להתאים';
$ec_lang['lpn_guide_scn_scope_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>מאפיינים</strong></td><td>כל מאפיין של צומת או קישור מלבד אלה שמפורטים בהמשך, כולל המיקום שלו, אם הוא פעיל, והסוג שלו (<strong>שינוי סוג</strong>). טקסט יכול להתאים את המילים, המיקום, הגודל, היישור, ההדגשה, הזווית ואם הוא מוצג. צורה יכולה להתאים אם היא מוצגת. מאפיין מותאם אישית תמיד אפשר להתאים. המאפיינים מוחזקים בקטגוריות <strong>פיזיקלי</strong>, <strong>דרישה</strong>, <strong>טופולוגיה פעילה</strong>, <strong>הגדרות התחלתיות</strong>, <strong>מרכיב</strong>, <strong>ספיקת כיבוי אש</strong>, <strong>עלות אנרגיה</strong>, <strong>מאפיינים מותאמים אישית</strong>, טקסט, <strong>הצגה</strong> ו<strong>חישוב</strong>.</td></tr><tr><td><strong>הגדרות</strong></td><td>ההגדרות שנשמרות עם הפרויקט, מלבד אלה שמפורטות בהמשך: אפשרויות החישוב (למשל מכפיל הדרישה, משך הריצה הכולל, צעד הזמן ההידראולי ושיטת החיכוך), תבנית הדרישה ברירת המחדל, הערכים שניתנים לאלמנטים חדשים, והגדרות ההצגה (גדלים, צבעים, תוויות, קווי מתאר, תצוגת המפה וגרפי סדרת הזמן במפה).</td></tr><tr><td><strong>זהה בכל התרחישים</strong></td><td>המזהה, <strong>תיאור</strong> ו<strong>תגית</strong> של אלמנט; צמתי הקצה והעיקולים של קישור; לקוחות והנקודות של צורה; היחידות ומערכת הקואורדינטות; ותוכן ה<strong>ספריות</strong> (תבניות, עקומות, סוגי צינורות, רשימות אביזרים, והבקרות והכללים בכל קבוצת בקרות). עריכה של כל אחד מאלה משנה כל תרחיש. תרחיש יכול להפנות אלמנט לעקומה, לסוג צינור, לרשימת אביזרים או לתבנית אחרים, ויכול לבחור קבוצת בקרות אחרת, אך אינו יכול לשנות את תוכנם.</td></tr></tbody></table>';
$ec_lang['lpn_guide_scn_example_term']='דוגמה על Net1';
$ec_lang['lpn_guide_scn_example_def']='<p>פתחו את הדוגמה Net1. ההשוואה שלהלן מפרטת גם את התרחישים של הדוגמה עצמה, Max day, Peak hour וצאצאיהם של פיצוץ בקו ראשי, שאינם בשימוש כאן. בחרו <strong>מים</strong>, <strong>תרחישים</strong>, <strong>תרחיש חדש…</strong>, הקלידו Larger main ולחצו <strong>אישור</strong>. בחרו את צינור 10 במפה והזינו 24 בשדה <strong>קוטר</strong> ב<strong>מאפיינים</strong>; בבסיס יש 18 אינץ׳, המוצג מתחת לשדה כתרחיש בסיס: 18. בחרו בסיס ברשימה <strong>תרחישים</strong>, בחרו שוב <strong>תרחיש חדש…</strong>, הקלידו Max day 1.8, והזינו 1.8 בשדה <strong>מכפיל דרישה</strong> ב<strong>הגדרות</strong>, <strong>חישוב</strong>, <strong>הידראוליקה</strong>. אחר כך בחרו <strong>מים</strong>, <strong>דוחות</strong>, <strong>תרחישים: השוואה</strong>.</p><table class="lpn-notes-table"><tbody><tr><td></td><td></td><td></td><td colspan="3"><strong>הלחץ הנמוך ביותר</strong></td><td colspan="3"><strong>מהירות מרבית</strong></td></tr><tr><td><strong>תרחיש</strong></td><td><strong>מס׳ ערכים מותאמים</strong></td><td><strong>מכפיל דרישה</strong></td><td><strong>צומת</strong></td><td><strong>לחץ (psi)</strong></td><td><strong>זמן (hr)</strong></td><td><strong>קישור</strong></td><td><strong>מהירות (ft/sec)</strong></td><td><strong>זמן (hr)</strong></td></tr><tr><td>בסיס</td><td>0</td><td>1</td><td>N32</td><td>108</td><td>14:00</td><td>L11</td><td>2.76</td><td>16:00</td></tr><tr><td>Larger main</td><td>1</td><td>1</td><td>N32</td><td>109</td><td>14:00</td><td>L11</td><td>2.87</td><td>16:00</td></tr><tr><td>Max day 1.8</td><td>1</td><td>1.8</td><td>N32</td><td>15.78</td><td>9:00</td><td>L10</td><td>3.49</td><td>9:00</td></tr></tbody></table><p>משך הריצה הכולל הוא 24:00 בכולם, ולכן כל לחץ נמוך ביותר וכל מהירות גבוהה ביותר הם הקיצון במהלך היום, בשעה המוצגת. הקו הראשי הגדול יותר מעלה את הלחץ הנמוך ביותר בכ-1 psi. מכפיל של 1.8 מוריד אותו ל-15.78 psi בשעה 9:00, והמהירות הגבוהה ביותר עוברת לצינור 10. כל תרחיש שנוצר כאן מחזיק ערך מותאם אחד, והבסיס שומר על ערכיו.</p>';
$ec_lang['lpn_guide_scn_notes_term']='נקודות לתשומת לב';
$ec_lang['lpn_guide_scn_notes_def']='<ul><li>ערך מותאם השווה לערך שעבר בירושה הוא עדיין ערך מותאם. הוא נספר, ו<strong>מנהל ערכים מותאמים</strong> מסמן אותו (זהה).</li><li><strong>מצב בסיסי</strong> הוא הגדרה של הדפדפן הזה ולא של הפרויקט. הוא מושבת בפרויקט שהתרחישים והחלופות שלו אינם יכולים להיות מוצגים בו. חלופות ו<strong>מנהל תרחישים</strong> מתוארים תחת איך פועלים תרחישים וחלופות ואיך מנהלים תרחישים, בראש הרשומה הזו.</li><li><strong>ביטול</strong> שומר 20 צעדים. כל צעד משחזר את התרחישים ואת התרחיש הפתוח יחד עם השרטוט, ולכן אפשר לבטל הוספה, שינוי שם ומחיקה של תרחיש.</li><li>ייצוא קובץ EPANET כותב את התרחיש הפתוח בלבד, עם הערכים ומיקומי הצמתים שהתרחיש הזה קורא. התרחישים עצמם נרשמים בקובץ הפרויקט בלבד.</li></ul>';
// The Scenario comparison chapter beyond its opening paragraphs (lpn_guide_text_scncmp_box), copied into
// the box's entry by renderGuideBoxes() from <template id="lpn_guide_more_lpn_scncmp_box">. Task 785.
$ec_lang['lpn_guide_cmp_cols_term']='מה מחזיקה הטבלה';
$ec_lang['lpn_guide_cmp_cols_def']='<table class="lpn-notes-table"><tbody><tr><td>תרחיש</td><td>שם התרחיש. התרחיש הפתוח מסומן (פתוח כעת).</td></tr><tr><td><strong>מס׳ ערכים מותאמים</strong></td><td>הערכים המותאמים של התרחיש עצמו, נספרים כמו ברשימה <strong>תרחישים</strong>. אפשרות חישוב כמו מכפיל הדרישה נספרת כאחת, וערך מותאם השווה לערך שעבר בירושה נספר.</td></tr><tr><td><strong>מכפיל דרישה</strong>, <strong>משך ריצה כולל</strong>, <strong>צעד זמן הידראולי</strong></td><td>הערכים שבהם התרחיש נפתר, שלו עצמו או של הפרויקט. תרחיש במצב עמיד מציג מקף בצעד הזמן.</td></tr><tr><td><strong>הלחץ הנמוך ביותר</strong>: <strong>צומת</strong>, <strong>לחץ</strong>, <strong>זמן (hr)</strong></td><td>הלחץ הנמוך ביותר בצומת, בשלוש עמודות: המזהה של הצומת, הלחץ והשעה שבה הוא מתרחש. מאגרים ומכלים אינם נכללים כי לכל אחד עומד קבוע.</td></tr><tr><td><strong>מהירות מרבית</strong>: קישור, <strong>מהירות</strong>, <strong>זמן (hr)</strong></td><td>המהירות הגבוהה ביותר בצינור או בשסתום, בשלוש עמודות: המזהה של הקישור, המהירות והשעה שבה היא מתרחשת. משאבות אינן נכללות.</td></tr></tbody></table>';
$ec_lang['lpn_guide_cmp_run_term']='תרחישים במצב עמיד ותרחישים לתקופה ממושכת';
$ec_lang['lpn_guide_cmp_run_def']='<p>תרחיש עם <strong>משך ריצה כולל</strong> גדול מ-0 מורץ על פני כל התקופה דרך מנוע EPANET. הלחץ הנמוך ביותר והמהירות הגבוהה ביותר שלו הם הקיצונים על פני כל צעדי הזמן, כל אחד מוצג עם השעה שלו. תרחיש עם <strong>משך ריצה כולל</strong> 0 נפתר ברגע אחד. משך הריצה הכולל הוא אחת האפשרויות שתרחיש יכול להתאים, ולכן טבלה אחת יכולה להכיל את שני הסוגים.</p>';
$ec_lang['lpn_guide_cmp_notes_def']='<ul><li>תרחיש שאי אפשר לפתור מציג את הסיבה במקום שתי התוצאות שלו, למשל שלצומת אין נתיב למקור לאחר שצינור הפך ללא פעיל. שאר התרחישים עדיין נפתרים. תרחיש שלא התכנס מציג את התוצאות האחרונות שלו והודעה.</li><li>הבלוק שמעל הטבלה, <strong>זהה בכל התרחישים</strong>, מציין את שיטת החיכוך, היחידות, הדיוק ומספר הניסיונות המרבי. הגדרה ששונה בין תרחישים אינה נכללת בבלוק.</li><li>אין סף של עובר או נכשל. קראו את המספרים מול קריטריוני התכן של המערכת המודלת.</li><li>הדוגמה ברשומה <strong>מנהל תרחישים</strong> משווה תרחישים על Net1.</li></ul>';
// The Libraries chapter, in the entry for the Libraries box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_library_box">. Written from the code and held by
// dev/lpn-spike/user-guide-library-harness.js.
$ec_lang['lpn_guide_lib_kinds_term']='מה מחזיק כל קטע';
$ec_lang['lpn_guide_lib_kinds_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>תבניות</strong></td><td>רשימת מכפילים החוזרת כל עוד הריצה נמשכת, מכפיל אחד לכל צעד זמן של התבנית. תבנית חדשה היא 24 מכפילים של 1. הדבקת עמודה מגיליון אלקטרוני ממלאת את תיבת <strong>מכפילים</strong>. תבנית הדרישה ברירת המחדל מסומנת (ברירת מחדל) ונבחרת ב<strong>הגדרות</strong>, <strong>חישוב</strong>, <strong>הידראוליקה</strong>.</td></tr><tr><td><strong>עקומות</strong></td><td>ארבעה סוגים, הנבחרים ב<strong>סוג עקומה</strong>: <strong>עומד המשאבה</strong>, <strong>יעילות משאבה</strong>, <strong>נפח מכל</strong> ו<strong>אובדן עומד שסתום</strong>. הנקודות מוזנות ברשת שמקבלת עמודה מודבקת מגיליון אלקטרוני או שורות שהועתקו מקובץ EPANET. עקומת עומד משאבה בעלת נקודה אחת, או שלוש נקודות שמתחילות בספיקה אפס, מותאמת, ושורת <strong>משוואה</strong> מציגה את ההתאמה; נקודה אחת נקראת כנקודת התכן, עם עומד סגירה של 1.33334 מעומדה וספיקה מרבית של פי 2 מספיקתה, כפי ש-EPANET קורא אותה. כל עקומת עומד משאבה אחרת, וכל אחד מהסוגים האחרים, מחברת את נקודותיה בקווים ישרים. משאבה או שסתום מציינים את העקומה שלהם ב<strong>מאפיינים</strong>, שם האפשרות האחרונה ברשימת העקומות, <strong>עריכת עקומות…</strong>, פותחת את הקטע הזה.</td></tr><tr><td><strong>סוגי צינורות</strong></td><td>הגדרה של קוטר, חספוס ומקדמי תגובה שצינורות רבים מפנים אליה. אפשר להשאיר מאפיין ריק בהגדרה ואז להזין אותו לכל צינור. ב<strong>מאפיינים</strong>, הערכים שסוג הצינור קובע מושבתים, ו<strong>ניתוק מסוג הצינור</strong> מעתיק אותם אל הצינור ומפסיק את השימוש של הצינור בסוג.</td></tr><tr><td><strong>אביזרים</strong></td><td>רשימות של אביזרים עם כמות לכל אחד, המסתכמות במקדם הפסד מקומי אחד, k, לצינור או לסוג צינור. האביזרים המוצעים הם שלושה עשר מטבלה 3.3 במדריך למשתמש של EPANET 2.2 ו<strong>אביזר אחר</strong>. בחירה באחד מהם מעתיקה את המקדם שלו לשורה, שם אפשר לשנות אותו.</td></tr><tr><td><strong>בקרות</strong></td><td>הצהרה אחת לכל אחת, בתחביר EPANET, כמו <code>LINK id OPEN IF NODE id BELOW value</code>. מתחת לכל אחת התיבה מציינת אם היא הובנה.</td></tr><tr><td><strong>כללים</strong></td><td>כמה שורות לכל אחד, בתחביר EPANET: RULE, IF, AND, OR, THEN, ELSE ו-PRIORITY. מתחת לכל אחד התיבה מציינת אם הוא נקרא.</td></tr></tbody></table>';
$ec_lang['lpn_guide_lib_refs_term']='שינוי שם, מחיקה, ומה מפנה לפריט';
$ec_lang['lpn_guide_lib_refs_def']='<p>מזהה משתנה בקטע שלו. מזהה ריק, או מזהה שכבר בשימוש באותו קטע, אינו מתקבל. שינוי שם של פריט מעביר כל הפניה אליו, בבסיס ובכל תרחיש. בתבנית, ההפניות הן תבנית הדרישה של צומת ותבנית כל אחת מקטגוריות הדרישה שלו, תבנית הדרישה של לקוח, תבנית העומד של מאגר, תבנית המהירות של משאבה ותבנית הדרישה ברירת המחדל.</p><p>תבנית שנמצאת בשימוש אפשר למחוק, וכל הפניה אליה מנוקה. אם היא הייתה תבנית הדרישה ברירת המחדל, הודעה מציינת במה משתמשים עכשיו צמתים ללא תבנית. עקומה, סוג צינור או רשימת אביזרים שנמצאים בשימוש אינם נמחקים. ההודעה נותנת את שמות האלמנטים המשתמשים בהם, ולכל אחד יש לתת קודם עקומה אחרת, או לנתק אותו מהסוג או מהרשימה.</p>';
$ec_lang['lpn_guide_lib_scn_term']='ספריות ותרחישים';
$ec_lang['lpn_guide_lib_scn_def']='<p>ה<strong>ספריות</strong> זהות בכל תרחיש. תרחיש יכול להפנות אלמנט לעקומה, לסוג צינור, לרשימת אביזרים או לתבנית אחרים, וזה ערך מותאם של אותו אלמנט, אך תוכן הפריט אינו מותאם. עריכה של תבנית, עקומה, סוג צינור או רשימת אביזרים משנה אותם לכל תרחיש, בלי קשר לתרחיש הפתוח. הדבר נכון גם לגבי קבוצת בקרות: תרחיש בוחר באיזו קבוצת בקרות להשתמש, אך עריכה של הבקרות והכללים בתוך קבוצה משנה את אותה קבוצה לכל תרחיש שמריץ אותה. תבנית הדרישה ברירת המחדל היא הגדרה ולא פריט, ולתרחיש יכולה להיות משלו.</p><p>בקרה או כלל שמפנים אל אלמנט שאינו פעיל בתרחיש הפתוח מתעלמים מהם בריצה של אותו תרחיש, ותיבת <strong>ספריות</strong> מפרטת אותם. גם אחד שמפנה אל אלמנט שאין בפרויקט מתעלמים ממנו, עם אזהרה.</p>';
$ec_lang['lpn_guide_lib_ctl_term']='בקרות וכללים בריצה';
$ec_lang['lpn_guide_lib_ctl_def']='<p>בקרה היא הצהרה אחת, למשל LINK 10 OPEN AT TIME 1. כלל הוא גוש שורות שמתחיל ב-RULE. בכל שפה של העמוד, הקלידו את מילות המפתח באנגלית ואת המספרים ביחידות של הפרויקט. <strong>הוספת בקרה</strong> מוסיפה הצהרה הבנויה מהרשת הזו, מוכנה לעריכה.</p><p>בקרות וכללים משנים תוצאה רק בסימולציה על פני תקופת זמן, כלומר כש<strong>משך ריצה כולל</strong> גדול מ-0. פתרון במצב עמיד אינו משתנה באף אחד מהם. שניהם נשמרים עם הפרויקט ונכתבים לקובץ EPANET.</p>';
$ec_lang['lpn_guide_lib_import_term']='ייבוא ספריות מפרויקט אחר';
$ec_lang['lpn_guide_lib_import_def']='<p><strong>קובץ</strong>, <strong>ייבוא…</strong>, <strong>ספריות…</strong> פותח קובץ פרויקט אחר ומעתיק ממנו ספריות שלמות לפרויקט הזה. פריט ששמו כבר בשימוש כאן מדולג ומפורט ברשימה, כך שדבר שכבר כאן אינו משתנה. מוצגת אזהרה כשהקובץ והפרויקט מציינים כמות ביחידות שונות, והפריטים מיובאים כפי שנכתבו. <strong>סוגי צינורות</strong> שמפנים לרשימת אביזרים שאין בפרויקט הזה מפורטים; ייבאו את ספריית האביזרים מאותו קובץ כדי לפתור אותם.</p>';
$ec_lang['lpn_guide_lib_example_def']='<p>פתחו את הדוגמה Net1 ובחרו <strong>מים</strong>, <strong>ספריות</strong>. <strong>תבניות</strong> מחזיקה את תבנית 1, Demand Pattern, עם 12 מכפילים במרווחים של 2:00, המכסים 24:00, מסומנת (ברירת מחדל). <strong>עקומות</strong> מחזיקה את עקומה 1, Pump Curve של משאבה 9, עקומת <strong>עומד המשאבה</strong> עם נקודה אחת, 1500 gpm ב-250 ft. <strong>בקרות</strong> מחזיקה שתי הצהרות: הראשונה פותחת את קישור 9 כשצומת 2 יורד מתחת ל-110, והשנייה סוגרת אותו כשצומת 2 עולה מעל 140. <strong>כללים</strong> מחזיקה שני כללים הבודקים את שעון הזמן ואת מפלס מכל 2.</p><p>בחרו <strong>מים</strong>, <strong>חשב</strong>, ואחר כך <strong>מים</strong>, <strong>דוחות</strong>, <strong>שינויי מצב</strong>. משאבה L9 סגורה עכשיו ב-10:00, פתוחה עכשיו ב-15:00 וסגורה עכשיו ב-21:00, ומכל N2 מתרוקן עכשיו ב-22:00. ב<strong>בקרות</strong>, שנו 140 ל-135 בבקרה השנייה ובחרו שוב <strong>מים</strong>, <strong>חשב</strong>. הסגירה האחרונה עוברת ל-20:00, ומכל N2 מתרוקן עכשיו ב-21:00.</p>';
$ec_lang['lpn_guide_lib_notes_def']='<ul><li>תבנית חוזרת כל עוד הריצה נמשכת, ולכן אינה חייבת לכסות את כל הריצה.</li><li>בקובץ EPANET אין מקום לסוג צינור או לרשימת אביזרים. הקובץ נושא את המספרים שכל צינור קורא, והייצוא מציין אילו צינורות שוטחו.</li><li>המיקום והגודל של תיבת <strong>ספריות</strong> נשמרים בדפדפן הזה. הפריטים נשמרים עם הפרויקט.</li></ul>';
// The Properties chapter, in the entry for the Properties box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_popup">. Held by dev/lpn-spike/user-guide-properties-harness.js.
$ec_lang['lpn_guide_prop_open_term']='פתיחת מאפיינים';
$ec_lang['lpn_guide_prop_open_def']='<p>במצב <strong>בחירה</strong>, לחצו על צומת, קישור, טקסט או לקוח כדי לפתוח את <strong>מאפיינים</strong> לצדו, או במקום שאליו התיבה הוזזה לאחרונה. Shift-לחיצה על אלמנט נוסף מוסיפה אותו לבחירה. כשנבחר יותר מאלמנט אחד, התיבה מפרטת מה אפשר להגדיר בכולם בבת אחת (ראו כמה אלמנטים נבחרו, בהמשך). לצורה אין תיבת <strong>מאפיינים</strong>, כי הנקודות שלה נערכות במפה.</p><p>בתפריט הלחיצה הימנית של צומת או קישור יש <strong>העתקת מאפיינים</strong>, <strong>הדבקת מאפיינים לבחירה</strong> ו<strong>גרף סדרת זמן</strong>. במסך מגע, לחצו והחזיקו את האלמנט לאותו תפריט. <strong>גרף סדרת זמן</strong> דורש את התוצאות של סימולציה לתקופה ממושכת.</p>';
$ec_lang['lpn_guide_prop_edit_term']='עריכת ערך';
$ec_lang['lpn_guide_prop_edit_def']='<p>ערך נכנס לתוקף כשהשדה מאושר, בעזיבתו או בלחיצה על Enter. הוא נקרא ביחידה הנקובה בתווית שלו, ללא המרה, והתווית במפה, <strong>טבלאות</strong> והתוצאות עוקבות אחריו. ערכים מחושבים הם שורות לקריאה בלבד ללא תיבה להקלדה. בקישור הם נגזרים מהקלטים שלו, ובצומת הם נמצאים ביניהם. אלה תוצאות החישוב האחרון, בשעה המוצגת, וכש<strong>חשב מחדש אוטומטית</strong> מנוקה הן תוצאות הלחיצה האחרונה על <strong>חשב</strong>.</p><p>צינור שמשתמש בסוג צינור מציג את הערכים שהסוג קובע כמושבתים. לחצו <strong>ניתוק מסוג הצינור</strong> כדי להעתיק את הערכים האלה אל הצינור ולערוך אותם שם.</p>';
$ec_lang['lpn_guide_prop_id_term']='המזהה';
$ec_lang['lpn_guide_prop_id_def']='<p>המזהה נערך בשורת הכותרת. הוא אינו יכול להכיל רווח או מרכאות, ומזהה של צומת אינו יכול להיות מזהה של צומת אחר, ומזהה של קישור אינו יכול להיות של קישור אחר. לצומת ולקישור יכול להיות אותו מזהה. מזהה שנדחה משאיר את הישן במקומו ומציג הודעה. שינוי שם של אלמנט נושא איתו את הערכים המותאמים שלו בתרחישים.</p>';
$ec_lang['lpn_guide_prop_scn_term']='בתרחיש';
$ec_lang['lpn_guide_prop_scn_def']='<p>בתרחיש שאינו הבסיס, עריכה של ערך שתרחישים יכולים להתאים נשמרת כערך מותאם של התרחיש הפתוח, והשורה מסומנת בצדה. הרשומה <strong>מנהל תרחישים</strong> מתארת את הסימנים ומפרטת מה זהה בכל תרחיש: המזהה, <strong>תיאור</strong> ו<strong>תגית</strong> זהים. ללקוח אין ערכים לפי תרחיש. מעבר בין תרחישים משאיר את <strong>מאפיינים</strong> פתוח על אותו אלמנט, ומציג את הערכים של התרחיש שפתוח עכשיו.</p>';
$ec_lang['lpn_guide_prop_multi_term']='כמה אלמנטים נבחרו';
$ec_lang['lpn_guide_prop_multi_def']='<p>הכותרת אומרת, למשל, 2 נבחרו. בתיבה יש קטע לכל סוג אלמנט בבחירה, עם שם הסוג ומספר האלמנטים ממנו בכותרת, כמו צינורות (2), וכל קטע ניתן לכיווץ. קטע מפרט את המאפיינים שיש ל<strong>טבלאות</strong> כעמודות ושאפשר להגדיר בכל אלמנט שבו. תוצאות וערכים שסוג צינור קובע אינם מפורטים. שורה מציגה את הערך שהאלמנטים חולקים, או משתנה היכן שהם שונים.</p><p>הקלדת ערך בשורה מגדירה אותו בכל אלמנט מאותו סוג בבחירה. שורה שלא נגעו בה לא כותבת דבר. הודעה מציינת את הספירה, כמו הוגדר קוטר (in) ב-2., ו<strong>ביטול</strong> אחד מבטל את השורה כולה. בתרחיש שאינו הבסיס הערכים נשמרים כערכים מותאמים.</p>';
$ec_lang['lpn_guide_prop_example_def']='<p>פתחו את הדוגמה Net1 ולחצו על צינור 10. <strong>מאפיינים</strong> מפרט את הקלטים ואחר כך את התוצאות בשעה המוצגת: <strong>ספיקה</strong> 1866.2 gpm, <strong>מהירות</strong> 2.4 ft/sec ו<strong>אובדן עומד</strong> 19.12 ft H2O.</p><p>לחצו על צינור 113 ולחצו Shift על צינור 31. הכותרת אומרת 2 נבחרו, הקטע היחיד הוא צינורות (2), ו<strong>קוטר</strong> מציג משתנה, כי צינור 31 הוא 6 אינץ׳ וצינור 113 הוא 8 אינץ׳. הזינו 10 בשדה <strong>קוטר</strong>. ההודעה אומרת הוגדר <strong>קוטר</strong> (in) ב-2., שני הצינורות הם 10 אינץ׳, ו<strong>ביטול</strong> אחד מחזיר אותם ל-6 ול-8 אינץ׳.</p>';
// The Settings chapter, in the entry for the Settings box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_settings_box">. Held by dev/lpn-spike/user-guide-settings-harness.js.
$ec_lang['lpn_guide_set_where_term']='קטעים, והיכן ההגדרות נשמרות';
$ec_lang['lpn_guide_set_where_def']='<p>הרשימה משמאל לתיבה קופצת לקטע או לכותרת משנה. הקטעים הם <strong>הדמיה</strong> (<strong>תוויות צמתים</strong>, <strong>צבעי צמתים</strong>, <strong>תוויות קישורים</strong>, <strong>צבעי קישורים</strong>, <strong>לקוח</strong> ו<strong>הכול</strong>), <strong>מפה</strong>, <strong>עמוד</strong>, <strong>אלמנטים</strong> (<strong>קידומות מזהה</strong>, <strong>ערכי יצירה</strong> ו<strong>מאפיינים מותאמים אישית</strong>), <strong>חישוב</strong> (<strong>פותר</strong>, <strong>יחידות</strong>, <strong>זמן</strong>, <strong>הידראוליקה</strong>, <strong>אנרגיה</strong> ו<strong>איכות מים</strong>) ו<strong>קרדיטים</strong>. כל כותרת משנה מציינת <strong>נשמר עם הפרויקט</strong> או <strong>נשמר בדפדפן זה</strong> עבור ההגדרות שלה. הכול נשמר עם הפרויקט מלבד ההגדרות תחת <strong>עמוד</strong> ושורה אחת ב<strong>פותר</strong>, <strong>הצג את תיבת התקדמות ההרצה</strong>, שמסומנת <strong>נשמר בדפדפן זה</strong> בשורה עצמה.</p><p>הלשונית <strong>הגדרות</strong> ב<strong>טבלאות</strong> מפרטת את אותן הגדרות כשורות, עם <strong>קטגוריה</strong> ו<strong>ערך</strong> שלהן, ולכן אפשר גם למצוא ולבדוק הגדרה שם.</p>';
$ec_lang['lpn_guide_set_search_term']='חיפוש';
$ec_lang['lpn_guide_set_search_def']='<p>הקלידו מילה אחת או יותר בשדה <strong>חיפוש הגדרות</strong> כדי להציג רק את ההגדרות שמזכירות את כולן, בשם או בטיפ. מילה שמתאימה לכותרת מציגה כל הגדרה שתחת הכותרת. למשל, אטימות מציג את <strong>אטימות סמל (0 עד 1)</strong> ואת <strong>אטימות תמונת רקע (0 עד 1)</strong>; אטימות סמל מציג את הראשונה בלבד; וממטירים מציג את <strong>מעריך ממטיר</strong>, שהטיפ שלו מזכיר ממטירים והשם שלו לא. החיפוש אינו משנה שום הגדרה.</p>';
$ec_lang['lpn_guide_set_scn_term']='הגדרות בתרחיש';
$ec_lang['lpn_guide_set_scn_def']='<p>בתרחיש שאינו הבסיס, ערך שהוקלד להגדרה שתרחישים יכולים להתאים נשמר כערך מותאם, והשורה מסומנת בנקודה מלאה. משולש מסמן הגדרה שתרחישים מתחת לפתוח מתאימים. הרשומה <strong>מנהל תרחישים</strong> מפרטת אילו הגדרות אפשר להתאים. היחידות זהות בכל תרחיש. אפס לברירת מחדל מעומעם מחוץ לבסיס, והחלת ערכי האלמנטים החדשים האלה על כל אלמנט קיים נדחית שם, כי הוא משנה את השרטוט עצמו.</p>';
$ec_lang['lpn_guide_set_units_term']='שינוי יחידה';
$ec_lang['lpn_guide_set_units_def']='<p>לכל גודל יש יחידה משלו ב<strong>יחידות</strong>. כשערכים בפרויקט הוזנו ביחידה הזו, שינוי שלה מעלה קודם שאלה. <strong>המר</strong> כותב מחדש את המספרים בהמרה, מעוגלים ל<strong>ספרות עשרוניות</strong> שנתתם (ריק פירושו ללא עיגול), כך שהרשת נשארת זהה פיזית; <strong>ביטול</strong> אחד משחזר את המספרים ואת היחידה. <strong>השאר</strong> משאיר כל מספר כפי שהוקלד וקורא אותו ביחידה החדשה. <strong>בטל</strong> משאיר הכול כפי שהיה.</p><p>דוגמה על Net1: בחרו mm עבור <strong>קוטר</strong> ב<strong>יחידות</strong>. כשהשדה ריק, <strong>המר</strong> כותב מחדש 13 ערכים, וצינור 10 נקרא 457.2 mm. <strong>השאר</strong> משאיר את 13 הערכים כפי שהם, וצינור 10 נקרא 18 mm.</p>';
$ec_lang['lpn_guide_set_assets_term']='אלמנטים חדשים, והחלת ערכים על קיימים';
$ec_lang['lpn_guide_set_assets_def']='<p><strong>קידומות מזהה</strong> ו<strong>ערכי יצירה</strong> מיועדים לאלמנטים שישורטטו מעתה. הם אינם משנים אלמנטים שכבר שורטטו. <strong>החל על הכל</strong>, ליד <strong>קידומת מזהה</strong>, נותן לכל אלמנט קיים מסוג זה מזהה שמתחיל בקידומת; כל אחד שומר על המספר שלו, ומזהה שאינו מסתיים במספר אינו משתנה. החלת ערכי האלמנטים החדשים האלה על כל אלמנט קיים מחליפה את המאפיינים האלה בכל אלמנט קיים, לאחר שאלה, אך רק עבור מאפיינים שהתוויות שלהם מוצגות במפה. <strong>ביטול</strong> מבטל זאת.</p>';
$ec_lang['lpn_guide_set_reset_term']='שחזור ברירות מחדל והתחילו מחדש';
$ec_lang['lpn_guide_set_reset_def']='<p>אפס לברירת מחדל שואל קודם, ואז מחזיר <strong>קידומות מזהה</strong>, ערכי יצירה, הגדרות הפותר, מראה המפה, מיקום המקרא והתוויות הגלויות של הפרויקט הפתוח לערכיהם המקוריים. הרשת אינה משתנה, פרויקטים אחרים אינם מושפעים, ו<strong>ביטול</strong> אחד מחזיר את ההגדרות.</p><p><strong>התחילו מחדש</strong> שואל קודם, ואז מוחק כל פרויקט, כל תמונת רקע, כל ההגדרות ואת בחירות היחידות שנשמרו בדפדפן הזה, וטוען את העמוד מחדש כפי שמבקר חדש היה רואה אותו. אי אפשר לבטל זאת.</p>';
// The Toolbar chapter (Task 785), terms in the Toolbar section above its rows. Held by
// dev/lpn-spike/user-guide-toolbar-harness.js.
$ec_lang['lpn_guide_tb_row_term']='קריאת שורה';
$ec_lang['lpn_guide_tb_row_def']='<p>כל שורה היא כפתור אחד בסרגל הכלים, לפי סדר הרצועה, עם קו בין קבוצות. שורה מציגה את הסמל, השם והטיפ של הכפתור, ואחר כך את המקשים שלו. כששורת תפריט עושה את אותו דבר, השורה מציגה גם את נתיב התפריט אחרי המילים גם ב. לחיצה על שורה מצביעה על הכפתור בסרגל הכלים. היא אינה מפעילה את הכפתור. כשהכפתור אינו על המסך, השורה פותחת את שורת התפריט שעושה את אותו דבר.</p>';
$ec_lang['lpn_guide_tb_dim_term']='שמות מעומעמים';
$ec_lang['lpn_guide_tb_dim_def']='<p>שם מעומעם שייך לכפתור שאינו על המסך עכשיו. כפתור שעל המסך אינו מעומעם, בין שהוא יכול לפעול ברגע זה ובין שלא. <strong>חשב</strong> מעומעם כש<strong>חשב מחדש אוטומטית</strong> מסומן, כי הכפתור מופיע רק כשההגדרה הזו מנוקה.</p><p>בטלפון במצב עומד נשארים בסרגל הכלים חמשת פקדי הריצה בלבד. כל שם אחר מעומעם, ולחיצה על אחד פותחת את שורת התפריט שעושה את אותו דבר. לכפתור <strong>לוח תחתון</strong> אין שורת תפריט, ולכן השורה שלו יכולה רק לומר שהפקד אינו על המסך.</p>';
$ec_lang['lpn_guide_tb_two_term']='כפתורים עם משולש בפינה';
$ec_lang['lpn_guide_tb_two_def']='<p>ל<strong>התאמה לתצוגה</strong> ול<strong>בחירת חלון</strong> יש משולש קטן בפינה הימנית התחתונה. לחיצה שנייה על הכפתור, בלי שנלחץ דבר ביניהן, משנה אותו: <strong>התאמה לתצוגה</strong> הופכת ל<strong>תקריב לחלון</strong>, ו<strong>בחירת חלון</strong> עוברת בין צורות החלון, הלאסו והמצולע. לחיצה על הפינה של <strong>התאמה לתצוגה</strong> נכנסת ל<strong>תקריב לחלון</strong> מיד, בלי להתאים את התצוגה.</p>';
// The Menus chapter (Task 785), two terms after the ruled keys table. Held by dev/lpn-spike/user-guide-menus-harness.js.
$ec_lang['lpn_guide_mn_list_term']='קריאת רשימת התפריטים';
$ec_lang['lpn_guide_mn_list_def']='<p>הרשימה נבנית מהתפריטים עצמם: <strong>קובץ</strong>, <strong>עריכה</strong>, <strong>מפה</strong>, <strong>מים</strong> ו<strong>עזרה</strong>, כל אחד תחת כותרת משלו, כששורות של תפריט משנה מוזחות תחת השורה שפותחת אותו ויש קו בין קבוצות. היא משמיטה שורות שמוסתרות עכשיו, כותרות בתוך תפריט ושורות שנקראות על שם הפרויקט או הדפדפן, כמו שמות תרחישים. היא יורדת לעומק של תפריט משנה אחד, ואין בה רשומה לתפריט השפה. שורה שמושבתת עכשיו עדיין מפורטת, בלי סימן שמראה שהיא מושבתת. לחיצה על שורה פותחת את התפריט ואת תפריט המשנה כשהשורה מסומנת. היא אינה מפעילה את השורה.</p>';
$ec_lang['lpn_guide_mn_kbd_term']='תפריטים מהמקלדת';
$ec_lang['lpn_guide_mn_kbd_def']='<p>האותיות אחרי Alt+Shift הן מקשים במקומות קבועים, F ל<strong>קובץ</strong>, E ל<strong>עריכה</strong>, M ל<strong>מפה</strong>, W ל<strong>מים</strong>, H ל<strong>עזרה</strong> ו-L לשפה, בכל פריסת מקלדת ובכל שפה. אחרי F10, אות התפריט לבדה פותחת אותו, ו-Esc בשורת התפריטים מחזיר את המיקוד למקום שהיה בו.</p><p>לשורות שרק מצביע יכול להשתמש בהן אין אות, ומקשי החצים מדלגים עליהן. הן כוללות <strong>נקודות עיקול</strong>, שלוש בחירות השטח, כלי <strong>הוספה</strong>, <strong>תקריב לחלון</strong> ו<strong>צילום מסך</strong>.</p>';
// The Map chapter (Task 785): terms after the ruled keys table. Held by dev/lpn-spike/user-guide-map-harness.js.
$ec_lang['lpn_guide_map_undo_term']='ביטול וביצוע חוזר';
$ec_lang['lpn_guide_map_undo_def']='<p>Ctrl+Z מבטל את השינוי האחרון, ו-Ctrl+Y או Ctrl+Shift+Z מבצע אותו שוב. בתא של <strong>טבלאות</strong>, המקשים שייכים לפרויקט כל עוד התא רק נבחר, ולטקסט של התא משהחלה ההקלדה. העמוד שומר את 20 הצעדים האחרונים, בזיכרון בלבד, ומעבר בין פרויקטים מנקה אותם. צעד משחזר את התרחישים, את התרחיש הפתוח ואת היחידות יחד עם השרטוט.</p>';
$ec_lang['lpn_guide_map_del_def']='<p>Delete או Backspace מוחקים את הבחירה, חוץ מהקלדה בשדה, שבה המקש עורך את הטקסט של השדה. כשלא נבחר דבר, Delete מציג הודעה שלא נבחר דבר, ו-Backspace אינו עושה דבר. <strong>ביטול</strong> אחד מבטל מחיקה של כמה אלמנטים. בתרחיש שאינו הבסיס, Delete אינו מסיר אלמנט שקיים בבסיס; הרשומה <strong>מנהל תרחישים</strong> מתארת מה הוא עושה.</p>';
$ec_lang['lpn_guide_map_esc_term']='Esc';
$ec_lang['lpn_guide_map_esc_def']='<p>Esc שסוגר תפריט, רשימה נפתחת או תיבה אינו עושה דבר אחר. התיבות <strong>מאפיינים</strong>, <strong>הגדרות</strong> ו<strong>ספריות</strong> נסגרות רק כשהמיקוד בתיבה והמצביע מעליה. כשאף אחת מאלה אינה פתוחה, Esc מחזיר את הכלי הפעיל ל<strong>בחירה</strong>, ובמצב <strong>בחירה</strong> מנקה את הבחירה. צינור שנשרטט חלקית דורש Esc אחד כדי לנטוש אותו ושני כדי לחזור ל<strong>בחירה</strong>. בשדה, Esc שייך לשדה.</p>';
$ec_lang['lpn_guide_map_letters_term']='אותיות, ספרות ומקשי תקריב';
$ec_lang['lpn_guide_map_letters_def']='<p>W מתחיל <strong>תקריב לחלון</strong>, A מתחיל בחירת שטח (לחיצה נוספת על A עוברת בין החלון, הלאסו והמצולע) ו-F משרטט צורה. מקש הפלוס או השווה מגדיל, ומקש המינוס מקטין, בצעד גלגל אחד. המקשים האלה והספרות 0 עד 9 אינם עושים דבר במפה כשמקש אחר הופך אותם לקיצור, כמו Ctrl+C, אינם עושים דבר בעת הקלדה בשדה, ומשאירים את האותיות של תפריט פתוח לשורותיו. ספרה שהוקלדה בתא נבחר של <strong>טבלאות</strong> כותבת על התא במקום לבחור כלי.</p>';
// The Tables chapter (Task 785): terms after the two ruled key tables. Held by dev/lpn-spike/user-guide-tables-harness.js.
$ec_lang['lpn_guide_tbl_tabs_term']='הלשוניות';
$ec_lang['lpn_guide_tbl_tabs_def']='<p>כדי לפתוח את הלוח, לחצו על הכפתור <strong>לוח תחתון</strong> או בחרו <strong>מים</strong>, <strong>טבלאות</strong>. הלשוניות שלו, משמאל לימין, הן <strong>צמתים</strong>, <strong>מאגרים</strong>, <strong>מכלים</strong>, <strong>צינורות</strong>, <strong>משאבות</strong>, <strong>שסתומים</strong>, טקסט, <strong>לקוחות</strong>, <strong>צורות</strong>, <strong>הגדרות</strong>, <strong>תרחישים</strong>, <strong>סדרת זמן</strong>, <strong>פרופיל</strong>, <strong>תדירות</strong> ו<strong>מאזן ספיקה</strong>. הלשונית <strong>תרחישים</strong> מוצגת כש<strong>מצב בסיסי</strong> מנוקה. רוחב העמודות, הסדר והנראות נשמרים בדפדפן הזה ולא בפרויקט.</p>';
$ec_lang['lpn_guide_tbl_cell_term']='בחירה, הזנה ועריכה של תא';
$ec_lang['lpn_guide_tbl_cell_def']='<p>תא נמצא באחד משלושה מצבים. כל עוד הוא רק נבחר, מקשי החצים עוברים מתא לתא, ו-Ctrl+Z הוא <strong>ביטול</strong> של הפרויקט. הקלדת תו על תא נבחר מתחילה הזנה: הטקסט שהוקלד מחליף את הערך, ומקש חץ מאשר אותו ועובר לתא הבא. F2 או לחיצה כפולה פותחים את התא לעריכה: הסמן בערך, ומקשי החצים מזיזים את הסמן. בהזנה ובעריכה, Ctrl+Z מבטל את ההקלדה. Esc מבטל את ההזנה או העריכה ומשאיר את התא נבחר.</p>';
$ec_lang['lpn_guide_tbl_fill_term']='מילוי, מסננים ותרחישים';
$ec_lang['lpn_guide_tbl_fill_def']='<p>Ctrl+D ממלא טווח נבחר כלפי מטה מהשורה העליונה שלו, ו-Ctrl+Enter ממלא אותו בערך של התא הפעיל. שניהם משאירים את עמודת <strong>מזהה</strong> ותאים לקריאה בלבד, והודעה מציינת כמה תאים מולאו וכמה לא שונו. Ctrl+Shift+L מציג רק את האלמנטים שנבחרו במפה. כשמסנן פעיל, Ctrl+A ו-Ctrl+D פועלים רק על השורות המוצגות, ושורה שנערכה כך שאינה מתאימה עוד נשארת עד שהמסנן מוחל שוב.</p><p>בתרחיש שאינו הבסיס, עריכת תא, Ctrl+D, Ctrl+Enter והדבקה נשמרים כערכים מותאמים של התרחיש הפתוח.</p>';
// The Boxes chapter (Task 785): terms after Tom's two paragraphs. Held by dev/lpn-spike/user-guide-boxes-harness.js.
$ec_lang['lpn_guide_bx_dock_term']='עגינה ולשוניות';
$ec_lang['lpn_guide_bx_dock_def']='<p>בפינה של שורת הכותרת של תיבה יש <strong>עגינה בצד שמאל של המפה</strong>, <strong>עגינה בצד ימין של המפה</strong> ו<strong>צף</strong>, ולאחר שהתיבה עגונה, גם <strong>הסתרה אוטומטית</strong>. תיבה עגונה היא עמודה לצד המפה. עם <strong>הסתרה אוטומטית</strong> היא לשונית ברצועה דקה בקצה המפה. הלשונית פותחת את התיבה בריחוף, לאחר 150 מילישניות בעכבר או בעט, או בלחיצה או בהקשה. התיבה מתכווצת בחזרה ללשונית כשהמצביע עזב אותה והמיקוד אינו בתוכה, כשלוחצים בכל מקום מחוצה לה, או כשלוחצים Esc. תיבה מכווצת עדיין פתוחה. שורת תפריט או כפתור בסרגל הכלים שפותחים אותה מרחיבים אותה מהלשונית שלה.</p><p>גרירת תיבה עגונה בשורת הכותרת שלה הופכת אותה לצפה וכובה את ההסתרה האוטומטית. תיבות שעגונות בצד אחד חולקות רוחב אחד, והמפה שומרת לפחות 320 px. אפשר לסדר מחדש לשוניות בגרירה או בלחיצה על Alt+חץ למעלה או Alt+חץ למטה על לשונית ממוקדת.</p>';
$ec_lang['lpn_guide_bx_keep_term']='מה תיבה זוכרת';
$ec_lang['lpn_guide_bx_keep_def']='<p>כל תיבה שומרת בדפדפן הזה היכן היא צפה, את הגודל שלה, אם היא פתוחה, את צד העגינה שלה, אם היא מסתתרת אוטומטית, את הרוחב העגון שלה ואת מקום הלשונית שלה. <strong>מאפיינים</strong>, <strong>ניתוח קריטיות</strong>, <strong>קנה מידה לדרישות</strong> ו<strong>כיול</strong> שומרים רק את צד העגינה, ההסתרה האוטומטית, מקום הלשונית ואם הם פתוחים; המקום שבו הם צפים נשמר עד לטעינת עמוד אחת. דפדפן ללא פריסה שמורה מתחיל עם כמה תיבות עגונות כלשוניות, ושום דבר אינו נשמר עד שתיבה משתנה.</p>';
$ec_lang['lpn_guide_bx_phone_term']='בטלפון';
$ec_lang['lpn_guide_bx_phone_def']='<p>ברוחב של 640 px או פחות, תיבה עגונה היא תמיד לשונית הסתרה אוטומטית, והיא נפתחת כלוח מעל המפה. שום דבר אינו מוצמד. תיבה שאינה עגונה ממלאת את החלון.</p>';
// The Fire flow analysis chapter (Task 785), in the entry for its box. Held by dev/lpn-spike/user-guide-fireflow-harness.js.
$ec_lang['lpn_guide_ff_asks_term']='מה נשאל לגבי כל צומת';
$ec_lang['lpn_guide_ff_asks_def']='<p>כל צומת שנבדק מקבל שתי בדיקות, על עותק של הרשת בצעד הזמן שעל המסך ובתרחיש הפתוח. הראשונה שואלת כמה ספיקה הצומת יכול לספק תוך שהוא שומר על הלחץ השארי. ספיקה נמשכת בצומת, ופתרונות חוזרים מצמצמים אותה, עד תקרה השווה ל-10000 gpm. צומת ששומר עדיין על הלחץ השארי בתקרה מדווח כמספק יותר מהתקרה. הבדיקה השנייה, בדיקת התכן, מושכת את הספיקה הנדרשת בצומת ושואלת אם צומת אחר בתחום שלו יורד מתחת לערך <strong>הלחץ הנמוך ביותר המותר במערכת</strong>, או אם צינור בתחום שלו פועל מעל <strong>המהירות הגבוהה ביותר המותרת</strong>. בדיקת התכן אינה נעשית כשהתחום שלה הוא <strong>ללא</strong>.</p><p>צומת עם מאפיין <strong>ספיקת כיבוי אש נדרשת</strong> משלו נבדק מול הערך הזה, וכל צומת אחר מול הערך שבתיבה.</p>';
$ec_lang['lpn_guide_ff_result_term']='קריאת התוצאות';
$ec_lang['lpn_guide_ff_result_def']='<p>הסיכום סופר את הצמתים שעברו את כל הבדיקות, את הצמתים שנכשלו בספיקת כיבוי האש ואת הצמתים שהשפיעו על שאר המערכת. הטבלה מפרטת, לכל צומת שנבדק, את <strong>לחץ סטטי</strong> לפני שנמשכת ספיקת כיבוי אש, <strong>ספיקה נדרשת</strong>, <strong>לחץ בספיקה הנדרשת</strong>, <strong>ספיקה זמינה</strong>, <strong>שארי מוחזק</strong>, <strong>ההשפעה הגרועה ביותר</strong> ו<strong>מגבלת תכן</strong> של בדיקת התכן, <strong>הרצות</strong>, שהוא מספר הפתרונות של הרשת כולה, ו<strong>אופני כשל</strong>. תא ללא מספר מציג מקף, אף פעם לא אפס. צומת שלא ניתן היה לפתור מציג את הסיבה במקום מספרים. הטבלה מדפיסה לכל היותר 200 צמתים ומציינת כמה לא הודפסו.</p>';
$ec_lang['lpn_guide_ff_marks_term']='טבעות, עצירה וניתוח אחד בכל פעם';
$ec_lang['lpn_guide_ff_marks_def']='<p>לאחר הרצה, העיגול של כל צומת שנבדק מוקף במפה לפי התוצאה שלו, וקווי המתאר נבדלים בדגם הקו ולא רק בצבע. בחרו <strong>צמתי החיבור שנבחרו</strong> כדי לבדוק רק את הצמתים שנבחרו במפה; כל דבר אחר שנבחר נספר ואינו נבדק. <strong>עצירה</strong> מסיימת הרצה ושומרת את הצמתים שכבר הסתיימו. רק אחד מניתוח ספיקת כיבוי האש, ניתוח הקריטיות וקנה המידה לדרישות רץ בכל פעם.</p>';
$ec_lang['lpn_guide_ff_example_def']='<p>פתחו את הדוגמה Net1, בחרו <strong>מים</strong>, <strong>ניתוח</strong>, <strong>ניתוח ספיקת כיבוי אש…</strong> ולחצו <strong>הרצה</strong> כשהתיבה כפי שנפתחה. צעד הזמן הוא 0:00, והריצה פותרת את הרשת כולה 135 פעמים. שמונה מתשעת הצמתים עוברים את כל הבדיקות. צומת N32 נכשל בספיקת כיבוי האש: הלחץ הסטטי שלו הוא 111 psi, נותרו רק 1.19 psi בספיקה הנדרשת של 1000 gpm, והספיקה הזמינה שלו היא 892 gpm. צומת N31 יכול לספק 1339 gpm, וצומת N12 יותר מ-10000 gpm.</p>';
// The Criticality analysis chapter (Task 785). Held by dev/lpn-spike/user-guide-criticality-harness.js.
$ec_lang['lpn_guide_cr_case_term']='מה עושה כל מקרה';
$ec_lang['lpn_guide_cr_case_def']='<p>לכל קישור בתחום, הקישור הופך ללא פעיל על עותק של הרשת, והעותק נפתר בצעד הזמן שעל המסך בתרחיש הפתוח. ריצה היא פתרון אחד לכל קישור ועוד אחד בלי שום דבר שבור. צומת שנשאר ללא נתיב פתוח למאגר או למכל מנותק: הוא מוסר לפני הפתרון, והדרישה שלו נספרת כ<strong>דרישה שלא סופקה</strong>. מכל אינו מקור. קישור שהאובדן שלו משאיר צומת בעל דרישה ללא נתיב פתוח למאגר או לצומת אספקה (צומת בעל דרישה שלילית) מדורג כנכשל, בלי קשר ללחצים, והצמתים האלה מפורטים בעמודת הניתוק אחרי המילים נשאר ללא אספקה; צומת אספקה שמנותק בעצמו מפורט שם גם הוא. לאורך כל הסימולציה מכל מספק עד שהוא מתרוקן, ועמודת מכל ריק מדווחת על כך, ולכן צומת שמוזן רק ממכל אינו מפורט כמי שנשאר ללא אספקה. מבין הצמתים שעדיין מחוברים, <strong>צמתים מתחת למזערי</strong> מפרט את אלה שהלחץ שלהם יורד מתחת ל<strong>לחץ הנמוך ביותר המותר</strong>. צומת שכבר מתחת לו כשדבר אינו שבור אינו נספר נגד אף קישור, והסיכום מציין כמה כאלה יש. <strong>הלחץ הנמוך ביותר המותר</strong> הוא אותה הגדרה כמו התיבה <strong>הלחץ הנמוך ביותר המותר במערכת</strong> של <strong>ניתוח ספיקת כיבוי אש</strong>.</p>';
$ec_lang['lpn_guide_cr_dead_term']='קצוות מתים, והרשימה';
$ec_lang['lpn_guide_cr_dead_def']='<p>קישור קצה מת הוא קישור שהסרתו מנתקת צמתים שאפשר להגיע אליהם רק דרכו. כל מה שמעבר לו הוא ההפסד שלו, ולכן כש<strong>דילוג על קצוות מתים</strong> מסומן הקישור אינו נפתר, והסיכום מציין כמה דולגו. הרשימה מציגה לכל קישור את <strong>דרישה שלא סופקה</strong>, <strong>צמתים שנותקו</strong> ו<strong>צמתים מתחת למזערי</strong>, כל אחד עם המספר וחמשת המזהים הראשונים, ולחיצה על מזהה מובילה אליו במפה. קישורים שעולים למערכת במשהו מפורטים ראשונים עד שלוחצים על כותרת עמודה כדי למיין, והסיכום סופר אותם מול מספר הקישורים שנבדקו. בחרו <strong>הקישורים הנבחרים</strong> כדי לשבור רק את הקישורים שנבחרו במפה.</p>';
$ec_lang['lpn_guide_cr_example_def']='<p>פתחו את הדוגמה Net1, בחרו <strong>מים</strong>, <strong>ניתוח</strong>, <strong>ניתוח קריטיות…</strong>, הזינו 116 בשדה <strong>הלחץ הנמוך ביותר המותר</strong> ולחצו <strong>הרצה</strong>. צעד הזמן הוא 0:00, והריצה פותרת את הרשת כולה 14 פעמים. L9 (המשאבה) ו-L10 משאירים רק את המכל לאספקת הרשת, ולכן כל אחד מדורג כנכשל ומפרט את הצמתים כמי שנשארו ללא אספקה. ארבעה מתוך 13 הקישורים מורידים צומת מתחת ל-116 psi כשהם מחוץ לשירות: L9 (‏N10, N11 ו-N21), ‏L10 (‏N11 ו-N21), ‏L111 (‏N21 ו-N22) ו-L112 (‏N21 ו-N22). שני צמתים כבר מתחת ל-116 psi כשדבר אינו שבור ואינם נספרים. מכיוון ש-Net1 היא רשת טבעתית, אובדן קישור אחד לעולם אינו מנתק צומת.</p>';
// The Demand scaling chapter (Task 785). Held by dev/lpn-spike/user-guide-demandscale-harness.js.
$ec_lang['lpn_guide_ds_run_def']='<p><strong>הרצה</strong> מכפילה את הדרישות בצמתים שנבחרו בערך <strong>מקדם דרישה</strong>, על עותק של הרשת בצעד הזמן שעל המסך ובתרחיש הפתוח. היא עושה שני פתרונות, אחד עם הדרישות כפי שהן ואחד מוכפל. התוצאה מפרטת את <strong>הלחצים הנמוכים ביותר</strong> ואת <strong>המהירויות הגבוהות ביותר</strong>, כל אחד עם הערך <strong>מוכפל</strong> לצד הערך <strong>לא מוכפל</strong>, שהוא הערך שהמפה מציגה. כל רשימה מחזיקה עשר שורות, והתיבה מציינת כמה קישורים אינה מציגה. <strong>מקדם דרישה</strong> מוחל בנוסף למכפיל הדרישה של התרחיש הפתוח, ואינו נשמר לעולם בפרויקט.</p>';
$ec_lang['lpn_guide_ds_find_def']='<p><strong>חפש</strong> בודק מקדמי דרישה מ-0 עד 20, בדיוק של 0.01, ומחפש את הגדול שבו כל צומת שנבחר שומר לפחות על <strong>הלחץ הנמוך ביותר המותר</strong>. הוא מדווח על המקדם ועל הלחץ הנמוך ביותר שם, וכך גם עבור הצעד הבא כלפי מעלה, שבו הלחץ יורד לראשונה מתחת לגבול. אם הדרישות כפי שהוזנו כבר משאירות צומת מתחת לגבול, התשובה מסומנת בסימן אזהרה. אם כל צומת שומר על הגבול ב-20, התשובה אומרת זאת. <strong>עצירה</strong> מסיימת חיפוש בלי תשובה. <strong>הלחץ הנמוך ביותר המותר</strong> הוא אותה הגדרה כמו התיבה <strong>הלחץ הנמוך ביותר המותר במערכת</strong> של <strong>ניתוח ספיקת כיבוי אש</strong>.</p>';
$ec_lang['lpn_guide_ds_scope_term']='צמתים וצעד הזמן';
$ec_lang['lpn_guide_ds_scope_def']='<p>עם <strong>צמתי החיבור שנבחרו</strong>, רק הצמתים שנבחרו במפה מוכפלים ונבדקים. צמתים אחרים נשארים כפי שהם, ואלה שיורדים מתחת לגבול מפורטים בלי להגביל את התשובה. רק צעד הזמן שעל המסך מוכפל, ומפלסים ומצבים נלקחים ממנו. כדי לבדוק את השיא, הזיזו את השעון לדרישת השיא לפני ההרצה.</p>';
$ec_lang['lpn_guide_ds_example_def']='<p>פתחו את הדוגמה Net1 ובחרו <strong>מים</strong>, <strong>ניתוח</strong>, <strong>קנה מידה לדרישות…</strong>. בצעד הזמן 0:00, לחצו <strong>חפש</strong> כשהתיבה כפי שנפתחה. כל צומת שומר על 20 psi לפחות עד <strong>מקדם דרישה</strong> של 5.76, שבו הלחץ הנמוך ביותר הוא 20.11 psi בצומת N32. ב-5.77 הוא 19.8 psi, והחיפוש נמשך 13 פתרונות. הזינו 3 במקדם הדרישה ולחצו <strong>הרצה</strong>: צומת N32 יורד מ-111 psi, לא מוכפל, ל-85.99 psi, וקישור L112 עולה מ-0.535 ft/sec ל-3.13 ft/sec.</p>';
// The Pump energy chapter (Task 785). Held by dev/lpn-spike/user-guide-energy-harness.js.
$ec_lang['lpn_guide_en_read_term']='קריאת הדוח';
$ec_lang['lpn_guide_en_read_def']='<p>בחרו <strong>מים</strong>, <strong>דוחות</strong>, <strong>אנרגיית משאבות</strong>. הדוח מבצע אינטגרציה של ההספק של כל משאבה בסימולציה האחרונה לתקופה ממושכת, ולכן הוא דורש <strong>משך ריצה כולל</strong> גדול מ-0 וחישוב. לכל משאבה הוא מפרט את <strong>% מההרצה</strong>, יעילות, <strong>קוט״ט ממ׳</strong>, <strong>קוט״ט שיא</strong>, קוט״ש ו<strong>עלות</strong>. <strong>קוט״ט ממ׳</strong> הוא הממוצע בזמן שהמשאבה פעלה, לא בתקופות סרק. מתחת לטבלה נמצאים <strong>אנרגיה שנוצלה</strong>, <strong>עלות האנרגיה</strong>, <strong>שימוש בהספק שיא</strong>, <strong>עלות שיא הביקוש</strong> ו<strong>עלות כוללת</strong>. לרשת בלי משאבות אין מה לדווח.</p>';
$ec_lang['lpn_guide_en_set_term']='מה קובע את המספרים';
$ec_lang['lpn_guide_en_set_def']='<p><strong>הגדרות</strong>, <strong>אנרגיה</strong> מחזיקה את <strong>יעילות משאבה (אחוזים)</strong>, שמשמשת לכל משאבה שאין לה עקומת יעילות, את <strong>מחיר החשמל</strong> לקילוואט שעה, <strong>תבנית מחיר</strong> שמכפילה את המחיר בכל צעד תבנית, את <strong>היטל שיא ביקוש</strong> לכל קוט״ט וטקסט <strong>מטבע</strong> שמודפס ליד העלויות ואינו ממיר את העלויות. למשאבה יכולים להיות מחיר, תבנית מחיר ועקומת יעילות משלה ב<strong>מאפיינים</strong>. המחירים, התבנית, היטל שיא הביקוש, <strong>יעילות משאבה (אחוזים)</strong> והערכים של משאבה עצמה נמצאים בקטגוריית <strong>עלות אנרגיה</strong>, ולכן תרחיש יכול להתאים אותם. כשלא צוין מחיר, או שהמחיר אפס, כל עלות היא אפס והדוח אומר זאת. היישום אינו מציע מחיר.</p>';
$ec_lang['lpn_guide_en_example_def']='<p>פתחו את הדוגמה Net1, שמשך הריצה הכולל שלה הוא 24:00, וחשבו. בחרו <strong>מים</strong>, <strong>דוחות</strong>, <strong>אנרגיית משאבות</strong>. משאבה L9 פועלת 65.71% מהריצה ביעילות של 75%, וצורכת 96.22 קוט״ט בממוצע, 96.71 קוט״ט בשיא ו-1518 קוט״ש. לא צוין מחיר, ולכן העלות היא 0 והדוח אומר זאת. הזינו 0.12 ב<strong>מחיר החשמל</strong> ב<strong>הגדרות</strong>, <strong>אנרגיה</strong>, וחשבו שוב: העלות של L9 היא 182, וכך גם <strong>עלות כוללת</strong>.</p>';
// The Contour plot chapter (Task 785). Held by dev/lpn-spike/user-guide-contour-harness.js.
$ec_lang['lpn_guide_ct_what_term']='מהו התרשים';
$ec_lang['lpn_guide_ct_what_def']='<p>בחרו <strong>מים</strong>, <strong>גרפים</strong>, <strong>קווי מתאר</strong>. השורה מסמנת את <strong>הצגת התרשים</strong> בתרחיש הפתוח ופותחת את התיבה; התרשים מצויר עם <strong>מילוי</strong> וקווי מתאר כפי שהוגדרו בתיבה, ובפרויקט חדש זהו מילוי חלק עם קווים מתויגים. התרשים פורס את צבעי הצמתים לאורך הצינורות ועד כפולה קבועה של אורך הצינור החציוני לצדם, ומתעמעם בחלק החיצוני. המאפיין שלו הוא זה שנבחר ב<strong>צביעת צמתים לפי</strong>, ב<strong>הגדרות</strong>, <strong>הדמיה</strong>, <strong>צבעי צמתים</strong>; כשנבחר <strong>ללא צבע</strong> אין מה לשרטט, והתיבה אומרת זאת. הוא אינו צובע מעבר למשאבות, לשסתומים או לקישורים סגורים. השורה שמתחת למקרא הצבעים מציינת כמה צמתים וצינורות התרשים משתמש בהם, את הטווח לצד הצינורות ואת המרווח בין הקווים. כשיש מעט מדי צמתים, היא אומרת זאת.</p>';
$ec_lang['lpn_guide_ct_box_term']='התיבה';
$ec_lang['lpn_guide_ct_box_def']='<p>השורה הראשונה בתיבה מציינת: משתמש בהגדרות ”<strong>צבעי צמתים</strong>” של הפרויקט, ו<strong>צבעי צמתים</strong> הוא קישור שפותח את <strong>הגדרות</strong> ב<strong>הדמיה</strong>, <strong>צבעי צמתים</strong>. התרשים פורס את המאפיין של הצמתים שנבחר ב<strong>צביעת צמתים לפי</strong>, ב<strong>ערכת צבעים</strong>, שניהם שם; לתיבה אין מאפיין או ערכת צבעים משלה, ושינוי ב<strong>הגדרות</strong> מופיע בתרשים מיד. כשנבחר <strong>ללא צבע</strong>, שורה שנייה אומרת שאין מה לשרטט, שום דבר אינו מצויר, והתרשים חוזר כשבוחרים שוב מאפיין. <strong>הצגת התרשים</strong> מציירת את התרשים או מסתירה אותו ואינה משנה שום דבר אחר: כשהסימון מבוטל, <strong>מילוי</strong>, <strong>קווי מתאר</strong>, <strong>תוויות</strong> וההגדרות האחרות שומרים על ערכיהם ואין להם השפעה, וכשהוא מסומן הם פועלים כפי שהוגדרו; צבעי הצמתים נשארים בכל מקרה. התיבה מחזיקה את ה<strong>מילוי</strong> (<strong>ללא</strong>, <strong>חלק</strong> או <strong>פסים</strong>, שצובע כל מחלקה בצבע אחיד אחד), את <strong>אטימות המילוי</strong>, את <strong>חיץ (× אורך צינור חציוני)</strong> ואת <strong>קווי מתאר</strong>, עם <strong>מרווח</strong> ו<strong>תוויות</strong> שלהם. בפרויקט שממוקם על כדור הארץ, התיבה יכולה גם לקחת את הקרקע שבין הצמתים מ-Mapbox DEM, לאחר שהמבקר מסכים לשלוח את מספרי האריחים של אזור הרשת. ההגדרות האלה נשמרות עם הפרויקט וניתנות להתאמה על ידי תרחיש. התרשים משנה את התצוגה בלבד, לא את הרשת.</p>';
$ec_lang['lpn_guide_ct_example_def']='<p>פתחו את הדוגמה Net1, בחרו <strong>הגדרות</strong>, <strong>הדמיה</strong>, <strong>צבעי צמתים</strong>, ותחת <strong>צביעת צמתים לפי</strong> בחרו <strong>לחץ</strong>. לאחר מכן בחרו <strong>מים</strong>, <strong>גרפים</strong>, <strong>קווי מתאר</strong>. תרשים קווי המתאר מציג לחץ, והשורה שמתחת למקרא הצבעים מציינת 9 צמתים, 11 צינורות, טווח של פי 2.5 מאורך הצינור החציוני לצדם וקווים כל 5 psi. המשאבה, קישור 9, אינה אחד מ-11 הצינורות. הצמתים שומרים על צבעיהם לאחר שהסימון של <strong>הצגת התרשים</strong> מבוטל, וה<strong>מילוי</strong> וקווי המתאר שומרים על הגדרותיהם עד שהסימון יוחזר.</p>';
// The Run report, Status changes, and Full report chapters (Task 785). Held by dev/lpn-spike/user-guide-reports-harness.js.
$ec_lang['lpn_guide_rr_what_term']='מה מחזיק הדוח';
$ec_lang['lpn_guide_rr_what_def']='<p>בחרו <strong>מים</strong>, <strong>דוחות</strong>, <strong>הרצה</strong>. <strong>הרצה: דוח</strong> הוא הדוח המודפס של הרצה, בפריסה ובניסוח של דוח EPANET. השורה אפורה עד שהרשת הורצה. כל אחד משני הפותרים כותב אותו, לרגע אחד או לסימולציה על פני תקופת זמן, והכותרת שלו מציינת באיזה פותר נעשה שימוש. הוא מתחיל בכותרת זו ובשם הרשת, אחר כך סופר את הצמתים, המאגרים, המכלים, הצינורות, המשאבות והשסתומים, אחר כך מציין את אפשרויות הניתוח, ואחר כך מפרט את המצב ההידראולי של הריצה עם האזהרות שלה. הכפתור העתק מעתיק את הטקסט.</p>';
$ec_lang['lpn_guide_rr_example_def']='<p>פתחו את הדוגמה Net1, שכבר חושבה, ובחרו <strong>מים</strong>, <strong>דוחות</strong>, <strong>הרצה</strong>. הסיכום סופר 9 צמתים, מאגר אחד, מכל אחד, 12 צינורות, משאבה אחת ו-0 שסתומים. נוסחת אובדן העומד היא Hazen-Williams, צעד הזמן ההידראולי הוא 1.00 שעות, והמשך הכולל הוא 24.00 שעות.</p>';
$ec_lang['lpn_guide_st_what_term']='מה מפורט';
$ec_lang['lpn_guide_st_what_def']='<p>בחרו <strong>מים</strong>, <strong>דוחות</strong>, <strong>שינויי מצב</strong>. כל שורה נותנת את השעה של שינוי ואת השינוי: משאבה, שסתום או צינור שנפתחו או נסגרו, או מכל שמתמלא, מתרוקן, מלא או ריק. צעד זמן שלא התכנס במלואו מפורט גם הוא. הרשימה לפי סדר הזמן ומחזיקה שינויים בלבד, לא כל צעד. היא נקראת מאותה ריצה לתקופה ממושכת כמו חלונית <strong>טבלאות</strong> ו<strong>דוח מלא</strong>.</p>';
$ec_lang['lpn_guide_st_example_def']='<p>פתחו את הדוגמה Net1 ובחרו <strong>מים</strong>, <strong>דוחות</strong>, <strong>שינויי מצב</strong>. מכל N2 מתמלא ב-1:00, מתרוקן ב-11:00, מתמלא ב-16:00 ומתרוקן ב-22:00. משאבה L9 נסגרת ב-10:00, נפתחת ב-15:00 ונסגרת ב-21:00.</p>';
$ec_lang['lpn_guide_fr_what_def']='<p>בחרו <strong>מים</strong>, <strong>דוחות</strong>, <strong>מלא</strong>. בטבלה שורה אחת לכל צומת וקישור בכל צעד זמן דיווח, ביחידות של חלונית <strong>טבלאות</strong>. העמודות שלה הן <strong>סוג</strong>, <strong>מזהה</strong>, <strong>דרישה</strong>, <strong>עומד</strong>, <strong>לחץ</strong>, <strong>ריכוז כלור</strong>, <strong>ספיקה</strong>, <strong>מהירות</strong>, <strong>אובדן לחץ</strong>, <strong>עומד המשאבה</strong> ו<strong>מצב</strong>, ותא ריק היכן שלאלמנט אין כמות כזו. הרשימה <strong>צעד זמן</strong> בוחרת את הצעד המוצג, ו<strong>הורדת CSV</strong>, <strong>העתקת HTML</strong> ו<strong>הדפסת דוח</strong> כוללות כל צעד. ללא הדמיית תקופה מורחבת, הטבלה מציגה את הפתרון הנוכחי ברגע אחד.</p>';
$ec_lang['lpn_guide_fr_example_def']='<p>פתחו את הדוגמה Net1 ובחרו <strong>מים</strong>, <strong>דוחות</strong>, <strong>מלא</strong>. 24 האלמנטים מפורטים ב-25 צעדי דיווח, מ-0:00 עד 24:00, שהם 600 שורות. ב-0:00 לצומת 11 דרישה של 150 gpm, עומד של 985.23 ft H2O ולחץ של 119.26 psi.</p>';
// The Calibration chapter (Task 785). Held by dev/lpn-spike/user-guide-calibration-harness.js.
$ec_lang['lpn_guide_cal_what_term']='מה משווה הדוח';
$ec_lang['lpn_guide_cal_what_def']='<p>בחרו <strong>מים</strong>, <strong>דוחות</strong>, <strong>כיול</strong>. הרשימה <strong>פרמטר</strong> בוחרת מה הקובץ מודד: <strong>דרישה</strong>, <strong>עומד</strong>, <strong>לחץ</strong>, <strong>ריכוז כלור</strong>, <strong>ספיקה</strong> או <strong>מהירות</strong>. נשמר קובץ אחד לכל פרמטר, והכפתור <strong>טעינת קובץ כיול…</strong> פותח בוחר קבצים. לדוח שלושה עמודים. <strong>סטטיסטיקה</strong> נותנת, לכל מיקום, את מספר התצפיות, הממוצע הנצפה, הממוצע המחושב, השגיאה הממוצעת ו<strong>שגיאת RMS</strong>, ואחר כך שורת <strong>רשת</strong> לכל המיקומים יחד ואת המתאם בין הממוצעים. <strong>תרשים מתאם</strong> מציב כל מדידה בערך הנצפה שלה לרוחב ובערך המחושב שלה כלפי מעלה, עם קו אלכסוני במקום שבו השניים מסכימים. <strong>השוואות ממוצעים</strong> מצייר את הממוצעים הנצפה והמחושב כזוג עמודות לכל מיקום.</p><p>הערך המחושב נקרא מהריצה לתקופה ממושכת, ומדידה שבין שני צעדי דיווח מושווית לערך שהושלם ביניהם באינטרפולציה. מדידה מחוץ לזמנים שהריצה דיווחה עליהם מדולגת ונספרת. בפתרון ברגע אחד, כל מדידה מושווית לתוצאה האחת, בלי קשר לשעה שהקובץ נותן. הדוח מתמלא לאחר שהרשת חושבה.</p>';
$ec_lang['lpn_guide_cal_file_term']='קובץ הכיול';
$ec_lang['lpn_guide_cal_file_def']='<p>קובץ טקסט עם מזהה מיקום, זמן וערך נמדד בכל שורה. הזמן נמדד מתחילת הסימולציה, בשעות עשרוניות או בשעות:דקות. נקודה-פסיק פותחת הערה. שורה עם זמן וערך בלבד שייכת למיקום שמעליה. הערכים נקראים ביחידות של הפרויקט, והדוח אומר איזו יחידה. מיקום שאינו ברשת מפורט והמדידות שלו נספרות כמדולגות, שורה שאי אפשר לקרוא מפורטת לפי מספר שורה, ושאר הקובץ בשימוש. קובץ נשמר בזיכרון עבור הפרויקט הפתוח וטעינת העמוד הזו בלבד. הוא אינו נשמר עם הפרויקט או במכשיר הזה. כשתרשים <strong>סדרת זמן</strong> מציג את אותה כמות, הערכים הנמדדים מצוירים עליו כטבעות.</p>';
$ec_lang['lpn_guide_cal_example_def']='<p>פתחו את הדוגמה Net1, חשבו אותה ובחרו <strong>מים</strong>, <strong>דוחות</strong>, <strong>כיול</strong>. כש<strong>לחץ</strong> נבחר, טענו קובץ שנותן לצומת 11 את הערכים 118.5 psi ב-0:00 ו-121.0 psi ב-12:00, לצומת 31 את הערכים 110.2 psi ב-6:00 ו-108.7 psi ב-18:00, ולצומת 99 את הערך 50 psi ב-0:00, ואחריהם שורה שאינה נתונים. הדוח אומר שבקובץ 5 מדידות ב-3 מיקומים, מציין שצומת 99 אינו ברשת ושמדידה אחת דולגה, ומפרט את השורה שאי אפשר לקרוא. <strong>סטטיסטיקה</strong> מציגה את צומת 11 עם 2 תצפיות, ממוצע נצפה של 119.75 psi, ממוצע מחושב של 116.53 psi, שגיאה ממוצעת של 3.98 ו<strong>שגיאת RMS</strong> של 5.12. לצומת 31: 109.45, 118.71, 9.26 ו-9.79. בשורה <strong>רשת</strong> 4 תצפיות, שגיאה ממוצעת של 6.62 ו<strong>שגיאת RMS</strong> של 7.81.</p>';
// Where the Guide lists its own keys, so that a search for one finds it.
$ec_lang['lpn_guide_using_heading']='שימוש במדריך';
$ec_lang['lpn_guide_keys_term']='קיצורי מקלדת במדריך';
$ec_lang['lpn_guide_keys_def']='<table class="lpn-notes-table"><tbody><tr><td>?</td><td>פתיחת המדריך בכפתור סרגל הכלים או בשורת התפריט שמתחת למצביע או שבמיקוד. במקום אחר, פתיחתו כששדה החיפוש נבחר. המקש אינו פותח אותו בעת הקלדה בשדה או כשפתוחה שאלה.</td></tr><tr><td>F1</td><td>פתיחת המדריך ברשומה של התיבה שבמיקוד.</td></tr><tr><td>Ctrl+K</td><td>פתיחת המדריך כששדה החיפוש נבחר וכל טקסט נבחר, עד 80 תווים, בתוכו. הוא מחליף את Ctrl+K של הדפדפן עצמו, חוץ מכשפתוחה שאלה, שאז המדריך אינו נפתח.</td></tr><tr><td>/</td><td>בחירת שדה החיפוש כשהמדריך במיקוד.</td></tr><tr><td>Esc</td><td>כשהמדריך במיקוד, סגירתו וחזרה של המיקוד למקום שבו היה.</td></tr></tbody></table>';
$ec_lang['lpn_guide_use_term']='חיפוש, קישורים ומה שנזכר';
$ec_lang['lpn_guide_use_def']='<p>החיפוש מתעלם מאותיות גדולות ומסימני הדגשה ומפרט את השורות והרשומות שמכילות את הטקסט שהוקלד. בחירה בשורה מראה היכן הפקד נמצא. היא לעולם אינה מפעילה את הפקד. בטלפון, שבו סרגל הכלים מקופל, שורת סרגל כלים פותחת את שורת התפריט שעושה את אותו דבר.</p><p>כתובת העמוד עוקבת אחר הרשומה הנקראת, כמו <code>Looped-Network.php#guide</code>, ולכן אפשר להעתיק אותה כקישור לאותה רשומה. סגירת המדריך מנקה אותה. המדריך זוכר בדפדפן הזה אם הוא היה פתוח, את המיקום והגודל שלו, ואם רשימת התוכן שלו מוסתרת. בטלפון רשימת התוכן מתחילה מוסתרת.</p>';
// Under a toolbar button in the User guide, naming the menu row that does the same thing.
// {menu} becomes a path such as "Edit > Delete", drawn with chevrons; keep {menu} as it is.
$ec_lang['lpn_guide_also']='גם ב{menu}';
$ec_lang['lpn_guide_how_popup']='המאפיינים נפתחים כשבוחרים אלמנט או פריט טקסט.';
$ec_lang['lpn_guide_not_shown']='פקד זה אינו מוצג כעת על המסך.';
// The box's two context headings. "Tables" holds the two table-help entries that used to sit only
// in the Notes list (lpn_notes_6/7, moved rather than duplicated); "Map" is new -- the digit tool
// keys, Undo and the zoom keys had never been gathered anywhere before.
$ec_lang['lpn_hotkeys_tables_heading']='טבלאות';
$ec_lang['lpn_hotkeys_map_heading']='מפה';
$ec_lang['lpn_hotkeys_map_term']='קיצורי מקלדת למפה';
// Same shape as lpn_notes_7_def: one table, one row per key. The ten digits are LPN_TOOL_KEYS in
// js/looped-network.js; Select also answers to Esc and Delete to the Delete key
// (LPN_TOOL_ALT_KEYS); Ctrl+Z is undo(); +/- and = are keyZoom() (ROADMAP Task 682).
$ec_lang['lpn_hotkeys_map_def']='<table class="lpn-notes-table"><tbody><tr><td>0 או Esc</td><td>בחירה.</td></tr><tr><td>2</td><td>הוספת צומת.</td></tr><tr><td>3</td><td>הוספת מאגר.</td></tr><tr><td>4</td><td>הוספת מכל.</td></tr><tr><td>5</td><td>הוספת צינור.</td></tr><tr><td>6</td><td>הוספת משאבה.</td></tr><tr><td>7</td><td>הוספת שסתום.</td></tr><tr><td>8</td><td>הוספת לקוח.</td></tr><tr><td>9</td><td>הוספת טקסט.</td></tr><tr><td>Delete</td><td>מחיקת הבחירה.</td></tr><tr><td>Ctrl+Z</td><td>ביטול השינוי האחרון.</td></tr><tr><td>+ או =</td><td>התקרבות.</td></tr><tr><td>-</td><td>התרחקות.</td></tr></tbody></table>';
// The W row of the Map table. Its own key, spliced into the table by Looped-Network.php, because a new row in
// lpn_hotkeys_map_def is new markup that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_zoomwin_def']='<strong>תקריב לחלון</strong>: גררו מלבן על המפה כדי להתקרב לאזור זה.';
// The menu chords (Task 748): Alt+Shift+letter on Windows and Linux, Ctrl+Option on a Mac, and F10.
// Exactly two rows (Tom, 2026-10-03: "show only the Alt+Shift and the F10"); the letters themselves
// are assigned per language by menuMnemonics() and shown on the menus, never listed here.
// A separate block rather than rows in lpn_hotkeys_map_def, because a new row there is new markup
// that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_menu_heading']='תפריטים';
$ec_lang['lpn_hotkeys_menu_term']='קיצורי מקלדת לתפריטים';
$ec_lang['lpn_hotkeys_menu_def']='<table class="lpn-notes-table"><tbody><tr><td>Alt+Shift+אות</td><td>פתחו את התפריט שמסומן באות זו, ואז הקישו את האות של שורה כדי לבחור בה. האותיות מוצגות בזמן שאתם משתמשים במקלדת. ב-Mac השתמשו ב-Ctrl+Option.</td></tr><tr><td>F10</td><td>מעבר לשורת התפריטים.</td></tr></tbody></table>';
// The Screenshot keys. A separate block, for the reason given above the menu block.
$ec_lang['lpn_hotkeys_snip_heading']='צילום מסך';
$ec_lang['lpn_hotkeys_snip_term']='קיצורי מקלדת של צילום מסך';
$ec_lang['lpn_hotkeys_snip_def']='<table class="lpn-notes-table"><tbody><tr><td>S</td><td>גזירה, כש<strong>צילום מסך</strong> פתוח.</td></tr><tr><td>E</td><td>מחק, בתצוגת הסימון.</td></tr><tr><td>Ctrl+Z, Ctrl+Y</td><td><strong>ביטול</strong> וביצוע חוזר, בתצוגת הסימון.</td></tr><tr><td>Esc</td><td><strong>ביטול</strong> גזירה, או יציאה ממחק. בתצוגת הסימון, סוגר אותה כשלא צויר דבר.</td></tr></tbody></table>';
// ---- "Something wrong here?" (ROADMAP Tasks 207 and 768) ----
// Two sites, one behaviour -- a standing cell in the map's bottom strip, and the same control inside
// the solver's diagnostic box when one is on screen. The first click opens a box; Send is the second.
// The thank-you must never imply an answer: a reply comes only to somebody who left an address.
$ec_lang['lpn_wrong_btn']='משהו לא בסדר כאן?';
// The standing message's own Hide control. A hidden message leaves the map and waits as the top row of the
// message history (the down-arrow glyph), marked by lpn_msglog_hidden, with lpn_msglog_unhide to bring it back.
$ec_lang['lpn_msglog_hidden']='מוסתר';
$ec_lang['lpn_msglog_unhide']='הצגה';
$ec_lang['lpn_status_hidden_tip']='הצגה מחדש של ההודעה המוסתרת על המפה.';
// Rewritten for the two-click box (Task 768); TGH's 2026-09-07 wording described one press.
$ec_lang['lpn_wrong_tip']='דיווח על שגיאה בעמוד זה. נפתחת תיבה לבחירת הבעיה, להוספת הערה ולהזנת כתובת דוא״ל אם רוצים תשובה. כל השדות אופציונליים, ודבר אינו נשלח עד שתלחצו על שליחה.';
$ec_lang['lpn_wrong_thanks']='תודה. הדיווח שלכם התקבל.';
// The box "Something wrong here?" opens (ROADMAP Task 768). Every field is optional; Send with
// nothing in it posts only the anonymous tally the button always posted. The four picks are canned
// phrases a visitor may toggle in any combination. lpn_fb_sends must stay true to send-feedback.php
// and to the "Messages you send us" row of privacy.php.
$ec_lang['lpn_fb_intro']='הודעות מוכנות (אופציונלי). דבר אינו נשלח עד שתלחצו על שליחה.';
$ec_lang['lpn_fb_pick_numbers']='המספרים נראים שגויים';
$ec_lang['lpn_fb_pick_broken']='משהו לא עבד';
$ec_lang['lpn_fb_pick_wording']='הניסוח או התרגום שגויים';
$ec_lang['lpn_fb_pick_confusing']='זה מבלבל';
$ec_lang['lpn_fb_comment']='הערות (אופציונלי)';
$ec_lang['lpn_fb_email']='דוא״ל (אופציונלי, רק אם אתם רוצים תשובה)';
$ec_lang['lpn_fb_sends']='מה נשלח: שם העמוד, השפה שלכם, גרסת האתר, קוד ההודעה שעל המפה אם יש כזו, ומה שבחרתם או הקלדתם. לעולם לא השרטוט או הרשת שלכם. כתובת הדוא״ל משמשת רק כדי להשיב לכם.';
$ec_lang['lpn_fb_send']='שליחה';
$ec_lang['lpn_fb_sending']='שולח…';
$ec_lang['lpn_fb_failed']='ההודעה לא הגיעה אלינו. מה שכתבתם עדיין כאן, כך שאפשר לנסות שוב.';
$ec_lang['lpn_fb_bad_email']='כתובת הדוא״ל נראית שגויה. תקנו אותה, או השאירו את השדה ריק.';
$ec_lang['lpn_fb_busy']='הגיעו יותר מדי הודעות בדקות האחרונות. מה שכתבתם עדיין כאן, כך שאפשר לנסות שוב מאוחר יותר.';
$ec_lang['lpn_status_example_opened']='{name} נפתח כעותק. שמרו אותו באמצעות קובץ, שמור בשם.';
// Stands while the fault stands, rather than expiring like every other notice on the map: it
// reports a page that cannot lay itself out, which is true until a measurement recovers.
$ec_lang['lpn_map_unmeasurable']='עמוד זה לא הצליח לקבוע את גודל אזור השרטוט, ולכן המפה מציגה את התצוגה האחרונה שהצליח לחשב. שינוי גודל החלון חוזר על המדידה. אם הבעיה נמשכת, הסיבה הרגילה היא תוסף דפדפן החוסם מדידות עמוד.';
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
$ec_lang['lpn_ex_net1_title']='EPANET Net1, תרחישים ובקרות, gpm (ארה״ב)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net1_desc']='ארבעה תרחישים תחת הבסיס, היום הממוצע: Max day (מכפיל דרישה 1.5) ו-Peak hour (2.25), לכל אחד צאצא של פיצוץ בקו ראשי. דוגמה בדיונית של EPANET עם כלור, מאגר אחד, מכל אחד, משאבה אחת ושתי בקרות מבוססות-חוקים. גלונים לדקה, עם רגל ואינץ׳.';
$ec_lang['lpn_ex_net1_si_title']='EPANET Net1, תרחישים ובקרות, L/s (מטרי)';
$ec_lang['lpn_ex_net1_si_desc']='ארבעה תרחישים תחת הבסיס, היום הממוצע: Max day (מכפיל דרישה 1.5) ו-Peak hour (2.25), לכל אחד צאצא של פיצוץ בקו ראשי. דוגמה בדיונית של EPANET עם כלור, מאגר אחד, מכל אחד, משאבה אחת ושתי בקרות מבוססות-חוקים. ליטרים לשנייה, עם מטרים ומילימטרים.';
$ec_lang['lpn_ex_net2_si_title']='EPANET Net2, L/s (מטרי)';
$ec_lang['lpn_ex_net2_si_desc']='דוגמה של EPANET בבראנפורד, קונטיקט, שהומרה מגלונים לדקה, רגל ואינץ׳: 35 צמתים ומכל אחד, ללא מאגר, ללא משאבה וללא שסתומים, בשטח של כ-2 ק״מ על 4 ק״מ. פלואוריד, חומר שאינו מגיב, נכנס במקור אחד. ליטרים לשנייה, עם מטרים ומילימטרים.';
$ec_lang['lpn_ex_net2_title']='EPANET Net2, gpm (ארה"ב)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net2_desc']='דוגמה של EPANET בבראנפורד, קונטיקט: 35 צמתים ומכל אחד, ללא מאגר, ללא משאבה וללא שסתומים, בשטח של כ-1 מייל על 2 מייל. פלואוריד, חומר שאינו מגיב, נכנס במקור אחד. גלונים לדקה, עם רגל ואינץ׳.';
$ec_lang['lpn_ex_net3_si_title']='EPANET Net3, L/s (מטרי)';
$ec_lang['lpn_ex_net3_si_desc']='דוגמה של EPANET בנובאטו, קליפורניה, שהומרה מגלונים לדקה, רגל ואינץ׳, עם מפת העולם ברקע: 92 צמתים, 3 מכלים ו-2 מאגרים, ללא שסתומים, בשטח של כ-8 ק״מ על 8 ק״מ. הדמיית תקופה מורחבת של 24 שעות, עם מעקב מקור מהאגם. ליטרים לשנייה, עם מטרים ומילימטרים.';
$ec_lang['lpn_ex_net3_title']='EPANET Net3, gpm (ארה"ב)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net3_desc']='דוגמה של EPANET בנובאטו, קליפורניה, עם מפת העולם ברקע: 92 צמתים, 3 מכלים ו-2 מאגרים, ללא שסתומים, בשטח של כ-5 מייל על 5 מייל. הדמיית תקופה מורחבת של 24 שעות, עם מעקב מקור מהאגם. גלונים לדקה, עם רגל ואינץ׳.';
$ec_lang['lpn_ex_elm_street_title']='Elm Street Center, gpm (ארה"ב)';
$ec_lang['lpn_ex_elm_street_desc']='תמונת רקע, ללא מיקום גאוגרפי. 17 צמתים, מאגר אחד ומשאבה אחת. אתר מסחרי שנפתר עבור ספיקת כיבוי אש בנוסף לדרישת היום המרבי, ברגע זמן אחד, משורטט מעל תוכנית האתר. גלונים לדקה, עם רגל ואינץ׳.';
$ec_lang['lpn_tool_undo']='בטל';
$ec_lang['lpn_confirm_example']='פעולה זו מוסיפה את הדוגמה לרשת שכבר יש לכם. להמשיך?';
$ec_lang['lpn_field_diameter']='קוטר';
$ec_lang['lpn_demand_tip']='ספיקה הנלקחת מהרשת בצומת זה. הזינו מספר שלילי עבור ספיקה המוזנת לרשת כאן.';
// **THE UNITS STRIP IS TWO GROUPS** (Task 422). The first decides what the numbers in the document
// MEAN, so changing one is a model change and the page asks first; the second is how results are
// read, and changes with no fanfare. Three quantities appear in both because they serve both sides.
// {n} is a whole number.
$ec_lang['lpn_status_reinterpreted']='ערכים ({n}) משמעותם כעת {unit}. שום דבר לא נכתב מחדש.';
$ec_lang['lpn_status_converted']='ערכים ({n}) נכתבו מחדש ל-{unit}.';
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
$ec_lang['lpn_units_length']='אורך';
// The derived line: degrees for lat/lon, the coordinate system's own unit for an EPSG plane, and
// the length unit for a local grid. A display of what the coordinate system says, never an input.
$ec_lang['lpn_units_mapcoords']='קואורדינטות מפה';
$ec_lang['lpn_units_mapcoords_deg']='מעלות';
$ec_lang['lpn_units_usft']='רגל-מדידה אמריקאית (US survey ft)';
$ec_lang['lpn_units_elevhead']='רום ועומד';
// Head loss GRADIENT (headloss/length, dimensionless -- grade or gradePercent, same options as
// mpf_/mphl_'s 'slope' family but lpn_'s own 'gradient' family so it can default to gradePercent)
// alongside the existing total head loss (ROADMAP Task 177, Tom agreed 2026-07-30) -- matches
// mpf_/mphl_'s own friction-slope convention rather than inventing a per-1000-length form.
$ec_lang['lpn_result_gradient']='שיפוע אובדן העומד';
$ec_lang['lpn_result_gradient_tip']='אובדן העומד מחולק באורך הצינור. השתמשו בו כדי להשוות צינורות באורכים שונים מול מגבלת תכנון אחת.';
$ec_lang['lpn_result_water_age']='גיל המים';
$ec_lang['lpn_result_water_age_tip']='הזמן שהמים המגיעים לנקודה זו שהו במערכת. היכן שזרימות נפגשות, המספר הוא ממוצע הגילאים המגיעים, משוקלל לפי ספיקה. במכל זהו הגיל הממוצע של המים המוחזקים, ולכן מכל שמתחלף לאט מחזיק בדרך כלל את המים הישנים ביותר ברשת. אין מגבלה רגולטורית להשוואה, ולכן יש להעריך אותו ביחס לתנאים במערכת שבמודל.';
$ec_lang['lpn_result_source_share']='חלק מקור';
$ec_lang['lpn_result_source_share_tip']='החלק מהמים המגיעים לנקודה זו שהגיע מצומת המעקב. זה מה שניתוח מעקב המקור מדווח.';
// **THE LINK HALF OF THE THREE QUALITY ANSWERS** (ROADMAP Task 638). EPANET reports a node's own
// value and a LINK's AVERAGE over the water standing in it, so the two are different quantities and
// take different words. Three whole names rather than one name built from a word and a heading: a
// label composed at render time breaks in a gendered, a word-order and a right-to-left language,
// which is the rule in CLAUDE.md under Concept-level label reuse.
$ec_lang['lpn_result_avg_water_age']='גיל מים ממוצע';
$ec_lang['lpn_result_avg_source_share']='חלק מקור ממוצע';
$ec_lang['lpn_result_avg_concentration']='ריכוז ממוצע';
// EPANET's own two link report columns, in EPANET's own words. A friction factor is the
// dimensionless Darcy-Weisbach f the head loss along this link works out to, whichever friction
// method produced the loss, so it has no unit and never crosses one.
$ec_lang['lpn_result_friction_factor']='מקדם חיכוך';
// **EPANET'S OWN COLUMN NAME, AND THE FIFTH OF ITS LINK REPORT COLUMNS** (ROADMAP Task 652). Not a
// plainer synonym: reaction rate is the term of art an engineer reads on a report, and the number
// shown IS EPANET's own, read off the binary output file it prints that report from. One key and
// no tip beside it, because a link result has no popup row to hang one on -- the two facts a
// reader needs (that it is a MAGNITUDE, and that its unit is the stated concentration per day) are
// carried by the unit mark the legend prints and by dev/water-quality.md until there is a row.
$ec_lang['lpn_result_reaction_rate']='קצב תגובה';
$ec_lang['lpn_result_status']='מצב';
$ec_lang['lpn_result_status_open']='פתוח';
$ec_lang['lpn_result_status_closed']='סגור';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_head_tip']='האנרגיה הפוטנציאלית של המים בצומת זה, מבוטאת כגובה עמוד מים. זהו עומד מוחלט, בעוד שהלחץ הוא מדידת מד.';
// A tank's depth and usable volume (Task 783). Depth is head minus the tank bottom, which is our
// Elevation. Volume is zero at the Lowest water depth, so it is NOT EPANET's tank volume, which also
// counts the water below the lowest water depth (that water is in the mixing volume, it just cannot be drawn down).
$ec_lang['lpn_result_depth']='עומק';
$ec_lang['lpn_result_depth_tip']='עומק המים במכל בזמן המוצג, נמדד כלפי מעלה מתחתית המכל: העומד פחות רום המכל.';
$ec_lang['lpn_result_tank_volume']='נפח זמין';
$ec_lang['lpn_result_tank_volume_tip']='נפח המים מעל עומק המים הנמוך ביותר, ולכן הוא אפס בעומק זה. נפח המכל ב-EPANET כולל גם את המים שמתחת לעומק המים הנמוך ביותר, שעדיין נחשבים לצורך ערבוב וגיל המים, ולכן רום המכל נשאר בתחתית המכל.';
$ec_lang['lpn_result_pressure']='לחץ';
$ec_lang['lpn_result_flow']='ספיקה';
$ec_lang['lpn_result_velocity']='מהירות';
$ec_lang['lpn_result_headloss']='אובדן עומד';
// The three reset controls -- Clear project (toolbar), Restore all settings and Delete all projects
// (Settings panel) -- get THREE tips, not one shared one. The shared version claimed they had to be
// "used together" to reach a first-time-visitor state; that is false (Tom caught it 2026-07-31).
// Settings live INSIDE each project document, so deleting every project deletes every setting too:
// Delete all projects alone is the full reset, exactly as init()'s own comment says. Each tip now
// states only its own scope, so none of them can be wrong about the others -- and no tip quotes
// another button's label, which is the cross-key dependency lpn_empty_hint was fixed for.
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_restore_tip']='מאפס את הגדרות פרויקט זה בלבד. השרטוט ופרויקטים אחרים אינם משתנים. כדי להשתמש שוב בקבוצת הגדרות, שמרו קובץ פרויקט המכיל הגדרות בלבד.';
$ec_lang['lpn_reset_all_tip']='מוחק כל פרויקט, כל תמונת רקע, כל הגדרה ואת בחירות היחידות, ואז טוען מחדש את העמוד בדיוק כפי שמבקר בפעם הראשונה רואה אותו. זהו האיפוס היחיד שמנקה הכול.';
// `lpn_tool_clear`, `lpn_tool_clear_tip` and `lpn_confirm_clear` were REMOVED by Task 211 with the
// "Clear project" command itself -- see lpn_edit_delete_network for what replaced it and why.
// Task 263's one-time migration offer. Shown ONCE, on opening a project saved before inputs
// stopped being converted, and never again whatever the answer. Plain text only -- it is built with
// textContent into the dialog body.
$ec_lang['lpn_v2_restore_confirm']='מחשבון זה שומר יחידות פרויקט וקלטים כפי שהוזנו, אך בעבר המיר מספרים ל-SI לצורך אחסון. פרויקט זה נשמר לפני שינוי זה, ולכן המספרים בו נשמרו ב-SI. להמיר אותם פעם אחרונה ליחידות הנוכחיות? כדי לסייע בהערכה, להלן כמה קטרים שיומרו, עם ערכיהם לפני ואחרי:';
$ec_lang['lpn_v2_restore_yes']='המר';
$ec_lang['lpn_v2_restore_never']='לא. אל תשאל שוב.';
$ec_lang['lpn_v2_restore_no']='סגור כדי שאבדוק תחילה את היחידות הנוכחיות';
$ec_lang['lpn_storage_too_new']='פרויקט זה נשמר בגרסה חדשה יותר של העמוד, ולכן לא ניתן לפתוח אותו כאן.';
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
$ec_lang['lpn_tool_file']='קובץ';
$ec_lang['lpn_menu_edit']='עריכה';
$ec_lang['lpn_menu_insert']='הוספה';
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
$ec_lang['lpn_menu_map']='מפה';
// The street map behind a geographic project (ROADMAP Task 145). "Street map" rather than
// "basemap": a person who has never used GIS knows what a street map is.
//
// **THE MENU'S OWN HIDE/SHOW ROWS RETIRED 2026-09-22** (Tom: "I think we can retire the Hide/Show
// street map and satellite images rows. Detach and attach provide the same functionality."). Map,
// World map, Attach/Detach is now the on/off switch for every project kind. These two SHOW keys
// stay because the corner teaser (refreshBasemapTeaser()) still uses them for its street/satellite
// swap; lpn_basemap_hide, lpn_basemap_satellite_hide, lpn_basemap_tip and lpn_basemap_satellite_tip
// were deleted with the rows -- nothing else read them.
$ec_lang['lpn_basemap_show']='הצג מפת רחובות';
$ec_lang['lpn_basemap_satellite_show']='הצג תצלומי לוויין';
$ec_lang['lpn_basemap_topo_show']='הצגת מפה טופוגרפית';
// **THE PAIR OF NOUNS IS 'local' and 'georeferenced', LOWER CASE** (Tom's own edit of this block,
// 2026-09-16, dev/tom-coordinate-vocabulary-2026-09-16.md: *"The terms we need to use are
// 'Georeferenced' vs. 'Local or Arbitrary'"*). They replaced 'lat/lon' and 'xy'. Nothing renders
// these two: they are the ONE rendering of each project kind that every other string naming it must
// agree with, inside each language, and dev/scripts/mode_name_check.php reads them for exactly that.
$ec_lang['lpn_geomap']='בעל ייחוס גיאוגרפי';
$ec_lang['lpn_xymap']='מקומי';
// **ONE ROW FOR UNITS AND COORDINATES** (Task 696, Tom 2026-09-23: *"Combine: 693 and 688 with 696
// as a single wizard"*). The placement steps follow only when the coordinate system changes.
$ec_lang['lpn_file_convert_as']='המרה בשם…';
// **HIS OWN NAME FOR THE COPY** (Tom, 2026-09-18): the command belongs to the Save as family,
// so its result is a second version of this project and is named the way a second version is.
$ec_lang['lpn_copy_of']='עותק של {name}';
// ---- THE CONVERT AS BOX (Task 696) ------------------------------------------------------------
// The three coordinate cases are Tom's own (R-155, 2026-09-22): "EPSG, unnamed (local) georeference,
// and not georeferenced". lat/lon is one EPSG system (EPSG:4326), not a fourth case; EPSG:3857 is a
// projected system in meters since Task 775.
$ec_lang['lpn_convas_title']='המרה בשם';
$ec_lang['lpn_convas_coordsys_tip']='מערכת הקואורדינטות שאליה העותק מומר. כאשר היא שונה מזו של פרויקט זה, בהמשך באים שני שלבי מיקום. בפרויקט שכבר מיוחס גיאוגרפית, שני השלבים נפתחים כשהם מושלמים, מוכנים לקבלה או לשינוי.';
// {crs} is the name the map status strip shows for this project's coordinate system.
$ec_lang['lpn_convas_from']='נוכחי: {crs}';
$ec_lang['lpn_convas_epsg']='מערכת קואורדינטות EPSG';
$ec_lang['lpn_convas_epsg_tip']='בחרו מערכת קואורדינטות מרישום EPSG. WGS 84 (EPSG:4326), קו רוחב וקו אורך, היא הבחירה המוצעת. WGS 84 / Pseudo-Mercator (EPSG:3857), הנקראת בדרך כלל Web Mercator, נותנת x ו-y במטרים, ומרחקי המפה שלה גדולים ממרחקי הקרקע הרחק מקו המשווה. אורכי הצינורות מחושבים כמרחקי קרקע בשתי המערכות.';
$ec_lang['lpn_convas_unnamed']='ייחוס גיאוגרפי מקומי ללא שם';
$ec_lang['lpn_convas_unnamed_tip']='קואורדינטות מקומיות ביחידת האורך, עם מפת העולם מחוברת.';
$ec_lang['lpn_convas_none_tip']='קואורדינטות מקומיות ביחידת האורך, ללא מפת עולם לעת עתה.';
$ec_lang['lpn_convas_units_tip']='היחידות שאליהן העותק מומר.';
$ec_lang['lpn_convas_round']='עיגול ערכים שהומרו';
$ec_lang['lpn_convas_round_tip']='מעגל רק את המספרים שהמרה זו כותבת מחדש, לצעד הקרוב ביותר שתבחרו. ערכים שהיחידה שלהם אינה משתנה נשארים כפי שהם.';
$ec_lang['lpn_convas_round_none']='ללא עיגול';
$ec_lang['lpn_convas_round_flow']='דרישה וספיקה';
$ec_lang['lpn_convas_label_col']='סיומת';
$ec_lang['lpn_convas_label_tip']='טקסט המתווסף אחרי ערך זה בתוויות המפה של העותק, כגון \' mm\' או \' gpm\'. ממולא מראש מהיחידה שנבחרה למעלה; נקו אותו כדי שלא תהיה סיומת.';
$ec_lang['lpn_convas_oneway']='המרה בחזרה היא המרה שנייה, לא ביטול. מספר שהומר והומר בחזרה עשוי שלא לחזור בדיוק כפי שהוקלד.';
$ec_lang['lpn_convas_ok']='המרה';
// {crs} is the coordinate system's own name, or its code if this build does not know it (Tom,
// 2026-09-25: "What, specifically, is 'that coordinate system'?").
$ec_lang['lpn_convas_no_transform']='{crs} היא אחת ממעט מערכות הקואורדינטות המופיעות ברשימה בלי מידע הטלה שמיש, כך שלא ניתן להמיר אליה או ממנה. שום דבר לא הומר.';
// {name} is the new project's name.
$ec_lang['lpn_convas_done']='העותק שהומר הוא {name}. הפרויקט המקורי לא השתנה.';
$ec_lang['lpn_convas_cancelled']='שום דבר לא הומר. העותק נסגר, והפרויקט המקורי לא השתנה.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_convert_as_tip']='מעתיק פרויקט זה ללשונית חדשה וממיר את העותק למערכת הקואורדינטות וליחידות שתבחרו. כאשר מערכת הקואורדינטות משתנה, אשף מדריך אתכם דרך הגדלה או הקטנה בקירוב של המפה שמאחורי הרשת שלכם, ולאחר מכן שינוי קנה מידה וסיבוב מדויקים יותר של הרשת על המפה. פרויקט זה נשאר בדיוק כפי שהוא. כדי לתת ייחוס גיאוגרפי בלי להמיר דבר, השתמשו במקום זאת ב-מפה, מפת העולם, צירוף.';
// Task 696: a project that already knows where it is (lat/lon, an EPSG coordinate system, or an
// attached world map) opens the placement steps already answered. Tom's own sentence for this case
// from his 2026-09-16 edits, with the step 1 button added because the wizard opens at step 1.
$ec_lang['lpn_georef_answered']='פרויקט זה כבר בעל ייחוס גיאוגרפי, כך שהרשת כבר נמצאת על המפה ושום דבר לא הוזז. בדקו שהיא במקום הנכון, ולאחר מכן לחצו על כפתור הנח את המודל כאן ועל כפתור שמור מיקום זה.';
$ec_lang['lpn_georef_intro']='הצבת המודל נעשית בשני שלבים. שלב 1 הוא משוער: המודל נשאר קבוע על המסך בעוד שאתם מזיזים ומגדילים את המפה שמאחוריו, עד שהאתר נמצא מתחת למודל בקנה מידה בערך נכון. בשלב זה אין סיבוב. שלב 2 הוא מדויק: גרירה, שינוי גודל וסיבוב של המודל עצמו. הפרויקט מתחיל במפה של העולם כולו, ולכן מצאו תחילה את המיקום, ואז לחצו על הכפתור הנח את המודל כאן.';
$ec_lang['lpn_georef_adjust']='המודל מחובר כעת למפה, ולכן הוא זז יחד איתה. גררו את המודל כדי להזיז אותו, גררו פינה כדי לשנות את גודלו, או גררו את הידית העגולה שמעל המודל כדי לסובב אותו. או הזינו למטה את המרחק על הקרקע ואת זווית הסיבוב.';
$ec_lang['lpn_georef_step1']='שלב 1 מתוך 2 — מהיר';
$ec_lang['lpn_georef_step2']='שלב 2 מתוך 2 — מדויק';
$ec_lang['lpn_georef_step1_hint']='הפרויקט נשאר קבוע על המסך. הזיזו והגדילו את המפה שמתחתיו עד שהמפה מציגה בערך את המיקום הנכון בקנה מידה בערך נכון, ואז לחצו על הכפתור הנח את המודל כאן.';
$ec_lang['lpn_georef_detach']='הרימו אותו שוב';
$ec_lang['lpn_georef_size_prompt']='בערך מה רוחב הפרויקט ממזרח למערב?';
// ---- The icon-only toolbar (dev/toolbar-icons.md) ----
$ec_lang['lpn_tool_add_chain_tip']='שרשרת צמתים וצינורות: ציינו נקודה על המפה כדי להוסיף צומת, ואז ציינו כל נקודה הבאה כדי להוסיף צינור וצומת. ציינו צומת קיים כדי להמשיך ממנו. הקישו Escape כדי לסיים את השרשרת.';
// The Shape tool (Task 779). The word is Tom's: "we call it a 'Shape'".
$ec_lang['lpn_tool_add_shape']='צורה';
$ec_lang['lpn_tool_add_shape_tip']='שרטוט נקודה, פוליליין או מצולע על המפה. צורה היא הערת הסבר ואינה חלק מהרשת. ציינו כל נקודה, ואז ציינו שוב את הנקודה האחרונה, הקישו Enter או לחצו לחיצה ימנית כדי לסיים. ציינו שוב את הנקודה הראשונה כדי לסגור את הצורה למצולע.';
// Edited by TGH 2026-09-07; the Shift sentence rewritten 2026-09-08 on his ruling that Shift keeps
// the selection and toggles what the shape catches (it used to say "add").
$ec_lang['lpn_tool_area_tip']='בחירת שטח: חלון, לאסו או מצולע.';
$ec_lang['lpn_area_selected']='{n} נבחרו.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_area_none']='לא נמצא דבר באזור זה.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_vertices_tip']='הוספה והסרה של נקודות עיקול בצינור. ציינו נקודה על צינור כדי להוסיף נקודת עיקול, בחרו נקודת עיקול כדי להסיר אותה, וגררו נקודת עיקול כדי להזיז אותה. נקודת עיקול משנה את האורך האוטומטי, אך אינה מוסיפה או משנה הפסדים מקומיים.';
$ec_lang['lpn_tool_undo_tip']='היסטוריית ביטול באורך 20 פעולות';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_zoom_extent_tip']='התאמת הרשת כולה לחלון המפה. לתקריב לחלון ללא התאמה מוקדמת, לחצו W או לחצו על המשולש הקטן בפינת כפתור סרגל הכלים התאמה לתצוגה. ראו גם את פקדי התקריב בפינה הימנית העליונה של המפה.';
$ec_lang['lpn_tool_zoom_selection_tip']='התאמת המפה כך שהאלמנטים הנבחרים ימלאו את חלון המפה. בחרו קודם אלמנט אחד או יותר.';
$ec_lang['lpn_tool_zoom_window_tip']='ציינו פינות או גררו מלבן. לחצו שוב להתאמה לתצוגה.';
// Tom's wording, 2026-09-25.
// Tom's wording, 2026-09-25.
// Edited by TGH 2026-09-07
$ec_lang['lpn_find_menu_tip']='חיפוש והחלפה פשוטים או מורכבים';
// **"Toolbar"** (Tom renamed it from "Toolbar key" to "Toolbar" on 2026-09-30).
// The row is not a second toolbar and not a repeat of one -- it is the LEGEND for an icon-only
// strip, derived from toolbarIconIndex, and on a touch screen it is the only way to read the
// strip at all without a deliberate press-and-hold. The row earns its place.
$ec_lang['lpn_help_icons']='מקרא סרגל הכלים';
// ---- The right panel: Visibility ----
$ec_lang['lpn_pane_right_toggle']='נראות';
$ec_lang['lpn_color_legend_open_tip']='לחצו כדי לפתוח את הגדרות הצביעה ולשנות צבעים אלה.';
$ec_lang['lpn_color_node_field']='צביעת צמתים לפי';
$ec_lang['lpn_color_link_field']='צביעת קישורים לפי';
$ec_lang['lpn_color_ramp_sequential']='רציף';
$ec_lang['lpn_color_ramp_diverging']='מתפצל';
// The ramp picker (ROADMAP Tasks 427 and 429). The RAMPS themselves carry no names on screen --
// the picker is pictures -- so the only strings here are the family headings, the controls beside
// them, and the three ways a typed range limit can be refused.
$ec_lang['lpn_settings_color_classes']='מספר טווחים';
// "Data classification method", the trade's own term -- ArcGIS Pro's help page is titled
// "Data classification methods" and QGIS calls the act "Classify"; quantile, natural breaks
// (Jenks) and equal interval are all named there. "Range allocation" was our own coinage and
// appears in none of the reference tools. Tom, 2026-08-19: "Don't drop the 'method'. That's the
// point of this control." -- the dropdown holds METHODS, and the noun alone would name the result.
$ec_lang['lpn_color_mode']='הקצאת טווחים';
$ec_lang['lpn_color_ranges_note']='הגבולות שלמטה קבועים לאחר שנקבעו; הם אינם עוקבים אחר התוצאות כשהן משתנות. בחירת שיטת סיווג נתונים למעלה קובעת את הגבולות ממצב המערכת הנוכחי. אם תשנו ערך כלשהו ביד, השיטה למעלה תהפוך לידני.';
$ec_lang['lpn_color_criterion_note']='שיטה זו לוקחת את הגבולות שלה מתקן תכנון, כך שמספר הצבעים קבוע כל עוד שיטה זו נבחרה.';
$ec_lang['lpn_color_break_number']='גבול חייב להיות מספר. המפה לא השתנתה.';
$ec_lang['lpn_color_break_order']='כל גבול חייב להיות גדול מזה שלפניו. המפה לא השתנתה.';
$ec_lang['lpn_color_break_count']='חייב להיות גבול אחד פחות ממספר הצבעים. המפה לא השתנתה.';
$ec_lang['lpn_color_ramp_qualitative']='איכותני';
$ec_lang['lpn_color_ramp_rainbow']='קשת';
$ec_lang['lpn_color_ramp_rainbow_eg']='תואם ל-EPANET';
$ec_lang['lpn_color_example_material']='חומר';
$ec_lang['lpn_color_ramp_ylgnbu']='צהוב לכחול';
$ec_lang['lpn_color_ramp_rdylbu']='אדום לכחול, דרך צהוב';
$ec_lang['lpn_georef_drop']='הנח את המודל כאן';
$ec_lang['lpn_georef_finish']='שמור מיקום זה';
$ec_lang['lpn_georef_scale']='מרחק בשטח ליחידת שרטוט';
// Edited by TGH 2026-09-07
// R-219 (Tom, 2026-09-24, answering R-190): the sentence that replaces the retired "These are
// already lat/lon" button -- typing 1 here reaches the same result the button used to, for a file
// whose own numbers should be used unchanged.
$ec_lang['lpn_georef_scale_tip']='מחושב אוטומטית. ערכו כדי לשנות. הזינו 1 כדי להשתמש בקואורדינטות הקובץ ללא שינוי כמרחק על הקרקע, למשל בקובץ ללא מערכת קואורדינטות.';
$ec_lang['lpn_georef_rotation']='סיבוב נגד כיוון השעון (מעלות)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_rotation_tip']='סיבוב המודל כולו נגד כיוון השעון, ליישור למערכת הקואורדינטות החדשה.';
// Tom's own wording for these two, from his 2026-09-16 edits (dev/tom-coordinate-vocabulary-2026-09-16.md):
// the wizard now ends on whichever coordinate system File, Convert as chose, not always lat/lon.
$ec_lang['lpn_georef_confirm']='להציב את המודל במיקום הזה על המפה? אחר כך עדיין אפשר לגרור אלמנטים אחד אחד. ההמשך ממיר את כל הקואורדינטות בבת אחת. כדי לקבל בחזרה את הקואורדינטות הישנות, סגרו פרויקט זה בלי לשמור ופתחו את הפרויקט המקורי.';
$ec_lang['lpn_georef_done']='פרויקט זה נמצא כעת במערכת הקואורדינטות החדשה. אפשר להמשיך לגרור כל אלמנט שדורש התאמה נוספת.';
$ec_lang['lpn_georef_backdrop_unrotated']='תמונת הרקע הוזזה ושונה בגודלה יחד עם המודל, אך לא ניתן היה לסובב אותה. השתמשו ב-מפה, תמונת רקע, הזזה כדי ליישר אותה.';
$ec_lang['lpn_georef_empty']='לקובץ הזה אין רשת, כך שאין מה להניח.';
$ec_lang['lpn_georef_unavailable']='כלי המיקום לא נטען. טענו את העמוד מחדש ונסו שוב.';
// Switching projects while a model is being placed corrupted BOTH of them (Tom, 2026-09-08),
// so the strip refuses and says which two commands end the wizard.
$ec_lang['lpn_georef_tab_locked']='סיימו את ההמרה בכפתור "שמור מיקום זה", או לחצו ביטול, לפני שתעברו בין פרויקטים. המיקום חל רק על פרויקט זה.';
// Saving during the wizard writes a document whose coordinates are half moved, so Save takes the
// same refusal (Tom, 2026-09-08: *"Maybe the Save button should be disabled for consistency."*).
// Its own sentence rather than the one above: the two commands that end the wizard are the same,
// and "before you switch projects" is not true of a save.
$ec_lang['lpn_georef_save_locked']='סיימו את המיקום בעזרת הכפתור "שמרו מיקום זה", או לחצו על ביטול, לפני השמירה. הפרויקט עדיין נמצא בתהליך מיקום, כך שמה שמוצג על המסך אינו עדיין מה שייכתב לקובץ.';
$ec_lang['lpn_goto_menu']='עבור אל קו רוחב וקו אורך…';
// Edited by TGH 2026-09-07
// **TOM'S OWN TWO SENTENCES, 2026-09-08**, replacing a longer pair and an explanation he struck:
// *"The tip clarification is pointless IMO because nobody thinks that a single number is a
// lat/lon."* The parser accepts `38,122` and `38.122` as a pair on his ruling of the same day; the
// examples in lpn_goto_bad show all three shapes, which is where somebody whose last attempt failed
// is actually reading.
$ec_lang['lpn_goto_prompt']='קו רוחב וקו אורך, בסדר הזה';
$ec_lang['lpn_goto_bad']='זה אינו קו רוחב אחד וקו אורך אחד. נסו 38 -122, עם רווח ביניהם.';
$ec_lang['lpn_georef_goto']='עבור אל…';
$ec_lang['lpn_georef_twopt']='השתמשו בשתי נקודות ידועות';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_twopt_tip']='הציבו את המודל במדויק כשידועים קו הרוחב וקו האורך האמיתיים של שתי נקודות בשרטוט. ציינו אחת מהן, הזינו את קו הרוחב וקו האורך שלה, ואז עשו זאת גם עבור נקודה שנייה. המיקום, קנה המידה והסיבוב מחושבים משתי הנקודות האלה. לחצו שוב כדי לבטל, או הקישו Esc.';
$ec_lang['lpn_georef_twopt_pick1']='ציינו נקודה בשרטוט שאת קו הרוחב וקו האורך שלה אתם יודעים.';
$ec_lang['lpn_georef_twopt_pick2']='כעת ציינו נקודה ידועה שנייה, רחוקה ככל האפשר מהראשונה.';
$ec_lang['lpn_georef_twopt_same']='זו הנקודה שבחרתם ראשונה. בחרו נקודה אחרת.';
$ec_lang['lpn_georef_twopt_done']='המודל ממוקם כעת על שתי הנקודות שהוזנו. בדקו אותו, ואז לחצו על הכפתור שמור מיקום זה.';

// ---- The bottom pane (ROADMAP Task 434) ----
// One panel below the map, holding a tab for each thing that is read while the map is edited: the
// profile first, tables later. The toggle is on the toolbar because it is the strip a reader
// scans for "what else can this page show me".
$ec_lang['lpn_pane_toggle']='לוח תחתון';
$ec_lang['lpn_pane_toggle_tip']='הצגה או הסתרה של החלונית שמתחת למפה. היא מכילה טבלה לכל סוג אלמנט, וגרפים.';
$ec_lang['lpn_pane_resize']='גררו כדי להפוך את הלוח לגבוה או נמוך יותר';
$ec_lang['lpn_pane_tab_junctions']='צמתים';
$ec_lang['lpn_pane_tab_reservoirs']='מאגרים';
$ec_lang['lpn_pane_tab_tanks']='מכלים';
$ec_lang['lpn_pane_tab_pipes']='צינורות';
$ec_lang['lpn_pane_tab_pumps']='משאבות';
$ec_lang['lpn_pane_tab_valves']='שסתומים';
$ec_lang['lpn_pane_tab_tip']='עריכת אלמנטים כטבלה דמוית גיליון אלקטרוני. אי אפשר לערוך עמודות תוצאה. ראו עזרה, הערות לקיצורי מקלדת.';
$ec_lang['lpn_pane_popout']='פתיחה בתיבה';
$ec_lang['lpn_pane_none']='לרשת זו אין עדיין אף אחד מאלה.';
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
$ec_lang['lpn_pane_text_attached']='מצורף';
$ec_lang['lpn_pane_not_used']='לא בשימוש';
// What a filtered table says above its rows, so hidden rows always have a visible cause. {q} is the
// query line, {n} how many rows are showing and {all} how many the table holds unfiltered.
$ec_lang['lpn_pane_filter_note']='מסונן לפי {q}. מוצגים {n} מתוך {all}.';
$ec_lang['lpn_pane_filter_clear']='הצג הכול';
// Added to the filtered table's line (Task 738): rows edited since Filter in table was pressed stay
// in the table even when they no longer match, dimmed and marked, until it is pressed again. {n} is
// how many. Worded as a label and a count so no plural form is needed.
$ec_lang['lpn_pane_filter_stale']='שורות שאינן תואמות עוד: {n}.';
// Not lpn_pane_none: the network may be full of pipes and none of them match the filter, which is a
// different fact and the one the reader needs.
$ec_lang['lpn_pane_filter_none']='שום דבר בטבלה זו אינו תואם למסנן.';
// Selection only (Task 757): the Tables pane filtered to what is selected on the map. Parallel to
// lpn_pane_filter_note. The line names the Find filter too when both are on.
$ec_lang['lpn_pane_filter_sel_note']='הנבחרים בלבד. מוצגים {n} מתוך {all}.';
$ec_lang['lpn_pane_filter_sel_and']='מסונן לפי {q} ולפי הנבחרים בלבד. מוצגים {n} מתוך {all}.';
$ec_lang['lpn_pane_filter_sel_none']='אף אחד מהאלמנטים הנבחרים אינו בטבלה זו.';
$ec_lang['lpn_pane_sel_only']='הנבחרים בלבד';
$ec_lang['lpn_pane_sel_only_none']='לא נבחרו אלמנטים. בחרו תחילה אלמנטים על המפה.';
// Show scenarios (Tom, 2026-10-05): the table's cell menu switch that lists every asset once per
// scenario, with a Scenario column after ID.
$ec_lang['lpn_pane_scn_show']='הצגת תרחישים';
// Two switches on the cell menu while Show scenarios is on (Tom, 2026-10-07): keep only the rows whose
// scenario holds a value of its own in this table, and keep only the open scenario's rows.
$ec_lang['lpn_pane_scn_ov_only']='ערכים מותאמים בלבד';
$ec_lang['lpn_pane_scn_cur_only']='התרחיש הנוכחי בלבד';
$ec_lang['lpn_pane_inactive_show']='כולל טופולוגיה לא פעילה';
// The line above a table while either switch is on, beside the filter's own Show all. {filters} is one
// or both of the two switch names, joined by a comma; {n} the rows showing, {all} the rows without them.
$ec_lang['lpn_pane_scn_filter_note']='{filters}. מוצגים {n} מתוך {all}.';
// The cell menu's item that removes the selected cells' scenario overrides, so each reads what its
// scenario inherits (Tom, 2026-10-06). Greyed when no selected cell holds one.
$ec_lang['lpn_ovm_child_ask']='לנקות את הערכים המותאמים של התרחישים הצאצאים ({n} בסך הכל)?';
$ec_lang['lpn_ovm_child_tip']='תרחישים צאצאים מתאימים ערך זה ({n} בסך הכל). לחצו כדי לנקות את הערכים המותאמים שלהם.';
$ec_lang['lpn_ovm_dot_clear']='לחצו כדי לנקות אותו.';
$ec_lang['lpn_ovm_dot_set']='עובר בירושה. לחצו כדי להפוך אותו לערך מותאם בתרחיש הזה, עם הערך המוצג.';
$ec_lang['lpn_pane_clear_override']='ניקוי ערך מותאם';
// The tip on a table cell holding a value set in its row's scenario (Tom, 2026-10-06: "Demand alt.:
// Max day"). {category} is an lpn_alt_cat_* name; {alternative} is the alternative's name, which
// in Basic mode is its scenario's.
$ec_lang['lpn_pane_scn_alt_tip']='{category} חלו׳: {alternative}';
// The pin beside the ID in the first column. The ID itself was this control until 2026-09-19,
// underlined and turning link blue; the ID is an ordinary editable cell now and this is the way
// back to the map. It is the button's ONLY name, the button having no text, so it is both the tip
// and what a screen reader says, with the ID read after it.
$ec_lang['lpn_pane_goto_tip']='התקרבות ובחירה';
$ec_lang['lpn_goto_on_map']='הצגה במפה';
$ec_lang['lpn_pane_select_on_map']='בחירה במפה';
$ec_lang['lpn_pane_unselect_on_map']='ביטול בחירה במפה';
$ec_lang['lpn_pane_print']='הדפסת טבלה';
// Tom, 2026-10-06. Copy with headings puts the heading line, unit included, above the selected cells; plain
// Copy never does. The two Export rows download the whole table as shown.
$ec_lang['lpn_pane_copy_heads']='העתקה עם כותרות עמודות';
// Tom, 2026-10-07. File, Export to, ODS/XLSX/CSV file: a box asking which tables and which scenarios.
// {format} is ODS, XLSX or CSV, the file format's own name, never translated.
$ec_lang['lpn_export_table_title']='ייצוא ל-{format}';
$ec_lang['lpn_export_table_current']='נוכחית';
$ec_lang['lpn_export_table_all']='הכול';
$ec_lang['lpn_export_table_go']='ייצוא';
$ec_lang['lpn_export_table_scn_note']='תוצאות מיוצאות רק עבור התרחיש שחושב לאחרונה.';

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
$ec_lang['lpn_menu_project']='מים';
// THE ONE MENU-BAR ITEM WITH A TIP (Task 499.02). The other five are the words every application
// uses; this one is ours, and the tip says what a person gains by opening it. **The value is TOM'S
// OWN FINAL WORDING, 2026-08-24, and it is set verbatim** -- an earlier draft added "under the map"
// to his sentence, which was both an edit he did not make and factually wrong: the transport sits in
// the TOOLBAR, above the map. Do not qualify this sentence again. The rule it states is in
// dev/looped-network-calculator-scope.md: every command lives in the menu bar, the transport is the
// one exception, and it is exempt because it is a position in a run rather than a command.
$ec_lang['lpn_menu_project_tip']='כל מה שמיוחד למידול רשתות מים (פרט לפקדי ההפעלה של ההנפשה)';
$ec_lang['lpn_tables_menu']='טבלאות';
// Water > Morph (Task 781; Tom, 2026-10-14: *"I like the term 'Morph' (Transform) for this feature"*;
// first built as Change type, Tom, 2026-10-05: *"It would be nice to provide a tool under Water or Tables
// to Change node type for any asset, where if it has information that can't be ported to the new
// type, we alert and ask."*). The fly-out reuses lpn_tool_add_junction/_reservoir/_tank. The box it
// asks in lists one line per value lost: {id} is the asset's ID, {property} a field label the
// popup already uses, {value} the number or name with its unit, {scenario} a scenario's name.
// dev/asset-type.md.
$ec_lang['lpn_morph_menu']='שינוי סוג';
$ec_lang['lpn_morph_tip']='משנה את הצמתים הנבחרים לצמתי חיבור, מאגרים או מכלים, או את הקישורים הנבחרים לצינורות, משאבות או שסתומים. כל אחד שומר על המזהה שלו, על מקומו, על חיבוריו ועל כל ערך שיש גם לסוג החדש. בבסיס האלמנט עצמו משתנה, ואם ערך כלשהו עלול ללכת לאיבוד תתבקשו לאשר קודם. בכל תרחיש אחר הסוג החדש הוא ערך מותאם בתרחיש זה בלבד, והערכים שיש רק לסוג החדש מתחילים מהגדרות, אלמנטים, ערכי יצירה.';
$ec_lang['lpn_morph_ok']='שינוי';
// {ids} lists the selected assets of the other kind (nodes when a link type was chosen, and links
// when a node type was chosen), separated by commas.
$ec_lang['lpn_morph_other_kind']='אפשר לשנות צומת רק לסוג אחר של צומת, וקישור רק לסוג אחר של קישור. לא שונו: {ids}';
// The Properties row shown where a scenario morphs the asset (Task 781): the type it is in this
// scenario, beside the override marker.
$ec_lang['lpn_field_type_tip']='הסוג של האלמנט הזה בתרחיש הזה, כפי שנקבע בשינוי סוג. נקו את הערך המותאם כדי להשתמש בסוג של תרחיש האב.';
$ec_lang['lpn_change_type_lost']='הערכים האלה יאבדו:';
// The key to the lines under it (Tom, 2026-10-06: *"Provide a key for the loss report. 'ID: Lost entry'."*).
$ec_lang['lpn_change_type_key']='כל שורה: מזהה: המאפיין והערך שיאבדו';
$ec_lang['lpn_change_type_line']='{id}: {property} {value}';
$ec_lang['lpn_change_type_line_scenario']='{id}: {property} {value}, בתרחיש {scenario}';
$ec_lang['lpn_change_type_line_alternative']='{id}: {property} {value}, בחלופה {alternative}';
$ec_lang['lpn_change_type_more']='ועוד {n}.';
// Heads the lines a tank-to-reservoir or reservoir-to-tank change states rather than loses: the
// water surface is carried, so the new head or water depth is listed with its value.
$ec_lang['lpn_change_type_surface']='אלה שומרים על פני המים במקומם. עומד המאגר הוא רום המכל בתוספת עומק המים שלו, ועומק המים של המכל הוא עומד המאגר פחות רומו:';
$ec_lang['lpn_change_type_meaning']='הבקרות והכללים האלה בודקים צומת שמשתנה, ויקראו אותו אחרת: צומת חיבור נבדק לפי הלחץ שלו, ומכל או מאגר לפי מפלס המים שלו.';
// The link half (Tom, 2026-10-06: "Proceed."). Each heads a list of "ID: entry" lines.
$ec_lang['lpn_change_type_born']='הערכים האלה חדשים, ונקבעים כמו באלמנט שנשרטט זה עתה:';
$ec_lang['lpn_change_type_no_curve']='{id}: אין עקומת עומד למשאבה, ולכן המשאבה אינה מוסיפה עומד עד שתיבחר עקומה, וייצוא ל-.inp כותב אותה כצינור';
$ec_lang['lpn_change_type_becomes']='{id}: {property} {value}, בתרחיש {scenario}, הופך ל-{new}';
$ec_lang['lpn_change_type_customers']='רק צינור משרת לקוחות, ולכן הלקוחות האלה מחוברים במקום זאת לצומת המוצג בסוגריים, שבו הדרישה שלהם כבר מיושמת. הם נשארים במקום שבו שורטטו, והדרישה שלהם אינה משתנה:';
$ec_lang['lpn_change_type_setting']='הבקרות והכללים האלה קובעים או בודקים את ההגדרה של קישור שמשתנה. הגדרה היא גודל שונה בצינור, במשאבה ובשסתום, ולכן אלה יקראו אותה אחרת:';
$ec_lang['lpn_change_type_rules']='שורות הכללים האלה מציינות קישור לפי סוגו, ויציינו במקום זאת את סוגו החדש:';
$ec_lang['lpn_tables_menu_tip']='הצגה ועריכה של אלמנטים בטבלאות בחלונית התחתונה.';
// The Run row's own tip, NOT lpn_time_run_tip: this row exists partly to answer "where is my Run
// button?" for somebody whose project recalculates by itself, and that sentence is not true of the
// toolbar button, which is the one that goes away.
// Edited by TGH 2026-09-07
$ec_lang['lpn_run_menu_tip']='מריץ את הסימולציה. אין בכך צורך כשמסומן ”חשב מחדש אוטומטית” בהגדרות, חישוב, פותר. כשהסימון מבוטל, מופיע בסרגל הכלים כפתור חשב.';
// ---- automatic recalculation (Task 467) ----
// "Simulation" rather than "network" or "results": it is the word EPANET uses for working a network
// out over time, and this switch is about the run, not about the drawing.
$ec_lang['lpn_settings_auto_run']='חשב מחדש אוטומטית';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_auto_run_tip']='כבו אם החישוב מחדש איטי מדי. כל עוד הגדרה זו פועלת, הכפתור חשב מוסתר.';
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
$ec_lang['lpn_time_run_slow']='חישוב רשת זו ארך {secs} שנ׳, ו-”חשב מחדש אוטומטית” מסומן, ולכן היא מחושבת אחרי כל שינוי. כדי לעצור זאת ולהציג את הכפתור חשב, בטלו את הסימון של ”חשב מחדש אוטומטית” בהגדרות, חישוב, פותר.';
// Moved out of the suite-wide More menu, 2026-08-13 (Tom: "the walkthrough is a little
// incongruous... Should it go in the lpn menu instead?"). It should, for two reasons the More menu
// could not satisfy. The post is entirely about THIS calculator, so beside About/Install/Contact
// the plural read as "guides to the calculators" and overstated it; here it needs no qualifier.
// And every other menu-bar item acts on the project, while this one leaves the site -- unremarkable
// as a row inside Help, out of place as a sixth document verb.
$ec_lang['lpn_menu_help']='עזרה';
// PLURAL is literally true and is not aspirational (Tom, 2026-08-13): the single post contains
// three use-case walkthroughs of this calculator. So the row links straight to the post; no blog
// label page is needed to make the plural honest.
//
// The post is in English and the label does NOT say so (Tom, 2026-08-13): "I am inclined to take my
// chances with automatic browser translators and not flag it as English." Browser translation is
// good enough on a blog page, and a permanent "(in English)" cost more, constantly, than the
// occasional reader who meets it untranslated.
$ec_lang['lpn_help_screenshots']='גלריית צילומי מסך';
$ec_lang['lpn_help_walkthroughs']='מדריכים';
// Replaces "Clear project" (Task 211). Tom, 2026-08-04: that command was a vestige of the days when
// this page held ONE project -- with tabs, emptying a project is not a thing anyone needs, because
// starting a new tab and closing the old one is the same act in fewer ideas. What is genuinely still
// wanted is emptying the DRAWING while keeping the project: duplicate a project, delete its network,
// keep its settings and its background image.
$ec_lang['lpn_edit_delete_network']='מחק רשת';
$ec_lang['lpn_confirm_delete_network']='למחוק כל צומת, צינור ותווית טקסט בפרויקט זה? תמונת הרקע, שם הפרויקט וההגדרות שלכם יישמרו.';
// Find and replace (Tasks 420, 353 and 389). One panel does all three jobs: an exact ID lookup,
// which is what EPANET's Map Finder does; a condition on a value, which nothing else offers; and a
// write to everything the condition matched. **It is called by the standard name** -- Tom,
// 2026-08-24: "call it the standard 'Find and replace'. Do that under Edit. Very conventional,
// though deceptively understated for such a powerful thing, as always." The understatement is the
// point: a conventional name is what makes a powerful command findable by somebody who has never
// read a word about this page.
$ec_lang['lpn_find_menu']='חיפוש והחלפה';
// Copy and Paste properties (Task 782; Tom, 2026-10-12: a clipboard, no confirmation). Identity and
// placement are never pasted.
$ec_lang['lpn_copy_props_menu']='העתקת מאפיינים';
$ec_lang['lpn_copy_props_done']='הועתקו המאפיינים של {id}.';
$ec_lang['lpn_copy_props_no_overrides']='אין ערכים מותאמים להעתקה.';
$ec_lang['lpn_copy_props_done_ov']='הועתקו הערכים המותאמים של {id} בתרחיש זה.';
$ec_lang['lpn_paste_alt_created']='נוצרה חלופת {category} בשם {name} עבור תרחיש זה.';
$ec_lang['lpn_paste_props_menu']='הדבקת מאפיינים לבחירה';
$ec_lang['lpn_paste_props_off_none']='שום דבר לא הועתק. לחצו לחיצה ימנית או לחיצה ארוכה על אלמנט ובחרו העתקת מאפיינים.';
$ec_lang['lpn_paste_props_off_select']='בחרו את האלמנטים שאליהם מדביקים, ואז בחרו הדבקת מאפיינים לבחירה.';
$ec_lang['lpn_paste_props_off_kind']='אף אלמנט שנבחר אינו יכול לקבל את המאפיינים שהועתקו.';
$ec_lang['lpn_tsb_menu']='גרף סדרת זמן';
// The map's right-click (and long press) menu on a Text and on a dragged label (2026-10-14). Edit text
// opens the in-place editor; Reset position sends a dragged label or an attached Text home.
$ec_lang['lpn_ctx_edit_text']='עריכת טקסט';
$ec_lang['lpn_ctx_reset_position']='איפוס מיקום';
$ec_lang['lpn_ctx_reset_position_off_tip']='אפשר לאפס רק תווית או טקסט מוצמד שנגררו ממקומם.';
$ec_lang['lpn_tsb_off_tip']='דורש תוצאות לתקופה ממושכת. הגדירו משך ריצה כולל בהגדרות, חישוב, זמן, וחשבו.';
$ec_lang['lpn_tsb_close']='סגירת הגרף';
$ec_lang['lpn_tsb_resize']='גררו לשינוי הגודל';
$ec_lang['lpn_tsb_quantity']='הכמות לגרף';
$ec_lang['lpn_tsb_max']='סגרו גרף לפני שפותחים אחר. עד {n} נשארים פתוחים.';
$ec_lang['lpn_paste_done_one']='הודבקו המאפיינים של {id} אל {to}. ערכים ששונו: {n}.';
$ec_lang['lpn_paste_done_many']='הודבקו המאפיינים של {id} אל {m} אלמנטים. ערכים ששונו: {n}.';
$ec_lang['lpn_paste_skip_breakdown']='לא הודבקו: {n} (הדרישה היא רשימת קטגוריות).';
$ec_lang['lpn_paste_skip_valve']='לא הודבקו: {n} (סוגי השסתומים שונים).';
$ec_lang['lpn_find_title']='חיפוש והחלפה';
$ec_lang['lpn_find_scope']='מה לחפש';
$ec_lang['lpn_find_scope_all']='הכול';
$ec_lang['lpn_find_scope_source']='מקור';
$ec_lang['lpn_find_source_no_chemical']='לא עוקבים אחר חומר כימי, ולכן לאף צומת אין מקור.';
$ec_lang['lpn_find_property']='מאפיין';
$ec_lang['lpn_find_condition']='תנאי';
$ec_lang['lpn_find_value']='ערך';
$ec_lang['lpn_find_btn']='חפש';
// THE TABLE FILTER (Task 597). {q} is the query line as the reader wrote it, {n} and {all} are
// whole numbers. Tom, 2026-09-06: "Maybe Find could have next to the Find button a Filter in tables
// button ... with a selector for which table." Task 708, 2026-09-23: the button sits on the
// same line as Find. R-197 (2026-09-25), after the selector was cut and Tom reported "We lost the
// selector now": "I think what is simplest and closest to what we have is a simple 'Filter in
// table' button ... I think it implies that we filter all tables insofar as we can if 'Everything'
// is selected." One button, no selector; which table(s) it fills follows the scope in
// buildFilterRow()/applyTableFilter(), never a control of its own.
$ec_lang['lpn_find_filter_btn']='סינון בטבלה הנוכחית';
$ec_lang['lpn_find_filter_tip']='הצג רק את השורות התואמות ל"מה לחפש" שלמעלה, בכל טבלה שנחפשה.';
// The multi-table receipt, printed when "Everything" (or a typed compound query) filters more than
// one table at once: one {table}: {n} of {all} row per table the query could be asked of, joined
// into {rows} of the summary line below. Every number is a count already shown on the table's own
// banner; this line only says which tables got one.
$ec_lang['lpn_find_filter_row']='{table}: {n} מתוך {all}';
$ec_lang['lpn_find_filter_summary']='סונן לפי {q}. {rows}.';
// The one case a typed query can reach with no table left to fill: every property it names is one
// no table on this page carries (Everything.Connectivity, filtering junctions and reservoirs and
// tanks, does not reach this line; it is here for a future property that names nothing at all).
$ec_lang['lpn_find_filter_none']='שאילתה זו אינה חלה על אף טבלה.';
// The conditions read as the middle of a sentence: "ID contains 12", "Pressure below 20".
// Keep them lowercase, so the three pull-downs read left to right, and keep them COPULA-FREE
// (Task 438 Wave 0): a finite verb has to agree with the property noun chosen in the select above
// it, and no one fixed fragment can agree with Diameter, Elevation and Status at once.
// **THE COMPARISON WORDS ARE EPANET'S** (Tom, 2026-09-06: "EPANET uses Below, Equal to, and Above
// for filter comparisons. I like this."). They were "greater than" and "less than" until the table
// filter shipped (Task 597), and one vocabulary across the two boxes is the whole point: a filter
// and a search that teach different words for one idea are two things to learn. The old spellings
// are still ACCEPTED by the query parser, so a line written down before the change still reads.
$ec_lang['lpn_find_op_contains']='מכיל';
$ec_lang['lpn_find_op_equals']='שווה ל';
$ec_lang['lpn_find_op_gt']='גדול מ';
$ec_lang['lpn_find_op_lt']='קטן מ';
// A condition that takes no value: it asks whether the asset states this property at all.
$ec_lang['lpn_find_op_empty']='ריק';
// {n} is a whole number.
$ec_lang['lpn_find_count']='{n} נמצאו. לחצו על אחד כדי לעבור אליו.';
$ec_lang['lpn_find_shift_hint']='Shift+לחיצה כדי להחליף: הוספה אם אינו בבחירה, הסרה אם כבר נמצא בבחירה.';
$ec_lang['lpn_find_none']='שום דבר לא תאם.';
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
$ec_lang['lpn_find_op_top']='{n} הגבוהים ביותר';
$ec_lang['lpn_find_op_bottom']='{n} הנמוכים ביותר';
// EPANET's Map Finder calls this "Adjacent Links". Said plainly here: the pipes, pumps and valves
// that meet at the node you found.
$ec_lang['lpn_find_no_value']='הזינו מה לחפש.';
// Task 540: the disconnected-node report. "Disconnected" is three different faults and each is
// said as a CONDITION on one property, so the report is the Find panel with a different condition
// rather than a second tool. Each op completes the sentence "Junction.Connection ___".
$ec_lang['lpn_find_prop_connection']='קישוריות';
$ec_lang['lpn_find_prop_demand_desc']='תיאור קטגוריית הדרישה';
// **ALL FOUR ARE TOM'S OWN WORDS, 2026-08-26**, and so is the ORDER. His frame: *"I see two
// points, sources and this node. And I see either no connection (missing link) or no open
// connection."* Two points x two kinds of break, plus his original local question, is this menu.
// They NEST -- each row is the one above plus one more way to be cut off -- which is what a
// searcher wants: pick how wide to cast. Earlier wordings ("is cut off for any reason", "is
// behind closed links", "reaches no source") presented four mutually exclusive cases he did not
// recognise, and "is behind closed links" never said behind them RELATIVE TO WHAT. Do not restore.
$ec_lang['lpn_find_op_conn_unlinked']='אין קישורים בצומת';
$ec_lang['lpn_find_op_conn_noopen']='אין קישורים פתוחים בצומת';
$ec_lang['lpn_find_op_conn_nolinksource']='אין מסלול קישורים למקור';
$ec_lang['lpn_find_op_conn_noopensource']='אין מסלול פתוח למקור';
// A result row prints the NARROWEST condition true of that node beside its id, because "no links"
// says more than "no open path to a source" and both are true of the same node. It prints the
// SAME four keys above with the first letter capitalized in code (findConnLabel()), not a second
// capitalized copy of each (Task 699, Tom 2026-09-30: "do the Find redesign").
// "None" is the good news a report is run for, so it is said out loud rather than left as a blank
// box.
$ec_lang['lpn_find_conn_none']='כל צומת מחובר.';
$ec_lang['lpn_find_conn_no_fixed']='לרשת זו אין מאגר או מכל, כך שאין מקור להגיע אליו. ניתן לחפש רק אין קישורים בצומת ואין קישורים פתוחים בצומת.';
// Task 540: the query written as one line, above the Find button -- and typed into. The controls
// write it and it writes the controls, so it teaches the shape of a search by being operated from
// either end.
$ec_lang['lpn_find_query_tip']='החיפוש הנתון כשאילתת טקסט. שינוי השאילתה מעדכן את הבקרות שלמעלה.';
$ec_lang['lpn_find_query_label']='שאילתה';
// Tom's own line, 2026-08-26, and "expandable" is his word: it says the grammar will grow.
$ec_lang['lpn_find_query_hint']='שלבו תנאים באמצעות וגם, או ו-()';
// The two joining words. They are TRANSLATED, like every other word in the query line -- but the
// English spellings are accepted in every language as well, so a query pasted from a colleague or
// from our documentation still runs.
$ec_lang['lpn_find_q_and']='וגם';
$ec_lang['lpn_find_q_or']='או';
// When the typed query says more than three pull-downs can say, the pull-downs LEAVE rather than
// stand there describing a search that is not the one about to run.
$ec_lang['lpn_find_q_aside']='הבקרות אינן יכולות לבטא את השאילתה שלמטה, ולכן הן מוסתרות.';
$ec_lang['lpn_find_q_restore']='השתמשו בבקרות במקום';
$ec_lang['lpn_replace_q_bad']='לא ניתן להבין שאילתה זו, ולכן שום דבר לא ישתנה. תקנו אותה למעלה תחילה.';
// The parse errors. Each says what could not be understood and where, and NONE of them is followed
// by a search: a query that cannot be read searches nothing.
// {n} is a whole number; {w} is the word the reader typed; {list} is a comma-separated list of the
// words that would have worked.
$ec_lang['lpn_find_q_err_pos']='(בתו {n})';
$ec_lang['lpn_find_q_err_empty']='השאילתה ריקה, ולכן שום דבר לא יחופש.';
$ec_lang['lpn_find_q_err_scope']='אין דבר בשם {w} לחפש בו. נסו אחד מאלה: {list}';
$ec_lang['lpn_find_q_err_dot']='שימו נקודה בין מה שמחפשים לבין המאפיין שלו, כגון Junction.ID';
$ec_lang['lpn_find_q_err_prop']='לא מאפיין של {scope}: {w}. נסו אחד מאלה: {list}';
$ec_lang['lpn_find_q_err_op']='לא תנאי עבור {prop}: {w}. נסו אחד מאלה: {list}';
$ec_lang['lpn_find_q_err_value']='תנאי זה דורש ערך אחריו: {op}';
$ec_lang['lpn_find_q_err_quote']='שימו מירכאות סביב ערך טקסט: {w} אינו מספר.';
$ec_lang['lpn_find_q_err_quote_end']='לטקסט המצוטט הזה אין מירכאות סוגרות.';
$ec_lang['lpn_find_q_err_close']='הסוגריים ( נפתחו ולא נסגרו מעולם.';
$ec_lang['lpn_find_q_err_open']='הסוגריים ) האלה לא סוגרים כלום.';
$ec_lang['lpn_find_q_err_end']='לא היה צפוי דבר אחרי זה. חברו שני חיפושים עם {and} או {or}.';
// Replace (Task 389): the same search, plus a write. It sits inside the Find panel, so the heading
// says what the section does to the list above it rather than naming a second tool. "Assets" is the
// word this page already uses for its nodes and pipes.
$ec_lang['lpn_replace_title']='שינוי מה שנמצא';
$ec_lang['lpn_replace_prop']='מאפיין לשינוי';
$ec_lang['lpn_replace_value']='ערך חדש';
$ec_lang['lpn_replace_source']='מקור הערך החדש';
$ec_lang['lpn_replace_asked']='התבקשו רומים עבור צמתים ({n}). התוצאות יוצגו עם קבלתן.';
$ec_lang['lpn_replace_btn']='החלף';
// The count IS the confirmation: a bulk write reaches assets spread over a map the user is not
// looking at, so it is shown, and answered, before anything is written. {n} is a whole number.
$ec_lang['lpn_replace_preview']='לשנות אלמנטים ({n})?';
$ec_lang['lpn_replace_apply']='שנה אותם';
$ec_lang['lpn_replace_done']='אלמנטים ששונו: {n}. ניתן לבטל זאת בפעולה אחת.';
$ec_lang['lpn_replace_none']='שום דבר לא ישתנה.';
$ec_lang['lpn_replace_no_value']='הזינו את הערך החדש.';
$ec_lang['lpn_replace_scope']='בחרו למעלה סוג אלמנט אחד. החלפה משנה ערכים בסוג הזה בלבד.';
// ---- the profile view (ROADMAP Task 409) ------------------------------------------------------
// A drawing of the ground and the hydraulic grade line along one chosen route through the network.
// {u} is a unit name, {n} a count and {len} a length; they are substituted, not concatenated, so a
// language that puts the unit somewhere else can.
$ec_lang['lpn_profile_menu']='פרופיל';
$ec_lang['lpn_graphs_menu']='גרפים';
// **THE SYNONYMS ARE IN dev/plain-sentences.md, THE CHANNEL MEANT FOR THEM.** They
// shipped as `lpn_profile_tip_syn` / `lpn_profile_title_syn` -- ordinary $ec_lang keys with no call
// site, which nothing rendered and which a sprint would have translated into 26 languages for
// nobody to read. Sprint 459's Wave 0 found them; Tom ruled the move on 2026-08-24 ("these _syns
// are really needed. Are they simply keyed wrong? I guess 1. My mistake."), which is the written
// permission a plain sentence requires. Same text, correct channel.
$ec_lang['lpn_profile_title']='פרופיל לאורך מסלול';
// Task 433 -- the path chooser. The gesture is Google Directions': click the start node, move over
// the map to see the path, click to add a stop, double-click to finish.
$ec_lang['lpn_profile_draw_start']='בחרו את הצומת שבו המסלול מתחיל.';
$ec_lang['lpn_profile_draw_more']='הזיזו את המצביע מעל המפה כדי לראות את המסלול. בחרו צומת כדי להוסיף אותו. לחצו פעמיים כדי לסיים. Esc מבטל.';
$ec_lang['lpn_profile_draw_blocked']='אין מסלול מ-{a} אל {b}. בחרו צומת התחלה או צומת סיום אחר.';
$ec_lang['lpn_profile_tap_start']='בחרו את הצומת שבו המסלול מתחיל.';
$ec_lang['lpn_profile_tap_more']='בחרו צומת כדי לראות את המסלול. לחצו והחזיקו כדי להוסיף אותו. הקישו פעמיים כדי לסיים. לחצו שוב על פרופיל כדי לבטל.';
$ec_lang['lpn_profile_say_idle']='לחצו שוב על פרופיל כדי לבחור מסלול חדש על המפה.';
$ec_lang['lpn_profile_none']='אין עדיין מסלול. לחצו שוב על פרופיל כדי לבחור אחד על המפה.';
$ec_lang['lpn_profile_choose']='בחרו צומת התחלה וצומת סיום.';
$ec_lang['lpn_profile_no_path']='שני צמתים אלה אינם מחוברים על ידי אף מסלול.';
$ec_lang['lpn_profile_no_solve']='אין עדיין תוצאות, כך שרק קו הקרקע מצויר.';
$ec_lang['lpn_profile_summary']='צמתים: {n}, אורך: {len} {u}';
$ec_lang['lpn_profile_axis_station']='מרחק לאורך המסלול ({u})';
$ec_lang['lpn_profile_axis_elev']='רום ועומד ({u})';
$ec_lang['lpn_profile_ground']='פני הקרקע';
$ec_lang['lpn_profile_hgl']='קו העומד ההידראולי';
// ---- Task 509: the two operations the control column took with it ----------------------------
// Task 506 removed the From/To pull-downs and the waypoint chips, and with them the only way to
// change ONE end of a path or take ONE node off it. They come back in an overlay box over the map,
// reached by this button, so the panel stays one line and the map keeps its full width. The four
// keys above (`_from`, `_to`, `_through`, `_clear`) are the box's own labels again.
$ec_lang['lpn_profile_edit']='עריכה';
$ec_lang['lpn_profile_edit_tip']='שנו קצה אחד של המסלול, או הסירו ממנו צומת אחד, בלי לצייר את כל המסלול מחדש.';
// **A POINTER/TOUCH PAIR, and the suffix is the VERB each one uses.** `_click` was `_say` until
// Tom read it (2026-08-27: *"What is '_say' supposed to mean? Don't you mean '_click'?"*). He is
// right: its twin is `_tap`, so the only thing the two names can honestly differ by is the word
// inside them, and `_say` named nothing at all.
$ec_lang['lpn_profile_edit_click']='גררו כל נקודה במסלול כדי להזיז אותה. בחרו נקודה שהוספתם כדי להסיר אותה.';
$ec_lang['lpn_profile_edit_tap']='גררו כל נקודה במסלול כדי להזיז אותה. בחרו נקודה שהוספתם כדי להסיר אותה.';
$ec_lang['lpn_profile_edit_nowhere']='נקודה במסלול חייבת להיות צומת. המסלול לא השתנה.';
// ---- Task 510: paths kept in the project, by name ---------------------------------------------
// A client report carries the same three or four profiles every time, so a path is worth keeping.
// {n} is a count, {name} a name the user typed and {ids} a list of node names; all substituted.
$ec_lang['lpn_profile_saved']='מסלולים שמורים';
$ec_lang['lpn_profile_new']='מסלול שמור חדש…';
$ec_lang['lpn_profile_new_name']='מסלול {n}';
$ec_lang['lpn_profile_rename']='שינוי שם מסלול…';
$ec_lang['lpn_profile_delete']='מחיקת מסלול';
$ec_lang['lpn_profile_open']='פתיחת קובץ פרופיל של EPANET…';
$ec_lang['lpn_profile_file_done']='הפרופיל נקרא מהקובץ: {used} מתוך {total} צמתים נמצאו ברשת זו.';
$ec_lang['lpn_profile_file_missing']='מופיעים בקובץ אך לא ברשת זו: {ids}.';
$ec_lang['lpn_profile_file_short']='הקובץ מציין פחות משני צמתים ברשת זו, ולכן אין פרופיל לשרטוט.';
$ec_lang['lpn_profile_prompt_name']='שם למסלול זה';
$ec_lang['lpn_profile_delete_confirm']='למחוק את המסלול השמור {name}? השרטוט עצמו לא משתנה.';
$ec_lang['lpn_profile_none_saved']='אין עדיין מסלולים שמורים';
$ec_lang['lpn_profile_missing']='המסלול השמור {name} משתמש בצמתים שאינם בפרויקט זה: {ids}';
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
$ec_lang['lpn_ts_menu']='סדרת זמן';
$ec_lang['lpn_ts_tip']='מציג בגרף את התוצאות של אלמנט אחד או יותר לאורך סימולציה על פני תקופת זמן.';
$ec_lang['lpn_ts_title']='ערכים כנגד הזמן';
$ec_lang['lpn_ts_group_nodes']='צמתים';
$ec_lang['lpn_ts_group_links']='קישורים';
$ec_lang['lpn_pgraph_none']='לאלמנט זה אין תוצאות בהרצה הנוכחית.';
// The Properties graph's own selector entry for a source share (Tom, 2026-09-30: "In selector, use
// 'Source share from {trace node}'"). Distinct from the shared lpn_result_source_share, which still
// labels the bare quantity everywhere else -- the Tables column, Find's property list, the Labels
// popover and the colour legend -- where naming the trace node in every heading would be clutter.
$ec_lang['lpn_pgraph_source_share_from']='חלק המקור מ-{node}';
$ec_lang['lpn_result_pump_head_tip']='העומד שהמשאבה מוסיפה מהיניקה אל הסנקה, מוצג כמספר חיובי. הפותר וקובצי EPANET נושאים אותו כאובדן לחץ שלילי.';
// The Full report puts every node and link in one table, where a node's Head column already sits, so a
// pump's column there says whose head it is. Elsewhere the pump's own row or tab says so, and lpn_result_pump_head is enough.
$ec_lang['lpn_report_pump_head']='עומד המשאבה';
$ec_lang['lpn_ts_add']='הוספת הנבחרים';
// Said out loud rather than ignored: a button that does nothing cannot be told from a broken one.
$ec_lang['lpn_ts_add_none']='לא נמצא דבר להוספה.';
$ec_lang['lpn_ts_clear']='הסרת הכול';
$ec_lang['lpn_ts_chip_tip']='הסרת {id} מהגרף';
$ec_lang['lpn_ts_none']='אין עדיין מה להציג בגרף. בחרו אלמנטים על המפה ולחצו על הוספת הנבחרים.';
// The run belongs to EPANET alone, so this is also what a page whose engine is unreachable lands
// on; the status bar says why in that case, and lpn_time_no_period covers the project that has set
// no run time at all.
$ec_lang['lpn_ts_no_frames']='אין עדיין תוצאות על פני תקופת זמן. לחצו על חשב כדי להריץ את הסימולציה.';
$ec_lang['lpn_ts_summary']='אלמנטים: {n}, זמני דיווח: {steps}';
$ec_lang['lpn_ts_axis_time']='זמן שחלף';
// EPANET's Frequency Plot (Task 600): one value over every junction or every pipe, at the time the
// map shows, against the percent of them less than it. "Percent less than" is EPANET's own axis
// title. {n} and {total} are counts, {time} an elapsed time; all substituted, never concatenated.
// The Junctions/Pipes choice reuses lpn_pane_tab_junctions and lpn_pane_tab_pipes.
$ec_lang['lpn_freq_menu']='תדירות';
$ec_lang['lpn_freq_tip']='התפלגות שכיחות של מאפיין';
$ec_lang['lpn_freq_title']='התפלגות ערכים';
$ec_lang['lpn_freq_none']='אין עדיין תוצאות עבור ערך זה, ולכן אין מה להציג בגרף.';
$ec_lang['lpn_freq_summary']='מוצגים בגרף: {n} מתוך {total}';
$ec_lang['lpn_freq_summary_time']='מוצגים בגרף: {n} מתוך {total}, בזמן {time}';
$ec_lang['lpn_freq_axis_percent']='אחוז נמוך מ';
// EPANET's Contour Plot (Task 600), drawn as a layer under the map rather than in a window of its
// own, from the pipes outward. {n} and {p} are counts, {k} and {i} numbers, {u} a unit symbol, {m} a
// distance in metres; all substituted. lpn_contour_buffer_unit follows the Buffer number box.
// lpn_contour_consent_1..4 are the terrain question's four paragraphs, reworded for what the contour
// plot sends: tile numbers for the network's area, not each node's latitude and longitude.
$ec_lang['lpn_contour_menu']='קווי מתאר';
$ec_lang['lpn_contour_tip']='מציג על המפה תרשים קווי מתאר: צבעי הצמתים מתפשטים לאורך הצינורות ולצדם, עם קווי מתאר מתויגים. פותח תיבה לכוונון התרשים או לכיבויו.';
$ec_lang['lpn_contour_plot']='קווי מתאר: תרשים';
$ec_lang['lpn_contour_show']='הצגת התרשים';
$ec_lang['lpn_contour_fill']='מילוי';
$ec_lang['lpn_contour_fill_tip']='חלק מערבב את הצבעים ממחלקה אחת לבאה אחריה. פסים צובע כל מחלקה של מקרא הצבעים בצבע אחיד.';
$ec_lang['lpn_contour_fill_smooth']='חלק';
$ec_lang['lpn_contour_fill_bands']='פסים';
$ec_lang['lpn_contour_opacity']='אטימות המילוי';
$ec_lang['lpn_contour_lines']='קווי מתאר';
$ec_lang['lpn_contour_interval']='מרווח';
$ec_lang['lpn_contour_buffer']='חיץ (× אורך צינור חציוני)';
$ec_lang['lpn_contour_buffer_unit']='× אורך הצינור החציוני';
$ec_lang['lpn_contour_buffer_tip']='עד כמה הצבע מגיע מכל צינור, כמכפלה של אורך הצינור החציוני. הוא דוהה בחלקו החיצוני.';
$ec_lang['lpn_contour_few']='אין מספיק צמתים לשרטוט קווי מתאר.';
$ec_lang['lpn_contour_support']='תרשים קווי מתאר: {n} צמתים, באינטרפולציה לאורך {p} צינורות ועד פי {k} מאורך הצינור החציוני לצדם. אין צבע מעבר למשאבות, לשסתומים או לקישורים סגורים.';
$ec_lang['lpn_contour_support_lines']='קווי מתאר כל {i} {u}.';
$ec_lang['lpn_contour_too_many']='יותר מדי קווי מתאר במרווח זה; הרחיבו אותו כדי לשרטט אותם.';
$ec_lang['lpn_contour_dem']='הקרקע שבין הצמתים מ-Mapbox DEM';
$ec_lang['lpn_contour_dem_tip']='בין הצמתים הלחץ הופך לעומד המוכנס באינטרפולציה פחות גובה הקרקע מ-Mapbox DEM, ולכן הוא יכול לרדת מתחת ללחץ הצומת הנמוך ביותר על גבעה שאין בה צומת של הרשת. התייחסו לקרקע כמפת קווי מתאר, לא כסקר.';
$ec_lang['lpn_contour_support_dem']='בין הצמתים הלחץ הוא העומד המוכנס באינטרפולציה פחות רום הקרקע מ-Mapbox DEM, בדגימה כל {m} מ׳ בקירוב.';
$ec_lang['lpn_contour_dem_failed']='לא ניתן היה לקרוא את הקרקע מ-Mapbox DEM, ולכן הלחץ מוכנס באינטרפולציה בין הצמתים בלבד.';
$ec_lang['lpn_contour_consent_1']='שרטוט לחץ מעל הקרקע שולח את האזור שהרשת שלכם מכסה, כמספרי אריחי מפה של Mapbox, אל api.mapbox.com, כדי לקרוא שם את גובה הקרקע.';
$ec_lang['lpn_contour_consent_2']='זו שאלה שונה מתמונות המפה שמאחורי הפרויקט שלכם. התמונות רק אומרות היכן אתם מסתכלים. האריחים האלה אומרים היכן הרשת שלכם. Mapbox יקבל את מספרי האריחים האלה ואת כתובת ה-IP שלכם. איננו שולחים דבר מלבד זה: לא שם, לא צינורות, לא פרויקט. איננו שומרים על כך שום רישום, ושום דבר אינו נשמר במכשיר זה מלבד תשובתכם לשאלה זו.';
$ec_lang['lpn_contour_consent_3']='האם מותר לנו לשלוח ל-Mapbox את מספרי האריחים של אזור הרשת שלכם?';
$ec_lang['lpn_contour_consent_4']='אם תענו לא, כל שאר הדברים בעמוד זה ימשיכו לפעול בדיוק כפי שהם פועלים כעת, ותרשים קווי המתאר ישורטט בין הצמתים בלבד. אנו זוכרים כן כדי שלא נצטרך לשאול שוב. לא אינו נשמר כלל.';
// EPANET's System Flow plot (Task 600). "System flow" is its Graph Selection name, "System flow
// balance" its window title, "Produced" and "Consumed" its series. The definition is its own code
// (Fgraph.pas GetSysFlow): junction and reservoir demands only, split by sign; tanks in neither.
// The axis reuses lpn_result_flow and lpn_ts_axis_time.
$ec_lang['lpn_sysflow_menu']='מאזן ספיקה';
$ec_lang['lpn_sysflow_tip']='מציג בגרף את סך הספיקה שהופקה ואת סך הספיקה שנצרכה כנגד הזמן, לאורך סימולציה על פני תקופת זמן. מכלים אינם בשום סך, ולכן במקום ששני הקווים מתפצלים, המכלים מתמלאים או מתרוקנים.';
$ec_lang['lpn_sysflow_title']='מאזן ספיקות';
$ec_lang['lpn_sysflow_produced']='הופקה';
$ec_lang['lpn_sysflow_produced_tip']='סך הספיקה הנכנסת לרשת ממאגרים ומדרישות שליליות.';
$ec_lang['lpn_sysflow_consumed']='נצרכה';
$ec_lang['lpn_sysflow_consumed_tip']='סך כל הדרישות החיוביות: מים הנמשכים מהרשת בצמתים, וכל ספיקה אל מאגר.';
$ec_lang['lpn_view_units']='יחידות';
// Offered only when more than one file has unsaved changes, which is the only time it beats Save.
$ec_lang['lpn_file_saveall']='שמור הכול';
// {n} is a whole number. Assigned at creation as a real, renameable name -- and it is the LOWEST
// number not currently in use, so closing Project 2 makes the next new project Project 2 again. A
// counter that only ever went up would reach "Project 47" in an afternoon and read as a fault.
$ec_lang['lpn_project_numbered']='פרויקט{n}';
$ec_lang['lpn_project_copy_suffix']='(עותק)';
$ec_lang['lpn_project_rename']='שנה שם';
// The File menu. "New" is the same act as the + tab, deliberately: one function, two doors.
$ec_lang['lpn_file_new']='פרויקט חדש…';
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
$ec_lang['lpn_new_coordsys']='מערכת קואורדינטות';
$ec_lang['lpn_new_coordsys_tip']='בחרו את מערכת הקואורדינטות של הרשת. הדרך היחידה לשנות בחירה זו היא באמצעות "קובץ, המרה בשם…" לפרויקט חדש, וההמרה משוערת.';
// **DELETED 2026-09-25: lpn_new_coordsys_geo / lpn_new_coordsys_geo_tip.** Don't expose the word
// "projection" (dev/session-handoff.md RULINGS); once reworded, both were the identical string
// lpn_convas_epsg / lpn_convas_epsg_tip already carries, so the radio reuses those keys rather than
// keeping a second copy that could drift from Convert as's own wording of the same thing.
$ec_lang['lpn_new_coordsys_local']='מקומית, סכמטית, או מותאמת אישית';
$ec_lang['lpn_new_coordsys_local_tip']='ללא ייחוס גיאוגרפי. צרפו תמונת רקע משלכם, או ללא תמונה כלל.';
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
$ec_lang['lpn_crs_view']='סינון לפי תצוגת המפה';
$ec_lang['lpn_crs_view_tip']='מציע רק את מערכות הקואורדינטות המכסות את המקום שהמפה מציגה. בטלו את הסימון כדי לקרוא את הרשימה המלאה.';
$ec_lang['lpn_crs_place']='חיפוש שם מקום';
$ec_lang['lpn_crs_place_tip']='החיפושים נשלחים לשירות שמות המקומות של OpenStreetMap, והסכמה מתבקשת בפעם הראשונה. פרויקט גיאוגרפי חדש מתחיל גם הוא במקום שנמצא כאן.';
$ec_lang['lpn_crs_search']='חיפוש';
$ec_lang['lpn_crs_name']='סינון לפי שם מערכת קואורדינטות';
$ec_lang['lpn_crs_name_tip']='טקסט המסנן את הרשימה: מוצגות רק מערכות הקואורדינטות ששמן או קוד ה-EPSG שלהן מכילים אותו.';
$ec_lang['lpn_crs_list_tip']='מערכות הקואורדינטות שעוברות את המסננים שלמעלה. בחרו אחת ואז לחצו על אישור.';
// Said rather than left blank: a filter that is on and filtering nothing looks broken.
$ec_lang['lpn_crs_noview']='עדיין לא חיפשתם מקום, ולכן מוצעת הרשימה המלאה. חפשו מקום למעלה או הגדילו את המפה כדי לצמצם אותה.';
$ec_lang['lpn_crs_count']='{n} מתוך {total} מערכות קואורדינטות ברשימה.';
// The same count when the list is filtered by the whole network's extent (File, Convert as, Tom
// 2026-09-26: "should automatically filter EPSG CRSes for the displayed area or network extents"),
// so the reader knows why the list is short. The Filter by map view box above still shows them all.
$ec_lang['lpn_crs_count_network']='{n} מתוך {total} מערכות קואורדינטות מכסות רשת זו.';
// Shown beside a coordinate system in the chooser, and beside the chosen one in the New project box,
// when this page has no transform for it. Short on purpose: it sits at the end of a register name
// that can already run to 50 characters.
$ec_lang['lpn_crs_unplaceable_mark']='(ללא מפה)';
// Shown beside WGS 84 (EPSG:4326) in the chooser only (Task 775), never on the status strip.
$ec_lang['lpn_crs_suggested_mark']='(מוצע)';
// The same fact in a sentence: when such a project is created, and when Go to or place name search
// is used on one. File, Convert as says it in its own words (lpn_convas_no_transform).
$ec_lang['lpn_crs_unplaceable']='{crs} היא אחת ממעט מערכות הקואורדינטות המופיעות ברשימה בלי מידע הטלה שמיש. משמעות הדבר היא שמפת העולם, חיפוש מקום לפי שם, ורומי Mapbox DEM אינם פועלים. הקואורדינטות שלכם אינן מושפעות.';
// What the status strip says when a project has no projection at all. The local grid is a plane the
// user declared the meaning of, and it sits nowhere on the Earth.
// **AND WHAT IT SAYS WHEN THE WORLD MAP IS ATTACHED BUT NAMES NO COORDINATE SYSTEM** (Tom,
// 2026-09-17). The custom georeference wizard defines a coordinate system of its own -- an anchor
// point, a scale and a turn -- and no register has a name or a number for it, so the strip says
// that it has one and that it is nobody's. Lower case: it is not a proper name.
$ec_lang['lpn_crs_unnamed']='ללא שם';
$ec_lang['lpn_crs_none']='ללא ייחוס גיאוגרפי';
// **THE ONE PLACE THIS PAGE NAMES A lat/lon PROJECT'S COORDINATE SYSTEM** (R-218/2026-09-25: Tom
// asked for WGS 84 (EPSG:4326) as an ordinary catalogue entry, so this now reads that entry
// (`crsDisplayName()` in js/looped-network.js) instead of carrying its own wording -- the register's
// own name for 4326 already says what R-218 needed said, and a second string that could drift from
// the catalogue's is one this page no longer needs.
// Edited by TGH 2026-09-07
// Task 584: the page-wide rule stated where it is decided. A new project gets the hard-coded
// defaults; a preference is a template FILE rather than an invisible saved setting.
// Edited by TGH 2026-09-07
$ec_lang['lpn_new_units_tip']='יחידות והגדרות אחרות נשמרות עם כל פרויקט, ולכן בחירה זו חלה על פרויקט זה בלבד ואינה נשמרת כהגדרת דפדפן. כדי להשתמש שוב בהעדפות, שמרו פרויקט ריק כתבנית והתחילו ממנה כל פרויקט חדש.';
// A worked example rather than an instruction, in the placeholder where an instruction would be
// read as the answer. Petaluma is the example js/lpn-search.js already uses.
$ec_lang['lpn_new_place_hint']='תל אביב, ישראל';
// The button that does the thing. "Create", not "OK": a dialog's OK says nothing about what is
// about to happen, and this one makes a project.
$ec_lang['lpn_new_create']='יצירה';
$ec_lang['lpn_file_open']='פתח…';
$ec_lang['lpn_file_save']='שמור';
$ec_lang['lpn_file_saveas']='שמור בשם…';
$ec_lang['lpn_file_revert']='שחזר';
// Recent files (Task 258). "Files", not "projects": a project you closed was discarded, but the file
// it was saved to is still on the disk, and that is what this list reopens.
$ec_lang['lpn_file_recent']='קבצים אחרונים';
// Edited by TGH 2026-09-07
$ec_lang['lpn_recent_denied']='ההרשאה לפתוח קובץ זה לא ניתנה, ולכן הוא לא נפתח.';
$ec_lang['lpn_recent_gone']='לא ניתן לפתוח את {file}. ייתכן שהוא הועבר, שונה שמו, או נמחק, ולכן הוא הוסר מרשימת הקבצים האחרונים.';
// The tab strip. These are titles on small controls, so each has to stand alone with no sentence
// around it.
$ec_lang['lpn_tab_new']='פרויקט חדש';
$ec_lang['lpn_tab_all']='כל הפרויקטים';
$ec_lang['lpn_tab_menu']='תפריט הפרויקט';
$ec_lang['lpn_tab_duplicate']='שכפל';
$ec_lang['lpn_tab_move_left']='הזז שמאלה';
$ec_lang['lpn_tab_move_right']='הזז ימינה';
$ec_lang['lpn_tab_unsaved']='לא נשמר לקובץ';
$ec_lang['lpn_import_bad_file']='לא ניתן לקרוא קובץ זה כפרויקט שנשמר מעמוד זה.';
$ec_lang['lpn_import_no_room']='אין מספיק מקום באחסון הדפדפן להוספת פרויקט זה. מחקו פרויקט שאינכם זקוקים לו יותר ונסו שוב.';
// ---- EPANET .inp import (ROADMAP Task 196) ----
// The import REPORTS every difference between the file and what this page can hold, so each
// lpn_inp_drop_* key is one whole sentence naming one thing that changed and why. They are joined
// to a list of asset IDs at render time and to nothing else -- no key here is a fragment of
// another sentence, and none may become one.
// {file} is a file name; {nodes}, {links} and {units} are numbers and a unit name. Word order is
// the translator's to choose.
$ec_lang['lpn_dialog_ok']='אישור';
// **TASK 718** (Tom, 2026-09-25: *"We have three import items. It's probably time for an Import
// sub-menu."*). The three rows -- surveyed points, an EPANET file, and libraries -- now open as a
// fly-out off one row, the same submenu idiom Help > Toolbar already uses. Each row keeps its
// own existing key and tip; only this one row is new.
$ec_lang['lpn_file_import_menu']='ייבוא…';
$ec_lang['lpn_file_import_inp']='קובץ EPANET…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_import_inp_tip']='יצירת פרויקט חדש מקובץ EPANET, או, כשפרויקט פתוח, עדכון שלו מהקובץ. הקובץ הוא בפורמט הייצוא ‎.inp (מועדף) או בפורמט המקורי ‎.net (מוצא אחרון). כדי לפתוח גם מודל EPANET-MSX, בחרו בו-זמנית גם את קובץ ה-‎.msx שלו.';
// The other direction (Task 281). A DOWNLOAD, so the word is Export rather than Save: this page
// keeps no handle on an `.inp` and never writes back to one.
// File > Export is a submenu (Tom, 2026-10-06), so its rows drop the verb the heading carries. The
// two keys above are what the rows were called before it.
$ec_lang['lpn_file_export_menu']='ייצוא…';
$ec_lang['lpn_file_export_item_inp']='קובץ EPANET…';
$ec_lang['lpn_file_export_item_geojson']='קובץ GeoJSON…';
$ec_lang['lpn_file_export_item_ods']='קובץ ODS…';
$ec_lang['lpn_file_export_item_xlsx']='קובץ XLSX…';
$ec_lang['lpn_file_export_item_csv']='קובץ CSV…';
$ec_lang['lpn_file_export_tables_tip']='הורדת הטבלאות כפי שחלונית טבלאות מציגה אותן, בחוברת אחת עם גיליון לכל טבלה (ולכל תרחיש שתבחרו), וגיליון לכל ספרייה שיש בה פריטים: תבניות, עקומות, סוגי צינורות, אביזרים, בקרות וכללים. תוצאות כלולות רק עבור התרחיש שחושב לאחרונה.';
$ec_lang['lpn_file_export_csv_tip']='הורדת טבלה כפי שחלונית טבלאות מציגה אותה. טבלה אחת מגיעה כקובץ CSV יחיד ללא ספריות. כמה טבלאות או תרחישים מגיעים כקובץ zip אחד של קובצי CSV, עם קובץ לכל ספרייה שיש בה פריטים. תוצאות כלולות רק עבור התרחיש שחושב לאחרונה.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_export_inp_tip']='הורדת רשת זו כקובץ EPANET ‎.inp (בקובץ zip עם התמונה שלה, אם יש). כל מה שתבנית ה-‎.inp אינה יכולה להחזיק מפורט לאחר מכן.';
$ec_lang['lpn_status_inp_exported']='יוצא {file}.';
$ec_lang['lpn_status_inp_exported_picture']='יוצא {zip}, המכיל את קובץ ה-EPANET {file}, את תמונת הרקע שלו {picture} ואת קובץ וורלד {world}. חלצו את שלושתם לתיקייה אחת, ואז פתחו שם את ה-.inp ב-EPANET; התמונה תיפתח איתו.';
$ec_lang['lpn_status_inp_exported_no_picture']='יוצא {file}. לא ניתן היה לשמור את תמונת הרקע, ולכן ב-.inp לא מצוינת תמונה; ב-EPANET הוסיפו אותה דרך תצוגה > רקע > טעינה.';
// {n} is a whole number. Said plainly rather than hidden: a file that quietly loses a pump curve is
// the failure this whole feature exists to prevent.
$ec_lang['lpn_inp_export_flat_customers_inactive']='{n} מהלקוחות האלה משויכים לצומת שאינו פעיל בתרחיש זה, ולכן הדרישה שלהם אינה בקובץ.';
$ec_lang['lpn_inp_export_flat_inactive_controls']='הבקרות והכללים האלה מפנים לאלמנט שאינו פעיל בתרחיש זה, ולכן אינם בקובץ: {ids}';
$ec_lang['lpn_inp_export_differences']='{n} דברים שתבנית ה-‎.inp אינה יכולה להחזיק.';
$ec_lang['lpn_inp_export_difference_one']='דבר אחד שתבנית ה-.inp אינה יכולה להחזיק.';
$ec_lang['lpn_inp_export_refused']='לא ניתן לכתוב פרויקט זה כקובץ EPANET: {detail}';
// Task 772: File > Export DXF file. The model's data for AutoCAD and other CAD programs.
$ec_lang['lpn_file_export_item_dxf']='קובץ DXF…';
$ec_lang['lpn_file_export_dxf_tip']='הורדת הרשת הזו עבור AutoCAD ותוכנות CAD אחרות. צמתים נכתבים כבלוקי סמל; צינורות, משאבות ושסתומים נכתבים כפוליליינים; וכל אלמנט נושא את המזהה וערכי המאפיינים שלו, ביחידות הפרויקט, כתכונות בלוק.';
$ec_lang['lpn_dxf_export_no_utm']='קובץ ה-DXF לא נכתב: רשת זו נמצאת מחוץ לקווי הרוחב ש-UTM מכסה (80° דרום עד 84° צפון), ושרטוט דורש רשת שטוחה שעליה מציירים.';
$ec_lang['lpn_dxf_export_refused']='קובץ ה-DXF לא נכתב: המרת הקואורדינטות שהוא דורש לא נטענה. בדקו את החיבור ונסו שוב.';
$ec_lang['lpn_dxf_export_failed']='קובץ ה-DXF לא נכתב: שגיאה בעמוד זה עצרה אותו ({error}).';
// The read-me written into the file as a block of attributes, on a layer that does not plot; the
// file writes it in capital letters. Each says what
// the coordinates are and claims no coordinate system the file does not have. {unit} is a length
// unit as written in English (ft, m), not translated; {crs} is a coordinate system name with its EPSG code.
$ec_lang['lpn_dxf_note_grid']='קואורדינטות: ה-X וה-Y של פרויקט זה, ב-{unit}. לא צוינה מערכת קואורדינטות.';
$ec_lang['lpn_dxf_note_crs']='קואורדינטות: {crs}, בדיוק כפי שפרויקט זה מציין אותן.';
$ec_lang['lpn_dxf_note_geo']='קואורדינטות: {crs}, במטרים, לא קו רוחב וקו אורך. קווי הרוחב וקווי האורך של הפרויקט הומרו לרשת זו.';
$ec_lang['lpn_dxf_exported_geo']='{file} יוצא. הקואורדינטות שלו הן {crs}, במטרים, לא קו רוחב וקו אורך.';
// {prefix} is the layer-name prefix, C-WATR-MODL-; {example} is a whole layer name such as
// C-WATR-MODL-NODE-BASE.
$ec_lang['lpn_dxf_note_blocks']='שמות השכבות הם {prefix}, קוד האלמנט, מקף והחלופה, כמו ב-{example}. כל אלמנט הוא בלוק שהוכנס בקנה מידה 1 עם תכונות בגובה יחידה אחת; שנו את קנה המידה של הבלוקים כדי לקבוע את גובה הטקסט. כל תכונה גלויה; תכונות של אלמנט אחד מוערמות בעמודה לצד הסמל שלו.';
// {n} is a whole number; {max} is 2049. Each shortened value ends in three periods (...).
$ec_lang['lpn_dxf_note_shortened']='ערכים ארוכים ממה שקובץ DXF מאפשר ({max} תווים): {n}. כל אחד קוצר ומסתיים בשלוש נקודות.';
// {n} is a whole number; {tag} is an attribute tag in capitals, BASE_DEMAND in English.
$ec_lang['lpn_dxf_note_categories']='צמתים עם יותר מקטגוריית דרישה אחת: {n}. התכונה {tag} שלהם מכילה את סכום הדרישות הבסיסיות של כל הקטגוריות.';
// GeoJSON export (Task 728). The command is worded like Export EPANET file. Positions in a GeoJSON
// file are always longitude and latitude (RFC 7946), so a project with no place on the Earth is
// refused and told how to get one, never written with an invented coordinate system.
$ec_lang['lpn_file_export_geojson_tip']='הורדת רשת זו כקובץ GeoJSON עבור QGIS, ArcGIS Pro ותוכנות GIS אחרות. צמתים, מכלים ומאגרים הם נקודות, וצינורות, משאבות ושסתומים הם קווים העוקבים אחר נקודות העיקול שלהם. המיקומים הם קו רוחב וקו אורך. התוצאות נכללות רק כשהרשת נפתרה.';
// Workspace export and import (Tom, 2026-10-07). {file}, {n}, {r}, {u} and {version} are filled in by the page.
$ec_lang['lpn_file_export_item_workspace']='סביבת עבודה…';
$ec_lang['lpn_file_export_workspace_tip']='הורדת קובץ קטן המכיל את פריסת העמוד הזה: היכן החלוניות, עמודות הטבלה והתיבות ממוקמות, מה גודלן ואילו מהן פתוחות, עגונות או מוסתרות, וכן את אפשרויות התצוגה של עמוד זה, כגון אילו בועות עזרה וכרטיס ריחוף מוצגים. הפרויקטים שלכם, הגדרות הפרויקט והעוגיות (שפה, הסכמה, יחידות) אינם כלולים בו. טענו אותו במסך או בדפדפן אחר באמצעות קובץ, ייבוא, סביבת עבודה.';
$ec_lang['lpn_file_import_workspace']='סביבת עבודה…';
$ec_lang['lpn_file_import_workspace_tip']='החלת קובץ סביבת עבודה שנשמר באמצעות קובץ, ייצוא, סביבת עבודה: פריסת החלוניות, עמודות הטבלה והתיבות, ואפשרויות התצוגה של עמוד זה, כגון אילו בועות עזרה וכרטיס ריחוף מוצגים. הפרויקטים והעוגיות שלכם אינם נפגעים.';
$ec_lang['lpn_workspace_exported']='סביבת העבודה נשמרה ב-{file}: {n} הגדרות.';
$ec_lang['lpn_workspace_imported']='סביבת העבודה הוחלה מ-{file}. הגדרות שהוחלו: {n}. הוחזרו לברירות המחדל: {r}.';
$ec_lang['lpn_workspace_ignored']='רשומות שהתעלמו מהן כי לא זוהו: {u}.';
$ec_lang['lpn_workspace_refused_unreadable']='לא ניתן היה לקרוא קובץ זה כסביבת עבודה, ולכן דבר לא שונה.';
$ec_lang['lpn_workspace_refused_format']='זה אינו קובץ סביבת עבודה שנשמר על ידי עמוד זה, ולכן דבר לא שונה.';
$ec_lang['lpn_workspace_refused_newer']='קובץ סביבת עבודה זה נשמר על ידי גרסה חדשה יותר של עמוד זה (פורמט {version}), ולכן דבר לא שונה.';
$ec_lang['lpn_workspace_confirm']='להחליף את פריסת סביבת העבודה של דפדפן זה בזו שבקובץ?';
$ec_lang['lpn_workspace_refused_storage']='אחסון הדפדפן מלא או אינו זמין, ולכן סביבת העבודה לא הוחלה.';
$ec_lang['lpn_geojson_refused_local']='קובץ GeoJSON מכיל קו רוחב וקו אורך בלבד, ופרויקט זה משורטט ברשת מקומית ללא מקום על פני כדור הארץ. בצעו תחילה ייחוס גיאוגרפי דרך מפה, מפת העולם, צירוף, ואז ייצאו שוב.';
$ec_lang['lpn_geojson_refused_range']='המיקומים האלה אינם קווי רוחב וקווי אורך תקינים: {detail}';
$ec_lang['lpn_geojson_refused_crs']='מערכת הקואורדינטות של פרויקט זה ({detail}) אינה מוכרת לעמוד זה, ולכן אי אפשר להמיר את מיקומיו לקווי רוחב וקווי אורך. השתמשו ב"המרה בשם…" כדי להעתיק את הפרויקט למערכת שהעמוד מכיר, ואז ייצאו שוב.';
$ec_lang['lpn_geojson_refused_empty']='עדיין אין מה לייצא. שרטטו או פתחו תחילה רשת.';
$ec_lang['lpn_geojson_results_in']='התוצאות המוצגות על המסך נכללות.';
$ec_lang['lpn_geojson_results_out']='לא נכללות תוצאות, מפני שהרשת לא נפתרה.';
$ec_lang['lpn_inp_bad_file']='לא ניתן לקרוא קובץ זה כקובץ רשת EPANET.';
// EPANET has two file formats. This one is about the BINARY .net that its Windows program saves;
// the way out named here always works, so keep the instruction in the message rather than leaving
// the reader to guess.
$ec_lang['lpn_net_bad_file']='זהו כנראה קובץ EPANET‏ ‎.net, אך עמוד זה לא הצליח לקרוא אותו. פתחו אותו ב-EPANET והשתמשו שם בפקודה קובץ, ייצוא, רשת כדי לשמור אותו כקובץ ‎.inp, ואז ייבאו אותו.';
$ec_lang['lpn_inp_report_heading']='יובא {file}';
$ec_lang['lpn_inp_report_counts']='{nodes} צמתים, מאגרים ומכלים, {links} צינורות, משאבות ושסתומים, ב-{units}.';
$ec_lang['lpn_inp_report_clean']='כל הנתונים בקובץ יובאו. דבר לא הושמט.';
$ec_lang['lpn_inp_report_label_anchor']='תוויות טקסט ממוקמות כפי ש-EPANET ממקם אותן, מהפינה השמאלית העליונה שלהן.';
// **R-219; Tom, 2026-09-24, answering R-190**: dropping the "These are already lat/lon" button in
// favor of typing 1 for Step 2's Ground distance field means both Import and Convert as have to say
// that door still exists. Shown for any file that lands as a plain XY drawing -- Feet, Meters, None
// or no [BACKDROP] line at all, never only "None" -- because none of those states a real coordinate
// system either. See showInpReport() in js/looped-network.js.
$ec_lang['lpn_inp_report_no_crs']='קובצי EPANET אינם מכילים מערכת קואורדינטות, כך שקובץ זה לא יהיה בעל ייחוס גיאוגרפי בתחילה. כדי למקם אותו על מפת העולם, השתמשו ב-מפה, מפת העולם… כדי להמיר את הקואורדינטות שלו, השתמשו ב-קובץ, המרה בשם…';
$ec_lang['lpn_inp_backdrop_attach']='צירוף {file}…';
$ec_lang['lpn_inp_backdrop_attach_tip']='עמוד אינטרנט אינו יכול לפתוח אוטומטית קובץ משויך. בחרו את קובץ התמונה ברקע והוא יוצב כפי שנקבע.';
$ec_lang['lpn_inp_backdrop_attached']='{file} צורף, והוצב במקום שהקובץ קובע.';
$ec_lang['lpn_inp_backdrop_attached_other']='{picked} צורף, והוצב במקום שהקובץ קובע. הקובץ מציין את {file}, שהוא שם אחר.';
$ec_lang['lpn_inp_report_lead']='עמוד זה אינו משתמש בכל תכונה של EPANET, אך שום נתון בקובץ אינו נמחק. הרשימה שלמטה מציגה נתונים בקובץ שנשמרים ואינם בשימוש, וכל שינוי שנעשה בעת הייבוא:';
$ec_lang['lpn_inp_drop_headloss']='קובץ זה אינו משתמש בנוסחת Hazen-Williams. עמוד זה מחשב לפי Hazen-Williams, כך שמספרי החספוס של הצינורות נשמרו בדיוק כפי שנכתבו, אך התוצאות כאן לא יתאימו לתוצאות ב-EPANET.';
$ec_lang['lpn_inp_drop_tank_curve']='מכלים אלה אינם ישרי דופן: הקובץ נותן את צורתם כעקומת נפח. העקומה נשמרת בתיבת הספריות, המכל עדיין מפנה אליה, וסימולציה על פני תקופת זמן משתמשת בה כדי לחשב את המפלס בעת מילוי וריקון המכל. ניתוח של תקופה בודדת אינו מושפע, מפני שפני המים נמצאים במפלס שנקבע בקובץ. הקוטר שבקובץ נשמר לצד העקומה ומשמש לשרטוט ולפתרון של מכל ללא עקומה.';
// Three outcomes a valve in a file can meet, one string each (Task 248 phase 2). Only the last is
// a loss; the first two are reported because the reader deserves to know what became of a valve
// their file states, not because anything was thrown away.
$ec_lang['lpn_inp_drop_tcv']='שסתומי חנק אלה יובאו כשסתומי חנק, עם האובדן שנקבע בקובץ.';
$ec_lang['lpn_inp_drop_valve_active']='שסתומים אלה שולטים בלחץ או בספיקה, ומצבם משתנה בהתאם לתנאים ההידראוליים. הם יובאו ללא אובדן נתונים, ועמוד זה פותר אותם.';
$ec_lang['lpn_inp_drop_valve']='שסתומים אלה מתוארים על ידי עקומה או על ידי ירידת לחץ קבועה, שהעמוד הזה לא יכול היה להחזיק בעת הייבוא. הם יובאו כצינורות פתוחים, ולכן הרשת נשארת מחוברת, אך הלחץ והספיקה אינם נשלטים במקומות אלה.';
$ec_lang['lpn_inp_drop_cv']='ב-EPANET צינורות אלה מאפשרים זרימה בכיוון אחד בלבד (שסתומי אל-חוזר). הם יובאו כצינורות רגילים, ולכן הזרימה עשויה כעת לעבור בשני הכיוונים.';
$ec_lang['lpn_inp_drop_demands']='לצמתים אלה היו מספר דרישות. הדרישות חוברו יחד לדרישה היחידה שעמוד זה מחזיק.';
$ec_lang['lpn_inp_drop_patterns']='עמוד זה לא קרא את תבניות הדרישה, מפני שמודול הסימולציה על פני תקופת זמן לא נטען. כל דרישה היא הערך הנקוב בקובץ.';
$ec_lang['lpn_inp_drop_demand_pattern']='לצמתים אלה יש דרישות המשתנות במהלך ההרצה. התבניות שלהם יובאו במלואן, והדרישה המוצגת היא הערך בזמן שעל השעון.';
$ec_lang['lpn_inp_drop_emitters']='לצמתים אלה יש מקדם ממטיר או דליפה. הוא נשמר והוא נפתר, אך אין עדיין מקום בעמוד זה לראות אותו או לשנות אותו.';
$ec_lang['lpn_inp_drop_curve_long']='לעקומת משאבה זו היו יותר משלוש נקודות. נקודותיה הנמוכה, האמצעית והגבוהה נשמרו, משום שעמוד זה מתאים עקומה לכל היותר שלוש נקודות.';
$ec_lang['lpn_inp_drop_curve_missing']='משאבה זו מפנה לעקומה שאינה בקובץ. המשאבה יובאה ללא עקומה, ולכן אינה מוסיפה עומד.';
$ec_lang['lpn_inp_drop_head_pattern']='למאגרים אלה יש עומד המשתנה במהלך ההרצה. התבניות שלהם יובאו במלואן, ומפלס המים המוצג הוא הערך בזמן שעל השעון.';
$ec_lang['lpn_inp_drop_pump_speed']='משאבות אלה פועלות במהירות שונה מזו שבה נמדדה עקומתן, או משנות מהירות במהלך ההרצה. המהירות והתבנית שלה יובאו במלואן, והעומד המוצג הוא הערך בזמן שעל השעון.';
$ec_lang['lpn_inp_drop_setting']='לצינורות, משאבות ושסתומים אלה יש הגדרה שעמוד זה אינו יכול להחזיק. הם יובאו כפתוחים.';
$ec_lang['lpn_inp_drop_rules']='קובץ זה כולל בקרות מבוססות כללים. עמוד זה קורא אותן ומיישם אותן. כשהמודל מורץ, הכללים מיושמים, וכל מפלס, לחץ וספיקה בהם מומרים ליחידות שהפרויקט מציג. פתחו כללים תחת ספריות כדי להציג או לערוך כלל. הכללים נשמרים בדיוק כפי שנקבעו בקובץ ונכתבים בחזרה אם תשמרו קובץ EPANET.';
$ec_lang['lpn_inp_drop_eps']='קובץ זה מתאר סימולציה על פני תקופת זמן. מודול הסימולציה על פני תקופת זמן של עמוד זה לא נטען, ולכן יובאו רק תנאי ההתחלה.';
$ec_lang['lpn_inp_drop_quality']='קובץ זה מתאר איכות מים: ריכוזים התחלתיים וקצבי תגובה בצינורות ובמכלים. עמוד זה קורא ערכים אלה ומשתמש בהם. בחרו חומר כימי תחת הגדרות, חישוב, איכות מים, ואז הריצו את המודל כדי לחשב ריכוזים ברחבי הרשת במהלך ההרצה. השורות נשמרות ונכתבות בחזרה אם תשמרו קובץ EPANET.';
$ec_lang['lpn_inp_drop_sources_mixing']='קובץ זה קובע היכן מוזרק חומר כימי לרשת וכיצד המים מתערבבים בכל מכל. כל מקור מוצג בצומת שבו הוא מופעל, וכל מכל מציג את מודל הערבוב שלו. שניהם נמצאים בשימוש כשהרשת מורצת על פני זמן הרצה כולל.';
$ec_lang['lpn_inp_drop_energy']='קובץ EPANET זה כולל נתוני מידול עלות שאיבה. עמוד זה קורא אותם ומשתמש בהם. הריצו את המודל עם מנוע EPANET, ולאחר מכן פתחו מים, דוחות, אנרגיית משאבות כדי לראות כמה זמן כל משאבה פעלה, איזה הספק היא שאבה, כמה אנרגיה היא צרכה ומה זה עלה. השורות נשמרות, והן נכתבות בחזרה אם תשמרו קובץ EPANET.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_tags']='קובץ זה מקצה תגיות לחלק מהצמתים, הצינורות או אלמנטים אחרים. כל תגית יובאה ומופיעה במאפייני האלמנט שלה, שם אפשר להציג אותה או לערוך אותה.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_report']='קובץ זה מכיל הגדרות תבנית דוח של EPANET. דוח ההרצה זמין תחת דוחות, הרצה, אך הוא משתמש בתבנית הסטנדרטית של EPANET ולא בתבנית שהגדרות אלה קובעות. השורות נשמרות ונכתבות בחזרה אם תשמרו קובץ EPANET.';
$ec_lang['lpn_inp_drop_sections']='קובץ זה מחזיק סעיף שעמוד זה אינו קורא כלל. שום דבר כאן אינו משתמש בו. הוא נשמר במלואו, והוא נכתב בחזרה אם תשמרו קובץ EPANET.';
$ec_lang['lpn_inp_drop_comments']='שורות ההערה האלה בתבניות של קובץ זה לא יובאו, מפני שלעמוד זה אין מקום לשמור אותן (למשל, בין שורותיה של תבנית אחת). כל תבנית יובאה במלואה.';
$ec_lang['lpn_inp_drop_file_options']='קובץ זה מפנה לקובץ עזר: Map, המחזיק קואורדינטות, או Hydraulics, המחזיק תוצאות הידראוליקה שכבר חושבו. עמוד זה אינו יכול לפתוח אף אחד מהם, כך שהשורות נשמרות כפי שהן ונכתבות בחזרה אם תשמרו קובץ EPANET.';
$ec_lang['lpn_inp_drop_other_options']='קובץ זה קובע אפשרויות שעמוד זה אינו קורא. שום דבר כאן אינו משתמש בהן. הן נשמרות והן נכתבות בחזרה אם תשמרו קובץ EPANET.';
$ec_lang['lpn_inp_drop_net_options']='קובץ .net זה של EPANET קובע הגדרות שלעמוד זה אין בקרה עליהן, כך שערכיהן מפורטים כאן במקום לעבור הלאה. כל השאר עבר. אם אתם זקוקים להן, פתחו את הקובץ ב-EPANET והשתמשו בקובץ, ייצוא, רשת כדי לשמור אותו כקובץ ‎.inp, ואז ייבאו אותו.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_net_emergency']='זה היה קובץ .net של EPANET, תבנית הפרויקט המקורית של EPANET. אין לתבנית מפרט מפורסם; עמוד זה קורא אותה לפי תבנית שהוסקה מקובצי דוגמה, ולכן יש להשתמש בה רק כשאין קובץ .inp זמין. קובץ .inp הוא התבנית המתועדת שתוכנות אחרות קוראות: ב-EPANET השתמשו בקובץ, ייצוא, רשת כדי לכתוב אחד, וייבאו קובץ זה במקום, בכל הזדמנות.';
$ec_lang['lpn_inp_drop_backdrop']='קובץ זה קורא בשם תמונת רקע אך אינו מכיל את התמונה עצמה. הוסיפו אותה בעצמכם עם קובץ, תמונת רקע, הוסף תמונה.';
$ec_lang['lpn_inp_drop_dangling']='צינורות אלה קוראים בשם צומת שאינו בקובץ, ולכן הם הושמטו.';
$ec_lang['lpn_inp_drop_units']='יחידת הספיקה הנקובה בקובץ זה אינה מוכרת לעמוד זה, ולכן כל מספר נקרא כגלונים לדקה. בדקו כל ערך לפני שתשתמשו בתוצאות.';
$ec_lang['lpn_inp_drop_anchor_missing']='טקסט זה היה מצורף לצומת, מאגר או מכל שאינם בקובץ. הוא יובא כטקסט חופשי במיקום שנקבע בקובץ ואינו מצורף לאף אלמנט.';
$ec_lang['lpn_import_notes_heading']='פרויקט זה נקרא מקובץ EPANET. חלק ממה שהקובץ הזה מחזיק נשמר אך אינו בשימוש בעמוד זה.';
// {name} is a project name; word order is the translator's to choose. Says where the user landed,
// the same way lpn_status_deleted_opened does -- an opened file becomes a NEW project here, and
// that is the part a user cannot see for themselves.
$ec_lang['lpn_status_imported']='נפתח {name} מקובץ, ונוסף לדפדפן זה כפרויקט חדש.';
// Live file link (Task 195 Phase 2). Only reachable where the browser has the File System Access
// API -- Chromium today, not Firefox or Safari -- so a translator will not find these on every
// browser they test in. That is expected, not a bug.
// {file} is a file name and {name} a project name; word order is the translator's to choose.
$ec_lang['lpn_file_type_desc']='קובץ פרויקט';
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
$ec_lang['lpn_file_upload_explain']='דפדפן זה אינו יכול להתחבר לקובץ, ולכן פתיחת קובץ כאן היא העלאה: הפרויקט מועתק לדפדפן זה, והדרך היחידה לשמור שינויים בחזרה בקובץ היא לדרוס אותו באמצעות קובץ, שמור בשם.';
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
$ec_lang['lpn_file_saveas_tip_download']='שומר באמצעות הגדרות ההורדה של הדפדפן. דפדפן זה אינו יכול להתחבר לקובץ, ולכן שמור מושבת וזמין רק שמור בשם. אם הגדרת הדפדפן "שאל היכן לשמור כל קובץ" מופעלת, ניתן לבחור את הקובץ המקורי ולדרוס אותו.';
$ec_lang['lpn_status_uploaded']='קובץ הפרויקט הועלה. לא ניתן לשמור חיבור אליו, ולכן הדרך היחידה לשמור בחזרה אליו היא באמצעות קובץ, שמור בשם.';
$ec_lang['lpn_status_downloaded']='{file} הורד. דפדפן זה אינו יכול להתחבר לקובץ, ולכן פרויקט זה נשאר מסומן כלא נשמר לקובץ.';
$ec_lang['lpn_status_file_opened']='{file} נפתח.';
$ec_lang['lpn_status_already_open']='קובץ זה כבר פתוח כאן בתור {name}, ולכן זה עבר אליו במקום לפתוח עותק שני.';
$ec_lang['lpn_status_already_open_dirty']='קובץ זה כבר פתוח כאן בתור {name}, עם שינויים שלא שמרתם בו. זה עבר אליו במקום לפתוח עותק שני. השתמשו בקובץ, שחזר אם אתם רוצים את הגרסה שבדיסק במקום זאת.';
$ec_lang['lpn_status_saved']='{file} נשמר.';
$ec_lang['lpn_status_reverted']='{file} נטען שוב מהדיסק.';
// Nothing is written to a file except when the user asks (Task 211). Autosave to the file is gone on
// purpose: a program that writes your file behind your back takes away your right to walk away from
// a session. So these three carry the whole close/discard/revert conversation.
// {name} is a project name and {file} a file name; word order is the translator\'s to choose.
$ec_lang['lpn_close_save_confirm']='לשמור את השינויים שלכם ל-{name} לפני סגירתו?';
// A browser project is in no file at all, so closing it really is the end of it. Said plainly rather
// than softened -- this is the one destructive act left on the page.
$ec_lang['lpn_close_browser_confirm']='{name} נשמר רק בדפדפן זה. אם תסגרו אותו בלי לשמור אותו לקובץ, הוא ילך לאיבוד לצמיתות.';
$ec_lang['lpn_close_discard']='סגור בלי לשמור';
$ec_lang['lpn_cancel']='בטל';
$ec_lang['lpn_revert_confirm']='להשליך את השינויים שביצעתם ולטעון מחדש את {file} מהדיסק?';
// A file project whose page has been reloaded. Browsers do not stay connected to a file across a
// page load, so the link is gone even though we still know the name. Says what to do, not just what
// happened.
$ec_lang['lpn_file_needs_reopen']='פרויקט זה הגיע מ-{file}, אך החיבור לקובץ זה אבד. בחרו את הקובץ שוב כדי להתחבר אליו.';
// Says what is still safe before it says what failed: the reassurance is the part a worried user
// needs, and it is true -- the browser copy is written on every edit regardless.
$ec_lang['lpn_file_write_failed']='לא ניתן לכתוב לקובץ. ייתכן שהוא הועבר או שונה שמו, או שההרשאה בוטלה. עבודתכם עדיין שמורה בדפדפן זה.';
$ec_lang['lpn_file_changed_elsewhere']='משתמש אחר שמר בקובץ זה מאז שפתחתם אותו, ולכן שמירה כעת תדרוס את עבודתו. השתמשו בקובץ, שמור בשם כדי לשמור את השינויים בקובץ נפרד, או בקובץ, שחזר כדי להשליך את השינויים שלכם ולטעון את הגרסה השמורה.';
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
$ec_lang['lpn_lock_somebody']='מישהו אחר';
// Opening a file somebody else has open is a CHOICE, not a surprise (Task 211). One question at the
// moment of opening, with both real answers on it -- the way every drawing and document program has
// always done it.
$ec_lang['lpn_lock_open_heading']='{name} פתח קובץ זה.';
$ec_lang['lpn_lock_open_readonly']='פתח לקריאה בלבד';
// "Create a copy", not "my own copy" (Tom, 2026-08-04): two projects cannot share one name, and
// "my own copy" quietly promises a personal one of everything -- the proliferation this page keeps
// trying not to encourage. "Create a copy" says what happens and claims nothing.
$ec_lang['lpn_lock_break']='שבור נעילה';
// **TASK 667(b): NOBODY IS ASKED FOR A NAME UNTIL A COLLEAGUE ACTUALLY WANTS THE FILE** (Tom,
// 2026-09-17). The page used to ask the FIRST user for initials the first time they saved, for a
// name nobody would ever read unless a colleague happened to collide with them -- and on a site
// with no login and no account, that reads as a registration. So the lock is taken anonymously and
// the four sentences below are what a second user gets instead: the ages, then the answers.
// **He conceded the trade rather than denying it** -- *"Of course saving initials with the lock is
// better. But asking user A for their initials the first time they save a file is a bit startling,
// not to mention easily confused with a login or account registration."* Asking up front is the
// REJECTED ALTERNATIVE, not an improvement waiting to be proposed.
$ec_lang['lpn_lock_open_inuse']='נראה שקובץ זה נמצא בשימוש.';
$ec_lang['lpn_lock_open_care']='כדי למנוע אובדן נתונים, בחרו בזהירות מבין האפשרויות שלמטה.';
// THREE AGES, EACH ITS OWN SENTENCE, AND EACH SAID ONLY WHERE IT IS KNOWN. A dialog that decides
// whether somebody interrupts a colleague must never carry a number it had to invent: an age the
// server has no record of is simply not stated. `lpn_lock_age_inuse` is the server's own clock;
// the other two are the holder's, reported with every heartbeat.
$ec_lang['lpn_lock_age_inuse']='הוא נמצא בשימוש כבר {x}.';
$ec_lang['lpn_lock_age_edited']='הוא נערך לאחרונה לפני {x}.';
$ec_lang['lpn_lock_age_saved']='הוא נשמר לאחרונה לפני {x}.';
$ec_lang['lpn_lock_age_never_saved']='שום דבר עדיין לא נשמר לקובץ זה.';
$ec_lang['lpn_lock_age_unknown']='אין רישום לכמה זמן הוא בשימוש, או מתי הוא נשמר או נערך לאחרונה.';
// Four answers now, in Tom's own order, so the prose and the button row read the same way.
// **IN THE BUTTON ROW'S OWN ORDER** (2026-09-17): Ask, Open read-only, Break lock. The prose and
// the row have to read the same way down the page, or the sentence a person is reading is about
// a different button from the one their eye has landed on. Cancel is not described, because a
// Cancel that needed a sentence would not be a Cancel.
$ec_lang['lpn_lock_open_choices_ask']='"בקש" אומר למי שפתח קובץ זה שהייתם רוצים אותו, ואינו משנה דבר נוסף. "פתח לקריאה בלבד" מאפשר לכם להסתכל בו ולשנות בו כל מה שתרצו, בלי יכולת לשמור כאן. "שבור את הנעילה שלו" מאפשר לכם לשמור מעל הקובץ; העבודה שלהם שלא נשמרה אינה אובדת, אך הם כבר לא יוכלו לשמור אותה כאן, וייתכן שמישהו יצטרך למזג בין השתיים ביד.';
$ec_lang['lpn_lock_ask']='בקש';
// Asked at the one moment the name is useful. Nothing is written to this computer for it; the lock
// broker keeps it in that file's lock record for the holder to read (Tom, 2026-09-29, correcting a
// prompt that said "stored only in this browser").
$ec_lang['lpn_lock_ask_prompt']='מה השם שיוצג כמבקש? הזינו, למשל, את ראשי התיבות שלכם. הם נשמרים עם הנעילה של קובץ זה בשרת שלנו, עבור מי שפתח את הקובץ, ונמחקים תוך 30 יום.';
$ec_lang['lpn_lock_ask_sent']='ביקשנו ממי שפתח קובץ זה לסגור אותו. הם יראו זאת תוך דקה, אם הדף שלהם עדיין פתוח. שום דבר אחר לא השתנה, והקובץ עדיין שלהם עד שיסגרו אותו.';
$ec_lang['lpn_lock_ask_failed']='לא ניתן היה למסור את ההודעה שלכם. או ששום אחד אינו פותח כעת קובץ זה, או שלא ניתן היה להגיע לשרת.';
// **A CANCEL THAT LEAVES NO RESIDUE IS THE DEFECT** (ROADMAP Task 704, Ida's diagnosis). Backing
// out of the locked-file dialog used to say nothing at all, so a reader who pressed Cancel by
// reflex had no way to learn what had just been offered. It says what did not happen, and why.
$ec_lang['lpn_lock_open_cancelled']='קובץ זה לא נפתח, ושום דבר כאן לא השתנה. מישהו אחר עדיין פותח אותו.';
// Task 747: a file copied outside this page keeps its original's document ID, and so its lock. Asked
// whenever this browser cannot guarantee it already knows the file (Tom, 2026-09-30). {date} is when
// the ID was minted, in the visitor's own regional date-time format.
$ec_lang['lpn_copy_title']='לסמן קובץ כעותק חדש?';
$ec_lang['lpn_copy_body']='קובץ זה מציין שנוצר ב-{date}, ודפדפן זה אינו מזהה אותו. האם זהו הקובץ המקורי (שמירה על אותה נעילה) או עותק (יצירת נעילה חדשה)?';
$ec_lang['lpn_copy_body_nodate']='דפדפן זה אינו מזהה קובץ זה. האם זהו הקובץ המקורי (שמירה על אותה נעילה) או עותק (יצירת נעילה חדשה)?';
$ec_lang['lpn_copy_original']='מקורי; שמירה על אותה נעילה';
$ec_lang['lpn_copy_copy']='עותק; יצירת נעילה חדשה';
// What "Original" does when the file's id is already open in a tab here with a different file:
// switch to the tab, without changing the tab's file.
$ec_lang['lpn_copy_kept_link']='{name} נפתח כקובץ המקורי, לאחר שהועבר למקום חדש. שמירה כותבת כעת לקובץ זה.';
// Tom, 2026-10-05: the copy is saved the moment it is chosen, so nobody has to remember to.
$ec_lang['lpn_copy_opened']='{file} נפתח כעותק ונשמר, עם נעילה חדשה.';
// Said only when that save did not happen (permission refused, file gone); the tab stays unsaved.
$ec_lang['lpn_copy_opened_unsaved']='{file} נפתח כעותק, עם נעילה חדשה שתישמר בשמירת הקובץ הבאה.';
// The other end of the back channel, shown to the holder.
$ec_lang['lpn_lock_requested']='{name} מעוניין לערוך קובץ זה. כשתהיו מוכנים, שמרו את עבודתכם והשתמשו ב-קובץ, סגור פרויקט כדי למסור אותו.';
$ec_lang['lpn_ago_seconds']='{n} שניות';
$ec_lang['lpn_ago_minutes']='{n} דקות';
$ec_lang['lpn_ago_hours']='{n} שעות';
$ec_lang['lpn_ago_days']='{n} ימים';
$ec_lang['lpn_ago_unknown']='זמן לא ידוע';
// ---- The message log (ROADMAP Task 704) ----
// A notice is on screen for eight seconds and is then gone; these name the place it went. Kept in
// memory only, for as long as the page is open.
$ec_lang['lpn_msglog_name']='הודעות';
$ec_lang['lpn_msglog_heading']='הודעות אחרונות';
$ec_lang['lpn_msglog_empty']='אין עדיין הודעות.';
// The wrapper around lpn_ago_seconds and its siblings, so a language can put the word for "ago"
// wherever its own grammar wants it.
$ec_lang['lpn_msglog_ago']='לפני {x}';
$ec_lang['lpn_msglog_note']='החדש ביותר ראשון. עמוד זה שומר את {n} ההודעות האחרונות כל עוד הוא פתוח, ושום דבר אינו נשמר במחשב שלכם.';
// Read-only means read-only: it never turns itself back into an editable file while you are looking
// at it, and it never offers to save over the other person\'s file. It cannot -- their file has moved
// on since you opened it, so writing yours over it would destroy their work. What you CAN do is
// everything else, including changing the network and keeping it as a file of your own.
$ec_lang['lpn_lock_readonly_banner']='לקריאה בלבד: {name} פתח קובץ זה. אפשר לשנות כאן כל דבר, אך לא לשמור. השתמשו בקובץ, שמור בשם כדי לשמור בקובץ אחר.';
// Opening a file we could not lock is the moment of danger (Tom, 2026-08-03): from then on nothing
// stops a colleague editing the same file. Editing still works -- an unreachable server must never
// take the calculator away -- so this warns rather than blocks, and promises the follow-up that
// lpn_lock_restored keeps.
$ec_lang['lpn_lock_unavailable']='אזהרה: לא ניתן היה להגיע לשרת כדי לבדוק או ליצור נעילה על פרויקט זה, ולכן משתמש אחר יכול לערוך את אותו קובץ באותו זמן. תוצג הודעה אם הנעילה תחודש.';
$ec_lang['lpn_lock_storage_error']='אזהרה: אתר זה אינו יכול לשמור רשומות נעילה, ולכן משתמש אחר יכול לערוך את אותו קובץ באותו זמן. זהו כשל בהגדרות השרת שאי אפשר לתקן מעמוד זה: שרת האינטרנט אינו יכול לכתוב לתיקיית הנעילה.';
$ec_lang['lpn_lock_full_error']='אזהרה: לאתר זה אין עוד שטח אחסון לרשומות נעילה, ולכן משתמש אחר יכול לערוך את אותו קובץ באותו זמן. זהו כשל בהגדרות השרת שאי אפשר לתקן מעמוד זה.';
$ec_lang['lpn_lock_not_asked']='הנעילה אינה פעילה עבור פרויקט זה, ולכן משתמש אחר יכול לערוך את אותו קובץ באותו זמן. לפרויקט זה אין עדיין מזהה; שמירתו בקובץ מקצה לו מזהה.';
$ec_lang['lpn_lock_restored']='הנעילה חודשה, וכעת אפשר לשמור קובץ זה.';
$ec_lang['lpn_lock_dismiss']='הסתר הודעה זו';
// Shown once per browser, before the first file picker opens. Three short paragraphs on purpose:
// this is the one place the whole file-and-lock idea is explained, and it has to survive translation
// into 26 languages, so it says one thing per sentence and avoids every word of jargon it can.
$ec_lang['lpn_file_training_1']='הפרויקט יישמר בקובץ במחשב זה. הוא נשמר רק כשאתם שומרים אותו, ובשום זמן אחר.';
$ec_lang['lpn_file_training_2']='כדי ששני אנשים לא יערכו קובץ אחד באותו זמן, אתר זה עוקב אחר מי פתח אותו. אם מישהו כבר פתח אותו, עדיין אפשר לפתוח אותו לצפייה, או להעתיק אותו לשמירה.';
// Said BEFORE it happens, because it is alarming and unexplained when it happens (Tom, 2026-08-04:
// "hawsedc.com will be able to edit ... is a canned browser warning whose confusing meaning we
// cannot fix"). He is right that we cannot fix it -- it is the browser asking, in the browser\'s
// own words, and there is no way to reword it, suppress it, or pre-approve it. What we CAN do is
// warn that it is coming and say it is normal, which is what this line is for.
$ec_lang['lpn_file_training_permission']='בפעם הראשונה שתשמרו, הדפדפן ישאל אם אתר זה רשאי לערוך את הקובץ. הבקשה מגיעה מהדפדפן ולא מאתר זה, והרשאה נדרשת כדי ש-שמור יכתוב לקובץ. בדרך כלל היא מתבקשת פעם אחת בלבד לכל קובץ.';
// Corrected 2026-08-04: the old wording said anyone you SEND THE FILE TO can see this name, which is
// false -- the name is never written into the project file. It is held in this browser and on this
// site, and it is shown to whoever opens the SAME file. That is still public enough to be worth
// saying, so the warning stays and only the claim changes.
// Recovery when the linked file has moved, been renamed, or been deleted. The button does the
// finding; the message never tells someone to go hunting through a menu.
$ec_lang['lpn_file_relink']='בחר את הקובץ שוב';
$ec_lang['lpn_file_reconnect']='התחבר מחדש לקובץ זה';
$ec_lang['lpn_file_reconnect_alert']='פרויקט זה הגיע מ-{file}. הדפדפן שלכם זקוק להרשאתכם שוב לפני שיוכל לכתוב אליו. התחברו מחדש למטה.';
// Read-only means read-only, so Save as from a read-only project refuses the file it came from --
// the one file it must never write. handle.isSameEntry() is what makes this checkable at all.
$ec_lang['lpn_saveas_same_file']='זהו אותו קובץ שמישהו אחר פתח, ולכן לא ניתן לשמור מעליו. בחרו קובץ אחר או שם אחר.';
$ec_lang['lpn_saveas_overwrites_project']='קובץ זה כבר מכיל פרויקט אחר, {name}. שמירה כאן תחליף אותו לחלוטין. להמשיך?';
$ec_lang['lpn_saveas_overwrites_newer']='קובץ זה השתנה מאז שראיתם אותו לאחרונה, כך שכמעט בוודאות מישהו אחר שמר אליו. שמירה כאן תחליף את גרסתו בשלכם. להמשיך?';
// The "Save to file every N seconds" setting and its 60-180 second range are GONE (Task 211). One
// number was doing three jobs -- the write interval, the lock heartbeat, and the how-long-until-a
// -colleague-may-take-over threshold -- so the range was protecting a coupling rather than the user.
// Nothing is written to a file on a timer any more, so there is no interval to set.
$ec_lang['lpn_prompt_project_name']='שם לפרויקט זה';
// Closing the CURRENT project opens the most recently updated survivor, so a network the user did
// not ask for appears. Tom, 2026-07-31: do NOT warn beforehand -- say afterwards where you landed.
// (Task 211 renamed the act from Delete to Close: closing IS the removal, and there is no longer a
// separate Delete for it to be confused with.)
// {closed} and {opened} are project names; word order is the translator's to choose.
$ec_lang['lpn_status_closed_opened']='{closed} נסגר. כעת מוצג {opened}.';
$ec_lang['lpn_status_closed_empty']='{closed} נסגר. הותחל פרויקט ריק חדש.';
$ec_lang['lpn_storage_full']='לא נשמר. אחסון הדפדפן מלא או לא זמין, כך שהשינויים האחרונים שלכם יאבדו כשתסגרו כרטיסייה זו.';
$ec_lang['lpn_storage_unreadable']='לא נשמר. לא ניתן היה לקרוא פרויקט זה מאחסון הדפדפן. העותק השמור שלו נשאר בדיוק כפי שהוא ולא יידרס, כך שכלום בכרטיסייה זו אינו נשמר. פתחו קובץ או צרו פרויקט חדש כדי להמשיך לעבוד.';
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
$ec_lang['lpn_about_credits']='קרדיטים';
$ec_lang['lpn_about_source']='קוד מקור';
$ec_lang['lpn_help_welcome']='עמוד ברוכים הבאים';
$ec_lang['lpn_about_license']='מופץ תחת רישיון GNU הציבורי הכללי גרסה 3.0 ומעלה.';
$ec_lang['lpn_about_dedication']='אתה אהוב ויקר לנצח, אין לך ממה לפחד, ואתה לא הורס הכול.';
$ec_lang['lpn_notes_1_term']='כיצד זה נפתר';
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
$ec_lang['lpn_notes_1_def']='כברירת מחדל הרשת נפתרת בפותר EPANET. כשמוגדר משך ריצה כולל, כל צעד זמן דיווח מחושב ברצף: מכלים מתמלאים ומתרוקנים, דרישות עוקבות אחר התבניות שלהן, וסרגל הכלים מנגן את הריצה. כשהאפשרות <strong>השתמש בפותר המובנה במידת האפשר</strong> מסומנת, פתרון ברגע אחד יכול להיפתר בפותר המובנה במקום זאת, אבל הדמיית תקופה מורחבת נפתרת תמיד בפותר EPANET.';
$ec_lang['lpn_notes_2_term']='מה אינו נעשה';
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
$ec_lang['lpn_notes_2_def']='גל לחץ והלם מים אינם ממודלים: כל התוצאות מתייחסות לזרימה יציבה או משתנה לאט, ולא לגל הלחץ הרגעי הנגרם מסגירה מהירה של שסתום. <strong>גיל המים</strong>, מעקב מקור, כימיקל מגיב אחד ואיכות מים בריבוי מינים מקובץ EPANET-MSX מצורף ממודלים.';
$ec_lang['lpn_notes_3_term']='שמירת פרויקטים';
$ec_lang['lpn_notes_3_def']='כל פרויקט הוא כרטיסייה, וכל כרטיסייה נשמרת בדפדפן הזה תוך כדי עבודה. ניקוי נתוני הדפדפן מוחק את כולן, ולכן העבודה שייכת בקובץ: <strong>קובץ</strong>, <strong>שמור בשם</strong>. כוכבית על כרטיסייה פירושה שהיא מכילה שינויים שאינם בקובץ, וסגירת הכרטיסייה הזו שואלת קודם. שום דבר לעולם אינו נכתב לקובץ אלא אם נבחר <strong>שמור</strong> או <strong>שמור בשם</strong>. בדפדפנים מסוימים פרויקט מתחבר לקובץ שאליו נשמר, ו<strong>קובץ</strong>, <strong>שמור</strong> כותב בחזרה לאותו קובץ מכאן ואילך; באחרים אין אפשרות חיבור, כך ש<strong>שמור</strong> מושבת וזמין רק <strong>שמור בשם</strong>. האתר הזה עוקב אחר מי שפתח קובץ פרויקט, כדי ששני אנשים לא יכתבו זה מעל זה. פתיחת קובץ שעמית כבר פתח מציעה <strong>בקש</strong>, <strong>פתח לקריאה בלבד</strong> ו<strong>שבור נעילה</strong>. אם אי אפשר להגיע לשרת, אזהרה מציינת שמשתמש אחר יכול לערוך את אותו קובץ באותו זמן.';
// Pump curve documentation (Tom, 2026-07-30: "How should we document the curve equations?").
// It lives in the Notes list, not in the pump popup: the popup is a small floating panel that has
// to stay readable on a phone, while the Notes section is already this page's documentation home,
// prints with the page, and is translated with everything else. **The popup no longer carries even
// a pointer to here** (Tom, 2026-09-06): it holds a curve REFERENCE and nothing else, and the
// Library's Curves section is where a curve is read and edited.
// H and Q are symbols -- keep them as they are in every language.
$ec_lang['lpn_notes_5_term']='עקומת משאבה';
// Edited by TGH 2026-09-07
$ec_lang['lpn_notes_5_def']='עקומת משאבה מוזנת ב<strong>מים</strong>, <strong>ספריות</strong>, כעקומת <strong>עומד המשאבה</strong>, והמשאבה מציינת את העקומה הזו ב<strong>מאפיינים</strong>. שני הפותרים קוראים אותה כפי ש-EPANET קורא אותה. נקודה אחת משתמשת בכלל של EPANET: העומד בספיקה אפס הוא פי 1.33334 מהעומד שהוזן, והספיקה הגבוהה ביותר היא פי 2 מהספיקה שהוזנה. עקומה של נקודה אחת ועקומה של שלוש נקודות שמתחילה בספיקה אפס מותאמות כ-H = H₀ − aQ^b, כאשר H הוא העומד שהמשאבה מוסיפה ו-Q הוא הספיקה דרכה, ושורת <strong>משוואה</strong> מציגה את ההתאמה. כל עקומה אחרת (שתי נקודות, שלוש נקודות שאינן מתחילות בספיקה אפס, או ארבע נקודות ויותר) משמשת כקווים ישרים בין נקודותיה, והקו הראשון והאחרון מורחבים מעבר לקצוות העקומה. משאבה שלא צוינו לה לא עקומה ולא הספק אינה מוסיפה עומד. העקומה אינה נחתכת במקום שבו העומד מגיע לאפס, ולכן ספיקה גדולה ממה שהעקומה יכולה לספק מניבה עומד שלילי. התרופה היא משאבה גדולה יותר או דרישה קטנה יותר, לא עקומה אחרת.';
// WAS "Planned additions", NAMING THREE THINGS THAT NOW SHIP (scenarios, result tables, .inp
// export). A planned-additions list is stale the moment it is right, and it tells a returning
// user the tool is less capable than it is, so this slot now points at what is here instead.
// The invitation it used to carry lives in Help > Fix something.
$ec_lang['lpn_notes_6_term']='עזרה בעמודות הטבלה';
// The Paste as new rows row (R-312) went with the command (Tom, 2026-12-21: one Paste, the ID decides).
// **GESTURE FIRST, THEN ACTION, SINCE 2026-10-06** (Ida, User guide): the cells were
// swapped in all 27 files, by script and unchanged, so this table reads in the same order as the
// key-then-action tables beside it (lpn_notes_7_def, lpn_hotkeys_map_def).
$ec_lang['lpn_notes_6_def']='<table class="lpn-notes-table"><tbody><tr><td>לחיצה על הכותרת</td><td>בחירת עמודה</td></tr><tr><td>Ctrl+לחיצה או Shift+לחיצה על כותרת אחרת</td><td>הוספה או הרחבה של בחירת העמודות</td></tr><tr><td>גררו או השתמשו ב<strong>ניהול עמודות…</strong> בתפריט לחיצה ימנית או ⋮</td><td>הזזה (שינוי סדר) של העמודות הנבחרות</td></tr><tr><td>רחפו מעל הפינה העליונה של כותרת, או בחרו או עברו בטאב אל כותרת</td><td>תפריט ⋮ וחץ המיון.</td></tr><tr><td>לחיצה ימנית על הכותרת או תפריט ⋮ בפינה הימנית העליונה של הכותרת</td><td>הסתרה, <strong>הצג הכול</strong>, או ניהול הנראות והסדר</td></tr><tr><td>סמל חץ בפינה הימנית העליונה של הכותרת</td><td>מיון לפי עמודה</td></tr></tbody></table>';
$ec_lang['lpn_notes_7_term']='קיצורי מקלדת לטבלה';
// Ctrl+Shift+V (Tom, 2026-12-21): Paste as new rows went with one Paste, the ID decides; Ctrl+Shift+V is plain text, the browser's own meaning.
$ec_lang['lpn_notes_7_def']='<table class="lpn-notes-table"><tbody><tr><td>מקשי חצים</td><td>ניווט.</td></tr><tr><td>Tab,‏ Enter</td><td>סיום ההזנה וניווט תא אחד הצידה (Tab) או למטה (Enter).</td></tr><tr><td>Shift+Tab,‏ Shift+Enter</td><td>ניווט תא אחד אחורה (Shift+Tab) או למעלה (Shift+Enter).</td></tr><tr><td>Shift+מקשי חצים</td><td>הרחבת הבחירה.</td></tr><tr><td>Ctrl+C</td><td>העתקת הבחירה.</td></tr><tr><td>Ctrl+D</td><td>מילוי הבחירה למטה משורתה העליונה.</td></tr><tr><td>Ctrl+Enter</td><td>מילוי הבחירה בערך התא הפעיל.</td></tr><tr><td>Ctrl+A</td><td>בחירת הטבלה כולה.</td></tr><tr><td>Ctrl+Shift+V</td><td>הדבקה כטקסט רגיל, לפי מיקום, החל מהתא. ההדבקה היחידה שיכולה לשנות מזהה.</td></tr><tr><td>Ctrl+Shift+PageDown,‏ Ctrl+Shift+PageUp</td><td>מעבר ללשונית הבאה או הקודמת, בין אם טבלה ובין אם גרף.</td></tr><tr><td><strong>Delete</strong></td><td>ניקוי התא הפעיל. כדי לנקות טווח נבחר, לחצו לחיצה ימנית ובחרו <strong>מחיקה</strong>.</td></tr><tr><td>F2</td><td>פתיחת תא לעריכה.</td></tr><tr><td>Esc</td><td><strong>ביטול</strong> עריכה.</td></tr></tbody></table>';
// COLOR BAND LIMITS ARE FROZEN, NOT LIVE (Task 448). Tom, 2026-08-19: *"colors are subconsciously
// expected to be stable through an animation... recomputing at each time step gives a wrong
// impression of the system. In this we are ratifying EPANET."* The mechanism is
// settings.colorFrozenBreaks in js/looped-network.js.
$ec_lang['lpn_notes_color_term']='גבולות רצועות הצבע נשארים זהים';
$ec_lang['lpn_notes_color_def']='<strong>גבולות רצועות הצבע</strong> נקבעים כשבוחרים שיטת סיווג נתונים. הם אינם נקבעים מחדש בכל צעד זמן, מפני שאז הצבעים היו מקבלים משמעות חדשה בכל צעד, ואין בכך תועלת בהמחשת מערכת. תרחיש מציג את הגבולות של הבסיס. EPANET פועל באותו אופן. כדי לקבל גבולות חדשים, בחרו שיטה שוב או הזינו גבולות.';
$ec_lang['lpn_notes_engine_term']='איזה EPANET עמוד זה מריץ';
$ec_lang['lpn_notes_engine_def']='פותר EPANET בעמוד זה הוא OWA-EPANET 2.3.5, שפורסם ב-20 בפברואר 2025. EPANET מפותח על ידי Open Water Analytics, קהילה העובדת עם סוכנות הגנת הסביבה של ארצות הברית, שפרסמה את גרסה 2.2.0 בדצמבר 2019. דוח ההרצה קורא לו 2.3.05 מפני שהמנוע כותב את המספר האחרון בשתי ספרות. הוא מועבר לעמוד זה באמצעות epanet-js 0.9.0 מאת Luke Butler, ברישיון MIT, והוא רץ בדפדפן: הרשת לעולם אינה נשלחת לשרת כדי להיפתר.';
// The Notes example (Task 785). Held by dev/lpn-spike/user-guide-notes-harness.js.
$ec_lang['lpn_guide_nt_example_term']='דוגמה על Net1: משאבה מעבר לעקומה שלה';
$ec_lang['lpn_guide_nt_example_def']='פתחו את הדוגמה Net1 ובחרו <strong>מים</strong>, <strong>ספריות</strong>. לעקומה 1, Pump Curve של משאבה 9, נקודה אחת, 1500 gpm ב-250 ft. העומד בספיקה אפס הוא 333.3 ft והספיקה הגבוהה ביותר היא 3000 gpm. ב-3500 gpm, שהיא מעבר לסוף העקומה, העקומה נותנת עומד של −120.4 ft. פותר EPANET מדווח על אותו עומד, הפסד של 120.4 ft על פני המשאבה, ומזהיר שמשאבות אינן יכולות לספק ספיקה או עומד מספיקים.';
// The user manual's own entry (Task 785). Held by dev/lpn-spike/user-guide-own-harness.js.
$ec_lang['lpn_guide_own_example_def']='<p>פתחו את הדוגמה Net1, לחצו Ctrl+K והקלידו critical. תפריטים מציג את השורה <strong>ניתוח קריטיות…</strong> תחת <strong>מים</strong>, <strong>ניתוח</strong>. תיבות מציג את הרשומות שמזכירות אותה, ביניהן <strong>חיפוש והחלפה</strong>, <strong>ניתוח ספיקת כיבוי אש</strong> ו<strong>ניתוח קריטיות</strong>, ואת הרשומה הזו. בחירה בשורה מראה היכן <strong>ניתוח קריטיות…</strong> נמצא בתפריט <strong>ניתוח</strong>, ואינה מפעילה אותו.</p>';
$ec_lang['lpn_id_invalid']='הזינו מזהה ללא רווחים וללא מרכאות.';
$ec_lang['lpn_id_taken']='מזהה זה כבר בשימוש.';
$ec_lang['lpn_diag_no_fixed_head']='הוסיפו מאגר או מכל. הרשת זקוקה לפחות למפלס מים ידוע אחד לפני שניתן לפתור אותה.';
$ec_lang['lpn_diag_dangling_link']='צינור או משאבה מתחברים לצומת שכבר אינו קיים:';
$ec_lang['lpn_diag_unreachable']='לצמתים אלה אין נתיב למאגר או למכל:';
// Tom, 2026-10-09: a node nothing connects to a source is left out of the run, not refused. The
// ids stand in the status bar until the network changes. Said in EPANET's own terms (junction,
// reservoir, tank) and never as an error, because the run happened.
$ec_lang['lpn_omitted_note']='הושמטו מהרצה זו כי אין מהם מסלול למאגר או למכל: {ids}';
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
$ec_lang['lpn_engine_fetching']='מוריד את פותר EPANET. הוא מורד פעם אחת ונשמר במכשיר זה, כך שהוא יעבוד לא מקוון לאחר מכן.';
$ec_lang['lpn_engine_ready']='פותר EPANET נמצא כעת במכשיר זה, ופועל לא מקוון.';
$ec_lang['lpn_engine_unavailable']='לא ניתן היה להוריד את פותר EPANET, הנדרש לפתרון הרשת הזו. לאחר התחברות אחת לאינטרנט, הפותר נשמר במכשיר הזה.';
// The cause-specific sibling: {reason} is lpn_time_engine_fetch_failed (only a download can reach this notice).
// Offline keeps the sentence above. {wrong} in lpn_time_engine_run_failed is filled with lpn_wrong_btn.
$ec_lang['lpn_engine_unavailable_why']='אי אפשר לפתור את הרשת הזו בלי פותר EPANET. {reason}';
$ec_lang['lpn_engine_needed_loading']='טעינת פותר EPANET מתבצעת בזמן שאתם בונים. התוצאות יהיו זמינות לאחר הטעינה המלאה.';
// **THE WAIT, SAID OUT LOUD, WITH A NUMBER ON IT** (ROADMAP Task 608). The first sentence is Tom's
// own, 2026-09-08, and "Continue working" is the half that matters: it says the page is not frozen.
// The other two are the progress readout, which is a whole sentence of its own so a language can
// put the number where it belongs. There is no invented percentage: where the transfer does not
// state a total, the kilobytes are reported instead and the reader is told why.
// The bar under that sentence is named for a screen reader, which cannot see it fill.
$ec_lang['lpn_engine_bar_label']='התקדמות טעינת הפותר';
$ec_lang['lpn_engine_wait']='טוען פותר. התוצאות מתעכבות לרגע. המשיכו לעבוד.';
$ec_lang['lpn_engine_wait_pct']='הפותר נטען ב-{percent}%.';
$ec_lang['lpn_engine_wait_bytes']='הפותר נטען עד כה ב-{kb} KB. הסך הכולל אינו זמין, כך שאחוז ההשלמה אינו ידוע.';
$ec_lang['lpn_engine_needed_failed']='פותר EPANET עדיין לא נטען, אינו יכול להיטען, ורשת זו ניתנת לפתרון רק על ידו. הוא ייטען כאשר תהיו מחוברים לאינטרנט.';
$ec_lang['lpn_engine_needed_failed_why']='רשת זו ניתנת לפתרון רק בפותר EPANET. {reason}';
$ec_lang['lpn_diag_valve_on_fixed_head']='שסתומים אלה מחוברים ישירות למאגר או למכל, הקובע את קו העומד ההידראולי בצומת זה, ולכן אין לשסתום מה לבקר. הוסיפו צינור קצר בין השסתום למאגר או למכל:';
$ec_lang['lpn_diag_not_converged']='לא נמצא פתרון. בדקו ערכים בלתי אפשריים במציאות, כגון קוטר אפס.';
// **THE NUMBERS ARE DRAWN AND MARKED, NOT THROWN AWAY** (ROADMAP Task 565). A solve that did not
// converge still produced the last iterate, and that is every number this page has -- refusing to
// draw it leaves nothing on screen and tells the user less, not more. So it is drawn and the status
// bar leads with this. `lpn_diag_not_converged` above is still the message for a solve that gave us
// nothing at all; these are for one that gave us something we do not vouch for.
// "Converge" is the profession's word and EPANET's own, and is deliberately not simplified.
$ec_lang['lpn_diag_not_converged_drawn']='הפתרון לא התכנס. המספרים האלה הם האיטרציה האחרונה, לא תשובה. אין להשתמש בהם.';
$ec_lang['lpn_diag_not_converged_trials']='הוא נעצר לאחר {iterations} איטרציות.';
// Both numbers are EPANET's own, read back from the engine after the run. The accuracy is the one
// the engine actually used, which is not always the one the project asked for.
$ec_lang['lpn_diag_not_converged_error']='הוא נעצר לאחר {iterations} איטרציות בשגיאה יחסית של {error}, שלא הגיעה להגדרת הדיוק של {accuracy}.';
$ec_lang['lpn_field_roughness']='חספוס';
// Which coefficient this is was invisible: assembleModel() hardcodes Hazen-Williams, so a user
// typing a Manning n of 0.013 into it got nonsense with no warning. Revisit when a friction-method
// selector lands (see numberFieldPlain()'s own note).
$ec_lang['lpn_field_roughness_tip']='מקדם Hazen-Williams C. מספר גבוה יותר משמעו צינור חלק יותר: כ-150 עבור פלסטיק חדש, 130 עבור פלדה או ברזל חדשים, ו-100 עבור צינור ישן.';
$ec_lang['lpn_field_length']='אורך';
// Task 643 (Tom, 2026-10-14): an Auto length is the slope distance. No claim about accuracy (Task 641).
$ec_lang['lpn_field_length_slope_tip']='אורך הצינור. כשהאפשרות אוטומטי מסומנת, האורך נמדד לאורך השיפוע: האורך המשורטט בשילוב הפרש הגובה בין שני צמתי הקצה.';
$ec_lang['lpn_field_from']='מ-';
$ec_lang['lpn_field_to']='אל';
// Tom, 2026-10-09: From and To are editable text. Said in the box a refused ID is said in.
$ec_lang['lpn_link_end_unknown']='אין צומת עם המזהה {id}.';
$ec_lang['lpn_link_end_same']='מ- ואל חייבים להיות צמתים שונים.';
// Tom, 2026-10-09: "Break link for node?", adapted to name the pipe. The two answers are Yes and No
// because No is not a cancel: it places the node where it was pressed, joined to nothing.
$ec_lang['lpn_split_pipe_ask']='לפצל את צינור {id} בצומת זה?';
// Object snap (Task 782). The tip beside the snap glyph on a pipe vertex: "Pipe 10, vertex 2". A node
// or a pipe is named by its type word and ID alone.
$ec_lang['lpn_snap_vertex']='{link}, נקודת עיקול {n}';
// A tank, reservoir or junction snapped onto a node of another type is placed at exactly that
// position. Two nodes at one point are legal in EPANET, and the map cannot show that they are separate.
$ec_lang['lpn_snap_node_on_node']='{new} ממוקם במקום של {target}. שני הצמתים אינם מחוברים.';
// The same, for a node DRAGGED onto another node.
$ec_lang['lpn_snap_moved_on_node']='{moved} הוזז למקום של {target}. שני הצמתים אינם מחוברים.';
// The Shape (Task 779): map annotation, a point, a polyline or a polygon. Tom, 2026-10-06: "Either
// way, we call it a 'Shape'". The tip beside the snap glyph on a Shape point: "Shape S1, point 2".
$ec_lang['lpn_snap_shape_point']='{shape}, נקודה {n}';
// Plain-text wording of the concept mphl_total_junction_k/mphl_junction_loss already own (their
// values carry k<sub>m</sub> markup, incompatible with this popup's textContent-only fields) --
// Tom, 2026-07-30, "default to 2" matches mphl_total_junction_k_tip's own stated default exactly.
// ---- Valve fields (Task 248 phase 2) ----
// THE SETTING IS A DIFFERENT QUANTITY FOR EACH TYPE, which is why there are three labels here and
// not one "Setting". A pressure, a flow and a bare loss coefficient are not the same number in
// different units, and one shared label would have to be vague enough to cover all three.
$ec_lang['lpn_field_valve_type']='סוג שסתום';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_type_tip']='סוג השסתום. שסתום חנק (TCV) מפעיל אובדן קבוע. PRV, PSV ו-FCV שומרים על לחץ או על ספיקה, ונפתחים לגמרי, נסגרים או נסגרים חלקית בהתאם לשינוי בתנאים ההידראוליים. PBV מסיר לחץ קבוע, ו-GPV עוקב אחר עקומת אובדן לחץ. הסוגים שולטים בתכונות הידראוליות שונות, ולכן הגדרות עלולות ללכת לאיבוד כשהסוג משתנה.';
// THE ENGLISH IS ELLIPTICAL ON PURPOSE -- the noun "valve" is dropped because the dropdown above
// already says "Valve type" -- so a translator meets a bare modifier with no head noun, and
// "throttle" alone pulls hard toward a car accelerator. Each _syn supplies the noun plus alternates
// (Wave 0, sprint 316; wording approved by Tom 2026-08-14, who rejected "pressure holding" for PSV).
$ec_lang['lpn_valve_type_tcv']='שסתום חנק (TCV)';
$ec_lang['lpn_valve_type_prv']='שסתום מפחית לחץ (PRV)';
$ec_lang['lpn_valve_type_psv']='שסתום שימור לחץ (PSV)';
$ec_lang['lpn_valve_type_fcv']='שסתום בקרת ספיקה (FCV)';
// The two EPANET valve types this page used to substitute with an open pipe (Task 248, 2026-08-17).
// Both keep EPANET's own name and initials, for the same reason the four above do: an engineer who
// knows the model knows these letters, and a name of our own invention would make them look up ours.
$ec_lang['lpn_valve_type_pbv']='שובר לחץ (PBV)';
$ec_lang['lpn_valve_type_gpv']='כללי (GPV)';
$ec_lang['lpn_field_valve_setting_drop']='ירידת לחץ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_drop_tip']='הלחץ שהשסתום מסיר. שסתום שובר לחץ תמיד מסיר בדיוק כמות לחץ זו, בכל כיוון שהמים זורמים. זוהי ירידה על פני השסתום, לא לחץ שיש לשמור עליו.';
$ec_lang['lpn_inp_drop_gpv_curve']='שסתום זה מפנה לעקומת אובדן לחץ שאינה בקובץ. השסתום יובא ללא עקומה, ולכן הוא נשאר פתוח לגמרי עד שתיבחר עקומה.';
$ec_lang['lpn_gpv_curve_source']='עקומת אובדן עומד שסתום';
// Edited by TGH 2026-09-07
$ec_lang['lpn_gpv_curve_source_tip']='העקומה בתיבת הספריות הקובעת את אובדן הלחץ דרך שסתום זה בכל ספיקה. כמה שסתומים יכולים להשתמש באותה עקומה, ועריכתה שם משנה את כולם.';
$ec_lang['lpn_field_valve_setting_pressure']='הגדרת לחץ';
$ec_lang['lpn_field_valve_setting_pressure_tip']='שסתום מפחית לחץ שומר על הלחץ בצדו במורד הזרם ברמה זו או מתחתיה. שסתום שימור לחץ שומר על הלחץ בצדו במעלה הזרם ברמה זו או מעליה.';
$ec_lang['lpn_field_valve_setting_flow']='הגדרת ספיקה';
$ec_lang['lpn_field_valve_setting_flow_tip']='הספיקה המרבית דרך השסתום. כאשר הספיקה קטנה מערך זה, השסתום פתוח לגמרי ואינו מוסיף אובדן.';
$ec_lang['lpn_field_valve_setting']='הגדרה';
$ec_lang['lpn_field_valve_setting_loss']='מקדם אובדן';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_loss_tip']='העומד שמסיר שסתום החנק, ככפולה של עומד המהירות. השתמשו ב-0 עבור שסתום פתוח לגמרי. ערך יחיד זה הוא כל האובדן של שסתום חנק.';
$ec_lang['lpn_field_valve_diameter_tip']='קוטר פתח השסתום. המהירות דרך השסתום מחושבת מקוטר זה, והאובדן ממהירות זו.';
$ec_lang['lpn_field_valve_km_tip']='אובדן דרך גוף השסתום כשהשסתום פתוח לגמרי, בנוסף לכל אובדן הנובע מהגדרת השסתום. הוא מבוטא ככפולה של עומד המהירות. השתמשו ב-0 כדי להתעלם ממנו.';
$ec_lang['lpn_field_km']='מקדם אובדן מקומי, k';
// Short form of the same concept, for the two NARROW uses: the Labels checkbox list and the on-map
// legend beside it. Per CLAUDE.md's rule that a shared label must fit its narrowest use, these get
// their own key rather than being asked to carry the full popup-field wording -- an on-map legend
// entry reading "Minor (local) loss coefficient, km" would set the width of the whole legend box.
$ec_lang['lpn_field_km_short']='אובדן מקומי, k';
// **A PUMP NAMES A CURVE IN THE LIBRARY** (Task 586, Tom: *"move all pump curve data to the Library
// under curves and leave only curve references in the pump properties"*). `lpn_pump_curve_own` and
// `lpn_pump_curve_ref_note` went with the change: they were the two halves of `curveRef`, which
// named ANOTHER PUMP to copy points from because there was nothing else to point at. Two pumps on
// one curve name the same curve now, so there is no borrow to describe.
$ec_lang['lpn_pump_curve_source']='עקומת עומד משאבה';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pump_curve_source_tip']='העקומה בתיבת הספריות הקובעת את העומד שמשאבה זו מוסיפה בכל ספיקה. כמה משאבות יכולות להשתמש באותה עקומה, ועריכתה שם משנה את כולן.';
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
$ec_lang['lpn_field_desc']='תיאור';
// THE THREE THINGS SOMEBODY HAS TO KNOW, and the third is the one nothing else on the page says: a
// description is free text, so the tag's one-word rule does NOT apply to it, but a line break cannot
// be written as a trailing comment and is turned into a space. The tip says what the field is for
// first, because that is what a reader of a blank box wants.
// **THE ELEMENT'S TAG** (Task 579, EPANET's `[TAGS]`). Deliberately not called a "label": on this
// page a Label is our own annotation and a Text is EPANET's label, and a third word in that
// neighbourhood is the collision CLAUDE.md's vocabulary rule exists to stop. Tag is EPANET's own
// word for this and a hydraulic engineer already knows it.
$ec_lang['lpn_field_tag']='תגית';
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
$ec_lang['lpn_field_tag_tip']='לתגית יכולה להיות כל משמעות שתרצו, כגון אזור לחץ או הזמנת עבודה. שום חישוב כאן או ב-EPANET אינו קורא אותה. תגית היא מילה אחת: EPANET מפסיק לקרוא ברווח הראשון, כך שרווח נדחה בעת ההקלדה. היא נכנסת ויוצאת עם קובץ ה-EPANET.';
$ec_lang['lpn_pump_effic_curve']='עקומת יעילות משאבה';
$ec_lang['lpn_pump_effic_curve_tip']='העקומה בתיבת הספריות המציינת מה היעילות של משאבה זו בכל ספיקה. כמה משאבות יכולות להשתמש באותה עקומה, ועריכתה שם משנה את כולן. משאבה זו מחזיקה רק את ההפניה; הנקודות עצמן נקראות ונערכות תחת ספריות, עקומות.';
// **THE STRINGS EVERY CURVE CONTROL SHARES** (Task 586). One chooser serves a pump's head curve, a
// pump's efficiency curve and a valve's head-loss curve, so its fixed entries are keyed once.
$ec_lang['lpn_curve_none']='לא נבחרה עקומה';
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
$ec_lang['lpn_curve_kind_head']='עומד משאבה';
$ec_lang['lpn_curve_kind_effic']='יעילות משאבה';
$ec_lang['lpn_curve_kind_volume']='נפח מכל';
$ec_lang['lpn_curve_kind_headloss']='אובדן עומד שסתום';
// **NOT A FIFTH KIND.** A curve whose file states no type comment and which nothing references, so
// there is nothing to state. It is never offered as a choice; it is only shown, already selected,
// on a curve in that state, so it can be seen and changed.
$ec_lang['lpn_curve_kind_generic']='הסוג אינו מצוין';
// A volume curve's second column. It has no unit family on this page and is carried as the file's
// own number, so the heading names the quantity and no unit.
$ec_lang['lpn_curve_volume_col']='נפח';
$ec_lang['lpn_pump_effic_col']='יעילות';
// The pump's own efficiency curve, editable since Task 585. Growable where the head curve's table
// is three fixed rows, because this page FITS a head curve from at most three points while EPANET
// reads an efficiency curve directly: truncating an imported five-point curve would be rewriting
// numbers that are the user's.
$ec_lang['lpn_pump_effic_global']='למשאבה זו אין עקומת יעילות נבחרת, ולכן היא פועלת ביעילות שנקבעה לכל הרשת, {percent}.';
$ec_lang['lpn_pump_effic_unstated']='משאבה זו מפנה לעקומת יעילות בשם {name}, שדבר בפרויקט זה אינו מגדיר, ולכן היא פועלת ביעילות שנקבעה לכל הרשת, {percent}.';
// Persistent mode-hint line (Task 146.01 follow-up, 2026-07-30): whole sentences, not composed
// from a "Mode:" prefix + the tool's own label, per CLAUDE.md's concept-level label reuse rule --
// word order/grammar around a mode name varies by language, so each mode gets its own full string.
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_select']='מצב: בחירה. בחרו אלמנט, תווית או טקסט כדי לראות או לשנות אותם. גררו כדי להזיז צומת, תווית או טקסט. השתמשו בכלי נקודות העיקול כדי להוסיף או להסיר עיקולים בצינור.';
$ec_lang['lpn_mode_delete']='מצב: מחיקה. לחצו על אלמנט במפה כדי למחוק אותו.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_vertices']='מצב: נקודות עיקול. נקודות העיקול של כל צינור מוצגות כידיות ריבועיות קטנות. ציינו נקודה על צינור כדי להוסיף נקודת עיקול, בחרו ידית כדי להסיר אותה, או גררו ידית כדי להזיז אותה. דבר אחר במפה אינו ניתן לשינוי במצב זה.';
$ec_lang['lpn_mode_zoom_window']='מצב: תקריב לחלון. ציינו על המפה שתי פינות מנוגדות של תיבה, או גררו אחת, כדי להתקרב אליה.';
// One-shot notice when the Delete key is pressed with nothing picked (Task 415). It has to name the
// gesture, because the whole point of the change is that the order is now subject, then verb.
$ec_lang['lpn_select_first']='לא נבחר דבר. בחרו תחילה אלמנט על המפה, ואז הקישו Delete.';
$ec_lang['lpn_mode_add_junction']='מצב: הוספת צומת. ציינו מיקום על המפה כדי להציב צומת. עברו למצב בחירה כדי לשנות או להזיז אלמנטים, תוויות וטקסטים.';
$ec_lang['lpn_mode_add_reservoir']='מצב: הוספת מאגר. ציינו מיקום על המפה כדי להציב מאגר. עברו למצב בחירה כדי לשנות או להזיז אלמנטים, תוויות וטקסטים.';
$ec_lang['lpn_mode_add_tank']='מצב: הוספת מכל. ציינו מיקום על המפה כדי להציב מכל. עברו למצב בחירה כדי לשנות או להזיז אלמנטים, תוויות וטקסטים.';
$ec_lang['lpn_mode_add_pipe']='מצב: הוספת צינור. בחרו צומת התחלה ואז צומת סיום כדי לחבר ביניהם. ציינו נקודות במרחב הפתוח ביניהם כדי לכופף את הקו, או הקישו Escape כדי להתחיל מחדש. עברו למצב בחירה כדי לשנות או להזיז אלמנטים, תוויות וטקסטים.';
$ec_lang['lpn_mode_add_pump']='מצב: הוספת משאבה. בחרו צומת התחלה ואז צומת סיום כדי לחבר ביניהם. ציינו נקודות במרחב הפתוח ביניהם כדי לכופף את הקו, או הקישו Escape כדי להתחיל מחדש. עברו למצב בחירה כדי לשנות או להזיז אלמנטים, תוויות וטקסטים.';
$ec_lang['lpn_mode_add_valve']='מצב: הוספת שסתום. בחרו צומת התחלה ואז צומת סיום כדי לחבר ביניהם. ציינו נקודות במרחב הפתוח ביניהם כדי לכופף את הקו, או הקישו Escape כדי להתחיל מחדש. עברו למצב בחירה כדי לשנות או להזיז אלמנטים, תוויות וטקסטים.';
// Text was wrong (Tom, 2026-07-30): "click a node first to anchor it there" implied a two-click
// sequence (click node, THEN click to place), but placing near a node anchors it in that ONE click.
$ec_lang['lpn_mode_add_text']='מצב: הוספת טקסט. ציינו מיקום על המפה כדי להציב טקסט. ציינו מיקום ליד צומת כדי לצרף את הטקסט לאותו צומת. עברו למצב בחירה כדי לשנות או להזיז אלמנטים, תוויות וטקסטים.';
$ec_lang['lpn_mode_add_chain']='מצב: שרשרת צמתים וצינורות. ציינו נקודה על המפה כדי להוסיף צומת, ואז ציינו כל נקודה הבאה כדי להוסיף צינור וצומת. ציינו צומת קיים כדי להמשיך ממנו. הקישו Escape כדי לסיים את השרשרת. עברו למצב בחירה כדי לשנות או להזיז אלמנטים, תוויות וטקסטים.';
$ec_lang['lpn_mode_add_shape']='מצב: הוספת צורה. ציינו כל נקודה. ציינו שוב את הנקודה האחרונה או הקישו Enter כדי לסיים; ציינו את הנקודה הראשונה כדי לסגור מצולע.';
// Toolbar button tips (Tom, 2026-07-30): hover/tap explanations on the two buttons a new user is
// most likely to miss the point of -- that Select is what you use to edit/move things, and that a
// label itself can be dragged. Both economize on translation for later, per CLAUDE.md's tip-only
// whole-label-wrap convention -- the button itself is already the click target (no separate "?"
// glyph needed), so the tip goes straight on the button as a title, matched to the .ec-help class.
$ec_lang['lpn_tip_select']='השתמשו במצב זה כדי לבחור, להזיז ולגרור אלמנטים ופריטי טקסט על המפה, או להזיז את המפה. זהו מצב ברירת המחדל. הקישו Esc פעם אחת כדי לבטל את הפעולה המתבצעת; הקישו Esc שוב כדי לבטל את הבחירה.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_method_switch_confirm']='שינוי שיטת החיכוך אינו משנה את מספרי החספוס שכבר הוזנו בצינורות, וחספוס של שיטה אחת חסר משמעות בשיטה אחרת. בדקו כל צינור לאחר מכן. לשנות בכל זאת?';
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
$ec_lang['lpn_field_closed']='סגור';
$ec_lang['lpn_field_closed_tip']='סגרו צינור זה כך שמים לא יוכלו לעבור דרכו. הצינור נשאר על המפה ושומר על כל מספריו, וניתן לפתוח אותו שוב בכל עת.';
$ec_lang['lpn_field_x']='X';
$ec_lang['lpn_field_y']='Y';
// A geographic project's coordinates (Task 145). The SAME two rows as X and Y, in the vocabulary
// that project uses -- longitude is the x one and latitude the y one, which is the opposite order
// from the "lat, long" a person says out loud.
$ec_lang['lpn_field_lon']='קו אורך';
$ec_lang['lpn_field_lat']='קו רוחב';
// The two axes of a projected coordinate system, named as a surveyor names them. Read in PUBLIC
// order, northing first, which is the same order the latitude above is read in.
$ec_lang['lpn_field_northing']='צפונה';
$ec_lang['lpn_field_easting']='מזרחה';
// layout: status strip. The one-line readout at the bottom of the map, where the full words
// spend most of the line. A surveyor reads these off a single letter; use your language's own.
$ec_lang['lpn_field_northing_abbr']='צ';
$ec_lang['lpn_field_easting_abbr']='מ';
// layout: table heading, the Vertices column's order hint "(Lat/Lon|Lat/Lon|...)" (Tom, 2026-09-28).
// The short forms of Latitude and Longitude above, in a narrow column heading; use your language's
// own customary abbreviation.
$ec_lang['lpn_field_lat_abbr']='רוחב';
$ec_lang['lpn_field_lon_abbr']='אורך';
// Task 674: the coordinate rows on a node are typeable, so the six axis names above now label an
// INPUT as well as a readout. One tip for both boxes, because one sentence is true of both, and it
// states the thing a reader cannot see: a position is shared by every scenario, exactly as it is
// when the node is dragged.
$ec_lang['lpn_field_coord_tip']='הזינו מיקום קואורדינטות כדי למקם צומת זה במדויק. בתרחיש, מיקום זה חל באותו תרחיש בלבד, כמו בגרירה; בבסיס הוא ממקם את הצומת בכל התרחישים.';
// Refused, and it says what the range is. Only a geographic project has one: Web Mercator has no
// finite y at the poles, so a latitude past the cut-off would put the node nowhere at all.
$ec_lang['lpn_coord_off_world']='זה מחוץ למפה. קו הרוחב ב-Pseudo Mercator נע בין -85.05 לבין 85.05, וקו האורך נע בין -180 לבין 180.';
$ec_lang['lpn_field_text_size']='מכפיל גודל';
// **SHOW AT ALL ZOOM LEVELS** (Task 705). A Text object is authored content, so it ships exempt
// from the labeling threshold and this switch is how a note is made to fade out with the generated
// labels instead. Unticking it is the only way a Text object has ever hidden because of the zoom.
$ec_lang['lpn_field_text_all_zoom']='הצגה בכל רמות התקריב';
$ec_lang['lpn_field_text_all_zoom_tip']='שומר על טקסט זה בשרטוט לא משנה כמה תתרחקו. נקו את הסימון כדי שהטקסט יוסתר יחד עם התוויות האחרות ברגע שהתצוגה רחבה יותר מסף התיוג שנקבע תחת מפה.';
$ec_lang['lpn_tool_labels']='תוויות';
$ec_lang['lpn_labels_heading_node']='תוויות צמתים';
$ec_lang['lpn_labels_heading_link']='תוויות קישורים';
// "Apply to all" beside each ID prefix (ROADMAP Task 345): an ID prefix normally governs only the assets
// you draw from now on, and this is the way to say "I meant the ones already here". {n} and
// {skipped} are whole numbers; {prefix} is the text the user typed.
$ec_lang['lpn_settings_apply_to_all']='החל על הכל';
$ec_lang['lpn_settings_apply_to_all_tip']='בכל אלמנט מסוג זה שכבר משורטט, קידומת המזהה מוחלפת בטקסט זה. כל אחד שומר על המספר שבסוף המזהה שלו. מזהה שאינו מסתיים במספר אינו משתנה.';
$ec_lang['lpn_confirm_apply_prefix']='לשנות את שמות {n} האלמנטים כך שהמזהים שלהם יתחילו ב-{prefix}? כל אחד שומר על המספר שבסוף המזהה שלו.';
$ec_lang['lpn_prefix_applied']='אלמנטים ששמם שונה: {n}. אלמנטים שלא שונו: {skipped}.';
$ec_lang['lpn_labels_suffix_gradient_tip']='טקסט שנוסף אחרי שיפוע אובדן הלחץ בתוויות המפה. אל תזינו כאן סימן אחוז. הוא נוסף אוטומטית כשהיחידות הן אחוזים.';
$ec_lang['lpn_labels_separator']='טקסט בין ערכים';
$ec_lang['lpn_labels_separator_tip']='טקסט בין מאפיין אחד למשנהו בתווית. רווח כברירת מחדל.';
// The Drop column in the Labels box (ROADMAP Task 397; inverted by Task 445). Both tips say "1 is
// dropped first", because that one sentence is what the two columns share; what differs is WHAT the
// number orders, and each tip says which. Kept plain and short: these sit on a small box in a
// crowded row. 'lpn_labels_priority' is the term of art and is used only inside the two tips now --
// the column itself is headed by the word below.
$ec_lang['lpn_labels_priority']='סדר השמטה';
// Edited by TGH 2026-09-07
// NAMES ALL THREE RULES, because they are not settable and so the tip is the only place a user can
// learn them (Tom, 2026-08-16). His own draft of this sentence said "lowest flow"; a flow is a link
// value and this box is on a node row, so it reads as demand here.
// Edited by TGH 2026-09-07
$ec_lang['lpn_labels_priority_node_tip']='הסדר שבו ערכים מושמטים כאשר תווית אינה מתאימה. הערך שמספרו 1 מושמט ראשון. כאשר נותר ערך אחד בלבד ושתי תוויות עדיין חופפות, אחת מהן מוסתרת: זו שדרישתה נמוכה יותר, שלחצה קרוב יותר לאמצע הטווח, או שהרום או העומד שלה קרובים יותר מספרית לאלה של הצמתים השכנים.';
// Column headings for the Labels box rows. Short because they sit over boxes 3.5 to 4.5 em wide, and
// the row's own field name is the wide column beside them.
$ec_lang['lpn_labels_col_before']='קידומת';
$ec_lang['lpn_labels_col_after']='סיומת';
$ec_lang['lpn_labels_col_decimals']='ספרות עשרוניות';
// ---- R-326..R-334 (2026-09-26): Show order, Use units, the customer Drop column, the new rows ----
// "Show" heads the Show order column beside Drop (Tom, R-329: "I don't like that ID needs to
// display first, but also may need to drop first."). As short as "Drop" and for the same reason:
// it heads a box about three characters wide, and its tip carries the whole meaning.
$ec_lang['lpn_labels_show_tip']='הסדר שבו ערכים מופיעים בתווית. הערך שמספרו 1 מופיע ראשון: בראש תווית מוערמת, ובתחילת תווית בשורה אחת.';
// Tom's own words for the control (R-331: "a code or a toggle to 'Use units' for the After string").
// It heads a narrow column and names each row's tick box.
$ec_lang['lpn_labels_use_units']='שימוש ביחידות';
$ec_lang['lpn_labels_use_units_tip']='סמנו כדי להציג את היחידה בתיבת אחרי ובתווית, ולשמור אותה מעודכנת כשהיחידות משתנות. בטלו את הסימון כדי להקליד טקסט אחרי משלכם.';
// EPANET's own name for a link's starting state, beside the Status row, which is the run's answer.
$ec_lang['lpn_labels_init_status']='מצב התחלתי';
// The Symbology index, reworked (Tom, R-333: "Node labels, Node colors, Link labels, Link colors,
// Customer"). The two label entries reuse lpn_labels_heading_node/_link.
$ec_lang['lpn_settings_sym_node_colors']='צבעי צמתים';
$ec_lang['lpn_settings_sym_link_colors']='צבעי קישורים';
$ec_lang['lpn_field_id']='מזהה';
$ec_lang['lpn_backdrop_menu']='תמונת רקע…';
$ec_lang['lpn_backdrop_add']='הוסף';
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
$ec_lang['lpn_backdrop_scale']='קבע קנה מידה בבחירה';
$ec_lang['lpn_backdrop_scale_entry']='קנה מידה לפי קובץ וורלד או גודל פיקסל אחד במפה';
// Scale FROM CURRENT, about a picked point (Tom, 2026-08-16). The relative sibling of the two
// absolute scale commands above: it changes the size by a factor and holds one point still, which
// is what the last stage of fitting an aerial photograph actually needs.
$ec_lang['lpn_backdrop_scale_from']='שינוי קנה מידה מהגודל הנוכחי, סביב נקודה שתבחרו';
$ec_lang['lpn_backdrop_scale_from_prompt1']='ציינו את הנקודה בתמונת הרקע שצריכה להישאר במקומה.';
$ec_lang['lpn_backdrop_scale_from_prompt2']='שנו קנה מידה מהגודל הנוכחי. 1 משאיר אותו כפי שהוא, 1.1 מגדיל אותו ב-10%, 0.9 מקטין אותו ב-10%.';
$ec_lang['lpn_backdrop_scale_entry_prompt']='הזינו את גודל הפיקסל האחד במפה, או הדביקו את כל תוכן קובץ הוורלד של התמונה';
$ec_lang['lpn_backdrop_scale_entry_bad']='הקלידו מספר אחד עבור גודל פיקסל אחד במפה, או הדביקו את שש השורות של קובץ הוורלד.';
$ec_lang['lpn_backdrop_wld_bad']='קובץ הוורלד הזה מסובב, משקף או מותח את התמונה בצורה לא אחידה. המפה יכולה רק להזיז תמונה ולשנות את גודלה באותה מידה בשני הכיוונים, ולכן הקובץ לא נעשה בו שימוש.';
$ec_lang['lpn_backdrop_unreadable']='הדפדפן שלך אינו יכול להציג את התמונה הזאת. שמרו אותה כקובץ PNG או JPEG והוסיפו אותה שוב.';
$ec_lang['lpn_backdrop_position']='הזז';
$ec_lang['lpn_backdrop_remove']='הסר';
$ec_lang['lpn_backdrop_remove_confirm']='להסיר את תמונת הרקע?';
// **THE WORLD MAP BEHIND A GRID DRAWING** (Task 646). Tom's own sentence is the tip, because the
// point of these rows is that the project's own numbers are untouched, which is the whole of what
// separates this from the placement wizard that converts a project.
// **ONE ROW WITH A SUBMENU, BUILT TO MATCH Background image** (Tom, 2026-09-18: *"Change Map,
// Custom georeference to Map, World map... (to be parallel with Background image). And can it have
// a submenu with Attach (at top), Move, Scale by picking, Scale from the current size..., Detach,
// similar to the Background map submenu."*). The two rows this replaces named the WIZARD and named
// the UNDOING of it, which is a pair of commands rather than a thing; a picture behind the drawing
// and a map behind the drawing are the same kind of thing to a reader, so they read the same way.
$ec_lang['lpn_map_attach_menu']='מפת העולם…';
$ec_lang['lpn_map_attach_tip']='מצרף את מפת העולם לפרויקט זה בלי לשנות אותו בשום דרך אחרת.';
$ec_lang['lpn_map_attach_add']='צירוף';
$ec_lang['lpn_map_attach_readjust']='כיוון מחדש';
$ec_lang['lpn_map_attach_readjust_tip']='חזרה לשלב 2 של תהליך צירוף המפה.';
$ec_lang['lpn_map_attach_scale_from']='שינוי קנה מידה מהגודל הנוכחי…';
$ec_lang['lpn_map_attach_scale_from_prompt']='שנו את קנה המידה של המפה מגודלה הנוכחי, סביב מרכז השרטוט שלכם. 1 משאיר אותו כפי שהוא, 1.1 מגדיל אותו ב-10%, 0.9 מקטין אותו ב-10%.';
$ec_lang['lpn_map_attach_scale_from_bad']='הזינו מספר יחיד הגדול מאפס.';
$ec_lang['lpn_map_attach_scale_from_done']='גודל המפה שונה, והשרטוט שלכם וכל קואורדינטה בו נשארים בדיוק כפי שהיו.';
$ec_lang['lpn_map_attach_none']='אין עדיין מפת עולם מצורפת לפרויקט זה. השתמשו קודם ב-מפה, מפת העולם, צירוף.';
$ec_lang['lpn_map_attach_remove']='ניתוק';
$ec_lang['lpn_map_attach_remove_tip']='ניתוק מפת העולם. אינו משפיע על הרשת.';
$ec_lang['lpn_map_attach_done']='מפת העולם מוצגת כעת מאחורי השרטוט, והפרויקט לא השתנה. השתמשו ב-מפה, מפת העולם, ניתוק כדי להסיר אותה.';
// Edited by TGH 2026-10-07
$ec_lang['lpn_map_attach_removed']='מפת העולם נותקה, והרשת לא הושפעה.';
// **THE CUSTOM GEOREFERENCE WIZARD, IN TOM'S OWN THREE STEPS** (2026-09-18, and
// dev/tom-coordinate-vocabulary-2026-09-16.md). Georeferencing here means attaching the world map,
// never converting a coordinate, so every sentence below says what stays still as well as what
// moves: the drawing does not move, the ground does.
$ec_lang['lpn_mapgeo_intro']='השרטוט נמצא על מפה של העולם כולו, באוקיינוס בקו רוחב אפס וקו אורך אפס. מצאו תחילה את מיקום הפרויקט: הזיזו והגדילו את המפה שמאחורי השרטוט, חפשו שם מקום, או הזינו קו רוחב וקו אורך. השרטוט עצמו אינו זז.';
$ec_lang['lpn_mapgeo_step1']='שלב 1 מתוך 2: מציאת מיקום הפרויקט';
$ec_lang['lpn_mapgeo_step2']='שלב 2 מתוך 2: התאימו את המפה שמאחורי השרטוט שלכם';
$ec_lang['lpn_mapgeo_hint1']='הזיזו והגדילו את המפה שמאחורי השרטוט, או חפשו מקום, או הזינו קו רוחב וקו אורך. ואז לחצו על מיקום משוער.';
$ec_lang['lpn_mapgeo_readjust_intro']='השרטוט נמצא במקום שבו הוצב לאחרונה. כדי להזיז אותו למקום אחר, הזיזו והגדילו את המפה שמאחורי השרטוט, חפשו שם מקום, או הזינו קו רוחב וקו אורך. השרטוט עצמו אינו זז.';
$ec_lang['lpn_mapgeo_hint2']='גררו בכל מקום כדי להחליק את המפה מתחת לשרטוט שלכם. השרטוט שלכם וכל קואורדינטה בו נשארים בדיוק במקומם. לחצו על תנו ייחוס גיאוגרפי כאן כשהמפה נכונה.';
$ec_lang['lpn_mapgeo_gestures']='תקריב מזיז את השרטוט ואת המפה יחד, כדי להראות עד כמה הם מתיישרים. גרירה מזיזה את המפה בלבד.';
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
$ec_lang['lpn_mapgeo_dial_turn']='סיבוב המפה';
$ec_lang['lpn_mapgeo_dial_turn_read']='{d} מעלות';
$ec_lang['lpn_mapgeo_dial_size']='גודל המפה';
$ec_lang['lpn_mapgeo_dial_size_read']='פי {f}';
$ec_lang['lpn_mapgeo_dial_help']='החליקו את שני הסרגלים, או הזינו מספרים בתיבות שמעליהם, כדי להגדיל או להקטין את המפה ולסובב אותה. אמצע כל סרגל שומר על ההתאמה משלב 1, ולכן גודל 1 וסיבוב 0 פירושם ללא שינוי. מקשי החצים פועלים על שניהם.';
$ec_lang['lpn_mapgeo_place']='מיקום משוער';
$ec_lang['lpn_mapgeo_finish']='תנו ייחוס גיאוגרפי כאן';
$ec_lang['lpn_mapgeo_cancelled']='מפת העולם הוחזרה למיקומה הקודם, והשרטוט לא הוזז.';
$ec_lang['lpn_mapgeo_locked']='סיימו באמצעות כפתור תנו ייחוס גיאוגרפי כאן, או לחצו על ביטול, לפני שתעברו לפרויקט אחר או תשמרו. מפת העולם עדיין בתהליך מיקום.';
$ec_lang['lpn_backdrop_scale_prompt1']='ציינו שתי נקודות בתמונת הרקע, כגון שני קצוות של קנה מידה גרפי. אז הזינו את המרחק האמיתי ביניהן.';
$ec_lang['lpn_backdrop_scale_prompt2']='מרחק אמיתי בין שתי הנקודות';
// Tom's own wording, 2026-08-16. "Base point" is the drafting term and it is what the second step
// then has a destination FOR; "any point on the background image" did not say that the two steps are
// one move. The second names the panel it is about to show, so the alert and the panel read as one
// step rather than two.
$ec_lang['lpn_backdrop_position_prompt1']='ציינו את נקודת הבסיס (בתמונה) להזזה.';
$ec_lang['lpn_backdrop_position_prompt2']='בחרו את השיטה עבור נקודת היעד, ואז לחצו על המשך.';
// The standing "you are in the middle of something" bar, shown while a background-image scale or
// move is waiting for a click. It carries the only visible way out of that state.
$ec_lang['lpn_backdrop_busy']='מתאים את תמונת הרקע.';
$ec_lang['lpn_backdrop_target_label']='הזז נקודה זו אל:';
$ec_lang['lpn_backdrop_target_node']='צומת';
$ec_lang['lpn_backdrop_target_free']='כל נקודה על המפה';
$ec_lang['lpn_backdrop_target_coords']='קואורדינטות שתקלידו';
$ec_lang['lpn_backdrop_coords_prompt']='הקלידו את ה-X,Y שאליהם הנקודה צריכה לעבור';
$ec_lang['lpn_backdrop_continue']='המשך';
// "Settings" rather than Tools -> Options (Windows) or Preferences (Mac): nobody has ever settled
// this one, and of the three, Settings is the word a person is most likely to look for first.
// One key for the toolbar button, the Project menu row and the Settings box's own title (Task 699).
$ec_lang['lpn_tool_settings']='הגדרות';
$ec_lang['lpn_settings_show_titles']='הצג כותרות עמוד';
// Edited by TGH 2026-09-07
// The link that rides on the headings themselves (Tom's 2026-09-08 worklist). It throws the switch AND opens the
// box at the row that holds it, so the way back is learned in the same gesture.
$ec_lang['lpn_hide_titles']='הסתר כותרות אלה';
// The Settings row that turns the selection bubble back on. Its sibling checkbox lives in the
// bubble and reads 'Show this'; this one has to name what it is talking about.
$ec_lang['lpn_settings_area_hint']='הצג את עזרת הבחירה';
$ec_lang['lpn_settings_area_hint_tip']='הצגת ההנחיה מעל המפה המציינת את הצעד הבא בעת בחירת אזור.';
$ec_lang['lpn_settings_hover_card']='הצגת כל המאפיינים בריחוף';
$ec_lang['lpn_settings_hover_card_tip']='החזיקו את המצביע על צומת, קישור או לקוח כדי לראות את כל המאפיינים שלו בפורמט שצוין בהגדרות, בכל קנה מידה, בין אם התווית נכנסת במפה ובין אם לא. זו הגדרה של הדפדפן הזה, לא של הפרויקט.';
// Task 805 (Tom, 2026-10-15, R-396: "It would be good to be able to hide the amber override
// indicators from the map. Maybe a Map, Clean map button is a good idea after all"). The rings'
// own switch, in Settings, Map and page, Page; and the Map menu row that hides them with the
// controls over the drawing. Both are browser settings.
$ec_lang['lpn_settings_override_marks']='הצגת סימוני ערכים מותאמים במפה';
$ec_lang['lpn_settings_override_marks_tip']='מציגה את הטבעת הכתומה על אלמנט עם ערך מותאם בתרחיש הפתוח, ואת הטבעת האפורה המקווקו על אלמנט שמקבל אחד בירושה. חלונית הטבלאות מסמנת ערכים מותאמים בכל מקרה. מפה, מפה נקייה מסתירה את הטבעות כל עוד היא מסומנת. זו הגדרה של הדפדפן הזה, לא של הפרויקט.';
$ec_lang['lpn_clean_map']='מפה נקייה';
$ec_lang['lpn_clean_map_tip']='מסומן: כפתורי התקריב, כפתור מפת הרחובות והלוויין, שורת המצב, ההודעות והכפתור הודעות, כפתור המשוב וטבעות הערכים המותאמים מוסתרים. מנוקה: הם מוצגים. רק הודעה שאומרת שריצה לא נתנה תשובה נשארת במפה. הודעות מוסתרות עדיין נשמרות, והכפתור הודעות מציג אותן שוב כשהסימון מנוקה. זו הגדרה של הדפדפן הזה, לא של הפרויקט.';
$ec_lang['lpn_settings_theme']='ערכת נושא';
$ec_lang['lpn_settings_theme_tip']='בחרו את מראה העמוד: הצבעים שלו, ובחלק מערכות הנושא גם הצורות והגופן. כל כרטיס מציג את ערכת הנושא בעמוד הזה לפני שבוחרים בה. מערכת עוקבת אחר ההגדרה של המכשיר. על המסך גם המפה עוקבת אחר ערכת הנושא; עמודים מודפסים, צילומי מסך וקבצים מיוצאים משורטטים תמיד בבהיר. זו הגדרה של הדפדפן הזה, לא של הפרויקט.';
$ec_lang['lpn_theme_system']='מערכת';
$ec_lang['lpn_theme_light']='בהיר';
$ec_lang['lpn_theme_dark']='כהה';
$ec_lang['lpn_settings_id_prefixes']='קידומות מזהה';
// NEVER "Starting values" (Tom, 2026-08-19: "The problem is that it's misleading"). These are what
// a NEW asset is created with; "starting" reads as the initial condition of a run, which on a
// page that now has a duration and a clock is a different thing entirely -- and a tank really does
// have one. The heading is the bare word because it sits inside the "New assets" section; the
// three push strings below it stopped saying "starting values" in sprint 438's Wave 0, which found
// them still carrying the rejected wording.
$ec_lang['lpn_settings_defaults']='ערכי יצירה';
$ec_lang['lpn_settings_defaults_note']='משמש עבור אלמנטים שתיצרו מכאן ואילך. אלמנטים קיימים אינם משתנים.';
$ec_lang['lpn_settings_push_note']='רק המאפיינים שהתוויות שלהם מוצגות כרגע מוחלים.';
$ec_lang['lpn_settings_push_btn']='החלת ערכי האלמנטים החדשים האלה על כל אלמנט קיים';
$ec_lang['lpn_push_confirm']='להחליף מאפיינים אלה בכל אלמנט קיים בערכים הקבועים כעת לאלמנטים חדשים? ערכים שהוזנו יידרסו. ניתן לבטל פעולה זו.';
$ec_lang['lpn_push_properties']='מאפיינים:';
$ec_lang['lpn_push_assets']='צמתים וצינורות:';
$ec_lang['lpn_push_none_displayed']='שום ערך התחלה אינו מוצג כתווית כרגע, ולכן אין מה להחיל. הפעילו את התוויות עבור המאפיינים הרצויים לכם בלוח התוויות, ואז נסו שוב.';
$ec_lang['lpn_push_nothing']='לשום אלמנט קיים אין אף אחד מהמאפיינים המוחלים.';
$ec_lang['lpn_push_no_change']='לכל אלמנט כבר יש ערכים אלה, ולכן שום דבר לא ישתנה.';
// ---- Custom properties (ROADMAP Task 636) ----
// A field the user invents, designed one row at a time in Settings > Assets, and then carried by
// every asset kind the row applies to. The key a document stores is ALWAYS namespaced, so a custom
// property can never collide with a built-in field; the visible key is what the reader types and
// the prefix is added for them.
$ec_lang['lpn_settings_custom_props']='מאפיינים מותאמים אישית';
// **THE HEADING'S OWN TIP, AND IT IS TOM'S SENTENCE** (2026-09-13, revision 1 of eleven): it says
// what a custom property is FOR and that it behaves like every other property, which is the whole
// of what a reader needs before opening the design table.
$ec_lang['lpn_settings_custom_props_note']='מאפיינים המוגדרים על ידי המשתמש. נשמרים עם הפרויקט והתרחישים כמו כל שאר המאפיינים.';
$ec_lang['lpn_cp_design']='הגדרה';
$ec_lang['lpn_cp_design_tip']='שורה אחת לכל מאפיין מותאם אישית, וכל שורה נפתחת כדי להציג: מפתח, תווית, חל על, אמת כ־, אפשר או הגבל, שדה התווים הנקרא לפי בחירה זו, גבול תחתון לאורך, גבול עליון לאורך, גבול תחתון, גבול עליון.';
$ec_lang['lpn_cp_add']='הוסף מאפיין מותאם אישית';
$ec_lang['lpn_cp_add_tip']='מוסיף שורה לטבלת ההגדרה ופותח אותה לעריכה.';
$ec_lang['lpn_cp_remove_tip']='מסיר מאפיין מותאם אישית זה מרשימת המאפיינים המותאמים אישית. ערכים שכבר הוזנו באלמנטים נשארים בפרויקט וחוזרים אם מוגדר שוב מאפיין עם אותו מפתח.';
$ec_lang['lpn_cp_none']='עדיין לא הוגדר אף מאפיין מותאם אישית.';
$ec_lang['lpn_cp_unnamed']='עדיין ללא שם';
// **EVERY COLUMN TIP LEADS WITH THE NAME OF ITS COLUMN** (Tom, 2026-09-13, revision 4). The heading
// above it is truncated to keep twenty rows readable at once, so the tip is the only place the
// full name of the column is ever written out.
$ec_lang['lpn_cp_key']='מפתח';
$ec_lang['lpn_cp_key_tip']='מפתח: המאפיין נשמר תחת שם זה. רווחים אינם מותרים, ותחילית מתווספת עבורכם כדי שהמפתח שלכם לעולם לא יתנגש עם שדה מובנה.';
$ec_lang['lpn_cp_label']='תווית';
$ec_lang['lpn_cp_label_tip']='תווית: מופיעה בתיבת המאפיינים, בחיפוש ובראש עמודת טבלה.';
$ec_lang['lpn_cp_applies']='חל על';
$ec_lang['lpn_cp_applies_tip']='חל על: רשימה מופרדת בפסיקים של תחיליות מזהה עבור אלמנטים המשתמשים במאפיין זה, כגון J,L,R.';
$ec_lang['lpn_cp_validate']='אמת כ־';
$ec_lang['lpn_cp_validate_tip']='אמת כ־: זה קובע כיצד נראה ערך תקין. כללי רישיות קוראים רק את האלף-בית האנגלי, וזוהי מגבלה מוצהרת. בחרו אל תאמת כדי לקבל כל דבר.';
$ec_lang['lpn_cp_restrict']='הגבל תווים אלה';
$ec_lang['lpn_cp_restrict_tip']='הגבל תווים אלה:';
$ec_lang['lpn_cp_allow_tip']='אפשר רק תווים אלה:';
$ec_lang['lpn_cp_characters_tip']='"@" מציין כל אות; "#" מציין כל ספרה, ועליכם לרשום בנפרד את "-", "." ו-"," אם הם מותרים; ותווי רווח לבן חייבים להימצא בין תווים אחרים.';
$ec_lang['lpn_cp_restrict_mode']='אפשר או הגבל';
$ec_lang['lpn_cp_restrict_mode_tip']='אפשר או הגבל: התווים הנתונים הם או היחידים שערך רשאי להשתמש בהם, או אלה שאינו רשאי להשתמש בהם.';
$ec_lang['lpn_cp_restrict_allow']='אפשר רק תווים אלה';
$ec_lang['lpn_cp_minlength']='גבול תחתון לאורך';
$ec_lang['lpn_cp_minlength_tip']='גבול תחתון לאורך: כל ערך קצר יותר מסומן, וכך מוצאים ערכים ריקים וערכים שהוקלדו רק בחלקם.';
$ec_lang['lpn_cp_length']='גבול עליון לאורך';
$ec_lang['lpn_cp_length_tip']='גבול עליון לאורך: כל ערך ארוך יותר מסומן.';
$ec_lang['lpn_cp_low']='גבול תחתון';
$ec_lang['lpn_cp_low_tip']='גבול תחתון: זהו הערך הקטן ביותר שאתם מצפים לו. מספרים מושווים כמספרים, וטקסט לפי סדר מילוני.';
$ec_lang['lpn_cp_high']='גבול עליון';
$ec_lang['lpn_cp_high_tip']='גבול עליון: זהו הערך הגדול ביותר שאתם מצפים לו. מספרים מושווים כמספרים, וטקסט לפי סדר מילוני.';
$ec_lang['lpn_cp_val_none']='אל תאמת';
// **TWO NUMERIC TYPES, TOLD APART BY THE DECIMAL MARK** (Tom, 2026-09-13, revision 11: *"make
// Number into 'Number .', and add also a 'Number ,'"*). The separator is shown rather than named,
// so the option reads the same in every language this suite ships in.
$ec_lang['lpn_cp_val_number']='מספר .';
$ec_lang['lpn_cp_val_number_comma']='מספר ,';
$ec_lang['lpn_cp_val_integer']='מספר שלם';
$ec_lang['lpn_cp_val_upper']='אותיות גדולות';
$ec_lang['lpn_cp_val_camel']='camelCase';
$ec_lang['lpn_cp_val_pascal']='PascalCase';
$ec_lang['lpn_cp_val_snake']='snake_case';
$ec_lang['lpn_cp_val_hyphen']='hyphen-case';
// **A VALUE THAT BREAKS ITS OWN DESIGN IS FLAGGED AND KEPT** (Tom, 2026-09-13). Tightening a limit
// is a way of asking a question about the data, so nothing is ever cleared or refused: the value
// stays exactly as it was typed and says what is wrong with it.
$ec_lang['lpn_cp_flag']='{label}: {reason} הערך נשמר בדיוק כפי שהקלדתם אותו.';
$ec_lang['lpn_valwarn_diameter']='קוטר צינור או שסתום הוא בדרך כלל בין {min} ל-{max} {unit}. בדקו את המספר ואת יחידת הקוטר.';
$ec_lang['lpn_valwarn_hw']='C של Hazen-Williams הוא בדרך כלל בין {min} ל-{max}. מספר מחוץ לטווח הזה הוא לרוב חספוס המיועד לשיטת חיכוך אחרת.';
$ec_lang['lpn_valwarn_manning']='n של Manning הוא בדרך כלל בין {min} ל-{max}. מספר מחוץ לטווח הזה הוא לרוב חספוס המיועד לשיטת חיכוך אחרת.';
$ec_lang['lpn_valwarn_dw']='חספוס Darcy-Weisbach הוא בדרך כלל גדול מ-0 ולכל היותר {max} {unit}. מספר גדול יותר הוא לרוב C של Hazen-Williams או n של Manning.';
$ec_lang['lpn_valwarn_positive']='EPANET אינו מקבל כאן אפס או מספר שלילי.';
$ec_lang['lpn_valwarn_negative']='EPANET אינו מקבל כאן מספר שלילי.';
$ec_lang['lpn_valwarn_tank_levels']='EPANET אינו מקבל מכל זה. עומק המים הנמוך ביותר אינו יכול לעלות על עומק המים, ועומק המים אינו יכול לעלות על עומק המים הגבוה ביותר.';
$ec_lang['lpn_cp_bad_number']='ערך זה אינו מספר כנדרש עבור מאפיין זה.';
$ec_lang['lpn_cp_bad_integer']='ערך זה אינו מספר שלם כנדרש עבור מאפיין זה.';
$ec_lang['lpn_cp_bad_case']='ערך זה אינו באותיות גדולות כנדרש עבור מאפיין זה.';
$ec_lang['lpn_cp_bad_chars']='ערך זה משתמש בתו שמאפיין זה אינו מתיר.';
$ec_lang['lpn_cp_bad_space']='רווח לבן מותר רק בין תווים אחרים.';
$ec_lang['lpn_cp_bad_minlength']='ערך זה קצר יותר ממה שמאפיין זה מתיר.';
$ec_lang['lpn_cp_bad_length']='ערך זה ארוך יותר ממה שמאפיין זה מתיר.';
$ec_lang['lpn_cp_bad_low']='ערך זה נמוך מהגבול התחתון של מאפיין זה.';
$ec_lang['lpn_cp_bad_high']='ערך זה גבוה מהגבול העליון של מאפיין זה.';
$ec_lang['lpn_cp_key_needed']='תנו למאפיין המותאם אישית הזה מפתח ללא רווחים.';
$ec_lang['lpn_cp_key_taken']='מאפיין מותאם אישית אחר כבר משתמש במפתח זה.';
// ---- Scenarios (ROADMAP Task 184) ----
// A project holds one drawing and a list of scenarios. Base is the drawing itself; every other
// scenario is nothing but a set of values of its own, laid over Base.
// "Own values", not "overrides": the readout sits in an 11px status strip beside the units, and the
// question it answers is how much of this scenario is its own rather than inherited.
$ec_lang['lpn_scenario_label']='תרחיש';
$ec_lang['lpn_scenario_base']='בסיס';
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
$ec_lang['lpn_scenario_overrides']='מס׳ ערכים מותאמים';
// ROADMAP Task 512. The amber ring was designed, correct, and silent: two independent users read it
// as a stuck highlight they could not turn off. These two strings are the ring's own explanation and
// the readout's, so neither requires clicking the element to find out what is going on.
// {name} is the active scenario's display name -- the ring is a fact about WHICH SCENARIO is
// showing, not a state of the element, and naming the scenario is what makes that recoverable.
$ec_lang['lpn_scenario_mark_tip']='הטבעת הכתומה פירושה שלאלמנט זה יש ערך מותאם בתרחיש {name}.';
$ec_lang['lpn_scenario_mark_inh_tip']='הטבעת האפורה המקווקו פירושה שהתרחיש {name} מקבל ערך מותאם לאלמנט הזה בירושה מתרחיש האב או מחלופה שלו.';
$ec_lang['lpn_scenario_overrides_tip']='כל ערך מותאם מסומן על המפה בטבעת כתומה. עברו אל {base} או לתרחיש הורה אחר כדי לראות את השרטוט בלעדיהם.';
$ec_lang['lpn_scenario_menu']='תרחישים';
$ec_lang['lpn_scenario_tip']='קבוצת הערכים שהשרטוט מציג והעמוד פותר כרגע. לחצו כדי לעבור בין תרחישים, או כדי להוסיף, לשנות שם, או למחוק אחד.';
$ec_lang['lpn_scenario_new']='תרחיש חדש…';
$ec_lang['lpn_scenario_new_name']='תרחיש {n}';
$ec_lang['lpn_scenario_prompt_name']='שם עבור תרחיש זה';
$ec_lang['lpn_scenario_rename']='שינוי שם תרחיש…';
$ec_lang['lpn_scenario_delete']='מחיקת תרחיש';
$ec_lang['lpn_scenario_delete_ask']='למחוק את התרחיש {name}? השרטוט עצמו אינו משתנה.';
$ec_lang['lpn_scenario_delete_goes']='הערכים המותאמים שלו ({n}) נמחקים איתו.';
$ec_lang['lpn_scenario_delete_stays']='החלופות האלה שהוא משתמש בהן נשארות בפרויקט: {list}.';
$ec_lang['lpn_scenario_delete_has_children']='אי אפשר למחוק את התרחיש {name} כי יש לו צאצאים: {list}. מחקו אותם קודם, או העבירו אותם להורה אחר.';
// Edited by TGH 2026-09-07
// "Base scenario", not bare "Base" -- an ENGLISH fix, so this needs no _syn either. This is the one
// place the polysemy genuinely bites: here the word sits beside a NUMBER, in a field popup with no
// scenario dropdown nearby to frame it, which is exactly the reading that invites "base amount".
// The dropdown keeps the short name (lpn_scenario_base); only the exposed use is disambiguated.
// Same label-versus-sentence distinction that decided the eigenvalue fixes in sprint 316.
$ec_lang['lpn_scenario_deactivated']='{id} אינו כלול ברשת ב-{scenario}. הוא נשאר בשרטוט ובתרחישים האחרים.';
$ec_lang['lpn_scenario_delete_in_base']='כדי להסיר אותו מהשרטוט, מחקו אותו בתרחיש {base}.';
$ec_lang['lpn_scenario_only_deleted']='{id} נמחק. הוא היה חלק מ-{scenario} בלבד.';
$ec_lang['lpn_scenario_delete_blocked']='{id} לא נמחק, כי הקישור {link} מסתיים בו, והקישור קיים גם מחוץ ל-{scenario}. כדי למחוק את שניהם, מחקו אותם בתרחיש {base}.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_scenario_basic']='מצב בסיסי';
$ec_lang['lpn_scenario_basic_tip']='מסומן: חלופות מוסתרות ואוטומטיות, כל תרחיש מציג את הערכים המותאמים שלו כשלו, וכל התרחישים החדשים הם צאצאים של תרחיש הבסיס; מנהל התרחישים מציג רשימה של תרחישים, וטבלת התרחישים אינה מוצגת. מנוקה: מנהל התרחישים מציג את העץ שלו וטבלת התרחישים מוצגת, ואפשר לשתף חלופות בין תרחישים. מצב בסיסי מושבת כשבפרויקט יש יחסי תרחישים וחלופות שמצב בסיסי אינו יכול להציג.';
$ec_lang['lpn_scenario_basic_misfit']='בפרויקט הזה יש יחסי תרחישים וחלופות שאינם תואמים למצב בסיסי של תרחישים, ולכן מצב בסיסי מושבת.';
$ec_lang['lpn_scenario_basic_misfit_base']='תרחיש הבסיס משתמש בחלופה שאינה הבסיס.';
$ec_lang['lpn_scenario_copy']='העתקת תרחיש';
$ec_lang['lpn_scenario_copy_tip']='מעתיקה את התרחיש הפתוח ואת הערכים המותאמים שלו, ופותחת את העותק.';
$ec_lang['lpn_scenario_copy_off']='העתקת תרחיש פועלת במצב בסיסי. כשמצב בסיסי כבוי, הוסיפו תרחיש ובחרו את החלופות שלו בטבלת התרחישים.';
$ec_lang['lpn_sm_title']='מנהל תרחישים';
$ec_lang['lpn_sm_menu']='מנהל תרחישים…';
$ec_lang['lpn_pane_tab_scenarios']='תרחישים';
$ec_lang['lpn_sm_col_parent']='הורה';
$ec_lang['lpn_sm_add_child']='הוספת צאצא';
$ec_lang['lpn_sm_add_base']='הוספת בסיס';
$ec_lang['lpn_sm_add_base_tip']='מוסיפה תרחיש בסיס נוסף. הוא מתחיל כעותק של הבסיס, עם חלופות משלו, ועריכות מאוחרות יותר של הבסיס אינן משנות אותו.';
$ec_lang['lpn_sm_add_base_alt_tip']='מוסיפה חלופת בסיס נוספת. היא מתחילה כעותק של ערכי הבסיס בקטגוריה הזו, ועריכות מאוחרות יותר של הבסיס אינן משנות אותה.';
$ec_lang['lpn_sm_delete']='מחיקת הפריט שנבחר. פריט בשימוש אינו נמחק.';
$ec_lang['lpn_sm_base_kept']='הבסיס של עץ אינו נמחק. בסיס אחר שנוסף בהוספת בסיס נמחק כשאין בו שימוש.';
$ec_lang['lpn_sm_rename']='שינוי שם';
$ec_lang['lpn_sm_rename_alts_ask']='לשנות שם גם לחלופות בעלות אותו שם?';
$ec_lang['lpn_sm_make_current']='הפיכה לנוכחי';
// Tips on greyed Scenario manager commands, saying why they are greyed (Perry, 2026-10-11).
$ec_lang['lpn_sm_current_already']='התרחיש הזה כבר התרחיש הנוכחי.';
$ec_lang['lpn_sm_none_selected']='בחרו קודם פריט בעץ.';
$ec_lang['lpn_sm_base_named']='אי אפשר לשנות את שם הבסיס של עץ.';
$ec_lang['lpn_sm_merge_up']='מיזוג כלפי מעלה';
$ec_lang['lpn_sm_merge_up_tip']='מעביר את הערכים המותאמים של החלופה שנבחרה אל חלופה שמעליה בעץ. החלופה שנבחרה מקבלת אז את הערכים האלה בירושה.';
$ec_lang['lpn_sm_merge_up_root']='אין מעל חלופת בסיס דבר שאפשר למזג אליו.';
$ec_lang['lpn_sm_merge_none']='לחלופה {name} אין ערכים מותאמים למזג.';
$ec_lang['lpn_sm_merge_pick']='לאיזו חלופה למזג את הערכים המותאמים של {name}? ההורה שלה מופיע ראשון.';
$ec_lang['lpn_sm_merge_ask']='להעביר את הערכים המותאמים ({n}) של {name} למעלה אל {target}? לאחר מכן היא תקבל אותם בירושה במקום להתאים אותם. אפשר לבטל זאת.';
$ec_lang['lpn_sm_merge_skipped']='{between} מתאימה גם את הערכים האלה. היא מדולגת ואינה משתנה, ולכן {name} תקרא אותם מ-{between}, לא מ-{target}:';
$ec_lang['lpn_sm_merge_line']='{asset}: {property}';
$ec_lang['lpn_sm_copy_up']='העתקה כלפי מעלה';
$ec_lang['lpn_sm_copy_up_tip']='מעתיקה את הערכים המותאמים של החלופה שנבחרה אל חלופה שמעליה בעץ. החלופה שנבחרה שומרת את הערכים המותאמים שלה.';
$ec_lang['lpn_sm_copy_up_root']='אין מעל חלופת בסיס דבר שאפשר להעתיק אליו.';
$ec_lang['lpn_sm_copy_none']='לחלופה {name} אין ערכים מותאמים להעתקה.';
$ec_lang['lpn_sm_copy_pick']='לאיזו חלופה להעתיק את הערכים המותאמים של {name}? ההורה שלה מופיע ראשון.';
$ec_lang['lpn_sm_copy_ask']='להעתיק את הערכים המותאמים ({n}) של {name} למעלה אל {target}? {name} שומרת אותם כערכים מותאמים משלה. אפשר לבטל זאת.';
$ec_lang['lpn_sm_copy_skipped']='{between} מתאימה גם את הערכים האלה. היא מדולגת ואינה משתנה, ולכן היא שומרת את הערכים שלה עבורם:';
$ec_lang['lpn_sm_list_overrides']='מנהל ערכים מותאמים…';
$ec_lang['lpn_sm_list_overrides_tip']='מפרטת את הערכים המותאמים של התרחיש לפי קטגוריה, כל אחד עם הערך שעבר בירושה והוא מחליף, ומאפשרת לנקות כל אחד מהם.';
$ec_lang['lpn_sm_list_overrides_none']='לתרחיש הזה אין ערכים מותאמים.';
$ec_lang['lpn_ovl_title']='מנהל ערכים מותאמים: {name}';
$ec_lang['lpn_ovl_note']='אלה הערכים שהתרחיש הזה קובע בעצמו בחלופות שהוא משתמש בהן, כל אחד עם הערך שהוא מחליף. ערכים שהוא מקבל בירושה אינם מפורטים ואינם נספרים. נקו ערך מותאם כדי לשחזר את הערך שעבר בירושה; ביטול מבטל זאת. בחרו מזהה כדי לעבור לאלמנט במפה.';
$ec_lang['lpn_ovl_clear_selected']='נקה ערכים מותאמים שנבחרו';
$ec_lang['lpn_ovl_clear_all']='נקה את כל הערכים המותאמים';
$ec_lang['lpn_ovl_clear_all_ask']='לנקות את כל הערכים המותאמים ({n}) של {name}? כל ערך חוזר לערך שעבר בירושה. ביטול מבטל זאת.';
$ec_lang['lpn_ovl_pick_tip']='בחרו ערך מותאם זה עבור הכפתור נקה ערכים מותאמים שנבחרו.';
$ec_lang['lpn_ovl_bubble_off']='לא במפה';
$ec_lang['lpn_ovl_bubble_moved']='{quantity}, הוזז או שונה גודלו';
$ec_lang['lpn_ovl_group']='{category}: {alternative}';
$ec_lang['lpn_ovl_col_override']='ערך מותאם';
$ec_lang['lpn_ovl_col_inherited']='ערך שעבר בירושה';
$ec_lang['lpn_ovl_col_inherited_tip']='הערך שהתרחיש הזה קורא בלי הערך המותאם: הערך של ההורה של החלופה, או ערך הבסיס.';
$ec_lang['lpn_ovl_same']='(זהה)';
$ec_lang['lpn_ovl_same_tip']='שווה לערך שעבר בירושה. הוא עדיין ערך מותאם, והוא נספר.';
$ec_lang['lpn_sm_help']='איך תרחישים וחלופות פועלים:\n\nבמצב בסיסי, חלופות מוסתרות ואוטומטיות, וכל התרחישים החדשים הם צאצאים של תרחיש הבסיס.\n\nכשמצב בסיסי כבוי, זמין עץ ירושה מורכב, ואפשר לשתף חלופות בין תרחישים. אבל ברירת המחדל של עריכות, כשנדרש שיוך חלופה חדש (בהיעדר ניהול יזום של המשתמש), היא ליצור חלופה בשם התרחיש הנוכחי, מה שנותן לכל תרחיש קבוצת חלופות ייחודית משלו.\n\nמאפיינים והגדרות שייכים לקטגוריות חלופות שמופיעות כעמודות של טבלת התרחישים והחלופות וכאפשרויות ניהול במנהל התרחישים.\n\nערכים מותאמים נוצרים בתרחישים, אך הם שייכים למעשה לחלופות המתאימות המשויכות לתרחיש; כך שתרחיש הוא כמו חלון לחלופות שלו. שיוכי חלופות לתרחישים מנוהלים בחלונית השנייה של מנהל התרחישים או בטבלת התרחישים בלוח התחתון. יצירת תרחיש חדש אינה יוצרת חלופות; התרחיש החדש משתמש בחלופות של ההורה שלו עד שנוצרים ערכים מותאמים שדורשים חלופות חדשות. כשנוצרים ערכים מותאמים בתרחיש, הם נשמרים בחלופה המתאימה לתרחיש; אם אין לתרחיש חלופה כזו, נוצרת חלופה חדשה בשם התרחיש.\n\nדוגמה: אתם יוצרים תרחיש "איור: מזהי צמתים וקישורים" ועורכים טקסט כך שיאמר "מזהי צמתים וקישורים". כשאתם יוצרים את התרחיש, לא נוצרות חלופות. אך ברגע ששומרים את הטקסט, נוצרת חלופת טקסט בשם "איור: מזהי צמתים וקישורים" עם הערך המותאם של הטקסט. במצב בסיסי אתם רואים זאת פשוט כערך מותאם בתרחיש עצמו.\n\nהעתקת מאפיינים מעתיקה ערכים מותאמים בלבד. בכל תרחיש שאינו הבסיס היא מעתיקה רק את הערכים המותאמים שיש לנכס באותו תרחיש.\n\nאיך מנהלים תרחישים:\n\n- בחרו תרחישים או קטגוריית חלופות ברשימה שבראש כדי להציג את העץ שלה.\n\n- צרו צאצא של הפריט שנבחר בהוספת צאצא. הוספת בסיס מוסיפה בסיס נוסף, שמתחיל כעותק של הבסיס כפי שהוא עכשיו; עריכות מאוחרות יותר של הבסיס אינן משנות אותו. צאצא חדש נקרא על שם ההורה שלו; הקלידו שם כדי לשנות אותו. העתקה מעתיקה את החלופה שנבחרה. מיזוג כלפי מעלה מעביר את הערכים המותאמים של החלופה שנבחרה אל חלופה שמעליה, שנבחרת לפי שם, והחלופה שנבחרה מקבלת אותם אז בירושה; קודם הוא נותן את שמות הערכים שחלופה שהוא מדלג עליה מתאימה גם היא, שאינם משתנים. כדי להעתיק תרחיש, השתמשו בהעתקת תרחיש בתפריט תרחישים, במצב בסיסי; היא מעתיקה את הערכים המותאמים של התרחיש, עם החלופות שמחזיקות אותם. הוספת בסיס והעתקת תרחיש יוצרות כל אחת חלופות: הוספת בסיס יוצרת חלופת בסיס עבור הבסיס החדש בכל קטגוריה שמחזיקה ערכים, והעתקת תרחיש יוצרת חלופה חדשה, בשם העותק, עבור כל חלופה שמחזיקה את הערכים המותאמים של התרחיש.\n\n- גררו פריט אל פריט אחר כדי להפוך אותו לצאצא של הפריט הזה. תרחיש שהועבר להורה חדש יורש ממנו כל מה שלא התאים; מה שהתאים אינו משתנה. גררו פריט בין שני פריטים כדי לסדר אותם מחדש.\n\n- לחצו על פריט כדי לבחור בו. לחצו F2 או בחרו שינוי שם כדי לשנות את שם הפריט שנבחר. שינוי שם של תרחיש שואל אם לשנות גם את שמות החלופות הנושאות את שמו; במצב בסיסי הן משנות שם איתו, בלי לשאול. לחיצה כפולה על תרחיש או Enter הופכים אותו לנוכחי. לחצו על החץ ליד פריט או על Left או Right כדי לכווץ או להרחיב אותו. לחיצה ימנית על פריט נותנת את אותן פקודות כמו הכפתורים.\n\n- לחצו Delete או על כפתור המינוס כדי למחוק את הפריט שנבחר. פריט בשימוש אינו נמחק, וההודעה נותנת את שם מה שמשתמש בו. מחיקת תרחיש כשמצב בסיסי כבוי שומרת את החלופות שהוא משתמש בהן. מחיקת תרחיש כשמצב בסיסי פועל מוחקת גם כל אחת מהחלופות שלו שאין בהן שימוש בתרחיש אחר.\n\n- כדי לגרום לתרחיש להשתמש בחלופה אחרת, כולל הבסיס, בחרו אותה בשורה של התרחיש בחלונית השנייה של מנהל התרחישים או בטבלת התרחישים. ערך מותאם שנעשה בחלופה משותפת משנה כל תרחיש שמשתמש בה.';
$ec_lang['lpn_sm_delete_alt_ask']='למחוק את החלופה {name}?';
$ec_lang['lpn_sm_in_use']='{item}\nאי אפשר למחוק כל עוד משתמשים בו:\n{list}';
$ec_lang['lpn_sm_alt_delete_has_children']='אי אפשר למחוק את החלופה {name} כי יש לה צאצאים: {list}. מחקו אותם קודם, או העבירו אותם להורה אחר.';
$ec_lang['lpn_sm_item_scenario']='תרחיש {name}';
$ec_lang['lpn_sm_item_alternative']='חלופה {name}';
$ec_lang['lpn_sm_name_taken']='השם {name} כבר בשימוש בעץ הזה.';
$ec_lang['lpn_sm_cycle']='אי אפשר להעביר את {name} מתחת לאחד מצאצאיה.';
$ec_lang['lpn_sm_used_by']='בשימוש תרחישים: {n}';
$ec_lang['lpn_sm_used_by_tip']='בשימוש: {list}';
$ec_lang['lpn_sm_used_by_none']='אין תרחיש שמשתמש בו';
$ec_lang['lpn_sm_tree_all']='הכל';
$ec_lang['lpn_sm_tree_unused']='כל אלה שאין בהם שימוש';
$ec_lang['lpn_sm_unused_none']='ללא';
$ec_lang['lpn_sm_all_row_tip']='לחיצה כפולה פותחת אותו בעץ הקטגוריה שלו.';
$ec_lang['lpn_sm_compare_tip']='כלול בהשוואת תרחישים';
$ec_lang['lpn_sm_inherited']='עבר בירושה';
$ec_lang['lpn_sm_shared_note']='משותף עם: {list}';
$ec_lang['lpn_scncmp_none_checked']='אין תרחיש שסומן להשוואה. סמנו תרחישים במנהל התרחישים.';
$ec_lang['lpn_time_scn_overrides']='ערכים מותאמים בתרחיש:';
$ec_lang['lpn_settings_table_major']='כותרת ראשית';
$ec_lang['lpn_settings_table_minor']='כותרת משנה';
$ec_lang['lpn_settings_table_category']='קטגוריה';
// The Settings table's third heading level, between Minor heading and Setting: the label field, coloured
// field, asset or custom property a group of settings belongs to (Tom, 2026-10-07: "We could call it
// 'Owner'.").
$ec_lang['lpn_settings_table_owner']='שייך ל';
$ec_lang['lpn_settings_table_setting']='הגדרה';
$ec_lang['lpn_settings_table_yes']='כן';
$ec_lang['lpn_settings_table_no']='לא';
$ec_lang['lpn_settings_row_of']='{setting}, {member}';
$ec_lang['lpn_settings_row_labels_field']='{labels}: {field}';
$ec_lang['lpn_settings_row_labels_part']='{labels}: {field}, {part}';
$ec_lang['lpn_settings_row_labels_customer']='תוויות לקוחות';
$ec_lang['lpn_settings_row_label_before']='טקסט לפני';
$ec_lang['lpn_settings_row_label_after']='טקסט אחרי';
// A label field's settings, named in the Setting column with the field itself in the Owner column
// (Tom, 2026-10-07: "Symbology.Node labels.ID.Is Active", "Show order", "Drop order"). Whether the
// value appears on the label at all; where it sits on the label (1 first); which value is given up
// first when labels crowd (1 first).
$ec_lang['lpn_settings_row_label_on']='פעיל';
$ec_lang['lpn_settings_row_label_show']='סדר הצגה';
$ec_lang['lpn_settings_row_label_drop']='סדר השמטה';
// The Setting column of an ID prefix row; the asset it applies to is in the Owner column.
$ec_lang['lpn_settings_row_id_prefix']='קידומת מזהה';
$ec_lang['lpn_settings_row_symbol_cap_multiple']='הסמל הגדול ביותר, ככפולה של אורך צינור טיפוסי';
$ec_lang['lpn_settings_row_symbol_cap_percentile']='אורך צינור טיפוסי, כאחוזון מכל אורכי הצינורות';
$ec_lang['lpn_settings_row_contour_labels']='תוויות קווי מתאר';
$ec_lang['lpn_settings_row_check_freq']='תדירות בדיקת מצב';
$ec_lang['lpn_settings_row_max_check']='מספר בדיקות מצב מרבי';
$ec_lang['lpn_settings_row_status_report']='דוח מצב';
$ec_lang['lpn_settings_row_pda_src']='אפשרויות מונחות לחץ כפי שצוינו בקובץ';
$ec_lang['lpn_settings_row_quality_option']='אפשרות האיכות כפי שהקובץ מציין';
$ec_lang['lpn_settings_row_tolerance']='דיוק (פרויקטים ישנים)';
$ec_lang['lpn_settings_row_emitter_exponent_old']='מעריך מטפטף (פרויקטים ישנים)';
$ec_lang['lpn_settings_row_elev_source_old']='מקור רום (פרויקטים ישנים)';
$ec_lang['lpn_settings_row_basemap']='מפת רקע';
$ec_lang['lpn_settings_row_basemap_last']='מפת רקע לחזרה אליה';
$ec_lang['lpn_settings_row_customer_max_width']='הצגת תוויות לקוחות כשהתקריב למפה ברוחב זה או קטן ממנו';
$ec_lang['lpn_settings_row_quality_step']='צעד זמן איכות';
$ec_lang['lpn_settings_row_view']='תצוגת מפה (מרכז וקנה מידה)';
$ec_lang['lpn_settings_row_bubbles']='גרפי סדרת זמן במפה';
$ec_lang['lpn_settings_row_contour_fill']='מילוי קווי מתאר';
$ec_lang['lpn_settings_row_contour_opacity']='אטימות מילוי קווי מתאר';
$ec_lang['lpn_settings_row_contour_interval']='מרווח קווי מתאר';
$ec_lang['lpn_settings_row_contour_buffer']='חיץ קווי מתאר';
$ec_lang['lpn_settings_row_contour_terrain']='קווי מתאר לקרקע שבין צמתים מ-Mapbox DEM';
$ec_lang['lpn_settings_row_new_asset']='אלמנטים חדשים: {setting}';
$ec_lang['lpn_settings_row_default']='{value} (ברירת מחדל)';
$ec_lang['lpn_settings_row_view_value']='מרכז {x}, {y}; קנה מידה {s}';
$ec_lang['lpn_settings_held_in']='ערך מותאם ב-{scenario}.';
$ec_lang['lpn_settings_view_center']='מרכז המפה';
$ec_lang['lpn_settings_view_scale']='קנה מידה של המפה';
$ec_lang['lpn_settings_view_scale_tip']='קנה המידה במרכז המפה, בצורת 1:N. הקלידו 1:2000, או רק 2000, כדי להתקרב לקנה מידה זה.';
$ec_lang['lpn_settings_view_top_left']='פינה שמאלית עליונה';
$ec_lang['lpn_settings_view_bottom_right']='פינה ימנית תחתונה';
$ec_lang['lpn_settings_view_save']='שמירת התצוגה הזו בתרחיש הזה';
$ec_lang['lpn_settings_view_save_tip']='שומרת את מרכז המפה וקנה המידה האלה בתרחיש הפתוח, כך שפתיחת התרחיש הזה מזיזה את המפה לכאן. הזזת המפה לאחר מכן אינה משנה דבר עד שלוחצים כאן שוב. נקו את הערך המותאם כדי לעקוב שוב אחר התצוגה של {base}.';
$ec_lang['lpn_settings_row_basemap_osm']='מפת רחובות';
$ec_lang['lpn_settings_row_basemap_satellite']='תצלומי לוויין';
$ec_lang['lpn_settings_row_basemap_topo']='מפה טופוגרפית';
$ec_lang['lpn_settings_units_one_project']='היחידות זהות בכל תרחיש.';
$ec_lang['lpn_settings_restore_base_only']='עברו לבסיס כדי לשחזר את ברירות המחדל.';
$ec_lang['lpn_alt_cat_physical']='פיזיקלי';
$ec_lang['lpn_alt_cat_demand']='דרישה';
$ec_lang['lpn_alt_cat_topology']='טופולוגיה פעילה';
$ec_lang['lpn_alt_cat_topology_tip']='הפעלת אלמנטים';
$ec_lang['lpn_alt_cat_initial']='הגדרות התחלתיות';
$ec_lang['lpn_alt_cat_constituent']='מרכיב';
$ec_lang['lpn_alt_cat_fireflow']='ספיקת כיבוי אש';
$ec_lang['lpn_alt_cat_energy']='עלות אנרגיה';
$ec_lang['lpn_alt_cat_text']='טקסט';
$ec_lang['lpn_alt_cat_presentation']='הצגה';
// Edited by TGH 2026-09-07
// Task 721: the scenarios every new project starts with. Keep the leading number: the list sorts
// by name, and the numbers hold Tom's order in every language.
$ec_lang['lpn_scenario_preset_flow_static']='1. מבחן ספיקה: סטטי';
$ec_lang['lpn_scenario_preset_flow_static_tip']='כיול מבחן ספיקה לרשת תכן בספיקה אפס. בתרחיש זה הגדירו את הדרישה בכל הצמתים ל-0.';
$ec_lang['lpn_scenario_preset_flow_mid']='2. מבחן ספיקה: בינוני';
$ec_lang['lpn_scenario_preset_flow_mid_tip']='כיול מבחן ספיקה לרשת תכן בספיקה הראשונה שדווחה. בתרחיש זה הגדירו את הדרישה בצומת הזורם לספיקה הראשונה שנמדדה, ואת הדרישה בכל שאר הצמתים ל-0.';
$ec_lang['lpn_scenario_preset_flow_max']='3. מבחן ספיקה: מרבי';
$ec_lang['lpn_scenario_preset_flow_max_tip']='כיול מבחן ספיקה לרשת תכן בספיקה המרבית שדווחה. בתרחיש זה הגדירו את הדרישה בצומת הזורם לספיקה המרבית שנמדדה, ואת הדרישה בכל שאר הצמתים ל-0.';
$ec_lang['lpn_scenario_preset_average_day']='4. יום ממוצע';
$ec_lang['lpn_scenario_preset_average_day_tip']='מכפיל דרישה 1: כל דרישה כפי שהוזנה, הנחשבת לדרישת יום ממוצע.';
$ec_lang['lpn_scenario_preset_max_day']='5. יום מרבי';
$ec_lang['lpn_scenario_preset_mult_tip']='מכפיל דרישה של {mult} פעמים היום הממוצע, ערך זמני. רוב המערכות נמצאות בין {lo} ל-{hi} (National Research Council, 2006). קבעו את הערך עבור המערכת שבמודל בהגדרות, חישוב, הידראוליקה, מכפיל דרישה.';
$ec_lang['lpn_scenario_preset_peak_hour']='6. שעת שיא';
$ec_lang['lpn_delete_drops_overrides']='מחיקת אלמנט זה מוחקת גם את הערכים המותאמים שלו בתרחישים ({n}). להמשיך?';
$ec_lang['lpn_push_base_only']='פעולה זו משנה את השרטוט עצמו, כך שניתן לבצע אותה רק ב-{base}. עברו ל-{base} ונסו שוב.';
$ec_lang['lpn_field_active']='פעיל?';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_active_tip']='בטלו את הסימון בתיבה זו כדי להשאיר את האלמנט בשרטוט אך מחוץ לרשת: הוא משורטט באפור והפותר מתעלם ממנו. בתרחיש, כך צינור הופך לפעיל או ללא פעיל.';
// ---- Task 412: a Base-wide property SAYS it is Base-wide ----
// Shown only inside a scenario, on the rows that have no "Only in this scenario" box, so the two
// states are read the same way. Before this, a Base-wide row was announced by an ABSENCE, and an
// absence cannot be told from an oversight (Tom, 2026-08-17: "How do they know, other than trial
// and error, that position applies to all?"). Static text, never a permanently-unticked box.
// Carries the sentence Task 338 owes: the drawing belongs to the network, not to the scenario.
// A scenario is a set of water values; two scenarios of one network must look the same, or you
// cannot compare them.
$ec_lang['lpn_settings_emitter_exponent']='מעריך ממטיר';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_emitter_exponent_tip']='המעריך במשוואת המטפטף של EPANET עבור ממטירים ודליפות: ספיקה = מקדם × לחץ בחזקת מעריך זה. הוא משפיע על התוצאות רק בצמתים בעלי מקדם מטפטף.';
// The Settings panel's Computation section (Tom, 2026-08-10). "Computation", not "Solver": what the
// two rows under it decide is the arithmetic the user gets, and "solver" names the internals.
$ec_lang['lpn_elev_dem_sample']='קריאת DEM';
$ec_lang['lpn_elev_dem_sample_tip']='קורא את הרום של ה-DEM בצומת זה ומציג אותו למטה. שום דבר בתיבת הרום אינו משתנה. הרזולוציה האופקית של ה-DEM היא כ-30 מ׳ ברוב כדור הארץ, ומדויקת יותר במקומות שיש בהם נתונים טובים יותר.';
$ec_lang['lpn_elev_dem_use']='שימוש ב-DEM';
$ec_lang['lpn_elev_dem_use_tip']='מכניס את הרום של ה-DEM בצומת זה לתיבת הרום שלמעלה, במקום מה שכתוב בה. הוא קורא את ה-DEM תחילה אם עוד לא נקרא. ביטול פעולה אחד מחזיר אותו למקומו.';
$ec_lang['lpn_elev_dem_none']='ל-DEM אין רום עבור צומת זה.';
$ec_lang['lpn_elev_dem_said']='רום DEM מ-Mapbox: {v} {u}.';
$ec_lang['lpn_settings_elev_source']='מקור הרום';
$ec_lang['lpn_settings_elev_source_tip']='דיוק Mapbox DEM בשנת 2026, אופקי ואחר כך אנכי: 1–10 מ׳ ופחות מ-1 מ׳ בארצות הברית, 2–10 מ׳ ו-1–3 מ׳ באירופה וביפן, 30 מ׳ ו-10–16 מ׳ בעולם כולו, ו-90 מ׳ ויותר מ-16 מ׳ בקטבים.';
$ec_lang['lpn_settings_elev_source_typed']='ערך מוקלד';
$ec_lang['lpn_settings_elev_source_dem']='DEM של Mapbox';
$ec_lang['lpn_settings_accuracy']='דיוק';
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
$ec_lang['lpn_settings_default_is']='ברירת המחדל היא {n}.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_accuracy_tip']='גבול ההתכנסות שהפותר חייב להגיע אליו לפני שהוא עוצר, נמדד כשינוי הכולל בספיקה מניסיון אחד לבא אחריו, חלקי הספיקה הכוללת בקישורים. מספר קטן יותר מדויק יותר ונמשך זמן רב יותר.';
$ec_lang['lpn_settings_specific_gravity']='צפיפות סגולית';
// **THE PASHTO COLLISION THIS ANSWERS IS REAL AND IS INSIDE PASHTO** (sprint 584-wave1). ps renders
// this key with the word غلظت, which carries BOTH viscosity/thickness AND concentration -- so it
// collided with the word the same sprint used for lpn_result_concentration, on the same screen.
// Tom approved a synonym on 2026-09-06. **HIS FIRST WORDING WAS 'Relative rate of diffusion' and it
// is NOT what shipped**: that is diffusivity, and this key is viscosity. He was given a friction
// entry that quoted a translator's mistaken description of the key without anyone checking it
// against this file -- so the note below says what the number IS and what it is NOT, because two
// separate readers have now reached for a transport coefficient on a fluid property.
$ec_lang['lpn_settings_trials']='מספר איטרציות מרבי';
$ec_lang['lpn_settings_trials_tip']='מספר האיטרציות המרבי לפני שהפותר עוצר ברשת שאינה מתכנסת.';
// **THE REST OF EPANET'S HYDRAULIC OPTIONS GET A ROW EACH** (Tom, 2026-08-29: *"every setting from
// EPANET must be added and implemented unless research says otherwise"*). Written in OUR words and
// not EPANET's -- there is no "Unbalanced" or "DampLimit" on the page, because a name only a person
// who already reads .inp files can parse teaches nobody anything.
//
// **EACH TIP SAYS WHICH SOLVER READS THE BOX, AND THAT IS THE LOAD-BEARING SENTENCE.** These five
// act inside EPANET's iteration and the built-in solver has no equivalent term, so a user who does
// not know which engine is answering cannot tell a control that did nothing from a setting that had
// no effect. Saying it in the tip is cheaper than a second Settings section, and honest.
$ec_lang['lpn_settings_unbalanced']='אם אינו מתכנס';
$ec_lang['lpn_settings_unbalanced_tip']='הפעולה לרשת שמיצתה את האיטרציות שלה ועדיין לא התכנסה. מתן איטרציות נוספות מביא לעיתים קרובות להתכנסות. עצירה מדווחת על האיטרציה האחרונה כפי שהיא, שאינה פתרון.';
$ec_lang['lpn_settings_unbalanced_continue']='אפשרו איטרציות נוספות';
$ec_lang['lpn_settings_unbalanced_stop']='עצרו ודווחו על האיטרציה האחרונה';
$ec_lang['lpn_settings_unbalanced_trials']='איטרציות נוספות לפני דיווח';
$ec_lang['lpn_settings_unbalanced_trials_tip']='מספר האיטרציות הנוספות המותרות לאחר מיצוי המקסימום שלמעלה, לפני שהאיטרציה האחרונה מדווחת.';
$ec_lang['lpn_settings_head_error']='מגבלת שגיאת עומד';
$ec_lang['lpn_settings_head_error_tip']='בדיקה נוספת שהפותר חייב לעבור לפני שהוא עוצר: שגיאת העומד הגדולה ביותר שנותרה בכל צינור בודד. אפס פירושו לא להחיל בדיקה זו. רק פותר EPANET קורא תיבה זו.';
$ec_lang['lpn_settings_flow_change']='מגבלת שינוי ספיקה';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_flow_change_tip']='בדיקה נוספת שהפותר חייב לעבור לפני שהוא עוצר: השינוי המרבי בספיקה של כל צינור בודד מאיטרציה אחת לבאה אחריה. אפס פירושו לא להחיל בדיקה זו. רק פותר EPANET קורא תיבה זו.';
$ec_lang['lpn_settings_damp_limit']='ריסון מתחיל ב';
$ec_lang['lpn_settings_damp_limit_tip']='הדיוק שבו הפותר מתחיל לנקוט צעדים קטנים יותר, מה שיכול לעזור לרשת מתנדנדת להתכנס. אפס פירושו שהפותר לעולם אינו מרסן. רק פותר EPANET קורא תיבה זו.';
$ec_lang['lpn_settings_option_unset']='לא צוין';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_demand_multiplier_tip']='מקדם יחיד המוחל בבת אחת על כל הדרישות ברשת. לכל תרחיש יכול להיות ערך נפרד, ולכן אפשר ליצור יום ממוצע, יום מרבי או שעת שיא בשינוי הגדרה זו בלבד.';
$ec_lang['lpn_settings_engine_native']='השתמש בפותר המובנה במידת האפשר';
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
$ec_lang['lpn_settings_engine_native_tip']='סמנו כדי להשתמש בפותר המובנה. אחרת נעשה שימוש בפותר EPANET של ה-EPA של ארצות הברית. הפותר המובנה מריץ כל רשת שהעמוד בונה, כולל סימולציה על פני תקופת זמן וניתוח EPANET-MSX, ושורת המצב מציינת באיזה פותר נעשה שימוש. קלט ש-EPANET אינו מקבל אינו מתקבל גם בפותר המובנה, ושורת המצב מדווחת עליו. בפעם הראשונה שמשתמשים בפותר EPANET מורדים כ-650 KB, והם נשמרים במכשיר זה.';
$ec_lang['lpn_engine_loading']='טוען את פותר EPANET…';
$ec_lang['lpn_engine_failed']='לא ניתן היה לטעון את פותר EPANET. מציג את הפותר המובנה במקום.';
$ec_lang['lpn_engine_failed_why']='{reason} מוצג הפותר המובנה במקום.';
// Said out loud, never silently: the user picked the built-in solver and this network was sent to
// the EPANET solver anyway, because it holds a valve the built-in solver does not calculate. The
// setting is not changed, so removing the valve puts the page straight back on the chosen engine.
$ec_lang['lpn_unit_unknown']='שרטוט זה קובע יחידה שעמוד זה אינו תומך בה: {unit}. כל הערכים נשמרים ומוצגים בדיוק כפי שיובאו, ודבר לא שונה. אי אפשר לחשב דבר עד שהיחידה תיתמך, מפני שמקדם ההמרה שלה אינו ידוע.';
$ec_lang['lpn_engine_manning_note']='הערה: עם חספוס Manning,‏ EPANET מעגל את הקבוע במשוואת Manning, כך שאובדן הלחץ יוצא נמוך בכ-0.6% מהצורה המדויקת.';
// ---- EPANET said no (ROADMAP Task 471) -------------------------------------------------------
// Three sentences for three different facts, on the model of lpn_unit_unknown: what would not
// happen, what the solver itself objected to, and where the numbers on screen actually came from.
// A user told only the first goes looking for a broken pipe; a user told none of them -- which is
// what shipped until now -- reads our own solver's answer as EPANET's.
$ec_lang['lpn_engine_refused']='פותר EPANET דחה רשת זו, ולכן ההרצה לא התחילה.';
// {message} is EPANET's own text and is NOT translated: it names what the solver choked on, which
// is the only part a user can act on, and nothing of ours could reconstruct it.
$ec_lang['lpn_engine_refused_why']='הודעת פותר EPANET: {message}';
$ec_lang['lpn_engine_refused_fallback']='המספרים על המסך הגיעו מהפותר המובנה במקום זאת.';
// A run EPANET started and could not finish, for example when a tank empties and the junctions it
// fed have no other source (Error 110). {time} is the run time it stopped at, H:MM.
$ec_lang['lpn_time_run_stopped']='הרצת EPANET נכשלה ב-{time}, ולכן אין לה תוצאות. הדוח ”הרצה: דוח” מסביר מדוע.';
$ec_lang['lpn_time_stat_stopped']='{statistic} אינו מוצג: ההרצה נעצרה לפני סוף התקופה.';
$ec_lang['lpn_time_stopped_no_quality']='לא חושבו תוצאות איכות מים, מפני שניתוח האיכות מתחיל אחרי שההרצה ההידראולית מסתיימת.';
$ec_lang['lpn_energy_stopped']='הרצת EPANET נעצרה לפני סוף התקופה, ולכן לא חושבו תוצאות אנרגיית משאבות.';
$ec_lang['lpn_time_run_stopped_kept']='הרצת EPANET נעצרה ב-{time}. התוצאות מוצגות עד {solved}, התקופה האחרונה שנפתרה, ואחריה לא מוצגות תוצאות. הדוח ”הרצה: דוח” מסביר מדוע.';
// Why a stopped run stopped, read from EPANET's own run report (R-402). {link} is the link EPANET
// had just closed, {tank} the tank at one end of it, {nodes} the ids of the nodes EPANET then could
// not solve for, comma-separated. Follows lpn_time_run_stopped or lpn_time_run_stopped_kept.
$ec_lang['lpn_time_run_cut_off']='EPANET סגר את {link} ואז לא הצליח לפתור עבור {nodes}.';
$ec_lang['lpn_time_run_cut_off_full']='מכל {tank} היה מלא, ולכן EPANET סגר את {link} כדי למנוע כניסת מים אליו, ואז לא הצליח לפתור עבור {nodes}. זה יכול לקרות כשאין מים שיוצאים ממכל מלא, כמו כשכל הדרישות אפס. דרישה גדולה מעט מאפס, או מפלס מכל נמוך מעט מהמרבי, מונעים זאת.';
$ec_lang['lpn_time_run_cut_off_empty']='מכל {tank} היה ריק, ולכן EPANET סגר את {link} כדי למנוע ממנו להתרוקן עוד, ואז לא הצליח לפתור עבור {nodes}.';
// The run's own version of that last sentence: a period run has a moment and a tank level to name,
// and a one-moment solve does not, which is where the shared label stops.
$ec_lang['lpn_time_run_fell_back']='המספרים על המסך הגיעו מהפותר המובנה. הוא פותר רגע אחד בכל פעם, ולכן זו הרשת ב-{time} בלבד, כאשר כל מכל במפלס ההתחלתי שלו.';
// ---- controls we could not use (ROADMAP Task 466) ---------------------------------------------
// A control naming an element that is no longer drawn has to be left out -- EPANET rejects the
// whole network over one of them -- and {ids} names which, because "a control was ignored" with
// nothing to point at leaves the user reading every sentence they ever wrote.
// Edited by TGH 2026-09-07
$ec_lang['lpn_control_dangling_note']='בקרות אלה קוראות בשם אלמנט שאינו עוד בפרויקט זה, ולכן הן הושמטו: {ids}';
$ec_lang['lpn_control_unreadable_note']='בקרות אלה לא היה ניתן לקרוא, ולכן הן הושמטו: {ids}';
$ec_lang['lpn_control_inactive_note']='הבקרות האלה מפנות לאלמנט שאינו פעיל בתרחיש זה, ולכן מתעלמים מהן בריצה שלו: {ids}';
$ec_lang['lpn_rule_inactive_note']='הכללים האלה מפנים לאלמנט שאינו פעיל בתרחיש זה, ולכן מתעלמים מהם בריצה שלו: {ids}';
$ec_lang['lpn_rule_dangling_note']='כללים אלה מפנים לאלמנט שאינו עוד בפרויקט זה, ולכן הם הוזנחו בהרצה זו: {ids}';
$ec_lang['lpn_rule_unreadable_note']='לא ניתן היה לקרוא כללים אלה, ולכן הם הוזנחו בהרצה זו: {ids}';
$ec_lang['lpn_settings_text_size']='גודל טקסט (פיקסלים)';
// Symbols (node circles, pipe width, flow arrows, vertex handles) are sized as a MULTIPLE of the
// text size rather than in their own units (Tom, 2026-07-30), so one number changes how big
// everything on the map is and symbols follow the text into map-vs-screen units automatically.
$ec_lang['lpn_settings_symbol_size']='גודל סמל (פיקסלים)';
$ec_lang['lpn_settings_link_width']='רוחב קו הקישור (פיקסלים)';
// Task 549: turning the flow arrows off. "Flow direction" is the profession's own phrase and
// EPANET's own display option, so it is named rather than explained; the tip carries the two things
// the label cannot say, which are that the arrows only appear once there are results and that the
// setting travels with the project.
$ec_lang['lpn_settings_show_arrows']='חצי כיוון זרימה';
$ec_lang['lpn_settings_show_arrows_tip']='ציור חץ על כל צינור המראה לאיזה כיוון המים זורמים. החצים מופיעים לאחר הרצה, וכיבוים משאיר את התוצאות ללא שינוי.';
$ec_lang['lpn_settings_align_labels']='יישר תוויות קישורים לאורך קו הקישור';
$ec_lang['lpn_settings_readability_bias']='מעלות משמאל לאנך לפני שתווית מתהפכת';
$ec_lang['lpn_settings_readability_bias_tip']='הפוך תווית כדי לשמור עליה זקופה כאשר היא נוטה יותר ממספר המעלות הזה משמאל לאנך.';
$ec_lang['lpn_settings_mask_labels']='רקע אטום מאחורי תוויות';
$ec_lang['lpn_settings_text_halo']='רוחב הילת הטקסט (אחוז מגודל הטקסט)';
$ec_lang['lpn_settings_text_halo_tip']='רוחב המסגרת האטומה מאחורי טקסט במפה, באחוז מגודל הטקסט. חל כשהאפשרות רקע אטום מאחורי תוויות פועלת.';
// Task 408: dragging a label away from its node draws a leader line, and this pulls that line onto
// a round angle when the drag comes close to one. The values are numbers and the degree sign, which
// need no translation; "Off" borrows lpn_settings_legend_off, the same word for the same idea.
// **NOT "snap to grid"** -- nothing here snaps to a grid of positions, and a reader who has used a
// drawing program would expect exactly that from those words.
$ec_lang['lpn_settings_leader_snap']='הצמדת קווי מוביל לזוויות קבועות';
// Edited by TGH 2026-09-07
// **THE LABELING THRESHOLD** (Tasks 669 and 705). The row's name is Tom's own wording from the
// Task 705 restorations. Its capture button reuses lpn_settings_label_use_view, the customer
// row's key, because it is the same button doing the same thing. The placeholder is the only place
// on screen that says what a blank box means. The length unit is shown beside the box at run time.
$ec_lang['lpn_settings_label_max_width']='הצגת תוויות כשהתקריב מגיע לרוחב מפה זה או פחות';
// **NO LONGER SAYS ANYTHING ABOUT SYMBOL SIZE** (Task 705, Tom, 2026-09-22: *"I'd prefer not to have
// two rules"*, removing the "piggyback" where a blank box here also decided where symbols stopped
// growing). That rule now lives entirely in lpn_settings_symbol_cap_tip below.
// **0 IS NEVER, IN THE CUSTOMER TIP'S OWN WORDING** (2026-09-23, replacing "Thematic map
// (colors only)"). See lpn_labels_customer_width_tip above for the pattern this follows.
// **LAST SENTENCE REMOVED** (Tom, 2026-09-23 (c): "similar to the all labels tip, but with the
// last sentence removed since it's misleading") -- "Text you placed yourself stays, and your label
// choices are kept either way" implied this row decides what survives, which it does not.
$ec_lang['lpn_settings_label_max_width_tip']='התוויות מצוירות רק כאשר תצוגת המפה ברוחב זה או צר יותר. השאירו את התיבה ריקה כדי לצייר אותן בכל תקריב. הקלידו 0 כדי לעולם לא לצייר תווית, בכל תקריב.';
// **"ALWAYS SHOW", NOT "ALWAYS SHOW LABELS"** (Tom, 2026-09-23 (a)) -- shared as the placeholder
// for both the all-labels row above and the customer row (lpn_labels_customer_width_tip's row),
// so a word this generic does not need "labels" or "customer labels" to say what a blank box means.
$ec_lang['lpn_settings_label_always']='הצג תמיד';
// **THE ONE MAXIMUM-SYMBOL-SIZE RULE** (Task 705, his own wording, 2026-09-22: *"Prevent nodes from
// scaling larger than __ times the length of the __ percentile pipe"*). Split across three keys
// because the row holds two number boxes; the row label is the leading fragment, `_mid` sits
// between the boxes and `_post` follows the second one (which is shown as a percentage, so "20"
// reads as "20% percentile pipe").
$ec_lang['lpn_settings_symbol_cap_sentence']='מניעת גדילת צמתים לגודל גדול מ- {n}  פעמים מהאורך באחוזון ה- {p} של הצינורות';
$ec_lang['lpn_settings_symbol_cap_tip']='צמתים מפסיקים לשמור על גודלם במסך כאשר קוטרם במפה יגיע למספר הפעמים הזה של אורך הצינור באחוזון זה מתוך כל אורכי הצינורות ברשת. מעבר לנקודה זו במפה, צמתים, צינורות וסמלים אחרים מתכווצים על המסך כשמתרחקים. מאגרים ומכלים הם היוצא מן הכלל ושומרים על גודלם במסך בכל תקריב.';
// Fading the symbols (not the labels) is a LAYOUT aid: it lets a backdrop aerial or plan show
// through the network while you place nodes on top of it (Tom, 2026-07-30).
$ec_lang['lpn_settings_symbol_opacity']='אטימות סמל (0 עד 1)';
// The counterpart control: fade the backdrop image so a busy or dark one stops swallowing the
// network drawn over it (Tom, 2026-07-30).
$ec_lang['lpn_settings_backdrop_opacity']='אטימות תמונת רקע (0 עד 1)';
// Task 617: a display-time filter on the street or satellite tiles only; the drawing and the credit are untouched.
$ec_lang['lpn_settings_basemap_style']='סגנון מפת הבסיס';
$ec_lang['lpn_basemap_style_normal']='רגיל';
$ec_lang['lpn_basemap_style_muted']='עמום';
$ec_lang['lpn_basemap_style_faded']='דהוי';
$ec_lang['lpn_basemap_style_grayscale']='גווני אפור';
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
$ec_lang['lpn_settings_legend_position']='מיקום מקרא התוויות';
// ROADMAP Task 529. Tom, 2026-08-25, after a phone session: *"one of the legend placement options
// must be 'Off'... Especially the labels legend. With all the control we have given the user, the
// legend is of less value now compared to when we were distinguishing coloured numbers."*
// It sits in the placement dropdown, not beside it as a checkbox, because where the box goes and
// whether it goes anywhere are one decision.
$ec_lang['lpn_settings_legend_off']='ללא';
// Split from `lpn_settings_legend_off` 2026-09-02 (Task 573 Wave 0). One key served a legend
// POSITION list and a leader-snap ANGLE list; English 'Off' covers both and Spanish does not
// (Ninguno for a position, Desactivado for a switch), so one of the two selects was going to be
// wrong in most of the 26.
$ec_lang['lpn_settings_snap_off']='כבוי';
$ec_lang['lpn_settings_legend_top_left']='למעלה משמאל';
$ec_lang['lpn_settings_legend_top_right']='למעלה מימין';
$ec_lang['lpn_settings_legend_middle_left']='באמצע משמאל';
$ec_lang['lpn_settings_legend_middle_right']='באמצע מימין';
$ec_lang['lpn_settings_legend_bottom_left']='למטה משמאל';
$ec_lang['lpn_settings_legend_bottom_right']='למטה מימין';
$ec_lang['lpn_settings_color_node_field']='צבע צומת';
$ec_lang['lpn_settings_color_link_field']='צבע צינור';
$ec_lang['lpn_settings_color_ramp']='ערכת צבעים';
$ec_lang['lpn_settings_color_credits']='קרדיטים';
$ec_lang['lpn_color_ramp_epanet']='כחול לאדום (EPANET)';
$ec_lang['lpn_color_ramp_viridis']='סגול לצהוב (קל יותר להבחין בין צבע לצבע)';
$ec_lang['lpn_color_ramp_gray']='אפור בהיר לכהה';
$ec_lang['lpn_settings_color_reverse']='הפוך את סדר הצבעים';
$ec_lang['lpn_color_none']='ללא צבע';
$ec_lang['lpn_settings_color_key_position']='מיקום מקרא הצבעים';
$ec_lang['lpn_settings_color_breaks']='גבולות רצועות הצבע';
$ec_lang['lpn_settings_color_equal_intervals']='מרווחים שווים';
$ec_lang['lpn_settings_color_equal_counts']='כמויות שוות';
$ec_lang['lpn_settings_color_no_values']='אין עדיין ערכים לעבוד מהם. פתרו את הרשת תחילה.';
$ec_lang['lpn_confirm_restore_defaults']='לאפס את כל ההגדרות (קידומות מזהה, ערכי התחלה, הגדרות פותר, מראה המפה, מיקום המקרא, ותוויות גלויות) לערכיהן המקוריים? הרשת שלכם אינה משתנה. ההגדרות שייכות לפרויקט הפתוח, כך שהפרויקטים האחרים שלכם שומרים על שלהם.';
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
$ec_lang['lpn_settings_wipe_btn']='התחילו מחדש';
$ec_lang['lpn_confirm_wipe']='להתחיל מחדש, ולמחוק הכול ששמור עבור עמוד זה: כל פרויקט, כל תמונת רקע, כל ההגדרות, ובחירות היחידות שלכם? העמוד ייטען מחדש בדיוק כפי שמבקר חדש לגמרי היה רואה אותו. לא ניתן לבטל פעולה זו.';

// Share this calculation (ROADMAP Task 228). template_share_link and template_share_copied were
// RETIRED in Task 438 Wave 0: the duplicate control under the Printable Title is gone, the
// navbar's calc_copy_link is the only way to copy a link, and two labels for one behaviour would
// have invited 26 translators to invent a distinction the code does not have. This one survives
// because lib/Menus.lib.php still reads it for the manual-copy box.
$ec_lang['template_share_manual']='העתיקו קישור זה:';

// Extended-period simulation: the clock, the run, and the control that steps through it
// (ROADMAP Task 248 and its 248.01 child). The seven settings keep EPANET's own names, because a
// reader who has used EPANET recognises them and a reader who has not is no worse off for a plain
// two-word phrase. Times are written the way EPANET writes them, so the tip has to say that a
// plain number means hours.
$ec_lang['lpn_time_menu']='זמן';
// lpn_time_menu_tip was DELETED on 2026-09-08 (Tom: "Time menu tip: Delete."). It named the bottom
// pane's Time tab, that tab is gone, and it had been supplied to pageConfig and read by nothing
// since. Removed from all 27 language files and from the pageConfig supply in the same pass.
$ec_lang['lpn_time_duration']='משך ריצה כולל';
$ec_lang['lpn_time_hyd_step']='צעד זמן הידראולי';
$ec_lang['lpn_time_pattern_step']='צעד זמן תבנית';
$ec_lang['lpn_time_pattern_start']='זמן התחלת תבנית';
$ec_lang['lpn_time_report_step']='צעד זמן דיווח';
$ec_lang['lpn_time_report_start']='זמן התחלת דיווח';
$ec_lang['lpn_time_clock_start']='שעון בהתחלה';
$ec_lang['lpn_time_statistic']='סטטיסטיקה';
$ec_lang['lpn_time_stat_none']='ללא';
$ec_lang['lpn_time_stat_averaged']='ממוצע';
$ec_lang['lpn_time_stat_minimum']='מינ׳';
$ec_lang['lpn_time_stat_maximum']='מקס׳';
$ec_lang['lpn_time_stat_range']='טווח';
$ec_lang['lpn_time_clock_day']='יום {day},‏ {clock}';
$ec_lang['lpn_time_format_tip']='כתבו זמן כשעות ודקות, כמו 2:30. מספר פשוט פירושו שעות, כך ש-8 הוא שמונה שעות. חצי שעה הוא 0:30.';
$ec_lang['lpn_time_running']='מריץ את הסימולציה על פני תקופת זמן.';
// lpn_time_no_engine says "connect to the internet", which is true only offline. For the other causes
// of a failed extended period run the same note ends in {reason}, one of the three sentences below.
$ec_lang['lpn_time_engine_fetch_failed']='הורדת פותר EPANET נכשלה. טענו את העמוד מחדש כדי לנסות שוב; ייתכן שחומת אש, שרת proxy או תוסף דפדפן חוסמים אותה.';
$ec_lang['lpn_time_engine_start_failed']='הדפדפן סירב להפעיל את פותר EPANET. ייתכן ש-WebAssembly כבוי בגלל הגדרת אבטחה או תוסף.';
$ec_lang['lpn_time_engine_run_failed']='הרצת EPANET נכשלה. זהו פגם בעמוד זה; השתמשו בקישור {wrong} כדי לדווח עליו.';
$ec_lang['lpn_time_slider']='זמן סימולציה שחלף';
$ec_lang['lpn_time_no_period']='לפרויקט זה אין סימולציה על פני תקופת זמן מוגדרת, כך שיש רגע אחד בלבד להצגה. הגדירו זמן ריצה כולל בהגדרות, חישוב, זמן כדי להריץ סימולציה על פני תקופת זמן.';
$ec_lang['lpn_time_first']='עבור להתחלה';
$ec_lang['lpn_time_prev']='צעד אחורה';
$ec_lang['lpn_time_play']='הפעל';
$ec_lang['lpn_time_play_tip']='הפעל אנימציה';
$ec_lang['lpn_time_pause_tip']='השהה אנימציה';
$ec_lang['lpn_time_pause']='השהה';
$ec_lang['lpn_time_next']='צעד קדימה';
$ec_lang['lpn_time_last']='עבור לסוף';
$ec_lang['lpn_time_tank']='מכל';
$ec_lang['lpn_time_level']='מפלס מים';
$ec_lang['lpn_time_run']='חשב';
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
$ec_lang['lpn_time_run_done']='ההרצה הסתיימה. זמני דיווח: {frames}. זמן שחלף: {secs} שנ׳.';
$ec_lang['lpn_time_runbox_hide']='אל תציג תיבה זו שוב';
$ec_lang['lpn_settings_runbox']='הצג את תיבת התקדמות ההרצה';
$ec_lang['lpn_settings_runbox_tip']='תיבה המדווחת על ההתקדמות ועל תוצאת הרצה. כשהיא כבויה, הרצה שהסתיימה מציגה את אותו דבר בשורת המצב למשך מספר שניות. זו הגדרה של דפדפן זה, לא של הפרויקט.';
$ec_lang['lpn_time_run_failed']='ההרצה לא הסתיימה, ולכן אין תוצאות לזמנים המאוחרים יותר.';
$ec_lang['lpn_time_run_report']='הרצה: דוח';
$ec_lang['lpn_time_run_report_copied']='הועתק';
$ec_lang['lpn_time_run_report_tip']='הדוח ש-EPANET כתב עבור ההרצה האחרונה, מילה במילה: האם התכנסה, וכל אזהרה. הטקסט נוצר על ידי פותר EPANET ולא על ידי עמוד זה.';

$ec_lang['lpn_time_speed']='מהירות';
$ec_lang['lpn_time_speed_tip']='מהירות ניגון';

// ---- The Settings box (ROADMAP Task 441) ----------------------------------------------------
// One box for everything that belongs to the whole project: Labels, Settings, Time and Coloring,
// with an index down the left and a search across the top. The section titles are not new keys --
// each borrows the name it already had (lpn_tool_labels, lpn_tool_settings, lpn_time_menu,
// lpn_settings_colors), so the box cannot drift from the doors that open it.
$ec_lang['lpn_settings_search']='חיפוש הגדרות';
// **AND-OF-WORDS, STATED AS SUCH** (Tom, 2026-09-23 (g): "can Settings filter work as an AND word
// search? I think it currently works as an entire string search."). It did -- filterSetboxContainer()
// tested the whole typed string as one substring. It now splits on whitespace and requires every
// word somewhere in a row's own searchable text (setboxUnitText()'s name+tip+aria-label+placeholder
// join), so "zoom label" finds a row without either word next to the other. His own sentence is the
// tip, verbatim.
$ec_lang['lpn_settings_search_tip']='הקלידו מילה אחת או כמה מילים כדי לראות הגדרות המזכירות את כולן.';
$ec_lang['lpn_settings_no_match']='אין הגדרה המזכירה מילה זו.';
// The grab strip between the two panes (ROADMAP Task 576). An aria-label, so it is a NAME rather
// than an instruction: what the control adjusts, not how to operate it.
$ec_lang['lpn_setbox_divider']='רוחב רשימת קטע ההגדרות';
$ec_lang['lpn_rpane_empty']='שום דבר אינו מעוגן כאן עדיין. כל מה ששייך לפרויקט כולו נמצא בהגדרות.';
$ec_lang['lpn_time_settings_open']='הגדרות זמן';

// ---- The Settings box's four categories (ROADMAP Task 441, restructured) ---------------------
// Tom, 2026-08-18, using the box for the first time: the four sections it opened with were the
// four panels it had absorbed, which is a history rather than a structure. These are his own
// groupings. THERE IS NO SECTION CALLED "SETTINGS": the box is Settings, so nothing inside it
// repeats the word.
// "Symbology" is the standard word -- QGIS, ArcGIS and Bentley all use it -- and covers both the
// colour a value is drawn in and the label printed beside it.
// "Hydraulics" is EPANET's own name for the friction-method/accuracy/engine group, which also
// leaves room for its siblings (Quality, Reactions) as they arrive.
$ec_lang['lpn_settings_sec_symbology']='הדמיה';
$ec_lang['lpn_settings_sec_assets']='אלמנטים';
$ec_lang['lpn_settings_sec_calculation']='חישוב';
// ROADMAP Task 247. A customer label's CONTENT is the node rows above it (Tom: "Customer labels
// would follow Node styles"), so this section has one control and no checkboxes: how close the
// view has to be before a service is worth lettering.
$ec_lang['lpn_settings_sym_customer']='לקוח';
$ec_lang['lpn_labels_customer_note']='תווית לקוח מציגה את הערכים המסומנים כאן. היא מצוירת באותו גודל טקסט כמו כל תווית אחרת על המפה.';
// **THE ROW NAME IS lpn_settings_label_max_width NOW, NOT A KEY OF ITS OWN** (Tom, 2026-09-23:
// "Make the Customer labels and All labels zoom limits settings interfaces identical... Both to
// say 'Show labels when zoomed to this map width or less'"). KEY DELETED: lpn_labels_customer_width
// -- nothing renders it and nothing checks it; it was untranslated in every other language, so
// deleting it costs no translation. The tip stays its own key, since its WORDS differ from the
// all-labels tip (this row's own gate, plus the (e) qualifier that the all-labels limit wins).
$ec_lang['lpn_labels_customer_width_tip']='תוויות לקוחות מצוירות רק כאשר תצוגת המפה ברוחב זה או צר יותר. השאירו את התיבה ריקה כדי לצייר אותן בכל תקריב. הקלידו 0 כדי לעולם לא לצייר תווית לקוח, בכל תקריב. אין לכך השפעה אם הערך גדול מההגדרה הדומה עבור כל התוויות.';
// ROADMAP Task 247. The capture button beside the width above (Tom, 2026-09-19: "Widest view: Add a
// 'Use current view' button like the other one we restored in a different branch."). The SAME key
// name and the same words as that control, deliberately: it is one idea and a reader who has met it
// once must not have to learn a second wording for it.
$ec_lang['lpn_settings_label_use_view']='שימוש בתצוגה הנוכחית';
$ec_lang['lpn_settings_page']='עמוד';
$ec_lang['lpn_saved_project']='נשמר עם הפרויקט';
$ec_lang['lpn_saved_browser']='נשמר בדפדפן זה';
$ec_lang['lpn_saved_session']='לא נשמר';
$ec_lang['lpn_settings_hydraulics']='הידראוליקה';
$ec_lang['lpn_settings_quality']='איכות מים';
$ec_lang['lpn_settings_quality_track']='פרמטר איכות';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_quality_track_tip']='בחרו מה ההרצה צריכה לעקוב אחריו דרך הצינורות: כמה זמן המים נמצאים במערכת, מהיכן הם הגיעו, או חומר כימי המגיב תוך כדי מעבר. רק החומר הכימי זקוק למקדמים.';
$ec_lang['lpn_settings_quality_source']='צומת מעקב';
$ec_lang['lpn_settings_quality_source_tip']='הצומת שהמים שלו מוקבים. כל צומת אחר מציג לאחר מכן את חלק המים שלו שהגיע מאותו צומת.';
$ec_lang['lpn_quality_none']='ללא';
$ec_lang['lpn_quality_trace']='מעקב מקור';
$ec_lang['lpn_quality_chemical']='חומר כימי שמגיב';
$ec_lang['lpn_quality_needs_run']='איכות המים נישאת לאורך הצינורות תוך כדי מעבר המים, ולכן היא דורשת סימולציה על פני תקופת זמן: מנוע EPANET וזמן ריצה כולל. הגדירו זמן ריצה כולל תחת זמן, ולאחר מכן לחצו על כפתור חשב.';
// **THE CHEMICAL / REACTION MODE** (ROADMAP Task 566, dev/water-quality.md). EPANET's own words
// throughout: bulk and wall reaction coefficient, initial quality, concentration. The unit of a
// concentration is TEXT the document states beside the chemical name and is never converted, which
// is why there is no unit family and no unit key here.
// R-323: "Our interface is very clear that these don't matter to the calculations. But
// explanation aside, our interface is arguably less friendly than EPANET because they have a
// dropdown for Mass Units ... and they don't 'require' the chemical name." Split into a name (this
// key) and a Mass units dropdown (lpn_quality_mass_units) below, matching EPANET's own Parameter
// and Mass Units fields; the name is optional, exactly as EPANET's own is.
$ec_lang['lpn_quality_chemical_name']='חומר כימי ויחידות';
$ec_lang['lpn_quality_chemical_name_tip']='החומר הכימי שאחריו עוקבים, למשל כלור. השאירו ריק כדי להשתמש בתווית ברירת המחדל של EPANET, Chemical. מוצג בדוחות, אך אינו משמש בחישובים.';
$ec_lang['lpn_quality_mass_units']='יחידות מסה';
$ec_lang['lpn_quality_mass_units_tip']='חלק היחידות של רשומת האיכות, מתוך שתי הבחירות של EPANET.';
$ec_lang['lpn_quality_unit_ug']='µg/L';
// R-322: "Quality tolerance: I don't see this in our interface. Is it missing?" "Relative
// diffusivity: I don't see this in our interface. Is it missing?" Both were carried in the file
// and handed to the engine with no box to read or change them from; EPANET's own names and its own
// defaults (0.01 and 1.0), shown only for a chemical, which is all either one means anything to.
$ec_lang['lpn_quality_tolerance']='סבילות איכות';
$ec_lang['lpn_quality_tolerance_tip']='הפרש הריכוז שמתחתיו EPANET מתייחס לשתי מנות מים סמוכות כאל אחת. ריק משתמש בברירת המחדל של EPANET, 0.01.';
// R-323: "We could put it in Properties, Find, and Tables as '{chemical} concentration', and that
// would be very cool." One template, read by qualityLabel() everywhere a concentration is named.
$ec_lang['lpn_quality_named_concentration']='ריכוז {chemical}';
// R-349, the link half of R-323: linkQualityLabel()'s named-chemical case. A whole template
// ("Average" is never glued to lpn_quality_named_concentration's own string at render time).
$ec_lang['lpn_quality_named_avg_concentration']='ריכוז {chemical} ממוצע';
$ec_lang['lpn_quality_initial']='איכות התחלתית';
// Edited by TGH 2026-09-07
$ec_lang['lpn_quality_initial_tip']='כמות החומר הכימי בצומת זה כשההרצה מתחילה. מאגר שומר ערך זה לאורך כל ההרצה, וכך נקבעת בדרך כלל השארית היוצאת ממתקן טיהור. ריק פירושו 0.';
$ec_lang['lpn_result_concentration']='ריכוז';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_concentration_tip']='כמות החומר הכימי שנותרה בנקודה זו לאחר הובלה ותגובה. היחידות הן אלה שהוזנו עם שם החומר הכימי תחת הגדרות, חישוב, איכות מים.';
// **THE BOOSTER DOSE AND THE TANK MIXING MODEL** (ROADMAP Task 579), EPANET's `[SOURCES]` and
// `[MIXING]`. EPANET's own words throughout, and its own four source types and four mixing models,
// because an engineer choosing between them is choosing between real pieces of equipment and real
// tank behaviour. A source strength has no unit family for the same reason an initial quality has
// none: it is written in the units named beside the chemical, and nobody converts it.
$ec_lang['lpn_source_type']='סוג מקור';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_type_tip']='איזה סוג מנה צומת זה מחיל על המים העוברים בו. ריכוז מתייחס למים הנכנסים לרשת כאן כמגיעים בערך איכות המקור. מנת מסה מוסיפה מסת חומר כימי בכל דקה, לא משנה מה הספיקה. מנת נקודת יעד מרימה את הריכוז היוצא מצומת זה לערך איכות המקור ולא מעבר לכך. מנת מפצה-ספיקה מוסיפה את ערך איכות המקור לכל מה שכבר נמצא במים.';
// R-350: "Source type should default to none... it's ignored if Source Quality is blank." The
// disabled state's own word, shown only while the box beside it carries no quality.
$ec_lang['lpn_source_type_none']='ללא';
$ec_lang['lpn_source_type_concen']='ריכוז';
$ec_lang['lpn_source_type_mass']='מנת מסה';
$ec_lang['lpn_source_type_setpoint']='מנת נקודת יעד';
$ec_lang['lpn_source_type_flowpaced']='מנת מפצה-ספיקה';
$ec_lang['lpn_source_quality']='איכות המקור';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_quality_tip']='עוצמת המינון. בכל סוג מלבד מגבר מסה זהו ריכוז, ביחידות הנקובות לצד החומר הכימי תחת הגדרות, חישוב, איכות מים; במגבר מסה זהו ספיקת מסה לדקה. ריק פירושו ללא מקור חומר כימי, שווה ערך תפקודית ל-0.';
$ec_lang['lpn_source_pattern']='תבנית מקור';
$ec_lang['lpn_source_pattern_tip']='תבנית זמן המכפילה את המנה במהלך ההרצה, עבור מנה שאינה קבועה. ללא תבנית המנה זהה בכל צעד.';
$ec_lang['lpn_mixing_model']='מודל ערבוב';
$ec_lang['lpn_mixing_model_tip']='מודל של אופן ההתערבבות של המים שכבר נמצאים במכל עם המים הנכנסים. ערבוב מלא מערבב את כל המים הנכנסים מיידית עם נפח המכל כולו. ערבוב דו-תאי ממלא תחילה אזור כניסה ומעביר את הגלישה לאזור הראשי. זרימת פקק FIFO פורקת מים בסדר הגעתם. זרימת פקק LIFO מערמת אותם, כך שהמים האחרונים שנכנסו הם הראשונים שיוצאים. הבחירה משפיעה על גיל המים ועל השארית, לא על הלחץ או הספיקה.';
$ec_lang['lpn_mixing_mixed']='ערבוב מלא';
$ec_lang['lpn_mixing_2comp']='ערבוב דו-תאי';
$ec_lang['lpn_mixing_fifo']='זרימת פקק FIFO';
$ec_lang['lpn_mixing_lifo']='זרימת פקק LIFO';
$ec_lang['lpn_mixing_fraction']='שבר ערבוב';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mixing_fraction_tip']='החלק מנפח המכל שאזור הכניסה תופס, בין 0 ל-1. רק ערבוב דו-תאי משתמש בו. השאירו ריק וכל המכל הוא אזור הכניסה, וזו ההנחה של EPANET.';
$ec_lang['lpn_reaction_bulk']='מקדם תגובת גוף';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_bulk_tip']='תגובה בגוף המים (ראו עזרת EPANET), המשמשת לכל צינור ומכל שאין להם מקדם נפרד. מספר שלילי מפרק את החומר הכימי ומספר חיובי מגדיל אותו. ריק פירושו ללא תגובת גוף.';
$ec_lang['lpn_reaction_wall']='מקדם תגובת דופן';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_wall_tip']='תגובה בדופן הצינור, המשמשת לכל צינור שאינו נושא מקדם משלו. מספר שלילי מפרק את החומר הכימי. התגובה מסדר ראשון אלא אם קובץ EPANET שיובא קובע סדר אחר, כך שהמקדם הוא אורך ליום, כתוב ביחידת האורך של הפרויקט. תיבה ריקה פירושה ללא תגובת דופן.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_pipe_tip']='צינור זה בפני עצמו. השאירו ריק והצינור משתמש במקדם שנקבע לכל הרשת תחת הגדרות, איכות מים.';
// The tank's own coefficient. EPANET's Tank properties call it exactly this, and the popup it
// stands in is a tank's, so the word "tank" would only be said twice.
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_tank_tip']='תגובה במים המוחזקים במכל זה, כקצב ב-1/יום. מספר שלילי מפרק את החומר הכימי ומספר חיובי מגדיל אותו. מים שוהים במכל זמן ארוך בהרבה מאשר בכל צינור, ולכן לרוב כאן אובדת השארית. ריק פירושו שימוש במקדם תגובת הגוף שנקבע לכל הרשת תחת הגדרות, חישוב, איכות מים.';
// Three column headings, in tables whose tab already says what the parts are. Column width is king,
// so each drops the word "coefficient" that the popup label carries in full.
$ec_lang['lpn_reaction_bulk_short']='תגובת גוף';
$ec_lang['lpn_reaction_wall_short']='תגובת דופן';
$ec_lang['lpn_reaction_tank_short']='תגובה';
// The two unit words the coefficient labels are built from. Translatable, because the abbreviation
// for a day is not the same word everywhere.
$ec_lang['lpn_reaction_per_day']='1/יום';
$ec_lang['lpn_reaction_day']='יום';
// **THE FIVE A FILE COULD STATE AND NOTHING COULD SHOW** (Task 593). Net2 and Net3 both state all
// five; they parsed, round-tripped and reached the engine all along, and only the reader was
// missing. **Each tip says what the number DOES to the coefficients rather than restating the
// label**, because every one of these changes what a coefficient MEANS rather than scaling it --
// which is the whole reason the roadmap called a bare row worse than no row.
$ec_lang['lpn_reaction_order_bulk']='סדר תגובה בגוף המים';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_order_bulk_tip']='מעריך החזקה שאליו מועלה הריכוז עבור תגובה בגוף המים. כל מספר ממשי מותר. 1 הוא ערך ברירת המחדל, ומשמש ברוב מודלים לדעיכת כלור. 0 הופך את הקצב לבלתי תלוי בכמות הכימיקל הקיימת.';
$ec_lang['lpn_reaction_order_tank']='סדר תגובה במכל';
// **TANK REACTION ORDER EXISTS, AND THE TIP NOW SAYS WHERE** (Tom, 2026-09-07:
// "I am not finding that there is such a thing as tank reaction order. Please investigate."). It is
// EPANET's own `ORDER TANK` line in `[REACTIONS]`, and `EN_TANKORDER` in the toolkit; what it is
// missing is a box in EPANET's own interface, which is why looking for it there finds nothing. The
// tip carried a byte-identical copy of the BULK order tip until 2026-09-08, so it also never said
// what makes a tank order a separate number from a bulk one.
//
// The EPANET mention earns its place under the 2026-09-06 rule: a reader standing on this row who
// went looking for it in EPANET and did not find it is experiencing exactly that right now.
$ec_lang['lpn_reaction_order_tank_tip']='המעריך שאליו מועלה הריכוז בתגובה במים המוחזקים במכל, נפרד מסדר התגובה בגוף המים, כך שמכל יכול להגיב בסדר שונה מהצינורות. כל מספר ממשי מותר, וברירת המחדל היא 1. EPANET מציין אותו כ-ORDER TANK בקובץ ואין לו שדה קלט עבורו בממשק של EPANET.';
$ec_lang['lpn_reaction_order_wall']='סדר תגובת הדופן';
// Edited by TGH 2026-09-07
// R-324: "Our Wall reaction order tip is wrong. We need to say '1 means that the wall reaction is
// dependent on the concentration in the bulk flow. 0 means it is not.'" His exact words.
$ec_lang['lpn_reaction_order_wall_tip']='1 פירושו שתגובת הדופן מתרחשת בהתאם למקדם(ים) שניתנו. 0 פירושו שהיא אינה מתרחשת. זהו מתג הפעלה וכיבוי. ערך ברירת המחדל הוא 1.';
$ec_lang['lpn_reaction_order_zero']='0, סדר אפס';
$ec_lang['lpn_reaction_order_first']='1, סדר ראשון';
// **EPANET'S OWN HELP SAYS "Limiting Concentration"** (Tom, 2026-09-08, having checked it:
// *"Purge 'potential' from this subject."*). Three translators independently rendered the old
// English as a concentration, against the words in front of them, which is what sent him to the
// help. `Limiting Potential` is still the KEYWORD in an EPANET file's [REACTIONS] section and is
// still written and read verbatim there; this is the label a person reads.
$ec_lang['lpn_reaction_limiting']='פוטנציאל מגביל';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_limiting_tip']='ריכוז שהכימיקל נע לעברו במקום להתפורר לאפס או לגדול ללא סוף. התגובה מאטה ככל שהמים מתקרבים אליו, ונעצרת שם. השתמשו ביחידות עקביות. ללא הגבלה אם ריק.';
$ec_lang['lpn_reaction_rough_corr']='מתאם לחספוס';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_rough_corr_tip']='גורם המתאם בין מקדם תגובת הדופן לחספוס כל צינור, כך שצינור מחוספס יותר מגיב מהר יותר. כשהוא מוגדר, מחושב מקדם דופן לכל צינור מהחספוס שלו, והמקדם היחיד שלמעלה אינו בשימוש. אינו בשימוש אם ריק.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_note']='עמוד זה אינו מציע מקדם תגובה משלו. אין בדיקה תקנית לכך, וערכי שדה מפורסמים עבור אותו סוג מים שונים פי עשרה, כך שמספר שיסופק כאן ייקרא כהמלצה. הזינו מספר שמדדתם או מספר שתוכלו לצטט, או השאירו את התיבות ריקות עבור חומר כימי שאינו מגיב.';
// **PUMP ENERGY AND COST** (ROADMAP Task 566, dev/pump-energy.md). EPANET's own words: efficiency,
// price, demand charge, energy pattern. The one section of this page whose answer is money, so the
// wording has to be careful in two places: there is no default price and the note says why, and the
// currency is a LABEL the user types, never a unit this page converts.
$ec_lang['lpn_settings_energy']='אנרגיה';
// The Reports fly-out (Tom, 2026-09-04). The parent says "report" once, so no row under it has to;
// the BOX titles still name the objects themselves, which is why lpn_energy_title and
// lpn_time_run_report keep the word and lpn_energy_menu and lpn_reports_epanet do not.
$ec_lang['lpn_reports_menu']='דוחות';
// Edited by TGH 2026-09-07
// Row label only (the box title is lpn_time_run_report). Tom, 2026-10-07: no row carries '(EPANET)';
// the tips say where a report comes from. Run is EPANET's verbatim report.
$ec_lang['lpn_reports_epanet']='הרצה';
$ec_lang['lpn_energy_title']='משאבות: דוח אנרגיה';
$ec_lang['lpn_energy_menu']='אנרגיית משאבות';
$ec_lang['lpn_energy_efficiency']='יעילות משאבה (אחוזים)';
$ec_lang['lpn_energy_efficiency_tip']='היעילות מחוט-למים המשמשת לכל משאבה שאינה נושאת עקומת יעילות משלה. EPANET משתמש ב-75 אחוז כשלא נקבע דבר.';
$ec_lang['lpn_energy_price']='מחיר החשמל';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_tip']='עלות קילוואט-שעה אחד. חלה על כל משאבה שאין לה מחיר נפרד. ריק פירושו 0.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_pump_price_tip']='עלות קילוואט-שעה אחד במשאבה זו. ריק פירושו שימוש במחיר שנקבע לכל הרשת תחת הגדרות, אנרגיה.';
$ec_lang['lpn_energy_price_pattern']='תבנית מחיר';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_pattern_tip']='תבנית המכפילה את המחיר בכל צעד תבנית, וכך נקבע תעריף מחוץ לשעות שיא. השאירו ריק למחיר אחיד לכל אורך ההרצה.';
$ec_lang['lpn_energy_demand_charge']='היטל שיא ביקוש';
$ec_lang['lpn_energy_demand_charge_tip']='לכל קילוואט, עבור עומס השיא שדורשות המשאבות';
$ec_lang['lpn_energy_currency']='מטבע';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_currency_tip']='טקסט המודפס לצד כל ערך עלות. זו תווית בלבד; השתמשו במטבע אחד לכל אורכו.';
$ec_lang['lpn_energy_kwh']='קוט״ש';
$ec_lang['lpn_energy_kw']='קוט״ט';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_note']='עמוד זה אינו מציע מחיר משלו. מחיר החשמל תלוי בתאגיד, במדינה, בשעה ובשנה, כך שמספר שיסופק כאן ייקרא כהמלצה. הזינו את המחיר מהתעריף שלכם.';
$ec_lang['lpn_energy_needs_run']='אנרגיית משאבות היא הספק משוקלל לאורך ההרצה, ולכן היא דורשת סימולציה על פני תקופת זמן: מנוע EPANET וזמן ריצה כולל. הגדירו זמן ריצה כולל בהגדרות, חישוב, זמן, לחצו על כפתור חשב, ואז פתחו מים, דוחות, אנרגיית משאבות.';
$ec_lang['lpn_energy_no_pumps']='לרשת זו אין משאבות, כך שאין הספק הנשאב.';

// ---- The scenario comparison (the planning engineer's wish-list row 2) ------------------------
// One row per scenario, solved from a copy. The two column headings this borrows rather than
// re-keying are lpn_scenario_label and lpn_scenario_overrides, which already name the same two
// things in the scenario menu.
$ec_lang['lpn_scncmp_title']='תרחישים: השוואה';
$ec_lang['lpn_scncmp_menu_tip']='טבלת תרחישים עם מספר הערכים המותאמים, הלחץ הנמוך ביותר והמהירות הגבוהה ביותר של כל אחד, וטבלת תוצאות לפי אלמנט שאפשר להעתיק לגיליון אלקטרוני';
$ec_lang['lpn_scncmp_running']='פותר כל תרחיש…';
$ec_lang['lpn_scncmp_empty']='עוד לא צויר דבר, כך שאין מה לפתור.';
$ec_lang['lpn_scncmp_col_maxvelocity']='מהירות מרבית';
$ec_lang['lpn_scncmp_same']='זהה בכל התרחישים';
$ec_lang['lpn_scncmp_period_note']='כאשר לתרחיש יש זמן הרצה כולל, הלחץ הנמוך ביותר והמהירות הגבוהה ביותר שלו הם הקיצוניים של הרשת כולה, בזמן המוצג.';
$ec_lang['lpn_scncmp_current']='(פתוח כעת)';
$ec_lang['lpn_scncmp_note']='כל תרחיש נפתר מעותק של השרטוט. שום דבר כאן אינו משנה את הפרויקט, והתרחיש שאתם עובדים בו נשאר כפי שהיה.';
$ec_lang['lpn_energy_over']='לסימולציה על פני תקופת זמן של {time}';
$ec_lang['lpn_energy_col_pump']='משאבה';
$ec_lang['lpn_energy_col_running']='% מההרצה';
$ec_lang['lpn_energy_col_effic']='יעילות';
$ec_lang['lpn_energy_col_avg_kw']='קוט״ט ממ׳';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_col_avg_kw_tip']='ההספק הממוצע שנעשה בו שימוש כשמשאבה זו פעלה. הוא אינו ממוצע על פני תקופות חוסר פעילות, כך שמשאבה שהייתה כבויה לרוב סימולציית תקופת הזמן עדיין מדווחת על ההספק שהשתמשה בו בזמן שפעלה.';
$ec_lang['lpn_energy_col_peak_kw']='קוט״ט שיא';
$ec_lang['lpn_energy_col_cost']='עלות';
$ec_lang['lpn_energy_total_kwh']='אנרגיה שנוצלה';
$ec_lang['lpn_energy_total_energy_cost']='עלות האנרגיה';
$ec_lang['lpn_energy_peak_kw']='שימוש בהספק שיא';
$ec_lang['lpn_energy_total_demand_charge']='עלות שיא הביקוש';
$ec_lang['lpn_energy_total_cost']='עלות כוללת';

// ---- The Status report (ROADMAP Task 716) and the Full report (ROADMAP Task 715) --------------
// EPANET's own Report menu, Status and Full: Status lists what changed over an extended period
// simulation, in time order; Full lists every node and every link at every reporting time step.
// Both read the run's own frames (js/lpn-time.js), so neither is a second computation.
// **THE ROW AND THE BOX TITLE BOTH SAY "Status changes"** (Tom, 2026-10-07), so menu and box agree.
$ec_lang['lpn_reports_status']='שינויי מצב';
$ec_lang['lpn_reports_status_tip']='טבלה כרונולוגית של שינויי מצב הנקראים מצעדי הזמן של EPANET בסימולציה על פני תקופת זמן האחרונה: משאבות ושסתומים הנפתחים או נסגרים, מכלים המתמלאים, מתרוקנים, מגיעים למלאות או מתייבשים, וצעדים שלא התכנסו במלואם.';
$ec_lang['lpn_status_title']='מצב: שינויים';
$ec_lang['lpn_status_needs_run']='דוח שינויי המצב מפרט מה השתנה במהלך סימולציה על פני תקופת זמן. קבעו זמן הרצה כולל תחת הגדרות, חישוב, זמן, לחצו על חשב, ואז פתחו מים, דוחות, שינויי מצב.';
$ec_lang['lpn_status_empty']='שום דבר לא שינה מצב במהלך הרצה זו.';
$ec_lang['lpn_status_col_event']='אירוע';
$ec_lang['lpn_status_opened']='{type} {id} נפתח כעת';
$ec_lang['lpn_status_closed']='{type} {id} נסגר כעת';
$ec_lang['lpn_status_filling']='{type} {id} מתמלא כעת';
$ec_lang['lpn_status_emptying']='{type} {id} מתרוקן כעת';
$ec_lang['lpn_status_full']='{type} {id} מלא כעת';
$ec_lang['lpn_status_dry']='{type} {id} ריק כעת';
$ec_lang['lpn_status_no_converge']='הפתרון ההידראולי בצעד זה לא התכנס במלואו; המספרים המוצגים הם האיטרציה האחרונה שלו.';
$ec_lang['lpn_status_note']='נקרא מאותה הרצת פני תקופת זמן כמו לוח הטבלאות והדוח המלא. רק שינוי מופיע ברשימה, לא כל צעד.';

// Same rule as Status above: the row says "Full", the box says "Full report".
$ec_lang['lpn_reports_full']='מלא';
$ec_lang['lpn_reports_full_tip']='טבלה של כל הצמתים והקישורים בכל צעד זמן דיווח של ההרצה האחרונה';
$ec_lang['lpn_full_title']='דוח מלא';
$ec_lang['lpn_full_needs_run']='הדוח המלא מפרט כל צומת וכל קישור בכל צעד זמן דיווח. לחצו על חישוב, ולאחר מכן פתחו את מים, דוחות, מלא.';
$ec_lang['lpn_full_note']='שורה אחת לכל צומת או קישור בכל צעד זמן דיווח, ביחידות המוצגות בחלונית הטבלאות. תא ריק פירושו שלצומת או לקישור אין כמות כזו. הורדה, העתקה או הדפסה כוללות כל צעד זמן; הטבלה שלמטה מציגה אחד בכל פעם.';
$ec_lang['lpn_full_step_label']='צעד זמן';
$ec_lang['lpn_full_download_csv']='הורדת CSV';
$ec_lang['lpn_full_print']='הדפסת דוח';
$ec_lang['lpn_full_col_time']='זמן (hr)';
$ec_lang['lpn_full_col_type']='סוג';
$ec_lang['lpn_heading_unit']='{label} ({unit})';
$ec_lang['lpn_result_concentration_short']='ריכוז';
$ec_lang['lpn_quality_named_concentration_short']='ריכוז {chemical}';
$ec_lang['lpn_full_row_count']='שורות ({n}).';

// ---- The Calibration report (ROADMAP Task 601) -------------------------------------------------
// EPANET's Report > Calibration and its three tabbed pages, with EPANET's own column names (EPANET
// 2.2 manual, section 9.6). Mean error is EPANET's term for the mean ABSOLUTE difference. "Num obs"
// is EPANET's own column heading, kept short because results columns are narrow.
// lpn_calib_missing: keep in step with feat/profile-file's lpn_profile_file_missing (Task 604), the same sentence.
$ec_lang['lpn_reports_calib']='כיול';
$ec_lang['lpn_reports_calib_tip']='משווה נתוני שטח שנמדדו מקובץ כיול להרצה האחרונה: סטטיסטיקה, תרשים מתאם והשוואות ממוצעים.';
$ec_lang['lpn_calib_title']='כיול: דוח';
$ec_lang['lpn_calib_param']='פרמטר';
$ec_lang['lpn_calib_param_tip']='הגודל שקובץ הכיול מודד. קובץ אחד נשמר לכל פרמטר.';
$ec_lang['lpn_calib_load']='טעינת קובץ כיול…';
$ec_lang['lpn_calib_load_tip']='קובץ טקסט עם מזהה מיקום, זמן וערך נמדד בכל שורה. הזמן נמדד מתחילת הסימולציה, בשעות עשרוניות או בשעות:דקות. נקודה-פסיק פותחת הערה. שורה שיש בה רק זמן וערך שייכת למיקום שמעליה.';
$ec_lang['lpn_calib_none']='לא נטען קובץ כיול עבור פרמטר זה.';
$ec_lang['lpn_calib_session']='קובץ כיול נשמר למפגש זה בלבד. הוא אינו נשמר עם הפרויקט או במכשיר זה.';
$ec_lang['lpn_calib_file']='{file}: מדידות ({n}) במיקומים ({m}).';
$ec_lang['lpn_calib_units']='ערכי הקובץ נקראים ביחידות הפרויקט הזה: {unit}.';
$ec_lang['lpn_calib_missing']='מופיעים בקובץ אך לא ברשת זו: {ids}.';
$ec_lang['lpn_calib_missing_count']='מדידות שדולגו כי המיקום שלהן אינו ברשת זו: {n}.';
$ec_lang['lpn_calib_bad_lines']='שורות שלא ניתן היה לקרוא, ודולגו: {lines}';
$ec_lang['lpn_calib_outside']='מדידות מחוץ לזמנים שההרצה דיווחה עליהם, ודולגו: {n}.';
$ec_lang['lpn_calib_no_value']='מדידות ללא ערך מחושב בזמנן, ודולגו: {n}.';
$ec_lang['lpn_calib_single']='זו הרצה של תקופה אחת, ולכן כל מדידה מושווית לתוצאה היחידה שלה, בלי קשר לזמן שהקובץ נותן.';
$ec_lang['lpn_calib_needs_run']='אין עדיין תוצאות להשוואה. הדוח מתמלא לאחר שהרשת חושבה.';
$ec_lang['lpn_calib_no_pairs']='לא ניתן היה להשוות אף מדידה, ולכן אין מה לשרטט.';
$ec_lang['lpn_calib_tab_stats']='סטטיסטיקה';
$ec_lang['lpn_calib_tab_corr']='תרשים מתאם';
$ec_lang['lpn_calib_tab_means']='השוואות ממוצעים';
$ec_lang['lpn_calib_col_location']='מיקום';
$ec_lang['lpn_calib_col_n']='מס׳ תצפיות';
$ec_lang['lpn_calib_col_obs_mean']='ממוצע נצפה';
$ec_lang['lpn_calib_col_sim_mean']='ממוצע מחושב';
$ec_lang['lpn_calib_col_mean_err']='שגיאה ממוצעת';
$ec_lang['lpn_calib_col_mean_err_tip']='הממוצע של ההפרשים המוחלטים בין כל ערך נצפה לבין הערך המחושב באותו זמן.';
$ec_lang['lpn_calib_col_rms_err']='שגיאת RMS';
$ec_lang['lpn_calib_col_rms_err_tip']='שגיאת שורש ממוצע הריבועים: השורש הריבועי של ממוצע ריבועי ההפרשים בין הערכים הנצפים למחושבים.';
$ec_lang['lpn_calib_network']='רשת';
$ec_lang['lpn_calib_corr_means']='מתאם בין הממוצעים: {r}';
$ec_lang['lpn_calib_corr_none']='מתאם בין הממוצעים: נדרשים לפחות שני מיקומים שהממוצעים שלהם שונים.';
$ec_lang['lpn_calib_axis_obs']='נצפה: {q}';
$ec_lang['lpn_calib_axis_sim']='מחושב: {q}';
$ec_lang['lpn_calib_observed']='נצפה';
$ec_lang['lpn_calib_computed']='מחושב';
$ec_lang['lpn_calib_point']='{id}, {time}: נצפה {o}, מחושב {s}';
$ec_lang['lpn_calib_corr_note']='כל נקודה היא מדידה אחת. ככל שהנקודות קרובות יותר לקו האלכסון, כך הערכים המחושבים קרובים יותר לנצפים.';
$ec_lang['lpn_calib_ts_point']='נמדד ב-{id}, {time}: {v}';
$ec_lang['lpn_calib_ts_note']='הטבעות הן ערכים נמדדים מקובץ הכיול.';
$ec_lang['lpn_energy_no_price']='לא צוין מחיר חשמל, כך שכל עלות כאן היא אפס. קבעו אחד תחת הגדרות, אנרגיה.';
// The sibling of the line above, and the difference between them is the whole of Task 581: a file
// that states a price of zero is not a file that states no price, and the report must not say the
// second when the document says the first. All three EPA reference networks state zero.
$ec_lang['lpn_energy_price_zero']='רשת זו קובעת מחיר של אפס, כך שכל עלות כאן היא אפס. שנו אותו תחת הגדרות, אנרגיה.';
$ec_lang['lpn_energy_curve_note']='משאבות אלה מפנות לעקומת יעילות ללא נקודות: {ids}. הן פעלו ביעילות שנקבעה לכל הרשת.';
// The Labels lists' two narrowest column headings, which are a column three characters wide each.
// The decimals column is headed by an EXAMPLE of what it does -- and the example is translatable
// because the DECIMAL SEPARATOR is a locale fact (Tom, 2026-08-18: "We could translate to '0,000'
// where needed"), not punctuation to copy. Write your own locale's separator; keep three decimals.
// "Drop" heads the priority column (Task 445): the number says the order values and labels are
// given up in, and the term of art, Priority, lives in the heading's own tip. It replaced an icon,
// so it must stay about as short as one -- a heading that needs a wider box is the wrong word.
$ec_lang['lpn_labels_col_decimals_example']='0.000';
$ec_lang['lpn_labels_col_drop']='נשירה';

// ---- Task 441 follow-up: the two symbology groups each carry a colour scheme -----------------
// A third sub-heading over the two controls that are about a node label and a link label alike.
// "Node and link" rather than "Both": it names the two things, which survives translation into a
// language with no single word for the pair.
$ec_lang['lpn_settings_sym_all']='צומת וקישור';
// THE RANGE ALLOCATION MODES, which decide where one colour stops and the next begins. Named for
// what they DO to the numbers, in the vocabulary QGIS, ArcGIS and every GIS textbook already use --
// a translator should reach for their own discipline's standard term rather than a literal
// rendering. Two carry the method's own proper name in brackets (Jenks is a person); keep it.
// "Pressure" is not an algorithm at all: it is a set of thresholds out of a design standard, and it
// is offered only while pressure is the quantity being coloured.
$ec_lang['lpn_color_mode_equal']='מרווחים שווים';
$ec_lang['lpn_color_mode_quantile']='כמותונים (כמות שווה)';
$ec_lang['lpn_color_mode_jenks']='חלוקות טבעיות (Jenks)';
$ec_lang['lpn_color_mode_stddev']='סטיית תקן';
$ec_lang['lpn_color_mode_pretty']='מעוגל (Pretty)';
$ec_lang['lpn_color_mode_log']='לוגריתמי';
$ec_lang['lpn_color_mode_manual']='ידני';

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
$ec_lang['lpn_library_menu']='ספריות';
// The three section names. Each is the word EPANET's own input file uses for the section, because
// that is the word every water-network user and every tutorial already has -- see the note in
// dev/scripts/glossary.json about deferring to a discipline's standard term.
$ec_lang['lpn_library_patterns']='תבניות';
// **THE SYNONYMS ARE TOM'S OWN, GIVEN 2026-08-24**, which is the written permission this array
// requires. "Pattern" is the discipline's standard term and stays the label; the payload exists so
// a translator who cannot recover the concept from that one word has the shape of it.
//
// "Run" was on his list and he struck it the same day, on the collision: this page's Run is the
// button that plays an extended-period simulation back, so a translator reaching for their word for
// a program run would have named the wrong thing. Tom: *"Yes. It's not the best term."*
$ec_lang['lpn_library_patterns_tip']='תבנית היא רשימת מכפילים החוזרת על עצמה. כל אחד חל על צעד זמן אחד של התבנית, כך ש-24 מספרים בצעד של שעה אחת יוצרים יום שחוזר על עצמו. דרישה של 10 עם מכפיל של 1.5 היא 15 באותו רגע.';
$ec_lang['lpn_library_curves']='עקומות';
$ec_lang['lpn_library_curves_tip']='עומד או יעילות של משאבה מול ספיקה, אובדן שסתום מול ספיקה, או נפח מכל מול עומק';
// **CURVES IS AN EDITOR** (Task 586). It was a read-only report about pumps until the curves became
// document objects of their own, and the note said so; it now says what the box does and where a
// curve is pointed at an element from.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curves_note']='עקומות מצורפות למשאבות ולשסתומים. עבור עקומת עומד של משאבה ההרצה משתמשת בעקומה המותאמת דרך הנקודות כפי שמוצג; עבור כל סוג אחר היא מחברת את הנקודות בקווים ישרים כפי שמוצג.';
$ec_lang['lpn_library_curve_add']='הוסיפו עקומה';
// **THE HEADER READS LIKE EPANET'S OWN CURVE EDITOR** (Tom, 2026-09-05: *"Just to be parallel with
// EPANET, put pump ID (with new ID label above it) and Description on row/line 1 and Type selector
// and Equation (for pump head) on row/line 2."*). EPANET calls the control "Curve Type", so that is
// what it is called here; `lpn_library_curve_type_tip` above stays as its tip, where the longer sentence
// belongs.
$ec_lang['lpn_library_curve_type']='סוג עקומה';
// **THE FIT, WRITTEN OUT, AND IT IS DERIVED AND STORED NOWHERE.** EPANET's curve editor prints the
// fitted equation under the type; this one prints the same thing for a pump head curve and nothing
// at all for a kind that has no equation, because a placeholder there would be a promise of an
// answer that does not exist.
$ec_lang['lpn_library_curve_equation']='משוואה';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curve_equation_tip']='העקומה המותאמת דרך הנקודות, והקו המצויר בגרף שלמטה. היא מחושבת מהנקודות בכל פעם שהיא מוצגת ואינה נשמרת לעולם, ומספריה הם ביחידות שהטבלה שלמעלה מציגה. הפותר המובנה פועל לפי משוואה זו; מנוע EPANET קורא את הנקודות עצמן.';
// **NOW A GRID, SO THIS SENTENCE IS ABOUT PASTING INTO ONE** (Tom, 2026-09-05: *"The line given is
// worse than EPANET, and it really can't take a spreadsheet paste."*). Shown once under the section
// heading rather than once per curve, so it is a note and no longer a tip.
$ec_lang['lpn_library_curve_values_tip']='בחרו עמודה אחת או שתיים בגיליון אלקטרוני, העתיקו אותן, והדביקו בתא הראשון שבו תרצו שיונחו. השורות מתווספות לפי הצורך. תוכלו גם להדביק שורות שהועתקו ישירות מקובץ EPANET, כולל שם העקומה.';
// EPANET states a curve's description in the comment above its rows, and this page has read it and
// written it back since Task 586 without showing it to anybody.
$ec_lang['lpn_library_curve_remove_point']='הסירו נקודה זו';
// The OUT direction of ROADMAP Task 186: two columns, tab separated, ready to paste into a
// spreadsheet. The prompt is what a browser that refuses the clipboard gets instead.
$ec_lang['lpn_library_curve_copy']='העתיקו נקודות';
$ec_lang['lpn_library_curve_copy_tip']='מעתיק כל נקודה כשתי עמודות, מוכן להדבקה בגיליון אלקטרוני.';
$ec_lang['lpn_library_curve_copy_manual']='העתיקו נקודות אלה';
$ec_lang['lpn_library_curve_used_by']='אלמנטים המשתמשים בעקומה זו';
$ec_lang['lpn_library_curve_unused']='שום דבר אינו משתמש בעקומה זו.';
// **A CURVE IN USE IS NOT DELETED.** A junction with no pattern still has a steady demand, so
// clearing a pattern reference is harmless; a pump with no curve is a lossless connection, so the
// same gesture would quietly turn a pumped system into an open one. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_curve_in_use']='עקומה זו נמצאת בשימוש אלמנטים ({count}): {ids}. הפנו אותם לעקומה אחרת קודם, ואז מחקו את זו.';
// The two column headings for a curve this page does not compute with -- a tank volume curve, or one
// a file stated that nothing here reads. Naming a quantity would be inventing one.
$ec_lang['lpn_library_curve_x']='X';
$ec_lang['lpn_library_curve_y']='Y';
// ---- THE PIPE TYPE LIBRARY (Task 465) --------------------------------------------------------
// A definition several pipes refer to for their physical properties. Bound by ID and never by name:
// a library that matches its items by LABEL re-points every reference the moment two labels collide
// (dev/pipe-library-design.md §4), so the picker shows the name and the document stores the id.
$ec_lang['lpn_library_pipetypes']='סוגי צינורות';
$ec_lang['lpn_library_pipetypes_tip']='סוג צינור הוא הגדרה שכמה צינורות יכולים להפנות אליה עבור הקוטר, החספוס ומקדמי התגובה שלהם. עריכת ההגדרה עורכת כל צינור המשתמש בה.';
// **WHAT A DEFINITION CONTAINS IS THE USER\'S CHOICE**, and the note has to say so: a type that
// states a roughness and no diameter is the way a real approved-materials table handles two ages of
// the same material, and it is the half of Tom\'s shape that makes the feature work.
$ec_lang['lpn_library_pipetypes_note']='לכל פרויקט יש ספריית סוגי צינורות נפרדת. אפשר להשאיר מאפיינים ריקים בהגדרת סוג צינור; לדוגמה, סוג צינור יכול לציין חספוס ללא קוטר. סוגי צינורות מוקצים לצינורות במאפייני הצינור. עריכת הגדרה כאן משנה כל צינור המפנה אליה.';
$ec_lang['lpn_library_pipetype_add']='הוספת סוג צינור';
$ec_lang['lpn_library_pipetype_blank_tip']='מאפיינים ריקים בהגדרת סוג צינור נותרים להזנה בנפרד עבור כל צינור.';
$ec_lang['lpn_library_pipetype_used_by']='צינורות המשתמשים בסוג זה';
$ec_lang['lpn_library_pipetype_unused']='שום דבר אינו משתמש בסוג צינור זה.';
// A TYPE IN USE IS NOT DELETED, for the reason the curve above is not: deleting it would change the
// diameter and the roughness of every pipe that stated it, in silence. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_pipetype_in_use']='סוג צינור זה נמצא בשימוש צינורות ({count}): {ids}. נתקו אותו מהם לפני מחיקתו.';
// The pipe popup\'s own selector and the two controls beside it.
$ec_lang['lpn_field_pipetype']='סוג צינור';
$ec_lang['lpn_field_pipetype_tip']='סוג הצינור בספריית הפרויקט שצינור זה משתמש בו. מאפיינים הכלולים בסוג הצינור מושבתים לעריכה כאן. נתקו את סוג הצינור כדי לאפשר עריכה כאן.';
$ec_lang['lpn_pipetype_none']='לא נבחר סוג צינור';
$ec_lang['lpn_pipetype_detach']='ניתוק מסוג הצינור';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pipetype_detach_tip']='מעתיק את הערכים שהצינור קורא מהסוג שלו אל הצינור עצמו ומפסיק להשתמש בסוג. ערכי הצינור אינם משתנים כעת, ומעתה ערכים אלה נערכים כאן.';
// ---- THE FITTINGS LIBRARY (ROADMAP Task 590, dev/pipe-library-design.md §3) ----
// A pipe's minor loss is a SUM of named fittings and quantities -- Crane Technical Paper 410's
// additive-K method, which is what Bentley's Minor Loss Collection and KYPipe's SigmaM both offer.
// Bound by id like the pipe types above it, and for the same Bentley finding.
$ec_lang['lpn_library_fittings']='אביזרים';
$ec_lang['lpn_library_fittings_tip']='אביזרים עם מקדמי הפסד מקומי, מקובצים ברשימות';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_fittings_note']='לכל פרויקט יש ספריית אביזרים משלו. רשימת אביזרים מכילה אביזרים עם כמות לכל אחד, והיא מסתכמת במקדם הפסד מקומי יחיד. גם צינורות וגם סוגי צינורות יכולים להפנות לרשימה.';
// **WHERE THE OFFERED NUMBERS CAME FROM, STATED TO THE READER RATHER THAN ONLY IN THE SOURCE.** An
// unsourced coefficient is worse than none, because it looks authoritative; and a coefficient is a
// starting point, since the real one depends on the size and the make of the fitting. This names
// EPANET because the reader is looking at its numbers right now, which is the test that mention has
// to pass (dev/language-strings.md).
$ec_lang['lpn_library_fittings_source']='האביזרים המוצעים כאן הם שלושה עשר האביזרים בטבלה 3.3 של מדריך המשתמש של EPANET 2.2. בחירה באחד מהם מעתיקה את המקדם שלו לשורה, שם אפשר לשנות אותו. המקדם תלוי בגודל וביצרן של האביזר, ולכן יש להתייחס לטבלה כנקודת פתיחה ולא כערכים סופיים.';
$ec_lang['lpn_library_fittings_add']='הוספת רשימת אביזרים';
$ec_lang['lpn_library_fittings_used_by']='צינורות המשתמשים ברשימת אביזרים זו';
$ec_lang['lpn_library_fittings_unused']='שום דבר אינו משתמש ברשימת אביזרים זו.';
// A LIST IN USE IS NOT DELETED, for the reason a pipe type in use is not: it would change the minor
// loss of every pipe that referred to it, in silence. {count} and {ids} are placeholders (Task 193).
$ec_lang['lpn_library_fittings_in_use']='רשימת אביזרים זו נמצאת בשימוש צינורות ({count}): {ids}. נתקו אותה מהם לפני מחיקתה.';
// Importing libraries out of another project file (ROADMAP Task 611). ONE WIZARD, ONE DOOR: the
// Import libraries row under File, and nothing in the Libraries box (Tom, 2026-09-18: 'Remove
// buttons except at the File menu.'). The label and its tip name no particular library, because
// the FILE decides what is on offer rather than whatever section anybody was looking at.
$ec_lang['lpn_library_import']='ספריות…';
$ec_lang['lpn_library_import_tip']='בחרו קובץ פרויקט אחר והעתיקו ממנו ספריות שלמות לפרויקט זה. כל דבר ששמו כבר תפוס כאן מדולג ומופיע ברשימה, כך ששום דבר שכבר יש לכם לא משתנה.';
// The chooser, which is step 2 of the wizard: what the chosen file turned out to hold. The count
// beside each name is the only thing on that screen that says what the file actually has in it.
$ec_lang['lpn_library_import_choose']='בחרו מה להעתיק מ-{file}';
$ec_lang['lpn_library_import_count']='{name} ({count})';
$ec_lang['lpn_library_import_note']='כל ספרייה שתסמנו מועתקת בשלמותה. מחקו לאחר מכן את מה שאינכם רוצים, באותה דרך שבה אתם מוחקים כל רשומה אחרת.';
$ec_lang['lpn_library_import_go']='ייבוא';
$ec_lang['lpn_library_import_no_libraries']='לקובץ הפרויקט הזה אין ספריות להעתקה.';
$ec_lang['lpn_library_import_heading']='יובא מ-{file}';
$ec_lang['lpn_library_import_added']='הועתקו: {names}';
$ec_lang['lpn_library_import_conflict']='דולג, משום שלפרויקט זה כבר יש אחד באותו שם: {names}. שום דבר כאן לא השתנה. שנו שם לאחד מהם וייבאו שוב אם אתם רוצים את שניהם.';
// Said under ONE library's heading in the receipt, where 'these' is that library. The whole-file
// case is lpn_library_import_no_libraries above, which has no heading over it to lean on.
$ec_lang['lpn_library_import_none']='לקובץ הפרויקט הזה אין אף אחד מאלה להעתקה.';
$ec_lang['lpn_library_import_curve_shape']='עקומות אלה יובאו בדיוק כפי שנכתבו בקובץ, והרצה אינה יכולה להשתמש באחת מהן עד שהעמודה הראשונה שלה עולה מכל נקודה לבאה אחריה: {names}';
$ec_lang['lpn_library_import_needs_fittings']='סוגי צינורות אלה מפנים לרשימת אביזרים שאין בפרויקט זה: {names}. ייבאו את ספריית האביזרים מאותו קובץ כדי לפתור הפניות אלה.';
// Said in the CHOOSER, above the Import button, and never in the receipt: it is a fact to weigh
// before importing, not a note about what has already been done. A DISCLOSURE and not an offer to
// convert, because changing a unit on this page reinterprets a typed number rather than converting
// it, and a number that came from a file is the user's. {name} is the quantity, {mine} and {theirs}
// the two unit labels, each read off this project's own unit selector.
// WORDED BY TOM, 2026-09-18, after using it: 'This is too wordy and confusing. Have mercy on the
// humans.' It opens with the word Warning and says Not recommended because he wants the
// discouragement explicit; the per-quantity lines below carry the whole of the detail. Do not
// restore the longer explanation, and do not add a convert button it would read as offering.
$ec_lang['lpn_library_import_units']='אזהרה: אי-התאמת יחידות. יובא כפי שהוא. לא מומלץ.';
$ec_lang['lpn_library_import_units_line']='{name}: פרויקט זה מציג {mine}, הקובץ מציג {theirs}.';
$ec_lang['lpn_fitting_qty']='כמות';
$ec_lang['lpn_fitting_name']='אביזר';
$ec_lang['lpn_fitting_k']='מקדם';
$ec_lang['lpn_fitting_add']='הוספת אביזר';
$ec_lang['lpn_fitting_remove']='הסרה';
$ec_lang['lpn_fitting_total']='מקדם הפסד מקומי כולל, k';
// The pipe popup\'s own selector.
$ec_lang['lpn_field_fittings']='רשימת אביזרים';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_fittings_tip']='רשימת אביזרים מספריית הפרויקט. הכמויות והמקדמים שלה מסוכמים למקדם ההפסד המקומי של צינור זה, ותיבת המקדם הופכת לקריאה בלבד. השאירו את הבחירה ריקה כדי להזין את המקדם בעצמכם.';
$ec_lang['lpn_fittings_none']='לא נבחרה רשימת אביזרים';
// EPANET 2.2 user manual, Table 3.3, Minor Loss Coefficients for Selected Fittings. THE MANUAL\'S
// OWN THIRTEEN NAMES, in its own order. CLAUDE.md: default to the EPANET terminology, since a
// hydraulic engineer has to recognise every one of these.
$ec_lang['lpn_fitting_globe']='שסתום גלוב, פתוח לגמרי';
$ec_lang['lpn_fitting_angle']='שסתום זווית, פתוח לגמרי';
$ec_lang['lpn_fitting_swingcheck']='שסתום אל-חוזר מטוטלת, פתוח לגמרי';
$ec_lang['lpn_fitting_gate']='שסתום שער, פתוח לגמרי';
$ec_lang['lpn_fitting_elbow_short']='עיקול בעל רדיוס קצר';
$ec_lang['lpn_fitting_elbow_medium']='עיקול בעל רדיוס בינוני';
$ec_lang['lpn_fitting_elbow_long']='עיקול בעל רדיוס ארוך';
$ec_lang['lpn_fitting_elbow_45']='עיקול בזווית 45 מעלות';
$ec_lang['lpn_fitting_return_bend']='עיקול חזרה סגור';
$ec_lang['lpn_fitting_tee_run']='מצמד T סטנדרטי, זרימה דרך הקו הראשי';
$ec_lang['lpn_fitting_tee_branch']='מצמד T סטנדרטי, זרימה דרך הענף';
$ec_lang['lpn_fitting_entrance']='כניסה מרובעת';
// Tom, 2026-09-30, ruling sprint 2026-09-30-golf item 1: _syn = "All junctions" / "Selected junctions".
$ec_lang['lpn_fitting_exit']='יציאה';
// THE ONE ROW THAT IS NOT THE MANUAL\'S: a fitting the table does not carry, whose coefficient the
// user states. Without it the picker would quietly refuse every fitting nobody could source.
$ec_lang['lpn_fitting_other']='אביזר אחר';
// ---- THE EXPORT ALERT (ROADMAP Task 465 slice 5) ----
// The same discipline js/lpn-inp.js applies on IMPORT, pointed the other way: report the
// difference, never drop it silently. **TWO THINGS FLATTEN AND THEY DO NOT SHARE A MESSAGE** -- a
// pipe type loses its INDIRECTION while every number still goes out byte for byte, and a fittings
// list loses its ITEMISATION while the total goes out exactly as it stood. It names EPANET because
// the reader has just asked for an EPANET file, which is the test a mention has to pass.
$ec_lang['lpn_inp_export_flat_lead']='קובץ EPANET שיוצא הוא שווה-ערך מספרית לפרויקט זה. אך אין בו מקום לדברים הבאים:';
$ec_lang['lpn_inp_export_flat_types']='צינורות כאן ({n}) מפנים אל סוגי צינורות ({t}). בקובץ כל אחד מהצינורות נושא עותק משלו של המספרים, ולכן התוצאות זהות. מה שהקובץ אינו יכול להכיל הוא סוג הצינור עצמו, ולכן הקשר בין הגדרה אחת לכל הצינורות המשתמשים בה נרשם רק בקובץ הפרויקט.';
$ec_lang['lpn_inp_export_flat_coords']='קובץ EPANET מכיל מיקום אחד לכל צומת. תרחיש זה ממקם {n} מהם במקום אחר, ואלה המיקומים בקובץ. כל תרחיש אחר שומר את המיקומים שלו בקובץ הפרויקט בלבד.';
$ec_lang['lpn_inp_export_flat_fittings']='קובץ EPANET אינו יכול להכיל את רשימת העיקולים, השסתומים ומצמדי ה-T שבקובץ הפרויקט שלכם. מקדם ההפסד המקומי של הצינורות כאן ({n}) מסוכם מתוך רשימת אביזרים. הסכום נכנס לקובץ בדיוק כפי שהוא, כך שדבר אינו משתנה בתוצאות.';
$ec_lang['lpn_library_controls']='בקרות';
$ec_lang['lpn_library_controls_tip']='בקרה היא הצהרה אחת הפותחת או סוגרת קישור, או משנה את הגדרתו, על סמך מפלס מים במכל, לחץ בצומת או הזמן.';
// A verb and its object, not a bare "Add": a bare imperative is the hardest kind of string to
// translate well, and there are two of these buttons a few centimetres apart.
$ec_lang['lpn_library_pattern_add']='הוספת תבנית';
$ec_lang['lpn_library_pattern_values']='מכפילים';
$ec_lang['lpn_library_pattern_values_tip']='המכפילים, מופרדים ברווחים או בפסיקים. הדביקו עמודה מגיליון אלקטרוני אם יש לכם אחד. הרשימה חוזרת על עצמה לאורך כל משך ההרצה, כך שאינה חייבת לכסות את ההרצה כולה.';
// {n} values, {step} apart, covering {span}. Placeholders rather than three joined fragments
// (Task 193): the order of the three differs by language and a sandwich cannot express that.
$ec_lang['lpn_library_pattern_span']='מכפילים ({n}), במרווח {step}, מכסים {span}';
// Under the pattern graph, beside the clock-time row: the ordinal of each time period (1, 2, 3).
$ec_lang['lpn_library_pattern_axis_step']='צעד';
$ec_lang['lpn_library_pattern_none']='אין תבנית';
// The blank first option of a selector whose blank follows a project-wide default (a junction's or
// customer's demand pattern, a pump's price pattern and efficiency curve). Tom, 2026-10-04.
$ec_lang['lpn_choice_default']='ברירת מחדל';
$ec_lang['lpn_settings_default_pattern']='תבנית דרישה ברירת מחדל';
$ec_lang['lpn_settings_default_pattern_tip']='כל צומת ללא תבנית משתמש בזו.';
$ec_lang['lpn_junction_pattern_unknown']='אין בפרויקט זה תבנית עם המזהה {id}, ולכן הצומת נשאר כפי שהיה.';
$ec_lang['lpn_settings_default_pattern_none']='ללא (קבוע)';
$ec_lang['lpn_demand_pattern_default']='(ברירת מחדל: {id})';
$ec_lang['lpn_demand_pattern_constant']='(קבוע)';
$ec_lang['lpn_library_pattern_default_mark']='(ברירת מחדל)';
$ec_lang['lpn_library_pattern_default_tip']='תבנית הדרישה ברירת המחדל. שנו אותה בהגדרות, תבנית דרישה ברירת מחדל.';
$ec_lang['lpn_library_pattern_default_deleted_to']='תבנית {id} הייתה תבנית הדרישה ברירת המחדל. צמתים ללא תבנית משתמשים כעת בתבנית {now}.';
$ec_lang['lpn_library_pattern_default_deleted_none']='תבנית {id} הייתה תבנית הדרישה ברירת המחדל. צמתים ללא תבנית משתמשים כעת בדרישה קבועה.';
$ec_lang['lpn_library_pattern_default_deleted_also']='תרחישים שהשתמשו בה גם כברירת מחדל שלהם: {list}.';
$ec_lang['lpn_library_pattern_default_deleted_in']='תבנית {id} הייתה תבנית הדרישה ברירת המחדל בתרחישים האלה: {list}.';
$ec_lang['lpn_library_control_add']='הוספת בקרה';
// THE KEYWORDS IN THE EXAMPLES ARE NOT TRANSLATED and must be left exactly as they are: LINK,
// OPEN, CLOSED, IF, NODE, ABOVE, BELOW, AT, TIME and CLOCKTIME are what the reader types into the
// box, and the page reads back only those words. Translate the sentence around them.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_control_tip']='חוק בן שורה אחת בתחביר EPANET. השתמשו ביחידות הפרויקט באופן עקבי. מילות המפתח חייבות להיות באנגלית. דוגמאות: LINK 12 CLOSED IF NODE 23 ABOVE 20 (הקו 12 ייסגר כאשר המפלס במכל 23 יעלה על 20 רגל); LINK 12 OPEN IF NODE 130 BELOW 30 (הקו 12 ייפתח אם הלחץ בצומת 130 יירד מתחת ל-30 psi); LINK PUMP02 1.5 AT TIME 16 (מהירותה היחסית של המשאבה PUMP02 נקבעת ל-1.5 בשעה 16 מתחילת הריצה); LINK 12 CLOSED AT CLOCKTIME 10 AM LINK 12 OPEN AT CLOCKTIME 8 PM (שני חוקים: הקו 12 נסגר שוב ושוב בשעה 10 בבוקר ונפתח בשעה 8 בערב לאורך כל הריצה)';
$ec_lang['lpn_library_control_ok']='✓ מובן';
$ec_lang['lpn_library_control_bad']='⚠ לא מובן';
$ec_lang['lpn_library_control_missing']='⚠ ברשת זו אין דבר בשם {id}';
$ec_lang['lpn_library_rules']='כללים';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rules_tip']='כלל פותח או סוגר קישור, או משנה את הגדרתו, כאשר מפלס מים, לחץ, ספיקה או הזמן מגיעים לערך נקוב. כלל יכול לבדוק יותר מתנאי אחד ויכול לציין את הפעולה שיש לנקוט כשהתנאי שגוי.';
$ec_lang['lpn_library_rule_add']='הוסיפו כלל';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rule_tip']='סעיף אחד בכל שורה. להלן תיאורים עם דוגמאות באותיות גדולות. שורה 1: שם הכלל, "RULE 1". שורה 2: תנאי, "IF TANK 2 LEVEL BELOW 17.1". שורה 3: פעולה, "THEN PUMP 9 STATUS IS OPEN". שורה 4: עדיפות, "PRIORITY 1". הוסיפו שורות "AND" או "OR" כדי לבדוק יותר מתנאי אחד, ושורות "ELSE" כדי לציין את הפעולה כשהתנאי שגוי. תנאי יכול לקרוא LEVEL, HEAD, GRADE, PRESSURE או DEMAND בצומת, FLOW, STATUS או SETTING בקישור, או TIME ו-CLOCKTIME ב-SYSTEM. השתמשו ביחידות פרויקט עקביות. מילות המפתח חייבות להיות באנגלית.';
$ec_lang['lpn_library_rule_ok']='✓ כלל זה נקרא';
$ec_lang['lpn_library_rule_bad']='⚠ לא ניתן היה לקרוא כלל זה';
// PER JUNCTION, so it is in the property popup and not in this box -- the Settings rule ("if it is
// for the entire project it is in Settings") drawn on its other side. Without it a pattern you
// author can only be used by making it the default one, which is not what a library is for.
// TWO DIFFERENT QUANTITIES, and the page shows both (Tom, 2026-08-25). The BASE demand is the
// number the user typed or the file stated; the DEMAND is that number with its pattern applied at
// the moment on the clock, which is what the pipes around the node actually carry. Reading Net3's
// junctions as "Demand" while the pipes carried 1.34 times as much made a labelling defect look
// like a solver defect. 'Demand' itself stays bpn_demand -- the concept-level label reuse this page
// already makes for it.
$ec_lang['lpn_field_base_demand']='דרישת בסיס';
// **REWORDED BY TOM, 2026-08-27**, for demand categories (Task 468): a junction's base demand is a
// LIST now, so "the base demand multiplied by its pattern" was true only of a one-category
// junction. The first sentence is his wording verbatim; the second is the one that was already
// there and is untouched, because it says the other thing this tip exists for -- that the number
// is a RESULT and not a field. The key has never been translated, so the reword cost nothing.
$ec_lang['lpn_result_demand_tip']='הספיקה שצומת זה שואב בצעד הזמן המוצג: כל דרישת בסיס מוכפלת בתבנית שלה, בסכום. זו תוצאה ולא קלט.';
$ec_lang['lpn_field_demand_pattern']='תבנית דרישה';
// A JUNCTION’S DEMAND IS A LIST (Task 468). The PATTERN says what KIND of user this is
// (“residential”); the CATEGORY says WHO it is (“Elm Acres”). Nothing validates a category and there
// is no list to choose one from, which is why the tip describes it rather than instructing.
$ec_lang['lpn_demand_add']='הוספת קטגוריית דרישה';
$ec_lang['lpn_demand_remove']='הסרת דרישה זו';
// A RESERVOIR AND A PUMP TAKE A PATTERN TOO, on the same rule: whole-project settings live in the
// Libraries box, one asset’s own choice lives in its property popup.
$ec_lang['lpn_field_head_pattern']='תבנית עומד';
$ec_lang['lpn_field_head_pattern_tip']='תבנית מפלס המים של מאגר זה במהלך ההרצה. העומד שלמעלה מוכפל בתבנית.';
$ec_lang['lpn_field_pump_speed']='מהירות יחסית';
$ec_lang['lpn_field_pump_speed_tip']='יחסית למהירות הסיבוב ששימשה ליצירת עקומת הביצועים המפורסמת של המשאבה. מתעלמים ממנו (לא מוכפל) אם יש תבנית מהירות.';
$ec_lang['lpn_field_speed_pattern']='תבנית מהירות';
$ec_lang['lpn_field_speed_pattern_tip']='כל רשומה בתבנית נותנת את המהירות היחסית לאותו חלק מההרצה, במקום להכפיל ערך בסיס.';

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
$ec_lang['lpn_search_menu']='חיפוש מקום לפי שם…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_search_tip']='ההרשאה מתבקשת בשימוש הראשון, מפני שהחיפושים נשלחים לשירות שמות המקומות של OpenStreetMap.';
$ec_lang['lpn_search_bar']='חיפוש לפי שם…';
// The four paragraphs of the ask: what is sent and to whom; why this is a separate question from
// the map pictures; the question itself; and what a no costs (nothing).
$ec_lang['lpn_search_consent_1']='חיפוש לפי שם מקום שולח את המילים שהקלדתם אל nominatim.openstreetmap.org, שירות שמות המקומות החינמי של קרן OpenStreetMap.';
$ec_lang['lpn_search_consent_2']='זהו שירות שונה מתצלומי מפת הרחובות שברקע הפרויקט שלכם. התצלומים אומרים רק היכן אתם מסתכלים. חיפוש אומר מה הקלדתם. שירות שמות המקומות יקבל את מילות החיפוש שלכם ואת כתובת ה-IP שלכם. איננו שולחים דבר נוסף, ואיננו שומרים שום רישום של החיפושים שלכם.';
$ec_lang['lpn_search_consent_3']='האם נוכל לשלוח את החיפושים שלכם לשירות שמות המקומות?';
$ec_lang['lpn_search_consent_4']='אם תגידו לא, כל השאר בעמוד זה ימשיך לפעול בדיוק כפי שהוא פועל כעת, כולל עבור אל קו רוחב וקו אורך. אנו זוכרים תשובת כן כדי שלא נצטרך לשאול שוב. תשובת לא אינה נשמרת כלל.';
$ec_lang['lpn_search_refused']='חיפוש שמות מקומות כבוי, ודבר לא נשלח. הפקודה עבור אל קו רוחב וקו אורך עדיין פועלת.';
$ec_lang['lpn_search_prompt']='חיפוש מקום לפי שם. עיר, רחוב, ציון דרך — לדוגמה: Petaluma, California';
$ec_lang['lpn_search_empty']='הזינו שם מקום לחיפוש.';
$ec_lang['lpn_search_working']='מחפש…';
$ec_lang['lpn_search_busy']='חיפוש כבר פועל. המתינו לסיומו.';
$ec_lang['lpn_search_choose']='יותר ממקום אחד תואם. איזה מהם?';
$ec_lang['lpn_search_nochoice']='שום דבר לא נבחר, כך שהמפה לא זזה.';
$ec_lang['lpn_search_badchoice']='זה אינו אחד המספרים ברשימה.';
$ec_lang['lpn_search_none']='לא נמצא דבר עבור שם זה.';
// Five different failures, five different next actions. Keep them distinct in translation too --
// "search failed" for all five is exactly what this set exists to avoid.
$ec_lang['lpn_search_rate']='שירות שמות המקומות הגביל את קצב הבקשות. המתינו דקה ונסו שוב.';
$ec_lang['lpn_search_http']='שירות שמות המקומות השיב בשגיאה.';
$ec_lang['lpn_search_timeout']='שירות שמות המקומות לא השיב בזמן. כל השאר בעמוד זה פועל בלעדיו.';
$ec_lang['lpn_search_unreadable']='שירות שמות המקומות החזיר תשובה שעמוד זה לא הצליח לקרוא.';
$ec_lang['lpn_search_offline']='לא הצלחנו להגיע לשירות שמות המקומות. ייתכן שאתם לא מחוברים לאינטרנט. כל השאר בעמוד זה פועל בלעדיו, כולל עבור אל קו רוחב וקו אורך.';
$ec_lang['lpn_search_toofast']='שירות שמות המקומות מאפשר חיפוש אחד בשנייה. נסו שוב בעוד רגע.';
$ec_lang['lpn_search_nofetch']='דפדפן זה אינו יכול להגיע לשירות שמות המקומות.';
// Shown three times -- the menu tip, the confirm and the result notice -- so that the three cannot
// drift into three different claims about the same data. One sentence, translated once.
$ec_lang['lpn_terrain_accuracy']='Mapbox מרכיב זאת ממאגרי נתוני רום ציבוריים רבים, ולכן הדיוק תלוי במיקום. במקום שקיים בו סקר לידאר לאומי, כגון USGS 3DEP ברוב ארצות הברית והמקבילים לו במקומות אחרים, הוא יכול להיות טוב ממטר אחד אופקית וכמה עשיריות מטר אנכית. במקום שקיימים בו רק נתונים גלובליים, הוא כ-30 מ׳ אופקית וכמה מטרים אנכית. Mapbox אינו מדווח איזה מקור חל. התייחסו אליו כאל מפת קווי גובה ולא כאל סקר, ואמתו כל ערך שהתכן תלוי בו.';
$ec_lang['lpn_terrain_consent_1']='מילוי רומים שולח את מיקום כל צומת שזקוק לרום — קו הרוחב וקו האורך שלו — אל api.mapbox.com, כדי לבדוק שם את גובה הקרקע.';
$ec_lang['lpn_terrain_consent_2']='זו שאלה שונה מתצלומי המפה שברקע הפרויקט שלכם. התצלומים אומרים רק היכן אתם מסתכלים. המיקומים האלה הם הרשת שלכם עצמה. Mapbox יקבל את הקואורדינטות האלה ואת כתובת ה-IP שלכם. איננו שולחים דבר נוסף: לא שם, לא צינורות, לא פרויקט. איננו שומרים שום רישום של כך, ושום דבר אינו נשמר במכשיר זה מלבד תשובתכם לשאלה זו.';
$ec_lang['lpn_terrain_consent_3']='האם נוכל לשלוח את מיקומי הצמתים שלכם ל-Mapbox?';
$ec_lang['lpn_terrain_consent_4']='אם תבחרו לא, כל השאר בעמוד זה ימשיך לפעול בדיוק כפי שהוא פועל כעת, ואפשר להזין רומים ביד כמו קודם. תשובת כן נשמרת כדי שלא נצטרך לשאול שוב. תשובת לא אינה נשמרת כלל.';
$ec_lang['lpn_terrain_refused']='הרומים לא מולאו, ודבר לא נשלח. אפשר להזין אותם ביד כמו קודם.';
// {n} is a whole number, {k} a whole number, {v} an elevation with its unit, {m} and {f} whole
// numbers. Substituted, never concatenated.
$ec_lang['lpn_terrain_confirm']='למלא את הרום של {n} צמתים מ-Mapbox DEM?';
$ec_lang['lpn_terrain_confirm_default_1']='לכל צומת כבר יש רום, ו-{n} מהם עדיין ב-{v}, שהוא הרום שצומת חדש מתחיל בו ולא רום שהוזן.';
$ec_lang['lpn_terrain_confirm_default_2']='להחליף את הרום של אותם צמתים ({n}) בערכים מ-Mapbox DEM?';
$ec_lang['lpn_terrain_keep']='ל-{k} צמתים כבר יש רום והוא לא ישונה.';
$ec_lang['lpn_terrain_undo']='ביטול אחד (Ctrl-Z) מחזיר את כולם בחזרה.';
$ec_lang['lpn_terrain_requests']='{n} בקשה/ות אל api.mapbox.com.';
$ec_lang['lpn_terrain_busy']='הרומים כבר בתהליך מילוי. המתינו לסיומו.';
$ec_lang['lpn_terrain_offmap']='מיקומי צמתים אלה אינם על מפת התוואי, כך ששום דבר לא נשלח.';
$ec_lang['lpn_terrain_too_wide']='צמתים אלה פרושים על חלק גדול מדי של כדור הארץ מכדי לקרוא בפעולה אחת ({n} בקשות אריחים). דבר לא נשלח.';
$ec_lang['lpn_terrain_cancelled']='שום דבר לא השתנה ושום דבר לא נשלח.';
$ec_lang['lpn_terrain_nofetch']='דפדפן זה אינו יכול להגיע אל שירות התוואי.';
$ec_lang['lpn_terrain_working']='קורא את פני הקרקע…';
// {status} is a number the service sent back, such as 403.
$ec_lang['lpn_terrain_denied']='שירות פני השטח דחה את הבקשה ({status}), ולכן שום רום לא שונה. ייתכן שאסימון Mapbox שבו אתר זה משתמש אינו מאפשר את כתובת האינטרנט שבה אתם נמצאים.';
$ec_lang['lpn_terrain_failed']='לא הצלחנו להגיע לשירות התוואי, כך ששום רום לא השתנה. ייתכן שאתם לא מחוברים לאינטרנט. כל השאר בעמוד זה פועל בלעדיו.';
// A 429 is the service asking us to slow down. It is not a refusal and not a lost network, so it
// gets its own sentence: the same request works in a minute.
$ec_lang['lpn_terrain_rate_limited']='שירות התוואי הגביל את קצב הבקשות (429), ולכן לא שונה אף רום. נסו שוב בעוד דקה.';
// Any other status the service sent back. {status} is that number.
$ec_lang['lpn_terrain_http']='שירות התוואי השיב בשגיאה ({status}), כך ששום רום לא שונה. שום דבר אינו פגום ברשת שלכם.';
// Said when the nodes asked about have no position on the Earth at all, which is what a projected
// project reports when this page has no transform for its coordinate system.
$ec_lang['lpn_terrain_no_place']='לאף אחד מהצמתים האלה אין מיקום על כדור הארץ, כך ששום דבר לא נשלח ושום רום לא שונה. קריאת פני הקרקע דורשת פרויקט בקו רוחב וקו אורך, או כזה בהטלה שעמוד זה יכול למקם.';
$ec_lang['lpn_terrain_done']='{n} רומים מולאו.';
$ec_lang['lpn_terrain_missed']='{m} לא היה ניתן לקרוא, והם עדיין ריקים.';
$ec_lang['lpn_terrain_partial']='{f} אריחי תוואי לא השיבו.';
$ec_lang['lpn_terrain_will_ids']='הצמתים האלה יקבלו רום: {ids}';
$ec_lang['lpn_terrain_keep_ids']='אותם צמתים הם: {ids}';
$ec_lang['lpn_terrain_filled_ids']='הצמתים האלה קיבלו רום: {ids}';
$ec_lang['lpn_terrain_blank_ids']='לצמתים האלה עדיין אין רום: {ids}';
$ec_lang['lpn_terrain_ids_more']='{ids}, ועוד {n}';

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
$ec_lang['lpn_analyze_menu']='ניתוח';
$ec_lang['lpn_analyze_menu_tip']='ניתוחים המריצים את הרשת על עותק: ספיקת כיבוי אש בכל צומת, האובדן של כל צינור, משאבה ושסתום, והדרישות מוגדלות או מוקטנות.';
$ec_lang['lpn_ff_menu']='ניתוח ספיקת כיבוי אש…';
$ec_lang['lpn_ff_menu_tip']='בדיקת ספיקת כיבוי אש בכל צומת שנבחר, ובדיקת ההשפעה על שאר המערכת';
$ec_lang['lpn_ff_title']='כיבוי אש: ניתוח ספיקה';
$ec_lang['lpn_ff_intro']='כל צומת בתורו שואב ספיקת כיבוי אש בנוסף לדרישה הקיימת שלו. ההרצה משתמשת בעותק של הרשת בצעד הזמן המוצג על המסך, ולכן דבר בפרויקט אינו משתנה.\n\nכשבפרויקט יש הדמיית תקופה מורחבת, צעד הדיווח הנבדק בוחר את התנאי: צעד הזמן שעל המסך, צעד דיווח נבחר, צעד הדיווח של הלחץ הנמוך ביותר בין הצמתים שנבדקו, או כל צעד דיווח. האפשרות האחרונה מריצה את הסריקה בכל צעד דיווח עם מפלסי המכלים, תבניות הדרישה ומצבי הקישורים של אותו צעד, ומציגה כל צומת בצעד הגרוע ביותר שלו, הצעד עם הספיקה הזמינה הנמוכה ביותר, בעמודה צעד הספיקה הנמוכה ביותר.\n\nספיקת כיבוי אש נבדקת בדרך כלל בדרישת יום מרבי, ולכן הגדירו תחילה את הרשת לתנאי זה.\n\nכל צומת שנבדק דורש כ-16 פתרונות של הרשת כולה, ולכן מערכת גדולה נמשכת דקות: בחרו את הצמתים לפני ההרצה, ועצרו בכל עת כדי לשמור את התוצאות החלקיות.';
$ec_lang['lpn_ff_scope']='צמתים לבדיקה';
$ec_lang['lpn_ff_all']='כל צמתי החיבור';
$ec_lang['lpn_ff_selected']='צמתי החיבור שנבחרו';
$ec_lang['lpn_ff_no_junctions']='לפרויקט זה אין עדיין צמתים, כך שאין מה לבדוק.';
$ec_lang['lpn_ff_no_selection']='אין צמתים נבחרים. בחרו צמתים או בחרו באפשרות כל הצמתים.';
$ec_lang['lpn_ff_skipped']='{n} האלמנטים הנבחרים אינם צמתים, כך שהם לא נבדקו.';
$ec_lang['lpn_ff_required']='ספיקת כיבוי אש נדרשת';
$ec_lang['lpn_ff_required_tip']='הספיקה הנדרשת בברז שריפה לפי קוד הכיבוי הרלוונטי או רשות הכיבוי. כל צומת נבדק מול ערך זה, אלא אם הוזנה לו ספיקת כיבוי אש נדרשת.';
$ec_lang['lpn_ff_required_own']='צמתים שיש להם ספיקת כיבוי אש נדרשת נפרדת נבדקים מול ערך זה במקום. מספרם: {n}.';
$ec_lang['lpn_ff_required_node_tip']='ספיקת כיבוי האש הנדרשת בצומת זה לשימוש הקרקע שהוא משרת, לפי קוד הכיבוי הרלוונטי או רשות הכיבוי. השאירו ריק כדי לבדוק את הצומת מול הערך בתיבה "כיבוי אש: ניתוח ספיקה".';
$ec_lang['lpn_ff_residual']='לחץ שארי לשמירה';
$ec_lang['lpn_ff_residual_tip']='הלחץ שהצומת חייב עדיין להחזיק בעוד הוא מספק את ספיקת כיבוי האש. AWWA M31 ו-NFPA 291 משתמשים ב-20 psi (140 kPa).';
$ec_lang['lpn_ff_design']='בדיקת תכן (השפעה על המערכת)';
$ec_lang['lpn_ff_design_tip']='שאלה נפרדת מהשאלה אם הצומת יכול לספק את הספיקה: כשהספיקה הזו נשאבת שם, האם צומת אחר יורד מתחת ללחץ המזערי שלו או צינור כלשהו חורג ממגבלת המהירות שלו? בדיקה זו אינה דורשת חישוב נוסף.';
$ec_lang['lpn_ff_design_off']='ללא';
$ec_lang['lpn_ff_design_all']='הכול';
$ec_lang['lpn_ff_design_selected']='הנבחרים';
$ec_lang['lpn_ff_design_no_selection']='היקף בדיקת התכן מוגדר לנבחרים, אך לא נבחרו נכסים. בחרו נכסים על המפה או בחרו באפשרות כולם.';
$ec_lang['lpn_ff_minpressure']='הלחץ הנמוך ביותר המותר במערכת';
$ec_lang['lpn_ff_minpressure_tip']='צומת שיורד מתחת לזה בעוד צומת אחר שואב את ספיקת כיבוי האש שלו מדווח כבעיית תכן.';
$ec_lang['lpn_ff_maxvelocity']='המהירות הגבוהה ביותר המותרת';
$ec_lang['lpn_ff_maxvelocity_tip']='צינור הפועל מעל זה בעוד ספיקת כיבוי אש נשאבת מדווח כבעיית תכן.';
// HOW HYDRANT LOSSES ARE ACCOUNTED FOR, STATED IN THE INTERFACE rather than left to be assumed
// (Tom, 2026-08-25: "I want to be very explicit and transparent... about how we account if at all
// for hydrant losses beyond the node."). IT LEADS WITH THE METHOD, NOT WITH THE ABSENCE: Tom read
// the first wording as "no losses are accounted for at the raw node", which is a hole in the tool
// rather than the deliberate and standard choice it actually is.
$ec_lang['lpn_ff_accounting']='הלחץ ממודל בצומת עצמו, השיטה הנפוצה. ברז השריפה, השלוחה שלו והזרבובית שלו אינם ממודלים, והלחץ בזרבובית נמוך מהלחץ בצומת.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_native']='נעשה שימוש בפותר המובנה.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_epanet']='נעשה שימוש במנוע EPANET.';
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
$ec_lang['lpn_ff_run_title']='הרצת ספיקת כיבוי אש';
$ec_lang['lpn_ff_calculate']='הרצה';
$ec_lang['lpn_ff_stop']='עצירה';
$ec_lang['lpn_ff_working']='עובד: {done} מתוך {total} צמתים.';
$ec_lang['lpn_ff_stopped']='נעצר לאחר {done} מתוך {total} צמתים. התוצאות למטה הן אלה שכבר הסתיימו.';
$ec_lang['lpn_ff_cost']='הרצה זו פתרה את כל הרשת {solves} פעמים.';
// The results are about the network as it stood when the run finished. Opening a different network
// still clears them; an edit to THIS one no longer does (Tom, 2026-09-21) -- the user decides when
// to look at fresh rings, with the Clear button below for whenever they want to do it themselves.
$ec_lang['lpn_ff_stale']='השרטוט השתנה, כך שתוצאות ספיקת כיבוי האש נמחקו. הריצו שוב.';
// Clears the rings on purpose -- the reader's own decision, not news the page has to break to them.
$ec_lang['lpn_ff_clear']='ניקוי טבעות';
// **COUNTED THE SAME WAY THE ROWS ARE READ, or the summary contradicts the table above it.** The
// two failure modes are independent -- a junction can miss its fire flow AND pull its neighbours
// down -- so these three do not add up to the number of junctions, and that is correct rather than
// a rounding slip. Said as three separate facts for that reason.
$ec_lang['lpn_ff_summary']='{clean} צמתים עברו את כל הבדיקות. {fire} צמתים נכשלו בספיקת כיבוי האש. {design} צמתים השפיעו על שאר המערכת.';
$ec_lang['lpn_ff_summary_error']='צמתים שלא ניתן היה לפתור ({n}).';
// ONE WIDE TABLE, NOT TWO REPORTS (Tom, 2026-08-30, with a competitor's own table in front of him:
// "Normally they are kind of wide and they include the information from both tables in one table.")
// One run has always produced one result set holding both answers per junction, so two headings
// were this page showing its own architecture rather than the answer.
//
// THE HEADINGS ARE OURS, NOT THE COMPETITOR'S. Every column below is the MEANING of one of theirs
// written in this page's own words, and each is kept as narrow as the meaning allows: column width
// is king, and mid-word wrap is cheaper than a wide column.
$ec_lang['lpn_ff_report_all']='כל צומת נבדק';
$ec_lang['lpn_ff_col_junction']='צומת';
$ec_lang['lpn_ff_col_static']='לחץ סטטי';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_col_static_tip']='הלחץ בצומת זה לפני שנשאבה ספיקת כיבוי אש כלשהי, כשדרישות המערכת הרגילות עדיין פועלות. שום דבר אינו נסגר כדי למדוד אותו, כך שזה אינו לחץ בספיקת אפס עבור המערכת; זה אותו לחץ שהמפה מציגה בצומת זה. גם AWWA M31 וגם NFPA 291 קוראים לקריאה זו הלחץ הסטטי, וזו נקודת ההתחלה של בדיקת ספיקת כיבוי אש.';
$ec_lang['lpn_ff_col_available']='ספיקה זמינה';
$ec_lang['lpn_ff_col_required']='ספיקה נדרשת';
$ec_lang['lpn_ff_col_residual']='שארי מוחזק';
$ec_lang['lpn_ff_col_atrequired']='לחץ בספיקה הנדרשת';
$ec_lang['lpn_ff_col_affected']='ההשפעה הגרועה ביותר';
$ec_lang['lpn_ff_col_limit']='מגבלת תכן';
// **THE CELL THAT SAYS THE QUESTION WAS NEVER ASKED.** A junction that cannot deliver the required
// flow is never checked for what it would pull down, because the design question is not asked at a
// flow that cannot be drawn (js/lpn-fireflow.js). That cell used to print the same dash a PASSING
// junction prints, where the dash means "checked, and nothing was pulled down" -- good news drawn
// as no news.
$ec_lang['lpn_ff_not_checked']='לא נבדק';
// **THE CELL FOR A JUNCTION THAT FAILED BEFORE THE TEST BEGAN.** If the residual is already unmet
// with nothing drawn, no fire flow test is run at all -- there is no available flow, no residual at
// it and no pressure at the required flow, because none of those was ever measured. A dash said
// that in a way nobody could read. Tom, 2026-09-02: *"I agree that a word or two is better."*
$ec_lang['lpn_ff_static_failed']='לחץ סטטי נכשל, ולכן לא נבדק';
// **THE LAST COLUMN NAMES WHAT WENT WRONG RATHER THAN GRADING THE JUNCTION** (Tom, 2026-09-02:
// *"What if we call it Failure modes and it can have two words, Fire and Design?"*). The two are
// independent: a junction can fail to deliver its fire flow AND pull its neighbours down, and the
// old single verdict could only name one of them.
$ec_lang['lpn_ff_col_modes']='אופני כשל';
$ec_lang['lpn_ff_mode_fire']='אש';
$ec_lang['lpn_ff_mode_design']='תכן';
// Nothing went wrong. A word, not a blank: a blank in this column would read as "not tested".
$ec_lang['lpn_ff_mode_none']='ללא';
$ec_lang['lpn_ff_col_solves']='הרצות';
// Which criterion the junction broke while drawing the required flow. A junction that broke nothing
// shows a dash, never one of these words.
$ec_lang['lpn_ff_limit_both']='לחץ ומהירות';
$ec_lang['lpn_ff_atleast']='יותר מ-{flow}';
$ec_lang['lpn_ff_more']='ועוד {n} מושפעים';
// Split from `lpn_ff_more` 2026-09-02 (Task 573 Wave 0). One string counted affected assets in
// the Worst effect cell and undisplayed junctions under the table; a gendered language must
// agree with one noun and would have been wrong at the other call site.
$ec_lang['lpn_ff_rows_more']='עוד {n} צמתים אינם מוצגים.';
$ec_lang['lpn_ff_rows_more_links']='עוד {n} קישורים אינם מוצגים.';
$ec_lang['lpn_ff_design_none']='כאשר ספיקת כיבוי האש של כל צומת שנבדק נשאבת בתורה, אף נכס בהיקף בדיקת התכן לא חרג ממגבלותיו.';
$ec_lang['lpn_ff_design_off_note']='ההשפעה על שאר המערכת לא נבדקה בהרצה זו.';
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
$ec_lang['lpn_ff_iso']='ה-Insurance Services Office (ISO) מזכה ברז שריפה בודד בלא יותר מ-{flow}. מגבלה זו אינה מיושמת כאן, מפני שצומת עשוי לייצג יותר מברז שריפה אחד.';
// Every way a junction can fail to produce a number is named. None of them is ever shown as a flow
// of zero: "there is no available fire flow" and "the available fire flow is zero" are different
// facts, and only the first one is ever true.
$ec_lang['lpn_ff_err_at_rest']='כבר מתחת ללחץ השארי לפני שנשאבה ספיקת כיבוי אש כלשהי';
$ec_lang['lpn_ff_err_converge']='הרשת לא התכנסה.';
$ec_lang['lpn_ff_err_solve']='הפותר דיווח על שגיאה ולא נתן תשובה.';
$ec_lang['lpn_ff_err_not_junction']='לא צומת';
$ec_lang['lpn_ff_err_unknown']='אין תוצאה. קוד שגיאה: {code}';

// ---- Water > Criticality analysis (Tom, 2026-09-30) -------------------------------------------
//
// Break each asset in turn, on a copy, and report what the system loses. "Criticality analysis" is
// the industry's term (WaterGEMS, InfoWater); EPANET has no such tool and no word for it. The run
// dialog, Run, Stop, the engine sentence and the cost line are fire flow's own keys.
//
// {n}, {done} and {total} are whole numbers; {pressure} is a pressure with its unit.
$ec_lang['lpn_crit_menu']='ניתוח קריטיות…';
$ec_lang['lpn_crit_menu_tip']='מסיר מהרשת כל צינור, משאבה ושסתום בתורו ומדווח על ההשפעה על המערכת.';
$ec_lang['lpn_crit_title']='קריטיות: ניתוח';
$ec_lang['lpn_crit_intro']='כל נכס מוצא מהרשת בתורו, והרשת נפתרת בצעד הזמן המוצג על המסך בתרחיש הפעיל. דבר בפרויקט אינו משתנה; כל ההרצה נעשית על עותק.\n\nכשבפרויקט יש הדמיית תקופה מורחבת, אפשר להגדיר את צעד הדיווח הנבדק ל-כל הריצה. כל הפסקה מוּדמית אז לאורך כל הריצה, והטבלה מדווחת על הלחץ הנמוך ביותר ועל צעד הדיווח שבו הוא מתרחש, על השעות שבהן צומת כלשהו נמצא מתחת ללחץ הנמוך ביותר המותר, על צעד הדיווח שבו מכל מתרוקן לראשונה, ועל הדרישה הגדולה ביותר שלא סופקה במהלך הריצה. הלחצים הנמוכים ביותר נקראים רק לפני שמכל מתרוקן.';
$ec_lang['lpn_crit_scope']='קישורים להפסקה';
$ec_lang['lpn_crit_scope_tip']='כל הצינורות, המשאבות והשסתומים, או רק אלה שנבחרו על המפה. בחרו את הקבוצה לפני ההרצה.';
$ec_lang['lpn_crit_scope_all']='כל הקישורים';
$ec_lang['lpn_crit_scope_selected']='הקישורים הנבחרים';
$ec_lang['lpn_crit_minpressure']='הלחץ הנמוך ביותר המותר';
$ec_lang['lpn_crit_minpressure_tip']='זהו אותו מספר כמו התיבה הלחץ הנמוך ביותר המותר במערכת של ניתוח ספיקת כיבוי אש. שינוי כאן משנה אותו שם.';
$ec_lang['lpn_crit_col_asset']='נכס';
$ec_lang['lpn_crit_col_unserved']='דרישה שלא סופקה';
$ec_lang['lpn_crit_col_cutoff']='צמתים שנותקו';
$ec_lang['lpn_crit_col_below']='צמתים מתחת למזערי';
$ec_lang['lpn_crit_summary']='נכסים שבהם נותרת דרישה בלי אספקה, צומת ללא אספקה, או צומת מתחת ל-{pressure} ({n} מתוך {total}).';
$ec_lang['lpn_crit_baseline_below']='צמתים שכבר מתחתיו בלי שום דבר שבור: {n}. הם אינם נספרים.';
$ec_lang['lpn_crit_working']='בעבודה: {done} מתוך {total} נכסים.';
$ec_lang['lpn_crit_stopped']='נעצר לאחר {done} מתוך {total} נכסים. התוצאות שלהלן הן אלה שכבר הסתיימו.';
$ec_lang['lpn_crit_no_selection']='אין קישורים נבחרים. בחרו קישורים או בחרו באפשרות כל הקישורים.';
$ec_lang['lpn_crit_no_links']='לפרויקט זה אין עדיין קישורים, כך שאין מה להפסיק.';
$ec_lang['lpn_crit_busy']='ניתוח אחר פועל. עצרו אותו, או המתינו לסיומו.';
$ec_lang['lpn_crit_skipped']='{n} מהאלמנטים הנבחרים אינם קישורים, כך שהם לא הופסקו.';
$ec_lang['lpn_crit_stale']='השרטוט השתנה, ולכן תוצאות ניתוח הקריטיות נמחקו. הריצו אותו שוב.';
$ec_lang['lpn_crit_skipdead']='דילוג על קצוות מתים';
$ec_lang['lpn_crit_skipdead_tip']='קישור קצה מת הוא קישור שהסרתו מנתקת צמתים שניתן להגיע אליהם רק דרכו, ללא מאגר או מכל מעבר לו. האובדן שלו הוא כל מה שמעבר לו, ולכן הוא אינו נפתר. הסיכום אומר כמה דולגו.';
$ec_lang['lpn_crit_skipped_dead']='קישורי קצה מת שדולגו: {n}. כל אחד מהם מנתק את כל מה שמעבר לו.';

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
$ec_lang['lpn_ds_menu']='קנה מידה לדרישות…';
$ec_lang['lpn_ds_menu_tip']='הכפלת הדרישות בעותק של הרשת וצפייה בלחצים ובמהירויות, או מציאת קנה המידה הגדול ביותר לדרישות שהמערכת יכולה לשאת.';
$ec_lang['lpn_ds_title']='דרישות: קנה מידה';
$ec_lang['lpn_ds_intro']='לחצו על הכפתור הרצה כדי להכפיל את הדרישות בצמתים שנבחרו במקדם הדרישה ולראות את הלחצים והמהירויות.\n\nלחצו על הכפתור חפש כדי למצוא את מקדם הדרישה הגדול ביותר, בקירוב של {step}, שבו כל הצמתים האלה שומרים לפחות על הלחץ הנמוך ביותר המותר; החיפוש נערך מ-0 עד {max}.\n\nשניהם פועלים על עותק של הרשת, הנפתר בצעד הזמן המוצג על המסך בתרחיש הפעיל, כך שדבר בפרויקט שלכם אינו משתנה. כברירת מחדל מוכפל רק צעד הזמן שעל המסך, ומפלסים ומצבים נלקחים ממנו. כשבפרויקט יש הדמיית תקופה מורחבת, הגדירו את צעד הדיווח הנבדק ל-כל הריצה כדי להכפיל את הדרישות לאורך כל הריצה: כל צעד דיווח נשפט, מכל שמתרוקן פוסל את המקדם, והתשובה נותנת את שם צעד הדיווח המגביל.';
$ec_lang['lpn_ds_scope']='צמתים לקנה מידה';
$ec_lang['lpn_ds_head_scale']='קנה מידה לדרישות';
$ec_lang['lpn_ds_multiplier']='מקדם דרישה';
$ec_lang['lpn_ds_multiplier_tip']='הגורם שבו כל דרישה מוכפלת; 1.5 הוא תוספת של 50%. הוא חל בנוסף למכפיל הדרישה של התרחיש הפעיל, שכבר כלול בדרישות, והוא אינו נשמר לעולם בפרויקט.';
$ec_lang['lpn_ds_head_search']='איזה מקדם דרישה המערכת יכולה לשאת?';
$ec_lang['lpn_ds_head_search_selected']='איזה מקדם דרישה הצמתים האלה יכולים לשאת?';
$ec_lang['lpn_ds_outside_below']='במקדם דרישה {m}, צמתים שלא נבחרו שלחצם נמוך מ-{pressure}: {n} ({ids}). הם אינם מגבילים תשובה זו.';
$ec_lang['lpn_ds_holds_max']='✓ כל צומת שומר על {pressure} עד מקדם דרישה {max}, קצה החיפוש.';
$ec_lang['lpn_ds_below_zero']='⚠ לפחות צומת אחד נמצא מתחת ל-{pressure} גם כשהדרישות המוכפלות הן אפס.';
$ec_lang['lpn_ds_found']='✓ כל צומת שנבדק שומר לפחות על {pressure} עד מקדם דרישה {m}.';
$ec_lang['lpn_ds_found_below']='⚠ הדרישות כפי שהוזנו (מקדם דרישה 1) משאירות לפחות צומת אחד מתחת ל-{pressure}. מקדם הדרישה הגדול ביותר ששומר על כל צומת ב-{pressure} או יותר הוא {m}.';
$ec_lang['lpn_ds_search_stopped']='החיפוש נעצר לפני שמצא תשובה.';
$ec_lang['lpn_ds_lowest_at']='במקדם דרישה {m}, הלחץ הנמוך ביותר הוא {pressure}, בצומת {id}.';
$ec_lang['lpn_ds_nosolve_at']='במקדם דרישה {m}, הרשת לא החזירה פתרון. {reason}';
$ec_lang['lpn_ds_scale_ok']='✓ במקדם דרישה {m}, כל צומת שומר על {pressure}.';
$ec_lang['lpn_ds_scale_below']='⚠ במקדם דרישה {m}, צמתים מתחת ל-{pressure}: {n}.';
$ec_lang['lpn_ds_scaled_selected']='צמתים שהוכפלו ונבדקו: {n}.';
$ec_lang['lpn_ds_head_lowest']='הלחצים הנמוכים ביותר';
$ec_lang['lpn_ds_head_velocity']='המהירויות הגבוהות ביותר';
$ec_lang['lpn_ds_col_link']='קישור';
$ec_lang['lpn_ds_col_scaled']='מוכפל';
$ec_lang['lpn_ds_col_scaled_tip']='כשהדרישות מוכפלות במקדם הדרישה.';
$ec_lang['lpn_ds_col_unscaled']='לא מוכפל';
$ec_lang['lpn_ds_col_unscaled_tip']='כשהדרישות הן כפי שהן בתרחיש הפעיל בצעד זמן זה, אותו ערך שהמפה מציגה.';
$ec_lang['lpn_ds_no_junctions']='בפרויקט זה עדיין אין צמתים, ולכן אין דרישות להכפיל.';
$ec_lang['lpn_ds_skipped']='אלמנטים שנבחרו ואינם צמתים, ונשארו כפי שהם: {n}.';
$ec_lang['lpn_ds_bad_multiplier']='הזינו מקדם דרישה של אפס או יותר, כגון 1.5.';
$ec_lang['lpn_ds_stale']='השרטוט השתנה, ולכן תוצאות קנה המידה לדרישות נמחקו. הריצו שוב.';
$ec_lang['lpn_analyze_at_time']='צעד זמן: {time}.';
$ec_lang['lpn_analyze_time_moved']='⚠ זה חושב ב-{time}, והשעון נמצא כעת ב-{now}. הריצו שוב לצעד הזמן המוצג על המסך.';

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
$ec_lang['lpn_file_import_survey']='נקודות סקר…';
$ec_lang['lpn_file_import_survey_tip']='קורא רשימת נקודות סקר מקובץ טקסט ויוצר צומת אחד בכל נקודה, תוך שימוש בערכי היצירה עבור כל מה שהקובץ אינו קובע. לא משורטטים צינורות אלא אם מסמנים קריאת התיאור כקודי שטח, וכל שורה שמדולגת מדווחת. הקואורדינטות נקראות במערכת הקואורדינטות שהפרויקט כבר משתמש בה, בין אם הוא מיוחס גיאוגרפית ובין אם לא.';
// GeoJSON import of Shapes (Task 779). Only points, lines and polygons come in, as Shapes; the
// network is imported from an EPANET file. Every feature not imported is named in the report.
$ec_lang['lpn_file_import_shapes']='קובץ GeoJSON…';
$ec_lang['lpn_file_import_shapes_tip']='קריאת הנקודות, הקווים והמצולעים של קובץ GeoJSON לתוך הפרויקט הזה כצורות. אלמנטי רשת שבקובץ אינם מיובאים; ייבאו את הרשת באמצעות קובץ, ייבוא, רשת, קובץ EPANET או קובץ, ייבוא, רשת, קובץ GeoJSON. הפרויקט חייב להיות מיוחס גיאוגרפית או לקבוע מערכת קואורדינטות.';
$ec_lang['lpn_file_import_gjnet']='קובץ GeoJSON…';
$ec_lang['lpn_file_import_gjnet_tip']='פותח קובץ GeoJSON כפרויקט חדש. נקודות מיובאות כצמתים, מאגרים או מכלים, וקווים כצינורות. קובץ שיוצא מהעמוד הזה נקרא כפי שנכתב; בכל קובץ אחר, שלב אחד ממפה את השדות שלו למאפיינים וליחידות.';
$ec_lang['lpn_gjnet_refuse_crs']='הקובץ {file} קובע את מערכת הקואורדינטות {crs}. מיקומי GeoJSON הם קווי רוחב וקווי אורך של WGS 84 (RFC 7946), והעמוד הזה אינו ממיר קובץ GeoJSON ממערכת אחרת. ייצאו את השכבה מה-GIS ב-EPSG:4326 (WGS 84), ואז ייבאו את הקובץ הזה.';
$ec_lang['lpn_gjnet_refuse_empty']='הקובץ {file} אינו מכיל נקודות או קווים.';
$ec_lang['lpn_gjnet_target_node_type']='סוג צומת';
$ec_lang['lpn_gjnet_target_custom']='מאפיין מותאם אישית';
$ec_lang['lpn_gjnet_target_skip']='לא לייבא';
$ec_lang['lpn_gjnet_points_heading']='שדות נקודה (צמתים, מאגרים ומכלים)';
$ec_lang['lpn_gjnet_lines_heading']='שדות קו (צינורות)';
$ec_lang['lpn_gjnet_no_fields']='לפריטים האלה אין שדות מאפיין.';
$ec_lang['lpn_gjnet_col_field']='שדה';
$ec_lang['lpn_gjnet_col_example']='דוגמה';
$ec_lang['lpn_gjnet_col_fills']='ממלא';
$ec_lang['lpn_gjnet_col_unit']='יחידה';
$ec_lang['lpn_gjnet_beta']='בטא: מבקשים משוב';
$ec_lang['lpn_gjnet_beta_tip']='הייבוא הזה נוסה על מעט קבצים מתוכנות GIS. כדי לדווח על בעיה או להציע שינוי, לחצו על {button} בעמוד ותארו את הקובץ.';
$ec_lang['lpn_gjnet_intro']='נמצאו {points} נקודות ו-{lines} קווים. נקודות מיובאות כצמתים, מאגרים או מכלים, וקווים כצינורות. בחרו את המאפיין שכל שדה ממלא ואת היחידה של כל מספר.';
$ec_lang['lpn_gjnet_other']='{n} פריטים אינם נקודות ואינם קווים ולא ייובאו; הדוח מפרט אותם.';
$ec_lang['lpn_gjnet_tolerance']='סבולת חיבור (m)';
$ec_lang['lpn_gjnet_tolerance_tip']='קצה של קו שנמצא במרחק הזה מנקודה, או מקצה של קו אחר, מחובר אליה. קצה של קו שרחוק מכל נקודה יותר מזה מקבל צומת חדש.';
$ec_lang['lpn_gjnet_working']='מייבא את {file}…';
$ec_lang['lpn_gjnet_title']='ייבוא רשת GeoJSON: {file}';
$ec_lang['lpn_gjnet_report_lead']='כל שינוי שנעשה בזמן הייבוא, וכל פריט שלא יובא, מפורטים להלן עם הסיבה:';
$ec_lang['lpn_gjnet_and_more']='ועוד {n}';
$ec_lang['lpn_gjnet_note_crs']='הקובץ קובע את מערכת הקואורדינטות {crs}, שהיא קווי רוחב וקווי אורך של WGS 84, המערכת ש-RFC 7946 דורש. המיקומים נקראו כפי שנקבעו.';
$ec_lang['lpn_gjnet_note_crs_nad83']='הקובץ קובע NAD83 (EPSG:4269). המיקומים שלו נקראו כ-WGS 84, מה שמציב אותם בטווח של כ-1 עד 2 מטר ממקומם ב-NAD83.';
$ec_lang['lpn_gjnet_note_skip_geometry']='לא יובא: הפריט אינו נקודה או קו.';
$ec_lang['lpn_gjnet_note_skip_kind']='לא יובא: הפריט אינו קובע node_type או link_type.';
$ec_lang['lpn_gjnet_note_skip_position']='לא יובא: מיקום אינו קו רוחב וקו אורך תקפים.';
$ec_lang['lpn_gjnet_note_skip_id']='לא יובא: השם אינו מזהה תקף, או שרכיב אחר מאותו סוג כבר נושא אותו.';
$ec_lang['lpn_gjnet_note_skip_no_node']='לא יובא: צומת ההתחלה או הסוף שצוין אינו בקובץ.';
$ec_lang['lpn_gjnet_note_skip_loop']='לא יובא: שני קצות הקו מצטרפים לאותו צומת.';
$ec_lang['lpn_gjnet_note_id_new']='הפריטים האלה אינם קובעים מזהה תקף ולכן הוקצה להם המזהה המוצג בסוגריים.';
$ec_lang['lpn_gjnet_note_id_dup']='המזהים האלה נקבעים ביותר מפריט אחד מאותו סוג. לכל פריט מאוחר יותר הוקצה המזהה המוצג בסוגריים.';
$ec_lang['lpn_gjnet_note_unmapped_id_point']='לא נבחר שדה למזהה הנקודה, ולכן לכל צומת שיובא מנקודה הוקצה מזהה.';
$ec_lang['lpn_gjnet_note_unmapped_id_line']='לא נבחר שדה למזהה הקו, ולכן לכל צינור הוקצה מזהה.';
$ec_lang['lpn_gjnet_note_skip_short']='לא יובא: קו דורש לפחות שני מיקומים.';
$ec_lang['lpn_gjnet_note_elev_taken']='הצמתים האלה אינם קובעים רום. לכל אחד ניתן הרום של הצומת המוצג בסוגריים: עבור צומת שנוסף בקצה קו, הצומת בקצה השני של הצינור שלו, ואחרת הצומת הקרוב ביותר שקובע רום.';
$ec_lang['lpn_gjnet_note_default_elev_added']='הצמתים האלה נוספו בקצות קווים ויש להם את הרום ברירת המחדל, {value}, כי אף צומת בקובץ אינו קובע רום.';
$ec_lang['lpn_gjnet_note_demand_kept']='למאגר או למכל אין דרישה, ולכן הדרישה שנקבעה בצמתים האלה נשמרה כמאפיין המותאם אישית {key}.';
$ec_lang['lpn_gjnet_note_parts']='לקווים הרב-חלקיים האלה יש חלקים שאינם מחוברים, והם יובאו כצינור אחד לכל חלק.';
$ec_lang['lpn_gjnet_note_parts_points']='הפריטים הרב-נקודתיים האלה יובאו כצומת אחד לכל נקודה.';
$ec_lang['lpn_gjnet_note_junction_added']='הצמתים האלה נוספו במקום שבו קצה של קו אינו בטווח {tol} מנקודה. לכל אחד יש את דרישת הבסיס ברירת המחדל.';
$ec_lang['lpn_gjnet_note_end_moved']='לצינורות האלה יש קצה בטווח {tol} מנקודה או מקצה קו אחר, אך לא עליה. הקצה חובר אליה; המרחק הגדול ביותר הוא {dist}.';
$ec_lang['lpn_gjnet_note_end_on_pipe']='קצות הקווים האלה נמצאים על הצינור המוצג בסוגריים, אך לא בקצה שלו, ואינם מחוברים אליו.';
$ec_lang['lpn_gjnet_note_z']='הנקודות האלה קובעות קואורדינטה שלישית, שלא יובאה.';
$ec_lang['lpn_gjnet_note_default_elev']='הצמתים האלה אינם קובעים רום ויש להם את הרום ברירת המחדל, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_elev']='לא נבחר שדה לרום, ולכן לכל צומת יש את הרום ברירת המחדל, {value}, ואורכים אוטומטיים אינם כוללים הפרש רום.';
$ec_lang['lpn_gjnet_note_default_demand']='הצמתים האלה אינם קובעים דרישת בסיס ויש להם את דרישת הבסיס ברירת המחדל, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_demand']='לא נבחר שדה לדרישת הבסיס, ולכן לכל צומת יש את דרישת הבסיס ברירת המחדל, {value}.';
$ec_lang['lpn_gjnet_note_default_diameter']='הצינורות האלה אינם קובעים קוטר ויש להם את הקוטר ברירת המחדל, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_diameter']='לא נבחר שדה לקוטר, ולכן לכל צינור יש את הקוטר ברירת המחדל, {value}.';
$ec_lang['lpn_gjnet_note_default_roughness']='הצינורות האלה אינם קובעים חספוס ויש להם את החספוס ברירת המחדל, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_roughness']='לא נבחר שדה לחספוס, ולכן לכל צינור יש את החספוס ברירת המחדל, {value}.';
$ec_lang['lpn_gjnet_note_default_k']='הצינורות האלה אינם קובעים מקדם הפסד מקומי, ולכן לכל אחד יש 0, כמו בקובץ EPANET שאינו קובע.';
$ec_lang['lpn_gjnet_note_unmapped_k']='לא נבחר שדה למקדם ההפסד המקומי, ולכן לכל צינור יש 0, כמו בקובץ EPANET שאינו קובע.';
$ec_lang['lpn_gjnet_note_default_tank']='למכלים האלה יש את עומקי המים וקוטר המכל ברירת המחדל.';
$ec_lang['lpn_gjnet_note_length_auto']='הצינורות האלה אינם קובעים אורך. כל אורך מחושב מהקו (אוטומטי).';
$ec_lang['lpn_gjnet_note_unmapped_length']='לא נבחר שדה לאורך, ולכן כל אורך צינור מחושב מהקו (אוטומטי).';
$ec_lang['lpn_gjnet_note_value_unread']='הערכים האלה אינם מספרים או שאינם מזוהים, ולא נעשה בהם שימוש.';
$ec_lang['lpn_gjnet_note_field_skipped']='השדות האלה לא יובאו, כפי שנבחר.';
$ec_lang['lpn_gjnet_note_field_custom']='השדות האלה יובאו כמאפיינים מותאמים אישית.';
$ec_lang['lpn_gjnet_note_results']='התוצאות שבקובץ לא יובאו. חשב מחשב אותן מחדש.';
$ec_lang['lpn_gjnet_note_demand_rows']='לצמתים האלה היו כמה שורות דרישה. קובץ GeoJSON מחזיק רק את הראשונה, והיא יובאה.';
$ec_lang['lpn_gjnet_note_pipe_type']='הצינורות האלה קובעים את סוג הצינור המוצג בסוגריים, שההגדרה שלו אינה מוחזקת בקובץ GeoJSON. סוג הצינור לא יובא; הקוטר והחספוס שנקבעו בקובץ יובאו.';
$ec_lang['lpn_gjnet_note_pattern_conflict']='התבניות האלה נקבעות במכפילים שונים בפריטים שונים. נעשה שימוש בראשונה.';
$ec_lang['lpn_gjnet_note_end_off_node']='הקו של כל אחד מהקישורים האלה אינו מתחיל או מסתיים בצומת שלו. נעשה שימוש במיקום הצומת.';
$ec_lang['lpn_gjnet_note_not_held']='קובץ GeoJSON אינו מחזיק בקרות, כללים, הגדרות זמן, טקסטים, אפשרויות EPANET או את הספריות של סוגי צינורות, אביזרים ועקומות נצילות, ולכן שום דבר מאלה לא יובא.';
$ec_lang['lpn_geojson_import_done']='יובאו {n} צורות מתוך {file}.';
$ec_lang['lpn_geojson_import_done_one']='יובאה צורה אחת מתוך {file}.';
$ec_lang['lpn_geojson_import_renamed']='לא ניתן להשתמש ב-{n} שמות של אובייקטים כמזהי צורה. כל צורה קיבלה מזהה אחר ושומרת את שם האובייקט שלה: {list}.';
$ec_lang['lpn_geojson_import_renamed_one']='לא ניתן להשתמש בשם אובייקט אחד כמזהה צורה. הצורה קיבלה מזהה אחר ושומרת את שם האובייקט שלה: {list}.';
$ec_lang['lpn_geojson_import_skipped']='{n} אובייקטים לא יובאו: {list}.';
$ec_lang['lpn_geojson_import_skipped_one']='אובייקט אחד לא יובא: {list}.';
$ec_lang['lpn_geojson_import_why_network']='אלמנט רשת';
$ec_lang['lpn_geojson_import_why_geometry']='אינו נקודה, קו או מצולע';
$ec_lang['lpn_geojson_import_why_position']='המיקום אינו קו רוחב וקו אורך תקפים';
$ec_lang['lpn_geojson_import_holes']='{n} חורים במצולעים לא יובאו. לצורה יש גבול אחד.';
$ec_lang['lpn_geojson_import_holes_one']='חור אחד במצולע לא יובא. לצורה יש גבול אחד.';
$ec_lang['lpn_geojson_import_parts']='{n} אובייקטים מרובי חלקים יובאו כצורה אחת לכל חלק.';
$ec_lang['lpn_geojson_import_parts_one']='אובייקט אחד מרובה חלקים יובא כצורה אחת לכל חלק.';
$ec_lang['lpn_geojson_import_local']='המיקומים ב-GeoJSON הם קווי רוחב וקווי אורך, ולפרויקט זה אין מקום על פני כדור הארץ שאליו אפשר להמיר אותם. ייחסו אותו תחילה גיאוגרפית באמצעות מפה, מפת העולם, צירוף, ואז ייבאו שוב.';
$ec_lang['lpn_geojson_import_unreadable']='{file} אינו קובץ GeoJSON: {detail}';
$ec_lang['lpn_file_import_dxf']='קובץ DXF…';
$ec_lang['lpn_file_import_dxf_tip']='קורא את הנקודות, הקווים והפוליליינים של קובץ DXF בפורמט ASCII לתוך פרויקט זה כצורות, ושם כל שכבה נשמר כמאפיין. ישויות אחרות נספרות ומפורטות ואינן מיובאות. הקואורדינטות נקראות כ-X ו-Y של פרויקט זה, ללא המרה.';
$ec_lang['lpn_file_import_shp']='קובץ Shapefile…';
$ec_lang['lpn_file_import_shp_tip']='קורא את הנקודות, הקווים והמצולעים של קובץ Shapefile של ESRI לתוך פרויקט זה כצורות, ועמודות התכונות נשמרות כמאפיינים. בחרו את קובץ ה-zip, או את קובץ ה-shp יחד עם ה-shx, ה-dbf וה-prj שלו (החזיקו Ctrl או Shift כדי לבחור כמה קבצים). קואורדינטות במערכת קואורדינטות השונה מזו של הפרויקט מומרות, וההודעה מציינת זאת.';
$ec_lang['lpn_dxf_import_skipped']='{n} ישויות לא יובאו: {list}.';
$ec_lang['lpn_dxf_import_skipped_one']='ישות אחת לא יובאה: {list}.';
$ec_lang['lpn_dxf_import_inblocks']='בהגדרות בלוקים';
$ec_lang['lpn_dxf_import_bulge']='ל-{n} פוליליינים יש מקטעי קשת, שיובאו כמקטעים ישרים בין קודקודיהם.';
$ec_lang['lpn_dxf_import_bulge_one']='לפוליליין אחד יש מקטעי קשת, שיובאו כמקטעים ישרים בין קודקודיו.';
$ec_lang['lpn_dxf_import_units']='השרטוט קובע את יחידותיו כ-{theirs} והפרויקט משתמש ב-{ours}. המספרים לא שונו.';
$ec_lang['lpn_dxf_import_refuse_geo']='שרטוט DXF הוא מישורי, והפרויקט הזה במערכת של קו רוחב וקו אורך, ולכן לקואורדינטות של {file} אין בו מקום. השתמשו ב"המרה בשם…" כדי להעתיק את הפרויקט למערכת קואורדינטות, ואז ייבאו שוב.';
$ec_lang['lpn_dxf_import_unreadable']='{file} אינו קובץ DXF בפורמט ASCII.';
$ec_lang['lpn_dxf_import_binary']='{file} הוא קובץ DXF בינארי. שמרו אותו מתוכנת ה-CAD כקובץ DXF בפורמט ASCII, ואז ייבאו שוב.';
$ec_lang['lpn_shapes_import_frame']='הקואורדינטות נקראו כ{frame}, ללא המרה.';
$ec_lang['lpn_shapes_frame_xy']='-X ו-Y של פרויקט זה';
$ec_lang['lpn_shapes_frame_latlon']='קו רוחב וקו אורך';
$ec_lang['lpn_shp_import_skipped']='{n} רשומות לא יובאו, מפני שסוג הצורה שלהן אינו נקרא: {list}.';
$ec_lang['lpn_shp_import_skipped_one']='רשומה אחת לא יובאה, מפני שסוג הצורה שלה אינו נקרא: {list}.';
$ec_lang['lpn_shp_import_attrs']='עמודות תכונות שנשמרו כמאפיינים של כל צורה: {list}.';
$ec_lang['lpn_shp_import_noprj']='אין קובץ prj, ולכן הקואורדינטות נקראו כ{frame}, ללא המרה.';
$ec_lang['lpn_shp_import_prj_same']='קובץ ה-prj קובע {crs}, מערכת הקואורדינטות של פרויקט זה, ולכן הקואורדינטות לא שונו.';
$ec_lang['lpn_shp_import_converted']='הקואורדינטות הן קו רוחב וקו אורך. הן הומרו ל-{crs} באמצעות התמרה שבה המפה משתמשת.';
$ec_lang['lpn_shp_import_prj_other']='קובץ ה-prj קובע {theirs}. הפרויקט הזה אינו קובע מערכת קואורדינטות, ולכן הקואורדינטות נקראו כ{frame}, ללא המרה.';
$ec_lang['lpn_shp_import_refuse_local']='{file} הוא בקו רוחב וקו אורך, ולפרויקט זה אין מקום על פני כדור הארץ שאליו אפשר להמיר אותם. ייחסו אותו תחילה גיאוגרפית באמצעות מפה, מפת העולם, צירוף, ואז ייבאו שוב.';
$ec_lang['lpn_shp_import_refuse_crs']='{file} קובע {theirs}, והפרויקט הזה ב-{ours}. דבר לא יובא ודבר לא הומר.';
$ec_lang['lpn_shp_import_refuse_range']='ל-{file} אין קובץ prj, והקואורדינטות שלו אינן קווי רוחב וקווי אורך, ולכן אי אפשר למקם אותן בפרויקט זה.';
$ec_lang['lpn_shp_import_noshp']='{file} אינו כולל קובץ shp. בחרו את קובץ ה-zip של Shapefile, או את קובץ ה-shp יחד עם ה-shx, ה-dbf וה-prj שלו (החזיקו Ctrl או Shift כדי לבחור כמה קבצים).';
$ec_lang['lpn_shp_import_manyshp']='{file} כולל יותר מ-Shapefile אחד. ייבאו אחד בכל פעם.';
$ec_lang['lpn_shp_import_unreadable']='{file} אינו Shapefile שעמוד זה יכול לקרוא: {detail}';
$ec_lang['lpn_shp_import_pick_hint']='Shapefile הוא כמה קבצים. בחרו את קובץ ה-shp יחד עם ה-shx, ה-dbf וה-prj שלו (החזיקו Ctrl או Shift כדי לבחור כמה קבצים), או בחרו את קובץ ה-zip.';
$ec_lang['lpn_shp_import_webmerc_ask']='ל-{file} אין קובץ prj, והמספרים שבו אינם קווי רוחב וקווי אורך, אך הם מתאימים למטרים של Web Mercator (EPSG:3857), המערכת שבה משתמשים QGIS ומפות אינטרנט. לייבא אותם כ-EPSG:3857 ולהמיר אותם לפרויקט זה?';
$ec_lang['lpn_shp_import_webmerc_ok']='ייבוא כ-EPSG:3857';
$ec_lang['lpn_shp_import_webmerc_far_ask']='{file} קובע {theirs}, ובקריאה במערכת זו הקואורדינטות שלו נופלות {km} ק״מ מפרויקט זה. בקריאה כמטרים של Web Mercator (EPSG:3857), המערכת שבה משתמשים QGIS ומפות אינטרנט, הן נופלות במקום שבו נמצא פרויקט זה. לייבא אותם כ-EPSG:3857 ולהמיר אותם לפרויקט זה?';
$ec_lang['lpn_shp_import_reprojected']='הקואורדינטות הומרו מ-{theirs} ל-{ours}.';
$ec_lang['lpn_shp_import_unplaced']='ל-{n} רשומות יש קואורדינטות שהפרויקט הזה אינו יכול למקם, כגון קו רוחב מעבר לגבול המפה. מספרי הרשומות: {list}.';
$ec_lang['lpn_shp_import_unplaced_one']='לרשומה אחת יש קואורדינטות שהפרויקט הזה אינו יכול למקם, כגון קו רוחב מעבר לגבול המפה. מספר הרשומה: {list}.';
$ec_lang['lpn_shapes_import_none']='דבר לא יובא מתוך {file}.';
$ec_lang['lpn_shp_import_convert_hint']='השתמשו ב"המרה בשם…" כדי להעתיק את הפרויקט ל-{theirs}, ואז ייבאו שוב.';
$ec_lang['lpn_shp_import_damaged']='{file} פגום או קטוע, ולכן דבר לא יובא.';
$ec_lang['lpn_shp_import_deleted']='{n} רשומות המסומנות כמחוקות בקובץ ה-dbf לא יובאו.';
$ec_lang['lpn_shp_import_deleted_one']='רשומה אחת המסומנת כמחוקה בקובץ ה-dbf לא יובאה.';
$ec_lang['lpn_dxf_import_paperspace']='במרחב נייר';
$ec_lang['lpn_shapes_import_more']='ועוד {n}';
$ec_lang['lpn_survey_read_error']='לא ניתן היה לקרוא קובץ זה מהדיסק שלכם.';
$ec_lang['lpn_survey_cancelled']='שום דבר לא נוצר ושום דבר לא השתנה.';
// What the project calls its two axes, for a sentence js/lpn-survey.js writes about a column. The
// page's own axisNames() answers this for a project that is open; these two are the fallback for a
// reading done before there is one, and they are the surveyor's own words rather than the map's.
// A column in a file that states no names of its own. Counted from 1, the way a spreadsheet does.
$ec_lang['lpn_survey_err_empty']='קובץ זה ריק.';
$ec_lang['lpn_survey_err_unreadable']='לא ניתן היה לקרוא קובץ זה כרשימת נקודות סקר.';
$ec_lang['lpn_survey_err_ambiguous_coord']='יותר מעמודה אחת בקובץ זה יכולה להיות ה-{axis} ({detail}), ועמוד זה לא יבחר ביניהן. השאירו רק אחת מהן בשם {axis} ונסו שוב.';
$ec_lang['lpn_survey_err_no_points']='אף שורה בקובץ זה לא ניתנה לקריאה כנקודת סקר. שורות שנקראו: {detail}';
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
$ec_lang['lpn_survey_format_label']='פורמט הקובץ:';
$ec_lang['lpn_survey_format_internal']='מוגדר פנימית';
$ec_lang['lpn_survey_create']='יצירת צמתים';
// Which of the two answered for THIS file, said out loud, so the reader can see that a header beat
// the chooser rather than taking it on trust.
$ec_lang['lpn_survey_note_header_unread']='השורה הראשונה דולגה: היא אינה נותנת שם לאף עמודה שעמוד זה מכיר.';
$ec_lang['lpn_survey_type_label']='סוג הצומת:';
$ec_lang['lpn_survey_confirm_junction']='נמצאו {n} צמתים. להמשיך?';
$ec_lang['lpn_survey_confirm_reservoir']='נמצאו {n} מאגרים. להמשיך?';
$ec_lang['lpn_survey_confirm_tank']='נמצאו {n} מכלים. להמשיך?';
$ec_lang['lpn_survey_report_junction']='יובאו {n} צמתים, {m} מהם עם רום.';
$ec_lang['lpn_survey_report_reservoir']='יובאו {n} מאגרים, {m} מהם עם רום.';
$ec_lang['lpn_survey_report_tank']='יובאו {n} מכלים, {m} מהם עם רום.';
$ec_lang['lpn_survey_report_clean']='כל נקודה בקובץ יובאה ללא שינוי.';
$ec_lang['lpn_survey_report_notes']='שגיאות והערות ייבוא:';
$ec_lang['lpn_survey_sev_error']='שגיאה';
$ec_lang['lpn_survey_sev_warning']='אזהרה';
$ec_lang['lpn_survey_note_line']='שורה {line}:‏ {sev}:‏ {code}:‏ {text}';
$ec_lang['lpn_survey_note_row_short']='יש פחות מדי עמודות עבור פורמט הקובץ שלמעלה.';
$ec_lang['lpn_survey_note_coord_missing']='התא של {axis} ריק.';
$ec_lang['lpn_survey_note_bad_coord']='ה-{axis} אינו נקרא כמספר.';
$ec_lang['lpn_survey_note_coord_range']='ה-{axis} מחוץ לטווח שפרויקט זה מאפשר.';
$ec_lang['lpn_survey_note_bad_elev']='רום לא מספרי. יובא בלי רום.';
$ec_lang['lpn_survey_note_ambiguous_elev']='יותר מעמודה אחת יכלה להיות הרום, כך שאף אחת מהן לא נקראה.';
$ec_lang['lpn_survey_note_blank_rows']='שורות ריקות דולגו: {detail}.';
$ec_lang['lpn_survey_note_id_duplicate']='השם כבר בשימוש קודם בקובץ זה, הוקצה שם חדש.';
$ec_lang['lpn_survey_note_id_taken']='השם כבר קיים בפרויקט, הוקצה שם חדש.';
$ec_lang['lpn_survey_note_id_invalid']='לא ניתן להשתמש בשם זה כאן, הוקצה שם חדש.';
// Field codes (Task 771): the Description read as Carlson-style codes. See dev/survey-codes.md.
$ec_lang['lpn_survey_codes_toggle']='קריאת התיאור כקודי שטח';
$ec_lang['lpn_survey_codes_tip']='קוראים את המילה הראשונה בכל תיאור כקוד מהטבלה. נקודות בעלות אותו קוד קו מתחברות לצינור אחד לפי סדר הקובץ, ו-WL1 ו-WL2 הם קווים נפרדים. ‎+0 פותח קו, ‎-0 מסיים אחד, ו-CLO סוגר אחד. JPN ואחריו שם נקודה מתחבר לנקודה זו (Carlson), ו-Civil 3D כותב אותו CPN.';
$ec_lang['lpn_survey_codes_col_code']='קוד';
$ec_lang['lpn_survey_codes_col_type']='סוג אלמנט';
$ec_lang['lpn_survey_codes_add']='הוספת קוד';
$ec_lang['lpn_survey_codes_remove']='הסרת קוד';
$ec_lang['lpn_survey_confirm_coded']='נמצאו {j} צמתים, {r} מאגרים, {t} מכלים ו-{p} צינורות. להמשיך?';
$ec_lang['lpn_survey_report_coded']='יובאו {j} צמתים, {r} מאגרים, {t} מכלים ו-{p} צינורות, {m} מהצמתים עם רום.';
$ec_lang['lpn_survey_note_code_unknown']='הקוד אינו בטבלת הקודים, יובא כסוג הצומת שנבחר למעלה.';
$ec_lang['lpn_survey_note_code_two_nodes']='יותר מקוד צומת אחד, נעשה שימוש בראשון.';
$ec_lang['lpn_survey_note_code_unread']='לא כל מילה היא קוד שהעמוד קורא, והיא נשמרת בתיאור.';
$ec_lang['lpn_survey_note_vertex_text']='לא כל מילה היא קוד שהעמוד קורא, ולנקודת עיקול אין תיאור.';
$ec_lang['lpn_survey_note_join_missing']='JPN או CPN מציינים נקודה שאינה בקובץ זה או בפרויקט, לא שורטט עבורה צינור.';
$ec_lang['lpn_survey_note_join_no_line']='JPN או CPN בנקודה ללא קוד קו, לא שורטט עבורה צינור.';
$ec_lang['lpn_survey_note_pipe_one_node']='קו זה חוזר לאותו צומת בלי צומת אחר ביניהם, לא שורטט עבורו צינור.';
$ec_lang['lpn_survey_note_line_one_point']='הנקודה היחידה בקו שלה, לא שורטט ממנה צינור.';
$ec_lang['lpn_survey_note_vertices']='נקודות שהפכו לנקודות עיקול של צינור: {detail}. לנקודת עיקול אין שם, רום או תיאור.';
$ec_lang['lpn_survey_note_no_desc']='קודי שטח מופעלים, אך בקובץ זה אין עמודת תיאור, ולכן לא נקראו קודים.';
$ec_lang['lpn_survey_note_ring_junction']='נקודה זו הפכה לצומת כדי שהטבעת תיסגר.';
$ec_lang['lpn_survey_note_pipe_zero_length']='נקודה זו נמצאת באותו מקום כמו הצומת שלפניה, ולכן לצינור שביניהם אין אורך.';
$ec_lang['lpn_survey_note_node_on_pipe']='נקודה זו נמצאת בדיוק על צינור שאינה מחוברת אליו. אם הם מחוברים, הוסיפו JPN כדי לציין זאת.';
$ec_lang['lpn_settings_demand_model']='מודל דרישה';
$ec_lang['lpn_settings_demand_model_tip']='בחרו כיצד צמתים מקבלים ספיקה. מודל מונחה דרישה (DDA) מספק כל דרישה במלואה, יהיה הלחץ אשר יהיה. מודל מונחה לחץ (PDA) מספק פחות מהדרישה במקום שהלחץ נמוך מהלחץ הנדרש, ורק פותר EPANET מחשב אותו.';
$ec_lang['lpn_settings_demand_model_dda']='מונחה דרישה';
$ec_lang['lpn_settings_demand_model_pda']='מונחה לחץ';
$ec_lang['lpn_settings_min_pressure']='לחץ מזערי';
$ec_lang['lpn_settings_min_pressure_tip']='הזינו את הלחץ שבו או מתחתיו צומת אינו מקבל ספיקה. השתמשו ביחידת הלחץ של פרויקט זה.';
$ec_lang['lpn_settings_req_pressure']='לחץ נדרש';
$ec_lang['lpn_settings_req_pressure_tip']='הזינו את הלחץ שבו או מעליו צומת מקבל את הדרישה במלואה. הוא חייב להיות גדול מהלחץ המזערי. השתמשו ביחידת הלחץ של פרויקט זה. השאירו ריק כדי להשתמש בברירת המחדל של EPANET, שהיא ב-psi ליחידות ספיקה אמריקאיות ובמטרים בשאר המקרים.';
$ec_lang['lpn_settings_pressure_exponent']='מעריך הלחץ';
$ec_lang['lpn_settings_pressure_exponent_tip']='הזינו את מעריך העקום העולה מאפס ספיקה בלחץ המזערי עד הדרישה המלאה בלחץ הנדרש.';
$ec_lang['lpn_result_delivered_demand']='דרישה שסופקה';
$ec_lang['lpn_result_delivered_demand_tip']='הספיקה שצומת זה מקבל בפועל במודל דרישה מונחה לחץ. היא קטנה מהדרישה כשהלחץ נמוך מהלחץ הנדרש.';
$ec_lang['lpn_result_demand_deficit']='גירעון דרישה';
$ec_lang['lpn_result_demand_deficit_tip']='הדרישה בצומת זה שאינה מסופקת, מפני שהלחץ נמוך מהלחץ הנדרש.';
$ec_lang['lpn_pda_deficit_note']='צמתים שמקבלים פחות מהדרישה שלהם: {n}.';
$ec_lang['lpn_diag_pda_pressures']='הלחץ הנדרש חייב להיות גדול מהלחץ המזערי. שנו אחד מהם בהגדרות.';
$ec_lang['lpn_inp_drop_pressure_unit']='קובץ זה מציין יחידת לחץ שונה מזו שהעמוד קורא ליחידת הספיקה שלו, שהיא psi ביחידות אמריקאיות ומטרים בשאר המקרים. כל הלחצים בקובץ נקראים כך, ולכן בדקו את הגדרות השסתומים, המטפטפים והגבולות המונחי לחץ שהוא מכיל. השורה נשמרת וכתובה בחזרה.';

// Map > Screenshot (Tom, 2026-10-05): a snipping tool that re-draws the dragged map area larger than its screen size (3x unless the Screenshot box says otherwise).
$ec_lang['lpn_screenshot_menu']='צילום מסך';
$ec_lang['lpn_screenshot_tip']='צילום של אזור המפה שגררתם, ברזולוציה גבוהה מזו של המסך. סמנו עליו, ולאחר מכן העתיקו אותו לדוח בלחיצה על הכפתור העתק. לחצו בלי לגרור כדי לצלם את כל המפה.';
$ec_lang['lpn_screenshot_hint']='גררו מלבן על המפה, או לחצו לצילום כל המפה. Esc מבטל.';
$ec_lang['lpn_screenshot_copied']='צילום המסך הועתק.';
$ec_lang['lpn_screenshot_saved']='הלוח אינו זמין כאן, ולכן צילום המסך הורד כקובץ PNG.';
$ec_lang['lpn_screenshot_no_basemap']='לא ניתן היה לכלול את מפת הרחובות או תצלום הלוויין.';
$ec_lang['lpn_screenshot_failed']='לא ניתן היה ליצור את צילום המסך.';
$ec_lang['lpn_snip_hint_free']='גררו סביב האזור לגזירה, או לחצו לכל המפה. Esc מבטל.';
$ec_lang['lpn_snip_tip_rect']='גזירת מלבן (S)';
$ec_lang['lpn_snip_tip_free']='גזירת צורה חופשית (S)';
$ec_lang['lpn_snip_tip_mode']='צורת הגזירה';
$ec_lang['lpn_snip_tip_map']='צילום מסך של כל המפה';
$ec_lang['lpn_snip_tip_pen']='עט';
$ec_lang['lpn_snip_tip_eraser']='מחק: לחצו על קו כדי להסיר אותו (E)';
$ec_lang['lpn_snip_tip_undo']='ביטול (Ctrl+Z)';
$ec_lang['lpn_snip_tip_redo']='ביצוע חוזר (Ctrl+Y)';
$ec_lang['lpn_snip_tip_copy']='העתקה (Ctrl+C)';
$ec_lang['lpn_screenshot_scale_tip']='גודל התמונה כמכפלה של האזור שעל המסך. גדול יותר חד יותר ויוצר קובץ גדול יותר.';
$ec_lang['lpn_prop_label_unit']='{label} ({unit})';
$ec_lang['lpn_prop_label_symbol_unit']='{label}, {symbol} ({unit})';
$ec_lang['lpn_prop_label_symbol']='{label}, {symbol}';
$ec_lang['lpn_guide_page_open']='פתיחת היישום';
$ec_lang['lpn_guide_page_desc']='מדריך למשתמש של {name}: עמוד אחד לכל פרק, מהמפה והמאפיינים ועד תרחישים, ניתוח ספיקת כיבוי אש וניתוח קריטיות.';
$ec_lang['lpn_guide_page_what']='{name} הוא יישום אינטרנט חינמי למידול רשתות להולכת מים, הרחבה של EPANET.';
$ec_lang['lpn_guide_page_missing']='אין פרק כזה. הפרקים מפורטים להלן.';
$ec_lang['lpn_guide_text_demands_box']='מפרטת את קטגוריות הדרישה של הצומת הנבחר, שורה לכל קטגוריה, עם הדרישה הבסיסית ותבנית הדרישה של כל קטגוריה. כפתור הפלוס מוסיף קטגוריה. כשיש יותר מקטגוריה אחת, הדרישה הבסיסית במאפיינים היא הסכום שלהן ומיועדת לקריאה בלבד. לקוחות שמרוכזים בצומת מפורטים עם הדרישה שלהם. בתרחיש, עריכה היא ערך מותאם והבסיס אינו משתנה.';
$ec_lang['lpn_guide_scn_move_term']='העברה או מיזוג בין תרחישים';
$ec_lang['lpn_guide_scn_move_def']='<p>כדי להעביר או למזג רכיבים מתרחיש אחד לאחר, פתחו את הטבלה שלהם, השתמשו בתפריט ההקשר של לחצן העכבר הימני כדי לבחור <strong>הצגת תרחישים</strong>, ואז הגדירו את המתג <strong>פעיל</strong>? ואת <strong>ניקוי ערך מותאם</strong> לפי הצורך בכל תרחיש.</p>';
$ec_lang['lpn_guide_cmp_byasset_def']='<p>מתחת לטבלה, <strong>תוצאות לפי אלמנט</strong> מפרטת שורה אחת לכל אלמנט מהסוג שנבחר ב<strong>סוג אלמנט</strong>, עם עמודה אחת לכל תוצאה מסומנת בכל תרחיש, למשל הלחץ בכל צומת בבסיס, ב-Max day וב-Peak hour. תרחיש עם משך ריצה כולל נלקח בצעד הזמן שעל המסך, או בצעד הזמן האחרון שלו אם הריצה שלו מסתיימת מוקדם יותר, וכל כותרת מציגה את הזמן שנלקח. תרחיש שאי אפשר לפתור משאיר עמודות ריקות והערה שאומרת מדוע, ותרחיש שלא התכנס מסומן (לא התכנס) בכותרות שלו. העתקה מניחה את הטבלה בלוח כטקסט מופרד בטאבים, מוכן להדבקה בגיליון אלקטרוני. <strong>הורדת CSV</strong> שומרת את אותה טבלה כקובץ. שתיהן נושאות את היחידות בכותרות ואת המספרים במלואם, בלי העיגול המוצג בתיבה. סימן הספיקה מראה רק את הכיוון שהפותר הניח עבור הצינור; הוא שימושי מחוץ לפותר רק כדי להראות, בטבלה הזו, אם ספיקה שינתה כיוון בין תרחישים.</p>';
$ec_lang['lpn_guide_ff_dur_def']='<p>כשבפרויקט יש הדמיית תקופה מורחבת, בחרו <strong>שריפה למשך זמן נתון</strong> תחת <strong>צעד הדיווח הנבדק</strong>. <strong>ספיקת כיבוי אש נדרשת</strong> נמשכת אז בצומת האחד שנבחר במפה, מהשעה שב-<strong>השריפה מתחילה בשעה</strong> ולמשך <strong>משך השריפה</strong>, שניהם כפולות שלמות של צעד הזמן של התבנית. כל ההדמיה רצה על עותק של הרשת ומושווית לאותה הדמיה בלי השריפה. הסיכום מציין אם הצומת שומר על <strong>לחץ שארי לשמירה</strong> בזמן השריפה, מהו הלחץ הנמוך ביותר בכל מקום, אם מכל כלשהו מתרוקן, ואם המערכת מתאוששת לאחר השריפה. טבלה אחת נותנת את המפלס הנמוך ביותר של כל מכל, וטבלה אחרת נותנת את הלחץ בצומת השריפה בכל צעד דיווח.</p>';
$ec_lang['lpn_ex_valves_title']='סוגי שסתומים, gpm (ארה״ב)';
$ec_lang['lpn_ex_valves_desc']='מאגר בראש גבעה מזין מוקד דרך PBV, ומהמוקד מתפצלים PRV, PSV, FCV, TCV ו-GPV, וכל אחד מהם מווסת ברשת הפתורה. גלונים לדקה, עם רגל ואינץ׳.';
$ec_lang['lpn_ex_extension_si_title']='הרחבת ג׳ונסון סיטי, L/s (מטרי)';
$ec_lang['lpn_ex_extension_si_desc']='מודל של הרחבת קו ראשי עם תרחישי כיול בדיקה. המערכת הקיימת ממודלת כמאגר וכמשאבה לפי בדיקת ספיקה בהידרנט, בג׳ונסון סיטי, טקסס. לולאה חדשה של קו ראשי בקוטר 300 מ״מ ו-200 מ״מ מחוברת אליה. צומת הידרנט כיבוי אש מספק 95 L/s עם לחץ שארי של 14 מ׳. ליטרים לשנייה, עם מטרים ומילימטרים.';
$ec_lang['lpn_ex_extension_title']='הרחבת ג׳ונסון סיטי, gpm (ארה״ב)';
$ec_lang['lpn_ex_extension_desc']='מודל של הרחבת קו ראשי עם תרחישי כיול בדיקה. המערכת הקיימת ממודלת כמאגר וכמשאבה לפי בדיקת ספיקה בהידרנט, בג׳ונסון סיטי, טקסס. לולאה חדשה של קו ראשי בקוטר 12 אינץ׳ ו-8 אינץ׳ מחוברת אליה. צומת הידרנט כיבוי אש מספק 1,500 gpm עם לחץ שארי של 20 psi. גלונים לדקה, עם רגל ואינץ׳.';
$ec_lang['lpn_ex_well_si_title']='באר ומכל במונדיי, L/s (מטרי)';
$ec_lang['lpn_ex_well_si_desc']='באר, משאבה, שסתום אל-חוזר, לולאה ומכל עילי, עם הדמיית תקופה מורחבת של 24 שעות ותרחישים ל-Max day ול-Peak hour, במונדיי, טקסס. צומת הידרנט כיבוי אש מספק 32 L/s עם לחץ שארי של 14 מ׳. ליטרים לשנייה, עם מטרים ומילימטרים.';
$ec_lang['lpn_ex_well_title']='באר ומכל במונדיי, gpm (ארה״ב)';
$ec_lang['lpn_ex_well_desc']='באר, משאבה, שסתום אל-חוזר, לולאה ומכל עילי, עם הדמיית תקופה מורחבת של 24 שעות ותרחישים ל-Max day ול-Peak hour, במונדיי, טקסס. צומת הידרנט כיבוי אש מספק 500 gpm עם לחץ שארי של 20 psi. גלונים לדקה, עם רגל ואינץ׳.';
$ec_lang['lpn_result_status_cv']='אל-חוזר';
$ec_lang['lpn_ovm_dot_clear_one']='לחצו כדי לנקות את הערך המותאם הזה.';
$ec_lang['lpn_ovm_dot_alt']='הערך המותאם הזה נשמר בחלופה "{alternative}".';
$ec_lang['lpn_ovm_dot_alt_shared']='הערך המותאם הזה נשמר בחלופה "{alternative}", שבה משתמשים גם {list}, ולכן ניקוי או עריכה שלו משנים גם אותם.';
$ec_lang['lpn_ovm_dot_set_from']='עובר בירושה מ-{name}. לחצו כדי להפוך אותו לערך מותאם בתרחיש הזה, עם הערך המוצג.';
$ec_lang['lpn_morph_vertex']='נקודת עיקול';
$ec_lang['lpn_morph_vertex_base']='אפשר להפוך צומת לנקודת עיקול רק בבסיס, כי העיקולים של צינור זהים בכל תרחיש.';
$ec_lang['lpn_morph_vertex_base_ask']='אפשר להפוך צומת לנקודת עיקול רק בבסיס, כי העיקולים של צינור זהים בכל תרחיש. לעבור לבסיס ולשנות סוג?';
$ec_lang['lpn_morph_vertex_switch']='מעבר לבסיס ושינוי סוג';
$ec_lang['lpn_morph_vertex_type']='{id} לא הפך לנקודת עיקול: רק צומת יכול להפוך לנקודת עיקול.';
$ec_lang['lpn_morph_vertex_links']='{id} לא הפך לנקודת עיקול: הוא מחבר {n} צינורות, ונקודת עיקול שייכת לצינור אחד בדיוק, ולכן צומת חייב לחבר בדיוק שניים.';
$ec_lang['lpn_morph_vertex_kind']='{id} לא הפך לנקודת עיקול: מחוברת אליו משאבה או שסתום, ונקודת עיקול שייכת רק לצינור.';
$ec_lang['lpn_morph_vertex_loop']='{id} לא הפך לנקודת עיקול: שני הצינורות שלו מחברים את אותו צומת אחר, וצינור אחד לא יכול להתחיל ולהסתיים באותו צומת.';
$ec_lang['lpn_morph_vertex_demand']='{id} לא הפך לנקודת עיקול: יש לו דרישה או מקדם מטפטף, ולנקודת עיקול אין. הגדירו אותם קודם ל-0.';
$ec_lang['lpn_morph_vertex_customers']='{id} לא הפך לנקודת עיקול: מחוברים אליו לקוחות, ולנקודת עיקול אין.';
$ec_lang['lpn_morph_vertex_text']='{id} לא הפך לנקודת עיקול: מצורף אליו טקסט.';
$ec_lang['lpn_morph_vertex_pipes']='{id} לא הפך לנקודת עיקול: שני הצינורות שלו שונים בקוטר או בחספוס, וצינור אחד לא יכול להחזיק את שניהם.';
$ec_lang['lpn_morph_vertex_own']='{id} לא הפך לנקודת עיקול: יש לו רום, תגית, תיאור או נתונים אחרים משלו, ולנקודת עיקול אין. נקו קודם את הנתונים האלה.';
$ec_lang['lpn_morph_vertex_clear_both']='לנקות את הרום {elev} ואת הדרישות {demands} ב-{id}?';
$ec_lang['lpn_morph_vertex_clear_elev']='לנקות את הרום {elev} ב-{id}?';
$ec_lang['lpn_morph_vertex_clear_demand']='לנקות את הדרישות {demands} ב-{id}?';
$ec_lang['lpn_morph_vertex_clear_quality']='לנקות את האיכות ההתחלתית {quality} ב-{id}?';
$ec_lang['lpn_morph_vertex_clear_also']='האיכות ההתחלתית {quality} מנוקה גם היא.';
$ec_lang['lpn_morph_vertex_done']='{n} הפכו לנקודות עיקול. בכל אחת מהן שני הצינורות הם עכשיו צינור אחד, ששומר על המזהה ועל הערכים של הראשון מביניהם.';
$ec_lang['lpn_calc_hint']='כשהאפשרות "חישוב מחדש אוטומטי" פועלת, אין צורך בפקודה הזו.';
$ec_lang['lpn_calc_hint_mute']='אל תציגו זאת שוב';
$ec_lang['lpn_replace_selected_only']='רק האלמנטים שנבחרו';
$ec_lang['lpn_dxf_note_headloss']='נוסחת אובדן עומד: {formula} ({code}). ROUGHNESS הוא מקדם החספוס של הנוסחה הזו.';
$ec_lang['lpn_dxf_note_demand_multiplier']='מכפיל דרישה: {n}.';
$ec_lang['lpn_dxf_sections_header']='קטעי EPANET של רשת זו: תבניות, בקרות, כללים, זמנים, אפשרויות והגדרות אחרות שהבלוקים אינם יכולים להחזיק. EPANET++ קורא טקסט זה בחזרה כשמייבאים את ה-DXF. מותר להזיז את הטקסט הזה או להקפיא את השכבה שלו; השאירו אותו בשכבה {layer}.';
$ec_lang['lpn_dxf_curve_points']='נקודות עקומת עומד משאבה (ספיקה, עומד)';
$ec_lang['lpn_file_import_msx']='קובץ EPANET-MSX…';
$ec_lang['lpn_file_import_msx_tip']='צירוף קובץ EPANET-MSX (‎.msx) לפרויקט הזה, או הצגת הקובץ שכבר מצורף. הוא נשמר עם הפרויקט, נכתב בחזרה ללא שינוי, ומורץ במנוע EPANET-MSX בהדמיית תקופה מורחבת.';
$ec_lang['lpn_file_export_item_msx']='קובץ EPANET-MSX…';
$ec_lang['lpn_file_export_msx_tip']='הורדת קובץ EPANET-MSX המצורף בדיוק כפי שיובא.';
$ec_lang['lpn_msx_report_heading']='צורף {file}';
$ec_lang['lpn_msx_report_kept']='קובץ EPANET-MSX הזה נשמר עם הפרויקט ונכתב בחזרה ללא שינוי כשמייצאים את קובץ EPANET-MSX. איכות המים הוגדרה לריבוי מינים (EPANET-MSX) תחת הגדרות, חישוב, איכות, ולכן הדמיית תקופה מורחבת מריצה כל מין שבקובץ.';
$ec_lang['lpn_msx_report_species']='המינים בקובץ: {list}.';
$ec_lang['lpn_msx_report_no_species']='אין מינים ברשימה בקובץ.';
$ec_lang['lpn_msx_too_big']='הקובץ {file} גדול מדי לשמירה באחסון הדפדפן, ולכן לא צורף.';
$ec_lang['lpn_msx_report_missing']='מזהים בקובץ שאין ברשת הזו: {ids}.';
$ec_lang['lpn_msx_not_msx']='הקובץ {file} אינו נראה כמו קובץ EPANET-MSX: אין בו קטע [SPECIES].';
$ec_lang['lpn_msx_attached_heading']='קובץ EPANET-MSX מצורף: {file}';
$ec_lang['lpn_msx_removed']='הקובץ {file} הוסר מהפרויקט הזה.';
$ec_lang['lpn_quality_msx']='ריבוי מינים (EPANET-MSX)';
$ec_lang['lpn_quality_msx_species']='מין';
$ec_lang['lpn_quality_msx_species_tip']='מין EPANET-MSX שצבעי המפה, חלונית הטבלאות וחלונית הגרף מציגים. כל מין שבקובץ מחושב באותה ריצה, ולכן שינוי זה אינו דורש ריצה חדשה. הערכים הם ביחידות שקובץ EPANET-MSX מצהיר עליהן: מסה לליטר למין בנפח המים, מסה ליחידת שטח למין על הדופן.';
$ec_lang['lpn_quality_msx_none']='אין קובץ EPANET-MSX מצורף לפרויקט הזה. צרפו אחד באמצעות קובץ, ייבוא, רשת, קובץ EPANET-MSX.';
$ec_lang['lpn_result_msx_tip']='הערך של מין EPANET-MSX זה, שחושב במנוע EPANET-MSX, ביחידות שקובץ EPANET-MSX מצהיר עליהן. בקישור זהו הממוצע לאורך הקישור.';
$ec_lang['lpn_inpup_ask_title']='ייבוא {file}';
$ec_lang['lpn_inpup_lead']='בחרו לאן לייבא את קובץ EPANET הזה: לפרויקט חדש, או לפרויקט הזה.\n\nבייבוא, האלמנטים מותאמים לפי מזהה. הערכים משתנים באלמנטים תואמים, אלמנטים שנמצאים רק בקובץ מתווספים, ואלמנטים שיש רק בפרויקט הזה נשארים ללא שינוי.';
$ec_lang['lpn_inpup_how']='בפרויקט הזה, האלמנטים מותאמים לפי מזהה. הערכים משתנים באלמנטים תואמים, אלמנטים שיש רק בקובץ מתווספים, ואלמנטים שיש רק בפרויקט הזה נשארים ללא שינוי.';
$ec_lang['lpn_inpup_base_note']='בחירה בבסיס אינה מנקה ערכים מותאמים של תרחישים.';
$ec_lang['lpn_inpup_btn_new']='פרויקט חדש';
$ec_lang['lpn_inpup_btn_project']='הפרויקט הזה, {project}';
$ec_lang['lpn_inpup_btn_scenario']='{scenario}, פתוח כעת';
$ec_lang['lpn_inpup_btn_newscn']='תרחיש חדש, צאצא של {parent}';
$ec_lang['lpn_inpup_newscn_name']='שם, אם בוחרים בתרחיש חדש';
$ec_lang['lpn_inpup_new_scn']='נוצר התרחיש {scenario}, צאצא של {parent}, והוא נפתח.';
$ec_lang['lpn_inpup_btn_newscn_basic']='תרחיש חדש';
$ec_lang['lpn_inpup_new_scn_basic']='נוצר התרחיש {scenario} והוא נפתח.';
$ec_lang['lpn_inpup_new_none']='לא נוצר תרחיש.';
$ec_lang['lpn_survey_where_title']='ייבוא נקודות סקר';
$ec_lang['lpn_survey_where_lead']='כל נקודה הופכת לצומת. בחרו לאן הצמתים הולכים.';
$ec_lang['lpn_survey_where_note']='בתרחיש, הצמתים אינם פעילים בבסיס ופעילים רק שם. בחירה בבסיס מוסיפה אותם לבסיס, ולכן כל תרחיש מקבל אותם בירושה.';
$ec_lang['lpn_inpup_title']='עדכון מקובץ EPANET';
$ec_lang['lpn_gjup_lead']='בחרו לאן לייבא את קובץ GeoJSON הזה: לפרויקט חדש, או לפרויקט הזה.\n\nבייבוא, האלמנטים מותאמים לפי מזהה. הערכים משתנים באלמנטים תואמים, אלמנטים שנמצאים רק בקובץ מתווספים, ואלמנטים שנמצאים רק בפרויקט הזה נשארים ללא שינוי.';
$ec_lang['lpn_gjup_title']='עדכון מקובץ GeoJSON';
$ec_lang['lpn_gjup_h_notes']='הערות ייבוא';
$ec_lang['lpn_inpup_heading']='הקובץ {file} יובא אל {scenario} של {project}';
$ec_lang['lpn_inpup_counts']='ערכים ששונו ({n}), באלמנטים ({m}). אלמנטים שנוספו ({a}). אלמנטים ששמורים ושהקובץ אינו מכיל ({k}).';
$ec_lang['lpn_inpup_undo']='ביטול מבטל את הכול בצעד אחד.';
$ec_lang['lpn_inpup_nothing']='כל ערך בקובץ שמתאים לאלמנט כאן כבר זהה ב-{scenario}.';
$ec_lang['lpn_inpup_status']='הקובץ {file} יובא אל {scenario} של {project}. ערכים ששונו ({n}). אלמנטים שנוספו ({a}).';
$ec_lang['lpn_inpup_h_changed']='ערכים ששונו';
$ec_lang['lpn_inpup_row']='{id}, {property}: {old} ל-{new}';
$ec_lang['lpn_inpup_more']='עוד {n}';
$ec_lang['lpn_inpup_blank']='ריק';
$ec_lang['lpn_inpup_h_added']='אלמנטים שנוספו';
$ec_lang['lpn_inpup_h_kept']='נשמרו, אינם בקובץ';
$ec_lang['lpn_inpup_h_na']='לא הוחלו';
$ec_lang['lpn_inpup_na_general']='הקובץ מכיל גם {items}. הם לא הוחלו.';
$ec_lang['lpn_inpup_na_type']='הקובץ מציין סוג שונה לאלמנטים האלה, ולכן אף אחד מהערכים שלהם לא שונה: {ids}';
$ec_lang['lpn_inpup_na_owned']='סוג הצינור קובע חלק מהערכים של הצינורות האלה, ולכן הערכים האלה לא שונו: {ids}';
$ec_lang['lpn_inpup_na_roughness']='החספוס לא הוחל, כי הפרויקט הזה משתמש בנוסחת דארסי-וייסבך והחספוס אינו מושווה במקרה כזה.';
$ec_lang['lpn_inpup_na_geo']='אלמנטים שיש רק בקובץ ({n}) לא נוספו, כי הקובץ והפרויקט הזה משתמשים במערכות קואורדינטות שונות.';
$ec_lang['lpn_inpup_na_refs']='האלמנטים שנוספו האלה מפנים לתבנית או לעקומה שאין בפרויקט הזה, ולכן ההפניה הושמטה: {ids}';
$ec_lang['lpn_inpup_na_msx']='קובץ ה-‎.msx שנבחר עם הקובץ הזה לא נקרא. כדי לצרף אותו לפרויקט הזה, בחרו בו לבדו.';
$ec_lang['lpn_inpup_refused_heading']='דבר לא שונה ב-{project}.';
$ec_lang['lpn_inpup_refused_lead']='היחידות של הקובץ שונות מהיחידות של הפרויקט הזה, והעמוד הזה אינו ממיר מספרים בקובץ. ייבאו את הקובץ כפרויקט חדש, או פתחו פרויקט שמשתמש באותן יחידות.';
$ec_lang['lpn_inpup_unit_row']='{family}: הקובץ משתמש ב-{file} והפרויקט הזה משתמש ב-{project}.';
$ec_lang['lpn_inpup_method_row']='נוסחת אובדן עומד: הקובץ משתמש ב-{file} והפרויקט הזה משתמש ב-{project}.';
$ec_lang['lpn_inpup_refused_lead_formula']='נוסחת אובדן העומד של הקובץ שונה מהנוסחה של הפרויקט הזה, והעמוד הזה אינו ממיר ערכי חספוס. ייבאו את הקובץ כפרויקט חדש, או פתחו פרויקט שמשתמש באותה נוסחה.';
$ec_lang['lpn_inpup_refused_lead_both']='היחידות ונוסחת אובדן העומד של הקובץ שונות מאלה של הפרויקט הזה, והעמוד הזה אינו ממיר מספרים בקובץ. ייבאו את הקובץ כפרויקט חדש, או פתחו פרויקט שמשתמש באותן יחידות ובאותה נוסחה.';
$ec_lang['lpn_inpup_failed']='העדכון נעצר לפני שהסתיים, ולכן דבר לא שונה ב-{project}. ייבאו את הקובץ כפרויקט חדש כדי לפתוח אותו. סיבה: {reason}';
$ec_lang['lpn_inpup_i_positions']='מיקומים של אלמנטים קיימים';
$ec_lang['lpn_inpup_i_connections']='חיבורים';
$ec_lang['lpn_inpup_i_descriptions']='תיאורים';
$ec_lang['lpn_inpup_i_patterns']='תבניות';
$ec_lang['lpn_inpup_i_curves']='עקומות';
$ec_lang['lpn_inpup_i_controls']='בקרות';
$ec_lang['lpn_inpup_i_rules']='כללים';
$ec_lang['lpn_inpup_i_options']='אפשרויות';
$ec_lang['lpn_roughness_method_note']='⚠ צינורות עם חספוס מחוץ לטווח הרגיל של {method}: {n}. הערכים לא שונו וייתכן שהוזנו עבור שיטת חיכוך אחרת.';
$ec_lang['lpn_field_cv_tip']='הצינור הזה מעביר מים רק מצומת ההתחלה שלו לצומת הסיום שלו, כמו שסתום אל-חוזר. אם הזרימה הייתה מתהפכת, הצינור נסגר עד שיוכל לזרום שוב קדימה. EPANET קורא למצב הזה CV.';
$ec_lang['lpn_theme_hc']='ניגודיות גבוהה';
$ec_lang['lpn_theme_amber']='ענבר';
$ec_lang['lpn_theme_green']='ירוק';
$ec_lang['lpn_theme_platinum']='פלטינה';
$ec_lang['lpn_theme_rounded']='מעוגל';
$ec_lang['lpn_theme_desktop']='שולחן עבודה';
$ec_lang['lpn_theme_newspaper']='עיתון';
$ec_lang['lpn_theme_arcade']='ארקייד';
$ec_lang['lpn_theme_space']='חלל';
$ec_lang['lpn_theme_prairie']='ערבה';
$ec_lang['lpn_ovl_clear_same']='ניקוי ערכים מותאמים השווים לערך שעבר בירושה';
$ec_lang['lpn_ovl_clear_same_ask']='לנקות את הערכים המותאמים של {name} השווים לערך שעבר בירושה ({n} בסך הכול)? כל ערך נשאר כפי שהוא ועובר שוב בירושה. ביטול מבטל זאת.';
$ec_lang['lpn_settings_held_item']='{setting}: {restores}';
$ec_lang['lpn_ovm_restores']='הניקוי משחזר {value}, {source}.';
$ec_lang['lpn_settings_held_from']='הערך ב-{parent}';
$ec_lang['lpn_settings_held_default']='ברירת המחדל';
$ec_lang['lpn_settings_held_none']='ללא טקסט';
$ec_lang['lpn_dem_scenario']='רומים שנכתבים כאן הם ערכים מותאמים בתרחיש {scenario}.';
$ec_lang['lpn_dem_base']='רומים שנכתבים כאן נכנסים לבסיס, ולכן כל תרחיש שלא התאים רום מקבל אותם בירושה.';
$ec_lang['lpn_settings_grp_size']='גודל';
$ec_lang['lpn_settings_grp_angle']='זווית';
$ec_lang['lpn_settings_grp_zoom']='תקריב';
$ec_lang['lpn_settings_grp_positions']='מיקומים';
$ec_lang['lpn_settings_grp_thematic']='תמטי';
$ec_lang['lpn_time_run_unbalanced']='צעדי זמן לא מאוזנים ({n}).';
$ec_lang['lpn_time_run_warnings']='אזהרות ({n}).';
$ec_lang['lpn_time_run_see_report']='ראו את {report}.';
$ec_lang['lpn_scncmp_progress']='פותר תרחיש {done} מתוך {total}…';
$ec_lang['lpn_scncmp_stopped']='נעצר לאחר {done} מתוך {total} תרחישים. התוצאות שלהלן הן אלה שכבר הסתיימו.';
$ec_lang['lpn_scnres_title']='תוצאות לפי אלמנט';
$ec_lang['lpn_scnres_col']='{quantity} ({unit}), {scenario}';
$ec_lang['lpn_scnres_none']='סמנו לפחות תוצאה אחת להצגה.';
$ec_lang['lpn_scnres_empty']='בפרויקט הזה אין אף אחד מהאלמנטים האלה.';
$ec_lang['lpn_scnres_time_note']='תרחיש עם משך ריצה כולל נקרא בצעד הזמן שעל המסך, {time}, או בצעד הזמן האחרון שלו אם הריצה שלו מסתיימת מוקדם יותר. כל כותרת מציגה את הזמן שנקרא.';
$ec_lang['lpn_scnres_at_time']='({time})';
$ec_lang['lpn_scnres_steady']='(מצב עמיד)';
$ec_lang['lpn_scnres_not_converged']='(לא התכנס)';
$ec_lang['lpn_scnres_not_converged_note']='עמודה המסומנת {mark} מציגה את התוצאות האחרונות שהפותר הגיע אליהן לפני שנעצר בלי להתכנס.';
$ec_lang['lpn_scnres_failed']='התרחיש {scenario} לא היה ניתן לפתרון, ולכן העמודות שלו ריקות. {why}';
$ec_lang['lpn_scnres_flow_tip']='סימן הספיקה הוא סימן הכיוון הפנימי של הפותר. אין לו שימוש מחוץ לפותר, פרט להצגה כאן אם ספיקה שינתה כיוון בין תרחישים.';
$ec_lang['lpn_scnres_stale']='חישוב מחדש כבוי, ולכן התוצאות במפה ובחלונית הטבלאות הן מפתרון קודם. העמודות של {scenario} כאן נפתרו מהקלטים הנוכחיים ועשויות להיות שונות מהן.';
$ec_lang['lpn_report_copy_html']='העתקת HTML';
$ec_lang['lpn_demand_cats']='קטגוריות דרישה';
$ec_lang['lpn_demand_total_tip']='סכום הדרישות הבסיסיות של כל קטגוריות הדרישה בצומת הזה. כדי לשנות קטגוריה, פתחו את התיבה קטגוריות דרישה.';
$ec_lang['lpn_when']='צעד הדיווח הנבדק';
$ec_lang['lpn_when_now']='צעד הדיווח שעל המסך';
$ec_lang['lpn_when_hour']='צעד דיווח נבחר';
$ec_lang['lpn_when_minp']='צעד הדיווח של הלחץ הנמוך ביותר';
$ec_lang['lpn_when_all']='כל צעד דיווח, המקרה הגרוע ביותר';
$ec_lang['lpn_when_step']='צעד דיווח';
$ec_lang['lpn_when_run']='כל הריצה';
$ec_lang['lpn_dur_option']='שריפה למשך זמן נתון';
$ec_lang['lpn_dur_start']='השריפה מתחילה בשעה';
$ec_lang['lpn_dur_junction']='צומת השריפה';
$ec_lang['lpn_dur_junction_none']='לא נבחר אף אחד. בחרו צומת אחד במפה.';
$ec_lang['lpn_dur_junction_many']='נבחרו כמה. בחרו צומת אחד במפה.';
$ec_lang['lpn_dur_length']='משך השריפה';
$ec_lang['lpn_dur_length_tip']='שעות ודקות, כמו 2:00. ספיקת כיבוי האש היא ספיקת כיבוי האש הנדרשת, הנמשכת בצומת האחד שנבחר במפה משעת ההתחלה למשך הזמן הזה. כל הדמיית התקופה המורחבת רצה על עותק של הרשת ומושווית לאותה ריצה בלי השריפה. ההתחלה והמשך חייבים להיות כפולות שלמות של צעד הזמן של התבנית. המערכת נחשבת כמתאוששת כאשר, בצעד הדיווח האחרון, אף צומת אינו חורג בלמעלה מכ-0.14 psi (1 kPa) ואף מכל אינו חורג בלמעלה מכ-0.3 ft (0.1 m) מהריצה בלי השריפה.';
$ec_lang['lpn_dur_no_junction']='בחרו צומת אחד לשריפה.';
$ec_lang['lpn_dur_bad_time']='ההתחלה והמשך חייבים להיות כפולות שלמות של צעד הזמן של התבנית, {step}, והשריפה חייבת להתחיל בתוך הריצה.';
$ec_lang['lpn_dur_head']='ספיקת כיבוי אש של {flow} בצומת {id}, מ-{start} עד {end}.';
$ec_lang['lpn_dur_holds']='✓ צומת {id} שומר על לפחות {pressure} במהלך השריפה, מעל הלחץ השארי של {residual}, בשעה {time}.';
$ec_lang['lpn_dur_shortfall']='⚠ רק {delivered} מתוך ספיקת כיבוי האש של {flow} מסופקים בצומת {id}, בשעה {time}, ולכן הלחץ השארי אינו מבחן של אותה שריפה.';
$ec_lang['lpn_dur_fails']='⚠ צומת {id} יורד ל-{pressure} במהלך השריפה, מתחת ללחץ השארי של {residual}, בשעה {time}.';
$ec_lang['lpn_dur_lowest']='הלחץ הנמוך ביותר בכל מקום הוא {pressure}, בצומת {id}, בשעה {time}.';
$ec_lang['lpn_dur_no_empty']='✓ אף מכל אינו מתרוקן.';
$ec_lang['lpn_dur_empties']='⚠ מכל {id} מתרוקן בשעה {time}. לחצים מאותו צעד ואילך אינם נקראים.';
$ec_lang['lpn_dur_recovers']='✓ המערכת מתאוששת לאחר השריפה: בשעה {time}, צעד הדיווח האחרון, אף צומת אינו שונה מהריצה בלי השריפה ביותר מ-{pressure} ואף מכל ביותר מ-{level}.';
$ec_lang['lpn_dur_not_back_tank']='⚠ בשעה {time}, צעד הדיווח האחרון, מכל {id} לא חזר למפלס שלו בלי השריפה. ההפרש הוא {level}, לעומת סבילות של {tolerance}.';
$ec_lang['lpn_dur_not_back_junction']='⚠ בשעה {time}, צעד הדיווח האחרון, צומת {id} לא חזר ללחץ שלו בלי השריפה. ההפרש הוא {pressure}, לעומת סבילות של {tolerance}.';
$ec_lang['lpn_dur_recovery_to_end']='השריפה נמשכת עד סוף הריצה, ולכן ההתאוששות לאחריה אינה נבדקת.';
$ec_lang['lpn_dur_recovery_cut']='הריצה נעצרה לפני סופה, ולכן ההתאוששות לאחר השריפה אינה נבדקת.';
$ec_lang['lpn_dur_col_pressure']='לחץ בצומת השריפה';
$ec_lang['lpn_dur_col_nofire']='לחץ בלי השריפה';
$ec_lang['lpn_dur_col_low']='המפלס הנמוך ביותר שהושג';
$ec_lang['lpn_col_level']='מפלס';
$ec_lang['lpn_dur_col_margin']='מעל עומק המים הנמוך ביותר';
$ec_lang['lpn_dur_col_drop']='ירידה מההתחלה';
$ec_lang['lpn_dur_col_end']='מפלס בסוף';
$ec_lang['lpn_dur_col_end_nofire']='מפלס בסוף בלי השריפה';
$ec_lang['lpn_crit_col_hours']='שעות מתחת למזערי';
$ec_lang['lpn_crit_col_stopped']='הריצה נעצרה בשעה';
$ec_lang['lpn_crit_col_empty']='המכל מתרוקן';
$ec_lang['lpn_ds_run_note']='נשפט על פני כל הריצה, בכל צעד דיווח.';
$ec_lang['lpn_ds_limit_at']='צעד הדיווח המגביל: {time}.';
$ec_lang['lpn_ds_empties_at']='⚠ במקדם דרישה של {m}, מכל מתרוקן בשעה {time}.';
$ec_lang['lpn_ds_lowest_at_time']='במקדם דרישה של {m}, הלחץ הנמוך ביותר הוא {pressure}, בצומת {id}, בשעה {time}.';
$ec_lang['lpn_crit_run_note']='כל הפסקה הורצה לאורך כל ההדמיה ({n} צעדי דיווח).';
$ec_lang['lpn_ff_working_steps']='בעבודה: צעד דיווח {step} מתוך {steps}, צומת {done} מתוך {total}.';
$ec_lang['lpn_ff_col_hour']='צעד הספיקה הנמוכה ביותר';
$ec_lang['lpn_ds_col_hour']='צעד הלחץ הנמוך ביותר';
$ec_lang['lpn_ff_no_steps']='מכל מתרוקן בשעה {time}, לפני שאפשר היה לבדוק את צעד הדיווח הראשון, ולכן לא נבדק אף צעד.';
$ec_lang['lpn_ff_tank_empties']='מכל מתרוקן בשעה {time}; צעדים מאותו זמן ואילך לא נבדקו.';
$ec_lang['lpn_crit_col_lowest_tip']='נקרא רק לפני שמכל מתרוקן. אחרי אותו צעד, צמתים שנותרו בלי מקור מדווחים על לחצים חסרי משמעות; העמודה המכל מתרוקן נותנת את הצעד.';
$ec_lang['lpn_crit_empty_note']='הלחצים הנמוכים ביותר נקראים לפני שמכל מתרוקן. צמתים מתחת למזערי כוללים את אלה שנותרו בלי מקור מאותו צעד ואילך.';
$ec_lang['lpn_ff_at_step']='נבדק בצעד הדיווח {time}.';
$ec_lang['lpn_ff_at_minp']='נבדק בשעה {time}, צעד הדיווח עם הלחץ הנמוך ביותר בין הצמתים שנבדקו.';
$ec_lang['lpn_ff_at_all']='הגרוע מבין {n} צעדי דיווח. כל שורה מציגה את הצעד עם הספיקה הזמינה הנמוכה ביותר עבור אותו צומת.';
$ec_lang['lpn_ff_col_more']='כמה נוספים';
$ec_lang['lpn_crit_col_unserved_peak']='הדרישה הגדולה ביותר שלא סופקה';
$ec_lang['lpn_file_import_dxfnet']='קובץ DXF…';
$ec_lang['lpn_file_import_dxfnet_tip']='יצירת פרויקט חדש מקובץ DXF שהעמוד הזה ייצא. הבלוקים והפוליליינים בשכבות שמתחילות ב-C-WATR-MODL- נקראים עם התכונות שלהם. כל דבר אחר בשרטוט מפורט ואינו נקרא.';
$ec_lang['lpn_dxfnet_note_layer_foreign']='השכבות האלה אינן מתחילות ב-{prefix}, ולכן דבר מהן לא נקרא.';
$ec_lang['lpn_dxfnet_note_layer_unknown']='שמות השכבות האלה מתחילים ב-{prefix} אך אחריהם אין קוד אלמנט שהעמוד הזה כותב (NODE, LINK, RESV, TANK, PUMP, VALV או CUST) ולאחריו חלופה, ולכן דבר מהן לא נקרא.';
$ec_lang['lpn_dxfnet_note_alternative']='השכבות האלה שייכות לחלופה שאינה {alt}, זו שנקראה, ולכן דבר מהן לא נקרא.';
$ec_lang['lpn_dxfnet_note_alt_read']='בשרטוט אין חלופת BASE. החלופה {alt} נקראה.';
$ec_lang['lpn_dxfnet_note_curve_differs']='המשאבות האלה מציינות מזהה עקומה שמשאבה אחרת משתמשת בו עם נקודות שונות. העקומה הראשונה נשמרה.';
$ec_lang['lpn_dxfnet_note_shapes']='השכבות האלה מחזיקות צורות, שהייבוא הזה אינו קורא. השתמשו בשבילן בקובץ, ייבוא, צורות, קובץ DXF.';
$ec_lang['lpn_dxfnet_note_entity_unread']='הישויות האלה אינן מסוג שהייבוא הזה קורא בשכבה שלהן, ולא יובאו.';
$ec_lang['lpn_dxfnet_note_paper_space']='ישויות במרחב הנייר לא נקראו: {n}.';
$ec_lang['lpn_dxfnet_note_tag_unknown']='תגיות התכונות האלה אינן אלה שהעמוד הזה כותב לבלוק שלהן, והערכים שלהן לא יובאו.';
$ec_lang['lpn_dxfnet_note_block_unknown']='הבלוקים האלה אינם הבלוק שהעמוד הזה כותב לשכבה שלהם, ולא יובאו.';
$ec_lang['lpn_dxfnet_note_bad_id']='לרכיבים האלה יש מזהה ריק, ארוך מ-31 תווים, או שמכיל רווח, נקודה-פסיק או מרכאות, והם לא יובאו.';
$ec_lang['lpn_dxfnet_note_dup_id']='המזהים האלה מצוינים בידי יותר מרכיב אחד מאותו סוג. רק הראשון יובא.';
$ec_lang['lpn_dxfnet_note_no_position']='לבלוקים האלה אין מיקום שאפשר להשתמש בו, והם לא יובאו.';
$ec_lang['lpn_dxfnet_note_link_no_block']='לפוליליינים האלה אין באמצעם בלוק שמציין את המזהה והמאפיינים של הקישור, והם לא יובאו.';
$ec_lang['lpn_dxfnet_note_block_no_line']='לבלוקי הקישור האלה אין פוליליין שעובר באמצעם, והם לא יובאו.';
$ec_lang['lpn_dxfnet_note_line_no_block']='קווי השירות האלה מסתיימים במקום שאין בו בלוק של לקוח, והם לא יובאו.';
$ec_lang['lpn_dxfnet_note_end_ambiguous']='לקישורים האלה יש קצה שבו שני צמתים נמצאים באותה נקודה, ולכן אי אפשר לקבוע באיזה צומת הקישור מסתיים, והם לא יובאו.';
$ec_lang['lpn_dxfnet_note_end_no_node']='לקישורים האלה יש קצה שבו אין צומת, והם לא יובאו.';
$ec_lang['lpn_dxfnet_note_end_loop']='הקישורים האלה מתחילים ומסתיימים באותו צומת, והם לא יובאו.';
$ec_lang['lpn_dxfnet_note_pump_no_curve']='המשאבות האלה אינן מציינות עקומת עומד, ולכן חישוב לא ייתן את התוצאות המקוריות עד שכל אחת תקבל עקומה.';
$ec_lang['lpn_dxfnet_note_crs_unknown']='קובץ הקרא-אותי מציין מערכת קואורדינטות שהעמוד הזה אינו מכיר, ולכן השרטוט נפתח כרשת, בלי מקום על מפה.';
$ec_lang['lpn_dxfnet_note_method']='נוסחת אובדן העומד אינה בקובץ, ולכן הונחה הייזן-וויליאמס. ערכי החספוס נקראו כ-C של הייזן-וויליאמס.';
$ec_lang['lpn_dxfnet_note_geo_export']='השרטוט הזה יוצא מפרויקט של קו רוחב וקו אורך. הוא נפתח ב-{crs}, במטרים, באותו מקום על המפה.';
$ec_lang['lpn_dxfnet_note_sections_read']='קטעי EPANET שמוטבעים בשרטוט נקראו: {sections}.';
$ec_lang['lpn_dxfnet_note_sections_unread']='קטעי EPANET שמוטבעים בשרטוט לא היו ניתנים לקריאה כקובץ EPANET, ולכן דבר מהם לא יובא.';
$ec_lang['lpn_dxfnet_count_nodes']='{n} צמתי חיבור, מאגרים ומכלים.';
$ec_lang['lpn_dxfnet_count_links']='{n} צינורות, משאבות ושסתומים.';
$ec_lang['lpn_dxfnet_count_customers']='{n} לקוחות.';
$ec_lang['lpn_dxfnet_held_custom']='מאפיינים מותאמים אישית';
$ec_lang['lpn_dxfnet_held_text']='טקסטים במפה ומיקומי תוויות שהוצבו ידנית';
$ec_lang['lpn_dxfnet_note_unit_unknown']='השרטוט מציין את היחידות האלה, שהעמוד הזה אינו מכיר. היחידות שבשימוש נשמרו במקומן.';
$ec_lang['lpn_dxfnet_note_coord_unit']='השרטוט מציין את הקואורדינטות שלו ב-{coord} ואת האורכים שלו ב-{length}. הקואורדינטות נקראו כ-{length}.';
$ec_lang['lpn_dxfnet_note_customer_loose']='קווי השירות של הלקוחות האלה אינם מתחילים בצינור או בצומת. הלקוחות הוצבו בלי חיבור.';
$ec_lang['lpn_dxfnet_note_not_held']='קובץ DXF אינו מחזיק את אלה, ולכן דבר מהם לא יובא:';
$ec_lang['lpn_dxfnet_none']='דבר לא יובא מ-{file}. אין בו בלוקים בשכבות שמתחילות ב-{prefix} שהעמוד הזה יכול לקרוא.';
$ec_lang['lpn_dxfnet_report_lead']='מה שלא נקרא, וכל שינוי שנעשה בייבוא, מפורטים להלן עם השכבה, הבלוק או המזהה הנוגעים לעניין:';
$ec_lang['lpn_shapes_every_scenario']='צורות מופיעות בכל תרחיש.';
$ec_lang['lpn_shapes_this_scenario']='צורות מופיעות רק ב-{scenario}.';
$ec_lang['lpn_library_import_every_scenario']='כל תרחיש יכול להשתמש בהם.';
$ec_lang['lpn_menu_back']='חזרה';
$ec_lang['lpn_diag_valve_conflict']='שסתומי הבקרה האלה מחוברים זה לזה באופן ש-EPANET אינו מתיר, כמו שני שסתומי הפחתת לחץ בטור. הכניסו ביניהם צינור קצר:';
$ec_lang['lpn_diag_gpv_curve_order']='אי אפשר לקרוא את עקומות אובדן העומד של שסתומי המטרה הכללית האלה: כל ספיקה חייבת להיות גדולה מהקודמת לה, ועקומה בעלת נקודה אחת זקוקה לספיקה מעל אפס:';
$ec_lang['lpn_gpv_one_point_note']='⚠ לשסתומי המטרה הכללית האלה יש עקומת אובדן עומד עם נקודה אחת בלבד, ולכן אובדן העומד שלהם נלקח כפרופורציוני לספיקה, דרך אותה נקודה: {ids}';
$ec_lang['lpn_gis_title']='שכבות רקע משרת GIS';
$ec_lang['lpn_gis_unlocatable']='שכבות רקע דורשות פרויקט שממוקם על כדור הארץ.';
$ec_lang['lpn_gis_kind']='סוג השרת';
$ec_lang['lpn_gis_kind_xyz']='כתובת אריחים';
$ec_lang['lpn_gis_kind_wms']='WMS';
$ec_lang['lpn_gis_kind_arcgis']='ArcGIS REST (MapServer)';
$ec_lang['lpn_gis_url']='כתובת השרת';
$ec_lang['lpn_gis_wms_layers']='שמות שכבות WMS (מופרדים בפסיקים)';
$ec_lang['lpn_gis_add']='הוספת שכבה';
$ec_lang['lpn_gis_menu']='הוספת שכבה…';
$ec_lang['lpn_gis_draw']='הצגה';
$ec_lang['lpn_gis_opacity']='אטימות';
$ec_lang['lpn_gis_note']='הוספת שכבה שולחת את האזור שעל המסך ואת כתובת ה-IP שלכם לשרת שציינתם. פתיחת פרויקט שמחזיק שכבה שולחת אותם שוב.';
$ec_lang['lpn_gis_err_address']='כתובת השרת חייבת להתחיל ב-https://.';
$ec_lang['lpn_gis_err_template']='כתובת אריחים חייבת להכיל {z}, {x} ו-{y}.';
$ec_lang['lpn_gis_err_layers']='הזינו לפחות שם אחד של שכבת WMS.';
$ec_lang['lpn_gis_err_mapserver']='כתובת ArcGIS חייבת להסתיים ב-/MapServer.';
$ec_lang['lpn_gis_unreachable']='אינו נגיש';
$ec_lang['lpn_gis_failed']='{host} לא החזיר תמונת מפה. השכבה שלו אינה משורטטת.';
$ec_lang['lpn_screenshot_no_gis']='לא ניתן היה לכלול שכבת רקע משרת GIS.';
$ec_lang['lpn_export_holds_scenario']='הוא מחזיק את התרחיש {scenario} בלבד.';
$ec_lang['lpn_export_holds_base']='הוא מחזיק את תרחיש הבסיס בלבד.';
$ec_lang['lpn_geojson_results_other']='לא נכללות תוצאות, כי התוצאות שעל המסך שייכות לתרחיש {scenario}.';
$ec_lang['lpn_survey_added_scenario']='הצמתים נוספו ל-{scenario}. בבסיס הם אינם פעילים.';
$ec_lang['lpn_pane_pasted_scenario']='הערכים האלה הם ערכים מותאמים בתרחיש {scenario}.';
$ec_lang['lpn_pane_pasted_overrides']='ערכים מותאמים חדשים ({n}).';
$ec_lang['lpn_run_of_scenario']='תוצאות התרחיש {scenario}.';
$ec_lang['lpn_calib_scenario']='בהשוואה לתוצאות התרחיש {scenario}.';
$ec_lang['lpn_export_leaves_alternatives']='החלופות השמורות בפרויקט הזה אינן בקובץ.';
$ec_lang['lpn_export_confirm_title']='ייצוא {format}';
$ec_lang['lpn_noscn_lead']='בפרויקט הזה יש {n} תרחישים, אבל {format} אינו מחזיק תרחישים או חלופות.';
$ec_lang['lpn_noscn_fmt_inp']='קובץ EPANET';
$ec_lang['lpn_noscn_fmt_geojson']='קובץ GeoJSON';
$ec_lang['lpn_noscn_fmt_dxf']='קובץ DXF';
$ec_lang['lpn_export_goes_scenario']='ייצוא התרחיש "{scenario}" לשם קובץ ייחודי.';
$ec_lang['lpn_export_goes_base']='ייצוא תרחיש הבסיס.';
$ec_lang['lpn_export_receipt_heading']='הקובץ {file} יוצא מ-{scenario} של {project}.';
$ec_lang['lpn_export_receipt_note']='זהו ייצוא ולא שמירה: הפרויקט הזה אינו מחובר לקובץ.';
$ec_lang['lpn_dxf_exported_geo_tail']='הקואורדינטות שלו הן {crs}, במטרים, ולא קו רוחב וקו אורך.';
$ec_lang['lpn_field_auto_length']='אורך אוטומטי';
$ec_lang['lpn_field_auto_length_tip']='אורך אוטומטי: כשמסומן, האורך נמדד לאורך השיפוע: לאורך הקו המשורטט, כולל העלייה או הירידה בין שני רומי הקצה, ועוקב אחר השרטוט כשצומת מוזז או כשרום קצה משתנה. נקו את הסימון כדי להקליד אורך משלכם.';
$ec_lang['lpn_edit_pipetypes']='עריכת סוגים…';
$ec_lang['lpn_edit_fittings']='עריכת אביזרים…';
$ec_lang['lpn_edit_curves']='עריכת עקומות…';
$ec_lang['lpn_field_tank_level_short']='עומק התחלתי';
$ec_lang['lpn_field_tank_level_short_tip']='עומק התחלתי: עומק המים במכל בתחילת הריצה, נמדד מעלה מתחתית המכל.';
$ec_lang['lpn_field_tank_minlevel_short']='עומק מזערי';
$ec_lang['lpn_field_tank_minlevel_short_tip']='עומק מזערי: עומק המים הנמוך ביותר המותר במכל, נמדד מעלה מתחתית המכל.';
$ec_lang['lpn_field_tank_maxlevel_short']='עומק מרבי';
$ec_lang['lpn_field_tank_maxlevel_short_tip']='עומק מרבי: עומק המים הגבוה ביותר המותר במכל, נמדד מעלה מתחתית המכל.';
$ec_lang['lpn_field_active_short']='פעיל';
$ec_lang['lpn_field_cv_short']='שסתום אל-חוזר';
$ec_lang['lpn_field_km_short_tip']='מקדם הפסד מקומי, k: העומד שאובד באביזרים ובעיקולים לאורך הצינור, כמכפלה של עומד המהירות.';
$ec_lang['lpn_field_km_fittings_tip']='מקדם הפסד מקומי, k: סכום המקדמים של רשימת האביזרים שנבחרה למעלה. בחרו "לא נבחרה רשימת אביזרים" כדי להקליד ערך.';
$ec_lang['lpn_field_valve_km_short_tip']='מקדם הפסד מקומי, k: ההפסד דרך גוף השסתום כשהוא פתוח לגמרי, כמכפלה של עומד המהירות, בנוסף לכל הפסד מהגדרת השסתום. השתמשו ב-0 כדי להתעלם ממנו.';
$ec_lang['lpn_reaction_bulk_pipe_tip']='מקדם תגובה בנפח המים: קצב התגובה בגוף המים בצינור הזה (ראו עזרת EPANET). מספר שלילי מפרק את הכימיקל ומספר חיובי מגדיל אותו. ריק פירושו להשתמש במקדם שנקבע לכל הרשת תחת הגדרות, חישוב, איכות.';
$ec_lang['lpn_reaction_wall_pipe_tip']='מקדם תגובה בדופן: קצב התגובה בדופן הצינור הזה (ראו עזרת EPANET). מספר שלילי מפרק את הכימיקל. ריק פירושו להשתמש במקדם שנקבע לכל הרשת תחת הגדרות, חישוב, איכות.';
$ec_lang['lpn_reaction_tank_short_tip']='מקדם תגובה: קצב התגובה במים שבמכל הזה, ב-1/יום. מספר שלילי מפרק את הכימיקל ומספר חיובי מגדיל אותו. ריק פירושו להשתמש במקדם התגובה בנפח המים שנקבע לכל הרשת תחת הגדרות, חישוב, איכות.';
$ec_lang['u_millifeet']='אלפית רגל';
$ec_lang['lpn_pane_paste_text_no_words']='שורה {row}: טקסט חדש זקוק למילים.';
$ec_lang['lpn_field_tank_minvol']='נפח מזערי';
$ec_lang['lpn_field_tank_minvol_tip']='נפח המים במכל בעומק המזערי שלו, ביחידת הנפח, עבור מכל בעל תחתית משופעת או מעוקלת. 0 משתמש בקוטר המכל ובעומק המזערי, ועקומת נפח גוברת עליו.';
$ec_lang['lpn_field_tank_overflow']='יכול לגלוש';
$ec_lang['lpn_field_tank_overflow_tip']='בחרו כן כדי לאפשר למכל מלא לשפוך את מה שאינו יכול להכיל, כך שהצינור הנכנס אליו נשאר פתוח. בחרו לא כדי לסגור את הצינור הנכנס למכל מלא. רק סימולציה על פני תקופת זמן משתמשת בהגדרה זו.';
$ec_lang['lpn_popup_boxtitle_of']='מאפיינים: {asset}';
$ec_lang['lpn_ovm_push_ask']='להעביר ערך מותאם זה למעלה אל {target}?';
$ec_lang['lpn_ovm_push_others']=' {n} התרחישים היורשים אותו ישתנו.';
$ec_lang['lpn_ovm_push_ask_cur']='להעביר ערך מותאם זה למעלה? הערך הנוכחי ב-{target}: {old}.';
$ec_lang['lpn_ovm_push_tip']='העברת הערך המותאם למעלה';
$ec_lang['lpn_export_table_scn_keeps']='כשנבחר ”הכול”, הקובץ מכיל גיליון לכל תרחיש. תרחישי אב, חלופות וירושה אינם בקובץ.';
$ec_lang['lpn_contour_follows']='משתמש בהגדרות ”{link}” של הפרויקט.';
$ec_lang['lpn_contour_none_note']='אין מה לשרטט: ”צביעת צמתים לפי” מוגדר ל-”ללא צבע”.';
$ec_lang['lpn_file_export_item_wtg']='קובץ ‎.wtg…';
$ec_lang['lpn_file_export_wtg_tip']='הורדת רשת זו כפרויקט ‎.wtg: קובץ ‎.wtg ובסיס הנתונים שלו ‎.wtg.sqlite, יחד בקובץ ‎.zip אחד.';
$ec_lang['lpn_wtg_export_lost_lead']='ייצוא זה עדיין אינו כותב את הדברים הבאים:';
$ec_lang['lpn_wtg_export_lost_quality']='איכות מים: הניתוח, התגובות, המקורות וערבוב המכלים.';
$ec_lang['lpn_wtg_export_lost_energy_price']='תבנית מחיר אנרגיה שהפרויקט אינו מגדיר.';
$ec_lang['lpn_wtg_export_lost_rules']='בקרות מבוססות כללים שאינן נכתבות (כללים {ids}).';
$ec_lang['lpn_wtg_export_lost_controls_pressure']='בקרות לפי לחץ בצומת או תנאי אחר (קישורים {ids}). כל אחת נכתבת כזמני השעון הקבועים שבהם ההרצה של EPANET פתחה או סגרה את הקישור.';
$ec_lang['lpn_wtg_export_lost_tank_mixing']='מודל ערבוב במכל (מכלים {ids}). המכלים נכתבים כמעורבבים במלואם.';
$ec_lang['lpn_wtg_export_lost_positions']='מיקומים אמיתיים במפה. האלמנטים ממוקמים ברגלים בקנה מידה אחד, ולכן השרטוט שומר על צורתו אך לא על מיקומו.';
$ec_lang['lpn_wtg_export_lost_demand_multiplier']='מכפיל דרישה {value}, כהגדרה. כל דרישה נכתבת כשהיא כבר מוכפלת בו.';
$ec_lang['lpn_wtg_export_lost_demand_model']='מודל דרישה {value} (ניתוח מונחה לחץ). הוא אינו נכתב, ולכן הרצה משתמשת בדרישות כפי שנקבעו.';
$ec_lang['lpn_wtg_export_lost_texts']='טקסט על המפה.';
$ec_lang['lpn_wtg_export_lost_backdrop']='תמונת הרקע.';
$ec_lang['lpn_wtg_export_t_layout']='תבנית הייצוא אינה תואמת את מבנה הקבצים שהייצוא כותב.';
$ec_lang['lpn_wtg_export_t_gpv_curve']='לשסתום {id} אין עקומת אובדן לחץ בפרויקט זה.';
$ec_lang['lpn_wtg_export_t_vol_range']='עקומת הנפח של מכל {id} אינה מכסה את טווח עומק המים של המכל.';
$ec_lang['lpn_wtg_export_t_head_pattern']='מאגר {id} מציין תבנית עומד שהפרויקט אינו מגדיר.';
$ec_lang['lpn_wtg_export_t_vol_missing']='מכל {id} מציין עקומת נפח שהפרויקט אינו מגדיר.';
$ec_lang['lpn_wtg_export_t_asset_kind']='אלמנט {id} הוא מסוג שהייצוא אינו כותב.';
$ec_lang['lpn_wtg_export_t_offline']='בפעם הראשונה הייצוא זקוק לחיבור לאתר זה כדי לטעון את התבנית, את מנוע בסיס הנתונים ואת מנוע EPANET. בדקו את החיבור ונסו שוב.';
$ec_lang['lpn_wtg_export_t_integrity']='הקבצים נכשלו בבדיקת תקינות לאחר שנכתבו, ולכן לא הוצעו להורדה.';
$ec_lang['lpn_wtg_export_no_empty']='בפרויקט זה אין צמתים, ולכן אין מה לייצא.';
$ec_lang['lpn_wtg_export_no_units']='אי אפשר לכתוב רשת זו: יחידת הספיקה שלה היא {unit}, ורק gpm נכתבת.';
$ec_lang['lpn_wtg_export_no_headloss']='אי אפשר לכתוב רשת זו: רק נוסחת אובדן הלחץ של Hazen-Williams נכתבת, והפרויקט משתמש ב-{method}.';
$ec_lang['lpn_wtg_export_no_pump_curve']='אי אפשר לכתוב רשת זו: למשאבות {ids} אין עקומת עומד של שלוש נקודות או של נקודה אחת. משאבת הספק, או עקומת עומד עם מספר נקודות אחר, אינה נכתבת.';
$ec_lang['lpn_wtg_export_refused']='אי אפשר לכתוב פרויקט זה כפרויקט ‎.wtg: {detail}';
$ec_lang['lpn_wtg_export_working']='כותב את פרויקט ‎.wtg…';
$ec_lang['lpn_wtg_export_failed']='פרויקט ‎.wtg לא נכתב: {detail}';
$ec_lang['lpn_wtg_export_exported']='יוצאו {zip}, המכיל את {wtg} ואת {sqlite}.';
$ec_lang['lpn_wtg_export_extract']='חלצו את קובץ ה-‎.zip לתיקייה אחת, ואז פתחו את קובץ ה-‎.wtg.';
$ec_lang['lpn_wtg_export_left_out']='לא נכתב: {items}';
$ec_lang['lpn_inp_drop_dup_pattern']='מזהי תבניות אלה מוגדרים ביותר ממקום אחד בקובץ. EPANET מוסיף את המכפילים המאוחרים לראשון, ולכן כל אחד הוא תבנית אחת, ועמוד זה קורא אותו באותו אופן. כל פריט נותן את השורות שבהן מתחילים המכפילים שלו.';
$ec_lang['lpn_inp_drop_dup_curve']='מזהי עקומות אלה מוגדרים ביותר ממקום אחד בקובץ. EPANET מוסיף את הנקודות המאוחרות לראשונה, ולכן כל אחת היא עקומה אחת, ועמוד זה קורא אותה באותו אופן. כל פריט נותן את השורות שבהן מתחילות הנקודות שלה.';
$ec_lang['lpn_inp_dup_pattern_entry']='תבנית {id} (שורות {lines})';
$ec_lang['lpn_inp_dup_curve_entry']='עקומה {id} (שורות {lines})';
$ec_lang['lpn_inp_dup_and']=' ו-';
$ec_lang['lpn_inp_dup_comma']=', ';
$ec_lang['lpn_inp_drop_control_comments']='הערות אלה בסוף שורות בקרה לא יובאו, מפני שהבקרות עצמן לא יובאו. כל בקרה שאפשר היה לייבא יובאה.';
$ec_lang['lpn_inp_drop_quality_options']='קובץ זה קובע אפשרויות איכות מים של EPANET: אפשרות האיכות, הקובעת את סוג ניתוח איכות המים, ושתי הגדרות הנלוות לחומר כימי, דיפוזיביות וסבילות איכות. כל שלוש נשמרות ומשמשות. גיל מים, מעקב מקור וניתוח חומר כימי מחושבים כאן, וההגדרות הכימיות משמשות כשמחושב ניתוח חומר כימי. כולן נכתבות בחזרה אם תשמרו קובץ EPANET.';
$ec_lang['lpn_inpalt_lead']='קובץ זה משנה ערכים בקטגוריות שלהלן. בכל קטגוריה, בחרו את החלופה שמקבלת את הערכים שלה.';
$ec_lang['lpn_inpalt_base_note']='כל תרחיש יורש את חלופת הבסיס, ולכן בחירה בה משנה את הערכים בכל תרחיש.';
$ec_lang['lpn_inpalt_heading']='חלופה עבור {category}';
$ec_lang['lpn_inpalt_own']='החלופה של {scenario}';
$ec_lang['lpn_inpalt_shared']='{alternative}, בשימוש גם של {scenarios}';
$ec_lang['lpn_inpalt_more']='ואחרים ({n})';
$ec_lang['lpn_inpalt_new']='חלופה חדשה, צאצא של {parent}';
$ec_lang['lpn_inpalt_name']='שם החלופה החדשה';
$ec_lang['lpn_inpalt_base']='חלופת הבסיס';
$ec_lang['lpn_inpalt_receipt']='החלופות שקיבלו את הערכים: {list}';
$ec_lang['lpn_inpalt_cancelled']='שום דבר לא שונה.';
$ec_lang['lpn_settings_row_contour_show']='הצגת תרשים קווי מתאר';
$ec_lang['lpn_settings_viscosity']='צמיגות';
$ec_lang['lpn_settings_viscosity_tip']='EPANET קורא ערך הגדול מ-0.001 כיחס לצמיגות המים ב-20 מעלות צלזיוס, וערך של 0.001 או פחות כצמיגות הקינמטית עצמה, ב-ft²/s ביחידות ספיקה אמריקאיות וב-m²/s ביחידות ספיקה מטריות. היא משנה את התשובה רק בשיטת Darcy-Weisbach.';
$ec_lang['lpn_settings_color_node_field_tip']='קובע את צבעי הצמתים לפי מאפיין זה. תרשים קווי המתאר משתמש באותו מאפיין.';
$ec_lang['lpn_settings_color_ramp_node_tip']='קובע את צבעי הצמתים, תרשים קווי המתאר והמקרא שלו.';
$ec_lang['lpn_time_epanet_fallback']='פותר EPANET לא נטען, ולכן הפותר המובנה הריץ רשת זו.';
$ec_lang['lpn_time_epanet_fallback_why']='הפותר המובנה הריץ רשת זו, מפני שלא ניתן היה להשתמש בפותר EPANET. {reason}';
$ec_lang['lpn_settings_solver']='פותר';
$ec_lang['lpn_quality_diffusivity']='דיפוזיביות';
$ec_lang['lpn_quality_diffusivity_tip']='EPANET קורא ערך הגדול מ-0.0001 כיחס לדיפוזיביות הכלור במים, וערך של 0.0001 או פחות כדיפוזיביות עצמה, ב-ft²/s ביחידות ספיקה אמריקאיות וב-m²/s ביחידות ספיקה מטריות. ריק משתמש בברירת המחדל של EPANET, 1.0.';
$ec_lang['lpn_library_import_comments']='שורות הערה שהועתקו עם הפריטים שיובאו: {n}';
$ec_lang['lpn_library_import_comments_left']='שורות הערה שהושמטו מפני שהפריט שמתחתיהן דולג, או שאין אחריהן דבר: {n}';
$ec_lang['lpn_inp_export_flat_label_semicolon']='טקסטים ({n}) בפרויקט זה מכילים נקודה-פסיק, ו-EPANET חותך טקסט בנקודה-פסיק הראשונה. כל אחד נכתב בקובץ במלואו, ו-EPANET יקרא רק את החלק שלפני הנקודה-פסיק.';
$ec_lang['lpn_library_comment_add']='הוספת הערה';
$ec_lang['lpn_library_comment']='הערה';
$ec_lang['lpn_library_move_top']='העברה לראש';
$ec_lang['lpn_library_move_bottom']='העברה לתחתית';
$ec_lang['lpn_library_move_group']='העברת הפריט הנבחר';
$ec_lang['lpn_library_move_tip']='מזיז את הפריט הנבחר. לחצו על פריט כדי לבחור בו. הסדר נשמר עם הפרויקט.';
$ec_lang['lpn_library_move_tip_controls']='כששתי בקרות משנות את אותו קישור באותו זמן, הבקרה הקרובה יותר לתחתית הרשימה היא זו שמיושמת.';
$ec_lang['lpn_library_move_tip_rules']='כששני כללים דורשים פעולות סותרות באותו קישור, הכלל בעל מספר PRIORITY גדול יותר מיושם, ובמספר PRIORITY שווה מיושם הכלל הקרוב יותר לראש הרשימה.';
$ec_lang['lpn_library_move_tip_none']='הסדר אינו משנה הרצה.';
$ec_lang['lpn_guide_lib_order_none']='סדר הרשימות של תבניות, עקומות, סוגי צינורות ואביזרים אינו משנה הרצה לעולם.';
$ec_lang['lpn_engine_native_used']='נפתר בפותר המובנה.';
$ec_lang['lpn_engine_epanet_used']='נפתר בפותר EPANET.';
$ec_lang['lpn_diag_rules_refused']='EPANET אינו מקבל כללים אלה. סעיף בכל אחד מהם אינו תקף עבור האלמנט שהוא מפנה אליו, או נותן ערך שאי אפשר לקרוא. תקנו אותם או מחקו אותם:';
$ec_lang['lpn_diag_control_refused']='EPANET אינו מקבל את הבקרות בקישורים אלה, מפני שבקרה אינה יכולה לפעול על שסתום אל-חוזר, הגדרה מספרית אינה יכולה לשלוט בשסתום כללי, והגדרה של צינור או משאבה אינה יכולה להיות שלילית. תקנו או מחקו את הבקרות ב:';
$ec_lang['lpn_diag_rule_step_refused']='כללים דורשים צעד זמן הידראולי של 10 שניות לפחות. EPANET מעריך כללים בעשירית מצעד הזמן ההידראולי, בשניות שלמות, ותוצאה של 0 אינה יכולה לרוץ. הגדילו את צעד הזמן ההידראולי או מחקו את הכללים.';
$ec_lang['lpn_diag_speed_pattern_refused']='משאבות אלה משתמשות בתבנית מהירות שאינה קיימת או שמחזיקה ערך שלילי. תבנית מהירות חייבת להתקיים ולהחזיק ערכים של 0 ומעלה:';
$ec_lang['lpn_diag_tank_curve_refused']='אי אפשר להשתמש בעקומות הנפח של מכלים אלה. עקומה זקוקה לשתי נקודות לפחות, כל מפלס גדול מזה שלפניו, וטווח המגיע מהמפלס המזערי עד המפלס המרבי של המכל:';
$ec_lang['lpn_diag_tank_levels_refused']='המפלס ההתחלתי של מכלים אלה אינו בין המפלס המזערי למפלס המרבי:';
$ec_lang['lpn_diag_quality_refused']='EPANET אינו מקבל קלט איכות מים זה: סוג מקור, תבנית מקור או מודל ערבוב שאינם קיימים, צעד זמן איכות של 0 שניות (צעד זמן הידראולי מתחת ל-10 שניות ללא צעד זמן איכות מוגדר), או קובץ EPANET-MSX שאי אפשר לקרוא. תקנו אותם:';
$ec_lang['lpn_diag_energy_refused']='EPANET אינו מקבל קלט אנרגיה זה: מחיר או חיוב ביקוש שליליים, יעילות של 0 או פחות, תבנית מחיר שאינה קיימת, או עקומת יעילות שספיקותיה אינן עולות. תקנו אותם:';
$ec_lang['lpn_diag_builtin_stopped']='הפותר המובנה נעצר, ולכן להרצה אין תוצאות. כדי להריץ רשת זו בפותר EPANET, שנו את ההגדרה בהגדרות, חישוב, פותר.';
$ec_lang['lpn_diag_builtin_stopped_at']='הפותר המובנה נעצר ב-{time}, ולכן להרצה אין תוצאות. כדי להריץ רשת זו בפותר EPANET, שנו את ההגדרה תחת חישוב, פותר בהגדרות.';
$ec_lang['lpn_diag_builtin_error']='אירעה שגיאה בפותר המובנה: {message}';
$ec_lang['lpn_velocity_warn']='⚠ מהירות הצינור {id} היא {velocity} ב-{time}, מעל הגבול.';
$ec_lang['lpn_velocity_warn_steady']='⚠ מהירות הצינור {id} היא {velocity}.';
$ec_lang['lpn_velocity_warn_more']='⚠ צינורות אחרים מעל {limit}: {n}.';
$ec_lang['lpn_settings_velocity_limit']='גבול אזהרת מהירות';
$ec_lang['lpn_settings_velocity_limit_tip']='המהירות שמעליה הרצה מדווחת על הצינור בעל המהירות הגבוהה ביותר ועל מספר הצינורות האחרים שחורגים ממנה אף הם. ריק משתמש בברירת המחדל. אפס מכבה את האזהרה.';
$ec_lang['lpn_diag_pda_pressure_gap']='EPANET אינו מקבל את גבולות הדרישה המונחים לחץ האלה: הלחץ הנדרש חייב לעלות על הלחץ המזערי ב-{limit} לפחות.';
$ec_lang['u_gal']='gal';
$ec_lang['u_mgal']='MG';
$ec_lang['u_l']='L';
$ec_lang['u_megaliter']='ML';
$ec_lang['lpn_tool_add_virtual']='צינור וירטואלי';
$ec_lang['lpn_tool_add_pumpplus']='משאבה+';
$ec_lang['lpn_tool_add_pumpplus_tip']='הוספת משאבה, הצומת במעלה הזרם שלה והצומת במורד הזרם שלה בנקודה אחת. ציינו מיקום על המפה, או ציינו צינור כדי לפצל אותו ולהציב את המשאבה בנקודת הפיצול.';
$ec_lang['lpn_mode_add_pumpplus']='מצב: הוספת משאבה+. ציינו מיקום על המפה כדי להוסיף משאבה עם הצומת במעלה הזרם והצומת במורד הזרם שלה, או ציינו צינור כדי לפצל אותו ולהציב את המשאבה בנקודת הפיצול. הקישו Escape או עברו למצב בחירה כדי לעצור.';
$ec_lang['lpn_tool_add_valveplus']='שסתום+';
$ec_lang['lpn_tool_add_valveplus_tip']='הוספת שסתום, הצומת במעלה הזרם שלו והצומת במורד הזרם שלו בנקודה אחת. ציינו מיקום על המפה, או ציינו צינור כדי לפצל אותו ולהציב את השסתום בנקודת הפיצול.';
$ec_lang['lpn_mode_add_valveplus']='מצב: הוספת שסתום+. ציינו מיקום על המפה כדי להוסיף שסתום עם הצומת במעלה הזרם והצומת במורד הזרם שלו, או ציינו צינור כדי לפצל אותו ולהציב את השסתום בנקודת הפיצול. הקישו Escape או עברו למצב בחירה כדי לעצור.';
$ec_lang['lpn_tool_add_well']='באר';
$ec_lang['lpn_tool_add_well_tip']='הוספת באר: מאגר מי התהום שלה, שסתום ההנמכה, צומת המשאבה, המשאבה וצומת הסניקה בנקודה אחת. ציינו מיקום על המפה, או ציינו צינור כדי לפצל אותו ולהציב את הבאר בנקודת הפיצול. התיאור והתגית של באר הם אלה של צומת הסניקה שלה, הצומת שחולק את המזהה של הבאר.';
$ec_lang['lpn_mode_add_well']='מצב: הוספת באר. ציינו מיקום על המפה כדי להוסיף באר עם מאגר מי התהום, שסתום ההנמכה, צומת המשאבה, המשאבה וצומת הסניקה שלה, או ציינו צינור כדי לפצל אותו ולהציב את הבאר בנקודת הפיצול. הקישו Escape או עברו למצב בחירה כדי לעצור.';
$ec_lang['lpn_tool_add_welltank']='באר עם מכל';
$ec_lang['lpn_tool_add_welltank_tip']='הוספת באר עם מכל: באר, מחבר T ומכל, כל אחד בנקודה שתציינו, מחוברים בצינורות. את משאבת הבאר אפשר לבקר לפי מפלס המכל. ציינו קודם את הבאר, על המפה או על צינור לפיצולו, ואז את מחבר ה-T ולבסוף את המכל. התיאור והתגית של באר הם אלה של צומת הסניקה שלה, הצומת שחולק את המזהה של הבאר.';
$ec_lang['lpn_mode_add_welltank']='מצב: הוספת באר עם מכל. ציינו מיקום על המפה עבור הבאר, או ציינו צינור כדי לפצל אותו ולהציב את הבאר בנקודת הפיצול. לאחר מכן ציינו את מחבר ה-T ואת המכל. הקישו Escape או עברו למצב בחירה כדי לעצור.';
$ec_lang['lpn_tool_add_welltankp']='באר עם מכל לחץ';
$ec_lang['lpn_tool_add_welltankp_tip']='הוספת באר עם מכל לחץ: באר, מחבר T ומכל שלפוחית, כל אחד בנקודה שתציינו, מחוברים בצינורות. המכל עומד על הקרקע ברום הבאר. הזינו את לחץ הפעלת המשאבה ולחץ הפסקתה, את הלחץ במכל ריק ואת נפח המכל. הבאר כותבת את עקומת הנפח של המכל לפי חוק Boyle, ואת בקרות המשאבה לפי הלחצים.';
$ec_lang['lpn_mode_add_welltankp']='מצב: הוספת באר עם מכל לחץ. ציינו מיקום על המפה עבור הבאר, או ציינו צינור כדי לפצל אותו ולהציב את הבאר בנקודת הפיצול. לאחר מכן ציינו את מחבר ה-T ואת המכל. הקישו Escape או עברו למצב בחירה כדי לעצור.';
$ec_lang['lpn_welltankp_tank_prompt']='עכשיו ציינו את מכל הלחץ: מיקום על המפה. הקישו Escape כדי לעצור עם הבאר ומחבר ה-T שלה.';
$ec_lang['lpn_welltankp_tank_refused']='מכל לחץ נוצר חדש. ציינו מיקום על המפה, לא מכל קיים.';
$ec_lang['lpn_welltank_tee_prompt']='עכשיו ציינו את מחבר ה-T: צומת, נקודה על צינור, או נקודת הבאר עצמה. הקישו Escape כדי לעצור עם הבאר בלבד.';
$ec_lang['lpn_welltank_tank_prompt']='עכשיו ציינו את המכל: מכל או מיקום על המפה. הקישו Escape כדי לעצור עם הבאר ומחבר ה-T שלה.';
$ec_lang['lpn_welltank_tee_refused']='מחבר ה-T חייב להיות צומת שאינו חלק ממכלול אחר. ציינו שוב את מחבר ה-T.';
$ec_lang['lpn_welltank_tank_refused']='המכל חייב להיות מכל שאינו חלק ממכלול אחר. ציינו שוב את המכל.';
$ec_lang['lpn_field_well_static']='רום מפלס המים הסטטי';
$ec_lang['lpn_field_well_static_tip']='הרום של מפלס המים הסטטי, פני מי התהום כשהמשאבה כבויה. מאגר מי התהום וצומת המשאבה ממוקמים ברום זה.';
$ec_lang['lpn_well_identity_tip']='התיאור והתגית של באר הם אלה של צומת הסניקה שלה, הצומת שחולק את המזהה של הבאר.';
$ec_lang['lpn_well_drawdown_valve']='שסתום הנמכה';
$ec_lang['lpn_well_drawdown_curve']='עקומת הנמכה';
$ec_lang['lpn_well_drawdown_curve_tip']='העקומה בתיבת הספריות שנותנת את ההנמכה מתחת לרום מפלס המים הסטטי בכל קצב שאיבה. זוהי עקומת אובדן לחץ והיא כוללת את הנקודה 0, 0.';
$ec_lang['lpn_well_pump_curve_tip']='העקומה בתיבת הספריות שנותנת את העומד שהמשאבה מוסיפה בכל ספיקה, מוגבה ממפלס השאיבה (רום מפלס המים הסטטי פחות ההנמכה). כמה משאבות יכולות להשתמש באותה עקומה, ועריכתה שם משנה את כולן.';
$ec_lang['lpn_assembly_explode_well_tip']='הפרדה למאגר, שסתום ההנמכה, צומת השסתום/המשאבה, המשאבה וצומת הסניקה, שנשארים ברשת כאלמנטים רגילים.';
$ec_lang['lpn_assembly_explode_welltank_tip']='הפרדה למאגר, שסתום ההנמכה, צומת השסתום/המשאבה, המשאבה, צומת מחבר ה-T/החיבור, הצינור הווירטואלי והמכל, שנשארים ברשת כאלמנטים רגילים.';
$ec_lang['lpn_tool_cycle_to']='הקישו שוב כדי לעבור אל {forms}.';
$ec_lang['lpn_assembly_up_head']='עומד במעלה הזרם';
$ec_lang['lpn_assembly_down_head']='עומד במורד הזרם';
$ec_lang['lpn_assembly_explode']='פירוק';
$ec_lang['lpn_assembly_explode_tip']='הפרדה לשני הצמתים שלו ולמשאבה שלו, שנשארים ברשת כאלמנטים רגילים.';
$ec_lang['lpn_assembly_explode_valve_tip']='הפרדה לשני הצמתים שלו ולשסתום שלו, שנשארים ברשת כאלמנטים רגילים.';
$ec_lang['lpn_tool_add_virtual_tip']='חיבור שני צמתים בצינור וירטואלי, שאין לו אורך, נפח, מהירות או אובדן לחץ. בחרו צומת התחלה ואז צומת סיום.';
$ec_lang['lpn_mode_add_virtual']='מצב: הוספת צינור וירטואלי. בחרו צומת התחלה ואז צומת סיום כדי לחבר ביניהם בצינור שאין לו אורך, נפח, מהירות או אובדן לחץ. ציינו נקודות במרחב הפתוח ביניהם כדי לכופף את הקו, או הקישו Escape כדי להתחיל מחדש. עברו למצב בחירה כדי לשנות או להזיז אלמנטים, תוויות וטקסטים.';
$ec_lang['lpn_field_virtual_tip']='לצינור וירטואלי אין אורך, נפח, זמן מעבר, מהירות ואובדן לחץ. הקוטר, החספוס, ההפסד המקומי והאורך שלהלן אינם בשימוש. כשהסימון מוסר, הוא שוב צינור רגיל.';
$ec_lang['lpn_field_virtual_length0']='צינור וירטואלי (אורך = 0)';
$ec_lang['lpn_pane_pasted_by_id']='שורות שעודכנו ({updated}). שורות שנוספו לרשת ({created}).';
$ec_lang['lpn_pane_pasted_by_id_skipped']='שורות שעודכנו ({updated}). שורות שנוספו לרשת ({created}). תאים שלא שונו ({skipped}).';
$ec_lang['lpn_pane_paste_mix']='שורות בהדבקה זו ({n}). שורות שהמזהה שלהן כבר בטבלה ({old}): ההדבקה תחליף את הערכים בשורות האלה. שורות עם מזהה חדש ({new}): ההדבקה תוסיף אותן בתחתית הטבלה. לחצו על הדבקה כדי לעשות את שני הדברים. לחצו על ביטול כדי לא לשנות דבר.';
$ec_lang['lpn_pane_paste_cols_past']='עמודות שמעבר לקצה הטבלה ({n}) לא הודבקו.';
$ec_lang['lpn_pane_paste_rows_past']='שורות שמעבר לקצה הטבלה ({n}) לא הודבקו.';
$ec_lang['lpn_field_dem_follow']='מעקב אחר DEM';
$ec_lang['lpn_field_dem_follow_tip']='כשהתיבה מסומנת, הרום של הקרקע מתעדכן מ-DEM של Mapbox כשהצומת מוצב או מוזז ובכל פתיחה של הפרויקט. הקלדת רום מבטלת את הסימון של מעקב אחר DEM.';
$ec_lang['lpn_field_tank_initvol']='נפח התחלתי';
$ec_lang['lpn_popup_pressure_tank']='מכל לחץ {id}';
$ec_lang['lpn_guide_lib_cset_term']='קבוצות בקרות';
$ec_lang['lpn_guide_lib_cset_def']='<p>הבקרות והכללים של פרויקט נשמרים בקבוצות בקרות. כל פרויקט מתחיל בקבוצה אחת, הקבוצה הראשונה. בראש <strong>בקרות</strong> ובראש <strong>כללים</strong>, השורה <strong>קבוצת בקרות</strong> בוחרת את הקבוצה המוצגת והנערכת. לחצו על <strong>קבוצה חדשה</strong> לקבוצה ריקה, או על <strong>העתקת קבוצה</strong> להעתק של הקבוצה המוצגת, וכך יוצרים משטר הפעלה אחר. <strong>שינוי שם קבוצה</strong> ו<strong>מחיקת קבוצה</strong> פועלות על הקבוצה המוצגת. אפשר לשנות את שם הקבוצה הראשונה אך לא למחוק אותה.</p><p>בקרת הפעלה וכיבוי של משאבה ש<strong>באר</strong> כותבת שייכת לרשת, ולכן היא חלה בכל קבוצה ומופיעה, לקריאה בלבד, בכל אחת מהן. איזו קבוצה משמשת בהרצה נקבע בהגדרה <strong>קבוצת בקרות</strong> ב<strong>הגדרות</strong>, <strong>הידראוליקה</strong>. תרחיש יכול לקבוע קבוצה משלו, כמו כל הגדרה, ו<strong>מנהל ערכים מותאמים</strong> מפרט אותה. תרחיש שאינו קובע קבוצה משתמש בקבוצה של התרחיש שממנו הוא יורש, והבסיס משתמש בקבוצה הראשונה אלא אם קבע אחרת. מחיקת קבוצה מנקה אותה מכל תרחיש שקבע אותה. קובץ inp. מכיל קבוצת בקרות אחת, ולכן ייצוא כותב את הקבוצה שהתרחיש הפתוח משתמש בה, וייבוא קובץ inp. מציב את הבקרות שלו בקבוצה הראשונה.</p>';
$ec_lang['lpn_guide_prop_virtual_term']='צינורות וירטואליים';
$ec_lang['lpn_guide_prop_virtual_def']='<p>לצינור וירטואלי אין אורך, נפח, זמן מעבר, מהירות ואובדן לחץ. צינור הוא וירטואלי כשהתיבה <strong>צינור וירטואלי</strong> שלו מסומנת או כשה<strong>אורך</strong> שלו הוא 0. ב<strong>מאפיינים</strong> מוצג אז <strong>צינור וירטואלי (אורך = 0)</strong>. הפותר המובנה מתייחס אליו כאל חיבור ישיר ומדווח על מהירותו כ-0. EPANET אינו מקבל צינור באורך 0, ולכן EPANET וקובץ inp. מיוצא מקבלים תחליף באורך 0.01 מ\', ברוחב כפול מזה של הצינור הרגיל הרחב ביותר בפרויקט (1000 מ"מ כשאין כזה), עם הערה ;VIRTUAL: שפותחת אותו מחדש כצינור וירטואלי כאן. EPANET הרגיל קורא את התחליף כצינור קצר ורחב.</p>';
$ec_lang['lpn_units_convert_q']='להמיר את הערכים שהוזנו מ-{old} ל-{new}?';
$ec_lang['lpn_units_keep']='השאר';
$ec_lang['lpn_units_convert_note']='המר כותב מחדש כל מספר ביחידה החדשה, מעוגל לספרות העשרוניות שנתתם; ריק פירושו ללא עיגול. השאר משאיר כל מספר כפי שהוקלד וקורא אותו ביחידה החדשה. ביטול מחזיר המרה.';
$ec_lang['lpn_units_convert_drawn']='אורכי צינורות, קטרי מכלים ומקדם הדופן נשארים כפי שהוקלדו, כי השרטוט הוא ביחידת האורך. הכפתור השאר מפרש את המספרים האלה ביחידה החדשה. כדי להמיר אותם יחד עם השרטוט, בחרו קובץ, המרה בשם.';
$ec_lang['lpn_units_length_stayed']='יחידת האורך נשארה {unit}.';
$ec_lang['lpn_field_pump_power']='הספק המשאבה';
$ec_lang['lpn_units_scn_settings']='הגדרות שהותאמו בתרחישים';
$ec_lang['lpn_units_zero_warn']='⚠ יש ערכים ({n}) שיומרו ל-0.';
$ec_lang['lpn_morph_exploded']='שינוי סוג פירק את {ids} לאלמנטים רגילים, כמו פירוק. ביטול משחזר זאת.';
$ec_lang['lpn_assembly_exploded']='{id} פורק לאלמנטים רגילים. ביטול משחזר זאת.';
$ec_lang['lpn_assembly_deleted']='{id} נמחק עם {parts}. ביטול משחזר זאת.';
$ec_lang['lpn_edit_reverse']='היפוך כיוון';
$ec_lang['lpn_reverse_off_tip']='בחרו קודם צינור, משאבה או שסתום.';
$ec_lang['lpn_reverse_none']='בחרו קודם לפחות צינור, משאבה או שסתום אחד.';
$ec_lang['lpn_reverse_done']='קישורים שכיוונם הוחלף: {n}.';
$ec_lang['lpn_reverse_cv']='שסתומי אל-חוזר מעבירים כעת זרימה בכיוון ההפוך: {n}.';
$ec_lang['lpn_reverse_skipped']='כיוונם לא הוחלף: {n} (חלק ממשאבה+, שסתום+ או באר).';
$ec_lang['lpn_pick_chooser_label']='בחרו כאן אחד מהאלמנטים';
$ec_lang['lpn_paste_skip_pattern']='לא הודבקו: {n} (התבנית אינה בפרויקט זה).';
$ec_lang['lpn_pgraph_which']='גרף של איזה רכיב משנה?';
$ec_lang['lpn_wtg_export_lost_scenario']='התרחיש {ids} אינו נכתב: {value}';
$ec_lang['lpn_wtg_export_scn_root']='הוא בסיס בפני עצמו, ורק צאצאים של הבסיס נכתבים.';
$ec_lang['lpn_wtg_export_scn_nested']='רק צאצאים של הבסיס נכתבים.';
$ec_lang['lpn_wtg_export_scn_switching']='המשאבות והבקרות שלו מחליפות מצב בזמנים שונים מאשר בבסיס, והקובץ מכיל רק את לוח ההחלפה של הבסיס.';
$ec_lang['lpn_wtg_export_scn_what_assets']='אלמנטים שנוספו או הוסרו';
$ec_lang['lpn_wtg_export_scn_what_demand_rows']='מספר הדרישות, או תבנית דרישה';
$ec_lang['lpn_wtg_export_scn_what_pv_elev']='רום במשאבה או בשסתום';
$ec_lang['lpn_wtg_export_scn_what_file']='הגדרות הפרויקט';
$ec_lang['lpn_wtg_export_scn_what_other']='מאפיינים אחרים';
$ec_lang['lpn_wtg_export_scn_unreadable']='לא ניתן היה לקרוא את הרשת שלו.';
$ec_lang['lpn_wtg_export_scn_name']='שמו כבר משמש תרחיש או חלופה בקובץ.';
$ec_lang['lpn_wtg_export_scn_layout']='בקובץ התבנית אין שורות שהוא יכול להעתיק, ולכן אין היכן לכתוב אותו.';
$ec_lang['lpn_wtg_export_scn_unsupported']='הוא שונה מהבסיס במאפיינים שהייצוא הזה אינו כותב: {value}.';
$ec_lang['lpn_wtg_export_scn_rule']='תרחיש נכתב רק כשהוא שונה מהבסיס בקוטר צינור, בחספוס צינור, ברום צומת או בדרישת צומת.';
$ec_lang['lpn_wtg_export_scn_autolength']='הוא משנה רום צומת, ואורכי הצינורות שעוקבים אחר השרטוט ({value}) משתנים איתו. הקלידו את האורכים האלה כדי לכתוב תרחיש זה.';
$ec_lang['lpn_wtg_export_scn_what_auto_length']='אורך צינורות שעוקבים אחר השרטוט';
$ec_lang['lpn_wtg_export_holds_children']='הוא מכיל את תרחיש הבסיס, וכצאצאים של הבסיס את התרחישים ({n}): {scenarios}.';
$ec_lang['lpn_inp_drop_assembly']='הקובץ מקבץ את המשאבות האלה עם צמתים שאינם קיימים, ולכן הקבוצה לא שוחזרה. הצמתים והמשאבות האחרים יובאו כאלמנטים רגילים.';
$ec_lang['lpn_inp_drop_assembly_id']='קבוצות אלה חולקות מזהה עם קבוצה אחרת, ולכן לא שוחזרו. הצמתים והקישורים שלהן יובאו כאלמנטים רגילים.';
$ec_lang['lpn_inp_drop_assembly_kind']='קבוצות אלה מפנות לאלמנט שאינו מהסוג שהקבוצה צריכה, כגון משאבה שאינה משאבה או מכל שאינו מכל, ולכן לא שוחזרו. הצמתים והקישורים שלהן נשמרים כאלמנטים רגילים.';
$ec_lang['lpn_inp_drop_assembly_malformed']='שורות ;ASSEMBLY אלה אינן בצורה שהעמוד הזה כותב, ולכן לא שוחזרה מהן אף קבוצה.';
$ec_lang['lpn_inp_drop_well_tank']='אלה בארות חד-נקודתיות עם מכל, צורה שהעמוד הזה כבר אינו משרטט. המאגר, שסתום ההנמכה, המשאבה, מחבר ה-T, הצינור הווירטואלי והמכל שלהן נשמרים כאלמנטים רגילים, ובקרות המשאבה שלהן כבקרות רגילות.';
$ec_lang['lpn_inp_drop_missing_default_pattern']='אפשרות Pattern בקובץ זה מפנה לתבנית שהקובץ אינו מגדיר. EPANET אינו מחיל תבנית על דרישה שאינה קובעת אחת, ולכן הדרישות האלה קבועות, והעמוד הזה עושה זאת גם הוא.';
$ec_lang['lpn_settings_elev_source_follow']='Mapbox DEM, עם מעקב אחר DEM';
$ec_lang['lpn_follow_kept']='Mapbox DEM לא נקרא עבור הצמתים האלה, והם שומרים על הרום שלהם: {ids}.';
$ec_lang['lpn_follow_unavailable']='מעקב אחר DEM דורש פרויקט גיאוגרפי ו-Mapbox DEM, שאינו זמין כאן.';
$ec_lang['lpn_follow_opened']='רומים שעודכנו מ-Mapbox DEM על ידי מעקב אחר DEM: {n}.';
$ec_lang['lpn_pane_paste_units_asis']='כותרות עם יחידות שונות: {cols}. המספרים נלקחו כפי שהוקלדו, ביחידות של פרויקט זה.';
$ec_lang['lpn_pane_paste_refs_unknown']='תבניות שאינן בפרויקט זה: {ids}. התאים האלה נשארו ללא שינוי.';
$ec_lang['lpn_settings_control_set']='קבוצת בקרות';
$ec_lang['lpn_settings_control_set_tip']='הבקרות והכללים שהתרחיש הזה מריץ. קבוצות בקרות נוצרות בספריות, תחת בקרות.';
$ec_lang['lpn_ctlset_new']='קבוצה חדשה';
$ec_lang['lpn_ctlset_new_tip']='יצירת קבוצת בקרות ריקה.';
$ec_lang['lpn_ctlset_new_prompt']='שם קבוצת הבקרות החדשה.';
$ec_lang['lpn_ctlset_copy']='העתקת קבוצה';
$ec_lang['lpn_ctlset_copy_tip']='יצירת העתק של קבוצת הבקרות המוצגת, כדי לשנות אותו.';
$ec_lang['lpn_ctlset_copy_prompt']='שם ההעתק של קבוצת הבקרות {name}.';
$ec_lang['lpn_ctlset_rename']='שינוי שם קבוצה';
$ec_lang['lpn_ctlset_rename_tip']='שינוי השם של קבוצת הבקרות המוצגת. תרחישים שמשתמשים בה יעברו לשם החדש.';
$ec_lang['lpn_ctlset_rename_prompt']='שם חדש לקבוצת הבקרות {name}.';
$ec_lang['lpn_ctlset_delete']='מחיקת קבוצה';
$ec_lang['lpn_ctlset_delete_tip']='מחיקת קבוצת הבקרות המוצגת, עם הבקרות והכללים שלה.';
$ec_lang['lpn_ctlset_delete_first_tip']='אי אפשר למחוק את קבוצת הבקרות הראשונה. אפשר לשנות את שמה.';
$ec_lang['lpn_ctlset_delete_confirm']='למחוק את קבוצת הבקרות {name} ואת שורות הבקרות והכללים שהיא מכילה ({n})?';
$ec_lang['lpn_ctlset_delete_users']='תרחישים אלה קובעים אותה, ויעברו להשתמש בקבוצה שהם יורשים: {list}.';
$ec_lang['lpn_ctlset_name_empty']='לקבוצת בקרות דרוש שם.';
$ec_lang['lpn_ctlset_name_taken']='כבר קיימת קבוצת בקרות בשם {name}.';
$ec_lang['lpn_ctlset_import']='קבוצות בקרות אחרות';
$ec_lang['lpn_ctlset_import_renamed']='שמן שונה, כי בפרויקט זה כבר יש קבוצה באותו שם: {names}.';
$ec_lang['lpn_ctlset_runs_note']='התרחיש הפתוח משתמש ב-{name}, לא בקבוצה המוצגת.';
$ec_lang['lpn_ctlset_load_renamed']='קבוצות הבקרות האלה חלקו שם עם קבוצה אחרת, ולכן שמן שונה: {names}.';
$ec_lang['lpn_ctlset_missing']='⚠ אין קבוצת בקרות בשם {name}. הקבוצה שמורצת היא {used}.';
$ec_lang['lpn_ctlset_import_made']='שם קבוצת הבקרות הראשונה בקובץ הוא {name}. בפרויקט זה אין קבוצה בשם הזה, ולכן היא יובאה כקבוצה חדשה.';
$ec_lang['lpn_field_pump_power_kw']='הספק (kW)';
$ec_lang['lpn_field_pump_power_hp']='הספק (hp)';
$ec_lang['lpn_field_pump_power_tip']='ההספק הקבוע שהמשאבה מוסרת למים בכל ספיקה (הגדרת POWER של EPANET למשאבה). כוח סוס ביחידות ספיקה אמריקאיות, קילוואט בשאר המקרים. משאבה קובעת הספק או עקומת עומד; הזנת אחד מנקה את השני.';
$ec_lang['lpn_inp_drop_pump_power_invalid']='המשאבות האלה קובעות הספק שאינו מספר גדול מאפס. EPANET אינו מקבל קובץ כזה. הטקסט נשמר כפי שנכתב, והמשאבות נדחות בעת פתרון הרשת עד שתקבעו הספק או עקומת עומד.';
$ec_lang['lpn_diag_pump_power_invalid']='ההספק של המשאבות האלה אינו מספר גדול מאפס. קבעו הספק גדול מאפס או בחרו עקומת עומד:';
$ec_lang['lpn_inp_drop_pump_power_curve']='המשאבות האלה קובעות גם הספק וגם עקומת עומד. כמו ב-EPANET, זו שנקבעה אחרונה נשמרה והאחרת הושמטה.';
$ec_lang['lpn_crit_nosupply']='נשאר ללא אספקה';
$ec_lang['lpn_diag_well_no_curve']='הבארות האלה זקוקות לעקומת הנמכה ולעקומת עומד משאבה. בחרו את שתיהן בתיבת המאפיינים של כל באר:';
$ec_lang['lpn_diag_well_levels']='הבארות האלה זקוקות למפלס הפעלת משאבה מתחת למפלס כיבוי המשאבה, ושניהם בין העומק המזערי לעומק המרבי של המכל. תקנו אותם בתיבת המאפיינים של כל באר:';
$ec_lang['lpn_field_well_pump_on']='משאבה פועלת מתחת ל';
$ec_lang['lpn_field_well_pump_on_tip']='עומק המכל שמתחתיו המשאבה מתחילה לפעול. השאירו את שניהם ריקים כדי שלא תהיה בקרה אוטומטית. הבאר כותבת את זה ואת מפלס כיבוי המשאבה כשתי בקרות על המשאבה, המוצגות בתיבת הספריות תחת בקרות.';
$ec_lang['lpn_field_well_pump_off']='משאבה נעצרת מעל';
$ec_lang['lpn_field_well_pump_off_tip']='עומק המכל שמעליו המשאבה נעצרת. הוא חייב להיות גדול ממפלס ההפעלה, ושניהם חייבים להיות בין העומק המזערי לעומק המרבי של המכל.';
$ec_lang['lpn_field_well_pt_on_tip']='הלחץ המדוד שמתחתיו המשאבה מתחילה לפעול. הוא נשמר כעומד לחץ (מפלס המכל) בבקרת משאבה בתיבת הספריות תחת בקרות.';
$ec_lang['lpn_field_well_pt_off_tip']='הלחץ המדוד שמעליו המשאבה נעצרת. הוא חייב להיות גדול מלחץ ההפעלה.';
$ec_lang['lpn_field_well_pt_empty']='לחץ במכל ריק';
$ec_lang['lpn_field_well_pt_empty_tip']='הלחץ המדוד של מטען האוויר כשהמכל אינו מכיל מים, הלחץ המקדים. השאירו ריק עבור 2 psi מתחת ללחץ ההפעלה.';
$ec_lang['lpn_field_well_pt_volume']='נפח מכל כולל';
$ec_lang['lpn_field_well_pt_volume_tip']='הנפח הכולל של המכל, מים ואוויר יחד. גודל המכל ההתחלתי הוא 20 גלון (2.7 רגל מעוקבת) או 76 ליטר (0.076 מטר מעוקב), גודל נפוץ לבית יחיד. הבאר כותבת את עקומת הנפח של המכל מהנפח הזה, מהלחצים ומחוק Boyle, כשהלחץ האטמוספרי נלקח כ-14.7 psi.';
$ec_lang['lpn_field_well_pt_on_head']='עומד לחץ להפעלת המשאבה';
$ec_lang['lpn_field_well_pt_off_head']='עומד לחץ לכיבוי המשאבה';
$ec_lang['lpn_field_well_pt_head_tip']='לחץ הפעלת המשאבה או כיבויה כעומד מים. זהו מפלס המכל, שמפעיל את בקרות המשאבה.';
$ec_lang['lpn_tank_associated']='משויך לבאר {id}. שנו שם את מאפייני הנפח והבקרה.';
$ec_lang['lpn_diag_demand_pattern_refused']='הצמתים האלה מפנים לתבנית דרישה שאינה קיימת. בחרו תבנית שנמצאת בספרייה, או נקו את התבנית, בתיבת המאפיינים של כל אחד:';
