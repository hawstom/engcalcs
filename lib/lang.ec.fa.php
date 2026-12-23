<?php

// All missing text declarations will fall back to English.

$ec_lang['u_depthFrac']='کسر';
$ec_lang['u_depthPercent']='%';
$ec_lang['u_ft2']='ft^2';
$ec_lang['u_ft3ps']='cfs';
$ec_lang['u_ft']='ft';
$ec_lang['u_fth2o']='ft H2O';
$ec_lang['u_ftps']='ft/sec';
$ec_lang['u_gpm']='gpm';
$ec_lang['u_gradePercent']='% ارتفاع/فاصله افقی';
$ec_lang['u_grade']='ارتفاع/فاصله افقی';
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
$ec_lang['u_bar']='بار';
$ec_lang['u_kgfcm2']='کیلوگرم‌نیرو/سانتی‌متر²';
$ec_lang['u_s']='sec';
$ec_lang['u_hr']='ساعت';
$ec_lang['u_day']='روز';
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
$ec_lang['menu_brand']='ماشین‌حساب‌های HawsEDC';
$ec_lang['menu_main_hydraulics']='هیدرولیک';
$ec_lang['menu_help']='راهنما';
$ec_lang['menu_libre']='نرم‌افزار آزاد';
$ec_lang['template_welcome']='ترس‌هایت را پشت در بگذار؛ اینجا زبان محبت است. تو همه چیز را خراب نمی‌کنی. از <a target="_blank" href="https://hawsedc.com/download.php">ابزارهای رایگان HawsEDC AutoCAD</a> هم لذت ببر.';
$ec_lang['template_feedback']='آیا می‌توانید جمله‌بندی این صفحه را بهتر کنید یا نکتهٔ دیگری دارید؟ می‌خواهید کمک کنید یا یاد بگیرید چگونه ابزارهایی مانند این‌ها بسازید؟ لطفاً با من تماس بگیرید.';
$ec_lang['template_printable_title']='عنوان قابل چاپ';
$ec_lang['template_printable_subtitle']='زیرعنوان قابل چاپ';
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
$ec_lang['consent_body']='آیا اجازه می‌دهید یک کد تصادفی در این مرورگر ذخیره کنیم تا شما را دوباره نشماریم؟ این کد در همان لحظه ساخته می‌شود، چیزی دربارهٔ شما یا دستگاهتان نمی‌گوید و هیچ‌چیز از آنچه وارد می‌کنید را ثبت نمی‌کند.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_time_run_tip']='این شبکه را در هر گام زمانی هیدرولیکی حل کنید.';
$ec_lang['consent_accept']='پذیرفتن همین درخواست';
$ec_lang['consent_accept_all']='پذیرفتن همیشگی';
$ec_lang['consent_decline']='رد همیشگی';
$ec_lang['consent_current_granted']='شما این را پذیرفته‌اید. این مرورگر یک کد تصادفی نگه می‌دارد تا بتوانیم آن را بشماریم.';
$ec_lang['consent_current_denied']='شما این را رد کرده‌اید. برای محدود کردن ثبت بازدید، چیزی ذخیره نمی‌کنیم.';
$ec_lang['consent_region_label']='انتخاب شما درباره کد شمارش.';
$ec_lang['consent_settings_link']='تنظیمات کوکی';
$ec_lang['privacy_link']='اعلامیه حریم خصوصی';
$ec_lang['terms_link']='شرایط استفاده';
$ec_lang['index_main_title']='ماشین‌حساب‌های رایگان مهندسی آنلاین';
$ec_lang['index_meta_desc_plain']='ماشین‌حساب‌های رایگان مهندسی هیدرولیک برای لوله، کانال، سرریز و آبیاری. این ابزارها در مرورگر شما اجرا می‌شوند، بدون اینترنت هم کار می‌کنند و به ۲۷ زبان در دسترس‌اند.';
$ec_lang['calc_set_units']='تنظیم واحدها:';
$ec_lang['calc_set_units_tip']='واحد همهٔ فیلدها را یک‌جا تنظیم می‌کند. غیرمخرب است: عددهایی که تایپ کرده‌اید دقیقاً همان‌گونه می‌مانند، و هرکدام اکنون در واحد جدید خوانده می‌شوند. یک ۶ همچنان ۶ می‌ماند، اما اکنون به‌معنای ۶ اینچ است، نه ۶ میلی‌متر.';
$ec_lang['calc_units_us']='US';
$ec_lang['calc_units_si']='SI';
$ec_lang['calc_defaults']='بازگردانی مقادیر پیش‌فرض';
$ec_lang['calc_defaults_confirm']='بازگردانی ماشین‌حساب به مقادیر پیش‌فرض اصلی؟';
$ec_lang['points_data_note']='(یا با استفاده از ناحیه داده کپی/چسباندن کنید)';
$ec_lang['points_data_heading']='داده‌های محاسبه‌گر<br />(برای دیدن قالب از «کپی» استفاده کنید)';
$ec_lang['points_data_points_heading']='داده‌های نقاط<br />(برای دیدن قالب از «کپی» استفاده کنید)';
$ec_lang['points_data_copy']='کپی';
$ec_lang['points_data_paste']='چسباندن';
$ec_lang['points_data_msg_line']='چیزی چسبانده نشد. سطر {n} را نمی‌توان به‌صورت یک ایستگاه و یک تراز خواند.';
$ec_lang['points_data_msg_none']='چیزی چسبانده نشد. هیچ جفت ایستگاه و ترازی یافت نشد.';
$ec_lang['calc_inputs']='ورودی‌ها';
$ec_lang['calc_results']='نتایج';
$ec_lang['view_hide_line']='پنهان کردن این خط';
$ec_lang['view_printable']='نسخه قابل چاپ (برای بازگشت بارگذاری مجدد کنید)';
$ec_lang['ec_name_label']='این محاسبه را ذخیره کنید:';
$ec_lang['ec_name_placeholder']='نام';
$ec_lang['ec_name_tip']='این داده‌های ورودی را به URL ذخیره می‌کند برای نشانک‌گذاری، بازیابی سابقه و اشتراک';
$ec_lang['calc_copy_link']='کپی پیوند';
$ec_lang['ec_related_calcs']='ماشین‌حساب‌های مرتبط:';
$ec_lang['calc_copy_link_done']='کپی شد!';
// Darcy-Weisbach. See mphl_ for missing text.
$ec_lang['dw_main_menu']='افت هد لوله Darcy-Weisbach';
$ec_lang['dw_main_title']='ماشین‌حساب رایگان آنلاین افت هد لوله Darcy-Weisbach';
$ec_lang['dw_main_desc']='افت هد لوله Darcy-Weisbach برای قطر، زبری و دبی مشخص';
$ec_lang['dw_roughness']='e';
$ec_lang['dw_roughness_tip']='ارتفاع زبری مطلق، e، جداره لوله. مقادیر معمول: فولاد (نو) 0.046 میلی‌متر، فولاد (کارکرده) 0.15 میلی‌متر، HDPE 0.003 میلی‌متر، PVC/uPVC 0.0015 میلی‌متر، بتن 0.3–3 میلی‌متر.';
$ec_lang['dw_kinematic_viscosity']='<span class="ec-help" title="1×10⁻⁶ m²/s برای آب تمیز در 20°C">ویسکوزیته سینماتیک، ν <span class="ec-tip">?</span></span>';
$ec_lang['dw_kinematic_viscosity_short']='ویسکوزیته سینماتیک، ν';
$ec_lang['dw_kinematic_viscosity_tip']='1×10⁻⁶ m²/s برای آب تمیز در 20°C';
$ec_lang['dw_reynolds_number']='عدد رینولدز، Re';
$ec_lang['dw_flow_regime']='رژیم جریان';
$ec_lang['dw_regime_laminar']='آرام';
$ec_lang['dw_regime_transitional']='انتقالی';
$ec_lang['dw_regime_turbulent']='آشفته';
$ec_lang['dw_friction_factor_method']='روش ضریب اصطکاک';
$ec_lang['dw_friction_factor']='ضریب اصطکاک، f';
// Hazen-Williams. See mphl_ for missing text.
$ec_lang['hw_main_menu']='افت هد لوله Hazen-Williams';
$ec_lang['hw_main_title']='ماشین‌حساب رایگان آنلاین افت هد لوله Hazen-Williams';
$ec_lang['hw_main_desc']='افت هد لوله Hazen-Williams برای قطر، زبری و دبی مشخص';
$ec_lang['hw_hgl_1']='خط فشار هیدرولیکی پایین‌دست (HGL)';
$ec_lang['hw_hgl_2']='خط فشار هیدرولیکی بالادست (HGL)';
$ec_lang['hw_elev_up']='تراز بالادست';
$ec_lang['hw_pressure_up']='فشار بالادست';
$ec_lang['hw_elev_down']='تراز پایین‌دست';
$ec_lang['hw_pressure_down']='فشار پایین‌دست';
$ec_lang['hw_pressure_check']='بررسی فشار';
$ec_lang['hw_pressure_ok_short']='فشار مثبت';
$ec_lang['hw_pressure_neg_short']='فشار منفی';
$ec_lang['hw_pressure_neg']='فشار پایین‌دست کمتر از صفر است. خط فشار هیدرولیکی (HGL) پایین‌تر از لوله قرار می‌گیرد، بنابراین لوله به‌طور کامل پر جریان نخواهد بود و این نتیجه ممکن است معتبر نباشد.';
$ec_lang['hw_roughness']='ضریب Hazen-Williams، C';
$ec_lang['hw_note_1']='<dl><dt>این ماشین‌حساب تراز لولهٔ بین دو انتها را مدل نمی‌کند.</dt><dd>این ابزار فقط از ترازهای بالادست و پایین‌دستی که وارد می‌کنید استفاده می‌کند. اگر زمین در جایی بین این دو نقطه بالاتر از هر دو انتها بالا بیاید، فشار در آن نقطهٔ اوج پایین‌تر از هر فشار گزارش‌شده در اینجا خواهد بود. برای بررسی آن، ماشین‌حساب را دوباره برای طول از انتهای بالادست تا نقطهٔ اوج اجرا کنید.</dd><dd>هرجا خط فشار هیدرولیکی (HGL) پایین‌تر از لوله بیفتد، آب تحت فشار منفی قرار دارد. هوا از محلول خارج می‌شود، لولهٔ نازک‌جداره ممکن است فروبپاشد، و آب‌های زیرزمینی آلوده می‌توانند از محل اتصالات به داخل کشیده شوند. خط را همه‌جا زیر فشار مثبت نگه دارید و در هر نقطهٔ اوج نصب یک شیر هوا را در نظر بگیرید.</dd><dt>فشار بالادست یک شرط مرزی است که شما وارد می‌کنید.</dt><dd>آن را از یک فشارسنج، از تراز آب یک مخزن (ارتفاع آب بالای لوله)، یا از منحنی پمپ بخوانید. پمپ با افزایش دبی فشار کمتری تحویل می‌دهد، بنابراین نقطه‌ای از منحنی را استفاده کنید که با دبی واردشده در بالا مطابقت دارد.</dd><dt>ضرایب افت موضعی (جزئی) را خودتان جمع بزنید.</dt><dd>مقادیر K هر شیر، خم، سه‌راهی، کنتور و ورودی روی خط را جمع کنید و آن مجموع را وارد کنید. برای مقادیر معمول، پیوند این ورودی را دنبال کنید. در یک خط انتقال اصلی طولانی این افت‌ها در برابر اصطکاک ناچیز است، اما در لوله‌کشی کوتاه ایستگاه می‌تواند بیشتر افت را تشکیل دهد.</dd></dl>';
// Manning Irregular
$ec_lang['mi_menu']='کانال نامنظم Manning';
$ec_lang['mi_main_title']='ماشین‌حساب رایگان آنلاین کانال Manning با مقطع نامنظم';
$ec_lang['mi_main_desc']='ماشین‌حساب جریان یکنواخت کانال با مقطع نامنظم به روش Manning';
$ec_lang['mi_waterSurfaceElevation']='تراز سطح آب';
$ec_lang['mi_q_617']='<span class="ec-help" title="دبی مرکب Q با استفاده از n مرکب هر ناحیه طبق معادله ۶-۱۷ Chow، با فرض سرعت‌های برابر">Q <span class="ec-tip">?</span></span>';
$ec_lang['mi_xSecPoints']='نقاط مقطع عرضی';
$ec_lang['mi_groupPoint']='نقطه';
$ec_lang['mi_groupSegment']='بخش';
$ec_lang['mi_groupRegion']='ناحیه';
$ec_lang['mi_station']='ایستگاه';
$ec_lang['mi_elevation']='تراز';
$ec_lang['mi_n']='n';
$ec_lang['mi_is_bank']='R<sub>h</sub>, Q مرز ناحیه (کناره)';
$ec_lang['mi_tau']='برش کف τ';
$ec_lang['mi_t']='T';
$ec_lang['mi_pw']='P<sub>w</sub>';
$ec_lang['mi_a']='A';
$ec_lang['mi_rh']='R<sub>h</sub>';
$ec_lang['mi_n617']='n<br />مرکب';
$ec_lang['mi_v617']='v';
$ec_lang['mi_fr617']='Fr';
$ec_lang['mi_hv617']='h<sub>v</sub>';
$ec_lang['mi_q617']='Q';
$ec_lang['mi_notes_1_term']='n مرکب';
$ec_lang['mi_notes_1_def']='این ماشین‌حساب برای محاسبه n مرکب هر ناحیه، از راهنمای مرجع HEC-RAS و معادله ۶-۱۷ (نه ۶-۱۸) Chow 1959، صفحه ۱۳۶، پیروی می‌کند.';


$ec_lang['mi_notes_2_term']='پوشش سنگی';
$ec_lang['mi_notes_2_def']='برای طراحی پوشش سنگی از ماشین‌حساب کانال ذوزنقه‌ای Manning استفاده کنید. این ماشین‌حساب برای مقاطع طبیعی مناسب‌تر است.';
// Manning Pipe Flow
$ec_lang['mpf_main_menu']='جریان لوله Manning';
$ec_lang['mpf_main_title']='ماشین‌حساب رایگان آنلاین جریان لوله Manning';
$ec_lang['mpf_main_desc']='جریان یکنواخت لوله با فرمول Manning برای شیب و عمق مشخص';
$ec_lang['mpf_pipe_diameter']='قطر لوله، d<sub>0</sub>';
$ec_lang['mpf_manningRoughness']='ضریب زبری Manning، n';
$ec_lang['mpf_friction_slope']='<a target="_blank" href="../frictionslope.php">شیب اصطکاک، S<sub>f</sub></a><span class="ec-help" title="گاهی برابر شیب لوله. برای توضیحات روی پیوند کلیک کنید (فقط به انگلیسی)."><span class="ec-tip">?</span></span>';
$ec_lang['mpf_depth_ratio']='نسبت عمق جریان، y/d<sub>0</sub>';
$ec_lang['mpf_flow']='دبی، Q';
$ec_lang['mpf_flow_tip']='دبی و عمق برای لوله‌ای با طول بی‌نهایت محاسبه شده‌اند. برای رسیدن به این دبی در ورودی لوله ممکن است به عمق آب بالادست بیشتری نیاز باشد. برای جزئیات و مشاهده ویدیوی آموزشی به یادداشت‌های زیر مراجعه کنید.';
$ec_lang['mpf_velocity']='سرعت، v';
$ec_lang['mpf_velocity_head']='<span class="ec-help" title="انرژی جنبشی به صورت ارتفاع ستون آب، v²/2g">هد سرعت، h<sub>v</sub> <span class="ec-tip">?</span></span>';
$ec_lang['mpf_flow_area']='سطح مقطع جریان، A';
$ec_lang['mpf_pipe_area']='سطح مقطع لوله، A<sub>0</sub>';
$ec_lang['mpf_area_ratio']='نسبت سطح، A/A<sub>0</sub>';
$ec_lang['mpf_wetted_perimeter']='محیط تر، P<sub>w</sub>';
$ec_lang['mpf_hydraulic_radius']='شعاع هیدرولیکی، R<sub>h</sub>';
$ec_lang['mpf_top_width']='عرض سطح آب، T';
$ec_lang['mpf_froude_number']='عدد فرود، Fr';
$ec_lang['mpf_shear_stress']='تنش برشی متوسط، τ';
$ec_lang['mpf_full_flow']='دبی کامل، Q<sub>0</sub>';
$ec_lang['mpf_full_flow_ratio']='نسبت به دبی کامل، Q/Q<sub>0</sub>';
$ec_lang['mpf_note_1']='<dl><dt>این جریان و عمق داخل یک لوله <em>بی‌نهایت بلند</em> است.</dt><dd>برای هدایت جریان به داخل لوله ممکن است به عمق آب بالادست بیشتری نیاز باشد. حداقل ۱.۵ برابر هد سرعت را برای به‌دست آوردن عمق آب بالادست اضافه کنید یا <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">آموزش ۲ دقیقه‌ای من</a> را برای محاسبات استاندارد آب بالادست کالورت با استفاده از <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a>، برنامه رایگان کالورت اداره بزرگراه‌های فدرال آمریکا، ببینید.</dd>';
$ec_lang['mpf_sewer_ref']='<dl><dt>در حال طراحی فاضلاب بهداشتی هستید؟</dt><dd>جداول <a target="_blank" href="/sewslope.php">حداقل شیب فاضلاب</a> برای لوله‌های ۴ تا ۹۶ اینچ (۱۰۰ تا ۲۴۰۰ میلی‌متر)، ارائه‌شده به‌صورت متر بر متر، میلی‌متر بر متر و درصد، و مطالعه <a target="_blank" href="/peakfact.php">ضرایب اوج برای جریان‌های بسیار کم</a> را ببینید. هر دو سند مرجع فقط به زبان انگلیسی هستند.</dd></dl>';
$ec_lang['mpf_solver_enter_positive_q']='یک Q هدف مثبت وارد کنید.';
$ec_lang['mpf_solver_no_solution']='راه‌حلی وجود ندارد: Q از ظرفیت لوله در y/d0 = 93.8% بیشتر است (Qmax = {qmax} در واحدهای انتخابی).';
$ec_lang['mpf_solve_btn']='محاسبه';
$ec_lang['mpf_solve_for_flow']='برای دبی، Q =';
// Manning Pipe Head Loss. See mpf_ for missing text.
$ec_lang['mphl_main_menu']='افت هد لوله Manning';
$ec_lang['mphl_main_title']='ماشین‌حساب رایگان آنلاین افت هد لوله Manning';
$ec_lang['mphl_main_desc']='افت هد با فرمول Manning برای جریان کامل مشخص';
$ec_lang['mphl_pipe_length']='طول، L';
$ec_lang['mphl_area']='سطح مقطع، A';
$ec_lang['mphl_total_junction_k']='ضریب افت موضعی (جزئی)، k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_short']='ضریب افت، k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_tip']='ضریب افت موضعی، km. این افت‌ها در محل اتصال لوله‌ها، ورودی‌ها، خروجی‌ها، خم‌ها و شیرها رخ می‌دهند — واژهٔ «جزئی» که معمولاً برای این افت‌ها به کار می‌رود رایج است اما گمراه‌کننده؛ در یک خط لولهٔ کوتاه، این افت‌ها می‌توانند با افت اصطکاکی برابر شوند یا حتی از آن بیشتر شوند. مقادیر معمول k: ورودی تیز 0.5، هر خم 45 درجه 0.2–0.3، شیر دروازه‌ای (کاملاً باز) 0.1، شیر پروانه‌ای 0.2، خروجی (به مخزن یا جو) 1.0. برای به‌دست آوردن km کل، افت همهٔ اتصالات را جمع کنید. مقدار پیش‌فرض 2.0 فرض می‌کند یک ورودی، یک خروجی و دو خم 45 درجه وجود دارد.';
$ec_lang['mphl_friction_slope']='شیب اصطکاک';
$ec_lang['mphl_friction_loss']='افت اصطکاکی، h<sub>f</sub>';
$ec_lang['mphl_junction_loss']='افت موضعی (جزئی)، h<sub>m</sub>';
$ec_lang['mphl_total_loss']='افت کل، h<sub>L</sub>';
$ec_lang['mphl_egl_1']='خط انرژی پایین‌دست (EGL)';
$ec_lang['mphl_egl_2']='خط انرژی بالادست (EGL)';
$ec_lang['mphl_hgl_egl_tip']='این نتیجه ممکن است در جایی که لوله بالاتر از خط فشار هیدرولیکی می‌رود معتبر نباشد.';
$ec_lang['mphl_note_1']='<dl><dt>این ماشین‌حساب نیمرخ (پروفیل) لوله بین دو انتها را مدل‌سازی نمی‌کند.</dt><dd>اگر HGL در هر نقطه پایین‌تر از سقف لوله برود، ممکن است این محاسبه معتبر نباشد.</dd><dt>برای شرایط ورودی باز (کالورت)، بررسی شرایط کنترل ورودی ضروری است.</dt><dd>۱. HGL بالادست باید بالاتر از تراز جریان با عمق نرمال بالادست باشد (و بالاتر از خود لوله!).</dd><dd>۲. آب بالادست کالورت بهتر است با EGL بالادست نشان داده شود نه HGL بالادست.</dd><dd>۳. برای محاسبات ساده استاندارد آب بالادست کالورت با استفاده از <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a>، برنامه رایگان کالورت اداره بزرگراه‌های فدرال آمریکا، <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">آموزش ۲ دقیقه‌ای من</a> را ببینید.</dd><dd>۴. این صفحه فقط حالت کنترل خروجی را حل می‌کند: لوله‌ای که کاملاً پر جریان دارد و شرایط پایین‌دست تعیین‌کننده هد آن است. طراحی کالورت یعنی تصمیم‌گیری در مورد اینکه کنترل ورودی یا کنترل خروجی حاکم است، پس هر جا احتمال هرکدام وجود دارد از HY-8 استفاده کنید.</dd></dl>';
// Manning Trapezoid. See mpf_ for missing text.
$ec_lang['mtc_menu']='کانال ذوزنقه‌ای Manning';
$ec_lang['mtc_main_title']='ماشین‌حساب رایگان آنلاین کانال ذوزنقه‌ای با فرمول Manning';
$ec_lang['mtc_main_desc']='جریان یکنواخت کانال ذوزنقه‌ای با فرمول Manning در شیب و عمق معین';
$ec_lang['mtc_bottom_width']='عرض کف، b';
$ec_lang['mtc_side_slope_1']='شیب جانبی ۱، z<sub>1</sub> (افقی/عمودی)';
$ec_lang['mtc_side_slope_2']='شیب جانبی ۲، z<sub>2</sub> (افقی/عمودی)';
$ec_lang['mtc_channel_slope']='شیب کانال، S';
$ec_lang['mtc_flow_depth']='عمق جریان، y';
$ec_lang['mtc_bend_angle']='<a target="_blank" href="riprap-bend-angle.png">زاویه خمش، β</a><span class="ec-help" title="برای تعیین اندازه سنگ‌چین. برای مشاهده نمودار روی پیوند کلیک کنید."><span class="ec-tip">?</span></span>';
$ec_lang['mtc_sgrock']='<span class="ec-help" title="چگالی نسبت به آب. برای سنگ خردشده معمولاً ≈ ۲.۶۵.">چگالی نسبی سنگ، sg <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_in']='اندازه طراحی سنگ، D<sub>50</sub>';
$ec_lang['mtc_n_strickler']='n از روی اندازهٔ طراحی سنگ (روش Strickler)';
// Edited by TGH 2026-09-07
$ec_lang['mtc_n_blodgett']='n از روی اندازهٔ طراحی سنگ (روش Blodgett)';
$ec_lang['mtc_n_bathurst']='n از روی اندازهٔ طراحی سنگ (روش Bathurst)';
$ec_lang['mtc_n_pi']='n از روی اندازهٔ طراحی سنگ (روش P&I، Phillips & Ingersoll)';
$ec_lang['mtc_blodgett_v_bathurst']='Blodgett در برابر Bathurst';
$ec_lang['mtc_pi_range_check']='بررسی محدوده P&I';
$ec_lang['mtc_pi_ok']='d50 در محدوده P&I';
$ec_lang['mtc_pi_ok_tip']='0.28–0.36 فوت (Phillips & Ingersoll, 1998)';
$ec_lang['mtc_not_applicable']='قابل‌اجرا نیست';
$ec_lang['mtc_pi_out_of_range']='خارج از محدوده';
$ec_lang['mtc_pi_tip']='برون‌یابی خارج از محدودهٔ داده‌های 0.28–0.36 فوت که این معادله بر اساس آن‌ها به‌دست آمده — آن را یک بررسی تقریبی بدانید، نه مبنای طراحی';
$ec_lang['mtc_d50_bottom']='<span class="ec-help" title="بر اساس Isbash (1936) و شهرستان ماریکوپا، آریزونا، آمریکا.">اندازه سنگ زاویه‌دار مورد نیاز برای کف، D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z1']='<span class="ec-help" title="بر اساس Isbash (1936) و شهرستان ماریکوپا، آریزونا، آمریکا.">اندازه سنگ زاویه‌دار مورد نیاز برای شیب جانبی ۱، D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z2']='<span class="ec-help" title="بر اساس Isbash (1936) و شهرستان ماریکوپا، آریزونا، آمریکا.">اندازه سنگ زاویه‌دار مورد نیاز برای شیب جانبی ۲، D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
// Edited by TGH 2026-09-07
$ec_lang['mtc_d50_mra']='<span class="ec-help" title="بر اساس Maynord، Ruff و Abt (1989). در یک قوس، سنگ برای سرعتی معادل 4/3 سرعت متوسط اندازه‌گذاری می‌شود، بر اساس California Division of Highways (1970)؛ ضریب 1.5 خود Maynord برای کانال‌های طبیعی به کار می‌رود.">اندازه سنگ زاویه‌دار مورد نیاز، D<sub>50</sub> (Maynord, Ruff, and Abt 1989) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_searcy']='اندازه سنگ زاویه‌دار مورد نیاز، D<sub>50</sub> (Searcy 1967)';
$ec_lang['mtc_vel_ok']='سرعت برای فرض‌های جریان یکنواخت مناسب است.';
$ec_lang['mtc_vel_low']='سرعت پایین است؛ خطر رسوب‌گذاری وجود دارد.';
$ec_lang['mtc_vel_high']='سرعت بالا است و ممکن است واقع‌بینانه نباشد؛ فرسایش پوشش کانال، عمق اضافی در خم‌ها و افت انرژی در گسترش‌ها یا موانع را بررسی کنید.';
$ec_lang['mtc_iteration_tip']='یک گزینهٔ زبری (روش B/B یعنی Blodgett–Bathurst توصیه می‌شود) و یک گزینهٔ اندازهٔ سنگ (روش Isbash توصیه می‌شود) انتخاب کنید تا برای دبی هدف شما به‌طور خودکار به اندازهٔ سنگ یکنواخت تکرار شود. برای روش کامل به یادداشت‌های زیر مراجعه کنید. برای رد شدن از تکرار، مقدار زبری دلخواه خود را وارد کنید (برای راهنمایی روی پیوند کلیک کنید) و اندازهٔ سنگ را نادیده بگیرید.';
$ec_lang['mtc_note_1']='<dl><dt>تکرار خودکار طراحی اندازهٔ سنگ و زبری</dt><dd>یک گزینهٔ زبری (روش B/B یعنی Blodgett–Bathurst توصیه می‌شود) و یک گزینهٔ اندازهٔ سنگ طراحی (روش Isbash توصیه می‌شود) انتخاب کنید. عمق و ضریب ایمنی اندازهٔ سنگ را تنظیم کنید تا با یک اندازهٔ سنگ یکنواخت به دبی هدف خود برسید. هر بار که یک ورودی را تغییر می‌دهید، ماشین‌حساب این گام‌ها را تکرار می‌کند: 1. زبری از روی اندازهٔ سنگ طراحی محاسبه می‌شود. 2. مقدار زبری از روشی که انتخاب کرده‌اید در ورودی زبری کپی می‌شود. 3. دبی کانال و اندازهٔ سنگ موردنیاز محاسبه می‌شوند. 4. اندازهٔ سنگ طراحی تنظیم می‌شود. 5. گام‌ها تکرار می‌شوند تا خطای اندازهٔ سنگ طراحی بسیار کوچک شود.</dd><dt>ماشین‌حساب پایه (بدون تکرار)</dt><dd>مقدار زبری دلخواه خود را وارد کنید. ناحیهٔ ورودی اندازهٔ سنگ طراحی را نادیده بگیرید.</dd></dl>';
$ec_lang['mtc_note_2_term']='بررسی سرعت';
$ec_lang['mtc_note_2_def']='سرعت بالا نشان‌دهنده افت تراز زیادی است که چنین انرژی مخصوص بالایی ایجاد کرده است. این انرژی می‌تواند به‌سرعت در گسترش‌ها، خم‌ها یا موانع از بین برود. بررسی کنید که این وضعیت برای محل مورد نظر معقول است.';
$ec_lang['mtc_solver_no_solution']='با این ورودی‌های کانال، برای دبی Q مشخص هیچ جوابی یافت نشد.';
// Weir Flow Simple
$ec_lang['ws_main_menu']='جریان سرریز ساده';
$ec_lang['ws_main_title']='ماشین‌حساب رایگان آنلاین جریان سرریز تاج پهن ساده';
$ec_lang['ws_main_desc']='ماشین‌حساب جریان سرریز تاج پهن ساده';
$ec_lang['ws_weirLength']='طول سرریز، L';
$ec_lang['ws_headWaterHeight']='<span class="ec-help" title="انرژی به ازای واحد وزن آب — ارتفاع ستون آب، نه فشار">هد، h <span class="ec-tip">?</span></span>';
$ec_lang['ws_weirCoefficient']='ضریب سرریز، C<sub>w</sub>';
$ec_lang['ws_notes_heading']='یادداشت‌ها';
$ec_lang['ws_notes_we_term']='معادله سرریز';
// Weir Flow Irregular. See ws_ for missing text.
$ec_lang['wi_menu']='جریان سرریز با تاج نامنظم';
$ec_lang['wi_main_title']='ماشین‌حساب رایگان آنلاین جریان سرریز بخش‌بندی‌شده با تاج نامنظم و عمق متغیر';
$ec_lang['wi_main_desc']='ماشین‌حساب جریان سرریز با تاج نامنظم';
$ec_lang['wi_weirPoints']='نقاط سرریز';
$ec_lang['wi_pondingHeight']='ارتفاع آب پشت سرریز';
$ec_lang['wi_incrementalFlow']='دبی افزایشی';
$ec_lang['wi_cumulativeFlow']='دبی تجمعی';
$ec_lang['wi_notes_we_def']='q = اگر (length = 0) آنگاه 0 در غیر این صورت اگر (slope=0) آنگاه cw*length*d<sub>0</sub><sup>1.5</sup> در غیر این صورت cw/(2.5*slope) * (d<sub>0</sub><sup>2.5</sup> - d<sub>1</sub><sup>2.5</sup>) که در آن d<sub>1</sub> و d<sub>0</sub> همواره مثبت یا صفر هستند';
// Orifice Flow
$ec_lang['or_main_menu']='جریان دریچه';
$ec_lang['or_main_title']='ماشین‌حساب رایگان آنلاین جریان دریچه';
$ec_lang['or_main_desc']='جریان دریچه — آزاد یا مستغرق';
$ec_lang['or_shape_circular']='دایره‌ای';
$ec_lang['or_shape_rectangular']='مستطیلی';
$ec_lang['or_diameter']='<span class="ec-help" title="قطر برای دایره‌ای؛ ارتفاع برای مستطیلی">قطر یا ارتفاع، D <span class="ec-tip">?</span></span>';
$ec_lang['or_width']='<span class="ec-help" title="فقط برای دهانه‌های مستطیلی">عرض، W <span class="ec-tip">?</span></span>';
$ec_lang['or_invert']='<span class="ec-help" title="پایین‌ترین نقطه دهانه">تراز کف دهانه <span class="ec-tip">?</span></span>';
$ec_lang['or_hwe']='تراز آب بالادست';
$ec_lang['or_twe']='تراز آب پایین‌دست';
$ec_lang['or_cd']='ضریب تخلیه، C<sub>d</sub>';
$ec_lang['or_centroid_elev']='تراز مرکز ثقل';
$ec_lang['or_head']='<span class="ec-help" title="انرژی به ازای واحد وزن آب — ارتفاع ستون آب، نه فشار">هد مؤثر، h <span class="ec-tip">?</span></span>';
$ec_lang['or_area']='مساحت دهانه، A';
$ec_lang['or_regime']='بررسی رژیم دریچه';
$ec_lang['or_regime_valid']='خروج آزاد';
$ec_lang['or_regime_submerged']='دریچه مستغرق';
$ec_lang['or_regime_submerged_tip']='TWE بالاتر از مرکز ثقل — رژیم دریچه همچنان معتبر است';
$ec_lang['or_regime_warn']='خارج از رژیم دریچه';
$ec_lang['or_regime_warn_tip']='تراز آب بالادست پایین‌تر از تاج (بالاترین نقطه داخلی) دهانه است';
$ec_lang['or_regime_twe_above_hwe']='بررسی ورودی‌ها';
$ec_lang['or_regime_twe_above_hwe_tip']='تراز آب پایین‌دست (TWE) بالاتر از تراز آب بالادست (HWE) است';
$ec_lang['or_notes_1_term']='معادله دریچه';
$ec_lang['or_notes_1_def']='Q = C<sub>d</sub> × A × √(2gh). برای خروج آزاد: h = HWE − مرکز ثقل. برای جریان مستغرق (TWE بالاتر از کف): h = HWE − TWE.';
$ec_lang['or_notes_2_term']='رژیم دریچه';
$ec_lang['or_notes_2_def']='معادلات جریان دریچه زمانی اعمال می‌شوند که سطح آب بالادست بالاتر از تاج (بالای) دهانه باشد. وقتی آب بالادست پایین‌تر از تاج باشد، در عوض از معادله سرریز استفاده کنید.';
$ec_lang['or_notes_3_term']='ضریب تخلیه';
$ec_lang['or_notes_3_def']='C<sub>d</sub> برای دریچه‌های لبه تیز در حدود 0.60–0.65 است. ورودی‌های گرد یا داخل‌برآمده مقادیر متفاوتی دارند. برای راهنمایی به <a target="_blank" href="https://www.engineeringtoolbox.com/orifice-nozzle-venturi-d_590.html">Engineering Toolbox</a> یا راهنمای مرجع هیدرولیک HEC-RAS مراجعه کنید.';
$ec_lang['or_notes_4_term']='استغراق';
$ec_lang['or_notes_4_def']='وقتی TWE بالاتر از کف دهانه است، این ماشین‌حساب به‌طور خودکار معادله دریچه مستغرق را با h = HWE − TWE اعمال می‌کند. وقتی TWE در سطح کف یا پایین‌تر از آن باشد، خروج آزاد فرض می‌شود و h = HWE − مرکز ثقل.';
// Micro-Hydro Power
$ec_lang['mhp_main_menu']='توان میکرو-هیدرو';
$ec_lang['mhp_main_title']='ماشین‌حساب رایگان آنلاین توان میکرو-هیدرو';
$ec_lang['mhp_main_desc']='ماشین‌حساب توان خروجی میکرو-هیدرو جریان‌رودی';
$ec_lang['mhp_gross_head']='هد ناخالص، H<sub>gross</sub>';
$ec_lang['mhp_diameter']='<span class="ec-help" title="قطر لوله فشار (پنستاک)">قطر لوله فشار، D <span class="ec-tip">?</span></span>';
$ec_lang['mhp_efficiency']='راندمان نیروگاه، η (0–1)';
$ec_lang['mhp_vel_check']='بررسی سرعت';
$ec_lang['mhp_hl_check']='بررسی افت هد';
$ec_lang['mhp_hnet']='هد خالص، H<sub>net</sub>';
$ec_lang['mhp_power']='توان خروجی، P';
$ec_lang['mhp_annual_kwh']='P به‌صورت انرژی سالانه';
$ec_lang['mhp_vel_low']='سرعت پایین — خطر رسوب‌گذاری و ورود هوا.';
$ec_lang['mhp_vel_high']='سرعت بالا — افت‌های انتقالی، انرژی موجود و ضربه قوچ را بررسی کنید.';
$ec_lang['mhp_vel_ok_short']='خوب';
$ec_lang['mhp_vel_high_short']='بالا';
$ec_lang['mhp_vel_low_short']='پایین';
$ec_lang['mhp_vel_ok_tip']='سرعت در محدوده کارآمد برای طراحی لوله فشار (پنستاک) قرار دارد.';
$ec_lang['mhp_hl_ok_tip']='افت هد کمتر از 10٪ هد ناخالص است. این اندازهٔ لوله مقرون‌به‌صرفه است.';
$ec_lang['mhp_hl_warn_tip']='افت هد بیش از 10٪ هد ناخالص است. لولهٔ بزرگ‌تری را در نظر بگیرید.';
$ec_lang['mhp_hl_bad_tip']='افت هد بیش از 20٪ هد ناخالص است. اندازهٔ لوله را تغییر دهید.';
$ec_lang['mhp_notes_1_term']='افت هد';
$ec_lang['mhp_notes_1_def']='افت کل لوله فشار (پنستاک) h<sub>L</sub> = h<sub>f</sub> + h<sub>m</sub>، که در آن h<sub>f</sub> = f(L/D)(v²/2g) افت اصطکاک Darcy-Weisbach است و h<sub>m</sub> = k<sub>m</sub>·v²/2g شامل ورودی، خم‌ها و شیرآلات می‌شود. هد خالص H<sub>net</sub> = H<sub>gross</sub> − h<sub>L</sub> است.';
$ec_lang['mhp_notes_2_term']='سرعت';
$ec_lang['mhp_notes_2_def']='بررسی کنید که سرعت جریان برای افت ارتفاع موجود و هزینه لوله مناسب باشد. سرعت بسیار پایین می‌تواند نشانه بزرگ بودن بیش‌ازحد قطر لوله باشد؛ سرعت بسیار بالا می‌تواند افت اصطکاک و خطر ضربه قوچ را افزایش دهد.';
$ec_lang['mhp_notes_3_term']='هدف افت هد';
$ec_lang['mhp_notes_3_def']='افت‌های لولهٔ فشار (پنستاک) کمتر از ۱۰٪ هد ناخالص معمولاً از نظر اقتصادی مقرون‌به‌صرفه است. سازش بهینه میان هزینهٔ لوله و توان ازدست‌رفته اغلب حدود ۴ تا ۶ درصد است، جایی که قیمت برق در انتهای بالای بازه است.';
$ec_lang['mhp_notes_6_term']='راندمان';
$ec_lang['mhp_notes_6_def']='راندمان معمول نیروگاه η برای توربین‌های Pelton و جریان متقاطع رایج در میکرو-هیدرو بین 0.70 تا 0.85 است. برای نخستین برآورد محافظه‌کارانه از 0.75 استفاده کنید.';
$ec_lang['mhp_notes_7_term']='انرژی سالانه';
$ec_lang['mhp_notes_7_def']='انرژی سالانه بر اساس عملکرد پیوسته با جریان کامل (8760 ساعت در سال) محاسبه می‌شود. تولید واقعی به دلیل تغییرات فصلی جریان، زمان توقف برای تعمیر و نگهداری، و ضریب بار کمتر خواهد بود.';

// Orifice Drain Time
$ec_lang['odt_main_menu']='زمان تخلیه استخر & مخزن';
$ec_lang['odt_main_title']='ماشین‌حساب رایگان آنلاین زمان تخلیه استخر، حوضچه و مخزن (دریچه)';
$ec_lang['odt_main_desc']='زمان تخلیه استخر، حوضچه یا مخزن — خروجی دریچه، روش حجم مخروطی';
$ec_lang['odt_h1_elev']='تراز سطح آب اولیه';
$ec_lang['odt_a1']='مساحت اولیه، A<sub>1</sub>';
$ec_lang['odt_h2_elev']='تراز سطح آب نهایی';
$ec_lang['odt_a0']='مساحت در تراز دریچه، A<sub>0</sub>';
$ec_lang['odt_a_ending']='<span class="ec-help" title="درون‌یابی‌شده از مدل مخروطی در تراز نهایی">مساحت نهایی، A<sub>2</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_h2_check']='بررسی تراز نهایی';
$ec_lang['odt_h2_ok']='تراز نهایی بالاتر از تاج دریچه';
$ec_lang['odt_h2_warn']='تراز نهایی در سطح یا پایین‌تر از تاج دریچه';
$ec_lang['odt_h2_warn_tip']='تاج دریچه = مرکز ثقل + D/2';
$ec_lang['odt_d']='<span class="ec-help" title="قطر (برای دایره‌ای) یا ارتفاع (برای مستطیلی)">قطر دریچه D <span class="ec-tip">?</span></span>';
$ec_lang['odt_w']='<span class="ec-help" title="فقط برای مستطیلی">عرض دریچه، W <span class="ec-tip">?</span></span>';
$ec_lang['odt_t_sec']='زمان تخلیه (s)';
$ec_lang['odt_t_min']='زمان تخلیه (min)';
$ec_lang['odt_t_hr']='زمان تخلیه (hr)';
$ec_lang['odt_t_day']='زمان تخلیه (days)';
$ec_lang['odt_notes_1_term']='فرمول';
$ec_lang['odt_notes_1_def']='t = √H<sub>1</sub> / (C<sub>d</sub> A<sub>or</sub> √(2g)) × (2A<sub>x</sub>/5 + 8√(A<sub>x</sub>A<sub>0</sub>)/15 + 16A<sub>0</sub>/15) زمان تخلیه از هد H تا دریچه را می‌دهد. زمان تخلیه = t(H<sub>1</sub>,A<sub>1</sub>,A<sub>0</sub>) − t(H<sub>2</sub>,A<sub>2</sub>,A<sub>0</sub>)، که H<sub>1</sub> = تراز اولیه − تراز دریچه، H<sub>2</sub> = تراز نهایی − تراز دریچه.';
$ec_lang['odt_notes_2_term']='روش';
$ec_lang['odt_notes_2_def']='روش حجم مخروطی استخر یا حوضچه را به صورت یک مقطع مخروطی بین مساحت اولیه A<sub>1</sub> در سطح آب اولیه و مساحت A<sub>0</sub> در تراز مرکز ثقل دریچه مدل می‌کند. A<sub>2</sub>، مساحت استخر در تراز نهایی، از A<sub>1</sub> و A<sub>0</sub> با استفاده از مدل مقطع مخروطی درون‌یابی می‌شود. زمان تخلیه از تراز اولیه تا نهایی برابر است با زمان تخلیه کل از H<sub>1</sub> تا دریچه منهای زمان تخلیه باقی‌مانده از H<sub>2</sub> تا دریچه.';
$ec_lang['odt_h1']='<span class="ec-help" title="تراز سطح آب اولیه منهای تراز مرکز ثقل دریچه">هد اولیه، H<sub>1</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_q_max']='حداکثر دبی، Q<sub>max</sub>';
$ec_lang['odt_vol']='حجم تخلیه‌شده';
$ec_lang['odt_sketch_start']='شروع';
$ec_lang['odt_sketch_end']='پایان';
// Contact us.

// Irrigation
// Drip / Sprinkler Application Rate
$ec_lang['ip_se']='فاصله قطره‌چکان، S<sub>e</sub>';
$ec_lang['ip_sl']='فاصله جانبی، S<sub>l</sub>';
$ec_lang['ip_n_e']='تعداد قطره‌چکان در هر جانبی، n<sub>e</sub>';
$ec_lang['ip_n_l']='تعداد جانبی در هر ناحیه، n<sub>l</sub>';
$ec_lang['ip_d']='عمق کاربرد هدف، d';
$ec_lang['ip_a_e']='مساحت به ازای هر قطره‌چکان، A<sub>e</sub>';
$ec_lang['ip_pr']='نرخ کاربرد، PR';
$ec_lang['ip_q_lat']='دبی هر جانبی، Q<sub>lat</sub>';
$ec_lang['ip_q_sys']='دبی ناحیه، Q<sub>zone</sub>';
$ec_lang['ip_t_run']='مدت آبیاری (ساعت)';
// Canal Seepage / Conveyance Efficiency. Prefix cs_.
$ec_lang['cs_main_menu']='نفوذ کانال';
$ec_lang['cs_main_title']='ماشین‌حساب رایگان آنلاین تلفات نفوذ کانال و راندمان انتقال';
$ec_lang['cs_main_desc']='تلفات نفوذ کانال و راندمان انتقال — روش دبی ورودی-خروجی';
$ec_lang['cs_Q_in']='دبی ورودی، Q<sub>in</sub>';
$ec_lang['cs_Q_out']='دبی خروجی، Q<sub>out</sub>';
$ec_lang['cs_L']='طول مسیر، L';
$ec_lang['cs_Q_loss']='نرخ تلفات نفوذ، Q<sub>loss</sub>';
$ec_lang['cs_loss_check']='بررسی اندازه‌گیری';
$ec_lang['cs_pct_loss']='کسر تلف‌شده';
$ec_lang['cs_Ec']='راندمان انتقال، E<sub>c</sub>';
$ec_lang['cs_Ec_check']='رتبه راندمان';
$ec_lang['cs_Vol_day']='حجم روزانه تلف‌شده';
$ec_lang['cs_Vol_year']='حجم سالانه تلف‌شده';
$ec_lang['cs_Q_loss_per_L']='تلفات در واحد طول، Q<sub>loss</sub>/L';
$ec_lang['cs_water_value']='ارزش آب';
$ec_lang['cs_lining_cost']='هزینه آسترکاری';
$ec_lang['cs_Ec_target']='<span class="ec-help" title="هدف راندمان انتقال پس از آسترکاری؛ کسری بین 0 تا 1">هدف آسترکاری، E<sub>c,target</sub> <span class="ec-tip">?</span></span>';
$ec_lang['cs_lining_area']='سطح آستر، L × P<sub>w</sub>';
$ec_lang['cs_annual_value_lost']='ارزش سالانه تلف‌شده';
$ec_lang['cs_annual_value_recovered']='ارزش سالانه بازیافتی';
$ec_lang['cs_lining_total_cost']='هزینه کل آسترکاری';
$ec_lang['cs_payback_years']='<span class="ec-help" title="بازگشت سرمایه ساده = هزینه کل آسترکاری ÷ ارزش سالانه بازیافتی">دوره بازگشت سرمایه <span class="ec-tip">?</span></span>';
$ec_lang['cs_loss_positive']='Q<sub>in</sub> > Q<sub>out</sub> — نفوذ شناسایی شد';
$ec_lang['cs_loss_zero']='Q<sub>in</sub> = Q<sub>out</sub> — تلفات قابل اندازه‌گیری وجود ندارد';
$ec_lang['cs_loss_negative']='Q<sub>out</sub> > Q<sub>in</sub> — اندازه‌گیری‌ها را بررسی کنید';
$ec_lang['cs_Ec_good']='خوب — E<sub>c</sub> ≥ 80%';
$ec_lang['cs_Ec_fair']='متوسط — E<sub>c</sub> 60–80%';
$ec_lang['cs_Ec_poor']='ضعیف — E<sub>c</sub> < 60%';
$ec_lang['cs_notes_1_def']='روش دبی ورودی-خروجی، نفوذ را با اندازه‌گیری جریان در ابتدا و انتهای یک مسیر کانال برآورد می‌کند: Q<sub>loss</sub> = Q<sub>in</sub> − Q<sub>out</sub>. راندمان انتقال E<sub>c</sub> = Q<sub>out</sub> / Q<sub>in</sub>. حجم سالانه بر این فرض است که کانال به‌طور پیوسته با جریان کامل کار می‌کند؛ تلفات واقعی برای کانال‌های فصلی یا با جریان جزئی کمتر است.';
$ec_lang['cs_notes_2_term']='رتبه‌های راندمان';
$ec_lang['cs_notes_2_def']='کانال‌های خاکی معمولی بدون آستر: E<sub>c</sub> = 60–80%. کانال‌های خاکی با نگهداری خوب: 75–85%. کانال‌های آسترشده با بتن: 90–98%. تلفات نفوذ بیش از 30٪ دبی ورودی اغلب سرمایه‌گذاری در آسترکاری را توجیه می‌کند. (USBR، FAO)';
$ec_lang['cs_notes_3_term']='بازگشت سرمایه آسترکاری';
$ec_lang['cs_notes_3_def']='ارزش آب و هزینه آسترکاری را در هر واحد پولی یکسان وارد کنید. سطح آستر = طول مسیر × محیط تر — محیط تر مقطع کانال در عمق جریان اندازه‌گیری‌شده (عرض کف به‌علاوه هر دو شیب تر). ارزش سالانه بازیافتی بر این فرض است که کانال آسترشده به‌طور پیوسته به E<sub>c</sub> هدف دست می‌یابد. بازگشت سرمایه واقعی برای کانال‌های فصلی یا در صورتی که آسترکاری به راندمان هدف نرسد، طولانی‌تر خواهد بود.';
$ec_lang['cs_notes_4_def']='USBR <em>Water Measurement Manual</em>، ویرایش سوم (2001). FAO Irrigation and Drainage Paper 57 (1999).';
// About
$ec_lang['about_main_menu']='درباره';
$ec_lang['install_main_menu']='نصب';
$ec_lang['install_main_title']='نصب EngCalcs';
$ec_lang['install_main_desc']='برای استفاده آفلاین به دستگاه خود اضافه کنید';
$ec_lang['install_intro']='EngCalcs یک اپلیکیشن وب پیشرو (PWA) است. پس از نصب، همهٔ ماشین‌حساب‌ها به‌طور کامل و بدون نیاز به اتصال اینترنت کار می‌کنند.';
$ec_lang['install_android_heading']='اندروید (کروم)';
$ec_lang['install_android_steps_html']='<li>یکی از صفحات ماشین‌حساب را در کروم باز کنید.</li><li>روی دکمهٔ <strong>⬇ نصب</strong> در نوار بالای صفحه ضربه بزنید، یا روی منوی مرورگر (⋮) ضربه بزنید و <strong>افزودن به صفحهٔ اصلی</strong> را انتخاب کنید.</li><li>در پنجرهٔ ظاهرشده روی <strong>نصب</strong> ضربه بزنید.</li><li>EngCalcs روی صفحهٔ اصلی گوشی شما ظاهر می‌شود و به‌صورت آفلاین کار می‌کند.</li>';
$ec_lang['install_now_btn']='⬇ اکنون نصب کنید';
$ec_lang['install_prompt_unavailable']='پنجرهٔ نصب در دسترس نیست — به‌جای آن از منوی مرورگر خود استفاده کنید.';
$ec_lang['install_ios_heading']='iOS (سافاری)';
$ec_lang['install_ios_steps_html']='<li>یکی از صفحات ماشین‌حساب را در سافاری باز کنید.</li><li>روی دکمهٔ <strong>اشتراک‌گذاری</strong> (مربع با فلش رو به بالا) ضربه بزنید.</li><li>پایین بروید و روی <strong>افزودن به صفحهٔ اصلی</strong> ضربه بزنید.</li><li>روی <strong>افزودن</strong> ضربه بزنید. EngCalcs روی صفحهٔ اصلی شما ظاهر می‌شود.</li>';
$ec_lang['install_ios_note']='در iOS، نصب همیشه از طریق منوی اشتراک‌گذاری انجام می‌شود — هیچ پنجرهٔ نصب خودکاری وجود ندارد.';
$ec_lang['install_desktop_heading']='رایانه (کروم / اج)';
// Edited by TGH 2026-09-07
$ec_lang['install_desktop_steps_html']='<li>یکی از صفحات ماشین‌حساب را باز کنید.</li><li>روی <strong>نماد نصب</strong> (⊕ یا نماد رایانه) در نوار آدرس مرورگر کلیک کنید، یا منوی مرورگر را باز کرده و <strong>نصب EngCalcs…</strong> را انتخاب کنید.</li><li>روی <strong>نصب</strong> کلیک کنید. EngCalcs در یک پنجرهٔ مستقل باز می‌شود.</li>';
$ec_lang['install_firefox_heading']='فایرفاکس / سایر مرورگرها';
$ec_lang['install_firefox_body']='اگر مرورگر گزینهٔ نصب ارائه نمی‌کند، ماشین‌حساب‌ها را مانند همیشه در مرورگر استفاده کنید. پس از نخستین بازدید، صفحات برای استفادهٔ آفلاین به‌طور خودکار در حافظهٔ نهان ذخیره می‌شوند. فایرفاکس روی رایانهٔ رومیزی حالت رایج است.';
$ec_lang['install_cached_heading']='چه چیزهایی ذخیره می‌شوند';
$ec_lang['install_cached_body']='در اولین نصب EngCalcs، تمام صفحات ماشین‌حساب و فایل‌های پشتیبان آن‌ها (اسکریپت‌ها، استایل‌ها) به‌طور خودکار روی دستگاه شما ذخیره می‌شوند. پس از آن، همه‌چیز بدون نیاز به اتصال اینترنت کار می‌کند. انتخاب زبان شما از آخرین بازدید آنلاینتان به خاطر سپرده می‌شود.';
$ec_lang['contact_main_menu']='تماس';
$ec_lang['about_main_title']='درباره ماشین‌حساب‌های مهندسی HawsEDC';
$ec_lang['about_main_desc']='مأموریت، نرم‌افزار آزاد و مشارکت';
// Edited by TGH 2026-09-07
$ec_lang['about_body_html']='<h3>مأموریت</h3><p>ماشین‌حساب‌های مهندسی HawsEDC برای خدمت به مهندسان و کارگران میدانی در سراسر جهان وجود دارند — به‌ویژه کسانی که در مناطق کم‌آب، کم‌منبع یا محروم کار می‌کنند. این ابزارها بخشی از یک مأموریت انسان‌دوستانه گسترده‌تر هستند: به هر انسانی به عملی‌ترین و مؤثرترین شکل ممکن بگویند <a target="_blank" href="https://tomsthird.blogspot.com/2026/10/why-engineering-calculator-needs-to.html">که برای همیشه دوست‌داشتنی و عزیز است، چیزی برای ترسیدن ندارد و قرار نیست همه چیز را خراب کند</a>.</p><p>ماشین‌حساب‌ها وسیله‌اند. مقصد، دنیایی عاری از رنج است.</p><h3>پروانهٔ نرم‌افزار آزاد و متن‌باز</h3><p>تمام کد تحت <a target="_blank" href="https://www.gnu.org/licenses/gpl-3.0.html">پروانه عمومی همگانی GNU نسخه ۳.۰ یا بالاتر</a> منتشر شده است — آزاد به معنای واقعی آزادی. می‌توانید کد را با همان شرایط استفاده، مطالعه، تغییر و بازتوزیع کنید.</p><p>وب‌سایتی که آن را عرضه می‌کند امروز و از سال ۲۰۱۰ رایگان عرضه می‌شود؛ اگر روزی نتواند، نرم‌افزار همچنان از آنِ شماست تا اجرایش کنید.</p><p>Copyright © 2009–2026 Thomas Gail Haws.</p><h3>کد منبع</h3><p>کد منبع کامل به‌صورت عمومی در GitHub در دسترس است:</p><p><a target="_blank" href="https://github.com/hawstom/engcalcs">github.com/hawstom/engcalcs</a></p><p>می‌توانید کد را مرور کنید، مشکلات را گزارش دهید یا مخزن را فورک کنید.</p><h3>مشارکت</h3><p>هر کمکی خوش‌آمد است. <a href="contact.php">با Tom Haws تماس بگیرید</a>.</p><ul><li><strong>ترجمه‌ها:</strong> واژه‌بندی بهتر پیشنهاد دهید. زبانی را بهبود دهید یا اضافه کنید.</li><li><strong>گزارش اشکالات:</strong> از فرم بازخورد در هر صفحه ماشین‌حساب استفاده کنید، یا مشکلی را در GitHub ثبت کنید.</li><li><strong>ماشین‌حساب‌های جدید:</strong> ایده‌هایی برای ابزارهای مهندسی هیدرولیک که به کارگران میدانی و متخصصان آبیاری خدمت می‌کنند، به‌ویژه خوش‌آمدند.</li><li><strong>میزبانی:</strong> اگر می‌توانید این ماشین‌حساب‌ها را برای منطقه‌ای با اتصال محدود آینه‌سازی کنید، لطفاً با من تماس بگیرید.</li></ul><h3>استفادهٔ آفلاین</h3><p>هر ماشین‌حساب را یک بار هنگام اتصال به اینترنت باز کنید تا همهٔ آن‌ها وقتی متصل نیستید هم کار کنند: مرورگر شما کل مجموعه را در حین کار ذخیره می‌کند. سازوکار آن یک <strong>برنامهٔ وب پیشرو (PWA)</strong> است. پس از آن، همهٔ ماشین‌حساب‌ها بدون اینترنت کار می‌کنند — نیازی به اینترنت نیست.</p><p>در Android یا iOS، از گزینهٔ «افزودن به صفحهٔ اصلی» مرورگر خود برای نصب EngCalcs به‌عنوان یک برنامه روی دستگاهتان استفاده کنید. در رایانهٔ رومیزی، آیکون نصب را در نوار آدرس مرورگر خود بیابید.</p><p>همچنین می‌توانید هر ماشین‌حساب را با استفاده از منوی «ذخیره به‌عنوان…» مرورگر خود برای استفادهٔ آفلاین یک‌باره ذخیره کنید.</p><h3>تماس</h3><p>Tom Haws، مهندس هیدرولیک و بنیان‌گذار این ماشین‌حساب‌ها.<br />از فرم بازخورد در هر صفحه ماشین‌حساب استفاده کنید، یا به کد منبع در <a target="_blank" href="https://github.com/hawstom/engcalcs">GitHub</a> دسترسی پیدا کنید.</p>';
$ec_lang['contactSendMessage']='پیام برای Tom Haws ارسال کنید';
$ec_lang['contactYourName']='نام شما:';
$ec_lang['contactYourEmail']='آدرس ایمیل شما:';
$ec_lang['contactSubject']='موضوع:';
$ec_lang['contact_message']='پیام:';
$ec_lang['contactSpamPrefix']='پنج به‌علاوه یک برابر است با';
$ec_lang['contactSpamPostfix']='(لطفاً آن را به‌صورت حروف بنویسید. 1=یک 2=دو 3=سه 4=چهار 5=پنج 6=شش 7=هفت +=به‌علاوه 5+1=6)';
$ec_lang['contactSubmitButton']='ارسال پیام';
$ec_lang['contact_success']='تشکر می‌کنم که وقت گذاشتید برای نوشتن.';
// Rock Chute Design (Robinson, Rice & Kadavy 1998). Prefix rc_.
$ec_lang['rc_main_menu']='طراحی آبراه تند سنگچین (Robinson)';
$ec_lang['rc_main_title']='ماشین‌حساب رایگان آنلاین طراحی آبراه تند سنگچین — Robinson (1998)';
$ec_lang['rc_main_desc']='تعیین اندازه سنگ‌چین آبراه تند — Robinson, Rice & Kadavy (1998)';
$ec_lang['rc_S0']='شیب بستر آبراه، S<sub>0</sub>';
$ec_lang['rc_qt']='<span class="ec-help" title="جریان به ازای هر واحد عرض در ورودی آبراه تند سنگچین. برای کانالی با عرض کف B و دبی کل Q، از q_t = Q / B استفاده کنید.">دبی واحد کل، q<sub>t</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_np']='تخلخل سنگ‌چین، n<sub>p</sub>';
$ec_lang['rc_sg']='<span class="ec-help" title="چگالی نسبت به آب. گرانیت یا بازالت خردشده معمولی ≈ 2.65. محدوده معتبر Robinson: 2.54 تا 2.82.">چگالی نسبی سنگ، sg <span class="ec-tip">?</span></span>';
$ec_lang['rc_SD']='<span class="ec-help" title="انحراف معیار دانه‌بندی. سنگ یکنواخت ≈ 1.25. محدوده معتبر Robinson: 1.15 تا 1.47.">دانه‌بندی SD = D<sub>84.1</sub>/D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_yn']='<span class="ec-help" title="آبگیری (Hp > yn) مطلوب است، زیرا فرسایش بالادست را کاهش می‌دهد. (USDA)">عمق نرمال در کانال ورودی، y<sub>n</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_D50']='<span class="ec-help" title="معادله 1 (S0 < 0.10) یا معادله 2 (0.10-0.40). محدوده معتبر: D50 بین 15 تا 278 میلی‌متر، S0 بین 0.02 تا 0.40. خارج از این محدوده: مقادیر برون‌یابی‌شده.">قطر میانه سنگ مورد نیاز، D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_eq_used']='معادله به‌کاررفته';
$ec_lang['rc_sg_check']='بررسی چگالی نسبی';
$ec_lang['rc_SD_check']='بررسی دانه‌بندی SD';
$ec_lang['rc_sg_ok']='sg در محدوده معتبر است';
$ec_lang['rc_sg_ok_tip']='2.54–2.82 (Robinson)';
$ec_lang['rc_sg_low']='sg پایین‌تر از محدوده Robinson';
$ec_lang['rc_sg_high']='sg بالاتر از محدوده Robinson';
$ec_lang['rc_sg_high_tip']='محدوده معتبر: 2.54–2.82';
$ec_lang['rc_SD_ok']='SD در محدوده معتبر است';
$ec_lang['rc_SD_ok_tip']='1.15–1.47 (Robinson)';
$ec_lang['rc_SD_low']='SD پایین‌تر از محدوده Robinson';
$ec_lang['rc_SD_high']='SD بالاتر از محدوده Robinson';
$ec_lang['rc_SD_high_tip']='محدوده معتبر: 1.15–1.47';
$ec_lang['rc_layer']='ضخامت لایه سنگ (2 × D<sub>50</sub>)';
$ec_lang['rc_crest_radius']='شعاع منحنی تاج فوقانی (40 × D<sub>50</sub>)';
$ec_lang['rc_crest_length']='طول قوس منحنی تاج فوقانی';
$ec_lang['rc_apron_length']='<span class="ec-help" title="برای پشتیبانی سازه‌ای سنگ‌های آبراه لازم است. “حداقل پساب حاصل از بازه خروجی و مقاومت کانال پایین‌دست، برای اطمینان از پایداری سنگ‌چین در بازه خروجی کافی است.” (Robinson)">طول پاشنه خروجی (15 × D<sub>50</sub>) <span class="ec-tip">?</span></span>';
$ec_lang['rc_n_chute']='ضریب زبری Manning در آبراه، n';
$ec_lang['rc_Vm']='<span class="ec-help" title="بخشی از qt که از منافذ سنگ عبور می‌کند. باقی‌مانده (qs) روی سطح جریان می‌یابد. مقدار پیش‌فرض np = 0.45 برای سنگ خردشده زاویه‌دار است.">سرعت درون لایه سنگی، V<sub>m</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_qm']='دبی واحد درون لایه سنگی، q<sub>m</sub>';
$ec_lang['rc_qs']='دبی واحد سطحی، q<sub>s</sub> (q<sub>t</sub> − q<sub>m</sub>)';
$ec_lang['rc_d']='عمق جریان بالای سطح سنگ‌چین، d';
$ec_lang['rc_Hp']='<span class="ec-help" title="آبگیری (Hp > yn) مطلوب است، زیرا فرسایش بالادست را کاهش می‌دهد. (USDA)">هد سرریز ورودی، H<sub>p</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_ponding_check']='بررسی آبگیری ورودی';
$ec_lang['rc_pond_ok']='H<sub>p</sub> > y<sub>n</sub> — آبگیری در بالادست';
$ec_lang['rc_pond_ok_tip']='آبگیری در بالادست ورودی آبراهه شیب‌دار مطلوب است؛ فرسایش بالادست را کاهش می‌دهد. (USDA)';
$ec_lang['rc_pond_warn']='H<sub>p</sub> ≤ y<sub>n</sub> — بدون آبگیری — احتمال فرسایش در ورودی';
$ec_lang['rc_pond_warn_tip']='آبگیری در بالادست ورودی آبراه وجود ندارد؛ ممکن است فرسایش در بالادست رخ دهد. (USDA)';
$ec_lang['rc_eq1']='معادله 1 (S<sub>0</sub> < 0.10) — شیب ملایم';
$ec_lang['rc_eq2']='معادله 2 (0.10 ≤ S<sub>0</sub> ≤ 0.40) — شیب تند';
$ec_lang['rc_eq_warn_low']='S<sub>0</sub> < 0.02 — پایین‌تر از محدوده اعتبارسنجی Robinson';
$ec_lang['rc_eq_warn_high']='S<sub>0</sub> > 0.40 — بالاتر از محدوده اعتبارسنجی Robinson';
$ec_lang['rc_notes_1_term']='معادلات تعیین اندازه سنگ';
$ec_lang['rc_notes_1_def']='Robinson, Rice & Kadavy (1998) دو معادلهٔ تجربی برای اندازهٔ میانهٔ سنگ‌چین D<sub>50</sub> بر پایهٔ شیب کانال و دبی واحد توسعه دادند. معادلهٔ 1 برای شیب‌های ملایم (S<sub>0</sub> < 0.10) به کار می‌رود؛ معادلهٔ 2 برای شیب‌های تند (0.10 ≤ S<sub>0</sub> ≤ 0.40) به کار می‌رود. هر دو معادله به q<sub>t</sub> بر حسب m²/s نیاز دارند و D<sub>50</sub> را بر حسب mm برمی‌گردانند. بازهٔ اعتبارسنجی‌شده 0.02 ≤ S<sub>0</sub> ≤ 0.40 است.';
$ec_lang['rc_notes_2_term']='دبی واحد';
$ec_lang['rc_notes_2_def']='q<sub>t</sub> دبی واحد کل در تاج آبراه است (دبی کل به ازای هر واحد عرض). برای کانالی با عرض کف B که دبی کل Q را حمل می‌کند، می‌توان q<sub>t</sub> ≈ Q / B را تقریب زد، یا آن را از شرط عمق بحرانی در ورودی آبراه محاسبه کرد.';
$ec_lang['rc_notes_3_term']='جریان درون لایه سنگی';
$ec_lang['rc_notes_3_def']='بخشی از جریان کل از میان منافذ سنگ‌چین عبور می‌کند (جریان درون لایه، q<sub>m</sub>)؛ باقی‌مانده روی سطح سنگ جریان می‌یابد (q<sub>s</sub> = q<sub>t</sub> − q<sub>m</sub>). عمق جریان d از معادله Manning اعمال‌شده بر جریان سطحی q<sub>s</sub> با استفاده از زبری آبراه n محاسبه می‌شود. تخلخل پیش‌فرض n<sub>p</sub> = 0.45 برای سنگ خردشده زاویه‌دار معمول است.';
$ec_lang['rc_notes_5_term']='محدوده معتبر اندازه سنگ';
$ec_lang['rc_notes_5_def']='این معادلات با استفاده از محدوده D<sub>50</sub> از 15 میلی‌متر تا 278 میلی‌متر توسعه یافته‌اند. نتایج خارج از این محدوده برون‌یابی‌شده هستند و باید همراه با قضاوت مهندسی اضافی به‌کار روند.';
$ec_lang['rc_notes_6_term']='تراز پاشنه خروجی';
$ec_lang['rc_notes_6_def']='تراز روی سنگ‌چین در بازه خروجی باید برابر یا پایین‌تر از تراز بستر کانال پایین‌دست باشد. در غیر این صورت، سنگ‌های خروجی ناپایدار خواهند بود.';

$ec_lang['rc_notes_7_def']='هنگامی که عمق نرمال در کانال ورودی کمتر از هد سرریز (H<sub>p</sub>) مورد نیاز برای عبور q<sub>t</sub> باشد، جریان محدود یا آبگیری در بالادست ورودی آبراه رخ می‌دهد. این وضعیت عموماً قابل‌قبول است — آبگیری سرعت را کاهش می‌دهد و از فرسایش در بالادست جلوگیری می‌کند. برای بررسی: از یک ماشین‌حساب جریان سرریز برای یافتن H<sub>p</sub> با q<sub>t</sub> و عرض تاج داده‌شده استفاده کنید و آن را با عمق نرمال کانال ورودی مقایسه کنید. اگر H<sub>p</sub> از عمق نرمال بیشتر شود، آبگیری رخ خواهد داد.';
$ec_lang['rc_notes_4_term']='مرجع';
$ec_lang['rc_notes_4_def']='Robinson, K.M., Rice, C.E., and Kadavy, K.C. (1998). “<a target="_blank" href="https://www.fs.usda.gov/biology/nsaec/fishxing/fplibrary/Robinson_1998_Design_of_Rock_Chutes.pdf">Design of rock chutes</a>.” <em>Transactions of the ASAE</em>, 41(3), 621–626. USDA ARS همچنین یک <a target="_blank" href="https://data.nal.usda.gov/dataset/rock-chute-design">صفحه گسترده Excel</a> بر پایه همین روش منتشر کرده است.';
// Sketch labels
$ec_lang['rc_sketch_filter']='فیلتر';
$ec_lang['rc_sketch_top_crest_curve']='منحنی تاج فوقانی';
$ec_lang['rc_sketch_outlet_apron']='پاشنه خروجی';
$ec_lang['rc_sketch_radius']='شعاع';
// Irrigation Pressure Calculator (branch pipe-network pressure/DU estimate). Prefix ip_.
$ec_lang['ip_main_menu']='فشار آبیاری';
$ec_lang['ip_main_title']='ماشین‌حساب رایگان آنلاین فشار آبیاری و یکنواختی توزیع';
$ec_lang['ip_main_desc']='آزمایش فشار شاخه و برآورد یکنواختی';
$ec_lang['ip_h_supply']='فشار تامین';
$ec_lang['ip_elev_supply']='تراز تامین، z<sub>supply</sub>';
$ec_lang['ip_q_design']='دبی طراحی قطره‌چکان، q<sub>design</sub>';
$ec_lang['ip_h_design']='فشار طراحی قطره‌چکان';
$ec_lang['ip_x']='<span class="ec-help" title="0.5 برای قطره‌چکان‌های استاندارد غیرجبران‌کننده؛ نزدیک به 0 برای قطره‌چکان‌های جبران‌کننده فشار">توان تخلیه قطره‌چکان، x <span class="ec-tip">?</span></span>';
$ec_lang['ip_reach_table_heading']='مسیر آزمایش';
$ec_lang['ip_group_reach']='بخش';
$ec_lang['ip_group_upstream']='بالادست';
$ec_lang['ip_group_downstream']='پایین‌دست';
$ec_lang['ip_group_loss']='تلفات';
$ec_lang['ip_is_lateral']='<span class="ec-help" title="انتخاب‌شده: این بخش قسمتی از جانبی آزمایش است که قطره‌چکان‌های آن به‌طور جداگانه آب برمی‌دارند. انتخاب‌نشده: این بخش یک خط اصلی است که فقط جریان را به جانبی‌های خارج از مسیر آزمایش منتقل می‌کند.">جانبی <span class="ec-tip">?</span></span>';
$ec_lang['ip_count']='<span class="ec-help" title="ردیف‌های جانبی: فقط قطره‌چکان‌های همین بخش. ردیف‌های خط اصلی: مجموع قطره‌چکان‌های جانبی‌های دیگری غیر از این که از این بخش منشعب می‌شوند. برای بخشی از خط اصلی که به جانبی آزمایش می‌رسد، این عدد شامل هر جانبی فراتر از آن نقطه در امتداد خط اصلی یا هم‌گره با آن (مانند جانبی سمت مقابل) نیز می‌شود — جریان آن‌ها نیز از همین بخش عبور می‌کند.">قطره‌چکان‌ها <span class="ec-tip">?</span></span>';
$ec_lang['ip_length']='L';
$ec_lang['ip_diameter']='D';
$ec_lang['ip_roughness']='e';
$ec_lang['ip_elev_ds']='<span class="ec-help" title="تراز انتهای پایین‌دست این بخش. در ردیف‌های میانی اختیاری است (در صورت خالی گذاشتن، به‌طور پیش‌فرض صاف / برابر با گره بالادست فرض می‌شود). در ردیف آخر الزامی است: این مقدار تراز آخرین قطره‌چکان است که مستقیماً فشار تامین موردنیاز را تعیین می‌کند.">تراز پایین‌دست <span class="ec-tip">?</span></span>';
$ec_lang['ip_elev_ds_missing_warn']='تراز آخرین قطره‌چکان (ردیف آخر) خالی گذاشته شد و به‌طور پیش‌فرض صاف در نظر گرفته شد — برای نتیجه دقیق آن را وارد کنید';
$ec_lang['ip_press']='فشار';
$ec_lang['ip_hf']='h<sub>f</sub>';
$ec_lang['ip_hm']='h<sub>m</sub>';
$ec_lang['ip_hl']='<span class="ec-help" title="تلفات کل بخش، h_f + h_m">h<sub>L</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_pressure_warn']='فشار پایین/منفی — بررسی کنید که شرایط زیرجوی (فشار کمتر از یک اتمسفر) رخ نداده باشد';
$ec_lang['ip_pressure_warn_short']='پایین';
$ec_lang['ip_pressure_high']='مکان‌های با فشار بالا به کاهش فشار نیاز دارند';
$ec_lang['ip_pressure_high_short']='بالا';
$ec_lang['ip_max_head']='حداکثر فشار مجاز لوله';
$ec_lang['ip_max_head_tip']='خطوطی که فشار آن‌ها از این مقدار بیشتر شود علامت‌گذاری می‌شوند. برای رد شدن از بررسی فشار بالا، این فیلد را خالی بگذارید.';
$ec_lang['ip_h_far']='فشار آخرین قطره‌چکان';
$ec_lang['ip_q_supply']='<span class="ec-help" title="فقط جریان واردشده به مسیر آزمایش مدل‌شده — برای کل ناحیه/سیستم، به Q_zone در بخش طراحی کاربرد در زیر مراجعه کنید.">دبی تامین مسیر آزمایش، Q<sub>supply</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_critical']='دبی آخرین قطره‌چکان، q<sub>last</sub>';
$ec_lang['ip_q_avg_lateral']='دبی متوسط قطره‌چکان (جانبی آزمایش)، q<sub>avg</sub>';
$ec_lang['ip_dp_avg']='<span class="ec-help" title="اینکه یک جانبی معمولی/میانگین را چقدر بالاتر (یا پایین‌تر) از این جانبی آزمایش برآورد می‌کنید. جانبی آزمایش عمداً بدترین حالت فرض شده است، بنابراین میانگین خودِ آن کمتر از میانگین واقعی مزرعه است — اگر این مقدار صفر بماند، بررسی یکنواختی و اعداد طراحی کاربرد در زیر از میانگین خودِ جانبی آزمایش (که احتمالاً خوش‌بینانه است) بدون اصلاح استفاده می‌کنند.">برآورد اختلاف فشار، میانگین در برابر جانبی آزمایش <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_avg_field']='<span class="ec-help" title="q_avg_lateral که در فشار هر ردیف جانبی به‌علاوه اختلاف فشار واردشده در بالا دوباره محاسبه شده است — تلاشی برای اصلاح این واقعیت که جانبی آزمایش بدترین حالت فرض شده و نه یک نمونه معرف. هم بررسی یکنواختی و هم بخش طراحی کاربرد در زیر را تغذیه می‌کند.">برآورد دبی متوسط قطره‌چکان در مزرعه، q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_du_estimate']='<span class="ec-help" title="دبی محاسبه‌شده آخرین قطره‌چکان تقسیم بر دبی متوسط برآوردشده قطره‌چکان در مزرعه — این تقریبی از یکنواختی توزیع استاندارد ربع پایین (میانگین گروه پایین ÷ میانگین کل جامعه) است؛ اما از یک نمونه کوچک مدل‌شده و اصلاحی برآوردشده توسط کاربر به‌دست می‌آید، نه از یک نمونه آماری کامل مزرعه. مقادیر برابر یا بیشتر از 1 ممکن و معتبرند: تنها به این معناست که فشار آخرین قطره‌چکان برابر یا بالاتر از میانگین برآوردی مزرعه است، پس قطره‌چکان دیگری نقطه کمترین فشار است. این می‌تواند به این دلیل باشد که آخرین قطره‌چکان در زمین پست‌تری قرار دارد یا برآورد اختلاف فشار خیلی کوچک است.">بررسی یکنواختی، q<sub>last</sub>/q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_worst_case_warn']='فشار قطره‌چکان آزمایش برابر یا بیشتر از فشار تامین است. این احتمالاً بدترین‌حالت قطره‌چکان نیست، یا می‌توان قطر لوله‌ها را کوچک‌تر کرد.';
$ec_lang['ip_q_ratio']='<span class="ec-help" title="این با تقریب ما از معیار استاندارد یکنواختی متفاوت است.">دبی آخرین قطره‌چکان ÷ دبی طراحی، q<sub>last</sub>/q<sub>design</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_no_solution']='بدون راه‌حل: فشار تامین موردنیاز از فشار تامین واردشده بیشتر است. فشار تامین را افزایش دهید، تقاضا را کاهش دهید، یا از لوله بزرگ‌تری استفاده کنید.';
$ec_lang['ip_notes_1_def']='فشار آخرین (دورترین) قطره‌چکان را حدس می‌زند، سپس خط انرژی را بخش به بخش به سمت تامین بازمی‌گرداند و در این مسیر تلفات اصطکاکی و موضعی را می‌افزاید. تراز و هد سرعت در هر گره کم می‌شود تا فشار واقعی در آنجا گزارش شود. فشار حدسی انتهای دور (با روش دوبخشی) تنظیم می‌شود تا فشار تامین موردنیاز محاسبه‌شده با فشار تامین واردشده برابر شود — همان مسئله حلقه‌بسته‌ای که حل‌کننده جریان لوله در ماشین‌حساب جریان لوله Manning به آن می‌پردازد، با این تفاوت که در اینجا به یک شبکه شاخه‌ای بسط داده شده است.';
$ec_lang['ip_notes_2_term']='بخش‌های خط اصلی در برابر جانبی';
$ec_lang['ip_notes_2_def']='هر ردیف یک بخش در طول تنها مسیر هیدرولیکی بدترین حالت (مسیر آزمایش) از تامین تا آخرین قطره‌چکان است. یک بخش خط اصلی فقط جریان را به جانبی‌های خارج از مسیر آزمایش منتقل می‌کند، بنابراین برداشت آن یک ضرب ساده است (دبی طراحی × تعداد کل قطره‌چکان‌های آن بخش) — بدون حساسیت به فشار موضعی. خط اصلی یک لوله تنه مشترک است، بنابراین بخشی از خط اصلی که به جانبی آزمایش می‌رسد باید نه‌تنها جانبی‌های بین دو انتهای خودش، بلکه هر جانبی دیگری که پایین‌تر در امتداد خط اصلی از آن نقطه قرار دارد یا در همان اتصال مشترک است (مانند جانبی سمت مقابل) را نیز شامل شود — جریان آن‌ها پیش از انشعاب از همین بخش عبور می‌کند، صرف‌نظر از اینکه در جای دیگری این جدول ظاهر شوند یا نه. یک بخش جانبی، قسمتی از خودِ جانبی آزمایش است: تخلیه قطره‌چکان از روی فشار واقعی محلی با q = k·H<sup>x</sup> محاسبه می‌شود و تلفات اصطکاکی با ضریب F(n) کریستیانسن کاهش می‌یابد تا کاهش جریان ناشی از برداشت آب هر قطره‌چکان در آن بخش را لحاظ کند.';
$ec_lang['ip_notes_3_term']='محدودیت‌ها';
$ec_lang['ip_notes_3_def']='این ابزار یک فشار تامین ثابت (بدون منحنی پمپ)، تنها یک مسیر آزمایش (نه کل مزرعه)، و یک منحنی قطره‌چکان دو-پارامتری (توان را نزدیک 0 تنظیم کنید تا قطره‌چکان جبران‌کننده فشار تقریب زده شود) را مدل می‌کند. دو نسبت یکنواختی متفاوت، عمداً جدا از هم گزارش می‌شوند: q<sub>last</sub>/q<sub>avg,field</sub> تقریبی از یکنواختی توزیع استاندارد ربع پایین (میانگین گروه پایین ÷ میانگین کل جامعه) است؛ اما این از یک نمونه کوچک مدل‌شده و اصلاحی برآوردشده توسط کاربر به‌دست می‌آید، نه از نمونه آماری استاندارد کل مزرعه. همچنین، جانبی آزمایش عمداً بدترین حالت فرض شده است، بنابراین میانگین خام و اصلاح‌نشده آن، میانگین واقعی مزرعه را کمتر از واقع نشان می‌دهد و یکنواختی را بهتر از آنچه هست جلوه می‌دهد؛ ورودی اختلاف فشار دقیقاً برای جبران این اریبی وجود دارد. مقادیر یکنواختی برابر یا بیشتر از 1 همچنان ممکن است: تنها به این معناست که فشار آخرین قطره‌چکان برابر یا بالاتر از میانگین برآوردی مزرعه است، پس قطره‌چکان دیگری نقطه کمترین فشار است. این می‌تواند به این دلیل باشد که آخرین قطره‌چکان در زمین پست‌تری قرار دارد یا برآورد اختلاف فشار خیلی کوچک است. q<sub>last</sub>/q<sub>design</sub> بررسی دیگری، غیرمرتبط با یکنواختی، در برابر دبی نامی سازنده است — برای شناسایی فشار بیش‌ازحد یا کمتر از حد سیستم به‌طور کلی مفید است، اما بررسی جداگانه‌ای است که باید در کنار عدد یکنواختی خوانده شود، زیرا دبی طراحی/نامی مستقل از میانگین واقعی فشار کارکرد سیستم است.';
$ec_lang['ip_notes_4_def']='Christiansen, J.E. (1942). “Irrigation by sprinkling.” California Agricultural Experiment Station Bulletin 670. استانداردهای ASAE/ASABE برای طراحی آبیاری قطره‌ای از همین روش تلفات اصطکاکی چندخروجی استفاده می‌کنند.';
$ec_lang['ip_notes_5_term']='طراحی کاربرد';
$ec_lang['ip_notes_5_def']='نرخ کاربرد و جریان سیستم/ناحیه از دبی متوسط برآوردشده قطره‌چکان در مزرعه (q<sub>avg,field</sub> — میانگین خودِ جانبی آزمایش که با برآورد اختلاف فشار واردشده اصلاح شده) استفاده می‌کنند، نه از نرخی حدسی: PR = q<sub>avg,field</sub> / A<sub>e</sub>، که با مقدار اصلاح‌شده مدل تغذیه می‌شود. فاصله‌گذاری و تعداد جانبی/قطره‌چکان در کل سیستم، ورودی‌های جداگانه‌ای در اینجا هستند، زیرا مسیر آزمایش فقط یک شاخه بدترین‌حالت را مدل می‌کند، نه هر جانبی موجود در مزرعه را.';



// --- Branched Pipe Network (bpn_) --- English source ---
$ec_lang['bpn_main_menu']='شبکه لوله انشعابی';
$ec_lang['bpn_main_title']='ماشین‌حساب رایگان آنلاین فشار شبکه لوله انشعابی (بدون حلقه)';
$ec_lang['bpn_main_desc']='دبی و فشار شبکه لوله انشعابی (درخت‌مانند)';
// Edited by TGH 2026-09-07
$ec_lang['bpn_h_source_tip']='هد استاتیک تأمین: هد منبع در دبی صفر. سطح آب مخزن یا تانک بالاتر از تراز تأمین، یا هد قطع پمپ. برای تعریف منحنی پمپ یا تأمین متغیر، نقاط تأمین 2 و 3 را نیز وارد کنید؛ ابزار هد را در دبی طراحی می‌خواند.';
$ec_lang['bpn_elev_source']='تراز تأمین';
$ec_lang['bpn_q_total']='دبی کل';
$ec_lang['bpn_q_total_tip']='دبی کل خروجی از منبع (مجموع همه مصارف در شبکه).';
$ec_lang['bpn_p_min']='کمترین فشار';
$ec_lang['bpn_p_min_tip']='کمترین فشار پایین‌دست در سراسر شبکه؛ نقطه بحرانی تحویل آب.';
$ec_lang['bpn_method']='روش اصطکاک';
$ec_lang['bpn_method_hw']='Hazen-Williams';
$ec_lang['bpn_method_dw']='Darcy-Weisbach';
$ec_lang['bpn_method_manning']='Manning';
$ec_lang['bpn_line_table_heading']='خطوط لوله';
$ec_lang['bpn_id_tip']='نام این خط لوله. خطوط دیگر در ستون بالادست به آن ارجاع می‌دهند.';
$ec_lang['bpn_upstream']='شناسه بالادست';
// Edited by TGH 2026-09-07
$ec_lang['bpn_upstream_tip']='شناسه خطی که این خط را تغذیه می‌کند. برای پیروی از خط دقیقاً بالای آن (یک خط لوله سری ساده) خالی بگذارید. برای انشعاب از خط دیگری، شناسه آن را اینجا وارد کنید.';
$ec_lang['bpn_roughness_tip']='زبری لوله برای روش اصطکاک انتخاب‌شده: n مانینگ، C هیزن-ویلیامز، یا ارتفاع زبری دارسی-وایسباخ e (یک طول). لولهٔ پلاستیکی صاف معمول: n حدود 0.009، C حدود 150، e حدود 0.0015 میلی‌متر.';
$ec_lang['bpn_demand']='مصرف';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_tip']='دبی ثابت تحویلی در انتهای پایین‌دست این خط.';
$ec_lang['bpn_demand_mult']='ضریب مصرف';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_mult_tip']='این ضریب، دبی مصرف همهٔ خطوط را هم‌زمان مقیاس می‌کند؛ برای اجرای ساعت اوج مصرف یا رشد آینده به کار می‌رود. برای دبی‌های مصرف همان‌طور که وارد شده‌اند، از عدد 1 استفاده کنید.';
$ec_lang['bpn_elev_down']='تراز پ‌د';
// Edited by TGH 2026-09-07
$ec_lang['bpn_q_line']='دبی خط';
$ec_lang['bpn_q_line_tip']='دبی کل حمل‌شده توسط این خط: مصرف خودش به‌علاوه هر مصرف پایین‌دستی که تغذیه می‌کند.';
$ec_lang['bpn_p_down']='فشار پ‌د';
// Edited by TGH 2026-09-07
// Edited by TGH 2026-09-07
$ec_lang['bpn_p_down_tip']='هد فشار مانومتری در گره پایین‌دست این خط. مقدار منفی (علامت‌گذاری‌شده) یعنی فشار زیر جو؛ طراحی را بررسی کنید.';
$ec_lang['bpn_sketch_heading']='نمودار شبکه';
$ec_lang['bpn_source_label']='منبع';
$ec_lang['bpn_line_problem']='این خط به منبع متصل نیست: به شناسه‌ای بالادست ناشناخته اشاره می‌کند، به خودش ارجاع می‌دهد، شناسه‌ای را که خط دیگری از پیش به کار برده تکرار می‌کند، یا حلقه‌ای تشکیل می‌دهد. خطوطی که متصل نیستند حل‌نشده باقی می‌مانند.';
$ec_lang['bpn_bad_id_short']='شناسهٔ نامعتبر';


$ec_lang['bpn_pressure_warn']='فشار کم/منفی؛ شرایط زیر جو را بررسی کنید';
$ec_lang['bpn_pressure_warn_short']='کم';
$ec_lang['bpn_notes_1_term']='به‌طور پیش‌فرض سری، انشعاب در صورت نیاز';
// Edited by TGH 2026-09-07
$ec_lang['bpn_notes_1_def']='اگر شناسهٔ بالادست خالی بماند، خط به‌عنوان یک خط لولهٔ سری، خط بالای خود را دنبال می‌کند. برای انشعاب از یک خط بالادست، شناسهٔ آن را وارد کنید. پیش‌فرض یک خط لولهٔ سری است؛ درخت فقط در جایی تشکیل می‌شود که انشعابی وارد شده باشد.';
$ec_lang['bpn_notes_2_term']='فقط شبکه‌های انشعابی، بدون حلقه';
$ec_lang['bpn_notes_2_def']='هر خط دقیقاً یک خط بالادست دارد (یک درخت). این ابزار شبکه‌های حلقه‌دار را حل نمی‌کند، زیرا آن‌ها به روش‌های تکراری (EPANET یا مشابه) نیاز دارند. چون شبکه حلقه ندارد، پاسخ مستقیم و دقیق است.';
$ec_lang['bpn_notes_3_term']='بدون کنترل‌های فعال فشار';
$ec_lang['bpn_notes_3_def']='می‌توانید یک شیر افت موضعی ثابت (یک مقدار k) اضافه کنید، اما نه شیرهای کاهنده یا نگه‌دارنده فشار (PRV/PSV). وضعیت باز/بسته آن‌ها به دبی و فشار بستگی دارد که تکرار محاسبات را الزامی می‌کند.';
$ec_lang['bpn_supply2_q']='دبی تأمین 2';
$ec_lang['bpn_supply2_h']='هد تأمین 2';
$ec_lang['bpn_supply3_q']='دبی تأمین 3';
$ec_lang['bpn_supply3_h']='هد تأمین 3';
$ec_lang['bpn_supply_pt_tip']='نقاط اختیاری منحنی تأمین 2 و 3. برای مدل‌سازی یک پمپ، یا هر منبعی که با افزایش تحویل دبی، هدش افت می‌کند، برای هر نقطه یک دبی و هد وارد کنید؛ ابزار هد را در دبی طراحی می‌خواند. نقطه 1 در بالا، هد استاتیک در دبی صفر است. برای هد ثابت مخزن، 2 و 3 را خالی بگذارید.';
$ec_lang['bpn_h_supply']='هد تأمین';
$ec_lang['bpn_h_supply_tip']='هد منبع در دبی طراحی، خوانده‌شده از منحنی تأمین. وقتی منحنی صاف باشد (یک مخزن)، برابر با هد منبع واردشده است.';
$ec_lang['bpn_supply1_h']='هد استاتیک تأمین';
$ec_lang['lpn_main_menu']='شبکه آبرسانی';
$ec_lang['lpn_main_title']='مدل‌سازی رایگان آنلاین شبکهٔ توزیع آب با حل‌کنندهٔ EPANET';
$ec_lang['lpn_main_desc']='تحلیل شبکه آبرسانی: رسم شبکه لوله حلقوی یا وارد کردن فایل‌های EPANET';
$ec_lang['lpn_title_units']='واحدهای {units}';
$ec_lang['lpn_tool_select']='انتخاب';
$ec_lang['lpn_tool_add_junction']='گره';
$ec_lang['lpn_tool_add_reservoir']='مخزن';
// A TANK is a separate asset from a reservoir (ROADMAP Task 248, 2026-08-14), not a
// reservoir with a level typed into it. A reservoir never runs down; a tank does. A
// steady-state solve cannot tell them apart, which is exactly why the two need different
// names on screen -- the difference is in what happens next, not in this instant.
$ec_lang['lpn_tool_add_tank']='تانک';
$ec_lang['lpn_tool_add_pipe']='لوله';
$ec_lang['lpn_tool_add_pump']='پمپ';
// A VALVE is a LINK, like a pipe and a pump -- it sits in the line between two nodes, not on a
// node (ROADMAP Task 248 phase 2, 2026-08-14). Four types are offered and the page names each one
// by what it does as well as by the abbreviation an engineer already knows, because the letters
// alone teach nobody and the words alone are longer than a modeller wants to read every time.
$ec_lang['lpn_tool_add_valve']='شیر';
$ec_lang['lpn_tool_add_text']='متن';
// Junction and Pipe (Task 719): Tom's WaterCAD command, a junction, a pipe, a junction, a pipe, until Escape.
$ec_lang['lpn_tool_add_chain']='زنجیرهٔ گره و لوله';
$ec_lang['lpn_tool_vertices']='رأس‌ها';
// ---- CUSTOMERS: metered demands, lumped at the nearest node (ROADMAP Task 247) ----
// **THE FEATURE IS CALLED CUSTOMER AND NOTHING A PERSON READS SAYS METER** (Tom, 2026-09-18:
// *"This feature's name is Customer"*, and *"we are changing 'Meter' to 'Customer' all over in
// the interface"*). The key names still say meter and that is deliberate: renaming 26 translated
// files buys nothing a reader can see. A Customer is OURS -- EPANET has no such object, so there
// is no industry term to defer to. Everything hydraulic in these strings is EPANET's own word all
// the same -- demand, junction, pipe -- because inventing language an engineer does not recognise
// has been struck here three times. "Station along the pipe" is the survey word for a distance
// measured along a route, which is what it is.
$ec_lang['lpn_tool_add_meter']='مشترک';
$ec_lang['lpn_tool_add_meter_tip']='نقطهٔ مشترک را مشخص کنید، سپس اتصال آن را: یک اتصال یا گره. مصرفی که به مشترک می‌دهید به گرهٔ نزدیک‌ترین انتهای آن اتصال افزوده می‌شود.';
$ec_lang['lpn_mode_add_meter']='مشترک: مشخص کنید مشترک کجاست، سپس لوله یا گرهای را که به آن خدمت می‌دهد انتخاب کنید. یا برای لغو از Esc استفاده کنید.';
$ec_lang['lpn_pane_tab_customers']='مشترک‌ها';
// The Shape table (Task 779). Closed is a polygon's closure, not a pipe's or valve's status, so it
// is a key of its own and not lpn_field_closed: many languages use different words for the two.
// Points is the column of the Shape's points, "Shape S1, point 2" in lpn_snap_shape_point.
$ec_lang['lpn_pane_tab_shapes']='شکل‌ها';
$ec_lang['lpn_pane_shape_closed']='بسته';
$ec_lang['lpn_pane_shape_points']='نقطه‌ها';
$ec_lang['lpn_customer_heading']='مشترک {id}';
// ROADMAP Task 247. lpn_field_account and lpn_field_account_tip were DELETED 2026-09-19 (Tom:
// "Didn't I say to trash Account number since they can just make a Custom property for that or
// anything else?" and "Since Customer is a pseudo-node, what if we provide existing properties like
// Description and Tag instead of Account number? Then we aren't inventing something, and we incur no
// language debt."). A customer now carries lpn_field_desc and lpn_field_tag, the two identity
// strings every node and link already uses. Do not re-add an account key: a utility that wants a
// field of its own name makes a custom property.
$ec_lang['lpn_field_meter_demand']='مصرف هر انشعاب';
$ec_lang['lpn_field_meter_count']='شمار انشعاب‌ها';
$ec_lang['lpn_field_meter_total']='مجموع مصرف';
$ec_lang['lpn_field_meter_total_tip']='مجموعی که به گرهٔ نام‌برده در زیر افزوده می‌شود.';
$ec_lang['lpn_field_meter_pipe']='المان متصل';
$ec_lang['lpn_field_meter_pipe_suggest']='نزدیک‌ترین المان {id} است. برای وصل کردن این مشترک به آن، شناسهٔ آن را اینجا وارد کنید.';
// Task 247, Tom, 2026-09-25: a service connected exactly to a node reads as a node, never as a
// pipe at station 0 or 100. Shown in place of lpn_field_meter_pipe/station/offset, never beside
// them (renderCustomerFields()).
$ec_lang['lpn_field_meter_node']='متصل به';
$ec_lang['lpn_field_meter_node_tip']='گره‌ای که این مشترک به آن متصل است. نقطهٔ اتصال را روی یک لوله بکشید تا در عوض از ایستگاهی در امتداد آن لوله خدمت بگیرد.';
$ec_lang['lpn_meter_pipe_unknown']='هیچ‌چیز در این پروژه {id} نام ندارد، پس مشترک همان‌جا که بود باقی ماند.';
// ROADMAP Task 247. A customer's demand follows a pattern exactly as a junction's does, so the
// heading is the junction's own whole label reused and only the tip is new: what it says that the
// junction's does not is that the number the pattern multiplies is the TOTAL, count included.
$ec_lang['lpn_meter_pattern_unknown']='هیچ الگویی در این پروژه {id} نام ندارد، پس مشترک همان‌طور که بود باقی ماند.';
$ec_lang['lpn_meter_placed']='مشترک {id} افزوده شد. توضیح و مصرف آن را در جدول مشترک‌ها وارد کنید، یا آن را در حالت انتخاب، انتخاب کنید تا جعبهٔ ویژگی‌هایش باز شود.';
$ec_lang['lpn_field_meter_pipe_tip']='المانی که انشعاب این مشترک به آن وصل است. برای تغییر آن، شناسهٔ المان دیگری را اینجا یا در جدول مشترک‌ها وارد کنید، یا نقطهٔ اتصال را به المان دیگری بکشید.';
$ec_lang['lpn_field_meter_station']='موقعیت در امتداد لوله (٪)';
$ec_lang['lpn_field_meter_station_tip']='انشعاب چقدر در امتداد لوله وصل می‌شود، به‌صورت درصدی از لوله از گرهٔ نخست آن تا گرهٔ دوم. 0 در یک انتها و 100 در انتهای دیگر است. دایرهٔ روی لوله همین کار را با اشاره‌گر انجام می‌دهد.';
$ec_lang['lpn_field_meter_offset']='فاصله از لوله';
$ec_lang['lpn_field_meter_offset_tip']='مثبت یعنی سمت راست لوله، هنگام نگاه از گرهٔ نخست آن به گرهٔ دوم. وارد کردن مقدار در اینجا می‌تواند مشترک را به سمت دیگر خط اصلی ببرد، و همیشه انشعاب را بر خط اصلی عمود می‌کند.';
$ec_lang['lpn_field_meter_lumped']='افزوده‌شده به گره';
$ec_lang['lpn_field_meter_lumped_tip']='نزدیک‌ترین گره؛ مصرف‌های این مشترک آنجا افزوده می‌شود.';
$ec_lang['lpn_node_customers']='مصرف‌های مشترکان';
$ec_lang['lpn_node_customers_tip']='فهرست مشترکانی که اینجا افزوده شده‌اند، زیرا این نزدیک‌ترین گرهٔ آن‌ها بود. مصرف مشترک‌ها افزون بر مصرف‌های دیگر فهرست‌شده در اینجاست. یک مشترک همان‌جا که روی نقشه قرار دارد یا در جدول مشترک‌ها ویرایش می‌شود.';
$ec_lang['lpn_node_customers_sum']='{total} {unit} از مشترک‌ها ({n})';
$ec_lang['lpn_customer_detached']='⚠ این مشترک به هیچ لوله‌ای وصل نیست، پس مصرف آن در پاسخ‌ها نیست. آن را حذف کنید، یا لوله‌ای بکشید و مشترک را روی آن ببرید.';
$ec_lang['lpn_customer_fixed_head']='⚠ انتهای نزدیک آن لوله سطح آب ثابتی دارد، پس این مصرف روی شبیه‌سازی اثر نمی‌گذارد.';
$ec_lang['lpn_customer_node_inactive']='این مشترک به گرهٔ متصل است که در این سناریو غیرفعال است، پس مصرف آن در حل شبکه نیست.';
$ec_lang['lpn_customer_detached_count']='مشترک‌های بدون اتصال به لوله ({n}). مصرف آن‌ها به‌حساب نمی‌آید.';
$ec_lang['lpn_meter_pick_pipe']='اکنون لوله یا گرهای را که به این مشترک خدمت می‌دهد انتخاب کنید. مشترک همان‌جا که گذاشتید می‌ماند. برای لغو Escape را بزنید.';
$ec_lang['lpn_inp_export_flat_customers']='یک فایل EPANET مشترک ندارد. مصرف مشترک‌های این پروژه ({n}) به‌صورت یک سطر مصرف روی گرهای که هر مشترک به آن اختصاص یافته نوشته می‌شود، و با تگ مشترک نام‌گذاری می‌شود. فایل خود مشترک را ثبت نمی‌کند: مکان آن، لوله‌ای که به آن خدمت می‌دهد، جایی از آن لوله که انشعاب وصل می‌شود، یا اینکه چند انشعاب را نمایندگی می‌کند. این اطلاعات در پروژه می‌مانند؛ برای نگه داشتن آن‌ها فایل پروژه را ذخیره کنید.';

$ec_lang['lpn_area_hint_window_start']='یک گوشهٔ پنجره را مشخص کنید.';
$ec_lang['lpn_area_hint_window_go']='برای پایان دادن، گوشهٔ مقابل را مشخص کنید.';
$ec_lang['lpn_area_hint_lasso_start']='برای آغاز طرح، یک نقطه مشخص کنید.';
$ec_lang['lpn_area_hint_lasso_go']='برای ترسیم طرح، حرکت دهید. برای پایان دادن، آخرین نقطه را مشخص کنید.';
$ec_lang['lpn_area_hint_polygon_start']='نخستین گوشهٔ ناحیهٔ چندضلعی را مشخص کنید. برای پایان دادن دوبار کلیک کنید.';
$ec_lang['lpn_area_hint_polygon_go']='هر گوشه را مشخص کنید. برای پایان دادن، روی آخرین گوشه دوبار کلیک کنید.';
// Tom, 2026-09-08, his own sentence: *"Hold Shift during selection to preserve the existing
// selection set and toggle (add/remove) affected assets."* Reworded so "toggle" needs no gloss.
$ec_lang['lpn_area_hint_shift']='هنگام انتخاب، کلید Shift را نگه دارید تا انتخاب موجود ادامه یابد و آنچه انتخاب می‌کنید افزوده یا حذف (تغییر وضعیت) شود.';
// On a finger a window or a lasso is press, drag, lift (Tom, 2026-09-08); the polygon keeps its
// taps and its own two sentences above.
$ec_lang['lpn_area_hint_touch_start']='روی نقشه فشار دهید و دور آنچه می‌خواهید بکشید، سپس رها کنید.';
$ec_lang['lpn_area_hint_touch_go']='دور آنچه می‌خواهید بکشید، سپس برای پایان دادن رها کنید.';
// The bubble's own dismissal (Tom, 2026-09-08: *"we better make the area help bubble
// dismissable with a 'Show this' checkbox"*). His words, unchanged. The way back is the
// Settings row below, because a checkbox that hides the box it sits in cannot undo itself.
$ec_lang['lpn_area_hint_show']='نمایش این';
$ec_lang['lpn_multi_title']='{n} انتخاب‌شده';
$ec_lang['lpn_multi_varies']='متفاوت';
$ec_lang['lpn_multi_applied']='{prop} روی {n} تنظیم شد.';
$ec_lang['lpn_multi_no_fields']='این موارد چیزی ندارند که بتوان این‌جا با هم تنظیم کرد.';
$ec_lang['lpn_pane_pasted']='سلول‌های چسبانده‌شده ({n}). سلول‌های بدون تغییر ({skipped}).';
// Added after "This network has none of these yet." on an empty table, which is where a paste lands.
$ec_lang['lpn_pane_paste_here']='این ناحیه را انتخاب کنید و برای افزودن ردیف‌ها، آن‌ها را از یک صفحه‌گسترده بچسبانید.';
// Asked before a paste as plain text (Ctrl+Shift+V, the one paste that can change IDs) would change the ID of {n} rows
// that already exist; the buttons are Paste and Cancel. Tom asked it to say what will happen (2026-12-21).
$ec_lang['lpn_pane_paste_ids_differ']='شناسه‌هایی که این چسباندن تغییر می‌دهد ({n}). برای تغییر نام آن ردیف‌ها، «چسباندن» را بزنید. برای اینکه چیزی تغییر نکند، «لغو» را بزنید.';
// A paste that would add rows is refused whole when any row fails. {reasons} is one or more of the
// Row sentences below, each naming the row of the pasted block, counted from 1.
$ec_lang['lpn_pane_paste_refused']='چیزی چسبانده نشد. {reasons}';
$ec_lang['lpn_pane_paste_more']='ردیف‌های دارای مشکل که اینجا نشان داده نشدند: {n}.';
$ec_lang['lpn_pane_paste_no_id']='ردیف {row}: یک ردیف تازه به شناسه نیاز دارد.';
$ec_lang['lpn_pane_paste_bad_id']='ردیف {row}: شناسهٔ {id} فاصله یا نشانهٔ نقل‌قول دارد.';
$ec_lang['lpn_pane_paste_id_taken']='ردیف {row}: شناسهٔ {id} از پیش در حال استفاده است.';
$ec_lang['lpn_pane_paste_id_twice']='ردیف {row}: شناسهٔ {id} دوبار در این چسباندن استفاده شده.';
// {first} and {second} are the project's two coordinate names, such as Latitude and Longitude.
$ec_lang['lpn_pane_paste_no_position']='ردیف {row}: یک گرهٔ تازه به هر دوی {first} و {second} نیاز دارد.';
$ec_lang['lpn_pane_paste_no_ends']='ردیف {row}: یک اتصال تازه به یک گرهٔ «از» و یک گرهٔ «به» نیاز دارد.';
$ec_lang['lpn_pane_paste_no_node']='ردیف {row}: گرهٔ {id} هنوز وجود ندارد. نخست گره‌هایتان را بچسبانید، سپس اتصال‌هایتان را.';
$ec_lang['lpn_pane_paste_same_ends']='ردیف {row}: «از» و «به» یک گره هستند.';
// {text} is what was pasted and {col} is the column heading, with its unit, such as Diameter (in).
$ec_lang['lpn_pane_paste_bad_cell']='ردیف {row}: {text} یک {col} معتبر نیست.';
// A new Text's position, the same rule paste-creates-rows gives a new node ({first}/{second} are
// the project's two coordinate names).
$ec_lang['lpn_pane_paste_text_no_position']='ردیف {row}: یک متن تازه به هر دوی {first} و {second} نیاز دارد.';
// {id} is what the Text table's own Attached to cell named.
$ec_lang['lpn_pane_paste_no_anchor']='ردیف {row}: {id} هنوز یک گره یا لوله در این شبکه نیست. نخست آن را بچسبانید، سپس این متن را.';
$ec_lang['lpn_pane_paste_customer_no_position']='ردیف {row}: یک مشترک تازه به هر دوی {first} و {second} نیاز دارد.';
$ec_lang['lpn_pane_paste_shape_no_points']='ردیف {row}: یک شکل تازه به نقطه‌هایش نیاز دارد.';
// {pair} is the Points heading's own pair in this project's axis words: X/Y, N/E or Lat/Lon.
$ec_lang['lpn_pane_paste_shape_bad_points']='ردیف {row}: {text} فهرست نقطه‌ها نیست. هر نقطه را به‌صورت {pair} بنویسید، با نقطه (.) به‌عنوان جداکنندهٔ اعشار، و نقطه‌ها را با | از هم جدا کنید.';
$ec_lang['lpn_pane_paste_shape_closed_few']='ردیف {row}: یک شکل بسته دست‌کم به سه نقطه نیاز دارد.';
$ec_lang['lpn_pane_paste_no_customer_ref']='ردیف {row}: یک مشترک تازه به یک لوله یا گرهٔ متصل نیاز دارد.';
$ec_lang['lpn_pane_paste_no_pipe']='ردیف {row}: لولهٔ {id} هنوز وجود ندارد. نخست لوله‌هایتان را بچسبانید، سپس مشترکانتان را.';
$ec_lang['lpn_pane_paste_no_customer_node']='ردیف {row}: گرهٔ {id} هنوز وجود ندارد. نخست گره‌هایتان را بچسبانید، سپس مشترکانتان را.';
$ec_lang['lpn_pane_paste_customer_node_no_pipe']='ردیف {row}: گرهٔ {id} لوله‌ای برای اتصال یک مشترک ندارد.';
$ec_lang['lpn_pane_filled']='سلول‌های پرشده رو به پایین ({n}). سلول‌های بدون تغییر ({skipped}).';
$ec_lang['lpn_pane_filldown']='پر کردن رو به پایین';
$ec_lang['lpn_pane_delete_element']='حذف المان';
$ec_lang['lpn_pane_delete_elements']='حذف المان‌ها';
$ec_lang['lpn_pane_fill_none']='چیزی در این گزینش قابل پر کردن رو به پایین نیست.';
$ec_lang['lpn_pane_ctrlenter_filled']='سلول‌های پرشده ({n}). سلول‌های بدون تغییر ({skipped}).';
$ec_lang['lpn_pane_hide_col']='پنهان کردن این ستون';
$ec_lang['lpn_pane_hide_cols']='پنهان کردن این ستون‌ها';
$ec_lang['lpn_pane_show_all_cols']='نمایش همهٔ ستون‌ها';
$ec_lang['lpn_pane_sort_asc']='مرتب‌سازی صعودی';
$ec_lang['lpn_pane_sort_desc']='مرتب‌سازی نزولی';
$ec_lang['lpn_pane_manage_cols']='مدیریت ستون‌ها…';
$ec_lang['lpn_pane_manage_cols_title']='مدیریت ستون‌ها';
$ec_lang['lpn_pane_manage_cols_show']='نمایش';
$ec_lang['lpn_pane_manage_cols_up']='جابه‌جایی به بالا';
$ec_lang['lpn_pane_manage_cols_down']='جابه‌جایی به پایین';
$ec_lang['lpn_pane_manage_cols_top']='جابه‌جایی به آغاز';
$ec_lang['lpn_pane_manage_cols_bottom']='جابه‌جایی به پایان';
$ec_lang['lpn_pane_manage_cols_width']='عرض (em)';
$ec_lang['lpn_pane_width_tip']='عرض ستون‌ها در این مرورگر ذخیره می‌شود، نه در پروژه. برای بازگرداندن عرض پیش‌فرض، روی جداکنندهٔ ستون دوبار کلیک کنید.';
$ec_lang['lpn_pane_colmenu_tip']='پنهان کردن یا مدیریت ستون‌ها';
$ec_lang['lpn_tool_area_window']='انتخاب یک پنجره';
$ec_lang['lpn_tool_area_lasso']='انتخاب با کمند';
$ec_lang['lpn_tool_area_polygon']='انتخاب یک چندضلعی';
$ec_lang['lpn_tool_delete']='حذف';
$ec_lang['lpn_tool_zoom_extent']='نمایش کل نقشه';
$ec_lang['lpn_tool_zoom_selection']='بزرگ‌نمایی به انتخاب';
$ec_lang['lpn_tool_zoom_window']='بزرگ‌نمایی پنجره‌ای';
$ec_lang['lpn_zoom_in']='بزرگ‌نمایی';
$ec_lang['lpn_zoom_out']='کوچک‌نمایی';
$ec_lang['lpn_field_text_bold']='متن پررنگ';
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
$ec_lang['lpn_field_text_anchor']='متصل به';
$ec_lang['lpn_field_text_align']='ترازبندی افقی';
$ec_lang['lpn_field_text_align_left']='چپ';
$ec_lang['lpn_field_text_align_center']='وسط';
$ec_lang['lpn_field_text_align_right']='راست';
$ec_lang['lpn_field_text_valign']='ترازبندی عمودی';
$ec_lang['lpn_field_text_valign_top']='بالا';
$ec_lang['lpn_field_text_valign_middle']='میان';
$ec_lang['lpn_field_text_valign_bottom']='پایین';
$ec_lang['lpn_field_text_rotation']='زاویه (درجه)';
$ec_lang['lpn_field_text_match_pipe']='چرخش به زاویهٔ نزدیک‌ترین اتصال';
$ec_lang['lpn_field_text_flip']='چرخش 180 درجه';
// A Text object may follow a junction, reservoir or tank, or a station along a pipe, pump or
// valve (Task 502). This row names what it is following. OUR VOCABULARY: the element is a Text.
$ec_lang['lpn_field_text_attached']='متصل به';
// **THE TIP CARRIES THE MISSING ROWS** (Tom, 2026-09-08: *"in its properties, there are no
// alignment selectors. An old text does have alignment selectors."*). A Text placed near a node or
// a pipe follows it, and an attached Text is not offered the two alignment rows (his own 2026-08-18
// ruling: the leader decides). Nothing said so, so two Texts that look alike offered different
// controls; this row already states the attachment, so it is where the consequence belongs.
$ec_lang['lpn_field_text_attached_tip']='این متن به‌اندازهٔ کافی نزدیک یک المان قرار گرفته که آن را دنبال کند، پس همراه آن المان جابه‌جا می‌شود و رهبر دارد. متنی که روی رهبر است، تراز افقی و عمودی خود را از سمتی می‌گیرد که روی آن قرار دارد؛ به همین دلیل تا وقتی متصل است، آن دو ردیف ارائه نمی‌شوند.';
// **A JUNCTION'S OWN EMITTER, THE ROW THAT WAS MISSING** (Task 191; Tom, 2026-09-08: *"emitter
// coeff. ... should be under Node properties."*). EPANET states the coefficient per junction and
// the exponent once for the whole model, which is why only the second had a control.
// runtime: units appended -- the page writes the flow and pressure unit tokens after the label, so
// the value names no unit itself.
$ec_lang['lpn_field_emitter']='ضریب گسیلنده';
$ec_lang['lpn_field_emitter_tip']='خروجی اضافه‌ای که به فشار وابسته است، برای یک آبپاش، یک خروجی باز، یا یک نشتی مدل‌شده. جریانی که آزاد می‌کند برابر است با این ضریب ضرب‌در فشار به‌توان نمای گسیلنده، که یک‌بار برای کل شبکه زیر تنظیمات، محاسبه، هیدرولیک تعیین می‌شود. در یک اتصال معمولی آن را خالی بگذارید.';
$ec_lang['lpn_field_elev']='تراز';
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
$ec_lang['lpn_field_head']='هد';
// 'head' is a documented trap term in glossary.json (anatomical head; pressure). The tip says
// outright that it is a height and not a pressure, which is the exact confusion the glossary's
// avoid list guards against.
$ec_lang['lpn_field_head_tip']='تراز سطح آب در مخزن، به‌صورت ارتفاع، نه فشار. برای قرار دادن سطح آب در تراز مخزن، آن را خالی بگذارید.';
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
$ec_lang['lpn_field_tank_base_elev']='تراز کف';
$ec_lang['lpn_field_tank_base_elev_tip']='تراز کف تانک، که عمق و حجم آب از آن اندازه‌گیری می‌شود. اگر خالی بماند، کف در تراز زمین است.';
$ec_lang['lpn_tank_ground_elev_tip']='تراز زمین در محل تانک. فشار در تانک از اینجا اندازه‌گیری می‌شود، مانند یک گره.';
$ec_lang['lpn_field_tank_level']='عمق اولیه';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_level_tip']='عمق آب در تانک، اندازه‌گیری‌شده از کف تانک به‌بالا.';
$ec_lang['lpn_field_tank_minlevel']='کمترین عمق آب';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_minlevel_tip']='کمینهٔ عمق مجاز، اندازه‌گیری‌شده از کف تانک به‌بالا.';
$ec_lang['lpn_field_tank_maxlevel']='بیشترین عمق آب';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_maxlevel_tip']='بیشینهٔ عمق مجاز، اندازه‌گیری‌شده از کف تانک به‌بالا.';
$ec_lang['lpn_field_tank_diameter']='قطر تانک';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_diameter_tip']='برای یک استوانهٔ قائم. واحد آن مانند تراز است، نه قطر لوله. همین مقدار تعیین می‌کند هر عمق مشخص چقدر آب در خود جای می‌دهد.';
// 'head' is a documented trap term in glossary.json. This tip names it as a level, which is the
// same guard lpn_field_head_tip carries for the reservoir.
// Edited by TGH 2026-09-07
$ec_lang['lpn_tank_head_tip']='تراز سطح آب در تانک: تراز کف به‌علاوهٔ عمق آب.';
$ec_lang['lpn_close']='بستن';
// The corner buttons beside every standing box's X (Task 441). Each is an icon-only button, so the
// value is its name: the hover tip and the screen reader's label at once. Auto-hide is a toggle and
// says its state through aria-pressed, so one wording serves both states (AutoCAD's own word).
$ec_lang['lpn_dock_left']='قرار دادن در سمت چپ نقشه';
$ec_lang['lpn_dock_right']='قرار دادن در سمت راست نقشه';
$ec_lang['lpn_dock_float']='شناور';
$ec_lang['lpn_dock_autohide']='پنهان‌سازی خودکار';
// The property popup's own name, in its drag bar (Tom, 2026-09-08: *"maybe the right title is
// 'Properties'"*). It names the BOX, not the element in it: lpn_popup_title below the bar carries
// the element's id and its rename box, and the two are read one under the other.
$ec_lang['lpn_popup_boxtitle']='ویژگی‌ها';
// What a docked Properties box says while nothing is selected: it stays in its dock (Tom, 2026-10-07).
$ec_lang['lpn_popup_none']='چیزی انتخاب نشده است. برای دیدن ویژگی‌های یک المان، آن را روی نقشه انتخاب کنید.';
$ec_lang['lpn_empty_hint']='از منوی فایل، پروژه جدید را برای باز کردن یک نمونه به کار ببرید. یا کار را با افزودن یک مخزن، گره، و لوله از نوار ابزار شروع کنید.';
// ROADMAP Task 647, Tom 2026-09-13: a project with elements, none of which the current view can
// see, reads exactly like a lost project unless something says otherwise. Shown in a centred
// overlay on the map (see #lpn_offscreen_notice in Looped-Network.php), paired with a "Zoom to
// fit" button that reuses lpn_tool_zoom_extent rather than a second copy of that string.
$ec_lang['lpn_offscreen_intact']='شبکهٔ شما دست‌نخورده است.';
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
$ec_lang['lpn_examples_welcome']='به مدل‌سازی شبکهٔ آب‌رسانی، با حل‌کنندهٔ EPANET، خوش آمدید';
$ec_lang['lpn_examples_heading']='باز کردن یک نسخه از یک نمونه';
$ec_lang['lpn_examples_sub']='هر نمونه به‌صورت یک نسخه باز می‌شود. آن را ویرایش و ذخیره کنید، یا برای آغاز دوباره یک نسخهٔ تازه باز کنید.';
$ec_lang['lpn_examples_open']='باز کردن';
$ec_lang['lpn_examples_menu']='باز کردن نمونه…';
$ec_lang['lpn_examples_blank']='یا از این‌جا شروع کنید';
// The SAME exit, worded for the other way in, is lpn_close (Task 699 merged its own 'Close' key
// into it). Opened from File the user already has work on screen, so "start with a blank map"
// reads as "discard it" and they do not dare press the only button that leaves (Tom, 2026-08-17:
// "I can't back out of the gallery... I am forced to open an example"). Closing never touches a
// project either way.
$ec_lang['lpn_examples_size']='گره‌ها: {nodes}، اتصال‌ها: {links}';
$ec_lang['lpn_examples_failed']='نمونه‌ها بارگیری نشدند. برای شروع یک ترسیم تازه، از منوی فایل، پروژهٔ جدید را انتخاب کنید.';
$ec_lang['lpn_examples_loading']='در حال بارگیری نمونه‌ها…';
// Two new Help rows (Tom, 2026-08-14). "Fix something" is a VERB, which is the point: it invites
// the small correction people actually send -- a wrong word, a bad number -- rather than sounding
// like a request for money or code, which is what "Contribute" reads as to most visitors. It opens
// contact.php, the same place the old page-bottom invitation went.
$ec_lang['lpn_help_fix']='رفع یک مشکل';
$ec_lang['lpn_help_notes']='یادداشت‌های این صفحه';
$ec_lang['lpn_guide_about_heading']='دربارهٔ این محاسبه‌گر';
$ec_lang['lpn_guide_group_from']='از {menu}';
$ec_lang['lpn_guide_menu_named']='منوی {menu}';
// **THE NEW BOX, TASK 745** (Tom, 2026-09-29: reorganize Help into three groups, with a new
// "Tables and Hotkeys" box gathering all table help and all keyboard shortcuts). One key names
// both the Help row and the box's own title bar, the same pattern lpn_help_notes already carries
// for the Notes box.
$ec_lang['lpn_help_hotkeys']='جدول‌ها و کلیدهای میان‌بر';
// **THE USER GUIDE** (Tom, 2026-10-06: "Maybe items 2 and 3 combined into a simple User Manual or
// whatever the 2026 thing is?"; Ida's design). Names both the Help row and the box's title bar. It
// replaces lpn_help_hotkeys and the Help > Toolbar fly-out (lpn_help_icons, which still heads the
// box's Toolbar section).
$ec_lang['lpn_help_manual']='راهنمای کاربر';
// The Guide's contents rail, its search, its Boxes section and the "?" in every box's title bar.
$ec_lang['lpn_guide_contents']='فهرست مطالب';
$ec_lang['lpn_guide_rail_hide']='پنهان کردن فهرست مطالب';
$ec_lang['lpn_guide_rail_show']='نمایش فهرست مطالب';
$ec_lang['lpn_guide_search']='جست‌وجو در راهنمای کاربر';
$ec_lang['lpn_guide_boxes_heading']='جعبه‌ها';
$ec_lang['lpn_guide_boxes_intro']='هر جعبه را می‌توان جابه‌جا کرد، اندازه‌اش را تغییر داد، در سمت چپ یا راست نقشه جاسازی کرد، یا بست. علامت ? در نوار عنوان جعبه، راهنمای آن را باز می‌کند.';
// Tom's own wording, 2026-10-07 (his typo "to not" corrected). Below lpn_guide_boxes_intro.
$ec_lang['lpn_guide_boxes_autohide']='وقتی اشاره‌گر خارج می‌شود، جعبه‌ای که کانون ورودی ندارد پس از اندکی تأخیر پنهان می‌شود. جعبه‌ای که کانون ورودی دارد با کلیک بیرون از آن، فشردن Esc، یا خارج شدن از آن با Tab در حالی که اشاره‌گر جای دیگری است، پنهان می‌شود.';
$ec_lang['lpn_guide_box_help']='راهنمای این جعبه';
// A Boxes entry whose box shares its name with a section of the Guide ("Screenshot"), in the Guide
// only, so its Contents list does not show one word twice. Keep {box} as it is.
$ec_lang['lpn_guide_box_named']='جعبهٔ {box}';
// Above the Toolbar rows, shown only while some are dimmed (on a phone, or Calculate while
// Recalculate automatically is on): a grey name otherwise reads as a disabled button.
$ec_lang['lpn_guide_dimmed']='نام کم‌رنگ، دکمه‌ای است که اکنون در نوار ابزار پنهان است.';
// One entry in the Guide's Boxes section for each box, shown by the "?" in its title bar. Fire flow,
// Critical assets, and Demand scaling carry theirs in lpn_ff_intro and the keys that follow it.
$ec_lang['lpn_guide_text_popup']='ویژگی‌های المان انتخاب‌شده، یا چند المان انتخاب‌شده را نشان می‌دهد. جعبه در کنار انتخاب یا در جایی که آخرین بار به آن برده شده باز می‌شود. مقدار ویرایش‌شده بی‌درنگ شبکه را تغییر می‌دهد و برچسب نقشهٔ المان و پنل جدول‌ها به‌روز می‌شوند. نتیجه‌های محاسبه‌شده به‌صورت ردیف‌های فقط‌خواندنی نشان داده می‌شوند و قابل ویرایش نیستند.';
$ec_lang['lpn_guide_text_find_popup']='المان‌هایی را که شرطی را برآورده می‌کنند می‌یابد، مانند هر لوله‌ای کوچک‌تر از 8 in یا هر گره‌ای زیر 40 psi، و می‌تواند یک ویژگی را در همهٔ آن‌ها در یک عملیات تغییر دهد. از آن برای بررسی مدل پیش از حل (تراز ازقلم‌افتاده، قطری که با واحد نادرست وارد شده)، فهرست‌کردن نقاط مسئله‌دار پس از حل (فشار کم، سرعت زیاد)، و اعمال یک اصلاح بر المان‌های بسیار استفاده کنید.\n\nفهرست‌های چه چیزی جست‌وجو شود، ویژگی، شرط و مقدار یک شرط می‌سازند و آن را به‌صورت یک خط متن در جعبهٔ پرسمان می‌نویسند. خط را می‌توان مستقیم هم ویرایش کرد و فهرست‌ها از آن پیروی می‌کنند. پرسمانی که فهرست‌ها نتوانند بیان کنند، مانند دو شرط که با «یا» به هم پیوسته‌اند، فهرست‌ها را پنهان می‌کند تا روی دکمهٔ در عوض از کنترل‌ها استفاده کنید کلیک شود. برای جست‌وجو، در جعبهٔ پرسمان Enter را بزنید یا روی دکمهٔ یافتن کلیک کنید.';
$ec_lang['lpn_guide_text_settings_box']='تنظیمات پروژهٔ باز و این مرورگر را در بخش‌هایی دسته‌بندی‌شده نگه می‌دارد. برای باز کردن آن آب، تنظیمات را انتخاب کنید. دو دکمهٔ بازگردانی مقادیر پیش‌فرض و از نو آغاز کنید آن‌ها را بازنشانی می‌کنند. جعبه قابل جست‌وجوست: یک یا چند واژه را در جست‌وجوی تنظیمات بنویسید تا فقط تنظیماتی فهرست شوند که همهٔ آن واژه‌ها را دارند. مکان و اندازهٔ این جعبه فقط در همین مرورگر نگه داشته می‌شود.';
$ec_lang['lpn_guide_text_library_box']='الگوها، منحنی‌ها، انواع لوله، فهرست‌های اتصالات، کنترل‌ها و قاعده‌های پروژه را نگه می‌دارد، هر کدام در یک بخش. برای باز کردن آن آب، کتابخانه‌ها را انتخاب کنید. هر المان با شناسهٔ یک الگو، منحنی، نوع لوله یا فهرست اتصالات به آن ارجاع می‌دهد، و آن مورد در اینجا ساخته، ویرایش و حذف می‌شود. همه با پروژه ذخیره می‌شوند و واگرد ویرایشی را که در اینجا انجام شده برمی‌گرداند. مکان و اندازهٔ جعبه فقط در همین مرورگر نگه داشته می‌شود.';
$ec_lang['lpn_guide_text_energy_box']='مصرف انرژی، توان اوج و هزینهٔ هر پمپ را در آخرین شبیه‌سازی دورهٔ گسترده گزارش می‌کند، با استفاده از بازده هر پمپ و قیمت انرژی که در تنظیمات، انرژی تعیین شده است. به کل زمان اجرا در تنظیمات و یک شبکهٔ حل‌شده نیاز دارد. شبکه را تغییر نمی‌دهد.';
$ec_lang['lpn_guide_text_contour_box']='نمودار کانتوری را که روی نقشه از ویژگی گرهٔ انتخاب‌شده در «رنگ گره‌ها بر اساس» رسم می‌شود کنترل می‌کند، با طرح رنگی که در تنظیمات، بصری‌سازی، رنگ‌های گره انتخاب شده است: پرشدگی و کدری آن، اینکه رنگ تا چه فاصله از هر لوله می‌رسد، و فاصلهٔ خطوط کانتور و برچسب‌ها. وقتی «بدون رنگ» انتخاب شده باشد ویژگی‌ای برای رسم نیست و چیزی رسم نمی‌شود. «نمایش نمودار» نمودار را رسم یا پنهان می‌کند و هیچ تنظیم دیگری را تغییر نمی‌دهد؛ رنگ گره‌ها همان می‌ماند. فقط نمایش را تغییر می‌دهد، نه شبکه را.';
$ec_lang['lpn_guide_text_scncmp_box']='هر سناریویی را که در مدیر سناریو علامت‌دار است (همه، مگر علامت‌ها برداشته شده باشند) از روی یک نسخه از ترسیم حل می‌کند و برای هر یک شمار مقادیر اختصاصی، ضریب مصرف، کل مدت اجرا، گام زمانی هیدرولیکی، کمترین فشار و بیشترین سرعت را جدول‌بندی می‌کند. برای باز کردن آن آب، گزارش‌ها، مقایسهٔ سناریوها را انتخاب کنید. مقایسه هنگام باز شدن آغاز می‌شود و تا وقتی جعبه باز است پس از هر ویرایش دوباره آغاز می‌شود.\n\nپروژه را تغییر نمی‌دهد و سناریوی باز همان‌طور که بود باقی می‌ماند.';
$ec_lang['lpn_guide_text_rptbox']='گزارش متنی نوشته‌شده توسط موتور EPANET برای آخرین شبیه‌سازی دورهٔ گسترده را نشان می‌دهد، با هشدارها و خلاصهٔ شبکه. هر شبیه‌سازی دورهٔ گسترده آن را جایگزین می‌کند؛ حل در یک لحظه جایگزینش نمی‌کند و ویرایش، گزارش پیشین را سر جایش می‌گذارد.';
$ec_lang['lpn_guide_text_status_box']='هر تغییر در آخرین شبیه‌سازی دورهٔ گسترده را به ترتیب زمان فهرست می‌کند: باز یا بسته شدن پمپ، شیر یا لوله، شروع پر یا خالی شدن تانک یا پر یا خالی شدن آن، و هر گام زمانی که کاملاً همگرا نشد. فقط تغییرها فهرست می‌شوند، نه هر گام زمانی.';
$ec_lang['lpn_guide_text_full_box']='هر گره و هر اتصال را در هر گام زمانی گزارش، در واحدهای نمایش‌داده‌شده در پنل جدول‌ها فهرست می‌کند. بدون شبیه‌سازی دورهٔ گسترده، پاسخ کنونی را در یک لحظه نشان می‌دهد. بارگیری، کپی یا چاپ همهٔ گام‌های زمانی را شامل می‌شود و جدول هر بار یکی را نشان می‌دهد.';
$ec_lang['lpn_guide_text_calib_box']='یک فایل از اندازه‌گیری‌های میدانی را با نتیجه‌های محاسبه‌شده در همان مکان‌ها و زمان‌ها مقایسه می‌کند، یک فایل برای هر پارامتر. فایل فقط برای نشست کنونی نگه داشته می‌شود و با پروژه ذخیره نمی‌شود.';
$ec_lang['lpn_guide_text_hotkeys_popup']='راهنمای کاربر. بخش‌های آن عبارت‌اند از استفادهٔ راهنمای کاربر، نوار ابزار، منوها، نقشه، نماگرفت، جدول‌ها، جعبه‌ها، دربارهٔ این ماشین‌حساب، و یادداشت‌هایی دربارهٔ این صفحه. نوار ابزار و منوها هر دکمهٔ نوار ابزار و هر ردیف منو را با کلید میان‌برش فهرست می‌کنند، جعبه‌ها برای هر جعبه یک مدخل دارد، و بخش‌های دیگر کار صفحه را بیان می‌کنند. انتخاب یک ردیف نشان می‌دهد آن کنترل کجاست؛ هرگز آن را اجرا نمی‌کند. برای جست‌وجو Ctrl+K را بزنید، یا وقتی راهنمای کاربر کانون ورودی دارد / را بزنید. تا وقتی یک پرسش باز است Ctrl+K جست‌وجو نمی‌کند.';
// The Find and replace chapter beyond its opening paragraphs, in the Guide's Boxes section
// (Tom, 2026-10-07). Each _def is HTML: keep the tags. A query inside <code> runs as written in
// English on a page in any language; translate it with the words the Find box shows in your
// language, or leave it in English. Asset IDs (60, 247, 330) and the numbers are measured on Net1
// and Net3 by dev/lpn-spike/user-guide-find-harness.js: never change them in translation.
$ec_lang['lpn_guide_find_query_term']='زبان پرسمان';
$ec_lang['lpn_guide_find_query_def']='<table class="lpn-notes-table"><tbody><tr><td><code>Scope.Property condition value</code></td><td>یک شرط. دامنه یکی از همه‌چیز، گره، مخزن، تانک، لوله، پمپ، شیر، متن، مشترک یا منبع است؛ در پرسمان به‌صورت Everything، Junction، Reservoir، Tank، Pipe، Pump، Valve، Text، Customer یا Source نوشته می‌شود. ویژگی هر مدخل در فهرست <strong>ویژگی</strong> برای آن دامنه است.</td></tr><tr><td>شرط‌ها</td><td>برابر با، بزرگ‌تر از، کوچک‌تر از، شامل، بالاترین n مورد، پایین‌ترین n مورد و خالی. «شامل» فقط برای متن به کار می‌رود. در «بالاترین n مورد» و «پایین‌ترین n مورد»، n یک شمار است، مانند بالاترین 5 مورد. با خود حرف n، مانند <code>Pipe.Velocity n highest</code>، یا با جعبهٔ <strong>مقدار</strong> خالی، 10 المان فهرست می‌شود. «خالی» المان‌هایی را می‌یابد که برای آن ویژگی مقداری ندارند. همبندی چهار شرط دارد و مقدار نمی‌گیرد.</td></tr><tr><td>مقدارها</td><td>عدد بدون واحد آن وارد می‌شود، در واحدی که در <strong>ویژگی‌ها</strong> و پنل <strong>جدول‌ها</strong> نشان داده شده است: 40، نه 40 psi. متن، از جمله شناسه، میان گیومهٔ تکی یا جفت قرار می‌گیرد: <code>\'60\'</code>.</td></tr><tr><td>«و»، «یا» و پرانتز</td><td>«و» (AND) پیش از «یا» (OR) ارزیابی می‌شود و پرانتز شرط‌ها را گروه می‌کند. NOT در دسترس نیست.</td></tr><tr><td>املا</td><td>به بزرگی و کوچکی حروف حساس نیست. واژه‌های انگلیسی در هر زبانی پذیرفته می‌شوند، پس پرسمانی که از این راهنما کپی شود در صفحه‌ای با هر زبان اجرا می‌شود.</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_examples_term']='مثال‌ها روی Net3';
$ec_lang['lpn_guide_find_examples_def']='<p>برای دنبال کردن این مثال‌ها، نمونهٔ Net3 را باز کنید. فشار بر حسب psi و سرعت بر حسب ft/s است.</p><table class="lpn-notes-table"><tbody><tr><td><code>Everything.ID equal to \'60\'</code></td><td>گرهٔ 60 و لولهٔ 60. یک گره و یک لوله می‌توانند شناسهٔ یکسان داشته باشند، پس جست‌وجوی شناسه زیر همه‌چیز ممکن است بیش از یک المان برگرداند.</td></tr><tr><td><code>Junction.Pressure below 40</code></td><td>گره‌های 10، 40، 50، 20 و 153، با کمترین فشار در ابتدا. گرهٔ 10 در ‎-0.6 psi است، فشار منفی که نیاز به بازبینی دارد.</td></tr><tr><td><code>Pipe.Velocity 5 highest</code></td><td>لوله‌های 60، 125، 329، 123 و 149، با بیشترین سرعت در ابتدا. لولهٔ 60 سرعت 9.3 ft/s دارد.</td></tr><tr><td><code>Junction.Pressure below 20 OR Pipe.Velocity above 5</code></td><td>گره‌های 10، 20، 40 و 50، و لوله‌های 60، 125 و 329: فشارهای کم و سرعت‌های زیاد در یک فهرست.</td></tr><tr><td><code>Junction.Pressure below 40 AND Junction.Elevation above 100</code></td><td>گره‌های 10، 20، 40 و 50، فشارهای کم در زمین بلند. هر دو شرط باید بر یک نوع المان اعمال شوند: <code>Junction.Pressure below 40 AND Pipe.Velocity above 3</code> با هیچ چیز مطابقت نمی‌کند، زیرا هیچ المانی هم گره و هم لوله نیست.</td></tr><tr><td><code>Pipe.Closed equal to \'closed\'</code></td><td>لولهٔ 330، تنها لوله‌ای که در فایل Net3 بسته است.</td></tr><tr><td><code>Junction.Connectivity no open path to a source</code></td><td>هیچ، با فایل به همان صورت که توزیع می‌شود. با بسته بودن لولهٔ 247 (جایگزینی و واگرد را ببینید)، گره‌های 215، 217، 219 و 225: گره‌هایی که شکستن لولهٔ 247 آن‌ها را بدون تأمین می‌گذارد. تکرار این کار برای هر لوله، تحلیل بحرانی بودن است.</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_results_term']='نتیجه‌ها، انتخاب و جدول‌ها';
$ec_lang['lpn_guide_find_results_def']='<p>المان‌های مطابق زیر دکمهٔ <strong>یافتن</strong> فهرست می‌شوند. «بزرگ‌تر از» و «بالاترین n مورد» بیشترین مقدار را نخست فهرست می‌کنند، «کوچک‌تر از» و «پایین‌ترین n مورد» کمترین مقدار را نخست، و شرط‌های دیگر بر پایهٔ مقدار یافته‌شده و سپس شناسه. پرسمانی با «و» یا «یا» گره‌ها و سپس اتصال‌ها را فهرست می‌کند، هر کدام بر پایهٔ شناسه. یک مطابقت تنها بی‌درنگ روی نقشه نشان داده می‌شود. ردیفی را انتخاب کنید تا نقشه روی آن المان متمرکز شود. اگر چیزی انتخاب نشده باشد، المان نیز انتخاب می‌شود؛ اگر چیزی انتخاب شده باشد، المان برجسته می‌شود و انتخاب تغییر نمی‌کند. با Shift+کلیک یا Ctrl+کلیک روی یک ردیف، آن را به انتخاب می‌افزایید یا از آن برمی‌دارید. <strong>یافتن</strong> خودش همهٔ مطابقت‌ها را انتخاب نمی‌کند.</p><p>دکمهٔ «<strong>پالایش در جدول کنونی</strong>» همان پرسمان را بر پنل <strong>جدول‌ها</strong> اعمال می‌کند. هر جدولی که پرسمان بر آن اعمال می‌شود فقط ردیف‌های مطابق را نشان می‌دهد، با پرسمان و شمار ردیف‌ها در بالای آن. برای انتخاب همهٔ مطابقت‌ها روی نقشه، آن ردیف‌ها را انتخاب کنید و از منوی راست‌کلیک <strong>انتخاب روی نقشه</strong> را برگزینید. پالایش جدول با پروژه ذخیره نمی‌شود و با بارگیری دوبارهٔ صفحه پایان می‌یابد. ردیفی که چنان ویرایش شود که دیگر مطابقت نداشته باشد، کم‌رنگ و با علامت هشدار در جدول می‌ماند تا دکمهٔ «<strong>پالایش در جدول کنونی</strong>» دوباره زده شود.</p>';
$ec_lang['lpn_guide_find_replace_term']='جایگزینی و واگرد';
$ec_lang['lpn_guide_find_replace_def']='<p>بخش <strong>تغییر آنچه یافت شد</strong> در جعبه، یک ویژگی را بر هر المانی که پرسمان یافته می‌نویسد. ویژگی را در فهرست «<strong>ویژگیِ مورد تغییر</strong>» برگزینید، مقدار جدید را در جعبهٔ «<strong>مقدار جدید</strong>» به واحد نمایش‌داده‌شده وارد کنید، و دکمهٔ «<strong>جایگزینی</strong>» را بزنید. جعبه آن‌گاه شمار المان‌هایی را که تغییر می‌کنند بیان می‌کند، بدون شمردن آن‌هایی که از پیش مقدار تازه را دارند. دکمهٔ «<strong>تغییر آن‌ها</strong>» را بزنید تا تغییر اعمال شود، یا «<strong>لغو</strong>». یک <strong>واگرد</strong> کل جایگزینی را برمی‌گرداند.</p><p>مثال روی Net1: <code>Pipe.Diameter below 10</code> لوله‌های 31، 122، 113 و 121 را می‌یابد. <strong>قطر</strong> را برگزینید، 10 را وارد کنید و «<strong>جایگزینی</strong>» را بزنید؛ جعبه «4 المان تغییر کند؟» را نشان می‌دهد. «<strong>تغییر آن‌ها</strong>» را بزنید تا هر چهار لوله روی 10 in تنظیم شوند. یک <strong>واگرد</strong> آن‌ها را به 6 و 8 in برمی‌گرداند.</p><p>مثال روی Net3: <code>Pipe.ID equal to \'247\'</code> لولهٔ 247 را می‌یابد. <strong>بسته</strong> را در فهرست «<strong>ویژگیِ مورد تغییر</strong>» برگزینید، در فهرست «<strong>مقدار جدید</strong>» دوباره <strong>بسته</strong> را برگزینید، و «<strong>جایگزینی</strong>» و سپس «<strong>تغییر آن‌ها</strong>» را بزنید تا لوله برای مثال همبندی بالا بسته شود. <strong>واگرد</strong> آن را دوباره باز می‌کند.</p><p>«<strong>جایگزینی</strong>» به یک نوع المان نیاز دارد، پس زیر «همه‌چیز» نخست در فهرست «<strong>چه چیزی جست‌وجو شود</strong>» یک نوع المان را برگزینید. در سناریویی غیر از پایه، جایگزینی در همان سناریو ذخیره می‌شود، همان‌طور که ویرایش مشابه در <strong>ویژگی‌ها</strong> ذخیره می‌شد. در جاهایی که ترازهای Mapbox در دسترس است، <strong>تراز</strong> را می‌توان به‌جای مقدار تایپ‌شده از Mapbox DEM جایگزین کرد.</p>';
$ec_lang['lpn_guide_find_notes_def']='<ul><li>مقدارها با دقت کامل مقایسه و با چهار رقم اعشار فهرست می‌شوند. «برابر با» به‌ندرت با نتیجهٔ محاسبه‌شده مطابقت می‌کند؛ از «بزرگ‌تر از» و «کوچک‌تر از» استفاده کنید.</li><li>فشار، هد، دبی، سرعت و نتیجه‌های دیگر از آخرین محاسبه‌اند. با پاک بودن علامت <strong>محاسبهٔ خودکار</strong>، شبکه را به همان صورت که در آخرین <strong>محاسبه</strong> بود توصیف می‌کنند.</li><li>«بزرگ‌تر از» و «کوچک‌تر از» روی متن از ترتیب فرهنگ لغت استفاده می‌کنند و عددها به ترتیب عددی‌اند: روی Net1، <code>Junction.ID above \'20\'</code> گره‌های 21، 22، 23، 31 و 32 را می‌یابد.</li><li>زیر «<strong>همه‌چیز</strong>» فقط شناسه، <strong>توضیح</strong>، <strong>تگ</strong> و <strong>همبندی</strong> عرضه می‌شوند. یک نوع المان را در فهرست «<strong>چه چیزی جست‌وجو شود</strong>» برگزینید تا فهرست کامل ویژگی‌های آن را ببینید.</li><li>یک مورد متن شناسه ندارد. آن را با واژه‌هایش <strong>جست‌وجو</strong> کنید، مانند <code>Text.Text contains \'pump\'</code>.</li><li>چهار شرط <strong>همبندی</strong> برای یک گره عبارت‌اند از «بدون اتصالی در گره»، «بدون اتصال بازی در گره»، «بدون مسیر اتصالی به یک منبع» و «بدون مسیر بازی به یک منبع». منبع یک مخزن یا تانک است.</li></ul>';
// The Scenarios chapter, in the entry for the Scenario manager box (Task 785). Written from the code of
// feat/bentley-interop and held by dev/lpn-spike/user-guide-scenarios-harness.js. The box's own help
// (lpn_sm_help, Tom's wording of 2026-10-16) comes first in the entry; nothing here restates or
// contradicts it. Terms follow the Find and replace chapter's pattern.
$ec_lang['lpn_guide_scn_use_term']='سناریو برای چیست';
$ec_lang['lpn_guide_scn_use_def']='<p>سناریوها طرح‌ها، نماها یا وضعیت‌های بسیاری را در همان پروژه ذخیره می‌کنند، مانند روز میانگین، روز بیشینه، ساعت اوج، یک شکل برای ارائهٔ گزارش، خروج یک لوله اصلی از سرویس، یا یک جایگزینی پیشنهادی. شبکه یک بار در سناریوی پایه ترسیم می‌شود. هر سناریوی دیگر فقط مقادیر اختصاصی خود را دارد، یعنی مقدارهایی که با سناریویی که از آن ارث می‌برد فرق دارند، و بقیه را از آن سناریو می‌خواند. پس ویرایش در پایه به هر سناریویی که آن مقدار را اختصاصی نکرده می‌رسد.</p><p>یک پروژهٔ جدید با شش سناریوی آماده آغاز می‌شود: ۱. آزمایش جریان: ایستا، ۲. آزمایش جریان: میانی، ۳. آزمایش جریان: بیشینه، ۴. روز میانگین، ۵. روز بیشینه، و ۶. ساعت اوج. این‌ها سناریوهای معمولی‌اند که می‌توان نامشان را تغییر داد، ویرایششان کرد و حذفشان کرد. هر یک با یک مقدار اختصاصی آغاز می‌شود، یعنی ضریب مصرفش: 1 برای آزمایش‌های جریان و روز میانگین، 2 برای روز بیشینه، و 3 برای ساعت اوج. این ضریب‌ها جانگهدارند و باید با مقدارهای سامانهٔ مدل‌شده جایگزین شوند. پروژه‌ای که از یک فایل باز شود، از جمله هر مثال، یا از یک فایل EPANET وارد شود، فقط پایه را دارد.</p><p>جریان آتش‌نشانی با <strong>تحلیل جریان آتش‌نشانی</strong> بررسی می‌شود که هر گره یا گره‌های انتخاب‌شده را آزمایش می‌کند. روز بیشینه سناریویی است که معمولاً هنگام اجرای آن باز است.</p>';
$ec_lang['lpn_guide_scn_open_term']='سناریوی باز';
$ec_lang['lpn_guide_scn_open_def']='<p>دکمهٔ <strong>سناریو</strong> در نوار وضعیت زیر نقشه نام سناریوی باز را می‌گوید و مقادیر اختصاصی آن را می‌شمارد، مانند سناریو: پایه | <strong>تعداد مقادیر اختصاصی</strong>: 0. روی آن کلیک کنید، یا <strong>آب</strong>، <strong>سناریوها</strong> را انتخاب کنید، تا سناریو را عوض کنید یا یکی را بیفزایید، کپی کنید، تغییر نام دهید یا حذف کنید. هر سناریو در فهرست شمار مقادیر اختصاصی خود را در پرانتز نشان می‌دهد و علامت تیک کنار سناریوی باز است. ردیف <strong>مدیر سناریو</strong> درخت سناریوها و گزینه‌های جایگزین را باز می‌کند، یا تا وقتی <strong>حالت پایه</strong> علامت‌دار است فقط فهرست سناریوها را.</p><p>ترسیم، برچسب‌ها، <strong>ویژگی‌ها</strong>، <strong>جدول‌ها</strong> و نتیجه‌ها همه به سناریوی باز تعلق دارند، و صفحه فقط سناریوی باز را حل می‌کند. <strong>مقایسهٔ سناریوها</strong>، که در مدخل خودش شرح داده شده، بقیه را از روی نسخه‌ها حل می‌کند. سناریوی باز با پروژه ذخیره می‌شود.</p>';
$ec_lang['lpn_guide_scn_marks_term']='مقادیر اختصاصی کجا نشان داده می‌شوند';
$ec_lang['lpn_guide_scn_marks_def']='<p>روی نقشه، المانی که در سناریوی باز مقدار اختصاصی دارد با حلقهٔ کهربایی احاطه می‌شود، و المانی که مقدار اختصاصی را از یک سناریو یا گزینهٔ جایگزین والد به ارث می‌برد با خط خاکستری چین‌دار. برای مصرف، قطر، زبری، ضریب افت موضعی (جزئی) و طول، حلقه فقط وقتی پدیدار می‌شود که <strong>تنظیمات</strong>، <strong>بصری‌سازی</strong>، <strong>برچسب‌های گره</strong> یا <strong>برچسب‌های اتصال</strong> آن مقدار را روی نقشه نشان دهد؛ مقدار اختصاصی هر ویژگی دیگر همیشه حلقه دارد. در <strong>جدول‌ها</strong>، سلولی که مقداری را نگه می‌دارد که سناریوی باز تعیین کرده در سمت چپش نقطهٔ توپر و پیکان شرح‌داده‌شده در ادامه را دارد، و آن‌ها مانند <strong>ویژگی‌ها</strong> کار می‌کنند. راهنمای آن گزینهٔ جایگزینی را که آن را نگه می‌دارد نشان می‌دهد، مانند گزینهٔ فیزیکی: لولهٔ بزرگ‌تر. <strong>نمایش سناریوها</strong>، در منوی سلول یک جدول، هر المان را یک بار برای هر سناریو فهرست می‌کند.</p><p>هر ردیف <strong>ویژگی‌ها</strong> که یک سناریو می‌تواند اختصاصی کند در سمت چپش نشانه‌ای دارد. نقطهٔ توپر یعنی سناریوی باز آن مقدار را اختصاصی کرده است؛ روی آن کلیک کنید تا مقدار اختصاصی پاک شود. پیکانی روی نقطهٔ توپر مقدار اختصاصی را به بالا می‌برد: روی آن کلیک کنید، و پس از تأییدی که می‌گوید مقدار به کجا می‌رود، اینجا پاک و در سناریوی والد وارد می‌شود. نقطهٔ توخالی یعنی مقدار به ارث رسیده است؛ روی آن کلیک کنید تا مقدار نشان‌داده‌شده یک مقدار اختصاصی شود. مثلث یعنی سناریوهای زیر این یکی آن مقدار را اختصاصی کرده‌اند؛ پس از تأیید، روی آن کلیک کنید تا مقدارهای اختصاصی آن‌ها پاک شود. زیر ردیفی که اختصاصی شده، آنچه پاک کردن بازمی‌گرداند آمده است، مانند پاک کردن 18 in را بازمی‌گرداند، مقدار در پایه. جعبهٔ <strong>تنظیمات</strong> فقط نقطهٔ توپر و مثلث را دارد، زیرا تایپ یک مقدار در آنجا همان چیزی است که مقدار اختصاصی می‌سازد.</p><p>برای پنهان کردن حلقه‌ها، <strong>نمایش نشانگرهای مقدار اختصاصی روی نقشه</strong> را در <strong>تنظیمات</strong>، نقشه و صفحه، <strong>صفحه</strong> بدون علامت کنید، یا <strong>نقشه</strong>، <strong>نقشهٔ تمیز</strong> را انتخاب کنید. هر دو در این مرورگر نگه داشته می‌شوند، نه در پروژه. <strong>جدول‌ها</strong> در هر دو حالت مقدارهای اختصاصی را نشانه‌گذاری می‌کند.</p>';
$ec_lang['lpn_guide_scn_make_term']='ساختن و پاک کردن مقدارهای اختصاصی';
$ec_lang['lpn_guide_scn_make_def']='<p>وقتی سناریویی غیر از پایه باز است، ویرایش مقداری که سناریوها می‌توانند اختصاصی کنند، به هر روشی که انجام شود، به‌صورت مقدار اختصاصی در سناریوی باز ذخیره می‌شود: تایپ در <strong>ویژگی‌ها</strong>، ویرایش یک سلول در <strong>جدول‌ها</strong>، <strong>جایگزینی</strong> در <strong>یافتن و جایگزینی</strong>، کشیدن یک گره یا وارد کردن مختصاتش، <strong>تغییر نوع</strong> (نوع جدید همان مقدار اختصاصی است)، یا <strong>چسباندن ویژگی‌ها به انتخاب</strong>. تنظیمی که در جعبهٔ <strong>تنظیمات</strong> تایپ شود، اگر سناریوها بتوانند آن تنظیم را اختصاصی کنند، به‌صورت مقدار اختصاصی ذخیره می‌شود. پایه تغییر نمی‌کند. در پایه، همان ویرایش‌ها خود شبکه را تغییر می‌دهند و به هر سناریویی که آن مقدار را اختصاصی نکرده می‌رسند.</p><p><strong>حذف</strong> رفتار دیگری دارد. در یک سناریو، <strong>حذف</strong> المانی را که در پایه وجود دارد برنمی‌دارد. آن المان را در سناریوی باز غیرفعال می‌کند، و وقتی المان گره باشد، لوله‌های آن را نیز غیرفعال می‌کند، و پیامی این را می‌گوید. المان همچنان در ترسیم و در سناریوهای دیگر هست. المانی که هنگام باز بودن یک سناریو ترسیم شود در پایه غیرفعال و در آن سناریو فعال است، و <strong>حذف</strong> در آن سناریو آن را برمی‌دارد. حذف یک المان در پایه، پس از پرسشی که آن‌ها را می‌شمارد، مقدارهای اختصاصی آن را در هر سناریو نیز حذف می‌کند. شکل از همان قاعدهٔ المان پیروی می‌کند. مشترک‌ها به هیچ سناریویی تعلق ندارند و یکسره حذف می‌شوند.</p><p>ردیف <strong>مدیر مقادیر اختصاصی</strong> در فهرست <strong>سناریوها</strong> فهرستی از هر مقدار اختصاصی سناریوی باز را بر حسب دسته باز می‌کند، هر کدام کنار مقدار به ارث رسیده‌ای که جایگزین می‌کند. نمودار سری زمانی روی نقشه که سناریو باز کرده، جابه‌جا کرده یا تغییر داده است ردیف جداگانه‌ای دارد. ردیف‌ها را علامت بزنید و روی <strong>پاک کردن مقادیر اختصاصی انتخاب‌شده</strong> کلیک کنید، یا در یک ردیف روی <strong>پاک کردن مقدار اختصاصی</strong> کلیک کنید، یا روی <strong>پاک کردن همهٔ مقادیر اختصاصی</strong>. هر مقدار آنگاه به مقدار به ارث رسیده برمی‌گردد و <strong>واگرد</strong> آن را برمی‌گرداند. یک شناسه را در فهرست انتخاب کنید تا به المان روی نقشه بروید. نقطه در <strong>ویژگی‌ها</strong> و ردیف <strong>پاک کردن مقدار اختصاصی</strong> در منوی سلول <strong>جدول‌ها</strong> هر بار یک مقدار اختصاصی را پاک می‌کنند.</p>';
$ec_lang['lpn_guide_scn_scope_term']='آنچه یک سناریو می‌تواند و نمی‌تواند اختصاصی کند';
$ec_lang['lpn_guide_scn_scope_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>ویژگی‌ها</strong></td><td>هر ویژگی یک گره یا اتصال به‌جز آنچه در زیر آمده، از جمله موقعیت آن، فعال بودن آن، و نوع آن (<strong>تغییر نوع</strong>). یک متن می‌تواند واژه‌ها، موقعیت، اندازه، ترازبندی، پررنگی، زاویه و نمایش داده شدن خود را اختصاصی کند. یک شکل می‌تواند نمایش داده شدن خود را اختصاصی کند. یک ویژگی سفارشی همیشه می‌تواند اختصاصی شود. ویژگی‌ها در دسته‌های <strong>فیزیکی</strong>، <strong>مصرف</strong>، <strong>توپولوژی فعال</strong>، <strong>تنظیمات اولیه</strong>، <strong>جزء</strong>، <strong>جریان آتش‌نشانی</strong>، <strong>هزینهٔ انرژی</strong>، <strong>ویژگی‌های سفارشی</strong>، متن، <strong>ارائه</strong> و <strong>محاسبه</strong> نگه داشته می‌شوند.</td></tr><tr><td><strong>تنظیمات</strong></td><td>تنظیماتی که با پروژه ذخیره می‌شوند، به‌جز آنچه در زیر آمده: گزینه‌های محاسبه (برای نمونه ضریب مصرف، کل مدت اجرا، گام زمانی هیدرولیکی و روش اصطکاک)، الگوی مصرف پیش‌فرض، مقدارهایی که به المان‌های جدید داده می‌شود، و تنظیمات ارائه (اندازه‌ها، رنگ‌ها، برچسب‌ها، کانتورها، نمای نقشه و نمودارهای سری زمانی روی نقشه).</td></tr><tr><td><strong>در همهٔ سناریوها یکسان</strong></td><td>شناسه، <strong>توضیح</strong> و <strong>تگ</strong> یک المان؛ گره‌های انتهایی و خم‌های یک اتصال؛ مشترک‌ها و نقطه‌های یک شکل؛ واحدها و دستگاه مختصات؛ و محتویات <strong>کتابخانه‌ها</strong> (الگوها، منحنی‌ها، انواع لوله، فهرست‌های اتصالات، و کنترل‌ها و قاعده‌های هر مجموعهٔ کنترل). ویرایش هر یک از این‌ها هر سناریو را تغییر می‌دهد. یک سناریو می‌تواند المانی را به منحنی، نوع لوله، فهرست اتصالات یا الگوی دیگری ارجاع دهد، و می‌تواند مجموعهٔ کنترل دیگری را برگزیند، اما نمی‌تواند آنچه را در آن‌هاست تغییر دهد.</td></tr></tbody></table>';
$ec_lang['lpn_guide_scn_example_term']='مثال روی Net1';
$ec_lang['lpn_guide_scn_example_def']='<p>مثال Net1 را باز کنید. مقایسهٔ زیر سناریوهای خود مثال را نیز فهرست می‌کند، یعنی روز بیشینه، ساعت اوج و فرزندان شکستگی لولهٔ اصلی آن‌ها، که در اینجا به کار نمی‌روند. <strong>آب</strong>، <strong>سناریوها</strong>، <strong>سناریوی جدید…</strong> را انتخاب کنید، لولهٔ بزرگ‌تر را تایپ کنید و روی <strong>تأیید</strong> کلیک کنید. لولهٔ 10 را روی نقشه انتخاب کنید و در <strong>ویژگی‌ها</strong> برای <strong>قطر</strong> 24 وارد کنید؛ پایه 18 اینچ دارد که زیر میدان به‌صورت سناریوی پایه: 18 نشان داده می‌شود. پایه را در فهرست <strong>سناریوها</strong> انتخاب کنید، دوباره <strong>سناریوی جدید…</strong> را انتخاب کنید، روز بیشینه 1.8 را تایپ کنید و در <strong>تنظیمات</strong>، <strong>محاسبه</strong>، <strong>هیدرولیک</strong> برای <strong>ضریب مصرف</strong> 1.8 وارد کنید. سپس <strong>آب</strong>، <strong>گزارش‌ها</strong>، <strong>مقایسهٔ سناریوها</strong> را انتخاب کنید.</p><table class="lpn-notes-table"><tbody><tr><td></td><td></td><td></td><td colspan="3"><strong>کمترین فشار</strong></td><td colspan="3"><strong>بیشترین سرعت</strong></td></tr><tr><td><strong>سناریو</strong></td><td><strong>تعداد مقادیر اختصاصی</strong></td><td><strong>ضریب مصرف</strong></td><td><strong>گره</strong></td><td><strong>فشار (psi)</strong></td><td><strong>زمان (hr)</strong></td><td><strong>اتصال</strong></td><td><strong>سرعت (ft/sec)</strong></td><td><strong>زمان (hr)</strong></td></tr><tr><td>پایه</td><td>0</td><td>1</td><td>N32</td><td>108</td><td>14:00</td><td>L11</td><td>2.76</td><td>16:00</td></tr><tr><td>لولهٔ بزرگ‌تر</td><td>1</td><td>1</td><td>N32</td><td>109</td><td>14:00</td><td>L11</td><td>2.87</td><td>16:00</td></tr><tr><td>روز بیشینه 1.8</td><td>1</td><td>1.8</td><td>N32</td><td>15.78</td><td>9:00</td><td>L10</td><td>3.49</td><td>9:00</td></tr></tbody></table><p>کل مدت اجرا در هر سه 24:00 است، پس هر کمترین فشار و بیشترین سرعت، مقدار حدی در طول روز در زمان نشان‌داده‌شده است. لولهٔ بزرگ‌تر کمترین فشار را حدود 1 psi بالا می‌برد. ضریب 1.8 آن را در ساعت 9:00 به 15.78 psi پایین می‌آورد و بیشترین سرعت به لولهٔ 10 می‌رود. هر سناریو یک مقدار اختصاصی دارد و پایه مقدارهای خود را نگه می‌دارد.</p>';
$ec_lang['lpn_guide_scn_notes_term']='نکته‌هایی که باید دانست';
$ec_lang['lpn_guide_scn_notes_def']='<ul><li>مقدار اختصاصی برابر با مقدار به ارث رسیده همچنان مقدار اختصاصی است. شمرده می‌شود و <strong>مدیر مقادیر اختصاصی</strong> آن را نشانه‌گذاری می‌کند (همان).</li><li><strong>حالت پایه</strong> تنظیمی برای این مرورگر است، نه برای پروژه. برای پروژه‌ای که سناریوها و گزینه‌های جایگزینش را نمی‌تواند نشان دهد غیرفعال است. گزینه‌های جایگزین و <strong>مدیر سناریو</strong> در «سناریوها و گزینه‌های جایگزین چگونه کار می‌کنند» و «سناریوها را چگونه مدیریت کنیم» در بالای همین مدخل شرح داده شده‌اند.</li><li><strong>واگرد</strong> 20 گام را نگه می‌دارد. هر گام سناریوها و سناریوی باز را همراه با ترسیم برمی‌گرداند، پس افزودن، تغییر نام و حذف یک سناریو را می‌توان واگرد کرد.</li><li>برون‌بری فایل EPANET فقط سناریوی باز را می‌نویسد، با مقدارها و موقعیت گره‌هایی که آن سناریو می‌خواند. خود سناریوها فقط در فایل پروژه ثبت می‌شوند.</li></ul>';
// The Scenario comparison chapter beyond its opening paragraphs (lpn_guide_text_scncmp_box), copied into
// the box's entry by renderGuideBoxes() from <template id="lpn_guide_more_lpn_scncmp_box">. Task 785.
$ec_lang['lpn_guide_cmp_cols_term']='جدول چه چیزی را نگه می‌دارد';
$ec_lang['lpn_guide_cmp_cols_def']='<table class="lpn-notes-table"><tbody><tr><td>سناریو</td><td>نام سناریو. سناریوی باز با (اکنون باز) نشانه‌گذاری شده است.</td></tr><tr><td><strong>تعداد مقادیر اختصاصی</strong></td><td>مقادیر اختصاصی خود سناریو، شمرده‌شده مانند فهرست <strong>سناریوها</strong>. یک گزینهٔ محاسبه مانند ضریب مصرف یکی شمرده می‌شود، و مقدار اختصاصی برابر با مقدار به ارث رسیده نیز شمرده می‌شود.</td></tr><tr><td><strong>ضریب مصرف</strong>، <strong>کل مدت اجرا</strong>، <strong>گام زمانی هیدرولیکی</strong></td><td>مقدارهایی که سناریو با آن‌ها حل شد، مقدار خودش یا مقدار پروژه. سناریوی حالت پایدار برای گام زمانی خط تیره نشان می‌دهد.</td></tr><tr><td><strong>کمترین فشار</strong>: <strong>گره</strong>، <strong>فشار</strong>، <strong>زمان (hr)</strong></td><td>کمترین فشار در یک گره، در سه ستون: شناسهٔ گره، فشار و زمان رخ دادنش. مخزن‌ها و تانک‌ها کنار گذاشته می‌شوند زیرا هر کدام هد ثابت دارند.</td></tr><tr><td><strong>بیشترین سرعت</strong>: اتصال، <strong>سرعت</strong>، <strong>زمان (hr)</strong></td><td>بیشترین سرعت در یک لوله یا شیر، در سه ستون: شناسهٔ اتصال، سرعت و زمان رخ دادنش. پمپ‌ها کنار گذاشته می‌شوند.</td></tr></tbody></table>';
$ec_lang['lpn_guide_cmp_run_term']='سناریوهای حالت پایدار و بازهٔ زمانی';
$ec_lang['lpn_guide_cmp_run_def']='<p>سناریویی که <strong>کل مدت اجرا</strong>ی آن بیشتر از 0 است، در تمام دوره با موتور EPANET اجرا می‌شود. کمترین فشار و بیشترین سرعت آن مقدارهای حدی در هر گام زمانی است، هر کدام با زمان خود. سناریویی که <strong>کل مدت اجرا</strong>ی آن 0 است در یک لحظه حل می‌شود. کل مدت اجرا یکی از گزینه‌هایی است که یک سناریو می‌تواند اختصاصی کند، پس یک جدول می‌تواند هر دو نوع را نگه دارد.</p>';
$ec_lang['lpn_guide_cmp_notes_def']='<ul><li>سناریویی که حل نشود به‌جای دو نتیجه‌اش دلیل را نشان می‌دهد، برای نمونه اینکه پس از غیرفعال شدن یک لوله، گرهی راهی به منبع ندارد. سناریوهای دیگر همچنان حل می‌شوند. سناریویی که همگرا نشد آخرین نتیجه‌های خود و یک پیام را نشان می‌دهد.</li><li>بلوک بالای جدول، <strong>در همهٔ سناریوها یکسان</strong>، روش اصطکاک، واحدها، دقت و بیشترین تعداد تلاش را بیان می‌کند. تنظیمی که میان سناریوها فرق دارد از این بلوک کنار گذاشته می‌شود.</li><li>آستانهٔ قبول یا رد وجود ندارد. عددها را با معیارهای طراحی سامانهٔ مدل‌شده بخوانید.</li><li>مثال مدخل <strong>مدیر سناریو</strong> سناریوها را روی Net1 مقایسه می‌کند.</li></ul>';
// The Libraries chapter, in the entry for the Libraries box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_library_box">. Written from the code and held by
// dev/lpn-spike/user-guide-library-harness.js.
$ec_lang['lpn_guide_lib_kinds_term']='هر بخش چه چیزی را نگه می‌دارد';
$ec_lang['lpn_guide_lib_kinds_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>الگوها</strong></td><td>فهرستی از ضریب‌ها که تا هر مدت که یک اجرا طول بکشد تکرار می‌شود، یک ضریب برای هر گام زمانی الگو. یک الگوی جدید 24 ضریب 1 است. چسباندن یک ستون صفحه‌گسترده جعبهٔ <strong>ضریب‌ها</strong> را پر می‌کند. الگوی مصرف پیش‌فرض با (پیش‌فرض) نشانه‌گذاری شده و در <strong>تنظیمات</strong>، <strong>محاسبه</strong>، <strong>هیدرولیک</strong> انتخاب می‌شود.</td></tr><tr><td><strong>منحنی‌ها</strong></td><td>چهار نوع، که به‌عنوان <strong>نوع منحنی</strong> انتخاب می‌شوند: <strong>هد پمپ</strong>، <strong>بازده پمپ</strong>، <strong>حجم تانک</strong> و <strong>افت هد شیر</strong>. نقطه‌ها در جدولی وارد می‌شوند که یک ستون چسبانده‌شده از صفحه‌گسترده یا خط‌های کپی‌شده از یک فایل EPANET را می‌پذیرد. منحنی هد پمپ با یک نقطه یا با سه نقطه که از دبی صفر آغاز شوند برازش می‌شود و خط <strong>معادله</strong> برازش را نشان می‌دهد؛ یک نقطه به‌عنوان نقطهٔ طراحی خوانده می‌شود، با هد بسته برابر با 1.33334 برابر هد آن و بیشترین دبی برابر با 2 برابر دبی آن، همان‌طور که EPANET می‌خواند. هر منحنی هد پمپ دیگر، و هر یک از انواع دیگر، نقطه‌هایش را با خط راست وصل می‌کند. یک پمپ یا شیر منحنی خود را در <strong>ویژگی‌ها</strong> بیان می‌کند، جایی که آخرین گزینهٔ فهرست منحنی‌ها، <strong>ویرایش منحنی‌ها…</strong>، این بخش را باز می‌کند.</td></tr><tr><td><strong>انواع لوله</strong></td><td>تعریفی از قطر، زبری و ضریب‌های واکنش که چند لوله به آن ارجاع می‌دهند. یک ویژگی را می‌توان در تعریف خالی گذاشت و سپس برای هر لوله وارد کرد. در <strong>ویژگی‌ها</strong>، مقدارهایی که یک نوع لوله بیان می‌کند غیرفعال‌اند، و <strong>جداکردن از نوع لوله</strong> آن‌ها را در لوله کپی می‌کند و لوله را از استفاده از آن نوع بازمی‌دارد.</td></tr><tr><td><strong>اتصالات</strong></td><td>فهرست اتصالات با مقدار برای هر کدام، که برای یک لوله یا نوع لوله به یک ضریب افت موضعی (جزئی)، k، جمع می‌شود. اتصالات پیشنهادی سیزده مورد جدول 3.3 راهنمای کاربر EPANET 2.2 و <strong>اتصال دیگر</strong> هستند. انتخاب یکی ضریب آن را در ردیف کپی می‌کند، جایی که می‌توان آن را تغییر داد.</td></tr><tr><td><strong>کنترل‌ها</strong></td><td>هر کدام یک عبارت به نحو EPANET، مانند <code>LINK id OPEN IF NODE id BELOW value</code>. زیر هر کدام، جعبه می‌گوید فهمیده شده است یا نه.</td></tr><tr><td><strong>قواعد</strong></td><td>هر کدام چند خط به نحو EPANET: RULE، IF، AND، OR، THEN، ELSE و PRIORITY. زیر هر کدام، جعبه می‌گوید خوانده شده است یا نه.</td></tr></tbody></table>';
$ec_lang['lpn_guide_lib_refs_term']='تغییر نام، حذف، و آنچه به یک مورد ارجاع می‌دهد';
$ec_lang['lpn_guide_lib_refs_def']='<p>یک شناسه در بخش خودش تغییر می‌کند. شناسهٔ خالی، یا شناسه‌ای که در همان بخش پیش‌تر استفاده شده، پذیرفته نمی‌شود. تغییر نام یک مورد هر ارجاع به آن را در پایه و در هر سناریو جابه‌جا می‌کند. برای یک الگو، ارجاع‌ها عبارت‌اند از الگوی مصرف یک گره و الگوی هر دستهٔ مصرف آن، الگوی مصرف یک مشترک، الگوی هد یک مخزن، الگوی سرعت یک پمپ، و الگوی مصرف پیش‌فرض.</p><p>الگویی که در حال استفاده است قابل حذف است و هر ارجاع به آن پاک می‌شود. اگر الگوی مصرف پیش‌فرض بود، یک اعلان می‌گوید گره‌های بدون الگو اکنون از چه استفاده می‌کنند. منحنی، نوع لوله یا فهرست اتصالاتی که در حال استفاده است حذف نمی‌شود. پیام نام المان‌هایی را که از آن استفاده می‌کنند می‌گوید، و باید پیش‌تر به هر کدام منحنی دیگری داده شود یا از نوع یا فهرست جدا شوند.</p>';
$ec_lang['lpn_guide_lib_scn_term']='کتابخانه‌ها و سناریوها';
$ec_lang['lpn_guide_lib_scn_def']='<p><strong>کتابخانه‌ها</strong> در هر سناریو یکسان‌اند. یک سناریو می‌تواند المانی را به منحنی، نوع لوله، فهرست اتصالات یا الگوی دیگری ارجاع دهد، که مقدار اختصاصی آن المان است، اما محتوای یک مورد اختصاصی نمی‌شود. ویرایش یک الگو، منحنی، نوع لوله یا فهرست اتصالات آن را برای هر سناریو تغییر می‌دهد، هر سناریویی که باز باشد. دربارهٔ مجموعهٔ کنترل نیز همین درست است: یک سناریو برمی‌گزیند که از کدام مجموعهٔ کنترل استفاده کند، اما ویرایش کنترل‌ها و قاعده‌های درون یک مجموعه، آن مجموعه را برای هر سناریویی که آن را اجرا می‌کند تغییر می‌دهد. الگوی مصرف پیش‌فرض یک تنظیم است نه یک مورد، و یک سناریو می‌تواند الگوی خودش را داشته باشد.</p><p>کنترل یا قاعده‌ای که نام المانی را می‌برد که در سناریوی باز غیرفعال است در اجرای آن سناریو نادیده گرفته می‌شود، و جعبهٔ <strong>کتابخانه‌ها</strong> آن را فهرست می‌کند. آنکه نام المانی را می‌برد که پروژه ندارد نیز با یک هشدار نادیده گرفته می‌شود.</p>';
$ec_lang['lpn_guide_lib_ctl_term']='کنترل‌ها و قاعده‌ها در یک اجرا';
$ec_lang['lpn_guide_lib_ctl_def']='<p>یک کنترل یک عبارت واحد است، برای مثال LINK 10 OPEN AT TIME 1. یک قاعده بلوکی از خطوط است که با RULE آغاز می‌شود. هر زبانی که صفحه داشته باشد، واژه‌های کلیدی را به انگلیسی و عددها را در واحدهای پروژه تایپ کنید. <strong>افزودن یک کنترل</strong> عبارتی را که از این شبکه ساخته شده درج می‌کند، آمادهٔ ویرایش.</p><p>کنترل‌ها و قاعده‌ها نتیجه را فقط در شبیه‌سازی دورهٔ گسترده تغییر می‌دهند، یعنی وقتی <strong>کل مدت اجرا</strong> بیشتر از 0 است. حل حالت پایدار را هیچ‌کدام تغییر نمی‌دهند. هر دو با پروژه ذخیره و در فایل EPANET نوشته می‌شوند.</p>';
$ec_lang['lpn_guide_lib_import_term']='وارد کردن کتابخانه‌ها از پروژهٔ دیگر';
$ec_lang['lpn_guide_lib_import_def']='<p><strong>فایل</strong>، <strong>وارد کردن…</strong>، <strong>کتابخانه‌ها…</strong> فایل پروژهٔ دیگری را باز می‌کند و کتابخانه‌های کامل را از آن در این پروژه کپی می‌کند. موردی که نامش در اینجا پیش‌تر استفاده شده رد و فهرست می‌شود، پس چیزی که پیش‌تر در اینجا بود تغییر نمی‌کند. وقتی فایل و پروژه یک کمیت را در واحدهای متفاوت بیان کنند هشداری نشان داده می‌شود، و موردها همان‌طور که نوشته شده‌اند وارد می‌شوند. <strong>انواع لوله</strong>‌ای که به فهرست اتصالاتی ارجاع می‌دهند که این پروژه ندارد فهرست می‌شوند؛ برای رفع آن‌ها کتابخانهٔ اتصالات را از همان فایل وارد کنید.</p>';
$ec_lang['lpn_guide_lib_example_def']='<p>مثال Net1 را باز کنید و <strong>آب</strong>، <strong>کتابخانه‌ها</strong> را انتخاب کنید. <strong>الگوها</strong> الگوی 1، Demand Pattern را نگه می‌دارد، با 12 ضریب به فاصلهٔ 2:00 که 24:00 را می‌پوشاند، با نشانهٔ (پیش‌فرض). <strong>منحنی‌ها</strong> منحنی 1، Pump Curve for Pump 9 را نگه می‌دارد، یک منحنی <strong>هد پمپ</strong> با یک نقطه، 1500 gpm در 250 ft. <strong>کنترل‌ها</strong> دو عبارت دارد: نخستین اتصال 9 را وقتی گره 2 زیر 110 می‌افتد باز می‌کند، و دومی وقتی گره 2 از 140 بالاتر می‌رود آن را می‌بندد. <strong>قواعد</strong> دو قاعده دارد که ساعت و تراز تانک 2 را آزمایش می‌کنند.</p><p><strong>آب</strong>، <strong>محاسبه</strong> و سپس <strong>آب</strong>، <strong>گزارش‌ها</strong>، <strong>تغییرهای وضعیت</strong> را انتخاب کنید. پمپ L9 اکنون در 10:00 بسته، در 15:00 باز و در 21:00 بسته است، و تانک N2 در 22:00 اکنون در حال تخلیه است. در <strong>کنترل‌ها</strong>، 140 را در کنترل دوم به 135 تغییر دهید و دوباره <strong>آب</strong>، <strong>محاسبه</strong> را انتخاب کنید. آخرین بسته شدن به 20:00 می‌رود، و تانک N2 در 21:00 اکنون در حال تخلیه است.</p>';
$ec_lang['lpn_guide_lib_notes_def']='<ul><li>یک الگو تا هر مدت که یک اجرا طول بکشد تکرار می‌شود، پس لازم نیست کل اجرا را بپوشاند.</li><li>فایل EPANET جایی برای نوع لوله یا فهرست اتصالات ندارد. فایل عددهایی را که هر لوله می‌خواند حمل می‌کند، و برون‌بری می‌گوید کدام لوله‌ها تخت شدند.</li><li>مکان و اندازهٔ جعبهٔ <strong>کتابخانه‌ها</strong> در این مرورگر نگه داشته می‌شود. موردها با پروژه ذخیره می‌شوند.</li></ul>';
// The Properties chapter, in the entry for the Properties box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_popup">. Held by dev/lpn-spike/user-guide-properties-harness.js.
$ec_lang['lpn_guide_prop_open_term']='باز کردن ویژگی‌ها';
$ec_lang['lpn_guide_prop_open_def']='<p>در حالت <strong>انتخاب</strong>، روی یک گره، اتصال، متن یا مشترک کلیک کنید تا <strong>ویژگی‌ها</strong> در کنار آن، یا در جایی که جعبه آخرین بار به آنجا برده شده، باز شود. روی المان دیگری Shift-کلیک کنید تا به انتخاب افزوده شود. وقتی بیش از یک المان انتخاب شده باشد، جعبه آنچه را می‌توان یکجا روی همهٔ آن‌ها تنظیم کرد فهرست می‌کند (چند المان انتخاب‌شده، در زیر را ببینید). یک شکل جعبهٔ <strong>ویژگی‌ها</strong> ندارد، زیرا نقطه‌هایش روی نقشه ویرایش می‌شوند.</p><p>منوی کلیک راست یک گره یا اتصال، <strong>کپی ویژگی‌ها</strong>، <strong>چسباندن ویژگی‌ها به انتخاب</strong> و <strong>نمودار سری زمانی</strong> را دارد. روی صفحهٔ لمسی، المان را نگه دارید تا همان منو باز شود. <strong>نمودار سری زمانی</strong> به نتیجه‌های شبیه‌سازی بازهٔ زمانی نیاز دارد.</p>';
$ec_lang['lpn_guide_prop_edit_term']='ویرایش یک مقدار';
$ec_lang['lpn_guide_prop_edit_def']='<p>مقدار وقتی اثر می‌کند که میدان تأیید شود، با ترک آن یا فشار دادن Enter. مقدار در واحدی که در برچسبش آمده بدون تبدیل خوانده می‌شود، و برچسب نقشه، <strong>جدول‌ها</strong> و نتیجه‌ها دنبال آن می‌آیند. مقدارهای محاسبه‌شده ردیف‌های فقط‌خواندنی‌اند و جعبه‌ای برای تایپ ندارند. برای یک اتصال پس از ورودی‌هایش می‌آیند، و برای یک گره در میان آن‌ها قرار دارند. آن‌ها نتیجه‌های آخرین محاسبه، در زمان نشان‌داده‌شده‌اند، و وقتی <strong>محاسبهٔ خودکار</strong> بدون علامت است نتیجه‌های آخرین <strong>محاسبه</strong>‌اند.</p><p>لوله‌ای که از یک نوع لوله استفاده می‌کند مقدارهایی را که آن نوع بیان می‌کند غیرفعال نشان می‌دهد. روی <strong>جداکردن از نوع لوله</strong> کلیک کنید تا آن مقدارها در لوله کپی شوند و آن‌ها را همان‌جا ویرایش کنید.</p>';
$ec_lang['lpn_guide_prop_id_term']='شناسه';
$ec_lang['lpn_guide_prop_id_def']='<p>شناسه در نوار عنوان ویرایش می‌شود. نمی‌تواند فاصله یا علامت نقل‌قول داشته باشد، و شناسهٔ یک گره نمی‌تواند شناسهٔ گره دیگر باشد، و شناسهٔ یک اتصال نمی‌تواند شناسهٔ اتصال دیگر باشد. یک گره و یک اتصال می‌توانند شناسهٔ یکسان داشته باشند. شناسهٔ ردشده شناسهٔ قدیمی را نگه می‌دارد و پیامی نشان می‌دهد. تغییر نام یک المان مقادیر اختصاصی سناریوی آن را با آن می‌برد.</p>';
$ec_lang['lpn_guide_prop_scn_term']='در یک سناریو';
$ec_lang['lpn_guide_prop_scn_def']='<p>در سناریویی غیر از پایه، ویرایش مقداری که سناریوها می‌توانند اختصاصی کنند به‌صورت مقدار اختصاصی سناریوی باز ذخیره می‌شود، و ردیف در سمت چپش نشانه‌گذاری می‌شود. مدخل <strong>مدیر سناریو</strong> نشانه‌ها را شرح می‌دهد و آنچه را در هر سناریو یکسان است فهرست می‌کند: شناسه، <strong>توضیح</strong> و <strong>تگ</strong> یکسان‌اند. مشترک مقدار سناریویی ندارد. عوض کردن سناریو <strong>ویژگی‌ها</strong> را روی همان المان باز نگه می‌دارد و مقدارهای سناریویی را که اکنون باز است نشان می‌دهد.</p>';
$ec_lang['lpn_guide_prop_multi_term']='چند المان انتخاب‌شده';
$ec_lang['lpn_guide_prop_multi_def']='<p>عنوان، برای نمونه، 2 انتخاب‌شده را می‌خواند. جعبه برای هر نوع المان در انتخاب یک بخش دارد، با عنوان نام آن نوع و شمار المان‌های آن، مانند لوله‌ها (2)، و هر بخش را می‌توان جمع کرد. یک بخش ویژگی‌هایی را فهرست می‌کند که <strong>جدول‌ها</strong> ستون آن‌ها را دارد و می‌توان آن‌ها را روی هر المان آن بخش تنظیم کرد. نتیجه‌ها و مقدارهایی که یک نوع لوله بیان می‌کند فهرست نمی‌شوند. یک ردیف مقداری را که المان‌ها مشترکاً دارند نشان می‌دهد، یا متفاوت وقتی فرق دارند.</p><p>تایپ یک مقدار در یک ردیف آن را روی هر المانی از آن نوع در انتخاب تنظیم می‌کند. ردیفی که دست نخورده باشد چیزی نمی‌نویسد. یک اعلان شمار را می‌گوید، مانند تنظیم قطر (in) روی 2.، و یک <strong>واگرد</strong> کل ردیف را برمی‌گرداند. در سناریویی غیر از پایه مقدارها به‌صورت مقدار اختصاصی ذخیره می‌شوند.</p>';
$ec_lang['lpn_guide_prop_example_def']='<p>مثال Net1 را باز کنید و روی لولهٔ 10 کلیک کنید. <strong>ویژگی‌ها</strong> ورودی‌ها و سپس نتیجه‌ها را در زمان نشان‌داده‌شده: <strong>دبی</strong> 1866.2 gpm، <strong>سرعت</strong> 2.4 ft/sec و <strong>افت هد</strong> 19.12 ft H2O.</p><p>روی لولهٔ 113 کلیک کنید و روی لولهٔ 31 Shift-کلیک کنید. عنوان 2 انتخاب‌شده را می‌خواند، تنها بخش لوله‌ها (2) است، و <strong>قطر</strong> متفاوت را نشان می‌دهد، زیرا لولهٔ 31 برابر 6 in و لولهٔ 113 برابر 8 in است. برای <strong>قطر</strong> 10 وارد کنید. اعلان تنظیم <strong>قطر</strong> (in) روی 2. را می‌خواند، هر دو لوله 10 in هستند، و یک <strong>واگرد</strong> آن‌ها را به 6 و 8 in برمی‌گرداند.</p>';
// The Settings chapter, in the entry for the Settings box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_settings_box">. Held by dev/lpn-spike/user-guide-settings-harness.js.
$ec_lang['lpn_guide_set_where_term']='بخش‌ها، و جایی که تنظیمات ذخیره می‌شوند';
$ec_lang['lpn_guide_set_where_def']='<p>فهرست سمت چپ جعبه به یک بخش یا یک زیرعنوان می‌پرد. بخش‌ها عبارت‌اند از <strong>بصری‌سازی</strong> (<strong>برچسب‌های گره</strong>، <strong>رنگ‌های گره</strong>، <strong>برچسب‌های اتصال</strong>، <strong>رنگ‌های اتصال</strong>، <strong>مشترک</strong>، و <strong>همه</strong>)، <strong>نقشه</strong>، <strong>صفحه</strong>، <strong>المان‌ها</strong> (<strong>پیشوندهای شناسه</strong>، <strong>مقادیر ایجاد</strong>، و <strong>ویژگی‌های سفارشی</strong>)، <strong>محاسبه</strong> (<strong>حل‌کننده</strong>، <strong>واحدها</strong>، <strong>زمان</strong>، <strong>هیدرولیک</strong>، <strong>انرژی</strong> و <strong>کیفیت آب</strong>)، و <strong>اعتبارها</strong>. هر زیرعنوان می‌گوید تنظیماتش <strong>همراه پروژه ذخیره می‌شود</strong> یا <strong>در این مرورگر ذخیره می‌شود</strong>. همه چیز با پروژه ذخیره می‌شود، به‌جز تنظیمات زیر <strong>صفحه</strong> و یک ردیف در <strong>حل‌کننده</strong>، <strong>نمایش جعبهٔ پیشرفت اجرا</strong>، که روی خود ردیف با <strong>در این مرورگر ذخیره می‌شود</strong> نشانه‌گذاری شده است.</p><p>زبانهٔ <strong>تنظیمات</strong> در <strong>جدول‌ها</strong> همان تنظیمات را به‌صورت ردیف‌ها با <strong>دسته</strong> و <strong>مقدار</strong>شان فهرست می‌کند، پس یک تنظیم را آنجا نیز می‌توان یافت و بررسی کرد.</p>';
$ec_lang['lpn_guide_set_search_term']='جست‌وجو';
$ec_lang['lpn_guide_set_search_def']='<p>یک یا چند واژه را در <strong>جست‌وجوی تنظیمات</strong> بنویسید تا فقط تنظیماتی فهرست شوند که همهٔ آن‌ها را در نام یا در راهنما دارند. واژه‌ای که با یک عنوان جور باشد هر تنظیم زیر آن عنوان را نشان می‌دهد. برای نمونه، «تیرگی» <strong>تیرگی نماد (۰ تا ۱)</strong> و <strong>تیرگی تصویر پس‌زمینه (۰ تا ۱)</strong> را فهرست می‌کند؛ «تیرگی نماد» فقط اولی را؛ و «نشتی‌ها» <strong>توان آب‌پاش</strong> را که راهنمایش از نشتی‌ها نام می‌برد و نامش نمی‌برد. جست‌وجو هیچ تنظیمی را تغییر نمی‌دهد.</p>';
$ec_lang['lpn_guide_set_scn_term']='تنظیمات در یک سناریو';
$ec_lang['lpn_guide_set_scn_def']='<p>در سناریویی غیر از پایه، مقداری که برای تنظیمی تایپ می‌شود که سناریوها می‌توانند اختصاصی کنند به‌صورت مقدار اختصاصی ذخیره می‌شود، و ردیف با نقطهٔ توپر نشانه‌گذاری می‌شود. مثلث تنظیمی را نشان می‌دهد که سناریوهای زیر سناریوی باز آن را اختصاصی کرده‌اند. مدخل <strong>مدیر سناریو</strong> فهرست می‌کند کدام تنظیم‌ها را می‌توان اختصاصی کرد. واحدها در هر سناریو یکسان‌اند. بازگردانی مقادیر پیش‌فرض بیرون از پایه کم‌رنگ است، و اعمال این مقدارهای المان جدید روی هر المان موجود آنجا رد می‌شود، زیرا خود ترسیم را تغییر می‌دهد.</p>';
$ec_lang['lpn_guide_set_units_term']='تغییر یک واحد';
$ec_lang['lpn_guide_set_units_def']='<p>هر کمیت واحد خودش را در <strong>واحدها</strong> دارد. وقتی مقدارهای پروژه در آن واحد وارد شده باشند، تغییر آن ابتدا پرسشی می‌پرسد. <strong>تبدیل</strong> عددها را با تبدیل واحد بازنویسی می‌کند، گردشده تا <strong>ارقام اعشار</strong> که می‌دهید (خالی یعنی بدون گرد کردن)، پس شبکه از نظر فیزیکی همان می‌ماند؛ یک <strong>واگرد</strong> عددها و واحد را برمی‌گرداند. <strong>نگه‌داشتن</strong> هر عدد را همان‌طور که تایپ شده می‌گذارد و در واحد جدید می‌خواند. <strong>لغو</strong> همه چیز را همان‌طور که بود می‌گذارد.</p><p>مثال روی Net1: برای <strong>قطر</strong> در <strong>واحدها</strong> mm را انتخاب کنید. با خالی بودن میدان، <strong>تبدیل</strong> 13 مقدار را بازنویسی می‌کند، و لولهٔ 10 برابر 457.2 mm خوانده می‌شود. <strong>نگه‌داشتن</strong> 13 مقدار را دست‌نخورده می‌گذارد، و لولهٔ 10 برابر 18 mm خوانده می‌شود.</p>';
$ec_lang['lpn_guide_set_assets_term']='المان‌های جدید، و اعمال مقدارها روی المان‌های موجود';
$ec_lang['lpn_guide_set_assets_def']='<p><strong>پیشوندهای شناسه</strong> و <strong>مقادیر ایجاد</strong> برای المان‌هایی است که از این پس ترسیم می‌شوند. المان‌هایی را که پیش‌تر ترسیم شده‌اند تغییر نمی‌دهند. <strong>اعمال بر همه</strong>، کنار یک <strong>پیشوند شناسه</strong>، به هر المان موجود از آن نوع شناسه‌ای می‌دهد که با آن پیشوند آغاز می‌شود؛ هر کدام شمارهٔ خود را نگه می‌دارد، و شناسه‌ای که به عدد ختم نشود تغییر نمی‌کند. اعمال این مقدارهای المان جدید روی هر المان موجود، پس از یک پرسش، آن ویژگی‌ها را روی هر المان موجود جایگزین می‌کند، اما فقط برای ویژگی‌هایی که برچسب‌هایشان روی نقشه نشان داده می‌شود. <strong>واگرد</strong> آن را برمی‌گرداند.</p>';
$ec_lang['lpn_guide_set_reset_term']='بازگردانی مقادیر پیش‌فرض و از نو آغاز کنید';
$ec_lang['lpn_guide_set_reset_def']='<p>بازگردانی مقادیر پیش‌فرض ابتدا می‌پرسد، و سپس <strong>پیشوندهای شناسه</strong>، مقدارهای المان جدید، تنظیمات حل‌کننده، ظاهر نقشه، موقعیت راهنما و برچسب‌های قابل‌مشاهدهٔ پروژهٔ باز را به مقدارهای اصلی برمی‌گرداند. شبکه تغییر نمی‌کند، پروژه‌های دیگر تأثیری نمی‌بینند، و یک <strong>واگرد</strong> تنظیمات را برمی‌گرداند.</p><p><strong>از نو آغاز کنید</strong> ابتدا می‌پرسد، و سپس هر پروژه، هر تصویر پس‌زمینه، همهٔ تنظیمات و انتخاب‌های واحد ذخیره‌شده در این مرورگر را حذف می‌کند، و صفحه را چنان که یک بازدیدکنندهٔ تازه می‌بیند دوباره بارگذاری می‌کند. قابل واگرد نیست.</p>';
// The Toolbar chapter (Task 785), terms in the Toolbar section above its rows. Held by
// dev/lpn-spike/user-guide-toolbar-harness.js.
$ec_lang['lpn_guide_tb_row_term']='خواندن یک ردیف';
$ec_lang['lpn_guide_tb_row_def']='<p>هر ردیف یک دکمهٔ نوار ابزار است، به ترتیب نوار، با خطی میان گروه‌ها. یک ردیف نماد، نام و راهنمای دکمه را نشان می‌دهد، سپس کلیدهایش را. جایی که یک ردیف منو همان کار را می‌کند، ردیف مسیر منو را نیز پس از واژه‌های همچنین در نشان می‌دهد. کلیک روی یک ردیف دکمه را روی نوار ابزار نشان می‌دهد. هرگز دکمه را اجرا نمی‌کند. وقتی دکمه روی صفحه نیست، ردیف همان ردیف منویی را باز می‌کند که همان کار را می‌کند.</p>';
$ec_lang['lpn_guide_tb_dim_term']='نام‌های کم‌رنگ';
$ec_lang['lpn_guide_tb_dim_def']='<p>نام کم‌رنگ به دکمه‌ای تعلق دارد که اکنون روی صفحه نیست. دکمه‌ای که روی صفحه است کم‌رنگ نیست، چه در آن لحظه بتواند عمل کند چه نتواند. <strong>محاسبه</strong> وقتی <strong>محاسبهٔ خودکار</strong> علامت‌دار است کم‌رنگ است، زیرا دکمه فقط وقتی پدیدار می‌شود که آن تنظیم بدون علامت باشد.</p><p>روی یک تلفن در حالت عمودی، فقط پنج کنترل اجرا روی نوار ابزار می‌مانند. هر نام دیگر کم‌رنگ است، و کلیک روی یکی ردیف منویی را باز می‌کند که همان کار را می‌کند. دکمهٔ <strong>پنل پایینی</strong> ردیف منو ندارد، پس ردیفش فقط می‌تواند بگوید کنترل روی صفحه نیست.</p>';
$ec_lang['lpn_guide_tb_two_term']='دکمه‌های دارای مثلث گوشه';
$ec_lang['lpn_guide_tb_two_def']='<p><strong>نمایش کل نقشه</strong> و <strong>انتخاب یک پنجره</strong> مثلث کوچکی در گوشهٔ پایین راست دارند. فشار دادن دکمه برای بار دوم، بدون فشار دادن چیز دیگری در میان، آن را تغییر می‌دهد: <strong>نمایش کل نقشه</strong> به <strong>بزرگ‌نمایی پنجره‌ای</strong> بدل می‌شود، و <strong>انتخاب یک پنجره</strong> میان شکل‌های پنجره، کمند و چندضلعی می‌چرخد. کلیک روی گوشهٔ <strong>نمایش کل نقشه</strong> بی‌درنگ وارد <strong>بزرگ‌نمایی پنجره‌ای</strong> می‌شود، بدون جا دادن نما.</p>';
// The Menus chapter (Task 785), two terms after the ruled keys table. Held by dev/lpn-spike/user-guide-menus-harness.js.
$ec_lang['lpn_guide_mn_list_term']='خواندن فهرست منو';
$ec_lang['lpn_guide_mn_list_def']='<p>فهرست از خود منوها ترسیم می‌شود: <strong>فایل</strong>، <strong>ویرایش</strong>، <strong>نقشه</strong>، <strong>آب</strong> و <strong>راهنما</strong>، هر کدام زیر عنوان خودش، با ردیف‌های یک منوی کشویی که زیر ردیفی که آن را باز می‌کند تو رفته‌اند و خطی میان گروه‌ها. ردیف‌هایی را که اکنون پنهان‌اند، عنوان‌های درون یک منو، و ردیف‌هایی را که از پروژه یا مرورگر نام می‌گیرند، مانند نام سناریوها، کنار می‌گذارد. تا عمق یک منوی کشویی پیش می‌رود، و برای منوی زبان مدخلی ندارد. ردیفی که اکنون غیرفعال است همچنان فهرست می‌شود، بدون نشانه‌ای که غیرفعال بودنش را نشان دهد. کلیک روی یک ردیف منو و منوی کشویی را با آن ردیف نشان‌داده‌شده باز می‌کند. هرگز ردیف را اجرا نمی‌کند.</p>';
$ec_lang['lpn_guide_mn_kbd_term']='منوها از صفحه‌کلید';
$ec_lang['lpn_guide_mn_kbd_def']='<p>حرف‌های پس از Alt+Shift کلیدهایی در جای ثابت‌اند، F برای <strong>فایل</strong>، E برای <strong>ویرایش</strong>، M برای <strong>نقشه</strong>، W برای <strong>آب</strong>، H برای <strong>راهنما</strong> و L برای زبان، در هر چینش صفحه‌کلید و هر زبانی. پس از F10، حرف یک منو به‌تنهایی آن را باز می‌کند، و Esc روی نوار منو کانون ورودی را به جایی که بود برمی‌گرداند.</p><p>ردیف‌هایی که فقط با اشاره‌گر قابل استفاده‌اند حرف ندارند، و کلیدهای جهت‌دار از آن‌ها می‌گذرند. این‌ها <strong>رأس‌ها</strong>، سه انتخاب ناحیه‌ای، ابزارهای <strong>درج</strong>، <strong>بزرگ‌نمایی پنجره‌ای</strong> و <strong>نماگرفت</strong> را شامل می‌شوند.</p>';
// The Map chapter (Task 785): terms after the ruled keys table. Held by dev/lpn-spike/user-guide-map-harness.js.
$ec_lang['lpn_guide_map_undo_term']='واگرد و ازنو';
$ec_lang['lpn_guide_map_undo_def']='<p>Ctrl+Z آخرین تغییر را واگرد می‌کند، و Ctrl+Y یا Ctrl+Shift+Z آن را ازنو می‌کند. در یک سلول <strong>جدول‌ها</strong>، وقتی سلول فقط انتخاب شده کلیدها به پروژه تعلق دارند، و پس از آغاز تایپ به متن سلول. صفحه آخرین 20 گام را فقط در حافظه نگه می‌دارد، و عوض کردن پروژه آن‌ها را پاک می‌کند. یک گام سناریوها، سناریوی باز و واحدها را همراه با ترسیم برمی‌گرداند.</p>';
$ec_lang['lpn_guide_map_del_def']='<p>Delete یا Backspace انتخاب را حذف می‌کند، مگر هنگام تایپ در یک میدان، که کلید متن میدان را ویرایش می‌کند. وقتی چیزی انتخاب نشده باشد، Delete پیامی نشان می‌دهد که چیزی انتخاب نشده است و Backspace کاری نمی‌کند. یک <strong>واگرد</strong> حذف چند المان را برمی‌گرداند. در سناریویی غیر از پایه، Delete المانی را که در پایه وجود دارد برنمی‌دارد؛ مدخل <strong>مدیر سناریو</strong> شرح می‌دهد چه می‌کند.</p>';
$ec_lang['lpn_guide_map_esc_term']='Esc';
$ec_lang['lpn_guide_map_esc_def']='<p>Escای که یک منو، یک فهرست کشویی یا یک جعبه را می‌بندد کار دیگری نمی‌کند. جعبه‌های <strong>ویژگی‌ها</strong>، <strong>تنظیمات</strong> و <strong>کتابخانه‌ها</strong> فقط وقتی بسته می‌شوند که کانون ورودی در جعبه باشد و اشاره‌گر روی آن. وقتی هیچ‌کدام از این‌ها باز نباشد، Esc ابزار فعال را به <strong>انتخاب</strong> برمی‌گرداند، و در <strong>انتخاب</strong>، انتخاب را پاک می‌کند. لولهٔ نیمه‌ترسیم‌شده با یک Esc رها می‌شود و با دومی به <strong>انتخاب</strong> برمی‌گردد. در یک میدان، Esc به میدان تعلق دارد.</p>';
$ec_lang['lpn_guide_map_letters_term']='حرف‌ها، رقم‌ها و کلیدهای بزرگ‌نمایی';
$ec_lang['lpn_guide_map_letters_def']='<p>W <strong>بزرگ‌نمایی پنجره‌ای</strong> را آغاز می‌کند، A انتخاب یک ناحیه را آغاز می‌کند (فشار دوباره A میان پنجره، کمند و چندضلعی می‌چرخد)، و F یک شکل ترسیم می‌کند. کلید مثبت یا مساوی بزرگ‌نمایی می‌کند و کلید منفی کوچک‌نمایی، به اندازهٔ یک گام چرخ. این کلیدها و رقم‌های 0 تا 9 وقتی کلید دیگری آن‌ها را میان‌بر می‌کند، مانند Ctrl+C، روی نقشه کاری نمی‌کنند، هنگام تایپ در یک میدان کاری نمی‌کنند، و حرف‌های یک منوی باز را به ردیف‌هایش وامی‌گذارند. رقمی که روی سلول انتخاب‌شدهٔ <strong>جدول‌ها</strong> تایپ شود به‌جای انتخاب یک ابزار سلول را بازنویسی می‌کند.</p>';
// The Tables chapter (Task 785): terms after the two ruled key tables. Held by dev/lpn-spike/user-guide-tables-harness.js.
$ec_lang['lpn_guide_tbl_tabs_term']='زبانه‌ها';
$ec_lang['lpn_guide_tbl_tabs_def']='<p>برای باز کردن پنل، روی دکمهٔ <strong>پنل پایینی</strong> کلیک کنید یا <strong>آب</strong>، <strong>جدول‌ها</strong> را انتخاب کنید. زبانه‌های آن، از چپ به راست، <strong>گره‌ها</strong>، <strong>مخزن‌ها</strong>، <strong>تانک‌ها</strong>، <strong>لوله‌ها</strong>، <strong>پمپ‌ها</strong>، <strong>شیرها</strong>، متن، <strong>مشترک‌ها</strong>، <strong>شکل‌ها</strong>، <strong>تنظیمات</strong>، <strong>سناریوها</strong>، <strong>سری زمانی</strong>، <strong>نیم‌رخ</strong>، <strong>فراوانی</strong> و <strong>تراز دبی</strong> هستند. زبانهٔ <strong>سناریوها</strong> وقتی نشان داده می‌شود که <strong>حالت پایه</strong> بدون علامت باشد. عرض، ترتیب و نمایان بودن ستون‌ها در این مرورگر نگه داشته می‌شود، نه در پروژه.</p>';
$ec_lang['lpn_guide_tbl_cell_term']='انتخاب، ورود و ویرایش یک سلول';
$ec_lang['lpn_guide_tbl_cell_def']='<p>یک سلول در یکی از سه حالت است. وقتی فقط انتخاب شده، کلیدهای جهت‌دار از سلولی به سلول دیگر می‌روند، و Ctrl+Z <strong>واگرد</strong> پروژه است. تایپ یک نویسه روی سلول انتخاب‌شده یک ورود را آغاز می‌کند: متن تایپ‌شده جایگزین مقدار می‌شود، و یک کلید جهت‌دار آن را تأیید می‌کند و به سلول بعدی می‌رود. F2 یا دوبار کلیک سلول را برای ویرایش باز می‌کند: نشانگر متن در مقدار است، و کلیدهای جهت‌دار نشانگر را جابه‌جا می‌کنند. در ورود و در ویرایش، Ctrl+Z تایپ را واگرد می‌کند. Esc ورود یا ویرایش را لغو می‌کند و سلول را انتخاب‌شده می‌گذارد.</p>';
$ec_lang['lpn_guide_tbl_fill_term']='پر کردن، پالایه‌ها و سناریوها';
$ec_lang['lpn_guide_tbl_fill_def']='<p>Ctrl+D یک محدودهٔ انتخاب‌شده را از ردیف بالایش به پایین پر می‌کند، و Ctrl+Enter آن را با مقدار سلول فعال پر می‌کند. هر دو ستون <strong>شناسه</strong> و سلول‌های فقط‌خواندنی را دست نمی‌زنند، و یک اعلان می‌گوید چند سلول پر شد و چند سلول تغییر نکرد. Ctrl+Shift+L فقط المان‌های انتخاب‌شده روی نقشه را نشان می‌دهد. با پالایه روشن، Ctrl+A و Ctrl+D فقط روی ردیف‌های نشان‌داده‌شده عمل می‌کنند، و ردیفی که چنان ویرایش شود که دیگر جور نباشد تا وقتی پالایه دوباره اعمال شود می‌ماند.</p><p>در سناریویی غیر از پایه، ویرایش سلول، Ctrl+D، Ctrl+Enter و چسباندن به‌صورت مقدار اختصاصی سناریوی باز ذخیره می‌شوند.</p>';
// The Boxes chapter (Task 785): terms after Tom's two paragraphs. Held by dev/lpn-spike/user-guide-boxes-harness.js.
$ec_lang['lpn_guide_bx_dock_term']='لنگر کردن و زبانه‌ها';
$ec_lang['lpn_guide_bx_dock_def']='<p>گوشهٔ نوار عنوان یک جعبه <strong>قرار دادن در سمت چپ نقشه</strong>، <strong>قرار دادن در سمت راست نقشه</strong> و <strong>شناور</strong> را دارد، و پس از لنگر شدن جعبه، <strong>پنهان‌سازی خودکار</strong>. جعبهٔ لنگرشده ستونی در کنار نقشه است. با <strong>پنهان‌سازی خودکار</strong>، زبانه‌ای روی نواری باریک در لبهٔ نقشه است. زبانه جعبه را با رفتن اشاره‌گر روی آن، پس از 150 ms با ماوس یا قلم، یا با کلیک یا لمس باز می‌کند، و جعبه وقتی اشاره‌گر آن را ترک کرده و کانون ورودی درون آن نیست، وقتی در هر جایی بیرون از آن فشار می‌دهید، یا وقتی Esc را فشار می‌دهید به زبانه‌اش برمی‌گردد. جعبهٔ پنهان‌شده همچنان باز است. ردیف منو یا دکمهٔ نوار ابزاری که آن را باز می‌کند آن را از زبانه‌اش بیرون می‌آورد.</p><p>کشیدن جعبهٔ لنگرشده از نوار عنوانش آن را شناور می‌کند و پنهان‌سازی خودکار را خاموش می‌کند. جعبه‌هایی که در یک سمت لنگر شده‌اند یک عرض مشترک دارند، و نقشه دست‌کم 320 px نگه می‌دارد. زبانه‌ها با کشیدن آن‌ها یا فشار دادن Alt+Up یا Alt+Down روی زبانهٔ دارای کانون ورودی جابه‌جا می‌شوند.</p>';
$ec_lang['lpn_guide_bx_keep_term']='آنچه یک جعبه به یاد می‌آورد';
$ec_lang['lpn_guide_bx_keep_def']='<p>هر جعبه در این مرورگر نگه می‌دارد کجا شناور است، اندازه‌اش، باز بودنش، سمت لنگرش، پنهان‌سازی خودکارش، عرض لنگرشده‌اش و جای زبانه‌اش. <strong>ویژگی‌ها</strong>، <strong>تحلیل بحرانی بودن</strong>، <strong>مقیاس‌دهی مصرف</strong> و <strong>کالیبراسیون</strong> فقط سمت لنگر، پنهان‌سازی خودکار، جای زبانه و باز بودن را نگه می‌دارند؛ جای شناور بودنشان برای یک بارگذاری صفحه می‌ماند. مرورگری که چینش ذخیره‌شده ندارد با لنگر شدن برخی جعبه‌ها به‌صورت زبانه آغاز می‌کند، و تا وقتی یک جعبه تغییر نکند چیزی ذخیره نمی‌شود.</p>';
$ec_lang['lpn_guide_bx_phone_term']='روی تلفن';
$ec_lang['lpn_guide_bx_phone_def']='<p>در 640 px یا باریک‌تر، جعبهٔ لنگرشده همیشه یک زبانهٔ پنهان‌سازی خودکار است و به‌صورت پنلی روی نقشه باز می‌شود. چیزی ثابت نمی‌ماند. جعبه‌ای که لنگر نشده باشد پنجره را پر می‌کند.</p>';
// The Fire flow analysis chapter (Task 785), in the entry for its box. Held by dev/lpn-spike/user-guide-fireflow-harness.js.
$ec_lang['lpn_guide_ff_asks_term']='آنچه از هر گره پرسیده می‌شود';
$ec_lang['lpn_guide_ff_asks_def']='<p>هر گره آزمایش‌شده دو آزمون می‌گیرد، روی یک نسخه از شبکه در گام زمانی روی صفحه و در سناریوی باز. نخستین می‌پرسد گره در حالی که فشار باقی‌مانده را نگه می‌دارد چه دبی‌ای می‌تواند تحویل دهد. دبی‌ای در گره کشیده می‌شود، و حل‌های مکرر آن را محدود می‌کنند، تا سقفی برابر با 10000 gpm. گرهی که در سقف هنوز فشار باقی‌مانده را نگه می‌دارد به‌عنوان تحویل‌دهندهٔ بیش از سقف گزارش می‌شود. آزمون دوم، بررسی طراحی، دبی موردنیاز را در گره می‌کشد و می‌پرسد آیا گره دیگری در حوزهٔ آن زیر <strong>کمترین فشار مجاز در سامانه</strong> می‌افتد، یا لوله‌ای در حوزهٔ آن بالاتر از <strong>بیشترین سرعت مجاز</strong> کار می‌کند. وقتی حوزهٔ آن <strong>هیچ</strong> است بررسی طراحی انجام نمی‌شود.</p><p>گرهی که ویژگی <strong>جریان آتش‌نشانی موردنیاز</strong> خود را دارد در برابر آن مقدار آزمایش می‌شود، و هر گره دیگر در برابر مقدار موجود در جعبه.</p>';
$ec_lang['lpn_guide_ff_result_term']='خواندن نتیجه‌ها';
$ec_lang['lpn_guide_ff_result_def']='<p>خلاصه گره‌هایی را که همهٔ بررسی‌ها را گذراندند، گره‌هایی را که در جریان آتش‌نشانی رد شدند، و گره‌هایی را که بر بقیهٔ سامانه اثر گذاشتند می‌شمارد. جدول برای هر گره آزمایش‌شده فهرست می‌کند <strong>فشار استاتیک</strong> پیش از کشیده شدن هر جریان آتش‌نشانی، <strong>دبی موردنیاز</strong>، <strong>فشار در دبی موردنیاز</strong>، <strong>دبی موجود</strong>، <strong>باقی‌ماندهٔ نگه‌داشته</strong>، <strong>بدترین اثر</strong> و <strong>حد طراحی</strong> بررسی طراحی، شمار <strong>اجراها</strong> که شمار حل‌های کل شبکه است، و <strong>حالت‌های خرابی</strong>. سلول بدون عدد خط تیره نشان می‌دهد، هرگز صفر. گرهی که حل نشد دلیلش را به‌جای عددها نشان می‌دهد. جدول حداکثر 200 گره را چاپ می‌کند و می‌گوید چند گره را چاپ نکرد.</p>';
$ec_lang['lpn_guide_ff_marks_term']='حلقه‌ها، توقف، و یک تحلیل در هر زمان';
$ec_lang['lpn_guide_ff_marks_def']='<p>پس از یک اجرا، دایرهٔ هر گره آزمایش‌شده روی نقشه بر حسب نتیجه‌اش دورگیری می‌شود، و دورگیری‌ها در الگوی خط‌چین و نیز در رنگ فرق دارند. <strong>گره‌های انتخاب‌شده</strong> را انتخاب کنید تا فقط گره‌های انتخاب‌شده روی نقشه آزمایش شوند؛ هر چیز دیگر که انتخاب شده شمرده می‌شود و آزمایش نمی‌شود. <strong>توقف</strong> یک اجرا را پایان می‌دهد و گره‌هایی را که پیش‌تر تمام شده‌اند نگه می‌دارد. تنها یکی از تحلیل‌های جریان آتش‌نشانی، بحرانی بودن و مقیاس‌دهی مصرف در هر زمان اجرا می‌شود.</p>';
$ec_lang['lpn_guide_ff_example_def']='<p>مثال Net1 را باز کنید، <strong>آب</strong>، <strong>تحلیل</strong>، <strong>تحلیل جریان آتش‌نشانی…</strong> را انتخاب کنید، و با جعبه همان‌طور که باز می‌شود روی <strong>اجرا</strong> کلیک کنید. گام زمانی 0:00 است، و اجرا کل شبکه را 135 بار حل می‌کند. هشت گره از نه گره همهٔ بررسی‌ها را می‌گذرانند. گره N32 در جریان آتش‌نشانی رد می‌شود: فشار ایستای آن 111 psi است، در 1000 gpm موردنیاز فقط 1.19 psi می‌ماند، و دبی در دسترس آن 892 gpm است. گره N31 می‌تواند 1339 gpm تحویل دهد، و گره N12 بیش از 10000 gpm.</p>';
// The Criticality analysis chapter (Task 785). Held by dev/lpn-spike/user-guide-criticality-harness.js.
$ec_lang['lpn_guide_cr_case_term']='هر مورد چه می‌کند';
$ec_lang['lpn_guide_cr_case_def']='<p>برای هر اتصال در حوزه، اتصال روی یک نسخه از شبکه غیرفعال می‌شود، و نسخه در گام زمانی روی صفحه در سناریوی باز حل می‌شود. یک اجرا یک حل برای هر اتصال است و یک حل دیگر بدون شکستگی. گرهی که بدون مسیر باز به یک مخزن یا تانک بماند قطع‌شده است: پیش از حل برداشته می‌شود، و مصرفش به‌عنوان <strong>مصرف تأمین‌نشده</strong> شمرده می‌شود. تانک منبع نیست. اتصالی که از دست رفتنش گرهٔ دارای مصرف را بدون مسیر باز به یک مخزن یا گرهٔ تأمین (گره‌ای با مصرف منفی) بگذارد، فارغ از فشارها مردود به شمار می‌آید، و آن گره‌ها در ستون قطع‌شده‌ها پس از عبارت «بدون تأمین مانده» فهرست می‌شوند؛ گرهٔ تأمینی که خودش قطع شده باشد نیز آنجا فهرست می‌شود. در کل شبیه‌سازی، تانک تا زمانی که خالی شود تأمین می‌کند، که ستون خالی‌شدن تانک گزارش می‌دهد، پس گرهٔ تغذیه‌شده فقط از تانک «بدون تأمین مانده» فهرست نمی‌شود. از گره‌های همچنان متصل، <strong>گره‌های زیر حداقل</strong> آن‌هایی را فهرست می‌کند که فشارشان زیر <strong>کمترین فشار مجاز</strong> می‌افتد. گرهی که بدون هیچ شکستی از پیش زیر آن است در برابر هیچ اتصالی شمرده نمی‌شود، و خلاصه می‌گوید چند گره چنین‌اند. <strong>کمترین فشار مجاز</strong> همان تنظیم جعبهٔ «<strong>کمترین فشار مجاز در سامانه</strong>» در <strong>تحلیل جریان آتش‌نشانی</strong> است.</p>';
$ec_lang['lpn_guide_cr_dead_term']='بن‌بست‌ها، و فهرست';
$ec_lang['lpn_guide_cr_dead_def']='<p>اتصال بن‌بست اتصالی است که برداشتنش گره‌هایی را قطع می‌کند که فقط از طریق آن قابل دسترسی‌اند. هرچه آن‌سوی آن است ضرر آن است، پس با <strong>رد کردن بن‌بست‌ها</strong> علامت‌دار اتصال حل نمی‌شود، و خلاصه می‌گوید چند مورد رد شد. فهرست برای هر اتصال <strong>مصرف تأمین‌نشده</strong>، <strong>گره‌های قطع‌شده</strong> و <strong>گره‌های زیر حداقل</strong> را نشان می‌دهد، هر کدام با عدد و پنج شناسهٔ نخست، و کلیک روی یک شناسه روی نقشه به آن می‌رود. اتصال‌هایی که برای سامانه هزینه دارند تا وقتی روی عنوان ستونی کلیک شود تا مرتب شود نخست فهرست می‌شوند، و خلاصه آن‌ها را با شمار اتصال‌های آزمایش‌شده می‌سنجد. <strong>اتصال‌های انتخاب‌شده</strong> را انتخاب کنید تا فقط اتصال‌های انتخاب‌شده روی نقشه شکسته شوند.</p>';
$ec_lang['lpn_guide_cr_example_def']='<p>مثال Net1 را باز کنید، <strong>آب</strong>، <strong>تحلیل</strong>، <strong>تحلیل بحرانی بودن…</strong> را انتخاب کنید، برای <strong>کمترین فشار مجاز</strong> 116 وارد کنید و روی <strong>اجرا</strong> کلیک کنید. گام زمانی 0:00 است، و اجرا کل شبکه را 14 بار حل می‌کند. L9 (پمپ) و L10 فقط تانک را برای تأمین شبکه باقی می‌گذارند، پس هر کدام مردود شمرده می‌شود و گره‌ها را «بدون تأمین مانده» فهرست می‌کند. چهار اتصال از 13 اتصال وقتی از کار می‌افتند یک گره را زیر 116 psi می‌برند: L9 (N10، N11 و N21)، L10 (N11 و N21)، L111 (N21 و N22) و L112 (N21 و N22). دو گره بدون هیچ شکستی از پیش زیر 116 psi هستند و شمرده نمی‌شوند. چون Net1 حلقه‌ای است، از دست دادن یک اتصال هرگز گرهی را قطع نمی‌کند.</p>';
// The Demand scaling chapter (Task 785). Held by dev/lpn-spike/user-guide-demandscale-harness.js.
$ec_lang['lpn_guide_ds_run_def']='<p><strong>اجرا</strong> مصرف‌ها را در گره‌های انتخاب‌شده در <strong>مقیاس مصرف</strong> ضرب می‌کند، روی یک نسخه از شبکه در گام زمانی روی صفحه و در سناریوی باز. دو حل می‌سازد، یکی با مصرف‌ها همان‌طور که هستند و یکی مقیاس‌داده‌شده. نتیجه <strong>کمترین فشارها</strong> و <strong>بیشترین سرعت‌ها</strong> را فهرست می‌کند، هر کدام با مقدار <strong>مقیاس‌دهی‌شده</strong> کنار مقدار <strong>مقیاس‌دهی‌نشده</strong>، که مقداری است که نقشه نشان می‌دهد. هر فهرست ده ردیف دارد، و جعبه می‌گوید چند اتصال را نشان نمی‌دهد. <strong>مقیاس مصرف</strong> افزون بر ضریب مصرف سناریوی باز اعمال می‌شود، و هرگز در پروژه ذخیره نمی‌شود.</p>';
$ec_lang['lpn_guide_ds_find_def']='<p><strong>یافتن</strong> مقیاس‌های مصرف را از 0 تا 20، تا نزدیک‌ترین 0.01، برای بزرگ‌ترین مقیاسی که در آن هر گره انتخاب‌شده دست‌کم <strong>کمترین فشار مجاز</strong> را نگه می‌دارد جست‌وجو می‌کند. مقیاس و کمترین فشار آنجا را گزارش می‌کند، و همین را برای گام بعدی بالاتر، جایی که فشار نخستین بار زیر حد می‌افتد. اگر مصرف‌ها همان‌طور که وارد شده‌اند از پیش گرهی را زیر حد بگذارند، پاسخ با علامت هشدار نشانه‌گذاری می‌شود. اگر هر گره حد را در 20 نگه دارد، پاسخ این را می‌گوید. <strong>توقف</strong> جست‌وجو را بدون پاسخ پایان می‌دهد. <strong>کمترین فشار مجاز</strong> همان تنظیم جعبهٔ «<strong>کمترین فشار مجاز در سامانه</strong>» در <strong>تحلیل جریان آتش‌نشانی</strong> است.</p>';
$ec_lang['lpn_guide_ds_scope_term']='گره‌ها، و گام زمانی';
$ec_lang['lpn_guide_ds_scope_def']='<p>با <strong>گره‌های انتخاب‌شده</strong>، فقط گره‌های انتخاب‌شده روی نقشه مقیاس داده و بررسی می‌شوند. گره‌های دیگر همان‌طور که هستند می‌مانند، و آن‌هایی که زیر حد می‌افتند بدون محدود کردن پاسخ فهرست می‌شوند. فقط گام زمانی روی صفحه مقیاس داده می‌شود، و ترازها و وضعیت‌ها از آن گرفته می‌شوند. برای آزمایش اوج، پیش از اجرا ساعت را به مصرف اوج ببرید.</p>';
$ec_lang['lpn_guide_ds_example_def']='<p>مثال Net1 را باز کنید و <strong>آب</strong>، <strong>تحلیل</strong>، <strong>مقیاس‌دهی مصرف…</strong> را انتخاب کنید. در گام زمانی 0:00، با جعبه همان‌طور که باز می‌شود روی <strong>یافتن</strong> کلیک کنید. هر گره تا مقیاس مصرف 5.76 دست‌کم 20 psi نگه می‌دارد، که کمترین فشار 20.11 psi در گره N32 است. در 5.77 برابر 19.8 psi است، و جست‌وجو 13 حل گرفت. برای <strong>مقیاس مصرف</strong> 3 وارد کنید و روی <strong>اجرا</strong> کلیک کنید: گره N32 از 111 psi، مقیاس‌نداده، به 85.99 psi می‌افتد، و اتصال L112 از 0.535 ft/sec به 3.13 ft/sec می‌رسد.</p>';
// The Pump energy chapter (Task 785). Held by dev/lpn-spike/user-guide-energy-harness.js.
$ec_lang['lpn_guide_en_read_term']='خواندن گزارش';
$ec_lang['lpn_guide_en_read_def']='<p><strong>آب</strong>، <strong>گزارش‌ها</strong>، <strong>انرژی پمپ</strong> را انتخاب کنید. گزارش توان هر پمپ را در آخرین شبیه‌سازی بازهٔ زمانی انتگرال می‌گیرد، پس به <strong>کل مدت اجرا</strong>ی بیشتر از 0 و یک محاسبه نیاز دارد. برای هر پمپ <strong>٪ از اجرا</strong>، بازده، <strong>میانگین kW</strong>، <strong>اوج kW</strong>، kWh و <strong>هزینه</strong> را فهرست می‌کند. <strong>میانگین kW</strong> میانگین هنگام کار پمپ است، نه در دوره‌های بیکار. زیر جدول <strong>انرژی مصرف‌شده</strong>، <strong>هزینهٔ انرژی</strong>، <strong>اوج مصرف توان</strong>، <strong>هزینهٔ اوج مصرف</strong> و <strong>هزینهٔ کل</strong> است. شبکه‌ای بدون پمپ چیزی برای گزارش ندارد.</p>';
$ec_lang['lpn_guide_en_set_term']='آنچه عددها را تعیین می‌کند';
$ec_lang['lpn_guide_en_set_def']='<p><strong>تنظیمات</strong>، <strong>انرژی</strong> <strong>بازده پمپ (درصد)</strong> را نگه می‌دارد که برای هر پمپی که منحنی بازده ندارد استفاده می‌شود، <strong>قیمت برق</strong> برای یک کیلووات ساعت، یک <strong>الگوی قیمت</strong> که قیمت را در هر گام الگو ضرب می‌کند، <strong>هزینهٔ اوج مصرف</strong> برای هر kW، و یک متن <strong>واحد پول</strong> که کنار هزینه‌ها چاپ می‌شود و هزینه‌ها را تبدیل نمی‌کند. یک پمپ می‌تواند در <strong>ویژگی‌ها</strong> قیمت، الگوی قیمت و منحنی بازده خودش را داشته باشد. قیمت‌ها، الگو، هزینهٔ تقاضای اوج، <strong>بازده پمپ (درصد)</strong> و مقدارهای خود یک پمپ در دستهٔ <strong>هزینهٔ انرژی</strong>‌اند، پس یک سناریو می‌تواند آن‌ها را اختصاصی کند. وقتی قیمتی بیان نشده باشد یا قیمت صفر باشد، هر هزینه صفر است و گزارش این را می‌گوید. برنامه هیچ قیمتی پیشنهاد نمی‌کند.</p>';
$ec_lang['lpn_guide_en_example_def']='<p>مثال Net1 را که کل مدت اجرای آن 24:00 است باز کنید و محاسبه کنید. <strong>آب</strong>، <strong>گزارش‌ها</strong>، <strong>انرژی پمپ</strong> را انتخاب کنید. پمپ L9 برای 65.71% اجرا با بازده 75% کار می‌کند، و به‌طور میانگین 96.22 kW، در اوج 96.71 kW، و 1518 kWh مصرف می‌کند. قیمتی بیان نشده، پس هزینه 0 است و گزارش این را می‌گوید. در <strong>تنظیمات</strong>، <strong>انرژی</strong> برای <strong>قیمت برق</strong> 0.12 وارد کنید و دوباره محاسبه کنید: هزینهٔ L9 برابر 182 است، همان <strong>هزینهٔ کل</strong>.</p>';
// The Contour plot chapter (Task 785). Held by dev/lpn-spike/user-guide-contour-harness.js.
$ec_lang['lpn_guide_ct_what_term']='نمودار چیست';
$ec_lang['lpn_guide_ct_what_def']='<p><strong>آب</strong>، <strong>نمودارها</strong>، <strong>کانتور</strong> را انتخاب کنید. این ردیف <strong>نمایش نمودار</strong> را در سناریوی باز علامت می‌زند و جعبه را باز می‌کند؛ نمودار با <strong>پرشدگی</strong> و خطوط کانتور همان‌طور که در جعبه تنظیم شده‌اند رسم می‌شود، که برای یک پروژهٔ تازه پرشدگی هموار با خطوط برچسب‌دار است. نمودار رنگ گره‌ها را در امتداد لوله‌ها و تا ضریب مشخصی از میانهٔ طول لوله در کنار آن‌ها پخش می‌کند، و در بخش بیرونی محو می‌شود. ویژگی آن همان است که در <strong>رنگ گره‌ها بر اساس</strong>، در <strong>تنظیمات</strong>، <strong>بصری‌سازی</strong>، <strong>رنگ‌های گره</strong> انتخاب شده؛ با <strong>بدون رنگ</strong> چیزی برای رسم نیست، و جعبه این را می‌گوید. در عرض پمپ‌ها، شیرها یا اتصال‌های بسته رنگ نمی‌کند. خط زیر کلید رنگ می‌گوید نمودار از چند گره و لوله استفاده می‌کند، دامنهٔ کنار لوله‌ها، و فاصلهٔ خط‌ها. با گره‌های بسیار کم، این را می‌گوید.</p>';
$ec_lang['lpn_guide_ct_box_term']='جعبه';
$ec_lang['lpn_guide_ct_box_def']='<p>نخستین خط جعبه می‌گوید از تنظیمات «<strong>رنگ‌های گره</strong>» پروژه پیروی می‌کند، و <strong>رنگ‌های گره</strong> پیوندی است که <strong>تنظیمات</strong> را در <strong>بصری‌سازی</strong>، <strong>رنگ‌های گره</strong> باز می‌کند. نمودار ویژگی گره‌ای را پخش می‌کند که در <strong>رنگ گره‌ها بر اساس</strong> انتخاب شده، با <strong>طرح رنگ</strong>، که هر دو آنجا هستند؛ جعبه ویژگی یا طرح خودش را ندارد، و تغییر در <strong>تنظیمات</strong> بی‌درنگ در نمودار دیده می‌شود. با انتخاب <strong>بدون رنگ</strong>، خط دوم می‌گوید چیزی برای رسم نیست، چیزی رسم نمی‌شود، و وقتی دوباره ویژگی‌ای انتخاب شود نمودار برمی‌گردد. <strong>نمایش نمودار</strong>، وقتی بدون علامت باشد، نمودار را پنهان می‌کند و چیز دیگری را تغییر نمی‌دهد: <strong>پرشدگی</strong>، <strong>خطوط کانتور</strong>، <strong>برچسب‌ها</strong> و تنظیمات دیگر مقدارشان را نگه می‌دارند و اثری ندارند، و وقتی علامت بخورد همان‌طور که تنظیم شده‌اند عمل می‌کنند؛ رنگ گره‌ها در هر دو حالت می‌ماند. جعبه <strong>پرشدگی</strong> (<strong>هیچ</strong>، <strong>هموار</strong>، یا <strong>نواری</strong>، که هر رده را یکدست رنگ می‌کند)، <strong>کدری پرشدگی</strong>، <strong>حاشیه (× میانهٔ طول لوله)</strong> و <strong>خطوط کانتور</strong> را، با <strong>فاصله</strong> و <strong>برچسب‌ها</strong>ی آن، دارد. در پروژه‌ای که روی زمین قرار داده شده، جعبه همچنین می‌تواند زمین میان گره‌ها را از Mapbox DEM بگیرد، پس از آنکه بازدیدکننده موافقت کند شماره‌های کاشی ناحیهٔ شبکه فرستاده شود. این تنظیمات با پروژه ذخیره می‌شوند و یک سناریو می‌تواند آن‌ها را اختصاصی کند. نمودار فقط نمایش را تغییر می‌دهد، نه شبکه را.</p>';
$ec_lang['lpn_guide_ct_example_def']='<p>مثال Net1 را باز کنید، <strong>تنظیمات</strong>، <strong>بصری‌سازی</strong>، <strong>رنگ‌های گره</strong> را انتخاب کنید، و زیر <strong>رنگ گره‌ها بر اساس</strong>، <strong>فشار</strong> را برگزینید. سپس <strong>آب</strong>، <strong>نمودارها</strong>، <strong>کانتور</strong> را انتخاب کنید. نمودار کانتور فشار را نشان می‌دهد، و خط زیر کلید رنگ 9 گره، 11 لوله، دامنه‌ای برابر با 2.5 برابر میانهٔ طول لوله در کنار آن‌ها، و خط‌ها در هر 5 psi را می‌گوید. پمپ، اتصال 9، یکی از آن 11 لوله نیست. گره‌ها رنگ‌هایی را که پیش از نمودار داشتند نگه می‌دارند، و پس از آنکه <strong>نمایش نمودار</strong> بدون علامت شود نیز؛ <strong>پرشدگی</strong> و خطوط کانتور تنظیماتشان را برای وقتی که دوباره علامت بخورد نگه می‌دارند.</p>';
// The Run report, Status changes, and Full report chapters (Task 785). Held by dev/lpn-spike/user-guide-reports-harness.js.
$ec_lang['lpn_guide_rr_what_term']='گزارش چه چیزی را نگه می‌دارد';
$ec_lang['lpn_guide_rr_what_def']='<p><strong>آب</strong>، <strong>گزارش‌ها</strong>، <strong>اجرا</strong> را انتخاب کنید. <strong>اجرا: گزارش</strong> گزارش چاپی یک اجرا با چیدمان و عبارت‌بندی گزارش EPANET است. تا وقتی شبکه اجرا نشده ردیف خاکستری است. هر دو حل‌کننده آن را می‌نویسند، برای یک لحظه یا برای شبیه‌سازی دورهٔ گسترده، و سرنامهٔ آن حل‌کنندهٔ به‌کاررفته را می‌گوید. با همان سرنامه و نام شبکه آغاز می‌شود، سپس گره‌ها، مخزن‌ها، تانک‌ها، لوله‌ها، پمپ‌ها و شیرها را می‌شمارد، سپس گزینه‌های تحلیل را بیان می‌کند، و سپس وضعیت هیدرولیکی اجرا را با هشدارهایش فهرست می‌کند. دکمهٔ کپی متن را کپی می‌کند.</p>';
$ec_lang['lpn_guide_rr_example_def']='<p>مثال Net1 را که از پیش محاسبه شده باز کنید و <strong>آب</strong>، <strong>گزارش‌ها</strong>، <strong>اجرا</strong> را انتخاب کنید. خلاصه 9 گره، 1 مخزن، 1 تانک، 12 لوله، 1 پمپ و 0 شیر را می‌شمارد. فرمول افت هد Hazen-Williams است، گام زمانی هیدرولیکی 1.00 hrs است، و کل مدت 24.00 hrs.</p>';
$ec_lang['lpn_guide_st_what_term']='آنچه فهرست می‌شود';
$ec_lang['lpn_guide_st_what_def']='<p><strong>آب</strong>، <strong>گزارش‌ها</strong>، <strong>تغییرهای وضعیت</strong> را انتخاب کنید. هر ردیف زمان یک تغییر و خود تغییر را می‌دهد: پمپ، شیر یا لوله‌ای که اکنون باز یا اکنون بسته است، یا تانکی که اکنون در حال پر شدن، تخلیه، پر یا خالی است. گام زمانی که کاملاً همگرا نشد نیز فهرست می‌شود. فهرست به ترتیب زمان است و فقط تغییرها را دارد، نه هر گام را. از همان اجرای بازهٔ زمانی پنل <strong>جدول‌ها</strong> و <strong>گزارش کامل</strong> خوانده می‌شود.</p>';
$ec_lang['lpn_guide_st_example_def']='<p>مثال Net1 را باز کنید و <strong>آب</strong>، <strong>گزارش‌ها</strong>، <strong>تغییرهای وضعیت</strong> را انتخاب کنید. تانک N2 اکنون در 1:00 در حال پر شدن، در 11:00 تخلیه، در 16:00 پر شدن، و در 22:00 تخلیه است. پمپ L9 اکنون در 10:00 بسته، در 15:00 باز و در 21:00 بسته است.</p>';
$ec_lang['lpn_guide_fr_what_def']='<p><strong>آب</strong>، <strong>گزارش‌ها</strong>، <strong>کامل</strong> را انتخاب کنید. جدول برای هر گره و اتصال در هر گام زمانی گزارش یک ردیف دارد، در واحدهای پنل <strong>جدول‌ها</strong>. ستون‌های آن <strong>نوع</strong>، <strong>شناسه</strong>، <strong>مصرف</strong>، <strong>هد</strong>، <strong>فشار</strong>، <strong>غلظت کلر</strong>، <strong>دبی</strong>، <strong>سرعت</strong>، <strong>افت هد</strong>، <strong>هد پمپ</strong> و <strong>وضعیت</strong>‌اند، و سلول جایی که المان چنین کمیتی ندارد خالی است. فهرست <strong>گام زمانی</strong> گامی را که نشان داده می‌شود انتخاب می‌کند، و <strong>دانلود CSV</strong>، <strong>کپی HTML</strong> و <strong>چاپ گزارش</strong> هر گام را می‌برند. بدون شبیه‌سازی دورهٔ گسترده، جدول حل جاری را در یک لحظه نشان می‌دهد.</p>';
$ec_lang['lpn_guide_fr_example_def']='<p>مثال Net1 را باز کنید و <strong>آب</strong>، <strong>گزارش‌ها</strong>، <strong>کامل</strong> را انتخاب کنید. 24 المان در 25 گام گزارش، از 0:00 تا 24:00، فهرست شده‌اند که 600 ردیف است. در 0:00، گره 11 مصرف 150 gpm، هد 985.23 ft H2O و فشار 119.26 psi دارد.</p>';
// The Calibration chapter (Task 785). Held by dev/lpn-spike/user-guide-calibration-harness.js.
$ec_lang['lpn_guide_cal_what_term']='گزارش چه چیزی را مقایسه می‌کند';
$ec_lang['lpn_guide_cal_what_def']='<p><strong>آب</strong>، <strong>گزارش‌ها</strong>، <strong>کالیبراسیون</strong> را انتخاب کنید. فهرست <strong>پارامتر</strong> انتخاب می‌کند فایل چه چیزی را اندازه می‌گیرد: <strong>مصرف</strong>، <strong>هد</strong>، <strong>فشار</strong>، <strong>غلظت کلر</strong>، <strong>دبی</strong> یا <strong>سرعت</strong>. برای هر پارامتر یک فایل نگه داشته می‌شود، و دکمهٔ <strong>بارگذاری فایل کالیبراسیون…</strong> یک انتخابگر فایل باز می‌کند. گزارش سه صفحه دارد. <strong>آمار</strong> برای هر مکان شمار مشاهده‌ها، میانگین مشاهده‌شده، میانگین محاسبه‌شده، خطای میانگین و <strong>خطای RMS</strong> را می‌دهد، سپس ردیف <strong>شبکه</strong> برای همهٔ مکان‌ها با هم و همبستگی میان میانگین‌ها. <strong>نمودار همبستگی</strong> هر اندازه‌گیری را در مقدار مشاهده‌شده‌اش بر محور افقی و مقدار محاسبه‌شده‌اش بر محور عمودی می‌گذارد، با خطی قطری که دو مقدار برابرند. <strong>مقایسهٔ میانگین‌ها</strong> میانگین‌های مشاهده‌شده و محاسبه‌شده را به‌صورت جفت میله برای هر مکان می‌کشد.</p><p>مقدار محاسبه‌شده از اجرای بازهٔ زمانی خوانده می‌شود، و اندازه‌گیری میان دو گام گزارش با مقدار درون‌یابی‌شده میان آن‌ها مقایسه می‌شود. اندازه‌گیری بیرون از زمان‌هایی که اجرا گزارش کرده رد و شمرده می‌شود. با حل یک لحظه‌ای، هر اندازه‌گیری با همان یک نتیجه مقایسه می‌شود، هر زمانی که فایل بدهد. گزارش پس از محاسبهٔ شبکه پر می‌شود.</p>';
$ec_lang['lpn_guide_cal_file_term']='فایل کالیبراسیون';
$ec_lang['lpn_guide_cal_file_def']='<p>فایلی متنی با شناسهٔ مکان، یک زمان و یک مقدار اندازه‌گیری‌شده در هر خط. زمان از آغاز شبیه‌سازی اندازه گرفته می‌شود، به ساعت اعشاری یا ساعت:دقیقه. نقطه‌ویرگول یک توضیح را آغاز می‌کند. خطی که فقط زمان و مقدار دارد به مکان بالای خود تعلق دارد. مقدارها در واحدهای پروژه خوانده می‌شوند، و گزارش می‌گوید کدام واحد. مکانی که در شبکه نیست فهرست می‌شود و اندازه‌گیری‌هایش رد‌شده شمرده می‌شود، خطی که خوانده نشود با شمارهٔ خط فهرست می‌شود، و بقیهٔ فایل به کار می‌رود. فایل فقط برای پروژهٔ باز و همین بارگذاری صفحه در حافظه نگه داشته می‌شود. با پروژه یا روی این دستگاه ذخیره نمی‌شود. وقتی نمودار <strong>سری زمانی</strong> همان کمیت را نشان دهد، مقدارهای اندازه‌گیری‌شده روی آن به‌صورت حلقه کشیده می‌شوند.</p>';
$ec_lang['lpn_guide_cal_example_def']='<p>مثال Net1 را باز کنید، محاسبه کنید و <strong>آب</strong>، <strong>گزارش‌ها</strong>، <strong>کالیبراسیون</strong> را انتخاب کنید. با <strong>فشار</strong> انتخاب‌شده، فایلی را بارگذاری کنید که گره 11 را 118.5 psi در 0:00 و 121.0 psi در 12:00، گره 31 را 110.2 psi در 6:00 و 108.7 psi در 18:00، و گره 99 را 50 psi در 0:00 می‌دهد، و پس از آن خطی که داده نیست. گزارش می‌گوید فایل 5 اندازه‌گیری در 3 مکان دارد، گره 99 را در شبکه نیست نام می‌برد با 1 اندازه‌گیری ردشده، و خط ناخوانا را فهرست می‌کند. <strong>آمار</strong> گره 11 را با 2 مشاهده، میانگین مشاهده‌شدهٔ 119.75 psi، میانگین محاسبه‌شدهٔ 116.53 psi، خطای میانگین 3.98 و <strong>خطای RMS</strong> برابر 5.12 نشان می‌دهد. گره 31 مقدارهای 109.45، 118.71، 9.26 و 9.79 را دارد. ردیف <strong>شبکه</strong> 4 مشاهده، خطای میانگین 6.62 و <strong>خطای RMS</strong> برابر 7.81 دارد.</p>';
// Where the Guide lists its own keys, so that a search for one finds it.
$ec_lang['lpn_guide_using_heading']='استفاده از راهنمای کاربر';
$ec_lang['lpn_guide_keys_term']='کلیدهای میان‌بر راهنمای کاربر';
$ec_lang['lpn_guide_keys_def']='<table class="lpn-notes-table"><tbody><tr><td>?</td><td>راهنمای کاربر را در دکمهٔ نوار ابزار یا ردیف منویی که زیر اشاره‌گر است یا کانون ورودی دارد باز می‌کند. در جاهای دیگر، آن را با میدان جست‌وجوی انتخاب‌شده باز می‌کند. هنگام تایپ در یک میدان یا باز بودن یک پرسش، این کلید آن را باز نمی‌کند.</td></tr><tr><td>F1</td><td>راهنمای کاربر را در مدخل جعبه‌ای که کانون ورودی دارد باز می‌کند.</td></tr><tr><td>Ctrl+K</td><td>راهنمای کاربر را با میدان جست‌وجوی انتخاب‌شده و هر متن انتخاب‌شده، تا 80 نویسه، در آن باز می‌کند. جای Ctrl+K خود مرورگر را می‌گیرد، مگر وقتی یک پرسش باز است، که راهنمای کاربر باز نمی‌شود.</td></tr><tr><td>/</td><td>وقتی راهنمای کاربر کانون ورودی دارد میدان جست‌وجو را انتخاب می‌کند.</td></tr><tr><td>Esc</td><td>وقتی راهنمای کاربر کانون ورودی دارد، آن را می‌بندد و کانون ورودی را به جایی که بود برمی‌گرداند.</td></tr></tbody></table>';
$ec_lang['lpn_guide_use_term']='جست‌وجو، پیوندها، و آنچه به یاد سپرده می‌شود';
$ec_lang['lpn_guide_use_def']='<p>جست‌وجو حروف بزرگ و لهجه‌ها را نادیده می‌گیرد و ردیف‌ها و مدخل‌هایی را فهرست می‌کند که متن تایپ‌شده را دارند. انتخاب یک ردیف نشان می‌دهد آن کنترل کجاست. هرگز کنترل را اجرا نمی‌کند. روی تلفن، که نوار ابزار جمع شده است، ردیف نوار ابزار ردیف منویی را باز می‌کند که همان کار را می‌کند.</p><p>نشانی صفحه مدخلی را که خوانده می‌شود دنبال می‌کند، مانند <code>Looped-Network.php#guide</code>، پس می‌توان آن را به‌صورت پیوند به آن مدخل کپی کرد. بستن راهنمای کاربر آن را پاک می‌کند. راهنمای کاربر در این مرورگر به یاد می‌سپارد که باز بود یا نه، مکان و اندازه‌اش، و اینکه فهرست مطالبش پنهان است یا نه. روی تلفن فهرست مطالب پنهان آغاز می‌شود.</p>';
// Under a toolbar button in the User guide, naming the menu row that does the same thing.
// {menu} becomes a path such as "Edit > Delete", drawn with chevrons; keep {menu} as it is.
$ec_lang['lpn_guide_also']='همچنین در {menu}';
$ec_lang['lpn_guide_how_popup']='با انتخاب یک المان یا متن، ویژگی‌ها باز می‌شود.';
$ec_lang['lpn_guide_not_shown']='این کنترل اکنون روی صفحه نیست.';
// The box's two context headings. "Tables" holds the two table-help entries that used to sit only
// in the Notes list (lpn_notes_6/7, moved rather than duplicated); "Map" is new -- the digit tool
// keys, Undo and the zoom keys had never been gathered anywhere before.
$ec_lang['lpn_hotkeys_tables_heading']='جدول‌ها';
$ec_lang['lpn_hotkeys_map_heading']='نقشه';
$ec_lang['lpn_hotkeys_map_term']='کلیدهای میان‌بر نقشه';
// Same shape as lpn_notes_7_def: one table, one row per key. The ten digits are LPN_TOOL_KEYS in
// js/looped-network.js; Select also answers to Esc and Delete to the Delete key
// (LPN_TOOL_ALT_KEYS); Ctrl+Z is undo(); +/- and = are keyZoom() (ROADMAP Task 682).
$ec_lang['lpn_hotkeys_map_def']='<table class="lpn-notes-table"><tbody><tr><td>0 یا Esc</td><td>انتخاب.</td></tr><tr><td>2</td><td>افزودن یک گره.</td></tr><tr><td>3</td><td>افزودن یک مخزن.</td></tr><tr><td>4</td><td>افزودن یک تانک.</td></tr><tr><td>5</td><td>افزودن یک لوله.</td></tr><tr><td>6</td><td>افزودن یک پمپ.</td></tr><tr><td>7</td><td>افزودن یک شیر.</td></tr><tr><td>8</td><td>افزودن یک مشترک.</td></tr><tr><td>9</td><td>افزودن متن.</td></tr><tr><td>Delete</td><td>حذف گزینش.</td></tr><tr><td>Ctrl+Z</td><td>واگرد آخرین تغییر.</td></tr><tr><td>+ یا =</td><td>بزرگ‌نمایی.</td></tr><tr><td>-</td><td>کوچک‌نمایی.</td></tr></tbody></table>';
// The W row of the Map table. Its own key, spliced into the table by Looped-Network.php, because a new row in
// lpn_hotkeys_map_def is new markup that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_zoomwin_def']='<strong>بزرگ‌نمایی پنجره‌ای</strong>: روی نقشه مستطیلی بکشید تا به آن ناحیه بزرگ‌نمایی شود.';
// The menu chords (Task 748): Alt+Shift+letter on Windows and Linux, Ctrl+Option on a Mac, and F10.
// Exactly two rows (Tom, 2026-10-03: "show only the Alt+Shift and the F10"); the letters themselves
// are assigned per language by menuMnemonics() and shown on the menus, never listed here.
// A separate block rather than rows in lpn_hotkeys_map_def, because a new row there is new markup
// that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_menu_heading']='منوها';
$ec_lang['lpn_hotkeys_menu_term']='کلیدهای میان‌بر منو';
$ec_lang['lpn_hotkeys_menu_def']='<table class="lpn-notes-table"><tbody><tr><td>Alt+Shift+حرف</td><td>منویی را که آن حرف دارد باز کنید، سپس حرف یک ردیف را بزنید تا آن را انتخاب کنید. هنگام استفاده از صفحه‌کلید، حرف‌ها نمایان می‌شوند. در Mac از Ctrl+Option استفاده کنید.</td></tr><tr><td>F10</td><td>رفتن به نوار منو.</td></tr></tbody></table>';
// The Screenshot keys. A separate block, for the reason given above the menu block.
$ec_lang['lpn_hotkeys_snip_heading']='نماگرفت';
$ec_lang['lpn_hotkeys_snip_term']='میانبرهای صفحه‌کلید نماگرفت';
$ec_lang['lpn_hotkeys_snip_def']='<table class="lpn-notes-table"><tbody><tr><td>S</td><td>برش، هنگامی که <strong>نماگرفت</strong> باز است.</td></tr><tr><td>E</td><td>پاک‌کن، در نمای نشانه‌گذاری.</td></tr><tr><td>Ctrl+Z, Ctrl+Y</td><td><strong>واگرد</strong> و بازگرد، در نمای نشانه‌گذاری.</td></tr><tr><td>Esc</td><td><strong>لغو</strong> یک برش، یا خروج از پاک‌کن. در نمای نشانه‌گذاری، هنگامی که چیزی ترسیم نشده باشد آن را می‌بندد.</td></tr></tbody></table>';
// ---- "Something wrong here?" (ROADMAP Tasks 207 and 768) ----
// Two sites, one behaviour -- a standing cell in the map's bottom strip, and the same control inside
// the solver's diagnostic box when one is on screen. The first click opens a box; Send is the second.
// The thank-you must never imply an answer: a reply comes only to somebody who left an address.
$ec_lang['lpn_wrong_btn']='این‌جا مشکلی هست؟';
// The standing message's own Hide control. A hidden message leaves the map and waits as the top row of the
// message history (the down-arrow glyph), marked by lpn_msglog_hidden, with lpn_msglog_unhide to bring it back.
$ec_lang['lpn_msglog_hidden']='پنهان';
$ec_lang['lpn_msglog_unhide']='نمایش';
$ec_lang['lpn_status_hidden_tip']='پیام پنهان‌شده را دوباره روی نقشه نشان می‌دهد.';
// Rewritten for the two-click box (Task 768); TGH's 2026-09-07 wording described one press.
$ec_lang['lpn_wrong_tip']='خطایی را در این صفحه گزارش کنید. جعبه‌ای باز می‌شود تا مشکل را برگزینید، توضیحی بیفزایید، و اگر پاسخ می‌خواهید نشانی ایمیل وارد کنید. همهٔ فیلدها اختیاری‌اند، و تا زمانی که ارسال را نزنید چیزی فرستاده نمی‌شود.';
$ec_lang['lpn_wrong_thanks']='سپاسگزاریم. گزارش شما دریافت شد.';
// The box "Something wrong here?" opens (ROADMAP Task 768). Every field is optional; Send with
// nothing in it posts only the anonymous tally the button always posted. The four picks are canned
// phrases a visitor may toggle in any combination. lpn_fb_sends must stay true to send-feedback.php
// and to the "Messages you send us" row of privacy.php.
$ec_lang['lpn_fb_intro']='پیام‌های آماده (اختیاری). تا زمانی که ارسال را نزنید، چیزی فرستاده نمی‌شود.';
$ec_lang['lpn_fb_pick_numbers']='عددها نادرست به نظر می‌رسند';
$ec_lang['lpn_fb_pick_broken']='چیزی کار نکرد';
$ec_lang['lpn_fb_pick_wording']='عبارت‌بندی یا ترجمه نادرست است';
$ec_lang['lpn_fb_pick_confusing']='این مبهم است';
$ec_lang['lpn_fb_comment']='توضیحات (اختیاری)';
$ec_lang['lpn_fb_email']='ایمیل (اختیاری، فقط اگر پاسخ می‌خواهید)';
$ec_lang['lpn_fb_sends']='آنچه ارسال می‌شود: نام این صفحه، زبان شما، نسخهٔ سایت، کد پیام روی نقشه در صورت وجود، و آنچه برگزیده یا تایپ کرده‌اید. هرگز ترسیم یا شبکهٔ شما ارسال نمی‌شود. نشانی ایمیل شما فقط برای پاسخ دادن به شما استفاده می‌شود.';
$ec_lang['lpn_fb_send']='ارسال';
$ec_lang['lpn_fb_sending']='در حال ارسال…';
$ec_lang['lpn_fb_failed']='پیام به ما نرسید. آنچه نوشته‌اید همچنان اینجا است، پس می‌توانید دوباره تلاش کنید.';
$ec_lang['lpn_fb_bad_email']='این نشانی ایمیل درست به نظر نمی‌رسد. آن را اصلاح کنید یا خالی بگذارید.';
$ec_lang['lpn_fb_busy']='در چند دقیقهٔ گذشته پیام‌های بسیار زیادی رسیده است. آنچه نوشته‌اید همچنان اینجا است، پس می‌توانید بعداً دوباره تلاش کنید.';
$ec_lang['lpn_status_example_opened']='{name} به‌صورت یک نسخه باز شد. آن را با فایل، ذخیره به‌نام ذخیره کنید.';
// Stands while the fault stands, rather than expiring like every other notice on the map: it
// reports a page that cannot lay itself out, which is true until a measurement recovers.
$ec_lang['lpn_map_unmeasurable']='این صفحه نتوانست اندازهٔ ناحیهٔ ترسیم را تعیین کند، پس نقشه آخرین نمایی را که توانسته محاسبه کند نشان می‌دهد. تغییر اندازهٔ پنجره اندازه‌گیری را تکرار می‌کند. اگر این ادامه یابد، علت معمول یک افزونهٔ مرورگر است که اندازه‌گیری‌های صفحه را مسدود می‌کند.';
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
$ec_lang['lpn_ex_net1_title']='EPANET Net1، سناریوها و کنترل‌ها، گالن بر دقیقه (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net1_desc']='چهار سناریو زیر پایه، روز متوسط: روز بیشینه (ضریب مصرف 1.5) و ساعت اوج (2.25)، هر یک با یک فرزند شکستگی لولهٔ اصلی. یک نمونهٔ خیالی EPANET با کلر، یک مخزن، یک تانک، یک پمپ و دو کنترل مبتنی بر قاعده. گالن بر دقیقه، با فوت و اینچ.';
$ec_lang['lpn_ex_net1_si_title']='EPANET Net1، سناریوها و کنترل‌ها، لیتر بر ثانیه (SI)';
$ec_lang['lpn_ex_net1_si_desc']='چهار سناریو زیر پایه، روز متوسط: روز بیشینه (ضریب مصرف 1.5) و ساعت اوج (2.25)، هر یک با یک فرزند شکستگی لولهٔ اصلی. یک نمونهٔ خیالی EPANET با کلر، یک مخزن، یک تانک، یک پمپ و دو کنترل مبتنی بر قاعده. لیتر بر ثانیه، با متر و میلی‌متر.';
$ec_lang['lpn_ex_net2_si_title']='EPANET Net2، لیتر بر ثانیه (SI)';
$ec_lang['lpn_ex_net2_si_desc']='نمونهٔ EPANET در برنفورد، کنتیکت، که از گالن بر دقیقه، فوت و اینچ تبدیل شده است: 35 گره و یک تانک، بدون مخزن، پمپ و شیر، به ابعاد حدود 2 کیلومتر در 4 کیلومتر. فلوراید، ماده‌ای غیرواکنشی، از یک منبع وارد می‌شود. لیتر بر ثانیه، با متر و میلی‌متر.';
$ec_lang['lpn_ex_net2_title']='EPANET Net2، گالن بر دقیقه (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net2_desc']='نمونهٔ EPANET در برنفورد، کنتیکت: 35 گره و یک تانک، بدون مخزن، پمپ و شیر، به ابعاد حدود 1 مایل در 2 مایل. فلوراید، ماده‌ای غیرواکنشی، از یک منبع وارد می‌شود. گالن بر دقیقه، با فوت و اینچ.';
$ec_lang['lpn_ex_net3_si_title']='EPANET Net3، لیتر بر ثانیه (SI)';
$ec_lang['lpn_ex_net3_si_desc']='نمونهٔ EPANET در نوواتو، کالیفرنیا، که از گالن بر دقیقه، فوت و اینچ تبدیل شده و نقشهٔ جهان پشت آن قرار دارد: 92 گره، سه تانک و دو مخزن، بدون شیر، به ابعاد حدود 8 کیلومتر مربع. یک شبیه‌سازی دورهٔ گسترده 24 ساعته، با ردیابی منبع از دریاچه. لیتر بر ثانیه، با متر و میلی‌متر.';
$ec_lang['lpn_ex_net3_title']='EPANET Net3، گالن بر دقیقه (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net3_desc']='نمونهٔ EPANET در نوواتو، کالیفرنیا، با نقشهٔ جهان پشت آن: 92 گره، سه تانک و دو مخزن، بدون شیر، به ابعاد حدود 5 مایل مربع. یک شبیه‌سازی دورهٔ گسترده 24 ساعته، با ردیابی منبع از دریاچه. گالن بر دقیقه، با فوت و اینچ.';
$ec_lang['lpn_ex_elm_street_title']='مرکز خیابان اِلم، گالن بر دقیقه (US)';
$ec_lang['lpn_ex_elm_street_desc']='تصویر پس‌زمینه، بدون مرجع جغرافیایی. 17 اتصال گره‌ای، یک مخزن و یک پمپ. یک سایت تجاری که علاوه بر مصرف روز بیشینه برای جریان آتش‌نشانی هم، در یک لحظهٔ زمانی، حل شده و روی نقشهٔ سایت ترسیم شده است. گالن بر دقیقه، با فوت و اینچ.';
$ec_lang['lpn_tool_undo']='واگرد';
$ec_lang['lpn_confirm_example']='این کار نمونه را به شبکه‌ای که هم‌اکنون دارید اضافه می‌کند. ادامه می‌دهید؟';
$ec_lang['lpn_field_diameter']='قطر';
$ec_lang['lpn_demand_tip']='دبی‌های خارج‌شده از شبکه در این گره. برای دبی وارد‌شده به شبکه در این‌جا، یک عدد منفی وارد کنید.';
// **THE UNITS STRIP IS TWO GROUPS** (Task 422). The first decides what the numbers in the document
// MEAN, so changing one is a model change and the page asks first; the second is how results are
// read, and changes with no fanfare. Three quantities appear in both because they serve both sides.
// {n} is a whole number.
$ec_lang['lpn_status_reinterpreted']='مقدارها ({n}) اکنون به معنای {unit} هستند. چیزی بازنویسی نشد.';
$ec_lang['lpn_status_converted']='مقدارها ({n}) به {unit} بازنویسی شدند.';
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
$ec_lang['lpn_units_length']='طول';
// The derived line: degrees for lat/lon, the coordinate system's own unit for an EPSG plane, and
// the length unit for a local grid. A display of what the coordinate system says, never an input.
$ec_lang['lpn_units_mapcoords']='مختصات نقشه';
$ec_lang['lpn_units_mapcoords_deg']='درجه';
$ec_lang['lpn_units_usft']='فوت نقشه‌برداری آمریکا (US survey ft)';
$ec_lang['lpn_units_elevhead']='تراز و هد';
// Head loss GRADIENT (headloss/length, dimensionless -- grade or gradePercent, same options as
// mpf_/mphl_'s 'slope' family but lpn_'s own 'gradient' family so it can default to gradePercent)
// alongside the existing total head loss (ROADMAP Task 177, Tom agreed 2026-07-30) -- matches
// mpf_/mphl_'s own friction-slope convention rather than inventing a per-1000-length form.
$ec_lang['lpn_result_gradient']='گرادیان افت هد';
$ec_lang['lpn_result_gradient_tip']='افت هد تقسیم بر طول لوله. از آن برای مقایسه لوله‌های با طول متفاوت نسبت به یک حد طراحی استفاده کنید.';
$ec_lang['lpn_result_water_age']='سن آب';
$ec_lang['lpn_result_water_age_tip']='زمانی که آبِ رسیده به این نقطه در سامانه سپری کرده است. جایی که جریان‌ها به هم می‌رسند، عدد میانگین سن‌های رسیده است، با وزن دبی. در تانک میانگین سن آب نگه‌داشته‌شده است، پس تانکی که به‌کندی تعویض می‌شود معمولاً کهنه‌ترین آب شبکه را دارد. حد قانونی‌ای برای مقایسه وجود ندارد، پس آن را با شرایط سامانهٔ در حال مدل‌سازی ارزیابی کنید.';
$ec_lang['lpn_result_source_share']='سهم منبع';
$ec_lang['lpn_result_source_share_tip']='سهم آبِ رسیده به این نقطه که از گرهٔ ردیابی آمده است. این همان چیزی است که تحلیل ردیابی منبع گزارش می‌کند.';
// **THE LINK HALF OF THE THREE QUALITY ANSWERS** (ROADMAP Task 638). EPANET reports a node's own
// value and a LINK's AVERAGE over the water standing in it, so the two are different quantities and
// take different words. Three whole names rather than one name built from a word and a heading: a
// label composed at render time breaks in a gendered, a word-order and a right-to-left language,
// which is the rule in CLAUDE.md under Concept-level label reuse.
$ec_lang['lpn_result_avg_water_age']='میانگین سن آب';
$ec_lang['lpn_result_avg_source_share']='میانگین سهم منبع';
$ec_lang['lpn_result_avg_concentration']='میانگین غلظت';
// EPANET's own two link report columns, in EPANET's own words. A friction factor is the
// dimensionless Darcy-Weisbach f the head loss along this link works out to, whichever friction
// method produced the loss, so it has no unit and never crosses one.
$ec_lang['lpn_result_friction_factor']='ضریب اصطکاک';
// **EPANET'S OWN COLUMN NAME, AND THE FIFTH OF ITS LINK REPORT COLUMNS** (ROADMAP Task 652). Not a
// plainer synonym: reaction rate is the term of art an engineer reads on a report, and the number
// shown IS EPANET's own, read off the binary output file it prints that report from. One key and
// no tip beside it, because a link result has no popup row to hang one on -- the two facts a
// reader needs (that it is a MAGNITUDE, and that its unit is the stated concentration per day) are
// carried by the unit mark the legend prints and by dev/water-quality.md until there is a row.
$ec_lang['lpn_result_reaction_rate']='نرخ واکنش';
$ec_lang['lpn_result_status']='وضعیت';
$ec_lang['lpn_result_status_open']='باز';
$ec_lang['lpn_result_status_closed']='بسته';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_head_tip']='انرژی پتانسیل آب در این گره، به‌صورت ارتفاع ستون آب نوشته شده. این یک ارتفاع مطلق است، در حالی که فشار یک اندازه‌گیری نسبی (گیج) است.';
// A tank's depth and usable volume (Task 783). Depth is head minus the tank bottom, which is our
// Elevation. Volume is zero at the Lowest water depth, so it is NOT EPANET's tank volume, which also
// counts the water below the lowest water depth (that water is in the mixing volume, it just cannot be drawn down).
$ec_lang['lpn_result_depth']='عمق';
$ec_lang['lpn_result_depth_tip']='عمق آب در تانک در زمان نمایش‌داده‌شده، از کف تانک به‌بالا اندازه‌گیری می‌شود: هد منهای تراز تانک.';
$ec_lang['lpn_result_tank_volume']='حجم در دسترس';
$ec_lang['lpn_result_tank_volume_tip']='حجم آب بالاتر از کمترین عمق آب، پس در آن عمق صفر است. حجم تانک در EPANET آب زیر کمترین عمق آب را نیز شامل می‌شود که همچنان در اختلاط و عمر آب به حساب می‌آید، به همین دلیل تراز تانک در کف تانک می‌ماند.';
$ec_lang['lpn_result_pressure']='فشار';
$ec_lang['lpn_result_flow']='دبی';
$ec_lang['lpn_result_velocity']='سرعت';
$ec_lang['lpn_result_headloss']='افت هد';
// The three reset controls -- Clear project (toolbar), Restore all settings and Delete all projects
// (Settings panel) -- get THREE tips, not one shared one. The shared version claimed they had to be
// "used together" to reach a first-time-visitor state; that is false (Tom caught it 2026-07-31).
// Settings live INSIDE each project document, so deleting every project deletes every setting too:
// Delete all projects alone is the full reset, exactly as init()'s own comment says. Each tip now
// states only its own scope, so none of them can be wrong about the others -- and no tip quotes
// another button's label, which is the cross-key dependency lpn_empty_hint was fixed for.
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_restore_tip']='فقط تنظیمات همین پروژه را بازنشانی می‌کند. ترسیم و پروژه‌های دیگر تغییر نمی‌کنند. برای استفادهٔ دوباره از مجموعه‌ای از تنظیمات، فایل پروژه‌ای را ذخیره کنید که فقط تنظیمات دارد.';
$ec_lang['lpn_reset_all_tip']='هر پروژه، هر تصویر پس‌زمینه، هر تنظیم و انتخاب‌های واحد شما را حذف می‌کند، سپس صفحه را دقیقاً همان‌گونه که یک بازدیدکنندهٔ تازه می‌بیند بازبارگذاری می‌کند. این تنها بازنشانی‌ای است که همه‌چیز را پاک می‌کند.';
// `lpn_tool_clear`, `lpn_tool_clear_tip` and `lpn_confirm_clear` were REMOVED by Task 211 with the
// "Clear project" command itself -- see lpn_edit_delete_network for what replaced it and why.
// Task 263's one-time migration offer. Shown ONCE, on opening a project saved before inputs
// stopped being converted, and never again whatever the answer. Plain text only -- it is built with
// textContent into the dialog body.
$ec_lang['lpn_v2_restore_confirm']='این ماشین‌حساب واحدها و مقادیر ورودی پروژه را همان‌طور که تایپ شده‌اند ذخیره می‌کند، اما پیش‌تر اعداد را برای ذخیره‌سازی به واحد SI تبدیل می‌کرد. این پروژه پیش از آن تغییر ذخیره شده، پس اعدادش به SI ذخیره شده‌اند. آیا آن‌ها را یک‌بار دیگر به واحدهای فعلی تبدیل می‌کنید؟ برای اینکه بتوانید قضاوت کنید، چند قطر که تبدیل می‌شوند، با مقدار پیش و پس از تبدیل، در اینجا آمده است:';
$ec_lang['lpn_v2_restore_yes']='تبدیل';
$ec_lang['lpn_v2_restore_never']='نه. دیگر نپرس.';
$ec_lang['lpn_v2_restore_no']='بستن تا واحدهای فعلی را بررسی کنم';
$ec_lang['lpn_storage_too_new']='این پروژه با نسخه جدیدتری از این صفحه ذخیره شده، پس در اینجا قابل باز شدن نیست.';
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
$ec_lang['lpn_tool_file']='فایل';
$ec_lang['lpn_menu_edit']='ویرایش';
$ec_lang['lpn_menu_insert']='درج';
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
$ec_lang['lpn_menu_map']='نقشه';
// The street map behind a geographic project (ROADMAP Task 145). "Street map" rather than
// "basemap": a person who has never used GIS knows what a street map is.
//
// **THE MENU'S OWN HIDE/SHOW ROWS RETIRED 2026-09-22** (Tom: "I think we can retire the Hide/Show
// street map and satellite images rows. Detach and attach provide the same functionality."). Map,
// World map, Attach/Detach is now the on/off switch for every project kind. These two SHOW keys
// stay because the corner teaser (refreshBasemapTeaser()) still uses them for its street/satellite
// swap; lpn_basemap_hide, lpn_basemap_satellite_hide, lpn_basemap_tip and lpn_basemap_satellite_tip
// were deleted with the rows -- nothing else read them.
$ec_lang['lpn_basemap_show']='نمایش نقشهٔ خیابان';
$ec_lang['lpn_basemap_satellite_show']='نمایش تصاویر ماهواره‌ای';
$ec_lang['lpn_basemap_topo_show']='نمایش نقشهٔ توپوگرافی';
// **THE PAIR OF NOUNS IS 'local' and 'georeferenced', LOWER CASE** (Tom's own edit of this block,
// 2026-09-16, dev/tom-coordinate-vocabulary-2026-09-16.md: *"The terms we need to use are
// 'Georeferenced' vs. 'Local or Arbitrary'"*). They replaced 'lat/lon' and 'xy'. Nothing renders
// these two: they are the ONE rendering of each project kind that every other string naming it must
// agree with, inside each language, and dev/scripts/mode_name_check.php reads them for exactly that.
$ec_lang['lpn_geomap']='جغرافیایی';
$ec_lang['lpn_xymap']='محلی';
// **ONE ROW FOR UNITS AND COORDINATES** (Task 696, Tom 2026-09-23: *"Combine: 693 and 688 with 696
// as a single wizard"*). The placement steps follow only when the coordinate system changes.
$ec_lang['lpn_file_convert_as']='تبدیل به‌عنوان…';
// **HIS OWN NAME FOR THE COPY** (Tom, 2026-09-18): the command belongs to the Save as family,
// so its result is a second version of this project and is named the way a second version is.
$ec_lang['lpn_copy_of']='کپی از {name}';
// ---- THE CONVERT AS BOX (Task 696) ------------------------------------------------------------
// The three coordinate cases are Tom's own (R-155, 2026-09-22): "EPSG, unnamed (local) georeference,
// and not georeferenced". lat/lon is one EPSG system (EPSG:4326), not a fourth case; EPSG:3857 is a
// projected system in meters since Task 775.
$ec_lang['lpn_convas_title']='تبدیل به‌عنوان';
$ec_lang['lpn_convas_coordsys_tip']='دستگاه مختصاتی که کپی به آن تبدیل می‌شود. وقتی با دستگاه مختصات این پروژه تفاوت داشته باشد، دو گام جای‌گذاری در پی می‌آید. برای پروژه‌ای که از پیش جای‌گذاری جغرافیایی شده، هر دو گام تکمیل‌شده باز می‌شوند، آمادهٔ پذیرفتن یا تغییر.';
// {crs} is the name the map status strip shows for this project's coordinate system.
$ec_lang['lpn_convas_from']='کنونی: {crs}';
$ec_lang['lpn_convas_epsg']='دستگاه مختصات EPSG';
$ec_lang['lpn_convas_epsg_tip']='یک دستگاه مختصات از ثبت EPSG برگزینید. WGS 84 (EPSG:4326)، عرض و طول جغرافیایی، گزینهٔ پیشنهادی است. WGS 84 / Pseudo-Mercator (EPSG:3857)، که معمولاً مرکاتور وب نامیده می‌شود، x و y را بر حسب متر می‌دهد و فاصله‌های نقشه‌اش در دور از استوا از فاصله‌های زمینی بیشتر است. طول لوله‌ها در هر دو دستگاه به‌صورت فاصلهٔ زمینی محاسبه می‌شود.';
$ec_lang['lpn_convas_unnamed']='مرجع جغرافیایی بی‌نام (محلی)';
$ec_lang['lpn_convas_unnamed_tip']='مختصات محلی در واحد طول، همراه با نقشهٔ جهان متصل.';
$ec_lang['lpn_convas_none_tip']='مختصات محلی در واحد طول، بدون نقشهٔ جهان فعلاً.';
$ec_lang['lpn_convas_units_tip']='واحدهایی که کپی به آن‌ها تبدیل می‌شود.';
$ec_lang['lpn_convas_round']='گرد کردن مقادیر تبدیل‌شده';
$ec_lang['lpn_convas_round_tip']='گامی که به آن گرد می‌شود، فقط روی عددهایی که این تبدیل بازنویسی می‌کند اعمال می‌شود. مقدارهایی که واحدشان تغییر نمی‌کند دست‌نخورده می‌مانند.';
$ec_lang['lpn_convas_round_none']='بدون گرد کردن';
$ec_lang['lpn_convas_round_flow']='مصرف و دبی';
$ec_lang['lpn_convas_label_col']='پسوند';
$ec_lang['lpn_convas_label_tip']='متنی که پس از این مقدار به برچسب‌های نقشهٔ کپی افزوده می‌شود، مانند \' mm\' یا \' gpm\'. از واحد انتخاب‌شده در بالا از پیش پر می‌شود؛ برای نداشتن پسوند، آن را خالی کنید.';
$ec_lang['lpn_convas_oneway']='بازگرداندن تبدیل یک تبدیل دوم است، نه واگرد. عددی که تبدیل شود و دوباره برگردانده شود ممکن است دقیقاً همان‌گونه که وارد شده بود بازنگردد.';
$ec_lang['lpn_convas_ok']='تبدیل';
// {crs} is the coordinate system's own name, or its code if this build does not know it (Tom,
// 2026-09-25: "What, specifically, is 'that coordinate system'?").
$ec_lang['lpn_convas_no_transform']='{crs} یکی از معدود دستگاه‌های مختصات فهرست‌شده بدون اطلاعات فرافکنی قابل‌استفاده است، پس نمی‌توان به آن یا از آن تبدیل کرد. چیزی تبدیل نشد.';
// {name} is the new project's name.
$ec_lang['lpn_convas_done']='کپی تبدیل‌شده {name} است. پروژهٔ اصلی تغییر نکرده است.';
$ec_lang['lpn_convas_cancelled']='چیزی تبدیل نشد. کپی بسته شد، و پروژهٔ اصلی تغییر نکرده است.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_convert_as_tip']='این پروژه را در برگه‌ای تازه کپی می‌کند و کپی را به دستگاه مختصات و واحدهای دلخواه شما تبدیل می‌کند. وقتی دستگاه مختصات تغییر کند، راهنمایی گام‌به‌گام شما را از بزرگ‌نمایی تقریبی نقشهٔ پشت شبکه‌تان، سپس مقیاس‌دهی و چرخاندن دقیق‌تر شبکه‌تان روی نقشه عبور می‌دهد. این پروژه دقیقاً همان‌طور که هست باقی می‌ماند. برای جای‌گذاری جغرافیایی بدون تبدیل چیزی، به‌جای آن از نقشه، نقشهٔ جهان، اتصال استفاده کنید.';
// Task 696: a project that already knows where it is (lat/lon, an EPSG coordinate system, or an
// attached world map) opens the placement steps already answered. Tom's own sentence for this case
// from his 2026-09-16 edits, with the step 1 button added because the wizard opens at step 1.
$ec_lang['lpn_georef_answered']='این پروژه از پیش جای‌گذاری جغرافیایی شده، پس شبکه از پیش روی نقشه است و چیزی جابه‌جا نشده. بررسی کنید که در جای درست باشد، سپس دکمهٔ «مدل را اینجا بگذار» و دکمهٔ «این جای‌گیری نگه داشته شود» را بزنید.';
$ec_lang['lpn_georef_intro']='جای‌گذاری مدل دو گام دارد. گام 1 تقریبی است: مدل روی صفحه ثابت می‌ماند و شما نقشهٔ پشت آن را پن و زوم می‌کنید، تا آنکه محل پروژه با مقیاسی تقریباً درست زیر مدل قرار گیرد. این گام چرخش ندارد. گام 2 دقیق است: خود مدل را بکشید، اندازه‌اش را تغییر دهید و بچرخانید. پروژه روی نقشهٔ کل جهان آغاز می‌شود، پس نخست مکان را بیابید، سپس دکمهٔ «مدل را اینجا بگذار» را بزنید.';
$ec_lang['lpn_georef_adjust']='مدل اکنون روی زمین است، پس همراه با نقشه جابه‌جا می‌شود. مدل را بکشید تا جابه‌جا شود، یک گوشه را بکشید تا اندازه‌اش تغییر کند، دستگیرهٔ گرد بالای مدل را بکشید تا بچرخد. یا فاصلهٔ زمینی و زاویهٔ چرخش را در زیر تایپ کنید.';
$ec_lang['lpn_georef_step1']='گام 1 از 2 — سریع';
$ec_lang['lpn_georef_step2']='گام 2 از 2 — دقیق';
$ec_lang['lpn_georef_step1_hint']='پروژه روی صفحه ثابت می‌ماند. نقشهٔ زیر آن را پن و زوم کنید تا نقشه مکانی تقریباً درست را با مقیاسی تقریباً درست نشان دهد، سپس دکمهٔ «مدل را اینجا بگذار» را بزنید.';
$ec_lang['lpn_georef_detach']='دوباره آن را بردارید';
$ec_lang['lpn_georef_size_prompt']='پهنای تقریبی پروژه از شرق به غرب چقدر است؟';
// ---- The icon-only toolbar (dev/toolbar-icons.md) ----
$ec_lang['lpn_tool_add_chain_tip']='زنجیرهٔ گره و لوله: برای افزودن یک گره، نقطه‌ای را روی نقشه مشخص کنید، سپس برای افزودن یک لوله و یک گره، هر نقطهٔ بعدی را مشخص کنید. برای ادامه از یک گرهٔ موجود، آن گره را مشخص کنید. برای پایان دادن به زنجیره، Escape را بزنید.';
// The Shape tool (Task 779). The word is Tom's: "we call it a 'Shape'".
$ec_lang['lpn_tool_add_shape']='شکل';
$ec_lang['lpn_tool_add_shape_tip']='یک نقطه، چندخط یا چندضلعی را روی نقشه ترسیم کنید. شکل توضیح‌نگاری است و جزء شبکه نیست. هر نقطه را مشخص کنید، سپس برای پایان دادن، آخرین نقطه را دوباره مشخص کنید، Enter را بزنید یا راست‌کلیک کنید. برای بستن شکل به‌صورت چندضلعی، نقطهٔ نخست را دوباره مشخص کنید.';
// Edited by TGH 2026-09-07; the Shift sentence rewritten 2026-09-08 on his ruling that Shift keeps
// the selection and toggles what the shape catches (it used to say "add").
$ec_lang['lpn_tool_area_tip']='انتخاب ناحیه‌ای با پنجره، کمند یا چندضلعی.';
$ec_lang['lpn_area_selected']='{n} انتخاب شد.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_area_none']='چیزی در آن ناحیه پیدا نشد.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_vertices_tip']='افزودن و حذف رأس‌های لوله. برای افزودن یک رأس، نقطه‌ای را روی یک لوله مشخص کنید، برای حذف آن یک رأس را انتخاب کنید، و برای جابه‌جایی آن یک رأس را بکشید. رأس طول خودکار را تغییر می‌دهد، اما افت موضعی (جزئی) نمی‌افزاید و تغییر نمی‌دهد.';
$ec_lang['lpn_tool_undo_tip']='طول تاریخچهٔ واگرد = 20 کنش';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_zoom_extent_tip']='کل شبکه را در پنجرهٔ نقشه جا می‌دهد. برای بزرگ‌نمایی به مستطیلی که می‌کشید، W را بزنید یا مثلث کوچک گوشهٔ دکمهٔ نوار ابزار «نمایش کل نقشه» را انتخاب کنید. کنترل‌های بزرگ‌نمایی بالا سمت راست نقشه را نیز ببینید.';
$ec_lang['lpn_tool_zoom_selection_tip']='نقشه را چنان بزرگ‌نمایی می‌کند که المان‌های انتخاب‌شده پنجرهٔ نقشه را پر کنند. نخست یک یا چند المان را انتخاب کنید.';
$ec_lang['lpn_tool_zoom_window_tip']='گوشه‌ها را مشخص کنید یا یک مستطیل بکشید. برای بزرگ‌نمایی تا جاشدن دوباره بزنید.';
// Tom's wording, 2026-09-25.
// Tom's wording, 2026-09-25.
// Edited by TGH 2026-09-07
$ec_lang['lpn_find_menu_tip']='یافتن و جایگزینی ساده یا پیچیده';
// **"Toolbar"** (Tom renamed it from "Toolbar key" to "Toolbar" on 2026-09-30).
// The row is not a second toolbar and not a repeat of one -- it is the LEGEND for an icon-only
// strip, derived from toolbarIconIndex, and on a touch screen it is the only way to read the
// strip at all without a deliberate press-and-hold. The row earns its place.
$ec_lang['lpn_help_icons']='راهنمای نمادهای نوار ابزار';
// ---- The right panel: Visibility ----
$ec_lang['lpn_pane_right_toggle']='نمایان‌سازی';
$ec_lang['lpn_color_legend_open_tip']='برای باز کردن تنظیمات رنگ‌بندی و تغییر این رنگ‌ها، فشار دهید.';
$ec_lang['lpn_color_node_field']='رنگ گره‌ها بر اساس';
$ec_lang['lpn_color_link_field']='رنگ اتصال‌ها بر اساس';
$ec_lang['lpn_color_ramp_sequential']='ترتیبی';
$ec_lang['lpn_color_ramp_diverging']='واگرا';
// The ramp picker (ROADMAP Tasks 427 and 429). The RAMPS themselves carry no names on screen --
// the picker is pictures -- so the only strings here are the family headings, the controls beside
// them, and the three ways a typed range limit can be refused.
$ec_lang['lpn_settings_color_classes']='شمار بازه‌ها';
// "Data classification method", the trade's own term -- ArcGIS Pro's help page is titled
// "Data classification methods" and QGIS calls the act "Classify"; quantile, natural breaks
// (Jenks) and equal interval are all named there. "Range allocation" was our own coinage and
// appears in none of the reference tools. Tom, 2026-08-19: "Don't drop the 'method'. That's the
// point of this control." -- the dropdown holds METHODS, and the noun alone would name the result.
$ec_lang['lpn_color_mode']='تخصیص بازه‌ها';
$ec_lang['lpn_color_ranges_note']='مرزهای زیر پس از تعیین‌شدن ثابت می‌مانند؛ با تغییر نتایج دنبال آن‌ها نمی‌روند. انتخاب یک روش دسته‌بندی داده در بالا مرزها را از وضعیت اکنون سیستم تعیین می‌کند. اگر مقداری را به دست تغییر دهید، روش بالا به دستی تبدیل می‌شود.';
$ec_lang['lpn_color_criterion_note']='این روش مرزهای خود را از یک استاندارد طراحی می‌گیرد، پس تا وقتی این روش برگزیده شده، شمار رنگ‌ها ثابت است.';
$ec_lang['lpn_color_break_number']='یک مرز باید عدد باشد. نقشه تغییر نکرد.';
$ec_lang['lpn_color_break_order']='هر مرز باید از مرز پیش از خودش بزرگ‌تر باشد. نقشه تغییر نکرد.';
$ec_lang['lpn_color_break_count']='باید یک مرز کمتر از شمار رنگ‌ها وجود داشته باشد. نقشه تغییر نکرد.';
$ec_lang['lpn_color_ramp_qualitative']='کیفی';
$ec_lang['lpn_color_ramp_rainbow']='رنگین‌کمان';
$ec_lang['lpn_color_ramp_rainbow_eg']='مطابق با EPANET';
$ec_lang['lpn_color_example_material']='جنس';
$ec_lang['lpn_color_ramp_ylgnbu']='زرد به آبی';
$ec_lang['lpn_color_ramp_rdylbu']='قرمز به آبی، از میان زرد';
$ec_lang['lpn_georef_drop']='مدل را اینجا بگذار';
$ec_lang['lpn_georef_finish']='این جای‌گیری نگه داشته شود';
$ec_lang['lpn_georef_scale']='فاصلهٔ زمینی به ازای هر واحد ترسیم';
// Edited by TGH 2026-09-07
// R-219 (Tom, 2026-09-24, answering R-190): the sentence that replaces the retired "These are
// already lat/lon" button -- typing 1 here reaches the same result the button used to, for a file
// whose own numbers should be used unchanged.
$ec_lang['lpn_georef_scale_tip']='به‌طور خودکار محاسبه می‌شود. برای تغییر، ویرایش کنید. برای استفاده از مختصات فایل بدون تغییر به‌صورت فاصلهٔ زمینی، 1 را وارد کنید، برای نمونه برای فایلی که دستگاه مختصات ندارد.';
$ec_lang['lpn_georef_rotation']='چرخش پادساعت‌گرد (درجه)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_rotation_tip']='چرخش پادساعت‌گرد کل مدل، برای هم‌تراز کردن آن با دستگاه مختصات تازه.';
// Tom's own wording for these two, from his 2026-09-16 edits (dev/tom-coordinate-vocabulary-2026-09-16.md):
// the wizard now ends on whichever coordinate system File, Convert as chose, not always lat/lon.
$ec_lang['lpn_georef_confirm']='مدل در این مکان روی نقشه قرار گیرد؟ پس از آن همچنان می‌توان المان‌ها را یکی‌یکی کشید. ادامه دادن همهٔ مختصات را یک‌جا تبدیل می‌کند. برای بازگرداندن مختصات پیشین، این پروژه را بدون ذخیره ببندید و پروژهٔ اصلی را باز کنید.';
$ec_lang['lpn_georef_done']='این پروژه اکنون در دستگاه مختصات جدید است. می‌توانید المان‌هایی را که به تنظیم بیشتر نیاز دارند همچنان بکشید.';
$ec_lang['lpn_georef_backdrop_unrotated']='تصویر پس‌زمینه همراه با مدل جابه‌جا و اندازه‌اش تغییر داده شد، اما نتوانست چرخانده شود. برای هم‌ترازکردن آن، از نقشه، تصویر پس‌زمینه، جابه‌جایی استفاده کنید.';
$ec_lang['lpn_georef_empty']='آن فایل شبکه‌ای در خود ندارد، پس چیزی برای جای‌گذاری نیست.';
$ec_lang['lpn_georef_unavailable']='ابزار جای‌گیری بارگذاری نشد. صفحه را دوباره بارگذاری کنید و دوباره تلاش کنید.';
// Switching projects while a model is being placed corrupted BOTH of them (Tom, 2026-09-08),
// so the strip refuses and says which two commands end the wizard.
$ec_lang['lpn_georef_tab_locked']='پیش از جابه‌جا شدن میان پروژه‌ها، تبدیل را با دکمهٔ «این جای‌گیری نگه داشته شود» به پایان برسانید، یا لغو را بزنید. جای‌گذاری فقط برای همین پروژه اعمال می‌شود.';
// Saving during the wizard writes a document whose coordinates are half moved, so Save takes the
// same refusal (Tom, 2026-09-08: *"Maybe the Save button should be disabled for consistency."*).
// Its own sentence rather than the one above: the two commands that end the wizard are the same,
// and "before you switch projects" is not true of a save.
$ec_lang['lpn_georef_save_locked']='پیش از ذخیره کردن، جای‌گذاری را با دکمهٔ «نگه‌داشتن این جای‌گذاری» تمام کنید، یا لغو را فشار دهید. پروژه هنوز در حال جای‌گذاری است، پس آنچه روی صفحه است هنوز آن چیزی نیست که در پرونده نوشته می‌شود.';
$ec_lang['lpn_goto_menu']='برو به یک عرض و طول جغرافیایی…';
// Edited by TGH 2026-09-07
// **TOM'S OWN TWO SENTENCES, 2026-09-08**, replacing a longer pair and an explanation he struck:
// *"The tip clarification is pointless IMO because nobody thinks that a single number is a
// lat/lon."* The parser accepts `38,122` and `38.122` as a pair on his ruling of the same day; the
// examples in lpn_goto_bad show all three shapes, which is where somebody whose last attempt failed
// is actually reading.
$ec_lang['lpn_goto_prompt']='عرض و طول جغرافیایی، به همین ترتیب';
$ec_lang['lpn_goto_bad']='این یک عرض و یک طول جغرافیایی نیست. 38 -122 را با یک فاصله میان آن‌ها امتحان کنید.';
$ec_lang['lpn_georef_goto']='برو به…';
$ec_lang['lpn_georef_twopt']='استفاده از دو نقطهٔ شناخته‌شده';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_twopt_tip']='وقتی عرض و طول جغرافیایی واقعی دو نقطه از ترسیم معلوم است، مدل را دقیقاً جای‌گذاری کنید. یکی از آن‌ها را مشخص کنید، عرض و طول جغرافیایی‌اش را وارد کنید، سپس همین کار را برای نقطهٔ دوم انجام دهید. موقعیت، مقیاس و چرخش از آن دو نقطه محاسبه می‌شوند. برای لغو دوباره بزنید، یا Esc را بزنید.';
$ec_lang['lpn_georef_twopt_pick1']='نقطه‌ای از ترسیم خود را که عرض و طول جغرافیایی آن را می‌دانید مشخص کنید.';
$ec_lang['lpn_georef_twopt_pick2']='اکنون نقطهٔ شناخته‌شدهٔ دومی را مشخص کنید، تا جایی که می‌توانید دور از نقطهٔ نخست.';
$ec_lang['lpn_georef_twopt_same']='آن همان نقطه‌ای است که نخست انتخاب کردید. نقطهٔ دیگری انتخاب کنید.';
$ec_lang['lpn_georef_twopt_done']='مدل اکنون بر پایهٔ دو نقطهٔ واردشده جای‌گذاری شده است. آن را بررسی کنید، سپس دکمهٔ «این جای‌گیری نگه داشته شود» را بزنید.';

// ---- The bottom pane (ROADMAP Task 434) ----
// One panel below the map, holding a tab for each thing that is read while the map is edited: the
// profile first, tables later. The toggle is on the toolbar because it is the strip a reader
// scans for "what else can this page show me".
$ec_lang['lpn_pane_toggle']='پنل پایینی';
$ec_lang['lpn_pane_toggle_tip']='پنل زیر نقشه را نمایش یا پنهان می‌کند. این پنل برای هر نوع المان یک جدول و نمودارها را در بر دارد.';
$ec_lang['lpn_pane_resize']='بکشید تا پنل بلندتر یا کوتاه‌تر شود';
$ec_lang['lpn_pane_tab_junctions']='گره‌ها';
$ec_lang['lpn_pane_tab_reservoirs']='مخزن‌ها';
$ec_lang['lpn_pane_tab_tanks']='تانک‌ها';
$ec_lang['lpn_pane_tab_pipes']='لوله‌ها';
$ec_lang['lpn_pane_tab_pumps']='پمپ‌ها';
$ec_lang['lpn_pane_tab_valves']='شیرها';
$ec_lang['lpn_pane_tab_tip']='المان‌ها را مانند یک جدول صفحه‌گسترده ویرایش کنید. ستون‌های نتیجه قابل ویرایش نیستند. برای میانبرهای صفحه‌کلید، راهنما، یادداشت‌ها را ببینید.';
$ec_lang['lpn_pane_popout']='باز کردن در یک جعبه';
$ec_lang['lpn_pane_none']='این شبکه هنوز هیچ‌کدام از این‌ها را ندارد.';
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
$ec_lang['lpn_pane_text_attached']='پیوسته';
$ec_lang['lpn_pane_not_used']='استفاده‌نشده';
// What a filtered table says above its rows, so hidden rows always have a visible cause. {q} is the
// query line, {n} how many rows are showing and {all} how many the table holds unfiltered.
$ec_lang['lpn_pane_filter_note']='پالایش‌شده با {q}. نمایش {n} از {all}.';
$ec_lang['lpn_pane_filter_clear']='نمایش همه';
// Added to the filtered table's line (Task 738): rows edited since Filter in table was pressed stay
// in the table even when they no longer match, dimmed and marked, until it is pressed again. {n} is
// how many. Worded as a label and a count so no plural form is needed.
$ec_lang['lpn_pane_filter_stale']='ردیف‌هایی که دیگر هم‌خوانی ندارند: {n}.';
// Not lpn_pane_none: the network may be full of pipes and none of them match the filter, which is a
// different fact and the one the reader needs.
$ec_lang['lpn_pane_filter_none']='هیچ‌چیز در این جدول با پالایه هم‌خوانی ندارد.';
// Selection only (Task 757): the Tables pane filtered to what is selected on the map. Parallel to
// lpn_pane_filter_note. The line names the Find filter too when both are on.
$ec_lang['lpn_pane_filter_sel_note']='فقط گزینش. نمایش {n} از {all}.';
$ec_lang['lpn_pane_filter_sel_and']='پالایش‌شده با {q} و فقط گزینش. نمایش {n} از {all}.';
$ec_lang['lpn_pane_filter_sel_none']='هیچ‌یک از المان‌های انتخاب‌شده در این جدول نیست.';
$ec_lang['lpn_pane_sel_only']='فقط گزینش';
$ec_lang['lpn_pane_sel_only_none']='هیچ المانی انتخاب نشده است. نخست المان‌ها را روی نقشه انتخاب کنید.';
// Show scenarios (Tom, 2026-10-05): the table's cell menu switch that lists every asset once per
// scenario, with a Scenario column after ID.
$ec_lang['lpn_pane_scn_show']='نمایش سناریوها';
// Two switches on the cell menu while Show scenarios is on (Tom, 2026-10-07): keep only the rows whose
// scenario holds a value of its own in this table, and keep only the open scenario's rows.
$ec_lang['lpn_pane_scn_ov_only']='فقط مقادیر اختصاصی';
$ec_lang['lpn_pane_scn_cur_only']='فقط سناریوی جاری';
$ec_lang['lpn_pane_inactive_show']='شامل توپولوژی غیرفعال';
// The line above a table while either switch is on, beside the filter's own Show all. {filters} is one
// or both of the two switch names, joined by a comma; {n} the rows showing, {all} the rows without them.
$ec_lang['lpn_pane_scn_filter_note']='{filters}. نمایش {n} از {all}.';
// The cell menu's item that removes the selected cells' scenario overrides, so each reads what its
// scenario inherits (Tom, 2026-10-06). Greyed when no selected cell holds one.
$ec_lang['lpn_ovm_child_ask']='مقادیر اختصاصی فرزندها پاک شوند (جمعاً {n})؟';
$ec_lang['lpn_ovm_child_tip']='سناریوهای فرزند این مقدار را اختصاصی کرده‌اند (جمعاً {n}). برای پاک کردن مقادیر اختصاصی آن‌ها کلیک کنید.';
$ec_lang['lpn_ovm_dot_clear']='برای پاک کردنش کلیک کنید.';
$ec_lang['lpn_ovm_dot_set']='به ارث رسیده. کلیک کنید تا در این سناریو مقدار اختصاصی با مقدار نشان‌داده‌شده شود.';
$ec_lang['lpn_pane_clear_override']='پاک کردن مقدار اختصاصی';
// The tip on a table cell holding a value set in its row's scenario (Tom, 2026-10-06: "Demand alt.:
// Max day"). {category} is an lpn_alt_cat_* name; {alternative} is the alternative's name, which
// in Basic mode is its scenario's.
$ec_lang['lpn_pane_scn_alt_tip']='{category} جایگزین: {alternative}';
// The pin beside the ID in the first column. The ID itself was this control until 2026-09-19,
// underlined and turning link blue; the ID is an ordinary editable cell now and this is the way
// back to the map. It is the button's ONLY name, the button having no text, so it is both the tip
// and what a screen reader says, with the ID read after it.
$ec_lang['lpn_pane_goto_tip']='بزرگ‌نمایی و انتخاب';
$ec_lang['lpn_goto_on_map']='نمایش روی نقشه';
$ec_lang['lpn_pane_select_on_map']='انتخاب روی نقشه';
$ec_lang['lpn_pane_unselect_on_map']='لغو انتخاب روی نقشه';
$ec_lang['lpn_pane_print']='چاپ جدول';
// Tom, 2026-10-06. Copy with headings puts the heading line, unit included, above the selected cells; plain
// Copy never does. The two Export rows download the whole table as shown.
$ec_lang['lpn_pane_copy_heads']='کپی با سرستون‌ها';
// Tom, 2026-10-07. File, Export to, ODS/XLSX/CSV file: a box asking which tables and which scenarios.
// {format} is ODS, XLSX or CSV, the file format's own name, never translated.
$ec_lang['lpn_export_table_title']='برون‌بری به {format}';
$ec_lang['lpn_export_table_current']='کنونی';
$ec_lang['lpn_export_table_all']='همه';
$ec_lang['lpn_export_table_go']='برون‌بری';
$ec_lang['lpn_export_table_scn_note']='نتیجه‌ها فقط برای سناریویی که آخرین بار محاسبه شده برون‌بری می‌شوند.';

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
$ec_lang['lpn_menu_project']='آب';
// THE ONE MENU-BAR ITEM WITH A TIP (Task 499.02). The other five are the words every application
// uses; this one is ours, and the tip says what a person gains by opening it. **The value is TOM'S
// OWN FINAL WORDING, 2026-08-24, and it is set verbatim** -- an earlier draft added "under the map"
// to his sentence, which was both an edit he did not make and factually wrong: the transport sits in
// the TOOLBAR, above the map. Do not qualify this sentence again. The rule it states is in
// dev/looped-network-calculator-scope.md: every command lives in the menu bar, the transport is the
// one exception, and it is exempt because it is a position in a run rather than a command.
$ec_lang['lpn_menu_project_tip']='هر آنچه ویژهٔ مدل‌سازی شبکهٔ آب است (جز کنترل‌های پخش پویانمایی)';
$ec_lang['lpn_tables_menu']='جدول‌ها';
// Water > Morph (Task 781; Tom, 2026-10-14: *"I like the term 'Morph' (Transform) for this feature"*;
// first built as Change type, Tom, 2026-10-05: *"It would be nice to provide a tool under Water or Tables
// to Change node type for any asset, where if it has information that can't be ported to the new
// type, we alert and ask."*). The fly-out reuses lpn_tool_add_junction/_reservoir/_tank. The box it
// asks in lists one line per value lost: {id} is the asset's ID, {property} a field label the
// popup already uses, {value} the number or name with its unit, {scenario} a scenario's name.
// dev/asset-type.md.
$ec_lang['lpn_morph_menu']='تغییر نوع';
$ec_lang['lpn_morph_tip']='گره‌های انتخاب‌شده را به گره، مخزن یا تانک تغییر می‌دهد، یا اتصال‌های انتخاب‌شده را به لوله، پمپ یا شیر. هر المان شناسه، جا، اتصال‌ها و هر مقداری را که نوع تازه نیز دارد نگه می‌دارد. در پایه خود المان تغییر می‌کند، و اگر مقداری از دست برود نخست از شما پرسیده می‌شود. در هر سناریوی دیگر، نوع تازه فقط در همان سناریو مقدار اختصاصی است، و مقدارهایی که فقط نوع تازه دارد از تنظیمات، المان‌ها، مقادیر ایجاد آغاز می‌شوند.';
$ec_lang['lpn_morph_ok']='تغییر';
// {ids} lists the selected assets of the other kind (nodes when a link type was chosen, and links
// when a node type was chosen), separated by commas.
$ec_lang['lpn_morph_other_kind']='یک گره را فقط می‌توان به نوع دیگری از گره تغییر داد و یک اتصال را فقط به نوع دیگری از اتصال. تغییر نوع نیافتند: {ids}';
// The Properties row shown where a scenario morphs the asset (Task 781): the type it is in this
// scenario, beside the override marker.
$ec_lang['lpn_field_type_tip']='نوع این المان در این سناریو، که با تغییر نوع تعیین می‌شود. مقدار اختصاصی را پاک کنید تا نوع سناریوی والد به کار رود.';
$ec_lang['lpn_change_type_lost']='این مقدارها از دست می‌روند:';
// The key to the lines under it (Tom, 2026-10-06: *"Provide a key for the loss report. 'ID: Lost entry'."*).
$ec_lang['lpn_change_type_key']='هر خط: شناسه: ویژگی و مقداری که از دست می‌رود';
$ec_lang['lpn_change_type_line']='{id}: {property} {value}';
$ec_lang['lpn_change_type_line_scenario']='{id}: {property} {value}، در سناریوی {scenario}';
$ec_lang['lpn_change_type_line_alternative']='{id}: {property} {value}، در گزینهٔ جایگزین {alternative}';
$ec_lang['lpn_change_type_more']='و {n} مورد دیگر.';
// Heads the lines a tank-to-reservoir or reservoir-to-tank change states rather than loses: the
// water surface is carried, so the new head or water depth is listed with its value.
$ec_lang['lpn_change_type_surface']='این‌ها سطح آب را همان‌جا که بود نگه می‌دارند. هد یک مخزن برابر است با تراز تانک به‌علاوهٔ عمق آب آن، و عمق آب یک تانک برابر است با هد مخزن منهای تراز آن:';
$ec_lang['lpn_change_type_meaning']='این کنترل‌ها و قاعده‌ها گرهٔ در حال تغییر را آزمون می‌کنند و آن را به‌گونه‌ای دیگر خواهند خواند: گره با فشارش آزمون می‌شود، و تانک یا مخزن با تراز آبش.';
// The link half (Tom, 2026-10-06: "Proceed."). Each heads a list of "ID: entry" lines.
$ec_lang['lpn_change_type_born']='این مقدارها تازه‌اند و مانند یک المان تازه‌ترسیم‌شده تنظیم شده‌اند:';
$ec_lang['lpn_change_type_no_curve']='{id}: منحنی هد پمپ ندارد، پس پمپ تا زمانی که یکی برگزیده شود هدی اضافه نمی‌کند، و خروجی inp. آن را به‌صورت لوله می‌نویسد';
$ec_lang['lpn_change_type_becomes']='{id}: {property} {value}، در سناریوی {scenario}، به {new} تبدیل می‌شود';
$ec_lang['lpn_change_type_customers']='فقط یک لوله مشترک را تغذیه می‌کند، پس این مشترک‌ها به‌جای آن به گرهٔ نشان‌داده‌شده در پرانتز متصل می‌شوند، جایی که مصرف آن‌ها از پیش اعمال شده است. آن‌ها همان‌جا که ترسیم شده‌اند می‌مانند و مصرفشان بدون تغییر است:';
$ec_lang['lpn_change_type_setting']='این کنترل‌ها و قاعده‌ها تنظیم یک اتصالِ در حال تغییر را می‌دهند یا آزمون می‌کنند. تنظیم در لوله، پمپ و شیر کمیتی متفاوت است، پس این‌ها آن را به‌گونه‌ای دیگر خواهند خواند:';
$ec_lang['lpn_change_type_rules']='این سطرهای قاعده یک اتصال را با نوعش نام می‌برند و به‌جای آن نوع تازهٔ آن را نام خواهند برد:';
$ec_lang['lpn_tables_menu_tip']='المان‌ها را در جدول‌ها در پنل پایین ببینید و ویرایش کنید.';
// The Run row's own tip, NOT lpn_time_run_tip: this row exists partly to answer "where is my Run
// button?" for somebody whose project recalculates by itself, and that sentence is not true of the
// toolbar button, which is the one that goes away.
// Edited by TGH 2026-09-07
$ec_lang['lpn_run_menu_tip']='اجرای شبیه‌سازی. وقتی «محاسبهٔ خودکار» در تنظیمات، محاسبه، حل‌کننده علامت خورده باشد لازم نیست. وقتی علامتش برداشته شود، دکمهٔ محاسبه در نوار ابزار نمایان می‌شود.';
// ---- automatic recalculation (Task 467) ----
// "Simulation" rather than "network" or "results": it is the word EPANET uses for working a network
// out over time, and this switch is about the run, not about the drawing.
$ec_lang['lpn_settings_auto_run']='محاسبهٔ خودکار';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_auto_run_tip']='اگر محاسبهٔ دوباره بسیار کند است، خاموش کنید. تا وقتی این روشن است، دکمهٔ محاسبه پنهان است.';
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
$ec_lang['lpn_time_run_slow']='محاسبهٔ این شبکه {secs} ثانیه طول کشید، و «محاسبهٔ خودکار» علامت خورده است، پس پس از هر تغییری دوباره محاسبه می‌شود. برای متوقف کردن این کار و نمایش دکمهٔ محاسبه، علامت «محاسبهٔ خودکار» را در تنظیمات، محاسبه، حل‌کننده بردارید.';
// Moved out of the suite-wide More menu, 2026-08-13 (Tom: "the walkthrough is a little
// incongruous... Should it go in the lpn menu instead?"). It should, for two reasons the More menu
// could not satisfy. The post is entirely about THIS calculator, so beside About/Install/Contact
// the plural read as "guides to the calculators" and overstated it; here it needs no qualifier.
// And every other menu-bar item acts on the project, while this one leaves the site -- unremarkable
// as a row inside Help, out of place as a sixth document verb.
$ec_lang['lpn_menu_help']='راهنما';
// PLURAL is literally true and is not aspirational (Tom, 2026-08-13): the single post contains
// three use-case walkthroughs of this calculator. So the row links straight to the post; no blog
// label page is needed to make the plural honest.
//
// The post is in English and the label does NOT say so (Tom, 2026-08-13): "I am inclined to take my
// chances with automatic browser translators and not flag it as English." Browser translation is
// good enough on a blog page, and a permanent "(in English)" cost more, constantly, than the
// occasional reader who meets it untranslated.
$ec_lang['lpn_help_screenshots']='گالری تصاویر صفحه';
$ec_lang['lpn_help_walkthroughs']='راهنماهای گام‌به‌گام';
// Replaces "Clear project" (Task 211). Tom, 2026-08-04: that command was a vestige of the days when
// this page held ONE project -- with tabs, emptying a project is not a thing anyone needs, because
// starting a new tab and closing the old one is the same act in fewer ideas. What is genuinely still
// wanted is emptying the DRAWING while keeping the project: duplicate a project, delete its network,
// keep its settings and its background image.
$ec_lang['lpn_edit_delete_network']='حذف شبکه';
$ec_lang['lpn_confirm_delete_network']='هر گره، لوله و متن (Text) در این پروژه حذف شود؟ تصویر پس‌زمینه، نام پروژه و تنظیمات شما نگه داشته می‌شوند.';
// Find and replace (Tasks 420, 353 and 389). One panel does all three jobs: an exact ID lookup,
// which is what EPANET's Map Finder does; a condition on a value, which nothing else offers; and a
// write to everything the condition matched. **It is called by the standard name** -- Tom,
// 2026-08-24: "call it the standard 'Find and replace'. Do that under Edit. Very conventional,
// though deceptively understated for such a powerful thing, as always." The understatement is the
// point: a conventional name is what makes a powerful command findable by somebody who has never
// read a word about this page.
$ec_lang['lpn_find_menu']='یافتن و جایگزینی';
// Copy and Paste properties (Task 782; Tom, 2026-10-12: a clipboard, no confirmation). Identity and
// placement are never pasted.
$ec_lang['lpn_copy_props_menu']='کپی ویژگی‌ها';
$ec_lang['lpn_copy_props_done']='ویژگی‌های {id} کپی شد.';
$ec_lang['lpn_copy_props_no_overrides']='مقدار اختصاصی‌ای برای کپی نیست.';
$ec_lang['lpn_copy_props_done_ov']='مقادیر اختصاصی {id} در این سناریو کپی شد.';
$ec_lang['lpn_paste_alt_created']='گزینهٔ جایگزین {name} در دستهٔ {category} برای این سناریو ساخته شد.';
$ec_lang['lpn_paste_props_menu']='چسباندن ویژگی‌ها به انتخاب';
$ec_lang['lpn_paste_props_off_none']='چیزی کپی نشده است. روی یک المان کلیک راست کنید یا آن را نگه دارید و کپی ویژگی‌ها را انتخاب کنید.';
$ec_lang['lpn_paste_props_off_select']='المان‌هایی را که می‌خواهید در آن‌ها بچسبانید انتخاب کنید، سپس چسباندن ویژگی‌ها به انتخاب را انتخاب کنید.';
$ec_lang['lpn_paste_props_off_kind']='هیچ‌یک از المان‌های انتخاب‌شده نمی‌تواند ویژگی‌های کپی‌شده را بپذیرد.';
$ec_lang['lpn_tsb_menu']='نمودار سری زمانی';
// The map's right-click (and long press) menu on a Text and on a dragged label (2026-10-14). Edit text
// opens the in-place editor; Reset position sends a dragged label or an attached Text home.
$ec_lang['lpn_ctx_edit_text']='ویرایش متن';
$ec_lang['lpn_ctx_reset_position']='بازنشانی جا';
$ec_lang['lpn_ctx_reset_position_off_tip']='فقط برچسب یا متنِ متصلی که از جای خودش کشیده شده باشد قابل بازنشانی است.';
$ec_lang['lpn_tsb_off_tip']='به نتیجه‌های بازهٔ زمانی نیاز دارد. در تنظیمات، محاسبه، زمان یک کل مدت اجرا تعیین کنید و محاسبه کنید.';
$ec_lang['lpn_tsb_close']='بستن نمودار';
$ec_lang['lpn_tsb_resize']='برای تغییر اندازه بکشید';
$ec_lang['lpn_tsb_quantity']='کمیت برای نمودار';
$ec_lang['lpn_tsb_max']='پیش از باز کردن نمودار دیگر، یکی را ببندید. تا {n} نمودار باز می‌ماند.';
$ec_lang['lpn_paste_done_one']='ویژگی‌های {id} در {to} چسبانده شد. مقدارهای تغییرکرده: {n}.';
$ec_lang['lpn_paste_done_many']='ویژگی‌های {id} در {m} المان چسبانده شد. مقدارهای تغییرکرده: {n}.';
$ec_lang['lpn_paste_skip_breakdown']='چسبانده نشد: {n} (مصرف فهرستی از دسته‌هاست).';
$ec_lang['lpn_paste_skip_valve']='چسبانده نشد: {n} (نوع شیرها فرق دارد).';
$ec_lang['lpn_find_title']='یافتن و جایگزینی';
$ec_lang['lpn_find_scope']='چه چیزی جست‌وجو شود';
$ec_lang['lpn_find_scope_all']='همه‌چیز';
$ec_lang['lpn_find_scope_source']='منبع';
$ec_lang['lpn_find_source_no_chemical']='هیچ مادهٔ شیمیایی ردیابی نمی‌شود، پس هیچ گرهی منبع ندارد.';
$ec_lang['lpn_find_property']='ویژگی';
$ec_lang['lpn_find_condition']='شرط';
$ec_lang['lpn_find_value']='مقدار';
$ec_lang['lpn_find_btn']='یافتن';
// THE TABLE FILTER (Task 597). {q} is the query line as the reader wrote it, {n} and {all} are
// whole numbers. Tom, 2026-09-06: "Maybe Find could have next to the Find button a Filter in tables
// button ... with a selector for which table." Task 708, 2026-09-23: the button sits on the
// same line as Find. R-197 (2026-09-25), after the selector was cut and Tom reported "We lost the
// selector now": "I think what is simplest and closest to what we have is a simple 'Filter in
// table' button ... I think it implies that we filter all tables insofar as we can if 'Everything'
// is selected." One button, no selector; which table(s) it fills follows the scope in
// buildFilterRow()/applyTableFilter(), never a control of its own.
$ec_lang['lpn_find_filter_btn']='پالایش در جدول کنونی';
$ec_lang['lpn_find_filter_tip']='فقط ردیف‌هایی را نشان بده که با «چه چیزی جست‌وجو شود» در بالا هم‌خوانی دارند، در هر جدولی که جست‌وجو شده است.';
// The multi-table receipt, printed when "Everything" (or a typed compound query) filters more than
// one table at once: one {table}: {n} of {all} row per table the query could be asked of, joined
// into {rows} of the summary line below. Every number is a count already shown on the table's own
// banner; this line only says which tables got one.
$ec_lang['lpn_find_filter_row']='{table}: {n} از {all}';
$ec_lang['lpn_find_filter_summary']='پالایش‌شده با {q}. {rows}.';
// The one case a typed query can reach with no table left to fill: every property it names is one
// no table on this page carries (Everything.Connectivity, filtering junctions and reservoirs and
// tanks, does not reach this line; it is here for a future property that names nothing at all).
$ec_lang['lpn_find_filter_none']='این پرسمان به هیچ جدولی اعمال نمی‌شود.';
// The conditions read as the middle of a sentence: "ID contains 12", "Pressure below 20".
// Keep them lowercase, so the three pull-downs read left to right, and keep them COPULA-FREE
// (Task 438 Wave 0): a finite verb has to agree with the property noun chosen in the select above
// it, and no one fixed fragment can agree with Diameter, Elevation and Status at once.
// **THE COMPARISON WORDS ARE EPANET'S** (Tom, 2026-09-06: "EPANET uses Below, Equal to, and Above
// for filter comparisons. I like this."). They were "greater than" and "less than" until the table
// filter shipped (Task 597), and one vocabulary across the two boxes is the whole point: a filter
// and a search that teach different words for one idea are two things to learn. The old spellings
// are still ACCEPTED by the query parser, so a line written down before the change still reads.
$ec_lang['lpn_find_op_contains']='شامل';
$ec_lang['lpn_find_op_equals']='برابر با';
$ec_lang['lpn_find_op_gt']='بزرگ‌تر از';
$ec_lang['lpn_find_op_lt']='کوچک‌تر از';
// A condition that takes no value: it asks whether the asset states this property at all.
$ec_lang['lpn_find_op_empty']='خالی';
// {n} is a whole number.
$ec_lang['lpn_find_count']='{n} یافت شد. برای رفتن به یکی از آن‌ها، آن را انتخاب کنید.';
$ec_lang['lpn_find_shift_hint']='Shift+کلیک برای تغییر وضعیت: اگر در مجموعهٔ انتخاب نیست افزوده می‌شود، و اگر از پیش در آن است حذف می‌شود.';
$ec_lang['lpn_find_none']='چیزی مطابقت نداشت.';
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
$ec_lang['lpn_find_op_top']='بالاترین {n} مورد';
$ec_lang['lpn_find_op_bottom']='پایین‌ترین {n} مورد';
// EPANET's Map Finder calls this "Adjacent Links". Said plainly here: the pipes, pumps and valves
// that meet at the node you found.
$ec_lang['lpn_find_no_value']='آنچه را باید جست‌وجو شود وارد کنید.';
// Task 540: the disconnected-node report. "Disconnected" is three different faults and each is
// said as a CONDITION on one property, so the report is the Find panel with a different condition
// rather than a second tool. Each op completes the sentence "Junction.Connection ___".
$ec_lang['lpn_find_prop_connection']='همبندی';
$ec_lang['lpn_find_prop_demand_desc']='توضیح دستهٔ مصرف';
// **ALL FOUR ARE TOM'S OWN WORDS, 2026-08-26**, and so is the ORDER. His frame: *"I see two
// points, sources and this node. And I see either no connection (missing link) or no open
// connection."* Two points x two kinds of break, plus his original local question, is this menu.
// They NEST -- each row is the one above plus one more way to be cut off -- which is what a
// searcher wants: pick how wide to cast. Earlier wordings ("is cut off for any reason", "is
// behind closed links", "reaches no source") presented four mutually exclusive cases he did not
// recognise, and "is behind closed links" never said behind them RELATIVE TO WHAT. Do not restore.
$ec_lang['lpn_find_op_conn_unlinked']='بدون اتصالی در گره';
$ec_lang['lpn_find_op_conn_noopen']='بدون اتصال بازی در گره';
$ec_lang['lpn_find_op_conn_nolinksource']='بدون مسیر اتصالی به یک منبع';
$ec_lang['lpn_find_op_conn_noopensource']='بدون مسیر بازی به یک منبع';
// A result row prints the NARROWEST condition true of that node beside its id, because "no links"
// says more than "no open path to a source" and both are true of the same node. It prints the
// SAME four keys above with the first letter capitalized in code (findConnLabel()), not a second
// capitalized copy of each (Task 699, Tom 2026-09-30: "do the Find redesign").
// "None" is the good news a report is run for, so it is said out loud rather than left as a blank
// box.
$ec_lang['lpn_find_conn_none']='همهٔ گره‌ها متصل‌اند.';
$ec_lang['lpn_find_conn_no_fixed']='این شبکه مخزن یا تانکی ندارد، پس منبعی برای رسیدن به آن وجود ندارد. فقط می‌توان بدون اتصالی در گره و بدون اتصال بازی در گره را جستجو کرد.';
// Task 540: the query written as one line, above the Find button -- and typed into. The controls
// write it and it writes the controls, so it teaches the shape of a search by being operated from
// either end.
$ec_lang['lpn_find_query_tip']='جست‌وجوی داده‌شده به‌صورت یک پرسمان متنی. تغییر پرسمان، کنترل‌های بالا را به‌روز می‌کند.';
$ec_lang['lpn_find_query_label']='پرسمان';
// Tom's own line, 2026-08-26, and "expandable" is his word: it says the grammar will grow.
$ec_lang['lpn_find_query_hint']='شرط‌ها را با و، یا و پرانتز () ترکیب کنید';
// The two joining words. They are TRANSLATED, like every other word in the query line -- but the
// English spellings are accepted in every language as well, so a query pasted from a colleague or
// from our documentation still runs.
$ec_lang['lpn_find_q_and']='و';
$ec_lang['lpn_find_q_or']='یا';
// When the typed query says more than three pull-downs can say, the pull-downs LEAVE rather than
// stand there describing a search that is not the one about to run.
$ec_lang['lpn_find_q_aside']='کنترل‌ها نمی‌توانند پرسمان زیر را بیان کنند، پس پنهان شده‌اند.';
$ec_lang['lpn_find_q_restore']='در عوض از کنترل‌ها استفاده کنید';
$ec_lang['lpn_replace_q_bad']='این پرسمان قابل فهم نیست، پس چیزی نمی‌تواند تغییر کند. نخست آن را در بالا اصلاح کنید.';
// The parse errors. Each says what could not be understood and where, and NONE of them is followed
// by a search: a query that cannot be read searches nothing.
// {n} is a whole number; {w} is the word the reader typed; {list} is a comma-separated list of the
// words that would have worked.
$ec_lang['lpn_find_q_err_pos']='(در نویسهٔ {n})';
$ec_lang['lpn_find_q_err_empty']='پرسمان خالی است، پس چیزی جستجو نخواهد شد.';
$ec_lang['lpn_find_q_err_scope']='چیزی به نام {w} برای جستجو وجود ندارد. یکی از این‌ها را امتحان کنید: {list}';
$ec_lang['lpn_find_q_err_dot']='میان چیزی که جستجو می‌شود و ویژگی‌اش یک نقطه بگذارید، مانند گره.شناسه';
$ec_lang['lpn_find_q_err_prop']='ویژگی {scope} نیست: {w}. یکی از این‌ها را امتحان کنید: {list}';
$ec_lang['lpn_find_q_err_op']='شرطی برای {prop} نیست: {w}. یکی از این‌ها را امتحان کنید: {list}';
$ec_lang['lpn_find_q_err_value']='این شرط به مقداری پس از خود نیاز دارد: {op}';
$ec_lang['lpn_find_q_err_quote']='دور مقدار متنی گیومه بگذارید: {w} عدد نیست.';
$ec_lang['lpn_find_q_err_quote_end']='این متنِ گیومه‌دار، گیومهٔ بستن ندارد.';
$ec_lang['lpn_find_q_err_close']='این پرانتز ( باز شد و هرگز بسته نشد.';
$ec_lang['lpn_find_q_err_open']='این پرانتز ) چیزی را نمی‌بندد.';
$ec_lang['lpn_find_q_err_end']='چیزی پس از این انتظار نمی‌رفت. دو جستجو را با {and} یا {or} پیوند دهید.';
// Replace (Task 389): the same search, plus a write. It sits inside the Find panel, so the heading
// says what the section does to the list above it rather than naming a second tool. "Assets" is the
// word this page already uses for its nodes and pipes.
$ec_lang['lpn_replace_title']='تغییر آنچه یافت شد';
$ec_lang['lpn_replace_prop']='ویژگیِ مورد تغییر';
$ec_lang['lpn_replace_value']='مقدار جدید';
$ec_lang['lpn_replace_source']='منبع مقدار تازه';
$ec_lang['lpn_replace_asked']='ترازهای درخواست‌شده برای گره‌ها ({n}). نتیجه‌ها با دریافت نمایان می‌شوند.';
$ec_lang['lpn_replace_btn']='جایگزینی';
// The count IS the confirmation: a bulk write reaches assets spread over a map the user is not
// looking at, so it is shown, and answered, before anything is written. {n} is a whole number.
$ec_lang['lpn_replace_preview']='المان‌ها تغییر کنند ({n})؟';
$ec_lang['lpn_replace_apply']='تغییر آن‌ها';
$ec_lang['lpn_replace_done']='المان‌های تغییرکرده: {n}. این را می‌توان در یک گام واگرد کرد.';
$ec_lang['lpn_replace_none']='چیزی تغییر نمی‌کند.';
$ec_lang['lpn_replace_no_value']='مقدار تازه را وارد کنید.';
$ec_lang['lpn_replace_scope']='یک نوع المان را در بالا انتخاب کنید. جایگزینی فقط مقدارهای همان نوع را تغییر می‌دهد.';
// ---- the profile view (ROADMAP Task 409) ------------------------------------------------------
// A drawing of the ground and the hydraulic grade line along one chosen route through the network.
// {u} is a unit name, {n} a count and {len} a length; they are substituted, not concatenated, so a
// language that puts the unit somewhere else can.
$ec_lang['lpn_profile_menu']='نیم‌رخ';
$ec_lang['lpn_graphs_menu']='نمودارها';
// **THE SYNONYMS ARE IN dev/plain-sentences.md, THE CHANNEL MEANT FOR THEM.** They
// shipped as `lpn_profile_tip_syn` / `lpn_profile_title_syn` -- ordinary $ec_lang keys with no call
// site, which nothing rendered and which a sprint would have translated into 26 languages for
// nobody to read. Sprint 459's Wave 0 found them; Tom ruled the move on 2026-08-24 ("these _syns
// are really needed. Are they simply keyed wrong? I guess 1. My mistake."), which is the written
// permission a plain sentence requires. Same text, correct channel.
$ec_lang['lpn_profile_title']='نیم‌رخ در طول یک مسیر';
// Task 433 -- the path chooser. The gesture is Google Directions': click the start node, move over
// the map to see the path, click to add a stop, double-click to finish.
$ec_lang['lpn_profile_draw_start']='گرهای را که مسیر از آن آغاز می‌شود انتخاب کنید.';
$ec_lang['lpn_profile_draw_more']='برای دیدن مسیر، روی نقشه حرکت کنید. برای افزودن یک گره، آن را انتخاب کنید. برای پایان دادن دوبار کلیک کنید. Esc لغو می‌کند.';
$ec_lang['lpn_profile_draw_blocked']='هیچ مسیری از {a} به {b} نیست. گرهٔ دیگری انتخاب کنید.';
$ec_lang['lpn_profile_tap_start']='گرهای را که مسیر از آن آغاز می‌شود انتخاب کنید.';
$ec_lang['lpn_profile_tap_more']='برای دیدن مسیر، گرهای را انتخاب کنید. برای افزودن آن فشار دهید و نگه دارید. برای پایان دادن دوبار ضربه بزنید. برای لغو دوباره نیم‌رخ را بزنید.';
$ec_lang['lpn_profile_say_idle']='برای انتخاب مسیری تازه روی نقشه، دوباره نیم‌رخ را بزنید.';
$ec_lang['lpn_profile_none']='هنوز مسیری نیست. برای انتخاب یکی روی نقشه، دوباره نیم‌رخ را بزنید.';
$ec_lang['lpn_profile_choose']='یک گرهٔ آغاز و یک گرهٔ پایان انتخاب کنید.';
$ec_lang['lpn_profile_no_path']='این دو گره با هیچ مسیری به هم متصل نیستند.';
$ec_lang['lpn_profile_no_solve']='هنوز نتیجه‌ای نیست، پس فقط خط زمین رسم شده است.';
$ec_lang['lpn_profile_summary']='گره‌ها: {n}، طول: {len} {u}';
$ec_lang['lpn_profile_axis_station']='فاصله در طول مسیر ({u})';
$ec_lang['lpn_profile_axis_elev']='تراز و هد ({u})';
$ec_lang['lpn_profile_ground']='سطح زمین';
$ec_lang['lpn_profile_hgl']='خط فشار هیدرولیکی';
// ---- Task 509: the two operations the control column took with it ----------------------------
// Task 506 removed the From/To pull-downs and the waypoint chips, and with them the only way to
// change ONE end of a path or take ONE node off it. They come back in an overlay box over the map,
// reached by this button, so the panel stays one line and the map keeps its full width. The four
// keys above (`_from`, `_to`, `_through`, `_clear`) are the box's own labels again.
$ec_lang['lpn_profile_edit']='ویرایش';
$ec_lang['lpn_profile_edit_tip']='یک سر مسیر را تغییر دهید، یا یک گره را از آن بردارید، بدون این‌که کل مسیر را دوباره رسم کنید.';
// **A POINTER/TOUCH PAIR, and the suffix is the VERB each one uses.** `_click` was `_say` until
// Tom read it (2026-08-27: *"What is '_say' supposed to mean? Don't you mean '_click'?"*). He is
// right: its twin is `_tap`, so the only thing the two names can honestly differ by is the word
// inside them, and `_say` named nothing at all.
$ec_lang['lpn_profile_edit_click']='هر نقطه روی مسیر را برای جابه‌جایی بکشید. برای برداشتن نقطه‌ای که افزوده‌اید، آن را انتخاب کنید.';
$ec_lang['lpn_profile_edit_tap']='هر نقطه روی مسیر را برای جابه‌جایی بکشید. برای برداشتن نقطه‌ای که افزوده‌اید، آن را انتخاب کنید.';
$ec_lang['lpn_profile_edit_nowhere']='نقطه‌ای روی مسیر باید یک گره باشد. مسیر تغییر نکرد.';
// ---- Task 510: paths kept in the project, by name ---------------------------------------------
// A client report carries the same three or four profiles every time, so a path is worth keeping.
// {n} is a count, {name} a name the user typed and {ids} a list of node names; all substituted.
$ec_lang['lpn_profile_saved']='مسیرهای ذخیره‌شده';
$ec_lang['lpn_profile_new']='مسیر ذخیره‌شدهٔ جدید…';
$ec_lang['lpn_profile_new_name']='مسیر {n}';
$ec_lang['lpn_profile_rename']='تغییر نام مسیر…';
$ec_lang['lpn_profile_delete']='حذف مسیر';
$ec_lang['lpn_profile_open']='باز کردن فایل نیم‌رخ EPANET…';
$ec_lang['lpn_profile_file_done']='نیم‌رخ از فایل خوانده شد: {used} گره از {total} گره در این شبکه یافت شد.';
$ec_lang['lpn_profile_file_missing']='در فایل نام برده شده اما در این شبکه نیست: {ids}.';
$ec_lang['lpn_profile_file_short']='فایل کمتر از دو گره از این شبکه را نام می‌برد، پس نیم‌رخی برای ترسیم وجود ندارد.';
$ec_lang['lpn_profile_prompt_name']='نامی برای این مسیر';
$ec_lang['lpn_profile_delete_confirm']='مسیر ذخیره‌شدهٔ {name} حذف شود؟ خود ترسیم تغییر نمی‌کند.';
$ec_lang['lpn_profile_none_saved']='هنوز مسیر ذخیره‌شده‌ای نیست';
$ec_lang['lpn_profile_missing']='مسیر ذخیره‌شدهٔ {name} از گره‌هایی استفاده می‌کند که در این پروژه نیستند: {ids}';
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
$ec_lang['lpn_ts_menu']='سری زمانی';
$ec_lang['lpn_ts_tip']='نتیجه‌های یک یا چند المان را در طول یک شبیه‌سازی بازهٔ زمانی نمودار می‌کند.';
$ec_lang['lpn_ts_title']='مقادیر در برابر زمان';
$ec_lang['lpn_ts_group_nodes']='گره‌ها';
$ec_lang['lpn_ts_group_links']='اتصال‌ها';
$ec_lang['lpn_pgraph_none']='این المان در اجرای کنونی نتیجه‌ای ندارد.';
// The Properties graph's own selector entry for a source share (Tom, 2026-09-30: "In selector, use
// 'Source share from {trace node}'"). Distinct from the shared lpn_result_source_share, which still
// labels the bare quantity everywhere else -- the Tables column, Find's property list, the Labels
// popover and the colour legend -- where naming the trace node in every heading would be clutter.
$ec_lang['lpn_pgraph_source_share_from']='سهم منبع از {node}';
$ec_lang['lpn_result_pump_head_tip']='هدی که پمپ از مکش تا تخلیه اضافه می‌کند، به‌صورت عددی مثبت نشان داده می‌شود. حل‌کننده و فایل‌های EPANET آن را به‌صورت افت هد منفی ثبت می‌کنند.';
// The Full report puts every node and link in one table, where a node's Head column already sits, so a
// pump's column there says whose head it is. Elsewhere the pump's own row or tab says so, and lpn_result_pump_head is enough.
$ec_lang['lpn_report_pump_head']='هد پمپ';
$ec_lang['lpn_ts_add']='افزودن انتخاب‌شده‌ها';
// Said out loud rather than ignored: a button that does nothing cannot be told from a broken one.
$ec_lang['lpn_ts_add_none']='چیزی برای افزودن یافت نشد.';
$ec_lang['lpn_ts_clear']='حذف همه';
$ec_lang['lpn_ts_chip_tip']='برداشتن {id} از نمودار';
$ec_lang['lpn_ts_none']='هنوز چیزی برای نمودار نیست. المان‌هایی را روی نقشه انتخاب کنید و روی «افزودن انتخاب‌شده‌ها» کلیک کنید.';
// The run belongs to EPANET alone, so this is also what a page whose engine is unreachable lands
// on; the status bar says why in that case, and lpn_time_no_period covers the project that has set
// no run time at all.
$ec_lang['lpn_ts_no_frames']='هنوز نتیجه‌ای از شبیه‌سازی بازهٔ زمانی نیست. برای اجرای شبیه‌سازی، محاسبه را بزنید.';
$ec_lang['lpn_ts_summary']='المان‌ها: {n}، زمان‌های گزارش‌دهی: {steps}';
$ec_lang['lpn_ts_axis_time']='زمان سپری‌شده';
// EPANET's Frequency Plot (Task 600): one value over every junction or every pipe, at the time the
// map shows, against the percent of them less than it. "Percent less than" is EPANET's own axis
// title. {n} and {total} are counts, {time} an elapsed time; all substituted, never concatenated.
// The Junctions/Pipes choice reuses lpn_pane_tab_junctions and lpn_pane_tab_pipes.
$ec_lang['lpn_freq_menu']='فراوانی';
$ec_lang['lpn_freq_tip']='توزیع فراوانی یک ویژگی';
$ec_lang['lpn_freq_title']='توزیع مقادیر';
$ec_lang['lpn_freq_none']='هنوز نتیجه‌ای برای این مقدار نیست، پس چیزی برای نمودار کردن وجود ندارد.';
$ec_lang['lpn_freq_summary']='رسم‌شده: {n} از {total}';
$ec_lang['lpn_freq_summary_time']='رسم‌شده: {n} از {total}، در {time}';
$ec_lang['lpn_freq_axis_percent']='درصد کمتر از';
// EPANET's Contour Plot (Task 600), drawn as a layer under the map rather than in a window of its
// own, from the pipes outward. {n} and {p} are counts, {k} and {i} numbers, {u} a unit symbol, {m} a
// distance in metres; all substituted. lpn_contour_buffer_unit follows the Buffer number box.
// lpn_contour_consent_1..4 are the terrain question's four paragraphs, reworded for what the contour
// plot sends: tile numbers for the network's area, not each node's latitude and longitude.
$ec_lang['lpn_contour_menu']='کانتور';
$ec_lang['lpn_contour_tip']='نمایش یک نمودار کانتور روی نقشه: رنگ گره‌ها در امتداد و کنار لوله‌ها پخش می‌شود، همراه با خطوط کانتور دارای برچسب. جعبه‌ای باز می‌شود تا آن را تنظیم یا خاموش کنید.';
$ec_lang['lpn_contour_plot']='نمودار کانتور';
$ec_lang['lpn_contour_show']='نمایش نمودار';
$ec_lang['lpn_contour_fill']='پرشدگی';
$ec_lang['lpn_contour_fill_tip']='هموار رنگ‌ها را از یک رده به رده بعدی درهم می‌آمیزد. نواری هر رده از کلید رنگ را یکدست رنگ می‌کند.';
$ec_lang['lpn_contour_fill_smooth']='هموار';
$ec_lang['lpn_contour_fill_bands']='نواری';
$ec_lang['lpn_contour_opacity']='کدری پرشدگی';
$ec_lang['lpn_contour_lines']='خطوط کانتور';
$ec_lang['lpn_contour_interval']='فاصله';
$ec_lang['lpn_contour_buffer']='حاشیه (× میانهٔ طول لوله)';
$ec_lang['lpn_contour_buffer_unit']='× میانهٔ طول لوله';
$ec_lang['lpn_contour_buffer_tip']='برد رنگ از هر لوله، به‌صورت مضربی از میانهٔ طول لوله. در بخش بیرونی کم‌رنگ می‌شود.';
$ec_lang['lpn_contour_few']='گره‌ها برای کانتور بسیار کم‌اند.';
$ec_lang['lpn_contour_support']='نمودار کانتور: {n} گره، درون‌یابی‌شده در امتداد {p} لوله و تا {k} برابر میانهٔ طول لوله در کنار آن‌ها. بدون رنگ در عرض پمپ‌ها، شیرها یا اتصال‌های بسته.';
$ec_lang['lpn_contour_support_lines']='خطوط کانتور در هر {i} {u}.';
$ec_lang['lpn_contour_too_many']='با این فاصله خطوط کانتور بسیار زیادند؛ برای رسم آن‌ها فاصله را بیشتر کنید.';
$ec_lang['lpn_contour_dem']='زمین میان گره‌ها از Mapbox DEM';
$ec_lang['lpn_contour_dem_tip']='میان گره‌ها، فشار برابر می‌شود با هد درون‌یابی‌شده منهای ارتفاع زمین از Mapbox DEM، پس روی تپه‌ای که شبکه گرهی روی آن ندارد می‌تواند از کمترین فشار گره‌ها پایین‌تر برود. زمین را نقشهٔ تراز بدانید، نه نقشه‌برداری.';
$ec_lang['lpn_contour_support_dem']='میان گره‌ها، فشار برابر است با هد درون‌یابی‌شده منهای تراز زمین از Mapbox DEM، که تقریباً در هر {m} متر نمونه‌برداری شده است.';
$ec_lang['lpn_contour_dem_failed']='زمین را نتوانستیم از Mapbox DEM بخوانیم، پس فشار فقط میان گره‌ها درون‌یابی شده است.';
$ec_lang['lpn_contour_consent_1']='رسم فشار روی زمین، ناحیه‌ای را که شبکهٔ شما می‌پوشاند، به‌صورت شمارهٔ کاشی‌های نقشهٔ Mapbox، به api.mapbox.com می‌فرستد تا ارتفاع زمین آنجا خوانده شود.';
$ec_lang['lpn_contour_consent_2']='این پرسشی جدا از تصویرهای نقشه پشت پروژهٔ شماست. آن تصویرها فقط می‌گویند به کجا نگاه می‌کنید. این کاشی‌ها می‌گویند شبکهٔ شما کجاست. Mapbox این شماره‌های کاشی و نشانی IP شما را دریافت می‌کند. چیز دیگری نمی‌فرستیم: نه نامی، نه لوله‌ای، نه پروژه‌ای. هیچ سابقه‌ای از آن نگه نمی‌داریم، و جز پاسخ شما به این پرسش چیزی روی این دستگاه ذخیره نمی‌شود.';
$ec_lang['lpn_contour_consent_3']='آیا اجازه می‌دهید شمارهٔ کاشی‌های ناحیهٔ شبکهٔ شما را به Mapbox بفرستیم؟';
$ec_lang['lpn_contour_consent_4']='اگر نه بگویید، همهٔ بخش‌های دیگر این صفحه دقیقاً مثل اکنون کار می‌کنند و نمودار کانتور فقط میان گره‌ها رسم می‌شود. پاسخ بله را به یاد می‌سپاریم تا دوباره نپرسیم. پاسخ نه اصلاً ذخیره نمی‌شود.';
// EPANET's System Flow plot (Task 600). "System flow" is its Graph Selection name, "System flow
// balance" its window title, "Produced" and "Consumed" its series. The definition is its own code
// (Fgraph.pas GetSysFlow): junction and reservoir demands only, split by sign; tanks in neither.
// The axis reuses lpn_result_flow and lpn_ts_axis_time.
$ec_lang['lpn_sysflow_menu']='تراز دبی';
$ec_lang['lpn_sysflow_tip']='نمودار کل دبی تولیدشده و کل دبی مصرف‌شده را نسبت به زمان، در سراسر شبیه‌سازی بازهٔ زمانی رسم کنید. تانک‌ها در هیچ‌یک از دو کل نیستند، پس هرجا دو خط از هم جدا شوند، تانک‌ها در حال پر یا خالی شدن‌اند.';
$ec_lang['lpn_sysflow_title']='موازنهٔ دبی';
$ec_lang['lpn_sysflow_produced']='تولیدشده';
$ec_lang['lpn_sysflow_produced_tip']='کل دبی واردشده به شبکه از مخزن‌ها و از مصرف‌های منفی.';
$ec_lang['lpn_sysflow_consumed']='مصرف‌شده';
$ec_lang['lpn_sysflow_consumed_tip']='مجموع هر مصرف مثبت: آبی که در گره‌ها از شبکه برداشت می‌شود، و هر دبی که به یک مخزن وارد می‌شود.';
$ec_lang['lpn_view_units']='واحدها';
// Offered only when more than one file has unsaved changes, which is the only time it beats Save.
$ec_lang['lpn_file_saveall']='ذخیره همه';
// {n} is a whole number. Assigned at creation as a real, renameable name -- and it is the LOWEST
// number not currently in use, so closing Project 2 makes the next new project Project 2 again. A
// counter that only ever went up would reach "Project 47" in an afternoon and read as a fault.
$ec_lang['lpn_project_numbered']='پروژه{n}';
$ec_lang['lpn_project_copy_suffix']='(کپی)';
$ec_lang['lpn_project_rename']='تغییر نام';
// The File menu. "New" is the same act as the + tab, deliberately: one function, two doors.
$ec_lang['lpn_file_new']='پروژه جدید…';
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
$ec_lang['lpn_new_coordsys']='دستگاه مختصات';
$ec_lang['lpn_new_coordsys_tip']='دستگاه مختصات شبکهٔ خود را برگزینید. تنها راه تغییر این انتخاب، «فایل، تبدیل به‌عنوان…» به یک پروژهٔ تازه است، و آن تبدیل تقریبی است.';
// **DELETED 2026-09-25: lpn_new_coordsys_geo / lpn_new_coordsys_geo_tip.** Don't expose the word
// "projection" (dev/session-handoff.md RULINGS); once reworded, both were the identical string
// lpn_convas_epsg / lpn_convas_epsg_tip already carries, so the radio reuses those keys rather than
// keeping a second copy that could drift from Convert as's own wording of the same thing.
$ec_lang['lpn_new_coordsys_local']='محلی، شماتیک، یا سفارشی';
$ec_lang['lpn_new_coordsys_local_tip']='مرجع‌گذاری جغرافیایی ندارد. تصویر پس‌زمینهٔ خودتان را پیوست کنید یا هیچ‌کدام.';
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
$ec_lang['lpn_crs_view']='پالایش بر پایهٔ نمای نقشه';
$ec_lang['lpn_crs_view_tip']='فقط دستگاه‌های مختصاتی را عرضه کن که مکانی را که نقشه به آن می‌نگرد پوشش می‌دهند. برای خواندن کل فهرست علامت را بردارید.';
$ec_lang['lpn_crs_place']='جست‌وجوی نام مکان';
$ec_lang['lpn_crs_place_tip']='جست‌وجوها به سرویس نام مکان OpenStreetMap فرستاده می‌شوند، و بار نخست اجازه خواسته می‌شود. یک پروژهٔ جغرافیایی تازه نیز از مکانی که اینجا یافته شده آغاز می‌شود.';
$ec_lang['lpn_crs_search']='جست‌وجو';
$ec_lang['lpn_crs_name']='پالایش نام دستگاه مختصات';
$ec_lang['lpn_crs_name_tip']='متنی که فهرست را پالایش می‌کند: فقط دستگاه‌های مختصاتی نشان داده می‌شوند که نام یا کد EPSG آن‌ها آن را در بر دارد.';
$ec_lang['lpn_crs_list_tip']='دستگاه‌های مختصاتی که از پالایه‌های بالا می‌گذرند. یکی را برگزینید، سپس تأیید را بزنید.';
// Said rather than left blank: a filter that is on and filtering nothing looks broken.
$ec_lang['lpn_crs_noview']='هنوز مکانی جست‌وجو نشده، پس کل فهرست ارائه می‌شود. مکانی را در بالا جست‌وجو کنید یا نقشه را بزرگ‌نمایی کنید تا فهرست باریک‌تر شود.';
$ec_lang['lpn_crs_count']='{n} از {total} دستگاه مختصات فهرست شده.';
// The same count when the list is filtered by the whole network's extent (File, Convert as, Tom
// 2026-09-26: "should automatically filter EPSG CRSes for the displayed area or network extents"),
// so the reader knows why the list is short. The Filter by map view box above still shows them all.
$ec_lang['lpn_crs_count_network']='{n} از {total} دستگاه مختصات این شبکه را پوشش می‌دهند.';
// Shown beside a coordinate system in the chooser, and beside the chosen one in the New project box,
// when this page has no transform for it. Short on purpose: it sits at the end of a register name
// that can already run to 50 characters.
$ec_lang['lpn_crs_unplaceable_mark']='(بدون نقشه)';
// Shown beside WGS 84 (EPSG:4326) in the chooser only (Task 775), never on the status strip.
$ec_lang['lpn_crs_suggested_mark']='(پیشنهادی)';
// The same fact in a sentence: when such a project is created, and when Go to or place name search
// is used on one. File, Convert as says it in its own words (lpn_convas_no_transform).
$ec_lang['lpn_crs_unplaceable']='{crs} یکی از معدود دستگاه‌های مختصات فهرست‌شده بدون اطلاعات فرافکنی قابل‌استفاده است. این یعنی نقشهٔ جهان، جست‌وجوی نام مکان و ترازهای DEM کار نمی‌کنند. مختصات شما اثر نمی‌بیند.';
// What the status strip says when a project has no projection at all. The local grid is a plane the
// user declared the meaning of, and it sits nowhere on the Earth.
// **AND WHAT IT SAYS WHEN THE WORLD MAP IS ATTACHED BUT NAMES NO COORDINATE SYSTEM** (Tom,
// 2026-09-17). The custom georeference wizard defines a coordinate system of its own -- an anchor
// point, a scale and a turn -- and no register has a name or a number for it, so the strip says
// that it has one and that it is nobody's. Lower case: it is not a proper name.
$ec_lang['lpn_crs_unnamed']='بی‌نام';
$ec_lang['lpn_crs_none']='بدون مرجع‌گذاری جغرافیایی';
// **THE ONE PLACE THIS PAGE NAMES A lat/lon PROJECT'S COORDINATE SYSTEM** (R-218/2026-09-25: Tom
// asked for WGS 84 (EPSG:4326) as an ordinary catalogue entry, so this now reads that entry
// (`crsDisplayName()` in js/looped-network.js) instead of carrying its own wording -- the register's
// own name for 4326 already says what R-218 needed said, and a second string that could drift from
// the catalogue's is one this page no longer needs.
// Edited by TGH 2026-09-07
// Task 584: the page-wide rule stated where it is decided. A new project gets the hard-coded
// defaults; a preference is a template FILE rather than an invisible saved setting.
// Edited by TGH 2026-09-07
$ec_lang['lpn_new_units_tip']='واحدها و تنظیمات دیگر همراه هر پروژه ذخیره می‌شوند، پس این انتخاب فقط برای همین پروژه اعمال می‌شود و به‌صورت تنظیم مرورگر ذخیره نمی‌شود. برای استفادهٔ دوباره از ترجیحات، یک پروژهٔ خالی را به‌صورت الگو ذخیره کنید و هر پروژهٔ تازه را از آن آغاز کنید.';
// A worked example rather than an instruction, in the placeholder where an instruction would be
// read as the answer. Petaluma is the example js/lpn-search.js already uses.
$ec_lang['lpn_new_place_hint']='اصفهان، ایران';
// The button that does the thing. "Create", not "OK": a dialog's OK says nothing about what is
// about to happen, and this one makes a project.
$ec_lang['lpn_new_create']='ایجاد';
$ec_lang['lpn_file_open']='باز کردن…';
$ec_lang['lpn_file_save']='ذخیره';
$ec_lang['lpn_file_saveas']='ذخیره به‌نام…';
$ec_lang['lpn_file_revert']='بازگشت به نسخه ذخیره‌شده';
// Recent files (Task 258). "Files", not "projects": a project you closed was discarded, but the file
// it was saved to is still on the disk, and that is what this list reopens.
$ec_lang['lpn_file_recent']='فایل‌های اخیر';
// Edited by TGH 2026-09-07
$ec_lang['lpn_recent_denied']='اجازه باز کردن آن فایل داده نشد، پس باز نشد.';
$ec_lang['lpn_recent_gone']='{file} باز نشد. ممکن است جابه‌جا، تغییر نام یافته، یا حذف شده باشد، پس از فهرست اخیر برداشته شد.';
// The tab strip. These are titles on small controls, so each has to stand alone with no sentence
// around it.
$ec_lang['lpn_tab_new']='پروژه جدید';
$ec_lang['lpn_tab_all']='همه پروژه‌ها';
$ec_lang['lpn_tab_menu']='منوی پروژه';
$ec_lang['lpn_tab_duplicate']='تکثیر';
$ec_lang['lpn_tab_move_left']='جابه‌جایی به چپ';
$ec_lang['lpn_tab_move_right']='جابه‌جایی به راست';
$ec_lang['lpn_tab_unsaved']='در فایلی ذخیره نشده';
$ec_lang['lpn_import_bad_file']='آن فایل به‌عنوان پروژه ذخیره‌شده از این صفحه خوانده نشد.';
$ec_lang['lpn_import_no_room']='فضای کافی در حافظه مرورگر برای افزودن این پروژه نیست. پروژه‌ای را که دیگر نیاز ندارید حذف کنید و دوباره تلاش کنید.';
// ---- EPANET .inp import (ROADMAP Task 196) ----
// The import REPORTS every difference between the file and what this page can hold, so each
// lpn_inp_drop_* key is one whole sentence naming one thing that changed and why. They are joined
// to a list of asset IDs at render time and to nothing else -- no key here is a fragment of
// another sentence, and none may become one.
// {file} is a file name; {nodes}, {links} and {units} are numbers and a unit name. Word order is
// the translator's to choose.
$ec_lang['lpn_dialog_ok']='تأیید';
// **TASK 718** (Tom, 2026-09-25: *"We have three import items. It's probably time for an Import
// sub-menu."*). The three rows -- surveyed points, an EPANET file, and libraries -- now open as a
// fly-out off one row, the same submenu idiom Help > Toolbar already uses. Each row keeps its
// own existing key and tip; only this one row is new.
$ec_lang['lpn_file_import_menu']='وارد کردن…';
$ec_lang['lpn_file_import_inp']='فایل EPANET…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_import_inp_tip']='یک پروژهٔ تازه را از یک فایل EPANET بسازید، یا وقتی پروژه‌ای باز است، آن را از فایل به‌روز کنید. فایل یا قالب صادرشدهٔ .inp است (ترجیحی) یا قالب بومی .net (آخرین راه‌چاره). برای باز کردن یک مدل EPANET-MSX نیز، فایل .msx آن را هم‌زمان انتخاب کنید.';
// The other direction (Task 281). A DOWNLOAD, so the word is Export rather than Save: this page
// keeps no handle on an `.inp` and never writes back to one.
// File > Export is a submenu (Tom, 2026-10-06), so its rows drop the verb the heading carries. The
// two keys above are what the rows were called before it.
$ec_lang['lpn_file_export_menu']='برون‌بری…';
$ec_lang['lpn_file_export_item_inp']='فایل EPANET…';
$ec_lang['lpn_file_export_item_geojson']='فایل GeoJSON…';
$ec_lang['lpn_file_export_item_ods']='فایل ODS…';
$ec_lang['lpn_file_export_item_xlsx']='فایل XLSX…';
$ec_lang['lpn_file_export_item_csv']='فایل CSV…';
$ec_lang['lpn_file_export_tables_tip']='جدول‌ها را همان‌گونه که پنل جدول‌ها نشان می‌دهد بارگیری می‌کند، در یک کتاب کار با یک برگه برای هر جدول (و برای هر سناریویی که برگزینید)، به‌علاوه یک برگه برای هر کتابخانه‌ای که مورد دارد: الگوها، منحنی‌ها، انواع لوله، اتصالات، کنترل‌ها و قاعده‌ها. نتیجه‌ها فقط برای سناریویی که آخرین بار محاسبه شده گنجانده می‌شوند.';
$ec_lang['lpn_file_export_csv_tip']='یک جدول را همان‌گونه که پنل جدول‌ها نشان می‌دهد بارگیری می‌کند. یک جدول به‌صورت یک فایل CSV بدون کتابخانه می‌آید. چند جدول یا سناریو به‌صورت یک فایل zip از فایل‌های CSV می‌آیند، با یک فایل برای هر کتابخانه‌ای که مورد دارد. نتیجه‌ها فقط برای سناریویی که آخرین بار محاسبه شده گنجانده می‌شوند.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_export_inp_tip']='این شبکه را به‌صورت یک فایل inp. از EPANET دانلود کنید (در صورت لزوم در یک فایل zip همراه با تصویرش). هر چیزی که قالب inp. نمی‌تواند در خود جای دهد، پس از آن برای شما فهرست می‌شود.';
$ec_lang['lpn_status_inp_exported']='{file} برون‌بری شد.';
$ec_lang['lpn_status_inp_exported_picture']='{zip} برون‌بری شد؛ شامل فایل EPANET {file}، تصویر پس‌زمینهٔ آن {picture}، و فایل جهانی {world}. هر سه را در یک پوشه استخراج کنید، سپس inp. را در همان‌جا در EPANET باز کنید؛ تصویر همراه آن می‌آید.';
$ec_lang['lpn_status_inp_exported_no_picture']='{file} برون‌بری شد. تصویر پس‌زمینه ذخیره نشد، پس inp. هیچ تصویری نام نمی‌برد؛ در EPANET آن را با View > Backdrop > Load اضافه کنید.';
// {n} is a whole number. Said plainly rather than hidden: a file that quietly loses a pump curve is
// the failure this whole feature exists to prevent.
$ec_lang['lpn_inp_export_flat_customers_inactive']='{n} مورد از این مشترک‌ها به گرهٔ متصل‌اند که در این سناریو غیرفعال است، پس مصرفشان در فایل نیست.';
$ec_lang['lpn_inp_export_flat_inactive_controls']='این کنترل‌ها و قاعده‌ها به المانی ارجاع می‌دهند که در این سناریو غیرفعال است، پس در فایل نیستند: {ids}';
$ec_lang['lpn_inp_export_differences']='{n} چیز که قالب inp. نمی‌تواند در خود جای دهد.';
$ec_lang['lpn_inp_export_difference_one']='یک مورد که قالب inp. نمی‌تواند در خود جای دهد.';
$ec_lang['lpn_inp_export_refused']='این پروژه نمی‌تواند به‌صورت یک فایل EPANET نوشته شود: {detail}';
// Task 772: File > Export DXF file. The model's data for AutoCAD and other CAD programs.
$ec_lang['lpn_file_export_item_dxf']='فایل DXF…';
$ec_lang['lpn_file_export_dxf_tip']='این شبکه را برای AutoCAD و دیگر نرم‌افزارهای CAD بارگیری می‌کند. گره‌ها به‌صورت بلوک‌های نماد نوشته می‌شوند؛ لوله‌ها، پمپ‌ها و شیرها به‌صورت چندخط نوشته می‌شوند؛ و هر المان شناسه و مقدارهای ویژگی‌اش را، در واحدهای پروژه، به‌صورت ویژگی‌های بلوک دارد.';
$ec_lang['lpn_dxf_export_no_utm']='فایل DXF نوشته نشد: این شبکه بیرون از عرض‌های جغرافیایی تحت پوشش UTM (80° جنوبی تا 84° شمالی) قرار دارد، و یک ترسیم به شبکهٔ تخت برای رسم شدن نیاز دارد.';
$ec_lang['lpn_dxf_export_refused']='فایل DXF نوشته نشد: تبدیل مختصات مورد نیاز آن بارگیری نشد. اتصال را بررسی کنید و دوباره امتحان کنید.';
$ec_lang['lpn_dxf_export_failed']='فایل DXF نوشته نشد: خطایی در این صفحه آن را متوقف کرد ({error}).';
// The read-me written into the file as a block of attributes, on a layer that does not plot; the
// file writes it in capital letters. Each says what
// the coordinates are and claims no coordinate system the file does not have. {unit} is a length
// unit as written in English (ft, m), not translated; {crs} is a coordinate system name with its EPSG code.
$ec_lang['lpn_dxf_note_grid']='مختصات: X و Y این پروژه، به {unit}. هیچ سامانهٔ مختصاتی مشخص نشده است.';
$ec_lang['lpn_dxf_note_crs']='مختصات: {crs}، دقیقاً همان‌گونه که این پروژه بیان می‌کند.';
$ec_lang['lpn_dxf_note_geo']='مختصات: {crs}، به متر، نه عرض و طول جغرافیایی. عرض‌ها و طول‌های جغرافیایی پروژه به آن شبکه تبدیل شدند.';
$ec_lang['lpn_dxf_exported_geo']='{file} برون‌بری شد. مختصات آن {crs} و به متر است، نه عرض و طول جغرافیایی.';
// {prefix} is the layer-name prefix, C-WATR-MODL-; {example} is a whole layer name such as
// C-WATR-MODL-NODE-BASE.
$ec_lang['lpn_dxf_note_blocks']='لایه‌ها {prefix}، کد المان، یک خط تیره و گزینهٔ جایگزین نام دارند، مانند {example}. هر المان بلوکی است که با مقیاس 1 درج شده و ویژگی‌هایی با ارتفاع 1 واحد دارد؛ برای تعیین ارتفاع متن، بلوک‌ها را مقیاس‌دهی کنید. هر ویژگی نمایان است؛ ویژگی‌های یک المان در یک ستون کنار نماد آن روی هم چیده شده‌اند.';
// {n} is a whole number; {max} is 2049. Each shortened value ends in three periods (...).
$ec_lang['lpn_dxf_note_shortened']='مقدارهای بلندتر از حد مجاز فایل DXF ({max} نویسه): {n}. هر کدام کوتاه شد و به سه نقطه پایان می‌یابد.';
// {n} is a whole number; {tag} is an attribute tag in capitals, BASE_DEMAND in English.
$ec_lang['lpn_dxf_note_categories']='گره‌هایی با بیش از یک دستهٔ مصرف: {n}. ویژگی {tag} آن‌ها مجموع مصرف‌های پایهٔ همهٔ دسته‌ها را نگه می‌دارد.';
// GeoJSON export (Task 728). The command is worded like Export EPANET file. Positions in a GeoJSON
// file are always longitude and latitude (RFC 7946), so a project with no place on the Earth is
// refused and told how to get one, never written with an invented coordinate system.
$ec_lang['lpn_file_export_geojson_tip']='این شبکه را به‌صورت یک فایل GeoJSON برای QGIS، ArcGIS Pro و دیگر برنامه‌های GIS دانلود کنید. گره‌ها، تانک‌ها و مخزن‌ها نقطه‌اند، و لوله‌ها، پمپ‌ها و شیرها خطوطی هستند که از رأس‌هایشان می‌گذرند. موقعیت‌ها به‌صورت عرض و طول جغرافیایی‌اند. نتیجه‌ها فقط وقتی شبکه حل شده باشد گنجانده می‌شوند.';
// Workspace export and import (Tom, 2026-10-07). {file}, {n}, {r}, {u} and {version} are filled in by the page.
$ec_lang['lpn_file_export_item_workspace']='فضای کار…';
$ec_lang['lpn_file_export_workspace_tip']='فایل کوچکی را بارگیری می‌کند که چیدمان این صفحه را در خود دارد: جای پنل‌ها، ستون‌های جدول و جعبه‌ها، اندازهٔ آن‌ها، و اینکه کدام باز، لنگرشده یا پنهان‌اند، به‌علاوهٔ گزینه‌های نمایش این صفحه، مانند اینکه کدام حباب‌های راهنما و کارت شناور نشان داده شوند. پروژه‌ها، تنظیمات پروژه و کوکی‌های شما (زبان، رضایت، واحدها) در آن نیستند. آن را روی صفحه یا مرورگر دیگر با فایل، وارد کردن، فضای کار بارگذاری کنید.';
$ec_lang['lpn_file_import_workspace']='فضای کار…';
$ec_lang['lpn_file_import_workspace_tip']='فایل فضای کاری را که با فایل، برون‌بری، فضای کار ذخیره شده اعمال می‌کند: چیدمان پنل‌ها، ستون‌های جدول و جعبه‌ها، و گزینه‌های نمایش این صفحه، مانند اینکه کدام حباب‌های راهنما و کارت شناور نشان داده شوند. پروژه‌ها و کوکی‌های شما دست‌نخورده می‌مانند.';
$ec_lang['lpn_workspace_exported']='فضای کار در {file} ذخیره شد: {n} تنظیم.';
$ec_lang['lpn_workspace_imported']='فضای کار از {file} اعمال شد. تنظیم‌های اعمال‌شده: {n}. بازگردانده‌شده به پیش‌فرض: {r}.';
$ec_lang['lpn_workspace_ignored']='مدخل‌های نادیده‌گرفته‌شده چون شناسایی نشدند: {u}.';
$ec_lang['lpn_workspace_refused_unreadable']='این فایل را نمی‌شد به‌عنوان فضای کار خواند، پس چیزی تغییر نکرد.';
$ec_lang['lpn_workspace_refused_format']='این فایل، فایل فضای کاری ذخیره‌شده با این صفحه نیست، پس چیزی تغییر نکرد.';
$ec_lang['lpn_workspace_refused_newer']='این فایل فضای کار با نسخهٔ جدیدتری از این صفحه ذخیره شده است (قالب {version})، پس چیزی تغییر نکرد.';
$ec_lang['lpn_workspace_confirm']='چیدمان فضای کار این مرورگر با چیدمان درون فایل جایگزین شود؟';
$ec_lang['lpn_workspace_refused_storage']='فضای ذخیره‌سازی مرورگر پر یا در دسترس نیست، پس فضای کار اعمال نشد.';
$ec_lang['lpn_geojson_refused_local']='فایل GeoJSON فقط عرض و طول جغرافیایی را در خود دارد، و این پروژه روی یک شبکهٔ محلی ترسیم شده که جایی روی زمین ندارد. نخست آن را با نقشه، نقشهٔ جهان، اتصال، جای‌گذاری جغرافیایی کنید، سپس دوباره برون‌بری کنید.';
$ec_lang['lpn_geojson_refused_range']='این موقعیت‌ها عرض و طول جغرافیایی معتبر نیستند: {detail}';
$ec_lang['lpn_geojson_refused_crs']='دستگاه مختصات این پروژه ({detail}) برای این صفحه شناخته‌شده نیست، پس موقعیت‌های آن را نمی‌توان به عرض و طول جغرافیایی تبدیل کرد. با «تبدیل به‌عنوان…» پروژه را در دستگاهی که این صفحه می‌شناسد کپی کنید، سپس دوباره برون‌بری کنید.';
$ec_lang['lpn_geojson_refused_empty']='هنوز چیزی برای برون‌بری وجود ندارد. نخست یک شبکه ترسیم کنید یا باز کنید.';
$ec_lang['lpn_geojson_results_in']='نتیجه‌های روی صفحه گنجانده شده‌اند.';
$ec_lang['lpn_geojson_results_out']='هیچ نتیجه‌ای گنجانده نشده است، زیرا شبکه حل نشده است.';
$ec_lang['lpn_inp_bad_file']='آن فایل به‌عنوان فایل شبکه EPANET خوانده نشد.';
// EPANET has two file formats. This one is about the BINARY .net that its Windows program saves;
// the way out named here always works, so keep the instruction in the message rather than leaving
// the reader to guess.
$ec_lang['lpn_net_bad_file']='این شبیه یک فایل net. از EPANET است، اما این صفحه نتوانست آن را بخواند. آن را در EPANET باز کنید و از دستور فایل، صادرات، شبکه در آنجا برای ذخیره به‌صورت فایل inp. استفاده کنید، سپس همان را وارد کنید.';
$ec_lang['lpn_inp_report_heading']='{file} وارد شد';
$ec_lang['lpn_inp_report_counts']='{nodes} گره، مخزن و تانک، {links} لوله، پمپ و شیر، در واحدهای {units}.';
$ec_lang['lpn_inp_report_clean']='همه‌چیز از فایل منتقل شد. چیزی جا نماند.';
$ec_lang['lpn_inp_report_label_anchor']='متن‌ها همان‌گونه که EPANET قرار می‌دهد، از گوشهٔ بالا-چپ آن‌ها، جای‌گذاری می‌شوند.';
// **R-219; Tom, 2026-09-24, answering R-190**: dropping the "These are already lat/lon" button in
// favor of typing 1 for Step 2's Ground distance field means both Import and Convert as have to say
// that door still exists. Shown for any file that lands as a plain XY drawing -- Feet, Meters, None
// or no [BACKDROP] line at all, never only "None" -- because none of those states a real coordinate
// system either. See showInpReport() in js/looped-network.js.
$ec_lang['lpn_inp_report_no_crs']='فایل‌های EPANET دستگاه مختصاتی ندارند، پس این فایل در آغاز جای‌گذاری جغرافیایی نخواهد شد. برای گذاشتن آن روی نقشهٔ جهان، از نقشه، نقشهٔ جهان… استفاده کنید. برای تبدیل مختصات آن، از فایل، تبدیل به‌عنوان… استفاده کنید.';
$ec_lang['lpn_inp_backdrop_attach']='اتصال {file}…';
$ec_lang['lpn_inp_backdrop_attach_tip']='یک صفحهٔ وب نمی‌تواند فایل وابسته را به‌طور خودکار باز کند. فایل تصویر زمینه را برگزینید تا همان‌طور که مشخص شده قرار گیرد.';
$ec_lang['lpn_inp_backdrop_attached']='{file} متصل شد و در جایی که فایل می‌گوید به آن تعلق دارد قرار گرفت.';
$ec_lang['lpn_inp_backdrop_attached_other']='{picked} متصل شد و در جایی که فایل می‌گوید به آن تعلق دارد قرار گرفت. فایل {file} را نام می‌برد، که نامی متفاوت است.';
$ec_lang['lpn_inp_report_lead']='این صفحه از همهٔ قابلیت‌های EPANET استفاده نمی‌کند، اما هیچ داده‌ای در فایل دور ریخته نمی‌شود. فهرست زیر داده‌های فایل را نشان می‌دهد که نگه داشته شده‌اند اما به کار نمی‌روند، و هر تغییری که هنگام وارد کردن اعمال شد:';
$ec_lang['lpn_inp_drop_headloss']='این فایل از فرمول هیزن-ویلیامز استفاده نمی‌کند. این صفحه هیزن-ویلیامز را محاسبه می‌کند، پس عددهای زبری لوله دقیقاً همان‌گونه که نوشته شده بودند نگه داشته شدند، اما نتیجه‌های اینجا با نتیجه‌های EPANET یکسان نخواهند بود.';
$ec_lang['lpn_inp_drop_tank_curve']='این تانک‌ها دیوارهٔ راست ندارند: فایل شکل آن‌ها را به‌صورت یک منحنی حجم می‌دهد. منحنی در جعبهٔ کتابخانه‌ها نگه داشته می‌شود، تانک همچنان به آن ارجاع می‌دهد، و یک شبیه‌سازی بازهٔ زمانی از آن برای محاسبهٔ تراز هنگام پر و خالی شدن تانک استفاده می‌کند. تحلیل تک‌دوره‌ای بی‌تأثیر است، زیرا سطح آب در ترازی است که فایل بیان کرده. قطر موجود در فایل کنار منحنی نگه داشته می‌شود و برای رسم و حل تانکی که منحنی ندارد به کار می‌رود.';
// Three outcomes a valve in a file can meet, one string each (Task 248 phase 2). Only the last is
// a loss; the first two are reported because the reader deserves to know what became of a valve
// their file states, not because anything was thrown away.
$ec_lang['lpn_inp_drop_tcv']='این شیرهای کنترل‌کنندهٔ تلفات (TCV) به‌صورت شیر TCV و با افتی که فایل بیان کرده وارد شدند.';
$ec_lang['lpn_inp_drop_valve_active']='این شیرها فشار یا دبی را کنترل می‌کنند، و وضعیتشان با شرایط هیدرولیکی تغییر می‌کند. بدون از دست رفتن داده وارد شدند، و این صفحه آن‌ها را حل می‌کند.';
$ec_lang['lpn_inp_drop_valve']='این شیرها با یک منحنی یا یک افت فشار ثابت توصیف شده‌اند، که این صفحه هنگام وارد کردن نتوانست آن را نگه دارد. به‌صورت لولهٔ باز وارد شدند، پس شبکه همچنان به هم پیوسته می‌ماند، اما فشار و دبی در آن مکان‌ها کنترل نمی‌شوند.';
$ec_lang['lpn_inp_drop_cv']='در EPANET این لوله‌ها جریان را فقط در یک جهت اجازه می‌دهند (شیر یک‌طرفه). به‌صورت لولهٔ عادی وارد شدند، پس اکنون جریان ممکن است در هر دو جهت عبور کند.';
$ec_lang['lpn_inp_drop_demands']='این گره‌ها بیش از یک مصرف داشتند. مصرف‌ها با هم جمع شدند تا یک مصرف واحد که این صفحه نگه می‌دارد به دست آید.';
$ec_lang['lpn_inp_drop_patterns']='این صفحه الگوهای مصرف را نخواند، زیرا ماژول شبیه‌سازی بازهٔ زمانی بارگذاری نشد. هر مصرف مقداری است که در فایل بیان شده است.';
$ec_lang['lpn_inp_drop_demand_pattern']='این گره‌ها مصرفی دارند که در طول اجرا تغییر می‌کند. الگوهای آن‌ها به‌طور کامل وارد شدند، و مصرف نشان‌داده‌شده مقدار در زمان ساعت است.';
$ec_lang['lpn_inp_drop_emitters']='این گره‌ها ضریب آب‌پاش یا نشتی دارند. نگه داشته شده و در حل محاسبه می‌شود، اما هنوز جایی در این صفحه برای دیدن یا تغییر آن نیست.';
$ec_lang['lpn_inp_drop_curve_long']='این منحنی پمپ بیش از سه نقطه داشت. پایین‌ترین، میانی و بالاترین نقطه‌اش نگه داشته شد، زیرا این صفحه یک منحنی را حداکثر با سه نقطه برازش می‌دهد.';
$ec_lang['lpn_inp_drop_curve_missing']='این پمپ به منحنی‌ای ارجاع می‌دهد که در فایل نیست. پمپ بدون منحنی وارد شد، پس هدی اضافه نمی‌کند.';
$ec_lang['lpn_inp_drop_head_pattern']='این مخزن‌ها هدی دارند که در طول اجرا تغییر می‌کند. الگوهای آن‌ها به‌طور کامل وارد شدند، و تراز آب نشان‌داده‌شده مقدار در زمان ساعت است.';
$ec_lang['lpn_inp_drop_pump_speed']='این پمپ‌ها با سرعتی غیر از سرعتی که منحنی‌شان در آن اندازه‌گیری شده کار می‌کنند، یا سرعتشان در طول اجرا تغییر می‌کند. سرعت و الگوی آن به‌طور کامل وارد شدند، و هد نشان‌داده‌شده مقدار در زمان ساعت است.';
$ec_lang['lpn_inp_drop_setting']='این لوله‌ها، پمپ‌ها و شیرها تنظیمی دارند که این صفحه نمی‌تواند نگه دارد. به‌صورت باز وارد شدند.';
$ec_lang['lpn_inp_drop_rules']='این فایل کنترل‌های قاعده‌محور دارد. این صفحه آن‌ها را می‌خواند و اعمال می‌کند. هنگام اجرای مدل، قاعده‌ها اعمال می‌شوند، با هر تراز، فشار و دبی در آن‌ها که به واحدهایی که این پروژه نشان می‌دهد تبدیل شده است. برای دیدن یا ویرایش یک قاعده، قواعد را در کتابخانه‌ها باز کنید. قاعده‌ها دقیقاً همان‌گونه که در فایل بیان شده‌اند نگه داشته می‌شوند و اگر یک فایل EPANET ذخیره کنید دوباره نوشته می‌شوند.';
$ec_lang['lpn_inp_drop_eps']='این فایل یک شبیه‌سازی بازهٔ زمانی را توصیف می‌کند. ماژول شبیه‌سازی بازهٔ زمانی این صفحه بارگذاری نشد، پس فقط شرایط آغازین وارد شدند.';
$ec_lang['lpn_inp_drop_quality']='این فایل کیفیت آب را توصیف می‌کند: غلظت‌های آغازین و نرخ‌های واکنش در لوله‌ها و تانک‌ها. این صفحه آن مقدارها را می‌خواند و به کار می‌برد. در تنظیمات، محاسبه، کیفیت آب یک مادهٔ شیمیایی برگزینید، سپس مدل را اجرا کنید تا غلظت‌ها در سراسر شبکه در طول اجرا محاسبه شوند. سطرها نگه داشته می‌شوند و اگر یک فایل EPANET ذخیره کنید دوباره نوشته می‌شوند.';
$ec_lang['lpn_inp_drop_sources_mixing']='این فایل بیان می‌کند یک مادهٔ شیمیایی کجای شبکه تزریق می‌شود و آب در هر تانک چگونه مخلوط می‌شود. هر منبع روی گرهای که اعمال می‌شود نشان داده می‌شود، و هر تانک مدل اختلاط خود را نشان می‌دهد. هر دو هنگامی به کار می‌روند که شبکه در یک کل مدت اجرا اجرا شود.';
$ec_lang['lpn_inp_drop_energy']='این فایل EPANET داده‌های مدل‌سازی هزینهٔ پمپاژ را دارد. این صفحه آن‌ها را می‌خواند و به کار می‌برد. مدل را با موتور EPANET اجرا کنید، سپس آب، گزارش‌ها، انرژی پمپ را باز کنید تا ببینید هر پمپ چقدر کار کرده، چه توانی کشیده، چقدر انرژی مصرف کرده و چه هزینه‌ای داشته است. این خطوط نگه داشته می‌شوند، و اگر یک فایل EPANET ذخیره کنید دوباره نوشته می‌شوند.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_tags']='این فایل به برخی گره‌ها، لوله‌ها یا المان‌های دیگر تگ اختصاص می‌دهد. هر تگ وارد شد و در ویژگی‌های المانش نمایان است، جایی که می‌توان آن را دید یا ویرایش کرد.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_report']='این فایل تنظیمات قالب گزارش EPANET را در بر دارد. گزارش اجرا در گزارش‌ها، اجرای EPANET در دسترس است، اما از قالب استاندارد EPANET استفاده می‌کند، نه قالبی که این تنظیمات مشخص می‌کنند. سطرها نگه داشته می‌شوند و اگر یک فایل EPANET ذخیره کنید دوباره نوشته می‌شوند.';
$ec_lang['lpn_inp_drop_sections']='این فایل بخشی دارد که این صفحه اصلاً آن را نمی‌خواند. چیزی در اینجا از آن استفاده نمی‌کند. کامل نگه داشته می‌شود، و اگر یک فایل EPANET ذخیره کنید دوباره نوشته می‌شود.';
$ec_lang['lpn_inp_drop_comments']='این خطوط توضیحی در الگوهای این فایل وارد نشدند، زیرا این صفحه جایی برای نگه داشتن آن‌ها ندارد (برای نمونه، میان ردیف‌های یک الگو). همهٔ الگوها به‌طور کامل وارد شدند.';
$ec_lang['lpn_inp_drop_file_options']='این فایل به یک فایل کمکی ارجاع می‌دهد: Map، که مختصات را در خود دارد، یا Hydraulics، که هیدرولیک محاسبه‌شدهٔ پیشین را در خود دارد. این صفحه هیچ‌کدام را نمی‌تواند باز کند، پس سطرها همان‌گونه که هستند نگه داشته می‌شوند و اگر یک فایل EPANET ذخیره کنید دوباره نوشته می‌شوند.';
$ec_lang['lpn_inp_drop_other_options']='این فایل گزینه‌هایی را بیان می‌کند که این صفحه نمی‌خواند. چیزی در اینجا از آن‌ها استفاده نمی‌کند. نگه داشته می‌شوند و اگر یک فایل EPANET ذخیره کنید دوباره نوشته می‌شوند.';
$ec_lang['lpn_inp_drop_net_options']='این فایل .net از EPANET تنظیماتی را بیان می‌کند که این صفحه کنترلی برای آن‌ها ندارد، پس مقادیرشان این‌جا فهرست شده‌اند نه این‌که منتقل شوند. بقیهٔ چیزها منتقل شدند. اگر به آن‌ها نیاز دارید، فایل را در EPANET باز کنید و از فایل، صادرات، شبکه برای ذخیرهٔ آن به‌صورت فایل .inp استفاده کنید، سپس آن را وارد کنید.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_net_emergency']='این یک فایل .net از EPANET بود، قالب بومی پروژهٔ EPANET. این قالب مشخصات منتشرشده‌ای ندارد؛ این صفحه آن را با قالبی که از فایل‌های نمونه استنباط شده می‌خواند، پس فقط وقتی از آن استفاده کنید که فایل inp. در دسترس نیست. فایل inp. قالب مستندی است که برنامه‌های دیگر می‌خوانند: در EPANET برای نوشتن یکی از File، Export، Network استفاده کنید، و هرگاه ممکن بود به‌جای آن همان فایل را وارد کنید.';
$ec_lang['lpn_inp_drop_backdrop']='این فایل نام یک تصویر پس‌زمینه را می‌برد اما خود تصویر را ندارد. آن را خودتان با فایل، تصویر پس‌زمینه، افزودن تصویر اضافه کنید.';
$ec_lang['lpn_inp_drop_dangling']='این لوله‌ها گرهی را نام می‌برند که در فایل نیست، پس حذف شدند.';
$ec_lang['lpn_inp_drop_units']='واحد دبی نام‌برده‌شده در این فایل، واحدی نیست که این صفحه بشناسد، پس هر عدد به‌صورت گالن بر دقیقه خوانده شد. پیش از استفاده از پاسخ‌ها، هر عدد را بررسی کنید.';
$ec_lang['lpn_inp_drop_anchor_missing']='این متن به گره، مخزن یا تانکی متصل بود که در فایل نیست. به‌صورت متن آزاد در مکانی که فایل بیان کرده وارد شد و به هیچ المانی متصل نیست.';
$ec_lang['lpn_import_notes_heading']='این پروژه از یک فایل EPANET خوانده شد. بخشی از آنچه آن فایل در خود دارد نگه داشته می‌شود اما در این صفحه استفاده نمی‌شود.';
// {name} is a project name; word order is the translator's to choose. Says where the user landed,
// the same way lpn_status_deleted_opened does -- an opened file becomes a NEW project here, and
// that is the part a user cannot see for themselves.
$ec_lang['lpn_status_imported']='{name} از یک فایل باز شد، و به‌صورت پروژه جدید به این مرورگر افزوده شد.';
// Live file link (Task 195 Phase 2). Only reachable where the browser has the File System Access
// API -- Chromium today, not Firefox or Safari -- so a translator will not find these on every
// browser they test in. That is expected, not a bug.
// {file} is a file name and {name} a project name; word order is the translator's to choose.
$ec_lang['lpn_file_type_desc']='فایل پروژه';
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
$ec_lang['lpn_file_upload_explain']='این مرورگر نمی‌تواند به یک فایل متصل شود، پس باز کردن فایل در اینجا در واقع یک بارگذاری است: پروژه در این مرورگر کپی می‌شود، و تنها راه ذخیره کار شما در همان فایل، بازنویسی آن با فایل، ذخیره به‌نام است.';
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
$ec_lang['lpn_file_saveas_tip_download']='با تنظیمات بارگیری مرورگر ذخیره می‌کند. این مرورگر نمی‌تواند به فایلی متصل شود، پس ذخیره غیرفعال است و فقط ذخیره به‌نام در دسترس است. اگر تنظیم مرورگر «برای هر فایل بپرس کجا ذخیره شود» روشن باشد، می‌توان فایل اصلی را برگزید و بازنویسی کرد.';
$ec_lang['lpn_status_uploaded']='فایل پروژه بارگذاری شد. هیچ اتصالی به آن نگه داشته نمی‌شود، پس تنها راه ذخیره دوباره در آن استفاده از فایل، ذخیره به‌نام است.';
$ec_lang['lpn_status_downloaded']='{file} بارگیری شد. این مرورگر نمی‌تواند به فایل متصل شود، پس این پروژه همچنان به‌عنوان «در فایلی ذخیره نشده» علامت‌گذاری می‌ماند.';
$ec_lang['lpn_status_file_opened']='{file} باز شد.';
$ec_lang['lpn_status_already_open']='آن فایل هم‌اکنون در اینجا با نام {name} باز است، پس به آن سوییچ شد، به‌جای باز کردن یک نسخه دوم.';
$ec_lang['lpn_status_already_open_dirty']='آن فایل هم‌اکنون در اینجا با نام {name} باز است، با تغییراتی که هنوز در آن ذخیره نکرده‌اید. به آن سوییچ شد، به‌جای باز کردن یک نسخه دوم. اگر نسخه روی دیسک را می‌خواهید، از فایل، بازگشت به نسخه ذخیره‌شده استفاده کنید.';
$ec_lang['lpn_status_saved']='{file} ذخیره شد.';
$ec_lang['lpn_status_reverted']='{file} دوباره از دیسک بارگذاری شد.';
// Nothing is written to a file except when the user asks (Task 211). Autosave to the file is gone on
// purpose: a program that writes your file behind your back takes away your right to walk away from
// a session. So these three carry the whole close/discard/revert conversation.
// {name} is a project name and {file} a file name; word order is the translator\'s to choose.
$ec_lang['lpn_close_save_confirm']='پیش از بستن {name}، تغییراتتان در آن ذخیره شود؟';
// A browser project is in no file at all, so closing it really is the end of it. Said plainly rather
// than softened -- this is the one destructive act left on the page.
$ec_lang['lpn_close_browser_confirm']='{name} فقط در این مرورگر ذخیره شده است. اگر آن را بدون ذخیره در یک فایل ببندید، برای همیشه از دست می‌رود.';
$ec_lang['lpn_close_discard']='بستن بدون ذخیره';
$ec_lang['lpn_cancel']='لغو';
$ec_lang['lpn_revert_confirm']='تغییرهایی که داده‌اید دور ریخته شوند و {file} دوباره از دیسک بارگذاری شود؟';
// A file project whose page has been reloaded. Browsers do not stay connected to a file across a
// page load, so the link is gone even though we still know the name. Says what to do, not just what
// happened.
$ec_lang['lpn_file_needs_reopen']='این پروژه از {file} آمده، اما اتصال به آن فایل قطع شده است. برای اتصال دوباره، فایل را دوباره انتخاب کنید.';
// Says what is still safe before it says what failed: the reassurance is the part a worried user
// needs, and it is true -- the browser copy is written on every edit regardless.
$ec_lang['lpn_file_write_failed']='نوشتن در فایل ممکن نشد. ممکن است جابه‌جا یا تغییر نام یافته باشد، یا اجازه پس گرفته شده باشد. کار شما هنوز در این مرورگر ذخیره است.';
$ec_lang['lpn_file_changed_elsewhere']='شخص دیگری از زمانی که این فایل را باز کردید در آن ذخیره کرده، پس ذخیره کردن اکنون کار او را از بین می‌برد. برای نگه داشتن تغییراتتان در فایل جداگانه از فایل، ذخیره به‌نام استفاده کنید، یا برای دور ریختن تغییرات خودتان و بارگذاری کار او از فایل، بازگشت به نسخه ذخیره‌شده استفاده کنید.';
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
$ec_lang['lpn_lock_somebody']='شخص دیگری';
// Opening a file somebody else has open is a CHOICE, not a surprise (Task 211). One question at the
// moment of opening, with both real answers on it -- the way every drawing and document program has
// always done it.
$ec_lang['lpn_lock_open_heading']='{name} این فایل را باز دارد.';
$ec_lang['lpn_lock_open_readonly']='باز کردن فقط‌خواندنی';
// "Create a copy", not "my own copy" (Tom, 2026-08-04): two projects cannot share one name, and
// "my own copy" quietly promises a personal one of everything -- the proliferation this page keeps
// trying not to encourage. "Create a copy" says what happens and claims nothing.
$ec_lang['lpn_lock_break']='شکستن قفل او';
// **TASK 667(b): NOBODY IS ASKED FOR A NAME UNTIL A COLLEAGUE ACTUALLY WANTS THE FILE** (Tom,
// 2026-09-17). The page used to ask the FIRST user for initials the first time they saved, for a
// name nobody would ever read unless a colleague happened to collide with them -- and on a site
// with no login and no account, that reads as a registration. So the lock is taken anonymously and
// the four sentences below are what a second user gets instead: the ages, then the answers.
// **He conceded the trade rather than denying it** -- *"Of course saving initials with the lock is
// better. But asking user A for their initials the first time they save a file is a bit startling,
// not to mention easily confused with a login or account registration."* Asking up front is the
// REJECTED ALTERNATIVE, not an improvement waiting to be proposed.
$ec_lang['lpn_lock_open_inuse']='به نظر می‌رسد این فایل در حال استفاده است.';
$ec_lang['lpn_lock_open_care']='برای پرهیز از از دست رفتن داده، از گزینه‌های زیر با دقت انتخاب کنید.';
// THREE AGES, EACH ITS OWN SENTENCE, AND EACH SAID ONLY WHERE IT IS KNOWN. A dialog that decides
// whether somebody interrupts a colleague must never carry a number it had to invent: an age the
// server has no record of is simply not stated. `lpn_lock_age_inuse` is the server's own clock;
// the other two are the holder's, reported with every heartbeat.
$ec_lang['lpn_lock_age_inuse']='{x} است که در حال استفاده است.';
$ec_lang['lpn_lock_age_edited']='واپسین ویرایش آن {x} پیش بوده است.';
$ec_lang['lpn_lock_age_saved']='واپسین ذخیرهٔ آن {x} پیش بوده است.';
$ec_lang['lpn_lock_age_never_saved']='هنوز چیزی در این فایل ذخیره نشده است.';
$ec_lang['lpn_lock_age_unknown']='سابقه‌ای از اینکه چقدر در حال استفاده بوده، یا کِی واپسین بار ذخیره یا ویرایش شده، وجود ندارد.';
// Four answers now, in Tom's own order, so the prose and the button row read the same way.
// **IN THE BUTTON ROW'S OWN ORDER** (2026-09-17): Ask, Open read-only, Break lock. The prose and
// the row have to read the same way down the page, or the sentence a person is reading is about
// a different button from the one their eye has landed on. Cancel is not described, because a
// Cancel that needed a sentence would not be a Cancel.
$ec_lang['lpn_lock_open_choices_ask']='«پرسیدن» به هر کسی که این فایل را باز دارد می‌گوید که شما آن را می‌خواهید، و چیز دیگری را تغییر نمی‌دهد. «باز کردن فقط‌خواندنی» به شما اجازه می‌دهد آن را ببینید و هرچه بخواهید تغییر دهید، بدون آنکه بتوانید اینجا ذخیره کنید. «شکستن قفل او» به شما اجازه می‌دهد روی فایل ذخیره کنید؛ کار ذخیره‌نشدهٔ آن‌ها از دست نمی‌رود، اما آن‌ها دیگر نمی‌توانند اینجا ذخیره کنند، و ممکن است کسی مجبور شود آن دو را دستی ادغام کند.';
$ec_lang['lpn_lock_ask']='پرسیدن';
// Asked at the one moment the name is useful. Nothing is written to this computer for it; the lock
// broker keeps it in that file's lock record for the holder to read (Tom, 2026-09-29, correcting a
// prompt that said "stored only in this browser").
$ec_lang['lpn_lock_ask_prompt']='بگوییم چه کسی درخواست می‌کند؟ برای نمونه حروف نخست نام خود را وارد کنید. این‌ها با قفل این فایل روی سرور ما برای هر کس که آن را باز دارد نگه داشته می‌شوند و ظرف 30 روز حذف می‌شوند.';
$ec_lang['lpn_lock_ask_sent']='از هر کسی که این فایل را باز دارد خواسته‌ایم آن را ببندد. اگر صفحه‌شان هنوز باز باشد، ظرف یک دقیقه آن را می‌بینند. چیز دیگری تغییر نکرده، و فایل تا وقتی که آن را نبندند همچنان مال آن‌هاست.';
$ec_lang['lpn_lock_ask_failed']='پیام شما نتوانست ارسال شود. یا اکنون هیچ‌کس این فایل را باز ندارد، یا سرور در دسترس نبود.';
// **A CANCEL THAT LEAVES NO RESIDUE IS THE DEFECT** (ROADMAP Task 704, Ida's diagnosis). Backing
// out of the locked-file dialog used to say nothing at all, so a reader who pressed Cancel by
// reflex had no way to learn what had just been offered. It says what did not happen, and why.
$ec_lang['lpn_lock_open_cancelled']='آن فایل باز نشد، و چیزی اینجا تغییر نکرد. کس دیگری هنوز آن را باز دارد.';
// Task 747: a file copied outside this page keeps its original's document ID, and so its lock. Asked
// whenever this browser cannot guarantee it already knows the file (Tom, 2026-09-30). {date} is when
// the ID was minted, in the visitor's own regional date-time format.
$ec_lang['lpn_copy_title']='فایل را به‌عنوان نسخهٔ تازه علامت بزنیم؟';
$ec_lang['lpn_copy_body']='این فایل می‌گوید در {date} ساخته شده، و این مرورگر آن را نمی‌شناسد. آیا فایل اصلی است (همان قفل نگه داشته شود) یا نسخه‌ای کپی (قفل تازه ساخته شود)؟';
$ec_lang['lpn_copy_body_nodate']='این مرورگر این فایل را نمی‌شناسد. آیا فایل اصلی است (همان قفل نگه داشته شود) یا نسخه‌ای کپی (قفل تازه ساخته شود)؟';
$ec_lang['lpn_copy_original']='اصلی؛ همان قفل نگه داشته شود';
$ec_lang['lpn_copy_copy']='یک کپی؛ قفل تازه ساخته شود';
// What "Original" does when the file's id is already open in a tab here with a different file:
// switch to the tab, without changing the tab's file.
$ec_lang['lpn_copy_kept_link']='{name} به‌عنوان فایل اصلی باز شد که به جای تازه‌ای منتقل شده است. اکنون ذخیره در همین فایل نوشته می‌شود.';
// Tom, 2026-10-05: the copy is saved the moment it is chosen, so nobody has to remember to.
$ec_lang['lpn_copy_opened']='{file} به‌صورت یک نسخه باز و ذخیره شد، با یک قفل تازه.';
// Said only when that save did not happen (permission refused, file gone); the tab stays unsaved.
$ec_lang['lpn_copy_opened_unsaved']='{file} به‌صورت یک نسخه باز شد، با یک قفل تازه که با ذخیرهٔ بعدی فایل ذخیره خواهد شد.';
// The other end of the back channel, shown to the holder.
$ec_lang['lpn_lock_requested']='{name} می‌خواهد این فایل را ویرایش کند. هر وقت آماده بودید، کارتان را ذخیره کنید و از فایل، بستن برای واگذاری آن استفاده کنید.';
$ec_lang['lpn_ago_seconds']='{n} ثانیه';
$ec_lang['lpn_ago_minutes']='{n} دقیقه';
$ec_lang['lpn_ago_hours']='{n} ساعت';
$ec_lang['lpn_ago_days']='{n} روز';
$ec_lang['lpn_ago_unknown']='زمانی نامشخص';
// ---- The message log (ROADMAP Task 704) ----
// A notice is on screen for eight seconds and is then gone; these name the place it went. Kept in
// memory only, for as long as the page is open.
$ec_lang['lpn_msglog_name']='پیام‌ها';
$ec_lang['lpn_msglog_heading']='پیام‌های اخیر';
$ec_lang['lpn_msglog_empty']='هنوز پیامی نیست.';
// The wrapper around lpn_ago_seconds and its siblings, so a language can put the word for "ago"
// wherever its own grammar wants it.
$ec_lang['lpn_msglog_ago']='{x} پیش';
$ec_lang['lpn_msglog_note']='تازه‌ترین نخست. این صفحه {n} پیام آخر را تا زمانی که باز است نگه می‌دارد و آن‌ها را روی رایانهٔ شما ذخیره نمی‌کند.';
// Read-only means read-only: it never turns itself back into an editable file while you are looking
// at it, and it never offers to save over the other person\'s file. It cannot -- their file has moved
// on since you opened it, so writing yours over it would destroy their work. What you CAN do is
// everything else, including changing the network and keeping it as a file of your own.
$ec_lang['lpn_lock_readonly_banner']='فقط‌خواندنی: {name} این فایل را باز کرده است. هر چیزی در اینجا قابل تغییر است، اما ذخیره نمی‌شود. برای ذخیره در فایلی دیگر از فایل، ذخیره به‌نام استفاده کنید.';
// Opening a file we could not lock is the moment of danger (Tom, 2026-08-03): from then on nothing
// stops a colleague editing the same file. Editing still works -- an unreachable server must never
// take the calculator away -- so this warns rather than blocks, and promises the follow-up that
// lpn_lock_restored keeps.
$ec_lang['lpn_lock_unavailable']='هشدار: ارتباط با سرور برای بررسی یا ایجاد قفل روی این پروژه برقرار نشد، پس کاربر دیگری می‌تواند هم‌زمان همین فایل را ویرایش کند. اگر قفل‌گذاری از سر گرفته شود، پیامی نمایان می‌شود.';
$ec_lang['lpn_lock_storage_error']='هشدار: این سایت نمی‌تواند سوابق قفل را ذخیره کند، پس کاربر دیگری می‌تواند هم‌زمان همین فایل را ویرایش کند. این یک نقص پیکربندی سرور است و از این صفحه قابل رفع نیست: وب‌سرور نمی‌تواند در پوشهٔ قفل بنویسد.';
$ec_lang['lpn_lock_full_error']='هشدار: این سایت دیگر فضای ذخیره‌سازی برای سوابق قفل ندارد، پس کاربر دیگری می‌تواند هم‌زمان همین فایل را ویرایش کند. این یک نقص پیکربندی سرور است و از این صفحه قابل رفع نیست.';
$ec_lang['lpn_lock_not_asked']='قفل‌گذاری برای این پروژه فعال نیست، پس کاربر دیگری می‌تواند هم‌زمان همین فایل را ویرایش کند. این پروژه هنوز شناسه ندارد؛ ذخیرهٔ آن در یک فایل شناسه‌ای به آن اختصاص می‌دهد.';
$ec_lang['lpn_lock_restored']='قفل‌گذاری بازگردانده شد، و اکنون می‌توان این فایل را ذخیره کرد.';
$ec_lang['lpn_lock_dismiss']='پنهان کردن این پیام';
// Shown once per browser, before the first file picker opens. Three short paragraphs on purpose:
// this is the one place the whole file-and-lock idea is explained, and it has to survive translation
// into 26 languages, so it says one thing per sentence and avoids every word of jargon it can.
$ec_lang['lpn_file_training_1']='پروژه در یک فایل روی این رایانه ذخیره می‌شود. فقط وقتی آن را ذخیره کنید ذخیره می‌شود، و در هیچ زمان دیگری نه.';
$ec_lang['lpn_file_training_2']='برای آنکه هرگز دو نفر هم‌زمان یک فایل را ویرایش نکنند، این سایت پیگیری می‌کند چه کسی آن را باز کرده است. اگر کسی از پیش آن را باز کرده باشد، همچنان می‌توان آن را برای دیدن باز کرد، یا برای نگه داشتن کپی کرد.';
// Said BEFORE it happens, because it is alarming and unexplained when it happens (Tom, 2026-08-04:
// "hawsedc.com will be able to edit ... is a canned browser warning whose confusing meaning we
// cannot fix"). He is right that we cannot fix it -- it is the browser asking, in the browser\'s
// own words, and there is no way to reword it, suppress it, or pre-approve it. What we CAN do is
// warn that it is coming and say it is normal, which is what this line is for.
$ec_lang['lpn_file_training_permission']='بار نخست که ذخیره می‌کنید، مرورگر می‌پرسد آیا این سایت می‌تواند فایل را ویرایش کند. این درخواست از مرورگر است، نه از این سایت، و برای آنکه «ذخیره» بتواند در فایل بنویسد اجازه لازم است. معمولاً برای هر فایل فقط یک‌بار درخواست می‌شود.';
// Corrected 2026-08-04: the old wording said anyone you SEND THE FILE TO can see this name, which is
// false -- the name is never written into the project file. It is held in this browser and on this
// site, and it is shown to whoever opens the SAME file. That is still public enough to be worth
// saying, so the warning stays and only the claim changes.
// Recovery when the linked file has moved, been renamed, or been deleted. The button does the
// finding; the message never tells someone to go hunting through a menu.
$ec_lang['lpn_file_relink']='فایل را دوباره انتخاب کنید';
$ec_lang['lpn_file_reconnect']='اتصال دوباره به این فایل';
$ec_lang['lpn_file_reconnect_alert']='این پروژه از {file} آمده. مرورگرتان دوباره به اجازه شما نیاز دارد تا بتواند در آن بنویسد. در پایین دوباره اتصال دهید.';
// Read-only means read-only, so Save as from a read-only project refuses the file it came from --
// the one file it must never write. handle.isSameEntry() is what makes this checkable at all.
$ec_lang['lpn_saveas_same_file']='آن همان فایلی است که شخص دیگری باز دارد، پس نمی‌توان روی آن ذخیره کرد. فایل یا نام دیگری انتخاب کنید.';
$ec_lang['lpn_saveas_overwrites_project']='آن فایل هم‌اکنون پروژه دیگری به نام {name} دارد. ذخیره در اینجا آن را کاملاً جایگزین می‌کند. ادامه می‌دهید؟';
$ec_lang['lpn_saveas_overwrites_newer']='آن فایل از آخرین باری که دیدید تغییر کرده، پس تقریباً حتماً شخص دیگری در آن ذخیره کرده. ذخیره در اینجا نسخه او را با نسخه شما جایگزین می‌کند. ادامه می‌دهید؟';
// The "Save to file every N seconds" setting and its 60-180 second range are GONE (Task 211). One
// number was doing three jobs -- the write interval, the lock heartbeat, and the how-long-until-a
// -colleague-may-take-over threshold -- so the range was protecting a coupling rather than the user.
// Nothing is written to a file on a timer any more, so there is no interval to set.
$ec_lang['lpn_prompt_project_name']='نام این پروژه';
// Closing the CURRENT project opens the most recently updated survivor, so a network the user did
// not ask for appears. Tom, 2026-07-31: do NOT warn beforehand -- say afterwards where you landed.
// (Task 211 renamed the act from Delete to Close: closing IS the removal, and there is no longer a
// separate Delete for it to be confused with.)
// {closed} and {opened} are project names; word order is the translator's to choose.
$ec_lang['lpn_status_closed_opened']='{closed} بسته شد. اکنون {opened} نمایش داده می‌شود.';
$ec_lang['lpn_status_closed_empty']='{closed} بسته شد. یک پروژه خالی جدید آغاز شد.';
$ec_lang['lpn_storage_full']='ذخیره نشد. حافظه مرورگر پر یا در دسترس نیست، پس تغییرات اخیر شما با بستن این برگه از دست می‌روند.';
$ec_lang['lpn_storage_unreadable']='ذخیره نشد. این پروژه را نتوانستیم از حافظهٔ مرورگر بخوانیم. نسخهٔ ذخیره‌شدهٔ آن دقیقاً همان‌طور که هست باقی می‌ماند و رونویسی نمی‌شود، پس چیزی در این برگه ذخیره نمی‌شود. برای ادامهٔ کار یک پرونده را باز کنید یا یک پروژهٔ تازه بسازید.';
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
$ec_lang['lpn_about_credits']='اعتبارها';
$ec_lang['lpn_about_source']='کد منبع';
$ec_lang['lpn_help_welcome']='صفحهٔ خوش‌آمد';
$ec_lang['lpn_about_license']='تحت مجوز GNU General Public License نسخهٔ ۳.۰ یا بالاتر.';
$ec_lang['lpn_about_dedication']='تو برای همیشه دوست داشته می‌شوی و عزیزی، چیزی برای ترسیدن نداری، و همه چیز را خراب نمی‌کنی.';
$ec_lang['lpn_notes_1_term']='چگونه حل می‌شود';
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
$ec_lang['lpn_notes_1_def']='به‌طور پیش‌فرض شبکه را حل‌کنندهٔ EPANET حل می‌کند. وقتی کل مدت اجرا تعیین شده باشد، هر گام زمانی گزارش به ترتیب محاسبه می‌شود: تانک‌ها پر و خالی می‌شوند، مصرف‌ها از الگوهایشان پیروی می‌کنند، و نوار ابزار اجرا را بازپخش می‌کند. با علامت‌دار بودن <strong>استفاده از حل‌کنندهٔ داخلی در صورت امکان</strong>، حل یک لحظه‌ای را می‌توان به‌جای آن با حل‌کنندهٔ داخلی انجام داد، اما شبیه‌سازی دورهٔ گسترده همیشه با حل‌کنندهٔ EPANET حل می‌شود.';
$ec_lang['lpn_notes_2_term']='آنچه انجام نمی‌دهد';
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
$ec_lang['lpn_notes_2_def']='نوسان فشار و ضربهٔ قوچ مدل نمی‌شوند: همهٔ نتیجه‌ها برای جریان پایدار یا کندتغییرند، نه برای موج فشار گذرای ناشی از بسته شدن سریع شیر. <strong>سن آب</strong>، ردیابی منبع، یک مادهٔ شیمیایی واکنش‌دهنده و کیفیت آب چندگونه‌ای از پروندهٔ پیوست EPANET-MSX مدل می‌شوند.';
$ec_lang['lpn_notes_3_term']='ذخیره پروژه‌ها';
$ec_lang['lpn_notes_3_def']='هر پروژه یک زبانه است، و هر زبانه در حین کار در این مرورگر ذخیره می‌شود. پاک کردن داده‌های مرورگر همهٔ آن‌ها را حذف می‌کند، پس کار باید در فایل نگه داشته شود: <strong>فایل</strong>، <strong>ذخیره</strong> به‌نام. ستاره روی یک زبانه یعنی تغییراتی دارد که در فایلی نیستند، و بستن آن زبانه ابتدا می‌پرسد. تا وقتی <strong>ذخیره</strong> یا <strong>ذخیره به‌نام</strong> انتخاب نشود هیچ‌چیز در فایلی نوشته نمی‌شود. در برخی مرورگرها یک پروژه به فایلی که در آن ذخیره می‌شود متصل می‌شود، و از آن پس <strong>فایل</strong>، <strong>ذخیره</strong> روی همان فایل می‌نویسد؛ در برخی دیگر هیچ اتصالی ممکن نیست، پس <strong>ذخیره</strong> غیرفعال است و فقط <strong>ذخیره به‌نام</strong> در دسترس است. این سایت پیگیری می‌کند چه کسی یک فایل پروژه را باز دارد، تا دو نفر روی کار یکدیگر ننویسند. باز کردن فایلی که همکاری از پیش باز کرده است <strong>پرسیدن</strong>، <strong>باز کردن فقط‌خواندنی</strong> و <strong>شکستن قفل او</strong> را عرضه می‌کند. اگر به سرور دسترسی نباشد، هشداری می‌گوید کاربر دیگری می‌تواند همزمان همان فایل را ویرایش کند.';
// Pump curve documentation (Tom, 2026-07-30: "How should we document the curve equations?").
// It lives in the Notes list, not in the pump popup: the popup is a small floating panel that has
// to stay readable on a phone, while the Notes section is already this page's documentation home,
// prints with the page, and is translated with everything else. **The popup no longer carries even
// a pointer to here** (Tom, 2026-09-06): it holds a curve REFERENCE and nothing else, and the
// Library's Curves section is where a curve is read and edited.
// H and Q are symbols -- keep them as they are in every language.
$ec_lang['lpn_notes_5_term']='منحنی پمپ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_notes_5_def']='یک منحنی پمپ در <strong>آب</strong>، <strong>کتابخانه‌ها</strong> به‌صورت منحنی <strong>هد پمپ</strong> وارد می‌شود، و پمپ آن منحنی را در <strong>ویژگی‌ها</strong> بیان می‌کند. هر دو حل‌کننده آن را همان‌طور که EPANET می‌خواند می‌خوانند. یک نقطه از قاعدهٔ EPANET استفاده می‌کند: هد در دبی صفر 1.33334 برابر هدی است که وارد شده، و بیشترین دبی 2 برابر دبی واردشده است. منحنی با یک نقطه و منحنی با سه نقطه که از دبی صفر آغاز می‌شود به‌صورت H = H₀ − aQ^b برازش می‌شوند، که H هدی است که پمپ می‌افزاید و Q دبی عبوری از آن است، و خط <strong>معادله</strong> برازش را نشان می‌دهد. هر منحنی دیگر (دو نقطه، سه نقطه که از دبی صفر آغاز نمی‌شود، یا چهار نقطه و بیشتر) به‌صورت خط‌های راست میان نقطه‌هایش به کار می‌رود، و نخستین و آخرین خط فراتر از دو سر منحنی امتداد داده می‌شوند. پمپی که نه منحنی و نه توانی برایش بیان نشده هدی نمی‌افزاید. منحنی در جایی که هد به صفر می‌رسد بریده نمی‌شود، پس دبی بیشتر از آنچه منحنی می‌تواند تحویل دهد هد منفی تولید می‌کند. چاره پمپ بزرگ‌تر یا مصرف کمتر است، نه منحنی متفاوت.';
// WAS "Planned additions", NAMING THREE THINGS THAT NOW SHIP (scenarios, result tables, .inp
// export). A planned-additions list is stale the moment it is right, and it tells a returning
// user the tool is less capable than it is, so this slot now points at what is here instead.
// The invitation it used to carry lives in Help > Fix something.
$ec_lang['lpn_notes_6_term']='راهنمای ستون‌های جدول';
// The Paste as new rows row (R-312) went with the command (Tom, 2026-12-21: one Paste, the ID decides).
// **GESTURE FIRST, THEN ACTION, SINCE 2026-10-06** (Ida, User guide): the cells were
// swapped in all 27 files, by script and unchanged, so this table reads in the same order as the
// key-then-action tables beside it (lpn_notes_7_def, lpn_hotkeys_map_def).
$ec_lang['lpn_notes_6_def']='<table class="lpn-notes-table"><tbody><tr><td>کلیک روی سرستون</td><td>گزینش ستون</td></tr><tr><td>Ctrl+click یا Shift+click روی سرستون دیگر</td><td>افزودن یا گسترش گزینش ستون</td></tr><tr><td>کشیدن، یا استفاده از <strong>مدیریت ستون‌ها…</strong> در منوی راست‌کلیک یا ⋮</td><td>جابه‌جایی (تغییر ترتیب) ستون(های) گزینش‌شده</td></tr><tr><td>نگه‌داشتن اشاره‌گر روی گوشهٔ بالای سرستون، یا گزینش یا Tab به سرستون</td><td>منوی ⋮ و پیکان مرتب‌سازی.</td></tr><tr><td>راست‌کلیک روی سرستون یا منوی ⋮ در گوشهٔ بالا-راستِ سرستون</td><td>پنهان کردن، <strong>نمایش همه</strong>، یا مدیریت نمایانی و ترتیب</td></tr><tr><td>نماد پیکان در گوشهٔ بالا-راستِ سرستون</td><td>مرتب‌سازی بر پایهٔ ستون</td></tr></tbody></table>';
$ec_lang['lpn_notes_7_term']='میان‌برهای صفحه‌کلید جدول';
// Ctrl+Shift+V (Tom, 2026-12-21): Paste as new rows went with one Paste, the ID decides; Ctrl+Shift+V is plain text, the browser's own meaning.
$ec_lang['lpn_notes_7_def']='<table class="lpn-notes-table"><tbody><tr><td>کلیدهای جهت</td><td>پیمایش.</td></tr><tr><td>Tab، Enter</td><td>پایان دادن به ورودی و رفتن یک سلول به کنار (Tab) یا پایین (Enter).</td></tr><tr><td>Shift+Tab، Shift+Enter</td><td>رفتن یک سلول به عقب (Shift+Tab) یا بالا (Shift+Enter).</td></tr><tr><td>Shift+کلیدهای جهت</td><td>گسترش انتخاب.</td></tr><tr><td>Ctrl+C</td><td>کپی انتخاب.</td></tr><tr><td>Ctrl+D</td><td>پر کردن انتخاب رو به پایین از ردیف بالای آن.</td></tr><tr><td>Ctrl+Enter</td><td>پر کردن انتخاب با مقدار سلول فعال.</td></tr><tr><td>Ctrl+A</td><td>انتخاب کل جدول.</td></tr><tr><td>Ctrl+Shift+V</td><td>چسباندن به‌صورت متن ساده، بر پایهٔ موقعیت، از سلول. تنها چسباندنی که می‌تواند شناسه را تغییر دهد.</td></tr><tr><td>Ctrl+Shift+PageDown، Ctrl+Shift+PageUp</td><td>رفتن به زبانهٔ بعدی یا پیشین، چه جدول و چه نمودار.</td></tr><tr><td><strong>Delete</strong></td><td>پاک کردن سلول فعال. برای پاک کردن یک محدودهٔ انتخاب‌شده، راست‌کلیک کنید و <strong>حذف</strong> را برگزینید.</td></tr><tr><td>F2</td><td>باز کردن یک سلول برای ویرایش آن.</td></tr><tr><td>Esc</td><td><strong>لغو</strong> یک ویرایش.</td></tr></tbody></table>';
// COLOR BAND LIMITS ARE FROZEN, NOT LIVE (Task 448). Tom, 2026-08-19: *"colors are subconsciously
// expected to be stable through an animation... recomputing at each time step gives a wrong
// impression of the system. In this we are ratifying EPANET."* The mechanism is
// settings.colorFrozenBreaks in js/looped-network.js.
$ec_lang['lpn_notes_color_term']='حدود باندهای رنگ ثابت می‌مانند';
$ec_lang['lpn_notes_color_def']='<strong>حدود باندهای رنگ</strong> هنگامی تعیین می‌شوند که یک روش دسته‌بندی داده برگزیده شود. در هر گام زمانی دوباره تعیین نمی‌شوند، زیرا این کار رنگ‌ها را در هر گام به معنایی تازه بدل می‌کند، و این برای تصویرسازی یک سامانه سودمند نیست. یک سناریو مرزهای پایه را نشان می‌دهد. EPANET نیز همین‌گونه کار می‌کند. برای گرفتن مرزهای تازه، دوباره یک روش را برگزینید یا مرزها را وارد کنید.';
$ec_lang['lpn_notes_engine_term']='این صفحه کدام EPANET را اجرا می‌کند';
$ec_lang['lpn_notes_engine_def']='حل‌کنندهٔ EPANET در این صفحه، OWA-EPANET نسخهٔ ۲٫۳٫۵ است که در ۲۰ فوریهٔ ۲۰۲۵ منتشر شد. EPANET را Open Water Analytics توسعه می‌دهد، جامعه‌ای که با آژانس حفاظت محیط‌زیست ایالات متحده همکاری می‌کند و نسخهٔ ۲٫۲٫۰ را در دسامبر ۲۰۱۹ منتشر کرد. گزارش اجرا آن را ۲٫۳٫۰۵ می‌نامد، چون این موتور عدد آخر را با دو رقم می‌نویسد. این موتور از راه epanet-js نسخهٔ ۰٫۹٫۰ نوشتهٔ Luke Butler، تحت پروانهٔ MIT، به این صفحه می‌رسد، و درون مرورگر شما اجرا می‌شود: شبکهٔ شما هرگز برای حل به جایی فرستاده نمی‌شود.';
// The Notes example (Task 785). Held by dev/lpn-spike/user-guide-notes-harness.js.
$ec_lang['lpn_guide_nt_example_term']='مثال روی Net1: پمپی فراتر از منحنی‌اش';
$ec_lang['lpn_guide_nt_example_def']='مثال Net1 را باز کنید و <strong>آب</strong>، <strong>کتابخانه‌ها</strong> را انتخاب کنید. منحنی 1، Pump Curve for Pump 9، یک نقطه دارد، 1500 gpm در 250 ft. هد در دبی صفر 333.3 ft و بیشترین دبی 3000 gpm است. در 3500 gpm، که فراتر از انتهای منحنی است، منحنی هد −120.4 ft می‌دهد. حل‌کنندهٔ EPANET همین هد را گزارش می‌کند، افتی برابر 120.4 ft در عرض پمپ، و هشدار می‌دهد که پمپ‌ها نمی‌توانند دبی یا هد کافی تحویل دهند.';
// The user manual's own entry (Task 785). Held by dev/lpn-spike/user-guide-own-harness.js.
$ec_lang['lpn_guide_own_example_def']='<p>مثال Net1 را باز کنید، Ctrl+K را بزنید و critical را تایپ کنید. منوها ردیف <strong>تحلیل بحرانی بودن…</strong> را زیر <strong>آب</strong>، <strong>تحلیل</strong> نشان می‌دهد. جعبه‌ها مدخل‌هایی را نشان می‌دهد که از آن نام می‌برند، از جمله <strong>یافتن و جایگزینی</strong>، <strong>تحلیل جریان آتش‌نشانی</strong> و <strong>تحلیل بحرانی بودن</strong>، و همین مدخل. انتخاب ردیف نشان می‌دهد <strong>تحلیل بحرانی بودن…</strong> در منوی <strong>تحلیل</strong> کجاست، و آن را اجرا نمی‌کند.</p>';
$ec_lang['lpn_id_invalid']='شناسه‌ای بدون فاصله و بدون علامت نقل‌قول وارد کنید.';
$ec_lang['lpn_id_taken']='آن شناسه از قبل استفاده شده است.';
$ec_lang['lpn_diag_no_fixed_head']='یک مخزن یا یک تانک اضافه کنید. پیش از آنکه شبکه قابل حل باشد، به دست‌کم یک تراز آب شناخته‌شده نیاز است.';
$ec_lang['lpn_diag_dangling_link']='یک لوله یا پمپ به گره‌ای متصل است که دیگر وجود ندارد:';
$ec_lang['lpn_diag_unreachable']='این گره‌ها هیچ مسیری به مخزن یا تانک ندارند:';
// Tom, 2026-10-09: a node nothing connects to a source is left out of the run, not refused. The
// ids stand in the status bar until the network changes. Said in EPANET's own terms (junction,
// reservoir, tank) and never as an error, because the run happened.
$ec_lang['lpn_omitted_note']='از این اجرا کنار گذاشته شدند چون مسیری از آن‌ها به مخزن یا تانک نمی‌رسد: {ids}';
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
$ec_lang['lpn_engine_fetching']='در حال دانلود حل‌کنندهٔ EPANET. یک‌بار دانلود می‌شود و سپس روی این دستگاه ذخیره می‌شود، پس پس از آن بدون اینترنت کار می‌کند.';
$ec_lang['lpn_engine_ready']='حل‌کنندهٔ EPANET اکنون روی این دستگاه ذخیره شده و بدون اینترنت کار می‌کند.';
$ec_lang['lpn_engine_unavailable']='بارگیری حل‌کنندهٔ EPANET ممکن نشد، که برای حل این شبکه لازم است. پس از یک‌بار اتصال به اینترنت، حل‌کننده روی این دستگاه ذخیره می‌شود.';
// The cause-specific sibling: {reason} is lpn_time_engine_fetch_failed (only a download can reach this notice).
// Offline keeps the sentence above. {wrong} in lpn_time_engine_run_failed is filled with lpn_wrong_btn.
$ec_lang['lpn_engine_unavailable_why']='این شبکه بدون حل‌کنندهٔ EPANET قابل حل نیست. {reason}';
$ec_lang['lpn_engine_needed_loading']='حل‌گر EPANET درحالی‌که شما می‌سازید بارگذاری می‌شود. نتیجه‌ها پس از بارگذاری کامل در دسترس خواهند بود.';
// **THE WAIT, SAID OUT LOUD, WITH A NUMBER ON IT** (ROADMAP Task 608). The first sentence is Tom's
// own, 2026-09-08, and "Continue working" is the half that matters: it says the page is not frozen.
// The other two are the progress readout, which is a whole sentence of its own so a language can
// put the number where it belongs. There is no invented percentage: where the transfer does not
// state a total, the kilobytes are reported instead and the reader is told why.
// The bar under that sentence is named for a screen reader, which cannot see it fill.
$ec_lang['lpn_engine_bar_label']='پیشرفت بارگذاری حل‌کننده';
$ec_lang['lpn_engine_wait']='در حال بارگذاری حل‌کننده. نتیجه‌ها اندکی به تعویق می‌افتند. به کار خود ادامه دهید.';
$ec_lang['lpn_engine_wait_pct']='حل‌کننده {percent}٪ بارگذاری شد.';
$ec_lang['lpn_engine_wait_bytes']='تاکنون {kb} کیلوبایت از حل‌کننده بارگذاری شده. مجموع در دسترس نیست، پس درصد تکمیل نامشخص است.';
$ec_lang['lpn_engine_needed_failed']='حل‌گر EPANET هنوز بارگذاری نشده، نمی‌تواند بارگذاری شود، و این شبکه تنها با آن قابل حل است. هنگامی‌که به اینترنت متصل باشید بارگذاری خواهد شد.';
$ec_lang['lpn_engine_needed_failed_why']='این شبکه را فقط حل‌کنندهٔ EPANET می‌تواند حل کند. {reason}';
$ec_lang['lpn_diag_valve_on_fixed_head']='این شیرها مستقیماً به یک مخزن یا تانک متصل‌اند، که خط فشار هیدرولیکی را در آن گره ثابت می‌کند، پس شیر چیزی برای کنترل ندارد. یک لولهٔ کوتاه میان شیر و مخزن یا تانک قرار دهید:';
$ec_lang['lpn_diag_not_converged']='هیچ جوابی یافت نشد. مقدارهایی را که از نظر فیزیکی ناممکن‌اند بررسی کنید، مانند قطر صفر.';
// **THE NUMBERS ARE DRAWN AND MARKED, NOT THROWN AWAY** (ROADMAP Task 565). A solve that did not
// converge still produced the last iterate, and that is every number this page has -- refusing to
// draw it leaves nothing on screen and tells the user less, not more. So it is drawn and the status
// bar leads with this. `lpn_diag_not_converged` above is still the message for a solve that gave us
// nothing at all; these are for one that gave us something we do not vouch for.
// "Converge" is the profession's word and EPANET's own, and is deliberately not simplified.
$ec_lang['lpn_diag_not_converged_drawn']='حل همگرا نشد. این اعداد آخرین تکرار هستند، نه یک پاسخ. از آن‌ها استفاده نکنید.';
$ec_lang['lpn_diag_not_converged_trials']='پس از {iterations} تکرار متوقف شد.';
// Both numbers are EPANET's own, read back from the engine after the run. The accuracy is the one
// the engine actually used, which is not always the one the project asked for.
$ec_lang['lpn_diag_not_converged_error']='پس از {iterations} تکرار و در خطای نسبی {error} متوقف شد، که به تنظیم دقت {accuracy} نرسید.';
$ec_lang['lpn_field_roughness']='زبری';
// Which coefficient this is was invisible: assembleModel() hardcodes Hazen-Williams, so a user
// typing a Manning n of 0.013 into it got nonsense with no warning. Revisit when a friction-method
// selector lands (see numberFieldPlain()'s own note).
$ec_lang['lpn_field_roughness_tip']='ضریب C هیزن-ویلیامز. عدد بزرگ‌تر یعنی لوله صاف‌تر: حدود ۱۵۰ برای پلاستیک نو، ۱۳۰ برای فولاد یا چدن نو، و ۱۰۰ برای لوله کهنه.';
$ec_lang['lpn_field_length']='طول';
// Task 643 (Tom, 2026-10-14): an Auto length is the slope distance. No claim about accuracy (Task 641).
$ec_lang['lpn_field_length_slope_tip']='طول لوله. وقتی «خودکار» تیک خورده باشد، طول در امتداد شیب اندازه‌گیری می‌شود: طول ترسیم‌شده همراه با اختلاف تراز دو گره انتهایی.';
$ec_lang['lpn_field_from']='از';
$ec_lang['lpn_field_to']='به';
// Tom, 2026-10-09: From and To are editable text. Said in the box a refused ID is said in.
$ec_lang['lpn_link_end_unknown']='هیچ گره‌ای شناسهٔ {id} ندارد.';
$ec_lang['lpn_link_end_same']='مبدأ و مقصد باید گره‌های متفاوت باشند.';
// Tom, 2026-10-09: "Break link for node?", adapted to name the pipe. The two answers are Yes and No
// because No is not a cancel: it places the node where it was pressed, joined to nothing.
$ec_lang['lpn_split_pipe_ask']='لولهٔ {id} در این گره تقسیم شود؟';
// Object snap (Task 782). The tip beside the snap glyph on a pipe vertex: "Pipe 10, vertex 2". A node
// or a pipe is named by its type word and ID alone.
$ec_lang['lpn_snap_vertex']='{link}، رأس {n}';
// A tank, reservoir or junction snapped onto a node of another type is placed at exactly that
// position. Two nodes at one point are legal in EPANET, and the map cannot show that they are separate.
$ec_lang['lpn_snap_node_on_node']='{new} در محل {target} قرار گرفت. این دو گره به هم متصل نیستند.';
// The same, for a node DRAGGED onto another node.
$ec_lang['lpn_snap_moved_on_node']='{moved} به محل {target} منتقل شد. این دو گره به هم متصل نیستند.';
// The Shape (Task 779): map annotation, a point, a polyline or a polygon. Tom, 2026-10-06: "Either
// way, we call it a 'Shape'". The tip beside the snap glyph on a Shape point: "Shape S1, point 2".
$ec_lang['lpn_snap_shape_point']='{shape}، نقطهٔ {n}';
// Plain-text wording of the concept mphl_total_junction_k/mphl_junction_loss already own (their
// values carry k<sub>m</sub> markup, incompatible with this popup's textContent-only fields) --
// Tom, 2026-07-30, "default to 2" matches mphl_total_junction_k_tip's own stated default exactly.
// ---- Valve fields (Task 248 phase 2) ----
// THE SETTING IS A DIFFERENT QUANTITY FOR EACH TYPE, which is why there are three labels here and
// not one "Setting". A pressure, a flow and a bare loss coefficient are not the same number in
// different units, and one shared label would have to be vague enough to cover all three.
$ec_lang['lpn_field_valve_type']='نوع شیر';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_type_tip']='نوع شیر. شیر TCV افت ثابتی اعمال می‌کند. PRV، PSV و FCV فشار یا دبی را حفظ می‌کنند، و با تغییر شرایط هیدرولیکی کاملاً باز می‌شوند، می‌بندند، یا نیمه‌بسته می‌شوند. PBV فشاری ثابت را حذف می‌کند، و GPV از یک منحنی افت هد پیروی می‌کند. این نوع‌ها ویژگی‌های هیدرولیکی متفاوتی را کنترل می‌کنند، پس با تغییر نوع ممکن است تنظیم‌ها از دست بروند.';
// THE ENGLISH IS ELLIPTICAL ON PURPOSE -- the noun "valve" is dropped because the dropdown above
// already says "Valve type" -- so a translator meets a bare modifier with no head noun, and
// "throttle" alone pulls hard toward a car accelerator. Each _syn supplies the noun plus alternates
// (Wave 0, sprint 316; wording approved by Tom 2026-08-14, who rejected "pressure holding" for PSV).
$ec_lang['lpn_valve_type_tcv']='خفه‌کننده (TCV)';
$ec_lang['lpn_valve_type_prv']='کاهنده فشار (PRV)';
$ec_lang['lpn_valve_type_psv']='نگهدارنده فشار (PSV)';
$ec_lang['lpn_valve_type_fcv']='کنترل دبی (FCV)';
// The two EPANET valve types this page used to substitute with an open pipe (Task 248, 2026-08-17).
// Both keep EPANET's own name and initials, for the same reason the four above do: an engineer who
// knows the model knows these letters, and a name of our own invention would make them look up ours.
$ec_lang['lpn_valve_type_pbv']='شکنندهٔ فشار (PBV)';
$ec_lang['lpn_valve_type_gpv']='همه‌منظوره (GPV)';
$ec_lang['lpn_field_valve_setting_drop']='افت فشار';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_drop_tip']='فشاری که شیر از میان برمی‌دارد. یک شیر شکنندهٔ فشار همیشه دقیقاً همین مقدار فشار را برمی‌دارد، از هر سو که آب جریان یابد. این یک افت میان دو سر شیر است، نه فشاری که باید نگه داشته شود.';
$ec_lang['lpn_inp_drop_gpv_curve']='این شیر به منحنی افت هدی ارجاع می‌دهد که در فایل نیست. شیر بدون منحنی وارد شد، پس تا زمان برگزیدن یک منحنی کاملاً باز می‌ماند.';
$ec_lang['lpn_gpv_curve_source']='منحنی افت هد شیر';
// Edited by TGH 2026-09-07
$ec_lang['lpn_gpv_curve_source_tip']='منحنی‌ای در جعبهٔ کتابخانه‌ها که افت هد این شیر را در هر دبی می‌دهد. چند شیر می‌توانند از یک منحنی استفاده کنند، و ویرایش آن در آنجا همهٔ آن‌ها را تغییر می‌دهد.';
$ec_lang['lpn_field_valve_setting_pressure']='تنظیم فشار';
$ec_lang['lpn_field_valve_setting_pressure_tip']='شیر کاهندهٔ فشار، فشار سمت پایین‌دست خود را در این مقدار یا کمتر نگه می‌دارد. شیر نگهدارندهٔ فشار، فشار سمت بالادست خود را در این مقدار یا بیشتر نگه می‌دارد.';
$ec_lang['lpn_field_valve_setting_flow']='تنظیم دبی';
$ec_lang['lpn_field_valve_setting_flow_tip']='بیشینهٔ دبی عبوری از شیر. وقتی دبی از این مقدار کمتر باشد، شیر کاملاً باز است و افتی اضافه نمی‌کند.';
$ec_lang['lpn_field_valve_setting']='تنظیم';
$ec_lang['lpn_field_valve_setting_loss']='ضریب افت';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_loss_tip']='هدی که شیر کنترل‌کنندهٔ تلفات (TCV) حذف می‌کند، به‌صورت مضربی از هد سرعت. برای شیر کاملاً باز 0 را به کار ببرید. این یک مقدار، کل افت یک شیر TCV است.';
$ec_lang['lpn_field_valve_diameter_tip']='قطر دهانهٔ شیر. سرعت عبوری از شیر از این قطر محاسبه می‌شود، و افت از آن سرعت.';
$ec_lang['lpn_field_valve_km_tip']='افت از بدنهٔ شیر هنگامی که شیر کاملاً باز است، افزون بر هر افت ناشی از تنظیم شیر. به‌صورت مضربی از هد سرعت بیان می‌شود. برای نادیده گرفتن آن 0 را به کار ببرید.';
$ec_lang['lpn_field_km']='ضریب افت موضعی، k';
// Short form of the same concept, for the two NARROW uses: the Labels checkbox list and the on-map
// legend beside it. Per CLAUDE.md's rule that a shared label must fit its narrowest use, these get
// their own key rather than being asked to carry the full popup-field wording -- an on-map legend
// entry reading "Minor (local) loss coefficient, km" would set the width of the whole legend box.
$ec_lang['lpn_field_km_short']='افت موضعی، k';
// **A PUMP NAMES A CURVE IN THE LIBRARY** (Task 586, Tom: *"move all pump curve data to the Library
// under curves and leave only curve references in the pump properties"*). `lpn_pump_curve_own` and
// `lpn_pump_curve_ref_note` went with the change: they were the two halves of `curveRef`, which
// named ANOTHER PUMP to copy points from because there was nothing else to point at. Two pumps on
// one curve name the same curve now, so there is no borrow to describe.
$ec_lang['lpn_pump_curve_source']='منحنی هد پمپ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pump_curve_source_tip']='منحنی‌ای در جعبهٔ کتابخانه‌ها که هد افزوده‌شده توسط این پمپ را در هر دبی می‌دهد. چند پمپ می‌توانند از یک منحنی استفاده کنند، و ویرایش آن در آنجا همهٔ آن‌ها را تغییر می‌دهد.';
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
$ec_lang['lpn_field_desc']='توضیح';
// THE THREE THINGS SOMEBODY HAS TO KNOW, and the third is the one nothing else on the page says: a
// description is free text, so the tag's one-word rule does NOT apply to it, but a line break cannot
// be written as a trailing comment and is turned into a space. The tip says what the field is for
// first, because that is what a reader of a blank box wants.
// **THE ELEMENT'S TAG** (Task 579, EPANET's `[TAGS]`). Deliberately not called a "label": on this
// page a Label is our own annotation and a Text is EPANET's label, and a third word in that
// neighbourhood is the collision CLAUDE.md's vocabulary rule exists to stop. Tag is EPANET's own
// word for this and a hydraulic engineer already knows it.
$ec_lang['lpn_field_tag']='تگ';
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
$ec_lang['lpn_field_tag_tip']='یک تگ می‌تواند هر معنایی که نیاز دارید داشته باشد، مانند یک منطقهٔ فشار یا یک دستور کار. هیچ محاسبه‌ای در این‌جا یا در EPANET آن را نمی‌خواند. یک تگ تنها یک واژه است: EPANET در اولین فاصله خواندن را متوقف می‌کند، پس هنگام تایپ یک فاصله پذیرفته نمی‌شود. این مقدار به فایل EPANET وارد و از آن خارج می‌شود.';
$ec_lang['lpn_pump_effic_curve']='منحنی بازده پمپ';
$ec_lang['lpn_pump_effic_curve_tip']='منحنی‌ای در جعبهٔ کتابخانه‌ها که بازده این پمپ را در هر دبی می‌دهد. چند پمپ می‌توانند از یک منحنی استفاده کنند، و ویرایش آن در آنجا همهٔ آن‌ها را تغییر می‌دهد. این پمپ فقط ارجاع را نگه می‌دارد؛ خود نقطه‌ها در کتابخانه‌ها، منحنی‌ها خوانده و ویرایش می‌شوند.';
// **THE STRINGS EVERY CURVE CONTROL SHARES** (Task 586). One chooser serves a pump's head curve, a
// pump's efficiency curve and a valve's head-loss curve, so its fixed entries are keyed once.
$ec_lang['lpn_curve_none']='هیچ منحنی‌ای برگزیده نشده';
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
$ec_lang['lpn_curve_kind_head']='هد پمپ';
$ec_lang['lpn_curve_kind_effic']='بازده پمپ';
$ec_lang['lpn_curve_kind_volume']='حجم تانک';
$ec_lang['lpn_curve_kind_headloss']='افت هد شیر';
// **NOT A FIFTH KIND.** A curve whose file states no type comment and which nothing references, so
// there is nothing to state. It is never offered as a choice; it is only shown, already selected,
// on a curve in that state, so it can be seen and changed.
$ec_lang['lpn_curve_kind_generic']='نوع بیان نشده';
// A volume curve's second column. It has no unit family on this page and is carried as the file's
// own number, so the heading names the quantity and no unit.
$ec_lang['lpn_curve_volume_col']='حجم';
$ec_lang['lpn_pump_effic_col']='بازده';
// The pump's own efficiency curve, editable since Task 585. Growable where the head curve's table
// is three fixed rows, because this page FITS a head curve from at most three points while EPANET
// reads an efficiency curve directly: truncating an imported five-point curve would be rewriting
// numbers that are the user's.
$ec_lang['lpn_pump_effic_global']='برای این پمپ منحنی بازده‌ای برگزیده نشده، پس با بازدهٔ تعیین‌شده برای کل شبکه، {percent}، کار می‌کند.';
$ec_lang['lpn_pump_effic_unstated']='این پمپ به یک منحنی بازده به‌نام {name} ارجاع می‌دهد که چیزی در این پروژه آن را تعریف نمی‌کند، پس با بازدهٔ تنظیم‌شده برای کل شبکه، {percent}، کار می‌کند.';
// Persistent mode-hint line (Task 146.01 follow-up, 2026-07-30): whole sentences, not composed
// from a "Mode:" prefix + the tool's own label, per CLAUDE.md's concept-level label reuse rule --
// word order/grammar around a mode name varies by language, so each mode gets its own full string.
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_select']='حالت: انتخاب. برای دیدن یا تغییر یک المان، یک برچسب یا یک متن، آن را انتخاب کنید. برای جابه‌جا کردن یک گره، یک برچسب یا یک متن بکشید. برای افزودن یا حذف خم‌های یک لوله از ابزار رأس‌ها استفاده کنید.';
$ec_lang['lpn_mode_delete']='حالت: حذف. برای حذف یک المان، روی آن در نقشه کلیک کنید.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_vertices']='حالت: رأس‌ها. رأس‌های هر لوله به‌صورت دستگیره‌های مربعی کوچک نشان داده می‌شوند. برای افزودن یک رأس، نقطه‌ای را روی یک لوله مشخص کنید، برای حذف آن یک دستگیره را انتخاب کنید، یا برای جابه‌جایی آن یک دستگیره را بکشید. در این حالت چیز دیگری روی نقشه قابل تغییر نیست.';
$ec_lang['lpn_mode_zoom_window']='حالت: بزرگ‌نمایی پنجره‌ای. دو گوشهٔ مقابل یک کادر را روی نقشه مشخص کنید، یا یکی را بکشید، تا روی آن بزرگ‌نمایی شود.';
// One-shot notice when the Delete key is pressed with nothing picked (Task 415). It has to name the
// gesture, because the whole point of the change is that the order is now subject, then verb.
$ec_lang['lpn_select_first']='چیزی انتخاب نشده است. نخست یک المان را روی نقشه انتخاب کنید، سپس Delete را بزنید.';
$ec_lang['lpn_mode_add_junction']='حالت: افزودن گره. برای قرار دادن یک گره، مکانی را روی نقشه مشخص کنید. برای تغییر یا جابه‌جایی المان‌ها، برچسب‌ها و متن‌ها به حالت انتخاب بروید.';
$ec_lang['lpn_mode_add_reservoir']='حالت: افزودن مخزن. برای قرار دادن یک مخزن، مکانی را روی نقشه مشخص کنید. برای تغییر یا جابه‌جایی المان‌ها، برچسب‌ها و متن‌ها به حالت انتخاب بروید.';
$ec_lang['lpn_mode_add_tank']='حالت: افزودن تانک. برای قرار دادن یک تانک، مکانی را روی نقشه مشخص کنید. برای تغییر یا جابه‌جایی المان‌ها، برچسب‌ها و متن‌ها به حالت انتخاب بروید.';
$ec_lang['lpn_mode_add_pipe']='حالت: افزودن لوله. گرهٔ آغاز و سپس گرهٔ پایان را انتخاب کنید تا به هم وصل شوند. برای خم کردن خط، نقطه‌هایی را در فضای باز میان آن‌ها مشخص کنید، یا برای شروع دوباره Escape را بزنید. برای تغییر یا جابه‌جایی المان‌ها، برچسب‌ها و متن‌ها به حالت انتخاب بروید.';
$ec_lang['lpn_mode_add_pump']='حالت: افزودن پمپ. گرهٔ آغاز و سپس گرهٔ پایان را انتخاب کنید تا به هم وصل شوند. برای خم کردن خط، نقطه‌هایی را در فضای باز میان آن‌ها مشخص کنید، یا برای شروع دوباره Escape را بزنید. برای تغییر یا جابه‌جایی المان‌ها، برچسب‌ها و متن‌ها به حالت انتخاب بروید.';
$ec_lang['lpn_mode_add_valve']='حالت: افزودن شیر. گرهٔ آغاز و سپس گرهٔ پایان را انتخاب کنید تا به هم وصل شوند. برای خم کردن خط، نقطه‌هایی را در فضای باز میان آن‌ها مشخص کنید، یا برای شروع دوباره Escape را بزنید. برای تغییر یا جابه‌جایی المان‌ها، برچسب‌ها و متن‌ها به حالت انتخاب بروید.';
// Text was wrong (Tom, 2026-07-30): "click a node first to anchor it there" implied a two-click
// sequence (click node, THEN click to place), but placing near a node anchors it in that ONE click.
$ec_lang['lpn_mode_add_text']='حالت: افزودن متن. برای قرار دادن یک متن، مکانی را روی نقشه مشخص کنید. برای متصل کردن متن به یک گره، مکانی نزدیک آن گره مشخص کنید. برای تغییر یا جابه‌جایی المان‌ها، برچسب‌ها و متن‌ها به حالت انتخاب بروید.';
$ec_lang['lpn_mode_add_chain']='حالت: زنجیرهٔ گره و لوله. برای افزودن یک گره، نقطه‌ای را روی نقشه مشخص کنید، سپس برای افزودن یک لوله و یک گره، هر نقطهٔ بعدی را مشخص کنید. برای ادامه از یک گرهٔ موجود، آن گره را مشخص کنید. برای پایان دادن به زنجیره، Escape را بزنید. برای تغییر یا جابه‌جایی المان‌ها، برچسب‌ها و متن‌ها به حالت انتخاب بروید.';
$ec_lang['lpn_mode_add_shape']='حالت: افزودن شکل. هر نقطه را مشخص کنید. برای پایان دادن، آخرین نقطه را دوباره مشخص کنید یا Enter را بزنید؛ برای بستن یک چندضلعی، نقطهٔ نخست را مشخص کنید.';
// Toolbar button tips (Tom, 2026-07-30): hover/tap explanations on the two buttons a new user is
// most likely to miss the point of -- that Select is what you use to edit/move things, and that a
// label itself can be dragged. Both economize on translation for later, per CLAUDE.md's tip-only
// whole-label-wrap convention -- the button itself is already the click target (no separate "?"
// glyph needed), so the tip goes straight on the button as a title, matched to the .ec-help class.
$ec_lang['lpn_tip_select']='از این حالت برای انتخاب، جابه‌جایی و کشیدن المان‌ها و متن‌ها روی نقشه، یا پن کردن نقشه استفاده کنید. این حالت پیش‌فرض است. یک بار Esc را بزنید تا کار در حال انجام لغو شود؛ دوباره Esc را بزنید تا انتخاب پاک شود.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_method_switch_confirm']='تغییر روش اصطکاک، عددهای زبری را که از پیش روی لوله‌ها وارد شده‌اند تغییر نمی‌دهد، و زبری یک روش برای روش دیگر بی‌معنی است. پس از این، همهٔ لوله‌ها را بررسی کنید. با این حال تغییر داده شود؟';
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
$ec_lang['lpn_field_closed']='بسته';
$ec_lang['lpn_field_closed_tip']='این لوله را ببندید تا هیچ آبی از آن عبور نکند. لوله روی نقشه باقی می‌ماند و همهٔ اعدادش را نگه می‌دارد، و می‌توانید هر زمان دوباره آن را باز کنید.';
$ec_lang['lpn_field_x']='X';
$ec_lang['lpn_field_y']='Y';
// A geographic project's coordinates (Task 145). The SAME two rows as X and Y, in the vocabulary
// that project uses -- longitude is the x one and latitude the y one, which is the opposite order
// from the "lat, long" a person says out loud.
$ec_lang['lpn_field_lon']='طول جغرافیایی';
$ec_lang['lpn_field_lat']='عرض جغرافیایی';
// The two axes of a projected coordinate system, named as a surveyor names them. Read in PUBLIC
// order, northing first, which is the same order the latitude above is read in.
$ec_lang['lpn_field_northing']='شمالی';
$ec_lang['lpn_field_easting']='شرقی';
// layout: status strip. The one-line readout at the bottom of the map, where the full words
// spend most of the line. A surveyor reads these off a single letter; use your language's own.
$ec_lang['lpn_field_northing_abbr']='ش';
$ec_lang['lpn_field_easting_abbr']='ع';
// layout: table heading, the Vertices column's order hint "(Lat/Lon|Lat/Lon|...)" (Tom, 2026-09-28).
// The short forms of Latitude and Longitude above, in a narrow column heading; use your language's
// own customary abbreviation.
$ec_lang['lpn_field_lat_abbr']='عرض';
$ec_lang['lpn_field_lon_abbr']='طول';
// Task 674: the coordinate rows on a node are typeable, so the six axis names above now label an
// INPUT as well as a readout. One tip for both boxes, because one sentence is true of both, and it
// states the thing a reader cannot see: a position is shared by every scenario, exactly as it is
// when the node is dragged.
$ec_lang['lpn_field_coord_tip']='یک مکان مختصاتی تایپ کنید تا این گره دقیقاً در آن جای‌گذاری شود. در یک سناریو، این مکان فقط در همان سناریو اعمال می‌شود، درست مانند کشیدن آن؛ در پایه، گره را همه‌جا جای‌گذاری می‌کند.';
// Refused, and it says what the range is. Only a geographic project has one: Web Mercator has no
// finite y at the poles, so a latitude past the cut-off would put the node nowhere at all.
$ec_lang['lpn_coord_off_world']='آن بیرون از نقشه است. عرض جغرافیایی Pseudo Mercator از -85.05 تا 85.05 و طول جغرافیایی از -180 تا 180 است.';
$ec_lang['lpn_field_text_size']='ضریب اندازه';
// **SHOW AT ALL ZOOM LEVELS** (Task 705). A Text object is authored content, so it ships exempt
// from the labeling threshold and this switch is how a note is made to fade out with the generated
// labels instead. Unticking it is the only way a Text object has ever hidden because of the zoom.
$ec_lang['lpn_field_text_all_zoom']='نمایش در همهٔ سطوح بزرگ‌نمایی';
$ec_lang['lpn_field_text_all_zoom_tip']='این متن را هر قدر هم کوچک‌نمایی کنید روی ترسیم نگه دارید. علامتش را بردارید تا وقتی نما از آستانهٔ برچسب‌گذاری تعیین‌شده در نقشه و صفحه پهن‌تر شد، متن با دیگر برچسب‌ها پنهان شود.';
$ec_lang['lpn_tool_labels']='برچسب‌ها';
$ec_lang['lpn_labels_heading_node']='برچسب‌های گره';
$ec_lang['lpn_labels_heading_link']='برچسب‌های اتصال';
// "Apply to all" beside each ID prefix (ROADMAP Task 345): an ID prefix normally governs only the assets
// you draw from now on, and this is the way to say "I meant the ones already here". {n} and
// {skipped} are whole numbers; {prefix} is the text the user typed.
$ec_lang['lpn_settings_apply_to_all']='اعمال بر همه';
$ec_lang['lpn_settings_apply_to_all_tip']='در هر المان از این نوع که از پیش ترسیم شده، پیشوند شناسه با این متن جایگزین می‌شود. هر یک عدد انتهای شناسهٔ خود را نگه می‌دارد. شناسه‌ای که به عدد ختم نشود تغییر نمی‌کند.';
$ec_lang['lpn_confirm_apply_prefix']='نام {n} المان چنان تغییر کند که شناسه‌هایشان با {prefix} آغاز شود؟ هر کدام عدد انتهای شناسهٔ خود را نگه می‌دارد.';
$ec_lang['lpn_prefix_applied']='المان‌های تغییرنام‌یافته: {n}. المان‌های بدون تغییر: {skipped}.';
$ec_lang['lpn_labels_suffix_gradient_tip']='متنی که پس از گرادیان افت هد در برچسب‌های نقشه افزوده می‌شود. اینجا نشانهٔ درصد تایپ نکنید. وقتی واحدها درصدند، خودش افزوده می‌شود.';
$ec_lang['lpn_labels_separator']='متن میان مقادیر';
$ec_lang['lpn_labels_separator_tip']='متن میان یک ویژگی و ویژگی بعدی روی یک برچسب. به‌طور پیش‌فرض یک فاصله.';
// The Drop column in the Labels box (ROADMAP Task 397; inverted by Task 445). Both tips say "1 is
// dropped first", because that one sentence is what the two columns share; what differs is WHAT the
// number orders, and each tip says which. Kept plain and short: these sit on a small box in a
// crowded row. 'lpn_labels_priority' is the term of art and is used only inside the two tips now --
// the column itself is headed by the word below.
$ec_lang['lpn_labels_priority']='ترتیب حذف';
// Edited by TGH 2026-09-07
// NAMES ALL THREE RULES, because they are not settable and so the tip is the only place a user can
// learn them (Tom, 2026-08-16). His own draft of this sentence said "lowest flow"; a flow is a link
// value and this box is on a node row, so it reads as demand here.
// Edited by TGH 2026-09-07
$ec_lang['lpn_labels_priority_node_tip']='ترتیبی که در آن، هنگامی که یک برچسب جا نمی‌شود، مقدارها کنار گذاشته می‌شوند. مقداری که شمارهٔ 1 دارد نخست کنار گذاشته می‌شود. وقتی فقط یک مقدار مانده و دو برچسب هنوز هم‌پوشانی دارند، یکی از آن‌ها پنهان می‌شود: آنکه مصرف کمتری دارد، فشارش به میانهٔ بازه نزدیک‌تر است، یا ترازش یا هدش به گره‌های همسایه‌اش شبیه‌تر است.';
// Column headings for the Labels box rows. Short because they sit over boxes 3.5 to 4.5 em wide, and
// the row's own field name is the wide column beside them.
$ec_lang['lpn_labels_col_before']='پیش';
$ec_lang['lpn_labels_col_after']='پس';
$ec_lang['lpn_labels_col_decimals']='اعشار';
// ---- R-326..R-334 (2026-09-26): Show order, Use units, the customer Drop column, the new rows ----
// "Show" heads the Show order column beside Drop (Tom, R-329: "I don't like that ID needs to
// display first, but also may need to drop first."). As short as "Drop" and for the same reason:
// it heads a box about three characters wide, and its tip carries the whole meaning.
$ec_lang['lpn_labels_show_tip']='ترتیبی که در آن مقادیر روی یک برچسب ظاهر می‌شوند. مقدار شمارهٔ 1 نخست می‌آید: در بالای یک برچسب پشته‌ای، و در آغاز یک برچسب یک‌خطی.';
// Tom's own words for the control (R-331: "a code or a toggle to 'Use units' for the After string").
// It heads a narrow column and names each row's tick box.
$ec_lang['lpn_labels_use_units']='استفاده از واحدها';
$ec_lang['lpn_labels_use_units_tip']='علامت بزنید تا واحد در جعبهٔ «پس» و روی برچسب نشان داده شود، و همگام با تغییر واحدها بماند. علامت را بردارید تا متن «پس» دلخواه خودتان را تایپ کنید.';
// EPANET's own name for a link's starting state, beside the Status row, which is the run's answer.
$ec_lang['lpn_labels_init_status']='وضعیت آغازین';
// The Symbology index, reworked (Tom, R-333: "Node labels, Node colors, Link labels, Link colors,
// Customer"). The two label entries reuse lpn_labels_heading_node/_link.
$ec_lang['lpn_settings_sym_node_colors']='رنگ‌های گره';
$ec_lang['lpn_settings_sym_link_colors']='رنگ‌های اتصال';
$ec_lang['lpn_field_id']='شناسه';
$ec_lang['lpn_backdrop_menu']='تصویر پس‌زمینه…';
$ec_lang['lpn_backdrop_add']='افزودن';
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
$ec_lang['lpn_backdrop_scale']='مقیاس‌گذاری با انتخاب';
$ec_lang['lpn_backdrop_scale_entry']='مقیاس‌گذاری با فایل مرجع‌گذاری یا اندازه هر پیکسل روی نقشه';
// Scale FROM CURRENT, about a picked point (Tom, 2026-08-16). The relative sibling of the two
// absolute scale commands above: it changes the size by a factor and holds one point still, which
// is what the last stage of fitting an aerial photograph actually needs.
$ec_lang['lpn_backdrop_scale_from']='مقیاس‌گذاری از اندازهٔ فعلی، حول نقطه‌ای که انتخاب می‌کنید';
$ec_lang['lpn_backdrop_scale_from_prompt1']='نقطه‌ای از تصویر پس‌زمینه را که باید همان‌جا بماند مشخص کنید.';
$ec_lang['lpn_backdrop_scale_from_prompt2']='از اندازهٔ فعلی مقیاس‌گذاری کنید. عدد 1 اندازه را همان نگه می‌دارد، 1.1 آن را 10% بزرگ‌تر می‌کند، 0.9 آن را 10% کوچک‌تر می‌کند.';
$ec_lang['lpn_backdrop_scale_entry_prompt']='اندازه یک پیکسل روی نقشه را وارد کنید، یا کل محتوای فایل مرجع‌گذاری تصویر را اینجا جای‌گذاری کنید';
$ec_lang['lpn_backdrop_scale_entry_bad']='یک عدد برای اندازهٔ یک پیکسل روی نقشه وارد کنید، یا هر شش سطر یک فایل جهانی را جای‌گذاری کنید.';
$ec_lang['lpn_backdrop_wld_bad']='این فایل مرجع‌گذاری، تصویر را می‌چرخاند، آینه می‌کند یا به‌طور نامتقارن می‌کشد. نقشه فقط می‌تواند تصویر را جابه‌جا کند و آن را به یک نسبت یکسان در هر دو جهت تغییر اندازه دهد، بنابراین این فایل استفاده نشد.';
$ec_lang['lpn_backdrop_unreadable']='مرورگر شما نمی‌تواند این تصویر را نشان دهد. آن را با قالب PNG یا JPEG ذخیره کنید و دوباره اضافه کنید.';
$ec_lang['lpn_backdrop_position']='جابه‌جایی';
$ec_lang['lpn_backdrop_remove']='حذف';
$ec_lang['lpn_backdrop_remove_confirm']='تصویر پس‌زمینه حذف شود؟';
// **THE WORLD MAP BEHIND A GRID DRAWING** (Task 646). Tom's own sentence is the tip, because the
// point of these rows is that the project's own numbers are untouched, which is the whole of what
// separates this from the placement wizard that converts a project.
// **ONE ROW WITH A SUBMENU, BUILT TO MATCH Background image** (Tom, 2026-09-18: *"Change Map,
// Custom georeference to Map, World map... (to be parallel with Background image). And can it have
// a submenu with Attach (at top), Move, Scale by picking, Scale from the current size..., Detach,
// similar to the Background map submenu."*). The two rows this replaces named the WIZARD and named
// the UNDOING of it, which is a pair of commands rather than a thing; a picture behind the drawing
// and a map behind the drawing are the same kind of thing to a reader, so they read the same way.
$ec_lang['lpn_map_attach_menu']='نقشهٔ جهان…';
$ec_lang['lpn_map_attach_tip']='نقشهٔ جهان را بدون هیچ تغییر دیگری به این پروژه متصل می‌کند.';
$ec_lang['lpn_map_attach_add']='اتصال';
$ec_lang['lpn_map_attach_readjust']='تنظیم دوباره';
$ec_lang['lpn_map_attach_readjust_tip']='بازگشت به گام 2 از روند اتصال نقشه.';
$ec_lang['lpn_map_attach_scale_from']='مقیاس‌دهی از اندازهٔ کنونی…';
$ec_lang['lpn_map_attach_scale_from_prompt']='نقشه را از اندازهٔ کنونی‌اش، حول میانهٔ ترسیم شما، مقیاس‌دهی کنید. 1 آن را بی‌تغییر نگه می‌دارد، 1.1 آن را 10٪ بزرگ‌تر، و 0.9 آن را 10٪ کوچک‌تر می‌کند.';
$ec_lang['lpn_map_attach_scale_from_bad']='یک عدد منفرد بزرگ‌تر از صفر وارد کنید.';
$ec_lang['lpn_map_attach_scale_from_done']='اندازهٔ نقشه تغییر کرد، و ترسیم شما و هر مختصات در آن دقیقاً همان‌طور که بود باقی ماند.';
$ec_lang['lpn_map_attach_none']='هنوز نقشهٔ جهانی به این پروژه متصل نیست. نخست از نقشه، نقشهٔ جهان، اتصال استفاده کنید.';
$ec_lang['lpn_map_attach_remove']='جدا کردن';
$ec_lang['lpn_map_attach_remove_tip']='نقشهٔ جهان را جدا می‌کند. بر شبکه اثری ندارد.';
$ec_lang['lpn_map_attach_done']='نقشهٔ جهان اکنون پشت ترسیم نمایش داده می‌شود، و پروژه تغییر نکرده است. برای برداشتن آن از نقشه، نقشهٔ جهان، جدا کردن استفاده کنید.';
// Edited by TGH 2026-10-07
$ec_lang['lpn_map_attach_removed']='نقشهٔ جهان جدا شد، و شبکه بی‌تأثیر ماند.';
// **THE CUSTOM GEOREFERENCE WIZARD, IN TOM'S OWN THREE STEPS** (2026-09-18, and
// dev/tom-coordinate-vocabulary-2026-09-16.md). Georeferencing here means attaching the world map,
// never converting a coordinate, so every sentence below says what stays still as well as what
// moves: the drawing does not move, the ground does.
$ec_lang['lpn_mapgeo_intro']='ترسیم روی نقشهٔ کل جهان است، در اقیانوس، در عرض صفر و طول صفر جغرافیایی. نخست مکان پروژه را بیابید: نقشهٔ پشت ترسیم را پن و زوم کنید، نام مکانی را جست‌وجو کنید، یا عرض و طول جغرافیایی وارد کنید. خود ترسیم جابه‌جا نمی‌شود.';
$ec_lang['lpn_mapgeo_step1']='گام 1 از 2: مکان پروژه را بیابید';
$ec_lang['lpn_mapgeo_step2']='گام 2 از 2: نقشهٔ پشت ترسیم خود را جا بیندازید';
$ec_lang['lpn_mapgeo_hint1']='نقشهٔ پشت ترسیم را پن و زوم کنید، یا مکانی را جست‌وجو کنید، یا عرض و طول جغرافیایی وارد کنید. سپس «جای‌گذاری تقریبی» را بزنید.';
$ec_lang['lpn_mapgeo_readjust_intro']='ترسیم شما همان‌جایی است که آخرین بار گذاشتید. برای انتقال آن به جای دیگر، نقشهٔ پشت ترسیم را پن و زوم کنید، نام مکانی را جست‌وجو کنید، یا عرض و طول جغرافیایی وارد کنید. خود ترسیم جابه‌جا نمی‌شود.';
$ec_lang['lpn_mapgeo_hint2']='در هر جا بکشید تا نقشه زیر ترسیم شما بلغزد. ترسیم شما و هر مختصات در آن دقیقاً همان‌جا که هستند می‌مانند. وقتی نقشه درست بود، «اینجا جای‌گذاری جغرافیایی کن» را بزنید.';
$ec_lang['lpn_mapgeo_gestures']='بزرگ‌نمایی ترسیم و نقشه را با هم جابه‌جا می‌کند، تا نشان دهد چقدر خوب بر هم منطبق‌اند. کشیدن فقط نقشه را جابه‌جا می‌کند.';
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
$ec_lang['lpn_mapgeo_dial_turn']='چرخاندن نقشه';
$ec_lang['lpn_mapgeo_dial_turn_read']='{d} درجه';
$ec_lang['lpn_mapgeo_dial_size']='اندازهٔ نقشه';
$ec_lang['lpn_mapgeo_dial_size_read']='{f} برابر';
$ec_lang['lpn_mapgeo_dial_help']='دو نوار را بلغزانید، یا در جعبه‌های بالای آن‌ها عدد وارد کنید، تا نقشه را بزرگ‌تر یا کوچک‌تر کنید و بچرخانید. میانهٔ هر نوار برازش گام 1 را نگه می‌دارد، پس اندازهٔ 1 و چرخش 0 یعنی بدون تغییر. کلیدهای جهت‌دار روی هر دو کار می‌کنند.';
$ec_lang['lpn_mapgeo_place']='جای‌گذاری تقریبی';
$ec_lang['lpn_mapgeo_finish']='اینجا جای‌گذاری جغرافیایی کن';
$ec_lang['lpn_mapgeo_cancelled']='نقشهٔ جهان به موقعیت پیشین خود بازگردانده شد، و ترسیم جابه‌جا نشد.';
$ec_lang['lpn_mapgeo_locked']='پیش از جابه‌جایی میان پروژه‌ها یا ذخیره، با دکمهٔ «اینجا جای‌گذاری جغرافیایی کن» کار را پایان دهید، یا Cancel را بزنید. نقشهٔ جهان هنوز در حال جای‌گذاری است.';
$ec_lang['lpn_backdrop_scale_prompt1']='دو نقطه را روی تصویر پس‌زمینه مشخص کنید، مانند دو سر یک مقیاس خطی. سپس فاصلهٔ واقعی میان آن‌ها را وارد کنید.';
$ec_lang['lpn_backdrop_scale_prompt2']='فاصله واقعی میان دو نقطه';
// Tom's own wording, 2026-08-16. "Base point" is the drafting term and it is what the second step
// then has a destination FOR; "any point on the background image" did not say that the two steps are
// one move. The second names the panel it is about to show, so the alert and the panel read as one
// step rather than two.
$ec_lang['lpn_backdrop_position_prompt1']='نقطهٔ مبنا (روی تصویر) را برای جابه‌جایی مشخص کنید.';
$ec_lang['lpn_backdrop_position_prompt2']='روش نقطهٔ مقصد را برگزینید، سپس ادامه را بزنید.';
// The standing "you are in the middle of something" bar, shown while a background-image scale or
// move is waiting for a click. It carries the only visible way out of that state.
$ec_lang['lpn_backdrop_busy']='در حال تنظیم تصویر پس‌زمینه.';
$ec_lang['lpn_backdrop_target_label']='آن نقطه را به اینجا ببر:';
$ec_lang['lpn_backdrop_target_node']='یک گره';
$ec_lang['lpn_backdrop_target_free']='هر نقطه‌ای روی نقشه';
$ec_lang['lpn_backdrop_target_coords']='مختصاتی که وارد می‌کنید';
$ec_lang['lpn_backdrop_coords_prompt']='X,Y جایی را که آن نقطه باید به آن برود وارد کنید';
$ec_lang['lpn_backdrop_continue']='ادامه';
// "Settings" rather than Tools -> Options (Windows) or Preferences (Mac): nobody has ever settled
// this one, and of the three, Settings is the word a person is most likely to look for first.
// One key for the toolbar button, the Project menu row and the Settings box's own title (Task 699).
$ec_lang['lpn_tool_settings']='تنظیمات';
$ec_lang['lpn_settings_show_titles']='نمایش عنوان‌های صفحه';
// Edited by TGH 2026-09-07
// The link that rides on the headings themselves (Tom's 2026-09-08 worklist). It throws the switch AND opens the
// box at the row that holds it, so the way back is learned in the same gesture.
$ec_lang['lpn_hide_titles']='پنهان‌کردن این عنوان‌ها';
// The Settings row that turns the selection bubble back on. Its sibling checkbox lives in the
// bubble and reads 'Show this'; this one has to name what it is talking about.
$ec_lang['lpn_settings_area_hint']='نمایش راهنمای انتخاب';
$ec_lang['lpn_settings_area_hint_tip']='هنگام انتخاب یک ناحیه، راهنمای گام بعدی را روی نقشه نشان بده.';
$ec_lang['lpn_settings_hover_card']='نمایش همهٔ ویژگی‌ها هنگام قرار گرفتن اشاره‌گر';
$ec_lang['lpn_settings_hover_card_tip']='اشاره‌گر را روی یک گره، اتصال یا مشترک نگه دارید تا همهٔ ویژگی‌های آن را همان‌گونه که در تنظیمات مشخص شده است ببینید، در هر مقیاس، چه برچسب روی نقشه جا شود چه نشود. این تنظیم برای این مرورگر است، نه برای پروژه.';
// Task 805 (Tom, 2026-10-15, R-396: "It would be good to be able to hide the amber override
// indicators from the map. Maybe a Map, Clean map button is a good idea after all"). The rings'
// own switch, in Settings, Map and page, Page; and the Map menu row that hides them with the
// controls over the drawing. Both are browser settings.
$ec_lang['lpn_settings_override_marks']='نمایش نشانگرهای مقدار اختصاصی روی نقشه';
$ec_lang['lpn_settings_override_marks_tip']='حلقهٔ کهربایی را روی المانی که در سناریوی باز مقدار اختصاصی دارد، و حلقهٔ خاکستری خط‌چین را روی المانی که یکی را به ارث می‌برد نشان می‌دهد. پنل جدول‌ها در هر دو حالت مقدارهای اختصاصی را نشانه‌گذاری می‌کند. نقشه، نقشهٔ تمیز تا وقتی علامت‌دار است حلقه‌ها را پنهان می‌کند. این تنظیم برای این مرورگر است، نه برای پروژه.';
$ec_lang['lpn_clean_map']='نقشهٔ تمیز';
$ec_lang['lpn_clean_map_tip']='علامت‌دار: دکمه‌های بزرگ‌نمایی، دکمهٔ نقشهٔ خیابان‌ها و ماهواره، خط حالت، پیام‌ها و دکمهٔ پیام‌ها، دکمهٔ بازخورد و حلقه‌های مقدار اختصاصی پنهان‌اند. بدون علامت: نشان داده می‌شوند. فقط پیامی که می‌گوید یک اجرا پاسخی نداد روی نقشه می‌ماند. پیام‌های پنهان همچنان نگه داشته می‌شوند، و وقتی این علامت برداشته شود پیام‌ها دوباره آن‌ها را نشان می‌دهد. این تنظیم برای این مرورگر است، نه برای پروژه.';
$ec_lang['lpn_settings_theme']='زمینه';
$ec_lang['lpn_settings_theme_tip']='ظاهر صفحه را برگزینید: رنگ‌ها و، در برخی زمینه‌ها، شکل‌ها و حروف آن. هر کارت زمینه را پیش از برگزیدن روی همین صفحه نشان می‌دهد. سیستم تنظیم دستگاه را دنبال می‌کند. روی صفحه، نقشه نیز زمینه را دنبال می‌کند؛ صفحه‌های چاپی، تصویرهای صفحه و فایل‌های برون‌بری‌شده همیشه با روشن ترسیم می‌شوند. این تنظیم برای این مرورگر است، نه برای پروژه.';
$ec_lang['lpn_theme_system']='سیستم';
$ec_lang['lpn_theme_light']='روشن';
$ec_lang['lpn_theme_dark']='تیره';
$ec_lang['lpn_settings_id_prefixes']='پیشوندهای شناسه';
// NEVER "Starting values" (Tom, 2026-08-19: "The problem is that it's misleading"). These are what
// a NEW asset is created with; "starting" reads as the initial condition of a run, which on a
// page that now has a duration and a clock is a different thing entirely -- and a tank really does
// have one. The heading is the bare word because it sits inside the "New assets" section; the
// three push strings below it stopped saying "starting values" in sprint 438's Wave 0, which found
// them still carrying the rejected wording.
$ec_lang['lpn_settings_defaults']='مقادیر ایجاد';
$ec_lang['lpn_settings_defaults_note']='برای المان‌هایی که از این پس می‌سازید استفاده می‌شود. المان‌های موجود تغییر نمی‌کنند.';
$ec_lang['lpn_settings_push_note']='فقط ویژگی‌هایی که برچسب‌شان اکنون نمایش داده می‌شود اعمال می‌شوند.';
$ec_lang['lpn_settings_push_btn']='اعمال این مقادیر المان‌های تازه به هر المان موجود';
$ec_lang['lpn_push_confirm']='این ویژگی‌ها روی هر المان موجود با مقدارهایی که اکنون برای المان‌های تازه تنظیم شده جایگزین شوند؟ مقدارهایی که وارد کرده‌اید بازنویسی می‌شوند. این کار قابل واگرد است.';
$ec_lang['lpn_push_properties']='ویژگی‌ها:';
$ec_lang['lpn_push_assets']='گره‌ها و لوله‌ها:';
$ec_lang['lpn_push_none_displayed']='اکنون هیچ مقدار آغازینی به‌صورت برچسب نمایش داده نمی‌شود، پس چیزی برای اعمال نیست. برچسب‌های ویژگی‌های دلخواه را در پنل برچسب‌ها روشن کنید، سپس دوباره تلاش کنید.';
$ec_lang['lpn_push_nothing']='هیچ المان موجودی هیچ‌کدام از ویژگی‌های اعمال‌شونده را ندارد.';
$ec_lang['lpn_push_no_change']='هر المان از پیش این مقادیر را دارد، پس چیزی تغییر نمی‌کند.';
// ---- Custom properties (ROADMAP Task 636) ----
// A field the user invents, designed one row at a time in Settings > Assets, and then carried by
// every asset kind the row applies to. The key a document stores is ALWAYS namespaced, so a custom
// property can never collide with a built-in field; the visible key is what the reader types and
// the prefix is added for them.
$ec_lang['lpn_settings_custom_props']='ویژگی‌های سفارشی';
// **THE HEADING'S OWN TIP, AND IT IS TOM'S SENTENCE** (2026-09-13, revision 1 of eleven): it says
// what a custom property is FOR and that it behaves like every other property, which is the whole
// of what a reader needs before opening the design table.
$ec_lang['lpn_settings_custom_props_note']='ویژگی‌های تعریف‌شده توسط کاربر. مانند همهٔ ویژگی‌های دیگر همراه پروژه و سناریوها ذخیره می‌شوند.';
$ec_lang['lpn_cp_design']='طراحی';
$ec_lang['lpn_cp_design_tip']='یک ردیف برای هر ویژگی سفارشی، و هر ردیف با باز شدن این‌ها را نشان می‌دهد: کلید، برچسب، اعمال‌شونده بر، اعتبارسنجی به‌صورت، اجازه یا محدودیت، فیلد نویسه‌هایی که آن انتخاب نام می‌برد، حد پایین طول، حد بالای طول، حد پایین، حد بالا.';
$ec_lang['lpn_cp_add']='افزودن ویژگی سفارشی';
$ec_lang['lpn_cp_add_tip']='یک ردیف به جدول طراحی می‌افزاید و آن را برای ویرایش باز می‌کند.';
$ec_lang['lpn_cp_remove_tip']='این ویژگی را از فهرست ویژگی‌های سفارشی حذف می‌کند. مقدارهایی که از پیش روی المان‌ها وارد شده‌اند در پروژه می‌مانند، و اگر ویژگی‌ای با همان کلید دوباره تعریف شود بازمی‌گردند.';
$ec_lang['lpn_cp_none']='هنوز هیچ ویژگی سفارشی طراحی نشده است.';
$ec_lang['lpn_cp_unnamed']='هنوز نام‌گذاری نشده';
// **EVERY COLUMN TIP LEADS WITH THE NAME OF ITS COLUMN** (Tom, 2026-09-13, revision 4). The heading
// above it is truncated to keep twenty rows readable at once, so the tip is the only place the
// full name of the column is ever written out.
$ec_lang['lpn_cp_key']='کلید';
$ec_lang['lpn_cp_key_tip']='کلید: یک ویژگی زیر این نام ذخیره می‌شود. فاصله مجاز نیست، و یک پیشوند برای شما افزوده می‌شود تا کلید شما هرگز با یک فیلد داخلی برخورد نکند.';
$ec_lang['lpn_cp_label']='برچسب';
$ec_lang['lpn_cp_label_tip']='برچسب: در جعبهٔ ویژگی‌ها، در یافتن و در سر ستون جدول نمایان می‌شود.';
$ec_lang['lpn_cp_applies']='اعمال‌شونده بر';
$ec_lang['lpn_cp_applies_tip']='اعمال‌شونده بر: فهرستی جدا‌شده با ویرگول از پیشوندهای شناسه برای المان‌هایی که از این ویژگی استفاده می‌کنند، مانند J,L,R.';
$ec_lang['lpn_cp_validate']='اعتبارسنجی به‌صورت';
$ec_lang['lpn_cp_validate_tip']='اعتبارسنجی به‌صورت: قالبی که یک مقدار معتبر باید داشته باشد. قاعده‌های حروف بزرگ و کوچک فقط برای الفبای انگلیسی اعمال می‌شوند. برای پذیرفتن هر مقداری «اعتبارسنجی نکن» را برگزینید.';
$ec_lang['lpn_cp_restrict']='این نویسه‌ها را محدود کن';
$ec_lang['lpn_cp_restrict_tip']='این نویسه‌ها را محدود کن:';
$ec_lang['lpn_cp_allow_tip']='فقط این نویسه‌ها مجاز شوند:';
$ec_lang['lpn_cp_characters_tip']='«@» یعنی هر حرف؛ «#» یعنی هر رقم عددی، و اگر «-»، «.» و «,» مجاز هستند باید جداگانه فهرست شوند؛ و هر نویسهٔ فاصله باید میان نویسه‌های دیگر باشد.';
$ec_lang['lpn_cp_restrict_mode']='اجازه یا محدودیت';
$ec_lang['lpn_cp_restrict_mode_tip']='اجازه یا محدودیت: نویسه‌های داده‌شده یا تنها نویسه‌هایی هستند که یک مقدار می‌تواند استفاده کند، یا نویسه‌هایی که نمی‌تواند.';
$ec_lang['lpn_cp_restrict_allow']='فقط این نویسه‌ها مجازند';
$ec_lang['lpn_cp_minlength']='حد پایین طول';
$ec_lang['lpn_cp_minlength_tip']='حد پایین طول: هر ورودی کوتاه‌تر نشانه‌گذاری می‌شود. از آن برای یافتن ورودی‌های خالی و ناقص استفاده کنید.';
$ec_lang['lpn_cp_length']='حد بالای طول';
$ec_lang['lpn_cp_length_tip']='حد بالای طول: هر ورودی بلندتر پرچم‌گذاری می‌شود.';
$ec_lang['lpn_cp_low']='حد پایین';
$ec_lang['lpn_cp_low_tip']='حد پایین: این کوچک‌ترین مقداری است که انتظار دارید. عددها به‌صورت عدد و متن به ترتیب الفبایی مقایسه می‌شوند.';
$ec_lang['lpn_cp_high']='حد بالا';
$ec_lang['lpn_cp_high_tip']='حد بالا: این بزرگ‌ترین مقداری است که انتظار دارید. عددها به‌صورت عدد و متن به ترتیب الفبایی مقایسه می‌شوند.';
$ec_lang['lpn_cp_val_none']='اعتبارسنجی نکن';
// **TWO NUMERIC TYPES, TOLD APART BY THE DECIMAL MARK** (Tom, 2026-09-13, revision 11: *"make
// Number into 'Number .', and add also a 'Number ,'"*). The separator is shown rather than named,
// so the option reads the same in every language this suite ships in.
$ec_lang['lpn_cp_val_number']='عدد .';
$ec_lang['lpn_cp_val_number_comma']='عدد ,';
$ec_lang['lpn_cp_val_integer']='عدد صحیح';
$ec_lang['lpn_cp_val_upper']='همه بزرگ';
$ec_lang['lpn_cp_val_camel']='camelCase';
$ec_lang['lpn_cp_val_pascal']='PascalCase';
$ec_lang['lpn_cp_val_snake']='snake_case';
$ec_lang['lpn_cp_val_hyphen']='hyphen-case';
// **A VALUE THAT BREAKS ITS OWN DESIGN IS FLAGGED AND KEPT** (Tom, 2026-09-13). Tightening a limit
// is a way of asking a question about the data, so nothing is ever cleared or refused: the value
// stays exactly as it was typed and says what is wrong with it.
$ec_lang['lpn_cp_flag']='{label}: {reason} مقدار دقیقاً همان‌گونه که وارد کرده‌اید نگه داشته می‌شود.';
$ec_lang['lpn_valwarn_diameter']='قطر یک لوله یا شیر معمولاً میان {min} و {max} {unit} است. عدد و واحد قطر را بررسی کنید.';
$ec_lang['lpn_valwarn_hw']='ضریب C هیزن-ویلیامز معمولاً میان {min} و {max} است. عددی بیرون از این بازه اغلب زبری‌ای است که برای روش اصطکاک دیگری در نظر گرفته شده.';
$ec_lang['lpn_valwarn_manning']='ضریب n مانینگ معمولاً میان {min} و {max} است. عددی بیرون از این بازه اغلب زبری‌ای است که برای روش اصطکاک دیگری در نظر گرفته شده.';
$ec_lang['lpn_valwarn_dw']='زبری دارسی-وایسباخ معمولاً بیشتر از 0 و حداکثر {max} {unit} است. عدد بزرگ‌تر اغلب یک C هیزن-ویلیامز یا یک n مانینگ است.';
$ec_lang['lpn_valwarn_positive']='EPANET در اینجا صفر یا عدد منفی را نمی‌پذیرد.';
$ec_lang['lpn_valwarn_negative']='EPANET در اینجا عدد منفی را نمی‌پذیرد.';
$ec_lang['lpn_valwarn_tank_levels']='EPANET این تانک را نمی‌پذیرد. کمترین عمق آب نباید از عمق آب بیشتر باشد، و عمق آب نباید از بیشترین عمق آب بیشتر باشد.';
$ec_lang['lpn_cp_bad_number']='این مقدار عددی نیست، چنان‌که این ویژگی می‌طلبد.';
$ec_lang['lpn_cp_bad_integer']='این مقدار یک عدد صحیح نیست، چنان‌که این ویژگی می‌طلبد.';
$ec_lang['lpn_cp_bad_case']='این مقدار همه‌بزرگ نیست، چنان‌که این ویژگی می‌طلبد.';
$ec_lang['lpn_cp_bad_chars']='این مقدار از نویسه‌ای استفاده می‌کند که این ویژگی اجازه نمی‌دهد.';
$ec_lang['lpn_cp_bad_space']='فاصله فقط بین نویسه‌های دیگر مجاز است.';
$ec_lang['lpn_cp_bad_minlength']='این مقدار کوتاه‌تر از حدی است که این ویژگی اجازه می‌دهد.';
$ec_lang['lpn_cp_bad_length']='این مقدار بلندتر از حدی است که این ویژگی اجازه می‌دهد.';
$ec_lang['lpn_cp_bad_low']='این مقدار پایین‌تر از حد پایین این ویژگی است.';
$ec_lang['lpn_cp_bad_high']='این مقدار بالاتر از حد بالای این ویژگی است.';
$ec_lang['lpn_cp_key_needed']='به این ویژگی سفارشی کلیدی بدون فاصله بدهید.';
$ec_lang['lpn_cp_key_taken']='ویژگی سفارشی دیگری از پیش از آن کلید استفاده می‌کند.';
// ---- Scenarios (ROADMAP Task 184) ----
// A project holds one drawing and a list of scenarios. Base is the drawing itself; every other
// scenario is nothing but a set of values of its own, laid over Base.
// "Own values", not "overrides": the readout sits in an 11px status strip beside the units, and the
// question it answers is how much of this scenario is its own rather than inherited.
$ec_lang['lpn_scenario_label']='سناریو';
$ec_lang['lpn_scenario_base']='پایه';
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
$ec_lang['lpn_scenario_overrides']='تعداد مقادیر اختصاصی';
// ROADMAP Task 512. The amber ring was designed, correct, and silent: two independent users read it
// as a stuck highlight they could not turn off. These two strings are the ring's own explanation and
// the readout's, so neither requires clicking the element to find out what is going on.
// {name} is the active scenario's display name -- the ring is a fact about WHICH SCENARIO is
// showing, not a state of the element, and naming the scenario is what makes that recoverable.
$ec_lang['lpn_scenario_mark_tip']='حلقهٔ کهربایی یعنی این المان در سناریوی {name} مقدار اختصاصی دارد.';
$ec_lang['lpn_scenario_mark_inh_tip']='حلقهٔ خاکستری خط‌چین یعنی سناریوی {name} برای این المان یک مقدار اختصاصی را از سناریو یا گزینهٔ جایگزین والد خود به ارث می‌برد.';
$ec_lang['lpn_scenario_overrides_tip']='هر مقدار اختصاصی روی نقشه با یک حلقهٔ کهربایی نشانه‌گذاری شده است. به {base} یا سناریوی والد دیگری بروید تا ترسیم را بدون آن‌ها ببینید.';
$ec_lang['lpn_scenario_menu']='سناریوها';
$ec_lang['lpn_scenario_tip']='مجموعه مقادیری که ترسیم اکنون نشان می‌دهد و صفحه اکنون حل می‌کند. برای تعویض سناریوها، یا افزودن، تغییر نام، یا حذف یکی از آن‌ها، کلیک کنید.';
$ec_lang['lpn_scenario_new']='سناریوی جدید…';
$ec_lang['lpn_scenario_new_name']='سناریوی {n}';
$ec_lang['lpn_scenario_prompt_name']='نامی برای این سناریو';
$ec_lang['lpn_scenario_rename']='تغییر نام سناریو…';
$ec_lang['lpn_scenario_delete']='حذف سناریو';
$ec_lang['lpn_scenario_delete_ask']='سناریوی {name} حذف شود؟ خود ترسیم تغییر نمی‌کند.';
$ec_lang['lpn_scenario_delete_goes']='مقادیر اختصاصی آن ({n}) با آن حذف می‌شوند.';
$ec_lang['lpn_scenario_delete_stays']='این گزینه‌های جایگزینی که از آن‌ها استفاده می‌کند در پروژه می‌مانند: {list}.';
$ec_lang['lpn_scenario_delete_has_children']='سناریوی {name} حذف نمی‌شود زیرا فرزند دارد: {list}. ابتدا آن‌ها را حذف کنید، یا به والد دیگری ببرید.';
// Edited by TGH 2026-09-07
// "Base scenario", not bare "Base" -- an ENGLISH fix, so this needs no _syn either. This is the one
// place the polysemy genuinely bites: here the word sits beside a NUMBER, in a field popup with no
// scenario dropdown nearby to frame it, which is exactly the reading that invites "base amount".
// The dropdown keeps the short name (lpn_scenario_base); only the exposed use is disambiguated.
// Same label-versus-sentence distinction that decided the eigenvalue fixes in sprint 316.
$ec_lang['lpn_scenario_deactivated']='{id} در {scenario} از شبکه کنار گذاشته شده است. در ترسیم و در سناریوهای دیگر می‌ماند.';
$ec_lang['lpn_scenario_delete_in_base']='برای حذف آن از ترسیم، آن را در سناریوی {base} حذف کنید.';
$ec_lang['lpn_scenario_only_deleted']='{id} حذف شد. فقط بخشی از {scenario} بود.';
$ec_lang['lpn_scenario_delete_blocked']='{id} حذف نشد، زیرا اتصال {link} به آن ختم می‌شود و آن اتصال بیرون از {scenario} نیز وجود دارد. برای حذف هر دو، آن‌ها را در سناریوی {base} حذف کنید.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_scenario_basic']='حالت پایه';
$ec_lang['lpn_scenario_basic_tip']='علامت‌دار: گزینه‌های جایگزین پنهان و خودکارند، هر سناریو مقادیر اختصاصی خود را به‌عنوان مقادیر خودش نشان می‌دهد، و همهٔ سناریوهای جدید فرزندان سناریوی پایه‌اند؛ مدیر سناریو فهرستی از سناریوها را نشان می‌دهد و جدول سناریوها نشان داده نمی‌شود. بدون علامت: مدیر سناریو و جدول سناریوها نشان داده می‌شوند، و گزینه‌های جایگزین را می‌توان میان سناریوها مشترک کرد. حالت پایه وقتی پروژه روابط سناریو و گزینهٔ جایگزینی دارد که نمی‌تواند نشان دهد غیرفعال است.';
$ec_lang['lpn_scenario_basic_misfit']='این پروژه روابط سناریوها و گزینه‌های جایگزینی دارد که با حالت پایه سناریوها سازگار نیست، پس حالت پایه غیرفعال است.';
$ec_lang['lpn_scenario_basic_misfit_base']='سناریوی پایه از گزینهٔ جایگزینی غیر از پایه استفاده می‌کند.';
$ec_lang['lpn_scenario_copy']='کپی سناریو';
$ec_lang['lpn_scenario_copy_tip']='سناریوی باز و مقادیر اختصاصی آن را کپی می‌کند، و کپی را باز می‌کند.';
$ec_lang['lpn_scenario_copy_off']='کپی سناریو در حالت پایه کار می‌کند. با حالت پایهٔ خاموش، یک سناریو بیفزایید و گزینه‌های جایگزین آن را در جدول سناریوها انتخاب کنید.';
$ec_lang['lpn_sm_title']='مدیر سناریو';
$ec_lang['lpn_sm_menu']='مدیر سناریو…';
$ec_lang['lpn_pane_tab_scenarios']='سناریوها';
$ec_lang['lpn_sm_col_parent']='والد';
$ec_lang['lpn_sm_add_child']='افزودن فرزند';
$ec_lang['lpn_sm_add_base']='افزودن پایه';
$ec_lang['lpn_sm_add_base_tip']='پایهٔ دیگری می‌افزاید. با کپی پایه، با گزینه‌های جایگزین خودش آغاز می‌شود، و ویرایش‌های بعدی پایه آن را تغییر نمی‌دهند.';
$ec_lang['lpn_sm_add_base_alt_tip']='گزینهٔ جایگزین پایهٔ دیگری می‌افزاید. با کپی مقدارهای پایه در این دسته آغاز می‌شود، و ویرایش‌های بعدی پایه آن را تغییر نمی‌دهند.';
$ec_lang['lpn_sm_delete']='مورد انتخاب‌شده را حذف می‌کند. موردی که استفاده می‌شود حذف نمی‌شود.';
$ec_lang['lpn_sm_base_kept']='پایهٔ یک درخت حذف نمی‌شود. پایهٔ دیگری که با افزودن پایه افزوده شده باشد وقتی هیچ‌چیز از آن استفاده نکند حذف می‌شود.';
$ec_lang['lpn_sm_rename']='تغییر نام';
$ec_lang['lpn_sm_rename_alts_ask']='گزینه‌های جایگزین هم‌نام تغییر نام یابند؟';
$ec_lang['lpn_sm_make_current']='جاری کردن';
// Tips on greyed Scenario manager commands, saying why they are greyed (Perry, 2026-10-11).
$ec_lang['lpn_sm_current_already']='این سناریو هم‌اکنون سناریوی جاری است.';
$ec_lang['lpn_sm_none_selected']='ابتدا یک مورد را در درخت انتخاب کنید.';
$ec_lang['lpn_sm_base_named']='پایهٔ یک درخت تغییر نام نمی‌یابد.';
$ec_lang['lpn_sm_merge_up']='ادغام به بالا';
$ec_lang['lpn_sm_merge_up_tip']='مقادیر اختصاصی گزینهٔ جایگزین انتخاب‌شده را به گزینهٔ جایگزینی بالاتر از آن در درخت می‌برد. گزینهٔ جایگزین انتخاب‌شده آنگاه آن مقدارها را به ارث می‌برد.';
$ec_lang['lpn_sm_merge_up_root']='گزینهٔ جایگزین پایه چیزی بالاتر از خود ندارد که در آن ادغام شود.';
$ec_lang['lpn_sm_merge_none']='گزینهٔ جایگزین {name} مقدار اختصاصی‌ای برای ادغام ندارد.';
$ec_lang['lpn_sm_merge_pick']='مقادیر اختصاصی {name} در کدام گزینهٔ جایگزین ادغام شوند؟ والد آن اول فهرست شده است.';
$ec_lang['lpn_sm_merge_ask']='مقادیر اختصاصی ({n}) {name} به بالا در {target} برده شوند؟ پس از آن، آن‌ها را به‌جای اختصاصی کردن به ارث می‌برد. می‌توانید این را واگرد کنید.';
$ec_lang['lpn_sm_merge_skipped']='{between} نیز این مقدارها را اختصاصی کرده است. رد می‌شود و تغییر نمی‌کند، پس {name} آن‌ها را از {between} می‌خواند، نه از {target}:';
$ec_lang['lpn_sm_merge_line']='{asset}: {property}';
$ec_lang['lpn_sm_copy_up']='کپی به بالا';
$ec_lang['lpn_sm_copy_up_tip']='مقادیر اختصاصی گزینهٔ جایگزین انتخاب‌شده را در گزینهٔ جایگزینی بالاتر از آن در درخت کپی می‌کند. گزینهٔ جایگزین انتخاب‌شده مقادیر اختصاصی خود را نگه می‌دارد.';
$ec_lang['lpn_sm_copy_up_root']='گزینهٔ جایگزین پایه چیزی بالاتر از خود ندارد که در آن کپی شود.';
$ec_lang['lpn_sm_copy_none']='گزینهٔ جایگزین {name} مقدار اختصاصی‌ای برای کپی ندارد.';
$ec_lang['lpn_sm_copy_pick']='مقادیر اختصاصی {name} در کدام گزینهٔ جایگزین کپی شوند؟ والد آن اول فهرست شده است.';
$ec_lang['lpn_sm_copy_ask']='مقادیر اختصاصی ({n}) {name} به بالا در {target} کپی شوند؟ {name} آن‌ها را به‌عنوان مقادیر اختصاصی خود نگه می‌دارد. می‌توانید این را واگرد کنید.';
$ec_lang['lpn_sm_copy_skipped']='{between} نیز این مقدارها را اختصاصی کرده است. رد می‌شود و تغییر نمی‌کند، پس مقدارهای خودش را برای آن‌ها نگه می‌دارد:';
$ec_lang['lpn_sm_list_overrides']='مدیر مقادیر اختصاصی…';
$ec_lang['lpn_sm_list_overrides_tip']='مقادیر اختصاصی سناریو را بر حسب دسته فهرست می‌کند، هر کدام با مقدار به ارث رسیده‌ای که جایگزین می‌کند، و می‌گذارد هر یک را پاک کنید.';
$ec_lang['lpn_sm_list_overrides_none']='این سناریو مقدار اختصاصی ندارد.';
$ec_lang['lpn_ovl_title']='مدیر مقادیر اختصاصی: {name}';
$ec_lang['lpn_ovl_note']='این‌ها مقدارهایی‌اند که این سناریو خودش در گزینه‌های جایگزینی که از آن‌ها استفاده می‌کند تعیین کرده است، هر کدام با مقداری که جایگزین می‌کند. مقدارهایی که به ارث می‌برد نه فهرست و نه شمرده می‌شوند. یک مقدار اختصاصی را پاک کنید تا مقدار به ارث رسیده بازگردد؛ واگرد آن را برمی‌گرداند. یک شناسه را انتخاب کنید تا به المان روی نقشه بروید.';
$ec_lang['lpn_ovl_clear_selected']='پاک کردن مقادیر اختصاصی انتخاب‌شده';
$ec_lang['lpn_ovl_clear_all']='پاک کردن همهٔ مقادیر اختصاصی';
$ec_lang['lpn_ovl_clear_all_ask']='همهٔ مقادیر اختصاصی ({n}) {name} پاک شوند؟ هر مقدار به مقدار به ارث رسیده برمی‌گردد. واگرد این را برمی‌گرداند.';
$ec_lang['lpn_ovl_pick_tip']='این مقدار اختصاصی را برای دکمهٔ پاک کردن مقادیر اختصاصی انتخاب‌شده انتخاب کنید.';
$ec_lang['lpn_ovl_bubble_off']='روی نقشه نیست';
$ec_lang['lpn_ovl_bubble_moved']='{quantity}، جابه‌جا یا تغییر اندازه یافته';
$ec_lang['lpn_ovl_group']='{category}: {alternative}';
$ec_lang['lpn_ovl_col_override']='مقدار اختصاصی';
$ec_lang['lpn_ovl_col_inherited']='مقدار به ارث رسیده';
$ec_lang['lpn_ovl_col_inherited_tip']='مقداری که این سناریو بدون مقدار اختصاصی می‌خواند: مقدار والد گزینهٔ جایگزین، یا مقدار پایه.';
$ec_lang['lpn_ovl_same']='(همان)';
$ec_lang['lpn_ovl_same_tip']='برابر با مقدار به ارث رسیده. همچنان یک مقدار اختصاصی است، و شمرده می‌شود.';
$ec_lang['lpn_sm_help']='سناریوها و گزینه‌های جایگزین چگونه کار می‌کنند:\n\nدر حالت پایه، گزینه‌های جایگزین پنهان و خودکارند، و همهٔ سناریوهای جدید فرزندان سناریوی پایه‌اند.\n\nبا خاموش بودن حالت پایه، یک درخت ارث‌بری پیچیده در دسترس است، و گزینه‌های جایگزین را می‌توان میان سناریوها مشترک کرد. اما رفتار پیش‌فرض ویرایش‌ها، وقتی به ارتباط تازه با یک گزینهٔ جایگزین نیاز است (در نبود مدیریت فعالانهٔ کاربر)، ساختن گزینهٔ جایگزینی هم‌نام سناریوی جاری است، که به هر سناریو مجموعهٔ یکتای خودش از گزینه‌های جایگزین را می‌دهد.\n\nویژگی‌ها و تنظیمات به دسته‌های گزینه‌های جایگزین تعلق دارند که به‌صورت ستون‌های جدول سناریوها و گزینه‌های جایگزین و به‌صورت گزینه‌های مدیریت در مدیر سناریو پدیدار می‌شوند.\n\nمقادیر اختصاصی در سناریوها ساخته می‌شوند، اما در واقع به گزینه‌های جایگزین مربوط وابسته به سناریو تعلق دارند؛ پس سناریو مانند پنجره‌ای به گزینه‌های جایگزین خود است. ارتباط گزینه‌های جایگزین با سناریوها در پنل دوم مدیر سناریو یا در جدول سناریوها در پنل پایین مدیریت می‌شود. ساختن سناریوی جدید هیچ گزینهٔ جایگزینی نمی‌سازد؛ سناریوی جدید از گزینه‌های جایگزین والد خود استفاده می‌کند تا وقتی مقادیر اختصاصی ساخته شوند که به گزینه‌های جایگزین تازه نیاز دارند. وقتی مقادیر اختصاصی در یک سناریو ساخته می‌شوند، در گزینهٔ جایگزین مربوط برای آن سناریو ذخیره می‌شوند؛ اگر سناریو چنین گزینهٔ جایگزینی نداشته باشد، گزینهٔ جایگزین تازه‌ای با نام سناریو ساخته می‌شود.\n\nمثال: شما سناریوی «شکل: شناسه‌های گره و اتصال» را می‌سازید و یک متن را چنان ویرایش می‌کنید که بگوید «شناسه‌های گره و اتصال.» وقتی سناریو را می‌سازید، هیچ گزینهٔ جایگزینی ساخته نمی‌شود. اما در لحظه‌ای که متن را ذخیره می‌کنید، گزینهٔ جایگزین متنی به نام «شکل: شناسه‌های گره و اتصال» با مقدار اختصاصی برای مقدار متن ساخته می‌شود. در حالت پایه، این را به‌سادگی به‌صورت یک مقدار اختصاصی در خود سناریو می‌بینید.\n\nکپی ویژگی‌ها فقط مقادیر اختصاصی را کپی می‌کند. در هر سناریوی غیر از پایه، فقط مقادیر اختصاصی‌ای را کپی می‌کند که المان در آن سناریو دارد.\n\nچگونه سناریوها را مدیریت کنیم:\n\n- سناریوها یا یک دستهٔ گزینه‌های جایگزین را در فهرست بالا انتخاب کنید تا درختش نشان داده شود.\n\n- با افزودن فرزند، فرزندی برای مورد انتخاب‌شده بسازید. افزودن پایه پایهٔ دیگری می‌افزاید، که با کپی پایه آن‌چنان که اکنون هست آغاز می‌شود؛ ویرایش‌های بعدی پایه آن را تغییر نمی‌دهند. فرزند جدید به نام والدش نام می‌گیرد؛ نامی تایپ کنید تا تغییر نام یابد. کپی گزینهٔ جایگزین انتخاب‌شده را کپی می‌کند. ادغام به بالا مقادیر اختصاصی گزینهٔ جایگزین انتخاب‌شده را به گزینهٔ جایگزینی بالاتر از آن، که با نام انتخاب می‌شود، می‌برد، و گزینهٔ جایگزین انتخاب‌شده آنگاه آن‌ها را به ارث می‌برد؛ ابتدا هر مقداری را که گزینهٔ جایگزینی که از آن می‌گذرد نیز اختصاصی کرده نام می‌برد، که تغییر نمی‌کند. برای کپی یک سناریو، در حالت پایه، کپی سناریو را در منوی سناریوها به کار ببرید؛ مقادیر اختصاصی سناریو را با گزینه‌های جایگزینی که آن‌ها را نگه می‌دارند کپی می‌کند. افزودن پایه و کپی سناریو هر کدام گزینه‌های جایگزین می‌سازند: افزودن پایه برای پایهٔ جدید در هر دسته‌ای که مقدار نگه می‌دارد یک گزینهٔ جایگزین پایه می‌سازد، و کپی سناریو برای هر گزینهٔ جایگزینی که مقادیر اختصاصی سناریو را نگه می‌دارد یک گزینهٔ جایگزین تازه، هم‌نام کپی، می‌سازد.\n\n- موردی را روی مورد دیگر بکشید تا فرزند آن شود. سناریویی که به والد تازه‌ای برده شود هر چه را اختصاصی نکرده از آن به ارث می‌برد؛ آنچه اختصاصی کرده تغییر نمی‌کند. موردی را میان دو مورد بکشید تا ترتیب آن‌ها عوض شود.\n\n- روی یک مورد کلیک کنید تا انتخاب شود. F2 را فشار دهید یا تغییر نام را انتخاب کنید تا مورد انتخاب‌شده تغییر نام یابد. تغییر نام یک سناریو می‌پرسد آیا گزینه‌های جایگزینی که نام آن را دارند نیز تغییر نام یابند؛ در حالت پایه بدون پرسیدن با آن تغییر نام می‌یابند. روی یک سناریو دوبار کلیک کنید یا Enter را فشار دهید تا جاری شود. روی پیکان کنار یک مورد کلیک کنید یا Left یا Right را فشار دهید تا جمع یا باز شود. روی یک مورد کلیک راست کنید تا همان فرمان‌های دکمه‌ها را بدهد.\n\n- Delete را فشار دهید یا روی دکمهٔ منفی کلیک کنید تا مورد انتخاب‌شده حذف شود. موردی که در حال استفاده است حذف نمی‌شود، و پیام می‌گوید چه چیزی از آن استفاده می‌کند. حذف یک سناریو با حالت پایهٔ خاموش گزینه‌های جایگزینی را که از آن‌ها استفاده می‌کند نگه می‌دارد. حذف یک سناریو با حالت پایهٔ روشن هر گزینهٔ جایگزین آن را که هیچ سناریوی دیگری از آن استفاده نمی‌کند نیز حذف می‌کند.\n\n- برای آنکه سناریو از گزینهٔ جایگزین دیگری استفاده کند، از جمله پایه، آن را در ردیف سناریو در پنل دوم مدیر سناریو یا در جدول سناریوها انتخاب کنید. مقدار اختصاصی ساخته‌شده در یک گزینهٔ جایگزین مشترک هر سناریویی را که از آن استفاده می‌کند تغییر می‌دهد.';
$ec_lang['lpn_sm_delete_alt_ask']='گزینهٔ جایگزین {name} حذف شود؟';
$ec_lang['lpn_sm_in_use']='{item}\nتا وقتی این موارد از آن استفاده می‌کنند حذف نمی‌شود\n{list}';
$ec_lang['lpn_sm_alt_delete_has_children']='گزینهٔ جایگزین {name} حذف نمی‌شود زیرا فرزند دارد: {list}. ابتدا آن‌ها را حذف کنید، یا به والد دیگری ببرید.';
$ec_lang['lpn_sm_item_scenario']='سناریوی {name}';
$ec_lang['lpn_sm_item_alternative']='گزینهٔ جایگزین {name}';
$ec_lang['lpn_sm_name_taken']='نام {name} در این درخت پیش‌تر استفاده شده است.';
$ec_lang['lpn_sm_cycle']='{name} را نمی‌توان زیر یکی از فرزندان خودش برد.';
$ec_lang['lpn_sm_used_by']='استفاده‌شده توسط سناریوها: {n}';
$ec_lang['lpn_sm_used_by_tip']='استفاده‌شده توسط: {list}';
$ec_lang['lpn_sm_used_by_none']='توسط هیچ سناریویی استفاده نمی‌شود';
$ec_lang['lpn_sm_tree_all']='همه';
$ec_lang['lpn_sm_tree_unused']='همهٔ استفاده‌نشده‌ها';
$ec_lang['lpn_sm_unused_none']='هیچ';
$ec_lang['lpn_sm_all_row_tip']='برای باز کردن آن در درخت دسته‌اش دوبار کلیک کنید.';
$ec_lang['lpn_sm_compare_tip']='گنجاندن در مقایسهٔ سناریوها';
$ec_lang['lpn_sm_inherited']='به ارث رسیده';
$ec_lang['lpn_sm_shared_note']='مشترک با: {list}';
$ec_lang['lpn_scncmp_none_checked']='هیچ سناریویی برای مقایسه علامت‌دار نیست. سناریوها را در مدیر سناریو علامت بزنید.';
$ec_lang['lpn_time_scn_overrides']='مقادیر اختصاصی سناریو:';
$ec_lang['lpn_settings_table_major']='عنوان اصلی';
$ec_lang['lpn_settings_table_minor']='زیرعنوان';
$ec_lang['lpn_settings_table_category']='دسته';
// The Settings table's third heading level, between Minor heading and Setting: the label field, coloured
// field, asset or custom property a group of settings belongs to (Tom, 2026-10-07: "We could call it
// 'Owner'.").
$ec_lang['lpn_settings_table_owner']='مالک';
$ec_lang['lpn_settings_table_setting']='تنظیم';
$ec_lang['lpn_settings_table_yes']='بله';
$ec_lang['lpn_settings_table_no']='خیر';
$ec_lang['lpn_settings_row_of']='{setting}، {member}';
$ec_lang['lpn_settings_row_labels_field']='{labels}: {field}';
$ec_lang['lpn_settings_row_labels_part']='{labels}: {field}، {part}';
$ec_lang['lpn_settings_row_labels_customer']='برچسب‌های مشترک';
$ec_lang['lpn_settings_row_label_before']='متن پیش از';
$ec_lang['lpn_settings_row_label_after']='متن پس از';
// A label field's settings, named in the Setting column with the field itself in the Owner column
// (Tom, 2026-10-07: "Symbology.Node labels.ID.Is Active", "Show order", "Drop order"). Whether the
// value appears on the label at all; where it sits on the label (1 first); which value is given up
// first when labels crowd (1 first).
$ec_lang['lpn_settings_row_label_on']='فعال است';
$ec_lang['lpn_settings_row_label_show']='ترتیب نمایش';
$ec_lang['lpn_settings_row_label_drop']='ترتیب کنار گذاشتن';
// The Setting column of an ID prefix row; the asset it applies to is in the Owner column.
$ec_lang['lpn_settings_row_id_prefix']='پیشوند شناسه';
$ec_lang['lpn_settings_row_symbol_cap_multiple']='بزرگ‌ترین نماد، به‌صورت ضریبی از طول معمول لوله';
$ec_lang['lpn_settings_row_symbol_cap_percentile']='طول معمول لوله، به‌صورت صدکی از طول همهٔ لوله‌ها';
$ec_lang['lpn_settings_row_contour_labels']='برچسب‌های کانتور';
$ec_lang['lpn_settings_row_check_freq']='بسامد بررسی وضعیت';
$ec_lang['lpn_settings_row_max_check']='بیشترین بررسی‌های وضعیت';
$ec_lang['lpn_settings_row_status_report']='گزارش وضعیت';
$ec_lang['lpn_settings_row_pda_src']='گزینه‌های مبتنی بر فشار که در فایل بیان شده‌اند';
$ec_lang['lpn_settings_row_quality_option']='گزینهٔ کیفیت همان‌طور که فایل بیان می‌کند';
$ec_lang['lpn_settings_row_tolerance']='دقت (پروژه‌های قدیمی‌تر)';
$ec_lang['lpn_settings_row_emitter_exponent_old']='توان آب‌پاش (پروژه‌های قدیمی‌تر)';
$ec_lang['lpn_settings_row_elev_source_old']='منبع تراز (پروژه‌های قدیمی‌تر)';
$ec_lang['lpn_settings_row_basemap']='نقشهٔ پایه';
$ec_lang['lpn_settings_row_basemap_last']='نقشهٔ پایه برای بازگشت';
$ec_lang['lpn_settings_row_customer_max_width']='نمایش برچسب‌های مشترک وقتی عرض نقشه این مقدار یا کمتر است';
$ec_lang['lpn_settings_row_quality_step']='گام زمانی کیفیت';
$ec_lang['lpn_settings_row_view']='نمای نقشه (مرکز و مقیاس)';
$ec_lang['lpn_settings_row_bubbles']='نمودارهای سری زمانی روی نقشه';
$ec_lang['lpn_settings_row_contour_fill']='پرشدگی کانتور';
$ec_lang['lpn_settings_row_contour_opacity']='کدری پرشدگی کانتور';
$ec_lang['lpn_settings_row_contour_interval']='فاصلهٔ کانتور';
$ec_lang['lpn_settings_row_contour_buffer']='حاشیهٔ کانتور';
$ec_lang['lpn_settings_row_contour_terrain']='زمین کانتور میان گره‌ها از Mapbox DEM';
$ec_lang['lpn_settings_row_new_asset']='المان‌های جدید: {setting}';
$ec_lang['lpn_settings_row_default']='{value} (پیش‌فرض)';
$ec_lang['lpn_settings_row_view_value']='مرکز {x}، {y}؛ مقیاس {s}';
$ec_lang['lpn_settings_held_in']='مقدار اختصاصی در {scenario}.';
$ec_lang['lpn_settings_view_center']='مرکز نقشه';
$ec_lang['lpn_settings_view_scale']='مقیاس نقشه';
$ec_lang['lpn_settings_view_scale_tip']='مقیاس در مرکز نقشه، به‌صورت 1:N. برای بزرگ‌نمایی به آن مقیاس 1:2000 یا فقط 2000 را تایپ کنید.';
$ec_lang['lpn_settings_view_top_left']='گوشهٔ بالا چپ';
$ec_lang['lpn_settings_view_bottom_right']='گوشهٔ پایین راست';
$ec_lang['lpn_settings_view_save']='ذخیرهٔ این نما در این سناریو';
$ec_lang['lpn_settings_view_save_tip']='این مرکز و مقیاس نقشه را در سناریوی باز ذخیره می‌کند، پس باز کردن آن سناریو نقشه را به اینجا می‌برد. جابه‌جا کردن نقشه پس از آن تا وقتی دوباره این را فشار ندهید چیزی را تغییر نمی‌دهد. مقدار اختصاصی را پاک کنید تا دوباره نمای {base} دنبال شود.';
$ec_lang['lpn_settings_row_basemap_osm']='نقشهٔ خیابان‌ها';
$ec_lang['lpn_settings_row_basemap_satellite']='تصویرهای ماهواره‌ای';
$ec_lang['lpn_settings_row_basemap_topo']='نقشهٔ توپوگرافی';
$ec_lang['lpn_settings_units_one_project']='واحدها در هر سناریو یکسان‌اند.';
$ec_lang['lpn_settings_restore_base_only']='برای بازگردانی مقادیر پیش‌فرض به پایه بروید.';
$ec_lang['lpn_alt_cat_physical']='فیزیکی';
$ec_lang['lpn_alt_cat_demand']='مصرف';
$ec_lang['lpn_alt_cat_topology']='توپولوژی فعال';
$ec_lang['lpn_alt_cat_topology_tip']='فعال‌سازی المان‌ها';
$ec_lang['lpn_alt_cat_initial']='تنظیمات اولیه';
$ec_lang['lpn_alt_cat_constituent']='جزء';
$ec_lang['lpn_alt_cat_fireflow']='جریان آتش‌نشانی';
$ec_lang['lpn_alt_cat_energy']='هزینهٔ انرژی';
$ec_lang['lpn_alt_cat_text']='متن';
$ec_lang['lpn_alt_cat_presentation']='ارائه';
// Edited by TGH 2026-09-07
// Task 721: the scenarios every new project starts with. Keep the leading number: the list sorts
// by name, and the numbers hold Tom's order in every language.
$ec_lang['lpn_scenario_preset_flow_static']='۱. آزمایش جریان: ایستا';
$ec_lang['lpn_scenario_preset_flow_static_tip']='کالیبراسیون آزمایش جریان برای شبکهٔ طراحی در جریان صفر. در این سناریو، مصرف را در همهٔ گره‌ها صفر بگذارید.';
$ec_lang['lpn_scenario_preset_flow_mid']='۲. آزمایش جریان: میانی';
$ec_lang['lpn_scenario_preset_flow_mid_tip']='کالیبراسیون آزمایش جریان برای شبکهٔ طراحی در نخستین جریان گزارش‌شده. در این سناریو، مصرف گرهٔ جاری را برابر نخستین جریان اندازه‌گیری‌شده و مصرف همهٔ گره‌های دیگر را صفر بگذارید.';
$ec_lang['lpn_scenario_preset_flow_max']='۳. آزمایش جریان: بیشینه';
$ec_lang['lpn_scenario_preset_flow_max_tip']='کالیبراسیون آزمایش جریان برای شبکهٔ طراحی در بیشینهٔ جریان گزارش‌شده. در این سناریو، مصرف گرهٔ جاری را برابر بیشینهٔ جریان اندازه‌گیری‌شده و مصرف همهٔ گره‌های دیگر را صفر بگذارید.';
$ec_lang['lpn_scenario_preset_average_day']='۴. روز میانگین';
$ec_lang['lpn_scenario_preset_average_day_tip']='ضریب مصرف ۱: هر مصرف همان‌طور که وارد شده، که مصرف روز میانگین فرض می‌شود.';
$ec_lang['lpn_scenario_preset_max_day']='۵. روز بیشینه';
$ec_lang['lpn_scenario_preset_mult_tip']='ضریب مصرف {mult} برابر روز میانگین، یک مقدار جایگزین موقت. بیشتر سامانه‌ها میان {lo} و {hi} قرار می‌گیرند (National Research Council, 2006). مقدار را برای سامانهٔ در حال مدل‌سازی در تنظیمات، محاسبه، هیدرولیک، ضریب مصرف تعیین کنید.';
$ec_lang['lpn_scenario_preset_peak_hour']='۶. ساعت اوج';
$ec_lang['lpn_delete_drops_overrides']='حذف این المان، مقادیر اختصاصی سناریوی آن ({n}) را نیز حذف می‌کند. ادامه می‌دهید؟';
$ec_lang['lpn_push_base_only']='این عمل خود ترسیم را تغییر می‌دهد، پس فقط در {base} قابل انجام است. به {base} بروید و دوباره تلاش کنید.';
$ec_lang['lpn_field_active']='فعال است؟';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_active_tip']='علامت این جعبه را بردارید تا المان روی ترسیم بماند اما از شبکه خارج باشد: خاکستری رسم می‌شود و حل‌کننده آن را نادیده می‌گیرد. در یک سناریو، لوله این‌گونه فعال یا غیرفعال می‌شود.';
// ---- Task 412: a Base-wide property SAYS it is Base-wide ----
// Shown only inside a scenario, on the rows that have no "Only in this scenario" box, so the two
// states are read the same way. Before this, a Base-wide row was announced by an ABSENCE, and an
// absence cannot be told from an oversight (Tom, 2026-08-17: "How do they know, other than trial
// and error, that position applies to all?"). Static text, never a permanently-unticked box.
// Carries the sentence Task 338 owes: the drawing belongs to the network, not to the scenario.
// A scenario is a set of water values; two scenarios of one network must look the same, or you
// cannot compare them.
$ec_lang['lpn_settings_emitter_exponent']='توان آب‌پاش';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_emitter_exponent_tip']='توان در معادلهٔ گسیلنده (emitter) EPANET برای آب‌پاش‌ها و نشتی‌ها: دبی = ضریب × فشار به توان این عدد. فقط در گره‌هایی که ضریب گسیلنده دارند بر نتیجه‌ها اثر می‌گذارد.';
// The Settings panel's Computation section (Tom, 2026-08-10). "Computation", not "Solver": what the
// two rows under it decide is the arithmetic the user gets, and "solver" names the internals.
$ec_lang['lpn_elev_dem_sample']='خواندن زمین‌نما';
$ec_lang['lpn_elev_dem_sample_tip']='تراز DEM را در این گره می‌خواند و در زیر نشان می‌دهد. چیزی در جعبهٔ تراز تغییر نمی‌کند. تفکیک افقی DEM برای بیشتر زمین حدود 30 متر است، و جایی که داده‌های بهتر وجود دارد ریزتر است.';
$ec_lang['lpn_elev_dem_use']='استفاده از زمین‌نما';
$ec_lang['lpn_elev_dem_use_tip']='تراز DEM را در این گره در جعبهٔ تراز بالا می‌گذارد و جایگزین آنچه آنجاست می‌کند. اگر DEM هنوز خوانده نشده باشد، نخست خوانده می‌شود. یک واگرد آن را برمی‌گرداند.';
$ec_lang['lpn_elev_dem_none']='زمین‌نما ترازی برای این گره ندارد.';
$ec_lang['lpn_elev_dem_said']='تراز Mapbox DEM: {v} {u}.';
$ec_lang['lpn_settings_elev_source']='منبع تراز';
$ec_lang['lpn_settings_elev_source_tip']='دقت DEM مپ‌باکس در 2026، افقی و سپس عمودی: 1 تا 10 متر و کمتر از 1 متر در ایالات متحده، 2 تا 10 متر و 1 تا 3 متر در اروپا و ژاپن، 30 متر و 10 تا 16 متر در سراسر جهان، و 90 متر و بیش از 16 متر در قطب‌ها.';
$ec_lang['lpn_settings_elev_source_typed']='مقدار تایپ‌شده';
$ec_lang['lpn_settings_elev_source_dem']='زمین‌نمای Mapbox';
$ec_lang['lpn_settings_accuracy']='دقت';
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
$ec_lang['lpn_settings_default_is']='مقدار پیش‌فرض {n} است.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_accuracy_tip']='حد همگرایی که حل‌کننده پیش از توقف باید به آن برسد، که به‌صورت مجموع تغییر دبی از یک تکرار به تکرار بعدی، تقسیم بر مجموع دبی در اتصال‌ها سنجیده می‌شود. عدد کوچک‌تر دقیق‌تر است و بیشتر طول می‌کشد.';
$ec_lang['lpn_settings_specific_gravity']='وزن مخصوص نسبی';
// **THE PASHTO COLLISION THIS ANSWERS IS REAL AND IS INSIDE PASHTO** (sprint 584-wave1). ps renders
// this key with the word غلظت, which carries BOTH viscosity/thickness AND concentration -- so it
// collided with the word the same sprint used for lpn_result_concentration, on the same screen.
// Tom approved a synonym on 2026-09-06. **HIS FIRST WORDING WAS 'Relative rate of diffusion' and it
// is NOT what shipped**: that is diffusivity, and this key is viscosity. He was given a friction
// entry that quoted a translator's mistaken description of the key without anyone checking it
// against this file -- so the note below says what the number IS and what it is NOT, because two
// separate readers have now reached for a transport coefficient on a fluid property.
$ec_lang['lpn_settings_trials']='حداکثر آزمایش‌ها';
$ec_lang['lpn_settings_trials_tip']='بیشترین تعداد تکرار پیش از آنکه حل‌کننده روی شبکه‌ای که همگرا نمی‌شود متوقف شود.';
// **THE REST OF EPANET'S HYDRAULIC OPTIONS GET A ROW EACH** (Tom, 2026-08-29: *"every setting from
// EPANET must be added and implemented unless research says otherwise"*). Written in OUR words and
// not EPANET's -- there is no "Unbalanced" or "DampLimit" on the page, because a name only a person
// who already reads .inp files can parse teaches nobody anything.
//
// **EACH TIP SAYS WHICH SOLVER READS THE BOX, AND THAT IS THE LOAD-BEARING SENTENCE.** These five
// act inside EPANET's iteration and the built-in solver has no equivalent term, so a user who does
// not know which engine is answering cannot tell a control that did nothing from a setting that had
// no effect. Saying it in the tip is cheaper than a second Settings section, and honest.
$ec_lang['lpn_settings_unbalanced']='اگر همگرا نشود';
$ec_lang['lpn_settings_unbalanced_tip']='کنشی برای شبکه‌ای که تکرارهایش را مصرف کرده و هنوز همگرا نشده است. مجاز کردن تکرار اضافی اغلب به همگرایی می‌رسد. توقف، آخرین تکرار را همان‌گونه که هست گزارش می‌کند، که یک جواب نیست.';
$ec_lang['lpn_settings_unbalanced_continue']='اجازهٔ آزمایش‌های اضافه';
$ec_lang['lpn_settings_unbalanced_stop']='متوقف شدن و گزارش آخرین آزمایش';
$ec_lang['lpn_settings_unbalanced_trials']='آزمایش‌های اضافه پیش از گزارش';
$ec_lang['lpn_settings_unbalanced_trials_tip']='تعداد تکرارهای بیشتری که پس از مصرف شدن بیشینهٔ بالا مجازند، پیش از آنکه آخرین تکرار گزارش شود.';
$ec_lang['lpn_settings_head_error']='حد خطای هد';
$ec_lang['lpn_settings_head_error_tip']='آزمونی افزوده که حل‌کننده باید پیش از توقف از آن بگذرد: بزرگ‌ترین خطای هد باقی‌مانده در هر یک لوله. صفر یعنی این آزمون اعمال نشود. فقط حل‌کنندهٔ EPANET این جعبه را می‌خواند.';
$ec_lang['lpn_settings_flow_change']='حد تغییر دبی';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_flow_change_tip']='آزمونی افزوده که حل‌کننده باید پیش از توقف از آن بگذرد: بیشترین تغییر در دبی هر یک لوله از یک آزمایش تا آزمایش بعدی. صفر یعنی این آزمون اعمال نشود. فقط حل‌کنندهٔ EPANET این جعبه را می‌خواند.';
$ec_lang['lpn_settings_damp_limit']='میرایی از اینجا آغاز می‌شود';
$ec_lang['lpn_settings_damp_limit_tip']='دقتی که در آن حل‌کننده گام‌های کوچک‌تری برمی‌دارد، که می‌تواند به همگرایی یک شبکهٔ نوسانی کمک کند. صفر یعنی حل‌کننده هرگز میرا نمی‌کند. فقط حل‌کنندهٔ EPANET این جعبه را می‌خواند.';
$ec_lang['lpn_settings_option_unset']='بیان نشده';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_demand_multiplier_tip']='یک ضریب واحد که یک‌جا به هر مصرف در شبکه اعمال می‌شود. هر سناریو می‌تواند مقدار جداگانه داشته باشد، پس روز میانگین، روز بیشینه یا ساعت اوج را می‌توان فقط با تغییر همین تنظیم ساخت.';
$ec_lang['lpn_settings_engine_native']='استفاده از حل‌کنندهٔ داخلی در صورت امکان';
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
$ec_lang['lpn_settings_engine_native_tip']='برای استفاده از حل‌کنندهٔ داخلی این را علامت بزنید. در غیر این صورت از حل‌کنندهٔ EPANET از EPA آمریکا استفاده می‌شود. حل‌کنندهٔ داخلی هر شبکه‌ای را که صفحه می‌سازد اجرا می‌کند، از جمله شبیه‌سازی دورهٔ گسترده و تحلیل EPANET-MSX، و نوار وضعیت می‌گوید از کدام حل‌کننده استفاده شد. ورودی‌ای که EPANET نمی‌پذیرد را حل‌کنندهٔ داخلی هم نمی‌پذیرد، و نوار وضعیت آن را گزارش می‌کند. بار نخست که حل‌کنندهٔ EPANET استفاده می‌شود، حدود 650 KB بارگیری و سپس روی این دستگاه نگه داشته می‌شود.';
$ec_lang['lpn_engine_loading']='در حال بارگذاری حل‌کننده EPANET…';
$ec_lang['lpn_engine_failed']='حل‌کننده EPANET بارگذاری نشد. به‌جای آن حل‌کننده داخلی نمایش داده می‌شود.';
$ec_lang['lpn_engine_failed_why']='{reason} به‌جای آن حل‌کنندهٔ داخلی نمایش داده می‌شود.';
// Said out loud, never silently: the user picked the built-in solver and this network was sent to
// the EPANET solver anyway, because it holds a valve the built-in solver does not calculate. The
// setting is not changed, so removing the valve puts the page straight back on the chosen engine.
$ec_lang['lpn_unit_unknown']='این ترسیم واحدی را بیان می‌کند که این صفحه ارائه نمی‌دهد: {unit}. همه‌چیز درست همان‌گونه که وارد شده نگه داشته و نمایش داده می‌شود، و چیزی تغییر نکرده است. تا وقتی این صفحه آن واحد را نشناسد، هیچ محاسبه‌ای انجام نمی‌شود، چون نمی‌داند بزرگی یکی از آن‌ها چقدر است.';
$ec_lang['lpn_engine_manning_note']='توجه: با زبری مانینگ، EPANET ثابت معادلهٔ مانینگ را گرد می‌کند، پس افت هد حدود 0.6٪ کمتر از شکل دقیق است.';
// ---- EPANET said no (ROADMAP Task 471) -------------------------------------------------------
// Three sentences for three different facts, on the model of lpn_unit_unknown: what would not
// happen, what the solver itself objected to, and where the numbers on screen actually came from.
// A user told only the first goes looking for a broken pipe; a user told none of them -- which is
// what shipped until now -- reads our own solver's answer as EPANET's.
$ec_lang['lpn_engine_refused']='حل‌کنندهٔ EPANET این شبکه را نپذیرفت، پس اجرا نشد.';
// {message} is EPANET's own text and is NOT translated: it names what the solver choked on, which
// is the only part a user can act on, and nothing of ours could reconstruct it.
$ec_lang['lpn_engine_refused_why']='پیام حل‌کنندهٔ EPANET: {message}';
$ec_lang['lpn_engine_refused_fallback']='عددهای روی صفحه در عوض از حل‌کنندهٔ درون‌ساخت به دست آمده‌اند.';
// A run EPANET started and could not finish, for example when a tank empties and the junctions it
// fed have no other source (Error 110). {time} is the run time it stopped at, H:MM.
$ec_lang['lpn_time_run_stopped']='اجرای EPANET در {time} ناموفق بود، پس نتیجه‌ای ندارد. گزارش «اجرا: گزارش» دلیلش را می‌گوید.';
$ec_lang['lpn_time_stat_stopped']='{statistic} نشان داده نمی‌شود: اجرا پیش از پایان بازه متوقف شد.';
$ec_lang['lpn_time_stopped_no_quality']='هیچ نتیجه‌ای از کیفیت آب محاسبه نشد، زیرا تحلیل کیفیت پس از پایان اجرای هیدرولیکی آغاز می‌شود.';
$ec_lang['lpn_energy_stopped']='اجرای EPANET پیش از پایان بازه متوقف شد، پس هیچ نتیجه‌ای از انرژی پمپ محاسبه نشد.';
$ec_lang['lpn_time_run_stopped_kept']='اجرای EPANET در {time} متوقف شد. نتیجه‌ها تا {solved}، آخرین دوره‌ای که حل شد، نشان داده می‌شوند و پس از آن چیزی نشان داده نمی‌شود. گزارش «اجرا: گزارش» دلیلش را می‌گوید.';
// Why a stopped run stopped, read from EPANET's own run report (R-402). {link} is the link EPANET
// had just closed, {tank} the tank at one end of it, {nodes} the ids of the nodes EPANET then could
// not solve for, comma-separated. Follows lpn_time_run_stopped or lpn_time_run_stopped_kept.
$ec_lang['lpn_time_run_cut_off']='EPANET اتصال {link} را بسته بود و سپس نتوانست برای {nodes} حل کند.';
$ec_lang['lpn_time_run_cut_off_full']='تانک {tank} پر بود، پس EPANET اتصال {link} را بسته بود تا آب وارد آن نشود، و سپس نتوانست برای {nodes} حل کند. این می‌تواند وقتی رخ دهد که از یک تانک پر آبی خارج نمی‌شود، مثلاً وقتی هر مصرف صفر است. مصرفی اندکی بالاتر از صفر، یا تراز تانکی اندکی زیر بیشینهٔ آن، از آن جلوگیری می‌کند.';
$ec_lang['lpn_time_run_cut_off_empty']='تانک {tank} خالی بود، پس EPANET اتصال {link} را بسته بود تا بیش از این تخلیه نشود، و سپس نتوانست برای {nodes} حل کند.';
// The run's own version of that last sentence: a period run has a moment and a tank level to name,
// and a one-moment solve does not, which is where the shared label stops.
$ec_lang['lpn_time_run_fell_back']='عددهای روی صفحه در عوض از حل‌کنندهٔ داخلی آمده‌اند. آن در هر بار یک لحظه را حل می‌کند، پس این شبکه فقط در {time} است، با هر تانک در تراز نخستین خود.';
// ---- controls we could not use (ROADMAP Task 466) ---------------------------------------------
// A control naming an element that is no longer drawn has to be left out -- EPANET rejects the
// whole network over one of them -- and {ids} names which, because "a control was ignored" with
// nothing to point at leaves the user reading every sentence they ever wrote.
// Edited by TGH 2026-09-07
$ec_lang['lpn_control_dangling_note']='این کنترل‌ها المانی را نام می‌برند که دیگر در این پروژه نیست، پس کنار گذاشته شدند: {ids}';
$ec_lang['lpn_control_unreadable_note']='این کنترل‌ها خوانده نشدند، پس کنار گذاشته شدند: {ids}';
$ec_lang['lpn_control_inactive_note']='این کنترل‌ها به المانی ارجاع می‌دهند که در این سناریو غیرفعال است، پس در اجرای آن نادیده گرفته می‌شوند: {ids}';
$ec_lang['lpn_rule_inactive_note']='این قاعده‌ها به المانی ارجاع می‌دهند که در این سناریو غیرفعال است، پس در اجرای آن نادیده گرفته می‌شوند: {ids}';
$ec_lang['lpn_rule_dangling_note']='این قواعد به المانی ارجاع می‌دهند که دیگر در این پروژه نیست، پس در این اجرا نادیده گرفته شدند: {ids}';
$ec_lang['lpn_rule_unreadable_note']='این قواعد را نمی‌شد خواند، پس در این اجرا نادیده گرفته شدند: {ids}';
$ec_lang['lpn_settings_text_size']='اندازهٔ متن (پیکسل)';
// Symbols (node circles, pipe width, flow arrows, vertex handles) are sized as a MULTIPLE of the
// text size rather than in their own units (Tom, 2026-07-30), so one number changes how big
// everything on the map is and symbols follow the text into map-vs-screen units automatically.
$ec_lang['lpn_settings_symbol_size']='اندازهٔ نماد (پیکسل)';
$ec_lang['lpn_settings_link_width']='عرض خط اتصال (پیکسل)';
// Task 549: turning the flow arrows off. "Flow direction" is the profession's own phrase and
// EPANET's own display option, so it is named rather than explained; the tip carries the two things
// the label cannot say, which are that the arrows only appear once there are results and that the
// setting travels with the project.
$ec_lang['lpn_settings_show_arrows']='پیکان‌های جهت دبی';
$ec_lang['lpn_settings_show_arrows_tip']='روی هر لوله پیکانی ترسیم می‌کند که نشان می‌دهد آب به کدام سو جریان دارد. پیکان‌ها پس از یک اجرا نمایان می‌شوند، و خاموش کردن آن‌ها نتیجه‌ها را تغییر نمی‌دهد.';
$ec_lang['lpn_settings_align_labels']='هم‌راستاسازی برچسب‌های اتصال با خط اتصال';
$ec_lang['lpn_settings_readability_bias']='وقتی یک برچسب بیش از این مقدار درجه به چپِ عمود کج شود، آن را وارونه کن';
$ec_lang['lpn_settings_readability_bias_tip']='وقتی برچسبی بیش از این مقدار درجه به چپِ عمود کج شود، آن را وارونه می‌کند تا درست بایستد.';
$ec_lang['lpn_settings_mask_labels']='پس‌زمینهٔ توپر پشت برچسب‌ها';
$ec_lang['lpn_settings_text_halo']='پهنای هالهٔ متن (درصد اندازهٔ متن)';
$ec_lang['lpn_settings_text_halo_tip']='پهنای کادر توپر پشت متن‌های نقشه، به‌صورت درصدی از اندازهٔ متن. وقتی «پس‌زمینهٔ توپر پشت برچسب‌ها» روشن است اعمال می‌شود.';
// Task 408: dragging a label away from its node draws a leader line, and this pulls that line onto
// a round angle when the drag comes close to one. The values are numbers and the degree sign, which
// need no translation; "Off" borrows lpn_settings_legend_off, the same word for the same idea.
// **NOT "snap to grid"** -- nothing here snaps to a grid of positions, and a reader who has used a
// drawing program would expect exactly that from those words.
$ec_lang['lpn_settings_leader_snap']='چسباندن خط راهنمای برچسب به زاویه‌های معین';
// Edited by TGH 2026-09-07
// **THE LABELING THRESHOLD** (Tasks 669 and 705). The row's name is Tom's own wording from the
// Task 705 restorations. Its capture button reuses lpn_settings_label_use_view, the customer
// row's key, because it is the same button doing the same thing. The placeholder is the only place
// on screen that says what a blank box means. The length unit is shown beside the box at run time.
$ec_lang['lpn_settings_label_max_width']='نمایش برچسب‌ها هنگامی که بزرگ‌نمایی به این پهنای نقشه یا کمتر برسد';
// **NO LONGER SAYS ANYTHING ABOUT SYMBOL SIZE** (Task 705, Tom, 2026-09-22: *"I'd prefer not to have
// two rules"*, removing the "piggyback" where a blank box here also decided where symbols stopped
// growing). That rule now lives entirely in lpn_settings_symbol_cap_tip below.
// **0 IS NEVER, IN THE CUSTOMER TIP'S OWN WORDING** (2026-09-23, replacing "Thematic map
// (colors only)"). See lpn_labels_customer_width_tip above for the pattern this follows.
// **LAST SENTENCE REMOVED** (Tom, 2026-09-23 (c): "similar to the all labels tip, but with the
// last sentence removed since it's misleading") -- "Text you placed yourself stays, and your label
// choices are kept either way" implied this row decides what survives, which it does not.
$ec_lang['lpn_settings_label_max_width_tip']='برچسب‌ها فقط تا زمانی که نمای نقشه به این پهنا یا باریک‌تر باشد ترسیم می‌شوند. برای ترسیم در هر بزرگ‌نمایی، جعبه را خالی بگذارید. برای آنکه در هیچ بزرگ‌نمایی هرگز برچسبی ترسیم نشود 0 وارد کنید.';
// **"ALWAYS SHOW", NOT "ALWAYS SHOW LABELS"** (Tom, 2026-09-23 (a)) -- shared as the placeholder
// for both the all-labels row above and the customer row (lpn_labels_customer_width_tip's row),
// so a word this generic does not need "labels" or "customer labels" to say what a blank box means.
$ec_lang['lpn_settings_label_always']='همیشه نمایش داده شود';
// **THE ONE MAXIMUM-SYMBOL-SIZE RULE** (Task 705, his own wording, 2026-09-22: *"Prevent nodes from
// scaling larger than __ times the length of the __ percentile pipe"*). Split across three keys
// because the row holds two number boxes; the row label is the leading fragment, `_mid` sits
// between the boxes and `_post` follows the second one (which is shown as a percentage, so "20"
// reads as "20% percentile pipe").
$ec_lang['lpn_settings_symbol_cap_sentence']='جلوگیری از بزرگ‌تر شدن گره‌ها بیش از {n} برابر طول {p} صدک لوله';
$ec_lang['lpn_settings_symbol_cap_tip']='گره‌ها وقتی قطر نقشه‌ایشان به این تعداد برابر طول لوله در این صدک از همهٔ طول لوله‌های شبکه برسد، از نگه داشتن اندازهٔ صفحه‌ای خود بازمی‌ایستند. فراتر از آن نقطه روی نقشه، گره‌ها، لوله‌ها و نمادهای دیگر با کوچک‌نمایی روی صفحه کوچک می‌شوند. مخزن‌ها و تانک‌ها استثنا هستند و اندازهٔ صفحه‌ای خود را در هر بزرگ‌نمایی نگه می‌دارند.';
// Fading the symbols (not the labels) is a LAYOUT aid: it lets a backdrop aerial or plan show
// through the network while you place nodes on top of it (Tom, 2026-07-30).
$ec_lang['lpn_settings_symbol_opacity']='تیرگی نماد (۰ تا ۱)';
// The counterpart control: fade the backdrop image so a busy or dark one stops swallowing the
// network drawn over it (Tom, 2026-07-30).
$ec_lang['lpn_settings_backdrop_opacity']='تیرگی تصویر پس‌زمینه (۰ تا ۱)';
// Task 617: a display-time filter on the street or satellite tiles only; the drawing and the credit are untouched.
$ec_lang['lpn_settings_basemap_style']='سبک نقشهٔ پایه';
$ec_lang['lpn_basemap_style_normal']='عادی';
$ec_lang['lpn_basemap_style_muted']='ملایم';
$ec_lang['lpn_basemap_style_faded']='محو';
$ec_lang['lpn_basemap_style_grayscale']='خاکستری';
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
$ec_lang['lpn_settings_legend_position']='جای‌گاه راهنمای برچسب‌ها';
// ROADMAP Task 529. Tom, 2026-08-25, after a phone session: *"one of the legend placement options
// must be 'Off'... Especially the labels legend. With all the control we have given the user, the
// legend is of less value now compared to when we were distinguishing coloured numbers."*
// It sits in the placement dropdown, not beside it as a checkbox, because where the box goes and
// whether it goes anywhere are one decision.
$ec_lang['lpn_settings_legend_off']='هیچ‌کدام';
// Split from `lpn_settings_legend_off` 2026-09-02 (Task 573 Wave 0). One key served a legend
// POSITION list and a leader-snap ANGLE list; English 'Off' covers both and Spanish does not
// (Ninguno for a position, Desactivado for a switch), so one of the two selects was going to be
// wrong in most of the 26.
$ec_lang['lpn_settings_snap_off']='خاموش';
$ec_lang['lpn_settings_legend_top_left']='بالا چپ';
$ec_lang['lpn_settings_legend_top_right']='بالا راست';
$ec_lang['lpn_settings_legend_middle_left']='وسط چپ';
$ec_lang['lpn_settings_legend_middle_right']='وسط راست';
$ec_lang['lpn_settings_legend_bottom_left']='پایین چپ';
$ec_lang['lpn_settings_legend_bottom_right']='پایین راست';
$ec_lang['lpn_settings_color_node_field']='رنگ گره';
$ec_lang['lpn_settings_color_link_field']='رنگ لوله';
$ec_lang['lpn_settings_color_ramp']='طرح رنگ';
$ec_lang['lpn_settings_color_credits']='اعتبارها';
$ec_lang['lpn_color_ramp_epanet']='آبی به قرمز (EPANET)';
$ec_lang['lpn_color_ramp_viridis']='بنفش به زرد (تشخیص آسان‌تر رنگ‌ها از یکدیگر)';
$ec_lang['lpn_color_ramp_gray']='خاکستری روشن به تیره';
$ec_lang['lpn_settings_color_reverse']='برعکس کردن ترتیب رنگ‌ها';
$ec_lang['lpn_color_none']='بدون رنگ';
$ec_lang['lpn_settings_color_key_position']='موقعیت راهنمای رنگ';
$ec_lang['lpn_settings_color_breaks']='حدود باندهای رنگ';
$ec_lang['lpn_settings_color_equal_intervals']='بازه‌های مساوی';
$ec_lang['lpn_settings_color_equal_counts']='شمار مساوی';
$ec_lang['lpn_settings_color_no_values']='هنوز مقداری برای کار وجود ندارد. ابتدا شبکه را حل کنید.';
$ec_lang['lpn_confirm_restore_defaults']='همهٔ تنظیمات (پیشوندهای شناسه، مقدارهای آغازین، تنظیمات حل‌کننده، ظاهر نقشه، جای راهنمای رنگ و برچسب‌های نمایان) به مقدارهای اصلی بازنشانی شوند؟ شبکهٔ شما تغییر نمی‌کند. تنظیمات به پروژهٔ باز تعلق دارند، پس پروژه‌های دیگر بی‌تأثیر می‌مانند.';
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
$ec_lang['lpn_settings_wipe_btn']='از نو آغاز کنید';
$ec_lang['lpn_confirm_wipe']='از نو آغاز شود، و همه‌چیز ذخیره‌شده برای این صفحه پاک شود: هر پروژه، هر تصویر پس‌زمینه، همهٔ تنظیمات، و انتخاب‌های واحد شما؟ صفحه دقیقاً همان‌طور بارگذاری می‌شود که یک بازدیدکنندهٔ کاملاً تازه می‌بیند. این کار قابل بازگشت نیست.';

// Share this calculation (ROADMAP Task 228). template_share_link and template_share_copied were
// RETIRED in Task 438 Wave 0: the duplicate control under the Printable Title is gone, the
// navbar's calc_copy_link is the only way to copy a link, and two labels for one behaviour would
// have invited 26 translators to invent a distinction the code does not have. This one survives
// because lib/Menus.lib.php still reads it for the manual-copy box.
$ec_lang['template_share_manual']='این پیوند را کپی کنید:';

// Extended-period simulation: the clock, the run, and the control that steps through it
// (ROADMAP Task 248 and its 248.01 child). The seven settings keep EPANET's own names, because a
// reader who has used EPANET recognises them and a reader who has not is no worse off for a plain
// two-word phrase. Times are written the way EPANET writes them, so the tip has to say that a
// plain number means hours.
$ec_lang['lpn_time_menu']='زمان';
// lpn_time_menu_tip was DELETED on 2026-09-08 (Tom: "Time menu tip: Delete."). It named the bottom
// pane's Time tab, that tab is gone, and it had been supplied to pageConfig and read by nothing
// since. Removed from all 27 language files and from the pageConfig supply in the same pass.
$ec_lang['lpn_time_duration']='کل مدت اجرا';
$ec_lang['lpn_time_hyd_step']='گام زمانی هیدرولیکی';
$ec_lang['lpn_time_pattern_step']='گام زمانی الگو';
$ec_lang['lpn_time_pattern_start']='زمان آغاز الگو';
$ec_lang['lpn_time_report_step']='گام زمانی گزارش';
$ec_lang['lpn_time_report_start']='زمان آغاز گزارش';
$ec_lang['lpn_time_clock_start']='ساعت در لحظهٔ آغاز';
$ec_lang['lpn_time_statistic']='آماره';
$ec_lang['lpn_time_stat_none']='هیچ‌کدام';
$ec_lang['lpn_time_stat_averaged']='میانگین';
$ec_lang['lpn_time_stat_minimum']='کمینه';
$ec_lang['lpn_time_stat_maximum']='بیشینه';
$ec_lang['lpn_time_stat_range']='دامنه';
$ec_lang['lpn_time_clock_day']='روز {day}، {clock}';
$ec_lang['lpn_time_format_tip']='زمان را به‌صورت ساعت و دقیقه بنویسید، مانند 2:30. یک عدد ساده به معنای ساعت است، پس 8 یعنی هشت ساعت. نیم ساعت می‌شود 0:30.';
$ec_lang['lpn_time_running']='در حال اجرای شبیه‌سازی بازهٔ زمانی.';
// lpn_time_no_engine says "connect to the internet", which is true only offline. For the other causes
// of a failed extended period run the same note ends in {reason}, one of the three sentences below.
$ec_lang['lpn_time_engine_fetch_failed']='دریافت حل‌کنندهٔ EPANET ناموفق بود. برای تلاش دوباره صفحه را بازبارگذاری کنید؛ ممکن است یک فایروال، پروکسی یا افزونهٔ مرورگر آن را مسدود کرده باشد.';
$ec_lang['lpn_time_engine_start_failed']='مرورگر از راه‌اندازی حل‌کنندهٔ EPANET خودداری کرد. ممکن است WebAssembly با یک تنظیم امنیتی یا یک افزونه خاموش شده باشد.';
$ec_lang['lpn_time_engine_run_failed']='اجرای EPANET ناموفق بود. این یک نقص در این صفحه است؛ برای گزارش آن از پیوند {wrong} استفاده کنید.';
$ec_lang['lpn_time_slider']='زمان سپری‌شدهٔ شبیه‌سازی';
$ec_lang['lpn_time_no_period']='این پروژه هیچ شبیه‌سازی بازهٔ زمانی‌ای تنظیم‌شده ندارد، پس تنها یک لحظه برای نمایش وجود دارد. برای اجرای یک شبیه‌سازی بازهٔ زمانی، یک کل مدت اجرا را در تنظیمات، محاسبه، زمان تعیین کنید.';
$ec_lang['lpn_time_first']='برو به آغاز';
$ec_lang['lpn_time_prev']='یک گام به عقب';
$ec_lang['lpn_time_play']='اجرا';
$ec_lang['lpn_time_play_tip']='پخش پویانمایی';
$ec_lang['lpn_time_pause_tip']='مکث پویانمایی';
$ec_lang['lpn_time_pause']='مکث';
$ec_lang['lpn_time_next']='یک گام به جلو';
$ec_lang['lpn_time_last']='برو به پایان';
$ec_lang['lpn_time_tank']='تانک';
$ec_lang['lpn_time_level']='تراز آب';
$ec_lang['lpn_time_run']='محاسبه';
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
$ec_lang['lpn_time_run_done']='اجرا پایان یافت. زمان‌های گزارش‌دهی: {frames}. زمان صرف‌شده: {secs} ثانیه.';
$ec_lang['lpn_time_runbox_hide']='این جعبه را دوباره نشان نده';
$ec_lang['lpn_settings_runbox']='نمایش جعبهٔ پیشرفت اجرا';
$ec_lang['lpn_settings_runbox_tip']='جعبه‌ای که پیشرفت و نتیجهٔ یک اجرا را گزارش می‌کند. با خاموش بودن آن، اجرای پایان‌یافته همان را چند ثانیه در خط وضعیت می‌گوید. این یک تنظیم برای این مرورگر است، نه برای پروژه.';
$ec_lang['lpn_time_run_failed']='اجرا به پایان نرسید، پس برای زمان‌های بعدی نتیجه‌ای وجود ندارد.';
$ec_lang['lpn_time_run_report']='اجرا: گزارش';
$ec_lang['lpn_time_run_report_copied']='کپی شد';
$ec_lang['lpn_time_run_report_tip']='گزارشی که EPANET برای آخرین اجرا نوشته است، کلمه به کلمه: آیا همگرا شد، و هر هشداری. متن را حل‌کنندهٔ EPANET تولید می‌کند، نه این صفحه.';

$ec_lang['lpn_time_speed']='سرعت';
$ec_lang['lpn_time_speed_tip']='سرعت پخش';

// ---- The Settings box (ROADMAP Task 441) ----------------------------------------------------
// One box for everything that belongs to the whole project: Labels, Settings, Time and Coloring,
// with an index down the left and a search across the top. The section titles are not new keys --
// each borrows the name it already had (lpn_tool_labels, lpn_tool_settings, lpn_time_menu,
// lpn_settings_colors), so the box cannot drift from the doors that open it.
$ec_lang['lpn_settings_search']='جست‌وجوی تنظیمات';
// **AND-OF-WORDS, STATED AS SUCH** (Tom, 2026-09-23 (g): "can Settings filter work as an AND word
// search? I think it currently works as an entire string search."). It did -- filterSetboxContainer()
// tested the whole typed string as one substring. It now splits on whitespace and requires every
// word somewhere in a row's own searchable text (setboxUnitText()'s name+tip+aria-label+placeholder
// join), so "zoom label" finds a row without either word next to the other. His own sentence is the
// tip, verbatim.
$ec_lang['lpn_settings_search_tip']='یک واژه یا چند واژه وارد کنید تا تنظیماتی که همهٔ آن‌ها را نام می‌برند نمایش داده شوند.';
$ec_lang['lpn_settings_no_match']='هیچ تنظیمی آن واژه را در بر ندارد.';
// The grab strip between the two panes (ROADMAP Task 576). An aria-label, so it is a NAME rather
// than an instruction: what the control adjusts, not how to operate it.
$ec_lang['lpn_setbox_divider']='عرض فهرست بخش‌های تنظیمات';
$ec_lang['lpn_rpane_empty']='هنوز چیزی اینجا جای‌گیری نشده است. هر چیزی که به کل پروژه تعلق دارد، در تنظیمات است.';
$ec_lang['lpn_time_settings_open']='تنظیمات زمان';

// ---- The Settings box's four categories (ROADMAP Task 441, restructured) ---------------------
// Tom, 2026-08-18, using the box for the first time: the four sections it opened with were the
// four panels it had absorbed, which is a history rather than a structure. These are his own
// groupings. THERE IS NO SECTION CALLED "SETTINGS": the box is Settings, so nothing inside it
// repeats the word.
// "Symbology" is the standard word -- QGIS, ArcGIS and Bentley all use it -- and covers both the
// colour a value is drawn in and the label printed beside it.
// "Hydraulics" is EPANET's own name for the friction-method/accuracy/engine group, which also
// leaves room for its siblings (Quality, Reactions) as they arrive.
$ec_lang['lpn_settings_sec_symbology']='بصری‌سازی';
$ec_lang['lpn_settings_sec_assets']='المان‌ها';
$ec_lang['lpn_settings_sec_calculation']='محاسبه';
// ROADMAP Task 247. A customer label's CONTENT is the node rows above it (Tom: "Customer labels
// would follow Node styles"), so this section has one control and no checkboxes: how close the
// view has to be before a service is worth lettering.
$ec_lang['lpn_settings_sym_customer']='مشترک';
$ec_lang['lpn_labels_customer_note']='برچسب مشترک مقدارهای برگزیده در اینجا را نشان می‌دهد. با همان اندازهٔ متن هر برچسب دیگر روی نقشه رسم می‌شود.';
// **THE ROW NAME IS lpn_settings_label_max_width NOW, NOT A KEY OF ITS OWN** (Tom, 2026-09-23:
// "Make the Customer labels and All labels zoom limits settings interfaces identical... Both to
// say 'Show labels when zoomed to this map width or less'"). KEY DELETED: lpn_labels_customer_width
// -- nothing renders it and nothing checks it; it was untranslated in every other language, so
// deleting it costs no translation. The tip stays its own key, since its WORDS differ from the
// all-labels tip (this row's own gate, plus the (e) qualifier that the all-labels limit wins).
$ec_lang['lpn_labels_customer_width_tip']='برچسب‌های مشترک فقط تا زمانی که نمای نقشه به همین پهنا یا باریک‌تر باشد رسم می‌شوند. جعبه را خالی بگذارید تا در هر بزرگ‌نمایی رسم شوند. 0 تایپ کنید تا هرگز، در هیچ بزرگ‌نمایی‌ای، برچسب مشترک رسم نشود. اگر این عدد از تنظیم مشابه برای همهٔ برچسب‌ها بزرگ‌تر باشد، اثری ندارد.';
// ROADMAP Task 247. The capture button beside the width above (Tom, 2026-09-19: "Widest view: Add a
// 'Use current view' button like the other one we restored in a different branch."). The SAME key
// name and the same words as that control, deliberately: it is one idea and a reader who has met it
// once must not have to learn a second wording for it.
$ec_lang['lpn_settings_label_use_view']='استفاده از نمای کنونی';
$ec_lang['lpn_settings_page']='صفحه';
$ec_lang['lpn_saved_project']='همراه پروژه ذخیره می‌شود';
$ec_lang['lpn_saved_browser']='در این مرورگر ذخیره می‌شود';
$ec_lang['lpn_saved_session']='ذخیره نمی‌شود';
$ec_lang['lpn_settings_hydraulics']='هیدرولیک';
$ec_lang['lpn_settings_quality']='کیفیت آب';
$ec_lang['lpn_settings_quality_track']='پارامتر کیفیت';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_quality_track_tip']='انتخاب کنید اجرا چه چیزی را در طول لوله‌ها دنبال کند: چه مدت آب در سیستم بوده، از کجا آمده، یا مادهٔ شیمیایی‌ای که هنگام حرکت واکنش می‌دهد. تنها ماده به ضرایب نیاز دارد.';
$ec_lang['lpn_settings_quality_source']='گره ردیاب';
$ec_lang['lpn_settings_quality_source_tip']='گره‌ای که آب آن ردیابی می‌شود. سپس هر گرهٔ دیگر سهم آبی را که از آن گره آمده نشان می‌دهد.';
$ec_lang['lpn_quality_none']='هیچ‌چیز';
$ec_lang['lpn_quality_trace']='ردیابی منبع';
$ec_lang['lpn_quality_chemical']='مادهٔ شیمیایی‌ای که واکنش می‌دهد';
$ec_lang['lpn_quality_needs_run']='کیفیت آب همراه با حرکت آب در طول لوله‌ها منتقل می‌شود، پس به یک شبیه‌سازی بازهٔ زمانی نیاز دارد: موتور EPANET و یک کل مدت اجرا. یک کل مدت اجرا زیر زمان تعیین کنید، سپس دکمهٔ محاسبه را بزنید.';
// **THE CHEMICAL / REACTION MODE** (ROADMAP Task 566, dev/water-quality.md). EPANET's own words
// throughout: bulk and wall reaction coefficient, initial quality, concentration. The unit of a
// concentration is TEXT the document states beside the chemical name and is never converted, which
// is why there is no unit family and no unit key here.
// R-323: "Our interface is very clear that these don't matter to the calculations. But
// explanation aside, our interface is arguably less friendly than EPANET because they have a
// dropdown for Mass Units ... and they don't 'require' the chemical name." Split into a name (this
// key) and a Mass units dropdown (lpn_quality_mass_units) below, matching EPANET's own Parameter
// and Mass Units fields; the name is optional, exactly as EPANET's own is.
$ec_lang['lpn_quality_chemical_name']='مادهٔ شیمیایی و واحدها';
$ec_lang['lpn_quality_chemical_name_tip']='مادهٔ شیمیایی ردیابی‌شده، برای نمونه کلر. برای استفاده از برچسب پیش‌فرض EPANET، یعنی Chemical، آن را خالی بگذارید. در گزارش‌ها نشان داده می‌شود، اما در محاسبه‌ها به کار نمی‌رود.';
$ec_lang['lpn_quality_mass_units']='واحدهای جرم';
$ec_lang['lpn_quality_mass_units_tip']='بخش واحد ورودی کیفیت، از میان دو گزینهٔ EPANET.';
$ec_lang['lpn_quality_unit_ug']='µg/L';
// R-322: "Quality tolerance: I don't see this in our interface. Is it missing?" "Relative
// diffusivity: I don't see this in our interface. Is it missing?" Both were carried in the file
// and handed to the engine with no box to read or change them from; EPANET's own names and its own
// defaults (0.01 and 1.0), shown only for a chemical, which is all either one means anything to.
$ec_lang['lpn_quality_tolerance']='رواداری کیفیت';
$ec_lang['lpn_quality_tolerance_tip']='اختلاف غلظتی که پایین‌تر از آن EPANET دو بستهٔ مجاور آب را یکی می‌گیرد. خالی یعنی استفاده از پیش‌فرض EPANET که 0.01 است.';
// R-323: "We could put it in Properties, Find, and Tables as '{chemical} concentration', and that
// would be very cool." One template, read by qualityLabel() everywhere a concentration is named.
$ec_lang['lpn_quality_named_concentration']='غلظت {chemical}';
// R-349, the link half of R-323: linkQualityLabel()'s named-chemical case. A whole template
// ("Average" is never glued to lpn_quality_named_concentration's own string at render time).
$ec_lang['lpn_quality_named_avg_concentration']='غلظت میانگین {chemical}';
$ec_lang['lpn_quality_initial']='کیفیت اولیه';
// Edited by TGH 2026-09-07
$ec_lang['lpn_quality_initial_tip']='مقدار مادهٔ شیمیایی در این گره هنگام آغاز اجرا. مخزن این مقدار را در کل اجرا نگه می‌دارد، که شیوهٔ معمول بیان باقیماندهٔ خروجی از یک تصفیه‌خانه است. خالی یعنی 0.';
$ec_lang['lpn_result_concentration']='غلظت';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_concentration_tip']='مقدار مادهٔ شیمیایی باقی‌مانده در این نقطه پس از انتقال و واکنش. واحدها همان‌هایی هستند که همراه نام ماده در تنظیمات، محاسبه، کیفیت آب وارد شده‌اند.';
// **THE BOOSTER DOSE AND THE TANK MIXING MODEL** (ROADMAP Task 579), EPANET's `[SOURCES]` and
// `[MIXING]`. EPANET's own words throughout, and its own four source types and four mixing models,
// because an engineer choosing between them is choosing between real pieces of equipment and real
// tank behaviour. A source strength has no unit family for the same reason an initial quality has
// none: it is written in the units named beside the chemical, and nobody converts it.
$ec_lang['lpn_source_type']='نوع منبع';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_type_tip']='چه نوع دوزی این گره روی آبی که از آن عبور می‌کند اعمال می‌کند. غلظت با آب واردشده به شبکه در این‌جا طوری رفتار می‌کند که گویی به مقدار کیفیت منبع رسیده است. دوز جرمی هر دقیقه مقداری جرم از ماده می‌افزاید، صرف‌نظر از دبی. دوز نقطه‌تنظیم غلظت خروجی از این گره را تا مقدار کیفیت منبع بالا می‌برد و نه بیشتر. دوز متناسب با دبی مقدار کیفیت منبع را به هرچه از پیش در آب هست می‌افزاید.';
// R-350: "Source type should default to none... it's ignored if Source Quality is blank." The
// disabled state's own word, shown only while the box beside it carries no quality.
$ec_lang['lpn_source_type_none']='هیچ‌کدام';
$ec_lang['lpn_source_type_concen']='غلظت';
$ec_lang['lpn_source_type_mass']='دوز جرمی';
$ec_lang['lpn_source_type_setpoint']='دوز نقطه‌تنظیم';
$ec_lang['lpn_source_type_flowpaced']='دوز متناسب با دبی';
$ec_lang['lpn_source_quality']='کیفیت منبع';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_quality_tip']='شدت دوز. برای هر نوع جز تقویت‌کنندهٔ جرمی این یک غلظت است، با واحدهایی که کنار مادهٔ شیمیایی در تنظیمات، محاسبه، کیفیت آب آمده؛ برای تقویت‌کنندهٔ جرمی، یک دبی جرمی در دقیقه است. خالی یعنی منبع مادهٔ شیمیایی وجود ندارد، که از نظر عملکرد معادل 0 است.';
$ec_lang['lpn_source_pattern']='الگوی منبع';
$ec_lang['lpn_source_pattern_tip']='الگوی زمانی‌ای که دوز را در طول اجرا مقیاس‌بندی می‌کند، برای تغذیه‌ای که ثابت نیست. نداشتن الگو یعنی دوز در هر گام یکسان است.';
$ec_lang['lpn_mixing_model']='مدل اختلاط';
$ec_lang['lpn_mixing_model_tip']='مدل چگونگی مخلوط شدن آبی که از پیش در این تانک است با جریان ورودی. اختلاط کامل، همهٔ جریان ورودی را بی‌درنگ با کل حجم تانک مخلوط می‌کند. اختلاط دو‌محفظه‌ای نخست یک ناحیهٔ ورودی را پر می‌کند و سرریز را به ناحیهٔ اصلی می‌دهد. جریان پیستونی FIFO آب را به ترتیب ورود تخلیه می‌کند. جریان پیستونی LIFO آن را روی هم می‌انبارد، پس آخرین آب ورودی نخستین آب خروجی است. این انتخاب بر سن آب و باقیمانده اثر می‌گذارد، نه بر فشار یا دبی.';
$ec_lang['lpn_mixing_mixed']='اختلاط کامل';
$ec_lang['lpn_mixing_2comp']='اختلاط دو‌محفظه‌ای';
$ec_lang['lpn_mixing_fifo']='جریان پیستونی FIFO';
$ec_lang['lpn_mixing_lifo']='جریان پیستونی LIFO';
$ec_lang['lpn_mixing_fraction']='کسر اختلاط';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mixing_fraction_tip']='سهمی از حجم تانک که منطقهٔ ورودی اشغال می‌کند، بین ۰ و ۱. تنها اختلاط دو‌محفظه‌ای از آن استفاده می‌کند. آن را خالی بگذارید تا کل تانک منطقهٔ ورودی باشد، همان‌چیزی که EPANET فرض می‌کند.';
$ec_lang['lpn_reaction_bulk']='ضریب واکنش حجمی';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_bulk_tip']='واکنش در بدنهٔ آب (راهنمای EPANET را ببینید)، برای هر لوله و تانکی که ضریب جداگانه ندارد به کار می‌رود. عدد منفی ماده را تجزیه می‌کند و عدد مثبت آن را می‌افزاید. خالی یعنی واکنش توده‌ای وجود ندارد.';
$ec_lang['lpn_reaction_wall']='ضریب واکنش دیواره';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_wall_tip']='واکنش در دیوارهٔ لوله، برای هر لوله‌ای که ضریب خودش را ندارد استفاده می‌شود. عددی منفی ماده را تجزیه می‌کند. واکنش مرتبهٔ اول است مگر آن‌که یک فایل واردشدهٔ EPANET مرتبهٔ دیگری را بیان کند، پس ضریب طولی در روز است، نوشته‌شده در واحد طول پروژه. جعبهٔ خالی یعنی واکنش دیواره‌ای وجود ندارد.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_pipe_tip']='مخصوص همین لوله. آن را خالی بگذارید تا لوله از ضریب تنظیم‌شده برای کل شبکه در تنظیمات، کیفیت آب استفاده کند.';
// The tank's own coefficient. EPANET's Tank properties call it exactly this, and the popup it
// stands in is a tank's, so the word "tank" would only be said twice.
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_tank_tip']='واکنش در آب نگه‌داشته‌شده در این تانک، به‌صورت نرخی بر حسب 1/روز. عدد منفی ماده را تجزیه می‌کند و عدد مثبت آن را می‌افزاید. آب در تانک بسیار بیشتر از هر لوله‌ای می‌ماند، پس اغلب باقیمانده در همین‌جا از دست می‌رود. خالی یعنی استفاده از ضریب واکنش توده‌ای که برای کل شبکه در تنظیمات، محاسبه، کیفیت آب تعیین شده است.';
// Three column headings, in tables whose tab already says what the parts are. Column width is king,
// so each drops the word "coefficient" that the popup label carries in full.
$ec_lang['lpn_reaction_bulk_short']='واکنش حجمی';
$ec_lang['lpn_reaction_wall_short']='واکنش دیواره';
$ec_lang['lpn_reaction_tank_short']='واکنش';
// The two unit words the coefficient labels are built from. Translatable, because the abbreviation
// for a day is not the same word everywhere.
$ec_lang['lpn_reaction_per_day']='1/روز';
$ec_lang['lpn_reaction_day']='روز';
// **THE FIVE A FILE COULD STATE AND NOTHING COULD SHOW** (Task 593). Net2 and Net3 both state all
// five; they parsed, round-tripped and reached the engine all along, and only the reader was
// missing. **Each tip says what the number DOES to the coefficients rather than restating the
// label**, because every one of these changes what a coefficient MEANS rather than scaling it --
// which is the whole reason the roadmap called a bare row worse than no row.
$ec_lang['lpn_reaction_order_bulk']='مرتبهٔ واکنش تودهٔ آب';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_order_bulk_tip']='نمایی که غلظت برای واکنش در بدنهٔ آب به توان آن می‌رسد. هر عدد حقیقی مجاز است. ۱ مقدار پیش‌فرض است و برای بیشتر مدل‌سازی‌های افت کلر به کار می‌رود. ۰ نرخ را از میزان وجود مادهٔ شیمیایی مستقل می‌کند.';
$ec_lang['lpn_reaction_order_tank']='مرتبهٔ واکنش مخزن';
// **TANK REACTION ORDER EXISTS, AND THE TIP NOW SAYS WHERE** (Tom, 2026-09-07:
// "I am not finding that there is such a thing as tank reaction order. Please investigate."). It is
// EPANET's own `ORDER TANK` line in `[REACTIONS]`, and `EN_TANKORDER` in the toolkit; what it is
// missing is a box in EPANET's own interface, which is why looking for it there finds nothing. The
// tip carried a byte-identical copy of the BULK order tip until 2026-09-08, so it also never said
// what makes a tank order a separate number from a bulk one.
//
// The EPANET mention earns its place under the 2026-09-06 rule: a reader standing on this row who
// went looking for it in EPANET and did not find it is experiencing exactly that right now.
$ec_lang['lpn_reaction_order_tank_tip']='نمایی که غلظت برای واکنش در آب نگه‌داشته‌شده در یک تانک به آن توان می‌رسد، جدا از مرتبهٔ واکنش توده‌ای تا یک تانک بتواند با مرتبه‌ای متفاوت از لوله‌ها واکنش دهد. هر عدد حقیقی مجاز است، و 1 پیش‌فرض است. EPANET آن را در یک فایل به‌صورت ORDER TANK بیان می‌کند و در رابط EPANET ورودی برای آن ندارد.';
$ec_lang['lpn_reaction_order_wall']='مرتبهٔ واکنش دیواره';
// Edited by TGH 2026-09-07
// R-324: "Our Wall reaction order tip is wrong. We need to say '1 means that the wall reaction is
// dependent on the concentration in the bulk flow. 0 means it is not.'" His exact words.
$ec_lang['lpn_reaction_order_wall_tip']='۱ یعنی واکنش دیواره طبق ضریب (یا ضرایب) داده‌شده رخ می‌دهد. ۰ یعنی رخ نمی‌دهد. این یک کلید روشن و خاموش است. مقدار پیش‌فرض ۱ است.';
$ec_lang['lpn_reaction_order_zero']='۰، مرتبهٔ صفر';
$ec_lang['lpn_reaction_order_first']='۱، مرتبهٔ اول';
// **EPANET'S OWN HELP SAYS "Limiting Concentration"** (Tom, 2026-09-08, having checked it:
// *"Purge 'potential' from this subject."*). Three translators independently rendered the old
// English as a concentration, against the words in front of them, which is what sent him to the
// help. `Limiting Potential` is still the KEYWORD in an EPANET file's [REACTIONS] section and is
// still written and read verbatim there; this is the label a person reads.
$ec_lang['lpn_reaction_limiting']='پتانسیل محدودکننده';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_limiting_tip']='غلظتی که مادهٔ شیمیایی به‌سوی آن حرکت می‌کند، به‌جای آنکه به سمت صفر تجزیه شود یا بی‌پایان رشد کند. با نزدیک‌شدن آب به آن، واکنش کند می‌شود و همان‌جا متوقف می‌شود. واحدها را یکسان نگه دارید. اگر خالی بماند، محدودیتی وجود ندارد.';
$ec_lang['lpn_reaction_rough_corr']='همبستگی زبری';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_rough_corr_tip']='ضریبی که ضریب واکنش دیواره را با زبری هر لوله همبسته می‌کند، پس لولهٔ زبرتر سریع‌تر واکنش می‌دهد. وقتی تنظیم شود، برای هر لوله از روی زبری آن ضریب دیواره محاسبه می‌شود، و ضریب دیوارهٔ واحد بالا به کار نمی‌رود. اگر خالی باشد به کار نمی‌رود.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_note']='این صفحه ضریب واکنش پیش‌فرضی از خود ارائه نمی‌دهد. آزمون استانداردی برای آن وجود ندارد، و مقادیر میدانی منتشرشده برای یک نوع آب یکسان تا ده برابر باهم تفاوت دارند، پس عددی که این‌جا داده شود به‌عنوان یک توصیه خوانده می‌شود. مقداری را که اندازه‌گیری کرده‌اید یا می‌توانید به آن استناد کنید وارد کنید، یا برای مادهٔ شیمیایی‌ای که واکنش نمی‌دهد جعبه‌ها را خالی بگذارید.';
// **PUMP ENERGY AND COST** (ROADMAP Task 566, dev/pump-energy.md). EPANET's own words: efficiency,
// price, demand charge, energy pattern. The one section of this page whose answer is money, so the
// wording has to be careful in two places: there is no default price and the note says why, and the
// currency is a LABEL the user types, never a unit this page converts.
$ec_lang['lpn_settings_energy']='انرژی';
// The Reports fly-out (Tom, 2026-09-04). The parent says "report" once, so no row under it has to;
// the BOX titles still name the objects themselves, which is why lpn_energy_title and
// lpn_time_run_report keep the word and lpn_energy_menu and lpn_reports_epanet do not.
$ec_lang['lpn_reports_menu']='گزارش‌ها';
// Edited by TGH 2026-09-07
// Row label only (the box title is lpn_time_run_report). Tom, 2026-10-07: no row carries '(EPANET)';
// the tips say where a report comes from. Run is EPANET's verbatim report.
$ec_lang['lpn_reports_epanet']='اجرا';
$ec_lang['lpn_energy_title']='پمپ: گزارش انرژی';
$ec_lang['lpn_energy_menu']='انرژی پمپ';
$ec_lang['lpn_energy_efficiency']='بازده پمپ (درصد)';
$ec_lang['lpn_energy_efficiency_tip']='بازده سیم‌تا‌آب که برای هر پمپی که منحنی بازده ندارد استفاده می‌شود. EPANET وقتی مقداری بیان نشود، 75 درصد را به کار می‌برد.';
$ec_lang['lpn_energy_price']='قیمت برق';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_tip']='هزینهٔ یک کیلووات‌ساعت. برای هر پمپی که قیمت جداگانه ندارد اعمال می‌شود. خالی یعنی 0.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_pump_price_tip']='هزینهٔ یک کیلووات‌ساعت در این پمپ. خالی یعنی استفاده از قیمت تعیین‌شده برای کل شبکه در تنظیمات، انرژی.';
$ec_lang['lpn_energy_price_pattern']='الگوی قیمت';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_pattern_tip']='الگویی که قیمت را در هر گام الگو ضرب می‌کند، که همین‌گونه یک نرخ کم‌مصرف بیان می‌شود. آن را خالی بگذارید تا یک قیمت در طول کل اجرا ثابت بماند.';
$ec_lang['lpn_energy_demand_charge']='هزینهٔ اوج مصرف';
$ec_lang['lpn_energy_demand_charge_tip']='به ازای هر kW، برای بار اوج مورد تقاضای پمپ‌ها';
$ec_lang['lpn_energy_currency']='واحد پول';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_currency_tip']='متنی که کنار هر مقدار هزینه چاپ می‌شود. فقط یک برچسب است؛ در سراسر یک واحد پول استفاده کنید.';
$ec_lang['lpn_energy_kwh']='kWh';
$ec_lang['lpn_energy_kw']='kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_note']='این صفحه قیمت پیش‌فرضی از خود ارائه نمی‌دهد. هزینهٔ برق به شرکت آب، کشور، ساعت و سال بستگی دارد، پس عددی که این‌جا داده شود به‌عنوان یک توصیه خوانده می‌شود. قیمت را از تعرفهٔ خودتان وارد کنید.';
$ec_lang['lpn_energy_needs_run']='انرژی پمپ، توان انتگرال‌گرفته‌شده در طول اجراست، پس به یک شبیه‌سازی بازهٔ زمانی نیاز دارد: موتور EPANET و یک کل مدت اجرا. یک کل مدت اجرا را در تنظیمات، محاسبه، زمان تعیین کنید، دکمهٔ محاسبه را بزنید، سپس آب، گزارش‌ها، انرژی پمپ را باز کنید.';
$ec_lang['lpn_energy_no_pumps']='این شبکه هیچ پمپی ندارد، پس چیزی برق نمی‌کشد.';

// ---- The scenario comparison (the planning engineer's wish-list row 2) ------------------------
// One row per scenario, solved from a copy. The two column headings this borrows rather than
// re-keying are lpn_scenario_label and lpn_scenario_overrides, which already name the same two
// things in the scenario menu.
$ec_lang['lpn_scncmp_title']='مقایسهٔ سناریوها';
$ec_lang['lpn_scncmp_menu_tip']='جدول سناریوها با شمار مقادیر اختصاصی، کمترین فشار و بیشترین سرعت، و جدولی از نتیجه‌ها بر حسب المان که در صفحه‌گسترده کپی می‌شود';
$ec_lang['lpn_scncmp_running']='در حال حل همهٔ سناریوها…';
$ec_lang['lpn_scncmp_empty']='هنوز چیزی رسم نشده، پس چیزی برای حل کردن نیست.';
$ec_lang['lpn_scncmp_col_maxvelocity']='بیشترین سرعت';
$ec_lang['lpn_scncmp_same']='در همهٔ سناریوها یکسان';
$ec_lang['lpn_scncmp_period_note']='در سناریویی که کل مدت اجرا دارد، کمترین فشار و بیشترین سرعت آن مقادیر حدی کل شبکه در زمان نشان‌داده‌شده است.';
$ec_lang['lpn_scncmp_current']='(اکنون باز است)';
$ec_lang['lpn_scncmp_note']='هر سناریو از روی نسخه‌ای از ترسیم حل می‌شود. هیچ‌چیز این‌جا پروژه را تغییر نمی‌دهد، و سناریویی که در آن کار می‌کنید همان‌گونه که بود باقی می‌ماند.';
$ec_lang['lpn_energy_over']='برای شبیه‌سازی بازهٔ زمانی {time}';
$ec_lang['lpn_energy_col_pump']='پمپ';
$ec_lang['lpn_energy_col_running']='٪ از اجرا';
$ec_lang['lpn_energy_col_effic']='بازده';
$ec_lang['lpn_energy_col_avg_kw']='میانگین kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_col_avg_kw_tip']='میانگین توان مصرفی وقتی این پمپ روشن بود. این میانگین بر بازه‌های خاموشی گرفته نمی‌شود، پس پمپی که بخش زیادی از شبیه‌سازی بازهٔ زمانی خاموش بوده باز هم توانی را که هنگام کارکردن مصرف کرده گزارش می‌کند.';
$ec_lang['lpn_energy_col_peak_kw']='اوج kW';
$ec_lang['lpn_energy_col_cost']='هزینه';
$ec_lang['lpn_energy_total_kwh']='انرژی مصرف‌شده';
$ec_lang['lpn_energy_total_energy_cost']='هزینهٔ انرژی';
$ec_lang['lpn_energy_peak_kw']='اوج مصرف توان';
$ec_lang['lpn_energy_total_demand_charge']='هزینهٔ اوج مصرف';
$ec_lang['lpn_energy_total_cost']='هزینهٔ کل';

// ---- The Status report (ROADMAP Task 716) and the Full report (ROADMAP Task 715) --------------
// EPANET's own Report menu, Status and Full: Status lists what changed over an extended period
// simulation, in time order; Full lists every node and every link at every reporting time step.
// Both read the run's own frames (js/lpn-time.js), so neither is a second computation.
// **THE ROW AND THE BOX TITLE BOTH SAY "Status changes"** (Tom, 2026-10-07), so menu and box agree.
$ec_lang['lpn_reports_status']='تغییرهای وضعیت';
$ec_lang['lpn_reports_status_tip']='جدول زمانی تغییرهای وضعیت خوانده‌شده از گام‌های زمانی EPANET در آخرین شبیه‌سازی بازهٔ زمانی: باز یا بسته شدن پمپ‌ها و شیرها، پر یا خالی شدن تانک‌ها، لبریز شدن یا خشک شدن آن‌ها، و گام‌هایی که کاملاً همگرا نشدند.';
$ec_lang['lpn_status_title']='تغییرهای وضعیت';
$ec_lang['lpn_status_needs_run']='گزارش وضعیت آنچه را در طول یک شبیه‌سازی بازهٔ زمانی تغییر کرده فهرست می‌کند. در تنظیمات، محاسبه، زمان یک کل مدت اجرا تعیین کنید، محاسبه را بزنید، سپس آب، گزارش‌ها، تغییرهای وضعیت را باز کنید.';
$ec_lang['lpn_status_empty']='چیزی در طول این اجرا وضعیت خود را تغییر نداد.';
$ec_lang['lpn_status_col_event']='رویداد';
$ec_lang['lpn_status_opened']='{type} {id} اکنون باز شد';
$ec_lang['lpn_status_closed']='{type} {id} اکنون بسته شد';
$ec_lang['lpn_status_filling']='{type} {id} اکنون در حال پر شدن است';
$ec_lang['lpn_status_emptying']='{type} {id} اکنون در حال خالی شدن است';
$ec_lang['lpn_status_full']='{type} {id} اکنون پر شد';
$ec_lang['lpn_status_dry']='{type} {id} اکنون خالی شد';
$ec_lang['lpn_status_no_converge']='راه‌حل هیدرولیکی در این گام به‌طور کامل همگرا نشد؛ عددهای نشان‌داده‌شده واپسین تکرار آن هستند.';
$ec_lang['lpn_status_note']='از همان اجرای بازهٔ زمانی‌ای خوانده می‌شود که برگهٔ جدول‌ها و گزارش کامل از آن می‌خوانند. فقط یک تغییر فهرست می‌شود، نه هر گام.';

// Same rule as Status above: the row says "Full", the box says "Full report".
$ec_lang['lpn_reports_full']='کامل';
$ec_lang['lpn_reports_full_tip']='جدول همهٔ گره‌ها و اتصال‌ها در هر گام زمانی گزارش آخرین اجرا';
$ec_lang['lpn_full_title']='گزارش کامل';
$ec_lang['lpn_full_needs_run']='گزارش کامل هر گره و هر اتصال را در هر گام زمانی گزارش فهرست می‌کند. محاسبه را بزنید، سپس آب، گزارش‌ها، کامل را باز کنید.';
$ec_lang['lpn_full_note']='یک ردیف برای هر گره یا اتصال در هر گام زمانی گزارش، در واحدهای نشان‌داده‌شده در پنل جدول‌ها. سلول جایی که گره یا اتصال چنین کمیتی ندارد خالی است. بارگیری، کپی یا چاپ هر گام زمانی را دربر می‌گیرد؛ جدول زیر یکی را در هر زمان نشان می‌دهد.';
$ec_lang['lpn_full_step_label']='گام زمانی';
$ec_lang['lpn_full_download_csv']='دانلود CSV';
$ec_lang['lpn_full_print']='چاپ گزارش';
$ec_lang['lpn_full_col_time']='زمان (hr)';
$ec_lang['lpn_full_col_type']='نوع';
$ec_lang['lpn_heading_unit']='{label} ({unit})';
$ec_lang['lpn_result_concentration_short']='غلظت';
$ec_lang['lpn_quality_named_concentration_short']='غلظت {chemical}';
$ec_lang['lpn_full_row_count']='ردیف‌ها ({n}).';

// ---- The Calibration report (ROADMAP Task 601) -------------------------------------------------
// EPANET's Report > Calibration and its three tabbed pages, with EPANET's own column names (EPANET
// 2.2 manual, section 9.6). Mean error is EPANET's term for the mean ABSOLUTE difference. "Num obs"
// is EPANET's own column heading, kept short because results columns are narrow.
// lpn_calib_missing: keep in step with feat/profile-file's lpn_profile_file_missing (Task 604), the same sentence.
$ec_lang['lpn_reports_calib']='کالیبراسیون';
$ec_lang['lpn_reports_calib_tip']='داده‌های میدانی اندازه‌گیری‌شده در یک فایل کالیبراسیون را با واپسین اجرا مقایسه کنید: آمار، نمودار همبستگی و مقایسهٔ میانگین‌ها.';
$ec_lang['lpn_calib_title']='کالیبراسیون: گزارش';
$ec_lang['lpn_calib_param']='پارامتر';
$ec_lang['lpn_calib_param_tip']='کمیتی که فایل کالیبراسیون اندازه می‌گیرد. برای هر پارامتر یک فایل نگه داشته می‌شود.';
$ec_lang['lpn_calib_load']='بارگذاری فایل کالیبراسیون…';
$ec_lang['lpn_calib_load_tip']='یک فایل متنی که در هر خط یک شناسهٔ مکان، یک زمان و یک مقدار اندازه‌گیری‌شده دارد. زمان از آغاز شبیه‌سازی، به ساعت اعشاری یا ساعت:دقیقه، سنجیده می‌شود. نقطه‌ویرگول یک توضیح را آغاز می‌کند. خطی که فقط زمان و مقدار دارد به مکان بالای خود تعلق دارد.';
$ec_lang['lpn_calib_none']='برای این پارامتر هیچ فایل کالیبراسیونی بارگذاری نشده است.';
$ec_lang['lpn_calib_session']='فایل کالیبراسیون فقط برای همین نشست نگه داشته می‌شود. با پروژه یا روی این دستگاه ذخیره نمی‌شود.';
$ec_lang['lpn_calib_file']='{file}: اندازه‌گیری‌ها ({n}) در مکان‌ها ({m}).';
$ec_lang['lpn_calib_units']='مقادیر فایل با واحدهای این پروژه خوانده می‌شوند: {unit}.';
$ec_lang['lpn_calib_missing']='در فایل نام برده شده اما در این شبکه نیست: {ids}.';
$ec_lang['lpn_calib_missing_count']='اندازه‌گیری‌هایی که چون مکانشان در این شبکه نیست کنار گذاشته شدند: {n}.';
$ec_lang['lpn_calib_bad_lines']='خط‌هایی که خوانده نشدند و کنار گذاشته شدند: {lines}';
$ec_lang['lpn_calib_outside']='اندازه‌گیری‌های بیرون از زمان‌هایی که این اجرا گزارش کرد، کنار گذاشته شدند: {n}.';
$ec_lang['lpn_calib_no_value']='اندازه‌گیری‌هایی که در زمانشان مقدار محاسبه‌شده ندارند، کنار گذاشته شدند: {n}.';
$ec_lang['lpn_calib_single']='این یک اجرای تک‌بازه‌ای است، پس هر اندازه‌گیری با تنها نتیجهٔ خود مقایسه می‌شود، هر زمانی که فایل بدهد.';
$ec_lang['lpn_calib_needs_run']='هنوز نتیجه‌ای برای مقایسه نیست. گزارش پس از محاسبهٔ شبکه پر می‌شود.';
$ec_lang['lpn_calib_no_pairs']='هیچ اندازه‌گیری‌ای قابل مقایسه نبود، پس چیزی برای رسم نیست.';
$ec_lang['lpn_calib_tab_stats']='آمار';
$ec_lang['lpn_calib_tab_corr']='نمودار همبستگی';
$ec_lang['lpn_calib_tab_means']='مقایسهٔ میانگین‌ها';
$ec_lang['lpn_calib_col_location']='مکان';
$ec_lang['lpn_calib_col_n']='تعداد مشاهده';
$ec_lang['lpn_calib_col_obs_mean']='میانگین مشاهده‌ای';
$ec_lang['lpn_calib_col_sim_mean']='میانگین محاسبه‌ای';
$ec_lang['lpn_calib_col_mean_err']='خطای میانگین';
$ec_lang['lpn_calib_col_mean_err_tip']='میانگین تفاضل‌های مطلق هر مقدار مشاهده‌شده و مقدار محاسبه‌شده در همان زمان.';
$ec_lang['lpn_calib_col_rms_err']='خطای RMS';
$ec_lang['lpn_calib_col_rms_err_tip']='خطای ریشهٔ میانگین مربعات: ریشهٔ دوم میانگین مربعات تفاضل‌های مقدارهای مشاهده‌شده و محاسبه‌شده.';
$ec_lang['lpn_calib_network']='شبکه';
$ec_lang['lpn_calib_corr_means']='همبستگی میان میانگین‌ها: {r}';
$ec_lang['lpn_calib_corr_none']='همبستگی میان میانگین‌ها: دست‌کم به دو مکان نیاز دارد که میانگین‌هایشان متفاوت باشد.';
$ec_lang['lpn_calib_axis_obs']='مشاهده‌شده: {q}';
$ec_lang['lpn_calib_axis_sim']='محاسبه‌شده: {q}';
$ec_lang['lpn_calib_observed']='مشاهده‌شده';
$ec_lang['lpn_calib_computed']='محاسبه‌شده';
$ec_lang['lpn_calib_point']='{id}، {time}: مشاهده‌شده {o}، محاسبه‌شده {s}';
$ec_lang['lpn_calib_corr_note']='هر نقطه یک اندازه‌گیری است. هرچه نقطه‌ها به خط قطری نزدیک‌تر باشند، مقدارهای محاسبه‌شده بیشتر با مقدارهای مشاهده‌شده می‌خوانند.';
$ec_lang['lpn_calib_ts_point']='اندازه‌گیری‌شده در {id}، {time}: {v}';
$ec_lang['lpn_calib_ts_note']='حلقه‌ها مقدارهای اندازه‌گیری‌شده از فایل کالیبراسیون‌اند.';
$ec_lang['lpn_energy_no_price']='هیچ قیمتی برای برق بیان نشده، پس هر هزینه این‌جا صفر است. یکی را در تنظیمات، انرژی تعیین کنید.';
// The sibling of the line above, and the difference between them is the whole of Task 581: a file
// that states a price of zero is not a file that states no price, and the report must not say the
// second when the document says the first. All three EPA reference networks state zero.
$ec_lang['lpn_energy_price_zero']='این شبکه قیمتی صفر بیان کرده، پس هر هزینه این‌جا صفر است. آن را در تنظیمات، انرژی تغییر دهید.';
$ec_lang['lpn_energy_curve_note']='این پمپ‌ها به یک منحنی بازده بدون هیچ نقطه‌ای ارجاع می‌دهند: {ids}. آن‌ها با بازدهٔ تنظیم‌شده برای کل شبکه کار کردند.';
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
$ec_lang['lpn_settings_sym_all']='گره و اتصال';
// THE RANGE ALLOCATION MODES, which decide where one colour stops and the next begins. Named for
// what they DO to the numbers, in the vocabulary QGIS, ArcGIS and every GIS textbook already use --
// a translator should reach for their own discipline's standard term rather than a literal
// rendering. Two carry the method's own proper name in brackets (Jenks is a person); keep it.
// "Pressure" is not an algorithm at all: it is a set of thresholds out of a design standard, and it
// is offered only while pressure is the quantity being coloured.
$ec_lang['lpn_color_mode_equal']='بازهٔ مساوی';
$ec_lang['lpn_color_mode_quantile']='چندک (تعداد مساوی)';
$ec_lang['lpn_color_mode_jenks']='شکست طبیعی (جنکس)';
$ec_lang['lpn_color_mode_stddev']='انحراف معیار';
$ec_lang['lpn_color_mode_pretty']='زیبا (گرد شده)';
$ec_lang['lpn_color_mode_log']='لگاریتمی';
$ec_lang['lpn_color_mode_manual']='دستی';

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
$ec_lang['lpn_library_menu']='کتابخانه‌ها';
// The three section names. Each is the word EPANET's own input file uses for the section, because
// that is the word every water-network user and every tutorial already has -- see the note in
// dev/scripts/glossary.json about deferring to a discipline's standard term.
$ec_lang['lpn_library_patterns']='الگوها';
// **THE SYNONYMS ARE TOM'S OWN, GIVEN 2026-08-24**, which is the written permission this array
// requires. "Pattern" is the discipline's standard term and stays the label; the payload exists so
// a translator who cannot recover the concept from that one word has the shape of it.
//
// "Run" was on his list and he struck it the same day, on the collision: this page's Run is the
// button that plays an extended-period simulation back, so a translator reaching for their word for
// a program run would have named the wrong thing. Tom: *"Yes. It's not the best term."*
$ec_lang['lpn_library_patterns_tip']='الگو فهرستی از ضریب‌هاست که تکرار می‌شود. هرکدام برای یک گام زمانی الگو به کار می‌رود، پس ۲۴ عدد با گام یک‌ساعته یک روز می‌سازد که تکرار می‌شود. مصرفی برابر ۱۰ با ضریب ۱٫۵، در آن لحظه ۱۵ می‌شود.';
$ec_lang['lpn_library_curves']='منحنی‌ها';
$ec_lang['lpn_library_curves_tip']='هد یا بازده پمپ در برابر دبی، افت شیر در برابر دبی، یا حجم تانک در برابر عمق';
// **CURVES IS AN EDITOR** (Task 586). It was a read-only report about pumps until the curves became
// document objects of their own, and the note said so; it now says what the box does and where a
// curve is pointed at an element from.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curves_note']='منحنی‌ها به پمپ‌ها و شیرها متصل می‌شوند. برای منحنی هد پمپ، اجرا از منحنی‌ای برازش‌شده از میان نقاط، همان‌گونه که نشان داده شده، استفاده می‌کند؛ برای هر نوع دیگر، نقاط را با خطوط راست به هم وصل می‌کند، همان‌گونه که نشان داده شده.';
$ec_lang['lpn_library_curve_add']='افزودن یک منحنی';
// **THE HEADER READS LIKE EPANET'S OWN CURVE EDITOR** (Tom, 2026-09-05: *"Just to be parallel with
// EPANET, put pump ID (with new ID label above it) and Description on row/line 1 and Type selector
// and Equation (for pump head) on row/line 2."*). EPANET calls the control "Curve Type", so that is
// what it is called here; `lpn_library_curve_type_tip` above stays as its tip, where the longer sentence
// belongs.
$ec_lang['lpn_library_curve_type']='نوع منحنی';
// **THE FIT, WRITTEN OUT, AND IT IS DERIVED AND STORED NOWHERE.** EPANET's curve editor prints the
// fitted equation under the type; this one prints the same thing for a pump head curve and nothing
// at all for a kind that has no equation, because a placeholder there would be a promise of an
// answer that does not exist.
$ec_lang['lpn_library_curve_equation']='معادله';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curve_equation_tip']='منحنی برازش‌شده از میان نقاط، همان خطی که در نمودار زیر رسم می‌شود. این هر بار که نمایش داده می‌شود از روی نقاط محاسبه می‌شود و هرگز ذخیره نمی‌شود، و عددهای آن با واحدهایی هستند که جدول بالا نشان می‌دهد. حل‌کنندهٔ درون‌ساخت با همین معادله کار می‌کند؛ موتور EPANET خودِ نقاط را می‌خواند.';
// **NOW A GRID, SO THIS SENTENCE IS ABOUT PASTING INTO ONE** (Tom, 2026-09-05: *"The line given is
// worse than EPANET, and it really can't take a spreadsheet paste."*). Shown once under the section
// heading rather than once per curve, so it is a note and no longer a tip.
$ec_lang['lpn_library_curve_values_tip']='یک یا دو ستون را در یک صفحهٔ گسترده انتخاب کنید، آن‌ها را کپی کنید، و در اولین سلولی که می‌خواهید در آن قرار گیرند بچسبانید. ردیف‌ها به‌اندازهٔ نیاز افزوده می‌شوند. همچنین می‌توانید خطوطی را که مستقیم از یک فایل EPANET کپی شده‌اند بچسبانید، از جمله نام منحنی.';
// EPANET states a curve's description in the comment above its rows, and this page has read it and
// written it back since Task 586 without showing it to anybody.
$ec_lang['lpn_library_curve_remove_point']='حذف این نقطه';
// The OUT direction of ROADMAP Task 186: two columns, tab separated, ready to paste into a
// spreadsheet. The prompt is what a browser that refuses the clipboard gets instead.
$ec_lang['lpn_library_curve_copy']='کپی نقاط';
$ec_lang['lpn_library_curve_copy_tip']='هر نقطه را به‌صورت دو ستون کپی می‌کند، آماده برای چسباندن در یک صفحهٔ گسترده.';
$ec_lang['lpn_library_curve_copy_manual']='کپی این نقاط';
$ec_lang['lpn_library_curve_used_by']='المان‌هایی که این منحنی را به کار می‌برند';
$ec_lang['lpn_library_curve_unused']='چیزی این منحنی را به کار نمی‌برد.';
// **A CURVE IN USE IS NOT DELETED.** A junction with no pattern still has a steady demand, so
// clearing a pattern reference is harmless; a pump with no curve is a lossless connection, so the
// same gesture would quietly turn a pumped system into an open one. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_curve_in_use']='این منحنی را المان‌ها ({count}) به کار می‌برند: {ids}. نخست آن‌ها را به منحنی دیگری ارجاع دهید، سپس این یکی را حذف کنید.';
// The two column headings for a curve this page does not compute with -- a tank volume curve, or one
// a file stated that nothing here reads. Naming a quantity would be inventing one.
$ec_lang['lpn_library_curve_x']='X';
$ec_lang['lpn_library_curve_y']='Y';
// ---- THE PIPE TYPE LIBRARY (Task 465) --------------------------------------------------------
// A definition several pipes refer to for their physical properties. Bound by ID and never by name:
// a library that matches its items by LABEL re-points every reference the moment two labels collide
// (dev/pipe-library-design.md §4), so the picker shows the name and the document stores the id.
$ec_lang['lpn_library_pipetypes']='انواع لوله';
$ec_lang['lpn_library_pipetypes_tip']='یک نوع لوله تعریفی است که چند لوله می‌توانند برای قطر، زبری و ضرایب واکنش خود به آن ارجاع دهند. ویرایش تعریف، هر لوله‌ای را که از آن استفاده می‌کند ویرایش می‌کند.';
// **WHAT A DEFINITION CONTAINS IS THE USER\'S CHOICE**, and the note has to say so: a type that
// states a roughness and no diameter is the way a real approved-materials table handles two ages of
// the same material, and it is the half of Tom\'s shape that makes the feature work.
$ec_lang['lpn_library_pipetypes_note']='هر پروژه کتابخانهٔ نوع لولهٔ جداگانه‌ای دارد. ویژگی‌ها در تعریف یک نوع لوله می‌توانند خالی بمانند؛ برای نمونه، یک نوع لوله می‌تواند زبری را مشخص کند و قطر را نه. انواع لوله در ویژگی‌های لوله به لوله‌ها اختصاص داده می‌شوند. ویرایش یک تعریف در اینجا هر لوله‌ای را که به آن ارجاع دارد تغییر می‌دهد.';
$ec_lang['lpn_library_pipetype_add']='افزودن یک نوع لوله';
$ec_lang['lpn_library_pipetype_blank_tip']='ویژگی‌های خالی در تعریف یک نوع لوله برای وارد کردن جداگانه برای هر لوله باقی می‌مانند.';
$ec_lang['lpn_library_pipetype_used_by']='لوله‌هایی که از این نوع استفاده می‌کنند';
$ec_lang['lpn_library_pipetype_unused']='چیزی از این نوع لوله استفاده نمی‌کند.';
// A TYPE IN USE IS NOT DELETED, for the reason the curve above is not: deleting it would change the
// diameter and the roughness of every pipe that stated it, in silence. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_pipetype_in_use']='این نوع لوله را لوله‌ها ({count}) استفاده می‌کنند: {ids}. پیش از حذف آن، آن‌ها را از آن جدا کنید.';
// The pipe popup\'s own selector and the two controls beside it.
$ec_lang['lpn_field_pipetype']='نوع لوله';
$ec_lang['lpn_field_pipetype_tip']='نوع لوله در کتابخانهٔ پروژه که این لوله از آن استفاده می‌کند. ویژگی‌های گنجانده‌شده در نوع لوله در این‌جا برای ویرایش غیرفعال‌اند. برای فعال‌کردن ویرایش در این‌جا، نوع لوله را جدا کنید.';
$ec_lang['lpn_pipetype_none']='هیچ نوع لوله‌ای برگزیده نشده';
$ec_lang['lpn_pipetype_detach']='جداکردن از نوع لوله';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pipetype_detach_tip']='مقدارهایی را که این لوله از نوع خود می‌خواند در خود لوله کپی می‌کند و استفاده از نوع را متوقف می‌کند. مقدارهای لوله اکنون تغییر نمی‌کنند، و از این پس این مقدارها اینجا ویرایش می‌شوند.';
// ---- THE FITTINGS LIBRARY (ROADMAP Task 590, dev/pipe-library-design.md §3) ----
// A pipe's minor loss is a SUM of named fittings and quantities -- Crane Technical Paper 410's
// additive-K method, which is what Bentley's Minor Loss Collection and KYPipe's SigmaM both offer.
// Bound by id like the pipe types above it, and for the same Bentley finding.
$ec_lang['lpn_library_fittings']='اتصالات';
$ec_lang['lpn_library_fittings_tip']='اتصالات با ضریب‌های افت موضعی که در فهرست‌ها گروه‌بندی شده‌اند';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_fittings_note']='هر پروژه کتابخانهٔ اتصالات جداگانه‌ای دارد. فهرست اتصالات شامل اتصالاتی است که برای هر یک تعدادی دارد، و در یک ضریب افت موضعی جمع می‌شود. هم لوله‌ها و هم انواع لوله می‌توانند به یک فهرست ارجاع دهند.';
// **WHERE THE OFFERED NUMBERS CAME FROM, STATED TO THE READER RATHER THAN ONLY IN THE SOURCE.** An
// unsourced coefficient is worse than none, because it looks authoritative; and a coefficient is a
// starting point, since the real one depends on the size and the make of the fitting. This names
// EPANET because the reader is looking at its numbers right now, which is the test that mention has
// to pass (dev/language-strings.md).
$ec_lang['lpn_library_fittings_source']='اتصالات ارائه‌شده در اینجا همان سیزده مورد جدول 3.3 دفترچهٔ راهنمای کاربر EPANET 2.2 هستند. برگزیدن یکی، ضریب آن را در ردیف کپی می‌کند، جایی که می‌توان آن را تغییر داد. ضریب به اندازه و سازندهٔ اتصال بستگی دارد، پس جدول را نقطهٔ آغاز بدانید، نه مقدارهای نهایی.';
$ec_lang['lpn_library_fittings_add']='افزودن یک فهرست اتصالات';
$ec_lang['lpn_library_fittings_used_by']='لوله‌هایی که از این فهرست اتصالات استفاده می‌کنند';
$ec_lang['lpn_library_fittings_unused']='چیزی از این فهرست اتصالات استفاده نمی‌کند.';
// A LIST IN USE IS NOT DELETED, for the reason a pipe type in use is not: it would change the minor
// loss of every pipe that referred to it, in silence. {count} and {ids} are placeholders (Task 193).
$ec_lang['lpn_library_fittings_in_use']='این فهرست اتصالات را لوله‌ها ({count}) استفاده می‌کنند: {ids}. پیش از حذف آن، آن‌ها را از آن جدا کنید.';
// Importing libraries out of another project file (ROADMAP Task 611). ONE WIZARD, ONE DOOR: the
// Import libraries row under File, and nothing in the Libraries box (Tom, 2026-09-18: 'Remove
// buttons except at the File menu.'). The label and its tip name no particular library, because
// the FILE decides what is on offer rather than whatever section anybody was looking at.
$ec_lang['lpn_library_import']='کتابخانه‌ها…';
$ec_lang['lpn_library_import_tip']='فایل پروژهٔ دیگری را انتخاب کنید و کتابخانه‌های کامل را از آن به این پروژه کپی کنید. هرچه نامش از پیش اینجا گرفته شده باشد نادیده گرفته و فهرست می‌شود، پس چیزی که از پیش دارید تغییر نمی‌کند.';
// The chooser, which is step 2 of the wizard: what the chosen file turned out to hold. The count
// beside each name is the only thing on that screen that says what the file actually has in it.
$ec_lang['lpn_library_import_choose']='انتخاب کنید چه چیزی از {file} کپی شود';
$ec_lang['lpn_library_import_count']='{name} ({count})';
$ec_lang['lpn_library_import_note']='هر کتابخانه‌ای که علامت بزنید به‌طور کامل کپی می‌شود. آنچه بعداً نمی‌خواهید را حذف کنید، همان‌طور که هر ورودی دیگر را حذف می‌کنید.';
$ec_lang['lpn_library_import_go']='وارد کردن';
$ec_lang['lpn_library_import_no_libraries']='آن فایل پروژه کتابخانه‌ای برای کپی کردن ندارد.';
$ec_lang['lpn_library_import_heading']='وارد‌شده از {file}';
$ec_lang['lpn_library_import_added']='کپی‌شده: {names}';
$ec_lang['lpn_library_import_conflict']='نادیده گرفته شد، چون این پروژه از پیش یکی با همین نام دارد: {names}. چیزی اینجا تغییر نکرد. اگر هر دو را می‌خواهید، نام یکی را عوض کنید و دوباره وارد کنید.';
// Said under ONE library's heading in the receipt, where 'these' is that library. The whole-file
// case is lpn_library_import_no_libraries above, which has no heading over it to lean on.
$ec_lang['lpn_library_import_none']='آن فایل پروژه هیچ‌کدام از این‌ها را برای کپی کردن ندارد.';
$ec_lang['lpn_library_import_curve_shape']='این منحنی‌ها دقیقاً همان‌طور که فایل نوشته بود منتقل شدند، و یک اجرا نمی‌تواند از هیچ‌کدام استفاده کند تا وقتی ستون نخست آن‌ها از هر نقطه به نقطهٔ بعدی افزایش یابد: {names}';
$ec_lang['lpn_library_import_needs_fittings']='این نوع‌های لوله به فهرست اتصالاتی ارجاع می‌دهند که این پروژه ندارد: {names}. کتابخانهٔ اتصالات را از همان فایل وارد کنید تا آن را بیابند.';
// Said in the CHOOSER, above the Import button, and never in the receipt: it is a fact to weigh
// before importing, not a note about what has already been done. A DISCLOSURE and not an offer to
// convert, because changing a unit on this page reinterprets a typed number rather than converting
// it, and a number that came from a file is the user's. {name} is the quantity, {mine} and {theirs}
// the two unit labels, each read off this project's own unit selector.
// WORDED BY TOM, 2026-09-18, after using it: 'This is too wordy and confusing. Have mercy on the
// humans.' It opens with the word Warning and says Not recommended because he wants the
// discouragement explicit; the per-quantity lines below carry the whole of the detail. Do not
// restore the longer explanation, and do not add a convert button it would read as offering.
$ec_lang['lpn_library_import_units']='هشدار: واحدها مطابقت ندارند. همان‌طور که هست وارد خواهد شد. توصیه نمی‌شود.';
$ec_lang['lpn_library_import_units_line']='{name}: این پروژه {mine} نشان می‌دهد، فایل {theirs} نشان می‌دهد.';
$ec_lang['lpn_fitting_qty']='مقدار';
$ec_lang['lpn_fitting_name']='اتصال';
$ec_lang['lpn_fitting_k']='ضریب';
$ec_lang['lpn_fitting_add']='افزودن یک اتصال';
$ec_lang['lpn_fitting_remove']='حذف';
$ec_lang['lpn_fitting_total']='مجموع ضریب افت جزئی (محلی)، k';
// The pipe popup\'s own selector.
$ec_lang['lpn_field_fittings']='فهرست اتصالات';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_fittings_tip']='فهرستی از اتصالات از کتابخانهٔ پروژه. تعداد و ضریب‌های آن‌ها در ضریب افت موضعی این لوله جمع می‌شوند، و آن‌گاه جعبهٔ ضریب فقط‌خواندنی می‌شود. برای وارد کردن مستقیم ضریب، هیچ فهرستی را برنگزینید.';
$ec_lang['lpn_fittings_none']='هیچ فهرست اتصالاتی برگزیده نشده';
// EPANET 2.2 user manual, Table 3.3, Minor Loss Coefficients for Selected Fittings. THE MANUAL\'S
// OWN THIRTEEN NAMES, in its own order. CLAUDE.md: default to the EPANET terminology, since a
// hydraulic engineer has to recognise every one of these.
$ec_lang['lpn_fitting_globe']='شیر گلوبی، کاملاً باز';
$ec_lang['lpn_fitting_angle']='شیر زاویه‌ای، کاملاً باز';
$ec_lang['lpn_fitting_swingcheck']='شیر یک‌طرفهٔ لولایی، کاملاً باز';
$ec_lang['lpn_fitting_gate']='شیر دروازه‌ای، کاملاً باز';
$ec_lang['lpn_fitting_elbow_short']='زانویی با شعاع کوتاه';
$ec_lang['lpn_fitting_elbow_medium']='زانویی با شعاع متوسط';
$ec_lang['lpn_fitting_elbow_long']='زانویی با شعاع بلند';
$ec_lang['lpn_fitting_elbow_45']='زانویی ۴۵ درجه';
$ec_lang['lpn_fitting_return_bend']='خم برگشتی بسته';
$ec_lang['lpn_fitting_tee_run']='سه‌راهی استاندارد، جریان از مسیر مستقیم';
$ec_lang['lpn_fitting_tee_branch']='سه‌راهی استاندارد، جریان از شاخه';
$ec_lang['lpn_fitting_entrance']='ورودی مربعی';
// Tom, 2026-09-30, ruling sprint 2026-09-30-golf item 1: _syn = "All junctions" / "Selected junctions".
$ec_lang['lpn_fitting_exit']='خروجی';
// THE ONE ROW THAT IS NOT THE MANUAL\'S: a fitting the table does not carry, whose coefficient the
// user states. Without it the picker would quietly refuse every fitting nobody could source.
$ec_lang['lpn_fitting_other']='اتصال دیگر';
// ---- THE EXPORT ALERT (ROADMAP Task 465 slice 5) ----
// The same discipline js/lpn-inp.js applies on IMPORT, pointed the other way: report the
// difference, never drop it silently. **TWO THINGS FLATTEN AND THEY DO NOT SHARE A MESSAGE** -- a
// pipe type loses its INDIRECTION while every number still goes out byte for byte, and a fittings
// list loses its ITEMISATION while the total goes out exactly as it stood. It names EPANET because
// the reader has just asked for an EPANET file, which is the test a mention has to pass.
$ec_lang['lpn_inp_export_flat_lead']='پروندهٔ EPANET صادرشده از نظر عددی معادل این پروژه است. اما برای موارد زیر جایی ندارد:';
$ec_lang['lpn_inp_export_flat_types']='لوله‌های اینجا ({n}) به نوع‌های لوله ({t}) ارجاع می‌دهند. در فایل، هر یک از آن لوله‌ها نسخهٔ جداگانهٔ خود از عددها را دارد، پس پاسخ‌ها یکسان‌اند. آنچه فایل نمی‌تواند نگه دارد خود نوع لوله است، پس پیوند میان یک تعریف و هر لوله‌ای که از آن استفاده می‌کند فقط در فایل پروژه ثبت می‌شود.';
$ec_lang['lpn_inp_export_flat_coords']='یک فایل EPANET برای هر گره یک موقعیت نگه می‌دارد. این سناریو {n} تا از آن‌ها را جای دیگری قرار می‌دهد، و همان‌ها موقعیت‌های موجود در فایل‌اند. هر سناریوی دیگر موقعیت‌هایش را فقط در فایل پروژه نگه می‌دارد.';
$ec_lang['lpn_inp_export_flat_fittings']='یک فایل EPANET نمی‌تواند فهرست زانویی‌ها، شیرها و سه‌راهی‌های فایل پروژهٔ شما را نگه دارد. ضریب افت جزئی لوله‌های اینجا ({n}) از یک فهرست اتصالات جمع زده شده است. مجموع دقیقاً همان‌طور که هست وارد فایل می‌شود، پس چیزی دربارهٔ پاسخ‌ها تغییر نمی‌کند.';
$ec_lang['lpn_library_controls']='کنترل‌ها';
$ec_lang['lpn_library_controls_tip']='کنترل یک گزاره است که بر پایهٔ تراز آب تانک، فشار گره یا زمان، یک اتصال را باز یا بسته می‌کند یا تنظیم آن را تغییر می‌دهد.';
// A verb and its object, not a bare "Add": a bare imperative is the hardest kind of string to
// translate well, and there are two of these buttons a few centimetres apart.
$ec_lang['lpn_library_pattern_add']='افزودن یک الگو';
$ec_lang['lpn_library_pattern_values']='ضریب‌ها';
$ec_lang['lpn_library_pattern_values_tip']='ضریب‌ها را با فاصله یا ویرگول از هم جدا کنید. اگر یک ستون از یک صفحه‌گسترده دارید، می‌توانید آن را جای‌گذاری کنید. این فهرست تا هر مدتی که اجرا طول بکشد تکرار می‌شود، پس لازم نیست کل اجرا را پوشش دهد.';
// {n} values, {step} apart, covering {span}. Placeholders rather than three joined fragments
// (Task 193): the order of the three differs by language and a sandwich cannot express that.
$ec_lang['lpn_library_pattern_span']='ضریب‌ها: {n}، با فاصلهٔ {step}، پوشش‌دهندهٔ {span}';
// Under the pattern graph, beside the clock-time row: the ordinal of each time period (1, 2, 3).
$ec_lang['lpn_library_pattern_axis_step']='گام';
$ec_lang['lpn_library_pattern_none']='بدون الگو';
// The blank first option of a selector whose blank follows a project-wide default (a junction's or
// customer's demand pattern, a pump's price pattern and efficiency curve). Tom, 2026-10-04.
$ec_lang['lpn_choice_default']='پیش‌فرض';
$ec_lang['lpn_settings_default_pattern']='الگوی مصرف پیش‌فرض';
$ec_lang['lpn_settings_default_pattern_tip']='هر گرهی که الگویی ندارد، از همین استفاده می‌کند.';
$ec_lang['lpn_junction_pattern_unknown']='هیچ الگویی در این پروژه شناسهٔ {id} ندارد، پس گره همان‌طور که بود ماند.';
$ec_lang['lpn_settings_default_pattern_none']='هیچ (ثابت)';
$ec_lang['lpn_demand_pattern_default']='(پیش‌فرض: {id})';
$ec_lang['lpn_demand_pattern_constant']='(ثابت)';
$ec_lang['lpn_library_pattern_default_mark']='(پیش‌فرض)';
$ec_lang['lpn_library_pattern_default_tip']='الگوی مصرف پیش‌فرض. آن را در تنظیمات، الگوی مصرف پیش‌فرض تغییر دهید.';
$ec_lang['lpn_library_pattern_default_deleted_to']='الگوی {id} الگوی مصرف پیش‌فرض بود. گره‌های بدون الگو اکنون از الگوی {now} استفاده می‌کنند.';
$ec_lang['lpn_library_pattern_default_deleted_none']='الگوی {id} الگوی مصرف پیش‌فرض بود. گره‌های بدون الگو اکنون از مصرف ثابت استفاده می‌کنند.';
$ec_lang['lpn_library_pattern_default_deleted_also']='سناریوهایی که آن را نیز به‌عنوان پیش‌فرض خود به کار می‌بردند: {list}.';
$ec_lang['lpn_library_pattern_default_deleted_in']='الگوی {id} در این سناریوها الگوی مصرف پیش‌فرض بود: {list}.';
$ec_lang['lpn_library_control_add']='افزودن یک کنترل';
// THE KEYWORDS IN THE EXAMPLES ARE NOT TRANSLATED and must be left exactly as they are: LINK,
// OPEN, CLOSED, IF, NODE, ABOVE, BELOW, AT, TIME and CLOCKTIME are what the reader types into the
// box, and the page reads back only those words. Translate the sentence around them.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_control_tip']='یک جمله، با واژه‌هایی که EPANET به کار می‌برد. چهار شکل: LINK 9 OPEN IF NODE 2 BELOW 110، LINK 9 CLOSED IF NODE 2 ABOVE 140، LINK 10 OPEN AT TIME 1، و LINK 12 CLOSED AT CLOCKTIME 3 AM. به‌جای OPEN یا CLOSED می‌توانید عددی بنویسید که تنظیم یک شیر یا سرعت یک پمپ است. کلیدواژه‌ها را به انگلیسی بگذارید؛ همین‌ها هستند که صفحه می‌خواند.';
$ec_lang['lpn_library_control_ok']='✓ فهمیده شد';
$ec_lang['lpn_library_control_bad']='⚠ فهمیده نشد';
$ec_lang['lpn_library_control_missing']='⚠ این شبکه چیزی به نام {id} ندارد';
$ec_lang['lpn_library_rules']='قواعد';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rules_tip']='یک قاعده هنگامی که یک تراز آب، یک فشار، یک دبی یا زمان به مقداری تعیین‌شده برسد، یک اتصال را باز یا بسته می‌کند یا تنظیم آن را تغییر می‌دهد. یک قاعده می‌تواند بیش از یک شرط را آزمون کند و می‌تواند کنشی را که هنگام نادرست بودن شرط باید انجام شود مشخص کند.';
$ec_lang['lpn_library_rule_add']='افزودن یک قاعده';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rule_tip']='یک بند در هر سطر. توصیف‌هایی با مثال‌هایی به «حروف بزرگ» در پی می‌آیند. سطر 1: نام قاعده، «RULE 1». سطر 2: یک شرط، «IF TANK 2 LEVEL BELOW 17.1». سطر 3: یک کنش، «THEN PUMP 9 STATUS IS OPEN». سطر 4: یک اولویت، «PRIORITY 1». برای آزمودن بیش از یک شرط، سطرهای «AND» یا «OR» بیفزایید، و برای مشخص کردن کنش هنگامی که شرط نادرست است، سطرهای «ELSE» بیفزایید. یک شرط می‌تواند LEVEL، HEAD، GRADE، PRESSURE یا DEMAND را روی یک گره، FLOW، STATUS یا SETTING را روی یک اتصال، یا TIME و CLOCKTIME را روی SYSTEM بخواند. از واحدهای هماهنگ پروژه استفاده کنید. کلیدواژه‌ها باید انگلیسی باشند.';
$ec_lang['lpn_library_rule_ok']='✓ این قاعده خوانده شد';
$ec_lang['lpn_library_rule_bad']='⚠ این قاعده را نمی‌شد خواند';
// PER JUNCTION, so it is in the property popup and not in this box -- the Settings rule ("if it is
// for the entire project it is in Settings") drawn on its other side. Without it a pattern you
// author can only be used by making it the default one, which is not what a library is for.
// TWO DIFFERENT QUANTITIES, and the page shows both (Tom, 2026-08-25). The BASE demand is the
// number the user typed or the file stated; the DEMAND is that number with its pattern applied at
// the moment on the clock, which is what the pipes around the node actually carry. Reading Net3's
// junctions as "Demand" while the pipes carried 1.34 times as much made a labelling defect look
// like a solver defect. 'Demand' itself stays bpn_demand -- the concept-level label reuse this page
// already makes for it.
$ec_lang['lpn_field_base_demand']='مصرف پایه';
// **REWORDED BY TOM, 2026-08-27**, for demand categories (Task 468): a junction's base demand is a
// LIST now, so "the base demand multiplied by its pattern" was true only of a one-category
// junction. The first sentence is his wording verbatim; the second is the one that was already
// there and is untouched, because it says the other thing this tip exists for -- that the number
// is a RESULT and not a field. The key has never been translated, so the reword cost nothing.
$ec_lang['lpn_result_demand_tip']='دبی‌ای که این گره در گام زمانی نشان‌داده‌شده برمی‌دارد: هر مصرف پایه ضرب در الگوی خودش، با هم جمع‌شده. این یک نتیجه است، نه ورودی.';
$ec_lang['lpn_field_demand_pattern']='الگوی مصرف';
// A JUNCTION’S DEMAND IS A LIST (Task 468). The PATTERN says what KIND of user this is
// (“residential”); the CATEGORY says WHO it is (“Elm Acres”). Nothing validates a category and there
// is no list to choose one from, which is why the tip describes it rather than instructing.
$ec_lang['lpn_demand_add']='افزودن دستهٔ مصرف';
$ec_lang['lpn_demand_remove']='حذف این مصرف';
// A RESERVOIR AND A PUMP TAKE A PATTERN TOO, on the same rule: whole-project settings live in the
// Libraries box, one asset’s own choice lives in its property popup.
$ec_lang['lpn_field_head_pattern']='الگوی هد';
$ec_lang['lpn_field_head_pattern_tip']='الگوی تراز آب این مخزن در طول اجرا. هد بالا در الگو ضرب می‌شود.';
$ec_lang['lpn_field_pump_speed']='سرعت نسبی';
$ec_lang['lpn_field_pump_speed_tip']='نسبت به سرعت دورانی که برای تولید منحنی عملکرد منتشرشدهٔ آن به کار رفته است. اگر الگوی سرعت وجود داشته باشد، نادیده گرفته می‌شود (مقیاس‌دهی نمی‌شود).';
$ec_lang['lpn_field_speed_pattern']='الگوی سرعت';
$ec_lang['lpn_field_speed_pattern_tip']='هر مدخل الگو سرعت نسبی آن بخش از اجرا را می‌دهد، نه اینکه یک مقدار پایه را مقیاس‌دهی کند.';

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
$ec_lang['lpn_search_menu']='جست‌وجوی مکان با نام…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_search_tip']='بار نخست استفاده اجازه خواسته می‌شود، زیرا جست‌وجوها به سرویس نام مکان OpenStreetMap فرستاده می‌شوند.';
$ec_lang['lpn_search_bar']='جست‌وجو با نام…';
// The four paragraphs of the ask: what is sent and to whom; why this is a separate question from
// the map pictures; the question itself; and what a no costs (nothing).
$ec_lang['lpn_search_consent_1']='جست‌وجو با نام مکان، واژه‌هایی را که وارد می‌کنید به nominatim.openstreetmap.org می‌فرستد، سرویس رایگان نام مکان بنیاد OpenStreetMap.';
$ec_lang['lpn_search_consent_2']='این سرویسی متفاوت از تصویرهای نقشهٔ خیابان پشت پروژهٔ شماست. آن تصویرها فقط می‌گویند به کجا نگاه می‌کنید. یک جست‌وجو می‌گوید چه وارد کرده‌اید. سرویس نام مکان واژه‌های جست‌وجو و نشانی IP شما را دریافت می‌کند. چیز دیگری نمی‌فرستیم، و از جست‌وجوهای شما سابقه‌ای نگه نمی‌داریم.';
$ec_lang['lpn_search_consent_3']='آیا اجازه می‌دهید جست‌وجوهای شما را به سرویس نام‌مکان بفرستیم؟';
$ec_lang['lpn_search_consent_4']='اگر پاسخ نه بدهید، بقیهٔ این صفحه دقیقاً مثل الان کار می‌کند، از جمله «برو به یک عرض و طول جغرافیایی». اگر پاسخ بله بدهید آن را به خاطر می‌سپاریم تا دیگر نپرسیم. پاسخ نه اصلاً ذخیره نمی‌شود.';
$ec_lang['lpn_search_refused']='جست‌وجوی نام مکان خاموش است، و چیزی فرستاده نشد. فرمان «برو به یک عرض و طول جغرافیایی» همچنان کار می‌کند.';
$ec_lang['lpn_search_prompt']='یک مکان را با نام جست‌وجو کنید. یک شهر، یک خیابان، یک نشانه — برای نمونه: Petaluma, California';
$ec_lang['lpn_search_empty']='یک نام مکان برای جست‌وجو وارد کنید.';
$ec_lang['lpn_search_working']='در حال جست‌وجو…';
$ec_lang['lpn_search_busy']='یک جست‌وجو از پیش در حال اجراست. صبر کنید تا پایان یابد.';
$ec_lang['lpn_search_choose']='بیش از یک مکان مطابقت دارد. کدام‌یک؟';
$ec_lang['lpn_search_nochoice']='چیزی انتخاب نشد، پس نقشه جابه‌جا نشد.';
$ec_lang['lpn_search_badchoice']='آن یکی از عددهای فهرست نیست.';
$ec_lang['lpn_search_none']='برای آن نام چیزی یافت نشد.';
// Five different failures, five different next actions. Keep them distinct in translation too --
// "search failed" for all five is exactly what this set exists to avoid.
$ec_lang['lpn_search_rate']='سرویس نام مکان نرخ درخواست را محدود کرده است. یک دقیقه صبر کنید و دوباره تلاش کنید.';
$ec_lang['lpn_search_http']='سرویس نام مکان خطا برگرداند.';
$ec_lang['lpn_search_timeout']='سرویس نام مکان به‌موقع پاسخ نداد. هر چیز دیگر این صفحه بدون آن کار می‌کند.';
$ec_lang['lpn_search_unreadable']='سرویس نام مکان پاسخی برگرداند که این صفحه نتوانست آن را بخواند.';
$ec_lang['lpn_search_offline']='نتوانستیم به سرویس نام‌مکان دسترسی پیدا کنیم. ممکن است آفلاین باشید. بقیهٔ این صفحه بدون آن هم کار می‌کند، از جمله «برو به یک عرض و طول جغرافیایی».';
$ec_lang['lpn_search_toofast']='سرویس نام مکان در هر ثانیه یک جست‌وجو را مجاز می‌داند. لحظه‌ای بعد دوباره تلاش کنید.';
$ec_lang['lpn_search_nofetch']='این مرورگر نمی‌تواند به سرویس نام‌مکان دسترسی پیدا کند.';
// Shown three times -- the menu tip, the confirm and the result notice -- so that the three cannot
// drift into three different claims about the same data. One sentence, translated once.
$ec_lang['lpn_terrain_accuracy']='Mapbox این را از مجموعه‌داده‌های عمومی تراز فراوانی گرد می‌آورد، پس دقتش به مکان بستگی دارد. جایی که برداشت لیدار ملی وجود دارد، مانند USGS 3DEP در بخش بزرگی از ایالات متحده و معادل‌های آن در جاهای دیگر، می‌تواند در افق بهتر از 1 متر و در قائم چند دهم متر باشد. جایی که فقط داده‌های جهانی وجود دارد، در افق حدود 30 متر و در قائم چند متر است. Mapbox گزارش نمی‌کند کدام منبع اعمال شده است. آن را نقشهٔ منحنی میزان بدانید، نه برداشت نقشه‌برداری، و هر مقداری را که طراحی به آن بستگی دارد راستی‌آزمایی کنید.';
$ec_lang['lpn_terrain_consent_1']='پر کردن ترازها، موقعیت هر گرهی را که به تراز نیاز دارد — یعنی عرض و طول جغرافیایی آن — به api.mapbox.com می‌فرستد، تا ارتفاع زمین در آنجا جست‌وجو شود.';
$ec_lang['lpn_terrain_consent_2']='این پرسش، جدا از تصاویر نقشهٔ پشت پروژهٔ شماست. آن تصاویر فقط می‌گویند کجا را نگاه می‌کنید. این موقعیت‌ها خودِ شبکهٔ شماست. Mapbox این مختصات و نشانی IP شما را دریافت خواهد کرد. ما چیز دیگری نمی‌فرستیم: نه نامی، نه لوله‌ای، نه پروژه‌ای. از آن هیچ سابقه‌ای نگه نمی‌داریم، و چیزی روی این دستگاه ذخیره نمی‌شود جز پاسخ شما به همین پرسش.';
$ec_lang['lpn_terrain_consent_3']='آیا اجازه می‌دهید موقعیت گره‌های شما را به Mapbox بفرستیم؟';
$ec_lang['lpn_terrain_consent_4']='اگر نه بگویید، هر چیز دیگر این صفحه دقیقاً مانند اکنون کار می‌کند، و ترازها مانند پیش به‌دست وارد می‌شوند. «بله» را به خاطر می‌سپاریم تا دوباره نپرسیم. «نه» اصلاً ذخیره نمی‌شود.';
$ec_lang['lpn_terrain_refused']='ترازها پر نشدند، و چیزی فرستاده نشد. می‌توان آن‌ها را مانند پیش به‌دست وارد کرد.';
// {n} is a whole number, {k} a whole number, {v} an elevation with its unit, {m} and {f} whole
// numbers. Substituted, never concatenated.
$ec_lang['lpn_terrain_confirm']='تراز {n} گره از زمین‌نمای Mapbox پر شود؟';
$ec_lang['lpn_terrain_confirm_default_1']='هر گره از پیش ترازی دارد، و {n} تا از آن‌ها هنوز در {v} هستند، که ترازی است که یک گرهٔ تازه با آن آغاز می‌کند، نه ترازی که خودتان وارد کرده باشید.';
$ec_lang['lpn_terrain_confirm_default_2']='تراز آن گره‌ها ({n}) با مقادیر زمین‌نمای Mapbox جایگزین شود؟';
$ec_lang['lpn_terrain_keep']='{k} گره از پیش تراز دارند و تغییر نخواهند کرد.';
$ec_lang['lpn_terrain_undo']='یک واگرد (Ctrl-Z) همهٔ آن‌ها را برمی‌گرداند.';
$ec_lang['lpn_terrain_requests']='{n} درخواست به api.mapbox.com.';
$ec_lang['lpn_terrain_busy']='ترازها از پیش در حال پر شدن‌اند. صبر کنید تا پایان یابد.';
$ec_lang['lpn_terrain_offmap']='موقعیت این گره‌ها روی نقشهٔ زمین‌نما نیست، پس چیزی فرستاده نشد.';
$ec_lang['lpn_terrain_too_wide']='این گره‌ها بخش بسیار زیادی از زمین را در بر می‌گیرند که در یک عملیات خوانده شود ({n} درخواست کاشی). چیزی فرستاده نشد.';
$ec_lang['lpn_terrain_cancelled']='چیزی تغییر نکرد و چیزی فرستاده نشد.';
$ec_lang['lpn_terrain_nofetch']='این مرورگر نمی‌تواند به سرویس زمین‌نما دسترسی پیدا کند.';
$ec_lang['lpn_terrain_working']='در حال خواندن سطح زمین…';
// {status} is a number the service sent back, such as 403.
$ec_lang['lpn_terrain_denied']='سرویس زمین‌نما درخواست را رد کرد ({status})، پس هیچ ترازی تغییر نکرد. ممکن است نشانهٔ Mapbox این پایگاه نشانی وبی را که در آن هستید مجاز نداند.';
$ec_lang['lpn_terrain_failed']='نتوانستیم به سرویس زمین‌نما دسترسی پیدا کنیم، پس هیچ ترازی تغییر نکرد. ممکن است آفلاین باشید. بقیهٔ این صفحه بدون آن هم کار می‌کند.';
// A 429 is the service asking us to slow down. It is not a refusal and not a lost network, so it
// gets its own sentence: the same request works in a minute.
$ec_lang['lpn_terrain_rate_limited']='سرویس زمین‌نما نرخ درخواست را محدود کرده است (429)، پس هیچ ترازی تغییر نکرد. یک دقیقه بعد دوباره تلاش کنید.';
// Any other status the service sent back. {status} is that number.
$ec_lang['lpn_terrain_http']='سرویس زمین‌نما با خطایی پاسخ داد ({status})، پس هیچ ترازی تغییر نکرد. چیزی در شبکهٔ شما اشکال ندارد.';
// Said when the nodes asked about have no position on the Earth at all, which is what a projected
// project reports when this page has no transform for its coordinate system.
$ec_lang['lpn_terrain_no_place']='هیچ‌یک از آن گره‌ها موقعیتی روی کرهٔ زمین ندارد، پس چیزی فرستاده نشد و هیچ ترازی تغییر نکرد. خواندن سطح زمین به پروژه‌ای در عرض و طول جغرافیایی، یا پروژه‌ای روی فرافکنی‌ای که این صفحه بتواند جای‌گذاری کند، نیاز دارد.';
$ec_lang['lpn_terrain_done']='{n} تراز پر شد.';
$ec_lang['lpn_terrain_missed']='{m} تا خوانده نشدند و هنوز خالی‌اند.';
$ec_lang['lpn_terrain_partial']='{f} کاشی زمین‌نما پاسخ نداد.';
$ec_lang['lpn_terrain_will_ids']='این گره‌ها تراز خواهند گرفت: {ids}';
$ec_lang['lpn_terrain_keep_ids']='آن گره‌ها این‌ها هستند: {ids}';
$ec_lang['lpn_terrain_filled_ids']='این گره‌ها تراز گرفتند: {ids}';
$ec_lang['lpn_terrain_blank_ids']='این گره‌ها هنوز ترازی ندارند: {ids}';
$ec_lang['lpn_terrain_ids_more']='{ids}، و {n} تای دیگر';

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
$ec_lang['lpn_analyze_menu']='تحلیل';
$ec_lang['lpn_analyze_menu_tip']='تحلیل‌هایی که شبکه را روی یک نسخه اجرا می‌کنند: جریان آتش‌نشانی در هر گره، افت هر لوله، پمپ و شیر، و مصرف‌هایی که بالا یا پایین مقیاس می‌شوند.';
$ec_lang['lpn_ff_menu']='تحلیل جریان آتش‌نشانی…';
$ec_lang['lpn_ff_menu_tip']='هر گرهٔ انتخاب‌شده را برای جریان آتش‌نشانی آزمون کنید، و اثر آن را بر بقیهٔ سامانه بررسی کنید';
$ec_lang['lpn_ff_title']='جریان آتش‌نشانی: تحلیل';
$ec_lang['lpn_ff_intro']='روی هر گره به نوبت، جریان آتش‌نشانی افزون بر مصرف موجود آن برداشت می‌شود. اجرا از یک نسخه از شبکه در گام زمانی روی صفحه استفاده می‌کند، پس چیزی در پروژه تغییر نمی‌کند.\n\nوقتی پروژه شبیه‌سازی دورهٔ گسترده دارد، گام گزارش آزمایش‌شده وضعیت را برمی‌گزیند: گام زمانی روی صفحه، یک گام گزارش برگزیده، گام گزارشی که میان گره‌های آزموده‌شده کمترین فشار را دارد، یا هر گام گزارش. گزینهٔ آخر پیمایش را در هر گام گزارش با سطح تانک‌ها، الگوهای مصرف و وضعیت اتصال‌های همان گام اجرا می‌کند، و هر گره را در بدترین گام خودش، یعنی گامی که کمترین دبی در دسترس را دارد، در ستون گام کمترین دبی نشان می‌دهد.\n\nجریان آتش‌نشانی معمولاً در مصرف روز بیشینه آزموده می‌شود، پس نخست شبکه را روی آن وضعیت تنظیم کنید.\n\nهر گرهٔ آزموده‌شده حدود 16 حل از کل شبکه می‌برد، پس سامانهٔ بزرگ چند دقیقه طول می‌کشد: پیش از اجرا گره‌ها را انتخاب کنید، و در هر زمان توقف کنید تا نتیجه‌های جزئی نگه داشته شوند.';
$ec_lang['lpn_ff_scope']='گره‌های آزمایش‌شونده';
$ec_lang['lpn_ff_all']='همهٔ گره‌ها';
$ec_lang['lpn_ff_selected']='گره‌های انتخاب‌شده';
$ec_lang['lpn_ff_no_junctions']='این پروژه هنوز گره‌ای ندارد، پس چیزی برای آزمایش نیست.';
$ec_lang['lpn_ff_no_selection']='هیچ گره‌ای انتخاب نشده. گره‌ها را انتخاب کنید یا گزینهٔ «همهٔ گره‌ها» را انتخاب کنید.';
$ec_lang['lpn_ff_skipped']='{n} المان انتخاب‌شده گره نیستند، پس آزموده نشدند.';
$ec_lang['lpn_ff_required']='جریان آتش‌نشانی موردنیاز';
$ec_lang['lpn_ff_required_tip']='دبی لازم در یک هیدرانت بر پایهٔ آیین‌نامهٔ آتش‌نشانی یا مرجع آتش‌نشانی مربوط. هر گره در برابر این مقدار آزمون می‌شود، مگر آنکه برای آن گره جریان آتش‌نشانی لازم وارد شده باشد.';
$ec_lang['lpn_ff_required_own']='گره‌هایی که جریان آتش‌نشانی لازم جداگانه دارند، در عوض در برابر همان مقدار آزمون می‌شوند. شمار آن‌ها: {n}.';
$ec_lang['lpn_ff_required_node_tip']='جریان آتش‌نشانی لازم در این گره برای کاربری زمینی که به آن خدمت می‌دهد، بر پایهٔ آیین‌نامهٔ آتش‌نشانی یا مرجع آتش‌نشانی مربوط. برای آزمودن گره در برابر مقدار جعبهٔ جریان آتش‌نشانی: تحلیل، آن را خالی بگذارید.';
$ec_lang['lpn_ff_residual']='فشار باقی‌مانده برای نگه‌داشتن';
$ec_lang['lpn_ff_residual_tip']='فشاری که گره باید هنگام تحویل جریان آتش‌نشانی هنوز نگه دارد. AWWA M31 و NFPA 291 از 20 psi (140 kPa) استفاده می‌کنند.';
$ec_lang['lpn_ff_design']='بررسی طراحی (اثر بر سیستم)';
$ec_lang['lpn_ff_design_tip']='پرسشی جدا از اینکه گره می‌تواند دبی را تحویل دهد: با برداشت آن دبی در آنجا، آیا گره دیگری زیر کمترین فشار خود می‌افتد یا لوله‌ای از حد سرعت خود فراتر می‌رود؟ این بررسی به هیچ محاسبهٔ اضافی نیاز ندارد.';
$ec_lang['lpn_ff_design_off']='هیچ‌کدام';
$ec_lang['lpn_ff_design_all']='همه';
$ec_lang['lpn_ff_design_selected']='انتخاب‌شده‌ها';
$ec_lang['lpn_ff_design_no_selection']='دامنهٔ بررسی طراحی روی «انتخاب‌شده» تنظیم شده، اما هیچ المانی انتخاب نشده است. المان‌ها را روی نقشه انتخاب کنید یا «همه» را برگزینید.';
$ec_lang['lpn_ff_minpressure']='کمترین فشار مجاز در سامانه';
$ec_lang['lpn_ff_minpressure_tip']='گره‌ای که درحالی‌که گرهٔ دیگری جریان آتش‌نشانی خود را برمی‌دارد زیر این فشار بیفتد، به‌عنوان یک مشکل طراحی گزارش می‌شود.';
$ec_lang['lpn_ff_maxvelocity']='بیشترین سرعت مجاز';
$ec_lang['lpn_ff_maxvelocity_tip']='لوله‌ای که هنگام برداشت یک جریان آتش‌نشانی بالاتر از این کار کند، به‌عنوان یک مشکل طراحی گزارش می‌شود.';
// HOW HYDRANT LOSSES ARE ACCOUNTED FOR, STATED IN THE INTERFACE rather than left to be assumed
// (Tom, 2026-08-25: "I want to be very explicit and transparent... about how we account if at all
// for hydrant losses beyond the node."). IT LEADS WITH THE METHOD, NOT WITH THE ABSENCE: Tom read
// the first wording as "no losses are accounted for at the raw node", which is a hole in the tool
// rather than the deliberate and standard choice it actually is.
$ec_lang['lpn_ff_accounting']='فشار در خود گره مدل می‌شود، که روش معمول است. هیدرانت، انشعاب آن و نازل آن مدل نمی‌شوند، و فشار در نازل از فشار در گره کمتر است.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_native']='حل‌کنندهٔ درون‌ساخت استفاده می‌شود.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_epanet']='موتور EPANET استفاده می‌شود.';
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
$ec_lang['lpn_ff_run_title']='اجرای جریان آتش‌نشانی';
$ec_lang['lpn_ff_calculate']='اجرا';
$ec_lang['lpn_ff_stop']='توقف';
$ec_lang['lpn_ff_working']='در حال کار: {done} از {total} گره.';
$ec_lang['lpn_ff_stopped']='پس از {done} از {total} گره متوقف شد. نتایج زیر آن‌هایی هستند که از پیش تمام شده‌اند.';
$ec_lang['lpn_ff_cost']='این اجرا کل شبکه را {solves} بار حل کرد.';
// The results are about the network as it stood when the run finished. Opening a different network
// still clears them; an edit to THIS one no longer does (Tom, 2026-09-21) -- the user decides when
// to look at fresh rings, with the Clear button below for whenever they want to do it themselves.
$ec_lang['lpn_ff_stale']='ترسیم تغییر کرد، پس نتایج جریان آتش‌نشانی پاک شدند. آن را دوباره اجرا کنید.';
// Clears the rings on purpose -- the reader's own decision, not news the page has to break to them.
$ec_lang['lpn_ff_clear']='پاک کردن حلقه‌ها';
// **COUNTED THE SAME WAY THE ROWS ARE READ, or the summary contradicts the table above it.** The
// two failure modes are independent -- a junction can miss its fire flow AND pull its neighbours
// down -- so these three do not add up to the number of junctions, and that is correct rather than
// a rounding slip. Said as three separate facts for that reason.
$ec_lang['lpn_ff_summary']='{clean} گره همهٔ بررسی‌ها را گذراندند. {fire} گره در جریان آتش‌نشانی رد شدند. {design} گره بر بقیهٔ سامانه اثر گذاشتند.';
$ec_lang['lpn_ff_summary_error']='گره‌هایی که حل نشدند ({n}).';
// ONE WIDE TABLE, NOT TWO REPORTS (Tom, 2026-08-30, with a competitor's own table in front of him:
// "Normally they are kind of wide and they include the information from both tables in one table.")
// One run has always produced one result set holding both answers per junction, so two headings
// were this page showing its own architecture rather than the answer.
//
// THE HEADINGS ARE OURS, NOT THE COMPETITOR'S. Every column below is the MEANING of one of theirs
// written in this page's own words, and each is kept as narrow as the meaning allows: column width
// is king, and mid-word wrap is cheaper than a wide column.
$ec_lang['lpn_ff_report_all']='هر گرهٔ آزمایش‌شده';
$ec_lang['lpn_ff_col_junction']='گره';
$ec_lang['lpn_ff_col_static']='فشار استاتیک';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_col_static_tip']='فشار در این گره پیش از برداشت هر جریان آتش‌نشانی، درحالی‌که مصرف‌های معمولی سیستم هنوز در جریان‌اند. برای اندازه‌گیری آن چیزی بسته نمی‌شود، پس این فشار در دبی صفر برای کل سیستم نیست؛ همان فشاری است که نقشه در این گره نشان می‌دهد. هر دوی AWWA M31 و NFPA 291 این خوانش را فشار استاتیک می‌نامند، و همان‌جاست که یک آزمون جریان آتش‌نشانی آغاز می‌شود.';
$ec_lang['lpn_ff_col_available']='دبی موجود';
$ec_lang['lpn_ff_col_required']='دبی موردنیاز';
$ec_lang['lpn_ff_col_residual']='باقی‌ماندهٔ نگه‌داشته';
$ec_lang['lpn_ff_col_atrequired']='فشار در دبی موردنیاز';
$ec_lang['lpn_ff_col_affected']='بدترین اثر';
$ec_lang['lpn_ff_col_limit']='حد طراحی';
// **THE CELL THAT SAYS THE QUESTION WAS NEVER ASKED.** A junction that cannot deliver the required
// flow is never checked for what it would pull down, because the design question is not asked at a
// flow that cannot be drawn (js/lpn-fireflow.js). That cell used to print the same dash a PASSING
// junction prints, where the dash means "checked, and nothing was pulled down" -- good news drawn
// as no news.
$ec_lang['lpn_ff_not_checked']='بررسی‌نشده';
// **THE CELL FOR A JUNCTION THAT FAILED BEFORE THE TEST BEGAN.** If the residual is already unmet
// with nothing drawn, no fire flow test is run at all -- there is no available flow, no residual at
// it and no pressure at the required flow, because none of those was ever measured. A dash said
// that in a way nobody could read. Tom, 2026-09-02: *"I agree that a word or two is better."*
$ec_lang['lpn_ff_static_failed']='استاتیک رد شد، پس بررسی نشد';
// **THE LAST COLUMN NAMES WHAT WENT WRONG RATHER THAN GRADING THE JUNCTION** (Tom, 2026-09-02:
// *"What if we call it Failure modes and it can have two words, Fire and Design?"*). The two are
// independent: a junction can fail to deliver its fire flow AND pull its neighbours down, and the
// old single verdict could only name one of them.
$ec_lang['lpn_ff_col_modes']='حالت‌های خرابی';
$ec_lang['lpn_ff_mode_fire']='آتش‌نشانی';
$ec_lang['lpn_ff_mode_design']='طراحی';
// Nothing went wrong. A word, not a blank: a blank in this column would read as "not tested".
$ec_lang['lpn_ff_mode_none']='هیچ‌کدام';
$ec_lang['lpn_ff_col_solves']='اجراها';
// Which criterion the junction broke while drawing the required flow. A junction that broke nothing
// shows a dash, never one of these words.
$ec_lang['lpn_ff_limit_both']='فشار و سرعت';
$ec_lang['lpn_ff_atleast']='بیش از {flow}';
$ec_lang['lpn_ff_more']='و {n} تای دیگر اثر گرفتند';
// Split from `lpn_ff_more` 2026-09-02 (Task 573 Wave 0). One string counted affected assets in
// the Worst effect cell and undisplayed junctions under the table; a gendered language must
// agree with one noun and would have been wrong at the other call site.
$ec_lang['lpn_ff_rows_more']='گره‌های نمایش‌داده‌نشده: {n}.';
$ec_lang['lpn_ff_rows_more_links']='اتصال‌های نمایش‌داده‌نشده: {n}.';
$ec_lang['lpn_ff_design_none']='با برداشت جریان آتش‌نشانی هر گرهٔ آزمون‌شده به نوبت، هیچ‌چیز در دامنهٔ بررسی طراحی از حدهای خود تجاوز نکرد.';
$ec_lang['lpn_ff_design_off_note']='اثر بر بقیهٔ سیستم در این اجرا بررسی نشد.';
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
$ec_lang['lpn_ff_iso']='دفتر خدمات بیمه (ISO) برای یک هیدرانت منفرد حداکثر {flow} اعتبار قائل است. آن حد اینجا اعمال نمی‌شود، زیرا یک گره ممکن است بیش از یک هیدرانت را نمایندگی کند.';
// Every way a junction can fail to produce a number is named. None of them is ever shown as a flow
// of zero: "there is no available fire flow" and "the available fire flow is zero" are different
// facts, and only the first one is ever true.
$ec_lang['lpn_ff_err_at_rest']='از پیش، پیش از برداشت هر جریان آتش‌نشانی، زیر باقی‌مانده است';
$ec_lang['lpn_ff_err_converge']='شبکه همگرا نشد.';
$ec_lang['lpn_ff_err_solve']='حل‌کننده خطایی گزارش کرد و پاسخی نداد.';
$ec_lang['lpn_ff_err_not_junction']='گره نیست';
$ec_lang['lpn_ff_err_unknown']='بدون نتیجه. کد خطا: {code}';

// ---- Water > Criticality analysis (Tom, 2026-09-30) -------------------------------------------
//
// Break each asset in turn, on a copy, and report what the system loses. "Criticality analysis" is
// the industry's term (WaterGEMS, InfoWater); EPANET has no such tool and no word for it. The run
// dialog, Run, Stop, the engine sentence and the cost line are fire flow's own keys.
//
// {n}, {done} and {total} are whole numbers; {pressure} is a pressure with its unit.
$ec_lang['lpn_crit_menu']='تحلیل بحرانی بودن…';
$ec_lang['lpn_crit_menu_tip']='هر لوله، پمپ و شیر را به نوبت از شبکه برمی‌دارد و اثر آن را بر سامانه گزارش می‌کند.';
$ec_lang['lpn_crit_title']='بحرانی بودن: تحلیل';
$ec_lang['lpn_crit_intro']='هر المان به نوبت از شبکه برداشته می‌شود و شبکه در گام زمانی روی صفحه، در سناریوی فعال حل می‌شود. چیزی در پروژه تغییر نمی‌کند؛ کل اجرا روی یک نسخه انجام می‌شود.\n\nوقتی پروژه شبیه‌سازی دورهٔ گسترده دارد، گام گزارش آزمایش‌شده را می‌توان روی کل اجرا گذاشت. آنگاه هر قطعی در کل اجرا شبیه‌سازی می‌شود، و جدول کمترین فشار و گام گزارشی را که در آن رخ می‌دهد، ساعت‌هایی را که هر گره زیر کمترین فشار مجاز می‌گذراند، گام گزارشی را که در آن تانکی نخستین بار خالی می‌شود، و بزرگ‌ترین مصرف تأمین‌نشده در طول اجرا را گزارش می‌کند. کمترین فشارها فقط پیش از خالی شدن تانک خوانده می‌شوند.';
$ec_lang['lpn_crit_scope']='اتصال‌هایی که شکسته می‌شوند';
$ec_lang['lpn_crit_scope_tip']='همهٔ لوله‌ها، پمپ‌ها و شیرها، یا فقط آن‌هایی که روی نقشه انتخاب شده‌اند. مجموعه را پیش از اجرا انتخاب کنید.';
$ec_lang['lpn_crit_scope_all']='همهٔ اتصال‌ها';
$ec_lang['lpn_crit_scope_selected']='اتصال‌های انتخاب‌شده';
$ec_lang['lpn_crit_minpressure']='کمترین فشار مجاز';
$ec_lang['lpn_crit_minpressure_tip']='این همان عدد جعبهٔ کمترین فشار مجاز در سامانه در جریان آتش‌نشانی: تحلیل است. تغییر آن اینجا آنجا را هم تغییر می‌دهد.';
$ec_lang['lpn_crit_col_asset']='المان';
$ec_lang['lpn_crit_col_unserved']='مصرف تأمین‌نشده';
$ec_lang['lpn_crit_col_cutoff']='گره‌های قطع‌شده';
$ec_lang['lpn_crit_col_below']='گره‌های زیر حداقل';
$ec_lang['lpn_crit_summary']='المان‌هایی که مصرف را تأمین‌نشده می‌گذارند، یا گرهی را بدون تأمین، یا گرهی را به زیر {pressure} می‌برند ({n} از {total}).';
$ec_lang['lpn_crit_baseline_below']='گره‌هایی که بدون هیچ شکستگی هم از پیش زیر آن بودند: {n}. شمرده نمی‌شوند.';
$ec_lang['lpn_crit_working']='در حال کار: {done} از {total} المان.';
$ec_lang['lpn_crit_stopped']='پس از {done} از {total} المان متوقف شد. نتیجه‌های زیر همان‌هایی‌اند که پیش‌تر تمام شده بودند.';
$ec_lang['lpn_crit_no_selection']='هیچ اتصالی انتخاب نشده. اتصال‌ها را انتخاب کنید یا گزینهٔ «همهٔ اتصال‌ها» را انتخاب کنید.';
$ec_lang['lpn_crit_no_links']='این پروژه هنوز اتصالی ندارد، پس چیزی برای شکستن نیست.';
$ec_lang['lpn_crit_busy']='تحلیل دیگری در حال اجراست. آن را متوقف کنید، یا صبر کنید تمام شود.';
$ec_lang['lpn_crit_skipped']='{n} المان انتخاب‌شده اتصال نیستند، پس شکسته نشدند.';
$ec_lang['lpn_crit_stale']='ترسیم تغییر کرد، پس نتیجه‌های تحلیل بحرانی بودن پاک شدند. دوباره اجرایش کنید.';
$ec_lang['lpn_crit_skipdead']='رد کردن بن‌بست‌ها';
$ec_lang['lpn_crit_skipdead_tip']='اتصال بن‌بست اتصالی است که برداشتنش گره‌هایی را قطع می‌کند که فقط از راه آن می‌توان به آن‌ها رسید، بی‌آنکه مخزن یا تانکی آن سوتر باشد. زیان آن هر چیزی است که آن سوتر است، پس حل نمی‌شود. خلاصه می‌گوید چند تا رد شدند.';
$ec_lang['lpn_crit_skipped_dead']='اتصال‌های بن‌بست ردشده: {n}. هرکدام هر چیزی را که آن سوتر است قطع می‌کند.';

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
$ec_lang['lpn_ds_menu']='مقیاس‌دهی مصرف…';
$ec_lang['lpn_ds_menu_tip']='مصرف‌ها را روی یک نسخهٔ شبکه ضرب کنید و فشارها و سرعت‌ها را ببینید، یا بزرگ‌ترین مقیاس مصرفی را که سامانه تاب می‌آورد بیابید.';
$ec_lang['lpn_ds_title']='مقیاس‌دهی مصرف';
$ec_lang['lpn_ds_intro']='دکمهٔ اجرا را بزنید تا مصرف‌ها در گره‌های برگزیده در مقیاس مصرف ضرب شوند و فشارها و سرعت‌ها دیده شوند.\n\nدکمهٔ یافتن را بزنید تا بزرگ‌ترین مقیاس مصرف، با تقریب {step}، یافته شود که در آن همهٔ این گره‌ها دست‌کم کمترین فشار مجاز را نگه می‌دارند؛ جست‌وجو از 0 تا {max} انجام می‌شود.\n\nهر دو روی یک نسخهٔ شبکه کار می‌کنند که در گام زمانی روی صفحه و در سناریوی فعال حل می‌شود، پس چیزی در پروژه تغییر نمی‌کند. به‌طور پیش‌فرض فقط گام زمانی روی صفحه مقیاس‌دهی می‌شود، و ترازها و وضعیت‌ها از آن گرفته می‌شوند. وقتی پروژه شبیه‌سازی دورهٔ گسترده دارد، گام گزارش آزمایش‌شده را روی کل اجرا بگذارید تا مصرف‌ها در کل اجرا مقیاس‌دهی شوند: هر گام گزارش داوری می‌شود، تانکی که خالی شود مقیاس را رد می‌کند، و پاسخ گام گزارش محدودکننده را نام می‌برد.';
$ec_lang['lpn_ds_scope']='گره‌های مورد مقیاس‌دهی';
$ec_lang['lpn_ds_head_scale']='مقیاس‌دهی مصرف‌ها';
$ec_lang['lpn_ds_multiplier']='مقیاس مصرف';
$ec_lang['lpn_ds_multiplier_tip']='ضریبی که هر مصرف در آن ضرب می‌شود؛ 1.5 یعنی 50٪ افزایش. این ضریب افزون بر ضریب مصرف سناریوی فعال اعمال می‌شود که از پیش در مصرف‌ها هست، و هرگز در پروژه ذخیره نمی‌شود.';
$ec_lang['lpn_ds_head_search']='سامانه چه مقیاس مصرفی را تاب می‌آورد؟';
$ec_lang['lpn_ds_head_search_selected']='این گره‌ها چه مقیاس مصرفی را تاب می‌آورند؟';
$ec_lang['lpn_ds_outside_below']='در مقیاس مصرف {m}، گره‌های انتخاب‌نشده‌ای که زیر {pressure} هستند: {n} ({ids}). این‌ها پاسخ را محدود نمی‌کنند.';
$ec_lang['lpn_ds_holds_max']='✓ هر گره تا مقیاس مصرف {max}، که بالاترین حد جست‌وجو است، {pressure} را نگه می‌دارد.';
$ec_lang['lpn_ds_below_zero']='⚠ دست‌کم یک گره حتی با مصرف‌های مقیاس‌دهی‌شدهٔ صفر زیر {pressure} است.';
$ec_lang['lpn_ds_found']='✓ هر گرهٔ بررسی‌شده تا مقیاس مصرف {m} دست‌کم {pressure} را نگه می‌دارد.';
$ec_lang['lpn_ds_found_below']='⚠ مصرف‌ها همان‌طور که وارد شده‌اند (مقیاس مصرف 1) دست‌کم یک گره را زیر {pressure} می‌گذارند. بزرگ‌ترین مقیاس مصرفی که هر گره را در {pressure} یا بالاتر نگه می‌دارد {m} است.';
$ec_lang['lpn_ds_search_stopped']='جست‌وجو پیش از یافتن پاسخ متوقف شد.';
$ec_lang['lpn_ds_lowest_at']='در مقیاس مصرف {m}، کمترین فشار {pressure} است، در گرهٔ {id}.';
$ec_lang['lpn_ds_nosolve_at']='در مقیاس مصرف {m}، شبکه پاسخی نداد. {reason}';
$ec_lang['lpn_ds_scale_ok']='✓ در مقیاس مصرف {m}، هر گره {pressure} را نگه می‌دارد.';
$ec_lang['lpn_ds_scale_below']='⚠ در مقیاس مصرف {m}، گره‌های زیر {pressure}: {n}.';
$ec_lang['lpn_ds_scaled_selected']='گره‌های مقیاس‌دهی و بررسی‌شده: {n}.';
$ec_lang['lpn_ds_head_lowest']='کمترین فشارها';
$ec_lang['lpn_ds_head_velocity']='بیشترین سرعت‌ها';
$ec_lang['lpn_ds_col_link']='اتصال';
$ec_lang['lpn_ds_col_scaled']='مقیاس‌دهی‌شده';
$ec_lang['lpn_ds_col_scaled_tip']='با مصرف‌هایی که در مقیاس مصرف ضرب شده‌اند.';
$ec_lang['lpn_ds_col_unscaled']='مقیاس‌دهی‌نشده';
$ec_lang['lpn_ds_col_unscaled_tip']='با مصرف‌ها همان‌گونه که در سناریوی فعال در این گام زمانی هستند، همان مقداری که نقشه نشان می‌دهد.';
$ec_lang['lpn_ds_no_junctions']='این پروژه هنوز گرهی ندارد، پس مصرفی برای مقیاس‌دهی وجود ندارد.';
$ec_lang['lpn_ds_skipped']='المان‌های انتخاب‌شده‌ای که گره نیستند و دست‌نخورده ماندند: {n}.';
$ec_lang['lpn_ds_bad_multiplier']='یک مقیاس مصرف صفر یا بیشتر وارد کنید، مانند 1.5.';
$ec_lang['lpn_ds_stale']='ترسیم تغییر کرد، پس نتیجه‌های مقیاس‌دهی مصرف پاک شدند. دوباره اجرا کنید.';
$ec_lang['lpn_analyze_at_time']='گام زمانی: {time}.';
$ec_lang['lpn_analyze_time_moved']='⚠ این در {time} محاسبه شد، و ساعت اکنون در {now} است. برای گام زمانی روی صفحه دوباره اجرا کنید.';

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
$ec_lang['lpn_file_import_survey']='نقاط نقشه‌برداری‌شده…';
$ec_lang['lpn_file_import_survey_tip']='فهرستی از نقاط نقشه‌برداری‌شده را از یک فایل متنی می‌خواند و در هر نقطه یک گره می‌سازد، و برای هر چه فایل بیان نکرده از تنظیمات المان تازه استفاده می‌کند. مگر آنکه «خواندن توضیح به‌صورت کدهای میدانی» را علامت بزنید، لوله‌ای ترسیم نمی‌شود، و هر ردیفی که کنار گذاشته شود گزارش می‌شود. مختصات در دستگاه مختصاتی که این پروژه از پیش به کار می‌برد خوانده می‌شود، چه جای‌گذاری جغرافیایی شده باشد چه نه.';
// GeoJSON import of Shapes (Task 779). Only points, lines and polygons come in, as Shapes; the
// network is imported from an EPANET file. Every feature not imported is named in the report.
$ec_lang['lpn_file_import_shapes']='فایل GeoJSON…';
$ec_lang['lpn_file_import_shapes_tip']='نقطه‌ها، خط‌ها و چندضلعی‌های یک فایل GeoJSON را به‌صورت شکل در این پروژه می‌خواند. المان‌های شبکه در فایل وارد نمی‌شوند؛ شبکه را با فایل، وارد کردن، شبکه، فایل EPANET یا فایل، وارد کردن، شبکه، فایل GeoJSON وارد کنید. پروژه باید جای‌گذاری جغرافیایی شده باشد یا دستگاه مختصات مشخص کرده باشد.';
$ec_lang['lpn_file_import_gjnet']='فایل GeoJSON…';
$ec_lang['lpn_file_import_gjnet_tip']='یک فایل GeoJSON را به‌صورت پروژهٔ جدید باز می‌کند. نقطه‌ها به‌صورت گره، مخزن یا تانک، و خط‌ها به‌صورت لوله وارد می‌شوند. فایلی که از این صفحه برون‌بری شده همان‌طور که نوشته شده خوانده می‌شود؛ برای هر فایل دیگر، یک گام میدان‌های آن را به ویژگی‌ها و واحدها نگاشت می‌کند.';
$ec_lang['lpn_gjnet_refuse_crs']='{file} دستگاه مختصات {crs} را بیان می‌کند. موقعیت‌های GeoJSON عرض و طول جغرافیایی WGS 84 هستند (RFC 7946)، و این صفحه فایل GeoJSON را از دستگاه دیگری تبدیل نمی‌کند. لایه را از GIS در EPSG:4326 (WGS 84) برون‌بری کنید، سپس آن فایل را وارد کنید.';
$ec_lang['lpn_gjnet_refuse_empty']='{file} هیچ نقطه یا خطی ندارد.';
$ec_lang['lpn_gjnet_target_node_type']='نوع گره';
$ec_lang['lpn_gjnet_target_custom']='ویژگی سفارشی';
$ec_lang['lpn_gjnet_target_skip']='وارد نشود';
$ec_lang['lpn_gjnet_points_heading']='میدان‌های نقطه (گره‌ها، مخزن‌ها و تانک‌ها)';
$ec_lang['lpn_gjnet_lines_heading']='میدان‌های خط (لوله‌ها)';
$ec_lang['lpn_gjnet_no_fields']='این عارضه‌ها میدان ویژگی ندارند.';
$ec_lang['lpn_gjnet_col_field']='میدان';
$ec_lang['lpn_gjnet_col_example']='نمونه';
$ec_lang['lpn_gjnet_col_fills']='پر می‌کند';
$ec_lang['lpn_gjnet_col_unit']='واحد';
$ec_lang['lpn_gjnet_beta']='آزمایشی: بازخورد خواسته می‌شود';
$ec_lang['lpn_gjnet_beta_tip']='این وارد کردن روی فایل‌های اندکی از برنامه‌های GIS آزمایش شده است. برای گزارش مشکل یا پیشنهاد تغییر، {button} را در صفحه فشار دهید و فایل را شرح دهید.';
$ec_lang['lpn_gjnet_intro']='{points} نقطه و {lines} خط پیدا شد. نقطه‌ها به‌صورت گره، مخزن یا تانک و خط‌ها به‌صورت لوله وارد می‌شوند. ویژگی‌ای را که هر میدان پر می‌کند و واحد هر عدد را انتخاب کنید.';
$ec_lang['lpn_gjnet_other']='{n} عارضه نه نقطه‌اند نه خط و وارد نخواهند شد؛ گزارش آن‌ها را فهرست می‌کند.';
$ec_lang['lpn_gjnet_tolerance']='رواداری اتصال (m)';
$ec_lang['lpn_gjnet_tolerance_tip']='انتهای خطی که در این فاصله از یک نقطه، یا از انتهای خط دیگر باشد به آن متصل می‌شود. انتهای خطی که از هر نقطه دورتر از این باشد گره‌ای تازه می‌گیرد.';
$ec_lang['lpn_gjnet_working']='در حال وارد کردن {file}…';
$ec_lang['lpn_gjnet_title']='وارد کردن شبکهٔ GeoJSON: {file}';
$ec_lang['lpn_gjnet_report_lead']='هر تغییر انجام‌شده هنگام وارد کردن، و هر عارضهٔ واردنشده، در زیر با دلیل فهرست شده است:';
$ec_lang['lpn_gjnet_and_more']='و {n} مورد دیگر';
$ec_lang['lpn_gjnet_note_crs']='فایل دستگاه مختصات {crs} را بیان می‌کند، که عرض و طول جغرافیایی WGS 84 است، همان دستگاهی که RFC 7946 الزام می‌کند. موقعیت‌ها همان‌طور که بیان شده بودند خوانده شدند.';
$ec_lang['lpn_gjnet_note_crs_nad83']='فایل NAD83 (EPSG:4269) را بیان می‌کند. موقعیت‌های آن به‌صورت WGS 84 خوانده شدند، که آن‌ها را در حدود 1 تا 2 m از جایی که NAD83 می‌گذارد قرار می‌دهد.';
$ec_lang['lpn_gjnet_note_skip_geometry']='وارد نشد: عارضه نقطه یا خط نیست.';
$ec_lang['lpn_gjnet_note_skip_kind']='وارد نشد: عارضه node_type یا link_type را بیان نمی‌کند.';
$ec_lang['lpn_gjnet_note_skip_position']='وارد نشد: یک موقعیت عرض و طول جغرافیایی معتبر نیست.';
$ec_lang['lpn_gjnet_note_skip_id']='وارد نشد: نام شناسهٔ معتبر نیست، یا المان دیگری از همان نوع آن را دارد.';
$ec_lang['lpn_gjnet_note_skip_no_node']='وارد نشد: گرهٔ آغاز یا پایانی که نام برده شده در فایل نیست.';
$ec_lang['lpn_gjnet_note_skip_loop']='وارد نشد: هر دو سر خط به یک گره متصل می‌شوند.';
$ec_lang['lpn_gjnet_note_id_new']='این عارضه‌ها شناسهٔ معتبری بیان نمی‌کنند و شناسهٔ نشان‌داده‌شده در پرانتز به آن‌ها داده شد.';
$ec_lang['lpn_gjnet_note_id_dup']='این شناسه‌ها را بیش از یک عارضهٔ همان نوع بیان می‌کنند. به هر عارضهٔ بعدی شناسهٔ نشان‌داده‌شده در پرانتز داده شد.';
$ec_lang['lpn_gjnet_note_unmapped_id_point']='میدانی برای شناسهٔ نقطه انتخاب نشد، پس به هر گرهٔ واردشده از یک نقطه یک شناسه داده شد.';
$ec_lang['lpn_gjnet_note_unmapped_id_line']='میدانی برای شناسهٔ خط انتخاب نشد، پس به هر لوله یک شناسه داده شد.';
$ec_lang['lpn_gjnet_note_skip_short']='وارد نشد: یک خط دست‌کم به دو موقعیت نیاز دارد.';
$ec_lang['lpn_gjnet_note_elev_taken']='این گره‌ها تراز بیان نمی‌کنند. به هر کدام تراز گرهٔ نشان‌داده‌شده در پرانتز داده شد: برای گرهٔ افزوده‌شده در سر یک خط، گرهٔ سر دیگر لولهٔ آن، وگرنه نزدیک‌ترین گرهٔ دارای تراز.';
$ec_lang['lpn_gjnet_note_default_elev_added']='این گره‌ها در سر خط‌ها افزوده شدند و تراز پیش‌فرض، {value}، را دارند، زیرا هیچ گرهی در فایل تراز بیان نمی‌کند.';
$ec_lang['lpn_gjnet_note_demand_kept']='مخزن یا تانک مصرف ندارد، پس مصرف بیان‌شده روی این گره‌ها به‌صورت ویژگی سفارشی {key} نگه داشته شد.';
$ec_lang['lpn_gjnet_note_parts']='این خط‌های چندبخشی بخش‌هایی دارند که متصل نیستند و به‌صورت یک لوله برای هر بخش وارد شدند.';
$ec_lang['lpn_gjnet_note_parts_points']='این عارضه‌های چندنقطه‌ای به‌صورت یک گره برای هر نقطه وارد شدند.';
$ec_lang['lpn_gjnet_note_junction_added']='این گره‌ها جایی افزوده شدند که سر یک خط در فاصلهٔ {tol} از یک نقطه نیست. هر کدام مصرف پایهٔ پیش‌فرض را دارد.';
$ec_lang['lpn_gjnet_note_end_moved']='این لوله‌ها سری در فاصلهٔ {tol} از یک نقطه یا سر خط دیگر دارند، اما روی آن نیست. سر به آن متصل شد؛ بیشترین فاصله {dist} است.';
$ec_lang['lpn_gjnet_note_end_on_pipe']='این سر خط‌ها روی لولهٔ نشان‌داده‌شده در پرانتز قرار دارند، اما نه در سر آن، و به آن متصل نیستند.';
$ec_lang['lpn_gjnet_note_z']='این نقطه‌ها مختصات سوم بیان می‌کنند، که وارد نشد.';
$ec_lang['lpn_gjnet_note_default_elev']='این گره‌ها تراز بیان نمی‌کنند و تراز پیش‌فرض، {value}، را دارند.';
$ec_lang['lpn_gjnet_note_unmapped_elev']='میدانی برای تراز انتخاب نشد، پس هر گره تراز پیش‌فرض، {value}، را دارد و طول‌های خودکار اختلاف ترازی را در بر نمی‌گیرند.';
$ec_lang['lpn_gjnet_note_default_demand']='این گره‌ها مصرف پایه بیان نمی‌کنند و مصرف پایهٔ پیش‌فرض، {value}، را دارند.';
$ec_lang['lpn_gjnet_note_unmapped_demand']='میدانی برای مصرف پایه انتخاب نشد، پس هر گره مصرف پایهٔ پیش‌فرض، {value}، را دارد.';
$ec_lang['lpn_gjnet_note_default_diameter']='این لوله‌ها قطر بیان نمی‌کنند و قطر پیش‌فرض، {value}، را دارند.';
$ec_lang['lpn_gjnet_note_unmapped_diameter']='میدانی برای قطر انتخاب نشد، پس هر لوله قطر پیش‌فرض، {value}، را دارد.';
$ec_lang['lpn_gjnet_note_default_roughness']='این لوله‌ها زبری بیان نمی‌کنند و زبری پیش‌فرض، {value}، را دارند.';
$ec_lang['lpn_gjnet_note_unmapped_roughness']='میدانی برای زبری انتخاب نشد، پس هر لوله زبری پیش‌فرض، {value}، را دارد.';
$ec_lang['lpn_gjnet_note_default_k']='این لوله‌ها ضریب افت موضعی بیان نمی‌کنند، پس هر کدام 0 دارد، مانند فایل EPANET که هیچ‌کدام را بیان نکرده باشد.';
$ec_lang['lpn_gjnet_note_unmapped_k']='میدانی برای ضریب افت موضعی انتخاب نشد، پس هر لوله 0 دارد، مانند فایل EPANET که هیچ‌کدام را بیان نکرده باشد.';
$ec_lang['lpn_gjnet_note_default_tank']='این تانک‌ها عمق‌های آب و قطر تانک پیش‌فرض را دارند.';
$ec_lang['lpn_gjnet_note_length_auto']='این لوله‌ها طول بیان نمی‌کنند. هر طول از روی خط محاسبه می‌شود (خودکار).';
$ec_lang['lpn_gjnet_note_unmapped_length']='میدانی برای طول انتخاب نشد، پس طول هر لوله از روی خط محاسبه می‌شود (خودکار).';
$ec_lang['lpn_gjnet_note_value_unread']='این مقدارها عدد نیستند یا شناخته نشدند، و به کار نرفتند.';
$ec_lang['lpn_gjnet_note_field_skipped']='این میدان‌ها، همان‌طور که انتخاب شد، وارد نشدند.';
$ec_lang['lpn_gjnet_note_field_custom']='این میدان‌ها به‌صورت ویژگی‌های سفارشی وارد شدند.';
$ec_lang['lpn_gjnet_note_results']='نتیجه‌های فایل وارد نشدند. محاسبه آن‌ها را دوباره محاسبه می‌کند.';
$ec_lang['lpn_gjnet_note_demand_rows']='این گره‌ها بیش از یک ردیف مصرف داشتند. فایل GeoJSON فقط نخستین را نگه می‌دارد، که وارد شد.';
$ec_lang['lpn_gjnet_note_pipe_type']='این لوله‌ها نوع لولهٔ نشان‌داده‌شده در پرانتز را بیان می‌کنند، که فایل GeoJSON تعریفش را نگه نمی‌دارد. نوع لوله وارد نشد؛ قطر و زبری بیان‌شده در فایل وارد شدند.';
$ec_lang['lpn_gjnet_note_pattern_conflict']='این الگوها با ضریب‌های متفاوت روی عارضه‌های مختلف بیان شده‌اند. نخستین به کار رفت.';
$ec_lang['lpn_gjnet_note_end_off_node']='خط هر یک از این اتصال‌ها در گرهٔ خود آغاز یا پایان نمی‌یابد. موقعیت گره به کار رفت.';
$ec_lang['lpn_gjnet_note_not_held']='فایل GeoJSON کنترل‌ها، قاعده‌ها، تنظیمات زمان، متن‌های نقشه، گزینه‌های EPANET، یا کتابخانه‌های نوع لوله، اتصالات و منحنی بازده را نگه نمی‌دارد، پس هیچ‌کدام وارد نشدند.';
$ec_lang['lpn_geojson_import_done']='{n} شکل از {file} وارد شد.';
$ec_lang['lpn_geojson_import_done_one']='یک شکل از {file} وارد شد.';
$ec_lang['lpn_geojson_import_renamed']='{n} نام عارضه را نمی‌توان شناسهٔ شکل کرد. به هر شکل شناسهٔ دیگری داده شد و نام عارضه‌اش حفظ می‌شود: {list}.';
$ec_lang['lpn_geojson_import_renamed_one']='یک نام عارضه را نمی‌توان شناسهٔ شکل کرد. به شکل شناسهٔ دیگری داده شد و نام عارضه‌اش حفظ می‌شود: {list}.';
$ec_lang['lpn_geojson_import_skipped']='{n} عارضه وارد نشد: {list}.';
$ec_lang['lpn_geojson_import_skipped_one']='یک عارضه وارد نشد: {list}.';
$ec_lang['lpn_geojson_import_why_network']='المان شبکه';
$ec_lang['lpn_geojson_import_why_geometry']='نقطه، خط یا چندضلعی نیست';
$ec_lang['lpn_geojson_import_why_position']='موقعیت، عرض و طول جغرافیایی معتبر نیست';
$ec_lang['lpn_geojson_import_holes']='{n} حفرهٔ چندضلعی وارد نشد. یک شکل یک مرز دارد.';
$ec_lang['lpn_geojson_import_holes_one']='یک حفرهٔ چندضلعی وارد نشد. یک شکل یک مرز دارد.';
$ec_lang['lpn_geojson_import_parts']='{n} عارضهٔ چندبخشی به‌صورت یک شکل برای هر بخش وارد شد.';
$ec_lang['lpn_geojson_import_parts_one']='یک عارضهٔ چندبخشی به‌صورت یک شکل برای هر بخش وارد شد.';
$ec_lang['lpn_geojson_import_local']='موقعیت‌های GeoJSON عرض و طول جغرافیایی‌اند، و این پروژه جایی روی زمین ندارد که بتوان آن‌ها را به آن تبدیل کرد. نخست آن را با نقشه، نقشهٔ جهان، اتصال، جای‌گذاری جغرافیایی کنید، سپس دوباره وارد کنید.';
$ec_lang['lpn_geojson_import_unreadable']='{file} فایل GeoJSON نیست: {detail}';
$ec_lang['lpn_file_import_dxf']='فایل DXF…';
$ec_lang['lpn_file_import_dxf_tip']='نقطه‌ها، خط‌ها و چندخط‌های یک فایل DXF متنی (ASCII) را به‌صورت شکل در این پروژه می‌خواند و نام هر لایه را به‌عنوان ویژگی نگه می‌دارد. موجودیت‌های دیگر شمرده و فهرست می‌شوند، اما وارد نمی‌شوند. مختصات به‌عنوان X و Y این پروژه خوانده می‌شود، بدون تبدیل.';
$ec_lang['lpn_file_import_shp']='شیپ‌فایل…';
$ec_lang['lpn_file_import_shp_tip']='نقطه‌ها، خط‌ها و چندضلعی‌های یک شیپ‌فایل ESRI را به‌صورت شکل در این پروژه می‌خواند و ستون‌های ویژگی را به‌عنوان ویژگی نگه می‌دارد. یا فایل .zip را انتخاب کنید یا فایل .shp را همراه با .shx، .dbf و .prj آن (برای انتخاب چند فایل، Ctrl یا Shift را نگه دارید). مختصات در دستگاه مختصاتی غیر از دستگاه پروژه تبدیل می‌شود، و اعلان این را بیان می‌کند.';
$ec_lang['lpn_dxf_import_skipped']='{n} موجودیت وارد نشد: {list}.';
$ec_lang['lpn_dxf_import_skipped_one']='یک موجودیت وارد نشد: {list}.';
$ec_lang['lpn_dxf_import_inblocks']='در تعریف‌های بلوک';
$ec_lang['lpn_dxf_import_bulge']='{n} چندخط پاره‌خط کمانی دارند که به‌صورت پاره‌خط راست میان رأس‌هایشان وارد شدند.';
$ec_lang['lpn_dxf_import_bulge_one']='یک چندخط پاره‌خط کمانی دارد که به‌صورت پاره‌خط راست میان رأس‌هایش وارد شد.';
$ec_lang['lpn_dxf_import_units']='ترسیم واحدهایش را {theirs} بیان می‌کند و این پروژه از {ours} استفاده می‌کند. عددها تغییر نکردند.';
$ec_lang['lpn_dxf_import_refuse_geo']='ترسیم DXF مسطح است و این پروژه بر پایهٔ عرض و طول جغرافیایی است، پس مختصات {file} جایی در آن ندارد. با «تبدیل به‌عنوان…» پروژه را در یک دستگاه مختصات کپی کنید، سپس دوباره وارد کنید.';
$ec_lang['lpn_dxf_import_unreadable']='{file} فایل DXF متنی (ASCII) نیست.';
$ec_lang['lpn_dxf_import_binary']='{file} یک DXF دودویی است. آن را از برنامهٔ CAD خود به‌صورت DXF متنی (ASCII) ذخیره کنید، سپس دوباره وارد کنید.';
$ec_lang['lpn_shapes_import_frame']='مختصات به‌صورت {frame} خوانده شد، بدون تبدیل.';
$ec_lang['lpn_shapes_frame_xy']='X و Y این پروژه';
$ec_lang['lpn_shapes_frame_latlon']='عرض و طول جغرافیایی';
$ec_lang['lpn_shp_import_skipped']='{n} رکورد وارد نشد، زیرا نوع شکل آن‌ها خوانده نمی‌شود: {list}.';
$ec_lang['lpn_shp_import_skipped_one']='یک رکورد وارد نشد، زیرا نوع شکل آن خوانده نمی‌شود: {list}.';
$ec_lang['lpn_shp_import_attrs']='ستون‌های ویژگی که به‌عنوان ویژگی‌های هر شکل نگه داشته شدند: {list}.';
$ec_lang['lpn_shp_import_noprj']='فایل .prj وجود ندارد، پس مختصات به‌صورت {frame} خوانده شد، بدون تبدیل.';
$ec_lang['lpn_shp_import_prj_same']='فایل .prj دستگاه {crs} را بیان می‌کند، که دستگاه مختصات این پروژه است، پس مختصات تغییر نکرد.';
$ec_lang['lpn_shp_import_converted']='مختصات عرض و طول جغرافیایی است. با تبدیلی که نقشه به کار می‌برد به {crs} تبدیل شد.';
$ec_lang['lpn_shp_import_prj_other']='فایل .prj دستگاه {theirs} را بیان می‌کند. این پروژه دستگاه مختصاتی بیان نکرده است، پس مختصات به‌صورت {frame} خوانده شد، بدون تبدیل.';
$ec_lang['lpn_shp_import_refuse_local']='{file} در عرض و طول جغرافیایی است، و این پروژه جایی روی زمین ندارد که بتوان آن‌ها را به آن تبدیل کرد. نخست آن را با نقشه، نقشهٔ جهان، اتصال، جای‌گذاری جغرافیایی کنید، سپس دوباره وارد کنید.';
$ec_lang['lpn_shp_import_refuse_crs']='{file} دستگاه {theirs} را بیان می‌کند، و این پروژه در {ours} است. چیزی وارد نشد و چیزی تبدیل نشد.';
$ec_lang['lpn_shp_import_refuse_range']='{file} فایل .prj ندارد، و مختصات آن عرض و طول جغرافیایی نیست، پس نمی‌توان آن‌ها را در این پروژه جای داد.';
$ec_lang['lpn_shp_import_noshp']='{file} فایل .shp ندارد. یا فایل .zip یک شیپ‌فایل را انتخاب کنید یا فایل .shp را همراه با .shx، .dbf و .prj آن (برای انتخاب چند فایل، Ctrl یا Shift را نگه دارید).';
$ec_lang['lpn_shp_import_manyshp']='{file} بیش از یک شیپ‌فایل دارد. هر بار یکی را وارد کنید.';
$ec_lang['lpn_shp_import_unreadable']='{file} شیپ‌فایلی نیست که این صفحه بتواند بخواند: {detail}';
$ec_lang['lpn_shp_import_pick_hint']='یک شیپ‌فایل چند فایل است. فایل .shp را همراه با .shx، .dbf و .prj آن انتخاب کنید (برای انتخاب چند فایل، Ctrl یا Shift را نگه دارید)، یا فایل .zip را انتخاب کنید.';
$ec_lang['lpn_shp_import_webmerc_ask']='{file} فایل .prj ندارد و عددهایش عرض و طول جغرافیایی نیست، اما با متر مرکاتور وب (EPSG:3857)، یعنی دستگاهی که QGIS و نقشه‌های وب به کار می‌برند، سازگار است. آن‌ها را به‌صورت EPSG:3857 وارد کنید و به این پروژه تبدیل کنید؟';
$ec_lang['lpn_shp_import_webmerc_ok']='وارد کردن به‌صورت EPSG:3857';
$ec_lang['lpn_shp_import_webmerc_far_ask']='{file} دستگاه {theirs} را بیان می‌کند، و با خواندن در آن دستگاه، مختصاتش {km} کیلومتر از این پروژه فاصله دارد. با خواندن به‌صورت متر مرکاتور وب (EPSG:3857)، یعنی دستگاهی که QGIS و نقشه‌های وب به کار می‌برند، دقیقاً در محل این پروژه قرار می‌گیرد. آن‌ها را به‌صورت EPSG:3857 وارد کنید و به این پروژه تبدیل کنید؟';
$ec_lang['lpn_shp_import_reprojected']='مختصات از {theirs} به {ours} تبدیل شد.';
$ec_lang['lpn_shp_import_unplaced']='{n} رکورد مختصاتی دارد که این پروژه نمی‌تواند جای دهد، مانند عرض جغرافیایی فراتر از حد نقشه. شمارهٔ رکوردها: {list}.';
$ec_lang['lpn_shp_import_unplaced_one']='یک رکورد مختصاتی دارد که این پروژه نمی‌تواند جای دهد، مانند عرض جغرافیایی فراتر از حد نقشه. شمارهٔ رکورد: {list}.';
$ec_lang['lpn_shapes_import_none']='چیزی از {file} وارد نشد.';
$ec_lang['lpn_shp_import_convert_hint']='با «تبدیل به‌عنوان…» پروژه را در {theirs} کپی کنید، سپس دوباره وارد کنید.';
$ec_lang['lpn_shp_import_damaged']='{file} آسیب‌دیده یا ناقص است، پس چیزی وارد نشد.';
$ec_lang['lpn_shp_import_deleted']='{n} رکورد که در .dbf حذف‌شده علامت خورده بودند، وارد نشدند.';
$ec_lang['lpn_shp_import_deleted_one']='یک رکورد که در .dbf حذف‌شده علامت خورده بود، وارد نشد.';
$ec_lang['lpn_dxf_import_paperspace']='در فضای کاغذ';
$ec_lang['lpn_shapes_import_more']='و {n} مورد دیگر';
$ec_lang['lpn_survey_read_error']='آن فایل نتوانست از دیسک شما خوانده شود.';
$ec_lang['lpn_survey_cancelled']='چیزی ساخته نشد و چیزی تغییر نکرد.';
// What the project calls its two axes, for a sentence js/lpn-survey.js writes about a column. The
// page's own axisNames() answers this for a project that is open; these two are the fallback for a
// reading done before there is one, and they are the surveyor's own words rather than the map's.
// A column in a file that states no names of its own. Counted from 1, the way a spreadsheet does.
$ec_lang['lpn_survey_err_empty']='آن فایل چیزی در خود ندارد.';
$ec_lang['lpn_survey_err_unreadable']='آن فایل نتوانست به‌صورت فهرست نقاط نقشه‌برداری‌شده خوانده شود.';
$ec_lang['lpn_survey_err_ambiguous_coord']='بیش از یک ستون در آن فایل می‌تواند {axis} باشد ({detail})، و این صفحه میان آن‌ها انتخاب نمی‌کند. فقط یکی از آن‌ها را به نام {axis} بگذارید و دوباره تلاش کنید.';
$ec_lang['lpn_survey_err_no_points']='حتی یک ردیف از آن فایل نتوانست به‌صورت یک نقطهٔ نقشه‌برداری‌شده خوانده شود. ردیف‌های خوانده‌شده: {detail}';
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
$ec_lang['lpn_survey_format_label']='قالب فایل:';
$ec_lang['lpn_survey_format_internal']='تعیین‌شده درونی';
$ec_lang['lpn_survey_create']='ساخت گره‌ها';
// Which of the two answered for THIS file, said out loud, so the reader can see that a header beat
// the chooser rather than taking it on trust.
$ec_lang['lpn_survey_note_header_unread']='خط نخست نادیده گرفته شد: هیچ ستونی که این صفحه بشناسد نام نمی‌برد.';
$ec_lang['lpn_survey_type_label']='نوع گره:';
$ec_lang['lpn_survey_confirm_junction']='{n} گره یافت شد. ادامه یابد؟';
$ec_lang['lpn_survey_confirm_reservoir']='{n} مخزن یافت شد. ادامه یابد؟';
$ec_lang['lpn_survey_confirm_tank']='{n} تانک یافت شد. ادامه یابد؟';
$ec_lang['lpn_survey_report_junction']='{n} گره وارد شد، {m} تای آن‌ها با تراز.';
$ec_lang['lpn_survey_report_reservoir']='{n} مخزن وارد شد، {m} تای آن‌ها با تراز.';
$ec_lang['lpn_survey_report_tank']='{n} تانک وارد شد، {m} تای آن‌ها با تراز.';
$ec_lang['lpn_survey_report_clean']='هر نقطهٔ فایل بدون تغییر وارد شد.';
$ec_lang['lpn_survey_report_notes']='خطاها و یادداشت‌های وارد کردن:';
$ec_lang['lpn_survey_sev_error']='خطا';
$ec_lang['lpn_survey_sev_warning']='هشدار';
$ec_lang['lpn_survey_note_line']='خط {line}: {sev}: {code}: {text}';
$ec_lang['lpn_survey_note_row_short']='ستون‌های کمتر از حد لازم برای قالب فایل بالا.';
$ec_lang['lpn_survey_note_coord_missing']='سلول {axis} خالی است.';
$ec_lang['lpn_survey_note_bad_coord']='{axis} به‌صورت عدد خوانده نمی‌شود.';
$ec_lang['lpn_survey_note_coord_range']='{axis} بیرون از بازه‌ای است که این پروژه اجازه می‌دهد.';
$ec_lang['lpn_survey_note_bad_elev']='تراز غیرعددی. بدون تراز وارد شد.';
$ec_lang['lpn_survey_note_ambiguous_elev']='بیش از یک ستون می‌تواند تراز باشد، پس هیچ‌کدام خوانده نشد.';
$ec_lang['lpn_survey_note_blank_rows']='خط‌های خالی نادیده گرفته شد: {detail}.';
$ec_lang['lpn_survey_note_id_duplicate']='نام از پیش زودتر در این فایل استفاده شده، نام تازه‌ای داده شد.';
$ec_lang['lpn_survey_note_id_taken']='نام از پیش در پروژه هست، نام تازه‌ای داده شد.';
$ec_lang['lpn_survey_note_id_invalid']='این نام اینجا قابل‌استفاده نیست، نام تازه‌ای داده شد.';
// Field codes (Task 771): the Description read as Carlson-style codes. See dev/survey-codes.md.
$ec_lang['lpn_survey_codes_toggle']='خواندن توضیح به‌صورت کدهای میدانی';
$ec_lang['lpn_survey_codes_tip']='نخستین واژهٔ هر توضیح را به‌صورت یک کد از جدول بخوانید. نقاطی که کد خط یکسان دارند به ترتیب فایل در یک لوله به هم می‌پیوندند، و WL1 و WL2 خط‌های جداگانه‌اند. +0 یک خط را آغاز می‌کند، -0 آن را پایان می‌دهد، و CLO آن را می‌بندد. JPN که نام یک نقطه پس از آن بیاید به آن نقطه می‌پیوندد (Carlson)، و Civil 3D آن را CPN می‌نویسد.';
$ec_lang['lpn_survey_codes_col_code']='کد';
$ec_lang['lpn_survey_codes_col_type']='نوع المان';
$ec_lang['lpn_survey_codes_add']='افزودن کد';
$ec_lang['lpn_survey_codes_remove']='حذف کد';
$ec_lang['lpn_survey_confirm_coded']='{j} گره، {r} مخزن، {t} تانک و {p} لوله یافت شد. ادامه می‌دهید؟';
$ec_lang['lpn_survey_report_coded']='{j} گره، {r} مخزن، {t} تانک و {p} لوله وارد شد، که {m} گره دارای تراز بودند.';
$ec_lang['lpn_survey_note_code_unknown']='کد در جدول کد نیست، به‌صورت نوع گرهٔ برگزیده در بالا وارد شد.';
$ec_lang['lpn_survey_note_code_two_nodes']='بیش از یک کد گره، نخستین استفاده شد.';
$ec_lang['lpn_survey_note_code_unread']='هر واژه کدی نیست که این صفحه می‌خواند، در توضیح نگه داشته شد.';
$ec_lang['lpn_survey_note_vertex_text']='هر واژه کدی نیست که این صفحه می‌خواند، و یک رأس توضیحی نگه نمی‌دارد.';
$ec_lang['lpn_survey_note_join_missing']='JPN یا CPN نقطه‌ای را نام می‌برد که در این فایل یا پروژه نیست، لوله‌ای برای آن ترسیم نشد.';
$ec_lang['lpn_survey_note_join_no_line']='JPN یا CPN روی نقطه‌ای بدون کد خط، لوله‌ای برای آن ترسیم نشد.';
$ec_lang['lpn_survey_note_pipe_one_node']='این خط بدون هیچ گرهٔ دیگری در میان به همان گره بازمی‌گردد، لوله‌ای برای آن ترسیم نشد.';
$ec_lang['lpn_survey_note_line_one_point']='تنها نقطهٔ این خط، لوله‌ای از آن ترسیم نشد.';
$ec_lang['lpn_survey_note_vertices']='نقاطی که رأس لوله شدند: {detail}. یک رأس نام، تراز یا توضیحی نگه نمی‌دارد.';
$ec_lang['lpn_survey_note_no_desc']='کدهای میدانی روشن است، اما این فایل ستون توضیح ندارد، پس هیچ کدی خوانده نشد.';
$ec_lang['lpn_survey_note_ring_junction']='این نقطه گره شد تا حلقه بسته شود.';
$ec_lang['lpn_survey_note_pipe_zero_length']='این نقطه در همان جای گرهٔ پیش از خود است، پس لولهٔ میان آن‌ها طول ندارد.';
$ec_lang['lpn_survey_note_node_on_pipe']='این نقطه دقیقاً روی لوله‌ای است که به آن نپیوسته. اگر متصل‌اند، برای گفتن این، JPN اضافه کنید.';
$ec_lang['lpn_settings_demand_model']='مدل مصرف';
$ec_lang['lpn_settings_demand_model_tip']='برگزینید گره‌ها چگونه دبی دریافت کنند. مصرف‌محور (DDA) هر مصرف را بدون توجه به فشار کامل تحویل می‌دهد. فشارمحور (PDA) در جایی که فشار زیر فشار لازم است کمتر از مصرف تحویل می‌دهد، و فقط حل‌کنندهٔ EPANET آن را محاسبه می‌کند.';
$ec_lang['lpn_settings_demand_model_dda']='مصرف‌محور';
$ec_lang['lpn_settings_demand_model_pda']='فشارمحور';
$ec_lang['lpn_settings_min_pressure']='کمترین فشار';
$ec_lang['lpn_settings_min_pressure_tip']='فشاری را وارد کنید که در آن یا زیر آن یک گره هیچ دبی‌ای دریافت نمی‌کند. از واحد فشار این پروژه استفاده کنید.';
$ec_lang['lpn_settings_req_pressure']='فشار لازم';
$ec_lang['lpn_settings_req_pressure_tip']='فشاری را وارد کنید که در آن یا بالاتر از آن یک گره مصرف کامل خود را دریافت می‌کند. باید از کمترین فشار بزرگ‌تر باشد. از واحد فشار این پروژه استفاده کنید. برای استفاده از پیش‌فرض EPANET آن را خالی بگذارید، که برای واحدهای دبی آمریکایی بر حسب psi و در غیر آن بر حسب متر است.';
$ec_lang['lpn_settings_pressure_exponent']='توان فشار';
$ec_lang['lpn_settings_pressure_exponent_tip']='توان منحنی‌ای را وارد کنید که از دبی صفر در کمترین فشار تا مصرف کامل در فشار لازم بالا می‌رود.';
$ec_lang['lpn_result_delivered_demand']='مصرف تحویل‌شده';
$ec_lang['lpn_result_delivered_demand_tip']='دبی‌ای که این گره در مدل مصرف فشارمحور واقعاً دریافت می‌کند. هنگامی که فشار زیر فشار لازم باشد، از مصرف کمتر است.';
$ec_lang['lpn_result_demand_deficit']='کسری مصرف';
$ec_lang['lpn_result_demand_deficit_tip']='بخشی از مصرف این گره که تحویل داده نمی‌شود، زیرا فشار زیر فشار لازم است.';
$ec_lang['lpn_pda_deficit_note']='گره‌هایی که کمتر از مصرفشان دریافت می‌کنند: {n}.';
$ec_lang['lpn_diag_pda_pressures']='فشار لازم باید از کمترین فشار بزرگ‌تر باشد. یکی از آن‌ها را در تنظیمات تغییر دهید.';
$ec_lang['lpn_inp_drop_pressure_unit']='این فایل واحد فشاری غیر از آنچه این صفحه برای واحد دبی آن می‌خواند بیان می‌کند، که برای واحدهای آمریکایی psi و در غیر آن متر است. هر فشار در فایل به همان شیوه خوانده می‌شود، پس تنظیمات شیرها، گسیلنده‌ها و حدهای فشارمحور موجود در آن را بررسی کنید. سطر نگه داشته می‌شود و دوباره نوشته می‌شود.';

// Map > Screenshot (Tom, 2026-10-05): a snipping tool that re-draws the dragged map area larger than its screen size (3x unless the Screenshot box says otherwise).
$ec_lang['lpn_screenshot_menu']='نماگرفت';
$ec_lang['lpn_screenshot_tip']='از ناحیه‌ای از نقشه که می‌کشید، با وضوحی بالاتر از صفحه، تصویر می‌گیرد. روی آن علامت‌گذاری کنید، سپس با دکمهٔ کپی آن را در یک گزارش بچسبانید. بدون کشیدن کلیک کنید تا کل نقشه گرفته شود.';
$ec_lang['lpn_screenshot_hint']='یک مستطیل روی نقشه بکشید، یا برای کل نقشه کلیک کنید. Esc لغو می‌کند.';
$ec_lang['lpn_screenshot_copied']='نماگرفت کپی شد.';
$ec_lang['lpn_screenshot_saved']='کلیپ‌بورد اینجا در دسترس نیست، پس نماگرفت به‌صورت یک فایل PNG بارگیری شد.';
$ec_lang['lpn_screenshot_no_basemap']='نقشهٔ خیابان یا تصویر ماهواره‌ای را نمی‌شد گنجاند.';
$ec_lang['lpn_screenshot_failed']='نماگرفت ساخته نشد.';
$ec_lang['lpn_snip_hint_free']='دور ناحیه‌ای که می‌خواهید برش بخورد بکشید، یا برای کل نقشه کلیک کنید. Esc لغو می‌کند.';
$ec_lang['lpn_snip_tip_rect']='برش یک مستطیل (S)';
$ec_lang['lpn_snip_tip_free']='برش یک شکل آزاد (S)';
$ec_lang['lpn_snip_tip_mode']='شکل برش';
$ec_lang['lpn_snip_tip_map']='نماگرفت از کل نقشه';
$ec_lang['lpn_snip_tip_pen']='قلم';
$ec_lang['lpn_snip_tip_eraser']='پاک‌کن: روی یک خط کلیک کنید تا حذف شود (E)';
$ec_lang['lpn_snip_tip_undo']='واگرد (Ctrl+Z)';
$ec_lang['lpn_snip_tip_redo']='بازگرد (Ctrl+Y)';
$ec_lang['lpn_snip_tip_copy']='کپی (Ctrl+C)';
$ec_lang['lpn_screenshot_scale_tip']='اندازهٔ تصویر به‌صورت مضربی از ناحیهٔ روی صفحه. مضرب بزرگ‌تر واضح‌تر است و فایل بزرگ‌تری می‌سازد.';
$ec_lang['lpn_prop_label_unit']='{label} ({unit})';
$ec_lang['lpn_prop_label_symbol_unit']='{label}، {symbol} ({unit})';
$ec_lang['lpn_prop_label_symbol']='{label}، {symbol}';
$ec_lang['lpn_guide_page_open']='باز کردن برنامه';
$ec_lang['lpn_guide_page_desc']='راهنمای کاربر {name}: یک صفحه برای هر فصل، از نقشه و ویژگی‌ها تا سناریوها، تحلیل جریان آتش‌نشانی و تحلیل بحرانی بودن.';
$ec_lang['lpn_guide_page_what']='{name} یک برنامهٔ وب رایگان برای مدل‌سازی شبکه‌های توزیع آب است و گسترشی از EPANET به شمار می‌آید.';
$ec_lang['lpn_guide_page_missing']='چنین فصلی وجود ندارد. فصل‌ها در زیر فهرست شده‌اند.';
$ec_lang['lpn_guide_text_demands_box']='دسته‌های مصرف گرهٔ انتخاب‌شده را فهرست می‌کند، یک ردیف برای هر دسته، با مصرف پایه و الگوی مصرف هر دسته. دکمهٔ مثبت یک دسته می‌افزاید. با بیش از یک دسته، مصرف پایه در ویژگی‌ها مجموع آن‌هاست و فقط‌خواندنی است. مشترک‌های یکجاشده در گره همراه با مصرفشان فهرست می‌شوند. در یک سناریو، ویرایش یک مقدار اختصاصی است و پایه تغییر نمی‌کند.';
$ec_lang['lpn_guide_scn_move_term']='جابه‌جایی یا ادغام میان سناریوها';
$ec_lang['lpn_guide_scn_move_def']='<p>برای جابه‌جا کردن یا ادغام المان‌ها از یک سناریو در سناریوی دیگر، جدول آن‌ها را باز کنید، با منوی راست‌کلیک <strong>نمایش سناریوها</strong> را بزنید، سپس در هر سناریو کلید <strong>فعال است</strong>؟ و <strong>پاک کردن مقدار اختصاصی</strong> را به دلخواه تنظیم کنید.</p>';
$ec_lang['lpn_guide_cmp_byasset_def']='<p>زیر جدول، <strong>نتیجه‌ها بر حسب المان</strong> برای هر المان از نوعی که در <strong>نوع المان</strong> انتخاب شده یک ردیف فهرست می‌کند، با یک ستون برای هر نتیجهٔ علامت‌دار در هر سناریو، برای نمونه فشار در هر گره در پایه، روز بیشینه و ساعت اوج. سناریویی که کل مدت اجرا دارد در گام زمانی روی صفحه خوانده می‌شود، یا در آخرین گام زمانی‌اش اگر اجرایش زودتر تمام شود، و هر عنوان زمان خوانده‌شده را نشان می‌دهد. سناریویی که نتوان حلش کرد ستون‌های خالی و یادداشتی دارد که دلیل را می‌گوید، و سناریویی که همگرا نشده در عنوان‌هایش با (همگرا نشد) نشانه‌گذاری می‌شود. کپی جدول را به‌صورت متن جداشده با Tab روی کلیپ‌بورد می‌گذارد، آمادهٔ چسباندن در صفحه‌گسترده. <strong>دانلود CSV</strong> همان جدول را به‌صورت فایل ذخیره می‌کند. هر دو واحدها را در عنوان‌ها و عددها را کامل، بدون گردکردن نشان‌داده‌شده در جعبه، می‌آورند. علامت یک دبی فقط جهتی را نشان می‌دهد که حل‌کننده برای لوله فرض کرده است؛ بیرون از حل‌کننده فقط برای نشان دادن در این جدول به کار می‌آید که آیا دبی میان سناریوها جهتش را عوض کرده است یا نه.</p>';
$ec_lang['lpn_guide_ff_dur_def']='<p>وقتی پروژه شبیه‌سازی دورهٔ گسترده دارد، زیر <strong>گام گزارش آزمایش‌شده</strong>، <strong>یک آتش‌سوزی برای مدت بیان‌شده</strong> را انتخاب کنید. آنگاه <strong>جریان آتش‌نشانی موردنیاز</strong> در همان یک گرهٔ انتخاب‌شده روی نقشه کشیده می‌شود، از زمان «<strong>آتش‌سوزی آغاز می‌شود در</strong>» شروع می‌شود و به مدت «<strong>مدت آتش‌سوزی</strong>» طول می‌کشد، که هر دو مضرب صحیح گام زمانی الگو هستند. کل شبیه‌سازی روی یک نسخه از شبکه اجرا می‌شود و با همان شبیه‌سازی بدون آتش‌سوزی مقایسه می‌شود. خلاصه می‌گوید آیا گره <strong>فشار باقی‌مانده برای نگه‌داشتن</strong> در حین آتش‌سوزی را نگه می‌دارد، کمترین فشار در هر جا چقدر است، آیا تانکی خالی می‌شود، و آیا سامانه پس از آتش‌سوزی بازمی‌گردد. یک جدول کمترین سطح هر تانک را می‌دهد و جدول دیگر فشار گرهٔ آتش‌سوزی را در هر گام گزارش.</p>';
$ec_lang['lpn_ex_valves_title']='انواع شیر، گالن بر دقیقه (US)';
$ec_lang['lpn_ex_valves_desc']='یک مخزن بالای تپه از طریق یک PBV یک گرهٔ مرکزی را تغذیه می‌کند، و یک PRV، PSV، FCV، TCV و GPV از آن منشعب می‌شوند، که هر کدام در شبکهٔ حل‌شده تنظیم می‌کند. گالن بر دقیقه، با فوت و اینچ.';
$ec_lang['lpn_ex_extension_si_title']='گسترش شبکهٔ جانسون سیتی، لیتر بر ثانیه (SI)';
$ec_lang['lpn_ex_extension_si_desc']='مدل گسترش لولهٔ اصلی با سناریوهای کالیبراسیون آزمایشی. سامانهٔ موجود در جانسون سیتی، تگزاس، بر پایهٔ یک آزمون جریان هیدرانت به‌صورت یک مخزن و یک پمپ مدل شده است. یک حلقهٔ تازه از لولهٔ اصلی 300 mm و 200 mm به آن متصل می‌شود. یک گرهٔ هیدرانت آتش‌نشانی 95 L/s را با فشار باقی‌مانده 14 m تحویل می‌دهد. لیتر بر ثانیه، با متر و میلی‌متر.';
$ec_lang['lpn_ex_extension_title']='گسترش شبکهٔ جانسون سیتی، گالن بر دقیقه (US)';
$ec_lang['lpn_ex_extension_desc']='مدل گسترش لولهٔ اصلی با سناریوهای کالیبراسیون آزمایشی. سامانهٔ موجود در جانسون سیتی، تگزاس، بر پایهٔ یک آزمون جریان هیدرانت به‌صورت یک مخزن و یک پمپ مدل شده است. یک حلقهٔ تازه از لولهٔ اصلی 12 اینچ و 8 اینچ به آن متصل می‌شود. یک گرهٔ هیدرانت آتش‌نشانی 1,500 gpm را با فشار باقی‌مانده 20 psi تحویل می‌دهد. گالن بر دقیقه، با فوت و اینچ.';
$ec_lang['lpn_ex_well_si_title']='چاه و تانک ماندی، لیتر بر ثانیه (SI)';
$ec_lang['lpn_ex_well_si_desc']='یک چاه، پمپ، شیر یک‌طرفه، حلقه و تانک بلند، با شبیه‌سازی دورهٔ گسترده 24 ساعته و سناریوهایی برای روز بیشینه و ساعت اوج، در ماندی، تگزاس. یک گرهٔ هیدرانت آتش‌نشانی 32 L/s را با فشار باقی‌مانده 14 m تحویل می‌دهد. لیتر بر ثانیه، با متر و میلی‌متر.';
$ec_lang['lpn_ex_well_title']='چاه و تانک ماندی، گالن بر دقیقه (US)';
$ec_lang['lpn_ex_well_desc']='یک چاه، پمپ، شیر یک‌طرفه، حلقه و تانک بلند، با شبیه‌سازی دورهٔ گسترده 24 ساعته و سناریوهایی برای روز بیشینه و ساعت اوج، در ماندی، تگزاس. یک گرهٔ هیدرانت آتش‌نشانی 500 gpm را با فشار باقی‌مانده 20 psi تحویل می‌دهد. گالن بر دقیقه، با فوت و اینچ.';
$ec_lang['lpn_result_status_cv']='CV';
$ec_lang['lpn_ovm_dot_clear_one']='برای پاک کردن این مقدار اختصاصی کلیک کنید.';
$ec_lang['lpn_ovm_dot_alt']='این مقدار اختصاصی در گزینهٔ جایگزین «{alternative}» ذخیره شده است.';
$ec_lang['lpn_ovm_dot_alt_shared']='این مقدار اختصاصی در گزینهٔ جایگزین «{alternative}» ذخیره شده است که {list} نیز از آن استفاده می‌کنند، پس پاک کردن یا ویرایش آن آن‌ها را هم تغییر می‌دهد.';
$ec_lang['lpn_ovm_dot_set_from']='به ارث رسیده از {name}. برای آنکه در این سناریو یک مقدار اختصاصی با همین مقدار نشان‌داده‌شده شود کلیک کنید.';
$ec_lang['lpn_morph_vertex']='رأس';
$ec_lang['lpn_morph_vertex_base']='یک گره را فقط در پایه می‌توان به رأس تغییر داد، زیرا خم‌های یک لوله در هر سناریو یکسان است.';
$ec_lang['lpn_morph_vertex_base_ask']='یک گره را فقط در پایه می‌توان به رأس تغییر داد، زیرا خم‌های یک لوله در هر سناریو یکسان است. به پایه بروم و تغییر دهم؟';
$ec_lang['lpn_morph_vertex_switch']='رفتن به پایه و تغییر نوع';
$ec_lang['lpn_morph_vertex_type']='{id} به رأس تغییر داده نشد: فقط یک گره می‌تواند رأس شود.';
$ec_lang['lpn_morph_vertex_links']='{id} به رأس تغییر داده نشد: {n} لوله را به هم وصل می‌کند، و رأس به دقیقاً یک لوله تعلق دارد، پس گره باید دقیقاً دو لوله را وصل کند.';
$ec_lang['lpn_morph_vertex_kind']='{id} به رأس تغییر داده نشد: پمپ یا شیری به آن وصل است، و رأس فقط به یک لوله تعلق دارد.';
$ec_lang['lpn_morph_vertex_loop']='{id} به رأس تغییر داده نشد: دو لولهٔ آن به یک گرهٔ دیگر مشترک می‌پیوندند، و یک لوله نمی‌تواند از یک گره آغاز شود و به همان گره ختم شود.';
$ec_lang['lpn_morph_vertex_demand']='{id} به رأس تغییر داده نشد: مصرف یا ضریب گسیلنده دارد، و رأس هیچ‌کدام را ندارد. ابتدا آن‌ها را 0 کنید.';
$ec_lang['lpn_morph_vertex_customers']='{id} به رأس تغییر داده نشد: مشترک‌ها به آن وصل‌اند، و رأس مشترک ندارد.';
$ec_lang['lpn_morph_vertex_text']='{id} به رأس تغییر داده نشد: یک متن به آن چسبیده است.';
$ec_lang['lpn_morph_vertex_pipes']='{id} به رأس تغییر داده نشد: دو لولهٔ آن در قطر یا زبری فرق دارند، و یک لوله نمی‌تواند هر دو را داشته باشد.';
$ec_lang['lpn_morph_vertex_own']='{id} به رأس تغییر داده نشد: تراز، تگ، توضیح یا دادهٔ دیگری از خودش دارد، و رأس هیچ‌کدام را ندارد. ابتدا آن داده را پاک کنید.';
$ec_lang['lpn_morph_vertex_clear_both']='تراز {elev} و مصرف‌های {demands} در {id} پاک شود؟';
$ec_lang['lpn_morph_vertex_clear_elev']='تراز {elev} در {id} پاک شود؟';
$ec_lang['lpn_morph_vertex_clear_demand']='مصرف‌های {demands} در {id} پاک شود؟';
$ec_lang['lpn_morph_vertex_clear_quality']='کیفیت اولیهٔ {quality} در {id} پاک شود؟';
$ec_lang['lpn_morph_vertex_clear_also']='کیفیت اولیهٔ {quality} نیز پاک می‌شود.';
$ec_lang['lpn_morph_vertex_done']='{n} گره به رأس تغییر داده شد. در هر کدام، دو لوله اکنون یک لوله‌اند که شناسه و مقدارهای نخستین آن‌ها را نگه می‌دارد.';
$ec_lang['lpn_calc_hint']='وقتی «محاسبهٔ خودکار» روشن است، این فرمان لازم نیست.';
$ec_lang['lpn_calc_hint_mute']='دیگر نشان نده';
$ec_lang['lpn_replace_selected_only']='فقط المان‌های انتخاب‌شده';
$ec_lang['lpn_dxf_note_headloss']='فرمول افت هد: {formula} ({code}). ROUGHNESS ضریب زبری همان فرمول است.';
$ec_lang['lpn_dxf_note_demand_multiplier']='ضریب مصرف: {n}.';
$ec_lang['lpn_dxf_sections_header']='بخش‌های EPANET این شبکه: الگوها، کنترل‌ها، قاعده‌ها، زمان‌ها، گزینه‌ها و تنظیمات دیگری که بلوک‌ها نمی‌توانند نگه دارند. EPANET++ هنگام وارد کردن DXF این متن را دوباره می‌خواند. می‌توانید این متن را جابه‌جا کنید یا لایه‌اش را قفل کنید؛ آن را روی لایهٔ {layer} نگه دارید.';
$ec_lang['lpn_dxf_curve_points']='نقطه‌های منحنی هد پمپ (دبی، هد)';
$ec_lang['lpn_file_import_msx']='فایل EPANET-MSX…';
$ec_lang['lpn_file_import_msx_tip']='یک فایل EPANET-MSX (.msx) را به این پروژه ضمیمه می‌کند، یا فایلی را که از پیش ضمیمه شده نشان می‌دهد. با پروژه نگه داشته می‌شود، بدون تغییر دوباره نوشته می‌شود، و موتور EPANET-MSX آن را در شبیه‌سازی دورهٔ گسترده اجرا می‌کند.';
$ec_lang['lpn_file_export_item_msx']='فایل EPANET-MSX…';
$ec_lang['lpn_file_export_msx_tip']='فایل EPANET-MSX ضمیمه‌شده را دقیقاً همان‌طور که وارد شده بود بارگیری می‌کند.';
$ec_lang['lpn_msx_report_heading']='{file} ضمیمه شد';
$ec_lang['lpn_msx_report_kept']='این فایل EPANET-MSX با پروژه نگه داشته می‌شود و هنگام برون‌بری فایل EPANET-MSX بدون تغییر دوباره نوشته می‌شود. کیفیت آب در تنظیمات، محاسبه، کیفیت روی چندگونه‌ای (EPANET-MSX) گذاشته شده است، پس یک شبیه‌سازی دورهٔ گسترده همهٔ گونه‌های فایل را اجرا می‌کند.';
$ec_lang['lpn_msx_report_species']='گونه‌های فایل: {list}.';
$ec_lang['lpn_msx_report_no_species']='هیچ گونه‌ای در فایل فهرست نشده است.';
$ec_lang['lpn_msx_too_big']='{file} برای نگه‌داری در حافظهٔ مرورگر بیش از اندازه بزرگ است، پس ضمیمه نشد.';
$ec_lang['lpn_msx_report_missing']='شناسه‌هایی در فایل که این شبکه ندارد: {ids}.';
$ec_lang['lpn_msx_not_msx']='{file} شبیه فایل EPANET-MSX نیست: بخش [SPECIES] ندارد.';
$ec_lang['lpn_msx_attached_heading']='فایل EPANET-MSX ضمیمه‌شده: {file}';
$ec_lang['lpn_msx_removed']='{file} از این پروژه برداشته شد.';
$ec_lang['lpn_quality_msx']='چندگونه‌ای (EPANET-MSX)';
$ec_lang['lpn_quality_msx_species']='گونه';
$ec_lang['lpn_quality_msx_species_tip']='گونهٔ EPANET-MSX که رنگ‌های نقشه، پنل جدول‌ها و پنل نمودار نشان می‌دهند. همهٔ گونه‌های فایل در همان یک اجرا محاسبه می‌شوند، پس تغییر این به اجرای تازه نیاز ندارد. مقدارها در واحدهایی‌اند که فایل EPANET-MSX اعلام می‌کند: جرم بر لیتر برای گونهٔ توده‌ای، جرم بر واحد سطح برای گونهٔ دیواره‌ای.';
$ec_lang['lpn_quality_msx_none']='هیچ فایل EPANET-MSX به این پروژه ضمیمه نشده است. با فایل، وارد کردن، شبکه، فایل EPANET-MSX یکی را ضمیمه کنید.';
$ec_lang['lpn_result_msx_tip']='مقدار این گونهٔ EPANET-MSX، محاسبه‌شده با موتور EPANET-MSX، در واحدهایی که فایل EPANET-MSX اعلام می‌کند. برای یک اتصال، میانگین در طول اتصال است.';
$ec_lang['lpn_inpup_ask_title']='وارد کردن {file}';
$ec_lang['lpn_inpup_lead']='جای وارد کردن این فایل EPANET را برگزینید: در یک پروژهٔ جدید، یا در همین پروژه.\n\nهنگام وارد کردن، المان‌ها با شناسه مطابقت داده می‌شوند. مقدارها در المان‌های مطابق تغییر می‌کنند، المان‌هایی که فقط در فایل واردشده‌اند افزوده می‌شوند، و المان‌هایی که فقط در این پروژه‌اند بدون تغییر می‌مانند.';
$ec_lang['lpn_inpup_how']='در این پروژه، المان‌ها با شناسه مطابقت داده می‌شوند. مقدارها در المان‌های مطابق تغییر می‌کنند، المان‌هایی که فقط در فایل‌اند افزوده می‌شوند، و المان‌هایی که فقط در این پروژه‌اند بدون تغییر می‌مانند.';
$ec_lang['lpn_inpup_base_note']='برگزیدن پایه هیچ مقدار اختصاصی سناریو را پاک نمی‌کند.';
$ec_lang['lpn_inpup_btn_new']='یک پروژهٔ تازه';
$ec_lang['lpn_inpup_btn_project']='این پروژه، {project}';
$ec_lang['lpn_inpup_btn_scenario']='{scenario}، اکنون باز';
$ec_lang['lpn_inpup_btn_newscn']='یک سناریوی تازه، فرزند {parent}';
$ec_lang['lpn_inpup_newscn_name']='نام، اگر سناریوی تازه را برگزینید';
$ec_lang['lpn_inpup_new_scn']='سناریوی {scenario}، فرزند {parent}، ساخته و باز شد.';
$ec_lang['lpn_inpup_btn_newscn_basic']='یک سناریوی تازه';
$ec_lang['lpn_inpup_new_scn_basic']='سناریوی {scenario} ساخته و باز شد.';
$ec_lang['lpn_inpup_new_none']='هیچ سناریویی ساخته نشد.';
$ec_lang['lpn_survey_where_title']='وارد کردن نقاط نقشه‌برداری‌شده';
$ec_lang['lpn_survey_where_lead']='هر نقطه یک گره می‌شود. جای گره‌ها را برگزینید.';
$ec_lang['lpn_survey_where_note']='در یک سناریو، گره‌ها در پایه غیرفعال و فقط در آنجا فعال‌اند. برگزیدن پایه آن‌ها را به پایه می‌افزاید، پس هر سناریو آن‌ها را به ارث می‌برد.';
$ec_lang['lpn_inpup_title']='به‌روزرسانی از فایل EPANET';
$ec_lang['lpn_gjup_lead']='جای وارد کردن این فایل GeoJSON را برگزینید: در یک پروژهٔ جدید، یا در همین پروژه.\n\nهنگام وارد کردن، المان‌ها با شناسه مطابقت داده می‌شوند. مقدارها در المان‌های مطابق تغییر می‌کنند، المان‌هایی که فقط در فایل واردشده‌اند افزوده می‌شوند، و المان‌هایی که فقط در این پروژه‌اند بدون تغییر می‌مانند.';
$ec_lang['lpn_gjup_title']='به‌روزرسانی از فایل GeoJSON';
$ec_lang['lpn_gjup_h_notes']='یادداشت‌های وارد کردن';
$ec_lang['lpn_inpup_heading']='{file} در {scenario} از {project} وارد شد';
$ec_lang['lpn_inpup_counts']='مقدارهای تغییرکرده ({n})، در المان‌ها ({m}). المان‌های افزوده‌شده ({a}). المان‌های نگه‌داشته‌شده که فایل ندارد ({k}).';
$ec_lang['lpn_inpup_undo']='واگرد همه را در یک گام برمی‌گرداند.';
$ec_lang['lpn_inpup_nothing']='هر مقدار در فایل که با المانی در اینجا مطابق است در {scenario} از پیش یکسان است.';
$ec_lang['lpn_inpup_status']='{file} در {scenario} از {project} وارد شد. مقدارهای تغییرکرده ({n}). المان‌های افزوده‌شده ({a}).';
$ec_lang['lpn_inpup_h_changed']='مقدارهای تغییرکرده';
$ec_lang['lpn_inpup_row']='{id}، {property}: {old} به {new}';
$ec_lang['lpn_inpup_more']='{n} مورد دیگر';
$ec_lang['lpn_inpup_blank']='خالی';
$ec_lang['lpn_inpup_h_added']='المان‌های افزوده‌شده';
$ec_lang['lpn_inpup_h_kept']='نگه‌داشته‌شده، در فایل نیست';
$ec_lang['lpn_inpup_h_na']='اعمال نشد';
$ec_lang['lpn_inpup_na_general']='فایل همچنین {items} را دارد. آن‌ها اعمال نشدند.';
$ec_lang['lpn_inpup_na_type']='فایل برای این المان‌ها نوع دیگری بیان می‌کند، پس هیچ‌یک از مقدارهایشان تغییر نکرد: {ids}';
$ec_lang['lpn_inpup_na_owned']='نوع لوله برخی مقدارهای این لوله‌ها را بیان می‌کند، پس آن مقدارها تغییر نکردند: {ids}';
$ec_lang['lpn_inpup_na_roughness']='زبری اعمال نشد، زیرا این پروژه از فرمول دارسی-ویسباخ استفاده می‌کند و در آن حالت زبری مقایسه نمی‌شود.';
$ec_lang['lpn_inpup_na_geo']='المان‌هایی که فقط در فایل‌اند ({n}) افزوده نشدند، زیرا فایل و این پروژه دستگاه مختصات متفاوتی دارند.';
$ec_lang['lpn_inpup_na_refs']='این المان‌های افزوده‌شده به الگو یا منحنی‌ای ارجاع می‌دهند که این پروژه ندارد، پس ارجاع کنار گذاشته شد: {ids}';
$ec_lang['lpn_inpup_na_msx']='فایل .msx که همراه این فایل برگزیده شده بود خوانده نشد. برای ضمیمه کردن آن به این پروژه، آن را به‌تنهایی برگزینید.';
$ec_lang['lpn_inpup_refused_heading']='هیچ چیز در {project} تغییر نکرد.';
$ec_lang['lpn_inpup_refused_lead']='واحدهای فایل با واحدهای این پروژه فرق دارد، و این صفحه عددهای یک فایل را تبدیل نمی‌کند. فایل را به‌عنوان پروژهٔ تازه وارد کنید، یا پروژه‌ای را باز کنید که همان واحدها را به کار می‌برد.';
$ec_lang['lpn_inpup_unit_row']='{family}: فایل {file} به کار می‌برد و این پروژه {project} به کار می‌برد.';
$ec_lang['lpn_inpup_method_row']='فرمول افت هد: فایل {file} به کار می‌برد و این پروژه {project} به کار می‌برد.';
$ec_lang['lpn_inpup_refused_lead_formula']='فرمول افت هد فایل با فرمول این پروژه فرق دارد، و این صفحه مقدارهای زبری را تبدیل نمی‌کند. فایل را به‌عنوان پروژهٔ تازه وارد کنید، یا پروژه‌ای را باز کنید که همان فرمول را به کار می‌برد.';
$ec_lang['lpn_inpup_refused_lead_both']='واحدها و فرمول افت هد فایل با آنچه در این پروژه است فرق دارد، و این صفحه عددهای یک فایل را تبدیل نمی‌کند. فایل را به‌عنوان پروژهٔ تازه وارد کنید، یا پروژه‌ای را باز کنید که همان واحدها و فرمول را به کار می‌برد.';
$ec_lang['lpn_inpup_failed']='به‌روزرسانی پیش از پایان متوقف شد، پس هیچ چیز در {project} تغییر نکرد. برای باز کردن فایل، آن را به‌عنوان پروژهٔ تازه وارد کنید. دلیل: {reason}';
$ec_lang['lpn_inpup_i_positions']='موقعیت‌های المان‌های موجود';
$ec_lang['lpn_inpup_i_connections']='اتصال‌ها';
$ec_lang['lpn_inpup_i_descriptions']='توضیح‌ها';
$ec_lang['lpn_inpup_i_patterns']='الگوها';
$ec_lang['lpn_inpup_i_curves']='منحنی‌ها';
$ec_lang['lpn_inpup_i_controls']='کنترل‌ها';
$ec_lang['lpn_inpup_i_rules']='قاعده‌ها';
$ec_lang['lpn_inpup_i_options']='گزینه‌ها';
$ec_lang['lpn_roughness_method_note']='⚠ لوله‌هایی با زبری بیرون از گسترهٔ عادی برای {method}: {n}. مقدارها بدون تغییرند و ممکن است برای روش اصطکاک دیگری وارد شده باشند.';
$ec_lang['lpn_field_cv_tip']='این لوله آب را فقط از گرهٔ آغاز به گرهٔ پایان عبور می‌دهد، همان‌طور که یک شیر یک‌طرفه می‌دهد. اگر جریان بخواهد معکوس شود، لوله بسته می‌شود تا دوباره بتواند رو به جلو جریان یابد. EPANET این وضعیت را CV می‌نامد.';
$ec_lang['lpn_theme_hc']='کنتراست بالا';
$ec_lang['lpn_theme_amber']='کهربایی';
$ec_lang['lpn_theme_green']='سبز';
$ec_lang['lpn_theme_platinum']='پلاتین';
$ec_lang['lpn_theme_rounded']='گرد';
$ec_lang['lpn_theme_desktop']='رومیزی';
$ec_lang['lpn_theme_newspaper']='روزنامه';
$ec_lang['lpn_theme_arcade']='آرکید';
$ec_lang['lpn_theme_space']='فضا';
$ec_lang['lpn_theme_prairie']='دشت';
$ec_lang['lpn_ovl_clear_same']='پاک کردن مقدارهای اختصاصی برابر با مقدار به ارث رسیده';
$ec_lang['lpn_ovl_clear_same_ask']='مقدارهای اختصاصی {name} را که با مقدار به ارث رسیده برابرند ({n} در کل) پاک کنم؟ هر مقدار همان‌طور که هست می‌ماند و دوباره به ارث برده می‌شود. واگرد این را برمی‌گرداند.';
$ec_lang['lpn_settings_held_item']='{setting}:‏ {restores}';
$ec_lang['lpn_ovm_restores']='پاک کردن {value} را بازمی‌گرداند، {source}.';
$ec_lang['lpn_settings_held_from']='مقدار در {parent}';
$ec_lang['lpn_settings_held_default']='پیش‌فرض';
$ec_lang['lpn_settings_held_none']='بدون متن';
$ec_lang['lpn_dem_scenario']='ترازهایی که اینجا نوشته می‌شوند مقدار اختصاصی در سناریوی {scenario} هستند.';
$ec_lang['lpn_dem_base']='ترازهایی که اینجا نوشته می‌شوند به پایه می‌روند، پس هر سناریویی که تراز را اختصاصی نکرده آن‌ها را به ارث می‌برد.';
$ec_lang['lpn_settings_grp_size']='اندازه';
$ec_lang['lpn_settings_grp_angle']='زاویه';
$ec_lang['lpn_settings_grp_zoom']='بزرگ‌نمایی';
$ec_lang['lpn_settings_grp_positions']='موقعیت‌ها';
$ec_lang['lpn_settings_grp_thematic']='موضوعی';
$ec_lang['lpn_time_run_unbalanced']='گام‌های زمانی نامتعادل ({n}).';
$ec_lang['lpn_time_run_warnings']='هشدارها ({n}).';
$ec_lang['lpn_time_run_see_report']='{report} را ببینید.';
$ec_lang['lpn_scncmp_progress']='حل سناریوی {done} از {total}…';
$ec_lang['lpn_scncmp_stopped']='پس از {done} سناریو از {total} متوقف شد. نتیجه‌های زیر همان‌هایی‌اند که از پیش تمام شده بودند.';
$ec_lang['lpn_scnres_title']='نتیجه‌ها بر حسب المان';
$ec_lang['lpn_scnres_col']='{quantity} ({unit})، {scenario}';
$ec_lang['lpn_scnres_none']='دست‌کم یک نتیجه را برای نمایش علامت بزنید.';
$ec_lang['lpn_scnres_empty']='این پروژه هیچ‌یک از این المان‌ها را ندارد.';
$ec_lang['lpn_scnres_time_note']='سناریویی که کل مدت اجرا دارد در گام زمانی روی صفحه، {time}، خوانده می‌شود، یا در آخرین گام زمانی‌اش اگر اجرایش زودتر تمام شود. هر عنوان زمان خوانده‌شده را نشان می‌دهد.';
$ec_lang['lpn_scnres_at_time']='‏({time})';
$ec_lang['lpn_scnres_steady']='(حالت پایدار)';
$ec_lang['lpn_scnres_not_converged']='(همگرا نشد)';
$ec_lang['lpn_scnres_not_converged_note']='ستونی که با {mark} نشانه‌گذاری شده آخرین نتیجه‌هایی را نشان می‌دهد که حل‌کننده پیش از توقف بدون همگرایی به آن‌ها رسید.';
$ec_lang['lpn_scnres_failed']='{scenario} حل نشد، پس ستون‌هایش خالی است. {why}';
$ec_lang['lpn_scnres_flow_tip']='علامت یک دبی علامت جهت درونی حل‌کننده است. بیرون از حل‌کننده فقط برای نشان دادن در اینجا به کار می‌آید که آیا دبی میان سناریوها جهتش را عوض کرده است یا نه.';
$ec_lang['lpn_scnres_stale']='محاسبهٔ خودکار خاموش است، پس نتیجه‌های روی نقشه و در پنل جدول‌ها از حل پیشین‌اند. ستون‌های {scenario} در اینجا از ورودی‌های کنونی حل شده‌اند و ممکن است با آن‌ها فرق داشته باشند.';
$ec_lang['lpn_report_copy_html']='کپی HTML';
$ec_lang['lpn_demand_cats']='مصرف: دسته‌ها';
$ec_lang['lpn_demand_total_tip']='مجموع مصرف‌های پایهٔ همهٔ دسته‌های مصرف در این گره. برای تغییر یک دسته، جعبهٔ مصرف: دسته‌ها را باز کنید.';
$ec_lang['lpn_when']='گام گزارش آزمایش‌شده';
$ec_lang['lpn_when_now']='گام گزارش روی صفحه';
$ec_lang['lpn_when_hour']='یک گام گزارش برگزیده';
$ec_lang['lpn_when_minp']='گام گزارش با کمترین فشار';
$ec_lang['lpn_when_all']='هر گام گزارش، بدترین حالت';
$ec_lang['lpn_when_step']='گام گزارش';
$ec_lang['lpn_when_run']='کل اجرا';
$ec_lang['lpn_dur_option']='یک آتش‌سوزی برای مدت بیان‌شده';
$ec_lang['lpn_dur_start']='آتش‌سوزی آغاز می‌شود در';
$ec_lang['lpn_dur_junction']='گرهٔ آتش‌سوزی';
$ec_lang['lpn_dur_junction_none']='هیچ‌کدام انتخاب نشده است. یک گره را روی نقشه انتخاب کنید.';
$ec_lang['lpn_dur_junction_many']='چند گره انتخاب شده است. یک گره را روی نقشه انتخاب کنید.';
$ec_lang['lpn_dur_length']='مدت آتش‌سوزی';
$ec_lang['lpn_dur_length_tip']='ساعت و دقیقه، مانند 2:00. جریان آتش‌نشانی همان جریان آتش‌نشانی موردنیاز است، که در همان یک گرهٔ انتخاب‌شده روی نقشه از زمان شروع به این مدت کشیده می‌شود. کل شبیه‌سازی دورهٔ گسترده روی یک نسخه از شبکه اجرا می‌شود و با همان اجرا بدون آتش‌سوزی مقایسه می‌شود. شروع و مدت باید مضرب صحیح گام زمانی الگو باشند. سامانه وقتی بازیافته به شمار می‌آید که در آخرین گام گزارش هیچ گرهی بیش از حدود 0.14 psi (1 kPa) و هیچ تانکی بیش از حدود 0.3 ft (0.1 m) با اجرای بدون آتش‌سوزی فرق نداشته باشد.';
$ec_lang['lpn_dur_no_junction']='یک گره را برای آتش‌سوزی انتخاب کنید.';
$ec_lang['lpn_dur_bad_time']='شروع و مدت باید مضرب صحیح گام زمانی الگو، {step}، باشند، و آتش‌سوزی باید در محدودهٔ اجرا آغاز شود.';
$ec_lang['lpn_dur_head']='جریان آتش‌نشانی {flow} در گرهٔ {id}، از {start} تا {end}.';
$ec_lang['lpn_dur_holds']='✓ گرهٔ {id} در حین آتش‌سوزی دست‌کم {pressure} را نگه می‌دارد، بالاتر از فشار باقی‌مانده {residual}، در {time}.';
$ec_lang['lpn_dur_shortfall']='⚠ فقط {delivered} از جریان آتش‌نشانی {flow} در گرهٔ {id}، در {time}، تحویل داده می‌شود، پس فشار باقی‌مانده آزمونی برای آن آتش‌سوزی نیست.';
$ec_lang['lpn_dur_fails']='⚠ گرهٔ {id} در حین آتش‌سوزی به {pressure} می‌افتد، زیر فشار باقی‌مانده {residual}، در {time}.';
$ec_lang['lpn_dur_lowest']='کمترین فشار در همه‌جا {pressure} است، در گرهٔ {id}، در {time}.';
$ec_lang['lpn_dur_no_empty']='✓ هیچ تانکی خالی نمی‌شود.';
$ec_lang['lpn_dur_empties']='⚠ تانک {id} در {time} خالی می‌شود. فشارهای آن گام به بعد خوانده نمی‌شوند.';
$ec_lang['lpn_dur_recovers']='✓ سامانه پس از آتش‌سوزی بازمی‌گردد: در {time}، آخرین گام گزارش، هیچ گرهی بیش از {pressure} و هیچ تانکی بیش از {level} با اجرای بدون آتش‌سوزی تفاوت ندارد.';
$ec_lang['lpn_dur_not_back_tank']='⚠ در {time}، آخرین گام گزارش، تانک {id} به سطح خود بدون آتش‌سوزی بازنگشته است. تفاوت {level} است، در برابر رواداری {tolerance}.';
$ec_lang['lpn_dur_not_back_junction']='⚠ در {time}، آخرین گام گزارش، گرهٔ {id} به فشار خود بدون آتش‌سوزی بازنگشته است. تفاوت {pressure} است، در برابر رواداری {tolerance}.';
$ec_lang['lpn_dur_recovery_to_end']='آتش‌سوزی تا پایان اجرا ادامه دارد، پس بازیافت پس از آن ارزیابی نمی‌شود.';
$ec_lang['lpn_dur_recovery_cut']='اجرا پیش از پایانش متوقف شد، پس بازیافت پس از آتش‌سوزی ارزیابی نمی‌شود.';
$ec_lang['lpn_dur_col_pressure']='فشار در گرهٔ آتش‌سوزی';
$ec_lang['lpn_dur_col_nofire']='فشار بدون آتش‌سوزی';
$ec_lang['lpn_dur_col_low']='کمترین سطح رسیده‌شده';
$ec_lang['lpn_col_level']='سطح';
$ec_lang['lpn_dur_col_margin']='بالاتر از کمترین عمق آب';
$ec_lang['lpn_dur_col_drop']='افت از آغاز';
$ec_lang['lpn_dur_col_end']='سطح در پایان';
$ec_lang['lpn_dur_col_end_nofire']='سطح در پایان بدون آتش‌سوزی';
$ec_lang['lpn_crit_col_hours']='ساعت‌های زیر کمینه';
$ec_lang['lpn_crit_col_stopped']='اجرا متوقف شد در';
$ec_lang['lpn_crit_col_empty']='تانک خالی می‌شود';
$ec_lang['lpn_ds_run_note']='در کل اجرا، در هر گام گزارش، داوری می‌شود.';
$ec_lang['lpn_ds_limit_at']='گام گزارش محدودکننده: {time}.';
$ec_lang['lpn_ds_empties_at']='⚠ در مقیاس مصرف {m}، تانکی در {time} خالی می‌شود.';
$ec_lang['lpn_ds_lowest_at_time']='در مقیاس مصرف {m}، کمترین فشار {pressure} است، در گرهٔ {id}، در {time}.';
$ec_lang['lpn_crit_run_note']='هر قطعی در کل شبیه‌سازی اجرا شد ({n} گام گزارش).';
$ec_lang['lpn_ff_working_steps']='در حال کار: گام گزارش {step} از {steps}، گره {done} از {total}.';
$ec_lang['lpn_ff_col_hour']='گام کمترین دبی';
$ec_lang['lpn_ds_col_hour']='گام کمترین فشار';
$ec_lang['lpn_ff_no_steps']='تانکی در {time} خالی می‌شود، پیش از آنکه نخستین گام گزارش آزموده شود، پس هیچ گامی آزموده نشد.';
$ec_lang['lpn_ff_tank_empties']='تانکی در {time} خالی می‌شود؛ گام‌های پس از آن آزموده نشدند.';
$ec_lang['lpn_crit_col_lowest_tip']='فقط پیش از خالی شدن تانک خوانده می‌شود. پس از آن گام، گره‌های بدون منبع فشارهای بی‌معنا گزارش می‌کنند؛ ستون تانک خالی می‌شود گام را می‌دهد.';
$ec_lang['lpn_crit_empty_note']='کمترین فشارها پیش از خالی شدن تانک خوانده می‌شوند. گره‌های زیر کمینه شامل گره‌هایی‌اند که از آن گام به بعد بدون منبع مانده‌اند.';
$ec_lang['lpn_ff_at_step']='آزموده‌شده در گام گزارش {time}.';
$ec_lang['lpn_ff_at_minp']='آزموده‌شده در {time}، گام گزارش با کمترین فشار میان گره‌های آزموده‌شده.';
$ec_lang['lpn_ff_at_all']='بدترین از {n} گام گزارش. هر ردیف گامی را نشان می‌دهد که برای آن گره کمترین دبی در دسترس را دارد.';
$ec_lang['lpn_ff_col_more']='چند مورد دیگر';
$ec_lang['lpn_crit_col_unserved_peak']='بزرگ‌ترین مصرف تأمین‌نشده';
$ec_lang['lpn_file_import_dxfnet']='فایل DXF…';
$ec_lang['lpn_file_import_dxfnet_tip']='یک پروژهٔ تازه از یک فایل DXF که این صفحه برون‌بری کرده می‌سازد. بلوک‌ها و چندخط‌ها در لایه‌هایی که با C-WATR-MODL- آغاز می‌شوند با ویژگی‌هایشان خوانده می‌شوند. هر چیز دیگر در ترسیم فهرست می‌شود و خوانده نمی‌شود.';
$ec_lang['lpn_dxfnet_note_layer_foreign']='این لایه‌ها با {prefix} آغاز نمی‌شوند، پس هیچ چیز روی آن‌ها خوانده نشد.';
$ec_lang['lpn_dxfnet_note_layer_unknown']='نام این لایه‌ها با {prefix} آغاز می‌شود اما پس از آن کد المانی که این صفحه می‌نویسد (NODE، LINK، RESV، TANK، PUMP، VALV یا CUST) و سپس یک گزینهٔ جایگزین نیامده است، پس هیچ چیز روی آن‌ها خوانده نشد.';
$ec_lang['lpn_dxfnet_note_alternative']='این لایه‌ها به گزینهٔ جایگزینی غیر از {alt}، همان که خوانده شد، تعلق دارند، پس هیچ چیز روی آن‌ها خوانده نشد.';
$ec_lang['lpn_dxfnet_note_alt_read']='ترسیم گزینهٔ جایگزین BASE ندارد. گزینهٔ جایگزین {alt} خوانده شد.';
$ec_lang['lpn_dxfnet_note_curve_differs']='این پمپ‌ها شناسهٔ منحنی‌ای را بیان می‌کنند که پمپ دیگری با نقطه‌های متفاوت به کار می‌برد. منحنی نخست نگه داشته شد.';
$ec_lang['lpn_dxfnet_note_shapes']='این لایه‌ها شکل دارند، که این وارد کردن نمی‌خواند. برای آن‌ها وارد کردن، شکل‌ها، فایل DXF را به کار ببرید.';
$ec_lang['lpn_dxfnet_note_entity_unread']='این موجودیت‌ها از نوعی نیستند که این وارد کردن روی لایه‌شان می‌خواند، و وارد نشدند.';
$ec_lang['lpn_dxfnet_note_paper_space']='موجودیت‌های فضای کاغذ خوانده نشدند: {n}.';
$ec_lang['lpn_dxfnet_note_tag_unknown']='این تگ‌های ویژگی از آن‌هایی نیستند که این صفحه برای بلوکشان می‌نویسد، و مقدارهایشان وارد نشد.';
$ec_lang['lpn_dxfnet_note_block_unknown']='این بلوک‌ها بلوکی نیستند که این صفحه برای لایه‌شان می‌نویسد، و وارد نشدند.';
$ec_lang['lpn_dxfnet_note_bad_id']='این عنصرها شناسه‌ای دارند که خالی است، از 31 نویسه بلندتر است، یا فاصله، نقطه‌ویرگول یا گیومه دارد، و وارد نشدند.';
$ec_lang['lpn_dxfnet_note_dup_id']='این شناسه‌ها را بیش از یک عنصر از همان نوع بیان می‌کنند. فقط نخستین وارد شد.';
$ec_lang['lpn_dxfnet_note_no_position']='این بلوک‌ها موقعیت قابل‌استفاده ندارند و وارد نشدند.';
$ec_lang['lpn_dxfnet_note_link_no_block']='این چندخط‌ها در میانهٔ خود بلوکی ندارند که شناسه و ویژگی‌های اتصال را بیان کند، و وارد نشدند.';
$ec_lang['lpn_dxfnet_note_block_no_line']='این بلوک‌های اتصال چندخطی ندارند که از میانهٔ آن‌ها بگذرد، و وارد نشدند.';
$ec_lang['lpn_dxfnet_note_line_no_block']='این خط‌های انشعاب جایی پایان می‌یابند که بلوک مشترک وجود ندارد، و وارد نشدند.';
$ec_lang['lpn_dxfnet_note_end_ambiguous']='این اتصال‌ها سری دارند که دو گره در همان نقطه قرار دارند، پس نمی‌توان تعیین کرد اتصال به کدام گره ختم می‌شود، و وارد نشدند.';
$ec_lang['lpn_dxfnet_note_end_no_node']='این اتصال‌ها سری دارند که گرهی در آن نیست، و وارد نشدند.';
$ec_lang['lpn_dxfnet_note_end_loop']='این اتصال‌ها از یک گره آغاز و به همان گره ختم می‌شوند، و وارد نشدند.';
$ec_lang['lpn_dxfnet_note_pump_no_curve']='این پمپ‌ها منحنی هد بیان نمی‌کنند، پس محاسبه تا وقتی به هر کدام منحنی داده نشود نتیجه‌های اصلی را نمی‌دهد.';
$ec_lang['lpn_dxfnet_note_crs_unknown']='فایل راهنما دستگاه مختصاتی را بیان می‌کند که این صفحه نمی‌شناسد، پس ترسیم به‌صورت یک شبکهٔ شطرنجی بدون جا روی نقشه باز شد.';
$ec_lang['lpn_dxfnet_note_method']='فرمول افت هد در فایل نیست، پس هیزن-ویلیامز فرض شد. مقدارهای زبری به‌صورت C هیزن-ویلیامز خوانده شدند.';
$ec_lang['lpn_dxfnet_note_geo_export']='این ترسیم از یک پروژهٔ عرض و طول جغرافیایی برون‌بری شد. در {crs}، به متر، در همان جای نقشه باز می‌شود.';
$ec_lang['lpn_dxfnet_note_sections_read']='بخش‌های EPANET جاسازی‌شده در ترسیم خوانده شدند: {sections}.';
$ec_lang['lpn_dxfnet_note_sections_unread']='بخش‌های EPANET جاسازی‌شده در ترسیم را نتوان به‌صورت فایل EPANET خواند، پس هیچ‌کدام وارد نشد.';
$ec_lang['lpn_dxfnet_count_nodes']='{n} گره، مخزن و تانک.';
$ec_lang['lpn_dxfnet_count_links']='{n} لوله، پمپ و شیر.';
$ec_lang['lpn_dxfnet_count_customers']='{n} مشترک.';
$ec_lang['lpn_dxfnet_held_custom']='ویژگی‌های سفارشی';
$ec_lang['lpn_dxfnet_held_text']='متن‌های نقشه و موقعیت‌های برچسب که با دست گذاشته شده‌اند';
$ec_lang['lpn_dxfnet_note_unit_unknown']='ترسیم این واحدها را بیان می‌کند، که این صفحه نمی‌شناسد. واحدهای در حال استفاده برای آن‌ها نگه داشته شد.';
$ec_lang['lpn_dxfnet_note_coord_unit']='ترسیم مختصاتش را در {coord} و طول‌هایش را در {length} بیان می‌کند. مختصات به‌صورت {length} خوانده شد.';
$ec_lang['lpn_dxfnet_note_customer_loose']='خط‌های انشعاب این مشترک‌ها روی لوله یا در گرهی آغاز نمی‌شوند. مشترک‌ها بدون اتصال گذاشته شدند.';
$ec_lang['lpn_dxfnet_note_not_held']='فایل DXF این‌ها را نگه نمی‌دارد، پس هیچ‌کدام وارد نشد:';
$ec_lang['lpn_dxfnet_none']='هیچ چیز از {file} وارد نشد. بلوکی روی لایه‌هایی که با {prefix} آغاز شوند و این صفحه بتواند بخواند ندارد.';
$ec_lang['lpn_dxfnet_report_lead']='آنچه خوانده نشد، و هر تغییری که هنگام وارد کردن اعمال شد، در زیر با لایه، بلوک یا شناسهٔ مربوط فهرست شده است:';
$ec_lang['lpn_shapes_every_scenario']='شکل‌ها در هر سناریو ظاهر می‌شوند.';
$ec_lang['lpn_shapes_this_scenario']='شکل‌ها فقط در {scenario} ظاهر می‌شوند.';
$ec_lang['lpn_library_import_every_scenario']='هر سناریو می‌تواند از آن‌ها استفاده کند.';
$ec_lang['lpn_menu_back']='بازگشت';
$ec_lang['lpn_diag_valve_conflict']='این شیرهای کنترلی به شکلی به هم وصل شده‌اند که EPANET اجازه نمی‌دهد، مانند دو شیر کاهندهٔ فشار پشت سر هم. یک لولهٔ کوتاه میان آن‌ها بگذارید:';
$ec_lang['lpn_diag_gpv_curve_order']='منحنی‌های افت هد این شیرهای عمومی خوانده نمی‌شوند: هر دبی باید از دبی پیش از خود بزرگ‌تر باشد، و منحنی با یک نقطه به دبی بالاتر از صفر نیاز دارد:';
$ec_lang['lpn_gpv_one_point_note']='⚠ منحنی افت هد این شیرهای عمومی فقط یک نقطه دارد، پس افت هد آن‌ها متناسب با دبی و از آن نقطه گذرنده فرض شد: {ids}';
$ec_lang['lpn_gis_title']='لایه‌های پس‌زمینه از یک سرور GIS';
$ec_lang['lpn_gis_unlocatable']='لایه‌های پس‌زمینه به پروژه‌ای نیاز دارند که روی زمین قرار داده شده باشد.';
$ec_lang['lpn_gis_kind']='نوع سرور';
$ec_lang['lpn_gis_kind_xyz']='نشانی کاشی';
$ec_lang['lpn_gis_kind_wms']='WMS';
$ec_lang['lpn_gis_kind_arcgis']='ArcGIS REST (MapServer، سرور نقشه)';
$ec_lang['lpn_gis_url']='نشانی سرور';
$ec_lang['lpn_gis_wms_layers']='نام لایه‌های WMS (جداشده با ویرگول)';
$ec_lang['lpn_gis_add']='افزودن لایه';
$ec_lang['lpn_gis_menu']='افزودن لایه…';
$ec_lang['lpn_gis_draw']='نمایش';
$ec_lang['lpn_gis_opacity']='کدری';
$ec_lang['lpn_gis_note']='افزودن یک لایه ناحیهٔ روی صفحه و نشانی IP شما را به سروری که نام می‌برید می‌فرستد. باز کردن پروژه‌ای که لایه‌ای دارد دوباره آن‌ها را می‌فرستد.';
$ec_lang['lpn_gis_err_address']='نشانی سرور باید با https:// آغاز شود.';
$ec_lang['lpn_gis_err_template']='نشانی کاشی باید {z}، {x} و {y} را داشته باشد.';
$ec_lang['lpn_gis_err_layers']='دست‌کم یک نام لایهٔ WMS وارد کنید.';
$ec_lang['lpn_gis_err_mapserver']='نشانی ArcGIS باید با /MapServer پایان یابد.';
$ec_lang['lpn_gis_unreachable']='در دسترس نیست';
$ec_lang['lpn_gis_failed']='{host} تصویر نقشه‌ای برنگرداند. لایهٔ آن ترسیم نمی‌شود.';
$ec_lang['lpn_screenshot_no_gis']='یک لایهٔ پس‌زمینه از یک سرور GIS را نتوان گنجاند.';
$ec_lang['lpn_export_holds_scenario']='فقط سناریوی {scenario} را دارد.';
$ec_lang['lpn_export_holds_base']='فقط سناریوی پایه را دارد.';
$ec_lang['lpn_geojson_results_other']='هیچ نتیجه‌ای گنجانده نشده است، زیرا نتیجه‌های روی صفحه به سناریوی {scenario} تعلق دارند.';
$ec_lang['lpn_survey_added_scenario']='گره‌ها به {scenario} افزوده شدند. در پایه غیرفعال‌اند.';
$ec_lang['lpn_pane_pasted_scenario']='این مقدارها مقدار اختصاصی در سناریوی {scenario} هستند.';
$ec_lang['lpn_pane_pasted_overrides']='مقدارهای اختصاصی تازه ({n}).';
$ec_lang['lpn_run_of_scenario']='نتیجه‌های سناریوی {scenario}.';
$ec_lang['lpn_calib_scenario']='در مقایسه با نتیجه‌های سناریوی {scenario}.';
$ec_lang['lpn_export_leaves_alternatives']='گزینه‌های جایگزینی که در این پروژه ذخیره شده‌اند در فایل نیستند.';
$ec_lang['lpn_export_confirm_title']='برون‌بری {format}';
$ec_lang['lpn_noscn_lead']='این پروژه {n} سناریو دارد، اما {format} سناریو یا گزینهٔ جایگزین ندارد.';
$ec_lang['lpn_noscn_fmt_inp']='یک فایل EPANET';
$ec_lang['lpn_noscn_fmt_geojson']='یک فایل GeoJSON';
$ec_lang['lpn_noscn_fmt_dxf']='یک فایل DXF';
$ec_lang['lpn_export_goes_scenario']='برون‌بری سناریوی «{scenario}» با نام فایل یکتا.';
$ec_lang['lpn_export_goes_base']='برون‌بری سناریوی پایه.';
$ec_lang['lpn_export_receipt_heading']='{file} از {scenario} در {project} برون‌بری شد.';
$ec_lang['lpn_export_receipt_note']='این یک برون‌بری است، نه ذخیره: این پروژه به فایل متصل نیست.';
$ec_lang['lpn_dxf_exported_geo_tail']='مختصات آن {crs} است، به متر، نه عرض و طول جغرافیایی.';
$ec_lang['lpn_field_auto_length']='طول خودکار';
$ec_lang['lpn_edit_pipetypes']='ویرایش انواع…';
$ec_lang['lpn_edit_fittings']='ویرایش اتصالات…';
$ec_lang['lpn_edit_curves']='ویرایش منحنی‌ها…';
$ec_lang['lpn_field_tank_level_short']='عمق اولیه';
$ec_lang['lpn_field_tank_minlevel_short']='کمترین عمق';
$ec_lang['lpn_field_tank_maxlevel_short']='بیشترین عمق';
$ec_lang['lpn_field_active_short']='فعال';
$ec_lang['lpn_field_cv_short']='شیر یک‌طرفه';
$ec_lang['lpn_field_km_short_tip']='ضریب افت موضعی (جزئی)، k: هدی که در اتصالات و خم‌های طول لوله از دست می‌رود، به‌صورت مضربی از هد سرعت.';
$ec_lang['lpn_field_km_fittings_tip']='ضریب افت موضعی (جزئی)، k: مجموع ضریب‌های فهرست اتصالات برگزیده در بالا. برای تایپ یک مقدار، هیچ فهرست اتصالاتی برگزیده نشده را برگزینید.';
$ec_lang['lpn_field_valve_km_short_tip']='ضریب افت موضعی (جزئی)، k: افت در بدنهٔ شیر وقتی شیر کاملاً باز است، به‌صورت مضربی از هد سرعت، افزون بر هر افتی از تنظیم شیر. برای نادیده گرفتن آن 0 به کار ببرید.';
$ec_lang['lpn_reaction_bulk_pipe_tip']='ضریب واکنش حجمی: آهنگ واکنش در توده آب این لوله (راهنمای EPANET را ببینید). عدد منفی ماده شیمیایی را کاهش می‌دهد و عدد مثبت آن را افزایش می‌دهد. خالی یعنی از ضریبی استفاده شود که برای کل شبکه در تنظیمات، محاسبه، کیفیت آب تعیین شده است.';
$ec_lang['lpn_reaction_wall_pipe_tip']='ضریب واکنش دیواره: آهنگ واکنش در دیوارهٔ این لوله (راهنمای EPANET را ببینید). عدد منفی ماده شیمیایی را کاهش می‌دهد. خالی یعنی از ضریبی استفاده شود که برای کل شبکه در تنظیمات، محاسبه، کیفیت آب تعیین شده است.';
$ec_lang['lpn_reaction_tank_short_tip']='ضریب واکنش: آهنگ واکنش در آبی که در این تانک نگه داشته شده است، بر حسب 1/day. عدد منفی ماده شیمیایی را کاهش می‌دهد و عدد مثبت آن را افزایش می‌دهد. خالی یعنی از ضریب واکنش حجمی استفاده شود که برای کل شبکه در تنظیمات، محاسبه، کیفیت آب تعیین شده است.';
$ec_lang['lpn_field_tank_level_short_tip']='عمق اولیه: عمق آب در تانک در آغاز اجرا، از کف تانک به بالا اندازه‌گیری‌شده.';
$ec_lang['lpn_field_tank_minlevel_short_tip']='کمترین عمق: کمترین عمق مجاز آب در تانک، از کف تانک به بالا اندازه‌گیری‌شده.';
$ec_lang['lpn_field_tank_maxlevel_short_tip']='بیشترین عمق: بیشترین عمق مجاز آب در تانک، از کف تانک به بالا اندازه‌گیری‌شده.';
$ec_lang['lpn_field_auto_length_tip']='طول خودکار: وقتی علامت‌دار باشد، طول در امتداد شیب اندازه‌گیری می‌شود: در امتداد خط ترسیم‌شده، با احتساب بالا رفتن یا پایین آمدن میان تراز دو سر، و با جابه‌جا شدن یک گره یا تغییر تراز یک سر، همراه ترسیم تغییر می‌کند. علامت را بردارید تا طول دلخواه خود را تایپ کنید.';
$ec_lang['u_millifeet']='میلی‌فوت';
$ec_lang['lpn_pane_paste_text_no_words']='ردیف {row}: یک متن تازه به نوشته‌اش نیاز دارد.';
$ec_lang['lpn_field_tank_minvol']='کمترین حجم';
$ec_lang['lpn_field_tank_minvol_tip']='حجم آب در تانک در کمترین عمق، بر حسب واحد حجم، برای تانکی با کف شیب‌دار یا خمیده؛ 0 از قطر تانک و کمترین عمق استفاده می‌کند، و منحنی حجم آن را نادیده می‌گیرد.';
$ec_lang['lpn_field_tank_overflow']='امکان سرریز';
$ec_lang['lpn_field_tank_overflow_tip']='«بله» را انتخاب کنید تا تانک پر آنچه را نمی‌تواند نگه دارد سرریز کند و لولهٔ ورودی به آن باز بماند. «خیر» را انتخاب کنید تا لولهٔ ورودی به تانک پر بسته شود. فقط شبیه‌سازی دورهٔ گسترده از این تنظیم استفاده می‌کند.';
$ec_lang['lpn_popup_boxtitle_of']='ویژگی‌ها: {asset}';
$ec_lang['lpn_ovm_push_ask']='این مقدار اختصاصی به {target} منتقل شود؟';
$ec_lang['lpn_ovm_push_others']=' {n} سناریویی که آن را به ارث می‌برند تغییر خواهند کرد.';
$ec_lang['lpn_ovm_push_ask_cur']='این مقدار اختصاصی بالاتر منتقل شود؟ مقدار کنونی در {target}: {old}.';
$ec_lang['lpn_ovm_push_tip']='انتقال این مقدار اختصاصی به بالا';
$ec_lang['lpn_export_table_scn_keeps']='با انتخاب «همه»، فایل برای هر سناریو یک برگه دارد. سناریوهای والد، گزینه‌های جایگزین و به ارث بردن در فایل نیستند.';
$ec_lang['lpn_contour_follows']='از تنظیمات «{link}» پروژه استفاده می‌کند.';
$ec_lang['lpn_contour_none_note']='چیزی برای رسم نیست: «رنگ گره‌ها بر پایهٔ» روی «بدون رنگ» است.';
$ec_lang['lpn_file_export_item_wtg']='فایل ‎.wtg…';
$ec_lang['lpn_file_export_wtg_tip']='این شبکه را به‌صورت یک پروژهٔ ‎.wtg دانلود کنید: یک فایل ‎.wtg و پایگاه دادهٔ ‎.wtg.sqlite آن، با هم در یک فایل ‎.zip.';
$ec_lang['lpn_wtg_export_lost_lead']='این خروجی هنوز موارد زیر را نمی‌نویسد:';
$ec_lang['lpn_wtg_export_lost_quality']='کیفیت آب: تحلیل، واکنش‌ها، منابع و اختلاط تانک.';
$ec_lang['lpn_wtg_export_lost_energy_price']='الگوی قیمت انرژی که پروژه آن را تعریف نکرده است.';
$ec_lang['lpn_wtg_export_lost_rules']='کنترل‌های قاعده‌محور که نوشته نمی‌شوند (قاعده‌های {ids}).';
$ec_lang['lpn_wtg_export_lost_controls_pressure']='کنترل‌ها بر پایهٔ فشار یک اتصال گره‌ای یا شرطی دیگر (اتصال‌های {ids}). هر یک به‌صورت زمان‌های ثابت ساعت نوشته می‌شود که در آن‌ها اجرای EPANET اتصال را باز یا بسته کرد.';
$ec_lang['lpn_wtg_export_lost_tank_mixing']='مدل اختلاط تانک (تانک‌های {ids}). تانک‌ها کاملاً مخلوط نوشته می‌شوند.';
$ec_lang['lpn_wtg_export_lost_positions']='موقعیت‌های واقعی روی نقشه. المان‌ها با یک مقیاس و بر حسب فوت جاگذاری می‌شوند، پس ترسیم شکلش را حفظ می‌کند اما مکانش را نه.';
$ec_lang['lpn_wtg_export_lost_demand_multiplier']='ضریب مصرف {value}، به‌عنوان یک تنظیم. هر مصرف از پیش ضرب‌شده در آن نوشته می‌شود.';
$ec_lang['lpn_wtg_export_lost_demand_model']='مدل مصرف {value} (تحلیل مبتنی بر فشار). نوشته نمی‌شود، پس اجرا از مصرف‌ها همان‌طور که بیان شده‌اند استفاده می‌کند.';
$ec_lang['lpn_wtg_export_lost_texts']='متن روی نقشه.';
$ec_lang['lpn_wtg_export_lost_backdrop']='تصویر پس‌زمینه.';
$ec_lang['lpn_wtg_export_t_layout']='الگوی خروجی با ساختار فایل‌هایی که این خروجی می‌نویسد مطابقت ندارد.';
$ec_lang['lpn_wtg_export_t_gpv_curve']='شیر {id} در این پروژه منحنی افت هد ندارد.';
$ec_lang['lpn_wtg_export_t_vol_range']='منحنی حجم تانک {id} بازهٔ عمق آب تانک را پوشش نمی‌دهد.';
$ec_lang['lpn_wtg_export_t_head_pattern']='منبع {id} الگوی هدی را بیان می‌کند که این پروژه آن را تعریف نکرده است.';
$ec_lang['lpn_wtg_export_t_vol_missing']='تانک {id} منحنی حجمی را بیان می‌کند که این پروژه آن را تعریف نکرده است.';
$ec_lang['lpn_wtg_export_t_asset_kind']='المان {id} از نوعی است که این خروجی آن را نمی‌نویسد.';
$ec_lang['lpn_wtg_export_t_offline']='این خروجی بار اول برای بارگیری الگو، موتور پایگاه داده و موتور EPANET به اتصال با این سایت نیاز دارد. اتصال را بررسی کنید و دوباره تلاش کنید.';
$ec_lang['lpn_wtg_export_t_integrity']='فایل‌ها پس از نوشته شدن در بررسی درستی ناموفق بودند، پس برای دانلود ارائه نشدند.';
$ec_lang['lpn_wtg_export_no_empty']='این پروژه گره‌ای ندارد، پس چیزی برای خروجی گرفتن نیست.';
$ec_lang['lpn_wtg_export_no_units']='این شبکه نوشته نمی‌شود: واحد دبی آن {unit} است و فقط gpm نوشته می‌شود.';
$ec_lang['lpn_wtg_export_no_headloss']='این شبکه نوشته نمی‌شود: فقط فرمول افت هد هیزن-ویلیامز نوشته می‌شود و این پروژه از {method} استفاده می‌کند.';
$ec_lang['lpn_wtg_export_no_pump_curve']='این شبکه نوشته نمی‌شود: پمپ‌های {ids} منحنی هد سه‌نقطه‌ای یا تک‌نقطه‌ای ندارند. پمپ توانی، یا منحنی هد با هر تعداد نقطهٔ دیگر، نوشته نمی‌شود.';
$ec_lang['lpn_wtg_export_refused']='این پروژه را نمی‌توان به‌صورت پروژهٔ ‎.wtg نوشت: {detail}';
$ec_lang['lpn_wtg_export_working']='در حال نوشتن پروژهٔ ‎.wtg…';
$ec_lang['lpn_wtg_export_failed']='پروژهٔ ‎.wtg نوشته نشد: {detail}';
$ec_lang['lpn_wtg_export_exported']='{zip} خروجی گرفته شد، شامل {wtg} و {sqlite}.';
$ec_lang['lpn_wtg_export_extract']='فایل ‎.zip را در یک پوشه باز کنید، سپس فایل ‎.wtg را باز کنید.';
$ec_lang['lpn_wtg_export_left_out']='نوشته نشد: {items}';
$ec_lang['lpn_inp_drop_dup_pattern']='این شناسه‌های الگو در این فایل در بیش از یک جا تعریف شده‌اند. EPANET ضریب‌های بعدی را به اولی می‌افزاید، پس هر یک یک الگو است، و این صفحه آن را همین‌طور می‌خواند. هر مورد خطوطی را می‌دهد که ضریب‌های آن از آن‌ها آغاز می‌شود.';
$ec_lang['lpn_inp_drop_dup_curve']='این شناسه‌های منحنی در این فایل در بیش از یک جا تعریف شده‌اند. EPANET نقطه‌های بعدی را به اولی می‌افزاید، پس هر یک یک منحنی است، و این صفحه آن را همین‌طور می‌خواند. هر مورد خطوطی را می‌دهد که نقطه‌های آن از آن‌ها آغاز می‌شود.';
$ec_lang['lpn_inp_dup_pattern_entry']='الگوی {id} (خطوط {lines})';
$ec_lang['lpn_inp_dup_curve_entry']='منحنی {id} (خطوط {lines})';
$ec_lang['lpn_inp_dup_and']=' و ';
$ec_lang['lpn_inp_dup_comma']='، ';
$ec_lang['lpn_inp_drop_control_comments']='این توضیح‌ها در انتهای خطوط کنترل وارد نشدند، چون آن کنترل‌ها وارد نشدند. هر کنترلی که قابل وارد کردن بود وارد شد.';
$ec_lang['lpn_inp_drop_quality_options']='این فایل گزینه‌های کیفیت آب EPANET را بیان می‌کند: گزینهٔ کیفیت آب که نوع تحلیل کیفیت آب را بیان می‌کند، و دو تنظیم همراه یک مادهٔ شیمیایی، ضریب نفوذ و رواداری کیفیت. هر سه نگه داشته و به کار برده می‌شوند. سن آب، ردیابی منبع و تحلیل مادهٔ شیمیایی هر کدام اینجا محاسبه می‌شوند، و دو تنظیم شیمیایی هنگام محاسبهٔ تحلیل مادهٔ شیمیایی به کار می‌روند. اگر یک فایل EPANET ذخیره کنید، همهٔ آن‌ها بازنویسی می‌شوند.';
$ec_lang['lpn_inpalt_lead']='این فایل مقادیر را در دسته‌های زیر تغییر می‌دهد. برای هر دسته، گزینهٔ جایگزینی را انتخاب کنید که مقادیر آن را دریافت می‌کند.';
$ec_lang['lpn_inpalt_base_note']='هر سناریو گزینهٔ جایگزین پایه را به ارث می‌برد، پس انتخاب آن مقادیر هر سناریو را تغییر می‌دهد.';
$ec_lang['lpn_inpalt_heading']='گزینهٔ جایگزین برای {category}';
$ec_lang['lpn_inpalt_own']='گزینهٔ جایگزین اختصاصی {scenario}';
$ec_lang['lpn_inpalt_shared']='{alternative}، که {scenarios} نیز از آن استفاده می‌کنند';
$ec_lang['lpn_inpalt_more']='و دیگران ({n})';
$ec_lang['lpn_inpalt_new']='یک گزینهٔ جایگزین تازه، فرزند {parent}';
$ec_lang['lpn_inpalt_name']='نام گزینهٔ جایگزین تازه';
$ec_lang['lpn_inpalt_base']='گزینهٔ جایگزین پایه';
$ec_lang['lpn_inpalt_receipt']='گزینه‌های جایگزینی که مقادیر را دریافت کردند: {list}';
$ec_lang['lpn_inpalt_cancelled']='چیزی تغییر نکرد.';
$ec_lang['lpn_settings_row_contour_show']='نمایش نمودار کانتور';
$ec_lang['lpn_settings_viscosity']='ویسکوزیته';
$ec_lang['lpn_settings_viscosity_tip']='EPANET مقداری بالاتر از 0.001 را نسبتی به ویسکوزیتهٔ آب در 20 درجهٔ سلسیوس می‌خواند، و مقدار 0.001 یا کمتر را خود ویسکوزیتهٔ سینماتیک، بر حسب ft²/s برای واحدهای دبی آمریکایی و m²/s برای واحدهای دبی SI. فقط در روش دارسی-وایسباخ پاسخ را تغییر می‌دهد.';
$ec_lang['lpn_settings_color_node_field_tip']='رنگ گره‌ها را از این ویژگی تعیین می‌کند. نمودار کانتور از همین ویژگی استفاده می‌کند.';
$ec_lang['lpn_settings_color_ramp_node_tip']='رنگ گره‌ها، نمودار کانتور و کلید رنگ آن را تعیین می‌کند.';
$ec_lang['lpn_time_epanet_fallback']='حل‌کنندهٔ EPANET بارگذاری نشد، پس حل‌کنندهٔ داخلی این شبکه را اجرا کرد.';
$ec_lang['lpn_time_epanet_fallback_why']='حل‌کنندهٔ داخلی این شبکه را اجرا کرد، چون حل‌کنندهٔ EPANET قابل استفاده نبود. {reason}';
$ec_lang['lpn_settings_solver']='حل‌کننده';
$ec_lang['lpn_quality_diffusivity']='ضریب نفوذ';
$ec_lang['lpn_quality_diffusivity_tip']='EPANET مقداری بالاتر از 0.0001 را نسبتی به ضریب نفوذ کلر در آب می‌خواند، و مقدار 0.0001 یا کمتر را خود ضریب نفوذ، بر حسب ft²/s برای واحدهای دبی آمریکایی و m²/s برای واحدهای دبی SI. خالی بودن از پیش‌فرض EPANET یعنی 1.0 استفاده می‌کند.';
$ec_lang['lpn_library_import_comments']='ردیف‌های توضیح کپی‌شده همراه موردهای واردشده: {n}';
$ec_lang['lpn_library_import_comments_left']='ردیف‌های توضیحی که کنار گذاشته شدند، چون مورد زیر هر یک نادیده گرفته شد یا چیزی پس از آن‌ها نیست: {n}';
$ec_lang['lpn_inp_export_flat_label_semicolon']='متن‌ها ({n}) در این پروژه نقطه‌ویرگول دارند، و EPANET یک متن را در نخستین نقطه‌ویرگول می‌برد. هر یک در فایل به‌طور کامل نوشته می‌شود، و EPANET فقط بخش پیش از نقطه‌ویرگول را خواهد خواند.';
$ec_lang['lpn_library_comment_add']='افزودن یک توضیح';
$ec_lang['lpn_library_comment']='توضیح';
$ec_lang['lpn_library_move_top']='انتقال به بالا';
$ec_lang['lpn_library_move_bottom']='انتقال به پایین';
$ec_lang['lpn_library_move_group']='انتقال مورد انتخاب‌شده';
$ec_lang['lpn_library_move_tip']='مورد انتخاب‌شده را جابه‌جا می‌کند. برای انتخاب یک مورد روی آن کلیک کنید. ترتیب با پروژه ذخیره می‌شود.';
$ec_lang['lpn_library_move_tip_controls']='وقتی دو کنترل هم‌زمان یک اتصال را تغییر می‌دهند، کنترلی که به انتهای فهرست نزدیک‌تر است اعمال می‌شود.';
$ec_lang['lpn_library_move_tip_rules']='وقتی دو قاعده کارهای متضاد روی یک اتصال می‌خواهند، قاعده‌ای که عدد PRIORITY بزرگ‌تری دارد اعمال می‌شود، و در PRIORITY برابر، قاعده‌ای که به ابتدای فهرست نزدیک‌تر است اعمال می‌شود.';
$ec_lang['lpn_library_move_tip_none']='ترتیب، اجرا را تغییر نمی‌دهد.';
$ec_lang['lpn_guide_lib_order_none']='ترتیب فهرست‌های الگوها، منحنی‌ها، نوع‌های لوله و اتصالات هرگز اجرا را تغییر نمی‌دهد.';
$ec_lang['lpn_engine_native_used']='با حل‌کنندهٔ داخلی حل شد.';
$ec_lang['lpn_engine_epanet_used']='با حل‌کنندهٔ EPANET حل شد.';
$ec_lang['lpn_diag_rules_refused']='EPANET این قاعده‌ها را نمی‌پذیرد. یک بند در هر یک برای المانی که به آن اشاره می‌کند معتبر نیست، یا مقداری می‌دهد که خوانده نمی‌شود. آن‌ها را اصلاح یا حذف کنید:';
$ec_lang['lpn_diag_control_refused']='EPANET کنترل‌های این اتصال‌ها را نمی‌پذیرد، چون کنترل نمی‌تواند روی شیر یک‌طرفه اثر کند، یک تنظیم عددی نمی‌تواند شیر همه‌منظوره را کنترل کند، و تنظیم لوله یا پمپ نمی‌تواند منفی باشد. کنترل‌های این موارد را اصلاح یا حذف کنید:';
$ec_lang['lpn_diag_rule_step_refused']='قاعده‌ها به گام زمانی هیدرولیکی دست‌کم 10 ثانیه نیاز دارند. EPANET قاعده‌ها را در یک‌دهم گام زمانی هیدرولیکی، به ثانیهٔ کامل، ارزیابی می‌کند و نتیجهٔ 0 قابل اجرا نیست. گام زمانی هیدرولیکی را افزایش دهید یا قاعده‌ها را حذف کنید.';
$ec_lang['lpn_diag_speed_pattern_refused']='این پمپ‌ها از الگوی سرعتی استفاده می‌کنند که وجود ندارد یا مقدار منفی دارد. الگوی سرعت باید وجود داشته باشد و مقادیر 0 یا بیشتر داشته باشد:';
$ec_lang['lpn_diag_tank_curve_refused']='منحنی‌های حجم این تانک‌ها قابل استفاده نیستند. منحنی دست‌کم به دو نقطه نیاز دارد، هر عمق بزرگ‌تر از قبلی، و بازه‌ای که از کمترین عمق تا بیشترین عمق تانک برسد:';
$ec_lang['lpn_diag_tank_levels_refused']='عمق اولیهٔ این تانک‌ها میان کمترین عمق و بیشترین عمق نیست:';
$ec_lang['lpn_diag_quality_refused']='EPANET این ورودی کیفیت آب را نمی‌پذیرد: نوع منبع، الگوی منبع یا مدل اختلاطی که وجود ندارد، گام زمانی کیفیت 0 ثانیه (گام زمانی هیدرولیکی کمتر از 10 ثانیه بدون گام زمانی کیفیت بیان‌شده)، یا فایل EPANET-MSX که خوانده نمی‌شود. این‌ها را اصلاح کنید:';
$ec_lang['lpn_diag_energy_refused']='EPANET این ورودی انرژی را نمی‌پذیرد: قیمت یا هزینهٔ تقاضای منفی، بازده 0 یا کمتر، الگوی قیمتی که وجود ندارد، یا منحنی بازده‌ای که دبی‌هایش افزایش نمی‌یابد. این‌ها را اصلاح کنید:';
$ec_lang['lpn_diag_builtin_stopped']='حل‌کنندهٔ داخلی متوقف شد، پس اجرا نتیجه‌ای ندارد. برای اجرای این شبکه با حل‌کنندهٔ EPANET، تنظیم را در تنظیمات، محاسبه، حل‌کننده تغییر دهید.';
$ec_lang['lpn_diag_builtin_stopped_at']='حل‌کنندهٔ داخلی در {time} متوقف شد، پس اجرا نتیجه‌ای ندارد. برای اجرای این شبکه با حل‌کنندهٔ EPANET، تنظیم را در تنظیمات، زیر محاسبه، حل‌کننده تغییر دهید.';
$ec_lang['lpn_diag_builtin_error']='در حل‌کنندهٔ داخلی خطایی رخ داد: {message}';
$ec_lang['lpn_velocity_warn']='⚠ سرعت لولهٔ {id} در {time} برابر {velocity} است، بالاتر از حد.';
$ec_lang['lpn_velocity_warn_steady']='⚠ سرعت لولهٔ {id} برابر {velocity} است.';
$ec_lang['lpn_velocity_warn_more']='⚠ لوله‌های دیگر بالاتر از {limit}: {n}.';
$ec_lang['lpn_settings_velocity_limit']='حد هشدار سرعت';
$ec_lang['lpn_settings_velocity_limit_tip']='سرعتی که بالاتر از آن، اجرا لوله‌ای با بیشترین سرعت و تعداد لوله‌های دیگری را که از آن می‌گذرند گزارش می‌کند. خالی از پیش‌فرض استفاده می‌کند. صفر هشدار را خاموش می‌کند.';
$ec_lang['lpn_diag_pda_pressure_gap']='EPANET این حدهای مصرف مبتنی بر فشار را نمی‌پذیرد: فشار لازم باید دست‌کم به اندازهٔ {limit} از کمترین فشار بیشتر باشد.';
$ec_lang['u_gal']='gal';
$ec_lang['u_mgal']='MG';
$ec_lang['u_l']='L';
$ec_lang['u_megaliter']='ML';
$ec_lang['lpn_tool_add_virtual']='لولهٔ مجازی';
$ec_lang['lpn_tool_add_pumpplus']='پمپ+';
$ec_lang['lpn_tool_add_pumpplus_tip']='یک پمپ، گرهٔ بالادست و گرهٔ پایین‌دست آن را در یک نقطه اضافه می‌کند. نقطه‌ای را روی نقشه مشخص کنید، یا لوله‌ای را مشخص کنید تا شکسته شود و پمپ در محل شکست قرار گیرد.';
$ec_lang['lpn_mode_add_pumpplus']='حالت: افزودن پمپ+. نقطه‌ای را روی نقشه مشخص کنید تا پمپ با گره‌های بالادست و پایین‌دستش اضافه شود، یا لوله‌ای را مشخص کنید تا شکسته شود و پمپ در محل شکست قرار گیرد. برای توقف، Escape را بزنید یا به حالت انتخاب بروید.';
$ec_lang['lpn_tool_add_valveplus']='شیر+';
$ec_lang['lpn_tool_add_valveplus_tip']='یک شیر، گرهٔ بالادست و گرهٔ پایین‌دست آن را در یک نقطه اضافه می‌کند. نقطه‌ای را روی نقشه مشخص کنید، یا لوله‌ای را مشخص کنید تا شکسته شود و شیر در محل شکست قرار گیرد.';
$ec_lang['lpn_mode_add_valveplus']='حالت: افزودن شیر+. نقطه‌ای را روی نقشه مشخص کنید تا شیر با گره‌های بالادست و پایین‌دستش اضافه شود، یا لوله‌ای را مشخص کنید تا شکسته شود و شیر در محل شکست قرار گیرد. برای توقف، Escape را بزنید یا به حالت انتخاب بروید.';
$ec_lang['lpn_tool_add_well']='چاه';
$ec_lang['lpn_tool_add_well_tip']='یک چاه را اضافه می‌کند: مخزن آب زیرزمینی، شیر افت سطح آب، گره پمپ، پمپ و گره تخلیهٔ آن در یک نقطه. نقطه‌ای را روی نقشه مشخص کنید، یا لوله‌ای را مشخص کنید تا شکسته شود و چاه در محل شکست قرار گیرد. توضیح و تگ چاه همان توضیح و تگ گره تخلیهٔ آن است، یعنی گرهٔ اتصالی که شناسهٔ آن با شناسهٔ چاه یکی است.';
$ec_lang['lpn_mode_add_well']='حالت: افزودن چاه. نقطه‌ای را روی نقشه مشخص کنید تا چاه با مخزن آب زیرزمینی، شیر افت سطح آب، گره پمپ، پمپ و گره تخلیه اضافه شود، یا لوله‌ای را مشخص کنید تا شکسته شود و چاه در محل شکست قرار گیرد. برای توقف، Escape را بزنید یا به حالت انتخاب بروید.';
$ec_lang['lpn_tool_add_welltank']='چاه با تانک';
$ec_lang['lpn_tool_add_welltank_tip']='یک چاه با تانک اضافه می‌کند: یک چاه، یک سه‌راهی و یک تانک، هر کدام در نقطه‌ای که مشخص می‌کنید، با لوله به هم وصل می‌شوند. پمپ چاه را می‌توان با تراز آب تانک کنترل کرد. نخست چاه را روی نقشه یا روی یک لوله (برای شکستن آن) مشخص کنید، سپس سه‌راهی و بعد تانک را. توضیح و تگ چاه همان توضیح و تگ گره تخلیهٔ آن است، یعنی گرهٔ اتصالی که شناسهٔ آن با شناسهٔ چاه یکی است.';
$ec_lang['lpn_mode_add_welltank']='حالت: افزودن چاه با تانک. نقطه‌ای را روی نقشه برای چاه مشخص کنید، یا لوله‌ای را مشخص کنید تا شکسته شود و چاه در محل شکست قرار گیرد. سپس سه‌راهی و تانک را مشخص کنید. برای توقف، Escape را بزنید یا به حالت انتخاب بروید.';
$ec_lang['lpn_tool_add_welltankp']='چاه با تانک فشاری';
$ec_lang['lpn_tool_add_welltankp_tip']='یک چاه با تانک فشاری اضافه می‌کند: یک چاه، یک سه‌راهی و یک تانک کیسه‌ای، هر کدام در نقطه‌ای که مشخص می‌کنید، با لوله به هم وصل می‌شوند. تانک روی زمین، در تراز چاه قرار دارد. فشار روشن شدن پمپ، فشار خاموش شدن پمپ، فشار تانک خالی و حجم تانک را وارد کنید. چاه منحنی حجم تانک را از قانون بویل می‌نویسد و کنترل‌های پمپ را از فشارها.';
$ec_lang['lpn_mode_add_welltankp']='حالت: افزودن چاه با تانک فشاری. نقطه‌ای را روی نقشه برای چاه مشخص کنید، یا لوله‌ای را مشخص کنید تا شکسته شود و چاه در محل شکست قرار گیرد. سپس سه‌راهی و تانک را مشخص کنید. برای توقف، Escape را بزنید یا به حالت انتخاب بروید.';
$ec_lang['lpn_welltankp_tank_prompt']='اکنون تانک فشاری را مشخص کنید: نقطه‌ای روی نقشه. برای توقف با چاه و سه‌راهی آن، Escape را بزنید.';
$ec_lang['lpn_welltankp_tank_refused']='تانک فشاری نو ساخته می‌شود. نقطه‌ای را روی نقشه مشخص کنید، نه تانکی که از پیش وجود دارد.';
$ec_lang['lpn_welltank_tee_prompt']='اکنون سه‌راهی را مشخص کنید: یک گره، نقطه‌ای روی یک لوله، یا نقطهٔ خود چاه. برای توقف فقط با چاه، Escape را بزنید.';
$ec_lang['lpn_welltank_tank_prompt']='اکنون تانک را مشخص کنید: یک تانک یا نقطه‌ای روی نقشه. برای توقف با چاه و سه‌راهی آن، Escape را بزنید.';
$ec_lang['lpn_welltank_tee_refused']='سه‌راهی باید گره‌ای باشد که جزء مجموعهٔ دیگری نیست. سه‌راهی را دوباره مشخص کنید.';
$ec_lang['lpn_welltank_tank_refused']='تانک باید تانکی باشد که جزء مجموعهٔ دیگری نیست. تانک را دوباره مشخص کنید.';
$ec_lang['lpn_field_well_static']='تراز سطح ایستابی';
$ec_lang['lpn_field_well_static_tip']='تراز سطح ایستابی، یعنی سطح آب زیرزمینی با پمپ خاموش. مخزن آب زیرزمینی و گره پمپ در این تراز قرار دارند.';
$ec_lang['lpn_well_identity_tip']='توضیح و تگ چاه همان توضیح و تگ گره تخلیهٔ آن است، یعنی گرهٔ اتصالی که شناسهٔ آن با شناسهٔ چاه یکی است.';
$ec_lang['lpn_well_drawdown_valve']='شیر افت سطح آب';
$ec_lang['lpn_well_drawdown_curve']='منحنی افت سطح آب';
$ec_lang['lpn_well_drawdown_curve_tip']='منحنی‌ای در جعبهٔ کتابخانه‌ها که افت سطح آب را در هر دبی پمپاژ، پایین‌تر از تراز سطح ایستابی می‌دهد. این یک منحنی افت هد است و نقطهٔ 0، 0 را دربر دارد.';
$ec_lang['lpn_well_pump_curve_tip']='منحنی‌ای در جعبهٔ کتابخانه‌ها که هدی را که پمپ در هر دبی اضافه می‌کند می‌دهد، از تراز پمپاژ (تراز سطح ایستابی منهای افت سطح آب) به بالا. چند پمپ می‌توانند از یک منحنی استفاده کنند و تغییر آن در آنجا همهٔ آن‌ها را تغییر می‌دهد.';
$ec_lang['lpn_assembly_explode_well_tip']='این را به مخزن، شیر افت سطح آب، گره شیر/پمپ، پمپ و گره تخلیه جدا می‌کند که به‌صورت المان‌های معمولی در شبکه می‌مانند.';
$ec_lang['lpn_assembly_explode_welltank_tip']='این را به مخزن، شیر افت سطح آب، گره شیر/پمپ، پمپ، گره سه‌راهی/اتصال، لولهٔ مجازی و تانک جدا می‌کند که به‌صورت المان‌های معمولی در شبکه می‌مانند.';
$ec_lang['lpn_tool_cycle_to']='برای رفتن به {forms}، دوباره فشار دهید.';
$ec_lang['lpn_assembly_up_head']='هد بالادست';
$ec_lang['lpn_assembly_down_head']='هد پایین‌دست';
$ec_lang['lpn_assembly_explode']='تفکیک';
$ec_lang['lpn_assembly_explode_tip']='این را به دو گره و پمپش جدا می‌کند که به‌صورت المان‌های معمولی در شبکه می‌مانند.';
$ec_lang['lpn_assembly_explode_valve_tip']='این را به دو گره و شیرش جدا می‌کند که به‌صورت المان‌های معمولی در شبکه می‌مانند.';
$ec_lang['lpn_tool_add_virtual_tip']='دو گره را با یک لولهٔ مجازی، که طول، حجم، سرعت و افت هد ندارد، به هم وصل می‌کند. یک گرهٔ آغاز و سپس یک گرهٔ پایان را انتخاب کنید.';
$ec_lang['lpn_mode_add_virtual']='حالت: افزودن لولهٔ مجازی. گرهٔ آغاز و سپس گرهٔ پایان را انتخاب کنید تا با لوله‌ای که طول، حجم، سرعت و افت هد ندارد به هم وصل شوند. برای خم کردن خط، نقطه‌هایی را در فضای باز میان آن‌ها مشخص کنید، یا برای شروع دوباره Escape را بزنید. برای تغییر یا جابه‌جایی المان‌ها، برچسب‌ها و متن‌ها به حالت انتخاب بروید.';
$ec_lang['lpn_field_virtual_tip']='لولهٔ مجازی طول، حجم، زمان سیر، سرعت و افت هد صفر دارد. قطر، زبری، افت موضعی و طول زیر استفاده نمی‌شوند. اگر پاک شود، دوباره لولهٔ معمولی است.';
$ec_lang['lpn_field_virtual_length0']='لولهٔ مجازی (طول = 0)';
$ec_lang['lpn_pane_pasted_by_id']='ردیف‌های به‌روز شده ({updated}). ردیف‌های افزوده‌شده به شبکه ({created}).';
$ec_lang['lpn_pane_pasted_by_id_skipped']='ردیف‌های به‌روز شده ({updated}). ردیف‌های افزوده‌شده به شبکه ({created}). سلول‌های بدون تغییر ({skipped}).';
$ec_lang['lpn_pane_paste_mix']='ردیف‌های این چسباندن ({n}). ردیف‌هایی که شناسهٔ آن‌ها از پیش در جدول هست ({old}): چسباندن مقدارهای آن ردیف‌ها را جایگزین می‌کند. ردیف‌هایی با شناسهٔ تازه ({new}): چسباندن آن‌ها را در پایین جدول اضافه می‌کند. برای انجام هر دو، «چسباندن» را بزنید. برای اینکه چیزی تغییر نکند، «لغو» را بزنید.';
$ec_lang['lpn_pane_paste_cols_past']='ستون‌های بعد از انتهای جدول ({n}) چسبانده نشدند.';
$ec_lang['lpn_pane_paste_rows_past']='ردیف‌های بعد از انتهای جدول ({n}) چسبانده نشدند.';
$ec_lang['lpn_field_dem_follow']='پیروی از DEM';
$ec_lang['lpn_field_dem_follow_tip']='وقتی علامت زده باشد، تراز زمین هنگام قرار دادن یا جابه‌جا کردن گره و هر بار که پروژه باز می‌شود، از Mapbox DEM به‌روز می‌شود. وارد کردن یک تراز، علامت پیروی از DEM را برمی‌دارد.';
$ec_lang['lpn_field_tank_initvol']='حجم اولیه';
$ec_lang['lpn_popup_pressure_tank']='تانک فشاری {id}';
$ec_lang['lpn_guide_lib_cset_term']='مجموعه‌های کنترل';
$ec_lang['lpn_guide_lib_cset_def']='<p>کنترل‌ها و قاعده‌های یک پروژه در مجموعه‌های کنترل نگه داشته می‌شوند. هر پروژه با یک مجموعه، یعنی مجموعهٔ نخست، آغاز می‌شود. در بالای <strong>کنترل‌ها</strong> و <strong>قاعده‌ها</strong>، ردیف <strong>مجموعهٔ کنترل</strong> مجموعه‌ای را که نشان داده و ویرایش می‌شود برمی‌گزیند. برای یک مجموعهٔ خالی روی <strong>مجموعهٔ جدید</strong>، یا برای یک نسخه از مجموعهٔ نشان‌داده‌شده روی <strong>کپی مجموعه</strong> کلیک کنید؛ رژیم بهره‌برداری متفاوت این‌گونه ساخته می‌شود. <strong>تغییر نام مجموعه</strong> و <strong>حذف مجموعه</strong> روی مجموعهٔ نشان‌داده‌شده عمل می‌کنند. مجموعهٔ نخست را می‌توان تغییر نام داد اما نمی‌توان حذف کرد.</p><p>کنترل روشن و خاموش شدن پمپی که یک <strong>چاه</strong> می‌نویسد به شبکه تعلق دارد، پس در هر مجموعه اعمال می‌شود و در هر کدام فقط‌خواندنی فهرست می‌شود. اینکه یک اجرا از کدام مجموعه استفاده کند، تنظیم <strong>مجموعهٔ کنترل</strong> در <strong>تنظیمات</strong>، <strong>هیدرولیک</strong> است. یک سناریو می‌تواند مجموعهٔ خودش را بیان کند، همان‌طور که هر تنظیمی را می‌تواند، و <strong>مدیر مقادیر اختصاصی</strong> آن را فهرست می‌کند. سناریویی که هیچ مجموعه‌ای بیان نکند از مجموعهٔ سناریویی که از آن به ارث می‌برد استفاده می‌کند، و پایه از مجموعهٔ نخست استفاده می‌کند مگر مجموعهٔ دیگری بیان کند. حذف یک مجموعه، آن را از هر سناریویی که بیان کرده پاک می‌کند. یک فایل .inp یک مجموعه کنترل دارد، پس برون‌ریزی مجموعه‌ای را می‌نویسد که سناریوی باز به کار می‌برد، و درون‌ریزی یک فایل .inp کنترل‌های آن را در مجموعهٔ نخست می‌گذارد.</p>';
$ec_lang['lpn_guide_prop_virtual_term']='لوله‌های مجازی';
$ec_lang['lpn_guide_prop_virtual_def']='<p>یک لولهٔ مجازی طول، حجم، زمان سیر، سرعت و افت هد صفر دارد. لوله وقتی مجازی است که جعبهٔ <strong>لولهٔ مجازی</strong> آن علامت زده شده باشد یا <strong>طول</strong> آن 0 باشد. <strong>ویژگی‌ها</strong> آن‌گاه <strong>لولهٔ مجازی (طول = 0)</strong> را نشان می‌دهد. حل‌کنندهٔ توکار آن را اتصال مستقیم می‌گیرد و سرعتش را 0 گزارش می‌کند. EPANET لوله‌ای با طول 0 را نمی‌پذیرد، پس به EPANET و به فایل .inp برون‌ریزی‌شده یک جایگزین به طول 0.01 m داده می‌شود، با قطری دو برابر بزرگ‌ترین لولهٔ معمولی پروژه (1000 mm اگر هیچ نباشد)، همراه یادداشت ;VIRTUAL: که آن را اینجا دوباره به‌صورت لولهٔ مجازی باز می‌کند. EPANET ساده جایگزین را لوله‌ای کوتاه و پهن می‌خواند.</p>';
$ec_lang['lpn_units_convert_q']='ورودی‌ها از {old} به {new} تبدیل شوند؟';
$ec_lang['lpn_units_keep']='نگه‌داشتن';
$ec_lang['lpn_units_convert_note']='«تبدیل» هر عدد را در واحد جدید بازنویسی می‌کند، گردشده تا ارقام اعشار داده‌شده؛ خالی یعنی بدون گرد کردن. «نگه‌داشتن» هر عدد را همان‌طور که تایپ شده می‌گذارد و در واحد جدید می‌خواند. «واگرد» تبدیل را برمی‌گرداند.';
$ec_lang['lpn_units_convert_drawn']='طول لوله‌ها، قطر تانک‌ها و ضریب جداره همان‌طور که تایپ شده می‌مانند، زیرا ترسیم در واحد طول است. دکمهٔ «نگه‌داشتن» آن عددها را در واحد جدید بازتفسیر می‌کند. برای تبدیل آن‌ها همراه با ترسیم، «پرونده»، «تبدیل به‌عنوان» را برگزینید.';
$ec_lang['lpn_units_length_stayed']='واحد طول {unit} ماند.';
$ec_lang['lpn_field_pump_power']='توان پمپ';
$ec_lang['lpn_units_scn_settings']='تنظیمات اختصاصی‌شده در سناریوها';
$ec_lang['lpn_units_zero_warn']='⚠ مقدارهایی ({n}) هستند که به 0 تبدیل می‌شوند.';
$ec_lang['lpn_morph_exploded']='تغییر نوع {ids} را به المان‌های معمولی تفکیک کرد، همان‌طور که تفکیک می‌کند. واگرد آن را برمی‌گرداند.';
$ec_lang['lpn_assembly_exploded']='{id} به المان‌های معمولی تفکیک شد. واگرد آن را برمی‌گرداند.';
$ec_lang['lpn_assembly_deleted']='{id} همراه با {parts} حذف شد. واگرد آن را برمی‌گرداند.';
$ec_lang['lpn_edit_reverse']='وارونه کردن جهت';
$ec_lang['lpn_reverse_off_tip']='نخست یک لوله، پمپ یا شیر را انتخاب کنید.';
$ec_lang['lpn_reverse_none']='نخست دست‌کم یک لوله، پمپ یا شیر را انتخاب کنید.';
$ec_lang['lpn_reverse_done']='اتصال‌های وارونه‌شده: {n}.';
$ec_lang['lpn_reverse_cv']='شیرهای یک‌طرفه اکنون جریان را در جهت دیگر می‌گذرانند: {n}.';
$ec_lang['lpn_reverse_skipped']='وارونه نشد: {n} (بخشی از پمپ+، شیر+ یا چاه).';
$ec_lang['lpn_pick_chooser_label']='یکی از المان‌ها را اینجا انتخاب کنید';
$ec_lang['lpn_paste_skip_pattern']='چسبانده نشد: {n} (الگو در این پروژه نیست).';
$ec_lang['lpn_pgraph_which']='کدام زیرالمان نمودار شود؟';
$ec_lang['lpn_wtg_export_lost_scenario']='سناریوی {ids} نوشته نمی‌شود: {value}';
$ec_lang['lpn_wtg_export_scn_root']='پایهٔ مستقل خودش است، و فقط فرزندان پایه نوشته می‌شوند.';
$ec_lang['lpn_wtg_export_scn_nested']='فقط فرزندان پایه نوشته می‌شوند.';
$ec_lang['lpn_wtg_export_scn_switching']='پمپ‌ها و کنترل‌هایش در زمان‌هایی متفاوت از پایه روشن و خاموش می‌شوند، و فایل فقط برنامهٔ روشن و خاموش شدن پایه را بیان می‌کند.';
$ec_lang['lpn_wtg_export_scn_what_assets']='المان‌های افزوده‌شده یا حذف‌شده';
$ec_lang['lpn_wtg_export_scn_what_demand_rows']='شمار مصرف‌ها، یا یک الگوی مصرف';
$ec_lang['lpn_wtg_export_scn_what_pv_elev']='تراز در یک پمپ یا شیر';
$ec_lang['lpn_wtg_export_scn_what_file']='تنظیمات پروژه';
$ec_lang['lpn_wtg_export_scn_what_other']='ویژگی‌های دیگر';
$ec_lang['lpn_wtg_export_scn_unreadable']='شبکهٔ آن خوانده نشد.';
$ec_lang['lpn_wtg_export_scn_name']='نام آن از پیش در فایل برای یک سناریو یا گزینهٔ جایگزین به کار رفته است.';
$ec_lang['lpn_wtg_export_scn_layout']='فایل الگو ردیفی برای کپی کردن آن ندارد، پس جایی برای نوشتنش نیست.';
$ec_lang['lpn_wtg_export_scn_unsupported']='در ویژگی‌هایی که این برون‌ریزی نمی‌نویسد با پایه فرق دارد: {value}.';
$ec_lang['lpn_wtg_export_scn_rule']='سناریو فقط جایی نوشته می‌شود که در قطر لوله، زبری لوله، تراز گره یا مصرف گره با پایه فرق دارد.';
$ec_lang['lpn_wtg_export_scn_autolength']='تراز گره را تغییر می‌دهد، و طول لوله‌هایی که از ترسیم پیروی می‌کنند ({value}) با آن تغییر می‌کند. برای نوشتن این سناریو آن طول‌ها را تایپ کنید.';
$ec_lang['lpn_wtg_export_scn_what_auto_length']='طول لوله‌هایی که از ترسیم پیروی می‌کنند';
$ec_lang['lpn_wtg_export_holds_children']='سناریوی پایه، و فرزندان پایه یعنی سناریوها ({n}) را نگه می‌دارد: {scenarios}.';
$ec_lang['lpn_inp_drop_assembly']='فایل این پمپ‌ها را با گره‌های ناموجود گروه کرده است، پس گروه بازیابی نشد. گره‌ها و پمپ‌های دیگر به‌صورت المان‌های ساده وارد شدند.';
$ec_lang['lpn_inp_drop_assembly_id']='این گروه‌ها شناسه‌ای را با گروه دیگری مشترک دارند، پس بازیابی نشدند. گره‌ها و اتصال‌هایشان به‌صورت المان‌های ساده وارد شدند.';
$ec_lang['lpn_inp_drop_assembly_kind']='این گروه‌ها به المانی ارجاع می‌دهند که از نوع مورد نیاز گروه نیست، مانند پمپی که پمپ نیست یا تانکی که تانک نیست، پس بازیابی نشدند. گره‌ها و اتصال‌هایشان به‌صورت المان‌های ساده نگه داشته شدند.';
$ec_lang['lpn_inp_drop_assembly_malformed']='این خط‌های ;ASSEMBLY به شکلی نیستند که این صفحه می‌نویسد، پس هیچ گروهی از آن‌ها بازیابی نشد.';
$ec_lang['lpn_inp_drop_well_tank']='اینها چاه‌های یک‌نقطه‌ای با تانک‌اند، شکلی که این صفحه دیگر نمی‌کشد. مخزن، شیر افت سطح آب، پمپ، سه‌راهی، لولهٔ مجازی و تانک آن‌ها به‌صورت المان‌های معمولی نگه داشته شد، و کنترل‌های پمپشان به‌صورت کنترل‌های معمولی.';
$ec_lang['lpn_inp_drop_missing_default_pattern']='گزینهٔ Pattern این فایل به الگویی ارجاع می‌دهد که فایل تعریف نکرده است. EPANET به مصرفی که الگویی بیان نکرده هیچ الگویی اعمال نمی‌کند، پس آن مصرف‌ها ثابت‌اند، و این صفحه نیز همین کار را می‌کند.';
$ec_lang['lpn_settings_elev_source_follow']='Mapbox DEM، با پیروی از DEM';
$ec_lang['lpn_follow_kept']='Mapbox DEM برای این گره‌ها خوانده نشد، و آن‌ها ترازشان را نگه می‌دارند: {ids}.';
$ec_lang['lpn_follow_unavailable']='پیروی از DEM به یک پروژهٔ جغرافیایی و Mapbox DEM نیاز دارد، که اینجا در دسترس نیست.';
$ec_lang['lpn_follow_opened']='ترازهایی که با پیروی از DEM از Mapbox DEM به‌روز شدند: {n}.';
$ec_lang['lpn_pane_paste_units_asis']='سرستون‌هایی با واحد متفاوت: {cols}. عددها همان‌طور که تایپ شده بودند، در واحدهای این پروژه گرفته شدند.';
$ec_lang['lpn_pane_paste_refs_unknown']='الگوهایی که در این پروژه نیستند: {ids}. آن سلول‌ها بدون تغییر ماندند.';
$ec_lang['lpn_settings_control_set']='مجموعهٔ کنترل';
$ec_lang['lpn_settings_control_set_tip']='کنترل‌ها و قاعده‌هایی که این سناریو اجرا می‌کند. مجموعه‌های کنترل در کتابخانه‌ها، زیر کنترل‌ها ساخته می‌شوند.';
$ec_lang['lpn_ctlset_new']='مجموعهٔ جدید';
$ec_lang['lpn_ctlset_new_tip']='یک مجموعهٔ کنترل خالی می‌سازد.';
$ec_lang['lpn_ctlset_new_prompt']='نام مجموعهٔ کنترل جدید.';
$ec_lang['lpn_ctlset_copy']='کپی مجموعه';
$ec_lang['lpn_ctlset_copy_tip']='از مجموعهٔ کنترل نشان‌داده‌شده یک نسخه می‌سازد، تا آن را تغییر دهید.';
$ec_lang['lpn_ctlset_copy_prompt']='نام نسخهٔ مجموعهٔ کنترل {name}.';
$ec_lang['lpn_ctlset_rename']='تغییر نام مجموعه';
$ec_lang['lpn_ctlset_rename_tip']='نام مجموعهٔ کنترل نشان‌داده‌شده را تغییر می‌دهد. سناریوهایی که از آن استفاده می‌کنند نام جدید را دنبال می‌کنند.';
$ec_lang['lpn_ctlset_rename_prompt']='نام جدید برای مجموعهٔ کنترل {name}.';
$ec_lang['lpn_ctlset_delete']='حذف مجموعه';
$ec_lang['lpn_ctlset_delete_tip']='مجموعهٔ کنترل نشان‌داده‌شده را همراه کنترل‌ها و قاعده‌هایش حذف می‌کند.';
$ec_lang['lpn_ctlset_delete_first_tip']='مجموعهٔ کنترل نخست را نمی‌توان حذف کرد. نام آن را می‌توان تغییر داد.';
$ec_lang['lpn_ctlset_delete_confirm']='مجموعهٔ کنترل {name} و خط‌های کنترل و قاعده‌ای که نگه می‌دارد ({n}) حذف شوند؟';
$ec_lang['lpn_ctlset_delete_users']='این سناریوها آن را بیان کرده‌اند و به‌جای آن از مجموعه‌ای که به ارث می‌برند استفاده خواهند کرد: {list}.';
$ec_lang['lpn_ctlset_name_empty']='مجموعهٔ کنترل به نام نیاز دارد.';
$ec_lang['lpn_ctlset_name_taken']='مجموعهٔ کنترلی به نام {name} از پیش وجود دارد.';
$ec_lang['lpn_ctlset_import']='مجموعه‌های کنترل دیگر';
$ec_lang['lpn_ctlset_import_renamed']='تغییر نام یافتند، زیرا این پروژه از پیش مجموعه‌ای هم‌نام دارد: {names}.';
$ec_lang['lpn_ctlset_runs_note']='سناریوی باز از {name} استفاده می‌کند، نه از مجموعهٔ نشان‌داده‌شده.';
$ec_lang['lpn_ctlset_load_renamed']='این مجموعه‌های کنترل با مجموعه‌ای دیگر هم‌نام بودند، پس تغییر نام یافتند: {names}.';
$ec_lang['lpn_ctlset_missing']='⚠ هیچ مجموعهٔ کنترلی به نام {name} نیست. مجموعهٔ اجراشده {used} است.';
$ec_lang['lpn_ctlset_import_made']='نخستین مجموعهٔ کنترل در فایل {name} نام دارد. این پروژه مجموعه‌ای با آن نام ندارد، پس به‌صورت یک مجموعهٔ جدید وارد شد.';
$ec_lang['lpn_field_pump_power_kw']='توان (kW)';
$ec_lang['lpn_field_pump_power_hp']='توان (hp)';
$ec_lang['lpn_field_pump_power_tip']='توان ثابتی که پمپ در هر دبی به آب می‌دهد (تنظیم POWER در EPANET برای پمپ). با واحدهای دبی آمریکایی اسب‌بخار، در غیر این صورت کیلووات. پمپ یک توان یا یک منحنی هد بیان می‌کند؛ وارد کردن یکی دیگری را پاک می‌کند.';
$ec_lang['lpn_inp_drop_pump_power_invalid']='این پمپ‌ها توانی بیان می‌کنند که عددی بزرگ‌تر از صفر نیست. EPANET چنین فایلی را نمی‌پذیرد. متن همان‌طور که نوشته شده بود نگه داشته شد، و تا وقتی توان یا منحنی هد بیان نکنید، این پمپ‌ها هنگام حل شبکه رد می‌شوند.';
$ec_lang['lpn_diag_pump_power_invalid']='توان این پمپ‌ها عددی بزرگ‌تر از صفر نیست. توانی بزرگ‌تر از صفر بیان کنید یا یک منحنی هد برگزینید:';
$ec_lang['lpn_inp_drop_pump_power_curve']='این پمپ‌ها هم توان و هم منحنی هد بیان می‌کنند. مانند EPANET، آنکه آخر بیان شده بود نگه داشته شد و دیگری کنار گذاشته شد.';
$ec_lang['lpn_crit_nosupply']='بدون تأمین مانده';
$ec_lang['lpn_diag_well_no_curve']='این چاه‌ها به یک منحنی افت سطح آب و یک منحنی هد پمپ نیاز دارند. هر دو را در جعبهٔ ویژگی‌های هر چاه برگزینید:';
$ec_lang['lpn_diag_well_levels']='این چاه‌ها به تراز روشن شدن پمپ پایین‌تر از تراز خاموش شدن پمپ نیاز دارند، و هر دو باید میان کمترین و بیشترین عمق تانک باشند. آن‌ها را در جعبهٔ ویژگی‌های هر چاه اصلاح کنید:';
$ec_lang['lpn_field_well_pump_on']='روشن شدن پمپ زیر';
$ec_lang['lpn_field_well_pump_on_tip']='عمق تانک که پمپ زیر آن روشن می‌شود. برای نداشتن کنترل خودکار، هر دو را خالی بگذارید. چاه این را و تراز خاموش شدن پمپ را به‌صورت دو کنترل روی پمپ می‌نویسد، که در جعبهٔ کتابخانه‌ها، زیر کنترل‌ها نشان داده می‌شوند.';
$ec_lang['lpn_field_well_pump_off']='خاموش شدن پمپ بالای';
$ec_lang['lpn_field_well_pump_off_tip']='عمق تانک که پمپ بالای آن خاموش می‌شود. باید از تراز روشن شدن پمپ بیشتر باشد، و هر دو باید میان کمترین و بیشترین عمق تانک باشند.';
$ec_lang['lpn_field_well_pt_on_tip']='فشار نسبی که پمپ زیر آن روشن می‌شود. این به‌صورت هد فشار (تراز تانک) در یک کنترل پمپ در جعبهٔ کتابخانه‌ها، زیر کنترل‌ها ذخیره می‌شود.';
$ec_lang['lpn_field_well_pt_off_tip']='فشار نسبی که پمپ بالای آن خاموش می‌شود. باید از فشار روشن شدن پمپ بیشتر باشد.';
$ec_lang['lpn_field_well_pt_empty']='فشار خالی';
$ec_lang['lpn_field_well_pt_empty_tip']='فشار نسبی بار هوا وقتی تانک آبی ندارد، یعنی پیش‌فشار. برای 2 psi پایین‌تر از فشار روشن شدن پمپ، خالی بگذارید.';
$ec_lang['lpn_field_well_pt_volume']='حجم کل تانک';
$ec_lang['lpn_field_well_pt_volume_tip']='حجم کل تانک، آب و هوا با هم. اندازهٔ نخستین تانک 20 گالن (2.7 فوت مکعب) یا 76 لیتر (0.076 متر مکعب) است، اندازه‌ای رایج برای یک خانه. چاه منحنی حجم تانک را از این حجم، فشارها و قانون بویل می‌نویسد، با فشار جو برابر 14.7 psi.';
$ec_lang['lpn_field_well_pt_on_head']='هد فشار روشن شدن پمپ';
$ec_lang['lpn_field_well_pt_off_head']='هد فشار خاموش شدن پمپ';
$ec_lang['lpn_field_well_pt_head_tip']='فشار روشن یا خاموش شدن پمپ به‌صورت هد آب. این تراز تانک است، که کنترل‌های پمپ را فعال می‌کند.';
$ec_lang['lpn_tank_associated']='وابسته به چاه {id}. حجم و ویژگی‌های کنترل را آنجا تغییر دهید.';
$ec_lang['lpn_diag_demand_pattern_refused']='این گره‌ها به الگوی مصرفی ارجاع می‌دهند که وجود ندارد. در جعبهٔ ویژگی‌های هر کدام، الگویی را که در کتابخانه است برگزینید، یا الگو را پاک کنید:';
