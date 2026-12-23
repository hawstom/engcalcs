<?php

// All missing text declarations will fall back to English.

$ec_lang['u_depthFrac']='разломак';
$ec_lang['u_depthPercent']='%';
$ec_lang['u_ft2']='ft^2';
$ec_lang['u_ft3ps']='cfs';
$ec_lang['u_ft']='ft';
$ec_lang['u_fth2o']='ft H2O';
$ec_lang['u_ftps']='ft/sec';
$ec_lang['u_gpm']='gpm';
$ec_lang['u_gradePercent']='% пад/хоризонтала';
$ec_lang['u_grade']='пад/хоризонтала';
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
$ec_lang['u_imgd']='имп. MGD';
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
$ec_lang['menu_brand']='HawsEDC Калкулатори';
$ec_lang['menu_main_hydraulics']='Хидраулика';
$ec_lang['menu_help']='Помоћ';
$ec_lang['menu_libre']='Слободни софтвер';
$ec_lang['template_welcome']='Оставите страхове за вратима; овде је љубав наш језик. Не кварите све. Уживајте и у <a target="_blank" href="https://hawsedc.com/download.php">бесплатним HawsEDC AutoCAD алатима</a>.';
$ec_lang['template_feedback']='Можете ли предложити бољу формулацију овог текста или нешто друго? Желите ли да помогнете или да научите да правите овакве алате? Јавите ми се.';
$ec_lang['template_printable_title']='Наслов за штампу';
$ec_lang['template_printable_subtitle']='Поднаслов за штампу';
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
$ec_lang['consent_body']='Можемо ли да сачувамо насумичан код у овом прегледачу како вас не бисмо бројали поново? Код се прави на лицу места, не говори ништа о вама нити о вашем уређају и не бележи ништа што унесете.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_time_run_tip']='Реши ову мрежу у сваком хидрауличком временском кораку.';
$ec_lang['consent_accept']='Прихвати ово';
$ec_lang['consent_accept_all']='Прихвати трајно';
$ec_lang['consent_decline']='Одбиј трајно';
$ec_lang['consent_current_granted']='Дозволили сте ово. Овај прегледач чува насумичан код како бисмо га могли избројати.';
$ec_lang['consent_current_denied']='Одбили сте ово. Не чувамо ништа, чиме ограничавамо бележење за овај профил прегледача.';
$ec_lang['consent_region_label']='Ваш избор о коду за бројање.';
$ec_lang['consent_settings_link']='Подешавања колачића';
$ec_lang['privacy_link']='Обавештење о приватности';
$ec_lang['terms_link']='Услови коришћења';
$ec_lang['index_main_title']='Бесплатни онлајн инжењерски калкулатори';
$ec_lang['index_meta_desc_plain']='Бесплатни хидротехнички калкулатори за цеви, канале, преливе и наводњавање. Раде директно у прегледачу, доступни су и без интернета, на 27 језика.';
$ec_lang['calc_set_units']='Подеси јединице:';
$ec_lang['calc_set_units_tip']='Поставља јединицу сваког поља одједном. Ненаметно: бројеви које сте уписали остају потпуно исти, само се сада читају у новој јединици. 6 остаје 6, али сада значи 6 инча уместо 6 милиметара.';
$ec_lang['calc_units_us']='US';
$ec_lang['calc_units_si']='SI';
$ec_lang['calc_defaults']='Врати подразумеване вредности';
$ec_lang['calc_defaults_confirm']='Повратити калкулатор на подразумеване вредности?';
$ec_lang['points_data_note']='(или Копирај/Налепи помоћу поља за податке)';
$ec_lang['points_data_heading']='Подаци калкулатора<br />(користите Копирај да видите формат)';
$ec_lang['points_data_points_heading']='Подаци о тачкама<br />(користите Копирај да видите формат)';
$ec_lang['points_data_copy']='Копирај';
$ec_lang['points_data_paste']='Налепи';
$ec_lang['points_data_msg_line']='Ништа није налепљено. Ред {n} није могао да се прочита као станица и кота.';
$ec_lang['points_data_msg_none']='Ништа није налепљено. Нису пронађени парови станица и кота.';
$ec_lang['calc_inputs']='Улазне вредности';
$ec_lang['calc_results']='Резултати';
$ec_lang['view_hide_line']='Сакриј овај ред';
$ec_lang['view_printable']='Верзија за штампу (освежите страницу да бисте вратили)';
$ec_lang['ec_name_label']='Сачувајте овај прорачун:';
$ec_lang['ec_name_placeholder']='Назив';
$ec_lang['ec_name_tip']='Чува унете вредности у URL адресу за обележавање, преузимање из историје и дељење';
$ec_lang['calc_copy_link']='Копирај линк';
$ec_lang['ec_related_calcs']='Слични калкулатори:';
$ec_lang['calc_copy_link_done']='Копирано!';
// Darcy-Weisbach. See mphl_ for missing text.
$ec_lang['dw_main_menu']='Губитак напора у цевима по Darcy-Weisbachу';
$ec_lang['dw_main_title']='Бесплатни онлајн калкулатор губитка напора у цевима по Darcy-Weisbachу';
$ec_lang['dw_main_desc']='Губитак напора у цевима по Darcy-Weisbachу при задатом пречнику, храпавости и протоку';
$ec_lang['dw_roughness']='e';
$ec_lang['dw_roughness_tip']='Апсолутна храпавост зида цеви, e. Типичне вредности: челик (нов) 0,046 мм, челик (коришћен) 0,15 мм, HDPE 0,003 мм, PVC/uPVC 0,0015 мм, бетон 0,3–3 мм.';
$ec_lang['dw_kinematic_viscosity']='<span class="ec-help" title="1×10⁻⁶ m²/s за чисту воду на 20°C">Кинематичка вискозност, ν <span class="ec-tip">?</span></span>';
$ec_lang['dw_kinematic_viscosity_short']='Кинематичка вискозност, ν';
$ec_lang['dw_kinematic_viscosity_tip']='1×10⁻⁶ m²/s за чисту воду на 20°C';
$ec_lang['dw_reynolds_number']='Рејнолдсов број, Re';
$ec_lang['dw_flow_regime']='Режим течења';
$ec_lang['dw_regime_laminar']='ламинарно';
$ec_lang['dw_regime_transitional']='прелазно';
$ec_lang['dw_regime_turbulent']='турбулентно';
$ec_lang['dw_friction_factor_method']='Метод фактора трења';
$ec_lang['dw_friction_factor']='Фактор трења, f';
// Hazen-Williams. See mphl_ for missing text.
$ec_lang['hw_main_menu']='Губитак напора у цевима по Hazen-Williamsу';
$ec_lang['hw_main_title']='Бесплатни онлајн калкулатор губитка напора у цевима по Hazen-Williamsу';
$ec_lang['hw_main_desc']='Губитак напора у цевима по Hazen-Williamsу при задатом пречнику, храпавости и протоку';
$ec_lang['hw_hgl_1']='Низводна HGL';
$ec_lang['hw_hgl_2']='Узводна HGL';
$ec_lang['hw_elev_up']='Узводна кота';
$ec_lang['hw_pressure_up']='Узводни притисак';
$ec_lang['hw_elev_down']='Низводна кота';
$ec_lang['hw_pressure_down']='Низводни притисак';
$ec_lang['hw_pressure_check']='Провера притиска';
$ec_lang['hw_pressure_ok_short']='Позитиван притисак';
$ec_lang['hw_pressure_neg_short']='Негативан притисак';
$ec_lang['hw_pressure_neg']='Низводни притисак је испод нуле. Хидраулична линија напора (HGL) пада испод цеви, тако да цев не би текла пуна и овај резултат можда није валидан.';
$ec_lang['hw_roughness']='Hazen-Williams коефицијент, C';
$ec_lang['hw_note_1']='<dl><dt>Овај калкулатор не моделира профил цеви између два краја.</dt><dd>Користи само узводну и низводну коту које унесете. Ако терен негде између та два краја расте изнад било ког од њих, притисак у тој највишој тачки биће нижи од сваког овде приказаног притиска. Покрените калкулатор поново за дужину од узводног краја до те највише тачке да бисте је проверили.</dd><dd>Тамо где хидраулична линија напора (HGL) падне испод цеви, вода је под негативним притиском. Ваздух излази из раствора, танкозидна цев може да се сплошти, а загађена подземна вода може бити увучена кроз спојеве. Одржавајте позитиван притисак дуж целе линије и размотрите уградњу вентила за одзрачивање на свакој највишој тачки.</dd><dt>Узводни притисак је гранични услов који сами уносите.</dt><dd>Очитајте га са манометра, са нивоа воде у резервоару (висина воде изнад цеви) или са криве пумпе. Пумпа даје мањи притисак како проток расте, па користите тачку на кривој која одговара горе унетом протоку.</dd><dt>Сами саберите коефицијенте локалних (минорних) губитака.</dt><dd>Саберите K вредности за сваки вентил, колено, рачву, водомер и улаз на линији и унесите тај збир. Пратите везу уз то поље за типичне вредности. На дугом транспортном цевоводу ови губици су мали у поређењу са трењем, али у кратком цевоводу унутар станице могу представљати већи део укупног губитка.</dd></dl>';
// Manning Irregular
$ec_lang['mi_menu']='Манингов канал неправилног пресека';
$ec_lang['mi_main_title']='Бесплатни онлајн калкулатор канала неправилног попречног пресека по Manningу';
$ec_lang['mi_main_desc']='Калкулатор равномерног тецања по Manningу за канал неправилног попречног пресека';
$ec_lang['mi_waterSurfaceElevation']='Кота нивоа воде';
$ec_lang['mi_q_617']='<span class="ec-help" title="Композитни проток Q, коришћењем композитног n за сваку регију према Chow 6-17, једнаке брзине">Q <span class="ec-tip">?</span></span>';
$ec_lang['mi_xSecPoints']='Тачке попречног пресека';
$ec_lang['mi_groupPoint']='Тачка';
$ec_lang['mi_groupSegment']='Сегмент';
$ec_lang['mi_groupRegion']='Регија';
$ec_lang['mi_station']='Ст.';
$ec_lang['mi_elevation']='Кота';
$ec_lang['mi_n']='n';
$ec_lang['mi_is_bank']='R<sub>h</sub>, Q<br />граница<br />регије<br />(Обала)';
$ec_lang['mi_tau']='Смицајни<br />напон<br />дна τ';
$ec_lang['mi_t']='T';
$ec_lang['mi_pw']='P<sub>w</sub>';
$ec_lang['mi_a']='A';
$ec_lang['mi_rh']='R<sub>h</sub>';
$ec_lang['mi_n617']='Комп.<br />n';
$ec_lang['mi_v617']='v';
$ec_lang['mi_fr617']='Fr';
$ec_lang['mi_hv617']='h<sub>v</sub>';
$ec_lang['mi_q617']='Q';
$ec_lang['mi_notes_1_term']='Композитни n';
$ec_lang['mi_notes_1_def']='Овај калкулатор прати HEC-RAS Референтни приручник у израчунавању композитног n регије помоћу Chow 1959, страна 136, једначина 6-17 (не 6-18).';


$ec_lang['mi_notes_2_term']='Камена облога';
$ec_lang['mi_notes_2_def']='Користите калкулатор трапезног канала по Manningу за пројектовање камене облоге. Овај калкулатор је примеренији за природне пресеке.';
// Manning Pipe Flow
$ec_lang['mpf_main_menu']='Проток у цевима по Manningу';
$ec_lang['mpf_main_title']='Бесплатни онлајн калкулатор протока у цевима по Manningу';
$ec_lang['mpf_main_desc']='Манингова формула равномерног течења у цевима при задатом нагибу и дубини';
$ec_lang['mpf_pipe_diameter']='Пречник цеви, d<sub>0</sub>';
$ec_lang['mpf_manningRoughness']='Манингов коефицијент храпавости, n';
$ec_lang['mpf_friction_slope']='<a target="_blank" href="../frictionslope.php">Нагиб трења, S<sub>f</sub></a><span class="ec-help" title="Понекад једнак нагибу цеви. Пратите везу за објашњење (само на енглеском)."><span class="ec-tip">?</span></span>';
$ec_lang['mpf_depth_ratio']='Релативна дубина течења, y/d<sub>0</sub>';
$ec_lang['mpf_flow']='Проток, Q';
$ec_lang['mpf_flow_tip']='Проток и дубина су израчунати за бесконачно дугачку цев. За унос овог протока у цев можда је потребна већа дубина нивоа воде. Погледајте напомене испод за детаље и туторијал видео.';
$ec_lang['mpf_velocity']='Брзина, v';
$ec_lang['mpf_velocity_head']='<span class="ec-help" title="Кинетичка енергија изражена као висина водног стуба, v²/2g">Брзинска висина, h<sub>v</sub> <span class="ec-tip">?</span></span>';
$ec_lang['mpf_flow_area']='Површина протицајног пресека, A';
$ec_lang['mpf_pipe_area']='Површина цеви, A<sub>0</sub>';
$ec_lang['mpf_area_ratio']='Релативна површина, A/A<sub>0</sub>';
$ec_lang['mpf_wetted_perimeter']='Квашени периметар, P<sub>w</sub>';
$ec_lang['mpf_hydraulic_radius']='Хидраулички полупречник, R<sub>h</sub>';
$ec_lang['mpf_top_width']='Површинска ширина, T';
$ec_lang['mpf_froude_number']='Фрудов број, Fr';
$ec_lang['mpf_shear_stress']='Просечан напон смицања, τ';
$ec_lang['mpf_full_flow']='Пуни проток, Q<sub>0</sub>';
$ec_lang['mpf_full_flow_ratio']='Однос према пуном протоку, Q/Q<sub>0</sub>';
$ec_lang['mpf_note_1']='<dl><dt>Ово је проток и дубина унутар <em>бесконачно дугачке</em> цеви.</dt><dd>За унос воде у цев може бити потребна знатно већа дубина нивоа воде. Додајте најмање 1,5 пута брзинску висину да бисте добили дубину нивоа воде или <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">погледајте мој 2-минутни туторијал</a> за стандардна израчунавања нивоа воде на пропусту помоћу <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a>, бесплатног програма за пропусте Управе за аутопутеве САД (U.S. Federal Highway Administration).</dd>';
$ec_lang['mpf_sewer_ref']='<dl><dt>Пројектујете санитарну канализацију?</dt><dd>Погледајте <a target="_blank" href="/sewslope.php">табеле минималних падова канализације</a> за цеви од 4 до 96 инча (100 до 2400 mm), дате у m/m, mm/m и процентима, и студију <a target="_blank" href="/peakfact.php">фактора врха за веома мале протоке</a>. Оба су референтна документа само на енглеском језику.</dd></dl>';
$ec_lang['mpf_solver_enter_positive_q']='Унесите позитиван циљани Q.';
$ec_lang['mpf_solver_no_solution']='Нема решења: Q премашује капацитет цеви при y/d0 = 93.8% (Qmax = {qmax} у изабраним јединицама).';
$ec_lang['mpf_solve_btn']='Израчунај';
$ec_lang['mpf_solve_for_flow']='за проток, Q =';
// Manning Pipe Head Loss. See mpf_ for missing text.
$ec_lang['mphl_main_menu']='Губитак напора у цевима по Manningу';
$ec_lang['mphl_main_title']='Бесплатни онлајн калкулатор губитка напора у цевима по Manningу';
$ec_lang['mphl_main_desc']='Манингова формула губитка напора при пуном протоку';
$ec_lang['mphl_pipe_length']='Дужина, L';
$ec_lang['mphl_area']='Површина, A';
$ec_lang['mphl_total_junction_k']='Коефицијент мањег (локалног) губитка, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_short']='Коефицијент губитка, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_tip']='Коефицијент мањег (локалног) губитка, km. Ови губици настају на спојевима цеви, улазима, излазима, луковима и вентилима — израз „мањи” је уобичајен, али обмањујућ; на краткој деоници они могу бити једнаки или чак већи од губитака трењем. Типичне вредности k: оштар улаз (усисни) 0,5, сваки лук од 45° 0,2–0,3, затварач (потпуно отворен) 0,1, лептир вентил 0,2, излаз (у резервоар или атмосферу) 1,0. Саберите све фитинге за укупну вредност km. Подразумевана вредност 2,0 претпоставља један улаз, један излаз и два лука од 45°.';
$ec_lang['mphl_friction_slope']='Нагиб трења';
$ec_lang['mphl_friction_loss']='Губици услед трења, h<sub>f</sub>';
$ec_lang['mphl_junction_loss']='Мањи (локални) губитак, h<sub>m</sub>';
$ec_lang['mphl_total_loss']='Укупни губитак, h<sub>L</sub>';
$ec_lang['mphl_egl_1']='Низводна EGL';
$ec_lang['mphl_egl_2']='Узводна EGL';
$ec_lang['mphl_hgl_egl_tip']='Овај резултат можда није валидан тамо где цев расте изнад хидрауличне линије напора.';
$ec_lang['mphl_note_1']='<dl><dt>Овај калкулатор не моделира профил цеви између два краја.</dt><dd>Ако HGL падне испод горње ивице цеви у било којој тачки, овај прорачун можда није валидан.</dd><dt>За услов отвореног улаза (пропуст), неопходно је проверити услове контроле улаза.</dt><dd>1. Узводна HGL не може бити нижа од узводне коте нормалног течења (нити нижа од цеви!).</dd><dd>2. Ниво воде на пропусту боље је представити узводном EGL него узводном HGL.</dd><dd>3. Погледајте <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">мој 2-минутни туторијал</a> за једноставна стандардна израчунавања нивоа воде на пропусту помоћу <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a>, бесплатног програма за пропусте Управе за аутопутеве САД (U.S. Federal Highway Administration).</dd><dd>4. Ова страница решава само случај контроле излаза: цев која тече пуна, где ниво воде одређују низводни услови. Пројектовање пропуста подразумева одлуку да ли доминира контрола улаза или контрола излаза, па користите HY-8 кад год је могуће било које од то двоје.</dd></dl>';
// Manning Trapezoid. See mpf_ for missing text.
$ec_lang['mtc_menu']='Манингов трапезни канал';
$ec_lang['mtc_main_title']='Бесплатни онлајн калкулатор трапезног канала по Манинговој формули';
$ec_lang['mtc_main_desc']='Манингова формула равномерног тецања у трапезном каналу при задатом паду и дубини';
$ec_lang['mtc_bottom_width']='Ширина дна, b';
$ec_lang['mtc_side_slope_1']='Нагиб бочне стране 1, z<sub>1</sub> (хориз./верт.)';
$ec_lang['mtc_side_slope_2']='Нагиб бочне стране 2, z<sub>2</sub> (хориз./верт.)';
$ec_lang['mtc_channel_slope']='Пад канала, S';
$ec_lang['mtc_flow_depth']='Дубина тецања, y';
$ec_lang['mtc_bend_angle']='<a target="_blank" href="riprap-bend-angle.png">Угао скретања, β</a><span class="ec-help" title="За димензионисање камените насуте конструкције. Пратите везу за шему."><span class="ec-tip">?</span></span>';
$ec_lang['mtc_sgrock']='<span class="ec-help" title="Густина у односу на воду. Типично ≈ 2,65 за дробљени камен.">Релативна густина камена, sg <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_in']='Пројектована величина камена, D<sub>50</sub>';
$ec_lang['mtc_n_strickler']='n из пројектоване величине камена (метод Strickler)';
// Edited by TGH 2026-09-07
$ec_lang['mtc_n_blodgett']='n из пројектоване величине камена (метод Blodgett)';
$ec_lang['mtc_n_bathurst']='n из пројектоване величине камена (метод Bathurst)';
$ec_lang['mtc_n_pi']='n из пројектоване величине камена (P&I, метод Phillips & Ingersoll)';
$ec_lang['mtc_blodgett_v_bathurst']='Blodgett насупрот Bathurst';
$ec_lang['mtc_pi_range_check']='P&I провера опсега';
$ec_lang['mtc_pi_ok']='d50 у P&I опсегу';
$ec_lang['mtc_pi_ok_tip']='0,28–0,36 ft (Phillips & Ingersoll, 1998)';
$ec_lang['mtc_not_applicable']='Н/П';
$ec_lang['mtc_pi_out_of_range']='Ван опсега';
$ec_lang['mtc_pi_tip']='Екстраполација ван опсега скупа података 0,28–0,36 ft на основу којег је ова једначина изведена — сматрати оквирном провером, а не основом за пројектовање';
$ec_lang['mtc_d50_bottom']='<span class="ec-help" title="По Isbashu (1936) и округу Maricopa, Аризона, САД.">Потребна величина угаоног камена дна, D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z1']='<span class="ec-help" title="По Isbashu (1936) и округу Maricopa, Аризона, САД.">Потребна величина угаоног камена бочне стране 1, D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z2']='<span class="ec-help" title="По Isbashu (1936) и округу Maricopa, Аризона, САД.">Потребна величина угаоног камена бочне стране 2, D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
// Edited by TGH 2026-09-07
$ec_lang['mtc_d50_mra']='<span class="ec-help" title="Према Maynord, Ruff и Abt (1989). У кривини се камен димензионише за брзину у кривини од 4/3 просечне брзине, према California Division of Highways (1970); сопствена вредност Maynord-a од 1,5 важи за природне канале.">Потребна величина угаоног камена, D<sub>50</sub> (Maynord, Ruff и Abt 1989) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_searcy']='Потребна величина угаоног камена, D<sub>50</sub> (Searcy 1967)';
$ec_lang['mtc_vel_ok']='Брзина прихватљива за претпоставке равномерног тецања.';
$ec_lang['mtc_vel_low']='Брзина ниска — ризик таложења наноса.';
$ec_lang['mtc_vel_high']='Брзина је висока и можда није реална; проверите ерозију облоге канала, додатну дубину у луковима и губитак енергије на ширењима или препрекама.';
$ec_lang['mtc_iteration_tip']='Изаберите опцију храпавости (препоручује се B/B за Blodgett–Bathurst) и опцију величине камена (препоручује се Isbash) за аутоматску итерацију до уједначене величине камена за жељени проток. Погледајте напомене испод за пун опис методе. Да бисте прескочили итерацију, унесите сопствену вредност храпавости (пратите везу за смернице) и занемарите величину камена.';
$ec_lang['mtc_note_1']='<dl><dt>Аутоматска итерација пројектовања величине камена и храпавости</dt><dd>Изаберите опцију храпавости (препоручује се B/B за Blodgett–Bathurst) и опцију пројектоване величине камена (препоручује се Isbash). Подесите дубину и фактор сигурности величине камена да бисте достигли жељени проток са уједначеном величином камена. Сваки пут када промените улазну вредност, калкулатор понавља следеће кораке: 1. Храпавост се израчунава из пројектоване величине камена. 2. Вредност храпавости из изабране методе копира се у поље за храпавост. 3. Израчунавају се проток у каналу и потребна величина камена. 4. Пројектована величина камена се подешава. 5. Кораци се понављају док грешка у пројектованој величини камена не постане врло мала.</dd><dt>Основни калкулатор (без итерације)</dt><dd>Унесите жељену вредност храпавости. Занемарите поље за унос пројектоване величине камена.</dd></dl>';
$ec_lang['mtc_note_2_term']='Провера брзине';
$ec_lang['mtc_note_2_def']='Висока брзина подразумева велику специфичну енергију услед расположивог пада. Та енергија може се брзо изгубити на ширењима, луковима или препрекама. Проверите да ли је то прихватљиво за дато место.';
$ec_lang['mtc_solver_no_solution']='Није пронађено решење за дато Q са овим улазним подацима канала.';
// Weir Flow Simple
$ec_lang['ws_main_menu']='Проток преко простог прелива';
$ec_lang['ws_main_title']='Бесплатни онлајн калкулатор протока преко простог ширококрунског прелива';
$ec_lang['ws_main_desc']='Калкулатор протока преко простог ширококрунског прелива';
$ec_lang['ws_weirLength']='Дужина прелива, L';
$ec_lang['ws_headWaterHeight']='<span class="ec-help" title="Енергија по јединици тежине воде — висина водног стуба, а не притисак">Напор, h <span class="ec-tip">?</span></span>';
$ec_lang['ws_weirCoefficient']='Коефицијент прелива, C<sub>w</sub>';
$ec_lang['ws_notes_heading']='Напомене';
$ec_lang['ws_notes_we_term']='Једначина прелива';
// Weir Flow Irregular. See ws_ for missing text.
$ec_lang['wi_menu']='Проток преко прелива неправилног облика круне';
$ec_lang['wi_main_title']='Бесплатни онлајн калкулатор протока преко сегментираног прелива променљиве дубине и неправилног облика круне';
$ec_lang['wi_main_desc']='Калкулатор протока преко прелива неправилног облика круне';
$ec_lang['wi_weirPoints']='Тачке прелива';
$ec_lang['wi_pondingHeight']='Висина успора';
$ec_lang['wi_incrementalFlow']='Прираштајни проток';
$ec_lang['wi_cumulativeFlow']='Кумулативни проток';
$ec_lang['wi_notes_we_def']='q = ако (length = 0) онда 0 иначе ако (slope=0) онда cw*length*d<sub>0</sub><sup>1.5</sup> иначе cw/(2.5*slope) * (d<sub>0</sub><sup>2.5</sup> - d<sub>1</sub><sup>2.5</sup>) где су d<sub>1</sub> и d<sub>0</sub> увек позитивни или нула';
// Orifice Flow
$ec_lang['or_main_menu']='Проток кроз отвор';
$ec_lang['or_main_title']='Бесплатни онлајн калкулатор протока кроз отвор';
$ec_lang['or_main_desc']='Проток кроз отвор — слободан или потопљен';
$ec_lang['or_shape_circular']='Кружни';
$ec_lang['or_shape_rectangular']='Правоугаони';
$ec_lang['or_diameter']='<span class="ec-help" title="Пречник за кружни; висина за правоугаони отвор">Пречник или висина, D <span class="ec-tip">?</span></span>';
$ec_lang['or_width']='<span class="ec-help" title="Само за правоугаоне отворе">Ширина, W <span class="ec-tip">?</span></span>';
$ec_lang['or_invert']='<span class="ec-help" title="Дно отвора">Кота дна отвора <span class="ec-tip">?</span></span>';
$ec_lang['or_hwe']='Кота узводног нивоа воде';
$ec_lang['or_twe']='Кота низводног нивоа воде';
$ec_lang['or_cd']='Коефицијент протока, C<sub>d</sub>';
$ec_lang['or_centroid_elev']='Кота тежишта';
$ec_lang['or_head']='<span class="ec-help" title="Енергија по јединици тежине воде — висина водног стуба, а не притисак">Ефективни напор, h <span class="ec-tip">?</span></span>';
$ec_lang['or_area']='Површина отвора, A';
$ec_lang['or_regime']='Провера режима отвора';
$ec_lang['or_regime_valid']='Слободно истицање';
$ec_lang['or_regime_submerged']='Потопљени отвор';
$ec_lang['or_regime_submerged_tip']='TWE изнад тежишта — режим отвора и даље важи';
$ec_lang['or_regime_warn']='Изван режима отвора';
$ec_lang['or_regime_warn_tip']='Узводни ниво воде испод темена отвора';
$ec_lang['or_regime_twe_above_hwe']='Проверите улазне вредности';
$ec_lang['or_regime_twe_above_hwe_tip']='Низводни ниво (TWE) изнад узводног нивоа (HWE)';
$ec_lang['or_notes_1_term']='Једначина отвора';
$ec_lang['or_notes_1_def']='Q = C<sub>d</sub> × A × √(2gh). За слободно истицање: h = HWE − тежиште. За потопљени проток (TWE изнад дна отвора): h = HWE − TWE.';
$ec_lang['or_notes_2_term']='Режим отвора';
$ec_lang['or_notes_2_def']='Једначине протока кроз отвор важе када је узводни ниво воде изнад темена (врха) отвора. Када је узводни ниво испод темена, користи се једначина прелива.';
$ec_lang['or_notes_3_term']='Коефицијент протока';
$ec_lang['or_notes_3_def']='C<sub>d</sub> се креће од приближно 0,60 до 0,65 за оштроивичне отворе. Заобљени или увучени улази имају друге вредности. Погледајте <a target="_blank" href="https://www.engineeringtoolbox.com/orifice-nozzle-venturi-d_590.html">Engineering Toolbox</a> или HEC-RAS Хидраулички приручник за смернице.';
$ec_lang['or_notes_4_term']='Потопљеност';
$ec_lang['or_notes_4_def']='Када је TWE изнад дна отвора, калкулатор аутоматски примењује једначину потопљеног отвора са h = HWE − TWE. Када је TWE на нивоу дна или испод њега, претпоставља се слободно истицање и h = HWE − тежиште.';
// Micro-Hydro Power
$ec_lang['mhp_main_menu']='Мала хидроелектрана';
$ec_lang['mhp_main_title']='Бесплатни онлајн калкулатор за малу хидроелектрану';
$ec_lang['mhp_main_desc']='Калкулатор излазне снаге мале хидроелектране проточног типа';
$ec_lang['mhp_gross_head']='Бруто пад, H<sub>gross</sub>';
$ec_lang['mhp_diameter']='<span class="ec-help" title="Пречник напорног цевовода (доводне цеви)">Пречник цевовода, D <span class="ec-tip">?</span></span>';
$ec_lang['mhp_efficiency']='Ефикасност постројења, η (0–1)';
$ec_lang['mhp_vel_check']='Провера брзине';
$ec_lang['mhp_hl_check']='Провера губитка напора';
$ec_lang['mhp_hnet']='Нето пад, H<sub>net</sub>';
$ec_lang['mhp_power']='Излазна снага, P';
$ec_lang['mhp_annual_kwh']='P као годишња енергија';
$ec_lang['mhp_vel_low']='Брзина ниска — ризик од таложења наноса и увлачења ваздуха.';
$ec_lang['mhp_vel_high']='Брзина висока — проверите губитке при преласку, расположиву енергију и ризик од водног удара.';
$ec_lang['mhp_vel_ok_short']='У реду';
$ec_lang['mhp_vel_high_short']='Висока';
$ec_lang['mhp_vel_low_short']='Ниска';
$ec_lang['mhp_vel_ok_tip']='Брзина је у ефикасном опсегу за пројектовање цевовода.';
$ec_lang['mhp_hl_ok_tip']='Губитак напора је испод 10% бруто напора. Ова димензија цеви је економична.';
$ec_lang['mhp_hl_warn_tip']='Губитак напора је преко 10% бруто напора. Размотрите већу цев.';
$ec_lang['mhp_hl_bad_tip']='Губитак напора је преко 20% бруто напора. Промените димензије цеви.';
$ec_lang['mhp_notes_1_term']='Губитак напора';
$ec_lang['mhp_notes_1_def']='Укупни губитак h<sub>L</sub> = h<sub>f</sub> + h<sub>m</sub>, где је h<sub>f</sub> = f(L/D)(v²/2g) губитак трењем по Дарси-Вајсбаху, а h<sub>m</sub> = k<sub>m</sub>·v²/2g обухвата улаз, лукове и вентиле. Нето пад H<sub>net</sub> = H<sub>gross</sub> − h<sub>L</sub>.';
$ec_lang['mhp_notes_2_term']='Брзина';
$ec_lang['mhp_notes_2_def']='Проверите да ли је брзина разумна с обзиром на расположиви пад и цену цевовода. Врло ниска брзина може указивати на предимензионисан пречник; врло висока брзина повећава губитке трењем и ризик од водног удара.';
$ec_lang['mhp_notes_3_term']='Циљни губитак напора';
$ec_lang['mhp_notes_3_def']='Губици у цевоводу (доводној цеви) испод 10% бруто пада генерално су економични. Оптималан однос између цене цевовода и изгубљене снаге обично пада око 4–6% тамо где је цена електричне енергије на високом нивоу.';
$ec_lang['mhp_notes_6_term']='Ефикасност';
$ec_lang['mhp_notes_6_def']='Типична ефикасност постројења η износи 0.70 до 0.85 за Pelton и попречне турбине уобичајене у мало-хидро системима. Користите 0.75 као конзервативну прву процену.';
$ec_lang['mhp_notes_7_term']='Годишња енергија';
$ec_lang['mhp_notes_7_def']='Годишња енергија претпоставља непрекидан рад при пуном протоку (8760 сати/годишње). Стварна производња биће нижа услед сезонских варијација протока, застоја ради одржавања и фактора оптерећења.';

// Orifice Drain Time
$ec_lang['odt_main_menu']='Време пражњења базена и резервоара';
$ec_lang['odt_main_title']='Бесплатни онлајн калкулатор времена пражњења базена, акумулације и резервоара (кроз отвор)';
$ec_lang['odt_main_desc']='Време пражњења базена, акумулације или резервоара — излаз кроз отвор, метод конусне запремине';
$ec_lang['odt_h1_elev']='Почетна кота нивоа воде';
$ec_lang['odt_a1']='Почетна површина, A<sub>1</sub>';
$ec_lang['odt_h2_elev']='Завршна кота нивоа воде';
$ec_lang['odt_a0']='Површина на нивоу отвора, A<sub>0</sub>';
$ec_lang['odt_a_ending']='<span class="ec-help" title="Интерполисано из конусног модела на завршној коти">Завршна површина, A<sub>2</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_h2_check']='Провера завршне коте';
$ec_lang['odt_h2_ok']='Завршна кота изнад врха отвора';
$ec_lang['odt_h2_warn']='Завршна кота на нивоу или испод врха отвора';
$ec_lang['odt_h2_warn_tip']='Врх отвора = тежиште + D/2';
$ec_lang['odt_d']='<span class="ec-help" title="Пречник (кружни) или висина (правоугаони)">Пречник отвора, D <span class="ec-tip">?</span></span>';
$ec_lang['odt_w']='<span class="ec-help" title="Само за правоугаоне">Ширина отвора, W <span class="ec-tip">?</span></span>';
$ec_lang['odt_t_sec']='Време пражњења (s)';
$ec_lang['odt_t_min']='Време пражњења (min)';
$ec_lang['odt_t_hr']='Време пражњења (hr)';
$ec_lang['odt_t_day']='Време пражњења (дана)';
$ec_lang['odt_notes_1_term']='Формула';
$ec_lang['odt_notes_1_def']='t = √H<sub>1</sub> / (C<sub>d</sub> A<sub>or</sub> √(2g)) × (2A<sub>x</sub>/5 + 8√(A<sub>x</sub>A<sub>0</sub>)/15 + 16A<sub>0</sub>/15) даје време пражњења од напора H до отвора. Време пражњења = t(H<sub>1</sub>,A<sub>1</sub>,A<sub>0</sub>) − t(H<sub>2</sub>,A<sub>2</sub>,A<sub>0</sub>), где је H<sub>1</sub> = почетна кота − кота отвора, H<sub>2</sub> = завршна кота − кота отвора.';
$ec_lang['odt_notes_2_term']='Метод';
$ec_lang['odt_notes_2_def']='Метод конусне запремине моделује акумулацију или базен као конусни пресек између почетне површине A<sub>1</sub> на почетном нивоу воде и површине A<sub>0</sub> на коти тежишта отвора. A<sub>2</sub>, површина акумулације на завршној коти, интерполише се из A<sub>1</sub> и A<sub>0</sub> помоћу модела конусног пресека. Време пражњења од почетне до завршне коте једнако је укупном времену пражњења од H<sub>1</sub> до отвора умањеном за преостало време пражњења од H<sub>2</sub> до отвора.';
$ec_lang['odt_h1']='<span class="ec-help" title="Почетна кота нивоа воде минус кота тежишта отвора">Почетни напор, H<sub>1</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_q_max']='Максимални проток, Q<sub>max</sub>';
$ec_lang['odt_vol']='Испражњена запремина';
$ec_lang['odt_sketch_start']='Почетак';
$ec_lang['odt_sketch_end']='Крај';
// Contact us.

// Irrigation
// Drip / Sprinkler Application Rate
$ec_lang['ip_se']='Растојање емитера, S<sub>e</sub>';
$ec_lang['ip_sl']='Растојање латерала, S<sub>l</sub>';
$ec_lang['ip_n_e']='Емитери по латерали, n<sub>e</sub>';
$ec_lang['ip_n_l']='Латерале по зони, n<sub>l</sub>';
$ec_lang['ip_d']='Циљна дубина наводњавања, d';
$ec_lang['ip_a_e']='Површина по емитеру, A<sub>e</sub>';
$ec_lang['ip_pr']='Интензитет наводњавања, PR';
$ec_lang['ip_q_lat']='Проток по латерали, Q<sub>lat</sub>';
$ec_lang['ip_q_sys']='Проток зоне, Q<sub>zone</sub>';
$ec_lang['ip_t_run']='Време наводњавања (сати)';
// Canal Seepage / Conveyance Efficiency. Prefix cs_.
$ec_lang['cs_main_menu']='Процеђивање из канала';
$ec_lang['cs_main_title']='Бесплатни онлајн калкулатор губитака процеђивањем из канала и ефикасности транспорта воде';
$ec_lang['cs_main_desc']='Губитак процеђивањем из канала и ефикасност транспорта воде — метода притицаја и отицаја';
$ec_lang['cs_Q_in']='Притицај, Q<sub>in</sub>';
$ec_lang['cs_Q_out']='Отицај, Q<sub>out</sub>';
$ec_lang['cs_L']='Дужина деонице, L';
$ec_lang['cs_Q_loss']='Стопа губитка процеђивањем, Q<sub>loss</sub>';
$ec_lang['cs_loss_check']='Провера мерења';
$ec_lang['cs_pct_loss']='Удео губитка';
$ec_lang['cs_Ec']='Ефикасност транспорта воде, E<sub>c</sub>';
$ec_lang['cs_Ec_check']='Оцена ефикасности';
$ec_lang['cs_Vol_day']='Дневни изгубљени обим воде';
$ec_lang['cs_Vol_year']='Годишњи изгубљени обим воде';
$ec_lang['cs_Q_loss_per_L']='Губитак по јединици дужине, Q<sub>loss</sub>/L';
$ec_lang['cs_water_value']='Вредност воде';
$ec_lang['cs_lining_cost']='Трошак облагања';
$ec_lang['cs_Ec_target']='<span class="ec-help" title="Циљна ефикасност транспорта воде након облагања; удео 0–1">Циљ облагања, E<sub>c,target</sub> <span class="ec-tip">?</span></span>';
$ec_lang['cs_lining_area']='Површина облоге, L × P<sub>w</sub>';
$ec_lang['cs_annual_value_lost']='Годишња изгубљена вредност';
$ec_lang['cs_annual_value_recovered']='Годишња опорављена вредност';
$ec_lang['cs_lining_total_cost']='Укупан трошак облагања';
$ec_lang['cs_payback_years']='<span class="ec-help" title="Прост поврат = укупан трошак облагања ÷ годишња опорављена вредност">Период поврата инвестиције <span class="ec-tip">?</span></span>';
$ec_lang['cs_loss_positive']='Q<sub>in</sub> > Q<sub>out</sub> — процеђивање детектовано';
$ec_lang['cs_loss_zero']='Q<sub>in</sub> = Q<sub>out</sub> — нема мерљивог губитка';
$ec_lang['cs_loss_negative']='Q<sub>out</sub> > Q<sub>in</sub> — проверите мерења';
$ec_lang['cs_Ec_good']='Добро — E<sub>c</sub> ≥ 80%';
$ec_lang['cs_Ec_fair']='Прихватљиво — E<sub>c</sub> 60–80%';
$ec_lang['cs_Ec_poor']='Лоше — E<sub>c</sub> < 60%';
$ec_lang['cs_notes_1_def']='Метода мерења притицаја и отицаја процењује процеђивање мерењем протока на почетку и на крају деонице канала: Q<sub>loss</sub> = Q<sub>in</sub> − Q<sub>out</sub>. Ефикасност транспорта воде E<sub>c</sub> = Q<sub>out</sub> / Q<sub>in</sub>. Годишњи обим претпоставља непрекидан рад са пуним протоком; стварни губитак је мањи за сезонске канале или канале с делимичним протоком.';
$ec_lang['cs_notes_2_term']='Оцене ефикасности';
$ec_lang['cs_notes_2_def']='Типични необложени земљани канали: E<sub>c</sub> = 60–80%. Добро одржавани земљани канали: 75–85%. Бетонски обложени канали: 90–98%. Губици процеђивањем изнад 30% притицаја често оправдавају улагање у облагање. (USBR, FAO)';
$ec_lang['cs_notes_3_term']='Поврат улагања у облагање';
$ec_lang['cs_notes_3_def']='Унесите вредност воде и трошак облагања у било којој доследно коришћеној валути. Површина облоге = дужина деонице × оквашени обим — оквашени обим попречног пресека канала на измереној дубини протока (ширина дна плус оба оквашена нагиба). Годишња опорављена вредност претпоставља да обложени канал непрекидно достиже циљну E<sub>c</sub>. Стварни период поврата биће дужи за сезонске канале или ако облагање не достигне циљну ефикасност.';
$ec_lang['cs_notes_4_def']='USBR <em>Water Measurement Manual</em>, 3. изд. (2001). FAO Irrigation and Drainage Paper 57 (1999).';
// About
$ec_lang['about_main_menu']='О нама';
$ec_lang['install_main_menu']='Инсталирај';
$ec_lang['install_main_title']='Инсталирај EngCalcs';
$ec_lang['install_main_desc']='Додај на уређај за коришћење без интернета';
$ec_lang['install_intro']='EngCalcs је прогресивна веб апликација (PWA). После инсталације, сви калкулатори раде потпуно без интернета — веза са интернетом није потребна.';
$ec_lang['install_android_heading']='Android (Chrome)';
$ec_lang['install_android_steps_html']='<li>Отворите било коју страницу калкулатора у Chrome-у.</li><li>Додирните дугме <strong>⬇ Инсталирај</strong> на горњој траци, или додирните мени прегледача (⋮) и изаберите <strong>Додај на почетни екран</strong>.</li><li>Додирните <strong>Инсталирај</strong> у прозору који се појави.</li><li>EngCalcs се појављује на почетном екрану и ради без интернета.</li>';
$ec_lang['install_now_btn']='⬇ Инсталирај сада';
$ec_lang['install_prompt_unavailable']='Прозор за инсталацију није доступан — уместо тога користите мени прегледача.';
$ec_lang['install_ios_heading']='iOS (Safari)';
$ec_lang['install_ios_steps_html']='<li>Отворите било коју страницу калкулатора у Safari-ју.</li><li>Додирните дугме <strong>Дели</strong> (квадрат са стрелицом нагоре).</li><li>Скролујте надоле и додирните <strong>Додај на почетни екран</strong>.</li><li>Додирните <strong>Додај</strong>. EngCalcs се појављује на почетном екрану.</li>';
$ec_lang['install_ios_note']='На iOS-у, инсталација увек иде преко менија Дели — не постоји аутоматски прозор за инсталацију.';
$ec_lang['install_desktop_heading']='Рачунар (Chrome / Edge)';
// Edited by TGH 2026-09-07
$ec_lang['install_desktop_steps_html']='<li>Отворите било коју страницу калкулатора.</li><li>Кликните на <strong>икону за инсталацију</strong> (⊕ или икона рачунара) у адресној траци прегледача, или отворите мени прегледача и изаберите <strong>Инсталирај EngCalcs…</strong></li><li>Кликните на <strong>Инсталирај</strong>. EngCalcs се отвара као самостални прозор апликације.</li>';
$ec_lang['install_firefox_heading']='Firefox / Остали прегледачи';
$ec_lang['install_firefox_body']='Ако ваш прегледач не нуди опцију инсталације, ништа није изгубљено: користите калкулаторе нормално у прегледачу, а после прве посете странице се аутоматски чувају за коришћење без интернета. Firefox на рачунару је уобичајен случај.';
$ec_lang['install_cached_heading']='Шта се чува у меморији';
$ec_lang['install_cached_body']='Приликом прве инсталације EngCalcs-а, све странице калкулатора и пратећи фајлови (скрипте, стилови) аутоматски се чувају на вашем уређају. После тога, све ради без интернетске везе. Ваш избор језика се памти од последње посете уз интернет.';
$ec_lang['contact_main_menu']='Контакт';
$ec_lang['about_main_title']='О инжењерским калкулаторима HawsEDC';
$ec_lang['about_main_desc']='Мисија, слободни софтвер и доприноси';
// Edited by TGH 2026-09-07
$ec_lang['about_body_html']='<h3>Мисија</h3><p>Инжењерски калкулатори HawsEDC постоје да служе инжењерима и теренским радницима широм света — посебно онима који раде у регионима са недостатком воде, ограниченим ресурсима или недовољном покривеношћу услугама. Ови алати су део шире хуманитарне мисије: рећи сваком човеку, на најпрактичнији и најефикаснији могући начин, <a target="_blank" href="https://tomsthird.blogspot.com/2026/10/why-engineering-calculator-needs-to.html">да је вољен и цењен заувек, да нема ничега чега треба да се боји и да неће упропастити све</a>.</p><p>Калкулатори су средство. Циљ је свет без патње.</p><h3>Слободни софтвер отвореног кода</h3><p>Сав код је објављен под <a target="_blank" href="https://www.gnu.org/licenses/gpl-3.0.html">GNU General Public License v3.0 or later</a> — слободан у смислу слободе. Можете користити, проучавати, мењати и даље дистрибуирати код под истим условима.</p><p>Веб-сајт који га послужује бесплатно је доступан данас и од 2010; ако једног дана то више не буде могуће, софтвер је и даље ваш да га покренете.</p><p>Copyright © 2009–2026 Thomas Gail Haws.</p><h3>Изворни код</h3><p>Пун изворни код јавно је доступан на GitHub-у:</p><p><a target="_blank" href="https://github.com/hawstom/engcalcs">github.com/hawstom/engcalcs</a></p><p>Тамо можете прегледати код, пријавити проблеме или направити fork репозиторијума.</p><h3>Допринос</h3><p>Свака помоћ је добродошла. <a href="contact.php">Контактирајте Tom Haws</a>.</p><ul><li><strong>Преводи:</strong> Предложите боље формулације. Побољшајте или додајте језик.</li><li><strong>Пријаве грешака:</strong> Користите формулар за повратне информације на било којој страници калкулатора, или пријавите проблем на GitHub-у.</li><li><strong>Нови калкулатори:</strong> Идеје за хидротехничке алате који служе теренским радницима и стручњацима за наводњавање су посебно добродошле.</li><li><strong>Хостинг:</strong> Ако можете да поставите огледало ових калкулатора за регион са ограниченом повезаношћу, јавите ми се.</li></ul><h3>Коришћење без интернета</h3><p>Отворите било који калкулатор једном док сте на вези и сви ће наставити да раде кад нисте: ваш прегледач чува цео пакет док радите. Механизам је <strong>прогресивна веб апликација (PWA)</strong>. Након тога сви калкулатори раде без интернета — интернет веза није потребна.</p><p>На Android-у или iOS-у користите опцију „Додај на почетни екран“ у свом прегледачу да бисте инсталирали EngCalcs као апликацију на свом уређају. На рачунару потражите икону за инсталацију у адресној траци свог прегледача.</p><p>Такође можете сачувати сваки појединачни калкулатор помоћу менија прегледача „Сачувај као…“ за повремену употребу без интернета.</p><h3>Контакт</h3><p>Tom Haws, хидраулички инжењер и оснивач ових калкулатора.<br />Користите формулар за повратне информације на било којој страници калкулатора, или приступите изворном коду на <a target="_blank" href="https://github.com/hawstom/engcalcs">GitHub-у</a>.</p>';
$ec_lang['contactSendMessage']='Пошаљите поруку Тому Хоусу';
$ec_lang['contactYourName']='Ваше име:';
$ec_lang['contactYourEmail']='Ваша е-маил адреса:';
$ec_lang['contactSubject']='Предмет:';
$ec_lang['contact_message']='Порука:';
$ec_lang['contactSpamPrefix']='Пет плус један је';
$ec_lang['contactSpamPostfix']='(Молимо вас напишите речима. 1=jedan 2=dva 3=tri 4=četiri 5=pet 6=šest 7=sedam +=plus 5+1=6)';
$ec_lang['contactSubmitButton']='Пошаљи поруку';
$ec_lang['contact_success']='Хвала вам што сте одвојили време да напишете.';
// Rock Chute Design (Robinson, Rice & Kadavy 1998). Prefix rc_.
$ec_lang['rc_main_menu']='Пројектовање Каменог Брзотока (Robinson)';
$ec_lang['rc_main_title']='Бесплатни Онлајн Калкулатор за Пројектовање Каменог Брзотока — Robinson (1998)';
$ec_lang['rc_main_desc']='Димензионисање Каменог Поплочавања за Брзоток — Robinson, Rice & Kadavy (1998)';
$ec_lang['rc_S0']='Пад дна брзотока, S<sub>0</sub>';
$ec_lang['rc_qt']='<span class="ec-help" title="Проток по јединици ширине при улазу у брзоток. За канал са ширином дна B и укупним протоком Q користите q_t = Q / B.">Јединични проток, q<sub>t</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_np']='Порозност каменог поплочавања, n<sub>p</sub>';
$ec_lang['rc_sg']='<span class="ec-help" title="Густина у односу на воду. Типичан дробљени гранит или базалт ≈ 2,65. Опсег по Robinson: 2,54 до 2,82.">Релативна густина камена, sg <span class="ec-tip">?</span></span>';
$ec_lang['rc_SD']='<span class="ec-help" title="Стандардна девијација гранулометријског састава. Уједначен камен ≈ 1,25. Опсег по Robinson: 1,15 до 1,47.">Гранулометрија SD = D<sub>84.1</sub>/D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_yn']='<span class="ec-help" title="Успор (Hp > yn) је пожељан јер смањује ерозију узводно. (USDA)">Нормална дубина у улазном каналу, y<sub>n</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_D50']='<span class="ec-help" title="Јед. 1 (S0 < 0,10) или Јед. 2 (0,10–0,40). Важи: D50 15–278 мм, S0 0,02–0,40. Ван опсега: екстраполација.">Потребна медијанска величина камена, D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_eq_used']='Примењена једначина';
$ec_lang['rc_sg_check']='Провера релативне густине';
$ec_lang['rc_SD_check']='Провера гранулометрије SD';
$ec_lang['rc_sg_ok']   ='sg у важећем опсегу';
$ec_lang['rc_sg_ok_tip']='2,54–2,82 (Robinson)';
$ec_lang['rc_sg_low']  ='sg испод опсега Robinson';
$ec_lang['rc_sg_high'] ='sg изнад опсега Robinson';
$ec_lang['rc_sg_high_tip']='Важећи опсег: 2,54–2,82';
$ec_lang['rc_SD_ok']   ='SD у важећем опсегу';
$ec_lang['rc_SD_ok_tip']='1,15–1,47 (Robinson)';
$ec_lang['rc_SD_low']  ='SD испод опсега Robinson';
$ec_lang['rc_SD_high'] ='SD изнад опсега Robinson';
$ec_lang['rc_SD_high_tip']='Важећи опсег: 1,15–1,47';
$ec_lang['rc_layer']='Дебљина слоја поплочавања (2 × D<sub>50</sub>)';
$ec_lang['rc_crest_radius']='Радијус криве гребена (40 × D<sub>50</sub>)';
$ec_lang['rc_crest_length']='Дужина лука криве гребена';
$ec_lang['rc_apron_length']='<span class="ec-help" title="Потребна за конструктивну подршку камена брзотока. „Минимална доња вода која настаје услед излазне деонице и отпора низводног канала довољна је да обезбеди стабилност поплочавања у излазној деоници.“ (Robinson)">Дужина излазне плоче (15 × D<sub>50</sub>) <span class="ec-tip">?</span></span>';
$ec_lang['rc_n_chute']='Манингов коефицијент храпавости у брзотоку, n';
$ec_lang['rc_Vm']='<span class="ec-help" title="Део qt који тече кроз поре камена. Остатак qs тече по површини. Подразумевана вредност np = 0,45 за угласти дробљени камен.">Брзина кроз камену мантију, V<sub>m</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_qm']='Јединични проток кроз мантију, q<sub>m</sub>';
$ec_lang['rc_qs']='Површински јединични проток, q<sub>s</sub> (q<sub>t</sub> − q<sub>m</sub>)';
$ec_lang['rc_d']='Дубина тока изнад површине поплочавања, d';
$ec_lang['rc_Hp']='<span class="ec-help" title="Успор (Hp > yn) је пожељан јер смањује ерозију узводно. (USDA)">Преливна висина на улазу, H<sub>p</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_ponding_check']='Провера успора на улазу';
$ec_lang['rc_pond_ok']  ='H<sub>p</sub> > y<sub>n</sub> — успор узводно';
$ec_lang['rc_pond_ok_tip']='Успор узводно од улаза у брзоток је пожељан; смањује ерозију узводно. (USDA)';
$ec_lang['rc_pond_warn']='H<sub>p</sub> ≤ y<sub>n</sub> — нема успора — могућа ерозија на улазу';
$ec_lang['rc_pond_warn_tip']='Нема успора узводно од улаза у брзоток; може доћи до ерозије узводно. (USDA)';
$ec_lang['rc_eq1']='Јед. 1 (S<sub>0</sub> < 0,10) — благи пад';
$ec_lang['rc_eq2']='Јед. 2 (0,10 ≤ S<sub>0</sub> ≤ 0,40) — стрми пад';
$ec_lang['rc_eq_warn_low']='S<sub>0</sub> < 0,02 — испод опсега валидације Robinson';
$ec_lang['rc_eq_warn_high']='S<sub>0</sub> > 0,40 — изнад опсега валидације Robinson';
$ec_lang['rc_notes_1_term']='Једначине за димензионисање камена';
$ec_lang['rc_notes_1_def']='Robinson, Rice & Kadavy (1998) развили су две емпиријске једначине за медијанску величину поплочавања D<sub>50</sub> на основу пада брзотока и јединичног протока. Једначина 1 се примењује за благе падове (S<sub>0</sub> < 0,10); Једначина 2 се примењује за стрме падове (0,10 ≤ S<sub>0</sub> ≤ 0,40). Обе једначине захтевају q<sub>t</sub> у m²/s и враћају D<sub>50</sub> у mm. Валидирани опсег је 0,02 ≤ S<sub>0</sub> ≤ 0,40.';
$ec_lang['rc_notes_2_term']='Јединични проток';
$ec_lang['rc_notes_2_def']='q<sub>t</sub> је укупни јединични проток при гребену брзотока (укупни проток по јединици ширине). За канал са ширином дна B и укупним протоком Q приближно q<sub>t</sub> ≈ Q / B, или израчунајте из услова критичне дубине при улазу у брзоток.';
$ec_lang['rc_notes_3_term']='Проток кроз камену мантију';
$ec_lang['rc_notes_3_def']='Део укупног протока пролази кроз поре каменог поплочавања (проток кроз мантију q<sub>m</sub>); остатак тече по површини камена (q<sub>s</sub> = q<sub>t</sub> − q<sub>m</sub>). Дубина тока d рачуна се Манинговом једначином примењеном на површински проток q<sub>s</sub> са коефицијентом храпавости брзотока n. Подразумевана порозност n<sub>p</sub> = 0,45 типична је за угласти дробљени камен.';
$ec_lang['rc_notes_5_term']='Важећи опсег величине камена';
$ec_lang['rc_notes_5_def']='Једначине су развијене за опсег D<sub>50</sub> од 15 мм до 278 мм. Резултати ван овог опсега су екстраполација и треба их користити са додатном инжењерском пажњом.';
$ec_lang['rc_notes_6_term']='Кота излазне плоче';
$ec_lang['rc_notes_6_def']='Кота врха поплочавања у излазној деоници треба да буде на нивоу или испод коте дна низводног канала. Ако је виша, излазни камен ће бити нестабилан.';

$ec_lang['rc_notes_7_def']='Када је нормална дубина у улазном каналу мања од преливне висине (H<sub>p</sub>) потребне за пропуштање q<sub>t</sub>, узводно од улаза у брзоток долази до стешњавања тока или успора. То је генерално прихватљиво — успор смањује брзину и спречава ерозију узводно. Ради провере: користите калкулатор прелива да пронађете H<sub>p</sub> за дате q<sub>t</sub> и ширину гребена, па упоредите са нормалном дубином улазног канала. Ако H<sub>p</sub> премашује нормалну дубину, доћи ће до успора.';
$ec_lang['rc_notes_4_term']='Извор';
$ec_lang['rc_notes_4_def']='Robinson, K.M., Rice, C.E., and Kadavy, K.C. (1998). "<a target="_blank" href="https://www.fs.usda.gov/biology/nsaec/fishxing/fplibrary/Robinson_1998_Design_of_Rock_Chutes.pdf">Design of rock chutes</a>." <em>Transactions of the ASAE</em>, 41(3), 621–626. USDA ARS такође објављује <a target="_blank" href="https://data.nal.usda.gov/dataset/rock-chute-design">Excel табелу</a> засновану на истој методи.';
// Sketch labels
$ec_lang['rc_sketch_filter']          = 'Филтер';
$ec_lang['rc_sketch_top_crest_curve'] = 'Крива гребена';
$ec_lang['rc_sketch_outlet_apron']    = 'Излазна плоча';
$ec_lang['rc_sketch_radius']          = 'полупречник';
// Irrigation Pressure Calculator (branch pipe-network pressure/DU estimate). Prefix ip_.
$ec_lang['ip_main_menu']='Притисак наводњавања';
$ec_lang['ip_main_title']='Бесплатни онлајн калкулатор притиска и уједначености дистрибуције наводњавања';
$ec_lang['ip_main_desc']='Притисак тестне гране и процена уједначености';
$ec_lang['ip_h_supply']='Притисак напајања';
$ec_lang['ip_elev_supply']='Кота напајања, z<sub>supply</sub>';
$ec_lang['ip_q_design']='Пројектни проток емитера, q<sub>design</sub>';
$ec_lang['ip_h_design']='Пројектни притисак емитера';
$ec_lang['ip_x']='<span class="ec-help" title="0,5 за стандардне емитере без компензације притиска; близу 0 за емитере са компензацијом притиска">Експонент протока емитера, x <span class="ec-tip">?</span></span>';
$ec_lang['ip_reach_table_heading']='Путања теста';
$ec_lang['ip_group_reach']='Деоница';
$ec_lang['ip_group_upstream']='Узводно';
$ec_lang['ip_group_downstream']='Низводно';
$ec_lang['ip_group_loss']='Губитак';
$ec_lang['ip_is_lateral']='<span class="ec-help" title="Означено: ова деоница је сегмент тестне латерале, из које појединачни емитери узимају воду. Неозначено: ова деоница је магистрала, која само преноси проток ка латералама ван путање теста.">Лат. <span class="ec-tip">?</span></span>';
$ec_lang['ip_count']='<span class="ec-help" title="Редови латерале: емитери само у овој деоници. Редови магистрале: укупан број емитера на латералама ОСИМ ове, које се одвајају од ове деонице. За деоницу магистрале која се завршава код тестне латерале, ово укључује и све латерале даље низ магистралу иза те тачке, или које деле исти чвор (нпр. латерала на супротној страни) — и њихов проток се такође одваја од исте деонице.">Емитери <span class="ec-tip">?</span></span>';
$ec_lang['ip_length']='L';
$ec_lang['ip_diameter']='D';
$ec_lang['ip_roughness']='e';
$ec_lang['ip_elev_ds']='<span class="ec-help" title="Кота низводног краја ове деонице. Опционо код унутрашњих редова (подразумевано равно / исто као претходни чвор ако се остави празно). Обавезно у последњем реду: та вредност је кота последњег емитера, која директно одређује потребан притисак напајања.">Низв. кота <span class="ec-tip">?</span></span>';
$ec_lang['ip_elev_ds_missing_warn']='Кота последњег емитера (последњи ред) остављена је празна и подразумевана као равна — унесите је ради тачног резултата';
$ec_lang['ip_press']='Прит.';
$ec_lang['ip_hf']='h<sub>f</sub>';
$ec_lang['ip_hm']='h<sub>m</sub>';
$ec_lang['ip_hl']='<span class="ec-help" title="Укупни губитак деонице, h_f + h_m">h<sub>L</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_pressure_warn']='Низак/негативан притисак — проверите услове испод атмосферског притиска';
$ec_lang['ip_pressure_warn_short']='Низак';
$ec_lang['ip_pressure_high']='Локације са високим притиском захтевају редукцију притиска';
$ec_lang['ip_pressure_high_short']='Висок';
$ec_lang['ip_max_head']='Макс. доз. притисак цеви';
$ec_lang['ip_max_head_tip']='Линије чији притисак прелази ову вредност се означавају. Оставите празно да прескочите проверу високог притиска.';
$ec_lang['ip_h_far']='Притисак последњег емитера';
$ec_lang['ip_q_supply']='<span class="ec-help" title="Проток који улази само у моделирану путању теста — за целу зону/систем, погледајте Q_zone у делу Пројектовање примене испод.">Проток напајања путање теста, Q<sub>supply</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_critical']='Проток последњег емитера, q<sub>last</sub>';
$ec_lang['ip_q_avg_lateral']='Просечан проток емитера (тестна латерала), q<sub>avg</sub>';
$ec_lang['ip_dp_avg']='<span class="ec-help" title="Колико виши (или нижи) процењујете да ради типична латерала у поређењу са овом тестном латералом. Тестна латерала је намерно претпостављени најнеповољнији случај, тако да њен сопствени просек потцењује просек на терену — ако се остави на 0, провера уједначености и бројеви пројектовања примене испод користе сопствени (вероватно оптимистички) просек тестне латерале какав јесте.">Проц. Δпритисак, просек наспрам тестне латерале <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_avg_field']='<span class="ec-help" title="q_avg_lateral поново израчунат при притиску сваког реда латерале, увећан за унету разлику притиска изнад — покушај исправке за то што је тестна латерала претпостављени најнеповољнији случај, а не репрезентативан. Улази и у проверу уједначености и у одељак Пројектовање примене испод.">Проц. просечан проток емитера на терену, q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_du_estimate']='<span class="ec-help" title="Израчунати проток последњег емитера подељен процењеним просечним протоком емитера на терену — ово је приближна процена стандардне равномерности расподеле нижег квартила (просек најниже групе ÷ средња вредност популације); заснована је на малом моделираном узорку и корисничкој процени, а не на пуном статистичком узорку са терена. Вредности једнаке или веће од 1 су могуће и исправне: то само значи да је притисак последњег емитера једнак или виши од процењеног просека на терену, па је неки други емитер тачка најнижег притиска. Ово може бити зато што је последњи емитер на нижем терену, или зато што је процена Δпритиска премала.">Провера уједначености, q<sub>last</sub>/q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_worst_case_warn']='Притисак код тестног емитера ≥ притисак напајања. Ово вероватно није најнеповољнији емитер, или би цеви могле бити мање.';
$ec_lang['ip_q_ratio']='<span class="ec-help" title="Ово се разликује од наше приближне процене стандардне мере уједначености.">Проток последњег емитера ÷ пројектни проток, q<sub>last</sub>/q<sub>design</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_no_solution']='Нема решења: потребан притисак напајања премашује унети притисак напајања. Повећајте притисак напајања, смањите потрошњу или користите већу цев.';
$ec_lang['ip_notes_1_def']='Претпоставља притисак код последњег (најудаљенијег) емитера, а затим враћа Енергетску линију уназад ка напајању, деоницу по деоницу, додајући губитке трењем и локалне губитке дуж пута. Кота и брзинска висина се одузимају на сваком чвору да би се пријавио стварни притисак тамо. Претпостављени притисак на далеком крају подешава се (бисекцијом) док се израчунати потребан притисак напајања не поклопи са унетим притиском напајања — исти затворени проблем који решава решавач протока на калкулатору Проток кроз цев по Manningovoj формули, проширен на разгранату мрежу.';
$ec_lang['ip_notes_2_term']='Магистралне наспрам латералних деоница';
$ec_lang['ip_notes_2_def']='Сваки ред представља једну деоницу дуж једне, хидраулички најнеповољније путање (путање теста) од напајања до последњег емитера. Магистрална деоница само преноси проток ка латералама које нису на путањи теста, тако да је њено одузимање проста множина (пројектни проток × укупан број емитера у деоници) — без локалне осетљивости на притисак. Магистрала је заједничка носећа цев, па деоница магистрале која се завршава код тестне латерале мора да укључи не само латерале између сопствених крајева, већ и све латерале даље низ магистралу иза те тачке, или које деле исти чвор (нпр. латерала на супротној страни) — њихов проток пролази кроз ту исту деоницу пре него што се одвоји, без обзира да ли се појављују негде другде у овој табели. Латерална деоница је сегмент саме тестне латерале: проток емитера рачуна се из стварног локалног притиска преко q = k·H<sup>x</sup>, а губитак трењем се умањује Christiansenовим фактором F(n) како би се узело у обзир смањење протока док сваки емитер у деоници узима воду.';
$ec_lang['ip_notes_3_term']='Ограничења';
$ec_lang['ip_notes_3_def']='Моделира један фиксни притисак напајања (без криве пумпе), само једну путању теста (не цело поље), и криву емитера са 2 параметра (поставите експонент близу 0 да бисте приближили емитер са компензацијом притиска). Извештавају се два различита односа уједначености, намерно одвојена: q<sub>last</sub>/q<sub>avg,field</sub> је приближна процена стандардне равномерности расподеле нижег квартила (просек најниже групе ÷ средња вредност популације); али је заснована на малом моделираном узорку и корисничкој процени, а не на стандардном пуном статистичком узорку са терена. Такође, тестна латерала је намерно претпостављени најнеповољнији случај, тако да би њен сирови, неисправљени просек потценио стварни просек на терену и учинио да уједначеност изгледа боље него што јесте; унос Δпритиска постоји управо да би се супротставио тој пристрасности. Вредности уједначености једнаке или веће од 1 су и даље могуће: то само значи да је притисак последњег емитера једнак или виши од процењеног просека на терену, па је неки други емитер тачка најнижег притиска. Ово може бити зато што је последњи емитер на нижем терену, или зато што је процена Δпритиска премала. q<sub>last</sub>/q<sub>design</sub> је другачија провера, која се не тиче уједначености, наспрам произвођачки декларисаног протока — корисна за откривање прекомерно или недовољно притиснутог система у целини, али је то одвојена провера коју треба читати уз број уједначености, пошто пројектни/декларисани проток не зависи од стварног средњег радног притиска система.';
$ec_lang['ip_notes_4_def']='Christiansen, J.E. (1942). “Irrigation by sprinkling.” California Agricultural Experiment Station Bulletin 670. ASAE/ASABE стандарди за пројектовање микронаводњавања користе исти приступ прорачуна губитака трењем за вишеструке изливне тачке.';
$ec_lang['ip_notes_5_term']='Пројектовање примене';
$ec_lang['ip_notes_5_def']='Интензитет наводњавања и проток система/зоне користе процењени просечан проток емитера на терену (q<sub>avg,field</sub> — сопствени просек тестне латерале, исправљен унетом проценом Δпритиска), а не претпостављену вредност: PR = q<sub>avg,field</sub> / A<sub>e</sub>, заснован на исправљеној моделираној вредности. Размак и укупан број латерала/емитера у систему су овде одвојени улази, јер путања теста моделира само једну најнеповољнију грану, а не сваку латералу на терену.';



// --- Branched Pipe Network (bpn_) --- English source ---
$ec_lang['bpn_main_menu']='Разграната цевна мрежа';
$ec_lang['bpn_main_title']='Бесплатни онлајн калкулатор притиска у разгранатој цевној мрежи (без петљи)';
$ec_lang['bpn_main_desc']='Проток и притисак у разгранатој (стаблоликој) цевној мрежи';
// Edited by TGH 2026-09-07
$ec_lang['bpn_h_source_tip']='Статички напор напајања: напор извора при нултом протоку. Ниво воде у резервоару или цистерни изнад коте напајања, или напор пумпе при затвореном вентилу. Додајте тачке напајања 2 и 3 да бисте дефинисали криву пумпе или променљиву криву напајања; алат очитава напор при пројектном протоку.';
$ec_lang['bpn_elev_source']='Кота напајања';
$ec_lang['bpn_q_total']='Укупан проток';
$ec_lang['bpn_q_total_tip']='Укупан проток који напушта извор (збир свих потрошњи у мрежи).';
$ec_lang['bpn_p_min']='Најнижи притисак';
$ec_lang['bpn_p_min_tip']='Најнижи низводни притисак било где у мрежи; критична тачка испоруке.';
$ec_lang['bpn_method']='Метода трења';
$ec_lang['bpn_method_hw']='Hazen-Williams';
$ec_lang['bpn_method_dw']='Darcy-Weisbach';
$ec_lang['bpn_method_manning']='Manning';
$ec_lang['bpn_line_table_heading']='Цевне линије';
$ec_lang['bpn_id_tip']='Назив ове цевне линије. Друге линије је наводе у колони Узводни ID.';
$ec_lang['bpn_upstream']='Узводни ID';
// Edited by TGH 2026-09-07
$ec_lang['bpn_upstream_tip']='ID линије која напаја ову линију. Оставите празно да следи линију непосредно изнад (обичан серијски цевовод). Унесите ID овде да бисте се одвојили од друге линије.';
$ec_lang['bpn_roughness_tip']='Храпавост цеви за изабрани метод трења: Манингов коефицијент n, Hazen-Williams коефицијент C, или висина храпавости e по Darcy-Weisbachu (дужина). Типична глатка пластична цев: n око 0,009, C око 150, e око 0,0015 mm.';
$ec_lang['bpn_demand']='Потрошња';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_tip']='Фиксни проток испоручен на низводном крају ове линије.';
$ec_lang['bpn_demand_mult']='Множилац потрошње';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_mult_tip']='Скалира потрошњу свих линија истовремено, за прорачун вршног часа или будућег раста. Користите 1 за потрошње унете као што јесу.';
$ec_lang['bpn_elev_down']='Низв. кота';
// Edited by TGH 2026-09-07
$ec_lang['bpn_q_line']='Проток линије';
$ec_lang['bpn_q_line_tip']='Укупан проток кроз ову линију: сопствена потрошња плус свака низводна потрошња коју напаја.';
$ec_lang['bpn_p_down']='Низв. прит.';
// Edited by TGH 2026-09-07
// Edited by TGH 2026-09-07
$ec_lang['bpn_p_down_tip']='Манометарски притисак (напор) на низводном чвору ове линије. Негативна вредност (означена) значи притисак испод атмосферског; проверите пројекат.';
$ec_lang['bpn_sketch_heading']='Шема мреже';
$ec_lang['bpn_source_label']='Извор';
$ec_lang['bpn_line_problem']='Ова линија није повезана са извором: упућује на непознат узводни ID, упућује на саму себе, понавља ID који већ користи друга линија или формира петљу. Линије које нису повезане остају нерешене.';
$ec_lang['bpn_bad_id_short']='Лош ID';


$ec_lang['bpn_pressure_warn']='Низак/негативан притисак; проверите услове испод атмосферског притиска';
$ec_lang['bpn_pressure_warn_short']='Низак';
$ec_lang['bpn_notes_1_term']='Серијски подразумевано, гранање по изузетку';
// Edited by TGH 2026-09-07
$ec_lang['bpn_notes_1_def']='Оставите Узводни ID празним и линија прати ону изнад ње; обичан серијски цевовод. Унесите ID узводне линије да бисте се одвојили од ње. Дакле: серијски подразумевано, стабло када вам затреба.';
$ec_lang['bpn_notes_2_term']='Само разгранате мреже, без петљи';
$ec_lang['bpn_notes_2_def']='Свака линија има тачно једну узводну линију (стабло). Овај алат не решава мреже са петљама; за то су потребне итеративне методе (EPANET или слично). Изостављање петљи је оно што овај алат чини једноставним и тачним.';
$ec_lang['bpn_notes_3_term']='Без активних регулатора притиска';
$ec_lang['bpn_notes_3_def']='Можете додати фиксни вентил локалног губитка (k-вредност), али не и вентиле за смањење или одржавање притиска (PRV/PSV). Њихово отворено/затворено стање зависи од протока и притиска, што би захтевало итерацију.';
$ec_lang['bpn_supply2_q']='Проток напајања 2';
$ec_lang['bpn_supply2_h']='Напор напајања 2';
$ec_lang['bpn_supply3_q']='Проток напајања 3';
$ec_lang['bpn_supply3_h']='Напор напајања 3';
$ec_lang['bpn_supply_pt_tip']='Опционе тачке 2 и 3 криве напајања. Унесите проток и напор за сваку да бисте моделирали пумпу, или било који извор чији напор опада како испоручује више; алат очитава напор при пројектном протоку. Тачка 1 изнад је статички напор при нултом протоку. Оставите 2 и 3 празним за константан напор резервоара.';
$ec_lang['bpn_h_supply']='Напор напајања';
$ec_lang['bpn_h_supply_tip']='Напор извора при пројектном протоку, очитан са криве напајања. Једнак унетом напору извора када је крива равна (резервоар).';
$ec_lang['bpn_supply1_h']='Статички напор напајања';
$ec_lang['lpn_main_menu']='Водоводна мрежа';
$ec_lang['lpn_main_title']='Бесплатно онлајн моделовање водоводне мреже са EPANET решавачем';
$ec_lang['lpn_main_desc']='Анализа водоводне мреже: нацртајте прстенасту цевну мрежу или увезите EPANET датотеке';
$ec_lang['lpn_title_units']='{units} јединице';
$ec_lang['lpn_tool_select']='Избор';
$ec_lang['lpn_tool_add_junction']='Чвор';
$ec_lang['lpn_tool_add_reservoir']='Резервоар';
// A TANK is a separate asset from a reservoir (ROADMAP Task 248, 2026-08-14), not a
// reservoir with a level typed into it. A reservoir never runs down; a tank does. A
// steady-state solve cannot tell them apart, which is exactly why the two need different
// names on screen -- the difference is in what happens next, not in this instant.
$ec_lang['lpn_tool_add_tank']='Тенк';
$ec_lang['lpn_tool_add_pipe']='Цев';
$ec_lang['lpn_tool_add_pump']='Пумпа';
// A VALVE is a LINK, like a pipe and a pump -- it sits in the line between two nodes, not on a
// node (ROADMAP Task 248 phase 2, 2026-08-14). Four types are offered and the page names each one
// by what it does as well as by the abbreviation an engineer already knows, because the letters
// alone teach nobody and the words alone are longer than a modeller wants to read every time.
$ec_lang['lpn_tool_add_valve']='Вентил';
$ec_lang['lpn_tool_add_text']='Текст';
// Junction and Pipe (Task 719): Tom's WaterCAD command, a junction, a pipe, a junction, a pipe, until Escape.
$ec_lang['lpn_tool_add_chain']='Ланац чворова и цеви';
$ec_lang['lpn_tool_vertices']='Тачке прегиба';
// ---- CUSTOMERS: metered demands, lumped at the nearest node (ROADMAP Task 247) ----
// **THE FEATURE IS CALLED CUSTOMER AND NOTHING A PERSON READS SAYS METER** (Tom, 2026-09-18:
// *"This feature's name is Customer"*, and *"we are changing 'Meter' to 'Customer' all over in
// the interface"*). The key names still say meter and that is deliberate: renaming 26 translated
// files buys nothing a reader can see. A Customer is OURS -- EPANET has no such object, so there
// is no industry term to defer to. Everything hydraulic in these strings is EPANET's own word all
// the same -- demand, junction, pipe -- because inventing language an engineer does not recognise
// has been struck here three times. "Station along the pipe" is the survey word for a distance
// measured along a route, which is what it is.
$ec_lang['lpn_tool_add_meter']='Потрошач';
$ec_lang['lpn_tool_add_meter_tip']='Одредите тачку потрошача, а затим његову везу: веза или чвор. Потрошња коју задате потрошачу додаје се чвору на ближем крају те везе.';
$ec_lang['lpn_mode_add_meter']='Потрошач: одредите где се потрошач налази, а затим изаберите цев или чвор који га опслужује. Или притисните Esc да откажете.';
$ec_lang['lpn_pane_tab_customers']='Потрошачи';
// The Shape table (Task 779). Closed is a polygon's closure, not a pipe's or valve's status, so it
// is a key of its own and not lpn_field_closed: many languages use different words for the two.
// Points is the column of the Shape's points, "Shape S1, point 2" in lpn_snap_shape_point.
$ec_lang['lpn_pane_tab_shapes']='Фигуре';
$ec_lang['lpn_pane_shape_closed']='Затворена';
$ec_lang['lpn_pane_shape_points']='Тачке';
$ec_lang['lpn_customer_heading']='Потрошач {id}';
// ROADMAP Task 247. lpn_field_account and lpn_field_account_tip were DELETED 2026-09-19 (Tom:
// "Didn't I say to trash Account number since they can just make a Custom property for that or
// anything else?" and "Since Customer is a pseudo-node, what if we provide existing properties like
// Description and Tag instead of Account number? Then we aren't inventing something, and we incur no
// language debt."). A customer now carries lpn_field_desc and lpn_field_tag, the two identity
// strings every node and link already uses. Do not re-add an account key: a utility that wants a
// field of its own name makes a custom property.
$ec_lang['lpn_field_meter_demand']='Потрошња по услузи';
$ec_lang['lpn_field_meter_count']='Број услуга';
$ec_lang['lpn_field_meter_total']='Укупна потрошња';
$ec_lang['lpn_field_meter_total_tip']='Укупно додато чвору наведеном испод.';
$ec_lang['lpn_field_meter_pipe']='Повезани елемент';
$ec_lang['lpn_field_meter_pipe_suggest']='Најближи елемент је {id}. Упишите његов ID овде да бисте овог потрошача прикључили на њега.';
// Task 247, Tom, 2026-09-25: a service connected exactly to a node reads as a node, never as a
// pipe at station 0 or 100. Shown in place of lpn_field_meter_pipe/station/offset, never beside
// them (renderCustomerFields()).
$ec_lang['lpn_field_meter_node']='Прикључено на';
$ec_lang['lpn_field_meter_node_tip']='Чвор на који је овај потрошач прикључен. Превуците прикључну тачку на цев да бисте га уместо тога опслужили са станице дуж те цеви.';
$ec_lang['lpn_meter_pipe_unknown']='Ништа у овом пројекту се не зове {id}, па је потрошач остављен тамо где је био.';
// ROADMAP Task 247. A customer's demand follows a pattern exactly as a junction's does, so the
// heading is the junction's own whole label reused and only the tip is new: what it says that the
// junction's does not is that the number the pattern multiplies is the TOTAL, count included.
$ec_lang['lpn_meter_pattern_unknown']='Ниједан образац у овом пројекту се не зове {id}, па је потрошач остављен какав је био.';
$ec_lang['lpn_meter_placed']='Потрошач {id} је додат. Унесите његов опис и потрошњу у табели Потрошачи, или га изаберите у режиму Избор да отворите оквир његових својстава.';
$ec_lang['lpn_field_meter_pipe_tip']='Елемент на који се прикључује услуга овог потрошача. Упишите ID другог елемента овде или у табели Потрошачи да бисте га променили, или превуците прикључну тачку на други елемент.';
$ec_lang['lpn_field_meter_station']='Стационажа дуж цеви (%)';
$ec_lang['lpn_field_meter_station_tip']='Колико далеко дуж цеви се услуга прикључује, изражено као проценат цеви од њеног првог чвора до другог. 0 је на једном крају, а 100 на другом. Кружић на цеви ради исто то показивачем.';
$ec_lang['lpn_field_meter_offset']='Померај од цеви';
$ec_lang['lpn_field_meter_offset_tip']='Позитивна вредност је десно од цеви гледано од њеног првог чвора ка другом. Уписивање вредности овде може преместити потрошача на другу страну магистрале, и увек поставља услужну линију управно на магистралу.';
$ec_lang['lpn_field_meter_lumped']='Додато чвору';
$ec_lang['lpn_field_meter_lumped_tip']='Најближи чвор; потрошње овог потрошача се додају тамо.';
$ec_lang['lpn_node_customers']='Потрошње потрошача';
$ec_lang['lpn_node_customers_tip']='Списак потрошача додатих на овом чвору (јер је он био најближи). Потрошње потрошача се додају осталим потрошњама наведеним овде. Потрошач се уређује тамо где стоји на мапи или у табели Потрошачи.';
$ec_lang['lpn_node_customers_sum']='{total} {unit} од потрошача ({n})';
$ec_lang['lpn_customer_detached']='⚠ Овај потрошач није повезан са цеви, па његова потрошња није у резултатима. Обришите га, или нацртајте цев и преместите потрошача на њу.';
$ec_lang['lpn_customer_fixed_head']='⚠ Ближи крај те цеви има фиксну водену површину, па ова потрошња не утиче на прорачун.';
$ec_lang['lpn_customer_node_inactive']='Овај потрошач је придружен чвору који је неактиван у овом сценарију, па његова потрошња није део прорачуна.';
$ec_lang['lpn_customer_detached_count']='Потрошачи који нису повезани са цеви ({n}). Њихова потрошња није урачуната.';
$ec_lang['lpn_meter_pick_pipe']='Сада изаберите цев или чвор који опслужује овог потрошача. Потрошач остаје тамо где сте га поставили. Притисните Esc да откажете.';
$ec_lang['lpn_inp_export_flat_customers']='EPANET датотека нема потрошаче. Потрошња потрошача у овом пројекту ({n}) улази у датотеку као ред потрошње на чвору коме је сваки од њих додељен, а сваки ред се именује тагом потрошача. Оно што датотека не може да сачува јесте сам потрошач: где стоји, која цев га опслужује, где дуж те цеви се услуга прикључује, и колико услуга један потрошач представља. Ваша сопствена пројектна датотека чува све то.';

$ec_lang['lpn_area_hint_window_start']='Одредите један угао прозора.';
$ec_lang['lpn_area_hint_window_go']='Одредите супротан угао да завршите.';
$ec_lang['lpn_area_hint_lasso_start']='Одредите тачку да започнете обрис.';
$ec_lang['lpn_area_hint_lasso_go']='Померајте да нацртате обрис. Одредите последњу тачку да завршите.';
$ec_lang['lpn_area_hint_polygon_start']='Одредите први угао полигонске површине. Двоструки клик да завршите.';
$ec_lang['lpn_area_hint_polygon_go']='Одредите сваки угао. Двоструки клик на последњем да завршите.';
// Tom, 2026-09-08, his own sentence: *"Hold Shift during selection to preserve the existing
// selection set and toggle (add/remove) affected assets."* Reworded so "toggle" needs no gloss.
$ec_lang['lpn_area_hint_shift']='Држите Shift док бирате да наставите са постојећим избором, додајући или уклањајући (пребацујући) оно што бирате.';
// On a finger a window or a lasso is press, drag, lift (Tom, 2026-09-08); the polygon keeps its
// taps and its own two sentences above.
$ec_lang['lpn_area_hint_touch_start']='Притисните на мапу и превуците око онога што желите, а затим подигните прст.';
$ec_lang['lpn_area_hint_touch_go']='Превуците око онога што желите, а затим подигните прст да завршите.';
// The bubble's own dismissal (Tom, 2026-09-08: *"we better make the area help bubble
// dismissable with a 'Show this' checkbox"*). His words, unchanged. The way back is the
// Settings row below, because a checkbox that hides the box it sits in cannot undo itself.
$ec_lang['lpn_area_hint_show']='Прикажи ово';
$ec_lang['lpn_multi_title']='{n} изабрано';
$ec_lang['lpn_multi_varies']='Разноврсно';
$ec_lang['lpn_multi_applied']='Постављено {prop} на {n}.';
$ec_lang['lpn_multi_no_fields']='Ово нема ништа што може заједно да се подеси овде.';
$ec_lang['lpn_pane_pasted']='Налепљене ћелије ({n}). Ћелије које нису промењене ({skipped}).';
// Added after "This network has none of these yet." on an empty table, which is where a paste lands.
$ec_lang['lpn_pane_paste_here']='Изаберите ову област и налепите редове из табеларног прорачуна да их додате.';
// Asked before a paste as plain text (Ctrl+Shift+V, the one paste that can change IDs) would change the ID of {n} rows
// that already exist; the buttons are Paste and Cancel. Tom asked it to say what will happen (2026-12-21).
$ec_lang['lpn_pane_paste_ids_differ']='ID-јеви које ово лепљење мења ({n}). Кликните на Налепи да преименујете те редове. Кликните на Откажи да ништа не мењате.';
// A paste that would add rows is refused whole when any row fails. {reasons} is one or more of the
// Row sentences below, each naming the row of the pasted block, counted from 1.
$ec_lang['lpn_pane_paste_refused']='Ништа није налепљено. {reasons}';
$ec_lang['lpn_pane_paste_more']='Редова са проблемима који нису приказани овде: {n}.';
$ec_lang['lpn_pane_paste_no_id']='Ред {row}: новом реду је потребан ID.';
$ec_lang['lpn_pane_paste_bad_id']='Ред {row}: ID {id} садржи размак или наводник.';
$ec_lang['lpn_pane_paste_id_taken']='Ред {row}: ID {id} је већ у употреби.';
$ec_lang['lpn_pane_paste_id_twice']='Ред {row}: ID {id} се у овом лепљењу користи двапут.';
// {first} and {second} are the project's two coordinate names, such as Latitude and Longitude.
$ec_lang['lpn_pane_paste_no_position']='Ред {row}: новом чвору су потребна оба поља, {first} и {second}.';
$ec_lang['lpn_pane_paste_no_ends']='Ред {row}: новој вези су потребна и Од чвор и До чвор.';
$ec_lang['lpn_pane_paste_no_node']='Ред {row}: чвор {id} још не постоји. Прво налепите чворове, а затим везе.';
$ec_lang['lpn_pane_paste_same_ends']='Ред {row}: Од и До су исти чвор.';
// {text} is what was pasted and {col} is the column heading, with its unit, such as Diameter (in).
$ec_lang['lpn_pane_paste_bad_cell']='Ред {row}: {text} није важећи {col}.';
// A new Text's position, the same rule paste-creates-rows gives a new node ({first}/{second} are
// the project's two coordinate names).
$ec_lang['lpn_pane_paste_text_no_position']='Ред {row}: новом Тексту су потребна оба поља, {first} и {second}.';
// {id} is what the Text table's own Attached to cell named.
$ec_lang['lpn_pane_paste_no_anchor']='Ред {row}: {id} још није ни чвор ни цев у овој мрежи. Прво налепите то, а затим овај текст.';
$ec_lang['lpn_pane_paste_customer_no_position']='Ред {row}: новом Потрошачу су потребна оба поља, {first} и {second}.';
$ec_lang['lpn_pane_paste_shape_no_points']='Ред {row}: новој Фигури су потребне њене Тачке.';
// {pair} is the Points heading's own pair in this project's axis words: X/Y, N/E or Lat/Lon.
$ec_lang['lpn_pane_paste_shape_bad_points']='Ред {row}: {text} није списак тачака. Сваку тачку напишите као {pair}, са тачком (.) као децималним знаком, а тачке раздвојите са |.';
$ec_lang['lpn_pane_paste_shape_closed_few']='Ред {row}: затворена Фигура захтева најмање три тачке.';
$ec_lang['lpn_pane_paste_no_customer_ref']='Ред {row}: новом Потрошачу је потребна повезана цев или чвор.';
$ec_lang['lpn_pane_paste_no_pipe']='Ред {row}: цев {id} још не постоји. Прво налепите своје цеви, а затим своје потрошаче.';
$ec_lang['lpn_pane_paste_no_customer_node']='Ред {row}: чвор {id} још не постоји. Прво налепите своје чворове, а затим своје потрошаче.';
$ec_lang['lpn_pane_paste_customer_node_no_pipe']='Ред {row}: чвор {id} нема цев на коју би се потрошач прикачио.';
$ec_lang['lpn_pane_filled']='Попуњене надоле ћелије ({n}). Ћелије које нису промењене ({skipped}).';
$ec_lang['lpn_pane_filldown']='Попуни надоле';
$ec_lang['lpn_pane_delete_element']='Обриши елемент';
$ec_lang['lpn_pane_delete_elements']='Обриши елементе';
$ec_lang['lpn_pane_fill_none']='Ништа у овом избору не може се попунити надоле.';
$ec_lang['lpn_pane_ctrlenter_filled']='Попуњене ћелије ({n}). Ћелије које нису промењене ({skipped}).';
$ec_lang['lpn_pane_hide_col']='Сакриј ову колону';
$ec_lang['lpn_pane_hide_cols']='Сакриј ове колоне';
$ec_lang['lpn_pane_show_all_cols']='Прикажи све колоне';
$ec_lang['lpn_pane_sort_asc']='Сортирај растуће';
$ec_lang['lpn_pane_sort_desc']='Сортирај опадајуће';
$ec_lang['lpn_pane_manage_cols']='Управљај колонама…';
$ec_lang['lpn_pane_manage_cols_title']='Управљај колонама';
$ec_lang['lpn_pane_manage_cols_show']='Прикажи';
$ec_lang['lpn_pane_manage_cols_up']='Помери горе';
$ec_lang['lpn_pane_manage_cols_down']='Помери доле';
$ec_lang['lpn_pane_manage_cols_top']='Помери на почетак';
$ec_lang['lpn_pane_manage_cols_bottom']='Помери на крај';
$ec_lang['lpn_pane_manage_cols_width']='Ширина (em)';
$ec_lang['lpn_pane_width_tip']='Ширине колона се чувају у овом прегледачу, а не у пројекту. Двоструки клик на разделник колоне враћа подразумевану ширину.';
$ec_lang['lpn_pane_colmenu_tip']='Сакриј или управљај колонама';
$ec_lang['lpn_tool_area_window']='Изабери прозор';
$ec_lang['lpn_tool_area_lasso']='Изабери ласо';
$ec_lang['lpn_tool_area_polygon']='Изабери полигон';
$ec_lang['lpn_tool_delete']='Обриши';
$ec_lang['lpn_tool_zoom_extent']='Уклопи у приказ';
$ec_lang['lpn_tool_zoom_selection']='Увећај на избор';
$ec_lang['lpn_tool_zoom_window']='Увећај подручје';
$ec_lang['lpn_zoom_in']='Увећај';
$ec_lang['lpn_zoom_out']='Умањи';
$ec_lang['lpn_field_text_bold']='Подебљан текст';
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
$ec_lang['lpn_field_text_anchor']='Прикачено на';
$ec_lang['lpn_field_text_align']='Хоризонтално поравнање';
$ec_lang['lpn_field_text_align_left']='Лево';
$ec_lang['lpn_field_text_align_center']='Средина';
$ec_lang['lpn_field_text_align_right']='Десно';
$ec_lang['lpn_field_text_valign']='Вертикално поравнање';
$ec_lang['lpn_field_text_valign_top']='Горе';
$ec_lang['lpn_field_text_valign_middle']='Средина';
$ec_lang['lpn_field_text_valign_bottom']='Доле';
$ec_lang['lpn_field_text_rotation']='Угао (степени)';
$ec_lang['lpn_field_text_match_pipe']='Окрени под угао најближе везе';
$ec_lang['lpn_field_text_flip']='Заокрени за 180°';
// A Text object may follow a junction, reservoir or tank, or a station along a pipe, pump or
// valve (Task 502). This row names what it is following. OUR VOCABULARY: the element is a Text.
$ec_lang['lpn_field_text_attached']='Прикачено за';
// **THE TIP CARRIES THE MISSING ROWS** (Tom, 2026-09-08: *"in its properties, there are no
// alignment selectors. An old text does have alignment selectors."*). A Text placed near a node or
// a pipe follows it, and an attached Text is not offered the two alignment rows (his own 2026-08-18
// ruling: the leader decides). Nothing said so, so two Texts that look alike offered different
// controls; this row already states the attachment, so it is where the consequence belongs.
$ec_lang['lpn_field_text_attached_tip']='Овај текст је постављен довољно близу елемента да га прати, па се помера заједно с њим и има водилицу. Текст на водилици преузима хоризонтално и вертикално поравнање од стране на којој се налази, због чега та два реда нису понуђена док је прикачен.';
// **A JUNCTION'S OWN EMITTER, THE ROW THAT WAS MISSING** (Task 191; Tom, 2026-09-08: *"emitter
// coeff. ... should be under Node properties."*). EPANET states the coefficient per junction and
// the exponent once for the whole model, which is why only the second had a control.
// runtime: units appended -- the page writes the flow and pressure unit tokens after the label, so
// the value names no unit itself.
$ec_lang['lpn_field_emitter']='Коефицијент емитера';
$ec_lang['lpn_field_emitter_tip']='Додатни истицај који зависи од притиска, за прскалицу, отворени излаз или моделовано цурење. Проток који ослобађа једнак је овом коефицијенту помноженом притиском степенованим на изложилац емитера, који се поставља једном за целу мрежу под Подешавања, Прорачун, Хидраулика. Оставите празно на обичном чвору.';
$ec_lang['lpn_field_elev']='Кота';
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
$ec_lang['lpn_field_head']='Напор';
// 'head' is a documented trap term in glossary.json (anatomical head; pressure). The tip says
// outright that it is a height and not a pressure, which is the exact confusion the glossary's
// avoid list guards against.
$ec_lang['lpn_field_head_tip']='Ниво водене површине у резервоару, изражен као висина, а не као притисак. Оставите празно да водена површина буде на коти резервоара.';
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
$ec_lang['lpn_field_tank_base_elev']='Кота дна';
$ec_lang['lpn_field_tank_base_elev_tip']='Кота дна тенка, од које се мере дубина воде и запремина. Ако се остави празно, дно је на коти терена.';
$ec_lang['lpn_tank_ground_elev_tip']='Кота терена на месту тенка. Притисак у тенку мери се од ове коте, као у чвору.';
$ec_lang['lpn_field_tank_level']='Почетна дубина';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_level_tip']='Дубина воде у тенку, мерена навише од дна тенка.';
$ec_lang['lpn_field_tank_minlevel']='Најмања дубина воде';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_minlevel_tip']='Минимална дозвољена дубина, мерена навише од дна тенка.';
$ec_lang['lpn_field_tank_maxlevel']='Највећа дубина воде';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_maxlevel_tip']='Максимална дозвољена дубина, мерена навише од дна тенка.';
$ec_lang['lpn_field_tank_diameter']='Пречник тенка';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_diameter_tip']='Важи за вертикални цилиндар. Изражава се у истим јединицама као кота, а не у јединицама пречника цеви. Она одређује колико воде одређена дубина садржи.';
// 'head' is a documented trap term in glossary.json. This tip names it as a level, which is the
// same guard lpn_field_head_tip carries for the reservoir.
// Edited by TGH 2026-09-07
$ec_lang['lpn_tank_head_tip']='Кота водене површине у тенку: кота дна плус дубина воде.';
$ec_lang['lpn_close']='Затвори';
// The corner buttons beside every standing box's X (Task 441). Each is an icon-only button, so the
// value is its name: the hover tip and the screen reader's label at once. Auto-hide is a toggle and
// says its state through aria-pressed, so one wording serves both states (AutoCAD's own word).
$ec_lang['lpn_dock_left']='Прикачи лево од мапе';
$ec_lang['lpn_dock_right']='Прикачи десно од мапе';
$ec_lang['lpn_dock_float']='Плутајуће';
$ec_lang['lpn_dock_autohide']='Аутоматско скривање';
// The property popup's own name, in its drag bar (Tom, 2026-09-08: *"maybe the right title is
// 'Properties'"*). It names the BOX, not the element in it: lpn_popup_title below the bar carries
// the element's id and its rename box, and the two are read one under the other.
$ec_lang['lpn_popup_boxtitle']='Својства';
// What a docked Properties box says while nothing is selected: it stays in its dock (Tom, 2026-10-07).
$ec_lang['lpn_popup_none']='Ништа није изабрано. Изаберите елемент на мапи да бисте видели његова својства.';
$ec_lang['lpn_empty_hint']='Користите Датотека, Нови пројекат да отворите пример. Или почните додавањем резервоара, чвора и цеви из траке алата.';
// ROADMAP Task 647, Tom 2026-09-13: a project with elements, none of which the current view can
// see, reads exactly like a lost project unless something says otherwise. Shown in a centred
// overlay on the map (see #lpn_offscreen_notice in Looped-Network.php), paired with a "Zoom to
// fit" button that reuses lpn_tool_zoom_extent rather than a second copy of that string.
$ec_lang['lpn_offscreen_intact']='Ваша мрежа је нетакнута.';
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
$ec_lang['lpn_examples_welcome']='Добродошли у моделирање водоводне мреже, са EPANET решавачем';
$ec_lang['lpn_examples_heading']='Отворите копију примера';
$ec_lang['lpn_examples_sub']='Сваки пример се отвара као копија. Измените је и сачувајте, или отворите нову копију да почнете изнова.';
$ec_lang['lpn_examples_open']='Отвори';
$ec_lang['lpn_examples_menu']='Отвори пример…';
$ec_lang['lpn_examples_blank']='Или почните овде';
// The SAME exit, worded for the other way in, is lpn_close (Task 699 merged its own 'Close' key
// into it). Opened from File the user already has work on screen, so "start with a blank map"
// reads as "discard it" and they do not dare press the only button that leaves (Tom, 2026-08-17:
// "I can't back out of the gallery... I am forced to open an example"). Closing never touches a
// project either way.
$ec_lang['lpn_examples_size']='Чворова: {nodes}, веза: {links}';
$ec_lang['lpn_examples_failed']='Примери нису могли да се учитају. Користите Датотека, Нови пројекат да бисте почели цртеж.';
$ec_lang['lpn_examples_loading']='Учитавање примера…';
// Two new Help rows (Tom, 2026-08-14). "Fix something" is a VERB, which is the point: it invites
// the small correction people actually send -- a wrong word, a bad number -- rather than sounding
// like a request for money or code, which is what "Contribute" reads as to most visitors. It opens
// contact.php, the same place the old page-bottom invitation went.
$ec_lang['lpn_help_fix']='Поправи нешто';
$ec_lang['lpn_help_notes']='Напомене на овој страници';
$ec_lang['lpn_guide_about_heading']='О овом калкулатору';
$ec_lang['lpn_guide_group_from']='Из менија {menu}';
$ec_lang['lpn_guide_menu_named']='Мени {menu}';
// **THE NEW BOX, TASK 745** (Tom, 2026-09-29: reorganize Help into three groups, with a new
// "Tables and Hotkeys" box gathering all table help and all keyboard shortcuts). One key names
// both the Help row and the box's own title bar, the same pattern lpn_help_notes already carries
// for the Notes box.
$ec_lang['lpn_help_hotkeys']='Табеле и пречице';
// **THE USER GUIDE** (Tom, 2026-10-06: "Maybe items 2 and 3 combined into a simple User Manual or
// whatever the 2026 thing is?"; Ida's design). Names both the Help row and the box's title bar. It
// replaces lpn_help_hotkeys and the Help > Toolbar fly-out (lpn_help_icons, which still heads the
// box's Toolbar section).
$ec_lang['lpn_help_manual']='Водич';
// The Guide's contents rail, its search, its Boxes section and the "?" in every box's title bar.
$ec_lang['lpn_guide_contents']='Садржај';
$ec_lang['lpn_guide_rail_hide']='Сакриј садржај';
$ec_lang['lpn_guide_rail_show']='Прикажи садржај';
$ec_lang['lpn_guide_search']='Претражи водич';
$ec_lang['lpn_guide_boxes_heading']='Оквири';
$ec_lang['lpn_guide_boxes_intro']='Сваки оквир се може померати, мењати му се величина, прикачити лево или десно од мапе, или затворити. Знак ? у наслову оквира отвара његову помоћ.';
// Tom's own wording, 2026-10-07 (his typo "to not" corrected). Below lpn_guide_boxes_intro.
$ec_lang['lpn_guide_boxes_autohide']='Када показивач напусти оквир, оквир без фокуса се сакрива после кратког одлагања. Оквир са фокусом се сакрива када кликнете ван њега, притиснете Esc или тастером Tab напустите оквир док је показивач на другом месту.';
$ec_lang['lpn_guide_box_help']='Помоћ за овај оквир';
// A Boxes entry whose box shares its name with a section of the Guide ("Screenshot"), in the Guide
// only, so its Contents list does not show one word twice. Keep {box} as it is.
$ec_lang['lpn_guide_box_named']='Оквир {box}';
// Above the Toolbar rows, shown only while some are dimmed (on a phone, or Calculate while
// Recalculate automatically is on): a grey name otherwise reads as a disabled button.
$ec_lang['lpn_guide_dimmed']='Пригушен назив је дугме које је тренутно сакривено на траци алата.';
// One entry in the Guide's Boxes section for each box, shown by the "?" in its title bar. Fire flow,
// Critical assets, and Demand scaling carry theirs in lpn_ff_intro and the keys that follow it.
$ec_lang['lpn_guide_text_popup']='Приказује својства изабраног елемента, или више изабраних елемената. Оквир се отвара поред избора или тамо где је последњи пут премештен. Измењена вредност одмах мења мрежу, а ознака елемента на мапи и панел Табеле се ажурирају заједно с њом. Израчунати резултати приказани су као редови само за читање и не могу се уређивати.';
$ec_lang['lpn_guide_text_find_popup']='Проналази елементе који испуњавају услов, на пример сваку цев мању од 8 in или сваки чвор испод 40 psi, и може једном операцијом променити једно својство на свима њима. Користите га да проверите модел пре решавања (недостајућа кота, пречник унет у погрешној јединици), да наведете проблематична места после решавања (низак притисак, велика брзина) и да једном исправком обухватите много елемената.\n\nЛиста Шта претражити, Својство, Услов и Вредност граде један услов и записују га као ред текста у пољу Упит. Ред се може уређивати и непосредно, а листе га прате. Упит који листе не могу да изразе, на пример два услова спојена са ИЛИ, сакрива листе док се не кликне на дугме Користи контроле уместо тога. Да бисте претраживали, притисните Enter у пољу Упит или кликните на дугме Пронађи.';
$ec_lang['lpn_guide_text_settings_box']='Садржи подешавања отвореног пројекта и овог прегледача, распоређена по одељцима. Изаберите Вода, Подешавања да га отворите. Два дугмета, Врати подразумеване вредности и Почни изнова, враћају их на почетно стање. Оквир је претражив: упишите једну или више речи у Претражи подешавања да бисте навели само подешавања која помињу све њих. Положај и величина овог оквира чувају се само у овом прегледачу.';
$ec_lang['lpn_guide_text_library_box']='Садржи обрасце, криве, типове цеви, листе фитинга, контроле и правила пројекта, сваки у свом одељку. Изаберите Вода, Библиотеке да га отворите. Елемент упућује на образац, криву, тип цеви или листу фитинга преко ID-а те ставке, а ставка се овде прави, уређује и брише. Све се чува са пројектом, а Поништи поништава измену направљену овде. Положај и величина оквира чувају се само у овом прегледачу.';
$ec_lang['lpn_guide_text_energy_box']='Приказује потрошњу енергије, вршну снагу и трошак сваке пумпе током последње симулације током продуженог периода, користећи ефикасност сваке пумпе и цену енергије постављену у Подешавања, Енергија. Потребно је Укупно време рада у Подешавањима и решена мрежа. Не мења мрежу.';
$ec_lang['lpn_guide_text_contour_box']='Управља контурним приказом који се црта на мапи према својству чвора изабраном у пољу Обој чворове према, у шеми боја изабраној у Подешавањима, Визуелизација, Боје чворова: попуна и њена непровидност, докле боја допире од сваке цеви, и интервал и ознаке изолинија. Када је изабрано Без боје, нема својства које би се приказало, па се ништа не црта. Прикажи графикон црта или сакрива приказ и не мења ниједно друго подешавање; боје чворова остају какве јесу. Мења само приказ, не и мрежу.';
$ec_lang['lpn_guide_text_scncmp_box']='Решава сваки сценарио означен у Менаџеру сценарија, све њих осим ако ознаке нису уклоњене, са копије цртежа, и за сваки у табели наводи број сопствених вредности, множилац потрошње, укупно време рада, хидраулички временски корак, најнижи притисак и највећу брзину. Изаберите Вода, Извештаји, Поређење сценарија да га отворите. Поређење почиње када се оквир отвори и поново после сваке измене док је отворен.\n\nНе мења пројекат, а отворени сценарио остаје какав је био.';
$ec_lang['lpn_guide_text_rptbox']='Приказује текстуални извештај који је написао EPANET решавач за последњу симулацију током продуженог периода, укључујући упозорења и сажетак мреже. Свака нова симулација током продуженог периода замењује га; решавање у једном тренутку не замењује, а измена оставља претходни извештај на месту.';
$ec_lang['lpn_guide_text_status_box']='Наводи по редоследу времена сваку промену током последње симулације током продуженог периода: отварање или затварање пумпе, вентила или цеви, тенк који почиње да се пуни или празни или постаје пун или празан, и сваки временски корак који није у потпуности конвергирао. Наводе се само промене, не сваки временски корак.';
$ec_lang['lpn_guide_text_full_box']='Наводи сваки чвор и сваку везу у сваком извештајном временском кораку, у јединицама приказаним у панелу Табеле. Без симулације током продуженог периода приказује тренутно решење у једном тренутку. Преузимање, копирање или штампање обухвата сваки временски корак, а табела приказује по један.';
$ec_lang['lpn_guide_text_calib_box']='Упоређује датотеку терених мерења са израчунатим резултатима на истим локацијама и у исто време, по једну датотеку за сваки параметар. Датотека се држи само за текућу сесију и не чува се са пројектом.';
$ec_lang['lpn_guide_text_hotkeys_popup']='Водич. Његови одељци су Коришћење водича, Трака алата, Менији, Мапа, Снимак екрана, Табеле, Оквири, О овом калкулатору и Напомене о овој страници. Трака алата и Менији наводе свако дугме траке алата и сваки ред менија са његовом пречицом на тастатури, Оквири имају ставку за сваки оквир, а остали одељци описују шта страница ради. Избором реда приказује се где се та контрола налази; никада је не покреће. Притисните Ctrl+K да претражујете, или / док водич има фокус. Ctrl+K не претражује док је питање отворено.';
// The Find and replace chapter beyond its opening paragraphs, in the Guide's Boxes section
// (Tom, 2026-10-07). Each _def is HTML: keep the tags. A query inside <code> runs as written in
// English on a page in any language; translate it with the words the Find box shows in your
// language, or leave it in English. Asset IDs (60, 247, 330) and the numbers are measured on Net1
// and Net3 by dev/lpn-spike/user-guide-find-harness.js: never change them in translation.
$ec_lang['lpn_guide_find_query_term']='Језик упита';
$ec_lang['lpn_guide_find_query_def']='<table class="lpn-notes-table"><tbody><tr><td><code>Scope.Property condition value</code></td><td>Један услов. Опсег је Све, Чвор, Резервоар, Тенк, Цев, Пумпа, Вентил, Текст, Потрошач или Извор. Својство је свака ставка у листи <strong>Својство</strong> за тај опсег.</td></tr><tr><td>Услови</td><td>једнако, веће од, мање од, садржи, n највиших, n најнижих и празно. Садржи важи само за текст. У n највиших и n најнижих, n је број, као у 5 највиших. Са самим словом n, као у <code>Pipe.Velocity n highest</code>, или са празним пољем <strong>Вредност</strong>, наводи се 10 елемената. Празно проналази елементе који немају вредност за то својство. Повезаност има четири услова и не узима вредност.</td></tr><tr><td>Вредности</td><td>Број се уноси без јединице, у јединици приказаној у оквиру <strong>Својства</strong> и у панелу <strong>Табеле</strong>: 40, а не 40 psi. Текст, укључујући ID, пише се под једноструким или двоструким наводницима: <code>\'60\'</code>.</td></tr><tr><td>И, ИЛИ и заграде</td><td>И се израчунава пре ИЛИ, а заграде групишу услове. NOT није доступан.</td></tr><tr><td>Писање</td><td>Велика и мала слова се не разликују. Енглеске речи прихватају се у сваком језику, па упит копиран из овог водича ради на страници на било ком језику.</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_examples_term']='Примери на Net3';
$ec_lang['lpn_guide_find_examples_def']='<p>Отворите пример Net3 да бисте их пратили. Притисак је у psi, а брзина у ft/s.</p><table class="lpn-notes-table"><tbody><tr><td><code>Everything.ID equal to \'60\'</code></td><td>Чвор 60 и цев 60. Чвор и цев могу имати исти ID, па претрага по ID под „Све“ може вратити више елемената.</td></tr><tr><td><code>Junction.Pressure below 40</code></td><td>Чворови 10, 40, 50, 20 и 153, најнижи притисак први. Чвор 10 је на -0,6 psi, негативном притиску који захтева преглед.</td></tr><tr><td><code>Pipe.Velocity 5 highest</code></td><td>Цеви 60, 125, 329, 123 и 149, највећа брзина прва. Цев 60 носи 9,3 ft/s.</td></tr><tr><td><code>Junction.Pressure below 20 OR Pipe.Velocity above 5</code></td><td>Чворови 10, 20, 40 и 50, и цеви 60, 125 и 329: ниски притисци и велике брзине на једној листи.</td></tr><tr><td><code>Junction.Pressure below 40 AND Junction.Elevation above 100</code></td><td>Чворови 10, 20, 40 и 50, ниски притисци на високом терену. Оба услова морају важити за исту врсту елемента: <code>Junction.Pressure below 40 AND Pipe.Velocity above 3</code> не поклапа ништа, јер ниједан елемент није истовремено чвор и цев.</td></tr><tr><td><code>Pipe.Closed equal to \'closed\'</code></td><td>Цев 330, једина цев која је затворена у датотеци Net3.</td></tr><tr><td><code>Junction.Connectivity no open path to a source</code></td><td>Ништа, када је датотека онаква каква се дистрибуира. Са затвореном цеви 247 (видите Замени и Поништи), чворови 215, 217, 219 и 225: чворови које би лом на цеви 247 оставио без снабдевања. Понављање овога за сваку цев је анализа критичности.</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_results_term']='Резултати, избор и Табеле';
$ec_lang['lpn_guide_find_results_def']='<p>Подударни елементи су наведени испод дугмета <strong>Пронађи</strong>. Веће од и n највиших наводе највећу вредност прву, мање од и n најнижих најмању вредност прву, а остали услови наводе по пронађеној вредности, па по ID. Упит са И или ИЛИ наводи чворове, па везе, сваки по ID. Једно подударање одмах се приказује на мапи. Изаберите ред да центрирате мапу на тај елемент. Ако ништа није изабрано, елемент се и бира; ако јесте, елемент се истиче, а избор се не мења. Shift+клик или Ctrl+клик на ред додаје га у избор или га уклања. <strong>Пронађи</strong> сам по себи не бира сва подударања.</p><p>Дугме <strong>Филтер у тренутној табели</strong> примењује исти упит на панел <strong>Табеле</strong>. Свака табела на коју се упит односи приказује само подударне редове, са упитом и бројем редова изнад њих. Да бисте на мапи изабрали сва подударања, изаберите те редове и из менија десног клика изаберите <strong>Изабери на мапи</strong>. Филтер табеле се не чува са пројектом и престаје поновним учитавањем странице. Ред измењен тако да се више не подудара остаје у табели, пригушен и означен знаком упозорења, све док се дугме <strong>Филтер у тренутној табели</strong> поново не притисне.</p>';
$ec_lang['lpn_guide_find_replace_term']='Замени и Поништи';
$ec_lang['lpn_guide_find_replace_def']='<p>Део оквира <strong>Промени оно што је пронађено</strong> уписује једно својство на сваки елемент који је упит пронашао. Изаберите својство у листи <strong>Својство за промену</strong>, унесите нову вредност у поље <strong>Нова вредност</strong> у приказаној јединици и кликните на дугме <strong>Замени</strong>. Оквир затим наводи колико би елемената било промењено, не рачунајући оне који већ имају нову вредност. Кликните на дугме <strong>Промени их</strong> да примените промену, или <strong>Откажи</strong>. Једно <strong>Поништи</strong> враћа читаву замену.</p><p>Пример на Net1: <code>Pipe.Diameter below 10</code> проналази цеви 31, 122, 113 и 121. Изаберите <strong>Пречник</strong>, унесите 10 и кликните на <strong>Замени</strong>; оквир приказује „Променити 4 елемента?“. Кликните на <strong>Промени их</strong> да свих четири цеви подесите на 10 in. Једно <strong>Поништи</strong> враћа их на 6 и 8 in.</p><p>Пример на Net3: <code>Pipe.ID equal to \'247\'</code> проналази цев 247. Изаберите <strong>Затворено</strong> у листи <strong>Својство за промену</strong>, изаберите <strong>Затворено</strong> поново у листи <strong>Нова вредност</strong>, па кликните на <strong>Замени</strong>, а затим на <strong>Промени их</strong>, да затворите цев за пример повезаности изнад. <strong>Поништи</strong> је поново отвара.</p><p>Радња <strong>Замени</strong> захтева једну врсту елемента, па под „Све“ прво изаберите врсту елемента у листи <strong>Шта претражити</strong>. У сценарију који није Основа, замена се чува у том сценарију, као што би се чувала иста измена у оквиру <strong>Својства</strong>. Тамо где су доступне Mapbox коте, <strong>Кота</strong> се може заменити из DEM (Mapbox) уместо уписане вредности.</p>';
$ec_lang['lpn_guide_find_notes_def']='<ul><li>Вредности се упоређују пуном прецизношћу, а наводе на четири децимале. Једнако ретко одговара израчунатом резултату; користите веће од и мање од.</li><li>Притисак, напор, проток, брзина и остали резултати су они из последњег прорачуна. Са искљученим подешавањем <strong>Аутоматски израчунавај</strong>, описују мрежу какава је била при последњем <strong>Израчунај</strong>.</li><li>Веће од и мање од на тексту користе речнички редослед, а бројеви бројчани: на Net1, <code>Junction.ID above \'20\'</code> проналази чворове 21, 22, 23, 31 и 32.</li><li>Под „<strong>Све</strong>“ нуде се само ID, <strong>Опис</strong>, <strong>Таг</strong> и <strong>Повезаност</strong>. Изаберите врсту елемента у листи <strong>Шта претражити</strong> да видите целу листу њених својстава.</li><li>Ставка Текст нема ID. <strong>Претражи</strong> је по њеним речима, као у <code>Text.Text contains \'pump\'</code>.</li><li>Четири услова за <strong>Повезаност</strong> код чвора су нема веза на чвору, нема отворених веза на чвору, нема путање веза до извора и нема отворене путање до извора. Извор је резервоар или тенк.</li></ul>';
// The Scenarios chapter, in the entry for the Scenario manager box (Task 785). Written from the code of
// feat/bentley-interop and held by dev/lpn-spike/user-guide-scenarios-harness.js. The box's own help
// (lpn_sm_help, Tom's wording of 2026-10-16) comes first in the entry; nothing here restates or
// contradicts it. Terms follow the Find and replace chapter's pattern.
$ec_lang['lpn_guide_scn_use_term']='Чему служи сценарио';
$ec_lang['lpn_guide_scn_use_def']='<p>Сценарији чувају много пројеката, погледа или ситуација у истом пројекту, као што су просечан дан, максималан дан, часовни врхунац, слика за извештај, цевовод ван погона или предложена замена. Мрежа се црта једном, у сценарију Основа. Сваки други сценарио садржи само своје сопствене вредности, то јест вредности које се разликују од сценарија од кога наслеђује, а све остало чита из тог сценарија. Измена у Основи стога стиже до сваког сценарија који ту вредност није заменио.</p><p>Нови пројекат почиње са шест готових сценарија: 1. Тест протока: Статички, 2. Тест протока: Средњи, 3. Тест протока: Максимални, 4. Просечан дан, 5. Максималан дан и 6. Часовни врхунац. То су обични сценарији који се могу преименовати, мењати и брисати. Сваки почиње са једном сопственом вредношћу, својим множиоцем потрошње: 1 за тестове протока и Просечан дан, 2 за Максималан дан и 3 за Часовни врхунац. Множиоци су привремене вредности које треба заменити вредностима за систем који се моделира. Пројекат отворен из датотеке, укључујући сваки пример, или увезен из EPANET датотеке има само Основу.</p><p>Противпожарни проток проверава се у оквиру <strong>Анализа противпожарног протока…</strong>, који испитује сваки чвор или изабране чворове. Максималан дан је сценарио који је обично отворен када се она покрене.</p>';
$ec_lang['lpn_guide_scn_open_term']='Отворени сценарио';
$ec_lang['lpn_guide_scn_open_def']='<p>Дугме <strong>Сценарио</strong> у траци стања испод мапе именује отворени сценарио и броји његове сопствене вредности, као у Сценарио: Основа | <strong>Бр. својих вредности</strong>: 0. Кликните на њега, или изаберите <strong>Вода</strong>, <strong>Сценарији</strong>, да промените сценарио или да додате, копирате, преименујете или обришете један. Сваки сценарио у листи приказује број својих сопствених вредности у загради, а ознака потврде је код отвореног. Ред <strong>Менаџер сценарија</strong> отвара стабло сценарија и алтернатива, или само листу сценарија док је означен <strong>Основни режим</strong>.</p><p>Цртеж, ознаке, <strong>Својства</strong>, <strong>Табеле</strong> и резултати припадају отвореном сценарију, а страница решава само отворени сценарио. <strong>Поређење сценарија</strong>, описано у својој ставци, решава остале са копија. Отворени сценарио чува се са пројектом.</p>';
$ec_lang['lpn_guide_scn_marks_term']='Где се виде сопствене вредности';
$ec_lang['lpn_guide_scn_marks_def']='<p>На мапи, елемент који има сопствену вредност у отвореном сценарију обележен је ћилибарским прстеном, а елемент који наслеђује сопствену вредност од родитељског сценарија или алтернативе обележен је испрекиданим сивим прстеном. За потрошњу, пречник, храпавост, коефицијент локалног (минорног) губитка и дужину, прстен се појављује само док <strong>Подешавања</strong>, <strong>Визуелизација</strong>, <strong>Ознаке чворова</strong> или <strong>Ознаке веза</strong> приказују ту вредност на мапи; сопствена вредност било ког другог својства увек има свој прстен. У <strong>Табеле</strong>, ћелија која садржи вредност постављену отвореним сценаријем има са леве стране пуну тачку и стрелицу описане испод, и оне раде као у <strong>Својства</strong>. Њена напомена приказује алтернативу која је садржи, као у Физичка алт.: Већи цевовод. <strong>Прикажи сценарије</strong>, у менију ћелије табеле, наводи сваки елемент једном за сваки сценарио.</p><p>Сваки ред у <strong>Својства</strong> који сценарио може заменити има ознаку са леве стране. Пуна тачка значи да отворени сценарио замењује вредност; кликните на њу да уклоните сопствену вредност. Стрелица изнад пуне тачке помера сопствену вредност навише: кликните на њу и, после потврде која наводи где вредност иде, она се овде уклања и уписује у родитељски сценарио. Празна тачка значи да је вредност наслеђена; кликните на њу да приказану вредност учините сопственом. Троугао значи да сценарији испод овог замењују вредност; кликните на њега да уклоните њихове сопствене вредности, после потврде. Испод замењеног реда је оно што Уклони враћа, као у Уклањање враћа 18 in, вредност у Основи. Оквир <strong>Подешавања</strong> има само пуну тачку и троугао, јер је уписивање вредности тамо оно што прави сопствену вредност.</p><p>Да сакријете прстенове, уклоните ознаку са <strong>Прикажи ознаке сопствених вредности на мапи</strong> у <strong>Подешавања</strong>, <strong>Страница</strong>, или изаберите <strong>Мапа</strong>, <strong>Чиста мапа</strong>. Оба се чувају у овом прегледачу, а не у пројекту. <strong>Табеле</strong> означавају сопствене вредности у сваком случају.</p>';
$ec_lang['lpn_guide_scn_make_term']='Прављење и уклањање сопствених вредности';
$ec_lang['lpn_guide_scn_make_def']='<p>Када је отворен други сценарио осим Основе, измена вредности коју сценарији могу заменити чува се као сопствена вредност у отвореном сценарију, ма како била направљена: уписивањем у оквиру <strong>Својства</strong>, уређивањем ћелије у панелу <strong>Табеле</strong>, <strong>Замени</strong> у <strong>Пронађи и замени</strong>, превлачењем чвора или уписивањем његових координата, <strong>Промени врсту</strong> (нова врста је сопствена вредност) или <strong>Налепи својства на избор</strong>. Подешавање уписано у оквиру <strong>Подешавања</strong> чува се као сопствена вредност када сценарији могу заменити то подешавање. Основа се не мења. У Основи те исте измене мењају саму мрежу и стижу до сваког сценарија који вредност није заменио.</p><p><strong>Обриши</strong> делује другачије. У сценарију, <strong>Обриши</strong> не уклања елемент који постоји у Основи. Он елемент чини неактивним у отвореном сценарију, а када је елемент чвор, чини неактивним и његове цеви, и порука то наводи. Елемент је и даље на цртежу и у осталим сценаријима. Елемент нацртан док је сценарио отворен неактиван је у Основи и активан у том сценарију, а <strong>Обриши</strong> у том сценарију га уклања. Брисање елемента у Основи брише и његове сопствене вредности у сваком сценарију, после питања које их броји. Фигура следи исто правило као елемент. Потрошачи не припадају ниједном сценарију и бришу се у потпуности.</p><p>Ред <strong>Менаџер сопствених вредности</strong> у листи <strong>Сценарији</strong> отвара списак свих сопствених вредности отвореног сценарија по категорији, сваку поред наслеђене вредности коју замењује. Графикон временског низа на мапи који је сценарио отворио, померио или променио је ред за себе. Означите редове и кликните <strong>Уклони изабране сопствене вредности</strong>, кликните <strong>Уклони сопствену вредност</strong> у једном реду, или кликните <strong>Уклони све сопствене вредности</strong>. Свака вредност се затим враћа на наслеђену, а <strong>Поништи</strong> је враћа. Изаберите ID у листи да одете на елемент на мапи. Тачка у оквиру <strong>Својства</strong> и ред <strong>Уклони сопствену вредност</strong> у менију ћелије <strong>Табеле</strong> уклањају једну по једну сопствену вредност.</p>';
$ec_lang['lpn_guide_scn_scope_term']='Шта сценарио може, а шта не може да замени';
$ec_lang['lpn_guide_scn_scope_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>Својства</strong></td><td>Свако својство чвора или везе осим оних наведених испод, укључујући његов положај, да ли је активан и његову врсту (<strong>Промени врсту</strong>). Текст може заменити своје речи, положај, величину, поравнање, подебљање, угао и да ли је приказан. Фигура може заменити да ли је приказана. Прилагођено својство увек се може заменити. Својства су распоређена у категорије <strong>Физичко</strong>, <strong>Потрошња</strong>, <strong>Активна топологија</strong>, <strong>Почетна подешавања</strong>, <strong>Састојак</strong>, <strong>Противпожарни проток</strong>, <strong>Трошак енергије</strong>, <strong>Прилагођене особине</strong>, Текст, <strong>Презентација</strong> и <strong>Прорачун</strong>.</td></tr><tr><td><strong>Подешавања</strong></td><td>Подешавања сачувана са пројектом, осим оних наведених испод: опције прорачуна (на пример множилац потрошње, укупно време рада, хидраулички временски корак и метода трења), подразумевани образац потрошње, вредности које добијају нови елементи и подешавања презентације (величине, боје, ознаке, изолиније, приказ мапе и графикони временских низова на мапи).</td></tr><tr><td><strong>Исто у сваком сценарију</strong></td><td>ID, <strong>Опис</strong> и <strong>Таг</strong> елемента; крајњи чворови и прегиби везе; Потрошачи и тачке Фигуре; јединице и координатни систем; и садржај <strong>Библиотеке</strong> (обрасци, криве, типови цеви, листе фитинга, а контроле и правила у сваком скупу контрола). Измена било чега од тога мења сваки сценарио. Сценарио може упутити елемент на другу криву, тип цеви, листу фитинга или образац, и може изабрати други скуп контрола, али не може променити шта је у њима.</td></tr></tbody></table>';
$ec_lang['lpn_guide_scn_example_term']='Пример на Net1';
$ec_lang['lpn_guide_scn_example_def']='<p>Отворите пример Net1. Поређење испод наводи и сопствене сценарије примера, Максималан дан, Часовни врхунац, и њихову децу са ломом цевовода, који се овде не користе. Изаберите <strong>Вода</strong>, <strong>Сценарији</strong>, <strong>Нови сценарио…</strong>, упишите Већи цевовод и кликните <strong>У реду</strong>. Изаберите Цев 10 на мапи и упишите 24 за <strong>Пречник</strong> у оквиру <strong>Својства</strong>; Основа има 18 in., што се приказује испод поља као Основни сценарио: 18. Изаберите Основа у листи <strong>Сценарији</strong>, поново изаберите <strong>Нови сценарио…</strong>, упишите Максималан дан 1.8 и упишите 1.8 за <strong>Множилац потрошње</strong> у <strong>Подешавања</strong>, <strong>Прорачун</strong>, <strong>Хидраулика</strong>. Затим изаберите <strong>Вода</strong>, <strong>Извештаји</strong>, <strong>Поређење сценарија</strong>.</p><table class="lpn-notes-table"><tbody><tr><td></td><td></td><td></td><td colspan="3"><strong>Најнижи притисак</strong></td><td colspan="3"><strong>Највећа брзина</strong></td></tr><tr><td><strong>Сценарио</strong></td><td><strong>Бр. својих вредности</strong></td><td><strong>Множилац потрошње</strong></td><td><strong>Чвор</strong></td><td><strong>Притисак (psi)</strong></td><td><strong>Време (hr)</strong></td><td><strong>Веза</strong></td><td><strong>Брзина (ft/sec)</strong></td><td><strong>Време (hr)</strong></td></tr><tr><td>Основа</td><td>0</td><td>1</td><td>N32</td><td>108</td><td>14:00</td><td>L11</td><td>2.76</td><td>16:00</td></tr><tr><td>Већи цевовод</td><td>1</td><td>1</td><td>N32</td><td>109</td><td>14:00</td><td>L11</td><td>2.87</td><td>16:00</td></tr><tr><td>Максималан дан 1.8</td><td>1</td><td>1.8</td><td>N32</td><td>15.78</td><td>9:00</td><td>L10</td><td>3.49</td><td>9:00</td></tr></tbody></table><p>Укупно време рада је 24:00 у свима, па су најнижи притисак и највећа брзина екстреми током дана, у приказано време. Већи цевовод повећава најнижи притисак за око 1 psi. Множилац 1.8 спушта га на 15.78 psi у 9:00, а највећа брзина прелази на Цев 10. Сваки сценарио направљен овде садржи једну сопствену вредност, а Основа задржава своје вредности.</p>';
$ec_lang['lpn_guide_scn_notes_term']='На шта треба обратити пажњу';
$ec_lang['lpn_guide_scn_notes_def']='<ul><li>Сопствена вредност једнака наслеђеној и даље је сопствена вредност. Она се броји, а <strong>Менаџер сопствених вредности</strong> је означава са (исто).</li><li><strong>Основни режим</strong> је подешавање за овај прегледач, а не за пројекат. Онемогућен је за пројекат чије сценарије и алтернативе не може да прикаже. Алтернативе и <strong>Менаџер сценарија</strong> описани су под Како раде сценарији и алтернативе и Како управљати сценаријима, на врху ове ставке.</li><li><strong>Поништи</strong> чува 20 корака. Сваки корак враћа сценарије и отворени сценарио заједно са цртежом, па се додавање, преименовање и брисање сценарија може поништити.</li><li>Извоз EPANET датотеке записује само отворени сценарио, са вредностима и положајима чворова које тај сценарио чита. Сами сценарији се бележе само у пројектној датотеци.</li></ul>';
// The Scenario comparison chapter beyond its opening paragraphs (lpn_guide_text_scncmp_box), copied into
// the box's entry by renderGuideBoxes() from <template id="lpn_guide_more_lpn_scncmp_box">. Task 785.
$ec_lang['lpn_guide_cmp_cols_term']='Шта табела садржи';
$ec_lang['lpn_guide_cmp_cols_def']='<table class="lpn-notes-table"><tbody><tr><td>Сценарио</td><td>Назив сценарија. Отворени сценарио је означен са (тренутно отворен).</td></tr><tr><td><strong>Бр. својих вредности</strong></td><td>Сопствене вредности самог сценарија, пребројане као у листи <strong>Сценарији</strong>. Опција прорачуна као што је множилац потрошње броји се као једна, а сопствена вредност једнака наслеђеној се броји.</td></tr><tr><td><strong>Множилац потрошње</strong>, <strong>Укупно време рада</strong>, <strong>Хидраулички временски корак</strong></td><td>Вредности под којима је сценарио решен, његове сопствене или оне пројекта. Сценарио у устаљеном стању за временски корак приказује цртицу.</td></tr><tr><td><strong>Најнижи притисак</strong>: <strong>Чвор</strong>, <strong>Притисак</strong>, <strong>Време (hr)</strong></td><td>Најнижи притисак у чвору, у три колоне: ID чвора, притисак и време када се јавља. Резервоари и тенкови су изостављени јер сваки има фиксни напор.</td></tr><tr><td><strong>Највећа брзина</strong>: Веза, <strong>Брзина</strong>, <strong>Време (hr)</strong></td><td>Највећа брзина у цеви или вентилу, у три колоне: ID везе, брзина и време када се јавља. Пумпе су изостављене.</td></tr></tbody></table>';
$ec_lang['lpn_guide_cmp_run_term']='Сценарији у устаљеном стању и проширеног периода';
$ec_lang['lpn_guide_cmp_run_def']='<p>Сценарио чије је <strong>Укупно време рада</strong> веће од 0 прорачунава се за цео период преко EPANET решавача. Његов најнижи притисак и највећа брзина су екстреми током сваког временског корака, свака приказана са својим временом. Сценарио чије је <strong>Укупно време рада</strong> 0 решава се у једном тренутку. Укупно време рада је једна од опција које сценарио може заменити, па једна табела може садржати обе врсте.</p>';
$ec_lang['lpn_guide_cmp_notes_def']='<ul><li>Сценарио који се не може решити приказује разлог уместо своја два резултата, на пример да чвор нема пут до извора пошто је цев постала неактивна. Остали сценарији се и даље решавају. Сценарио који није конвергирао приказује своје последње резултате и поруку.</li><li>Блок изнад табеле, <strong>Исто у сваком сценарију</strong>, наводи методу трења, јединице, тачност и највећи број покушаја. Подешавање које се разликује међу сценаријима изостављено је из блока.</li><li>Не постоји праг за пролаз или пад. Читајте бројеве у односу на пројектне критеријуме система који се моделира.</li><li>Пример дат у ставци <strong>Менаџер сценарија</strong> упоређује сценарије на Net1.</li></ul>';
// The Libraries chapter, in the entry for the Libraries box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_library_box">. Written from the code and held by
// dev/lpn-spike/user-guide-library-harness.js.
$ec_lang['lpn_guide_lib_kinds_term']='Шта садржи сваки одељак';
$ec_lang['lpn_guide_lib_kinds_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>Обрасци</strong></td><td>Листа множилаца која се понавља колико траје прорачун, један множилац за сваки временски корак образца. Нови образац има 24 множиоца вредности 1. Налепљивање колоне из табеларног прорачуна попуњава поље <strong>Умношци</strong>. Подразумевани образац потрошње означен је са (подразумевано) и бира се у <strong>Подешавања</strong>, <strong>Прорачун</strong>, <strong>Хидраулика</strong>.</td></tr><tr><td><strong>Криве</strong></td><td>Четири врсте, бирају се као <strong>Врста криве</strong>: <strong>Напор пумпе</strong>, <strong>Ефикасност пумпе</strong>, <strong>Запремина тенка</strong> и <strong>Губитак напора вентила</strong>. Тачке се уписују у мрежу која прихвата налепљену колону из табеларног прорачуна или линије копиране из EPANET датотеке. Крива напора пумпе са једном тачком или са три тачке које почињу при нултом протоку се уклапа, а ред <strong>Једначина</strong> показује то уклапање; једна тачка се чита као пројектна тачка, са напором при нултом протоку од 1.33334 пута њен напор и највећим протоком од 2 пута њен проток, како је EPANET чита. Свака друга крива напора пумпе, и свака од осталих врста, спаја своје тачке правим линијама. Пумпа или вентил наводи своју криву у оквиру <strong>Својства</strong>, где последња опција у листи кривих, <strong>Уреди криве…</strong>, отвара овај одељак.</td></tr><tr><td><strong>Типови цеви</strong></td><td>Дефиниција пречника, храпавости и коефицијената реакције на коју упућује више цеви. Својство може остати празно у дефиницији, а затим се уписује за сваку цев. У оквиру <strong>Својства</strong> вредности које тип цеви наводи су онемогућене, а <strong>Одвоји од типа цеви</strong> копира их у цев и престаје да цев користи тип.</td></tr><tr><td><strong>Фитинзи</strong></td><td>Листе фитинга са количином за сваки, сабране у један коефицијент локалног (минорног) губитка, k, за цев или тип цеви. Понуђених фитинга је тринаест из Табеле 3.3 EPANET 2.2 корисничког приручника и <strong>Други фитинг</strong>. Избор једног копира његов коефицијент у ред, где се може променити.</td></tr><tr><td><strong>Контроле</strong></td><td>По једна изјава, у EPANET синтакси, као у <code>LINK id OPEN IF NODE id BELOW value</code>. Испод сваке, оквир наводи да ли је разумљива.</td></tr><tr><td><strong>Правила</strong></td><td>По неколико линија, у EPANET синтакси: RULE, IF, AND, OR, THEN, ELSE и PRIORITY. Испод сваког, оквир наводи да ли је прочитано.</td></tr></tbody></table>';
$ec_lang['lpn_guide_lib_refs_term']='Преименовање, брисање и шта упућује на ставку';
$ec_lang['lpn_guide_lib_refs_def']='<p>ID се мења у свом одељку. Празан ID, или ID који је већ употребљен у истом одељку, не прихвата се. Преименовање ставке премешта свако упућивање на њу, у Основи и у сваком сценарију. За образац, упућивања су образац потрошње чвора и образац сваке његове категорије потрошње, образац потрошње потрошача, образац напора резервоара, образац брзине пумпе и подразумевани образац потрошње.</p><p>Образац који је у употреби може се обрисати, а свако упућивање на њега се уклања. Ако је био подразумевани образац потрошње, обавештење наводи шта сада користе чворови без обрасца. Крива, тип цеви или листа фитинга који су у употреби не бришу се. Порука именује елементе који их користе, а сваком прво треба доделити другу криву или га одвојити од типа или листе.</p>';
$ec_lang['lpn_guide_lib_scn_term']='Библиотеке и сценарији';
$ec_lang['lpn_guide_lib_scn_def']='<p><strong>Библиотеке</strong> су исте у сваком сценарију. Сценарио може упутити елемент на другу криву, тип цеви, листу фитинга или образац, што је сопствена вредност тог елемента, али садржај ставке се не замењује. Измена обрасца, криве, типа цеви, листе фитинга, контроле или правила мења га за сваки сценарио, који год сценарио био отворен. Подразумевани образац потрошње је подешавање, а не ставка, и сценарио може имати свој.</p><p>Контрола или правило која упућује на елемент неактиван у отвореном сценарију занемарује се у прорачуну тог сценарија, а оквир <strong>Библиотеке</strong> га наводи. Оно које упућује на елемент који пројекат нема такође се занемарује, уз упозорење.</p>';
$ec_lang['lpn_guide_lib_ctl_term']='Контроле и правила у прорачуну';
$ec_lang['lpn_guide_lib_ctl_def']='<p>Контрола је једна изјава, на пример LINK 10 OPEN AT TIME 1. Правило је блок редова који почиње са RULE. Без обзира на језик странице, кључне речи куцајте на енглеском, а бројеве у јединицама пројекта. <strong>Додај контролу</strong> уметне изјаву састављену из ове мреже, спремну за уређивање.</p><p>Контроле и правила мењају резултат само у симулацији током продуженог периода, то јест када је <strong>Укупно време рада</strong> веће од 0. Решење у устаљеном стању не мења ни једно ни друго. Обоје се чува са пројектом и уписује у EPANET датотеку.</p>';
$ec_lang['lpn_guide_lib_import_term']='Увоз библиотека из другог пројекта';
$ec_lang['lpn_guide_lib_import_def']='<p><strong>Датотека</strong>, <strong>Увези…</strong>, <strong>Библиотеке…</strong> отвара другу пројектну датотеку и копира читаве библиотеке из ње у овај пројекат. Ставка чије је име већ употребљено овде прескаче се и наводи, па се ништа што већ постоји не мења. Приказује се упозорење када датотека и пројекат изражавају величину у различитим јединицама, а ставке се увозе како су записане. <strong>Типови цеви</strong> који упућују на листу фитинга коју овај пројекат нема су наведени; увезите библиотеку фитинга из исте датотеке да то решите.</p>';
$ec_lang['lpn_guide_lib_example_def']='<p>Отворите пример Net1 и изаберите <strong>Вода</strong>, <strong>Библиотеке</strong>. <strong>Обрасци</strong> садрже образац 1, Demand Pattern, са 12 множилаца на размаку од 2:00, који покривају 24:00, означен са (подразумевано). <strong>Криве</strong> садрже криву 1, Pump Curve for Pump 9, криву врсте <strong>Напор пумпе</strong> са једном тачком, 1500 gpm при 250 ft. <strong>Контроле</strong> садрже две изјаве: прва отвара Везу 9 када Чвор 2 падне испод 110, а друга је затвара када Чвор 2 порасте изнад 140. <strong>Правила</strong> садрже два правила која проверавају време на сату и ниво Тенка 2.</p><p>Изаберите <strong>Вода</strong>, <strong>Израчунај</strong>, а затим <strong>Вода</strong>, <strong>Извештаји</strong>, <strong>Промене стања</strong>. Пумпа L9 је сада затворена у 10:00, сада отворена у 15:00 и сада затворена у 21:00, а Тенк N2 се сада празни у 22:00. У оквиру <strong>Контроле</strong> промените 140 у 135 у другој контроли и поново изаберите <strong>Вода</strong>, <strong>Израчунај</strong>. Последње затварање прелази на 20:00, а Тенк N2 се сада празни у 21:00.</p>';
$ec_lang['lpn_guide_lib_notes_def']='<ul><li>Образац се понавља колико траје прорачун, па не мора покривати цео прорачун.</li><li>EPANET датотека нема места за тип цеви или листу фитинга. Датотека носи бројеве које свака цев чита, а извоз наводи које су цеви сведене на њих.</li><li>Положај и величина оквира <strong>Библиотеке</strong> чувају се у овом прегледачу. Ставке се чувају са пројектом.</li></ul>';
// The Properties chapter, in the entry for the Properties box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_popup">. Held by dev/lpn-spike/user-guide-properties-harness.js.
$ec_lang['lpn_guide_prop_open_term']='Отварање Својстава';
$ec_lang['lpn_guide_prop_open_def']='<p>У режиму <strong>Избор</strong>, кликните на чвор, везу, Текст или Потрошача да отворите <strong>Својства</strong> поред њега, или тамо где је оквир последњи пут премештен. Shift-клик на други елемент додаје га у избор. Када је изабрано више елемената, оквир наводи оно што се може поставити на све њих одједном (погледајте Изабрано више елемената, испод). Фигура нема оквир <strong>Својства</strong>, јер се њене тачке уређују на мапи.</p><p>Мени десног клика чвора или везе има <strong>Копирај својства</strong>, <strong>Налепи својства на избор</strong> и <strong>Графикон временског низа</strong>. На екрану осетљивом на додир, притисните и држите елемент за исти мени. <strong>Графикон временског низа</strong> захтева резултате симулације проширеног периода.</p>';
$ec_lang['lpn_guide_prop_edit_term']='Уређивање вредности';
$ec_lang['lpn_guide_prop_edit_def']='<p>Вредност ступа на снагу када се поље потврди, напуштањем или притиском на Enter. Чита се у јединици наведеној у њеној ознаци, без претварања, а ознака на мапи, <strong>Табеле</strong> и резултати је прате. Израчунате вредности су редови само за читање без поља за куцање. За везу прате њене улазне вредности, а за чвор стоје међу њима. То су резултати последњег прорачуна, у приказано време, а са искљученим <strong>Аутоматски израчунавај</strong> то су резултати последњег <strong>Израчунај</strong>.</p><p>Цев која користи тип цеви приказује вредности које тип наводи као онемогућене. Кликните <strong>Одвоји од типа цеви</strong> да те вредности копирате у цев и тамо их уређујете.</p>';
$ec_lang['lpn_guide_prop_id_term']='ID';
$ec_lang['lpn_guide_prop_id_def']='<p>ID се мења у насловној траци. Не може садржати размак ни наводник, а ID чвора не може бити ID другог чвора, нити ID везе ID друге везе. Чвор и веза могу имати исти ID. Одбијен ID оставља стари на месту и приказује поруку. Преименовање елемента носи са собом његове сопствене вредности у сценаријима.</p>';
$ec_lang['lpn_guide_prop_scn_term']='У сценарију';
$ec_lang['lpn_guide_prop_scn_def']='<p>У сценарију који није Основа, измена вредности коју сценарији могу заменити чува се као сопствена вредност отвореног сценарија, а ред је означен са леве стране. Ставка <strong>Менаџер сценарија</strong> описује ознаке и наводи шта је исто у сваком сценарију: ID, <strong>Опис</strong> и <strong>Таг</strong> јесу. Потрошач нема вредности по сценарију. Промена сценарија оставља <strong>Својства</strong> отворена на истом елементу, са вредностима сценарија који је сада отворен.</p>';
$ec_lang['lpn_guide_prop_multi_term']='Изабрано више елемената';
$ec_lang['lpn_guide_prop_multi_def']='<p>Наслов гласи, на пример, 2 изабрано. Оквир има по један одељак за сваку врсту елемента у избору, са насловом који чини име врсте и број елемената те врсте, као у Цеви (2), и сваки одељак се може сажети. Одељак наводи својства која <strong>Табеле</strong> имају као колоне и која се могу поставити на сваки елемент у њему. Резултати и вредности које тип цеви наводи нису наведени. Ред приказује вредност коју елементи деле, или Разноврсно где се разликују.</p><p>Уписивање вредности у ред поставља је на сваки елемент те врсте у избору. Ред који није додирнут ништа не записује. Обавештење наводи број, као у Постављено Пречник (in) на 2., а један <strong>Поништи</strong> враћа читав ред. У сценарију који није Основа вредности се чувају као сопствене вредности.</p>';
$ec_lang['lpn_guide_prop_example_def']='<p>Отворите пример Net1 и кликните на Цев 10. <strong>Својства</strong> наводе улазне вредности, а затим резултате у приказано време: <strong>Проток</strong> 1866.2 gpm, <strong>Брзина</strong> 2.4 ft/sec и <strong>Губитак напора</strong> 19.12 ft H2O.</p><p>Кликните на Цев 113 и Shift-кликните на Цев 31. Наслов гласи 2 изабрано, једини одељак је Цеви (2), а <strong>Пречник</strong> показује Разноврсно, јер је Цев 31 6 in., а Цев 113 8 in. Упишите 10 за <strong>Пречник</strong>. Обавештење гласи Постављено <strong>Пречник</strong> (in) на 2., обе цеви су 10 in., а један <strong>Поништи</strong> враћа их на 6 и 8 in.</p>';
// The Settings chapter, in the entry for the Settings box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_settings_box">. Held by dev/lpn-spike/user-guide-settings-harness.js.
$ec_lang['lpn_guide_set_where_term']='Одељци и где се подешавања чувају';
$ec_lang['lpn_guide_set_where_def']='<p>Листа са леве стране оквира скаче на одељак или поднаслов. Одељци су <strong>Визуелизација</strong> (<strong>Ознаке чворова</strong>, <strong>Боје чворова</strong>, <strong>Ознаке веза</strong>, <strong>Боје веза</strong>, <strong>Потрошач</strong> и <strong>Све</strong>), <strong>Мапа</strong>, <strong>Страница</strong>, <strong>Елементи</strong> (<strong>Префикси ID-а</strong>, <strong>Почетне вредности</strong> и <strong>Прилагођене особине</strong>), <strong>Прорачун</strong> (<strong>Решавач</strong>, <strong>Јединице</strong>, <strong>Време</strong>, <strong>Хидраулика</strong>, <strong>Енергија</strong> и <strong>Квалитет воде</strong>) и <strong>Заслуге</strong>. Сваки поднаслов наводи да ли су његова подешавања <strong>Сачувано уз пројекат</strong> или <strong>Сачувано у овом прегледачу</strong>. Све се чува са пројектом осим подешавања под <strong>Страница</strong> и једног реда у оквиру <strong>Решавач</strong>, <strong>Прикажи прозор напретка прорачуна</strong>, који је означен са <strong>Сачувано у овом прегледачу</strong> на самом реду.</p><p>Картица <strong>Подешавања</strong> у панелу <strong>Табеле</strong> наводи иста подешавања као редове, са колонама <strong>Категорија</strong> и <strong>Вредност</strong>, па се подешавање може наћи и проверити и тамо.</p>';
$ec_lang['lpn_guide_set_search_term']='Претрага';
$ec_lang['lpn_guide_set_search_def']='<p>Упишите једну или више речи у <strong>Претражи подешавања</strong> да бисте навели само подешавања која помињу све њих, у називу или у напомени. Реч која одговара наслову приказује свако подешавање под тим насловом. На пример, opacity наводи <strong>Непрозирност симбола (0 до 1)</strong> и <strong>Непрозирност позадинске слике (0 до 1)</strong>; opacity symbol наводи само прво; а sprinklers наводи <strong>Експонент прскалице</strong>, чија напомена помиње прскалице, а назив не. Претрага не мења ниједно подешавање.</p>';
$ec_lang['lpn_guide_set_scn_term']='Подешавања у сценарију';
$ec_lang['lpn_guide_set_scn_def']='<p>У сценарију који није Основа, вредност уписана за подешавање које сценарији могу заменити чува се као сопствена вредност, а ред је означен пуном тачком. Троугао означава подешавање које замењују сценарији испод отвореног. Ставка <strong>Менаџер сценарија</strong> наводи која се подешавања могу заменити. Јединице су исте у сваком сценарију. Врати подразумеване вредности је затамњено ван Основе, а Примени ове вредности нових елемената на сваки постојећи елемент је ту одбијено, јер мења сам цртеж.</p>';
$ec_lang['lpn_guide_set_units_term']='Промена јединице';
$ec_lang['lpn_guide_set_units_def']='<p>Свака величина има своју јединицу у оквиру <strong>Јединице</strong>. Када су вредности у пројекту уписане у тој јединици, промена прво поставља питање. <strong>Конвертуј</strong> преписује бројеве претварањем, заокружене на <strong>Децимале</strong> које задате (празно значи без заокруживања), па мрежа остаје физички иста; један <strong>Поништи</strong> враћа бројеве и јединицу. <strong>Задржи</strong> оставља сваки број како је уписан и чита га у новој јединици. <strong>Откажи</strong> оставља све како је било.</p><p>Пример на Net1: изаберите mm за <strong>Пречник</strong> у оквиру <strong>Јединице</strong>. Са празним пољем, <strong>Конвертуј</strong> преписује 13 вредности, а Цев 10 гласи 457,2 mm. <strong>Задржи</strong> оставља тих 13 вредности, а Цев 10 гласи 18 mm.</p>';
$ec_lang['lpn_guide_set_assets_term']='Нови елементи и примена вредности на постојеће';
$ec_lang['lpn_guide_set_assets_def']='<p><strong>Префикси ID-а</strong> и <strong>Почетне вредности</strong> односе се на елементе нацртане од сада. Не мењају већ нацртане елементе. <strong>Примени на све</strong>, поред поља <strong>Префикс ID-а</strong>, даје сваком постојећем елементу те врсте ID који почиње префиксом; сваки задржава свој број, а ID који се не завршава бројем се не мења. Примени ове вредности нових елемената на сваки постојећи елемент замењује та својства на сваком постојећем елементу, после питања, али само за својства чије су ознаке приказане на мапи. <strong>Поништи</strong> то враћа.</p>';
$ec_lang['lpn_guide_set_reset_term']='Врати подразумеване вредности и Почни изнова';
$ec_lang['lpn_guide_set_reset_def']='<p>Врати подразумеване вредности прво пита, а затим враћа поставке <strong>Префикси ID-а</strong>, вредности нових елемената, подешавања решавача, изглед мапе, положај легенде и видљиве ознаке отвореног пројекта на њихове изворне вредности. Мрежа се не мења, други пројекти нису захваћени, а један <strong>Поништи</strong> враћа подешавања.</p><p><strong>Почни изнова</strong> прво пита, а затим брише сваки пројекат, сваку позадинску слику, сва подешавања и изборе јединица сачуване у овом прегледачу и поново учитава страницу као што би је видео нови посетилац. То се не може поништити.</p>';
// The Toolbar chapter (Task 785), terms in the Toolbar section above its rows. Held by
// dev/lpn-spike/user-guide-toolbar-harness.js.
$ec_lang['lpn_guide_tb_row_term']='Читање реда';
$ec_lang['lpn_guide_tb_row_def']='<p>Сваки ред је једно дугме траке алата, редом којим стоје у траци, са цртом између група. Ред приказује икону дугмета, назив и напомену, а затим његове тастере. Где ред менија ради исто, ред приказује и путању менија после речи Такође у менију. Клик на ред показује на дугме на траци алата. Никада не покреће дугме. Када дугме није на екрану, ред отвара ред менија који ради исто.</p>';
$ec_lang['lpn_guide_tb_dim_term']='Затамњени називи';
$ec_lang['lpn_guide_tb_dim_def']='<p>Затамњен назив припада дугмету које тренутно није на екрану. Дугме које је на екрану није затамњено, без обзира на то да ли у том тренутку може да делује. <strong>Израчунај</strong> је затамњено док је означено <strong>Аутоматски израчунавај</strong>, јер се дугме појављује само када је то подешавање искључено.</p><p>На телефону у усправном положају, на траци алата остаје само пет контрола за покретање. Сваки други назив је затамњен, а клик на један отвара ред менија који ради исто. Дугме <strong>Доњи панел</strong> нема ред менија, па његов ред може само рећи да контрола није на екрану.</p>';
$ec_lang['lpn_guide_tb_two_term']='Дугмад са троуглом у углу';
$ec_lang['lpn_guide_tb_two_def']='<p><strong>Уклопи у приказ</strong> и <strong>Изабери прозор</strong> имају мали троугао у доњем десном углу. Други притисак на дугме, са ничим притиснутим између, мења га: <strong>Уклопи у приказ</strong> постаје <strong>Увећај подручје</strong>, а <strong>Изабери прозор</strong> кружи кроз облике прозор, ласо и полигон. Клик на угао <strong>Уклопи у приказ</strong> одмах улази у <strong>Увећај подручје</strong>, без уклапања приказа.</p>';
// The Menus chapter (Task 785), two terms after the ruled keys table. Held by dev/lpn-spike/user-guide-menus-harness.js.
$ec_lang['lpn_guide_mn_list_term']='Читање листе менија';
$ec_lang['lpn_guide_mn_list_def']='<p>Листа је извучена из самих менија: <strong>Датотека</strong>, <strong>Уреди</strong>, <strong>Мапа</strong>, <strong>Вода</strong> и <strong>Помоћ</strong>, сваки под својим насловом, са редовима падајућег подменија увученим испод реда који га отвара и цртом између група. Изоставља редове који су тренутно скривени, наслове унутар менија и редове именоване према пројекту или прегледачу, као што су називи сценарија. Иде један падајући подмени дубоко и нема ставку за мени Језик. Ред који је тренутно онемогућен је ипак наведен, без ознаке да је онемогућен. Клик на ред отвара мени и подмени са тим редом означеним. Никада не покреће ред.</p>';
$ec_lang['lpn_guide_mn_kbd_term']='Менији са тастатуре';
$ec_lang['lpn_guide_mn_kbd_def']='<p>Слова после Alt+Shift су тастери на фиксним местима, F за <strong>Датотека</strong>, E за <strong>Уреди</strong>, M за <strong>Мапа</strong>, W за <strong>Вода</strong>, H за <strong>Помоћ</strong> и L за Језик, на сваком распореду тастатуре и на сваком језику. После F10, само слово менија га отвара, а Esc на траци менија враћа фокус на место где је био.</p><p>Редови које може користити само показивач немају слово, а тастери са стрелицама их прескачу. Они обухватају <strong>Тачке прегиба</strong>, три избора области, алате <strong>Уметни</strong>, <strong>Увећај подручје</strong> и <strong>Снимак екрана</strong>.</p>';
// The Map chapter (Task 785): terms after the ruled keys table. Held by dev/lpn-spike/user-guide-map-harness.js.
$ec_lang['lpn_guide_map_undo_term']='Поништи и Понови';
$ec_lang['lpn_guide_map_undo_def']='<p>Ctrl+Z поништава последњу измену, а Ctrl+Y или Ctrl+Shift+Z је понавља. У ћелији у панелу <strong>Табеле</strong>, тастери припадају пројекту док је ћелија само изабрана, а тексту ћелије када куцање почне. Страница чува последњих 20 корака, само у меморији, а промена пројеката их брише. Корак враћа сценарије, отворени сценарио и јединице заједно са цртежом.</p>';
$ec_lang['lpn_guide_map_del_def']='<p>Delete или Backspace брише избор, осим док се куца у пољу, где тастер мења текст поља. Када ништа није изабрано, Delete приказује поруку да ништа није изабрано, а Backspace не ради ништа. Један <strong>Поништи</strong> враћа брисање више елемената. У сценарију који није Основа, Delete не уклања елемент који постоји у Основи; ставка <strong>Менаџер сценарија</strong> описује шта ради.</p>';
$ec_lang['lpn_guide_map_esc_term']='Esc';
$ec_lang['lpn_guide_map_esc_def']='<p>Esc који затвара мени, падајућу листу или оквир не ради ништа друго. Оквири <strong>Својства</strong>, <strong>Подешавања</strong> и <strong>Библиотеке</strong> затварају се само када је фокус у оквиру, а показивач изнад њега. Када ништа од тога није отворено, Esc враћа активни алат на <strong>Избор</strong>, а када је алат <strong>Избор</strong>, брише избор. Напола нацртана цев захтева један Esc да се одбаци и други да се врати на <strong>Избор</strong>. У пољу, Esc припада пољу.</p>';
$ec_lang['lpn_guide_map_letters_term']='Слова, цифре и тастери за зумирање';
$ec_lang['lpn_guide_map_letters_def']='<p>W покреће <strong>Увећај подручје</strong>, A покреће избор области (поновни притисак на A кружи кроз прозор, ласо и полигон), а F црта Фигуру. Тастер плус или једнако увећава, а тастер минус умањује, за један корак точкића. Ови тастери и цифре од 0 до 9 не раде ништа на мапи када их други тастер претвара у пречицу, као Ctrl+C, не раде ништа док се куца у пољу и остављају слова отвореног менија његовим редовима. Цифра укуцана на изабраној ћелији у панелу <strong>Табеле</strong> преписује ћелију уместо да бира алат.</p>';
// The Tables chapter (Task 785): terms after the two ruled key tables. Held by dev/lpn-spike/user-guide-tables-harness.js.
$ec_lang['lpn_guide_tbl_tabs_term']='Картице';
$ec_lang['lpn_guide_tbl_tabs_def']='<p>Да отворите панел, кликните на дугме <strong>Доњи панел</strong> или изаберите <strong>Вода</strong>, <strong>Табеле</strong>. Његове картице, с лева на десно, су <strong>Чворови</strong>, <strong>Резервоари</strong>, <strong>Тенкови</strong>, <strong>Цеви</strong>, <strong>Пумпе</strong>, <strong>Вентили</strong>, Текст, <strong>Потрошачи</strong>, <strong>Фигуре</strong>, <strong>Подешавања</strong>, <strong>Сценарији</strong>, <strong>Временски низ</strong>, <strong>Профил</strong>, <strong>Учесталост</strong> и <strong>Биланс протока</strong>. Картица <strong>Сценарији</strong> приказује се када је <strong>Основни режим</strong> искључен. Ширина, редослед и видљивост колона чувају се у овом прегледачу, а не у пројекту.</p>';
$ec_lang['lpn_guide_tbl_cell_term']='Избор, унос и уређивање ћелије';
$ec_lang['lpn_guide_tbl_cell_def']='<p>Ћелија је у једном од три стања. Док је само изабрана, тастери са стрелицама се крећу од ћелије до ћелије, а Ctrl+Z је <strong>Поништи</strong> пројекта. Куцање знака преко изабране ћелије започиње унос: укуцани текст замењује вредност, а тастер са стрелицом га потврђује и прелази на следећу ћелију. F2 или двоклик отвара ћелију за уређивање: курсор је у вредности, а тастери са стрелицама померају курсор. У уносу и у уређивању, Ctrl+Z поништава куцање. Esc отказује унос или уређивање и оставља ћелију изабраном.</p>';
$ec_lang['lpn_guide_tbl_fill_term']='Попуњавање, филтери и сценарији';
$ec_lang['lpn_guide_tbl_fill_def']='<p>Ctrl+D попуњава изабрани опсег наниже од његовог горњег реда, а Ctrl+Enter га попуњава вредношћу активне ћелије. Оба остављају колону <strong>ID</strong> и ћелије само за читање, а обавештење наводи колико је ћелија попуњено и колико није промењено. Ctrl+Shift+L приказује само елементе изабране на мапи. Са укљученим филтером, Ctrl+A и Ctrl+D делују само на приказане редове, а ред измењен тако да више не одговара остаје док се филтер поново не примени.</p><p>У сценарију који није Основа, измена ћелије, Ctrl+D, Ctrl+Enter и налепљивање чувају се као сопствене вредности отвореног сценарија.</p>';
// The Boxes chapter (Task 785): terms after Tom's two paragraphs. Held by dev/lpn-spike/user-guide-boxes-harness.js.
$ec_lang['lpn_guide_bx_dock_term']='Прикачињање и картице';
$ec_lang['lpn_guide_bx_dock_def']='<p>Угао насловне траке оквира има <strong>Прикачи лево од мапе</strong>, <strong>Прикачи десно од мапе</strong> и <strong>Плутајуће</strong>, а када је оквир прикачен, <strong>Аутоматско скривање</strong>. Прикачени оквир је колона поред мапе. Са <strong>Аутоматским скривањем</strong>, он је картица на уској траци на ивици мапе. Картица отвара оквир при преласку показивачем, после 150 ms мишем или пером, или на клик или додир. Оквир се враћа у своју картицу када га показивач напусти а фокус није у њему, када притиснете било где изван њега или када притиснете Esc. Скривени оквир је и даље отворен. Ред менија или дугме траке алата које га отвара извлачи га из картице.</p><p>Превлачење прикаченог оквира за насловну траку чини га плутајућим и искључује аутоматско скривање. Оквири прикачени на једној страни деле једну ширину, а мапа задржава најмање 320 px. Картице се преуређују превлачењем или притиском на Alt+Горе или Alt+Доле на картици у фокусу.</p>';
$ec_lang['lpn_guide_bx_keep_term']='Шта оквир памти';
$ec_lang['lpn_guide_bx_keep_def']='<p>Сваки оквир у овом прегледачу чува где плута, своју величину, да ли је отворен, страну прикачињања, да ли се аутоматски скрива, ширину када је прикачен и место своје картице. <strong>Својства</strong>, <strong>Анализа критичности</strong>, <strong>Скалирање потрошње</strong> и <strong>Калибрација</strong> чувају само страну прикачињања, аутоматско скривање, место картице и да ли су отворени; место где плутају траје једно учитавање странице. Прегледач без сачуваног распореда почиње са неким оквирима прикаченим као картице, а ништа се не чува док се оквир не промени.</p>';
$ec_lang['lpn_guide_bx_phone_term']='На телефону';
$ec_lang['lpn_guide_bx_phone_def']='<p>На 640 px или уже, прикачени оквир је увек картица са аутоматским скривањем и отвара се као панел преко мапе. Ништа није закачено. Оквир који није прикачен испуњава прозор.</p>';
// The Fire flow analysis chapter (Task 785), in the entry for its box. Held by dev/lpn-spike/user-guide-fireflow-harness.js.
$ec_lang['lpn_guide_ff_asks_term']='Шта се тражи од сваког чвора';
$ec_lang['lpn_guide_ff_asks_def']='<p>Сваки испитивани чвор добија два теста, на копији мреже у временском кораку на екрану и у отвореном сценарију. Први пита колики проток чвор може да испоручи док одржава резидуални притисак. Проток се црпи на чвору, а поновљена решавања га сужавају, до границе једнаке 10000 gpm. Чвор који и на граници одржава резидуални притисак пријављује се као да испоручује више од границе. Други тест, пројектна провера, црпи потребан проток на чвору и пита да ли било који други чвор у његовом обиму пада испод <strong>Најнижи дозвољени притисак у систему</strong>, или да ли било која цев у његовом обиму ради изнад <strong>Највећа дозвољена брзина</strong>. Пројектна провера се не ради када је њен обим <strong>Ништа</strong>.</p><p>Чвор са својим својством <strong>Потребан противпожарни проток</strong> испитује се према тој вредности, а сваки други чвор према вредности у оквиру.</p>';
$ec_lang['lpn_guide_ff_result_term']='Читање резултата';
$ec_lang['lpn_guide_ff_result_def']='<p>Сажетак броји чворове који су прошли све провере, чворове који нису задовољили противпожарни проток и чворове који су утицали на остатак система. Табела наводи, за сваки испитан чвор, <strong>Статички притисак</strong> пре него што се црпи било који противпожарни проток, <strong>Потребан проток</strong>, <strong>Притисак при потребном протоку</strong>, <strong>Расположиви проток</strong>, <strong>Одржани резидуал</strong>, <strong>Најгори ефекат</strong> и <strong>Пројектна граница</strong> пројектне провере, <strong>Прорачуни</strong>, то јест број решавања целе мреже, и <strong>Начини отказа</strong>. Ћелија без броја приказује цртицу, никада нулу. Чвор који није могао да се реши приказује свој разлог уместо бројева. Табела штампа највише 200 чворова и наводи колико их није одштампала.</p>';
$ec_lang['lpn_guide_ff_marks_term']='Прстенови, Заустави и једна анализа у исто време';
$ec_lang['lpn_guide_ff_marks_def']='<p>После прорачуна, круг сваког испитаног чвора обрубљен је на мапи према његовом резултату, а обриси се разликују и по испрекиданости и по боји. Изаберите <strong>Изабрани чворови</strong> да испитате само чворове изабране на мапи; све остало што је изабрано се броји и не испитује. <strong>Заустави</strong> завршава прорачун и задржава већ завршене чворове. Само једна од анализа противпожарног протока, критичности и скалирања потрошње ради у исто време.</p>';
$ec_lang['lpn_guide_ff_example_def']='<p>Отворите пример Net1, изаберите <strong>Вода</strong>, <strong>Анализа</strong>, <strong>Анализа противпожарног протока…</strong> и кликните <strong>Покрени</strong> са оквиром какав се отвара. Временски корак је 0:00, а прорачун решава целу мрежу 135 пута. Осам од девет чворова пролази све провере. Чвор N32 не задовољава противпожарни проток: његов статички притисак је 111 psi, остаје само 1.19 psi при потребних 1000 gpm, а његов расположиви проток је 892 gpm. Чвор N31 може да испоручи 1339 gpm, а Чвор N12 више од 10000 gpm.</p>';
// The Criticality analysis chapter (Task 785). Held by dev/lpn-spike/user-guide-criticality-harness.js.
$ec_lang['lpn_guide_cr_case_term']='Шта ради сваки случај';
$ec_lang['lpn_guide_cr_case_def']='<p>За сваку везу у обиму, веза се чини неактивном на копији мреже, а копија се решава у временском кораку на екрану у отвореном сценарију. Један прорачун је једно решавање за сваку везу и још једно без прекида. Чвор остављен без отвореног пута до резервоара или тенка је одсечен: уклања се пре решавања, а његова потрошња се броји као <strong>Непокривена потрошња</strong>. Тенк није извор. Веза чији губитак оставља чвор са потрошњом без отвореног пута до резервоара или снабдевачког чвора (чвора са негативном потрошњом) оцењује се као неуспех, без обзира на притиске, а ти чворови су наведени у колони Одсечени чворови после речи „Остављено без снабдевања“; снабдевачки чвор који је и сам одсечен такође је ту наведен. Током целе симулације тенк снабдева док се не испразни, што пријављује колона Тенк се празни, па чвор који храни само тенк није наведен као остављен без снабдевања. Од чворова који су и даље повезани, <strong>Чворови испод минимума</strong> наводи оне чији притисак пада испод <strong>Најнижи дозвољени притисак</strong>. Чвор који је већ испод њега без прекида не рачуна се против ниједне везе, а сажетак наводи колико их има. <strong>Најнижи дозвољени притисак</strong> је исто подешавање као оквир <strong>Најнижи дозвољени притисак у систему</strong> у <strong>Анализа противпожарног протока</strong>.</p>';
$ec_lang['lpn_guide_cr_dead_term']='Слепи крајеви и листа';
$ec_lang['lpn_guide_cr_dead_def']='<p>Веза слепог краја је она чије уклањање одсеца чворове до којих се може доћи само преко ње. Све иза ње је њен губитак, па се са означеним <strong>Прескочи слепе крајеве</strong> веза не решава, а сажетак наводи колико их је прескочено. Листа приказује, за сваку везу, колоне <strong>Непокривена потрошња</strong>, <strong>Одсечени чворови</strong> и <strong>Чворови испод минимума</strong>, сваку са бројем и првих пет ID-ова, а клик на ID одлази на њега на мапи. Везе које системи нешто коштају наведене су прве док се не кликне наслов колоне за сортирање, а сажетак их броји према броју испитаних веза. Изаберите <strong>Изабране везе</strong> да прекинете само везе изабране на мапи.</p>';
$ec_lang['lpn_guide_cr_example_def']='<p>Отворите пример Net1, изаберите <strong>Вода</strong>, <strong>Анализа</strong>, <strong>Анализа критичности…</strong>, упишите 116 за <strong>Најнижи дозвољени притисак</strong> и кликните на <strong>Покрени</strong>. Временски корак је 0:00, а прорачун решава целу мрежу 14 пута. L9 (пумпа) и L10 остављају само тенк да снабдева мрежу, па је свака оцењена као неуспех и наводи чворове као остављене без снабдевања. Четири од 13 веза спуштају чвор испод 116 psi када су ван погона: L9 (N10, N11 и N21), L10 (N11 и N21), L111 (N21 и N22) и L112 (N21 и N22). Два чвора су већ испод 116 psi са ничим покиданим и не броје се. Пошто је Net1 прстенаста, губитак једне везе никада не оставља чвор без напајања.</p>';
// The Demand scaling chapter (Task 785). Held by dev/lpn-spike/user-guide-demandscale-harness.js.
$ec_lang['lpn_guide_ds_run_def']='<p><strong>Покрени</strong> множи потрошњу на изабраним чворовима према вредности <strong>Размера потрошње</strong>, на копији мреже у временском кораку на екрану и у отвореном сценарију. Ради два решавања, једно са потрошњом каква јесте и једно скалирано. Резултат наводи <strong>Најнижи притисци</strong> и <strong>Највеће брзине</strong>, сваки са вредношћу <strong>Скалирано</strong> поред вредности <strong>Нескалирано</strong>, која је вредност коју мапа приказује. Свака листа садржи десет редова, а оквир наводи колико веза не приказује. <strong>Размера потрошње</strong> примењује се додатно на множилац потрошње отвореног сценарија и никада се не чува у пројекту.</p>';
$ec_lang['lpn_guide_ds_find_def']='<p><strong>Пронађи</strong> тражи размере потрошње од 0 до 20, до најближих 0.01, за највећу при којој сваки изабрани чвор задржава најмање <strong>Најнижи дозвољени притисак</strong>. Пријављује размеру и најнижи притисак ту, и исто за следећи корак навише, где притисак први пут пада испод границе. Ако потрошња како је унета већ оставља чвор испод границе, одговор је означен знаком упозорења. Ако сваки чвор задржава границу при 20, одговор то каже. <strong>Заустави</strong> завршава претрагу без одговора. <strong>Најнижи дозвољени притисак</strong> је исто подешавање као оквир <strong>Најнижи дозвољени притисак у систему</strong> у <strong>Анализа противпожарног протока</strong>.</p>';
$ec_lang['lpn_guide_ds_scope_term']='Чворови и временски корак';
$ec_lang['lpn_guide_ds_scope_def']='<p>Са <strong>Изабрани чворови</strong>, скалирају се и проверавају само чворови изабрани на мапи. Остали чворови остају какви јесу, а они који падну испод границе су наведени без ограничавања одговора. Скалира се само временски корак на екрану, а нивои и стања узимају се из њега. Да испитате врхунац, пре покретања померите сат на врх потрошње.</p>';
$ec_lang['lpn_guide_ds_example_def']='<p>Отворите пример Net1 и изаберите <strong>Вода</strong>, <strong>Анализа</strong>, <strong>Скалирање потрошње…</strong>. У временском кораку 0:00, кликните <strong>Пронађи</strong> са оквиром какав се отвара. Сваки чвор задржава најмање 20 psi до размере потрошње 5.76, где је најнижи притисак 20.11 psi на чвору N32. При 5.77 је 19.8 psi, а претрага је трајала 13 решавања. Упишите 3 у поље <strong>Размера потрошње</strong> и кликните <strong>Покрени</strong>: Чвор N32 пада са 111 psi, нескалирано, на 85.99 psi, а Веза L112 расте са 0.535 ft/sec на 3.13 ft/sec.</p>';
// The Pump energy chapter (Task 785). Held by dev/lpn-spike/user-guide-energy-harness.js.
$ec_lang['lpn_guide_en_read_term']='Читање извештаја';
$ec_lang['lpn_guide_en_read_def']='<p>Изаберите <strong>Вода</strong>, <strong>Извештаји</strong>, <strong>Енергија пумпи</strong>. Извештај интегрише снагу сваке пумпе током последње симулације проширеног периода, па захтева <strong>Укупно време рада</strong> веће од 0 и прорачун. За сваку пумпу наводи <strong>% прорачуна</strong>, Ефик., <strong>Просеч. kW</strong>, <strong>Врхунска kW</strong>, kWh и <strong>Трошак</strong>. <strong>Просеч. kW</strong> је просек док је пумпа радила, а не током мировања. Испод табеле су <strong>Утрошена енергија</strong>, <strong>Трошак енергије</strong>, <strong>Врхунска потрошња снаге</strong>, <strong>Трошак врхунске потрошње</strong> и <strong>Укупан трошак</strong>. Мрежа без пумпи нема шта да пријави.</p>';
$ec_lang['lpn_guide_en_set_term']='Шта одређује бројеве';
$ec_lang['lpn_guide_en_set_def']='<p><strong>Подешавања</strong>, <strong>Енергија</strong> садрже <strong>Ефикасност пумпе (проценат)</strong>, која се користи за сваку пумпу без криве ефикасности, <strong>Цена електричне енергије</strong> за један киловат-сат, <strong>Образац цене</strong> који множи цену у сваком кораку обрасца, <strong>Накнада за врхунску потрошњу</strong> по kW и текст <strong>Валута</strong> који се штампа поред трошкова и не претвара трошкове. Пумпа може имати своју цену, образац цене и криву ефикасности у оквиру <strong>Својства</strong>. Цене, образац, накнада за врхунску потрошњу, <strong>Ефикасност пумпе (проценат)</strong> и сопствене вредности пумпе налазе се у категорији <strong>Трошак енергије</strong>, па их сценарио може заменити. Када цена није наведена, или је нула, сваки трошак је нула, а извештај то каже. Апликација не предлаже никакву цену.</p>';
$ec_lang['lpn_guide_en_example_def']='<p>Отворите пример Net1, који има укупно време рада 24:00, и израчунајте. Изаберите <strong>Вода</strong>, <strong>Извештаји</strong>, <strong>Енергија пумпи</strong>. Пумпа L9 ради 65.71% прорачуна са ефикасношћу 75%, и користи у просеку 96.22 kW, 96.71 kW на врхунцу и 1518 kWh. Цена није наведена, па је трошак 0, а извештај то каже. Упишите 0.12 у поље <strong>Цена електричне енергије</strong> у <strong>Подешавања</strong>, <strong>Енергија</strong>, и поново израчунајте: трошак L9 је 182, <strong>Укупан трошак</strong>.</p>';
// The Contour plot chapter (Task 785). Held by dev/lpn-spike/user-guide-contour-harness.js.
$ec_lang['lpn_guide_ct_what_term']='Шта је приказ';
$ec_lang['lpn_guide_ct_what_def']='<p>Изаберите <strong>Вода</strong>, <strong>Графикони</strong>, <strong>Изолиније</strong>. Ред означава <strong>Прикажи графикон</strong> у отвореном сценарију и отвара оквир; приказ се црта са <strong>Попуна</strong> и изолинијама како су подешени у оквиру, што за нови пројекат значи глатку попуну са означеним линијама. Приказ шири боје чворова дуж цеви и до одређеног умношка медијане дужине цеви поред њих, бледећи на спољашњем делу. Његово својство је оно изабрано у <strong>Обој чворове према</strong>, у <strong>Подешавања</strong>, <strong>Визуелизација</strong>, <strong>Боје чворова</strong>; са <strong>Без боје</strong> нема шта да се прикаже, а оквир то каже. Не боји преко пумпи, вентила или затворених веза. Линија испод кључа боја наводи колико чворова и цеви приказ користи, домет поред цеви и интервал линија. Са премало чворова, то каже.</p>';
$ec_lang['lpn_guide_ct_box_term']='Оквир';
$ec_lang['lpn_guide_ct_box_def']='<p>Прва линија оквира наводи Користи подешавања пројекта „<strong>Боје чворова</strong>”, а <strong>Боје чворова</strong> је веза која отвара <strong>Подешавања</strong> на <strong>Визуелизација</strong>, <strong>Боје чворова</strong>. Приказ шири својство чвора изабрано у <strong>Обој чворове према</strong>, у <strong>Шема боја</strong>, оба тамо; оквир нема своје својство ни шему, а измена у <strong>Подешавања</strong> одмах се види у приказу. Са изабраним <strong>Без боје</strong>, друга линија каже да нема шта да се прикаже, ништа се не црта, а приказ се враћа када се поново изабере својство. <strong>Прикажи графикон</strong> црта или сакрива приказ и не мења ништа друго: када је ознака уклоњена, <strong>Попуна</strong>, <strong>Изолиније</strong>, <strong>Ознаке</strong> и остала подешавања задржавају своје вредности и немају дејство, а када је означена, делују како су подешена; боје чворова остају у оба случаја. Оквир садржи <strong>Попуна</strong> (<strong>Ништа</strong>, <strong>Глатко</strong> или <strong>Појасеви</strong>, који боји сваку класу једном равном бојом), <strong>Непровидност попуне</strong>, <strong>Појас (× медијана дужине цеви)</strong> и <strong>Изолиније</strong>, са својим <strong>Интервал</strong> и <strong>Ознаке</strong>. У пројекту смештеном на Земљу, оквир може узети и тло између чворова из Mapbox DEM, пошто посетилац пристане да пошаље бројеве плочица подручја мреже. Ова подешавања се чувају са пројектом и сценарио их може заменити. Приказ мења само приказ, а не мрежу.</p>';
$ec_lang['lpn_guide_ct_example_def']='<p>Отворите пример Net1, изаберите <strong>Подешавања</strong>, <strong>Визуелизација</strong>, <strong>Боје чворова</strong>, а под <strong>Обој чворове према</strong> изаберите <strong>Притисак</strong>. Затим изаберите <strong>Вода</strong>, <strong>Графикони</strong>, <strong>Изолиније</strong>. Контурни приказ показује притисак, а линија испод кључа боја наводи 9 чворова, 11 цеви, домет од 2.5 пута медијана дужине цеви поред њих и линије на сваких 5 psi. Пумпа, Веза 9, није једна од 11 цеви. Чворови задржавају своје боје пошто се <strong>Прикажи графикон</strong> искључи, а <strong>Попуна</strong> и изолиније задржавају своја подешавања за случај да се поново укључи.</p>';
// The Run report, Status changes, and Full report chapters (Task 785). Held by dev/lpn-spike/user-guide-reports-harness.js.
$ec_lang['lpn_guide_rr_what_term']='Шта извештај садржи';
$ec_lang['lpn_guide_rr_what_def']='<p>Изаберите <strong>Вода</strong>, <strong>Извештаји</strong>, <strong>Прорачун</strong>. <strong>Прорачун: извештај</strong> је штампани извештај једног прорачуна у распореду и речима EPANET извештаја. Ред је сив док се мрежа не покрене. Пише га сваки решавач, за један тренутак или за симулацију током продуженог периода, а његово заглавље наводи коришћени решавач. Почиње тим заглављем и називом мреже, затим броји чворове, резервоаре, тенкове, цеви, пумпе и вентиле, затим наводи опције анализе, а затим наводи хидраулички статус прорачуна са његовим упозорењима. Дугме Копирај копира текст.</p>';
$ec_lang['lpn_guide_rr_example_def']='<p>Отворите пример Net1, који је већ израчунат, и изаберите <strong>Вода</strong>, <strong>Извештаји</strong>, <strong>Прорачун</strong>. Сажетак броји 9 чворова, 1 резервоар, 1 тенк, 12 цеви, 1 пумпу и 0 вентила. Формула губитка напора је Hazen-Williams, хидраулички временски корак је 1.00 hrs, а укупно трајање је 24.00 hrs.</p>';
$ec_lang['lpn_guide_st_what_term']='Шта је наведено';
$ec_lang['lpn_guide_st_what_def']='<p>Изаберите <strong>Вода</strong>, <strong>Извештаји</strong>, <strong>Промене стања</strong>. Сваки ред даје време промене и промену: пумпа, вентил или цев сада отворена или сада затворена, или тенк који се сада пуни, празни, пун је или празан. Наведен је и временски корак који није потпуно конвергирао. Листа је по редоследу времена и садржи само промене, а не сваки корак. Чита се из истог прорачуна проширеног периода као панел <strong>Табеле</strong> и <strong>Извештај: пун</strong>.</p>';
$ec_lang['lpn_guide_st_example_def']='<p>Отворите пример Net1 и изаберите <strong>Вода</strong>, <strong>Извештаји</strong>, <strong>Промене стања</strong>. Тенк N2 се сада пуни у 1:00, празни у 11:00, пуни у 16:00 и празни у 22:00. Пумпа L9 је сада затворена у 10:00, сада отворена у 15:00 и сада затворена у 21:00.</p>';
$ec_lang['lpn_guide_fr_what_def']='<p>Изаберите <strong>Вода</strong>, <strong>Извештаји</strong>, <strong>Пун</strong>. Табела има један ред за сваки чвор и везу у сваком временском кораку извештаја, у јединицама панела <strong>Табеле</strong>. Њене колоне су <strong>Тип</strong>, <strong>ID</strong>, <strong>Потрошња</strong>, <strong>Напор</strong>, <strong>Притисак</strong>, <strong>Концентрација хлора</strong>, <strong>Проток</strong>, <strong>Брзина</strong>, <strong>Губитак напора</strong>, <strong>Напор пумпе</strong> и <strong>Статус</strong>, а ћелија је празна где елемент нема такву величину. Листа <strong>Временски корак</strong> бира приказани корак, а <strong>Преузми CSV</strong>, <strong>Копирај HTML</strong> и <strong>Одштампај извештај</strong> носе сваки корак. Без симулације током продуженог периода, табела приказује тренутно решење у једном тренутку.</p>';
$ec_lang['lpn_guide_fr_example_def']='<p>Отворите пример Net1 и изаберите <strong>Вода</strong>, <strong>Извештаји</strong>, <strong>Пун</strong>. 24 елемента су наведена у 25 корака извештаја, 0:00 до 24:00, што је 600 редова. У 0:00, Чвор 11 има потрошњу од 150 gpm, напор од 985.23 ft H2O и притисак од 119.26 psi.</p>';
// The Calibration chapter (Task 785). Held by dev/lpn-spike/user-guide-calibration-harness.js.
$ec_lang['lpn_guide_cal_what_term']='Шта извештај упоређује';
$ec_lang['lpn_guide_cal_what_def']='<p>Изаберите <strong>Вода</strong>, <strong>Извештаји</strong>, <strong>Калибрација</strong>. Листа <strong>Параметар</strong> бира шта датотека мери: <strong>Потрошња</strong>, <strong>Напор</strong>, <strong>Притисак</strong>, <strong>Концентрација хлора</strong>, <strong>Проток</strong> или <strong>Брзина</strong>. За сваки параметар чува се једна датотека, а дугме <strong>Учитај датотеку калибрације…</strong> отвара бирач датотеке. Извештај има три странице. <strong>Статистика</strong> даје, за сваку локацију, број посматрања, измерену средњу вредност, израчунату средњу вредност, средњу грешку и вредност <strong>RMS грешка</strong>, затим ред <strong>Мрежа</strong> за све локације заједно и корелацију између средњих вредности. <strong>Корелациони дијаграм</strong> ставља свако мерење на његову измерену вредност хоризонтално и израчунату вертикално, са дијагоналном линијом где се њих двоје слажу. <strong>Поређење средњих вредности</strong> црта измерене и израчунате средње вредности као пар стубића за сваку локацију.</p><p>Израчуната вредност чита се из прорачуна проширеног периода, а мерење између два корака извештаја упоређује се са вредношћу интерполираном између њих. Мерење ван времена која је прорачун пријавио се прескаче и броји. Са решењем у једном тренутку, свако мерење се упоређује са тим једним резултатом, које год време датотека даје. Извештај се попуњава пошто се мрежа израчуна.</p>';
$ec_lang['lpn_guide_cal_file_term']='Датотека калибрације';
$ec_lang['lpn_guide_cal_file_def']='<p>Текстуална датотека са ID-ом локације, временом и измереном вредношћу у сваком реду. Време се мери од почетка симулације, у децималним часовима или часовима:минутима. Тачка-зарез започиње коментар. Ред са само временом и вредношћу припада локацији изнад. Вредности се читају у јединицама пројекта, а извештај каже у којој јединици. Локација која није у мрежи је наведена, а њена мерења се броје као прескочена, ред који се не може прочитати наведен је по броју реда, а остатак датотеке се користи. Датотека се држи у меморији за отворени пројекат и само за ово учитавање странице. Не чува се са пројектом нити на овом уређају. Када графикон <strong>Временски низ</strong> приказује исту величину, измерене вредности се на њему цртају као прстенови.</p>';
$ec_lang['lpn_guide_cal_example_def']='<p>Отворите пример Net1, израчунајте га и изаберите <strong>Вода</strong>, <strong>Извештаји</strong>, <strong>Калибрација</strong>. Са изабраним <strong>Притисак</strong>, учитајте датотеку која даје Чвор 11 као 118.5 psi у 0:00 и 121.0 psi у 12:00, Чвор 31 као 110.2 psi у 6:00 и 108.7 psi у 18:00, и Чвор 99 као 50 psi у 0:00, праћено редом који није податак. Извештај каже да датотека има 5 мерења на 3 локације, именује Чвор 99 као да није у мрежи са 1 прескоченим мерењем и наводи нечитљив ред. <strong>Статистика</strong> приказује Чвор 11 са 2 посматрања, измереном средњом вредношћу 119.75 psi, израчунатом средњом вредношћу 116.53 psi, средњом грешком 3.98 и вредношћу <strong>RMS грешка</strong> 5.12. Чвор 31 има 109.45, 118.71, 9.26 и 9.79. Ред <strong>Мрежа</strong> има 4 посматрања, средњу грешку 6.62 и вредност <strong>RMS грешка</strong> 7.81.</p>';
// Where the Guide lists its own keys, so that a search for one finds it.
$ec_lang['lpn_guide_using_heading']='Коришћење водича';
$ec_lang['lpn_guide_keys_term']='Пречице водича на тастатури';
$ec_lang['lpn_guide_keys_def']='<table class="lpn-notes-table"><tbody><tr><td>?</td><td>Отвара водич на дугмету траке алата или реду менија испод показивача или оном који има фокус. На другом месту, отвара га са изабраним пољем за претрагу. Тастер га не отвара док се куца у пољу или док је питање отворено.</td></tr><tr><td>F1</td><td>Отвара водич на ставци за оквир који има фокус.</td></tr><tr><td>Ctrl+K</td><td>Отвара водич са изабраним пољем за претрагу и сваким изабраним текстом, до 80 знакова, у њему. Замењује Ctrl+K самог прегледача, осим док је питање отворено, када се водич не отвара.</td></tr><tr><td>/</td><td>Бира поље за претрагу док водич има фокус.</td></tr><tr><td>Esc</td><td>Док водич има фокус, затвара га и враћа фокус на место где је био.</td></tr></tbody></table>';
$ec_lang['lpn_guide_use_term']='Претрага, везе и шта се памти';
$ec_lang['lpn_guide_use_def']='<p>Претрага занемарује велика слова и акценте и наводи редове и ставке који садрже укуцани текст. Избор реда показује где се та контрола налази. Никада не покреће контролу. На телефону, где је трака алата сакривена, ред траке алата отвара ред менија који ради исто.</p><p>Адреса странице прати ставку која се чита, као у <code>Looped-Network.php#guide</code>, па се може копирати као веза на ту ставку. Затварање водича је брише. Водич памти у овом прегледачу да ли је био отворен, свој положај и величину и да ли је његова листа садржаја сакривена. На телефону је листа садржаја у почетку сакривена.</p>';
// Under a toolbar button in the User guide, naming the menu row that does the same thing.
// {menu} becomes a path such as "Edit > Delete", drawn with chevrons; keep {menu} as it is.
$ec_lang['lpn_guide_also']='Такође у менију {menu}';
$ec_lang['lpn_guide_how_popup']='Својства се отварају када изаберете елемент или Текст.';
$ec_lang['lpn_guide_not_shown']='Ова контрола тренутно није на екрану.';
// The box's two context headings. "Tables" holds the two table-help entries that used to sit only
// in the Notes list (lpn_notes_6/7, moved rather than duplicated); "Map" is new -- the digit tool
// keys, Undo and the zoom keys had never been gathered anywhere before.
$ec_lang['lpn_hotkeys_tables_heading']='Табеле';
$ec_lang['lpn_hotkeys_map_heading']='Мапа';
$ec_lang['lpn_hotkeys_map_term']='Пречице на тастатури за мапу';
// Same shape as lpn_notes_7_def: one table, one row per key. The ten digits are LPN_TOOL_KEYS in
// js/looped-network.js; Select also answers to Esc and Delete to the Delete key
// (LPN_TOOL_ALT_KEYS); Ctrl+Z is undo(); +/- and = are keyZoom() (ROADMAP Task 682).
$ec_lang['lpn_hotkeys_map_def']='<table class="lpn-notes-table"><tbody><tr><td>0 или Esc</td><td>Изабери.</td></tr><tr><td>2</td><td>Додај чвор.</td></tr><tr><td>3</td><td>Додај резервоар.</td></tr><tr><td>4</td><td>Додај танк.</td></tr><tr><td>5</td><td>Додај цев.</td></tr><tr><td>6</td><td>Додај пумпу.</td></tr><tr><td>7</td><td>Додај вентил.</td></tr><tr><td>8</td><td>Додај потрошача.</td></tr><tr><td>9</td><td>Додај текст.</td></tr><tr><td>Delete</td><td>Обриши избор.</td></tr><tr><td>Ctrl+Z</td><td>Поништи последњу измену.</td></tr><tr><td>+ или =</td><td>Увећај.</td></tr><tr><td>-</td><td>Умањи.</td></tr></tbody></table>';
// The W row of the Map table. Its own key, spliced into the table by Looped-Network.php, because a new row in
// lpn_hotkeys_map_def is new markup that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_zoomwin_def']='<strong>Увећај подручје</strong>: превуците правоугаоник на мапи да увећате то подручје.';
// The menu chords (Task 748): Alt+Shift+letter on Windows and Linux, Ctrl+Option on a Mac, and F10.
// Exactly two rows (Tom, 2026-10-03: "show only the Alt+Shift and the F10"); the letters themselves
// are assigned per language by menuMnemonics() and shown on the menus, never listed here.
// A separate block rather than rows in lpn_hotkeys_map_def, because a new row there is new markup
// that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_menu_heading']='Менији';
$ec_lang['lpn_hotkeys_menu_term']='Пречице на тастатури за меније';
$ec_lang['lpn_hotkeys_menu_def']='<table class="lpn-notes-table"><tbody><tr><td>Alt+Shift+слово</td><td>Отвара мени са тим словом, а затим притисните слово неког реда да га изаберете. Слова се виде док користите тастатуру. На Mac-у користите Ctrl+Option.</td></tr><tr><td>F10</td><td>Прелази на траку менија.</td></tr></tbody></table>';
// The Screenshot keys. A separate block, for the reason given above the menu block.
$ec_lang['lpn_hotkeys_snip_heading']='Снимак екрана';
$ec_lang['lpn_hotkeys_snip_term']='Пречице на тастатури за снимак екрана';
$ec_lang['lpn_hotkeys_snip_def']='<table class="lpn-notes-table"><tbody><tr><td>S</td><td>Исечак, док је <strong>Снимак екрана</strong> отворен.</td></tr><tr><td>E</td><td>Гумица, у приказу за означавање.</td></tr><tr><td>Ctrl+Z, Ctrl+Y</td><td><strong>Поништи</strong> и понови, у приказу за означавање.</td></tr><tr><td>Esc</td><td><strong>Откажи</strong> исечак или напусти гумицу. У приказу за означавање затвара га када ништа није нацртано.</td></tr></tbody></table>';
// ---- "Something wrong here?" (ROADMAP Tasks 207 and 768) ----
// Two sites, one behaviour -- a standing cell in the map's bottom strip, and the same control inside
// the solver's diagnostic box when one is on screen. The first click opens a box; Send is the second.
// The thank-you must never imply an answer: a reply comes only to somebody who left an address.
$ec_lang['lpn_wrong_btn']='Нешто није у реду овде?';
// The standing message's own Hide control. A hidden message leaves the map and waits as the top row of the
// message history (the down-arrow glyph), marked by lpn_msglog_hidden, with lpn_msglog_unhide to bring it back.
$ec_lang['lpn_msglog_hidden']='Сакривено';
$ec_lang['lpn_msglog_unhide']='Прикажи';
$ec_lang['lpn_status_hidden_tip']='Поново прикажи сакривену поруку на мапи.';
// Rewritten for the two-click box (Task 768); TGH's 2026-09-07 wording described one press.
$ec_lang['lpn_wrong_tip']='Пријавите грешку на овој страници. Отвара се оквир у коме бирате проблем, додајете коментар и уносите имејл адресу ако желите одговор. Сва поља су необавезна, а ништа се не шаље док не притиснете Пошаљи.';
$ec_lang['lpn_wrong_thanks']='Хвала. Ваша пријава је примљена.';
// The box "Something wrong here?" opens (ROADMAP Task 768). Every field is optional; Send with
// nothing in it posts only the anonymous tally the button always posted. The four picks are canned
// phrases a visitor may toggle in any combination. lpn_fb_sends must stay true to send-feedback.php
// and to the "Messages you send us" row of privacy.php.
$ec_lang['lpn_fb_intro']='Готове поруке (необавезно). Ништа се не шаље док не притиснете Пошаљи.';
$ec_lang['lpn_fb_pick_numbers']='Бројеви делују погрешно';
$ec_lang['lpn_fb_pick_broken']='Нешто није функционисало';
$ec_lang['lpn_fb_pick_wording']='Формулација или превод су погрешни';
$ec_lang['lpn_fb_pick_confusing']='Ово је збуњујуће';
$ec_lang['lpn_fb_comment']='Коментари (необавезно)';
$ec_lang['lpn_fb_email']='Имејл (необавезно, само ако желите одговор)';
$ec_lang['lpn_fb_sends']='Шта се шаље: назив ове странице, ваш језик, верзија сајта, шифра поруке на мапи ако је има, и оно што сте изабрали или откуцали. Никада ваш цртеж или ваша мрежа. Ваша имејл адреса користи се само да вам се одговори.';
$ec_lang['lpn_fb_send']='Пошаљи';
$ec_lang['lpn_fb_sending']='Слање…';
$ec_lang['lpn_fb_failed']='Ово до нас није стигло. Оно што сте написали је и даље овде, па можете покушати поново.';
$ec_lang['lpn_fb_bad_email']='Та имејл адреса не изгледа исправно. Исправите је или оставите празно.';
$ec_lang['lpn_fb_busy']='У последњих неколико минута стигло је превише порука. Оно што сте написали је и даље овде, па можете покушати касније.';
$ec_lang['lpn_status_example_opened']='Отворено {name} као копија. Сачувајте је помоћу Датотека, Сачувај као.';
// Stands while the fault stands, rather than expiring like every other notice on the map: it
// reports a page that cannot lay itself out, which is true until a measurement recovers.
$ec_lang['lpn_map_unmeasurable']='Ова страница није успела да одреди величину површине за цртање, па карта приказује последњи приказ који је успела да израчуна. Промена величине прозора наводи је да поново покуша. Ако се то стално понавља, узрок је обично екстензија прегледача која блокира мерења странице.';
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
$ec_lang['lpn_ex_net1_title']='EPANET Net1, сценарији и управљања, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net1_desc']='Четири сценарија испод Основе, просечног дана: Максималан дан (множилац потрошње 1.5) и Часовни врхунац (2.25), свако са дететом које представља лом цевовода. Измишљени EPANET пример са хлором, 1 резервоаром, 1 тенком, 1 пумпом и два управљања заснована на правилима. Галони у минути, са стопама и инчима.';
$ec_lang['lpn_ex_net1_si_title']='EPANET Net1, сценарији и управљања, L/s (SI)';
$ec_lang['lpn_ex_net1_si_desc']='Четири сценарија испод Основе, просечног дана: Максималан дан (множилац потрошње 1.5) и Часовни врхунац (2.25), свако са дететом које представља лом цевовода. Измишљени EPANET пример са хлором, 1 резервоаром, 1 тенком, 1 пумпом и два управљања заснована на правилима. Литри у секунди, са метрима и милиметрима.';
$ec_lang['lpn_ex_net2_si_title']='EPANET Net2, L/s (SI)';
$ec_lang['lpn_ex_net2_si_desc']='EPANET пример у Branford, Конектикат, претворен из галона у минути, стопа и инча: 35 чворова и 1 тенк, без резервоара, без пумпе и без вентила, отприлике 2 km са 4 km. Флуорид, нереактивна супстанца, улази на једном извору. Литри у секунди, са метрима и милиметрима.';
$ec_lang['lpn_ex_net2_title']='EPANET Net2, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net2_desc']='EPANET пример у Branford, Конектикат: 35 чворова и 1 тенк, без резервоара, без пумпе и без вентила, отприлике 1 миља са 2 миље. Флуорид, нереактивна супстанца, улази на једном извору. Галони у минути, са стопама и инчима.';
$ec_lang['lpn_ex_net3_si_title']='EPANET Net3, L/s (SI)';
$ec_lang['lpn_ex_net3_si_desc']='EPANET пример у Novato, Калифорнија, претворен из галона у минути, стопа и инча, са мапом света иза мреже: 92 чвора, 3 тенка и 2 резервоара, без вентила, отприлике 8 km са стране. Симулација током продуженог периода од 24 сата, са праћењем извора од Језера. Литри у секунди, са метрима и милиметрима.';
$ec_lang['lpn_ex_net3_title']='EPANET Net3, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net3_desc']='EPANET пример у Novato, Калифорнија, са мапом света иза мреже: 92 чвора, 3 тенка и 2 резервоара, без вентила, отприлике 5 миља са стране. Симулација током продуженог периода од 24 сата, са праћењем извора од Језера. Галони у минути, са стопама и инчима.';
$ec_lang['lpn_ex_elm_street_title']='Elm Street Center, gpm (US)';
$ec_lang['lpn_ex_elm_street_desc']='Позадинска слика, није геореференцирана. 17 чворова, 1 резервоар и 1 пумпа. Комерцијална локација решена за противпожарни проток поред потрошње максималног дана, у једном тренутку, нацртана преко плана локације. Галони у минути, са стопама и инчима.';
$ec_lang['lpn_tool_undo']='Поништи';
$ec_lang['lpn_confirm_example']='Ово додаје пример у мрежу коју већ имате. Наставити?';
$ec_lang['lpn_field_diameter']='Пречник';
$ec_lang['lpn_demand_tip']='Протоци који се узимају из мреже на овом чвору. Унесите негативан број за проток који се уводи у мрежу овде.';
// **THE UNITS STRIP IS TWO GROUPS** (Task 422). The first decides what the numbers in the document
// MEAN, so changing one is a model change and the page asks first; the second is how results are
// read, and changes with no fanfare. Three quantities appear in both because they serve both sides.
// {n} is a whole number.
$ec_lang['lpn_status_reinterpreted']='Вредности ({n}) сада значе {unit}. Ништа није преписано.';
$ec_lang['lpn_status_converted']='Вредности ({n}) преписане су у {unit}.';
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
$ec_lang['lpn_units_length']='Дужина';
// The derived line: degrees for lat/lon, the coordinate system's own unit for an EPSG plane, and
// the length unit for a local grid. A display of what the coordinate system says, never an input.
$ec_lang['lpn_units_mapcoords']='Координате мапе';
$ec_lang['lpn_units_mapcoords_deg']='степени';
$ec_lang['lpn_units_usft']='US геодетска стопа';
$ec_lang['lpn_units_elevhead']='Кота и напор';
// Head loss GRADIENT (headloss/length, dimensionless -- grade or gradePercent, same options as
// mpf_/mphl_'s 'slope' family but lpn_'s own 'gradient' family so it can default to gradePercent)
// alongside the existing total head loss (ROADMAP Task 177, Tom agreed 2026-07-30) -- matches
// mpf_/mphl_'s own friction-slope convention rather than inventing a per-1000-length form.
$ec_lang['lpn_result_gradient']='Градијент губитка напора';
$ec_lang['lpn_result_gradient_tip']='Губитак напора подељен дужином цеви. Користите га за поређење цеви различитих дужина у односу на једно пројектно ограничење.';
$ec_lang['lpn_result_water_age']='Старост воде';
$ec_lang['lpn_result_water_age_tip']='Време које је вода која стиже до ове тачке провела у систему. Тамо где се токови спајају, број је просек старости воде која стиже, пондерисан протоком. У тенку је то просечна старост воде коју садржи, па тенк који се споро обнавља обично садржи најстарију воду у мрежи. Не постоји прописано ограничење са којим би се то поредило, па га процените у односу на стања у систему који се моделује.';
$ec_lang['lpn_result_source_share']='Удео извора';
$ec_lang['lpn_result_source_share_tip']='Колики део воде која стиже до ове тачке потиче из чвора праћења. То је оно што приказује анализа Праћење извора.';
// **THE LINK HALF OF THE THREE QUALITY ANSWERS** (ROADMAP Task 638). EPANET reports a node's own
// value and a LINK's AVERAGE over the water standing in it, so the two are different quantities and
// take different words. Three whole names rather than one name built from a word and a heading: a
// label composed at render time breaks in a gendered, a word-order and a right-to-left language,
// which is the rule in CLAUDE.md under Concept-level label reuse.
$ec_lang['lpn_result_avg_water_age']='Просечна старост воде';
$ec_lang['lpn_result_avg_source_share']='Просечан удео извора';
$ec_lang['lpn_result_avg_concentration']='Просечна концентрација';
// EPANET's own two link report columns, in EPANET's own words. A friction factor is the
// dimensionless Darcy-Weisbach f the head loss along this link works out to, whichever friction
// method produced the loss, so it has no unit and never crosses one.
$ec_lang['lpn_result_friction_factor']='Фактор трења';
// **EPANET'S OWN COLUMN NAME, AND THE FIFTH OF ITS LINK REPORT COLUMNS** (ROADMAP Task 652). Not a
// plainer synonym: reaction rate is the term of art an engineer reads on a report, and the number
// shown IS EPANET's own, read off the binary output file it prints that report from. One key and
// no tip beside it, because a link result has no popup row to hang one on -- the two facts a
// reader needs (that it is a MAGNITUDE, and that its unit is the stated concentration per day) are
// carried by the unit mark the legend prints and by dev/water-quality.md until there is a row.
$ec_lang['lpn_result_reaction_rate']='Брзина реакције';
$ec_lang['lpn_result_status']='Статус';
$ec_lang['lpn_result_status_open']='Отворено';
$ec_lang['lpn_result_status_closed']='Затворено';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_head_tip']='Потенцијална енергија воде у овом чвору, исказана као висина водног стуба. То је апсолутна висина, док је притисак манометарско мерење.';
// A tank's depth and usable volume (Task 783). Depth is head minus the tank bottom, which is our
// Elevation. Volume is zero at the Lowest water depth, so it is NOT EPANET's tank volume, which also
// counts the water below the lowest water depth (that water is in the mixing volume, it just cannot be drawn down).
$ec_lang['lpn_result_depth']='Дубина';
$ec_lang['lpn_result_depth_tip']='Дубина воде у тенку у приказаном тренутку, мерена навише од дна тенка: напор минус кота тенка.';
$ec_lang['lpn_result_tank_volume']='Расположива запремина';
$ec_lang['lpn_result_tank_volume_tip']='Запремина воде изнад најниже дубине воде, па је нула на тој дубини. Запремина тенка у EPANET-у укључује и воду испод најниже дубине воде, која и даље утиче на мешање и старост воде, па кота тенка остаје на дну тенка.';
$ec_lang['lpn_result_pressure']='Притисак';
$ec_lang['lpn_result_flow']='Проток';
$ec_lang['lpn_result_velocity']='Брзина';
$ec_lang['lpn_result_headloss']='Губитак напора';
// The three reset controls -- Clear project (toolbar), Restore all settings and Delete all projects
// (Settings panel) -- get THREE tips, not one shared one. The shared version claimed they had to be
// "used together" to reach a first-time-visitor state; that is false (Tom caught it 2026-07-31).
// Settings live INSIDE each project document, so deleting every project deletes every setting too:
// Delete all projects alone is the full reset, exactly as init()'s own comment says. Each tip now
// states only its own scope, so none of them can be wrong about the others -- and no tip quotes
// another button's label, which is the cross-key dependency lpn_empty_hint was fixed for.
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_restore_tip']='Ресетује само подешавања овог пројекта. Ваш цртеж и ваши други пројекти се не мењају. Да бисте сачували омиљена подешавања за поновну употребу, сачувајте пројектну датотеку која садржи само подешавања.';
$ec_lang['lpn_reset_all_tip']='Брише сваки пројекат, сваку позадинску слику, свако подешавање и ваш избор јединица, а затим поново учитава страницу тачно онако како је види посетилац који долази по први пут. Ово је једино ресетовање које брише баш све.';
// `lpn_tool_clear`, `lpn_tool_clear_tip` and `lpn_confirm_clear` were REMOVED by Task 211 with the
// "Clear project" command itself -- see lpn_edit_delete_network for what replaced it and why.
// Task 263's one-time migration offer. Shown ONCE, on opening a project saved before inputs
// stopped being converted, and never again whatever the answer. Plain text only -- it is built with
// textContent into the dialog body.
$ec_lang['lpn_v2_restore_confirm']='Овај калкулатор чува пројектне јединице и уносе онако како су унети, али је раније претварао бројеве у SI јединице ради чувања. Овај пројекат је сачуван пре те измене, па су његови бројеви сачувани у SI јединицама. Претворити их последњи пут у тренутне јединице? Да бисте могли да проценити, ево неколико пречника који би били претворени, са вредностима пре и после:';
$ec_lang['lpn_v2_restore_yes']='Претвори';
$ec_lang['lpn_v2_restore_never']='Не. Не питај ме више.';
$ec_lang['lpn_v2_restore_no']='Затвори да бих прво проверио тренутне јединице';
$ec_lang['lpn_storage_too_new']='Овај пројекат је сачуван новијом верзијом странице, па се овде не може отворити.';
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
$ec_lang['lpn_tool_file']='Датотека';
$ec_lang['lpn_menu_edit']='Уреди';
$ec_lang['lpn_menu_insert']='Уметни';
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
$ec_lang['lpn_menu_map']='Мапа';
// The street map behind a geographic project (ROADMAP Task 145). "Street map" rather than
// "basemap": a person who has never used GIS knows what a street map is.
//
// **THE MENU'S OWN HIDE/SHOW ROWS RETIRED 2026-09-22** (Tom: "I think we can retire the Hide/Show
// street map and satellite images rows. Detach and attach provide the same functionality."). Map,
// World map, Attach/Detach is now the on/off switch for every project kind. These two SHOW keys
// stay because the corner teaser (refreshBasemapTeaser()) still uses them for its street/satellite
// swap; lpn_basemap_hide, lpn_basemap_satellite_hide, lpn_basemap_tip and lpn_basemap_satellite_tip
// were deleted with the rows -- nothing else read them.
$ec_lang['lpn_basemap_show']='Прикажи мапу улица';
$ec_lang['lpn_basemap_satellite_show']='Прикажи сателитске снимке';
$ec_lang['lpn_basemap_topo_show']='Прикажи топографску мапу';
// **THE PAIR OF NOUNS IS 'local' and 'georeferenced', LOWER CASE** (Tom's own edit of this block,
// 2026-09-16, dev/tom-coordinate-vocabulary-2026-09-16.md: *"The terms we need to use are
// 'Georeferenced' vs. 'Local or Arbitrary'"*). They replaced 'lat/lon' and 'xy'. Nothing renders
// these two: they are the ONE rendering of each project kind that every other string naming it must
// agree with, inside each language, and dev/scripts/mode_name_check.php reads them for exactly that.
$ec_lang['lpn_geomap']='Геореференциран';
$ec_lang['lpn_xymap']='Локални';
// **ONE ROW FOR UNITS AND COORDINATES** (Task 696, Tom 2026-09-23: *"Combine: 693 and 688 with 696
// as a single wizard"*). The placement steps follow only when the coordinate system changes.
$ec_lang['lpn_file_convert_as']='Конвертуј као…';
// **HIS OWN NAME FOR THE COPY** (Tom, 2026-09-18): the command belongs to the Save as family,
// so its result is a second version of this project and is named the way a second version is.
$ec_lang['lpn_copy_of']='Копија {name}';
// ---- THE CONVERT AS BOX (Task 696) ------------------------------------------------------------
// The three coordinate cases are Tom's own (R-155, 2026-09-22): "EPSG, unnamed (local) georeference,
// and not georeferenced". lat/lon is one EPSG system (EPSG:4326), not a fourth case; EPSG:3857 is a
// projected system in meters since Task 775.
$ec_lang['lpn_convas_title']='Конвертовање';
$ec_lang['lpn_convas_coordsys_tip']='Координатни систем у који се копија конвертује. Када се разликује од овог пројекта, следе два корака постављања. Пројекат који већ зна где се налази отвара оба корака већ одговорена, па их можете прихватити какви јесу или их изменити.';
// {crs} is the name the map status strip shows for this project's coordinate system.
$ec_lang['lpn_convas_from']='Тренутно: {crs}';
$ec_lang['lpn_convas_epsg']='EPSG координатни систем';
$ec_lang['lpn_convas_epsg_tip']='Изаберите координатни систем из EPSG регистра. WGS 84 (EPSG:4326), географска ширина и дужина, је предложени избор. WGS 84 / Pseudo-Mercator (EPSG:3857), обично назван Web Mercator, даје x и y у метрима, а његова растојања на мапи премашују растојања на терену даље од екватора. Дужине цеви се у оба система рачунају као растојања на терену.';
$ec_lang['lpn_convas_unnamed']='Неименована (локална) геореференца';
$ec_lang['lpn_convas_unnamed_tip']='Локалне координате у јединици дужине, са мапом света прикаченом.';
$ec_lang['lpn_convas_none_tip']='Локалне координате у јединици дужине, засад без мапе света.';
$ec_lang['lpn_convas_units_tip']='Јединице у које се копија конвертује.';
$ec_lang['lpn_convas_round']='Заокружи конвертоване вредности';
$ec_lang['lpn_convas_round_tip']='Заокружује само бројеве које ова конверзија преписује, на најближи корак који изаберете. Вредности чија се јединица не мења остају какве јесу.';
$ec_lang['lpn_convas_round_none']='Без заокруживања';
$ec_lang['lpn_convas_round_flow']='Потрошња и проток';
$ec_lang['lpn_convas_label_col']='Суфикс';
$ec_lang['lpn_convas_label_tip']='Текст додат после ове вредности на ознакама мапе копије, на пример „ mm” или „ gpm”. Унапред попуњен из јединице изабране изнад; обришите га за без суфикса.';
$ec_lang['lpn_convas_oneway']='Конвертовање назад је нова конверзија, а не поништавање. Број конвертован па враћен можда се неће вратити тачно онакав какав је уписан.';
$ec_lang['lpn_convas_ok']='Конвертуј';
// {crs} is the coordinate system's own name, or its code if this build does not know it (Tom,
// 2026-09-25: "What, specifically, is 'that coordinate system'?").
$ec_lang['lpn_convas_no_transform']='{crs} је један од неколико наведених координатних система без употребљивих података о пројекцији, па се не може конвертовати у њега или из њега. Ништа није конвертовано.';
// {name} is the new project's name.
$ec_lang['lpn_convas_done']='Конвертована копија је {name}. Оригинални пројекат је непромењен.';
$ec_lang['lpn_convas_cancelled']='Ништа није конвертовано. Копија је затворена, а оригинални пројекат је непромењен.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_convert_as_tip']='Копира овај пројекат у нови језичак и конвертује копију у координатни систем и јединице које изаберете. Када се координатни систем промени, чаробњак вас води кроз приближно зумирање мапе иза ваше мреже, а затим прецизније скалирање и ротирање ваше мреже на мапи. Овај пројекат остаје потпуно непромењен. Да бисте геореференцирали без конвертовања, уместо тога користите Мапа, Мапа света, Прикачи.';
// Task 696: a project that already knows where it is (lat/lon, an EPSG coordinate system, or an
// attached world map) opens the placement steps already answered. Tom's own sentence for this case
// from his 2026-09-16 edits, with the step 1 button added because the wizard opens at step 1.
$ec_lang['lpn_georef_answered']='Овај пројекат је већ геореференциран, па је мрежа већ на мапи и ништа није премештено. Проверите да ли је на правом месту, а затим притисните дугме Постави модел овде и дугме Задржи овај положај.';
$ec_lang['lpn_georef_intro']='Постављање модела има два корака. Корак 1 је брзи: модел мирује, а ви померате мапу иза њега, док ваша локација не буде испод модела приближно у правој величини. Заокретања још нема. Корак 2 је прецизни: превлачите, мењате величину и окрећете сам модел. Ваш пројекат је на почетку на мапи целог света, па прво пронађите своју локацију, а затим притисните дугме Постави модел овде.';
$ec_lang['lpn_georef_adjust']='Модел је сада на терену, па се помера заједно са мапом. Превуците модел да га померите, превуците угао да му промените величину, превуците округлу ручку изнад модела да га окренете. Или упишите растојање на терену и угао окретања испод.';
$ec_lang['lpn_georef_step1']='Корак 1 од 2 — брзо';
$ec_lang['lpn_georef_step2']='Корак 2 од 2 — прецизно';
$ec_lang['lpn_georef_step1_hint']='Ваш пројекат остаје тамо где јесте на екрану. Померајте и зумирајте мапу испод њега док подлога иза њега не буде отприлике на правом месту и отприлике праве величине, а затим притисните дугме Постави модел овде.';
$ec_lang['lpn_georef_detach']='Поново га подигни';
$ec_lang['lpn_georef_size_prompt']='Отприлике колика је ширина пројекта од истока ка западу?';
// ---- The icon-only toolbar (dev/toolbar-icons.md) ----
$ec_lang['lpn_tool_add_chain_tip']='Ланац чворова и цеви: одредите тачку на мапи да бисте додали чвор, а затим одредите сваку следећу тачку да бисте додали цев и чвор. Одредите постојећи чвор да бисте наставили од њега. Притисните Escape да завршите ланац.';
// The Shape tool (Task 779). The word is Tom's: "we call it a 'Shape'".
$ec_lang['lpn_tool_add_shape']='Фигура';
$ec_lang['lpn_tool_add_shape_tip']='Нацртајте тачку, полилинију или полигон на мапи. Фигура је напомена и није део мреже. Одредите сваку тачку, а затим поново одредите последњу тачку, притисните Enter или кликните десним тастером да завршите. Поново одредите прву тачку да затворите Фигуру у полигон.';
// Edited by TGH 2026-09-07; the Shift sentence rewritten 2026-09-08 on his ruling that Shift keeps
// the selection and toggles what the shape catches (it used to say "add").
$ec_lang['lpn_tool_area_tip']='Изабери област: прозор/ласо/полигон.';
$ec_lang['lpn_area_selected']='{n} изабрано.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_area_none']='Ништа није пронађено у том подручју.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_vertices_tip']='Додајте и уклоните тачке прегиба цеви. Одредите тачку на цеви да бисте додали тачку прегиба, изаберите тачку прегиба да бисте је уклонили, а превуците тачку прегиба да бисте је померили. Тачка прегиба мења аутоматску дужину, али не додаје нити мења локалне (минорне) губитке.';
$ec_lang['lpn_tool_undo_tip']='Дужина историје поништавања = 20 радњи';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_zoom_extent_tip']='Уклопите целу мрежу у прозор мапе. За увећање на правоугаоник који уместо тога превучете притисните W или изаберите мали троугао у углу дугмета Уклопи у приказ на траци алата. Погледајте и контроле зумирања горе десно на мапи.';
$ec_lang['lpn_tool_zoom_selection_tip']='Увећајте мапу тако да изабрани елементи испуне прозор мапе. Прво изаберите један или више елемената.';
$ec_lang['lpn_tool_zoom_window_tip']='Одредите углове или превуците правоугаоник. Притисните поново за Уклопи у приказ.';
// Tom's wording, 2026-09-25.
// Tom's wording, 2026-09-25.
// Edited by TGH 2026-09-07
$ec_lang['lpn_find_menu_tip']='Једноставно или сложено проналажење и замена';
// **"Toolbar"** (Tom renamed it from "Toolbar key" to "Toolbar" on 2026-09-30).
// The row is not a second toolbar and not a repeat of one -- it is the LEGEND for an icon-only
// strip, derived from toolbarIconIndex, and on a touch screen it is the only way to read the
// strip at all without a deliberate press-and-hold. The row earns its place.
$ec_lang['lpn_help_icons']='Трака алата';
// ---- The right panel: Visibility ----
$ec_lang['lpn_pane_right_toggle']='Видљивост';
$ec_lang['lpn_color_legend_open_tip']='Притисните да отворите подешавања бојења и промените ове боје.';
$ec_lang['lpn_color_node_field']='Обој чворове према';
$ec_lang['lpn_color_link_field']='Обој везе према';
$ec_lang['lpn_color_ramp_sequential']='Секвенцијална';
$ec_lang['lpn_color_ramp_diverging']='Дивергентна';
// The ramp picker (ROADMAP Tasks 427 and 429). The RAMPS themselves carry no names on screen --
// the picker is pictures -- so the only strings here are the family headings, the controls beside
// them, and the three ways a typed range limit can be refused.
$ec_lang['lpn_settings_color_classes']='Број опсега';
// "Data classification method", the trade's own term -- ArcGIS Pro's help page is titled
// "Data classification methods" and QGIS calls the act "Classify"; quantile, natural breaks
// (Jenks) and equal interval are all named there. "Range allocation" was our own coinage and
// appears in none of the reference tools. Tom, 2026-08-19: "Don't drop the 'method'. That's the
// point of this control." -- the dropdown holds METHODS, and the noun alone would name the result.
$ec_lang['lpn_color_mode']='Расподела опсега';
$ec_lang['lpn_color_ranges_note']='Границе испод су фиксне пошто се једном поставе; не прате резултате како се мењају. Избор методе класификације података изнад поставља границе према тренутном стању система. Ако ручно измените било коју вредност, метода изнад постаје Ручно.';
$ec_lang['lpn_color_criterion_note']='Ова метода узима своје границе из пројектног стандарда, па је број боја фиксан док је ова метода изабрана.';
$ec_lang['lpn_color_break_number']='Граница мора бити број. Мапа је непромењена.';
$ec_lang['lpn_color_break_order']='Свака граница мора бити већа од претходне. Мапа је непромењена.';
$ec_lang['lpn_color_break_count']='Мора постојати једна граница мање него што има боја. Мапа је непромењена.';
$ec_lang['lpn_color_ramp_qualitative']='Квалитативна';
$ec_lang['lpn_color_ramp_rainbow']='Дуга';
$ec_lang['lpn_color_ramp_rainbow_eg']='као у EPANET-у';
$ec_lang['lpn_color_example_material']='Материјал';
$ec_lang['lpn_color_ramp_ylgnbu']='Жута до плаве';
$ec_lang['lpn_color_ramp_rdylbu']='Црвена до плаве, преко жуте';
$ec_lang['lpn_georef_drop']='Постави модел овде';
$ec_lang['lpn_georef_finish']='Задржи овај положај';
$ec_lang['lpn_georef_scale']='Стварно растојање по јединици цртежа';
// Edited by TGH 2026-09-07
// R-219 (Tom, 2026-09-24, answering R-190): the sentence that replaces the retired "These are
// already lat/lon" button -- typing 1 here reaches the same result the button used to, for a file
// whose own numbers should be used unchanged.
$ec_lang['lpn_georef_scale_tip']='Израчунава се аутоматски. Измените да бисте је променили. Унесите 1 да бисте координате из датотеке користили непромењене као растојање на терену, на пример за датотеку без координатног система.';
$ec_lang['lpn_georef_rotation']='Окрени супротно казаљци на сату (степени)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_rotation_tip']='Заокретање целог модела супротно казаљки на сату, ради усклађивања са новим координатним системом.';
// Tom's own wording for these two, from his 2026-09-16 edits (dev/tom-coordinate-vocabulary-2026-09-16.md):
// the wizard now ends on whichever coordinate system File, Convert as chose, not always lat/lon.
$ec_lang['lpn_georef_confirm']='Поставити модел на ово место на мапи? Елементе и даље можете превлачити један по један после тога. Настављање претвара све координате одједном. Да бисте вратили старе координате, затворите овај пројекат без чувања и отворите изворни пројекат.';
$ec_lang['lpn_georef_done']='Овај пројекат је сада у новом координатном систему. Можете наставити да превлачите елементе којима је потребно додатно подешавање.';
$ec_lang['lpn_georef_backdrop_unrotated']='Позадинска слика је премештена и промењене су јој димензије заједно са моделом, али није могла да се заокрене. Користите Мапа, Позадинска слика, Помери да бисте је поравнали.';
$ec_lang['lpn_georef_empty']='Та датотека нема мрежу у себи, па нема шта да се постави.';
$ec_lang['lpn_georef_unavailable']='Алат за постављање није учитан. Поново учитајте страницу и покушајте поново.';
// Switching projects while a model is being placed corrupted BOTH of them (Tom, 2026-09-08),
// so the strip refuses and says which two commands end the wizard.
$ec_lang['lpn_georef_tab_locked']='Завршите постављање дугметом „Задржи ово постављање” или притисните Откажи, пре него што промените пројекат. Постављање припада овом пројекту и не може да вас прати у други.';
// Saving during the wizard writes a document whose coordinates are half moved, so Save takes the
// same refusal (Tom, 2026-09-08: *"Maybe the Save button should be disabled for consistency."*).
// Its own sentence rather than the one above: the two commands that end the wizard are the same,
// and "before you switch projects" is not true of a save.
$ec_lang['lpn_georef_save_locked']='Завршите постављање дугметом „Задржи ово постављање“ или притисните Откажи пре него што сачувате. Пројекат се још поставља, тако да оно што је на екрану још увек није оно што би било уписано у датотеку.';
$ec_lang['lpn_goto_menu']='Иди на географску ширину и дужину…';
// Edited by TGH 2026-09-07
// **TOM'S OWN TWO SENTENCES, 2026-09-08**, replacing a longer pair and an explanation he struck:
// *"The tip clarification is pointless IMO because nobody thinks that a single number is a
// lat/lon."* The parser accepts `38,122` and `38.122` as a pair on his ruling of the same day; the
// examples in lpn_goto_bad show all three shapes, which is where somebody whose last attempt failed
// is actually reading.
$ec_lang['lpn_goto_prompt']='Географска ширина и дужина, тим редоследом';
$ec_lang['lpn_goto_bad']='То није једна географска ширина и једна дужина. Пробајте 38 -122, са размаком између њих.';
$ec_lang['lpn_georef_goto']='Иди на…';
$ec_lang['lpn_georef_twopt']='Користи две познате тачке';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_twopt_tip']='Поставите модел тачно када су познате праве географске ширине и дужине две тачке на цртежу. Одредите једну од њих, унесите њену географску ширину и дужину, а затим урадите исто за другу тачку. Положај, размера и заокрет израчунавају се из те две тачке. Притисните поново да откажете, или притисните Esc.';
$ec_lang['lpn_georef_twopt_pick1']='Одредите тачку на свом цртежу чију географску ширину и дужину знате.';
$ec_lang['lpn_georef_twopt_pick2']='Сада одредите другу познату тачку, што даље од прве.';
$ec_lang['lpn_georef_twopt_same']='То је тачка коју сте прво изабрали. Изаберите другу.';
$ec_lang['lpn_georef_twopt_done']='Модел сада стоји на две тачке које сте задали. Проверите га, а затим притисните дугме Задржи овај положај.';

// ---- The bottom pane (ROADMAP Task 434) ----
// One panel below the map, holding a tab for each thing that is read while the map is edited: the
// profile first, tables later. The toggle is on the toolbar because it is the strip a reader
// scans for "what else can this page show me".
$ec_lang['lpn_pane_toggle']='Доњи панел';
$ec_lang['lpn_pane_toggle_tip']='Прикажите или сакријте панел испод мапе. Садржи табелу за сваку врсту елемента и графиконе.';
$ec_lang['lpn_pane_resize']='Превуците да панел учините вишим или нижим';
$ec_lang['lpn_pane_tab_junctions']='Чворови';
$ec_lang['lpn_pane_tab_reservoirs']='Резервоари';
$ec_lang['lpn_pane_tab_tanks']='Тенкови';
$ec_lang['lpn_pane_tab_pipes']='Цеви';
$ec_lang['lpn_pane_tab_pumps']='Пумпе';
$ec_lang['lpn_pane_tab_valves']='Вентили';
$ec_lang['lpn_pane_tab_tip']='Уређујте елементе као табелу налик табеларном прорачуну. Колоне резултата се не могу уређивати. Пречице на тастатури погледајте у Помоћ, Напомене.';
$ec_lang['lpn_pane_popout']='Отвори у оквиру';
$ec_lang['lpn_pane_none']='Ова мрежа још нема ниједан од ових.';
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
$ec_lang['lpn_pane_text_attached']='Прикачено';
$ec_lang['lpn_pane_not_used']='Није коришћено';
// What a filtered table says above its rows, so hidden rows always have a visible cause. {q} is the
// query line, {n} how many rows are showing and {all} how many the table holds unfiltered.
$ec_lang['lpn_pane_filter_note']='Филтрирано по {q}. Приказано {n} од {all}.';
$ec_lang['lpn_pane_filter_clear']='Прикажи све';
// Added to the filtered table's line (Task 738): rows edited since Filter in table was pressed stay
// in the table even when they no longer match, dimmed and marked, until it is pressed again. {n} is
// how many. Worded as a label and a count so no plural form is needed.
$ec_lang['lpn_pane_filter_stale']='Редови који више не одговарају: {n}.';
// Not lpn_pane_none: the network may be full of pipes and none of them match the filter, which is a
// different fact and the one the reader needs.
$ec_lang['lpn_pane_filter_none']='Ништа у овој табели не одговара филтеру.';
// Selection only (Task 757): the Tables pane filtered to what is selected on the map. Parallel to
// lpn_pane_filter_note. The line names the Find filter too when both are on.
$ec_lang['lpn_pane_filter_sel_note']='Само избор. Приказано {n} од {all}.';
$ec_lang['lpn_pane_filter_sel_and']='Филтрирано по {q} и само избор. Приказано {n} од {all}.';
$ec_lang['lpn_pane_filter_sel_none']='Ниједан од изабраних елемената није у овој табели.';
$ec_lang['lpn_pane_sel_only']='Само избор';
$ec_lang['lpn_pane_sel_only_none']='Ниједан елемент није изабран. Прво изаберите елементе на мапи.';
// Show scenarios (Tom, 2026-10-05): the table's cell menu switch that lists every asset once per
// scenario, with a Scenario column after ID.
$ec_lang['lpn_pane_scn_show']='Прикажи сценарије';
// Two switches on the cell menu while Show scenarios is on (Tom, 2026-10-07): keep only the rows whose
// scenario holds a value of its own in this table, and keep only the open scenario's rows.
$ec_lang['lpn_pane_scn_ov_only']='Само сопствене вредности';
$ec_lang['lpn_pane_scn_cur_only']='Само тренутни сценарио';
$ec_lang['lpn_pane_inactive_show']='Укључи неактивну топологију';
// The line above a table while either switch is on, beside the filter's own Show all. {filters} is one
// or both of the two switch names, joined by a comma; {n} the rows showing, {all} the rows without them.
$ec_lang['lpn_pane_scn_filter_note']='{filters}. Приказано {n} од {all}.';
// The cell menu's item that removes the selected cells' scenario overrides, so each reads what its
// scenario inherits (Tom, 2026-10-06). Greyed when no selected cell holds one.
$ec_lang['lpn_ovm_child_ask']='Уклонити сопствене вредности подређених сценарија (укупно {n})?';
$ec_lang['lpn_ovm_child_tip']='Подређени сценарији замењују ову вредност (укупно {n}). Кликните да уклоните њихове сопствене вредности.';
$ec_lang['lpn_ovm_dot_clear']='Кликните да је уклоните.';
$ec_lang['lpn_ovm_dot_set']='Наслеђено. Кликните да то постане сопствена вредност у овом сценарију, са приказаном вредношћу.';
$ec_lang['lpn_pane_clear_override']='Уклони сопствену вредност';
// The tip on a table cell holding a value set in its row's scenario (Tom, 2026-10-06: "Demand alt.:
// Max day"). {category} is an lpn_alt_cat_* name; {alternative} is the alternative's name, which
// in Basic mode is its scenario's.
$ec_lang['lpn_pane_scn_alt_tip']='{category} алт.: {alternative}';
// The pin beside the ID in the first column. The ID itself was this control until 2026-09-19,
// underlined and turning link blue; the ID is an ordinary editable cell now and this is the way
// back to the map. It is the button's ONLY name, the button having no text, so it is both the tip
// and what a screen reader says, with the ID read after it.
$ec_lang['lpn_pane_goto_tip']='Зумирај и изабери';
$ec_lang['lpn_goto_on_map']='Прикажи на мапи';
$ec_lang['lpn_pane_select_on_map']='Изабери на мапи';
$ec_lang['lpn_pane_unselect_on_map']='Поништи избор на мапи';
$ec_lang['lpn_pane_print']='Штампај табелу';
// Tom, 2026-10-06. Copy with headings puts the heading line, unit included, above the selected cells; plain
// Copy never does. The two Export rows download the whole table as shown.
$ec_lang['lpn_pane_copy_heads']='Копирај са заглављима колона';
// Tom, 2026-10-07. File, Export to, ODS/XLSX/CSV file: a box asking which tables and which scenarios.
// {format} is ODS, XLSX or CSV, the file format's own name, never translated.
$ec_lang['lpn_export_table_title']='Извоз у {format}';
$ec_lang['lpn_export_table_current']='Тренутна';
$ec_lang['lpn_export_table_all']='Све';
$ec_lang['lpn_export_table_go']='Извези';
$ec_lang['lpn_export_table_scn_note']='Резултати се извозе само за последњи израчунати сценарио.';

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
$ec_lang['lpn_menu_project']='Вода';
// THE ONE MENU-BAR ITEM WITH A TIP (Task 499.02). The other five are the words every application
// uses; this one is ours, and the tip says what a person gains by opening it. **The value is TOM'S
// OWN FINAL WORDING, 2026-08-24, and it is set verbatim** -- an earlier draft added "under the map"
// to his sentence, which was both an edit he did not make and factually wrong: the transport sits in
// the TOOLBAR, above the map. Do not qualify this sentence again. The rule it states is in
// dev/looped-network-calculator-scope.md: every command lives in the menu bar, the transport is the
// one exception, and it is exempt because it is a position in a run rather than a command.
$ec_lang['lpn_menu_project_tip']='Све што је специфично за моделирање водоводне мреже (осим контрола за пуштање анимације)';
$ec_lang['lpn_tables_menu']='Табеле';
// Water > Morph (Task 781; Tom, 2026-10-14: *"I like the term 'Morph' (Transform) for this feature"*;
// first built as Change type, Tom, 2026-10-05: *"It would be nice to provide a tool under Water or Tables
// to Change node type for any asset, where if it has information that can't be ported to the new
// type, we alert and ask."*). The fly-out reuses lpn_tool_add_junction/_reservoir/_tank. The box it
// asks in lists one line per value lost: {id} is the asset's ID, {property} a field label the
// popup already uses, {value} the number or name with its unit, {scenario} a scenario's name.
// dev/asset-type.md.
$ec_lang['lpn_morph_menu']='Промени врсту';
$ec_lang['lpn_morph_tip']='Претворите изабране чворове у чворове потрошње, резервоаре или тенкове, или изабране везе у цеви, пумпе или вентиле. Сваки задржава свој ID, своје место, своје везе и сваку вредност коју има и нова врста. У Основи се мења сам елемент, а ако би нека вредност била изгубљена, прво ћете бити упитани. У сваком другом сценарију нова врста је сопствена вредност само у том сценарију, а вредности које има само нова врста почињу од Подешавања > Елементи > Почетне вредности.';
$ec_lang['lpn_morph_ok']='Промени';
// {ids} lists the selected assets of the other kind (nodes when a link type was chosen, and links
// when a node type was chosen), separated by commas.
$ec_lang['lpn_morph_other_kind']='Чвор се може променити само у другу врсту чвора, а веза само у другу врсту везе. Није промењено: {ids}';
// The Properties row shown where a scenario morphs the asset (Task 781): the type it is in this
// scenario, beside the override marker.
$ec_lang['lpn_field_type_tip']='Врста овог елемента у овом сценарију, постављена командом Промени врсту. Уклоните сопствену вредност да користите врсту матичног сценарија.';
$ec_lang['lpn_change_type_lost']='Ове вредности ће бити изгубљене:';
// The key to the lines under it (Tom, 2026-10-06: *"Provide a key for the loss report. 'ID: Lost entry'."*).
$ec_lang['lpn_change_type_key']='Сваки ред: ID: својство и вредност која би се изгубила';
$ec_lang['lpn_change_type_line']='{id}: {property} {value}';
$ec_lang['lpn_change_type_line_scenario']='{id}: {property} {value}, у сценарију {scenario}';
$ec_lang['lpn_change_type_line_alternative']='{id}: {property} {value}, у алтернативи {alternative}';
$ec_lang['lpn_change_type_more']='И још {n}.';
// Heads the lines a tank-to-reservoir or reservoir-to-tank change states rather than loses: the
// water surface is carried, so the new head or water depth is listed with its value.
$ec_lang['lpn_change_type_surface']='Ови задржавају површину воде тамо где је била. Напор резервоара је кота тенка плус дубина воде у њему, а дубина воде у тенку је напор резервоара минус његова кота:';
$ec_lang['lpn_change_type_meaning']='Ове контроле и правила проверавају чвор који се мења и читаће га другачије: чвор потрошње се проверава по притиску, а тенк или резервоар по нивоу воде.';
// The link half (Tom, 2026-10-06: "Proceed."). Each heads a list of "ID: entry" lines.
$ec_lang['lpn_change_type_born']='Ове вредности су нове и постављене као на новоцртаном елементу:';
$ec_lang['lpn_change_type_no_curve']='{id}: Нема криве напора пумпе, па пумпа не додаје напор док се не изабере крива, а извоз у .inp је записује као цев';
$ec_lang['lpn_change_type_becomes']='{id}: {property} {value}, у сценарију {scenario}, постаје {new}';
$ec_lang['lpn_change_type_customers']='Само цев опслужује потрошаче, па се ови потрошачи уместо тога повезују са чвором приказаним у загради, где је њихова потрошња већ примењена. Остају тамо где су нацртани, а њихова потрошња се не мења:';
$ec_lang['lpn_change_type_setting']='Ове контроле и правила задају или проверавају подешавање везе која се мења. Подешавање је друга величина на цеви, пумпи и вентилу, па ће ове читати другачије:';
$ec_lang['lpn_change_type_rules']='Ови редови правила именују везу по њеној врсти, а именоваће је по њеној новој врсти:';
$ec_lang['lpn_tables_menu_tip']='Прегледајте и уређујте елементе у табелама у доњем панелу.';
// The Run row's own tip, NOT lpn_time_run_tip: this row exists partly to answer "where is my Run
// button?" for somebody whose project recalculates by itself, and that sentence is not true of the
// toolbar button, which is the one that goes away.
// Edited by TGH 2026-09-07
$ec_lang['lpn_run_menu_tip']='Покреће симулацију. Није потребно док је у Подешавања, Прорачун, Решавач означено „Аутоматски израчунавај”. Када се ознака уклони, на траци алата се појављује дугме Израчунај.';
// ---- automatic recalculation (Task 467) ----
// "Simulation" rather than "network" or "results": it is the word EPANET uses for working a network
// out over time, and this switch is about the run, not about the drawing.
$ec_lang['lpn_settings_auto_run']='Аутоматски израчунавај';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_auto_run_tip']='Искључите ако је поновно израчунавање пресполо. Док је ово укључено, дугме Израчунај је сакривено.';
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
$ec_lang['lpn_time_run_slow']='Ова мрежа је требало {secs} s да се израчуна, а „Аутоматски израчунавај” је означено, па се израчунава после сваке измене. Да бисте то зауставили и приказали дугме Израчунај, уклоните ознаку „Аутоматски израчунавај” у Подешавања, Прорачун, Решавач.';
// Moved out of the suite-wide More menu, 2026-08-13 (Tom: "the walkthrough is a little
// incongruous... Should it go in the lpn menu instead?"). It should, for two reasons the More menu
// could not satisfy. The post is entirely about THIS calculator, so beside About/Install/Contact
// the plural read as "guides to the calculators" and overstated it; here it needs no qualifier.
// And every other menu-bar item acts on the project, while this one leaves the site -- unremarkable
// as a row inside Help, out of place as a sixth document verb.
$ec_lang['lpn_menu_help']='Помоћ';
// PLURAL is literally true and is not aspirational (Tom, 2026-08-13): the single post contains
// three use-case walkthroughs of this calculator. So the row links straight to the post; no blog
// label page is needed to make the plural honest.
//
// The post is in English and the label does NOT say so (Tom, 2026-08-13): "I am inclined to take my
// chances with automatic browser translators and not flag it as English." Browser translation is
// good enough on a blog page, and a permanent "(in English)" cost more, constantly, than the
// occasional reader who meets it untranslated.
$ec_lang['lpn_help_screenshots']='Галерија снимака екрана';
$ec_lang['lpn_help_walkthroughs']='Водичи';
// Replaces "Clear project" (Task 211). Tom, 2026-08-04: that command was a vestige of the days when
// this page held ONE project -- with tabs, emptying a project is not a thing anyone needs, because
// starting a new tab and closing the old one is the same act in fewer ideas. What is genuinely still
// wanted is emptying the DRAWING while keeping the project: duplicate a project, delete its network,
// keep its settings and its background image.
$ec_lang['lpn_edit_delete_network']='Обриши мрежу';
$ec_lang['lpn_confirm_delete_network']='Обрисати сваки чвор, цев и текстуалну ознаку у овом пројекту? Позадинска слика, назив пројекта и ваша подешавања се задржавају.';
// Find and replace (Tasks 420, 353 and 389). One panel does all three jobs: an exact ID lookup,
// which is what EPANET's Map Finder does; a condition on a value, which nothing else offers; and a
// write to everything the condition matched. **It is called by the standard name** -- Tom,
// 2026-08-24: "call it the standard 'Find and replace'. Do that under Edit. Very conventional,
// though deceptively understated for such a powerful thing, as always." The understatement is the
// point: a conventional name is what makes a powerful command findable by somebody who has never
// read a word about this page.
$ec_lang['lpn_find_menu']='Пронађи и замени';
// Copy and Paste properties (Task 782; Tom, 2026-10-12: a clipboard, no confirmation). Identity and
// placement are never pasted.
$ec_lang['lpn_copy_props_menu']='Копирај својства';
$ec_lang['lpn_copy_props_done']='Копирана су својства елемента {id}.';
$ec_lang['lpn_copy_props_no_overrides']='Нема сопствених вредности за копирање.';
$ec_lang['lpn_copy_props_done_ov']='Копиране су сопствене вредности елемента {id} у овом сценарију.';
$ec_lang['lpn_paste_alt_created']='Направљена је алтернатива {name} категорије {category} за овај сценарио.';
$ec_lang['lpn_paste_props_menu']='Налепи својства на избор';
$ec_lang['lpn_paste_props_off_none']='Ништа није копирано. Кликните десним тастером или дуго притисните елемент и изаберите Копирај својства.';
$ec_lang['lpn_paste_props_off_select']='Изаберите елементе на које се налепљује, а затим изаберите Налепи својства на избор.';
$ec_lang['lpn_paste_props_off_kind']='Ниједан изабрани елемент не може примити копирана својства.';
$ec_lang['lpn_tsb_menu']='Графикон временског низа';
// The map's right-click (and long press) menu on a Text and on a dragged label (2026-10-14). Edit text
// opens the in-place editor; Reset position sends a dragged label or an attached Text home.
$ec_lang['lpn_ctx_edit_text']='Уреди текст';
$ec_lang['lpn_ctx_reset_position']='Врати положај';
$ec_lang['lpn_ctx_reset_position_off_tip']='Може се вратити само ознака или прикачени Текст који је превучен са свог положаја.';
$ec_lang['lpn_tsb_off_tip']='Потребни су резултати проширеног периода. Поставите Укупно време рада у Подешавања, Прорачун, Време, и израчунајте.';
$ec_lang['lpn_tsb_close']='Затвори графикон';
$ec_lang['lpn_tsb_resize']='Превуците да промените величину';
$ec_lang['lpn_tsb_quantity']='Величина за приказ';
$ec_lang['lpn_tsb_max']='Затворите графикон пре отварања другог. Највише {n} остаје отворено.';
$ec_lang['lpn_paste_done_one']='Налепљена су својства елемента {id} на {to}. Промењених вредности: {n}.';
$ec_lang['lpn_paste_done_many']='Налепљена су својства елемента {id} на {m} елемената. Промењених вредности: {n}.';
$ec_lang['lpn_paste_skip_breakdown']='Није налепљено: {n} (потрошња је листа категорија).';
$ec_lang['lpn_paste_skip_valve']='Није налепљено: {n} (врсте вентила се разликују).';
$ec_lang['lpn_find_title']='Пронађи и замени';
$ec_lang['lpn_find_scope']='Шта претражити';
$ec_lang['lpn_find_scope_all']='Све';
$ec_lang['lpn_find_scope_source']='Извор';
$ec_lang['lpn_find_source_no_chemical']='Ниједна хемикалија се не прати, па ниједан чвор нема извор.';
$ec_lang['lpn_find_property']='Својство';
$ec_lang['lpn_find_condition']='Услов';
$ec_lang['lpn_find_value']='Вредност';
$ec_lang['lpn_find_btn']='Пронађи';
// THE TABLE FILTER (Task 597). {q} is the query line as the reader wrote it, {n} and {all} are
// whole numbers. Tom, 2026-09-06: "Maybe Find could have next to the Find button a Filter in tables
// button ... with a selector for which table." Task 708, 2026-09-23: the button sits on the
// same line as Find. R-197 (2026-09-25), after the selector was cut and Tom reported "We lost the
// selector now": "I think what is simplest and closest to what we have is a simple 'Filter in
// table' button ... I think it implies that we filter all tables insofar as we can if 'Everything'
// is selected." One button, no selector; which table(s) it fills follows the scope in
// buildFilterRow()/applyTableFilter(), never a control of its own.
$ec_lang['lpn_find_filter_btn']='Филтер у тренутној табели';
$ec_lang['lpn_find_filter_tip']='Прикажи само редове који одговарају пољу „Шта претражити“ изнад, у свакој претраженој табели.';
// The multi-table receipt, printed when "Everything" (or a typed compound query) filters more than
// one table at once: one {table}: {n} of {all} row per table the query could be asked of, joined
// into {rows} of the summary line below. Every number is a count already shown on the table's own
// banner; this line only says which tables got one.
$ec_lang['lpn_find_filter_row']='{table}: {n} од {all}';
$ec_lang['lpn_find_filter_summary']='Филтрирано по {q}. {rows}.';
// The one case a typed query can reach with no table left to fill: every property it names is one
// no table on this page carries (Everything.Connectivity, filtering junctions and reservoirs and
// tanks, does not reach this line; it is here for a future property that names nothing at all).
$ec_lang['lpn_find_filter_none']='Овај упит се не односи ни на једну табелу.';
// The conditions read as the middle of a sentence: "ID contains 12", "Pressure below 20".
// Keep them lowercase, so the three pull-downs read left to right, and keep them COPULA-FREE
// (Task 438 Wave 0): a finite verb has to agree with the property noun chosen in the select above
// it, and no one fixed fragment can agree with Diameter, Elevation and Status at once.
// **THE COMPARISON WORDS ARE EPANET'S** (Tom, 2026-09-06: "EPANET uses Below, Equal to, and Above
// for filter comparisons. I like this."). They were "greater than" and "less than" until the table
// filter shipped (Task 597), and one vocabulary across the two boxes is the whole point: a filter
// and a search that teach different words for one idea are two things to learn. The old spellings
// are still ACCEPTED by the query parser, so a line written down before the change still reads.
$ec_lang['lpn_find_op_contains']='садржи';
$ec_lang['lpn_find_op_equals']='једнако';
$ec_lang['lpn_find_op_gt']='веће од';
$ec_lang['lpn_find_op_lt']='мање од';
// A condition that takes no value: it asks whether the asset states this property at all.
$ec_lang['lpn_find_op_empty']='празно';
// {n} is a whole number.
$ec_lang['lpn_find_count']='Пронађено: {n}. Изаберите један да одете до њега.';
$ec_lang['lpn_find_shift_hint']='Shift+клик за укључивање или искључивање: додаје у избор ако тамо није, а уклања ако већ јесте.';
$ec_lang['lpn_find_none']='Ништа се не поклапа.';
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
$ec_lang['lpn_find_op_top']='{n} највиших';
$ec_lang['lpn_find_op_bottom']='{n} најнижих';
// EPANET's Map Finder calls this "Adjacent Links". Said plainly here: the pipes, pumps and valves
// that meet at the node you found.
$ec_lang['lpn_find_no_value']='Упишите шта тражите.';
// Task 540: the disconnected-node report. "Disconnected" is three different faults and each is
// said as a CONDITION on one property, so the report is the Find panel with a different condition
// rather than a second tool. Each op completes the sentence "Junction.Connection ___".
$ec_lang['lpn_find_prop_connection']='Повезаност';
$ec_lang['lpn_find_prop_demand_desc']='Опис категорије потрошње';
// **ALL FOUR ARE TOM'S OWN WORDS, 2026-08-26**, and so is the ORDER. His frame: *"I see two
// points, sources and this node. And I see either no connection (missing link) or no open
// connection."* Two points x two kinds of break, plus his original local question, is this menu.
// They NEST -- each row is the one above plus one more way to be cut off -- which is what a
// searcher wants: pick how wide to cast. Earlier wordings ("is cut off for any reason", "is
// behind closed links", "reaches no source") presented four mutually exclusive cases he did not
// recognise, and "is behind closed links" never said behind them RELATIVE TO WHAT. Do not restore.
$ec_lang['lpn_find_op_conn_unlinked']='нема веза на чвору';
$ec_lang['lpn_find_op_conn_noopen']='нема отворених веза на чвору';
$ec_lang['lpn_find_op_conn_nolinksource']='нема путање веза до извора';
$ec_lang['lpn_find_op_conn_noopensource']='нема отворене путање до извора';
// A result row prints the NARROWEST condition true of that node beside its id, because "no links"
// says more than "no open path to a source" and both are true of the same node. It prints the
// SAME four keys above with the first letter capitalized in code (findConnLabel()), not a second
// capitalized copy of each (Task 699, Tom 2026-09-30: "do the Find redesign").
// "None" is the good news a report is run for, so it is said out loud rather than left as a blank
// box.
$ec_lang['lpn_find_conn_none']='Сваки чвор је повезан.';
$ec_lang['lpn_find_conn_no_fixed']='Ова мрежа нема резервоар ни тенк, па нема извора до кога би се стигло. Може се тражити само нема веза на чвору и нема отворених веза на чвору.';
// Task 540: the query written as one line, above the Find button -- and typed into. The controls
// write it and it writes the controls, so it teaches the shape of a search by being operated from
// either end.
$ec_lang['lpn_find_query_tip']='Дата претрага као текстуални упит. Промена упита ажурира контроле изнад.';
$ec_lang['lpn_find_query_label']='Упит';
// Tom's own line, 2026-08-26, and "expandable" is his word: it says the grammar will grow.
$ec_lang['lpn_find_query_hint']='Комбинујте услове помоћу И, ИЛИ и ()';
// The two joining words. They are TRANSLATED, like every other word in the query line -- but the
// English spellings are accepted in every language as well, so a query pasted from a colleague or
// from our documentation still runs.
$ec_lang['lpn_find_q_and']='И';
$ec_lang['lpn_find_q_or']='ИЛИ';
// When the typed query says more than three pull-downs can say, the pull-downs LEAVE rather than
// stand there describing a search that is not the one about to run.
$ec_lang['lpn_find_q_aside']='Контроле не могу да изразе упит испод, па су сакривене.';
$ec_lang['lpn_find_q_restore']='Користи контроле уместо тога';
$ec_lang['lpn_replace_q_bad']='Овај упит се не може разумети, па се ништа не може променити. Прво га исправите изнад.';
// The parse errors. Each says what could not be understood and where, and NONE of them is followed
// by a search: a query that cannot be read searches nothing.
// {n} is a whole number; {w} is the word the reader typed; {list} is a comma-separated list of the
// words that would have worked.
$ec_lang['lpn_find_q_err_pos']='(на знаку {n})';
$ec_lang['lpn_find_q_err_empty']='Упит је празан, па се ништа неће претраживати.';
$ec_lang['lpn_find_q_err_scope']='Не постоји ништа што се зове {w} за претрагу. Пробајте једно од: {list}';
$ec_lang['lpn_find_q_err_dot']='Ставите тачку између онога што се претражује и његове особине, на пример Чвор.ID';
$ec_lang['lpn_find_q_err_prop']='Није особина за {scope}: {w}. Пробајте једно од: {list}';
$ec_lang['lpn_find_q_err_op']='Није услов за {prop}: {w}. Пробајте једно од: {list}';
$ec_lang['lpn_find_q_err_value']='Овај услов захтева вредност после себе: {op}';
$ec_lang['lpn_find_q_err_quote']='Ставите наводнике око текстуалне вредности: {w} није број.';
$ec_lang['lpn_find_q_err_quote_end']='Овај текст под наводницима нема завршни наводник.';
$ec_lang['lpn_find_q_err_close']='Ова заграда ( је отворена, али никада затворена.';
$ec_lang['lpn_find_q_err_open']='Ова заграда ) не затвара ништа.';
$ec_lang['lpn_find_q_err_end']='Овде се ништа није очекивало. Спојите две претраге помоћу {and} или {or}.';
// Replace (Task 389): the same search, plus a write. It sits inside the Find panel, so the heading
// says what the section does to the list above it rather than naming a second tool. "Assets" is the
// word this page already uses for its nodes and pipes.
$ec_lang['lpn_replace_title']='Промени оно што је пронађено';
$ec_lang['lpn_replace_prop']='Својство за промену';
$ec_lang['lpn_replace_value']='Нова вредност';
$ec_lang['lpn_replace_source']='Извор нове вредности';
$ec_lang['lpn_replace_asked']='Затражене коте за чворове ({n}). Резултати стижу када буду примљени.';
$ec_lang['lpn_replace_btn']='Замени';
// The count IS the confirmation: a bulk write reaches assets spread over a map the user is not
// looking at, so it is shown, and answered, before anything is written. {n} is a whole number.
$ec_lang['lpn_replace_preview']='Променити елементе ({n})?';
$ec_lang['lpn_replace_apply']='Промени их';
$ec_lang['lpn_replace_done']='Промењени елементи: {n}. Ово можете поништити у једном кораку.';
$ec_lang['lpn_replace_none']='Ништа се не би променило.';
$ec_lang['lpn_replace_no_value']='Упишите нову вредност.';
$ec_lang['lpn_replace_scope']='Изаберите изнад једну врсту елемента. Замени мења вредности само на тој врсти.';
// ---- the profile view (ROADMAP Task 409) ------------------------------------------------------
// A drawing of the ground and the hydraulic grade line along one chosen route through the network.
// {u} is a unit name, {n} a count and {len} a length; they are substituted, not concatenated, so a
// language that puts the unit somewhere else can.
$ec_lang['lpn_profile_menu']='Профил';
$ec_lang['lpn_graphs_menu']='Графикони';
// **THE SYNONYMS ARE IN dev/plain-sentences.md, THE CHANNEL MEANT FOR THEM.** They
// shipped as `lpn_profile_tip_syn` / `lpn_profile_title_syn` -- ordinary $ec_lang keys with no call
// site, which nothing rendered and which a sprint would have translated into 26 languages for
// nobody to read. Sprint 459's Wave 0 found them; Tom ruled the move on 2026-08-24 ("these _syns
// are really needed. Are they simply keyed wrong? I guess 1. My mistake."), which is the written
// permission a plain sentence requires. Same text, correct channel.
$ec_lang['lpn_profile_title']='Профил дуж путање';
// Task 433 -- the path chooser. The gesture is Google Directions': click the start node, move over
// the map to see the path, click to add a stop, double-click to finish.
$ec_lang['lpn_profile_draw_start']='Изаберите чвор где траса почиње.';
$ec_lang['lpn_profile_draw_more']='Пређите преко мапе да видите трасу. Изаберите чвор да га додате. Двоструки клик завршава. Esc отказује.';
$ec_lang['lpn_profile_draw_blocked']='Нема трасе од {a} до {b}. Изаберите други чвор.';
$ec_lang['lpn_profile_tap_start']='Додирните чвор где траса почиње.';
$ec_lang['lpn_profile_tap_more']='Додирните чвор да видите трасу. Притисните и држите да га додате. Двоструки додир завршава. Притисните Профил поново да откажете.';
$ec_lang['lpn_profile_say_idle']='Притисните Профил поново да изаберете нову трасу на мапи.';
$ec_lang['lpn_profile_none']='Још нема трасе. Притисните Профил поново да је изаберете на мапи.';
$ec_lang['lpn_profile_choose']='Изаберите почетни и крајњи чвор.';
$ec_lang['lpn_profile_no_path']='Ова два чвора нису повезана ниједном трасом.';
$ec_lang['lpn_profile_no_solve']='Још нема резултата, па је нацртана само линија терена.';
$ec_lang['lpn_profile_summary']='Чворова: {n}, дужина: {len} {u}';
$ec_lang['lpn_profile_axis_station']='Растојање дуж трасе ({u})';
$ec_lang['lpn_profile_axis_elev']='Кота и напор ({u})';
$ec_lang['lpn_profile_ground']='Површина терена';
$ec_lang['lpn_profile_hgl']='Пијезометарска линија';
// ---- Task 509: the two operations the control column took with it ----------------------------
// Task 506 removed the From/To pull-downs and the waypoint chips, and with them the only way to
// change ONE end of a path or take ONE node off it. They come back in an overlay box over the map,
// reached by this button, so the panel stays one line and the map keeps its full width. The four
// keys above (`_from`, `_to`, `_through`, `_clear`) are the box's own labels again.
$ec_lang['lpn_profile_edit']='Уреди';
$ec_lang['lpn_profile_edit_tip']='Промените један крај путање, или уклоните један чвор с ње, без поновног цртања целе путање.';
// **A POINTER/TOUCH PAIR, and the suffix is the VERB each one uses.** `_click` was `_say` until
// Tom read it (2026-08-27: *"What is '_say' supposed to mean? Don't you mean '_click'?"*). He is
// right: its twin is `_tap`, so the only thing the two names can honestly differ by is the word
// inside them, and `_say` named nothing at all.
$ec_lang['lpn_profile_edit_click']='Превуците било коју тачку на путањи да бисте је померили. Изаберите тачку коју сте додали да бисте је уклонили.';
$ec_lang['lpn_profile_edit_tap']='Превуците било коју тачку на путањи да бисте је померили. Додирните тачку коју сте додали да бисте је уклонили.';
$ec_lang['lpn_profile_edit_nowhere']='Тачка на путањи мора бити чвор. Путања је непромењена.';
// ---- Task 510: paths kept in the project, by name ---------------------------------------------
// A client report carries the same three or four profiles every time, so a path is worth keeping.
// {n} is a count, {name} a name the user typed and {ids} a list of node names; all substituted.
$ec_lang['lpn_profile_saved']='Сачуване путање';
$ec_lang['lpn_profile_new']='Нова сачувана путања…';
$ec_lang['lpn_profile_new_name']='Путања {n}';
$ec_lang['lpn_profile_rename']='Преименуј путању…';
$ec_lang['lpn_profile_delete']='Обриши путању';
$ec_lang['lpn_profile_open']='Отвори EPANET датотеку профила…';
$ec_lang['lpn_profile_file_done']='Профил је прочитан из датотеке: у овој мрежи је пронађено {used} од {total} чворова.';
$ec_lang['lpn_profile_file_missing']='Наведено у датотеци, али није у овој мрежи: {ids}.';
$ec_lang['lpn_profile_file_short']='Датотека именује мање од два чвора у овој мрежи, па нема профила за цртање.';
$ec_lang['lpn_profile_prompt_name']='Назив ове путање';
$ec_lang['lpn_profile_delete_confirm']='Обрисати сачувану путању {name}? Сам цртеж се не мења.';
$ec_lang['lpn_profile_none_saved']='Још нема сачуваних путања';
$ec_lang['lpn_profile_missing']='Сачувана путања {name} користи чворове којих нема у овом пројекту: {ids}';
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
$ec_lang['lpn_ts_menu']='Временски низ';
$ec_lang['lpn_ts_tip']='Прикажите графикон резултата за један или више елемената током симулације продуженог периода.';
$ec_lang['lpn_ts_title']='Вредности у зависности од времена';
$ec_lang['lpn_ts_group_nodes']='Чворови';
$ec_lang['lpn_ts_group_links']='Везе';
$ec_lang['lpn_pgraph_none']='Овај елемент нема резултата у тренутном прорачуну.';
// The Properties graph's own selector entry for a source share (Tom, 2026-09-30: "In selector, use
// 'Source share from {trace node}'"). Distinct from the shared lpn_result_source_share, which still
// labels the bare quantity everywhere else -- the Tables column, Find's property list, the Labels
// popover and the colour legend -- where naming the trace node in every heading would be clutter.
$ec_lang['lpn_pgraph_source_share_from']='Удео извора из {node}';
$ec_lang['lpn_result_pump_head_tip']='Напор који пумпа додаје од усиса до потиса, приказан као позитиван број. Решавач и EPANET датотеке га воде као негативан губитак напора.';
// The Full report puts every node and link in one table, where a node's Head column already sits, so a
// pump's column there says whose head it is. Elsewhere the pump's own row or tab says so, and lpn_result_pump_head is enough.
$ec_lang['lpn_report_pump_head']='Напор пумпе';
$ec_lang['lpn_ts_add']='Додај изабрано';
// Said out loud rather than ignored: a button that does nothing cannot be told from a broken one.
$ec_lang['lpn_ts_add_none']='Није пронађено ништа за додавање.';
$ec_lang['lpn_ts_clear']='Уклони све';
$ec_lang['lpn_ts_chip_tip']='Уклони {id} са графикона';
$ec_lang['lpn_ts_none']='Још ништа за приказ на графикону. Изаберите елементе на мапи и кликните на Додај изабрано.';
// The run belongs to EPANET alone, so this is also what a page whose engine is unreachable lands
// on; the status bar says why in that case, and lpn_time_no_period covers the project that has set
// no run time at all.
$ec_lang['lpn_ts_no_frames']='Још нема резултата продуженог периода. Притисните Израчунај да покренете симулацију.';
$ec_lang['lpn_ts_summary']='Елемената: {n}, извештајних тренутака: {steps}';
$ec_lang['lpn_ts_axis_time']='Протекло време';
// EPANET's Frequency Plot (Task 600): one value over every junction or every pipe, at the time the
// map shows, against the percent of them less than it. "Percent less than" is EPANET's own axis
// title. {n} and {total} are counts, {time} an elapsed time; all substituted, never concatenated.
// The Junctions/Pipes choice reuses lpn_pane_tab_junctions and lpn_pane_tab_pipes.
$ec_lang['lpn_freq_menu']='Учесталост';
$ec_lang['lpn_freq_tip']='Расподела учесталости за једно својство';
$ec_lang['lpn_freq_title']='Расподела вредности';
$ec_lang['lpn_freq_none']='Још нема резултата за ову вредност, па нема шта да се прикаже на графикону.';
$ec_lang['lpn_freq_summary']='Приказано: {n} од {total}';
$ec_lang['lpn_freq_summary_time']='Приказано: {n} од {total}, у {time}';
$ec_lang['lpn_freq_axis_percent']='Проценат мањи од';
// EPANET's Contour Plot (Task 600), drawn as a layer under the map rather than in a window of its
// own, from the pipes outward. {n} and {p} are counts, {k} and {i} numbers, {u} a unit symbol, {m} a
// distance in metres; all substituted. lpn_contour_buffer_unit follows the Buffer number box.
// lpn_contour_consent_1..4 are the terrain question's four paragraphs, reworded for what the contour
// plot sends: tile numbers for the network's area, not each node's latitude and longitude.
$ec_lang['lpn_contour_menu']='Изолиније';
$ec_lang['lpn_contour_tip']='Приказује контурни приказ на мапи: боје чворова се шире дуж цеви и поред њих, са означеним изолинијама. Отвара оквир за подешавање или искључивање.';
$ec_lang['lpn_contour_plot']='Контурни приказ';
$ec_lang['lpn_contour_show']='Прикажи графикон';
$ec_lang['lpn_contour_fill']='Попуна';
$ec_lang['lpn_contour_fill_tip']='Глатко стапа боје из једног разреда у следећи. Појасеви боје сваки разред из кључа боја равномерно.';
$ec_lang['lpn_contour_fill_smooth']='Глатко';
$ec_lang['lpn_contour_fill_bands']='Појасеви';
$ec_lang['lpn_contour_opacity']='Непровидност попуне';
$ec_lang['lpn_contour_lines']='Изолиније';
$ec_lang['lpn_contour_interval']='Интервал';
$ec_lang['lpn_contour_buffer']='Појас (× медијана дужине цеви)';
$ec_lang['lpn_contour_buffer_unit']='× медијана дужине цеви';
$ec_lang['lpn_contour_buffer_tip']='Докле боја допире од сваке цеви, као умножак медијане дужине цеви. Бледи у спољашњем делу.';
$ec_lang['lpn_contour_few']='Премало чворова за изолиније.';
$ec_lang['lpn_contour_support']='Контурни приказ: {n} чворова, интерполисано дуж {p} цеви и до {k} пута медијане дужине цеви поред њих. Без боје преко пумпи, вентила и затворених веза.';
$ec_lang['lpn_contour_support_lines']='Изолиније на сваких {i} {u}.';
$ec_lang['lpn_contour_too_many']='Превише изолинија на овом интервалу; повећајте га да би се нацртале.';
$ec_lang['lpn_contour_dem']='Терен између чворова из Mapbox DEM';
$ec_lang['lpn_contour_dem_tip']='Између чворова притисак постаје интерполисани напор умањен за висину терена из Mapbox DEM, па може пасти испод најнижег притиска у чворовима на брду на којем мрежа нема чвор. Терен схватите као контурну мапу, а не као геодетски снимак.';
$ec_lang['lpn_contour_support_dem']='Између чворова притисак је интерполисани напор умањен за коту терена из Mapbox DEM, узорковану отприлике на сваких {m} m.';
$ec_lang['lpn_contour_dem_failed']='Терен није могао да се прочита из Mapbox DEM, па се притисак интерполише само између чворова.';
$ec_lang['lpn_contour_consent_1']='Приказ притиска преко терена шаље подручје које ваша мрежа покрива, као бројеве Mapbox плочица мапе, на api.mapbox.com, да би се прочитала висина терена на том месту.';
$ec_lang['lpn_contour_consent_2']='Ово је друго питање од слика мапе иза вашег пројекта. Те слике само кажу где гледате. Ове плочице кажу где је ваша мрежа. Mapbox ће примити те бројеве плочица и вашу IP адресу. Ништа друго не шаљемо: ни име, ни цеви, ни пројекат. Не чувамо никакав запис о томе, и ништа се не чува на овом уређају осим вашег одговора на ово питање.';
$ec_lang['lpn_contour_consent_3']='Можемо ли да пошаљемо Mapbox-у бројеве плочица подручја ваше мреже?';
$ec_lang['lpn_contour_consent_4']='Ако одговорите не, све остало на овој страници ради потпуно као и сада, а контурни приказ се црта само између чворова. Памтимо одговор да, да не бисмо морали поново да питамо. Одговор не се уопште не чува.';
// EPANET's System Flow plot (Task 600). "System flow" is its Graph Selection name, "System flow
// balance" its window title, "Produced" and "Consumed" its series. The definition is its own code
// (Fgraph.pas GetSysFlow): junction and reservoir demands only, split by sign; tanks in neither.
// The axis reuses lpn_result_flow and lpn_ts_axis_time.
$ec_lang['lpn_sysflow_menu']='Биланс протока';
$ec_lang['lpn_sysflow_tip']='Приказује на графикону укупан произведени и укупан потрошени проток у функцији времена, током симулације продуженог периода. Тенкови нису ни у једном збиру, па где се две линије разилазе, тенкови се пуне или празне.';
$ec_lang['lpn_sysflow_title']='Биланс протока';
$ec_lang['lpn_sysflow_produced']='Произведено';
$ec_lang['lpn_sysflow_produced_tip']='Укупан проток у мрежу из резервоара и из негативних потрошњи.';
$ec_lang['lpn_sysflow_consumed']='Потрошено';
$ec_lang['lpn_sysflow_consumed_tip']='Збир сваке позитивне потрошње: вода узета из мреже у чворовима и сваки проток у резервоар.';
$ec_lang['lpn_view_units']='Јединице';
// Offered only when more than one file has unsaved changes, which is the only time it beats Save.
$ec_lang['lpn_file_saveall']='Сачувај све';
// {n} is a whole number. Assigned at creation as a real, renameable name -- and it is the LOWEST
// number not currently in use, so closing Project 2 makes the next new project Project 2 again. A
// counter that only ever went up would reach "Project 47" in an afternoon and read as a fault.
$ec_lang['lpn_project_numbered']='Пројекат{n}';
$ec_lang['lpn_project_copy_suffix']='(копија)';
$ec_lang['lpn_project_rename']='Преименуј';
// The File menu. "New" is the same act as the + tab, deliberately: one function, two doors.
$ec_lang['lpn_file_new']='Нови пројекат…';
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
$ec_lang['lpn_new_coordsys']='Координатни систем';
$ec_lang['lpn_new_coordsys_tip']='Изаберите координатни систем ваше мреже. Једини начин да промените овај избор је „Датотека, Конвертуј као…“ у нови пројекат, а та конверзија је приближна.';
// **DELETED 2026-09-25: lpn_new_coordsys_geo / lpn_new_coordsys_geo_tip.** Don't expose the word
// "projection" (dev/session-handoff.md RULINGS); once reworded, both were the identical string
// lpn_convas_epsg / lpn_convas_epsg_tip already carries, so the radio reuses those keys rather than
// keeping a second copy that could drift from Convert as's own wording of the same thing.
$ec_lang['lpn_new_coordsys_local']='Локални, шематски или прилагођени';
$ec_lang['lpn_new_coordsys_local_tip']='Није геореференцирано. Прикачите сопствену позадинску слику или ниједну.';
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
$ec_lang['lpn_crs_view']='Филтрирај по приказу карте';
$ec_lang['lpn_crs_view_tip']='Нуди само координатне системе који покривају место на које мапа тренутно гледа. Искључите ово да бисте прочитали читав списак.';
$ec_lang['lpn_crs_place']='Претрага по називу места';
$ec_lang['lpn_crs_place_tip']='Претраге се шаљу сервису за називе места OpenStreetMap-а, а дозвола се тражи први пут. Нови географски пројекат такође почиње на месту пронађеном овде.';
$ec_lang['lpn_crs_search']='Претражи';
$ec_lang['lpn_crs_name']='Филтер по називу координатног система';
$ec_lang['lpn_crs_name_tip']='Текст који филтрира списак: приказују се само координатни системи чији назив или EPSG код га садржи.';
$ec_lang['lpn_crs_list_tip']='Координатни системи који пролазе филтере изнад. Изаберите један, па притисните OK.';
// Said rather than left blank: a filter that is on and filtering nothing looks broken.
$ec_lang['lpn_crs_noview']='Још није претражено ниједно место, па се нуди читав списак. Претражите место изнад или зумирајте карту да бисте га сузили.';
$ec_lang['lpn_crs_count']='Приказано {n} од {total} координатних система.';
// The same count when the list is filtered by the whole network's extent (File, Convert as, Tom
// 2026-09-26: "should automatically filter EPSG CRSes for the displayed area or network extents"),
// so the reader knows why the list is short. The Filter by map view box above still shows them all.
$ec_lang['lpn_crs_count_network']='{n} од {total} координатних система покрива ову мрежу.';
// Shown beside a coordinate system in the chooser, and beside the chosen one in the New project box,
// when this page has no transform for it. Short on purpose: it sits at the end of a register name
// that can already run to 50 characters.
$ec_lang['lpn_crs_unplaceable_mark']='(нема мапе)';
// Shown beside WGS 84 (EPSG:4326) in the chooser only (Task 775), never on the status strip.
$ec_lang['lpn_crs_suggested_mark']='(предложено)';
// The same fact in a sentence: when such a project is created, and when Go to or place name search
// is used on one. File, Convert as says it in its own words (lpn_convas_no_transform).
$ec_lang['lpn_crs_unplaceable']='{crs} је један од неколико наведених координатних система без употребљивих података о пројекцији. То значи да мапа света, претрага назива места и DEM коте не раде. Ваше координате нису под утицајем.';
// What the status strip says when a project has no projection at all. The local grid is a plane the
// user declared the meaning of, and it sits nowhere on the Earth.
// **AND WHAT IT SAYS WHEN THE WORLD MAP IS ATTACHED BUT NAMES NO COORDINATE SYSTEM** (Tom,
// 2026-09-17). The custom georeference wizard defines a coordinate system of its own -- an anchor
// point, a scale and a turn -- and no register has a name or a number for it, so the strip says
// that it has one and that it is nobody's. Lower case: it is not a proper name.
$ec_lang['lpn_crs_unnamed']='неименован';
$ec_lang['lpn_crs_none']='Није геореференцирано';
// **THE ONE PLACE THIS PAGE NAMES A lat/lon PROJECT'S COORDINATE SYSTEM** (R-218/2026-09-25: Tom
// asked for WGS 84 (EPSG:4326) as an ordinary catalogue entry, so this now reads that entry
// (`crsDisplayName()` in js/looped-network.js) instead of carrying its own wording -- the register's
// own name for 4326 already says what R-218 needed said, and a second string that could drift from
// the catalogue's is one this page no longer needs.
// Edited by TGH 2026-09-07
// Task 584: the page-wide rule stated where it is decided. A new project gets the hard-coded
// defaults; a preference is a template FILE rather than an invisible saved setting.
// Edited by TGH 2026-09-07
$ec_lang['lpn_new_units_tip']='Пројекат чува сопствене јединице, па овај избор припада само овом пројекту и ништа се овде не чува као подешавање прегледача. Да бисте нове пројекте увек започињали на одређени начин, сачувајте празан пројекат као шаблон и сваки пут направите његову копију.';
// A worked example rather than an instruction, in the placeholder where an instruction would be
// read as the answer. Petaluma is the example js/lpn-search.js already uses.
$ec_lang['lpn_new_place_hint']='Петалума, Калифорнија';
// The button that does the thing. "Create", not "OK": a dialog's OK says nothing about what is
// about to happen, and this one makes a project.
$ec_lang['lpn_new_create']='Направи';
$ec_lang['lpn_file_open']='Отвори…';
$ec_lang['lpn_file_save']='Сачувај';
$ec_lang['lpn_file_saveas']='Сачувај као…';
$ec_lang['lpn_file_revert']='Врати';
// Recent files (Task 258). "Files", not "projects": a project you closed was discarded, but the file
// it was saved to is still on the disk, and that is what this list reopens.
$ec_lang['lpn_file_recent']='Недавне датотеке';
// Edited by TGH 2026-09-07
$ec_lang['lpn_recent_denied']='Дозвола за отварање те датотеке није дата, па није отворена.';
$ec_lang['lpn_recent_gone']='Датотека {file} није могла да се отвори. Можда је премештена, преименована или обрисана, па је уклоњена са списка недавних.';
// The tab strip. These are titles on small controls, so each has to stand alone with no sentence
// around it.
$ec_lang['lpn_tab_new']='Нови пројекат';
$ec_lang['lpn_tab_all']='Сви пројекти';
$ec_lang['lpn_tab_menu']='Мени пројекта';
$ec_lang['lpn_tab_duplicate']='Дуплирај';
$ec_lang['lpn_tab_move_left']='Помери улево';
$ec_lang['lpn_tab_move_right']='Помери удесно';
$ec_lang['lpn_tab_unsaved']='Није сачувано у датотеку';
$ec_lang['lpn_import_bad_file']='Та датотека није могла да се учита као пројекат сачуван са ове странице.';
$ec_lang['lpn_import_no_room']='Нема довољно слободног простора у складишту прегледача за додавање овог пројекта. Обришите пројекат који вам више није потребан и покушајте поново.';
// ---- EPANET .inp import (ROADMAP Task 196) ----
// The import REPORTS every difference between the file and what this page can hold, so each
// lpn_inp_drop_* key is one whole sentence naming one thing that changed and why. They are joined
// to a list of asset IDs at render time and to nothing else -- no key here is a fragment of
// another sentence, and none may become one.
// {file} is a file name; {nodes}, {links} and {units} are numbers and a unit name. Word order is
// the translator's to choose.
$ec_lang['lpn_dialog_ok']='У реду';
// **TASK 718** (Tom, 2026-09-25: *"We have three import items. It's probably time for an Import
// sub-menu."*). The three rows -- surveyed points, an EPANET file, and libraries -- now open as a
// fly-out off one row, the same submenu idiom Help > Toolbar already uses. Each row keeps its
// own existing key and tip; only this one row is new.
$ec_lang['lpn_file_import_menu']='Увези…';
$ec_lang['lpn_file_import_inp']='EPANET датотека…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_import_inp_tip']='Направите нови пројекат из EPANET датотеке или, када је пројекат отворен, ажурирајте га из датотеке. Датотека је или .inp формат извоза (пожељно) или изворни .net формат (крајње решење). Да бисте истовремено отворили и EPANET-MSX модел, изаберите и његову .msx датотеку.';
// The other direction (Task 281). A DOWNLOAD, so the word is Export rather than Save: this page
// keeps no handle on an `.inp` and never writes back to one.
// File > Export is a submenu (Tom, 2026-10-06), so its rows drop the verb the heading carries. The
// two keys above are what the rows were called before it.
$ec_lang['lpn_file_export_menu']='Извези…';
$ec_lang['lpn_file_export_item_inp']='EPANET датотека…';
$ec_lang['lpn_file_export_item_geojson']='GeoJSON датотека…';
$ec_lang['lpn_file_export_item_ods']='ODS датотека…';
$ec_lang['lpn_file_export_item_xlsx']='XLSX датотека…';
$ec_lang['lpn_file_export_item_csv']='CSV датотека…';
$ec_lang['lpn_file_export_tables_tip']='Преузмите табеле онако како их приказује панел Табеле, у једној радној свесци са листом за сваку табелу (и за сваки сценарио који изаберете), плус листом за сваку библиотеку која има ставке: обрасце, криве, типове цеви, фитинге, контроле и правила. Резултати су укључени само за последњи израчунати сценарио.';
$ec_lang['lpn_file_export_csv_tip']='Преузмите табелу онако како је приказује панел Табеле. Једна табела долази као једна CSV датотека без библиотека. Више табела или сценарија долази као једна zip датотека CSV датотека, са датотеком за сваку библиотеку која има ставке. Резултати су укључени само за последњи израчунати сценарио.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_export_inp_tip']='Преузмите ову мрежу као EPANET .inp датотеку (у zip датотеци са својом сликом, ако је има). Све што .inp формат не може да сачува биће накнадно наведено.';
$ec_lang['lpn_status_inp_exported']='Извезено: {file}.';
$ec_lang['lpn_status_inp_exported_picture']='Извезено: {zip}, који садржи EPANET датотеку {file}, њену позадинску слику {picture} и ворлд-фајл {world}. Распакујте сва три у исти фолдер, а затим тамо отворите .inp у EPANET-у; слика долази уз њега.';
$ec_lang['lpn_status_inp_exported_no_picture']='Извезено: {file}. Позадинска слика није могла да се сачува, па .inp не именује ниједну; у EPANET-у је додајте преко View > Backdrop > Load.';
// {n} is a whole number. Said plainly rather than hidden: a file that quietly loses a pump curve is
// the failure this whole feature exists to prevent.
$ec_lang['lpn_inp_export_flat_customers_inactive']='{n} од ових потрошача је придружено чвору који је неактиван у овом сценарију, па њихова потрошња није у датотеци.';
$ec_lang['lpn_inp_export_flat_inactive_controls']='Ове контроле и правила упућују на елемент који је неактиван у овом сценарију, па нису у датотеци: {ids}';
$ec_lang['lpn_inp_export_differences']='{n} ствари које .inp формат не може да сачува.';
$ec_lang['lpn_inp_export_difference_one']='Једна ствар коју .inp формат не може да сачува.';
$ec_lang['lpn_inp_export_refused']='Овај пројекат не може да се запише као EPANET датотека: {detail}';
// Task 772: File > Export DXF file. The model's data for AutoCAD and other CAD programs.
$ec_lang['lpn_file_export_item_dxf']='DXF датотека…';
$ec_lang['lpn_file_export_dxf_tip']='Преузмите ову мрежу за AutoCAD и друге CAD програме. Чворови се записују као блокови симбола; цеви, пумпе и вентили записују се као полилиније; а сваки елемент носи свој ID и вредности својстава, у јединицама пројекта, као атрибуте блока.';
$ec_lang['lpn_dxf_export_no_utm']='DXF датотека није записана: ова мрежа лежи ван географских ширина које покрива UTM (80° S до 84° N), а цртежу је потребна равна мрежа на којој ће бити нацртан.';
$ec_lang['lpn_dxf_export_refused']='DXF датотека није записана: претварање координата које је потребно није учитано. Проверите везу и покушајте поново.';
$ec_lang['lpn_dxf_export_failed']='DXF датотека није записана: грешка на овој страници је то спречила ({error}).';
// The read-me written into the file as a block of attributes, on a layer that does not plot; the
// file writes it in capital letters. Each says what
// the coordinates are and claims no coordinate system the file does not have. {unit} is a length
// unit as written in English (ft, m), not translated; {crs} is a coordinate system name with its EPSG code.
$ec_lang['lpn_dxf_note_grid']='Координате: X и Y овог пројекта, у {unit}. Координатни систем није наведен.';
$ec_lang['lpn_dxf_note_crs']='Координате: {crs}, тачно онако како их овај пројекат наводи.';
$ec_lang['lpn_dxf_note_geo']='Координате: {crs}, у метрима, а не географска ширина и дужина. Географске ширине и дужине пројекта претворене су у ту мрежу.';
$ec_lang['lpn_dxf_exported_geo']='Извезено {file}. Његове координате су {crs}, у метрима, а не географска ширина и дужина.';
// {prefix} is the layer-name prefix, C-WATR-MODL-; {example} is a whole layer name such as
// C-WATR-MODL-NODE-BASE.
$ec_lang['lpn_dxf_note_blocks']='Слојеви се називају {prefix}, шифра елемента, цртица и алтернатива, као у {example}. Сваки елемент је блок уметнут у размери 1 са атрибутима високим 1 јединицу; размерите блокове да бисте поставили висину текста. Сваки атрибут је видљив; атрибути једног елемента сложени су у колону поред његовог симбола.';
// {n} is a whole number; {max} is 2049. Each shortened value ends in three periods (...).
$ec_lang['lpn_dxf_note_shortened']='Вредности дуже него што DXF датотека дозвољава ({max} знакова): {n}. Свака је скраћена и завршава се са три тачке.';
// {n} is a whole number; {tag} is an attribute tag in capitals, BASE_DEMAND in English.
$ec_lang['lpn_dxf_note_categories']='Чворови са више од једне категорије потрошње: {n}. Њихов атрибут {tag} садржи збир основних потрошњи свих категорија.';
// GeoJSON export (Task 728). The command is worded like Export EPANET file. Positions in a GeoJSON
// file are always longitude and latitude (RFC 7946), so a project with no place on the Earth is
// refused and told how to get one, never written with an invented coordinate system.
$ec_lang['lpn_file_export_geojson_tip']='Преузмите ову мрежу као GeoJSON датотеку за QGIS, ArcGIS Pro и друге ГИС програме. Чворови, тенкови и резервоари су тачке, а цеви, пумпе и вентили су линије које прате своје тачке прегиба. Положаји су у географској ширини и дужини. Резултати су укључени само када је мрежа решена.';
// Workspace export and import (Tom, 2026-10-07). {file}, {n}, {r}, {u} and {version} are filled in by the page.
$ec_lang['lpn_file_export_item_workspace']='Радни простор…';
$ec_lang['lpn_file_export_workspace_tip']='Преузмите малу датотеку која садржи распоред ове странице: где се налазе панели, колоне табела и оквири, њихове величине и који су отворени, прикачени или скривени, плус опције приказа ове странице, као што је који се облачићи помоћи и картица при преласку показивача приказују. Ваши пројекти, подешавања пројекта и колачићи (језик, сагласност, јединице) нису у њој. Учитајте је на другом екрану или прегледачу преко Датотека, Увези, Радни простор.';
$ec_lang['lpn_file_import_workspace']='Радни простор…';
$ec_lang['lpn_file_import_workspace_tip']='Примените датотеку радног простора сачувану преко Датотека, Извези, Радни простор: распоред панела, колона табела и оквира и опције приказа ове странице, као што је који се облачићи помоћи и картица при преласку показивача приказују. Ваши пројекти и колачићи се не дирају.';
$ec_lang['lpn_workspace_exported']='Радни простор сачуван у {file}: {n} подешавања.';
$ec_lang['lpn_workspace_imported']='Радни простор примењен из {file}. Примењена подешавања: {n}. Враћена на подразумевана: {r}.';
$ec_lang['lpn_workspace_ignored']='Занемарене ставке јер нису препознате: {u}.';
$ec_lang['lpn_workspace_refused_unreadable']='Ова датотека није могла да се прочита као радни простор, па ништа није промењено.';
$ec_lang['lpn_workspace_refused_format']='Ово није датотека радног простора коју је сачувала ова страница, па ништа није промењено.';
$ec_lang['lpn_workspace_refused_newer']='Ову датотеку радног простора сачувала је новија верзија ове странице (формат {version}), па ништа није промењено.';
$ec_lang['lpn_workspace_confirm']='Заменити распоред радног простора у овом прегледачу распоредом из датотеке?';
$ec_lang['lpn_workspace_refused_storage']='Меморија прегледача је пуна или недоступна, па радни простор није примењен.';
$ec_lang['lpn_geojson_refused_local']='GeoJSON датотека садржи само географску ширину и дужину, а овај пројекат је нацртан на локалној мрежи без места на Земљи. Прво га геореференцирајте преко Мапа, Мапа света, Прикачи, а затим поново извезите.';
$ec_lang['lpn_geojson_refused_range']='Ови положаји нису исправне географске ширине и дужине: {detail}';
$ec_lang['lpn_geojson_refused_crs']='Координатни систем овог пројекта ({detail}) овој страници није познат, па се његови положаји не могу претворити у географску ширину и дужину. Користите Конвертуј као… да копирате пројекат у систем који ова страница познаје, а затим поново извезите.';
$ec_lang['lpn_geojson_refused_empty']='Још нема шта да се извезе. Прво нацртајте или отворите мрежу.';
$ec_lang['lpn_geojson_results_in']='Резултати са екрана су укључени.';
$ec_lang['lpn_geojson_results_out']='Резултати нису укључени, јер мрежа није решена.';
$ec_lang['lpn_inp_bad_file']='Та датотека није могла да се учита као EPANET мрежна датотека.';
// EPANET has two file formats. This one is about the BINARY .net that its Windows program saves;
// the way out named here always works, so keep the instruction in the message rather than leaving
// the reader to guess.
$ec_lang['lpn_net_bad_file']='Ово изгледа као EPANET .net датотека, али ова страница није успела да је учита. Отворите је у EPANET-у и користите тамошњу команду Датотека, Извоз, Мрежа да је сачувате као .inp датотеку, па увезите њу.';
$ec_lang['lpn_inp_report_heading']='Увезено {file}';
$ec_lang['lpn_inp_report_counts']='{nodes} чворова, резервоара и тенкова, {links} цеви, пумпи и вентила, у јединицама {units}.';
$ec_lang['lpn_inp_report_clean']='Све из датотеке је успешно пренето. Ништа није изостављено.';
$ec_lang['lpn_inp_report_label_anchor']='Текстуалне ознаке су постављене онако како их поставља EPANET, од њиховог горњег левог угла.';
// **R-219; Tom, 2026-09-24, answering R-190**: dropping the "These are already lat/lon" button in
// favor of typing 1 for Step 2's Ground distance field means both Import and Convert as have to say
// that door still exists. Shown for any file that lands as a plain XY drawing -- Feet, Meters, None
// or no [BACKDROP] line at all, never only "None" -- because none of those states a real coordinate
// system either. See showInpReport() in js/looped-network.js.
$ec_lang['lpn_inp_report_no_crs']='EPANET датотеке не садрже координатни систем, па ова датотека неће одмах бити геореференцирана. Да бисте је поставили на мапу света, користите Мапа, Мапа света… Да бисте конвертовали њене координате, користите Датотека, Конвертуј као…';
$ec_lang['lpn_inp_backdrop_attach']='Прикачи {file}…';
$ec_lang['lpn_inp_backdrop_attach_tip']='Веб страница не може сама да отвори придружену датотеку. Изаберите датотеку позадине да би била постављена како је наведено.';
$ec_lang['lpn_inp_backdrop_attached']='Прикачено: {file}, постављено тамо где датотека каже да припада.';
$ec_lang['lpn_inp_backdrop_attached_other']='Прикачено: {picked}, постављено тамо где датотека каже да припада. Датотека именује {file}, што је другачији назив.';
$ec_lang['lpn_inp_report_lead']='Ова страница не користи све што EPANET користи, али ништа у вашој датотеци се не одбацује. Испод је оно што ваша датотека садржи а ова страница чува без коришћења, и оно што је измењено приликом учитавања датотеке:';
$ec_lang['lpn_inp_drop_headloss']='Ова датотека не користи Hazen-Williamsову формулу. Ова страница израчунава по Hazen-Williamsu, па су бројеви храпавости цеви задржани тачно онако како су написани, али резултати овде се неће подударати са резултатима у EPANET-у.';
$ec_lang['lpn_inp_drop_tank_curve']='Ови тенкови немају праве (равне) стране: датотека даје њихов облик као криву. Крива се чува у оквиру Библиотеке, тенк и даље упућује на њу, а симулација током продуженог периода пуни и празни тенк по распореду који та крива даје. Један тренутак је исти у оба случаја, јер је водена површина ниво који датотека поставља. Пречник уписан у датотеци чува се уз криву и то је оно чиме се тенк без криве црта и решава.';
// Three outcomes a valve in a file can meet, one string each (Task 248 phase 2). Only the last is
// a loss; the first two are reported because the reader deserves to know what became of a valve
// their file states, not because anything was thrown away.
$ec_lang['lpn_inp_drop_tcv']='Ови пригушни вентили су пренети као пригушни вентили, са губитком наведеним у датотеци.';
$ec_lang['lpn_inp_drop_valve_active']='Ови вентили регулишу притисак или проток, а њихово стање се мења са хидрауличким условима. Пренети су без губитка података, а ова страница их решава.';
$ec_lang['lpn_inp_drop_valve']='Ови вентили су описани кривом или фиксним падом притиска, које ова страница није могла да задржи при увозу. Увезени су као отворене цеви, па је мрежа и даље повезана, али притисак и проток на тим местима нису контролисани.';
$ec_lang['lpn_inp_drop_cv']='У EPANET-у ове цеви пропуштају воду само у једном смеру. Пренете су као обичне цеви, па сада вода може да тече у оба смера кроз њих.';
$ec_lang['lpn_inp_drop_demands']='Ови чворови су имали више од једне потрошње. Потрошње су сабране у једну потрошњу коју ова страница чува.';
$ec_lang['lpn_inp_drop_patterns']='Ова страница није учитала обрасце потрошње, јер део странице који покреће симулацију током продуженог периода није учитан. Свака потрошња је број уписан у датотеци.';
$ec_lang['lpn_inp_drop_demand_pattern']='Ови чворови мењају своју потрошњу током прорачуна. Њихови обрасци су у потпуности пренети, а потрошња коју видите је она за тренутак који сат показује.';
$ec_lang['lpn_inp_drop_emitters']='Ови чворови имају коефицијент прскалице или цурења. Он је задржан и укључен је у прорачун, али га на овој страници тренутно нема где да видите или измените.';
$ec_lang['lpn_inp_drop_curve_long']='Ова крива пумпе имала је више од три тачке. Њена најнижа, средња и највиша тачка су задржане, јер ова страница прилагођава криву највише трима тачкама.';
$ec_lang['lpn_inp_drop_curve_missing']='Ова пумпа упућује на криву које нема у датотеци. Пумпа је пренета без криве, па не додаје напор.';
$ec_lang['lpn_inp_drop_head_pattern']='Ови резервоари се дижу и спуштају током прорачуна. Њихови обрасци су у потпуности пренети, а водени ниво који видите је онај за тренутак који сат показује.';
$ec_lang['lpn_inp_drop_pump_speed']='Ове пумпе раде брзином другачијом од оне при којој је измерена њихова крива, или мењају брзину током прорачуна. Брзина и њен образац су у потпуности пренети, а напор који видите је онај за тренутак који сат показује.';
$ec_lang['lpn_inp_drop_setting']='Ове цеви, пумпе и вентили носе подешавање које ова страница не може да сачува. Пренети су у отвореном стању.';
$ec_lang['lpn_inp_drop_rules']='Ова датотека садржи контроле засноване на правилима. Ова страница их чита и користи. Покрените прорачун помоћу EPANET решавача и правила ће бити примењена, при чему се сваки ниво, притисак и проток у њима претварају у јединице које овај пројекат приказује. Отворите Правила под Библиотеке да бисте прочитали или изменили правило. Чувају се тачно онако како их датотека наводи и биће поново уписана ако сачувате EPANET датотеку.';
$ec_lang['lpn_inp_drop_eps']='Ова датотека описује симулацију током продуженог периода. Део ове странице који покреће такву симулацију није учитан, па су пренети само почетни услови.';
$ec_lang['lpn_inp_drop_quality']='Ова датотека описује квалитет воде: почетне концентрације и брзине реакција у цевима и тенковима. Ова страница чита и користи те вредности. Изаберите хемикалију под Подешавања, Прорачун, Квалитет, а затим покрените модел да бисте израчунали концентрације дуж мреже током прорачуна. Редови се чувају и записују назад ако сачувате EPANET датотеку.';
$ec_lang['lpn_inp_drop_sources_mixing']='Ова датотека наводи где се хемикалија убризгава у мрежу и како се вода меша у сваком тенку. Сваки извор је приказан на чвору на коме се примењује, а сваки тенк приказује свој модел мешања. И једно и друго се користе када се мрежа покреће током укупног времена рада.';
$ec_lang['lpn_inp_drop_energy']='Ова EPANET датотека садржи податке за моделовање трошкова пумпања. Ова страница их чита и користи. Покрените прорачун помоћу EPANET решавача, а затим отворите Вода, Извештаји, Енергија пумпи да видите колико дуго је свака пумпа радила, коју снагу је трошила, коју енергију је потрошила и колико је то коштало. Редови се чувају и биће поново уписани ако сачувате EPANET датотеку.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_tags']='Ова датотека даје тагове неким од својих чворова, цеви или других елемената. Сваки таг је у потпуности пренет и налази се у својствима свог елемента, где га можете прочитати или изменити.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_report']='Ова датотека садржи EPANET-ова сопствена подешавања за форматирање извештаја који штампа. Извештај решавача можете прочитати овде, под Извештаји, Прорачун, али излази у стандардном формату решавача, а не у оном који та подешавања траже. Редови се чувају и биће поново уписани ако сачувате EPANET датотеку.';
$ec_lang['lpn_inp_drop_sections']='Ова датотека садржи одељак који ова страница уопште не чита. Ништа се овде не користи из њега. Чува се у целини и биће поново уписан ако сачувате EPANET датотеку.';
$ec_lang['lpn_inp_drop_comments']='Ови редови коментара у обрасцима ове датотеке нису учитани, јер ова страница нема где да их чува (на пример, између редова једног обрасца). Сваки образац је учитан у целини.';
$ec_lang['lpn_inp_drop_file_options']='Ова датотека упућује на помоћну датотеку: Map, која садржи координате, или Hydraulics, која садржи већ израчунату хидраулику. Ова страница не може да отвори ниједну од њих, па редови остају какви јесу и биће поново уписани ако сачувате EPANET датотеку.';
$ec_lang['lpn_inp_drop_other_options']='Ова датотека наводи опције које ова страница не чита. Ништа се овде не користи из њих. Чувају се и биће поново уписане ако сачувате EPANET датотеку.';
$ec_lang['lpn_inp_drop_net_options']='Ова EPANET .net датотека наводи подешавања за која ова страница нема контролу, па су њихове вредности овде наведене уместо да буду пренете. Све остало је пренето. Ако вам требају, отворите датотеку у EPANET-у и користите Датотека, Извоз, Мрежа да је сачувате као .inp датотеку, а затим увезите ту.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_net_emergency']='Ово је била EPANET .net датотека. То је сопствена пројектна датотека EPANET-а, нема објављен опис, а ова страница је чита тако што формат открива из примера датотека, па је користите само када немате ништа друго, а не као поуздан пут. .inp датотека је документован формат који чита сваки други програм: у EPANET-у користите Датотека, Извоз, Мрежа да бисте је записали, и увезите њу кад год можете.';
$ec_lang['lpn_inp_drop_backdrop']='Ова датотека наводи назив позадинске слике, али не садржи саму слику. Додајте је сами преко Датотека, Позадинска слика, Додај слику.';
$ec_lang['lpn_inp_drop_dangling']='Ове цеви наводе чвор којег нема у датотеци, па су изостављене.';
$ec_lang['lpn_inp_drop_units']='Јединица протока наведена у овој датотеци није позната овој страници, па је сваки број прочитан као галони у минути. Проверите сваки број пре него што користите резултате.';
$ec_lang['lpn_inp_drop_anchor_missing']='Овај текст је био прикачен за чвор, резервоар или тенк који није у датотеци. Унет је као слободан текст на месту где га је датотека поставила, и сада ништа не прати.';
$ec_lang['lpn_import_notes_heading']='Овај пројекат је учитан из EPANET датотеке. Део онога што та датотека садржи се чува, али се не користи на овој страници.';
// {name} is a project name; word order is the translator's to choose. Says where the user landed,
// the same way lpn_status_deleted_opened does -- an opened file becomes a NEW project here, and
// that is the part a user cannot see for themselves.
$ec_lang['lpn_status_imported']='Отворено {name} из датотеке, и додато у овај прегледач као нови пројекат.';
// Live file link (Task 195 Phase 2). Only reachable where the browser has the File System Access
// API -- Chromium today, not Firefox or Safari -- so a translator will not find these on every
// browser they test in. That is expected, not a bug.
// {file} is a file name and {name} a project name; word order is the translator's to choose.
$ec_lang['lpn_file_type_desc']='Пројектна датотека';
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
$ec_lang['lpn_file_upload_explain']='Овај прегледач не може да се повеже са датотеком, па је отварање датотеке овде заправо отпремање: пројекат се копира у овај прегледач, а једини начин да сачувате свој рад назад у датотеку јесте да је препишете преко Датотека, Сачувај као.';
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
$ec_lang['lpn_file_saveas_tip_download']='Чува путем подешавања преузимања (Download) вашег прегледача. Овај прегледач не може да се повеже са датотеком, па је Сачувај онемогућено и доступно је само Сачувај као. Ако је укључено подешавање прегледача „Питај где да сачувам сваку датотеку”, може се изабрати оригинална датотека и преписати.';
$ec_lang['lpn_status_uploaded']='Пројектна датотека је отпремљена. Веза са њом се не може одржати, па је једини начин да сачувате назад у њу коришћење Датотека, Сачувај као.';
$ec_lang['lpn_status_downloaded']='Преузето {file}. Овај прегледач не може да се повеже са датотеком, па овај пројекат остаје означен као несачуван у датотеку.';
$ec_lang['lpn_status_file_opened']='Отворено {file}.';
$ec_lang['lpn_status_already_open']='Та датотека је овде већ отворена као {name}, па је приказ пребачен на њу уместо отварања друге копије.';
$ec_lang['lpn_status_already_open_dirty']='Та датотека је овде већ отворена као {name}, са изменама које нисте сачували у њу. Приказ је пребачен на њу уместо отварања друге копије. Користите Датотека, Врати ако желите верзију са диска уместо тога.';
$ec_lang['lpn_status_saved']='Сачувано {file}.';
$ec_lang['lpn_status_reverted']='Поново учитано {file} са диска.';
// Nothing is written to a file except when the user asks (Task 211). Autosave to the file is gone on
// purpose: a program that writes your file behind your back takes away your right to walk away from
// a session. So these three carry the whole close/discard/revert conversation.
// {name} is a project name and {file} a file name; word order is the translator\'s to choose.
$ec_lang['lpn_close_save_confirm']='Сачувати ваше измене у {name} пре затварања?';
// A browser project is in no file at all, so closing it really is the end of it. Said plainly rather
// than softened -- this is the one destructive act left on the page.
$ec_lang['lpn_close_browser_confirm']='{name} се чува само у овом прегледачу. Ако га затворите без чувања у датотеку, трајно је изгубљен.';
$ec_lang['lpn_close_discard']='Затвори без чувања';
$ec_lang['lpn_cancel']='Откажи';
$ec_lang['lpn_revert_confirm']='Одбацити измене које сте направили и поново учитати {file} са диска?';
// A file project whose page has been reloaded. Browsers do not stay connected to a file across a
// page load, so the link is gone even though we still know the name. Says what to do, not just what
// happened.
$ec_lang['lpn_file_needs_reopen']='Овај пројекат потиче из {file}, али је веза са том датотеком изгубљена. Изаберите датотеку поново да бисте се повезали са њом.';
// Says what is still safe before it says what failed: the reassurance is the part a worried user
// needs, and it is true -- the browser copy is written on every edit regardless.
$ec_lang['lpn_file_write_failed']='Није успело уписивање у датотеку. Можда је премештена или преименована, или је дозвола повучена. Ваш рад је и даље сачуван у овом прегледачу.';
$ec_lang['lpn_file_changed_elsewhere']='Неко други је сачувао у ову датотеку откако сте је отворили, па би чување сада преписало његов рад. Користите Датотека, Сачувај као да сачувате своје измене у сопственој датотеци, или Датотека, Врати да одбаците своје и учитате њихове.';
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
$ec_lang['lpn_lock_somebody']='Неко други';
// Opening a file somebody else has open is a CHOICE, not a surprise (Task 211). One question at the
// moment of opening, with both real answers on it -- the way every drawing and document program has
// always done it.
$ec_lang['lpn_lock_open_heading']='{name} има ову датотеку отворену.';
$ec_lang['lpn_lock_open_readonly']='Отвори само за читање';
// "Create a copy", not "my own copy" (Tom, 2026-08-04): two projects cannot share one name, and
// "my own copy" quietly promises a personal one of everything -- the proliferation this page keeps
// trying not to encourage. "Create a copy" says what happens and claims nothing.
$ec_lang['lpn_lock_break']='Прекини њихово закључавање';
// **TASK 667(b): NOBODY IS ASKED FOR A NAME UNTIL A COLLEAGUE ACTUALLY WANTS THE FILE** (Tom,
// 2026-09-17). The page used to ask the FIRST user for initials the first time they saved, for a
// name nobody would ever read unless a colleague happened to collide with them -- and on a site
// with no login and no account, that reads as a registration. So the lock is taken anonymously and
// the four sentences below are what a second user gets instead: the ages, then the answers.
// **He conceded the trade rather than denying it** -- *"Of course saving initials with the lock is
// better. But asking user A for their initials the first time they save a file is a bit startling,
// not to mention easily confused with a login or account registration."* Asking up front is the
// REJECTED ALTERNATIVE, not an improvement waiting to be proposed.
$ec_lang['lpn_lock_open_inuse']='Изгледа да је ова датотека у употреби.';
$ec_lang['lpn_lock_open_care']='Да бисте избегли губитак података, пажљиво изаберите међу опцијама испод.';
// THREE AGES, EACH ITS OWN SENTENCE, AND EACH SAID ONLY WHERE IT IS KNOWN. A dialog that decides
// whether somebody interrupts a colleague must never carry a number it had to invent: an age the
// server has no record of is simply not stated. `lpn_lock_age_inuse` is the server's own clock;
// the other two are the holder's, reported with every heartbeat.
$ec_lang['lpn_lock_age_inuse']='У употреби је {x}.';
$ec_lang['lpn_lock_age_edited']='Последњи пут је измењена пре {x}.';
$ec_lang['lpn_lock_age_saved']='Последњи пут је сачувана пре {x}.';
$ec_lang['lpn_lock_age_never_saved']='У ову датотеку још ништа није сачувано.';
$ec_lang['lpn_lock_age_unknown']='Нема записа о томе колико дуго је у употреби, или када је последњи пут сачувана или измењена.';
// Four answers now, in Tom's own order, so the prose and the button row read the same way.
// **IN THE BUTTON ROW'S OWN ORDER** (2026-09-17): Ask, Open read-only, Break lock. The prose and
// the row have to read the same way down the page, or the sentence a person is reading is about
// a different button from the one their eye has landed on. Cancel is not described, because a
// Cancel that needed a sentence would not be a Cancel.
$ec_lang['lpn_lock_open_choices_ask']='„Питај” јавља ономе ко тренутно има ову датотеку отворену да бисте је ви желели, и не мења ништа друго. „Отвори само за читање” вам омогућава да је погледате и мењате шта год желите, без могућности да сачувате овде. „Прекини њихово закључавање” вам омогућава да сачувате преко датотеке; њихов несачувани рад се не губи, али више неће моћи да га овде сачувају, и можда ће неко морати ручно да споји то двоје.';
$ec_lang['lpn_lock_ask']='Питај';
// Asked at the one moment the name is useful. Nothing is written to this computer for it; the lock
// broker keeps it in that file's lock record for the holder to read (Tom, 2026-09-29, correcting a
// prompt that said "stored only in this browser").
$ec_lang['lpn_lock_ask_prompt']='Кога да наведемо као онога ко тражи? Унесите, на пример, своје иницијале. Чувају се уз закључавање ове датотеке на нашем серверу, за онога ко је има отворену, и бришу се у року од 30 дана.';
$ec_lang['lpn_lock_ask_sent']='Питали смо онога ко има ову датотеку отворену да је затвори. Видеће то за мање од минута, ако му је страница још отворена. Ништа друго се није променило, а датотека је и даље његова док је не затвори.';
$ec_lang['lpn_lock_ask_failed']='Ваша порука није могла да буде испоручена. Или нико тренутно нема ову датотеку отворену, или сервер није могао да буде достигнут.';
// **A CANCEL THAT LEAVES NO RESIDUE IS THE DEFECT** (ROADMAP Task 704, Ida's diagnosis). Backing
// out of the locked-file dialog used to say nothing at all, so a reader who pressed Cancel by
// reflex had no way to learn what had just been offered. It says what did not happen, and why.
$ec_lang['lpn_lock_open_cancelled']='Та датотека није отворена, и ништа овде није промењено. Неко други је још увек има отворену.';
// Task 747: a file copied outside this page keeps its original's document ID, and so its lock. Asked
// whenever this browser cannot guarantee it already knows the file (Tom, 2026-09-30). {date} is when
// the ID was minted, in the visitor's own regional date-time format.
$ec_lang['lpn_copy_title']='Означити датотеку као нову копију?';
$ec_lang['lpn_copy_body']='Ова датотека каже да је направљена {date}, а овај прегледач је не препознаје. Да ли је ово оригинална датотека (задржава исто закључавање) или копија (прави ново закључавање)?';
$ec_lang['lpn_copy_body_nodate']='Овај прегледач не препознаје ову датотеку. Да ли је ово оригинална датотека (задржава исто закључавање) или копија (прави ново закључавање)?';
$ec_lang['lpn_copy_original']='Оригинал; задржи исто закључавање';
$ec_lang['lpn_copy_copy']='Копија; направи ново закључавање';
// What "Original" does when the file's id is already open in a tab here with a different file:
// switch to the tab, without changing the tab's file.
$ec_lang['lpn_copy_kept_link']='Отворено {name} као оригинал, премештен на ново место. Сачувај сада уписује у ову датотеку.';
// Tom, 2026-10-05: the copy is saved the moment it is chosen, so nobody has to remember to.
$ec_lang['lpn_copy_opened']='Отворено {file} као копија и сачувано, са новим закључавањем.';
// Said only when that save did not happen (permission refused, file gone); the tab stays unsaved.
$ec_lang['lpn_copy_opened_unsaved']='Отворено {file} као копија, са новим закључавањем које ће бити сачувано при следећем чувању датотеке.';
// The other end of the back channel, shown to the holder.
$ec_lang['lpn_lock_requested']='{name} би желео/ла да уреди ову датотеку. Када будете спремни, сачувајте свој рад и користите Датотека, Затвори пројекат да је предате.';
$ec_lang['lpn_ago_seconds']='{n} секунди';
$ec_lang['lpn_ago_minutes']='{n} минута';
$ec_lang['lpn_ago_hours']='{n} сати';
$ec_lang['lpn_ago_days']='{n} дана';
$ec_lang['lpn_ago_unknown']='непознато време';
// ---- The message log (ROADMAP Task 704) ----
// A notice is on screen for eight seconds and is then gone; these name the place it went. Kept in
// memory only, for as long as the page is open.
$ec_lang['lpn_msglog_name']='Поруке';
$ec_lang['lpn_msglog_heading']='Недавне поруке';
$ec_lang['lpn_msglog_empty']='Још нема порука.';
// The wrapper around lpn_ago_seconds and its siblings, so a language can put the word for "ago"
// wherever its own grammar wants it.
$ec_lang['lpn_msglog_ago']='пре {x}';
$ec_lang['lpn_msglog_note']='Најновије прве. Ова страница чува последњих {n} порука док је отворена, а ништа се не чува на вашем рачунару.';
// Read-only means read-only: it never turns itself back into an editable file while you are looking
// at it, and it never offers to save over the other person\'s file. It cannot -- their file has moved
// on since you opened it, so writing yours over it would destroy their work. What you CAN do is
// everything else, including changing the network and keeping it as a file of your own.
$ec_lang['lpn_lock_readonly_banner']='Само за читање: {name} има ову датотеку отворену. Овде можете да мењате шта год желите, али не можете да сачувате. Користите Датотека, Сачувај као да сачувате у другу датотеку.';
// Opening a file we could not lock is the moment of danger (Tom, 2026-08-03): from then on nothing
// stops a colleague editing the same file. Editing still works -- an unreachable server must never
// take the calculator away -- so this warns rather than blocks, and promises the follow-up that
// lpn_lock_restored keeps.
$ec_lang['lpn_lock_unavailable']='Пажња: није успело повезивање са сервером ради провере или креирања закључавања на овом пројекту, па ништа не спречава колегу да истовремено уређује исту датотеку. Бићете обавештени када закључавање поново проради.';
$ec_lang['lpn_lock_storage_error']='Пажња: ова страница не може да сачува записе закључавања, па ништа не спречава колегу да истовремено уређује исту датотеку. Ово је грешка у подешавању на серверу, коју овде не можете исправити — фасцикла закључавања није уписива за веб сервер.';
$ec_lang['lpn_lock_full_error']='Пажња: овој страници је понестало простора за бележење ко има који пројекат отворен, па ништа не спречава колегу да истовремено уређује исту датотеку. Ово је грешка у подешавању на серверу, коју овде не можете исправити.';
$ec_lang['lpn_lock_not_asked']='Закључавање не ради за овај пројекат, па ништа не спречава колегу да истовремено уређује исту датотеку. Овај пројекат још нема идентификатор, а чување у датотеку му га додељује.';
$ec_lang['lpn_lock_restored']='Закључавање је поново успостављено и ова датотека сада може да се сачува.';
$ec_lang['lpn_lock_dismiss']='Сакриј ову поруку';
// Shown once per browser, before the first file picker opens. Three short paragraphs on purpose:
// this is the one place the whole file-and-lock idea is explained, and it has to survive translation
// into 26 languages, so it says one thing per sentence and avoids every word of jargon it can.
$ec_lang['lpn_file_training_1']='Пројекат ће бити сачуван у датотеци на овом рачунару. Чува се само када га сачувате, и ни у једном другом тренутку.';
$ec_lang['lpn_file_training_2']='Да две особе никада не би истовремено уређивале једну датотеку, ова страница прати ко је има отворену. Ако је неко други већ има, и даље можете да је отворите и погледате, или да задржите сопствену копију.';
// Said BEFORE it happens, because it is alarming and unexplained when it happens (Tom, 2026-08-04:
// "hawsedc.com will be able to edit ... is a canned browser warning whose confusing meaning we
// cannot fix"). He is right that we cannot fix it -- it is the browser asking, in the browser\'s
// own words, and there is no way to reword it, suppress it, or pre-approve it. What we CAN do is
// warn that it is coming and say it is normal, which is what this line is for.
$ec_lang['lpn_file_training_permission']='Приликом првог чувања, ваш прегледач ће питати да ли ова страница сме да уређује датотеку. То питање долази од прегледача, а не од нас, и одговарање са да је оно што омогућава да Сачувај упише ваш рад назад. Обично се пита само једном по датотеци.';
// Corrected 2026-08-04: the old wording said anyone you SEND THE FILE TO can see this name, which is
// false -- the name is never written into the project file. It is held in this browser and on this
// site, and it is shown to whoever opens the SAME file. That is still public enough to be worth
// saying, so the warning stays and only the claim changes.
// Recovery when the linked file has moved, been renamed, or been deleted. The button does the
// finding; the message never tells someone to go hunting through a menu.
$ec_lang['lpn_file_relink']='Изаберите датотеку поново';
$ec_lang['lpn_file_reconnect']='Поново се повежи са овом датотеком';
$ec_lang['lpn_file_reconnect_alert']='Овај пројекат потиче из {file}. Вашем прегледачу је поново потребна ваша дозвола пре него што може да пише у њу. Поново се повежите испод.';
// Read-only means read-only, so Save as from a read-only project refuses the file it came from --
// the one file it must never write. handle.isSameEntry() is what makes this checkable at all.
$ec_lang['lpn_saveas_same_file']='То је иста датотека коју неко други има отворену, па се не може преписати. Изаберите другу датотеку или друго име.';
$ec_lang['lpn_saveas_overwrites_project']='Та датотека већ садржи други пројекат, {name}. Чување овде га потпуно замењује. Наставити?';
$ec_lang['lpn_saveas_overwrites_newer']='Та датотека се променила откако сте је последњи пут видели, па је скоро сигурно да је неко други сачувао у њу. Чување овде замењује њихову верзију вашом. Наставити?';
// The "Save to file every N seconds" setting and its 60-180 second range are GONE (Task 211). One
// number was doing three jobs -- the write interval, the lock heartbeat, and the how-long-until-a
// -colleague-may-take-over threshold -- so the range was protecting a coupling rather than the user.
// Nothing is written to a file on a timer any more, so there is no interval to set.
$ec_lang['lpn_prompt_project_name']='Назив за овај пројекат';
// Closing the CURRENT project opens the most recently updated survivor, so a network the user did
// not ask for appears. Tom, 2026-07-31: do NOT warn beforehand -- say afterwards where you landed.
// (Task 211 renamed the act from Delete to Close: closing IS the removal, and there is no longer a
// separate Delete for it to be confused with.)
// {closed} and {opened} are project names; word order is the translator's to choose.
$ec_lang['lpn_status_closed_opened']='Затворено {closed}. Сада приказано {opened}.';
$ec_lang['lpn_status_closed_empty']='Затворено {closed}. Покренут нови празан пројекат.';
$ec_lang['lpn_storage_full']='Није сачувано. Складиште прегледача је пуно или недоступно, па ће ваше недавне измене бити изгубљене када затворите ову картицу.';
$ec_lang['lpn_storage_unreadable']='Није сачувано. Овај пројекат није могао да се прочита из складишта прегледача. Сачувана копија остаје потпуно непромењена и неће бити преписана, тако да се ништа на овој картици тренутно не чува. Отворите датотеку или направите нови пројекат да бисте наставили с радом.';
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
$ec_lang['lpn_about_credits']='Заслуге';
$ec_lang['lpn_about_source']='Изворни кôд';
$ec_lang['lpn_help_welcome']='Почетна страница';
$ec_lang['lpn_about_license']='Лиценцирано под лиценцом GNU General Public License v3.0 или новијом.';
$ec_lang['lpn_about_dedication']='Вољен си и цењен заувек, немаш чега да се бојиш и не упропашћујеш све.';
$ec_lang['lpn_notes_1_term']='Како се решава';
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
$ec_lang['lpn_notes_1_def']='EPANET решавач подразумевано решава мрежу. Када је постављено укупно време рада, сваки временски корак извештаја израчунава се редом: тенкови се пуне и празне, потрошње прате своје обрасце, а трака алата репродукује прорачун. Са означеним <strong>Користи уграђени решавач када је могуће</strong>, решење у једном тренутку може уместо тога решити уграђени решавач, али симулацију током продуженог периода увек решава EPANET решавач.';
$ec_lang['lpn_notes_2_term']='Шта не ради';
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
$ec_lang['lpn_notes_2_def']='Ударни талас и хидраулички удар нису моделовани: сви резултати важе за стационарно или споро променљиво струјање, а не за прелазни таласни притисак изазван наглим затварањем вентила. <strong>Старост воде</strong>, праћење извора, једна хемикалија која реагује и квалитет воде са више врста из приложене EPANET-MSX датотеке јесу моделовани.';
$ec_lang['lpn_notes_3_term']='Чување пројеката';
$ec_lang['lpn_notes_3_def']='Сваки пројекат је картица, и свака картица се чува у овом прегледачу током рада. Брисање података прегледача брише их све, зато чувајте свој рад у датотеци: <strong>Датотека</strong>, <strong>Сачувај као</strong>. Звездица на картици значи да она садржи измене које нису у датотеци, а затварање те картице прво пита. Ништа се никада не уписује у датотеку осим ако се не изабере <strong>Сачувај</strong> или <strong>Сачувај као</strong>. У неким прегледачима пројекат се повезује са датотеком у коју је сачуван, и <strong>Датотека</strong>, <strong>Сачувај</strong> од тада уписује назад у ту исту датотеку; у другима веза није могућа, па је <strong>Сачувај</strong> онемогућено и доступно је само <strong>Сачувај као</strong>. Овај сајт води евиденцију ко има отворену пројектну датотеку, како двоје људи не би преписивали једно преко другог. Отварање датотеке коју колега већ има отворену нуди <strong>Питај</strong>, <strong>Отвори само за читање</strong> и <strong>Прекини њихово закључавање</strong>. Ако се сервер не може достићи, упозорење каже да други корисник може уређивати исту датотеку истовремено.';
// Pump curve documentation (Tom, 2026-07-30: "How should we document the curve equations?").
// It lives in the Notes list, not in the pump popup: the popup is a small floating panel that has
// to stay readable on a phone, while the Notes section is already this page's documentation home,
// prints with the page, and is translated with everything else. **The popup no longer carries even
// a pointer to here** (Tom, 2026-09-06): it holds a curve REFERENCE and nothing else, and the
// Library's Curves section is where a curve is read and edited.
// H and Q are symbols -- keep them as they are in every language.
$ec_lang['lpn_notes_5_term']='Крива пумпе';
// Edited by TGH 2026-09-07
$ec_lang['lpn_notes_5_def']='Крива пумпе уноси се у <strong>Вода</strong>, <strong>Библиотеке</strong>, као крива врсте <strong>Напор пумпе</strong>, а пумпа наводи ту криву у оквиру <strong>Својства</strong>. Оба решавача је читају као што је чита EPANET. Једна тачка користи EPANET-ово правило: напор при нултом протоку је 1.33334 пута унети напор, а највећи проток је 2 пута унети проток. Крива од једне тачке и крива од три тачке која почиње при нултом протоку уклапају се као H = H₀ − aQ^b, где је H напор који пумпа додаје, а Q проток кроз њу, а ред <strong>Једначина</strong> показује то уклапање. Свака друга крива (две тачке, три тачке које не почињу при нултом протоку, или четири и више тачака) користи се као праве линије између својих тачака, а прва и последња линија се продужавају изван крајева криве. Пумпа без наведене криве не додаје никакав напор. Крива се не прекида тамо где напор достигне нулу, па проток већи од оног који крива може да испоручи даје негативан напор. Решење је већа пумпа или мања потрошња, а не другачија крива.';
// WAS "Planned additions", NAMING THREE THINGS THAT NOW SHIP (scenarios, result tables, .inp
// export). A planned-additions list is stale the moment it is right, and it tells a returning
// user the tool is less capable than it is, so this slot now points at what is here instead.
// The invitation it used to carry lives in Help > Fix something.
$ec_lang['lpn_notes_6_term']='Помоћ за колоне табеле';
// The Paste as new rows row (R-312) went with the command (Tom, 2026-12-21: one Paste, the ID decides).
// **GESTURE FIRST, THEN ACTION, SINCE 2026-10-06** (Ida, User guide): the cells were
// swapped in all 27 files, by script and unchanged, so this table reads in the same order as the
// key-then-action tables beside it (lpn_notes_7_def, lpn_hotkeys_map_def).
$ec_lang['lpn_notes_6_def']='<table class="lpn-notes-table"><tbody><tr><td>Кликните заглавље</td><td>Изабери колону</td></tr><tr><td>Ctrl+клик или Shift+клик на друго заглавље</td><td>Додај или прошири избор колона</td></tr><tr><td>Превуците или користите <strong>Управљај колонама…</strong> у менију десног клика или ⋮</td><td>Помери (промени редослед) изабране колоне</td></tr><tr><td>Лебдите изнад горњег угла заглавља, или изаберите или уђите у заглавље тастером Tab</td><td>Мени ⋮ и стрелица за сортирање.</td></tr><tr><td>Десни клик на заглавље или мени ⋮ у горњем десном углу заглавља</td><td>Сакриј, <strong>Прикажи све</strong>, или управљај видљивошћу и редоследом</td></tr><tr><td>Иконица стрелице у горњем десном углу заглавља</td><td>Сортирај по колони</td></tr></tbody></table>';
$ec_lang['lpn_notes_7_term']='Пречице на тастатури за табелу';
// Ctrl+Shift+V (Tom, 2026-12-21): Paste as new rows went with one Paste, the ID decides; Ctrl+Shift+V is plain text, the browser's own meaning.
$ec_lang['lpn_notes_7_def']='<table class="lpn-notes-table"><tbody><tr><td>Тастери стрелица</td><td>Кретање.</td></tr><tr><td>Tab, Enter</td><td>Завршава унос и прелази једну ћелију удесно (Tab) или надоле (Enter).</td></tr><tr><td>Shift+Tab, Shift+Enter</td><td>Прелази једну ћелију уназад (Shift+Tab) или нагоре (Shift+Enter).</td></tr><tr><td>Shift+тастери стрелица</td><td>Проширује избор.</td></tr><tr><td>Ctrl+C</td><td>Копира избор.</td></tr><tr><td>Ctrl+D</td><td>Попуњава избор надоле од његовог горњег реда.</td></tr><tr><td>Ctrl+Enter</td><td>Попуњава избор вредношћу активне ћелије.</td></tr><tr><td>Ctrl+A</td><td>Бира целу табелу.</td></tr><tr><td>Ctrl+Shift+V</td><td>Налепљује као обичан текст, по положају, почев од ћелије. Једино лепљење које може променити ID.</td></tr><tr><td>Ctrl+Shift+PageDown, Ctrl+Shift+PageUp</td><td>Прелази на следећи или претходни језичак, било да је табела или график.</td></tr><tr><td><strong>Delete</strong></td><td>Брише активну ћелију. Да обришете изабрани опсег, кликните десним тастером и изаберите <strong>Обриши</strong>.</td></tr><tr><td>F2</td><td>Отвара ћелију за уређивање.</td></tr><tr><td>Esc</td><td><strong>Откажи</strong> уређивање.</td></tr></tbody></table>';
// COLOR BAND LIMITS ARE FROZEN, NOT LIVE (Task 448). Tom, 2026-08-19: *"colors are subconsciously
// expected to be stable through an animation... recomputing at each time step gives a wrong
// impression of the system. In this we are ratifying EPANET."* The mechanism is
// settings.colorFrozenBreaks in js/looped-network.js.
$ec_lang['lpn_notes_color_term']='Границе опсега боја остају исте';
$ec_lang['lpn_notes_color_def']='<strong>Границе опсега боја</strong> постављају се када се изабере метода расподеле података. Не постављају се поново у сваком временском кораку, јер би то учинило да боје у сваком кораку значе нешто ново, а то не помаже визуелизацији система. Сценарио приказује границе Основе. EPANET ради на исти начин. Да бисте добили нове границе, изаберите методу поново или упишите границе.';
$ec_lang['lpn_notes_engine_term']='Која верзија EPANET-а покреће ову страницу';
$ec_lang['lpn_notes_engine_def']='EPANET решавач на овој страници је OWA-EPANET 2.3.5, издат 20. фебруара 2025. EPANET развија Open Water Analytics, заједница која сарађује са америчком Агенцијом за заштиту животне средине (EPA), која је издала верзију 2.2.0 у децембру 2019. Извештај о прорачуну га зове 2.3.05 јер механизам последњи број пише са две цифре. До ове странице долази преко epanet-js 0.9.0 аутора Luke Butler, под MIT лиценцом, и ради унутар вашег прегледача: ваша мрежа се никада не шаље на решавање негде другде.';
// The Notes example (Task 785). Held by dev/lpn-spike/user-guide-notes-harness.js.
$ec_lang['lpn_guide_nt_example_term']='Пример на Net1: пумпа ван своје криве';
$ec_lang['lpn_guide_nt_example_def']='Отворите пример Net1 и изаберите <strong>Вода</strong>, <strong>Библиотеке</strong>. Крива 1, Pump Curve for Pump 9, има једну тачку, 1500 gpm при 250 ft. Напор при нултом протоку је 333.3 ft, а највећи проток је 3000 gpm. При 3500 gpm, што је иза краја криве, крива даје напор од −120.4 ft. EPANET решавач пријављује исти тај напор, губитак од 120.4 ft преко пумпе, и упозорава да пумпе не могу да испоруче довољан проток или напор.';
// The user manual's own entry (Task 785). Held by dev/lpn-spike/user-guide-own-harness.js.
$ec_lang['lpn_guide_own_example_def']='<p>Отворите пример Net1, притисните Ctrl+K и укуцајте critical. Менији приказују ред <strong>Анализа критичности…</strong> под <strong>Вода</strong>, <strong>Анализа</strong>. Оквири приказују ставке које га помињу, међу њима <strong>Пронађи и замени</strong>, <strong>Анализа противпожарног протока</strong> и <strong>Анализа критичности</strong>, као и ову ставку. Избор реда показује где је <strong>Анализа критичности…</strong> у менију <strong>Анализа</strong>, и не покреће је.</p>';
$ec_lang['lpn_id_invalid']='Унесите ID без размака и без наводника.';
$ec_lang['lpn_id_taken']='Тај ID је већ у употреби.';
$ec_lang['lpn_diag_no_fixed_head']='Додајте резервоар или тенк. Мрежи је потребан бар један познат ниво воде пре него што може да се реши.';
$ec_lang['lpn_diag_dangling_link']='Цев или пумпа повезује се на чвор који више не постоји:';
$ec_lang['lpn_diag_unreachable']='Ови чворови немају пут до резервоара или тенка:';
// Tom, 2026-10-09: a node nothing connects to a source is left out of the run, not refused. The
// ids stand in the status bar until the network changes. Said in EPANET's own terms (junction,
// reservoir, tank) and never as an error, because the run happened.
$ec_lang['lpn_omitted_note']='Изостављено из овог прорачуна јер од њих не води пут до резервоара или тенка: {ids}';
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
$ec_lang['lpn_engine_fetching']='Преузимање EPANET решавача. Преузима се једном и потом чува на овом уређају, тако да након тога ради и без интернета.';
$ec_lang['lpn_engine_ready']='EPANET решавач је сада на овом уређају и ради без интернета.';
$ec_lang['lpn_engine_unavailable']='EPANET решавач није могао да се преузме, а потребан је за решавање ове мреже. После једног повезивања на интернет, решавач се чува на овом уређају.';
// The cause-specific sibling: {reason} is lpn_time_engine_fetch_failed (only a download can reach this notice).
// Offline keeps the sentence above. {wrong} in lpn_time_engine_run_failed is filled with lpn_wrong_btn.
$ec_lang['lpn_engine_unavailable_why']='Ова мрежа се не може решити без EPANET решавача. {reason}';
$ec_lang['lpn_engine_needed_loading']='Учитавање EPANET решавача док градите. Резултати ће бити доступни када се потпуно учита.';
// **THE WAIT, SAID OUT LOUD, WITH A NUMBER ON IT** (ROADMAP Task 608). The first sentence is Tom's
// own, 2026-09-08, and "Continue working" is the half that matters: it says the page is not frozen.
// The other two are the progress readout, which is a whole sentence of its own so a language can
// put the number where it belongs. There is no invented percentage: where the transfer does not
// state a total, the kilobytes are reported instead and the reader is told why.
// The bar under that sentence is named for a screen reader, which cannot see it fill.
$ec_lang['lpn_engine_bar_label']='Напредак учитавања решавача';
$ec_lang['lpn_engine_wait']='Учитавање решавача. Резултати ће накратко закаснити. Наставите да радите.';
$ec_lang['lpn_engine_wait_pct']='Решавач учитан {percent}%.';
$ec_lang['lpn_engine_wait_bytes']='Решавач учитан {kb} KB до сада. Укупна величина није доступна, па проценат завршетка није познат.';
$ec_lang['lpn_engine_needed_failed']='EPANET решавач још није учитан, не може да се учита, а ова мрежа може да се реши само помоћу њега. Биће учитан када будете повезани на интернет.';
$ec_lang['lpn_engine_needed_failed_why']='Ова мрежа се може решити само EPANET решавачем. {reason}';
$ec_lang['lpn_diag_valve_on_fixed_head']='Ови вентили су директно повезани на резервоар или тенк, који већ одређује ниво воде тамо, па вентилу не остаје ништа да регулише. Поставите кратку цев између вентила и резервоара или тенка:';
$ec_lang['lpn_diag_not_converged']='Решење није пронађено. Проверите да ли постоје вредности које су у стварности немогуће, попут пречника нула.';
// **THE NUMBERS ARE DRAWN AND MARKED, NOT THROWN AWAY** (ROADMAP Task 565). A solve that did not
// converge still produced the last iterate, and that is every number this page has -- refusing to
// draw it leaves nothing on screen and tells the user less, not more. So it is drawn and the status
// bar leads with this. `lpn_diag_not_converged` above is still the message for a solve that gave us
// nothing at all; these are for one that gave us something we do not vouch for.
// "Converge" is the profession's word and EPANET's own, and is deliberately not simplified.
$ec_lang['lpn_diag_not_converged_drawn']='Решавање није конвергирало. Ови бројеви су последња итерација, не решење. Не користите их.';
$ec_lang['lpn_diag_not_converged_trials']='Заустављено је после {iterations} итерација.';
// Both numbers are EPANET's own, read back from the engine after the run. The accuracy is the one
// the engine actually used, which is not always the one the project asked for.
$ec_lang['lpn_diag_not_converged_error']='Заустављено је после {iterations} итерација, при релативној грешци од {error}, што није достигло подешавање Тачност од {accuracy}.';
$ec_lang['lpn_field_roughness']='Храпавост';
// Which coefficient this is was invisible: assembleModel() hardcodes Hazen-Williams, so a user
// typing a Manning n of 0.013 into it got nonsense with no warning. Revisit when a friction-method
// selector lands (see numberFieldPlain()'s own note).
$ec_lang['lpn_field_roughness_tip']='Hazen-Williams C. Већи број значи глађу цев: око 150 за нову пластику, 130 за нови челик или гвожђе, и 100 за стару цев.';
$ec_lang['lpn_field_length']='Дужина';
// Task 643 (Tom, 2026-10-14): an Auto length is the slope distance. No claim about accuracy (Task 641).
$ec_lang['lpn_field_length_slope_tip']='Дужина цеви. Када је Ауто означено, дужина се мери дуж нагиба: нацртана дужина у комбинацији са разликом кота између два крајња чвора.';
$ec_lang['lpn_field_from']='Од';
$ec_lang['lpn_field_to']='До';
// Tom, 2026-10-09: From and To are editable text. Said in the box a refused ID is said in.
$ec_lang['lpn_link_end_unknown']='Ниједан чвор нема ID {id}.';
$ec_lang['lpn_link_end_same']='Од и До морају бити различити чворови.';
// Tom, 2026-10-09: "Break link for node?", adapted to name the pipe. The two answers are Yes and No
// because No is not a cancel: it places the node where it was pressed, joined to nothing.
$ec_lang['lpn_split_pipe_ask']='Поделити цев {id} на овом чвору?';
// Object snap (Task 782). The tip beside the snap glyph on a pipe vertex: "Pipe 10, vertex 2". A node
// or a pipe is named by its type word and ID alone.
$ec_lang['lpn_snap_vertex']='{link}, тачка прегиба {n}';
// A tank, reservoir or junction snapped onto a node of another type is placed at exactly that
// position. Two nodes at one point are legal in EPANET, and the map cannot show that they are separate.
$ec_lang['lpn_snap_node_on_node']='{new} постављен на локацију чвора {target}. Та два чвора нису повезана.';
// The same, for a node DRAGGED onto another node.
$ec_lang['lpn_snap_moved_on_node']='{moved} премештен на локацију чвора {target}. Та два чвора нису повезана.';
// The Shape (Task 779): map annotation, a point, a polyline or a polygon. Tom, 2026-10-06: "Either
// way, we call it a 'Shape'". The tip beside the snap glyph on a Shape point: "Shape S1, point 2".
$ec_lang['lpn_snap_shape_point']='{shape}, тачка {n}';
// Plain-text wording of the concept mphl_total_junction_k/mphl_junction_loss already own (their
// values carry k<sub>m</sub> markup, incompatible with this popup's textContent-only fields) --
// Tom, 2026-07-30, "default to 2" matches mphl_total_junction_k_tip's own stated default exactly.
// ---- Valve fields (Task 248 phase 2) ----
// THE SETTING IS A DIFFERENT QUANTITY FOR EACH TYPE, which is why there are three labels here and
// not one "Setting". A pressure, a flow and a bare loss coefficient are not the same number in
// different units, and one shared label would have to be vague enough to cover all three.
$ec_lang['lpn_field_valve_type']='Тип вентила';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_type_tip']='Тип вентила. Пригушни вентил (TCV) примењује фиксан губитак. PRV, PSV и FCV одржавају притисак или проток, и потпуно се отварају, затварају или делимично затварају како се хидрауличке околности мењају. PBV уклања фиксан притисак, а GPV прати криву губитка напора. Типови контролишу различита хидрауличка својства, па се подешавања могу изгубити при промени типа.';
// THE ENGLISH IS ELLIPTICAL ON PURPOSE -- the noun "valve" is dropped because the dropdown above
// already says "Valve type" -- so a translator meets a bare modifier with no head noun, and
// "throttle" alone pulls hard toward a car accelerator. Each _syn supplies the noun plus alternates
// (Wave 0, sprint 316; wording approved by Tom 2026-08-14, who rejected "pressure holding" for PSV).
$ec_lang['lpn_valve_type_tcv']='Пригушни вентил (TCV)';
$ec_lang['lpn_valve_type_prv']='Вентил за смањење притиска (PRV)';
$ec_lang['lpn_valve_type_psv']='Вентил за одржавање притиска (PSV)';
$ec_lang['lpn_valve_type_fcv']='Вентил за регулацију протока (FCV)';
// The two EPANET valve types this page used to substitute with an open pipe (Task 248, 2026-08-17).
// Both keep EPANET's own name and initials, for the same reason the four above do: an engineer who
// knows the model knows these letters, and a name of our own invention would make them look up ours.
$ec_lang['lpn_valve_type_pbv']='Вентил за обарање притиска (PBV)';
$ec_lang['lpn_valve_type_gpv']='Општа намена (GPV)';
$ec_lang['lpn_field_valve_setting_drop']='Пад притиска';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_drop_tip']='Притисак који вентил одузима. Вентил за обарање притиска увек одузима тачно овај износ притиска, без обзира на смер протицања воде. То је пад притиска на вентилу, а не притисак који треба одржавати.';
$ec_lang['lpn_inp_drop_gpv_curve']='Овај вентил упућује на криву губитка напора која се не налази у датотеци. Вентил је пренет без криве, па остаје потпуно отворен док се не изабере крива.';
$ec_lang['lpn_gpv_curve_source']='Крива губитка напора вентила';
// Edited by TGH 2026-09-07
$ec_lang['lpn_gpv_curve_source_tip']='Крива у оквиру Библиотеке која даје губитак напора кроз овај вентил при сваком протоку. Више вентила може користити исту криву, а њено мењање тамо мења све њих.';
$ec_lang['lpn_field_valve_setting_pressure']='Подешавање притиска';
$ec_lang['lpn_field_valve_setting_pressure_tip']='Вентил за смањење притиска одржава притисак на низводној страни на овој вредности или испод ње. Вентил за одржавање притиска одржава притисак на узводној страни на овој вредности или изнад ње.';
$ec_lang['lpn_field_valve_setting_flow']='Подешавање протока';
$ec_lang['lpn_field_valve_setting_flow_tip']='Највећи проток кроз вентил. Када је проток мањи од ове вредности, вентил је потпуно отворен и не додаје губитак.';
$ec_lang['lpn_field_valve_setting']='Подешавање';
$ec_lang['lpn_field_valve_setting_loss']='Коефицијент губитка';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_loss_tip']='Колико напора пригушни вентил одузима, изражено као умножак брзинског напора. Користите 0 за вентил који стоји потпуно отворен. Овај један број представља цео губитак пригушног вентила.';
$ec_lang['lpn_field_valve_diameter_tip']='Пречник отвора вентила. Брзина кроз вентил рачуна се из овог пречника, а губитак из те брзине.';
$ec_lang['lpn_field_valve_km_tip']='Губитак услед тела вентила док вентил стоји потпуно отворен, поред онога што одузима подешавање вентила. Изражава се као умножак брзинског напора. Користите 0 да га занемарите.';
$ec_lang['lpn_field_km']='Коефицијент мањег (локалног) губитка, k';
// Short form of the same concept, for the two NARROW uses: the Labels checkbox list and the on-map
// legend beside it. Per CLAUDE.md's rule that a shared label must fit its narrowest use, these get
// their own key rather than being asked to carry the full popup-field wording -- an on-map legend
// entry reading "Minor (local) loss coefficient, km" would set the width of the whole legend box.
$ec_lang['lpn_field_km_short']='Локални губитак, k';
// **A PUMP NAMES A CURVE IN THE LIBRARY** (Task 586, Tom: *"move all pump curve data to the Library
// under curves and leave only curve references in the pump properties"*). `lpn_pump_curve_own` and
// `lpn_pump_curve_ref_note` went with the change: they were the two halves of `curveRef`, which
// named ANOTHER PUMP to copy points from because there was nothing else to point at. Two pumps on
// one curve name the same curve now, so there is no borrow to describe.
$ec_lang['lpn_pump_curve_source']='Крива напора пумпе';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pump_curve_source_tip']='Крива у оквиру Библиотеке која даје напор који ова пумпа додаје при сваком протоку. Више пумпи може користити исту криву, а њено мењање тамо мења све њих.';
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
$ec_lang['lpn_field_desc']='Опис';
// THE THREE THINGS SOMEBODY HAS TO KNOW, and the third is the one nothing else on the page says: a
// description is free text, so the tag's one-word rule does NOT apply to it, but a line break cannot
// be written as a trailing comment and is turned into a space. The tip says what the field is for
// first, because that is what a reader of a blank box wants.
// **THE ELEMENT'S TAG** (Task 579, EPANET's `[TAGS]`). Deliberately not called a "label": on this
// page a Label is our own annotation and a Text is EPANET's label, and a third word in that
// neighbourhood is the collision CLAUDE.md's vocabulary rule exists to stop. Tag is EPANET's own
// word for this and a hydraulic engineer already knows it.
$ec_lang['lpn_field_tag']='Таг';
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
$ec_lang['lpn_field_tag_tip']='Таг може имати било које значење које вам треба, попут зоне притиска или радног налога. Ниједан прорачун овде нити у EPANET-у га не чита. Таг је једна реч: EPANET престаје да чита на првом размаку, па се размак одбија док га уносите. Преноси се у EPANET датотеку и из ње.';
$ec_lang['lpn_pump_effic_curve']='Крива ефикасности пумпе';
$ec_lang['lpn_pump_effic_curve_tip']='Крива у оквиру Библиотеке која говори колико је ова пумпа ефикасна при сваком протоку. Више пумпи може користити исту криву, а измена тамо мења све њих. Ова пумпа чува само упућивање; саме тачке се читају и мењају под Библиотеке, Криве.';
// **THE STRINGS EVERY CURVE CONTROL SHARES** (Task 586). One chooser serves a pump's head curve, a
// pump's efficiency curve and a valve's head-loss curve, so its fixed entries are keyed once.
$ec_lang['lpn_curve_none']='Није изабрана ниједна крива';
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
$ec_lang['lpn_curve_kind_head']='Напор пумпе';
$ec_lang['lpn_curve_kind_effic']='Ефикасност пумпе';
$ec_lang['lpn_curve_kind_volume']='Запремина тенка';
$ec_lang['lpn_curve_kind_headloss']='Губитак напора вентила';
// **NOT A FIFTH KIND.** A curve whose file states no type comment and which nothing references, so
// there is nothing to state. It is never offered as a choice; it is only shown, already selected,
// on a curve in that state, so it can be seen and changed.
$ec_lang['lpn_curve_kind_generic']='Врста није наведена';
// A volume curve's second column. It has no unit family on this page and is carried as the file's
// own number, so the heading names the quantity and no unit.
$ec_lang['lpn_curve_volume_col']='Запремина';
$ec_lang['lpn_pump_effic_col']='Ефикасност';
// The pump's own efficiency curve, editable since Task 585. Growable where the head curve's table
// is three fixed rows, because this page FITS a head curve from at most three points while EPANET
// reads an efficiency curve directly: truncating an imported five-point curve would be rewriting
// numbers that are the user's.
$ec_lang['lpn_pump_effic_global']='Ова пумпа нема изабрану криву ефикасности, па ради на ефикасности постављеној за целу мрежу, {percent}.';
$ec_lang['lpn_pump_effic_unstated']='Ова пумпа упућује на криву ефикасности под именом {name}, коју ништа у овом пројекту не дефинише, па ради на ефикасности постављеној за целу мрежу, {percent}.';
// Persistent mode-hint line (Task 146.01 follow-up, 2026-07-30): whole sentences, not composed
// from a "Mode:" prefix + the tool's own label, per CLAUDE.md's concept-level label reuse rule --
// word order/grammar around a mode name varies by language, so each mode gets its own full string.
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_select']='Режим: Избор. Изаберите елемент, ознаку или Текст да бисте га видели или изменили. Превуците да бисте померили чвор, ознаку или Текст. Користите алат Тачке прегиба да бисте додали или уклонили превоје цеви.';
$ec_lang['lpn_mode_delete']='Режим: Брисање. Кликните на елемент на мапи да бисте га обрисали.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_vertices']='Режим: Тачке прегиба. Тачке прегиба сваке цеви приказане су као мали квадратни маркери. Одредите тачку на цеви да бисте додали тачку прегиба, изаберите маркер да бисте је уклонили, или превуците маркер да бисте је померили. Ништа друго на мапи се не мења у овом режиму.';
$ec_lang['lpn_mode_zoom_window']='Режим: Увећавање подручја. Одредите два наспрамна угла оквира на мапи, или превуците један, да увећате то подручје.';
// One-shot notice when the Delete key is pressed with nothing picked (Task 415). It has to name the
// gesture, because the whole point of the change is that the order is now subject, then verb.
$ec_lang['lpn_select_first']='Ништа није изабрано. Прво изаберите елемент на мапи, а затим притисните Delete.';
$ec_lang['lpn_mode_add_junction']='Режим: Додавање чвора. Одредите место на мапи да бисте поставили чвор. Пређите у режим Избор да бисте мењали или померали елементе, ознаке и текстове.';
$ec_lang['lpn_mode_add_reservoir']='Режим: Додавање резервоара. Одредите место на мапи да бисте поставили резервоар. Пређите у режим Избор да бисте мењали или померали елементе, ознаке и текстове.';
$ec_lang['lpn_mode_add_tank']='Режим: Додавање тенка. Одредите место на мапи да бисте поставили тенк. Пређите у режим Избор да бисте мењали или померали елементе, ознаке и текстове.';
$ec_lang['lpn_mode_add_pipe']='Режим: Додавање цеви. Изаберите почетни, а затим крајњи чвор да бисте их повезали. Одредите тачке на празном простору између да бисте савили линију, или притисните Escape да почнете изнова. Пређите у режим Избор да бисте мењали или померали елементе, ознаке и текстове.';
$ec_lang['lpn_mode_add_pump']='Режим: Додавање пумпе. Изаберите почетни, а затим крајњи чвор да бисте их повезали. Одредите тачке на празном простору између да бисте савили линију, или притисните Escape да почнете изнова. Пређите у режим Избор да бисте мењали или померали елементе, ознаке и текстове.';
$ec_lang['lpn_mode_add_valve']='Режим: Додавање вентила. Изаберите почетни, а затим крајњи чвор да бисте их повезали. Одредите тачке на празном простору између да бисте савили линију, или притисните Escape да почнете изнова. Пређите у режим Избор да бисте мењали или померали елементе, ознаке и текстове.';
// Text was wrong (Tom, 2026-07-30): "click a node first to anchor it there" implied a two-click
// sequence (click node, THEN click to place), but placing near a node anchors it in that ONE click.
$ec_lang['lpn_mode_add_text']='Режим: Додавање текста. Одредите место на мапи да бисте поставили Текст. Одредите место близу чвора да бисте везали Текст за тај чвор. Пређите у режим Избор да бисте мењали или померали елементе, ознаке и текстове.';
$ec_lang['lpn_mode_add_chain']='Режим: Ланац чворова и цеви. Одредите тачку на мапи да бисте додали чвор, а затим одредите сваку следећу тачку да бисте додали цев и чвор. Одредите постојећи чвор да бисте наставили од њега. Притисните Escape да завршите ланац. Пређите у режим Избор да бисте мењали или померали елементе, ознаке и текстове.';
$ec_lang['lpn_mode_add_shape']='Режим: Додавање Фигуре. Одредите сваку тачку. Поново одредите последњу тачку или притисните Enter да завршите; одредите прву тачку да затворите полигон.';
// Toolbar button tips (Tom, 2026-07-30): hover/tap explanations on the two buttons a new user is
// most likely to miss the point of -- that Select is what you use to edit/move things, and that a
// label itself can be dragged. Both economize on translation for later, per CLAUDE.md's tip-only
// whole-label-wrap convention -- the button itself is already the click target (no separate "?"
// glyph needed), so the tip goes straight on the button as a title, matched to the .ec-help class.
$ec_lang['lpn_tip_select']='Користите овај режим за избор, померање и превлачење елемената и Текста на мапи, или за померање саме мапе. Ово је подразумевани режим. Притисните Esc једном да откажете радњу у току; притисните Esc поново да поништите избор.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_method_switch_confirm']='Промена методе трења не мења бројеве храпавости који су већ уписани на вашим цевима, а храпавост за једну методу је бесмислена за другу. Проверите сваку цев након ове промене. Да ли ипак желите да је промените?';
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
$ec_lang['lpn_field_closed']='Затворено';
$ec_lang['lpn_field_closed_tip']='Затворите ову цев тако да кроз њу не може да прође вода. Цев остаје на мапи и задржава све своје бројеве, а можете је поново отворити у било ком тренутку.';
$ec_lang['lpn_field_x']='X';
$ec_lang['lpn_field_y']='Y';
// A geographic project's coordinates (Task 145). The SAME two rows as X and Y, in the vocabulary
// that project uses -- longitude is the x one and latitude the y one, which is the opposite order
// from the "lat, long" a person says out loud.
$ec_lang['lpn_field_lon']='Географска дужина';
$ec_lang['lpn_field_lat']='Географска ширина';
// The two axes of a projected coordinate system, named as a surveyor names them. Read in PUBLIC
// order, northing first, which is the same order the latitude above is read in.
$ec_lang['lpn_field_northing']='Нортинг';
$ec_lang['lpn_field_easting']='Истинг';
// layout: status strip. The one-line readout at the bottom of the map, where the full words
// spend most of the line. A surveyor reads these off a single letter; use your language's own.
$ec_lang['lpn_field_northing_abbr']='С';
$ec_lang['lpn_field_easting_abbr']='И';
// layout: table heading, the Vertices column's order hint "(Lat/Lon|Lat/Lon|...)" (Tom, 2026-09-28).
// The short forms of Latitude and Longitude above, in a narrow column heading; use your language's
// own customary abbreviation.
$ec_lang['lpn_field_lat_abbr']='Гш';
$ec_lang['lpn_field_lon_abbr']='Гд';
// Task 674: the coordinate rows on a node are typeable, so the six axis names above now label an
// INPUT as well as a readout. One tip for both boxes, because one sentence is true of both, and it
// states the thing a reader cannot see: a position is shared by every scenario, exactly as it is
// when the node is dragged.
$ec_lang['lpn_field_coord_tip']='Упишите координату да бисте овај чвор поставили тачно. У сценарију ова локација важи само у том сценарију, исто као и превлачење; у Основном поставља чвор свуда.';
// Refused, and it says what the range is. Only a geographic project has one: Web Mercator has no
// finite y at the poles, so a latitude past the cut-off would put the node nowhere at all.
$ec_lang['lpn_coord_off_world']='То је ван мапе. Pseudo Mercator географска ширина се креће од -85,05 до 85,05, а дужина од -180 до 180.';
$ec_lang['lpn_field_text_size']='Множилац величине';
// **SHOW AT ALL ZOOM LEVELS** (Task 705). A Text object is authored content, so it ships exempt
// from the labeling threshold and this switch is how a note is made to fade out with the generated
// labels instead. Unticking it is the only way a Text object has ever hidden because of the zoom.
$ec_lang['lpn_field_text_all_zoom']='Прикажи на свим нивоима зума';
$ec_lang['lpn_field_text_all_zoom_tip']='Задржите овај текст на цртежу колико год да удаљите приказ. Искључите да се текст сакрије са осталим ознакама када приказ постане шири од прага означавања постављеног под Мапа.';
$ec_lang['lpn_tool_labels']='Ознаке';
$ec_lang['lpn_labels_heading_node']='Ознаке чворова';
$ec_lang['lpn_labels_heading_link']='Ознаке веза';
// "Apply to all" beside each ID prefix (ROADMAP Task 345): an ID prefix normally governs only the assets
// you draw from now on, and this is the way to say "I meant the ones already here". {n} and
// {skipped} are whole numbers; {prefix} is the text the user typed.
$ec_lang['lpn_settings_apply_to_all']='Примени на све';
$ec_lang['lpn_settings_apply_to_all_tip']='Свакоме већ нацртаном елементу ове врсте префикс ID-а замењује се овим текстом. Сваки задржава број на крају свог ID-а. ID који се не завршава бројем остаје непромењен.';
$ec_lang['lpn_confirm_apply_prefix']='Преименовати {n} елемената тако да њихови ID-јеви почињу са {prefix}? Сваки задржава број на крају свог ID-а.';
$ec_lang['lpn_prefix_applied']='Преименовани елементи: {n}. Елементи који нису промењени: {skipped}.';
$ec_lang['lpn_labels_suffix_gradient_tip']='Текст додат после градијента губитка напора на ознакама мапе. Овде не уписујте знак процента. Он се додаје аутоматски када су јединице проценти.';
$ec_lang['lpn_labels_separator']='Текст између вредности';
$ec_lang['lpn_labels_separator_tip']='Текст између једне особине и следеће на ознаци. Подразумевано је размак.';
// The Drop column in the Labels box (ROADMAP Task 397; inverted by Task 445). Both tips say "1 is
// dropped first", because that one sentence is what the two columns share; what differs is WHAT the
// number orders, and each tip says which. Kept plain and short: these sit on a small box in a
// crowded row. 'lpn_labels_priority' is the term of art and is used only inside the two tips now --
// the column itself is headed by the word below.
$ec_lang['lpn_labels_priority']='Редослед изостављања';
// Edited by TGH 2026-09-07
// NAMES ALL THREE RULES, because they are not settable and so the tip is the only place a user can
// learn them (Tom, 2026-08-16). His own draft of this sentence said "lowest flow"; a flow is a link
// value and this box is on a node row, so it reads as demand here.
// Edited by TGH 2026-09-07
$ec_lang['lpn_labels_priority_node_tip']='Редослед по којем се вредности изостављају када би се две ознаке чворова преклопиле. Вредност означена бројем 1 се изоставља прва. Када остане само једна вредност а ознаке се и даље преклапају, цела ознака се сакрива: она чија је преостала вредност најмање вредна приказивања, што значи нижа потрошња, притисак ближи средини опсега, или кота или напор сличнији суседним чворовима.';
// Column headings for the Labels box rows. Short because they sit over boxes 3.5 to 4.5 em wide, and
// the row's own field name is the wide column beside them.
$ec_lang['lpn_labels_col_before']='Испред';
$ec_lang['lpn_labels_col_after']='Иза';
$ec_lang['lpn_labels_col_decimals']='Децимале';
// ---- R-326..R-334 (2026-09-26): Show order, Use units, the customer Drop column, the new rows ----
// "Show" heads the Show order column beside Drop (Tom, R-329: "I don't like that ID needs to
// display first, but also may need to drop first."). As short as "Drop" and for the same reason:
// it heads a box about three characters wide, and its tip carries the whole meaning.
$ec_lang['lpn_labels_show_tip']='Редослед којим се вредности појављују на ознаци. Вредност означена бројем 1 долази прва: на врху наслагане ознаке, и на почетку ознаке у једном реду.';
// Tom's own words for the control (R-331: "a code or a toggle to 'Use units' for the After string").
// It heads a narrow column and names each row's tick box.
$ec_lang['lpn_labels_use_units']='Користи јединице';
$ec_lang['lpn_labels_use_units_tip']='Означите да прикажете јединицу у пољу После и на ознаци, и да је ускладите када се јединице промене. Искључите да упишете сопствени текст После.';
// EPANET's own name for a link's starting state, beside the Status row, which is the run's answer.
$ec_lang['lpn_labels_init_status']='Почетно стање';
// The Symbology index, reworked (Tom, R-333: "Node labels, Node colors, Link labels, Link colors,
// Customer"). The two label entries reuse lpn_labels_heading_node/_link.
$ec_lang['lpn_settings_sym_node_colors']='Боје чворова';
$ec_lang['lpn_settings_sym_link_colors']='Боје веза';
$ec_lang['lpn_field_id']='ID';
$ec_lang['lpn_backdrop_menu']='Позадинска слика…';
$ec_lang['lpn_backdrop_add']='Додај';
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
$ec_lang['lpn_backdrop_scale']='Одреди размеру бирањем';
$ec_lang['lpn_backdrop_scale_entry']='Размера према ворлд-фајлу или величини пиксела на мапи';
// Scale FROM CURRENT, about a picked point (Tom, 2026-08-16). The relative sibling of the two
// absolute scale commands above: it changes the size by a factor and holds one point still, which
// is what the last stage of fitting an aerial photograph actually needs.
$ec_lang['lpn_backdrop_scale_from']='Размера од тренутне величине, око тачке коју изаберете';
$ec_lang['lpn_backdrop_scale_from_prompt1']='Одредите тачку на позадинској слици која треба да остане на свом месту.';
$ec_lang['lpn_backdrop_scale_from_prompt2']='Размера од тренутне величине. 1 је задржава истом, 1,1 је увећава за 10%, 0,9 је умањује за 10%.';
$ec_lang['lpn_backdrop_scale_entry_prompt']='Унесите величину једног пиксела на мапи, или налепите цео садржај ворлд-фајла за слику';
$ec_lang['lpn_backdrop_scale_entry_bad']='Унесите један број за величину пиксела на мапи, или налепите свих шест редова ворлд-фајла.';
$ec_lang['lpn_backdrop_wld_bad']='Овај ворлд-фајл ротира, огледално обрће или неравномерно развлачи слику. Мапа може само да помери слику и промени њену величину подједнако у оба правца, па фајл није коришћен.';
$ec_lang['lpn_backdrop_unreadable']='Ваш прегледач не може да прикаже ову слику. Сачувајте је као PNG или JPEG и додајте је поново.';
$ec_lang['lpn_backdrop_position']='Помери';
$ec_lang['lpn_backdrop_remove']='Уклони';
$ec_lang['lpn_backdrop_remove_confirm']='Уклонити позадинску слику?';
// **THE WORLD MAP BEHIND A GRID DRAWING** (Task 646). Tom's own sentence is the tip, because the
// point of these rows is that the project's own numbers are untouched, which is the whole of what
// separates this from the placement wizard that converts a project.
// **ONE ROW WITH A SUBMENU, BUILT TO MATCH Background image** (Tom, 2026-09-18: *"Change Map,
// Custom georeference to Map, World map... (to be parallel with Background image). And can it have
// a submenu with Attach (at top), Move, Scale by picking, Scale from the current size..., Detach,
// similar to the Background map submenu."*). The two rows this replaces named the WIZARD and named
// the UNDOING of it, which is a pair of commands rather than a thing; a picture behind the drawing
// and a map behind the drawing are the same kind of thing to a reader, so they read the same way.
$ec_lang['lpn_map_attach_menu']='Мапа света…';
$ec_lang['lpn_map_attach_tip']='Прикачите мапу света на овај пројекат, а да га ни на који други начин не промените.';
$ec_lang['lpn_map_attach_add']='Прикачи';
$ec_lang['lpn_map_attach_readjust']='Прилагоди поново';
$ec_lang['lpn_map_attach_readjust_tip']='Врати се на Корак 2 поступка прикачињавања мапе.';
$ec_lang['lpn_map_attach_scale_from']='Размери од тренутне величине…';
$ec_lang['lpn_map_attach_scale_from_prompt']='Размерите мапу од њене тренутне величине, око средине вашег цртежа. 1 је задржава истом, 1,1 је увећава за 10%, 0,9 је умањује за 10%.';
$ec_lang['lpn_map_attach_scale_from_bad']='Унесите један број већи од нуле.';
$ec_lang['lpn_map_attach_scale_from_done']='Мапа је промењене величине, а ваш цртеж и свака координата у њему остају потпуно исти.';
$ec_lang['lpn_map_attach_none']='Мапа света још није прикачена на овај пројекат. Прво користите Мапа, Мапа света, Прикачи.';
$ec_lang['lpn_map_attach_remove']='Одвоји';
$ec_lang['lpn_map_attach_remove_tip']='Одвоји мапу света. Не утиче на мрежу.';
$ec_lang['lpn_map_attach_done']='Мапа света је сада иза вашег цртежа, а ваш пројекат је непромењен. Користите Мапа, Мапа света, Одвоји да је поново уклоните.';
// Edited by TGH 2026-10-07
$ec_lang['lpn_map_attach_removed']='Мапа света је одвојена, а мрежа није погођена.';
// **THE CUSTOM GEOREFERENCE WIZARD, IN TOM'S OWN THREE STEPS** (2026-09-18, and
// dev/tom-coordinate-vocabulary-2026-09-16.md). Georeferencing here means attaching the world map,
// never converting a coordinate, so every sentence below says what stays still as well as what
// moves: the drawing does not move, the ground does.
$ec_lang['lpn_mapgeo_intro']='Ваш цртеж се налази на мапи целог света, у океану на нултој географској ширини и нултој дужини. Прво пронађите своје место: померајте и зумирајте мапу иза цртежа, потражите назив места, или упишите географску ширину и дужину. Сам цртеж се не помера.';
$ec_lang['lpn_mapgeo_step1']='Корак 1 од 2: пронађите место пројекта';
$ec_lang['lpn_mapgeo_step2']='Корак 2 од 2: уклопите мапу иза свог цртежа';
$ec_lang['lpn_mapgeo_hint1']='Померајте и зумирајте мапу иза свог цртежа, или потражите место, или упишите географску ширину и дужину. Затим притисните Постави приближно.';
$ec_lang['lpn_mapgeo_readjust_intro']='Ваш цртеж је тамо где сте га последњи пут поставили. Да бисте га преместили негде другде, померајте и зумирајте мапу иза цртежа, потражите назив места, или упишите географску ширину и дужину. Сам цртеж се не помера.';
$ec_lang['lpn_mapgeo_hint2']='Превуците било где да померите мапу испод свог цртежа. Ваш цртеж и свака координата у њему остају потпуно на свом месту. Притисните Геореференцирај овде када мапа буде тачна.';
$ec_lang['lpn_mapgeo_gestures']='Зумирање помера ваш цртеж и мапу заједно, тако да видите колико добро се поклапају. Превлачење помера само мапу.';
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
$ec_lang['lpn_mapgeo_dial_turn']='Ротирај мапу';
$ec_lang['lpn_mapgeo_dial_turn_read']='{d} степени';
$ec_lang['lpn_mapgeo_dial_size']='Величина мапе';
$ec_lang['lpn_mapgeo_dial_size_read']='{f} пута';
$ec_lang['lpn_mapgeo_dial_help']='Превуците две траке, или упишите у пољима изнад њих, да мапу учините већом или мањом и да је ротирате. Средина сваке траке је корак 1 уклапања, па 1 и 0 значе не мењај ништа. Тастери стрелица раде на обема.';
$ec_lang['lpn_mapgeo_place']='Постави приближно';
$ec_lang['lpn_mapgeo_finish']='Геореференцирај овде';
$ec_lang['lpn_mapgeo_cancelled']='Мапа света је враћена тамо где је била, а ваш цртеж се никада није померио.';
$ec_lang['lpn_mapgeo_locked']='Завршите дугметом Геореференцирај овде, или притисните Откажи, пре него што промените пројекат или сачувате. Мапа света се још увек поставља.';
$ec_lang['lpn_backdrop_scale_prompt1']='Одредите две тачке на позадинској слици, на пример два краја размерне траке. Затим упишите стварно растојање између њих.';
$ec_lang['lpn_backdrop_scale_prompt2']='Стварно растојање између те две тачке';
// Tom's own wording, 2026-08-16. "Base point" is the drafting term and it is what the second step
// then has a destination FOR; "any point on the background image" did not say that the two steps are
// one move. The second names the panel it is about to show, so the alert and the panel read as one
// step rather than two.
$ec_lang['lpn_backdrop_position_prompt1']='Одредите базну тачку (на слици) за померање.';
$ec_lang['lpn_backdrop_position_prompt2']='Изаберите метод за одредишну тачку, па притисните Настави.';
// The standing "you are in the middle of something" bar, shown while a background-image scale or
// move is waiting for a click. It carries the only visible way out of that state.
$ec_lang['lpn_backdrop_busy']='Подешавање позадинске слике.';
$ec_lang['lpn_backdrop_target_label']='Помери ту тачку на:';
$ec_lang['lpn_backdrop_target_node']='Чвор';
$ec_lang['lpn_backdrop_target_free']='Било коју тачку на мапи';
$ec_lang['lpn_backdrop_target_coords']='Координате које упишете';
$ec_lang['lpn_backdrop_coords_prompt']='Упишите X, Y координате на које та тачка треба да се помери';
$ec_lang['lpn_backdrop_continue']='Настави';
// "Settings" rather than Tools -> Options (Windows) or Preferences (Mac): nobody has ever settled
// this one, and of the three, Settings is the word a person is most likely to look for first.
// One key for the toolbar button, the Project menu row and the Settings box's own title (Task 699).
$ec_lang['lpn_tool_settings']='Подешавања';
$ec_lang['lpn_settings_show_titles']='Прикажи наслове странице';
// Edited by TGH 2026-09-07
// The link that rides on the headings themselves (Tom's 2026-09-08 worklist). It throws the switch AND opens the
// box at the row that holds it, so the way back is learned in the same gesture.
$ec_lang['lpn_hide_titles']='Сакриј ове наслове';
// The Settings row that turns the selection bubble back on. Its sibling checkbox lives in the
// bubble and reads 'Show this'; this one has to name what it is talking about.
$ec_lang['lpn_settings_area_hint']='Прикажи помоћ за избор';
$ec_lang['lpn_settings_area_hint_tip']='Приказује поруку изнад мапе која даје следећи корак док бирате подручје.';
$ec_lang['lpn_settings_hover_card']='Прикажи сва својства при пролазу показивача';
$ec_lang['lpn_settings_hover_card_tip']='Задржите показивач на чвору, вези или потрошачу да видите сва његова својства обликована како је одређено у Подешавањима, у било којој размери, без обзира на то да ли ознака стаје на мапу. Ово је подешавање за овај прегледач, а не за пројекат.';
// Task 805 (Tom, 2026-10-15, R-396: "It would be good to be able to hide the amber override
// indicators from the map. Maybe a Map, Clean map button is a good idea after all"). The rings'
// own switch, in Settings, Map and page, Page; and the Map menu row that hides them with the
// controls over the drawing. Both are browser settings.
$ec_lang['lpn_settings_override_marks']='Прикажи ознаке сопствених вредности на мапи';
$ec_lang['lpn_settings_override_marks_tip']='Прикажите ћилибарски прстен на елементу са сопственом вредношћу у отвореном сценарију, и испрекидани сиви прстен на елементу који је наслеђује. Панел Табеле означава сопствене вредности у сваком случају. Мапа, Чиста мапа сакрива прстенове док је означена. Ово је подешавање за овај прегледач, а не за пројекат.';
$ec_lang['lpn_clean_map']='Чиста мапа';
$ec_lang['lpn_clean_map_tip']='Означено: дугмад за зумирање, дугме за мапу улица и сателитске снимке, ред Режим, поруке и дугме Поруке, дугме за повратне информације и прстенови сопствених вредности су сакривени. Неозначено: приказани су. На мапи остаје само порука која каже да прорачун није дао одговор. Сакривене поруке се и даље чувају, а Поруке их поново приказују када се ово искључи. Ово је подешавање за овај прегледач, а не за пројекат.';
$ec_lang['lpn_settings_theme']='Тема';
$ec_lang['lpn_settings_theme_tip']='Изаберите изглед странице: њене боје и, у неким темама, њене облике и писмо. Свака картица приказује тему на овој страници пре него што је изаберете. Систем прати подешавање уређаја. На екрану мапа такође прати тему; одштампане странице, снимци екрана и извезене датотеке увек се цртају у Светлој. Ово је подешавање за овај прегледач, а не за пројекат.';
$ec_lang['lpn_theme_system']='Систем';
$ec_lang['lpn_theme_light']='Светла';
$ec_lang['lpn_theme_dark']='Тамна';
$ec_lang['lpn_settings_id_prefixes']='Префикси ID-а';
// NEVER "Starting values" (Tom, 2026-08-19: "The problem is that it's misleading"). These are what
// a NEW asset is created with; "starting" reads as the initial condition of a run, which on a
// page that now has a duration and a clock is a different thing entirely -- and a tank really does
// have one. The heading is the bare word because it sits inside the "New assets" section; the
// three push strings below it stopped saying "starting values" in sprint 438's Wave 0, which found
// them still carrying the rejected wording.
$ec_lang['lpn_settings_defaults']='Почетне вредности';
$ec_lang['lpn_settings_defaults_note']='Користи се за елементе које направите од сада надаље. Постојећи елементи се не мењају.';
$ec_lang['lpn_settings_push_note']='Примењују се само својства чије су ознаке тренутно приказане.';
$ec_lang['lpn_settings_push_btn']='Примени ове вредности за нове елементе на сваки постојећи елемент';
$ec_lang['lpn_push_confirm']='Заменити ова својства на сваком постојећем елементу вредностима које су сада постављене за нове елементе? Вредности које сте уписали биће преписане. Ово можете поништити.';
$ec_lang['lpn_push_properties']='Својства:';
$ec_lang['lpn_push_assets']='Чворови и цеви:';
$ec_lang['lpn_push_none_displayed']='Ниједна почетна вредност тренутно није приказана као ознака, па нема шта да се примени. Укључите ознаке за својства која желите у панелу Ознаке, па покушајте поново.';
$ec_lang['lpn_push_nothing']='Ниједан постојећи елемент нема ниједну од својстава које се примењују.';
$ec_lang['lpn_push_no_change']='Сваки елемент већ има ове вредности, па се ништа не би променило.';
// ---- Custom properties (ROADMAP Task 636) ----
// A field the user invents, designed one row at a time in Settings > Assets, and then carried by
// every asset kind the row applies to. The key a document stores is ALWAYS namespaced, so a custom
// property can never collide with a built-in field; the visible key is what the reader types and
// the prefix is added for them.
$ec_lang['lpn_settings_custom_props']='Прилагођене особине';
// **THE HEADING'S OWN TIP, AND IT IS TOM'S SENTENCE** (2026-09-13, revision 1 of eleven): it says
// what a custom property is FOR and that it behaves like every other property, which is the whole
// of what a reader needs before opening the design table.
$ec_lang['lpn_settings_custom_props_note']='Својства која дефинише корисник. Чувају се уз пројекат и сценарије као и сва остала својства.';
$ec_lang['lpn_cp_design']='Дизајн';
$ec_lang['lpn_cp_design_tip']='По један ред за свако прилагођено својство, и сваки се отвара да прикаже: Кључ, Ознака, Односи се на, Провери као, Дозволи или ограничи, поље за карактере именовано тим избором, Доњу границу дужине, Горњу границу дужине, Доњу границу, Горњу границу.';
$ec_lang['lpn_cp_add']='Додај прилагођено својство';
$ec_lang['lpn_cp_add_tip']='Додаје ред у табелу дизајна и отвара га за уређивање.';
$ec_lang['lpn_cp_remove_tip']='Уклања ово прилагођено својство са списка прилагођених својстава. Вредности које сте већ унели на елементима остају у пројекту и враћају се ако поново дефинишете својство са истим кључем.';
$ec_lang['lpn_cp_none']='Још ниједно прилагођено својство није дефинисано.';
$ec_lang['lpn_cp_unnamed']='Још без назива';
// **EVERY COLUMN TIP LEADS WITH THE NAME OF ITS COLUMN** (Tom, 2026-09-13, revision 4). The heading
// above it is truncated to keep twenty rows readable at once, so the tip is the only place the
// full name of the column is ever written out.
$ec_lang['lpn_cp_key']='Кључ';
$ec_lang['lpn_cp_key_tip']='Кључ: Својство се чува под овим називом. Размаци нису дозвољени, а префикс се додаје аутоматски како ваш кључ никада не би сукобио с уграђеним пољем.';
$ec_lang['lpn_cp_label']='Ознака';
$ec_lang['lpn_cp_label_tip']='Ознака: Читалац ово види у прозору својстава, у Пронађи и на врху колоне табеле.';
$ec_lang['lpn_cp_applies']='Односи се на';
$ec_lang['lpn_cp_applies_tip']='Односи се на: Списак префикса ID-а раздвојен запетама за елементе који користе ово својство, на пример J,L,R.';
$ec_lang['lpn_cp_validate']='Провери као';
$ec_lang['lpn_cp_validate_tip']='Провери као: Ово говори како изгледа исправна вредност. Правила о величини слова важе само за енглески алфабет, што је наведено ограничење. Изаберите Не проверавај да бисте прихватили било шта.';
$ec_lang['lpn_cp_restrict']='Ограничи ове карактере';
$ec_lang['lpn_cp_restrict_tip']='Ограничи ове карактере:';
$ec_lang['lpn_cp_allow_tip']='Дозволи само ове карактере:';
$ec_lang['lpn_cp_characters_tip']='„@“ означава било које слово; „#“ означава било коју цифру, а „-“, „.“ и „,“ морате посебно навести ако су дозвољени; и сви празни карактери морају бити између других карактера.';
$ec_lang['lpn_cp_restrict_mode']='Дозволи или ограничи';
$ec_lang['lpn_cp_restrict_mode_tip']='Дозволи или ограничи: Наведени карактери су или једини које вредност сме да користи, или они које не сме да користи.';
$ec_lang['lpn_cp_restrict_allow']='Дозволи само ове карактере';
$ec_lang['lpn_cp_minlength']='Доња граница дужине';
$ec_lang['lpn_cp_minlength_tip']='Доња граница дужине: Сваки краћи унос се означава, тако проналазите празне и напола унете вредности.';
$ec_lang['lpn_cp_length']='Горња граница дужине';
$ec_lang['lpn_cp_length_tip']='Горња граница дужине: Сваки дужи унос се означава.';
$ec_lang['lpn_cp_low']='Доња граница';
$ec_lang['lpn_cp_low_tip']='Доња граница: Ово је најмања вредност коју очекујете. Бројеви се упоређују као бројеви, а текст по азбучном реду.';
$ec_lang['lpn_cp_high']='Горња граница';
$ec_lang['lpn_cp_high_tip']='Горња граница: Ово је највећа вредност коју очекујете. Бројеви се упоређују као бројеви, а текст по азбучном реду.';
$ec_lang['lpn_cp_val_none']='Не проверавај';
// **TWO NUMERIC TYPES, TOLD APART BY THE DECIMAL MARK** (Tom, 2026-09-13, revision 11: *"make
// Number into 'Number .', and add also a 'Number ,'"*). The separator is shown rather than named,
// so the option reads the same in every language this suite ships in.
$ec_lang['lpn_cp_val_number']='Број .';
$ec_lang['lpn_cp_val_number_comma']='Број ,';
$ec_lang['lpn_cp_val_integer']='Цео број';
$ec_lang['lpn_cp_val_upper']='СВА ВЕЛИКА СЛОВА';
$ec_lang['lpn_cp_val_camel']='camelCase';
$ec_lang['lpn_cp_val_pascal']='PascalCase';
$ec_lang['lpn_cp_val_snake']='snake_case';
$ec_lang['lpn_cp_val_hyphen']='hyphen-case';
// **A VALUE THAT BREAKS ITS OWN DESIGN IS FLAGGED AND KEPT** (Tom, 2026-09-13). Tightening a limit
// is a way of asking a question about the data, so nothing is ever cleared or refused: the value
// stays exactly as it was typed and says what is wrong with it.
$ec_lang['lpn_cp_flag']='{label}: {reason} Вредност се задржава тачно онако како сте је унели.';
$ec_lang['lpn_valwarn_diameter']='Пречник цеви или вентила обично је између {min} и {max} {unit}. Проверите број и јединицу пречника.';
$ec_lang['lpn_valwarn_hw']='Hazen-Williams C обично је између {min} и {max}. Број ван тог опсега често је храпавост намењена другој методи за трење.';
$ec_lang['lpn_valwarn_manning']='Манингово n обично је између {min} и {max}. Број ван тог опсега често је храпавост намењена другој методи за трење.';
$ec_lang['lpn_valwarn_dw']='Храпавост по Darcy-Weisbachу обично је већа од 0 и највише {max} {unit}. Већи број је често Hazen-Williams C или Манингово n.';
$ec_lang['lpn_valwarn_positive']='EPANET овде не прихвата нулу ни негативан број.';
$ec_lang['lpn_valwarn_negative']='EPANET овде не прихвата негативан број.';
$ec_lang['lpn_valwarn_tank_levels']='EPANET не прихвата овај тенк. Најнижа дубина воде не сме бити већа од дубине воде, а дубина воде не сме бити већа од највише дубине воде.';
$ec_lang['lpn_cp_bad_number']='Ова вредност није број, а то се захтева за ово својство.';
$ec_lang['lpn_cp_bad_integer']='Ова вредност није цео број, а то се захтева за ово својство.';
$ec_lang['lpn_cp_bad_case']='Ова вредност није у формату ALL CAPS, а то се захтева за ово својство.';
$ec_lang['lpn_cp_bad_chars']='Ова вредност користи карактер који ово својство не дозвољава.';
$ec_lang['lpn_cp_bad_space']='Размак је дозвољен само између других карактера.';
$ec_lang['lpn_cp_bad_minlength']='Ова вредност је краћа него што ово својство дозвољава.';
$ec_lang['lpn_cp_bad_length']='Ова вредност је дужа него што ово својство дозвољава.';
$ec_lang['lpn_cp_bad_low']='Ова вредност је испод доње границе овог својства.';
$ec_lang['lpn_cp_bad_high']='Ова вредност је изнад горње границе овог својства.';
$ec_lang['lpn_cp_key_needed']='Дајте овом прилагођеном својству кључ без размака.';
$ec_lang['lpn_cp_key_taken']='Друго прилагођено својство већ користи тај кључ.';
// ---- Scenarios (ROADMAP Task 184) ----
// A project holds one drawing and a list of scenarios. Base is the drawing itself; every other
// scenario is nothing but a set of values of its own, laid over Base.
// "Own values", not "overrides": the readout sits in an 11px status strip beside the units, and the
// question it answers is how much of this scenario is its own rather than inherited.
$ec_lang['lpn_scenario_label']='Сценарио';
$ec_lang['lpn_scenario_base']='Основа';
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
$ec_lang['lpn_scenario_overrides']='Бр. својих вредности';
// ROADMAP Task 512. The amber ring was designed, correct, and silent: two independent users read it
// as a stuck highlight they could not turn off. These two strings are the ring's own explanation and
// the readout's, so neither requires clicking the element to find out what is going on.
// {name} is the active scenario's display name -- the ring is a fact about WHICH SCENARIO is
// showing, not a state of the element, and naming the scenario is what makes that recoverable.
$ec_lang['lpn_scenario_mark_tip']='Ћилибарски прстен значи да овај елемент има вредност која припада само сценарију {name}.';
$ec_lang['lpn_scenario_mark_inh_tip']='Испрекидани сиви прстен значи да сценарио {name} наслеђује сопствену вредност за овај елемент од свог матичног сценарија или алтернативе.';
$ec_lang['lpn_scenario_overrides_tip']='Свака од тих вредности је означена на мапи ћилибарским прстеном. Пређите на {base} да бисте видели цртеж без њих.';
$ec_lang['lpn_scenario_menu']='Сценарији';
$ec_lang['lpn_scenario_tip']='Скуп вредности које цртеж тренутно приказује и које страница тренутно решава. Кликните да промените сценарио, или да га додате, преименујете или обришете.';
$ec_lang['lpn_scenario_new']='Нови сценарио…';
$ec_lang['lpn_scenario_new_name']='Сценарио {n}';
$ec_lang['lpn_scenario_prompt_name']='Назив овог сценарија';
$ec_lang['lpn_scenario_rename']='Преименуј сценарио…';
$ec_lang['lpn_scenario_delete']='Обриши сценарио';
$ec_lang['lpn_scenario_delete_ask']='Обрисати сценарио {name}? Сам цртеж се не мења.';
$ec_lang['lpn_scenario_delete_goes']='Његове сопствене вредности ({n}) бришу се заједно с њим.';
$ec_lang['lpn_scenario_delete_stays']='Ове алтернативе које користи остају у пројекту: {list}.';
$ec_lang['lpn_scenario_delete_has_children']='Сценарио {name} не може се обрисати јер има подређене: {list}. Прво обришите њих, или их преместите под другог родитеља.';
// Edited by TGH 2026-09-07
// "Base scenario", not bare "Base" -- an ENGLISH fix, so this needs no _syn either. This is the one
// place the polysemy genuinely bites: here the word sits beside a NUMBER, in a field popup with no
// scenario dropdown nearby to frame it, which is exactly the reading that invites "base amount".
// The dropdown keeps the short name (lpn_scenario_base); only the exposed use is disambiguated.
// Same label-versus-sentence distinction that decided the eigenvalue fixes in sprint 316.
$ec_lang['lpn_scenario_deactivated']='{id} је изван мреже у сценарију {scenario}. И даље је на цртежу и у вашим осталим сценаријима.';
$ec_lang['lpn_scenario_delete_in_base']='Да бисте га уклонили са цртежа, обришите га у сценарију {base}.';
$ec_lang['lpn_scenario_only_deleted']='{id} је обрисан. Био је део само сценарија {scenario}.';
$ec_lang['lpn_scenario_delete_blocked']='{id} није обрисан, јер веза {link} завршава на њему, а та веза постоји и ван сценарија {scenario}. Да обришете оба, обришите их у сценарију {base}.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_scenario_basic']='Основни режим';
$ec_lang['lpn_scenario_basic_tip']='Означено: алтернативе су сакривене и аутоматске, сваки сценарио приказује своје сопствене вредности као своје, а сви нови сценарији су деца сценарија Основа; Менаџер сценарија приказује листу сценарија, а табела Сценарији није приказана. Неозначено: Менаџер сценарија приказује своје стабло и табела Сценарији је приказана, а алтернативе се могу делити међу сценаријима. Основни режим је онемогућен када пројекат има односе сценарија и алтернатива које Основни режим не може да прикаже.';
$ec_lang['lpn_scenario_basic_misfit']='Овај пројекат има односе сценарија и алтернатива који нису спојиви са Основним режимом сценарија, па је Основни режим онемогућен.';
$ec_lang['lpn_scenario_basic_misfit_base']='Сценарио Основа користи алтернативу која није Основа.';
$ec_lang['lpn_scenario_copy']='Копирај сценарио';
$ec_lang['lpn_scenario_copy_tip']='Копира отворени сценарио и његове сопствене вредности, и отвара копију.';
$ec_lang['lpn_scenario_copy_off']='Копирај сценарио ради у Основном режиму. Када је Основни режим искључен, додајте сценарио и изаберите његове алтернативе у табели Сценарији.';
$ec_lang['lpn_sm_title']='Менаџер сценарија';
$ec_lang['lpn_sm_menu']='Менаџер сценарија…';
$ec_lang['lpn_pane_tab_scenarios']='Сценарији';
$ec_lang['lpn_sm_col_parent']='Родитељ';
$ec_lang['lpn_sm_add_child']='Додај подређени';
$ec_lang['lpn_sm_add_base']='Додај основу';
$ec_lang['lpn_sm_add_base_tip']='Додајте још један сценарио Основа. Почиње као копија Основе, са својим алтернативама, а касније измене Основе га не мењају.';
$ec_lang['lpn_sm_add_base_alt_tip']='Додајте још једну алтернативу Основа. Почиње као копија вредности Основе у овој категорији, а касније измене Основе је не мењају.';
$ec_lang['lpn_sm_delete']='Обришите изабрану ставку. Ставка у употреби не брише се.';
$ec_lang['lpn_sm_base_kept']='Основа стабла не брише се. Друга Основа додата командом Додај основу брише се када је ништа не користи.';
$ec_lang['lpn_sm_rename']='Преименуј';
$ec_lang['lpn_sm_rename_alts_ask']='Преименовати алтернативе истог назива?';
$ec_lang['lpn_sm_make_current']='Постави као тренутни';
// Tips on greyed Scenario manager commands, saying why they are greyed (Perry, 2026-10-11).
$ec_lang['lpn_sm_current_already']='Овај сценарио је већ тренутни сценарио.';
$ec_lang['lpn_sm_none_selected']='Прво изаберите ставку у стаблу.';
$ec_lang['lpn_sm_base_named']='Основа стабла не преименује се.';
$ec_lang['lpn_sm_merge_up']='Споји навише';
$ec_lang['lpn_sm_merge_up_tip']='Преместите сопствене вредности изабране алтернативе у алтернативу изнад ње у стаблу. Изабрана алтернатива затим наслеђује те вредности.';
$ec_lang['lpn_sm_merge_up_root']='Алтернатива Основа нема ништа изнад себе у шта би се спојила.';
$ec_lang['lpn_sm_merge_none']='Алтернатива {name} нема сопствених вредности за спајање.';
$ec_lang['lpn_sm_merge_pick']='У коју алтернативу спојити сопствене вредности алтернативе {name}? Њен родитељ је наведен први.';
$ec_lang['lpn_sm_merge_ask']='Преместити сопствене вредности ({n}) алтернативе {name} навише у {target}? После тога их она наслеђује уместо да их замењује. Ово можете поништити.';
$ec_lang['lpn_sm_merge_skipped']='{between} такође замењује ове вредности. Прескаче се и не мења, па ће {name} читати њих из {between}, а не из {target}:';
$ec_lang['lpn_sm_merge_line']='{asset}: {property}';
$ec_lang['lpn_sm_copy_up']='Копирај навише';
$ec_lang['lpn_sm_copy_up_tip']='Копирајте сопствене вредности изабране алтернативе у алтернативу изнад ње у стаблу. Изабрана алтернатива задржава своје сопствене вредности.';
$ec_lang['lpn_sm_copy_up_root']='Алтернатива Основа нема ништа изнад себе у шта би се копирала.';
$ec_lang['lpn_sm_copy_none']='Алтернатива {name} нема сопствених вредности за копирање.';
$ec_lang['lpn_sm_copy_pick']='У коју алтернативу копирати сопствене вредности алтернативе {name}? Њен родитељ је наведен први.';
$ec_lang['lpn_sm_copy_ask']='Копирати сопствене вредности ({n}) алтернативе {name} навише у {target}? {name} их задржава као своје сопствене вредности. Ово можете поништити.';
$ec_lang['lpn_sm_copy_skipped']='{between} такође замењује ове вредности. Прескаче се и не мења, па задржава своје вредности за њих:';
$ec_lang['lpn_sm_list_overrides']='Менаџер сопствених вредности…';
$ec_lang['lpn_sm_list_overrides_tip']='Наведите сопствене вредности сценарија по категоријама, сваку са наслеђеном вредношћу коју замењује, и уклоните било коју од њих.';
$ec_lang['lpn_sm_list_overrides_none']='Овај сценарио нема сопствених вредности.';
$ec_lang['lpn_ovl_title']='Менаџер сопствених вредности: {name}';
$ec_lang['lpn_ovl_note']='Ово су вредности које овај сценарио сам поставља у алтернативама које користи, свака са вредношћу коју замењује. Вредности које наслеђује нису наведене нити пребројане. Уклоните сопствену вредност да вратите наслеђену вредност; Поништи је враћа. Изаберите ID да одете на елемент на мапи.';
$ec_lang['lpn_ovl_clear_selected']='Уклони изабране сопствене вредности';
$ec_lang['lpn_ovl_clear_all']='Уклони све сопствене вредности';
$ec_lang['lpn_ovl_clear_all_ask']='Уклонити све сопствене вредности ({n}) сценарија {name}? Свака вредност се враћа на наслеђену. Поништи то враћа.';
$ec_lang['lpn_ovl_pick_tip']='Изаберите ову сопствену вредност за дугме Уклони изабране сопствене вредности.';
$ec_lang['lpn_ovl_bubble_off']='Није на мапи';
$ec_lang['lpn_ovl_bubble_moved']='{quantity}, померено или промењене величине';
$ec_lang['lpn_ovl_group']='{category}: {alternative}';
$ec_lang['lpn_ovl_col_override']='Сопствена вредност';
$ec_lang['lpn_ovl_col_inherited']='Наслеђена вредност';
$ec_lang['lpn_ovl_col_inherited_tip']='Вредност коју овај сценарио чита без сопствене вредности: вредност родитеља алтернативе, или вредност Основе.';
$ec_lang['lpn_ovl_same']='(исто)';
$ec_lang['lpn_ovl_same_tip']='Једнако наслеђеној вредности. И даље је сопствена вредност и броји се.';
$ec_lang['lpn_sm_help']='Како раде сценарији и алтернативе:\n\nУ Основном режиму, алтернативе су сакривене и аутоматске, а сви нови сценарији су деца сценарија Основа.\n\nКада је Основни режим искључен, доступно је сложено стабло наслеђивања, а алтернативе се могу делити међу сценаријима. Али подразумевано понашање измена када је потребна нова веза са алтернативом (у одсуству проактивног управљања од стране корисника) јесте да се направи алтернатива названа као тренутни сценарио, што даје сваком сценарију његов јединствен скуп алтернатива.\n\nСвојства и подешавања припадају категоријама алтернатива које се појављују као колоне табеле сценарија и алтернатива и као опције управљања у Менаџеру сценарија.\n\nСопствене вредности се праве у сценаријима, али стварно припадају одговарајућим алтернативама придруженим сценарију; сценарио је дакле као прозор ка својим алтернативама. Придруживањима алтернатива сценаријима управља се у другом панелу Менаџера сценарија или у табели Сценарији у доњем панелу. Прављење новог сценарија не прави никакве алтернативе; нови сценарио користи алтернативе свог родитеља док се не направе сопствене вредности којима су потребне нове алтернативе. Када се сопствене вредности праве у сценарију, чувају се у одговарајућој алтернативи за сценарио; ако сценарио нема такву алтернативу, прави се нова алтернатива са називом сценарија.\n\nПример: правите сценарио „Слика: ID-ови чворова и веза“ и мењате Текст да гласи „ID-ови чворова и веза“. Када правите сценарио, не праве се никакве алтернативе. Али у тренутку када сачувате Текст, прави се алтернатива Текста названа „Слика: ID-ови чворова и веза“ са сопственом вредношћу за Текст. У Основном режиму то видите једноставно као сопствену вредност у самом сценарију.\n\nКопирај својства копира само сопствене вредности. У сваком сценарију осим Основе, копира само сопствене вредности које елемент има у том сценарију.\n\nКако управљати сценаријима:\n\n- Изаберите Сценарији или категорију алтернатива у листи на врху да прикажете њено стабло.\n\n- Направите дете изабране ставке командом Додај подређени. Додај основу додаје још једну Основу, која почиње као копија Основе каква је сада; касније измене Основе је не мењају. Ново дете добија назив по свом родитељу; укуцајте назив да га преименујете. Копирај копира изабрану алтернативу. Споји навише премешта сопствене вредности изабране алтернативе у алтернативу изнад ње, изабрану по називу, а изабрана алтернатива их затим наслеђује; прво именује сваку вредност коју замењује и нека алтернатива коју прескаче, а та вредност се не мења. Да копирате сценарио, у Основном режиму користите Копирај сценарио у менију Сценарији; он копира сопствене вредности сценарија, са алтернативама које их садрже. Додај основу и Копирај сценарио свако прави алтернативе: Додај основу прави алтернативу Основа за нову Основу у свакој категорији која садржи вредности, а Копирај сценарио прави нову алтернативу, названу као копија, за сваку алтернативу која садржи сопствене вредности сценарија.\n\n- Превуците ставку на другу да постане њено дете. Сценарио премештен под новог родитеља од њега наслеђује све што није заменио; оно што је заменио се не мења. Превуците ставку између две ставке да их преуредите.\n\n- Кликните на ставку да је изаберете. Притисните F2 или изаберите Преименуј да преименујете изабрану ставку. Преименовање сценарија пита да ли да се преименују алтернативе које носе његов назив; у Основном режиму се преименују заједно с њим, без питања. Двокликните сценарио или притисните Enter да постане текући. Кликните на стрелицу поред ставке или притисните Лево или Десно да је сажмете или проширите. Кликните десним тастером на ставку за исте команде као дугмад.\n\n- Притисните Delete или кликните на дугме минус да обришете изабрану ставку. Ставка у употреби се не брише, а порука именује оно што је користи. Брисање сценарија са искљученим Основним режимом задржава алтернативе које користи. Брисање сценарија са укљученим Основним режимом брише и сваку његову алтернативу коју не користи ниједан други сценарио.\n\n- Да сценарио користи другу алтернативу, укључујући Основу, изаберите је у реду сценарија у другом панелу Менаџера сценарија или у табели Сценарији. Сопствена вредност направљена у дељеној алтернативи мења сваки сценарио који је користи.';
$ec_lang['lpn_sm_delete_alt_ask']='Обрисати алтернативу {name}?';
$ec_lang['lpn_sm_in_use']='{item}\nне може се обрисати док га користи\n{list}';
$ec_lang['lpn_sm_alt_delete_has_children']='Алтернатива {name} не може се обрисати јер има подређене: {list}. Прво обришите њих, или их преместите под другог родитеља.';
$ec_lang['lpn_sm_item_scenario']='Сценарио {name}';
$ec_lang['lpn_sm_item_alternative']='Алтернатива {name}';
$ec_lang['lpn_sm_name_taken']='Назив {name} је већ употребљен у овом стаблу.';
$ec_lang['lpn_sm_cycle']='{name} не може да се премести под једног од својих подређених.';
$ec_lang['lpn_sm_used_by']='Користе сценарији: {n}';
$ec_lang['lpn_sm_used_by_tip']='Користи: {list}';
$ec_lang['lpn_sm_used_by_none']='Не користи га ниједан сценарио';
$ec_lang['lpn_sm_tree_all']='Све';
$ec_lang['lpn_sm_tree_unused']='Све неискоришћено';
$ec_lang['lpn_sm_unused_none']='Ништа';
$ec_lang['lpn_sm_all_row_tip']='Двокликните да га отворите у стаблу његове категорије.';
$ec_lang['lpn_sm_compare_tip']='Укључи у Поређење сценарија';
$ec_lang['lpn_sm_inherited']='наслеђено';
$ec_lang['lpn_sm_shared_note']='Дели се са: {list}';
$ec_lang['lpn_scncmp_none_checked']='Ниједан сценарио није означен за поређење. Означите сценарије у Менаџеру сценарија.';
$ec_lang['lpn_time_scn_overrides']='Сопствене вредности сценарија:';
$ec_lang['lpn_settings_table_major']='Главни наслов';
$ec_lang['lpn_settings_table_minor']='Поднаслов';
$ec_lang['lpn_settings_table_category']='Категорија';
// The Settings table's third heading level, between Minor heading and Setting: the label field, coloured
// field, asset or custom property a group of settings belongs to (Tom, 2026-10-07: "We could call it
// 'Owner'.").
$ec_lang['lpn_settings_table_owner']='Власник';
$ec_lang['lpn_settings_table_setting']='Подешавање';
$ec_lang['lpn_settings_table_yes']='Да';
$ec_lang['lpn_settings_table_no']='Не';
$ec_lang['lpn_settings_row_of']='{setting}, {member}';
$ec_lang['lpn_settings_row_labels_field']='{labels}: {field}';
$ec_lang['lpn_settings_row_labels_part']='{labels}: {field}, {part}';
$ec_lang['lpn_settings_row_labels_customer']='Ознаке потрошача';
$ec_lang['lpn_settings_row_label_before']='Текст испред';
$ec_lang['lpn_settings_row_label_after']='Текст иза';
// A label field's settings, named in the Setting column with the field itself in the Owner column
// (Tom, 2026-10-07: "Symbology.Node labels.ID.Is Active", "Show order", "Drop order"). Whether the
// value appears on the label at all; where it sits on the label (1 first); which value is given up
// first when labels crowd (1 first).
$ec_lang['lpn_settings_row_label_on']='Активно';
$ec_lang['lpn_settings_row_label_show']='Редослед приказа';
$ec_lang['lpn_settings_row_label_drop']='Редослед изостављања';
// The Setting column of an ID prefix row; the asset it applies to is in the Owner column.
$ec_lang['lpn_settings_row_id_prefix']='Префикс ID-а';
$ec_lang['lpn_settings_row_symbol_cap_multiple']='Највећи симбол, као умножак типичне дужине цеви';
$ec_lang['lpn_settings_row_symbol_cap_percentile']='Типична дужина цеви, као перцентил свих дужина цеви';
$ec_lang['lpn_settings_row_contour_labels']='Ознаке изолинија';
$ec_lang['lpn_settings_row_check_freq']='Учесталост провере стања';
$ec_lang['lpn_settings_row_max_check']='Највећи број провера стања';
$ec_lang['lpn_settings_row_status_report']='Извештај о стању';
$ec_lang['lpn_settings_row_pda_src']='Опције зависне од притиска наведене у датотеци';
$ec_lang['lpn_settings_row_quality_option']='Опција квалитета како је датотека наводи';
$ec_lang['lpn_settings_row_tolerance']='Тачност (старији пројекти)';
$ec_lang['lpn_settings_row_emitter_exponent_old']='Експонент прскалице (старији пројекти)';
$ec_lang['lpn_settings_row_elev_source_old']='Извор коте (старији пројекти)';
$ec_lang['lpn_settings_row_basemap']='Подлога мапе';
$ec_lang['lpn_settings_row_basemap_last']='Подлога мапе на коју се враћа';
$ec_lang['lpn_settings_row_customer_max_width']='Прикажи ознаке потрошача када је приказана ширина мапе једнака овој или мања';
$ec_lang['lpn_settings_row_quality_step']='Временски корак квалитета';
$ec_lang['lpn_settings_row_view']='Приказ мапе (центар и размера)';
$ec_lang['lpn_settings_row_bubbles']='Графикони временских низова на мапи';
$ec_lang['lpn_settings_row_contour_fill']='Попуна изолинија';
$ec_lang['lpn_settings_row_contour_opacity']='Непровидност попуне изолинија';
$ec_lang['lpn_settings_row_contour_interval']='Интервал изолинија';
$ec_lang['lpn_settings_row_contour_buffer']='Појас изолинија';
$ec_lang['lpn_settings_row_contour_terrain']='Тло изолинија између чворова из Mapbox DEM';
$ec_lang['lpn_settings_row_new_asset']='Нови елементи: {setting}';
$ec_lang['lpn_settings_row_default']='{value} (подразумевано)';
$ec_lang['lpn_settings_row_view_value']='Центар {x}, {y}; размера {s}';
$ec_lang['lpn_settings_held_in']='Сопствена вредност у {scenario}.';
$ec_lang['lpn_settings_view_center']='Центар мапе';
$ec_lang['lpn_settings_view_scale']='Размера мапе';
$ec_lang['lpn_settings_view_scale_tip']='Размера у центру мапе, као 1:N. Упишите 1:2000, или само 2000, да зумирате на ту размеру.';
$ec_lang['lpn_settings_view_top_left']='Горњи леви угао';
$ec_lang['lpn_settings_view_bottom_right']='Доњи десни угао';
$ec_lang['lpn_settings_view_save']='Сачувај овај приказ у овом сценарију';
$ec_lang['lpn_settings_view_save_tip']='Чува овај центар и размеру мапе у отвореном сценарију, па отварање тог сценарија помера мапу овде. Померање мапе после тога ништа не мења док ово поново не притиснете. Уклоните сопствену вредност да поново пратите приказ сценарија {base}.';
$ec_lang['lpn_settings_row_basemap_osm']='Мапа улица';
$ec_lang['lpn_settings_row_basemap_satellite']='Сателитски снимци';
$ec_lang['lpn_settings_row_basemap_topo']='Топографска мапа';
$ec_lang['lpn_settings_units_one_project']='Јединице су исте у сваком сценарију.';
$ec_lang['lpn_settings_restore_base_only']='Пређите на Основу да вратите подразумеване вредности.';
$ec_lang['lpn_alt_cat_physical']='Физичко';
$ec_lang['lpn_alt_cat_demand']='Потрошња';
$ec_lang['lpn_alt_cat_topology']='Активна топологија';
$ec_lang['lpn_alt_cat_topology_tip']='Активација елемената';
$ec_lang['lpn_alt_cat_initial']='Почетна подешавања';
$ec_lang['lpn_alt_cat_constituent']='Састојак';
$ec_lang['lpn_alt_cat_fireflow']='Противпожарни проток';
$ec_lang['lpn_alt_cat_energy']='Трошак енергије';
$ec_lang['lpn_alt_cat_text']='Текст';
$ec_lang['lpn_alt_cat_presentation']='Презентација';
// Edited by TGH 2026-09-07
// Task 721: the scenarios every new project starts with. Keep the leading number: the list sorts
// by name, and the numbers hold Tom's order in every language.
$ec_lang['lpn_scenario_preset_flow_static']='1. Тест протока: Статички';
$ec_lang['lpn_scenario_preset_flow_static_tip']='Калибрација теста протока за пројектовану мрежу при протоку 0. У овом сценарију поставите потрошњу на свим чворовима на 0.';
$ec_lang['lpn_scenario_preset_flow_mid']='2. Тест протока: Средњи';
$ec_lang['lpn_scenario_preset_flow_mid_tip']='Калибрација теста протока за пројектовану мрежу при првом пријављеном протоку. У овом сценарију поставите потрошњу на чвору кроз који тече на први измерени проток, а потрошњу на свим осталим чворовима на 0.';
$ec_lang['lpn_scenario_preset_flow_max']='3. Тест протока: Максимални';
$ec_lang['lpn_scenario_preset_flow_max_tip']='Калибрација теста протока за пројектовану мрежу при највећем пријављеном протоку. У овом сценарију поставите потрошњу на чвору кроз који тече на највећи измерени проток, а потрошњу на свим осталим чворовима на 0.';
$ec_lang['lpn_scenario_preset_average_day']='4. Просечан дан';
$ec_lang['lpn_scenario_preset_average_day_tip']='Множилац потрошње 1: свака потрошња како је унета, што се узима као потрошња просечног дана.';
$ec_lang['lpn_scenario_preset_max_day']='5. Максималан дан';
$ec_lang['lpn_scenario_preset_mult_tip']='Множилац потрошње {mult} пута просечан дан, привремена вредност. Већина система је између {lo} и {hi} (National Research Council, 2006). Вредност за систем који се моделира поставите у Подешавања, Прорачун, Хидраулика, Множилац потрошње.';
$ec_lang['lpn_scenario_preset_peak_hour']='6. Часовни врхунац';
$ec_lang['lpn_delete_drops_overrides']='Брисање овог елемента брише и његове сопствене вредности сценарија ({n}). Наставити?';
$ec_lang['lpn_push_base_only']='Ова радња мења сам цртеж, па се може извршити само у {base}. Пређите на {base} и покушајте поново.';
$ec_lang['lpn_field_active']='Активно?';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_active_tip']='Искључите ову кућицу да бисте оставили елемент на цртежу, али ван мреже: приказује се сиво, а решавач га игнорише. У сценарију се овако цев чини активном или неактивном.';
// ---- Task 412: a Base-wide property SAYS it is Base-wide ----
// Shown only inside a scenario, on the rows that have no "Only in this scenario" box, so the two
// states are read the same way. Before this, a Base-wide row was announced by an ABSENCE, and an
// absence cannot be told from an oversight (Tom, 2026-08-17: "How do they know, other than trial
// and error, that position applies to all?"). Static text, never a permanently-unticked box.
// Carries the sentence Task 338 owes: the drawing belongs to the network, not to the scenario.
// A scenario is a set of water values; two scenarios of one network must look the same, or you
// cannot compare them.
$ec_lang['lpn_settings_emitter_exponent']='Експонент прскалице';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_emitter_exponent_tip']='Изложилац у EPANET-овој једначини емитера за прскалице и цурења: проток = коефицијент × притисак степенован овим изложиоцем. Мења резултате само у чворовима са коефицијентом емитера.';
// The Settings panel's Computation section (Tom, 2026-08-10). "Computation", not "Solver": what the
// two rows under it decide is the arithmetic the user gets, and "solver" names the internals.
$ec_lang['lpn_elev_dem_sample']='Очитај DEM';
$ec_lang['lpn_elev_dem_sample_tip']='Очитава коту из DEM-а за овај чвор и приказује је испод. Ништа у пољу Кота се не мења. Хоризонтална резолуција DEM-а је око 30 m за већи део Земље, а финија тамо где постоје бољи подаци.';
$ec_lang['lpn_elev_dem_use']='Користи DEM';
$ec_lang['lpn_elev_dem_use_tip']='Уписује коту из DEM-а за овај чвор у поље Кота изнад, замењујући оно што тамо стоји. Прво очитава DEM ако то још није урађено. Једно Опозови враћа претходну вредност.';
$ec_lang['lpn_elev_dem_none']='DEM нема коту за овај чвор.';
$ec_lang['lpn_elev_dem_said']='Mapbox DEM кота: {v} {u}.';
$ec_lang['lpn_settings_elev_source']='Извор коте';
$ec_lang['lpn_settings_elev_source_tip']='Тачност Mapbox DEM у 2026, хоризонтална па вертикална: 1–10 m и мање од 1 m у САД, 2–10 m и 1–3 m у Европи и Јапану, 30 m и 10–16 m глобално, и 90 m и више од 16 m на половима.';
$ec_lang['lpn_settings_elev_source_typed']='Унета вредност';
$ec_lang['lpn_settings_elev_source_dem']='DEM (Mapbox)';
$ec_lang['lpn_settings_accuracy']='Тачност';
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
$ec_lang['lpn_settings_default_is']='Подразумевана вредност је {n}.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_accuracy_tip']='Граница конвергенције коју решавач мора достићи пре него што стане, мерена као укупна промена протока од једног покушаја до следећег, подељена укупним протоком у везама. Мањи број је тачнији и дуже траје.';
$ec_lang['lpn_settings_specific_gravity']='Специфична тежина';
// **THE PASHTO COLLISION THIS ANSWERS IS REAL AND IS INSIDE PASHTO** (sprint 584-wave1). ps renders
// this key with the word غلظت, which carries BOTH viscosity/thickness AND concentration -- so it
// collided with the word the same sprint used for lpn_result_concentration, on the same screen.
// Tom approved a synonym on 2026-09-06. **HIS FIRST WORDING WAS 'Relative rate of diffusion' and it
// is NOT what shipped**: that is diffusivity, and this key is viscosity. He was given a friction
// entry that quoted a translator's mistaken description of the key without anyone checking it
// against this file -- so the note below says what the number IS and what it is NOT, because two
// separate readers have now reached for a transport coefficient on a fluid property.
$ec_lang['lpn_settings_trials']='Максималан број покушаја';
$ec_lang['lpn_settings_trials_tip']='Колико покушаја је дозвољено пре него што решавач одустане од мреже која не конвергира.';
// **THE REST OF EPANET'S HYDRAULIC OPTIONS GET A ROW EACH** (Tom, 2026-08-29: *"every setting from
// EPANET must be added and implemented unless research says otherwise"*). Written in OUR words and
// not EPANET's -- there is no "Unbalanced" or "DampLimit" on the page, because a name only a person
// who already reads .inp files can parse teaches nobody anything.
//
// **EACH TIP SAYS WHICH SOLVER READS THE BOX, AND THAT IS THE LOAD-BEARING SENTENCE.** These five
// act inside EPANET's iteration and the built-in solver has no equivalent term, so a user who does
// not know which engine is answering cannot tell a control that did nothing from a setting that had
// no effect. Saying it in the tip is cheaper than a second Settings section, and honest.
$ec_lang['lpn_settings_unbalanced']='Ако не конвергира';
$ec_lang['lpn_settings_unbalanced_tip']='Радња за мрежу која је потрошила своје покушаје и још увек није конвергирала. Дозвољавање додатних покушаја често доводи до конвергенције. Заустављање пријављује последњи покушај онаквим какав јесте, што није решење.';
$ec_lang['lpn_settings_unbalanced_continue']='Дозволи додатне покушаје';
$ec_lang['lpn_settings_unbalanced_stop']='Заустави и пријави последњи покушај';
$ec_lang['lpn_settings_unbalanced_trials']='Додатни покушаји пре пријављивања';
$ec_lang['lpn_settings_unbalanced_trials_tip']='Број додатних покушаја дозвољених пошто се потроши максимум изнад, пре него што се пријави последњи покушај.';
$ec_lang['lpn_settings_head_error']='Граница грешке напора';
$ec_lang['lpn_settings_head_error_tip']='Додатни тест који решавач мора да прође пре него што стане: највећа преостала грешка напора у било којој цеви. Нула значи да се овај тест не примењује. Само EPANET решавач чита ово поље.';
$ec_lang['lpn_settings_flow_change']='Граница промене протока';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_flow_change_tip']='Додатни тест који решавач мора да прође пре него што стане: највећа промена протока у било којој цеви од једног покушаја до следећег. Нула значи да се овај тест не примењује. Само EPANET решавач чита ово поље.';
$ec_lang['lpn_settings_damp_limit']='Пригушење почиње на';
$ec_lang['lpn_settings_damp_limit_tip']='Тачност при којој решавач почиње да прави мање кораке, што може помоћи мрежи која осцилује да конвергира. Нула значи да решавач никада не пригушује. Само EPANET решавач чита ово поље.';
$ec_lang['lpn_settings_option_unset']='Није наведено';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_demand_multiplier_tip']='Један фактор који се примењује на сваку потрошњу у мрежи одједном. Сваки сценарио може имати засебну вредност, па се просечан дан, максималан дан или врхунски час могу направити променом само овог подешавања.';
$ec_lang['lpn_settings_engine_native']='Користи уграђени решавач када је могуће';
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
$ec_lang['lpn_settings_engine_native_tip']='Означите ово да бисте користили уграђени решавач. У супротном се користи EPANET решавач америчке агенције EPA. Уграђени решавач покреће сваку мрежу коју страница гради, укључујући симулацију током продуженог периода и анализу EPANET-MSX, а статусна трака наводи који је решавач коришћен. Улаз који EPANET не прихвата не прихвата ни уграђени решавач, а статусна трака то пријављује. При првом коришћењу EPANET решавача преузима се око 650 KB, који потом остаје сачуван на овом уређају.';
$ec_lang['lpn_engine_loading']='Учитавање EPANET решавача…';
$ec_lang['lpn_engine_failed']='EPANET решавач није могао да се учита. Приказан је уграђени решавач уместо њега.';
$ec_lang['lpn_engine_failed_why']='{reason} Уместо тога се приказује уграђени решавач.';
// Said out loud, never silently: the user picked the built-in solver and this network was sent to
// the EPANET solver anyway, because it holds a valve the built-in solver does not calculate. The
// setting is not changed, so removing the valve puts the page straight back on the chosen engine.
$ec_lang['lpn_unit_unknown']='Овај цртеж наводи јединицу коју ова страница не нуди: {unit}. Све је сачувано и приказано тачно онако како је унето, и ништа није промењено. Одговори не могу да се дају док ова страница не препозна ту јединицу, јер не постоји начин да се утврди колика је.';
$ec_lang['lpn_engine_manning_note']='Напомена: са Манинговом храпавошћу, EPANET заокружује константу у Манинговој једначини, па губитак напора испадне за око 0,6% нижи него у тачном облику.';
// ---- EPANET said no (ROADMAP Task 471) -------------------------------------------------------
// Three sentences for three different facts, on the model of lpn_unit_unknown: what would not
// happen, what the solver itself objected to, and where the numbers on screen actually came from.
// A user told only the first goes looking for a broken pipe; a user told none of them -- which is
// what shipped until now -- reads our own solver's answer as EPANET's.
$ec_lang['lpn_engine_refused']='EPANET решавач није прихватио ову мрежу, па се прорачун није покренуо.';
// {message} is EPANET's own text and is NOT translated: it names what the solver choked on, which
// is the only part a user can act on, and nothing of ours could reconstruct it.
$ec_lang['lpn_engine_refused_why']='Порука EPANET решавача: {message}';
$ec_lang['lpn_engine_refused_fallback']='Бројеви на екрану потичу од уграђеног решавача уместо тога.';
// A run EPANET started and could not finish, for example when a tank empties and the junctions it
// fed have no other source (Error 110). {time} is the run time it stopped at, H:MM.
$ec_lang['lpn_time_run_stopped']='EPANET прорачун није успео у {time}, па нема резултата. Извештај Прорачун: извештај објашњава зашто.';
$ec_lang['lpn_time_stat_stopped']='{statistic} није приказано: прорачун је заустављен пре краја периода.';
$ec_lang['lpn_time_stopped_no_quality']='Резултати квалитета воде нису израчунати, јер анализа квалитета почиње после краја хидрауличког прорачуна.';
$ec_lang['lpn_energy_stopped']='EPANET прорачун је заустављен пре краја периода, па резултати енергије пумпи нису израчунати.';
$ec_lang['lpn_time_run_stopped_kept']='EPANET прорачун је заустављен у {time}. Резултати се приказују до {solved}, последњег периода који је решен, а после њега се ништа не приказује. Извештај Прорачун: извештај објашњава зашто.';
// Why a stopped run stopped, read from EPANET's own run report (R-402). {link} is the link EPANET
// had just closed, {tank} the tank at one end of it, {nodes} the ids of the nodes EPANET then could
// not solve for, comma-separated. Follows lpn_time_run_stopped or lpn_time_run_stopped_kept.
$ec_lang['lpn_time_run_cut_off']='EPANET је затворио {link}, а затим није могао да реши {nodes}.';
$ec_lang['lpn_time_run_cut_off_full']='Тенк {tank} је био пун, па је EPANET затворио {link} да одржи воду ван њега, а затим није могао да реши {nodes}. То се може десити када из пуног тенка не отиче вода, као када је свака потрошња нула. Потрошња мало изнад нуле, или ниво тенка мало испод максимума, то избегава.';
$ec_lang['lpn_time_run_cut_off_empty']='Тенк {tank} је био празан, па је EPANET затворио {link} да се не празни даље, а затим није могао да реши {nodes}.';
// The run's own version of that last sentence: a period run has a moment and a tank level to name,
// and a one-moment solve does not, which is where the shared label stops.
$ec_lang['lpn_time_run_fell_back']='Бројеви на екрану потичу од уграђеног решавача уместо тога. Он рачуна један тренутак одједном, па је ово мрежа само у тренутку {time}, при чему сваки тенк и даље стоји на почетном нивоу.';
// ---- controls we could not use (ROADMAP Task 466) ---------------------------------------------
// A control naming an element that is no longer drawn has to be left out -- EPANET rejects the
// whole network over one of them -- and {ids} names which, because "a control was ignored" with
// nothing to point at leaves the user reading every sentence they ever wrote.
// Edited by TGH 2026-09-07
$ec_lang['lpn_control_dangling_note']='Ове контроле именују елемент који више није у овом пројекту, па су изостављене: {ids}';
$ec_lang['lpn_control_unreadable_note']='Ове контроле нису могле да се прочитају, па су изостављене: {ids}';
$ec_lang['lpn_control_inactive_note']='Ове контроле упућују на елемент који је неактиван у овом сценарију, па се занемарују у његовом прорачуну: {ids}';
$ec_lang['lpn_rule_inactive_note']='Ова правила упућују на елемент који је неактиван у овом сценарију, па се занемарују у његовом прорачуну: {ids}';
$ec_lang['lpn_rule_dangling_note']='Ова правила упућују на елемент кога више нема у овом пројекту, па су занемарена у овом прорачуну: {ids}';
$ec_lang['lpn_rule_unreadable_note']='Ова правила нису могла да се прочитају, па су занемарена у овом прорачуну: {ids}';
$ec_lang['lpn_settings_text_size']='Величина текста (пиксели)';
// Symbols (node circles, pipe width, flow arrows, vertex handles) are sized as a MULTIPLE of the
// text size rather than in their own units (Tom, 2026-07-30), so one number changes how big
// everything on the map is and symbols follow the text into map-vs-screen units automatically.
$ec_lang['lpn_settings_symbol_size']='Величина симбола (пиксели)';
$ec_lang['lpn_settings_link_width']='Дебљина линије везе (пиксели)';
// Task 549: turning the flow arrows off. "Flow direction" is the profession's own phrase and
// EPANET's own display option, so it is named rather than explained; the tip carries the two things
// the label cannot say, which are that the arrows only appear once there are results and that the
// setting travels with the project.
$ec_lang['lpn_settings_show_arrows']='Стрелице смера протока';
$ec_lang['lpn_settings_show_arrows_tip']='Исцртава стрелицу на свакој цеви која показује на коју страну вода тече. Стрелице се појављују после прорачуна, а њихово искључивање не мења резултате.';
$ec_lang['lpn_settings_align_labels']='Поравнај ознаке веза са везама';
$ec_lang['lpn_settings_readability_bias']='Окрени ознаку наопако када се нагне више од овог броја степени лево од вертикале';
$ec_lang['lpn_settings_readability_bias_tip']='Окреће ознаку да остане усправна када се нагне више од овог броја степени лево од вертикале.';
$ec_lang['lpn_settings_mask_labels']='Пуна позадина иза ознака';
$ec_lang['lpn_settings_text_halo']='Ширина ореола текста (проценат величине текста)';
$ec_lang['lpn_settings_text_halo_tip']='Ширина пуног оквира иза текста на мапи, као проценат величине текста. Важи када је укључена Пуна позадина иза ознака.';
// Task 408: dragging a label away from its node draws a leader line, and this pulls that line onto
// a round angle when the drag comes close to one. The values are numbers and the degree sign, which
// need no translation; "Off" borrows lpn_settings_legend_off, the same word for the same idea.
// **NOT "snap to grid"** -- nothing here snaps to a grid of positions, and a reader who has used a
// drawing program would expect exactly that from those words.
$ec_lang['lpn_settings_leader_snap']='Прицепи линије ознаке на задате углове';
// Edited by TGH 2026-09-07
// **THE LABELING THRESHOLD** (Tasks 669 and 705). The row's name is Tom's own wording from the
// Task 705 restorations. Its capture button reuses lpn_settings_label_use_view, the customer
// row's key, because it is the same button doing the same thing. The placeholder is the only place
// on screen that says what a blank box means. The length unit is shown beside the box at run time.
$ec_lang['lpn_settings_label_max_width']='Прикажи ознаке када је мапа зумирана на ову ширину или мање';
// **NO LONGER SAYS ANYTHING ABOUT SYMBOL SIZE** (Task 705, Tom, 2026-09-22: *"I'd prefer not to have
// two rules"*, removing the "piggyback" where a blank box here also decided where symbols stopped
// growing). That rule now lives entirely in lpn_settings_symbol_cap_tip below.
// **0 IS NEVER, IN THE CUSTOMER TIP'S OWN WORDING** (2026-09-23, replacing "Thematic map
// (colors only)"). See lpn_labels_customer_width_tip above for the pattern this follows.
// **LAST SENTENCE REMOVED** (Tom, 2026-09-23 (c): "similar to the all labels tip, but with the
// last sentence removed since it's misleading") -- "Text you placed yourself stays, and your label
// choices are kept either way" implied this row decides what survives, which it does not.
$ec_lang['lpn_settings_label_max_width_tip']='Ознаке се исцртавају само док је приказ мапе овако широк или ужи. Оставите поље празно да их исцртавате на сваком зуму. Упишите 0 да никада не исцртавате ознаку, на било ком зуму.';
// **"ALWAYS SHOW", NOT "ALWAYS SHOW LABELS"** (Tom, 2026-09-23 (a)) -- shared as the placeholder
// for both the all-labels row above and the customer row (lpn_labels_customer_width_tip's row),
// so a word this generic does not need "labels" or "customer labels" to say what a blank box means.
$ec_lang['lpn_settings_label_always']='Увек прикажи';
// **THE ONE MAXIMUM-SYMBOL-SIZE RULE** (Task 705, his own wording, 2026-09-22: *"Prevent nodes from
// scaling larger than __ times the length of the __ percentile pipe"*). Split across three keys
// because the row holds two number boxes; the row label is the leading fragment, `_mid` sits
// between the boxes and `_post` follows the second one (which is shown as a percentage, so "20"
// reads as "20% percentile pipe").
$ec_lang['lpn_settings_symbol_cap_sentence']='Спречи чворове да се увећају преко {n} пута дужине {p} перцентилне цеви';
$ec_lang['lpn_settings_symbol_cap_tip']='Чвор престаје да расте на терену чим би његов пречник био овај број пута већи од дужине цеви на овом перцентилу свих дужина цеви у мрежи. Изнад те тачке на мапи, чворови, цеви и остали симболи се смањују на екрану док зумирате ка споља, уместо да расту на терену. Резервоари и тенкови су изузетак и задржавају своју величину на екрану при сваком зуму.';
// Fading the symbols (not the labels) is a LAYOUT aid: it lets a backdrop aerial or plan show
// through the network while you place nodes on top of it (Tom, 2026-07-30).
$ec_lang['lpn_settings_symbol_opacity']='Непрозирност симбола (0 до 1)';
// The counterpart control: fade the backdrop image so a busy or dark one stops swallowing the
// network drawn over it (Tom, 2026-07-30).
$ec_lang['lpn_settings_backdrop_opacity']='Непрозирност позадинске слике (0 до 1)';
// Task 617: a display-time filter on the street or satellite tiles only; the drawing and the credit are untouched.
$ec_lang['lpn_settings_basemap_style']='Стил подлоге мапе';
$ec_lang['lpn_basemap_style_normal']='Нормално';
$ec_lang['lpn_basemap_style_muted']='Пригушено';
$ec_lang['lpn_basemap_style_faded']='Избледело';
$ec_lang['lpn_basemap_style_grayscale']='Сиве нијансе';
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
$ec_lang['lpn_settings_legend_position']='Положај легенде ознака';
// ROADMAP Task 529. Tom, 2026-08-25, after a phone session: *"one of the legend placement options
// must be 'Off'... Especially the labels legend. With all the control we have given the user, the
// legend is of less value now compared to when we were distinguishing coloured numbers."*
// It sits in the placement dropdown, not beside it as a checkbox, because where the box goes and
// whether it goes anywhere are one decision.
$ec_lang['lpn_settings_legend_off']='Ништа';
// Split from `lpn_settings_legend_off` 2026-09-02 (Task 573 Wave 0). One key served a legend
// POSITION list and a leader-snap ANGLE list; English 'Off' covers both and Spanish does not
// (Ninguno for a position, Desactivado for a switch), so one of the two selects was going to be
// wrong in most of the 26.
$ec_lang['lpn_settings_snap_off']='Искључено';
$ec_lang['lpn_settings_legend_top_left']='Горе лево';
$ec_lang['lpn_settings_legend_top_right']='Горе десно';
$ec_lang['lpn_settings_legend_middle_left']='Средина лево';
$ec_lang['lpn_settings_legend_middle_right']='Средина десно';
$ec_lang['lpn_settings_legend_bottom_left']='Доле лево';
$ec_lang['lpn_settings_legend_bottom_right']='Доле десно';
$ec_lang['lpn_settings_color_node_field']='Боја чвора';
$ec_lang['lpn_settings_color_link_field']='Боја цеви';
$ec_lang['lpn_settings_color_ramp']='Шема боја';
$ec_lang['lpn_settings_color_credits']='Заслуге';
$ec_lang['lpn_color_ramp_epanet']='Плава до црвена (EPANET)';
$ec_lang['lpn_color_ramp_viridis']='Љубичаста до жута (лакше разликовање суседних боја)';
$ec_lang['lpn_color_ramp_gray']='Светло до тамно сива';
$ec_lang['lpn_settings_color_reverse']='Обрни редослед боја';
$ec_lang['lpn_color_none']='Без боје';
$ec_lang['lpn_settings_color_key_position']='Положај легенде боја';
$ec_lang['lpn_settings_color_breaks']='Границе опсега боја';
$ec_lang['lpn_settings_color_equal_intervals']='Једнаки интервали';
$ec_lang['lpn_settings_color_equal_counts']='Једнак број вредности';
$ec_lang['lpn_settings_color_no_values']='Још нема вредности за рад. Прво решите мрежу.';
$ec_lang['lpn_confirm_restore_defaults']='Ресетовати сва подешавања (префиксе ID-а, почетне вредности, подешавања решавача, изглед мапе, положај легенде и видљиве ознаке) на њихове изворне вредности? Ваша мрежа се не мења. Подешавања припадају отвореном пројекту, па ваши други пројекти задржавају своја.';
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
$ec_lang['lpn_settings_wipe_btn']='Почни изнова';
$ec_lang['lpn_confirm_wipe']='Почети изнова и обрисати БАШ СВЕ сачувано за ову страницу: сваки пројекат, сваку позадинску слику, сва подешавања и ваш избор јединица? Страница се поново учитава тачно онако како би је нови посетилац видео. Ово се не може поништити.';

// Share this calculation (ROADMAP Task 228). template_share_link and template_share_copied were
// RETIRED in Task 438 Wave 0: the duplicate control under the Printable Title is gone, the
// navbar's calc_copy_link is the only way to copy a link, and two labels for one behaviour would
// have invited 26 translators to invent a distinction the code does not have. This one survives
// because lib/Menus.lib.php still reads it for the manual-copy box.
$ec_lang['template_share_manual']='Копирајте овај линк:';

// Extended-period simulation: the clock, the run, and the control that steps through it
// (ROADMAP Task 248 and its 248.01 child). The seven settings keep EPANET's own names, because a
// reader who has used EPANET recognises them and a reader who has not is no worse off for a plain
// two-word phrase. Times are written the way EPANET writes them, so the tip has to say that a
// plain number means hours.
$ec_lang['lpn_time_menu']='Време';
// lpn_time_menu_tip was DELETED on 2026-09-08 (Tom: "Time menu tip: Delete."). It named the bottom
// pane's Time tab, that tab is gone, and it had been supplied to pageConfig and read by nothing
// since. Removed from all 27 language files and from the pageConfig supply in the same pass.
$ec_lang['lpn_time_duration']='Укупно време рада';
$ec_lang['lpn_time_hyd_step']='Хидраулички временски корак';
$ec_lang['lpn_time_pattern_step']='Временски корак обрасца';
$ec_lang['lpn_time_pattern_start']='Почетно време обрасца';
$ec_lang['lpn_time_report_step']='Временски корак извештаја';
$ec_lang['lpn_time_report_start']='Почетно време извештаја';
$ec_lang['lpn_time_clock_start']='Време на сату на почетку';
$ec_lang['lpn_time_statistic']='Статистика';
$ec_lang['lpn_time_stat_none']='Ништа';
$ec_lang['lpn_time_stat_averaged']='Просек';
$ec_lang['lpn_time_stat_minimum']='Мин.';
$ec_lang['lpn_time_stat_maximum']='Макс.';
$ec_lang['lpn_time_stat_range']='Опсег';
$ec_lang['lpn_time_clock_day']='Дан {day}, {clock}';
$ec_lang['lpn_time_format_tip']='Упишите време као часове и минуте, на пример 2:30. Обичан број значи часове, тако да 8 значи осам часова. Пола сата је 0:30.';
$ec_lang['lpn_time_running']='Извршава се симулација током продуженог периода.';
// lpn_time_no_engine says "connect to the internet", which is true only offline. For the other causes
// of a failed extended period run the same note ends in {reason}, one of the three sentences below.
$ec_lang['lpn_time_engine_fetch_failed']='Преузимање EPANET решавача није успело. Поново учитајте страницу да покушате опет; можда га блокира заштитни зид, прокси или проширење прегледача.';
$ec_lang['lpn_time_engine_start_failed']='Прегледач је одбио да покрене EPANET решавач. WebAssembly је можда искључен безбедносним подешавањем или проширењем.';
$ec_lang['lpn_time_engine_run_failed']='EPANET прорачун није успео. То је грешка у овој страници; користите везу {wrong} да је пријавите.';
$ec_lang['lpn_time_slider']='Протекло време симулације';
$ec_lang['lpn_time_no_period']='Овај пројекат нема постављену симулацију током продуженог периода, па постоји само један тренутак за приказ. Поставите Укупно време рада у Подешавања, Прорачун, Време да бисте покренули симулацију током продуженог периода.';
$ec_lang['lpn_time_first']='Иди на почетак';
$ec_lang['lpn_time_prev']='Корак уназад';
$ec_lang['lpn_time_play']='Пусти';
$ec_lang['lpn_time_play_tip']='Покрени анимацију';
$ec_lang['lpn_time_pause_tip']='Паузирај анимацију';
$ec_lang['lpn_time_pause']='Паузирај';
$ec_lang['lpn_time_next']='Корак унапред';
$ec_lang['lpn_time_last']='Иди на крај';
$ec_lang['lpn_time_tank']='Танк';
$ec_lang['lpn_time_level']='Ниво воде';
$ec_lang['lpn_time_run']='Израчунај';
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
$ec_lang['lpn_time_run_done']='Прорачун је завршен. Извештајна времена: {frames}. Утрошено време: {secs} s.';
$ec_lang['lpn_time_runbox_hide']='Не приказуј овај прозор поново';
$ec_lang['lpn_settings_runbox']='Прикажи прозор напретка прорачуна';
$ec_lang['lpn_settings_runbox_tip']='Прозор који извештава колико је прорачун одмакао и шта је пронашао. Када је искључен, завршен прорачун исту поруку приказује у статусној линији на неколико секунди уместо тога. Ово је подешавање за овај прегледач, а не за пројекат.';
$ec_lang['lpn_time_run_failed']='Прорачун се није завршио, па нема резултата за касније тренутке.';
$ec_lang['lpn_time_run_report']='Прорачун: извештај';
$ec_lang['lpn_time_run_report_copied']='Копирано';
$ec_lang['lpn_time_run_report_tip']='Оно што је сам EPANET решавач исписао о последњем прорачуну: да ли је конвергирао, и на шта год је упозорио. То је текст самог решавача, не наш.';

$ec_lang['lpn_time_speed']='Брзина';
$ec_lang['lpn_time_speed_tip']='Брзина репродукције';

// ---- The Settings box (ROADMAP Task 441) ----------------------------------------------------
// One box for everything that belongs to the whole project: Labels, Settings, Time and Coloring,
// with an index down the left and a search across the top. The section titles are not new keys --
// each borrows the name it already had (lpn_tool_labels, lpn_tool_settings, lpn_time_menu,
// lpn_settings_colors), so the box cannot drift from the doors that open it.
$ec_lang['lpn_settings_search']='Претражи подешавања';
// **AND-OF-WORDS, STATED AS SUCH** (Tom, 2026-09-23 (g): "can Settings filter work as an AND word
// search? I think it currently works as an entire string search."). It did -- filterSetboxContainer()
// tested the whole typed string as one substring. It now splits on whitespace and requires every
// word somewhere in a row's own searchable text (setboxUnitText()'s name+tip+aria-label+placeholder
// join), so "zoom label" finds a row without either word next to the other. His own sentence is the
// tip, verbatim.
$ec_lang['lpn_settings_search_tip']='Упишите једну реч или више речи да видите подешавања која их сва помињу.';
$ec_lang['lpn_settings_no_match']='Ниједно подешавање не помиње ту реч.';
// The grab strip between the two panes (ROADMAP Task 576). An aria-label, so it is a NAME rather
// than an instruction: what the control adjusts, not how to operate it.
$ec_lang['lpn_setbox_divider']='Ширина списка одељка Подешавања';
$ec_lang['lpn_rpane_empty']='Овде још ништа није прикачено. Све што припада целом пројекту налази се у Подешавањима.';
$ec_lang['lpn_time_settings_open']='Подешавања времена';

// ---- The Settings box's four categories (ROADMAP Task 441, restructured) ---------------------
// Tom, 2026-08-18, using the box for the first time: the four sections it opened with were the
// four panels it had absorbed, which is a history rather than a structure. These are his own
// groupings. THERE IS NO SECTION CALLED "SETTINGS": the box is Settings, so nothing inside it
// repeats the word.
// "Symbology" is the standard word -- QGIS, ArcGIS and Bentley all use it -- and covers both the
// colour a value is drawn in and the label printed beside it.
// "Hydraulics" is EPANET's own name for the friction-method/accuracy/engine group, which also
// leaves room for its siblings (Quality, Reactions) as they arrive.
$ec_lang['lpn_settings_sec_symbology']='Визуелизација';
$ec_lang['lpn_settings_sec_assets']='Елементи';
$ec_lang['lpn_settings_sec_calculation']='Прорачун';
// ROADMAP Task 247. A customer label's CONTENT is the node rows above it (Tom: "Customer labels
// would follow Node styles"), so this section has one control and no checkboxes: how close the
// view has to be before a service is worth lettering.
$ec_lang['lpn_settings_sym_customer']='Потрошач';
$ec_lang['lpn_labels_customer_note']='Ознака потрошача приказује овде изабране вредности. Исцртава се истом величином текста као свака друга ознака на мапи.';
// **THE ROW NAME IS lpn_settings_label_max_width NOW, NOT A KEY OF ITS OWN** (Tom, 2026-09-23:
// "Make the Customer labels and All labels zoom limits settings interfaces identical... Both to
// say 'Show labels when zoomed to this map width or less'"). KEY DELETED: lpn_labels_customer_width
// -- nothing renders it and nothing checks it; it was untranslated in every other language, so
// deleting it costs no translation. The tip stays its own key, since its WORDS differ from the
// all-labels tip (this row's own gate, plus the (e) qualifier that the all-labels limit wins).
$ec_lang['lpn_labels_customer_width_tip']='Ознаке потрошача се исцртавају само док је приказ мапе овако широк или ужи. Оставите поље празно да их исцртавате на сваком зуму. Упишите 0 да никада не исцртавате ознаку потрошача, на било ком зуму. Ово нема ефекта ако је веће од сличног подешавања за све ознаке.';
// ROADMAP Task 247. The capture button beside the width above (Tom, 2026-09-19: "Widest view: Add a
// 'Use current view' button like the other one we restored in a different branch."). The SAME key
// name and the same words as that control, deliberately: it is one idea and a reader who has met it
// once must not have to learn a second wording for it.
$ec_lang['lpn_settings_label_use_view']='Користи тренутни приказ';
$ec_lang['lpn_settings_page']='Страница';
$ec_lang['lpn_saved_project']='Сачувано уз пројекат';
$ec_lang['lpn_saved_browser']='Сачувано у овом прегледачу';
$ec_lang['lpn_saved_session']='Није сачувано';
$ec_lang['lpn_settings_hydraulics']='Хидраулика';
$ec_lang['lpn_settings_quality']='Квалитет воде';
$ec_lang['lpn_settings_quality_track']='Параметар квалитета';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_quality_track_tip']='Изаберите шта прорачун треба да прати кроз цеви: колико дуго је вода у систему, одакле потиче, или хемикалију која реагује док путује. Само хемикалија захтева коефицијенте.';
$ec_lang['lpn_settings_quality_source']='Чвор праћења';
$ec_lang['lpn_settings_quality_source_tip']='Чвор чија се вода прати. Сваки други чвор затим показује удео своје воде који потиче из тог чвора.';
$ec_lang['lpn_quality_none']='Ништа';
$ec_lang['lpn_quality_trace']='Праћење извора';
$ec_lang['lpn_quality_chemical']='Хемикалија која реагује';
$ec_lang['lpn_quality_needs_run']='Квалитет воде се преноси дуж цеви док вода путује, па је потребна симулација током продуженог периода: EPANET решавач и укупно време рада. Поставите Укупно време рада под Време, а затим притисните дугме Израчунај.';
// **THE CHEMICAL / REACTION MODE** (ROADMAP Task 566, dev/water-quality.md). EPANET's own words
// throughout: bulk and wall reaction coefficient, initial quality, concentration. The unit of a
// concentration is TEXT the document states beside the chemical name and is never converted, which
// is why there is no unit family and no unit key here.
// R-323: "Our interface is very clear that these don't matter to the calculations. But
// explanation aside, our interface is arguably less friendly than EPANET because they have a
// dropdown for Mass Units ... and they don't 'require' the chemical name." Split into a name (this
// key) and a Mass units dropdown (lpn_quality_mass_units) below, matching EPANET's own Parameter
// and Mass Units fields; the name is optional, exactly as EPANET's own is.
$ec_lang['lpn_quality_chemical_name']='Хемикалија и јединице';
$ec_lang['lpn_quality_chemical_name_tip']='Хемикалија коју пратите, на пример Хлор. Оставите празно за сопствену подразумевану ознаку алата EPANET, Chemical. Приказује се у вашим извештајима, али се не користи у прорачунима.';
$ec_lang['lpn_quality_mass_units']='Јединице масе';
$ec_lang['lpn_quality_mass_units_tip']='Јединички део уноса квалитета, EPANET-ова сопствена два избора.';
$ec_lang['lpn_quality_unit_ug']='µg/L';
// R-322: "Quality tolerance: I don't see this in our interface. Is it missing?" "Relative
// diffusivity: I don't see this in our interface. Is it missing?" Both were carried in the file
// and handed to the engine with no box to read or change them from; EPANET's own names and its own
// defaults (0.01 and 1.0), shown only for a chemical, which is all either one means anything to.
$ec_lang['lpn_quality_tolerance']='Толеранција квалитета';
$ec_lang['lpn_quality_tolerance_tip']='Колико се две суседне честице воде смеју разликовати по концентрацији пре него што их EPANET третира као једну. Празно поље користи EPANET-ову сопствену подразумевану вредност 0,01.';
// R-323: "We could put it in Properties, Find, and Tables as '{chemical} concentration', and that
// would be very cool." One template, read by qualityLabel() everywhere a concentration is named.
$ec_lang['lpn_quality_named_concentration']='Концентрација {chemical}';
// R-349, the link half of R-323: linkQualityLabel()'s named-chemical case. A whole template
// ("Average" is never glued to lpn_quality_named_concentration's own string at render time).
$ec_lang['lpn_quality_named_avg_concentration']='Просечна концентрација {chemical}';
$ec_lang['lpn_quality_initial']='Почетни квалитет';
// Edited by TGH 2026-09-07
$ec_lang['lpn_quality_initial_tip']='Колико хемикалије овај чвор садржи када прорачун почне. Резервоар чува своју вредност током целог прорачуна, што је уобичајен начин да се искаже резидуал који напушта постројење за пречишћавање. Оставите празно и чвор почиње без хемикалије.';
$ec_lang['lpn_result_concentration']='Концентрација';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_concentration_tip']='Количина хемикалије која је остала у овој тачки после транспорта и реакције. Јединице су оне унете уз назив хемикалије под Подешавања, Прорачун, Квалитет.';
// **THE BOOSTER DOSE AND THE TANK MIXING MODEL** (ROADMAP Task 579), EPANET's `[SOURCES]` and
// `[MIXING]`. EPANET's own words throughout, and its own four source types and four mixing models,
// because an engineer choosing between them is choosing between real pieces of equipment and real
// tank behaviour. A source strength has no unit family for the same reason an initial quality has
// none: it is written in the units named beside the chemical, and nobody converts it.
$ec_lang['lpn_source_type']='Врста извора';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_type_tip']='Каква доза овај чвор примењује на воду која кроз њега пролази. Концентрација третира воду која овде улази у мрежу као да стиже на вредност Квалитет извора. Појачивач масе додаје масу хемикалије сваког минута, без обзира на проток. Појачивач задате вредности подиже концентрацију која напушта овај чвор до вредности Квалитет извора и не даље. Појачивач сразмеран протоку додаје вредност Квалитет извора ономе што је већ у води.';
// R-350: "Source type should default to none... it's ignored if Source Quality is blank." The
// disabled state's own word, shown only while the box beside it carries no quality.
$ec_lang['lpn_source_type_none']='Ништа';
$ec_lang['lpn_source_type_concen']='Концентрација';
$ec_lang['lpn_source_type_mass']='Појачивач масе';
$ec_lang['lpn_source_type_setpoint']='Појачивач задате вредности';
$ec_lang['lpn_source_type_flowpaced']='Појачивач сразмеран протоку';
$ec_lang['lpn_source_quality']='Квалитет извора';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_quality_tip']='Јачина дозе. За сваку врсту осим појачивача масе ово је концентрација, у јединицама наведеним уз хемикалију под Подешавања, Прорачун, Квалитет; за појачивач масе то је проток масе по минуту. Празно значи без извора хемикалије, функционално једнако 0.';
$ec_lang['lpn_source_pattern']='Образац извора';
$ec_lang['lpn_source_pattern_tip']='Временски образац који сразмерно мења дозу током прорачуна, за довод који није константан. Без обрасца доза је иста у сваком кораку.';
$ec_lang['lpn_mixing_model']='Модел мешања';
$ec_lang['lpn_mixing_model_tip']='Како се вода која је већ у овом тенку меша са водом која долази. Потпуно мешање одмах промеша цео тенк. Мешање са две коморе прво пуни улазну зону, а остатак прослеђује даље. FIFO клипни ток помера воду редоследом којим је стигла. LIFO клипни ток је слаже, па је последња вода која уђе прва која изађе. Избор мења старост воде и резидуал, а не мења ниједан притисак или проток.';
$ec_lang['lpn_mixing_mixed']='Потпуно мешање';
$ec_lang['lpn_mixing_2comp']='Мешање са две коморе';
$ec_lang['lpn_mixing_fifo']='FIFO клипни ток';
$ec_lang['lpn_mixing_lifo']='LIFO клипни ток';
$ec_lang['lpn_mixing_fraction']='Удео мешања';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mixing_fraction_tip']='Удео запремине тенка који заузима улазна зона, између 0 и 1. Користи га само мешање са две коморе. Оставите празно и цео тенк је улазна зона, што EPANET подразумева.';
$ec_lang['lpn_reaction_bulk']='Коефицијент реакције у маси';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_bulk_tip']='Реакција у маси воде (погледајте EPANET помоћ), коришћена за сваку цев и сваки тенк који нема појединачни коефицијент. Негативан број разграђује хемикалију, а позитиван је повећава. Празно поље значи без реакције у маси.';
$ec_lang['lpn_reaction_wall']='Коефицијент реакције на зиду';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_wall_tip']='Реакција на зиду цеви, коришћена за сваку цев која нема сопствену. Негативан број разграђује хемикалију. Реакција је првог реда осим ако увезена EPANET датотека не наведе други ред, па је коефицијент дужина по дану, уписана у пројектној јединици дужине. Празно поље значи без реакције на зиду.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_pipe_tip']='Ова цев сама за себе. Оставите празно и цев користи коефицијент постављен за целу мрежу под Подешавања, Квалитет воде.';
// The tank's own coefficient. EPANET's Tank properties call it exactly this, and the popup it
// stands in is a tank's, so the word "tank" would only be said twice.
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_tank_tip']='Реакција у води коју садржи овај тенк, као брзина у 1/дан. Негативан број разграђује хемикалију, а позитиван је повећава. Вода стоји у тенку много дуже него у било којој цеви, па се управо ту резидуал најчешће губи. Оставите празно и тенк користи коефицијент реакције у маси постављен за целу мрежу под Подешавања, Квалитет воде.';
// Three column headings, in tables whose tab already says what the parts are. Column width is king,
// so each drops the word "coefficient" that the popup label carries in full.
$ec_lang['lpn_reaction_bulk_short']='Реакција у маси';
$ec_lang['lpn_reaction_wall_short']='Реакција на зиду';
$ec_lang['lpn_reaction_tank_short']='Реакција';
// The two unit words the coefficient labels are built from. Translatable, because the abbreviation
// for a day is not the same word everywhere.
$ec_lang['lpn_reaction_per_day']='1/дан';
$ec_lang['lpn_reaction_day']='дан';
// **THE FIVE A FILE COULD STATE AND NOTHING COULD SHOW** (Task 593). Net2 and Net3 both state all
// five; they parsed, round-tripped and reached the engine all along, and only the reader was
// missing. **Each tip says what the number DOES to the coefficients rather than restating the
// label**, because every one of these changes what a coefficient MEANS rather than scaling it --
// which is the whole reason the roadmap called a bare row worse than no row.
$ec_lang['lpn_reaction_order_bulk']='Ред реакције у маси';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_order_bulk_tip']='Изложилац на који се подиже концентрација за реакцију у маси воде. Дозвољен је сваки реалан број. 1 је подразумевана вредност и користи се за већину моделовања распадања хлора. 0 чини брзину независном од тога колико хемикалије има.';
$ec_lang['lpn_reaction_order_tank']='Ред реакције у тенку';
// **TANK REACTION ORDER EXISTS, AND THE TIP NOW SAYS WHERE** (Tom, 2026-09-07:
// "I am not finding that there is such a thing as tank reaction order. Please investigate."). It is
// EPANET's own `ORDER TANK` line in `[REACTIONS]`, and `EN_TANKORDER` in the toolkit; what it is
// missing is a box in EPANET's own interface, which is why looking for it there finds nothing. The
// tip carried a byte-identical copy of the BULK order tip until 2026-09-08, so it also never said
// what makes a tank order a separate number from a bulk one.
//
// The EPANET mention earns its place under the 2026-09-06 rule: a reader standing on this row who
// went looking for it in EPANET and did not find it is experiencing exactly that right now.
$ec_lang['lpn_reaction_order_tank_tip']='Изложилац на који се подиже концентрација за реакцију у води коју држи тенк, одвојено од реда реакције у маси, тако да тенк може да реагује по другом реду него цеви. Дозвољен је сваки реалан број, а 1 је подразумевана вредност. EPANET то у датотеци наводи као ORDER TANK и не нуди поље за то у сопственом интерфејсу.';
$ec_lang['lpn_reaction_order_wall']='Ред реакције на зиду';
// Edited by TGH 2026-09-07
// R-324: "Our Wall reaction order tip is wrong. We need to say '1 means that the wall reaction is
// dependent on the concentration in the bulk flow. 0 means it is not.'" His exact words.
$ec_lang['lpn_reaction_order_wall_tip']='1 значи да до реакције на зиду долази према датом коефицијенту (коефицијентима). 0 значи да не долази. Ово је прекидач укључено/искључено. Подразумевана вредност је 1.';
$ec_lang['lpn_reaction_order_zero']='0, нулти ред';
$ec_lang['lpn_reaction_order_first']='1, први ред';
// **EPANET'S OWN HELP SAYS "Limiting Concentration"** (Tom, 2026-09-08, having checked it:
// *"Purge 'potential' from this subject."*). Three translators independently rendered the old
// English as a concentration, against the words in front of them, which is what sent him to the
// help. `Limiting Potential` is still the KEYWORD in an EPANET file's [REACTIONS] section and is
// still written and read verbatim there; this is the label a person reads.
$ec_lang['lpn_reaction_limiting']='Гранични потенцијал';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_limiting_tip']='Концентрација ка којој се хемикалија креће уместо да се распада до нуле или расте без краја. Реакција успорава како се вода приближава овој вредности и тамо се зауставља. Користите доследне јединице. Без ограничења ако је празно.';
$ec_lang['lpn_reaction_rough_corr']='Корелација храпавости';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_rough_corr_tip']='Повезује реакцију на зиду са храпавошћу сваке појединачне цеви, тако да храпавија цев реагује брже. Када је ово подешено, коефицијент зида се израчунава за сваку цев на основу храпавости те цеви, а јединствени коефицијент зида изнад се више не користи. Не користи се ако је празно.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_note']='Ова страница не нуди сопствени коефицијент реакције. Не постоји стандардни тест за њега, а објављене теренске вредности за исту врсту воде разликују се и до десет пута, па би број понуђен овде био схваћен као препорука. Унесите вредност коју сте измерили или можете навести као извор, или оставите поља празна за хемикалију која не реагује.';
// **PUMP ENERGY AND COST** (ROADMAP Task 566, dev/pump-energy.md). EPANET's own words: efficiency,
// price, demand charge, energy pattern. The one section of this page whose answer is money, so the
// wording has to be careful in two places: there is no default price and the note says why, and the
// currency is a LABEL the user types, never a unit this page converts.
$ec_lang['lpn_settings_energy']='Енергија';
// The Reports fly-out (Tom, 2026-09-04). The parent says "report" once, so no row under it has to;
// the BOX titles still name the objects themselves, which is why lpn_energy_title and
// lpn_time_run_report keep the word and lpn_energy_menu and lpn_reports_epanet do not.
$ec_lang['lpn_reports_menu']='Извештаји';
// Edited by TGH 2026-09-07
// Row label only (the box title is lpn_time_run_report). Tom, 2026-10-07: no row carries '(EPANET)';
// the tips say where a report comes from. Run is EPANET's verbatim report.
$ec_lang['lpn_reports_epanet']='Прорачун';
$ec_lang['lpn_energy_title']='Пумпе: извештај о енергији';
$ec_lang['lpn_energy_menu']='Енергија пумпи';
$ec_lang['lpn_energy_efficiency']='Ефикасност пумпе (проценат)';
$ec_lang['lpn_energy_efficiency_tip']='Укупна ефикасност од струје до воде коришћена за сваку пумпу која нема сопствену криву ефикасности. EPANET користи 75 процената када ништа није наведено.';
$ec_lang['lpn_energy_price']='Цена електричне енергије';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_tip']='Колико кошта један киловат-сат. Примењује се на сваку пумпу која нема сопствену цену. Оставите празно и сваки трошак у извештају је нула.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_pump_price_tip']='Колико киловат-сат кошта на овој пумпи. Оставите празно и пумпа плаћа цену постављену за целу мрежу под Подешавања, Енергија.';
$ec_lang['lpn_energy_price_pattern']='Образац цене';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_pattern_tip']='Образац који множи цену у сваком кораку обрасца, чиме се наводи нижа тарифа ван врхунца потрошње. Оставите празно за једну цену током целог прорачуна.';
$ec_lang['lpn_energy_demand_charge']='Накнада за врхунску потрошњу';
$ec_lang['lpn_energy_demand_charge_tip']='По kW, за врхунско оптерећење које траже пумпе';
$ec_lang['lpn_energy_currency']='Валута';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_currency_tip']='Текст исписан уз сваку вредност трошка. Ово је само ознака; користите једну валуту у целом пројекту.';
$ec_lang['lpn_energy_kwh']='kWh';
$ec_lang['lpn_energy_kw']='kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_note']='Ова страница не нуди сопствену цену. Цена електричне енергије зависи од комуналног предузећа, државе, часа и године, па би број понуђен овде био схваћен као препорука. Унесите цену из сопствене тарифе.';
$ec_lang['lpn_energy_needs_run']='Енергија пумпи је снага интегрисана током прорачуна, па је потребна симулација током продуженог периода: EPANET решавач и укупно време рада. Поставите Укупно време рада у Подешавања, Прорачун, Време, притисните дугме Израчунај, а затим отворите Вода, Извештаји, Енергија пумпи.';
$ec_lang['lpn_energy_no_pumps']='Ова мрежа нема пумпи, па нема ништа што троши снагу.';

// ---- The scenario comparison (the planning engineer's wish-list row 2) ------------------------
// One row per scenario, solved from a copy. The two column headings this borrows rather than
// re-keying are lpn_scenario_label and lpn_scenario_overrides, which already name the same two
// things in the scenario menu.
$ec_lang['lpn_scncmp_title']='Поређење сценарија';
$ec_lang['lpn_scncmp_menu_tip']='Табела сценарија са бројем сопствених вредности, најнижим притиском и највећом брзином сваког од њих, и табела резултата по елементу која се може копирати у табеларни прорачун';
$ec_lang['lpn_scncmp_running']='Решавање сваког сценарија…';
$ec_lang['lpn_scncmp_empty']='Још ништа није нацртано, па нема шта да се реши.';
$ec_lang['lpn_scncmp_col_maxvelocity']='Највећа брзина';
$ec_lang['lpn_scncmp_same']='Исто у сваком сценарију';
$ec_lang['lpn_scncmp_period_note']='Где сценарио има укупно време рада, његов најнижи притисак и највећа брзина су екстреми целе мреже, у приказаном тренутку.';
$ec_lang['lpn_scncmp_current']='(тренутно отворен)';
$ec_lang['lpn_scncmp_note']='Сваки сценарио се решава из копије цртежа. Ништа овде не мења пројекат, а сценарио у коме радите остаје какав је био.';
$ec_lang['lpn_energy_over']='За симулацију током продуженог периода од {time}';
$ec_lang['lpn_energy_col_pump']='Пумпа';
$ec_lang['lpn_energy_col_running']='% прорачуна';
$ec_lang['lpn_energy_col_effic']='Ефик.';
$ec_lang['lpn_energy_col_avg_kw']='Просеч. kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_col_avg_kw_tip']='Просечна снага коришћена док је ова пумпа радила. Не усредњава се током периода мировања, па пумпа која је мировала већи део симулације ипак пријављује снагу коју је трошила док је радила.';
$ec_lang['lpn_energy_col_peak_kw']='Врхунска kW';
$ec_lang['lpn_energy_col_cost']='Трошак';
$ec_lang['lpn_energy_total_kwh']='Утрошена енергија';
$ec_lang['lpn_energy_total_energy_cost']='Трошак енергије';
$ec_lang['lpn_energy_peak_kw']='Врхунска потрошња снаге';
$ec_lang['lpn_energy_total_demand_charge']='Трошак врхунске потрошње';
$ec_lang['lpn_energy_total_cost']='Укупан трошак';

// ---- The Status report (ROADMAP Task 716) and the Full report (ROADMAP Task 715) --------------
// EPANET's own Report menu, Status and Full: Status lists what changed over an extended period
// simulation, in time order; Full lists every node and every link at every reporting time step.
// Both read the run's own frames (js/lpn-time.js), so neither is a second computation.
// **THE ROW AND THE BOX TITLE BOTH SAY "Status changes"** (Tom, 2026-10-07), so menu and box agree.
$ec_lang['lpn_reports_status']='Промене стања';
$ec_lang['lpn_reports_status_tip']='Шта се променило током последње симулације продуженог периода, временским редоследом: пумпе и вентили који се отварају или затварају, тенкови који се пуне, празне, напуне или пресуше, и кораци који нису у потпуности конвергирали.';
$ec_lang['lpn_status_title']='Промене стања';
$ec_lang['lpn_status_needs_run']='Извештај о стању наводи шта се променило током симулације продуженог периода. Поставите Укупно време рада у Подешавања, Прорачун, Време, притисните Израчунај, а затим отворите Вода, Извештаји, Промене стања.';
$ec_lang['lpn_status_empty']='Ништа није променило стање током овог прорачуна.';
$ec_lang['lpn_status_col_event']='Догађај';
$ec_lang['lpn_status_opened']='{type} {id}: сада отворено';
$ec_lang['lpn_status_closed']='{type} {id}: сада затворено';
$ec_lang['lpn_status_filling']='{type} {id} се сада пуни';
$ec_lang['lpn_status_emptying']='{type} {id} се сада празни';
$ec_lang['lpn_status_full']='{type} {id} је сада пун';
$ec_lang['lpn_status_dry']='{type} {id} је сада празан';
$ec_lang['lpn_status_no_converge']='Хидраулично решење у овом кораку није у потпуности конвергирало; приказани бројеви су из његове последње итерације.';
$ec_lang['lpn_status_note']='Читано из истог прорачуна продуженог периода као панел Табеле и Пуни извештај. Наведена је само промена, не сваки корак.';

// Same rule as Status above: the row says "Full", the box says "Full report".
$ec_lang['lpn_reports_full']='Пун';
$ec_lang['lpn_reports_full_tip']='Табела свих чворова и веза у сваком извештајном временском кораку последњег прорачуна';
$ec_lang['lpn_full_title']='Извештај: пун';
$ec_lang['lpn_full_needs_run']='Пун извештај наводи сваки чвор и сваку везу у сваком извештајном временском кораку. Притисните Израчунај, а затим отворите Вода, Извештаји, Пун.';
$ec_lang['lpn_full_note']='Један ред по чвору или вези по извештајном временском кораку, у јединицама приказаним у панелу Табеле. Ћелија је празна где чвор или веза нема такву величину. Преузимање, копирање или штампање носи сваки временски корак; табела испод приказује један по један.';
$ec_lang['lpn_full_step_label']='Временски корак';
$ec_lang['lpn_full_download_csv']='Преузми CSV';
$ec_lang['lpn_full_print']='Одштампај извештај';
$ec_lang['lpn_full_col_time']='Време (hr)';
$ec_lang['lpn_full_col_type']='Тип';
$ec_lang['lpn_heading_unit']='{label} ({unit})';
$ec_lang['lpn_result_concentration_short']='Концентрација';
$ec_lang['lpn_quality_named_concentration_short']='Концентрација {chemical}';
$ec_lang['lpn_full_row_count']='Редови ({n}).';

// ---- The Calibration report (ROADMAP Task 601) -------------------------------------------------
// EPANET's Report > Calibration and its three tabbed pages, with EPANET's own column names (EPANET
// 2.2 manual, section 9.6). Mean error is EPANET's term for the mean ABSOLUTE difference. "Num obs"
// is EPANET's own column heading, kept short because results columns are narrow.
// lpn_calib_missing: keep in step with feat/profile-file's lpn_profile_file_missing (Task 604), the same sentence.
$ec_lang['lpn_reports_calib']='Калибрација';
$ec_lang['lpn_reports_calib_tip']='Упоредите измерене теренске податке из датотеке калибрације са последњим прорачуном: статистика, корелациони дијаграм и поређење средњих вредности.';
$ec_lang['lpn_calib_title']='Калибрација: извештај';
$ec_lang['lpn_calib_param']='Параметар';
$ec_lang['lpn_calib_param_tip']='Величина коју датотека калибрације мери. За сваки параметар се држи једна датотека.';
$ec_lang['lpn_calib_load']='Учитај датотеку калибрације…';
$ec_lang['lpn_calib_load_tip']='Текстуална датотека са ID-ом локације, временом и измереном вредношћу у сваком реду. Време се мери од почетка симулације, у децималним сатима или сати:минути. Тачка-зарез започиње коментар. Ред са само временом и вредношћу припада локацији изнад њега.';
$ec_lang['lpn_calib_none']='За овај параметар није учитана датотека калибрације.';
$ec_lang['lpn_calib_session']='Датотека калибрације се држи само за ову сесију. Не чува се уз пројекат нити на овом уређају.';
$ec_lang['lpn_calib_file']='{file}: мерења ({n}) на локацијама ({m}).';
$ec_lang['lpn_calib_units']='Вредности из датотеке се читају у јединицама овог пројекта: {unit}.';
$ec_lang['lpn_calib_missing']='Наведено у датотеци, али није у овој мрежи: {ids}.';
$ec_lang['lpn_calib_missing_count']='Мерења прескочена јер њихова локација није у овој мрежи: {n}.';
$ec_lang['lpn_calib_bad_lines']='Редови који нису могли да се прочитају, прескочени: {lines}';
$ec_lang['lpn_calib_outside']='Мерења ван времена која је овај прорачун пријавио, прескочена: {n}.';
$ec_lang['lpn_calib_no_value']='Мерења без израчунате вредности у њихово време, прескочена: {n}.';
$ec_lang['lpn_calib_single']='Ово је прорачун једног периода, па се свако мерење пореди са његовим јединим резултатом, без обзира на време из датотеке.';
$ec_lang['lpn_calib_needs_run']='Још нема резултата за поређење. Извештај се попуњава када се мрежа израчуна.';
$ec_lang['lpn_calib_no_pairs']='Ниједно мерење није могло да се упореди, па нема шта да се прикаже на графикону.';
$ec_lang['lpn_calib_tab_stats']='Статистика';
$ec_lang['lpn_calib_tab_corr']='Корелациони дијаграм';
$ec_lang['lpn_calib_tab_means']='Поређење средњих вредности';
$ec_lang['lpn_calib_col_location']='Локација';
$ec_lang['lpn_calib_col_n']='Бр. мер.';
$ec_lang['lpn_calib_col_obs_mean']='Измерена средња';
$ec_lang['lpn_calib_col_sim_mean']='Израчуната средња';
$ec_lang['lpn_calib_col_mean_err']='Средња грешка';
$ec_lang['lpn_calib_col_mean_err_tip']='Средња вредност апсолутних разлика између сваке измерене вредности и израчунате вредности у исто време.';
$ec_lang['lpn_calib_col_rms_err']='RMS грешка';
$ec_lang['lpn_calib_col_rms_err_tip']='Средња квадратна грешка: квадратни корен из средње вредности квадрата разлика између измерених и израчунатих вредности.';
$ec_lang['lpn_calib_network']='Мрежа';
$ec_lang['lpn_calib_corr_means']='Корелација средњих вредности: {r}';
$ec_lang['lpn_calib_corr_none']='Корелација средњих вредности: потребне су најмање две локације чије се средње вредности разликују.';
$ec_lang['lpn_calib_axis_obs']='Измерено: {q}';
$ec_lang['lpn_calib_axis_sim']='Израчунато: {q}';
$ec_lang['lpn_calib_observed']='Измерено';
$ec_lang['lpn_calib_computed']='Израчунато';
$ec_lang['lpn_calib_point']='{id}, {time}: измерено {o}, израчунато {s}';
$ec_lang['lpn_calib_corr_note']='Свака тачка је једно мерење. Што су тачке ближе дијагоналној линији, то се израчунате вредности више поклапају са измереним.';
$ec_lang['lpn_calib_ts_point']='Измерено на {id}, {time}: {v}';
$ec_lang['lpn_calib_ts_note']='Прстенови су измерене вредности из датотеке калибрације.';
$ec_lang['lpn_energy_no_price']='Није наведена цена електричне енергије, па је сваки трошак овде нула. Поставите је под Подешавања, Енергија.';
// The sibling of the line above, and the difference between them is the whole of Task 581: a file
// that states a price of zero is not a file that states no price, and the report must not say the
// second when the document says the first. All three EPA reference networks state zero.
$ec_lang['lpn_energy_price_zero']='Ова мрежа наводи цену нула, па је сваки трошак овде нула. Измените је под Подешавања, Енергија.';
$ec_lang['lpn_energy_curve_note']='Ове пумпе упућују на криву ефикасности без тачака: {ids}. Радиле су на ефикасности постављеној за целу мрежу.';
// The Labels lists' two narrowest column headings, which are a column three characters wide each.
// The decimals column is headed by an EXAMPLE of what it does -- and the example is translatable
// because the DECIMAL SEPARATOR is a locale fact (Tom, 2026-08-18: "We could translate to '0,000'
// where needed"), not punctuation to copy. Write your own locale's separator; keep three decimals.
// "Drop" heads the priority column (Task 445): the number says the order values and labels are
// given up in, and the term of art, Priority, lives in the heading's own tip. It replaced an icon,
// so it must stay about as short as one -- a heading that needs a wider box is the wrong word.
$ec_lang['lpn_labels_col_decimals_example']='0,000';
$ec_lang['lpn_labels_col_drop']='Изостави';

// ---- Task 441 follow-up: the two symbology groups each carry a colour scheme -----------------
// A third sub-heading over the two controls that are about a node label and a link label alike.
// "Node and link" rather than "Both": it names the two things, which survives translation into a
// language with no single word for the pair.
$ec_lang['lpn_settings_sym_all']='Чвор и веза';
// THE RANGE ALLOCATION MODES, which decide where one colour stops and the next begins. Named for
// what they DO to the numbers, in the vocabulary QGIS, ArcGIS and every GIS textbook already use --
// a translator should reach for their own discipline's standard term rather than a literal
// rendering. Two carry the method's own proper name in brackets (Jenks is a person); keep it.
// "Pressure" is not an algorithm at all: it is a set of thresholds out of a design standard, and it
// is offered only while pressure is the quantity being coloured.
$ec_lang['lpn_color_mode_equal']='Једнаки интервали';
$ec_lang['lpn_color_mode_quantile']='Квантил (једнак број)';
$ec_lang['lpn_color_mode_jenks']='Природни прекиди (Jenks)';
$ec_lang['lpn_color_mode_stddev']='Стандардна девијација';
$ec_lang['lpn_color_mode_pretty']='Заокружено (лепи бројеви)';
$ec_lang['lpn_color_mode_log']='Логаритамски';
$ec_lang['lpn_color_mode_manual']='Ручно';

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
$ec_lang['lpn_library_menu']='Библиотеке';
// The three section names. Each is the word EPANET's own input file uses for the section, because
// that is the word every water-network user and every tutorial already has -- see the note in
// dev/scripts/glossary.json about deferring to a discipline's standard term.
$ec_lang['lpn_library_patterns']='Обрасци';
// **THE SYNONYMS ARE TOM'S OWN, GIVEN 2026-08-24**, which is the written permission this array
// requires. "Pattern" is the discipline's standard term and stays the label; the payload exists so
// a translator who cannot recover the concept from that one word has the shape of it.
//
// "Run" was on his list and he struck it the same day, on the collision: this page's Run is the
// button that plays an extended-period simulation back, so a translator reaching for their word for
// a program run would have named the wrong thing. Tom: *"Yes. It's not the best term."*
$ec_lang['lpn_library_patterns_tip']='Образац је списак умножака који се понавља. Сваки важи за један временски корак обрасца, па 24 броја са кораком од једног часа дају дан који се понавља. Потрошња од 10 са умношком од 1,5 је 15 у том тренутку.';
$ec_lang['lpn_library_curves']='Криве';
$ec_lang['lpn_library_curves_tip']='Напор или ефикасност пумпе у односу на проток, губитак вентила у односу на проток, или запремина тенка у односу на дубину';
// **CURVES IS AN EDITOR** (Task 586). It was a read-only report about pumps until the curves became
// document objects of their own, and the note said so; it now says what the box does and where a
// curve is pointed at an element from.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curves_note']='Криве су везане за пумпе и вентиле. За криву напора пумпе прорачун користи криву уклопљену кроз тачке, као што је приказано; за све остале врсте тачке се повезују правим линијама, као што је приказано.';
$ec_lang['lpn_library_curve_add']='Додај криву';
// **THE HEADER READS LIKE EPANET'S OWN CURVE EDITOR** (Tom, 2026-09-05: *"Just to be parallel with
// EPANET, put pump ID (with new ID label above it) and Description on row/line 1 and Type selector
// and Equation (for pump head) on row/line 2."*). EPANET calls the control "Curve Type", so that is
// what it is called here; `lpn_library_curve_type_tip` above stays as its tip, where the longer sentence
// belongs.
$ec_lang['lpn_library_curve_type']='Врста криве';
// **THE FIT, WRITTEN OUT, AND IT IS DERIVED AND STORED NOWHERE.** EPANET's curve editor prints the
// fitted equation under the type; this one prints the same thing for a pump head curve and nothing
// at all for a kind that has no equation, because a placeholder there would be a promise of an
// answer that does not exist.
$ec_lang['lpn_library_curve_equation']='Једначина';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curve_equation_tip']='Крива уклопљена кроз тачке, и линија нацртана на графикону испод. Израчунава се из тачака сваки пут када се прикаже и никада се не чува, а њени бројеви су у јединицама које показује табела изнад. Уграђени решавач ради на овој једначини; EPANET решавач чита саме тачке.';
// **NOW A GRID, SO THIS SENTENCE IS ABOUT PASTING INTO ONE** (Tom, 2026-09-05: *"The line given is
// worse than EPANET, and it really can't take a spreadsheet paste."*). Shown once under the section
// heading rather than once per curve, so it is a note and no longer a tip.
$ec_lang['lpn_library_curve_values_tip']='Изаберите једну или две колоне у табеларном прорачуну, копирајте их и налепите у прву ћелију у коју желите да стигну. Редови се додају по потреби. Можете и налепити редове копиране директно из EPANET датотеке, укључујући назив криве.';
// EPANET states a curve's description in the comment above its rows, and this page has read it and
// written it back since Task 586 without showing it to anybody.
$ec_lang['lpn_library_curve_remove_point']='Уклони ову тачку';
// The OUT direction of ROADMAP Task 186: two columns, tab separated, ready to paste into a
// spreadsheet. The prompt is what a browser that refuses the clipboard gets instead.
$ec_lang['lpn_library_curve_copy']='Копирај тачке';
$ec_lang['lpn_library_curve_copy_tip']='Копира сваку тачку као две колоне, спремне за лепљење у табеларни прорачун.';
$ec_lang['lpn_library_curve_copy_manual']='Копирај ове тачке';
$ec_lang['lpn_library_curve_used_by']='Елементи који користе ову криву';
$ec_lang['lpn_library_curve_unused']='Ништа не користи ову криву.';
// **A CURVE IN USE IS NOT DELETED.** A junction with no pattern still has a steady demand, so
// clearing a pattern reference is harmless; a pump with no curve is a lossless connection, so the
// same gesture would quietly turn a pumped system into an open one. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_curve_in_use']='Ову криву користе елементи ({count}): {ids}. Прво им доделите другу криву, а затим обришите ову.';
// The two column headings for a curve this page does not compute with -- a tank volume curve, or one
// a file stated that nothing here reads. Naming a quantity would be inventing one.
$ec_lang['lpn_library_curve_x']='X';
$ec_lang['lpn_library_curve_y']='Y';
// ---- THE PIPE TYPE LIBRARY (Task 465) --------------------------------------------------------
// A definition several pipes refer to for their physical properties. Bound by ID and never by name:
// a library that matches its items by LABEL re-points every reference the moment two labels collide
// (dev/pipe-library-design.md §4), so the picker shows the name and the document stores the id.
$ec_lang['lpn_library_pipetypes']='Типови цеви';
$ec_lang['lpn_library_pipetypes_tip']='Тип цеви је дефиниција на коју више цеви може да се позове за свој пречник, храпавост и коефицијенте реакције. Измена дефиниције мења сваку цев која је користи.';
// **WHAT A DEFINITION CONTAINS IS THE USER\'S CHOICE**, and the note has to say so: a type that
// states a roughness and no diameter is the way a real approved-materials table handles two ages of
// the same material, and it is the half of Tom\'s shape that makes the feature work.
$ec_lang['lpn_library_pipetypes_note']='Сваки пројекат има сопствену библиотеку типова цеви. Својства у дефиницији типа цеви можете оставити празна. На пример, тип цеви који наводи храпавост а не наводи пречник је у реду. Типове цеви везујете за цеви у уређивачу њихових својстава. Измена дефиниције овде мења сваку цев која се на њу позива.';
$ec_lang['lpn_library_pipetype_add']='Додај тип цеви';
$ec_lang['lpn_library_pipetype_blank_tip']='Празна својства у дефиницији типа цеви остају да се уносе појединачно за сваку цев.';
$ec_lang['lpn_library_pipetype_used_by']='Цеви које користе овај тип';
$ec_lang['lpn_library_pipetype_unused']='Ништа не користи овај тип цеви.';
// A TYPE IN USE IS NOT DELETED, for the reason the curve above is not: deleting it would change the
// diameter and the roughness of every pipe that stated it, in silence. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_pipetype_in_use']='Овај тип цеви користе цеви ({count}): {ids}. Одвојите га од њих пре него што га обришете.';
// The pipe popup\'s own selector and the two controls beside it.
$ec_lang['lpn_field_pipetype']='Тип цеви';
$ec_lang['lpn_field_pipetype_tip']='Тип цеви из библиотеке пројекта који ова цев користи. Својства укључена у тип цеви овде су онемогућена за уређивање. Одвојите тип цеви да бисте их овде омогућили за уређивање.';
$ec_lang['lpn_pipetype_none']='Није изабран ниједан тип цеви';
$ec_lang['lpn_pipetype_detach']='Одвоји од типа цеви';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pipetype_detach_tip']='Копира вредности које ова цев чита из свог типа у саму цев и престаје да користи тај тип. Вредности цеви се сада не мењају, а од сада можете да уређујете ове вредности овде.';
// ---- THE FITTINGS LIBRARY (ROADMAP Task 590, dev/pipe-library-design.md §3) ----
// A pipe's minor loss is a SUM of named fittings and quantities -- Crane Technical Paper 410's
// additive-K method, which is what Bentley's Minor Loss Collection and KYPipe's SigmaM both offer.
// Bound by id like the pipe types above it, and for the same Bentley finding.
$ec_lang['lpn_library_fittings']='Фитинзи';
$ec_lang['lpn_library_fittings_tip']='Фитинзи са коефицијентима локалних губитака груписани у спискове';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_fittings_note']='Сваки пројекат има сопствену библиотеку фитинга. Списак фитинга садржи фитинге са количином за сваки, и сабира се у јединствени коефицијент локалног (минорног) губитка. И цеви и типови цеви могу да се позову на списак.';
// **WHERE THE OFFERED NUMBERS CAME FROM, STATED TO THE READER RATHER THAN ONLY IN THE SOURCE.** An
// unsourced coefficient is worse than none, because it looks authoritative; and a coefficient is a
// starting point, since the real one depends on the size and the make of the fitting. This names
// EPANET because the reader is looking at its numbers right now, which is the test that mention has
// to pass (dev/language-strings.md).
$ec_lang['lpn_library_fittings_source']='Фитинзи понуђени овде су оних тринаест из Табеле 3.3 корисничког упутства EPANET 2.2. Избором једног копира се његов коефицијент у ред, где можете да га промените. Коефицијент зависи од величине и произвођача фитинга, па табелу третирајте као полазну тачку, а не као готов одговор.';
$ec_lang['lpn_library_fittings_add']='Додај списак фитинга';
$ec_lang['lpn_library_fittings_used_by']='Цеви које користе овај списак фитинга';
$ec_lang['lpn_library_fittings_unused']='Ништа не користи овај списак фитинга.';
// A LIST IN USE IS NOT DELETED, for the reason a pipe type in use is not: it would change the minor
// loss of every pipe that referred to it, in silence. {count} and {ids} are placeholders (Task 193).
$ec_lang['lpn_library_fittings_in_use']='Овај списак фитинга користе цеви ({count}): {ids}. Одвојите га од њих пре него што га обришете.';
// Importing libraries out of another project file (ROADMAP Task 611). ONE WIZARD, ONE DOOR: the
// Import libraries row under File, and nothing in the Libraries box (Tom, 2026-09-18: 'Remove
// buttons except at the File menu.'). The label and its tip name no particular library, because
// the FILE decides what is on offer rather than whatever section anybody was looking at.
$ec_lang['lpn_library_import']='Библиотеке…';
$ec_lang['lpn_library_import_tip']='Изаберите другу пројектну датотеку и копирајте целе библиотеке из ње у овај пројекат. Све чије је име овде већ заузето се прескаче и наводи, па се ништа што већ имате не мења.';
// The chooser, which is step 2 of the wizard: what the chosen file turned out to hold. The count
// beside each name is the only thing on that screen that says what the file actually has in it.
$ec_lang['lpn_library_import_choose']='Изаберите шта да копирате из {file}';
$ec_lang['lpn_library_import_count']='{name} ({count})';
$ec_lang['lpn_library_import_note']='Свака библиотека коју означите копира се у целини. Обришите касније оно што не желите, на исти начин на који бришете сваки други унос.';
$ec_lang['lpn_library_import_go']='Увези';
$ec_lang['lpn_library_import_no_libraries']='Та пројектна датотека нема библиотека за копирање.';
$ec_lang['lpn_library_import_heading']='Увезено из {file}';
$ec_lang['lpn_library_import_added']='Копирано: {names}';
$ec_lang['lpn_library_import_conflict']='Прескочено, јер овај пројекат већ има нешто истог имена: {names}. Ништа овде није промењено. Преименујте једно од њих и увезите поново ако желите оба.';
// Said under ONE library's heading in the receipt, where 'these' is that library. The whole-file
// case is lpn_library_import_no_libraries above, which has no heading over it to lean on.
$ec_lang['lpn_library_import_none']='Та пројектна датотека нема ништа од овога за копирање.';
$ec_lang['lpn_library_import_curve_shape']='Ове криве су пренете тачно онако како их је датотека записала, а прорачун не може да користи ону чија прва колона не расте од сваке тачке до следеће: {names}';
$ec_lang['lpn_library_import_needs_fittings']='Ови типови цеви упућују на списак фитинга који овај пројекат нема: {names}. Увезите библиотеку фитинга из исте датотеке да бисте разрешили ове референце.';
// Said in the CHOOSER, above the Import button, and never in the receipt: it is a fact to weigh
// before importing, not a note about what has already been done. A DISCLOSURE and not an offer to
// convert, because changing a unit on this page reinterprets a typed number rather than converting
// it, and a number that came from a file is the user's. {name} is the quantity, {mine} and {theirs}
// the two unit labels, each read off this project's own unit selector.
// WORDED BY TOM, 2026-09-18, after using it: 'This is too wordy and confusing. Have mercy on the
// humans.' It opens with the word Warning and says Not recommended because he wants the
// discouragement explicit; the per-quantity lines below carry the whole of the detail. Do not
// restore the longer explanation, and do not add a convert button it would read as offering.
$ec_lang['lpn_library_import_units']='Упозорење: Јединице се не поклапају. Биће увезено онако како јесте. Није препоручљиво.';
$ec_lang['lpn_library_import_units_line']='{name}: овај пројекат приказује {mine}, датотека приказује {theirs}.';
$ec_lang['lpn_fitting_qty']='Количина';
$ec_lang['lpn_fitting_name']='Фитинг';
$ec_lang['lpn_fitting_k']='Коефицијент';
$ec_lang['lpn_fitting_add']='Додај фитинг';
$ec_lang['lpn_fitting_remove']='Уклони';
$ec_lang['lpn_fitting_total']='Укупни коефицијент локалног (минорног) губитка, k';
// The pipe popup\'s own selector.
$ec_lang['lpn_field_fittings']='Списак фитинга';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_fittings_tip']='Списак фитинга из библиотеке пројекта. Његове количине и коефицијенти сабирају се у коефицијент локалног губитка ове цеви, а поље за коефицијент затим је само за читање. Не изаберите ниједан списак да бисте сами унели коефицијент.';
$ec_lang['lpn_fittings_none']='Није изабран ниједан списак фитинга';
// EPANET 2.2 user manual, Table 3.3, Minor Loss Coefficients for Selected Fittings. THE MANUAL\'S
// OWN THIRTEEN NAMES, in its own order. CLAUDE.md: default to the EPANET terminology, since a
// hydraulic engineer has to recognise every one of these.
$ec_lang['lpn_fitting_globe']='Вентил са тањирастим затварачем, потпуно отворен';
$ec_lang['lpn_fitting_angle']='Угаони вентил, потпуно отворен';
$ec_lang['lpn_fitting_swingcheck']='Клапни неповратни вентил, потпуно отворен';
$ec_lang['lpn_fitting_gate']='Затварач, потпуно отворен';
$ec_lang['lpn_fitting_elbow_short']='Лук малог радијуса';
$ec_lang['lpn_fitting_elbow_medium']='Лук средњег радијуса';
$ec_lang['lpn_fitting_elbow_long']='Лук великог радијуса';
$ec_lang['lpn_fitting_elbow_45']='Лук од 45 степени';
$ec_lang['lpn_fitting_return_bend']='Затворено повратно колено';
$ec_lang['lpn_fitting_tee_run']='Стандардна рачва, проток кроз главни правац';
$ec_lang['lpn_fitting_tee_branch']='Стандардна рачва, проток кроз огранак';
$ec_lang['lpn_fitting_entrance']='Оштар (правоугаони) улаз';
// Tom, 2026-09-30, ruling sprint 2026-09-30-golf item 1: _syn = "All junctions" / "Selected junctions".
$ec_lang['lpn_fitting_exit']='Излаз';
// THE ONE ROW THAT IS NOT THE MANUAL\'S: a fitting the table does not carry, whose coefficient the
// user states. Without it the picker would quietly refuse every fitting nobody could source.
$ec_lang['lpn_fitting_other']='Други фитинг';
// ---- THE EXPORT ALERT (ROADMAP Task 465 slice 5) ----
// The same discipline js/lpn-inp.js applies on IMPORT, pointed the other way: report the
// difference, never drop it silently. **TWO THINGS FLATTEN AND THEY DO NOT SHARE A MESSAGE** -- a
// pipe type loses its INDIRECTION while every number still goes out byte for byte, and a fittings
// list loses its ITEMISATION while the total goes out exactly as it stood. It names EPANET because
// the reader has just asked for an EPANET file, which is the test a mention has to pass.
$ec_lang['lpn_inp_export_flat_lead']='Извезена EPANET датотека бројчано је истоветна овом пројекту. Али у њој нема места за следеће ствари:';
$ec_lang['lpn_inp_export_flat_types']='Цеви овде ({n}) позивају се на типове цеви ({t}). У датотеци свака од тих цеви носи сопствену копију бројева, тако да су одговори исти. Оно што датотека не може да сачува је сам тип цеви, па везу између једне дефиниције и сваке цеви која је користи бележи само ваша сопствена пројектна датотека.';
$ec_lang['lpn_inp_export_flat_coords']='EPANET датотека чува једну позицију за сваки чвор. Овај сценарио поставља {n} од њих негде другде, и то су позиције у датотеци. Сваки други сценарио чува своје сопствене позиције само у вашој пројектној датотеци.';
$ec_lang['lpn_inp_export_flat_fittings']='EPANET датотека не може да сачува списак колена, вентила и рачви из ваше пројектне датотеке. Коефицијент локалног губитка цеви овде ({n}) сабран је из списка фитинга. Збир улази у датотеку тачно онакав какав јесте, тако да се ништа у вези са одговорима не мења.';
$ec_lang['lpn_library_controls']='Контроле';
$ec_lang['lpn_library_controls_tip']='Контрола је једна реченица која отвара или затвара везу, или јој даје подешавање, када то каже водени ниво, притисак или време.';
// A verb and its object, not a bare "Add": a bare imperative is the hardest kind of string to
// translate well, and there are two of these buttons a few centimetres apart.
$ec_lang['lpn_library_pattern_add']='Додај образац';
$ec_lang['lpn_library_pattern_values']='Умношци';
$ec_lang['lpn_library_pattern_values_tip']='Умношци, раздвојени размацима или зарезима. Налепите колону из табеле ако је имате. Списак се понавља колико год прорачун траје, па не мора да покрије цео прорачун.';
// {n} values, {step} apart, covering {span}. Placeholders rather than three joined fragments
// (Task 193): the order of the three differs by language and a sandwich cannot express that.
$ec_lang['lpn_library_pattern_span']='Умношци: {n}, на размаку {step}, покривају {span}';
// Under the pattern graph, beside the clock-time row: the ordinal of each time period (1, 2, 3).
$ec_lang['lpn_library_pattern_axis_step']='Корак';
$ec_lang['lpn_library_pattern_none']='Нема обрасца';
// The blank first option of a selector whose blank follows a project-wide default (a junction's or
// customer's demand pattern, a pump's price pattern and efficiency curve). Tom, 2026-10-04.
$ec_lang['lpn_choice_default']='Подразумевано';
$ec_lang['lpn_settings_default_pattern']='Подразумевани образац потрошње';
$ec_lang['lpn_settings_default_pattern_tip']='Сваки чвор без обрасца користи овај.';
$ec_lang['lpn_junction_pattern_unknown']='Ниједан образац у овом пројекту нема ID {id}, па је чвор остављен какав је био.';
$ec_lang['lpn_settings_default_pattern_none']='Ниједан (константна)';
$ec_lang['lpn_demand_pattern_default']='(подразумевани: {id})';
$ec_lang['lpn_demand_pattern_constant']='(константна)';
$ec_lang['lpn_library_pattern_default_mark']='(подразумевани)';
$ec_lang['lpn_library_pattern_default_tip']='Подразумевани образац потрошње. Промените га у Подешавања, Подразумевани образац потрошње.';
$ec_lang['lpn_library_pattern_default_deleted_to']='Образац {id} био је подразумевани образац потрошње. Чворови без обрасца сада користе образац {now}.';
$ec_lang['lpn_library_pattern_default_deleted_none']='Образац {id} био је подразумевани образац потрошње. Чворови без обрасца сада користе константну потрошњу.';
$ec_lang['lpn_library_pattern_default_deleted_also']='Сценарији који су га такође користили као подразумеваног: {list}.';
$ec_lang['lpn_library_pattern_default_deleted_in']='Образац {id} био је подразумевани образац потрошње у овим сценаријима: {list}.';
$ec_lang['lpn_library_control_add']='Додај контролу';
// THE KEYWORDS IN THE EXAMPLES ARE NOT TRANSLATED and must be left exactly as they are: LINK,
// OPEN, CLOSED, IF, NODE, ABOVE, BELOW, AT, TIME and CLOCKTIME are what the reader types into the
// box, and the page reads back only those words. Translate the sentence around them.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_control_tip']='Једна реченица, речима које користи EPANET. Четири облика: LINK 9 OPEN IF NODE 2 BELOW 110, LINK 9 CLOSED IF NODE 2 ABOVE 140, LINK 10 OPEN AT TIME 1, и LINK 12 CLOSED AT CLOCKTIME 3 AM. Уместо OPEN или CLOSED можете уписати број, што је подешавање вентила или брзина пумпе. Оставите кључне речи на енглеском; то је оно што страница чита.';
$ec_lang['lpn_library_control_ok']='✓ Разумљиво';
$ec_lang['lpn_library_control_bad']='⚠ Неразумљиво';
$ec_lang['lpn_library_control_missing']='⚠ Ова мрежа нема ништа што се зове {id}';
$ec_lang['lpn_library_rules']='Правила';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rules_tip']='Правило отвара или затвара везу, или мења њено подешавање, када ниво воде, притисак, проток или време достигне задату вредност. Правило може да проверава више услова и може да одреди радњу када услов није испуњен.';
$ec_lang['lpn_library_rule_add']='Додај правило';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rule_tip']='Једна клауза по реду. Следе описи са примерима великим словима. Ред 1: назив правила, „RULE 1“. Ред 2: услов, „IF TANK 2 LEVEL BELOW 17.1“. Ред 3: радња, „THEN PUMP 9 STATUS IS OPEN“. Ред 4: приоритет, „PRIORITY 1“. Додајте редове „AND“ или „OR“ да бисте проверили више услова, и редове „ELSE“ да одредите радњу када услов није испуњен. Услов може читати LEVEL, HEAD, GRADE, PRESSURE или DEMAND на чвору, FLOW, STATUS или SETTING на вези, или TIME и CLOCKTIME на SYSTEM. Користите доследне јединице пројекта. Кључне речи морају бити на енглеском.';
$ec_lang['lpn_library_rule_ok']='✓ Ово правило је прочитано';
$ec_lang['lpn_library_rule_bad']='⚠ Ово правило није могло да се прочита';
// PER JUNCTION, so it is in the property popup and not in this box -- the Settings rule ("if it is
// for the entire project it is in Settings") drawn on its other side. Without it a pattern you
// author can only be used by making it the default one, which is not what a library is for.
// TWO DIFFERENT QUANTITIES, and the page shows both (Tom, 2026-08-25). The BASE demand is the
// number the user typed or the file stated; the DEMAND is that number with its pattern applied at
// the moment on the clock, which is what the pipes around the node actually carry. Reading Net3's
// junctions as "Demand" while the pipes carried 1.34 times as much made a labelling defect look
// like a solver defect. 'Demand' itself stays bpn_demand -- the concept-level label reuse this page
// already makes for it.
$ec_lang['lpn_field_base_demand']='Основна потрошња';
// **REWORDED BY TOM, 2026-08-27**, for demand categories (Task 468): a junction's base demand is a
// LIST now, so "the base demand multiplied by its pattern" was true only of a one-category
// junction. The first sentence is his wording verbatim; the second is the one that was already
// there and is untouched, because it says the other thing this tip exists for -- that the number
// is a RESULT and not a field. The key has never been translated, so the reword cost nothing.
$ec_lang['lpn_result_demand_tip']='Проток који овај чвор узима у приказаном временском кораку: свака основна потрошња помножена својим обрасцем, све сабрано. Ово је резултат, а не улазни податак.';
$ec_lang['lpn_field_demand_pattern']='Образац потрошње';
// A JUNCTION’S DEMAND IS A LIST (Task 468). The PATTERN says what KIND of user this is
// (“residential”); the CATEGORY says WHO it is (“Elm Acres”). Nothing validates a category and there
// is no list to choose one from, which is why the tip describes it rather than instructing.
$ec_lang['lpn_demand_add']='Додај категорију потрошње';
$ec_lang['lpn_demand_remove']='Уклони ову потрошњу';
// A RESERVOIR AND A PUMP TAKE A PATTERN TOO, on the same rule: whole-project settings live in the
// Libraries box, one asset’s own choice lives in its property popup.
$ec_lang['lpn_field_head_pattern']='Образац напора';
$ec_lang['lpn_field_head_pattern_tip']='Како се водени ниво овог резервоара диже и спушта током прорачуна. Напор изнад се множи обрасцем.';
$ec_lang['lpn_field_pump_speed']='Релативна брзина';
$ec_lang['lpn_field_pump_speed_tip']='Релативно у односу на брзину обртања којом је добијена његова објављена крива перформанси. Занемарује се (не скалира) ако постоји образац брзине.';
$ec_lang['lpn_field_speed_pattern']='Образац брзине';
$ec_lang['lpn_field_speed_pattern_tip']='Сваки унос обрасца даје релативну брзину за тај део прорачуна, уместо да скалира основну вредност.';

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
$ec_lang['lpn_search_menu']='Тражи место по имену…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_search_tip']='Дозвола се тражи при првој употреби, јер се претраге шаљу OpenStreetMap сервису за називе места.';
$ec_lang['lpn_search_bar']='Тражи по имену…';
// The four paragraphs of the ask: what is sent and to whom; why this is a separate question from
// the map pictures; the question itself; and what a no costs (nothing).
$ec_lang['lpn_search_consent_1']='Претрага по имену места шаље речи које укуцате на nominatim.openstreetmap.org, бесплатни сервис за имена места фондације OpenStreetMap.';
$ec_lang['lpn_search_consent_2']='Ово је други сервис од слика мапе улица иза вашег пројекта. Те слике показују само где гледате. Претрага показује шта сте укуцали. Сервис за имена места ће примити ваше речи за претрагу и вашу IP адресу. Не шаљемо ништа друго, и не чувамо никакав запис ваших претрага.';
$ec_lang['lpn_search_consent_3']='Смемо ли да пошаљемо ваше претраге сервису за имена места?';
$ec_lang['lpn_search_consent_4']='Ако кажете не, све остало на овој страници наставља да ради потпуно исто као сада, укључујући Иди на географску ширину и дужину. Памтимо да сте рекли да, како не бисмо морали поново да питамо. Одговор „не” се уопште не чува.';
$ec_lang['lpn_search_refused']='Претрага по имену места је искључена, и ништа није послато. И даље можете користити Иди на географску ширину и дужину.';
$ec_lang['lpn_search_prompt']='Тражите место по имену. Град, улица, знаменитост — на пример: Petaluma, California';
$ec_lang['lpn_search_empty']='Упишите име места за претрагу.';
$ec_lang['lpn_search_working']='Претрага у току…';
$ec_lang['lpn_search_busy']='Претрага је већ у току. Сачекајте одговор.';
$ec_lang['lpn_search_choose']='Више од једног места одговара. Које?';
$ec_lang['lpn_search_nochoice']='Ништа није изабрано, па се мапа није померила.';
$ec_lang['lpn_search_badchoice']='То није један од бројева на списку.';
$ec_lang['lpn_search_none']='Ништа није пронађено за то име.';
// Five different failures, five different next actions. Keep them distinct in translation too --
// "search failed" for all five is exactly what this set exists to avoid.
$ec_lang['lpn_search_rate']='Сервис за имена места тражи да успоримо. Сачекајте минут и покушајте поново.';
$ec_lang['lpn_search_http']='Сервис за имена места је одговорио грешком.';
$ec_lang['lpn_search_timeout']='Сервис за имена места није одговорио на време. Све остало на овој страници ради без њега.';
$ec_lang['lpn_search_unreadable']='Сервис за имена места је одговорио нечим што ова страница није могла да прочита.';
$ec_lang['lpn_search_offline']='Нисмо могли да досегнемо сервис за имена места. Можда сте офлајн. Све остало на овој страници ради без њега, укључујући Иди на географску ширину и дужину.';
$ec_lang['lpn_search_toofast']='Сервис за називе места дозвољава једну претрагу у секунди. Покушајте поново за тренутак.';
$ec_lang['lpn_search_nofetch']='Овај прегледач не може да досегне сервис за имена места.';
// Shown three times -- the menu tip, the confirm and the result notice -- so that the three cannot
// drift into three different claims about the same data. One sentence, translated once.
$ec_lang['lpn_terrain_accuracy']='Mapbox ово састави из многих јавних скупова података о котама, па квалитет у потпуности зависи од тога где се налазите. Тамо где постоји национално лидар снимање, као што је USGS 3DEP у већем делу Сједињених Држава и његови еквиваленти другде, тачност може бити боља од метра хоризонтално и неколико десетина метра вертикално. Тамо где постоје само глобални подаци, тачност је око 30 m хоризонтално и неколико метара вертикално. Mapbox нам не говори који сте од то двоје добили. Третирајте ово као топографску карту, не као геодетско снимање: проверите све на шта се ослањате.';
$ec_lang['lpn_terrain_consent_1']='Попуњавање кота шаље положај сваког чвора коме је она потребна — његову географску ширину и дужину — на api.mapbox.com, ради очитавања висине терена на том месту.';
$ec_lang['lpn_terrain_consent_2']='Ово је друго питање од слика мапе иза вашег пројекта. Те слике показују само где гледате. Ови положаји су сама ваша мрежа. Mapbox ће примити те координате и вашу IP адресу. Не шаљемо ништа друго: ни назив, ни цеви, ни пројекат. Не чувамо никакав запис о томе, и ништа се не чува на овом уређају осим вашег одговора на ово питање.';
$ec_lang['lpn_terrain_consent_3']='Смемо ли да пошаљемо положаје ваших чворова ка Mapbox-у?';
$ec_lang['lpn_terrain_consent_4']='Ако кажете не, све остало на овој страници наставља да ради потпуно исто као сада, а коте и даље можете уписивати сами као и до сада. Памтимо да сте рекли да, како не бисмо морали поново да питамо. Одговор „не” се уопште не чува.';
$ec_lang['lpn_terrain_refused']='Коте нису попуњене, и ништа није послато. Можете их уписати сами као и до сада.';
// {n} is a whole number, {k} a whole number, {v} an elevation with its unit, {m} and {f} whole
// numbers. Substituted, never concatenated.
$ec_lang['lpn_terrain_confirm']='Попунити коту за {n} чвор(ова) из Mapbox DEM-а?';
$ec_lang['lpn_terrain_confirm_default_1']='Сваки чвор већ има коту, а {n} од њих је још увек на {v}, што је кота коју нови чвор добија на почетку, а не она коју сте уписали.';
$ec_lang['lpn_terrain_confirm_default_2']='Заменити коту тих чворова ({n}) вредностима из Mapbox DEM-а?';
$ec_lang['lpn_terrain_keep']='{k} чвор(ова) већ има коту и неће бити дирано.';
$ec_lang['lpn_terrain_undo']='Један Опозив (Ctrl-Z) враћа сваки од њих назад.';
$ec_lang['lpn_terrain_requests']='{n} захтев(а) ка api.mapbox.com.';
$ec_lang['lpn_terrain_busy']='Коте се већ попуњавају. Сачекајте да заврше.';
$ec_lang['lpn_terrain_offmap']='Ови положаји чворова нису на мапи терена, па ништа није послато.';
$ec_lang['lpn_terrain_too_wide']='Ови чворови су распршени по превеликом делу Земље да би се очитали одједном ({n} захтева за плочице). Ништа није послато.';
$ec_lang['lpn_terrain_cancelled']='Ништа није промењено и ништа није послато.';
$ec_lang['lpn_terrain_nofetch']='Овај прегледач не може да досегне сервис за терен.';
$ec_lang['lpn_terrain_working']='Читање површине терена…';
// {status} is a number the service sent back, such as 403.
$ec_lang['lpn_terrain_denied']='Сервис за терен је одбио захтев ({status}), па ниједна кота није промењена. Mapbox токен који овај сајт користи можда не дозвољава веб-адресу на којој се налазите.';
$ec_lang['lpn_terrain_failed']='Нисмо могли да досегнемо сервис за терен, па ниједна кота није промењена. Можда сте офлајн. Све остало на овој страници ради без њега.';
// A 429 is the service asking us to slow down. It is not a refusal and not a lost network, so it
// gets its own sentence: the same request works in a minute.
$ec_lang['lpn_terrain_rate_limited']='Услуга терена тражи да успоримо (429), па ниједна кота није промењена. Покушајте поново за минут.';
// Any other status the service sent back. {status} is that number.
$ec_lang['lpn_terrain_http']='Услуга терена је одговорила грешком ({status}), па ниједна кота није промењена. Ништа није погрешно са вашом мрежом.';
// Said when the nodes asked about have no position on the Earth at all, which is what a projected
// project reports when this page has no transform for its coordinate system.
$ec_lang['lpn_terrain_no_place']='Ниједан од тих чворова нема позицију на Земљи, па ништа није послато и ниједна кота није промењена. Читање површине терена захтева пројекат у географској ширини и дужини, или онај на пројекцији коју ова страница може да постави.';
$ec_lang['lpn_terrain_done']='{n} кота(а) попуњено.';
$ec_lang['lpn_terrain_missed']='{m} није могло да се прочита и остаје празно.';
$ec_lang['lpn_terrain_partial']='{f} плочица(е) терена није одговорило.';
$ec_lang['lpn_terrain_will_ids']='Ови чворови ће добити коту: {ids}';
$ec_lang['lpn_terrain_keep_ids']='Ти чворови су: {ids}';
$ec_lang['lpn_terrain_filled_ids']='Ови чворови су добили коту: {ids}';
$ec_lang['lpn_terrain_blank_ids']='Ови чворови још увек немају коту: {ids}';
$ec_lang['lpn_terrain_ids_more']='{ids}, и још {n}';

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
$ec_lang['lpn_analyze_menu']='Анализа';
$ec_lang['lpn_analyze_menu_tip']='Анализе које покрећу мрежу на копији: противпожарни проток у сваком чвору, губитак сваке цеви, пумпе и вентила, и потрошње увећане или умањене.';
$ec_lang['lpn_ff_menu']='Анализа противпожарног протока…';
$ec_lang['lpn_ff_menu_tip']='Тестира сваки изабрани чвор на противпожарни проток и проверава утицај на остатак система';
$ec_lang['lpn_ff_title']='Противпожарни проток: анализа';
$ec_lang['lpn_ff_intro']='Сваки чвор редом повлачи противпожарни проток поред своје постојеће потрошње. Прорачун користи копију мреже у временском кораку на екрану, па се ништа у пројекту не мења.\n\nКада пројекат има симулацију током продуженог периода, Испитивани извештајни корак бира услов: временски корак на екрану, изабрани извештајни корак, извештајни корак најнижег притиска међу испитиваним чворовима или сваки извештајни корак. Последња опција покреће претрагу у сваком извештајном кораку са нивоима тенкова, обрасцима потрошње и стањима веза тог корака и приказује сваки чвор у његовом најгорем кораку, кораку са најмањим расположивим протоком, у колони Корак најмањег протока.\n\nПротивпожарни проток се обично тестира при потрошњи максималног дана, зато прво подесите мрежу на то стање.\n\nСвако испитивање једног чвора захтева око 16 решавања целе мреже, па велики систем траје минутима: изаберите чворове пре покретања, а заустављањем у било ком тренутку задржавате делимичне резултате.';
$ec_lang['lpn_ff_scope']='Чворови за тестирање';
$ec_lang['lpn_ff_all']='Сви чворови';
$ec_lang['lpn_ff_selected']='Изабрани чворови';
$ec_lang['lpn_ff_no_junctions']='Овај пројекат још нема чворова, па нема шта да се тестира.';
$ec_lang['lpn_ff_no_selection']='Ниједан чвор није изабран. Изаберите чворове или изаберите опцију Сви.';
$ec_lang['lpn_ff_skipped']='{n} изабраних елемената нису чворови, па нису тестирани.';
$ec_lang['lpn_ff_required']='Потребан противпожарни проток';
$ec_lang['lpn_ff_required_tip']='Проток који ваш противпожарни пропис или ваш ватрогасни орган захтева на хидранту. Сваки чвор се тестира према овом броју, осим ако не носи сопствени потребан противпожарни проток.';
$ec_lang['lpn_ff_required_own']='Чворови који носе сопствени потребан противпожарни проток тестирају се према њему уместо тога. Број таквих чворова: {n}.';
$ec_lang['lpn_ff_required_node_tip']='Противпожарни проток потребан на овом конкретном чвору за намену земљишта коју опслужује, према вашем противпожарном пропису или ватрогасном органу. Оставите празно и чвор ће се тестирати према броју у пољу Противпожарни проток: анализа.';
$ec_lang['lpn_ff_residual']='Резидуални притисак који треба одржати';
$ec_lang['lpn_ff_residual_tip']='Притисак који чвор мора и даље да одржи док испоручује противпожарни проток. AWWA M31 и NFPA 291 користе 20 psi (140 kPa).';
$ec_lang['lpn_ff_design']='Провера пројекта (утицај на систем)';
$ec_lang['lpn_ff_design_tip']='Ово је одвојено питање од тога да ли чвор може да испоручи проток: када се тамо повуче тај проток, да ли нешто друго падне испод свог минималног притиска или пређе своју граничну брзину? Укључивање ове провере не кошта додатно израчунавање.';
$ec_lang['lpn_ff_design_off']='Ништа';
$ec_lang['lpn_ff_design_all']='Све';
$ec_lang['lpn_ff_design_selected']='Изабрано';
$ec_lang['lpn_ff_design_no_selection']='Провера пројекта је постављена на изабране елементе, а ниједан елемент није изабран. Изаберите елементе или изаберите опцију Сви.';
$ec_lang['lpn_ff_minpressure']='Најнижи дозвољени притисак у систему';
$ec_lang['lpn_ff_minpressure_tip']='Чвор који падне испод овога док други чвор повлачи свој противпожарни проток пријављује се као проблем у пројекту.';
$ec_lang['lpn_ff_maxvelocity']='Највећа дозвољена брзина';
$ec_lang['lpn_ff_maxvelocity_tip']='Цев која ради изнад овога док се повлачи противпожарни проток пријављује се као проблем у пројекту.';
// HOW HYDRANT LOSSES ARE ACCOUNTED FOR, STATED IN THE INTERFACE rather than left to be assumed
// (Tom, 2026-08-25: "I want to be very explicit and transparent... about how we account if at all
// for hydrant losses beyond the node."). IT LEADS WITH THE METHOD, NOT WITH THE ABSENCE: Tom read
// the first wording as "no losses are accounted for at the raw node", which is a hole in the tool
// rather than the deliberate and standard choice it actually is.
$ec_lang['lpn_ff_accounting']='Притисак се моделује у самом чвору, што је уобичајена метода. Хидрант, његова бочна цев и његов млазник нису моделовани, а притисак на млазнику је мањи него у чвору.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_native']='Користи се уграђени решавач.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_epanet']='Користи се EPANET решавач.';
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
$ec_lang['lpn_ff_run_title']='Прорачун противпожарног протока';
$ec_lang['lpn_ff_calculate']='Покрени';
$ec_lang['lpn_ff_stop']='Заустави';
$ec_lang['lpn_ff_working']='У току: {done} од {total} чворова.';
$ec_lang['lpn_ff_stopped']='Заустављено после {done} од {total} чворова. Резултати испод су они који су већ завршени.';
$ec_lang['lpn_ff_cost']='Овај прорачун је решио целу мрежу {solves} пута.';
// The results are about the network as it stood when the run finished. Opening a different network
// still clears them; an edit to THIS one no longer does (Tom, 2026-09-21) -- the user decides when
// to look at fresh rings, with the Clear button below for whenever they want to do it themselves.
$ec_lang['lpn_ff_stale']='Цртеж је измењен, па су резултати противпожарног протока обрисани. Покрените поново.';
// Clears the rings on purpose -- the reader's own decision, not news the page has to break to them.
$ec_lang['lpn_ff_clear']='Обриши прстенове';
// **COUNTED THE SAME WAY THE ROWS ARE READ, or the summary contradicts the table above it.** The
// two failure modes are independent -- a junction can miss its fire flow AND pull its neighbours
// down -- so these three do not add up to the number of junctions, and that is correct rather than
// a rounding slip. Said as three separate facts for that reason.
$ec_lang['lpn_ff_summary']='{clean} чворова није имало проблема. {fire} чворова није прошло тест противпожарног протока. {design} чворова је утицало на остатак система.';
$ec_lang['lpn_ff_summary_error']='Чворови који нису могли да добију резултат ({n}).';
// ONE WIDE TABLE, NOT TWO REPORTS (Tom, 2026-08-30, with a competitor's own table in front of him:
// "Normally they are kind of wide and they include the information from both tables in one table.")
// One run has always produced one result set holding both answers per junction, so two headings
// were this page showing its own architecture rather than the answer.
//
// THE HEADINGS ARE OURS, NOT THE COMPETITOR'S. Every column below is the MEANING of one of theirs
// written in this page's own words, and each is kept as narrow as the meaning allows: column width
// is king, and mid-word wrap is cheaper than a wide column.
$ec_lang['lpn_ff_report_all']='Сви тестирани чворови';
$ec_lang['lpn_ff_col_junction']='Чвор';
$ec_lang['lpn_ff_col_static']='Статички притисак';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_col_static_tip']='Притисак на овом чвору пре него што се повуче било какав противпожарни проток, док уобичајене потрошње система још увек раде. Ништа се не искључује да би се ово измерило, па ово није притисак система при нултом протоку; то је исти притисак који мапа приказује на овом чвору. И AWWA M31 и NFPA 291 називају ово очитавање статичким притиском, и ту почиње тест противпожарног протока.';
$ec_lang['lpn_ff_col_available']='Расположиви проток';
$ec_lang['lpn_ff_col_required']='Потребан проток';
$ec_lang['lpn_ff_col_residual']='Одржани резидуал';
$ec_lang['lpn_ff_col_atrequired']='Притисак при потребном протоку';
$ec_lang['lpn_ff_col_affected']='Најгори ефекат';
$ec_lang['lpn_ff_col_limit']='Пројектна граница';
// **THE CELL THAT SAYS THE QUESTION WAS NEVER ASKED.** A junction that cannot deliver the required
// flow is never checked for what it would pull down, because the design question is not asked at a
// flow that cannot be drawn (js/lpn-fireflow.js). That cell used to print the same dash a PASSING
// junction prints, where the dash means "checked, and nothing was pulled down" -- good news drawn
// as no news.
$ec_lang['lpn_ff_not_checked']='Није проверено';
// **THE CELL FOR A JUNCTION THAT FAILED BEFORE THE TEST BEGAN.** If the residual is already unmet
// with nothing drawn, no fire flow test is run at all -- there is no available flow, no residual at
// it and no pressure at the required flow, because none of those was ever measured. A dash said
// that in a way nobody could read. Tom, 2026-09-02: *"I agree that a word or two is better."*
$ec_lang['lpn_ff_static_failed']='Статички није прошао, па није проверено';
// **THE LAST COLUMN NAMES WHAT WENT WRONG RATHER THAN GRADING THE JUNCTION** (Tom, 2026-09-02:
// *"What if we call it Failure modes and it can have two words, Fire and Design?"*). The two are
// independent: a junction can fail to deliver its fire flow AND pull its neighbours down, and the
// old single verdict could only name one of them.
$ec_lang['lpn_ff_col_modes']='Начини отказа';
$ec_lang['lpn_ff_mode_fire']='Пожар';
$ec_lang['lpn_ff_mode_design']='Пројекат';
// Nothing went wrong. A word, not a blank: a blank in this column would read as "not tested".
$ec_lang['lpn_ff_mode_none']='Ништа';
$ec_lang['lpn_ff_col_solves']='Прорачуни';
// Which criterion the junction broke while drawing the required flow. A junction that broke nothing
// shows a dash, never one of these words.
$ec_lang['lpn_ff_limit_both']='Притисак и брзина';
$ec_lang['lpn_ff_atleast']='више од {flow}';
$ec_lang['lpn_ff_more']='и још {n} погођених';
// Split from `lpn_ff_more` 2026-09-02 (Task 573 Wave 0). One string counted affected assets in
// the Worst effect cell and undisplayed junctions under the table; a gendered language must
// agree with one noun and would have been wrong at the other call site.
$ec_lang['lpn_ff_rows_more']='Чворови који нису приказани: {n}.';
$ec_lang['lpn_ff_rows_more_links']='Веза које нису приказане: {n}.';
$ec_lang['lpn_ff_design_none']='Када се проток сваког тестираног чвора повлачи редом, ништа у обиму провере пројекта није прекорачило своје границе.';
$ec_lang['lpn_ff_design_off_note']='Утицај на остатак система није проверен у овом прорачуну.';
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
$ec_lang['lpn_ff_iso']='Insurance Services Office (ISO) признаје једном хидранту највише {flow}. То ограничење овде није примењено јер један чвор може да представља више од једног хидранта.';
// Every way a junction can fail to produce a number is named. None of them is ever shown as a flow
// of zero: "there is no available fire flow" and "the available fire flow is zero" are different
// facts, and only the first one is ever true.
$ec_lang['lpn_ff_err_at_rest']='Већ испод резидуала пре повлачења било каквог противпожарног протока';
$ec_lang['lpn_ff_err_converge']='Мрежа није конвергирала.';
$ec_lang['lpn_ff_err_solve']='Решавач је пријавио грешку и није дао резултат.';
$ec_lang['lpn_ff_err_not_junction']='Није чвор';
$ec_lang['lpn_ff_err_unknown']='Нема резултата. Шифра грешке: {code}';

// ---- Water > Criticality analysis (Tom, 2026-09-30) -------------------------------------------
//
// Break each asset in turn, on a copy, and report what the system loses. "Criticality analysis" is
// the industry's term (WaterGEMS, InfoWater); EPANET has no such tool and no word for it. The run
// dialog, Run, Stop, the engine sentence and the cost line are fire flow's own keys.
//
// {n}, {done} and {total} are whole numbers; {pressure} is a pressure with its unit.
$ec_lang['lpn_crit_menu']='Анализа критичности…';
$ec_lang['lpn_crit_menu_tip']='Редом уклања сваку цев, пумпу и вентил из мреже и показује шта систем губи.';
$ec_lang['lpn_crit_title']='Критичност: анализа';
$ec_lang['lpn_crit_intro']='Сваки елемент се редом уклања из мреже, а мрежа се решава у временском кораку на екрану у активном сценарију. Ништа у пројекту се не мења; цео прорачун се обавља на копији.\n\nКада пројекат има симулацију током продуженог периода, Испитивани извештајни корак може се поставити на Цео прорачун. Сваки испад се тада симулира током целог прорачуна, а табела приказује најнижи притисак и извештајни корак у коме се јавља, сате које било који чвор проведе испод најнижег дозвољеног притиска, извештајни корак у коме се тенк први пут испразни и највећу непокривену потрошњу током прорачуна. Најнижи притисци се читају само пре него што се тенк испразни.';
$ec_lang['lpn_crit_scope']='Везе за прекид';
$ec_lang['lpn_crit_scope_tip']='Све цеви, пумпе и вентили, или само оне изабране на мапи. Изаберите скуп пре покретања.';
$ec_lang['lpn_crit_scope_all']='Све везе';
$ec_lang['lpn_crit_scope_selected']='Изабране везе';
$ec_lang['lpn_crit_minpressure']='Најнижи дозвољени притисак';
$ec_lang['lpn_crit_minpressure_tip']='Ово је исти број као оквир Најнижи дозвољени притисак у систему у анализи противпожарног протока. Измена овде мења га и тамо.';
$ec_lang['lpn_crit_col_asset']='Елемент';
$ec_lang['lpn_crit_col_unserved']='Непокривена потрошња';
$ec_lang['lpn_crit_col_cutoff']='Одсечени чворови';
$ec_lang['lpn_crit_col_below']='Чворови испод минимума';
$ec_lang['lpn_crit_summary']='Елементи који остављају потрошњу непокривеном, чвор без снабдевања или чвор испод {pressure} ({n} од {total}).';
$ec_lang['lpn_crit_baseline_below']='Чворови који су већ испод њега а ништа није прекинуто: {n}. Не рачунају се.';
$ec_lang['lpn_crit_working']='У току: {done} од {total} елемената.';
$ec_lang['lpn_crit_stopped']='Заустављено после {done} од {total} елемената. Резултати испод су они који су већ завршени.';
$ec_lang['lpn_crit_no_selection']='Ниједна веза није изабрана. Изаберите везе или изаберите опцију Све везе.';
$ec_lang['lpn_crit_no_links']='Овај пројекат још нема веза, па нема шта да се прекине.';
$ec_lang['lpn_crit_busy']='Друга анализа је у току. Зауставите је или сачекајте да се заврши.';
$ec_lang['lpn_crit_skipped']='{n} изабраних елемената нису везе, па нису прекинути.';
$ec_lang['lpn_crit_stale']='Цртеж је измењен, па су резултати анализе критичности обрисани. Покрените поново.';
$ec_lang['lpn_crit_skipdead']='Прескочи слепе крајеве';
$ec_lang['lpn_crit_skipdead_tip']='Веза слепог краја је она чијим се уклањањем одсецају чворови до којих се може доћи само преко ње, без резервоара или тенка иза. Њен губитак је све иза ње, па се не решава. Сажетак каже колико их је прескочено.';
$ec_lang['lpn_crit_skipped_dead']='Прескочене везе слепог краја: {n}. Свака одсеца све иза себе.';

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
$ec_lang['lpn_ds_menu']='Скалирање потрошње…';
$ec_lang['lpn_ds_menu_tip']='Помножите потрошњу на копији мреже и погледајте притиске и брзине, или пронађите највећу размеру потрошње коју систем може да поднесе.';
$ec_lang['lpn_ds_title']='Скалирање потрошње';
$ec_lang['lpn_ds_intro']='Притисните дугме Покрени да помножите потрошњу у изабраним чворовима размером потрошње и видите притиске и брзине.\n\nПритисните дугме Пронађи да пронађете највећу размеру потрошње, на најближих {step}, при којој сви ови чворови задржавају бар најнижи дозвољени притисак; претражује се од 0 до {max}.\n\nОба раде на копији мреже, решеној у временском кораку на екрану у активном сценарију, па се ништа у пројекту не мења. Подразумевано се скалира само временски корак на екрану, а нивои и стања се узимају из њега. Када пројекат има симулацију током продуженог периода, поставите Испитивани извештајни корак на Цео прорачун да бисте скалирали потрошњу током целог прорачуна: процењује се сваки извештајни корак, тенк који се испразни не задовољава размеру, а одговор именује ограничавајући извештајни корак.';
$ec_lang['lpn_ds_scope']='Чворови за скалирање';
$ec_lang['lpn_ds_head_scale']='Скалирај потрошњу';
$ec_lang['lpn_ds_multiplier']='Размера потрошње';
$ec_lang['lpn_ds_multiplier_tip']='Фактор којим се множи свака потрошња; 1,5 је повећање од 50%. Примењује се поред множиоца потрошње активног сценарија, који је већ у потрошњи, и никада се не чува у пројекту.';
$ec_lang['lpn_ds_head_search']='Коју размеру потрошње систем може да поднесе?';
$ec_lang['lpn_ds_head_search_selected']='Коју размеру потрошње ови чворови могу да поднесу?';
$ec_lang['lpn_ds_outside_below']='При размери потрошње {m}, неизабрани чворови испод {pressure}: {n} ({ids}). Они не ограничавају овај одговор.';
$ec_lang['lpn_ds_holds_max']='✓ Сваки чвор задржава {pressure} до размере потрошње {max}, врха претраге.';
$ec_lang['lpn_ds_below_zero']='⚠ Бар један чвор је испод {pressure} чак и када је скалирана потрошња нула.';
$ec_lang['lpn_ds_found']='✓ Сваки проверени чвор задржава бар {pressure} до размере потрошње {m}.';
$ec_lang['lpn_ds_found_below']='⚠ Потрошња како је унета (размера потрошње 1) оставља најмање један чвор испод {pressure}. Највећа размера потрошње која држи сваки чвор на {pressure} или изнад је {m}.';
$ec_lang['lpn_ds_search_stopped']='Претрага је заустављена пре него што је нашла одговор.';
$ec_lang['lpn_ds_lowest_at']='При размери потрошње {m}, најнижи притисак је {pressure}, у чвору {id}.';
$ec_lang['lpn_ds_nosolve_at']='При размери потрошње {m}, мрежа није дала решење. {reason}';
$ec_lang['lpn_ds_scale_ok']='✓ При размери потрошње {m}, сваки чвор задржава {pressure}.';
$ec_lang['lpn_ds_scale_below']='⚠ При размери потрошње {m}, чворови испод {pressure}: {n}.';
$ec_lang['lpn_ds_scaled_selected']='Скалирани и проверени чворови: {n}.';
$ec_lang['lpn_ds_head_lowest']='Најнижи притисци';
$ec_lang['lpn_ds_head_velocity']='Највеће брзине';
$ec_lang['lpn_ds_col_link']='Веза';
$ec_lang['lpn_ds_col_scaled']='Скалирано';
$ec_lang['lpn_ds_col_scaled_tip']='Са потрошњом помноженом размером потрошње.';
$ec_lang['lpn_ds_col_unscaled']='Нескалирано';
$ec_lang['lpn_ds_col_unscaled_tip']='Са потрошњом каква је у активном сценарију у овом временском кораку, иста вредност коју приказује мапа.';
$ec_lang['lpn_ds_no_junctions']='Овај пројекат још нема чворова, па нема потрошње за скалирање.';
$ec_lang['lpn_ds_skipped']='Изабрани елементи који нису чворови, остављени како јесу: {n}.';
$ec_lang['lpn_ds_bad_multiplier']='Унесите размеру потрошње нула или већу, на пример 1,5.';
$ec_lang['lpn_ds_stale']='Цртеж је промењен, па су резултати скалирања потрошње обрисани. Покрените поново.';
$ec_lang['lpn_analyze_at_time']='Временски корак: {time}.';
$ec_lang['lpn_analyze_time_moved']='⚠ Ово је израчунато у {time}, а сат је сада на {now}. Покрените поново за временски корак на екрану.';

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
$ec_lang['lpn_file_import_survey']='Снимљене тачке…';
$ec_lang['lpn_file_import_survey_tip']='Прочитајте списак снимљених тачака из текстуалне датотеке и направите по један чвор на свакој тачки, преузимајући подешавања за нове елементе за све што датотека не наводи. Ниједна цев се не црта осим ако означите Читај опис као теренске шифре, а сваки прескочени ред се пријављује. Координате се читају у координатном систему који овај пројекат већ користи, било да је геореференциран или не.';
// GeoJSON import of Shapes (Task 779). Only points, lines and polygons come in, as Shapes; the
// network is imported from an EPANET file. Every feature not imported is named in the report.
$ec_lang['lpn_file_import_shapes']='GeoJSON датотека…';
$ec_lang['lpn_file_import_shapes_tip']='Прочитајте тачке, линије и полигоне из GeoJSON датотеке у овај пројекат као Фигуре. Елементи мреже у датотеци се не увозе; увезите мрежу преко Датотека, Увези, Мрежа, EPANET датотека или Датотека, Увези, Мрежа, GeoJSON датотека. Пројекат мора бити геореференциран или имати наведен координатни систем.';
$ec_lang['lpn_file_import_gjnet']='GeoJSON датотека…';
$ec_lang['lpn_file_import_gjnet_tip']='Отворите GeoJSON датотеку као нови пројекат. Тачке се увозе као чворови, резервоари или тенкови, а линије као цеви. Датотека извезена са ове странице чита се како је записана; за сваку другу датотеку, један корак придружује њена поља својствима и јединицама.';
$ec_lang['lpn_gjnet_refuse_crs']='{file} наводи координатни систем {crs}. Положаји у GeoJSON-у су географска ширина и дужина WGS 84 (RFC 7946), а ова страница не претвара GeoJSON датотеку из другог система. Извезите слој из GIS-а у EPSG:4326 (WGS 84), а затим увезите ту датотеку.';
$ec_lang['lpn_gjnet_refuse_empty']='{file} не садржи тачке ни линије.';
$ec_lang['lpn_gjnet_target_node_type']='Врста чвора';
$ec_lang['lpn_gjnet_target_custom']='Прилагођено својство';
$ec_lang['lpn_gjnet_target_skip']='Не увози';
$ec_lang['lpn_gjnet_points_heading']='Поља тачака (чворови, резервоари и тенкови)';
$ec_lang['lpn_gjnet_lines_heading']='Поља линија (цеви)';
$ec_lang['lpn_gjnet_no_fields']='Ови објекти немају поља атрибута.';
$ec_lang['lpn_gjnet_col_field']='Поље';
$ec_lang['lpn_gjnet_col_example']='Пример';
$ec_lang['lpn_gjnet_col_fills']='Попуњава';
$ec_lang['lpn_gjnet_col_unit']='Јединица';
$ec_lang['lpn_gjnet_beta']='Бета: тражимо повратне информације';
$ec_lang['lpn_gjnet_beta_tip']='Овај увоз је испробан на мало датотека из GIS програма. Да пријавите проблем или предложите измену, притисните {button} на страници и опишите датотеку.';
$ec_lang['lpn_gjnet_intro']='Пронађено је {points} тачака и {lines} линија. Тачке се увозе као чворови, резервоари или тенкови, а линије као цеви. Изаберите својство које свако поље попуњава и јединицу сваког броја.';
$ec_lang['lpn_gjnet_other']='{n} објеката нису ни тачке ни линије и неће бити увезени; извештај их наводи.';
$ec_lang['lpn_gjnet_tolerance']='Допуштено одступање спајања (m)';
$ec_lang['lpn_gjnet_tolerance_tip']='Крај линије у оквиру овог растојања од тачке, или од другог краја линије, спаја се са њом. Крај линије удаљенији од овога од сваке тачке добија нови чвор.';
$ec_lang['lpn_gjnet_working']='Увоз датотеке {file}…';
$ec_lang['lpn_gjnet_title']='Увоз GeoJSON мреже: {file}';
$ec_lang['lpn_gjnet_report_lead']='Свака измена направљена током увоза, и сваки објекат који није увезен, наведени су испод са разлогом:';
$ec_lang['lpn_gjnet_and_more']='и још {n}';
$ec_lang['lpn_gjnet_note_crs']='Датотека наводи координатни систем {crs}, а то је географска ширина и дужина WGS 84, систем који захтева RFC 7946. Положаји су прочитани како су наведени.';
$ec_lang['lpn_gjnet_note_crs_nad83']='Датотека наводи NAD83 (EPSG:4269). Њени положаји су прочитани као WGS 84, што их поставља у границе од око 1 до 2 m од места где их поставља NAD83.';
$ec_lang['lpn_gjnet_note_skip_geometry']='Није увезено: објекат није тачка ни линија.';
$ec_lang['lpn_gjnet_note_skip_kind']='Није увезено: објекат не наводи node_type ни link_type.';
$ec_lang['lpn_gjnet_note_skip_position']='Није увезено: положај није исправна географска ширина и дужина.';
$ec_lang['lpn_gjnet_note_skip_id']='Није увезено: назив није исправан ID, или га већ има други елемент исте врсте.';
$ec_lang['lpn_gjnet_note_skip_no_node']='Није увезено: наведени почетни или крајњи чвор није у датотеци.';
$ec_lang['lpn_gjnet_note_skip_loop']='Није увезено: оба краја линије спајају исти чвор.';
$ec_lang['lpn_gjnet_note_id_new']='Ови објекти не наводе исправан ID, па им је додељен ID приказан у загради.';
$ec_lang['lpn_gjnet_note_id_dup']='Ове ID-ове наводи више објеката исте врсте. Сваком каснијем објекту додељен је ID приказан у загради.';
$ec_lang['lpn_gjnet_note_unmapped_id_point']='Није изабрано поље за ID тачке, па је сваком чвору увезеном из тачке додељен ID.';
$ec_lang['lpn_gjnet_note_unmapped_id_line']='Није изабрано поље за ID линије, па је свакој цеви додељен ID.';
$ec_lang['lpn_gjnet_note_skip_short']='Није увезено: линији су потребна најмање два положаја.';
$ec_lang['lpn_gjnet_note_elev_taken']='Ови чворови не наводе коту. Свакоме је дата кота чвора приказаног у загради: за чвор додат на крају линије, чвор на другом крају његове цеви, иначе најближи чвор који је наводи.';
$ec_lang['lpn_gjnet_note_default_elev_added']='Ови чворови су додати на крајевима линија и имају подразумевану коту, {value}, јер ниједан чвор у датотеци не наводи коту.';
$ec_lang['lpn_gjnet_note_demand_kept']='Резервоар или тенк нема потрошњу, па је потрошња наведена на овим чворовима задржана као прилагођено својство {key}.';
$ec_lang['lpn_gjnet_note_parts']='Ове вишеделне линије имају делове који нису повезани и увезене су као по једна цев за сваки део.';
$ec_lang['lpn_gjnet_note_parts_points']='Ови вишетачкасти објекти увезени су као по један чвор за сваку тачку.';
$ec_lang['lpn_gjnet_note_junction_added']='Ови чворови су додати тамо где крај линије није у оквиру {tol} од тачке. Сваки има подразумевану основну потрошњу.';
$ec_lang['lpn_gjnet_note_end_moved']='Ове цеви имају крај у оквиру {tol} од тачке или другог краја линије, али не на њему. Крај је спојен са њим; највеће растојање је {dist}.';
$ec_lang['lpn_gjnet_note_end_on_pipe']='Ови крајеви линија леже на цеви приказаној у загради, али не на њеном крају, и нису повезани са њом.';
$ec_lang['lpn_gjnet_note_z']='Ове тачке наводе трећу координату, која није увезена.';
$ec_lang['lpn_gjnet_note_default_elev']='Ови чворови не наводе коту и имају подразумевану коту, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_elev']='Није изабрано поље за коту, па сваки чвор има подразумевану коту, {value}, а аутоматске дужине не укључују разлику у коти.';
$ec_lang['lpn_gjnet_note_default_demand']='Ови чворови не наводе основну потрошњу и имају подразумевану основну потрошњу, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_demand']='Није изабрано поље за основну потрошњу, па сваки чвор има подразумевану основну потрошњу, {value}.';
$ec_lang['lpn_gjnet_note_default_diameter']='Ове цеви не наводе пречник и имају подразумевани пречник, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_diameter']='Није изабрано поље за пречник, па свака цев има подразумевани пречник, {value}.';
$ec_lang['lpn_gjnet_note_default_roughness']='Ове цеви не наводе храпавост и имају подразумевану храпавост, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_roughness']='Није изабрано поље за храпавост, па свака цев има подразумевану храпавост, {value}.';
$ec_lang['lpn_gjnet_note_default_k']='Ове цеви не наводе коефицијент локалног (минорног) губитка, па свака има 0, као у EPANET датотеци која га не наводи.';
$ec_lang['lpn_gjnet_note_unmapped_k']='Није изабрано поље за коефицијент локалног (минорног) губитка, па свака цев има 0, као у EPANET датотеци која га не наводи.';
$ec_lang['lpn_gjnet_note_default_tank']='Ови тенкови имају подразумеване дубине воде и пречник тенка.';
$ec_lang['lpn_gjnet_note_length_auto']='Ове цеви не наводе дужину. Свака дужина се израчунава из линије (Аутоматски).';
$ec_lang['lpn_gjnet_note_unmapped_length']='Није изабрано поље за дужину, па се дужина сваке цеви израчунава из линије (Аутоматски).';
$ec_lang['lpn_gjnet_note_value_unread']='Ове вредности нису бројеви или нису препознате и нису коришћене.';
$ec_lang['lpn_gjnet_note_field_skipped']='Ова поља нису увезена, како је изабрано.';
$ec_lang['lpn_gjnet_note_field_custom']='Ова поља су увезена као прилагођена својства.';
$ec_lang['lpn_gjnet_note_results']='Резултати у датотеци нису увезени. Поново се добијају командом Израчунај.';
$ec_lang['lpn_gjnet_note_demand_rows']='Ови чворови су имали више од једног реда потрошње. GeoJSON датотека садржи само први, који је увезен.';
$ec_lang['lpn_gjnet_note_pipe_type']='Ове цеви наводе тип цеви приказан у загради, чију дефиницију GeoJSON датотека не садржи. Тип цеви није увезен; пречник и храпавост наведени у датотеци јесу.';
$ec_lang['lpn_gjnet_note_pattern_conflict']='Ови обрасци су наведени са различитим множиоцима на различитим објектима. Коришћен је први.';
$ec_lang['lpn_gjnet_note_end_off_node']='Линија сваке од ових веза не почиње нити се завршава на њеном чвору. Коришћен је положај чвора.';
$ec_lang['lpn_gjnet_note_not_held']='GeoJSON датотека не садржи контроле, правила, подешавања времена, Текстове, EPANET опције, нити библиотеке типова цеви, фитинга и кривих ефикасности, па ништа од тога није увезено.';
$ec_lang['lpn_geojson_import_done']='Из {file} је увезено Фигура: {n}.';
$ec_lang['lpn_geojson_import_done_one']='Из {file} је увезена једна Фигура.';
$ec_lang['lpn_geojson_import_renamed']='Имена објеката која се не могу користити као ID Фигура: {n}. Свака од тих Фигура је добила други ID и задржава име објекта: {list}.';
$ec_lang['lpn_geojson_import_renamed_one']='Једно име објекта не може се користити као ID Фигуре. Фигура је добила други ID и задржава име објекта: {list}.';
$ec_lang['lpn_geojson_import_skipped']='Нису увезени објекти ({n}): {list}.';
$ec_lang['lpn_geojson_import_skipped_one']='Није увезен један објекат: {list}.';
$ec_lang['lpn_geojson_import_why_network']='елемент мреже';
$ec_lang['lpn_geojson_import_why_geometry']='није тачка, линија ни полигон';
$ec_lang['lpn_geojson_import_why_position']='положај није исправна географска ширина и дужина';
$ec_lang['lpn_geojson_import_holes']='Нису увезене рупе полигона ({n}). Фигура има једну границу.';
$ec_lang['lpn_geojson_import_holes_one']='Није увезена једна рупа полигона. Фигура има једну границу.';
$ec_lang['lpn_geojson_import_parts']='Вишеделни објекти ({n}) увезени су као по једна Фигура за сваки део.';
$ec_lang['lpn_geojson_import_parts_one']='Један вишеделни објекат увезен је као по једна Фигура за сваки део.';
$ec_lang['lpn_geojson_import_local']='GeoJSON положаји су географска ширина и дужина, а овај пројекат нема место на Земљи у које се могу претворити. Прво га геореференцирајте преко Мапа, Мапа света, Прикачи, а затим поново увезите.';
$ec_lang['lpn_geojson_import_unreadable']='{file} није GeoJSON датотека: {detail}';
$ec_lang['lpn_file_import_dxf']='DXF датотека…';
$ec_lang['lpn_file_import_dxf_tip']='Прочитајте тачке, линије и полилиније из ASCII DXF датотеке у овај пројекат као Фигуре, са именом сваког слоја задржаним као својство. Остали ентитети се броје и наводе, али се не увозе. Координате се читају као X и Y овог пројекта, без претварања.';
$ec_lang['lpn_file_import_shp']='Shapefile датотека…';
$ec_lang['lpn_file_import_shp_tip']='Прочитајте тачке, линије и полигоне из ESRI shapefile-а у овај пројекат као Фигуре, са колонама атрибута задржаним као својства. Изаберите или .zip, или .shp заједно са његовим .shx, .dbf и .prj (држите Ctrl или Shift да изаберете више датотека). Координате у координатном систему различитом од система пројекта се претварају, а обавештење то наводи.';
$ec_lang['lpn_dxf_import_skipped']='Нису увезени ентитети ({n}): {list}.';
$ec_lang['lpn_dxf_import_skipped_one']='Није увезен један ентитет: {list}.';
$ec_lang['lpn_dxf_import_inblocks']='у дефиницијама блокова';
$ec_lang['lpn_dxf_import_bulge']='Полилиније са лучним сегментима ({n}) увезене су као прави сегменти између својих тачака прегиба.';
$ec_lang['lpn_dxf_import_bulge_one']='Једна полилинија има лучне сегменте, који су увезени као прави сегменти између њених тачака прегиба.';
$ec_lang['lpn_dxf_import_units']='Цртеж наводи своје јединице као {theirs}, а овај пројекат користи {ours}. Бројеви нису промењени.';
$ec_lang['lpn_dxf_import_refuse_geo']='DXF цртеж је планаран, а овај пројекат је у географској ширини и дужини, па координате из {file} у њему немају место. Користите Конвертуј као… да копирате пројекат у координатни систем, а затим поново увезите.';
$ec_lang['lpn_dxf_import_unreadable']='{file} није ASCII DXF датотека.';
$ec_lang['lpn_dxf_import_binary']='{file} је бинарни DXF. Сачувајте га из свог CAD програма као ASCII DXF, а затим поново увезите.';
$ec_lang['lpn_shapes_import_frame']='Координате су прочитане као {frame}, без претварања.';
$ec_lang['lpn_shapes_frame_xy']='X и Y овог пројекта';
$ec_lang['lpn_shapes_frame_latlon']='географска ширина и дужина';
$ec_lang['lpn_shp_import_skipped']='Нису увезени записи ({n}), јер се њихов тип геометрије не чита: {list}.';
$ec_lang['lpn_shp_import_skipped_one']='Није увезен један запис, јер се његов тип геометрије не чита: {list}.';
$ec_lang['lpn_shp_import_attrs']='Колоне атрибута задржане као својства сваке Фигуре: {list}.';
$ec_lang['lpn_shp_import_noprj']='Нема .prj датотеке, па су координате прочитане као {frame}, без претварања.';
$ec_lang['lpn_shp_import_prj_same']='.prj наводи {crs}, координатни систем овог пројекта, па координате нису промењене.';
$ec_lang['lpn_shp_import_converted']='Координате су географска ширина и дужина. Претворене су у {crs} трансформацијом коју користи мапа.';
$ec_lang['lpn_shp_import_prj_other']='.prj наводи {theirs}. Овај пројекат не наводи координатни систем, па су координате прочитане као {frame}, без претварања.';
$ec_lang['lpn_shp_import_refuse_local']='{file} је у географској ширини и дужини, а овај пројекат нема место на Земљи у које се могу претворити. Прво га геореференцирајте преко Мапа, Мапа света, Прикачи, а затим поново увезите.';
$ec_lang['lpn_shp_import_refuse_crs']='{file} наводи {theirs}, а овај пројекат је у {ours}. Ништа није увезено и ништа није претворено.';
$ec_lang['lpn_shp_import_refuse_range']='{file} нема .prj датотеку, а његове координате нису географске ширине и дужине, па се не могу поставити у овај пројекат.';
$ec_lang['lpn_shp_import_noshp']='{file} не садржи .shp датотеку. Изаберите или .zip shapefile-а, или .shp заједно са његовим .shx, .dbf и .prj (држите Ctrl или Shift да изаберете више датотека).';
$ec_lang['lpn_shp_import_manyshp']='{file} садржи више од једног shapefile-а. Увезите их један по један.';
$ec_lang['lpn_shp_import_unreadable']='{file} није shapefile који ова страница може да прочита: {detail}';
$ec_lang['lpn_shp_import_pick_hint']='Shapefile је више датотека. Изаберите .shp заједно са његовим .shx, .dbf и .prj (држите Ctrl или Shift да изаберете више датотека), или изаберите .zip.';
$ec_lang['lpn_shp_import_webmerc_ask']='{file} нема .prj датотеку, а његови бројеви нису географске ширине и дужине, али одговарају метрима Web Mercator (EPSG:3857), систему који користе QGIS и веб мапе. Увезите их као EPSG:3857 и претворите у систем овог пројекта?';
$ec_lang['lpn_shp_import_webmerc_ok']='Увези као EPSG:3857';
$ec_lang['lpn_shp_import_webmerc_far_ask']='{file} наводи {theirs}, а прочитане у том систему његове координате падају {km} km од овог пројекта. Прочитане као метри Web Mercator (EPSG:3857), систем који користе QGIS и веб мапе, падају тамо где је овај пројекат. Увезите их као EPSG:3857 и претворите у систем овог пројекта?';
$ec_lang['lpn_shp_import_reprojected']='Координате су претворене из {theirs} у {ours}.';
$ec_lang['lpn_shp_import_unplaced']='Записи чије координате овај пројекат не може да постави ({n}), на пример географска ширина изван границе мапе. Бројеви записа: {list}.';
$ec_lang['lpn_shp_import_unplaced_one']='Један запис има координате које овај пројекат не може да постави, на пример географску ширину изван границе мапе. Број записа: {list}.';
$ec_lang['lpn_shapes_import_none']='Из {file} ништа није увезено.';
$ec_lang['lpn_shp_import_convert_hint']='Користите Конвертуј као… да копирате пројекат у {theirs}, а затим поново увезите.';
$ec_lang['lpn_shp_import_damaged']='{file} је оштећен или прекинут, па ништа није увезено.';
$ec_lang['lpn_shp_import_deleted']='Нису увезени записи означени као обрисани у .dbf ({n}).';
$ec_lang['lpn_shp_import_deleted_one']='Један запис означен као обрисан у .dbf није увезен.';
$ec_lang['lpn_dxf_import_paperspace']='у простору папира';
$ec_lang['lpn_shapes_import_more']='и још {n}';
$ec_lang['lpn_survey_read_error']='Та датотека није могла да се прочита са вашег диска.';
$ec_lang['lpn_survey_cancelled']='Ништа није направљено и ништа није промењено.';
// What the project calls its two axes, for a sentence js/lpn-survey.js writes about a column. The
// page's own axisNames() answers this for a project that is open; these two are the fallback for a
// reading done before there is one, and they are the surveyor's own words rather than the map's.
// A column in a file that states no names of its own. Counted from 1, the way a spreadsheet does.
$ec_lang['lpn_survey_err_empty']='Та датотека нема ништа у себи.';
$ec_lang['lpn_survey_err_unreadable']='Та датотека није могла бити прочитана као списак снимљених тачака.';
$ec_lang['lpn_survey_err_ambiguous_coord']='Више од једне колоне у тој датотеци могло би бити {axis} ({detail}), а ова страница неће бирати између њих. Оставите само једну од њих названу као {axis} и покушајте поново.';
$ec_lang['lpn_survey_err_no_points']='Ниједан ред те датотеке није могао бити прочитан као снимљена тачка. Прочитаних редова: {detail}';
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
$ec_lang['lpn_survey_format_label']='Формат датотеке:';
$ec_lang['lpn_survey_format_internal']='наведено интерно';
$ec_lang['lpn_survey_create']='Направи чворове';
// Which of the two answered for THIS file, said out loud, so the reader can see that a header beat
// the chooser rather than taking it on trust.
$ec_lang['lpn_survey_note_header_unread']='Први ред је прескочен: не именује ниједну колону коју ова страница познаје.';
$ec_lang['lpn_survey_type_label']='Врста чвора:';
$ec_lang['lpn_survey_confirm_junction']='Пронађено {n} чвор(ова). Наставити?';
$ec_lang['lpn_survey_confirm_reservoir']='Пронађено {n} резервоар(а). Наставити?';
$ec_lang['lpn_survey_confirm_tank']='Пронађено {n} тенк(ова). Наставити?';
$ec_lang['lpn_survey_report_junction']='Увезено {n} чвор(ова), {m} са котом.';
$ec_lang['lpn_survey_report_reservoir']='Увезено {n} резервоар(а), {m} са котом.';
$ec_lang['lpn_survey_report_tank']='Увезено {n} тенк(ова), {m} са котом.';
$ec_lang['lpn_survey_report_clean']='Свака тачка из датотеке је пренета, и ништа није промењено на путу.';
$ec_lang['lpn_survey_report_notes']='Грешке и напомене увоза:';
$ec_lang['lpn_survey_sev_error']='грешка';
$ec_lang['lpn_survey_sev_warning']='упозорење';
$ec_lang['lpn_survey_note_line']='Ред {line}: {sev}: {code}: {text}';
$ec_lang['lpn_survey_note_row_short']='Премало колона за горе наведени формат датотеке.';
$ec_lang['lpn_survey_note_coord_missing']='Ћелија {axis} је празна.';
$ec_lang['lpn_survey_note_bad_coord']='{axis} се не чита као број.';
$ec_lang['lpn_survey_note_coord_range']='{axis} је изван опсега који овај пројекат дозвољава.';
$ec_lang['lpn_survey_note_bad_elev']='Ненумеричка кота. Увезено без коте.';
$ec_lang['lpn_survey_note_ambiguous_elev']='Више од једне колоне могло би бити кота, па ниједна од њих није прочитана.';
$ec_lang['lpn_survey_note_blank_rows']='Прескочени празни редови: {detail}.';
$ec_lang['lpn_survey_note_id_duplicate']='Име је већ коришћено раније у овој датотеци, додељено је ново име.';
$ec_lang['lpn_survey_note_id_taken']='Име је већ у пројекту, додељено је ново име.';
$ec_lang['lpn_survey_note_id_invalid']='Име не може да се користи овде, додељено је ново име.';
// Field codes (Task 771): the Description read as Carlson-style codes. See dev/survey-codes.md.
$ec_lang['lpn_survey_codes_toggle']='Читај опис као теренске шифре';
$ec_lang['lpn_survey_codes_tip']='Прочитајте прву реч сваког описа као шифру из табеле. Тачке са истом шифром линије спајају се у једну цев по редоследу у датотеци, а WL1 и WL2 су засебне линије. +0 започиње линију, -0 је завршава, а CLO је затвара. JPN иза којег следи назив тачке спаја се са том тачком (Carlson), а Civil 3D га записује као CPN.';
$ec_lang['lpn_survey_codes_col_code']='Шифра';
$ec_lang['lpn_survey_codes_col_type']='Врста елемента';
$ec_lang['lpn_survey_codes_add']='Додај шифру';
$ec_lang['lpn_survey_codes_remove']='Уклони шифру';
$ec_lang['lpn_survey_confirm_coded']='Пронађено: чворова потрошње {j}, резервоара {r}, тенкова {t} и цеви {p}. Наставити?';
$ec_lang['lpn_survey_report_coded']='Увезено: чворова потрошње {j}, резервоара {r}, тенкова {t} и цеви {p}, од чворова са котом {m}.';
$ec_lang['lpn_survey_note_code_unknown']='Шифра није у табели шифара, увезено као врста чвора изабрана изнад.';
$ec_lang['lpn_survey_note_code_two_nodes']='Више од једне шифре чвора, употребљена је прва.';
$ec_lang['lpn_survey_note_code_unread']='Није свака реч шифра коју ова страница чита, задржано у опису.';
$ec_lang['lpn_survey_note_vertex_text']='Није свака реч шифра коју ова страница чита, а тачка прегиба не чува опис.';
$ec_lang['lpn_survey_note_join_missing']='JPN или CPN именује тачку која није у овој датотеци или пројекту, цев за њу није нацртана.';
$ec_lang['lpn_survey_note_join_no_line']='JPN или CPN на тачки без шифре линије, цев за њу није нацртана.';
$ec_lang['lpn_survey_note_pipe_one_node']='Ова линија се враћа у исти чвор без иједног другог чвора између, цев за њу није нацртана.';
$ec_lang['lpn_survey_note_line_one_point']='Једина тачка на својој линији, из ње није нацртана цев.';
$ec_lang['lpn_survey_note_vertices']='Тачке које су постале тачке прегиба цеви: {detail}. Тачка прегиба не чува назив, коту ни опис.';
$ec_lang['lpn_survey_note_no_desc']='Теренске шифре су укључене, али ова датотека нема колону описа, па ниједна шифра није прочитана.';
$ec_lang['lpn_survey_note_ring_junction']='Ова тачка је постала чвор да би прстен могао да се затвори.';
$ec_lang['lpn_survey_note_pipe_zero_length']='Ова тачка је на истом месту као чвор пре ње, па цев између њих нема дужину.';
$ec_lang['lpn_survey_note_node_on_pipe']='Ова тачка лежи тачно на цеви са којом није спојена. Ако су повезане, додајте JPN да то кажете.';
$ec_lang['lpn_settings_demand_model']='Модел потрошње';
$ec_lang['lpn_settings_demand_model_tip']='Изаберите како чворови добијају проток. Вођен потрошњом (DDA) испоручује сваку потрошњу у целости, без обзира на притисак. Вођен притиском (PDA) испоручује мање од потрошње тамо где је притисак испод потребног притиска, а рачуна га само EPANET решавач.';
$ec_lang['lpn_settings_demand_model_dda']='Вођен потрошњом';
$ec_lang['lpn_settings_demand_model_pda']='Вођен притиском';
$ec_lang['lpn_settings_min_pressure']='Минимални притисак';
$ec_lang['lpn_settings_min_pressure_tip']='Унесите притисак на коме или испод кога чвор не добија проток. Користите јединицу притиска овог пројекта.';
$ec_lang['lpn_settings_req_pressure']='Потребан притисак';
$ec_lang['lpn_settings_req_pressure_tip']='Унесите притисак на коме или изнад кога чвор добија пуну потрошњу. Мора бити већи од минималног притиска. Користите јединицу притиска овог пројекта. Оставите празно да користите подразумеване вредности EPANET-а, у psi за америчке јединице протока, а иначе у метрима.';
$ec_lang['lpn_settings_pressure_exponent']='Експонент притиска';
$ec_lang['lpn_settings_pressure_exponent_tip']='Унесите експонент криве која расте од нултог протока при минималном притиску до пуне потрошње при потребном притиску.';
$ec_lang['lpn_result_delivered_demand']='Испоручена потрошња';
$ec_lang['lpn_result_delivered_demand_tip']='Проток који овај чвор заиста добија по моделу потрошње вођеном притиском. Мањи је од потрошње када је притисак испод потребног притиска.';
$ec_lang['lpn_result_demand_deficit']='Мањак потрошње';
$ec_lang['lpn_result_demand_deficit_tip']='Потрошња у овом чвору која није испоручена, јер је притисак испод потребног притиска.';
$ec_lang['lpn_pda_deficit_note']='Чворови који добијају мање од своје потрошње: {n}.';
$ec_lang['lpn_diag_pda_pressures']='Потребан притисак мора бити већи од минималног притиска. Промените један од њих у Подешавањима.';
$ec_lang['lpn_inp_drop_pressure_unit']='Ова датотека наводи јединицу притиска другачију од оне коју ова страница чита за њену јединицу протока, а то је psi за америчке јединице, а иначе метри. Сваки притисак у датотеци чита се на тај начин, па проверите подешавања вентила, емитере и границе вођене притиском које садржи. Ред је задржан и записује се назад.';

// Map > Screenshot (Tom, 2026-10-05): a snipping tool that re-draws the dragged map area larger than its screen size (3x unless the Screenshot box says otherwise).
$ec_lang['lpn_screenshot_menu']='Снимак екрана';
$ec_lang['lpn_screenshot_tip']='Снимите слику области мапе коју превучете, у већој резолуцији од екрана. Означите је цртањем, па је копирајте у извештај дугметом Копирај. Кликните без превлачења да снимите целу мапу.';
$ec_lang['lpn_screenshot_hint']='Превуците правоугаоник преко мапе или кликните за целу мапу. Esc отказује.';
$ec_lang['lpn_screenshot_copied']='Снимак екрана је копиран.';
$ec_lang['lpn_screenshot_saved']='Привремена меморија овде није доступна, па је снимак екрана преузет као PNG датотека.';
$ec_lang['lpn_screenshot_no_basemap']='Мапа улица или сателитски снимак нису могли да буду укључени.';
$ec_lang['lpn_screenshot_failed']='Снимак екрана није могао да се направи.';
$ec_lang['lpn_snip_hint_free']='Превуците око области коју исецате или кликните за целу мапу. Esc отказује.';
$ec_lang['lpn_snip_tip_rect']='Исеци правоугаоник (S)';
$ec_lang['lpn_snip_tip_free']='Исеци слободноручни облик (S)';
$ec_lang['lpn_snip_tip_mode']='Облик исечка';
$ec_lang['lpn_snip_tip_map']='Снимак екрана целе мапе';
$ec_lang['lpn_snip_tip_pen']='Оловка';
$ec_lang['lpn_snip_tip_eraser']='Гумица: кликните на потез да га уклоните (E)';
$ec_lang['lpn_snip_tip_undo']='Поништи (Ctrl+Z)';
$ec_lang['lpn_snip_tip_redo']='Понови (Ctrl+Y)';
$ec_lang['lpn_snip_tip_copy']='Копирај (Ctrl+C)';
$ec_lang['lpn_screenshot_scale_tip']='Величина слике као умножак области на екрану. Већа је оштрија и прави већу датотеку.';
$ec_lang['lpn_prop_label_unit']='{label} ({unit})';
$ec_lang['lpn_prop_label_symbol_unit']='{label}, {symbol} ({unit})';
$ec_lang['lpn_prop_label_symbol']='{label}, {symbol}';
$ec_lang['lpn_guide_page_open']='Отвори апликацију';
$ec_lang['lpn_guide_page_desc']='Кориснички приручник за {name}: по једна страница за свако поглавље, од мапе и Својстава до сценарија, анализе противпожарног протока и анализе критичности.';
$ec_lang['lpn_guide_page_what']='{name} је бесплатна веб апликација за моделирање водоводних дистрибутивних мрежа, проширење програма EPANET.';
$ec_lang['lpn_guide_page_missing']='Такво поглавље не постоји. Поглавља су наведена испод.';
$ec_lang['lpn_guide_text_demands_box']='Наводи категорије потрошње изабраног чвора, по једну у реду, са основном потрошњом и обрасцем потрошње сваке категорије. Дугме плус додаје категорију. Са више од једне категорије, Основна потрошња у Својствима је њихов збир и само се чита. Потрошачи груписани у чвору наведени су са својом потрошњом. У сценарију, измена је сопствена вредност, а Основа се не мења.';
$ec_lang['lpn_guide_scn_move_term']='Премештање или спајање између сценарија';
$ec_lang['lpn_guide_scn_move_def']='<p>Да бисте елементе преместили или спојили из једног сценарија у други, отворите њихову Табелу, помоћу контекстног менија десног клика изаберите <strong>Прикажи сценарије</strong>, а затим у сваком сценарију подесите прекидач <strong>Активно</strong> и <strong>Уклони сопствену вредност</strong> по потреби.</p>';
$ec_lang['lpn_guide_cmp_byasset_def']='<p>Испод табеле, <strong>Резултати по елементу</strong> наводе по један ред за сваки елемент врсте изабране у <strong>Врста елемента</strong>, са по једном колоном за сваки означени резултат у сваком сценарију, на пример притисак у сваком чвору у Основи, Максималном дану и Часовном врхунцу. Сценарио са укупним временом рада узима се у временском кораку на екрану, или у свом последњем кораку ако му се прорачун раније заврши, а сваки наслов показује прочитано време. Сценарио који се не може решити задржава празне колоне и напомену која каже зашто, а сценарио који није конвергирао означен је са (није конвергирао) у својим насловима. Копирај ставља табелу у привремену меморију као текст раздвојен табулаторима, спреман за лепљење у табеларни прорачун. <strong>Преузми CSV</strong> чува исту табелу као датотеку. Оба носе јединице у насловима и бројеве у целини, без заокруживања приказаног у оквиру. Знак протока показује само смер који је решавач претпоставио за цев; изван решавача је користан само да у овој табели покаже да ли је проток променио смер између сценарија.</p>';
$ec_lang['lpn_guide_ff_dur_def']='<p>Када пројекат има симулацију током продуженог периода, изаберите <strong>Пожар одређеног трајања</strong> под <strong>Испитивани извештајни корак</strong>. <strong>Потребан противпожарни проток</strong> се тада црпи на једном чвору изабраном на мапи, почев од времена у <strong>Пожар почиње у</strong> и у трајању <strong>Трајање пожара</strong>, оба као цели умношци временског корака образца. Цела симулација се покреће на копији мреже и упоређује са истом симулацијом без пожара. Сажетак наводи да ли чвор одржава вредност <strong>Резидуални притисак који треба одржати</strong> током пожара, најнижи притисак било где, да ли се неки тенк празни и да ли се систем опоравља после пожара. Једна табела даје најнижи ниво сваког тенка, а друга даје притисак на чвору пожара у сваком кораку извештавања.</p>';
$ec_lang['lpn_ex_valves_title']='Типови вентила, gpm (US)';
$ec_lang['lpn_ex_valves_desc']='Резервоар на врху брда храни чвориште преко PBV, а од њега се гранају PRV, PSV, FCV, TCV и GPV, сваки регулише у решеној мрежи. Галони у минути, са стопама и инчима.';
$ec_lang['lpn_ex_extension_si_title']='Проширење Johnson City, L/s (SI)';
$ec_lang['lpn_ex_extension_si_desc']='Модел проширења магистрале са сценаријима пробне калибрације. Постојећи систем је моделиран као резервоар и пумпа на основу испитивања протока хидранта, у Johnson City, Тексас. У њега је прикључена нова петља магистрале од 300 mm и 200 mm. Чвор противпожарног хидранта испоручује 95 L/s са 14 m резидуалног притиска. Литри у секунди, са метрима и милиметрима.';
$ec_lang['lpn_ex_extension_title']='Проширење Johnson City, gpm (US)';
$ec_lang['lpn_ex_extension_desc']='Модел проширења магистрале са сценаријима пробне калибрације. Постојећи систем је моделиран као резервоар и пумпа на основу испитивања протока хидранта, у Johnson City, Тексас. У њега је прикључена нова петља магистрале од 12 инча и 8 инча. Чвор противпожарног хидранта испоручује 1,500 gpm са 20 psi резидуалног притиска. Галони у минути, са стопама и инчима.';
$ec_lang['lpn_ex_well_si_title']='Бунар и тенк Munday, L/s (SI)';
$ec_lang['lpn_ex_well_si_desc']='Бунар, пумпа, неповратни вентил, петља и издигнути тенк, са 24-часовном симулацијом током продуженог периода и сценаријима за Максималан дан и Часовни врхунац, у Munday, Тексас. Чвор противпожарног хидранта испоручује 32 L/s са 14 m резидуалног притиска. Литри у секунди, са метрима и милиметрима.';
$ec_lang['lpn_ex_well_title']='Бунар и тенк Munday, gpm (US)';
$ec_lang['lpn_ex_well_desc']='Бунар, пумпа, неповратни вентил, петља и издигнути тенк, са 24-часовном симулацијом током продуженог периода и сценаријима за Максималан дан и Часовни врхунац, у Munday, Тексас. Чвор противпожарног хидранта испоручује 500 gpm са 20 psi резидуалног притиска. Галони у минути, са стопама и инчима.';
$ec_lang['lpn_result_status_cv']='CV';
$ec_lang['lpn_ovm_dot_clear_one']='Кликните да уклоните ову сопствену вредност.';
$ec_lang['lpn_ovm_dot_alt']='Ова сопствена вредност је сачувана у алтернативи „{alternative}“.';
$ec_lang['lpn_ovm_dot_alt_shared']='Ова сопствена вредност је сачувана у алтернативи „{alternative}“, коју користи и {list}, па њено уклањање или измена мења и њих.';
$ec_lang['lpn_ovm_dot_set_from']='Наслеђено од {name}. Кликните да то постане сопствена вредност у овом сценарију, са приказаном вредношћу.';
$ec_lang['lpn_morph_vertex']='Тачка прегиба';
$ec_lang['lpn_morph_vertex_base']='Чвор се може променити у тачку прегиба само у Основи, јер су прегиби цеви исти у сваком сценарију.';
$ec_lang['lpn_morph_vertex_base_ask']='Чвор се може променити у тачку прегиба само у Основи, јер су прегиби цеви исти у сваком сценарију. Прећи на Основу и променити?';
$ec_lang['lpn_morph_vertex_switch']='Пређи на Основу и промени';
$ec_lang['lpn_morph_vertex_type']='{id} није промењен у тачку прегиба: само чвор може постати тачка прегиба.';
$ec_lang['lpn_morph_vertex_links']='{id} није промењен у тачку прегиба: спаја {n} цеви, а тачка прегиба припада тачно једној цеви, па чвор мора спајати тачно две.';
$ec_lang['lpn_morph_vertex_kind']='{id} није промењен у тачку прегиба: на њега је повезана пумпа или вентил, а тачка прегиба припада само цеви.';
$ec_lang['lpn_morph_vertex_loop']='{id} није промењен у тачку прегиба: његове две цеви спајају исти други чвор, а једна цев не може почињати и завршавати на истом чвору.';
$ec_lang['lpn_morph_vertex_demand']='{id} није промењен у тачку прегиба: има потрошњу или коефицијент емитера, а тачка прегиба их нема. Прво их поставите на 0.';
$ec_lang['lpn_morph_vertex_customers']='{id} није промењен у тачку прегиба: на њега су повезани Потрошачи, а тачка прегиба их нема.';
$ec_lang['lpn_morph_vertex_text']='{id} није промењен у тачку прегиба: за њега је везан Текст.';
$ec_lang['lpn_morph_vertex_pipes']='{id} није промењен у тачку прегиба: његове две цеви се разликују по пречнику или храпавости, а једна цев не може имати обоје.';
$ec_lang['lpn_morph_vertex_own']='{id} није промењен у тачку прегиба: има сопствену коту, таг, опис или друге податке, а тачка прегиба их нема. Прво уклоните те податке.';
$ec_lang['lpn_morph_vertex_clear_both']='Уклонити коту {elev} и потрошње {demands} на {id}?';
$ec_lang['lpn_morph_vertex_clear_elev']='Уклонити коту {elev} на {id}?';
$ec_lang['lpn_morph_vertex_clear_demand']='Уклонити потрошње {demands} на {id}?';
$ec_lang['lpn_morph_vertex_clear_quality']='Уклонити почетни квалитет {quality} на {id}?';
$ec_lang['lpn_morph_vertex_clear_also']='Почетни квалитет {quality} се такође уклања.';
$ec_lang['lpn_morph_vertex_done']='Промењено {n} у тачке прегиба. На сваком су две цеви сада једна цев, која задржава ID и вредности прве од њих.';
$ec_lang['lpn_calc_hint']='Када је „Аутоматски израчунавај“ укључено, ова наредба није потребна.';
$ec_lang['lpn_calc_hint_mute']='Не приказуј ово поново';
$ec_lang['lpn_replace_selected_only']='Само изабрани елементи';
$ec_lang['lpn_dxf_note_headloss']='Формула губитка напора: {formula} ({code}). ROUGHNESS је коефицијент храпавости те формуле.';
$ec_lang['lpn_dxf_note_demand_multiplier']='Множилац потрошње: {n}.';
$ec_lang['lpn_dxf_sections_header']='EPANET одељци ове мреже: обрасци, контроле, правила, времена, опције и друга подешавања која блокови не могу да садрже. EPANET++ чита овај текст назад када се DXF увози. Можете померити овај текст или закључати његов слој; задржите га на слоју {layer}.';
$ec_lang['lpn_dxf_curve_points']='Тачке криве напора пумпе (проток, напор)';
$ec_lang['lpn_file_import_msx']='EPANET-MSX датотека…';
$ec_lang['lpn_file_import_msx_tip']='Прикачите EPANET-MSX датотеку (.msx) овом пројекту или прикажите ону која је већ прикачена. Чува се са пројектом, записује се назад непромењена и покреће је EPANET-MSX машина у симулацији током продуженог периода.';
$ec_lang['lpn_file_export_item_msx']='EPANET-MSX датотека…';
$ec_lang['lpn_file_export_msx_tip']='Преузмите прикачену EPANET-MSX датотеку тачно онаку каква је увезена.';
$ec_lang['lpn_msx_report_heading']='Прикачено {file}';
$ec_lang['lpn_msx_report_kept']='Ова EPANET-MSX датотека се чува са пројектом и записује се назад непромењена када се извози EPANET-MSX датотека. Квалитет воде је постављен на Више врста (EPANET-MSX) у Подешавања, Прорачун, Квалитет воде, па симулација током продуженог периода покреће сваку врсту у датотеци.';
$ec_lang['lpn_msx_report_species']='Врсте у датотеци: {list}.';
$ec_lang['lpn_msx_report_no_species']='У датотеци нису наведене никакве врсте.';
$ec_lang['lpn_msx_too_big']='{file} је превелика да би се чувала у меморији прегледача, па није прикачена.';
$ec_lang['lpn_msx_report_missing']='ID-ови у датотеци које ова мрежа нема: {ids}.';
$ec_lang['lpn_msx_not_msx']='{file} не изгледа као EPANET-MSX датотека: нема одељак [SPECIES].';
$ec_lang['lpn_msx_attached_heading']='Прикачена EPANET-MSX датотека: {file}';
$ec_lang['lpn_msx_removed']='{file} је уклоњена из овог пројекта.';
$ec_lang['lpn_quality_msx']='Више врста (EPANET-MSX)';
$ec_lang['lpn_quality_msx_species']='Врста';
$ec_lang['lpn_quality_msx_species_tip']='EPANET-MSX врста коју приказују боје на мапи, панел Табеле и панел Графикон. Свака врста у датотеци се рачуна у истом прорачуну, па промена овога не захтева нови прорачун. Вредности су у јединицама које декларише EPANET-MSX датотека: маса по литру за врсту у води, маса по јединици површине за врсту на зиду.';
$ec_lang['lpn_quality_msx_none']='Овом пројекту није прикачена ниједна EPANET-MSX датотека. Прикачите је преко Датотека, Увези, Мрежа, EPANET-MSX датотека.';
$ec_lang['lpn_result_msx_tip']='Вредност ове EPANET-MSX врсте, коју рачуна EPANET-MSX машина, у јединицама које декларише EPANET-MSX датотека. За везу је то просек дуж везе.';
$ec_lang['lpn_inpup_ask_title']='Увоз {file}';
$ec_lang['lpn_inpup_lead']='Изаберите где да се увезе ова EPANET датотека: у нов пројекат или у овај пројекат.\n\nПри увозу се елементи упарују по ID-у. Вредности се мењају на упареним елементима, елементи пронађени само у датотеци се додају, а елементи пронађени само у овом пројекту остају непромењени.';
$ec_lang['lpn_inpup_how']='У овом пројекту се елементи упарују по ID-у. Вредности се мењају на упареним елементима, елементи пронађени само у датотеци се додају, а елементи пронађени само у овом пројекту остају непромењени.';
$ec_lang['lpn_inpup_base_note']='Избор Основе не уклања сопствене вредности ниједног сценарија.';
$ec_lang['lpn_inpup_btn_new']='Нови пројекат';
$ec_lang['lpn_inpup_btn_project']='Овај пројекат, {project}';
$ec_lang['lpn_inpup_btn_scenario']='{scenario}, тренутно отворен';
$ec_lang['lpn_inpup_btn_newscn']='Нови сценарио, потомак од {parent}';
$ec_lang['lpn_inpup_newscn_name']='Назив, ако изаберете нови сценарио';
$ec_lang['lpn_inpup_new_scn']='Направљен је сценарио {scenario}, дете од {parent}, и отворен је.';
$ec_lang['lpn_inpup_btn_newscn_basic']='Нови сценарио';
$ec_lang['lpn_inpup_new_scn_basic']='Направљен је сценарио {scenario} и отворен је.';
$ec_lang['lpn_inpup_new_none']='Ниједан сценарио није направљен.';
$ec_lang['lpn_survey_where_title']='Увоз снимљених тачака';
$ec_lang['lpn_survey_where_lead']='Свака тачка постаје чвор. Изаберите где иду чворови.';
$ec_lang['lpn_survey_where_note']='У сценарију су чворови неактивни у Основи и активни само ту. Избор Основе додаје их у Основу, па их сваки сценарио наслеђује.';
$ec_lang['lpn_inpup_title']='Ажурирање из EPANET датотеке';
$ec_lang['lpn_gjup_lead']='Изаберите где да се увезе ова GeoJSON датотека: у нов пројекат или у овај пројекат.\n\nПри увозу се елементи упарују по ID-у. Вредности се мењају на упареним елементима, елементи пронађени само у датотеци се додају, а елементи пронађени само у овом пројекту остају непромењени.';
$ec_lang['lpn_gjup_title']='Ажурирање из GeoJSON датотеке';
$ec_lang['lpn_gjup_h_notes']='Напомене о увозу';
$ec_lang['lpn_inpup_heading']='Увезено {file} у {scenario} пројекта {project}';
$ec_lang['lpn_inpup_counts']='Промењене вредности ({n}), на елементима ({m}). Додати елементи ({a}). Задржани елементи којих нема у датотеци ({k}).';
$ec_lang['lpn_inpup_undo']='Поништи враћа све то у једном кораку.';
$ec_lang['lpn_inpup_nothing']='Свака вредност у датотеци која одговара неком елементу овде већ је иста у {scenario}.';
$ec_lang['lpn_inpup_status']='Увезено {file} у {scenario} пројекта {project}. Промењене вредности ({n}). Додати елементи ({a}).';
$ec_lang['lpn_inpup_h_changed']='Промењене вредности';
$ec_lang['lpn_inpup_row']='{id}, {property}: {old} у {new}';
$ec_lang['lpn_inpup_more']='још {n}';
$ec_lang['lpn_inpup_blank']='празно';
$ec_lang['lpn_inpup_h_added']='Додати елементи';
$ec_lang['lpn_inpup_h_kept']='Задржано, није у датотеци';
$ec_lang['lpn_inpup_h_na']='Није примењено';
$ec_lang['lpn_inpup_na_general']='Датотека садржи и {items}. Они нису примењени.';
$ec_lang['lpn_inpup_na_type']='Датотека наводи другу врсту за ове елементе, па ниједна њихова вредност није промењена: {ids}';
$ec_lang['lpn_inpup_na_owned']='Тип цеви наводи неке вредности ових цеви, па те вредности нису промењене: {ids}';
$ec_lang['lpn_inpup_na_roughness']='Храпавост није примењена, јер овај пројекат користи формулу Darcy-Weisbach, а храпавост се у том случају не упоређује.';
$ec_lang['lpn_inpup_na_geo']='Елементи само у датотеци ({n}) нису додати, јер датотека и овај пројекат користе различите координатне системе.';
$ec_lang['lpn_inpup_na_refs']='Ови додати елементи упућују на образац или криву које овај пројекат нема, па је упућивање изостављено: {ids}';
$ec_lang['lpn_inpup_na_msx']='.msx датотека изабрана уз ову датотеку није прочитана. Да бисте је прикачили овом пројекту, изаберите је саму.';
$ec_lang['lpn_inpup_refused_heading']='Ништа није промењено у {project}.';
$ec_lang['lpn_inpup_refused_lead']='Јединице датотеке се разликују од јединица овог пројекта, а ова страница не претвара бројеве у датотеци. Увезите датотеку као нови пројекат или отворите пројекат који користи исте јединице.';
$ec_lang['lpn_inpup_unit_row']='{family}: датотека користи {file}, а овај пројекат користи {project}.';
$ec_lang['lpn_inpup_method_row']='Формула губитка напора: датотека користи {file}, а овај пројекат користи {project}.';
$ec_lang['lpn_inpup_refused_lead_formula']='Формула губитка напора у датотеци разликује се од формуле овог пројекта, а ова страница не претвара вредности храпавости. Увезите датотеку као нови пројекат или отворите пројекат који користи исту формулу.';
$ec_lang['lpn_inpup_refused_lead_both']='Јединице и формула губитка напора у датотеци разликују се од оних у овом пројекту, а ова страница не претвара бројеве у датотеци. Увезите датотеку као нови пројекат или отворите пројекат који користи исте јединице и формулу.';
$ec_lang['lpn_inpup_failed']='Ажурирање је прекинуто пре завршетка, па ништа у {project} није промењено. Увезите датотеку као нови пројекат да бисте је отворили. Разлог: {reason}';
$ec_lang['lpn_inpup_i_positions']='положаји постојећих елемената';
$ec_lang['lpn_inpup_i_connections']='везе између елемената';
$ec_lang['lpn_inpup_i_descriptions']='описи';
$ec_lang['lpn_inpup_i_patterns']='обрасци';
$ec_lang['lpn_inpup_i_curves']='криве';
$ec_lang['lpn_inpup_i_controls']='контроле';
$ec_lang['lpn_inpup_i_rules']='правила';
$ec_lang['lpn_inpup_i_options']='опције';
$ec_lang['lpn_roughness_method_note']='⚠ Цеви са храпавошћу изван уобичајеног опсега за {method}: {n}. Вредности су непромењене и можда су уписане за другу методу трења.';
$ec_lang['lpn_field_cv_tip']='Ова цев пропушта воду само од свог почетног чвора ка крајњем чвору, као неповратни вентил. Ако би се проток обрнуо, цев се затвара док поново не може да тече унапред. EPANET ово стање назива CV.';
$ec_lang['lpn_theme_hc']='Висок контраст';
$ec_lang['lpn_theme_amber']='Ћилибар';
$ec_lang['lpn_theme_green']='Зелена';
$ec_lang['lpn_theme_platinum']='Платина';
$ec_lang['lpn_theme_rounded']='Заобљена';
$ec_lang['lpn_theme_desktop']='Радна површина';
$ec_lang['lpn_theme_newspaper']='Новине';
$ec_lang['lpn_theme_arcade']='Аркада';
$ec_lang['lpn_theme_space']='Свемир';
$ec_lang['lpn_theme_prairie']='Прерија';
$ec_lang['lpn_ovl_clear_same']='Уклони сопствене вредности једнаке наслеђеним';
$ec_lang['lpn_ovl_clear_same_ask']='Уклонити сопствене вредности сценарија {name} које су једнаке наслеђеној вредности (укупно {n})? Свака вредност остаје каква јесте и поново се наслеђује. Поништи ово враћа.';
$ec_lang['lpn_settings_held_item']='{setting}: {restores}';
$ec_lang['lpn_ovm_restores']='Уклањање враћа {value}, {source}.';
$ec_lang['lpn_settings_held_from']='вредност у {parent}';
$ec_lang['lpn_settings_held_default']='подразумевану вредност';
$ec_lang['lpn_settings_held_none']='нема текста';
$ec_lang['lpn_dem_scenario']='Коте уписане овде су сопствене вредности у сценарију {scenario}.';
$ec_lang['lpn_dem_base']='Коте уписане овде иду у Основу, па их наслеђује сваки сценарио који није заменио коту.';
$ec_lang['lpn_settings_grp_size']='Величина';
$ec_lang['lpn_settings_grp_angle']='Угао';
$ec_lang['lpn_settings_grp_zoom']='Зум';
$ec_lang['lpn_settings_grp_positions']='Положаји';
$ec_lang['lpn_settings_grp_thematic']='Тематски';
$ec_lang['lpn_time_run_unbalanced']='Временски кораци без равнотеже ({n}).';
$ec_lang['lpn_time_run_warnings']='Упозорења ({n}).';
$ec_lang['lpn_time_run_see_report']='Погледајте {report}.';
$ec_lang['lpn_scncmp_progress']='Решавање сценарија {done} од {total}…';
$ec_lang['lpn_scncmp_stopped']='Заустављено после {done} од {total} сценарија. Резултати испод су они који су већ завршени.';
$ec_lang['lpn_scnres_title']='Резултати по елементу';
$ec_lang['lpn_scnres_col']='{quantity} ({unit}), {scenario}';
$ec_lang['lpn_scnres_none']='Означите бар један резултат за приказ.';
$ec_lang['lpn_scnres_empty']='Овај пројекат нема ниједан од ових елемената.';
$ec_lang['lpn_scnres_time_note']='Сценарио са укупним временом рада чита се у временском кораку на екрану, {time}, или у свом последњем кораку ако му се прорачун раније заврши. Сваки наслов показује прочитано време.';
$ec_lang['lpn_scnres_at_time']='({time})';
$ec_lang['lpn_scnres_steady']='(устаљено стање)';
$ec_lang['lpn_scnres_not_converged']='(није конвергирао)';
$ec_lang['lpn_scnres_not_converged_note']='Колона означена са {mark} приказује последње резултате до којих је решавач дошао пре него што је стао без конвергенције.';
$ec_lang['lpn_scnres_failed']='{scenario} није могао да се реши, па су његове колоне празне. {why}';
$ec_lang['lpn_scnres_flow_tip']='Знак протока је интерни знак смера решавача. Нема употребу изван решавача, осим да овде покаже да ли је проток променио смер између сценарија.';
$ec_lang['lpn_scnres_stale']='Прерачунавање је искључено, па су резултати на мапи и у панелу Табеле из ранијег решавања. Колоне за {scenario} овде су решене из тренутних улазних вредности и могу се разликовати од њих.';
$ec_lang['lpn_report_copy_html']='Копирај HTML';
$ec_lang['lpn_demand_cats']='Потрошња: категорије';
$ec_lang['lpn_demand_total_tip']='Збир основних потрошњи свих категорија потрошње у овом чвору. Да бисте променили категорију, отворите оквир Потрошња: категорије.';
$ec_lang['lpn_when']='Испитивани извештајни корак';
$ec_lang['lpn_when_now']='Извештајни корак на екрану';
$ec_lang['lpn_when_hour']='Изабрани извештајни корак';
$ec_lang['lpn_when_minp']='Извештајни корак најнижег притиска';
$ec_lang['lpn_when_all']='Сваки извештајни корак, најгори случај';
$ec_lang['lpn_when_step']='Извештајни корак';
$ec_lang['lpn_when_run']='Цео прорачун';
$ec_lang['lpn_dur_option']='Пожар одређеног трајања';
$ec_lang['lpn_dur_start']='Пожар почиње у';
$ec_lang['lpn_dur_junction']='Чвор пожара';
$ec_lang['lpn_dur_junction_none']='Ниједан није изабран. Изаберите један чвор на мапи.';
$ec_lang['lpn_dur_junction_many']='Изабрано је више чворова. Изаберите један чвор на мапи.';
$ec_lang['lpn_dur_length']='Трајање пожара';
$ec_lang['lpn_dur_length_tip']='Сати и минути, на пример 2:00. Противпожарни проток је Потребан противпожарни проток, који се црпи на једном чвору изабраном на мапи од почетног времена толико дуго. Цела симулација током продуженог периода покреће се на копији мреже и упоређује са истим прорачуном без пожара. Почетак и трајање морају бити цели умношци временског корака образца. Сматра се да се систем опоравио када у последњем извештајном кораку ниједан чвор не одступа више од око 0.14 psi (1 kPa), а ниједан тенк више од око 0.3 ft (0.1 m) од прорачуна без пожара.';
$ec_lang['lpn_dur_no_junction']='Изаберите један чвор за пожар.';
$ec_lang['lpn_dur_bad_time']='Почетак и трајање морају бити цели умношци временског корака образца, {step}, а пожар мора почети унутар прорачуна.';
$ec_lang['lpn_dur_head']='Противпожарни проток од {flow} на чвору {id}, од {start} до {end}.';
$ec_lang['lpn_dur_holds']='✓ Чвор {id} одржава најмање {pressure} током пожара, изнад резидуалног притиска од {residual}, у {time}.';
$ec_lang['lpn_dur_shortfall']='⚠ Само {delivered} од противпожарног протока {flow} се испоручује на чвору {id}, у {time}, па резидуални притисак није провера тог пожара.';
$ec_lang['lpn_dur_fails']='⚠ Чвор {id} пада на {pressure} током пожара, испод резидуалног притиска од {residual}, у {time}.';
$ec_lang['lpn_dur_lowest']='Најнижи притисак било где је {pressure}, на чвору {id}, у {time}.';
$ec_lang['lpn_dur_no_empty']='✓ Ниједан тенк се не празни.';
$ec_lang['lpn_dur_empties']='⚠ Тенк {id} се празни у {time}. Притисци од тог корака надаље се не читају.';
$ec_lang['lpn_dur_recovers']='✓ Систем се опоравља после пожара: у {time}, последњем извештајном кораку, ниједан чвор се не разликује од прорачуна без пожара за више од {pressure}, а ниједан тенк за више од {level}.';
$ec_lang['lpn_dur_not_back_tank']='⚠ У {time}, последњем извештајном кораку, тенк {id} није вратио ниво који има без пожара. Разлика је {level}, према дозвољеном одступању од {tolerance}.';
$ec_lang['lpn_dur_not_back_junction']='⚠ У {time}, последњем извештајном кораку, чвор {id} није вратио притисак који има без пожара. Разлика је {pressure}, према дозвољеном одступању од {tolerance}.';
$ec_lang['lpn_dur_recovery_to_end']='Пожар траје до краја прорачуна, па се опоравак после њега не процењује.';
$ec_lang['lpn_dur_recovery_cut']='Прорачун је стао пре краја, па се опоравак после пожара не процењује.';
$ec_lang['lpn_dur_col_pressure']='Притисак на чвору пожара';
$ec_lang['lpn_dur_col_nofire']='Притисак без пожара';
$ec_lang['lpn_dur_col_low']='Најнижи достигнути ниво';
$ec_lang['lpn_col_level']='Ниво';
$ec_lang['lpn_dur_col_margin']='Изнад најниже дубине воде';
$ec_lang['lpn_dur_col_drop']='Пад од почетка';
$ec_lang['lpn_dur_col_end']='Ниво на крају';
$ec_lang['lpn_dur_col_end_nofire']='Ниво на крају без пожара';
$ec_lang['lpn_crit_col_hours']='Сати испод минимума';
$ec_lang['lpn_crit_col_stopped']='Прорачун стао у';
$ec_lang['lpn_crit_col_empty']='Тенк се празни';
$ec_lang['lpn_ds_run_note']='Процењено током целог прорачуна, у сваком извештајном кораку.';
$ec_lang['lpn_ds_limit_at']='Ограничавајући извештајни корак: {time}.';
$ec_lang['lpn_ds_empties_at']='⚠ При размери потрошње од {m}, тенк се празни у {time}.';
$ec_lang['lpn_ds_lowest_at_time']='При размери потрошње од {m}, најнижи притисак је {pressure}, на чвору {id}, у {time}.';
$ec_lang['lpn_crit_run_note']='Сваки испад је симулиран током целог прорачуна ({n} извештајних корака).';
$ec_lang['lpn_ff_working_steps']='Рад у току: извештајни корак {step} од {steps}, чвор {done} од {total}.';
$ec_lang['lpn_ff_col_hour']='Корак најмањег протока';
$ec_lang['lpn_ds_col_hour']='Корак најнижег притиска';
$ec_lang['lpn_ff_no_steps']='Тенк се празни у {time}, пре него што је први извештајни корак могао да се испита, па ниједан корак није испитан.';
$ec_lang['lpn_ff_tank_empties']='Тенк се празни у {time}; кораци од тада надаље нису испитани.';
$ec_lang['lpn_crit_col_lowest_tip']='Чита се само пре него што се тенк испразни. После тог корака чворови остављени без извора дају бесмислене притиске; колона Тенк се празни даје корак.';
$ec_lang['lpn_crit_empty_note']='Најнижи притисци се читају пре него што се тенк испразни. Чворови испод минимума укључују чворове остављене без извора од тог корака надаље.';
$ec_lang['lpn_ff_at_step']='Испитано у извештајном кораку {time}.';
$ec_lang['lpn_ff_at_minp']='Испитано у {time}, извештајном кораку са најнижим притиском међу испитиваним чворовима.';
$ec_lang['lpn_ff_at_all']='Најгоре од {n} извештајних корака. Сваки ред приказује корак са најмањим расположивим протоком за тај чвор.';
$ec_lang['lpn_ff_col_more']='Колико осталих';
$ec_lang['lpn_crit_col_unserved_peak']='Највећа непокривена потрошња';
$ec_lang['lpn_file_import_dxfnet']='DXF датотека…';
$ec_lang['lpn_file_import_dxfnet_tip']='Направите нови пројекат из DXF датотеке коју је извезла ова страница. Блокови и полилиније на слојевима који почињу са C-WATR-MODL- читају се са својим атрибутима. Све остало на цртежу је наведено и не чита се.';
$ec_lang['lpn_dxfnet_note_layer_foreign']='Ови слојеви не почињу са {prefix}, па ништа на њима није прочитано.';
$ec_lang['lpn_dxfnet_note_layer_unknown']='Ови називи слојева почињу са {prefix}, али иза њих не следи шифра елемента коју ова страница записује (NODE, LINK, RESV, TANK, PUMP, VALV или CUST) и затим алтернатива, па ништа на њима није прочитано.';
$ec_lang['lpn_dxfnet_note_alternative']='Ови слојеви припадају другој алтернативи од {alt}, оне која је прочитана, па ништа на њима није прочитано.';
$ec_lang['lpn_dxfnet_note_alt_read']='Цртеж нема алтернативу BASE. Прочитана је алтернатива {alt}.';
$ec_lang['lpn_dxfnet_note_curve_differs']='Ове пумпе наводе ID криве који друга пумпа користи са другачијим тачкама. Прва крива је задржана.';
$ec_lang['lpn_dxfnet_note_shapes']='Ови слојеви садрже Фигуре, које овај увоз не чита. За њих користите Увези, Фигуре, DXF датотека.';
$ec_lang['lpn_dxfnet_note_entity_unread']='Ови ентитети нису врста коју овај увоз чита на њиховом слоју и нису увезени.';
$ec_lang['lpn_dxfnet_note_paper_space']='Ентитети у простору папира нису прочитани: {n}.';
$ec_lang['lpn_dxfnet_note_tag_unknown']='Ове ознаке атрибута нису оне које ова страница записује за њихов блок, и њихове вредности нису увезене.';
$ec_lang['lpn_dxfnet_note_block_unknown']='Ови блокови нису блок који ова страница записује за њихов слој и нису увезени.';
$ec_lang['lpn_dxfnet_note_bad_id']='Ови елементи имају ID који је празан, дужи од 31 знака или садржи размак, тачку са зарезом или наводник, и нису увезени.';
$ec_lang['lpn_dxfnet_note_dup_id']='Ове ID-ове наводи више од једног елемента исте врсте. Увезен је само први.';
$ec_lang['lpn_dxfnet_note_no_position']='Ови блокови немају употребљив положај и нису увезени.';
$ec_lang['lpn_dxfnet_note_link_no_block']='Ове полилиније немају блок на својој средини који би навео ID и својства везе, и нису увезене.';
$ec_lang['lpn_dxfnet_note_block_no_line']='Ови блокови веза немају полилинију кроз своју средину и нису увезени.';
$ec_lang['lpn_dxfnet_note_line_no_block']='Ови прикључци завршавају тамо где нема блока потрошача и нису увезени.';
$ec_lang['lpn_dxfnet_note_end_ambiguous']='Ове везе имају крај где два чвора леже на истој тачки, па се не може одредити на коме чвору веза завршава, и нису увезене.';
$ec_lang['lpn_dxfnet_note_end_no_node']='Ове везе имају крај где нема чвора и нису увезене.';
$ec_lang['lpn_dxfnet_note_end_loop']='Ове везе почињу и завршавају на истом чвору и нису увезене.';
$ec_lang['lpn_dxfnet_note_pump_no_curve']='Ове пумпе не наводе криву напора, па Израчунај неће дати првобитне резултате док се свакој не зада крива.';
$ec_lang['lpn_dxfnet_note_crs_unknown']='Датотека read-me наводи координатни систем који ова страница не познаје, па је цртеж отворен као мрежа, без места на мапи.';
$ec_lang['lpn_dxfnet_note_method']='Формула губитка напора није у датотеци, па је претпостављена Hazen-Williams. Вредности храпавости су прочитане као Hazen-Williams C.';
$ec_lang['lpn_dxfnet_note_geo_export']='Овај цртеж је извезен из пројекта са географском ширином и дужином. Отвара се у {crs}, у метрима, на истом месту на мапи.';
$ec_lang['lpn_dxfnet_note_sections_read']='EPANET одељци уграђени у цртеж су прочитани: {sections}.';
$ec_lang['lpn_dxfnet_note_sections_unread']='EPANET одељци уграђени у цртеж нису могли да се прочитају као EPANET датотека, па ниједан није увезен.';
$ec_lang['lpn_dxfnet_count_nodes']='{n} чворова, резервоара и тенкова.';
$ec_lang['lpn_dxfnet_count_links']='{n} цеви, пумпи и вентила.';
$ec_lang['lpn_dxfnet_count_customers']='{n} потрошача.';
$ec_lang['lpn_dxfnet_held_custom']='прилагођена својства';
$ec_lang['lpn_dxfnet_held_text']='Текстови на мапи и ручно постављени положаји ознака';
$ec_lang['lpn_dxfnet_note_unit_unknown']='Цртеж наводи ове јединице, које ова страница не познаје. За њих су задржане јединице које су у употреби.';
$ec_lang['lpn_dxfnet_note_coord_unit']='Цртеж наводи своје координате у {coord} и своје дужине у {length}. Координате су прочитане као {length}.';
$ec_lang['lpn_dxfnet_note_customer_loose']='Прикључци ових потрошача не почињу на цеви нити на чвору. Потрошачи су постављени без везе.';
$ec_lang['lpn_dxfnet_note_not_held']='DXF датотека не садржи ово, па ништа од тога није увезено:';
$ec_lang['lpn_dxfnet_none']='Из {file} ништа није увезено. Нема блокова на слојевима који почињу са {prefix} које ова страница може да прочита.';
$ec_lang['lpn_dxfnet_report_lead']='Шта није прочитано и свака измена направљена током увоза наведени су испод, са слојем, блоком или ID-ом о коме је реч:';
$ec_lang['lpn_shapes_every_scenario']='Фигуре се појављују у сваком сценарију.';
$ec_lang['lpn_shapes_this_scenario']='Фигуре се појављују само у сценарију {scenario}.';
$ec_lang['lpn_library_import_every_scenario']='Сваки сценарио их може користити.';
$ec_lang['lpn_menu_back']='Назад';
$ec_lang['lpn_diag_valve_conflict']='Ови регулациони вентили су међусобно спојени на начин који EPANET не дозвољава, на пример два вентила за смањење притиска у серији. Уметните кратку цев између њих:';
$ec_lang['lpn_diag_gpv_curve_order']='Криве губитка напора ових вентила опште намене не могу се прочитати: сваки проток мора бити већи од претходног, а крива са једном тачком захтева проток већи од нуле:';
$ec_lang['lpn_gpv_one_point_note']='⚠ Ови вентили опште намене имају криву губитка напора са само једном тачком, па је њихов губитак напора узет као пропорционалан протоку, кроз ту тачку: {ids}';
$ec_lang['lpn_gis_title']='Позадински слојеви са ГИС сервера';
$ec_lang['lpn_gis_unlocatable']='Позадински слојеви захтевају пројекат који је постављен на Земљу.';
$ec_lang['lpn_gis_kind']='Врста сервера';
$ec_lang['lpn_gis_kind_xyz']='URL плочица';
$ec_lang['lpn_gis_kind_wms']='WMS';
$ec_lang['lpn_gis_kind_arcgis']='ArcGIS REST (MapServer)';
$ec_lang['lpn_gis_url']='Адреса сервера';
$ec_lang['lpn_gis_wms_layers']='Називи WMS слојева (раздвојени зарезом)';
$ec_lang['lpn_gis_add']='Додај слој';
$ec_lang['lpn_gis_menu']='Додај слој…';
$ec_lang['lpn_gis_draw']='Прикажи';
$ec_lang['lpn_gis_opacity']='Непровидност';
$ec_lang['lpn_gis_note']='Додавање слоја шаље област на екрану и вашу IP адресу серверу који наведете. Отварање пројекта који садржи слој шаље их поново.';
$ec_lang['lpn_gis_err_address']='Адреса сервера мора почињати са https://.';
$ec_lang['lpn_gis_err_template']='URL плочице мора садржати {z}, {x} и {y}.';
$ec_lang['lpn_gis_err_layers']='Унесите бар један назив WMS слоја.';
$ec_lang['lpn_gis_err_mapserver']='ArcGIS адреса мора завршавати са /MapServer.';
$ec_lang['lpn_gis_unreachable']='није доступан';
$ec_lang['lpn_gis_failed']='{host} није вратио слику мапе. Његов слој није нацртан.';
$ec_lang['lpn_screenshot_no_gis']='Позадински слој са ГИС сервера није могао да буде укључен.';
$ec_lang['lpn_export_holds_scenario']='Садржи само сценарио {scenario}.';
$ec_lang['lpn_export_holds_base']='Садржи само сценарио Основа.';
$ec_lang['lpn_geojson_results_other']='Резултати нису укључени, јер резултати на екрану припадају сценарију {scenario}.';
$ec_lang['lpn_survey_added_scenario']='Чворови су додати у {scenario}. У Основи су неактивни.';
$ec_lang['lpn_pane_pasted_scenario']='Ове вредности су сопствене вредности у сценарију {scenario}.';
$ec_lang['lpn_pane_pasted_overrides']='Нове сопствене вредности ({n}).';
$ec_lang['lpn_run_of_scenario']='Резултати сценарија {scenario}.';
$ec_lang['lpn_calib_scenario']='Упоређено са резултатима сценарија {scenario}.';
$ec_lang['lpn_export_leaves_alternatives']='Алтернативе сачуване у овом пројекту нису у датотеци.';
$ec_lang['lpn_export_confirm_title']='Извоз {format}';
$ec_lang['lpn_noscn_lead']='Овај пројекат има {n} сценарија, али {format} нема сценарије нити алтернативе.';
$ec_lang['lpn_noscn_fmt_inp']='EPANET датотека';
$ec_lang['lpn_noscn_fmt_geojson']='GeoJSON датотека';
$ec_lang['lpn_noscn_fmt_dxf']='DXF датотека';
$ec_lang['lpn_export_goes_scenario']='Извоз сценарија „{scenario}“ под јединственим именом датотеке.';
$ec_lang['lpn_export_goes_base']='Извоз сценарија Основа.';
$ec_lang['lpn_export_receipt_heading']='Извезено {file} из {scenario} пројекта {project}.';
$ec_lang['lpn_export_receipt_note']='Ово је извоз, а не чување: овај пројекат није повезан са датотеком.';
$ec_lang['lpn_dxf_exported_geo_tail']='Њене координате су {crs}, у метрима, а не географска ширина и дужина.';
$ec_lang['lpn_field_auto_length']='Аутоматска дужина';
$ec_lang['lpn_edit_pipetypes']='Уреди типове…';
$ec_lang['lpn_edit_fittings']='Уреди фитинге…';
$ec_lang['lpn_edit_curves']='Уреди криве…';
$ec_lang['lpn_field_tank_level_short']='Почетна дубина';
$ec_lang['lpn_field_tank_minlevel_short']='Најмања дубина';
$ec_lang['lpn_field_tank_maxlevel_short']='Највећа дубина';
$ec_lang['lpn_field_active_short']='Активно';
$ec_lang['lpn_field_cv_short']='Неповратни вентил';
$ec_lang['lpn_field_km_short_tip']='Коефицијент локалног (минорног) губитка, k: напор изгубљен на фитинзима и кривинама дуж цеви, као умножак брзинске висине.';
$ec_lang['lpn_field_km_fittings_tip']='Коефицијент локалног (минорног) губитка, k: збир коефицијената листе фитинга изабране изнад. Изаберите „Није изабран ниједан списак фитинга“ да бисте уписали вредност.';
$ec_lang['lpn_field_valve_km_short_tip']='Коефицијент локалног (минорног) губитка, k: губитак кроз тело вентила када је потпуно отворен, као умножак брзинске висине, поред сваког губитка од подешавања вентила. Користите 0 да га занемарите.';
$ec_lang['lpn_reaction_bulk_pipe_tip']='Коефицијент реакције у води: брзина реакције у маси воде у овој цеви (видите EPANET помоћ). Негативан број разгражује хемикалију, а позитиван је повећава. Празно значи да се користи коефицијент постављен за целу мрежу у Подешавања, Прорачун, Квалитет воде.';
$ec_lang['lpn_reaction_wall_pipe_tip']='Коефицијент реакције на зиду: брзина реакције на зиду ове цеви (видите EPANET помоћ). Негативан број разгражује хемикалију. Празно значи да се користи коефицијент постављен за целу мрежу у Подешавања, Прорачун, Квалитет воде.';
$ec_lang['lpn_reaction_tank_short_tip']='Коефицијент реакције: брзина реакције у води која се налази у овом тенку, у 1/дан. Негативан број разгражује хемикалију, а позитиван је повећава. Празно значи да се користи коефицијент реакције у води постављен за целу мрежу у Подешавања, Прорачун, Квалитет воде.';
$ec_lang['lpn_field_tank_level_short_tip']='Почетна дубина: дубина воде у тенку на почетку прорачуна, мерена навише од дна тенка.';
$ec_lang['lpn_field_tank_minlevel_short_tip']='Најмања дубина: најнижа дозвољена дубина воде у тенку, мерена навише од дна тенка.';
$ec_lang['lpn_field_tank_maxlevel_short_tip']='Највећа дубина: највиша дозвољена дубина воде у тенку, мерена навише од дна тенка.';
$ec_lang['lpn_field_auto_length_tip']='Аутоматска дужина: када је означено, дужина се мери дуж нагиба: дуж нацртане линије, уз успон или пад између кота два краја, и прати цртеж када се чвор помери или се промени кота краја. Уклоните ознаку да бисте уписали сопствену дужину.';
$ec_lang['u_millifeet']='милистопа';
$ec_lang['lpn_pane_paste_text_no_words']='Ред {row}: новом Тексту је потребан садржај.';
$ec_lang['lpn_field_tank_minvol']='Најмања запремина';
$ec_lang['lpn_field_tank_minvol_tip']='Запремина воде у тенку при његовој најмањој дубини, у јединици запремине, за тенк са закошеним или заобљеним дном; 0 користи пречник тенка и најмању дубину, а крива запремине је замењује.';
$ec_lang['lpn_field_tank_overflow']='Може да прелије';
$ec_lang['lpn_field_tank_overflow_tip']='Изаберите Да да би пун тенк преливао оно што не може да прими, па цев која улази у њега остаје отворена. Изаберите Не да би се цев која улази у пун тенк затворила. Ову поставку користи само симулација током продуженог периода.';
$ec_lang['lpn_popup_boxtitle_of']='Својства: {asset}';
$ec_lang['lpn_ovm_push_ask']='Померити ову сопствену вредност навише на {target}?';
$ec_lang['lpn_ovm_push_others']=' Сценарији који је наслеђују ({n}) ће се променити.';
$ec_lang['lpn_ovm_push_ask_cur']='Померити ову сопствену вредност навише? Тренутна вредност у {target}: {old}.';
$ec_lang['lpn_ovm_push_tip']='Помери ову сопствену вредност навише';
$ec_lang['lpn_export_table_scn_keeps']='Када је изабрано Све, датотека садржи по један лист за сваки сценарио. Родитељски сценарији, алтернативе и наслеђивање нису у датотеци.';
$ec_lang['lpn_contour_follows']='Користи подешавања пројекта „{link}”.';
$ec_lang['lpn_contour_none_note']='Нема шта да се прикаже: „Обој чворове према” је постављено на „Без боје”.';
$ec_lang['lpn_file_export_item_wtg']='.wtg датотека…';
$ec_lang['lpn_file_export_wtg_tip']='Преузмите ову мрежу као .wtg пројекат: .wtg датотеку и њену .wtg.sqlite базу података, заједно у једној .zip датотеци.';
$ec_lang['lpn_wtg_export_lost_lead']='Овај извоз још не уписује следеће:';
$ec_lang['lpn_wtg_export_lost_quality']='Квалитет воде: анализа, реакције, извори и мешање у тенковима.';
$ec_lang['lpn_wtg_export_lost_energy_price']='Образац цене енергије који пројекат не дефинише.';
$ec_lang['lpn_wtg_export_lost_rules']='Контроле засноване на правилима које нису уписане (правила {ids}).';
$ec_lang['lpn_wtg_export_lost_controls_pressure']='Контроле према притиску у чвору или другом услову (везе {ids}). Свака је уписана као фиксна времена на часовнику у којима је EPANET прорачун отворио или затворио везу.';
$ec_lang['lpn_wtg_export_lost_tank_mixing']='Модел мешања у тенку (тенкови {ids}). Тенкови су уписани као потпуно измешани.';
$ec_lang['lpn_wtg_export_lost_positions']='Стварни положаји на мапи. Елементи су постављени у стопама у једној размери, па цртеж задржава облик, али не и локацију.';
$ec_lang['lpn_wtg_export_lost_demand_multiplier']='Множилац потрошње {value}, као подешавање. Свака потрошња је уписана већ помножена њиме.';
$ec_lang['lpn_wtg_export_lost_demand_model']='Модел потрошње {value} (прорачун вођен притиском). Није уписан, па прорачун користи потрошње како су наведене.';
$ec_lang['lpn_wtg_export_lost_texts']='Текст на мапи.';
$ec_lang['lpn_wtg_export_lost_backdrop']='Позадинска слика.';
$ec_lang['lpn_wtg_export_t_layout']='Шаблон извоза не одговара структури датотека које овај извоз уписује.';
$ec_lang['lpn_wtg_export_t_gpv_curve']='Вентил {id} нема криву губитка напора у овом пројекту.';
$ec_lang['lpn_wtg_export_t_vol_range']='Крива запремине тенка {id} не покрива опсег дубине воде у тенку.';
$ec_lang['lpn_wtg_export_t_head_pattern']='Резервоар {id} наводи образац напора који овај пројекат не дефинише.';
$ec_lang['lpn_wtg_export_t_vol_missing']='Тенк {id} наводи криву запремине коју овај пројекат не дефинише.';
$ec_lang['lpn_wtg_export_t_asset_kind']='Елемент {id} је врсте коју овај извоз не уписује.';
$ec_lang['lpn_wtg_export_t_offline']='Извозу је први пут потребна веза са овим сајтом да би учитао шаблон, механизам базе података и EPANET механизам. Проверите везу и покушајте поново.';
$ec_lang['lpn_wtg_export_t_integrity']='Датотеке нису прошле проверу интегритета након уписивања, па нису понуђене за преузимање.';
$ec_lang['lpn_wtg_export_no_empty']='Овај пројекат нема чворова, па нема шта да се извезе.';
$ec_lang['lpn_wtg_export_no_units']='Ова мрежа не може да се упише: њена јединица протока је {unit}, а уписује се само gpm.';
$ec_lang['lpn_wtg_export_no_headloss']='Ова мрежа не може да се упише: уписује се само Hazen-Williamsова формула губитка напора, а овај пројекат користи {method}.';
$ec_lang['lpn_wtg_export_no_pump_curve']='Ова мрежа не може да се упише: пумпе {ids} немају криву напора са три тачке или једном тачком. Пумпа са задатом снагом, или крива напора са другим бројем тачака, не уписује се.';
$ec_lang['lpn_wtg_export_refused']='Овај пројекат не може да се упише као .wtg пројекат: {detail}';
$ec_lang['lpn_wtg_export_working']='Уписује се .wtg пројекат…';
$ec_lang['lpn_wtg_export_failed']='.wtg пројекат није уписан: {detail}';
$ec_lang['lpn_wtg_export_exported']='Извезено {zip}, са {wtg} и {sqlite}.';
$ec_lang['lpn_wtg_export_extract']='Распакујте .zip датотеку у једну фасциклу, а затим отворите .wtg датотеку.';
$ec_lang['lpn_wtg_export_left_out']='Није уписано: {items}';
$ec_lang['lpn_inp_drop_dup_pattern']='Ови ID-ови образаца дефинисани су на више места у овој датотеци. EPANET надовезује касније умношке на први, па је сваки један образац, а ова страница га чита на исти начин. Сваки унос наводи редове у којима почињу његови умношци.';
$ec_lang['lpn_inp_drop_dup_curve']='Ови ID-ови кривих дефинисани су на више места у овој датотеци. EPANET надовезује касније тачке на прву, па је свака једна крива, а ова страница је чита на исти начин. Сваки унос наводи редове у којима почињу њене тачке.';
$ec_lang['lpn_inp_dup_pattern_entry']='Образац {id} (редови {lines})';
$ec_lang['lpn_inp_dup_curve_entry']='Крива {id} (редови {lines})';
$ec_lang['lpn_inp_dup_and']=' и ';
$ec_lang['lpn_inp_dup_comma']=', ';
$ec_lang['lpn_inp_drop_control_comments']='Ови коментари на крају редова контрола нису учитани, јер те контроле нису учитане. Свака контрола која је могла да се учита, учитана је.';
$ec_lang['lpn_inp_drop_quality_options']='Ова датотека наводи EPANET опције квалитета воде: опцију Quality, која одређује врсту анализе квалитета воде, и два подешавања која иду уз хемикалију, Diffusivity и Quality tolerance. Сва три су задржана и користе се. Старост воде, праћење извора и анализа хемикалије израчунавају се овде, а два подешавања за хемикалију користе се када се израчунава анализа хемикалије. Сва су уписана назад ако сачувате EPANET датотеку.';
$ec_lang['lpn_inpalt_lead']='Ова датотека мења вредности у категоријама испод. За сваку категорију изаберите алтернативу која прима њене вредности.';
$ec_lang['lpn_inpalt_base_note']='Сваки сценарио наслеђује основну алтернативу, па њен избор мења вредности у сваком сценарију.';
$ec_lang['lpn_inpalt_heading']='Алтернатива за {category}';
$ec_lang['lpn_inpalt_own']='Сопствена алтернатива сценарија {scenario}';
$ec_lang['lpn_inpalt_shared']='{alternative}, коју користе и {scenarios}';
$ec_lang['lpn_inpalt_more']='и остали ({n})';
$ec_lang['lpn_inpalt_new']='Нова алтернатива, подређена алтернативи {parent}';
$ec_lang['lpn_inpalt_name']='Назив нове алтернативе';
$ec_lang['lpn_inpalt_base']='Основна алтернатива';
$ec_lang['lpn_inpalt_receipt']='Алтернативе које су примиле вредности: {list}';
$ec_lang['lpn_inpalt_cancelled']='Ништа није промењено.';
$ec_lang['lpn_settings_row_contour_show']='Прикажи контурни приказ';
$ec_lang['lpn_settings_viscosity']='Вискозност';
$ec_lang['lpn_settings_viscosity_tip']='EPANET чита вредност изнад 0,001 као однос према вискозности воде на 20 степени Целзијуса, а вредност од 0,001 или мању као саму кинематичку вискозност, у ft²/s за америчке јединице протока и m²/s за SI јединице протока. Мења резултат само по методи Darcy-Weisbach.';
$ec_lang['lpn_settings_color_node_field_tip']='Поставља боје чворова према овом својству. Контурни приказ користи исто својство.';
$ec_lang['lpn_settings_color_ramp_node_tip']='Поставља боје чворова, контурног приказа и његовог кључа боја.';
$ec_lang['lpn_time_epanet_fallback']='EPANET решавач није могао да се учита, па је ову мрежу решио уграђени решавач.';
$ec_lang['lpn_time_epanet_fallback_why']='Ову мрежу је решио уграђени решавач, јер EPANET решавач није могао да се користи. {reason}';
$ec_lang['lpn_settings_solver']='Решавач';
$ec_lang['lpn_quality_diffusivity']='Дифузивност';
$ec_lang['lpn_quality_diffusivity_tip']='EPANET чита вредност изнад 0,0001 као однос према дифузивности хлора у води, а вредност од 0,0001 или мању као саму дифузивност, у ft²/s за америчке јединице протока и m²/s за SI јединице протока. Празно поље користи EPANET подразумевану вредност 1,0.';
$ec_lang['lpn_library_import_comments']='Редови коментара копирани са увезеним ставкама: {n}';
$ec_lang['lpn_library_import_comments_left']='Редови коментара изостављени јер је ставка испод сваког прескочена, или испод њих нема ничега: {n}';
$ec_lang['lpn_inp_export_flat_label_semicolon']='Текстови ({n}) у овом пројекту садрже тачку-запету, а EPANET сече Текст на првој тачки-запети. Сваки је у датотеци уписан у целини, а EPANET ће прочитати само део пре тачке-запете.';
$ec_lang['lpn_library_comment_add']='Додај коментар';
$ec_lang['lpn_library_comment']='Коментар';
$ec_lang['lpn_library_move_top']='Премести на врх';
$ec_lang['lpn_library_move_bottom']='Премести на дно';
$ec_lang['lpn_library_move_group']='Помери изабрану ставку';
$ec_lang['lpn_library_move_tip']='Помера изабрану ставку. Кликните ставку да је изаберете. Редослед се чува уз пројекат.';
$ec_lang['lpn_library_move_tip_controls']='Када две контроле истовремено мењају исту везу, примењује се контрола ближа дну списка.';
$ec_lang['lpn_library_move_tip_rules']='Када два правила траже супротне радње на истој вези, примењује се правило са већим бројем PRIORITY, а при једнаком PRIORITY примењује се правило ближе врху списка.';
$ec_lang['lpn_library_move_tip_none']='Редослед не мења прорачун.';
$ec_lang['lpn_guide_lib_order_none']='Редослед у списковима образаца, кривих, типова цеви и фитинга никада не мења прорачун.';
$ec_lang['lpn_engine_native_used']='Решено уграђеним решавачем.';
$ec_lang['lpn_engine_epanet_used']='Решено EPANET решавачем.';
$ec_lang['lpn_diag_rules_refused']='EPANET не прихвата ова правила. Клауза у сваком од њих није исправна за елемент на који се односи, или даје вредност која не може да се прочита. Исправите их или обришите:';
$ec_lang['lpn_diag_control_refused']='EPANET не прихвата контроле на овим везама, јер контрола не може да делује на неповратни вентил, нумеричко подешавање не може да контролише вентил опште намене, а подешавање цеви или пумпе не може бити негативно. Исправите или обришите контроле на:';
$ec_lang['lpn_diag_rule_step_refused']='Правила захтевају хидраулички временски корак од најмање 10 секунди. EPANET оцењује правила на једној десетини хидрауличког временског корака, у целим секундама, а резултат 0 не може да се покрене. Повећајте хидраулички временски корак или обришите правила.';
$ec_lang['lpn_diag_speed_pattern_refused']='Ове пумпе користе образац брзине који не постоји или садржи негативну вредност. Образац брзине мора да постоји и да садржи вредности од 0 или веће:';
$ec_lang['lpn_diag_tank_curve_refused']='Криве запремине ових тенкова не могу да се користе. Крива мора имати најмање две тачке, сваки ниво већи од претходног, и опсег који допире од најмањег до највећег нивоа тенка:';
$ec_lang['lpn_diag_tank_levels_refused']='Почетни ниво ових тенкова није између најмањег и највећег нивоа:';
$ec_lang['lpn_diag_quality_refused']='EPANET не прихвата овај унос квалитета воде: врсту извора, образац извора или модел мешања који не постоје, временски корак квалитета од 0 секунди (хидраулички временски корак испод 10 секунди без наведеног временског корака квалитета), или EPANET-MSX датотеку која не може да се прочита. Исправите:';
$ec_lang['lpn_diag_energy_refused']='EPANET не прихвата овај унос енергије: негативну цену или накнаду за потрошњу, ефикасност 0 или мању, образац цене који не постоји, или криву ефикасности чији се протоци не повећавају. Исправите:';
$ec_lang['lpn_diag_builtin_stopped']='Уграђени решавач је заустављен, па прорачун нема резултата. Да бисте ову мрежу покренули EPANET решавачем, промените подешавање у Подешавања, Прорачун, Решавач.';
$ec_lang['lpn_diag_builtin_stopped_at']='Уграђени решавач је заустављен у {time}, па прорачун нема резултата. Да бисте ову мрежу покренули EPANET решавачем, промените подешавање у Подешавања, Прорачун, Решавач.';
$ec_lang['lpn_diag_builtin_error']='Дошло је до грешке у уграђеном решавачу: {message}';
$ec_lang['lpn_velocity_warn']='⚠ Брзина у цеви {id} је {velocity} у {time}, изнад границе.';
$ec_lang['lpn_velocity_warn_steady']='⚠ Брзина у цеви {id} је {velocity}.';
$ec_lang['lpn_velocity_warn_more']='⚠ Остале цеви изнад {limit}: {n}.';
$ec_lang['lpn_settings_velocity_limit']='Граница упозорења о брзини';
$ec_lang['lpn_settings_velocity_limit_tip']='Брзина изнад које прорачун пријављује цев са највећом брзином и колико других цеви је такође прекорачује. Празно поље користи подразумевану вредност. Нула искључује упозорење.';
$ec_lang['lpn_diag_pda_pressure_gap']='EPANET не прихвата ова ограничења потрошње вођене притиском: Потребан притисак мора да премаши Минимални притисак за најмање {limit}.';
$ec_lang['u_gal']='gal';
$ec_lang['u_mgal']='MG';
$ec_lang['u_l']='L';
$ec_lang['u_megaliter']='ML';
$ec_lang['lpn_tool_add_virtual']='Виртуелна цев';
$ec_lang['lpn_tool_add_pumpplus']='Пумпа+';
$ec_lang['lpn_tool_add_pumpplus_tip']='Додајте пумпу, њен узводни и њен низводни чвор на једном месту. Одредите тачку на мапи, или одредите цев да бисте је поделили и поставили пумпу на месту прекида.';
$ec_lang['lpn_mode_add_pumpplus']='Режим: Додавање Пумпе+. Одредите тачку на мапи да бисте додали пумпу са њеним узводним и низводним чвором, или одредите цев да бисте је поделили и поставили пумпу на месту прекида. Притисните Escape или пређите у режим Избор да бисте стали.';
$ec_lang['lpn_tool_add_valveplus']='Вентил+';
$ec_lang['lpn_tool_add_valveplus_tip']='Додајте вентил, његов узводни и његов низводни чвор на једном месту. Одредите тачку на мапи, или одредите цев да бисте је поделили и поставили вентил на месту прекида.';
$ec_lang['lpn_mode_add_valveplus']='Режим: Додавање Вентила+. Одредите тачку на мапи да бисте додали вентил са његовим узводним и низводним чвором, или одредите цев да бисте је поделили и поставили вентил на месту прекида. Притисните Escape или пређите у режим Избор да бисте стали.';
$ec_lang['lpn_tool_add_well']='Бунар';
$ec_lang['lpn_tool_add_well_tip']='Додајте бунар: његов резервоар подземне воде, вентил снижења, чвор пумпе, пумпу и потисни чвор на једном месту. Одредите тачку на мапи, или одредите цев да бисте је поделили и поставили бунар на месту прекида. Опис и Таг бунара су они његовог потисног чвора, чвора који дели ID са бунаром.';
$ec_lang['lpn_mode_add_well']='Режим: Додавање Бунара. Одредите тачку на мапи да бисте додали бунар са његовим резервоаром подземне воде, вентилом снижења, чвором пумпе, пумпом и потисним чвором, или одредите цев да бисте је поделили и поставили бунар на месту прекида. Притисните Escape или пређите у режим Избор да бисте стали.';
$ec_lang['lpn_tool_add_welltank']='Бунар са тенком';
$ec_lang['lpn_tool_add_welltank_tip']='Додајте бунар са тенком: бунар, разводни чвор и тенк, сваки на тачки коју одредите, повезани цевима. Пумпом бунара може управљати ниво у тенку. Прво одредите бунар, на мапи или на цеви коју треба поделити, затим разводни чвор, па тенк. Опис и Таг бунара су они његовог потисног чвора, чвора који дели ID са бунаром.';
$ec_lang['lpn_mode_add_welltank']='Режим: Додавање Бунара са тенком. Одредите тачку на мапи за бунар, или одредите цев да бисте је поделили и поставили бунар на месту прекида. Затим одредите разводни чвор и тенк. Притисните Escape или пређите у режим Избор да бисте стали.';
$ec_lang['lpn_tool_add_welltankp']='Бунар са тенком под притиском';
$ec_lang['lpn_tool_add_welltankp_tip']='Додајте бунар са тенком под притиском: бунар, разводни чвор и мембрански тенк, сваки на тачки коју одредите, повезани цевима. Тенк стоји на тлу на коти бунара. Унесите притиске укључења и искључења пумпе, притисак празног тенка и запремину тенка. Бунар на основу Бојловог закона уписује криву запремине тенка, а управљање пумпом одређује из притисака.';
$ec_lang['lpn_mode_add_welltankp']='Режим: Додавање Бунара са тенком под притиском. Одредите тачку на мапи за бунар, или одредите цев да бисте је поделили и поставили бунар на месту прекида. Затим одредите разводни чвор и тенк. Притисните Escape или пређите у режим Избор да бисте стали.';
$ec_lang['lpn_welltankp_tank_prompt']='Сада одредите тенк под притиском: тачку на мапи. Притисните Escape да бисте стали само са бунаром и његовим разводним чвором.';
$ec_lang['lpn_welltankp_tank_refused']='Тенк под притиском се прави нов. Одредите тачку на мапи, а не постојећи тенк.';
$ec_lang['lpn_welltank_tee_prompt']='Сада одредите разводни чвор: чвор, тачку на цеви или саму тачку бунара. Притисните Escape да бисте стали само са бунаром.';
$ec_lang['lpn_welltank_tank_prompt']='Сада одредите тенк: тенк или тачку на мапи. Притисните Escape да бисте стали са бунаром и његовим разводним чвором.';
$ec_lang['lpn_welltank_tee_refused']='Разводни чвор мора бити чвор који није део другог склопа. Поново одредите разводни чвор.';
$ec_lang['lpn_welltank_tank_refused']='Тенк мора бити тенк који није део другог склопа. Поново одредите тенк.';
$ec_lang['lpn_field_well_static']='Кота статичког нивоа воде';
$ec_lang['lpn_field_well_static_tip']='Кота статичког нивоа воде, површине подземне воде при искљученој пумпи. Резервоар подземне воде и чвор пумпе налазе се на овој коти.';
$ec_lang['lpn_well_identity_tip']='Опис и Таг бунара су они његовог потисног чвора, чвора који дели ID са бунаром.';
$ec_lang['lpn_well_drawdown_valve']='Вентил снижења';
$ec_lang['lpn_well_drawdown_curve']='Крива снижења';
$ec_lang['lpn_well_drawdown_curve_tip']='Крива у оквиру Библиотеке која даје снижење испод коте статичког нивоа воде при сваком капацитету црпљења. То је крива губитка напора и садржи тачку 0, 0.';
$ec_lang['lpn_well_pump_curve_tip']='Крива у оквиру Библиотеке која даје напор који пумпа додаје при сваком протоку, подигнут од нивоа црпљења (кота статичког нивоа воде умањена за снижење). Више пумпи може користити исту криву, а њено мењање ту мења све њих.';
$ec_lang['lpn_assembly_explode_well_tip']='Раздвојите ово на његов резервоар, вентил снижења, чвор вентила/пумпе, пумпу и потисни чвор, који остају у мрежи као обични елементи.';
$ec_lang['lpn_assembly_explode_welltank_tip']='Раздвојите ово на његов резервоар, вентил снижења, чвор вентила/пумпе, пумпу, разводни/спојни чвор, виртуелну цев и тенк, који остају у мрежи као обични елементи.';
$ec_lang['lpn_tool_cycle_to']='Притисните поново да бисте прешли на {forms}.';
$ec_lang['lpn_assembly_up_head']='Узводни напор';
$ec_lang['lpn_assembly_down_head']='Низводни напор';
$ec_lang['lpn_assembly_explode']='Раздвоји';
$ec_lang['lpn_assembly_explode_tip']='Раздвојите ово на његова два чвора и пумпу, који остају у мрежи као обични елементи.';
$ec_lang['lpn_assembly_explode_valve_tip']='Раздвојите ово на његова два чвора и вентил, који остају у мрежи као обични елементи.';
$ec_lang['lpn_tool_add_virtual_tip']='Повежите два чвора виртуелном цеви, која нема дужину, запремину, брзину ни губитак напора. Изаберите почетни, а затим крајњи чвор.';
$ec_lang['lpn_mode_add_virtual']='Режим: Додавање виртуелне цеви. Изаберите почетни, а затим крајњи чвор да бисте их повезали цеви која нема дужину, запремину, брзину ни губитак напора. Одредите тачке на празном простору између да бисте савили линију, или притисните Escape да почнете изнова. Пређите у режим Избор да бисте мењали или померали елементе, ознаке и текстове.';
$ec_lang['lpn_field_virtual_tip']='Виртуелна цев има нулту дужину, запремину, време проласка, брзину и губитак напора. Доле наведени пречник, храпавост, локални губитак и дужина се не користе. Када се искључи, поново је обична цев.';
$ec_lang['lpn_field_virtual_length0']='Виртуелна цев (дужина = 0)';
$ec_lang['lpn_pane_pasted_by_id']='Ажурирани редови ({updated}). Редови додати у мрежу ({created}).';
$ec_lang['lpn_pane_pasted_by_id_skipped']='Ажурирани редови ({updated}). Редови додати у мрежу ({created}). Ћелије које нису промењене ({skipped}).';
$ec_lang['lpn_pane_paste_mix']='Редови у овом лепљењу ({n}). Редови чији је ID већ у табели ({old}): Налепи ће заменити вредности у тим редовима. Редови са новим ID ({new}): Налепи ће их додати на дно табеле. Кликните на Налепи да урадите оба. Кликните на Откажи да ништа не мењате.';
$ec_lang['lpn_pane_paste_cols_past']='Колоне иза краја табеле ({n}) нису налепљене.';
$ec_lang['lpn_pane_paste_rows_past']='Редови иза краја табеле ({n}) нису налепљени.';
$ec_lang['lpn_field_dem_follow']='Прати DEM';
$ec_lang['lpn_field_dem_follow_tip']='Када је означено, кота терена се ажурира из Mapbox DEM-а када се чвор постави или помери и сваки пут када се пројекат отвори. Уписивање коте искључује Прати DEM.';
$ec_lang['lpn_field_tank_initvol']='Почетна запремина';
$ec_lang['lpn_popup_pressure_tank']='Тенк под притиском {id}';
$ec_lang['lpn_guide_lib_cset_term']='Скупови контрола';
$ec_lang['lpn_guide_lib_cset_def']='<p>Контроле и правила пројекта чувају се у скуповима контрола. Сваки пројекат почиње са једним скупом, првим скупом. На врху <strong>Контроле</strong> и <strong>Правила</strong>, ред <strong>Скуп контрола</strong> бира скуп који се приказује и уређује. Кликните на <strong>Нови скуп</strong> за празан скуп, или на <strong>Копирај скуп</strong> за копију приказаног скупа, чиме се прави другачији режим рада. <strong>Преименуј скуп</strong> и <strong>Обриши скуп</strong> делују на приказани скуп. Први скуп се може преименовати, али не и обрисати.</p><p>Контрола укључења и искључења пумпе коју уписује <strong>Бунар</strong> припада мрежи, па важи у сваком скупу и наведена је, само за читање, у сваком од њих. Који скуп прорачун користи одређује подешавање <strong>Скуп контрола</strong> у <strong>Подешавања</strong>, <strong>Хидраулика</strong>. Сценарио може навести свој, као и свако подешавање, а <strong>Менаџер сопствених вредности</strong> га наводи. Сценарио који ниједан не наводи користи скуп сценарија од којег наслеђује, а Основа користи први скуп осим ако не наведе други. Брисање скупа уклања га из сваког сценарија који га је навео. Датотека .inp садржи један скуп контрола, па извоз уписује скуп који користи отворени сценарио, а увоз датотеке .inp ставља њене контроле у први скуп.</p>';
$ec_lang['lpn_guide_prop_virtual_term']='Виртуелне цеви';
$ec_lang['lpn_guide_prop_virtual_def']='<p>Виртуелна цев има нулту дужину, запремину, време проласка, брзину и губитак напора. Цев је виртуелна када је означена њена кућица <strong>Виртуелна цев</strong> или када је њена <strong>Дужина</strong> 0. <strong>Својства</strong> тада приказују <strong>Виртуелна цев (дужина = 0)</strong>. Уграђени решавач је третира као директну везу и пријављује њену брзину као 0. EPANET одбија цев дужине 0, па се EPANET-у и извезеној .inp датотеци даје замена дугачка 0,01 m, два пута шира од највеће обичне цеви у пројекту (1000 mm када је нема), са напоменом ;VIRTUAL: која је поново отвара овде као виртуелну цев. Обичан EPANET чита замену као кратку, широку цев.</p>';
$ec_lang['lpn_units_convert_q']='Конвертовати уносе из {old} у {new}?';
$ec_lang['lpn_units_keep']='Задржи';
$ec_lang['lpn_units_convert_note']='Конвертуј преписује сваки број у новој јединици, заокружен на задате Децимале; празно значи без заокруживања. Задржи оставља сваки број како је уписан и чита га у новој јединици. Поништи враћа конверзију.';
$ec_lang['lpn_units_convert_drawn']='Дужине цеви, пречници тенкова и коефицијент зида остају како су уписани, јер је цртеж у јединици Дужина. Дугме Задржи тумачи те бројеве у новој јединици. Да бисте их конвертовали заједно са цртежом, изаберите Датотека, Конвертуј као.';
$ec_lang['lpn_units_length_stayed']='Јединица Дужина је остала {unit}.';
$ec_lang['lpn_field_pump_power']='Снага пумпе';
$ec_lang['lpn_units_scn_settings']='Подешавања замењена у сценаријима';
$ec_lang['lpn_units_zero_warn']='⚠ Вредности које би биле конвертоване у 0: {n}.';
$ec_lang['lpn_morph_exploded']='Промена врсте је раздвојила {ids} на обичне елементе, као Раздвоји. Поништи то враћа.';
$ec_lang['lpn_assembly_exploded']='Раздвојен је {id} на обичне елементе. Поништи то враћа.';
$ec_lang['lpn_assembly_deleted']='Обрисан је {id} са {parts}. Поништи то враћа.';
$ec_lang['lpn_edit_reverse']='Промени смер';
$ec_lang['lpn_reverse_off_tip']='Прво изаберите цев, пумпу или вентил.';
$ec_lang['lpn_reverse_none']='Прво изаберите најмање једну цев, пумпу или вентил.';
$ec_lang['lpn_reverse_done']='Везе са промењеним смером: {n}.';
$ec_lang['lpn_reverse_cv']='Повратни вентили сада пропуштају проток у супротном смеру: {n}.';
$ec_lang['lpn_reverse_skipped']='Није промењено: {n} (део Пумпе+, Вентила+ или Бунара).';
$ec_lang['lpn_pick_chooser_label']='Овде изаберите један од елемената';
$ec_lang['lpn_paste_skip_pattern']='Није налепљено: {n} (образац није у овом пројекту).';
$ec_lang['lpn_pgraph_which']='Графикон ког поделемента?';
$ec_lang['lpn_wtg_export_lost_scenario']='Сценарио {ids} није уписан: {value}';
$ec_lang['lpn_wtg_export_scn_root']='он је сопствена Основа, а уписују се само потомци Основе.';
$ec_lang['lpn_wtg_export_scn_nested']='уписују се само потомци Основе.';
$ec_lang['lpn_wtg_export_scn_switching']='његове пумпе и контроле се укључују у другим временима него у Основи, а датотека наводи само распоред укључивања Основе.';
$ec_lang['lpn_wtg_export_scn_what_assets']='Додати или уклоњени елементи';
$ec_lang['lpn_wtg_export_scn_what_demand_rows']='Број потрошњи или образац потрошње';
$ec_lang['lpn_wtg_export_scn_what_pv_elev']='Кота на пумпи или вентилу';
$ec_lang['lpn_wtg_export_scn_what_file']='Подешавања пројекта';
$ec_lang['lpn_wtg_export_scn_what_other']='Остала својства';
$ec_lang['lpn_wtg_export_scn_unreadable']='његова мрежа није могла да се прочита.';
$ec_lang['lpn_wtg_export_scn_name']='његов назив већ користи сценарио или алтернатива у датотеци.';
$ec_lang['lpn_wtg_export_scn_layout']='датотека шаблона нема редова које би копирала, па нема где да се упише.';
$ec_lang['lpn_wtg_export_scn_unsupported']='разликује се од Основе у својствима која овај извоз не уписује: {value}.';
$ec_lang['lpn_wtg_export_scn_rule']='Сценарио се уписује само тамо где се од Основе разликује по пречнику цеви, храпавости цеви, коти чвора или потрошњи чвора.';
$ec_lang['lpn_wtg_export_scn_autolength']='он мења коту чвора, а са њом се мењају и дужине цеви које прате цртеж ({value}). Упишите те дужине да бисте уписали овај сценарио.';
$ec_lang['lpn_wtg_export_scn_what_auto_length']='Дужина цеви које прате цртеж';
$ec_lang['lpn_wtg_export_holds_children']='Садржи сценарио Основа и, као потомке Основе, сценарије ({n}): {scenarios}.';
$ec_lang['lpn_inp_drop_assembly']='Датотека групише ове пумпе са непостојећим чворовима, па група није враћена. Остали чворови и пумпе увезени су као обични елементи.';
$ec_lang['lpn_inp_drop_assembly_id']='Ове групе деле ID са другом групом, па нису враћене. Њихови чворови и везе увезени су као обични елементи.';
$ec_lang['lpn_inp_drop_assembly_kind']='Ове групе упућују на елемент који није врсте коју група захтева, као што је пумпа која није пумпа или тенк који није тенк, па нису враћене. Њихови чворови и везе задржани су као обични елементи.';
$ec_lang['lpn_inp_drop_assembly_malformed']='Ови редови ;ASSEMBLY нису у облику који ова страница записује, па из њих ниједна група није враћена.';
$ec_lang['lpn_inp_drop_well_tank']='Ово су бунари са једном тачком и тенком, облик који ова страница више не црта. Њихов резервоар, вентил снижења, пумпа, разводни чвор, виртуелна цев и тенк задржани су као обични елементи, а контроле њихових пумпи као обичне контроле.';
$ec_lang['lpn_inp_drop_missing_default_pattern']='Опција Pattern ове датотеке упућује на образац који датотека не дефинише. EPANET не примењује никакав образац на потрошњу која га не наводи, па су те потрошње константне, а ова страница ради исто.';
$ec_lang['lpn_settings_elev_source_follow']='Mapbox DEM, са Прати DEM';
$ec_lang['lpn_follow_kept']='Mapbox DEM није прочитан за ове чворове, који задржавају своју коту: {ids}.';
$ec_lang['lpn_follow_unavailable']='Прати DEM захтева географски пројекат и Mapbox DEM, који овде није доступан.';
$ec_lang['lpn_follow_opened']='Коте ажуриране из Mapbox DEM-а помоћу Прати DEM: {n}.';
$ec_lang['lpn_pane_paste_units_asis']='Заглавља са другачијим јединицама: {cols}. Бројеви су узети како су уписани, у јединицама овог пројекта.';
$ec_lang['lpn_pane_paste_refs_unknown']='Обрасци који нису у овом пројекту: {ids}. Те ћелије су остале непромењене.';
$ec_lang['lpn_settings_control_set']='Скуп контрола';
$ec_lang['lpn_settings_control_set_tip']='Контроле и правила које овај сценарио извршава. Скупови контрола се праве у Библиотекама, под Контроле.';
$ec_lang['lpn_ctlset_new']='Нови скуп';
$ec_lang['lpn_ctlset_new_tip']='Направите празан скуп контрола.';
$ec_lang['lpn_ctlset_new_prompt']='Назив новог скупа контрола.';
$ec_lang['lpn_ctlset_copy']='Копирај скуп';
$ec_lang['lpn_ctlset_copy_tip']='Направите копију приказаног скупа контрола, да бисте га мењали.';
$ec_lang['lpn_ctlset_copy_prompt']='Назив копије скупа контрола {name}.';
$ec_lang['lpn_ctlset_rename']='Преименуј скуп';
$ec_lang['lpn_ctlset_rename_tip']='Промените назив приказаног скупа контрола. Сценарији који га користе прате нови назив.';
$ec_lang['lpn_ctlset_rename_prompt']='Нови назив скупа контрола {name}.';
$ec_lang['lpn_ctlset_delete']='Обриши скуп';
$ec_lang['lpn_ctlset_delete_tip']='Обришите приказани скуп контрола, са његовим контролама и правилима.';
$ec_lang['lpn_ctlset_delete_first_tip']='Први скуп контрола се не може обрисати. Његов назив се може променити.';
$ec_lang['lpn_ctlset_delete_confirm']='Обрисати скуп контрола {name} и редове контрола и правила које садржи ({n})?';
$ec_lang['lpn_ctlset_delete_users']='Ови сценарији га наводе и уместо њега ће користити скуп који наслеђују: {list}.';
$ec_lang['lpn_ctlset_name_empty']='Скуп контрола мора имати назив.';
$ec_lang['lpn_ctlset_name_taken']='Скуп контрола под називом {name} већ постоји.';
$ec_lang['lpn_ctlset_import']='Остали скупови контрола';
$ec_lang['lpn_ctlset_import_renamed']='Преименовано, јер овај пројекат већ има скуп истог назива: {names}.';
$ec_lang['lpn_ctlset_runs_note']='Отворени сценарио користи {name}, а не приказани скуп.';
$ec_lang['lpn_ctlset_load_renamed']='Ови скупови контрола су делили назив са другим скупом, па су преименовани: {names}.';
$ec_lang['lpn_ctlset_missing']='⚠ Ниједан скуп контрола се не зове {name}. Извршени скуп је {used}.';
$ec_lang['lpn_ctlset_import_made']='Први скуп контрола у датотеци зове се {name}. Овај пројекат нема скуп тог назива, па је увезен као нов скуп.';
$ec_lang['lpn_field_pump_power_kw']='Снага (kW)';
$ec_lang['lpn_field_pump_power_hp']='Снага (hp)';
$ec_lang['lpn_field_pump_power_tip']='Стална снага коју пумпа предаје води при било ком протоку (EPANET-ово подешавање POWER за пумпу). Коњске снаге при америчким јединицама протока, иначе киловати. Пумпа наводи снагу или криву напора; уношење једне брише другу.';
$ec_lang['lpn_inp_drop_pump_power_invalid']='Ове пумпе наводе снагу која није број већи од нуле. EPANET одбија такву датотеку. Текст је задржан како је написан, а пумпе се одбијају при решавању мреже док не наведете снагу или криву напора.';
$ec_lang['lpn_diag_pump_power_invalid']='Снага ових пумпи није број већи од нуле. Наведите снагу већу од нуле или изаберите криву напора:';
$ec_lang['lpn_inp_drop_pump_power_curve']='Ове пумпе наводе и снагу и криву напора. Као у EPANET-у, задржана је она наведена последња, а друга је изостављена.';
$ec_lang['lpn_crit_nosupply']='Остављено без снабдевања';
$ec_lang['lpn_diag_well_no_curve']='Овим бунарима су потребне крива снижења и крива напора пумпе. Изаберите обе у оквиру Својства сваког бунара:';
$ec_lang['lpn_diag_well_levels']='Овим бунарима је потребан ниво укључења пумпе испод нивоа искључења, оба између најмање и највеће дубине тенка. Исправите их у оквиру Својства сваког бунара:';
$ec_lang['lpn_field_well_pump_on']='Пумпа се укључује испод';
$ec_lang['lpn_field_well_pump_on_tip']='Дубина тенка испод које се пумпа покреће. Оставите оба празна за без аутоматске контроле. Бунар ово и ниво искључења пумпе уписује као две контроле на пумпи, приказане у оквиру Библиотеке под Контроле.';
$ec_lang['lpn_field_well_pump_off']='Пумпа се искључује изнад';
$ec_lang['lpn_field_well_pump_off_tip']='Дубина тенка изнад које се пумпа зауставља. Мора бити већа од нивоа укључења пумпе, а оба морају лежати између најмање и највеће дубине тенка.';
$ec_lang['lpn_field_well_pt_on_tip']='Манометарски притисак испод кога се пумпа покреће. Чува се као висина притиска (ниво тенка) у контроли пумпе у оквиру Библиотеке под Контроле.';
$ec_lang['lpn_field_well_pt_off_tip']='Манометарски притисак изнад кога се пумпа зауставља. Мора бити већи од притиска укључења пумпе.';
$ec_lang['lpn_field_well_pt_empty']='Притисак празног тенка';
$ec_lang['lpn_field_well_pt_empty_tip']='Манометарски притисак ваздушног пуњења када тенк не садржи воду, претпритисак. Оставите празно за 2 psi испод притиска укључења пумпе.';
$ec_lang['lpn_field_well_pt_volume']='Укупна запремина тенка';
$ec_lang['lpn_field_well_pt_volume_tip']='Укупна запремина тенка, воде и ваздуха заједно. Почетна величина тенка је 20 галона (2,7 кубних стопа) или 76 литара (0,076 кубних метара), уобичајена величина за једну кућу. Бунар уписује криву запремине тенка из ове запремине, притисака и Бојловог закона, са атмосферским притиском узетим као 14,7 psi.';
$ec_lang['lpn_field_well_pt_on_head']='Висина притиска укључења пумпе';
$ec_lang['lpn_field_well_pt_off_head']='Висина притиска искључења пумпе';
$ec_lang['lpn_field_well_pt_head_tip']='Притисак укључења или искључења пумпе као висина воденог стуба. То је ниво тенка, који покреће контроле пумпе.';
$ec_lang['lpn_tank_associated']='Повезан са Бунаром {id}. Запремину и својства контроле мењајте тамо.';
$ec_lang['lpn_diag_demand_pattern_refused']='Ови чворови упућују на образац потрошње који не постоји. У оквиру Својства сваког од њих изаберите образац који је у Библиотеци или уклоните образац:';
