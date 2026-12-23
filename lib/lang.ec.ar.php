<?php

// All missing text declarations will fall back to English.

$ec_lang['u_depthFrac']='كسر';
$ec_lang['u_depthPercent']='%';
$ec_lang['u_ft2']='ft^2';
$ec_lang['u_ft3ps']='cfs';
$ec_lang['u_ft']='ft';
$ec_lang['u_fth2o']='ft H2O';
$ec_lang['u_ftps']='ft/ث';
$ec_lang['u_gpm']='gpm';
$ec_lang['u_gradePercent']='% ارتفاع/امتداد';
$ec_lang['u_grade']='ارتفاع/امتداد';
$ec_lang['u_in2']='بوصة مربعة';
$ec_lang['u_inh2o']='in H2O';
$ec_lang['u_in']='بوصة';
$ec_lang['u_knpcm2']='kN/cm^2';
$ec_lang['u_knpm2']='kN/m^2';
$ec_lang['u_kpa']='kPa';
$ec_lang['u_lps']='ل/ث';
$ec_lang['u_m2']='م^2';
$ec_lang['u_m3ps']='م^3/ث';
$ec_lang['u_mgd']='MGD';
$ec_lang['u_imgd']='IMGD (إمبراطوري)';
$ec_lang['u_afd']='ac-ft/يوم';
$ec_lang['u_lpm']='ل/د';
$ec_lang['u_cmh']='m^3/h';
$ec_lang['u_cmd']='م^3/يوم';
$ec_lang['u_mh2o']='م ماء';
$ec_lang['u_mld']='ML/يوم';
$ec_lang['u_m']='م';
$ec_lang['u_mm2']='مم^2';
$ec_lang['u_mmh2o']='مم ماء';
$ec_lang['u_mm']='مم';
$ec_lang['u_mps']='م/ث';
$ec_lang['u_npm2']='N/m^2';
$ec_lang['u_pa']='Pa';
$ec_lang['u_psf']='psf';
$ec_lang['u_psi']='psi';
$ec_lang['u_bar']='بار';
$ec_lang['u_kgfcm2']='كجم قوة/سم²';
$ec_lang['u_s']='ث';
$ec_lang['u_hr']='س';
$ec_lang['u_day']='يوم';
$ec_lang['u_lph']='ل/س';
$ec_lang['u_gph']='غال/س';
$ec_lang['u_mmph']='مم/س';
$ec_lang['u_inph']='بوصة/س';
$ec_lang['u_acft']='أكر-قدم';
$ec_lang['u_ft3']='ft^3';
$ec_lang['u_m3']='م^3';
$ec_lang['u_kw']='kW';
$ec_lang['u_mw']='MW';
$ec_lang['u_kwh_yr']='kWh/سنة';
$ec_lang['u_mwh_yr']='MWh/سنة';
$ec_lang['u_hp']='hp';
$ec_lang['u_m2ps']='م^2/ث';
$ec_lang['u_ft2ps']='cfs/ft';

// Page text
// In page order for easiest maintenance.
// Menu and General
$ec_lang['menu_brand']='حاسبات HawsEDC';
$ec_lang['menu_main_hydraulics']='الهيدروليكا';
$ec_lang['menu_help']='مساعدة';
$ec_lang['menu_libre']='برمجيات حرة';
$ec_lang['template_welcome']='اتركوا مخاوفكم عند الباب؛ هنا نتحدث بالمحبة. أنتم لا تدمرون كل شيء. استمتعوا أيضاً بـ<a target="_blank" href="https://hawsedc.com/download.php">أدوات HawsEDC المجانية لـ AutoCAD.</a>';
$ec_lang['template_feedback']='هل يمكنكم اقتراح صياغة أفضل لهذه الصفحة أو أي شيء آخر؟ هل ترغبون في المساعدة أو في تعلّم إنشاء أدوات مثل هذه؟ يرجى التواصل معي.';
$ec_lang['template_printable_title']='عنوان للطباعة';
$ec_lang['template_printable_subtitle']='عنوان فرعي للطباعة';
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
$ec_lang['consent_body']='هل تسمح لنا بحفظ رمز عشوائي في هذا المتصفح لكي لا نحصيك مرة ثانية؟ يُنشأ الرمز في لحظته، ولا يقول شيئاً عنك أو عن جهازك، ولا يسجّل أي شيء تدخله.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_time_run_tip']='حلّ هذه الشبكة عند كل خطوة زمنية هيدروليكية.';
$ec_lang['consent_accept']='الموافقة هذه المرة';
$ec_lang['consent_accept_all']='الموافقة دائماً';
$ec_lang['consent_decline']='رفض دائماً';
$ec_lang['consent_current_granted']='لقد وافقت على هذا. يحتفظ هذا المتصفح برمز عشوائي لكي نتمكن من إحصائه.';
$ec_lang['consent_current_denied']='لقد رفضت هذا. لا نخزّن شيئاً للحد من التسجيل لملف تعريف هذا المتصفح.';
$ec_lang['consent_region_label']='اختيارك بشأن رمز العدّ.';
$ec_lang['consent_settings_link']='إعدادات ملفات تعريف الارتباط';
$ec_lang['privacy_link']='إشعار الخصوصية';
$ec_lang['terms_link']='شروط الاستخدام';
$ec_lang['index_main_title']='حاسبات هندسية مجانية عبر الإنترنت';
$ec_lang['index_meta_desc_plain']='حاسبات هندسة هيدروليكية مجانية للأنابيب والقنوات والسدود والري. تعمل في متصفحك، دون اتصال بالإنترنت، وهي متاحة بـ27 لغة.';
$ec_lang['calc_set_units']='تحديد الوحدات:';
$ec_lang['calc_set_units_tip']='يضبط وحدة كل حقل دفعة واحدة. غير إتلافي: الأرقام التي كتبتها تبقى كما هي تماماً، وكل رقم يُقرأ الآن بالوحدة الجديدة. الرقم 6 يبقى 6، لكنه يعني الآن 6 إنش بدلاً من 6 ملم.';
$ec_lang['calc_units_us']='US';
$ec_lang['calc_units_si']='SI';
$ec_lang['calc_defaults']='استعادة الافتراضي';
$ec_lang['calc_defaults_confirm']='إعادة تعيين الحاسبة إلى القيم الافتراضية؟';
$ec_lang['points_data_note']='(أو نسخ/لصق باستخدام منطقة البيانات)';
$ec_lang['points_data_heading']='بيانات الحاسبة<br />(استخدم نسخ لرؤية الصيغة)';
$ec_lang['points_data_points_heading']='بيانات النقاط<br />(استخدم نسخ لرؤية الصيغة)';
$ec_lang['points_data_copy']='نسخ';
$ec_lang['points_data_paste']='لصق';
$ec_lang['points_data_msg_line']='لم يُلصَق شيء. تعذّرت قراءة السطر {n} على أنه محطة ومنسوب.';
$ec_lang['points_data_msg_none']='لم يُلصَق شيء. لم يُعثر على أي أزواج من المحطة والمنسوب.';
$ec_lang['calc_inputs']='المدخلات';
$ec_lang['calc_results']='النتائج';
$ec_lang['view_hide_line']='إخفاء هذا السطر';
$ec_lang['view_printable']='نسخة قابلة للطباعة (أعد التحميل للاستعادة)';
$ec_lang['ec_name_label']='احفظ هذا الحساب:';
$ec_lang['ec_name_placeholder']='الاسم';
$ec_lang['ec_name_tip']='يحفظ المدخلات في عنوان URL للإشارات المرجعية واسترجاع السجل والمشاركة';
$ec_lang['calc_copy_link']='نسخ الرابط';
$ec_lang['ec_related_calcs']='حاسبات ذات صلة:';
$ec_lang['calc_copy_link_done']='تم النسخ!';
// Darcy-Weisbach. See mphl_ for missing text.
$ec_lang['dw_main_menu']='فاقد الضغط في الأنابيب — داركي-وايسباخ';
$ec_lang['dw_main_title']='حاسبة فاقد الضغط في الأنابيب داركي-وايسباخ المجانية عبر الإنترنت';
$ec_lang['dw_main_desc']='فاقد الضغط في الأنابيب بداركي-وايسباخ عند قطر وخشونة وتدفق معلومة';
$ec_lang['dw_roughness']='e';
$ec_lang['dw_roughness_tip']='ارتفاع الخشونة المطلقة، e، لجدار الأنبوب. قيم نموذجية: الفولاذ (جديد) 0.046 مم، الفولاذ (مستعمل) 0.15 مم، HDPE 0.003 مم، PVC/uPVC 0.0015 مم، الخرسانة 0.3–3 مم.';
$ec_lang['dw_kinematic_viscosity']='<span class="ec-help" title="1×10⁻⁶ m²/s للماء النظيف عند 20°C">اللزوجة الحركية، ν <span class="ec-tip">?</span></span>';
$ec_lang['dw_kinematic_viscosity_short']='اللزوجة الحركية، ν';
$ec_lang['dw_kinematic_viscosity_tip']='1×10⁻⁶ m²/s للماء النظيف عند 20°C';
$ec_lang['dw_reynolds_number']='رقم رينولدز، Re';
$ec_lang['dw_flow_regime']='نظام الجريان';
$ec_lang['dw_regime_laminar']='صفحي';
$ec_lang['dw_regime_transitional']='انتقالي';
$ec_lang['dw_regime_turbulent']='مضطرب';
$ec_lang['dw_friction_factor_method']='طريقة معامل الاحتكاك';
$ec_lang['dw_friction_factor']='معامل الاحتكاك، f';
// Hazen-Williams. See mphl_ for missing text.
$ec_lang['hw_main_menu']='فاقد الضغط في الأنابيب — هيزن-وليامز';
$ec_lang['hw_main_title']='حاسبة فاقد الضغط في الأنابيب هيزن-وليامز المجانية عبر الإنترنت';
$ec_lang['hw_main_desc']='فاقد الضغط في الأنابيب بهيزن-وليامز عند قطر وخشونة وتدفق معلومة';
$ec_lang['hw_hgl_1']='خط المتدرج الهيدروليكي المصبّ';
$ec_lang['hw_hgl_2']='خط المتدرج الهيدروليكي المنبع';
$ec_lang['hw_elev_up']='منسوب المنبع';
$ec_lang['hw_pressure_up']='ضغط المنبع';
$ec_lang['hw_elev_down']='منسوب المصب';
$ec_lang['hw_pressure_down']='ضغط المصب';
$ec_lang['hw_pressure_check']='فحص الضغط';
$ec_lang['hw_pressure_ok_short']='ضغط موجب';
$ec_lang['hw_pressure_neg_short']='ضغط سالب';
$ec_lang['hw_pressure_neg']='ضغط المصب أقل من الصفر. ينخفض خط المتدرج الهيدروليكي عن مستوى الأنبوب، لذا لن يجري الأنبوب ممتلئاً، وقد لا تكون هذه النتيجة صالحة.';
$ec_lang['hw_roughness']='معامل هيزن-وليامز، C';
$ec_lang['hw_note_1']='<dl><dt>لا تُمثِّل هذه الحاسبة مسار الأنبوب (البروفايل) بين الطرفين.</dt><dd>تستخدم فقط منسوبَي المنبع والمصب اللذين تُدخلهما. إذا ارتفع سطح الأرض عن أي من الطرفين في نقطة ما بينهما، فإن الضغط عند تلك النقطة المرتفعة يكون أقل من أي ضغط مذكور هنا. أعد تشغيل الحاسبة لطول القطعة من طرف المنبع حتى تلك النقطة المرتفعة للتحقق منها.</dd><dd>حيثما ينخفض خط المتدرج الهيدروليكي عن مستوى الأنبوب، يكون الماء تحت ضغط سالب. يخرج الهواء من المحلول، ويمكن أن ينهار الأنبوب رقيق الجدار، وقد تتسرب مياه جوفية ملوثة عبر الوصلات. حافظ على أن يبقى الخط تحت ضغط موجب في كل مكان، وفكّر في تركيب صمام هواء عند كل نقطة مرتفعة.</dd><dt>ضغط المنبع هو شرط حدّي (Boundary Condition) تُدخله أنت.</dt><dd>اقرأه من مقياس ضغط، أو من منسوب الماء في خزان (ارتفاع الماء فوق الأنبوب)، أو من منحنى المضخة. تُعطي المضخة ضغطاً أقل كلما ارتفع التدفق، لذا استخدم النقطة على المنحنى التي تطابق التدفق المُدخل أعلاه.</dd><dt>اجمع معاملات الفواقد الموضعية (Minor Losses) بنفسك.</dt><dd>اجمع قيم K لكل صمام وانحناء ووصلة تفرع (Tee) وعداد ومدخل على الخط، وأدخل المجموع. اتبع الرابط عند هذا الحقل للحصول على القيم النموذجية. في خط النقل الرئيسي الطويل تكون هذه الفواقد صغيرة مقارنة بفاقد الاحتكاك، لكن في أنابيب المحطة القصيرة قد تشكل معظم الفاقد.</dd></dl>';
// Manning Irregular
$ec_lang['mi_menu']='قناة غير منتظمة المقطع — مانينغ';
$ec_lang['mi_main_title']='الحاسبة المجانية عبر الإنترنت لقناة مانينغ غير المنتظمة المقطع';
$ec_lang['mi_main_desc']='حاسبة الجريان المنتظم بمعادلة مانينغ في قناة غير منتظمة المقطع';
$ec_lang['mi_waterSurfaceElevation']='منسوب سطح الماء';
$ec_lang['mi_q_617']='<span class="ec-help" title="التدفق المركّب Q، باستخدام معامل خشونة مانينغ المركّب n لكل منطقة وفق معادلة تشاو 6-17، بافتراض تساوي السرعات">Q <span class="ec-tip">؟</span></span>';
$ec_lang['mi_xSecPoints']='نقاط المقطع العرضي';
$ec_lang['mi_groupPoint']='نقطة';
$ec_lang['mi_groupSegment']='قطعة';
$ec_lang['mi_groupRegion']='منطقة';
$ec_lang['mi_station']='مسافة';
$ec_lang['mi_elevation']='منسوب';
$ec_lang['mi_n']='n';
$ec_lang['mi_is_bank']='حد منطقة R<sub>h</sub>، Q (ضفة)';
$ec_lang['mi_tau']='إجهاد القص القاعي τ';
$ec_lang['mi_t']='T';
$ec_lang['mi_pw']='P<sub>w</sub>';
$ec_lang['mi_a']='A';
$ec_lang['mi_rh']='R<sub>h</sub>';
$ec_lang['mi_n617']='n<br />مركّب';
$ec_lang['mi_v617']='v';
$ec_lang['mi_fr617']='Fr';
$ec_lang['mi_hv617']='h<sub>v</sub>';
$ec_lang['mi_q617']='Q';
$ec_lang['mi_notes_1_term']='n المركّب';
$ec_lang['mi_notes_1_def']='تتبع هذه الحاسبة الدليل المرجعي لبرنامج HEC-RAS في حساب معامل الخشونة المركّب n للمنطقة، باستخدام تشاو (Chow) 1959، الصفحة 136، المعادلة 6-17 (وليست 6-18).';


$ec_lang['mi_notes_2_term']='تبطين الصخور';
$ec_lang['mi_notes_2_def']='استخدم حاسبة قناة مانينغ شبه المنحرفة لتصميم تبطين الصخور. هذه الحاسبة أنسب للمقاطع الطبيعية.';
// Manning Pipe Flow
$ec_lang['mpf_main_menu']='جريان في الأنابيب — مانينغ';
$ec_lang['mpf_main_title']='حاسبة جريان الأنابيب بمانينغ المجانية عبر الإنترنت';
$ec_lang['mpf_main_desc']='جريان منتظم في الأنابيب بمعادلة مانينغ عند ميل وعمق معلومَين';
$ec_lang['mpf_pipe_diameter']='قطر الأنبوب، d<sub>0</sub>';
$ec_lang['mpf_manningRoughness']='معامل خشونة مانينغ، n';
$ec_lang['mpf_friction_slope']='<a target="_blank" href="../frictionslope.php">ميل الاحتكاك، S<sub>f</sub></a><span class="ec-help" title="يساوي أحياناً ميل الأنبوب. اتبع الرابط للحصول على شرح (باللغة الإنجليزية فقط)."><span class="ec-tip">?</span></span>';
$ec_lang['mpf_depth_ratio']='نسبة عمق الجريان، y/d<sub>0</sub>';
$ec_lang['mpf_flow']='التدفق، Q';
$ec_lang['mpf_flow_tip']='يُحسب التدفق والعمق بافتراض أنبوب لانهائي الطول. للحصول على هذا التدفق داخل الأنبوب فعلياً، قد يلزم عمق مياه أعلى عند المدخل. راجع الملاحظات أدناه للتفاصيل ومقطع فيديو تعليمي.';
$ec_lang['mpf_velocity']='السرعة، v';
$ec_lang['mpf_velocity_head']='<span class="ec-help" title="طاقة حركية معبَّر عنها كارتفاع لعمود الماء، v²/2g">الرأس الحركي، h<sub>v</sub> <span class="ec-tip">؟</span></span>';
$ec_lang['mpf_flow_area']='مساحة الجريان، A';
$ec_lang['mpf_pipe_area']='مساحة الأنبوب، A<sub>0</sub>';
$ec_lang['mpf_area_ratio']='المساحة النسبية، A/A<sub>0</sub>';
$ec_lang['mpf_wetted_perimeter']='المحيط المبلل، P<sub>w</sub>';
$ec_lang['mpf_hydraulic_radius']='نصف القطر الهيدروليكي، R<sub>h</sub>';
$ec_lang['mpf_top_width']='العرض العلوي، T';
$ec_lang['mpf_froude_number']='رقم فرود، Fr';
$ec_lang['mpf_shear_stress']='متوسط إجهاد القص، τ';
$ec_lang['mpf_full_flow']='الجريان الكامل، Q<sub>0</sub>';
$ec_lang['mpf_full_flow_ratio']='النسبة إلى الجريان الكامل، Q/Q<sub>0</sub>';
$ec_lang['mpf_note_1']='<dl><dt>هذا هو الجريان والعمق داخل أنبوب <em>لانهائي الطول</em>.</dt><dd>قد يتطلب إدخال الجريان إلى الأنبوب منسوب مياه مرتفعاً بشكل كبير. أضف ما لا يقل عن 1.5 ضعف الرأس الحركي للحصول على منسوب المياه، أو <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">راجع درسي القصير مدته دقيقتان</a> لحسابات منسوب مياه الداخل للعبارات القياسية باستخدام <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a>، البرنامج المجاني لتصميم العبّارات من إدارة الطرق السريعة الفيدرالية الأمريكية.</dd>';
$ec_lang['mpf_sewer_ref']='<dl><dt>هل تُصمِّم شبكة صرف صحي؟</dt><dd>راجع <a target="_blank" href="/sewslope.php">جداول الحد الأدنى لانحدار مجاري الصرف الصحي</a> لأنابيب من 4 إلى 96 إنش (100 إلى 2400 مم)، معطاة بوحدات م/م ومم/م والنسبة المئوية، ودراسة <a target="_blank" href="/peakfact.php">معاملات الذروة للتدفقات المنخفضة جداً</a>. كلا المرجعين متاحان باللغة الإنجليزية فقط.</dd></dl>';
$ec_lang['mpf_solver_enter_positive_q']='أدخل قيمة موجبة لـ Q المستهدف.';
$ec_lang['mpf_solver_no_solution']='لا يوجد حل: تتجاوز Q سعة الأنبوب عند y/d0 = 93.8% (Qmax = {qmax} بالوحدات المختارة).';
$ec_lang['mpf_solve_btn']='احسب';
$ec_lang['mpf_solve_for_flow']='للتدفق، Q =';
// Manning Pipe Head Loss. See mpf_ for missing text.
$ec_lang['mphl_main_menu']='فاقد الضغط في الأنابيب — مانينغ';
$ec_lang['mphl_main_title']='حاسبة فاقد الضغط في الأنابيب بمانينغ المجانية عبر الإنترنت';
$ec_lang['mphl_main_desc']='فاقد الضغط بمعادلة مانينغ عند جريان كامل معلوم';
$ec_lang['mphl_pipe_length']='الطول، L';
$ec_lang['mphl_area']='المساحة، A';
$ec_lang['mphl_total_junction_k']='معامل الفاقد الموضعي، k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_short']='معامل الفاقد، k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_tip']='معامل الفواقد الموضعية، km. تحدث هذه الفواقد عند نقاط التقاء الأنابيب، والمداخل، والمخارج، والانحناءات، والصمامات — ويوصف هذا النوع من الفواقد اصطلاحاً بأنه "ثانوي"، وهو وصف مضلل؛ ففي الخط القصير قد تساوي هذه الفواقد فواقد الاحتكاك أو تتجاوزها. القيم النموذجية لمعامل k: مدخل حاد 0.5، كل انحناء بزاوية 45° 0.2–0.3، صمام بوابة (مفتوح بالكامل) 0.1، صمام فراشة 0.2، المخرج (إلى خزان أو إلى الجو) 1.0. اجمع معاملات جميع التجهيزات للحصول على مجموع km. القيمة الافتراضية 2.0 تفترض مدخلاً واحداً، ومخرجاً واحداً، وانحناءين بزاوية 45°.';
$ec_lang['mphl_friction_slope']='ميل الاحتكاك';
$ec_lang['mphl_friction_loss']='فاقد الاحتكاك، h<sub>f</sub>';
$ec_lang['mphl_junction_loss']='الفاقد الموضعي، h<sub>m</sub>';
$ec_lang['mphl_total_loss']='الفاقد الإجمالي، h<sub>L</sub>';
$ec_lang['mphl_egl_1']='خط الطاقة المصبّ';
$ec_lang['mphl_egl_2']='خط الطاقة المنبع';
$ec_lang['mphl_hgl_egl_tip']='قد لا تكون هذه النتيجة صحيحة حيث يرتفع الأنبوب فوق خط المتدرج الهيدروليكي.';
$ec_lang['mphl_note_1']='<dl><dt>لا تُمثِّل هذه الحاسبة مسار الأنبوب (البروفايل) بين الطرفين.</dt><dd>إذا انخفض خط المتدرج الهيدروليكي عن قمة الأنبوب في أي نقطة، فقد لا يكون هذا الحساب صالحاً.</dd><dt>عند وجود مدخل مفتوح (عبّارة)، يجب التحقق من حالات التحكم عند المدخل.</dt><dd>1. لا يمكن أن يكون خط المتدرج الهيدروليكي المنبع أدنى من ارتفاع الجريان الطبيعي المنبع (ولا أدنى من الأنبوب!).</dd><dd>2. منسوب مياه الداخل للعبارة يُمثَّل بشكل أفضل بخط الطاقة المنبع بدلاً من خط المتدرج الهيدروليكي المنبع.</dd><dd>3. انظر <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">درسي القصير مدته دقيقتان</a> لحسابات منسوب مياه الداخل البسيطة للعبارات القياسية باستخدام <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a>، البرنامج المجاني لتصميم العبّارات من إدارة الطرق السريعة الفيدرالية الأمريكية.</dd><dd>4. تحل هذه الصفحة حالة التحكم عند المصب (المخرج) فقط: أنبوب يجري ممتلئاً بالكامل، حيث تُحدِّد ظروف المصب منسوب المياه. يتطلب تصميم العبّارات تحديد ما إذا كان التحكم يحدث عند المدخل أو عند المخرج، لذا استخدم HY-8 كلما احتمل أن يكون أي منهما هو الحاكم.</dd></dl>';
// Manning Trapezoid. See mpf_ for missing text.
$ec_lang['mtc_menu']='قناة شبه منحرفة — مانينغ';
$ec_lang['mtc_main_title']='الحاسبة المجانية عبر الإنترنت للقناة شبه المنحرفة بمعادلة مانينغ';
$ec_lang['mtc_main_desc']='الجريان المنتظم بمعادلة مانينغ في قناة شبه منحرفة عند انحدار وعمق معلومين';
$ec_lang['mtc_bottom_width']='عرض القاع، b';
$ec_lang['mtc_side_slope_1']='الميل الجانبي 1، z<sub>1</sub> (أفقي/رأسي)';
$ec_lang['mtc_side_slope_2']='الميل الجانبي 2، z<sub>2</sub> (أفقي/رأسي)';
$ec_lang['mtc_channel_slope']='انحدار القناة، S';
$ec_lang['mtc_flow_depth']='عمق الجريان، y';
$ec_lang['mtc_bend_angle']='<a target="_blank" href="riprap-bend-angle.png">زاوية الانحناء، β</a><span class="ec-help" title="لتحديد حجم الصخور. اتبع الرابط لعرض المخطط."><span class="ec-tip">؟</span></span>';
$ec_lang['mtc_sgrock']='<span class="ec-help" title="الكثافة النسبية إلى الماء. القيمة النموذجية ≈ 2.65 للصخور المكسّرة.">الكثافة النسبية للصخور، sg <span class="ec-tip">؟</span></span>';
$ec_lang['mtc_d50_in']='حجم الصخور التصميمي، D<sub>50</sub>';
$ec_lang['mtc_n_strickler']='n من حجم الصخور التصميمي (طريقة Strickler)';
// Edited by TGH 2026-09-07
$ec_lang['mtc_n_blodgett']='n من حجم الصخور التصميمي (طريقة Blodgett)';
$ec_lang['mtc_n_bathurst']='n من حجم الصخور التصميمي (طريقة Bathurst)';
$ec_lang['mtc_n_pi']='n من حجم الصخور التصميمي (طريقة P&I، أي Phillips & Ingersoll)';
$ec_lang['mtc_blodgett_v_bathurst']='Blodgett مقابل Bathurst';
$ec_lang['mtc_pi_range_check']='فحص نطاق P&I';
$ec_lang['mtc_pi_ok']='D50 ضمن نطاق P&I';
$ec_lang['mtc_pi_ok_tip']='0.28–0.36 قدم (Phillips & Ingersoll، 1998)';
$ec_lang['mtc_not_applicable']='غ/م';
$ec_lang['mtc_pi_out_of_range']='خارج النطاق';
$ec_lang['mtc_pi_tip']='تجاوز نطاق بيانات 0.28–0.36 قدم الذي اشتُقت منه هذه المعادلة — يُعتمد كفحص تقريبي فقط، وليس كأساس للتصميم';
$ec_lang['mtc_d50_bottom']='<span class="ec-help" title="وفق Isbash (1936) ومقاطعة ماريكوبا (Maricopa County)، أريزونا، الولايات المتحدة.">حجم الصخور الزاوية المطلوب للقاع، D<sub>50</sub> (Isbash وMC) <span class="ec-tip">؟</span></span>';
$ec_lang['mtc_d50_z1']='<span class="ec-help" title="وفق Isbash (1936) ومقاطعة ماريكوبا (Maricopa County)، أريزونا، الولايات المتحدة.">حجم الصخور الزاوية المطلوب للميل الجانبي 1، D<sub>50</sub> (Isbash وMC) <span class="ec-tip">؟</span></span>';
$ec_lang['mtc_d50_z2']='<span class="ec-help" title="وفق Isbash (1936) ومقاطعة ماريكوبا (Maricopa County)، أريزونا، الولايات المتحدة.">حجم الصخور الزاوية المطلوب للميل الجانبي 2، D<sub>50</sub> (Isbash وMC) <span class="ec-tip">؟</span></span>';
// Edited by TGH 2026-09-07
$ec_lang['mtc_d50_mra']='<span class="ec-help" title="وفق Maynord وRuff وAbt (1989). عند المنعطف تُحدَّد أبعاد الصخور بسرعة انحناء تعادل 4/3 من المتوسط، وفق California Division of Highways (1970)؛ أما نسبة Maynord الأصلية 1.5 فتُطبَّق على القنوات الطبيعية.">حجم الصخور الزاوية المطلوب، D<sub>50</sub> (Maynord وRuff وAbt 1989) <span class="ec-tip">؟</span></span>';
$ec_lang['mtc_d50_searcy']='حجم الصخور الزاوية المطلوب، D<sub>50</sub> (Searcy 1967)';
$ec_lang['mtc_vel_ok']='السرعة معقولة بالنسبة إلى افتراضات الجريان المنتظم.';
$ec_lang['mtc_vel_low']='السرعة منخفضة؛ خطر الترسّب.';
$ec_lang['mtc_vel_high']='السرعة مرتفعة وقد لا تكون واقعية؛ تحقق من تآكل تبطين القناة، والعمق الإضافي عند الانحناءات، وفقد الطاقة عند التوسعات أو العوائق.';
$ec_lang['mtc_iteration_tip']='اختر خيار خشونة (يُوصى بـ B/B أي Blodgett–Bathurst) وخيار حجم صخور (يُوصى بطريقة Isbash) للتكرار التلقائي نحو حجم صخور موحّد يحقق التدفق المستهدف. راجع الملاحظات أدناه للاطلاع على الطريقة الكاملة. لتخطي التكرار، أدخل قيمة الخشونة الخاصة بك (اتبع الرابط للإرشاد) وتجاهل حجم الصخور.';
$ec_lang['mtc_note_1']='<dl><dt>التكرار التلقائي لتصميم حجم الصخور والخشونة</dt><dd>اختر خيار خشونة (يُوصى بـ B/B أي Blodgett–Bathurst) وخيار حجم صخر تصميمي (يُوصى بـ Isbash). اضبط العمق ومعامل أمان حجم الصخر للوصول إلى تدفقك المستهدف بحجم صخر موحّد. في كل مرة تغيّر فيها مُدخلاً، تكرر الآلة الحاسبة هذه الخطوات: 1. تُحسب الخشونة من حجم الصخر التصميمي. 2. تُنسخ قيمة الخشونة من الطريقة التي اخترتها إلى مُدخل الخشونة. 3. يُحسب تدفق القناة وحجم الصخر المطلوب. 4. يُعدَّل حجم الصخر التصميمي. 5. تتكرر الخطوات حتى يصبح الخطأ في حجم الصخر التصميمي صغيراً جداً.</dd><dt>الآلة الحاسبة الأساسية (بلا تكرار)</dt><dd>أدخل قيمة الخشونة التي تريدها. تجاهل منطقة إدخال حجم الصخر التصميمي.</dd></dl>';
$ec_lang['mtc_note_2_term']='فحص السرعة';
$ec_lang['mtc_note_2_def']='السرعة العالية تعني وجود هبوط كبير في المنسوب أدى إلى طاقة نوعية مرتفعة بهذا القدر. يمكن أن تُفقد هذه الطاقة بسرعة عند التوسعات أو الانحناءات أو العوائق. تحقق من أن ذلك معقول لموقع المشروع.';
$ec_lang['mtc_solver_no_solution']='لم يتم العثور على حل للتدفق Q المعطى بهذه المدخلات الخاصة بالقناة.';
// Weir Flow Simple
$ec_lang['ws_main_menu']='جريان العتبة — البسيطة';
$ec_lang['ws_main_title']='حاسبة جريان العتبة عريضة العرف البسيطة المجانية عبر الإنترنت';
$ec_lang['ws_main_desc']='حاسبة جريان العتبة عريضة العرف البسيطة';
$ec_lang['ws_weirLength']='طول العتبة، L';
$ec_lang['ws_headWaterHeight']='<span class="ec-help" title="طاقة لكل وحدة وزن من الماء — ارتفاع لعمود الماء، وليس ضغطاً">الرأس، h <span class="ec-tip">؟</span></span>';
$ec_lang['ws_weirCoefficient']='معامل العتبة، C<sub>w</sub>';
$ec_lang['ws_notes_heading']='ملاحظات';
$ec_lang['ws_notes_we_term']='معادلة العتبة';
// Weir Flow Irregular. See ws_ for missing text.
$ec_lang['wi_menu']='جريان العتبة — غير المنتظمة';
$ec_lang['wi_main_title']='حاسبة جريان العتبة غير المنتظمة، المجزأة ومتغيرة العمق، المجانية عبر الإنترنت';
$ec_lang['wi_main_desc']='حاسبة جريان العتبة غير المنتظمة';
$ec_lang['wi_weirPoints']='نقاط العتبة';
$ec_lang['wi_pondingHeight']='ارتفاع التجميع';
$ec_lang['wi_incrementalFlow']='التدفق التدريجي';
$ec_lang['wi_cumulativeFlow']='التدفق التراكمي';
$ec_lang['wi_notes_we_def']='q = إذا (الطول = 0) إذن 0؛ وإلا إذا (الميل=0) إذن cw*length*d<sub>0</sub><sup>1.5</sup>؛ وإلا cw/(2.5*slope) * (d<sub>0</sub><sup>2.5</sup> - d<sub>1</sub><sup>2.5</sup>) حيث d<sub>1</sub> وd<sub>0</sub> دائماً موجبتان أو صفر';
// Orifice Flow
$ec_lang['or_main_menu']='جريان الفتحة';
$ec_lang['or_main_title']='حاسبة جريان الفتحة المجانية عبر الإنترنت';
$ec_lang['or_main_desc']='جريان الفتحة — حر أو مغمور';
$ec_lang['or_shape_circular']='دائري';
$ec_lang['or_shape_rectangular']='مستطيل';
$ec_lang['or_diameter']='<span class="ec-help" title="القطر للفتحة الدائرية؛ الارتفاع للفتحة المستطيلة">القطر أو الارتفاع، D <span class="ec-tip">?</span></span>';
$ec_lang['or_width']='<span class="ec-help" title="للفتحات المستطيلة فقط">العرض، W <span class="ec-tip">?</span></span>';
$ec_lang['or_invert']='<span class="ec-help" title="أسفل الفتحة">منسوب القاع <span class="ec-tip">?</span></span>';
$ec_lang['or_hwe']='منسوب المياه العلوية';
$ec_lang['or_twe']='منسوب المياه السفلية';
$ec_lang['or_cd']='معامل التصريف، C<sub>d</sub>';
$ec_lang['or_centroid_elev']='منسوب المركز الهندسي';
$ec_lang['or_head']='<span class="ec-help" title="طاقة لكل وحدة وزن من الماء — ارتفاع لعمود الماء، وليس ضغطاً">الرأس الفعّال، h <span class="ec-tip">؟</span></span>';
$ec_lang['or_area']='مساحة الفتحة، A';
$ec_lang['or_regime']='فحص نظام الفتحة';
$ec_lang['or_regime_valid']='تصريف حر';
$ec_lang['or_regime_submerged']='فتحة مغمورة';
$ec_lang['or_regime_submerged_tip']='TWE فوق المركز الهندسي — نظام الفتحة لا يزال صالحاً';
$ec_lang['or_regime_warn']='خارج نظام الفتحة';
$ec_lang['or_regime_warn_tip']='المياه العلوية أدنى من تاج الفتحة';
$ec_lang['or_regime_twe_above_hwe']='تحقق من المدخلات';
$ec_lang['or_regime_twe_above_hwe_tip']='المياه السفلية (TWE) فوق المياه العلوية (HWE)';
$ec_lang['or_notes_1_term']='معادلة الفتحة';
$ec_lang['or_notes_1_def']='Q = C<sub>d</sub> × A × √(2gh). للتصريف الحر: h = HWE − المركز الهندسي. للجريان المغمور (TWE فوق قاع الفتحة): h = HWE − TWE.';
$ec_lang['or_notes_2_term']='نظام الفتحة';
$ec_lang['or_notes_2_def']='تُطبَّق معادلات جريان الفتحة عندما يكون منسوب المياه العلوية فوق تاج (قمة) الفتحة. عندما تكون المياه العلوية أدنى من التاج، استخدم معادلة عتبة بدلاً من ذلك.';
$ec_lang['or_notes_3_term']='معامل التصريف';
$ec_lang['or_notes_3_def']='يتراوح C<sub>d</sub> من حوالي 0.60 إلى 0.65 للفتحات ذات الحافة الحادة. تستخدم المداخل المستديرة أو المعكوسة قيماً مختلفة. انظر <a target="_blank" href="https://www.engineeringtoolbox.com/orifice-nozzle-venturi-d_590.html">Engineering Toolbox</a> أو دليل مرجعية هيدروليكا HEC-RAS للإرشاد.';
$ec_lang['or_notes_4_term']='الغمر';
$ec_lang['or_notes_4_def']='عندما يكون TWE فوق قاع الفتحة، تُطبّق الحاسبة تلقائياً معادلة الفتحة المغمورة باستخدام h = HWE − TWE. عندما يكون TWE عند قاع الفتحة أو أدنى منه، يُفترض التصريف الحر وh = HWE − المركز الهندسي.';
// Micro-Hydro Power
$ec_lang['mhp_main_menu']='الطاقة الكهرومائية الصغيرة';
$ec_lang['mhp_main_title']='حاسبة الطاقة الكهرومائية الصغيرة المجانية عبر الإنترنت';
$ec_lang['mhp_main_desc']='حاسبة إنتاج الطاقة الكهرومائية الصغيرة بنظام مجرى النهر';
$ec_lang['mhp_gross_head']='الارتفاع الإجمالي، H<sub>gross</sub>';
$ec_lang['mhp_diameter']='<span class="ec-help" title="قطر أنبوب الضغط (أنبوب التغذية)">قطر أنبوب الضغط، D <span class="ec-tip">?</span></span>';
$ec_lang['mhp_efficiency']='كفاءة المحطة، η (0–1)';
$ec_lang['mhp_vel_check']='فحص السرعة';
$ec_lang['mhp_hl_check']='فحص فقد الضغط';
$ec_lang['mhp_hnet']='الارتفاع الصافي، H<sub>net</sub>';
$ec_lang['mhp_power']='القدرة المنتجة، P';
$ec_lang['mhp_annual_kwh']='P كطاقة سنوية';
$ec_lang['mhp_vel_low']='السرعة منخفضة؛ خطر الترسيب واحتباس الهواء.';
$ec_lang['mhp_vel_high']='السرعة مرتفعة؛ تحقق من فقد الانتقال، والطاقة المتاحة، والمطرقة المائية.';
$ec_lang['mhp_vel_ok_short']='جيد';
$ec_lang['mhp_vel_high_short']='مرتفع';
$ec_lang['mhp_vel_low_short']='منخفض';
$ec_lang['mhp_vel_ok_tip']='السرعة ضمن النطاق الفعّال لتصميم أنبوب الضغط.';
$ec_lang['mhp_hl_ok_tip']='فقدان الضغط أقل من 10% من العلو الإجمالي. حجم هذا الأنبوب اقتصادي.';
$ec_lang['mhp_hl_warn_tip']='فقدان الضغط أكثر من 10% من العلو الإجمالي. ضع في اعتبارك أنبوباً أكبر.';
$ec_lang['mhp_hl_bad_tip']='فقدان الضغط أكثر من 20% من العلو الإجمالي. غيّر حجم الأنبوب.';
$ec_lang['mhp_notes_1_term']='فقد الضغط';
$ec_lang['mhp_notes_1_def']='إجمالي فقد أنبوب الضغط h<sub>L</sub> = h<sub>f</sub> + h<sub>m</sub>، حيث h<sub>f</sub> = f(L/D)(v²/2g) هو فقد الاحتكاك وفق داركي-وايسباخ، وh<sub>m</sub> = k<sub>m</sub>·v²/2g يشمل المدخل والانحناءات والصمامات. الارتفاع الصافي H<sub>net</sub> = H<sub>gross</sub> − h<sub>L</sub>.';
$ec_lang['mhp_notes_2_term']='السرعة';
$ec_lang['mhp_notes_2_def']='تحقق من أن السرعة معقولة بالنسبة للانخفاض المتاح وتكلفة الأنبوب. السرعة المنخفضة جداً قد تدل على مبالغة في حجم الأنبوب؛ والسرعة المرتفعة جداً قد تزيد فقد الاحتكاك وخطر المطرقة المائية.';
$ec_lang['mhp_notes_3_term']='هدف فقد الضغط';
$ec_lang['mhp_notes_3_def']='تُعدّ فواقد أنبوب الضغط (أنبوب التغذية) التي تقل عن 10% من العلو الإجمالي اقتصادية بوجه عام. غالباً ما يقع التوازن الأمثل بين تكلفة الأنبوب والقدرة المفقودة عند 4–6% حين يكون سعر الكهرباء في الطرف الأعلى.';
$ec_lang['mhp_notes_6_term']='الكفاءة';
$ec_lang['mhp_notes_6_def']='تتراوح كفاءة المحطة النموذجية η من 0.70 إلى 0.85 لتوربينات Pelton والتوربينات العرضية الشائعة في محطات الطاقة المائية الصغيرة. استخدم 0.75 كتقدير أولي متحفظ.';
$ec_lang['mhp_notes_7_term']='الطاقة السنوية';
$ec_lang['mhp_notes_7_def']='تفترض الطاقة السنوية تشغيلاً متواصلاً بالتدفق الكامل (8760 ساعة/سنة). الإنتاج الفعلي سيكون أقل بسبب التباين الموسمي في التدفق وتوقف الصيانة ومعامل الحمل.';

// Orifice Drain Time
$ec_lang['odt_main_menu']='وقت تصريف البركة والخزان';
$ec_lang['odt_main_title']='حاسبة وقت تصريف البركة أو الحوض أو الخزان مجانًا عبر الإنترنت (بفتحة)';
$ec_lang['odt_main_desc']='وقت تصريف البركة أو الحوض أو الخزان — مخرج بفتحة، طريقة الحجم المخروطي';
$ec_lang['odt_h1_elev']='منسوب سطح الماء الابتدائي';
$ec_lang['odt_a1']='المساحة الابتدائية، A<sub>1</sub>';
$ec_lang['odt_h2_elev']='منسوب سطح الماء النهائي';
$ec_lang['odt_a0']='المساحة عند منسوب الفتحة، A<sub>0</sub>';
$ec_lang['odt_a_ending']='<span class="ec-help" title="مُستوفاة من النموذج المخروطي عند المنسوب النهائي">المساحة النهائية، A<sub>2</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_h2_check']='فحص المنسوب النهائي';
$ec_lang['odt_h2_ok']='المنسوب النهائي فوق قمة الفتحة';
$ec_lang['odt_h2_warn']='المنسوب النهائي عند قمة الفتحة أو أدناه';
$ec_lang['odt_h2_warn_tip']='قمة الفتحة = المركز الهندسي + D/2';
$ec_lang['odt_d']='<span class="ec-help" title="القطر (دائري) أو الارتفاع (مستطيل)">فتحة D <span class="ec-tip">?</span></span>';
$ec_lang['odt_w']='<span class="ec-help" title="للفتحات المستطيلة فقط">عرض الفتحة، W <span class="ec-tip">?</span></span>';
$ec_lang['odt_t_sec']='وقت التصريف (ثوانٍ)';
$ec_lang['odt_t_min']='وقت التصريف (دقائق)';
$ec_lang['odt_t_hr']='وقت التصريف (ساعات)';
$ec_lang['odt_t_day']='وقت التصريف (أيام)';
$ec_lang['odt_notes_1_term']='الصيغة';
$ec_lang['odt_notes_1_def']='t = √H<sub>1</sub> / (C<sub>d</sub> A<sub>or</sub> √(2g)) × (2A<sub>x</sub>/5 + 8√(A<sub>x</sub>A<sub>0</sub>)/15 + 16A<sub>0</sub>/15) يعطي وقت التصريف من الرأس H إلى الفتحة. وقت التصريف = t(H<sub>1</sub>,A<sub>1</sub>,A<sub>0</sub>) − t(H<sub>2</sub>,A<sub>2</sub>,A<sub>0</sub>)، حيث H<sub>1</sub> = المنسوب الابتدائي − منسوب الفتحة، H<sub>2</sub> = المنسوب النهائي − منسوب الفتحة.';
$ec_lang['odt_notes_2_term']='الطريقة';
$ec_lang['odt_notes_2_def']='تُنمذج طريقة الحجم المخروطي البركة أو الحوض كمقطع مخروطي بين المساحة الابتدائية A<sub>1</sub> عند منسوب المياه الابتدائي والمساحة A<sub>0</sub> عند منسوب المركز الهندسي للفتحة. يُحسب A<sub>2</sub>، مساحة البركة عند المنسوب النهائي، بالاستيفاء من A<sub>1</sub> وA<sub>0</sub> باستخدام نموذج المقطع المخروطي. وقت التصريف من المنسوب الابتدائي إلى النهائي يساوي إجمالي وقت التصريف من H<sub>1</sub> إلى الفتحة ناقص وقت التصريف المتبقي من H<sub>2</sub> إلى الفتحة.';
$ec_lang['odt_h1']='<span class="ec-help" title="منسوب سطح الماء الابتدائي ناقص منسوب المركز الهندسي للفتحة">الرأس الابتدائي، H<sub>1</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_q_max']='الحد الأقصى للتدفق، Q<sub>max</sub>';
$ec_lang['odt_vol']='الحجم المُصرَّف';
$ec_lang['odt_sketch_start']='البداية';
$ec_lang['odt_sketch_end']='النهاية';
// Contact us.

// Irrigation
// Drip / Sprinkler Application Rate
$ec_lang['ip_se']='تباعد القطارات، S<sub>e</sub>';
$ec_lang['ip_sl']='تباعد الخطوط الجانبية، S<sub>l</sub>';
$ec_lang['ip_n_e']='عدد القطارات في الخط الجانبي، n<sub>e</sub>';
$ec_lang['ip_n_l']='عدد الخطوط الجانبية في المنطقة، n<sub>l</sub>';
$ec_lang['ip_d']='عمق التطبيق المستهدف، d';
$ec_lang['ip_a_e']='المساحة لكل قطارة، A<sub>e</sub>';
$ec_lang['ip_pr']='معدل التطبيق، PR';
$ec_lang['ip_q_lat']='التدفق لكل خط جانبي، Q<sub>lat</sub>';
$ec_lang['ip_q_sys']='تدفق المنطقة، Q<sub>zone</sub>';
$ec_lang['ip_t_run']='وقت التشغيل (ساعات)';
// Canal Seepage / Conveyance Efficiency. Prefix cs_.
$ec_lang['cs_main_menu']='تسرب القنوات';
$ec_lang['cs_main_title']='حاسبة فقد تسرب القنوات وكفاءة النقل المجانية عبر الإنترنت';
$ec_lang['cs_main_desc']='فقد تسرب القناة وكفاءة النقل — طريقة التدفق الوارد والصادر';
$ec_lang['cs_Q_in']='التدفق الوارد، Q<sub>in</sub>';
$ec_lang['cs_Q_out']='التدفق الصادر، Q<sub>out</sub>';
$ec_lang['cs_L']='طول القطاع، L';
$ec_lang['cs_Q_loss']='معدل فقد التسرب، Q<sub>loss</sub>';
$ec_lang['cs_loss_check']='فحص القياس';
$ec_lang['cs_pct_loss']='الكسر المفقود';
$ec_lang['cs_Ec']='كفاءة النقل، E<sub>c</sub>';
$ec_lang['cs_Ec_check']='تقييم الكفاءة';
$ec_lang['cs_Vol_day']='الحجم اليومي المفقود';
$ec_lang['cs_Vol_year']='الحجم السنوي المفقود';
$ec_lang['cs_Q_loss_per_L']='الفقد لكل وحدة طول، Q<sub>loss</sub>/L';
$ec_lang['cs_water_value']='قيمة المياه';
$ec_lang['cs_lining_cost']='تكلفة التبطين';
$ec_lang['cs_Ec_target']='<span class="ec-help" title="كفاءة النقل المستهدفة بعد التبطين؛ كسر بين 0 و1">هدف التبطين، E<sub>c,target</sub> <span class="ec-tip">؟</span></span>';
$ec_lang['cs_lining_area']='مساحة التبطين، L × P<sub>w</sub>';
$ec_lang['cs_annual_value_lost']='القيمة السنوية المفقودة';
$ec_lang['cs_annual_value_recovered']='القيمة السنوية المستردة';
$ec_lang['cs_lining_total_cost']='إجمالي تكلفة التبطين';
$ec_lang['cs_payback_years']='<span class="ec-help" title="الاسترداد البسيط = إجمالي تكلفة التبطين ÷ القيمة السنوية المستردة">فترة الاسترداد <span class="ec-tip">؟</span></span>';
$ec_lang['cs_loss_positive']='Q<sub>in</sub> > Q<sub>out</sub> — تسرب مكتشف';
$ec_lang['cs_loss_zero']='Q<sub>in</sub> = Q<sub>out</sub> — لا فقد قابل للقياس';
$ec_lang['cs_loss_negative']='Q<sub>out</sub> > Q<sub>in</sub> — تحقق من القياسات';
$ec_lang['cs_Ec_good']='جيد — E<sub>c</sub> ≥ 80%';
$ec_lang['cs_Ec_fair']='مقبول — E<sub>c</sub> 60–80%';
$ec_lang['cs_Ec_poor']='ضعيف — E<sub>c</sub> < 60%';
$ec_lang['cs_notes_1_def']='يُقدِّر أسلوب التدفق الوارد والصادر التسرب بقياس التدفق عند رأس قطاع القناة وذيله: Q<sub>loss</sub> = Q<sub>in</sub> − Q<sub>out</sub>. كفاءة النقل E<sub>c</sub> = Q<sub>out</sub> / Q<sub>in</sub>. يفترض الحجم السنوي تشغيلاً مستمراً بالتدفق الكامل؛ والفقد الفعلي أقل في القنوات الموسمية أو ذات التدفق الجزئي.';
$ec_lang['cs_notes_2_term']='تقييمات الكفاءة';
$ec_lang['cs_notes_2_def']='القنوات الترابية غير المبطنة النموذجية: E<sub>c</sub> = 60–80%. القنوات الترابية جيدة الصيانة: 75–85%. القنوات المبطنة بالخرسانة: 90–98%. غالباً ما يبرر فقد التسرب الذي يتجاوز 30% من التدفق الوارد استثمار التبطين. (USBR، FAO)';
$ec_lang['cs_notes_3_term']='استرداد تكلفة التبطين';
$ec_lang['cs_notes_3_def']='أدخل قيمة المياه وتكلفة التبطين بأي عملة متسقة. مساحة التبطين = طول القطاع × المحيط المبلل — وهو المحيط المبلل لمقطع القناة العرضي عند عمق الجريان المقاس (عرض القاع مضافاً إليه الجانبان المبللان). تفترض القيمة السنوية المستردة أن القناة المبطنة تحقق E<sub>c</sub> المستهدفة باستمرار. سيكون الاسترداد الفعلي أطول للقنوات الموسمية أو إذا لم يبلغ التبطين الكفاءة المستهدفة.';
$ec_lang['cs_notes_4_def']='USBR <em>Water Measurement Manual</em>، الطبعة الثالثة (2001). FAO Irrigation and Drainage Paper 57 (1999).';
// About
$ec_lang['about_main_menu']='حول';
$ec_lang['install_main_menu']='تثبيت';
$ec_lang['install_main_title']='تثبيت EngCalcs';
$ec_lang['install_main_desc']='أضفه إلى جهازك للاستخدام دون اتصال';
$ec_lang['install_intro']='‏EngCalcs هو تطبيق ويب تقدمي (PWA). بعد تثبيته، تعمل جميع الحاسبات دون اتصال بالإنترنت بشكل كامل — لا حاجة لأي اتصال بالشبكة.';
$ec_lang['install_android_heading']='أندرويد (Chrome)';
$ec_lang['install_android_steps_html']='<li>افتح أي صفحة حاسبة في متصفح Chrome.</li><li>اضغط على زر <strong>⬇ تثبيت</strong> في شريط التنقل العلوي، أو اضغط على قائمة المتصفح (⋮) واختر <strong>إضافة إلى الشاشة الرئيسية</strong>.</li><li>اضغط على <strong>تثبيت</strong> في الرسالة التي تظهر.</li><li>يظهر EngCalcs على شاشتك الرئيسية ويعمل دون اتصال بالإنترنت.</li>';
$ec_lang['install_now_btn']='⬇ تثبيت الآن';
$ec_lang['install_prompt_unavailable']='رسالة التثبيت غير متاحة — استخدم قائمة المتصفح بدلاً من ذلك.';
$ec_lang['install_ios_heading']='آيفون (Safari)';
$ec_lang['install_ios_steps_html']='<li>افتح أي صفحة حاسبة في متصفح Safari.</li><li>اضغط على زر <strong>المشاركة</strong> (المربع الذي يحتوي على سهم يشير لأعلى).</li><li>مرّر لأسفل واضغط على <strong>إضافة إلى الشاشة الرئيسية</strong>.</li><li>اضغط على <strong>إضافة</strong>. يظهر EngCalcs على شاشتك الرئيسية.</li>';
$ec_lang['install_ios_note']='على أجهزة آيفون، يتم التثبيت دائماً عبر قائمة المشاركة — لا توجد رسالة تثبيت تلقائية.';
$ec_lang['install_desktop_heading']='سطح المكتب (Chrome / Edge)';
// Edited by TGH 2026-09-07
$ec_lang['install_desktop_steps_html']='<li>افتح أي صفحة حاسبة.</li><li>انقر على <strong>أيقونة التثبيت</strong> (⊕ أو أيقونة الحاسوب) في شريط عنوان المتصفح، أو افتح قائمة المتصفح واختر <strong>تثبيت EngCalcs…</strong></li><li>انقر على <strong>تثبيت</strong>. يفتح EngCalcs في نافذة تطبيق مستقلة.</li>';
$ec_lang['install_firefox_heading']='فَيَرفُكس ومتصفحات أخرى';
$ec_lang['install_firefox_body']='إذا لم يعرض المتصفح خيار تثبيت، فاستخدم الحاسبات في المتصفح كالمعتاد. بعد الزيارة الأولى تُخزَّن الصفحات تلقائياً للاستخدام دون اتصال. Firefox على سطح المكتب هو الحالة الشائعة.';
$ec_lang['install_cached_heading']='ما الذي يتم حفظه';
$ec_lang['install_cached_body']='في المرة الأولى التي تثبّت فيها EngCalcs، يتم حفظ جميع صفحات الحاسبات وملفاتها المساعدة (البرمجيات النصية وأنماط التنسيق) تلقائياً على جهازك. بعد ذلك، يعمل كل شيء دون الحاجة لاتصال بالإنترنت. يتم تذكّر اختيارك للغة من آخر زيارة لك وأنت متصل بالإنترنت.';
$ec_lang['contact_main_menu']='تواصل';
$ec_lang['about_main_title']='حول حاسبات HawsEDC الهندسية';
$ec_lang['about_main_desc']='الرسالة، والبرمجيات الحرة، والمساهمة';
// Edited by TGH 2026-09-07
$ec_lang['about_body_html']='<h3>الرسالة</h3><p>تُقدَّم حاسبات HawsEDC الهندسية مجاناً عبر الإنترنت منذ عام 2010. وُجدت لخدمة المهندسين والعاملين الميدانيين حول العالم — ولا سيما أولئك الذين يعملون في المناطق الشحيحة المياه أو المحدودة الموارد أو المحرومة. هذه الأدوات جزء من رسالة إنسانية أشمل: إخبار كل إنسان بأكثر الطرق عملية وفاعلية <a target="_blank" href="https://tomsthird.blogspot.com/2026/10/why-engineering-calculator-needs-to.html">أنه محبوب وعزيز إلى الأبد، وأنه لا يخشى شيئاً، وأنه لن يدمّر كل شيء</a>.</p><p>الحاسبات هي الوسيلة، والهدف عالم خالٍ من المعاناة.</p><h3>ترخيص البرمجيات الحرة ومفتوحة المصدر</h3><p>يُصدَر الكود بالكامل تحت <a target="_blank" href="https://www.gnu.org/licenses/gpl-3.0.html">رخصة GNU العامة الشاملة الإصدار 3.0 أو أحدث</a> — حرة كما هي الحرية. يمكنك استخدام الكود ودراسته وتعديله وإعادة توزيعه وفق الشروط ذاتها.</p><p>يُقدَّم الموقع الذي يخدمه مجاناً اليوم ومنذ عام 2010؛ وإن تعذّر ذلك يوماً، فالبرنامج يظل ملكك لتشغّله.</p><p>حقوق النشر © 2009–2026 Thomas Gail Haws.</p><h3>الكود المصدري</h3><p>الكود المصدري الكامل متاح للعموم على GitHub:</p><p><a target="_blank" href="https://github.com/hawstom/engcalcs">github.com/hawstom/engcalcs</a></p><p>يمكنك تصفح الكود وتسجيل المشكلات أو تفريع المستودع هناك.</p><h3>المساهمة</h3><p>كل مساعدة مرحَّب بها. <a href="contact.php">تواصل مع Tom Haws</a>.</p><ul><li><strong>الترجمة:</strong> اقترح صياغة أفضل. حسِّن لغة أو أضف لغة جديدة.</li><li><strong>تقارير الأخطاء:</strong> استخدم نموذج الملاحظات في أي صفحة حاسبة، أو سجّل مشكلة على GitHub.</li><li><strong>حاسبات جديدة:</strong> أفكار لأدوات هندسة هيدروليكية تخدم العاملين الميدانيين وممارسي الري مرحَّب بها بشكل خاص.</li><li><strong>الاستضافة:</strong> إن كنت تستطيع استضافة نسخة مطابقة من هذه الحاسبات لمنطقة ذات اتصال محدود، يُرجى التواصل معي.</li></ul><h3>الاستخدام دون اتصال</h3><p>افتح أي حاسبة مرة واحدة أثناء اتصالك بالإنترنت وستواصل جميعها العمل حين لا تكون متصلاً: يخزّن متصفحك المجموعة كلها أثناء تصفحك. الآلية هي <strong>تطبيق ويب تقدمي (PWA)</strong>. بعد ذلك تعمل جميع الحاسبات دون اتصال — لا حاجة للإنترنت.</p><p>على Android أو iOS، استخدم خيار "إضافة إلى الشاشة الرئيسية" في متصفحك لتثبيت EngCalcs كتطبيق على جهازك. على سطح المكتب، ابحث عن أيقونة التثبيت في شريط عنوان متصفحك.</p><p>يمكنك أيضاً حفظ أي حاسبة منفردة باستخدام قائمة "حفظ باسم…" في متصفحك للاستخدام غير المتصل لمرة واحدة.</p><h3>التواصل</h3><p>Tom Haws، مهندس هيدروليكي ومؤسس هذه الحاسبات.<br />استخدم نموذج الملاحظات في أي صفحة حاسبة، أو تصفح الكود المصدري على <a target="_blank" href="https://github.com/hawstom/engcalcs">GitHub</a>.</p>';
$ec_lang['contactSendMessage']='أرسل رسالة إلى Tom Haws';
$ec_lang['contactYourName']='اسمك:';
$ec_lang['contactYourEmail']='عنوان بريدك الإلكتروني:';
$ec_lang['contactSubject']='الموضوع:';
$ec_lang['contact_message']='الرسالة:';
$ec_lang['contactSpamPrefix']='خمسة زائد واحد يساوي';
$ec_lang['contactSpamPostfix']='(يرجى كتابتها بالحروف. 1=one 2=two 3=three 4=four 5=five 6=six 7=seven +=plus 5+1=6)';
$ec_lang['contactSubmitButton']='إرسال الرسالة';
$ec_lang['contact_success']='شكراً لك على تخصيص الوقت للكتابة.';
// Rock Chute Design (Robinson, Rice & Kadavy 1998). Prefix rc_.
$ec_lang['rc_main_menu']='تصميم المزلق الصخري (Robinson)';
$ec_lang['rc_main_title']='حاسبة تصميم المزلق الصخري المجانية عبر الإنترنت — Robinson (1998)';
$ec_lang['rc_main_desc']='تحديد حجم الحجارة في المزلق الصخري — Robinson, Rice & Kadavy (1998)';
$ec_lang['rc_S0']='انحدار قاع المزلق، S<sub>0</sub>';
$ec_lang['rc_qt']='<span class="ec-help" title="التدفق لكل وحدة عرض عند مدخل المزلق. لقناة بعرض قاع B وتدفق إجمالي Q، استخدم q_t = Q / B.">التصريف الوحدوي الإجمالي، q<sub>t</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_np']='مسامية الحجارة، n<sub>p</sub>';
$ec_lang['rc_sg']='<span class="ec-help" title="الكثافة النسبية إلى الماء. القيمة النموذجية للجرانيت أو البازلت المكسور ≈ 2.65. نطاق Robinson الصحيح: 2.54 إلى 2.82.">الكثافة النسبية للصخر، sg <span class="ec-tip">؟</span></span>';
$ec_lang['rc_SD']='<span class="ec-help" title="الانحراف المعياري للتدرج. الصخر المنتظم ≈ 1.25. نطاق Robinson الصحيح: 1.15 إلى 1.47.">انحراف التدرج SD = D<sub>84.1</sub>/D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_yn']='<span class="ec-help" title="التجمّع (Hp > yn) مرغوب لأنه يقلل التآكل في أعلى المجرى. (USDA)">العمق الطبيعي في قناة المدخل، y<sub>n</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_D50']='<span class="ec-help" title="المعادلة 1 (S0 < 0.10) أو المعادلة 2 (0.10-0.40). الصحيح: D50 من 15 إلى 278 مم، S0 من 0.02 إلى 0.40. خارج النطاق: قيم خارج المعايرة.">حجم الصخر الوسيط المطلوب، D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_eq_used']='المعادلة المطبّقة';
$ec_lang['rc_sg_check']='فحص الكثافة النسبية';
$ec_lang['rc_SD_check']='فحص انحراف التدرج SD';
$ec_lang['rc_sg_ok']   ='sg ضمن النطاق الصحيح';
$ec_lang['rc_sg_ok_tip']='2.54–2.82 (Robinson)';
$ec_lang['rc_sg_low']  ='sg أقل من نطاق Robinson';
$ec_lang['rc_sg_high'] ='sg أعلى من نطاق Robinson';
$ec_lang['rc_sg_high_tip']='النطاق الصحيح: 2.54–2.82';
$ec_lang['rc_SD_ok']   ='SD ضمن النطاق الصحيح';
$ec_lang['rc_SD_ok_tip']='1.15–1.47 (Robinson)';
$ec_lang['rc_SD_low']  ='SD أقل من نطاق Robinson';
$ec_lang['rc_SD_high'] ='SD أعلى من نطاق Robinson';
$ec_lang['rc_SD_high_tip']='النطاق الصحيح: 1.15–1.47';
$ec_lang['rc_layer']='سماكة طبقة الحجارة (2 × D<sub>50</sub>)';
$ec_lang['rc_crest_radius']='نصف قطر منحنى التاج العلوي (40 × D<sub>50</sub>)';
$ec_lang['rc_crest_length']='طول قوس منحنى التاج العلوي';
$ec_lang['rc_apron_length']='<span class="ec-help" title="مطلوب للدعم الإنشائي لحجارة المزلق. “الحد الأدنى لعمق مياه الذيل الناتج عن قطاع المخرج ومقاومة قناة أسفل المجرى كافٍ لضمان استقرار حجارة الحماية في قطاع المخرج.” (Robinson)">طول مصطبة المخرج (15 × D<sub>50</sub>) <span class="ec-tip">?</span></span>';
$ec_lang['rc_n_chute']='معامل خشونة Manning في المزلق، n';
$ec_lang['rc_Vm']='<span class="ec-help" title="نسبة من qt تتدفق عبر مسام الحجارة. الباقي qs يتدفق على السطح. الافتراضي np = 0.45 للصخر المكسور الزاوي.">السرعة عبر غطاء الصخر، V<sub>m</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_qm']='التدفق الوحدوي عبر الغطاء، q<sub>m</sub>';
$ec_lang['rc_qs']='التدفق الوحدوي السطحي، q<sub>s</sub> (q<sub>t</sub> − q<sub>m</sub>)';
$ec_lang['rc_d']='عمق التدفق فوق سطح الحجارة، d';
$ec_lang['rc_Hp']='<span class="ec-help" title="التجمّع (Hp > yn) مرغوب لأنه يقلل التآكل في أعلى المجرى. (USDA)">علو المياه فوق الهدار عند المدخل، H<sub>p</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_ponding_check']='فحص تجمّع المياه عند المدخل';
$ec_lang['rc_pond_ok']  ='H<sub>p</sub> > y<sub>n</sub> — تجمّع مياه في أعلى المجرى';
$ec_lang['rc_pond_ok_tip']='التجمّع في أعلى مدخل القناة الشديدة الانحدار مرغوب؛ فهو يقلل التآكل في أعلى المجرى. (USDA)';
$ec_lang['rc_pond_warn']='H<sub>p</sub> ≤ y<sub>n</sub> — لا يوجد تجمّع للمياه — احتمال تآكل عند المدخل';
$ec_lang['rc_pond_warn_tip']='لا يوجد تجمّع للمياه في أعلى مدخل المزلق؛ قد يحدث تآكل في أعلى المجرى. (USDA)';
$ec_lang['rc_eq1']='المعادلة 1 (S<sub>0</sub> < 0.10) — انحدار لطيف';
$ec_lang['rc_eq2']='المعادلة 2 (0.10 ≤ S<sub>0</sub> ≤ 0.40) — انحدار حاد';
$ec_lang['rc_eq_warn_low']='S<sub>0</sub> < 0.02 — أقل من نطاق التحقق لدى Robinson';
$ec_lang['rc_eq_warn_high']='S<sub>0</sub> > 0.40 — أعلى من نطاق التحقق لدى Robinson';
$ec_lang['rc_notes_1_term']='معادلات تحديد حجم الصخر';
$ec_lang['rc_notes_1_def']='طوّر Robinson وRice وKadavy (1998) معادلتين تجريبيتين لحجم تبطين الصخور الوسيط D<sub>50</sub> من انحدار القناة والتصريف الوحدوي. تُطبَّق المعادلة 1 على الانحدارات اللطيفة (S<sub>0</sub> < 0.10)؛ وتُطبَّق المعادلة 2 على الانحدارات الشديدة (0.10 ≤ S<sub>0</sub> ≤ 0.40). تتطلب كلتا المعادلتين q<sub>t</sub> بوحدة m²/s وتُرجعان D<sub>50</sub> بوحدة mm. النطاق المتحقق منه هو 0.02 ≤ S<sub>0</sub> ≤ 0.40.';
$ec_lang['rc_notes_2_term']='التصريف الوحدوي';
$ec_lang['rc_notes_2_def']='q<sub>t</sub> هو التصريف الوحدوي الإجمالي عند تاج المزلق (إجمالي التدفق لكل وحدة عرض). لقناة بعرض قاع B تحمل تدفقاً إجمالياً Q، يُقدَّر q<sub>t</sub> ≈ Q / B، أو يُحسب من شرط العمق الحرج عند مدخل المزلق.';
$ec_lang['rc_notes_3_term']='التدفق عبر غطاء الصخر';
$ec_lang['rc_notes_3_def']='جزء من التدفق الكلي يمر عبر مسام الحجارة (تدفق الغطاء q<sub>m</sub>)؛ والباقي يتدفق فوق سطح الصخر (q<sub>s</sub> = q<sub>t</sub> − q<sub>m</sub>). يُحسب عمق التدفق d بتطبيق معادلة Manning على التدفق السطحي q<sub>s</sub> باستخدام خشونة المزلق n. المسامية الافتراضية n<sub>p</sub> = 0.45 نموذجية للصخر المكسور الزاوي.';
$ec_lang['rc_notes_5_term']='نطاق حجم الصخر الصحيح';
$ec_lang['rc_notes_5_def']='طُوِّرت المعادلات باستخدام نطاق D<sub>50</sub> من 15 مم إلى 278 مم. النتائج خارج هذا النطاق تُعدّ استقراءً وينبغي استخدامها بحكم هندسي إضافي.';
$ec_lang['rc_notes_6_term']='منسوب مصطبة المخرج';
$ec_lang['rc_notes_6_def']='ينبغي أن يكون منسوب أعلى حجارة الحماية في قطاع المخرج مساوياً لمنسوب قاع القناة في أسفل المجرى أو أقل منه. إذا كان أعلى، فستكون حجارة المخرج غير مستقرة.';

$ec_lang['rc_notes_7_def']='عندما يكون العمق الطبيعي في قناة المدخل أقل من علو المياه فوق الهدار (H<sub>p</sub>) اللازم لتمرير q<sub>t</sub>، يحدث تدفق مقيّد أو تجمّع للمياه في أعلى مدخل المزلق. هذا مقبول عموماً — فتجمّع المياه يقلل السرعة ويمنع التآكل في أعلى المجرى. للتحقق: استخدم حاسبة تدفق الهدار لإيجاد H<sub>p</sub> لقيمة q<sub>t</sub> وعرض التاج المعطيين، وقارِن الناتج بالعمق الطبيعي لقناة المدخل. إذا تجاوز H<sub>p</sub> العمق الطبيعي، سيحدث تجمّع للمياه.';
$ec_lang['rc_notes_4_term']='المرجع';
$ec_lang['rc_notes_4_def']='Robinson, K.M., Rice, C.E., and Kadavy, K.C. (1998). "<a target="_blank" href="https://www.fs.usda.gov/biology/nsaec/fishxing/fplibrary/Robinson_1998_Design_of_Rock_Chutes.pdf">Design of rock chutes</a>." <em>Transactions of the ASAE</em>, 41(3), 621–626. تنشر وزارة الزراعة الأمريكية (USDA ARS) أيضاً <a target="_blank" href="https://data.nal.usda.gov/dataset/rock-chute-design">جدول Excel</a> يعتمد على نفس الطريقة.';
// Sketch labels
$ec_lang['rc_sketch_filter']          = 'مرشح';
$ec_lang['rc_sketch_top_crest_curve'] = 'منحنى القمة';
$ec_lang['rc_sketch_outlet_apron']    = 'مصطبة المخرج';
$ec_lang['rc_sketch_radius']          = 'نصف القطر';
// Irrigation Pressure Calculator (branch pipe-network pressure/DU estimate). Prefix ip_.
$ec_lang['ip_main_menu']='ضغط الري';
$ec_lang['ip_main_title']='حاسبة ضغط الري وانتظام التوزيع المجانية عبر الإنترنت';
$ec_lang['ip_main_desc']='اختبار ضغط الفرع وتقدير انتظام التوزيع';
$ec_lang['ip_h_supply']='ضغط الإمداد';
$ec_lang['ip_elev_supply']='منسوب الإمداد، z<sub>supply</sub>';
$ec_lang['ip_q_design']='تدفق القطارة التصميمي، q<sub>design</sub>';
$ec_lang['ip_h_design']='ضغط القطارة التصميمي';
$ec_lang['ip_x']='<span class="ec-help" title="0.5 للقطارات القياسية غير المعوَّضة؛ قريب من 0 للقطارات المعوَّضة بالضغط">أس تصريف القطارة، x <span class="ec-tip">؟</span></span>';
$ec_lang['ip_reach_table_heading']='مسار الاختبار';
$ec_lang['ip_group_reach']='قطاع';
$ec_lang['ip_group_upstream']='المنبع';
$ec_lang['ip_group_downstream']='المصب';
$ec_lang['ip_group_loss']='الفاقد';
$ec_lang['ip_is_lateral']='<span class="ec-help" title="مفعّل: هذا القطاع جزء من الخط الجانبي للاختبار الذي تسحب منه القطارات الفردية الماء. معطّل: هذا القطاع خط رئيسي يمرر التدفق فقط إلى خطوط جانبية أخرى لا تقع على مسار الاختبار.">جانبي <span class="ec-tip">؟</span></span>';
$ec_lang['ip_count']='<span class="ec-help" title="صفوف الخطوط الجانبية: القطارات في هذا القطاع فقط. صفوف الخط الرئيسي: إجمالي القطارات في الخطوط الجانبية الأخرى غير هذا الخط، والمتفرعة من هذا القطاع. أما قطاع الخط الرئيسي المنتهي عند الخط الجانبي للاختبار، فيشمل أيضاً أي خطوط جانبية أبعد على طول الخط الرئيسي بعد تلك النقطة، أو التي تشارك الوصلة نفسها (كخط جانبي على الجانب المقابل) — إذ يتفرع تدفقها من هذا القطاع نفسه أيضاً.">قطارات <span class="ec-tip">؟</span></span>';
$ec_lang['ip_length']='L';
$ec_lang['ip_diameter']='D';
$ec_lang['ip_roughness']='e';
$ec_lang['ip_elev_ds']='<span class="ec-help" title="منسوب نهاية هذا القطاع من جهة المصب. اختياري في الصفوف الداخلية (الافتراضي: مستوٍ / نفس منسوب العقدة السابقة إذا تُرك فارغاً). مطلوب في الصف الأخير: هذه القيمة هي منسوب آخر قطارة، وهي التي تحدد ضغط الإمداد المطلوب مباشرة.">منسوب المصب <span class="ec-tip">؟</span></span>';
$ec_lang['ip_elev_ds_missing_warn']='منسوب آخر قطارة (الصف الأخير) تُرك فارغاً وافتُرض مستوياً — أدخله للحصول على نتيجة دقيقة';
$ec_lang['ip_press']='ضغط';
$ec_lang['ip_hf']='h<sub>f</sub>';
$ec_lang['ip_hm']='h<sub>m</sub>';
$ec_lang['ip_hl']='<span class="ec-help" title="إجمالي فاقد القطاع، h_f + h_m">h<sub>L</sub> <span class="ec-tip">؟</span></span>';
$ec_lang['ip_pressure_warn']='ضغط منخفض/سالب — تحقق من احتمال وجود حالات دون الضغط الجوي';
$ec_lang['ip_pressure_warn_short']='منخفض';
$ec_lang['ip_pressure_high']='مواقع الضغط المرتفع تحتاج إلى تخفيض الضغط';
$ec_lang['ip_pressure_high_short']='مرتفع';
$ec_lang['ip_max_head']='أقصى ضغط مسموح للأنبوب';
$ec_lang['ip_max_head_tip']='يتم تمييز الخطوط التي يتجاوز ضغطها هذه القيمة. اتركه فارغاً لتخطي فحص الضغط المرتفع.';
$ec_lang['ip_h_far']='ضغط آخر قطارة';
$ec_lang['ip_q_supply']='<span class="ec-help" title="التدفق الداخل إلى مسار الاختبار المنمذج فقط — للمنطقة/النظام كاملاً، انظر Q_zone في تصميم التطبيق أدناه.">تدفق إمداد مسار الاختبار، Q<sub>supply</sub> <span class="ec-tip">؟</span></span>';
$ec_lang['ip_q_critical']='تدفق آخر قطارة، q<sub>last</sub>';
$ec_lang['ip_q_avg_lateral']='متوسط تدفق القطارة (الخط الجانبي للاختبار)، q<sub>avg</sub>';
$ec_lang['ip_dp_avg']='<span class="ec-help" title="مقدار ارتفاع (أو انخفاض) ضغط تشغيل الخط الجانبي المتوسط النموذجي مقارنةً بهذا الخط الجانبي للاختبار، حسب تقديرك. الخط الجانبي للاختبار مفترض عمداً ليكون أسوأ الحالات، لذا فإن متوسطه الخاص يقلل من تقدير متوسط الحقل الفعلي — إذا تُرك عند 0، فإن فحص الانتظام وأرقام تصميم التطبيق أدناه تستخدم متوسط الخط الجانبي للاختبار نفسه (وهو على الأرجح متفائل) كما هو.">فرق الضغط المقدَّر، المتوسط مقابل الخط الجانبي للاختبار <span class="ec-tip">؟</span></span>';
$ec_lang['ip_q_avg_field']='<span class="ec-help" title="يُعاد تقييم q_avg_lateral عند ضغط كل صف من الخطوط الجانبية مضافاً إليه فرق الضغط المُدخل أعلاه — في محاولة لتصحيح كون الخط الجانبي للاختبار هو الحالة الأسوأ المفترضة وليس الممثل الفعلي. يُغذّي كلاً من فحص الانتظام وقسم تصميم التطبيق أدناه.">تدفق القطارة المتوسط الحقلي المقدَّر، q<sub>avg,field</sub> <span class="ec-tip">؟</span></span>';
$ec_lang['ip_du_estimate']='<span class="ec-help" title="تدفق آخر قطارة المحسوب مقسوماً على تدفق القطارة المتوسط الحقلي المقدَّر — هذا تقريب لانتظام التوزيع القياسي للربع الأدنى (متوسط المجموعة الدنيا ÷ متوسط المجتمع)؛ لكنه مأخوذ من عينة نموذجية صغيرة وتصحيح مقدَّر من المستخدم بدلاً من عينة إحصائية ميدانية كاملة. القيم المساوية لـ 1 أو أعلى ممكنة وصحيحة: فهي تعني فقط أن ضغط آخر قطارة يساوي أو يفوق متوسط الحقل المقدَّر، بحيث تكون قطارة أخرى هي نقطة الضغط الأدنى. قد يكون ذلك لأن آخر قطارة تقع في أرض منخفضة أو لأن تقدير فرق الضغط أصغر من اللازم.">فحص الانتظام، q<sub>last</sub>/q<sub>avg,field</sub> <span class="ec-tip">؟</span></span>';
$ec_lang['ip_worst_case_warn']='ضغط القطارة المختبرة أكبر من أو يساوي ضغط الإمداد. من المرجح أن هذه ليست قطارة أسوأ الحالات، أو يمكن استخدام أنابيب أصغر.';
$ec_lang['ip_q_ratio']='<span class="ec-help" title="هذا مختلف عن تقريبنا لمقياس الانتظام القياسي.">تدفق آخر قطارة ÷ التدفق التصميمي، q<sub>last</sub>/q<sub>design</sub> <span class="ec-tip">؟</span></span>';
$ec_lang['ip_no_solution']='لا يوجد حل: ضغط الإمداد المطلوب يتجاوز ضغط الإمداد المُدخل. زِد ضغط الإمداد، أو قلِّل الطلب، أو استخدم أنبوباً أكبر.';
$ec_lang['ip_notes_1_def']='يُخمِّن الضغط عند آخر قطارة (الأبعد)، ثم يتراجع بخط تدرج الطاقة نحو الإمداد، قطاعاً تلو الآخر، مضيفاً فاقد الاحتكاك والفاقد الثانوي في الطريق. يُطرح الارتفاع ورأس السرعة عند كل عقدة للإبلاغ عن الضغط الفعلي هناك. يُعدَّل الضغط المخمَّن عند الطرف البعيد (بطريقة التنصيف) حتى يطابق ضغط الإمداد المطلوب المحسوب ضغط الإمداد المُدخل — وهي نفس مسألة الحلقة المغلقة التي يعالجها محلل تدفق الأنابيب في حاسبة جريان الأنابيب بمعادلة مانينغ، لكن ممتدة إلى شبكة متفرعة.';
$ec_lang['ip_notes_2_term']='قطاعات الخط الرئيسي مقابل الخط الجانبي';
$ec_lang['ip_notes_2_def']='كل صف هو قطاع واحد على طول المسار الهيدروليكي الأسوأ الوحيد (مسار الاختبار) من الإمداد إلى آخر قطارة. قطاع الخط الرئيسي يمرر التدفق فقط إلى الخطوط الجانبية التي لا تقع على مسار الاختبار، لذا فإن سحبه هو ضرب بسيط (التدفق التصميمي × إجمالي عدد القطارات في القطاع) — دون أي حساسية للضغط المحلي. الخط الرئيسي أنبوب جذعي مشترك، لذا يجب أن يشمل قطاع الخط الرئيسي المنتهي عند الخط الجانبي للاختبار ليس فقط الخطوط الجانبية الواقعة بين طرفيه، بل أيضاً أي خطوط جانبية أبعد على طول الخط الرئيسي بعد تلك النقطة، أو تشارك الوصلة نفسها (كخط جانبي على الجانب المقابل) — إذ يمر تدفقها عبر هذا القطاع نفسه قبل أن يتفرع، سواء ظهرت في مكان آخر بهذا الجدول أم لا. أما قطاع الخط الجانبي فهو جزء من الخط الجانبي للاختبار نفسه: يُحسب تصريف القطارة من الضغط المحلي الفعلي عبر المعادلة q = k·H<sup>x</sup>، ويُخفَّض فاقد الاحتكاك بعامل Christiansen F(n) لمراعاة انخفاض التدفق مع سحب كل قطارة في القطاع للماء.';
$ec_lang['ip_notes_3_term']='القيود';
$ec_lang['ip_notes_3_def']='يُنمذج ضغط إمداد ثابتاً واحداً (بلا منحنى مضخة)، ومسار اختبار واحداً فقط (وليس الحقل بأكمله)، ومنحنى قطارة بمعاملين (اضبط الأس قريباً من 0 لتقريب قطارة معوَّضة بالضغط). يُبلَّغ عن نسبتي انتظام مختلفتين، أُبقيتا منفصلتين عمداً: q<sub>last</sub>/q<sub>avg,field</sub> تقريب لانتظام التوزيع القياسي للربع الأدنى (متوسط المجموعة الدنيا ÷ متوسط المجتمع)؛ لكنها مأخوذة من عينة نموذجية صغيرة وتصحيح مقدَّر من المستخدم بدلاً من العينة الإحصائية الميدانية الكاملة القياسية. كذلك، الخط الجانبي للاختبار مفترض عمداً ليكون أسوأ الحالات، لذا فإن متوسطه الخام غير المصحَّح كان سيقلل من تقدير متوسط الحقل الحقيقي ويجعل الانتظام يبدو أفضل مما هو عليه؛ وقد وُضع مُدخل فرق الضغط خصيصاً لموازنة هذا التحيز. تبقى القيم المساوية لـ 1 أو أعلى ممكنة: فهي تعني فقط أن ضغط آخر قطارة يساوي أو يفوق متوسط الحقل المقدَّر، بحيث تكون قطارة أخرى هي نقطة الضغط الأدنى. قد يكون ذلك لأن آخر قطارة تقع في أرض منخفضة أو لأن تقدير فرق الضغط أصغر من اللازم. أما q<sub>last</sub>/q<sub>design</sub> فهو فحص مختلف، غير متعلق بالانتظام، مقابل التدفق المقنَّن من المصنّع — مفيد لكشف نظام مرتفع أو منخفض الضغط عموماً، لكنه فحص منفصل يُقرأ إلى جانب رقم الانتظام، لأن التدفق التصميمي/المقنَّن مستقل عن متوسط ضغط تشغيل النظام الفعلي.';
$ec_lang['ip_notes_4_def']='Christiansen, J.E. (1942). “Irrigation by sprinkling.” California Agricultural Experiment Station Bulletin 670. تستخدم معايير ASAE/ASABE لتصميم الري الدقيق نفس أسلوب حساب فاقد الاحتكاك متعدد المخارج.';
$ec_lang['ip_notes_5_term']='تصميم التطبيق';
$ec_lang['ip_notes_5_def']='يستخدم معدل التطبيق وتدفق النظام/المنطقة تدفق القطارة المتوسط الحقلي المقدَّر (q<sub>avg,field</sub> — متوسط الخط الجانبي للاختبار نفسه، مصحَّحاً بتقدير فرق الضغط المُدخل)، وليس معدلاً مخمَّناً: PR = q<sub>avg,field</sub> / A<sub>e</sub>، مُغذّى بالقيمة النموذجية المصحَّحة. التباعد وأعداد الخطوط الجانبية/القطارات على مستوى النظام مُدخلات منفصلة هنا لأن مسار الاختبار ينمذج فرعاً واحداً فقط هو أسوأ الحالات، وليس كل خط جانبي في الحقل.';



// --- Branched Pipe Network (bpn_) --- English source ---
$ec_lang['bpn_main_menu']='شبكة الأنابيب المتفرعة';
$ec_lang['bpn_main_title']='حاسبة ضغط شبكة الأنابيب المتفرعة المجانية عبر الإنترنت (بدون حلقات)';
$ec_lang['bpn_main_desc']='تدفق وضغط شبكة الأنابيب المتفرعة (الشجرية)';
// Edited by TGH 2026-09-07
$ec_lang['bpn_h_source_tip']='العلو الساكن للإمداد: علو المصدر عند تدفق صفري. مستوى الماء في خزان أو صهريج أعلى من منسوب الإمداد، أو علو الإغلاق لمضخة. أضف نقطتي الإمداد 2 و3 لتحديد منحنى مضخة أو إمداد متغير؛ تقرأ الأداة العلو عند التدفق التصميمي.';
$ec_lang['bpn_elev_source']='منسوب الإمداد';
$ec_lang['bpn_q_total']='إجمالي التدفق';
$ec_lang['bpn_q_total_tip']='إجمالي التدفق الخارج من المصدر (مجموع جميع الطلبات في الشبكة).';
$ec_lang['bpn_p_min']='أدنى ضغط';
$ec_lang['bpn_p_min_tip']='أدنى ضغط مصب في أي مكان بالشبكة؛ وهي نقطة التسليم الحرجة.';
$ec_lang['bpn_method']='طريقة الاحتكاك';
$ec_lang['bpn_method_hw']='Hazen-Williams';
$ec_lang['bpn_method_dw']='Darcy-Weisbach';
$ec_lang['bpn_method_manning']='Manning';
$ec_lang['bpn_line_table_heading']='خطوط الأنابيب';
$ec_lang['bpn_id_tip']='اسم خط الأنبوب هذا. تشير إليه الخطوط الأخرى في عمود المنبع.';
$ec_lang['bpn_upstream']='معرّف المنبع';
// Edited by TGH 2026-09-07
$ec_lang['bpn_upstream_tip']='معرّف الخط الذي يغذي هذا الخط. اتركه فارغاً لمتابعة الخط الذي يعلوه مباشرة (خط أنابيب متسلسل بسيط). أدخل معرّفاً هنا للتفرع من خط آخر.';
$ec_lang['bpn_roughness_tip']='خشونة الأنبوب لطريقة الاحتكاك المختارة: معامل مانينغ n، أو معامل هيزن-وليامز C، أو ارتفاع خشونة دارسي-وايسباخ e (طول). الأنبوب البلاستيكي الأملس النموذجي: n نحو 0.009، وC نحو 150، وe نحو 0.0015 مم.';
$ec_lang['bpn_demand']='الطلب';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_tip']='تدفق ثابت يُسلَّم عند طرف مصب هذا الخط.';
$ec_lang['bpn_demand_mult']='مضاعف الطلب';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_mult_tip']='يُضاعف طلب جميع الخطوط دفعة واحدة، لتشغيل ذروة الساعة أو نمو مستقبلي. استخدم القيمة 1 للطلبات كما أُدخلت.';
$ec_lang['bpn_elev_down']='منسوب المصب';
// Edited by TGH 2026-09-07
$ec_lang['bpn_q_line']='تدفق الخط';
$ec_lang['bpn_q_line_tip']='إجمالي التدفق الذي يحمله هذا الخط: طلبه الخاص مضافاً إليه كل طلب مصبّي يغذّيه.';
$ec_lang['bpn_p_down']='ضغط المصب';
// Edited by TGH 2026-09-07
// Edited by TGH 2026-09-07
$ec_lang['bpn_p_down_tip']='علو الضغط المقيسي عند عقدة مصب هذا الخط. القيمة السالبة (المميَّزة) تعني ضغطاً دون الضغط الجوي؛ راجع التصميم.';
$ec_lang['bpn_sketch_heading']='مخطط الشبكة';
$ec_lang['bpn_source_label']='المصدر';
$ec_lang['bpn_line_problem']='هذا الخط غير متصل بالمصدر: فهو يشير إلى معرّف منبع غير معروف، أو يشير إلى نفسه، أو يكرر معرّفاً يستخدمه خط آخر بالفعل، أو يكوّن حلقة. تُترك الخطوط غير المتصلة دون حل.';
$ec_lang['bpn_bad_id_short']='معرّف غير صالح';


$ec_lang['bpn_pressure_warn']='ضغط منخفض/سالب؛ تحقق من احتمال وجود حالات دون الضغط الجوي';
$ec_lang['bpn_pressure_warn_short']='منخفض';
$ec_lang['bpn_notes_1_term']='التسلسل هو الافتراضي، والتفرع هو الاستثناء';
// Edited by TGH 2026-09-07
$ec_lang['bpn_notes_1_def']='إذا تُرك معرّف المنبع فارغاً، فإن الخط يتبع الخط الذي يعلوه كخط أنابيب متسلسل. أدخل معرّف خط منبع للتفرع منه. الافتراضي خط أنابيب متسلسل؛ ولا تتكوّن شجرة إلا حيث يُدخَل فرع.';
$ec_lang['bpn_notes_2_term']='شبكات متفرعة فقط، بلا حلقات';
$ec_lang['bpn_notes_2_def']='لكل خط خط منبع واحد بالضبط (شجرة). لا تحل هذه الأداة الشبكات الحلقية، التي تتطلب طرائق تكرارية (EPANET أو ما يماثله). ولأن الشبكة لا تحتوي حلقات، فالحل مباشر ودقيق.';
$ec_lang['bpn_notes_3_term']='بلا عناصر تحكم فعّالة بالضغط';
$ec_lang['bpn_notes_3_def']='يمكنك إضافة صمام ذي فاقد موضعي ثابت (قيمة k)، ولكن ليس صمامات تخفيض الضغط أو مواصلة الضغط (PRV/PSV). فحالة فتحها أو إغلاقها تعتمد على التدفق والضغط، مما يفرض الحل التكراري.';
$ec_lang['bpn_supply2_q']='تدفق الإمداد 2';
$ec_lang['bpn_supply2_h']='علو الإمداد 2';
$ec_lang['bpn_supply3_q']='تدفق الإمداد 3';
$ec_lang['bpn_supply3_h']='علو الإمداد 3';
$ec_lang['bpn_supply_pt_tip']='نقطتا منحنى الإمداد 2 و3 اختياريتان. أدخل تدفقاً وعلواً لكل منهما لتمثيل مضخة، أو أي مصدر ينخفض علوه كلما زاد ما يسلّمه؛ تقرأ الأداة العلو عند التدفق التصميمي. النقطة 1 أعلاه هي العلو الساكن عند تدفق صفري. اترك 2 و3 فارغتين لعلو خزان ثابت.';
$ec_lang['bpn_h_supply']='علو الإمداد';
$ec_lang['bpn_h_supply_tip']='علو المصدر عند التدفق التصميمي، مقروءاً من منحنى الإمداد. يساوي علو المصدر المُدخل عندما يكون المنحنى مستوياً (خزان).';
$ec_lang['bpn_supply1_h']='العلو الساكن للإمداد';
$ec_lang['lpn_main_menu']='شبكة إمداد المياه';
$ec_lang['lpn_main_title']='نمذجة مجانية عبر الإنترنت لشبكات توزيع المياه بحلّال EPANET';
$ec_lang['lpn_main_desc']='تحليل شبكة إمداد المياه: ارسم شبكة أنابيب حلقية أو استورد ملفات EPANET';
$ec_lang['lpn_title_units']='وحدات {units}';
$ec_lang['lpn_tool_select']='تحديد';
$ec_lang['lpn_tool_add_junction']='ملتقى';
$ec_lang['lpn_tool_add_reservoir']='خزان';
// A TANK is a separate asset from a reservoir (ROADMAP Task 248, 2026-08-14), not a
// reservoir with a level typed into it. A reservoir never runs down; a tank does. A
// steady-state solve cannot tell them apart, which is exactly why the two need different
// names on screen -- the difference is in what happens next, not in this instant.
$ec_lang['lpn_tool_add_tank']='صهريج';
$ec_lang['lpn_tool_add_pipe']='أنبوب';
$ec_lang['lpn_tool_add_pump']='مضخة';
// A VALVE is a LINK, like a pipe and a pump -- it sits in the line between two nodes, not on a
// node (ROADMAP Task 248 phase 2, 2026-08-14). Four types are offered and the page names each one
// by what it does as well as by the abbreviation an engineer already knows, because the letters
// alone teach nobody and the words alone are longer than a modeller wants to read every time.
$ec_lang['lpn_tool_add_valve']='صمام';
$ec_lang['lpn_tool_add_text']='نص';
// Junction and Pipe (Task 719): Tom's WaterCAD command, a junction, a pipe, a junction, a pipe, until Escape.
$ec_lang['lpn_tool_add_chain']='سلسلة ملتقيات وأنابيب';
$ec_lang['lpn_tool_vertices']='نقاط الانعطاف';
// ---- CUSTOMERS: metered demands, lumped at the nearest node (ROADMAP Task 247) ----
// **THE FEATURE IS CALLED CUSTOMER AND NOTHING A PERSON READS SAYS METER** (Tom, 2026-09-18:
// *"This feature's name is Customer"*, and *"we are changing 'Meter' to 'Customer' all over in
// the interface"*). The key names still say meter and that is deliberate: renaming 26 translated
// files buys nothing a reader can see. A Customer is OURS -- EPANET has no such object, so there
// is no industry term to defer to. Everything hydraulic in these strings is EPANET's own word all
// the same -- demand, junction, pipe -- because inventing language an engineer does not recognise
// has been struck here three times. "Station along the pipe" is the survey word for a distance
// measured along a route, which is what it is.
$ec_lang['lpn_tool_add_meter']='مشترك';
$ec_lang['lpn_tool_add_meter_tip']='حدّد نقطة المشترك، ثم اتصاله: رابطاً أو عقدة. يُضاف الطلب الذي تعطيه للمشترك إلى العقدة عند أقرب طرف لذلك الرابط.';
$ec_lang['lpn_mode_add_meter']='مشترك: حدّد موقع المشترك، ثم حدّد الأنبوب أو العقدة التي تخدمه. أو استخدم Esc للإلغاء.';
$ec_lang['lpn_pane_tab_customers']='المشتركون';
// The Shape table (Task 779). Closed is a polygon's closure, not a pipe's or valve's status, so it
// is a key of its own and not lpn_field_closed: many languages use different words for the two.
// Points is the column of the Shape's points, "Shape S1, point 2" in lpn_snap_shape_point.
$ec_lang['lpn_pane_tab_shapes']='الأشكال';
$ec_lang['lpn_pane_shape_closed']='مغلق';
$ec_lang['lpn_pane_shape_points']='النقاط';
$ec_lang['lpn_customer_heading']='المشترك {id}';
// ROADMAP Task 247. lpn_field_account and lpn_field_account_tip were DELETED 2026-09-19 (Tom:
// "Didn't I say to trash Account number since they can just make a Custom property for that or
// anything else?" and "Since Customer is a pseudo-node, what if we provide existing properties like
// Description and Tag instead of Account number? Then we aren't inventing something, and we incur no
// language debt."). A customer now carries lpn_field_desc and lpn_field_tag, the two identity
// strings every node and link already uses. Do not re-add an account key: a utility that wants a
// field of its own name makes a custom property.
$ec_lang['lpn_field_meter_demand']='الطلب لكل توصيلة';
$ec_lang['lpn_field_meter_count']='عدد التوصيلات';
$ec_lang['lpn_field_meter_total']='إجمالي الطلب';
$ec_lang['lpn_field_meter_total_tip']='الإجمالي المضاف إلى الملتقى المسمّى أدناه.';
$ec_lang['lpn_field_meter_pipe']='العنصر المتصل';
$ec_lang['lpn_field_meter_pipe_suggest']='أقرب عنصر هو {id}. أدخل معرّفه هنا لوصل هذا المشترك به.';
// Task 247, Tom, 2026-09-25: a service connected exactly to a node reads as a node, never as a
// pipe at station 0 or 100. Shown in place of lpn_field_meter_pipe/station/offset, never beside
// them (renderCustomerFields()).
$ec_lang['lpn_field_meter_node']='متصل بـ';
$ec_lang['lpn_field_meter_node_tip']='الملتقى الذي يتصل به هذا المشترك. اسحب نقطة الاتصال إلى أنبوب لتغذيته بدلاً من ذلك من موضع على طول ذلك الأنبوب.';
$ec_lang['lpn_meter_pipe_unknown']='لا شيء في هذا المشروع اسمه {id}، فتُرك المشترك في مكانه.';
// ROADMAP Task 247. A customer's demand follows a pattern exactly as a junction's does, so the
// heading is the junction's own whole label reused and only the tip is new: what it says that the
// junction's does not is that the number the pattern multiplies is the TOTAL, count included.
$ec_lang['lpn_meter_pattern_unknown']='لا يوجد في هذا المشروع نمط اسمه {id}، فتُرك المشترك كما كان.';
$ec_lang['lpn_meter_placed']='أُضيف المشترك {id}. أدخل وصفه وطلبه في جدول المشتركين، أو حدّده في وضع التحديد لفتح مربع خصائصه.';
$ec_lang['lpn_field_meter_pipe_tip']='العنصر الذي تتصل به توصيلة خدمة هذا المشترك. أدخل معرّف عنصر آخر هنا أو في جدول المشتركين لتغييره، أو اسحب نقطة الاتصال إلى عنصر مختلف.';
$ec_lang['lpn_field_meter_station']='الموضع على طول الأنبوب (%)';
$ec_lang['lpn_field_meter_station_tip']='المسافة على طول الأنبوب إلى وصلة الخدمة، كنسبة مئوية من الأنبوب من عقدته الأولى إلى الثانية. 0 عند أحد الطرفين و100 عند الآخر. تؤدي الدائرة على الأنبوب الوظيفة نفسها بالمؤشر.';
$ec_lang['lpn_field_meter_offset']='الإزاحة عن الأنبوب';
$ec_lang['lpn_field_meter_offset_tip']='الموجب إلى يمين الأنبوب عند النظر من عقدته الأولى نحو الثانية. كتابة قيمة هنا قد تنقل المشترك إلى الجانب الآخر من الخط الرئيسي، وهي دائماً تجعل خط التوصيلة عمودياً على الخط الرئيسي.';
$ec_lang['lpn_field_meter_lumped']='أُضيف إلى العقدة';
$ec_lang['lpn_field_meter_lumped_tip']='أقرب عقدة؛ تُضاف طلبات هذا المشترك إليها.';
$ec_lang['lpn_node_customers']='طلبات المشتركين';
$ec_lang['lpn_node_customers_tip']='قائمة المشتركين المضافين هنا لأن هذه كانت أقرب عقدة إليهم. طلبات المشتركين إضافة إلى الطلبات الأخرى المدرجة هنا. يُحرَّر المشترك حيث يقع على الخريطة أو في جدول المشتركين.';
$ec_lang['lpn_node_customers_sum']='{total} {unit} من المشتركين ({n})';
$ec_lang['lpn_customer_detached']='⚠ هذا المشترك غير متصل بأنبوب، فطلبه غير مدرَج في الإجابات. احذفه، أو ارسم أنبوباً وانقل المشترك إليه.';
$ec_lang['lpn_customer_fixed_head']='⚠ الطرف الأقرب لذلك الأنبوب يحمل سطح ماء ثابتاً، فلا يؤثر هذا الطلب في المحاكاة.';
$ec_lang['lpn_customer_node_inactive']='هذا المشترك مُسنَد إلى ملتقى غير فعّال في هذا السيناريو، فلا يدخل طلبه في الحل.';
$ec_lang['lpn_customer_detached_count']='المشتركون غير المتصلين بأنبوب ({n}). طلبهم غير محتسَب.';
$ec_lang['lpn_meter_pick_pipe']='حدّد الآن الأنبوب أو العقدة التي تخدم هذا المشترك. يبقى المشترك حيث وضعته. اضغط Escape للإلغاء.';
$ec_lang['lpn_inp_export_flat_customers']='لا يحتوي ملف EPANET على مشتركين. يُكتب طلب المشتركين في هذا المشروع ({n}) صف طلب على الملتقى المعيَّن لكل مشترك، ويُسمّى بوسم المشترك. لا يسجّل الملف المشترك نفسه: موقعه، والأنبوب الذي يخدمه، وموضع وصلة الخدمة على طول ذلك الأنبوب، وعدد التوصيلات التي يمثلها. تبقى هذه المعلومات في المشروع؛ احفظ ملف المشروع للاحتفاظ بها.';

$ec_lang['lpn_area_hint_window_start']='حدّد إحدى زوايا النافذة.';
$ec_lang['lpn_area_hint_window_go']='حدّد الزاوية المقابلة للإنهاء.';
$ec_lang['lpn_area_hint_lasso_start']='حدّد نقطة لبدء الخط الحدودي.';
$ec_lang['lpn_area_hint_lasso_go']='حرّك المؤشر لرسم الخط الحدودي. حدّد النقطة الأخيرة للإنهاء.';
$ec_lang['lpn_area_hint_polygon_start']='حدّد الزاوية الأولى لمنطقة المضلع. انقر نقراً مزدوجاً للإنهاء.';
$ec_lang['lpn_area_hint_polygon_go']='حدّد كل زاوية. انقر نقراً مزدوجاً على الأخيرة للإنهاء.';
// Tom, 2026-09-08, his own sentence: *"Hold Shift during selection to preserve the existing
// selection set and toggle (add/remove) affected assets."* Reworded so "toggle" needs no gloss.
$ec_lang['lpn_area_hint_shift']='اضغط مع الاستمرار على Shift أثناء التحديد لتتابع التحديد الحالي، فتضيف إليه أو تزيل منه (تبديل) ما تحدده.';
// On a finger a window or a lasso is press, drag, lift (Tom, 2026-09-08); the polygon keeps its
// taps and its own two sentences above.
$ec_lang['lpn_area_hint_touch_start']='اضغط على الخريطة واسحب حول ما تريده، ثم ارفع إصبعك.';
$ec_lang['lpn_area_hint_touch_go']='اسحب حول ما تريده، ثم ارفع إصبعك للإنهاء.';
// The bubble's own dismissal (Tom, 2026-09-08: *"we better make the area help bubble
// dismissable with a 'Show this' checkbox"*). His words, unchanged. The way back is the
// Settings row below, because a checkbox that hides the box it sits in cannot undo itself.
$ec_lang['lpn_area_hint_show']='إظهار هذا';
$ec_lang['lpn_multi_title']='{n} محدد';
$ec_lang['lpn_multi_varies']='متفاوتة';
$ec_lang['lpn_multi_applied']='ضبط {prop} على {n}.';
$ec_lang['lpn_multi_no_fields']='ليس لدى هذه العناصر ما يمكن ضبطه معاً هنا.';
$ec_lang['lpn_pane_pasted']='الخلايا الملصوقة ({n}). الخلايا التي لم تتغيّر ({skipped}).';
// Added after "This network has none of these yet." on an empty table, which is where a paste lands.
$ec_lang['lpn_pane_paste_here']='حدّد هذه المنطقة والصق صفوفاً من جدول بيانات لإضافتها.';
// Asked before a paste as plain text (Ctrl+Shift+V, the one paste that can change IDs) would change the ID of {n} rows
// that already exist; the buttons are Paste and Cancel. Tom asked it to say what will happen (2026-12-21).
$ec_lang['lpn_pane_paste_ids_differ']='المعرّفات التي يغيّرها هذا اللصق ({n}). اضغط لصق لإعادة تسمية تلك الصفوف. اضغط إلغاء كي لا يتغيّر شيء.';
// A paste that would add rows is refused whole when any row fails. {reasons} is one or more of the
// Row sentences below, each naming the row of the pasted block, counted from 1.
$ec_lang['lpn_pane_paste_refused']='لم يُلصَق شيء. {reasons}';
$ec_lang['lpn_pane_paste_more']='صفوف بها مشكلات ولم تُعرض هنا: {n}.';
$ec_lang['lpn_pane_paste_no_id']='الصف {row}: يحتاج الصف الجديد إلى معرّف.';
$ec_lang['lpn_pane_paste_bad_id']='الصف {row}: يحتوي المعرّف {id} على مسافة أو علامة اقتباس.';
$ec_lang['lpn_pane_paste_id_taken']='الصف {row}: المعرّف {id} مستخدَم بالفعل.';
$ec_lang['lpn_pane_paste_id_twice']='الصف {row}: استُخدم المعرّف {id} مرتين في هذا اللصق.';
// {first} and {second} are the project's two coordinate names, such as Latitude and Longitude.
$ec_lang['lpn_pane_paste_no_position']='الصف {row}: تحتاج العقدة الجديدة إلى كل من {first} و{second}.';
$ec_lang['lpn_pane_paste_no_ends']='الصف {row}: يحتاج الرابط الجديد إلى عقدة من وعقدة إلى.';
$ec_lang['lpn_pane_paste_no_node']='الصف {row}: العقدة {id} غير موجودة بعد. الصق عُقَدك أولاً، ثم روابطك.';
$ec_lang['lpn_pane_paste_same_ends']='الصف {row}: العقدتان من وإلى هما العقدة نفسها.';
// {text} is what was pasted and {col} is the column heading, with its unit, such as Diameter (in).
$ec_lang['lpn_pane_paste_bad_cell']='الصف {row}: {text} ليست {col} صالحة.';
// A new Text's position, the same rule paste-creates-rows gives a new node ({first}/{second} are
// the project's two coordinate names).
$ec_lang['lpn_pane_paste_text_no_position']='الصف {row}: يحتاج نص جديد إلى كل من {first} و{second}.';
// {id} is what the Text table's own Attached to cell named.
$ec_lang['lpn_pane_paste_no_anchor']='الصف {row}: {id} ليس عقدة ولا أنبوباً في هذه الشبكة بعد. الصق ذلك أولاً، ثم هذا النص.';
$ec_lang['lpn_pane_paste_customer_no_position']='الصف {row}: يحتاج مشترك جديد إلى كل من {first} و{second}.';
$ec_lang['lpn_pane_paste_shape_no_points']='الصف {row}: يحتاج الشكل الجديد إلى النقاط.';
// {pair} is the Points heading's own pair in this project's axis words: X/Y, N/E or Lat/Lon.
$ec_lang['lpn_pane_paste_shape_bad_points']='الصف {row}: {text} ليست قائمة نقاط. اكتب كل نقطة بالصيغة {pair}، مع النقطة (.) علامة عشرية، وافصل بين النقاط بالرمز |.';
$ec_lang['lpn_pane_paste_shape_closed_few']='الصف {row}: يحتاج الشكل المغلق إلى ثلاث نقاط على الأقل.';
$ec_lang['lpn_pane_paste_no_customer_ref']='الصف {row}: يحتاج مشترك جديد إلى أنبوب أو عقدة متصلة.';
$ec_lang['lpn_pane_paste_no_pipe']='الصف {row}: الأنبوب {id} غير موجود بعد. الصق أنابيبك أولاً، ثم مشتركيك.';
$ec_lang['lpn_pane_paste_no_customer_node']='الصف {row}: العقدة {id} غير موجودة بعد. الصق ملتقياتك أولاً، ثم مشتركيك.';
$ec_lang['lpn_pane_paste_customer_node_no_pipe']='الصف {row}: لا يوجد للعقدة {id} أنبوب يتصل به مشترك.';
$ec_lang['lpn_pane_filled']='الخلايا المعبّأة إلى الأسفل ({n}). الخلايا التي لم تتغيّر ({skipped}).';
$ec_lang['lpn_pane_filldown']='تعبئة إلى الأسفل';
$ec_lang['lpn_pane_delete_element']='حذف العنصر';
$ec_lang['lpn_pane_delete_elements']='حذف العناصر';
$ec_lang['lpn_pane_fill_none']='لا شيء في هذا التحديد يمكن تعبئته إلى الأسفل.';
$ec_lang['lpn_pane_ctrlenter_filled']='الخلايا المعبّأة ({n}). الخلايا التي لم تتغيّر ({skipped}).';
$ec_lang['lpn_pane_hide_col']='إخفاء هذا العمود';
$ec_lang['lpn_pane_hide_cols']='إخفاء هذه الأعمدة';
$ec_lang['lpn_pane_show_all_cols']='إظهار كل الأعمدة';
$ec_lang['lpn_pane_sort_asc']='الفرز تصاعدياً';
$ec_lang['lpn_pane_sort_desc']='الفرز تنازلياً';
$ec_lang['lpn_pane_manage_cols']='إدارة الأعمدة…';
$ec_lang['lpn_pane_manage_cols_title']='إدارة الأعمدة';
$ec_lang['lpn_pane_manage_cols_show']='إظهار';
$ec_lang['lpn_pane_manage_cols_up']='نقل لأعلى';
$ec_lang['lpn_pane_manage_cols_down']='نقل لأسفل';
$ec_lang['lpn_pane_manage_cols_top']='نقل إلى البداية';
$ec_lang['lpn_pane_manage_cols_bottom']='نقل إلى النهاية';
$ec_lang['lpn_pane_manage_cols_width']='العرض (em)';
$ec_lang['lpn_pane_width_tip']='تُحفظ عروض الأعمدة في هذا المتصفح لا في المشروع. انقر نقراً مزدوجاً على فاصل العمود لاستعادة العرض الافتراضي.';
$ec_lang['lpn_pane_colmenu_tip']='إخفاء الأعمدة أو إدارتها';
$ec_lang['lpn_tool_area_window']='تحديد بنافذة';
$ec_lang['lpn_tool_area_lasso']='تحديد حر';
$ec_lang['lpn_tool_area_polygon']='تحديد بمضلع';
$ec_lang['lpn_tool_delete']='حذف';
$ec_lang['lpn_tool_zoom_extent']='إظهار الكل';
$ec_lang['lpn_tool_zoom_selection']='تكبير التحديد';
$ec_lang['lpn_tool_zoom_window']='تكبير منطقة';
$ec_lang['lpn_zoom_in']='تكبير';
$ec_lang['lpn_zoom_out']='تصغير';
$ec_lang['lpn_field_text_bold']='نص عريض';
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
$ec_lang['lpn_field_text_anchor']='متصل بـ';
$ec_lang['lpn_field_text_align']='المحاذاة الأفقية';
$ec_lang['lpn_field_text_align_left']='يسار';
$ec_lang['lpn_field_text_align_center']='وسط';
$ec_lang['lpn_field_text_align_right']='يمين';
$ec_lang['lpn_field_text_valign']='المحاذاة الرأسية';
$ec_lang['lpn_field_text_valign_top']='أعلى';
$ec_lang['lpn_field_text_valign_middle']='وسط';
$ec_lang['lpn_field_text_valign_bottom']='أسفل';
$ec_lang['lpn_field_text_rotation']='الزاوية (بالدرجات)';
$ec_lang['lpn_field_text_match_pipe']='الدوران إلى زاوية أقرب رابط';
$ec_lang['lpn_field_text_flip']='قلب 180°';
// A Text object may follow a junction, reservoir or tank, or a station along a pipe, pump or
// valve (Task 502). This row names what it is following. OUR VOCABULARY: the element is a Text.
$ec_lang['lpn_field_text_attached']='مرتبط بـ';
// **THE TIP CARRIES THE MISSING ROWS** (Tom, 2026-09-08: *"in its properties, there are no
// alignment selectors. An old text does have alignment selectors."*). A Text placed near a node or
// a pipe follows it, and an attached Text is not offered the two alignment rows (his own 2026-08-18
// ruling: the leader decides). Nothing said so, so two Texts that look alike offered different
// controls; this row already states the attachment, so it is where the consequence belongs.
$ec_lang['lpn_field_text_attached_tip']='وُضع هذا النص قريباً بما يكفي من عنصر ليتبعه، فهو يتحرك مع ذلك العنصر وله خط قائد. يأخذ النص الموجود على خط قائد محاذاته الأفقية والرأسية من الجانب الذي يقع عليه، ولهذا لا يُعرض هذان الصفان ما دام مرتبطاً.';
// **A JUNCTION'S OWN EMITTER, THE ROW THAT WAS MISSING** (Task 191; Tom, 2026-09-08: *"emitter
// coeff. ... should be under Node properties."*). EPANET states the coefficient per junction and
// the exponent once for the whole model, which is why only the second had a control.
// runtime: units appended -- the page writes the flow and pressure unit tokens after the label, so
// the value names no unit itself.
$ec_lang['lpn_field_emitter']='معامل القطارة';
$ec_lang['lpn_field_emitter_tip']='تدفق خارجي إضافي يعتمد على الضغط، لرشاش أو مخرج مفتوح أو تسرّب يُحاكى. التدفق الذي يطلقه هو هذا المعامل مضروباً بالضغط مرفوعاً إلى أُس القطارة، الذي يُحدَّد مرة واحدة للشبكة كلها ضمن الإعدادات، الحساب، الهيدروليكا. اتركه فارغاً في ملتقى عادي.';
$ec_lang['lpn_field_elev']='المنسوب';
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
$ec_lang['lpn_field_head']='العلو';
// 'head' is a documented trap term in glossary.json (anatomical head; pressure). The tip says
// outright that it is a height and not a pressure, which is the exact confusion the glossary's
// avoid list guards against.
$ec_lang['lpn_field_head_tip']='منسوب سطح الماء في الخزان، ويُقاس كارتفاع لا كضغط. اتركه فارغاً لجعل سطح الماء عند منسوب الخزان.';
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
$ec_lang['lpn_field_tank_base_elev']='منسوب القاع';
$ec_lang['lpn_field_tank_base_elev_tip']='منسوب قاع الصهريج، وتُقاس منه أعماق الماء والحجم. إذا تُرك فارغاً، يكون القاع عند منسوب سطح الأرض.';
$ec_lang['lpn_tank_ground_elev_tip']='منسوب سطح الأرض عند الصهريج. يُقاس الضغط عند الصهريج من هذا المنسوب، كما في الملتقى.';
$ec_lang['lpn_field_tank_level']='العمق الابتدائي';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_level_tip']='عمق الماء الراكد في الصهريج، ويُقاس ارتفاعاً من قاع الصهريج. سطح الماء هو منسوب قاع الصهريج زائداً هذا العمق.';
$ec_lang['lpn_field_tank_minlevel']='أدنى عمق للماء';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_minlevel_tip']='عمق الماء الذي يُعامل عنده الصهريج كفارغ، ويُقاس ارتفاعاً من قاع الصهريج.';
$ec_lang['lpn_field_tank_maxlevel']='أقصى عمق للماء';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_maxlevel_tip']='عمق الماء الذي يكون عنده الصهريج ممتلئاً، ويُقاس ارتفاعاً من قاع الصهريج.';
$ec_lang['lpn_field_tank_diameter']='قطر الصهريج';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_diameter_tip']='عرض الصهريج من جانب إلى آخر. يُقاس بنفس وحدات المنسوب، لا بوحدات قطر الأنبوب. يحدد كمية الماء التي يحملها عمق معين.';
// 'head' is a documented trap term in glossary.json. This tip names it as a level, which is the
// same guard lpn_field_head_tip carries for the reservoir.
// Edited by TGH 2026-09-07
$ec_lang['lpn_tank_head_tip']='منسوب سطح الماء في الصهريج: منسوب القاع زائداً عمق الماء.';
$ec_lang['lpn_close']='إغلاق';
// The corner buttons beside every standing box's X (Task 441). Each is an icon-only button, so the
// value is its name: the hover tip and the screen reader's label at once. Auto-hide is a toggle and
// says its state through aria-pressed, so one wording serves both states (AutoCAD's own word).
$ec_lang['lpn_dock_left']='تثبيت على يسار الخريطة';
$ec_lang['lpn_dock_right']='تثبيت على يمين الخريطة';
$ec_lang['lpn_dock_float']='عائم';
$ec_lang['lpn_dock_autohide']='إخفاء تلقائي';
// The property popup's own name, in its drag bar (Tom, 2026-09-08: *"maybe the right title is
// 'Properties'"*). It names the BOX, not the element in it: lpn_popup_title below the bar carries
// the element's id and its rename box, and the two are read one under the other.
$ec_lang['lpn_popup_boxtitle']='الخصائص';
// What a docked Properties box says while nothing is selected: it stays in its dock (Tom, 2026-10-07).
$ec_lang['lpn_popup_none']='لم يُحدَّد أي عنصر. حدّد عنصراً على الخريطة لعرض خصائصه.';
$ec_lang['lpn_empty_hint']='استخدم ملف، مشروع جديد لفتح مثال. أو ابدأ بإضافة خزان وملتقى وأنبوب من شريط الأدوات.';
// ROADMAP Task 647, Tom 2026-09-13: a project with elements, none of which the current view can
// see, reads exactly like a lost project unless something says otherwise. Shown in a centred
// overlay on the map (see #lpn_offscreen_notice in Looped-Network.php), paired with a "Zoom to
// fit" button that reuses lpn_tool_zoom_extent rather than a second copy of that string.
$ec_lang['lpn_offscreen_intact']='شبكتك سليمة.';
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
$ec_lang['lpn_examples_welcome']='مرحباً بك في نمذجة شبكات إمداد المياه، بحلّال EPANET';
$ec_lang['lpn_examples_heading']='فتح نسخة من مثال';
$ec_lang['lpn_examples_sub']='يُفتح كل مثال نسخةً. عدّلها واحفظها، أو افتح نسخة جديدة للبدء من جديد.';
$ec_lang['lpn_examples_open']='فتح';
$ec_lang['lpn_examples_menu']='فتح مثال…';
$ec_lang['lpn_examples_blank']='أو ابدأ من هنا';
// The SAME exit, worded for the other way in, is lpn_close (Task 699 merged its own 'Close' key
// into it). Opened from File the user already has work on screen, so "start with a blank map"
// reads as "discard it" and they do not dare press the only button that leaves (Tom, 2026-08-17:
// "I can't back out of the gallery... I am forced to open an example"). Closing never touches a
// project either way.
$ec_lang['lpn_examples_size']='العقد: {nodes}، الروابط: {links}';
$ec_lang['lpn_examples_failed']='تعذّر تحميل الأمثلة. استخدم ملف، مشروع جديد لبدء رسم جديد.';
$ec_lang['lpn_examples_loading']='جارٍ تحميل الأمثلة…';
// Two new Help rows (Tom, 2026-08-14). "Fix something" is a VERB, which is the point: it invites
// the small correction people actually send -- a wrong word, a bad number -- rather than sounding
// like a request for money or code, which is what "Contribute" reads as to most visitors. It opens
// contact.php, the same place the old page-bottom invitation went.
$ec_lang['lpn_help_fix']='إصلاح شيء ما';
$ec_lang['lpn_help_notes']='ملاحظات حول هذه الصفحة';
$ec_lang['lpn_guide_about_heading']='حول هذه الحاسبة';
$ec_lang['lpn_guide_group_from']='من {menu}';
$ec_lang['lpn_guide_menu_named']='قائمة {menu}';
// **THE NEW BOX, TASK 745** (Tom, 2026-09-29: reorganize Help into three groups, with a new
// "Tables and Hotkeys" box gathering all table help and all keyboard shortcuts). One key names
// both the Help row and the box's own title bar, the same pattern lpn_help_notes already carries
// for the Notes box.
$ec_lang['lpn_help_hotkeys']='الجداول والاختصارات';
// **THE USER GUIDE** (Tom, 2026-10-06: "Maybe items 2 and 3 combined into a simple User Manual or
// whatever the 2026 thing is?"; Ida's design). Names both the Help row and the box's title bar. It
// replaces lpn_help_hotkeys and the Help > Toolbar fly-out (lpn_help_icons, which still heads the
// box's Toolbar section).
$ec_lang['lpn_help_manual']='دليل المستخدم';
// The Guide's contents rail, its search, its Boxes section and the "?" in every box's title bar.
$ec_lang['lpn_guide_contents']='المحتويات';
$ec_lang['lpn_guide_rail_hide']='إخفاء المحتويات';
$ec_lang['lpn_guide_rail_show']='إظهار المحتويات';
$ec_lang['lpn_guide_search']='البحث في دليل المستخدم';
$ec_lang['lpn_guide_boxes_heading']='المربعات';
$ec_lang['lpn_guide_boxes_intro']='يمكن تحريك كل مربع وتغيير حجمه وتثبيته على يسار الخريطة أو يمينها أو إغلاقه. تفتح علامة ? في شريط عنوان المربع مساعدته.';
// Tom's own wording, 2026-10-07 (his typo "to not" corrected). Below lpn_guide_boxes_intro.
$ec_lang['lpn_guide_boxes_autohide']='عندما يغادر المؤشر، يختفي المربع الذي لا يملك التركيز بعد مهلة قصيرة. أما المربع الذي يملك التركيز فيختفي عند النقر خارجه أو الضغط على Esc أو الانتقال منه بالمفتاح Tab والمؤشر في مكان آخر.';
$ec_lang['lpn_guide_box_help']='مساعدة هذا المربع';
// A Boxes entry whose box shares its name with a section of the Guide ("Screenshot"), in the Guide
// only, so its Contents list does not show one word twice. Keep {box} as it is.
$ec_lang['lpn_guide_box_named']='مربع {box}';
// Above the Toolbar rows, shown only while some are dimmed (on a phone, or Calculate while
// Recalculate automatically is on): a grey name otherwise reads as a disabled button.
$ec_lang['lpn_guide_dimmed']='الاسم الباهت هو زر مخفي حالياً في شريط الأدوات.';
// One entry in the Guide's Boxes section for each box, shown by the "?" in its title bar. Fire flow,
// Critical assets, and Demand scaling carry theirs in lpn_ff_intro and the keys that follow it.
$ec_lang['lpn_guide_text_popup']='يعرض خصائص العنصر المحدد، أو خصائص عدة عناصر محددة. يُفتح المربع بجوار التحديد أو في آخر موضع نُقل إليه. تغيّر القيمة المعدّلة الشبكة فوراً، وتُحدَّث تسمية العنصر على الخريطة ولوحة الجداول معها. تُعرض النتائج المحسوبة صفوفاً للقراءة فقط ولا يمكن تعديلها.';
$ec_lang['lpn_guide_text_find_popup']='يجد العناصر التي تحقق شرطاً، مثل كل أنبوب أصغر من 8 بوصات أو كل ملتقى ضغطه دون 40 psi، ويمكنه تغيير خاصية واحدة في جميعها بعملية واحدة. استخدمه لفحص النموذج قبل حله (منسوب مفقود، أو قطر أُدخل بوحدة خاطئة)، ولإدراج مواضع المشكلات بعد حله (ضغط منخفض، سرعة عالية)، ولإجراء تصحيح واحد على عناصر كثيرة.\n\nتبني القوائم ما الذي تبحث فيه والخاصية والشرط والقيمة شرطاً واحداً وتكتبه سطراً نصياً في مربع الاستعلام. ويمكن تحرير السطر مباشرة، فتتبعه القوائم. الاستعلام الذي لا تستطيع القوائم التعبير عنه، مثل شرطين يربطهما «أو»، يخفي القوائم إلى أن يُضغط الزر استخدام عناصر التحكم بدلاً من ذلك. للبحث، اضغط Enter في مربع الاستعلام أو اضغط زر بحث.';
$ec_lang['lpn_guide_text_settings_box']='يحوي إعدادات المشروع المفتوح وإعدادات هذا المتصفح، مرتبة في أقسام. اختر المياه، الإعدادات لفتحه. يعيد الزران استعادة الافتراضي وابدأ من جديد ضبطها. المربع قابل للبحث: اكتب كلمة أو أكثر في البحث في الإعدادات لإدراج الإعدادات التي تذكرها جميعاً فقط. يُحفظ موضع هذا المربع وحجمه في هذا المتصفح وحده.';
$ec_lang['lpn_guide_text_library_box']='يحوي أنماط المشروع ومنحنياته وأنواع أنابيبه وقوائم تجهيزاته وضوابطه وقواعده، في قسم لكل منها. اختر المياه، المكتبات لفتحه. يشير العنصر إلى نمط أو منحنى أو نوع أنبوب أو قائمة تجهيزات بمعرّف ذلك البند، ويُنشأ البند ويُحرَّر ويُحذف هنا. تُحفظ جميعها مع المشروع، ويعكس تراجع أي تعديل يجري هنا. يُحفظ موضع المربع وحجمه في هذا المتصفح وحده.';
$ec_lang['lpn_guide_text_energy_box']='يعرض استهلاك الطاقة وقدرة الذروة وتكلفة كل مضخة خلال آخر محاكاة ممتدة الفترة، باستخدام كفاءة كل مضخة وسعر الطاقة المحدد تحت الإعدادات، الطاقة. يحتاج إلى مدة التشغيل الكلية في الإعدادات وإلى شبكة محلولة. لا يغيّر الشبكة.';
$ec_lang['lpn_guide_text_contour_box']='يتحكم في مخطط الكنتور المرسوم على الخريطة من خاصية العقدة المختارة في تلوين العقد حسب، بمخطط الألوان المختار في الإعدادات، التصور المرئي، ألوان العُقَد: التعبئة وعتامتها، ومدى امتداد اللون من كل أنبوب، وفاصل خطوط الكنتور وتسمياتها. وعند اختيار بلا لون لا توجد خاصية لرسمها، فلا يُرسم شيء. يرسم إظهار المخطط المخطط أو يخفيه ولا يغيّر أي إعداد آخر، فتبقى ألوان العقد كما هي. يغيّر العرض فقط، لا الشبكة.';
$ec_lang['lpn_guide_text_scncmp_box']='يحل كل سيناريو عُلِّم في مدير السيناريوهات، وجميعها ما لم تُمسح العلامات، من نسخة من الرسم، ويضع في جدول لكل سيناريو عدد التجاوزات ومضاعف الطلب ومدة التشغيل الكلية وخطوة الزمن الهيدروليكية وأدنى ضغط وأعلى سرعة. اختر المياه، التقارير، مقارنة السيناريوهات لفتحه. تبدأ المقارنة عند فتحه وتبدأ من جديد بعد كل تعديل ما دام مفتوحاً.\n\nلا يغيّر المشروع، ويبقى السيناريو المفتوح كما كان.';
$ec_lang['lpn_guide_text_rptbox']='يعرض التقرير النصي لـ EPANET عن آخر تشغيل، بما فيه تحذيراته وملخص الشبكة. يكتبه أي من الحلّالين، للحظة واحدة أو لمحاكاة ممتدة الفترة. يحل كل تشغيل محله، والتعديل الذي لا يؤدي إلى تشغيل يُبقي التقرير السابق.';
$ec_lang['lpn_guide_text_status_box']='يدرج بترتيب زمني كل تغيّر حدث خلال آخر محاكاة ممتدة الفترة: فتح مضخة أو صمام أو أنبوب أو إغلاقه، وبدء صهريج بالامتلاء أو الإفراغ أو امتلاؤه أو إفراغه، وأي خطوة زمنية لم تتقارب تماماً. تُدرج التغيّرات فقط، لا كل خطوة زمنية.';
$ec_lang['lpn_guide_text_full_box']='يدرج كل عقدة وكل رابط عند كل خطوة زمنية للتقرير، بالوحدات المعروضة في لوحة الجداول. وبدون محاكاة ممتدة الفترة يعرض الحل الحالي عند لحظة واحدة. يحمل التنزيل أو النسخ أو الطباعة كل خطوة زمنية، ويعرض الجدول واحدة في كل مرة.';
$ec_lang['lpn_guide_text_calib_box']='يقارن ملف قياسات ميدانية بالنتائج المحسوبة في المواقع والأوقات نفسها، بملف واحد لكل معامل. يُحتفظ بالملف لهذه الجلسة فقط ولا يُحفظ مع المشروع.';
$ec_lang['lpn_guide_text_hotkeys_popup']='دليل المستخدم. أقسامه: استخدام دليل المستخدم، وشريط الأدوات، والقوائم، والخريطة، ولقطة الشاشة، والجداول، والمربعات، وحول هذه الحاسبة، وملاحظات حول هذه الصفحة. يدرج قسما شريط الأدوات والقوائم كل زر في شريط الأدوات وكل صف في القوائم مع اختصار لوحة المفاتيح، ويضم قسم المربعات بنداً لكل مربع، وتبيّن الأقسام الأخرى ما تفعله الصفحة. يبيّن اختيار صف موضع ذلك العنصر ولا يشغّله أبداً. للبحث، اضغط Ctrl+K، أو اضغط / عندما يكون التركيز في دليل المستخدم. لا يبحث Ctrl+K ما دام سؤال مفتوحاً.';
// The Find and replace chapter beyond its opening paragraphs, in the Guide's Boxes section
// (Tom, 2026-10-07). Each _def is HTML: keep the tags. A query inside <code> runs as written in
// English on a page in any language; translate it with the words the Find box shows in your
// language, or leave it in English. Asset IDs (60, 247, 330) and the numbers are measured on Net1
// and Net3 by dev/lpn-spike/user-guide-find-harness.js: never change them in translation.
$ec_lang['lpn_guide_find_query_term']='لغة الاستعلام';
$ec_lang['lpn_guide_find_query_def']='<table class="lpn-notes-table"><tbody><tr><td><code>Scope.Property condition value</code></td><td>شرط واحد. النطاق هو كل شيء أو ملتقى أو خزان أو صهريج أو أنبوب أو مضخة أو صمام أو نص أو مشترك أو مصدر. الخاصية هي أي بند في قائمة <strong>الخاصية</strong> لذلك النطاق.</td></tr><tr><td>الشروط</td><td>يساوي وأكبر من وأصغر من ويحتوي على وأعلى n وأدنى n وفارغ. ينطبق يحتوي على على النص فقط. في أعلى n وأدنى n تكون n عدداً، كما في أعلى 5. مع الحرف n نفسه، كما في <code>Pipe.Velocity n highest</code>، أو عند ترك مربع <strong>القيمة</strong> فارغاً، تُدرج 10 عناصر. يجد فارغ العناصر التي لا قيمة لها في الخاصية. للاتصال أربعة شروط ولا يأخذ قيمة.</td></tr><tr><td>القيم</td><td>يُدخل الرقم دون وحدته، بالوحدة المعروضة في <strong>الخصائص</strong> وفي لوحة <strong>الجداول</strong>: 40، لا 40 psi. يوضع النص، بما فيه المعرّف، بين علامتي اقتباس مفردتين أو مزدوجتين: <code>\'60\'</code>.</td></tr><tr><td>«و» و«أو» والأقواس</td><td>يُقيَّم «و» قبل «أو»، وتجمّع الأقواس الشروط. النفي (NOT) غير متاح.</td></tr><tr><td>الكتابة</td><td>الكلمات غير حساسة لحالة الأحرف. تُقبل الكلمات الإنجليزية في كل لغة، فيعمل الاستعلام المنسوخ من هذا الدليل في صفحة بأي لغة.</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_examples_term']='أمثلة على Net3';
$ec_lang['lpn_guide_find_examples_def']='<p>افتح المثال Net3 لمتابعة هذه الأمثلة. الضغط بوحدة psi والسرعة بوحدة ft/s.</p><table class="lpn-notes-table"><tbody><tr><td><code>Everything.ID equal to \'60\'</code></td><td>الملتقى 60 والأنبوب 60. يمكن أن يكون لملتقى وأنبوب المعرّف نفسه، لذا قد يعيد البحث بالمعرّف تحت كل شيء أكثر من عنصر.</td></tr><tr><td><code>Junction.Pressure below 40</code></td><td>الملتقيات 10 و40 و50 و20 و153، الأدنى ضغطاً أولاً. الملتقى 10 عند -0.6 psi، وهو ضغط سالب يستلزم المراجعة.</td></tr><tr><td><code>Pipe.Velocity 5 highest</code></td><td>الأنابيب 60 و125 و329 و123 و149، الأعلى سرعة أولاً. ينقل الأنبوب 60 سرعة 9.3 ft/s.</td></tr><tr><td><code>Junction.Pressure below 20 OR Pipe.Velocity above 5</code></td><td>الملتقيات 10 و20 و40 و50، والأنابيب 60 و125 و329: ضغوط منخفضة وسرعات عالية في قائمة واحدة.</td></tr><tr><td><code>Junction.Pressure below 40 AND Junction.Elevation above 100</code></td><td>الملتقيات 10 و20 و40 و50، وهي الضغوط المنخفضة في الأرض المرتفعة. يجب أن ينطبق الشرطان على النوع نفسه من العناصر: <code>Junction.Pressure below 40 AND Pipe.Velocity above 3</code> لا يطابق شيئاً، لأنه لا يوجد عنصر هو ملتقى وأنبوب معاً.</td></tr><tr><td><code>Pipe.Closed equal to \'closed\'</code></td><td>الأنبوب 330، وهو الأنبوب الوحيد المغلق في ملف Net3.</td></tr><tr><td><code>Junction.Connectivity no open path to a source</code></td><td>لا شيء، كما يُوزَّع الملف. وعند إغلاق الأنبوب 247 (انظر استبدال وتراجع)، الملتقيات 215 و217 و219 و225: الملتقيات التي يتركها انكسار الأنبوب 247 بلا إمداد. تكرار هذا لكل أنبوب هو تحليل للأهمية الحرجة.</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_results_term']='النتائج والتحديد والجداول';
$ec_lang['lpn_guide_find_results_def']='<p>تُدرج العناصر المطابقة أسفل زر <strong>بحث</strong>. يدرج أكبر من وأعلى n الأعلى قيمة أولاً، ويدرج أصغر من وأدنى n الأدنى قيمة أولاً، وتُدرج الشروط الأخرى بالقيمة التي وُجدت ثم بالمعرّف. يدرج الاستعلام الذي فيه «و» أو «أو» العقد ثم الروابط، كلاً بمعرّفه. تظهر المطابقة الوحيدة على الخريطة فوراً. حدّد صفاً لتوسيط الخريطة على ذلك العنصر. إذا لم يكن شيء محدداً فيُحدَّد العنصر أيضاً؛ وإذا كان شيء محدداً فيُبرَز العنصر ولا يتغيّر التحديد. انقر مع Shift أو Ctrl على صف لإضافته إلى التحديد أو إزالته. لا يحدد <strong>بحث</strong> جميع المطابقات من تلقاء نفسه.</p><p>يطبّق الزر <strong>تصفية في الجدول الحالي</strong> الاستعلام نفسه على لوحة <strong>الجداول</strong>. يعرض كل جدول ينطبق عليه الاستعلام الصفوف المطابقة فقط، مع الاستعلام وعدد الصفوف فوقها. لتحديد جميع المطابقات على الخريطة، حدّد تلك الصفوف واختر <strong>تحديد على الخريطة</strong> من قائمة النقر بالزر الأيمن. لا تُحفظ تصفية الجدول مع المشروع وتنتهي عند إعادة تحميل الصفحة. يبقى الصف الذي عُدّل فلم يعد مطابقاً في الجدول، باهتاً وعليه علامة تحذير، إلى أن يُضغط الزر <strong>تصفية في الجدول الحالي</strong> مرة أخرى.</p>';
$ec_lang['lpn_guide_find_replace_term']='استبدال وتراجع';
$ec_lang['lpn_guide_find_replace_def']='<p>يكتب جزء <strong>تغيير ما تم العثور عليه</strong> من المربع خاصية واحدة في كل عنصر وجده الاستعلام. اختر الخاصية في قائمة <strong>الخاصية المراد تغييرها</strong>، وأدخل القيمة الجديدة في مربع <strong>القيمة الجديدة</strong> بالوحدة المعروضة، واضغط زر <strong>استبدال</strong>. يذكر المربع حينئذ عدد العناصر التي ستتغيّر، دون احتساب التي لها القيمة الجديدة أصلاً. اضغط زر <strong>تغييرها</strong> لتطبيق التغيير، أو <strong>إلغاء</strong>. خطوة <strong>تراجع</strong> واحدة تعكس الاستبدال كله.</p><p>مثال على Net1: يجد <code>Pipe.Diameter below 10</code> الأنابيب 31 و122 و113 و121. اختر <strong>القطر</strong>، وأدخل 10، واضغط <strong>استبدال</strong>؛ يعرض المربع «تغيير 4 عناصر؟». اضغط <strong>تغييرها</strong> لضبط الأنابيب الأربعة على 10 بوصات. خطوة <strong>تراجع</strong> واحدة تعيدها إلى 6 و8 بوصات.</p><p>مثال على Net3: يجد <code>Pipe.ID equal to \'247\'</code> الأنبوب 247. اختر <strong>مغلق</strong> في قائمة <strong>الخاصية المراد تغييرها</strong>، واختر <strong>مغلق</strong> مرة أخرى في قائمة <strong>القيمة الجديدة</strong>، واضغط <strong>استبدال</strong> ثم <strong>تغييرها</strong>، لإغلاق الأنبوب في مثال الاتصال أعلاه. يعيد <strong>تراجع</strong> فتحه.</p><p>يتطلب الاستبدال نوعاً واحداً من العناصر، لذا اختر تحت كل شيء نوعاً من العناصر في قائمة <strong>ما الذي تبحث فيه</strong> أولاً. في سيناريو غير الأساس يُخزَّن الاستبدال في ذلك السيناريو، كما يحدث للتعديل نفسه في <strong>الخصائص</strong>. حيث تتوفر مناسيب Mapbox، يمكن <strong>استبدال</strong> <strong>المنسوب</strong> من نموذج Mapbox الرقمي (DEM) بدلاً من قيمة مكتوبة.</p>';
$ec_lang['lpn_guide_find_notes_def']='<ul><li>تُقارَن القيم بدقتها الكاملة وتُدرج بأربع منازل عشرية. نادراً ما يطابق يساوي نتيجة محسوبة؛ استخدم أكبر من وأصغر من.</li><li>الضغط والعلو والتدفق والسرعة وسائر النتائج هي نتائج آخر حساب. وعند إلغاء <strong>إعادة الحساب تلقائياً</strong> تصف الشبكة كما كانت عند آخر <strong>احسب</strong>.</li><li>يستخدم أكبر من وأصغر من على النص الترتيب القاموسي، مع الأرقام بترتيبها العددي: في Net1 يجد <code>Junction.ID above \'20\'</code> الملتقيات 21 و22 و23 و31 و32.</li><li>تحت <strong>كل شيء</strong> لا يُعرض إلا المعرّف و<strong>الوصف</strong> و<strong>الوسم</strong> و<strong>الاتصال</strong>. اختر نوعاً من العناصر في قائمة <strong>ما الذي تبحث فيه</strong> لترى قائمة خصائصه الكاملة.</li><li>ليس للنص معرّف. <strong>ابحث</strong> عنه بكلماته، كما في <code>Text.Text contains \'pump\'</code>.</li><li>شروط <strong>الاتصال</strong> الأربعة للعقدة هي لا روابط عند العقدة، ولا روابط مفتوحة عند العقدة، ولا مسار روابط إلى مصدر، ولا مسار مفتوح إلى مصدر. المصدر خزان أو صهريج.</li></ul>';
// The Scenarios chapter, in the entry for the Scenario manager box (Task 785). Written from the code of
// feat/bentley-interop and held by dev/lpn-spike/user-guide-scenarios-harness.js. The box's own help
// (lpn_sm_help, Tom's wording of 2026-10-16) comes first in the entry; nothing here restates or
// contradicts it. Terms follow the Find and replace chapter's pattern.
$ec_lang['lpn_guide_scn_use_term']='فيمَ تُستخدم السيناريوهات';
$ec_lang['lpn_guide_scn_use_def']='<p>تحفظ السيناريوهات تصاميم أو عروضاً أو حالات كثيرة في المشروع نفسه، مثل يوماً متوسطاً ويوم الذروة وساعة الذروة وشكلاً لعرض تقرير وخطاً رئيسياً خارج الخدمة واستبدالاً مقترحاً. تُرسم الشبكة مرة واحدة، في سيناريو الأساس. ولا يحمل كل سيناريو آخر إلا تجاوزاته، أي القيم التي تختلف عن السيناريو الذي يرث منه، ويقرأ كل ما عداها من ذلك السيناريو. لذلك يصل تعديل الأساس إلى كل سيناريو لم يتجاوز تلك القيمة.</p><p>يبدأ المشروع الجديد بستة سيناريوهات جاهزة: 1. اختبار التدفق: ساكن، 2. اختبار التدفق: وسطي، 3. اختبار التدفق: أقصى، 4. اليوم المتوسط، 5. اليوم الأقصى، 6. ساعة الذروة. وهي سيناريوهات عادية يمكن تغيير اسمها وتعديلها وحذفها. يبدأ كل منها بتجاوز واحد هو مضاعف الطلب: 1 لاختبارات التدفق واليوم المتوسط، و2 لليوم الأقصى، و3 لساعة الذروة. المضاعفات قيم مؤقتة تُستبدل بقيم النظام الذي يجري نمذجته. أما المشروع المفتوح من ملف، ومنه كل مثال، أو المستورد من ملف EPANET فلا يحوي إلا الأساس.</p><p>يُفحص تدفق الحريق بـ<strong>تحليل تدفق الحريق</strong>، الذي يختبر كل ملتقى أو الملتقيات المحددة. اليوم الأقصى هو السيناريو المفتوح عادة عند تشغيله.</p>';
$ec_lang['lpn_guide_scn_open_term']='السيناريو المفتوح';
$ec_lang['lpn_guide_scn_open_def']='<p>يسمّي زر <strong>سيناريو</strong> في شريط الحالة أسفل الخريطة السيناريو المفتوح ويعدّ تجاوزاته، كما في السيناريو: الأساس | <strong>عدد التجاوزات</strong>: 0. انقر عليه، أو اختر <strong>المياه</strong>، <strong>السيناريوهات</strong>، للتبديل بين السيناريوهات أو لإضافة سيناريو أو نسخه أو إعادة تسميته أو حذفه. يعرض كل سيناريو في القائمة عدد تجاوزاته بين قوسين، وتوجد علامة اختيار عند المفتوح منها. يفتح الصف <strong>مدير السيناريوهات</strong> شجرة السيناريوهات والبدائل، أو قائمة السيناريوهات وحدها ما دام <strong>الوضع الأساسي</strong> مُعلَّماً.</p><p>الرسم والتسميات و<strong>الخصائص</strong> و<strong>الجداول</strong> والنتائج كلها تخص السيناريو المفتوح، وتحل الصفحة السيناريو المفتوح وحده. وتحل <strong>مقارنة السيناريوهات</strong>، الموصوفة في بندها، السيناريوهات الأخرى من نسخ. يُحفظ السيناريو المفتوح مع المشروع.</p>';
$ec_lang['lpn_guide_scn_marks_term']='أين تظهر التجاوزات';
$ec_lang['lpn_guide_scn_marks_def']='<p>على الخريطة، يُحاط العنصر الذي له تجاوز في السيناريو المفتوح بحلقة كهرمانية، ويُحاط العنصر الذي يرث تجاوزاً من سيناريو أصل أو بديل بحلقة رمادية متقطعة. وفي الطلب والقطر والخشونة ومعامل الفاقد الموضعي والطول، لا تظهر الحلقة إلا ما دامت <strong>الإعدادات</strong>، <strong>التصور المرئي</strong>، <strong>تسميات العقد</strong> أو <strong>تسميات الروابط</strong> تعرض تلك القيمة على الخريطة؛ أما تجاوز أي خاصية أخرى فله حلقته دائماً. وفي <strong>الجداول</strong> تحمل الخلية التي تحمل قيمة حددها السيناريو المفتوح عن يسارها النقطة المصمتة والسهم الموصوفين أدناه، ويعملان كما يعملان في <strong>الخصائص</strong>. ويعرض تلميحها البديل الذي يحملها، كما في البديل الفيزيائي: خط رئيسي أكبر. ويدرج <strong>إظهار السيناريوهات</strong>، في قائمة خلية الجدول، كل عنصر مرة لكل سيناريو.</p><p>لكل صف من <strong>الخصائص</strong> يمكن لسيناريو أن يتجاوزه علامة عن يساره. تعني النقطة المصمتة أن السيناريو المفتوح يتجاوز القيمة، وبالنقر عليها يُمسح التجاوز. ويرفع السهم فوق النقطة المصمتة التجاوز إلى أعلى: انقر عليه، وبعد تأكيد يبيّن أين تذهب القيمة، يُمسح التجاوز هنا ويُدخل في السيناريو الأصل. وتعني النقطة المجوفة أن القيمة موروثة، وبالنقر عليها تصبح القيمة المعروضة تجاوزاً. ويعني المثلث أن سيناريوهات دون هذا السيناريو تتجاوز القيمة، وبالنقر عليه تُمسح تجاوزاتها بعد تأكيد. وتحت الصف المتجاوَز ما يعيده المسح، كما في المسح يعيد 18 بوصة، وهي القيمة في الأساس. ولا يحوي مربع <strong>الإعدادات</strong> إلا النقطة المصمتة والمثلث، لأن كتابة قيمة هناك هي ما ينشئ التجاوز.</p><p>لإخفاء الحلقات، امسح تعليم <strong>إظهار علامات التجاوز على الخريطة</strong> في <strong>الإعدادات</strong>، <strong>الصفحة</strong>، أو اختر <strong>الخريطة</strong>، <strong>تنظيف الخريطة</strong>. ويُحفظ كلاهما في هذا المتصفح لا في المشروع. وتعلّم <strong>الجداول</strong> التجاوزات في الحالتين.</p>';
$ec_lang['lpn_guide_scn_make_term']='إنشاء التجاوزات ومسحها';
$ec_lang['lpn_guide_scn_make_def']='<p>حين يكون مفتوحاً سيناريو غير الأساس، يُخزَّن أي تعديل لقيمة يمكن للسيناريوهات تجاوزها تجاوزاً في السيناريو المفتوح، أياً كانت طريقته: الكتابة في <strong>الخصائص</strong>، أو تعديل خلية في <strong>الجداول</strong>، أو <strong>استبدال</strong> في <strong>بحث واستبدال</strong>، أو سحب عقدة أو إدخال إحداثياتها، أو <strong>تغيير النوع</strong> (النوع الجديد هو التجاوز)، أو <strong>لصق الخصائص في التحديد</strong>. ويُخزَّن الإعداد المكتوب في مربع <strong>الإعدادات</strong> تجاوزاً حين يمكن للسيناريوهات تجاوز ذلك الإعداد. ولا يتغير الأساس. وفي الأساس تغيّر التعديلات نفسها الشبكة ذاتها وتصل إلى كل سيناريو لم يتجاوز القيمة.</p><p>يختلف سلوك <strong>حذف</strong>. ففي سيناريو، لا يزيل <strong>حذف</strong> عنصراً موجوداً في الأساس. بل يجعل العنصر غير فعّال في السيناريو المفتوح، وكذلك أنابيبه إن كان عقدة، وتذكر رسالة ذلك. ويبقى العنصر في الرسم وفي السيناريوهات الأخرى. والعنصر المرسوم والسيناريو مفتوح غير فعّال في الأساس وفعّال في ذلك السيناريو، ويزيله <strong>حذف</strong> في ذلك السيناريو. ويحذف حذف عنصر في الأساس تجاوزاته في كل سيناريو أيضاً، بعد سؤال يعدّها. ويتبع الشكل القاعدة نفسها التي يتبعها العنصر. أما المشتركون فلا ينتمون إلى أي سيناريو ويُحذفون حذفاً تاماً.</p><p>يفتح الصف <strong>مدير التجاوزات</strong> في قائمة <strong>السيناريوهات</strong> قائمة بكل تجاوزات السيناريو المفتوح حسب الفئة، كل منها بجانب القيمة الموروثة التي يحل محلها. ورسم السلسلة الزمنية على الخريطة الذي فتحه السيناريو أو نقله أو غيّره صف مستقل. علّم الصفوف وانقر على <strong>مسح التجاوزات المحددة</strong>، أو انقر على <strong>مسح التجاوز</strong> في صف واحد، أو انقر على <strong>مسح كل التجاوزات</strong>. فتعود كل قيمة إلى القيمة الموروثة، ويعكس <strong>تراجع</strong> ذلك. اختر معرّفاً في القائمة للانتقال إلى العنصر على الخريطة. وتمسح النقطة في <strong>الخصائص</strong> وصف <strong>مسح التجاوز</strong> في قائمة خلية <strong>الجداول</strong> تجاوزاً واحداً في كل مرة.</p>';
$ec_lang['lpn_guide_scn_scope_term']='ما يمكن للسيناريو تجاوزه وما لا يمكنه';
$ec_lang['lpn_guide_scn_scope_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>الخصائص</strong></td><td>كل خاصية لعقدة أو رابط عدا المدرجة أدناه، ومنها موضعها وكونها فعّالة ونوعها (<strong>تغيير النوع</strong>). ويمكن للنص أن يتجاوز كلماته وموضعه وحجمه ومحاذاته وسماكته وزاويته وكونه معروضاً. ويمكن للشكل أن يتجاوز كونه معروضاً. ويمكن دائماً تجاوز الخاصية المخصصة. وتُحفظ الخصائص في الفئات: <strong>فيزيائي</strong>، و<strong>الطلب</strong>، و<strong>الطوبولوجيا الفعّالة</strong>، و<strong>الإعدادات الابتدائية</strong>، و<strong>المكوّن</strong>، و<strong>تدفق الحريق</strong>، و<strong>تكلفة الطاقة</strong>، و<strong>خصائص مخصصة</strong>، والنص، و<strong>العرض</strong>، و<strong>الحساب</strong>.</td></tr><tr><td><strong>الإعدادات</strong></td><td>الإعدادات المحفوظة مع المشروع، عدا المدرجة أدناه: خيارات الحساب (مثل مضاعف الطلب ومدة التشغيل الكلية وخطوة الزمن الهيدروليكية وطريقة الاحتكاك)، ونمط الطلب الافتراضي، والقيم المعطاة للعناصر الجديدة، وإعدادات العرض (الأحجام والألوان والتسميات والكنتورات وعرض الخريطة ورسوم السلاسل الزمنية على الخريطة).</td></tr><tr><td><strong>متطابق في كل سيناريو</strong></td><td>المعرّف و<strong>الوصف</strong> و<strong>الوسم</strong> للعنصر؛ والعقدتان الطرفيتان للرابط وانعطافاتها؛ والمشتركون ونقاط الشكل؛ والوحدات ونظام الإحداثيات؛ ومحتويات <strong>المكتبات</strong> (الأنماط والمنحنيات وأنواع الأنابيب وقوائم التجهيزات والضوابط والقواعد). ويغيّر تعديل أي منها كل سيناريو. ويمكن لسيناريو أن يوجّه عنصراً إلى منحنى أو نوع أنبوب أو قائمة تجهيزات أو نمط مختلف، لكنه لا يستطيع تغيير ما فيها.</td></tr></tbody></table>';
$ec_lang['lpn_guide_scn_example_term']='مثال على Net1';
$ec_lang['lpn_guide_scn_example_def']='<p>افتح المثال Net1. تدرج المقارنة أدناه أيضاً سيناريوهات المثال نفسه، Max day وPeak hour وفرعيهما لانكسار الخط الرئيسي، وهي غير مستخدمة هنا. اختر <strong>المياه</strong>، <strong>السيناريوهات</strong>، <strong>سيناريو جديد…</strong>، واكتب Larger main، وانقر <strong>موافق</strong>. حدد الأنبوب 10 على الخريطة وأدخل 24 لـ<strong>القطر</strong> في <strong>الخصائص</strong>؛ ففي الأساس 18 بوصة، تظهر تحت الحقل بصيغة سيناريو الأساس: 18. اختر الأساس في قائمة <strong>السيناريوهات</strong>، واختر <strong>سيناريو جديد…</strong> مرة أخرى، واكتب Max day 1.8، وأدخل 1.8 لـ<strong>مضاعف الطلب</strong> في <strong>الإعدادات</strong>، <strong>الحساب</strong>، <strong>الهيدروليكا</strong>. ثم اختر <strong>المياه</strong>، <strong>التقارير</strong>، <strong>مقارنة السيناريوهات</strong>.</p><table class="lpn-notes-table"><tbody><tr><td></td><td></td><td></td><td colspan="3"><strong>أدنى ضغط</strong></td><td colspan="3"><strong>أعلى سرعة</strong></td></tr><tr><td><strong>سيناريو</strong></td><td><strong>عدد التجاوزات</strong></td><td><strong>مضاعف الطلب</strong></td><td><strong>ملتقى</strong></td><td><strong>الضغط (psi)</strong></td><td><strong>الزمن (hr)</strong></td><td><strong>الرابط</strong></td><td><strong>السرعة (ft/sec)</strong></td><td><strong>الزمن (hr)</strong></td></tr><tr><td>الأساس</td><td>0</td><td>1</td><td>N32</td><td>108</td><td>14:00</td><td>L11</td><td>2.76</td><td>16:00</td></tr><tr><td>Larger main</td><td>1</td><td>1</td><td>N32</td><td>109</td><td>14:00</td><td>L11</td><td>2.87</td><td>16:00</td></tr><tr><td>Max day 1.8</td><td>1</td><td>1.8</td><td>N32</td><td>15.78</td><td>9:00</td><td>L10</td><td>3.49</td><td>9:00</td></tr></tbody></table><p>مدة التشغيل الكلية 24:00 في جميعها، فكل أدنى ضغط وأعلى سرعة هو القيمة القصوى على امتداد اليوم، في الوقت المبيّن. يرفع الخط الرئيسي الأكبر أدنى ضغط بنحو 1 psi. ويخفضه المضاعف 1.8 إلى 15.78 psi عند 9:00، وتنتقل أعلى سرعة إلى الأنبوب 10. ويحمل كل سيناريو أُنشئ هنا تجاوزاً واحداً، ويحتفظ الأساس بقيمه.</p>';
$ec_lang['lpn_guide_scn_notes_term']='نقاط للانتباه';
$ec_lang['lpn_guide_scn_notes_def']='<ul><li>التجاوز المساوي للقيمة الموروثة يبقى تجاوزاً. فهو يُعدّ، ويعلّمه <strong>مدير التجاوزات</strong> (نفسها).</li><li><strong>الوضع الأساسي</strong> إعداد لهذا المتصفح لا للمشروع. وهو معطَّل للمشروع الذي لا يستطيع عرض سيناريوهاته وبدائله. وتوصف البدائل و<strong>مدير السيناريوهات</strong> في المساعدة أعلى هذا البند.</li><li>يحتفظ <strong>تراجع</strong> بـ 20 خطوة. وتعيد كل خطوة السيناريوهات والسيناريو المفتوح مع الرسم، فيمكن التراجع عن إضافة سيناريو وإعادة تسميته وحذفه.</li><li>يكتب تصدير ملف EPANET السيناريو المفتوح وحده، بالقيم ومواضع العقد التي يقرؤها ذلك السيناريو. أما السيناريوهات نفسها فتُسجَّل في ملف المشروع وحده.</li></ul>';
// The Scenario comparison chapter beyond its opening paragraphs (lpn_guide_text_scncmp_box), copied into
// the box's entry by renderGuideBoxes() from <template id="lpn_guide_more_lpn_scncmp_box">. Task 785.
$ec_lang['lpn_guide_cmp_cols_term']='ما يحويه الجدول';
$ec_lang['lpn_guide_cmp_cols_def']='<table class="lpn-notes-table"><tbody><tr><td>السيناريو</td><td>اسم السيناريو. ويُعلَّم السيناريو المفتوح (مفتوح حالياً).</td></tr><tr><td><strong>عدد التجاوزات</strong></td><td>تجاوزات السيناريو نفسه، محسوبة كما في قائمة <strong>السيناريوهات</strong>. وخيار الحساب مثل مضاعف الطلب يُعدّ واحداً، ويُعدّ التجاوز المساوي للقيمة الموروثة.</td></tr><tr><td><strong>مضاعف الطلب</strong>، <strong>مدة التشغيل الكلية</strong>، <strong>خطوة الزمن الهيدروليكية</strong></td><td>القيم التي حُلَّ السيناريو بها، سواء قيمه الخاصة أو قيم المشروع. ويعرض السيناريو الساكن شرطة لخطوة الزمن.</td></tr><tr><td><strong>أدنى ضغط</strong>: الملتقى، <strong>الضغط</strong>، <strong>الزمن (hr)</strong></td><td>أدنى ضغط عند <strong>ملتقى</strong>، في ثلاثة أعمدة: معرّف الملتقى، والضغط، والوقت الذي يحدث فيه. وتُستبعد الخزانات والصهاريج لأن لكل منها علواً ثابتاً.</td></tr><tr><td><strong>أعلى سرعة</strong>: الرابط، <strong>السرعة</strong>، <strong>الزمن (hr)</strong></td><td>أعلى سرعة في أنبوب أو صمام، في ثلاثة أعمدة: معرّف الرابط، والسرعة، والوقت الذي تحدث فيه. وتُستبعد المضخات.</td></tr></tbody></table>';
$ec_lang['lpn_guide_cmp_run_term']='السيناريوهات الساكنة وسيناريوهات الفترة الممتدة';
$ec_lang['lpn_guide_cmp_run_def']='<p>يُشغَّل السيناريو الذي <strong>مدة التشغيل الكلية</strong> له أكبر من 0 على الفترة كلها بمحرك EPANET. وأدنى ضغط وأعلى سرعة له هما القيمتان القصويان على كل خطوة زمنية، ومع كل منهما وقته. ويُحل السيناريو الذي <strong>مدة التشغيل الكلية</strong> له 0 عند لحظة واحدة. ومدة التشغيل الكلية أحد الخيارات التي يمكن للسيناريو تجاوزها، فيمكن لجدول واحد أن يحوي النوعين.</p>';
$ec_lang['lpn_guide_cmp_notes_def']='<ul><li>السيناريو الذي لا يمكن حله يعرض السبب بدلاً من نتيجتيه، مثل أن ملتقى لا مسار له إلى مصدر بعد جعل أنبوب غير فعّال. وتُحل السيناريوهات الأخرى مع ذلك. والسيناريو الذي لم يتقارب يعرض آخر نتائجه ورسالة.</li><li>تذكر الكتلة فوق الجدول، <strong>متطابق في كل سيناريو</strong>، طريقة الاحتكاك والوحدات والدقة والحد الأقصى للمحاولات. ويُستبعد من الكتلة الإعداد الذي يختلف بين السيناريوهات.</li><li>لا حدّ للنجاح أو الإخفاق. اقرأ الأرقام قياساً إلى معايير تصميم النظام الذي يجري نمذجته.</li><li>يقارن المثال الوارد في بند <strong>مدير السيناريوهات</strong> سيناريوهات على Net1.</li></ul>';
// The Libraries chapter, in the entry for the Libraries box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_library_box">. Written from the code and held by
// dev/lpn-spike/user-guide-library-harness.js.
$ec_lang['lpn_guide_lib_kinds_term']='ما يحويه كل قسم';
$ec_lang['lpn_guide_lib_kinds_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>الأنماط</strong></td><td>قائمة مضاعِفات تتكرر ما دام التشغيل مستمراً، مضاعِف لكل خطوة زمنية للنمط. والنمط الجديد 24 مضاعِفاً قيمة كل منها 1. ويملأ لصق عمود من جدول بيانات مربع <strong>المضاعِفات</strong>. ويُعلَّم نمط الطلب الافتراضي بـ (افتراضي) ويُختار في <strong>الإعدادات</strong>، <strong>الحساب</strong>، <strong>الهيدروليكا</strong>.</td></tr><tr><td><strong>المنحنيات</strong></td><td>أربعة أنواع تُختار بوصفها <strong>نوع المنحنى</strong>: <strong>علو المضخة</strong>، و<strong>كفاءة المضخة</strong>، و<strong>حجم الصهريج</strong>، و<strong>فقدان ضغط الصمام</strong>. تُدخل النقاط في شبكة تقبل عموداً ملصوقاً من جدول بيانات أو أسطراً منسوخة من ملف EPANET. ويُلائَم منحنى علو المضخة ذو النقطة الواحدة أو ذو النقاط الثلاث التي تبدأ عند تدفق صفر، ويبيّن سطر <strong>المعادلة</strong> الملاءمة؛ وتُقرأ النقطة الواحدة نقطة تصميم، علو إغلاقها 1.33334 ضعف علوها وتدفقها الأقصى ضعف تدفقها، كما يقرؤها EPANET. وأي منحنى آخر لعلو المضخة، وكل نوع من الأنواع الأخرى، يصل نقاطه بخطوط مستقيمة. وتذكر المضخة أو الصمام منحناه في <strong>الخصائص</strong>، حيث يفتح آخر خيار في قائمة المنحنيات، <strong>تحرير المنحنيات…</strong>، هذا القسم.</td></tr><tr><td><strong>أنواع الأنابيب</strong></td><td>تعريف للقطر والخشونة ومعاملات التفاعل تشير إليه عدة أنابيب. ويمكن ترك خاصية فارغة في التعريف ثم إدخالها لكل أنبوب. وفي <strong>الخصائص</strong> تكون القيم التي يذكرها نوع الأنبوب معطَّلة، وينسخها <strong>فصل عن نوع الأنبوب</strong> إلى الأنبوب ويوقف استخدام الأنبوب للنوع.</td></tr><tr><td><strong>التجهيزات</strong></td><td>قوائم تجهيزات مع كمية لكل منها، تُجمع في معامل فاقد موضعي واحد، k، لأنبوب أو نوع أنبوب. والتجهيزات المعروضة هي الثلاثة عشر الواردة في الجدول 3.3 من دليل مستخدم EPANET 2.2 و<strong>تجهيزة أخرى</strong>. ويؤدي اختيار أحدها إلى نسخ معامله إلى الصف، حيث يمكن تغييره.</td></tr><tr><td><strong>الضوابط</strong></td><td>عبارة واحدة لكل ضابط، بصياغة EPANET، كما في <code>LINK id OPEN IF NODE id BELOW value</code>. وتحت كل منها يذكر المربع هل فُهمت.</td></tr><tr><td><strong>القواعد</strong></td><td>عدة أسطر لكل قاعدة، بصياغة EPANET: RULE وIF وAND وOR وTHEN وELSE وPRIORITY. وتحت كل منها يذكر المربع هل قُرئت.</td></tr></tbody></table>';
$ec_lang['lpn_guide_lib_refs_term']='إعادة التسمية والحذف وما يشير إلى بند';
$ec_lang['lpn_guide_lib_refs_def']='<p>يُغيَّر المعرّف في قسمه. ولا يُقبل معرّف فارغ ولا معرّف مستخدم في القسم نفسه. وتنقل إعادة تسمية بند كل إشارة إليه، في الأساس وفي كل سيناريو. وفي النمط، الإشارات هي نمط طلب الملتقى ونمط كل فئة من فئات طلبه، ونمط طلب المشترك، ونمط علو الخزان، ونمط سرعة المضخة، ونمط الطلب الافتراضي.</p><p>يمكن حذف نمط قيد الاستخدام، وتُمسح كل إشارة إليه. وإن كان نمط الطلب الافتراضي، يذكر إشعار ما تستخدمه الملتقيات التي لا نمط لها الآن. أما المنحنى أو نوع الأنبوب أو قائمة التجهيزات القيد الاستخدام فلا يُحذف. وتسمّي الرسالة العناصر التي تستخدمه، ويجب أولاً إعطاء كل منها منحنى آخر أو فصله عن النوع أو القائمة.</p>';
$ec_lang['lpn_guide_lib_scn_term']='المكتبات والسيناريوهات';
$ec_lang['lpn_guide_lib_scn_def']='<p><strong>المكتبات</strong> واحدة في كل سيناريو. ويمكن لسيناريو أن يوجّه عنصراً إلى منحنى أو نوع أنبوب أو قائمة تجهيزات أو نمط مختلف، وهذا تجاوز لذلك العنصر، لكن محتويات البند لا تُتجاوز. وتعديل نمط أو منحنى أو نوع أنبوب أو قائمة تجهيزات يغيّره في كل سيناريو، أياً كان السيناريو المفتوح. وينطبق الأمر نفسه على مجموعة الضوابط: يختار السيناريو مجموعة الضوابط التي يستخدمها، لكن تعديل الضوابط والقواعد داخل مجموعة يغيّر تلك المجموعة في كل سيناريو يشغّلها. أما نمط الطلب الافتراضي فإعداد لا بند، ويمكن أن يكون لكل سيناريو نمطه.</p><p>الضابط أو القاعدة التي تشير إلى عنصر غير فعّال في السيناريو المفتوح يُتجاهل في تشغيل ذلك السيناريو، ويدرجه مربع <strong>المكتبات</strong>. وما يشير إلى عنصر ليس في المشروع يُتجاهل أيضاً، مع تحذير.</p>';
$ec_lang['lpn_guide_lib_ctl_term']='الضوابط والقواعد في التشغيل';
$ec_lang['lpn_guide_lib_ctl_def']='<p>الضابط عبارة واحدة، مثل LINK 10 OPEN AT TIME 1. والقاعدة كتلة من الأسطر تبدأ بـ RULE. اكتب الكلمات المفتاحية بالإنجليزية أياً كانت لغة الصفحة، والأرقام بوحدات المشروع. تُدرج <strong>إضافة ضابط</strong> عبارة مبنية من هذه الشبكة، جاهزة للتعديل.</p><p>لا تغيّر الضوابط والقواعد نتيجة إلا في محاكاة الفترة الممتدة، أي حين تكون <strong>مدة التشغيل الكلية</strong> أكبر من 0. ولا يتغير الحل الساكن بأي منهما. ويُحفظ كلاهما مع المشروع ويُكتب في ملف EPANET.</p>';
$ec_lang['lpn_guide_lib_import_term']='استيراد المكتبات من مشروع آخر';
$ec_lang['lpn_guide_lib_import_def']='<p>يفتح <strong>ملف</strong>، <strong>استيراد…</strong>، <strong>المكتبات…</strong> ملف مشروع آخر وينسخ منه مكتبات كاملة إلى هذا المشروع. ويُتخطى البند الذي اسمه مستخدم هنا ويُدرج، فلا يتغير شيء موجود هنا. ويظهر تحذير حين يذكر الملف والمشروع كمية بوحدتين مختلفتين، وتُستورد البنود كما كُتبت. وتُدرج <strong>أنواع الأنابيب</strong> التي تشير إلى قائمة تجهيزات ليست في هذا المشروع؛ استورد مكتبة التجهيزات من الملف نفسه لحلها.</p>';
$ec_lang['lpn_guide_lib_example_def']='<p>افتح المثال Net1 واختر <strong>المياه</strong>، <strong>المكتبات</strong>. تحوي <strong>الأنماط</strong> النمط 1، Demand Pattern، بـ 12 مضاعِفاً تفصل بينها ساعتان، وتغطي 24:00، وهو معلَّم (افتراضي). وتحوي <strong>المنحنيات</strong> المنحنى 1، Pump Curve، للمضخة 9، وهو منحنى <strong>علو المضخة</strong> بنقطة واحدة، 1500 gpm عند 250 ft. وتحوي <strong>الضوابط</strong> عبارتين: تفتح الأولى الرابط 9 حين تهبط العقدة 2 دون 110، وتغلقه الثانية حين ترتفع العقدة 2 فوق 140. وتحوي <strong>القواعد</strong> قاعدتين تختبران ساعة الوقت ومستوى الصهريج 2.</p><p>اختر <strong>المياه</strong>، <strong>احسب</strong>، ثم <strong>المياه</strong>، <strong>التقارير</strong>، <strong>تغيّرات الحالة</strong>. المضخة L9 الآن مغلقة عند 10:00، والآن مفتوحة عند 15:00، والآن مغلقة عند 21:00، والصهريج N2 يفرغ الآن عند 22:00. في <strong>الضوابط</strong>، غيّر 140 إلى 135 في الضابط الثاني، واختر <strong>المياه</strong>، <strong>احسب</strong> مرة أخرى. ينتقل الإغلاق الأخير إلى 20:00، ويفرغ الصهريج N2 الآن عند 21:00.</p>';
$ec_lang['lpn_guide_lib_notes_def']='<ul><li>يتكرر النمط ما دام التشغيل مستمراً، فلا حاجة إلى أن يغطي التشغيل كله.</li><li>لا مكان في ملف EPANET لنوع أنبوب أو قائمة تجهيزات. يحمل الملف الأرقام التي يقرؤها كل أنبوب، ويذكر التصدير أي الأنابيب سُوّيت.</li><li>يُحفظ موضع مربع <strong>المكتبات</strong> وحجمه في هذا المتصفح. وتُحفظ البنود مع المشروع.</li></ul>';
// The Properties chapter, in the entry for the Properties box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_popup">. Held by dev/lpn-spike/user-guide-properties-harness.js.
$ec_lang['lpn_guide_prop_open_term']='فتح الخصائص';
$ec_lang['lpn_guide_prop_open_def']='<p>في وضع <strong>تحديد</strong>، انقر عقدة أو رابط أو نصاً أو مشتركاً لفتح <strong>الخصائص</strong> بجواره، أو حيث نُقل المربع آخر مرة. انقر مع Shift عنصراً آخر لإضافته إلى التحديد. وحين يُحدَّد أكثر من عنصر يدرج المربع ما يمكن ضبطه على جميعها دفعة واحدة (انظر عدة عناصر محددة، أدناه). ولا مربع <strong>الخصائص</strong> للشكل، لأن نقاطه تُحرَّر على الخريطة.</p><p>تضم قائمة النقر الأيمن لعقدة أو رابط <strong>نسخ الخصائص</strong> و<strong>لصق الخصائص في التحديد</strong> و<strong>رسم السلسلة الزمنية</strong>. وعلى شاشة اللمس اضغط مطولاً على العنصر للحصول على القائمة نفسها. ويحتاج <strong>رسم السلسلة الزمنية</strong> إلى نتائج محاكاة الفترة الممتدة.</p>';
$ec_lang['lpn_guide_prop_edit_term']='تعديل قيمة';
$ec_lang['lpn_guide_prop_edit_def']='<p>تسري القيمة حين يُثبَّت الحقل، بمغادرته أو بالضغط على Enter. وتُقرأ بالوحدة المذكورة في تسميتها دون تحويل، وتتبعها تسمية الخريطة و<strong>الجداول</strong> والنتائج. والقيم المحسوبة صفوف للقراءة فقط دون مربع للكتابة. وهي في الرابط تتبع مُدخلاتها، وفي العقدة تقع بينها. وهي نتائج آخر حساب، في الوقت المبيّن، وحين تُمسح <strong>إعادة الحساب تلقائياً</strong> تكون نتائج آخر <strong>احسب</strong>.</p><p>يعرض الأنبوب الذي يستخدم نوع أنبوب القيم التي يذكرها النوع معطَّلة. انقر <strong>فصل عن نوع الأنبوب</strong> لنسخ تلك القيم إلى الأنبوب وتعديلها هناك.</p>';
$ec_lang['lpn_guide_prop_id_term']='المعرّف';
$ec_lang['lpn_guide_prop_id_def']='<p>يُحرَّر المعرّف في شريط العنوان. ولا يجوز أن يحوي مسافة أو علامة اقتباس، ولا يجوز أن يكون معرّف عقدة معرّف عقدة أخرى، ولا معرّف رابط معرّف رابط آخر. ويجوز أن يكون للعقدة والرابط المعرّف نفسه. والمعرّف المرفوض يترك القديم في مكانه ويعرض رسالة. وتحمل إعادة تسمية عنصر تجاوزاته في السيناريوهات معه.</p>';
$ec_lang['lpn_guide_prop_scn_term']='في سيناريو';
$ec_lang['lpn_guide_prop_scn_def']='<p>في سيناريو غير الأساس، يُخزَّن تعديل قيمة يمكن للسيناريوهات تجاوزها تجاوزاً للسيناريو المفتوح، ويُعلَّم الصف عن يساره. يصف بند <strong>مدير السيناريوهات</strong> العلامات ويدرج ما هو متماثل في كل سيناريو: المعرّف و<strong>الوصف</strong> و<strong>الوسم</strong>. ولا قيم سيناريو للمشترك. ويُبقي التبديل بين السيناريوهات <strong>الخصائص</strong> مفتوحة على العنصر نفسه، فتعرض قيم السيناريو المفتوح الآن.</p>';
$ec_lang['lpn_guide_prop_multi_term']='عدة عناصر محددة';
$ec_lang['lpn_guide_prop_multi_def']='<p>يقرأ العنوان مثلاً 2 محددان. وللمربع قسم لكل نوع من العناصر في التحديد، عنوانه اسم النوع وعدد عناصره، كما في الأنابيب (2)، ويمكن طي كل قسم. ويدرج القسم الخصائص التي في <strong>الجداول</strong> أعمدة والتي يمكن ضبطها على كل عنصر فيه. ولا تُدرج النتائج ولا القيم التي يذكرها نوع الأنبوب. ويعرض الصف القيمة المشتركة بين العناصر، أو متفاوتة حيث تختلف.</p><p>تؤدي كتابة قيمة في صف إلى ضبطها على كل عنصر من ذلك النوع في التحديد. والصف الذي لا يُلمس لا يكتب شيئاً. ويذكر إشعار العدد، كما في تم ضبط القطر (بوصة) على 2.، ويعكس <strong>تراجع</strong> واحد الصف كله. وفي سيناريو غير الأساس تُخزَّن القيم تجاوزات.</p>';
$ec_lang['lpn_guide_prop_example_def']='<p>افتح المثال Net1 وانقر الأنبوب 10. تدرج <strong>الخصائص</strong> المدخلات ثم النتائج في الوقت المبيّن: <strong>التدفق</strong> 1866.2 gpm، و<strong>السرعة</strong> 2.4 ft/sec، و<strong>فقدان الضغط</strong> 19.12 ft H2O.</p><p>انقر الأنبوب 113 ثم انقر الأنبوب 31 مع Shift. يقرأ العنوان 2 محددان، والقسم الوحيد هو الأنابيب (2)، ويعرض <strong>القطر</strong> متفاوت، لأن الأنبوب 31 قطره 6 بوصات والأنبوب 113 قطره 8 بوصات. أدخل 10 لـ<strong>القطر</strong>. يقرأ الإشعار تم ضبط <strong>القطر</strong> (بوصة) على 2.، وقطر كل من الأنبوبين 10 بوصات، ويعيدهما <strong>تراجع</strong> واحد إلى 6 و8 بوصات.</p>';
// The Settings chapter, in the entry for the Settings box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_settings_box">. Held by dev/lpn-spike/user-guide-settings-harness.js.
$ec_lang['lpn_guide_set_where_term']='الأقسام وأين تُحفظ الإعدادات';
$ec_lang['lpn_guide_set_where_def']='<p>تقفز القائمة عن يسار المربع إلى قسم أو عنوان فرعي. والأقسام هي <strong>التصور المرئي</strong> (<strong>تسميات العقد</strong>، و<strong>ألوان العُقَد</strong>، و<strong>تسميات الروابط</strong>، و<strong>ألوان الروابط</strong>، و<strong>مشترك</strong>، و<strong>الكل</strong>)، و<strong>الخريطة</strong>، و<strong>الصفحة</strong>، و<strong>العناصر</strong> (<strong>بادئات المعرّفات</strong>، و<strong>قيم الإنشاء</strong>، و<strong>خصائص مخصصة</strong>)، و<strong>الحساب</strong> (<strong>الحلّال</strong>، و<strong>الوحدات</strong>، و<strong>الوقت</strong>، و<strong>الهيدروليكا</strong>، و<strong>الطاقة</strong>، و<strong>جودة المياه</strong>)، و<strong>شكر وتقدير</strong>. ويذكر كل عنوان فرعي هل إعداداته <strong>محفوظ مع المشروع</strong> أو <strong>محفوظ في هذا المتصفح</strong>. ويُحفظ كل شيء مع المشروع عدا الإعدادات تحت <strong>الصفحة</strong> وصفاً واحداً في <strong>الحلّال</strong>، <strong>إظهار صندوق تقدم التشغيل</strong>، المعلَّم على صفّه نفسه بعبارة <strong>محفوظ في هذا المتصفح</strong>.</p><p>يدرج تبويب <strong>الإعدادات</strong> في <strong>الجداول</strong> الإعدادات نفسها صفوفاً، بـ<strong>الفئة</strong> و<strong>القيمة</strong>، فيمكن العثور على الإعداد وتدقيقه هناك أيضاً.</p>';
$ec_lang['lpn_guide_set_search_term']='البحث';
$ec_lang['lpn_guide_set_search_def']='<p>اكتب كلمة أو أكثر في <strong>البحث في الإعدادات</strong> لإدراج الإعدادات التي تذكرها جميعاً فقط، في الاسم أو في التلميح. والكلمة التي تطابق عنواناً تعرض كل إعداد تحت ذلك العنوان. فمثلاً تدرج opacity <strong>عتامة الرمز (0 إلى 1)</strong> و<strong>عتامة الصورة الخلفية (0 إلى 1)</strong>؛ وتدرج opacity symbol الأول وحده؛ وتدرج sprinklers <strong>أسّ الرشاش</strong>، الذي يذكر تلميحه الرشاشات ولا يذكرها اسمه. والبحث لا يغيّر أي إعداد.</p>';
$ec_lang['lpn_guide_set_scn_term']='الإعدادات في سيناريو';
$ec_lang['lpn_guide_set_scn_def']='<p>في سيناريو غير الأساس، تُخزَّن القيمة المكتوبة لإعداد يمكن للسيناريوهات تجاوزه تجاوزاً، ويُعلَّم الصف بنقطة مصمتة. ويعلّم المثلث إعداداً تتجاوزه سيناريوهات دون المفتوح. ويدرج بند <strong>مدير السيناريوهات</strong> الإعدادات التي يمكن تجاوزها. والوحدات واحدة في كل سيناريو. ويُعتَّم استعادة الافتراضي خارج الأساس، ويُرفض تطبيق قيم العناصر الجديدة هذه على كل عنصر موجود هناك، لأنه يغيّر الرسم نفسه.</p>';
$ec_lang['lpn_guide_set_units_term']='تغيير وحدة';
$ec_lang['lpn_guide_set_units_def']='<p>لكل كمية وحدتها في <strong>الوحدات</strong>. وحين تُدخل قيم في المشروع بتلك الوحدة، يطرح تغييرها سؤالاً أولاً. يعيد <strong>تحويل</strong> كتابة الأرقام بالتحويل، مقرَّبة إلى عدد <strong>الخانات العشرية</strong> الذي تعطيه (الفارغ يعني بلا تقريب)، فتبقى الشبكة هي نفسها فيزيائياً؛ ويعيد <strong>تراجع</strong> واحد الأرقام والوحدة. ويُبقي <strong>إبقاء</strong> كل رقم كما كُتب ويقرؤه بالوحدة الجديدة. ويترك <strong>إلغاء</strong> كل شيء كما كان.</p><p>مثال على Net1: اختر mm لـ<strong>القطر</strong> في <strong>الوحدات</strong>. مع ترك الحقل فارغاً، يعيد <strong>تحويل</strong> كتابة 13 قيمة، ويقرأ الأنبوب 10 القيمة 457.2 mm. ويترك <strong>إبقاء</strong> القيم الثلاث عشرة كما هي، ويقرأ الأنبوب 10 القيمة 18 mm.</p>';
$ec_lang['lpn_guide_set_assets_term']='العناصر الجديدة، وتطبيق القيم على الموجودة';
$ec_lang['lpn_guide_set_assets_def']='<p><strong>بادئات المعرّفات</strong> و<strong>قيم الإنشاء</strong> للعناصر التي ترسم من الآن فصاعداً. ولا تغيّر العناصر المرسومة سابقاً. ويعطي <strong>تطبيق على الكل</strong>، بجانب <strong>بادئة المعرّف</strong>، كل عنصر موجود من ذلك النوع معرّفاً يبدأ بالبادئة؛ ويحتفظ كل منها برقمه، ولا يتغير المعرّف الذي لا ينتهي برقم. ويستبدل تطبيق قيم العناصر الجديدة هذه على كل عنصر موجود تلك الخصائص في كل عنصر موجود، بعد سؤال، لكن للخصائص التي تظهر تسمياتها على الخريطة فقط. ويعكسه <strong>تراجع</strong>.</p>';
$ec_lang['lpn_guide_set_reset_term']='استعادة الافتراضي وابدأ من جديد';
$ec_lang['lpn_guide_set_reset_def']='<p>يسأل استعادة الافتراضي أولاً، ثم يعيد <strong>بادئات المعرّفات</strong> وقيم العناصر الجديدة وإعدادات الحلّال ومظهر الخريطة وموضع المفتاح والتسميات الظاهرة في المشروع المفتوح إلى قيمها الأصلية. ولا تتغير الشبكة، ولا تتأثر المشاريع الأخرى، ويعيد <strong>تراجع</strong> واحد الإعدادات.</p><p>يسأل <strong>ابدأ من جديد</strong> أولاً، ثم يحذف كل مشروع وكل صورة خلفية وكل الإعدادات واختيارات الوحدات المحفوظة في هذا المتصفح، ويعيد تحميل الصفحة كما يراها زائر جديد. ولا يمكن التراجع عنه.</p>';
// The Toolbar chapter (Task 785), terms in the Toolbar section above its rows. Held by
// dev/lpn-spike/user-guide-toolbar-harness.js.
$ec_lang['lpn_guide_tb_row_term']='قراءة صف';
$ec_lang['lpn_guide_tb_row_def']='<p>كل صف زر واحد في شريط الأدوات، بترتيب الشريط، وبينها فاصل بين المجموعات. ويعرض الصف أيقونة الزر واسمه وتلميحه، ثم مفاتيحه. وحيث يؤدي صف في القوائم الأمر نفسه، يعرض الصف أيضاً مسار القائمة بعد كلمتي موجود أيضاً في. والنقر على صف يشير إلى الزر في شريط الأدوات ولا يشغّل الزر أبداً. وحين لا يكون الزر على الشاشة يفتح الصف صف القائمة الذي يؤدي الأمر نفسه.</p>';
$ec_lang['lpn_guide_tb_dim_term']='الأسماء المعتَّمة';
$ec_lang['lpn_guide_tb_dim_def']='<p>الاسم المعتَّم يخص زراً ليس على الشاشة الآن. والزر الظاهر على الشاشة غير معتَّم، سواء أمكنه العمل في تلك اللحظة أم لا. ويُعتَّم <strong>احسب</strong> ما دام <strong>إعادة الحساب تلقائياً</strong> معلَّماً، لأن الزر لا يظهر إلا حين يُمسح ذلك الإعداد.</p><p>على هاتف في الوضع الطولي لا يبقى في شريط الأدوات إلا عناصر التشغيل الخمسة. وكل اسم آخر معتَّم، والنقر على أحدها يفتح صف القائمة الذي يؤدي الأمر نفسه. ولزر <strong>اللوحة السفلية</strong> لا صف في القوائم، فلا يقول صفه إلا إن عنصر التحكم ليس على الشاشة.</p>';
$ec_lang['lpn_guide_tb_two_term']='أزرار بمثلث في الزاوية';
$ec_lang['lpn_guide_tb_two_def']='<p>لـ <strong>إظهار الكل</strong> و<strong>تحديد بنافذة</strong> مثلث صغير في الزاوية السفلية اليمنى. والضغط على الزر مرة ثانية، دون ضغط شيء بينهما، يغيّره: يصبح <strong>إظهار الكل</strong> <strong>تكبير منطقة</strong>، ويدور <strong>تحديد بنافذة</strong> بين شكل النافذة والحبل والمضلع. والنقر على زاوية <strong>إظهار الكل</strong> يدخل <strong>تكبير منطقة</strong> فوراً، دون ملاءمة العرض.</p>';
// The Menus chapter (Task 785), two terms after the ruled keys table. Held by dev/lpn-spike/user-guide-menus-harness.js.
$ec_lang['lpn_guide_mn_list_term']='قراءة قائمة القوائم';
$ec_lang['lpn_guide_mn_list_def']='<p>ترسم القائمة من القوائم نفسها: <strong>ملف</strong> و<strong>تحرير</strong> و<strong>الخريطة</strong> و<strong>المياه</strong> و<strong>مساعدة</strong>، كل منها تحت عنوانه، مع صفوف القائمة المنبثقة مزاحة تحت الصف الذي يفتحها وفاصل بين المجموعات. وتستبعد الصفوف المخفية الآن والعناوين داخل قائمة والصفوف المسمّاة من المشروع أو المتصفح، مثل أسماء السيناريوهات. وتصل إلى عمق قائمة منبثقة واحدة، ولا بند فيها لقائمة اللغة. والصف المعطَّل الآن يبقى مدرجاً، دون علامة تدل على تعطيله. والنقر على صف يفتح القائمة والقائمة المنبثقة والصف مشار إليه. ولا يشغّل الصف أبداً.</p>';
$ec_lang['lpn_guide_mn_kbd_term']='القوائم من لوحة المفاتيح';
$ec_lang['lpn_guide_mn_kbd_def']='<p>الحروف بعد Alt+Shift مفاتيح في مواضع ثابتة: F لـ<strong>ملف</strong>، وE لـ<strong>تحرير</strong>، وM لـ<strong>الخريطة</strong>، وW لـ<strong>المياه</strong>، وH لـ<strong>مساعدة</strong>، وL للغة، في كل تخطيط للوحة المفاتيح وفي كل لغة. وبعد F10 يفتح حرف قائمة وحده القائمة، ويعيد Esc على شريط القوائم التركيز إلى حيث كان.</p><p>الصفوف التي لا يستطيع استخدامها غير المؤشر لا حرف لها، وتتخطاها مفاتيح الأسهم. ومنها <strong>نقاط الانعطاف</strong> وتحديدات المنطقة الثلاثة وأدوات <strong>إدراج</strong> و<strong>تكبير منطقة</strong> و<strong>لقطة الشاشة</strong>.</p>';
// The Map chapter (Task 785): terms after the ruled keys table. Held by dev/lpn-spike/user-guide-map-harness.js.
$ec_lang['lpn_guide_map_undo_term']='تراجع وإعادة';
$ec_lang['lpn_guide_map_undo_def']='<p>يتراجع Ctrl+Z عن آخر تغيير، ويعيده Ctrl+Y أو Ctrl+Shift+Z. وفي خلية <strong>الجداول</strong> تكون المفاتيح للمشروع ما دامت الخلية محددة فقط، ولنص الخلية بعد بدء الكتابة. وتحتفظ الصفحة بآخر 20 خطوة، في الذاكرة فقط، ويمسحها التبديل بين المشاريع. وتعيد الخطوة السيناريوهات والسيناريو المفتوح والوحدات مع الرسم.</p>';
$ec_lang['lpn_guide_map_del_def']='<p>يحذف Delete أو Backspace التحديد، إلا أثناء الكتابة في حقل، حيث يحرّر المفتاح نص الحقل. وحين لا يكون شيء محدداً يعرض Delete رسالة بأن لا شيء محدد، ولا يفعل Backspace شيئاً. ويعكس <strong>تراجع</strong> واحد حذف عدة عناصر. وفي سيناريو غير الأساس لا يزيل Delete عنصراً موجوداً في الأساس؛ ويصف بند <strong>مدير السيناريوهات</strong> ما يفعله.</p>';
$ec_lang['lpn_guide_map_esc_term']='Esc';
$ec_lang['lpn_guide_map_esc_def']='<p>لا يفعل Esc الذي يغلق قائمة أو قائمة منسدلة أو مربعاً شيئاً غير ذلك. ولا تُغلق مربعات <strong>الخصائص</strong> و<strong>الإعدادات</strong> و<strong>المكتبات</strong> إلا حين يكون التركيز في المربع والمؤشر فوقه. وحين لا يكون أي من ذلك مفتوحاً، يعيد Esc الأداة النشطة إلى <strong>تحديد</strong>، وفي <strong>تحديد</strong> يمسح التحديد. والأنبوب المرسوم نصفه يحتاج Esc واحداً للتخلي عنه وثانياً للعودة إلى <strong>تحديد</strong>. وفي الحقل يكون Esc للحقل.</p>';
$ec_lang['lpn_guide_map_letters_term']='الحروف والأرقام ومفاتيح التكبير';
$ec_lang['lpn_guide_map_letters_def']='<p>يبدأ W <strong>تكبير منطقة</strong>، ويبدأ A تحديد منطقة (والضغط على A مرة أخرى يدور بين النافذة والحبل والمضلع)، ويرسم F شكلاً. ويكبّر مفتاح الزائد أو يساوي، ويصغّر مفتاح الناقص، بخطوة عجلة واحدة. ولا تفعل هذه المفاتيح والأرقام من 0 إلى 9 شيئاً على الخريطة حين يجعلها مفتاح آخر اختصاراً، مثل Ctrl+C، ولا تفعل شيئاً أثناء الكتابة في حقل، وتترك حروف القائمة المفتوحة لصفوفها. والرقم المكتوب على خلية محددة في <strong>الجداول</strong> يكتب فوق الخلية بدلاً من اختيار أداة.</p>';
// The Tables chapter (Task 785): terms after the two ruled key tables. Held by dev/lpn-spike/user-guide-tables-harness.js.
$ec_lang['lpn_guide_tbl_tabs_term']='التبويبات';
$ec_lang['lpn_guide_tbl_tabs_def']='<p>لفتح اللوحة، انقر زر <strong>اللوحة السفلية</strong> أو اختر <strong>المياه</strong>، <strong>الجداول</strong>. تبويباتها، من اليسار إلى اليمين، هي <strong>الملتقيات</strong> و<strong>الخزانات</strong> و<strong>الصهاريج</strong> و<strong>الأنابيب</strong> و<strong>المضخات</strong> و<strong>الصمامات</strong> والنص و<strong>المشتركون</strong> و<strong>الأشكال</strong> و<strong>الإعدادات</strong> و<strong>السيناريوهات</strong> و<strong>السلاسل الزمنية</strong> و<strong>المقطع الطولي</strong> و<strong>التكرار</strong> و<strong>توازن التدفق</strong>. ويظهر تبويب <strong>السيناريوهات</strong> حين يُمسح <strong>الوضع الأساسي</strong>. ويُحفظ عرض الأعمدة وترتيبها وظهورها في هذا المتصفح، لا في المشروع.</p>';
$ec_lang['lpn_guide_tbl_cell_term']='تحديد خلية وإدخال قيمة فيها وتعديلها';
$ec_lang['lpn_guide_tbl_cell_def']='<p>تكون الخلية في إحدى ثلاث حالات. ما دامت محددة فقط، تنقل مفاتيح الأسهم من خلية إلى أخرى، ويكون Ctrl+Z هو <strong>تراجع</strong> المشروع. والكتابة فوق خلية محددة تبدأ إدخالاً: يحل النص المكتوب محل القيمة، ويثبّته مفتاح سهم وينتقل إلى الخلية التالية. ويفتح F2 أو النقر المزدوج الخلية لتعديلها: يكون المؤشر في القيمة، وتحرّك مفاتيح الأسهم المؤشر. وفي الإدخال وفي التعديل يتراجع Ctrl+Z عن الكتابة. ويلغي Esc الإدخال أو التعديل ويترك الخلية محددة.</p>';
$ec_lang['lpn_guide_tbl_fill_term']='التعبئة والمرشحات والسيناريوهات';
$ec_lang['lpn_guide_tbl_fill_def']='<p>يملأ Ctrl+D نطاقاً محدداً إلى الأسفل من صفه العلوي، ويملؤه Ctrl+Enter بقيمة الخلية النشطة. وكلاهما يترك عمود <strong>المعرّف</strong> والخلايا للقراءة فقط، ويذكر إشعار عدد الخلايا التي ملئت وعدد التي لم تتغير. ويعرض Ctrl+Shift+L العناصر المحددة على الخريطة وحدها. ومع تشغيل مرشح، يعمل Ctrl+A وCtrl+D على الصفوف المعروضة فقط، ويبقى الصف الذي عُدّل فلم يعد يطابق إلى أن يُطبَّق المرشح من جديد.</p><p>في سيناريو غير الأساس، يُخزَّن تعديل خلية وCtrl+D وCtrl+Enter واللصق تجاوزات للسيناريو المفتوح.</p>';
// The Boxes chapter (Task 785): terms after Tom's two paragraphs. Held by dev/lpn-spike/user-guide-boxes-harness.js.
$ec_lang['lpn_guide_bx_dock_term']='التثبيت والتبويبات';
$ec_lang['lpn_guide_bx_dock_def']='<p>في زاوية شريط عنوان المربع <strong>تثبيت على يسار الخريطة</strong>، و<strong>تثبيت على يمين الخريطة</strong>، و<strong>عائم</strong>، وبعد تثبيت المربع <strong>إخفاء تلقائي</strong>. والمربع المثبَّت عمود بجانب الخريطة. ومع <strong>إخفاء تلقائي</strong> يكون تبويباً على شريط رفيع عند حافة الخريطة. ويفتح التبويب المربع بالتمرير فوقه، بعد 150 ms بالفأرة أو القلم، أو بنقرة أو لمسة. ويتقلص المربع إلى تبويبه حين يغادره المؤشر ولا يكون التركيز بداخله، أو حين تضغط في أي موضع خارجه، أو حين تضغط Esc. والمربع المتقلص ما زال مفتوحاً. وأي صف قائمة أو زر شريط أدوات يفتحه يوسّعه من تبويبه.</p><p>سحب مربع مثبَّت من شريط عنوانه يجعله عائماً ويوقف الإخفاء التلقائي. وتتشارك المربعات المثبَّتة على جانب واحد عرضاً واحداً، وتحتفظ الخريطة بما لا يقل عن 320 px. وتُعاد ترتيب التبويبات بسحبها أو بالضغط على Alt+Up أو Alt+Down على تبويب عليه التركيز.</p>';
$ec_lang['lpn_guide_bx_keep_term']='ما يتذكره المربع';
$ec_lang['lpn_guide_bx_keep_def']='<p>يحفظ كل مربع في هذا المتصفح موضع عومه وحجمه وكونه مفتوحاً وجانب تثبيته وكونه يُخفى تلقائياً وعرضه المثبَّت وموضع تبويبه. أما <strong>الخصائص</strong> و<strong>تحليل الأهمية الحرجة</strong> و<strong>تحجيم الطلب</strong> و<strong>المعايرة</strong> فتحفظ جانب التثبيت والإخفاء التلقائي وموضع التبويب وكونها مفتوحة فقط؛ ويدوم موضع عومها لتحميل صفحة واحد. والمتصفح الذي لا تخطيط محفوظاً فيه يبدأ ببعض المربعات مثبَّتة تبويبات، ولا يُخزَّن شيء إلى أن يتغير مربع.</p>';
$ec_lang['lpn_guide_bx_phone_term']='على هاتف';
$ec_lang['lpn_guide_bx_phone_def']='<p>عند عرض 640 px أو أقل، يكون المربع المثبَّت دائماً تبويب إخفاء تلقائي، ويفتح لوحة فوق الخريطة. ولا شيء يُثبَّت. ويملأ المربع غير المثبَّت النافذة.</p>';
// The Fire flow analysis chapter (Task 785), in the entry for its box. Held by dev/lpn-spike/user-guide-fireflow-harness.js.
$ec_lang['lpn_guide_ff_asks_term']='ما يُسأل عن كل ملتقى';
$ec_lang['lpn_guide_ff_asks_def']='<p>يخضع كل ملتقى مختبَر لاختبارين، على نسخة من الشبكة عند الخطوة الزمنية الظاهرة وفي السيناريو المفتوح. يسأل الأول كم تدفقاً يستطيع الملتقى تسليمه وهو يحافظ على الضغط المتبقي. يُسحب تدفق عند الملتقى، وتضيّقه حلول متكررة، حتى حد أقصى يساوي 10000 gpm. ويُبلَّغ عن الملتقى الذي ما زال يحافظ على الضغط المتبقي عند الحد الأقصى بأنه يسلّم أكثر من الحد الأقصى. أما الاختبار الثاني، فحص التصميم، فيسحب التدفق المطلوب عند الملتقى ويسأل هل ينخفض أي ملتقى آخر في نطاقه دون <strong>أدنى ضغط مسموح به في النظام</strong>، أو يجري أي أنبوب في نطاقه فوق <strong>أقصى سرعة مسموح بها</strong>. ولا يُجرى فحص التصميم حين يكون نطاقه <strong>لا شيء</strong>.</p><p>الملتقى الذي له خاصية <strong>تدفق الحريق المطلوب</strong> الخاصة به يُختبر بتلك القيمة، وكل ملتقى آخر بالقيمة في المربع.</p>';
$ec_lang['lpn_guide_ff_result_term']='قراءة النتائج';
$ec_lang['lpn_guide_ff_result_def']='<p>يعدّ الملخص الملتقيات التي اجتازت كل الفحوص والملتقيات التي أخفقت في تدفق الحريق والملتقيات التي أثرت في بقية النظام. ويدرج الجدول، لكل ملتقى مختبَر، <strong>الضغط الساكن</strong> قبل سحب أي تدفق حريق، و<strong>التدفق المطلوب</strong>، و<strong>الضغط عند المطلوب</strong>، و<strong>التدفق المتاح</strong>، و<strong>المتبقي المحفوظ</strong>، و<strong>أسوأ أثر</strong> و<strong>حد التصميم</strong> لفحص التصميم، وعدد <strong>الحلول</strong>، وهو عدد حلول الشبكة كلها، و<strong>أنماط الفشل</strong>. والخلية التي لا رقم فيها تعرض شرطة، لا صفراً. والملتقى الذي تعذّر حلّه يعرض سببه بدلاً من الأرقام. ويطبع الجدول 200 ملتقى على الأكثر ويذكر كم لم يطبع.</p>';
$ec_lang['lpn_guide_ff_marks_term']='الحلقات وإيقاف وتحليل واحد في كل مرة';
$ec_lang['lpn_guide_ff_marks_def']='<p>بعد التشغيل، يُحدَّد محيط دائرة كل ملتقى مختبَر على الخريطة حسب نتيجته، وتختلف المحيطات في نمط التقطيع كما في اللون. اختر <strong>الملتقيات المحددة</strong> لاختبار الملتقيات المحددة على الخريطة وحدها؛ وكل ما عداها مما هو محدد يُعدّ ولا يُختبر. ويُنهي <strong>إيقاف</strong> التشغيل ويبقي الملتقيات التي انتهت. ولا يعمل إلا واحد من تحليلات تدفق الحريق والأهمية الحرجة وتحجيم الطلب في كل مرة.</p>';
$ec_lang['lpn_guide_ff_example_def']='<p>افتح المثال Net1، واختر <strong>المياه</strong>، <strong>تحليل</strong>، <strong>تحليل تدفق الحريق…</strong>، وانقر <strong>تشغيل</strong> والمربع كما فُتح. الخطوة الزمنية 0:00، ويحل التشغيل الشبكة كلها 135 مرة. تجتاز ثمانية من الملتقيات التسعة كل الفحوص. ويخفق الملتقى N32 في تدفق الحريق: ضغطه الساكن 111 psi، ولا يتبقى إلا 1.19 psi عند 1000 gpm المطلوبة، وتدفقه المتاح 892 gpm. ويستطيع الملتقى N31 تسليم 1339 gpm، والملتقى N12 أكثر من 10000 gpm.</p>';
// The Criticality analysis chapter (Task 785). Held by dev/lpn-spike/user-guide-criticality-harness.js.
$ec_lang['lpn_guide_cr_case_term']='ما تفعله كل حالة';
$ec_lang['lpn_guide_cr_case_def']='<p>لكل رابط في النطاق، يُجعل الرابط غير فعّال في نسخة من الشبكة، وتُحل النسخة عند الخطوة الزمنية الظاهرة في السيناريو المفتوح. والتشغيل حل واحد لكل رابط وحل إضافي واحد دون كسر شيء. والملتقى الذي لا يبقى له مسار مفتوح إلى خزان أو صهريج مقطوع: يُزال قبل الحل، ويُعدّ طلبه <strong>الطلب غير المخدوم</strong>. والصهريج ليس مصدراً. والرابط الذي يترك فقده ملتقى ذا طلب بلا مسار مفتوح إلى خزان أو ملتقى إمداد (ملتقى طلبه سالب) يُقدَّر راسباً أياً كانت الضغوط، وتُدرج تلك الملتقيات في عمود المقطوعة بعد عبارة تُرك بلا إمداد؛ ويُدرج هناك أيضاً ملتقى الإمداد الذي هو نفسه مقطوع. وعلى امتداد المحاكاة كلها يمدّ الصهريج بالماء إلى أن يفرغ، وهو ما يبلغ عنه عمود يفرغ الصهريج، لذا لا يُدرج ملتقى يغذّيه صهريج وحده على أنه تُرك بلا إمداد. ومن الملتقيات التي ما زالت متصلة، تدرج <strong>الملتقيات دون الحد الأدنى</strong> تلك التي ينخفض ضغطها دون <strong>أدنى ضغط مسموح به</strong>. ولا يُحسب ضد أي رابط الملتقى الذي هو دونه أصلاً دون كسر شيء، ويذكر الملخص كم عددها. و<strong>أدنى ضغط مسموح به</strong> هو الإعداد نفسه الوارد في مربع <strong>أدنى ضغط مسموح به في النظام</strong> في <strong>تحليل تدفق الحريق</strong>.</p>';
$ec_lang['lpn_guide_cr_dead_term']='النهايات المسدودة والقائمة';
$ec_lang['lpn_guide_cr_dead_def']='<p>الرابط ذو النهاية المسدودة هو الذي تقطع إزالته ملتقيات لا يمكن الوصول إليها إلا عبره. وكل ما بعده خسارته، فمع تعليم <strong>تخطي النهايات المسدودة</strong> لا يُحل الرابط، ويذكر الملخص كم تُخطّي. وتعرض القائمة، لكل رابط، <strong>الطلب غير المخدوم</strong> و<strong>الملتقيات المقطوعة</strong> و<strong>الملتقيات دون الحد الأدنى</strong>، كل منها بالعدد وأول خمسة معرّفات، وينقل النقر على معرّف إليه على الخريطة. وتُدرج الروابط التي تكلّف النظام شيئاً أولاً إلى أن يُنقر عنوان عمود للترتيب، ويعدّها الملخص قياساً إلى عدد الروابط المختبَرة. اختر <strong>الروابط المحددة</strong> لكسر الروابط المحددة على الخريطة وحدها.</p>';
$ec_lang['lpn_guide_cr_example_def']='<p>افتح المثال Net1، واختر <strong>المياه</strong>، <strong>تحليل</strong>، <strong>تحليل الأهمية الحرجة…</strong>، وأدخل 116 في <strong>أدنى ضغط مسموح به</strong>، وانقر <strong>تشغيل</strong>. الخطوة الزمنية 0:00، ويحل التشغيل الشبكة كلها 14 مرة. يترك L9 (المضخة) وL10 الصهريج وحده لإمداد الشبكة، لذا يُقدَّر كل منهما راسباً ويدرج الملتقيات على أنها تُركت بلا إمداد. أربعة من 13 رابطاً يُنزل ملتقى دون 116 psi حين يخرج: L9 (N10 وN11 وN21)، وL10 (N11 وN21)، وL111 (N21 وN22)، وL112 (N21 وN22). وملتقيان دون 116 psi أصلاً دون كسر شيء ولا يُعدّان. ولأن Net1 مغلقة الحلقات، فإن فقد رابط واحد لا يقطع ملتقى أبداً.</p>';
// The Demand scaling chapter (Task 785). Held by dev/lpn-spike/user-guide-demandscale-harness.js.
$ec_lang['lpn_guide_ds_run_def']='<p>يضرب <strong>تشغيل</strong> الطلبات عند الملتقيات المختارة في <strong>معامل تحجيم الطلب</strong>، على نسخة من الشبكة عند الخطوة الزمنية الظاهرة وفي السيناريو المفتوح. ويجري حلّين، أحدهما بالطلبات كما هي والآخر محجَّم. وتدرج النتيجة <strong>أدنى الضغوط</strong> و<strong>أعلى السرعات</strong>، كلاً منها بقيمة <strong>محجَّم</strong> بجانب قيمة <strong>غير محجَّم</strong>، وهذه الأخيرة هي القيمة التي تعرضها الخريطة. وتحوي كل قائمة عشرة صفوف، ويذكر المربع كم رابط لا يعرضها. ويُطبَّق <strong>معامل تحجيم الطلب</strong> إضافة إلى مضاعف الطلب في السيناريو المفتوح، ولا يُحفظ أبداً في المشروع.</p>';
$ec_lang['lpn_guide_ds_find_def']='<p>يبحث <strong>بحث</strong> في معاملات تحجيم الطلب من 0 إلى 20، لأقرب 0.01، عن أكبرها الذي يحتفظ عنده كل ملتقى مختار بـ<strong>أدنى ضغط مسموح به</strong> على الأقل. ويبلغ عن المعامل وأدنى ضغط عنده، وعن مثل ذلك للخطوة التالية إلى أعلى، حيث ينخفض الضغط أول مرة دون الحد. وإذا كانت الطلبات كما أُدخلت تترك ملتقى دون الحد أصلاً، يُعلَّم الجواب بعلامة تحذير. وإذا احتفظ كل ملتقى بالحد عند 20، يقول الجواب ذلك. ويُنهي <strong>إيقاف</strong> البحث دون جواب. و<strong>أدنى ضغط مسموح به</strong> هو الإعداد نفسه الوارد في مربع <strong>أدنى ضغط مسموح به في النظام</strong> في <strong>تحليل تدفق الحريق</strong>.</p>';
$ec_lang['lpn_guide_ds_scope_term']='الملتقيات والخطوة الزمنية';
$ec_lang['lpn_guide_ds_scope_def']='<p>مع <strong>الملتقيات المحددة</strong>، تُحجَّم وتُفحص الملتقيات المحددة على الخريطة وحدها. وتُترك الملتقيات الأخرى كما هي، وتُدرج التي تنخفض دون الحد دون أن تقيّد الجواب. ولا تُحجَّم إلا الخطوة الزمنية الظاهرة، وتؤخذ منها المناسيب والحالات. ولاختبار الذروة، حرّك الساعة إلى طلب الذروة قبل التشغيل.</p>';
$ec_lang['lpn_guide_ds_example_def']='<p>افتح المثال Net1 واختر <strong>المياه</strong>، <strong>تحليل</strong>، <strong>تحجيم الطلب…</strong>. عند الخطوة الزمنية 0:00، انقر <strong>بحث</strong> والمربع كما فُتح. يحتفظ كل ملتقى بـ 20 psi على الأقل حتى معامل تحجيم للطلب 5.76، حيث أدنى ضغط 20.11 psi عند الملتقى N32. وعند 5.77 يكون 19.8 psi، واستغرق البحث 13 حلاً. أدخل 3 لـ<strong>معامل تحجيم الطلب</strong> وانقر <strong>تشغيل</strong>: ينخفض الملتقى N32 من 111 psi، غير محجَّم، إلى 85.99 psi، ويرتفع الرابط L112 من 0.535 ft/sec إلى 3.13 ft/sec.</p>';
// The Pump energy chapter (Task 785). Held by dev/lpn-spike/user-guide-energy-harness.js.
$ec_lang['lpn_guide_en_read_term']='قراءة التقرير';
$ec_lang['lpn_guide_en_read_def']='<p>اختر <strong>المياه</strong>، <strong>التقارير</strong>، <strong>طاقة المضخة</strong>. يكامل التقرير قدرة كل مضخة على آخر محاكاة فترة ممتدة، فيحتاج إلى <strong>مدة التشغيل الكلية</strong> أكبر من 0 وإلى حساب. ويدرج لكل مضخة <strong>% من التشغيل</strong> والكفاءة و<strong>متوسط kW</strong> و<strong>ذروة kW</strong> وkWh و<strong>التكلفة</strong>. و<strong>متوسط kW</strong> هو المتوسط أثناء تشغيل المضخة، لا على فترات التوقف. وتحت الجدول <strong>الطاقة المستخدمة</strong> و<strong>تكلفة الطاقة</strong> و<strong>ذروة استخدام القدرة</strong> و<strong>تكلفة ذروة الطلب</strong> و<strong>التكلفة الإجمالية</strong>. والشبكة التي لا مضخات فيها لا شيء فيها للإبلاغ عنه.</p>';
$ec_lang['lpn_guide_en_set_term']='ما الذي يحدد الأرقام';
$ec_lang['lpn_guide_en_set_def']='<p>تحوي <strong>الإعدادات</strong>، <strong>الطاقة</strong> <strong>كفاءة المضخة (بالمئة)</strong>، وتُستخدم لكل مضخة لا منحنى كفاءة لها، و<strong>سعر الطاقة</strong> لكل كيلوواط ساعة، و<strong>نمط السعر</strong> الذي يضرب السعر عند كل خطوة نمط، و<strong>رسم ذروة الطلب</strong> لكل kW، ونص <strong>العملة</strong> الذي يُطبع بجانب التكاليف ولا يحوّلها. ويمكن أن يكون لمضخة سعرها ونمط سعرها ومنحنى كفاءتها في <strong>الخصائص</strong>. والأسعار والنمط ورسم ذروة الطلب و<strong>كفاءة المضخة (بالمئة)</strong> وقيم المضخة الخاصة كلها في فئة <strong>تكلفة الطاقة</strong>، فيمكن لسيناريو تجاوزها. وحين لا يُذكر سعر، أو يكون السعر صفراً، تكون كل التكاليف صفراً ويقول التقرير ذلك. ولا يقترح التطبيق سعراً.</p>';
$ec_lang['lpn_guide_en_example_def']='<p>افتح المثال Net1، الذي مدة تشغيله الكلية 24:00، واحسب. اختر <strong>المياه</strong>، <strong>التقارير</strong>، <strong>طاقة المضخة</strong>. تعمل المضخة L9 65.71% من التشغيل بكفاءة 75%، وتستهلك 96.22 kW في المتوسط، و96.71 kW عند الذروة، و1518 kWh. ولا سعر مذكور، فالتكلفة 0 ويقول التقرير ذلك. أدخل 0.12 لـ<strong>سعر الطاقة</strong> في <strong>الإعدادات</strong>، <strong>الطاقة</strong>، واحسب مرة أخرى: تكلفة L9 هي 182، وهي <strong>التكلفة الإجمالية</strong>.</p>';
// The Contour plot chapter (Task 785). Held by dev/lpn-spike/user-guide-contour-harness.js.
$ec_lang['lpn_guide_ct_what_term']='ما المخطط';
$ec_lang['lpn_guide_ct_what_def']='<p>اختر <strong>المياه</strong>، <strong>الرسوم البيانية</strong>، <strong>الكنتور</strong>. يعلّم الصف <strong>إظهار المخطط</strong> في السيناريو المفتوح ويفتح المربع؛ ويُرسم المخطط بـ<strong>التعبئة</strong> وخطوط الكنتور كما ضُبطت في المربع، وهي في المشروع الجديد تعبئة متدرجة بخطوط معنونة. يوزّع المخطط ألوان العقد على الأنابيب وإلى مضاعف محدد من وسيط طول الأنبوب بجانبها، ويتلاشى في الجزء الخارجي. وخاصيته هي المختارة في <strong>تلوين العقد حسب</strong>، في <strong>الإعدادات</strong>، <strong>التصور المرئي</strong>، <strong>ألوان العُقَد</strong>؛ ومع <strong>بلا لون</strong> لا شيء يُرسم، ويقول المربع ذلك. ولا يلوّن عبر المضخات أو الصمامات أو الروابط المغلقة. ويذكر السطر تحت مفتاح الألوان كم عقدة وأنبوباً يستخدمها المخطط، والنطاق بجانب الأنابيب، وفاصل الخطوط. وإن كانت العقد قليلة جداً يقول ذلك.</p>';
$ec_lang['lpn_guide_ct_box_term']='المربع';
$ec_lang['lpn_guide_ct_box_def']='<p>يذكر السطر الأول في المربع: تستخدم إعدادات المشروع "<strong>ألوان العُقَد</strong>"، و<strong>ألوان العُقَد</strong> رابط يفتح <strong>الإعدادات</strong> عند <strong>التصور المرئي</strong>، <strong>ألوان العُقَد</strong>. يوزّع المخطط خاصية العقدة المختارة في <strong>تلوين العقد حسب</strong>، بحسب <strong>مخطط الألوان</strong>، وكلاهما هناك؛ فليس للمربع خاصية أو مخطط خاص به، ويظهر أي تغيير في <strong>الإعدادات</strong> في المخطط فوراً. وعند اختيار <strong>بلا لون</strong> يذكر سطر ثانٍ أنه لا شيء يُرسم، فلا يُرسم شيء، ويعود المخطط عند اختيار خاصية مرة أخرى. يرسم <strong>إظهار المخطط</strong> المخطط أو يخفيه ولا يغيّر شيئاً آخر: فعند مسح تعليمه تحتفظ <strong>التعبئة</strong> و<strong>إظهار خطوط الكنتور</strong> و<strong>التسميات</strong> وسائر الإعدادات بقيمها ولا أثر لها، وعند تعليمه تعمل كما هي مضبوطة؛ وتبقى ألوان العقد في الحالتين. يحوي المربع <strong>التعبئة</strong> (<strong>لا شيء</strong> أو <strong>متدرج</strong> أو <strong>نطاقات</strong>، وهذه تطلي كل فئة بلون موحّد)، و<strong>عتامة التعبئة</strong>، و<strong>النطاق المحيط (× وسيط طول الأنبوب)</strong>، و<strong>إظهار خطوط الكنتور</strong> مع <strong>الفاصل</strong> و<strong>التسميات</strong>. وفي مشروع موضوع على الأرض يمكن للمربع أيضاً أخذ الأرض بين العقد من Mapbox DEM، بعد موافقة الزائر على إرسال أرقام مربعات منطقة الشبكة. وتُحفظ هذه الإعدادات مع المشروع ويمكن لسيناريو تجاوزها. ولا يغيّر المخطط إلا العرض، لا الشبكة.</p>';
$ec_lang['lpn_guide_ct_example_def']='<p>افتح المثال Net1 واختر <strong>الإعدادات</strong>، <strong>التصور المرئي</strong>، <strong>ألوان العُقَد</strong>، واختر <strong>الضغط</strong> تحت <strong>تلوين العقد حسب</strong>. ثم اختر <strong>المياه</strong>، <strong>الرسوم البيانية</strong>، <strong>الكنتور</strong>. يعرض مخطط الكنتور الضغط، ويذكر السطر تحت مفتاح الألوان 9 عقد و11 أنبوباً ونطاقاً بجانبها يساوي 2.5 ضعف وسيط طول الأنبوب وخطوطاً كل 5 psi. والمضخة، الرابط 9، ليست من الأنابيب الـ 11. وتحتفظ العقد بألوانها بعد مسح <strong>إظهار المخطط</strong>، وتحتفظ <strong>التعبئة</strong> وخطوط الكنتور بإعداداتها إلى حين تعليمه من جديد.</p>';
// The Run report, Status changes, and Full report chapters (Task 785). Held by dev/lpn-spike/user-guide-reports-harness.js.
$ec_lang['lpn_guide_rr_what_term']='ما يحويه التقرير';
$ec_lang['lpn_guide_rr_what_def']='<p>اختر <strong>المياه</strong>، <strong>التقارير</strong>، <strong>الحلّال (التشغيل)</strong>. <strong>الحلّال (التشغيل): تقرير</strong> هو التقرير المطبوع لتشغيل ما، بتخطيط تقرير EPANET وصياغته. ويكون الصف رمادياً إلى أن تُشغَّل الشبكة. يكتبه أي من الحلّالين، للحظة واحدة أو لمحاكاة ممتدة الفترة، ويذكر رأسه الحلّال المستخدم. يبدأ بذلك الرأس واسم الشبكة، ثم يعدّ الملتقيات والخزانات والصهاريج والأنابيب والمضخات والصمامات، ثم يذكر خيارات التحليل، ثم يدرج الحالة الهيدروليكية للتشغيل مع تحذيراتها. وينسخ الزر نسخ النص.</p>';
$ec_lang['lpn_guide_rr_example_def']='<p>افتح المثال Net1، وقد حُسب أصلاً، واختر <strong>المياه</strong>، <strong>التقارير</strong>، <strong>الحلّال (التشغيل)</strong>. يعدّ الملخص 9 ملتقيات وخزاناً واحداً وصهريجاً واحداً و12 أنبوباً ومضخة واحدة و0 صمامات. وصيغة فقدان الضغط هي Hazen-Williams، والخطوة الزمنية الهيدروليكية 1.00 hrs، والمدة الكلية 24.00 hrs.</p>';
$ec_lang['lpn_guide_st_what_term']='ما الذي يُدرج';
$ec_lang['lpn_guide_st_what_def']='<p>اختر <strong>المياه</strong>، <strong>التقارير</strong>، <strong>تغيّرات الحالة</strong>. يعطي كل صف وقت تغيّر والتغيّر: مضخة أو صمام أو أنبوب صار مفتوحاً الآن أو مغلقاً الآن، أو صهريج صار يمتلئ أو يفرغ أو ممتلئاً أو فارغاً. وتُدرج أيضاً الخطوة الزمنية التي لم تتقارب تماماً. والقائمة بترتيب الزمن وتحوي التغيّرات فقط، لا كل خطوة. وتُقرأ من تشغيل الفترة الممتدة نفسه الذي تقرأ منه لوحة <strong>الجداول</strong> و<strong>التقرير الكامل</strong>.</p>';
$ec_lang['lpn_guide_st_example_def']='<p>افتح المثال Net1 واختر <strong>المياه</strong>، <strong>التقارير</strong>، <strong>تغيّرات الحالة</strong>. الصهريج N2 يمتلئ الآن عند 1:00، ويفرغ عند 11:00، ويمتلئ عند 16:00، ويفرغ عند 22:00. والمضخة L9 مغلقة الآن عند 10:00، ومفتوحة الآن عند 15:00، ومغلقة الآن عند 21:00.</p>';
$ec_lang['lpn_guide_fr_what_def']='<p>اختر <strong>المياه</strong>، <strong>التقارير</strong>، <strong>الكامل</strong>. في الجدول صف لكل عقدة ورابط عند كل خطوة زمنية للتقرير، بوحدات لوحة <strong>الجداول</strong>. وأعمدته هي <strong>النوع</strong> و<strong>المعرّف</strong> و<strong>الطلب</strong> و<strong>العلو</strong> و<strong>الضغط</strong> و<strong>تركيز الكلور</strong> و<strong>التدفق</strong> و<strong>السرعة</strong> و<strong>فقدان الضغط</strong> و<strong>علو المضخة</strong> و<strong>الحالة</strong>، وتكون الخلية فارغة حيث لا يكون للعنصر تلك الكمية. وتختار قائمة <strong>خطوة الزمن</strong> الخطوة المعروضة، ويحمل <strong>تنزيل CSV</strong> و<strong>نسخ HTML</strong> و<strong>طباعة التقرير</strong> كل الخطوات. وبدون محاكاة ممتدة الفترة يعرض الجدول الحل الحالي عند لحظة واحدة.</p>';
$ec_lang['lpn_guide_fr_example_def']='<p>افتح المثال Net1 واختر <strong>المياه</strong>، <strong>التقارير</strong>، <strong>الكامل</strong>. تُدرج العناصر الـ 24 عند 25 خطوة تقرير، من 0:00 إلى 24:00، أي 600 صف. وعند 0:00 طلب الملتقى 11 هو 150 gpm، وعلوه 985.23 ft H2O، وضغطه 119.26 psi.</p>';
// The Calibration chapter (Task 785). Held by dev/lpn-spike/user-guide-calibration-harness.js.
$ec_lang['lpn_guide_cal_what_term']='ما يقارنه التقرير';
$ec_lang['lpn_guide_cal_what_def']='<p>اختر <strong>المياه</strong>، <strong>التقارير</strong>، <strong>المعايرة</strong>. تختار قائمة <strong>المعامل</strong> ما يقيسه الملف: <strong>الطلب</strong> أو <strong>العلو</strong> أو <strong>الضغط</strong> أو <strong>تركيز الكلور</strong> أو <strong>التدفق</strong> أو <strong>السرعة</strong>. ويُحتفظ بملف واحد لكل معامل، ويفتح الزر <strong>تحميل ملف المعايرة…</strong> أداة اختيار الملفات. وللتقرير ثلاث صفحات. تعطي <strong>الإحصاءات</strong>، لكل موقع، عدد المشاهدات والمتوسط المرصود والمتوسط المحسوب ومتوسط الخطأ و<strong>خطأ RMS</strong>، ثم صف <strong>الشبكة</strong> لكل المواقع معاً والارتباط بين المتوسطين. ويضع <strong>مخطط الارتباط</strong> كل قياس عند قيمته المرصودة أفقياً وقيمته المحسوبة رأسياً، مع خط قطري حيث تتفق القيمتان. وترسم <strong>مقارنات المتوسطات</strong> المتوسطين المرصود والمحسوب زوجاً من الأعمدة لكل موقع.</p><p>تُقرأ القيمة المحسوبة من تشغيل الفترة الممتدة، ويُقارَن القياس الواقع بين خطوتي تقرير بالقيمة المستكملة بينهما. ويُتخطى القياس الواقع خارج الأوقات التي أبلغ عنها التشغيل ويُعدّ. ومع حل لحظة واحدة يُقارَن كل قياس بتلك النتيجة الواحدة، أياً كان الوقت الذي يعطيه الملف. ويمتلئ التقرير بعد حساب الشبكة.</p>';
$ec_lang['lpn_guide_cal_file_term']='ملف المعايرة';
$ec_lang['lpn_guide_cal_file_def']='<p>ملف نصي في كل سطر منه معرّف موقع ووقت وقيمة مقيسة. ويُقاس الوقت من بداية المحاكاة، بالساعات العشرية أو ساعات:دقائق. وتبدأ الفاصلة المنقوطة تعليقاً. والسطر الذي فيه وقت وقيمة فقط يخص الموقع الذي فوقه. وتُقرأ القيم بوحدات المشروع، ويذكر التقرير أي وحدة. والموقع غير الموجود في الشبكة يُدرج وتُعدّ قياساته متخطاة، والسطر الذي لا يمكن قراءته يُدرج برقم السطر، ويُستخدم باقي الملف. ويُحتفظ بالملف في الذاكرة للمشروع المفتوح ولتحميل هذه الصفحة وحده. ولا يُحفظ مع المشروع ولا على هذا الجهاز. وحين يعرض مخطط <strong>السلاسل الزمنية</strong> الكمية نفسها تُرسم القيم المقيسة عليه حلقات.</p>';
$ec_lang['lpn_guide_cal_example_def']='<p>افتح المثال Net1، واحسبه، واختر <strong>المياه</strong>، <strong>التقارير</strong>، <strong>المعايرة</strong>. مع اختيار <strong>الضغط</strong>، حمّل ملفاً يعطي الملتقى 11 بقيمة 118.5 psi عند 0:00 و121.0 psi عند 12:00، والملتقى 31 بقيمة 110.2 psi عند 6:00 و108.7 psi عند 18:00، والملتقى 99 بقيمة 50 psi عند 0:00، يليها سطر ليس بيانات. يقول التقرير إن الملف فيه 5 قياسات في 3 مواقع، ويسمّي الملتقى 99 غير موجود في الشبكة مع تخطي قياس واحد، ويدرج السطر غير المقروء. وتعرض <strong>الإحصاءات</strong> الملتقى 11 بمشاهدتين، ومتوسط مرصود 119.75 psi، ومتوسط محسوب 116.53 psi، ومتوسط خطأ 3.98، و<strong>خطأ RMS</strong> 5.12. وللملتقى 31 القيم 109.45 و118.71 و9.26 و9.79. وفي صف <strong>الشبكة</strong> 4 مشاهدات، ومتوسط خطأ 6.62، و<strong>خطأ RMS</strong> 7.81.</p>';
// Where the Guide lists its own keys, so that a search for one finds it.
$ec_lang['lpn_guide_using_heading']='استخدام دليل المستخدم';
$ec_lang['lpn_guide_keys_term']='اختصارات لوحة المفاتيح لدليل المستخدم';
$ec_lang['lpn_guide_keys_def']='<table class="lpn-notes-table"><tbody><tr><td>?</td><td>فتح دليل المستخدم عند زر شريط الأدوات أو صف القائمة الذي تحته المؤشر أو الذي يملك التركيز. وفي غير ذلك، فتحه مع تحديد حقل البحث. ولا يفتحه المفتاح أثناء الكتابة في حقل أو ما دام سؤال مفتوحاً.</td></tr><tr><td>F1</td><td>فتح دليل المستخدم عند بند المربع الذي يملك التركيز.</td></tr><tr><td>Ctrl+K</td><td>فتح دليل المستخدم مع تحديد حقل البحث ووضع أي نص محدد فيه، حتى 80 حرفاً. ويحل محل Ctrl+K الخاص بالمتصفح، إلا ما دام سؤال مفتوحاً، فلا يُفتح دليل المستخدم.</td></tr><tr><td>/</td><td>تحديد حقل البحث عندما يملك دليل المستخدم التركيز.</td></tr><tr><td>Esc</td><td>إغلاق دليل المستخدم عندما يملك التركيز والعودة إلى المكان السابق.</td></tr></tbody></table>';
$ec_lang['lpn_guide_use_term']='البحث والروابط وما يُتذكر';
$ec_lang['lpn_guide_use_def']='<p>يتجاهل البحث الأحرف الكبيرة والتشكيل ويدرج الصفوف والبنود التي تحوي النص المكتوب. واختيار صف يبيّن موضع ذلك العنصر. ولا يشغّله أبداً. وعلى هاتف، حيث يكون شريط الأدوات مطوياً، يفتح صف شريط الأدوات صف القائمة الذي يؤدي الأمر نفسه.</p><p>يتبع عنوان الصفحة البند الذي يُقرأ، كما في <code>Looped-Network.php#guide</code>، فيمكن نسخه رابطاً إلى ذلك البند. ويمسحه إغلاق دليل المستخدم. ويتذكر دليل المستخدم في هذا المتصفح هل كان مفتوحاً، وموضعه وحجمه، وهل قائمة محتوياته مخفية. وعلى هاتف تبدأ قائمة المحتويات مخفية.</p>';
// Under a toolbar button in the User guide, naming the menu row that does the same thing.
// {menu} becomes a path such as "Edit > Delete", drawn with chevrons; keep {menu} as it is.
$ec_lang['lpn_guide_also']='أيضاً في {menu}';
$ec_lang['lpn_guide_how_popup']='تفتح الخصائص عند تحديد عنصر أو نص.';
$ec_lang['lpn_guide_not_shown']='عنصر التحكم هذا غير ظاهر على الشاشة الآن.';
// The box's two context headings. "Tables" holds the two table-help entries that used to sit only
// in the Notes list (lpn_notes_6/7, moved rather than duplicated); "Map" is new -- the digit tool
// keys, Undo and the zoom keys had never been gathered anywhere before.
$ec_lang['lpn_hotkeys_tables_heading']='الجداول';
$ec_lang['lpn_hotkeys_map_heading']='الخريطة';
$ec_lang['lpn_hotkeys_map_term']='اختصارات لوحة المفاتيح للخريطة';
// Same shape as lpn_notes_7_def: one table, one row per key. The ten digits are LPN_TOOL_KEYS in
// js/looped-network.js; Select also answers to Esc and Delete to the Delete key
// (LPN_TOOL_ALT_KEYS); Ctrl+Z is undo(); +/- and = are keyZoom() (ROADMAP Task 682).
$ec_lang['lpn_hotkeys_map_def']='<table class="lpn-notes-table"><tbody><tr><td>0 أو Esc</td><td>تحديد.</td></tr><tr><td>2</td><td>إضافة ملتقى.</td></tr><tr><td>3</td><td>إضافة خزان.</td></tr><tr><td>4</td><td>إضافة صهريج.</td></tr><tr><td>5</td><td>إضافة أنبوب.</td></tr><tr><td>6</td><td>إضافة مضخة.</td></tr><tr><td>7</td><td>إضافة صمام.</td></tr><tr><td>8</td><td>إضافة مشترك.</td></tr><tr><td>9</td><td>إضافة نص.</td></tr><tr><td>Delete</td><td>حذف العنصر المحدد.</td></tr><tr><td>Ctrl+Z</td><td>التراجع عن آخر تغيير.</td></tr><tr><td>+ أو =</td><td>تكبير.</td></tr><tr><td>-</td><td>تصغير.</td></tr></tbody></table>';
// The W row of the Map table. Its own key, spliced into the table by Looped-Network.php, because a new row in
// lpn_hotkeys_map_def is new markup that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_zoomwin_def']='<strong>تكبير منطقة</strong>: اسحب مستطيلاً على الخريطة لتكبير تلك المنطقة.';
// The menu chords (Task 748): Alt+Shift+letter on Windows and Linux, Ctrl+Option on a Mac, and F10.
// Exactly two rows (Tom, 2026-10-03: "show only the Alt+Shift and the F10"); the letters themselves
// are assigned per language by menuMnemonics() and shown on the menus, never listed here.
// A separate block rather than rows in lpn_hotkeys_map_def, because a new row there is new markup
// that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_menu_heading']='القوائم';
$ec_lang['lpn_hotkeys_menu_term']='اختصارات لوحة المفاتيح للقوائم';
$ec_lang['lpn_hotkeys_menu_def']='<table class="lpn-notes-table"><tbody><tr><td>Alt+Shift+حرف</td><td>افتح القائمة التي تحمل ذلك الحرف، ثم اضغط حرف أحد صفوفها لاختياره. تظهر الأحرف أثناء استخدامك لوحة المفاتيح. على جهاز Mac استخدم Ctrl+Option.</td></tr><tr><td>F10</td><td>الانتقال إلى شريط القوائم.</td></tr></tbody></table>';
// The Screenshot keys. A separate block, for the reason given above the menu block.
$ec_lang['lpn_hotkeys_snip_heading']='لقطة الشاشة';
$ec_lang['lpn_hotkeys_snip_term']='اختصارات لوحة المفاتيح للقطة الشاشة';
$ec_lang['lpn_hotkeys_snip_def']='<table class="lpn-notes-table"><tbody><tr><td>S</td><td>اقتصاص، أثناء فتح <strong>لقطة الشاشة</strong>.</td></tr><tr><td>E</td><td>ممحاة، في عرض التعليم.</td></tr><tr><td>Ctrl+Z, Ctrl+Y</td><td><strong>تراجع</strong> وإعادة، في عرض التعليم.</td></tr><tr><td>Esc</td><td><strong>إلغاء</strong> الاقتصاص أو مغادرة الممحاة. في عرض التعليم، يغلقه عند عدم رسم شيء.</td></tr></tbody></table>';
// ---- "Something wrong here?" (ROADMAP Tasks 207 and 768) ----
// Two sites, one behaviour -- a standing cell in the map's bottom strip, and the same control inside
// the solver's diagnostic box when one is on screen. The first click opens a box; Send is the second.
// The thank-you must never imply an answer: a reply comes only to somebody who left an address.
$ec_lang['lpn_wrong_btn']='هل هناك خطأ هنا؟';
// The standing message's own Hide control. A hidden message leaves the map and waits as the top row of the
// message history (the down-arrow glyph), marked by lpn_msglog_hidden, with lpn_msglog_unhide to bring it back.
$ec_lang['lpn_msglog_hidden']='مخفية';
$ec_lang['lpn_msglog_unhide']='إظهار';
$ec_lang['lpn_status_hidden_tip']='إظهار الرسالة المخفية على الخريطة مرة أخرى.';
// Rewritten for the two-click box (Task 768); TGH's 2026-09-07 wording described one press.
$ec_lang['lpn_wrong_tip']='أبلغ عن خطأ في هذه الصفحة. يفتح هذا مربعاً لاختيار المشكلة وإضافة تعليق وإدخال عنوان بريد إلكتروني إذا أُريد رد. كل الحقول اختيارية، ولا يُرسل شيء حتى تضغط إرسال.';
$ec_lang['lpn_wrong_thanks']='شكراً لك. وصل بلاغك.';
// The box "Something wrong here?" opens (ROADMAP Task 768). Every field is optional; Send with
// nothing in it posts only the anonymous tally the button always posted. The four picks are canned
// phrases a visitor may toggle in any combination. lpn_fb_sends must stay true to send-feedback.php
// and to the "Messages you send us" row of privacy.php.
$ec_lang['lpn_fb_intro']='رسائل جاهزة (اختيارية). لا يُرسَل شيء حتى تضغط إرسال.';
$ec_lang['lpn_fb_pick_numbers']='الأرقام تبدو خاطئة';
$ec_lang['lpn_fb_pick_broken']='لم يعمل شيء ما';
$ec_lang['lpn_fb_pick_wording']='الصياغة أو الترجمة خاطئة';
$ec_lang['lpn_fb_pick_confusing']='هذا مُربك';
$ec_lang['lpn_fb_comment']='تعليقات (اختيارية)';
$ec_lang['lpn_fb_email']='البريد الإلكتروني (اختياري، فقط إذا أردت رداً)';
$ec_lang['lpn_fb_sends']='ما يُرسَل: اسم هذه الصفحة، واللغة، ونسخة الموقع، ورمز الرسالة على الخريطة إن وُجد، وما اخترته أو كتبته. لا يُرسَل الرسم ولا الشبكة أبداً. يُستخدم عنوان البريد الإلكتروني للرد فقط.';
$ec_lang['lpn_fb_send']='إرسال';
$ec_lang['lpn_fb_sending']='جارٍ الإرسال…';
$ec_lang['lpn_fb_failed']='لم تصلنا الرسالة. ما كتبته لا يزال هنا، فيمكنك المحاولة مرة أخرى.';
$ec_lang['lpn_fb_bad_email']='عنوان البريد الإلكتروني هذا غير صحيح. صحّحه أو اتركه فارغاً.';
$ec_lang['lpn_fb_busy']='وصل عدد كبير من الرسائل في الدقائق الأخيرة. ما كتبته لا يزال هنا، فيمكنك المحاولة لاحقاً.';
$ec_lang['lpn_status_example_opened']='فُتح {name} نسخةً. احفظه عبر ملف، حفظ باسم.';
// Stands while the fault stands, rather than expiring like every other notice on the map: it
// reports a page that cannot lay itself out, which is true until a measurement recovers.
$ec_lang['lpn_map_unmeasurable']='تعذّر على هذه الصفحة تحديد حجم منطقة الرسم، لذا تعرض الخريطة آخر عرض أمكنها حسابه. تكرر إعادة تحجيم النافذة القياس. إذا استمر ذلك، فالسبب المعتاد امتداد متصفح يحجب قياسات الصفحة.';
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
$ec_lang['lpn_ex_net1_title']='EPANET Net1، السيناريوهات والضوابط، gpm (أمريكي)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net1_desc']='أربعة سيناريوهات تحت الأساس، وهو اليوم المتوسط: Max day (مضاعف الطلب 1.5) وPeak hour (2.25)، لكل منهما سيناريو فرعي لانكسار الخط الرئيسي. مثال تخيّلي من EPANET بالكلور وخزان واحد وصهريج واحد ومضخة واحدة وضابطين قائمين على القواعد. بالغالون في الدقيقة، وبالقدم والبوصة.';
$ec_lang['lpn_ex_net1_si_title']='EPANET Net1، السيناريوهات والضوابط، ل/ث (متري)';
$ec_lang['lpn_ex_net1_si_desc']='أربعة سيناريوهات تحت الأساس، وهو اليوم المتوسط: Max day (مضاعف الطلب 1.5) وPeak hour (2.25)، لكل منهما سيناريو فرعي لانكسار الخط الرئيسي. مثال تخيّلي من EPANET بالكلور وخزان واحد وصهريج واحد ومضخة واحدة وضابطين قائمين على القواعد. باللتر في الثانية، وبالمتر والمليمتر.';
$ec_lang['lpn_ex_net2_si_title']='EPANET Net2، ل/ث (متري)';
$ec_lang['lpn_ex_net2_si_desc']='مثال من EPANET في برانفورد بولاية كونيتيكت، حُوِّل من الغالون في الدقيقة والقدم والبوصة: 35 ملتقى وصهريج واحد، دون خزان ودون مضخة ودون صمامات، بمساحة نحو 2 كم في 4 كم. يدخل الفلورايد، وهو مادة غير متفاعلة، من مصدر واحد. باللتر في الثانية، وبالمتر والمليمتر.';
$ec_lang['lpn_ex_net2_title']='EPANET Net2، gpm (أمريكي)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net2_desc']='مثال من EPANET في برانفورد بولاية كونيتيكت: 35 ملتقى وصهريج واحد، دون خزان ودون مضخة ودون صمامات، بمساحة نحو 1 ميل في 2 ميل. يدخل الفلورايد، وهو مادة غير متفاعلة، من مصدر واحد. بالغالون في الدقيقة، وبالقدم والبوصة.';
$ec_lang['lpn_ex_net3_si_title']='EPANET Net3، ل/ث (متري)';
$ec_lang['lpn_ex_net3_si_desc']='مثال من EPANET في نوفاتو بولاية كاليفورنيا، حُوِّل من الغالون في الدقيقة والقدم والبوصة، وخريطة العالم خلفه: 92 ملتقى و3 صهاريج وخزانان، دون صمامات، بمساحة نحو 8 كم في 8 كم. محاكاة ممتدة الفترة مدتها 24 ساعة، مع تتبع المصدر من البحيرة. باللتر في الثانية، وبالمتر والمليمتر.';
$ec_lang['lpn_ex_net3_title']='EPANET Net3، gpm (أمريكي)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net3_desc']='مثال من EPANET في نوفاتو بولاية كاليفورنيا، وخريطة العالم خلفه: 92 ملتقى و3 صهاريج وخزانان، دون صمامات، بمساحة نحو 5 أميال في 5 أميال. محاكاة ممتدة الفترة مدتها 24 ساعة، مع تتبع المصدر من البحيرة. بالغالون في الدقيقة، وبالقدم والبوصة.';
$ec_lang['lpn_ex_elm_street_title']='مركز شارع إلم، gpm (أمريكي)';
$ec_lang['lpn_ex_elm_street_desc']='صورة خلفية غير مرجعة جغرافياً. 17 ملتقى وخزان واحد ومضخة واحدة. موقع تجاري حُلّ لتدفق الحريق إضافة إلى أقصى طلب يومي، في لحظة زمنية واحدة، ومرسوم فوق مخطط الموقع. بالغالون في الدقيقة، وبالقدم والبوصة.';
$ec_lang['lpn_tool_undo']='تراجع';
$ec_lang['lpn_confirm_example']='سيؤدي هذا إلى إضافة المثال إلى الشبكة الموجودة لديك بالفعل. هل تريد المتابعة؟';
$ec_lang['lpn_field_diameter']='القطر';
$ec_lang['lpn_demand_tip']='التدفق المسحوب من الشبكة عند هذه العقدة. أدخل رقماً سالباً للتدفق المضاف إلى الشبكة هنا.';
// **THE UNITS STRIP IS TWO GROUPS** (Task 422). The first decides what the numbers in the document
// MEAN, so changing one is a model change and the page asks first; the second is how results are
// read, and changes with no fanfare. Three quantities appear in both because they serve both sides.
// {n} is a whole number.
$ec_lang['lpn_status_reinterpreted']='القيم ({n}) تعني الآن {unit}. لم يُعَد كتابة أي شيء.';
$ec_lang['lpn_status_converted']='القيم ({n}) أُعيدت كتابتها بوحدة {unit}.';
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
$ec_lang['lpn_units_length']='الطول';
// The derived line: degrees for lat/lon, the coordinate system's own unit for an EPSG plane, and
// the length unit for a local grid. A display of what the coordinate system says, never an input.
$ec_lang['lpn_units_mapcoords']='إحداثيات الخريطة';
$ec_lang['lpn_units_mapcoords_deg']='درجات';
$ec_lang['lpn_units_usft']='قدم المساحة الأمريكي';
$ec_lang['lpn_units_elevhead']='المنسوب والعلو';
// Head loss GRADIENT (headloss/length, dimensionless -- grade or gradePercent, same options as
// mpf_/mphl_'s 'slope' family but lpn_'s own 'gradient' family so it can default to gradePercent)
// alongside the existing total head loss (ROADMAP Task 177, Tom agreed 2026-07-30) -- matches
// mpf_/mphl_'s own friction-slope convention rather than inventing a per-1000-length form.
$ec_lang['lpn_result_gradient']='تدرج فقدان الضغط';
$ec_lang['lpn_result_gradient_tip']='فقدان الضغط مقسوماً على طول الأنبوب. استخدمه لمقارنة الأنابيب ذات الأطوال المختلفة بحد تصميم واحد.';
$ec_lang['lpn_result_water_age']='عمر الماء';
$ec_lang['lpn_result_water_age_tip']='المدة التي قضاها الماء الواصل إلى هذه النقطة في النظام. حيث تلتقي التدفقات، الرقم هو متوسط الأعمار الواصلة مرجَّحاً بالتدفق. في الصهريج هو متوسط عمر الماء المحفوظ فيه، لذا فإن الصهريج بطيء التجدد يحتوي عادةً أقدم ماء في الشبكة. لا يوجد حد تنظيمي للمقارنة به، لذا قيّمه وفق الظروف في النظام الذي يجري نمذجته.';
$ec_lang['lpn_result_source_share']='حصة المصدر';
$ec_lang['lpn_result_source_share_tip']='حصة الماء الواصل إلى هذه النقطة التي جاءت من عقدة التتبع. هذا ما يبلّغه تحليل تتبع المصدر.';
// **THE LINK HALF OF THE THREE QUALITY ANSWERS** (ROADMAP Task 638). EPANET reports a node's own
// value and a LINK's AVERAGE over the water standing in it, so the two are different quantities and
// take different words. Three whole names rather than one name built from a word and a heading: a
// label composed at render time breaks in a gendered, a word-order and a right-to-left language,
// which is the rule in CLAUDE.md under Concept-level label reuse.
$ec_lang['lpn_result_avg_water_age']='متوسط عمر الماء';
$ec_lang['lpn_result_avg_source_share']='متوسط حصة المصدر';
$ec_lang['lpn_result_avg_concentration']='متوسط التركيز';
// EPANET's own two link report columns, in EPANET's own words. A friction factor is the
// dimensionless Darcy-Weisbach f the head loss along this link works out to, whichever friction
// method produced the loss, so it has no unit and never crosses one.
$ec_lang['lpn_result_friction_factor']='معامل الاحتكاك';
// **EPANET'S OWN COLUMN NAME, AND THE FIFTH OF ITS LINK REPORT COLUMNS** (ROADMAP Task 652). Not a
// plainer synonym: reaction rate is the term of art an engineer reads on a report, and the number
// shown IS EPANET's own, read off the binary output file it prints that report from. One key and
// no tip beside it, because a link result has no popup row to hang one on -- the two facts a
// reader needs (that it is a MAGNITUDE, and that its unit is the stated concentration per day) are
// carried by the unit mark the legend prints and by dev/water-quality.md until there is a row.
$ec_lang['lpn_result_reaction_rate']='معدل التفاعل';
$ec_lang['lpn_result_status']='الحالة';
$ec_lang['lpn_result_status_open']='مفتوح';
$ec_lang['lpn_result_status_closed']='مغلق';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_head_tip']='الطاقة الكامنة للماء عند هذه العقدة، معبَّراً عنها كارتفاع عمود ماء. هذا ارتفاع مطلق، أما الضغط فهو قياس بمقياس الضغط.';
// A tank's depth and usable volume (Task 783). Depth is head minus the tank bottom, which is our
// Elevation. Volume is zero at the Lowest water depth, so it is NOT EPANET's tank volume, which also
// counts the water below the lowest water depth (that water is in the mixing volume, it just cannot be drawn down).
$ec_lang['lpn_result_depth']='العمق';
$ec_lang['lpn_result_depth_tip']='عمق الماء في الصهريج عند الزمن المعروض، مقيساً من قاع الصهريج إلى أعلى: العلو ناقصاً منسوب الصهريج.';
$ec_lang['lpn_result_tank_volume']='الحجم المتاح';
$ec_lang['lpn_result_tank_volume_tip']='حجم الماء فوق أدنى عمق للماء، فهو صفر عند ذلك العمق. يشمل حجم الصهريج في EPANET أيضاً الماء الواقع دون أدنى عمق للماء، وهو يُحتسب في الخلط وعمر الماء، لذا يبقى منسوب الصهريج عند قاعه.';
$ec_lang['lpn_result_pressure']='الضغط';
$ec_lang['lpn_result_flow']='التدفق';
$ec_lang['lpn_result_velocity']='السرعة';
$ec_lang['lpn_result_headloss']='فقدان الضغط';
// The three reset controls -- Clear project (toolbar), Restore all settings and Delete all projects
// (Settings panel) -- get THREE tips, not one shared one. The shared version claimed they had to be
// "used together" to reach a first-time-visitor state; that is false (Tom caught it 2026-07-31).
// Settings live INSIDE each project document, so deleting every project deletes every setting too:
// Delete all projects alone is the full reset, exactly as init()'s own comment says. Each tip now
// states only its own scope, so none of them can be wrong about the others -- and no tip quotes
// another button's label, which is the cross-key dependency lpn_empty_hint was fixed for.
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_restore_tip']='أعد ضبط إعدادات هذا المشروع فقط. لا يتغير الرسم ولا المشاريع الأخرى. لإعادة استخدام مجموعة إعدادات، احفظ ملف مشروع لا يحتوي إلا على الإعدادات.';
$ec_lang['lpn_reset_all_tip']='احذف كل مشروع، وكل صورة خلفية، وكل إعداد، واختيارات الوحدات، ثم أعد تحميل الصفحة تماماً كما يراها زائر لأول مرة. هذا هو الضبط الوحيد الذي يمسح كل شيء.';
// `lpn_tool_clear`, `lpn_tool_clear_tip` and `lpn_confirm_clear` were REMOVED by Task 211 with the
// "Clear project" command itself -- see lpn_edit_delete_network for what replaced it and why.
// Task 263's one-time migration offer. Shown ONCE, on opening a project saved before inputs
// stopped being converted, and never again whatever the answer. Plain text only -- it is built with
// textContent into the dialog body.
$ec_lang['lpn_v2_restore_confirm']='تخزّن هذه الحاسبة وحدات المشروع ومدخلاته كما أُدخلت، لكنها كانت تحوّل الأرقام سابقاً إلى النظام الدولي للوحدات (SI) للتخزين. حُفظ هذا المشروع قبل ذلك التغيير، لذا خُزِّنت أرقامه بالنظام الدولي. هل تريد تحويلها مرة أخيرة إلى الوحدات الحالية؟ للمساعدة في التقدير، فيما يلي بعض الأقطار التي ستُحوَّل، بقيمها قبل التحويل وبعده:';
$ec_lang['lpn_v2_restore_yes']='تحويل';
$ec_lang['lpn_v2_restore_never']='لا. لا تسألني مرة أخرى.';
$ec_lang['lpn_v2_restore_no']='إغلاق لأتحقق أولاً من الوحدات الحالية';
$ec_lang['lpn_storage_too_new']='حُفظ هذا المشروع بإصدار أحدث من الصفحة، لذا لا يمكن فتحه هنا.';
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
$ec_lang['lpn_tool_file']='ملف';
$ec_lang['lpn_menu_edit']='تحرير';
$ec_lang['lpn_menu_insert']='إدراج';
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
$ec_lang['lpn_menu_map']='الخريطة';
// The street map behind a geographic project (ROADMAP Task 145). "Street map" rather than
// "basemap": a person who has never used GIS knows what a street map is.
//
// **THE MENU'S OWN HIDE/SHOW ROWS RETIRED 2026-09-22** (Tom: "I think we can retire the Hide/Show
// street map and satellite images rows. Detach and attach provide the same functionality."). Map,
// World map, Attach/Detach is now the on/off switch for every project kind. These two SHOW keys
// stay because the corner teaser (refreshBasemapTeaser()) still uses them for its street/satellite
// swap; lpn_basemap_hide, lpn_basemap_satellite_hide, lpn_basemap_tip and lpn_basemap_satellite_tip
// were deleted with the rows -- nothing else read them.
$ec_lang['lpn_basemap_show']='إظهار خريطة الشوارع';
$ec_lang['lpn_basemap_satellite_show']='إظهار الصور الفضائية';
$ec_lang['lpn_basemap_topo_show']='إظهار الخريطة الطبوغرافية';
// **THE PAIR OF NOUNS IS 'local' and 'georeferenced', LOWER CASE** (Tom's own edit of this block,
// 2026-09-16, dev/tom-coordinate-vocabulary-2026-09-16.md: *"The terms we need to use are
// 'Georeferenced' vs. 'Local or Arbitrary'"*). They replaced 'lat/lon' and 'xy'. Nothing renders
// these two: they are the ONE rendering of each project kind that every other string naming it must
// agree with, inside each language, and dev/scripts/mode_name_check.php reads them for exactly that.
$ec_lang['lpn_geomap']='مُسند جغرافياً';
$ec_lang['lpn_xymap']='محلي';
// **ONE ROW FOR UNITS AND COORDINATES** (Task 696, Tom 2026-09-23: *"Combine: 693 and 688 with 696
// as a single wizard"*). The placement steps follow only when the coordinate system changes.
$ec_lang['lpn_file_convert_as']='تحويل باسم…';
// **HIS OWN NAME FOR THE COPY** (Tom, 2026-09-18): the command belongs to the Save as family,
// so its result is a second version of this project and is named the way a second version is.
$ec_lang['lpn_copy_of']='نسخة من {name}';
// ---- THE CONVERT AS BOX (Task 696) ------------------------------------------------------------
// The three coordinate cases are Tom's own (R-155, 2026-09-22): "EPSG, unnamed (local) georeference,
// and not georeferenced". lat/lon is one EPSG system (EPSG:4326), not a fourth case; EPSG:3857 is a
// projected system in meters since Task 775.
$ec_lang['lpn_convas_title']='تحويل باسم';
$ec_lang['lpn_convas_coordsys_tip']='نظام الإحداثيات الذي تُحوَّل إليه النسخة. عندما يختلف عن نظام هذا المشروع، تتبعه خطوتا وضع. يفتح المشروع الذي يعرف موقعه بالفعل كلتا الخطوتين مُجابتين مسبقاً، فيمكنك قبولهما كما هما أو إجراء تغييرات.';
// {crs} is the name the map status strip shows for this project's coordinate system.
$ec_lang['lpn_convas_from']='الحالي: {crs}';
$ec_lang['lpn_convas_epsg']='نظام إحداثيات EPSG';
$ec_lang['lpn_convas_epsg_tip']='اختر نظام إحداثيات من سجل EPSG. نظام WGS 84 (EPSG:4326)، بخطي العرض والطول، هو الاختيار المقترح. يعطي WGS 84 / Pseudo-Mercator (EPSG:3857)، المسمى عادةً Web Mercator، الإحداثيين x وy بالأمتار، وتزيد مسافاته على الخريطة عن المسافات على الأرض كلما ابتعدنا عن خط الاستواء. تُحسب أطوال الأنابيب مسافاتٍ على الأرض في كلا النظامين.';
$ec_lang['lpn_convas_unnamed']='إسناد جغرافي محلي بلا اسم';
$ec_lang['lpn_convas_unnamed_tip']='إحداثيات محلية بوحدة الطول، مع إرفاق خريطة العالم.';
$ec_lang['lpn_convas_none_tip']='إحداثيات محلية بوحدة الطول، دون خريطة عالم حالياً.';
$ec_lang['lpn_convas_units_tip']='الوحدات التي تُحوَّل إليها النسخة.';
$ec_lang['lpn_convas_round']='تقريب القيم المحوَّلة';
$ec_lang['lpn_convas_round_tip']='يقرّب فقط الأرقام التي تعيد هذه العملية كتابتها، إلى أقرب خطوة تختارها. تُترك القيم التي لا تتغيّر وحدتها كما هي.';
$ec_lang['lpn_convas_round_none']='بلا تقريب';
$ec_lang['lpn_convas_round_flow']='الطلب والتدفق';
$ec_lang['lpn_convas_label_col']='اللاحقة';
$ec_lang['lpn_convas_label_tip']='نص يُضاف بعد هذه القيمة في تسميات خريطة النسخة، مثل \' mm\' أو \' gpm\'. مُعبَّأ مسبقاً من الوحدة المختارة أعلاه؛ امسحه لعدم وجود لاحقة.';
$ec_lang['lpn_convas_oneway']='التحويل إلى الوراء تحويل ثانٍ، وليس تراجعاً. قد لا يعود الرقم المحوَّل ثم المُعاد تحويله كما كُتب تماماً.';
$ec_lang['lpn_convas_ok']='تحويل';
// {crs} is the coordinate system's own name, or its code if this build does not know it (Tom,
// 2026-09-25: "What, specifically, is 'that coordinate system'?").
$ec_lang['lpn_convas_no_transform']='{crs} من بين الأنظمة القليلة المدرَجة التي لا تملك معلومات إسقاط قابلة للاستخدام، فلا يمكن التحويل إليه أو منه. لم يُحوَّل شيء.';
// {name} is the new project's name.
$ec_lang['lpn_convas_done']='النسخة المحوَّلة هي {name}. المشروع الأصلي لم يتغيّر.';
$ec_lang['lpn_convas_cancelled']='لم يُحوَّل شيء. أُغلقت النسخة، والمشروع الأصلي لم يتغيّر.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_convert_as_tip']='ينسخ هذا المشروع إلى تبويب جديد ويحوّل النسخة إلى نظام الإحداثيات والوحدات التي تختارها. عند تغيّر نظام الإحداثيات، يرشدك معالج خلال تقريب الخريطة خلف شبكتك تقريباً، ثم تغيير حجم شبكتك وتدويرها على الخريطة بدقة أكبر. يبقى هذا المشروع تماماً كما هو. للإسناد الجغرافي دون تحويل أي شيء، استخدم الخريطة، خريطة العالم، إرفاق بدلاً من ذلك.';
// Task 696: a project that already knows where it is (lat/lon, an EPSG coordinate system, or an
// attached world map) opens the placement steps already answered. Tom's own sentence for this case
// from his 2026-09-16 edits, with the step 1 button added because the wizard opens at step 1.
$ec_lang['lpn_georef_answered']='هذا المشروع مُسند جغرافياً بالفعل، فالشبكة موجودة على الخريطة بالفعل ولم يتحرك شيء. تحقق من أنها في المكان الصحيح، ثم اضغط زر ضع النموذج هنا وزر احتفظ بهذا الوضع.';
$ec_lang['lpn_georef_intro']='يتطلّب وضع النموذج خطوتين. الخطوة 1 تقريبية: يبقى النموذج ثابتاً على الشاشة بينما تحرّك الخريطة خلفه وتكبّرها أو تصغّرها، حتى يصبح الموقع تحت النموذج بمقياس صحيح تقريباً. لا يوجد دوران في هذه الخطوة. الخطوة 2 دقيقة: اسحب النموذج نفسه وغيّر حجمه ودوّره. يبدأ المشروع على خريطة العالم كله، فابحث عن الموقع أولاً، ثم اضغط زر ضع النموذج هنا.';
$ec_lang['lpn_georef_adjust']='النموذج الآن مرتبط بالخريطة، فيتحرك معها. اسحب النموذج لتحريكه، أو اسحب زاوية لتغيير حجمه، أو اسحب المقبض الدائري فوق النموذج لتدويره. أو أدخل المسافة الأرضية وزاوية الدوران أدناه.';
$ec_lang['lpn_georef_step1']='الخطوة 1 من 2 — سريعة';
$ec_lang['lpn_georef_step2']='الخطوة 2 من 2 — دقيقة';
$ec_lang['lpn_georef_step1_hint']='يبقى المشروع ثابتاً على الشاشة. حرّك الخريطة تحته وكبّرها أو صغّرها حتى تعرض الخريطة الموقع الصحيح تقريباً بالمقياس الصحيح تقريباً، ثم اضغط زر ضع النموذج هنا.';
$ec_lang['lpn_georef_detach']='التقطه مرة أخرى';
$ec_lang['lpn_georef_size_prompt']='ما هو عرض المشروع تقريباً من الشرق إلى الغرب؟';
// ---- The icon-only toolbar (dev/toolbar-icons.md) ----
$ec_lang['lpn_tool_add_chain_tip']='سلسلة من الملتقيات والأنابيب: حدّد نقطة على الخريطة لإضافة ملتقى، ثم حدّد كل نقطة تالية لإضافة أنبوب وملتقى. حدّد عقدة موجودة للمتابعة منها. اضغط Escape لإنهاء السلسلة.';
// The Shape tool (Task 779). The word is Tom's: "we call it a 'Shape'".
$ec_lang['lpn_tool_add_shape']='شكل';
$ec_lang['lpn_tool_add_shape_tip']='ارسم نقطة أو خطاً متعدد القطع أو مضلعاً على الخريطة. الشكل توضيح ولا يُعد جزءاً من الشبكة. حدّد كل نقطة، ثم حدّد النقطة الأخيرة مرة أخرى أو اضغط Enter أو انقر بزر الفأرة الأيمن للإنهاء. حدّد النقطة الأولى مرة أخرى لإغلاق الشكل في صورة مضلع.';
// Edited by TGH 2026-09-07; the Shift sentence rewritten 2026-09-08 on his ruling that Shift keeps
// the selection and toggles what the shape catches (it used to say "add").
$ec_lang['lpn_tool_area_tip']='تحديد منطقة: نافذة أو تحديد حر أو مضلع.';
$ec_lang['lpn_area_selected']='{n} محدد.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_area_none']='لم يُعثر على شيء في تلك المنطقة.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_vertices_tip']='أضف نقاط انعطاف الأنبوب وأزلها. حدّد نقطة على أنبوب لإضافة نقطة انعطاف، وحدّد نقطة انعطاف لإزالتها، واسحب نقطة انعطاف لتحريكها. تغيّر نقطة الانعطاف الطول التلقائي، لكنها لا تضيف فواقد موضعية (محلية) ولا تغيّرها.';
$ec_lang['lpn_tool_undo_tip']='طول سجل التراجع = 20 إجراءً';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_zoom_extent_tip']='ملاءمة الشبكة كلها مع نافذة الخريطة. لتكبير مستطيل تسحبه بدلاً من ذلك، اضغط W أو حدّد المثلث الصغير في زاوية زر شريط الأدوات إظهار الكل. انظر أيضاً عناصر التحكم في التكبير أعلى يمين الخريطة.';
$ec_lang['lpn_tool_zoom_selection_tip']='يقرّب الخريطة بحيث تملأ العناصر المحددة نافذة الخريطة. حدّد عنصراً واحداً أو أكثر أولاً.';
$ec_lang['lpn_tool_zoom_window_tip']='حدّد زاويتين أو اسحب مستطيلاً. اضغط مرة أخرى لملاءمة العرض.';
// Tom's wording, 2026-09-25.
// Tom's wording, 2026-09-25.
// Edited by TGH 2026-09-07
$ec_lang['lpn_find_menu_tip']='بحث واستبدال بسيط أو معقد';
// **"Toolbar"** (Tom renamed it from "Toolbar key" to "Toolbar" on 2026-09-30).
// The row is not a second toolbar and not a repeat of one -- it is the LEGEND for an icon-only
// strip, derived from toolbarIconIndex, and on a touch screen it is the only way to read the
// strip at all without a deliberate press-and-hold. The row earns its place.
$ec_lang['lpn_help_icons']='شريط الأدوات';
// ---- The right panel: Visibility ----
$ec_lang['lpn_pane_right_toggle']='الظهور';
$ec_lang['lpn_color_legend_open_tip']='اضغط لفتح إعدادات التلوين وتغيير هذه الألوان.';
$ec_lang['lpn_color_node_field']='تلوين العقد حسب';
$ec_lang['lpn_color_link_field']='تلوين الأنابيب حسب';
$ec_lang['lpn_color_ramp_sequential']='تسلسلي';
$ec_lang['lpn_color_ramp_diverging']='تباعدي';
// The ramp picker (ROADMAP Tasks 427 and 429). The RAMPS themselves carry no names on screen --
// the picker is pictures -- so the only strings here are the family headings, the controls beside
// them, and the three ways a typed range limit can be refused.
$ec_lang['lpn_settings_color_classes']='عدد النطاقات';
// "Data classification method", the trade's own term -- ArcGIS Pro's help page is titled
// "Data classification methods" and QGIS calls the act "Classify"; quantile, natural breaks
// (Jenks) and equal interval are all named there. "Range allocation" was our own coinage and
// appears in none of the reference tools. Tom, 2026-08-19: "Don't drop the 'method'. That's the
// point of this control." -- the dropdown holds METHODS, and the noun alone would name the result.
$ec_lang['lpn_color_mode']='توزيع النطاقات';
$ec_lang['lpn_color_ranges_note']='تُثبَّت الحدود أدناه بمجرد ضبطها؛ فهي لا تتبع النتائج مع تغيّرها. يؤدي اختيار طريقة تصنيف بيانات أعلاه إلى ضبط الحدود من حالة النظام الحالية. إذا غيّرت أي قيمة يدوياً، تصبح الطريقة أعلاه يدوي.';
$ec_lang['lpn_color_criterion_note']='تأخذ هذه الطريقة حدودها من معيار تصميم، لذا يكون عدد الألوان ثابتاً ما دامت هذه الطريقة مختارة.';
$ec_lang['lpn_color_break_number']='يجب أن يكون الحد رقماً. لم تتغيّر الخريطة.';
$ec_lang['lpn_color_break_order']='يجب أن يكون كل حد أكبر من الذي قبله. لم تتغيّر الخريطة.';
$ec_lang['lpn_color_break_count']='يجب أن يكون عدد الحدود أقل بواحد من عدد الألوان. لم تتغيّر الخريطة.';
$ec_lang['lpn_color_ramp_qualitative']='نوعي';
$ec_lang['lpn_color_ramp_rainbow']='قوس قزح';
$ec_lang['lpn_color_ramp_rainbow_eg']='يطابق EPANET';
$ec_lang['lpn_color_example_material']='المادة';
$ec_lang['lpn_color_ramp_ylgnbu']='من الأصفر إلى الأزرق';
$ec_lang['lpn_color_ramp_rdylbu']='من الأحمر إلى الأزرق، عبر الأصفر';
$ec_lang['lpn_georef_drop']='ضع النموذج هنا';
$ec_lang['lpn_georef_finish']='احتفظ بهذا الوضع';
$ec_lang['lpn_georef_scale']='المسافة الأرضية لكل وحدة رسم';
// Edited by TGH 2026-09-07
// R-219 (Tom, 2026-09-24, answering R-190): the sentence that replaces the retired "These are
// already lat/lon" button -- typing 1 here reaches the same result the button used to, for a file
// whose own numbers should be used unchanged.
$ec_lang['lpn_georef_scale_tip']='يُحسب تلقائياً. حرّره للتغيير. أدخل 1 لاستخدام إحداثيات الملف دون تغيير كمسافة أرضية، مثلاً لملف بلا نظام إحداثيات.';
$ec_lang['lpn_georef_rotation']='الدوران عكس عقارب الساعة (بالدرجات)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_rotation_tip']='دوران النموذج كله عكس عقارب الساعة، لمحاذاته مع نظام الإحداثيات الجديد.';
// Tom's own wording for these two, from his 2026-09-16 edits (dev/tom-coordinate-vocabulary-2026-09-16.md):
// the wizard now ends on whichever coordinate system File, Convert as chose, not always lat/lon.
$ec_lang['lpn_georef_confirm']='هل تريد وضع النموذج في هذا الموضع على الخريطة؟ يمكن بعد ذلك سحب العناصر واحداً واحداً. المتابعة تحوّل كل الإحداثيات دفعة واحدة. لاستعادة الإحداثيات القديمة، أغلق هذا المشروع دون حفظ وافتح المشروع الأصلي.';
$ec_lang['lpn_georef_done']='هذا الآن مشروع على خط العرض وخط الطول. اسحب أي عنصر لتقريبه من موقعه الحقيقي.';
$ec_lang['lpn_georef_backdrop_unrotated']='تحرّكت الصورة الخلفية وتغيّر حجمها مع النموذج، لكن تعذّر تدويرها. استخدم الخريطة، صورة خلفية، نقل لمحاذاتها.';
$ec_lang['lpn_georef_empty']='لا يحتوي هذا الملف على شبكة، فلا يوجد ما يمكن وضعه.';
$ec_lang['lpn_georef_unavailable']='لم تُحمَّل أداة الوضع. أعد تحميل الصفحة وحاول مرة أخرى.';
// Switching projects while a model is being placed corrupted BOTH of them (Tom, 2026-09-08),
// so the strip refuses and says which two commands end the wizard.
$ec_lang['lpn_georef_tab_locked']='أنهِ التحويل بزر "احتفظ بهذا الوضع"، أو اضغط إلغاء، قبل التبديل بين المشاريع. ينطبق الوضع على هذا المشروع فقط.';
// Saving during the wizard writes a document whose coordinates are half moved, so Save takes the
// same refusal (Tom, 2026-09-08: *"Maybe the Save button should be disabled for consistency."*).
// Its own sentence rather than the one above: the two commands that end the wizard are the same,
// and "before you switch projects" is not true of a save.
$ec_lang['lpn_georef_save_locked']='أنهِ عملية الوضع بزر "احتفظ بهذا الوضع"، أو اضغط إلغاء، قبل الحفظ. لا يزال المشروع قيد الوضع، فما تراه على الشاشة ليس بعد ما سيُكتب في الملف.';
$ec_lang['lpn_goto_menu']='الانتقال إلى خط عرض وخط طول…';
// Edited by TGH 2026-09-07
// **TOM'S OWN TWO SENTENCES, 2026-09-08**, replacing a longer pair and an explanation he struck:
// *"The tip clarification is pointless IMO because nobody thinks that a single number is a
// lat/lon."* The parser accepts `38,122` and `38.122` as a pair on his ruling of the same day; the
// examples in lpn_goto_bad show all three shapes, which is where somebody whose last attempt failed
// is actually reading.
$ec_lang['lpn_goto_prompt']='خط العرض وخط الطول، بهذا الترتيب';
$ec_lang['lpn_goto_bad']='هذا ليس خط عرض وخط طول واحداً. جرّب 38 -122، مع مسافة بينهما.';
$ec_lang['lpn_georef_goto']='الانتقال إلى…';
$ec_lang['lpn_georef_twopt']='استخدام نقطتين معروفتين';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_twopt_tip']='ضع النموذج بدقة عندما يكون خطا العرض والطول الحقيقيان لنقطتين على الرسم معروفين. حدّد إحداهما، وأدخل خط عرضها وخط طولها، ثم افعل الشيء نفسه لنقطة ثانية. يُحسب الموضع والمقياس والدوران من هاتين النقطتين. اضغط مرة أخرى للإلغاء، أو اضغط Esc.';
$ec_lang['lpn_georef_twopt_pick1']='حدّد نقطة على رسمك تعرف خط عرضها وخط طولها.';
$ec_lang['lpn_georef_twopt_pick2']='حدّد الآن نقطة ثانية معروفة، بأبعد ما يمكن عن الأولى.';
$ec_lang['lpn_georef_twopt_same']='هذه هي النقطة التي اخترتها أولاً. اختر نقطة مختلفة.';
$ec_lang['lpn_georef_twopt_done']='أصبح النموذج الآن قائماً على النقطتين اللتين أدخلتهما. تحقّق منه، ثم اضغط زر احتفظ بهذا الوضع.';

// ---- The bottom pane (ROADMAP Task 434) ----
// One panel below the map, holding a tab for each thing that is read while the map is edited: the
// profile first, tables later. The toggle is on the toolbar because it is the strip a reader
// scans for "what else can this page show me".
$ec_lang['lpn_pane_toggle']='اللوحة السفلية';
$ec_lang['lpn_pane_toggle_tip']='أظهر اللوحة أسفل الخريطة أو أخفها. تحتوي على جدول لكل نوع من العناصر، وعلى رسوم بيانية.';
$ec_lang['lpn_pane_resize']='اسحب لجعل اللوحة أطول أو أقصر';
$ec_lang['lpn_pane_tab_junctions']='الملتقيات';
$ec_lang['lpn_pane_tab_reservoirs']='الخزانات';
$ec_lang['lpn_pane_tab_tanks']='الصهاريج';
$ec_lang['lpn_pane_tab_pipes']='الأنابيب';
$ec_lang['lpn_pane_tab_pumps']='المضخات';
$ec_lang['lpn_pane_tab_valves']='الصمامات';
$ec_lang['lpn_pane_tab_tip']='حرّر العناصر كجدول يشبه جدول البيانات. لا يمكن تحرير أعمدة النتائج. راجع المساعدة، الملاحظات للاطلاع على اختصارات لوحة المفاتيح.';
$ec_lang['lpn_pane_popout']='فتح في مربع';
$ec_lang['lpn_pane_none']='لا تحتوي هذه الشبكة على أي منها بعد.';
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
$ec_lang['lpn_pane_text_attached']='مرفق';
$ec_lang['lpn_pane_not_used']='غير مستخدَم';
// What a filtered table says above its rows, so hidden rows always have a visible cause. {q} is the
// query line, {n} how many rows are showing and {all} how many the table holds unfiltered.
$ec_lang['lpn_pane_filter_note']='تمت التصفية حسب {q}. عرض {n} من {all}.';
$ec_lang['lpn_pane_filter_clear']='إظهار الكل';
// Added to the filtered table's line (Task 738): rows edited since Filter in table was pressed stay
// in the table even when they no longer match, dimmed and marked, until it is pressed again. {n} is
// how many. Worded as a label and a count so no plural form is needed.
$ec_lang['lpn_pane_filter_stale']='الصفوف التي لم تعد مطابقة: {n}.';
// Not lpn_pane_none: the network may be full of pipes and none of them match the filter, which is a
// different fact and the one the reader needs.
$ec_lang['lpn_pane_filter_none']='لا شيء في هذا الجدول يطابق عامل التصفية.';
// Selection only (Task 757): the Tables pane filtered to what is selected on the map. Parallel to
// lpn_pane_filter_note. The line names the Find filter too when both are on.
$ec_lang['lpn_pane_filter_sel_note']='التحديد فقط. عرض {n} من {all}.';
$ec_lang['lpn_pane_filter_sel_and']='تمت التصفية حسب {q} والتحديد فقط. عرض {n} من {all}.';
$ec_lang['lpn_pane_filter_sel_none']='لا يوجد أي من العناصر المحددة في هذا الجدول.';
$ec_lang['lpn_pane_sel_only']='التحديد فقط';
$ec_lang['lpn_pane_sel_only_none']='لم يُحدَّد أي عنصر. حدّد العناصر على الخريطة أولاً.';
// Show scenarios (Tom, 2026-10-05): the table's cell menu switch that lists every asset once per
// scenario, with a Scenario column after ID.
$ec_lang['lpn_pane_scn_show']='إظهار السيناريوهات';
// Two switches on the cell menu while Show scenarios is on (Tom, 2026-10-07): keep only the rows whose
// scenario holds a value of its own in this table, and keep only the open scenario's rows.
$ec_lang['lpn_pane_scn_ov_only']='التجاوزات فقط';
$ec_lang['lpn_pane_scn_cur_only']='السيناريو الحالي فقط';
$ec_lang['lpn_pane_inactive_show']='تضمين الطوبولوجيا غير الفعّالة';
// The line above a table while either switch is on, beside the filter's own Show all. {filters} is one
// or both of the two switch names, joined by a comma; {n} the rows showing, {all} the rows without them.
$ec_lang['lpn_pane_scn_filter_note']='{filters}. يُعرض {n} من {all}.';
// The cell menu's item that removes the selected cells' scenario overrides, so each reads what its
// scenario inherits (Tom, 2026-10-06). Greyed when no selected cell holds one.
$ec_lang['lpn_ovm_child_ask']='هل تريد مسح تجاوزات السيناريوهات الفرعية (الإجمالي {n})؟';
$ec_lang['lpn_ovm_child_tip']='تتجاوز سيناريوهات فرعية هذه القيمة (الإجمالي {n}). انقر لمسح تجاوزاتها.';
$ec_lang['lpn_ovm_dot_clear']='انقر لمسحه.';
$ec_lang['lpn_ovm_dot_set']='موروثة. انقر لجعلها تجاوزاً في هذا السيناريو، بالقيمة المعروضة.';
$ec_lang['lpn_pane_clear_override']='مسح التجاوز';
// The tip on a table cell holding a value set in its row's scenario (Tom, 2026-10-06: "Demand alt.:
// Max day"). {category} is an lpn_alt_cat_* name; {alternative} is the alternative's name, which
// in Basic mode is its scenario's.
$ec_lang['lpn_pane_scn_alt_tip']='{category} بديل: {alternative}';
// The pin beside the ID in the first column. The ID itself was this control until 2026-09-19,
// underlined and turning link blue; the ID is an ordinary editable cell now and this is the way
// back to the map. It is the button's ONLY name, the button having no text, so it is both the tip
// and what a screen reader says, with the ID read after it.
$ec_lang['lpn_pane_goto_tip']='تكبير وتحديد';
$ec_lang['lpn_goto_on_map']='عرض على الخريطة';
$ec_lang['lpn_pane_select_on_map']='تحديد على الخريطة';
$ec_lang['lpn_pane_unselect_on_map']='إلغاء التحديد على الخريطة';
$ec_lang['lpn_pane_print']='طباعة الجدول';
// Tom, 2026-10-06. Copy with headings puts the heading line, unit included, above the selected cells; plain
// Copy never does. The two Export rows download the whole table as shown.
$ec_lang['lpn_pane_copy_heads']='نسخ مع عناوين الأعمدة';
// Tom, 2026-10-07. File, Export to, ODS/XLSX/CSV file: a box asking which tables and which scenarios.
// {format} is ODS, XLSX or CSV, the file format's own name, never translated.
$ec_lang['lpn_export_table_title']='تصدير إلى {format}';
$ec_lang['lpn_export_table_current']='الحالي';
$ec_lang['lpn_export_table_all']='الكل';
$ec_lang['lpn_export_table_go']='تصدير';
$ec_lang['lpn_export_table_scn_note']='لا تُصدَّر النتائج إلا للسيناريو الذي حُسب آخر مرة.';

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
$ec_lang['lpn_menu_project']='المياه';
// THE ONE MENU-BAR ITEM WITH A TIP (Task 499.02). The other five are the words every application
// uses; this one is ours, and the tip says what a person gains by opening it. **The value is TOM'S
// OWN FINAL WORDING, 2026-08-24, and it is set verbatim** -- an earlier draft added "under the map"
// to his sentence, which was both an edit he did not make and factually wrong: the transport sits in
// the TOOLBAR, above the map. Do not qualify this sentence again. The rule it states is in
// dev/looped-network-calculator-scope.md: every command lives in the menu bar, the transport is the
// one exception, and it is exempt because it is a position in a run rather than a command.
$ec_lang['lpn_menu_project_tip']='كل ما يخص نمذجة شبكات المياه (عدا أزرار تشغيل الرسوم المتحركة)';
$ec_lang['lpn_tables_menu']='الجداول';
// Water > Morph (Task 781; Tom, 2026-10-14: *"I like the term 'Morph' (Transform) for this feature"*;
// first built as Change type, Tom, 2026-10-05: *"It would be nice to provide a tool under Water or Tables
// to Change node type for any asset, where if it has information that can't be ported to the new
// type, we alert and ask."*). The fly-out reuses lpn_tool_add_junction/_reservoir/_tank. The box it
// asks in lists one line per value lost: {id} is the asset's ID, {property} a field label the
// popup already uses, {value} the number or name with its unit, {scenario} a scenario's name.
// dev/asset-type.md.
$ec_lang['lpn_morph_menu']='تغيير النوع';
$ec_lang['lpn_morph_tip']='يحوّل العقد المحددة إلى ملتقيات أو خزانات أو صهاريج، أو الروابط المحددة إلى أنابيب أو مضخات أو صمامات. يحتفظ كل عنصر بمعرّفه ومكانه واتصالاته وكل قيمة يملكها النوع الجديد أيضاً. في الأساس يتغيّر العنصر نفسه، ويُطلب إليك التأكيد أولاً إذا كانت ستضيع أي قيمة. وفي أي سيناريو آخر يكون النوع الجديد تجاوزاً في ذلك السيناريو وحده، وتبدأ القيم التي يملكها النوع الجديد وحده من الإعدادات > العناصر > القيم.';
$ec_lang['lpn_morph_ok']='تغيير';
// {ids} lists the selected assets of the other kind (nodes when a link type was chosen, and links
// when a node type was chosen), separated by commas.
$ec_lang['lpn_morph_other_kind']='لا يمكن تغيير العقدة إلا إلى نوع آخر من العقد، ولا الرابط إلا إلى نوع آخر من الروابط. لم يُغيَّر نوع: {ids}';
// The Properties row shown where a scenario morphs the asset (Task 781): the type it is in this
// scenario, beside the override marker.
$ec_lang['lpn_field_type_tip']='نوع هذا العنصر في هذا السيناريو، ويحدده تغيير النوع. امسح التجاوز لاستخدام نوع السيناريو الأصل.';
$ec_lang['lpn_change_type_lost']='ستضيع هذه القيم:';
// The key to the lines under it (Tom, 2026-10-06: *"Provide a key for the loss report. 'ID: Lost entry'."*).
$ec_lang['lpn_change_type_key']='كل سطر: المعرّف: الخاصية والقيمة اللتان ستُفقدان';
$ec_lang['lpn_change_type_line']='{id}: {property} {value}';
$ec_lang['lpn_change_type_line_scenario']='{id}: {property} {value}، في السيناريو {scenario}';
$ec_lang['lpn_change_type_line_alternative']='{id}: {property} {value}، في البديل {alternative}';
$ec_lang['lpn_change_type_more']='و{n} أخرى.';
// Heads the lines a tank-to-reservoir or reservoir-to-tank change states rather than loses: the
// water surface is carried, so the new head or water depth is listed with its value.
$ec_lang['lpn_change_type_surface']='تُبقي هذه سطح الماء حيث كان. علو الخزان هو منسوب الصهريج مضافاً إليه عمق مائه، وعمق ماء الصهريج هو علو الخزان مطروحاً منه منسوبه:';
$ec_lang['lpn_change_type_meaning']='تختبر هذه الضوابط والقواعد عقدة يجري تغييرها، وستقرؤها قراءة مختلفة: يُختبر الملتقى بضغطه، ويُختبر الصهريج أو الخزان بمنسوب مائه.';
// The link half (Tom, 2026-10-06: "Proceed."). Each heads a list of "ID: entry" lines.
$ec_lang['lpn_change_type_born']='هذه القيم جديدة، وهي مضبوطة كما في عنصر مرسوم حديثاً:';
$ec_lang['lpn_change_type_no_curve']='{id}: لا منحنى علو للمضخة، فلا تضيف المضخة أي علو حتى يُختار منحنى، ويكتبها تصدير .inp أنبوباً';
$ec_lang['lpn_change_type_becomes']='{id}: {property} {value}، في السيناريو {scenario}، يصبح {new}';
$ec_lang['lpn_change_type_customers']='لا يخدم المشتركين إلا الأنبوب، لذا يُوصَل هؤلاء المشتركون بدلاً من ذلك بالعقدة المعروضة بين قوسين، حيث طلبهم مطبَّق بالفعل. يبقون حيث رُسموا، ولا يتغيّر طلبهم:';
$ec_lang['lpn_change_type_setting']='تعطي هذه الضوابط والقواعد ضبط رابط يجري تغييره أو تختبره. الضبط كمية مختلفة في الأنبوب والمضخة والصمام، لذا ستقرؤه قراءة مختلفة:';
$ec_lang['lpn_change_type_rules']='تسمّي أسطر القواعد هذه رابطاً بنوعه، وستسميه بنوعه الجديد بدلاً من ذلك:';
$ec_lang['lpn_tables_menu_tip']='عرض العناصر وتحريرها في جداول في اللوحة السفلية.';
// The Run row's own tip, NOT lpn_time_run_tip: this row exists partly to answer "where is my Run
// button?" for somebody whose project recalculates by itself, and that sentence is not true of the
// toolbar button, which is the one that goes away.
// Edited by TGH 2026-09-07
$ec_lang['lpn_run_menu_tip']='تشغيل المحاكاة. غير ضروري عندما يكون "إعادة الحساب تلقائياً" مفعّلاً في الإعدادات، الحساب، الحلّال. عند إيقافه يظهر زر احسب في شريط الأدوات.';
// ---- automatic recalculation (Task 467) ----
// "Simulation" rather than "network" or "results": it is the word EPANET uses for working a network
// out over time, and this switch is about the run, not about the drawing.
$ec_lang['lpn_settings_auto_run']='إعادة الحساب تلقائياً';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_auto_run_tip']='أوقفه إذا كانت إعادة الحساب بطيئة جداً. ما دام مفعّلاً، يكون زر احسب مخفياً.';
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
$ec_lang['lpn_time_run_slow']='استغرقت هذه الشبكة {secs} ث لحسابها، و"إعادة الحساب تلقائياً" مفعّل، فتُحسب بعد كل تغيير. لإيقاف ذلك وإظهار زر احسب، أوقف تفعيل "إعادة الحساب تلقائياً" في الإعدادات، الحساب، الحلّال.';
// Moved out of the suite-wide More menu, 2026-08-13 (Tom: "the walkthrough is a little
// incongruous... Should it go in the lpn menu instead?"). It should, for two reasons the More menu
// could not satisfy. The post is entirely about THIS calculator, so beside About/Install/Contact
// the plural read as "guides to the calculators" and overstated it; here it needs no qualifier.
// And every other menu-bar item acts on the project, while this one leaves the site -- unremarkable
// as a row inside Help, out of place as a sixth document verb.
$ec_lang['lpn_menu_help']='مساعدة';
// PLURAL is literally true and is not aspirational (Tom, 2026-08-13): the single post contains
// three use-case walkthroughs of this calculator. So the row links straight to the post; no blog
// label page is needed to make the plural honest.
//
// The post is in English and the label does NOT say so (Tom, 2026-08-13): "I am inclined to take my
// chances with automatic browser translators and not flag it as English." Browser translation is
// good enough on a blog page, and a permanent "(in English)" cost more, constantly, than the
// occasional reader who meets it untranslated.
$ec_lang['lpn_help_screenshots']='معرض لقطات الشاشة';
$ec_lang['lpn_help_walkthroughs']='جولات إرشادية';
// Replaces "Clear project" (Task 211). Tom, 2026-08-04: that command was a vestige of the days when
// this page held ONE project -- with tabs, emptying a project is not a thing anyone needs, because
// starting a new tab and closing the old one is the same act in fewer ideas. What is genuinely still
// wanted is emptying the DRAWING while keeping the project: duplicate a project, delete its network,
// keep its settings and its background image.
$ec_lang['lpn_edit_delete_network']='حذف الشبكة';
$ec_lang['lpn_confirm_delete_network']='هل تريد حذف كل عقدة وأنبوب وتسمية نصية في هذا المشروع؟ تبقى الصورة الخلفية واسم المشروع وإعداداتك دون تغيير.';
// Find and replace (Tasks 420, 353 and 389). One panel does all three jobs: an exact ID lookup,
// which is what EPANET's Map Finder does; a condition on a value, which nothing else offers; and a
// write to everything the condition matched. **It is called by the standard name** -- Tom,
// 2026-08-24: "call it the standard 'Find and replace'. Do that under Edit. Very conventional,
// though deceptively understated for such a powerful thing, as always." The understatement is the
// point: a conventional name is what makes a powerful command findable by somebody who has never
// read a word about this page.
$ec_lang['lpn_find_menu']='بحث واستبدال';
// Copy and Paste properties (Task 782; Tom, 2026-10-12: a clipboard, no confirmation). Identity and
// placement are never pasted.
$ec_lang['lpn_copy_props_menu']='نسخ الخصائص';
$ec_lang['lpn_copy_props_done']='نُسخت خصائص {id}.';
$ec_lang['lpn_copy_props_no_overrides']='لا تجاوزات للنسخ.';
$ec_lang['lpn_copy_props_done_ov']='نُسخت تجاوزات {id} في هذا السيناريو.';
$ec_lang['lpn_paste_alt_created']='أُنشئ البديل {name} من الفئة {category} لهذا السيناريو.';
$ec_lang['lpn_paste_props_menu']='لصق الخصائص في التحديد';
$ec_lang['lpn_paste_props_off_none']='لم يُنسخ شيء. انقر بزر الفأرة الأيمن على عنصر أو اضغط عليه مطولاً، ثم اختر نسخ الخصائص.';
$ec_lang['lpn_paste_props_off_select']='حدّد العناصر المراد اللصق فيها، ثم اختر لصق الخصائص في التحديد.';
$ec_lang['lpn_paste_props_off_kind']='لا يوجد عنصر محدد يمكنه تلقي الخصائص المنسوخة.';
$ec_lang['lpn_tsb_menu']='رسم السلسلة الزمنية';
// The map's right-click (and long press) menu on a Text and on a dragged label (2026-10-14). Edit text
// opens the in-place editor; Reset position sends a dragged label or an attached Text home.
$ec_lang['lpn_ctx_edit_text']='تحرير النص';
$ec_lang['lpn_ctx_reset_position']='إعادة تعيين الموضع';
$ec_lang['lpn_ctx_reset_position_off_tip']='لا يمكن إعادة تعيين الموضع إلا لتسمية أو نص مرتبط سُحب من موضعه الأصلي.';
$ec_lang['lpn_tsb_off_tip']='يحتاج إلى نتائج الفترة الممتدة. اضبط مدة تشغيل كلية في الإعدادات، الحساب، الوقت، ثم احسب.';
$ec_lang['lpn_tsb_close']='إغلاق الرسم';
$ec_lang['lpn_tsb_resize']='اسحب لتغيير الحجم';
$ec_lang['lpn_tsb_quantity']='الكمية المراد رسمها';
$ec_lang['lpn_tsb_max']='أغلق رسماً قبل فتح آخر. يبقى حتى {n} مفتوحاً.';
$ec_lang['lpn_paste_done_one']='لُصقت خصائص {id} في {to}. القيم التي تغيّرت: {n}.';
$ec_lang['lpn_paste_done_many']='لُصقت خصائص {id} في {m} عنصراً. القيم التي تغيّرت: {n}.';
$ec_lang['lpn_paste_skip_breakdown']='لم يُلصق: {n} (الطلب قائمة فئات).';
$ec_lang['lpn_paste_skip_valve']='لم يُلصق: {n} (أنواع الصمامات مختلفة).';
$ec_lang['lpn_find_title']='البحث والاستبدال';
$ec_lang['lpn_find_scope']='ما الذي تبحث فيه';
$ec_lang['lpn_find_scope_all']='كل شيء';
$ec_lang['lpn_find_scope_source']='المصدر';
$ec_lang['lpn_find_source_no_chemical']='لا تُتتبَّع أي مادة كيميائية، فلا مصدر لأي عقدة.';
$ec_lang['lpn_find_property']='الخاصية';
$ec_lang['lpn_find_condition']='الشرط';
$ec_lang['lpn_find_value']='القيمة';
$ec_lang['lpn_find_btn']='بحث';
// THE TABLE FILTER (Task 597). {q} is the query line as the reader wrote it, {n} and {all} are
// whole numbers. Tom, 2026-09-06: "Maybe Find could have next to the Find button a Filter in tables
// button ... with a selector for which table." Task 708, 2026-09-23: the button sits on the
// same line as Find. R-197 (2026-09-25), after the selector was cut and Tom reported "We lost the
// selector now": "I think what is simplest and closest to what we have is a simple 'Filter in
// table' button ... I think it implies that we filter all tables insofar as we can if 'Everything'
// is selected." One button, no selector; which table(s) it fills follows the scope in
// buildFilterRow()/applyTableFilter(), never a control of its own.
$ec_lang['lpn_find_filter_btn']='تصفية في الجدول الحالي';
$ec_lang['lpn_find_filter_tip']='إظهار الصفوف المطابقة لـ"ما الذي تبحث فيه" أعلاه فقط، في كل جدول جرى البحث فيه.';
// The multi-table receipt, printed when "Everything" (or a typed compound query) filters more than
// one table at once: one {table}: {n} of {all} row per table the query could be asked of, joined
// into {rows} of the summary line below. Every number is a count already shown on the table's own
// banner; this line only says which tables got one.
$ec_lang['lpn_find_filter_row']='{table}: {n} من {all}';
$ec_lang['lpn_find_filter_summary']='مُصفّى حسب {q}. {rows}.';
// The one case a typed query can reach with no table left to fill: every property it names is one
// no table on this page carries (Everything.Connectivity, filtering junctions and reservoirs and
// tanks, does not reach this line; it is here for a future property that names nothing at all).
$ec_lang['lpn_find_filter_none']='لا ينطبق هذا الاستعلام على أي جدول.';
// The conditions read as the middle of a sentence: "ID contains 12", "Pressure below 20".
// Keep them lowercase, so the three pull-downs read left to right, and keep them COPULA-FREE
// (Task 438 Wave 0): a finite verb has to agree with the property noun chosen in the select above
// it, and no one fixed fragment can agree with Diameter, Elevation and Status at once.
// **THE COMPARISON WORDS ARE EPANET'S** (Tom, 2026-09-06: "EPANET uses Below, Equal to, and Above
// for filter comparisons. I like this."). They were "greater than" and "less than" until the table
// filter shipped (Task 597), and one vocabulary across the two boxes is the whole point: a filter
// and a search that teach different words for one idea are two things to learn. The old spellings
// are still ACCEPTED by the query parser, so a line written down before the change still reads.
$ec_lang['lpn_find_op_contains']='يحتوي على';
$ec_lang['lpn_find_op_equals']='يساوي';
$ec_lang['lpn_find_op_gt']='أكبر من';
$ec_lang['lpn_find_op_lt']='أصغر من';
// A condition that takes no value: it asks whether the asset states this property at all.
$ec_lang['lpn_find_op_empty']='فارغ';
// {n} is a whole number.
$ec_lang['lpn_find_count']='عُثر على {n}. حدّد واحداً للانتقال إليه.';
$ec_lang['lpn_find_shift_hint']='Shift+click للتبديل: يُضيف العنصر إذا لم يكن ضمن مجموعة التحديد، أو يُزيله إذا كان ضمنها بالفعل.';
$ec_lang['lpn_find_none']='لم يُطابق شيء.';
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
$ec_lang['lpn_find_op_top']='أعلى {n}';
$ec_lang['lpn_find_op_bottom']='أدنى {n}';
// EPANET's Map Finder calls this "Adjacent Links". Said plainly here: the pipes, pumps and valves
// that meet at the node you found.
$ec_lang['lpn_find_no_value']='أدخل ما تبحث عنه.';
// Task 540: the disconnected-node report. "Disconnected" is three different faults and each is
// said as a CONDITION on one property, so the report is the Find panel with a different condition
// rather than a second tool. Each op completes the sentence "Junction.Connection ___".
$ec_lang['lpn_find_prop_connection']='الاتصال';
$ec_lang['lpn_find_prop_demand_desc']='وصف فئة الطلب';
// **ALL FOUR ARE TOM'S OWN WORDS, 2026-08-26**, and so is the ORDER. His frame: *"I see two
// points, sources and this node. And I see either no connection (missing link) or no open
// connection."* Two points x two kinds of break, plus his original local question, is this menu.
// They NEST -- each row is the one above plus one more way to be cut off -- which is what a
// searcher wants: pick how wide to cast. Earlier wordings ("is cut off for any reason", "is
// behind closed links", "reaches no source") presented four mutually exclusive cases he did not
// recognise, and "is behind closed links" never said behind them RELATIVE TO WHAT. Do not restore.
$ec_lang['lpn_find_op_conn_unlinked']='لا روابط عند العقدة';
$ec_lang['lpn_find_op_conn_noopen']='لا روابط مفتوحة عند العقدة';
$ec_lang['lpn_find_op_conn_nolinksource']='لا مسار روابط إلى مصدر';
$ec_lang['lpn_find_op_conn_noopensource']='لا مسار مفتوح إلى مصدر';
// A result row prints the NARROWEST condition true of that node beside its id, because "no links"
// says more than "no open path to a source" and both are true of the same node. It prints the
// SAME four keys above with the first letter capitalized in code (findConnLabel()), not a second
// capitalized copy of each (Task 699, Tom 2026-09-30: "do the Find redesign").
// "None" is the good news a report is run for, so it is said out loud rather than left as a blank
// box.
$ec_lang['lpn_find_conn_none']='كل عقدة متصلة.';
$ec_lang['lpn_find_conn_no_fixed']='لا تملك هذه الشبكة خزاناً ولا صهريجاً، فلا يوجد مصدر يمكن الوصول إليه. يمكن البحث فقط عن لا روابط عند العقدة و لا روابط مفتوحة عند العقدة.';
// Task 540: the query written as one line, above the Find button -- and typed into. The controls
// write it and it writes the controls, so it teaches the shape of a search by being operated from
// either end.
$ec_lang['lpn_find_query_tip']='البحث المعطى كاستعلام نصي. تغيير الاستعلام يحدّث عناصر التحكم أعلاه.';
$ec_lang['lpn_find_query_label']='الاستعلام';
// Tom's own line, 2026-08-26, and "expandable" is his word: it says the grammar will grow.
$ec_lang['lpn_find_query_hint']='اجمع الشروط بواسطة و، أو، و ()';
// The two joining words. They are TRANSLATED, like every other word in the query line -- but the
// English spellings are accepted in every language as well, so a query pasted from a colleague or
// from our documentation still runs.
$ec_lang['lpn_find_q_and']='و';
$ec_lang['lpn_find_q_or']='أو';
// When the typed query says more than three pull-downs can say, the pull-downs LEAVE rather than
// stand there describing a search that is not the one about to run.
$ec_lang['lpn_find_q_aside']='لا يمكن لعناصر التحكم التعبير عن الاستعلام أدناه، لذا فهي مخفية.';
$ec_lang['lpn_find_q_restore']='استخدام عناصر التحكم بدلاً من ذلك';
$ec_lang['lpn_replace_q_bad']='تعذّر فهم هذا الاستعلام، فلا يمكن تغيير أي شيء. أصلحه أعلاه أولاً.';
// The parse errors. Each says what could not be understood and where, and NONE of them is followed
// by a search: a query that cannot be read searches nothing.
// {n} is a whole number; {w} is the word the reader typed; {list} is a comma-separated list of the
// words that would have worked.
$ec_lang['lpn_find_q_err_pos']='(عند الحرف {n})';
$ec_lang['lpn_find_q_err_empty']='الاستعلام فارغ، فلن يُبحث عن شيء.';
$ec_lang['lpn_find_q_err_scope']='لا يوجد شيء اسمه {w} للبحث فيه. جرّب أحد هذه: {list}';
$ec_lang['lpn_find_q_err_dot']='ضع نقطة بين ما تبحث عنه وخاصيته، مثل ملتقى.المعرّف';
$ec_lang['lpn_find_q_err_prop']='ليست خاصية من خصائص {scope}: {w}. جرّب أحد هذه: {list}';
$ec_lang['lpn_find_q_err_op']='ليس شرطاً لـ {prop}: {w}. جرّب أحد هذه: {list}';
$ec_lang['lpn_find_q_err_value']='يحتاج هذا الشرط إلى قيمة بعده: {op}';
$ec_lang['lpn_find_q_err_quote']='ضع علامتي اقتباس حول القيمة النصية: {w} ليست رقماً.';
$ec_lang['lpn_find_q_err_quote_end']='هذا النص المقتبس بلا علامة اقتباس ختامية.';
$ec_lang['lpn_find_q_err_close']='هذا القوس ( فُتح ولم يُغلق أبداً.';
$ec_lang['lpn_find_q_err_open']='هذا القوس ) لا يغلق شيئاً.';
$ec_lang['lpn_find_q_err_end']='لم يكن متوقَّعاً شيء بعد هذا. اربط بحثين بـ {and} أو {or}.';
// Replace (Task 389): the same search, plus a write. It sits inside the Find panel, so the heading
// says what the section does to the list above it rather than naming a second tool. "Assets" is the
// word this page already uses for its nodes and pipes.
$ec_lang['lpn_replace_title']='تغيير ما تم العثور عليه';
$ec_lang['lpn_replace_prop']='الخاصية المراد تغييرها';
$ec_lang['lpn_replace_value']='القيمة الجديدة';
$ec_lang['lpn_replace_source']='مصدر القيمة الجديدة';
$ec_lang['lpn_replace_asked']='المناسيب المطلوبة للعقد ({n}). تظهر النتائج عند استلامها.';
$ec_lang['lpn_replace_btn']='استبدال';
// The count IS the confirmation: a bulk write reaches assets spread over a map the user is not
// looking at, so it is shown, and answered, before anything is written. {n} is a whole number.
$ec_lang['lpn_replace_preview']='تغيير العناصر ({n})؟';
$ec_lang['lpn_replace_apply']='تغييرها';
$ec_lang['lpn_replace_done']='العناصر المتغيّرة: {n}. يمكن التراجع عن هذا بخطوة واحدة.';
$ec_lang['lpn_replace_none']='لن يتغيّر شيء.';
$ec_lang['lpn_replace_no_value']='أدخل القيمة الجديدة.';
$ec_lang['lpn_replace_scope']='اختر نوعاً واحداً من العناصر أعلاه. لا يغيّر الاستبدال إلا قيم ذلك النوع.';
// ---- the profile view (ROADMAP Task 409) ------------------------------------------------------
// A drawing of the ground and the hydraulic grade line along one chosen route through the network.
// {u} is a unit name, {n} a count and {len} a length; they are substituted, not concatenated, so a
// language that puts the unit somewhere else can.
$ec_lang['lpn_profile_menu']='المقطع الطولي';
$ec_lang['lpn_graphs_menu']='الرسوم البيانية';
// **THE SYNONYMS ARE IN dev/plain-sentences.md, THE CHANNEL MEANT FOR THEM.** They
// shipped as `lpn_profile_tip_syn` / `lpn_profile_title_syn` -- ordinary $ec_lang keys with no call
// site, which nothing rendered and which a sprint would have translated into 26 languages for
// nobody to read. Sprint 459's Wave 0 found them; Tom ruled the move on 2026-08-24 ("these _syns
// are really needed. Are they simply keyed wrong? I guess 1. My mistake."), which is the written
// permission a plain sentence requires. Same text, correct channel.
$ec_lang['lpn_profile_title']='المقطع الطولي على طول مسار';
// Task 433 -- the path chooser. The gesture is Google Directions': click the start node, move over
// the map to see the path, click to add a stop, double-click to finish.
$ec_lang['lpn_profile_draw_start']='حدّد العقدة التي يبدأ منها المسار.';
$ec_lang['lpn_profile_draw_more']='حرّك المؤشر فوق الخريطة لرؤية المسار. حدّد عقدة لإضافتها. انقر نقراً مزدوجاً للإنهاء. يلغي Esc العملية.';
$ec_lang['lpn_profile_draw_blocked']='لا يوجد مسار من {a} إلى {b}. حدّد عقدة أخرى.';
$ec_lang['lpn_profile_tap_start']='حدّد العقدة التي يبدأ منها المسار.';
$ec_lang['lpn_profile_tap_more']='حدّد عقدة لرؤية المسار. اضغط مطوّلاً لإضافتها. اضغط ضغطاً مزدوجاً للإنهاء. اضغط المقطع الطولي مرة أخرى للإلغاء.';
$ec_lang['lpn_profile_say_idle']='اضغط المقطع الطولي مرة أخرى لتحديد مسار جديد على الخريطة.';
$ec_lang['lpn_profile_none']='لا يوجد مسار بعد. اضغط المقطع الطولي مرة أخرى لتحديد مسار على الخريطة.';
$ec_lang['lpn_profile_choose']='حدّد عقدة بداية وعقدة نهاية.';
$ec_lang['lpn_profile_no_path']='هاتان العقدتان غير متصلتين بأي مسار.';
$ec_lang['lpn_profile_no_solve']='لا نتائج بعد، لذا يُرسم خط الأرض فقط.';
$ec_lang['lpn_profile_summary']='العقد: {n}، الطول: {len} {u}';
$ec_lang['lpn_profile_axis_station']='المسافة على طول المسار ({u})';
$ec_lang['lpn_profile_axis_elev']='المنسوب والعلو ({u})';
$ec_lang['lpn_profile_ground']='سطح الأرض';
$ec_lang['lpn_profile_hgl']='خط المتدرج الهيدروليكي';
// ---- Task 509: the two operations the control column took with it ----------------------------
// Task 506 removed the From/To pull-downs and the waypoint chips, and with them the only way to
// change ONE end of a path or take ONE node off it. They come back in an overlay box over the map,
// reached by this button, so the panel stays one line and the map keeps its full width. The four
// keys above (`_from`, `_to`, `_through`, `_clear`) are the box's own labels again.
$ec_lang['lpn_profile_edit']='تحرير';
$ec_lang['lpn_profile_edit_tip']='غيّر أحد طرفي المسار، أو أزل عقدة منه، دون رسم المسار كاملاً من جديد.';
// **A POINTER/TOUCH PAIR, and the suffix is the VERB each one uses.** `_click` was `_say` until
// Tom read it (2026-08-27: *"What is '_say' supposed to mean? Don't you mean '_click'?"*). He is
// right: its twin is `_tap`, so the only thing the two names can honestly differ by is the word
// inside them, and `_say` named nothing at all.
$ec_lang['lpn_profile_edit_click']='اسحب أي نقطة على المسار لتحريكها. حدّد نقطة أضفتها لإزالتها.';
$ec_lang['lpn_profile_edit_tap']='اسحب أي نقطة على المسار لتحريكها. حدّد نقطة أضفتها لإزالتها.';
$ec_lang['lpn_profile_edit_nowhere']='يجب أن تكون أي نقطة على المسار عقدة. المسار لم يتغيّر.';
// ---- Task 510: paths kept in the project, by name ---------------------------------------------
// A client report carries the same three or four profiles every time, so a path is worth keeping.
// {n} is a count, {name} a name the user typed and {ids} a list of node names; all substituted.
$ec_lang['lpn_profile_saved']='المسارات المحفوظة';
$ec_lang['lpn_profile_new']='مسار محفوظ جديد…';
$ec_lang['lpn_profile_new_name']='مسار {n}';
$ec_lang['lpn_profile_rename']='إعادة تسمية المسار…';
$ec_lang['lpn_profile_delete']='حذف المسار';
$ec_lang['lpn_profile_open']='فتح ملف المقطع الطولي من EPANET…';
$ec_lang['lpn_profile_file_done']='قُرئ المقطع الطولي من الملف: عُثر على {used} من {total} عقدة في هذه الشبكة.';
$ec_lang['lpn_profile_file_missing']='مسمّاة في الملف لكنها غير موجودة في هذه الشبكة: {ids}.';
$ec_lang['lpn_profile_file_short']='يسمّي الملف أقل من عقدتين في هذه الشبكة، فلا مقطع طولي ليُرسم.';
$ec_lang['lpn_profile_prompt_name']='اسم هذا المسار';
$ec_lang['lpn_profile_delete_confirm']='هل تريد حذف المسار المحفوظ {name}؟ لا يتغيّر الرسم نفسه.';
$ec_lang['lpn_profile_none_saved']='لا مسارات محفوظة بعد';
$ec_lang['lpn_profile_missing']='يستخدم المسار المحفوظ {name} عُقداً غير موجودة في هذا المشروع: {ids}';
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
$ec_lang['lpn_ts_menu']='السلاسل الزمنية';
$ec_lang['lpn_ts_tip']='ارسم رسماً بيانياً للنتائج لعنصر واحد أو أكثر على امتداد محاكاة ممتدة الفترة.';
$ec_lang['lpn_ts_title']='القيم مقابل الزمن';
$ec_lang['lpn_ts_group_nodes']='العُقَد';
$ec_lang['lpn_ts_group_links']='الروابط';
$ec_lang['lpn_pgraph_none']='لا نتائج لهذا العنصر في التشغيل الحالي.';
// The Properties graph's own selector entry for a source share (Tom, 2026-09-30: "In selector, use
// 'Source share from {trace node}'"). Distinct from the shared lpn_result_source_share, which still
// labels the bare quantity everywhere else -- the Tables column, Find's property list, the Labels
// popover and the colour legend -- where naming the trace node in every heading would be clutter.
$ec_lang['lpn_pgraph_source_share_from']='حصة المصدر من {node}';
$ec_lang['lpn_result_pump_head_tip']='العلو الذي تضيفه المضخة من السحب إلى التفريغ، ويُعرض رقماً موجباً. يحمله الحلّال وملفات EPANET فقداناً سالباً للضغط.';
// The Full report puts every node and link in one table, where a node's Head column already sits, so a
// pump's column there says whose head it is. Elsewhere the pump's own row or tab says so, and lpn_result_pump_head is enough.
$ec_lang['lpn_report_pump_head']='علو المضخة';
$ec_lang['lpn_ts_add']='إضافة المحدَّد';
// Said out loud rather than ignored: a button that does nothing cannot be told from a broken one.
$ec_lang['lpn_ts_add_none']='لم يُعثر على شيء للإضافة.';
$ec_lang['lpn_ts_clear']='إزالة الكل';
$ec_lang['lpn_ts_chip_tip']='إزالة {id} من الرسم';
$ec_lang['lpn_ts_none']='لا شيء لرسمه بعد. حدّد عناصر على الخريطة وانقر إضافة المحدَّد.';
// The run belongs to EPANET alone, so this is also what a page whose engine is unreachable lands
// on; the status bar says why in that case, and lpn_time_no_period covers the project that has set
// no run time at all.
$ec_lang['lpn_ts_no_frames']='لا توجد نتائج ممتدة الفترة بعد. اضغط احسب لتشغيل المحاكاة.';
$ec_lang['lpn_ts_summary']='العناصر: {n}، أوقات التقرير: {steps}';
$ec_lang['lpn_ts_axis_time']='الزمن المنقضي';
// EPANET's Frequency Plot (Task 600): one value over every junction or every pipe, at the time the
// map shows, against the percent of them less than it. "Percent less than" is EPANET's own axis
// title. {n} and {total} are counts, {time} an elapsed time; all substituted, never concatenated.
// The Junctions/Pipes choice reuses lpn_pane_tab_junctions and lpn_pane_tab_pipes.
$ec_lang['lpn_freq_menu']='التكرار';
$ec_lang['lpn_freq_tip']='التوزيع التكراري لخاصية';
$ec_lang['lpn_freq_title']='توزيع القيم';
$ec_lang['lpn_freq_none']='لا توجد نتائج لهذه القيمة بعد، فلا شيء لرسمه.';
$ec_lang['lpn_freq_summary']='المرسوم: {n} من {total}';
$ec_lang['lpn_freq_summary_time']='المرسوم: {n} من {total}، عند {time}';
$ec_lang['lpn_freq_axis_percent']='النسبة المئوية الأقل من';
// EPANET's Contour Plot (Task 600), drawn as a layer under the map rather than in a window of its
// own, from the pipes outward. {n} and {p} are counts, {k} and {i} numbers, {u} a unit symbol, {m} a
// distance in metres; all substituted. lpn_contour_buffer_unit follows the Buffer number box.
// lpn_contour_consent_1..4 are the terrain question's four paragraphs, reworded for what the contour
// plot sends: tile numbers for the network's area, not each node's latitude and longitude.
$ec_lang['lpn_contour_menu']='الكنتور';
$ec_lang['lpn_contour_tip']='عرض مخطط كنتور على الخريطة: تمتد ألوان العُقَد على طول الأنابيب وإلى جانبها، مع خطوط كنتور مُعنوَنة. يفتح مربعاً لضبطه أو إيقافه.';
$ec_lang['lpn_contour_plot']='مخطط الكنتور';
$ec_lang['lpn_contour_show']='إظهار المخطط';
$ec_lang['lpn_contour_fill']='التعبئة';
$ec_lang['lpn_contour_fill_tip']='«متدرج» يمزج الألوان من فئة إلى التي تليها. «نطاقات» يلوّن كل فئة من مفتاح الألوان بلون موحّد.';
$ec_lang['lpn_contour_fill_smooth']='متدرج';
$ec_lang['lpn_contour_fill_bands']='نطاقات';
$ec_lang['lpn_contour_opacity']='عتامة التعبئة';
$ec_lang['lpn_contour_lines']='إظهار خطوط الكنتور';
$ec_lang['lpn_contour_interval']='الفاصل';
$ec_lang['lpn_contour_buffer']='النطاق المحيط (× وسيط طول الأنبوب)';
$ec_lang['lpn_contour_buffer_unit']='× وسيط طول الأنبوب';
$ec_lang['lpn_contour_buffer_tip']='المسافة التي يمتد إليها اللون من كل أنبوب، كمضاعف لوسيط طول الأنبوب. ويتلاشى في الجزء الخارجي منها.';
$ec_lang['lpn_contour_few']='عدد العُقَد أقل من أن يُرسم له كنتور.';
$ec_lang['lpn_contour_support']='مخطط الكنتور: {n} عقدة، مستكمَلة على طول {p} أنبوب وحتى {k} مرة من وسيط طول الأنبوب إلى جانبها. لا لون عبر المضخات أو الصمامات أو الروابط المغلقة.';
$ec_lang['lpn_contour_support_lines']='خطوط الكنتور كل {i} {u}.';
$ec_lang['lpn_contour_too_many']='خطوط الكنتور كثيرة جداً عند هذا الفاصل؛ وسّعه لرسمها.';
$ec_lang['lpn_contour_dem']='الأرض بين العُقَد من Mapbox DEM';
$ec_lang['lpn_contour_dem_tip']='بين العُقَد يصبح الضغط هو العلو المستكمَل مطروحاً منه ارتفاع الأرض من Mapbox DEM، فقد ينخفض عن أدنى ضغط في العُقَد عند تلة لا توجد عليها عقدة من الشبكة. عامل الأرض كخريطة كنتور، لا كمسح ميداني.';
$ec_lang['lpn_contour_support_dem']='بين العُقَد، الضغط هو العلو المستكمَل مطروحاً منه منسوب الأرض من Mapbox DEM، مأخوذاً كل {m} م تقريباً.';
$ec_lang['lpn_contour_dem_failed']='تعذّرت قراءة الأرض من Mapbox DEM، فاستُكمل الضغط بين العُقَد وحدها.';
$ec_lang['lpn_contour_consent_1']='رسم الضغط فوق الأرض يرسل المنطقة التي تغطيها شبكتك، على هيئة أرقام بلاطات خريطة Mapbox، إلى api.mapbox.com لقراءة ارتفاع الأرض هناك.';
$ec_lang['lpn_contour_consent_2']='هذا سؤال مختلف عن صور الخريطة خلف مشروعك. الصور تقول فقط أين تنظر. أما هذه البلاطات فتقول أين شبكتك. ستتلقى Mapbox أرقام البلاطات هذه وعنوان IP الخاص بك. لا نرسل شيئاً غير ذلك: لا اسماً ولا أنابيب ولا مشروعاً. لا نحتفظ بأي سجل بذلك، ولا يُخزَّن على هذا الجهاز شيء سوى إجابتك عن هذا السؤال.';
$ec_lang['lpn_contour_consent_3']='هل نرسل أرقام بلاطات منطقة شبكتك إلى Mapbox؟';
$ec_lang['lpn_contour_consent_4']='إذا أجبت بلا، يواصل كل ما عداه في هذه الصفحة العمل تماماً كما هو الآن، ويُرسم مخطط الكنتور بين العُقَد وحدها. نتذكر الإجابة بنعم حتى لا نسأل مرة أخرى. أما الإجابة بلا فلا تُخزَّن إطلاقاً.';
// EPANET's System Flow plot (Task 600). "System flow" is its Graph Selection name, "System flow
// balance" its window title, "Produced" and "Consumed" its series. The definition is its own code
// (Fgraph.pas GetSysFlow): junction and reservoir demands only, split by sign; tanks in neither.
// The axis reuses lpn_result_flow and lpn_ts_axis_time.
$ec_lang['lpn_sysflow_menu']='توازن التدفق';
$ec_lang['lpn_sysflow_tip']='يرسم إجمالي التدفق المُنتَج وإجمالي التدفق المستهلَك مقابل الزمن، عبر المحاكاة ممتدة الفترة. الصهاريج ليست في أي من الإجماليين، فحيث ينفصل الخطان تكون الصهاريج تمتلئ أو تفرغ.';
$ec_lang['lpn_sysflow_title']='توازن التدفق';
$ec_lang['lpn_sysflow_produced']='المُنتَج';
$ec_lang['lpn_sysflow_produced_tip']='إجمالي التدفق الداخل إلى الشبكة من الخزانات الأرضية ومن الطلبات السالبة.';
$ec_lang['lpn_sysflow_consumed']='المستهلَك';
$ec_lang['lpn_sysflow_consumed_tip']='إجمالي كل طلب موجب: الماء المسحوب من الشبكة عند الملتقيات، وأي تدفق داخل إلى خزان أرضي.';
$ec_lang['lpn_view_units']='الوحدات';
// Offered only when more than one file has unsaved changes, which is the only time it beats Save.
$ec_lang['lpn_file_saveall']='حفظ الكل';
// {n} is a whole number. Assigned at creation as a real, renameable name -- and it is the LOWEST
// number not currently in use, so closing Project 2 makes the next new project Project 2 again. A
// counter that only ever went up would reach "Project 47" in an afternoon and read as a fault.
$ec_lang['lpn_project_numbered']='مشروع{n}';
$ec_lang['lpn_project_copy_suffix']='(نسخة)';
$ec_lang['lpn_project_rename']='إعادة تسمية';
// The File menu. "New" is the same act as the + tab, deliberately: one function, two doors.
$ec_lang['lpn_file_new']='مشروع جديد…';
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
$ec_lang['lpn_new_coordsys']='نظام الإحداثيات';
$ec_lang['lpn_new_coordsys_tip']='اختر نظام إحداثيات شبكتك. الطريقة الوحيدة لتغيير هذا الاختيار هي "ملف، تحويل باسم…" إلى مشروع جديد، وهذا التحويل تقريبي.';
// **DELETED 2026-09-25: lpn_new_coordsys_geo / lpn_new_coordsys_geo_tip.** Don't expose the word
// "projection" (dev/session-handoff.md RULINGS); once reworded, both were the identical string
// lpn_convas_epsg / lpn_convas_epsg_tip already carries, so the radio reuses those keys rather than
// keeping a second copy that could drift from Convert as's own wording of the same thing.
$ec_lang['lpn_new_coordsys_local']='محلي أو تخطيطي أو مخصص';
$ec_lang['lpn_new_coordsys_local_tip']='غير مُسند جغرافياً. أرفق صورة خلفية خاصة بك أو لا شيء.';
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
$ec_lang['lpn_crs_view']='التصفية حسب منظور الخريطة';
$ec_lang['lpn_crs_view_tip']='لا يعرض إلا أنظمة الإحداثيات التي تغطي المكان الذي تعرضه الخريطة. ألغِ التحديد لقراءة القائمة كاملة.';
$ec_lang['lpn_crs_place']='البحث باسم المكان';
$ec_lang['lpn_crs_place_tip']='تُرسَل عمليات البحث إلى خدمة أسماء الأماكن في OpenStreetMap، ويُطلب الإذن في المرة الأولى. يبدأ المشروع الجغرافي الجديد أيضاً عند المكان الموجود هنا.';
$ec_lang['lpn_crs_search']='بحث';
$ec_lang['lpn_crs_name']='تصفية باسم نظام الإحداثيات';
$ec_lang['lpn_crs_name_tip']='نص يصفّي القائمة: لا تُعرض إلا أنظمة الإحداثيات التي يحتوي اسمها أو رمز EPSG الخاص بها عليه.';
$ec_lang['lpn_crs_list_tip']='أنظمة الإحداثيات التي تجتاز عوامل التصفية أعلاه. اختر واحداً، ثم اضغط تحديد.';
// Said rather than left blank: a filter that is on and filtering nothing looks broken.
$ec_lang['lpn_crs_noview']='لم يُبحث عن أي مكان بعد، لذا تُعرض القائمة كاملة. ابحث عن مكان أعلاه أو قرّب الخريطة لتضييقها.';
$ec_lang['lpn_crs_count']='{n} من {total} نظام إحداثيات مدرج.';
// The same count when the list is filtered by the whole network's extent (File, Convert as, Tom
// 2026-09-26: "should automatically filter EPSG CRSes for the displayed area or network extents"),
// so the reader knows why the list is short. The Filter by map view box above still shows them all.
$ec_lang['lpn_crs_count_network']='{n} من {total} نظام إحداثيات يغطي هذه الشبكة.';
// Shown beside a coordinate system in the chooser, and beside the chosen one in the New project box,
// when this page has no transform for it. Short on purpose: it sits at the end of a register name
// that can already run to 50 characters.
$ec_lang['lpn_crs_unplaceable_mark']='(بلا خريطة)';
// Shown beside WGS 84 (EPSG:4326) in the chooser only (Task 775), never on the status strip.
$ec_lang['lpn_crs_suggested_mark']='(مقترح)';
// The same fact in a sentence: when such a project is created, and when Go to or place name search
// is used on one. File, Convert as says it in its own words (lpn_convas_no_transform).
$ec_lang['lpn_crs_unplaceable']='{crs} من بين الأنظمة القليلة المدرَجة التي لا تملك معلومات إسقاط قابلة للاستخدام. هذا يعني أن خريطة العالم، والبحث باسم المكان، ومناسيب DEM لا تعمل. إحداثياتك غير متأثرة.';
// What the status strip says when a project has no projection at all. The local grid is a plane the
// user declared the meaning of, and it sits nowhere on the Earth.
// **AND WHAT IT SAYS WHEN THE WORLD MAP IS ATTACHED BUT NAMES NO COORDINATE SYSTEM** (Tom,
// 2026-09-17). The custom georeference wizard defines a coordinate system of its own -- an anchor
// point, a scale and a turn -- and no register has a name or a number for it, so the strip says
// that it has one and that it is nobody's. Lower case: it is not a proper name.
$ec_lang['lpn_crs_unnamed']='بلا اسم';
$ec_lang['lpn_crs_none']='غير مُسند جغرافياً';
// **THE ONE PLACE THIS PAGE NAMES A lat/lon PROJECT'S COORDINATE SYSTEM** (R-218/2026-09-25: Tom
// asked for WGS 84 (EPSG:4326) as an ordinary catalogue entry, so this now reads that entry
// (`crsDisplayName()` in js/looped-network.js) instead of carrying its own wording -- the register's
// own name for 4326 already says what R-218 needed said, and a second string that could drift from
// the catalogue's is one this page no longer needs.
// Edited by TGH 2026-09-07
// Task 584: the page-wide rule stated where it is decided. A new project gets the hard-coded
// defaults; a preference is a template FILE rather than an invisible saved setting.
// Edited by TGH 2026-09-07
$ec_lang['lpn_new_units_tip']='تُخزَّن الوحدات والإعدادات الأخرى مع كل مشروع، لذا ينطبق هذا الاختيار على هذا المشروع فقط ولا يُحفظ كإعداد للمتصفح. لإعادة استخدام التفضيلات، احفظ مشروعاً فارغاً كقالب وابدأ كل مشروع جديد منه.';
// A worked example rather than an instruction, in the placeholder where an instruction would be
// read as the answer. Petaluma is the example js/lpn-search.js already uses.
$ec_lang['lpn_new_place_hint']='بترالوما، كاليفورنيا';
// The button that does the thing. "Create", not "OK": a dialog's OK says nothing about what is
// about to happen, and this one makes a project.
$ec_lang['lpn_new_create']='إنشاء';
$ec_lang['lpn_file_open']='فتح…';
$ec_lang['lpn_file_save']='حفظ';
$ec_lang['lpn_file_saveas']='حفظ باسم…';
$ec_lang['lpn_file_revert']='استرجاع';
// Recent files (Task 258). "Files", not "projects": a project you closed was discarded, but the file
// it was saved to is still on the disk, and that is what this list reopens.
$ec_lang['lpn_file_recent']='الملفات الأخيرة';
// Edited by TGH 2026-09-07
$ec_lang['lpn_recent_denied']='لم يُمنح الإذن لفتح ذلك الملف، لذا لم يُفتح.';
$ec_lang['lpn_recent_gone']='تعذّر فتح {file}. ربما نُقل أو أُعيدت تسميته أو حُذف، لذا أُزيل من القائمة الأخيرة.';
// The tab strip. These are titles on small controls, so each has to stand alone with no sentence
// around it.
$ec_lang['lpn_tab_new']='مشروع جديد';
$ec_lang['lpn_tab_all']='كل المشاريع';
$ec_lang['lpn_tab_menu']='قائمة المشروع';
$ec_lang['lpn_tab_duplicate']='نسخ';
$ec_lang['lpn_tab_move_left']='نقل إلى اليسار';
$ec_lang['lpn_tab_move_right']='نقل إلى اليمين';
$ec_lang['lpn_tab_unsaved']='غير محفوظ في ملف';
$ec_lang['lpn_import_bad_file']='تعذّرت قراءة ذلك الملف كمشروع محفوظ من هذه الصفحة.';
$ec_lang['lpn_import_no_room']='لا توجد مساحة تخزين كافية في المتصفح لإضافة هذا المشروع. احذف مشروعاً لم تعد بحاجة إليه وحاول مرة أخرى.';
// ---- EPANET .inp import (ROADMAP Task 196) ----
// The import REPORTS every difference between the file and what this page can hold, so each
// lpn_inp_drop_* key is one whole sentence naming one thing that changed and why. They are joined
// to a list of asset IDs at render time and to nothing else -- no key here is a fragment of
// another sentence, and none may become one.
// {file} is a file name; {nodes}, {links} and {units} are numbers and a unit name. Word order is
// the translator's to choose.
$ec_lang['lpn_dialog_ok']='موافق';
// **TASK 718** (Tom, 2026-09-25: *"We have three import items. It's probably time for an Import
// sub-menu."*). The three rows -- surveyed points, an EPANET file, and libraries -- now open as a
// fly-out off one row, the same submenu idiom Help > Toolbar already uses. Each row keeps its
// own existing key and tip; only this one row is new.
$ec_lang['lpn_file_import_menu']='استيراد…';
$ec_lang['lpn_file_import_inp']='ملف EPANET…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_import_inp_tip']='أنشئ مشروعاً جديداً من ملف EPANET، أو حدّث المشروع المفتوح من الملف. الملف إما بصيغة التصدير .inp (المفضَّلة) أو بصيغة .net الأصلية (الملاذ الأخير). ولفتح نموذج EPANET-MSX أيضاً، اختر ملف .msx الخاص به في الوقت نفسه.';
// The other direction (Task 281). A DOWNLOAD, so the word is Export rather than Save: this page
// keeps no handle on an `.inp` and never writes back to one.
// File > Export is a submenu (Tom, 2026-10-06), so its rows drop the verb the heading carries. The
// two keys above are what the rows were called before it.
$ec_lang['lpn_file_export_menu']='تصدير…';
$ec_lang['lpn_file_export_item_inp']='ملف EPANET…';
$ec_lang['lpn_file_export_item_geojson']='ملف GeoJSON…';
$ec_lang['lpn_file_export_item_ods']='ملف ODS…';
$ec_lang['lpn_file_export_item_xlsx']='ملف XLSX…';
$ec_lang['lpn_file_export_item_csv']='ملف CSV…';
$ec_lang['lpn_file_export_tables_tip']='تنزيل الجداول كما تعرضها لوحة الجداول، في مصنف واحد بورقة لكل جدول (ولكل سيناريو تختاره)، مع ورقة لكل مكتبة فيها بنود: الأنماط والمنحنيات وأنواع الأنابيب والتجهيزات والضوابط والقواعد. تُدرج النتائج للسيناريو الذي حُسب آخر مرة فقط.';
$ec_lang['lpn_file_export_csv_tip']='تنزيل جدول كما تعرضه لوحة الجداول. يأتي جدول واحد في ملف CSV واحد بلا مكتبات. وتأتي عدة جداول أو سيناريوهات في ملف مضغوط واحد من ملفات CSV، مع ملف لكل مكتبة فيها بنود. تُدرج النتائج للسيناريو الذي حُسب آخر مرة فقط.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_export_inp_tip']='نزّل هذه الشبكة ملف EPANET بصيغة .inp (في ملف مضغوط zip مع صورتها إن وُجدت). يُسرد لاحقاً كل ما لا تستطيع صيغة .inp حمله.';
$ec_lang['lpn_status_inp_exported']='تم تصدير {file}.';
$ec_lang['lpn_status_inp_exported_picture']='جرى تصدير {zip}، ويحتوي على ملف EPANET {file} وصورته الخلفية {picture} وملف الإسناد الجغرافي {world}. استخرج الملفات الثلاثة إلى مجلد واحد، ثم افتح ملف .inp هناك في EPANET؛ فتأتي الصورة معه.';
$ec_lang['lpn_status_inp_exported_no_picture']='جرى تصدير {file}. تعذّر حفظ الصورة الخلفية، لذا لا يذكر ملف .inp أي صورة؛ وفي EPANET، أضفها عبر View > Backdrop > Load.';
// {n} is a whole number. Said plainly rather than hidden: a file that quietly loses a pump curve is
// the failure this whole feature exists to prevent.
$ec_lang['lpn_inp_export_flat_customers_inactive']='{n} من هؤلاء المشتركين مُسنَدون إلى ملتقى غير فعّال في هذا السيناريو، فلا يرد طلبهم في الملف.';
$ec_lang['lpn_inp_export_flat_inactive_controls']='هذه الضوابط والقواعد تشير إلى عنصر غير فعّال في هذا السيناريو، فهي غير واردة في الملف: {ids}';
$ec_lang['lpn_inp_export_differences']='{n} أشياء لا تستطيع صيغة .inp تخزينها.';
$ec_lang['lpn_inp_export_difference_one']='شيء واحد لا تستطيع صيغة .inp حمله.';
$ec_lang['lpn_inp_export_refused']='لا يمكن كتابة هذا المشروع كملف EPANET: {detail}';
// Task 772: File > Export DXF file. The model's data for AutoCAD and other CAD programs.
$ec_lang['lpn_file_export_item_dxf']='ملف DXF…';
$ec_lang['lpn_file_export_dxf_tip']='تنزيل هذه الشبكة لبرنامج AutoCAD وبرامج CAD الأخرى. تُكتب العقد كتل رموز؛ وتُكتب الأنابيب والمضخات والصمامات خطوطاً متعددة؛ ويحمل كل عنصر معرّفه وقيم خصائصه، بوحدات المشروع، سماتٍ للكتلة.';
$ec_lang['lpn_dxf_export_no_utm']='لم يُكتب ملف DXF: تقع هذه الشبكة خارج خطوط العرض التي يغطيها UTM (من 80° جنوباً إلى 84° شمالاً)، والرسم يحتاج إلى شبكة مستوية يُرسم عليها.';
$ec_lang['lpn_dxf_export_refused']='لم يُكتب ملف DXF: لم يُحمَّل تحويل الإحداثيات اللازم له. تحقق من الاتصال وحاول مرة أخرى.';
$ec_lang['lpn_dxf_export_failed']='لم يُكتب ملف DXF: أوقفه خطأ في هذه الصفحة ({error}).';
// The read-me written into the file as a block of attributes, on a layer that does not plot; the
// file writes it in capital letters. Each says what
// the coordinates are and claims no coordinate system the file does not have. {unit} is a length
// unit as written in English (ft, m), not translated; {crs} is a coordinate system name with its EPSG code.
$ec_lang['lpn_dxf_note_grid']='الإحداثيات: X وY لهذا المشروع، بوحدة {unit}. لم يُحدَّد نظام إحداثيات.';
$ec_lang['lpn_dxf_note_crs']='الإحداثيات: {crs}، كما يذكرها هذا المشروع تماماً.';
$ec_lang['lpn_dxf_note_geo']='الإحداثيات: {crs}، بالأمتار، لا خطوط العرض والطول. حُوِّلت خطوط العرض والطول في المشروع إلى تلك الشبكة.';
$ec_lang['lpn_dxf_exported_geo']='صُدِّر {file}. إحداثياته {crs}، بالأمتار، لا خطوط العرض والطول.';
// {prefix} is the layer-name prefix, C-WATR-MODL-; {example} is a whole layer name such as
// C-WATR-MODL-NODE-BASE.
$ec_lang['lpn_dxf_note_blocks']='تُسمّى الطبقات {prefix}، ثم رمز العنصر، ثم شرطة، ثم البديل، كما في {example}. كل عنصر كتلة تُدرج بمقياس 1 وبسمات ارتفاعها وحدة واحدة؛ غيّر مقياس الكتل لضبط ارتفاع النص. كل السمات ظاهرة؛ وتُرتَّب سمات العنصر الواحد في عمود بجوار رمزه.';
// {n} is a whole number; {max} is 2049. Each shortened value ends in three periods (...).
$ec_lang['lpn_dxf_note_shortened']='القيم الأطول مما يسمح به ملف DXF ({max} حرفاً): {n}. اختُصرت كل منها وتنتهي بثلاث نقاط.';
// {n} is a whole number; {tag} is an attribute tag in capitals, BASE_DEMAND in English.
$ec_lang['lpn_dxf_note_categories']='الملتقيات ذات أكثر من فئة طلب واحدة: {n}. تحمل سمتها {tag} مجموع الطلبات الأساسية لجميع الفئات.';
// GeoJSON export (Task 728). The command is worded like Export EPANET file. Positions in a GeoJSON
// file are always longitude and latitude (RFC 7946), so a project with no place on the Earth is
// refused and told how to get one, never written with an invented coordinate system.
$ec_lang['lpn_file_export_geojson_tip']='نزّل هذه الشبكة ملف GeoJSON لاستخدامه في QGIS وArcGIS Pro وبرامج نظم المعلومات الجغرافية الأخرى. الملتقيات والصهاريج والخزانات نقاط، والأنابيب والمضخات والصمامات خطوط تتبع رؤوسها. المواقع بخطوط العرض والطول. تُدرَج النتائج فقط عند حلّ الشبكة.';
// Workspace export and import (Tom, 2026-10-07). {file}, {n}, {r}, {u} and {version} are filled in by the page.
$ec_lang['lpn_file_export_item_workspace']='مساحة العمل…';
$ec_lang['lpn_file_export_workspace_tip']='تنزيل ملف صغير يحوي تخطيط هذه الصفحة: أين تقع اللوحات وأعمدة الجداول والمربعات، وأحجامها، وأيها مفتوح أو مثبّت أو مخفي، إضافة إلى خيارات العرض في هذه الصفحة، مثل أي فقاعات مساعدة وبطاقة التمرير تُعرض. لا تدخل فيه مشاريعك ولا إعدادات المشروع ولا ملفات تعريف الارتباط (اللغة والموافقة والوحدات). حمّله على شاشة أو متصفح آخر عبر ملف، استيراد، مساحة العمل.';
$ec_lang['lpn_file_import_workspace']='مساحة العمل…';
$ec_lang['lpn_file_import_workspace_tip']='تطبيق ملف مساحة عمل محفوظ عبر ملف، تصدير، مساحة العمل: تخطيط اللوحات وأعمدة الجداول والمربعات، وخيارات العرض في هذه الصفحة، مثل أي فقاعات مساعدة وبطاقة التمرير تُعرض. لا تتأثر مشاريعك ولا ملفات تعريف الارتباط.';
$ec_lang['lpn_workspace_exported']='حُفظت مساحة العمل في {file}: {n} إعداداً.';
$ec_lang['lpn_workspace_imported']='طُبّقت مساحة العمل من {file}. الإعدادات المطبّقة: {n}. أُعيدت إلى قيمها الافتراضية: {r}.';
$ec_lang['lpn_workspace_ignored']='مدخلات متجاهلة لأنها غير معروفة: {u}.';
$ec_lang['lpn_workspace_refused_unreadable']='تعذّرت قراءة هذا الملف كمساحة عمل، فلم يتغيّر شيء.';
$ec_lang['lpn_workspace_refused_format']='هذا ليس ملف مساحة عمل محفوظاً من هذه الصفحة، فلم يتغيّر شيء.';
$ec_lang['lpn_workspace_refused_newer']='حُفظ ملف مساحة العمل هذا بنسخة أحدث من هذه الصفحة (الصيغة {version})، فلم يتغيّر شيء.';
$ec_lang['lpn_workspace_confirm']='استبدال تخطيط مساحة العمل في هذا المتصفح بالتخطيط الموجود في الملف؟';
$ec_lang['lpn_workspace_refused_storage']='مساحة تخزين المتصفح ممتلئة أو غير متاحة، فلم تُطبَّق مساحة العمل.';
$ec_lang['lpn_geojson_refused_local']='يحتوي ملف GeoJSON على خطوط العرض والطول فقط، وهذا المشروع مرسوم على شبكة محلية بلا موقع على الأرض. أسنده جغرافياً أولاً عبر الخريطة، خريطة العالم، إرفاق، ثم صدّر مرة أخرى.';
$ec_lang['lpn_geojson_refused_range']='هذه المواقع ليست خطوط عرض وطول صالحة: {detail}';
$ec_lang['lpn_geojson_refused_crs']='نظام الإحداثيات لهذا المشروع ({detail}) غير معروف لهذه الصفحة، فلا يمكن تحويل مواقعه إلى خطوط عرض وطول. استخدم تحويل باسم… لنسخ المشروع إلى نظام تعرفه هذه الصفحة، ثم صدّر مرة أخرى.';
$ec_lang['lpn_geojson_refused_empty']='لا شيء للتصدير بعد. ارسم شبكة أو افتح واحدة أولاً.';
$ec_lang['lpn_geojson_results_in']='النتائج المعروضة على الشاشة مُدرَجة.';
$ec_lang['lpn_geojson_results_out']='لا نتائج مُدرَجة، لأن الشبكة لم تُحلّ.';
$ec_lang['lpn_inp_bad_file']='تعذّرت قراءة ذلك الملف كملف شبكة EPANET.';
// EPANET has two file formats. This one is about the BINARY .net that its Windows program saves;
// the way out named here always works, so keep the instruction in the message rather than leaving
// the reader to guess.
$ec_lang['lpn_net_bad_file']='يبدو هذا ملف .net من EPANET، لكن هذه الصفحة تعذّر عليها قراءته. افتحه في EPANET واستخدم أمر ملف، تصدير، شبكة هناك لحفظه كملف .inp، ثم استورد ذلك الملف.';
$ec_lang['lpn_inp_report_heading']='تم استيراد {file}';
$ec_lang['lpn_inp_report_counts']='{nodes} من الملتقيات والخزانات والصهاريج، و{links} من الأنابيب والمضخات والصمامات، بوحدات {units}.';
$ec_lang['lpn_inp_report_clean']='استُوردت كل البيانات في الملف. لم يُغفل شيء.';
$ec_lang['lpn_inp_report_label_anchor']='توضع التسميات النصية كما يضعها EPANET، من زاويتها العلوية اليسرى.';
// **R-219; Tom, 2026-09-24, answering R-190**: dropping the "These are already lat/lon" button in
// favor of typing 1 for Step 2's Ground distance field means both Import and Convert as have to say
// that door still exists. Shown for any file that lands as a plain XY drawing -- Feet, Meters, None
// or no [BACKDROP] line at all, never only "None" -- because none of those states a real coordinate
// system either. See showInpReport() in js/looped-network.js.
$ec_lang['lpn_inp_report_no_crs']='لا تحتوي ملفات EPANET على نظام إحداثيات، فلن يكون هذا الملف مُسنداً جغرافياً في البداية. لوضعه على خريطة العالم، استخدم الخريطة، خريطة العالم… ولتحويل إحداثياته، استخدم ملف، تحويل باسم…';
$ec_lang['lpn_inp_backdrop_attach']='إرفاق {file}…';
$ec_lang['lpn_inp_backdrop_attach_tip']='لا تستطيع صفحة ويب فتح ملف مرتبط تلقائياً. اختر ملف الخلفية لكي يوضع كما هو محدد.';
$ec_lang['lpn_inp_backdrop_attached']='جرى إرفاق {file}، ووُضع حيث يقول الملف إن مكانه.';
$ec_lang['lpn_inp_backdrop_attached_other']='جرى إرفاق {picked}، ووُضع حيث يقول الملف إن مكانه. يسمّي الملف {file}، وهو اسم مختلف.';
$ec_lang['lpn_inp_report_lead']='لا تستخدم هذه الصفحة كل ميزات EPANET، لكن لا يُطرح أي بيان في الملف. تعرض القائمة أدناه البيانات الموجودة في الملف التي جرى الاحتفاظ بها دون استخدامها، وأي تغييرات أُجريت أثناء الاستيراد:';
$ec_lang['lpn_inp_drop_headloss']='يذكر هذا الملف معادلة فقدان ضغط لا يقبلها EPANET، فأُبقيت أرقام خشونة الأنابيب كما كُتبت وقُرئت بمعادلة هيزن-وليامز.';
$ec_lang['lpn_inp_drop_tank_curve']='هذه الصهاريج ليست مستقيمة الجوانب: يعطي الملف شكلها منحنى حجم. يُحفظ المنحنى في مربع المكتبات، ولا يزال الصهريج يشير إليه، وتستخدمه المحاكاة ممتدة الفترة لحساب المنسوب أثناء امتلاء الصهريج وتفريغه. لا يتأثر التحليل ذو الفترة الواحدة، لأن سطح الماء عند المنسوب المذكور في الملف. يُحفظ القطر المذكور في الملف بجانب المنحنى ويُستخدم لرسم صهريج بلا منحنى وحلّه.';
// Three outcomes a valve in a file can meet, one string each (Task 248 phase 2). Only the last is
// a loss; the first two are reported because the reader deserves to know what became of a valve
// their file states, not because anything was thrown away.
$ec_lang['lpn_inp_drop_tcv']='استُوردت صمامات التخنيق هذه صمامات تخنيق، بالفاقد المذكور في الملف.';
$ec_lang['lpn_inp_drop_valve_active']='تتحكم هذه الصمامات في الضغط أو التدفق، وتتغير حالتها مع الظروف الهيدروليكية. استُوردت دون فقد أي بيانات، وتحلها هذه الصفحة.';
$ec_lang['lpn_inp_drop_valve']='توصف هذه الصمامات بمنحنى أو بهبوط ضغط ثابت، ولم تستطع هذه الصفحة الاحتفاظ بذلك عند استيرادها. استُوردت أنابيب مفتوحة، فتبقى الشبكة متصلة، لكن الضغط والتدفق غير مضبوطين عند تلك المواقع.';
$ec_lang['lpn_inp_drop_cv']='في EPANET، تسمح هذه الأنابيب بالتدفق في اتجاه واحد فقط (صمامات عدم رجوع). استُوردت أنابيب عادية، لذا قد يمر التدفق الآن في أي من الاتجاهين.';
$ec_lang['lpn_inp_drop_demands']='كان لهذه الملتقيات أكثر من طلب واحد. جُمعت الطلبات معاً في الطلب الواحد الذي تحمله هذه الصفحة.';
$ec_lang['lpn_inp_drop_patterns']='لم تقرأ هذه الصفحة أنماط الطلب، لأن وحدة المحاكاة ممتدة الفترة لم تُحمَّل. كل طلب هو القيمة المذكورة في الملف.';
$ec_lang['lpn_inp_drop_demand_pattern']='لهذه الملتقيات طلبات تتغير خلال التشغيل. استُوردت أنماطها كاملة، والطلب المعروض هو القيمة عند الوقت الذي تعرضه الساعة.';
$ec_lang['lpn_inp_drop_emitters']='لهذه الملتقيات معامل رشاش أو تسرّب. أُبقي عليه ويُحسب ضمن الحل، لكن لا يوجد بعد مكان في هذه الصفحة لعرضه أو تغييره.';
$ec_lang['lpn_inp_drop_curve_long']='كان لمنحنى هذه المضخة أكثر من ثلاث نقاط. أُبقي على أدنى نقطة وأوسطها وأعلاها، لأن هذه الصفحة توائم منحنى بثلاث نقاط على الأكثر.';
$ec_lang['lpn_inp_drop_curve_missing']='تشير هذه المضخة إلى منحنى غير موجود في الملف. استُوردت المضخة بلا منحنى، فلا تضيف أي علو.';
$ec_lang['lpn_inp_drop_head_pattern']='لهذه الخزانات علو يتغير خلال التشغيل. استُوردت أنماطها كاملة، ومنسوب الماء المعروض هو القيمة عند الوقت الذي تعرضه الساعة.';
$ec_lang['lpn_inp_drop_pump_speed']='تعمل هذه المضخات بسرعة غير السرعة التي قيس عندها منحناها، أو تتغير سرعتها خلال التشغيل. استُوردت السرعة ونمطها كاملين، والعلو المعروض هو القيمة عند الوقت الذي تعرضه الساعة.';
$ec_lang['lpn_inp_drop_setting']='لهذه الأنابيب والمضخات والصمامات ضبط لا تستطيع هذه الصفحة حمله. استُوردت مفتوحة.';
$ec_lang['lpn_inp_drop_rules']='يحتوي هذا الملف على ضوابط قائمة على قواعد. تقرأ هذه الصفحة هذه القواعد وتطبقها. عند تشغيل النموذج تُطبَّق القواعد، مع تحويل كل منسوب وضغط وتدفق فيها إلى الوحدات التي يعرضها هذا المشروع. افتح القواعد في المكتبات لعرض قاعدة أو تحريرها. تُحفظ القواعد كما هي مذكورة في الملف تماماً وتُكتب مرة أخرى إذا حفظت ملف EPANET.';
$ec_lang['lpn_inp_drop_eps']='يصف هذا الملف محاكاة ممتدة الفترة. لم تُحمَّل وحدة المحاكاة ممتدة الفترة في هذه الصفحة، فاستُوردت الشروط الابتدائية فقط.';
$ec_lang['lpn_inp_drop_quality']='يصف هذا الملف جودة المياه: التراكيز الابتدائية ومعدلات التفاعل في الأنابيب والصهاريج. تقرأ هذه الصفحة هذه القيم وتستخدمها. اختر مادة كيميائية في الإعدادات، الحساب، جودة المياه، ثم شغّل النموذج لحساب التراكيز في أنحاء الشبكة خلال التشغيل. تُحفظ السطور وتُكتب مرة أخرى إذا حفظت ملف EPANET.';
$ec_lang['lpn_inp_drop_sources_mixing']='يذكر هذا الملف أين تُحقن مادة كيميائية في الشبكة وكيف يختلط الماء في كل صهريج. يظهر كل مصدر على العقدة التي يُطبَّق عندها، ويعرض كل صهريج نموذج اختلاطه. يُستخدم كلاهما عند تشغيل الشبكة بمدة تشغيل كلية.';
$ec_lang['lpn_inp_drop_energy']='يتضمن ملف EPANET هذا بيانات نمذجة تكلفة الضخ. تقرأ هذه الصفحة تلك البيانات وتستخدمها. شغّل النموذج بمحرك EPANET، ثم افتح المياه، التقارير، طاقة المضخة لترى مدة تشغيل كل مضخة، والقدرة التي استمدتها، والطاقة التي استخدمتها، وما تكلفه ذلك. تُحفظ هذه السطور، وتُكتب مرة أخرى إذا حفظت ملف EPANET.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_tags']='يعيّن هذا الملف وسوماً لبعض الملتقيات أو الأنابيب أو العناصر الأخرى. استُوردت كل الوسوم وتظهر في خصائص عنصرها، حيث يمكن عرضها أو تحريرها.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_report']='يحتوي هذا الملف على إعدادات تنسيق تقرير EPANET. يتوفر تقرير الحلّال (التشغيل) في التقارير، الحلّال (التشغيل)، لكنه يستخدم تنسيق EPANET القياسي لا التنسيق الذي تحدده هذه الإعدادات. تُحفظ السطور وتُكتب مرة أخرى إذا حفظت ملف EPANET.';
$ec_lang['lpn_inp_drop_sections']='يحمل هذا الملف قسماً لا تقرأه هذه الصفحة إطلاقاً. لا يُستخدم شيء هنا منه. يُحفظ كاملاً، ويُكتب مرة أخرى إذا حفظت ملف EPANET.';
$ec_lang['lpn_inp_drop_comments']='لم تُستورد سطور التعليق هذه في أنماط هذا الملف، لأن هذه الصفحة لا تملك مكاناً لحفظها (مثلاً بين صفوف نمط واحد). استُوردت كل الأنماط كاملة.';
$ec_lang['lpn_inp_drop_file_options']='يشير هذا الملف إلى ملف مساعد: Map، الذي يحمل الإحداثيات، أو Hydraulics، الذي يحمل حسابات هيدروليكية سبق حسابها. لا تستطيع هذه الصفحة فتح أي منهما، فتُحفظ السطور كما هي وتُكتب مرة أخرى إذا حفظت ملف EPANET.';
$ec_lang['lpn_inp_drop_other_options']='يذكر هذا الملف خيارات لا تقرأها هذه الصفحة. لا يُستخدم شيء هنا منها. تُحفظ وتُكتب مرة أخرى إذا حفظت ملف EPANET.';
$ec_lang['lpn_inp_drop_net_options']='يذكر ملف EPANET ‎.net هذا إعدادات لا تملك هذه الصفحة عنصر تحكم لها، فتُعرض قيمها هنا بدلاً من نقلها. جاء كل شيء آخر. إذا احتجتها، افتح الملف في EPANET واستخدم File، Export، Network لحفظه كملف ‎.inp، ثم استورد ذلك الملف.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_net_emergency']='كان هذا ملف EPANET بصيغة ‎.net، وهي صيغة مشروع EPANET الأصلية. لا توجد مواصفات منشورة لهذه الصيغة؛ وتقرؤها هذه الصفحة باستخدام صيغة استُنتجت من ملفات أمثلة، لذا استخدمها فقط عندما لا يتوفر ملف ‎.inp. ملف ‎.inp هو الصيغة الموثقة التي تقرؤها البرامج الأخرى: في EPANET استخدم File، Export، Network لكتابة واحد، واستورد ذلك الملف بدلاً منه كلما أمكن.';
$ec_lang['lpn_inp_drop_backdrop']='يشير هذا الملف إلى صورة خلفية لكنه لا يحتوي على الصورة نفسها. أضفها بنفسك عبر ملف، صورة خلفية، إضافة صورة.';
$ec_lang['lpn_inp_drop_dangling']='تشير هذه الأنابيب إلى ملتقى غير موجود في الملف، لذا استُبعدت.';
$ec_lang['lpn_inp_drop_units']='وحدة التدفق المذكورة في هذا الملف ليست معروفة لدى هذه الصفحة، لذا قُرئ كل رقم على أنه بالغالون في الدقيقة. تحقق من كل رقم قبل استخدام النتائج.';
$ec_lang['lpn_inp_drop_anchor_missing']='كان هذا النص مرتبطاً بملتقى أو خزان أو صهريج غير موجود في الملف. استُورد نصاً حراً عند الموقع المذكور في الملف، وهو غير مرتبط بأي عنصر.';
$ec_lang['lpn_import_notes_heading']='قُرئ هذا المشروع من ملف EPANET. بعض ما يحمله ذلك الملف محفوظ لكنه غير مستخدَم في هذه الصفحة.';
// {name} is a project name; word order is the translator's to choose. Says where the user landed,
// the same way lpn_status_deleted_opened does -- an opened file becomes a NEW project here, and
// that is the part a user cannot see for themselves.
$ec_lang['lpn_status_imported']='فُتح {name} من ملف، وأُضيف إلى هذا المتصفح كمشروع جديد.';
// Live file link (Task 195 Phase 2). Only reachable where the browser has the File System Access
// API -- Chromium today, not Firefox or Safari -- so a translator will not find these on every
// browser they test in. That is expected, not a bug.
// {file} is a file name and {name} a project name; word order is the translator's to choose.
$ec_lang['lpn_file_type_desc']='ملف مشروع';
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
$ec_lang['lpn_file_upload_explain']='لا يستطيع هذا المتصفح الاتصال بملف، فإن فتح ملف هنا هو في الواقع رفع: يُنسخ المشروع إلى هذا المتصفح، والطريقة الوحيدة لحفظ عملك في الملف مرة أخرى هي الكتابة فوقه عبر ملف، حفظ باسم.';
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
$ec_lang['lpn_file_saveas_tip_download']='يحفظ باستخدام إعدادات التنزيل في المتصفح. لا يستطيع هذا المتصفح الاتصال بملف، لذا فإن حفظ معطّل ولا يتوفر إلا حفظ باسم. إذا فُعّل إعداد المتصفح “السؤال عن مكان حفظ كل ملف”، يمكن اختيار الملف الأصلي والكتابة فوقه.';
$ec_lang['lpn_status_uploaded']='تم رفع ملف المشروع. لا يمكن الحفاظ على اتصال به، فالطريقة الوحيدة للحفظ فيه مرة أخرى هي استخدام ملف، حفظ باسم.';
$ec_lang['lpn_status_downloaded']='تم تنزيل {file}. لا يستطيع هذا المتصفح الاتصال بملف، لذا يبقى هذا المشروع معلَّماً بأنه غير محفوظ في ملف.';
$ec_lang['lpn_status_file_opened']='تم فتح {file}.';
$ec_lang['lpn_status_already_open']='ذلك الملف مفتوح هنا بالفعل باسم {name}، لذا تم التحويل إليه بدلاً من فتح نسخة ثانية.';
$ec_lang['lpn_status_already_open_dirty']='ذلك الملف مفتوح هنا بالفعل باسم {name}، وفيه تغييرات لم تُحفظ. تم التحويل إليه بدلاً من فتح نسخة ثانية. استخدم ملف، استرجاع إذا أردت النسخة الموجودة على القرص بدلاً من ذلك.';
$ec_lang['lpn_status_saved']='تم حفظ {file}.';
$ec_lang['lpn_status_reverted']='أُعيد تحميل {file} من القرص.';
// Nothing is written to a file except when the user asks (Task 211). Autosave to the file is gone on
// purpose: a program that writes your file behind your back takes away your right to walk away from
// a session. So these three carry the whole close/discard/revert conversation.
// {name} is a project name and {file} a file name; word order is the translator\'s to choose.
$ec_lang['lpn_close_save_confirm']='هل تريد حفظ تغييراتك في {name} قبل إغلاقه؟';
// A browser project is in no file at all, so closing it really is the end of it. Said plainly rather
// than softened -- this is the one destructive act left on the page.
$ec_lang['lpn_close_browser_confirm']='يُحفظ {name} في هذا المتصفح فقط. إذا أغلقته دون حفظه في ملف، فسيضيع نهائياً.';
$ec_lang['lpn_close_discard']='إغلاق دون حفظ';
$ec_lang['lpn_cancel']='إلغاء';
$ec_lang['lpn_revert_confirm']='هل تريد تجاهل التغييرات التي أجريتها وإعادة تحميل {file} من القرص؟';
// A file project whose page has been reloaded. Browsers do not stay connected to a file across a
// page load, so the link is gone even though we still know the name. Says what to do, not just what
// happened.
$ec_lang['lpn_file_needs_reopen']='جاء هذا المشروع من {file}، لكن الاتصال بذلك الملف انقطع. اختر الملف مرة أخرى للاتصال به.';
// Says what is still safe before it says what failed: the reassurance is the part a worried user
// needs, and it is true -- the browser copy is written on every edit regardless.
$ec_lang['lpn_file_write_failed']='تعذّرت الكتابة في الملف. ربما نُقل أو أُعيدت تسميته، أو سُحب الإذن. لا يزال عملك محفوظاً في هذا المتصفح.';
$ec_lang['lpn_file_changed_elsewhere']='حفظ شخص آخر في هذا الملف منذ أن فتحته، فالحفظ الآن سيكتب فوق عمله. استخدم ملف، حفظ باسم للاحتفاظ بتغييراتك في ملف خاص بك، أو ملف، استرجاع للتخلص من تغييراتك وتحميل تغييراته.';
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
$ec_lang['lpn_lock_somebody']='شخص آخر';
// Opening a file somebody else has open is a CHOICE, not a surprise (Task 211). One question at the
// moment of opening, with both real answers on it -- the way every drawing and document program has
// always done it.
$ec_lang['lpn_lock_open_heading']='{name} فتح هذا الملف.';
$ec_lang['lpn_lock_open_readonly']='فتح للقراءة فقط';
// "Create a copy", not "my own copy" (Tom, 2026-08-04): two projects cannot share one name, and
// "my own copy" quietly promises a personal one of everything -- the proliferation this page keeps
// trying not to encourage. "Create a copy" says what happens and claims nothing.
$ec_lang['lpn_lock_break']='كسر القفل';
// **TASK 667(b): NOBODY IS ASKED FOR A NAME UNTIL A COLLEAGUE ACTUALLY WANTS THE FILE** (Tom,
// 2026-09-17). The page used to ask the FIRST user for initials the first time they saved, for a
// name nobody would ever read unless a colleague happened to collide with them -- and on a site
// with no login and no account, that reads as a registration. So the lock is taken anonymously and
// the four sentences below are what a second user gets instead: the ages, then the answers.
// **He conceded the trade rather than denying it** -- *"Of course saving initials with the lock is
// better. But asking user A for their initials the first time they save a file is a bit startling,
// not to mention easily confused with a login or account registration."* Asking up front is the
// REJECTED ALTERNATIVE, not an improvement waiting to be proposed.
$ec_lang['lpn_lock_open_inuse']='يبدو أن هذا الملف قيد الاستخدام.';
$ec_lang['lpn_lock_open_care']='لتجنب فقدان البيانات، اختر بعناية من الخيارات أدناه.';
// THREE AGES, EACH ITS OWN SENTENCE, AND EACH SAID ONLY WHERE IT IS KNOWN. A dialog that decides
// whether somebody interrupts a colleague must never carry a number it had to invent: an age the
// server has no record of is simply not stated. `lpn_lock_age_inuse` is the server's own clock;
// the other two are the holder's, reported with every heartbeat.
$ec_lang['lpn_lock_age_inuse']='وهو قيد الاستخدام منذ {x}.';
$ec_lang['lpn_lock_age_edited']='آخر تحرير له كان قبل {x}.';
$ec_lang['lpn_lock_age_saved']='آخر حفظ له كان قبل {x}.';
$ec_lang['lpn_lock_age_never_saved']='لم يُحفَظ شيء في هذا الملف بعد.';
$ec_lang['lpn_lock_age_unknown']='لا يوجد سجل لمدة استخدامه، أو لآخر مرة حُفظ أو حُرِّر فيها.';
// Four answers now, in Tom's own order, so the prose and the button row read the same way.
// **IN THE BUTTON ROW'S OWN ORDER** (2026-09-17): Ask, Open read-only, Break lock. The prose and
// the row have to read the same way down the page, or the sentence a person is reading is about
// a different button from the one their eye has landed on. Cancel is not described, because a
// Cancel that needed a sentence would not be a Cancel.
$ec_lang['lpn_lock_open_choices_ask']='"اسأل" يُخبر من فتح هذا الملف بأنك تريده، ولا يغيّر شيئاً آخر. "فتح للقراءة فقط" يتيح لك النظر إليه وتغيير أي شيء تريده، دون القدرة على الحفظ هنا. "كسر القفل" يتيح لك الحفظ فوق الملف؛ لا يُفقد عملهم غير المحفوظ، لكنهم لن يستطيعوا بعد الآن الحفظ هنا، وقد يضطر أحد إلى دمج الاثنين يدوياً.';
$ec_lang['lpn_lock_ask']='اسأل';
// Asked at the one moment the name is useful. Nothing is written to this computer for it; the lock
// broker keeps it in that file's lock record for the holder to read (Tom, 2026-09-29, correcting a
// prompt that said "stored only in this browser").
$ec_lang['lpn_lock_ask_prompt']='من نقول إنه يطلب الفتح؟ أدخل أحرفك الأولى مثلاً. تُحفظ مع قفل هذا الملف على خادمنا، لمن يفتحه، وتُحذف خلال 30 يوماً.';
$ec_lang['lpn_lock_ask_sent']='طلبنا ممن فتح هذا الملف إغلاقه. سيرونه خلال دقيقة، إذا كانت صفحتهم لا تزال مفتوحة. لم يتغيّر شيء آخر، والملف لا يزال لهم حتى يغلقوه.';
$ec_lang['lpn_lock_ask_failed']='تعذّر تسليم رسالتك. إما أنه لا أحد يفتح هذا الملف الآن، أو تعذّر الوصول إلى الخادم.';
// **A CANCEL THAT LEAVES NO RESIDUE IS THE DEFECT** (ROADMAP Task 704, Ida's diagnosis). Backing
// out of the locked-file dialog used to say nothing at all, so a reader who pressed Cancel by
// reflex had no way to learn what had just been offered. It says what did not happen, and why.
$ec_lang['lpn_lock_open_cancelled']='لم يُفتح ذلك الملف، ولم يتغيّر شيء هنا. لا يزال شخص آخر يفتحه.';
// Task 747: a file copied outside this page keeps its original's document ID, and so its lock. Asked
// whenever this browser cannot guarantee it already knows the file (Tom, 2026-09-30). {date} is when
// the ID was minted, in the visitor's own regional date-time format.
$ec_lang['lpn_copy_title']='وسم الملف كنسخة جديدة؟';
$ec_lang['lpn_copy_body']='يذكر هذا الملف أنه أُنشئ في {date}، ولا يتعرّف عليه هذا المتصفح. هل هو الملف الأصلي (يبقى القفل نفسه) أم نسخة (يُنشأ قفل جديد)؟';
$ec_lang['lpn_copy_body_nodate']='لا يتعرّف هذا المتصفح على هذا الملف. هل هو الملف الأصلي (يبقى القفل نفسه) أم نسخة (يُنشأ قفل جديد)؟';
$ec_lang['lpn_copy_original']='الأصل؛ إبقاء القفل نفسه';
$ec_lang['lpn_copy_copy']='نسخة؛ إنشاء قفل جديد';
// What "Original" does when the file's id is already open in a tab here with a different file:
// switch to the tab, without changing the tab's file.
$ec_lang['lpn_copy_kept_link']='فُتح {name} بوصفه الأصل، بعد نقله إلى مكان جديد. يكتب الحفظ الآن إلى هذا الملف.';
// Tom, 2026-10-05: the copy is saved the moment it is chosen, so nobody has to remember to.
$ec_lang['lpn_copy_opened']='فُتح {file} نسخةً وحُفظ، بقفل جديد.';
// Said only when that save did not happen (permission refused, file gone); the tab stays unsaved.
$ec_lang['lpn_copy_opened_unsaved']='فُتح {file} نسخةً، بقفل جديد سيُحفظ مع الحفظ التالي للملف.';
// The other end of the back channel, shown to the holder.
$ec_lang['lpn_lock_requested']='يريد {name} تحرير هذا الملف. عندما تكون جاهزاً، احفظ عملك واستخدم ملف، إغلاق المشروع لتسليمه.';
$ec_lang['lpn_ago_seconds']='{n} ثانية';
$ec_lang['lpn_ago_minutes']='{n} دقيقة';
$ec_lang['lpn_ago_hours']='{n} ساعة';
$ec_lang['lpn_ago_days']='{n} يوم';
$ec_lang['lpn_ago_unknown']='وقت غير معروف';
// ---- The message log (ROADMAP Task 704) ----
// A notice is on screen for eight seconds and is then gone; these name the place it went. Kept in
// memory only, for as long as the page is open.
$ec_lang['lpn_msglog_name']='الرسائل';
$ec_lang['lpn_msglog_heading']='الرسائل الأخيرة';
$ec_lang['lpn_msglog_empty']='لا توجد رسائل بعد.';
// The wrapper around lpn_ago_seconds and its siblings, so a language can put the word for "ago"
// wherever its own grammar wants it.
$ec_lang['lpn_msglog_ago']='قبل {x}';
$ec_lang['lpn_msglog_note']='الأحدث أولاً. تحتفظ هذه الصفحة بآخر {n} رسالة أثناء فتحها، ولا تخزّنها على الجهاز.';
// Read-only means read-only: it never turns itself back into an editable file while you are looking
// at it, and it never offers to save over the other person\'s file. It cannot -- their file has moved
// on since you opened it, so writing yours over it would destroy their work. What you CAN do is
// everything else, including changing the network and keeping it as a file of your own.
$ec_lang['lpn_lock_readonly_banner']='للقراءة فقط: {name} فاتح هذا الملف. يمكن تغيير أي شيء هنا، لكن لا يمكن حفظه. استخدم ملف، حفظ باسم للحفظ في ملف آخر.';
// Opening a file we could not lock is the moment of danger (Tom, 2026-08-03): from then on nothing
// stops a colleague editing the same file. Editing still works -- an unreachable server must never
// take the calculator away -- so this warns rather than blocks, and promises the follow-up that
// lpn_lock_restored keeps.
$ec_lang['lpn_lock_unavailable']='تنبيه: تعذّر الوصول إلى الخادم للتحقق من قفل هذا المشروع أو إنشائه، لذا يمكن لمستخدم آخر تعديل الملف نفسه في الوقت نفسه. تظهر رسالة إذا استؤنف القفل.';
$ec_lang['lpn_lock_storage_error']='تنبيه: لا يستطيع هذا الموقع حفظ سجلات القفل، لذا يمكن لمستخدم آخر تعديل الملف نفسه في الوقت نفسه. هذا خلل في إعداد الخادم لا يمكن تصحيحه من هذه الصفحة: مجلد القفل غير قابل للكتابة من خادم الويب.';
$ec_lang['lpn_lock_full_error']='تنبيه: لم يبقَ لهذا الموقع مساحة تخزين لسجلات القفل، لذا يمكن لمستخدم آخر تعديل الملف نفسه في الوقت نفسه. هذا خلل في إعداد الخادم لا يمكن تصحيحه من هذه الصفحة.';
$ec_lang['lpn_lock_not_asked']='القفل غير مفعَّل لهذا المشروع، لذا يمكن لمستخدم آخر تعديل الملف نفسه في الوقت نفسه. ليس لهذا المشروع معرّف بعد؛ ويمنحه حفظه في ملف واحداً.';
$ec_lang['lpn_lock_restored']='عاد القفل، ويمكن الآن حفظ هذا الملف.';
$ec_lang['lpn_lock_dismiss']='إخفاء هذه الرسالة';
// Shown once per browser, before the first file picker opens. Three short paragraphs on purpose:
// this is the one place the whole file-and-lock idea is explained, and it has to survive translation
// into 26 languages, so it says one thing per sentence and avoids every word of jargon it can.
$ec_lang['lpn_file_training_1']='سيُحفظ المشروع في ملف على هذا الجهاز. لا يُحفظ إلا عند حفظك له، ولا في أي وقت آخر.';
$ec_lang['lpn_file_training_2']='لكي لا يحرر شخصان ملفاً واحداً في الوقت نفسه، يتتبّع هذا الموقع من فتحه. إذا كان شخص ما قد فتحه بالفعل، فلا يزال بالإمكان فتحه للاطلاع عليه، أو نسخه للاحتفاظ بنسخة.';
// Said BEFORE it happens, because it is alarming and unexplained when it happens (Tom, 2026-08-04:
// "hawsedc.com will be able to edit ... is a canned browser warning whose confusing meaning we
// cannot fix"). He is right that we cannot fix it -- it is the browser asking, in the browser\'s
// own words, and there is no way to reword it, suppress it, or pre-approve it. What we CAN do is
// warn that it is coming and say it is normal, which is what this line is for.
$ec_lang['lpn_file_training_permission']='عند أول حفظ، يسأل المتصفح عمّا إذا كان يجوز لهذا الموقع تعديل الملف. يصدر الطلب عن المتصفح لا عن هذا الموقع، والإذن مطلوب لكي يكتب أمر الحفظ في الملف. يُطلب عادةً مرة واحدة فقط لكل ملف.';
// Corrected 2026-08-04: the old wording said anyone you SEND THE FILE TO can see this name, which is
// false -- the name is never written into the project file. It is held in this browser and on this
// site, and it is shown to whoever opens the SAME file. That is still public enough to be worth
// saying, so the warning stays and only the claim changes.
// Recovery when the linked file has moved, been renamed, or been deleted. The button does the
// finding; the message never tells someone to go hunting through a menu.
$ec_lang['lpn_file_relink']='اختيار الملف مرة أخرى';
$ec_lang['lpn_file_reconnect']='إعادة الاتصال بهذا الملف';
$ec_lang['lpn_file_reconnect_alert']='جاء هذا المشروع من {file}. يحتاج متصفحك إلى إذنك مرة أخرى قبل أن يتمكن من الكتابة فيه. أعد الاتصال أدناه.';
// Read-only means read-only, so Save as from a read-only project refuses the file it came from --
// the one file it must never write. handle.isSameEntry() is what makes this checkable at all.
$ec_lang['lpn_saveas_same_file']='هذا هو الملف نفسه الذي فتحه شخص آخر، فلا يمكن الكتابة فوقه. اختر ملفاً آخر أو اسماً آخر.';
$ec_lang['lpn_saveas_overwrites_project']='يحتوي ذلك الملف بالفعل على مشروع مختلف، {name}. سيؤدي الحفظ هنا إلى استبداله بالكامل. هل تريد المتابعة؟';
$ec_lang['lpn_saveas_overwrites_newer']='تغيّر ذلك الملف منذ آخر مرة رأيته فيها، فمن شبه المؤكد أن شخصاً آخر حفظ فيه. سيؤدي الحفظ هنا إلى استبدال نسخته بنسختك. هل تريد المتابعة؟';
// The "Save to file every N seconds" setting and its 60-180 second range are GONE (Task 211). One
// number was doing three jobs -- the write interval, the lock heartbeat, and the how-long-until-a
// -colleague-may-take-over threshold -- so the range was protecting a coupling rather than the user.
// Nothing is written to a file on a timer any more, so there is no interval to set.
$ec_lang['lpn_prompt_project_name']='اسم لهذا المشروع';
// Closing the CURRENT project opens the most recently updated survivor, so a network the user did
// not ask for appears. Tom, 2026-07-31: do NOT warn beforehand -- say afterwards where you landed.
// (Task 211 renamed the act from Delete to Close: closing IS the removal, and there is no longer a
// separate Delete for it to be confused with.)
// {closed} and {opened} are project names; word order is the translator's to choose.
$ec_lang['lpn_status_closed_opened']='تم إغلاق {closed}. يُعرض الآن {opened}.';
$ec_lang['lpn_status_closed_empty']='تم إغلاق {closed}. بدأ مشروع فارغ جديد.';
$ec_lang['lpn_storage_full']='لم يُحفظ. تخزين المتصفح ممتلئ أو غير متاح، لذا ستُفقد تغييراتك الأخيرة عند إغلاق هذا التبويب.';
$ec_lang['lpn_storage_unreadable']='لم يُحفظ. تعذّرت قراءة هذا المشروع من تخزين المتصفح. تُترك نسخته المخزَّنة كما هي تماماً ولن تُستبدل، فلا شيء في هذا التبويب يُحفظ الآن. افتح ملفاً أو أنشئ مشروعاً جديداً لمواصلة العمل.';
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
$ec_lang['lpn_about_credits']='شكر وتقدير';
$ec_lang['lpn_about_source']='الشيفرة المصدرية';
$ec_lang['lpn_help_welcome']='صفحة الترحيب';
$ec_lang['lpn_about_license']='مرخّص بموجب رخصة GNU العمومية العامة الإصدار 3.0 أو أحدث.';
$ec_lang['lpn_about_dedication']='أنت محبوب وعزيز إلى الأبد، ولا شيء تخشاه، وأنت لا تُفسد كل شيء.';
$ec_lang['lpn_notes_1_term']='كيف تُحل';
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
$ec_lang['lpn_notes_1_def']='تُحَلّ الشبكة افتراضياً بحلّال EPANET. وعند ضبط مدة تشغيل كلية، تُحسب كل خطوة زمنية للتقرير بالتتابع: تمتلئ الصهاريج وتفرغ، وتتبع الطلبات أنماطها، ويعيد شريط الأدوات عرض التشغيل. ومع اختيار <strong>استخدم الحلّال المدمج</strong>، يحلّ الحلّال المدمج الشبكة بدلاً منه، بما فيها محاكاة الفترة الممتدة وتحليل EPANET-MSX. وما لا يقبله EPANET من مدخلات لا يقبله الحلّال المدمج أيضاً، ويبلّغ عنه شريط الحالة.';
$ec_lang['lpn_notes_2_term']='ما لا يقوم به';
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
$ec_lang['lpn_notes_2_def']='لا تُنمذَج الاندفاعات المائية والمطرقة المائية: كل النتائج للتدفق الثابت أو بطيء التغير، لا لموجة الضغط العابرة الناتجة عن الإغلاق السريع للصمامات. أما <strong>عمر الماء</strong> وتتبع المصدر ومادة كيميائية واحدة متفاعلة وجودة المياه متعددة الأنواع من ملف EPANET-MSX مرفق فتُنمذَج.';
$ec_lang['lpn_notes_3_term']='حفظ المشاريع';
$ec_lang['lpn_notes_3_def']='كل مشروع هو تبويب، وكل تبويب يُحفظ في هذا المتصفح أثناء سير العمل. ويؤدي مسح بيانات المتصفح إلى حذفها جميعاً، فمكان العمل ملف: <strong>ملف</strong>، <strong>حفظ باسم</strong>. وتعني علامة النجمة على تبويب أنه يحمل تغييرات غير موجودة في ملف، ويسأل إغلاق ذلك التبويب أولاً. ولا يُكتب شيء في ملف أبداً ما لم يُختر <strong>حفظ</strong> أو <strong>حفظ باسم</strong>. في بعض المتصفحات يتصل المشروع بالملف الذي يُحفظ فيه، ويكتب <strong>ملف</strong>، <strong>حفظ</strong> في ذلك الملف نفسه من حينها؛ وفي أخرى لا اتصال ممكن، فيكون <strong>حفظ</strong> معطّلاً ولا يتوفر إلا <strong>حفظ باسم</strong>. ويتتبع هذا الموقع من فتح ملف مشروع، حتى لا يكتب شخصان فوق عمل بعضهما. وفتح ملف يكون زميل قد فتحه أصلاً يعرض <strong>اسأل</strong> و<strong>فتح للقراءة فقط</strong> و<strong>كسر القفل</strong>. وإذا تعذّر الوصول إلى الخادم، يذكر تحذير أن مستخدماً آخر يستطيع تعديل الملف نفسه في الوقت نفسه.';
// Pump curve documentation (Tom, 2026-07-30: "How should we document the curve equations?").
// It lives in the Notes list, not in the pump popup: the popup is a small floating panel that has
// to stay readable on a phone, while the Notes section is already this page's documentation home,
// prints with the page, and is translated with everything else. **The popup no longer carries even
// a pointer to here** (Tom, 2026-09-06): it holds a curve REFERENCE and nothing else, and the
// Library's Curves section is where a curve is read and edited.
// H and Q are symbols -- keep them as they are in every language.
$ec_lang['lpn_notes_5_term']='منحنى المضخة';
// Edited by TGH 2026-09-07
$ec_lang['lpn_notes_5_def']='يُدخل منحنى المضخة في <strong>المياه</strong>، <strong>المكتبات</strong>، بوصفه منحنى <strong>علو المضخة</strong>، وتذكر المضخة ذلك المنحنى في <strong>الخصائص</strong>. ويقرؤه الحلّالان كما يقرؤه EPANET. وتستخدم النقطة الواحدة قاعدة EPANET: العلو عند تدفق صفري يساوي 1.33334 ضعف العلو المُدخل، وأعلى تدفق يساوي ضعف التدفق المُدخل. ويُلائَم منحنى النقطة الواحدة ومنحنى النقاط الثلاث الذي يبدأ عند تدفق صفري بالعلاقة H = H₀ − aQ^b، حيث H هو العلو الذي تضيفه المضخة وQ هو التدفق خلالها، ويبيّن سطر <strong>المعادلة</strong> الملاءمة. أما أي منحنى آخر (نقطتان، أو ثلاث نقاط لا تبدأ عند تدفق صفري، أو أربع نقاط فأكثر) فيُستخدم خطوطاً مستقيمة بين نقاطه، ويُمدَّد أول خط وآخر خط إلى ما بعد طرفي المنحنى. والمضخة التي لم يُذكر لها منحنى ولا قدرة لا تضيف أي علو. ولا يُقطع المنحنى عند وصول العلو إلى الصفر، لذا فإن تدفقاً أكبر مما يستطيع المنحنى تقديمه يعطي علواً سالباً. والحل مضخة أكبر أو طلب أصغر، لا منحنى مختلف.';
// WAS "Planned additions", NAMING THREE THINGS THAT NOW SHIP (scenarios, result tables, .inp
// export). A planned-additions list is stale the moment it is right, and it tells a returning
// user the tool is less capable than it is, so this slot now points at what is here instead.
// The invitation it used to carry lives in Help > Fix something.
$ec_lang['lpn_notes_6_term']='مساعدة أعمدة الجدول';
// The Paste as new rows row (R-312) went with the command (Tom, 2026-12-21: one Paste, the ID decides).
// **GESTURE FIRST, THEN ACTION, SINCE 2026-10-06** (Ida, User guide): the cells were
// swapped in all 27 files, by script and unchanged, so this table reads in the same order as the
// key-then-action tables beside it (lpn_notes_7_def, lpn_hotkeys_map_def).
$ec_lang['lpn_notes_6_def']='<table class="lpn-notes-table"><tbody><tr><td>انقر العنوان</td><td>تحديد عمود</td></tr><tr><td>Ctrl+click أو Shift+click على عنوان آخر</td><td>إضافة عمود إلى التحديد أو توسيعه</td></tr><tr><td>اسحب أو استخدم <strong>إدارة الأعمدة…</strong> في قائمة النقر بالزر الأيمن أو قائمة ⋮</td><td>نقل (إعادة ترتيب) العمود أو الأعمدة المحدَّدة</td></tr><tr><td>مرّر فوق الزاوية العلوية لعنوان، أو حدده أو انتقل إليه بمفتاح Tab</td><td>قائمة ⋮ وسهم الفرز.</td></tr><tr><td>انقر العنوان بالزر الأيمن أو قائمة ⋮ في الزاوية العلوية اليمنى للعنوان</td><td>إخفاء، أو <strong>إظهار الكل</strong>، أو إدارة الظهور والترتيب</td></tr><tr><td>أيقونة السهم في الزاوية العلوية اليمنى للعنوان</td><td>الفرز حسب العمود</td></tr></tbody></table>';
$ec_lang['lpn_notes_7_term']='اختصارات لوحة المفاتيح للجدول';
// Ctrl+Shift+V (Tom, 2026-12-21): Paste as new rows went with one Paste, the ID decides; Ctrl+Shift+V is plain text, the browser's own meaning.
$ec_lang['lpn_notes_7_def']='<table class="lpn-notes-table"><tbody><tr><td>مفاتيح الأسهم</td><td>التنقل.</td></tr><tr><td>Tab، Enter</td><td>إنهاء الإدخال والانتقال خلية واحدة عبر الصف (Tab) أو إلى أسفل (Enter).</td></tr><tr><td>Shift+Tab، Shift+Enter</td><td>الانتقال خلية واحدة إلى الخلف (Shift+Tab) أو إلى أعلى (Shift+Enter).</td></tr><tr><td>Shift+مفاتيح الأسهم</td><td>توسيع التحديد.</td></tr><tr><td>Ctrl+C</td><td>نسخ التحديد.</td></tr><tr><td>Ctrl+D</td><td>تعبئة التحديد إلى الأسفل من صفه العلوي.</td></tr><tr><td>Ctrl+Enter</td><td>تعبئة التحديد بقيمة الخلية النشطة.</td></tr><tr><td>Ctrl+A</td><td>تحديد الجدول كله.</td></tr><tr><td>Ctrl+Shift+V</td><td>لصق كنص عادي، حسب الموضع، بدءاً من الخلية. وهو اللصق الوحيد الذي يمكنه تغيير المعرّف.</td></tr><tr><td>Ctrl+Shift+PageDown، Ctrl+Shift+PageUp</td><td>التبديل إلى علامة التبويب التالية أو السابقة، سواء كانت جدولاً أو رسماً بيانياً.</td></tr><tr><td><strong>Delete</strong></td><td>مسح الخلية النشطة. لمسح نطاق محدد، انقر بالزر الأيمن واختر <strong>حذف</strong>.</td></tr><tr><td>F2</td><td>فتح خلية لتحريرها.</td></tr><tr><td>Esc</td><td><strong>إلغاء</strong> التحرير.</td></tr></tbody></table>';
// COLOR BAND LIMITS ARE FROZEN, NOT LIVE (Task 448). Tom, 2026-08-19: *"colors are subconsciously
// expected to be stable through an animation... recomputing at each time step gives a wrong
// impression of the system. In this we are ratifying EPANET."* The mechanism is
// settings.colorFrozenBreaks in js/looped-network.js.
$ec_lang['lpn_notes_color_term']='تبقى حدود نطاقات الألوان كما هي';
$ec_lang['lpn_notes_color_def']='تُضبط <strong>حدود نطاقات الألوان</strong> عند اختيار طريقة تصنيف بيانات. ولا تُضبط مرة أخرى في كل خطوة زمنية، لأن ذلك سيجعل الألوان تعني شيئاً جديداً في كل خطوة، وهذا غير مفيد في تصوّر نظام. ويعرض السيناريو حدود الأساس. ويعمل EPANET بالطريقة نفسها. وللحصول على حدود جديدة، اختر طريقة مرة أخرى أو أدخل حدوداً.';
$ec_lang['lpn_notes_engine_term']='إصدار EPANET الذي تُشغّله هذه الصفحة';
$ec_lang['lpn_notes_engine_def']='حلّال EPANET في هذه الصفحة هو OWA-EPANET 2.3.5، الصادر في 20 فبراير 2025. طوّرته Open Water Analytics، وهو مجتمع يعمل مع وكالة حماية البيئة الأمريكية، التي أصدرت الإصدار 2.2.0 في ديسمبر 2019. يسمّيه تقرير «الحلّال (التشغيل)» 2.3.05 لأن المحرّك يكتب الرقم الأخير برقمين. يصل إلى هذه الصفحة عبر epanet-js 0.9.0 من تأليف Luke Butler، بترخيص MIT، ويعمل داخل متصفحك: شبكتك لا تُرسل أبداً إلى أي مكان لحلّها.';
// The Notes example (Task 785). Held by dev/lpn-spike/user-guide-notes-harness.js.
$ec_lang['lpn_guide_nt_example_term']='مثال على Net1: مضخة تجاوزت منحناها';
$ec_lang['lpn_guide_nt_example_def']='افتح المثال Net1 واختر <strong>المياه</strong>، <strong>المكتبات</strong>. للمنحنى 1، Pump Curve للمضخة 9، نقطة واحدة، 1500 gpm عند 250 ft. العلو عند تدفق صفري 333.3 ft وأعلى تدفق 3000 gpm. وعند 3500 gpm، وهو ما بعد نهاية المنحنى، يعطي المنحنى علواً قدره −120.4 ft. ويبلّغ حلّال EPANET العلو نفسه، أي فقداناً قدره 120.4 ft عبر المضخة، ويحذّر من أن المضخات لا تستطيع تقديم تدفق أو علو كافٍ.';
// The user manual's own entry (Task 785). Held by dev/lpn-spike/user-guide-own-harness.js.
$ec_lang['lpn_guide_own_example_def']='<p>افتح المثال Net1، واضغط Ctrl+K، واكتب critical. تعرض القوائم الصف <strong>تحليل الأهمية الحرجة…</strong> تحت <strong>المياه</strong>، <strong>تحليل</strong>. وتعرض المربعات البنود التي تذكره، منها <strong>بحث واستبدال</strong> و<strong>تحليل تدفق الحريق</strong> و<strong>تحليل الأهمية الحرجة</strong>، وهذا البند. واختيار الصف يبيّن موضع <strong>تحليل الأهمية الحرجة…</strong> في قائمة <strong>تحليل</strong>، ولا يشغّله.</p>';
$ec_lang['lpn_id_invalid']='أدخل معرّفاً بلا مسافات وبلا علامات اقتباس.';
$ec_lang['lpn_id_taken']='ذلك المعرّف قيد الاستخدام بالفعل.';
$ec_lang['lpn_diag_no_fixed_head']='أضف خزاناً أو صهريجاً. تحتاج الشبكة إلى منسوب مائي معروف واحد على الأقل قبل أن يمكن حلها.';
$ec_lang['lpn_diag_dangling_link']='يتصل أنبوب أو مضخة بعقدة لم تعد موجودة:';
$ec_lang['lpn_diag_unreachable']='لا يوجد مسار من هذه العقد إلى خزان أو صهريج:';
// Tom, 2026-10-09: a node nothing connects to a source is left out of the run, not refused. The
// ids stand in the status bar until the network changes. Said in EPANET's own terms (junction,
// reservoir, tank) and never as an error, because the run happened.
$ec_lang['lpn_omitted_note']='استُبعدت من هذا التشغيل لأنه لا يوجد مسار يؤدي منها إلى خزان أو صهريج: {ids}';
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
$ec_lang['lpn_engine_fetching']='جارٍ تحميل حلّال EPANET. يُنزَّل مرة واحدة ثم يُحفظ على هذا الجهاز، ليعمل لاحقاً دون اتصال بالإنترنت.';
$ec_lang['lpn_engine_ready']='حلّال EPANET موجود الآن على هذا الجهاز، ويعمل دون اتصال بالإنترنت.';
$ec_lang['lpn_engine_unavailable']='تعذّر تنزيل حلّال EPANET، فيحلّ الحلّال المدمج هذه الشبكة. بعد اتصال واحد بالإنترنت، يُحفظ حلّال EPANET على هذا الجهاز.';
// The cause-specific sibling: {reason} is lpn_time_engine_fetch_failed (only a download can reach this notice).
// Offline keeps the sentence above. {wrong} in lpn_time_engine_run_failed is filled with lpn_wrong_btn.
$ec_lang['lpn_engine_unavailable_why']='تعذّر تنزيل حلّال EPANET، فيحلّ الحلّال المدمج هذه الشبكة. {reason}';
$ec_lang['lpn_engine_needed_loading']='يجري تحميل حلّال EPANET أثناء بنائك للشبكة. ستتوفر النتائج عند اكتمال التحميل.';
// **THE WAIT, SAID OUT LOUD, WITH A NUMBER ON IT** (ROADMAP Task 608). The first sentence is Tom's
// own, 2026-09-08, and "Continue working" is the half that matters: it says the page is not frozen.
// The other two are the progress readout, which is a whole sentence of its own so a language can
// put the number where it belongs. There is no invented percentage: where the transfer does not
// state a total, the kilobytes are reported instead and the reader is told why.
// The bar under that sentence is named for a screen reader, which cannot see it fill.
$ec_lang['lpn_engine_bar_label']='تقدّم تحميل الحلّال';
$ec_lang['lpn_engine_wait']='جارٍ تحميل الحلّال. تتأخر النتائج للحظة. تابع العمل.';
$ec_lang['lpn_engine_wait_pct']='تم تحميل الحلّال بنسبة {percent}%.';
$ec_lang['lpn_engine_wait_bytes']='تم تحميل {kb} كيلوبايت من الحلّال حتى الآن. الإجمالي غير متاح، فنسبة الاكتمال غير معروفة.';
$ec_lang['lpn_engine_needed_failed']='لم يُحمَّل حلّال EPANET بعد، ولا يمكن تحميله الآن، فيحلّ الحلّال المدمج هذه الشبكة. سيُحمَّل EPANET عندما تكون متصلاً بالإنترنت.';
$ec_lang['lpn_engine_needed_failed_why']='تعذّر تحميل حلّال EPANET، فيحلّ الحلّال المدمج هذه الشبكة. {reason}';
$ec_lang['lpn_diag_valve_on_fixed_head']='هذه الصمامات موصولة مباشرة بخزان أو صهريج يثبّت الخط المتدرج الهيدروليكي عند تلك العقدة، فلا يبقى للصمام ما يتحكم به. ضع أنبوباً قصيراً بين الصمام والخزان أو الصهريج:';
$ec_lang['lpn_diag_not_converged']='لم يُعثر على حل. تحقق من وجود قيم مستحيلة في الواقع، مثل قطر يساوي صفراً.';
// **THE NUMBERS ARE DRAWN AND MARKED, NOT THROWN AWAY** (ROADMAP Task 565). A solve that did not
// converge still produced the last iterate, and that is every number this page has -- refusing to
// draw it leaves nothing on screen and tells the user less, not more. So it is drawn and the status
// bar leads with this. `lpn_diag_not_converged` above is still the message for a solve that gave us
// nothing at all; these are for one that gave us something we do not vouch for.
// "Converge" is the profession's word and EPANET's own, and is deliberately not simplified.
$ec_lang['lpn_diag_not_converged_drawn']='لم يُعثر على حل متقارب. هذه الأرقام هي التكرار الأخير، وليست إجابة. لا تستخدمها.';
$ec_lang['lpn_diag_not_converged_trials']='توقف بعد {iterations} تكراراً.';
// Both numbers are EPANET's own, read back from the engine after the run. The accuracy is the one
// the engine actually used, which is not always the one the project asked for.
$ec_lang['lpn_diag_not_converged_error']='توقف بعد {iterations} تكراراً عند خطأ نسبي قدره {error}، وهو لم يصل إلى إعداد الدقة البالغ {accuracy}.';
$ec_lang['lpn_field_roughness']='الخشونة';
// Which coefficient this is was invisible: assembleModel() hardcodes Hazen-Williams, so a user
// typing a Manning n of 0.013 into it got nonsense with no warning. Revisit when a friction-method
// selector lands (see numberFieldPlain()'s own note).
$ec_lang['lpn_field_roughness_tip']='معامل هيزن-وليامز C. كلما زاد الرقم كان الأنبوب أملس: نحو 150 للبلاستيك الجديد، و130 للفولاذ أو الحديد الجديد، و100 للأنبوب القديم.';
$ec_lang['lpn_field_length']='الطول';
// Task 643 (Tom, 2026-10-14): an Auto length is the slope distance. No claim about accuracy (Task 641).
$ec_lang['lpn_field_length_slope_tip']='طول الأنبوب. عند تحديد تلقائي، يُقاس الطول على امتداد الميل: الطول المرسوم مع فرق المنسوب بين العقدتين الطرفيتين.';
$ec_lang['lpn_field_from']='من';
$ec_lang['lpn_field_to']='إلى';
// Tom, 2026-10-09: From and To are editable text. Said in the box a refused ID is said in.
$ec_lang['lpn_link_end_unknown']='لا توجد عقدة بالمعرّف {id}.';
$ec_lang['lpn_link_end_same']='يجب أن تكون عقدتا من وإلى مختلفتين.';
// Tom, 2026-10-09: "Break link for node?", adapted to name the pipe. The two answers are Yes and No
// because No is not a cancel: it places the node where it was pressed, joined to nothing.
$ec_lang['lpn_split_pipe_ask']='تقسيم الأنبوب {id} عند هذه العقدة؟';
// Object snap (Task 782). The tip beside the snap glyph on a pipe vertex: "Pipe 10, vertex 2". A node
// or a pipe is named by its type word and ID alone.
$ec_lang['lpn_snap_vertex']='{link}، نقطة الانعطاف {n}';
// A tank, reservoir or junction snapped onto a node of another type is placed at exactly that
// position. Two nodes at one point are legal in EPANET, and the map cannot show that they are separate.
$ec_lang['lpn_snap_node_on_node']='وُضعت {new} في موضع {target}. العقدتان غير متصلتين.';
// The same, for a node DRAGGED onto another node.
$ec_lang['lpn_snap_moved_on_node']='نُقلت {moved} إلى موضع {target}. العقدتان غير متصلتين.';
// The Shape (Task 779): map annotation, a point, a polyline or a polygon. Tom, 2026-10-06: "Either
// way, we call it a 'Shape'". The tip beside the snap glyph on a Shape point: "Shape S1, point 2".
$ec_lang['lpn_snap_shape_point']='{shape}، النقطة {n}';
// Plain-text wording of the concept mphl_total_junction_k/mphl_junction_loss already own (their
// values carry k<sub>m</sub> markup, incompatible with this popup's textContent-only fields) --
// Tom, 2026-07-30, "default to 2" matches mphl_total_junction_k_tip's own stated default exactly.
// ---- Valve fields (Task 248 phase 2) ----
// THE SETTING IS A DIFFERENT QUANTITY FOR EACH TYPE, which is why there are three labels here and
// not one "Setting". A pressure, a flow and a bare loss coefficient are not the same number in
// different units, and one shared label would have to be vague enough to cover all three.
$ec_lang['lpn_field_valve_type']='نوع الصمام';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_type_tip']='نوع الصمام. يطبّق صمام التخنيق (TCV) فاقداً ثابتاً. وتحافظ PRV وPSV وFCV على ضغط أو تدفق، وتفتح بالكامل أو تغلق أو تنغلق جزئياً مع تغيّر الظروف الهيدروليكية. يزيل PBV ضغطاً ثابتاً، ويتبع GPV منحنى فقدان الضغط. تتحكم الأنواع في خصائص هيدروليكية مختلفة، لذا قد تضيع الإعدادات عند تغيير النوع.';
// THE ENGLISH IS ELLIPTICAL ON PURPOSE -- the noun "valve" is dropped because the dropdown above
// already says "Valve type" -- so a translator meets a bare modifier with no head noun, and
// "throttle" alone pulls hard toward a car accelerator. Each _syn supplies the noun plus alternates
// (Wave 0, sprint 316; wording approved by Tom 2026-08-14, who rejected "pressure holding" for PSV).
$ec_lang['lpn_valve_type_tcv']='تخنيق (TCV)';
$ec_lang['lpn_valve_type_prv']='تخفيض الضغط (PRV)';
$ec_lang['lpn_valve_type_psv']='مواصلة الضغط (PSV)';
$ec_lang['lpn_valve_type_fcv']='التحكم بالتدفق (FCV)';
// The two EPANET valve types this page used to substitute with an open pipe (Task 248, 2026-08-17).
// Both keep EPANET's own name and initials, for the same reason the four above do: an engineer who
// knows the model knows these letters, and a name of our own invention would make them look up ours.
$ec_lang['lpn_valve_type_pbv']='كاسر الضغط (PBV)';
$ec_lang['lpn_valve_type_gpv']='للأغراض العامة (GPV)';
$ec_lang['lpn_field_valve_setting_drop']='انخفاض الضغط';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_drop_tip']='الضغط الذي يزيله الصمام. يزيل صمام كاسر الضغط دائماً هذا المقدار بالضبط من الضغط، أياً كان اتجاه سريان الماء. إنه انخفاض عبر الصمام، لا ضغط يُحافظ عليه.';
$ec_lang['lpn_inp_drop_gpv_curve']='يشير هذا الصمام إلى منحنى فقد علو غير موجود في الملف. استُورد الصمام بلا منحنى، فيبقى مفتوحاً بالكامل حتى يُختار منحنى.';
$ec_lang['lpn_gpv_curve_source']='منحنى فقدان ضغط الصمام';
// Edited by TGH 2026-09-07
$ec_lang['lpn_gpv_curve_source_tip']='المنحنى في مربع المكتبات الذي يعطي فقدان الضغط عبر هذا الصمام عند كل تدفق. يمكن لعدة صمامات استخدام المنحنى نفسه، وتعديله هناك يغيّرها كلها.';
$ec_lang['lpn_field_valve_setting_pressure']='إعداد الضغط';
$ec_lang['lpn_field_valve_setting_pressure_tip']='يُبقي صمام تخفيض الضغط الضغط على جانبه المصبّي عند هذه القيمة أو دونها. ويُبقي صمام مواصلة الضغط الضغط على جانبه المنبعي عند هذه القيمة أو فوقها.';
$ec_lang['lpn_field_valve_setting_flow']='إعداد التدفق';
$ec_lang['lpn_field_valve_setting_flow_tip']='أقصى تدفق عبر الصمام. عندما يقل التدفق عن هذه القيمة، يكون الصمام مفتوحاً بالكامل ولا يضيف أي فاقد.';
$ec_lang['lpn_field_valve_setting']='الإعداد';
$ec_lang['lpn_field_valve_setting_loss']='معامل الفاقد';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_loss_tip']='مقدار العلو الذي يزيله صمام التخنيق، ويُحتسب كمضاعف لعلو السرعة. استخدم 0 لصمام مفتوح بالكامل. هذا الرقم وحده هو كامل فاقد صمام التخنيق.';
$ec_lang['lpn_field_valve_diameter_tip']='قطر فتحة الصمام. تُحسب السرعة عبر الصمام من هذا القطر، ويُحسب الفاقد من تلك السرعة.';
$ec_lang['lpn_field_valve_km_tip']='الفاقد من جسم الصمام عندما يكون مفتوحاً بالكامل، إضافة إلى ما يزيله إعداد الصمام. يُحتسب كمضاعف لعلو السرعة. استخدم 0 لتجاهله.';
$ec_lang['lpn_field_km']='معامل الفاقد الموضعي، k';
// Short form of the same concept, for the two NARROW uses: the Labels checkbox list and the on-map
// legend beside it. Per CLAUDE.md's rule that a shared label must fit its narrowest use, these get
// their own key rather than being asked to carry the full popup-field wording -- an on-map legend
// entry reading "Minor (local) loss coefficient, km" would set the width of the whole legend box.
$ec_lang['lpn_field_km_short']='الفاقد الموضعي، k';
// **A PUMP NAMES A CURVE IN THE LIBRARY** (Task 586, Tom: *"move all pump curve data to the Library
// under curves and leave only curve references in the pump properties"*). `lpn_pump_curve_own` and
// `lpn_pump_curve_ref_note` went with the change: they were the two halves of `curveRef`, which
// named ANOTHER PUMP to copy points from because there was nothing else to point at. Two pumps on
// one curve name the same curve now, so there is no borrow to describe.
$ec_lang['lpn_pump_curve_source']='منحنى علو المضخة';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pump_curve_source_tip']='المنحنى في مربع المكتبات الذي يعطي العلو الذي تضيفه هذه المضخة عند كل تدفق. يمكن لعدة مضخات استخدام المنحنى نفسه، وتعديله هناك يغيّرها كلها.';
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
$ec_lang['lpn_field_desc']='الوصف';
// THE THREE THINGS SOMEBODY HAS TO KNOW, and the third is the one nothing else on the page says: a
// description is free text, so the tag's one-word rule does NOT apply to it, but a line break cannot
// be written as a trailing comment and is turned into a space. The tip says what the field is for
// first, because that is what a reader of a blank box wants.
// **THE ELEMENT'S TAG** (Task 579, EPANET's `[TAGS]`). Deliberately not called a "label": on this
// page a Label is our own annotation and a Text is EPANET's label, and a third word in that
// neighbourhood is the collision CLAUDE.md's vocabulary rule exists to stop. Tag is EPANET's own
// word for this and a hydraulic engineer already knows it.
$ec_lang['lpn_field_tag']='الوسم';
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
$ec_lang['lpn_field_tag_tip']='يمكن أن يحمل الوسم أي معنى تحتاجه، مثل منطقة ضغط أو أمر عمل. لا يقرؤه أي حساب هنا ولا في EPANET. الوسم كلمة واحدة: يتوقف EPANET عن القراءة عند أول مسافة، لذا تُرفض المسافة أثناء كتابتها. يُنقل إلى ملف EPANET ومنه.';
$ec_lang['lpn_pump_effic_curve']='منحنى كفاءة المضخة';
$ec_lang['lpn_pump_effic_curve_tip']='المنحنى في مربع المكتبات الذي يحدد كفاءة هذه المضخة عند كل تدفق. يمكن لعدة مضخات أن تستخدم المنحنى نفسه، وتعديله هناك يغيّرها كلها. لا تحمل هذه المضخة سوى الإشارة إليه؛ أما النقاط نفسها فتُقرأ وتُعدَّل تحت المكتبات، المنحنيات.';
// **THE STRINGS EVERY CURVE CONTROL SHARES** (Task 586). One chooser serves a pump's head curve, a
// pump's efficiency curve and a valve's head-loss curve, so its fixed entries are keyed once.
$ec_lang['lpn_curve_none']='لم يُختر منحنى';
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
$ec_lang['lpn_curve_kind_head']='علو المضخة';
$ec_lang['lpn_curve_kind_effic']='كفاءة المضخة';
$ec_lang['lpn_curve_kind_volume']='حجم الصهريج';
$ec_lang['lpn_curve_kind_headloss']='فقدان ضغط الصمام';
// **NOT A FIFTH KIND.** A curve whose file states no type comment and which nothing references, so
// there is nothing to state. It is never offered as a choice; it is only shown, already selected,
// on a curve in that state, so it can be seen and changed.
$ec_lang['lpn_curve_kind_generic']='النوع غير مذكور';
// A volume curve's second column. It has no unit family on this page and is carried as the file's
// own number, so the heading names the quantity and no unit.
$ec_lang['lpn_curve_volume_col']='الحجم';
$ec_lang['lpn_pump_effic_col']='الكفاءة';
// The pump's own efficiency curve, editable since Task 585. Growable where the head curve's table
// is three fixed rows, because this page FITS a head curve from at most three points while EPANET
// reads an efficiency curve directly: truncating an imported five-point curve would be rewriting
// numbers that are the user's.
$ec_lang['lpn_pump_effic_global']='لم يُختر لهذه المضخة منحنى كفاءة، فهي تعمل بالكفاءة المحددة للشبكة كلها، {percent}.';
$ec_lang['lpn_pump_effic_unstated']='تشير هذه المضخة إلى منحنى كفاءة باسم {name}، لا يعرّفه شيء في هذا المشروع، فهي تعمل بالكفاءة المحددة للشبكة كلها، {percent}.';
// Persistent mode-hint line (Task 146.01 follow-up, 2026-07-30): whole sentences, not composed
// from a "Mode:" prefix + the tool's own label, per CLAUDE.md's concept-level label reuse rule --
// word order/grammar around a mode name varies by language, so each mode gets its own full string.
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_select']='الوضع: تحديد. حدّد عنصراً أو تسمية أو نصاً لعرضه أو تغييره. اسحب لتحريك عقدة أو تسمية أو نص. استخدم أداة نقاط الانعطاف لإضافة انحناءات الأنبوب أو إزالتها.';
$ec_lang['lpn_mode_delete']='الوضع: حذف. انقر عنصراً على الخريطة لحذفه.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_vertices']='الوضع: نقاط الانعطاف. تظهر نقاط انعطاف كل أنبوب مقابض مربعة صغيرة. حدّد نقطة على أنبوب لإضافة نقطة انعطاف، أو حدّد مقبضاً لإزالتها، أو اسحب مقبضاً لتحريكه. لا يمكن تغيير أي شيء آخر على الخريطة في هذا الوضع.';
$ec_lang['lpn_mode_zoom_window']='الوضع: تكبير منطقة. حدّد زاويتين متقابلتين لمربع، أو اسحب واحداً، على الخريطة للتكبير عليه.';
// One-shot notice when the Delete key is pressed with nothing picked (Task 415). It has to name the
// gesture, because the whole point of the change is that the order is now subject, then verb.
$ec_lang['lpn_select_first']='لم يُحدَّد شيء. حدّد عنصراً على الخريطة أولاً، ثم اضغط حذف.';
$ec_lang['lpn_mode_add_junction']='الوضع: إضافة ملتقى. حدّد موقعاً على الخريطة لوضع ملتقى. انتقل إلى وضع التحديد لتغيير العناصر والتسميات والنصوص أو تحريكها.';
$ec_lang['lpn_mode_add_reservoir']='الوضع: إضافة خزان. حدّد موقعاً على الخريطة لوضع خزان. انتقل إلى وضع التحديد لتغيير العناصر والتسميات والنصوص أو تحريكها.';
$ec_lang['lpn_mode_add_tank']='الوضع: إضافة صهريج. حدّد موقعاً على الخريطة لوضع صهريج. انتقل إلى وضع التحديد لتغيير العناصر والتسميات والنصوص أو تحريكها.';
$ec_lang['lpn_mode_add_pipe']='الوضع: إضافة أنبوب. حدّد عقدة بداية ثم عقدة نهاية لتوصيلهما. حدّد نقاطاً في المساحة الفارغة بينهما لثني الخط، أو اضغط Escape للبدء من جديد. انتقل إلى وضع التحديد لتغيير العناصر والتسميات والنصوص أو تحريكها.';
$ec_lang['lpn_mode_add_pump']='الوضع: إضافة مضخة. حدّد عقدة بداية ثم عقدة نهاية لتوصيلهما. حدّد نقاطاً في المساحة الفارغة بينهما لثني الخط، أو اضغط Escape للبدء من جديد. انتقل إلى وضع التحديد لتغيير العناصر والتسميات والنصوص أو تحريكها.';
$ec_lang['lpn_mode_add_valve']='الوضع: إضافة صمام. حدّد عقدة بداية ثم عقدة نهاية لتوصيلهما. حدّد نقاطاً في المساحة الفارغة بينهما لثني الخط، أو اضغط Escape للبدء من جديد. انتقل إلى وضع التحديد لتغيير العناصر والتسميات والنصوص أو تحريكها.';
// Text was wrong (Tom, 2026-07-30): "click a node first to anchor it there" implied a two-click
// sequence (click node, THEN click to place), but placing near a node anchors it in that ONE click.
$ec_lang['lpn_mode_add_text']='الوضع: إضافة نص. حدّد موقعاً على الخريطة لوضع نص. حدّد موقعاً قرب عقدة لإلحاق النص بتلك العقدة. انتقل إلى وضع التحديد لتغيير العناصر والتسميات والنصوص أو تحريكها.';
$ec_lang['lpn_mode_add_chain']='الوضع: سلسلة ملتقيات وأنابيب. حدّد نقطة على الخريطة لإضافة ملتقى، ثم حدّد كل نقطة تالية لإضافة أنبوب وملتقى. حدّد عقدة موجودة للمتابعة منها. اضغط Escape لإنهاء السلسلة. انتقل إلى وضع التحديد لتغيير العناصر والتسميات والنصوص أو تحريكها.';
$ec_lang['lpn_mode_add_shape']='الوضع: إضافة شكل. حدّد كل نقطة. حدّد النقطة الأخيرة مرة أخرى أو اضغط Enter للإنهاء؛ وحدّد النقطة الأولى لإغلاق مضلع.';
// Toolbar button tips (Tom, 2026-07-30): hover/tap explanations on the two buttons a new user is
// most likely to miss the point of -- that Select is what you use to edit/move things, and that a
// label itself can be dragged. Both economize on translation for later, per CLAUDE.md's tip-only
// whole-label-wrap convention -- the button itself is already the click target (no separate "?"
// glyph needed), so the tip goes straight on the button as a title, matched to the .ec-help class.
$ec_lang['lpn_tip_select']='استخدم هذا الوضع لتحديد عناصر الخريطة ونصوصها وتحريكها وسحبها، أو لتحريك الخريطة. هذا هو الوضع الافتراضي. اضغط Esc مرة واحدة لإلغاء الإجراء الجاري؛ واضغطه مرة ثانية لإلغاء التحديد.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_method_switch_confirm']='لا يغيّر تغيير طريقة الاحتكاك أرقام الخشونة المدخلة أصلاً على أنابيبك، وخشونة طريقة ما لا معنى لها في طريقة أخرى. تحقق من كل أنبوب بعد ذلك. هل تريد التغيير على أي حال؟';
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
$ec_lang['lpn_field_closed']='مغلق';
$ec_lang['lpn_field_closed_tip']='أغلق هذا الأنبوب بحيث لا يمر منه أي ماء. يبقى الأنبوب على الخريطة ويحتفظ بجميع أرقامه، ويمكنك فتحه مرة أخرى في أي وقت.';
$ec_lang['lpn_field_x']='X';
$ec_lang['lpn_field_y']='Y';
// A geographic project's coordinates (Task 145). The SAME two rows as X and Y, in the vocabulary
// that project uses -- longitude is the x one and latitude the y one, which is the opposite order
// from the "lat, long" a person says out loud.
$ec_lang['lpn_field_lon']='خط الطول';
$ec_lang['lpn_field_lat']='خط العرض';
// The two axes of a projected coordinate system, named as a surveyor names them. Read in PUBLIC
// order, northing first, which is the same order the latitude above is read in.
$ec_lang['lpn_field_northing']='الإحداثي الشمالي';
$ec_lang['lpn_field_easting']='الإحداثي الشرقي';
// layout: status strip. The one-line readout at the bottom of the map, where the full words
// spend most of the line. A surveyor reads these off a single letter; use your language's own.
$ec_lang['lpn_field_northing_abbr']='N';
$ec_lang['lpn_field_easting_abbr']='E';
// layout: table heading, the Vertices column's order hint "(Lat/Lon|Lat/Lon|...)" (Tom, 2026-09-28).
// The short forms of Latitude and Longitude above, in a narrow column heading; use your language's
// own customary abbreviation.
$ec_lang['lpn_field_lat_abbr']='ع';
$ec_lang['lpn_field_lon_abbr']='ط';
// Task 674: the coordinate rows on a node are typeable, so the six axis names above now label an
// INPUT as well as a readout. One tip for both boxes, because one sentence is true of both, and it
// states the thing a reader cannot see: a position is shared by every scenario, exactly as it is
// when the node is dragged.
$ec_lang['lpn_field_coord_tip']='أدخل موقع إحداثي لوضع هذه العقدة بدقة. في سيناريو، ينطبق هذا الموقع في ذلك السيناريو وحده، كما في السحب؛ وفي الأساس، يضع العقدة في كل سيناريو.';
// Refused, and it says what the range is. Only a geographic project has one: Web Mercator has no
// finite y at the poles, so a latitude past the cut-off would put the node nowhere at all.
$ec_lang['lpn_coord_off_world']='هذا خارج الخريطة. يتراوح خط العرض في إسقاط مركاتور الزائف من -85.05 إلى 85.05 ويتراوح خط الطول من -180 إلى 180.';
$ec_lang['lpn_field_text_size']='مضاعف الحجم';
// **SHOW AT ALL ZOOM LEVELS** (Task 705). A Text object is authored content, so it ships exempt
// from the labeling threshold and this switch is how a note is made to fade out with the generated
// labels instead. Unticking it is the only way a Text object has ever hidden because of the zoom.
$ec_lang['lpn_field_text_all_zoom']='إظهار عند كل مستويات التكبير';
$ec_lang['lpn_field_text_all_zoom_tip']='أبقِ هذا النص على الرسم مهما صغّرت العرض. ألغِ التحديد لإخفاء النص مع التسميات الأخرى متى اتسع العرض عن عتبة وضع التسميات المضبوطة تحت الخريطة.';
$ec_lang['lpn_tool_labels']='التسميات';
$ec_lang['lpn_labels_heading_node']='تسميات العقد';
$ec_lang['lpn_labels_heading_link']='تسميات الروابط';
// "Apply to all" beside each ID prefix (ROADMAP Task 345): an ID prefix normally governs only the assets
// you draw from now on, and this is the way to say "I meant the ones already here". {n} and
// {skipped} are whole numbers; {prefix} is the text the user typed.
$ec_lang['lpn_settings_apply_to_all']='تطبيق على الكل';
$ec_lang['lpn_settings_apply_to_all_tip']='يُستبدل ببادئة المعرّف في كل عنصر من هذا النوع مرسوم بالفعل هذا النص. يحتفظ كل عنصر بالرقم الذي في آخر معرّفه. يُترك المعرّف الذي لا ينتهي برقم كما هو.';
$ec_lang['lpn_confirm_apply_prefix']='هل تريد إعادة تسمية {n} من العناصر لتبدأ معرّفاتها بـ {prefix}؟ يحتفظ كل عنصر بالرقم الذي في آخر معرّفه.';
$ec_lang['lpn_prefix_applied']='العناصر المعاد تسميتها: {n}. العناصر التي لم تتغير: {skipped}.';
$ec_lang['lpn_labels_suffix_gradient_tip']='نص يُضاف بعد تدرّج فقدان الضغط في تسميات الخريطة. لا تدخل علامة النسبة المئوية هنا. تُضاف تلقائياً عندما تكون الوحدات نسبة مئوية.';
$ec_lang['lpn_labels_separator']='نص بين القيم';
$ec_lang['lpn_labels_separator_tip']='نص بين خاصية والتي تليها في التسمية. مسافة بشكل افتراضي.';
// The Drop column in the Labels box (ROADMAP Task 397; inverted by Task 445). Both tips say "1 is
// dropped first", because that one sentence is what the two columns share; what differs is WHAT the
// number orders, and each tip says which. Kept plain and short: these sit on a small box in a
// crowded row. 'lpn_labels_priority' is the term of art and is used only inside the two tips now --
// the column itself is headed by the word below.
$ec_lang['lpn_labels_priority']='ترتيب الإسقاط';
// Edited by TGH 2026-09-07
// NAMES ALL THREE RULES, because they are not settable and so the tip is the only place a user can
// learn them (Tom, 2026-08-16). His own draft of this sentence said "lowest flow"; a flow is a link
// value and this box is on a node row, so it reads as demand here.
// Edited by TGH 2026-09-07
$ec_lang['lpn_labels_priority_node_tip']='الترتيب الذي تُسقَط به القيم عندما لا تتسع التسمية. تُسقَط القيمة المرقّمة 1 أولاً. عندما تبقى قيمة واحدة وتظل تسميتان متداخلتين، تُخفى إحداهما: التي طلبها أقل، أو ضغطها أقرب إلى منتصف المدى، أو منسوبها أو علوها أقرب رقمياً إلى قيم العقد المجاورة.';
// Column headings for the Labels box rows. Short because they sit over boxes 3.5 to 4.5 em wide, and
// the row's own field name is the wide column beside them.
$ec_lang['lpn_labels_col_before']='قبل';
$ec_lang['lpn_labels_col_after']='بعد';
$ec_lang['lpn_labels_col_decimals']='الخانات العشرية';
// ---- R-326..R-334 (2026-09-26): Show order, Use units, the customer Drop column, the new rows ----
// "Show" heads the Show order column beside Drop (Tom, R-329: "I don't like that ID needs to
// display first, but also may need to drop first."). As short as "Drop" and for the same reason:
// it heads a box about three characters wide, and its tip carries the whole meaning.
$ec_lang['lpn_labels_show_tip']='الترتيب الذي تظهر فيه القيم على تسمية. تأتي القيمة المرقّمة 1 أولاً: في أعلى تسمية مكدَّسة، وفي بداية تسمية على سطر واحد.';
// Tom's own words for the control (R-331: "a code or a toggle to 'Use units' for the After string").
// It heads a narrow column and names each row's tick box.
$ec_lang['lpn_labels_use_units']='استخدام الوحدات';
$ec_lang['lpn_labels_use_units_tip']='حدّد لإظهار الوحدة في مربع بعد وعلى التسمية، ولتحديثها عند تغيّر الوحدات. ألغِ التحديد لإدخال نص بعد مخصص.';
// EPANET's own name for a link's starting state, beside the Status row, which is the run's answer.
$ec_lang['lpn_labels_init_status']='الحالة الابتدائية';
// The Symbology index, reworked (Tom, R-333: "Node labels, Node colors, Link labels, Link colors,
// Customer"). The two label entries reuse lpn_labels_heading_node/_link.
$ec_lang['lpn_settings_sym_node_colors']='ألوان العُقَد';
$ec_lang['lpn_settings_sym_link_colors']='ألوان الروابط';
$ec_lang['lpn_field_id']='المعرّف';
$ec_lang['lpn_backdrop_menu']='صورة خلفية…';
$ec_lang['lpn_backdrop_add']='إضافة';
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
$ec_lang['lpn_backdrop_scale']='معايرة بالنقر';
$ec_lang['lpn_backdrop_scale_entry']='معايرة بملف الإسناد الجغرافي أو بحجم البكسل الواحد على الخريطة';
// Scale FROM CURRENT, about a picked point (Tom, 2026-08-16). The relative sibling of the two
// absolute scale commands above: it changes the size by a factor and holds one point still, which
// is what the last stage of fitting an aerial photograph actually needs.
$ec_lang['lpn_backdrop_scale_from']='تحجيم من الحجم الحالي، حول نقطة تختارها';
$ec_lang['lpn_backdrop_scale_from_prompt1']='حدّد النقطة على الصورة الخلفية التي يجب أن تبقى في مكانها.';
$ec_lang['lpn_backdrop_scale_from_prompt2']='التحجيم من حجمها الحالي. 1 يبقيها كما هي، 1.1 يكبّرها 10٪، 0.9 يصغّرها 10٪.';
$ec_lang['lpn_backdrop_scale_entry_prompt']='أدخل حجم البكسل الواحد على الخريطة، أو الصق المحتوى الكامل لملف الإسناد الجغرافي الخاص بالصورة';
$ec_lang['lpn_backdrop_scale_entry_bad']='اكتب رقماً واحداً لحجم البكسل الواحد على الخريطة، أو الصق كل الأسطر الستة لملف الإسناد الجغرافي.';
$ec_lang['lpn_backdrop_wld_bad']='يقوم ملف الإسناد الجغرافي هذا بتدوير الصورة أو عكسها أو تمديدها بشكل غير متساوٍ. يمكن للخريطة فقط تحريك الصورة وتغيير حجمها بنفس المقدار في كلا الاتجاهين، لذلك لم يُستخدم الملف.';
$ec_lang['lpn_backdrop_unreadable']='لا يستطيع متصفحك عرض هذه الصورة. احفظها بصيغة PNG أو JPEG ثم أضفها من جديد.';
$ec_lang['lpn_backdrop_position']='نقل';
$ec_lang['lpn_backdrop_remove']='إزالة';
$ec_lang['lpn_backdrop_remove_confirm']='هل تريد إزالة الصورة الخلفية؟';
// **THE WORLD MAP BEHIND A GRID DRAWING** (Task 646). Tom's own sentence is the tip, because the
// point of these rows is that the project's own numbers are untouched, which is the whole of what
// separates this from the placement wizard that converts a project.
// **ONE ROW WITH A SUBMENU, BUILT TO MATCH Background image** (Tom, 2026-09-18: *"Change Map,
// Custom georeference to Map, World map... (to be parallel with Background image). And can it have
// a submenu with Attach (at top), Move, Scale by picking, Scale from the current size..., Detach,
// similar to the Background map submenu."*). The two rows this replaces named the WIZARD and named
// the UNDOING of it, which is a pair of commands rather than a thing; a picture behind the drawing
// and a map behind the drawing are the same kind of thing to a reader, so they read the same way.
$ec_lang['lpn_map_attach_menu']='خريطة العالم…';
$ec_lang['lpn_map_attach_tip']='أرفق خريطة العالم بهذا المشروع دون تغييره بأي طريقة أخرى.';
$ec_lang['lpn_map_attach_add']='إرفاق';
$ec_lang['lpn_map_attach_readjust']='إعادة الضبط';
$ec_lang['lpn_map_attach_readjust_tip']='العودة إلى الخطوة 2 من عملية إرفاق الخريطة.';
$ec_lang['lpn_map_attach_scale_from']='تغيير الحجم من الحجم الحالي…';
$ec_lang['lpn_map_attach_scale_from_prompt']='غيّر حجم الخريطة من حجمها الحالي، حول منتصف رسمك. 1 يبقيها كما هي، و1.1 تجعلها أكبر بنسبة 10%، و0.9 تجعلها أصغر بنسبة 10%.';
$ec_lang['lpn_map_attach_scale_from_bad']='أدخل رقماً واحداً أكبر من الصفر.';
$ec_lang['lpn_map_attach_scale_from_done']='أُعيد تحديد حجم الخريطة، ورسمك وكل إحداثي فيه بقي تماماً كما كان.';
$ec_lang['lpn_map_attach_none']='لا توجد خريطة عالم مرفقة بهذا المشروع بعد. استخدم الخريطة، خريطة العالم، إرفاق أولاً.';
$ec_lang['lpn_map_attach_remove']='فصل';
$ec_lang['lpn_map_attach_remove_tip']='افصل خريطة العالم. لا يؤثر ذلك في الشبكة.';
$ec_lang['lpn_map_attach_done']='أصبحت خريطة العالم الآن خلف رسمك، ومشروعك لم يتغيّر. استخدم الخريطة، خريطة العالم، فصل لإزالتها مرة أخرى.';
// Edited by TGH 2026-10-07
$ec_lang['lpn_map_attach_removed']='فُصلت خريطة العالم، ولا تتأثر الشبكة.';
// **THE CUSTOM GEOREFERENCE WIZARD, IN TOM'S OWN THREE STEPS** (2026-09-18, and
// dev/tom-coordinate-vocabulary-2026-09-16.md). Georeferencing here means attaching the world map,
// never converting a coordinate, so every sentence below says what stays still as well as what
// moves: the drawing does not move, the ground does.
$ec_lang['lpn_mapgeo_intro']='الرسم على خريطة العالم كله، في المحيط عند خط العرض صفر وخط الطول صفر. ابحث عن موقع المشروع أولاً: حرّك الخريطة خلف الرسم وكبّرها أو صغّرها، أو ابحث عن اسم مكان، أو أدخل خط عرض وخط طول. الرسم نفسه لا يتحرك.';
$ec_lang['lpn_mapgeo_step1']='الخطوة 1 من 2: تحديد موقع المشروع';
$ec_lang['lpn_mapgeo_step2']='الخطوة 2 من 2: لائم الخريطة خلف رسمك';
$ec_lang['lpn_mapgeo_hint1']='حرّك الخريطة خلف رسمك وكبّرها أو صغّرها، أو ابحث عن مكان، أو أدخل خط عرض وخط طول. ثم اضغط ضع تقريباً.';
$ec_lang['lpn_mapgeo_readjust_intro']='الرسم حيث وضعته آخر مرة. لنقله إلى مكان آخر، حرّك الخريطة خلف الرسم وكبّرها أو صغّرها، أو ابحث عن اسم مكان، أو أدخل خط عرض وخط طول. الرسم نفسه لا يتحرك.';
$ec_lang['lpn_mapgeo_hint2']='اسحب في أي مكان لتحريك الخريطة تحت رسمك. يبقى رسمك وكل إحداثي فيه في مكانه تماماً. اضغط إسناد جغرافي هنا عندما تكون الخريطة صحيحة.';
$ec_lang['lpn_mapgeo_gestures']='يحرّك التكبير الرسم والخريطة معاً، لإظهار مدى انطباقهما. أما السحب فيحرّك الخريطة فقط.';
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
$ec_lang['lpn_mapgeo_dial_turn']='تدوير الخريطة';
$ec_lang['lpn_mapgeo_dial_turn_read']='{d} درجة';
$ec_lang['lpn_mapgeo_dial_size']='حجم الخريطة';
$ec_lang['lpn_mapgeo_dial_size_read']='{f} ضعف';
$ec_lang['lpn_mapgeo_dial_help']='حرّك الشريطين، أو أدخل أرقاماً في المربعين فوقهما، لتكبير الخريطة أو تصغيرها وتدويرها. منتصف كل شريط يحتفظ بالملاءمة من الخطوة 1، لذا فالحجم 1 والدوران 0 يعنيان عدم التغيير. تعمل مفاتيح الأسهم على كليهما.';
$ec_lang['lpn_mapgeo_place']='ضع تقريباً';
$ec_lang['lpn_mapgeo_finish']='إسناد جغرافي هنا';
$ec_lang['lpn_mapgeo_cancelled']='استُعيد موضع الخريطة السابق، ولم يُحرَّك الرسم.';
$ec_lang['lpn_mapgeo_locked']='أنهِ بزر إسناد جغرافي هنا، أو اضغط إلغاء، قبل تبديل المشاريع أو الحفظ. لا تزال خريطة العالم قيد الوضع.';
$ec_lang['lpn_backdrop_scale_prompt1']='حدّد نقطتين على الصورة الخلفية، مثل طرفي مقياس رسم. ثم أدخل المسافة الحقيقية بينهما.';
$ec_lang['lpn_backdrop_scale_prompt2']='المسافة الحقيقية بين النقطتين';
// Tom's own wording, 2026-08-16. "Base point" is the drafting term and it is what the second step
// then has a destination FOR; "any point on the background image" did not say that the two steps are
// one move. The second names the panel it is about to show, so the alert and the panel read as one
// step rather than two.
$ec_lang['lpn_backdrop_position_prompt1']='حدّد نقطة الأساس (على الصورة) للنقل.';
$ec_lang['lpn_backdrop_position_prompt2']='اختر طريقة تحديد نقطة الوجهة، ثم اضغط متابعة.';
// The standing "you are in the middle of something" bar, shown while a background-image scale or
// move is waiting for a click. It carries the only visible way out of that state.
$ec_lang['lpn_backdrop_busy']='جارٍ تعديل الصورة الخلفية.';
$ec_lang['lpn_backdrop_target_label']='حرّك تلك النقطة إلى:';
$ec_lang['lpn_backdrop_target_node']='عقدة';
$ec_lang['lpn_backdrop_target_free']='أي نقطة على الخريطة';
$ec_lang['lpn_backdrop_target_coords']='إحداثيات تكتبها';
$ec_lang['lpn_backdrop_coords_prompt']='أدخل الإحداثيات X,Y التي يجب أن تنتقل إليها تلك النقطة';
$ec_lang['lpn_backdrop_continue']='متابعة';
// "Settings" rather than Tools -> Options (Windows) or Preferences (Mac): nobody has ever settled
// this one, and of the three, Settings is the word a person is most likely to look for first.
// One key for the toolbar button, the Project menu row and the Settings box's own title (Task 699).
$ec_lang['lpn_tool_settings']='الإعدادات';
$ec_lang['lpn_settings_show_titles']='إظهار عناوين الصفحة';
// Edited by TGH 2026-09-07
// The link that rides on the headings themselves (Tom's 2026-09-08 worklist). It throws the switch AND opens the
// box at the row that holds it, so the way back is learned in the same gesture.
$ec_lang['lpn_hide_titles']='إخفاء هذه العناوين';
// The Settings row that turns the selection bubble back on. Its sibling checkbox lives in the
// bubble and reads 'Show this'; this one has to name what it is talking about.
$ec_lang['lpn_settings_area_hint']='إظهار مساعدة التحديد';
$ec_lang['lpn_settings_area_hint_tip']='أظهر المطالبة فوق الخريطة التي تبيّن الخطوة التالية أثناء تحديد منطقة.';
$ec_lang['lpn_settings_hover_card']='إظهار كل الخصائص عند التمرير';
$ec_lang['lpn_settings_hover_card_tip']='ضع المؤشر على عقدة أو رابط أو مشترك لرؤية كل خصائصه مُنسَّقة كما هي محددة في الإعدادات، بأي مقياس، سواء اتسعت لها التسمية على الخريطة أم لا. هذا إعداد لهذا المتصفح، لا للمشروع.';
// Task 805 (Tom, 2026-10-15, R-396: "It would be good to be able to hide the amber override
// indicators from the map. Maybe a Map, Clean map button is a good idea after all"). The rings'
// own switch, in Settings, Map and page, Page; and the Map menu row that hides them with the
// controls over the drawing. Both are browser settings.
$ec_lang['lpn_settings_override_marks']='إظهار علامات التجاوز على الخريطة';
$ec_lang['lpn_settings_override_marks_tip']='يُظهر الحلقة الكهرمانية على العنصر الذي له تجاوز في السيناريو المفتوح، والحلقة الرمادية المتقطعة على العنصر الذي يرث تجاوزاً. وتعلّم لوحة الجداول التجاوزات في الحالتين. وتخفي الخريطة، تنظيف الخريطة الحلقات ما دامت معلَّمة. هذا إعداد لهذا المتصفح، لا للمشروع.';
$ec_lang['lpn_clean_map']='تنظيف الخريطة';
$ec_lang['lpn_clean_map_tip']='معلَّم: تُخفى أزرار التكبير، وزر الخريطة الشارعية والقمر الصناعي، وسطر الوضع، والرسائل وزر الرسائل، وزر الملاحظات، وحلقات التجاوز. ممسوح: تُعرض. ولا تبقى على الخريطة إلا الرسالة التي تقول إن تشغيلاً لم يعطِ جواباً. وتُحفظ الرسائل المخفية، وتعرضها الرسائل من جديد حين يُمسح هذا. هذا إعداد لهذا المتصفح، لا للمشروع.';
$ec_lang['lpn_settings_theme']='السمة';
$ec_lang['lpn_settings_theme_tip']='اختر مظهر الصفحة: ألوانها، وفي بعض السمات أشكالها وخطها. تعرض كل بطاقة السمة على هذه الصفحة قبل اختيارها. يتبع النظام إعدادات الجهاز. وتتبع الخريطة السمة على الشاشة أيضاً؛ أما الصفحات المطبوعة ولقطات الشاشة والملفات المصدَّرة فترسم دائماً بالسمة الفاتحة. هذا إعداد لهذا المتصفح، لا للمشروع.';
$ec_lang['lpn_theme_system']='النظام';
$ec_lang['lpn_theme_light']='فاتحة';
$ec_lang['lpn_theme_dark']='داكنة';
$ec_lang['lpn_settings_id_prefixes']='بادئات المعرّفات';
// NEVER "Starting values" (Tom, 2026-08-19: "The problem is that it's misleading"). These are what
// a NEW asset is created with; "starting" reads as the initial condition of a run, which on a
// page that now has a duration and a clock is a different thing entirely -- and a tank really does
// have one. The heading is the bare word because it sits inside the "New assets" section; the
// three push strings below it stopped saying "starting values" in sprint 438's Wave 0, which found
// them still carrying the rejected wording.
$ec_lang['lpn_settings_defaults']='قيم الإنشاء';
$ec_lang['lpn_settings_defaults_note']='تُستخدم للعناصر التي تنشئها من الآن فصاعداً. لا تتغيّر العناصر الموجودة.';
$ec_lang['lpn_settings_push_note']='تُطبَّق فقط الخصائص التي تظهر تسمياتها الآن.';
$ec_lang['lpn_settings_push_btn']='تطبيق قيم العناصر الجديدة هذه على جميع العناصر الموجودة';
$ec_lang['lpn_push_confirm']='هل تريد استبدال هذه الخصائص في كل عنصر موجود بالقيم المضبوطة الآن للعناصر الجديدة؟ ستُستبدل القيم التي أدخلتها. يمكن التراجع عن هذا.';
$ec_lang['lpn_push_properties']='الخصائص:';
$ec_lang['lpn_push_assets']='العقد والأنابيب:';
$ec_lang['lpn_push_none_displayed']='لا تظهر أي قيمة ابتدائية كتسمية الآن، فلا يوجد ما يُطبَّق. فعّل تسميات الخصائص التي تريدها في لوحة التسميات، ثم حاول مرة أخرى.';
$ec_lang['lpn_push_nothing']='لا يملك أي عنصر موجود أياً من الخصائص التي يجري تطبيقها.';
$ec_lang['lpn_push_no_change']='يملك كل عنصر هذه القيم بالفعل، فلن يتغيّر شيء.';
// ---- Custom properties (ROADMAP Task 636) ----
// A field the user invents, designed one row at a time in Settings > Assets, and then carried by
// every asset kind the row applies to. The key a document stores is ALWAYS namespaced, so a custom
// property can never collide with a built-in field; the visible key is what the reader types and
// the prefix is added for them.
$ec_lang['lpn_settings_custom_props']='خصائص مخصصة';
// **THE HEADING'S OWN TIP, AND IT IS TOM'S SENTENCE** (2026-09-13, revision 1 of eleven): it says
// what a custom property is FOR and that it behaves like every other property, which is the whole
// of what a reader needs before opening the design table.
$ec_lang['lpn_settings_custom_props_note']='خصائص يعرّفها المستخدم. تُخزَّن مع المشروع والسيناريوهات كسائر الخصائص الأخرى.';
$ec_lang['lpn_cp_design']='تصميم';
$ec_lang['lpn_cp_design_tip']='صف واحد لكل خاصية مخصصة، ويُفتح كل صف ليعرض: المفتاح، التسمية، ينطبق على، التحقق كـ، سماح أو تقييد، حقل الأحرف الذي يسميه ذلك الاختيار، الحد الأدنى للطول، الحد الأقصى للطول، الحد الأدنى، الحد الأقصى.';
$ec_lang['lpn_cp_add']='إضافة خاصية مخصصة';
$ec_lang['lpn_cp_add_tip']='يضيف صفاً إلى جدول التصميم ويفتحه للتحرير.';
$ec_lang['lpn_cp_remove_tip']='يزيل هذه الخاصية المخصصة من قائمة الخصائص المخصصة. تبقى القيم المدخلة بالفعل في العناصر محفوظة في المشروع، وتعود إذا عُرِّفت خاصية بالمفتاح نفسه مرة أخرى.';
$ec_lang['lpn_cp_none']='لم تُصمَّم أي خاصية مخصصة بعد.';
$ec_lang['lpn_cp_unnamed']='غير مسمّاة بعد';
// **EVERY COLUMN TIP LEADS WITH THE NAME OF ITS COLUMN** (Tom, 2026-09-13, revision 4). The heading
// above it is truncated to keep twenty rows readable at once, so the tip is the only place the
// full name of the column is ever written out.
$ec_lang['lpn_cp_key']='المفتاح';
$ec_lang['lpn_cp_key_tip']='المفتاح: تُخزَّن الخاصية تحت هذا الاسم. لا يُسمح بالمسافات، وتُضاف بادئة تلقائياً حتى لا يتعارض مفتاحك أبداً مع حقل مدمج.';
$ec_lang['lpn_cp_label']='التسمية';
$ec_lang['lpn_cp_label_tip']='التسمية: تظهر في صندوق الخصائص، وفي البحث، وفي رأس عمود الجدول.';
$ec_lang['lpn_cp_applies']='ينطبق على';
$ec_lang['lpn_cp_applies_tip']='ينطبق على: قائمة بادئات معرّفات مفصولة بفواصل للعناصر التي تستخدم هذه الخاصية، مثل J,L,R.';
$ec_lang['lpn_cp_validate']='التحقق كـ';
$ec_lang['lpn_cp_validate_tip']='التحقق كـ: يحدد هذا شكل القيمة الصحيحة. تقرأ قواعد حالة الأحرف الأبجدية الإنجليزية فقط، وهذا قيد معلن. اختر عدم التحقق لقبول أي شيء.';
$ec_lang['lpn_cp_restrict']='تقييد هذه الأحرف';
$ec_lang['lpn_cp_restrict_tip']='تقييد هذه الأحرف:';
$ec_lang['lpn_cp_allow_tip']='السماح بهذه الأحرف فقط:';
$ec_lang['lpn_cp_characters_tip']='يعني "@" أي حرف؛ ويعني "#" أي رقم، ويجب إدراج "-" و"." و"," بشكل منفصل إذا كانت مسموحاً بها؛ ويجب أن تقع أي أحرف مسافة بيضاء بين أحرف أخرى.';
$ec_lang['lpn_cp_restrict_mode']='سماح أو تقييد';
$ec_lang['lpn_cp_restrict_mode_tip']='سماح أو تقييد: الأحرف المعطاة إما أن تكون الوحيدة التي يجوز أن تستخدمها القيمة أو تلك التي لا يجوز أن تستخدمها.';
$ec_lang['lpn_cp_restrict_allow']='السماح بهذه الأحرف فقط';
$ec_lang['lpn_cp_minlength']='الحد الأدنى للطول';
$ec_lang['lpn_cp_minlength_tip']='الحد الأدنى للطول: يُعلَّم أي إدخال أقصر منه. استخدمه لإيجاد الإدخالات الفارغة وغير المكتملة.';
$ec_lang['lpn_cp_length']='الحد الأقصى للطول';
$ec_lang['lpn_cp_length_tip']='الحد الأقصى للطول: يُعلَّم أي إدخال أطول من ذلك.';
$ec_lang['lpn_cp_low']='الحد الأدنى';
$ec_lang['lpn_cp_low_tip']='الحد الأدنى: هذه أصغر قيمة تتوقعها. تُقارَن الأرقام كأرقام والنص بالترتيب الأبجدي.';
$ec_lang['lpn_cp_high']='الحد الأقصى';
$ec_lang['lpn_cp_high_tip']='الحد الأقصى: هذه أكبر قيمة تتوقعها. تُقارَن الأرقام كأرقام والنص بالترتيب الأبجدي.';
$ec_lang['lpn_cp_val_none']='عدم التحقق';
// **TWO NUMERIC TYPES, TOLD APART BY THE DECIMAL MARK** (Tom, 2026-09-13, revision 11: *"make
// Number into 'Number .', and add also a 'Number ,'"*). The separator is shown rather than named,
// so the option reads the same in every language this suite ships in.
$ec_lang['lpn_cp_val_number']='رقم .';
$ec_lang['lpn_cp_val_number_comma']='رقم ,';
$ec_lang['lpn_cp_val_integer']='عدد صحيح';
$ec_lang['lpn_cp_val_upper']='أحرف كبيرة بالكامل';
$ec_lang['lpn_cp_val_camel']='camelCase';
$ec_lang['lpn_cp_val_pascal']='PascalCase';
$ec_lang['lpn_cp_val_snake']='snake_case';
$ec_lang['lpn_cp_val_hyphen']='hyphen-case';
// **A VALUE THAT BREAKS ITS OWN DESIGN IS FLAGGED AND KEPT** (Tom, 2026-09-13). Tightening a limit
// is a way of asking a question about the data, so nothing is ever cleared or refused: the value
// stays exactly as it was typed and says what is wrong with it.
$ec_lang['lpn_cp_flag']='{label}: {reason} تُحفَظ القيمة تماماً كما كتبتها.';
$ec_lang['lpn_valwarn_diameter']='يقع قطر الأنبوب أو الصمام عادةً بين {min} و{max} {unit}. تحقق من الرقم ومن وحدة القطر.';
$ec_lang['lpn_valwarn_hw']='تقع قيمة C لهيزن-وليامز عادةً بين {min} و{max}. غالباً ما يكون الرقم خارج هذا النطاق خشونة مقصودة لطريقة احتكاك أخرى.';
$ec_lang['lpn_valwarn_manning']='يقع معامل n لمانينغ عادةً بين {min} و{max}. غالباً ما يكون الرقم خارج هذا النطاق خشونة مقصودة لطريقة احتكاك أخرى.';
$ec_lang['lpn_valwarn_dw']='تكون خشونة دارسي-فايسباخ عادةً أكبر من 0 وحتى {max} {unit} على الأكثر. غالباً ما يكون الرقم الأكبر قيمة C لهيزن-وليامز أو معامل n لمانينغ.';
$ec_lang['lpn_valwarn_positive']='لا يقبل EPANET الصفر أو الرقم السالب هنا.';
$ec_lang['lpn_valwarn_negative']='لا يقبل EPANET رقماً سالباً هنا.';
$ec_lang['lpn_valwarn_tank_levels']='لا يقبل EPANET هذا الصهريج. يجب ألا يزيد أدنى عمق للماء على عمق الماء، وألا يزيد عمق الماء على أقصى عمق للماء.';
$ec_lang['lpn_cp_bad_number']='هذه القيمة ليست رقماً كما تتطلب هذه الخاصية.';
$ec_lang['lpn_cp_bad_integer']='هذه القيمة ليست عدداً صحيحاً كما تتطلب هذه الخاصية.';
$ec_lang['lpn_cp_bad_case']='هذه القيمة ليست بأحرف كبيرة بالكامل كما تتطلب هذه الخاصية.';
$ec_lang['lpn_cp_bad_chars']='تستخدم هذه القيمة حرفاً لا تسمح به هذه الخاصية.';
$ec_lang['lpn_cp_bad_space']='يُسمح بالمسافة البيضاء بين أحرف أخرى فقط.';
$ec_lang['lpn_cp_bad_minlength']='هذه القيمة أقصر مما تسمح به هذه الخاصية.';
$ec_lang['lpn_cp_bad_length']='هذه القيمة أطول مما تسمح به هذه الخاصية.';
$ec_lang['lpn_cp_bad_low']='هذه القيمة أقل من الحد الأدنى لهذه الخاصية.';
$ec_lang['lpn_cp_bad_high']='هذه القيمة أعلى من الحد الأقصى لهذه الخاصية.';
$ec_lang['lpn_cp_key_needed']='أعطِ هذه الخاصية المخصصة مفتاحاً بلا مسافات.';
$ec_lang['lpn_cp_key_taken']='خاصية مخصصة أخرى تستخدم هذا المفتاح بالفعل.';
// ---- Scenarios (ROADMAP Task 184) ----
// A project holds one drawing and a list of scenarios. Base is the drawing itself; every other
// scenario is nothing but a set of values of its own, laid over Base.
// "Own values", not "overrides": the readout sits in an 11px status strip beside the units, and the
// question it answers is how much of this scenario is its own rather than inherited.
$ec_lang['lpn_scenario_label']='سيناريو';
$ec_lang['lpn_scenario_base']='الأساس';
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
$ec_lang['lpn_scenario_overrides']='عدد التجاوزات';
// ROADMAP Task 512. The amber ring was designed, correct, and silent: two independent users read it
// as a stuck highlight they could not turn off. These two strings are the ring's own explanation and
// the readout's, so neither requires clicking the element to find out what is going on.
// {name} is the active scenario's display name -- the ring is a fact about WHICH SCENARIO is
// showing, not a state of the element, and naming the scenario is what makes that recoverable.
$ec_lang['lpn_scenario_mark_tip']='تعني الحلقة الكهرمانية أن لهذا العنصر تجاوزاً في السيناريو {name}.';
$ec_lang['lpn_scenario_mark_inh_tip']='تعني الحلقة الرمادية المتقطعة أن السيناريو {name} يرث تجاوزاً لهذا العنصر من السيناريو الأصل أو البديل.';
$ec_lang['lpn_scenario_overrides_tip']='يُعلَّم كل تجاوز على الخريطة بحلقة كهرمانية. انتقل إلى {base} أو إلى سيناريو أصل آخر لرؤية الرسم بدونها.';
$ec_lang['lpn_scenario_menu']='السيناريوهات';
$ec_lang['lpn_scenario_tip']='مجموعة القيم التي يعرضها الرسم وتحلّها الصفحة الآن. انقر للتبديل بين السيناريوهات، أو لإضافة سيناريو أو إعادة تسميته أو حذفه.';
$ec_lang['lpn_scenario_new']='سيناريو جديد…';
$ec_lang['lpn_scenario_new_name']='سيناريو {n}';
$ec_lang['lpn_scenario_prompt_name']='اسم هذا السيناريو';
$ec_lang['lpn_scenario_rename']='إعادة تسمية السيناريو…';
$ec_lang['lpn_scenario_delete']='حذف السيناريو';
$ec_lang['lpn_scenario_delete_ask']='هل تريد حذف السيناريو {name}؟ لا يتغير الرسم نفسه.';
$ec_lang['lpn_scenario_delete_goes']='تُحذف معه تجاوزاته ({n}).';
$ec_lang['lpn_scenario_delete_stays']='تبقى في المشروع هذه البدائل التي يستخدمها: {list}.';
$ec_lang['lpn_scenario_delete_has_children']='لا يمكن حذف السيناريو {name} لأن له سيناريوهات فرعية: {list}. احذفها أولاً، أو انقلها إلى أصل آخر.';
// Edited by TGH 2026-09-07
// "Base scenario", not bare "Base" -- an ENGLISH fix, so this needs no _syn either. This is the one
// place the polysemy genuinely bites: here the word sits beside a NUMBER, in a field popup with no
// scenario dropdown nearby to frame it, which is exactly the reading that invites "base amount".
// The dropdown keeps the short name (lpn_scenario_base); only the exposed use is disambiguated.
// Same label-versus-sentence distinction that decided the eigenvalue fixes in sprint 316.
$ec_lang['lpn_scenario_deactivated']='يُستثنى {id} من الشبكة في {scenario}. يبقى في الرسم وفي السيناريوهات الأخرى.';
$ec_lang['lpn_scenario_delete_in_base']='لإزالته من الرسم، احذفه في السيناريو {base}.';
$ec_lang['lpn_scenario_only_deleted']='حُذف {id}. كان جزءاً من {scenario} فقط.';
$ec_lang['lpn_scenario_delete_blocked']='لم يُحذف {id}، لأن الرابط {link} ينتهي عنده، وهذا الرابط موجود أيضاً خارج {scenario}. لحذفهما معاً، احذفهما في السيناريو {base}.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_scenario_basic']='الوضع الأساسي';
$ec_lang['lpn_scenario_basic_tip']='معلَّم: تُخفى البدائل وتكون تلقائية، ويعرض كل سيناريو تجاوزاته على أنها له وحده، وتكون كل السيناريوهات الجديدة فرعية للسيناريو الأساس؛ ويعرض مدير السيناريوهات قائمة بالسيناريوهات، ولا يُعرض جدول السيناريوهات. ممسوح: يعرض مدير السيناريوهات شجرته ويُعرض جدول السيناريوهات، ويمكن مشاركة البدائل بين السيناريوهات. يُعطَّل الوضع الأساسي حين يكون في المشروع علاقات بين سيناريوهات وبدائل لا يستطيع الوضع الأساسي عرضها.';
$ec_lang['lpn_scenario_basic_misfit']='في هذا المشروع علاقات بين سيناريوهات وبدائل لا تتوافق مع الوضع الأساسي للسيناريوهات، فالوضع الأساسي معطَّل.';
$ec_lang['lpn_scenario_basic_misfit_base']='يستخدم سيناريو الأساس بديلاً غير الأساس.';
$ec_lang['lpn_scenario_copy']='نسخ السيناريو';
$ec_lang['lpn_scenario_copy_tip']='ينسخ السيناريو المفتوح وتجاوزاته، ويفتح النسخة.';
$ec_lang['lpn_scenario_copy_off']='يعمل نسخ السيناريو في الوضع الأساسي. ومع إيقاف الوضع الأساسي، أضف سيناريو واختر بدائله في جدول السيناريوهات.';
$ec_lang['lpn_sm_title']='مدير السيناريوهات';
$ec_lang['lpn_sm_menu']='مدير السيناريوهات…';
$ec_lang['lpn_pane_tab_scenarios']='السيناريوهات';
$ec_lang['lpn_sm_col_parent']='الأصل';
$ec_lang['lpn_sm_add_child']='إضافة عنصر فرعي';
$ec_lang['lpn_sm_add_base']='إضافة أساس';
$ec_lang['lpn_sm_add_base_tip']='يضيف سيناريو أساس آخر. يبدأ نسخة من الأساس، ببدائله الخاصة، ولا تغيّره التعديلات اللاحقة على الأساس.';
$ec_lang['lpn_sm_add_base_alt_tip']='يضيف بديل أساس آخر. يبدأ نسخة من قيم الأساس في هذه الفئة، ولا تغيّره التعديلات اللاحقة على الأساس.';
$ec_lang['lpn_sm_delete']='حذف العنصر المحدد. لا يُحذف عنصر قيد الاستخدام.';
$ec_lang['lpn_sm_base_kept']='لا يُحذف أساس الشجرة. أما أساس آخر أُضيف بإضافة أساس فيُحذف حين لا يستخدمه شيء.';
$ec_lang['lpn_sm_rename']='إعادة تسمية';
$ec_lang['lpn_sm_rename_alts_ask']='هل تريد إعادة تسمية البدائل المتساوية الاسم؟';
$ec_lang['lpn_sm_make_current']='جعله الحالي';
// Tips on greyed Scenario manager commands, saying why they are greyed (Perry, 2026-10-11).
$ec_lang['lpn_sm_current_already']='هذا السيناريو هو السيناريو الحالي أصلاً.';
$ec_lang['lpn_sm_none_selected']='حدّد عنصراً في الشجرة أولاً.';
$ec_lang['lpn_sm_base_named']='لا تُعاد تسمية أساس الشجرة.';
$ec_lang['lpn_sm_merge_up']='دمج إلى الأعلى';
$ec_lang['lpn_sm_merge_up_tip']='ينقل تجاوزات البديل المحدد إلى بديل فوقه في الشجرة. ويرث البديل المحدد عندئذ تلك القيم.';
$ec_lang['lpn_sm_merge_up_root']='لا شيء فوق بديل الأساس ليُدمج فيه.';
$ec_lang['lpn_sm_merge_none']='لا تجاوزات في البديل {name} ليُدمج.';
$ec_lang['lpn_sm_merge_pick']='دمج تجاوزات {name} في أي بديل؟ يُدرج أصله أولاً.';
$ec_lang['lpn_sm_merge_ask']='هل تريد نقل تجاوزات {name} ({n}) إلى الأعلى في {target}؟ وبعد ذلك يرثها بدلاً من أن يتجاوزها. يمكنك التراجع عن هذا.';
$ec_lang['lpn_sm_merge_skipped']='{between} يتجاوز هذه القيم أيضاً. فيُتخطى ولا يتغير، وعليه سيقرأها {name} من {between} لا من {target}:';
$ec_lang['lpn_sm_merge_line']='{asset}: {property}';
$ec_lang['lpn_sm_copy_up']='نسخ إلى الأعلى';
$ec_lang['lpn_sm_copy_up_tip']='ينسخ تجاوزات البديل المحدد إلى بديل فوقه في الشجرة. ويحتفظ البديل المحدد بتجاوزاته.';
$ec_lang['lpn_sm_copy_up_root']='لا شيء فوق بديل الأساس لينسخ إليه.';
$ec_lang['lpn_sm_copy_none']='لا تجاوزات في البديل {name} لتُنسخ.';
$ec_lang['lpn_sm_copy_pick']='نسخ تجاوزات {name} إلى أي بديل؟ يُدرج أصله أولاً.';
$ec_lang['lpn_sm_copy_ask']='هل تريد نسخ تجاوزات {name} ({n}) إلى الأعلى في {target}؟ يحتفظ {name} بها بوصفها تجاوزاته الخاصة. يمكنك التراجع عن هذا.';
$ec_lang['lpn_sm_copy_skipped']='{between} يتجاوز هذه القيم أيضاً. فيُتخطى ولا يتغير، فيحتفظ بقيمه الخاصة لها:';
$ec_lang['lpn_sm_list_overrides']='مدير التجاوزات…';
$ec_lang['lpn_sm_list_overrides_tip']='يدرج تجاوزات السيناريو حسب الفئة، كل منها مع القيمة الموروثة التي يتجاوزها، ويتيح مسح أي منها.';
$ec_lang['lpn_sm_list_overrides_none']='لا تجاوزات في هذا السيناريو.';
$ec_lang['lpn_ovl_title']='مدير التجاوزات: {name}';
$ec_lang['lpn_ovl_note']='هذه هي القيم التي يضبطها هذا السيناريو بنفسه في البدائل التي يستخدمها، كل منها مع القيمة التي يحل محلها. أما القيم التي يرثها فلا تُدرج ولا تُعدّ. امسح تجاوزاً لاستعادة القيمة الموروثة؛ ويعكسه تراجع. اختر معرّفاً للانتقال إلى العنصر على الخريطة.';
$ec_lang['lpn_ovl_clear_selected']='مسح التجاوزات المحددة';
$ec_lang['lpn_ovl_clear_all']='مسح كل التجاوزات';
$ec_lang['lpn_ovl_clear_all_ask']='هل تريد مسح كل تجاوزات {name} ({n})؟ تعود كل قيمة إلى القيمة الموروثة. ويعكس تراجع ذلك.';
$ec_lang['lpn_ovl_pick_tip']='حدّد هذا التجاوز للزر مسح التجاوزات المحددة.';
$ec_lang['lpn_ovl_bubble_off']='ليس على الخريطة';
$ec_lang['lpn_ovl_bubble_moved']='{quantity}، نُقل أو تغيّر حجمه';
$ec_lang['lpn_ovl_group']='{category}: {alternative}';
$ec_lang['lpn_ovl_col_override']='التجاوز';
$ec_lang['lpn_ovl_col_inherited']='القيمة الموروثة';
$ec_lang['lpn_ovl_col_inherited_tip']='القيمة التي يقرؤها هذا السيناريو دون التجاوز: قيمة أصل البديل، أو قيمة الأساس.';
$ec_lang['lpn_ovl_same']='(نفسها)';
$ec_lang['lpn_ovl_same_tip']='مساوية للقيمة الموروثة. وهي مع ذلك تجاوز، وتُعدّ.';
$ec_lang['lpn_sm_help']='كيف تعمل السيناريوهات والبدائل:\n\nفي الوضع الأساسي تكون البدائل مخفية وتلقائية، وتكون كل السيناريوهات الجديدة فرعية للسيناريو الأساس.\n\nومع إيقاف الوضع الأساسي تتوفر شجرة وراثة معقدة، ويمكن مشاركة البدائل بين السيناريوهات. لكن السلوك الافتراضي للتعديلات حين تلزم صلة بديل جديدة (في غياب إدارة استباقية من المستخدم) هو إنشاء بديل يحمل اسماً مثل اسم السيناريو الحالي، فيكون لكل سيناريو مجموعته الفريدة من البدائل.\n\nتنتمي الخصائص والإعدادات إلى فئات بدائل تظهر أعمدة في جدول السيناريوهات والبدائل وخيارات إدارة في مدير السيناريوهات.\n\nتُنشأ التجاوزات في السيناريوهات، لكنها تنتمي فعلاً إلى البدائل المرتبطة بالسيناريو؛ فالسيناريو كنافذة على بدائله. وتُدار صلات البدائل بالسيناريوهات في اللوحة الثانية من مدير السيناريوهات أو في جدول السيناريوهات في اللوحة السفلية. وإنشاء سيناريو جديد لا ينشئ بدائل؛ يستخدم السيناريو الجديد بدائل أصله إلى أن تُنشأ تجاوزات تحتاج إلى بدائل جديدة. وحين تُنشأ تجاوزات في سيناريو تُخزَّن في بديلها المقابل للسيناريو؛ فإن لم يكن للسيناريو بديل كهذا يُنشأ بديل جديد باسم السيناريو.\n\nمثال: تنشئ سيناريو «Figure: Node and link IDs» وتعدّل نصاً ليقول «Node and Link IDs». عند إنشاء السيناريو لا تُنشأ بدائل. لكن لحظة حفظ النص يُنشأ بديل نص اسمه «Figure: Node and link IDs» مع التجاوز لقيمة النص. وفي الوضع الأساسي ترى ذلك تجاوزاً في السيناريو نفسه فحسب.\n\nينسخ نسخ الخصائص التجاوزات فقط. وفي أي سيناريو غير الأساس ينسخ التجاوزات التي للعنصر في ذلك السيناريو فقط.\n\nكيف تدير السيناريوهات:\n\n- اختر السيناريوهات أو فئة بدائل في القائمة في الأعلى لعرض شجرتها.\n\n- أنشئ فرعاً للعنصر المحدد بإضافة فرع. وتضيف إضافة أساس أساساً آخر، يبدأ نسخة من الأساس كما هو الآن؛ ولا تغيّره التعديلات اللاحقة على الأساس. ويُسمّى الفرع الجديد باسم أصله؛ اكتب اسماً لإعادة تسميته. وينسخ نسخ البديل المحدد. ويدمج دمج إلى الأعلى تجاوزات البديل المحدد في بديل فوقه، يُختار بالاسم، فيرثها البديل المحدد بعد ذلك؛ ويسمّي أولاً أي قيمة يتجاوزها أيضاً بديل يتخطاه، وهي لا تتغير. ولنسخ سيناريو، في الوضع الأساسي، استخدم نسخ السيناريو في قائمة السيناريوهات؛ وهو ينسخ تجاوزات السيناريو، مع البدائل التي تحملها. وتنشئ إضافة أساس ونسخ السيناريو كلتاهما بدائل: تنشئ إضافة أساس بديل أساس للأساس الجديد في كل فئة تحمل قيماً، وينشئ نسخ السيناريو بديلاً جديداً، باسم النسخة، لكل بديل يحمل تجاوزات السيناريو.\n\n- اسحب عنصراً على آخر لجعله فرعاً لذلك العنصر. والسيناريو المنقول إلى أصل جديد يرث منه كل ما لم يتجاوزه؛ وما تجاوزه لا يتغير. واسحب عنصراً بين عنصرين لإعادة ترتيبهما.\n\n- انقر عنصراً لتحديده. اضغط F2 أو اختر إعادة تسمية لإعادة تسمية العنصر المحدد. وتسأل إعادة تسمية سيناريو هل تُعاد تسمية البدائل التي تحمل اسمه؛ وفي الوضع الأساسي تُعاد تسميتها معه دون سؤال. وانقر مرتين على سيناريو أو اضغط Enter لجعله الحالي. وانقر السهم بجانب عنصر أو اضغط اليسار أو اليمين لطيّه أو توسيعه. وانقر بزر الفأرة الأيمن عنصراً للحصول على الأوامر نفسها التي في الأزرار.\n\n- اضغط Delete أو انقر زر الناقص لحذف العنصر المحدد. ولا يُحذف عنصر قيد الاستخدام، وتسمّي الرسالة ما يستخدمه. وحذف سيناريو مع إيقاف الوضع الأساسي يُبقي البدائل التي يستخدمها. وحذف سيناريو مع تشغيل الوضع الأساسي يحذف أيضاً كل بديل له لا يستخدمه سيناريو آخر.\n\n- لجعل سيناريو يستخدم بديلاً آخر، ومنه الأساس، اخترْه في صف السيناريو في اللوحة الثانية من مدير السيناريوهات أو في جدول السيناريوهات. والتجاوز الذي يُجرى في بديل مشترك يغيّر كل سيناريو يستخدمه.';
$ec_lang['lpn_sm_delete_alt_ask']='هل تريد حذف البديل {name}؟';
$ec_lang['lpn_sm_in_use']='{item}\nلا يمكن حذفه ما دام مستخدماً من\n{list}';
$ec_lang['lpn_sm_alt_delete_has_children']='لا يمكن حذف البديل {name} لأن له بدائل فرعية: {list}. احذفها أولاً، أو انقلها إلى أصل آخر.';
$ec_lang['lpn_sm_item_scenario']='السيناريو {name}';
$ec_lang['lpn_sm_item_alternative']='البديل {name}';
$ec_lang['lpn_sm_name_taken']='الاسم {name} مستخدم في هذه الشجرة أصلاً.';
$ec_lang['lpn_sm_cycle']='لا يمكن نقل {name} تحت أحد فروعه.';
$ec_lang['lpn_sm_used_by']='السيناريوهات المستخدمة له: {n}';
$ec_lang['lpn_sm_used_by_tip']='مستخدم من: {list}';
$ec_lang['lpn_sm_used_by_none']='لا يستخدمه أي سيناريو';
$ec_lang['lpn_sm_tree_all']='الكل';
$ec_lang['lpn_sm_tree_unused']='كل غير المستخدم';
$ec_lang['lpn_sm_unused_none']='لا شيء';
$ec_lang['lpn_sm_all_row_tip']='انقر مرتين لفتحه في شجرة فئته.';
$ec_lang['lpn_sm_compare_tip']='تضمين في مقارنة السيناريوهات';
$ec_lang['lpn_sm_inherited']='موروث';
$ec_lang['lpn_sm_shared_note']='مشترك مع: {list}';
$ec_lang['lpn_scncmp_none_checked']='لم يُعلَّم أي سيناريو للمقارنة. علّم السيناريوهات في مدير السيناريوهات.';
$ec_lang['lpn_time_scn_overrides']='تجاوزات السيناريو:';
$ec_lang['lpn_settings_table_major']='العنوان الرئيسي';
$ec_lang['lpn_settings_table_minor']='العنوان الفرعي';
$ec_lang['lpn_settings_table_category']='الفئة';
// The Settings table's third heading level, between Minor heading and Setting: the label field, coloured
// field, asset or custom property a group of settings belongs to (Tom, 2026-10-07: "We could call it
// 'Owner'.").
$ec_lang['lpn_settings_table_owner']='المالك';
$ec_lang['lpn_settings_table_setting']='الإعداد';
$ec_lang['lpn_settings_table_yes']='نعم';
$ec_lang['lpn_settings_table_no']='لا';
$ec_lang['lpn_settings_row_of']='{setting}، {member}';
$ec_lang['lpn_settings_row_labels_field']='{labels}: {field}';
$ec_lang['lpn_settings_row_labels_part']='{labels}: {field}، {part}';
$ec_lang['lpn_settings_row_labels_customer']='تسميات المشتركين';
$ec_lang['lpn_settings_row_label_before']='النص قبله';
$ec_lang['lpn_settings_row_label_after']='النص بعده';
// A label field's settings, named in the Setting column with the field itself in the Owner column
// (Tom, 2026-10-07: "Symbology.Node labels.ID.Is Active", "Show order", "Drop order"). Whether the
// value appears on the label at all; where it sits on the label (1 first); which value is given up
// first when labels crowd (1 first).
$ec_lang['lpn_settings_row_label_on']='فعّال';
$ec_lang['lpn_settings_row_label_show']='ترتيب الإظهار';
$ec_lang['lpn_settings_row_label_drop']='ترتيب الإسقاط';
// The Setting column of an ID prefix row; the asset it applies to is in the Owner column.
$ec_lang['lpn_settings_row_id_prefix']='بادئة المعرّف';
$ec_lang['lpn_settings_row_symbol_cap_multiple']='أكبر رمز، كمضاعف لطول أنبوب نموذجي';
$ec_lang['lpn_settings_row_symbol_cap_percentile']='طول الأنبوب النموذجي، كمئين لأطوال الأنابيب كلها';
$ec_lang['lpn_settings_row_contour_labels']='تسميات الكنتور';
$ec_lang['lpn_settings_row_check_freq']='تكرار فحص الحالة';
$ec_lang['lpn_settings_row_max_check']='الحد الأقصى لفحوص الحالة';
$ec_lang['lpn_settings_row_status_report']='تقرير الحالة';
$ec_lang['lpn_settings_row_pda_src']='خيارات الضغط المحرِّك المذكورة في الملف';
$ec_lang['lpn_settings_row_quality_option']='خيار الجودة كما يذكره الملف';
$ec_lang['lpn_settings_row_tolerance']='الدقة (المشاريع الأقدم)';
$ec_lang['lpn_settings_row_emitter_exponent_old']='أسّ الرشاش (المشاريع الأقدم)';
$ec_lang['lpn_settings_row_elev_source_old']='مصدر المنسوب (المشاريع الأقدم)';
$ec_lang['lpn_settings_row_basemap']='الخريطة الأساسية';
$ec_lang['lpn_settings_row_basemap_last']='الخريطة الأساسية المراد الرجوع إليها';
$ec_lang['lpn_settings_row_customer_max_width']='إظهار تسميات المشتركين عند التكبير إلى عرض الخريطة هذا أو أقل';
$ec_lang['lpn_settings_row_quality_step']='خطوة زمن الجودة';
$ec_lang['lpn_settings_row_view']='عرض الخريطة (المركز والمقياس)';
$ec_lang['lpn_settings_row_bubbles']='رسوم السلاسل الزمنية على الخريطة';
$ec_lang['lpn_settings_row_contour_fill']='تعبئة الكنتور';
$ec_lang['lpn_settings_row_contour_opacity']='عتامة تعبئة الكنتور';
$ec_lang['lpn_settings_row_contour_interval']='فاصل الكنتور';
$ec_lang['lpn_settings_row_contour_buffer']='نطاق الكنتور المحيط';
$ec_lang['lpn_settings_row_contour_terrain']='الأرض بين العقد للكنتور من نموذج Mapbox الرقمي (DEM)';
$ec_lang['lpn_settings_row_new_asset']='العناصر الجديدة: {setting}';
$ec_lang['lpn_settings_row_default']='{value} (افتراضي)';
$ec_lang['lpn_settings_row_view_value']='المركز {x}، {y}؛ المقياس {s}';
$ec_lang['lpn_settings_held_in']='تجاوز في {scenario}.';
$ec_lang['lpn_settings_view_center']='مركز الخريطة';
$ec_lang['lpn_settings_view_scale']='مقياس الخريطة';
$ec_lang['lpn_settings_view_scale_tip']='المقياس عند مركز الخريطة، بصيغة 1:N. اكتب 1:2000، أو 2000 فقط، للتكبير إلى ذلك المقياس.';
$ec_lang['lpn_settings_view_top_left']='الزاوية العلوية اليسرى';
$ec_lang['lpn_settings_view_bottom_right']='الزاوية السفلية اليمنى';
$ec_lang['lpn_settings_view_save']='حفظ هذا العرض في هذا السيناريو';
$ec_lang['lpn_settings_view_save_tip']='يخزّن مركز الخريطة ومقياسها هذين في السيناريو المفتوح، فيحرّك فتحُ ذلك السيناريو الخريطة إلى هنا. وتحريك الخريطة بعد ذلك لا يغيّر شيئاً إلى أن تضغط هذا الزر مرة أخرى. امسح التجاوز لاتباع عرض {base} مرة أخرى.';
$ec_lang['lpn_settings_row_basemap_osm']='خريطة الشوارع';
$ec_lang['lpn_settings_row_basemap_satellite']='الصور الفضائية';
$ec_lang['lpn_settings_row_basemap_topo']='الخريطة الطبوغرافية';
$ec_lang['lpn_settings_units_one_project']='الوحدات واحدة في كل سيناريو.';
$ec_lang['lpn_settings_restore_base_only']='انتقل إلى الأساس لاستعادة الافتراضي.';
$ec_lang['lpn_alt_cat_physical']='فيزيائي';
$ec_lang['lpn_alt_cat_demand']='الطلب';
$ec_lang['lpn_alt_cat_topology']='الطوبولوجيا الفعّالة';
$ec_lang['lpn_alt_cat_topology_tip']='تفعيل العناصر';
$ec_lang['lpn_alt_cat_initial']='الإعدادات الابتدائية';
$ec_lang['lpn_alt_cat_constituent']='المكوّن';
$ec_lang['lpn_alt_cat_fireflow']='تدفق الحريق';
$ec_lang['lpn_alt_cat_energy']='تكلفة الطاقة';
$ec_lang['lpn_alt_cat_text']='نص';
$ec_lang['lpn_alt_cat_presentation']='العرض';
// Edited by TGH 2026-09-07
// Task 721: the scenarios every new project starts with. Keep the leading number: the list sorts
// by name, and the numbers hold Tom's order in every language.
$ec_lang['lpn_scenario_preset_flow_static']='1. اختبار التدفق: ساكن';
$ec_lang['lpn_scenario_preset_flow_static_tip']='معايرة اختبار التدفق لشبكة تصميمية عند تدفق صفر. في هذا السيناريو، اضبط الطلب عند جميع الملتقيات على 0.';
$ec_lang['lpn_scenario_preset_flow_mid']='2. اختبار التدفق: وسطي';
$ec_lang['lpn_scenario_preset_flow_mid_tip']='معايرة اختبار التدفق لشبكة تصميمية عند أول تدفق مسجَّل. في هذا السيناريو، اضبط الطلب عند الملتقى المتدفق على أول تدفق مقيس، والطلب عند جميع الملتقيات الأخرى على 0.';
$ec_lang['lpn_scenario_preset_flow_max']='3. اختبار التدفق: أقصى';
$ec_lang['lpn_scenario_preset_flow_max_tip']='معايرة اختبار التدفق لشبكة تصميمية عند أقصى تدفق مسجَّل. في هذا السيناريو، اضبط الطلب عند الملتقى المتدفق على أقصى تدفق مقيس، والطلب عند جميع الملتقيات الأخرى على 0.';
$ec_lang['lpn_scenario_preset_average_day']='4. اليوم المتوسط';
$ec_lang['lpn_scenario_preset_average_day_tip']='مضاعف الطلب 1: كل طلب كما أُدخل، ويُعدّ طلب اليوم المتوسط.';
$ec_lang['lpn_scenario_preset_max_day']='5. اليوم الأقصى';
$ec_lang['lpn_scenario_preset_mult_tip']='مضاعف الطلب {mult} مرة طلب اليوم المتوسط، وهو قيمة مؤقتة. تقع معظم الأنظمة بين {lo} و{hi} (National Research Council, 2006). اضبط القيمة للنظام الذي يجري نمذجته في الإعدادات، الحساب، الهيدروليكا، مضاعف الطلب.';
$ec_lang['lpn_scenario_preset_peak_hour']='6. ساعة الذروة';
$ec_lang['lpn_delete_drops_overrides']='يؤدي حذف هذا العنصر أيضاً إلى حذف تجاوزاته في السيناريوهات ({n}). هل تريد المتابعة؟';
$ec_lang['lpn_push_base_only']='يغيّر هذا الإجراء الرسم نفسه، لذا لا يمكن تنفيذه إلا في {base}. انتقل إلى {base} وحاول مرة أخرى.';
$ec_lang['lpn_field_active']='نشط؟';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_active_tip']='أزل التحديد من هذا المربع لترك العنصر على الرسم وخارج الشبكة: يُرسم باللون الرمادي ويتجاهله الحلّال. في السيناريو، هكذا يُجعل الأنبوب فعّالاً أو غير فعّال.';
// ---- Task 412: a Base-wide property SAYS it is Base-wide ----
// Shown only inside a scenario, on the rows that have no "Only in this scenario" box, so the two
// states are read the same way. Before this, a Base-wide row was announced by an ABSENCE, and an
// absence cannot be told from an oversight (Tom, 2026-08-17: "How do they know, other than trial
// and error, that position applies to all?"). Static text, never a permanently-unticked box.
// Carries the sentence Task 338 owes: the drawing belongs to the network, not to the scenario.
// A scenario is a set of water values; two scenarios of one network must look the same, or you
// cannot compare them.
$ec_lang['lpn_settings_emitter_exponent']='أسّ الرشاش';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_emitter_exponent_tip']='الأس في معادلة القطّارة في EPANET للرشاشات والتسربات: التدفق = المعامل × الضغط مرفوعاً إلى هذا الأس. يؤثر في النتائج فقط عند العقد التي لها معامل قطّارة.';
// The Settings panel's Computation section (Tom, 2026-08-10). "Computation", not "Solver": what the
// two rows under it decide is the arithmetic the user gets, and "solver" names the internals.
$ec_lang['lpn_elev_dem_sample']='قراءة نموذج الارتفاع الرقمي';
$ec_lang['lpn_elev_dem_sample_tip']='يقرأ منسوب نموذج الارتفاع الرقمي عند هذه العقدة ويعرضه أدناه. لا يتغيّر شيء في مربع المنسوب. الدقة الأفقية لنموذج الارتفاع الرقمي نحو 30 م لمعظم الأرض، وأدق حيث تتوفر بيانات أفضل.';
$ec_lang['lpn_elev_dem_use']='استخدام نموذج الارتفاع الرقمي';
$ec_lang['lpn_elev_dem_use_tip']='يضع منسوب نموذج الارتفاع الرقمي عند هذه العقدة في مربع المنسوب أعلاه، محلاً محل ما فيه. يقرأ نموذج الارتفاع الرقمي أولاً إن لم يكن قد قُرئ بعد. يعيده تراجع واحد إلى ما كان عليه.';
$ec_lang['lpn_elev_dem_none']='لا يملك نموذج الارتفاع الرقمي منسوباً لهذه العقدة.';
$ec_lang['lpn_elev_dem_said']='منسوب Mapbox DEM: {v} {u}.';
$ec_lang['lpn_settings_elev_source']='مصدر المنسوب';
$ec_lang['lpn_settings_elev_source_tip']='دقة نموذج Mapbox DEM لعام 2026، الأفقية ثم الرأسية: من 1 إلى 10 م وأقل من 1 م في الولايات المتحدة، ومن 2 إلى 10 م ومن 1 إلى 3 م في أوروبا واليابان، و30 م ومن 10 إلى 16 م عالمياً، و90 م وأكثر من 16 م عند القطبين.';
$ec_lang['lpn_settings_elev_source_typed']='قيمة مكتوبة';
$ec_lang['lpn_settings_elev_source_dem']='نموذج Mapbox الرقمي (DEM)';
$ec_lang['lpn_settings_accuracy']='الدقة';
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
$ec_lang['lpn_settings_default_is']='الافتراضي هو {n}.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_accuracy_tip']='حد التقارب الذي يجب أن يبلغه الحلّال قبل أن يتوقف، ويُقاس بالتغير الكلي في التدفق من محاولة إلى التالية مقسوماً على التدفق الكلي في الروابط. الرقم الأصغر أدق ويستغرق وقتاً أطول.';
$ec_lang['lpn_settings_specific_gravity']='الكثافة النوعية';
// **THE PASHTO COLLISION THIS ANSWERS IS REAL AND IS INSIDE PASHTO** (sprint 584-wave1). ps renders
// this key with the word غلظت, which carries BOTH viscosity/thickness AND concentration -- so it
// collided with the word the same sprint used for lpn_result_concentration, on the same screen.
// Tom approved a synonym on 2026-09-06. **HIS FIRST WORDING WAS 'Relative rate of diffusion' and it
// is NOT what shipped**: that is diffusivity, and this key is viscosity. He was given a friction
// entry that quoted a translator's mistaken description of the key without anyone checking it
// against this file -- so the note below says what the number IS and what it is NOT, because two
// separate readers have now reached for a transport coefficient on a fluid property.
$ec_lang['lpn_settings_trials']='أقصى عدد للمحاولات';
$ec_lang['lpn_settings_trials_tip']='أقصى عدد من المحاولات قبل أن يتوقف الحلّال في شبكة لا تتقارب.';
// **THE REST OF EPANET'S HYDRAULIC OPTIONS GET A ROW EACH** (Tom, 2026-08-29: *"every setting from
// EPANET must be added and implemented unless research says otherwise"*). Written in OUR words and
// not EPANET's -- there is no "Unbalanced" or "DampLimit" on the page, because a name only a person
// who already reads .inp files can parse teaches nobody anything.
//
// **EACH TIP SAYS WHICH SOLVER READS THE BOX, AND THAT IS THE LOAD-BEARING SENTENCE.** These five
// act inside EPANET's iteration and the built-in solver has no equivalent term, so a user who does
// not know which engine is answering cannot tell a control that did nothing from a setting that had
// no effect. Saying it in the tip is cheaper than a second Settings section, and honest.
$ec_lang['lpn_settings_unbalanced']='إذا لم تتقارب';
$ec_lang['lpn_settings_unbalanced_tip']='الإجراء المتخذ لشبكة استنفدت محاولاتها ولم تتقارب بعد. غالباً ما يؤدي السماح بمحاولات إضافية إلى التقارب. أما التوقف فيبلّغ عن المحاولة الأخيرة كما هي، وهذه ليست حلاً.';
$ec_lang['lpn_settings_unbalanced_continue']='السماح بمحاولات إضافية';
$ec_lang['lpn_settings_unbalanced_stop']='التوقف والإبلاغ عن المحاولة الأخيرة';
$ec_lang['lpn_settings_unbalanced_trials']='محاولات إضافية قبل الإبلاغ';
$ec_lang['lpn_settings_unbalanced_trials_tip']='عدد المحاولات الإضافية المسموح بها بعد استنفاد الحد الأقصى أعلاه، قبل الإبلاغ عن المحاولة الأخيرة.';
$ec_lang['lpn_settings_head_error']='حدّ خطأ العلو';
$ec_lang['lpn_settings_head_error_tip']='اختبار إضافي يجب أن يجتازه الحلّال قبل أن يتوقف: أكبر خطأ في العلو متبقٍّ في أي أنبوب واحد. الصفر يعني عدم تطبيق هذا الاختبار. يقرأ هذا المربع حلّال EPANET فقط.';
$ec_lang['lpn_settings_flow_change']='حدّ تغيّر التدفق';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_flow_change_tip']='اختبار إضافي يجب أن يجتازه الحلّال قبل أن يتوقف: أكبر تغيّر في تدفق أي أنبوب واحد من محاولة إلى التالية. الصفر يعني عدم تطبيق هذا الاختبار. يقرأ هذا المربع حلّال EPANET فقط.';
$ec_lang['lpn_settings_damp_limit']='يبدأ التخميد عند';
$ec_lang['lpn_settings_damp_limit_tip']='الدقة التي يبدأ عندها الحلّال باتخاذ خطوات أصغر، وهو ما قد يساعد شبكة متذبذبة على التقارب. الصفر يعني أن الحلّال لا يخمّد أبداً. يقرأ هذا المربع حلّال EPANET فقط.';
$ec_lang['lpn_settings_option_unset']='غير مذكور';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_demand_multiplier_tip']='معامل واحد يُطبَّق على كل طلب في الشبكة دفعة واحدة. يمكن أن تكون لكل سيناريو قيمة منفصلة، لذا يمكن إنشاء متوسط اليوم أو أقصى يوم أو ذروة الساعة بتغيير هذا الإعداد وحده.';
$ec_lang['lpn_settings_engine_native']='استخدم الحلّال المدمج';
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
$ec_lang['lpn_settings_engine_native_tip']='اختر هذا لاستخدام الحلّال المدمج. وإلا يُستخدم حلّال EPANET من وكالة حماية البيئة الأمريكية. يشغّل الحلّال المدمج كل شبكة تبنيها الصفحة، بما فيها محاكاة الفترة الممتدة وتحليل EPANET-MSX، ويذكر شريط الحالة أي حلّال استُخدم. وما لا يقبله EPANET من مدخلات لا يقبله الحلّال المدمج أيضاً، ويبلّغ عنه شريط الحالة. عند أول استخدام لحلّال EPANET يُنزَّل نحو 650 KB ثم يُحفظ على هذا الجهاز.';
$ec_lang['lpn_engine_loading']='جارٍ تحميل حلّال EPANET…';
$ec_lang['lpn_engine_failed']='تعذّر تحميل حلّال EPANET. يُعرض الحلّال المدمج بدلاً منه.';
$ec_lang['lpn_engine_failed_why']='{reason} يجري عرض الحلّال المدمج بدلاً منه.';
// Said out loud, never silently: the user picked the built-in solver and this network was sent to
// the EPANET solver anyway, because it holds a valve the built-in solver does not calculate. The
// setting is not changed, so removing the valve puts the page straight back on the chosen engine.
$ec_lang['lpn_unit_unknown']='يذكر هذا الرسم وحدة لا تدعمها هذه الصفحة: {unit}. تُحفظ كل القيم وتُعرض تماماً كما استُوردت، ولم يتغير شيء. لا يمكن حساب أي شيء حتى تُدعم الوحدة، لأن معامل تحويلها غير معروف.';
$ec_lang['lpn_engine_manning_note']='ملاحظة: مع خشونة مانينغ، يقرّب EPANET الثابت في معادلة مانينغ، فيكون فقدان الضغط أقل بنحو 0.6٪ من الصيغة الدقيقة.';
// ---- EPANET said no (ROADMAP Task 471) -------------------------------------------------------
// Three sentences for three different facts, on the model of lpn_unit_unknown: what would not
// happen, what the solver itself objected to, and where the numbers on screen actually came from.
// A user told only the first goes looking for a broken pipe; a user told none of them -- which is
// what shipped until now -- reads our own solver's answer as EPANET's.
$ec_lang['lpn_engine_refused']='لم يقبل حلّال EPANET هذه الشبكة، فلم يُشغَّل.';
// {message} is EPANET's own text and is NOT translated: it names what the solver choked on, which
// is the only part a user can act on, and nothing of ours could reconstruct it.
$ec_lang['lpn_engine_refused_why']='رسالة حلّال EPANET: {message}';
$ec_lang['lpn_engine_refused_fallback']='جاءت الأرقام المعروضة على الشاشة من الحلّال المدمج بدلاً من ذلك.';
// A run EPANET started and could not finish, for example when a tank empties and the junctions it
// fed have no other source (Error 110). {time} is the run time it stopped at, H:MM.
$ec_lang['lpn_time_run_stopped']='فشل تشغيل EPANET عند {time}، فلا توجد له نتائج. يبيّن تقرير الحلّال (التشغيل) السبب.';
$ec_lang['lpn_time_stat_stopped']='{statistic} غير معروضة: توقف التشغيل قبل نهاية الفترة.';
$ec_lang['lpn_time_stopped_no_quality']='لم تُحسب أي نتائج لجودة المياه، لأن تحليل الجودة يبدأ بعد انتهاء التشغيل الهيدروليكي.';
$ec_lang['lpn_energy_stopped']='توقف تشغيل EPANET قبل نهاية الفترة، فلم تُحسب أي نتائج لطاقة المضخات.';
$ec_lang['lpn_time_run_stopped_kept']='توقف تشغيل EPANET عند {time}. تُعرض النتائج حتى {solved}، وهي آخر فترة حلّها، ولا تُعرض نتائج بعدها. يبيّن تقرير الحلّال (التشغيل) السبب.';
// Why a stopped run stopped, read from EPANET's own run report (R-402). {link} is the link EPANET
// had just closed, {tank} the tank at one end of it, {nodes} the ids of the nodes EPANET then could
// not solve for, comma-separated. Follows lpn_time_run_stopped or lpn_time_run_stopped_kept.
$ec_lang['lpn_time_run_cut_off']='كان EPANET قد أغلق {link} ثم تعذّر عليه الحل لـ {nodes}.';
$ec_lang['lpn_time_run_cut_off_full']='كان الصهريج {tank} ممتلئاً، فأغلق EPANET {link} لمنع الماء من دخوله، ثم تعذّر عليه الحل لـ {nodes}. وقد يحدث هذا حين لا يخرج ماء من صهريج ممتلئ، كما حين تكون كل الطلبات صفراً. ويتفاداه طلب أكبر من الصفر قليلاً، أو مستوى صهريج أقل قليلاً من حده الأقصى.';
$ec_lang['lpn_time_run_cut_off_empty']='كان الصهريج {tank} فارغاً، فأغلق EPANET {link} لمنعه من التفريغ أكثر، ثم تعذّر عليه الحل لـ {nodes}.';
// The run's own version of that last sentence: a period run has a moment and a tank level to name,
// and a one-moment solve does not, which is where the shared label stops.
$ec_lang['lpn_time_run_fell_back']='جاءت الأرقام المعروضة على الشاشة من الحلّال المدمج بدلاً من ذلك. وهي تبيّن الشبكة عند {time} فقط، مع كل صهريج عند عمقه الابتدائي.';
// ---- controls we could not use (ROADMAP Task 466) ---------------------------------------------
// A control naming an element that is no longer drawn has to be left out -- EPANET rejects the
// whole network over one of them -- and {ids} names which, because "a control was ignored" with
// nothing to point at leaves the user reading every sentence they ever wrote.
// Edited by TGH 2026-09-07
$ec_lang['lpn_control_dangling_note']='تُسمّي هذه الضوابط عنصراً لم يعد موجوداً في هذا المشروع، فاستُبعدت: {ids}';
$ec_lang['lpn_control_unreadable_note']='تعذّرت قراءة هذه الضوابط، فاستُبعدت: {ids}';
$ec_lang['lpn_control_inactive_note']='هذه الضوابط تشير إلى عنصر غير فعّال في هذا السيناريو، فتُتجاهل في تشغيله: {ids}';
$ec_lang['lpn_rule_inactive_note']='هذه القواعد تشير إلى عنصر غير فعّال في هذا السيناريو، فتُتجاهل في تشغيله: {ids}';
$ec_lang['lpn_rule_dangling_note']='تشير هذه القواعد إلى عنصر لم يعد موجوداً في هذا المشروع، فجرى تجاهلها في هذا التشغيل: {ids}';
$ec_lang['lpn_rule_unreadable_note']='تعذّرت قراءة هذه القواعد، فجرى تجاهلها في هذا التشغيل: {ids}';
$ec_lang['lpn_settings_text_size']='حجم النص (بكسلات)';
// Symbols (node circles, pipe width, flow arrows, vertex handles) are sized as a MULTIPLE of the
// text size rather than in their own units (Tom, 2026-07-30), so one number changes how big
// everything on the map is and symbols follow the text into map-vs-screen units automatically.
$ec_lang['lpn_settings_symbol_size']='حجم الرمز (بكسلات)';
$ec_lang['lpn_settings_link_width']='سُمك خط الرابط (بكسلات)';
// Task 549: turning the flow arrows off. "Flow direction" is the profession's own phrase and
// EPANET's own display option, so it is named rather than explained; the tip carries the two things
// the label cannot say, which are that the arrows only appear once there are results and that the
// setting travels with the project.
$ec_lang['lpn_settings_show_arrows']='أسهم اتجاه التدفق';
$ec_lang['lpn_settings_show_arrows_tip']='ارسم سهماً على كل أنبوب يبيّن اتجاه جريان الماء. تظهر الأسهم بعد التشغيل، وإيقافها لا يغيّر النتائج.';
$ec_lang['lpn_settings_align_labels']='محاذاة تسميات الأنابيب مع الأنابيب';
$ec_lang['lpn_settings_readability_bias']='اقلب التسمية رأساً على عقب عندما تميل أكثر من هذا العدد من الدرجات إلى يسار الخط العمودي';
$ec_lang['lpn_settings_readability_bias_tip']='يقلب التسمية ليبقيها معتدلة عندما تميل أكثر من هذا العدد من الدرجات إلى يسار الخط الرأسي.';
$ec_lang['lpn_settings_mask_labels']='خلفية معتمة خلف التسميات';
$ec_lang['lpn_settings_text_halo']='عرض هالة النص (نسبة مئوية من حجم النص)';
$ec_lang['lpn_settings_text_halo_tip']='عرض الإطار الصلب خلف نص الخريطة، بنسبة مئوية من حجم النص. يسري عند تفعيل خلفية معتمة خلف التسميات.';
// Task 408: dragging a label away from its node draws a leader line, and this pulls that line onto
// a round angle when the drag comes close to one. The values are numbers and the degree sign, which
// need no translation; "Off" borrows lpn_settings_legend_off, the same word for the same idea.
// **NOT "snap to grid"** -- nothing here snaps to a grid of positions, and a reader who has used a
// drawing program would expect exactly that from those words.
$ec_lang['lpn_settings_leader_snap']='التقاط خطوط الربط عند زوايا محددة';
// Edited by TGH 2026-09-07
// **THE LABELING THRESHOLD** (Tasks 669 and 705). The row's name is Tom's own wording from the
// Task 705 restorations. Its capture button reuses lpn_settings_label_use_view, the customer
// row's key, because it is the same button doing the same thing. The placeholder is the only place
// on screen that says what a blank box means. The length unit is shown beside the box at run time.
$ec_lang['lpn_settings_label_max_width']='إظهار التسميات عند التكبير إلى عرض الخريطة هذا أو أقل';
// **NO LONGER SAYS ANYTHING ABOUT SYMBOL SIZE** (Task 705, Tom, 2026-09-22: *"I'd prefer not to have
// two rules"*, removing the "piggyback" where a blank box here also decided where symbols stopped
// growing). That rule now lives entirely in lpn_settings_symbol_cap_tip below.
// **0 IS NEVER, IN THE CUSTOMER TIP'S OWN WORDING** (2026-09-23, replacing "Thematic map
// (colors only)"). See lpn_labels_customer_width_tip above for the pattern this follows.
// **LAST SENTENCE REMOVED** (Tom, 2026-09-23 (c): "similar to the all labels tip, but with the
// last sentence removed since it's misleading") -- "Text you placed yourself stays, and your label
// choices are kept either way" implied this row decides what survives, which it does not.
$ec_lang['lpn_settings_label_max_width_tip']='تُرسم التسميات فقط عندما يكون منظور الخريطة بهذا العرض أو أضيق. اترك المربع فارغاً لرسمها عند كل تكبير. اكتب 0 لعدم رسم تسمية أبداً، عند أي تكبير.';
// **"ALWAYS SHOW", NOT "ALWAYS SHOW LABELS"** (Tom, 2026-09-23 (a)) -- shared as the placeholder
// for both the all-labels row above and the customer row (lpn_labels_customer_width_tip's row),
// so a word this generic does not need "labels" or "customer labels" to say what a blank box means.
$ec_lang['lpn_settings_label_always']='إظهار دائماً';
// **THE ONE MAXIMUM-SYMBOL-SIZE RULE** (Task 705, his own wording, 2026-09-22: *"Prevent nodes from
// scaling larger than __ times the length of the __ percentile pipe"*). Split across three keys
// because the row holds two number boxes; the row label is the leading fragment, `_mid` sits
// between the boxes and `_post` follows the second one (which is shown as a percentage, so "20"
// reads as "20% percentile pipe").
$ec_lang['lpn_settings_symbol_cap_sentence']='منع العُقَد من التكبّر أكثر من {n} ضعف طول {p} الأنبوب عند المئين';
$ec_lang['lpn_settings_symbol_cap_tip']='يتوقف الملتقى عن الاحتفاظ بحجمه على الشاشة متى صار قطره على الخريطة هذا العدد من أضعاف طول الأنبوب عند هذا المئين من أطوال كل الأنابيب في الشبكة. بعد تلك النقطة على الخريطة، تتقلص الملتقيات والأنابيب والرموز الأخرى على الشاشة عند التصغير. الخزانات والصهاريج استثناء وتحتفظ بحجمها على الشاشة عند كل تكبير.';
// Fading the symbols (not the labels) is a LAYOUT aid: it lets a backdrop aerial or plan show
// through the network while you place nodes on top of it (Tom, 2026-07-30).
$ec_lang['lpn_settings_symbol_opacity']='عتامة الرمز (0 إلى 1)';
// The counterpart control: fade the backdrop image so a busy or dark one stops swallowing the
// network drawn over it (Tom, 2026-07-30).
$ec_lang['lpn_settings_backdrop_opacity']='عتامة الصورة الخلفية (0 إلى 1)';
// Task 617: a display-time filter on the street or satellite tiles only; the drawing and the credit are untouched.
$ec_lang['lpn_settings_basemap_style']='نمط الخريطة الأساسية';
$ec_lang['lpn_basemap_style_normal']='عادي';
$ec_lang['lpn_basemap_style_muted']='خافت';
$ec_lang['lpn_basemap_style_faded']='باهت';
$ec_lang['lpn_basemap_style_grayscale']='تدرّج رمادي';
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
$ec_lang['lpn_settings_legend_position']='موضع مفتاح التسميات';
// ROADMAP Task 529. Tom, 2026-08-25, after a phone session: *"one of the legend placement options
// must be 'Off'... Especially the labels legend. With all the control we have given the user, the
// legend is of less value now compared to when we were distinguishing coloured numbers."*
// It sits in the placement dropdown, not beside it as a checkbox, because where the box goes and
// whether it goes anywhere are one decision.
$ec_lang['lpn_settings_legend_off']='بلا';
// Split from `lpn_settings_legend_off` 2026-09-02 (Task 573 Wave 0). One key served a legend
// POSITION list and a leader-snap ANGLE list; English 'Off' covers both and Spanish does not
// (Ninguno for a position, Desactivado for a switch), so one of the two selects was going to be
// wrong in most of the 26.
$ec_lang['lpn_settings_snap_off']='إيقاف';
$ec_lang['lpn_settings_legend_top_left']='أعلى اليسار';
$ec_lang['lpn_settings_legend_top_right']='أعلى اليمين';
$ec_lang['lpn_settings_legend_middle_left']='منتصف اليسار';
$ec_lang['lpn_settings_legend_middle_right']='منتصف اليمين';
$ec_lang['lpn_settings_legend_bottom_left']='أسفل اليسار';
$ec_lang['lpn_settings_legend_bottom_right']='أسفل اليمين';
$ec_lang['lpn_settings_color_node_field']='لون العقدة';
$ec_lang['lpn_settings_color_link_field']='لون الأنبوب';
$ec_lang['lpn_settings_color_ramp']='مخطط الألوان';
$ec_lang['lpn_settings_color_credits']='حقوق النسبة';
$ec_lang['lpn_color_ramp_epanet']='من الأزرق إلى الأحمر (EPANET)';
$ec_lang['lpn_color_ramp_viridis']='من البنفسجي إلى الأصفر (أسهل في التمييز بين لون وآخر)';
$ec_lang['lpn_color_ramp_gray']='من الرمادي الفاتح إلى الداكن';
$ec_lang['lpn_settings_color_reverse']='عكس ترتيب الألوان';
$ec_lang['lpn_color_none']='بلا لون';
$ec_lang['lpn_settings_color_key_position']='موضع مفتاح الألوان';
$ec_lang['lpn_settings_color_breaks']='حدود نطاقات الألوان';
$ec_lang['lpn_settings_color_equal_intervals']='فواصل متساوية';
$ec_lang['lpn_settings_color_equal_counts']='أعداد متساوية';
$ec_lang['lpn_settings_color_no_values']='لا توجد قيم للعمل عليها بعد. احلّ الشبكة أولاً.';
$ec_lang['lpn_confirm_restore_defaults']='هل تريد إعادة ضبط كل الإعدادات (بادئات المعرّفات، والقيم الابتدائية، وإعدادات الحلّال، ومظهر الخريطة، وموضع مفتاح الرموز، والتسميات الظاهرة) إلى قيمها الأصلية؟ لا تتغيّر شبكتك. الإعدادات تخص المشروع المفتوح، فتحتفظ مشاريعك الأخرى بإعداداتها الخاصة.';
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
$ec_lang['lpn_settings_wipe_btn']='ابدأ من جديد';
$ec_lang['lpn_confirm_wipe']='هل تريد البدء من جديد، وحذف كل شيء محفوظ لهذه الصفحة: كل مشروع، وكل صورة خلفية، وكل الإعدادات، واختياراتك للوحدات؟ ستُعاد تحميل الصفحة تماماً كما يراها زائر جديد. لا يمكن التراجع عن هذا.';

// Share this calculation (ROADMAP Task 228). template_share_link and template_share_copied were
// RETIRED in Task 438 Wave 0: the duplicate control under the Printable Title is gone, the
// navbar's calc_copy_link is the only way to copy a link, and two labels for one behaviour would
// have invited 26 translators to invent a distinction the code does not have. This one survives
// because lib/Menus.lib.php still reads it for the manual-copy box.
$ec_lang['template_share_manual']='انسخ هذا الرابط:';

// Extended-period simulation: the clock, the run, and the control that steps through it
// (ROADMAP Task 248 and its 248.01 child). The seven settings keep EPANET's own names, because a
// reader who has used EPANET recognises them and a reader who has not is no worse off for a plain
// two-word phrase. Times are written the way EPANET writes them, so the tip has to say that a
// plain number means hours.
$ec_lang['lpn_time_menu']='الوقت';
// lpn_time_menu_tip was DELETED on 2026-09-08 (Tom: "Time menu tip: Delete."). It named the bottom
// pane's Time tab, that tab is gone, and it had been supplied to pageConfig and read by nothing
// since. Removed from all 27 language files and from the pageConfig supply in the same pass.
$ec_lang['lpn_time_duration']='مدة التشغيل الكلية';
$ec_lang['lpn_time_hyd_step']='خطوة الزمن الهيدروليكية';
$ec_lang['lpn_time_pattern_step']='خطوة زمن النمط';
$ec_lang['lpn_time_pattern_start']='وقت بدء النمط';
$ec_lang['lpn_time_report_step']='خطوة زمن التقرير';
$ec_lang['lpn_time_report_start']='وقت بدء التقرير';
$ec_lang['lpn_time_clock_start']='وقت الساعة عند البداية';
$ec_lang['lpn_time_statistic']='الإحصاء';
$ec_lang['lpn_time_stat_none']='بلا';
$ec_lang['lpn_time_stat_averaged']='متوسط';
$ec_lang['lpn_time_stat_minimum']='أدنى';
$ec_lang['lpn_time_stat_maximum']='أقصى';
$ec_lang['lpn_time_stat_range']='المدى';
$ec_lang['lpn_time_clock_day']='اليوم {day}، {clock}';
$ec_lang['lpn_time_format_tip']='اكتب الوقت بالساعات والدقائق، مثل 2:30. الرقم المجرد يعني ساعات، فمثلاً 8 يعني ثماني ساعات. نصف الساعة هو 0:30.';
$ec_lang['lpn_time_running']='جارٍ تشغيل المحاكاة ممتدة الفترة.';
// lpn_time_no_engine says "connect to the internet", which is true only offline. For the other causes
// of a failed extended period run the same note ends in {reason}, one of the three sentences below.
$ec_lang['lpn_time_engine_fetch_failed']='فشل تنزيل حلّال EPANET. أعد تحميل الصفحة للمحاولة مرة أخرى؛ فقد يكون جدار حماية أو وكيل شبكة أو امتداد متصفح يحجبه.';
$ec_lang['lpn_time_engine_start_failed']='رفض المتصفح تشغيل حلّال EPANET. قد يكون WebAssembly معطَّلاً بإعداد أمني أو بامتداد.';
$ec_lang['lpn_time_engine_run_failed']='فشل تشغيل EPANET. هذا عيب في هذه الصفحة؛ استخدم الرابط {wrong} للإبلاغ عنه.';
$ec_lang['lpn_time_slider']='الوقت المنقضي من المحاكاة';
$ec_lang['lpn_time_no_period']='لا يضبط هذا المشروع محاكاة ممتدة الفترة، لذا توجد لحظة واحدة فقط لعرضها. اضبط مدة التشغيل الكلية في الإعدادات، الحساب، الوقت لتشغيل محاكاة ممتدة الفترة.';
$ec_lang['lpn_time_first']='الانتقال إلى البداية';
$ec_lang['lpn_time_prev']='خطوة للخلف';
$ec_lang['lpn_time_play']='تشغيل';
$ec_lang['lpn_time_play_tip']='تشغيل الرسم المتحرك';
$ec_lang['lpn_time_pause_tip']='إيقاف الرسم المتحرك مؤقتاً';
$ec_lang['lpn_time_pause']='إيقاف مؤقت';
$ec_lang['lpn_time_next']='خطوة للأمام';
$ec_lang['lpn_time_last']='الانتقال إلى النهاية';
$ec_lang['lpn_time_tank']='الصهريج';
$ec_lang['lpn_time_level']='منسوب الماء';
$ec_lang['lpn_time_run']='احسب';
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
$ec_lang['lpn_time_run_done']='انتهى التشغيل. أوقات الإبلاغ: {frames}. الوقت المستغرق: {secs} ث.';
$ec_lang['lpn_time_runbox_hide']='عدم إظهار هذا الصندوق مرة أخرى';
$ec_lang['lpn_settings_runbox']='إظهار صندوق تقدم التشغيل';
$ec_lang['lpn_settings_runbox_tip']='صندوق يبلّغ عن تقدم التشغيل ونتيجته. مع إيقافه، يذكر التشغيل المنتهي الشيء نفسه في سطر الحالة لبضع ثوانٍ بدلاً من ذلك. هذا إعداد لهذا المتصفح لا للمشروع.';
$ec_lang['lpn_time_run_failed']='لم يكتمل التشغيل، فلا توجد نتائج للأوقات اللاحقة.';
$ec_lang['lpn_time_run_report']='الحلّال (التشغيل): تقرير';
$ec_lang['lpn_time_run_report_copied']='نُسخ';
$ec_lang['lpn_time_run_report_tip']='التقرير النصي لآخر تشغيل: أعداد عناصر الشبكة، وخيارات التحليل، وهل تقارب، وحالة كل خطوة، وأي تحذيرات. يذكر رأسه الحلّال المستخدم، ويستخدم الحلّالان تخطيط تقرير EPANET وصياغته.';

$ec_lang['lpn_time_speed']='السرعة';
$ec_lang['lpn_time_speed_tip']='سرعة التشغيل';

// ---- The Settings box (ROADMAP Task 441) ----------------------------------------------------
// One box for everything that belongs to the whole project: Labels, Settings, Time and Coloring,
// with an index down the left and a search across the top. The section titles are not new keys --
// each borrows the name it already had (lpn_tool_labels, lpn_tool_settings, lpn_time_menu,
// lpn_settings_colors), so the box cannot drift from the doors that open it.
$ec_lang['lpn_settings_search']='البحث في الإعدادات';
// **AND-OF-WORDS, STATED AS SUCH** (Tom, 2026-09-23 (g): "can Settings filter work as an AND word
// search? I think it currently works as an entire string search."). It did -- filterSetboxContainer()
// tested the whole typed string as one substring. It now splits on whitespace and requires every
// word somewhere in a row's own searchable text (setboxUnitText()'s name+tip+aria-label+placeholder
// join), so "zoom label" finds a row without either word next to the other. His own sentence is the
// tip, verbatim.
$ec_lang['lpn_settings_search_tip']='اكتب كلمة أو عدة كلمات لرؤية الإعدادات التي تذكرها جميعاً.';
$ec_lang['lpn_settings_no_match']='لا يوجد إعداد يذكر تلك الكلمة.';
// The grab strip between the two panes (ROADMAP Task 576). An aria-label, so it is a NAME rather
// than an instruction: what the control adjusts, not how to operate it.
$ec_lang['lpn_setbox_divider']='عرض قائمة أقسام الإعدادات';
$ec_lang['lpn_rpane_empty']='لا شيء مثبَّت هنا بعد. كل ما يخص المشروع كله موجود في الإعدادات.';
$ec_lang['lpn_time_settings_open']='إعدادات الوقت';

// ---- The Settings box's four categories (ROADMAP Task 441, restructured) ---------------------
// Tom, 2026-08-18, using the box for the first time: the four sections it opened with were the
// four panels it had absorbed, which is a history rather than a structure. These are his own
// groupings. THERE IS NO SECTION CALLED "SETTINGS": the box is Settings, so nothing inside it
// repeats the word.
// "Symbology" is the standard word -- QGIS, ArcGIS and Bentley all use it -- and covers both the
// colour a value is drawn in and the label printed beside it.
// "Hydraulics" is EPANET's own name for the friction-method/accuracy/engine group, which also
// leaves room for its siblings (Quality, Reactions) as they arrive.
$ec_lang['lpn_settings_sec_symbology']='التصور المرئي';
$ec_lang['lpn_settings_sec_assets']='العناصر';
$ec_lang['lpn_settings_sec_calculation']='الحساب';
// ROADMAP Task 247. A customer label's CONTENT is the node rows above it (Tom: "Customer labels
// would follow Node styles"), so this section has one control and no checkboxes: how close the
// view has to be before a service is worth lettering.
$ec_lang['lpn_settings_sym_customer']='مشترك';
$ec_lang['lpn_labels_customer_note']='تعرض تسمية المشترك القيم المختارة هنا. وتُرسم بحجم النص نفسه لكل تسمية أخرى على الخريطة.';
// **THE ROW NAME IS lpn_settings_label_max_width NOW, NOT A KEY OF ITS OWN** (Tom, 2026-09-23:
// "Make the Customer labels and All labels zoom limits settings interfaces identical... Both to
// say 'Show labels when zoomed to this map width or less'"). KEY DELETED: lpn_labels_customer_width
// -- nothing renders it and nothing checks it; it was untranslated in every other language, so
// deleting it costs no translation. The tip stays its own key, since its WORDS differ from the
// all-labels tip (this row's own gate, plus the (e) qualifier that the all-labels limit wins).
$ec_lang['lpn_labels_customer_width_tip']='تُرسم تسميات المشتركين فقط عندما يكون منظور الخريطة بهذا العرض أو أضيق. اترك المربع فارغاً لرسمها عند كل تكبير. اكتب 0 لعدم رسم تسمية مشترك أبداً، عند أي تكبير. ليس لهذا أثر إذا كان أكبر من الإعداد المماثل لكل التسميات.';
// ROADMAP Task 247. The capture button beside the width above (Tom, 2026-09-19: "Widest view: Add a
// 'Use current view' button like the other one we restored in a different branch."). The SAME key
// name and the same words as that control, deliberately: it is one idea and a reader who has met it
// once must not have to learn a second wording for it.
$ec_lang['lpn_settings_label_use_view']='استخدام المنظور الحالي';
$ec_lang['lpn_settings_page']='الصفحة';
$ec_lang['lpn_saved_project']='محفوظ مع المشروع';
$ec_lang['lpn_saved_browser']='محفوظ في هذا المتصفح';
$ec_lang['lpn_saved_session']='غير محفوظ';
$ec_lang['lpn_settings_hydraulics']='الهيدروليكا';
$ec_lang['lpn_settings_quality']='جودة المياه';
$ec_lang['lpn_settings_quality_track']='نوع تحليل الجودة';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_quality_track_tip']='اختر ما يجب أن يتتبعه التشغيل عبر الأنابيب: مدة بقاء الماء في الشبكة، أو من أين جاء، أو مادة كيميائية تتفاعل أثناء انتقالها. المادة الكيميائية وحدها تحتاج إلى معاملات.';
$ec_lang['lpn_settings_quality_source']='عقدة التتبع';
$ec_lang['lpn_settings_quality_source_tip']='العقدة التي يُتتبَّع ماؤها. تُظهر كل عقدة أخرى عندئذ حصة مائها التي جاءت من تلك العقدة.';
$ec_lang['lpn_quality_none']='بلا شيء';
$ec_lang['lpn_quality_trace']='تتبع المصدر';
$ec_lang['lpn_quality_chemical']='مادة كيميائية تتفاعل';
$ec_lang['lpn_quality_needs_run']='تُنقل جودة المياه عبر الأنابيب مع سريان الماء، لذا تحتاج إلى محاكاة ممتدة الفترة: محرك EPANET ومدة تشغيل كلية. اضبط مدة التشغيل الكلية تحت الوقت، ثم اضغط زر احسب.';
// **THE CHEMICAL / REACTION MODE** (ROADMAP Task 566, dev/water-quality.md). EPANET's own words
// throughout: bulk and wall reaction coefficient, initial quality, concentration. The unit of a
// concentration is TEXT the document states beside the chemical name and is never converted, which
// is why there is no unit family and no unit key here.
// R-323: "Our interface is very clear that these don't matter to the calculations. But
// explanation aside, our interface is arguably less friendly than EPANET because they have a
// dropdown for Mass Units ... and they don't 'require' the chemical name." Split into a name (this
// key) and a Mass units dropdown (lpn_quality_mass_units) below, matching EPANET's own Parameter
// and Mass Units fields; the name is optional, exactly as EPANET's own is.
$ec_lang['lpn_quality_chemical_name']='المادة الكيميائية ووحداتها';
$ec_lang['lpn_quality_chemical_name_tip']='المادة الكيميائية المتتبَّعة، مثلاً الكلور. اتركه فارغاً لاستخدام التسمية الافتراضية في EPANET، وهي Chemical. تظهر في التقارير، لكنها لا تُستخدم في الحسابات.';
$ec_lang['lpn_quality_mass_units']='وحدات الكتلة';
$ec_lang['lpn_quality_mass_units_tip']='جزء الوحدات من إدخال الجودة، من خياري EPANET.';
$ec_lang['lpn_quality_unit_ug']='µg/L';
// R-322: "Quality tolerance: I don't see this in our interface. Is it missing?" "Relative
// diffusivity: I don't see this in our interface. Is it missing?" Both were carried in the file
// and handed to the engine with no box to read or change them from; EPANET's own names and its own
// defaults (0.01 and 1.0), shown only for a chemical, which is all either one means anything to.
$ec_lang['lpn_quality_tolerance']='سماحية الجودة';
$ec_lang['lpn_quality_tolerance_tip']='فرق التركيز الذي يعامل EPANET دونه كتلتين متجاورتين من الماء ككتلة واحدة. تستخدم القيمة الفارغة القيمة الافتراضية في EPANET وهي 0.01.';
// R-323: "We could put it in Properties, Find, and Tables as '{chemical} concentration', and that
// would be very cool." One template, read by qualityLabel() everywhere a concentration is named.
$ec_lang['lpn_quality_named_concentration']='تركيز {chemical}';
// R-349, the link half of R-323: linkQualityLabel()'s named-chemical case. A whole template
// ("Average" is never glued to lpn_quality_named_concentration's own string at render time).
$ec_lang['lpn_quality_named_avg_concentration']='متوسط تركيز {chemical}';
$ec_lang['lpn_quality_initial']='الجودة الابتدائية';
// Edited by TGH 2026-09-07
$ec_lang['lpn_quality_initial_tip']='كمية المادة الكيميائية عند هذه العقدة عند بدء التشغيل. يحتفظ الخزان بهذه القيمة طوال التشغيل، وهكذا يُذكر عادةً المتبقي الخارج من محطة معالجة. تعني القيمة الفارغة 0.';
$ec_lang['lpn_result_concentration']='التركيز';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_concentration_tip']='كمية المادة الكيميائية المتبقية عند هذه النقطة بعد النقل والتفاعل. الوحدات هي التي أُدخلت مع اسم المادة الكيميائية في الإعدادات، الحساب، جودة المياه.';
// **THE BOOSTER DOSE AND THE TANK MIXING MODEL** (ROADMAP Task 579), EPANET's `[SOURCES]` and
// `[MIXING]`. EPANET's own words throughout, and its own four source types and four mixing models,
// because an engineer choosing between them is choosing between real pieces of equipment and real
// tank behaviour. A source strength has no unit family for the same reason an initial quality has
// none: it is written in the units named beside the chemical, and nobody converts it.
$ec_lang['lpn_source_type']='نوع المصدر';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_type_tip']='نوع الجرعة التي تطبقها هذه العقدة على الماء المارّ بها. التركيز يعامل الماء الداخل إلى الشبكة هنا كأنه يصل بقيمة جودة المصدر. معزِّز الكتلة يضيف كتلة من المادة الكيميائية كل دقيقة، أياً كان التدفق. معزِّز نقطة الضبط يرفع تركيز الماء الخارج من هذه العقدة إلى قيمة جودة المصدر ولا يتجاوزها. معزِّز متناسب مع التدفق يضيف قيمة جودة المصدر إلى ما هو موجود بالفعل في الماء.';
// R-350: "Source type should default to none... it's ignored if Source Quality is blank." The
// disabled state's own word, shown only while the box beside it carries no quality.
$ec_lang['lpn_source_type_none']='بلا';
$ec_lang['lpn_source_type_concen']='التركيز';
$ec_lang['lpn_source_type_mass']='معزِّز الكتلة';
$ec_lang['lpn_source_type_setpoint']='معزِّز نقطة الضبط';
$ec_lang['lpn_source_type_flowpaced']='معزِّز متناسب مع التدفق';
$ec_lang['lpn_source_quality']='جودة المصدر';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_quality_tip']='قوة الجرعة. في كل الأنواع عدا معزز الكتلة هي تركيز، بالوحدات المسمّاة بجانب المادة الكيميائية في الإعدادات، الحساب، جودة المياه؛ وفي معزز الكتلة هي تدفق كتلة في الدقيقة. تعني القيمة الفارغة عدم وجود مصدر مادة كيميائية، وهو مكافئ وظيفياً للصفر.';
$ec_lang['lpn_source_pattern']='نمط المصدر';
$ec_lang['lpn_source_pattern_tip']='نمط زمني يُضرَب في الجرعة طوال التشغيل، لتغذية غير ثابتة. لا نمط يعني أن الجرعة واحدة في كل خطوة.';
$ec_lang['lpn_mixing_model']='نموذج الاختلاط';
$ec_lang['lpn_mixing_model_tip']='نموذج لكيفية اختلاط الماء الموجود في هذا الصهريج بالتدفق الداخل. يخلط الاختلاط الكامل كل التدفق الداخل فوراً مع حجم الصهريج كله. ويملأ اختلاط الحجرتين منطقة المدخل أولاً ثم يمرر الفائض إلى المنطقة الرئيسية. ويصرّف التدفق الانسدادي FIFO الماء بترتيب وصوله. ويكدّسه التدفق الانسدادي LIFO، فآخر ماء يدخل هو أول ماء يخرج. يؤثر الاختيار في عمر الماء والمتبقي، لا في الضغط أو التدفق.';
$ec_lang['lpn_mixing_mixed']='الاختلاط الكامل';
$ec_lang['lpn_mixing_2comp']='اختلاط الحجرتين';
$ec_lang['lpn_mixing_fifo']='تدفق انسيابي FIFO';
$ec_lang['lpn_mixing_lifo']='تدفق انسيابي LIFO';
$ec_lang['lpn_mixing_fraction']='نسبة الاختلاط';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mixing_fraction_tip']='حصة حجم الصهريج التي تشغلها منطقة المدخل، بين 0 و1. يستخدمها اختلاط الحجرتين فقط. اتركها فارغة ليكون الصهريج كله منطقة مدخل، وهذا ما يفترضه EPANET.';
$ec_lang['lpn_reaction_bulk']='معامل تفاعل الكتلة';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_bulk_tip']='التفاعل في متن الماء (انظر مساعدة EPANET)، ويُستخدم لكل أنبوب وصهريج لا يملك معاملاً منفرداً. الرقم السالب يحلّل المادة الكيميائية والرقم الموجب يزيدها. تعني القيمة الفارغة عدم وجود تفاعل في المتن.';
$ec_lang['lpn_reaction_wall']='معامل تفاعل الجدار';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_wall_tip']='التفاعل عند جدار الأنبوب، يُستخدم لكل أنبوب لا يحمل معامله الخاص. الرقم السالب يُحلِّل المادة الكيميائية. التفاعل من الرتبة الأولى ما لم يذكر ملف EPANET مستورَد رتبة أخرى، فالمعامل طول في اليوم، مكتوب بوحدة طول المشروع. المربع الفارغ يعني عدم وجود تفاعل جدار.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_pipe_tip']='هذا الأنبوب وحده. اتركه فارغاً ليستخدم الأنبوب المعامل المحدد للشبكة كلها تحت الإعدادات، جودة المياه.';
// The tank's own coefficient. EPANET's Tank properties call it exactly this, and the popup it
// stands in is a tank's, so the word "tank" would only be said twice.
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_tank_tip']='التفاعل في الماء المحفوظ في هذا الصهريج، كمعدل بوحدة 1/يوم. الرقم السالب يحلّل المادة الكيميائية والرقم الموجب يزيدها. يبقى الماء في الصهريج أطول بكثير مما يبقى في أي أنبوب، لذا فهنا غالباً يُفقد المتبقي. تعني القيمة الفارغة استخدام معامل التفاعل في المتن المضبوط للشبكة كلها في الإعدادات، الحساب، جودة المياه.';
// Three column headings, in tables whose tab already says what the parts are. Column width is king,
// so each drops the word "coefficient" that the popup label carries in full.
$ec_lang['lpn_reaction_bulk_short']='تفاعل الكتلة';
$ec_lang['lpn_reaction_wall_short']='تفاعل الجدار';
$ec_lang['lpn_reaction_tank_short']='التفاعل';
// The two unit words the coefficient labels are built from. Translatable, because the abbreviation
// for a day is not the same word everywhere.
$ec_lang['lpn_reaction_per_day']='1/يوم';
$ec_lang['lpn_reaction_day']='يوم';
// **THE FIVE A FILE COULD STATE AND NOTHING COULD SHOW** (Task 593). Net2 and Net3 both state all
// five; they parsed, round-tripped and reached the engine all along, and only the reader was
// missing. **Each tip says what the number DOES to the coefficients rather than restating the
// label**, because every one of these changes what a coefficient MEANS rather than scaling it --
// which is the whole reason the roadmap called a bare row worse than no row.
$ec_lang['lpn_reaction_order_bulk']='رتبة تفاعل المتن';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_order_bulk_tip']='الأس الذي يُرفع إليه التركيز في التفاعل داخل متن الماء. يُسمح بأي عدد حقيقي. القيمة الافتراضية 1، وتُستخدم في معظم نماذج تحلل الكلور. القيمة 0 تجعل المعدل مستقلاً عن كمية المادة الكيميائية الموجودة.';
$ec_lang['lpn_reaction_order_tank']='رتبة تفاعل الصهريج';
// **TANK REACTION ORDER EXISTS, AND THE TIP NOW SAYS WHERE** (Tom, 2026-09-07:
// "I am not finding that there is such a thing as tank reaction order. Please investigate."). It is
// EPANET's own `ORDER TANK` line in `[REACTIONS]`, and `EN_TANKORDER` in the toolkit; what it is
// missing is a box in EPANET's own interface, which is why looking for it there finds nothing. The
// tip carried a byte-identical copy of the BULK order tip until 2026-09-08, so it also never said
// what makes a tank order a separate number from a bulk one.
//
// The EPANET mention earns its place under the 2026-09-06 rule: a reader standing on this row who
// went looking for it in EPANET and did not find it is experiencing exactly that right now.
$ec_lang['lpn_reaction_order_tank_tip']='الأس الذي يُرفع إليه التركيز للتفاعل في الماء المحفوظ في صهريج، وهو منفصل عن رتبة تفاعل المتن ليتفاعل الصهريج برتبة تختلف عن الأنابيب. يُسمح بأي عدد حقيقي، والقيمة الافتراضية 1. يذكره EPANET في الملف باسم ORDER TANK ولا يوفر له مُدخلاً في واجهة EPANET.';
$ec_lang['lpn_reaction_order_wall']='رتبة تفاعل الجدار';
// Edited by TGH 2026-09-07
// R-324: "Our Wall reaction order tip is wrong. We need to say '1 means that the wall reaction is
// dependent on the concentration in the bulk flow. 0 means it is not.'" His exact words.
$ec_lang['lpn_reaction_order_wall_tip']='القيمة 1 تعني أن تفاعل الجدار يحدث وفق المعامل (المعاملات) المحددة. والقيمة 0 تعني أنه لا يحدث. هذا مفتاح تشغيل وإيقاف. القيمة الافتراضية 1.';
$ec_lang['lpn_reaction_order_zero']='0، رتبة صفرية';
$ec_lang['lpn_reaction_order_first']='1، رتبة أولى';
// **EPANET'S OWN HELP SAYS "Limiting Concentration"** (Tom, 2026-09-08, having checked it:
// *"Purge 'potential' from this subject."*). Three translators independently rendered the old
// English as a concentration, against the words in front of them, which is what sent him to the
// help. `Limiting Potential` is still the KEYWORD in an EPANET file's [REACTIONS] section and is
// still written and read verbatim there; this is the label a person reads.
$ec_lang['lpn_reaction_limiting']='التركيز الحدّي';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_limiting_tip']='تركيز تتجه إليه المادة الكيميائية بدلاً من أن تتحلل إلى لا شيء أو تنمو بلا نهاية. يتباطأ التفاعل مع اقتراب الماء منه ويتوقف عنده. استخدم وحدات متسقة. لا حد إذا تُرك فارغاً.';
$ec_lang['lpn_reaction_rough_corr']='ارتباط الخشونة';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_rough_corr_tip']='عامل يربط معامل تفاعل الجدار بخشونة كل أنبوب، فيتفاعل الأنبوب الأخشن أسرع. عند ضبطه، يُحسب معامل جدار لكل أنبوب من خشونته، ولا يُستخدم معامل الجدار الواحد أعلاه. لا يُستخدم إذا تُرك فارغاً.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_note']='لا تقدّم هذه الصفحة معامل تفاعل خاصاً بها. لا يوجد اختبار قياسي لمعامل كهذا، وتختلف القيم الميدانية المنشورة لنفس نوع الماء بمقدار عشرة أضعاف، فأي رقم يُقدَّم هنا سيُقرأ على أنه توصية. أدخل رقماً قِسته أو رقماً يمكنك الاستشهاد به، أو اترك المربعات فارغة لمادة كيميائية لا تتفاعل.';
// **PUMP ENERGY AND COST** (ROADMAP Task 566, dev/pump-energy.md). EPANET's own words: efficiency,
// price, demand charge, energy pattern. The one section of this page whose answer is money, so the
// wording has to be careful in two places: there is no default price and the note says why, and the
// currency is a LABEL the user types, never a unit this page converts.
$ec_lang['lpn_settings_energy']='الطاقة';
// The Reports fly-out (Tom, 2026-09-04). The parent says "report" once, so no row under it has to;
// the BOX titles still name the objects themselves, which is why lpn_energy_title and
// lpn_time_run_report keep the word and lpn_energy_menu and lpn_reports_epanet do not.
$ec_lang['lpn_reports_menu']='التقارير';
// Edited by TGH 2026-09-07
// Row label only (the box title is lpn_time_run_report). Tom, 2026-10-07: no row carries '(EPANET)';
// the tips say where a report comes from. Run is EPANET's verbatim report.
$ec_lang['lpn_reports_epanet']='الحلّال (التشغيل)';
$ec_lang['lpn_energy_title']='طاقة المضخة: تقرير';
$ec_lang['lpn_energy_menu']='طاقة المضخة';
$ec_lang['lpn_energy_efficiency']='كفاءة المضخة (بالمئة)';
$ec_lang['lpn_energy_efficiency_tip']='الكفاءة الكهرومائية المستخدمة لكل مضخة لا تحمل منحنى كفاءة خاصاً بها. يستخدم EPANET 75 بالمئة إن لم يُذكر شيء.';
$ec_lang['lpn_energy_price']='سعر الطاقة';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_tip']='تكلفة كيلوواط ساعة واحد. تنطبق على كل مضخة لا يخصها سعر منفرد. تعني القيمة الفارغة 0.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_pump_price_tip']='تكلفة كيلوواط ساعة واحد عند هذه المضخة. تعني القيمة الفارغة استخدام السعر المضبوط للشبكة كلها في الإعدادات، الطاقة.';
$ec_lang['lpn_energy_price_pattern']='نمط السعر';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_pattern_tip']='نمط يُضرَب في السعر عند كل خطوة، وبهذا يُحدَّد سعر خارج أوقات الذروة. اتركه فارغاً ليبقى سعر واحد طوال التشغيل.';
$ec_lang['lpn_energy_demand_charge']='رسم ذروة الطلب';
$ec_lang['lpn_energy_demand_charge_tip']='لكل كيلوواط من ذروة الحمل التي تطلبها المضخات';
$ec_lang['lpn_energy_currency']='العملة';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_currency_tip']='نص يُطبع بجانب كل قيمة تكلفة. هو تسمية فقط؛ استخدم عملة واحدة في كل مكان.';
$ec_lang['lpn_energy_kwh']='kWh';
$ec_lang['lpn_energy_kw']='kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_note']='لا تقدّم هذه الصفحة سعراً خاصاً بها. تعتمد تكلفة الطاقة على شركة المياه والبلد والساعة والسنة، فأي رقم يُقدَّم هنا سيُقرأ على أنه توصية. أدخل السعر من تعرفتك الخاصة.';
$ec_lang['lpn_energy_needs_run']='طاقة المضخة هي القدرة متكاملة عبر التشغيل، لذا تحتاج إلى محاكاة ممتدة الفترة: محرك EPANET ومدة تشغيل كلية. اضبط مدة التشغيل الكلية في الإعدادات، الحساب، الوقت، ثم اضغط زر احسب، ثم افتح المياه، التقارير، طاقة المضخة.';
$ec_lang['lpn_energy_no_pumps']='لا تحتوي هذه الشبكة على مضخات، فلا شيء يستمد قدرة.';

// ---- The scenario comparison (the planning engineer's wish-list row 2) ------------------------
// One row per scenario, solved from a copy. The two column headings this borrows rather than
// re-keying are lpn_scenario_label and lpn_scenario_overrides, which already name the same two
// things in the scenario menu.
$ec_lang['lpn_scncmp_title']='مقارنة السيناريوهات';
$ec_lang['lpn_scncmp_menu_tip']='جدول السيناريوهات مع عدد التجاوزات وأدنى ضغط وأعلى سرعة لكل منها، وجدول نتائج حسب العنصر يمكن نسخه إلى جدول بيانات';
$ec_lang['lpn_scncmp_running']='جارٍ حل كل سيناريو…';
$ec_lang['lpn_scncmp_empty']='لم يُرسم شيء بعد، فلا شيء ليُحل.';
$ec_lang['lpn_scncmp_col_maxvelocity']='أعلى سرعة';
$ec_lang['lpn_scncmp_same']='متطابق في كل سيناريو';
$ec_lang['lpn_scncmp_period_note']='حيث يكون للسيناريو مدة تشغيل كلية، فإن أدنى ضغط وأعلى سرعة فيه هما القيمتان القصويان للشبكة كلها، عند الزمن المعروض.';
$ec_lang['lpn_scncmp_current']='(مفتوح حالياً)';
$ec_lang['lpn_scncmp_note']='يُحل كل سيناريو من نسخة من الرسم. لا شيء هنا يغيّر المشروع، ويبقى السيناريو الذي تعمل فيه كما كان.';
$ec_lang['lpn_energy_over']='لمحاكاة ممتدة الفترة مدتها {time}';
$ec_lang['lpn_energy_col_pump']='المضخة';
$ec_lang['lpn_energy_col_running']='% من التشغيل';
$ec_lang['lpn_energy_col_effic']='الكفاءة';
$ec_lang['lpn_energy_col_avg_kw']='متوسط kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_col_avg_kw_tip']='متوسط القدرة المستخدمة أثناء عمل هذه المضخة. لا يُحسب المتوسط على فترات التوقف، فالمضخة التي توقفت معظم محاكاة الفترة الممتدة لا تزال تُبلِّغ عن القدرة التي استخدمتها أثناء عملها.';
$ec_lang['lpn_energy_col_peak_kw']='ذروة kW';
$ec_lang['lpn_energy_col_cost']='التكلفة';
$ec_lang['lpn_energy_total_kwh']='الطاقة المستخدمة';
$ec_lang['lpn_energy_total_energy_cost']='تكلفة الطاقة';
$ec_lang['lpn_energy_peak_kw']='ذروة استخدام القدرة';
$ec_lang['lpn_energy_total_demand_charge']='تكلفة ذروة الطلب';
$ec_lang['lpn_energy_total_cost']='التكلفة الإجمالية';

// ---- The Status report (ROADMAP Task 716) and the Full report (ROADMAP Task 715) --------------
// EPANET's own Report menu, Status and Full: Status lists what changed over an extended period
// simulation, in time order; Full lists every node and every link at every reporting time step.
// Both read the run's own frames (js/lpn-time.js), so neither is a second computation.
// **THE ROW AND THE BOX TITLE BOTH SAY "Status changes"** (Tom, 2026-10-07), so menu and box agree.
$ec_lang['lpn_reports_status']='تغيّرات الحالة';
$ec_lang['lpn_reports_status_tip']='جدول زمني متسلسل لتغيّرات الحالة المقروءة من خطوات EPANET الزمنية لآخر محاكاة ممتدة الفترة: فتح المضخات والصمامات أو إغلاقها، وامتلاء الصهاريج أو تفريغها أو امتلاؤها كلياً أو نفادها، والخطوات التي لم تتقارب تماماً.';
$ec_lang['lpn_status_title']='تغيّرات الحالة';
$ec_lang['lpn_status_needs_run']='يسرد تقرير الحالة ما تغيّر خلال محاكاة ممتدة الفترة. اضبط مدة التشغيل الكلية في الإعدادات، الحساب، الزمن، ثم اضغط احسب، ثم افتح المياه، التقارير، تغيّرات الحالة.';
$ec_lang['lpn_status_empty']='لم تتغيّر حالة أي شيء خلال هذا التشغيل.';
$ec_lang['lpn_status_col_event']='الحدث';
$ec_lang['lpn_status_opened']='{type} {id} مفتوح الآن';
$ec_lang['lpn_status_closed']='{type} {id} مغلق الآن';
$ec_lang['lpn_status_filling']='{type} {id} يمتلئ الآن';
$ec_lang['lpn_status_emptying']='{type} {id} يُفرَّغ الآن';
$ec_lang['lpn_status_full']='{type} {id} ممتلئ الآن';
$ec_lang['lpn_status_dry']='{type} {id} فارغ الآن';
$ec_lang['lpn_status_no_converge']='لم يتقارب الحل الهيدروليكي عند هذه الخطوة تماماً؛ الأرقام المعروضة هي آخر تكرار له.';
$ec_lang['lpn_status_note']='مقروء من التشغيل الممتد الفترة نفسه الذي تقرأ منه لوحة الجداول والتقرير الكامل. يُدرَج التغيير فقط، وليس كل خطوة.';

// Same rule as Status above: the row says "Full", the box says "Full report".
$ec_lang['lpn_reports_full']='الكامل';
$ec_lang['lpn_reports_full_tip']='جدول بكل العقد والروابط عند كل خطوة زمنية للإبلاغ في آخر تشغيل';
$ec_lang['lpn_full_title']='التقرير الكامل';
$ec_lang['lpn_full_needs_run']='يدرج التقرير الكامل كل عقدة وكل رابط عند كل خطوة زمنية للتقرير. اضغط احسب، ثم افتح المياه، التقارير، الكامل.';
$ec_lang['lpn_full_note']='صف واحد لكل عقدة أو رابط لكل خطوة زمنية للتقرير، بالوحدات المعروضة في لوحة الجداول. وتكون الخلية فارغة حيث لا تكون للعقدة أو الرابط تلك الكمية. يحمل التنزيل أو النسخ أو الطباعة كل خطوة زمنية؛ ويعرض الجدول أدناه واحدة في كل مرة.';
$ec_lang['lpn_full_step_label']='خطوة الزمن';
$ec_lang['lpn_full_download_csv']='تنزيل CSV';
$ec_lang['lpn_full_print']='طباعة التقرير';
$ec_lang['lpn_full_col_time']='الزمن (hr)';
$ec_lang['lpn_full_col_type']='النوع';
$ec_lang['lpn_heading_unit']='{label} ({unit})';
$ec_lang['lpn_result_concentration_short']='التركيز';
$ec_lang['lpn_quality_named_concentration_short']='تركيز {chemical}';
$ec_lang['lpn_full_row_count']='الصفوف ({n}).';

// ---- The Calibration report (ROADMAP Task 601) -------------------------------------------------
// EPANET's Report > Calibration and its three tabbed pages, with EPANET's own column names (EPANET
// 2.2 manual, section 9.6). Mean error is EPANET's term for the mean ABSOLUTE difference. "Num obs"
// is EPANET's own column heading, kept short because results columns are narrow.
// lpn_calib_missing: keep in step with feat/profile-file's lpn_profile_file_missing (Task 604), the same sentence.
$ec_lang['lpn_reports_calib']='المعايرة';
$ec_lang['lpn_reports_calib_tip']='قارن بيانات القياس الميداني من ملف معايرة بآخر تشغيل: الإحصاءات، ومخطط ارتباط، ومقارنات المتوسطات.';
$ec_lang['lpn_calib_title']='المعايرة: تقرير';
$ec_lang['lpn_calib_param']='المعامل';
$ec_lang['lpn_calib_param_tip']='الكمية التي يقيسها ملف المعايرة. يُحتفَظ بملف واحد لكل معامل.';
$ec_lang['lpn_calib_load']='تحميل ملف المعايرة…';
$ec_lang['lpn_calib_load_tip']='ملف نصي في كل سطر منه معرّف موقع ووقت وقيمة مقيسة. يُقاس الوقت من بداية المحاكاة، بالساعات العشرية أو بصيغة ساعات:دقائق. تبدأ الفاصلة المنقوطة تعليقاً. السطر الذي فيه وقت وقيمة فقط يخص الموقع المذكور فوقه.';
$ec_lang['lpn_calib_none']='لم يُحمَّل ملف معايرة لهذا المعامل.';
$ec_lang['lpn_calib_session']='يُحتفَظ بملف المعايرة لهذه الجلسة فقط. ولا يُحفظ مع المشروع ولا على هذا الجهاز.';
$ec_lang['lpn_calib_file']='{file}: القياسات ({n}) في المواقع ({m}).';
$ec_lang['lpn_calib_units']='تُقرأ قيم الملف بوحدات هذا المشروع: {unit}.';
$ec_lang['lpn_calib_missing']='مذكورة في الملف لكنها ليست في هذه الشبكة: {ids}.';
$ec_lang['lpn_calib_missing_count']='قياسات تم تخطيها لأن موقعها ليس في هذه الشبكة: {n}.';
$ec_lang['lpn_calib_bad_lines']='سطور تعذّرت قراءتها وتم تخطيها: {lines}';
$ec_lang['lpn_calib_outside']='قياسات خارج الأوقات التي أبلغ عنها هذا التشغيل، تم تخطيها: {n}.';
$ec_lang['lpn_calib_no_value']='قياسات بلا قيمة محسوبة في وقتها، تم تخطيها: {n}.';
$ec_lang['lpn_calib_single']='هذا تشغيل لفترة واحدة، فتُقارَن كل قياس بنتيجته الوحيدة، أياً كان الوقت المذكور في الملف.';
$ec_lang['lpn_calib_needs_run']='لا توجد نتائج للمقارنة بعد. يمتلئ التقرير بمجرد حساب الشبكة.';
$ec_lang['lpn_calib_no_pairs']='تعذّرت مقارنة أي قياس، فلا شيء يُرسم.';
$ec_lang['lpn_calib_tab_stats']='الإحصاءات';
$ec_lang['lpn_calib_tab_corr']='مخطط الارتباط';
$ec_lang['lpn_calib_tab_means']='مقارنات المتوسطات';
$ec_lang['lpn_calib_col_location']='الموقع';
$ec_lang['lpn_calib_col_n']='عدد المشاهدات';
$ec_lang['lpn_calib_col_obs_mean']='المتوسط المرصود';
$ec_lang['lpn_calib_col_sim_mean']='المتوسط المحسوب';
$ec_lang['lpn_calib_col_mean_err']='متوسط الخطأ';
$ec_lang['lpn_calib_col_mean_err_tip']='متوسط الفروق المطلقة بين كل قيمة مرصودة والقيمة المحسوبة في الوقت نفسه.';
$ec_lang['lpn_calib_col_rms_err']='خطأ RMS';
$ec_lang['lpn_calib_col_rms_err_tip']='الجذر التربيعي لمتوسط مربعات الفروق بين القيم المرصودة والمحسوبة.';
$ec_lang['lpn_calib_network']='الشبكة';
$ec_lang['lpn_calib_corr_means']='الارتباط بين المتوسطات: {r}';
$ec_lang['lpn_calib_corr_none']='الارتباط بين المتوسطات: يحتاج إلى موقعين على الأقل يختلف متوسطاهما.';
$ec_lang['lpn_calib_axis_obs']='المرصود: {q}';
$ec_lang['lpn_calib_axis_sim']='المحسوب: {q}';
$ec_lang['lpn_calib_observed']='المرصود';
$ec_lang['lpn_calib_computed']='المحسوب';
$ec_lang['lpn_calib_point']='{id}، {time}: المرصود {o}، المحسوب {s}';
$ec_lang['lpn_calib_corr_note']='كل نقطة تمثل قياساً واحداً. وكلما اقتربت النقاط من الخط القطري اقتربت القيم المحسوبة من المرصودة.';
$ec_lang['lpn_calib_ts_point']='مقيس عند {id}، {time}: {v}';
$ec_lang['lpn_calib_ts_note']='الحلقات هي القيم المقيسة من ملف المعايرة.';
$ec_lang['lpn_energy_no_price']='لم يُذكر سعر للطاقة، فكل تكلفة هنا صفر. اضبط سعراً تحت الإعدادات، الطاقة.';
// The sibling of the line above, and the difference between them is the whole of Task 581: a file
// that states a price of zero is not a file that states no price, and the report must not say the
// second when the document says the first. All three EPA reference networks state zero.
$ec_lang['lpn_energy_price_zero']='تذكر هذه الشبكة سعراً قدره صفر، فكل تكلفة هنا صفر. غيّره تحت الإعدادات، الطاقة.';
$ec_lang['lpn_energy_curve_note']='تستدعي هذه المضخات منحنى كفاءة بلا نقاط: {ids}. عملت بالكفاءة المحددة للشبكة كلها.';
// The Labels lists' two narrowest column headings, which are a column three characters wide each.
// The decimals column is headed by an EXAMPLE of what it does -- and the example is translatable
// because the DECIMAL SEPARATOR is a locale fact (Tom, 2026-08-18: "We could translate to '0,000'
// where needed"), not punctuation to copy. Write your own locale's separator; keep three decimals.
// "Drop" heads the priority column (Task 445): the number says the order values and labels are
// given up in, and the term of art, Priority, lives in the heading's own tip. It replaced an icon,
// so it must stay about as short as one -- a heading that needs a wider box is the wrong word.
$ec_lang['lpn_labels_col_decimals_example']='0.000';
$ec_lang['lpn_labels_col_drop']='حذف';

// ---- Task 441 follow-up: the two symbology groups each carry a colour scheme -----------------
// A third sub-heading over the two controls that are about a node label and a link label alike.
// "Node and link" rather than "Both": it names the two things, which survives translation into a
// language with no single word for the pair.
$ec_lang['lpn_settings_sym_all']='العقد والروابط';
// THE RANGE ALLOCATION MODES, which decide where one colour stops and the next begins. Named for
// what they DO to the numbers, in the vocabulary QGIS, ArcGIS and every GIS textbook already use --
// a translator should reach for their own discipline's standard term rather than a literal
// rendering. Two carry the method's own proper name in brackets (Jenks is a person); keep it.
// "Pressure" is not an algorithm at all: it is a set of thresholds out of a design standard, and it
// is offered only while pressure is the quantity being coloured.
$ec_lang['lpn_color_mode_equal']='فترات متساوية';
$ec_lang['lpn_color_mode_quantile']='الشرائح الكمية (عدد متساوٍ)';
$ec_lang['lpn_color_mode_jenks']='الفواصل الطبيعية (جينكس)';
$ec_lang['lpn_color_mode_stddev']='الانحراف المعياري';
$ec_lang['lpn_color_mode_pretty']='مقرّبة (أرقام لطيفة)';
$ec_lang['lpn_color_mode_log']='لوغاريتمي';
$ec_lang['lpn_color_mode_manual']='يدوي';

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
$ec_lang['lpn_library_menu']='المكتبات';
// The three section names. Each is the word EPANET's own input file uses for the section, because
// that is the word every water-network user and every tutorial already has -- see the note in
// dev/scripts/glossary.json about deferring to a discipline's standard term.
$ec_lang['lpn_library_patterns']='الأنماط';
// **THE SYNONYMS ARE TOM'S OWN, GIVEN 2026-08-24**, which is the written permission this array
// requires. "Pattern" is the discipline's standard term and stays the label; the payload exists so
// a translator who cannot recover the concept from that one word has the shape of it.
//
// "Run" was on his list and he struck it the same day, on the collision: this page's Run is the
// button that plays an extended-period simulation back, so a translator reaching for their word for
// a program run would have named the wrong thing. Tom: *"Yes. It's not the best term."*
$ec_lang['lpn_library_patterns_tip']='النمط قائمة مضاعِفات تتكرر. يُطبَّق كل مضاعِف لخطوة زمنية واحدة من النمط، فتصنع 24 رقماً بخطوة ساعة واحدة يوماً يتكرر. الطلب 10 بمضاعِف 1.5 يصبح 15 في تلك اللحظة.';
$ec_lang['lpn_library_curves']='المنحنيات';
$ec_lang['lpn_library_curves_tip']='علو المضخة أو كفاءتها مقابل التدفق، وفاقد الصمام مقابل التدفق، أو حجم الصهريج مقابل العمق';
// **CURVES IS AN EDITOR** (Task 586). It was a read-only report about pumps until the curves became
// document objects of their own, and the note said so; it now says what the box does and where a
// curve is pointed at an element from.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curves_note']='تُرفَق المنحنيات بالمضخات والصمامات. بالنسبة لمنحنى علو المضخة، يستخدم التشغيل منحنى موائَماً عبر النقاط كما هو معروض؛ وبالنسبة لكل نوع آخر، يصل بين النقاط بخطوط مستقيمة كما هو معروض.';
$ec_lang['lpn_library_curve_add']='إضافة منحنى';
// **THE HEADER READS LIKE EPANET'S OWN CURVE EDITOR** (Tom, 2026-09-05: *"Just to be parallel with
// EPANET, put pump ID (with new ID label above it) and Description on row/line 1 and Type selector
// and Equation (for pump head) on row/line 2."*). EPANET calls the control "Curve Type", so that is
// what it is called here; `lpn_library_curve_type_tip` above stays as its tip, where the longer sentence
// belongs.
$ec_lang['lpn_library_curve_type']='نوع المنحنى';
// **THE FIT, WRITTEN OUT, AND IT IS DERIVED AND STORED NOWHERE.** EPANET's curve editor prints the
// fitted equation under the type; this one prints the same thing for a pump head curve and nothing
// at all for a kind that has no equation, because a placeholder there would be a promise of an
// answer that does not exist.
$ec_lang['lpn_library_curve_equation']='المعادلة';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curve_equation_tip']='المنحنى الموائَم عبر النقاط، والخط المرسوم في الرسم البياني أدناه. يُحسب من النقاط في كل مرة يُعرض فيها ولا يُحفظ أبداً، وأرقامه بالوحدات التي يعرضها الجدول أعلاه. يعمل الحلّال المدمج على هذه المعادلة؛ أما محرك EPANET فيقرأ النقاط نفسها.';
// **NOW A GRID, SO THIS SENTENCE IS ABOUT PASTING INTO ONE** (Tom, 2026-09-05: *"The line given is
// worse than EPANET, and it really can't take a spreadsheet paste."*). Shown once under the section
// heading rather than once per curve, so it is a note and no longer a tip.
$ec_lang['lpn_library_curve_values_tip']='حدد عموداً واحداً أو عمودين في جدول بيانات، وانسخهما، والصقهما في أول خلية تريد أن يستقرا فيها. تُضاف الصفوف كلما احتيج إليها. يمكنك أيضاً لصق أسطر منسوخة مباشرة من ملف EPANET، بما في ذلك اسم المنحنى.';
// EPANET states a curve's description in the comment above its rows, and this page has read it and
// written it back since Task 586 without showing it to anybody.
$ec_lang['lpn_library_curve_remove_point']='إزالة هذه النقطة';
// The OUT direction of ROADMAP Task 186: two columns, tab separated, ready to paste into a
// spreadsheet. The prompt is what a browser that refuses the clipboard gets instead.
$ec_lang['lpn_library_curve_copy']='نسخ النقاط';
$ec_lang['lpn_library_curve_copy_tip']='ينسخ كل نقطة كعمودين، جاهزين للصق في جدول بيانات.';
$ec_lang['lpn_library_curve_copy_manual']='نسخ هذه النقاط';
$ec_lang['lpn_library_curve_used_by']='العناصر التي تستخدم هذا المنحنى';
$ec_lang['lpn_library_curve_unused']='لا شيء يستخدم هذا المنحنى.';
// **A CURVE IN USE IS NOT DELETED.** A junction with no pattern still has a steady demand, so
// clearing a pattern reference is harmless; a pump with no curve is a lossless connection, so the
// same gesture would quietly turn a pumped system into an open one. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_curve_in_use']='يُستخدم هذا المنحنى في العناصر ({count}): {ids}. وجّهها إلى منحنى آخر أولاً، ثم احذف هذا.';
// The two column headings for a curve this page does not compute with -- a tank volume curve, or one
// a file stated that nothing here reads. Naming a quantity would be inventing one.
$ec_lang['lpn_library_curve_x']='X';
$ec_lang['lpn_library_curve_y']='Y';
// ---- THE PIPE TYPE LIBRARY (Task 465) --------------------------------------------------------
// A definition several pipes refer to for their physical properties. Bound by ID and never by name:
// a library that matches its items by LABEL re-points every reference the moment two labels collide
// (dev/pipe-library-design.md §4), so the picker shows the name and the document stores the id.
$ec_lang['lpn_library_pipetypes']='أنواع الأنابيب';
$ec_lang['lpn_library_pipetypes_tip']='نوع الأنبوب تعريف يمكن أن تستند إليه عدة أنابيب لقطرها وخشونتها ومعاملات تفاعلها. تعديل التعريف يعدّل كل أنبوب يستخدمه.';
// **WHAT A DEFINITION CONTAINS IS THE USER\'S CHOICE**, and the note has to say so: a type that
// states a roughness and no diameter is the way a real approved-materials table handles two ages of
// the same material, and it is the half of Tom\'s shape that makes the feature work.
$ec_lang['lpn_library_pipetypes_note']='لكل مشروع مكتبة أنواع أنابيب منفصلة. يمكن ترك الخصائص فارغة في تعريف نوع الأنبوب؛ فمثلاً قد يحدد نوع الأنبوب خشونة دون قطر. تُعيَّن أنواع الأنابيب للأنابيب في خصائص الأنبوب. تعديل تعريف هنا يغيّر كل أنبوب يشير إليه.';
$ec_lang['lpn_library_pipetype_add']='إضافة نوع أنبوب';
$ec_lang['lpn_library_pipetype_blank_tip']='الخصائص الفارغة في تعريف نوع الأنبوب تُترك لتُدخَل لكل أنبوب على حدة.';
$ec_lang['lpn_library_pipetype_used_by']='الأنابيب التي تستخدم هذا النوع';
$ec_lang['lpn_library_pipetype_unused']='لا شيء يستخدم نوع الأنبوب هذا.';
// A TYPE IN USE IS NOT DELETED, for the reason the curve above is not: deleting it would change the
// diameter and the roughness of every pipe that stated it, in silence. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_pipetype_in_use']='نوع الأنبوب هذا مستخدَم في الأنابيب ({count}): {ids}. افصله عنها قبل حذفه.';
// The pipe popup\'s own selector and the two controls beside it.
$ec_lang['lpn_field_pipetype']='نوع الأنبوب';
$ec_lang['lpn_field_pipetype_tip']='نوع الأنبوب من مكتبة المشروع الذي يستخدمه هذا الأنبوب. الخصائص المضمَّنة في نوع الأنبوب معطَّلة للتعديل هنا. افصل نوع الأنبوب لتفعيل التعديل هنا.';
$ec_lang['lpn_pipetype_none']='لم يُختر نوع أنبوب';
$ec_lang['lpn_pipetype_detach']='فصل عن نوع الأنبوب';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pipetype_detach_tip']='انسخ القيم التي يقرؤها هذا الأنبوب من نوعه إلى الأنبوب نفسه وتوقف عن استخدام النوع. لا تتغير قيم الأنبوب الآن، وتُحرَّر هذه القيم هنا من الآن فصاعداً.';
// ---- THE FITTINGS LIBRARY (ROADMAP Task 590, dev/pipe-library-design.md §3) ----
// A pipe's minor loss is a SUM of named fittings and quantities -- Crane Technical Paper 410's
// additive-K method, which is what Bentley's Minor Loss Collection and KYPipe's SigmaM both offer.
// Bound by id like the pipe types above it, and for the same Bentley finding.
$ec_lang['lpn_library_fittings']='التجهيزات';
$ec_lang['lpn_library_fittings_tip']='تجهيزات ذات معاملات فقد موضعي مجمّعة في قوائم';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_fittings_note']='لكل مشروع مكتبة تجهيزات خاصة به. تحتوي قائمة التجهيزات على تجهيزات لكل منها كمية، وتُجمع في معامل فقد موضعي واحد. يمكن للأنابيب وأنواع الأنابيب أن تستند إلى قائمة.';
// **WHERE THE OFFERED NUMBERS CAME FROM, STATED TO THE READER RATHER THAN ONLY IN THE SOURCE.** An
// unsourced coefficient is worse than none, because it looks authoritative; and a coefficient is a
// starting point, since the real one depends on the size and the make of the fitting. This names
// EPANET because the reader is looking at its numbers right now, which is the test that mention has
// to pass (dev/language-strings.md).
$ec_lang['lpn_library_fittings_source']='التجهيزات المعروضة هنا هي الثلاثة عشر الواردة في الجدول 3.3 من دليل مستخدم EPANET 2.2. اختيار واحد منها ينسخ معامله إلى الصف، حيث يمكن تغييره. يعتمد المعامل على حجم التجهيزة وصنعها، فاعتبر الجدول نقطة بداية لا قيماً نهائية.';
$ec_lang['lpn_library_fittings_add']='إضافة قائمة تجهيزات';
$ec_lang['lpn_library_fittings_used_by']='الأنابيب التي تستخدم قائمة التجهيزات هذه';
$ec_lang['lpn_library_fittings_unused']='لا شيء يستخدم قائمة التجهيزات هذه.';
// A LIST IN USE IS NOT DELETED, for the reason a pipe type in use is not: it would change the minor
// loss of every pipe that referred to it, in silence. {count} and {ids} are placeholders (Task 193).
$ec_lang['lpn_library_fittings_in_use']='قائمة التجهيزات هذه مستخدَمة في الأنابيب ({count}): {ids}. افصلها عنها قبل حذفها.';
// Importing libraries out of another project file (ROADMAP Task 611). ONE WIZARD, ONE DOOR: the
// Import libraries row under File, and nothing in the Libraries box (Tom, 2026-09-18: 'Remove
// buttons except at the File menu.'). The label and its tip name no particular library, because
// the FILE decides what is on offer rather than whatever section anybody was looking at.
$ec_lang['lpn_library_import']='المكتبات…';
$ec_lang['lpn_library_import_tip']='اختر ملف مشروع آخر وانسخ مكتبات كاملة منه إلى هذا المشروع. يُتخطى ويُدرَج كل ما اسمه مستخدَم هنا بالفعل، فلا يتغيّر شيء لديك بالفعل.';
// The chooser, which is step 2 of the wizard: what the chosen file turned out to hold. The count
// beside each name is the only thing on that screen that says what the file actually has in it.
$ec_lang['lpn_library_import_choose']='اختر ما تريد نسخه من {file}';
$ec_lang['lpn_library_import_count']='{name} ({count})';
$ec_lang['lpn_library_import_note']='تُنسخ كل مكتبة تحدّدها بكاملها. احذف ما لا تريده بعد ذلك، بالطريقة نفسها التي تحذف بها أي إدخال آخر.';
$ec_lang['lpn_library_import_go']='استيراد';
$ec_lang['lpn_library_import_no_libraries']='لا يملك ملف المشروع ذلك أي مكتبات لنسخها.';
$ec_lang['lpn_library_import_heading']='مستورَد من {file}';
$ec_lang['lpn_library_import_added']='نُسخ: {names}';
$ec_lang['lpn_library_import_conflict']='تُخُطِّي، لأن هذا المشروع يملك بالفعل واحداً بالاسم نفسه: {names}. لم يتغيّر شيء هنا. أعد تسمية أحدهما واستورد مرة أخرى إذا أردت كليهما.';
// Said under ONE library's heading in the receipt, where 'these' is that library. The whole-file
// case is lpn_library_import_no_libraries above, which has no heading over it to lean on.
$ec_lang['lpn_library_import_none']='لا يملك ملف المشروع ذلك شيئاً من هذه لنسخه.';
$ec_lang['lpn_library_import_curve_shape']='استُوردت هذه المنحنيات تماماً كما كُتبت في الملف، ولا يمكن لتشغيل استخدام أي منها حتى يرتفع عمودها الأول من كل نقطة إلى التي تليها: {names}';
$ec_lang['lpn_library_import_needs_fittings']='تشير أنواع الأنابيب هذه إلى قائمة تجهيزات ليست في هذا المشروع: {names}. استورد مكتبة التجهيزات من الملف نفسه لحل هذه الإشارات.';
// Said in the CHOOSER, above the Import button, and never in the receipt: it is a fact to weigh
// before importing, not a note about what has already been done. A DISCLOSURE and not an offer to
// convert, because changing a unit on this page reinterprets a typed number rather than converting
// it, and a number that came from a file is the user's. {name} is the quantity, {mine} and {theirs}
// the two unit labels, each read off this project's own unit selector.
// WORDED BY TOM, 2026-09-18, after using it: 'This is too wordy and confusing. Have mercy on the
// humans.' It opens with the word Warning and says Not recommended because he wants the
// discouragement explicit; the per-quantity lines below carry the whole of the detail. Do not
// restore the longer explanation, and do not add a convert button it would read as offering.
$ec_lang['lpn_library_import_units']='تحذير: عدم تطابق الوحدات. سيُستورد كما هو. غير مُوصى به.';
$ec_lang['lpn_library_import_units_line']='{name}: يعرض هذا المشروع {mine}، ويعرض الملف {theirs}.';
$ec_lang['lpn_fitting_qty']='الكمية';
$ec_lang['lpn_fitting_name']='التجهيزة';
$ec_lang['lpn_fitting_k']='المعامل';
$ec_lang['lpn_fitting_add']='إضافة تجهيزة';
$ec_lang['lpn_fitting_remove']='إزالة';
$ec_lang['lpn_fitting_total']='إجمالي معامل الفقد الموضعي (المحلي)، k';
// The pipe popup\'s own selector.
$ec_lang['lpn_field_fittings']='قائمة التجهيزات';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_fittings_tip']='قائمة تجهيزات من مكتبة المشروع. تُجمع كمياتها ومعاملاتها في معامل الفقد الموضعي لهذا الأنبوب، ثم يصبح مربع المعامل للقراءة فقط. اترك القائمة دون اختيار لإدخال المعامل يدوياً.';
$ec_lang['lpn_fittings_none']='لم تُختر قائمة تجهيزات';
// EPANET 2.2 user manual, Table 3.3, Minor Loss Coefficients for Selected Fittings. THE MANUAL\'S
// OWN THIRTEEN NAMES, in its own order. CLAUDE.md: default to the EPANET terminology, since a
// hydraulic engineer has to recognise every one of these.
$ec_lang['lpn_fitting_globe']='صمام كروي، مفتوح بالكامل';
$ec_lang['lpn_fitting_angle']='صمام زاوي، مفتوح بالكامل';
$ec_lang['lpn_fitting_swingcheck']='صمام فحص أرجوحي، مفتوح بالكامل';
$ec_lang['lpn_fitting_gate']='صمام بوابي، مفتوح بالكامل';
$ec_lang['lpn_fitting_elbow_short']='كوع قصير نصف القطر';
$ec_lang['lpn_fitting_elbow_medium']='كوع متوسط نصف القطر';
$ec_lang['lpn_fitting_elbow_long']='كوع طويل نصف القطر';
$ec_lang['lpn_fitting_elbow_45']='كوع بزاوية 45 درجة';
$ec_lang['lpn_fitting_return_bend']='منحنى رجوع مغلق';
$ec_lang['lpn_fitting_tee_run']='وصلة تي قياسية، التدفق عبر المسار المستقيم';
$ec_lang['lpn_fitting_tee_branch']='وصلة تي قياسية، التدفق عبر الفرع';
$ec_lang['lpn_fitting_entrance']='مدخل مربّع';
// Tom, 2026-09-30, ruling sprint 2026-09-30-golf item 1: _syn = "All junctions" / "Selected junctions".
$ec_lang['lpn_fitting_exit']='مخرج';
// THE ONE ROW THAT IS NOT THE MANUAL\'S: a fitting the table does not carry, whose coefficient the
// user states. Without it the picker would quietly refuse every fitting nobody could source.
$ec_lang['lpn_fitting_other']='تجهيزة أخرى';
// ---- THE EXPORT ALERT (ROADMAP Task 465 slice 5) ----
// The same discipline js/lpn-inp.js applies on IMPORT, pointed the other way: report the
// difference, never drop it silently. **TWO THINGS FLATTEN AND THEY DO NOT SHARE A MESSAGE** -- a
// pipe type loses its INDIRECTION while every number still goes out byte for byte, and a fittings
// list loses its ITEMISATION while the total goes out exactly as it stood. It names EPANET because
// the reader has just asked for an EPANET file, which is the test a mention has to pass.
$ec_lang['lpn_inp_export_flat_lead']='ملف EPANET المُصدَّر معادل رقمياً لهذا المشروع. لكن لا مكان فيه للأمور التالية:';
$ec_lang['lpn_inp_export_flat_types']='الأنابيب هنا ({n}) تشير إلى أنواع الأنابيب ({t}). في الملف يحمل كل من هذه الأنابيب نسخته الخاصة من الأرقام، فالنتائج واحدة. ما لا يستطيع الملف حمله هو نوع الأنبوب نفسه، لذا لا تُسجَّل الصلة بين تعريف واحد وكل أنبوب يستخدمه إلا في ملف المشروع.';
$ec_lang['lpn_inp_export_flat_coords']='يحمل ملف EPANET موضعاً واحداً لكل عقدة. يضع هذا السيناريو {n} منها في مكان آخر، وتلك هي المواضع في الملف. يحتفظ كل سيناريو آخر بمواضعه في ملف المشروع فقط.';
$ec_lang['lpn_inp_export_flat_fittings']='لا يمكن لملف EPANET أن يحتفظ بقائمة الأكواع والصمامات والوصلات الثلاثية في ملف مشروعك. معامل الفقد الموضعي للأنابيب هنا ({n}) مجموع من قائمة تجهيزات. يدخل الإجمالي في الملف كما هو تماماً، فلا يتغيّر شيء في الإجابات.';
$ec_lang['lpn_library_controls']='الضوابط';
$ec_lang['lpn_library_controls_tip']='الضابط جملة واحدة تفتح رابطاً أو تغلقه، أو تغيّر ضبطه، استناداً إلى منسوب ماء في صهريج أو ضغط عقدة أو الزمن.';
// A verb and its object, not a bare "Add": a bare imperative is the hardest kind of string to
// translate well, and there are two of these buttons a few centimetres apart.
$ec_lang['lpn_library_pattern_add']='إضافة نمط';
$ec_lang['lpn_library_pattern_values']='المضاعِفات';
$ec_lang['lpn_library_pattern_values_tip']='المضاعِفات، مفصولة بمسافات أو فواصل. الصق عموداً من جدول بيانات إن توفّر لديك. تتكرر القائمة طوال مدة التشغيل، فلا حاجة لأن تغطي التشغيل كله.';
// {n} values, {step} apart, covering {span}. Placeholders rather than three joined fragments
// (Task 193): the order of the three differs by language and a sandwich cannot express that.
$ec_lang['lpn_library_pattern_span']='المضاعِفات: {n}، تفصل بينها {step}، تغطي {span}';
// Under the pattern graph, beside the clock-time row: the ordinal of each time period (1, 2, 3).
$ec_lang['lpn_library_pattern_axis_step']='الخطوة';
$ec_lang['lpn_library_pattern_none']='لا يوجد نمط';
// The blank first option of a selector whose blank follows a project-wide default (a junction's or
// customer's demand pattern, a pump's price pattern and efficiency curve). Tom, 2026-10-04.
$ec_lang['lpn_choice_default']='افتراضي';
$ec_lang['lpn_settings_default_pattern']='نمط الطلب الافتراضي';
$ec_lang['lpn_settings_default_pattern_tip']='كل ملتقى بلا نمط يستخدم هذا النمط.';
$ec_lang['lpn_junction_pattern_unknown']='لا يوجد نمط في هذا المشروع بالمعرّف {id}، فبقي الملتقى كما كان.';
$ec_lang['lpn_settings_default_pattern_none']='بلا (ثابت)';
$ec_lang['lpn_demand_pattern_default']='(الافتراضي: {id})';
$ec_lang['lpn_demand_pattern_constant']='(ثابت)';
$ec_lang['lpn_library_pattern_default_mark']='(افتراضي)';
$ec_lang['lpn_library_pattern_default_tip']='نمط الطلب الافتراضي. غيّره في الإعدادات، نمط الطلب الافتراضي.';
$ec_lang['lpn_library_pattern_default_deleted_to']='كان النمط {id} نمط الطلب الافتراضي. تستخدم الملتقيات التي بلا نمط الآن النمط {now}.';
$ec_lang['lpn_library_pattern_default_deleted_none']='كان النمط {id} نمط الطلب الافتراضي. تستخدم الملتقيات التي بلا نمط الآن طلباً ثابتاً.';
$ec_lang['lpn_library_pattern_default_deleted_also']='السيناريوهات التي استخدمته أيضاً نمطاً افتراضياً لها: {list}.';
$ec_lang['lpn_library_pattern_default_deleted_in']='كان النمط {id} نمط الطلب الافتراضي في هذه السيناريوهات: {list}.';
$ec_lang['lpn_library_control_add']='إضافة ضابط';
// THE KEYWORDS IN THE EXAMPLES ARE NOT TRANSLATED and must be left exactly as they are: LINK,
// OPEN, CLOSED, IF, NODE, ABOVE, BELOW, AT, TIME and CLOCKTIME are what the reader types into the
// box, and the page reads back only those words. Translate the sentence around them.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_control_tip']='ضابط من سطر واحد بصياغة EPANET. استخدم وحدات المشروع نفسها باستمرار. يجب أن تكون الكلمات المفتاحية بالإنجليزية. أمثلة: LINK 12 CLOSED IF NODE 23 ABOVE 20 (يُغلَق الخط 12 عندما يتجاوز المنسوب في الصهريج 23 قيمة 20 قدماً)؛ LINK 12 OPEN IF NODE 130 BELOW 30 (يُفتَح الخط 12 إذا انخفض الضغط عند العقدة 130 دون 30 رطلاً على البوصة المربعة)؛ LINK PUMP02 1.5 AT TIME 16 (تُضبط السرعة النسبية للمضخة PUMP02 على 1.5 عند الساعة 16 من بداية المحاكاة)؛ LINK 12 CLOSED AT CLOCKTIME 10 AM LINK 12 OPEN AT CLOCKTIME 8 PM (ضابطان: يُغلَق الخط 12 يومياً عند الساعة 10 صباحاً ويُفتَح عند الساعة 8 مساءً طوال المحاكاة).';
$ec_lang['lpn_library_control_ok']='✓ مفهومة';
$ec_lang['lpn_library_control_bad']='⚠ غير مفهومة';
$ec_lang['lpn_library_control_missing']='⚠ لا يوجد في هذه الشبكة أي شيء اسمه {id}';
$ec_lang['lpn_library_rules']='القواعد';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rules_tip']='تفتح القاعدة رابطاً أو تغلقه، أو تغيّر ضبطه، عندما يبلغ منسوب ماء أو ضغط أو تدفق أو الزمن قيمة محددة. يمكن للقاعدة اختبار أكثر من شرط، ويمكنها تحديد الإجراء المتخذ عندما يكون الشرط خاطئاً.';
$ec_lang['lpn_library_rule_add']='إضافة قاعدة';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rule_tip']='سطر واحد لكل جملة. فيما يلي أوصاف مع أمثلة بالأحرف الكبيرة. السطر 1: اسم القاعدة، "RULE 1". السطر 2: شرط، "IF TANK 2 LEVEL BELOW 17.1". السطر 3: إجراء، "THEN PUMP 9 STATUS IS OPEN". السطر 4: أولوية، "PRIORITY 1". أضف أسطر "AND" أو "OR" لاختبار أكثر من شرط، وأسطر "ELSE" لتحديد الإجراء عندما يكون الشرط خاطئاً. يمكن للشرط أن يقرأ LEVEL أو HEAD أو GRADE أو PRESSURE أو DEMAND عند عقدة، أو FLOW أو STATUS أو SETTING عند رابط، أو TIME وCLOCKTIME عند SYSTEM. استخدم وحدات المشروع نفسها دائماً. يجب أن تكون الكلمات المفتاحية بالإنجليزية.';
$ec_lang['lpn_library_rule_ok']='✓ قُرئت هذه القاعدة';
$ec_lang['lpn_library_rule_bad']='⚠ تعذّرت قراءة هذه القاعدة';
// PER JUNCTION, so it is in the property popup and not in this box -- the Settings rule ("if it is
// for the entire project it is in Settings") drawn on its other side. Without it a pattern you
// author can only be used by making it the default one, which is not what a library is for.
// TWO DIFFERENT QUANTITIES, and the page shows both (Tom, 2026-08-25). The BASE demand is the
// number the user typed or the file stated; the DEMAND is that number with its pattern applied at
// the moment on the clock, which is what the pipes around the node actually carry. Reading Net3's
// junctions as "Demand" while the pipes carried 1.34 times as much made a labelling defect look
// like a solver defect. 'Demand' itself stays bpn_demand -- the concept-level label reuse this page
// already makes for it.
$ec_lang['lpn_field_base_demand']='الطلب الأساسي';
// **REWORDED BY TOM, 2026-08-27**, for demand categories (Task 468): a junction's base demand is a
// LIST now, so "the base demand multiplied by its pattern" was true only of a one-category
// junction. The first sentence is his wording verbatim; the second is the one that was already
// there and is untouched, because it says the other thing this tip exists for -- that the number
// is a RESULT and not a field. The key has never been translated, so the reword cost nothing.
$ec_lang['lpn_result_demand_tip']='التدفق الذي تسحبه هذه العقدة عند الخطوة الزمنية المعروضة: كل طلب أساسي مضروباً في نمطه الخاص، ومجموعة معاً. هو نتيجة لا مُدخَل.';
$ec_lang['lpn_field_demand_pattern']='نمط الطلب';
// A JUNCTION’S DEMAND IS A LIST (Task 468). The PATTERN says what KIND of user this is
// (“residential”); the CATEGORY says WHO it is (“Elm Acres”). Nothing validates a category and there
// is no list to choose one from, which is why the tip describes it rather than instructing.
$ec_lang['lpn_demand_add']='إضافة فئة طلب';
$ec_lang['lpn_demand_remove']='إزالة هذا الطلب';
// A RESERVOIR AND A PUMP TAKE A PATTERN TOO, on the same rule: whole-project settings live in the
// Libraries box, one asset’s own choice lives in its property popup.
$ec_lang['lpn_field_head_pattern']='نمط المنسوب';
$ec_lang['lpn_field_head_pattern_tip']='نمط منسوب ماء هذا الخزان خلال التشغيل. يُضرب العلو أعلاه في النمط.';
$ec_lang['lpn_field_pump_speed']='السرعة النسبية';
$ec_lang['lpn_field_pump_speed_tip']='نسبةً إلى سرعة الدوران المستخدمة لتوليد منحنى أداء المضخة المنشور. تُتجاهل (دون تحجيم) إذا وُجد نمط سرعة.';
$ec_lang['lpn_field_speed_pattern']='نمط السرعة';
$ec_lang['lpn_field_speed_pattern_tip']='يعطي كل مُدخَل في النمط السرعة النسبية لذلك الجزء من التشغيل بدلاً من تحجيم قيمة أساسية.';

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
$ec_lang['lpn_search_menu']='البحث عن مكان بالاسم…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_search_tip']='يُطلب الإذن عند أول استخدام، لأن عمليات البحث تُرسل إلى خدمة أسماء الأماكن في OpenStreetMap.';
$ec_lang['lpn_search_bar']='البحث بالاسم…';
// The four paragraphs of the ask: what is sent and to whom; why this is a separate question from
// the map pictures; the question itself; and what a no costs (nothing).
$ec_lang['lpn_search_consent_1']='يرسل البحث باسم المكان الكلمات التي تدخلها إلى nominatim.openstreetmap.org، خدمة أسماء الأماكن المجانية التابعة لمؤسسة OpenStreetMap.';
$ec_lang['lpn_search_consent_2']='هذه خدمة مختلفة عن صور خريطة الشوارع خلف مشروعك. تحدد الصور فقط موضع ما تنظر إليه. أما البحث فيرسل ما أدخلته. ستتلقى خدمة أسماء الأماكن كلمات البحث وعنوان IP الخاص بك. لا نرسل شيئاً آخر، ولا نحتفظ بأي سجل لعمليات بحثك.';
$ec_lang['lpn_search_consent_3']='هل تسمح لنا بإرسال عمليات بحثك إلى خدمة أسماء الأماكن؟';
$ec_lang['lpn_search_consent_4']='إذا قلت لا، يستمر كل شيء آخر في هذه الصفحة في العمل تماماً كما هو الآن، بما في ذلك الانتقال إلى خط عرض وخط طول. نتذكّر إجابة نعم حتى لا نحتاج إلى السؤال مرة أخرى. أما لا فلا تُخزَّن على الإطلاق.';
$ec_lang['lpn_search_refused']='بحث أسماء الأماكن معطّل، ولم يُرسل شيء. لا يزال الأمر الانتقال إلى خط عرض وخط طول يعمل.';
$ec_lang['lpn_search_prompt']='ابحث عن مكان بالاسم. بلدة أو شارع أو معلَم — على سبيل المثال: Petaluma, California';
$ec_lang['lpn_search_empty']='أدخل اسم مكان للبحث عنه.';
$ec_lang['lpn_search_working']='جارٍ البحث…';
$ec_lang['lpn_search_busy']='يجري بحث بالفعل. انتظر حتى ينتهي.';
$ec_lang['lpn_search_choose']='هناك أكثر من مكان مطابق. أيهم؟';
$ec_lang['lpn_search_nochoice']='لم يُختر شيء، فلم تتحرك الخريطة.';
$ec_lang['lpn_search_badchoice']='هذا ليس أحد الأرقام في القائمة.';
$ec_lang['lpn_search_none']='لم يُعثر على شيء بهذا الاسم.';
// Five different failures, five different next actions. Keep them distinct in translation too --
// "search failed" for all five is exactly what this set exists to avoid.
$ec_lang['lpn_search_rate']='قيّدت خدمة أسماء الأماكن معدل الطلبات. انتظر دقيقة وحاول مرة أخرى.';
$ec_lang['lpn_search_http']='أعادت خدمة أسماء الأماكن خطأ.';
$ec_lang['lpn_search_timeout']='لم تستجب خدمة أسماء الأماكن في الوقت المناسب. كل ما عدا ذلك في هذه الصفحة يعمل بدونها.';
$ec_lang['lpn_search_unreadable']='أعادت خدمة أسماء الأماكن استجابة تعذّر على هذه الصفحة قراءتها.';
$ec_lang['lpn_search_offline']='تعذّر الوصول إلى خدمة أسماء الأماكن. قد تكون غير متصل بالإنترنت. كل شيء آخر في هذه الصفحة يعمل بدونها، بما في ذلك الانتقال إلى خط عرض وخط طول.';
$ec_lang['lpn_search_toofast']='تسمح خدمة أسماء الأماكن ببحث واحد في الثانية. حاول مرة أخرى بعد لحظة.';
$ec_lang['lpn_search_nofetch']='لا يستطيع هذا المتصفح الوصول إلى خدمة أسماء الأماكن.';
// Shown three times -- the menu tip, the confirm and the result notice -- so that the three cannot
// drift into three different claims about the same data. One sentence, translated once.
$ec_lang['lpn_terrain_accuracy']='يجمع Mapbox هذه البيانات من مجموعات بيانات ارتفاع عامة كثيرة، لذا تعتمد دقتها على الموقع. حيث يوجد مسح ليدار وطني، مثل USGS 3DEP في معظم الولايات المتحدة وما يماثله في أماكن أخرى، يمكن أن تكون الدقة أفضل من 1 م أفقياً وبضعة أعشار المتر رأسياً. وحيث لا توجد إلا بيانات عالمية، فهي نحو 30 م أفقياً وعدة أمتار رأسياً. لا يبيّن Mapbox أي مصدر ينطبق. تعامل معها كخريطة كنتورية لا كمسح ميداني، وتحقق من أي قيمة يعتمد عليها التصميم.';
$ec_lang['lpn_terrain_consent_1']='ملء المناسيب يرسل موضع كل عقدة تحتاج منسوباً — خط عرضها وخط طولها — إلى api.mapbox.com، للاستعلام عن ارتفاع الأرض هناك.';
$ec_lang['lpn_terrain_consent_2']='هذا سؤال مختلف عن صور الخريطة خلف مشروعك. الصور تقول فقط أين تنظر. هذه المواضع هي شبكتك نفسها. ستتلقى Mapbox هذه الإحداثيات وعنوان IP الخاص بك. لا نرسل شيئاً آخر: لا اسماً ولا أنابيب ولا مشروعاً. لا نحتفظ بأي سجل لذلك، ولا يُخزَّن شيء على هذا الجهاز سوى إجابتك عن هذا السؤال.';
$ec_lang['lpn_terrain_consent_3']='هل تسمح لنا بإرسال مواضع عقدك إلى Mapbox؟';
$ec_lang['lpn_terrain_consent_4']='إذا اخترت لا، يستمر كل شيء آخر في هذه الصفحة بالعمل تماماً كما هو الآن، ويمكن إدخال المناسيب يدوياً كما في السابق. نتذكر الموافقة حتى لا نضطر إلى السؤال مرة أخرى. أما الرفض فلا يُخزَّن إطلاقاً.';
$ec_lang['lpn_terrain_refused']='لم تُعبَّأ المناسيب، ولم يُرسل شيء. يمكن إدخالها يدوياً كما في السابق.';
// {n} is a whole number, {k} a whole number, {v} an elevation with its unit, {m} and {f} whole
// numbers. Substituted, never concatenated.
$ec_lang['lpn_terrain_confirm']='هل تريد ملء منسوب {n} عقدة (عقد) من Mapbox DEM؟';
$ec_lang['lpn_terrain_confirm_default_1']='لكل عقدة منسوب بالفعل، ولا يزال {n} منها عند {v}، وهو المنسوب الذي تبدأ به العقدة الجديدة لا منسوباً أدخلته.';
$ec_lang['lpn_terrain_confirm_default_2']='هل تريد استبدال منسوب تلك العقد ({n}) بقيم من Mapbox DEM؟';
$ec_lang['lpn_terrain_keep']='{k} عقدة (عقد) لها منسوب بالفعل ولن تتغير.';
$ec_lang['lpn_terrain_undo']='تراجع واحد (Ctrl-Z) يعيدها جميعاً كما كانت.';
$ec_lang['lpn_terrain_requests']='{n} طلب (طلبات) إلى api.mapbox.com.';
$ec_lang['lpn_terrain_busy']='تجري تعبئة المناسيب بالفعل. انتظر انتهاءها.';
$ec_lang['lpn_terrain_offmap']='مواضع هذه العقد ليست على خريطة التضاريس، فلم يُرسل شيء.';
$ec_lang['lpn_terrain_too_wide']='تمتد هذه العقد على جزء كبير جداً من الأرض لا يمكن قراءته في عملية واحدة ({n} طلب بلاطة). لم يُرسل شيء.';
$ec_lang['lpn_terrain_cancelled']='لم يتغيّر شيء ولم يُرسل شيء.';
$ec_lang['lpn_terrain_nofetch']='لا يستطيع هذا المتصفح الوصول إلى خدمة التضاريس.';
$ec_lang['lpn_terrain_working']='جارٍ قراءة سطح الأرض…';
// {status} is a number the service sent back, such as 403.
$ec_lang['lpn_terrain_denied']='رفضت خدمة التضاريس الطلب ({status})، فلم يتغيّر أي منسوب. قد لا يسمح رمز Mapbox الذي يستخدمه هذا الموقع بعنوان الويب الذي أنت عليه.';
$ec_lang['lpn_terrain_failed']='تعذّر الوصول إلى خدمة التضاريس، فلم يتغيّر أي منسوب. قد تكون غير متصل بالإنترنت. كل شيء آخر في هذه الصفحة يعمل بدونها.';
// A 429 is the service asking us to slow down. It is not a refusal and not a lost network, so it
// gets its own sentence: the same request works in a minute.
$ec_lang['lpn_terrain_rate_limited']='قيّدت خدمة التضاريس معدل الطلبات (429)، فلم يتغير أي منسوب. حاول مرة أخرى بعد دقيقة.';
// Any other status the service sent back. {status} is that number.
$ec_lang['lpn_terrain_http']='أجابت خدمة التضاريس بخطأ ({status})، فلم يتغيّر أي منسوب. لا شيء خاطئ في شبكتك.';
// Said when the nodes asked about have no position on the Earth at all, which is what a projected
// project reports when this page has no transform for its coordinate system.
$ec_lang['lpn_terrain_no_place']='لا تملك أي من تلك العُقَد موضعاً على الأرض، فلم يُرسَل شيء ولم يتغيّر أي منسوب. تحتاج قراءة سطح الأرض إلى مشروع بخط عرض وخط طول، أو مشروع على إسقاط يمكن لهذه الصفحة وضعه.';
$ec_lang['lpn_terrain_done']='{n} منسوباً (مناسيب) تم ملؤها.';
$ec_lang['lpn_terrain_missed']='تعذّرت قراءة {m}، ولا تزال فارغة.';
$ec_lang['lpn_terrain_partial']='لم تستجب {f} من بلاطات التضاريس.';
$ec_lang['lpn_terrain_will_ids']='ستحصل هذه العقد على منسوب: {ids}';
$ec_lang['lpn_terrain_keep_ids']='تلك العقد هي: {ids}';
$ec_lang['lpn_terrain_filled_ids']='حصلت هذه العقد على منسوب: {ids}';
$ec_lang['lpn_terrain_blank_ids']='لا تزال هذه العقد بلا منسوب: {ids}';
$ec_lang['lpn_terrain_ids_more']='{ids}، و{n} أخرى';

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
$ec_lang['lpn_analyze_menu']='تحليل';
$ec_lang['lpn_analyze_menu_tip']='تحليلات تشغّل الشبكة على نسخة منها: تدفق الحريق عند كل ملتقى، وفقد كل أنبوب ومضخة وصمام، والطلبات المكبَّرة أو المصغَّرة.';
$ec_lang['lpn_ff_menu']='تحليل تدفق الحريق…';
$ec_lang['lpn_ff_menu_tip']='اختبر كل ملتقى محدد لتدفق الحريق، وافحص الأثر في بقية النظام';
$ec_lang['lpn_ff_title']='تدفق الحريق: تحليل';
$ec_lang['lpn_ff_intro']='يسحب كل ملتقى بالتناوب تدفق حريق فوق طلبه القائم. يستخدم التشغيل نسخة من الشبكة عند الخطوة الزمنية الظاهرة، فلا يتغيّر شيء في المشروع.\n\nحين يشتمل المشروع على محاكاة ممتدة الفترة، تختار خطوة التقرير المختبَرة الحالة: الخطوة الزمنية الظاهرة، أو خطوة تقرير مختارة، أو خطوة التقرير ذات أدنى ضغط بين الملتقيات المختبَرة، أو كل خطوة تقرير. ويجري الخيار الأخير المسح عند كل خطوة تقرير بمناسيب الصهاريج وأنماط الطلب وحالات الروابط في تلك الخطوة، ويعرض كل ملتقى عند أسوأ خطواته، وهي الخطوة ذات أدنى تدفق متاح، في عمود خطوة أدنى تدفق.\n\nيُختبر تدفق الحريق عادةً عند طلب اليوم الأقصى، لذا اضبط الشبكة على هذه الحالة أولاً.\n\nيستغرق كل ملتقى مختبَر نحو 16 حلاً للشبكة كلها، لذا يستغرق النظام الكبير دقائق: اختر الملتقيات قبل التشغيل، وأوقف التشغيل في أي وقت للاحتفاظ بالنتائج الجزئية.';
$ec_lang['lpn_ff_scope']='الملتقيات المراد اختبارها';
$ec_lang['lpn_ff_all']='كل الملتقيات';
$ec_lang['lpn_ff_selected']='الملتقيات المحددة';
$ec_lang['lpn_ff_no_junctions']='لا يحتوي هذا المشروع على ملتقيات بعد، فلا يوجد ما يُختبر.';
$ec_lang['lpn_ff_no_selection']='لا يوجد ملتقى محدد. حدد ملتقيات أو اختر كل الملتقيات.';
$ec_lang['lpn_ff_skipped']='{n} عنصراً محدَّداً ليست ملتقيات، فلم تُختبر.';
$ec_lang['lpn_ff_required']='تدفق الحريق المطلوب';
$ec_lang['lpn_ff_required_tip']='التدفق المطلوب عند الحنفية وفق كود الحريق المنطبق أو جهة الإطفاء. يُختبر كل ملتقى مقابل هذه القيمة ما لم يُدخَل تدفق حريق مطلوب لذلك الملتقى.';
$ec_lang['lpn_ff_required_own']='تُختبر الملتقيات التي تحمل تدفق حريق مطلوباً خاصاً بها مقابل ذلك التدفق بدلاً منه. عددها: {n}.';
$ec_lang['lpn_ff_required_node_tip']='تدفق الحريق المطلوب عند هذا الملتقى لاستخدام الأرض الذي يخدمه، وفق كود الحريق المنطبق أو جهة الإطفاء. اتركه فارغاً لاختبار الملتقى مقابل القيمة في مربع تدفق الحريق: تحليل.';
$ec_lang['lpn_ff_residual']='الضغط المتبقي الواجب الحفاظ عليه';
$ec_lang['lpn_ff_residual_tip']='الضغط الذي يجب أن يحافظ عليه الملتقى أثناء توصيل تدفق الحريق. يستخدم كل من AWWA M31 و NFPA 291 قيمة 20 psi (140 kPa).';
$ec_lang['lpn_ff_design']='فحص التصميم (الأثر على النظام)';
$ec_lang['lpn_ff_design_tip']='سؤال منفصل عن قدرة الملتقى على توصيل التدفق: مع سحب ذلك التدفق هناك، هل ينخفض أي ملتقى آخر دون أدنى ضغط له أو يتجاوز أي أنبوب حد سرعته؟ لا يتطلب هذا الفحص حساباً إضافياً.';
$ec_lang['lpn_ff_design_off']='بلا';
$ec_lang['lpn_ff_design_all']='الكل';
$ec_lang['lpn_ff_design_selected']='المحددة';
$ec_lang['lpn_ff_design_no_selection']='نطاق فحص التصميم مضبوط على الملتقيات المحددة، لكن لا عناصر محددة. حدّد عناصر على الخريطة أو اختر كل الملتقيات.';
$ec_lang['lpn_ff_minpressure']='أدنى ضغط مسموح به في النظام';
$ec_lang['lpn_ff_minpressure_tip']='يُبلَّغ عن أي ملتقى ينخفض دون هذا الحد بينما يسحب ملتقى آخر تدفق حريقه على أنه مشكلة تصميم.';
$ec_lang['lpn_ff_maxvelocity']='أقصى سرعة مسموح بها';
$ec_lang['lpn_ff_maxvelocity_tip']='يُبلَّغ عن أي أنبوب يعمل فوق هذا الحد أثناء سحب تدفق حريق على أنه مشكلة تصميم.';
// HOW HYDRANT LOSSES ARE ACCOUNTED FOR, STATED IN THE INTERFACE rather than left to be assumed
// (Tom, 2026-08-25: "I want to be very explicit and transparent... about how we account if at all
// for hydrant losses beyond the node."). IT LEADS WITH THE METHOD, NOT WITH THE ABSENCE: Tom read
// the first wording as "no losses are accounted for at the raw node", which is a hole in the tool
// rather than the deliberate and standard choice it actually is.
$ec_lang['lpn_ff_accounting']='يُنمذَج الضغط عند الملتقى نفسه، وهي الطريقة المعتادة. لا تُنمذَج الحنفية ولا خطها الجانبي ولا فوهتها، والضغط عند الفوهة أقل منه عند العقدة.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_native']='يُستخدم الحلّال المدمج.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_epanet']='يُستخدم محرك EPANET.';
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
$ec_lang['lpn_ff_run_title']='تشغيل تدفق الحريق';
$ec_lang['lpn_ff_calculate']='تشغيل';
$ec_lang['lpn_ff_stop']='إيقاف';
$ec_lang['lpn_ff_working']='جارٍ العمل: {done} من {total} ملتقى.';
$ec_lang['lpn_ff_stopped']='توقف بعد {done} من {total} ملتقى. النتائج أدناه هي التي انتهت بالفعل.';
$ec_lang['lpn_ff_cost']='حلّ هذا التشغيل الشبكة بأكملها {solves} مرة.';
// The results are about the network as it stood when the run finished. Opening a different network
// still clears them; an edit to THIS one no longer does (Tom, 2026-09-21) -- the user decides when
// to look at fresh rings, with the Clear button below for whenever they want to do it themselves.
$ec_lang['lpn_ff_stale']='تغيّر الرسم، فمُسحت نتائج تدفق الحريق. شغّله مرة أخرى.';
// Clears the rings on purpose -- the reader's own decision, not news the page has to break to them.
$ec_lang['lpn_ff_clear']='مسح الحلقات';
// **COUNTED THE SAME WAY THE ROWS ARE READ, or the summary contradicts the table above it.** The
// two failure modes are independent -- a junction can miss its fire flow AND pull its neighbours
// down -- so these three do not add up to the number of junctions, and that is correct rather than
// a rounding slip. Said as three separate facts for that reason.
$ec_lang['lpn_ff_summary']='{clean} ملتقى اجتاز كل الفحوص. {fire} ملتقى أخفق في تدفق الحريق. {design} ملتقى أثّر في بقية النظام.';
$ec_lang['lpn_ff_summary_error']='الملتقيات التي تعذّر حلّها ({n}).';
// ONE WIDE TABLE, NOT TWO REPORTS (Tom, 2026-08-30, with a competitor's own table in front of him:
// "Normally they are kind of wide and they include the information from both tables in one table.")
// One run has always produced one result set holding both answers per junction, so two headings
// were this page showing its own architecture rather than the answer.
//
// THE HEADINGS ARE OURS, NOT THE COMPETITOR'S. Every column below is the MEANING of one of theirs
// written in this page's own words, and each is kept as narrow as the meaning allows: column width
// is king, and mid-word wrap is cheaper than a wide column.
$ec_lang['lpn_ff_report_all']='كل ملتقى اختُبر';
$ec_lang['lpn_ff_col_junction']='الملتقى';
$ec_lang['lpn_ff_col_static']='الضغط الساكن';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_col_static_tip']='الضغط عند هذا الملتقى قبل سحب أي تدفق حريق، مع استمرار طلبات النظام الاعتيادية. لا يُغلق شيء لقياسه، فهذا ليس ضغطاً عند تدفق صفري للنظام؛ إنه الضغط نفسه الذي تظهره الخريطة عند هذا الملتقى. يسمّي كل من AWWA M31 وNFPA 291 هذه القراءة الضغط الساكن، وهي حيث يبدأ اختبار تدفق الحريق.';
$ec_lang['lpn_ff_col_available']='التدفق المتاح';
$ec_lang['lpn_ff_col_required']='التدفق المطلوب';
$ec_lang['lpn_ff_col_residual']='المتبقي المحفوظ';
$ec_lang['lpn_ff_col_atrequired']='الضغط عند المطلوب';
$ec_lang['lpn_ff_col_affected']='أسوأ أثر';
$ec_lang['lpn_ff_col_limit']='حد التصميم';
// **THE CELL THAT SAYS THE QUESTION WAS NEVER ASKED.** A junction that cannot deliver the required
// flow is never checked for what it would pull down, because the design question is not asked at a
// flow that cannot be drawn (js/lpn-fireflow.js). That cell used to print the same dash a PASSING
// junction prints, where the dash means "checked, and nothing was pulled down" -- good news drawn
// as no news.
$ec_lang['lpn_ff_not_checked']='لم يُفحص';
// **THE CELL FOR A JUNCTION THAT FAILED BEFORE THE TEST BEGAN.** If the residual is already unmet
// with nothing drawn, no fire flow test is run at all -- there is no available flow, no residual at
// it and no pressure at the required flow, because none of those was ever measured. A dash said
// that in a way nobody could read. Tom, 2026-09-02: *"I agree that a word or two is better."*
$ec_lang['lpn_ff_static_failed']='فشل الضغط الساكن، فلم يُفحص';
// **THE LAST COLUMN NAMES WHAT WENT WRONG RATHER THAN GRADING THE JUNCTION** (Tom, 2026-09-02:
// *"What if we call it Failure modes and it can have two words, Fire and Design?"*). The two are
// independent: a junction can fail to deliver its fire flow AND pull its neighbours down, and the
// old single verdict could only name one of them.
$ec_lang['lpn_ff_col_modes']='أنماط الفشل';
$ec_lang['lpn_ff_mode_fire']='الحريق';
$ec_lang['lpn_ff_mode_design']='التصميم';
// Nothing went wrong. A word, not a blank: a blank in this column would read as "not tested".
$ec_lang['lpn_ff_mode_none']='بلا';
$ec_lang['lpn_ff_col_solves']='الحلول';
// Which criterion the junction broke while drawing the required flow. A junction that broke nothing
// shows a dash, never one of these words.
$ec_lang['lpn_ff_limit_both']='الضغط والسرعة';
$ec_lang['lpn_ff_atleast']='أكثر من {flow}';
$ec_lang['lpn_ff_more']='و{n} أخرى متأثرة';
// Split from `lpn_ff_more` 2026-09-02 (Task 573 Wave 0). One string counted affected assets in
// the Worst effect cell and undisplayed junctions under the table; a gendered language must
// agree with one noun and would have been wrong at the other call site.
$ec_lang['lpn_ff_rows_more']='الملتقيات غير المعروضة: {n}.';
$ec_lang['lpn_ff_rows_more_links']='الروابط غير المعروضة: {n}.';
$ec_lang['lpn_ff_design_none']='مع سحب تدفق الحريق لكل ملتقى مختبَر بالتناوب، لم يتجاوز أي شيء في نطاق فحص التصميم حدوده.';
$ec_lang['lpn_ff_design_off_note']='لم يُفحص الأثر على بقية النظام في هذا التشغيل.';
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
$ec_lang['lpn_ff_iso']='يعتمد مكتب خدمات التأمين (ISO) للحنفية الواحدة حداً أقصى قدره {flow}. لا يُطبَّق هذا الحد هنا، لأن الملتقى قد يمثّل أكثر من حنفية واحدة.';
// Every way a junction can fail to produce a number is named. None of them is ever shown as a flow
// of zero: "there is no available fire flow" and "the available fire flow is zero" are different
// facts, and only the first one is ever true.
$ec_lang['lpn_ff_err_at_rest']='دون الضغط المتبقي بالفعل قبل سحب أي تدفق حريق';
$ec_lang['lpn_ff_err_converge']='لم تتقارب الشبكة.';
$ec_lang['lpn_ff_err_solve']='أبلغ الحلّال عن خطأ ولم يقدّم إجابة.';
$ec_lang['lpn_ff_err_not_junction']='ليس ملتقى';
$ec_lang['lpn_ff_err_unknown']='لا نتيجة. رمز الخطأ: {code}';

// ---- Water > Criticality analysis (Tom, 2026-09-30) -------------------------------------------
//
// Break each asset in turn, on a copy, and report what the system loses. "Criticality analysis" is
// the industry's term (WaterGEMS, InfoWater); EPANET has no such tool and no word for it. The run
// dialog, Run, Stop, the engine sentence and the cost line are fire flow's own keys.
//
// {n}, {done} and {total} are whole numbers; {pressure} is a pressure with its unit.
$ec_lang['lpn_crit_menu']='تحليل الأهمية الحرجة…';
$ec_lang['lpn_crit_menu_tip']='أزل كل أنبوب ومضخة وصمام من الشبكة بالتناوب وأبلغ عن الأثر في النظام.';
$ec_lang['lpn_crit_title']='الأهمية الحرجة: تحليل';
$ec_lang['lpn_crit_intro']='يُخرَج كل عنصر من الشبكة بالتناوب، وتُحَل الشبكة عند الخطوة الزمنية المعروضة في السيناريو النشط. لا يتغيّر شيء في المشروع؛ يُجرى التشغيل كله على نسخة.\n\nحين يشتمل المشروع على محاكاة ممتدة الفترة، يمكن ضبط خطوة التقرير المختبَرة على التشغيل كله. فيُحاكى كل انقطاع على امتداد التشغيل الكامل، ويبلغ الجدول عن أدنى ضغط وخطوة التقرير التي يحدث عندها، وعدد الساعات التي يقضيها أي ملتقى دون أدنى ضغط مسموح به، وخطوة التقرير التي يفرغ عندها صهريج لأول مرة، وأكبر طلب غير مخدوم على امتداد التشغيل. ولا تُقرأ أدنى الضغوط إلا قبل أن يفرغ صهريج.';
$ec_lang['lpn_crit_scope']='الروابط المراد كسرها';
$ec_lang['lpn_crit_scope_tip']='كل الأنابيب والمضخات والصمامات، أو المحددة منها على الخريطة فقط. اختر المجموعة قبل التشغيل.';
$ec_lang['lpn_crit_scope_all']='كل الروابط';
$ec_lang['lpn_crit_scope_selected']='الروابط المحددة';
$ec_lang['lpn_crit_minpressure']='أدنى ضغط مسموح به';
$ec_lang['lpn_crit_minpressure_tip']='هذا هو الرقم نفسه الخاص بمربع أدنى ضغط مسموح به في النظام في تدفق الحريق: تحليل. تغييره هنا يغيّره هناك.';
$ec_lang['lpn_crit_col_asset']='العنصر';
$ec_lang['lpn_crit_col_unserved']='الطلب غير المخدوم';
$ec_lang['lpn_crit_col_cutoff']='الملتقيات المقطوعة';
$ec_lang['lpn_crit_col_below']='الملتقيات دون الحد الأدنى';
$ec_lang['lpn_crit_summary']='العناصر التي تترك طلباً غير مخدوم، أو ملتقى بلا إمداد، أو تُنزل ملتقى دون {pressure} ({n} من {total}).';
$ec_lang['lpn_crit_baseline_below']='الملتقيات التي دونه أصلاً دون كسر أي شيء: {n}. ولا تُحتسب.';
$ec_lang['lpn_crit_working']='جارٍ العمل: {done} من {total} عنصر.';
$ec_lang['lpn_crit_stopped']='توقف بعد {done} من {total} عنصر. النتائج أدناه هي التي انتهت بالفعل.';
$ec_lang['lpn_crit_no_selection']='لا توجد روابط محددة. حدد روابط أو اختر كل الروابط.';
$ec_lang['lpn_crit_no_links']='لا توجد روابط في هذا المشروع بعد، فلا شيء يُكسر.';
$ec_lang['lpn_crit_busy']='تحليل آخر قيد التشغيل. أوقفه أو انتظر حتى ينتهي.';
$ec_lang['lpn_crit_skipped']='{n} من العناصر المحددة ليست روابط، فلم تُكسر.';
$ec_lang['lpn_crit_stale']='تغيّر الرسم، فمُسحت نتائج تحليل الأهمية الحرجة. شغّله مرة أخرى.';
$ec_lang['lpn_crit_skipdead']='تخطي النهايات المسدودة';
$ec_lang['lpn_crit_skipdead_tip']='الرابط ذو النهاية المسدودة هو الرابط الذي يؤدي حذفه إلى قطع ملتقيات لا يمكن بلوغها إلا عبره، دون خزان أرضي أو صهريج بعده. وخسارته هي كل ما بعده، فلا يُحَل. ويذكر الملخص عدد ما تم تخطيه.';
$ec_lang['lpn_crit_skipped_dead']='الروابط ذات النهايات المسدودة التي تم تخطيها: {n}. كل منها يقطع كل ما بعده.';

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
$ec_lang['lpn_ds_menu']='تحجيم الطلب…';
$ec_lang['lpn_ds_menu_tip']='اضرب الطلبات في نسخة من الشبكة وشاهد الضغوط والسرعات، أو أوجد أكبر معامل تحجيم للطلب يتحمله النظام.';
$ec_lang['lpn_ds_title']='تحجيم الطلب';
$ec_lang['lpn_ds_intro']='اضغط زر التشغيل لضرب الطلبات عند الملتقيات المحددة في معامل تحجيم الطلب ومشاهدة الضغوط والسرعات.\n\nاضغط زر بحث لإيجاد أكبر معامل تحجيم للطلب، لأقرب {step}، تحافظ عنده كل هذه الملتقيات على أدنى ضغط مسموح به على الأقل؛ ويبحث من 0 إلى {max}.\n\nكلاهما يعمل على نسخة من الشبكة، تُحَل عند الخطوة الزمنية المعروضة في السيناريو النشط، فلا يتغيّر شيء في مشروعك. وافتراضياً لا تُحجَّم إلا الخطوة الزمنية المعروضة، وتؤخذ المناسيب والحالات منها. وحين يشتمل المشروع على محاكاة ممتدة الفترة، اضبط خطوة التقرير المختبَرة على التشغيل كله لتحجيم الطلبات على امتداد التشغيل كله: فتُقيَّم كل خطوة تقرير، ويُخفق المعامل إن فرغ صهريج، ويسمّي الجواب خطوة التقرير المقيِّدة.';
$ec_lang['lpn_ds_scope']='الملتقيات المراد تحجيمها';
$ec_lang['lpn_ds_head_scale']='تحجيم الطلبات';
$ec_lang['lpn_ds_multiplier']='معامل تحجيم الطلب';
$ec_lang['lpn_ds_multiplier_tip']='العامل الذي يُضرب فيه كل طلب؛ 1.5 تعني زيادة 50٪. ويُطبَّق إضافة إلى مضاعف الطلب للسيناريو النشط، وهو مدرج بالفعل في الطلبات، ولا يُحفظ في المشروع أبداً.';
$ec_lang['lpn_ds_head_search']='ما معامل تحجيم الطلب الذي يتحمله النظام؟';
$ec_lang['lpn_ds_head_search_selected']='ما معامل تحجيم الطلب الذي تتحمله هذه الملتقيات؟';
$ec_lang['lpn_ds_outside_below']='عند معامل تحجيم للطلب {m}، الملتقيات غير المحددة التي ضغطها دون {pressure}: {n} ({ids}). لا تحدّ من هذه الإجابة.';
$ec_lang['lpn_ds_holds_max']='✓ يحافظ كل ملتقى على {pressure} حتى معامل تحجيم للطلب {max}، وهو أعلى حد للبحث.';
$ec_lang['lpn_ds_below_zero']='⚠ ملتقى واحد على الأقل دون {pressure} حتى مع جعل الطلبات المحجَّمة صفراً.';
$ec_lang['lpn_ds_found']='✓ يحافظ كل ملتقى جرى فحصه على {pressure} على الأقل حتى معامل تحجيم للطلب {m}.';
$ec_lang['lpn_ds_found_below']='⚠ تترك الطلبات كما أُدخلت (معامل تحجيم للطلب 1) ملتقى واحداً على الأقل دون {pressure}. وأكبر معامل تحجيم للطلب يُبقي كل ملتقى عند {pressure} أو أعلى هو {m}.';
$ec_lang['lpn_ds_search_stopped']='أُوقف البحث قبل أن يجد إجابة.';
$ec_lang['lpn_ds_lowest_at']='عند معامل تحجيم للطلب {m}، أدنى ضغط هو {pressure}، عند الملتقى {id}.';
$ec_lang['lpn_ds_nosolve_at']='عند معامل تحجيم للطلب {m}، لم تعطِ الشبكة حلاً. {reason}';
$ec_lang['lpn_ds_scale_ok']='✓ عند معامل تحجيم للطلب {m}، يحافظ كل ملتقى على {pressure}.';
$ec_lang['lpn_ds_scale_below']='⚠ عند معامل تحجيم للطلب {m}، الملتقيات دون {pressure}: {n}.';
$ec_lang['lpn_ds_scaled_selected']='الملتقيات المحجَّمة والمفحوصة: {n}.';
$ec_lang['lpn_ds_head_lowest']='أدنى الضغوط';
$ec_lang['lpn_ds_head_velocity']='أعلى السرعات';
$ec_lang['lpn_ds_col_link']='الرابط';
$ec_lang['lpn_ds_col_scaled']='محجَّم';
$ec_lang['lpn_ds_col_scaled_tip']='مع ضرب الطلبات في معامل تحجيم الطلب.';
$ec_lang['lpn_ds_col_unscaled']='غير محجَّم';
$ec_lang['lpn_ds_col_unscaled_tip']='مع الطلبات كما هي في السيناريو النشط عند هذه الخطوة الزمنية، وهي القيمة نفسها التي تعرضها الخريطة.';
$ec_lang['lpn_ds_no_junctions']='لا ملتقيات في هذا المشروع بعد، فلا طلبات لتحجيمها.';
$ec_lang['lpn_ds_skipped']='العناصر المحددة التي ليست ملتقيات وتُركت كما هي: {n}.';
$ec_lang['lpn_ds_bad_multiplier']='أدخل معامل تحجيم للطلب يساوي صفراً أو أكثر، مثل 1.5.';
$ec_lang['lpn_ds_stale']='تغيّر الرسم، فمُسحت نتائج تحجيم الطلب. شغّله مرة أخرى.';
$ec_lang['lpn_analyze_at_time']='الخطوة الزمنية: {time}.';
$ec_lang['lpn_analyze_time_moved']='⚠ حُسب هذا عند {time}، والساعة الآن عند {now}. شغّله مرة أخرى للخطوة الزمنية المعروضة.';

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
$ec_lang['lpn_file_import_survey']='نقاط مساحية…';
$ec_lang['lpn_file_import_survey_tip']='اقرأ قائمة نقاط مساحية من ملف نصي وأنشئ ملتقى واحداً عند كل نقطة، مع أخذ إعدادات العنصر الجديد لكل ما لا يذكره الملف. لا تُرسم أنابيب ما لم تعلّم قراءة الوصف كرموز ميدانية، ويُبلَّغ عن كل صف يُتخطى. تُقرأ الإحداثيات في نظام الإحداثيات الذي يستخدمه هذا المشروع بالفعل، سواء كان مُسنداً جغرافياً أم لا.';
// GeoJSON import of Shapes (Task 779). Only points, lines and polygons come in, as Shapes; the
// network is imported from an EPANET file. Every feature not imported is named in the report.
$ec_lang['lpn_file_import_shapes']='ملف GeoJSON…';
$ec_lang['lpn_file_import_shapes_tip']='يقرأ نقاط ملف GeoJSON وخطوطه ومضلعاته إلى هذا المشروع أشكالاً. ولا تُستورد عناصر الشبكة الموجودة في الملف؛ استورد الشبكة عبر ملف، استيراد، الشبكة، ملف EPANET أو ملف، استيراد، الشبكة، ملف GeoJSON. ويجب أن يكون المشروع مُسنداً جغرافياً أو أن يحدد نظام إحداثيات.';
$ec_lang['lpn_file_import_gjnet']='ملف GeoJSON…';
$ec_lang['lpn_file_import_gjnet_tip']='يفتح ملف GeoJSON مشروعاً جديداً. تُستورد النقاط ملتقيات أو خزانات أو صهاريج، والخطوط أنابيب. ويُقرأ الملف المصدَّر من هذه الصفحة كما كُتب؛ أما أي ملف آخر فتربط خطوة واحدة حقوله بالخصائص والوحدات.';
$ec_lang['lpn_gjnet_refuse_crs']='يذكر {file} نظام الإحداثيات {crs}. مواضع GeoJSON هي خطوط العرض والطول في WGS 84 (RFC 7946)، ولا تحوّل هذه الصفحة ملف GeoJSON من نظام آخر. صدّر الطبقة من نظام المعلومات الجغرافية بنظام EPSG:4326 (WGS 84)، ثم استورد ذلك الملف.';
$ec_lang['lpn_gjnet_refuse_empty']='لا يحوي {file} نقاطاً ولا خطوطاً.';
$ec_lang['lpn_gjnet_target_node_type']='نوع العقدة';
$ec_lang['lpn_gjnet_target_custom']='خاصية مخصصة';
$ec_lang['lpn_gjnet_target_skip']='عدم الاستيراد';
$ec_lang['lpn_gjnet_points_heading']='حقول النقاط (الملتقيات والخزانات والصهاريج)';
$ec_lang['lpn_gjnet_lines_heading']='حقول الخطوط (الأنابيب)';
$ec_lang['lpn_gjnet_no_fields']='ليست لهذه المعالم حقول خصائص.';
$ec_lang['lpn_gjnet_col_field']='الحقل';
$ec_lang['lpn_gjnet_col_example']='مثال';
$ec_lang['lpn_gjnet_col_fills']='يملأ';
$ec_lang['lpn_gjnet_col_unit']='الوحدة';
$ec_lang['lpn_gjnet_beta']='تجريبي: الملاحظات مطلوبة';
$ec_lang['lpn_gjnet_beta_tip']='جُرّب هذا الاستيراد على ملفات قليلة من برامج نظم المعلومات الجغرافية. للإبلاغ عن مشكلة أو اقتراح تغيير، اضغط {button} في الصفحة وصف الملف.';
$ec_lang['lpn_gjnet_intro']='وُجدت نقاط: {points}، وخطوط: {lines}. تُستورد النقاط ملتقيات أو خزانات أو صهاريج، والخطوط أنابيب. اختر الخاصية التي يملؤها كل حقل ووحدة كل رقم.';
$ec_lang['lpn_gjnet_other']='{n} من المعالم ليست نقاطاً ولا خطوطاً ولن تُستورد؛ ويدرجها التقرير.';
$ec_lang['lpn_gjnet_tolerance']='سماحية الربط (m)';
$ec_lang['lpn_gjnet_tolerance_tip']='يُربط طرف الخط الواقع ضمن هذه المسافة من نقطة، أو من طرف خط آخر، بها. ويُعطى طرف الخط الأبعد من هذه المسافة عن كل نقطة ملتقى جديداً.';
$ec_lang['lpn_gjnet_working']='جارٍ استيراد {file}…';
$ec_lang['lpn_gjnet_title']='استيراد شبكة GeoJSON: {file}';
$ec_lang['lpn_gjnet_report_lead']='يُدرج أدناه كل تغيير جرى أثناء الاستيراد وكل معلَم لم يُستورد، مع السبب:';
$ec_lang['lpn_gjnet_and_more']='و{n} أخرى';
$ec_lang['lpn_gjnet_note_crs']='يذكر الملف نظام الإحداثيات {crs}، وهو خطوط العرض والطول في WGS 84، النظام الذي يشترطه RFC 7946. وقُرئت المواضع كما ذُكرت.';
$ec_lang['lpn_gjnet_note_crs_nad83']='يذكر الملف NAD83 (EPSG:4269). وقُرئت مواضعه على أنها WGS 84، مما يضعها ضمن نحو 1 إلى 2 m من موضعها في NAD83.';
$ec_lang['lpn_gjnet_note_skip_geometry']='لم يُستورد: المعلَم ليس نقطة ولا خطاً.';
$ec_lang['lpn_gjnet_note_skip_kind']='لم يُستورد: لا يذكر المعلَم node_type ولا link_type.';
$ec_lang['lpn_gjnet_note_skip_position']='لم يُستورد: موضع ليس خط عرض وطول صالحاً.';
$ec_lang['lpn_gjnet_note_skip_id']='لم يُستورد: الاسم ليس معرّفاً صالحاً، أو يحمله عنصر آخر من النوع نفسه.';
$ec_lang['lpn_gjnet_note_skip_no_node']='لم يُستورد: عقدة البداية أو النهاية المسماة ليست في الملف.';
$ec_lang['lpn_gjnet_note_skip_loop']='لم يُستورد: طرفا الخط يتصلان بالعقدة نفسها.';
$ec_lang['lpn_gjnet_note_id_new']='لا تذكر هذه المعالم معرّفاً صالحاً وأُعطيت المعرّف المبيّن بين قوسين.';
$ec_lang['lpn_gjnet_note_id_dup']='تذكر هذه المعرّفات أكثر من معلَم واحد من النوع نفسه. وأُعطي كل معلَم لاحق المعرّف المبيّن بين قوسين.';
$ec_lang['lpn_gjnet_note_unmapped_id_point']='لم يُختر حقل لمعرّف النقطة، فأُعطيت كل عقدة مستوردة من نقطة معرّفاً.';
$ec_lang['lpn_gjnet_note_unmapped_id_line']='لم يُختر حقل لمعرّف الخط، فأُعطي كل أنبوب معرّفاً.';
$ec_lang['lpn_gjnet_note_skip_short']='لم يُستورد: يحتاج الخط إلى موضعين على الأقل.';
$ec_lang['lpn_gjnet_note_elev_taken']='لا تذكر هذه العقد منسوباً. وأُعطيت كل منها منسوب العقدة المبيّنة بين قوسين: للملتقى المضاف عند طرف خط، العقدة عند الطرف الآخر من أنبوبه، وإلا أقرب عقدة تذكر منسوباً.';
$ec_lang['lpn_gjnet_note_default_elev_added']='أُضيفت هذه الملتقيات عند أطراف الخطوط ولها المنسوب الافتراضي، {value}، لأن لا عقدة في الملف تذكر منسوباً.';
$ec_lang['lpn_gjnet_note_demand_kept']='ليس للخزان أو الصهريج طلب، فأُبقي الطلب المذكور على هذه العقد خاصية مخصصة هي {key}.';
$ec_lang['lpn_gjnet_note_parts']='في هذه الخطوط متعددة الأجزاء أجزاء غير متصلة، واستُوردت أنبوباً لكل جزء.';
$ec_lang['lpn_gjnet_note_parts_points']='استُوردت هذه المعالم متعددة النقاط عقدة لكل نقطة.';
$ec_lang['lpn_gjnet_note_junction_added']='أُضيفت هذه الملتقيات حيث لا يقع طرف خط ضمن {tol} من نقطة. ولكل منها الطلب الأساسي الافتراضي.';
$ec_lang['lpn_gjnet_note_end_moved']='لهذه الأنابيب طرف ضمن {tol} من نقطة أو من طرف خط آخر، لكنه ليس عليها. وقد وُصل بها؛ وأكبر مسافة هي {dist}.';
$ec_lang['lpn_gjnet_note_end_on_pipe']='أطراف الخطوط هذه واقعة على الأنبوب المبيّن بين قوسين، لكن ليس عند طرفه، وهي غير متصلة به.';
$ec_lang['lpn_gjnet_note_z']='تذكر هذه النقاط إحداثياً ثالثاً، لم يُستورد.';
$ec_lang['lpn_gjnet_note_default_elev']='لا تذكر هذه العقد منسوباً ولها المنسوب الافتراضي، {value}.';
$ec_lang['lpn_gjnet_note_unmapped_elev']='لم يُختر حقل للمنسوب، فلكل عقدة المنسوب الافتراضي، {value}، ولا تتضمن الأطوال التلقائية فرق منسوب.';
$ec_lang['lpn_gjnet_note_default_demand']='لا تذكر هذه الملتقيات طلباً أساسياً ولها الطلب الأساسي الافتراضي، {value}.';
$ec_lang['lpn_gjnet_note_unmapped_demand']='لم يُختر حقل للطلب الأساسي، فلكل ملتقى الطلب الأساسي الافتراضي، {value}.';
$ec_lang['lpn_gjnet_note_default_diameter']='لا تذكر هذه الأنابيب قطراً ولها القطر الافتراضي، {value}.';
$ec_lang['lpn_gjnet_note_unmapped_diameter']='لم يُختر حقل للقطر، فلكل أنبوب القطر الافتراضي، {value}.';
$ec_lang['lpn_gjnet_note_default_roughness']='لا تذكر هذه الأنابيب خشونة ولها الخشونة الافتراضية، {value}.';
$ec_lang['lpn_gjnet_note_unmapped_roughness']='لم يُختر حقل للخشونة، فلكل أنبوب الخشونة الافتراضية، {value}.';
$ec_lang['lpn_gjnet_note_default_k']='لا تذكر هذه الأنابيب معامل فاقد موضعي، فلكل منها 0، كما في ملف EPANET الذي لا يذكره.';
$ec_lang['lpn_gjnet_note_unmapped_k']='لم يُختر حقل لمعامل الفاقد الموضعي، فلكل أنبوب 0، كما في ملف EPANET الذي لا يذكره.';
$ec_lang['lpn_gjnet_note_default_tank']='لهذه الصهاريج أعماق الماء الافتراضية وقطر الصهريج الافتراضي.';
$ec_lang['lpn_gjnet_note_length_auto']='لا تذكر هذه الأنابيب طولاً. ويُحسب كل طول من الخط (تلقائي).';
$ec_lang['lpn_gjnet_note_unmapped_length']='لم يُختر حقل للطول، فيُحسب طول كل أنبوب من الخط (تلقائي).';
$ec_lang['lpn_gjnet_note_value_unread']='هذه القيم ليست أرقاماً أو غير معروفة، ولم تُستخدم.';
$ec_lang['lpn_gjnet_note_field_skipped']='لم تُستورد هذه الحقول، بحسب الاختيار.';
$ec_lang['lpn_gjnet_note_field_custom']='استُوردت هذه الحقول خصائص مخصصة.';
$ec_lang['lpn_gjnet_note_results']='لم تُستورد النتائج الموجودة في الملف. يحسبها احسب من جديد.';
$ec_lang['lpn_gjnet_note_demand_rows']='كان لهذه الملتقيات أكثر من صف طلب. وملف GeoJSON لا يحوي إلا الأول، وهو الذي استُورد.';
$ec_lang['lpn_gjnet_note_pipe_type']='تذكر هذه الأنابيب نوع الأنبوب المبيّن بين قوسين، وملف GeoJSON لا يحوي تعريفه. لم يُستورد نوع الأنبوب؛ واستُوردا القطر والخشونة المذكوران في الملف.';
$ec_lang['lpn_gjnet_note_pattern_conflict']='هذه الأنماط مذكورة بمضاعِفات مختلفة في معالم مختلفة. واستُخدم الأول.';
$ec_lang['lpn_gjnet_note_end_off_node']='خط كل رابط من هذه لا يبدأ عند عقدتها ولا ينتهي عندها. واستُخدم موضع العقدة.';
$ec_lang['lpn_gjnet_note_not_held']='لا يحوي ملف GeoJSON ضوابط ولا قواعد ولا إعدادات الوقت ولا عناصر النص ولا خيارات EPANET ولا مكتبات أنواع الأنابيب والتجهيزات ومنحنيات الكفاءة، فلم يُستورد شيء من ذلك.';
$ec_lang['lpn_geojson_import_done']='استُوردت {n} أشكال من {file}.';
$ec_lang['lpn_geojson_import_done_one']='استُورد شكل واحد من {file}.';
$ec_lang['lpn_geojson_import_renamed']='لا يمكن استخدام {n} من أسماء المعالم معرّفات للأشكال. مُنح كل شكل معرّفاً آخر وبقي يحمل اسم معلمه: {list}.';
$ec_lang['lpn_geojson_import_renamed_one']='لا يمكن استخدام اسم معلم واحد معرّفاً للشكل. مُنح الشكل معرّفاً آخر وبقي يحمل اسم معلمه: {list}.';
$ec_lang['lpn_geojson_import_skipped']='لم يُستورد {n} من المعالم: {list}.';
$ec_lang['lpn_geojson_import_skipped_one']='لم يُستورد معلم واحد: {list}.';
$ec_lang['lpn_geojson_import_why_network']='عنصر شبكة';
$ec_lang['lpn_geojson_import_why_geometry']='ليس نقطة أو خطاً أو مضلعاً';
$ec_lang['lpn_geojson_import_why_position']='الموضع ليس خط عرض وخط طول صالحين';
$ec_lang['lpn_geojson_import_holes']='لم تُستورد {n} من ثقوب المضلعات. للشكل حدّ واحد.';
$ec_lang['lpn_geojson_import_holes_one']='لم يُستورد ثقب مضلع واحد. للشكل حدّ واحد.';
$ec_lang['lpn_geojson_import_parts']='استُوردت {n} من المعالم متعددة الأجزاء في صورة شكل واحد لكل جزء.';
$ec_lang['lpn_geojson_import_parts_one']='استُورد معلم واحد متعدد الأجزاء في صورة شكل واحد لكل جزء.';
$ec_lang['lpn_geojson_import_local']='مواضع GeoJSON هي خطوط عرض وخطوط طول، وليس لهذا المشروع موضع على الأرض يمكن تحويلها إليه. أسنده جغرافياً أولاً عبر الخريطة، خريطة العالم، إرفاق، ثم استورد مرة أخرى.';
$ec_lang['lpn_geojson_import_unreadable']='{file} ليس ملف GeoJSON: {detail}';
$ec_lang['lpn_file_import_dxf']='ملف DXF…';
$ec_lang['lpn_file_import_dxf_tip']='اقرأ النقاط والخطوط والخطوط المتعددة القطع من ملف DXF نصي ASCII إلى هذا المشروع في صورة أشكال، مع الاحتفاظ باسم كل طبقة خاصية. تُعدّ الكيانات الأخرى وتُسرد ولا تُستورد. تُقرأ الإحداثيات على أنها X وY لهذا المشروع، دون تحويل.';
$ec_lang['lpn_file_import_shp']='ملف Shapefile…';
$ec_lang['lpn_file_import_shp_tip']='اقرأ النقاط والخطوط والمضلعات من ملف ESRI shapefile إلى هذا المشروع في صورة أشكال، مع الاحتفاظ بأعمدة السمات خصائص. حدّد إما ملف .zip أو ملف .shp مع ملفات .shx و.dbf و.prj الخاصة به (اضغط Ctrl أو Shift لتحديد عدة ملفات). تُحوَّل الإحداثيات المختلفة في نظام إحداثياتها عن نظام المشروع، ويذكر الإشعار ذلك.';
$ec_lang['lpn_dxf_import_skipped']='لم يُستورد {n} من الكيانات: {list}.';
$ec_lang['lpn_dxf_import_skipped_one']='لم يُستورد كيان واحد: {list}.';
$ec_lang['lpn_dxf_import_inblocks']='في تعريفات الكتل';
$ec_lang['lpn_dxf_import_bulge']='في {n} من الخطوط المتعددة القطع مقاطع قوسية، استُوردت مقاطع مستقيمة بين رؤوسها.';
$ec_lang['lpn_dxf_import_bulge_one']='في خط متعدد القطع واحد مقاطع قوسية، استُوردت مقاطع مستقيمة بين رؤوسه.';
$ec_lang['lpn_dxf_import_units']='يذكر الرسم أن وحداته {theirs} ويستخدم هذا المشروع {ours}. لم تتغير الأرقام.';
$ec_lang['lpn_dxf_import_refuse_geo']='رسم DXF مستوٍ، وهذا المشروع بخطوط العرض والطول، فلا موضع لإحداثيات {file} فيه. استخدم تحويل باسم… لنسخ المشروع إلى نظام إحداثيات، ثم استورد مرة أخرى.';
$ec_lang['lpn_dxf_import_unreadable']='{file} ليس ملف DXF نصياً بصيغة ASCII.';
$ec_lang['lpn_dxf_import_binary']='{file} ملف DXF ثنائي. احفظه من برنامج CAD بصيغة DXF نصية ASCII، ثم استورد مرة أخرى.';
$ec_lang['lpn_shapes_import_frame']='قُرئت الإحداثيات على أنها {frame}، دون تحويل.';
$ec_lang['lpn_shapes_frame_xy']='X وY لهذا المشروع';
$ec_lang['lpn_shapes_frame_latlon']='خط العرض وخط الطول';
$ec_lang['lpn_shp_import_skipped']='لم يُستورد {n} من السجلات لأن نوع شكلها غير مقروء: {list}.';
$ec_lang['lpn_shp_import_skipped_one']='لم يُستورد سجل واحد لأن نوع شكله غير مقروء: {list}.';
$ec_lang['lpn_shp_import_attrs']='أعمدة السمات المحتفظ بها خصائصَ لكل شكل: {list}.';
$ec_lang['lpn_shp_import_noprj']='لا يوجد ملف .prj، فقُرئت الإحداثيات على أنها {frame}، دون تحويل.';
$ec_lang['lpn_shp_import_prj_same']='يذكر ملف .prj أن النظام {crs}، وهو نظام إحداثيات هذا المشروع، فلم تتغير الإحداثيات.';
$ec_lang['lpn_shp_import_converted']='الإحداثيات خطوط عرض وخطوط طول. حُوِّلت إلى {crs} بالتحويل الذي تستخدمه الخريطة.';
$ec_lang['lpn_shp_import_prj_other']='يذكر ملف .prj أن النظام {theirs}. لا يحدد هذا المشروع نظام إحداثيات، فقُرئت الإحداثيات على أنها {frame}، دون تحويل.';
$ec_lang['lpn_shp_import_refuse_local']='{file} بخطوط العرض والطول، وليس لهذا المشروع موضع على الأرض يمكن تحويلها إليه. أسنده جغرافياً أولاً عبر الخريطة، خريطة العالم، إرفاق، ثم استورد مرة أخرى.';
$ec_lang['lpn_shp_import_refuse_crs']='يذكر {file} أن النظام {theirs}، وهذا المشروع في {ours}. لم يُستورد شيء ولم يُحوَّل شيء.';
$ec_lang['lpn_shp_import_refuse_range']='لا يحتوي {file} على ملف .prj، وإحداثياته ليست خطوط عرض وخطوط طول، فلا يمكن وضعها في هذا المشروع.';
$ec_lang['lpn_shp_import_noshp']='لا يحتوي {file} على ملف .shp. حدّد إما ملف .zip الخاص بـ shapefile أو ملف .shp مع ملفات .shx و.dbf و.prj الخاصة به (اضغط Ctrl أو Shift لتحديد عدة ملفات).';
$ec_lang['lpn_shp_import_manyshp']='يحتوي {file} على أكثر من shapefile واحد. استورد واحداً في كل مرة.';
$ec_lang['lpn_shp_import_unreadable']='{file} ليس shapefile تستطيع هذه الصفحة قراءته: {detail}';
$ec_lang['lpn_shp_import_pick_hint']='الـ shapefile عدة ملفات. حدّد ملف .shp مع ملفات .shx و.dbf و.prj الخاصة به (اضغط Ctrl أو Shift لتحديد عدة ملفات)، أو حدّد ملف .zip.';
$ec_lang['lpn_shp_import_webmerc_ask']='لا يحتوي {file} على ملف .prj، وأرقامه ليست خطوط عرض وخطوط طول، لكنها تلائم أمتار Web Mercator (EPSG:3857)، وهو النظام الذي تستخدمه QGIS وخرائط الويب. هل تريد استيرادها بنظام EPSG:3857 وتحويلها إلى هذا المشروع؟';
$ec_lang['lpn_shp_import_webmerc_ok']='استيراد بنظام EPSG:3857';
$ec_lang['lpn_shp_import_webmerc_far_ask']='يذكر {file} أن النظام {theirs}، وعند قراءة إحداثياته بذلك النظام تقع على بعد {km} كم من هذا المشروع. وعند قراءتها بأمتار Web Mercator (EPSG:3857)، وهو النظام الذي تستخدمه QGIS وخرائط الويب، تقع حيث يقع هذا المشروع. هل تريد استيرادها بنظام EPSG:3857 وتحويلها إلى هذا المشروع؟';
$ec_lang['lpn_shp_import_reprojected']='حُوِّلت الإحداثيات من {theirs} إلى {ours}.';
$ec_lang['lpn_shp_import_unplaced']='لـ{n} من السجلات إحداثيات لا يستطيع هذا المشروع وضعها، مثل خط عرض يتجاوز حد الخريطة. أرقام السجلات: {list}.';
$ec_lang['lpn_shp_import_unplaced_one']='لسجل واحد إحداثيات لا يستطيع هذا المشروع وضعها، مثل خط عرض يتجاوز حد الخريطة. رقم السجل: {list}.';
$ec_lang['lpn_shapes_import_none']='لم يُستورد شيء من {file}.';
$ec_lang['lpn_shp_import_convert_hint']='استخدم تحويل باسم… لنسخ المشروع إلى {theirs}، ثم استورد مرة أخرى.';
$ec_lang['lpn_shp_import_damaged']='{file} تالف أو مقطوع، فلم يُستورد شيء.';
$ec_lang['lpn_shp_import_deleted']='لم يُستورد {n} من السجلات المعلَّمة محذوفة في ملف .dbf.';
$ec_lang['lpn_shp_import_deleted_one']='لم يُستورد سجل واحد معلَّم محذوف في ملف .dbf.';
$ec_lang['lpn_dxf_import_paperspace']='في فضاء الورقة';
$ec_lang['lpn_shapes_import_more']='و{n} أخرى';
$ec_lang['lpn_survey_read_error']='تعذّرت قراءة ذلك الملف من قرصك.';
$ec_lang['lpn_survey_cancelled']='لم يُنشَأ شيء ولم يتغيّر شيء.';
// What the project calls its two axes, for a sentence js/lpn-survey.js writes about a column. The
// page's own axisNames() answers this for a project that is open; these two are the fallback for a
// reading done before there is one, and they are the surveyor's own words rather than the map's.
// A column in a file that states no names of its own. Counted from 1, the way a spreadsheet does.
$ec_lang['lpn_survey_err_empty']='لا يحتوي ذلك الملف على شيء.';
$ec_lang['lpn_survey_err_unreadable']='تعذّرت قراءة ذلك الملف كقائمة نقاط مساحية.';
$ec_lang['lpn_survey_err_ambiguous_coord']='يمكن أن يكون أكثر من عمود في ذلك الملف هو {axis} ({detail})، ولا تختار هذه الصفحة بينها. اترك واحداً منها فقط مسمّى {axis} وحاول مرة أخرى.';
$ec_lang['lpn_survey_err_no_points']='لم يُقرَأ ولا صف واحد من ذلك الملف كنقطة مساحية. الصفوف المقروءة: {detail}';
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
$ec_lang['lpn_survey_format_label']='تنسيق الملف:';
$ec_lang['lpn_survey_format_internal']='محدَّد داخلياً';
$ec_lang['lpn_survey_create']='إنشاء عُقَد';
// Which of the two answered for THIS file, said out loud, so the reader can see that a header beat
// the chooser rather than taking it on trust.
$ec_lang['lpn_survey_note_header_unread']='تُخُطِّي السطر الأول: فهو لا يسمّي أي أعمدة تعرفها هذه الصفحة.';
$ec_lang['lpn_survey_type_label']='نوع العقدة:';
$ec_lang['lpn_survey_confirm_junction']='وُجد {n} ملتقى (ملتقيات). هل تريد المتابعة؟';
$ec_lang['lpn_survey_confirm_reservoir']='وُجد {n} خزان (خزانات). هل تريد المتابعة؟';
$ec_lang['lpn_survey_confirm_tank']='وُجد {n} صهريج (صهاريج). هل تريد المتابعة؟';
$ec_lang['lpn_survey_report_junction']='استُورد {n} ملتقى (ملتقيات)، منها {m} بمنسوب.';
$ec_lang['lpn_survey_report_reservoir']='استُورد {n} خزان (خزانات)، منها {m} بمنسوب.';
$ec_lang['lpn_survey_report_tank']='استُورد {n} صهريج (صهاريج)، منها {m} بمنسوب.';
$ec_lang['lpn_survey_report_clean']='استُوردت كل نقطة في الملف دون تغيير.';
$ec_lang['lpn_survey_report_notes']='أخطاء الاستيراد وملاحظاته:';
$ec_lang['lpn_survey_sev_error']='خطأ';
$ec_lang['lpn_survey_sev_warning']='تحذير';
$ec_lang['lpn_survey_note_line']='السطر {line}: {sev}: {code}: {text}';
$ec_lang['lpn_survey_note_row_short']='أعمدة أقل مما يلزم لتنسيق الملف أعلاه.';
$ec_lang['lpn_survey_note_coord_missing']='خلية {axis} فارغة.';
$ec_lang['lpn_survey_note_bad_coord']='لا يُقرَأ {axis} كرقم.';
$ec_lang['lpn_survey_note_coord_range']='{axis} خارج النطاق الذي يسمح به هذا المشروع.';
$ec_lang['lpn_survey_note_bad_elev']='منسوب غير رقمي. استُورد بلا منسوب.';
$ec_lang['lpn_survey_note_ambiguous_elev']='قد يكون أكثر من عمود هو المنسوب، فلم يُقرَأ أي منها.';
$ec_lang['lpn_survey_note_blank_rows']='سطور فارغة جرى تخطّيها: {detail}.';
$ec_lang['lpn_survey_note_id_duplicate']='الاسم مستخدَم بالفعل سابقاً في هذا الملف، عُيِّن اسم جديد.';
$ec_lang['lpn_survey_note_id_taken']='الاسم موجود بالفعل في المشروع، عُيِّن اسم جديد.';
$ec_lang['lpn_survey_note_id_invalid']='لا يمكن استخدام هذا الاسم هنا، عُيِّن اسم جديد.';
// Field codes (Task 771): the Description read as Carlson-style codes. See dev/survey-codes.md.
$ec_lang['lpn_survey_codes_toggle']='قراءة الوصف كرموز ميدانية';
$ec_lang['lpn_survey_codes_tip']='تُقرأ أول كلمة في كل وصف على أنها رمز من الجدول. تنضم النقاط ذات رمز الخط نفسه في أنبوب واحد بترتيب الملف، ويُعدّ WL1 وWL2 خطين منفصلين. يبدأ +0 خطاً، وينهيه -0، ويغلقه CLO. تنضم JPN متبوعة باسم نقطة إلى تلك النقطة (Carlson)، ويكتبها Civil 3D بصيغة CPN.';
$ec_lang['lpn_survey_codes_col_code']='الرمز';
$ec_lang['lpn_survey_codes_col_type']='نوع العنصر';
$ec_lang['lpn_survey_codes_add']='إضافة رمز';
$ec_lang['lpn_survey_codes_remove']='إزالة الرمز';
$ec_lang['lpn_survey_confirm_coded']='عُثر على {j} من الملتقيات و{r} من الخزانات و{t} من الصهاريج و{p} من الأنابيب. هل تتابع؟';
$ec_lang['lpn_survey_report_coded']='استُورد {j} من الملتقيات و{r} من الخزانات و{t} من الصهاريج و{p} من الأنابيب، منها {m} من العقد ذات منسوب.';
$ec_lang['lpn_survey_note_code_unknown']='الرمز غير موجود في جدول الرموز، فاستُورد بنوع العقدة المختار أعلاه.';
$ec_lang['lpn_survey_note_code_two_nodes']='أكثر من رمز عقدة واحد، واستُخدم الأول.';
$ec_lang['lpn_survey_note_code_unread']='ليست كل كلمة رمزاً تقرؤه هذه الصفحة، فبقيت في الوصف.';
$ec_lang['lpn_survey_note_vertex_text']='ليست كل كلمة رمزاً تقرؤه هذه الصفحة، ولا تحتفظ الرأس بوصف.';
$ec_lang['lpn_survey_note_join_missing']='تسمّي JPN أو CPN نقطة غير موجودة في هذا الملف أو المشروع، فلم يُرسم لها أنبوب.';
$ec_lang['lpn_survey_note_join_no_line']='JPN أو CPN على نقطة بلا رمز خط، فلم يُرسم لها أنبوب.';
$ec_lang['lpn_survey_note_pipe_one_node']='يعود هذا الخط إلى العقدة نفسها دون أي عقدة أخرى بينهما، فلم يُرسم له أنبوب.';
$ec_lang['lpn_survey_note_line_one_point']='نقطة وحيدة على خطها، فلم يُرسم منها أنبوب.';
$ec_lang['lpn_survey_note_vertices']='النقاط التي أصبحت رؤوساً للأنابيب: {detail}. لا يحتفظ الرأس باسم ولا منسوب ولا وصف.';
$ec_lang['lpn_survey_note_no_desc']='الرموز الميدانية مفعَّلة، لكن هذا الملف لا يحتوي على عمود وصف، فلم تُقرأ أي رموز.';
$ec_lang['lpn_survey_note_ring_junction']='أصبحت هذه النقطة ملتقى حتى تُغلق الحلقة.';
$ec_lang['lpn_survey_note_pipe_zero_length']='هذه النقطة في الموضع نفسه الذي توجد فيه العقدة السابقة لها، فلا طول للأنبوب بينهما.';
$ec_lang['lpn_survey_note_node_on_pipe']='تقع هذه النقطة تماماً على أنبوب غير متصل بها. إذا كانا متصلين، أضف JPN لبيان ذلك.';
$ec_lang['lpn_settings_demand_model']='نموذج الطلب';
$ec_lang['lpn_settings_demand_model_tip']='اختر كيف تتلقى الملتقيات التدفق. يوفّر النموذج المعتمد على الطلب (DDA) كل طلب بالكامل مهما كان الضغط. ويوفّر النموذج المعتمد على الضغط (PDA) أقل من الطلب حيث يكون الضغط دون الضغط المطلوب.';
$ec_lang['lpn_settings_demand_model_dda']='معتمد على الطلب';
$ec_lang['lpn_settings_demand_model_pda']='معتمد على الضغط';
$ec_lang['lpn_settings_min_pressure']='أدنى ضغط';
$ec_lang['lpn_settings_min_pressure_tip']='أدخل الضغط الذي لا يتلقى الملتقى عنده أو دونه أي تدفق. استخدم وحدة ضغط هذا المشروع.';
$ec_lang['lpn_settings_req_pressure']='الضغط المطلوب';
$ec_lang['lpn_settings_req_pressure_tip']='أدخل الضغط الذي يتلقى الملتقى عنده أو فوقه طلبه الكامل. يجب أن يكون أكبر من أدنى ضغط. استخدم وحدة ضغط هذا المشروع. اتركه فارغاً لاستخدام القيمة الافتراضية في EPANET، وهي بوحدة psi لوحدات التدفق الأمريكية وبالأمتار فيما عدا ذلك.';
$ec_lang['lpn_settings_pressure_exponent']='أس الضغط';
$ec_lang['lpn_settings_pressure_exponent_tip']='أدخل أس المنحنى الذي يرتفع من تدفق صفري عند أدنى ضغط إلى الطلب الكامل عند الضغط المطلوب.';
$ec_lang['lpn_result_delivered_demand']='الطلب المُسلَّم';
$ec_lang['lpn_result_delivered_demand_tip']='التدفق الذي يتلقاه هذا الملتقى فعلاً في نموذج الطلب المعتمد على الضغط. وهو أقل من الطلب عندما يكون الضغط دون الضغط المطلوب.';
$ec_lang['lpn_result_demand_deficit']='عجز الطلب';
$ec_lang['lpn_result_demand_deficit_tip']='الجزء من الطلب عند هذا الملتقى الذي لا يُسلَّم، لأن الضغط دون الضغط المطلوب.';
$ec_lang['lpn_pda_deficit_note']='الملتقيات التي تتلقى أقل من طلبها: {n}.';
$ec_lang['lpn_diag_pda_pressures']='يجب أن يكون الضغط المطلوب أكبر من أدنى ضغط. غيّر أحدهما في الإعدادات.';
$ec_lang['lpn_inp_drop_pressure_unit']='يذكر هذا الملف وحدة ضغط غير التي تقرؤها هذه الصفحة لوحدة التدفق فيه، وهي psi للوحدات الأمريكية وبالأمتار فيما عدا ذلك. يُقرأ كل ضغط في الملف على هذا الأساس، فتحقق من ضبط الصمامات ومعاملات القطارة وحدود الطلب المعتمد على الضغط التي يحتويها. السطر محفوظ ويُكتب عند التصدير.';

// Map > Screenshot (Tom, 2026-10-05): a snipping tool that re-draws the dragged map area larger than its screen size (3x unless the Screenshot box says otherwise).
$ec_lang['lpn_screenshot_menu']='لقطة الشاشة';
$ec_lang['lpn_screenshot_tip']='التقط صورة لمنطقة الخريطة التي تسحبها، بدقة أعلى من الشاشة. ارسم عليها علامات، ثم انسخها إلى تقرير بزر نسخ. انقر دون سحب لالتقاط الخريطة كاملة.';
$ec_lang['lpn_screenshot_hint']='اسحب مستطيلاً فوق الخريطة، أو انقر لالتقاط الخريطة كاملة. يلغي Esc العملية.';
$ec_lang['lpn_screenshot_copied']='نُسخت لقطة الشاشة.';
$ec_lang['lpn_screenshot_saved']='الحافظة غير متاحة هنا، لذا نُزِّلت لقطة الشاشة ملف PNG.';
$ec_lang['lpn_screenshot_no_basemap']='تعذّر تضمين خريطة الشوارع أو الصورة الفضائية.';
$ec_lang['lpn_screenshot_failed']='تعذّر التقاط لقطة الشاشة.';
$ec_lang['lpn_snip_hint_free']='اسحب حول المنطقة المراد اقتصاصها، أو انقر لالتقاط الخريطة كاملة. يلغي Esc العملية.';
$ec_lang['lpn_snip_tip_rect']='اقتصاص مستطيل (S)';
$ec_lang['lpn_snip_tip_free']='اقتصاص شكل حر (S)';
$ec_lang['lpn_snip_tip_mode']='شكل الاقتصاص';
$ec_lang['lpn_snip_tip_map']='لقطة شاشة للخريطة كاملة';
$ec_lang['lpn_snip_tip_pen']='قلم';
$ec_lang['lpn_snip_tip_eraser']='ممحاة: انقر ضربة لإزالتها (E)';
$ec_lang['lpn_snip_tip_undo']='تراجع (Ctrl+Z)';
$ec_lang['lpn_snip_tip_redo']='إعادة (Ctrl+Y)';
$ec_lang['lpn_snip_tip_copy']='نسخ (Ctrl+C)';
$ec_lang['lpn_screenshot_scale_tip']='حجم الصورة كمضاعف لمنطقة الشاشة. كلما كبر كانت الصورة أوضح وأكبر حجماً.';
$ec_lang['lpn_prop_label_unit']='{label} ({unit})';
$ec_lang['lpn_prop_label_symbol_unit']='{label}، {symbol} ({unit})';
$ec_lang['lpn_prop_label_symbol']='{label}، {symbol}';
$ec_lang['lpn_guide_page_open']='فتح التطبيق';
$ec_lang['lpn_guide_page_desc']='دليل مستخدم {name}: صفحة لكل فصل، من الخريطة والخصائص إلى السيناريوهات وتحليل تدفق الحريق وتحليل الأهمية الحرجة.';
$ec_lang['lpn_guide_page_what']='{name} تطبيق ويب مجاني لنمذجة شبكات توزيع المياه، وهو امتداد لبرنامج EPANET.';
$ec_lang['lpn_guide_page_missing']='لا يوجد فصل بهذا الاسم. الفصول مدرجة أدناه.';
$ec_lang['lpn_guide_text_demands_box']='يدرج فئات الطلب للملتقى المحدد، صفاً لكل فئة، مع الطلب الأساسي ونمط الطلب لكل فئة. يضيف زر الزائد فئة. وعند وجود أكثر من فئة يكون الطلب الأساسي في الخصائص مجموعها ويكون للقراءة فقط. ويُدرج المشتركون المجمّعون عند الملتقى مع طلبهم. وفي سيناريو يكون التعديل تجاوزاً ولا يتغير الأساس.';
$ec_lang['lpn_guide_scn_move_term']='النقل أو الدمج بين السيناريوهات';
$ec_lang['lpn_guide_scn_move_def']='<p>لنقل عناصر من سيناريو إلى آخر أو دمجها، افتح جدولها، واستخدم قائمة النقر بالزر الأيمن لـ<strong>إظهار السيناريوهات</strong>، ثم اضبط مفتاح <strong>فعّال</strong> و<strong>مسح التجاوز</strong> كما تريد في كل سيناريو.</p>';
$ec_lang['lpn_guide_cmp_byasset_def']='<p>تحت الجدول، تدرج <strong>النتائج حسب العنصر</strong> صفاً لكل عنصر من النوع المختار في <strong>نوع العنصر</strong>، مع عمود لكل نتيجة معلَّمة في كل سيناريو، مثل الضغط عند كل ملتقى في الأساس وMax day وPeak hour. ويُقرأ السيناريو الذي له مدة تشغيل كلية عند الخطوة الزمنية الظاهرة، أو عند آخر خطوة زمنية له إن انتهى تشغيله أبكر، ويبيّن كل عنوان الوقت المقروء. والسيناريو الذي لا يمكن حله تبقى أعمدته فارغة مع ملاحظة تذكر السبب، ويُعلَّم السيناريو الذي لم يتقارب بعبارة (لم يتقارب) في عناوينه. ينسخ النسخ الجدول إلى الحافظة نصاً مفصولاً بعلامات جدولة، جاهزاً للصق في جدول بيانات. ويحفظ <strong>تنزيل CSV</strong> الجدول نفسه ملفاً. وكلاهما يحمل الوحدات في العناوين والأرقام كاملة، دون التقريب المعروض في المربع. وإشارة التدفق لا تبيّن إلا الاتجاه الذي افترضه الحلّال للأنبوب؛ ولا فائدة منها خارج الحلّال إلا لتبيّن في هذا الجدول هل تغيّر اتجاه تدفق بين السيناريوهات.</p>';
$ec_lang['lpn_guide_ff_dur_def']='<p>حين يشتمل المشروع على محاكاة ممتدة الفترة، اختر <strong>حريق لمدة محددة</strong> تحت <strong>خطوة التقرير المختبَرة</strong>. ويُسحب عندئذ <strong>تدفق الحريق المطلوب</strong> عند الملتقى الوحيد المحدد على الخريطة، بادئاً في الوقت المذكور في <strong>يبدأ الحريق عند</strong> وممتداً طوال <strong>مدة الحريق</strong>، وكلاهما من المضاعفات الصحيحة لخطوة الزمن للنمط. وتُشغَّل المحاكاة كلها على نسخة من الشبكة وتُقارن بالمحاكاة نفسها دون الحريق. ويذكر الملخص هل يحافظ الملتقى على <strong>الضغط المتبقي الواجب الحفاظ عليه</strong> أثناء الحريق، وأدنى ضغط في أي مكان، وهل يفرغ أي صهريج، وهل يتعافى النظام بعد الحريق. ويعطي أحد الجدولين أدنى منسوب لكل صهريج، ويعطي الآخر الضغط عند ملتقى الحريق في كل خطوة تقرير.</p>';
$ec_lang['lpn_ex_valves_title']='أنواع الصمامات، gpm (أمريكي)';
$ec_lang['lpn_ex_valves_desc']='خزان على قمة تل يغذي محوراً عبر صمام PBV، ويتفرع منه صمام PRV وصمام PSV وصمام FCV وصمام TCV وصمام GPV، وكل منها ينظّم في الشبكة المحلولة. بالغالون في الدقيقة، وبالقدم والبوصة.';
$ec_lang['lpn_ex_extension_si_title']='امتداد جونسون سيتي، ل/ث (متري)';
$ec_lang['lpn_ex_extension_si_desc']='نموذج امتداد خط رئيسي مع سيناريوهات معايرة اختبارية. يُنمذج النظام القائم خزاناً ومضخة استناداً إلى اختبار تدفق من حنفية حريق، في جونسون سيتي بولاية تكساس. وتُربط به حلقة جديدة من الخط الرئيسي بقطر 300 mm و200 mm. ويسلّم ملتقى حنفية الحريق 95 L/s بضغط متبقٍ قدره 14 m. باللتر في الثانية، وبالمتر والمليمتر.';
$ec_lang['lpn_ex_extension_title']='امتداد جونسون سيتي، gpm (أمريكي)';
$ec_lang['lpn_ex_extension_desc']='نموذج امتداد خط رئيسي مع سيناريوهات معايرة اختبارية. يُنمذج النظام القائم خزاناً ومضخة استناداً إلى اختبار تدفق من حنفية حريق، في جونسون سيتي بولاية تكساس. وتُربط به حلقة جديدة من الخط الرئيسي بقطر 12 بوصة و8 بوصات. ويسلّم ملتقى حنفية الحريق 1,500 gpm بضغط متبقٍ قدره 20 psi. بالغالون في الدقيقة، وبالقدم والبوصة.';
$ec_lang['lpn_ex_well_si_title']='بئر وصهريج موندي، ل/ث (متري)';
$ec_lang['lpn_ex_well_si_desc']='بئر ومضخة وصمام عدم رجوع وحلقة وصهريج مرتفع، مع محاكاة ممتدة الفترة مدتها 24 ساعة وسيناريوهات لـ Max day وPeak hour، في موندي بولاية تكساس. ويسلّم ملتقى حنفية الحريق 32 L/s بضغط متبقٍ قدره 14 m. باللتر في الثانية، وبالمتر والمليمتر.';
$ec_lang['lpn_ex_well_title']='بئر وصهريج موندي، gpm (أمريكي)';
$ec_lang['lpn_ex_well_desc']='بئر ومضخة وصمام عدم رجوع وحلقة وصهريج مرتفع، مع محاكاة ممتدة الفترة مدتها 24 ساعة وسيناريوهات لـ Max day وPeak hour، في موندي بولاية تكساس. ويسلّم ملتقى حنفية الحريق 500 gpm بضغط متبقٍ قدره 20 psi. بالغالون في الدقيقة، وبالقدم والبوصة.';
$ec_lang['lpn_result_status_cv']='CV';
$ec_lang['lpn_ovm_dot_clear_one']='انقر لمسح هذا التجاوز.';
$ec_lang['lpn_ovm_dot_alt']='هذا التجاوز مخزَّن في البديل "{alternative}".';
$ec_lang['lpn_ovm_dot_alt_shared']='هذا التجاوز مخزَّن في البديل "{alternative}"، ويستخدمه أيضاً {list}، لذا فإن مسحه أو تعديله يغيّرها هي أيضاً.';
$ec_lang['lpn_ovm_dot_set_from']='موروث من {name}. انقر لجعله تجاوزاً في هذا السيناريو، بالقيمة المعروضة.';
$ec_lang['lpn_morph_vertex']='نقطة انعطاف';
$ec_lang['lpn_morph_vertex_base']='لا يمكن تحويل ملتقى إلى نقطة انعطاف إلا في الأساس، لأن انعطافات الأنبوب هي نفسها في كل سيناريو.';
$ec_lang['lpn_morph_vertex_base_ask']='لا يمكن تحويل ملتقى إلى نقطة انعطاف إلا في الأساس، لأن انعطافات الأنبوب هي نفسها في كل سيناريو. هل تنتقل إلى الأساس وتغيّر النوع؟';
$ec_lang['lpn_morph_vertex_switch']='الانتقال إلى الأساس وتغيير النوع';
$ec_lang['lpn_morph_vertex_type']='لم يُحوَّل {id} إلى نقطة انعطاف: الملتقى وحده يمكن أن يصبح نقطة انعطاف.';
$ec_lang['lpn_morph_vertex_links']='لم يُحوَّل {id} إلى نقطة انعطاف: فهو يصل {n} أنابيب، ونقطة الانعطاف تنتمي إلى أنبوب واحد بالضبط، لذا يجب أن يصل الملتقى أنبوبين بالضبط.';
$ec_lang['lpn_morph_vertex_kind']='لم يُحوَّل {id} إلى نقطة انعطاف: فبه مضخة أو صمام متصل، ونقطة الانعطاف لا تنتمي إلا إلى أنبوب.';
$ec_lang['lpn_morph_vertex_loop']='لم يُحوَّل {id} إلى نقطة انعطاف: فأنبوباه يصلان الملتقى الآخر نفسه، ولا يمكن لأنبوب واحد أن يبدأ وينتهي عند الملتقى نفسه.';
$ec_lang['lpn_morph_vertex_demand']='لم يُحوَّل {id} إلى نقطة انعطاف: فله طلب أو معامل قطّارة، ونقطة الانعطاف لا طلب لها. اضبطهما على 0 أولاً.';
$ec_lang['lpn_morph_vertex_customers']='لم يُحوَّل {id} إلى نقطة انعطاف: فالمشتركون متصلون به، ونقطة الانعطاف لا مشتركين لها.';
$ec_lang['lpn_morph_vertex_text']='لم يُحوَّل {id} إلى نقطة انعطاف: فهناك نص مرتبط به.';
$ec_lang['lpn_morph_vertex_pipes']='لم يُحوَّل {id} إلى نقطة انعطاف: فأنبوباه يختلفان في القطر أو الخشونة، ولا يمكن لأنبوب واحد أن يحمل الاثنين.';
$ec_lang['lpn_morph_vertex_own']='لم يُحوَّل {id} إلى نقطة انعطاف: فله منسوبه أو وسمه أو وصفه أو بيانات أخرى خاصة به، ونقطة الانعطاف لا بيانات لها. امسح تلك البيانات أولاً.';
$ec_lang['lpn_morph_vertex_clear_both']='هل تمسح المنسوب {elev} والطلبات {demands} عند {id}؟';
$ec_lang['lpn_morph_vertex_clear_elev']='هل تمسح المنسوب {elev} عند {id}؟';
$ec_lang['lpn_morph_vertex_clear_demand']='هل تمسح الطلبات {demands} عند {id}؟';
$ec_lang['lpn_morph_vertex_clear_quality']='هل تمسح الجودة الابتدائية {quality} عند {id}؟';
$ec_lang['lpn_morph_vertex_clear_also']='وتُمسح أيضاً الجودة الابتدائية {quality}.';
$ec_lang['lpn_morph_vertex_done']='حُوِّل {n} إلى نقاط انعطاف. وعند كل منها صار الأنبوبان أنبوباً واحداً، يحتفظ بمعرّف أولهما وقيمه.';
$ec_lang['lpn_calc_hint']='حين يكون «إعادة الحساب تلقائياً» مفعَّلاً، لا حاجة إلى هذا الأمر.';
$ec_lang['lpn_calc_hint_mute']='عدم إظهار هذا مرة أخرى';
$ec_lang['lpn_replace_selected_only']='العناصر المحددة فقط';
$ec_lang['lpn_dxf_note_headloss']='معادلة فقدان الضغط: {formula} ({code}). والخشونة ROUGHNESS هي معامل الخشونة في تلك المعادلة.';
$ec_lang['lpn_dxf_note_demand_multiplier']='مضاعف الطلب: {n}.';
$ec_lang['lpn_dxf_sections_header']='أقسام EPANET لهذه الشبكة: الأنماط والضوابط والقواعد والأزمنة والخيارات وإعدادات أخرى لا تستطيع الكتل حملها. يقرأ EPANET++ هذا النص عند استيراد ملف DXF. يمكنك نقل هذا النص أو تجميد طبقته؛ أبقِه على الطبقة {layer}.';
$ec_lang['lpn_dxf_curve_points']='نقاط منحنى علو المضخة (التدفق، العلو)';
$ec_lang['lpn_file_import_msx']='ملف EPANET-MSX…';
$ec_lang['lpn_file_import_msx_tip']='أرفق ملف EPANET-MSX (.msx) بهذا المشروع، أو اعرض الملف المرفق فعلاً. يُحفظ مع المشروع، ويُكتب كما هو دون تغيير، ويُشغَّل في محاكاة ممتدة الفترة بالحلّال المختار في الإعدادات.';
$ec_lang['lpn_file_export_item_msx']='ملف EPANET-MSX…';
$ec_lang['lpn_file_export_msx_tip']='تنزيل ملف EPANET-MSX المرفق تماماً كما استُورد.';
$ec_lang['lpn_msx_report_heading']='المرفق {file}';
$ec_lang['lpn_msx_report_kept']='يُحفظ ملف EPANET-MSX هذا مع المشروع ويُكتب كما هو دون تغيير عند تصدير ملف EPANET-MSX. وضُبطت جودة المياه على متعدد الأنواع (EPANET-MSX) تحت الإعدادات، الحساب، الجودة، لذا تشغّل المحاكاة الممتدة الفترة كل نوع في الملف.';
$ec_lang['lpn_msx_report_species']='الأنواع في الملف: {list}.';
$ec_lang['lpn_msx_report_no_species']='لا أنواع مدرجة في الملف.';
$ec_lang['lpn_msx_too_big']='الملف {file} أكبر من أن يُحفظ في تخزين المتصفح، لذا لم يُرفق.';
$ec_lang['lpn_msx_report_missing']='معرّفات في الملف ليست في هذه الشبكة: {ids}.';
$ec_lang['lpn_msx_not_msx']='لا يبدو {file} ملف EPANET-MSX: فليس فيه قسم [SPECIES].';
$ec_lang['lpn_msx_attached_heading']='ملف EPANET-MSX المرفق: {file}';
$ec_lang['lpn_msx_removed']='أُزيل {file} من هذا المشروع.';
$ec_lang['lpn_quality_msx']='متعدد الأنواع (EPANET-MSX)';
$ec_lang['lpn_quality_msx_species']='النوع';
$ec_lang['lpn_quality_msx_species_tip']='نوع EPANET-MSX الذي تعرضه ألوان الخريطة ولوحة الجداول ولوحة الرسم البياني. يُحسب كل نوع في الملف في التشغيل نفسه، فلا يحتاج تغيير هذا إلى تشغيل جديد. القيم بالوحدات التي يعلنها ملف EPANET-MSX: كتلة لكل لتر للنوع السائب، وكتلة لكل وحدة مساحة للنوع الجداري.';
$ec_lang['lpn_quality_msx_none']='لا ملف EPANET-MSX مرفقاً بهذا المشروع. أرفق واحداً عبر ملف، استيراد، الشبكة، ملف EPANET-MSX.';
$ec_lang['lpn_result_msx_tip']='قيمة هذا النوع في EPANET-MSX، يحسبها الحلّال المختار، بالوحدات التي يعلنها ملف EPANET-MSX. وهي للرابط المتوسط على امتداده.';
$ec_lang['lpn_inpup_ask_title']='استيراد {file}';
$ec_lang['lpn_inpup_lead']='اختر أين تستورد ملف EPANET هذا: في مشروع جديد، أو في هذا المشروع.\n\nعند الاستيراد تُطابَق العناصر بالمعرّف. تتغير القيم في العناصر المتطابقة، وتُضاف العناصر الموجودة في الملف وحده، وتبقى العناصر الموجودة في هذا المشروع وحده دون تغيير.';
$ec_lang['lpn_inpup_how']='في هذا المشروع تُطابَق العناصر بالمعرّف. تتغير القيم في العناصر المتطابقة، وتُضاف العناصر الموجودة في الملف وحده، وتبقى العناصر الموجودة في هذا المشروع وحده دون تغيير.';
$ec_lang['lpn_inpup_base_note']='اختيار الأساس لا يمسح أي تجاوزات في السيناريوهات.';
$ec_lang['lpn_inpup_btn_new']='مشروع جديد';
$ec_lang['lpn_inpup_btn_project']='هذا المشروع، {project}';
$ec_lang['lpn_inpup_btn_scenario']='{scenario}، المفتوح الآن';
$ec_lang['lpn_inpup_btn_newscn']='سيناريو جديد، فرع من {parent}';
$ec_lang['lpn_inpup_newscn_name']='الاسم، إن اخترت سيناريو جديداً';
$ec_lang['lpn_inpup_new_scn']='أُنشئ السيناريو {scenario}، فرعاً من {parent}، وفُتح.';
$ec_lang['lpn_inpup_btn_newscn_basic']='سيناريو جديد';
$ec_lang['lpn_inpup_new_scn_basic']='أُنشئ السيناريو {scenario} وفُتح.';
$ec_lang['lpn_inpup_new_none']='لم يُنشأ أي سيناريو.';
$ec_lang['lpn_survey_where_title']='استيراد النقاط المساحية';
$ec_lang['lpn_survey_where_lead']='تصبح كل نقطة عقدة. اختر أين توضع العقد.';
$ec_lang['lpn_survey_where_note']='في سيناريو، تكون العقد غير فعّالة في الأساس وفعّالة هناك وحده. واختيار الأساس يضيفها إلى الأساس، فيرثها كل سيناريو.';
$ec_lang['lpn_inpup_title']='التحديث من ملف EPANET';
$ec_lang['lpn_gjup_lead']='اختر أين تستورد ملف GeoJSON هذا: في مشروع جديد، أو في هذا المشروع.\n\nعند الاستيراد تُطابَق العناصر بالمعرّف. تتغير القيم في العناصر المتطابقة، وتُضاف العناصر الموجودة في الملف وحده، وتبقى العناصر الموجودة في هذا المشروع وحده دون تغيير.';
$ec_lang['lpn_gjup_title']='التحديث من ملف GeoJSON';
$ec_lang['lpn_gjup_h_notes']='ملاحظات الاستيراد';
$ec_lang['lpn_inpup_heading']='استُورد {file} إلى {scenario} من {project}';
$ec_lang['lpn_inpup_counts']='القيم المتغيرة ({n})، في عناصر ({m}). العناصر المضافة ({a}). العناصر المُبقاة التي لا يحويها الملف ({k}).';
$ec_lang['lpn_inpup_undo']='يعكس التراجع كل ذلك بخطوة واحدة.';
$ec_lang['lpn_inpup_nothing']='كل قيمة في الملف تطابق عنصراً هنا هي نفسها أصلاً في {scenario}.';
$ec_lang['lpn_inpup_status']='استُورد {file} إلى {scenario} من {project}. القيم المتغيرة ({n}). العناصر المضافة ({a}).';
$ec_lang['lpn_inpup_h_changed']='القيم المتغيرة';
$ec_lang['lpn_inpup_row']='{id}، {property}: {old} إلى {new}';
$ec_lang['lpn_inpup_more']='{n} أخرى';
$ec_lang['lpn_inpup_blank']='فارغ';
$ec_lang['lpn_inpup_h_added']='العناصر المضافة';
$ec_lang['lpn_inpup_h_kept']='المُبقاة، غير الموجودة في الملف';
$ec_lang['lpn_inpup_h_na']='غير المطبَّق';
$ec_lang['lpn_inpup_na_general']='يحوي الملف أيضاً {items}. ولم تُطبَّق.';
$ec_lang['lpn_inpup_na_type']='يذكر الملف نوعاً مختلفاً لهذه العناصر، لذا لم تتغير أي من قيمها: {ids}';
$ec_lang['lpn_inpup_na_owned']='يذكر نوع الأنبوب بعض قيم هذه الأنابيب، لذا لم تتغير تلك القيم: {ids}';
$ec_lang['lpn_inpup_na_roughness']='لم تُطبَّق الخشونة، لأن هذا المشروع يستخدم معادلة دارسي-ويسباخ ولا تُقارَن الخشونة في هذه الحالة.';
$ec_lang['lpn_inpup_na_geo']='لم تُضف العناصر الموجودة في الملف وحده ({n})، لأن الملف وهذا المشروع يستخدمان نظامي إحداثيات مختلفين.';
$ec_lang['lpn_inpup_na_refs']='تشير هذه العناصر المضافة إلى نمط أو منحنى ليس في هذا المشروع، لذا تُرك المرجع: {ids}';
$ec_lang['lpn_inpup_na_msx']='لم يُقرأ ملف .msx المختار مع هذا الملف. لإرفاقه بهذا المشروع، اخترْه وحده.';
$ec_lang['lpn_inpup_refused_heading']='لم يتغير شيء في {project}.';
$ec_lang['lpn_inpup_refused_lead']='تختلف وحدات الملف عن وحدات هذا المشروع، ولا تحوّل هذه الصفحة الأرقام في الملف. استورد الملف مشروعاً جديداً، أو افتح مشروعاً يستخدم الوحدات نفسها.';
$ec_lang['lpn_inpup_unit_row']='{family}: يستخدم الملف {file} ويستخدم هذا المشروع {project}.';
$ec_lang['lpn_inpup_method_row']='معادلة فقدان الضغط: يستخدم الملف {file} ويستخدم هذا المشروع {project}.';
$ec_lang['lpn_inpup_refused_lead_formula']='تختلف معادلة فقدان الضغط في الملف عن معادلة هذا المشروع، ولا تحوّل هذه الصفحة قيم الخشونة. استورد الملف مشروعاً جديداً، أو افتح مشروعاً يستخدم المعادلة نفسها.';
$ec_lang['lpn_inpup_refused_lead_both']='تختلف وحدات الملف ومعادلة فقدان الضغط فيه عن وحدات هذا المشروع ومعادلته، ولا تحوّل هذه الصفحة الأرقام في الملف. استورد الملف مشروعاً جديداً، أو افتح مشروعاً يستخدم الوحدات والمعادلة نفسيهما.';
$ec_lang['lpn_inpup_failed']='توقف التحديث قبل أن يكتمل، لذا لم يتغير شيء في {project}. استورد الملف مشروعاً جديداً لفتحه. السبب: {reason}';
$ec_lang['lpn_inpup_i_positions']='مواضع العناصر الموجودة';
$ec_lang['lpn_inpup_i_connections']='التوصيلات';
$ec_lang['lpn_inpup_i_descriptions']='الأوصاف';
$ec_lang['lpn_inpup_i_patterns']='الأنماط';
$ec_lang['lpn_inpup_i_curves']='المنحنيات';
$ec_lang['lpn_inpup_i_controls']='الضوابط';
$ec_lang['lpn_inpup_i_rules']='القواعد';
$ec_lang['lpn_inpup_i_options']='الخيارات';
$ec_lang['lpn_roughness_method_note']='⚠ أنابيب خشونتها خارج النطاق المعتاد لـ {method}: {n}. القيم لم تتغير وربما أُدخلت لطريقة احتكاك أخرى.';
$ec_lang['lpn_field_cv_tip']='ينقل هذا الأنبوب الماء من عقدة بدايته إلى عقدة نهايته فقط، كما يفعل صمام عدم الرجوع. فإن انعكس التدفق أُغلق الأنبوب إلى أن يستطيع الجريان إلى الأمام من جديد. ويسمّي EPANET هذه الحالة CV.';
$ec_lang['lpn_theme_hc']='تباين عالٍ';
$ec_lang['lpn_theme_amber']='كهرماني';
$ec_lang['lpn_theme_green']='أخضر';
$ec_lang['lpn_theme_platinum']='بلاتيني';
$ec_lang['lpn_theme_rounded']='مستدير';
$ec_lang['lpn_theme_desktop']='سطح المكتب';
$ec_lang['lpn_theme_newspaper']='جريدة';
$ec_lang['lpn_theme_arcade']='أركيد';
$ec_lang['lpn_theme_space']='فضاء';
$ec_lang['lpn_theme_prairie']='سهل عشبي';
$ec_lang['lpn_ovl_clear_same']='مسح التجاوزات المساوية للموروث';
$ec_lang['lpn_ovl_clear_same_ask']='هل تمسح تجاوزات {name} المساوية للقيمة الموروثة ({n} في المجموع)؟ تبقى كل قيمة كما هي وتصبح موروثة من جديد. ويعكس التراجع ذلك.';
$ec_lang['lpn_settings_held_item']='{setting}: {restores}';
$ec_lang['lpn_ovm_restores']='المسح يعيد {value}، {source}.';
$ec_lang['lpn_settings_held_from']='القيمة في {parent}';
$ec_lang['lpn_settings_held_default']='الافتراضي';
$ec_lang['lpn_settings_held_none']='بلا نص';
$ec_lang['lpn_dem_scenario']='المناسيب المكتوبة هنا تجاوزات في السيناريو {scenario}.';
$ec_lang['lpn_dem_base']='المناسيب المكتوبة هنا تدخل في الأساس، فيرثها كل سيناريو لم يتجاوز منسوباً.';
$ec_lang['lpn_settings_grp_size']='الحجم';
$ec_lang['lpn_settings_grp_angle']='الزاوية';
$ec_lang['lpn_settings_grp_zoom']='التكبير';
$ec_lang['lpn_settings_grp_positions']='المواضع';
$ec_lang['lpn_settings_grp_thematic']='موضوعي';
$ec_lang['lpn_time_run_unbalanced']='خطوات زمنية غير متوازنة ({n}).';
$ec_lang['lpn_time_run_warnings']='تحذيرات ({n}).';
$ec_lang['lpn_time_run_see_report']='راجع {report}.';
$ec_lang['lpn_scncmp_progress']='حل السيناريو {done} من {total}…';
$ec_lang['lpn_scncmp_stopped']='توقف بعد {done} من {total} سيناريو. النتائج أدناه هي ما اكتمل فعلاً.';
$ec_lang['lpn_scnres_title']='النتائج حسب العنصر';
$ec_lang['lpn_scnres_col']='{quantity} ({unit})، {scenario}';
$ec_lang['lpn_scnres_none']='علّم نتيجة واحدة على الأقل لعرضها.';
$ec_lang['lpn_scnres_empty']='ليس في هذا المشروع شيء من هذه العناصر.';
$ec_lang['lpn_scnres_time_note']='يُقرأ السيناريو الذي له مدة تشغيل كلية عند الخطوة الزمنية الظاهرة، {time}، أو عند آخر خطوة زمنية له إن انتهى تشغيله أبكر. ويبيّن كل عنوان الوقت المقروء.';
$ec_lang['lpn_scnres_at_time']='({time})';
$ec_lang['lpn_scnres_steady']='(حالة ساكنة)';
$ec_lang['lpn_scnres_not_converged']='(لم يتقارب)';
$ec_lang['lpn_scnres_not_converged_note']='يعرض العمود المعلَّم بـ {mark} آخر النتائج التي بلغها الحلّال قبل أن يتوقف دون أن يتقارب.';
$ec_lang['lpn_scnres_failed']='تعذّر حل {scenario}، لذا أعمدته فارغة. {why}';
$ec_lang['lpn_scnres_flow_tip']='إشارة التدفق هي إشارة الاتجاه الداخلية للحلّال. ولا فائدة منها خارج الحلّال إلا لتبيّن هنا هل تغيّر اتجاه تدفق بين السيناريوهات.';
$ec_lang['lpn_scnres_stale']='إعادة الحساب متوقفة، لذا فنتائج الخريطة ولوحة الجداول من حل سابق. وأعمدة {scenario} هنا محلولة من المدخلات الحالية وقد تختلف عنها.';
$ec_lang['lpn_report_copy_html']='نسخ HTML';
$ec_lang['lpn_demand_cats']='فئات الطلب';
$ec_lang['lpn_demand_total_tip']='مجموع الطلبات الأساسية لكل فئات الطلب عند هذا الملتقى. لتغيير فئة، افتح مربع فئات الطلب.';
$ec_lang['lpn_when']='خطوة التقرير المختبَرة';
$ec_lang['lpn_when_now']='خطوة التقرير الظاهرة';
$ec_lang['lpn_when_hour']='خطوة تقرير مختارة';
$ec_lang['lpn_when_minp']='خطوة التقرير ذات أدنى ضغط';
$ec_lang['lpn_when_all']='كل خطوة تقرير، الحالة الأسوأ';
$ec_lang['lpn_when_step']='خطوة التقرير';
$ec_lang['lpn_when_run']='التشغيل كله';
$ec_lang['lpn_dur_option']='حريق لمدة محددة';
$ec_lang['lpn_dur_start']='يبدأ الحريق عند';
$ec_lang['lpn_dur_junction']='ملتقى الحريق';
$ec_lang['lpn_dur_junction_none']='لم يُحدَّد أي ملتقى. حدد ملتقى واحداً على الخريطة.';
$ec_lang['lpn_dur_junction_many']='حُدِّد عدة ملتقيات. حدد ملتقى واحداً على الخريطة.';
$ec_lang['lpn_dur_length']='مدة الحريق';
$ec_lang['lpn_dur_length_tip']='ساعات ودقائق، مثل 2:00. تدفق الحريق هو تدفق الحريق المطلوب، ويُسحب عند الملتقى الوحيد المحدد على الخريطة من وقت البدء لهذه المدة. وتُشغَّل المحاكاة الممتدة الفترة كلها على نسخة من الشبكة وتُقارن بالتشغيل نفسه دون الحريق. ويجب أن يكون البدء والمدة من المضاعفات الصحيحة لخطوة الزمن للنمط. ويُعدّ النظام قد تعافى حين، عند آخر خطوة تقرير، لا يبعد أي ملتقى بأكثر من نحو 0.14 psi (1 kPa) ولا أي صهريج بأكثر من نحو 0.3 ft (0.1 m) عن التشغيل دون الحريق.';
$ec_lang['lpn_dur_no_junction']='حدد ملتقى واحداً للحريق.';
$ec_lang['lpn_dur_bad_time']='يجب أن يكون البدء والمدة من المضاعفات الصحيحة لخطوة الزمن للنمط، {step}، ويجب أن يبدأ الحريق داخل التشغيل.';
$ec_lang['lpn_dur_head']='تدفق حريق قدره {flow} عند الملتقى {id}، من {start} إلى {end}.';
$ec_lang['lpn_dur_holds']='✓ يحافظ الملتقى {id} على {pressure} على الأقل أثناء الحريق، فوق الضغط المتبقي {residual}، عند {time}.';
$ec_lang['lpn_dur_shortfall']='⚠ لا يُسلَّم إلا {delivered} من تدفق الحريق {flow} عند الملتقى {id}، عند {time}، لذا فالضغط المتبقي ليس اختباراً لذلك الحريق.';
$ec_lang['lpn_dur_fails']='⚠ ينخفض الملتقى {id} إلى {pressure} أثناء الحريق، دون الضغط المتبقي {residual}، عند {time}.';
$ec_lang['lpn_dur_lowest']='أدنى ضغط في أي مكان هو {pressure}، عند الملتقى {id}، عند {time}.';
$ec_lang['lpn_dur_no_empty']='✓ لا يفرغ أي صهريج.';
$ec_lang['lpn_dur_empties']='⚠ يفرغ الصهريج {id} عند {time}. ولا تُقرأ الضغوط من تلك الخطوة فصاعداً.';
$ec_lang['lpn_dur_recovers']='✓ يتعافى النظام بعد الحريق: عند {time}، وهي آخر خطوة تقرير، لا يختلف أي ملتقى عن التشغيل دون الحريق بأكثر من {pressure} ولا أي صهريج بأكثر من {level}.';
$ec_lang['lpn_dur_not_back_tank']='⚠ عند {time}، وهي آخر خطوة تقرير، لم يعد الصهريج {id} إلى منسوبه دون الحريق. الفرق {level}، مقابل سماحية {tolerance}.';
$ec_lang['lpn_dur_not_back_junction']='⚠ عند {time}، وهي آخر خطوة تقرير، لم يعد الملتقى {id} إلى ضغطه دون الحريق. الفرق {pressure}، مقابل سماحية {tolerance}.';
$ec_lang['lpn_dur_recovery_to_end']='يستمر الحريق حتى نهاية التشغيل، لذا لا يُقيَّم التعافي بعده.';
$ec_lang['lpn_dur_recovery_cut']='توقف التشغيل قبل نهايته، لذا لا يُقيَّم التعافي بعد الحريق.';
$ec_lang['lpn_dur_col_pressure']='الضغط عند ملتقى الحريق';
$ec_lang['lpn_dur_col_nofire']='الضغط دون الحريق';
$ec_lang['lpn_dur_col_low']='أدنى منسوب بُلغ';
$ec_lang['lpn_col_level']='المنسوب';
$ec_lang['lpn_dur_col_margin']='فوق أدنى عمق للماء';
$ec_lang['lpn_dur_col_drop']='الانخفاض عن البداية';
$ec_lang['lpn_dur_col_end']='المنسوب في النهاية';
$ec_lang['lpn_dur_col_end_nofire']='المنسوب في النهاية دون الحريق';
$ec_lang['lpn_crit_col_hours']='ساعات دون الحد الأدنى';
$ec_lang['lpn_crit_col_stopped']='توقف التشغيل عند';
$ec_lang['lpn_crit_col_empty']='يفرغ الصهريج';
$ec_lang['lpn_ds_run_note']='يُحكم عليه على امتداد التشغيل كله، عند كل خطوة تقرير.';
$ec_lang['lpn_ds_limit_at']='خطوة التقرير المقيِّدة: {time}.';
$ec_lang['lpn_ds_empties_at']='⚠ عند معامل تحجيم للطلب {m}، يفرغ صهريج عند {time}.';
$ec_lang['lpn_ds_lowest_at_time']='عند معامل تحجيم للطلب {m}، أدنى ضغط هو {pressure}، عند الملتقى {id}، عند {time}.';
$ec_lang['lpn_crit_run_note']='جرى تشغيل كل انقطاع على امتداد المحاكاة كلها ({n} خطوة تقرير).';
$ec_lang['lpn_ff_working_steps']='جارٍ العمل: خطوة التقرير {step} من {steps}، الملتقى {done} من {total}.';
$ec_lang['lpn_ff_col_hour']='خطوة أدنى تدفق';
$ec_lang['lpn_ds_col_hour']='خطوة أدنى ضغط';
$ec_lang['lpn_ff_no_steps']='يفرغ صهريج عند {time}، قبل أن يمكن اختبار أول خطوة تقرير، لذا لم تُختبر أي خطوة.';
$ec_lang['lpn_ff_tank_empties']='يفرغ صهريج عند {time}؛ ولم تُختبر الخطوات من ذلك الوقت فصاعداً.';
$ec_lang['lpn_crit_col_lowest_tip']='يُقرأ قبل أن يفرغ صهريج فقط. وبعد تلك الخطوة تبلغ الملتقيات المتروكة بلا مصدر عن ضغوط لا معنى لها؛ ويبيّن عمود يفرغ الصهريج الخطوة.';
$ec_lang['lpn_crit_empty_note']='تُقرأ أدنى الضغوط قبل أن يفرغ صهريج. وتشمل الملتقيات دون الحد الأدنى تلك المتروكة بلا مصدر من تلك الخطوة فصاعداً.';
$ec_lang['lpn_ff_at_step']='اختُبر عند خطوة التقرير {time}.';
$ec_lang['lpn_ff_at_minp']='اختُبر عند {time}، وهي خطوة التقرير ذات أدنى ضغط بين الملتقيات المختبَرة.';
$ec_lang['lpn_ff_at_all']='الأسوأ من بين {n} خطوة تقرير. يعرض كل صف الخطوة ذات أدنى تدفق متاح لذلك الملتقى.';
$ec_lang['lpn_ff_col_more']='عدد الأخرى';
$ec_lang['lpn_crit_col_unserved_peak']='أكبر طلب غير مخدوم';
$ec_lang['lpn_file_import_dxfnet']='ملف DXF…';
$ec_lang['lpn_file_import_dxfnet_tip']='أنشئ مشروعاً جديداً من ملف DXF صدّرته هذه الصفحة. تُقرأ الكتل والخطوط المتعددة القطع على الطبقات التي تبدأ بـ C-WATR-MODL- مع سماتها. وما عدا ذلك في الرسم يُدرج ولا يُقرأ.';
$ec_lang['lpn_dxfnet_note_layer_foreign']='هذه الطبقات لا تبدأ بـ {prefix}، لذا لم يُقرأ شيء عليها.';
$ec_lang['lpn_dxfnet_note_layer_unknown']='تبدأ أسماء هذه الطبقات بـ {prefix} لكن لا يتبعها رمز عنصر تكتبه هذه الصفحة (NODE أو LINK أو RESV أو TANK أو PUMP أو VALV أو CUST) ثم بديل، لذا لم يُقرأ شيء عليها.';
$ec_lang['lpn_dxfnet_note_alternative']='تنتمي هذه الطبقات إلى بديل غير {alt}، وهو الذي قُرئ، لذا لم يُقرأ شيء عليها.';
$ec_lang['lpn_dxfnet_note_alt_read']='لا يوجد في الرسم بديل BASE. وقُرئ البديل {alt}.';
$ec_lang['lpn_dxfnet_note_curve_differs']='تذكر هذه المضخات معرّف منحنى تستخدمه مضخة أخرى بنقاط مختلفة. وأُبقي المنحنى الأول.';
$ec_lang['lpn_dxfnet_note_shapes']='تحوي هذه الطبقات أشكالاً، ولا يقرؤها هذا الاستيراد. استخدم لها استيراد، الأشكال، ملف DXF.';
$ec_lang['lpn_dxfnet_note_entity_unread']='هذه الكيانات ليست من نوع يقرؤه هذا الاستيراد على طبقتها، ولم تُستورد.';
$ec_lang['lpn_dxfnet_note_paper_space']='لم تُقرأ الكيانات في فضاء الورقة: {n}.';
$ec_lang['lpn_dxfnet_note_tag_unknown']='وسوم السمات هذه ليست مما تكتبه هذه الصفحة لكتلتها، ولم تُستورد قيمها.';
$ec_lang['lpn_dxfnet_note_block_unknown']='هذه الكتل ليست الكتلة التي تكتبها هذه الصفحة لطبقتها، ولم تُستورد.';
$ec_lang['lpn_dxfnet_note_bad_id']='لهذه العناصر معرّف فارغ أو أطول من 31 حرفاً أو يحوي مسافة أو فاصلة منقوطة أو علامة اقتباس، ولم تُستورد.';
$ec_lang['lpn_dxfnet_note_dup_id']='تذكر هذه المعرّفات أكثر من عنصر من النوع نفسه. ولم يُستورد إلا الأول.';
$ec_lang['lpn_dxfnet_note_no_position']='ليس لهذه الكتل موضع صالح للاستخدام، ولم تُستورد.';
$ec_lang['lpn_dxfnet_note_link_no_block']='ليس لهذه الخطوط المتعددة القطع كتلة عند منتصفها تذكر معرّف الرابط وخصائصها، ولم تُستورد.';
$ec_lang['lpn_dxfnet_note_block_no_line']='ليس لكتل الروابط هذه خط متعدد القطع يمر بمنتصفها، ولم تُستورد.';
$ec_lang['lpn_dxfnet_note_line_no_block']='تنتهي خطوط الخدمة هذه حيث لا توجد كتلة مشترك، ولم تُستورد.';
$ec_lang['lpn_dxfnet_note_end_ambiguous']='لهذه الروابط طرف تقع عنده عقدتان في النقطة نفسها، فلا يمكن تحديد العقدة التي ينتهي عنده الرابط، ولم تُستورد.';
$ec_lang['lpn_dxfnet_note_end_no_node']='لهذه الروابط طرف لا توجد عنده عقدة، ولم تُستورد.';
$ec_lang['lpn_dxfnet_note_end_loop']='تبدأ هذه الروابط وتنتهي عند العقدة نفسها، ولم تُستورد.';
$ec_lang['lpn_dxfnet_note_pump_no_curve']='لا تذكر هذه المضخات منحنى علو، لذا لن يعطي احسب النتائج الأصلية إلى أن يُعطى كل منها منحنى.';
$ec_lang['lpn_dxfnet_note_crs_unknown']='يذكر ملف readme نظام إحداثيات لا تعرفه هذه الصفحة، لذا فُتح الرسم شبكةً، دون موضع على خريطة.';
$ec_lang['lpn_dxfnet_note_method']='معادلة فقدان الضغط غير موجودة في الملف، لذا افتُرضت معادلة هازن-ويليامز. وقُرئت قيم الخشونة على أنها C في هازن-ويليامز.';
$ec_lang['lpn_dxfnet_note_geo_export']='صُدِّر هذا الرسم من مشروع بخطوط العرض والطول. ويُفتح في {crs}، بالأمتار، في الموضع نفسه على الخريطة.';
$ec_lang['lpn_dxfnet_note_sections_read']='قُرئت أقسام EPANET المضمَّنة في الرسم: {sections}.';
$ec_lang['lpn_dxfnet_note_sections_unread']='تعذّرت قراءة أقسام EPANET المضمَّنة في الرسم على أنها ملف EPANET، لذا لم يُستورد منها شيء.';
$ec_lang['lpn_dxfnet_count_nodes']='{n} من الملتقيات والخزانات والصهاريج.';
$ec_lang['lpn_dxfnet_count_links']='{n} من الأنابيب والمضخات والصمامات.';
$ec_lang['lpn_dxfnet_count_customers']='{n} من المشتركين.';
$ec_lang['lpn_dxfnet_held_custom']='الخصائص المخصصة';
$ec_lang['lpn_dxfnet_held_text']='عناصر النص على الخريطة ومواضع التسميات المضبوطة يدوياً';
$ec_lang['lpn_dxfnet_note_unit_unknown']='يذكر الرسم هذه الوحدات، ولا تعرفها هذه الصفحة. وأُبقيت الوحدات المستخدمة بدلاً منها.';
$ec_lang['lpn_dxfnet_note_coord_unit']='يذكر الرسم إحداثياته بوحدة {coord} وأطواله بوحدة {length}. وقُرئت الإحداثيات بوحدة {length}.';
$ec_lang['lpn_dxfnet_note_customer_loose']='لا تبدأ خطوط الخدمة لهؤلاء المشتركين على أنبوب أو عند عقدة. ووُضع المشتركون دون توصيل.';
$ec_lang['lpn_dxfnet_note_not_held']='لا يحوي ملف DXF هذه، لذا لم يُستورد منها شيء:';
$ec_lang['lpn_dxfnet_none']='لم يُستورد شيء من {file}. ليس فيه كتل على طبقات تبدأ بـ {prefix} تستطيع هذه الصفحة قراءتها.';
$ec_lang['lpn_dxfnet_report_lead']='ما لم يُقرأ، وكل تغيير جرى أثناء الاستيراد، مدرج أدناه مع الطبقة أو الكتلة أو المعرّف المعني:';
$ec_lang['lpn_shapes_every_scenario']='تظهر الأشكال في كل سيناريو.';
$ec_lang['lpn_shapes_this_scenario']='تظهر الأشكال في {scenario} وحده.';
$ec_lang['lpn_library_import_every_scenario']='يمكن لكل سيناريو استخدامها.';
$ec_lang['lpn_menu_back']='رجوع';
$ec_lang['lpn_diag_valve_conflict']='هذه الصمامات التحكمية موصولة ببعضها على نحو لا يسمح به EPANET، مثل صمامين مخفّضين للضغط على التوالي. أدخل أنبوباً قصيراً بينها:';
$ec_lang['lpn_diag_gpv_curve_order']='لا يمكن قراءة منحنيات فقدان الضغط لهذه الصمامات عامة الغرض: يجب أن يكون كل تدفق أكبر من الذي قبله، وأن يكون لمنحنى النقطة الواحدة تدفق فوق الصفر:';
$ec_lang['lpn_gpv_one_point_note']='⚠ لمنحنى فقدان الضغط في هذه الصمامات عامة الغرض نقطة واحدة فقط، لذا اعتُبر فقدان الضغط فيها متناسباً مع التدفق، عبر تلك النقطة: {ids}';
$ec_lang['lpn_gis_title']='طبقات خلفية من خادم GIS';
$ec_lang['lpn_gis_unlocatable']='تحتاج طبقات الخلفية إلى مشروع موضوع على الأرض.';
$ec_lang['lpn_gis_kind']='نوع الخادم';
$ec_lang['lpn_gis_kind_xyz']='عنوان URL للبلاطات';
$ec_lang['lpn_gis_kind_wms']='WMS';
$ec_lang['lpn_gis_kind_arcgis']='ArcGIS REST (MapServer)';
$ec_lang['lpn_gis_url']='عنوان الخادم';
$ec_lang['lpn_gis_wms_layers']='أسماء طبقات WMS (مفصولة بفواصل)';
$ec_lang['lpn_gis_add']='إضافة طبقة';
$ec_lang['lpn_gis_menu']='إضافة طبقة…';
$ec_lang['lpn_gis_draw']='إظهار';
$ec_lang['lpn_gis_opacity']='العتامة';
$ec_lang['lpn_gis_note']='تؤدي إضافة طبقة إلى إرسال المنطقة المعروضة على الشاشة وعنوان IP الخاص بك إلى الخادم الذي تسميه. وفتح مشروع يحوي طبقة يرسلهما مرة أخرى.';
$ec_lang['lpn_gis_err_address']='يجب أن يبدأ عنوان الخادم بـ https://.';
$ec_lang['lpn_gis_err_template']='يجب أن يحوي عنوان URL للبلاطات {z} و{x} و{y}.';
$ec_lang['lpn_gis_err_layers']='أدخل اسم طبقة WMS واحدة على الأقل.';
$ec_lang['lpn_gis_err_mapserver']='يجب أن ينتهي عنوان ArcGIS بـ /MapServer.';
$ec_lang['lpn_gis_unreachable']='لا يمكن الوصول إليه';
$ec_lang['lpn_gis_failed']='لم يُرجع {host} صورة خريطة. ولا تُرسم طبقته.';
$ec_lang['lpn_screenshot_no_gis']='تعذّر تضمين طبقة خلفية من خادم GIS.';
$ec_lang['lpn_export_holds_scenario']='يحوي السيناريو {scenario} وحده.';
$ec_lang['lpn_export_holds_base']='يحوي السيناريو الأساس وحده.';
$ec_lang['lpn_geojson_results_other']='لا نتائج مضمَّنة، لأن النتائج المعروضة على الشاشة تخص السيناريو {scenario}.';
$ec_lang['lpn_survey_added_scenario']='أُضيفت العقد إلى {scenario}. وهي غير فعّالة في الأساس.';
$ec_lang['lpn_pane_pasted_scenario']='هذه القيم تجاوزات في السيناريو {scenario}.';
$ec_lang['lpn_pane_pasted_overrides']='تجاوزات جديدة ({n}).';
$ec_lang['lpn_run_of_scenario']='نتائج السيناريو {scenario}.';
$ec_lang['lpn_calib_scenario']='مقارنة بنتائج السيناريو {scenario}.';
$ec_lang['lpn_export_leaves_alternatives']='البدائل المخزَّنة في هذا المشروع ليست في الملف.';
$ec_lang['lpn_export_confirm_title']='تصدير {format}';
$ec_lang['lpn_noscn_lead']='في هذا المشروع {n} سيناريو، لكن {format} لا يحوي سيناريوهات ولا بدائل.';
$ec_lang['lpn_noscn_fmt_inp']='ملف EPANET';
$ec_lang['lpn_noscn_fmt_geojson']='ملف GeoJSON';
$ec_lang['lpn_noscn_fmt_dxf']='ملف DXF';
$ec_lang['lpn_export_goes_scenario']='جارٍ تصدير السيناريو "{scenario}" باسم ملف فريد.';
$ec_lang['lpn_export_goes_base']='جارٍ تصدير السيناريو الأساس.';
$ec_lang['lpn_export_receipt_heading']='صُدِّر {file} من {scenario} في {project}.';
$ec_lang['lpn_export_receipt_note']='هذا تصدير لا حفظ: هذا المشروع غير موصول بالملف.';
$ec_lang['lpn_dxf_exported_geo_tail']='إحداثياته في {crs}، بالأمتار، لا بخطوط العرض والطول.';
$ec_lang['lpn_field_auto_length']='الطول التلقائي';
$ec_lang['lpn_edit_pipetypes']='تحرير الأنواع…';
$ec_lang['lpn_edit_fittings']='تحرير التجهيزات…';
$ec_lang['lpn_edit_curves']='تحرير المنحنيات…';
$ec_lang['lpn_field_tank_level_short']='العمق الابتدائي';
$ec_lang['lpn_field_tank_minlevel_short']='أدنى عمق';
$ec_lang['lpn_field_tank_maxlevel_short']='أقصى عمق';
$ec_lang['lpn_field_active_short']='فعّال';
$ec_lang['lpn_field_cv_short']='صمام عدم رجوع';
$ec_lang['lpn_field_km_short_tip']='معامل الفقد الموضعي (المحلي)، k: العلو المفقود في التجهيزات والانعطافات على امتداد الأنبوب، كمضاعف لعلو السرعة.';
$ec_lang['lpn_field_km_fittings_tip']='معامل الفقد الموضعي (المحلي)، k: مجموع معاملات قائمة التجهيزات المختارة أعلاه. اختر "لم تُختر قائمة تجهيزات" لكتابة قيمة.';
$ec_lang['lpn_field_valve_km_short_tip']='معامل الفقد الموضعي (المحلي)، k: الفقد خلال جسم الصمام حين يكون مفتوحاً بالكامل، كمضاعف لعلو السرعة، إضافة إلى أي فقد من ضبط الصمام. استخدم 0 لتجاهله.';
$ec_lang['lpn_reaction_bulk_pipe_tip']='معامل التفاعل الكتلي: معدل التفاعل في جسم الماء في هذا الأنبوب (انظر مساعدة EPANET). الرقم السالب يحلل المادة الكيميائية والموجب يزيدها. والفارغ يعني استخدام المعامل المضبوط للشبكة كلها تحت الإعدادات، الحساب، الجودة.';
$ec_lang['lpn_reaction_wall_pipe_tip']='معامل التفاعل الجداري: معدل التفاعل عند جدار هذا الأنبوب (انظر مساعدة EPANET). الرقم السالب يحلل المادة الكيميائية. والفارغ يعني استخدام المعامل المضبوط للشبكة كلها تحت الإعدادات، الحساب، الجودة.';
$ec_lang['lpn_reaction_tank_short_tip']='معامل التفاعل: معدل التفاعل في الماء المحتجز في هذا الصهريج، بوحدة 1/day. الرقم السالب يحلل المادة الكيميائية والموجب يزيدها. والفارغ يعني استخدام معامل التفاعل الكتلي المضبوط للشبكة كلها تحت الإعدادات، الحساب، الجودة.';
$ec_lang['lpn_field_tank_level_short_tip']='العمق الابتدائي: عمق الماء في الصهريج عند بداية التشغيل، مقيساً إلى أعلى من قاع الصهريج.';
$ec_lang['lpn_field_tank_minlevel_short_tip']='أدنى عمق: أدنى عمق مسموح به للماء في الصهريج، مقيساً إلى أعلى من قاع الصهريج.';
$ec_lang['lpn_field_tank_maxlevel_short_tip']='أقصى عمق: أعلى عمق مسموح به للماء في الصهريج، مقيساً إلى أعلى من قاع الصهريج.';
$ec_lang['lpn_field_auto_length_tip']='الطول التلقائي: حين يكون معلَّماً يُقاس الطول على امتداد الانحدار: على امتداد الخط المرسوم، مع احتساب الارتفاع أو الانخفاض بين منسوبَي الطرفين، ويتبع الرسم حين تُنقل عقدة أو يتغير منسوب طرف. امسح التعليم لكتابة طول من عندك.';
$ec_lang['u_millifeet']='ملي قدم';
$ec_lang['lpn_pane_paste_text_no_words']='الصف {row}: يحتاج نص جديد إلى كلمات.';
$ec_lang['lpn_field_tank_minvol']='الحجم الأدنى';
$ec_lang['lpn_field_tank_minvol_tip']='حجم الماء في الصهريج عند أدنى عمق له، بوحدة الحجم، لصهريج ذي قاع مائل أو منحنٍ. القيمة 0 تعني استخدام قطر الصهريج وأدنى عمق، ويتغلب عليها منحنى الحجم.';
$ec_lang['lpn_field_tank_overflow']='يمكن أن يفيض';
$ec_lang['lpn_field_tank_overflow_tip']='اختر نعم ليُسمح للصهريج الممتلئ بتصريف ما لا يتسع له، فيبقى الأنبوب الداخل إليه مفتوحاً. اختر لا لإغلاق الأنبوب الداخل إلى صهريج ممتلئ. لا تستخدم هذا الإعداد إلا المحاكاة ممتدة الفترة.';
$ec_lang['lpn_popup_boxtitle_of']='الخصائص: {asset}';
$ec_lang['lpn_ovm_push_ask']='هل تريد رفع هذا التجاوز إلى {target}؟';
$ec_lang['lpn_ovm_push_others']=' ستتغير السيناريوهات التي ترثه (الإجمالي {n}).';
$ec_lang['lpn_ovm_push_ask_cur']='هل تريد رفع هذا التجاوز؟ القيمة الحالية في {target}: {old}.';
$ec_lang['lpn_ovm_push_tip']='رفع هذا التجاوز';
$ec_lang['lpn_export_table_scn_keeps']='عند اختيار الكل، يحتوي الملف على ورقة لكل سيناريو. لا ترد في الملف السيناريوهات الأصل ولا البدائل ولا الوراثة.';
$ec_lang['lpn_contour_follows']='تستخدم إعدادات المشروع "{link}".';
$ec_lang['lpn_contour_none_note']='لا شيء يُرسم: "لون العقدة" مضبوط على "بلا لون".';
$ec_lang['lpn_file_export_item_wtg']='ملف ‎.wtg…';
$ec_lang['lpn_file_export_wtg_tip']='نزّل هذه الشبكة مشروعاً بصيغة ‎.wtg: ملف ‎.wtg وقاعدة بياناته ‎.wtg.sqlite معاً في ملف ‎.zip واحد.';
$ec_lang['lpn_wtg_export_lost_lead']='لا يكتب هذا التصدير بعد ما يلي:';
$ec_lang['lpn_wtg_export_lost_quality']='جودة المياه: التحليل والتفاعلات والمصادر واختلاط الصهاريج.';
$ec_lang['lpn_wtg_export_lost_energy_price']='نمط سعر الطاقة الذي لا يعرّفه المشروع.';
$ec_lang['lpn_wtg_export_lost_rules']='ضوابط قائمة على قواعد لا تُكتب (القواعد {ids}).';
$ec_lang['lpn_wtg_export_lost_controls_pressure']='ضوابط على ضغط ملتقى أو على شرط آخر (الروابط {ids}). يُكتب كل منها أوقات ساعة ثابتة فتح عندها تشغيل EPANET الرابط أو أغلقه.';
$ec_lang['lpn_wtg_export_lost_tank_mixing']='نموذج اختلاط الصهريج (الصهاريج {ids}). تُكتب الصهاريج كاملة الاختلاط.';
$ec_lang['lpn_wtg_export_lost_positions']='المواضع الحقيقية على الخريطة. توضع العناصر بالأقدام بمقياس واحد، فيحتفظ الرسم بشكله لكن لا يحتفظ بموقعه.';
$ec_lang['lpn_wtg_export_lost_demand_multiplier']='معامل الطلب {value} بوصفه إعداداً. يُكتب كل طلب وقد ضُرب فيه مسبقاً.';
$ec_lang['lpn_wtg_export_lost_demand_model']='نموذج الطلب {value} (تحليل معتمد على الضغط). لا يُكتب، فيستخدم التشغيل الطلبات كما هي مذكورة.';
$ec_lang['lpn_wtg_export_lost_texts']='النص على الخريطة.';
$ec_lang['lpn_wtg_export_lost_backdrop']='الصورة الخلفية.';
$ec_lang['lpn_wtg_export_t_layout']='لا يطابق قالب التصدير بنية الملفات التي يكتبها هذا التصدير.';
$ec_lang['lpn_wtg_export_t_gpv_curve']='ليس للصمام {id} منحنى فقد علو في هذا المشروع.';
$ec_lang['lpn_wtg_export_t_vol_range']='لا يغطي منحنى حجم الصهريج {id} مدى عمق الماء في الصهريج.';
$ec_lang['lpn_wtg_export_t_head_pattern']='يذكر الخزان {id} نمط علو لا يعرّفه هذا المشروع.';
$ec_lang['lpn_wtg_export_t_vol_missing']='يذكر الصهريج {id} منحنى حجم لا يعرّفه هذا المشروع.';
$ec_lang['lpn_wtg_export_t_asset_kind']='العنصر {id} من نوع لا يكتبه هذا التصدير.';
$ec_lang['lpn_wtg_export_t_offline']='يحتاج التصدير في أول مرة إلى اتصال بهذا الموقع ليحمّل القالب ومحرك قاعدة البيانات ومحرك EPANET. تحقق من الاتصال وأعد المحاولة.';
$ec_lang['lpn_wtg_export_t_integrity']='فشلت الملفات في فحص السلامة بعد كتابتها، فلم تُعرض للتنزيل.';
$ec_lang['lpn_wtg_export_no_empty']='لا توجد عقد في هذا المشروع، فلا شيء لتصديره.';
$ec_lang['lpn_wtg_export_no_units']='تعذّرت كتابة هذه الشبكة: وحدة تدفقها {unit}، ولا يُكتب إلا gpm.';
$ec_lang['lpn_wtg_export_no_headloss']='تعذّرت كتابة هذه الشبكة: لا تُكتب إلا معادلة هيزن-وليامز لفقدان الضغط، ويستخدم هذا المشروع {method}.';
$ec_lang['lpn_wtg_export_no_pump_curve']='تعذّرت كتابة هذه الشبكة: ليس للمضخات {ids} منحنى علو بثلاث نقاط أو بنقطة واحدة. لا تُكتب مضخة القدرة ولا منحنى علو بأي عدد آخر من النقاط.';
$ec_lang['lpn_wtg_export_refused']='تعذّرت كتابة هذا المشروع بصيغة ‎.wtg: {detail}';
$ec_lang['lpn_wtg_export_working']='جارٍ كتابة مشروع ‎.wtg…';
$ec_lang['lpn_wtg_export_failed']='لم يُكتب مشروع ‎.wtg: {detail}';
$ec_lang['lpn_wtg_export_exported']='صُدّر {zip}، ويحتوي على {wtg} و{sqlite}.';
$ec_lang['lpn_wtg_export_extract']='فك ضغط ملف ‎.zip في مجلد واحد، ثم افتح ملف ‎.wtg.';
$ec_lang['lpn_wtg_export_left_out']='لم يُكتب: {items}';
$ec_lang['lpn_inp_drop_dup_pattern']='عُرّفت معرّفات الأنماط هذه في أكثر من موضع في هذا الملف. يلحق EPANET المضاعفات اللاحقة بالأولى، فيكون كل منها نمطاً واحداً، وتقرؤه هذه الصفحة بالطريقة نفسها. يذكر كل بند السطور التي تبدأ فيها مضاعفاته.';
$ec_lang['lpn_inp_drop_dup_curve']='عُرّفت معرّفات المنحنيات هذه في أكثر من موضع في هذا الملف. يلحق EPANET النقاط اللاحقة بالأولى، فيكون كل منها منحنى واحداً، وتقرؤه هذه الصفحة بالطريقة نفسها. يذكر كل بند السطور التي تبدأ فيها نقاطه.';
$ec_lang['lpn_inp_dup_pattern_entry']='النمط {id} (السطور {lines})';
$ec_lang['lpn_inp_dup_curve_entry']='المنحنى {id} (السطور {lines})';
$ec_lang['lpn_inp_dup_and']=' و';
$ec_lang['lpn_inp_dup_comma']='، ';
$ec_lang['lpn_inp_drop_control_comments']='لم تُستورد هذه التعليقات في نهاية سطور الضوابط، لأن تلك الضوابط لم تُستورد. استُوردت كل الضوابط التي أمكن استيرادها.';
$ec_lang['lpn_inp_drop_quality_options']='يذكر هذا الملف خيارات جودة المياه في EPANET: الخيار Quality الذي يحدد نوع تحليل جودة المياه، وإعدادين يرافقان المادة الكيميائية هما Diffusivity وQuality tolerance. تُبقى الثلاثة كلها وتُستخدم. يُحسب هنا عمر الماء وتتبع المصدر وتحليل المادة الكيميائية كلٌّ على حدة، ويُستخدم الإعدادان الكيميائيان عند حساب تحليل مادة كيميائية. تُكتب كلها مرة أخرى إذا حفظت ملف EPANET.';
$ec_lang['lpn_inpalt_lead']='يغيّر هذا الملف قيماً في الفئات أدناه. لكل فئة، اختر البديل الذي يتلقى قيمها.';
$ec_lang['lpn_inpalt_base_note']='يرث كل سيناريو البديل الأساس، فاختياره يغيّر القيم في كل سيناريو.';
$ec_lang['lpn_inpalt_heading']='البديل لفئة {category}';
$ec_lang['lpn_inpalt_own']='البديل الخاص بالسيناريو {scenario}';
$ec_lang['lpn_inpalt_shared']='{alternative}، ويستخدمه أيضاً {scenarios}';
$ec_lang['lpn_inpalt_more']='وغيرها ({n})';
$ec_lang['lpn_inpalt_new']='بديل جديد، فرع من {parent}';
$ec_lang['lpn_inpalt_name']='اسم البديل الجديد';
$ec_lang['lpn_inpalt_base']='البديل الأساس';
$ec_lang['lpn_inpalt_receipt']='البدائل التي تلقت القيم: {list}';
$ec_lang['lpn_inpalt_cancelled']='لم يتغير شيء.';
$ec_lang['lpn_settings_row_contour_show']='إظهار مخطط الكنتور';
$ec_lang['lpn_settings_viscosity']='اللزوجة';
$ec_lang['lpn_settings_viscosity_tip']='يقرأ EPANET القيمة التي تزيد على 0.001 على أنها نسبة إلى لزوجة الماء عند 20 درجة مئوية، والقيمة التي تساوي 0.001 أو تقل عنها على أنها اللزوجة الكينماتية نفسها، بوحدة ft²/s لوحدات التدفق الأمريكية وm²/s لوحدات التدفق SI. لا تغيّر الجواب إلا في طريقة دارسي-فايسباخ.';
$ec_lang['lpn_settings_color_node_field_tip']='يضبط ألوان العقد من هذه الخاصية. يستخدم مخطط الكنتور الخاصية نفسها.';
$ec_lang['lpn_settings_color_ramp_node_tip']='يضبط ألوان العقد ومخطط الكنتور ومفتاحه.';
$ec_lang['lpn_time_epanet_fallback']='تعذّر تحميل حلّال EPANET، فحلّ الحلّال المدمج هذه الشبكة.';
$ec_lang['lpn_time_epanet_fallback_why']='حلّ الحلّال المدمج هذه الشبكة لأن تعذّر استخدام حلّال EPANET. {reason}';
$ec_lang['lpn_settings_solver']='الحلّال';
$ec_lang['lpn_quality_diffusivity']='الانتشارية';
$ec_lang['lpn_quality_diffusivity_tip']='يقرأ EPANET القيمة التي تزيد على 0.0001 على أنها نسبة إلى انتشارية الكلور في الماء، والقيمة التي تساوي 0.0001 أو تقل عنها على أنها الانتشارية نفسها، بوحدة ft²/s لوحدات التدفق الأمريكية وm²/s لوحدات التدفق SI. تستخدم القيمة الفارغة القيمة الافتراضية في EPANET وهي 1.0.';
$ec_lang['lpn_library_import_comments']='صفوف التعليق المنسوخة مع البنود المستوردة: {n}';
$ec_lang['lpn_library_import_comments_left']='صفوف التعليق المتروكة لأن البند الذي تحتها لم يُستورد، أو لأنه لا شيء بعدها: {n}';
$ec_lang['lpn_inp_export_flat_label_semicolon']='تحتوي نصوص ({n}) في هذا المشروع على فاصلة منقوطة، ويقتطع EPANET النص عند أول فاصلة منقوطة. يُكتب كل منها كاملاً في الملف، ولن يقرأ EPANET إلا الجزء الذي قبل الفاصلة المنقوطة.';
$ec_lang['lpn_library_comment_add']='إضافة تعليق';
$ec_lang['lpn_library_comment']='تعليق';
$ec_lang['lpn_library_move_top']='نقل إلى الأعلى';
$ec_lang['lpn_library_move_bottom']='نقل إلى الأسفل';
$ec_lang['lpn_library_move_group']='نقل البند المحدد';
$ec_lang['lpn_library_move_tip']='ينقل البند المحدد. انقر بنداً لتحديده. يُحفظ الترتيب مع المشروع.';
$ec_lang['lpn_library_move_tip_controls']='عندما يغيّر ضابطان الرابط نفسه في الوقت نفسه، يُطبَّق الضابط الأقرب إلى أسفل القائمة.';
$ec_lang['lpn_library_move_tip_rules']='عندما تستدعي قاعدتان إجراءين متعارضين على الرابط نفسه، تُطبَّق القاعدة ذات رقم PRIORITY الأكبر، وعند تساوي PRIORITY تُطبَّق القاعدة الأقرب إلى أعلى القائمة.';
$ec_lang['lpn_library_move_tip_none']='لا يغيّر الترتيب نتيجة التشغيل.';
$ec_lang['lpn_guide_lib_order_none']='لا يغيّر ترتيب قوائم الأنماط والمنحنيات وأنواع الأنابيب والتجهيزات نتيجة أي تشغيل.';
$ec_lang['lpn_engine_native_used']='حُلّ بالحلّال المدمج.';
$ec_lang['lpn_engine_epanet_used']='حُلّ بحلّال EPANET.';
$ec_lang['lpn_diag_rules_refused']='لا يقبل EPANET هذه القواعد. في كل منها عبارة غير صالحة للعنصر الذي تشير إليه، أو تعطي قيمة لا يمكن قراءتها. صحّحها أو احذفها:';
$ec_lang['lpn_diag_control_refused']='لا يقبل EPANET الضوابط على هذه الروابط، لأن الضابط لا يعمل على صمام عدم رجوع، ولأن الضبط الرقمي لا يتحكم في صمام عام الغرض، ولأن ضبط الأنبوب أو المضخة لا يكون سالباً. صحّح الضوابط على الروابط التالية أو احذفها:';
$ec_lang['lpn_diag_rule_step_refused']='تحتاج القواعد إلى خطوة زمنية هيدروليكية لا تقل عن 10 ثوانٍ. يقيّم EPANET القواعد بعُشر الخطوة الزمنية الهيدروليكية، بالثواني الكاملة، ولا يمكن التشغيل إذا كانت النتيجة 0. زد الخطوة الزمنية الهيدروليكية أو احذف القواعد.';
$ec_lang['lpn_diag_speed_pattern_refused']='تستخدم هذه المضخات نمط سرعة غير موجود أو يحتوي على قيمة سالبة. يجب أن يكون نمط السرعة موجوداً وأن تكون قيمه 0 أو أكبر:';
$ec_lang['lpn_diag_tank_curve_refused']='تعذّر استخدام منحنيات الحجم لهذه الصهاريج. يحتاج المنحنى إلى نقطتين على الأقل، وكل عمق أكبر من الذي قبله، ومدى يمتد من أدنى عمق للماء في الصهريج إلى أقصاه:';
$ec_lang['lpn_diag_tank_levels_refused']='العمق الابتدائي للماء في هذه الصهاريج ليس بين أدنى عمق وأقصى عمق:';
$ec_lang['lpn_diag_quality_refused']='لا يقبل EPANET مدخل جودة المياه هذا: نوع مصدر أو نمط مصدر أو نموذج اختلاط غير موجود، أو خطوة زمنية للجودة تساوي 0 ثانية (خطوة زمنية هيدروليكية أقل من 10 ثوانٍ دون ذكر خطوة زمنية للجودة)، أو ملف EPANET-MSX تعذّرت قراءته. صحّح ما يلي:';
$ec_lang['lpn_diag_energy_refused']='لا يقبل EPANET مدخل الطاقة هذا: سعراً أو رسم طلب سالباً، أو كفاءة تساوي 0 أو أقل، أو نمط سعر غير موجود، أو منحنى كفاءة لا تزيد تدفقاته. صحّح ما يلي:';
$ec_lang['lpn_diag_builtin_stopped']='توقف الحلّال المدمج، فلا توجد نتائج للتشغيل. لتشغيل هذه الشبكة بحلّال EPANET، غيّر الإعداد في الإعدادات، الحساب، الحلّال.';
$ec_lang['lpn_diag_builtin_stopped_at']='توقف الحلّال المدمج عند {time}، فلا توجد نتائج للتشغيل. لتشغيل هذه الشبكة بحلّال EPANET، غيّر الإعداد تحت الحساب، الحلّال في الإعدادات.';
$ec_lang['lpn_diag_builtin_error']='حدث خطأ في الحلّال المدمج: {message}';
$ec_lang['lpn_velocity_warn']='⚠ سرعة الأنبوب {id} هي {velocity} عند {time}، فوق الحد.';
$ec_lang['lpn_velocity_warn_steady']='⚠ سرعة الأنبوب {id} هي {velocity}.';
$ec_lang['lpn_velocity_warn_more']='⚠ أنابيب أخرى فوق {limit}: {n}.';
$ec_lang['lpn_settings_velocity_limit']='حد تحذير السرعة';
$ec_lang['lpn_settings_velocity_limit_tip']='السرعة التي يبلّغ التشغيل فوقها عن الأنبوب ذي أعلى سرعة وعن عدد الأنابيب الأخرى التي تتجاوزها أيضاً. تستخدم القيمة الفارغة القيمة الافتراضية. الصفر يوقف التحذير.';
$ec_lang['lpn_diag_pda_pressure_gap']='لا يقبل EPANET حدود الطلب المعتمد على الضغط هذه: يجب أن يزيد الضغط المطلوب على الضغط الأدنى بمقدار {limit} على الأقل.';
$ec_lang['u_gal']='غال';
$ec_lang['u_mgal']='MG';
$ec_lang['u_l']='ل';
$ec_lang['u_megaliter']='ML';
$ec_lang['lpn_tool_add_virtual']='أنبوب وهمي';
$ec_lang['lpn_tool_add_pumpplus']='+مضخة';
$ec_lang['lpn_tool_add_pumpplus_tip']='يضيف مضخة وعقدتها في أعلى المجرى وعقدتها في أسفل المجرى عند نقطة واحدة. حدّد نقطة على الخريطة، أو حدّد أنبوباً لتقسيمه ووضع المضخة عند موضع القطع.';
$ec_lang['lpn_mode_add_pumpplus']='الوضع: إضافة +مضخة. حدّد نقطة على الخريطة لإضافة مضخة مع عقدتيها في أعلى المجرى وأسفله، أو حدّد أنبوباً لتقسيمه ووضع المضخة عند موضع القطع. اضغط Escape أو انتقل إلى وضع التحديد للإيقاف.';
$ec_lang['lpn_tool_add_valveplus']='+صمام';
$ec_lang['lpn_tool_add_valveplus_tip']='يضيف صماماً وعقدته في أعلى المجرى وعقدته في أسفل المجرى عند نقطة واحدة. حدّد نقطة على الخريطة، أو حدّد أنبوباً لتقسيمه ووضع الصمام عند موضع القطع.';
$ec_lang['lpn_mode_add_valveplus']='الوضع: إضافة +صمام. حدّد نقطة على الخريطة لإضافة صمام مع عقدتيه في أعلى المجرى وأسفله، أو حدّد أنبوباً لتقسيمه ووضع الصمام عند موضع القطع. اضغط Escape أو انتقل إلى وضع التحديد للإيقاف.';
$ec_lang['lpn_tool_add_well']='بئر';
$ec_lang['lpn_tool_add_well_tip']='يضيف بئراً: خزانها الجوفي وصمام الهبوط وعقدة المضخة والمضخة وعقدة التصريف عند نقطة واحدة. حدّد نقطة على الخريطة، أو حدّد أنبوباً لتقسيمه ووضع البئر عند موضع القطع. وصف البئر ووسمه هما وصف عقدة التصريف ووسمها، وهي الملتقى الذي يشارك البئر معرّفه.';
$ec_lang['lpn_mode_add_well']='الوضع: إضافة بئر. حدّد نقطة على الخريطة لإضافة بئر مع خزانها الجوفي وصمام الهبوط وعقدة المضخة والمضخة وعقدة التصريف، أو حدّد أنبوباً لتقسيمه ووضع البئر عند موضع القطع. اضغط Escape أو انتقل إلى وضع التحديد للإيقاف.';
$ec_lang['lpn_tool_add_welltank']='بئر مع صهريج';
$ec_lang['lpn_tool_add_welltank_tip']='يضيف بئراً مع صهريج: بئراً وتفرّعاً (تي) وصهريجاً، كلٌّ عند نقطة تحدّدها، وتصل بينها أنابيب. يمكن التحكم في مضخة البئر بمنسوب الصهريج. حدّد البئر أولاً، على الخريطة أو على أنبوب لتقسيمه، ثم التفرّع، ثم الصهريج. وصف البئر ووسمه هما وصف عقدة التصريف ووسمها، وهي الملتقى الذي يشارك البئر معرّفه.';
$ec_lang['lpn_mode_add_welltank']='الوضع: إضافة بئر مع صهريج. حدّد نقطة على الخريطة للبئر، أو حدّد أنبوباً لتقسيمه ووضع البئر عند موضع القطع. ثم حدّد التفرّع والصهريج. اضغط Escape أو انتقل إلى وضع التحديد للإيقاف.';
$ec_lang['lpn_tool_add_welltankp']='بئر مع صهريج ضغط';
$ec_lang['lpn_tool_add_welltankp_tip']='يضيف بئراً مع صهريج ضغط: بئراً وتفرّعاً (تي) وصهريجاً ذا مثانة، كلٌّ عند نقطة تحدّدها، وتصل بينها أنابيب. يقف الصهريج على الأرض عند منسوب البئر. أدخل ضغطي تشغيل المضخة وإيقافها وضغط الفراغ وحجم الصهريج. يكتب البئر منحنى حجم الصهريج من قانون بويل، ويكتب ضوابط المضخة من الضغطين.';
$ec_lang['lpn_mode_add_welltankp']='الوضع: إضافة بئر مع صهريج ضغط. حدّد نقطة على الخريطة للبئر، أو حدّد أنبوباً لتقسيمه ووضع البئر عند موضع القطع. ثم حدّد التفرّع والصهريج. اضغط Escape أو انتقل إلى وضع التحديد للإيقاف.';
$ec_lang['lpn_welltankp_tank_prompt']='حدّد الآن صهريج الضغط: نقطة على الخريطة. اضغط Escape للتوقف عند البئر وتفرّعه.';
$ec_lang['lpn_welltankp_tank_refused']='يُنشأ صهريج الضغط جديداً. حدّد نقطة على الخريطة، لا صهريجاً موجوداً.';
$ec_lang['lpn_welltank_tee_prompt']='حدّد الآن التفرّع: ملتقى، أو نقطة على أنبوب، أو نقطة البئر نفسها. اضغط Escape للتوقف عند البئر وحده.';
$ec_lang['lpn_welltank_tank_prompt']='حدّد الآن الصهريج: صهريجاً أو نقطة على الخريطة. اضغط Escape للتوقف عند البئر وتفرّعه.';
$ec_lang['lpn_welltank_tee_refused']='يجب أن يكون التفرّع ملتقى ليس جزءاً من تجميعة أخرى. حدّد التفرّع مرة أخرى.';
$ec_lang['lpn_welltank_tank_refused']='يجب أن يكون الصهريج صهريجاً ليس جزءاً من تجميعة أخرى. حدّد الصهريج مرة أخرى.';
$ec_lang['lpn_field_well_static']='منسوب مستوى الماء الساكن';
$ec_lang['lpn_field_well_static_tip']='منسوب مستوى الماء الساكن، وهو سطح المياه الجوفية عند إيقاف المضخة. يقع الخزان الجوفي وعقدة المضخة عند هذا المنسوب.';
$ec_lang['lpn_well_identity_tip']='وصف البئر ووسمه هما وصف عقدة التصريف ووسمها، وهي الملتقى الذي يشارك البئر معرّفه.';
$ec_lang['lpn_well_drawdown_valve']='صمام الهبوط';
$ec_lang['lpn_well_drawdown_curve']='منحنى الهبوط';
$ec_lang['lpn_well_drawdown_curve_tip']='المنحنى في مربع المكتبات الذي يعطي الهبوط تحت منسوب مستوى الماء الساكن عند كل معدل ضخ. وهو منحنى فقدان الضغط ويتضمن النقطة 0، 0.';
$ec_lang['lpn_well_pump_curve_tip']='المنحنى في مربع المكتبات الذي يعطي العلو الذي تضيفه المضخة عند كل تدفق، مرفوعاً من مستوى الضخ (منسوب مستوى الماء الساكن مطروحاً منه الهبوط). يمكن لعدة مضخات استخدام المنحنى نفسه، وتعديله هناك يغيّرها جميعاً.';
$ec_lang['lpn_assembly_explode_well_tip']='يفصل هذا إلى خزانه وصمام الهبوط وعقدة الصمام/المضخة والمضخة وعقدة التصريف، وتبقى في الشبكة عناصر عادية.';
$ec_lang['lpn_assembly_explode_welltank_tip']='يفصل هذا إلى خزانه وصمام الهبوط وعقدة الصمام/المضخة والمضخة وعقدة التفرّع/الوصل وأنبوب وهمي وصهريج، وتبقى في الشبكة عناصر عادية.';
$ec_lang['lpn_tool_cycle_to']='اضغط مرة أخرى للتبديل إلى {forms}.';
$ec_lang['lpn_assembly_up_head']='العلو في أعلى المجرى';
$ec_lang['lpn_assembly_down_head']='العلو في أسفل المجرى';
$ec_lang['lpn_assembly_explode']='تفكيك';
$ec_lang['lpn_assembly_explode_tip']='يفصل هذا إلى عقدتيه ومضخته، وتبقى في الشبكة عناصر عادية.';
$ec_lang['lpn_assembly_explode_valve_tip']='يفصل هذا إلى عقدتيه وصمامه، وتبقى في الشبكة عناصر عادية.';
$ec_lang['lpn_tool_add_virtual_tip']='يصل عقدتين بأنبوب وهمي ليس له طول ولا حجم ولا سرعة ولا فقدان ضغط. حدّد عقدة البداية ثم عقدة النهاية.';
$ec_lang['lpn_mode_add_virtual']='الوضع: إضافة أنبوب وهمي. حدّد عقدة بداية ثم عقدة نهاية لوصلهما بأنبوب ليس له طول ولا حجم ولا سرعة ولا فقدان ضغط. حدّد نقاطاً في المساحة الفارغة بينهما لثني الخط، أو اضغط Escape للبدء من جديد. انتقل إلى وضع التحديد لتغيير العناصر والتسميات والنصوص أو تحريكها.';
$ec_lang['lpn_field_virtual_tip']='للأنبوب الوهمي طول وحجم وزمن انتقال وسرعة وفقدان ضغط كلها صفر. لا تُستخدم قيم القطر والخشونة والفاقد الموضعي والطول أدناه. إذا مُسح أصبح أنبوباً عادياً مرة أخرى.';
$ec_lang['lpn_field_virtual_length0']='أنبوب وهمي (الطول = 0)';
$ec_lang['lpn_pane_pasted_by_id']='الصفوف المحدَّثة ({updated}). الصفوف المضافة إلى الشبكة ({created}).';
$ec_lang['lpn_pane_pasted_by_id_skipped']='الصفوف المحدَّثة ({updated}). الصفوف المضافة إلى الشبكة ({created}). الخلايا التي لم تتغيّر ({skipped}).';
$ec_lang['lpn_pane_paste_mix']='الصفوف في هذا اللصق ({n}). الصفوف التي معرّفها موجود في الجدول ({old}): سيستبدل اللصق القيم في تلك الصفوف. الصفوف ذات المعرّف الجديد ({new}): سيضيفها اللصق في أسفل الجدول. اضغط لصق للأمرين معاً. اضغط إلغاء كي لا يتغيّر شيء.';
$ec_lang['lpn_pane_paste_cols_past']='الأعمدة بعد نهاية الجدول ({n}) لم تُلصق.';
$ec_lang['lpn_pane_paste_rows_past']='الصفوف بعد نهاية الجدول ({n}) لم تُلصق.';
$ec_lang['lpn_field_dem_follow']='اتباع DEM';
$ec_lang['lpn_field_dem_follow_tip']='عند التحديد، يُحدَّث منسوب الأرض من نموذج Mapbox الرقمي (DEM) عند وضع العقدة أو نقلها وفي كل مرة يُفتح المشروع. وكتابة منسوب تمسح اتباع DEM.';
$ec_lang['lpn_field_tank_initvol']='الحجم الابتدائي';
$ec_lang['lpn_popup_pressure_tank']='صهريج الضغط {id}';
$ec_lang['lpn_guide_lib_cset_term']='مجموعات الضوابط';
$ec_lang['lpn_guide_lib_cset_def']='<p>تُحفظ ضوابط المشروع وقواعده في مجموعات ضوابط. يبدأ كل مشروع بمجموعة واحدة هي المجموعة الأولى. في أعلى <strong>الضوابط</strong> و<strong>القواعد</strong>، يختار الصف <strong>مجموعة الضوابط</strong> المجموعة المعروضة والمحرَّرة. انقر <strong>مجموعة جديدة</strong> لمجموعة فارغة، أو <strong>نسخ المجموعة</strong> لنسخة من المجموعة المعروضة، وهكذا يُصنع نظام تشغيل مختلف. يعمل <strong>إعادة تسمية المجموعة</strong> و<strong>حذف المجموعة</strong> على المجموعة المعروضة. يمكن إعادة تسمية المجموعة الأولى ولا يمكن حذفها.</p><p>ضابط تشغيل المضخة وإيقافها الذي يكتبه <strong>بئر</strong> يخص الشبكة، فيسري في كل مجموعة ويُدرج في كل منها للقراءة فقط. والمجموعة التي يستخدمها التشغيل هي إعداد <strong>مجموعة الضوابط</strong> في <strong>الإعدادات</strong>، <strong>الهيدروليكا</strong>. ويمكن لسيناريو أن يحدد مجموعته الخاصة، كما في أي إعداد، ويدرجها <strong>مدير التجاوزات</strong>. والسيناريو الذي لا يحدد مجموعة يستخدم مجموعة السيناريو الذي يرث منه، ويستخدم الأساس المجموعة الأولى ما لم يحدد غيرها. وحذف مجموعة يمسحها من كل سيناريو حدّدها. ويحتوي ملف .inp مجموعة واحدة من الضوابط، لذا يكتب التصدير المجموعة التي يستخدمها السيناريو المفتوح، ويضع استيراد ملف .inp ضوابطه في المجموعة الأولى.</p>';
$ec_lang['lpn_guide_prop_virtual_term']='الأنابيب الوهمية';
$ec_lang['lpn_guide_prop_virtual_def']='<p>للأنبوب الوهمي طول وحجم وزمن انتقال وسرعة وفقدان ضغط كلها صفر. يكون الأنبوب وهمياً حين يكون مربع <strong>أنبوب وهمي</strong> معلَّماً أو حين يكون <strong>الطول</strong> 0. وتعرض <strong>الخصائص</strong> حينئذ <strong>أنبوب وهمي (الطول = 0)</strong>. يعامله الحلّال المدمج على أنه وصلة مباشرة ويبلغ عن سرعته 0. ويرفض EPANET أنبوباً طوله 0، لذا يُعطى EPANET وملف .inp المصدَّر أنبوباً بديلاً طوله 0.01 م، وقطره ضعف قطر أكبر أنبوب عادي في المشروع (1000 مم إن لم يوجد)، مع ملاحظة ;VIRTUAL: تعيد فتحه هنا أنبوباً وهمياً. ويقرأ EPANET العادي البديل أنبوباً قصيراً عريضاً.</p>';
$ec_lang['lpn_units_convert_q']='هل تريد تحويل المُدخلات من {old} إلى {new}؟';
$ec_lang['lpn_units_keep']='إبقاء';
$ec_lang['lpn_units_convert_note']='يعيد تحويل كتابة كل رقم بالوحدة الجديدة، مقرَّباً إلى عدد الخانات العشرية المعطى؛ والفارغ يعني بلا تقريب. ويترك إبقاء كل رقم كما كُتب ويقرؤه بالوحدة الجديدة. ويعيد تراجع التحويل.';
$ec_lang['lpn_units_convert_drawn']='تبقى أطوال الأنابيب وأقطار الصهاريج ومعامل الجدار كما كُتبت، لأن الرسم بوحدة الطول. يعيد الزر إبقاء تفسير تلك الأرقام بالوحدة الجديدة. لتحويلها مع الرسم، اختر ملف، تحويل باسم.';
$ec_lang['lpn_units_length_stayed']='بقيت وحدة الطول {unit}.';
$ec_lang['lpn_field_pump_power']='قدرة المضخة';
$ec_lang['lpn_units_scn_settings']='الإعدادات المتجاوَزة في السيناريوهات';
$ec_lang['lpn_units_zero_warn']='⚠ توجد قيم ({n}) سيجري تحويلها إلى 0.';
$ec_lang['lpn_morph_exploded']='فصل تغيير النوع {ids} إلى عناصر عادية، كما يفعل تفكيك. يعيد تراجع ذلك.';
$ec_lang['lpn_assembly_exploded']='فُصل {id} إلى عناصر عادية. يعيد تراجع ذلك.';
$ec_lang['lpn_assembly_deleted']='حُذف {id} مع {parts}. يعيد تراجع ذلك.';
$ec_lang['lpn_edit_reverse']='عكس الاتجاه';
$ec_lang['lpn_reverse_off_tip']='حدّد أنبوباً أو مضخة أو صماماً أولاً.';
$ec_lang['lpn_reverse_none']='حدّد أنبوباً أو مضخة أو صماماً واحداً على الأقل أولاً.';
$ec_lang['lpn_reverse_done']='الروابط المعكوسة: {n}.';
$ec_lang['lpn_reverse_cv']='تمرّر صمامات عدم الرجوع الآن التدفق في الاتجاه الآخر: {n}.';
$ec_lang['lpn_reverse_skipped']='لم تُعكس: {n} (جزء من +مضخة أو +صمام أو بئر).';
$ec_lang['lpn_pick_chooser_label']='حدّد أحد العناصر هنا';
$ec_lang['lpn_paste_skip_pattern']='لم تُلصق: {n} (النمط غير موجود في هذا المشروع).';
$ec_lang['lpn_pgraph_which']='رسم أي عنصر فرعي؟';
$ec_lang['lpn_wtg_export_lost_scenario']='لم يُكتب السيناريو {ids}: {value}';
$ec_lang['lpn_wtg_export_scn_root']='هو أساس قائم بذاته، ولا تُكتب إلا السيناريوهات الفرعية للأساس.';
$ec_lang['lpn_wtg_export_scn_nested']='لا تُكتب إلا السيناريوهات الفرعية للأساس.';
$ec_lang['lpn_wtg_export_scn_switching']='تتبدّل مضخاته وضوابطه في أوقات تختلف عنها في الأساس، ولا يذكر الملف إلا جدول تبديل الأساس.';
$ec_lang['lpn_wtg_export_scn_what_assets']='العناصر المضافة أو المحذوفة';
$ec_lang['lpn_wtg_export_scn_what_demand_rows']='عدد الطلبات، أو نمط الطلب';
$ec_lang['lpn_wtg_export_scn_what_pv_elev']='المنسوب عند مضخة أو صمام';
$ec_lang['lpn_wtg_export_scn_what_file']='إعدادات المشروع';
$ec_lang['lpn_wtg_export_scn_what_other']='خصائص أخرى';
$ec_lang['lpn_wtg_export_scn_unreadable']='تعذّرت قراءة شبكته.';
$ec_lang['lpn_wtg_export_scn_name']='اسمه مستخدم بالفعل في سيناريو أو بديل في الملف.';
$ec_lang['lpn_wtg_export_scn_layout']='ليس في ملف القالب صفوف لنسخه، فلا مكان لكتابته.';
$ec_lang['lpn_wtg_export_scn_unsupported']='يختلف عن الأساس في خصائص لا يكتبها هذا التصدير: {value}.';
$ec_lang['lpn_wtg_export_scn_rule']='لا يُكتب السيناريو إلا حيث يختلف عن الأساس في قطر الأنبوب أو خشونته أو منسوب الملتقى أو طلبه.';
$ec_lang['lpn_wtg_export_scn_autolength']='يغيّر منسوب الملتقى، وتتغير معه أطوال الأنابيب التي تتبع الرسم ({value}). اكتب تلك الأطوال لكتابة هذا السيناريو.';
$ec_lang['lpn_wtg_export_scn_what_auto_length']='طول الأنابيب التي تتبع الرسم';
$ec_lang['lpn_wtg_export_holds_children']='يحتوي سيناريو الأساس، وسيناريوهات ({n}) فرعية للأساس: {scenarios}.';
$ec_lang['lpn_inp_drop_assembly']='يجمع الملف هذه المضخات مع عقد غير موجودة، فلم تُستعد التجميعة. استُوردت العقد والمضخات الأخرى عناصر عادية.';
$ec_lang['lpn_inp_drop_assembly_id']='تشترك هذه التجميعات في معرّف مع تجميعة أخرى، فلم تُستعد. استُوردت عقدها وروابطها عناصر عادية.';
$ec_lang['lpn_inp_drop_assembly_kind']='تشير هذه التجميعات إلى عنصر ليس من النوع الذي تحتاجه التجميعة، مثل مضخة ليست مضخة أو صهريج ليس صهريجاً، فلم تُستعد. تبقى عقدها وروابطها عناصر عادية.';
$ec_lang['lpn_inp_drop_assembly_malformed']='أسطر ;ASSEMBLY هذه ليست بصيغة تكتبها هذه الصفحة، فلم تُستعد منها أي تجميعة.';
$ec_lang['lpn_inp_drop_well_tank']='هذه آبار ذات نقطة واحدة مع صهريج، وهي صيغة لم تعد هذه الصفحة ترسمها. يبقى خزانها وصمام الهبوط والمضخة والتفرّع والأنبوب الوهمي والصهريج عناصر عادية، وتبقى ضوابط مضخاتها ضوابط عادية.';
$ec_lang['lpn_inp_drop_missing_default_pattern']='يشير خيار Pattern في هذا الملف إلى نمط لا يعرّفه الملف. لا يطبّق EPANET أي نمط على طلب لا يذكر نمطاً، فتكون تلك الطلبات ثابتة، وتفعل هذه الصفحة الشيء نفسه.';
$ec_lang['lpn_settings_elev_source_follow']='نموذج Mapbox الرقمي (DEM)، مع اتباع DEM';
$ec_lang['lpn_follow_kept']='لم يُقرأ نموذج Mapbox الرقمي (DEM) لهذه العقد، فتحتفظ بمنسوبها: {ids}.';
$ec_lang['lpn_follow_unavailable']='يتطلب اتباع DEM مشروعاً جغرافياً ونموذج Mapbox الرقمي (DEM)، وهو غير متاح هنا.';
$ec_lang['lpn_follow_opened']='المناسيب المحدَّثة من نموذج Mapbox الرقمي (DEM) باتباع DEM: {n}.';
$ec_lang['lpn_pane_paste_units_asis']='العناوين ذات الوحدات المختلفة: {cols}. أُخذت الأرقام كما كُتبت، بوحدات هذا المشروع.';
$ec_lang['lpn_pane_paste_refs_unknown']='أنماط غير موجودة في هذا المشروع: {ids}. تُركت تلك الخلايا دون تغيير.';
$ec_lang['lpn_settings_control_set']='مجموعة الضوابط';
$ec_lang['lpn_settings_control_set_tip']='الضوابط والقواعد التي يشغّلها هذا السيناريو. تُنشأ مجموعات الضوابط في المكتبات، ضمن الضوابط.';
$ec_lang['lpn_ctlset_new']='مجموعة جديدة';
$ec_lang['lpn_ctlset_new_tip']='أنشئ مجموعة ضوابط فارغة.';
$ec_lang['lpn_ctlset_new_prompt']='اسم مجموعة الضوابط الجديدة.';
$ec_lang['lpn_ctlset_copy']='نسخ المجموعة';
$ec_lang['lpn_ctlset_copy_tip']='أنشئ نسخة من مجموعة الضوابط المعروضة لتغييرها.';
$ec_lang['lpn_ctlset_copy_prompt']='اسم نسخة مجموعة الضوابط {name}.';
$ec_lang['lpn_ctlset_rename']='إعادة تسمية المجموعة';
$ec_lang['lpn_ctlset_rename_tip']='غيّر اسم مجموعة الضوابط المعروضة. تتبع السيناريوهات التي تستخدمها الاسم الجديد.';
$ec_lang['lpn_ctlset_rename_prompt']='الاسم الجديد لمجموعة الضوابط {name}.';
$ec_lang['lpn_ctlset_delete']='حذف المجموعة';
$ec_lang['lpn_ctlset_delete_tip']='احذف مجموعة الضوابط المعروضة مع ضوابطها وقواعدها.';
$ec_lang['lpn_ctlset_delete_first_tip']='لا يمكن حذف مجموعة الضوابط الأولى. يمكن تغيير اسمها.';
$ec_lang['lpn_ctlset_delete_confirm']='هل تريد حذف مجموعة الضوابط {name} وأسطر الضوابط والقواعد التي تحتويها ({n})؟';
$ec_lang['lpn_ctlset_delete_users']='هذه السيناريوهات تحدّدها وستستخدم بدلاً منها المجموعة التي ترثها: {list}.';
$ec_lang['lpn_ctlset_name_empty']='تحتاج مجموعة الضوابط إلى اسم.';
$ec_lang['lpn_ctlset_name_taken']='توجد مجموعة ضوابط باسم {name} بالفعل.';
$ec_lang['lpn_ctlset_import']='مجموعات ضوابط أخرى';
$ec_lang['lpn_ctlset_import_renamed']='أُعيدت تسميتها لأن في هذا المشروع مجموعة بالاسم نفسه: {names}.';
$ec_lang['lpn_ctlset_runs_note']='يستخدم السيناريو المفتوح {name}، لا المجموعة المعروضة.';
$ec_lang['lpn_ctlset_load_renamed']='اشتركت مجموعات الضوابط هذه في الاسم مع مجموعة أخرى، فأُعيدت تسميتها: {names}.';
$ec_lang['lpn_ctlset_missing']='⚠ لا توجد مجموعة ضوابط باسم {name}. المجموعة المستخدمة في التشغيل هي {used}.';
$ec_lang['lpn_ctlset_import_made']='اسم أول مجموعة ضوابط في الملف {name}. ليس في هذا المشروع مجموعة بهذا الاسم، لذا استُوردت مجموعة جديدة.';
$ec_lang['lpn_field_pump_power_kw']='القدرة (kW)';
$ec_lang['lpn_field_pump_power_hp']='القدرة (hp)';
$ec_lang['lpn_field_pump_power_tip']='القدرة الثابتة التي تسلّمها المضخة للماء عند أي تدفق (إعداد POWER للمضخة في EPANET). حصان ميكانيكي مع وحدات التدفق الأمريكية، وكيلوواط في غيرها. تذكر المضخة قدرة أو منحنى علو؛ وإدخال أحدهما يمسح الآخر.';
$ec_lang['lpn_inp_drop_pump_power_invalid']='تذكر هذه المضخات قدرة ليست رقماً أكبر من الصفر. يرفض EPANET ملفاً كهذا. حُفظ النص كما كُتب، وتُرفض المضخات عند حل الشبكة إلى أن تذكر قدرة أو منحنى علو.';
$ec_lang['lpn_diag_pump_power_invalid']='قدرة هذه المضخات ليست رقماً أكبر من الصفر. اذكر قدرة أكبر من الصفر أو اختر منحنى علو:';
$ec_lang['lpn_inp_drop_pump_power_curve']='تذكر هذه المضخات قدرة ومنحنى علو معاً. كما في EPANET، حُفظ المذكور أخيراً وأُهمل الآخر.';
$ec_lang['lpn_crit_nosupply']='تُرك بلا إمداد';
$ec_lang['lpn_diag_well_no_curve']='تحتاج هذه الآبار إلى منحنى هبوط ومنحنى علو للمضخة. اختر كليهما في مربع الخصائص لكل بئر:';
$ec_lang['lpn_diag_well_levels']='تحتاج هذه الآبار إلى مستوى تشغيل للمضخة دون مستوى إيقافها، وكلاهما بين أدنى عمق للصهريج وأقصاه. صحّحهما في مربع الخصائص لكل بئر:';
$ec_lang['lpn_field_well_pump_on']='تشغيل المضخة دون';
$ec_lang['lpn_field_well_pump_on_tip']='عمق الصهريج الذي تبدأ المضخة عمل دونه. اترك الاثنين فارغين لعدم وجود تحكم تلقائي. يكتب البئر هذا المستوى ومستوى إيقاف المضخة ضابطين على المضخة، يظهران في مربع المكتبات تحت الضوابط.';
$ec_lang['lpn_field_well_pump_off']='إيقاف المضخة فوق';
$ec_lang['lpn_field_well_pump_off_tip']='عمق الصهريج الذي تتوقف المضخة فوقه. يجب أن يكون أكبر من مستوى تشغيل المضخة، ويجب أن يقع كلاهما بين أدنى عمق للصهريج وأقصاه.';
$ec_lang['lpn_field_well_pt_on_tip']='الضغط المقيس الذي تبدأ المضخة عمل دونه. يُخزَّن علو ضغط (منسوب الصهريج) في ضابط للمضخة في مربع المكتبات تحت الضوابط.';
$ec_lang['lpn_field_well_pt_off_tip']='الضغط المقيس الذي تتوقف المضخة فوقه. يجب أن يكون أكبر من ضغط تشغيل المضخة.';
$ec_lang['lpn_field_well_pt_empty']='ضغط الصهريج الفارغ';
$ec_lang['lpn_field_well_pt_empty_tip']='الضغط المقيس للشحنة الهوائية حين لا يحتوي الصهريج ماء، وهو الضغط المسبق. اتركه فارغاً ليكون أقل بمقدار 2 psi من ضغط تشغيل المضخة.';
$ec_lang['lpn_field_well_pt_volume']='الحجم الكلي للصهريج';
$ec_lang['lpn_field_well_pt_volume_tip']='الحجم الكلي للصهريج، ماءً وهواءً معاً. حجم الصهريج الأولي 20 غالوناً (2.7 قدم مكعبة) أو 76 لتراً (0.076 متر مكعب)، وهو حجم شائع لمنزل واحد. يكتب البئر منحنى حجم الصهريج من هذا الحجم والضغطين وقانون بويل، مع أخذ الضغط الجوي 14.7 psi.';
$ec_lang['lpn_field_well_pt_on_head']='علو ضغط تشغيل المضخة';
$ec_lang['lpn_field_well_pt_off_head']='علو ضغط إيقاف المضخة';
$ec_lang['lpn_field_well_pt_head_tip']='ضغط تشغيل المضخة أو إيقافها مقدَّراً بعلو ماء. وهو منسوب الصهريج الذي يطلق ضوابط المضخة.';
$ec_lang['lpn_tank_associated']='مرتبط بالبئر {id}. غيّر خصائص الحجم والتحكم هناك.';
$ec_lang['lpn_diag_demand_pattern_refused']='تشير هذه الملتقيات إلى نمط طلب غير موجود. اختر نمطاً موجوداً في المكتبة، أو امسح النمط، في مربع الخصائص لكل منها:';
