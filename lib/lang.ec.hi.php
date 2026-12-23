<?php

// हिन्दी — All missing text declarations will fall back to English.

$ec_lang['u_depthFrac']='भिन्न';
$ec_lang['u_depthPercent']='%';
$ec_lang['u_ft2']='ft^2';
$ec_lang['u_ft3ps']='cfs';
$ec_lang['u_ft']='ft';
$ec_lang['u_fth2o']='ft H2O';
$ec_lang['u_ftps']='ft/से';
$ec_lang['u_gpm']='gpm';
$ec_lang['u_gradePercent']='% चढ़ाव/आधार';
$ec_lang['u_grade']='चढ़ाव/आधार';
$ec_lang['u_in2']='वर्ग इंच';
$ec_lang['u_inh2o']='in H2O';
$ec_lang['u_in']='इंच';
$ec_lang['u_knpcm2']='kN/cm^2';
$ec_lang['u_knpm2']='kN/m^2';
$ec_lang['u_kpa']='kPa';
$ec_lang['u_lps']='ली/से';
$ec_lang['u_m2']='मी^2';
$ec_lang['u_m3ps']='मी^3/से';
$ec_lang['u_mgd']='MGD';
$ec_lang['u_imgd']='IMGD';
$ec_lang['u_afd']='ac-ft/d';
$ec_lang['u_lpm']='ली/मिनट';
$ec_lang['u_cmh']='मी^3/घंटा';
$ec_lang['u_cmd']='मी^3/दिन';
$ec_lang['u_mh2o']='मी जल';
$ec_lang['u_mld']='ML/दिन';
$ec_lang['u_m']='मी';
$ec_lang['u_mm2']='मिमी^2';
$ec_lang['u_mmh2o']='मिमी जल';
$ec_lang['u_mm']='मिमी';
$ec_lang['u_mps']='मी/से';
$ec_lang['u_npm2']='N/m^2';
$ec_lang['u_pa']='Pa';
$ec_lang['u_psf']='psf';
$ec_lang['u_psi']='psi';
$ec_lang['u_bar']='बार';
$ec_lang['u_kgfcm2']='किग्रा/सेमी²';
$ec_lang['u_s']='सेकंड';
$ec_lang['u_hr']='घंटा';
$ec_lang['u_day']='दिन';
$ec_lang['u_lph']='ली/घंटा';
$ec_lang['u_gph']='गैलन/घंटा';
$ec_lang['u_mmph']='मिमी/घंटा';
$ec_lang['u_inph']='इंच/घंटा';
$ec_lang['u_acft']='एकड़-फुट';
$ec_lang['u_ft3']='ft^3';
$ec_lang['u_m3']='मी^3';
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
$ec_lang['menu_brand']='HawsEDC कैलकुलेटर';
$ec_lang['menu_main_hydraulics']='जलगतिकी';
$ec_lang['menu_help']='सहायता';
$ec_lang['menu_libre']='मुक्त सॉफ़्टवेयर';
$ec_lang['template_welcome']='दरवाज़े पर अपने डर छोड़ें; यहाँ प्यार हमारी भाषा है। आप सब कुछ बर्बाद नहीं कर रहे। <a target="_blank" href="https://hawsedc.com/download.php">मुफ़्त HawsEDC AutoCAD टूल</a> भी आज़माएँ।';
$ec_lang['template_feedback']='क्या आप इस पृष्ठ की भाषा को बेहतर बना सकते हैं, या कुछ और सुझाव देना चाहेंगे? क्या आप मदद करना चाहते हैं या ऐसे उपकरण बनाना सीखना चाहते हैं? कृपया मुझसे संपर्क करें।';
$ec_lang['template_printable_title']='प्रिंट करने योग्य शीर्षक';
$ec_lang['template_printable_subtitle']='प्रिंट करने योग्य उप-शीर्षक';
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
$ec_lang['consent_body']='क्या हम इस ब्राउज़र में एक यादृच्छिक कोड सहेज सकते हैं, ताकि हम आपको दोबारा न गिनें? कोड उसी समय बना लिया जाता है, यह आपके या आपके डिवाइस के बारे में कुछ नहीं बताता, और आपके दर्ज किए गए किसी भी विवरण को दर्ज नहीं करता।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_time_run_tip']='इस नेटवर्क को हर हाइड्रॉलिक समय-चरण पर हल करें।';
$ec_lang['consent_accept']='अभी स्वीकार करें';
$ec_lang['consent_accept_all']='हमेशा के लिए स्वीकार करें';
$ec_lang['consent_decline']='हमेशा के लिए अस्वीकार करें';
$ec_lang['consent_current_granted']='आपने इसकी अनुमति दी है। यह ब्राउज़र एक यादृच्छिक कोड रखता है ताकि हम इसे गिन सकें।';
$ec_lang['consent_current_denied']='आपने इसे अस्वीकार किया है। लॉगिंग सीमित रखने के लिए हम कुछ भी संग्रहीत नहीं करते।';
$ec_lang['consent_region_label']='गिनती वाले कोड के बारे में आपकी पसंद।';
$ec_lang['consent_settings_link']='कुकी सेटिंग्स';
$ec_lang['privacy_link']='गोपनीयता सूचना';
$ec_lang['terms_link']='उपयोग की शर्तें';
$ec_lang['index_main_title']='मुफ़्त ऑनलाइन इंजीनियरिंग कैलकुलेटर';
$ec_lang['index_meta_desc_plain']='पाइप, चैनल, वियर और सिंचाई के लिए मुफ़्त हाइड्रॉलिक इंजीनियरिंग कैलकुलेटर। ये आपके ब्राउज़र में चलते हैं, ऑफ़लाइन काम करते हैं, और 27 भाषाओं में उपलब्ध हैं।';
$ec_lang['calc_set_units']='इकाइयाँ निर्धारित करें:';
$ec_lang['calc_set_units_tip']='हर फ़ील्ड की इकाई एक साथ सेट करता है। यह विनाशकारी नहीं है: आपने जो संख्याएँ टाइप कीं वे बिल्कुल वैसी ही रहती हैं, बस अब हर एक नई इकाई में पढ़ी जाती है। 6 अब भी 6 रहता है, पर अब इसका अर्थ 6 मिलीमीटर की जगह 6 इंच है।';
$ec_lang['calc_units_us']='US';
$ec_lang['calc_units_si']='SI';
$ec_lang['calc_defaults']='डिफ़ॉल्ट पुनर्स्थापित करें';
$ec_lang['calc_defaults_confirm']='कैलकुलेटर को मूल डिफ़ॉल्ट मानों पर रीसेट करूँ?';
$ec_lang['points_data_note']='(या डेटा क्षेत्र से कॉपी/पेस्ट करें)';
$ec_lang['points_data_heading']='कैलकुलेटर डेटा<br />(फ़ॉर्मैट देखने के लिए कॉपी का उपयोग करें)';
$ec_lang['points_data_points_heading']='बिंदु डेटा<br />(फ़ॉर्मैट देखने के लिए कॉपी का उपयोग करें)';
$ec_lang['points_data_copy']='कॉपी';
$ec_lang['points_data_paste']='पेस्ट';
$ec_lang['points_data_msg_line']='कुछ भी पेस्ट नहीं किया गया। पंक्ति {n} को स्टेशन और स्तर के रूप में नहीं पढ़ा जा सका।';
$ec_lang['points_data_msg_none']='कुछ भी पेस्ट नहीं किया गया। स्टेशन और स्तर का कोई युग्म नहीं मिला।';
$ec_lang['calc_inputs']='इनपुट';
$ec_lang['calc_results']='परिणाम';
$ec_lang['view_hide_line']='यह पंक्ति छुपाएँ';
$ec_lang['view_printable']='प्रिंट करने योग्य संस्करण (पुनर्स्थापित करने के लिए पुनः लोड करें)';
$ec_lang['ec_name_label']='इस गणना को सहेजें:';
$ec_lang['ec_name_placeholder']='नाम';
$ec_lang['ec_name_tip']='इन इनपुटों को बुकमार्किंग, इतिहास पुनः प्राप्त करने और साझा करने के लिए URL में सहेजता है';
$ec_lang['calc_copy_link']='लिंक कॉपी करें';
$ec_lang['ec_related_calcs']='संबंधित कैलकुलेटर:';
$ec_lang['calc_copy_link_done']='कॉपी किया गया!';
// Darcy-Weisbach. See mphl_ for missing text.
$ec_lang['dw_main_menu']='डार्सी-वाइसबाख पाइप हेड हानि';
$ec_lang['dw_main_title']='मुफ़्त ऑनलाइन डार्सी-वाइसबाख पाइप हेड हानि कैलकुलेटर';
$ec_lang['dw_main_desc']='दिए गए व्यास, खुरदरापन और प्रवाह पर डार्सी-वाइसबाख पाइप हेड हानि';
$ec_lang['dw_roughness']='e';
$ec_lang['dw_roughness_tip']='पाइप की दीवार की निरपेक्ष खुरदरापन ऊँचाई, e। विशिष्ट मान: इस्पात (नया) 0.046 mm, इस्पात (पुराना) 0.15 mm, HDPE 0.003 mm, PVC/uPVC 0.0015 mm, कंक्रीट 0.3–3 mm।';
$ec_lang['dw_kinematic_viscosity']='<span class="ec-help" title="20°C पर स्वच्छ जल के लिए 1×10⁻⁶ मी²/से">गतिक श्यानता, ν <span class="ec-tip">?</span></span>';
$ec_lang['dw_kinematic_viscosity_short']='गतिक श्यानता, ν';
$ec_lang['dw_kinematic_viscosity_tip']='20°C पर स्वच्छ जल के लिए 1×10⁻⁶ मी²/से';
$ec_lang['dw_reynolds_number']='रेनॉल्ड्स संख्या, Re';
$ec_lang['dw_flow_regime']='प्रवाह व्यवस्था';
$ec_lang['dw_regime_laminar']='स्तरीय';
$ec_lang['dw_regime_transitional']='संक्रमणीय';
$ec_lang['dw_regime_turbulent']='अशांत';
$ec_lang['dw_friction_factor_method']='घर्षण गुणांक विधि';
$ec_lang['dw_friction_factor']='घर्षण गुणांक, f';
// Hazen-Williams. See mphl_ for missing text.
$ec_lang['hw_main_menu']='हेज़न-विलियम्स पाइप हेड हानि';
$ec_lang['hw_main_title']='मुफ़्त ऑनलाइन हेज़न-विलियम्स पाइप हेड हानि कैलकुलेटर';
$ec_lang['hw_main_desc']='दिए गए व्यास, खुरदरापन और प्रवाह पर हेज़न-विलियम्स पाइप हेड हानि';
$ec_lang['hw_hgl_1']='अनुप्रवाह HGL';
$ec_lang['hw_hgl_2']='उर्ध्वप्रवाह HGL';
$ec_lang['hw_elev_up']='उर्ध्वप्रवाह स्तर';
$ec_lang['hw_pressure_up']='उर्ध्वप्रवाह दाब';
$ec_lang['hw_elev_down']='अनुप्रवाह स्तर';
$ec_lang['hw_pressure_down']='अनुप्रवाह दाब';
$ec_lang['hw_pressure_check']='दाब जाँच';
$ec_lang['hw_pressure_ok_short']='धनात्मक दाब';
$ec_lang['hw_pressure_neg_short']='नकारात्मक दाब';
$ec_lang['hw_pressure_neg']='अनुप्रवाह दाब शून्य से नीचे है। हाइड्रॉलिक ग्रेड लाइन पाइप से नीचे चली जाती है, इसलिए पाइप पूरी तरह भरकर नहीं बहेगा और यह परिणाम मान्य नहीं हो सकता।';
$ec_lang['hw_roughness']='हेज़न-विलियम्स गुणांक, C';
$ec_lang['hw_note_1']='<dl><dt>यह कैलकुलेटर दोनों सिरों के बीच पाइप प्रोफ़ाइल का मॉडल नहीं बनाता।</dt><dd>यह केवल आपके द्वारा दर्ज की गई उर्ध्वप्रवाह और अनुप्रवाह स्तरों का उपयोग करता है। यदि बीच में कहीं जमीन किसी भी छोर से ऊँची उठती है, तो उस उच्च बिंदु पर दाब यहाँ दर्शाए गए किसी भी दाब से कम होगा। उच्च बिंदु की जाँच के लिए उर्ध्वप्रवाह छोर से उच्च बिंदु तक की लंबाई के लिए कैलकुलेटर फिर से चलाएँ।</dd><dd>जहाँ हाइड्रॉलिक ग्रेड लाइन पाइप से नीचे चली जाती है, वहाँ जल नकारात्मक दाब में होता है। हवा घोल से बाहर निकलती है, पतली दीवार वाला पाइप ढह सकता है, और गंदा भूजल जोड़ों से अंदर खिंच सकता है। लाइन को हर जगह धनात्मक दाब में रखें, और प्रत्येक उच्च बिंदु पर एक एयर वाल्व लगाने पर विचार करें।</dd><dt>उर्ध्वप्रवाह दाब एक सीमा शर्त है जिसे आप स्वयं देते हैं।</dt><dd>इसे गेज से, टैंक के जल स्तर से (पाइप के ऊपर जल की ऊँचाई), या पंप कर्व से पढ़ें। प्रवाह बढ़ने पर पंप कम दाब देता है, इसलिए कर्व पर वह बिंदु उपयोग करें जो ऊपर दर्ज किए गए प्रवाह से मेल खाता हो।</dd><dt>स्थानीय हानि गुणांक स्वयं जोड़ें।</dt><dd>लाइन पर हर वाल्व, मोड़, टी, मीटर और प्रवेश के लिए K मान जोड़ें, और वह कुल दर्ज करें। सामान्य मानों के लिए उस इनपुट पर दिए गए लिंक का अनुसरण करें। एक लंबी ट्रांसमिशन मुख्य लाइन पर ये हानियाँ घर्षण की तुलना में छोटी होती हैं, लेकिन छोटी स्टेशन पाइपिंग में ये अधिकांश हानि हो सकती हैं।</dd></dl>';
// Manning Irregular
$ec_lang['mi_menu']='मैनिंग अनियमित-काट नाली';
$ec_lang['mi_main_title']='मुफ़्त ऑनलाइन मैनिंग अनियमित-काट नाली कैलकुलेटर';
$ec_lang['mi_main_desc']='अनियमित-काट नाली मैनिंग एकसमान प्रवाह कैलकुलेटर';
$ec_lang['mi_waterSurfaceElevation']='जल सतह स्तर';
$ec_lang['mi_q_617']='<span class="ec-help" title="मिश्रित प्रवाह, Q, जो Chow 6-17 (समान वेग) के अनुसार प्रत्येक क्षेत्र के लिए मिश्रित n का उपयोग करता है">Q <span class="ec-tip">?</span></span>';
$ec_lang['mi_xSecPoints']='अनुप्रस्थ काट बिंदु';
$ec_lang['mi_groupPoint']='बिंदु';
$ec_lang['mi_groupSegment']='खंड';
$ec_lang['mi_groupRegion']='क्षेत्र';
$ec_lang['mi_station']='चेनेज';
$ec_lang['mi_elevation']='स्तर';
$ec_lang['mi_n']='n';
$ec_lang['mi_is_bank']='R<sub>h</sub>, Q क्षेत्र सीमा (तट)';
$ec_lang['mi_tau']='तल अपरूपण τ';
$ec_lang['mi_t']='T';
$ec_lang['mi_pw']='P<sub>w</sub>';
$ec_lang['mi_a']='A';
$ec_lang['mi_rh']='R<sub>h</sub>';
$ec_lang['mi_n617']='मिश्रित<br />n';
$ec_lang['mi_v617']='v';
$ec_lang['mi_fr617']='Fr';
$ec_lang['mi_hv617']='h<sub>v</sub>';
$ec_lang['mi_q617']='Q';
$ec_lang['mi_notes_1_term']='मिश्रित n';
$ec_lang['mi_notes_1_def']='यह कैलकुलेटर क्षेत्र मिश्रित n की गणना में Chow 1959, पृष्ठ 136, समीकरण 6-17 (6-18 नहीं) का उपयोग करते हुए HEC-RAS संदर्भ मैनुअल का अनुसरण करता है।';


$ec_lang['mi_notes_2_term']='चट्टान अस्तर';
$ec_lang['mi_notes_2_def']='चट्टान अस्तर डिज़ाइन करने के लिए मैनिंग समलम्बाकार नाली कैलकुलेटर का उपयोग करें। यह कैलकुलेटर प्राकृतिक अनुप्रस्थ काटों के लिए अधिक उपयुक्त है।';
// Manning Pipe Flow
$ec_lang['mpf_main_menu']='मैनिंग पाइप प्रवाह';
$ec_lang['mpf_main_title']='मुफ़्त ऑनलाइन मैनिंग पाइप प्रवाह कैलकुलेटर';
$ec_lang['mpf_main_desc']='दिए गए ढलान और गहराई पर मैनिंग सूत्र एकसमान पाइप प्रवाह';
$ec_lang['mpf_pipe_diameter']='पाइप व्यास, d<sub>0</sub>';
$ec_lang['mpf_manningRoughness']='मैनिंग खुरदरापन, n';
$ec_lang['mpf_friction_slope']='<a target="_blank" href="../frictionslope.php">घर्षण ढलान, S<sub>f</sub></a><span class="ec-help" title="कभी-कभी पाइप ढलान के बराबर। व्याख्या के लिए लिंक पर जाएं (केवल अंग्रेज़ी में)।"><span class="ec-tip">?</span></span>';
$ec_lang['mpf_depth_ratio']='सापेक्ष प्रवाह गहराई, y/d<sub>0</sub>';
$ec_lang['mpf_flow']='प्रवाह, Q';
$ec_lang['mpf_flow_tip']='प्रवाह और गहराई की गणना एक अनंत लंबे पाइप के लिए की गई है। इतना प्रवाह पाइप में प्रवेश कराने के लिए अधिक शीर्ष जल गहराई की आवश्यकता हो सकती है। विवरण और ट्यूटोरियल वीडियो के लिए नीचे नोट देखें।';
$ec_lang['mpf_velocity']='वेग, v';
$ec_lang['mpf_velocity_head']='<span class="ec-help" title="जल स्तंभ की ऊँचाई के रूप में गतिज ऊर्जा, v²/2g">वेग हेड, h<sub>v</sub> <span class="ec-tip">?</span></span>';
$ec_lang['mpf_flow_area']='प्रवाह क्षेत्रफल, A';
$ec_lang['mpf_pipe_area']='पाइप क्षेत्रफल, A<sub>0</sub>';
$ec_lang['mpf_area_ratio']='सापेक्ष क्षेत्रफल, A/A<sub>0</sub>';
$ec_lang['mpf_wetted_perimeter']='आर्द्र परिधि, P<sub>w</sub>';
$ec_lang['mpf_hydraulic_radius']='हाइड्रोलिक त्रिज्या, R<sub>h</sub>';
$ec_lang['mpf_top_width']='शीर्ष चौड़ाई, T';
$ec_lang['mpf_froude_number']='फ्रूड संख्या, Fr';
$ec_lang['mpf_shear_stress']='औसत अपरूपण प्रतिबल, τ';
$ec_lang['mpf_full_flow']='पूर्ण प्रवाह, Q<sub>0</sub>';
$ec_lang['mpf_full_flow_ratio']='पूर्ण प्रवाह से अनुपात, Q/Q<sub>0</sub>';
$ec_lang['mpf_note_1']='<dl><dt>यह एक <em>अनंत लंबे</em> पाइप के अंदर का प्रवाह और गहराई है।</dt><dd>पाइप में प्रवाह प्रवेश कराने के लिए काफी अधिक शीर्ष जल गहराई की आवश्यकता हो सकती है। शीर्ष जल गहराई का अनुमान लगाने के लिए वेग हेड का कम से कम 1.5 गुना जोड़ें, या मानक पाइपनाली शीर्ष जल गणना के लिए <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">मेरा 2-मिनट का ट्यूटोरियल</a> देखें, जिसमें <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a> का उपयोग होता है, जो अमेरिकी संघीय राजमार्ग प्रशासन (U.S. Federal Highway Administration) का निःशुल्क पाइपनाली कार्यक्रम है।</dd>';
$ec_lang['mpf_sewer_ref']='<dl><dt>क्या आप स्वच्छता सीवर डिज़ाइन कर रहे हैं?</dt><dd>4 से 96 इंच (100 से 2400 मिमी) पाइप के लिए <a target="_blank" href="/sewslope.php">न्यूनतम सीवर ढाल तालिकाएँ</a> देखें, जो m/m, mm/m और प्रतिशत में दी गई हैं, और बहुत कम प्रवाह के लिए <a target="_blank" href="/peakfact.php">पीक कारक</a> अध्ययन देखें। दोनों केवल अंग्रेज़ी में संदर्भ दस्तावेज़ हैं।</dd></dl>';
$ec_lang['mpf_solver_enter_positive_q']='एक धनात्मक लक्ष्य Q दर्ज करें।';
$ec_lang['mpf_solver_no_solution']='कोई हल नहीं: y/d0 = 93.8% पर Q पाइप की क्षमता से अधिक है (चयनित इकाइयों में Qmax = {qmax})।';
$ec_lang['mpf_solve_btn']='हल करें';
$ec_lang['mpf_solve_for_flow']='प्रवाह के लिए, Q =';
// Manning Pipe Head Loss. See mpf_ for missing text.
$ec_lang['mphl_main_menu']='मैनिंग पाइप हेड हानि';
$ec_lang['mphl_main_title']='मुफ़्त ऑनलाइन मैनिंग पाइप हेड हानि कैलकुलेटर';
$ec_lang['mphl_main_desc']='दिए गए पूर्ण प्रवाह पर मैनिंग सूत्र हेड हानि';
$ec_lang['mphl_pipe_length']='लंबाई, L';
$ec_lang['mphl_area']='क्षेत्रफल, A';
$ec_lang['mphl_total_junction_k']='मामूली (स्थानीय) हानि गुणांक, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_short']='हानि गुणांक, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_tip']='मामूली (स्थानीय) हानि गुणांक, km। ये हानियाँ पाइप जंक्शन, प्रवेश, निकास, मोड़ (बेंड), और वाल्वों पर होती हैं — "मामूली" शब्द पारंपरिक है पर भ्रामक है; एक छोटी लाइन में ये घर्षण हानियों के बराबर या उनसे अधिक हो सकती हैं। विशिष्ट k मान: तीक्ष्ण किनारे वाला प्रवेश 0.5, प्रत्येक 45° मोड़ 0.2–0.3, गेट वाल्व (पूर्ण खुला) 0.1, बटरफ्लाई वाल्व 0.2, निकास (जलाशय या वायुमंडल में) 1.0। कुल km के लिए सभी फिटिंगों को जोड़ें। डिफ़ॉल्ट मान 2.0 एक प्रवेश, एक निकास, और दो 45° मोड़ मानकर लिया गया है।';
$ec_lang['mphl_friction_slope']='घर्षण ढलान';
$ec_lang['mphl_friction_loss']='घर्षण हानि, h<sub>f</sub>';
$ec_lang['mphl_junction_loss']='मामूली (स्थानीय) हानि, h<sub>m</sub>';
$ec_lang['mphl_total_loss']='कुल हानि, h<sub>L</sub>';
$ec_lang['mphl_egl_1']='अनुप्रवाह EGL';
$ec_lang['mphl_egl_2']='उर्ध्वप्रवाह EGL';
$ec_lang['mphl_hgl_egl_tip']='यह परिणाम वहाँ मान्य नहीं हो सकता जहाँ पाइप हाइड्रॉलिक ग्रेड रेखा से ऊपर उठता है।';
$ec_lang['mphl_note_1']='<dl><dt>यह कैलकुलेटर दोनों सिरों के बीच पाइप प्रोफ़ाइल का मॉडल नहीं बनाता।</dt><dd>यदि किसी भी बिंदु पर HGL पाइप के शीर्ष से नीचे चली जाए, तो यह गणना मान्य नहीं हो सकती।</dd><dt>खुले इनलेट (पाइपनाली) की स्थिति के लिए, इनलेट नियंत्रण स्थितियों की जाँच आवश्यक है।</dt><dd>1. उर्ध्वप्रवाह HGL उर्ध्वप्रवाह सामान्य गहराई प्रवाह स्तर से ऊपर होनी चाहिए (और पाइप से भी ऊँची!)।</dd><dd>2. पाइपनाली का शीर्ष जल उर्ध्वप्रवाह HGL की तुलना में उर्ध्वप्रवाह EGL द्वारा बेहतर दर्शाया जाता है।</dd><dd>3. सरल मानक पाइपनाली शीर्ष जल गणना के लिए <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">मेरा 2-मिनट का ट्यूटोरियल</a> देखें, जिसमें <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a> का उपयोग होता है, जो अमेरिकी संघीय राजमार्ग प्रशासन (U.S. Federal Highway Administration) का निःशुल्क पाइपनाली कार्यक्रम है।</dd><dd>4. यह पृष्ठ केवल आउटलेट नियंत्रण स्थिति को हल करता है: एक पूरी तरह भरा हुआ पाइप, जहाँ अनुप्रवाह स्थितियाँ शीर्ष निर्धारित करती हैं। पाइपनाली डिज़ाइन में यह तय करना शामिल है कि इनलेट नियंत्रण या आउटलेट नियंत्रण प्रभावी है, इसलिए जब भी दोनों में से कोई भी संभव हो, HY-8 का उपयोग करें।</dd></dl>';
// Manning Trapezoid. See mpf_ for missing text.
$ec_lang['mtc_menu']='मैनिंग समलम्बाकार नाली';
$ec_lang['mtc_main_title']='मुफ़्त ऑनलाइन मैनिंग सूत्र समलम्बाकार नाली कैलकुलेटर';
$ec_lang['mtc_main_desc']='दिए गए ढलान और गहराई पर मैनिंग सूत्र एकसमान समलम्बाकार नाली प्रवाह';
$ec_lang['mtc_bottom_width']='तल चौड़ाई, b';
$ec_lang['mtc_side_slope_1']='पार्श्व ढलान 1, z<sub>1</sub> (क्षैतिज/ऊर्ध्वाधर)';
$ec_lang['mtc_side_slope_2']='पार्श्व ढलान 2, z<sub>2</sub> (क्षैतिज/ऊर्ध्वाधर)';
$ec_lang['mtc_channel_slope']='नाली ढलान, S';
$ec_lang['mtc_flow_depth']='प्रवाह गहराई, y';
$ec_lang['mtc_bend_angle']='<a target="_blank" href="riprap-bend-angle.png">मोड़ कोण, β</a><span class="ec-help" title="चट्टान अस्तर आकार निर्धारण के लिए। चित्र के लिए लिंक पर जाएं।"><span class="ec-tip">?</span></span>';
$ec_lang['mtc_sgrock']='<span class="ec-help" title="पानी की तुलना में घनत्व। कुचली हुई चट्टान के लिए सामान्यतः ≈ 2.65">चट्टान का विशिष्ट गुरुत्व, sg <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_in']='डिज़ाइन चट्टान आकार, D<sub>50</sub>';
$ec_lang['mtc_n_strickler']='डिज़ाइन चट्टान आकार के लिए n (Strickler विधि)';
// Edited by TGH 2026-09-07
$ec_lang['mtc_n_blodgett']='डिज़ाइन चट्टान आकार के लिए n (Blodgett विधि)';
$ec_lang['mtc_n_bathurst']='डिज़ाइन चट्टान आकार के लिए n (Bathurst विधि)';
$ec_lang['mtc_n_pi']='डिज़ाइन चट्टान आकार से n (P&I, Phillips & Ingersoll विधि)';
$ec_lang['mtc_blodgett_v_bathurst']='Blodgett बनाम Bathurst';
$ec_lang['mtc_pi_range_check']='P&I सीमा जाँच';
$ec_lang['mtc_pi_ok']='d50, P&I सीमा में';
$ec_lang['mtc_pi_ok_tip']='0.28–0.36 ft (Phillips & Ingersoll, 1998)';
$ec_lang['mtc_not_applicable']='लागू नहीं';
$ec_lang['mtc_pi_out_of_range']='सीमा से बाहर';
$ec_lang['mtc_pi_tip']='यह समीकरण जिस 0.28–0.36 ft डेटासेट सीमा से विकसित किया गया था, उससे बाहर एक्सट्रापोलेशन (परिसीमा-बाह्य विस्तार) — इसे केवल एक मोटा जाँच मानें, डिज़ाइन आधार नहीं';
$ec_lang['mtc_d50_bottom']='<span class="ec-help" title="Isbash (1936) और Maricopa County, Arizona, US के अनुसार।">तल के लिए आवश्यक कोणीय चट्टान आकार, D<sub>50</sub> (Isbash और MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z1']='<span class="ec-help" title="Isbash (1936) और Maricopa County, Arizona, US के अनुसार।">पार्श्व ढलान 1 के लिए आवश्यक कोणीय चट्टान आकार, D<sub>50</sub> (Isbash और MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z2']='<span class="ec-help" title="Isbash (1936) और Maricopa County, Arizona, US के अनुसार।">पार्श्व ढलान 2 के लिए आवश्यक कोणीय चट्टान आकार, D<sub>50</sub> (Isbash और MC) <span class="ec-tip">?</span></span>';
// Edited by TGH 2026-09-07
$ec_lang['mtc_d50_mra']='<span class="ec-help" title="Maynord, Ruff, and Abt (1989) के अनुसार। मोड़ पर चट्टान का आकार औसत के 4/3 गुना मोड़-वेग के लिए तय किया जाता है, California Division of Highways (1970) के अनुसार; Maynord का अपना 1.5 प्राकृतिक चैनलों पर लागू होता है।">आवश्यक कोणीय चट्टान आकार, D<sub>50</sub> (Maynord, Ruff, and Abt 1989) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_searcy']='आवश्यक कोणीय चट्टान आकार, D<sub>50</sub> (Searcy 1967)';
$ec_lang['mtc_vel_ok']='वेग एकसमान-प्रवाह मान्यताओं के लिए उचित है।';
$ec_lang['mtc_vel_low']='वेग कम है; अवसादन का जोखिम।';
$ec_lang['mtc_vel_high']='वेग अधिक है और यह वास्तविक न भी हो सकता है; चैनल अस्तर के कटाव, मोड़ों पर अतिरिक्त गहराई, और विस्तारों या बाधाओं पर ऊर्जा हानि की जाँच करें।';
$ec_lang['mtc_iteration_tip']='अपने लक्षित प्रवाह के लिए एकसमान चट्टान आकार की ओर स्वचालित पुनरावृत्ति हेतु एक खुरदरापन विकल्प (B/B यानी Blodgett–Bathurst अनुशंसित) और एक चट्टान आकार विकल्प (Isbash अनुशंसित) चुनें। पूरी विधि के लिए नीचे नोट देखें। पुनरावृत्ति छोड़ने के लिए अपना खुरदरापन मान स्वयं दर्ज करें (मार्गदर्शन के लिए लिंक देखें) और चट्टान आकार को अनदेखा करें।';
$ec_lang['mtc_note_1']='<dl><dt>स्वचालित चट्टान आकार और खुरदरापन डिज़ाइन पुनरावृत्ति</dt><dd>एक खुरदरापन विकल्प चुनें (B/B यानी Blodgett–Bathurst अनुशंसित) और एक डिज़ाइन चट्टान आकार विकल्प चुनें (Isbash अनुशंसित)। एकसमान चट्टान आकार के साथ अपना लक्षित प्रवाह प्राप्त करने के लिए गहराई और चट्टान आकार सुरक्षा कारक को समायोजित करें। जब भी आप कोई इनपुट बदलते हैं, कैलकुलेटर ये चरण दोहराता है: 1. डिज़ाइन चट्टान आकार से खुरदरापन की गणना की जाती है। 2. आपके चुने गए तरीके से मिला खुरदरापन मान इनपुट खुरदरापन में कॉपी किया जाता है। 3. नाली प्रवाह और आवश्यक चट्टान आकार की गणना की जाती है। 4. डिज़ाइन चट्टान आकार समायोजित किया जाता है। 5. डिज़ाइन चट्टान आकार में त्रुटि बहुत छोटी होने तक ये चरण दोहराए जाते हैं।</dd><dt>बुनियादी कैलकुलेटर (पुनरावृत्ति रहित)</dt><dd>अपना वांछित खुरदरापन मान दर्ज करें। डिज़ाइन चट्टान आकार इनपुट क्षेत्र को अनदेखा करें।</dd></dl>';
$ec_lang['mtc_note_2_term']='वेग जाँच';
$ec_lang['mtc_note_2_def']='उच्च वेग यह दर्शाता है कि एक बड़ा ऊँचाई ह्रास हुआ जिसने इतनी अधिक विशिष्ट ऊर्जा उत्पन्न की। वह ऊर्जा विस्तारों, मोड़ों या बाधाओं पर शीघ्रता से नष्ट हो सकती है। सत्यापित करें कि यह स्थल के लिए उचित है।';
$ec_lang['mtc_solver_no_solution']='इन नाली इनपुट के साथ दिए गए Q के लिए कोई हल नहीं मिला।';
// Weir Flow Simple
$ec_lang['ws_main_menu']='सरल वियर प्रवाह';
$ec_lang['ws_main_title']='मुफ़्त ऑनलाइन सरल चौड़ी-शिखर वियर प्रवाह कैलकुलेटर';
$ec_lang['ws_main_desc']='सरल चौड़ी-शिखर वियर प्रवाह कैलकुलेटर';
$ec_lang['ws_weirLength']='वियर लंबाई, L';
$ec_lang['ws_headWaterHeight']='<span class="ec-help" title="पानी के प्रति इकाई भार की ऊर्जा — जल स्तंभ की एक ऊँचाई, दाब नहीं">हेड, h <span class="ec-tip">?</span></span>';
$ec_lang['ws_weirCoefficient']='वियर गुणांक, C<sub>w</sub>';
$ec_lang['ws_notes_heading']='नोट';
$ec_lang['ws_notes_we_term']='वियर समीकरण';
// Weir Flow Irregular. See ws_ for missing text.
$ec_lang['wi_menu']='अनियमित प्रोफाइल वियर प्रवाह';
$ec_lang['wi_main_title']='मुफ़्त ऑनलाइन खंडित, परिवर्तनशील गहराई, अनियमित प्रोफाइल वियर प्रवाह कैलकुलेटर';
$ec_lang['wi_main_desc']='अनियमित प्रोफाइल वियर प्रवाह कैलकुलेटर';
$ec_lang['wi_weirPoints']='वियर बिंदु';
$ec_lang['wi_pondingHeight']='ताल की ऊँचाई';
$ec_lang['wi_incrementalFlow']='वृद्धिशील प्रवाह';
$ec_lang['wi_cumulativeFlow']='संचित प्रवाह';
$ec_lang['wi_notes_we_def']='q = यदि (लंबाई = 0) तो 0 अन्यथा यदि (ढलान=0) तो cw*लंबाई*d<sub>0</sub><sup>1.5</sup> अन्यथा cw/(2.5*ढलान) * (d<sub>0</sub><sup>2.5</sup> - d<sub>1</sub><sup>2.5</sup>) जहाँ d<sub>1</sub> और d<sub>0</sub> सदा शून्य या धनात्मक हैं';
// Orifice Flow
$ec_lang['or_main_menu']='छिद्र प्रवाह';
$ec_lang['or_main_title']='मुफ़्त ऑनलाइन छिद्र प्रवाह कैलकुलेटर';
$ec_lang['or_main_desc']='छिद्र प्रवाह — स्वतंत्र या जलमग्न';
$ec_lang['or_shape_circular']='वृत्ताकार';
$ec_lang['or_shape_rectangular']='आयताकार';
$ec_lang['or_diameter']='<span class="ec-help" title="वृत्ताकार के लिए व्यास; आयताकार के लिए ऊँचाई">व्यास या ऊँचाई, D <span class="ec-tip">?</span></span>';
$ec_lang['or_width']='<span class="ec-help" title="केवल आयताकार उद्घाटन">चौड़ाई, W <span class="ec-tip">?</span></span>';
$ec_lang['or_invert']='<span class="ec-help" title="उद्घाटन का तल">इनवर्ट स्तर <span class="ec-tip">?</span></span>';
$ec_lang['or_hwe']='अपस्ट्रीम जल स्तर';
$ec_lang['or_twe']='डाउनस्ट्रीम जल स्तर';
$ec_lang['or_cd']='निर्वहन गुणांक, C<sub>d</sub>';
$ec_lang['or_centroid_elev']='केन्द्रक स्तर';
$ec_lang['or_head']='<span class="ec-help" title="पानी के प्रति इकाई भार की ऊर्जा — जल स्तंभ की एक ऊँचाई, दाब नहीं">प्रभावी हेड, h <span class="ec-tip">?</span></span>';
$ec_lang['or_area']='उद्घाटन क्षेत्रफल, A';
$ec_lang['or_regime']='छिद्र व्यवस्था जाँच';
$ec_lang['or_regime_valid']='स्वतंत्र निकास';
$ec_lang['or_regime_submerged']='जलमग्न छिद्र';
$ec_lang['or_regime_submerged_tip']='TWE केन्द्रक के ऊपर है — छिद्र व्यवस्था अभी भी वैध है';
$ec_lang['or_regime_warn']='छिद्र व्यवस्था से बाहर';
$ec_lang['or_regime_warn_tip']='अपस्ट्रीम जल स्तर उद्घाटन के शिखर से नीचे है';
$ec_lang['or_regime_twe_above_hwe']='इनपुट जाँचें';
$ec_lang['or_regime_twe_above_hwe_tip']='डाउनस्ट्रीम जल (TWE) अपस्ट्रीम जल (HWE) से ऊपर';
$ec_lang['or_notes_1_term']='छिद्र समीकरण';
$ec_lang['or_notes_1_def']='Q = C<sub>d</sub> × A × √(2gh)। स्वतंत्र निकास: h = HWE − केन्द्रक। जलमग्न प्रवाह (इनवर्ट के ऊपर TWE): h = HWE − TWE।';
$ec_lang['or_notes_2_term']='छिद्र व्यवस्था';
$ec_lang['or_notes_2_def']='छिद्र प्रवाह समीकरण तब लागू होते हैं जब अपस्ट्रीम जल सतह उद्घाटन के शिखर (ऊपर) से ऊपर हो। जब अपस्ट्रीम जल शिखर से नीचे हो, तो वियर समीकरण का उपयोग करें।';
$ec_lang['or_notes_3_term']='निर्वहन गुणांक';
$ec_lang['or_notes_3_def']='तीखे-किनारे वाले छिद्रों के लिए C<sub>d</sub> लगभग 0.60–0.65 तक होता है। गोलाकार या पुनः-प्रवेशी इनलेट अलग मूल्य उपयोग करते हैं। मार्गदर्शन के लिए <a target="_blank" href="https://www.engineeringtoolbox.com/orifice-nozzle-venturi-d_590.html">Engineering Toolbox</a> या HEC-RAS हाइड्रॉलिक संदर्भ मैनुअल देखें।';
$ec_lang['or_notes_4_term']='जलमग्नता';
$ec_lang['or_notes_4_def']='जब TWE उद्घाटन इनवर्ट के ऊपर हो, तो यह कैलकुलेटर स्वचालित रूप से h = HWE − TWE का उपयोग करके जलमग्न छिद्र समीकरण लागू करता है। जब TWE इनवर्ट पर या उससे नीचे हो, तो स्वतंत्र निकास माना जाता है और h = HWE − केन्द्रक।';
// Micro-Hydro Power
$ec_lang['mhp_main_menu']='माइक्रो-हाइड्रो पावर';
$ec_lang['mhp_main_title']='निःशुल्क ऑनलाइन माइक्रो-हाइड्रो पावर कैलकुलेटर';
$ec_lang['mhp_main_desc']='नदी-प्रवाह माइक्रो-हाइड्रो पावर आउटपुट कैलकुलेटर';
$ec_lang['mhp_gross_head']='सकल हेड, H<sub>gross</sub>';
$ec_lang['mhp_diameter']='<span class="ec-help" title="दबाव नली (आपूर्ति पाइप) का व्यास">दबाव नली व्यास, D <span class="ec-tip">?</span></span>';
$ec_lang['mhp_efficiency']='प्लांट दक्षता, η (0–1)';
$ec_lang['mhp_vel_check']='वेग जाँच';
$ec_lang['mhp_hl_check']='हेड हानि जाँच';
$ec_lang['mhp_hnet']='शुद्ध हेड, H<sub>net</sub>';
$ec_lang['mhp_power']='शक्ति उत्पादन, P';
$ec_lang['mhp_annual_kwh']='वार्षिक ऊर्जा के रूप में P';
$ec_lang['mhp_vel_low']='वेग कम है; अवसादन और वायु-प्रवेश का जोखिम है।';
$ec_lang['mhp_vel_high']='वेग अधिक है; संक्रमण हानियों, उपलब्ध ऊर्जा और वाटर हैमर की जाँच करें।';
$ec_lang['mhp_vel_ok_short']='ठीक';
$ec_lang['mhp_vel_high_short']='अधिक';
$ec_lang['mhp_vel_low_short']='कम';
$ec_lang['mhp_vel_ok_tip']='वेग दबाव नली डिज़ाइन के लिए दक्ष सीमा में है।';
$ec_lang['mhp_hl_ok_tip']='हेड हानि सकल हेड के 10% से कम है। यह पाइप आकार किफ़ायती है।';
$ec_lang['mhp_hl_warn_tip']='हेड हानि सकल हेड के 10% से अधिक है। बड़े पाइप पर विचार करें।';
$ec_lang['mhp_hl_bad_tip']='हेड हानि सकल हेड के 20% से अधिक है। पाइप का आकार बदलें।';
$ec_lang['mhp_notes_1_term']='हेड हानि';
$ec_lang['mhp_notes_1_def']='कुल दबाव नली (आपूर्ति पाइप) हानि h<sub>L</sub> = h<sub>f</sub> + h<sub>m</sub>, जहाँ h<sub>f</sub> = f(L/D)(v²/2g) डार्सी-वाइसबैक घर्षण हानि है और h<sub>m</sub> = k<sub>m</sub>·v²/2g प्रवेश, मोड़ और वाल्वों को शामिल करती है। शुद्ध हेड H<sub>net</sub> = H<sub>gross</sub> − h<sub>L</sub>.';
$ec_lang['mhp_notes_2_term']='वेग';
$ec_lang['mhp_notes_2_def']='जाँचें कि वेग उपलब्ध ड्रॉप और पाइप लागत के लिए उचित है। बहुत कम वेग अत्यधिक बड़े आकार का संकेत हो सकता है; बहुत अधिक वेग घर्षण हानि और वाटर हैमर के जोखिम को बढ़ा सकता है।';
$ec_lang['mhp_notes_3_term']='हेड हानि लक्ष्य';
$ec_lang['mhp_notes_3_def']='दबाव नली (आपूर्ति पाइप) की हानि, सकल हेड के 10% से कम, सामान्यतः किफ़ायती होती है। पाइप लागत और खोई शक्ति के बीच इष्टतम संतुलन प्रायः 4–6% के आसपास होता है, जहाँ बिजली की कीमत सबसे अधिक होती है।';
$ec_lang['mhp_notes_6_term']='दक्षता';
$ec_lang['mhp_notes_6_def']='माइक्रो-हाइड्रो में सामान्य Pelton और क्रॉस-फ्लो टर्बाइनों के लिए विशिष्ट प्लांट दक्षता η 0.70 से 0.85 तक होती है। एक रूढ़िवादी प्रारंभिक अनुमान के रूप में 0.75 का उपयोग करें।';
$ec_lang['mhp_notes_7_term']='वार्षिक ऊर्जा';
$ec_lang['mhp_notes_7_def']='वार्षिक ऊर्जा निरंतर पूर्ण-प्रवाह संचालन (8760 घंटे/वर्ष) मानती है। मौसमी प्रवाह भिन्नता, रखरखाव डाउनटाइम और लोड फैक्टर के कारण वास्तविक उत्पादन कम होगा।';

// Orifice Drain Time
$ec_lang['odt_main_menu']='तालाब और टंकी निकासी समय';
$ec_lang['odt_main_title']='मुफ़्त ऑनलाइन तालाब, बेसिन और टंकी निकासी समय कैलकुलेटर (छिद्र)';
$ec_lang['odt_main_desc']='तालाब, बेसिन या टंकी निकासी समय — छिद्र आउटलेट, शंक्वाकार आयतन विधि';
$ec_lang['odt_h1_elev']='प्रारंभिक जल सतह स्तर';
$ec_lang['odt_a1']='प्रारंभिक क्षेत्रफल, A<sub>1</sub>';
$ec_lang['odt_h2_elev']='अंतिम जल सतह स्तर';
$ec_lang['odt_a0']='छिद्र-स्तर क्षेत्रफल, A<sub>0</sub>';
$ec_lang['odt_a_ending']='<span class="ec-help" title="अंतिम स्तर पर शंक्वाकार मॉडल से प्रक्षेपित">अंतिम क्षेत्रफल, A<sub>2</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_h2_check']='अंतिम स्तर जाँच';
$ec_lang['odt_h2_ok']='अंतिम स्तर छिद्र शिखर के ऊपर';
$ec_lang['odt_h2_warn']='अंतिम स्तर छिद्र शिखर पर या उससे नीचे';
$ec_lang['odt_h2_warn_tip']='छिद्र शिखर = केन्द्रक + D/2';
$ec_lang['odt_d']='<span class="ec-help" title="व्यास (वृत्ताकार) या ऊँचाई (आयताकार)">छिद्र D <span class="ec-tip">?</span></span>';
$ec_lang['odt_w']='<span class="ec-help" title="केवल आयताकार">छिद्र चौड़ाई, W <span class="ec-tip">?</span></span>';
$ec_lang['odt_t_sec']='निकासी समय (से.)';
$ec_lang['odt_t_min']='निकासी समय (मि.)';
$ec_lang['odt_t_hr']='निकासी समय (घं.)';
$ec_lang['odt_t_day']='निकासी समय (दिन)';
$ec_lang['odt_notes_1_term']='सूत्र';
$ec_lang['odt_notes_1_def']='t = √H<sub>1</sub> / (C<sub>d</sub> A<sub>or</sub> √(2g)) × (2A<sub>x</sub>/5 + 8√(A<sub>x</sub>A<sub>0</sub>)/15 + 16A<sub>0</sub>/15) हेड H से छिद्र तक निकासी समय देता है। निकासी समय = t(H<sub>1</sub>,A<sub>1</sub>,A<sub>0</sub>) − t(H<sub>2</sub>,A<sub>2</sub>,A<sub>0</sub>), जहाँ H<sub>1</sub> = प्रारंभिक स्तर − छिद्र स्तर, H<sub>2</sub> = अंतिम स्तर − छिद्र स्तर।';
$ec_lang['odt_notes_2_term']='विधि';
$ec_lang['odt_notes_2_def']='शंक्वाकार आयतन विधि तालाब या बेसिन को प्रारंभिक जल सतह पर A<sub>1</sub> और छिद्र केन्द्रक स्तर पर A<sub>0</sub> के बीच एक शंक्वाकार खंड के रूप में मॉडल करती है। A<sub>2</sub>, अंतिम स्तर पर तालाब का क्षेत्रफल, शंक्वाकार खंड मॉडल का उपयोग करके A<sub>1</sub> और A<sub>0</sub> से प्रक्षेपित किया जाता है। प्रारंभिक से अंतिम स्तर तक निकासी समय H<sub>1</sub> से छिद्र तक कुल निकासी समय से H<sub>2</sub> से छिद्र तक शेष निकासी समय घटाने के बराबर है।';
$ec_lang['odt_h1']='<span class="ec-help" title="प्रारंभिक जल सतह स्तर घटा छिद्र केन्द्रक स्तर">प्रारंभिक हेड, H<sub>1</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_q_max']='अधिकतम प्रवाह, Q<sub>max</sub>';
$ec_lang['odt_vol']='निकाला गया आयतन';
$ec_lang['odt_sketch_start']='प्रारंभ';
$ec_lang['odt_sketch_end']='अंत';
// Contact us.

// Irrigation
// Drip / Sprinkler Application Rate
$ec_lang['ip_se']='उत्सर्जक अंतराल, S<sub>e</sub>';
$ec_lang['ip_sl']='पार्श्व अंतराल, S<sub>l</sub>';
$ec_lang['ip_n_e']='प्रति पार्श्व उत्सर्जक, n<sub>e</sub>';
$ec_lang['ip_n_l']='प्रति क्षेत्र पार्श्व, n<sub>l</sub>';
$ec_lang['ip_d']='लक्ष्य अनुप्रयोग गहराई, d';
$ec_lang['ip_a_e']='प्रति उत्सर्जक क्षेत्रफल, A<sub>e</sub>';
$ec_lang['ip_pr']='अनुप्रयोग दर, PR';
$ec_lang['ip_q_lat']='प्रति पार्श्व प्रवाह, Q<sub>lat</sub>';
$ec_lang['ip_q_sys']='क्षेत्र प्रवाह, Q<sub>zone</sub>';
$ec_lang['ip_t_run']='चलने का समय (घंटे)';
// Canal Seepage / Conveyance Efficiency. Prefix cs_.
$ec_lang['cs_main_menu']='नहर रिसाव';
$ec_lang['cs_main_title']='मुफ़्त ऑनलाइन नहर रिसाव हानि और संवहन दक्षता कैलकुलेटर';
$ec_lang['cs_main_desc']='नहर रिसाव हानि और संवहन दक्षता — अंतर्वाह-बहिर्वाह विधि';
$ec_lang['cs_Q_in']='अंतर्वाह, Q<sub>in</sub>';
$ec_lang['cs_Q_out']='बहिर्वाह, Q<sub>out</sub>';
$ec_lang['cs_L']='खंड की लंबाई, L';
$ec_lang['cs_Q_loss']='रिसाव हानि दर, Q<sub>loss</sub>';
$ec_lang['cs_loss_check']='माप जाँच';
$ec_lang['cs_pct_loss']='हानि भिन्न';
$ec_lang['cs_Ec']='संवहन दक्षता, E<sub>c</sub>';
$ec_lang['cs_Ec_check']='दक्षता रेटिंग';
$ec_lang['cs_Vol_day']='दैनिक खोया आयतन';
$ec_lang['cs_Vol_year']='वार्षिक खोया आयतन';
$ec_lang['cs_Q_loss_per_L']='हानि प्रति लंबाई, Q<sub>loss</sub>/L';
$ec_lang['cs_water_value']='जल मूल्य';
$ec_lang['cs_lining_cost']='अस्तर लागत';
$ec_lang['cs_Ec_target']='<span class="ec-help" title="अस्तर के बाद संवहन दक्षता लक्ष्य; भिन्न 0–1">अस्तर लक्ष्य, E<sub>c,target</sub> <span class="ec-tip">?</span></span>';
$ec_lang['cs_lining_area']='अस्तर क्षेत्र, L × P<sub>w</sub>';
$ec_lang['cs_annual_value_lost']='वार्षिक खोया मूल्य';
$ec_lang['cs_annual_value_recovered']='वार्षिक वसूल मूल्य';
$ec_lang['cs_lining_total_cost']='कुल अस्तर लागत';
$ec_lang['cs_payback_years']='<span class="ec-help" title="सरल चुकौती = कुल अस्तर लागत ÷ वार्षिक वसूल मूल्य">चुकौती अवधि <span class="ec-tip">?</span></span>';
$ec_lang['cs_loss_positive']='Q<sub>in</sub> > Q<sub>out</sub> — रिसाव पाया गया';
$ec_lang['cs_loss_zero']='Q<sub>in</sub> = Q<sub>out</sub> — कोई मापनीय हानि नहीं';
$ec_lang['cs_loss_negative']='Q<sub>out</sub> > Q<sub>in</sub> — माप जाँचें';
$ec_lang['cs_Ec_good']='अच्छी — E<sub>c</sub> ≥ 80%';
$ec_lang['cs_Ec_fair']='ठीक — E<sub>c</sub> 60–80%';
$ec_lang['cs_Ec_poor']='खराब — E<sub>c</sub> < 60%';
$ec_lang['cs_notes_1_def']='अंतर्वाह-बहिर्वाह विधि नहर खंड के शीर्ष और पुच्छ पर प्रवाह मापकर रिसाव का अनुमान लगाती है: Q<sub>loss</sub> = Q<sub>in</sub> − Q<sub>out</sub>। संवहन दक्षता E<sub>c</sub> = Q<sub>out</sub> / Q<sub>in</sub>। वार्षिक आयतन निरंतर पूर्ण-प्रवाह संचालन मानता है; मौसमी या आंशिक-प्रवाह नहरों में वास्तविक हानि कम होती है।';
$ec_lang['cs_notes_2_term']='दक्षता रेटिंग';
$ec_lang['cs_notes_2_def']='सामान्य बिना अस्तर की मिट्टी नहरें: E<sub>c</sub> = 60–80%। अच्छी तरह रखरखाव वाली मिट्टी नहरें: 75–85%। कंक्रीट-अस्तर नहरें: 90–98%। अंतर्वाह के 30% से अधिक रिसाव हानि अक्सर अस्तर निवेश को उचित ठहराती है। (USBR, FAO)';
$ec_lang['cs_notes_3_term']='अस्तर चुकौती';
$ec_lang['cs_notes_3_def']='जल मूल्य और अस्तर लागत को किसी भी सुसंगत मुद्रा में दर्ज करें। अस्तर क्षेत्र = खंड की लंबाई × आर्द्र परिधि — मापी गई प्रवाह गहराई पर नहर क्रॉस-सेक्शन की आर्द्र परिधि (तल की चौड़ाई प्लस दोनों आर्द्र ढलानें)। वसूल किया गया वार्षिक मूल्य मानता है कि अस्तर नहर लक्ष्य E<sub>c</sub> को निरंतर प्राप्त करती है। यदि अस्तर लक्ष्य दक्षता तक नहीं पहुँचता या नहरें मौसमी होती हैं, तो वास्तविक चुकौती अवधि अधिक होगी।';
$ec_lang['cs_notes_4_def']='USBR <em>Water Measurement Manual</em>, 3rd ed. (2001)। FAO Irrigation and Drainage Paper 57 (1999)।';
// About
$ec_lang['about_main_menu']='के बारे में';
$ec_lang['install_main_menu']='इंस्टॉल करें';
$ec_lang['install_main_title']='EngCalcs इंस्टॉल करें';
$ec_lang['install_main_desc']='ऑफ़लाइन उपयोग के लिए अपने डिवाइस में जोड़ें';
$ec_lang['install_intro']='EngCalcs एक प्रोग्रेसिव वेब ऐप (PWA) है। एक बार इंस्टॉल करने के बाद, सभी कैलकुलेटर पूरी तरह ऑफ़लाइन काम करते हैं — इंटरनेट कनेक्शन की ज़रूरत नहीं।';
$ec_lang['install_android_heading']='Android (Chrome)';
$ec_lang['install_android_steps_html']='<li>Chrome में कोई भी कैलकुलेटर पेज खोलें।</li><li>ऊपर नेविगेशन बार में <strong>⬇ इंस्टॉल करें</strong> बटन पर टैप करें, या ब्राउज़र मेनू (⋮) पर टैप करके <strong>होम स्क्रीन पर जोड़ें</strong> चुनें।</li><li>दिखाई देने वाले प्रॉम्प्ट में <strong>इंस्टॉल करें</strong> पर टैप करें।</li><li>EngCalcs आपकी होम स्क्रीन पर दिखेगा और ऑफ़लाइन काम करेगा।</li>';
$ec_lang['install_now_btn']='⬇ अभी इंस्टॉल करें';
$ec_lang['install_prompt_unavailable']='इंस्टॉल प्रॉम्प्ट उपलब्ध नहीं है — इसके बजाय अपने ब्राउज़र मेनू का उपयोग करें।';
$ec_lang['install_ios_heading']='iOS (Safari)';
$ec_lang['install_ios_steps_html']='<li>Safari में कोई भी कैलकुलेटर पेज खोलें।</li><li><strong>Share</strong> बटन (ऊपर की ओर तीर वाला बॉक्स) पर टैप करें।</li><li>नीचे स्क्रॉल करें और <strong>Add to Home Screen</strong> पर टैप करें।</li><li><strong>Add</strong> पर टैप करें। EngCalcs आपकी होम स्क्रीन पर दिखेगा।</li>';
$ec_lang['install_ios_note']='iOS पर, इंस्टॉल करने के लिए हमेशा Share मेनू का उपयोग होता है — कोई स्वचालित इंस्टॉल प्रॉम्प्ट नहीं आता।';
$ec_lang['install_desktop_heading']='डेस्कटॉप (Chrome / Edge)';
// Edited by TGH 2026-09-07
$ec_lang['install_desktop_steps_html']='<li>कोई भी कैलकुलेटर पेज खोलें।</li><li>ब्राउज़र के एड्रेस बार में <strong>इंस्टॉल आइकन</strong> (⊕ या कंप्यूटर आइकन) पर क्लिक करें, या ब्राउज़र मेनू खोलकर <strong>Install EngCalcs…</strong> चुनें।</li><li><strong>इंस्टॉल करें</strong> पर क्लिक करें। EngCalcs एक स्वतंत्र ऐप विंडो के रूप में खुलेगा।</li>';
$ec_lang['install_firefox_heading']='Firefox / अन्य ब्राउज़र';
$ec_lang['install_firefox_body']='यदि ब्राउज़र इंस्टॉल का विकल्प नहीं देता, तो कैलकुलेटरों का उपयोग ब्राउज़र में सामान्य रूप से करें। पहली विज़िट के बाद पेज ऑफ़लाइन उपयोग के लिए स्वतः कैश हो जाते हैं। डेस्कटॉप पर Firefox सामान्य स्थिति है।';
$ec_lang['install_cached_heading']='क्या-क्या कैश होता है';
$ec_lang['install_cached_body']='जब आप पहली बार EngCalcs इंस्टॉल करते हैं, तो सभी कैलकुलेटर पेज और उनकी सहायक फ़ाइलें (स्क्रिप्ट, स्टाइल) आपके डिवाइस पर अपने आप सहेज ली जाती हैं। इसके बाद, सब कुछ बिना इंटरनेट कनेक्शन के काम करता है। आपकी भाषा का चुनाव आपकी पिछली ऑनलाइन विज़िट से याद रखा जाता है।';
$ec_lang['contact_main_menu']='संपर्क';
$ec_lang['about_main_title']='HawsEDC इंजीनियरिंग कैलकुलेटर के बारे में';
$ec_lang['about_main_desc']='मिशन, मुक्त सॉफ़्टवेयर और योगदान';
// Edited by TGH 2026-09-07
$ec_lang['about_body_html']='<h3>मिशन</h3><p>HawsEDC इंजीनियरिंग कैलकुलेटर 2010 से ऑनलाइन मुफ़्त उपलब्ध हैं। ये दुनिया भर के इंजीनियरों और क्षेत्रीय कार्यकर्ताओं की सेवा के लिए बने हैं — विशेषकर उन लोगों के लिए जो जल-संकटग्रस्त, संसाधन-सीमित या वंचित क्षेत्रों में काम करते हैं। ये उपकरण एक व्यापक मानवीय मिशन का हिस्सा हैं: हर इंसान को सबसे व्यावहारिक और प्रभावी तरीके से यह बताना <a target="_blank" href="https://tomsthird.blogspot.com/2026/10/why-engineering-calculator-needs-to.html">कि वे हमेशा के लिए प्यार किए गए और संजोए गए हैं, कि उन्हें डरने की कोई जरूरत नहीं, और वे सब कुछ बर्बाद नहीं करेंगे</a>।</p><p>कैलकुलेटर साधन हैं। गंतव्य एक कष्ट-मुक्त संसार है।</p><h3>मुक्त एवं ओपन सोर्स लाइसेंस</h3><p>सभी कोड <a target="_blank" href="https://www.gnu.org/licenses/gpl-3.0.html">GNU General Public License v3.0 या बाद के संस्करण</a> के तहत जारी किया गया है — स्वतंत्रता के अर्थ में मुक्त। आप कोड को उन्हीं शर्तों के तहत उपयोग, अध्ययन, संशोधन और पुनर्वितरित कर सकते हैं।</p><p>इसे चलाने वाली वेबसाइट आज और 2010 से मुफ़्त उपलब्ध कराई जाती है; यदि कभी ऐसा न हो सके, तब भी सॉफ़्टवेयर चलाना आपके हाथ में रहेगा।</p><p>Copyright © 2009–2026 Thomas Gail Haws.</p><h3>सोर्स कोड</h3><p>पूरा सोर्स कोड GitHub पर सार्वजनिक रूप से उपलब्ध है:</p><p><a target="_blank" href="https://github.com/hawstom/engcalcs">github.com/hawstom/engcalcs</a></p><p>आप वहाँ कोड ब्राउज़ कर सकते हैं, समस्याएँ दर्ज कर सकते हैं, या रिपॉजिटरी फोर्क कर सकते हैं।</p><h3>योगदान</h3><p>हर सहायता का स्वागत है। <a href="contact.php">Tom Haws से संपर्क करें</a>।</p><ul><li><strong>अनुवाद:</strong> बेहतर शब्दों का सुझाव दें। किसी भाषा को सुधारें या नई भाषा जोड़ें।</li><li><strong>बग रिपोर्ट:</strong> किसी भी कैलकुलेटर पेज पर फीडबैक फॉर्म का उपयोग करें, या GitHub पर समस्या दर्ज करें।</li><li><strong>नए कैलकुलेटर:</strong> हाइड्रोलिक इंजीनियरिंग टूल के लिए विचार, जो क्षेत्रीय कार्यकर्ताओं और सिंचाई पेशेवरों की सेवा करें, विशेष रूप से स्वागत योग्य हैं।</li><li><strong>होस्टिंग:</strong> यदि आप सीमित कनेक्टिविटी वाले क्षेत्र के लिए इन कैलकुलेटरों को मिरर कर सकते हैं, तो कृपया मुझसे संपर्क करें।</li></ul><h3>ऑफ़लाइन उपयोग</h3><p>ऑनलाइन रहते हुए किसी भी कैलकुलेटर को एक बार खोलें, और ऑफ़लाइन होने पर भी सभी चलते रहेंगे: आपका ब्राउज़र आगे बढ़ते हुए पूरा सूट सहेज लेता है। >इसकी कार्यप्रणाली <strong>>प्रोग्रेसिव वेब ऐप (PWA)</strong> है। उसके बाद सभी कैलकुलेटर ऑफ़लाइन काम करते हैं — इंटरनेट की आवश्यकता नहीं।</p><p>Android या iOS पर, अपने ब्राउज़र की "होम स्क्रीन में जोड़ें" सुविधा का उपयोग करके EngCalcs को अपने डिवाइस पर एक ऐप के रूप में इंस्टॉल करें। डेस्कटॉप पर, अपने ब्राउज़र के एड्रेस बार में इंस्टॉल आइकन देखें।</p><p>आप अपने ब्राउज़र के "इस रूप में सहेजें…" मेनू का उपयोग करके किसी भी कैलकुलेटर को एकल उपयोग के लिए सहेज भी सकते हैं।</p><h3>संपर्क</h3><p>Tom Haws — हाइड्रोलिक इंजीनियर और इन कैलकुलेटरों के संस्थापक।<br />किसी भी कैलकुलेटर पेज पर फीडबैक फॉर्म का उपयोग करें, या <a target="_blank" href="https://github.com/hawstom/engcalcs">GitHub</a> पर सोर्स कोड देखें।</p>';
$ec_lang['contactSendMessage']='Tom Haws को संदेश भेजें';
$ec_lang['contactYourName']='आपका नाम:';
$ec_lang['contactYourEmail']='आपका ई-मेल पता:';
$ec_lang['contactSubject']='विषय:';
$ec_lang['contact_message']='संदेश:';
$ec_lang['contactSpamPrefix']='पाँच जमा एक बराबर';
$ec_lang['contactSpamPostfix']='(कृपया अंग्रेज़ी में लिखें। 1=one 2=two 3=three 4=four 5=five 6=six 7=seven +=plus 5+1=6)';
$ec_lang['contactSubmitButton']='संदेश भेजें';
$ec_lang['contact_success']='आपका समय लेने के लिए धन्यवाद।';
// Rock Chute Design (Robinson, Rice & Kadavy 1998). Prefix rc_.
$ec_lang['rc_main_menu']='चट्टानी ढाल संरचना डिज़ाइन (Robinson)';
$ec_lang['rc_main_title']='मुफ्त ऑनलाइन चट्टानी ढाल संरचना डिज़ाइन कैलकुलेटर — Robinson (1998)';
$ec_lang['rc_main_desc']='तीव्र ढाल चैनल चट्टान अस्तर आकार — Robinson, Rice & Kadavy (1998)';
$ec_lang['rc_S0']='तीव्र ढाल चैनल तल ढाल, S<sub>0</sub>';
$ec_lang['rc_qt']='<span class="ec-help" title="तीव्र ढाल चैनल इनलेट पर प्रति इकाई चौड़ाई प्रवाह। तल चौड़ाई B वाले चैनल में कुल प्रवाह Q के लिए, q_t = Q / B उपयोग करें।">कुल इकाई प्रवाह, q<sub>t</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_np']='चट्टान अस्तर सरंध्रता, n<sub>p</sub>';
$ec_lang['rc_sg']='<span class="ec-help" title="पानी की तुलना में घनत्व। सामान्य कुचली ग्रेनाइट या बेसाल्ट के लिए ≈ 2.65। Robinson वैध सीमा: 2.54 से 2.82।">चट्टान आपेक्षिक घनत्व, sg <span class="ec-tip">?</span></span>';
$ec_lang['rc_SD']='<span class="ec-help" title="श्रेणीकरण मानक विचलन। एकसमान चट्टान ≈ 1.25। Robinson वैध सीमा: 1.15 से 1.47।">श्रेणीकरण SD = D<sub>84.1</sub>/D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_yn']='<span class="ec-help" title="ताल बनना (Hp > yn) अच्छा है — अपस्ट्रीम कटाव कम करता है। (USDA)">इनलेट चैनल में सामान्य गहराई, y<sub>n</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_D50']='<span class="ec-help" title="समी. 1 (S0 < 0.10) या समी. 2 (0.10-0.40)। वैध: D50 15-278 mm, S0 0.02-0.40। सीमा के बाहर: बहिर्वेशित।">आवश्यक माध्यिका चट्टान आकार, D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_eq_used']='लागू समीकरण';
$ec_lang['rc_sg_check']='आपेक्षिक घनत्व जाँच';
$ec_lang['rc_SD_check']='श्रेणीकरण SD जाँच';
$ec_lang['rc_sg_ok']='sg वैध सीमा में';
$ec_lang['rc_sg_ok_tip']='2.54–2.82 (Robinson)';
$ec_lang['rc_sg_low']='sg Robinson सीमा से नीचे';
$ec_lang['rc_sg_high']='sg Robinson सीमा से ऊपर';
$ec_lang['rc_sg_high_tip']='वैध सीमा: 2.54–2.82';
$ec_lang['rc_SD_ok']='SD वैध सीमा में';
$ec_lang['rc_SD_ok_tip']='1.15–1.47 (Robinson)';
$ec_lang['rc_SD_low']='SD Robinson सीमा से नीचे';
$ec_lang['rc_SD_high']='SD Robinson सीमा से ऊपर';
$ec_lang['rc_SD_high_tip']='वैध सीमा: 1.15–1.47';
$ec_lang['rc_layer']='चट्टान परत मोटाई (2 × D<sub>50</sub>)';
$ec_lang['rc_crest_radius']='शीर्ष क्रेस्ट वक्र त्रिज्या (40 × D<sub>50</sub>)';
$ec_lang['rc_crest_length']='शीर्ष क्रेस्ट वक्र चाप लंबाई';
$ec_lang['rc_apron_length']='<span class="ec-help" title="तीव्र ढाल चैनल की चट्टान अस्तर के संरचनात्मक समर्थन के लिए आवश्यक। “निर्गम खंड और अनुप्रवाह चैनल प्रतिरोध के परिणामस्वरूप उत्पन्न न्यूनतम अनुप्रवाह जल निर्गम खंड में चट्टान अस्तर की स्थिरता सुनिश्चित करने के लिए पर्याप्त है।” (Robinson)">निर्गम एप्रन लंबाई (15 × D<sub>50</sub>) <span class="ec-tip">?</span></span>';
$ec_lang['rc_n_chute']='तीव्र ढाल चैनल में Manning खुरदरापन, n';
$ec_lang['rc_Vm']='<span class="ec-help" title="q_t का वह भाग जो चट्टान के छिद्रों से बहता है। शेष q_s सतह पर बहता है। कोणीय कुचली चट्टान के लिए डिफ़ॉल्ट n_p = 0.45।">चट्टान आवरण से गुज़रता वेग, V<sub>m</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_qm']='आवरण से इकाई प्रवाह, q<sub>m</sub>';
$ec_lang['rc_qs']='सतही इकाई प्रवाह, q<sub>s</sub> (q<sub>t</sub> − q<sub>m</sub>)';
$ec_lang['rc_d']='चट्टान अस्तर सतह के ऊपर प्रवाह गहराई, d';
$ec_lang['rc_Hp']='<span class="ec-help" title="ताल बनना (Hp > yn) अच्छा है — अपस्ट्रीम कटाव कम करता है। (USDA)">इनलेट वियर हेड, H<sub>p</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_ponding_check']='इनलेट पर ताल बनने की जाँच';
$ec_lang['rc_pond_ok']='H<sub>p</sub> > y<sub>n</sub> — अपस्ट्रीम में ताल बनना';
$ec_lang['rc_pond_ok_tip']='तीव्र ढाल चैनल इनलेट के अपस्ट्रीम में ताल बनना अच्छा है; यह अपस्ट्रीम कटाव को कम करता है। (USDA)';
$ec_lang['rc_pond_warn']='H<sub>p</sub> ≤ y<sub>n</sub> — कोई ताल नहीं बनता — इनलेट कटाव की संभावना';
$ec_lang['rc_pond_warn_tip']='तीव्र ढाल चैनल इनलेट के अपस्ट्रीम में कोई ताल नहीं बनता; अपस्ट्रीम कटाव हो सकता है। (USDA)';
$ec_lang['rc_eq1']='समी. 1 (S<sub>0</sub> < 0.10) — सौम्य ढाल';
$ec_lang['rc_eq2']='समी. 2 (0.10 ≤ S<sub>0</sub> ≤ 0.40) — तीव्र ढाल';
$ec_lang['rc_eq_warn_low']='S<sub>0</sub> < 0.02 — Robinson सत्यापन सीमा से नीचे';
$ec_lang['rc_eq_warn_high']='S<sub>0</sub> > 0.40 — Robinson सत्यापन सीमा से ऊपर';
$ec_lang['rc_notes_1_term']='चट्टान साइज़िंग समीकरण';
$ec_lang['rc_notes_1_def']='Robinson, Rice & Kadavy (1998) ने चैनल ढाल और इकाई प्रवाह के आधार पर माध्यिका चट्टान अस्तर आकार D<sub>50</sub> के लिए दो अनुभवजन्य समीकरण विकसित किए। समीकरण 1 सौम्य ढालों के लिए लागू होता है (S<sub>0</sub> < 0.10); समीकरण 2 तीव्र ढालों के लिए लागू होता है (0.10 ≤ S<sub>0</sub> ≤ 0.40)। दोनों समीकरणों में q<sub>t</sub> m²/s में आवश्यक है और D<sub>50</sub> mm में प्राप्त होता है। सत्यापित सीमा 0.02 ≤ S<sub>0</sub> ≤ 0.40 है।';
$ec_lang['rc_notes_2_term']='इकाई प्रवाह';
$ec_lang['rc_notes_2_def']='q<sub>t</sub> तीव्र ढाल चैनल क्रेस्ट पर कुल इकाई प्रवाह है (प्रति इकाई चौड़ाई कुल प्रवाह)। तल चौड़ाई B और कुल प्रवाह Q वाले चैनल के लिए, q<sub>t</sub> ≈ Q / B अनुमानित करें, या तीव्र ढाल चैनल इनलेट पर क्रांतिक गहराई की स्थिति से इसकी गणना करें।';
$ec_lang['rc_notes_3_term']='चट्टान आवरण से प्रवाह';
$ec_lang['rc_notes_3_def']='कुल प्रवाह का एक भाग चट्टान अस्तर के छिद्रों से होकर बहता है (आवरण प्रवाह q<sub>m</sub>); शेष भाग चट्टान की सतह के ऊपर बहता है (q<sub>s</sub> = q<sub>t</sub> − q<sub>m</sub>)। प्रवाह गहराई d की गणना तीव्र ढाल चैनल खुरदरापन n का उपयोग करते हुए सतही प्रवाह q<sub>s</sub> पर Manning के समीकरण से की जाती है। कोणीय कुचली चट्टान के लिए डिफ़ॉल्ट सरंध्रता n<sub>p</sub> = 0.45 विशिष्ट है।';
$ec_lang['rc_notes_5_term']='वैध चट्टान आकार सीमा';
$ec_lang['rc_notes_5_def']='समीकरण D<sub>50</sub> की 15 mm से 278 mm की सीमा का उपयोग करके विकसित किए गए थे। इस सीमा के बाहर के परिणाम बहिर्वेशित हैं और इन्हें अतिरिक्त इंजीनियरिंग निर्णय के साथ उपयोग किया जाना चाहिए।';
$ec_lang['rc_notes_6_term']='निर्गम एप्रन ऊँचाई';
$ec_lang['rc_notes_6_def']='निर्गम खंड में चट्टान अस्तर के शीर्ष का स्तर अनुप्रवाह चैनल तल के स्तर पर या उससे नीचे होनी चाहिए। यदि यह अधिक है, तो निर्गम चट्टान अस्थिर होगी।';

$ec_lang['rc_notes_7_def']='जब इनलेट चैनल में सामान्य गहराई q<sub>t</sub> को पारित करने के लिए आवश्यक वियर हेड (H<sub>p</sub>) से कम होती है, तो तीव्र ढाल चैनल इनलेट के अपस्ट्रीम प्रतिबंधित प्रवाह या ताल बनना होता है। यह सामान्यतः स्वीकार्य है — ताल बनना वेग को कम करता है और अपस्ट्रीम कटाव को रोकता है। जाँचने के लिए: दी गई q<sub>t</sub> और क्रेस्ट चौड़ाई के लिए H<sub>p</sub> ज्ञात करने हेतु वियर प्रवाह कैलकुलेटर का उपयोग करें, और इसकी तुलना इनलेट चैनल की सामान्य गहराई से करें। यदि H<sub>p</sub> सामान्य गहराई से अधिक है, तो ताल बनेगा।';
$ec_lang['rc_notes_4_term']='संदर्भ';
$ec_lang['rc_notes_4_def']='Robinson, K.M., Rice, C.E., and Kadavy, K.C. (1998). "<a target="_blank" href="https://www.fs.usda.gov/biology/nsaec/fishxing/fplibrary/Robinson_1998_Design_of_Rock_Chutes.pdf">तीव्र ढाल चैनल चट्टान अस्तर का डिज़ाइन</a>." <em>Transactions of the ASAE</em>, 41(3), 621–626. USDA ARS उसी विधि पर आधारित एक <a target="_blank" href="https://data.nal.usda.gov/dataset/rock-chute-design">Excel स्प्रेडशीट</a> भी प्रकाशित करता है।';
// Sketch labels
$ec_lang['rc_sketch_filter']          = 'फ़िल्टर';
$ec_lang['rc_sketch_top_crest_curve'] = 'शीर्ष क्रेस्ट वक्र';
$ec_lang['rc_sketch_outlet_apron']    = 'निर्गम एप्रन';
$ec_lang['rc_sketch_radius']          = 'त्रिज्या';
// Irrigation Pressure Calculator (branch pipe-network pressure/DU estimate). Prefix ip_.
$ec_lang['ip_main_menu']='सिंचाई दाब';
$ec_lang['ip_main_title']='मुफ़्त ऑनलाइन सिंचाई दाब और वितरण एकरूपता कैलकुलेटर';
$ec_lang['ip_main_desc']='परीक्षण शाखा दाब और एकरूपता अनुमान';
$ec_lang['ip_h_supply']='आपूर्ति दाब';
$ec_lang['ip_elev_supply']='आपूर्ति स्तर, z<sub>supply</sub>';
$ec_lang['ip_q_design']='उत्सर्जक डिज़ाइन प्रवाह, q<sub>design</sub>';
$ec_lang['ip_h_design']='उत्सर्जक डिज़ाइन दाब';
$ec_lang['ip_x']='<span class="ec-help" title="मानक गैर-क्षतिपूरक उत्सर्जकों के लिए 0.5; दाब-क्षतिपूरक उत्सर्जकों के लिए लगभग 0">उत्सर्जक निर्वहन घातांक, x <span class="ec-tip">?</span></span>';
$ec_lang['ip_reach_table_heading']='परीक्षण पथ';
$ec_lang['ip_group_reach']='खंड';
$ec_lang['ip_group_upstream']='ऊर्ध्वप्रवाह';
$ec_lang['ip_group_downstream']='अनुप्रवाह';
$ec_lang['ip_group_loss']='हानि';
$ec_lang['ip_is_lateral']='<span class="ec-help" title="चयनित: यह खंड परीक्षण पार्श्व नली का एक खंड है, जिसे व्यक्तिगत उत्सर्जकों द्वारा निकाला जाता है। अचयनित: यह खंड एक मुख्य नली है, केवल परीक्षण पथ पर न होने वाली पार्श्व नलियों को प्रवाह पास करता है।">पार्श्व <span class="ec-tip">?</span></span>';
$ec_lang['ip_count']='<span class="ec-help" title="पार्श्व नली पंक्तियाँ: केवल इस खंड में उत्सर्जक। मुख्य नली पंक्तियाँ: इस खंड से शाखा लेने वाली अन्य पार्श्व नलियों पर कुल उत्सर्जक। परीक्षण पार्श्व नली के अपने निकालने के ठीक स्थान पर खंड के लिए, इसमें मुख्य नली के साथ उस बिंदु के बाद कोई भी पार्श्व नली, या समान जंक्शन साझा करने वाली (उदा. विपरीत-पक्ष की पार्श्व नली) भी शामिल है — उनका प्रवाह भी इसी खंड से शाखा लेता है।">उत्सर्जक <span class="ec-tip">?</span></span>';
$ec_lang['ip_length']='L';
$ec_lang['ip_diameter']='D';
$ec_lang['ip_roughness']='e';
$ec_lang['ip_elev_ds']='<span class="ec-help" title="इस खंड का डाउनस्ट्रीम-छोर स्तर। आंतरिक पंक्तियों में वैकल्पिक (रिक्त छोड़ने पर समतल / ऊपर के नोड के समान डिफ़ॉल्ट)। अंतिम पंक्ति में आवश्यक: वह मान अंतिम उत्सर्जक का स्तर है, जो सीधे आवश्यक आपूर्ति दाब निर्धारित करता है।">DS स्तर <span class="ec-tip">?</span></span>';
$ec_lang['ip_elev_ds_missing_warn']='अंतिम उत्सर्जक स्तर (अंतिम पंक्ति) रिक्त छोड़ दी गई और समतल को डिफ़ॉल्ट दिया गया — सटीक परिणाम के लिए इसे दर्ज करें';
$ec_lang['ip_press']='दाब';
$ec_lang['ip_hf']='h<sub>f</sub>';
$ec_lang['ip_hm']='h<sub>m</sub>';
$ec_lang['ip_hl']='<span class="ec-help" title="खंड की कुल हानि, h_f + h_m">h<sub>L</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_pressure_warn']='कम/नकारात्मक दाब — अवायुमंडलीय स्थितियों के लिए जाँचें';
$ec_lang['ip_pressure_warn_short']='कम';
$ec_lang['ip_pressure_high']='उच्च दाब वाले स्थानों को दाब-न्यूनीकरण की आवश्यकता होती है';
$ec_lang['ip_pressure_high_short']='उच्च';
$ec_lang['ip_max_head']='अधि. अनुज्ञेय पाइप दाब';
$ec_lang['ip_max_head_tip']='जिन लाइनों का दाब इस मान से अधिक है, उन्हें चिह्नित किया जाता है। उच्च-दाब जाँच छोड़ने के लिए रिक्त छोड़ें।';
$ec_lang['ip_h_far']='अंतिम उत्सर्जक दाब';
$ec_lang['ip_q_supply']='<span class="ec-help" title="केवल मॉडल किए गए परीक्षण पथ में प्रवेश करने वाला प्रवाह — पूरे क्षेत्र/प्रणाली के लिए नीचे अनुप्रयोग डिज़ाइन में Q_zone देखें।">परीक्षण पथ आपूर्ति प्रवाह, Q<sub>supply</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_critical']='अंतिम उत्सर्जक प्रवाह, q<sub>last</sub>';
$ec_lang['ip_q_avg_lateral']='औसत उत्सर्जक प्रवाह (परीक्षण पार्श्व), q<sub>avg</sub>';
$ec_lang['ip_dp_avg']='<span class="ec-help" title="विशिष्ट पार्श्व इस परीक्षण पार्श्व की तुलना में कितने अधिक (या कम) दाब पर चलता है, इसका अनुमान। परीक्षण पार्श्व को जानबूझकर सबसे बुरी स्थिति माना जाता है, इसलिए इसका अपना औसत क्षेत्र औसत का न्यून अनुमान है — 0 पर छोड़ने पर, नीचे एकरूपता जाँच और अनुप्रयोग-डिज़ाइन के आंकड़े परीक्षण पार्श्व के अपने (संभवतः आशावादी) औसत का ज्यों-का-त्यों उपयोग करते हैं।">अनु. ∆दाब, औसत बनाम परीक्षण पार्श्व <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_avg_field']='<span class="ec-help" title="q_avg_lateral का प्रत्येक पार्श्व पंक्ति के दाब पर, ऊपर दर्ज किए गए दाब अंतर सहित, पुनर्मूल्यांकन — परीक्षण पार्श्व के प्रतिनिधि न होकर सबसे बुरी स्थिति माने जाने को सुधारने का प्रयास। यह नीचे एकरूपता जाँच और अनुप्रयोग-डिज़ाइन खंड दोनों को इनपुट करता है।">अनु. क्षेत्र-औसत उत्सर्जक प्रवाह, q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_du_estimate']='<span class="ec-help" title="अंतिम उत्सर्जक का परिकलित प्रवाह, अनुमानित क्षेत्र-औसत उत्सर्जक प्रवाह से विभाजित — यह मानक निम्न-चतुर्थांश वितरण एकरूपता (निम्न-समूह औसत ÷ जनसंख्या माध्य) का सन्निकटन है; लेकिन यह एक पूर्ण-क्षेत्र सांख्यिकीय नमूने के बजाय एक छोटे मॉडल किए गए नमूने और उपयोगकर्ता-अनुमानित सुधार पर आधारित है। 1 पर या उससे ऊपर के मान संभव और मान्य हैं: इनका अर्थ केवल यह है कि अंतिम उत्सर्जक का दाब अनुमानित क्षेत्र औसत पर या उससे ऊपर है, इसलिए न्यूनतम दाब का बिंदु कोई अन्य उत्सर्जक है। ऐसा इसलिए हो सकता है क्योंकि अंतिम उत्सर्जक निचली भूमि पर है या क्योंकि ऊपर का ∆दाब अनुमान बहुत छोटा है।">एकरूपता जाँच, q<sub>last</sub>/q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_worst_case_warn']='परीक्षण उत्सर्जक पर दाब ≥ आपूर्ति दाब है। यह शायद सबसे बुरी स्थिति वाला उत्सर्जक नहीं है, या पाइपों को छोटा किया जा सकता है।';
$ec_lang['ip_q_ratio']='<span class="ec-help" title="यह हमारे मानक एकरूपता माप के सन्निकटन से भिन्न है।">अंतिम उत्सर्जक प्रवाह ÷ डिज़ाइन प्रवाह, q<sub>last</sub>/q<sub>design</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_no_solution']='कोई समाधान नहीं: आवश्यक आपूर्ति दाब दर्ज किए गए आपूर्ति दाब से अधिक है। आपूर्ति दाब बढ़ाएँ, माँग कम करें, या एक बड़ी पाइप का उपयोग करें।';
$ec_lang['ip_notes_1_def']='अंतिम (सबसे दूरस्थ) उत्सर्जक पर दाब का अनुमान लगाता है, फिर ऊर्जा ग्रेड लाइन को आपूर्ति की ओर वापस, खंड दर खंड, घर्षण और स्थानीय हानियों को जोड़ते हुए आगे बढ़ाता है। स्तर और वेग हेड को प्रत्येक नोड पर घटाकर वहाँ का वास्तविक दाब रिपोर्ट किया जाता है। अनुमानित दूर-छोर दाब को तब तक समायोजित किया जाता है (समद्विभाजन द्वारा) जब तक कि गणना की गई आवश्यक आपूर्ति दाब दर्ज की गई आपूर्ति दाब से मेल न खाए — यह मैनिंग पाइप प्रवाह कैलकुलेटर के पाइप-प्रवाह समाधानकर्ता द्वारा संबोधित की गई वही बंद-लूप समस्या है, जिसे एक शाखायुक्त नेटवर्क तक विस्तारित किया गया है।';
$ec_lang['ip_notes_2_term']='मुख्य बनाम पार्श्व खंड';
$ec_lang['ip_notes_2_def']='प्रत्येक पंक्ति आपूर्ति से अंतिम उत्सर्जक तक एकल हाइड्रॉलिक रूप से सबसे बुरी पथ (परीक्षण पथ) पर एक खंड है। एक मुख्य खंड केवल परीक्षण पथ पर न होने वाली पार्श्व नलियों को प्रवाह पास करता है, इसलिए इसकी निकासी एक सरल गुणा है (डिज़ाइन प्रवाह × खंड की कुल उत्सर्जक संख्या) — कोई स्थानीय दाब संवेदनशीलता नहीं। मुख्य नली एक साझा ट्रंक पाइप है, इसलिए मुख्य नली के उस खंड में जो परीक्षण पार्श्व नली पर समाप्त होता है, न केवल अपने स्वयं के छोरों के बीच की पार्श्व नलियाँ शामिल होनी चाहिए, बल्कि उस बिंदु से आगे मुख्य नली पर स्थित कोई भी पार्श्व नली, या समान जंक्शन साझा करने वाली (उदा. विपरीत-पक्ष की पार्श्व नली) भी शामिल होनी चाहिए — उनका प्रवाह अलग होने से पहले इसी खंड से होकर गुजरता है, चाहे वे इस तालिका में कहीं भी दिखें या न दिखें। एक पार्श्व खंड स्वयं परीक्षण पार्श्व नली का एक भाग है: उत्सर्जक निर्वहन वास्तविक स्थानीय दाब से q = k·H<sup>x</sup> के माध्यम से परिकलित होता है, और घर्षण हानि को Christiansen के F(n) कारक द्वारा घटाया जाता है ताकि खंड में प्रत्येक उत्सर्जक द्वारा जल निकालने के साथ प्रवाह घटने को ध्यान में रखा जा सके।';
$ec_lang['ip_notes_3_term']='सीमाएँ';
$ec_lang['ip_notes_3_def']='एक निश्चित आपूर्ति दाब (कोई पंप कर्व नहीं), केवल एक परीक्षण पथ (पूरा खेत नहीं), और एक 2-पैरामीटर उत्सर्जक कर्व (दाब-क्षतिपूरक उत्सर्जक का सन्निकटन करने के लिए घातांक को 0 के निकट सेट करें) को मॉडल करता है। दो भिन्न एकरूपता अनुपात रिपोर्ट किए जाते हैं, जिन्हें जानबूझकर अलग रखा गया है: q<sub>last</sub>/q<sub>avg,field</sub> मानक निम्न-चतुर्थांश वितरण एकरूपता (निम्न-समूह औसत ÷ जनसंख्या माध्य) का सन्निकटन है; लेकिन यह मानक पूर्ण-क्षेत्र सांख्यिकीय नमूने के बजाय एक छोटे मॉडल किए गए नमूने और उपयोगकर्ता-अनुमानित सुधार पर आधारित है। साथ ही, परीक्षण पार्श्व को जानबूझकर सबसे बुरी स्थिति माना जाता है, इसलिए इसका कच्चा, असुधारित औसत वास्तविक क्षेत्र औसत को कम आंकेगा और एकरूपता को वास्तविकता से बेहतर दिखाएगा; ∆दाब इनपुट विशेष रूप से इस पूर्वाग्रह का प्रतिकार करने के लिए मौजूद है। एकरूपता के लिए 1 पर या उससे ऊपर के मान अब भी संभव हैं: इनका अर्थ केवल यह है कि अंतिम उत्सर्जक का दाब अनुमानित क्षेत्र औसत पर या उससे ऊपर है, इसलिए न्यूनतम दाब का बिंदु कोई अन्य उत्सर्जक है। ऐसा इसलिए हो सकता है क्योंकि अंतिम उत्सर्जक निचली भूमि पर है या क्योंकि ∆दाब अनुमान बहुत छोटा है। q<sub>last</sub>/q<sub>design</sub> निर्माता के रेटेड प्रवाह के विरुद्ध एक भिन्न, गैर-एकरूपता जाँच है — यह समग्र रूप से अधिक- या कम-दाबित प्रणाली का पता लगाने के लिए उपयोगी है, लेकिन यह एकरूपता संख्या के साथ पढ़ी जाने वाली एक अलग जाँच है, क्योंकि डिज़ाइन/रेटेड प्रवाह का प्रणाली के वास्तविक माध्य परिचालन दाब से कोई आवश्यक संबंध नहीं है।';
$ec_lang['ip_notes_4_def']='Christiansen, J.E. (1942). "Irrigation by sprinkling." California Agricultural Experiment Station Bulletin 670. सूक्ष्म-सिंचाई डिज़ाइन के लिए ASAE/ASABE मानक समान बहु-आउटलेट घर्षण-हानि पद्धति का उपयोग करते हैं।';
$ec_lang['ip_notes_5_term']='अनुप्रयोग डिज़ाइन';
$ec_lang['ip_notes_5_def']='अनुप्रयोग दर और प्रणाली/क्षेत्र प्रवाह अनुमानित क्षेत्र-औसत उत्सर्जक प्रवाह (q<sub>avg,field</sub> — परीक्षण पार्श्व का अपना औसत, दर्ज किए गए ∆दाब अनुमान से सुधारा गया) का उपयोग करते हैं, न कि किसी अनुमानित दर का: PR = q<sub>avg,field</sub> / A<sub>e</sub>, जो सुधारे गए मॉडल किए गए मान से संचालित है। रिक्ति और प्रणाली-व्यापी पार्श्व/उत्सर्जक गणना यहाँ अलग इनपुट हैं क्योंकि परीक्षण पथ केवल एक सबसे बुरी स्थिति वाली शाखा को मॉडल करता है, खेत की हर पार्श्व नली को नहीं।';



// --- Branched Pipe Network (bpn_) --- English source ---
$ec_lang['bpn_main_menu']='शाखायुक्त पाइप नेटवर्क';
$ec_lang['bpn_main_title']='मुफ़्त ऑनलाइन शाखायुक्त पाइप नेटवर्क दाब कैलकुलेटर (कोई लूप नहीं)';
$ec_lang['bpn_main_desc']='शाखायुक्त (वृक्ष) पाइप नेटवर्क प्रवाह और दाब';
// Edited by TGH 2026-09-07
$ec_lang['bpn_h_source_tip']='स्थिर आपूर्ति हेड: शून्य प्रवाह पर स्रोत हेड। आपूर्ति स्तर से ऊपर जलाशय या टैंक का जल स्तर, या पंप का शटऑफ हेड। पंप या परिवर्तनशील-आपूर्ति कर्व को परिभाषित करने के लिए आपूर्ति बिंदु 2 और 3 जोड़ें; उपकरण डिज़ाइन प्रवाह पर हेड पढ़ता है।';
$ec_lang['bpn_elev_source']='आपूर्ति स्तर';
$ec_lang['bpn_q_total']='कुल प्रवाह';
$ec_lang['bpn_q_total_tip']='स्रोत से निकलने वाला कुल प्रवाह (नेटवर्क में सभी माँगों का योग)।';
$ec_lang['bpn_p_min']='न्यूनतम दाब';
$ec_lang['bpn_p_min_tip']='नेटवर्क में कहीं भी सबसे कम अनुप्रवाह दाब; महत्वपूर्ण वितरण बिंदु।';
$ec_lang['bpn_method']='घर्षण विधि';
$ec_lang['bpn_method_hw']='Hazen-Williams';
$ec_lang['bpn_method_dw']='Darcy-Weisbach';
$ec_lang['bpn_method_manning']='Manning';
$ec_lang['bpn_line_table_heading']='पाइप लाइनें';
$ec_lang['bpn_id_tip']='इस पाइप लाइन का नाम। अन्य लाइनें इसे ऊर्ध्वप्रवाह कॉलम में संदर्भित करती हैं।';
$ec_lang['bpn_upstream']='ऊर्ध्वप्रवाह ID';
// Edited by TGH 2026-09-07
$ec_lang['bpn_upstream_tip']='उस लाइन का ID जो इसे प्रवाह देती है। इसके ठीक ऊपर वाली लाइन का अनुसरण करने के लिए रिक्त छोड़ें (एक सामान्य श्रृंखला पाइपलाइन)। किसी भिन्न लाइन से शाखा लेने के लिए यहाँ एक ID दर्ज करें।';
$ec_lang['bpn_roughness_tip']='चुनी गई घर्षण विधि के लिए पाइप खुरदरापन: मैनिंग n, हेज़न-विलियम्स C, या डार्सी-वाइसबाख खुरदरापन ऊँचाई e (एक लंबाई)। सामान्य चिकना प्लास्टिक पाइप: n लगभग 0.009, C लगभग 150, e लगभग 0.0015 mm।';
$ec_lang['bpn_demand']='माँग';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_tip']='इस लाइन के अनुप्रवाह छोर पर पहुँचाया जाने वाला निश्चित प्रवाह।';
$ec_lang['bpn_demand_mult']='माँग गुणक';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_mult_tip']='चरम-माँग या भविष्य-वृद्धि गणना के लिए हर लाइन की माँग को एक साथ गुणा करता है। दर्ज माँगों के लिए 1 का उपयोग करें।';
$ec_lang['bpn_elev_down']='DS स्तर';
// Edited by TGH 2026-09-07
$ec_lang['bpn_q_line']='लाइन प्रवाह';
$ec_lang['bpn_q_line_tip']='इस लाइन द्वारा वहन किया गया कुल प्रवाह: इसकी अपनी माँग जमा हर अनुप्रवाह माँग जिसे यह पूर्ति करती है।';
$ec_lang['bpn_p_down']='DS दाब';
// Edited by TGH 2026-09-07
// Edited by TGH 2026-09-07
$ec_lang['bpn_p_down_tip']='इस लाइन के अनुप्रवाह नोड पर गेज दाब। एक नकारात्मक मान (चिह्नित) अवायुमंडलीय दाब दर्शाता है; डिज़ाइन जाँचें।';
$ec_lang['bpn_sketch_heading']='नेटवर्क आरेख';
$ec_lang['bpn_source_label']='स्रोत';
$ec_lang['bpn_line_problem']='यह लाइन स्रोत से जुड़ी नहीं है: यह किसी अज्ञात ऊर्ध्वप्रवाह ID की ओर इशारा करती है, स्वयं की ओर इशारा करती है, किसी अन्य लाइन द्वारा पहले से उपयोग की गई ID को दोहराती है, या एक लूप बनाती है। जो लाइनें जुड़ी नहीं हैं उन्हें अनसुलझा छोड़ दिया जाता है।';
$ec_lang['bpn_bad_id_short']='अमान्य ID';


$ec_lang['bpn_pressure_warn']='कम/नकारात्मक दाब — अवायुमंडलीय स्थितियों के लिए जाँचें';
$ec_lang['bpn_pressure_warn_short']='कम';
$ec_lang['bpn_notes_1_term']='डिफ़ॉल्ट रूप से श्रृंखला, अपवाद रूप से शाखा';
// Edited by TGH 2026-09-07
$ec_lang['bpn_notes_1_def']='ऊर्ध्वप्रवाह ID रिक्त छोड़ने पर लाइन अपने ऊपर वाली लाइन के पीछे श्रेणी पाइपलाइन के रूप में जुड़ती है। किसी ऊर्ध्वप्रवाह लाइन से शाखा निकालने के लिए उसकी ID दर्ज करें। डिफ़ॉल्ट श्रेणी पाइपलाइन है; वृक्ष केवल वहीं बनता है जहाँ शाखा दर्ज की गई हो।';
$ec_lang['bpn_notes_2_term']='केवल शाखायुक्त नेटवर्क, कोई लूप नहीं';
$ec_lang['bpn_notes_2_def']='हर लाइन की ठीक एक ऊर्ध्वप्रवाह लाइन होती है (वृक्ष)। यह उपकरण लूप युक्त नेटवर्क हल नहीं करता, जिनके लिए पुनरावृत्त विधियों (EPANET या समान) की आवश्यकता होती है। नेटवर्क में कोई लूप न होने के कारण हल प्रत्यक्ष और सटीक होता है।';
$ec_lang['bpn_notes_3_term']='कोई सक्रिय दाब नियंत्रण नहीं';
$ec_lang['bpn_notes_3_def']='आप एक निश्चित स्थानीय-हानि वाल्व (एक k-मान) जोड़ सकते हैं, लेकिन दाब-न्यूनीकरण या दाब-अनुरक्षण वाल्व (PRV/PSV) नहीं। उनकी खुली/बंद स्थिति प्रवाह और दाब पर निर्भर करती है, जिससे पुनरावृत्ति आवश्यक हो जाएगी।';
$ec_lang['bpn_supply2_q']='आपूर्ति प्रवाह 2';
$ec_lang['bpn_supply2_h']='आपूर्ति हेड 2';
$ec_lang['bpn_supply3_q']='आपूर्ति प्रवाह 3';
$ec_lang['bpn_supply3_h']='आपूर्ति हेड 3';
$ec_lang['bpn_supply_pt_tip']='वैकल्पिक आपूर्ति-कर्व बिंदु 2 और 3। पंप, या किसी भी ऐसे स्रोत को मॉडल करने के लिए प्रत्येक के लिए एक प्रवाह और हेड दर्ज करें जिसका हेड अधिक पहुँचाने पर घटता है; उपकरण डिज़ाइन प्रवाह पर हेड पढ़ता है। ऊपर बिंदु 1 शून्य प्रवाह पर स्थिर हेड है। स्थिर जलाशय हेड के लिए 2 और 3 को रिक्त छोड़ें।';
$ec_lang['bpn_h_supply']='आपूर्ति हेड';
$ec_lang['bpn_h_supply_tip']='आपूर्ति कर्व से पढ़ा गया, डिज़ाइन प्रवाह पर स्रोत हेड। जब कर्व समतल हो (एक जलाशय), तो यह दर्ज किए गए स्रोत हेड के बराबर होता है।';
$ec_lang['bpn_supply1_h']='स्थिर आपूर्ति हेड';
$ec_lang['lpn_main_menu']='जल आपूर्ति नेटवर्क';
$ec_lang['lpn_main_title']='EPANET सॉल्वर के साथ मुफ़्त ऑनलाइन जल वितरण नेटवर्क मॉडलिंग';
$ec_lang['lpn_main_desc']='जल आपूर्ति नेटवर्क विश्लेषण: लूप युक्त पाइप नेटवर्क बनाएँ या EPANET फ़ाइलें आयात करें';
$ec_lang['lpn_title_units']='{units} इकाइयाँ';
$ec_lang['lpn_tool_select']='चुनें';
$ec_lang['lpn_tool_add_junction']='जंक्शन';
$ec_lang['lpn_tool_add_reservoir']='जलाशय';
// A TANK is a separate asset from a reservoir (ROADMAP Task 248, 2026-08-14), not a
// reservoir with a level typed into it. A reservoir never runs down; a tank does. A
// steady-state solve cannot tell them apart, which is exactly why the two need different
// names on screen -- the difference is in what happens next, not in this instant.
$ec_lang['lpn_tool_add_tank']='टैंक';
$ec_lang['lpn_tool_add_pipe']='पाइप';
$ec_lang['lpn_tool_add_pump']='पंप';
// A VALVE is a LINK, like a pipe and a pump -- it sits in the line between two nodes, not on a
// node (ROADMAP Task 248 phase 2, 2026-08-14). Four types are offered and the page names each one
// by what it does as well as by the abbreviation an engineer already knows, because the letters
// alone teach nobody and the words alone are longer than a modeller wants to read every time.
$ec_lang['lpn_tool_add_valve']='वाल्व';
$ec_lang['lpn_tool_add_text']='टेक्स्ट';
// Junction and Pipe (Task 719): Tom's WaterCAD command, a junction, a pipe, a junction, a pipe, until Escape.
$ec_lang['lpn_tool_add_chain']='जंक्शन पाइप शृंखला';
$ec_lang['lpn_tool_vertices']='वर्टेक्स';
// ---- CUSTOMERS: metered demands, lumped at the nearest node (ROADMAP Task 247) ----
// **THE FEATURE IS CALLED CUSTOMER AND NOTHING A PERSON READS SAYS METER** (Tom, 2026-09-18:
// *"This feature's name is Customer"*, and *"we are changing 'Meter' to 'Customer' all over in
// the interface"*). The key names still say meter and that is deliberate: renaming 26 translated
// files buys nothing a reader can see. A Customer is OURS -- EPANET has no such object, so there
// is no industry term to defer to. Everything hydraulic in these strings is EPANET's own word all
// the same -- demand, junction, pipe -- because inventing language an engineer does not recognise
// has been struck here three times. "Station along the pipe" is the survey word for a distance
// measured along a route, which is what it is.
$ec_lang['lpn_tool_add_meter']='ग्राहक';
$ec_lang['lpn_tool_add_meter_tip']='ग्राहक का बिंदु निर्दिष्ट करें, फिर उसका कनेक्शन: कोई लिंक या नोड। ग्राहक को दी गई माँग उस लिंक के निकटतम सिरे के नोड में जोड़ी जाती है।';
$ec_lang['lpn_mode_add_meter']='ग्राहक: निर्दिष्ट करें कि ग्राहक कहाँ है, फिर उसे सेवा देने वाला पाइप या नोड चुनें। या रद्द करने के लिए Esc का उपयोग करें।';
$ec_lang['lpn_pane_tab_customers']='ग्राहक';
// The Shape table (Task 779). Closed is a polygon's closure, not a pipe's or valve's status, so it
// is a key of its own and not lpn_field_closed: many languages use different words for the two.
// Points is the column of the Shape's points, "Shape S1, point 2" in lpn_snap_shape_point.
$ec_lang['lpn_pane_tab_shapes']='आकृतियाँ';
$ec_lang['lpn_pane_shape_closed']='बंद';
$ec_lang['lpn_pane_shape_points']='बिंदु';
$ec_lang['lpn_customer_heading']='ग्राहक {id}';
// ROADMAP Task 247. lpn_field_account and lpn_field_account_tip were DELETED 2026-09-19 (Tom:
// "Didn't I say to trash Account number since they can just make a Custom property for that or
// anything else?" and "Since Customer is a pseudo-node, what if we provide existing properties like
// Description and Tag instead of Account number? Then we aren't inventing something, and we incur no
// language debt."). A customer now carries lpn_field_desc and lpn_field_tag, the two identity
// strings every node and link already uses. Do not re-add an account key: a utility that wants a
// field of its own name makes a custom property.
$ec_lang['lpn_field_meter_demand']='प्रति सेवा माँग';
$ec_lang['lpn_field_meter_count']='सेवाओं की संख्या';
$ec_lang['lpn_field_meter_total']='कुल माँग';
$ec_lang['lpn_field_meter_total_tip']='नीचे नामित जंक्शन में जोड़ा गया कुल।';
$ec_lang['lpn_field_meter_pipe']='जुड़ा तत्व';
$ec_lang['lpn_field_meter_pipe_suggest']='निकटतम तत्व {id} है। इस ग्राहक को उससे जोड़ने के लिए यहाँ उसकी ID टाइप करें।';
// Task 247, Tom, 2026-09-25: a service connected exactly to a node reads as a node, never as a
// pipe at station 0 or 100. Shown in place of lpn_field_meter_pipe/station/offset, never beside
// them (renderCustomerFields()).
$ec_lang['lpn_field_meter_node']='से जुड़ा';
$ec_lang['lpn_field_meter_node_tip']='वह जंक्शन जिससे यह ग्राहक जुड़ा है। इसके बजाय किसी पाइप के साथ किसी स्टेशन से सेवा देने के लिए कनेक्शन बिंदु को उस पाइप पर खींचें।';
$ec_lang['lpn_meter_pipe_unknown']='इस प्रोजेक्ट में {id} नाम की कोई चीज़ नहीं है, इसलिए ग्राहक वहीं छोड़ दिया गया जहाँ वह था।';
// ROADMAP Task 247. A customer's demand follows a pattern exactly as a junction's does, so the
// heading is the junction's own whole label reused and only the tip is new: what it says that the
// junction's does not is that the number the pattern multiplies is the TOTAL, count included.
$ec_lang['lpn_meter_pattern_unknown']='इस प्रोजेक्ट में {id} नाम का कोई पैटर्न नहीं है, इसलिए ग्राहक वैसा ही छोड़ दिया गया जैसा वह था।';
$ec_lang['lpn_meter_placed']='ग्राहक {id} जोड़ा गया। इसका विवरण और माँग ग्राहक तालिका में दर्ज करें, या इसके गुण बॉक्स को खोलने के लिए चुनें मोड में इसे चुनें।';
$ec_lang['lpn_field_meter_pipe_tip']='वह तत्व जिससे इस ग्राहक की सेवा जुड़ी है। इसे बदलने के लिए यहाँ या ग्राहक तालिका में किसी अन्य तत्व की ID टाइप करें, या कनेक्शन बिंदु को किसी अन्य तत्व पर खींचें।';
$ec_lang['lpn_field_meter_station']='पाइप पर स्थिति (%)';
$ec_lang['lpn_field_meter_station_tip']='सेवा पाइप के साथ कितनी दूर जुड़ती है, पाइप के पहले नोड से दूसरे नोड तक की प्रतिशत दूरी के रूप में। 0 एक सिरे पर है और 100 दूसरे सिरे पर। पाइप पर बना वृत्त पॉइंटर से यही काम करता है।';
$ec_lang['lpn_field_meter_offset']='पाइप से ऑफ़सेट';
$ec_lang['lpn_field_meter_offset_tip']='पहले नोड से दूसरे की ओर देखने पर, धनात्मक पाइप के दाईं ओर है। यहाँ मान टाइप करने से ग्राहक मुख्य पाइप के दूसरी ओर जा सकता है, और यह सेवा रेखा को हमेशा मुख्य पाइप के लंबवत रखता है।';
$ec_lang['lpn_field_meter_lumped']='नोड में जोड़ा गया';
$ec_lang['lpn_field_meter_lumped_tip']='निकटतम नोड; इस ग्राहक की माँग वहीं जोड़ी जाती है।';
$ec_lang['lpn_node_customers']='ग्राहक माँगें';
$ec_lang['lpn_node_customers_tip']='इस नोड पर जोड़े गए ग्राहकों की सूची, क्योंकि यह उनका निकटतम नोड था। ग्राहक माँगें यहाँ सूचीबद्ध अन्य माँगों के अतिरिक्त हैं। ग्राहक को मानचित्र पर या ग्राहक तालिका में संपादित किया जाता है।';
$ec_lang['lpn_node_customers_sum']='{total} {unit}, ग्राहकों ({n}) से';
$ec_lang['lpn_customer_detached']='⚠ यह ग्राहक किसी पाइप से जुड़ा नहीं है, इसलिए इसकी माँग उत्तरों में शामिल नहीं है। इसे हटाएँ, या एक पाइप खींचें और ग्राहक को उस पर ले जाएँ।';
$ec_lang['lpn_customer_fixed_head']='⚠ उस पाइप के निकटतम सिरे पर एक स्थिर जल-सतह है, इसलिए यह माँग सिमुलेशन को प्रभावित नहीं करती।';
$ec_lang['lpn_customer_node_inactive']='यह ग्राहक एक ऐसे जंक्शन से जुड़ा है जो इस परिदृश्य में निष्क्रिय है, इसलिए इसकी माँग हल में शामिल नहीं है।';
$ec_lang['lpn_customer_detached_count']='किसी पाइप से न जुड़े ग्राहक ({n})। उनकी माँग की गणना नहीं की गई है।';
$ec_lang['lpn_meter_pick_pipe']='अब वह पाइप या नोड चुनें जो इस ग्राहक को सेवा देता है। ग्राहक वहीं रहता है जहाँ आपने उसे रखा है। रद्द करने के लिए Escape दबाएँ।';
$ec_lang['lpn_inp_export_flat_customers']='EPANET फ़ाइल में ग्राहक नहीं होते। इस प्रोजेक्ट के ग्राहकों ({n}) की माँग उस जंक्शन पर माँग पंक्ति के रूप में लिखी जाती है जिससे हर ग्राहक जुड़ा है, और पंक्ति का नाम ग्राहक के टैग से रखा जाता है। फ़ाइल स्वयं ग्राहक को दर्ज नहीं करती: उसका स्थान, उसे सेवा देने वाला पाइप, उस पाइप के किस स्थान पर सेवा जुड़ती है, या वह कितनी सेवाओं का प्रतिनिधित्व करता है। यह जानकारी प्रोजेक्ट में बनी रहती है; इसे रखने के लिए प्रोजेक्ट फ़ाइल सहेजें।';

$ec_lang['lpn_area_hint_window_start']='विंडो का एक कोना निर्दिष्ट करें।';
$ec_lang['lpn_area_hint_window_go']='समाप्त करने के लिए विपरीत कोना निर्दिष्ट करें।';
$ec_lang['lpn_area_hint_lasso_start']='रूपरेखा शुरू करने के लिए एक बिंदु निर्दिष्ट करें।';
$ec_lang['lpn_area_hint_lasso_go']='रूपरेखा खींचने के लिए घुमाएँ। समाप्त करने के लिए अंतिम बिंदु निर्दिष्ट करें।';
$ec_lang['lpn_area_hint_polygon_start']='बहुभुज क्षेत्र का पहला कोना निर्दिष्ट करें। समाप्त करने के लिए डबल-क्लिक करें।';
$ec_lang['lpn_area_hint_polygon_go']='हर कोना निर्दिष्ट करें। समाप्त करने के लिए अंतिम कोने पर डबल-क्लिक करें।';
// Tom, 2026-09-08, his own sentence: *"Hold Shift during selection to preserve the existing
// selection set and toggle (add/remove) affected assets."* Reworded so "toggle" needs no gloss.
$ec_lang['lpn_area_hint_shift']='चुनते समय Shift दबाए रखें ताकि मौजूदा चयन के साथ जारी रखा जा सके, जो आप चुनें उसे जोड़ते या हटाते (टॉगल करते) हुए।';
// On a finger a window or a lasso is press, drag, lift (Tom, 2026-09-08); the polygon keeps its
// taps and its own two sentences above.
$ec_lang['lpn_area_hint_touch_start']='मानचित्र पर दबाएँ और जो चाहें उसके चारों ओर खींचें, फिर उठा लें।';
$ec_lang['lpn_area_hint_touch_go']='जो चाहें उसके चारों ओर खींचें, फिर समाप्त करने के लिए उठा लें।';
// The bubble's own dismissal (Tom, 2026-09-08: *"we better make the area help bubble
// dismissable with a 'Show this' checkbox"*). His words, unchanged. The way back is the
// Settings row below, because a checkbox that hides the box it sits in cannot undo itself.
$ec_lang['lpn_area_hint_show']='इसे दिखाएँ';
$ec_lang['lpn_multi_title']='{n} चयनित';
$ec_lang['lpn_multi_varies']='विभिन्न';
$ec_lang['lpn_multi_applied']='{n} पर {prop} सेट किया गया।';
$ec_lang['lpn_multi_no_fields']='इनमें कुछ भी ऐसा नहीं है जिसे यहाँ एक साथ सेट किया जा सके।';
$ec_lang['lpn_pane_pasted']='पेस्ट किए गए सेल ({n})। न बदले गए सेल ({skipped})।';
// Added after "This network has none of these yet." on an empty table, which is where a paste lands.
$ec_lang['lpn_pane_paste_here']='इस क्षेत्र को चुनें और पंक्तियाँ जोड़ने के लिए स्प्रेडशीट से पेस्ट करें।';
// Asked before a paste as plain text (Ctrl+Shift+V, the one paste that can change IDs) would change the ID of {n} rows
// that already exist; the buttons are Paste and Cancel. Tom asked it to say what will happen (2026-12-21).
$ec_lang['lpn_pane_paste_ids_differ']='इस पेस्ट से बदलने वाली ID ({n})। उन पंक्तियों का नाम बदलने के लिए पेस्ट पर क्लिक करें। कुछ न बदलने के लिए रद्द करें पर क्लिक करें।';
// A paste that would add rows is refused whole when any row fails. {reasons} is one or more of the
// Row sentences below, each naming the row of the pasted block, counted from 1.
$ec_lang['lpn_pane_paste_refused']='कुछ भी पेस्ट नहीं हुआ। {reasons}';
$ec_lang['lpn_pane_paste_more']='समस्या वाली पंक्तियाँ जो यहाँ नहीं दिखाई गईं: {n}।';
$ec_lang['lpn_pane_paste_no_id']='पंक्ति {row}: एक नई पंक्ति को ID चाहिए।';
$ec_lang['lpn_pane_paste_bad_id']='पंक्ति {row}: ID {id} में स्पेस या उद्धरण चिह्न है।';
$ec_lang['lpn_pane_paste_id_taken']='पंक्ति {row}: ID {id} पहले से उपयोग में है।';
$ec_lang['lpn_pane_paste_id_twice']='पंक्ति {row}: ID {id} इस पेस्ट में दो बार उपयोग हुई है।';
// {first} and {second} are the project's two coordinate names, such as Latitude and Longitude.
$ec_lang['lpn_pane_paste_no_position']='पंक्ति {row}: एक नए नोड को {first} और {second} दोनों चाहिए।';
$ec_lang['lpn_pane_paste_no_ends']='पंक्ति {row}: एक नए लिंक को एक से नोड और एक तक नोड चाहिए।';
$ec_lang['lpn_pane_paste_no_node']='पंक्ति {row}: नोड {id} अभी मौजूद नहीं है। पहले अपने नोड पेस्ट करें, फिर अपने लिंक।';
$ec_lang['lpn_pane_paste_same_ends']='पंक्ति {row}: से और तक एक ही नोड हैं।';
// {text} is what was pasted and {col} is the column heading, with its unit, such as Diameter (in).
$ec_lang['lpn_pane_paste_bad_cell']='पंक्ति {row}: {text} एक मान्य {col} नहीं है।';
// A new Text's position, the same rule paste-creates-rows gives a new node ({first}/{second} are
// the project's two coordinate names).
$ec_lang['lpn_pane_paste_text_no_position']='पंक्ति {row}: एक नए टेक्स्ट को {first} और {second} दोनों चाहिए।';
// {id} is what the Text table's own Attached to cell named.
$ec_lang['lpn_pane_paste_no_anchor']='पंक्ति {row}: {id} अभी इस नेटवर्क में कोई नोड या पाइप नहीं है। पहले इसे पेस्ट करें, फिर यह टेक्स्ट।';
$ec_lang['lpn_pane_paste_customer_no_position']='पंक्ति {row}: एक नए ग्राहक को {first} और {second} दोनों चाहिए।';
$ec_lang['lpn_pane_paste_shape_no_points']='पंक्ति {row}: एक नई आकृति के लिए उसके बिंदु आवश्यक हैं।';
// {pair} is the Points heading's own pair in this project's axis words: X/Y, N/E or Lat/Lon.
$ec_lang['lpn_pane_paste_shape_bad_points']='पंक्ति {row}: {text} बिंदुओं की सूची नहीं है। हर बिंदु को {pair} के रूप में लिखें, दशमलव चिह्न के रूप में दशमलव बिंदु (.) के साथ, और बिंदुओं को | से अलग करें।';
$ec_lang['lpn_pane_paste_shape_closed_few']='पंक्ति {row}: एक बंद आकृति में कम से कम तीन बिंदु होने चाहिए।';
$ec_lang['lpn_pane_paste_no_customer_ref']='पंक्ति {row}: एक नए ग्राहक को जुड़ा हुआ पाइप या नोड चाहिए।';
$ec_lang['lpn_pane_paste_no_pipe']='पंक्ति {row}: पाइप {id} अभी मौजूद नहीं है। पहले अपने पाइप पेस्ट करें, फिर अपने ग्राहक।';
$ec_lang['lpn_pane_paste_no_customer_node']='पंक्ति {row}: नोड {id} अभी मौजूद नहीं है। पहले अपने जंक्शन पेस्ट करें, फिर अपने ग्राहक।';
$ec_lang['lpn_pane_paste_customer_node_no_pipe']='पंक्ति {row}: नोड {id} के पास ग्राहक को जोड़ने के लिए कोई पाइप नहीं है।';
$ec_lang['lpn_pane_filled']='नीचे भरे गए सेल ({n})। न बदले गए सेल ({skipped})।';
$ec_lang['lpn_pane_filldown']='नीचे भरें';
$ec_lang['lpn_pane_delete_element']='तत्व हटाएँ';
$ec_lang['lpn_pane_delete_elements']='तत्व हटाएँ';
$ec_lang['lpn_pane_fill_none']='इस चयन में कुछ भी नीचे नहीं भरा जा सकता।';
$ec_lang['lpn_pane_ctrlenter_filled']='भरे गए सेल ({n})। न बदले गए सेल ({skipped})।';
$ec_lang['lpn_pane_hide_col']='यह कॉलम छिपाएँ';
$ec_lang['lpn_pane_hide_cols']='ये कॉलम छिपाएँ';
$ec_lang['lpn_pane_show_all_cols']='सभी कॉलम दिखाएँ';
$ec_lang['lpn_pane_sort_asc']='आरोही क्रम में क्रमबद्ध करें';
$ec_lang['lpn_pane_sort_desc']='अवरोही क्रम में क्रमबद्ध करें';
$ec_lang['lpn_pane_manage_cols']='कॉलम प्रबंधित करें…';
$ec_lang['lpn_pane_manage_cols_title']='कॉलम प्रबंधित करें';
$ec_lang['lpn_pane_manage_cols_show']='दिखाएँ';
$ec_lang['lpn_pane_manage_cols_up']='ऊपर ले जाएँ';
$ec_lang['lpn_pane_manage_cols_down']='नीचे ले जाएँ';
$ec_lang['lpn_pane_manage_cols_top']='आरंभ में ले जाएँ';
$ec_lang['lpn_pane_manage_cols_bottom']='अंत में ले जाएँ';
$ec_lang['lpn_pane_manage_cols_width']='चौड़ाई (em)';
$ec_lang['lpn_pane_width_tip']='स्तंभ की चौड़ाई इस ब्राउज़र में सहेजी जाती है, प्रोजेक्ट में नहीं। डिफ़ॉल्ट चौड़ाई बहाल करने के लिए स्तंभ विभाजक पर डबल-क्लिक करें।';
$ec_lang['lpn_pane_colmenu_tip']='कॉलम छिपाएँ या प्रबंधित करें';
$ec_lang['lpn_tool_area_window']='एक विंडो चुनें';
$ec_lang['lpn_tool_area_lasso']='एक लैसो चुनें';
$ec_lang['lpn_tool_area_polygon']='एक बहुभुज चुनें';
$ec_lang['lpn_tool_delete']='हटाएँ';
$ec_lang['lpn_tool_zoom_extent']='पूरा चित्र दिखाएँ';
$ec_lang['lpn_tool_zoom_selection']='चयन पर ज़ूम करें';
$ec_lang['lpn_tool_zoom_window']='ज़ूम विंडो';
$ec_lang['lpn_zoom_in']='ज़ूम इन';
$ec_lang['lpn_zoom_out']='ज़ूम आउट';
$ec_lang['lpn_field_text_bold']='मोटा (बोल्ड) टेक्स्ट';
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
$ec_lang['lpn_field_text_anchor']='किससे जुड़ा';
$ec_lang['lpn_field_text_align']='क्षैतिज संरेखण';
$ec_lang['lpn_field_text_align_left']='बाएँ';
$ec_lang['lpn_field_text_align_center']='मध्य';
$ec_lang['lpn_field_text_align_right']='दाएँ';
$ec_lang['lpn_field_text_valign']='ऊर्ध्वाधर संरेखण';
$ec_lang['lpn_field_text_valign_top']='ऊपर';
$ec_lang['lpn_field_text_valign_middle']='बीच';
$ec_lang['lpn_field_text_valign_bottom']='नीचे';
$ec_lang['lpn_field_text_rotation']='कोण (डिग्री)';
$ec_lang['lpn_field_text_match_pipe']='निकटतम लिंक के कोण पर घुमाएँ';
$ec_lang['lpn_field_text_flip']='180° घुमाएँ';
// A Text object may follow a junction, reservoir or tank, or a station along a pipe, pump or
// valve (Task 502). This row names what it is following. OUR VOCABULARY: the element is a Text.
$ec_lang['lpn_field_text_attached']='संलग्न किया गया';
// **THE TIP CARRIES THE MISSING ROWS** (Tom, 2026-09-08: *"in its properties, there are no
// alignment selectors. An old text does have alignment selectors."*). A Text placed near a node or
// a pipe follows it, and an attached Text is not offered the two alignment rows (his own 2026-08-18
// ruling: the leader decides). Nothing said so, so two Texts that look alike offered different
// controls; this row already states the attachment, so it is where the consequence belongs.
$ec_lang['lpn_field_text_attached_tip']='यह टेक्स्ट किसी तत्व के इतना पास रखा गया था कि वह उसके साथ चलता है और उसका एक लीडर होता है। लीडर पर मौजूद टेक्स्ट अपना क्षैतिज और ऊर्ध्वाधर संरेखण उस दिशा से लेता है जिस ओर वह स्थित है, इसलिए संलग्न रहते समय ये दो पंक्तियाँ उपलब्ध नहीं होतीं।';
// **A JUNCTION'S OWN EMITTER, THE ROW THAT WAS MISSING** (Task 191; Tom, 2026-09-08: *"emitter
// coeff. ... should be under Node properties."*). EPANET states the coefficient per junction and
// the exponent once for the whole model, which is why only the second had a control.
// runtime: units appended -- the page writes the flow and pressure unit tokens after the label, so
// the value names no unit itself.
$ec_lang['lpn_field_emitter']='उत्सर्जक गुणांक';
$ec_lang['lpn_field_emitter_tip']='दाब पर निर्भर एक अतिरिक्त बहिर्वाह, स्प्रिंकलर, खुले आउटलेट, या मॉडल की गई रिसाव के लिए। इससे निकलने वाला प्रवाह यह गुणांक गुणा दाब की उत्सर्जक घातांक तक घात है, जो पूरे नेटवर्क के लिए Settings, Calculation, Hydraulics के अंतर्गत एक बार सेट होता है। सामान्य जंक्शन पर इसे खाली छोड़ दें।';
$ec_lang['lpn_field_elev']='स्तर';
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
$ec_lang['lpn_field_head']='हेड';
// 'head' is a documented trap term in glossary.json (anatomical head; pressure). The tip says
// outright that it is a height and not a pressure, which is the exact confusion the glossary's
// avoid list guards against.
$ec_lang['lpn_field_head_tip']='जलाशय में जल-सतह का स्तर, ऊँचाई के रूप में मापा गया, दाब के रूप में नहीं। इसे खाली छोड़ने पर जल-सतह जलाशय के स्तर पर मानी जाती है।';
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
$ec_lang['lpn_field_tank_base_elev']='तल का स्तर';
$ec_lang['lpn_field_tank_base_elev_tip']='टैंक के तल का स्तर, जिससे जल गहराई और आयतन मापे जाते हैं। खाली छोड़ने पर तल भू-स्तर पर माना जाता है।';
$ec_lang['lpn_tank_ground_elev_tip']='टैंक स्थल का भू-स्तर। टैंक पर दाब यहीं से मापा जाता है, जैसे जंक्शन पर।';
$ec_lang['lpn_field_tank_level']='आरंभिक गहराई';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_level_tip']='टैंक में खड़े जल की गहराई, टैंक के तल से ऊपर की ओर मापी गई। जल-सतह टैंक के तल के स्तर और इस गहराई का योग है।';
$ec_lang['lpn_field_tank_minlevel']='न्यूनतम जल गहराई';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_minlevel_tip']='वह जल गहराई जिस पर टैंक को खाली माना जाता है, टैंक के तल से ऊपर की ओर मापी गई।';
$ec_lang['lpn_field_tank_maxlevel']='अधिकतम जल गहराई';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_maxlevel_tip']='वह जल गहराई जिस पर टैंक को भरा माना जाता है, टैंक के तल से ऊपर की ओर मापी गई।';
$ec_lang['lpn_field_tank_diameter']='टैंक व्यास';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_diameter_tip']='टैंक की एक ओर से दूसरी ओर तक की चौड़ाई। यह स्तर की उन्हीं इकाइयों में है, पाइप व्यास की इकाइयों में नहीं। यह तय करता है कि किसी दी गई गहराई में कितना जल समाता है।';
// 'head' is a documented trap term in glossary.json. This tip names it as a level, which is the
// same guard lpn_field_head_tip carries for the reservoir.
// Edited by TGH 2026-09-07
$ec_lang['lpn_tank_head_tip']='टैंक में जल-सतह का स्तर: तल का स्तर और जल गहराई का योग।';
$ec_lang['lpn_close']='बंद करें';
// The corner buttons beside every standing box's X (Task 441). Each is an icon-only button, so the
// value is its name: the hover tip and the screen reader's label at once. Auto-hide is a toggle and
// says its state through aria-pressed, so one wording serves both states (AutoCAD's own word).
$ec_lang['lpn_dock_left']='मानचित्र के बाईं ओर डॉक करें';
$ec_lang['lpn_dock_right']='मानचित्र के दाईं ओर डॉक करें';
$ec_lang['lpn_dock_float']='फ़्लोट';
$ec_lang['lpn_dock_autohide']='ऑटो-हाइड';
// The property popup's own name, in its drag bar (Tom, 2026-09-08: *"maybe the right title is
// 'Properties'"*). It names the BOX, not the element in it: lpn_popup_title below the bar carries
// the element's id and its rename box, and the two are read one under the other.
$ec_lang['lpn_popup_boxtitle']='गुण';
// What a docked Properties box says while nothing is selected: it stays in its dock (Tom, 2026-10-07).
$ec_lang['lpn_popup_none']='कुछ भी चयनित नहीं है। गुण देखने के लिए मानचित्र पर कोई तत्व चुनें।';
$ec_lang['lpn_empty_hint']='किसी उदाहरण को खोलने के लिए File, New project का उपयोग करें। या टूलबार से जलाशय, जंक्शन और पाइप जोड़कर शुरू करें।';
// ROADMAP Task 647, Tom 2026-09-13: a project with elements, none of which the current view can
// see, reads exactly like a lost project unless something says otherwise. Shown in a centred
// overlay on the map (see #lpn_offscreen_notice in Looped-Network.php), paired with a "Zoom to
// fit" button that reuses lpn_tool_zoom_extent rather than a second copy of that string.
$ec_lang['lpn_offscreen_intact']='आपका नेटवर्क सही-सलामत है।';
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
$ec_lang['lpn_examples_welcome']='EPANET सॉल्वर के साथ जल आपूर्ति नेटवर्क मॉडलिंग में आपका स्वागत है';
$ec_lang['lpn_examples_heading']='किसी उदाहरण की प्रति खोलें';
$ec_lang['lpn_examples_sub']='हर उदाहरण प्रति के रूप में खुलता है। इसे संपादित करके सहेजें, या दोबारा शुरू करने के लिए नई प्रति खोलें।';
$ec_lang['lpn_examples_open']='खोलें';
$ec_lang['lpn_examples_menu']='उदाहरण खोलें…';
$ec_lang['lpn_examples_blank']='या यहाँ से शुरू करें';
// The SAME exit, worded for the other way in, is lpn_close (Task 699 merged its own 'Close' key
// into it). Opened from File the user already has work on screen, so "start with a blank map"
// reads as "discard it" and they do not dare press the only button that leaves (Tom, 2026-08-17:
// "I can't back out of the gallery... I am forced to open an example"). Closing never touches a
// project either way.
$ec_lang['lpn_examples_size']='नोड: {nodes}, लिंक: {links}';
$ec_lang['lpn_examples_failed']='उदाहरण लोड नहीं हो सके। ड्राइंग शुरू करने के लिए File, New project का उपयोग करें।';
$ec_lang['lpn_examples_loading']='उदाहरण लोड हो रहे हैं…';
// Two new Help rows (Tom, 2026-08-14). "Fix something" is a VERB, which is the point: it invites
// the small correction people actually send -- a wrong word, a bad number -- rather than sounding
// like a request for money or code, which is what "Contribute" reads as to most visitors. It opens
// contact.php, the same place the old page-bottom invitation went.
$ec_lang['lpn_help_fix']='कुछ ठीक करें';
$ec_lang['lpn_help_notes']='इस पृष्ठ पर टिप्पणियाँ';
$ec_lang['lpn_guide_about_heading']='इस कैलकुलेटर के बारे में';
$ec_lang['lpn_guide_group_from']='{menu} से';
$ec_lang['lpn_guide_menu_named']='{menu} मेनू';
// **THE NEW BOX, TASK 745** (Tom, 2026-09-29: reorganize Help into three groups, with a new
// "Tables and Hotkeys" box gathering all table help and all keyboard shortcuts). One key names
// both the Help row and the box's own title bar, the same pattern lpn_help_notes already carries
// for the Notes box.
$ec_lang['lpn_help_hotkeys']='तालिकाएँ और कीबोर्ड शॉर्टकट';
// **THE USER GUIDE** (Tom, 2026-10-06: "Maybe items 2 and 3 combined into a simple User Manual or
// whatever the 2026 thing is?"; Ida's design). Names both the Help row and the box's title bar. It
// replaces lpn_help_hotkeys and the Help > Toolbar fly-out (lpn_help_icons, which still heads the
// box's Toolbar section).
$ec_lang['lpn_help_manual']='मार्गदर्शिका';
// The Guide's contents rail, its search, its Boxes section and the "?" in every box's title bar.
$ec_lang['lpn_guide_contents']='विषय-सूची';
$ec_lang['lpn_guide_rail_hide']='विषय-सूची छिपाएँ';
$ec_lang['lpn_guide_rail_show']='विषय-सूची दिखाएँ';
$ec_lang['lpn_guide_search']='मार्गदर्शिका में खोजें';
$ec_lang['lpn_guide_boxes_heading']='बॉक्स';
$ec_lang['lpn_guide_boxes_intro']='हर बॉक्स को ले जाया जा सकता है, उसका आकार बदला जा सकता है, उसे मानचित्र के बाएँ या दाएँ डॉक किया जा सकता है, या बंद किया जा सकता है। बॉक्स की शीर्षक पट्टी में ? उसकी सहायता खोलता है।';
// Tom's own wording, 2026-10-07 (his typo "to not" corrected). Below lpn_guide_boxes_intro.
$ec_lang['lpn_guide_boxes_autohide']='पॉइंटर के हटने पर, फ़ोकस रहित बॉक्स थोड़े विलंब के बाद छिप जाता है। फ़ोकस वाला बॉक्स तब छिपता है जब उसके बाहर क्लिक किया जाए, Esc दबाया जाए, या पॉइंटर कहीं और होने पर Tab से उससे बाहर निकला जाए।';
$ec_lang['lpn_guide_box_help']='इस बॉक्स की सहायता';
// A Boxes entry whose box shares its name with a section of the Guide ("Screenshot"), in the Guide
// only, so its Contents list does not show one word twice. Keep {box} as it is.
$ec_lang['lpn_guide_box_named']='{box} बॉक्स';
// Above the Toolbar rows, shown only while some are dimmed (on a phone, or Calculate while
// Recalculate automatically is on): a grey name otherwise reads as a disabled button.
$ec_lang['lpn_guide_dimmed']='धुँधला नाम उस बटन का है जो अभी टूलबार पर छिपा हुआ है।';
// One entry in the Guide's Boxes section for each box, shown by the "?" in its title bar. Fire flow,
// Critical assets, and Demand scaling carry theirs in lpn_ff_intro and the keys that follow it.
$ec_lang['lpn_guide_text_popup']='चयनित तत्व के, या कई चयनित तत्वों के गुण दिखाता है। बॉक्स चयन के पास, या उस जगह खुलता है जहाँ उसे अंतिम बार ले जाया गया था। संपादित किया गया मान नेटवर्क को तुरंत बदल देता है, और तत्व का मानचित्र लेबल तथा तालिकाएँ फलक अद्यतन हो जाते हैं। गणना के परिणाम केवल-पठन पंक्तियों में दिखते हैं और उन्हें संपादित नहीं किया जा सकता।';
$ec_lang['lpn_guide_text_find_popup']='उन तत्वों को खोजता है जो किसी शर्त को पूरा करते हैं, जैसे 8 in. से छोटा हर पाइप या 40 psi से नीचे का हर जंक्शन, और उन सभी का एक गुण एक ही संक्रिया में बदल सकता है। इसका उपयोग हल करने से पहले मॉडल की जाँच के लिए करें (कोई छूटा स्तर, गलत इकाई में दर्ज व्यास), हल करने के बाद समस्या वाले स्थानों की सूची बनाने के लिए (कम दाब, उच्च वेग), और कई तत्वों में एक ही सुधार करने के लिए।\n\nक्या खोजें, गुण, शर्त और मान सूचियाँ एक शर्त बनाती हैं और उसे क्वेरी बॉक्स में पाठ की एक पंक्ति के रूप में लिखती हैं। पंक्ति को सीधे भी संपादित किया जा सकता है, और सूचियाँ उसका अनुसरण करती हैं। जिस क्वेरी को सूचियाँ व्यक्त नहीं कर सकतीं, जैसे OR से जुड़ी दो शर्तें, उसमें सूचियाँ तब तक छिपी रहती हैं जब तक इसके बजाय नियंत्रण उपयोग करें बटन पर क्लिक न किया जाए। खोजने के लिए क्वेरी बॉक्स में Enter दबाएँ या खोजें बटन पर क्लिक करें।';
$ec_lang['lpn_guide_text_settings_box']='खुले प्रोजेक्ट और इस ब्राउज़र की सेटिंग्स को खंडों में सजाकर रखता है। इसे खोलने के लिए जल, सेटिंग्स चुनें। दो बटन, डिफ़ॉल्ट पुनर्स्थापित करें और फिर से नई शुरुआत करें, इन्हें रीसेट करते हैं। बॉक्स में खोज की जा सकती है: सेटिंग्स खोजें में एक या अधिक शब्द टाइप करें, तो केवल वे सेटिंग्स सूचीबद्ध होंगी जिनमें वे सभी शब्द आते हैं। इस बॉक्स की स्थिति और आकार केवल इसी ब्राउज़र में रखे जाते हैं।';
$ec_lang['lpn_guide_text_library_box']='प्रोजेक्ट के पैटर्न, कर्व, पाइप प्रकार, फ़िटिंग सूचियाँ, नियंत्रण और नियम रखता है, हर एक का अपना खंड है। इसे खोलने के लिए जल, लाइब्रेरी चुनें। कोई तत्व किसी पैटर्न, कर्व, पाइप प्रकार या फ़िटिंग सूची को उस मद की ID से संदर्भित करता है, और मद यहीं बनाई, संपादित और हटाई जाती है। सभी प्रोजेक्ट के साथ सहेजे जाते हैं, और यहाँ किया गया संपादन पूर्ववत करें से वापस हो जाता है। बॉक्स की स्थिति और आकार केवल इसी ब्राउज़र में रखे जाते हैं।';
$ec_lang['lpn_guide_text_energy_box']='सेटिंग्स, ऊर्जा के अंतर्गत निर्धारित प्रत्येक पंप की दक्षता और ऊर्जा मूल्य का उपयोग करके, अंतिम विस्तारित अवधि सिमुलेशन में हर पंप की ऊर्जा खपत, अधिकतम शक्ति और लागत की रिपोर्ट देता है। इसके लिए सेटिंग्स में कुल चलने का समय और हल किया हुआ नेटवर्क आवश्यक है। यह नेटवर्क को नहीं बदलता।';
$ec_lang['lpn_guide_text_contour_box']='नक्शे पर बने कंटूर प्लॉट को नियंत्रित करता है, जो नोड रंग में चुने गए नोड गुण से, सेटिंग्स, विज़ुअलाइज़ेशन, नोड रंग में चुनी रंग योजना में बनता है: भराव और उसकी अपारदर्शिता, रंग हर पाइप से कितनी दूर तक पहुँचता है, और कंटूर रेखा अंतराल और लेबल। कोई रंग नहीं चुनने पर प्लॉट करने के लिए कोई गुण नहीं होता और कुछ नहीं बनता। प्लॉट दिखाएँ प्लॉट को बनाता या छिपाता है और कोई अन्य सेटिंग नहीं बदलता; नोड के रंग वैसे ही रहते हैं। यह केवल प्रदर्शन बदलता है, नेटवर्क नहीं।';
$ec_lang['lpn_guide_text_scncmp_box']='परिदृश्य प्रबंधक में जिस हर परिदृश्य पर टिक किया गया है उसे, ड्राइंग की एक प्रति से हल करता है (टिक हटाए न गए हों तो सभी को), और प्रत्येक के लिए अपने मानों की संख्या, माँग गुणक, कुल चलने का समय, हाइड्रॉलिक समय चरण, न्यूनतम दाब और अधिकतम वेग सारणीबद्ध करता है। इसे खोलने के लिए जल, रिपोर्ट, परिदृश्य तुलना चुनें। तुलना बॉक्स खुलते ही शुरू होती है और बॉक्स खुला रहने तक हर संपादन के बाद फिर से शुरू होती है।\n\nयह प्रोजेक्ट को नहीं बदलता, और जो परिदृश्य खुला है वह जैसा था वैसा ही रहता है।';
$ec_lang['lpn_guide_text_rptbox']='अंतिम विस्तारित अवधि सिमुलेशन के लिए EPANET इंजन द्वारा लिखी गई पाठ रिपोर्ट दिखाता है, उसकी चेतावनियों और नेटवर्क सारांश सहित। हर नया विस्तारित अवधि सिमुलेशन इसे बदल देता है; एकल क्षण पर किया गया हल इसे नहीं बदलता, और कोई संपादन पिछली रिपोर्ट को यथावत छोड़ देता है।';
$ec_lang['lpn_guide_text_status_box']='अंतिम विस्तारित अवधि सिमुलेशन के दौरान हर परिवर्तन को समय क्रम में सूचीबद्ध करता है: किसी पंप, वाल्व या पाइप का खुलना या बंद होना, किसी टैंक का भरना या खाली होना शुरू करना या भर जाना या खाली हो जाना, और कोई भी समय चरण जो पूरी तरह अभिसरित नहीं हुआ। केवल परिवर्तन सूचीबद्ध होते हैं, हर समय चरण नहीं।';
$ec_lang['lpn_guide_text_full_box']='हर रिपोर्टिंग समय चरण पर हर नोड और हर लिंक को सूचीबद्ध करता है, उन इकाइयों में जो तालिकाएँ फलक में दिखाई गई हैं। विस्तारित अवधि सिमुलेशन के बिना, यह एक क्षण का वर्तमान हल दिखाता है। डाउनलोड, कॉपी या प्रिंट में हर समय चरण शामिल होता है, जबकि तालिका एक बार में एक चरण दिखाती है।';
$ec_lang['lpn_guide_text_calib_box']='क्षेत्र मापों की एक फ़ाइल की तुलना उन्हीं स्थानों और समयों पर परिकलित परिणामों से करता है, हर प्राचल के लिए एक फ़ाइल। फ़ाइल केवल वर्तमान सत्र के लिए रखी जाती है और प्रोजेक्ट के साथ सहेजी नहीं जाती।';
$ec_lang['lpn_guide_text_hotkeys_popup']='मार्गदर्शिका। इसके खंड हैं: मार्गदर्शिका का उपयोग, टूलबार, मेनू, मानचित्र, स्क्रीनशॉट, तालिकाएँ, बॉक्स, इस कैलकुलेटर के बारे में, और इस पृष्ठ पर नोट। टूलबार और मेनू खंड हर टूलबार बटन और मेनू पंक्ति को उसके कीबोर्ड शॉर्टकट के साथ सूचीबद्ध करते हैं, बॉक्स खंड में हर बॉक्स की एक प्रविष्टि है, और बाकी खंड बताते हैं कि पृष्ठ क्या करता है। किसी पंक्ति को चुनने से दिखता है कि वह नियंत्रण कहाँ है; वह उसे कभी चलाता नहीं। खोजने के लिए Ctrl+K दबाएँ, या मार्गदर्शिका पर फ़ोकस होने पर / दबाएँ। कोई प्रश्न खुला होने पर Ctrl+K खोज नहीं करता।';
// The Find and replace chapter beyond its opening paragraphs, in the Guide's Boxes section
// (Tom, 2026-10-07). Each _def is HTML: keep the tags. A query inside <code> runs as written in
// English on a page in any language; translate it with the words the Find box shows in your
// language, or leave it in English. Asset IDs (60, 247, 330) and the numbers are measured on Net1
// and Net3 by dev/lpn-spike/user-guide-find-harness.js: never change them in translation.
$ec_lang['lpn_guide_find_query_term']='क्वेरी भाषा';
$ec_lang['lpn_guide_find_query_def']='<table class="lpn-notes-table"><tbody><tr><td><code>Scope.Property condition value</code></td><td>एक शर्त। दायरा सब कुछ, जंक्शन, जलाशय, टैंक, पाइप, पंप, वाल्व, टेक्स्ट, ग्राहक या स्रोत में से एक है। गुण उस दायरे की <strong>गुण</strong> सूची की कोई भी प्रविष्टि है।</td></tr><tr><td>शर्तें</td><td>के बराबर, से अधिक, से कम, में शामिल है, सबसे ऊपर के n, सबसे नीचे के n, और खाली। में शामिल है केवल पाठ पर लागू होता है। सबसे ऊपर के n और सबसे नीचे के n में n एक गिनती है, जैसे सबसे ऊपर के 5। <strong>मान</strong> बॉक्स खाली होने पर, या n अक्षर n ही होने पर, जैसे <code>Pipe.Velocity n highest</code>, 10 तत्व सूचीबद्ध होते हैं। खाली उन तत्वों को खोजता है जिनका उस गुण के लिए कोई मान नहीं है। जुड़ाव की चार शर्तें हैं और उसमें कोई मान नहीं लिया जाता।</td></tr><tr><td>मान</td><td>संख्या इकाई के बिना दर्ज की जाती है, उसी इकाई में जो <strong>गुण</strong> और <strong>तालिकाएँ</strong> फलक में दिखाई गई है: 40, न कि 40 psi। पाठ, ID सहित, एकल या दोहरे उद्धरण चिह्नों में लिखा जाता है: <code>\'60\'</code>।</td></tr><tr><td>AND, OR और कोष्ठक</td><td>AND का मूल्यांकन OR से पहले होता है, और कोष्ठक शर्तों को समूहित करते हैं। NOT उपलब्ध नहीं है।</td></tr><tr><td>वर्तनी</td><td>शब्दों में अक्षर-भेद नहीं माना जाता। अंग्रेज़ी शब्द हर भाषा में स्वीकार किए जाते हैं, इसलिए इस उपयोगकर्ता मैनुअल से कॉपी की गई क्वेरी किसी भी भाषा के पृष्ठ पर चलती है।</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_examples_term']='Net3 पर उदाहरण';
$ec_lang['lpn_guide_find_examples_def']='<p>इन्हें समझने के लिए Net3 उदाहरण खोलें। दाब psi में और वेग ft/s में है।</p><table class="lpn-notes-table"><tbody><tr><td><code>Everything.ID equal to \'60\'</code></td><td>जंक्शन 60 और पाइप 60। एक जंक्शन और एक पाइप की ID एक जैसी हो सकती है, इसलिए सब कुछ के अंतर्गत ID खोज एक से अधिक तत्व लौटा सकती है।</td></tr><tr><td><code>Junction.Pressure below 40</code></td><td>जंक्शन 10, 40, 50, 20 और 153, सबसे कम दाब पहले। जंक्शन 10 पर दाब -0.6 psi है, एक ऋणात्मक दाब जिसकी समीक्षा आवश्यक है।</td></tr><tr><td><code>Pipe.Velocity 5 highest</code></td><td>पाइप 60, 125, 329, 123 और 149, सबसे अधिक वेग पहले। पाइप 60 में 9.3 ft/s है।</td></tr><tr><td><code>Junction.Pressure below 20 OR Pipe.Velocity above 5</code></td><td>जंक्शन 10, 20, 40 और 50, और पाइप 60, 125 और 329: कम दाब और अधिक वेग एक ही सूची में।</td></tr><tr><td><code>Junction.Pressure below 40 AND Junction.Elevation above 100</code></td><td>जंक्शन 10, 20, 40 और 50, ऊँची भूमि पर कम दाब। दोनों शर्तें एक ही प्रकार के तत्व पर लागू होनी चाहिए: <code>Junction.Pressure below 40 AND Pipe.Velocity above 3</code> किसी से मेल नहीं खाता, क्योंकि कोई तत्व एक साथ जंक्शन और पाइप नहीं होता।</td></tr><tr><td><code>Pipe.Closed equal to \'closed\'</code></td><td>पाइप 330, Net3 फ़ाइल का एकमात्र पाइप जो बंद है।</td></tr><tr><td><code>Junction.Connectivity no open path to a source</code></td><td>फ़ाइल जैसी वितरित की गई है, उसमें कुछ नहीं। पाइप 247 बंद करने पर (देखें बदलें और पूर्ववत करें), जंक्शन 215, 217, 219 और 225: वे जंक्शन जिन्हें पाइप 247 का टूटना जल आपूर्ति के बिना छोड़ देगा। इसे हर पाइप के लिए दोहराना क्रांतिकता विश्लेषण है।</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_results_term']='परिणाम, चयन और तालिकाएँ';
$ec_lang['lpn_guide_find_results_def']='<p>मेल खाने वाले तत्व <strong>खोजें</strong> बटन के नीचे सूचीबद्ध होते हैं। से अधिक और सबसे ऊपर के n सबसे अधिक मान पहले सूचीबद्ध करते हैं, से कम और सबसे नीचे के n सबसे कम मान पहले, और अन्य शर्तें मिले मान के क्रम में, फिर ID के क्रम में। AND या OR वाली क्वेरी पहले नोड, फिर लिंक सूचीबद्ध करती है, प्रत्येक ID के क्रम में। एकल मिलान तुरंत मानचित्र पर दिखाया जाता है। मानचित्र को उस तत्व पर केंद्रित करने के लिए कोई पंक्ति चुनें। यदि कुछ भी चयनित नहीं है, तो तत्व भी चयनित हो जाता है; यदि कुछ चयनित है, तो तत्व हाइलाइट होता है और चयन नहीं बदलता। किसी पंक्ति को चयन में जोड़ने या हटाने के लिए उस पर Shift+क्लिक या Ctrl+क्लिक करें। <strong>खोजें</strong> अपने आप सभी मिलानों को नहीं चुनता।</p><p><strong>वर्तमान तालिका में फ़िल्टर करें</strong> बटन वही क्वेरी <strong>तालिकाएँ</strong> फलक पर लागू करता है। जिस भी तालिका पर क्वेरी लागू होती है वह केवल मेल खाने वाली पंक्तियाँ दिखाती है, उनके ऊपर क्वेरी और पंक्ति गणना के साथ। मानचित्र पर सभी मिलान चुनने के लिए उन पंक्तियों को चुनें और राइट-क्लिक मेनू से <strong>मानचित्र पर चुनें</strong> चुनें। तालिका फ़िल्टर प्रोजेक्ट के साथ सहेजा नहीं जाता और पृष्ठ पुनः लोड होने पर समाप्त हो जाता है। जो पंक्ति इस प्रकार संपादित की जाए कि वह अब मेल न खाए, वह तालिका में धुँधली और चेतावनी चिह्न के साथ बनी रहती है, जब तक <strong>वर्तमान तालिका में फ़िल्टर करें</strong> बटन पर फिर से क्लिक न किया जाए।</p>';
$ec_lang['lpn_guide_find_replace_term']='बदलें और पूर्ववत करें';
$ec_lang['lpn_guide_find_replace_def']='<p>बॉक्स का <strong>जो मिला उसे बदलें</strong> भाग क्वेरी द्वारा मिले हर तत्व पर एक गुण लिखता है। <strong>बदलने के लिए गुण</strong> सूची में गुण चुनें, <strong>नया मान</strong> बॉक्स में नया मान प्रदर्शित इकाई में दर्ज करें, और <strong>बदलें</strong> बटन पर क्लिक करें। तब बॉक्स बताता है कि कितने तत्व बदलेंगे, उन्हें छोड़कर जिनमें पहले से नया मान है। परिवर्तन लागू करने के लिए <strong>उन्हें बदलें</strong> बटन पर क्लिक करें, या <strong>रद्द करें</strong> पर। एक <strong>पूर्ववत करें</strong> पूरे प्रतिस्थापन को उलट देता है।</p><p>Net1 पर उदाहरण: <code>Pipe.Diameter below 10</code> पाइप 31, 122, 113 और 121 को खोजता है। <strong>व्यास</strong> चुनें, 10 दर्ज करें और <strong>बदलें</strong> पर क्लिक करें; बॉक्स "4 तत्व बदलें?" दिखाता है। चारों पाइपों को 10 in. पर सेट करने के लिए <strong>उन्हें बदलें</strong> पर क्लिक करें। एक <strong>पूर्ववत करें</strong> उन्हें 6 और 8 in. पर लौटा देता है।</p><p>Net3 पर उदाहरण: <code>Pipe.ID equal to \'247\'</code> पाइप 247 को खोजता है। ऊपर के जुड़ाव उदाहरण के लिए पाइप बंद करने हेतु <strong>बदलने के लिए गुण</strong> सूची में <strong>बंद</strong> चुनें, <strong>नया मान</strong> सूची में फिर <strong>बंद</strong> चुनें, और <strong>बदलें</strong> पर क्लिक करें, फिर <strong>उन्हें बदलें</strong> पर। <strong>पूर्ववत करें</strong> उसे फिर खोल देता है।</p><p><strong>बदलें</strong> के लिए एक ही प्रकार का तत्व आवश्यक है, इसलिए सब कुछ के अंतर्गत पहले <strong>क्या खोजें</strong> सूची में तत्व का प्रकार चुनें। आधार के अलावा किसी परिदृश्य में, प्रतिस्थापन उसी परिदृश्य में संग्रहीत होता है, जैसे <strong>गुण</strong> में वही संपादन होता। जहाँ Mapbox स्तर उपलब्ध हैं, वहाँ टाइप किए गए मान के बजाय Mapbox DEM से <strong>स्तर</strong> बदला जा सकता है।</p>';
$ec_lang['lpn_guide_find_notes_def']='<ul><li>मानों की तुलना पूर्ण परिशुद्धता पर होती है और वे चार दशमलव स्थानों तक सूचीबद्ध होते हैं। के बराबर परिकलित परिणाम से शायद ही मेल खाता है; से अधिक और से कम का उपयोग करें।</li><li>दाब, हेड, प्रवाह, वेग और अन्य परिणाम अंतिम गणना के हैं। <strong>स्वतः फिर से गणना करें</strong> सेटिंग साफ़ होने पर वे नेटवर्क को वैसा ही वर्णित करते हैं जैसा वह अंतिम बार <strong>गणना करें</strong> पर क्लिक करने के समय था।</li><li>पाठ पर से अधिक और से कम शब्दकोश क्रम का उपयोग करते हैं, संख्याएँ संख्यात्मक क्रम में: Net1 पर <code>Junction.ID above \'20\'</code> जंक्शन 21, 22, 23, 31 और 32 को खोजता है।</li><li><strong>सब कुछ</strong> के अंतर्गत केवल ID, <strong>विवरण</strong>, <strong>टैग</strong> और <strong>जुड़ाव</strong> दिए जाते हैं। गुणों की पूरी सूची देखने के लिए <strong>क्या खोजें</strong> सूची में तत्व का प्रकार चुनें।</li><li>टेक्स्ट मद की कोई ID नहीं होती। उसे उसके शब्दों से <strong>खोजें</strong>, जैसे <code>Text.Text contains \'pump\'</code>।</li><li>किसी नोड के लिए <strong>जुड़ाव</strong> की चार शर्तें हैं: नोड पर कोई लिंक नहीं, नोड पर कोई खुला लिंक नहीं, स्रोत तक कोई लिंक पथ नहीं, और स्रोत तक कोई खुला पथ नहीं। स्रोत जलाशय या टैंक होता है।</li></ul>';
// The Scenarios chapter, in the entry for the Scenario manager box (Task 785). Written from the code of
// feat/bentley-interop and held by dev/lpn-spike/user-guide-scenarios-harness.js. The box's own help
// (lpn_sm_help, Tom's wording of 2026-10-16) comes first in the entry; nothing here restates or
// contradicts it. Terms follow the Find and replace chapter's pattern.
$ec_lang['lpn_guide_scn_use_term']='परिदृश्य किसलिए है';
$ec_lang['lpn_guide_scn_use_def']='<p>परिदृश्य एक ही प्रोजेक्ट में कई डिज़ाइन, दृश्य या स्थितियाँ सहेजते हैं, जैसे औसत दिन, अधिकतम दिन, पीक घंटा, रिपोर्ट में दिखाने का चित्र, सेवा से बाहर कोई मुख्य लाइन, या प्रस्तावित प्रतिस्थापन। नेटवर्क एक ही बार, आधार परिदृश्य में, बनाया जाता है। हर दूसरा परिदृश्य केवल अपने मान रखता है, यानी वे मान जो उस परिदृश्य से भिन्न हैं जिससे वह प्राप्त करता है, और बाकी सब उसी परिदृश्य से पढ़ता है। इसलिए आधार में किया गया संपादन उन सभी परिदृश्यों तक पहुँचता है जिन्होंने वह मान अपना नहीं बनाया है।</p><p>नया प्रोजेक्ट छह तैयार परिदृश्यों के साथ शुरू होता है: 1. प्रवाह परीक्षण: स्थिर, 2. प्रवाह परीक्षण: मध्य, 3. प्रवाह परीक्षण: अधिकतम, 4. औसत दिन, 5. अधिकतम दिन, और 6. पीक घंटा। ये सामान्य परिदृश्य हैं जिनका नाम बदला जा सकता है, जिन्हें संपादित और हटाया भी जा सकता है। हर एक एक अपने मान के साथ शुरू होता है, उसका माँग गुणक: प्रवाह परीक्षणों और औसत दिन के लिए 1, अधिकतम दिन के लिए 2, और पीक घंटे के लिए 3। ये गुणक प्लेसहोल्डर हैं, जिन्हें जिस प्रणाली का मॉडल बनाया जा रहा है उसके मानों से बदलना है। किसी फ़ाइल से खोला गया प्रोजेक्ट, हर उदाहरण समेत, या EPANET फ़ाइल से आयात किए गए प्रोजेक्ट में केवल आधार होता है।</p><p>फायर फ्लो की जाँच <strong>फायर फ्लो विश्लेषण</strong> से होती है, जो हर जंक्शन या चयनित जंक्शनों को परखता है। इसे चलाते समय सामान्यतः अधिकतम दिन परिदृश्य खुला होता है।</p>';
$ec_lang['lpn_guide_scn_open_term']='खुला परिदृश्य';
$ec_lang['lpn_guide_scn_open_def']='<p>मानचित्र के नीचे स्थिति पट्टी में <strong>परिदृश्य</strong> बटन खुले परिदृश्य का नाम बताता है और उसके अपने मानों की गिनती दिखाता है, जैसे परिदृश्य: आधार | <strong>अपने मानों की संख्या</strong>: 0। परिदृश्य बदलने, या एक जोड़ने, कॉपी करने, नाम बदलने या हटाने के लिए उस पर क्लिक करें, या <strong>जल</strong>, <strong>परिदृश्य</strong> चुनें। सूची में हर परिदृश्य कोष्ठक में अपने मानों की संख्या दिखाता है, और खुले परिदृश्य पर सही का निशान होता है। <strong>परिदृश्य प्रबंधक</strong> पंक्ति परिदृश्यों और ऑल्टरनेटिव का वृक्ष खोलती है, या <strong>बेसिक मोड</strong> टिक होने पर केवल परिदृश्यों की सूची।</p><p>ड्राइंग, लेबल, <strong>गुण</strong>, <strong>तालिकाएँ</strong> और परिणाम सभी खुले परिदृश्य के होते हैं, और पृष्ठ केवल खुले परिदृश्य को हल करता है। <strong>तुलना: परिदृश्य</strong>, जिसका वर्णन उसकी अपनी प्रविष्टि में है, बाकी को प्रतियों से हल करती है। खुला परिदृश्य प्रोजेक्ट के साथ सहेजा जाता है।</p>';
$ec_lang['lpn_guide_scn_marks_term']='अपने मान कहाँ दिखते हैं';
$ec_lang['lpn_guide_scn_marks_def']='<p>मानचित्र पर, जिस तत्व का खुले परिदृश्य में अपना मान है उसे एम्बर रंग के वलय से घेरा जाता है, और जो तत्व किसी पैरेंट परिदृश्य या ऑल्टरनेटिव से कोई अपना मान विरासत में पाता है उसे धूसर बिंदीदार रेखा के वलय से घेरा जाता है। माँग, व्यास, खुरदरापन, स्थानीय हानि गुणांक और लंबाई के लिए, वलय तभी दिखता है जब <strong>सेटिंग्स</strong>, <strong>विज़ुअलाइज़ेशन</strong>, <strong>नोड लेबल</strong> या <strong>लिंक लेबल</strong> वह मान मानचित्र पर दिखा रहे हों; किसी भी अन्य गुण के अपने मान का वलय हमेशा दिखता है। <strong>तालिकाओं</strong> में, जिस सेल में खुले परिदृश्य द्वारा तय किया गया मान है उसके बाईं ओर नीचे वर्णित ठोस बिंदु और तीर होते हैं, और वे वैसे ही काम करते हैं जैसे <strong>गुण</strong> में। उसका टिप उस ऑल्टरनेटिव का नाम बताता है जिसमें वह मान है, जैसे Physical alt.: Larger main। किसी तालिका के सेल मेनू में <strong>परिदृश्य दिखाएँ</strong> हर तत्व को हर परिदृश्य के लिए एक बार सूचीबद्ध करता है।</p><p><strong>गुण</strong> की जिस पंक्ति को परिदृश्य बदल सकता है, उसके बाईं ओर एक चिह्न होता है। ठोस बिंदु का अर्थ है कि खुला परिदृश्य उस मान को बदलता है; अपना मान हटाने के लिए उस पर क्लिक करें। ठोस बिंदु के ऊपर का तीर अपने मान को ऊपर की ओर भेजता है: उस पर क्लिक करें, और यह पुष्टि के बाद, जो बताती है कि मान कहाँ जाता है, यहाँ से हट जाता है और पैरेंट परिदृश्य में दर्ज हो जाता है। खोखले बिंदु का अर्थ है कि मान विरासत में मिला है; दिखाए गए मान को अपना मान बनाने के लिए उस पर क्लिक करें। त्रिकोण का अर्थ है कि इससे नीचे के परिदृश्य मान को अपने मान से बदलते हैं; पुष्टि के बाद उनके अपने मान हटाने के लिए उस पर क्लिक करें। बदले गए मान की पंक्ति के नीचे वह दिखता है जो हटाने पर वापस आता है, जैसे Clear restores 18 in, यानी आधार में मान। <strong>सेटिंग्स</strong> बॉक्स में केवल ठोस बिंदु और त्रिकोण होते हैं, क्योंकि वहाँ मान टाइप करना ही अपना मान बनाता है।</p><p>वलय छिपाने के लिए, <strong>सेटिंग्स</strong>, <strong>पृष्ठ</strong> में <strong>मानचित्र पर अपने मान के चिह्न दिखाएँ</strong> को अनटिक करें, या <strong>मानचित्र</strong>, <strong>साफ़ मानचित्र</strong> चुनें। दोनों इस ब्राउज़र में रखे जाते हैं, प्रोजेक्ट में नहीं। <strong>तालिकाएँ</strong> दोनों स्थितियों में अपने मान चिह्नित करती हैं।</p>';
$ec_lang['lpn_guide_scn_make_term']='अपने मान बनाना और हटाना';
$ec_lang['lpn_guide_scn_make_def']='<p>आधार के अलावा कोई परिदृश्य खुला होने पर, ऐसे मान का संपादन जिसे परिदृश्य बदल सकते हैं, खुले परिदृश्य में एक अपने मान के रूप में सहेजा जाता है, चाहे वह जैसे भी किया जाए: <strong>गुण</strong> में टाइप करके, <strong>तालिकाओं</strong> में सेल संपादित करके, <strong>खोजें और बदलें</strong> में <strong>बदलें</strong> से, किसी नोड को खींचकर या उसके निर्देशांक दर्ज करके, <strong>प्रकार बदलें</strong> से (नया प्रकार अपना मान होता है), या <strong>चयन पर गुण चिपकाएँ</strong> से। <strong>सेटिंग्स</strong> बॉक्स में टाइप की गई सेटिंग, जब परिदृश्य उस सेटिंग को बदल सकते हों, अपने मान के रूप में सहेजी जाती है। आधार नहीं बदलता। आधार में वही संपादन नेटवर्क को स्वयं बदलते हैं और उस हर परिदृश्य तक पहुँचते हैं जिसने वह मान नहीं बदला है।</p><p><strong>हटाएँ</strong> अलग ढंग से काम करता है। किसी परिदृश्य में, <strong>हटाएँ</strong> उस तत्व को नहीं हटाता जो आधार में मौजूद है। यह तत्व को खुले परिदृश्य में निष्क्रिय कर देता है, और जब तत्व नोड हो तो उसके पाइपों को भी निष्क्रिय कर देता है, और एक संदेश यह बताता है। तत्व ड्राइंग में और अन्य परिदृश्यों में बना रहता है। परिदृश्य खुला होने पर बनाया गया तत्व आधार में निष्क्रिय और उस परिदृश्य में सक्रिय होता है, और उस परिदृश्य में <strong>हटाएँ</strong> उसे हटा देता है। आधार में किसी तत्व को हटाने पर हर परिदृश्य में उसके अपने मान भी हट जाते हैं, एक ऐसे प्रश्न के बाद जो उन्हें गिनता है। आकृति तत्व जैसे ही नियम का पालन करती है। ग्राहक किसी परिदृश्य के नहीं होते और सीधे हटा दिए जाते हैं।</p><p><strong>परिदृश्य</strong> सूची की <strong>अपने मानों का प्रबंधक</strong> पंक्ति खुले परिदृश्य के हर अपने मान की श्रेणी के अनुसार एक सूची खोलती है, हर एक के बगल में वह विरासत में मिला मान जिसे वह बदलता है। मानचित्र पर समय श्रेणी ग्राफ जिसे परिदृश्य ने खोला, हिलाया या बदला, उसकी अपनी एक पंक्ति होती है। पंक्तियों को टिक करें और <strong>चयनित अपने मान हटाएँ</strong> पर क्लिक करें, किसी एक पंक्ति में <strong>अपना मान हटाएँ</strong> पर क्लिक करें, या <strong>सभी अपने मान हटाएँ</strong> पर क्लिक करें। तब हर मान विरासत में मिले मान पर लौट आता है, और <strong>पूर्ववत करें</strong> उसे उलट देता है। मानचित्र पर तत्व तक जाने के लिए सूची में कोई ID चुनें। <strong>गुण</strong> में बिंदु और <strong>तालिकाओं</strong> के सेल मेनू में <strong>अपना मान हटाएँ</strong> पंक्ति एक बार में एक अपना मान हटाती है।</p>';
$ec_lang['lpn_guide_scn_scope_term']='परिदृश्य क्या अपना बना सकता है और क्या नहीं';
$ec_lang['lpn_guide_scn_scope_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>गुण</strong></td><td>नोड या लिंक का हर गुण, सिवाय उनके जो नीचे सूचीबद्ध हैं, जिसमें उसकी स्थिति, वह सक्रिय है या नहीं, और उसका प्रकार (<strong>प्रकार बदलें</strong>) शामिल है। टेक्स्ट अपने शब्द, स्थिति, आकार, संरेखण, बोल्ड, कोण और दिखाया जाए या नहीं, इन्हें बदल सकता है। आकृति केवल यह बदल सकती है कि वह दिखाई जाए या नहीं। कस्टम गुण को हमेशा बदला जा सकता है। गुण इन श्रेणियों में रखे हैं: <strong>भौतिक</strong>, <strong>माँग</strong>, <strong>सक्रिय टोपोलॉजी</strong>, <strong>प्रारंभिक सेटिंग्स</strong>, <strong>घटक</strong>, <strong>फायर फ्लो</strong>, <strong>ऊर्जा लागत</strong>, <strong>कस्टम गुण</strong>, टेक्स्ट, <strong>प्रस्तुति</strong> और <strong>गणना</strong>।</td></tr><tr><td><strong>सेटिंग्स</strong></td><td>प्रोजेक्ट के साथ सहेजी गई सेटिंग्स, सिवाय उनके जो नीचे सूचीबद्ध हैं: गणना विकल्प (उदाहरण के लिए माँग गुणक, कुल चलने का समय, हाइड्रॉलिक समय चरण और घर्षण विधि), डिफ़ॉल्ट माँग पैटर्न, नए तत्वों को दिए जाने वाले मान, और प्रस्तुति सेटिंग्स (आकार, रंग, लेबल, कंटूर, मानचित्र दृश्य और मानचित्र पर समय श्रेणी ग्राफ)।</td></tr><tr><td><strong>हर परिदृश्य में समान</strong></td><td>किसी तत्व की ID, <strong>विवरण</strong> और <strong>टैग</strong>; लिंक के अंतिम नोड और मोड़; ग्राहक और आकृति के बिंदु; इकाइयाँ और निर्देशांक प्रणाली; और <strong>लाइब्रेरी</strong> की सामग्री (पैटर्न, कर्व, पाइप प्रकार, फ़िटिंग सूचियाँ, और हर नियंत्रण सेट के नियंत्रण और नियम)। इनमें से किसी भी संपादन से हर परिदृश्य बदल जाता है। परिदृश्य किसी तत्व को अलग कर्व, पाइप प्रकार, फ़िटिंग सूची या पैटर्न की ओर इंगित कर सकता है, और अलग नियंत्रण सेट चुन सकता है, पर उनकी सामग्री नहीं बदल सकता।</td></tr></tbody></table>';
$ec_lang['lpn_guide_scn_example_term']='Net1 पर उदाहरण';
$ec_lang['lpn_guide_scn_example_def']='<p>Net1 उदाहरण खोलें। नीचे की तुलना उदाहरण के अपने परिदृश्य Max day, Peak hour और उनके मुख्य लाइन टूटने वाले चाइल्ड भी सूचीबद्ध करती है, जो यहाँ उपयोग नहीं होते। <strong>जल</strong>, <strong>परिदृश्य</strong>, <strong>नया परिदृश्य…</strong> चुनें, Larger main टाइप करें, और <strong>ठीक है</strong> पर क्लिक करें। मानचित्र पर पाइप 10 चुनें और <strong>गुण</strong> में <strong>व्यास</strong> के लिए 24 दर्ज करें; आधार में 18 in. है, जो फ़ील्ड के नीचे आधार परिदृश्य: 18 के रूप में दिखता है। <strong>परिदृश्य</strong> सूची में आधार चुनें, फिर से <strong>नया परिदृश्य…</strong> चुनें, Max day 1.8 टाइप करें, और <strong>सेटिंग्स</strong>, <strong>गणना</strong>, <strong>हाइड्रॉलिक्स</strong> में <strong>माँग गुणक</strong> के लिए 1.8 दर्ज करें। फिर <strong>जल</strong>, <strong>रिपोर्ट</strong>, <strong>तुलना: परिदृश्य</strong> चुनें।</p><table class="lpn-notes-table"><tbody><tr><td></td><td></td><td></td><td colspan="3"><strong>न्यूनतम दाब</strong></td><td colspan="3"><strong>अधिकतम वेग</strong></td></tr><tr><td><strong>परिदृश्य</strong></td><td><strong>अपने मानों की संख्या</strong></td><td><strong>माँग गुणक</strong></td><td><strong>जंक्शन</strong></td><td><strong>दाब (psi)</strong></td><td><strong>समय (घंटे)</strong></td><td><strong>लिंक</strong></td><td><strong>वेग (ft/sec)</strong></td><td><strong>समय (घंटे)</strong></td></tr><tr><td>आधार</td><td>0</td><td>1</td><td>N32</td><td>108</td><td>14:00</td><td>L11</td><td>2.76</td><td>16:00</td></tr><tr><td>Larger main</td><td>1</td><td>1</td><td>N32</td><td>109</td><td>14:00</td><td>L11</td><td>2.87</td><td>16:00</td></tr><tr><td>Max day 1.8</td><td>1</td><td>1.8</td><td>N32</td><td>15.78</td><td>9:00</td><td>L10</td><td>3.49</td><td>9:00</td></tr></tbody></table><p>इन सभी में कुल चलने का समय 24:00 है, इसलिए हर न्यूनतम दाब और अधिकतम वेग दिन भर की चरम सीमा है, दिखाए गए समय पर। बड़ी मुख्य लाइन न्यूनतम दाब को लगभग 1 psi बढ़ाती है। 1.8 का गुणक उसे 9:00 बजे 15.78 psi तक घटा देता है, और अधिकतम वेग पाइप 10 पर चला जाता है। यहाँ बनाए गए हर परिदृश्य में एक अपना मान है, और आधार अपने मान बनाए रखता है।</p>';
$ec_lang['lpn_guide_scn_notes_term']='ध्यान देने योग्य बातें';
$ec_lang['lpn_guide_scn_notes_def']='<ul><li>विरासत में मिले मान के बराबर अपना मान भी अपना मान ही है। उसे गिना जाता है, और <strong>अपने मानों का प्रबंधक</strong> उसे (same) से चिह्नित करता है।</li><li><strong>बेसिक मोड</strong> इस ब्राउज़र की सेटिंग है, प्रोजेक्ट की नहीं। जिस प्रोजेक्ट के परिदृश्य और ऑल्टरनेटिव को वह नहीं दिखा सकता, उसके लिए यह अक्षम होता है। ऑल्टरनेटिव और <strong>परिदृश्य प्रबंधक</strong> का वर्णन इस प्रविष्टि के शुरू में परिदृश्य और ऑल्टरनेटिव कैसे काम करते हैं और परिदृश्यों का प्रबंधन कैसे करें के अंतर्गत है।</li><li><strong>पूर्ववत करें</strong> 20 चरण रखता है। हर चरण ड्राइंग के साथ परिदृश्यों और खुले परिदृश्य को भी पुनर्स्थापित करता है, इसलिए परिदृश्य जोड़ना, नाम बदलना और हटाना पूर्ववत किया जा सकता है।</li><li>EPANET फ़ाइल निर्यात केवल खुले परिदृश्य को लिखता है, उन मानों और नोड स्थितियों के साथ जो वह परिदृश्य पढ़ता है। परिदृश्य स्वयं केवल प्रोजेक्ट फ़ाइल में दर्ज होते हैं।</li></ul>';
// The Scenario comparison chapter beyond its opening paragraphs (lpn_guide_text_scncmp_box), copied into
// the box's entry by renderGuideBoxes() from <template id="lpn_guide_more_lpn_scncmp_box">. Task 785.
$ec_lang['lpn_guide_cmp_cols_term']='तालिका में क्या है';
$ec_lang['lpn_guide_cmp_cols_def']='<table class="lpn-notes-table"><tbody><tr><td>परिदृश्य</td><td>परिदृश्य का नाम। खुला परिदृश्य (वर्तमान में खुला) से चिह्नित होता है।</td></tr><tr><td><strong>अपने मानों की संख्या</strong></td><td>परिदृश्य के अपने मान, उसी तरह गिने जैसे <strong>परिदृश्य</strong> सूची में गिने जाते हैं। माँग गुणक जैसा गणना विकल्प एक गिना जाता है, और विरासत में मिले मान के बराबर अपना मान भी गिना जाता है।</td></tr><tr><td><strong>माँग गुणक</strong>, <strong>कुल चलने का समय</strong>, <strong>हाइड्रॉलिक समय चरण</strong></td><td>वे मान जिनके अंतर्गत परिदृश्य हल किया गया, उसके अपने या प्रोजेक्ट के। स्थिर-अवस्था परिदृश्य समय चरण के लिए डैश दिखाता है।</td></tr><tr><td><strong>न्यूनतम दाब</strong>: <strong>जंक्शन</strong>, <strong>दाब</strong>, <strong>समय (घंटे)</strong></td><td>किसी जंक्शन पर सबसे कम दाब, तीन स्तंभों में: जंक्शन का ID, दाब, और वह समय जब यह होता है। जलाशय और टैंक छोड़ दिए जाते हैं क्योंकि हर एक का हेड स्थिर होता है।</td></tr><tr><td><strong>अधिकतम वेग</strong>: लिंक, <strong>वेग</strong>, <strong>समय (घंटे)</strong></td><td>किसी पाइप या वाल्व में सबसे अधिक वेग, तीन स्तंभों में: लिंक का ID, वेग, और वह समय जब यह होता है। पंप छोड़ दिए जाते हैं।</td></tr></tbody></table>';
$ec_lang['lpn_guide_cmp_run_term']='स्थिर-अवस्था और विस्तारित अवधि परिदृश्य';
$ec_lang['lpn_guide_cmp_run_def']='<p>जिस परिदृश्य का <strong>कुल चलने का समय</strong> 0 से अधिक है, वह EPANET इंजन के माध्यम से पूरी अवधि में चलाया जाता है। उसका न्यूनतम दाब और अधिकतम वेग हर समय चरण पर चरम मान होते हैं, और हर एक अपने समय के साथ दिखता है। जिस परिदृश्य का <strong>कुल चलने का समय</strong> 0 है, वह एक क्षण पर हल किया जाता है। कुल चलने का समय उन विकल्पों में से है जिन्हें परिदृश्य अपना बना सकता है, इसलिए एक ही तालिका में दोनों प्रकार हो सकते हैं।</p>';
$ec_lang['lpn_guide_cmp_notes_def']='<ul><li>जो परिदृश्य हल नहीं किया जा सकता वह अपने दो परिणामों की जगह कारण दिखाता है, उदाहरण के लिए कि किसी पाइप के निष्क्रिय होने के बाद किसी जंक्शन से स्रोत तक कोई रास्ता नहीं है। बाकी परिदृश्य फिर भी हल किए जाते हैं। जो परिदृश्य अभिसरित नहीं हुआ वह अपने अंतिम परिणाम और एक संदेश दिखाता है।</li><li>तालिका के ऊपर का ब्लॉक, <strong>हर परिदृश्य में समान</strong>, घर्षण विधि, इकाइयाँ, सटीकता और अधिकतम प्रयास बताता है। जो सेटिंग परिदृश्यों के बीच भिन्न है वह ब्लॉक से छोड़ दी जाती है।</li><li>पास या फेल की कोई सीमा नहीं है। संख्याओं को मॉडल की जा रही प्रणाली के डिज़ाइन मानदंडों के सामने पढ़ें।</li><li><strong>परिदृश्य प्रबंधक</strong> प्रविष्टि में दिया गया उदाहरण Net1 पर परिदृश्यों की तुलना करता है।</li></ul>';
// The Libraries chapter, in the entry for the Libraries box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_library_box">. Written from the code and held by
// dev/lpn-spike/user-guide-library-harness.js.
$ec_lang['lpn_guide_lib_kinds_term']='हर खंड में क्या है';
$ec_lang['lpn_guide_lib_kinds_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>पैटर्न</strong></td><td>गुणकों की एक सूची जो रन के चलने तक दोहराई जाती है, हर पैटर्न समय चरण के लिए एक गुणक। नया पैटर्न 1 के 24 गुणक होता है। स्प्रेडशीट का स्तंभ चिपकाने से <strong>गुणक</strong> बॉक्स भर जाता है। डिफ़ॉल्ट माँग पैटर्न (डिफ़ॉल्ट) से चिह्नित होता है और <strong>सेटिंग्स</strong>, <strong>गणना</strong>, <strong>हाइड्रॉलिक्स</strong> में चुना जाता है।</td></tr><tr><td><strong>कर्व</strong></td><td>चार प्रकार, <strong>कर्व प्रकार</strong> के रूप में चुने जाते हैं: <strong>पंप हेड</strong>, <strong>पंप दक्षता</strong>, <strong>टैंक आयतन</strong> और <strong>वाल्व हेड हानि</strong>। बिंदु एक ग्रिड में दर्ज किए जाते हैं, जो स्प्रेडशीट का चिपकाया स्तंभ या EPANET फ़ाइल से कॉपी की गई पंक्तियाँ स्वीकार करता है। एक बिंदु वाला या शून्य प्रवाह से शुरू होने वाले तीन बिंदुओं वाला पंप हेड कर्व फिट किया जाता है, और <strong>समीकरण</strong> पंक्ति फिट दिखाती है; एक बिंदु को डिज़ाइन बिंदु पढ़ा जाता है, जिसमें शटऑफ हेड उसके हेड का 1.33334 गुना और अधिकतम प्रवाह उसके प्रवाह का 2 गुना होता है, जैसे EPANET उसे पढ़ता है। कोई भी अन्य पंप हेड कर्व, और अन्य हर प्रकार, अपने बिंदुओं को सीधी रेखाओं से जोड़ता है। पंप या वाल्व अपना कर्व <strong>गुण</strong> में बताता है, जहाँ कर्व सूची का अंतिम विकल्प, <strong>कर्व संपादित करें…</strong>, यह अनुभाग खोलता है।</td></tr><tr><td><strong>पाइप प्रकार</strong></td><td>व्यास, खुरदरापन और अभिक्रिया गुणांकों की एक परिभाषा जिसका कई पाइप संदर्भ लेते हैं। परिभाषा में कोई गुण खाली छोड़ा जा सकता है और तब हर पाइप के लिए दर्ज किया जा सकता है। <strong>गुण</strong> में, पाइप प्रकार जो मान बताता है वे अक्षम होते हैं, और <strong>पाइप प्रकार से अलग करें</strong> उन्हें पाइप में कॉपी कर देता है और पाइप का उस प्रकार का उपयोग बंद कर देता है।</td></tr><tr><td><strong>फ़िटिंग</strong></td><td>फ़िटिंग की सूचियाँ, हर एक की मात्रा के साथ, जो जोड़कर किसी पाइप या पाइप प्रकार के लिए एक स्थानीय हानि गुणांक, k, बनती हैं। प्रस्तावित फ़िटिंग EPANET 2.2 उपयोगकर्ता मैनुअल की तालिका 3.3 की तेरह फ़िटिंग और <strong>अन्य फ़िटिंग</strong> हैं। एक चुनने पर उसका गुणांक पंक्ति में कॉपी हो जाता है, जहाँ उसे बदला जा सकता है।</td></tr><tr><td><strong>नियंत्रण</strong></td><td>हर एक EPANET सिंटैक्स में एक कथन, जैसे <code>LINK id OPEN IF NODE id BELOW value</code>। हर एक के नीचे, बॉक्स बताता है कि वह समझा गया या नहीं।</td></tr><tr><td><strong>नियम</strong></td><td>हर एक में कई पंक्तियाँ, EPANET सिंटैक्स में: RULE, IF, AND, OR, THEN, ELSE और PRIORITY। हर एक के नीचे, बॉक्स बताता है कि वह पढ़ा गया या नहीं।</td></tr></tbody></table>';
$ec_lang['lpn_guide_lib_refs_term']='नाम बदलना, हटाना, और कौन किस मद को संदर्भित करता है';
$ec_lang['lpn_guide_lib_refs_def']='<p>ID उसके अपने खंड में बदली जाती है। खाली ID, या उसी खंड में पहले से उपयोग हो रही ID स्वीकार नहीं होती। किसी मद का नाम बदलने से उसके सारे संदर्भ आधार में और हर परिदृश्य में साथ चले जाते हैं। पैटर्न के लिए संदर्भ हैं: जंक्शन का माँग पैटर्न और उसकी हर माँग श्रेणी का पैटर्न, ग्राहक का माँग पैटर्न, जलाशय का हेड पैटर्न, पंप का गति पैटर्न, और डिफ़ॉल्ट माँग पैटर्न।</p><p>उपयोग में चल रहा पैटर्न हटाया जा सकता है, और उसका हर संदर्भ साफ़ हो जाता है। यदि वह डिफ़ॉल्ट माँग पैटर्न था, तो एक सूचना बताती है कि बिना पैटर्न वाले जंक्शन अब क्या उपयोग करते हैं। उपयोग में चल रहा कर्व, पाइप प्रकार या फ़िटिंग सूची नहीं हटाई जाती। संदेश उन तत्वों के नाम बताता है जो उसका उपयोग करते हैं, और पहले हर एक को दूसरा कर्व दिया जाना चाहिए, या प्रकार या सूची से अलग किया जाना चाहिए।</p>';
$ec_lang['lpn_guide_lib_scn_term']='लाइब्रेरी और परिदृश्य';
$ec_lang['lpn_guide_lib_scn_def']='<p><strong>लाइब्रेरी</strong> हर परिदृश्य में एक जैसी हैं। कोई परिदृश्य किसी तत्व को दूसरे कर्व, पाइप प्रकार, फ़िटिंग सूची या पैटर्न की ओर इंगित कर सकता है, जो उस तत्व का अपना मान है, पर किसी मद की सामग्री अपनी नहीं बनाई जाती। पैटर्न, कर्व, पाइप प्रकार या फ़िटिंग सूची का संपादन उसे हर परिदृश्य के लिए बदल देता है, चाहे कोई भी परिदृश्य खुला हो। नियंत्रण सेट के लिए भी यही सच है: परिदृश्य चुनता है कि वह कौन-सा नियंत्रण सेट उपयोग करे, पर सेट के भीतर के नियंत्रणों और नियमों का संपादन उस सेट को उस हर परिदृश्य के लिए बदल देता है जो उसे चलाता है। डिफ़ॉल्ट माँग पैटर्न मद नहीं, एक सेटिंग है, और परिदृश्य का अपना हो सकता है।</p><p>जो नियंत्रण या नियम खुले परिदृश्य में निष्क्रिय तत्व का नाम लेता है, वह उस परिदृश्य के रन में अनदेखा किया जाता है, और <strong>लाइब्रेरी</strong> बॉक्स उसे सूचीबद्ध करता है। जो ऐसे तत्व का नाम लेता है जो प्रोजेक्ट में है ही नहीं, वह भी एक चेतावनी के साथ अनदेखा किया जाता है।</p>';
$ec_lang['lpn_guide_lib_ctl_term']='रन में नियंत्रण और नियम';
$ec_lang['lpn_guide_lib_ctl_def']='<p>नियंत्रण एक अकेला कथन है, उदाहरण के लिए LINK 10 OPEN AT TIME 1। नियम पंक्तियों का एक ब्लॉक है जो RULE से शुरू होता है। पृष्ठ की भाषा चाहे जो हो, कीवर्ड अंग्रेज़ी में टाइप करें और संख्याएँ प्रोजेक्ट की इकाइयों में। <strong>नियंत्रण जोड़ें</strong> इस नेटवर्क से बना एक कथन डालता है, जो संपादित करने के लिए तैयार रहता है।</p><p>नियंत्रण और नियम परिणाम केवल विस्तारित अवधि सिमुलेशन में बदलते हैं, यानी जब <strong>कुल चलने का समय</strong> 0 से अधिक हो। स्थिर-अवस्था हल को इनमें से कोई नहीं बदलता। दोनों प्रोजेक्ट के साथ सहेजे जाते हैं और EPANET फ़ाइल में लिखे जाते हैं।</p>';
$ec_lang['lpn_guide_lib_import_term']='दूसरे प्रोजेक्ट से लाइब्रेरी आयात करना';
$ec_lang['lpn_guide_lib_import_def']='<p><strong>फ़ाइल</strong>, <strong>आयात करें…</strong>, <strong>लाइब्रेरी…</strong> दूसरी प्रोजेक्ट फ़ाइल खोलता है और उससे पूरी लाइब्रेरी इस प्रोजेक्ट में कॉपी करता है। जिस आइटम का नाम यहाँ पहले से उपयोग में है उसे छोड़ दिया जाता है और सूचीबद्ध किया जाता है, इसलिए यहाँ पहले से मौजूद कुछ नहीं बदलता। फ़ाइल और प्रोजेक्ट जब किसी राशि को अलग इकाइयों में बताते हैं तो एक चेतावनी दिखाई जाती है, और आइटम जैसे लिखे हैं वैसे आयात किए जाते हैं। जो <strong>पाइप प्रकार</strong> ऐसी फ़िटिंग सूची का संदर्भ लेते हैं जो इस प्रोजेक्ट में नहीं है, वे सूचीबद्ध किए जाते हैं; इसे हल करने के लिए उसी फ़ाइल से फ़िटिंग लाइब्रेरी आयात करें।</p>';
$ec_lang['lpn_guide_lib_example_def']='<p>Net1 उदाहरण खोलें और <strong>जल</strong>, <strong>लाइब्रेरी</strong> चुनें। <strong>पैटर्न</strong> में पैटर्न 1, माँग पैटर्न, है, जिसमें 2:00 के अंतर पर 12 गुणक हैं, जो 24:00 को ढकते हैं, और (डिफ़ॉल्ट) से चिह्नित है। <strong>कर्व</strong> में कर्व 1, पंप 9 के लिए पंप कर्व, है, जो एक बिंदु वाला <strong>पंप हेड</strong> कर्व है, 250 ft पर 1500 gpm। <strong>नियंत्रण</strong> में दो कथन हैं: पहला लिंक 9 तब खोलता है जब नोड 2 110 से नीचे जाता है, और दूसरा उसे तब बंद करता है जब नोड 2 140 से ऊपर जाता है। <strong>नियम</strong> में दो नियम हैं जो घड़ी का समय और टैंक 2 का स्तर जाँचते हैं।</p><p><strong>जल</strong>, <strong>गणना करें</strong>, और फिर <strong>जल</strong>, <strong>रिपोर्ट</strong>, <strong>स्थिति परिवर्तन</strong> चुनें। पंप L9 अब 10:00 पर बंद है, 15:00 पर खुला है, और 21:00 पर बंद है, और टैंक N2 अब 22:00 पर खाली हो रहा है। <strong>नियंत्रण</strong> में दूसरे नियंत्रण में 140 को 135 करें और फिर से <strong>जल</strong>, <strong>गणना करें</strong> चुनें। अंतिम बंदी 20:00 पर आ जाती है, और टैंक N2 अब 21:00 पर खाली हो रहा है।</p>';
$ec_lang['lpn_guide_lib_notes_def']='<ul><li>पैटर्न रन जितनी देर चले उतनी देर दोहराया जाता है, इसलिए उसे पूरे रन को ढकने की आवश्यकता नहीं है।</li><li>EPANET फ़ाइल में पाइप प्रकार या फ़िटिंग सूची के लिए कोई जगह नहीं है। फ़ाइल वे संख्याएँ ले जाती है जो हर पाइप पढ़ता है, और निर्यात बताता है कि कौन-से पाइप समतल किए गए।</li><li><strong>लाइब्रेरी</strong> बॉक्स की स्थिति और आकार इसी ब्राउज़र में रखे जाते हैं। मदें प्रोजेक्ट के साथ सहेजी जाती हैं।</li></ul>';
// The Properties chapter, in the entry for the Properties box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_popup">. Held by dev/lpn-spike/user-guide-properties-harness.js.
$ec_lang['lpn_guide_prop_open_term']='गुण खोलना';
$ec_lang['lpn_guide_prop_open_def']='<p><strong>चुनें</strong> मोड में, किसी नोड, लिंक, टेक्स्ट या ग्राहक पर क्लिक करें तो <strong>गुण</strong> उसके पास, या उस जगह खुलता है जहाँ बॉक्स अंतिम बार ले जाया गया था। दूसरे तत्व को चयन में जोड़ने के लिए उस पर Shift-क्लिक करें। एक से अधिक तत्व चुने होने पर बॉक्स वह सूची दिखाता है जो सभी पर एक साथ सेट की जा सकती है (नीचे कई तत्व चुने हुए देखें)। आकृति का कोई <strong>गुण</strong> बॉक्स नहीं होता, क्योंकि उसके बिंदु मानचित्र पर संपादित होते हैं।</p><p>नोड या लिंक के राइट-क्लिक मेनू में <strong>गुण कॉपी करें</strong>, <strong>चयन पर गुण चिपकाएँ</strong> और <strong>समय शृंखला ग्राफ</strong> हैं। टचस्क्रीन पर उसी मेनू के लिए तत्व को दबाकर रखें। <strong>समय शृंखला ग्राफ</strong> को विस्तारित अवधि सिमुलेशन के परिणाम चाहिए।</p>';
$ec_lang['lpn_guide_prop_edit_term']='मान संपादित करना';
$ec_lang['lpn_guide_prop_edit_def']='<p>मान तब लागू होता है जब फ़ील्ड कमिट की जाती है, उसे छोड़कर या Enter दबाकर। वह अपने लेबल में बताई इकाई में बिना रूपांतरण के पढ़ा जाता है, और मानचित्र लेबल, <strong>तालिकाएँ</strong> और परिणाम उसके पीछे चलते हैं। परिकलित मान केवल-पठन पंक्तियाँ हैं जिनमें टाइप करने का कोई बॉक्स नहीं होता। लिंक के लिए वे उसके इनपुट के बाद आते हैं, और नोड के लिए उनके बीच बैठते हैं। वे अंतिम गणना के परिणाम हैं, दिखाए गए समय पर, और <strong>स्वतः फिर से गणना करें</strong> से टिक हटा होने पर वे अंतिम <strong>गणना करें</strong> के होते हैं।</p><p>जो पाइप पाइप प्रकार उपयोग करता है वह प्रकार के बताए मान अक्षम दिखाता है। उन मानों को पाइप में कॉपी करके वहाँ संपादित करने के लिए <strong>पाइप प्रकार से अलग करें</strong> पर क्लिक करें।</p>';
$ec_lang['lpn_guide_prop_id_term']='ID';
$ec_lang['lpn_guide_prop_id_def']='<p>ID शीर्षक पट्टी में संपादित की जाती है। उसमें स्पेस या उद्धरण चिह्न नहीं हो सकता, और नोड की ID किसी दूसरे नोड की ID नहीं हो सकती, न लिंक की ID किसी दूसरे लिंक की। नोड और लिंक की ID एक जैसी हो सकती है। अस्वीकृत ID पुरानी ID को जगह पर रहने देती है और एक संदेश दिखाती है। तत्व का नाम बदलने पर उसके परिदृश्य के अपने मान साथ चले जाते हैं।</p>';
$ec_lang['lpn_guide_prop_scn_term']='परिदृश्य में';
$ec_lang['lpn_guide_prop_scn_def']='<p>आधार के अलावा किसी परिदृश्य में, ऐसे मान का संपादन जिसे परिदृश्य बदल सकते हैं, खुले परिदृश्य के अपने मान के रूप में सहेजा जाता है, और पंक्ति के बाईं ओर निशान लग जाता है। <strong>परिदृश्य प्रबंधक</strong> की प्रविष्टि निशानों का वर्णन करती है और सूची देती है कि हर परिदृश्य में क्या एक जैसा है: ID, <strong>विवरण</strong> और <strong>टैग</strong> वैसे हैं। ग्राहक के कोई परिदृश्य मान नहीं होते। परिदृश्य बदलने पर <strong>गुण</strong> उसी तत्व पर खुला रहता है, और अब खुले परिदृश्य के मान दिखाता है।</p>';
$ec_lang['lpn_guide_prop_multi_term']='कई तत्व चुने हुए';
$ec_lang['lpn_guide_prop_multi_def']='<p>शीर्षक में, उदाहरण के लिए, 2 चयनित लिखा होता है। चयन में हर तत्व प्रकार के लिए बॉक्स में एक खंड होता है, जिसका शीर्षक प्रकार का नाम और उसके तत्वों की संख्या होता है, जैसे पाइप (2), और हर खंड संक्षिप्त किया जा सकता है। खंड वे गुण सूचीबद्ध करता है जो <strong>तालिकाएँ</strong> में स्तंभ हैं और उसके हर तत्व पर सेट किए जा सकते हैं। परिणाम और वे मान जो पाइप प्रकार बताता है सूचीबद्ध नहीं होते। पंक्ति वह मान दिखाती है जो तत्वों में साझा है, या जहाँ अलग हैं वहाँ विभिन्न।</p><p>पंक्ति में मान टाइप करने से वह चयन में उस प्रकार के हर तत्व पर सेट हो जाता है। जिस पंक्ति को छुआ नहीं गया वह कुछ नहीं लिखती। एक सूचना गिनती बताती है, जैसे 2 पर व्यास (in) सेट किया।, और एक बार <strong>पूर्ववत करें</strong> पूरी पंक्ति को वापस कर देता है। आधार के अलावा किसी परिदृश्य में मान अपने मानों के रूप में सहेजे जाते हैं।</p>';
$ec_lang['lpn_guide_prop_example_def']='<p>Net1 उदाहरण खोलें और पाइप 10 पर क्लिक करें। <strong>गुण</strong> पहले इनपुट और फिर दिखाए गए समय के परिणाम सूचीबद्ध करता है: <strong>प्रवाह</strong> 1866.2 gpm, <strong>वेग</strong> 2.4 ft/sec और <strong>हेड हानि</strong> 19.12 ft H2O।</p><p>पाइप 113 पर क्लिक करें और पाइप 31 पर Shift-क्लिक करें। शीर्षक 2 चुने गए पढ़ता है, एकमात्र अनुभाग पाइप (2) है, और <strong>व्यास</strong> में विविध दिखता है, क्योंकि पाइप 31 6 in. और पाइप 113 8 in. है। <strong>व्यास</strong> के लिए 10 दर्ज करें। सूचना <strong>व्यास</strong> (in) 2 पर सेट किया पढ़ती है, दोनों पाइप 10 in. के हैं, और एक <strong>पूर्ववत करें</strong> उन्हें वापस 6 और 8 in. कर देता है।</p>';
// The Settings chapter, in the entry for the Settings box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_settings_box">. Held by dev/lpn-spike/user-guide-settings-harness.js.
$ec_lang['lpn_guide_set_where_term']='खंड, और सेटिंग्स कहाँ सहेजी जाती हैं';
$ec_lang['lpn_guide_set_where_def']='<p>बॉक्स के बाईं ओर की सूची किसी अनुभाग या उप-शीर्षक पर ले जाती है। अनुभाग हैं <strong>विज़ुअलाइज़ेशन</strong> (<strong>नोड लेबल</strong>, <strong>नोड रंग</strong>, <strong>लिंक लेबल</strong>, <strong>लिंक रंग</strong>, <strong>ग्राहक</strong> और <strong>सभी</strong>), <strong>मानचित्र</strong>, <strong>पृष्ठ</strong>, <strong>तत्व</strong> (<strong>ID उपसर्ग</strong>, <strong>आरंभिक मान</strong> और <strong>कस्टम गुण</strong>), <strong>गणना</strong> (<strong>सॉल्वर</strong>, <strong>इकाइयाँ</strong>, <strong>समय</strong>, <strong>हाइड्रॉलिक्स</strong>, <strong>ऊर्जा</strong> और <strong>जल गुणवत्ता</strong>) और <strong>श्रेय</strong>। हर उप-शीर्षक बताता है कि उसकी सेटिंग्स <strong>प्रोजेक्ट के साथ सहेजी गई</strong> हैं या <strong>इस ब्राउज़र में सहेजी गई</strong>। <strong>पृष्ठ</strong> के अंतर्गत की सेटिंग्स और <strong>सॉल्वर</strong> की एक पंक्ति, <strong>रन प्रगति बॉक्स दिखाएँ</strong>, को छोड़कर सब कुछ प्रोजेक्ट के साथ सहेजा जाता है; वह पंक्ति स्वयं <strong>इस ब्राउज़र में सहेजी गई</strong> चिह्नित है।</p><p><strong>तालिकाएँ</strong> में <strong>सेटिंग्स</strong> टैब वही सेटिंग्स पंक्तियों के रूप में उनकी <strong>श्रेणी</strong> और <strong>मान</strong> के साथ सूचीबद्ध करता है, इसलिए किसी सेटिंग को वहाँ भी खोजा और जाँचा जा सकता है।</p>';
$ec_lang['lpn_guide_set_search_term']='खोज';
$ec_lang['lpn_guide_set_search_def']='<p><strong>सेटिंग्स खोजें</strong> में एक या अधिक शब्द टाइप करें, तो केवल वे सेटिंग्स सूचीबद्ध होंगी जिनके नाम या टिप में वे सभी शब्द आते हैं। जो शब्द किसी शीर्षक से मेल खाता है वह उस शीर्षक के अंतर्गत हर सेटिंग दिखाता है। उदाहरण के लिए, अपारदर्शिता <strong>प्रतीक अपारदर्शिता (0 से 1)</strong> और <strong>पृष्ठभूमि छवि अपारदर्शिता (0 से 1)</strong> को सूचीबद्ध करता है; अपारदर्शिता प्रतीक केवल पहली को सूचीबद्ध करता है; और स्प्रिंकलर <strong>एमिटर घातांक</strong> को सूचीबद्ध करता है, जिसके टिप में स्प्रिंकलर आता है और नाम में नहीं। खोज कोई सेटिंग नहीं बदलती।</p>';
$ec_lang['lpn_guide_set_scn_term']='परिदृश्य में सेटिंग्स';
$ec_lang['lpn_guide_set_scn_def']='<p>आधार के अलावा किसी परिदृश्य में, उस सेटिंग के लिए टाइप किया गया मान जिसे परिदृश्य बदल सकते हैं, अपने मान के रूप में सहेजा जाता है, और पंक्ति ठोस बिंदु से चिह्नित होती है। त्रिकोण उस सेटिंग को चिह्नित करता है जिसे खुले परिदृश्य से नीचे के परिदृश्य अपना मान बनाकर बदलते हैं। <strong>परिदृश्य प्रबंधक</strong> की प्रविष्टि बताती है कि कौन-सी सेटिंग्स बदली जा सकती हैं। इकाइयाँ हर परिदृश्य में एक जैसी हैं। डिफ़ॉल्ट पुनर्स्थापित करें आधार के बाहर धुँधला रहता है, और इन नए-तत्व मानों को हर मौजूदा तत्व पर लागू करें वहाँ अस्वीकृत है, क्योंकि वह ड्राइंग को ही बदलता है।</p>';
$ec_lang['lpn_guide_set_units_term']='इकाई बदलना';
$ec_lang['lpn_guide_set_units_def']='<p>हर राशि की <strong>इकाइयाँ</strong> में अपनी इकाई है। जब प्रोजेक्ट के मान उसी इकाई में दर्ज हों, तो उसे बदलने पर पहले एक प्रश्न पूछा जाता है। <strong>रूपांतरित करें</strong> संख्याओं को रूपांतरण से फिर से लिखता है, आपके दिए <strong>दशमलव</strong> तक पूर्णांकित करके (खाली का अर्थ है कोई पूर्णांकन नहीं), ताकि नेटवर्क भौतिक रूप से वही रहे; एक <strong>पूर्ववत करें</strong> संख्याएँ और इकाई दोनों बहाल कर देता है। <strong>रखें</strong> हर संख्या को वैसे ही रखता है जैसे टाइप की गई थी और उसे नई इकाई में पढ़ता है। <strong>रद्द करें</strong> सब कुछ जैसा था वैसा छोड़ देता है।</p><p>Net1 पर उदाहरण: <strong>इकाइयाँ</strong> में <strong>व्यास</strong> के लिए mm चुनें। फ़ील्ड खाली होने पर <strong>रूपांतरित करें</strong> 13 मान फिर से लिखता है, और पाइप 10 457.2 mm पढ़ता है। <strong>रखें</strong> 13 मानों को वैसा ही छोड़ता है, और पाइप 10 18 mm पढ़ता है।</p>';
$ec_lang['lpn_guide_set_assets_term']='नए तत्व, और मौजूदा तत्वों पर मान लागू करना';
$ec_lang['lpn_guide_set_assets_def']='<p><strong>ID उपसर्ग</strong> और <strong>आरंभिक मान</strong> अब से बनाए जाने वाले तत्वों के लिए हैं। वे पहले से बने तत्वों को नहीं बदलते। <strong>ID उपसर्ग</strong> के बगल में <strong>सभी पर लागू करें</strong> उस प्रकार के हर मौजूदा तत्व को ऐसी ID देता है जो उपसर्ग से शुरू होती है; हर एक अपनी संख्या रखता है, और जो ID संख्या पर समाप्त नहीं होती वह नहीं बदलती। इन नए-तत्व मानों को हर मौजूदा तत्व पर लागू करें एक प्रश्न के बाद हर मौजूदा तत्व पर वे गुण बदल देता है, पर केवल उन गुणों के लिए जिनके लेबल मानचित्र पर दिख रहे हैं। <strong>पूर्ववत करें</strong> इसे वापस कर देता है।</p>';
$ec_lang['lpn_guide_set_reset_term']='डिफ़ॉल्ट पुनर्स्थापित करें और फिर से नई शुरुआत करें';
$ec_lang['lpn_guide_set_reset_def']='<p>डिफ़ॉल्ट पुनर्स्थापित करें पहले पूछता है, और फिर खुले प्रोजेक्ट के <strong>ID उपसर्ग</strong>, नए-तत्व मान, सॉल्वर सेटिंग्स, मानचित्र रूप-रंग, लीजेंड की स्थिति और दिखने वाले लेबल उनके मूल मानों पर लौटा देता है। नेटवर्क नहीं बदलता, दूसरे प्रोजेक्ट प्रभावित नहीं होते, और एक <strong>पूर्ववत करें</strong> सेटिंग्स को वापस ला देता है।</p><p><strong>फिर से नई शुरुआत करें</strong> पहले पूछता है, और फिर हर प्रोजेक्ट, हर पृष्ठभूमि छवि, सभी सेटिंग्स और इस ब्राउज़र में सहेजे गए इकाई चयन मिटा देता है, और पृष्ठ को ऐसे फिर से लोड करता है जैसे नया आगंतुक देखेगा। इसे पूर्ववत नहीं किया जा सकता।</p>';
// The Toolbar chapter (Task 785), terms in the Toolbar section above its rows. Held by
// dev/lpn-spike/user-guide-toolbar-harness.js.
$ec_lang['lpn_guide_tb_row_term']='पंक्ति पढ़ना';
$ec_lang['lpn_guide_tb_row_def']='<p>हर पंक्ति एक टूलबार बटन है, पट्टी के क्रम में, समूहों के बीच एक रेखा के साथ। पंक्ति बटन का आइकन, नाम और टिप दिखाती है, फिर उसकी कुंजियाँ। जहाँ कोई मेनू पंक्ति वही काम करती है, वहाँ पंक्ति में इसमें भी शब्दों के बाद मेनू पथ भी दिखता है। किसी पंक्ति पर क्लिक करने से टूलबार पर बटन की ओर संकेत होता है। यह बटन को कभी चलाता नहीं। जब बटन स्क्रीन पर न हो, तो पंक्ति वही काम करने वाली मेनू पंक्ति खोल देती है।</p>';
$ec_lang['lpn_guide_tb_dim_term']='धुँधले नाम';
$ec_lang['lpn_guide_tb_dim_def']='<p>धुँधला नाम उस बटन का है जो अभी स्क्रीन पर नहीं है। जो बटन स्क्रीन पर है वह धुँधला नहीं होता, चाहे वह उस क्षण कोई काम कर सके या नहीं। <strong>स्वतः फिर से गणना करें</strong> पर टिक होने पर <strong>गणना करें</strong> धुँधला रहता है, क्योंकि बटन तभी दिखता है जब वह सेटिंग साफ़ हो।</p><p>फ़ोन में खड़ी स्थिति में टूलबार पर केवल पाँच रन नियंत्रण रहते हैं। बाकी हर नाम धुँधला होता है, और उस पर क्लिक करने से वही काम करने वाली मेनू पंक्ति खुलती है। <strong>निचला पैनल</strong> बटन की कोई मेनू पंक्ति नहीं है, इसलिए उसकी पंक्ति केवल यह बता सकती है कि नियंत्रण स्क्रीन पर नहीं है।</p>';
$ec_lang['lpn_guide_tb_two_term']='कोने में त्रिकोण वाले बटन';
$ec_lang['lpn_guide_tb_two_def']='<p><strong>पूरा चित्र दिखाएँ</strong> और <strong>एक विंडो चुनें</strong> के निचले दाएँ कोने में एक छोटा त्रिकोण है। बटन को दूसरी बार दबाने पर, बीच में कुछ और दबाए बिना, वह बदल जाता है: <strong>पूरा चित्र दिखाएँ</strong> <strong>ज़ूम विंडो</strong> बन जाता है, और <strong>एक विंडो चुनें</strong> विंडो, लासो और बहुभुज आकारों में घूमता है। <strong>पूरा चित्र दिखाएँ</strong> के कोने पर क्लिक करने से दृश्य को फ़िट किए बिना सीधे <strong>ज़ूम विंडो</strong> शुरू हो जाता है।</p>';
// The Menus chapter (Task 785), two terms after the ruled keys table. Held by dev/lpn-spike/user-guide-menus-harness.js.
$ec_lang['lpn_guide_mn_list_term']='मेनू सूची पढ़ना';
$ec_lang['lpn_guide_mn_list_def']='<p>सूची मेनू से ही बनाई जाती है: <strong>फ़ाइल</strong>, <strong>संपादन</strong>, <strong>मानचित्र</strong>, <strong>जल</strong> और <strong>सहायता</strong>, हर एक अपने शीर्षक के नीचे, फ़्लाई-आउट की पंक्तियाँ उस पंक्ति के नीचे इंडेंट की हुई जो उसे खोलती है, और समूहों के बीच एक रेखा। यह उन पंक्तियों को छोड़ती है जो अभी छिपी हैं, मेनू के भीतर के शीर्षकों को, और प्रोजेक्ट या ब्राउज़र से नाम पाने वाली पंक्तियों को, जैसे परिदृश्य के नाम। यह एक फ़्लाई-आउट की गहराई तक जाती है, और इसमें भाषा मेनू की कोई प्रविष्टि नहीं है। जो पंक्ति अभी अक्षम है वह फिर भी सूचीबद्ध होती है, यह दिखाने वाले किसी निशान के बिना कि वह अक्षम है। किसी पंक्ति पर क्लिक करने से मेनू और फ़्लाई-आउट उस पंक्ति की ओर संकेत करते हुए खुलते हैं। यह पंक्ति को कभी चलाता नहीं।</p>';
$ec_lang['lpn_guide_mn_kbd_term']='कीबोर्ड से मेनू';
$ec_lang['lpn_guide_mn_kbd_def']='<p>Alt+Shift के बाद के अक्षर तय स्थानों की कुंजियाँ हैं: F <strong>फ़ाइल</strong> के लिए, E <strong>संपादन</strong> के लिए, M <strong>मानचित्र</strong> के लिए, W <strong>जल</strong> के लिए, H <strong>सहायता</strong> के लिए, और L भाषा के लिए, हर कीबोर्ड लेआउट और हर भाषा में। F10 के बाद, केवल मेनू का अक्षर उसे खोल देता है, और मेनू पट्टी पर Esc फ़ोकस को वहीं लौटा देता है जहाँ वह था।</p><p>जो पंक्तियाँ केवल पॉइंटर से उपयोग हो सकती हैं उनका कोई अक्षर नहीं होता, और तीर कुंजियाँ उन्हें छोड़ देती हैं। इनमें <strong>वर्टेक्स</strong>, तीन क्षेत्र चयन, <strong>सम्मिलित करें</strong> के औज़ार, <strong>ज़ूम विंडो</strong> और <strong>स्क्रीनशॉट</strong> शामिल हैं।</p>';
// The Map chapter (Task 785): terms after the ruled keys table. Held by dev/lpn-spike/user-guide-map-harness.js.
$ec_lang['lpn_guide_map_undo_term']='पूर्ववत करें और फिर से करें';
$ec_lang['lpn_guide_map_undo_def']='<p>Ctrl+Z अंतिम बदलाव पूर्ववत करता है, और Ctrl+Y या Ctrl+Shift+Z उसे फिर से करता है। <strong>तालिकाएँ</strong> के सेल में, जब सेल केवल चयनित हो तब कुंजियाँ प्रोजेक्ट की होती हैं, और टाइप करना शुरू होने के बाद सेल के टेक्स्ट की। पृष्ठ अंतिम 20 चरण रखता है, केवल मेमोरी में, और प्रोजेक्ट बदलने पर वे साफ़ हो जाते हैं। एक चरण ड्राइंग के साथ परिदृश्यों, खुले परिदृश्य और इकाइयों को भी बहाल करता है।</p>';
$ec_lang['lpn_guide_map_del_def']='<p>Delete या Backspace चयन को हटाता है, सिवाय किसी फ़ील्ड में टाइप करते समय, जब कुंजी फ़ील्ड के पाठ को संपादित करती है। कुछ भी चयनित न होने पर Delete संदेश दिखाता है कि कुछ चयनित नहीं है, और Backspace कुछ नहीं करता। एक बार <strong>पूर्ववत करें</strong> कई तत्वों के हटाने को वापस कर देता है। आधार के अलावा किसी परिदृश्य में, Delete आधार में मौजूद तत्व को नहीं हटाता; <strong>परिदृश्य प्रबंधक</strong> की प्रविष्टि बताती है कि वह क्या करता है।</p>';
$ec_lang['lpn_guide_map_esc_term']='Esc';
$ec_lang['lpn_guide_map_esc_def']='<p>जो Esc किसी मेनू, पुल-डाउन या बॉक्स को बंद करता है, वह और कुछ नहीं करता। <strong>गुण</strong>, <strong>सेटिंग्स</strong> और <strong>लाइब्रेरी</strong> बॉक्स तभी बंद होते हैं जब फ़ोकस बॉक्स में हो और पॉइंटर उस पर हो। इनमें से कुछ भी खुला न हो, तो Esc सक्रिय औज़ार को <strong>चुनें</strong> पर लौटा देता है, और <strong>चुनें</strong> में चयन साफ़ कर देता है। आधा बना पाइप छोड़ने के लिए एक Esc लगता है और <strong>चुनें</strong> पर लौटने के लिए दूसरा। किसी फ़ील्ड में, Esc फ़ील्ड का होता है।</p>';
$ec_lang['lpn_guide_map_letters_term']='अक्षर, अंक और ज़ूम कुंजियाँ';
$ec_lang['lpn_guide_map_letters_def']='<p>W <strong>ज़ूम विंडो</strong> शुरू करता है, A क्षेत्र का चयन शुरू करता है (A को फिर दबाने से विंडो, लासो और बहुभुज बारी-बारी आते हैं), और F आकृति बनाता है। प्लस या बराबर कुंजी ज़ूम इन करती है, और माइनस कुंजी ज़ूम आउट करती है, एक व्हील चरण से। ये कुंजियाँ और अंक 0 से 9 मानचित्र पर कुछ नहीं करते जब कोई दूसरी कुंजी उन्हें शॉर्टकट बनाती है, जैसे Ctrl+C, फ़ील्ड में टाइप करते समय कुछ नहीं करते, और खुले मेनू के अक्षर उसकी पंक्तियों के लिए छोड़ देते हैं। चयनित <strong>तालिकाएँ</strong> सेल पर टाइप किया गया अंक औज़ार चुनने की जगह सेल को अधिलेखित कर देता है।</p>';
// The Tables chapter (Task 785): terms after the two ruled key tables. Held by dev/lpn-spike/user-guide-tables-harness.js.
$ec_lang['lpn_guide_tbl_tabs_term']='टैब';
$ec_lang['lpn_guide_tbl_tabs_def']='<p>फलक खोलने के लिए <strong>निचला पैनल</strong> बटन पर क्लिक करें या <strong>जल</strong>, <strong>तालिकाएँ</strong> चुनें। इसके टैब, बाएँ से दाएँ, हैं: <strong>जंक्शन</strong>, <strong>जलाशय</strong>, <strong>टंकियाँ</strong>, <strong>पाइप</strong>, <strong>पंप</strong>, <strong>वाल्व</strong>, टेक्स्ट, <strong>ग्राहक</strong>, <strong>आकृतियाँ</strong>, <strong>सेटिंग्स</strong>, <strong>परिदृश्य</strong>, <strong>समय शृंखला</strong>, <strong>प्रोफ़ाइल</strong>, <strong>आवृत्ति</strong> और <strong>प्रवाह संतुलन</strong>। <strong>बेसिक मोड</strong> साफ़ होने पर <strong>परिदृश्य</strong> टैब दिखता है। स्तंभ की चौड़ाई, क्रम और दृश्यता इसी ब्राउज़र में रखे जाते हैं, प्रोजेक्ट में नहीं।</p>';
$ec_lang['lpn_guide_tbl_cell_term']='सेल को चुनना, उसमें दर्ज करना और उसे संपादित करना';
$ec_lang['lpn_guide_tbl_cell_def']='<p>सेल तीन अवस्थाओं में से एक में होता है। जब वह केवल चयनित हो, तो तीर कुंजियाँ सेल से सेल पर जाती हैं, और Ctrl+Z प्रोजेक्ट का <strong>पूर्ववत करें</strong> है। चयनित सेल पर कोई अक्षर टाइप करने से प्रविष्टि शुरू होती है: टाइप किया गया टेक्स्ट मान को बदल देता है, और तीर कुंजी उसे कमिट करके अगले सेल पर चली जाती है। F2 या डबल-क्लिक सेल को संपादन के लिए खोलता है: कर्सर मान में होता है, और तीर कुंजियाँ कर्सर को चलाती हैं। प्रविष्टि और संपादन दोनों में, Ctrl+Z टाइप किए हुए को पूर्ववत करता है। Esc प्रविष्टि या संपादन को रद्द कर देता है और सेल को चयनित छोड़ देता है।</p>';
$ec_lang['lpn_guide_tbl_fill_term']='भरना, फ़िल्टर और परिदृश्य';
$ec_lang['lpn_guide_tbl_fill_def']='<p>Ctrl+D चयनित सीमा को उसकी ऊपरी पंक्ति से नीचे भरता है, और Ctrl+Enter उसे सक्रिय सेल के मान से भरता है। दोनों <strong>ID</strong> स्तंभ और केवल-पठन सेल को नहीं छूते, और एक सूचना बताती है कि कितने सेल भरे गए और कितने नहीं बदले। Ctrl+Shift+L केवल मानचित्र पर चयनित तत्व दिखाता है। फ़िल्टर चालू होने पर, Ctrl+A और Ctrl+D केवल दिखाई गई पंक्तियों पर काम करते हैं, और जो पंक्ति इस तरह संपादित हुई कि अब मेल नहीं खाती वह तब तक रहती है जब तक फ़िल्टर फिर से लागू न किया जाए।</p><p>आधार के अलावा किसी परिदृश्य में, सेल का संपादन, Ctrl+D, Ctrl+Enter और पेस्ट खुले परिदृश्य के अपने मानों के रूप में सहेजे जाते हैं।</p>';
// The Boxes chapter (Task 785): terms after Tom's two paragraphs. Held by dev/lpn-spike/user-guide-boxes-harness.js.
$ec_lang['lpn_guide_bx_dock_term']='डॉक करना और टैब';
$ec_lang['lpn_guide_bx_dock_def']='<p>बॉक्स की शीर्षक पट्टी के कोने में <strong>मानचित्र के बाईं ओर डॉक करें</strong>, <strong>मानचित्र के दाईं ओर डॉक करें</strong> और <strong>फ़्लोट</strong> होते हैं, और बॉक्स के डॉक होने पर <strong>ऑटो-हाइड</strong> भी। डॉक किया गया बॉक्स मानचित्र के बगल में एक स्तंभ होता है। <strong>ऑटो-हाइड</strong> के साथ, वह मानचित्र के किनारे एक पतली पट्टी पर एक टैब होता है। टैब बॉक्स को होवर पर खोलता है, माउस या पेन से 150 ms के बाद, या क्लिक या टैप पर। जब पॉइंटर बॉक्स से बाहर चला जाए और फ़ोकस उसके भीतर न हो, जब आप उसके बाहर कहीं दबाएँ, या जब आप Esc दबाएँ, तब बॉक्स अपने टैब में सिमट जाता है। सिमटा हुआ बॉक्स फिर भी खुला है। जो मेनू पंक्ति या टूलबार बटन उसे खोलता है वह उसे उसके टैब से फैला देता है।</p><p>डॉक किए गए बॉक्स को उसकी शीर्षक पट्टी से खींचने पर वह फ़्लोट हो जाता है और ऑटो-हाइड बंद हो जाता है। एक ओर डॉक किए गए बॉक्स एक ही चौड़ाई साझा करते हैं, और मानचित्र कम से कम 320 px रखता है। टैब को खींचकर, या फ़ोकस किए गए टैब पर Alt+ऊपर या Alt+नीचे दबाकर क्रम बदला जाता है।</p>';
$ec_lang['lpn_guide_bx_keep_term']='बॉक्स क्या याद रखता है';
$ec_lang['lpn_guide_bx_keep_def']='<p>हर बॉक्स इस ब्राउज़र में यह रखता है: वह कहाँ फ़्लोट होता है, उसका आकार, वह खुला है या नहीं, उसका डॉक पक्ष, वह ऑटो-हाइड होता है या नहीं, उसकी डॉक चौड़ाई, और उसके टैब की जगह। <strong>गुण</strong>, <strong>क्रांतिकता विश्लेषण</strong>, <strong>माँग स्केलिंग</strong> और <strong>कैलिब्रेशन</strong> केवल अपना डॉक पक्ष, ऑटो-हाइड, टैब की जगह और खुला है या नहीं रखते; वे कहाँ फ़्लोट होते हैं यह एक पृष्ठ लोड तक रहता है। जिस ब्राउज़र में कोई सहेजा हुआ लेआउट नहीं है वह कुछ बॉक्स को टैब के रूप में डॉक करके शुरू करता है, और जब तक कोई बॉक्स बदला न जाए कुछ संग्रहीत नहीं होता।</p>';
$ec_lang['lpn_guide_bx_phone_term']='फ़ोन पर';
$ec_lang['lpn_guide_bx_phone_def']='<p>640 px या उससे संकरी चौड़ाई पर, डॉक किया गया बॉक्स हमेशा एक ऑटो-हाइड टैब होता है, और वह मानचित्र के ऊपर एक पैनल के रूप में खुलता है। कुछ भी पिन नहीं होता। जो बॉक्स डॉक नहीं है वह पूरी विंडो भर देता है।</p>';
// The Fire flow analysis chapter (Task 785), in the entry for its box. Held by dev/lpn-spike/user-guide-fireflow-harness.js.
$ec_lang['lpn_guide_ff_asks_term']='हर जंक्शन से क्या पूछा जाता है';
$ec_lang['lpn_guide_ff_asks_def']='<p>हर परखे गए जंक्शन के दो परीक्षण होते हैं, नेटवर्क की एक प्रति पर, स्क्रीन पर दिख रहे समय चरण पर और खुले परिदृश्य में। पहला पूछता है कि अवशिष्ट दाब बनाए रखते हुए जंक्शन कितना प्रवाह दे सकता है। जंक्शन पर एक प्रवाह लगाया जाता है, और बार-बार हल करके उसे सीमित किया जाता है, 10000 gpm के बराबर एक ऊपरी सीमा तक। जो जंक्शन ऊपरी सीमा पर भी अवशिष्ट दाब बनाए रखता है उसे ऊपरी सीमा से अधिक देने वाला बताया जाता है। दूसरा परीक्षण, डिज़ाइन जाँच, जंक्शन पर आवश्यक प्रवाह लगाता है और पूछता है कि क्या उसके दायरे का कोई अन्य जंक्शन <strong>अनुमत न्यूनतम प्रणाली दाब</strong> से नीचे जाता है, या उसके दायरे का कोई पाइप <strong>अनुमत अधिकतम वेग</strong> से ऊपर चलता है। जब उसका दायरा <strong>कोई नहीं</strong> है तब डिज़ाइन जाँच नहीं की जाती।</p><p>जिस जंक्शन का अपना <strong>आवश्यक फायर फ्लो</strong> गुण है उसे उसी मान के विरुद्ध परखा जाता है, और हर अन्य जंक्शन को बॉक्स के मान के विरुद्ध।</p>';
$ec_lang['lpn_guide_ff_result_term']='परिणाम पढ़ना';
$ec_lang['lpn_guide_ff_result_def']='<p>सारांश उन जंक्शनों को गिनता है जो सभी जाँचों में सफल रहे, उन जंक्शनों को जो फायर फ्लो में विफल रहे, और उन जंक्शनों को जिन्होंने सिस्टम के बाकी हिस्से को प्रभावित किया। तालिका हर जाँचे गए जंक्शन के लिए सूचीबद्ध करती है: कोई भी फायर फ्लो खींचे जाने से पहले का <strong>स्थिर दाब</strong>, <strong>आवश्यक प्रवाह</strong>, <strong>आवश्यक प्रवाह पर दाब</strong>, <strong>उपलब्ध प्रवाह</strong>, <strong>बनाए रखा अवशिष्ट</strong>, डिज़ाइन जाँच का <strong>सबसे बुरा असर</strong> और <strong>डिज़ाइन सीमा</strong>, <strong>रन</strong> की संख्या, जो पूरे नेटवर्क को हल करने की संख्या है, और <strong>विफलता मोड</strong>। जिस सेल में संख्या नहीं है वह डैश दिखाता है, शून्य कभी नहीं। जो जंक्शन हल नहीं हो सका वह संख्याओं की जगह अपना कारण दिखाता है। तालिका अधिकतम 200 जंक्शन छापती है और बताती है कि कितने नहीं छापे।</p>';
$ec_lang['lpn_guide_ff_marks_term']='वलय, रोकें, और एक समय में एक विश्लेषण';
$ec_lang['lpn_guide_ff_marks_def']='<p>रन के बाद, जाँचे गए हर जंक्शन का वृत्त मानचित्र पर उसके परिणाम के अनुसार रेखांकित होता है, और रेखाएँ रंग के साथ-साथ डैश पैटर्न में भी भिन्न होती हैं। केवल मानचित्र पर चयनित जंक्शनों को जाँचने के लिए <strong>चयनित जंक्शन</strong> चुनें; बाकी जो भी चयनित है वह गिना जाता है और जाँचा नहीं जाता। <strong>रोकें</strong> रन को समाप्त करता है और जो जंक्शन पूरे हो चुके हैं उन्हें रखता है। फायर फ्लो, क्रांतिकता और माँग स्केलिंग विश्लेषणों में से एक समय में केवल एक चलता है।</p>';
$ec_lang['lpn_guide_ff_example_def']='<p>Net1 उदाहरण खोलें, <strong>जल</strong>, <strong>विश्लेषण</strong>, <strong>फायर फ्लो विश्लेषण…</strong> चुनें, और बॉक्स को जैसा खुला है वैसा रखकर <strong>रन करें</strong> पर क्लिक करें। समय चरण 0:00 है, और रन पूरे नेटवर्क को 135 बार हल करता है। नौ में से आठ जंक्शन सभी जाँचों में सफल होते हैं। जंक्शन N32 फायर फ्लो में विफल होता है: उसका स्थिर दाब 111 psi है, आवश्यक 1000 gpm पर केवल 1.19 psi बचता है, और उसका उपलब्ध प्रवाह 892 gpm है। जंक्शन N31 1339 gpm दे सकता है, और जंक्शन N12 10000 gpm से अधिक।</p>';
// The Criticality analysis chapter (Task 785). Held by dev/lpn-spike/user-guide-criticality-harness.js.
$ec_lang['lpn_guide_cr_case_term']='हर मामला क्या करता है';
$ec_lang['lpn_guide_cr_case_def']='<p>दायरे के हर लिंक के लिए, लिंक को नेटवर्क की एक प्रति पर निष्क्रिय किया जाता है, और प्रति को खुले परिदृश्य में स्क्रीन पर दिख रहे समय चरण पर हल किया जाता है। एक रन हर लिंक के लिए एक हल है और एक और हल जिसमें कुछ टूटा नहीं है। जो जंक्शन जलाशय या टैंक तक किसी खुले रास्ते के बिना रह जाता है वह कट जाता है: हल से पहले उसे हटा दिया जाता है, और उसकी माँग <strong>अपूर्ण माँग</strong> के रूप में गिनी जाती है। टैंक स्रोत नहीं है। जिस लिंक के नुकसान से माँग वाला कोई जंक्शन जलाशय या आपूर्ति जंक्शन (ऋणात्मक माँग वाला जंक्शन) तक किसी खुले रास्ते के बिना रह जाता है, उसे दाब चाहे जो हों, विफल आँका जाता है, और वे जंक्शन कट-ऑफ स्तंभ में आपूर्ति के बिना छूट गए शब्दों के बाद सूचीबद्ध होते हैं; जो आपूर्ति जंक्शन स्वयं कट जाता है वह भी वहाँ सूचीबद्ध होता है। पूरे सिमुलेशन में टैंक तब तक आपूर्ति करता है जब तक वह खाली न हो जाए, जिसे टैंक-खाली स्तंभ बताता है, इसलिए केवल टैंक से पोषित जंक्शन आपूर्ति के बिना छूटा हुआ सूचीबद्ध नहीं होता। जो जंक्शन अब भी जुड़े हैं उनमें से, <strong>न्यूनतम से नीचे जंक्शन</strong> उन्हें सूचीबद्ध करता है जिनका दाब <strong>अनुमत न्यूनतम दाब</strong> से नीचे गिरता है। जो जंक्शन कुछ न टूटे होने पर भी उससे नीचे है उसे किसी लिंक के विरुद्ध नहीं गिना जाता, और सारांश बताता है कि ऐसे कितने हैं। <strong>अनुमत न्यूनतम दाब</strong> वही सेटिंग है जो <strong>फायर फ्लो विश्लेषण</strong> का <strong>अनुमत न्यूनतम प्रणाली दाब</strong> बॉक्स है।</p>';
$ec_lang['lpn_guide_cr_dead_term']='डेड एंड, और सूची';
$ec_lang['lpn_guide_cr_dead_def']='<p>डेड एंड लिंक वह है जिसके हटने से वे जंक्शन कट जाते हैं जिन तक केवल उसी से पहुँचा जा सकता है। उसके आगे सब कुछ उसकी हानि है, इसलिए <strong>डेड एंड छोड़ें</strong> पर टिक होने पर लिंक हल नहीं किया जाता, और सारांश बताता है कि कितने छोड़े गए। सूची हर लिंक के लिए <strong>अपूर्ण माँग</strong>, <strong>कटे जंक्शन</strong> और <strong>न्यूनतम से नीचे जंक्शन</strong> दिखाती है, हर एक में संख्या और पहली पाँच ID के साथ, और किसी ID पर क्लिक करने से मानचित्र पर उस तक जाया जाता है। जो लिंक सिस्टम को कुछ खोने देते हैं वे पहले सूचीबद्ध होते हैं जब तक सॉर्ट करने के लिए स्तंभ शीर्षक पर क्लिक न किया जाए, और सारांश उन्हें जाँचे गए लिंकों की संख्या के सामने गिनता है। केवल मानचित्र पर चयनित लिंक तोड़ने के लिए <strong>चयनित लिंक</strong> चुनें।</p>';
$ec_lang['lpn_guide_cr_example_def']='<p>Net1 उदाहरण खोलें, <strong>जल</strong>, <strong>विश्लेषण</strong>, <strong>क्रांतिकता विश्लेषण…</strong> चुनें, <strong>अनुमत न्यूनतम दाब</strong> के लिए 116 दर्ज करें, और <strong>रन करें</strong> पर क्लिक करें। समय चरण 0:00 है, और रन पूरे नेटवर्क को 14 बार हल करता है। L9 (पंप) और L10 नेटवर्क की आपूर्ति के लिए केवल टैंक छोड़ते हैं, इसलिए हर एक विफल आँका जाता है और जंक्शनों को आपूर्ति के बिना छूटा हुआ सूचीबद्ध करता है। 13 में से चार लिंक, जब वे बाहर हों, किसी जंक्शन को 116 psi से नीचे गिराते हैं: L9 (N10, N11 और N21), L10 (N11 और N21), L111 (N21 और N22), और L112 (N21 और N22)। दो जंक्शन कुछ टूटे बिना पहले से 116 psi से नीचे हैं और गिने नहीं जाते। चूँकि Net1 लूप वाला है, एक लिंक के खोने से कोई जंक्शन कभी कटता नहीं।</p>';
// The Demand scaling chapter (Task 785). Held by dev/lpn-spike/user-guide-demandscale-harness.js.
$ec_lang['lpn_guide_ds_run_def']='<p><strong>रन करें</strong> चुने गए जंक्शनों की माँगों को <strong>माँग स्केल</strong> से गुणा करता है, नेटवर्क की एक प्रति पर, स्क्रीन पर दिखाए समय चरण पर और खुले परिदृश्य में। यह दो हल करता है, एक माँगों को जैसी हैं वैसी रखकर और एक स्केल करके। परिणाम <strong>न्यूनतम दाब</strong> और <strong>अधिकतम वेग</strong> सूचीबद्ध करता है, हर एक में <strong>स्केल किया</strong> मान <strong>बिना स्केल</strong> मान के बगल में, जो वह मान है जो मानचित्र दिखाता है। हर सूची में दस पंक्तियाँ होती हैं, और बॉक्स बताता है कि कितने लिंक वह नहीं दिखाता। <strong>माँग स्केल</strong> खुले परिदृश्य के माँग गुणक के अतिरिक्त लागू होता है, और प्रोजेक्ट में कभी सहेजा नहीं जाता।</p>';
$ec_lang['lpn_guide_ds_find_def']='<p><strong>खोजें</strong> 0 से 20 तक, निकटतम 0.01 तक, माँग पैमानों में उस सबसे बड़े पैमाने को खोजता है जिस पर हर चुना गया जंक्शन कम से कम <strong>अनुमत न्यूनतम दाब</strong> बनाए रखता है। यह पैमाना और वहाँ का सबसे कम दाब बताता है, और अगले चरण के लिए भी यही, जहाँ दाब पहली बार सीमा से नीचे गिरता है। यदि दर्ज की गई माँगें पहले ही किसी जंक्शन को सीमा से नीचे छोड़ती हैं, तो उत्तर पर चेतावनी चिह्न लगता है। यदि 20 पर हर जंक्शन सीमा बनाए रखता है, तो उत्तर यह कहता है। <strong>रोकें</strong> बिना उत्तर के खोज समाप्त करता है। <strong>अनुमत न्यूनतम दाब</strong> वही सेटिंग है जो <strong>फायर फ्लो विश्लेषण</strong> का <strong>अनुमत न्यूनतम प्रणाली दाब</strong> बॉक्स है।</p>';
$ec_lang['lpn_guide_ds_scope_term']='जंक्शन, और समय चरण';
$ec_lang['lpn_guide_ds_scope_def']='<p><strong>चयनित जंक्शन</strong> के साथ, केवल मानचित्र पर चयनित जंक्शन स्केल और जाँचे जाते हैं। दूसरे जंक्शन जैसे हैं वैसे रहते हैं, और जो सीमा से नीचे गिरते हैं वे उत्तर को सीमित किए बिना सूचीबद्ध होते हैं। केवल स्क्रीन पर दिखाया समय चरण स्केल होता है, और स्तर और स्थितियाँ उसी से ली जाती हैं। पीक को जाँचने के लिए, रन करने से पहले घड़ी को पीक माँग पर ले जाएँ।</p>';
$ec_lang['lpn_guide_ds_example_def']='<p>Net1 उदाहरण खोलें और <strong>जल</strong>, <strong>विश्लेषण</strong>, <strong>माँग स्केलिंग…</strong> चुनें। समय चरण 0:00 पर, बॉक्स को जैसा खुला है वैसा रखकर <strong>खोजें</strong> पर क्लिक करें। हर जंक्शन 5.76 के माँग स्केल तक कम से कम 20 psi रखता है, जहाँ जंक्शन N32 पर न्यूनतम दाब 20.11 psi है। 5.77 पर वह 19.8 psi है, और खोज में 13 हल लगे। <strong>माँग स्केल</strong> के लिए 3 दर्ज करें और <strong>रन करें</strong> पर क्लिक करें: जंक्शन N32 बिना स्केल के 111 psi से घटकर 85.99 psi हो जाता है, और लिंक L112 0.535 ft/sec से बढ़कर 3.13 ft/sec हो जाता है।</p>';
// The Pump energy chapter (Task 785). Held by dev/lpn-spike/user-guide-energy-harness.js.
$ec_lang['lpn_guide_en_read_term']='रिपोर्ट पढ़ना';
$ec_lang['lpn_guide_en_read_def']='<p><strong>जल</strong>, <strong>रिपोर्ट</strong>, <strong>पंप ऊर्जा</strong> चुनें। रिपोर्ट अंतिम विस्तारित अवधि सिमुलेशन में हर पंप की शक्ति का समाकलन करती है, इसलिए इसे 0 से अधिक <strong>कुल चलने का समय</strong> और एक गणना चाहिए। हर पंप के लिए वह सूचीबद्ध करती है: <strong>रन का %</strong>, दक्षता, <strong>औसत kW</strong>, <strong>पीक kW</strong>, kWh और <strong>लागत</strong>। <strong>औसत kW</strong> वह औसत है जब पंप चल रहा था, निष्क्रिय अवधियों में नहीं। तालिका के नीचे हैं: <strong>उपयोग हुई ऊर्जा</strong>, <strong>ऊर्जा की लागत</strong>, <strong>पीक बिजली उपयोग</strong>, <strong>पीक माँग की लागत</strong> और <strong>कुल लागत</strong>। जिस नेटवर्क में पंप नहीं हैं उसमें रिपोर्ट करने को कुछ नहीं है।</p>';
$ec_lang['lpn_guide_en_set_term']='संख्याएँ क्या तय करता है';
$ec_lang['lpn_guide_en_set_def']='<p><strong>सेटिंग्स</strong>, <strong>ऊर्जा</strong> में हैं: <strong>पंप दक्षता (प्रतिशत)</strong>, जो हर उस पंप के लिए उपयोग होती है जिसका दक्षता कर्व नहीं है; <strong>बिजली की कीमत</strong>, एक किलोवाट घंटे के लिए; <strong>कीमत पैटर्न</strong>, जो हर पैटर्न चरण पर कीमत को गुणा करता है; प्रति kW <strong>पीक माँग शुल्क</strong>; और <strong>मुद्रा</strong> टेक्स्ट, जो लागतों के बगल में छपता है और लागतों को परिवर्तित नहीं करता। पंप की <strong>गुण</strong> में अपनी कीमत, कीमत पैटर्न और दक्षता कर्व हो सकते हैं। कीमतें, पैटर्न, पीक माँग शुल्क, <strong>पंप दक्षता (प्रतिशत)</strong> और पंप के अपने मान <strong>ऊर्जा लागत</strong> श्रेणी में हैं, इसलिए परिदृश्य उन्हें अपना बना सकता है। जब कोई कीमत न बताई जाए, या कीमत शून्य हो, तो हर लागत शून्य होती है और रिपोर्ट यह कहती है। पृष्ठ कोई कीमत सुझाता नहीं।</p>';
$ec_lang['lpn_guide_en_example_def']='<p>Net1 उदाहरण खोलें, जिसका कुल चलने का समय 24:00 है, और गणना करें। <strong>जल</strong>, <strong>रिपोर्ट</strong>, <strong>पंप ऊर्जा</strong> चुनें। पंप L9 रन के 65.71% समय 75% की दक्षता पर चलता है, और औसतन 96.22 kW, पीक पर 96.71 kW, और 1518 kWh उपयोग करता है। कोई कीमत नहीं बताई गई, इसलिए लागत 0 है और रिपोर्ट यह कहती है। <strong>सेटिंग्स</strong>, <strong>ऊर्जा</strong> में <strong>बिजली की कीमत</strong> के लिए 0.12 दर्ज करें और फिर गणना करें: L9 की लागत 182 है, जो <strong>कुल लागत</strong> है।</p>';
// The Contour plot chapter (Task 785). Held by dev/lpn-spike/user-guide-contour-harness.js.
$ec_lang['lpn_guide_ct_what_term']='प्लॉट क्या है';
$ec_lang['lpn_guide_ct_what_def']='<p><strong>जल</strong>, <strong>ग्राफ</strong>, <strong>कंटूर</strong> चुनें। यह पंक्ति खुले परिदृश्य में <strong>प्लॉट दिखाएँ</strong> को टिक करती है और बॉक्स खोलती है; प्लॉट <strong>भराव</strong> और कंटूर रेखाओं के साथ बनता है जैसा बॉक्स में सेट है, जो नए प्रोजेक्ट के लिए लेबल वाली रेखाओं के साथ चिकना भराव है। प्लॉट नोड रंगों को पाइपों के साथ और उनके बगल में माध्य पाइप लंबाई के एक तय गुणज तक फैलाता है, बाहरी भाग में धुँधला होते हुए। इसका गुण वही है जो <strong>सेटिंग्स</strong>, <strong>विज़ुअलाइज़ेशन</strong>, <strong>नोड रंग</strong> में <strong>नोड्स को इसके अनुसार रंग दें</strong> के लिए चुना गया है; <strong>कोई रंग नहीं</strong> होने पर प्लॉट करने के लिए कुछ नहीं होता, और बॉक्स यह कहता है। यह पंप, वाल्व या बंद लिंकों के पार रंग नहीं भरता। रंग कुंजी के नीचे की पंक्ति बताती है कि प्लॉट कितने नोड और पाइप उपयोग करता है, पाइपों के बगल की पहुँच, और रेखाओं का अंतराल। बहुत कम नोड हों तो वह यह कहता है।</p>';
$ec_lang['lpn_guide_ct_box_term']='बॉक्स';
$ec_lang['lpn_guide_ct_box_def']='<p>बॉक्स की पहली पंक्ति बताती है कि यह प्रोजेक्ट की “<strong>नोड रंग</strong>” सेटिंग्स का उपयोग करता है, और <strong>नोड रंग</strong> एक लिंक है जो <strong>सेटिंग्स</strong> को <strong>विज़ुअलाइज़ेशन</strong>, <strong>नोड रंग</strong> पर खोलता है। प्लॉट वही नोड गुण फैलाता है जो <strong>नोड्स को इसके अनुसार रंग दें</strong> में चुना गया है, उसी <strong>रंग योजना</strong> में, दोनों वहीं हैं; बॉक्स का अपना कोई गुण या योजना नहीं है, और <strong>सेटिंग्स</strong> में किया गया बदलाव प्लॉट में तुरंत दिखता है। <strong>कोई रंग नहीं</strong> चुनने पर दूसरी पंक्ति बताती है कि प्लॉट करने के लिए कुछ नहीं है, कुछ नहीं बनता, और गुण फिर से चुनने पर प्लॉट लौट आता है। <strong>प्लॉट दिखाएँ</strong> प्लॉट को बनाता या छिपाता है और कुछ और नहीं बदलता: इसे साफ़ करने पर <strong>भराव</strong>, <strong>कंटूर रेखाएँ</strong>, <strong>लेबल</strong> और अन्य सेटिंग्स अपने मान रखती हैं और उनका कोई प्रभाव नहीं रहता, और इसे टिक करने पर वे जैसी सेट हैं वैसे काम करती हैं; दोनों स्थितियों में नोड रंग बने रहते हैं। बॉक्स में हैं <strong>भराव</strong> (<strong>कोई नहीं</strong>, <strong>चिकना</strong>, या <strong>पट्टियाँ</strong>, जो हर वर्ग को एक ठोस रंग में रंगती है), <strong>भराव की अपारदर्शिता</strong>, <strong>बफ़र (× माध्य पाइप लंबाई)</strong>, और <strong>कंटूर रेखाएँ</strong> अपने <strong>अंतराल</strong> और <strong>लेबल</strong> के साथ। पृथ्वी पर स्थित प्रोजेक्ट में, बॉक्स नोड्स के बीच की भूमि Mapbox DEM से भी ले सकता है, उसके बाद जब आगंतुक नेटवर्क के क्षेत्र की टाइल संख्याएँ भेजने के लिए सहमत हो। ये सेटिंग्स प्रोजेक्ट के साथ सहेजी जाती हैं और किसी परिदृश्य द्वारा बदली जा सकती हैं। प्लॉट केवल प्रदर्शन बदलता है, नेटवर्क नहीं।</p>';
$ec_lang['lpn_guide_ct_example_def']='<p>Net1 उदाहरण खोलें, <strong>सेटिंग्स</strong>, <strong>विज़ुअलाइज़ेशन</strong>, <strong>नोड रंग</strong> चुनें, और <strong>नोड्स को इसके अनुसार रंग दें</strong> के अंतर्गत <strong>दाब</strong> चुनें। फिर <strong>जल</strong>, <strong>ग्राफ</strong>, <strong>कंटूर</strong> चुनें। कंटूर प्लॉट दाब दिखाता है, और रंग कुंजी के नीचे की पंक्ति बताती है 9 नोड, 11 पाइप, उनके बगल में माध्य पाइप लंबाई का 2.5 गुना विस्तार, और हर 5 psi पर रेखाएँ। पंप, लिंक 9, उन 11 पाइपों में नहीं है। <strong>प्लॉट दिखाएँ</strong> साफ़ करने के बाद नोड्स अपने रंग रखते हैं, और <strong>भराव</strong> तथा कंटूर रेखाएँ अपनी सेटिंग्स उस समय के लिए रखती हैं जब इसे फिर से टिक किया जाए।</p>';
// The Run report, Status changes, and Full report chapters (Task 785). Held by dev/lpn-spike/user-guide-reports-harness.js.
$ec_lang['lpn_guide_rr_what_term']='रिपोर्ट में क्या है';
$ec_lang['lpn_guide_rr_what_def']='<p><strong>जल</strong>, <strong>रिपोर्ट</strong>, <strong>रन</strong> चुनें। <strong>रन रिपोर्ट</strong> वह टेक्स्ट है जो EPANET इंजन ने अंतिम विस्तारित अवधि सिमुलेशन के लिए लिखा, पृष्ठों में। यह बैनर और नेटवर्क के नाम से शुरू होती है, फिर जंक्शन, जलाशय, टैंक, पाइप, पंप और वाल्व गिनती है, फिर विश्लेषण विकल्प बताती है, और फिर रन की हाइड्रॉलिक स्थिति उसकी चेतावनियों के साथ सूचीबद्ध करती है। कॉपी करें बटन टेक्स्ट कॉपी करता है।</p>';
$ec_lang['lpn_guide_rr_example_def']='<p>Net1 उदाहरण खोलें, जिसकी गणना हो चुकी है, और <strong>जल</strong>, <strong>रिपोर्ट</strong>, <strong>रन</strong> चुनें। सारांश 9 जंक्शन, 1 जलाशय, 1 टैंक, 12 पाइप, 1 पंप और 0 वाल्व गिनता है। हेडलॉस सूत्र Hazen-Williams है, हाइड्रॉलिक टाइमस्टेप 1.00 hrs है, और कुल अवधि 24.00 hrs है।</p>';
$ec_lang['lpn_guide_st_what_term']='क्या सूचीबद्ध होता है';
$ec_lang['lpn_guide_st_what_def']='<p><strong>जल</strong>, <strong>रिपोर्ट</strong>, <strong>स्थिति परिवर्तन</strong> चुनें। हर पंक्ति परिवर्तन का समय और परिवर्तन बताती है: पंप, वाल्व या पाइप अब खुला या अब बंद, या टैंक अब भर रहा, खाली हो रहा, भरा, या खाली। जो समय चरण पूरी तरह अभिसरित नहीं हुआ वह भी सूचीबद्ध होता है। सूची समय के क्रम में है और केवल परिवर्तन रखती है, हर चरण नहीं। यह उसी विस्तारित अवधि रन से पढ़ी जाती है जिससे <strong>तालिकाएँ</strong> फलक और <strong>पूर्ण रिपोर्ट</strong>।</p>';
$ec_lang['lpn_guide_st_example_def']='<p>Net1 उदाहरण खोलें और <strong>जल</strong>, <strong>रिपोर्ट</strong>, <strong>स्थिति परिवर्तन</strong> चुनें। टैंक N2 अब 1:00 पर भर रहा है, 11:00 पर खाली हो रहा है, 16:00 पर भर रहा है, और 22:00 पर खाली हो रहा है। पंप L9 अब 10:00 पर बंद है, 15:00 पर खुला है, और 21:00 पर बंद है।</p>';
$ec_lang['lpn_guide_fr_what_def']='<p><strong>जल</strong>, <strong>रिपोर्ट</strong>, <strong>पूर्ण</strong> चुनें। तालिका में हर रिपोर्टिंग समय चरण पर हर नोड और लिंक के लिए एक पंक्ति है, <strong>तालिकाएँ</strong> फलक की इकाइयों में। इसके स्तंभ हैं <strong>प्रकार</strong>, <strong>ID</strong>, <strong>माँग</strong>, <strong>हेड</strong>, <strong>दाब</strong>, <strong>क्लोरीन सांद्रता</strong>, <strong>प्रवाह</strong>, <strong>वेग</strong>, <strong>हेड हानि</strong>, <strong>पंप हेड</strong> और <strong>स्थिति</strong>, और जिस तत्व में ऐसी राशि नहीं है वहाँ सेल खाली रहता है। <strong>समय-चरण</strong> सूची दिखाया जाने वाला चरण चुनती है, और <strong>CSV डाउनलोड करें</strong>, <strong>HTML कॉपी करें</strong> और <strong>रिपोर्ट प्रिंट करें</strong> हर चरण शामिल करते हैं। विस्तारित अवधि सिमुलेशन के बिना, तालिका एक क्षण का वर्तमान हल दिखाती है।</p>';
$ec_lang['lpn_guide_fr_example_def']='<p>Net1 उदाहरण खोलें और <strong>जल</strong>, <strong>रिपोर्ट</strong>, <strong>पूर्ण</strong> चुनें। 24 तत्व 25 रिपोर्टिंग चरणों पर सूचीबद्ध हैं, 0:00 से 24:00, जो 600 पंक्तियाँ हैं। 0:00 पर, जंक्शन 11 की माँग 150 gpm, हेड 985.23 ft H2O, और दाब 119.26 psi है।</p>';
// The Calibration chapter (Task 785). Held by dev/lpn-spike/user-guide-calibration-harness.js.
$ec_lang['lpn_guide_cal_what_term']='रिपोर्ट क्या तुलना करती है';
$ec_lang['lpn_guide_cal_what_def']='<p><strong>जल</strong>, <strong>रिपोर्ट</strong>, <strong>कैलिब्रेशन</strong> चुनें। <strong>प्राचल</strong> सूची चुनती है कि फ़ाइल क्या मापती है: <strong>माँग</strong>, <strong>हेड</strong>, <strong>दाब</strong>, <strong>क्लोरीन सांद्रता</strong>, <strong>प्रवाह</strong>, या <strong>वेग</strong>। हर प्राचल के लिए एक फ़ाइल रखी जाती है, और <strong>कैलिब्रेशन फ़ाइल लोड करें…</strong> बटन फ़ाइल चुनने वाला खोलता है। रिपोर्ट के तीन पृष्ठ हैं। <strong>सांख्यिकी</strong> हर स्थान के लिए प्रेक्षणों की संख्या, प्रेक्षित माध्य, परिकलित माध्य, माध्य त्रुटि और <strong>RMS त्रुटि</strong> देती है, फिर सभी स्थानों के लिए एक साथ <strong>नेटवर्क</strong> पंक्ति और माध्यों के बीच सहसंबंध। <strong>सहसंबंध प्लॉट</strong> हर माप को उसके प्रेक्षित मान पर आड़े और परिकलित मान पर ऊपर रखता है, एक विकर्ण रेखा के साथ जहाँ दोनों मेल खाते हैं। <strong>माध्य की तुलनाएँ</strong> प्रेक्षित और परिकलित माध्यों को हर स्थान के लिए स्तंभों की जोड़ी के रूप में खींचती है।</p><p>परिकलित मान विस्तारित अवधि रन से पढ़ा जाता है, और दो रिपोर्टिंग चरणों के बीच के माप की तुलना उनके बीच प्रक्षेपित मान से होती है। रन ने जिन समयों की रिपोर्ट की उनसे बाहर का माप छोड़ दिया जाता है और गिना जाता है। एक क्षण के हल के साथ, हर माप की तुलना उसी एक परिणाम से होती है, फ़ाइल जो भी समय दे। नेटवर्क की गणना के बाद रिपोर्ट भरती है।</p>';
$ec_lang['lpn_guide_cal_file_term']='कैलिब्रेशन फ़ाइल';
$ec_lang['lpn_guide_cal_file_def']='<p>टेक्स्ट फ़ाइल जिसकी हर पंक्ति में एक स्थान ID, एक समय और एक मापा मान होता है। समय सिमुलेशन की शुरुआत से मापा जाता है, दशमलव घंटों या घंटे:मिनट में। अर्धविराम टिप्पणी शुरू करता है। जिस पंक्ति में केवल समय और मान हैं वह ऊपर वाले स्थान की है। मान प्रोजेक्ट की इकाइयों में पढ़े जाते हैं, और रिपोर्ट बताती है कि कौन-सी इकाई। जो स्थान नेटवर्क में नहीं है वह सूचीबद्ध होता है और उसके माप छोड़े गए गिने जाते हैं, जो पंक्ति पढ़ी नहीं जा सकती वह पंक्ति संख्या से सूचीबद्ध होती है, और फ़ाइल का बाकी हिस्सा उपयोग होता है। फ़ाइल खुले प्रोजेक्ट के लिए और केवल इस पृष्ठ लोड के लिए मेमोरी में रखी जाती है। वह प्रोजेक्ट के साथ या इस डिवाइस पर सहेजी नहीं जाती। जब <strong>समय शृंखला</strong> चार्ट वही राशि दिखाता है, तो मापे गए मान उस पर वलय के रूप में खींचे जाते हैं।</p>';
$ec_lang['lpn_guide_cal_example_def']='<p>Net1 उदाहरण खोलें, उसकी गणना करें, और <strong>जल</strong>, <strong>रिपोर्ट</strong>, <strong>कैलिब्रेशन</strong> चुनें। <strong>दाब</strong> चुने होने पर, ऐसी फ़ाइल लोड करें जो जंक्शन 11 को 0:00 पर 118.5 psi और 12:00 पर 121.0 psi, जंक्शन 31 को 6:00 पर 110.2 psi और 18:00 पर 108.7 psi, और जंक्शन 99 को 0:00 पर 50 psi देती है, उसके बाद एक पंक्ति जो डेटा नहीं है। रिपोर्ट कहती है कि फ़ाइल में 3 स्थानों पर 5 माप हैं, जंक्शन 99 को नेटवर्क में न होने वाला बताती है जिसका 1 माप छोड़ा गया, और न पढ़ी जा सकने वाली पंक्ति सूचीबद्ध करती है। <strong>सांख्यिकी</strong> जंक्शन 11 को 2 प्रेक्षणों, प्रेक्षित माध्य 119.75 psi, परिकलित माध्य 116.53 psi, माध्य त्रुटि 3.98 और <strong>RMS त्रुटि</strong> 5.12 के साथ दिखाती है। जंक्शन 31 में 109.45, 118.71, 9.26 और 9.79 हैं। <strong>नेटवर्क</strong> पंक्ति में 4 प्रेक्षण, माध्य त्रुटि 6.62 और <strong>RMS त्रुटि</strong> 7.81 है।</p>';
// Where the Guide lists its own keys, so that a search for one finds it.
$ec_lang['lpn_guide_using_heading']='मार्गदर्शिका का उपयोग';
$ec_lang['lpn_guide_keys_term']='मार्गदर्शिका के कीबोर्ड शॉर्टकट';
$ec_lang['lpn_guide_keys_def']='<table class="lpn-notes-table"><tbody><tr><td>?</td><td>पॉइंटर के नीचे या फ़ोकस वाले टूलबार बटन या मेनू पंक्ति पर मार्गदर्शिका खोलें। अन्यत्र, उसे खोज फ़ील्ड चुनी हुई स्थिति में खोलें। फ़ील्ड में टाइप करते समय या कोई प्रश्न खुला होने पर कुंजी उसे नहीं खोलती।</td></tr><tr><td>F1</td><td>जिस बॉक्स पर फ़ोकस है उसकी प्रविष्टि पर मार्गदर्शिका खोलें।</td></tr><tr><td>Ctrl+K</td><td>मार्गदर्शिका को खोज फ़ील्ड चुनी हुई स्थिति में, और उसमें चयनित टेक्स्ट (80 अक्षरों तक) के साथ खोलें। यह ब्राउज़र के अपने Ctrl+K की जगह लेती है, सिवाय तब जब कोई प्रश्न खुला हो, जब मार्गदर्शिका नहीं खुलती।</td></tr><tr><td>/</td><td>मार्गदर्शिका पर फ़ोकस होने पर खोज फ़ील्ड चुनें।</td></tr><tr><td>Esc</td><td>मार्गदर्शिका पर फ़ोकस होने पर उसे बंद करें और फ़ोकस को वहीं लौटाएँ जहाँ वह था।</td></tr></tbody></table>';
$ec_lang['lpn_guide_use_term']='खोज, लिंक, और क्या याद रखा जाता है';
$ec_lang['lpn_guide_use_def']='<p>खोज बड़े अक्षरों और उच्चारण चिह्नों को अनदेखा करती है और उन पंक्तियों और प्रविष्टियों को सूचीबद्ध करती है जिनमें टाइप किया गया टेक्स्ट है। किसी पंक्ति को चुनने से दिखता है कि वह नियंत्रण कहाँ है। यह नियंत्रण को कभी चलाता नहीं। फ़ोन पर, जहाँ टूलबार तह कर दिया गया है, टूलबार की पंक्ति वही काम करने वाली मेनू पंक्ति खोल देती है।</p><p>पृष्ठ का पता पढ़ी जा रही प्रविष्टि के साथ बदलता है, जैसे <code>Looped-Network.php#guide</code>, ताकि उसे उस प्रविष्टि के लिंक के रूप में कॉपी किया जा सके। मार्गदर्शिका बंद करने पर वह साफ़ हो जाता है। मार्गदर्शिका इस ब्राउज़र में याद रखती है कि वह खुली थी या नहीं, उसकी स्थिति और आकार, और उसकी विषय-सूची छिपी है या नहीं। फ़ोन पर विषय-सूची छिपी शुरू होती है।</p>';
// Under a toolbar button in the User guide, naming the menu row that does the same thing.
// {menu} becomes a path such as "Edit > Delete", drawn with chevrons; keep {menu} as it is.
$ec_lang['lpn_guide_also']='{menu} में यह भी';
$ec_lang['lpn_guide_how_popup']='किसी तत्व या टेक्स्ट मद को चुनने पर गुण खुलता है।';
$ec_lang['lpn_guide_not_shown']='यह नियंत्रण अभी स्क्रीन पर नहीं है।';
// The box's two context headings. "Tables" holds the two table-help entries that used to sit only
// in the Notes list (lpn_notes_6/7, moved rather than duplicated); "Map" is new -- the digit tool
// keys, Undo and the zoom keys had never been gathered anywhere before.
$ec_lang['lpn_hotkeys_tables_heading']='तालिकाएँ';
$ec_lang['lpn_hotkeys_map_heading']='मानचित्र';
$ec_lang['lpn_hotkeys_map_term']='मानचित्र कीबोर्ड शॉर्टकट';
// Same shape as lpn_notes_7_def: one table, one row per key. The ten digits are LPN_TOOL_KEYS in
// js/looped-network.js; Select also answers to Esc and Delete to the Delete key
// (LPN_TOOL_ALT_KEYS); Ctrl+Z is undo(); +/- and = are keyZoom() (ROADMAP Task 682).
$ec_lang['lpn_hotkeys_map_def']='<table class="lpn-notes-table"><tbody><tr><td>0 या Esc</td><td>चुनें।</td></tr><tr><td>2</td><td>जंक्शन जोड़ें।</td></tr><tr><td>3</td><td>जलाशय जोड़ें।</td></tr><tr><td>4</td><td>टैंक जोड़ें।</td></tr><tr><td>5</td><td>पाइप जोड़ें।</td></tr><tr><td>6</td><td>पंप जोड़ें।</td></tr><tr><td>7</td><td>वाल्व जोड़ें।</td></tr><tr><td>8</td><td>ग्राहक जोड़ें।</td></tr><tr><td>9</td><td>टेक्स्ट जोड़ें।</td></tr><tr><td>Delete</td><td>चयन हटाएँ।</td></tr><tr><td>Ctrl+Z</td><td>पिछला बदलाव पूर्ववत करें।</td></tr><tr><td>+ या =</td><td>ज़ूम इन।</td></tr><tr><td>-</td><td>ज़ूम आउट।</td></tr></tbody></table>';
// The W row of the Map table. Its own key, spliced into the table by Looped-Network.php, because a new row in
// lpn_hotkeys_map_def is new markup that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_zoomwin_def']='<strong>ज़ूम विंडो</strong>: उस क्षेत्र पर ज़ूम करने के लिए मानचित्र पर आयत खींचें।';
// The menu chords (Task 748): Alt+Shift+letter on Windows and Linux, Ctrl+Option on a Mac, and F10.
// Exactly two rows (Tom, 2026-10-03: "show only the Alt+Shift and the F10"); the letters themselves
// are assigned per language by menuMnemonics() and shown on the menus, never listed here.
// A separate block rather than rows in lpn_hotkeys_map_def, because a new row there is new markup
// that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_menu_heading']='मेनू';
$ec_lang['lpn_hotkeys_menu_term']='मेनू कीबोर्ड शॉर्टकट';
$ec_lang['lpn_hotkeys_menu_def']='<table class="lpn-notes-table"><tbody><tr><td>Alt+Shift+अक्षर</td><td>उस अक्षर वाला मेनू खोलें, फिर किसी पंक्ति का अक्षर दबाकर उसे चुनें। कीबोर्ड उपयोग करते समय अक्षर दिखाई देते हैं। Mac पर Ctrl+Option उपयोग करें।</td></tr><tr><td>F10</td><td>मेनू बार पर जाएँ।</td></tr></tbody></table>';
// The Screenshot keys. A separate block, for the reason given above the menu block.
$ec_lang['lpn_hotkeys_snip_heading']='स्क्रीनशॉट';
$ec_lang['lpn_hotkeys_snip_term']='स्क्रीनशॉट कीबोर्ड शॉर्टकट';
$ec_lang['lpn_hotkeys_snip_def']='<table class="lpn-notes-table"><tbody><tr><td>S</td><td>स्निप, जब <strong>स्क्रीनशॉट</strong> खुला हो।</td></tr><tr><td>E</td><td>इरेज़र, मार्कअप व्यू में।</td></tr><tr><td>Ctrl+Z, Ctrl+Y</td><td><strong>पूर्ववत करें</strong> और फिर से करें, मार्कअप व्यू में।</td></tr><tr><td>Esc</td><td>स्निप <strong>रद्द करें</strong>, या इरेज़र से बाहर निकलें। मार्कअप व्यू में, कुछ न बना हो तो उसे बंद करें।</td></tr></tbody></table>';
// ---- "Something wrong here?" (ROADMAP Tasks 207 and 768) ----
// Two sites, one behaviour -- a standing cell in the map's bottom strip, and the same control inside
// the solver's diagnostic box when one is on screen. The first click opens a box; Send is the second.
// The thank-you must never imply an answer: a reply comes only to somebody who left an address.
$ec_lang['lpn_wrong_btn']='यहाँ कुछ गड़बड़ है?';
// The standing message's own Hide control. A hidden message leaves the map and waits as the top row of the
// message history (the down-arrow glyph), marked by lpn_msglog_hidden, with lpn_msglog_unhide to bring it back.
$ec_lang['lpn_msglog_hidden']='छिपा हुआ';
$ec_lang['lpn_msglog_unhide']='दिखाएँ';
$ec_lang['lpn_status_hidden_tip']='छिपे हुए संदेश को मानचित्र पर फिर से दिखाएँ।';
// Rewritten for the two-click box (Task 768); TGH's 2026-09-07 wording described one press.
$ec_lang['lpn_wrong_tip']='इस पेज पर त्रुटि की रिपोर्ट करें। इससे एक बॉक्स खुलता है जिसमें समस्या चुनें, टिप्पणी जोड़ें, और उत्तर चाहिए तो ईमेल पता दर्ज करें। सभी फ़ील्ड वैकल्पिक हैं, और जब तक आप भेजें नहीं दबाते कुछ नहीं भेजा जाता।';
$ec_lang['lpn_wrong_thanks']='धन्यवाद। आपकी रिपोर्ट प्राप्त हो गई।';
// The box "Something wrong here?" opens (ROADMAP Task 768). Every field is optional; Send with
// nothing in it posts only the anonymous tally the button always posted. The four picks are canned
// phrases a visitor may toggle in any combination. lpn_fb_sends must stay true to send-feedback.php
// and to the "Messages you send us" row of privacy.php.
$ec_lang['lpn_fb_intro']='तैयार संदेश (वैकल्पिक)। जब तक आप भेजें नहीं दबाते, कुछ नहीं भेजा जाता।';
$ec_lang['lpn_fb_pick_numbers']='संख्याएँ गलत लगती हैं';
$ec_lang['lpn_fb_pick_broken']='कुछ काम नहीं किया';
$ec_lang['lpn_fb_pick_wording']='शब्दावली या अनुवाद गलत है';
$ec_lang['lpn_fb_pick_confusing']='यह भ्रमित करने वाला है';
$ec_lang['lpn_fb_comment']='टिप्पणियाँ (वैकल्पिक)';
$ec_lang['lpn_fb_email']='ईमेल (वैकल्पिक, केवल उत्तर चाहिए तो)';
$ec_lang['lpn_fb_sends']='यह क्या भेजता है: इस पेज का नाम, आपकी भाषा, साइट का संस्करण, मानचित्र पर संदेश का कोड (यदि कोई है), और आपका चुना या टाइप किया हुआ। आपकी ड्रॉइंग या आपका नेटवर्क कभी नहीं। आपका ईमेल पता केवल आपको उत्तर देने के लिए उपयोग होता है।';
$ec_lang['lpn_fb_send']='भेजें';
$ec_lang['lpn_fb_sending']='भेजा जा रहा है…';
$ec_lang['lpn_fb_failed']='यह हम तक नहीं पहुँचा। आपका लिखा हुआ यहीं मौजूद है, इसलिए आप फिर कोशिश कर सकते हैं।';
$ec_lang['lpn_fb_bad_email']='यह ईमेल पता सही नहीं लगता। इसे सुधारें, या खाली छोड़ दें।';
$ec_lang['lpn_fb_busy']='पिछले कुछ मिनटों में बहुत अधिक संदेश आए हैं। आपका लिखा हुआ यहीं मौजूद है, इसलिए आप बाद में फिर कोशिश कर सकते हैं।';
$ec_lang['lpn_status_example_opened']='{name} को प्रति के रूप में खोला गया। इसे फ़ाइल, इस रूप में सहेजें से सहेजें।';
// Stands while the fault stands, rather than expiring like every other notice on the map: it
// reports a page that cannot lay itself out, which is true until a measurement recovers.
$ec_lang['lpn_map_unmeasurable']='यह पृष्ठ ड्रॉइंग क्षेत्र का आकार नहीं जान सका, इसलिए मानचित्र वह अंतिम दृश्य दिखा रहा है जो वह परिकलित कर सका। विंडो का आकार बदलने पर यह फिर से प्रयास करता है। यदि यह बार-बार होता रहे, तो आमतौर पर इसका कारण कोई ब्राउज़र एक्सटेंशन होता है जो पृष्ठ के मापन को रोकता है।';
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
$ec_lang['lpn_ex_net1_title']='EPANET Net1, परिदृश्य और नियंत्रण, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net1_desc']='आधार के अंतर्गत चार परिदृश्य, औसत दिन: Max day (माँग गुणक 1.5) और Peak hour (2.25), हर एक का एक मुख्य लाइन टूटने वाला चाइल्ड। क्लोरीन, 1 जलाशय, 1 टैंक, 1 पंप और दो नियम-आधारित नियंत्रणों वाला एक काल्पनिक EPANET उदाहरण। गैलन प्रति मिनट, फ़ुट और इंच के साथ।';
$ec_lang['lpn_ex_net1_si_title']='EPANET Net1, परिदृश्य और नियंत्रण, L/s (SI)';
$ec_lang['lpn_ex_net1_si_desc']='आधार के अंतर्गत चार परिदृश्य, औसत दिन: Max day (माँग गुणक 1.5) और Peak hour (2.25), हर एक का एक मुख्य लाइन टूटने वाला चाइल्ड। क्लोरीन, 1 जलाशय, 1 टैंक, 1 पंप और दो नियम-आधारित नियंत्रणों वाला एक काल्पनिक EPANET उदाहरण। लीटर प्रति सेकंड, मीटर और मिलीमीटर के साथ।';
$ec_lang['lpn_ex_net2_si_title']='EPANET Net2, ली/से (SI)';
$ec_lang['lpn_ex_net2_si_desc']='ब्रैनफ़ोर्ड, कनेक्टिकट का एक EPANET उदाहरण, गैलन प्रति मिनट, फ़ुट और इंच से परिवर्तित: 35 जंक्शन और 1 टैंक, कोई जलाशय, पंप या वाल्व नहीं, लगभग 2 km × 4 km। फ़्लोराइड, एक अप्रतिक्रियाशील पदार्थ, एक स्रोत पर प्रवेश करता है। लीटर प्रति सेकंड, मीटर और मिलीमीटर के साथ।';
$ec_lang['lpn_ex_net2_title']='EPANET Net2, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net2_desc']='ब्रैनफ़ोर्ड, कनेक्टिकट का एक EPANET उदाहरण: 35 जंक्शन और 1 टैंक, कोई जलाशय, पंप या वाल्व नहीं, लगभग 1 मील × 2 मील। फ़्लोराइड, एक अप्रतिक्रियाशील पदार्थ, एक स्रोत पर प्रवेश करता है। गैलन प्रति मिनट, फ़ुट और इंच के साथ।';
$ec_lang['lpn_ex_net3_si_title']='EPANET Net3, ली/से (SI)';
$ec_lang['lpn_ex_net3_si_desc']='नोवाटो, कैलिफ़ोर्निया का एक EPANET उदाहरण, गैलन प्रति मिनट, फ़ुट और इंच से परिवर्तित, उसके पीछे विश्व मानचित्र के साथ: 92 जंक्शन, 3 टैंक और 2 जलाशय, कोई वाल्व नहीं, लगभग 8 km वर्ग। झील से स्रोत अनुरेखण के साथ 24 घंटे का विस्तारित अवधि सिमुलेशन। लीटर प्रति सेकंड, मीटर और मिलीमीटर के साथ।';
$ec_lang['lpn_ex_net3_title']='EPANET Net3, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net3_desc']='नोवाटो, कैलिफ़ोर्निया का एक EPANET उदाहरण, उसके पीछे विश्व मानचित्र के साथ: 92 जंक्शन, 3 टैंक और 2 जलाशय, कोई वाल्व नहीं, लगभग 5 मील वर्ग। झील से स्रोत अनुरेखण के साथ 24 घंटे का विस्तारित अवधि सिमुलेशन। गैलन प्रति मिनट, फ़ुट और इंच के साथ।';
$ec_lang['lpn_ex_elm_street_title']='Elm Street Center, gpm (US)';
$ec_lang['lpn_ex_elm_street_desc']='पृष्ठभूमि चित्र, भू-संदर्भित नहीं। 17 जंक्शन, 1 जलाशय और 1 पंप। अधिकतम दिन की माँग के अलावा फायर फ्लो के लिए हल की गई एक व्यावसायिक साइट, एक क्षण पर, साइट योजना पर बनाई गई। गैलन प्रति मिनट, फ़ुट और इंच के साथ।';
$ec_lang['lpn_tool_undo']='पूर्ववत करें';
$ec_lang['lpn_confirm_example']='यह उदाहरण आपके मौजूदा नेटवर्क में जोड़ देगा। जारी रखें?';
$ec_lang['lpn_field_diameter']='व्यास';
$ec_lang['lpn_demand_tip']='इस नोड पर नेटवर्क से निकाला गया प्रवाह। नेटवर्क में यहाँ प्रवाह डालने के लिए ऋणात्मक संख्या दर्ज करें।';
// **THE UNITS STRIP IS TWO GROUPS** (Task 422). The first decides what the numbers in the document
// MEAN, so changing one is a model change and the page asks first; the second is how results are
// read, and changes with no fanfare. Three quantities appear in both because they serve both sides.
// {n} is a whole number.
$ec_lang['lpn_status_reinterpreted']='मान ({n}) का अर्थ अब {unit} है। कुछ भी फिर से नहीं लिखा गया।';
$ec_lang['lpn_status_converted']='मान ({n}) {unit} में फिर से लिखे गए।';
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
$ec_lang['lpn_units_length']='लंबाई';
// The derived line: degrees for lat/lon, the coordinate system's own unit for an EPSG plane, and
// the length unit for a local grid. A display of what the coordinate system says, never an input.
$ec_lang['lpn_units_mapcoords']='मानचित्र निर्देशांक';
$ec_lang['lpn_units_mapcoords_deg']='डिग्री';
$ec_lang['lpn_units_usft']='US सर्वेक्षण फ़ुट';
$ec_lang['lpn_units_elevhead']='स्तर और हेड';
// Head loss GRADIENT (headloss/length, dimensionless -- grade or gradePercent, same options as
// mpf_/mphl_'s 'slope' family but lpn_'s own 'gradient' family so it can default to gradePercent)
// alongside the existing total head loss (ROADMAP Task 177, Tom agreed 2026-07-30) -- matches
// mpf_/mphl_'s own friction-slope convention rather than inventing a per-1000-length form.
$ec_lang['lpn_result_gradient']='हेड हानि प्रवणता';
$ec_lang['lpn_result_gradient_tip']='पाइप की लंबाई से विभाजित हेड हानि। इसका उपयोग विभिन्न लंबाइयों के पाइपों की तुलना एक डिज़ाइन सीमा से करने के लिए करें।';
$ec_lang['lpn_result_water_age']='जल आयु';
$ec_lang['lpn_result_water_age_tip']='इस बिंदु तक पहुँचने वाले पानी ने प्रणाली में जितना समय बिताया है। जहाँ प्रवाह मिलते हैं, वहाँ संख्या आने वाली आयु का औसत है, प्रवाह द्वारा भारित। टैंक में यह रखे गए पानी की औसत आयु है, इसलिए धीरे-धीरे बदलने वाले टैंक में सामान्यतः नेटवर्क का सबसे पुराना पानी होता है। तुलना के लिए कोई नियामक सीमा नहीं है, इसलिए इसका मूल्यांकन जिस प्रणाली का मॉडल बनाया जा रहा है उसकी स्थितियों के विरुद्ध करें।';
$ec_lang['lpn_result_source_share']='स्रोत हिस्सा';
$ec_lang['lpn_result_source_share_tip']='इस बिंदु तक पहुँचने वाले पानी का वह हिस्सा जो अनुरेखण नोड से आया। स्रोत अनुरेखण विश्लेषण यही रिपोर्ट करता है।';
// **THE LINK HALF OF THE THREE QUALITY ANSWERS** (ROADMAP Task 638). EPANET reports a node's own
// value and a LINK's AVERAGE over the water standing in it, so the two are different quantities and
// take different words. Three whole names rather than one name built from a word and a heading: a
// label composed at render time breaks in a gendered, a word-order and a right-to-left language,
// which is the rule in CLAUDE.md under Concept-level label reuse.
$ec_lang['lpn_result_avg_water_age']='औसत जल आयु';
$ec_lang['lpn_result_avg_source_share']='औसत स्रोत हिस्सा';
$ec_lang['lpn_result_avg_concentration']='औसत सांद्रता';
// EPANET's own two link report columns, in EPANET's own words. A friction factor is the
// dimensionless Darcy-Weisbach f the head loss along this link works out to, whichever friction
// method produced the loss, so it has no unit and never crosses one.
$ec_lang['lpn_result_friction_factor']='घर्षण कारक';
// **EPANET'S OWN COLUMN NAME, AND THE FIFTH OF ITS LINK REPORT COLUMNS** (ROADMAP Task 652). Not a
// plainer synonym: reaction rate is the term of art an engineer reads on a report, and the number
// shown IS EPANET's own, read off the binary output file it prints that report from. One key and
// no tip beside it, because a link result has no popup row to hang one on -- the two facts a
// reader needs (that it is a MAGNITUDE, and that its unit is the stated concentration per day) are
// carried by the unit mark the legend prints and by dev/water-quality.md until there is a row.
$ec_lang['lpn_result_reaction_rate']='प्रतिक्रिया दर';
$ec_lang['lpn_result_status']='स्थिति';
$ec_lang['lpn_result_status_open']='खुला';
$ec_lang['lpn_result_status_closed']='बंद';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_head_tip']='इस नोड पर जल की ऊर्जा, जल-स्तंभ की ऊँचाई के रूप में लिखी गई। यह एक निरपेक्ष ऊँचाई है, जबकि दाब एक गेज माप है।';
// A tank's depth and usable volume (Task 783). Depth is head minus the tank bottom, which is our
// Elevation. Volume is zero at the Lowest water depth, so it is NOT EPANET's tank volume, which also
// counts the water below the lowest water depth (that water is in the mixing volume, it just cannot be drawn down).
$ec_lang['lpn_result_depth']='गहराई';
$ec_lang['lpn_result_depth_tip']='दर्शाए गए समय पर टैंक में जल की गहराई, टैंक के तल से ऊपर की ओर मापी गई: हेड घटाव टैंक का स्तर।';
$ec_lang['lpn_result_tank_volume']='उपलब्ध आयतन';
$ec_lang['lpn_result_tank_volume_tip']='न्यूनतम जल गहराई से ऊपर के जल का आयतन, इसलिए उस गहराई पर यह शून्य होता है। EPANET टैंक आयतन में न्यूनतम जल गहराई से नीचे का जल भी शामिल होता है, जो मिश्रण और जल आयु में फिर भी गिना जाता है, इसलिए टैंक का स्तर टैंक के तल पर ही रहता है।';
$ec_lang['lpn_result_pressure']='दाब';
$ec_lang['lpn_result_flow']='प्रवाह';
$ec_lang['lpn_result_velocity']='वेग';
$ec_lang['lpn_result_headloss']='हेड हानि';
// The three reset controls -- Clear project (toolbar), Restore all settings and Delete all projects
// (Settings panel) -- get THREE tips, not one shared one. The shared version claimed they had to be
// "used together" to reach a first-time-visitor state; that is false (Tom caught it 2026-07-31).
// Settings live INSIDE each project document, so deleting every project deletes every setting too:
// Delete all projects alone is the full reset, exactly as init()'s own comment says. Each tip now
// states only its own scope, so none of them can be wrong about the others -- and no tip quotes
// another button's label, which is the cross-key dependency lpn_empty_hint was fixed for.
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_restore_tip']='केवल इस प्रोजेक्ट की सेटिंग्स रीसेट करें। ड्राइंग और अन्य प्रोजेक्ट नहीं बदलते। सेटिंग्स के एक सेट का पुनः उपयोग करने के लिए, केवल सेटिंग्स वाली प्रोजेक्ट फ़ाइल सहेजें।';
$ec_lang['lpn_reset_all_tip']='हर प्रोजेक्ट, हर पृष्ठभूमि छवि, हर सेटिंग और आपकी इकाई पसंद मिटाएँ, फिर पेज को ठीक वैसे ही फिर से लोड करें जैसे पहली बार आने वाला आगंतुक उसे देखता है। यही एकमात्र रीसेट है जो सब कुछ साफ़ करता है।';
// `lpn_tool_clear`, `lpn_tool_clear_tip` and `lpn_confirm_clear` were REMOVED by Task 211 with the
// "Clear project" command itself -- see lpn_edit_delete_network for what replaced it and why.
// Task 263's one-time migration offer. Shown ONCE, on opening a project saved before inputs
// stopped being converted, and never again whatever the answer. Plain text only -- it is built with
// textContent into the dialog body.
$ec_lang['lpn_v2_restore_confirm']='यह कैलकुलेटर प्रोजेक्ट की इकाइयों और इनपुट को वैसे ही संग्रहीत करता है जैसे दर्ज किए गए थे, लेकिन पहले यह संख्याओं को संग्रहण के लिए SI में बदल देता था। यह प्रोजेक्ट उस बदलाव से पहले सहेजा गया था, इसलिए इसकी संख्याएँ SI में संग्रहीत थीं। क्या उन्हें अंतिम बार वर्तमान इकाइयों में बदल दिया जाए? आपके निर्णय के लिए, यहाँ कुछ व्यास दिए गए हैं जो बदले जाएँगे, बदलाव से पहले और बाद के मानों सहित:';
$ec_lang['lpn_v2_restore_yes']='बदलें';
$ec_lang['lpn_v2_restore_never']='नहीं। फिर कभी न पूछें।';
$ec_lang['lpn_v2_restore_no']='बंद करें ताकि मैं पहले वर्तमान इकाइयाँ जाँच सकूँ';
$ec_lang['lpn_storage_too_new']='यह प्रोजेक्ट पृष्ठ के किसी नए संस्करण द्वारा सहेजा गया था, इसलिए इसे यहाँ नहीं खोला जा सकता।';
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
$ec_lang['lpn_tool_file']='फ़ाइल';
$ec_lang['lpn_menu_edit']='संपादन';
$ec_lang['lpn_menu_insert']='सम्मिलित करें';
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
$ec_lang['lpn_menu_map']='मानचित्र';
// The street map behind a geographic project (ROADMAP Task 145). "Street map" rather than
// "basemap": a person who has never used GIS knows what a street map is.
//
// **THE MENU'S OWN HIDE/SHOW ROWS RETIRED 2026-09-22** (Tom: "I think we can retire the Hide/Show
// street map and satellite images rows. Detach and attach provide the same functionality."). Map,
// World map, Attach/Detach is now the on/off switch for every project kind. These two SHOW keys
// stay because the corner teaser (refreshBasemapTeaser()) still uses them for its street/satellite
// swap; lpn_basemap_hide, lpn_basemap_satellite_hide, lpn_basemap_tip and lpn_basemap_satellite_tip
// were deleted with the rows -- nothing else read them.
$ec_lang['lpn_basemap_show']='सड़क मानचित्र दिखाएँ';
$ec_lang['lpn_basemap_satellite_show']='सैटेलाइट छवियाँ दिखाएँ';
$ec_lang['lpn_basemap_topo_show']='टोपो मानचित्र दिखाएँ';
// **THE PAIR OF NOUNS IS 'local' and 'georeferenced', LOWER CASE** (Tom's own edit of this block,
// 2026-09-16, dev/tom-coordinate-vocabulary-2026-09-16.md: *"The terms we need to use are
// 'Georeferenced' vs. 'Local or Arbitrary'"*). They replaced 'lat/lon' and 'xy'. Nothing renders
// these two: they are the ONE rendering of each project kind that every other string naming it must
// agree with, inside each language, and dev/scripts/mode_name_check.php reads them for exactly that.
$ec_lang['lpn_geomap']='भू-संदर्भित';
$ec_lang['lpn_xymap']='स्थानीय';
// **ONE ROW FOR UNITS AND COORDINATES** (Task 696, Tom 2026-09-23: *"Combine: 693 and 688 with 696
// as a single wizard"*). The placement steps follow only when the coordinate system changes.
$ec_lang['lpn_file_convert_as']='इस रूप में बदलें…';
// **HIS OWN NAME FOR THE COPY** (Tom, 2026-09-18): the command belongs to the Save as family,
// so its result is a second version of this project and is named the way a second version is.
$ec_lang['lpn_copy_of']='{name} की प्रति';
// ---- THE CONVERT AS BOX (Task 696) ------------------------------------------------------------
// The three coordinate cases are Tom's own (R-155, 2026-09-22): "EPSG, unnamed (local) georeference,
// and not georeferenced". lat/lon is one EPSG system (EPSG:4326), not a fourth case; EPSG:3857 is a
// projected system in meters since Task 775.
$ec_lang['lpn_convas_title']='इस रूप में बदलें';
$ec_lang['lpn_convas_coordsys_tip']='वह निर्देशांक प्रणाली जिसमें प्रति बदली जाती है। जब यह इस प्रोजेक्ट की प्रणाली से भिन्न होती है, तो दो स्थिति-निर्धारण चरण आते हैं। जो प्रोजेक्ट पहले से जानता है कि वह कहाँ है, वह दोनों चरणों को पहले से उत्तरित खोलता है, ताकि आप उन्हें वैसे ही स्वीकार करें या बदलाव करें।';
// {crs} is the name the map status strip shows for this project's coordinate system.
$ec_lang['lpn_convas_from']='वर्तमान: {crs}';
$ec_lang['lpn_convas_epsg']='EPSG निर्देशांक प्रणाली';
$ec_lang['lpn_convas_epsg_tip']='EPSG रजिस्टर से एक निर्देशांक प्रणाली चुनें। WGS 84 (EPSG:4326), अक्षांश और देशांतर, सुझाया गया विकल्प है। WGS 84 / Pseudo-Mercator (EPSG:3857), जिसे सामान्यतः Web Mercator कहा जाता है, x और y मीटर में देता है, और भूमध्य रेखा से दूर इसकी मानचित्र दूरियाँ ज़मीनी दूरियों से अधिक होती हैं। पाइप की लंबाई दोनों प्रणालियों में ज़मीनी दूरी के रूप में गणना की जाती है।';
$ec_lang['lpn_convas_unnamed']='अनाम (स्थानीय) भू-संदर्भ';
$ec_lang['lpn_convas_unnamed_tip']='लंबाई इकाई में स्थानीय निर्देशांक, विश्व मानचित्र जुड़ा हुआ।';
$ec_lang['lpn_convas_none_tip']='लंबाई इकाई में स्थानीय निर्देशांक, अभी कोई विश्व मानचित्र नहीं।';
$ec_lang['lpn_convas_units_tip']='वे इकाइयाँ जिनमें प्रति बदली जाती है।';
$ec_lang['lpn_convas_round']='बदले गए मानों को पूर्णांकित करें';
$ec_lang['lpn_convas_round_tip']='केवल उन संख्याओं को पूर्णांकित करता है जिन्हें यह रूपांतरण फिर से लिखता है, आपके चुने गए निकटतम चरण तक। जिन मानों की इकाई नहीं बदलती, वे वैसे ही रहते हैं।';
$ec_lang['lpn_convas_round_none']='कोई पूर्णांकन नहीं';
$ec_lang['lpn_convas_round_flow']='माँग और प्रवाह';
$ec_lang['lpn_convas_label_col']='प्रत्यय';
$ec_lang['lpn_convas_label_tip']='प्रति के मानचित्र लेबल पर इस मान के बाद जोड़ा गया टेक्स्ट, जैसे \' mm\' या \' gpm\'। ऊपर चुनी गई इकाई से पहले से भरा हुआ; कोई प्रत्यय न चाहिए तो इसे खाली करें।';
$ec_lang['lpn_convas_oneway']='वापस बदलना एक दूसरा रूपांतरण है, पूर्ववत करना नहीं। एक संख्या जो बदली गई और वापस बदली गई, वह ठीक वैसी नहीं लौट सकती जैसी टाइप की गई थी।';
$ec_lang['lpn_convas_ok']='बदलें';
// {crs} is the coordinate system's own name, or its code if this build does not know it (Tom,
// 2026-09-25: "What, specifically, is 'that coordinate system'?").
$ec_lang['lpn_convas_no_transform']='{crs} उन कुछ सूचीबद्ध निर्देशांक प्रणालियों में से एक है जिनमें उपयोगी प्रक्षेपण जानकारी नहीं है, इसलिए इसे बदला या इससे बदला नहीं जा सकता। कुछ भी नहीं बदला गया।';
// {name} is the new project's name.
$ec_lang['lpn_convas_done']='बदली गई प्रति {name} है। मूल प्रोजेक्ट अपरिवर्तित है।';
$ec_lang['lpn_convas_cancelled']='कुछ भी नहीं बदला गया। प्रति बंद कर दी गई है, और मूल प्रोजेक्ट अपरिवर्तित है।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_convert_as_tip']='इस प्रोजेक्ट को एक नए टैब में कॉपी करता है और प्रति को आपके चुने गए निर्देशांक प्रणाली और इकाइयों में बदलता है। जब निर्देशांक प्रणाली बदलती है, तो एक विज़ार्ड आपको पहले अपने नेटवर्क के पीछे के मानचित्र को मोटे तौर पर ज़ूम करने, फिर अपने नेटवर्क को मानचित्र पर अधिक सटीकता से मापने और घुमाने में मार्गदर्शन करता है। यह प्रोजेक्ट बिल्कुल वैसा ही रहता है जैसा है। बिना कुछ बदले भू-संदर्भित करने के लिए, इसके बजाय Map, World map, Attach का उपयोग करें।';
// Task 696: a project that already knows where it is (lat/lon, an EPSG coordinate system, or an
// attached world map) opens the placement steps already answered. Tom's own sentence for this case
// from his 2026-09-16 edits, with the step 1 button added because the wizard opens at step 1.
$ec_lang['lpn_georef_answered']='यह प्रोजेक्ट पहले से भू-संदर्भित है, इसलिए नेटवर्क पहले से मानचित्र पर है और कुछ भी हिलाया नहीं गया है। जाँच लें कि यह सही जगह पर है, फिर Put the model here बटन और Keep this placement बटन दबाएँ।';
$ec_lang['lpn_georef_intro']='मॉडल को रखने में दो चरण हैं। चरण 1 अनुमानित है: जब आप उसके पीछे मानचित्र को पैन और ज़ूम करते हैं, मॉडल स्क्रीन पर स्थिर रहता है, जब तक साइट मॉडल के नीचे लगभग सही स्केल पर न आ जाए। इस चरण में घुमाव नहीं है। चरण 2 सटीक है: मॉडल को स्वयं खींचें, उसका आकार बदलें और घुमाएँ। प्रोजेक्ट पूरी दुनिया के मानचित्र से शुरू होता है, इसलिए पहले स्थान खोजें, फिर मॉडल यहाँ रखें बटन दबाएँ।';
$ec_lang['lpn_georef_adjust']='मॉडल अब मानचित्र से संलग्न है, इसलिए वह मानचित्र के साथ चलता है। मॉडल को ले जाने के लिए खींचें, आकार बदलने के लिए कोई कोना खींचें, या घुमाने के लिए मॉडल के ऊपर का गोल हैंडल खींचें। या नीचे ज़मीनी दूरी और घुमाव कोण दर्ज करें।';
$ec_lang['lpn_georef_step1']='चरण 1 का 2 — तेज़';
$ec_lang['lpn_georef_step2']='चरण 2 का 2 — सटीक';
$ec_lang['lpn_georef_step1_hint']='प्रोजेक्ट स्क्रीन पर स्थिर रहता है। नीचे के मानचित्र को तब तक पैन और ज़ूम करें जब तक मानचित्र लगभग सही स्थान लगभग सही स्केल पर न दिखाए, फिर मॉडल यहाँ रखें बटन दबाएँ।';
$ec_lang['lpn_georef_detach']='इसे फिर से उठाएँ';
$ec_lang['lpn_georef_size_prompt']='परियोजना की पूर्व से पश्चिम लगभग चौड़ाई?';
// ---- The icon-only toolbar (dev/toolbar-icons.md) ----
$ec_lang['lpn_tool_add_chain_tip']='जंक्शन और पाइप शृंखला में जोड़ें: जंक्शन जोड़ने के लिए मानचित्र पर कोई बिंदु निर्दिष्ट करें, फिर पाइप और जंक्शन जोड़ने के लिए हर अगला बिंदु निर्दिष्ट करें। किसी मौजूदा नोड से आगे बढ़ने के लिए उसे निर्दिष्ट करें। शृंखला समाप्त करने के लिए Escape दबाएँ।';
// The Shape tool (Task 779). The word is Tom's: "we call it a 'Shape'".
$ec_lang['lpn_tool_add_shape']='आकृति';
$ec_lang['lpn_tool_add_shape_tip']='मानचित्र पर एक बिंदु, पॉलीलाइन या बहुभुज बनाएँ। आकृति एक टिप्पणी है और नेटवर्क का भाग नहीं है। हर बिंदु निर्दिष्ट करें, फिर समाप्त करने के लिए अंतिम बिंदु दोबारा निर्दिष्ट करें, Enter दबाएँ या राइट-क्लिक करें। आकृति को बहुभुज के रूप में बंद करने के लिए पहला बिंदु दोबारा निर्दिष्ट करें।';
// Edited by TGH 2026-09-07; the Shift sentence rewritten 2026-09-08 on his ruling that Shift keeps
// the selection and toggles what the shape catches (it used to say "add").
$ec_lang['lpn_tool_area_tip']='क्षेत्र चयन: विंडो/लैसो/बहुभुज।';
$ec_lang['lpn_area_selected']='{n} चयनित।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_area_none']='उस क्षेत्र में कुछ नहीं मिला।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_vertices_tip']='पाइप वर्टेक्स जोड़ें और हटाएँ। वर्टेक्स जोड़ने के लिए पाइप पर बिंदु निर्दिष्ट करें, हटाने के लिए वर्टेक्स चुनें, और हिलाने के लिए वर्टेक्स खींचें। वर्टेक्स स्वचालित लंबाई बदलता है, पर स्थानीय (लघु) हानियाँ नहीं जोड़ता या बदलता।';
$ec_lang['lpn_tool_undo_tip']='पूर्ववत इतिहास की लंबाई = 20 क्रियाएँ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_zoom_extent_tip']='पूरे नेटवर्क को मानचित्र विंडो में फिट करें। इसके बजाय खींचे गए आयत पर ज़ूम करने के लिए W दबाएँ या पूरा चित्र दिखाएँ टूलबार बटन के कोने के छोटे त्रिभुज को चुनें। ऊपर दाईं ओर के मानचित्र ज़ूम नियंत्रण भी देखें।';
$ec_lang['lpn_tool_zoom_selection_tip']='मानचित्र को ज़ूम करें ताकि चयनित तत्व मानचित्र विंडो को भर दें। पहले एक या अधिक तत्व चुनें।';
$ec_lang['lpn_tool_zoom_window_tip']='कोने निर्दिष्ट करें या आयत खींचें। पूरा चित्र दिखाएँ के लिए फिर दबाएँ।';
// Tom's wording, 2026-09-25.
// Tom's wording, 2026-09-25.
// Edited by TGH 2026-09-07
$ec_lang['lpn_find_menu_tip']='सरल या जटिल खोजें और बदलें';
// **"Toolbar"** (Tom renamed it from "Toolbar key" to "Toolbar" on 2026-09-30).
// The row is not a second toolbar and not a repeat of one -- it is the LEGEND for an icon-only
// strip, derived from toolbarIconIndex, and on a touch screen it is the only way to read the
// strip at all without a deliberate press-and-hold. The row earns its place.
$ec_lang['lpn_help_icons']='टूलबार';
// ---- The right panel: Visibility ----
$ec_lang['lpn_pane_right_toggle']='दृश्यता';
$ec_lang['lpn_color_legend_open_tip']='इन रंगों को बदलने के लिए रंग सेटिंग्स खोलने हेतु दबाएँ।';
$ec_lang['lpn_color_node_field']='नोड्स को इसके अनुसार रंग दें';
$ec_lang['lpn_color_link_field']='लिंक को इसके अनुसार रंग दें';
$ec_lang['lpn_color_ramp_sequential']='क्रमिक';
$ec_lang['lpn_color_ramp_diverging']='अपसारी';
// The ramp picker (ROADMAP Tasks 427 and 429). The RAMPS themselves carry no names on screen --
// the picker is pictures -- so the only strings here are the family headings, the controls beside
// them, and the three ways a typed range limit can be refused.
$ec_lang['lpn_settings_color_classes']='श्रेणियों की संख्या';
// "Data classification method", the trade's own term -- ArcGIS Pro's help page is titled
// "Data classification methods" and QGIS calls the act "Classify"; quantile, natural breaks
// (Jenks) and equal interval are all named there. "Range allocation" was our own coinage and
// appears in none of the reference tools. Tom, 2026-08-19: "Don't drop the 'method'. That's the
// point of this control." -- the dropdown holds METHODS, and the noun alone would name the result.
$ec_lang['lpn_color_mode']='श्रेणी आबंटन';
$ec_lang['lpn_color_ranges_note']='नीचे दी गई सीमाएँ एक बार सेट होने पर स्थिर रहती हैं; वे परिणामों के बदलने के साथ नहीं बदलतीं। ऊपर Data classification method चुनने से सीमाएँ सिस्टम की मौजूदा स्थिति से तय होती हैं। यदि आप किसी मान को हाथ से बदलते हैं, तो ऊपर की विधि Manual हो जाती है।';
$ec_lang['lpn_color_criterion_note']='यह विधि अपनी सीमाएँ एक डिज़ाइन मानक से लेती है, इसलिए जब तक यह विधि चुनी रहती है, रंगों की संख्या स्थिर रहती है।';
$ec_lang['lpn_color_break_number']='सीमा एक संख्या होनी चाहिए। मानचित्र में कोई बदलाव नहीं हुआ।';
$ec_lang['lpn_color_break_order']='हर सीमा पिछली सीमा से बड़ी होनी चाहिए। मानचित्र में कोई बदलाव नहीं हुआ।';
$ec_lang['lpn_color_break_count']='रंगों की संख्या से एक सीमा कम होनी चाहिए। मानचित्र में कोई बदलाव नहीं हुआ।';
$ec_lang['lpn_color_ramp_qualitative']='गुणात्मक';
$ec_lang['lpn_color_ramp_rainbow']='इंद्रधनुष';
$ec_lang['lpn_color_ramp_rainbow_eg']='EPANET जैसा';
$ec_lang['lpn_color_example_material']='सामग्री';
$ec_lang['lpn_color_ramp_ylgnbu']='पीले से नीला';
$ec_lang['lpn_color_ramp_rdylbu']='लाल से नीला, पीले से होकर';
$ec_lang['lpn_georef_drop']='मॉडल यहाँ रखें';
$ec_lang['lpn_georef_finish']='यह स्थिति रखें';
$ec_lang['lpn_georef_scale']='ड्राइंग की प्रति इकाई ज़मीनी दूरी';
// Edited by TGH 2026-09-07
// R-219 (Tom, 2026-09-24, answering R-190): the sentence that replaces the retired "These are
// already lat/lon" button -- typing 1 here reaches the same result the button used to, for a file
// whose own numbers should be used unchanged.
$ec_lang['lpn_georef_scale_tip']='स्वचालित रूप से गणना की गई। बदलने के लिए संपादित करें। फ़ाइल के निर्देशांकों को बिना बदले ज़मीनी दूरी के रूप में उपयोग करने के लिए 1 दर्ज करें, उदाहरण के लिए बिना निर्देशांक प्रणाली वाली फ़ाइल के लिए।';
$ec_lang['lpn_georef_rotation']='वामावर्त घुमाएँ (डिग्री)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_rotation_tip']='पूरे मॉडल का वामावर्त घुमाव, ताकि वह नई निर्देशांक प्रणाली के साथ संरेखित हो।';
// Tom's own wording for these two, from his 2026-09-16 edits (dev/tom-coordinate-vocabulary-2026-09-16.md):
// the wizard now ends on whichever coordinate system File, Convert as chose, not always lat/lon.
$ec_lang['lpn_georef_confirm']='मॉडल को मानचित्र पर इस स्थान पर रखें? बाद में भी तत्वों को एक-एक करके खींचा जा सकता है। आगे बढ़ने पर सभी निर्देशांक एक साथ बदल जाते हैं। पुराने निर्देशांक वापस पाने के लिए इस प्रोजेक्ट को बिना सहेजे बंद करें और मूल प्रोजेक्ट खोलें।';
$ec_lang['lpn_georef_done']='यह प्रोजेक्ट अब नई निर्देशांक प्रणाली में है। जिन तत्वों को और समायोजन चाहिए, उन्हें आप खींचना जारी रख सकते हैं।';
$ec_lang['lpn_georef_backdrop_unrotated']='पृष्ठभूमि छवि को मॉडल के साथ ले जाया और आकार बदला गया, लेकिन उसे घुमाया नहीं जा सका। इसे संरेखित करने के लिए मानचित्र, पृष्ठभूमि छवि, ले जाएँ का उपयोग करें।';
$ec_lang['lpn_georef_empty']='उस फ़ाइल में कोई नेटवर्क नहीं है, इसलिए रखने के लिए कुछ नहीं है।';
$ec_lang['lpn_georef_unavailable']='प्लेसमेंट टूल लोड नहीं हुआ। पृष्ठ फिर से लोड करें और फिर से प्रयास करें।';
// Switching projects while a model is being placed corrupted BOTH of them (Tom, 2026-09-08),
// so the strip refuses and says which two commands end the wizard.
$ec_lang['lpn_georef_tab_locked']='प्रोजेक्ट बदलने से पहले "यह स्थिति रखें" बटन से रूपांतरण पूरा करें, या रद्द करें दबाएँ। यह स्थिति केवल इसी प्रोजेक्ट पर लागू होती है।';
// Saving during the wizard writes a document whose coordinates are half moved, so Save takes the
// same refusal (Tom, 2026-09-08: *"Maybe the Save button should be disabled for consistency."*).
// Its own sentence rather than the one above: the two commands that end the wizard are the same,
// and "before you switch projects" is not true of a save.
$ec_lang['lpn_georef_save_locked']='सहेजने से पहले "यह प्लेसमेंट रखें" बटन से प्लेसमेंट पूरा करें, या Cancel दबाएँ। प्रोजेक्ट अभी भी रखा जा रहा है, इसलिए स्क्रीन पर जो दिख रहा है वह अभी तक वह नहीं है जो फ़ाइल में लिखा जाएगा।';
$ec_lang['lpn_goto_menu']='एक अक्षांश और देशांतर पर जाएँ…';
// Edited by TGH 2026-09-07
// **TOM'S OWN TWO SENTENCES, 2026-09-08**, replacing a longer pair and an explanation he struck:
// *"The tip clarification is pointless IMO because nobody thinks that a single number is a
// lat/lon."* The parser accepts `38,122` and `38.122` as a pair on his ruling of the same day; the
// examples in lpn_goto_bad show all three shapes, which is where somebody whose last attempt failed
// is actually reading.
$ec_lang['lpn_goto_prompt']='अक्षांश और देशांतर, उसी क्रम में';
$ec_lang['lpn_goto_bad']='यह एक अक्षांश और एक देशांतर नहीं है। 38 -122 जैसा कुछ आज़माएँ, दोनों के बीच एक स्पेस के साथ।';
$ec_lang['lpn_georef_goto']='यहाँ जाएँ…';
$ec_lang['lpn_georef_twopt']='दो ज्ञात बिंदु उपयोग करें';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_twopt_tip']='मॉडल को ठीक-ठीक रखें, जब ड्राइंग पर दो बिंदुओं का वास्तविक अक्षांश और देशांतर ज्ञात हो। उनमें से एक को निर्दिष्ट करें, उसका अक्षांश और देशांतर दर्ज करें, फिर दूसरे बिंदु के लिए भी यही करें। स्थिति, स्केल और घुमाव उन दो बिंदुओं से गणना किए जाते हैं। रद्द करने के लिए फिर दबाएँ, या Esc दबाएँ।';
$ec_lang['lpn_georef_twopt_pick1']='अपनी ड्राइंग पर वह बिंदु निर्दिष्ट करें जिसका अक्षांश और देशांतर आपको पता है।';
$ec_lang['lpn_georef_twopt_pick2']='अब एक दूसरा ज्ञात बिंदु निर्दिष्ट करें, जो पहले से जितना दूर हो सके उतना दूर।';
$ec_lang['lpn_georef_twopt_same']='यह वही बिंदु है जो आपने पहले चुना था। कोई दूसरा बिंदु चुनें।';
$ec_lang['lpn_georef_twopt_done']='मॉडल अब दर्ज किए गए दोनों बिंदुओं पर रखा गया है। इसकी जाँच करें, फिर यह स्थिति रखें बटन दबाएँ।';

// ---- The bottom pane (ROADMAP Task 434) ----
// One panel below the map, holding a tab for each thing that is read while the map is edited: the
// profile first, tables later. The toggle is on the toolbar because it is the strip a reader
// scans for "what else can this page show me".
$ec_lang['lpn_pane_toggle']='निचला पैनल';
$ec_lang['lpn_pane_toggle_tip']='मानचित्र के नीचे का फलक दिखाएँ या छिपाएँ। इसमें हर प्रकार के तत्व के लिए एक तालिका और ग्राफ़ होते हैं।';
$ec_lang['lpn_pane_resize']='पैनल को ऊँचा या नीचा करने के लिए खींचें';
$ec_lang['lpn_pane_tab_junctions']='जंक्शन';
$ec_lang['lpn_pane_tab_reservoirs']='जलाशय';
$ec_lang['lpn_pane_tab_tanks']='टंकियाँ';
$ec_lang['lpn_pane_tab_pipes']='पाइप';
$ec_lang['lpn_pane_tab_pumps']='पंप';
$ec_lang['lpn_pane_tab_valves']='वाल्व';
$ec_lang['lpn_pane_tab_tip']='तत्वों को स्प्रेडशीट जैसी तालिका के रूप में संपादित करें। परिणाम स्तंभ संपादित नहीं किए जा सकते। कीबोर्ड शॉर्टकट के लिए सहायता, नोट देखें।';
$ec_lang['lpn_pane_popout']='बॉक्स में खोलें';
$ec_lang['lpn_pane_none']='इस नेटवर्क में अभी इनमें से कोई नहीं है।';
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
$ec_lang['lpn_pane_text_attached']='संलग्न';
$ec_lang['lpn_pane_not_used']='उपयोग नहीं हुआ';
// What a filtered table says above its rows, so hidden rows always have a visible cause. {q} is the
// query line, {n} how many rows are showing and {all} how many the table holds unfiltered.
$ec_lang['lpn_pane_filter_note']='{q} से फ़िल्टर किया गया। {all} में से {n} दिखाए जा रहे हैं।';
$ec_lang['lpn_pane_filter_clear']='सभी दिखाएँ';
// Added to the filtered table's line (Task 738): rows edited since Filter in table was pressed stay
// in the table even when they no longer match, dimmed and marked, until it is pressed again. {n} is
// how many. Worded as a label and a count so no plural form is needed.
$ec_lang['lpn_pane_filter_stale']='अब मेल न खाने वाली पंक्तियाँ: {n}।';
// Not lpn_pane_none: the network may be full of pipes and none of them match the filter, which is a
// different fact and the one the reader needs.
$ec_lang['lpn_pane_filter_none']='इस तालिका में कुछ भी इस फ़िल्टर से मेल नहीं खाता।';
// Selection only (Task 757): the Tables pane filtered to what is selected on the map. Parallel to
// lpn_pane_filter_note. The line names the Find filter too when both are on.
$ec_lang['lpn_pane_filter_sel_note']='केवल चयन। {all} में से {n} दिखाए जा रहे हैं।';
$ec_lang['lpn_pane_filter_sel_and']='{q} द्वारा फ़िल्टर किया गया और केवल चयन। {all} में से {n} दिखाए जा रहे हैं।';
$ec_lang['lpn_pane_filter_sel_none']='चयनित तत्वों में से कोई भी इस तालिका में नहीं है।';
$ec_lang['lpn_pane_sel_only']='केवल चयन';
$ec_lang['lpn_pane_sel_only_none']='कोई तत्व चयनित नहीं है। पहले मानचित्र पर तत्व चुनें।';
// Show scenarios (Tom, 2026-10-05): the table's cell menu switch that lists every asset once per
// scenario, with a Scenario column after ID.
$ec_lang['lpn_pane_scn_show']='परिदृश्य दिखाएँ';
// Two switches on the cell menu while Show scenarios is on (Tom, 2026-10-07): keep only the rows whose
// scenario holds a value of its own in this table, and keep only the open scenario's rows.
$ec_lang['lpn_pane_scn_ov_only']='केवल अपने मान';
$ec_lang['lpn_pane_scn_cur_only']='केवल वर्तमान परिदृश्य';
$ec_lang['lpn_pane_inactive_show']='निष्क्रिय टोपोलॉजी शामिल करें';
// The line above a table while either switch is on, beside the filter's own Show all. {filters} is one
// or both of the two switch names, joined by a comma; {n} the rows showing, {all} the rows without them.
$ec_lang['lpn_pane_scn_filter_note']='{filters}। {all} में से {n} दिखाए जा रहे हैं।';
// The cell menu's item that removes the selected cells' scenario overrides, so each reads what its
// scenario inherits (Tom, 2026-10-06). Greyed when no selected cell holds one.
$ec_lang['lpn_ovm_child_ask']='चाइल्ड परिदृश्यों के अपने मान हटाएँ (कुल {n})?';
$ec_lang['lpn_ovm_child_tip']='चाइल्ड परिदृश्यों ने इस मान को अपना बनाया है (कुल {n})। उनके अपने मान हटाने के लिए क्लिक करें।';
$ec_lang['lpn_ovm_dot_clear']='इसे हटाने के लिए क्लिक करें।';
$ec_lang['lpn_ovm_dot_set']='पैरेंट से मिला। दिखाए गए मान को इस परिदृश्य में अपना मान बनाने के लिए क्लिक करें।';
$ec_lang['lpn_pane_clear_override']='अपना मान हटाएँ';
// The tip on a table cell holding a value set in its row's scenario (Tom, 2026-10-06: "Demand alt.:
// Max day"). {category} is an lpn_alt_cat_* name; {alternative} is the alternative's name, which
// in Basic mode is its scenario's.
$ec_lang['lpn_pane_scn_alt_tip']='{category} वैक.: {alternative}';
// The pin beside the ID in the first column. The ID itself was this control until 2026-09-19,
// underlined and turning link blue; the ID is an ordinary editable cell now and this is the way
// back to the map. It is the button's ONLY name, the button having no text, so it is both the tip
// and what a screen reader says, with the ID read after it.
$ec_lang['lpn_pane_goto_tip']='ज़ूम करें और चुनें';
$ec_lang['lpn_goto_on_map']='मानचित्र पर दिखाएँ';
$ec_lang['lpn_pane_select_on_map']='मानचित्र पर चुनें';
$ec_lang['lpn_pane_unselect_on_map']='मानचित्र पर चयन हटाएँ';
$ec_lang['lpn_pane_print']='तालिका छापें';
// Tom, 2026-10-06. Copy with headings puts the heading line, unit included, above the selected cells; plain
// Copy never does. The two Export rows download the whole table as shown.
$ec_lang['lpn_pane_copy_heads']='स्तंभ शीर्षकों सहित कॉपी करें';
// Tom, 2026-10-07. File, Export to, ODS/XLSX/CSV file: a box asking which tables and which scenarios.
// {format} is ODS, XLSX or CSV, the file format's own name, never translated.
$ec_lang['lpn_export_table_title']='{format} में निर्यात करें';
$ec_lang['lpn_export_table_current']='वर्तमान';
$ec_lang['lpn_export_table_all']='सभी';
$ec_lang['lpn_export_table_go']='निर्यात करें';
$ec_lang['lpn_export_table_scn_note']='परिणाम केवल उसी परिदृश्य के लिए निर्यात किए जाते हैं जिसकी गणना अंतिम बार की गई।';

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
$ec_lang['lpn_menu_project']='जल';
// THE ONE MENU-BAR ITEM WITH A TIP (Task 499.02). The other five are the words every application
// uses; this one is ours, and the tip says what a person gains by opening it. **The value is TOM'S
// OWN FINAL WORDING, 2026-08-24, and it is set verbatim** -- an earlier draft added "under the map"
// to his sentence, which was both an edit he did not make and factually wrong: the transport sits in
// the TOOLBAR, above the map. Do not qualify this sentence again. The rule it states is in
// dev/looped-network-calculator-scope.md: every command lives in the menu bar, the transport is the
// one exception, and it is exempt because it is a position in a run rather than a command.
$ec_lang['lpn_menu_project_tip']='जल नेटवर्क मॉडलिंग से जुड़ी हर विशिष्ट चीज़ (एनिमेशन चलाने के नियंत्रणों को छोड़कर)';
$ec_lang['lpn_tables_menu']='तालिकाएँ';
// Water > Morph (Task 781; Tom, 2026-10-14: *"I like the term 'Morph' (Transform) for this feature"*;
// first built as Change type, Tom, 2026-10-05: *"It would be nice to provide a tool under Water or Tables
// to Change node type for any asset, where if it has information that can't be ported to the new
// type, we alert and ask."*). The fly-out reuses lpn_tool_add_junction/_reservoir/_tank. The box it
// asks in lists one line per value lost: {id} is the asset's ID, {property} a field label the
// popup already uses, {value} the number or name with its unit, {scenario} a scenario's name.
// dev/asset-type.md.
$ec_lang['lpn_morph_menu']='प्रकार बदलें';
$ec_lang['lpn_morph_tip']='चयनित नोड को जंक्शन, जलाशय या टैंक में, या चयनित लिंक को पाइप, पंप या वाल्व में बदलें। हर एक अपनी ID, अपनी जगह, अपने कनेक्शन और नए प्रकार में भी मौजूद हर मान बनाए रखता है। आधार में तत्व स्वयं बदल जाता है, और यदि कोई मान खो जाएगा तो पहले पूछा जाता है। किसी अन्य परिदृश्य में नया प्रकार केवल उसी परिदृश्य में अपना मान होता है, और जो मान केवल नए प्रकार में होते हैं वे सेटिंग्स > तत्व > आरंभिक मान से शुरू होते हैं।';
$ec_lang['lpn_morph_ok']='बदलें';
// {ids} lists the selected assets of the other kind (nodes when a link type was chosen, and links
// when a node type was chosen), separated by commas.
$ec_lang['lpn_morph_other_kind']='नोड का प्रकार केवल दूसरे प्रकार के नोड में, और लिंक का केवल दूसरे प्रकार के लिंक में बदला जा सकता है। प्रकार नहीं बदला गया: {ids}';
// The Properties row shown where a scenario morphs the asset (Task 781): the type it is in this
// scenario, beside the override marker.
$ec_lang['lpn_field_type_tip']='इस परिदृश्य में इस तत्व का प्रकार, जो प्रकार बदलें से तय हुआ। पैरेंट परिदृश्य का प्रकार उपयोग करने के लिए अपना मान हटाएँ।';
$ec_lang['lpn_change_type_lost']='ये मान खो जाएँगे:';
// The key to the lines under it (Tom, 2026-10-06: *"Provide a key for the loss report. 'ID: Lost entry'."*).
$ec_lang['lpn_change_type_key']='हर पंक्ति: ID: वह गुण और मान जो खो जाएगा';
$ec_lang['lpn_change_type_line']='{id}: {property} {value}';
$ec_lang['lpn_change_type_line_scenario']='{id}: {property} {value}, परिदृश्य {scenario} में';
$ec_lang['lpn_change_type_line_alternative']='{id}: {property} {value}, ऑल्टरनेटिव {alternative} में';
$ec_lang['lpn_change_type_more']='और {n} अन्य।';
// Heads the lines a tank-to-reservoir or reservoir-to-tank change states rather than loses: the
// water surface is carried, so the new head or water depth is listed with its value.
$ec_lang['lpn_change_type_surface']='ये जल सतह को वहीं बनाए रखते हैं जहाँ वह थी। जलाशय का हेड टैंक के स्तर और उसकी जल गहराई का योग है, और टैंक की जल गहराई जलाशय का हेड घटा स्तर है:';
$ec_lang['lpn_change_type_meaning']='ये नियंत्रण और नियम बदले जा रहे नोड का परीक्षण करते हैं, और उसे अलग ढंग से पढ़ेंगे: जंक्शन का परीक्षण उसके दाब से होता है, और टैंक या जलाशय का उसके जल स्तर से।';
// The link half (Tom, 2026-10-06: "Proceed."). Each heads a list of "ID: entry" lines.
$ec_lang['lpn_change_type_born']='ये मान नए हैं, जो नए बनाए गए तत्व की तरह सेट किए गए हैं:';
$ec_lang['lpn_change_type_no_curve']='{id}: कोई पंप हेड कर्व नहीं है, इसलिए जब तक कोई चुना नहीं जाता पंप कोई हेड नहीं जोड़ता, और .inp निर्यात उसे पाइप के रूप में लिखता है';
$ec_lang['lpn_change_type_becomes']='{id}: {property} {value}, परिदृश्य {scenario} में, {new} बन जाता है';
$ec_lang['lpn_change_type_customers']='केवल पाइप ही ग्राहकों को सेवा देता है, इसलिए ये ग्राहक कोष्ठक में दिखाए गए नोड से जोड़े जाते हैं, जहाँ उनकी माँग पहले से लागू है। वे वहीं रहते हैं जहाँ बनाए गए हैं, और उनकी माँग नहीं बदलती:';
$ec_lang['lpn_change_type_setting']='ये नियंत्रण और नियम बदले जा रहे लिंक की सेटिंग देते हैं या उसका परीक्षण करते हैं। सेटिंग पाइप, पंप और वाल्व पर अलग-अलग राशि है, इसलिए ये उसे अलग ढंग से पढ़ेंगे:';
$ec_lang['lpn_change_type_rules']='ये नियम पंक्तियाँ किसी लिंक को उसके प्रकार से नाम देती हैं, और अब उसके नए प्रकार से नाम देंगी:';
$ec_lang['lpn_tables_menu_tip']='तत्वों को निचले फलक की तालिकाओं में देखें और संपादित करें।';
// The Run row's own tip, NOT lpn_time_run_tip: this row exists partly to answer "where is my Run
// button?" for somebody whose project recalculates by itself, and that sentence is not true of the
// toolbar button, which is the one that goes away.
// Edited by TGH 2026-09-07
$ec_lang['lpn_run_menu_tip']='सिमुलेशन चलाता है। जब सेटिंग्स, गणना, सॉल्वर में “स्वतः फिर से गणना करें” चुना हो, तब इसकी ज़रूरत नहीं होती। इसे साफ़ करने पर टूलबार में गणना करें बटन दिखता है।';
// ---- automatic recalculation (Task 467) ----
// "Simulation" rather than "network" or "results": it is the word EPANET uses for working a network
// out over time, and this switch is about the run, not about the drawing.
$ec_lang['lpn_settings_auto_run']='स्वतः फिर से गणना करें';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_auto_run_tip']='पुनर्गणना बहुत धीमी हो तो बंद करें। यह चालू रहने पर गणना करें बटन छिपा रहता है।';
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
$ec_lang['lpn_time_run_slow']='इस नेटवर्क की गणना में {secs} सेकंड लगे, और “स्वतः फिर से गणना करें” चुना हुआ है, इसलिए यह हर बदलाव के बाद गणना करता है। इसे रोकने और गणना करें बटन दिखाने के लिए, सेटिंग्स, गणना, सॉल्वर में “स्वतः फिर से गणना करें” साफ़ करें।';
// Moved out of the suite-wide More menu, 2026-08-13 (Tom: "the walkthrough is a little
// incongruous... Should it go in the lpn menu instead?"). It should, for two reasons the More menu
// could not satisfy. The post is entirely about THIS calculator, so beside About/Install/Contact
// the plural read as "guides to the calculators" and overstated it; here it needs no qualifier.
// And every other menu-bar item acts on the project, while this one leaves the site -- unremarkable
// as a row inside Help, out of place as a sixth document verb.
$ec_lang['lpn_menu_help']='सहायता';
// PLURAL is literally true and is not aspirational (Tom, 2026-08-13): the single post contains
// three use-case walkthroughs of this calculator. So the row links straight to the post; no blog
// label page is needed to make the plural honest.
//
// The post is in English and the label does NOT say so (Tom, 2026-08-13): "I am inclined to take my
// chances with automatic browser translators and not flag it as English." Browser translation is
// good enough on a blog page, and a permanent "(in English)" cost more, constantly, than the
// occasional reader who meets it untranslated.
$ec_lang['lpn_help_screenshots']='स्क्रीनशॉट गैलरी';
$ec_lang['lpn_help_walkthroughs']='मार्गदर्शिकाएँ';
// Replaces "Clear project" (Task 211). Tom, 2026-08-04: that command was a vestige of the days when
// this page held ONE project -- with tabs, emptying a project is not a thing anyone needs, because
// starting a new tab and closing the old one is the same act in fewer ideas. What is genuinely still
// wanted is emptying the DRAWING while keeping the project: duplicate a project, delete its network,
// keep its settings and its background image.
$ec_lang['lpn_edit_delete_network']='नेटवर्क हटाएँ';
$ec_lang['lpn_confirm_delete_network']='इस प्रोजेक्ट के हर नोड, पाइप और टेक्स्ट को हटाएँ? पृष्ठभूमि छवि, प्रोजेक्ट का नाम, और आपकी सेटिंग्स बनी रहेंगी।';
// Find and replace (Tasks 420, 353 and 389). One panel does all three jobs: an exact ID lookup,
// which is what EPANET's Map Finder does; a condition on a value, which nothing else offers; and a
// write to everything the condition matched. **It is called by the standard name** -- Tom,
// 2026-08-24: "call it the standard 'Find and replace'. Do that under Edit. Very conventional,
// though deceptively understated for such a powerful thing, as always." The understatement is the
// point: a conventional name is what makes a powerful command findable by somebody who has never
// read a word about this page.
$ec_lang['lpn_find_menu']='खोजें और बदलें';
// Copy and Paste properties (Task 782; Tom, 2026-10-12: a clipboard, no confirmation). Identity and
// placement are never pasted.
$ec_lang['lpn_copy_props_menu']='गुण कॉपी करें';
$ec_lang['lpn_copy_props_done']='{id} के गुण कॉपी किए गए।';
$ec_lang['lpn_copy_props_no_overrides']='कॉपी करने के लिए कोई अपना मान नहीं है।';
$ec_lang['lpn_copy_props_done_ov']='इस परिदृश्य में {id} के अपने मान कॉपी किए गए।';
$ec_lang['lpn_paste_alt_created']='इस परिदृश्य के लिए {category} ऑल्टरनेटिव {name} बनाया गया।';
$ec_lang['lpn_paste_props_menu']='चयन पर गुण चिपकाएँ';
$ec_lang['lpn_paste_props_off_none']='कुछ भी कॉपी नहीं किया गया है। किसी तत्व पर राइट-क्लिक करें या देर तक दबाएँ और गुण कॉपी करें चुनें।';
$ec_lang['lpn_paste_props_off_select']='जिन तत्वों पर पेस्ट करना है उन्हें चुनें, फिर चयन पर गुण चिपकाएँ चुनें।';
$ec_lang['lpn_paste_props_off_kind']='चुना हुआ कोई भी तत्व कॉपी किए गए गुण नहीं ले सकता।';
$ec_lang['lpn_tsb_menu']='समय शृंखला ग्राफ';
// The map's right-click (and long press) menu on a Text and on a dragged label (2026-10-14). Edit text
// opens the in-place editor; Reset position sends a dragged label or an attached Text home.
$ec_lang['lpn_ctx_edit_text']='टेक्स्ट संपादित करें';
$ec_lang['lpn_ctx_reset_position']='स्थिति रीसेट करें';
$ec_lang['lpn_ctx_reset_position_off_tip']='केवल वही लेबल या जुड़ा हुआ टेक्स्ट रीसेट किया जा सकता है जिसे उसकी अपनी स्थिति से खींचा गया हो।';
$ec_lang['lpn_tsb_off_tip']='विस्तारित अवधि के परिणाम चाहिए। सेटिंग्स, गणना, समय में कुल चलने का समय सेट करें और गणना करें।';
$ec_lang['lpn_tsb_close']='ग्राफ बंद करें';
$ec_lang['lpn_tsb_resize']='आकार बदलने के लिए खींचें';
$ec_lang['lpn_tsb_quantity']='ग्राफ के लिए राशि';
$ec_lang['lpn_tsb_max']='दूसरा खोलने से पहले एक ग्राफ बंद करें। अधिकतम {n} खुले रह सकते हैं।';
$ec_lang['lpn_paste_done_one']='{id} के गुण {to} पर चिपकाए गए। बदले गए मान: {n}।';
$ec_lang['lpn_paste_done_many']='{id} के गुण {m} तत्वों पर पेस्ट किए गए। बदले गए मान: {n}।';
$ec_lang['lpn_paste_skip_breakdown']='चिपकाए नहीं गए: {n} (माँग श्रेणियों की सूची है)।';
$ec_lang['lpn_paste_skip_valve']='चिपकाए नहीं गए: {n} (वाल्व प्रकार अलग हैं)।';
$ec_lang['lpn_find_title']='खोजें और बदलें';
$ec_lang['lpn_find_scope']='क्या खोजें';
$ec_lang['lpn_find_scope_all']='सब कुछ';
$ec_lang['lpn_find_scope_source']='स्रोत';
$ec_lang['lpn_find_source_no_chemical']='कोई रसायन ट्रैक नहीं किया जा रहा, इसलिए किसी नोड में स्रोत नहीं है।';
$ec_lang['lpn_find_property']='गुण';
$ec_lang['lpn_find_condition']='शर्त';
$ec_lang['lpn_find_value']='मान';
$ec_lang['lpn_find_btn']='खोजें';
// THE TABLE FILTER (Task 597). {q} is the query line as the reader wrote it, {n} and {all} are
// whole numbers. Tom, 2026-09-06: "Maybe Find could have next to the Find button a Filter in tables
// button ... with a selector for which table." Task 708, 2026-09-23: the button sits on the
// same line as Find. R-197 (2026-09-25), after the selector was cut and Tom reported "We lost the
// selector now": "I think what is simplest and closest to what we have is a simple 'Filter in
// table' button ... I think it implies that we filter all tables insofar as we can if 'Everything'
// is selected." One button, no selector; which table(s) it fills follows the scope in
// buildFilterRow()/applyTableFilter(), never a control of its own.
$ec_lang['lpn_find_filter_btn']='वर्तमान तालिका में फ़िल्टर करें';
$ec_lang['lpn_find_filter_tip']='ऊपर "क्या खोजें" से मेल खाने वाली पंक्तियाँ ही दिखाएँ, खोजी गई हर तालिका में।';
// The multi-table receipt, printed when "Everything" (or a typed compound query) filters more than
// one table at once: one {table}: {n} of {all} row per table the query could be asked of, joined
// into {rows} of the summary line below. Every number is a count already shown on the table's own
// banner; this line only says which tables got one.
$ec_lang['lpn_find_filter_row']='{table}: {all} में से {n}';
$ec_lang['lpn_find_filter_summary']='{q} द्वारा फ़िल्टर किया गया। {rows}।';
// The one case a typed query can reach with no table left to fill: every property it names is one
// no table on this page carries (Everything.Connectivity, filtering junctions and reservoirs and
// tanks, does not reach this line; it is here for a future property that names nothing at all).
$ec_lang['lpn_find_filter_none']='यह क्वेरी किसी भी तालिका पर लागू नहीं होती।';
// The conditions read as the middle of a sentence: "ID contains 12", "Pressure below 20".
// Keep them lowercase, so the three pull-downs read left to right, and keep them COPULA-FREE
// (Task 438 Wave 0): a finite verb has to agree with the property noun chosen in the select above
// it, and no one fixed fragment can agree with Diameter, Elevation and Status at once.
// **THE COMPARISON WORDS ARE EPANET'S** (Tom, 2026-09-06: "EPANET uses Below, Equal to, and Above
// for filter comparisons. I like this."). They were "greater than" and "less than" until the table
// filter shipped (Task 597), and one vocabulary across the two boxes is the whole point: a filter
// and a search that teach different words for one idea are two things to learn. The old spellings
// are still ACCEPTED by the query parser, so a line written down before the change still reads.
$ec_lang['lpn_find_op_contains']='में शामिल है';
$ec_lang['lpn_find_op_equals']='के बराबर';
$ec_lang['lpn_find_op_gt']='से अधिक';
$ec_lang['lpn_find_op_lt']='से कम';
// A condition that takes no value: it asks whether the asset states this property at all.
$ec_lang['lpn_find_op_empty']='खाली';
// {n} is a whole number.
$ec_lang['lpn_find_count']='{n} मिले। किसी एक पर जाने के लिए उसे चुनें।';
$ec_lang['lpn_find_shift_hint']='टॉगल करने के लिए Shift+क्लिक करें: चयन सेट में न होने पर जोड़ता है, चयन सेट में पहले से होने पर हटाता है।';
$ec_lang['lpn_find_none']='कुछ भी मेल नहीं खाया।';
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
$ec_lang['lpn_find_op_top']='सबसे ऊपर के {n}';
$ec_lang['lpn_find_op_bottom']='सबसे नीचे के {n}';
// EPANET's Map Finder calls this "Adjacent Links". Said plainly here: the pipes, pumps and valves
// that meet at the node you found.
$ec_lang['lpn_find_no_value']='जो खोजना है उसे दर्ज करें।';
// Task 540: the disconnected-node report. "Disconnected" is three different faults and each is
// said as a CONDITION on one property, so the report is the Find panel with a different condition
// rather than a second tool. Each op completes the sentence "Junction.Connection ___".
$ec_lang['lpn_find_prop_connection']='जुड़ाव';
$ec_lang['lpn_find_prop_demand_desc']='माँग श्रेणी का विवरण';
// **ALL FOUR ARE TOM'S OWN WORDS, 2026-08-26**, and so is the ORDER. His frame: *"I see two
// points, sources and this node. And I see either no connection (missing link) or no open
// connection."* Two points x two kinds of break, plus his original local question, is this menu.
// They NEST -- each row is the one above plus one more way to be cut off -- which is what a
// searcher wants: pick how wide to cast. Earlier wordings ("is cut off for any reason", "is
// behind closed links", "reaches no source") presented four mutually exclusive cases he did not
// recognise, and "is behind closed links" never said behind them RELATIVE TO WHAT. Do not restore.
$ec_lang['lpn_find_op_conn_unlinked']='नोड पर कोई लिंक नहीं';
$ec_lang['lpn_find_op_conn_noopen']='नोड पर कोई खुला लिंक नहीं';
$ec_lang['lpn_find_op_conn_nolinksource']='स्रोत तक कोई लिंक पथ नहीं';
$ec_lang['lpn_find_op_conn_noopensource']='स्रोत तक कोई खुला पथ नहीं';
// A result row prints the NARROWEST condition true of that node beside its id, because "no links"
// says more than "no open path to a source" and both are true of the same node. It prints the
// SAME four keys above with the first letter capitalized in code (findConnLabel()), not a second
// capitalized copy of each (Task 699, Tom 2026-09-30: "do the Find redesign").
// "None" is the good news a report is run for, so it is said out loud rather than left as a blank
// box.
$ec_lang['lpn_find_conn_none']='हर नोड जुड़ा हुआ है।';
$ec_lang['lpn_find_conn_no_fixed']='इस नेटवर्क में कोई जलाशय या टैंक नहीं है, इसलिए पहुँचने के लिए कोई स्रोत नहीं है। केवल नोड पर कोई लिंक नहीं और नोड पर कोई खुला लिंक नहीं ही खोजे जा सकते हैं।';
// Task 540: the query written as one line, above the Find button -- and typed into. The controls
// write it and it writes the controls, so it teaches the shape of a search by being operated from
// either end.
$ec_lang['lpn_find_query_tip']='दी गई खोज, पाठ क्वेरी के रूप में। क्वेरी बदलने पर ऊपर के नियंत्रण अपडेट होते हैं।';
$ec_lang['lpn_find_query_label']='क्वेरी';
// Tom's own line, 2026-08-26, and "expandable" is his word: it says the grammar will grow.
$ec_lang['lpn_find_query_hint']='शर्तों को AND (और), OR (या) और कोष्ठकों () से जोड़ें।';
// The two joining words. They are TRANSLATED, like every other word in the query line -- but the
// English spellings are accepted in every language as well, so a query pasted from a colleague or
// from our documentation still runs.
$ec_lang['lpn_find_q_and']='और';
$ec_lang['lpn_find_q_or']='या';
// When the typed query says more than three pull-downs can say, the pull-downs LEAVE rather than
// stand there describing a search that is not the one about to run.
$ec_lang['lpn_find_q_aside']='नियंत्रण नीचे दी गई क्वेरी को नहीं दिखा सकते, इसलिए उन्हें छुपा दिया गया है।';
$ec_lang['lpn_find_q_restore']='इसके बजाय नियंत्रण उपयोग करें';
$ec_lang['lpn_replace_q_bad']='यह क्वेरी समझी नहीं जा सकी, इसलिए कुछ भी नहीं बदला जा सकता। पहले इसे ऊपर ठीक करें।';
// The parse errors. Each says what could not be understood and where, and NONE of them is followed
// by a search: a query that cannot be read searches nothing.
// {n} is a whole number; {w} is the word the reader typed; {list} is a comma-separated list of the
// words that would have worked.
$ec_lang['lpn_find_q_err_pos']='(अक्षर {n} पर)';
$ec_lang['lpn_find_q_err_empty']='क्वेरी खाली है, इसलिए कुछ भी नहीं खोजा जाएगा।';
$ec_lang['lpn_find_q_err_scope']='{w} नाम की कोई चीज़ खोजने के लिए नहीं है। इनमें से कोई आज़माएँ: {list}';
$ec_lang['lpn_find_q_err_dot']='जिसे खोजना है और उसके गुण के बीच एक डॉट लगाएँ, जैसे जंक्शन.ID';
$ec_lang['lpn_find_q_err_prop']='{scope} का कोई गुण नहीं: {w}। इनमें से कोई आज़माएँ: {list}';
$ec_lang['lpn_find_q_err_op']='{prop} के लिए कोई शर्त नहीं: {w}। इनमें से कोई आज़माएँ: {list}';
$ec_lang['lpn_find_q_err_value']='इस शर्त के बाद एक मान चाहिए: {op}';
$ec_lang['lpn_find_q_err_quote']='किसी टेक्स्ट मान के चारों ओर उद्धरण चिह्न लगाएँ: {w} एक संख्या नहीं है।';
$ec_lang['lpn_find_q_err_quote_end']='इस उद्धृत टेक्स्ट का कोई समापन उद्धरण चिह्न नहीं है।';
$ec_lang['lpn_find_q_err_close']='यह कोष्ठक ( खोला गया था और कभी बंद नहीं हुआ।';
$ec_lang['lpn_find_q_err_open']='यह कोष्ठक ) कुछ भी बंद नहीं करता।';
$ec_lang['lpn_find_q_err_end']='इसके बाद कुछ भी अपेक्षित नहीं था। दो खोजों को {and} या {or} से जोड़ें।';
// Replace (Task 389): the same search, plus a write. It sits inside the Find panel, so the heading
// says what the section does to the list above it rather than naming a second tool. "Assets" is the
// word this page already uses for its nodes and pipes.
$ec_lang['lpn_replace_title']='जो मिला उसे बदलें';
$ec_lang['lpn_replace_prop']='बदलने के लिए गुण';
$ec_lang['lpn_replace_value']='नया मान';
$ec_lang['lpn_replace_source']='नया मान स्रोत';
$ec_lang['lpn_replace_asked']='नोड ({n}) के लिए स्तर माँगे गए। प्राप्त होने पर परिणाम दिखाई देंगे।';
$ec_lang['lpn_replace_btn']='बदलें';
// The count IS the confirmation: a bulk write reaches assets spread over a map the user is not
// looking at, so it is shown, and answered, before anything is written. {n} is a whole number.
$ec_lang['lpn_replace_preview']='तत्व बदलें ({n})?';
$ec_lang['lpn_replace_apply']='उन्हें बदलें';
$ec_lang['lpn_replace_done']='बदले गए तत्व: {n}। इसे एक चरण में पूर्ववत किया जा सकता है।';
$ec_lang['lpn_replace_none']='कुछ नहीं बदलेगा।';
$ec_lang['lpn_replace_no_value']='नया मान दर्ज करें।';
$ec_lang['lpn_replace_scope']='ऊपर एक ही प्रकार का तत्व चुनें। बदलें केवल उसी प्रकार के मान बदलता है।';
// ---- the profile view (ROADMAP Task 409) ------------------------------------------------------
// A drawing of the ground and the hydraulic grade line along one chosen route through the network.
// {u} is a unit name, {n} a count and {len} a length; they are substituted, not concatenated, so a
// language that puts the unit somewhere else can.
$ec_lang['lpn_profile_menu']='प्रोफ़ाइल';
$ec_lang['lpn_graphs_menu']='ग्राफ';
// **THE SYNONYMS ARE IN dev/plain-sentences.md, THE CHANNEL MEANT FOR THEM.** They
// shipped as `lpn_profile_tip_syn` / `lpn_profile_title_syn` -- ordinary $ec_lang keys with no call
// site, which nothing rendered and which a sprint would have translated into 26 languages for
// nobody to read. Sprint 459's Wave 0 found them; Tom ruled the move on 2026-08-24 ("these _syns
// are really needed. Are they simply keyed wrong? I guess 1. My mistake."), which is the written
// permission a plain sentence requires. Same text, correct channel.
$ec_lang['lpn_profile_title']='मार्ग के साथ प्रोफ़ाइल';
// Task 433 -- the path chooser. The gesture is Google Directions': click the start node, move over
// the map to see the path, click to add a stop, double-click to finish.
$ec_lang['lpn_profile_draw_start']='वह नोड चुनें जहाँ से पथ शुरू होता है।';
$ec_lang['lpn_profile_draw_more']='पथ देखने के लिए मानचित्र पर घुमाएँ। किसी नोड को जोड़ने के लिए उसे चुनें। पूरा करने के लिए डबल-क्लिक करें। Esc रद्द करता है।';
$ec_lang['lpn_profile_draw_blocked']='{a} से {b} तक कोई रास्ता नहीं है। कोई भिन्न आरंभिक या अंतिम नोड चुनें।';
$ec_lang['lpn_profile_tap_start']='वह नोड चुनें जहाँ से पथ शुरू होता है।';
$ec_lang['lpn_profile_tap_more']='पथ देखने के लिए कोई नोड चुनें। उसे जोड़ने के लिए दबाकर रखें। पूरा करने के लिए डबल-टैप करें। रद्द करने के लिए फिर से प्रोफ़ाइल दबाएँ।';
$ec_lang['lpn_profile_say_idle']='मानचित्र पर नया पथ चुनने के लिए फिर से प्रोफ़ाइल दबाएँ।';
$ec_lang['lpn_profile_none']='अभी तक कोई पथ नहीं है। मानचित्र पर एक चुनने के लिए फिर से प्रोफ़ाइल दबाएँ।';
$ec_lang['lpn_profile_choose']='आरंभिक नोड और अंतिम नोड चुनें।';
$ec_lang['lpn_profile_no_path']='ये दो नोड्स किसी भी मार्ग से जुड़े नहीं हैं।';
$ec_lang['lpn_profile_no_solve']='अभी कोई परिणाम नहीं है, इसलिए केवल ज़मीन की रेखा बनाई गई है।';
$ec_lang['lpn_profile_summary']='नोड्स: {n}, लंबाई: {len} {u}';
$ec_lang['lpn_profile_axis_station']='मार्ग के साथ दूरी ({u})';
$ec_lang['lpn_profile_axis_elev']='स्तर और हेड ({u})';
$ec_lang['lpn_profile_ground']='ज़मीन की सतह';
$ec_lang['lpn_profile_hgl']='हाइड्रॉलिक ग्रेड लाइन';
// ---- Task 509: the two operations the control column took with it ----------------------------
// Task 506 removed the From/To pull-downs and the waypoint chips, and with them the only way to
// change ONE end of a path or take ONE node off it. They come back in an overlay box over the map,
// reached by this button, so the panel stays one line and the map keeps its full width. The four
// keys above (`_from`, `_to`, `_through`, `_clear`) are the box's own labels again.
$ec_lang['lpn_profile_edit']='बदलें';
$ec_lang['lpn_profile_edit_tip']='पूरा मार्ग फिर से बनाए बिना, मार्ग के एक छोर को बदलें, या उसमें से एक नोड हटाएँ।';
// **A POINTER/TOUCH PAIR, and the suffix is the VERB each one uses.** `_click` was `_say` until
// Tom read it (2026-08-27: *"What is '_say' supposed to mean? Don't you mean '_click'?"*). He is
// right: its twin is `_tap`, so the only thing the two names can honestly differ by is the word
// inside them, and `_say` named nothing at all.
$ec_lang['lpn_profile_edit_click']='पथ पर किसी भी बिंदु को ले जाने के लिए खींचें। आपके जोड़े गए बिंदु को हटाने के लिए उसे चुनें।';
$ec_lang['lpn_profile_edit_tap']='पथ पर किसी भी बिंदु को ले जाने के लिए खींचें। आपके जोड़े गए बिंदु को हटाने के लिए उसे चुनें।';
$ec_lang['lpn_profile_edit_nowhere']='मार्ग पर एक बिंदु ज़रूर एक नोड होना चाहिए। मार्ग में कोई बदलाव नहीं हुआ।';
// ---- Task 510: paths kept in the project, by name ---------------------------------------------
// A client report carries the same three or four profiles every time, so a path is worth keeping.
// {n} is a count, {name} a name the user typed and {ids} a list of node names; all substituted.
$ec_lang['lpn_profile_saved']='सहेजे गए मार्ग';
$ec_lang['lpn_profile_new']='नया सहेजा गया मार्ग…';
$ec_lang['lpn_profile_new_name']='मार्ग {n}';
$ec_lang['lpn_profile_rename']='मार्ग का नाम बदलें…';
$ec_lang['lpn_profile_delete']='मार्ग हटाएँ';
$ec_lang['lpn_profile_open']='EPANET प्रोफ़ाइल फ़ाइल खोलें…';
$ec_lang['lpn_profile_file_done']='फ़ाइल से प्रोफ़ाइल पढ़ी गई: इस नेटवर्क में {total} में से {used} नोड मिले।';
$ec_lang['lpn_profile_file_missing']='फ़ाइल में नामित हैं लेकिन इस नेटवर्क में नहीं: {ids}।';
$ec_lang['lpn_profile_file_short']='फ़ाइल इस नेटवर्क के दो से कम नोड का नाम देती है, इसलिए खींचने के लिए कोई प्रोफ़ाइल नहीं है।';
$ec_lang['lpn_profile_prompt_name']='इस मार्ग के लिए नाम';
$ec_lang['lpn_profile_delete_confirm']='सहेजा गया मार्ग {name} हटाएँ? ड्राइंग में कोई बदलाव नहीं होगा।';
$ec_lang['lpn_profile_none_saved']='अभी तक कोई सहेजा गया मार्ग नहीं';
$ec_lang['lpn_profile_missing']='सहेजा गया मार्ग {name} ऐसे नोड उपयोग करता है जो इस प्रोजेक्ट में नहीं हैं: {ids}';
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
$ec_lang['lpn_ts_menu']='समय शृंखला';
$ec_lang['lpn_ts_tip']='विस्तारित अवधि सिमुलेशन में एक या अधिक तत्वों के परिणामों का ग्राफ़ बनाएँ।';
$ec_lang['lpn_ts_title']='समय के विरुद्ध मान';
$ec_lang['lpn_ts_group_nodes']='नोड';
$ec_lang['lpn_ts_group_links']='लिंक';
$ec_lang['lpn_pgraph_none']='वर्तमान रन में इस तत्व के लिए कोई परिणाम नहीं है।';
// The Properties graph's own selector entry for a source share (Tom, 2026-09-30: "In selector, use
// 'Source share from {trace node}'"). Distinct from the shared lpn_result_source_share, which still
// labels the bare quantity everywhere else -- the Tables column, Find's property list, the Labels
// popover and the colour legend -- where naming the trace node in every heading would be clutter.
$ec_lang['lpn_pgraph_source_share_from']='{node} से स्रोत हिस्सा';
$ec_lang['lpn_result_pump_head_tip']='पंप द्वारा चूषण से निर्वहन तक जोड़ा गया हेड, धनात्मक संख्या के रूप में दिखाया गया। सॉल्वर और EPANET फ़ाइलें इसे ऋणात्मक हेड हानि के रूप में रखती हैं।';
// The Full report puts every node and link in one table, where a node's Head column already sits, so a
// pump's column there says whose head it is. Elsewhere the pump's own row or tab says so, and lpn_result_pump_head is enough.
$ec_lang['lpn_report_pump_head']='पंप हेड';
$ec_lang['lpn_ts_add']='चयनित जोड़ें';
// Said out loud rather than ignored: a button that does nothing cannot be told from a broken one.
$ec_lang['lpn_ts_add_none']='जोड़ने के लिए कुछ नहीं मिला।';
$ec_lang['lpn_ts_clear']='सब हटाएँ';
$ec_lang['lpn_ts_chip_tip']='{id} को ग्राफ से हटाएँ';
$ec_lang['lpn_ts_none']='अभी ग्राफ़ बनाने के लिए कुछ नहीं है। मानचित्र पर तत्व चुनें और चयनित जोड़ें पर क्लिक करें।';
// The run belongs to EPANET alone, so this is also what a page whose engine is unreachable lands
// on; the status bar says why in that case, and lpn_time_no_period covers the project that has set
// no run time at all.
$ec_lang['lpn_ts_no_frames']='अभी तक कोई विस्तारित अवधि परिणाम नहीं है। सिमुलेशन चलाने के लिए Calculate दबाएँ।';
$ec_lang['lpn_ts_summary']='तत्व: {n}, रिपोर्टिंग समय: {steps}';
$ec_lang['lpn_ts_axis_time']='व्यतीत समय';
// EPANET's Frequency Plot (Task 600): one value over every junction or every pipe, at the time the
// map shows, against the percent of them less than it. "Percent less than" is EPANET's own axis
// title. {n} and {total} are counts, {time} an elapsed time; all substituted, never concatenated.
// The Junctions/Pipes choice reuses lpn_pane_tab_junctions and lpn_pane_tab_pipes.
$ec_lang['lpn_freq_menu']='आवृत्ति';
$ec_lang['lpn_freq_tip']='किसी गुण का आवृत्ति वितरण';
$ec_lang['lpn_freq_title']='मानों का वितरण';
$ec_lang['lpn_freq_none']='इस मान के लिए अभी तक कोई परिणाम नहीं है, इसलिए आलेखित करने के लिए कुछ नहीं है।';
$ec_lang['lpn_freq_summary']='आलेखित: {total} में से {n}';
$ec_lang['lpn_freq_summary_time']='आलेखित: {total} में से {n}, {time} पर';
$ec_lang['lpn_freq_axis_percent']='इससे कम प्रतिशत';
// EPANET's Contour Plot (Task 600), drawn as a layer under the map rather than in a window of its
// own, from the pipes outward. {n} and {p} are counts, {k} and {i} numbers, {u} a unit symbol, {m} a
// distance in metres; all substituted. lpn_contour_buffer_unit follows the Buffer number box.
// lpn_contour_consent_1..4 are the terrain question's four paragraphs, reworded for what the contour
// plot sends: tile numbers for the network's area, not each node's latitude and longitude.
$ec_lang['lpn_contour_menu']='कंटूर';
$ec_lang['lpn_contour_tip']='मानचित्र पर कंटूर प्लॉट दिखाएँ: नोड के रंग पाइपों के साथ और उनके दोनों ओर फैलते हैं, और कंटूर रेखाओं पर लेबल होते हैं। इसे समायोजित करने या बंद करने के लिए एक बॉक्स खुलता है।';
$ec_lang['lpn_contour_plot']='कंटूर प्लॉट';
$ec_lang['lpn_contour_show']='प्लॉट दिखाएँ';
$ec_lang['lpn_contour_fill']='भराव';
$ec_lang['lpn_contour_fill_tip']='चिकना एक श्रेणी से अगली श्रेणी तक रंगों को घुलाता है। पट्टियाँ रंग कुंजी की हर श्रेणी को एक समान रंग से भरती हैं।';
$ec_lang['lpn_contour_fill_smooth']='चिकना';
$ec_lang['lpn_contour_fill_bands']='पट्टियाँ';
$ec_lang['lpn_contour_opacity']='भराव की अपारदर्शिता';
$ec_lang['lpn_contour_lines']='कंटूर रेखाएँ';
$ec_lang['lpn_contour_interval']='अंतराल';
$ec_lang['lpn_contour_buffer']='बफ़र (× माध्य पाइप लंबाई)';
$ec_lang['lpn_contour_buffer_unit']='× पाइप की माध्यिका लंबाई';
$ec_lang['lpn_contour_buffer_tip']='रंग हर पाइप से कितनी दूर तक पहुँचता है, पाइप की माध्यिका लंबाई के गुणज के रूप में। बाहरी हिस्से में यह फीका पड़ता जाता है।';
$ec_lang['lpn_contour_few']='कंटूर बनाने के लिए नोड बहुत कम हैं।';
$ec_lang['lpn_contour_support']='कंटूर प्लॉट: {n} नोड, {p} पाइपों के साथ और उनके बगल में पाइप की माध्यिका लंबाई के {k} गुना तक अंतर्वेशित। पंपों, वाल्वों या बंद लिंकों के आर-पार कोई रंग नहीं।';
$ec_lang['lpn_contour_support_lines']='कंटूर रेखाएँ हर {i} {u} पर।';
$ec_lang['lpn_contour_too_many']='इस अंतराल पर कंटूर रेखाएँ बहुत अधिक हैं; उन्हें बनाने के लिए अंतराल बढ़ाएँ।';
$ec_lang['lpn_contour_dem']='नोडों के बीच की भूमि Mapbox DEM से';
$ec_lang['lpn_contour_dem_tip']='नोडों के बीच दाब अंतर्वेशित हेड घटा Mapbox DEM से मिली भूमि का स्तर हो जाता है, इसलिए जिस पहाड़ी पर नेटवर्क का कोई नोड नहीं है, वहाँ यह सबसे कम नोड दाब से भी नीचे जा सकता है। भूमि को कंटूर मानचित्र मानें, सर्वेक्षण नहीं।';
$ec_lang['lpn_contour_support_dem']='नोडों के बीच दाब अंतर्वेशित हेड घटा Mapbox DEM से मिली भूमि का स्तर है, जिसका नमूना लगभग हर {m} मी पर लिया गया है।';
$ec_lang['lpn_contour_dem_failed']='Mapbox DEM से भूमि नहीं पढ़ी जा सकी, इसलिए दाब केवल नोडों के बीच अंतर्वेशित किया गया है।';
$ec_lang['lpn_contour_consent_1']='भूमि के ऊपर दाब को आरेखित करने पर आपके नेटवर्क का क्षेत्र, Mapbox मानचित्र टाइल की संख्याओं के रूप में, api.mapbox.com को भेजा जाता है, ताकि वहाँ की भूमि का स्तर पढ़ा जा सके।';
$ec_lang['lpn_contour_consent_2']='यह आपके प्रोजेक्ट के पीछे दिखने वाले मानचित्र चित्रों से अलग सवाल है। वे चित्र केवल यह बताते हैं कि आप कहाँ देख रहे हैं। ये टाइलें बताती हैं कि आपका नेटवर्क कहाँ है। Mapbox को ये टाइल संख्याएँ और आपका IP पता मिलेगा। हम इसके अलावा कुछ नहीं भेजते: न नाम, न पाइप, न प्रोजेक्ट। हम इसका कोई रिकॉर्ड नहीं रखते, और इस डिवाइस पर इस सवाल के आपके उत्तर के सिवा कुछ भी संग्रहीत नहीं होता।';
$ec_lang['lpn_contour_consent_3']='क्या हम आपके नेटवर्क के क्षेत्र की टाइल संख्याएँ Mapbox को भेज सकते हैं?';
$ec_lang['lpn_contour_consent_4']='यदि आप मना करते हैं, तो इस पृष्ठ पर बाकी सब कुछ ठीक वैसे ही चलता रहेगा जैसे अभी चलता है, और कंटूर प्लॉट केवल नोडों के बीच बनाया जाएगा। हम हाँ को याद रखते हैं ताकि दोबारा पूछना न पड़े। ना बिल्कुल संग्रहीत नहीं की जाती।';
// EPANET's System Flow plot (Task 600). "System flow" is its Graph Selection name, "System flow
// balance" its window title, "Produced" and "Consumed" its series. The definition is its own code
// (Fgraph.pas GetSysFlow): junction and reservoir demands only, split by sign; tanks in neither.
// The axis reuses lpn_result_flow and lpn_ts_axis_time.
$ec_lang['lpn_sysflow_menu']='प्रवाह संतुलन';
$ec_lang['lpn_sysflow_tip']='विस्तारित अवधि सिमुलेशन के दौरान, उत्पादित कुल प्रवाह और उपभोग किए गए कुल प्रवाह को समय के विरुद्ध आलेखित करें। टैंक किसी भी कुल में शामिल नहीं हैं, इसलिए जहाँ दोनों रेखाएँ अलग होती हैं, वहाँ टैंक भर रहे हैं या खाली हो रहे हैं।';
$ec_lang['lpn_sysflow_title']='प्रवाह संतुलन';
$ec_lang['lpn_sysflow_produced']='उत्पादित';
$ec_lang['lpn_sysflow_produced_tip']='जलाशयों से और ऋणात्मक माँगों से नेटवर्क में आने वाला कुल प्रवाह।';
$ec_lang['lpn_sysflow_consumed']='उपभोग';
$ec_lang['lpn_sysflow_consumed_tip']='हर धनात्मक माँग का कुल योग: जंक्शनों पर नेटवर्क से निकाला गया पानी, और जलाशय में जाने वाला कोई भी प्रवाह।';
$ec_lang['lpn_view_units']='इकाइयाँ';
// Offered only when more than one file has unsaved changes, which is the only time it beats Save.
$ec_lang['lpn_file_saveall']='सभी सहेजें';
// {n} is a whole number. Assigned at creation as a real, renameable name -- and it is the LOWEST
// number not currently in use, so closing Project 2 makes the next new project Project 2 again. A
// counter that only ever went up would reach "Project 47" in an afternoon and read as a fault.
$ec_lang['lpn_project_numbered']='प्रोजेक्ट{n}';
$ec_lang['lpn_project_copy_suffix']='(प्रतिलिपि)';
$ec_lang['lpn_project_rename']='नाम बदलें';
// The File menu. "New" is the same act as the + tab, deliberately: one function, two doors.
$ec_lang['lpn_file_new']='नया प्रोजेक्ट…';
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
$ec_lang['lpn_new_coordsys']='निर्देशांक प्रणाली';
$ec_lang['lpn_new_coordsys_tip']='अपने नेटवर्क की निर्देशांक प्रणाली चुनें। इस चुनाव को बदलने का एकमात्र तरीका नए प्रोजेक्ट में "फ़ाइल, इस रूप में बदलें…" है, और वह रूपांतरण अनुमानित होता है।';
// **DELETED 2026-09-25: lpn_new_coordsys_geo / lpn_new_coordsys_geo_tip.** Don't expose the word
// "projection" (dev/session-handoff.md RULINGS); once reworded, both were the identical string
// lpn_convas_epsg / lpn_convas_epsg_tip already carries, so the radio reuses those keys rather than
// keeping a second copy that could drift from Convert as's own wording of the same thing.
$ec_lang['lpn_new_coordsys_local']='स्थानीय, योजनाबद्ध, या कस्टम';
$ec_lang['lpn_new_coordsys_local_tip']='भू-संदर्भित नहीं। अपनी खुद की पृष्ठभूमि छवि जोड़ें या कोई न जोड़ें।';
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
$ec_lang['lpn_crs_view']='मानचित्र दृश्य के अनुसार फ़िल्टर करें';
$ec_lang['lpn_crs_view_tip']='केवल वही निर्देशांक प्रणालियाँ दिखाएँ जो उस स्थान को कवर करती हैं जिसे मानचित्र देख रहा है। पूरी सूची पढ़ने के लिए इसे अचयनित करें।';
$ec_lang['lpn_crs_place']='स्थान नाम खोज';
$ec_lang['lpn_crs_place_tip']='खोजें OpenStreetMap की स्थान-नाम सेवा को भेजी जाती हैं, और पहली बार अनुमति माँगी जाती है। नया भौगोलिक प्रोजेक्ट भी यहाँ मिले स्थान से शुरू होता है।';
$ec_lang['lpn_crs_search']='खोजें';
$ec_lang['lpn_crs_name']='निर्देशांक प्रणाली नाम फ़िल्टर';
$ec_lang['lpn_crs_name_tip']='वह पाठ जो सूची को फ़िल्टर करता है: केवल वही निर्देशांक प्रणालियाँ दिखती हैं जिनके नाम या EPSG कोड में वह शामिल है।';
$ec_lang['lpn_crs_list_tip']='ऊपर के फ़िल्टर पर खरी उतरने वाली निर्देशांक प्रणालियाँ। एक चुनें, फिर ठीक है दबाएँ।';
// Said rather than left blank: a filter that is on and filtering nothing looks broken.
$ec_lang['lpn_crs_noview']='अभी तक किसी स्थान की खोज नहीं की गई है, इसलिए पूरी सूची दिखाई जा रही है। सूची को सीमित करने के लिए ऊपर किसी स्थान को खोजें या मानचित्र को ज़ूम करें।';
$ec_lang['lpn_crs_count']='{total} में से {n} निर्देशांक प्रणालियाँ सूचीबद्ध।';
// The same count when the list is filtered by the whole network's extent (File, Convert as, Tom
// 2026-09-26: "should automatically filter EPSG CRSes for the displayed area or network extents"),
// so the reader knows why the list is short. The Filter by map view box above still shows them all.
$ec_lang['lpn_crs_count_network']='{total} में से {n} निर्देशांक प्रणालियाँ इस नेटवर्क को कवर करती हैं।';
// Shown beside a coordinate system in the chooser, and beside the chosen one in the New project box,
// when this page has no transform for it. Short on purpose: it sits at the end of a register name
// that can already run to 50 characters.
$ec_lang['lpn_crs_unplaceable_mark']='(कोई मानचित्र नहीं)';
// Shown beside WGS 84 (EPSG:4326) in the chooser only (Task 775), never on the status strip.
$ec_lang['lpn_crs_suggested_mark']='(सुझाया गया)';
// The same fact in a sentence: when such a project is created, and when Go to or place name search
// is used on one. File, Convert as says it in its own words (lpn_convas_no_transform).
$ec_lang['lpn_crs_unplaceable']='{crs} उन कुछ सूचीबद्ध निर्देशांक प्रणालियों में से एक है जिनमें उपयोगी प्रक्षेपण जानकारी नहीं है। इसका अर्थ है कि विश्व मानचित्र, स्थान-नाम खोज, और DEM ऊँचाइयाँ काम नहीं करतीं। आपके निर्देशांक प्रभावित नहीं हैं।';
// What the status strip says when a project has no projection at all. The local grid is a plane the
// user declared the meaning of, and it sits nowhere on the Earth.
// **AND WHAT IT SAYS WHEN THE WORLD MAP IS ATTACHED BUT NAMES NO COORDINATE SYSTEM** (Tom,
// 2026-09-17). The custom georeference wizard defines a coordinate system of its own -- an anchor
// point, a scale and a turn -- and no register has a name or a number for it, so the strip says
// that it has one and that it is nobody's. Lower case: it is not a proper name.
$ec_lang['lpn_crs_unnamed']='अनाम';
$ec_lang['lpn_crs_none']='भू-संदर्भित नहीं';
// **THE ONE PLACE THIS PAGE NAMES A lat/lon PROJECT'S COORDINATE SYSTEM** (R-218/2026-09-25: Tom
// asked for WGS 84 (EPSG:4326) as an ordinary catalogue entry, so this now reads that entry
// (`crsDisplayName()` in js/looped-network.js) instead of carrying its own wording -- the register's
// own name for 4326 already says what R-218 needed said, and a second string that could drift from
// the catalogue's is one this page no longer needs.
// Edited by TGH 2026-09-07
// Task 584: the page-wide rule stated where it is decided. A new project gets the hard-coded
// defaults; a preference is a template FILE rather than an invisible saved setting.
// Edited by TGH 2026-09-07
$ec_lang['lpn_new_units_tip']='इकाइयाँ और अन्य सेटिंग्स हर प्रोजेक्ट के साथ सहेजी जाती हैं, इसलिए यह चुनाव केवल इसी प्रोजेक्ट पर लागू होता है और ब्राउज़र सेटिंग के रूप में नहीं सहेजा जाता। प्राथमिकताओं का पुनः उपयोग करने के लिए, खाली प्रोजेक्ट को टेम्पलेट के रूप में सहेजें और हर नया प्रोजेक्ट उसी से शुरू करें।';
// A worked example rather than an instruction, in the placeholder where an instruction would be
// read as the answer. Petaluma is the example js/lpn-search.js already uses.
$ec_lang['lpn_new_place_hint']='जयपुर, राजस्थान';
// The button that does the thing. "Create", not "OK": a dialog's OK says nothing about what is
// about to happen, and this one makes a project.
$ec_lang['lpn_new_create']='बनाएँ';
$ec_lang['lpn_file_open']='खोलें…';
$ec_lang['lpn_file_save']='सहेजें';
$ec_lang['lpn_file_saveas']='इस रूप में सहेजें…';
$ec_lang['lpn_file_revert']='सहेजा गया संस्करण फिर लोड करें';
// Recent files (Task 258). "Files", not "projects": a project you closed was discarded, but the file
// it was saved to is still on the disk, and that is what this list reopens.
$ec_lang['lpn_file_recent']='हाल की फ़ाइलें';
// Edited by TGH 2026-09-07
$ec_lang['lpn_recent_denied']='उस फ़ाइल को खोलने की अनुमति नहीं दी गई, इसलिए वह नहीं खोली गई।';
$ec_lang['lpn_recent_gone']='{file} नहीं खोली जा सकी। हो सकता है इसे स्थानांतरित, नाम-परिवर्तित, या हटा दिया गया हो, इसलिए इसे हाल की सूची से हटा दिया गया।';
// The tab strip. These are titles on small controls, so each has to stand alone with no sentence
// around it.
$ec_lang['lpn_tab_new']='नया प्रोजेक्ट';
$ec_lang['lpn_tab_all']='सभी प्रोजेक्ट';
$ec_lang['lpn_tab_menu']='प्रोजेक्ट मेनू';
$ec_lang['lpn_tab_duplicate']='डुप्लिकेट करें';
$ec_lang['lpn_tab_move_left']='बाईं ओर ले जाएँ';
$ec_lang['lpn_tab_move_right']='दाईं ओर ले जाएँ';
$ec_lang['lpn_tab_unsaved']='फ़ाइल में सहेजा नहीं गया';
$ec_lang['lpn_import_bad_file']='वह फ़ाइल इस पृष्ठ से सहेजे गए प्रोजेक्ट के रूप में नहीं पढ़ी जा सकी।';
$ec_lang['lpn_import_no_room']='इस प्रोजेक्ट को जोड़ने के लिए ब्राउज़र संग्रहण में पर्याप्त जगह नहीं है। किसी अनावश्यक प्रोजेक्ट को हटाएँ और फिर से प्रयास करें।';
// ---- EPANET .inp import (ROADMAP Task 196) ----
// The import REPORTS every difference between the file and what this page can hold, so each
// lpn_inp_drop_* key is one whole sentence naming one thing that changed and why. They are joined
// to a list of asset IDs at render time and to nothing else -- no key here is a fragment of
// another sentence, and none may become one.
// {file} is a file name; {nodes}, {links} and {units} are numbers and a unit name. Word order is
// the translator's to choose.
$ec_lang['lpn_dialog_ok']='ठीक है';
// **TASK 718** (Tom, 2026-09-25: *"We have three import items. It's probably time for an Import
// sub-menu."*). The three rows -- surveyed points, an EPANET file, and libraries -- now open as a
// fly-out off one row, the same submenu idiom Help > Toolbar already uses. Each row keeps its
// own existing key and tip; only this one row is new.
$ec_lang['lpn_file_import_menu']='आयात करें…';
$ec_lang['lpn_file_import_inp']='EPANET फ़ाइल…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_import_inp_tip']='EPANET फ़ाइल से नया प्रोजेक्ट बनाएँ, या प्रोजेक्ट खुला होने पर उसे फ़ाइल से अद्यतन करें। फ़ाइल या तो .inp निर्यात प्रारूप (पसंदीदा) या मूल .net प्रारूप (अंतिम उपाय) होती है। EPANET-MSX मॉडल भी खोलने के लिए, उसी समय उसकी .msx फ़ाइल चुनें।';
// The other direction (Task 281). A DOWNLOAD, so the word is Export rather than Save: this page
// keeps no handle on an `.inp` and never writes back to one.
// File > Export is a submenu (Tom, 2026-10-06), so its rows drop the verb the heading carries. The
// two keys above are what the rows were called before it.
$ec_lang['lpn_file_export_menu']='निर्यात…';
$ec_lang['lpn_file_export_item_inp']='EPANET फ़ाइल…';
$ec_lang['lpn_file_export_item_geojson']='GeoJSON फ़ाइल…';
$ec_lang['lpn_file_export_item_ods']='ODS फ़ाइल…';
$ec_lang['lpn_file_export_item_xlsx']='XLSX फ़ाइल…';
$ec_lang['lpn_file_export_item_csv']='CSV फ़ाइल…';
$ec_lang['lpn_file_export_tables_tip']='तालिकाओं को वैसे ही डाउनलोड करें जैसे तालिकाएँ फलक उन्हें दिखाता है, एक वर्कबुक में, जिसमें हर तालिका के लिए (और आपके चुने हर परिदृश्य के लिए) एक शीट हो, साथ ही हर उस लाइब्रेरी के लिए एक शीट जिसमें प्रविष्टियाँ हैं: पैटर्न, कर्व, पाइप प्रकार, फ़िटिंग, नियंत्रण और नियम। परिणाम केवल अंतिम बार गणना किए गए परिदृश्य के शामिल होते हैं।';
$ec_lang['lpn_file_export_csv_tip']='किसी तालिका को वैसे ही डाउनलोड करें जैसे तालिकाएँ फलक उसे दिखाता है। एक तालिका बिना लाइब्रेरी के एक CSV फ़ाइल के रूप में आती है। कई तालिकाएँ या परिदृश्य CSV फ़ाइलों की एक zip फ़ाइल के रूप में आते हैं, जिसमें हर उस लाइब्रेरी की एक फ़ाइल होती है जिसमें प्रविष्टियाँ हैं। परिणाम केवल अंतिम बार गणना किए गए परिदृश्य के शामिल होते हैं।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_export_inp_tip']='इस नेटवर्क को EPANET .inp फ़ाइल के रूप में डाउनलोड करें (यदि लागू हो तो उसकी छवि के साथ zip फ़ाइल में)। जो कुछ .inp प्रारूप में नहीं समा सकता, वह बाद में आपके लिए सूचीबद्ध किया जाता है।';
$ec_lang['lpn_status_inp_exported']='{file} निर्यात किया गया।';
$ec_lang['lpn_status_inp_exported_picture']='{zip} निर्यात किया गया, जिसमें EPANET फ़ाइल {file}, उसकी पृष्ठभूमि छवि {picture} और भू-संदर्भ फ़ाइल {world} हैं। तीनों को एक फ़ोल्डर में निकालें, फिर वहाँ .inp को EPANET में खोलें; छवि उसके साथ आती है।';
$ec_lang['lpn_status_inp_exported_no_picture']='{file} निर्यात किया गया। पृष्ठभूमि छवि सहेजी नहीं जा सकी, इसलिए .inp किसी का नाम नहीं देती; EPANET में उसे View > Backdrop > Load से जोड़ें।';
// {n} is a whole number. Said plainly rather than hidden: a file that quietly loses a pump curve is
// the failure this whole feature exists to prevent.
$ec_lang['lpn_inp_export_flat_customers_inactive']='इनमें से {n} ग्राहक ऐसे जंक्शन से जुड़े हैं जो इस परिदृश्य में निष्क्रिय है, इसलिए उनकी माँग फ़ाइल में नहीं है।';
$ec_lang['lpn_inp_export_flat_inactive_controls']='ये नियंत्रण और नियम ऐसे तत्व को संदर्भित करते हैं जो इस परिदृश्य में निष्क्रिय है, इसलिए वे फ़ाइल में नहीं हैं: {ids}';
$ec_lang['lpn_inp_export_differences']='{n} चीज़ें जो .inp प्रारूप में नहीं समा सकतीं।';
$ec_lang['lpn_inp_export_difference_one']='एक चीज़ जो .inp प्रारूप में नहीं समा सकती।';
$ec_lang['lpn_inp_export_refused']='यह प्रोजेक्ट EPANET फ़ाइल के रूप में नहीं लिखा जा सकता: {detail}';
// Task 772: File > Export DXF file. The model's data for AutoCAD and other CAD programs.
$ec_lang['lpn_file_export_item_dxf']='DXF फ़ाइल…';
$ec_lang['lpn_file_export_dxf_tip']='इस नेटवर्क को AutoCAD और अन्य CAD प्रोग्रामों के लिए डाउनलोड करें। नोड प्रतीक ब्लॉक के रूप में लिखे जाते हैं; पाइप, पंप और वाल्व पॉलीलाइन के रूप में लिखे जाते हैं; और हर तत्व अपनी ID और गुण मान, प्रोजेक्ट की इकाइयों में, ब्लॉक एट्रिब्यूट के रूप में रखता है।';
$ec_lang['lpn_dxf_export_no_utm']='DXF फ़ाइल नहीं लिखी गई: यह नेटवर्क उन अक्षांशों से बाहर है जिन्हें UTM कवर करता है (80° S से 84° N), और ड्रॉइंग बनाने के लिए समतल ग्रिड आवश्यक है।';
$ec_lang['lpn_dxf_export_refused']='DXF फ़ाइल नहीं लिखी गई: आवश्यक निर्देशांक रूपांतरण लोड नहीं हुआ। कनेक्शन जाँचें और फिर प्रयास करें।';
$ec_lang['lpn_dxf_export_failed']='DXF फ़ाइल नहीं लिखी गई: इस पृष्ठ में एक त्रुटि ने इसे रोक दिया ({error})।';
// The read-me written into the file as a block of attributes, on a layer that does not plot; the
// file writes it in capital letters. Each says what
// the coordinates are and claims no coordinate system the file does not have. {unit} is a length
// unit as written in English (ft, m), not translated; {crs} is a coordinate system name with its EPSG code.
$ec_lang['lpn_dxf_note_grid']='निर्देशांक: इस प्रोजेक्ट के X और Y, {unit} में। कोई निर्देशांक प्रणाली नहीं बताई गई है।';
$ec_lang['lpn_dxf_note_crs']='निर्देशांक: {crs}, ठीक वैसे जैसे यह प्रोजेक्ट उन्हें बताता है।';
$ec_lang['lpn_dxf_note_geo']='निर्देशांक: {crs}, मीटर में, अक्षांश और देशांतर नहीं। प्रोजेक्ट के अक्षांश और देशांतर उस ग्रिड में बदले गए थे।';
$ec_lang['lpn_dxf_exported_geo']='{file} निर्यात की गई। इसके निर्देशांक {crs} हैं, मीटर में, अक्षांश और देशांतर नहीं।';
// {prefix} is the layer-name prefix, C-WATR-MODL-; {example} is a whole layer name such as
// C-WATR-MODL-NODE-BASE.
$ec_lang['lpn_dxf_note_blocks']='लेयर के नाम {prefix}, तत्व कोड, एक हाइफ़न और ऑल्टरनेटिव से बने हैं, जैसे {example}। हर तत्व स्केल 1 पर डाला गया एक ब्लॉक है जिसके एट्रिब्यूट 1 इकाई ऊँचे हैं; पाठ की ऊँचाई तय करने के लिए ब्लॉकों को स्केल करें। हर एट्रिब्यूट दृश्यमान है; एक तत्व के एट्रिब्यूट उसके प्रतीक के बगल में एक स्तंभ में एक के ऊपर एक रखे जाते हैं।';
// {n} is a whole number; {max} is 2049. Each shortened value ends in three periods (...).
$ec_lang['lpn_dxf_note_shortened']='DXF फ़ाइल की अनुमत लंबाई ({max} वर्ण) से अधिक लंबे मान ({n})। हर एक को छोटा किया गया और वह तीन बिंदुओं पर समाप्त होता है।';
// {n} is a whole number; {tag} is an attribute tag in capitals, BASE_DEMAND in English.
$ec_lang['lpn_dxf_note_categories']='एक से अधिक माँग श्रेणी वाले जंक्शन ({n})। उनका {tag} एट्रिब्यूट सभी श्रेणियों की आधार माँगों का योग रखता है।';
// GeoJSON export (Task 728). The command is worded like Export EPANET file. Positions in a GeoJSON
// file are always longitude and latitude (RFC 7946), so a project with no place on the Earth is
// refused and told how to get one, never written with an invented coordinate system.
$ec_lang['lpn_file_export_geojson_tip']='इस नेटवर्क को QGIS, ArcGIS Pro और अन्य GIS प्रोग्राम के लिए GeoJSON फ़ाइल के रूप में डाउनलोड करें। जंक्शन, टैंक और जलाशय बिंदु हैं, और पाइप, पंप और वाल्व अपने वर्टेक्स का अनुसरण करने वाली रेखाएँ हैं। स्थिति अक्षांश और देशांतर में हैं। परिणाम केवल तभी शामिल होते हैं जब नेटवर्क हल किया जा चुका हो।';
// Workspace export and import (Tom, 2026-10-07). {file}, {n}, {r}, {u} and {version} are filled in by the page.
$ec_lang['lpn_file_export_item_workspace']='कार्यक्षेत्र…';
$ec_lang['lpn_file_export_workspace_tip']='एक छोटी फ़ाइल डाउनलोड करें जिसमें इस पृष्ठ का लेआउट हो: फलक, तालिका स्तंभ और बॉक्स कहाँ हैं, उनके आकार, और कौन से खुले, डॉक किए गए या छिपे हैं, साथ ही इस पृष्ठ के प्रदर्शन विकल्प, जैसे कौन से सहायता बुलबुले और होवर कार्ड दिखाए जाते हैं। आपके प्रोजेक्ट, प्रोजेक्ट सेटिंग्स और कुकीज़ (भाषा, सहमति, इकाइयाँ) इसमें नहीं हैं। इसे दूसरी स्क्रीन या ब्राउज़र पर फ़ाइल, आयात करें, कार्यक्षेत्र से लोड करें।';
$ec_lang['lpn_file_import_workspace']='कार्यक्षेत्र…';
$ec_lang['lpn_file_import_workspace_tip']='फ़ाइल, निर्यात, कार्यक्षेत्र से सहेजी गई कार्यक्षेत्र फ़ाइल लागू करें: फलक, तालिका स्तंभ और बॉक्स का लेआउट, और इस पृष्ठ के प्रदर्शन विकल्प, जैसे कौन से सहायता बुलबुले और होवर कार्ड दिखाए जाते हैं। आपके प्रोजेक्ट और कुकीज़ को छुआ नहीं जाता।';
$ec_lang['lpn_workspace_exported']='कार्यक्षेत्र {file} में सहेजा गया: {n} सेटिंग्स।';
$ec_lang['lpn_workspace_imported']='कार्यक्षेत्र {file} से लागू किया गया। लागू की गई सेटिंग्स: {n}। डिफ़ॉल्ट पर लौटाई गईं: {r}।';
$ec_lang['lpn_workspace_ignored']='पहचानी न जाने के कारण अनदेखी की गई प्रविष्टियाँ: {u}।';
$ec_lang['lpn_workspace_refused_unreadable']='इस फ़ाइल को कार्यक्षेत्र के रूप में पढ़ा नहीं जा सका, इसलिए कुछ नहीं बदला गया।';
$ec_lang['lpn_workspace_refused_format']='यह इस पृष्ठ द्वारा सहेजी गई कार्यक्षेत्र फ़ाइल नहीं है, इसलिए कुछ नहीं बदला गया।';
$ec_lang['lpn_workspace_refused_newer']='यह कार्यक्षेत्र फ़ाइल इस पृष्ठ के नए संस्करण द्वारा सहेजी गई थी (फ़ॉर्मैट {version}), इसलिए कुछ नहीं बदला गया।';
$ec_lang['lpn_workspace_confirm']='इस ब्राउज़र के कार्यक्षेत्र लेआउट को फ़ाइल वाले लेआउट से बदलें?';
$ec_lang['lpn_workspace_refused_storage']='ब्राउज़र संग्रहण भरा हुआ या अनुपलब्ध है, इसलिए कार्यक्षेत्र लागू नहीं किया गया।';
$ec_lang['lpn_geojson_refused_local']='GeoJSON फ़ाइल में केवल अक्षांश और देशांतर होते हैं, और यह प्रोजेक्ट स्थानीय ग्रिड पर बना है जिसकी पृथ्वी पर कोई जगह नहीं है। पहले इसे मानचित्र, विश्व मानचित्र, जोड़ें से भू-संदर्भित करें, फिर दोबारा निर्यात करें।';
$ec_lang['lpn_geojson_refused_range']='ये स्थितियाँ मान्य अक्षांश और देशांतर नहीं हैं: {detail}';
$ec_lang['lpn_geojson_refused_crs']='इस प्रोजेक्ट की निर्देशांक प्रणाली ({detail}) इस पेज को ज्ञात नहीं है, इसलिए इसकी स्थितियों को अक्षांश और देशांतर में नहीं बदला जा सकता। प्रोजेक्ट को इस पेज की ज्ञात प्रणाली में कॉपी करने के लिए इस रूप में बदलें… का उपयोग करें, फिर दोबारा निर्यात करें।';
$ec_lang['lpn_geojson_refused_empty']='निर्यात करने के लिए अभी कुछ नहीं है। पहले कोई नेटवर्क बनाएँ या खोलें।';
$ec_lang['lpn_geojson_results_in']='स्क्रीन पर दिख रहे परिणाम शामिल हैं।';
$ec_lang['lpn_geojson_results_out']='कोई परिणाम शामिल नहीं हैं, क्योंकि नेटवर्क हल नहीं किया गया है।';
$ec_lang['lpn_inp_bad_file']='वह फ़ाइल EPANET नेटवर्क फ़ाइल के रूप में नहीं पढ़ी जा सकी।';
// EPANET has two file formats. This one is about the BINARY .net that its Windows program saves;
// the way out named here always works, so keep the instruction in the message rather than leaving
// the reader to guess.
$ec_lang['lpn_net_bad_file']='यह EPANET की .net फ़ाइल जैसी लगती है, पर यह पृष्ठ इसे पढ़ नहीं सका। इसे EPANET में खोलें और वहाँ File, Export, Network कमांड से .inp फ़ाइल के रूप में सहेजें, फिर उसे आयात करें।';
$ec_lang['lpn_inp_report_heading']='{file} आयात किया गया';
$ec_lang['lpn_inp_report_counts']='{nodes} जंक्शन, जलाशय और टैंक, {links} पाइप, पंप और वाल्व, {units} में।';
$ec_lang['lpn_inp_report_clean']='फ़ाइल का सारा डेटा आयात किया गया। कुछ भी छोड़ा नहीं गया।';
$ec_lang['lpn_inp_report_label_anchor']='टेक्स्ट वैसे ही रखे गए हैं जैसे EPANET उन्हें रखता है, उनके ऊपरी बाएँ कोने से।';
// **R-219; Tom, 2026-09-24, answering R-190**: dropping the "These are already lat/lon" button in
// favor of typing 1 for Step 2's Ground distance field means both Import and Convert as have to say
// that door still exists. Shown for any file that lands as a plain XY drawing -- Feet, Meters, None
// or no [BACKDROP] line at all, never only "None" -- because none of those states a real coordinate
// system either. See showInpReport() in js/looped-network.js.
$ec_lang['lpn_inp_report_no_crs']='EPANET फ़ाइलों में कोई निर्देशांक प्रणाली नहीं होती, इसलिए यह फ़ाइल शुरू में भू-संदर्भित नहीं होगी। इसे विश्व मानचित्र पर रखने के लिए, Map, World map… का उपयोग करें। इसके निर्देशांक बदलने के लिए, File, Convert as… का उपयोग करें।';
$ec_lang['lpn_inp_backdrop_attach']='{file} संलग्न करें…';
$ec_lang['lpn_inp_backdrop_attach_tip']='वेब पृष्ठ किसी संबद्ध फ़ाइल को अपने आप नहीं खोल सकता। पृष्ठभूमि फ़ाइल चुनें ताकि उसे निर्दिष्ट रूप में रखा जा सके।';
$ec_lang['lpn_inp_backdrop_attached']='{file} संलग्न की गई, वहाँ रखी गई जहाँ फ़ाइल के अनुसार उसे होना चाहिए।';
$ec_lang['lpn_inp_backdrop_attached_other']='{picked} संलग्न की गई, वहाँ रखी गई जहाँ फ़ाइल के अनुसार उसे होना चाहिए। फ़ाइल में {file} नाम है, जो अलग नाम है।';
$ec_lang['lpn_inp_report_lead']='यह पृष्ठ EPANET की हर सुविधा का उपयोग नहीं करता, पर फ़ाइल का कोई डेटा त्यागा नहीं जाता। नीचे की सूची फ़ाइल का वह डेटा दिखाती है जो रखा गया है पर उपयोग नहीं हुआ, और आयात के दौरान किए गए कोई भी परिवर्तन:';
$ec_lang['lpn_inp_drop_headloss']='यह फ़ाइल Hazen-Williams सूत्र का उपयोग नहीं करती। यह पृष्ठ Hazen-Williams की गणना करता है, इसलिए पाइप की खुरदरापन संख्याएँ ठीक वैसी ही रखी गईं जैसी लिखी थीं, पर यहाँ के उत्तर EPANET के उत्तरों से मेल नहीं खाएँगे।';
$ec_lang['lpn_inp_drop_tank_curve']='ये टैंक सीधी दीवारों वाले नहीं हैं: फ़ाइल उनका आकार आयतन कर्व के रूप में देती है। कर्व लाइब्रेरी बॉक्स में रखा गया है, टैंक अब भी उसे संदर्भित करता है, और विस्तारित अवधि सिमुलेशन टैंक के भरने और खाली होने पर स्तर की गणना के लिए उसका उपयोग करता है। एकल-अवधि विश्लेषण अप्रभावित रहता है, क्योंकि जल सतह फ़ाइल में बताए गए स्तर पर है। फ़ाइल का व्यास कर्व के बगल में रखा जाता है और बिना कर्व वाले टैंक को बनाने और हल करने में उपयोग होता है।';
// Three outcomes a valve in a file can meet, one string each (Task 248 phase 2). Only the last is
// a loss; the first two are reported because the reader deserves to know what became of a valve
// their file states, not because anything was thrown away.
$ec_lang['lpn_inp_drop_tcv']='इन थ्रॉटल वाल्वों को फ़ाइल में बताई गई हानि के साथ थ्रॉटल वाल्व के रूप में आयात किया गया।';
$ec_lang['lpn_inp_drop_valve_active']='ये वाल्व दाब या प्रवाह नियंत्रित करते हैं, और हाइड्रॉलिक स्थितियों के साथ उनकी स्थिति बदलती है। इन्हें डेटा हानि के बिना आयात किया गया, और यह पृष्ठ इन्हें हल करता है।';
$ec_lang['lpn_inp_drop_valve']='ये वाल्व किसी कर्व या स्थिर दाब-पतन द्वारा वर्णित हैं, जिसे आयात के समय यह पृष्ठ नहीं रख सका। इन्हें खुले पाइपों के रूप में आयात किया गया, इसलिए नेटवर्क जुड़ा रहता है, पर उन स्थानों पर दाब और प्रवाह नियंत्रित नहीं होते।';
$ec_lang['lpn_inp_drop_cv']='EPANET में ये पाइप प्रवाह को केवल एक दिशा में जाने देते हैं (चेक वाल्व)। इन्हें सामान्य पाइप के रूप में आयात किया गया, इसलिए अब प्रवाह किसी भी दिशा में जा सकता है।';
$ec_lang['lpn_inp_drop_demands']='इन जंक्शनों में एक से अधिक माँग थीं। माँगों को जोड़कर इस पृष्ठ की एक ही माँग बना दिया गया।';
$ec_lang['lpn_inp_drop_patterns']='इस पृष्ठ ने माँग पैटर्न नहीं पढ़े, क्योंकि इसका वह भाग जो विस्तारित अवधि सिमुलेशन चलाता है, लोड नहीं हुआ। हर माँग फ़ाइल में लिखी संख्या ही है।';
$ec_lang['lpn_inp_drop_demand_pattern']='इन जंक्शनों की माँग रन के दौरान बदलती है। इनके पैटर्न पूरी तरह आयात किए गए, और दिखाई गई माँग घड़ी के समय का मान है।';
$ec_lang['lpn_inp_drop_emitters']='इन जंक्शनों में स्प्रिंकलर या रिसाव गुणांक है। इसे रखा गया है और हल किया जा रहा है, पर इसे देखने या बदलने के लिए इस पृष्ठ पर अभी कोई जगह नहीं है।';
$ec_lang['lpn_inp_drop_curve_long']='इस पंप कर्व में तीन से अधिक बिंदु थे। इसके सबसे निचले, मध्य और सबसे ऊँचे बिंदु रखे गए, क्योंकि यह पृष्ठ अधिकतम तीन बिंदुओं पर कर्व फ़िट करता है।';
$ec_lang['lpn_inp_drop_curve_missing']='यह पंप एक ऐसे कर्व को संदर्भित करता है जो फ़ाइल में नहीं है। पंप बिना किसी कर्व के आया, इसलिए यह कोई हेड नहीं जोड़ता।';
$ec_lang['lpn_inp_drop_head_pattern']='इन जलाशयों का हेड रन के दौरान बदलता है। इनके पैटर्न पूरी तरह आयात किए गए, और दिखाया गया जल स्तर घड़ी के समय का मान है।';
$ec_lang['lpn_inp_drop_pump_speed']='ये पंप उस गति से अलग गति पर चलते हैं जिस पर उनका कर्व मापा गया था, या रन के दौरान गति बदलते हैं। गति और उसका पैटर्न पूरी तरह आए, और जो हेड आप देख रहे हैं वह उसी क्षण का है जो घड़ी में दिख रहा है।';
$ec_lang['lpn_inp_drop_setting']='ये पाइप, पंप और वाल्व एक ऐसी सेटिंग रखते हैं जिसे यह पृष्ठ नहीं रख सकता। ये खुली अवस्था में आए।';
$ec_lang['lpn_inp_drop_rules']='इस फ़ाइल में नियम-आधारित नियंत्रण हैं। यह पृष्ठ उन्हें पढ़ता और लागू करता है। मॉडल रन करने पर नियम लागू होते हैं, और उनमें दिया हर स्तर, दाब और प्रवाह इस प्रोजेक्ट द्वारा दिखाई जाने वाली इकाइयों में बदला जाता है। किसी नियम को देखने या संपादित करने के लिए लाइब्रेरी के अंतर्गत नियम खोलें। नियम ठीक वैसे ही रखे जाते हैं जैसे फ़ाइल में बताए गए हैं और EPANET फ़ाइल सहेजने पर वापस लिखे जाते हैं।';
$ec_lang['lpn_inp_drop_eps']='यह फ़ाइल एक विस्तारित अवधि सिमुलेशन का वर्णन करती है। इस पृष्ठ का वह भाग जो विस्तारित अवधि सिमुलेशन चलाता है, लोड नहीं हुआ, इसलिए केवल आरंभिक स्थितियाँ ही आईं।';
$ec_lang['lpn_inp_drop_quality']='यह फ़ाइल जल गुणवत्ता का वर्णन करती है: पाइपों और टैंकों में प्रारंभिक सांद्रता और अभिक्रिया दरें। यह पृष्ठ इन मानों को पढ़ता और उपयोग करता है। सेटिंग्स, गणना, जल गुणवत्ता के अंतर्गत एक रसायन चुनें, फिर रन के दौरान पूरे नेटवर्क में सांद्रता की गणना के लिए मॉडल रन करें। पंक्तियाँ रखी जाती हैं, और यदि आप EPANET फ़ाइल सहेजते हैं तो वापस लिखी जाती हैं।';
$ec_lang['lpn_inp_drop_sources_mixing']='यह फ़ाइल बताती है कि नेटवर्क में रसायन कहाँ डाला जाता है और हर टैंक में पानी कैसे मिश्रित होता है। हर स्रोत उस नोड पर दिखाया जाता है जहाँ वह लागू है, और हर टैंक अपना मिश्रण मॉडल दिखाता है। नेटवर्क को कुल चलने के समय पर रन करने पर दोनों उपयोग होते हैं।';
$ec_lang['lpn_inp_drop_energy']='इस EPANET फ़ाइल में पंपिंग लागत मॉडलिंग डेटा शामिल है। यह पृष्ठ इसे पढ़ता और उपयोग करता है। EPANET इंजन से मॉडल रन करें, फिर यह देखने के लिए कि हर पंप कितनी देर चला, उसने कितनी शक्ति खींची, कितनी ऊर्जा उपयोग की और उसकी लागत क्या रही, Water, Reports, Pump energy खोलें। ये पंक्तियाँ रखी जाती हैं, और यदि आप EPANET फ़ाइल सहेजते हैं तो वापस लिखी जाती हैं।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_tags']='यह फ़ाइल कुछ जंक्शनों, पाइपों या अन्य तत्वों को टैग देती है। हर टैग आयात किया गया और अपने तत्व के गुणों में दिखता है, जहाँ उसे देखा या संपादित किया जा सकता है।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_report']='इस फ़ाइल में EPANET रिपोर्ट-प्रारूप सेटिंग्स हैं। रन रिपोर्ट रिपोर्ट, रन के अंतर्गत उपलब्ध है, पर यह इन सेटिंग्स द्वारा बताए गए प्रारूप के बजाय मानक EPANET प्रारूप का उपयोग करती है। पंक्तियाँ रखी जाती हैं और EPANET फ़ाइल सहेजने पर वापस लिखी जाती हैं।';
$ec_lang['lpn_inp_drop_sections']='इस फ़ाइल में एक ऐसा सेक्शन है जिसे यह पृष्ठ बिल्कुल भी नहीं पढ़ता। यहाँ उसका कोई उपयोग नहीं होता। इसे पूरा का पूरा रखा जाता है, और यदि आप EPANET फ़ाइल सहेजते हैं तो यह वापस लिखा जाता है।';
$ec_lang['lpn_inp_drop_comments']='इस फ़ाइल के पैटर्न में आई ये टिप्पणी पंक्तियाँ आयात नहीं की गईं, क्योंकि इस पृष्ठ में उन्हें रखने की कोई जगह नहीं है (उदाहरण के लिए, किसी एक पैटर्न की पंक्तियों के बीच की टिप्पणियाँ)। हर पैटर्न पूरी तरह आयात किया गया।';
$ec_lang['lpn_inp_drop_file_options']='यह फ़ाइल एक सहायक फ़ाइल का हवाला देती है: मैप, जिसमें निर्देशांक होते हैं, या हाइड्रॉलिक्स, जिसमें पहले से निकाली गई हाइड्रॉलिक्स होती है। यह पृष्ठ इनमें से कोई भी नहीं खोल सकता, इसलिए ये पंक्तियाँ जैसी हैं वैसी ही रखी जाती हैं और यदि आप EPANET फ़ाइल सहेजते हैं तो वापस लिखी जाती हैं।';
$ec_lang['lpn_inp_drop_other_options']='यह फ़ाइल ऐसे विकल्प बताती है जिन्हें यह पृष्ठ नहीं पढ़ता। यहाँ उनका कोई उपयोग नहीं होता। उन्हें रखा जाता है और यदि आप EPANET फ़ाइल सहेजते हैं तो वे वापस लिखे जाते हैं।';
$ec_lang['lpn_inp_drop_net_options']='यह EPANET .net फ़ाइल ऐसी सेटिंग्स बताती है जिनके लिए इस पृष्ठ पर कोई नियंत्रण नहीं है, इसलिए उनके मान यहाँ सूचीबद्ध किए गए हैं, स्थानांतरित नहीं किए गए। बाकी सब कुछ आ गया। यदि आपको इनकी ज़रूरत है, तो फ़ाइल को EPANET में खोलें और उसे .inp फ़ाइल के रूप में सहेजने के लिए File, Export, Network उपयोग करें, फिर उसे आयात करें।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_net_emergency']='यह EPANET .net फ़ाइल थी, जो EPANET का मूल प्रोजेक्ट प्रारूप है। इस प्रारूप का कोई प्रकाशित विनिर्देश नहीं है; यह पृष्ठ उदाहरण फ़ाइलों से अनुमानित प्रारूप का उपयोग करके इसे पढ़ता है, इसलिए इसे केवल तब उपयोग करें जब कोई .inp फ़ाइल उपलब्ध न हो। .inp फ़ाइल दस्तावेज़ीकृत प्रारूप है जिसे अन्य प्रोग्राम पढ़ते हैं: EPANET में एक लिखने के लिए File, Export, Network का उपयोग करें, और जब भी संभव हो उसी फ़ाइल को आयात करें।';
$ec_lang['lpn_inp_drop_backdrop']='यह फ़ाइल एक पृष्ठभूमि चित्र का नाम लेती है पर उसमें चित्र ही नहीं है। इसे स्वयं File, Background image, Add image से जोड़ें।';
$ec_lang['lpn_inp_drop_dangling']='ये पाइप एक ऐसे जंक्शन का नाम लेते हैं जो फ़ाइल में नहीं है, इसलिए ये छोड़ दिए गए।';
$ec_lang['lpn_inp_drop_units']='इस फ़ाइल में बताई गई प्रवाह इकाई इस पृष्ठ को ज्ञात नहीं है, इसलिए हर संख्या को गैलन प्रति मिनट मानकर पढ़ा गया। उत्तरों का उपयोग करने से पहले हर संख्या जाँच लें।';
$ec_lang['lpn_inp_drop_anchor_missing']='यह टेक्स्ट ऐसे जंक्शन, जलाशय या टैंक से जुड़ा था जो फ़ाइल में नहीं है। इसे फ़ाइल में बताई गई जगह पर मुक्त टेक्स्ट के रूप में आयात किया गया और यह किसी तत्व से जुड़ा नहीं है।';
$ec_lang['lpn_import_notes_heading']='यह प्रोजेक्ट एक EPANET फ़ाइल से पढ़ा गया था। उस फ़ाइल में जो कुछ है उसमें से कुछ रखा गया है पर इस पृष्ठ पर उपयोग नहीं होता।';
// {name} is a project name; word order is the translator's to choose. Says where the user landed,
// the same way lpn_status_deleted_opened does -- an opened file becomes a NEW project here, and
// that is the part a user cannot see for themselves.
$ec_lang['lpn_status_imported']='{name} फ़ाइल से खोला गया, और इसे इस ब्राउज़र में नए प्रोजेक्ट के रूप में जोड़ा गया।';
// Live file link (Task 195 Phase 2). Only reachable where the browser has the File System Access
// API -- Chromium today, not Firefox or Safari -- so a translator will not find these on every
// browser they test in. That is expected, not a bug.
// {file} is a file name and {name} a project name; word order is the translator's to choose.
$ec_lang['lpn_file_type_desc']='प्रोजेक्ट फ़ाइल';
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
$ec_lang['lpn_file_upload_explain']='यह ब्राउज़र किसी फ़ाइल से नहीं जुड़ सकता, इसलिए यहाँ फ़ाइल खोलना अपलोड है: प्रोजेक्ट इस ब्राउज़र में कॉपी किया जाता है, और बदलावों को फ़ाइल में वापस सहेजने का एकमात्र तरीका फ़ाइल, इस रूप में सहेजें से उसे अधिलेखित करना है।';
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
$ec_lang['lpn_file_saveas_tip_download']='ब्राउज़र की डाउनलोड सेटिंग्स का उपयोग करके सहेजें। यह ब्राउज़र किसी फ़ाइल से नहीं जुड़ सकता, इसलिए सहेजें अक्षम है और केवल इस रूप में सहेजें उपलब्ध है। यदि ब्राउज़र की सेटिंग "हर फ़ाइल के लिए पूछें कि कहाँ सहेजें" चालू है, तो मूल फ़ाइल चुनकर उसे अधिलेखित किया जा सकता है।';
$ec_lang['lpn_status_uploaded']='प्रोजेक्ट फ़ाइल अपलोड हुई। इससे कोई जुड़ाव बनाए नहीं रखा जा सकता, इसलिए इसमें वापस सहेजने का एकमात्र तरीका File, Save as का उपयोग करना है।';
$ec_lang['lpn_status_downloaded']='{file} डाउनलोड हुई। यह ब्राउज़र किसी फ़ाइल से नहीं जुड़ सकता, इसलिए यह प्रोजेक्ट "फ़ाइल में सहेजा नहीं गया" चिह्नित रहता है।';
$ec_lang['lpn_status_file_opened']='{file} खोली गई।';
$ec_lang['lpn_status_already_open']='वह फ़ाइल यहाँ पहले से ही {name} के रूप में खुली है, इसलिए दूसरी प्रतिलिपि खोलने के बजाय उसी पर स्विच कर दिया गया।';
$ec_lang['lpn_status_already_open_dirty']='वह फ़ाइल यहाँ पहले से ही {name} के रूप में खुली है, जिसमें ऐसे बदलाव हैं जो आपने अभी तक सहेजे नहीं हैं। दूसरी प्रतिलिपि खोलने के बजाय उसी पर स्विच कर दिया गया। यदि आप डिस्क वाला संस्करण चाहते हैं तो File, Revert का उपयोग करें।';
$ec_lang['lpn_status_saved']='{file} सहेजी गई।';
$ec_lang['lpn_status_reverted']='{file} डिस्क से फिर लोड की गई।';
// Nothing is written to a file except when the user asks (Task 211). Autosave to the file is gone on
// purpose: a program that writes your file behind your back takes away your right to walk away from
// a session. So these three carry the whole close/discard/revert conversation.
// {name} is a project name and {file} a file name; word order is the translator\'s to choose.
$ec_lang['lpn_close_save_confirm']='बंद करने से पहले क्या {name} में अपने बदलाव सहेज दिए जाएँ?';
// A browser project is in no file at all, so closing it really is the end of it. Said plainly rather
// than softened -- this is the one destructive act left on the page.
$ec_lang['lpn_close_browser_confirm']='{name} केवल इस ब्राउज़र में रखा गया है। यदि आप इसे फ़ाइल में सहेजे बिना बंद करते हैं, तो यह हमेशा के लिए खो जाएगा।';
$ec_lang['lpn_close_discard']='बिना सहेजे बंद करें';
$ec_lang['lpn_cancel']='रद्द करें';
$ec_lang['lpn_revert_confirm']='क्या आपके किए गए बदलावों को त्यागकर {file} को डिस्क से फिर लोड किया जाए?';
// A file project whose page has been reloaded. Browsers do not stay connected to a file across a
// page load, so the link is gone even though we still know the name. Says what to do, not just what
// happened.
$ec_lang['lpn_file_needs_reopen']='यह प्रोजेक्ट {file} से आया था, पर उस फ़ाइल से जुड़ाव खो गया है। जुड़ने के लिए फ़ाइल फिर से चुनें।';
// Says what is still safe before it says what failed: the reassurance is the part a worried user
// needs, and it is true -- the browser copy is written on every edit regardless.
$ec_lang['lpn_file_write_failed']='फ़ाइल में लिखा नहीं जा सका। हो सकता है इसे स्थानांतरित या नाम-परिवर्तित किया गया हो, या अनुमति वापस ले ली गई हो। आपका काम अभी भी इस ब्राउज़र में सहेजा हुआ है।';
$ec_lang['lpn_file_changed_elsewhere']='आपके इसे खोलने के बाद किसी अन्य उपयोगकर्ता ने इस फ़ाइल में सहेजा है, इसलिए अभी सहेजने से वह काम अधिलेखित हो जाएगा। अपने बदलाव अलग फ़ाइल में सहेजने के लिए फ़ाइल, इस रूप में सहेजें का उपयोग करें, या अपने बदलाव त्यागकर सहेजा हुआ संस्करण लोड करने के लिए फ़ाइल, सहेजा गया संस्करण फिर लोड करें का उपयोग करें।';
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
$ec_lang['lpn_lock_somebody']='कोई और';
// Opening a file somebody else has open is a CHOICE, not a surprise (Task 211). One question at the
// moment of opening, with both real answers on it -- the way every drawing and document program has
// always done it.
$ec_lang['lpn_lock_open_heading']='{name} ने यह फ़ाइल खोल रखी है।';
$ec_lang['lpn_lock_open_readonly']='केवल-पठन में खोलें';
// "Create a copy", not "my own copy" (Tom, 2026-08-04): two projects cannot share one name, and
// "my own copy" quietly promises a personal one of everything -- the proliferation this page keeps
// trying not to encourage. "Create a copy" says what happens and claims nothing.
$ec_lang['lpn_lock_break']='लॉक तोड़ें';
// **TASK 667(b): NOBODY IS ASKED FOR A NAME UNTIL A COLLEAGUE ACTUALLY WANTS THE FILE** (Tom,
// 2026-09-17). The page used to ask the FIRST user for initials the first time they saved, for a
// name nobody would ever read unless a colleague happened to collide with them -- and on a site
// with no login and no account, that reads as a registration. So the lock is taken anonymously and
// the four sentences below are what a second user gets instead: the ages, then the answers.
// **He conceded the trade rather than denying it** -- *"Of course saving initials with the lock is
// better. But asking user A for their initials the first time they save a file is a bit startling,
// not to mention easily confused with a login or account registration."* Asking up front is the
// REJECTED ALTERNATIVE, not an improvement waiting to be proposed.
$ec_lang['lpn_lock_open_inuse']='यह फ़ाइल उपयोग में प्रतीत होती है।';
$ec_lang['lpn_lock_open_care']='डेटा हानि से बचने के लिए, नीचे दिए गए विकल्पों में से सावधानी से चुनें।';
// THREE AGES, EACH ITS OWN SENTENCE, AND EACH SAID ONLY WHERE IT IS KNOWN. A dialog that decides
// whether somebody interrupts a colleague must never carry a number it had to invent: an age the
// server has no record of is simply not stated. `lpn_lock_age_inuse` is the server's own clock;
// the other two are the holder's, reported with every heartbeat.
$ec_lang['lpn_lock_age_inuse']='यह {x} से उपयोग में है।';
$ec_lang['lpn_lock_age_edited']='इसे अंतिम बार {x} पहले संपादित किया गया था।';
$ec_lang['lpn_lock_age_saved']='इसे अंतिम बार {x} पहले सहेजा गया था।';
$ec_lang['lpn_lock_age_never_saved']='इस फ़ाइल में अभी तक कुछ भी सहेजा नहीं गया है।';
$ec_lang['lpn_lock_age_unknown']='इसका कोई रिकॉर्ड नहीं है कि यह कितने समय से उपयोग में है, या इसे अंतिम बार कब सहेजा या संपादित किया गया था।';
// Four answers now, in Tom's own order, so the prose and the button row read the same way.
// **IN THE BUTTON ROW'S OWN ORDER** (2026-09-17): Ask, Open read-only, Break lock. The prose and
// the row have to read the same way down the page, or the sentence a person is reading is about
// a different button from the one their eye has landed on. Cancel is not described, because a
// Cancel that needed a sentence would not be a Cancel.
$ec_lang['lpn_lock_open_choices_ask']='"पूछें" जिसके पास भी यह फ़ाइल खुली है उसे बताता है कि आप इसे चाहते हैं, और इसके अलावा कुछ नहीं बदलता। "केवल-पठन में खोलें" आपको इसे देखने और अपनी इच्छानुसार कुछ भी बदलने देता है, बिना यहाँ सहेजने में सक्षम हुए। "उनका लॉक तोड़ें" आपको फ़ाइल के ऊपर सहेजने देता है; उनका बिना सहेजा काम नष्ट नहीं होता, लेकिन वे अब इसे यहाँ सहेज नहीं पाएँगे, और किसी को दोनों को हाथ से मिलाना पड़ सकता है।';
$ec_lang['lpn_lock_ask']='पूछें';
// Asked at the one moment the name is useful. Nothing is written to this computer for it; the lock
// broker keeps it in that file's lock record for the holder to read (Tom, 2026-09-29, correcting a
// prompt that said "stored only in this browser").
$ec_lang['lpn_lock_ask_prompt']='हम किसे अनुरोधकर्ता बताएँ? उदाहरण के लिए, अपने आद्याक्षर दर्ज करें। ये हमारे सर्वर पर इस फ़ाइल के लॉक के साथ, जिसके पास भी यह खुली है उसके लिए, रखे जाते हैं और 30 दिनों के भीतर हटा दिए जाते हैं।';
$ec_lang['lpn_lock_ask_sent']='हमने जिसके पास भी यह फ़ाइल खुली है उससे इसे बंद करने के लिए कहा है। यदि उनका पृष्ठ अभी भी खुला है, तो वे इसे एक मिनट के भीतर देख लेंगे। बाकी कुछ नहीं बदला है, और जब तक वे इसे बंद नहीं करते, फ़ाइल अभी भी उन्हीं की है।';
$ec_lang['lpn_lock_ask_failed']='आपका संदेश भेजा नहीं जा सका। या तो अभी किसी के पास यह फ़ाइल खुली नहीं है, या सर्वर तक नहीं पहुँचा जा सका।';
// **A CANCEL THAT LEAVES NO RESIDUE IS THE DEFECT** (ROADMAP Task 704, Ida's diagnosis). Backing
// out of the locked-file dialog used to say nothing at all, so a reader who pressed Cancel by
// reflex had no way to learn what had just been offered. It says what did not happen, and why.
$ec_lang['lpn_lock_open_cancelled']='वह फ़ाइल नहीं खोली गई, और यहाँ कुछ नहीं बदला। किसी और के पास अभी भी यह खुली है।';
// Task 747: a file copied outside this page keeps its original's document ID, and so its lock. Asked
// whenever this browser cannot guarantee it already knows the file (Tom, 2026-09-30). {date} is when
// the ID was minted, in the visitor's own regional date-time format.
$ec_lang['lpn_copy_title']='फ़ाइल को नई प्रति के रूप में चिह्नित करें?';
$ec_lang['lpn_copy_body']='इस फ़ाइल के अनुसार यह {date} को बनाई गई थी, और यह ब्राउज़र इसे पहचानता नहीं है। क्या यह मूल फ़ाइल है (वही लॉक रखें) या प्रति है (नया लॉक बनाएँ)?';
$ec_lang['lpn_copy_body_nodate']='यह ब्राउज़र इस फ़ाइल को पहचानता नहीं है। क्या यह मूल फ़ाइल है (वही लॉक रखें) या प्रति है (नया लॉक बनाएँ)?';
$ec_lang['lpn_copy_original']='मूल; वही लॉक रखें';
$ec_lang['lpn_copy_copy']='प्रति; नया लॉक बनाएँ';
// What "Original" does when the file's id is already open in a tab here with a different file:
// switch to the tab, without changing the tab's file.
$ec_lang['lpn_copy_kept_link']='{name} को मूल के रूप में खोला गया, जो नई जगह पर चली गई है। अब Save इसी फ़ाइल में लिखता है।';
// Tom, 2026-10-05: the copy is saved the moment it is chosen, so nobody has to remember to.
$ec_lang['lpn_copy_opened']='{file} को प्रति के रूप में खोला और सहेजा गया, एक नए लॉक के साथ।';
// Said only when that save did not happen (permission refused, file gone); the tab stays unsaved.
$ec_lang['lpn_copy_opened_unsaved']='{file} को प्रति के रूप में खोला गया, एक नए लॉक के साथ जो अगली फ़ाइल सहेजने पर सहेजा जाएगा।';
// The other end of the back channel, shown to the holder.
$ec_lang['lpn_lock_requested']='{name} इस फ़ाइल को संपादित करना चाहता है। जब आप तैयार हों, अपना काम सहेजें और इसे सौंपने के लिए File, Close project का उपयोग करें।';
$ec_lang['lpn_ago_seconds']='{n} सेकंड';
$ec_lang['lpn_ago_minutes']='{n} मिनट';
$ec_lang['lpn_ago_hours']='{n} घंटे';
$ec_lang['lpn_ago_days']='{n} दिन';
$ec_lang['lpn_ago_unknown']='अज्ञात समय';
// ---- The message log (ROADMAP Task 704) ----
// A notice is on screen for eight seconds and is then gone; these name the place it went. Kept in
// memory only, for as long as the page is open.
$ec_lang['lpn_msglog_name']='संदेश';
$ec_lang['lpn_msglog_heading']='हाल के संदेश';
$ec_lang['lpn_msglog_empty']='अभी तक कोई संदेश नहीं।';
// The wrapper around lpn_ago_seconds and its siblings, so a language can put the word for "ago"
// wherever its own grammar wants it.
$ec_lang['lpn_msglog_ago']='{x} पहले';
$ec_lang['lpn_msglog_note']='सबसे नए पहले। यह पृष्ठ खुले रहने के दौरान अंतिम {n} संदेश रखता है और उन्हें आपके कंप्यूटर पर संग्रहीत नहीं करता।';
// Read-only means read-only: it never turns itself back into an editable file while you are looking
// at it, and it never offers to save over the other person\'s file. It cannot -- their file has moved
// on since you opened it, so writing yours over it would destroy their work. What you CAN do is
// everything else, including changing the network and keeping it as a file of your own.
$ec_lang['lpn_lock_readonly_banner']='केवल-पठन: {name} ने यह फ़ाइल खोल रखी है। यहाँ कुछ भी बदला जा सकता है, पर सहेजा नहीं जा सकता। किसी अन्य फ़ाइल में सहेजने के लिए फ़ाइल, इस रूप में सहेजें का उपयोग करें।';
// Opening a file we could not lock is the moment of danger (Tom, 2026-08-03): from then on nothing
// stops a colleague editing the same file. Editing still works -- an unreachable server must never
// take the calculator away -- so this warns rather than blocks, and promises the follow-up that
// lpn_lock_restored keeps.
$ec_lang['lpn_lock_unavailable']='चेतावनी: इस प्रोजेक्ट पर लॉक जाँचने या बनाने के लिए सर्वर तक पहुँचा नहीं जा सका, इसलिए कोई अन्य उपयोगकर्ता उसी फ़ाइल को उसी समय संपादित कर सकता है। लॉकिंग फिर शुरू होने पर एक संदेश दिखता है।';
$ec_lang['lpn_lock_storage_error']='चेतावनी: यह साइट लॉक रिकॉर्ड सहेज नहीं सकती, इसलिए कोई अन्य उपयोगकर्ता उसी फ़ाइल को उसी समय संपादित कर सकता है। यह सर्वर कॉन्फ़िगरेशन की त्रुटि है जिसे इस पेज से ठीक नहीं किया जा सकता: लॉक फ़ोल्डर वेब सर्वर द्वारा लिखने योग्य नहीं है।';
$ec_lang['lpn_lock_full_error']='चेतावनी: इस साइट के पास लॉक रिकॉर्ड के लिए संग्रहण स्थान शेष नहीं है, इसलिए कोई अन्य उपयोगकर्ता उसी फ़ाइल को उसी समय संपादित कर सकता है। यह सर्वर कॉन्फ़िगरेशन की त्रुटि है जिसे इस पेज से ठीक नहीं किया जा सकता।';
$ec_lang['lpn_lock_not_asked']='इस प्रोजेक्ट के लिए लॉकिंग सक्रिय नहीं है, इसलिए कोई अन्य उपयोगकर्ता उसी फ़ाइल को उसी समय संपादित कर सकता है। इस प्रोजेक्ट का अभी कोई पहचानकर्ता नहीं है; फ़ाइल में सहेजने पर एक सौंपा जाता है।';
$ec_lang['lpn_lock_restored']='लॉकिंग बहाल हो गई है, और अब यह फ़ाइल सहेजी जा सकती है।';
$ec_lang['lpn_lock_dismiss']='यह संदेश छिपाएँ';
// Shown once per browser, before the first file picker opens. Three short paragraphs on purpose:
// this is the one place the whole file-and-lock idea is explained, and it has to survive translation
// into 26 languages, so it says one thing per sentence and avoids every word of jargon it can.
$ec_lang['lpn_file_training_1']='प्रोजेक्ट इस कंप्यूटर पर एक फ़ाइल में सहेजा जाएगा। यह केवल तभी सहेजा जाता है जब आप सहेजें, किसी अन्य समय नहीं।';
$ec_lang['lpn_file_training_2']='ताकि दो लोग कभी एक ही फ़ाइल को एक साथ संपादित न करें, यह साइट ध्यान रखती है कि उसे किसने खोल रखा है। यदि कोई उसे पहले से खोले हुए है, तो भी उसे देखने के लिए खोला जा सकता है, या रखने के लिए उसकी प्रति बनाई जा सकती है।';
// Said BEFORE it happens, because it is alarming and unexplained when it happens (Tom, 2026-08-04:
// "hawsedc.com will be able to edit ... is a canned browser warning whose confusing meaning we
// cannot fix"). He is right that we cannot fix it -- it is the browser asking, in the browser\'s
// own words, and there is no way to reword it, suppress it, or pre-approve it. What we CAN do is
// warn that it is coming and say it is normal, which is what this line is for.
$ec_lang['lpn_file_training_permission']='पहली बार सहेजते समय, ब्राउज़र पूछता है कि क्या यह साइट फ़ाइल को संपादित कर सकती है। यह अनुरोध ब्राउज़र से आता है, इस साइट से नहीं, और सहेजें द्वारा फ़ाइल में लिखने के लिए अनुमति आवश्यक है। यह आमतौर पर हर फ़ाइल के लिए केवल एक बार माँगी जाती है।';
// Corrected 2026-08-04: the old wording said anyone you SEND THE FILE TO can see this name, which is
// false -- the name is never written into the project file. It is held in this browser and on this
// site, and it is shown to whoever opens the SAME file. That is still public enough to be worth
// saying, so the warning stays and only the claim changes.
// Recovery when the linked file has moved, been renamed, or been deleted. The button does the
// finding; the message never tells someone to go hunting through a menu.
$ec_lang['lpn_file_relink']='फ़ाइल फिर से चुनें';
$ec_lang['lpn_file_reconnect']='इस फ़ाइल से फिर जुड़ें';
$ec_lang['lpn_file_reconnect_alert']='यह प्रोजेक्ट {file} से आया था। इसमें लिखने से पहले आपके ब्राउज़र को आपकी अनुमति फिर से चाहिए। नीचे फिर से जुड़ें।';
// Read-only means read-only, so Save as from a read-only project refuses the file it came from --
// the one file it must never write. handle.isSameEntry() is what makes this checkable at all.
$ec_lang['lpn_saveas_same_file']='यह वही फ़ाइल है जिसे किसी और ने खोल रखा है, इसलिए इस पर सहेजा नहीं जा सकता। कोई अलग फ़ाइल या अलग नाम चुनें।';
$ec_lang['lpn_saveas_overwrites_project']='उस फ़ाइल में पहले से एक अलग प्रोजेक्ट, {name}, है। यहाँ सहेजने से वह पूरी तरह बदल जाएगा। जारी रखें?';
$ec_lang['lpn_saveas_overwrites_newer']='आपके इसे आख़िरी बार देखने के बाद उस फ़ाइल में बदलाव हुआ है, इसलिए लगभग निश्चित रूप से किसी और ने इसमें सहेजा है। यहाँ सहेजने से उनका संस्करण आपके संस्करण से बदल जाएगा। जारी रखें?';
// The "Save to file every N seconds" setting and its 60-180 second range are GONE (Task 211). One
// number was doing three jobs -- the write interval, the lock heartbeat, and the how-long-until-a
// -colleague-may-take-over threshold -- so the range was protecting a coupling rather than the user.
// Nothing is written to a file on a timer any more, so there is no interval to set.
$ec_lang['lpn_prompt_project_name']='इस प्रोजेक्ट के लिए नाम';
// Closing the CURRENT project opens the most recently updated survivor, so a network the user did
// not ask for appears. Tom, 2026-07-31: do NOT warn beforehand -- say afterwards where you landed.
// (Task 211 renamed the act from Delete to Close: closing IS the removal, and there is no longer a
// separate Delete for it to be confused with.)
// {closed} and {opened} are project names; word order is the translator's to choose.
$ec_lang['lpn_status_closed_opened']='{closed} बंद की गई। अब {opened} दिखाई जा रही है।';
$ec_lang['lpn_status_closed_empty']='{closed} बंद की गई। एक नया खाली प्रोजेक्ट शुरू किया गया।';
$ec_lang['lpn_storage_full']='सहेजा नहीं गया। ब्राउज़र संग्रहण भरा हुआ है या उपलब्ध नहीं है, इसलिए यह टैब बंद करने पर आपके हाल के बदलाव खो जाएँगे।';
$ec_lang['lpn_storage_unreadable']='सहेजा नहीं गया। इस प्रोजेक्ट को ब्राउज़र संग्रहण से पढ़ा नहीं जा सका। इसकी सहेजी गई प्रति बिल्कुल वैसी ही छोड़ दी गई है और उसके ऊपर कुछ नहीं लिखा जाएगा, इसलिए इस टैब पर कुछ भी सहेजा नहीं जा रहा। काम जारी रखने के लिए कोई फ़ाइल खोलें या नया प्रोजेक्ट बनाएँ।';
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
$ec_lang['lpn_about_credits']='श्रेय';
$ec_lang['lpn_about_source']='स्रोत कोड';
$ec_lang['lpn_help_welcome']='स्वागत पृष्ठ';
$ec_lang['lpn_about_license']='GNU General Public License v3.0 या बाद के संस्करण के अंतर्गत लाइसेंस प्राप्त।';
$ec_lang['lpn_about_dedication']='आप हमेशा के लिए प्यार किए जाते हैं और संजोए जाते हैं, आपको डरने की कोई ज़रूरत नहीं, और आप सब कुछ बर्बाद नहीं कर रहे हैं।';
$ec_lang['lpn_notes_1_term']='इसे कैसे हल किया जाता है';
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
$ec_lang['lpn_notes_1_def']='डिफ़ॉल्ट रूप से नेटवर्क EPANET सॉल्वर से हल किया जाता है। कुल चलने का समय सेट होने पर, हर रिपोर्टिंग समय चरण क्रम से गणना किया जाता है: टैंक भरते और खाली होते हैं, माँगें अपने पैटर्न का अनुसरण करती हैं, और टूलबार रन को चलाकर दिखाता है। <strong>जहाँ संभव हो बिल्ट-इन सॉल्वर उपयोग करें</strong> टिक होने पर, एक क्षण का हल इसके बजाय बिल्ट-इन सॉल्वर से हल किया जा सकता है, पर विस्तारित अवधि सिमुलेशन हमेशा EPANET सॉल्वर से हल किया जाता है।';
$ec_lang['lpn_notes_2_term']='यह क्या नहीं करता';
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
$ec_lang['lpn_notes_2_def']='सर्ज और वाटर हैमर का मॉडल नहीं बनाया जाता: सभी परिणाम स्थिर या धीरे-धीरे बदलते प्रवाह के हैं, वाल्व के तेज़ी से बंद होने से पैदा हुई क्षणिक दाब तरंग के नहीं। <strong>जल आयु</strong>, स्रोत अनुरेखण, एक अभिक्रिया करने वाला रसायन और संलग्न EPANET-MSX फ़ाइल से बहु-प्रजाति जल गुणवत्ता का मॉडल बनाया जाता है।';
$ec_lang['lpn_notes_3_term']='प्रोजेक्ट सहेजना';
$ec_lang['lpn_notes_3_def']='हर प्रोजेक्ट एक टैब है, और हर टैब काम करते समय इस ब्राउज़र में सहेजा जाता है। ब्राउज़र का डेटा साफ़ करने से ये सभी मिट जाते हैं, इसलिए काम फ़ाइल में रखें: <strong>फ़ाइल</strong>, <strong>इस रूप में सहेजें</strong>। किसी टैब पर तारा का अर्थ है कि उसमें ऐसे बदलाव हैं जो किसी फ़ाइल में नहीं हैं, और उस टैब को बंद करने से पहले पूछा जाता है। जब तक <strong>सहेजें</strong> या <strong>इस रूप में सहेजें</strong> न चुना जाए, फ़ाइल में कभी कुछ नहीं लिखा जाता। कुछ ब्राउज़रों में एक प्रोजेक्ट उस फ़ाइल से जुड़ जाता है जिसमें वह सहेजा गया है, और उसके बाद <strong>फ़ाइल</strong>, <strong>सहेजें</strong> उसी फ़ाइल में वापस लिखता है; दूसरों में कोई जुड़ाव संभव नहीं है, इसलिए <strong>सहेजें</strong> अक्षम रहता है और केवल <strong>इस रूप में सहेजें</strong> उपलब्ध होता है। यह साइट ध्यान रखती है कि किसने प्रोजेक्ट फ़ाइल खोल रखी है, ताकि दो लोग एक-दूसरे के काम पर न लिखें। जिस फ़ाइल को कोई सहकर्मी पहले से खोले हुए है उसे खोलने पर <strong>पूछें</strong>, <strong>केवल-पठन में खोलें</strong> और <strong>लॉक तोड़ें</strong> के विकल्प मिलते हैं। यदि सर्वर तक पहुँचा न जा सके, तो एक चेतावनी बताती है कि कोई दूसरा उपयोगकर्ता उसी समय उसी फ़ाइल को संपादित कर सकता है।';
// Pump curve documentation (Tom, 2026-07-30: "How should we document the curve equations?").
// It lives in the Notes list, not in the pump popup: the popup is a small floating panel that has
// to stay readable on a phone, while the Notes section is already this page's documentation home,
// prints with the page, and is translated with everything else. **The popup no longer carries even
// a pointer to here** (Tom, 2026-09-06): it holds a curve REFERENCE and nothing else, and the
// Library's Curves section is where a curve is read and edited.
// H and Q are symbols -- keep them as they are in every language.
$ec_lang['lpn_notes_5_term']='पंप कर्व';
// Edited by TGH 2026-09-07
$ec_lang['lpn_notes_5_def']='पंप कर्व <strong>जल</strong>, <strong>लाइब्रेरी</strong> में <strong>पंप हेड</strong> कर्व के रूप में दर्ज किया जाता है, और पंप <strong>गुण</strong> में वह कर्व बताता है। दोनों सॉल्वर उसे वैसे ही पढ़ते हैं जैसे EPANET पढ़ता है। एक बिंदु EPANET का नियम उपयोग करता है: शून्य प्रवाह पर हेड दर्ज किए गए हेड का 1.33334 गुना है, और अधिकतम प्रवाह दर्ज किए गए प्रवाह का 2 गुना है। एक बिंदु का कर्व और शून्य प्रवाह से शुरू होने वाले तीन बिंदुओं का कर्व H = H₀ − aQ^b के रूप में फिट किए जाते हैं, जहाँ H पंप द्वारा जोड़ा गया हेड है और Q उसमें से गुज़रने वाला प्रवाह है, और <strong>समीकरण</strong> पंक्ति फिट दिखाती है। कोई भी अन्य कर्व (दो बिंदु, ऐसे तीन बिंदु जो शून्य प्रवाह से शुरू नहीं होते, या चार या अधिक बिंदु) अपने बिंदुओं के बीच सीधी रेखाओं के रूप में उपयोग किया जाता है, और पहली और अंतिम रेखाएँ कर्व के सिरों के आगे बढ़ाई जाती हैं। जिस पंप के लिए न कर्व बताया गया हो न शक्ति, वह कोई हेड नहीं जोड़ता। कर्व को वहाँ काटा नहीं जाता जहाँ हेड शून्य तक पहुँचता है, इसलिए कर्व जितना दे सके उससे अधिक प्रवाह ऋणात्मक हेड पैदा करता है। उपाय बड़ा पंप या छोटी माँग है, अलग कर्व नहीं।';
// WAS "Planned additions", NAMING THREE THINGS THAT NOW SHIP (scenarios, result tables, .inp
// export). A planned-additions list is stale the moment it is right, and it tells a returning
// user the tool is less capable than it is, so this slot now points at what is here instead.
// The invitation it used to carry lives in Help > Fix something.
$ec_lang['lpn_notes_6_term']='तालिका कॉलम सहायता';
// The Paste as new rows row (R-312) went with the command (Tom, 2026-12-21: one Paste, the ID decides).
// **GESTURE FIRST, THEN ACTION, SINCE 2026-10-06** (Ida, User guide): the cells were
// swapped in all 27 files, by script and unchanged, so this table reads in the same order as the
// key-then-action tables beside it (lpn_notes_7_def, lpn_hotkeys_map_def).
$ec_lang['lpn_notes_6_def']='<table class="lpn-notes-table"><tbody><tr><td>शीर्षक पर क्लिक करें</td><td>कॉलम चुनें</td></tr><tr><td>किसी अन्य शीर्षक पर Ctrl+click या Shift+click करें</td><td>कॉलम चयन जोड़ें या बढ़ाएँ</td></tr><tr><td>खींचें या राइट-क्लिक या ⋮ मेनू में <strong>कॉलम प्रबंधित करें…</strong> का उपयोग करें</td><td>चयनित कॉलम को स्थानांतरित करें (क्रम बदलें)</td></tr><tr><td>शीर्षक के ऊपरी कोने पर होवर करें, या किसी शीर्षक को चुनें या उसमें Tab करें</td><td>मेनू ⋮ और क्रमबद्ध तीर।</td></tr><tr><td>शीर्षक पर राइट-क्लिक करें या शीर्षक के ऊपरी दाएँ कोने में ⋮ मेनू</td><td>छिपाएँ, <strong>सभी दिखाएँ</strong>, या दृश्यता और क्रम प्रबंधित करें</td></tr><tr><td>शीर्षक के ऊपरी दाएँ कोने में तीर आइकन</td><td>कॉलम के अनुसार क्रमबद्ध करें</td></tr></tbody></table>';
$ec_lang['lpn_notes_7_term']='तालिका कीबोर्ड शॉर्टकट';
// Ctrl+Shift+V (Tom, 2026-12-21): Paste as new rows went with one Paste, the ID decides; Ctrl+Shift+V is plain text, the browser's own meaning.
$ec_lang['lpn_notes_7_def']='<table class="lpn-notes-table"><tbody><tr><td>Arrow keys</td><td>नेविगेट करें।</td></tr><tr><td>Tab, Enter</td><td>प्रविष्टि पूर्ण करें और एक सेल दाईं ओर (Tab) या नीचे (Enter) जाएँ।</td></tr><tr><td>Shift+Tab, Shift+Enter</td><td>एक सेल पीछे (Shift+Tab) या ऊपर (Shift+Enter) जाएँ।</td></tr><tr><td>Shift+arrow keys</td><td>चयन बढ़ाएँ।</td></tr><tr><td>Ctrl+C</td><td>चयन कॉपी करें।</td></tr><tr><td>Ctrl+D</td><td>चयन को उसकी शीर्ष पंक्ति से नीचे भरें।</td></tr><tr><td>Ctrl+Enter</td><td>चयन को सक्रिय सेल के मान से भरें।</td></tr><tr><td>Ctrl+A</td><td>पूरी तालिका चुनें।</td></tr><tr><td>Ctrl+Shift+V</td><td>सेल से शुरू करके, स्थिति के अनुसार, सादे पाठ के रूप में पेस्ट करें। यही एकमात्र पेस्ट है जो ID बदल सकता है।</td></tr><tr><td>Ctrl+Shift+PageDown, Ctrl+Shift+PageUp</td><td>अगले या पिछले टैब पर जाएँ, चाहे वह तालिका हो या ग्राफ़।</td></tr><tr><td><strong>Delete</strong></td><td>सक्रिय सेल साफ़ करें। चुनी हुई रेंज साफ़ करने के लिए राइट-क्लिक करें और <strong>हटाएँ</strong> चुनें।</td></tr><tr><td>F2</td><td>किसी सेल को संपादित करने के लिए खोलें।</td></tr><tr><td>Esc</td><td>संपादन <strong>रद्द करें</strong>।</td></tr></tbody></table>';
// COLOR BAND LIMITS ARE FROZEN, NOT LIVE (Task 448). Tom, 2026-08-19: *"colors are subconsciously
// expected to be stable through an animation... recomputing at each time step gives a wrong
// impression of the system. In this we are ratifying EPANET."* The mechanism is
// settings.colorFrozenBreaks in js/looped-network.js.
$ec_lang['lpn_notes_color_term']='रंग बैंड सीमाएँ वही रहती हैं';
$ec_lang['lpn_notes_color_def']='<strong>रंग बैंड सीमाएँ</strong> तब तय होती हैं जब कोई डेटा वर्गीकरण विधि चुनी जाती है। वे हर समय-चरण पर फिर से तय नहीं होतीं, क्योंकि इससे रंगों का अर्थ हर चरण पर नया हो जाता, जो किसी प्रणाली को देखने-समझने में मददगार नहीं है। परिदृश्य आधार की सीमाएँ दिखाता है। EPANET भी इसी तरह काम करता है। नई सीमाएँ पाने के लिए, फिर से कोई विधि चुनें या सीमाएँ दर्ज करें।';
$ec_lang['lpn_notes_engine_term']='यह पृष्ठ कौन-सा EPANET चलाता है';
$ec_lang['lpn_notes_engine_def']='इस पृष्ठ पर EPANET सॉल्वर OWA-EPANET 2.3.5 है, जो 20 फ़रवरी 2025 को जारी हुआ। EPANET को Open Water Analytics द्वारा विकसित किया गया है, जो संयुक्त राज्य अमेरिका के पर्यावरण संरक्षण एजेंसी के साथ काम करने वाला एक समुदाय है, जिसने दिसंबर 2019 में संस्करण 2.2.0 जारी किया था। रन रिपोर्ट इसे 2.3.05 कहती है क्योंकि इंजन अंतिम संख्या को दो अंकों में लिखता है। यह इस पृष्ठ तक Luke Butler के epanet-js 0.9.0 के ज़रिए, MIT लाइसेंस के तहत पहुँचता है, और यह आपके ब्राउज़र के भीतर चलता है: आपका नेटवर्क हल करने के लिए कभी कहीं नहीं भेजा जाता।';
// The Notes example (Task 785). Held by dev/lpn-spike/user-guide-notes-harness.js.
$ec_lang['lpn_guide_nt_example_term']='Net1 पर उदाहरण: कर्व के पार जाता पंप';
$ec_lang['lpn_guide_nt_example_def']='Net1 उदाहरण खोलें और <strong>जल</strong>, <strong>लाइब्रेरी</strong> चुनें। कर्व 1, पंप 9 के लिए पंप कर्व, में एक बिंदु है, 250 ft पर 1500 gpm। शून्य प्रवाह पर हेड 333.3 ft है और सबसे अधिक प्रवाह 3000 gpm है। 3500 gpm पर, जो कर्व के अंत से आगे है, कर्व −120.4 ft का हेड देता है। EPANET सॉल्वर वही हेड बताता है, यानी पंप के आर-पार 120.4 ft की हानि, और चेतावनी देता है कि पंप पर्याप्त प्रवाह या हेड नहीं दे सकते।';
// The user manual's own entry (Task 785). Held by dev/lpn-spike/user-guide-own-harness.js.
$ec_lang['lpn_guide_own_example_def']='<p>Net1 उदाहरण खोलें, Ctrl+K दबाएँ, और क्रांतिकता टाइप करें। मेनू <strong>जल</strong>, <strong>विश्लेषण</strong> के अंतर्गत <strong>क्रांतिकता विश्लेषण…</strong> पंक्ति दिखाता है। बॉक्स वे प्रविष्टियाँ दिखाता है जिनमें यह आता है, जिनमें <strong>खोजें और बदलें</strong>, <strong>फायर फ्लो विश्लेषण</strong>, और <strong>क्रांतिकता विश्लेषण</strong>, और यह प्रविष्टि शामिल हैं। पंक्ति को चुनने से दिखता है कि <strong>क्रांतिकता विश्लेषण…</strong> <strong>विश्लेषण</strong> मेनू में कहाँ है, और वह उसे चलाता नहीं।</p>';
$ec_lang['lpn_id_invalid']='बिना स्पेस और बिना उद्धरण चिह्नों वाला ID दर्ज करें।';
$ec_lang['lpn_id_taken']='वह ID पहले से उपयोग में है।';
$ec_lang['lpn_diag_no_fixed_head']='एक जलाशय या टैंक जोड़ें। हल करने से पहले नेटवर्क को कम से कम एक ज्ञात जल-स्तर चाहिए।';
$ec_lang['lpn_diag_dangling_link']='एक पाइप या पंप ऐसे नोड से जुड़ा है जो अब मौजूद नहीं है:';
$ec_lang['lpn_diag_unreachable']='इन नोड्स से किसी जलाशय या टैंक तक कोई पथ नहीं है:';
// Tom, 2026-10-09: a node nothing connects to a source is left out of the run, not refused. The
// ids stand in the status bar until the network changes. Said in EPANET's own terms (junction,
// reservoir, tank) and never as an error, because the run happened.
$ec_lang['lpn_omitted_note']='इस रन से छोड़े गए, क्योंकि इनसे किसी जलाशय या टैंक तक कोई पथ नहीं जाता: {ids}';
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
$ec_lang['lpn_engine_fetching']='EPANET सॉल्वर लाया जा रहा है। यह एक बार डाउनलोड होता है और फिर इस डिवाइस पर रखा जाता है, ताकि बाद में यह ऑफ़लाइन भी काम करे।';
$ec_lang['lpn_engine_ready']='EPANET सॉल्वर अब इस डिवाइस पर है, और ऑफ़लाइन काम करता है।';
$ec_lang['lpn_engine_unavailable']='EPANET सॉल्वर डाउनलोड नहीं हो सका, जो इस नेटवर्क को हल करने के लिए आवश्यक है। इंटरनेट से एक बार जुड़ने के बाद सॉल्वर इस डिवाइस पर संग्रहीत हो जाता है।';
// The cause-specific sibling: {reason} is lpn_time_engine_fetch_failed (only a download can reach this notice).
// Offline keeps the sentence above. {wrong} in lpn_time_engine_run_failed is filled with lpn_wrong_btn.
$ec_lang['lpn_engine_unavailable_why']='EPANET सॉल्वर के बिना यह नेटवर्क हल नहीं किया जा सकता। {reason}';
$ec_lang['lpn_engine_needed_loading']='आपके बनाते समय EPANET सॉल्वर लोड हो रहा है। पूरी तरह लोड होने पर परिणाम उपलब्ध होंगे।';
// **THE WAIT, SAID OUT LOUD, WITH A NUMBER ON IT** (ROADMAP Task 608). The first sentence is Tom's
// own, 2026-09-08, and "Continue working" is the half that matters: it says the page is not frozen.
// The other two are the progress readout, which is a whole sentence of its own so a language can
// put the number where it belongs. There is no invented percentage: where the transfer does not
// state a total, the kilobytes are reported instead and the reader is told why.
// The bar under that sentence is named for a screen reader, which cannot see it fill.
$ec_lang['lpn_engine_bar_label']='सॉल्वर लोडिंग प्रगति';
$ec_lang['lpn_engine_wait']='सॉल्वर लोड हो रहा है। परिणाम थोड़ी देर के लिए विलंबित हैं। काम जारी रखें।';
$ec_lang['lpn_engine_wait_pct']='सॉल्वर {percent}% लोड हुआ।';
$ec_lang['lpn_engine_wait_bytes']='सॉल्वर अब तक {kb} KB लोड हुआ। कुल उपलब्ध नहीं है, इसलिए पूर्णता का प्रतिशत अज्ञात है।';
$ec_lang['lpn_engine_needed_failed']='EPANET सॉल्वर अभी तक लोड नहीं हुआ है, लोड नहीं हो सकता, और यह नेटवर्क केवल इसी से हल किया जा सकता है। जब आप इंटरनेट से जुड़े होंगे, तब यह लोड होगा।';
$ec_lang['lpn_engine_needed_failed_why']='इस नेटवर्क को केवल EPANET सॉल्वर हल कर सकता है। {reason}';
$ec_lang['lpn_diag_valve_on_fixed_head']='ये वाल्व सीधे किसी जलाशय या टैंक से जुड़े हैं, जो उस नोड पर हाइड्रॉलिक ग्रेड को स्थिर कर देता है, इसलिए वाल्व के नियंत्रित करने के लिए कुछ नहीं बचता। वाल्व और जलाशय या टैंक के बीच एक छोटा पाइप लगाएँ:';
$ec_lang['lpn_diag_not_converged']='कोई हल नहीं मिला। ऐसे मान जाँचें जो वास्तविक जीवन में असंभव हों, जैसे शून्य व्यास।';
// **THE NUMBERS ARE DRAWN AND MARKED, NOT THROWN AWAY** (ROADMAP Task 565). A solve that did not
// converge still produced the last iterate, and that is every number this page has -- refusing to
// draw it leaves nothing on screen and tells the user less, not more. So it is drawn and the status
// bar leads with this. `lpn_diag_not_converged` above is still the message for a solve that gave us
// nothing at all; these are for one that gave us something we do not vouch for.
// "Converge" is the profession's word and EPANET's own, and is deliberately not simplified.
$ec_lang['lpn_diag_not_converged_drawn']='हल अभिसरित नहीं हुआ। ये संख्याएँ अंतिम पुनरावृत्ति की हैं, कोई उत्तर नहीं। इनका उपयोग न करें।';
$ec_lang['lpn_diag_not_converged_trials']='यह {iterations} पुनरावृत्तियों के बाद रुक गया।';
// Both numbers are EPANET's own, read back from the engine after the run. The accuracy is the one
// the engine actually used, which is not always the one the project asked for.
$ec_lang['lpn_diag_not_converged_error']='यह {iterations} पुनरावृत्तियों के बाद {error} की सापेक्ष त्रुटि पर रुक गया, जो {accuracy} की सटीकता सेटिंग तक नहीं पहुँच सकी।';
$ec_lang['lpn_field_roughness']='खुरदरापन';
// Which coefficient this is was invisible: assembleModel() hardcodes Hazen-Williams, so a user
// typing a Manning n of 0.013 into it got nonsense with no warning. Revisit when a friction-method
// selector lands (see numberFieldPlain()'s own note).
$ec_lang['lpn_field_roughness_tip']='Hazen-Williams C। संख्या जितनी अधिक, पाइप उतना ही चिकना: नए प्लास्टिक के लिए लगभग 150, नए स्टील या लोहे के लिए 130, और पुराने पाइप के लिए 100।';
$ec_lang['lpn_field_length']='लंबाई';
// Task 643 (Tom, 2026-10-14): an Auto length is the slope distance. No claim about accuracy (Task 641).
$ec_lang['lpn_field_length_slope_tip']='पाइप की लंबाई। जब स्वचालित चुना हुआ हो, तो लंबाई ढलान के अनुदिश मापी जाती है: खींची गई लंबाई और दोनों सिरों के नोड के बीच के स्तर-अंतर को मिलाकर।';
$ec_lang['lpn_field_from']='से';
$ec_lang['lpn_field_to']='तक';
// Tom, 2026-10-09: From and To are editable text. Said in the box a refused ID is said in.
$ec_lang['lpn_link_end_unknown']='किसी नोड की ID {id} नहीं है।';
$ec_lang['lpn_link_end_same']='से और तक अलग-अलग नोड होने चाहिए।';
// Tom, 2026-10-09: "Break link for node?", adapted to name the pipe. The two answers are Yes and No
// because No is not a cancel: it places the node where it was pressed, joined to nothing.
$ec_lang['lpn_split_pipe_ask']='पाइप {id} को इस नोड पर विभाजित करें?';
// Object snap (Task 782). The tip beside the snap glyph on a pipe vertex: "Pipe 10, vertex 2". A node
// or a pipe is named by its type word and ID alone.
$ec_lang['lpn_snap_vertex']='{link}, वर्टेक्स {n}';
// A tank, reservoir or junction snapped onto a node of another type is placed at exactly that
// position. Two nodes at one point are legal in EPANET, and the map cannot show that they are separate.
$ec_lang['lpn_snap_node_on_node']='{new} को {target} के स्थान पर रखा गया। दोनों नोड जुड़े हुए नहीं हैं।';
// The same, for a node DRAGGED onto another node.
$ec_lang['lpn_snap_moved_on_node']='{moved} को {target} के स्थान पर ले जाया गया। दोनों नोड जुड़े हुए नहीं हैं।';
// The Shape (Task 779): map annotation, a point, a polyline or a polygon. Tom, 2026-10-06: "Either
// way, we call it a 'Shape'". The tip beside the snap glyph on a Shape point: "Shape S1, point 2".
$ec_lang['lpn_snap_shape_point']='{shape}, बिंदु {n}';
// Plain-text wording of the concept mphl_total_junction_k/mphl_junction_loss already own (their
// values carry k<sub>m</sub> markup, incompatible with this popup's textContent-only fields) --
// Tom, 2026-07-30, "default to 2" matches mphl_total_junction_k_tip's own stated default exactly.
// ---- Valve fields (Task 248 phase 2) ----
// THE SETTING IS A DIFFERENT QUANTITY FOR EACH TYPE, which is why there are three labels here and
// not one "Setting". A pressure, a flow and a bare loss coefficient are not the same number in
// different units, and one shared label would have to be vague enough to cover all three.
$ec_lang['lpn_field_valve_type']='वाल्व प्रकार';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_type_tip']='वाल्व का प्रकार। थ्रॉटल वाल्व (TCV) एक स्थिर हानि लगाता है। PRV, PSV और FCV एक दाब या प्रवाह बनाए रखते हैं, और हाइड्रॉलिक स्थितियाँ बदलने पर पूरी तरह खुलते हैं, बंद होते हैं या आंशिक रूप से बंद होते हैं। PBV एक स्थिर दाब हटाता है, और GPV हेड हानि कर्व का अनुसरण करता है। प्रकार अलग-अलग हाइड्रॉलिक गुण नियंत्रित करते हैं, इसलिए प्रकार बदलने पर सेटिंग खो सकती है।';
// THE ENGLISH IS ELLIPTICAL ON PURPOSE -- the noun "valve" is dropped because the dropdown above
// already says "Valve type" -- so a translator meets a bare modifier with no head noun, and
// "throttle" alone pulls hard toward a car accelerator. Each _syn supplies the noun plus alternates
// (Wave 0, sprint 316; wording approved by Tom 2026-08-14, who rejected "pressure holding" for PSV).
$ec_lang['lpn_valve_type_tcv']='थ्रॉटल (TCV)';
$ec_lang['lpn_valve_type_prv']='दाब-न्यूनीकरण (PRV)';
$ec_lang['lpn_valve_type_psv']='दाब-अनुरक्षण (PSV)';
$ec_lang['lpn_valve_type_fcv']='प्रवाह नियंत्रण (FCV)';
// The two EPANET valve types this page used to substitute with an open pipe (Task 248, 2026-08-17).
// Both keep EPANET's own name and initials, for the same reason the four above do: an engineer who
// knows the model knows these letters, and a name of our own invention would make them look up ours.
$ec_lang['lpn_valve_type_pbv']='दाब-विच्छेदक (PBV)';
$ec_lang['lpn_valve_type_gpv']='सामान्य प्रयोजन (GPV)';
$ec_lang['lpn_field_valve_setting_drop']='दाब गिरावट';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_drop_tip']='वह दाब जो वाल्व हटाता है। दाब-विच्छेदक वाल्व हमेशा ठीक इतना ही दाब हटाता है, चाहे जल किसी भी दिशा में बह रहा हो। यह वाल्व के आर-पार एक गिरावट है, बनाए रखने वाला दाब नहीं।';
$ec_lang['lpn_inp_drop_gpv_curve']='यह वाल्व ऐसे हेड हानि कर्व को संदर्भित करता है जो फ़ाइल में नहीं है। वाल्व को बिना कर्व के आयात किया गया, इसलिए जब तक कर्व चुना नहीं जाता यह पूरी तरह खुला रहता है।';
$ec_lang['lpn_gpv_curve_source']='वाल्व हेड हानि कर्व';
// Edited by TGH 2026-09-07
$ec_lang['lpn_gpv_curve_source_tip']='लाइब्रेरी बॉक्स में वह कर्व जो हर प्रवाह पर इस वाल्व से हेड हानि देता है। कई वाल्व एक ही कर्व का उपयोग कर सकते हैं, और वहाँ उसे संपादित करने से वे सभी बदल जाते हैं।';
$ec_lang['lpn_field_valve_setting_pressure']='दाब सेटिंग';
$ec_lang['lpn_field_valve_setting_pressure_tip']='दाब-न्यूनीकरण वाल्व अपने अनुप्रवाह पक्ष के दाब को इस मान पर या इससे कम रखता है। दाब-अनुरक्षण वाल्व अपने ऊर्ध्वप्रवाह पक्ष के दाब को इस मान पर या इससे अधिक रखता है।';
$ec_lang['lpn_field_valve_setting_flow']='प्रवाह सेटिंग';
$ec_lang['lpn_field_valve_setting_flow_tip']='वाल्व से अधिकतम प्रवाह। जब प्रवाह इस मान से कम हो, तो वाल्व पूरी तरह खुला रहता है और कोई हानि नहीं जोड़ता।';
$ec_lang['lpn_field_valve_setting']='सेटिंग';
$ec_lang['lpn_field_valve_setting_loss']='हानि गुणांक';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_loss_tip']='थ्रॉटल वाल्व द्वारा हटाया गया हेड, वेग हेड के गुणज के रूप में। पूरी तरह खुले वाल्व के लिए 0 उपयोग करें। यही एक मान थ्रॉटल वाल्व की पूरी हानि है।';
$ec_lang['lpn_field_valve_diameter_tip']='वाल्व के द्वार का व्यास। वाल्व से वेग की गणना इसी व्यास से की जाती है, और हानि उसी वेग से।';
$ec_lang['lpn_field_valve_km_tip']='वाल्व सेटिंग से होने वाली किसी भी हानि के अतिरिक्त, वाल्व पूरी तरह खुला होने पर वाल्व बॉडी से हानि। इसे वेग हेड के गुणज के रूप में व्यक्त किया जाता है। इसे अनदेखा करने के लिए 0 उपयोग करें।';
$ec_lang['lpn_field_km']='स्थानीय (लघु) हानि गुणांक, k';
// Short form of the same concept, for the two NARROW uses: the Labels checkbox list and the on-map
// legend beside it. Per CLAUDE.md's rule that a shared label must fit its narrowest use, these get
// their own key rather than being asked to carry the full popup-field wording -- an on-map legend
// entry reading "Minor (local) loss coefficient, km" would set the width of the whole legend box.
$ec_lang['lpn_field_km_short']='स्थानीय हानि, k';
// **A PUMP NAMES A CURVE IN THE LIBRARY** (Task 586, Tom: *"move all pump curve data to the Library
// under curves and leave only curve references in the pump properties"*). `lpn_pump_curve_own` and
// `lpn_pump_curve_ref_note` went with the change: they were the two halves of `curveRef`, which
// named ANOTHER PUMP to copy points from because there was nothing else to point at. Two pumps on
// one curve name the same curve now, so there is no borrow to describe.
$ec_lang['lpn_pump_curve_source']='पंप हेड कर्व';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pump_curve_source_tip']='लाइब्रेरी बॉक्स में वह कर्व जो हर प्रवाह पर इस पंप द्वारा जोड़ा गया हेड देता है। कई पंप एक ही कर्व का उपयोग कर सकते हैं, और वहाँ उसे संपादित करने से वे सभी बदल जाते हैं।';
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
$ec_lang['lpn_field_desc']='विवरण';
// THE THREE THINGS SOMEBODY HAS TO KNOW, and the third is the one nothing else on the page says: a
// description is free text, so the tag's one-word rule does NOT apply to it, but a line break cannot
// be written as a trailing comment and is turned into a space. The tip says what the field is for
// first, because that is what a reader of a blank box wants.
// **THE ELEMENT'S TAG** (Task 579, EPANET's `[TAGS]`). Deliberately not called a "label": on this
// page a Label is our own annotation and a Text is EPANET's label, and a third word in that
// neighbourhood is the collision CLAUDE.md's vocabulary rule exists to stop. Tag is EPANET's own
// word for this and a hydraulic engineer already knows it.
$ec_lang['lpn_field_tag']='टैग';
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
$ec_lang['lpn_field_tag_tip']='टैग का कोई भी अर्थ हो सकता है जो आपको चाहिए, जैसे दाब क्षेत्र या कार्य आदेश। यहाँ या EPANET में कोई गणना इसे नहीं पढ़ती। टैग एक शब्द है: EPANET पहले स्पेस पर पढ़ना बंद कर देता है, इसलिए टाइप करते समय स्पेस अस्वीकार कर दिया जाता है। यह EPANET फ़ाइल में ले जाया और वापस लाया जाता है।';
$ec_lang['lpn_pump_effic_curve']='पंप दक्षता कर्व';
$ec_lang['lpn_pump_effic_curve_tip']='लाइब्रेरी बॉक्स में वह कर्व जो हर प्रवाह पर इस पंप की दक्षता देता है। कई पंप एक ही कर्व का उपयोग कर सकते हैं, और वहाँ उसे संपादित करने से वे सभी बदल जाते हैं। यह पंप केवल संदर्भ रखता है; बिंदु स्वयं लाइब्रेरी, कर्व के अंतर्गत पढ़े और संपादित किए जाते हैं।';
// **THE STRINGS EVERY CURVE CONTROL SHARES** (Task 586). One chooser serves a pump's head curve, a
// pump's efficiency curve and a valve's head-loss curve, so its fixed entries are keyed once.
$ec_lang['lpn_curve_none']='कोई कर्व चयनित नहीं';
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
$ec_lang['lpn_curve_kind_head']='पंप हेड';
$ec_lang['lpn_curve_kind_effic']='पंप दक्षता';
$ec_lang['lpn_curve_kind_volume']='टैंक आयतन';
$ec_lang['lpn_curve_kind_headloss']='वाल्व हेड हानि';
// **NOT A FIFTH KIND.** A curve whose file states no type comment and which nothing references, so
// there is nothing to state. It is never offered as a choice; it is only shown, already selected,
// on a curve in that state, so it can be seen and changed.
$ec_lang['lpn_curve_kind_generic']='प्रकार नहीं बताया गया';
// A volume curve's second column. It has no unit family on this page and is carried as the file's
// own number, so the heading names the quantity and no unit.
$ec_lang['lpn_curve_volume_col']='आयतन';
$ec_lang['lpn_pump_effic_col']='दक्षता';
// The pump's own efficiency curve, editable since Task 585. Growable where the head curve's table
// is three fixed rows, because this page FITS a head curve from at most three points while EPANET
// reads an efficiency curve directly: truncating an imported five-point curve would be rewriting
// numbers that are the user's.
$ec_lang['lpn_pump_effic_global']='इस पंप के लिए कोई दक्षता कर्व चयनित नहीं है, इसलिए यह पूरे नेटवर्क के लिए तय दक्षता, {percent}, पर चलता है।';
$ec_lang['lpn_pump_effic_unstated']='यह पंप {name} नाम के एक दक्षता कर्व को संदर्भित करता है, जिसे इस प्रोजेक्ट में कुछ भी परिभाषित नहीं करता, इसलिए यह पूरे नेटवर्क के लिए तय दक्षता, {percent}, पर चलता है।';
// Persistent mode-hint line (Task 146.01 follow-up, 2026-07-30): whole sentences, not composed
// from a "Mode:" prefix + the tool's own label, per CLAUDE.md's concept-level label reuse rule --
// word order/grammar around a mode name varies by language, so each mode gets its own full string.
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_select']='मोड: चुनें। किसी तत्व, लेबल या टेक्स्ट को देखने या बदलने के लिए उसे चुनें। नोड, लेबल या टेक्स्ट को ले जाने के लिए खींचें। पाइप में मोड़ जोड़ने या हटाने के लिए वर्टेक्स टूल का उपयोग करें।';
$ec_lang['lpn_mode_delete']='मोड: हटाएँ। किसी तत्व को हटाने के लिए मानचित्र पर उस पर क्लिक करें।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_vertices']='मोड: वर्टेक्स। हर पाइप के वर्टेक्स छोटे वर्गाकार हैंडल के रूप में दिखाए जाते हैं। वर्टेक्स जोड़ने के लिए पाइप पर बिंदु निर्दिष्ट करें, हटाने के लिए हैंडल चुनें, या हिलाने के लिए हैंडल खींचें। इस मोड में मानचित्र पर और कुछ नहीं बदला जा सकता।';
$ec_lang['lpn_mode_zoom_window']='मोड: ज़ूम विंडो। मानचित्र पर ज़ूम इन करने के लिए बॉक्स के दो विपरीत कोने निर्दिष्ट करें, या एक बॉक्स खींचें।';
// One-shot notice when the Delete key is pressed with nothing picked (Task 415). It has to name the
// gesture, because the whole point of the change is that the order is now subject, then verb.
$ec_lang['lpn_select_first']='कुछ भी चयनित नहीं है। पहले मानचित्र पर कोई तत्व चुनें, फिर Delete दबाएँ।';
$ec_lang['lpn_mode_add_junction']='मोड: जंक्शन जोड़ें। जंक्शन रखने के लिए मानचित्र पर कोई स्थान निर्दिष्ट करें। तत्वों, लेबल और टेक्स्ट को बदलने या ले जाने के लिए चुनें मोड पर स्विच करें।';
$ec_lang['lpn_mode_add_reservoir']='मोड: जलाशय जोड़ें। जलाशय रखने के लिए मानचित्र पर कोई स्थान निर्दिष्ट करें। तत्वों, लेबल और टेक्स्ट को बदलने या ले जाने के लिए चुनें मोड पर स्विच करें।';
$ec_lang['lpn_mode_add_tank']='मोड: टैंक जोड़ें। टैंक रखने के लिए मानचित्र पर कोई स्थान निर्दिष्ट करें। तत्वों, लेबल और टेक्स्ट को बदलने या ले जाने के लिए चुनें मोड पर स्विच करें।';
$ec_lang['lpn_mode_add_pipe']='मोड: पाइप जोड़ें। दो नोड जोड़ने के लिए पहले प्रारंभ नोड, फिर अंत नोड चुनें। रेखा को मोड़ने के लिए बीच में खुली जगह में बिंदु निर्दिष्ट करें, या फिर से शुरू करने के लिए Escape दबाएँ। तत्वों, लेबल और टेक्स्ट को बदलने या ले जाने के लिए चुनें मोड पर स्विच करें।';
$ec_lang['lpn_mode_add_pump']='मोड: पंप जोड़ें। दो नोड जोड़ने के लिए पहले प्रारंभ नोड, फिर अंत नोड चुनें। रेखा को मोड़ने के लिए बीच में खुली जगह में बिंदु निर्दिष्ट करें, या फिर से शुरू करने के लिए Escape दबाएँ। तत्वों, लेबल और टेक्स्ट को बदलने या ले जाने के लिए चुनें मोड पर स्विच करें।';
$ec_lang['lpn_mode_add_valve']='मोड: वाल्व जोड़ें। दो नोड जोड़ने के लिए पहले प्रारंभ नोड, फिर अंत नोड चुनें। रेखा को मोड़ने के लिए बीच में खुली जगह में बिंदु निर्दिष्ट करें, या फिर से शुरू करने के लिए Escape दबाएँ। तत्वों, लेबल और टेक्स्ट को बदलने या ले जाने के लिए चुनें मोड पर स्विच करें।';
// Text was wrong (Tom, 2026-07-30): "click a node first to anchor it there" implied a two-click
// sequence (click node, THEN click to place), but placing near a node anchors it in that ONE click.
$ec_lang['lpn_mode_add_text']='मोड: टेक्स्ट जोड़ें। टेक्स्ट रखने के लिए मानचित्र पर कोई स्थान निर्दिष्ट करें। टेक्स्ट को किसी नोड से जोड़ने के लिए उस नोड के पास कोई स्थान निर्दिष्ट करें। तत्वों, लेबल और टेक्स्ट को बदलने या ले जाने के लिए चुनें मोड पर स्विच करें।';
$ec_lang['lpn_mode_add_chain']='मोड: जंक्शन पाइप शृंखला। जंक्शन जोड़ने के लिए मानचित्र पर कोई बिंदु निर्दिष्ट करें, फिर पाइप और जंक्शन जोड़ने के लिए हर अगला बिंदु निर्दिष्ट करें। किसी मौजूदा नोड से आगे बढ़ने के लिए उसे निर्दिष्ट करें। शृंखला समाप्त करने के लिए Escape दबाएँ। तत्वों, लेबल और टेक्स्ट को बदलने या ले जाने के लिए चुनें मोड पर स्विच करें।';
$ec_lang['lpn_mode_add_shape']='मोड: आकृति जोड़ें। हर बिंदु निर्दिष्ट करें। समाप्त करने के लिए अंतिम बिंदु दोबारा निर्दिष्ट करें या Enter दबाएँ; बहुभुज बंद करने के लिए पहला बिंदु निर्दिष्ट करें।';
// Toolbar button tips (Tom, 2026-07-30): hover/tap explanations on the two buttons a new user is
// most likely to miss the point of -- that Select is what you use to edit/move things, and that a
// label itself can be dragged. Both economize on translation for later, per CLAUDE.md's tip-only
// whole-label-wrap convention -- the button itself is already the click target (no separate "?"
// glyph needed), so the tip goes straight on the button as a title, matched to the .ec-help class.
$ec_lang['lpn_tip_select']='मानचित्र पर तत्वों और टेक्स्ट को चुनने, ले जाने और खींचने, या मानचित्र को पैन करने के लिए इस मोड का उपयोग करें। यह डिफ़ॉल्ट मोड है। चल रही क्रिया को रद्द करने के लिए एक बार Esc दबाएँ; चयन साफ़ करने के लिए दूसरी बार Esc दबाएँ।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_method_switch_confirm']='घर्षण विधि बदलने से आपके पाइपों पर पहले से टाइप किए गए खुरदरापन अंक नहीं बदलते, और एक विधि के लिए खुरदरापन दूसरी विधि के लिए अर्थहीन है। इसके बाद हर पाइप जाँच लें। फिर भी बदलें?';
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
$ec_lang['lpn_field_closed']='बंद';
$ec_lang['lpn_field_closed_tip']='इस पाइप को इस तरह बंद करें कि कोई जल इससे न गुज़र सके। पाइप मानचित्र पर बना रहता है और अपने सभी अंक बनाए रखता है, और आप इसे किसी भी समय फिर से खोल सकते हैं।';
$ec_lang['lpn_field_x']='X';
$ec_lang['lpn_field_y']='Y';
// A geographic project's coordinates (Task 145). The SAME two rows as X and Y, in the vocabulary
// that project uses -- longitude is the x one and latitude the y one, which is the opposite order
// from the "lat, long" a person says out loud.
$ec_lang['lpn_field_lon']='देशांतर';
$ec_lang['lpn_field_lat']='अक्षांश';
// The two axes of a projected coordinate system, named as a surveyor names them. Read in PUBLIC
// order, northing first, which is the same order the latitude above is read in.
$ec_lang['lpn_field_northing']='नॉर्थिंग';
$ec_lang['lpn_field_easting']='ईस्टिंग';
// layout: status strip. The one-line readout at the bottom of the map, where the full words
// spend most of the line. A surveyor reads these off a single letter; use your language's own.
$ec_lang['lpn_field_northing_abbr']='N';
$ec_lang['lpn_field_easting_abbr']='E';
// layout: table heading, the Vertices column's order hint "(Lat/Lon|Lat/Lon|...)" (Tom, 2026-09-28).
// The short forms of Latitude and Longitude above, in a narrow column heading; use your language's
// own customary abbreviation.
$ec_lang['lpn_field_lat_abbr']='अक्षां';
$ec_lang['lpn_field_lon_abbr']='देशां';
// Task 674: the coordinate rows on a node are typeable, so the six axis names above now label an
// INPUT as well as a readout. One tip for both boxes, because one sentence is true of both, and it
// states the thing a reader cannot see: a position is shared by every scenario, exactly as it is
// when the node is dragged.
$ec_lang['lpn_field_coord_tip']='इस नोड को ठीक-ठीक रखने के लिए निर्देशांक स्थान दर्ज करें। किसी परिदृश्य में यह स्थान केवल उसी परिदृश्य में लागू होता है, जैसे खींचने पर होता है; आधार में यह नोड को हर परिदृश्य में रखता है।';
// Refused, and it says what the range is. Only a geographic project has one: Web Mercator has no
// finite y at the poles, so a latitude past the cut-off would put the node nowhere at all.
$ec_lang['lpn_coord_off_world']='वह मानचित्र से बाहर है। Pseudo Mercator में अक्षांश -85.05 से 85.05 तक होता है और देशांतर -180 से 180 तक।';
$ec_lang['lpn_field_text_size']='आकार गुणक';
// **SHOW AT ALL ZOOM LEVELS** (Task 705). A Text object is authored content, so it ships exempt
// from the labeling threshold and this switch is how a note is made to fade out with the generated
// labels instead. Unticking it is the only way a Text object has ever hidden because of the zoom.
$ec_lang['lpn_field_text_all_zoom']='हर ज़ूम स्तर पर दिखाएँ';
$ec_lang['lpn_field_text_all_zoom_tip']='इस टेक्स्ट को ड्राइंग पर रखें चाहे आप कितना भी ज़ूम आउट करें। साफ़ करने पर, जब दृश्य मानचित्र के अंतर्गत सेट लेबलिंग सीमा से अधिक चौड़ा हो जाता है, तब यह टेक्स्ट अन्य लेबलों के साथ छिप जाता है।';
$ec_lang['lpn_tool_labels']='लेबल';
$ec_lang['lpn_labels_heading_node']='नोड लेबल';
$ec_lang['lpn_labels_heading_link']='लिंक लेबल';
// "Apply to all" beside each ID prefix (ROADMAP Task 345): an ID prefix normally governs only the assets
// you draw from now on, and this is the way to say "I meant the ones already here". {n} and
// {skipped} are whole numbers; {prefix} is the text the user typed.
$ec_lang['lpn_settings_apply_to_all']='सभी पर लागू करें';
$ec_lang['lpn_settings_apply_to_all_tip']='इस प्रकार के हर पहले से बने तत्व की ID का उपसर्ग इस पाठ से बदल दिया जाता है। हर एक अपनी ID के अंत की संख्या रखता है। जो ID किसी संख्या पर समाप्त नहीं होती, उसे नहीं बदला जाता।';
$ec_lang['lpn_confirm_apply_prefix']='तत्वों ({n}) का नाम बदलें ताकि उनकी ID {prefix} से शुरू हो? हर एक अपनी ID के अंत की संख्या रखता है।';
$ec_lang['lpn_prefix_applied']='नाम बदले गए तत्व: {n}। न बदले गए तत्व: {skipped}।';
$ec_lang['lpn_labels_suffix_gradient_tip']='मानचित्र लेबल पर हेड हानि प्रवणता के बाद जोड़ा गया टेक्स्ट। यहाँ प्रतिशत चिह्न दर्ज न करें। इकाई प्रतिशत होने पर वह अपने आप जुड़ जाता है।';
$ec_lang['lpn_labels_separator']='मानों के बीच का टेक्स्ट';
$ec_lang['lpn_labels_separator_tip']='लेबल पर एक गुण और अगले गुण के बीच का टेक्स्ट। डिफ़ॉल्ट रूप से एक स्पेस।';
// The Drop column in the Labels box (ROADMAP Task 397; inverted by Task 445). Both tips say "1 is
// dropped first", because that one sentence is what the two columns share; what differs is WHAT the
// number orders, and each tip says which. Kept plain and short: these sit on a small box in a
// crowded row. 'lpn_labels_priority' is the term of art and is used only inside the two tips now --
// the column itself is headed by the word below.
$ec_lang['lpn_labels_priority']='छोड़ने का क्रम';
// Edited by TGH 2026-09-07
// NAMES ALL THREE RULES, because they are not settable and so the tip is the only place a user can
// learn them (Tom, 2026-08-16). His own draft of this sentence said "lowest flow"; a flow is a link
// value and this box is on a node row, so it reads as demand here.
// Edited by TGH 2026-09-07
$ec_lang['lpn_labels_priority_node_tip']='लेबल न समाने पर मानों को छोड़ने का क्रम। संख्या 1 वाला मान सबसे पहले छोड़ा जाता है। जब केवल एक मान बचे और दो लेबल फिर भी ओवरलैप करें, तो उनमें से एक छिपा दिया जाता है: वह जिसकी माँग कम है, जिसका दाब सीमा के बीच के अधिक निकट है, या जिसका स्तर या हेड पड़ोसी नोड के अधिक समान है।';
// Column headings for the Labels box rows. Short because they sit over boxes 3.5 to 4.5 em wide, and
// the row's own field name is the wide column beside them.
$ec_lang['lpn_labels_col_before']='उपसर्ग';
$ec_lang['lpn_labels_col_after']='प्रत्यय';
$ec_lang['lpn_labels_col_decimals']='दशमलव';
// ---- R-326..R-334 (2026-09-26): Show order, Use units, the customer Drop column, the new rows ----
// "Show" heads the Show order column beside Drop (Tom, R-329: "I don't like that ID needs to
// display first, but also may need to drop first."). As short as "Drop" and for the same reason:
// it heads a box about three characters wide, and its tip carries the whole meaning.
$ec_lang['lpn_labels_show_tip']='वह क्रम जिसमें मान किसी लेबल पर दिखाई देते हैं। संख्या 1 वाला मान पहले आता है: एक स्तरित लेबल के शीर्ष पर, और एक पंक्ति वाले लेबल के आरंभ में।';
// Tom's own words for the control (R-331: "a code or a toggle to 'Use units' for the After string").
// It heads a narrow column and names each row's tick box.
$ec_lang['lpn_labels_use_units']='इकाइयाँ उपयोग करें';
$ec_lang['lpn_labels_use_units_tip']='After बॉक्स में और लेबल पर इकाई दिखाने, और इकाइयाँ बदलने पर उसे अपडेट करने के लिए चुनें। कस्टम After टेक्स्ट दर्ज करने के लिए अचयनित करें।';
// EPANET's own name for a link's starting state, beside the Status row, which is the run's answer.
$ec_lang['lpn_labels_init_status']='आरंभिक स्थिति';
// The Symbology index, reworked (Tom, R-333: "Node labels, Node colors, Link labels, Link colors,
// Customer"). The two label entries reuse lpn_labels_heading_node/_link.
$ec_lang['lpn_settings_sym_node_colors']='नोड रंग';
$ec_lang['lpn_settings_sym_link_colors']='लिंक रंग';
$ec_lang['lpn_field_id']='ID';
$ec_lang['lpn_backdrop_menu']='पृष्ठभूमि छवि…';
$ec_lang['lpn_backdrop_add']='जोड़ें';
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
$ec_lang['lpn_backdrop_scale']='चुनकर पैमाना सेट करें';
$ec_lang['lpn_backdrop_scale_entry']='भू-संदर्भ फ़ाइल से या मानचित्र पर एक पिक्सेल के आकार से पैमाना सेट करें';
// Scale FROM CURRENT, about a picked point (Tom, 2026-08-16). The relative sibling of the two
// absolute scale commands above: it changes the size by a factor and holds one point still, which
// is what the last stage of fitting an aerial photograph actually needs.
$ec_lang['lpn_backdrop_scale_from']='मौजूदा आकार से, आपके चुने बिंदु के इर्द-गिर्द पैमाना बदलें';
$ec_lang['lpn_backdrop_scale_from_prompt1']='पृष्ठभूमि छवि पर वह बिंदु निर्दिष्ट करें जो अपनी जगह पर बना रहना चाहिए।';
$ec_lang['lpn_backdrop_scale_from_prompt2']='इसके मौजूदा आकार से पैमाना बदलें। 1 इसे वैसा ही रखता है, 1.1 इसे 10% बड़ा करता है, 0.9 इसे 10% छोटा करता है।';
$ec_lang['lpn_backdrop_scale_entry_prompt']='मानचित्र पर एक पिक्सेल का आकार दर्ज करें, या छवि की भू-संदर्भ फ़ाइल की पूरी सामग्री चिपकाएँ';
$ec_lang['lpn_backdrop_scale_entry_bad']='मानचित्र पर एक पिक्सेल के आकार के लिए एक संख्या टाइप करें, या भू-संदर्भ फ़ाइल की सभी छह पंक्तियाँ चिपकाएँ।';
$ec_lang['lpn_backdrop_wld_bad']='यह भू-संदर्भ फ़ाइल चित्र को घुमाती, दर्पण-प्रतिबिंबित करती, या असमान रूप से खींचती है। मानचित्र किसी चित्र को केवल स्थानांतरित कर सकता है और दोनों दिशाओं में समान मात्रा में उसका आकार बदल सकता है, इसलिए इस फ़ाइल का उपयोग नहीं किया गया।';
$ec_lang['lpn_backdrop_unreadable']='आपका ब्राउज़र यह चित्र नहीं दिखा सकता। इसे PNG या JPEG के रूप में सहेजें और फिर से जोड़ें।';
$ec_lang['lpn_backdrop_position']='ले जाएँ';
$ec_lang['lpn_backdrop_remove']='हटाएँ';
$ec_lang['lpn_backdrop_remove_confirm']='पृष्ठभूमि छवि हटाएँ?';
// **THE WORLD MAP BEHIND A GRID DRAWING** (Task 646). Tom's own sentence is the tip, because the
// point of these rows is that the project's own numbers are untouched, which is the whole of what
// separates this from the placement wizard that converts a project.
// **ONE ROW WITH A SUBMENU, BUILT TO MATCH Background image** (Tom, 2026-09-18: *"Change Map,
// Custom georeference to Map, World map... (to be parallel with Background image). And can it have
// a submenu with Attach (at top), Move, Scale by picking, Scale from the current size..., Detach,
// similar to the Background map submenu."*). The two rows this replaces named the WIZARD and named
// the UNDOING of it, which is a pair of commands rather than a thing; a picture behind the drawing
// and a map behind the drawing are the same kind of thing to a reader, so they read the same way.
$ec_lang['lpn_map_attach_menu']='विश्व मानचित्र…';
$ec_lang['lpn_map_attach_tip']='इस प्रोजेक्ट में किसी अन्य तरीके से बदलाव किए बिना विश्व मानचित्र जोड़ें।';
$ec_lang['lpn_map_attach_add']='जोड़ें';
$ec_lang['lpn_map_attach_readjust']='फिर समायोजित करें';
$ec_lang['lpn_map_attach_readjust_tip']='मानचित्र जोड़ने की प्रक्रिया के चरण 2 पर लौटें।';
$ec_lang['lpn_map_attach_scale_from']='वर्तमान आकार से पैमाना बदलें…';
$ec_lang['lpn_map_attach_scale_from_prompt']='मानचित्र को उसके वर्तमान आकार से, आपकी ड्राइंग के बीचोंबीच के इर्द-गिर्द, पैमाना बदलें। 1 इसे वैसा ही रखता है, 1.1 इसे 10% बड़ा बनाता है, 0.9 इसे 10% छोटा बनाता है।';
$ec_lang['lpn_map_attach_scale_from_bad']='शून्य से बड़ी एक संख्या दर्ज करें।';
$ec_lang['lpn_map_attach_scale_from_done']='मानचित्र का आकार बदल दिया गया है, और आपकी ड्राइंग और उसमें हर निर्देशांक बिल्कुल वैसे ही हैं जैसे थे।';
$ec_lang['lpn_map_attach_none']='इस प्रोजेक्ट से अभी तक कोई विश्व मानचित्र नहीं जुड़ा है। पहले Map, World map, Attach का उपयोग करें।';
$ec_lang['lpn_map_attach_remove']='अलग करें';
$ec_lang['lpn_map_attach_remove_tip']='विश्व मानचित्र को अलग करें। नेटवर्क पर इसका कोई प्रभाव नहीं पड़ता।';
$ec_lang['lpn_map_attach_done']='विश्व मानचित्र अब ड्राइंग के पीछे दिखाया गया है, और प्रोजेक्ट अपरिवर्तित है। इसे हटाने के लिए मानचित्र, विश्व मानचित्र, अलग करें का उपयोग करें।';
// Edited by TGH 2026-10-07
$ec_lang['lpn_map_attach_removed']='विश्व मानचित्र अलग कर दिया गया है, और नेटवर्क अप्रभावित है।';
// **THE CUSTOM GEOREFERENCE WIZARD, IN TOM'S OWN THREE STEPS** (2026-09-18, and
// dev/tom-coordinate-vocabulary-2026-09-16.md). Georeferencing here means attaching the world map,
// never converting a coordinate, so every sentence below says what stays still as well as what
// moves: the drawing does not move, the ground does.
$ec_lang['lpn_mapgeo_intro']='आपकी ड्राइंग पूरी दुनिया के मानचित्र पर है, शून्य अक्षांश और शून्य देशांतर पर समुद्र में। पहले अपना स्थान खोजें: ड्राइंग के पीछे के मानचित्र को पैन और ज़ूम करें, किसी स्थान का नाम खोजें, या एक अक्षांश और देशांतर टाइप करें। ड्राइंग स्वयं नहीं हिलती।';
$ec_lang['lpn_mapgeo_step1']='चरण 1/2: प्रोजेक्ट का स्थान खोजें';
$ec_lang['lpn_mapgeo_step2']='चरण 2 का 2: अपनी ड्राइंग के पीछे मानचित्र फ़िट करें';
$ec_lang['lpn_mapgeo_hint1']='अपनी ड्राइंग के पीछे के मानचित्र को पैन और ज़ूम करें, या किसी स्थान को खोजें, या एक अक्षांश और देशांतर टाइप करें। फिर Place approximately दबाएँ।';
$ec_lang['lpn_mapgeo_readjust_intro']='आपकी ड्राइंग वहीं है जहाँ आपने इसे आखिरी बार रखा था। इसे कहीं और ले जाने के लिए, ड्राइंग के पीछे के मानचित्र को पैन और ज़ूम करें, किसी स्थान का नाम खोजें, या एक अक्षांश और देशांतर टाइप करें। ड्राइंग स्वयं नहीं हिलती।';
$ec_lang['lpn_mapgeo_hint2']='मानचित्र को अपनी ड्राइंग के नीचे खिसकाने के लिए कहीं भी खींचें। आपकी ड्राइंग और उसमें हर निर्देशांक बिल्कुल वहीं रहते हैं जहाँ वे हैं। जब मानचित्र सही हो तो Georeference here दबाएँ।';
$ec_lang['lpn_mapgeo_gestures']='ज़ूम करने पर आपकी ड्राइंग और मानचित्र साथ चलते हैं, ताकि आप देख सकें कि वे कितनी अच्छी तरह मेल खाते हैं। खींचने पर केवल मानचित्र चलता है।';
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
$ec_lang['lpn_mapgeo_dial_turn']='मानचित्र घुमाएँ';
$ec_lang['lpn_mapgeo_dial_turn_read']='{d} डिग्री';
$ec_lang['lpn_mapgeo_dial_size']='मानचित्र आकार';
$ec_lang['lpn_mapgeo_dial_size_read']='{f} गुना';
$ec_lang['lpn_mapgeo_dial_help']='मानचित्र को बड़ा या छोटा करने और इसे घुमाने के लिए दो पट्टियों को खिसकाएँ, या उनके ऊपर के बॉक्स में टाइप करें। हर पट्टी का बीच वाला भाग फ़िट चरण से 1 छोड़ा हुआ है, इसलिए 1 और 0 का अर्थ है इसे वैसा ही छोड़ दें। Arrow keys दोनों पर काम करती हैं।';
$ec_lang['lpn_mapgeo_place']='लगभग रखें';
$ec_lang['lpn_mapgeo_finish']='यहाँ भू-संदर्भित करें';
$ec_lang['lpn_mapgeo_cancelled']='विश्व मानचित्र अपनी पिछली स्थिति में बहाल हो गया है, और ड्राइंग को नहीं हिलाया गया।';
$ec_lang['lpn_mapgeo_locked']='प्रोजेक्ट बदलने या सहेजने से पहले Georeference here बटन से पूरा करें, या Cancel दबाएँ। विश्व मानचित्र अभी भी रखा जा रहा है।';
$ec_lang['lpn_backdrop_scale_prompt1']='पृष्ठभूमि छवि पर दो बिंदु निर्दिष्ट करें, जैसे किसी बार-स्केल के दोनों छोर। फिर उनके बीच की वास्तविक दूरी दर्ज करें।';
$ec_lang['lpn_backdrop_scale_prompt2']='दोनों बिंदुओं के बीच वास्तविक दूरी';
// Tom's own wording, 2026-08-16. "Base point" is the drafting term and it is what the second step
// then has a destination FOR; "any point on the background image" did not say that the two steps are
// one move. The second names the panel it is about to show, so the alert and the panel read as one
// step rather than two.
$ec_lang['lpn_backdrop_position_prompt1']='ले जाने के लिए आधार बिंदु (छवि पर) निर्दिष्ट करें।';
$ec_lang['lpn_backdrop_position_prompt2']='गंतव्य बिंदु के लिए विधि चुनें, फिर जारी रखें दबाएँ।';
// The standing "you are in the middle of something" bar, shown while a background-image scale or
// move is waiting for a click. It carries the only visible way out of that state.
$ec_lang['lpn_backdrop_busy']='पृष्ठभूमि छवि समायोजित की जा रही है।';
$ec_lang['lpn_backdrop_target_label']='वह बिंदु यहाँ ले जाएँ:';
$ec_lang['lpn_backdrop_target_node']='एक नोड';
$ec_lang['lpn_backdrop_target_free']='मानचित्र पर कोई भी बिंदु';
$ec_lang['lpn_backdrop_target_coords']='आपके टाइप किए निर्देशांक';
$ec_lang['lpn_backdrop_coords_prompt']='वह X,Y टाइप करें जहाँ वह बिंदु जाना चाहिए';
$ec_lang['lpn_backdrop_continue']='जारी रखें';
// "Settings" rather than Tools -> Options (Windows) or Preferences (Mac): nobody has ever settled
// this one, and of the three, Settings is the word a person is most likely to look for first.
// One key for the toolbar button, the Project menu row and the Settings box's own title (Task 699).
$ec_lang['lpn_tool_settings']='सेटिंग्स';
$ec_lang['lpn_settings_show_titles']='पृष्ठ शीर्षक दिखाएँ';
// Edited by TGH 2026-09-07
// The link that rides on the headings themselves (Tom's 2026-09-08 worklist). It throws the switch AND opens the
// box at the row that holds it, so the way back is learned in the same gesture.
$ec_lang['lpn_hide_titles']='ये शीर्षक छिपाएँ';
// The Settings row that turns the selection bubble back on. Its sibling checkbox lives in the
// bubble and reads 'Show this'; this one has to name what it is talking about.
$ec_lang['lpn_settings_area_hint']='चयन सहायता दिखाएँ';
$ec_lang['lpn_settings_area_hint_tip']='क्षेत्र चुनते समय मानचित्र पर वह संकेत दिखाएँ जो अगला चरण बताता है।';
$ec_lang['lpn_settings_hover_card']='होवर करने पर सभी गुण दिखाएँ';
$ec_lang['lpn_settings_hover_card_tip']='किसी नोड, लिंक या ग्राहक पर पॉइंटर रखें, तो उसके सभी गुण सेटिंग्स में निर्दिष्ट रूप में किसी भी स्केल पर दिखते हैं, चाहे लेबल मानचित्र पर समाता हो या नहीं। यह इस ब्राउज़र की सेटिंग है, प्रोजेक्ट की नहीं।';
// Task 805 (Tom, 2026-10-15, R-396: "It would be good to be able to hide the amber override
// indicators from the map. Maybe a Map, Clean map button is a good idea after all"). The rings'
// own switch, in Settings, Map and page, Page; and the Map menu row that hides them with the
// controls over the drawing. Both are browser settings.
$ec_lang['lpn_settings_override_marks']='मानचित्र पर अपने मान के चिह्न दिखाएँ';
$ec_lang['lpn_settings_override_marks_tip']='खुले परिदृश्य में जिस तत्व का अपना मान है उस पर एम्बर वलय, और जो तत्व कोई अपना मान विरासत में पाता है उस पर धूसर बिंदीदार वलय दिखाएँ। तालिकाएँ फलक दोनों स्थितियों में अपने मान चिह्नित करता है। मानचित्र, साफ़ मानचित्र टिक होने तक वलय छिपाता है। यह इस ब्राउज़र की सेटिंग है, प्रोजेक्ट की नहीं।';
$ec_lang['lpn_clean_map']='साफ़ मानचित्र';
$ec_lang['lpn_clean_map_tip']='टिक किया हुआ: ज़ूम बटन, सड़क मानचित्र और उपग्रह बटन, मोड पंक्ति, संदेश और संदेश बटन, फीडबैक बटन, और अपने मान के वलय छिपे रहते हैं। साफ़ किया हुआ: वे दिखाए जाते हैं। केवल वह संदेश मानचित्र पर रहता है जो बताता है कि किसी रन का कोई उत्तर नहीं आया। छिपे संदेश फिर भी रखे जाते हैं, और इसे साफ़ करने पर संदेश उन्हें फिर दिखाता है। यह इस ब्राउज़र की सेटिंग है, प्रोजेक्ट की नहीं।';
$ec_lang['lpn_settings_theme']='थीम';
$ec_lang['lpn_settings_theme_tip']='पृष्ठ का रूप चुनें: उसके रंग और, कुछ थीमों में, उसके आकार और अक्षर। हर कार्ड चुने जाने से पहले इस पृष्ठ पर थीम दिखाता है। सिस्टम डिवाइस की सेटिंग्स का पालन करता है। स्क्रीन पर मानचित्र भी थीम का पालन करता है; मुद्रित पृष्ठ, स्क्रीनशॉट और निर्यात की गई फ़ाइलें हमेशा हल्का में बनाई जाती हैं। यह इस ब्राउज़र की सेटिंग है, प्रोजेक्ट की नहीं।';
$ec_lang['lpn_theme_system']='सिस्टम';
$ec_lang['lpn_theme_light']='हल्का';
$ec_lang['lpn_theme_dark']='गहरा';
$ec_lang['lpn_settings_id_prefixes']='ID उपसर्ग';
// NEVER "Starting values" (Tom, 2026-08-19: "The problem is that it's misleading"). These are what
// a NEW asset is created with; "starting" reads as the initial condition of a run, which on a
// page that now has a duration and a clock is a different thing entirely -- and a tank really does
// have one. The heading is the bare word because it sits inside the "New assets" section; the
// three push strings below it stopped saying "starting values" in sprint 438's Wave 0, which found
// them still carrying the rejected wording.
$ec_lang['lpn_settings_defaults']='आरंभिक मान';
$ec_lang['lpn_settings_defaults_note']='अब से बनाए गए तत्वों के लिए उपयोग होता है। मौजूदा तत्व नहीं बदलते।';
$ec_lang['lpn_settings_push_note']='केवल वे गुण लागू होते हैं जिनके लेबल अभी दिखाई दे रहे हैं।';
$ec_lang['lpn_settings_push_btn']='ये नए-तत्व मान हर मौजूदा तत्व पर लागू करें';
$ec_lang['lpn_push_confirm']='हर मौजूदा तत्व पर ये गुण उन मानों से बदल दें जो अभी नए तत्वों के लिए सेट हैं? आपके दर्ज किए मान अधिलेखित हो जाएँगे। इसे पूर्ववत किया जा सकता है।';
$ec_lang['lpn_push_properties']='गुण:';
$ec_lang['lpn_push_assets']='नोड और पाइप:';
$ec_lang['lpn_push_none_displayed']='अभी कोई आरंभिक मान लेबल के रूप में नहीं दिख रहा, इसलिए लागू करने के लिए कुछ नहीं है। Labels पैनल में चाहे गए गुणों के लेबल चालू करें, फिर फिर से प्रयास करें।';
$ec_lang['lpn_push_nothing']='किसी भी मौजूदा तत्व में लागू किए जा रहे गुणों में से कोई नहीं है।';
$ec_lang['lpn_push_no_change']='हर तत्व में पहले से ही ये मान हैं, इसलिए कुछ नहीं बदलेगा।';
// ---- Custom properties (ROADMAP Task 636) ----
// A field the user invents, designed one row at a time in Settings > Assets, and then carried by
// every asset kind the row applies to. The key a document stores is ALWAYS namespaced, so a custom
// property can never collide with a built-in field; the visible key is what the reader types and
// the prefix is added for them.
$ec_lang['lpn_settings_custom_props']='कस्टम गुण';
// **THE HEADING'S OWN TIP, AND IT IS TOM'S SENTENCE** (2026-09-13, revision 1 of eleven): it says
// what a custom property is FOR and that it behaves like every other property, which is the whole
// of what a reader needs before opening the design table.
$ec_lang['lpn_settings_custom_props_note']='उपयोगकर्ता-परिभाषित गुण। अन्य सभी गुणों की तरह प्रोजेक्ट और परिदृश्यों के साथ सहेजे जाते हैं।';
$ec_lang['lpn_cp_design']='डिज़ाइन';
$ec_lang['lpn_cp_design_tip']='प्रत्येक कस्टम गुण के लिए एक पंक्ति, और हर एक खुलने पर दिखाती है: कुंजी, लेबल, इस पर लागू, इस रूप में सत्यापित करें, अनुमति दें या प्रतिबंधित करें, उस चुनाव द्वारा नामित वर्ण फ़ील्ड, लंबाई की निचली सीमा, लंबाई की ऊपरी सीमा, निचली सीमा, ऊपरी सीमा।';
$ec_lang['lpn_cp_add']='कस्टम गुण जोड़ें';
$ec_lang['lpn_cp_add_tip']='डिज़ाइन तालिका में एक पंक्ति जोड़ें और उसे संपादन के लिए खोलें।';
$ec_lang['lpn_cp_remove_tip']='इस कस्टम गुण को कस्टम गुणों की सूची से हटाएँ। तत्वों पर पहले से दर्ज किए गए मान प्रोजेक्ट में बने रहते हैं, और वही कुंजी वाला गुण फिर परिभाषित करने पर वापस आ जाते हैं।';
$ec_lang['lpn_cp_none']='अभी तक कोई कस्टम गुण डिज़ाइन नहीं किया गया है।';
$ec_lang['lpn_cp_unnamed']='अभी नाम नहीं दिया गया';
// **EVERY COLUMN TIP LEADS WITH THE NAME OF ITS COLUMN** (Tom, 2026-09-13, revision 4). The heading
// above it is truncated to keep twenty rows readable at once, so the tip is the only place the
// full name of the column is ever written out.
$ec_lang['lpn_cp_key']='कुंजी';
$ec_lang['lpn_cp_key_tip']='कुंजी: एक गुण इसी नाम के अंतर्गत सहेजा जाता है। स्पेस की अनुमति नहीं है, और आपके लिए एक प्रीफ़िक्स स्वतः जोड़ा जाता है ताकि आपकी कुंजी किसी अंतर्निहित फ़ील्ड से कभी न टकराए।';
$ec_lang['lpn_cp_label']='लेबल';
$ec_lang['lpn_cp_label_tip']='लेबल: गुण बॉक्स में, खोजें में और तालिका स्तंभ के शीर्ष पर दिखता है।';
$ec_lang['lpn_cp_applies']='इस पर लागू';
$ec_lang['lpn_cp_applies_tip']='इन पर लागू: उन तत्वों के ID उपसर्गों की अल्पविराम से अलग सूची जो इस गुण का उपयोग करते हैं, जैसे J,L,R।';
$ec_lang['lpn_cp_validate']='इस रूप में सत्यापित करें';
$ec_lang['lpn_cp_validate_tip']='इस रूप में सत्यापित करें: वह प्रारूप जो मान्य मान का होना चाहिए। केस नियम केवल अंग्रेज़ी वर्णमाला पर लागू होते हैं। कोई भी मान स्वीकार करने के लिए सत्यापित न करें चुनें।';
$ec_lang['lpn_cp_restrict']='इन वर्णों को प्रतिबंधित करें';
$ec_lang['lpn_cp_restrict_tip']='इन वर्णों को प्रतिबंधित करें:';
$ec_lang['lpn_cp_allow_tip']='केवल ये वर्ण अनुमत करें:';
$ec_lang['lpn_cp_characters_tip']='"@" का अर्थ कोई भी अक्षर है; "#" का अर्थ कोई भी अंक है, और यदि "-", "." और "," अनुमत हैं तो उन्हें अलग से सूचीबद्ध करना होगा; और कोई भी रिक्त स्थान वर्ण अन्य वर्णों के बीच में होना चाहिए।';
$ec_lang['lpn_cp_restrict_mode']='अनुमति दें या प्रतिबंधित करें';
$ec_lang['lpn_cp_restrict_mode_tip']='अनुमति दें या प्रतिबंधित करें: दिए गए वर्ण या तो वे एकमात्र वर्ण हैं जिनका मान उपयोग कर सकता है, या वे वर्ण हैं जिनका वह उपयोग नहीं कर सकता।';
$ec_lang['lpn_cp_restrict_allow']='केवल इन वर्णों की अनुमति दें';
$ec_lang['lpn_cp_minlength']='लंबाई की निचली सीमा';
$ec_lang['lpn_cp_minlength_tip']='लंबाई की निचली सीमा: इससे छोटी कोई भी प्रविष्टि चिह्नित की जाती है। खाली और अधूरी प्रविष्टियाँ खोजने के लिए इसका उपयोग करें।';
$ec_lang['lpn_cp_length']='लंबाई की ऊपरी सीमा';
$ec_lang['lpn_cp_length_tip']='लंबाई की ऊपरी सीमा: इससे बड़ी कोई भी प्रविष्टि चिह्नित की जाती है।';
$ec_lang['lpn_cp_low']='निचली सीमा';
$ec_lang['lpn_cp_low_tip']='निचली सीमा: यह वह सबसे छोटा मान है जिसकी आप अपेक्षा करते हैं। संख्याओं की तुलना संख्या के रूप में और टेक्स्ट की तुलना शब्दकोश क्रम में की जाती है।';
$ec_lang['lpn_cp_high']='ऊपरी सीमा';
$ec_lang['lpn_cp_high_tip']='ऊपरी सीमा: यह वह सबसे बड़ा मान है जिसकी आप अपेक्षा करते हैं। संख्याओं की तुलना संख्या के रूप में और टेक्स्ट की तुलना शब्दकोश क्रम में की जाती है।';
$ec_lang['lpn_cp_val_none']='सत्यापित न करें';
// **TWO NUMERIC TYPES, TOLD APART BY THE DECIMAL MARK** (Tom, 2026-09-13, revision 11: *"make
// Number into 'Number .', and add also a 'Number ,'"*). The separator is shown rather than named,
// so the option reads the same in every language this suite ships in.
$ec_lang['lpn_cp_val_number']='संख्या .';
$ec_lang['lpn_cp_val_number_comma']='संख्या ,';
$ec_lang['lpn_cp_val_integer']='पूर्णांक';
$ec_lang['lpn_cp_val_upper']='सभी बड़े अक्षर';
$ec_lang['lpn_cp_val_camel']='camelCase';
$ec_lang['lpn_cp_val_pascal']='PascalCase';
$ec_lang['lpn_cp_val_snake']='snake_case';
$ec_lang['lpn_cp_val_hyphen']='hyphen-case';
// **A VALUE THAT BREAKS ITS OWN DESIGN IS FLAGGED AND KEPT** (Tom, 2026-09-13). Tightening a limit
// is a way of asking a question about the data, so nothing is ever cleared or refused: the value
// stays exactly as it was typed and says what is wrong with it.
$ec_lang['lpn_cp_flag']='{label}: {reason} मान बिल्कुल वैसा ही रखा गया है जैसा आपने टाइप किया।';
$ec_lang['lpn_valwarn_diameter']='पाइप या वाल्व का व्यास सामान्यतः {min} और {max} {unit} के बीच होता है। संख्या और व्यास की इकाई जाँचें।';
$ec_lang['lpn_valwarn_hw']='Hazen-Williams C सामान्यतः {min} और {max} के बीच होता है। इस सीमा से बाहर की संख्या प्रायः किसी अन्य घर्षण विधि के लिए बना खुरदरापन होती है।';
$ec_lang['lpn_valwarn_manning']='मैनिंग n सामान्यतः {min} और {max} के बीच होता है। इस सीमा से बाहर की संख्या प्रायः किसी अन्य घर्षण विधि के लिए बना खुरदरापन होती है।';
$ec_lang['lpn_valwarn_dw']='Darcy-Weisbach खुरदरापन सामान्यतः 0 से अधिक और अधिकतम {max} {unit} होता है। इससे बड़ी संख्या प्रायः Hazen-Williams C या मैनिंग n होती है।';
$ec_lang['lpn_valwarn_positive']='EPANET यहाँ शून्य या ऋणात्मक संख्या स्वीकार नहीं करता।';
$ec_lang['lpn_valwarn_negative']='EPANET यहाँ ऋणात्मक संख्या स्वीकार नहीं करता।';
$ec_lang['lpn_valwarn_tank_levels']='EPANET इस टैंक को स्वीकार नहीं करता। न्यूनतम जल गहराई जल गहराई से अधिक नहीं होनी चाहिए, और जल गहराई अधिकतम जल गहराई से अधिक नहीं होनी चाहिए।';
$ec_lang['lpn_cp_bad_number']='यह मान संख्या नहीं है, जबकि इस गुण के लिए संख्या आवश्यक है।';
$ec_lang['lpn_cp_bad_integer']='यह मान पूर्णांक नहीं है, जबकि इस गुण के लिए पूर्णांक आवश्यक है।';
$ec_lang['lpn_cp_bad_case']='यह मान सभी बड़े अक्षरों में नहीं है, जबकि इस गुण के लिए यह आवश्यक है।';
$ec_lang['lpn_cp_bad_chars']='यह मान एक ऐसे वर्ण का उपयोग करता है जिसकी इस गुण में अनुमति नहीं है।';
$ec_lang['lpn_cp_bad_space']='व्हाइट स्पेस केवल अन्य वर्णों के बीच में ही अनुमत है।';
$ec_lang['lpn_cp_bad_minlength']='यह मान इस गुण की अनुमति से छोटा है।';
$ec_lang['lpn_cp_bad_length']='यह मान इस गुण की अनुमति से बड़ा है।';
$ec_lang['lpn_cp_bad_low']='यह मान इस गुण की निचली सीमा से कम है।';
$ec_lang['lpn_cp_bad_high']='यह मान इस गुण की ऊपरी सीमा से अधिक है।';
$ec_lang['lpn_cp_key_needed']='इस कस्टम गुण को बिना स्पेस वाली एक कुंजी दें।';
$ec_lang['lpn_cp_key_taken']='एक अन्य कस्टम गुण पहले से ही उस कुंजी का उपयोग कर रहा है।';
// ---- Scenarios (ROADMAP Task 184) ----
// A project holds one drawing and a list of scenarios. Base is the drawing itself; every other
// scenario is nothing but a set of values of its own, laid over Base.
// "Own values", not "overrides": the readout sits in an 11px status strip beside the units, and the
// question it answers is how much of this scenario is its own rather than inherited.
$ec_lang['lpn_scenario_label']='परिदृश्य';
$ec_lang['lpn_scenario_base']='आधार';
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
$ec_lang['lpn_scenario_overrides']='अपने मानों की संख्या';
// ROADMAP Task 512. The amber ring was designed, correct, and silent: two independent users read it
// as a stuck highlight they could not turn off. These two strings are the ring's own explanation and
// the readout's, so neither requires clicking the element to find out what is going on.
// {name} is the active scenario's display name -- the ring is a fact about WHICH SCENARIO is
// showing, not a state of the element, and naming the scenario is what makes that recoverable.
$ec_lang['lpn_scenario_mark_tip']='एम्बर वलय का अर्थ है कि इस तत्व का परिदृश्य {name} में अपना मान है।';
$ec_lang['lpn_scenario_mark_inh_tip']='धूसर बिंदीदार वलय का अर्थ है कि परिदृश्य {name} इस तत्व का कोई अपना मान अपने पैरेंट परिदृश्य या ऑल्टरनेटिव से विरासत में पाता है।';
$ec_lang['lpn_scenario_overrides_tip']='उन मानों में से हर एक को मानचित्र पर एम्बर रिंग से चिह्नित किया गया है। उनके बिना ड्राइंग देखने के लिए {base} पर स्विच करें।';
$ec_lang['lpn_scenario_menu']='परिदृश्य';
$ec_lang['lpn_scenario_tip']='मानों का वह समुच्चय जो चित्र अभी दिखा रहा है और पृष्ठ अभी हल कर रहा है। परिदृश्य बदलने, या एक जोड़ने, नाम बदलने, या हटाने के लिए क्लिक करें।';
$ec_lang['lpn_scenario_new']='नया परिदृश्य…';
$ec_lang['lpn_scenario_new_name']='परिदृश्य {n}';
$ec_lang['lpn_scenario_prompt_name']='इस परिदृश्य के लिए नाम';
$ec_lang['lpn_scenario_rename']='परिदृश्य का नाम बदलें…';
$ec_lang['lpn_scenario_delete']='परिदृश्य हटाएँ';
$ec_lang['lpn_scenario_delete_ask']='परिदृश्य {name} हटाएँ? ड्राइंग स्वयं नहीं बदलती।';
$ec_lang['lpn_scenario_delete_goes']='इसके अपने मान ({n}) इसके साथ हट जाते हैं।';
$ec_lang['lpn_scenario_delete_stays']='ये ऑल्टरनेटिव, जिन्हें यह उपयोग करता है, प्रोजेक्ट में रहते हैं: {list}।';
$ec_lang['lpn_scenario_delete_has_children']='परिदृश्य {name} हटाया नहीं जा सकता क्योंकि उसके चाइल्ड हैं: {list}। पहले उन्हें हटाएँ, या किसी दूसरे पैरेंट के नीचे ले जाएँ।';
// Edited by TGH 2026-09-07
// "Base scenario", not bare "Base" -- an ENGLISH fix, so this needs no _syn either. This is the one
// place the polysemy genuinely bites: here the word sits beside a NUMBER, in a field popup with no
// scenario dropdown nearby to frame it, which is exactly the reading that invites "base amount".
// The dropdown keeps the short name (lpn_scenario_base); only the exposed use is disambiguated.
// Same label-versus-sentence distinction that decided the eigenvalue fixes in sprint 316.
$ec_lang['lpn_scenario_deactivated']='{id} को {scenario} में नेटवर्क से बाहर रखा गया है। यह ड्राइंग में और अन्य परिदृश्यों में बना रहता है।';
$ec_lang['lpn_scenario_delete_in_base']='इसे ड्रॉइंग से हटाने के लिए, इसे {base} परिदृश्य में हटाएँ।';
$ec_lang['lpn_scenario_only_deleted']='{id} हटा दिया गया। यह केवल {scenario} का भाग था।';
$ec_lang['lpn_scenario_delete_blocked']='{id} हटाया नहीं गया, क्योंकि लिंक {link} इस पर समाप्त होता है, और वह लिंक {scenario} के बाहर भी मौजूद है। दोनों को हटाने के लिए, उन्हें {base} परिदृश्य में हटाएँ।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_scenario_basic']='बेसिक मोड';
$ec_lang['lpn_scenario_basic_tip']='टिक किया हुआ: ऑल्टरनेटिव छिपे और स्वचालित रहते हैं, हर परिदृश्य अपने मान अपने ही रूप में दिखाता है, और सभी नए परिदृश्य आधार परिदृश्य के चाइल्ड होते हैं; परिदृश्य प्रबंधक परिदृश्यों की सूची दिखाता है, और परिदृश्य तालिका नहीं दिखाई जाती। साफ़ किया हुआ: परिदृश्य प्रबंधक अपना वृक्ष दिखाता है और परिदृश्य तालिका दिखाई जाती है, और ऑल्टरनेटिव परिदृश्यों के बीच साझा किए जा सकते हैं। जब किसी प्रोजेक्ट में परिदृश्य और ऑल्टरनेटिव के ऐसे संबंध हों जो बेसिक मोड नहीं दिखा सकता, तब बेसिक मोड अक्षम होता है।';
$ec_lang['lpn_scenario_basic_misfit']='इस प्रोजेक्ट में परिदृश्यों और ऑल्टरनेटिव के ऐसे संबंध हैं जो परिदृश्य बेसिक मोड के अनुकूल नहीं हैं, इसलिए बेसिक मोड अक्षम है।';
$ec_lang['lpn_scenario_basic_misfit_base']='आधार परिदृश्य आधार के अलावा किसी ऑल्टरनेटिव का उपयोग करता है।';
$ec_lang['lpn_scenario_copy']='परिदृश्य कॉपी करें';
$ec_lang['lpn_scenario_copy_tip']='खुले परिदृश्य को उसके अपने मानों के साथ कॉपी करता है, और कॉपी खोलता है।';
$ec_lang['lpn_scenario_copy_off']='परिदृश्य कॉपी करें बेसिक मोड में काम करता है। बेसिक मोड बंद होने पर, परिदृश्य जोड़ें और परिदृश्य तालिका में उसके ऑल्टरनेटिव चुनें।';
$ec_lang['lpn_sm_title']='परिदृश्य प्रबंधक';
$ec_lang['lpn_sm_menu']='परिदृश्य प्रबंधक…';
$ec_lang['lpn_pane_tab_scenarios']='परिदृश्य';
$ec_lang['lpn_sm_col_parent']='पैरेंट';
$ec_lang['lpn_sm_add_child']='चाइल्ड जोड़ें';
$ec_lang['lpn_sm_add_base']='आधार जोड़ें';
$ec_lang['lpn_sm_add_base_tip']='एक और आधार परिदृश्य जोड़ें। यह आधार की प्रति के रूप में अपने ऑल्टरनेटिव के साथ शुरू होता है, और आधार में बाद के संपादन इसे नहीं बदलते।';
$ec_lang['lpn_sm_add_base_alt_tip']='एक और आधार ऑल्टरनेटिव जोड़ें। यह इस श्रेणी में आधार के मानों की प्रति के रूप में शुरू होता है, और आधार में बाद के संपादन इसे नहीं बदलते।';
$ec_lang['lpn_sm_delete']='चुनी हुई मद हटाएँ। उपयोग में चल रही मद नहीं हटाई जाती।';
$ec_lang['lpn_sm_base_kept']='वृक्ष का आधार नहीं हटाया जाता। आधार जोड़ें से जोड़ा गया दूसरा आधार तब हटाया जाता है जब कोई उसका उपयोग न कर रहा हो।';
$ec_lang['lpn_sm_rename']='नाम बदलें';
$ec_lang['lpn_sm_rename_alts_ask']='समान नाम वाले ऑल्टरनेटिव का भी नाम बदलें?';
$ec_lang['lpn_sm_make_current']='वर्तमान बनाएँ';
// Tips on greyed Scenario manager commands, saying why they are greyed (Perry, 2026-10-11).
$ec_lang['lpn_sm_current_already']='यह परिदृश्य पहले से वर्तमान परिदृश्य है।';
$ec_lang['lpn_sm_none_selected']='पहले वृक्ष में कोई मद चुनें।';
$ec_lang['lpn_sm_base_named']='वृक्ष के आधार का नाम नहीं बदला जाता।';
$ec_lang['lpn_sm_merge_up']='ऊपर मिलाएँ';
$ec_lang['lpn_sm_merge_up_tip']='चुने हुए ऑल्टरनेटिव के अपने मानों को वृक्ष में उसके ऊपर के किसी ऑल्टरनेटिव में ले जाएँ। चुना हुआ ऑल्टरनेटिव तब वे मान पैरेंट से पाता है।';
$ec_lang['lpn_sm_merge_up_root']='आधार ऑल्टरनेटिव के ऊपर कुछ नहीं है जिसमें मिलाया जाए।';
$ec_lang['lpn_sm_merge_none']='ऑल्टरनेटिव {name} के पास मिलाने के लिए कोई अपना मान नहीं है।';
$ec_lang['lpn_sm_merge_pick']='{name} के अपने मान किस ऑल्टरनेटिव में मिलाएँ? उसका पैरेंट पहले सूचीबद्ध है।';
$ec_lang['lpn_sm_merge_ask']='{name} के अपने मान ({n}) ऊपर {target} में ले जाएँ? उसके बाद वह उन्हें अपना बनाने की जगह पैरेंट से पाएगा। आप इसे पूर्ववत कर सकते हैं।';
$ec_lang['lpn_sm_merge_skipped']='{between} भी इन मानों को अपना बनाता है। उसे छोड़ दिया गया है और बदला नहीं गया, इसलिए {name} इन्हें {target} से नहीं, {between} से पढ़ेगा:';
$ec_lang['lpn_sm_merge_line']='{asset}: {property}';
$ec_lang['lpn_sm_copy_up']='ऊपर कॉपी करें';
$ec_lang['lpn_sm_copy_up_tip']='चुने हुए ऑल्टरनेटिव के अपने मानों को वृक्ष में उसके ऊपर के किसी ऑल्टरनेटिव में कॉपी करें। चुना हुआ ऑल्टरनेटिव अपने मान रखता है।';
$ec_lang['lpn_sm_copy_up_root']='आधार ऑल्टरनेटिव के ऊपर कुछ नहीं है जिसमें कॉपी किया जाए।';
$ec_lang['lpn_sm_copy_none']='ऑल्टरनेटिव {name} के पास कॉपी करने के लिए कोई अपना मान नहीं है।';
$ec_lang['lpn_sm_copy_pick']='{name} के अपने मान किस ऑल्टरनेटिव में कॉपी करें? उसका पैरेंट पहले सूचीबद्ध है।';
$ec_lang['lpn_sm_copy_ask']='{name} के अपने मान ({n}) ऊपर {target} में कॉपी करें? {name} उन्हें अपने मानों के रूप में रखता है। आप इसे पूर्ववत कर सकते हैं।';
$ec_lang['lpn_sm_copy_skipped']='{between} भी इन मानों को अपना बनाता है। उसे छोड़ दिया गया है और बदला नहीं गया, इसलिए वह इनके लिए अपने मान रखता है:';
$ec_lang['lpn_sm_list_overrides']='अपने मानों का प्रबंधक…';
$ec_lang['lpn_sm_list_overrides_tip']='परिदृश्य के अपने मानों को श्रेणी के अनुसार सूचीबद्ध करें, हर एक के साथ वह पैरेंट से मिला मान जिसे वह बदलता है, और उनमें से किसी को भी हटाएँ।';
$ec_lang['lpn_sm_list_overrides_none']='इस परिदृश्य का कोई अपना मान नहीं है।';
$ec_lang['lpn_ovl_title']='अपने मानों का प्रबंधक: {name}';
$ec_lang['lpn_ovl_note']='ये वे मान हैं जो यह परिदृश्य अपने उपयोग किए ऑल्टरनेटिव में स्वयं तय करता है, हर एक के साथ वह मान जिसे वह बदलता है। जो मान यह विरासत में पाता है वे न सूचीबद्ध होते हैं, न गिने जाते हैं। विरासत में मिला मान लौटाने के लिए अपना मान हटाएँ; पूर्ववत करें इसे वापस कर देता है। मानचित्र पर तत्व तक जाने के लिए कोई ID चुनें।';
$ec_lang['lpn_ovl_clear_selected']='चयनित अपने मान हटाएँ';
$ec_lang['lpn_ovl_clear_all']='सभी अपने मान हटाएँ';
$ec_lang['lpn_ovl_clear_all_ask']='{name} के सभी अपने मान ({n}) हटाएँ? हर मान पैरेंट से मिले मान पर लौट आता है। पूर्ववत करें इसे वापस करता है।';
$ec_lang['lpn_ovl_pick_tip']='इस अपने मान को चयनित अपने मान हटाएँ बटन के लिए चुनें।';
$ec_lang['lpn_ovl_bubble_off']='मानचित्र पर नहीं';
$ec_lang['lpn_ovl_bubble_moved']='{quantity}, हटाया या आकार बदला';
$ec_lang['lpn_ovl_group']='{category}: {alternative}';
$ec_lang['lpn_ovl_col_override']='अपना मान';
$ec_lang['lpn_ovl_col_inherited']='पैरेंट से मिला मान';
$ec_lang['lpn_ovl_col_inherited_tip']='वह मान जो यह परिदृश्य अपने मान के बिना पढ़ता है: ऑल्टरनेटिव के पैरेंट का मान, या आधार का मान।';
$ec_lang['lpn_ovl_same']='(समान)';
$ec_lang['lpn_ovl_same_tip']='पैरेंट से मिले मान के बराबर। यह फिर भी अपना मान है, और गिना जाता है।';
$ec_lang['lpn_sm_help']='परिदृश्य और ऑल्टरनेटिव कैसे काम करते हैं:\n\nबेसिक मोड में, ऑल्टरनेटिव छिपे और स्वचालित रहते हैं, और सभी नए परिदृश्य आधार परिदृश्य के चाइल्ड होते हैं।\n\nबेसिक मोड बंद होने पर, एक जटिल विरासत वृक्ष उपलब्ध होता है, और ऑल्टरनेटिव परिदृश्यों के बीच साझा किए जा सकते हैं। लेकिन जब नए ऑल्टरनेटिव संबंध की आवश्यकता हो (उपयोगकर्ता के सक्रिय प्रबंधन के अभाव में) तब संपादनों का डिफ़ॉल्ट व्यवहार वर्तमान परिदृश्य जैसे नाम का एक ऑल्टरनेटिव बनाना है, जो हर परिदृश्य को ऑल्टरनेटिव का उसका अपना अलग समूह देता है।\n\nगुण और सेटिंग्स ऑल्टरनेटिव श्रेणियों के हैं, जो परिदृश्य और ऑल्टरनेटिव तालिका के स्तंभों के रूप में और परिदृश्य प्रबंधक में प्रबंधन विकल्पों के रूप में दिखाई देती हैं।\n\nअपने मान परिदृश्यों में बनाए जाते हैं, पर वास्तव में वे परिदृश्य से जुड़े संबंधित ऑल्टरनेटिव के होते हैं; इसलिए परिदृश्य अपने ऑल्टरनेटिव की एक खिड़की जैसा है। परिदृश्यों से ऑल्टरनेटिव के संबंध परिदृश्य प्रबंधक के दूसरे फलक में या निचले फलक की परिदृश्य तालिका में प्रबंधित किए जाते हैं। नया परिदृश्य बनाने से कोई ऑल्टरनेटिव नहीं बनता; नया परिदृश्य अपने पैरेंट के ऑल्टरनेटिव तब तक उपयोग करता है जब तक ऐसे अपने मान नहीं बनाए जाते जिनके लिए नए ऑल्टरनेटिव चाहिए। जब किसी परिदृश्य में अपने मान बनाए जाते हैं, तो वे उस परिदृश्य के संबंधित ऑल्टरनेटिव में रखे जाते हैं; यदि परिदृश्य के पास ऐसा ऑल्टरनेटिव नहीं है, तो परिदृश्य के नाम से नया ऑल्टरनेटिव बनाया जाता है।\n\nउदाहरण: आप "Figure: Node and link IDs" परिदृश्य बनाते हैं और एक टेक्स्ट को संपादित करके "Node and Link IDs" लिखते हैं। परिदृश्य बनाते समय कोई ऑल्टरनेटिव नहीं बनता। पर जिस क्षण आप टेक्स्ट सहेजते हैं, "Figure: Node and link IDs" नाम का एक टेक्स्ट ऑल्टरनेटिव टेक्स्ट मान के अपने मान के साथ बन जाता है। बेसिक मोड में, आप इसे परिदृश्य में ही एक अपने मान के रूप में देखते हैं।\n\nगुण कॉपी करें केवल अपने मान कॉपी करता है। आधार के अलावा किसी भी परिदृश्य में, यह केवल वे अपने मान कॉपी करता है जो उस परिदृश्य में तत्व के पास हैं।\n\nपरिदृश्यों का प्रबंधन कैसे करें:\n\n- उसका वृक्ष दिखाने के लिए सबसे ऊपर की सूची में परिदृश्य या कोई ऑल्टरनेटिव श्रेणी चुनें।\n\n- चाइल्ड जोड़ें से चुने गए आइटम का चाइल्ड बनाएँ। आधार जोड़ें एक और आधार जोड़ता है, जो अभी के आधार की प्रति के रूप में शुरू होता है; आधार के बाद के संपादन उसे नहीं बदलते। नया चाइल्ड अपने पैरेंट के नाम पर रखा जाता है; नाम बदलने के लिए नाम टाइप करें। कॉपी करें चुने गए ऑल्टरनेटिव की प्रति बनाता है। ऊपर मिलाएँ चुने गए ऑल्टरनेटिव के अपने मान उसके ऊपर के किसी ऑल्टरनेटिव में ले जाता है, जिसे नाम से चुना जाता है, और चुना गया ऑल्टरनेटिव तब उन्हें विरासत में पाता है; यह पहले ऐसे किसी मान का नाम बताता है जिसे उसके द्वारा छोड़ा गया ऑल्टरनेटिव भी बदलता है, जो नहीं बदला जाता। परिदृश्य कॉपी करने के लिए, बेसिक मोड में परिदृश्य मेनू में परिदृश्य कॉपी करें का उपयोग करें; यह परिदृश्य के अपने मान उन ऑल्टरनेटिव के साथ कॉपी करता है जिनमें वे हैं। आधार जोड़ें और परिदृश्य कॉपी करें दोनों ऑल्टरनेटिव बनाते हैं: आधार जोड़ें हर उस श्रेणी में नए आधार के लिए एक आधार ऑल्टरनेटिव बनाता है जिसमें मान हैं, और परिदृश्य कॉपी करें हर उस ऑल्टरनेटिव के लिए, जिसमें परिदृश्य के अपने मान हैं, प्रति के नाम का नया ऑल्टरनेटिव बनाता है।\n\n- किसी आइटम को दूसरे पर खींचें ताकि वह उस आइटम का चाइल्ड बन जाए। नए पैरेंट पर ले जाया गया परिदृश्य उससे वह सब कुछ विरासत में पाता है जिसे उसने नहीं बदला है; जिसे उसने बदला है वह नहीं बदलता। क्रम बदलने के लिए किसी आइटम को दो आइटमों के बीच खींचें।\n\n- किसी आइटम को चुनने के लिए उस पर क्लिक करें। चुने गए आइटम का नाम बदलने के लिए F2 दबाएँ या नाम बदलें चुनें। परिदृश्य का नाम बदलने पर पूछा जाता है कि क्या उसके नाम वाले ऑल्टरनेटिव का भी नाम बदलना है; बेसिक मोड में वे बिना पूछे उसके साथ बदले जाते हैं। किसी परिदृश्य को वर्तमान बनाने के लिए उस पर डबल-क्लिक करें या Enter दबाएँ। किसी आइटम को सिमटाने या फैलाने के लिए उसके बगल का तीर क्लिक करें या बायाँ या दायाँ दबाएँ। बटनों जैसे ही आदेशों के लिए किसी आइटम पर राइट-क्लिक करें।\n\n- चुने गए आइटम को हटाने के लिए Delete दबाएँ या घटाव बटन क्लिक करें। उपयोग में आने वाला आइटम नहीं हटाया जाता, और संदेश बताता है कि कौन उसे उपयोग करता है। बेसिक मोड बंद होने पर परिदृश्य हटाने से उसके उपयोग किए ऑल्टरनेटिव रखे जाते हैं। बेसिक मोड चालू होने पर परिदृश्य हटाने से उसके वे सभी ऑल्टरनेटिव भी हट जाते हैं जिन्हें कोई अन्य परिदृश्य उपयोग नहीं करता।\n\n- किसी परिदृश्य से दूसरा ऑल्टरनेटिव, आधार सहित, उपयोग कराने के लिए, उसे परिदृश्य प्रबंधक के दूसरे फलक या परिदृश्य तालिका में परिदृश्य की पंक्ति में चुनें। साझा ऑल्टरनेटिव में किया गया अपना मान उसे उपयोग करने वाले हर परिदृश्य को बदल देता है।';
$ec_lang['lpn_sm_delete_alt_ask']='ऑल्टरनेटिव {name} हटाएँ?';
$ec_lang['lpn_sm_in_use']='{item}\nको हटाया नहीं जा सकता, क्योंकि इसका उपयोग यहाँ हो रहा है:\n{list}';
$ec_lang['lpn_sm_alt_delete_has_children']='ऑल्टरनेटिव {name} हटाया नहीं जा सकता क्योंकि उसके चाइल्ड हैं: {list}। पहले उन्हें हटाएँ, या किसी दूसरे पैरेंट के नीचे ले जाएँ।';
$ec_lang['lpn_sm_item_scenario']='परिदृश्य {name}';
$ec_lang['lpn_sm_item_alternative']='ऑल्टरनेटिव {name}';
$ec_lang['lpn_sm_name_taken']='नाम {name} इस वृक्ष में पहले से उपयोग में है।';
$ec_lang['lpn_sm_cycle']='{name} को उसके अपने ही चाइल्ड के नीचे नहीं ले जाया जा सकता।';
$ec_lang['lpn_sm_used_by']='उपयोग करने वाले परिदृश्य: {n}';
$ec_lang['lpn_sm_used_by_tip']='उपयोग करने वाले: {list}';
$ec_lang['lpn_sm_used_by_none']='किसी परिदृश्य द्वारा उपयोग नहीं';
$ec_lang['lpn_sm_tree_all']='सभी';
$ec_lang['lpn_sm_tree_unused']='सभी अनुपयुक्त';
$ec_lang['lpn_sm_unused_none']='कोई नहीं';
$ec_lang['lpn_sm_all_row_tip']='इसे इसकी श्रेणी के वृक्ष में खोलने के लिए डबल-क्लिक करें।';
$ec_lang['lpn_sm_compare_tip']='परिदृश्य तुलना में शामिल करें';
$ec_lang['lpn_sm_inherited']='पैरेंट से मिला';
$ec_lang['lpn_sm_shared_note']='इनके साथ साझा: {list}';
$ec_lang['lpn_scncmp_none_checked']='तुलना के लिए किसी परिदृश्य पर टिक नहीं है। परिदृश्य प्रबंधक में परिदृश्यों पर टिक करें।';
$ec_lang['lpn_time_scn_overrides']='परिदृश्य के अपने मान:';
$ec_lang['lpn_settings_table_major']='मुख्य शीर्षक';
$ec_lang['lpn_settings_table_minor']='उप-शीर्षक';
$ec_lang['lpn_settings_table_category']='श्रेणी';
// The Settings table's third heading level, between Minor heading and Setting: the label field, coloured
// field, asset or custom property a group of settings belongs to (Tom, 2026-10-07: "We could call it
// 'Owner'.").
$ec_lang['lpn_settings_table_owner']='स्वामी';
$ec_lang['lpn_settings_table_setting']='सेटिंग';
$ec_lang['lpn_settings_table_yes']='हाँ';
$ec_lang['lpn_settings_table_no']='नहीं';
$ec_lang['lpn_settings_row_of']='{setting}, {member}';
$ec_lang['lpn_settings_row_labels_field']='{labels}: {field}';
$ec_lang['lpn_settings_row_labels_part']='{labels}: {field}, {part}';
$ec_lang['lpn_settings_row_labels_customer']='ग्राहक लेबल';
$ec_lang['lpn_settings_row_label_before']='पहले का टेक्स्ट';
$ec_lang['lpn_settings_row_label_after']='बाद का टेक्स्ट';
// A label field's settings, named in the Setting column with the field itself in the Owner column
// (Tom, 2026-10-07: "Symbology.Node labels.ID.Is Active", "Show order", "Drop order"). Whether the
// value appears on the label at all; where it sits on the label (1 first); which value is given up
// first when labels crowd (1 first).
$ec_lang['lpn_settings_row_label_on']='सक्रिय है';
$ec_lang['lpn_settings_row_label_show']='दिखाने का क्रम';
$ec_lang['lpn_settings_row_label_drop']='छोड़ने का क्रम';
// The Setting column of an ID prefix row; the asset it applies to is in the Owner column.
$ec_lang['lpn_settings_row_id_prefix']='ID उपसर्ग';
$ec_lang['lpn_settings_row_symbol_cap_multiple']='सबसे बड़ा प्रतीक, एक सामान्य पाइप लंबाई के गुणज के रूप में';
$ec_lang['lpn_settings_row_symbol_cap_percentile']='सामान्य पाइप लंबाई, सभी पाइप लंबाइयों के प्रतिशतक के रूप में';
$ec_lang['lpn_settings_row_contour_labels']='कंटूर लेबल';
$ec_lang['lpn_settings_row_check_freq']='स्थिति जाँच आवृत्ति';
$ec_lang['lpn_settings_row_max_check']='अधिकतम स्थिति जाँच';
$ec_lang['lpn_settings_row_status_report']='स्थिति रिपोर्ट';
$ec_lang['lpn_settings_row_pda_src']='फ़ाइल में बताए गए दाब-चालित विकल्प';
$ec_lang['lpn_settings_row_quality_option']='जल गुणवत्ता विकल्प, जैसा फ़ाइल उसे बताती है';
$ec_lang['lpn_settings_row_tolerance']='सटीकता (पुराने प्रोजेक्ट)';
$ec_lang['lpn_settings_row_emitter_exponent_old']='एमिटर घातांक (पुराने प्रोजेक्ट)';
$ec_lang['lpn_settings_row_elev_source_old']='स्तर स्रोत (पुराने प्रोजेक्ट)';
$ec_lang['lpn_settings_row_basemap']='आधार मानचित्र';
$ec_lang['lpn_settings_row_basemap_last']='लौटने के लिए आधार मानचित्र';
$ec_lang['lpn_settings_row_customer_max_width']='ग्राहक लेबल तब दिखाएँ जब मानचित्र की चौड़ाई इतनी या इससे कम पर ज़ूम किया हो';
$ec_lang['lpn_settings_row_quality_step']='जल गुणवत्ता समय चरण';
$ec_lang['lpn_settings_row_view']='मानचित्र दृश्य (केंद्र और स्केल)';
$ec_lang['lpn_settings_row_bubbles']='मानचित्र पर समय शृंखला ग्राफ';
$ec_lang['lpn_settings_row_contour_fill']='कंटूर भराव';
$ec_lang['lpn_settings_row_contour_opacity']='कंटूर भराव की अपारदर्शिता';
$ec_lang['lpn_settings_row_contour_interval']='कंटूर अंतराल';
$ec_lang['lpn_settings_row_contour_buffer']='कंटूर बफ़र';
$ec_lang['lpn_settings_row_contour_terrain']='नोडों के बीच की ज़मीन का कंटूर, Mapbox DEM से';
$ec_lang['lpn_settings_row_new_asset']='नए तत्व: {setting}';
$ec_lang['lpn_settings_row_default']='{value} (डिफ़ॉल्ट)';
$ec_lang['lpn_settings_row_view_value']='केंद्र {x}, {y}; स्केल {s}';
$ec_lang['lpn_settings_held_in']='{scenario} में अपना मान।';
$ec_lang['lpn_settings_view_center']='मानचित्र केंद्र';
$ec_lang['lpn_settings_view_scale']='मानचित्र स्केल';
$ec_lang['lpn_settings_view_scale_tip']='मानचित्र के केंद्र पर स्केल, 1:N के रूप में। उस स्केल पर ज़ूम करने के लिए 1:2000, या केवल 2000, टाइप करें।';
$ec_lang['lpn_settings_view_top_left']='ऊपरी बायाँ कोना';
$ec_lang['lpn_settings_view_bottom_right']='निचला दायाँ कोना';
$ec_lang['lpn_settings_view_save']='इस दृश्य को इस परिदृश्य में सहेजें';
$ec_lang['lpn_settings_view_save_tip']='यह मानचित्र केंद्र और स्केल खुले परिदृश्य में रखता है, ताकि उस परिदृश्य को खोलने पर मानचित्र यहाँ आ जाए। इसके बाद मानचित्र हिलाने से तब तक कुछ नहीं बदलता जब तक आप इसे फिर से न दबाएँ। फिर से {base} दृश्य का अनुसरण करने के लिए अपना मान हटाएँ।';
$ec_lang['lpn_settings_row_basemap_osm']='सड़क मानचित्र';
$ec_lang['lpn_settings_row_basemap_satellite']='उपग्रह चित्र';
$ec_lang['lpn_settings_row_basemap_topo']='टोपो मानचित्र';
$ec_lang['lpn_settings_units_one_project']='इकाइयाँ हर परिदृश्य में एक जैसी हैं।';
$ec_lang['lpn_settings_restore_base_only']='डिफ़ॉल्ट पुनर्स्थापित करने के लिए आधार पर जाएँ।';
$ec_lang['lpn_alt_cat_physical']='भौतिक';
$ec_lang['lpn_alt_cat_demand']='माँग';
$ec_lang['lpn_alt_cat_topology']='सक्रिय टोपोलॉजी';
$ec_lang['lpn_alt_cat_topology_tip']='तत्व सक्रियण';
$ec_lang['lpn_alt_cat_initial']='प्रारंभिक सेटिंग्स';
$ec_lang['lpn_alt_cat_constituent']='घटक';
$ec_lang['lpn_alt_cat_fireflow']='फायर फ्लो';
$ec_lang['lpn_alt_cat_energy']='ऊर्जा लागत';
$ec_lang['lpn_alt_cat_text']='टेक्स्ट';
$ec_lang['lpn_alt_cat_presentation']='प्रस्तुति';
// Edited by TGH 2026-09-07
// Task 721: the scenarios every new project starts with. Keep the leading number: the list sorts
// by name, and the numbers hold Tom's order in every language.
$ec_lang['lpn_scenario_preset_flow_static']='1. प्रवाह परीक्षण: स्थिर';
$ec_lang['lpn_scenario_preset_flow_static_tip']='डिज़ाइन नेटवर्क के लिए 0 प्रवाह पर प्रवाह परीक्षण अंशांकन। इस परिदृश्य में सभी जंक्शनों की माँग 0 रखें।';
$ec_lang['lpn_scenario_preset_flow_mid']='2. प्रवाह परीक्षण: मध्य';
$ec_lang['lpn_scenario_preset_flow_mid_tip']='डिज़ाइन नेटवर्क के लिए पहले दर्ज किए गए प्रवाह पर प्रवाह परीक्षण अंशांकन। इस परिदृश्य में बहते जंक्शन की माँग को मापे गए पहले प्रवाह के बराबर और अन्य सभी जंक्शनों की माँग को 0 रखें।';
$ec_lang['lpn_scenario_preset_flow_max']='3. प्रवाह परीक्षण: अधिकतम';
$ec_lang['lpn_scenario_preset_flow_max_tip']='डिज़ाइन नेटवर्क के लिए दर्ज किए गए अधिकतम प्रवाह पर प्रवाह परीक्षण अंशांकन। इस परिदृश्य में बहते जंक्शन की माँग को मापे गए अधिकतम प्रवाह के बराबर और अन्य सभी जंक्शनों की माँग को 0 रखें।';
$ec_lang['lpn_scenario_preset_average_day']='4. औसत दिन';
$ec_lang['lpn_scenario_preset_average_day_tip']='माँग गुणक 1: हर माँग वैसी ही जैसी दर्ज की गई, जिसे औसत दिन की माँग माना जाता है।';
$ec_lang['lpn_scenario_preset_max_day']='5. अधिकतम दिन';
$ec_lang['lpn_scenario_preset_mult_tip']='माँग गुणक {mult} गुना औसत दिन, एक प्लेसहोल्डर मान। अधिकांश प्रणालियाँ {lo} और {hi} के बीच आती हैं (National Research Council, 2006)। जिस प्रणाली का मॉडल बनाया जा रहा है उसका मान सेटिंग्स, गणना, हाइड्रॉलिक्स, माँग गुणक में सेट करें।';
$ec_lang['lpn_scenario_preset_peak_hour']='6. पीक घंटा';
$ec_lang['lpn_delete_drops_overrides']='इस तत्व को हटाने से इसके परिदृश्य के अपने मान ({n}) भी हट जाएँगे। जारी रखें?';
$ec_lang['lpn_push_base_only']='यह क्रिया स्वयं चित्र को बदलती है, इसलिए यह केवल {base} में ही की जा सकती है। {base} पर स्विच करें और फिर से प्रयास करें।';
$ec_lang['lpn_field_active']='सक्रिय है?';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_active_tip']='तत्व को ड्रॉइंग में रखते हुए नेटवर्क से बाहर रखने के लिए इस बॉक्स का चयन हटाएँ: इसे धूसर दिखाया जाता है और सॉल्वर इसे अनदेखा करता है। किसी परिदृश्य में पाइप को इसी तरह सक्रिय या निष्क्रिय किया जाता है।';
// ---- Task 412: a Base-wide property SAYS it is Base-wide ----
// Shown only inside a scenario, on the rows that have no "Only in this scenario" box, so the two
// states are read the same way. Before this, a Base-wide row was announced by an ABSENCE, and an
// absence cannot be told from an oversight (Tom, 2026-08-17: "How do they know, other than trial
// and error, that position applies to all?"). Static text, never a permanently-unticked box.
// Carries the sentence Task 338 owes: the drawing belongs to the network, not to the scenario.
// A scenario is a set of water values; two scenarios of one network must look the same, or you
// cannot compare them.
$ec_lang['lpn_settings_emitter_exponent']='एमिटर घातांक';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_emitter_exponent_tip']='स्प्रिंकलर और रिसाव के लिए EPANET के उत्सर्जक समीकरण में घातांक: प्रवाह = गुणांक x दाब, इस घातांक तक। यह परिणामों को केवल उन नोड पर प्रभावित करता है जिनका उत्सर्जक गुणांक है।';
// The Settings panel's Computation section (Tom, 2026-08-10). "Computation", not "Solver": what the
// two rows under it decide is the arithmetic the user gets, and "solver" names the internals.
$ec_lang['lpn_elev_dem_sample']='DEM पढ़ें';
$ec_lang['lpn_elev_dem_sample_tip']='इस नोड पर DEM का स्तर पढ़ता है और उसे नीचे दिखाता है। स्तर बॉक्स में कुछ नहीं बदलता। क्षैतिज DEM रिज़ॉल्यूशन धरती के अधिकांश हिस्से में लगभग 30 मीटर है, और जहाँ बेहतर डेटा उपलब्ध है वहाँ इससे बारीक है।';
$ec_lang['lpn_elev_dem_use']='DEM उपयोग करें';
$ec_lang['lpn_elev_dem_use_tip']='इस नोड पर DEM के स्तर को ऊपर दिए गए स्तर बॉक्स में डालता है, जो वहाँ पहले से है उसकी जगह लेते हुए। यदि DEM अभी तक पढ़ा नहीं गया है तो यह पहले उसे पढ़ता है। एक Undo इसे वापस कर देता है।';
$ec_lang['lpn_elev_dem_none']='इस नोड के लिए DEM में कोई स्तर नहीं है।';
$ec_lang['lpn_elev_dem_said']='Mapbox DEM स्तर: {v} {u}।';
$ec_lang['lpn_settings_elev_source']='स्तर स्रोत';
$ec_lang['lpn_settings_elev_source_tip']='2026 में Mapbox DEM की सटीकता, पहले क्षैतिज फिर ऊर्ध्वाधर: अमेरिका में 1–10 m और 1 m से कम, यूरोप और जापान में 2–10 m और 1–3 m, विश्व स्तर पर 30 m और 10–16 m, तथा ध्रुवों पर 90 m और 16 m से अधिक।';
$ec_lang['lpn_settings_elev_source_typed']='टाइप किया गया मान';
$ec_lang['lpn_settings_elev_source_dem']='मैपबॉक्स DEM';
$ec_lang['lpn_settings_accuracy']='सटीकता';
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
$ec_lang['lpn_settings_default_is']='डिफ़ॉल्ट {n} है।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_accuracy_tip']='अभिसरण सीमा जिसे सॉल्वर को रुकने से पहले प्राप्त करना होता है, एक ट्रायल से अगले तक प्रवाह में कुल परिवर्तन के रूप में मापी जाती है, जिसे लिंकों में कुल प्रवाह से विभाजित किया जाता है। छोटी संख्या अधिक सटीक होती है और अधिक समय लेती है।';
$ec_lang['lpn_settings_specific_gravity']='विशिष्ट गुरुत्व';
// **THE PASHTO COLLISION THIS ANSWERS IS REAL AND IS INSIDE PASHTO** (sprint 584-wave1). ps renders
// this key with the word غلظت, which carries BOTH viscosity/thickness AND concentration -- so it
// collided with the word the same sprint used for lpn_result_concentration, on the same screen.
// Tom approved a synonym on 2026-09-06. **HIS FIRST WORDING WAS 'Relative rate of diffusion' and it
// is NOT what shipped**: that is diffusivity, and this key is viscosity. He was given a friction
// entry that quoted a translator's mistaken description of the key without anyone checking it
// against this file -- so the note below says what the number IS and what it is NOT, because two
// separate readers have now reached for a transport coefficient on a fluid property.
$ec_lang['lpn_settings_trials']='अधिकतम ट्रायल';
$ec_lang['lpn_settings_trials_tip']='अभिसरित न होने वाले नेटवर्क पर सॉल्वर के रुकने से पहले ट्रायल की अधिकतम संख्या।';
// **THE REST OF EPANET'S HYDRAULIC OPTIONS GET A ROW EACH** (Tom, 2026-08-29: *"every setting from
// EPANET must be added and implemented unless research says otherwise"*). Written in OUR words and
// not EPANET's -- there is no "Unbalanced" or "DampLimit" on the page, because a name only a person
// who already reads .inp files can parse teaches nobody anything.
//
// **EACH TIP SAYS WHICH SOLVER READS THE BOX, AND THAT IS THE LOAD-BEARING SENTENCE.** These five
// act inside EPANET's iteration and the built-in solver has no equivalent term, so a user who does
// not know which engine is answering cannot tell a control that did nothing from a setting that had
// no effect. Saying it in the tip is cheaper than a second Settings section, and honest.
$ec_lang['lpn_settings_unbalanced']='यदि यह अभिसरित नहीं होता';
$ec_lang['lpn_settings_unbalanced_tip']='उस नेटवर्क के लिए कार्रवाई जिसके ट्रायल समाप्त हो गए हैं और जो अभी भी अभिसरित नहीं हुआ है। अतिरिक्त ट्रायल की अनुमति देने से अक्सर अभिसरण हो जाता है। रोकने पर अंतिम ट्रायल जैसा है वैसा रिपोर्ट होता है, जो हल नहीं है।';
$ec_lang['lpn_settings_unbalanced_continue']='अतिरिक्त ट्रायल की अनुमति दें';
$ec_lang['lpn_settings_unbalanced_stop']='रोकें और अंतिम ट्रायल रिपोर्ट करें';
$ec_lang['lpn_settings_unbalanced_trials']='रिपोर्ट करने से पहले अतिरिक्त ट्रायल';
$ec_lang['lpn_settings_unbalanced_trials_tip']='ऊपर के अधिकतम के समाप्त होने के बाद, अंतिम ट्रायल रिपोर्ट किए जाने से पहले, अनुमत और ट्रायल की संख्या।';
$ec_lang['lpn_settings_head_error']='हेड त्रुटि सीमा';
$ec_lang['lpn_settings_head_error_tip']='सॉल्वर को रुकने से पहले पास करना होने वाला एक अतिरिक्त परीक्षण: किसी भी एक पाइप में बची हुई सबसे बड़ी हेड त्रुटि। शून्य का मतलब है कि यह परीक्षण लागू न करें। केवल EPANET सॉल्वर यह बॉक्स पढ़ता है।';
$ec_lang['lpn_settings_flow_change']='प्रवाह परिवर्तन सीमा';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_flow_change_tip']='सॉल्वर को रुकने से पहले पास करना होने वाला एक अतिरिक्त परीक्षण: किसी भी एक पाइप के प्रवाह में एक ट्रायल से अगले तक का अधिकतम बदलाव। शून्य का मतलब है कि यह परीक्षण लागू न करें। केवल EPANET सॉल्वर यह बॉक्स पढ़ता है।';
$ec_lang['lpn_settings_damp_limit']='डैम्पिंग यहाँ से शुरू होती है';
$ec_lang['lpn_settings_damp_limit_tip']='वह सटीकता जिस पर सॉल्वर छोटे कदम लेना शुरू करता है, जो एक दोलन करते नेटवर्क को अभिसरित होने में मदद कर सकता है। शून्य का मतलब है कि सॉल्वर कभी डैम्प नहीं करता। केवल EPANET सॉल्वर यह बॉक्स पढ़ता है।';
$ec_lang['lpn_settings_option_unset']='नहीं बताया गया';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_demand_multiplier_tip']='नेटवर्क की हर माँग पर एक साथ लागू होने वाला एक गुणक। हर परिदृश्य का अलग मान हो सकता है, इसलिए केवल इस सेटिंग को बदलकर औसत दिन, अधिकतम दिन या पीक घंटा बनाया जा सकता है।';
$ec_lang['lpn_settings_engine_native']='जहाँ संभव हो बिल्ट-इन सॉल्वर उपयोग करें';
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
$ec_lang['lpn_settings_engine_native_tip']='बिल्ट-इन सॉल्वर उपयोग करने के लिए इसे चुनें। अन्यथा US EPA का EPANET सॉल्वर उपयोग होता है। बिल्ट-इन सॉल्वर पेज द्वारा बनाया गया हर नेटवर्क चलाता है, जिसमें विस्तारित अवधि सिमुलेशन और EPANET-MSX विश्लेषण भी शामिल हैं, और स्टेटस बार बताता है कि कौन सा सॉल्वर उपयोग हुआ। जो इनपुट EPANET स्वीकार नहीं करता, उसे बिल्ट-इन सॉल्वर भी स्वीकार नहीं करता, और स्टेटस बार उसकी सूचना देता है। EPANET सॉल्वर पहली बार उपयोग होने पर लगभग 650 KB डाउनलोड होता है और फिर इस डिवाइस पर रखा जाता है।';
$ec_lang['lpn_engine_loading']='EPANET सॉल्वर लोड हो रहा है…';
$ec_lang['lpn_engine_failed']='EPANET सॉल्वर लोड नहीं हो सका। इसके बजाय बिल्ट-इन सॉल्वर दिखाया जा रहा है।';
$ec_lang['lpn_engine_failed_why']='{reason} इसके बजाय बिल्ट-इन सॉल्वर दिखाया जा रहा है।';
// Said out loud, never silently: the user picked the built-in solver and this network was sent to
// the EPANET solver anyway, because it holds a valve the built-in solver does not calculate. The
// setting is not changed, so removing the valve puts the page straight back on the chosen engine.
$ec_lang['lpn_unit_unknown']='इस ड्राइंग में ऐसी इकाई बताई गई है जिसे यह पृष्ठ समर्थित नहीं करता: {unit}। सभी मान जैसे आयात हुए वैसे ही रखे और दिखाए गए हैं, और कुछ नहीं बदला गया। इकाई समर्थित होने तक कुछ भी परिकलित नहीं किया जा सकता, क्योंकि उसका रूपांतरण गुणक अज्ञात है।';
$ec_lang['lpn_engine_manning_note']='नोट: मैनिंग खुरदरापन के साथ, EPANET मैनिंग समीकरण के स्थिरांक को पूर्णांकित करता है, इसलिए हेड हानि सटीक रूप की तुलना में लगभग 0.6% कम आती है।';
// ---- EPANET said no (ROADMAP Task 471) -------------------------------------------------------
// Three sentences for three different facts, on the model of lpn_unit_unknown: what would not
// happen, what the solver itself objected to, and where the numbers on screen actually came from.
// A user told only the first goes looking for a broken pipe; a user told none of them -- which is
// what shipped until now -- reads our own solver's answer as EPANET's.
$ec_lang['lpn_engine_refused']='EPANET सॉल्वर ने इस नेटवर्क को अस्वीकार कर दिया, इसलिए रन शुरू नहीं हुआ।';
// {message} is EPANET's own text and is NOT translated: it names what the solver choked on, which
// is the only part a user can act on, and nothing of ours could reconstruct it.
$ec_lang['lpn_engine_refused_why']='EPANET सॉल्वर संदेश: {message}';
$ec_lang['lpn_engine_refused_fallback']='स्क्रीन पर दिख रही संख्याएँ इसके बजाय बिल्ट-इन सॉल्वर से आईं।';
// A run EPANET started and could not finish, for example when a tank empties and the junctions it
// fed have no other source (Error 110). {time} is the run time it stopped at, H:MM.
$ec_lang['lpn_time_run_stopped']='EPANET रन {time} पर विफल हो गया, इसलिए इसका कोई परिणाम नहीं है। सॉल्वर (रन) रिपोर्ट बताती है कि क्यों।';
$ec_lang['lpn_time_stat_stopped']='{statistic} नहीं दिखाया गया: रन अवधि के अंत से पहले रुक गया।';
$ec_lang['lpn_time_stopped_no_quality']='जल गुणवत्ता के परिणाम नहीं निकाले गए, क्योंकि गुणवत्ता विश्लेषण हाइड्रॉलिक रन समाप्त होने के बाद शुरू होता है।';
$ec_lang['lpn_energy_stopped']='EPANET रन अवधि के अंत से पहले रुक गया, इसलिए पंप ऊर्जा के परिणाम नहीं निकाले गए।';
$ec_lang['lpn_time_run_stopped_kept']='EPANET रन {time} पर रुक गया। परिणाम {solved} तक दिखाए गए हैं, जो उसका हल किया गया अंतिम चरण है, और उसके बाद कोई परिणाम नहीं दिखाया गया है। सॉल्वर (रन) रिपोर्ट बताती है कि क्यों।';
// Why a stopped run stopped, read from EPANET's own run report (R-402). {link} is the link EPANET
// had just closed, {tank} the tank at one end of it, {nodes} the ids of the nodes EPANET then could
// not solve for, comma-separated. Follows lpn_time_run_stopped or lpn_time_run_stopped_kept.
$ec_lang['lpn_time_run_cut_off']='EPANET ने {link} बंद कर दिया था और फिर {nodes} के लिए हल नहीं कर सका।';
$ec_lang['lpn_time_run_cut_off_full']='टैंक {tank} भरा हुआ था, इसलिए EPANET ने उसमें पानी जाने से रोकने के लिए {link} बंद कर दिया था, और फिर {nodes} के लिए हल नहीं कर सका। ऐसा तब हो सकता है जब भरे टैंक से पानी निकलने का कोई रास्ता न हो, जैसे जब हर माँग शून्य हो। शून्य से थोड़ी अधिक माँग, या टैंक का स्तर उसके अधिकतम से थोड़ा नीचे होना, इससे बचाता है।';
$ec_lang['lpn_time_run_cut_off_empty']='टैंक {tank} खाली था, इसलिए EPANET ने उसे और खाली होने से रोकने के लिए {link} बंद कर दिया था, और फिर {nodes} के लिए हल नहीं कर सका।';
// The run's own version of that last sentence: a period run has a moment and a tank level to name,
// and a one-moment solve does not, which is where the shared label stops.
$ec_lang['lpn_time_run_fell_back']='स्क्रीन पर दिख रही संख्याएँ इसके बजाय बिल्ट-इन सॉल्वर से आईं। यह एक बार में एक क्षण हल करता है, इसलिए यह केवल {time} पर का नेटवर्क है, जिसमें हर टैंक अपने प्रारंभिक स्तर पर है।';
// ---- controls we could not use (ROADMAP Task 466) ---------------------------------------------
// A control naming an element that is no longer drawn has to be left out -- EPANET rejects the
// whole network over one of them -- and {ids} names which, because "a control was ignored" with
// nothing to point at leaves the user reading every sentence they ever wrote.
// Edited by TGH 2026-09-07
$ec_lang['lpn_control_dangling_note']='ये नियंत्रण ऐसे तत्व का नाम लेते हैं जो अब इस प्रोजेक्ट में नहीं है, इसलिए इन्हें छोड़ दिया गया: {ids}';
$ec_lang['lpn_control_unreadable_note']='ये नियंत्रण पढ़े नहीं जा सके, इसलिए इन्हें छोड़ दिया गया: {ids}';
$ec_lang['lpn_control_inactive_note']='ये नियंत्रण ऐसे तत्व को संदर्भित करते हैं जो इस परिदृश्य में निष्क्रिय है, इसलिए इसके रन में अनदेखे किए जाते हैं: {ids}';
$ec_lang['lpn_rule_inactive_note']='ये नियम ऐसे तत्व को संदर्भित करते हैं जो इस परिदृश्य में निष्क्रिय है, इसलिए इसके रन में अनदेखे किए जाते हैं: {ids}';
$ec_lang['lpn_rule_dangling_note']='ये नियम एक ऐसे तत्व को संदर्भित करते हैं जो अब इस प्रोजेक्ट में नहीं है, इसलिए इस रन में इन्हें अनदेखा किया गया: {ids}';
$ec_lang['lpn_rule_unreadable_note']='ये नियम पढ़े नहीं जा सके, इसलिए इस रन में इन्हें अनदेखा किया गया: {ids}';
$ec_lang['lpn_settings_text_size']='टेक्स्ट आकार (पिक्सेल)';
// Symbols (node circles, pipe width, flow arrows, vertex handles) are sized as a MULTIPLE of the
// text size rather than in their own units (Tom, 2026-07-30), so one number changes how big
// everything on the map is and symbols follow the text into map-vs-screen units automatically.
$ec_lang['lpn_settings_symbol_size']='प्रतीक आकार (पिक्सेल)';
$ec_lang['lpn_settings_link_width']='लिंक लाइन चौड़ाई (पिक्सेल)';
// Task 549: turning the flow arrows off. "Flow direction" is the profession's own phrase and
// EPANET's own display option, so it is named rather than explained; the tip carries the two things
// the label cannot say, which are that the arrows only appear once there are results and that the
// setting travels with the project.
$ec_lang['lpn_settings_show_arrows']='प्रवाह दिशा तीर';
$ec_lang['lpn_settings_show_arrows_tip']='हर पाइप पर तीर बनाएँ जो दिखाए कि पानी किस दिशा में बह रहा है। तीर रन के बाद दिखते हैं, और उन्हें बंद करने से परिणाम नहीं बदलते।';
$ec_lang['lpn_settings_align_labels']='लिंक लेबल को लिंक रेखा के साथ संरेखित करें';
$ec_lang['lpn_settings_readability_bias']='लेबल पलटने से पहले ऊर्ध्वाधर से बाईं ओर कितनी डिग्री';
$ec_lang['lpn_settings_readability_bias_tip']='जब कोई लेबल ऊर्ध्वाधर से बाईं ओर इतनी डिग्री से अधिक झुके, तो उसे सीधा रखने के लिए पलट दें।';
$ec_lang['lpn_settings_mask_labels']='लेबलों के पीछे ठोस पृष्ठभूमि';
$ec_lang['lpn_settings_text_halo']='टेक्स्ट की रूपरेखा की चौड़ाई (टेक्स्ट आकार का प्रतिशत)';
$ec_lang['lpn_settings_text_halo_tip']='मानचित्र के टेक्स्ट के पीछे ठोस रूपरेखा की चौड़ाई, टेक्स्ट आकार के प्रतिशत के रूप में। यह तब लागू होती है जब लेबलों के पीछे ठोस पृष्ठभूमि चालू हो।';
// Task 408: dragging a label away from its node draws a leader line, and this pulls that line onto
// a round angle when the drag comes close to one. The values are numbers and the degree sign, which
// need no translation; "Off" borrows lpn_settings_legend_off, the same word for the same idea.
// **NOT "snap to grid"** -- nothing here snaps to a grid of positions, and a reader who has used a
// drawing program would expect exactly that from those words.
$ec_lang['lpn_settings_leader_snap']='लीडर लाइनों को तय कोणों पर स्नैप करें';
// Edited by TGH 2026-09-07
// **THE LABELING THRESHOLD** (Tasks 669 and 705). The row's name is Tom's own wording from the
// Task 705 restorations. Its capture button reuses lpn_settings_label_use_view, the customer
// row's key, because it is the same button doing the same thing. The placeholder is the only place
// on screen that says what a blank box means. The length unit is shown beside the box at run time.
$ec_lang['lpn_settings_label_max_width']='लेबल तभी दिखाएँ जब मानचित्र की चौड़ाई इतनी या इससे कम हो';
// **NO LONGER SAYS ANYTHING ABOUT SYMBOL SIZE** (Task 705, Tom, 2026-09-22: *"I'd prefer not to have
// two rules"*, removing the "piggyback" where a blank box here also decided where symbols stopped
// growing). That rule now lives entirely in lpn_settings_symbol_cap_tip below.
// **0 IS NEVER, IN THE CUSTOMER TIP'S OWN WORDING** (2026-09-23, replacing "Thematic map
// (colors only)"). See lpn_labels_customer_width_tip above for the pattern this follows.
// **LAST SENTENCE REMOVED** (Tom, 2026-09-23 (c): "similar to the all labels tip, but with the
// last sentence removed since it's misleading") -- "Text you placed yourself stays, and your label
// choices are kept either way" implied this row decides what survives, which it does not.
$ec_lang['lpn_settings_label_max_width_tip']='लेबल केवल तभी बनाए जाते हैं जब मानचित्र दृश्य इतना चौड़ा या इससे संकरा हो। हर ज़ूम पर उन्हें बनाने के लिए बॉक्स को खाली छोड़ें। किसी भी ज़ूम पर लेबल कभी न बनाने के लिए 0 टाइप करें।';
// **"ALWAYS SHOW", NOT "ALWAYS SHOW LABELS"** (Tom, 2026-09-23 (a)) -- shared as the placeholder
// for both the all-labels row above and the customer row (lpn_labels_customer_width_tip's row),
// so a word this generic does not need "labels" or "customer labels" to say what a blank box means.
$ec_lang['lpn_settings_label_always']='हमेशा दिखाएँ';
// **THE ONE MAXIMUM-SYMBOL-SIZE RULE** (Task 705, his own wording, 2026-09-22: *"Prevent nodes from
// scaling larger than __ times the length of the __ percentile pipe"*). Split across three keys
// because the row holds two number boxes; the row label is the leading fragment, `_mid` sits
// between the boxes and `_post` follows the second one (which is shown as a percentage, so "20"
// reads as "20% percentile pipe").
$ec_lang['lpn_settings_symbol_cap_sentence']='नोड्स को इससे बड़ा होने से रोकें {n} गुना, इस पाइप की लंबाई के {p} पर्सेंटाइल पाइप';
$ec_lang['lpn_settings_symbol_cap_tip']='जंक्शन तब अपना स्क्रीन आकार बनाए रखना बंद कर देते हैं जब उनका मानचित्र व्यास नेटवर्क की सभी पाइप लंबाइयों के इस पर्सेंटाइल पर पाइप की लंबाई का इतना गुना हो जाए। मानचित्र पर उस बिंदु से आगे, ज़ूम आउट करने पर जंक्शन, पाइप और अन्य प्रतीक स्क्रीन पर सिकुड़ते हैं। जलाशय और टैंक अपवाद हैं और हर ज़ूम पर अपना स्क्रीन आकार बनाए रखते हैं।';
// Fading the symbols (not the labels) is a LAYOUT aid: it lets a backdrop aerial or plan show
// through the network while you place nodes on top of it (Tom, 2026-07-30).
$ec_lang['lpn_settings_symbol_opacity']='प्रतीक अपारदर्शिता (0 से 1)';
// The counterpart control: fade the backdrop image so a busy or dark one stops swallowing the
// network drawn over it (Tom, 2026-07-30).
$ec_lang['lpn_settings_backdrop_opacity']='पृष्ठभूमि छवि अपारदर्शिता (0 से 1)';
// Task 617: a display-time filter on the street or satellite tiles only; the drawing and the credit are untouched.
$ec_lang['lpn_settings_basemap_style']='आधार मानचित्र शैली';
$ec_lang['lpn_basemap_style_normal']='सामान्य';
$ec_lang['lpn_basemap_style_muted']='मंद';
$ec_lang['lpn_basemap_style_faded']='फीका';
$ec_lang['lpn_basemap_style_grayscale']='ग्रेस्केल';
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
$ec_lang['lpn_settings_legend_position']='लेबल लेजेंड की स्थिति';
// ROADMAP Task 529. Tom, 2026-08-25, after a phone session: *"one of the legend placement options
// must be 'Off'... Especially the labels legend. With all the control we have given the user, the
// legend is of less value now compared to when we were distinguishing coloured numbers."*
// It sits in the placement dropdown, not beside it as a checkbox, because where the box goes and
// whether it goes anywhere are one decision.
$ec_lang['lpn_settings_legend_off']='कोई नहीं';
// Split from `lpn_settings_legend_off` 2026-09-02 (Task 573 Wave 0). One key served a legend
// POSITION list and a leader-snap ANGLE list; English 'Off' covers both and Spanish does not
// (Ninguno for a position, Desactivado for a switch), so one of the two selects was going to be
// wrong in most of the 26.
$ec_lang['lpn_settings_snap_off']='बंद';
$ec_lang['lpn_settings_legend_top_left']='ऊपर बाईं ओर';
$ec_lang['lpn_settings_legend_top_right']='ऊपर दाईं ओर';
$ec_lang['lpn_settings_legend_middle_left']='मध्य बाईं ओर';
$ec_lang['lpn_settings_legend_middle_right']='मध्य दाईं ओर';
$ec_lang['lpn_settings_legend_bottom_left']='नीचे बाईं ओर';
$ec_lang['lpn_settings_legend_bottom_right']='नीचे दाईं ओर';
$ec_lang['lpn_settings_color_node_field']='नोड रंग';
$ec_lang['lpn_settings_color_link_field']='पाइप रंग';
$ec_lang['lpn_settings_color_ramp']='रंग योजना';
$ec_lang['lpn_settings_color_credits']='श्रेय';
$ec_lang['lpn_color_ramp_epanet']='नीला से लाल (EPANET)';
$ec_lang['lpn_color_ramp_viridis']='बैंगनी से पीला (एक रंग को दूसरे से अलग पहचानना आसान)';
$ec_lang['lpn_color_ramp_gray']='हल्के से गहरे स्लेटी';
$ec_lang['lpn_settings_color_reverse']='रंगों का क्रम उलटें';
$ec_lang['lpn_color_none']='कोई रंग नहीं';
$ec_lang['lpn_settings_color_key_position']='रंग लेजेंड की स्थिति';
$ec_lang['lpn_settings_color_breaks']='रंग बैंड सीमाएँ';
$ec_lang['lpn_settings_color_equal_intervals']='समान अंतराल';
$ec_lang['lpn_settings_color_equal_counts']='समान गणना';
$ec_lang['lpn_settings_color_no_values']='अभी काम करने के लिए कोई मान नहीं है। पहले नेटवर्क हल करें।';
$ec_lang['lpn_confirm_restore_defaults']='सभी सेटिंग्स (ID उपसर्ग, आरंभिक मान, सॉल्वर सेटिंग्स, मानचित्र रूप-रंग, लेजेंड की स्थिति, और दिखाई देने वाले लेबल) को उनके मूल मानों पर रीसेट करें? आपका नेटवर्क नहीं बदलता। सेटिंग्स खुले हुए प्रोजेक्ट की होती हैं, इसलिए आपके अन्य प्रोजेक्ट अपनी अलग सेटिंग्स रखते हैं।';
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
$ec_lang['lpn_settings_wipe_btn']='फिर से नई शुरुआत करें';
$ec_lang['lpn_confirm_wipe']='फिर से नई शुरुआत करें, और इस पृष्ठ के लिए सहेजी गई हर चीज़ मिटा दें: हर प्रोजेक्ट, हर पृष्ठभूमि छवि, सभी सेटिंग्स, और आपकी इकाई पसंद? पृष्ठ बिल्कुल वैसे ही फिर से लोड होगा जैसे कोई बिल्कुल नया आगंतुक इसे देखता। इसे पूर्ववत नहीं किया जा सकता।';

// Share this calculation (ROADMAP Task 228). template_share_link and template_share_copied were
// RETIRED in Task 438 Wave 0: the duplicate control under the Printable Title is gone, the
// navbar's calc_copy_link is the only way to copy a link, and two labels for one behaviour would
// have invited 26 translators to invent a distinction the code does not have. This one survives
// because lib/Menus.lib.php still reads it for the manual-copy box.
$ec_lang['template_share_manual']='यह लिंक कॉपी करें:';

// Extended-period simulation: the clock, the run, and the control that steps through it
// (ROADMAP Task 248 and its 248.01 child). The seven settings keep EPANET's own names, because a
// reader who has used EPANET recognises them and a reader who has not is no worse off for a plain
// two-word phrase. Times are written the way EPANET writes them, so the tip has to say that a
// plain number means hours.
$ec_lang['lpn_time_menu']='समय';
// lpn_time_menu_tip was DELETED on 2026-09-08 (Tom: "Time menu tip: Delete."). It named the bottom
// pane's Time tab, that tab is gone, and it had been supplied to pageConfig and read by nothing
// since. Removed from all 27 language files and from the pageConfig supply in the same pass.
$ec_lang['lpn_time_duration']='कुल चलने का समय';
$ec_lang['lpn_time_hyd_step']='हाइड्रॉलिक समय चरण';
$ec_lang['lpn_time_pattern_step']='प्रतिरूप समय चरण';
$ec_lang['lpn_time_pattern_start']='प्रतिरूप आरंभ समय';
$ec_lang['lpn_time_report_step']='रिपोर्ट समय चरण';
$ec_lang['lpn_time_report_start']='रिपोर्ट आरंभ समय';
$ec_lang['lpn_time_clock_start']='आरंभ पर घड़ी का समय';
$ec_lang['lpn_time_statistic']='सांख्यिकी';
$ec_lang['lpn_time_stat_none']='कोई नहीं';
$ec_lang['lpn_time_stat_averaged']='औसत';
$ec_lang['lpn_time_stat_minimum']='न्यूनतम';
$ec_lang['lpn_time_stat_maximum']='अधिकतम';
$ec_lang['lpn_time_stat_range']='सीमा';
$ec_lang['lpn_time_clock_day']='दिन {day}, {clock}';
$ec_lang['lpn_time_format_tip']='समय को घंटे और मिनट के रूप में लिखें, जैसे 2:30। एक सादी संख्या का अर्थ घंटे है, इसलिए 8 का अर्थ है आठ घंटे। आधा घंटा 0:30 है।';
$ec_lang['lpn_time_running']='विस्तारित अवधि सिमुलेशन चलाया जा रहा है।';
// lpn_time_no_engine says "connect to the internet", which is true only offline. For the other causes
// of a failed extended period run the same note ends in {reason}, one of the three sentences below.
$ec_lang['lpn_time_engine_fetch_failed']='EPANET सॉल्वर का डाउनलोड विफल रहा। दोबारा प्रयास करने के लिए पेज रीलोड करें; फ़ायरवॉल, प्रॉक्सी या ब्राउज़र एक्सटेंशन इसे रोक रहा हो सकता है।';
$ec_lang['lpn_time_engine_start_failed']='ब्राउज़र ने EPANET सॉल्वर शुरू करने से मना कर दिया। WebAssembly किसी सुरक्षा सेटिंग या एक्सटेंशन द्वारा बंद हो सकता है।';
$ec_lang['lpn_time_engine_run_failed']='EPANET रन विफल रहा। यह इस पेज में दोष है; इसकी सूचना देने के लिए {wrong} लिंक का उपयोग करें।';
$ec_lang['lpn_time_slider']='बीता हुआ सिमुलेशन समय';
$ec_lang['lpn_time_no_period']='इस प्रोजेक्ट में कोई समय अवधि नहीं है, इसलिए दिखाने के लिए एक ही क्षण है। नेटवर्क की समय के साथ गणना करने के लिए Settings में एक Total run time सेट करें।';
$ec_lang['lpn_time_first']='आरंभ पर जाएँ';
$ec_lang['lpn_time_prev']='पीछे जाएँ';
$ec_lang['lpn_time_play']='चलाएँ';
$ec_lang['lpn_time_play_tip']='एनिमेशन चलाएँ';
$ec_lang['lpn_time_pause_tip']='एनिमेशन रोकें';
$ec_lang['lpn_time_pause']='रोकें';
$ec_lang['lpn_time_next']='आगे जाएँ';
$ec_lang['lpn_time_last']='अंत पर जाएँ';
$ec_lang['lpn_time_tank']='टैंक';
$ec_lang['lpn_time_level']='जल स्तर';
$ec_lang['lpn_time_run']='गणना करें';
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
$ec_lang['lpn_time_run_done']='रन पूरा हुआ। रिपोर्टिंग समय: {frames}। लगा समय: {secs} सेकंड।';
$ec_lang['lpn_time_runbox_hide']='यह बॉक्स फिर न दिखाएँ';
$ec_lang['lpn_settings_runbox']='रन प्रगति बॉक्स दिखाएँ';
$ec_lang['lpn_settings_runbox_tip']='एक बॉक्स जो बताता है कि रन कितनी दूर तक पहुँचा और उसने क्या पाया। इसे बंद करने पर, पूरा हुआ रन उसी बात को कुछ सेकंड के लिए स्टेटस लाइन में बताता है। यह इस ब्राउज़र के लिए एक सेटिंग है, प्रोजेक्ट के लिए नहीं।';
$ec_lang['lpn_time_run_failed']='रन पूरा नहीं हुआ, इसलिए बाद के समय के लिए कोई परिणाम नहीं है।';
$ec_lang['lpn_time_run_report']='रन रिपोर्ट';
$ec_lang['lpn_time_run_report_copied']='कॉपी हो गया';
$ec_lang['lpn_time_run_report_tip']='EPANET ने पिछले रन के लिए जो रिपोर्ट लिखी, शब्दशः: क्या वह अभिसरित हुआ, और कोई भी चेतावनी। पाठ EPANET सॉल्वर द्वारा बनाया गया है, इस पेज द्वारा नहीं।';

$ec_lang['lpn_time_speed']='गति';
$ec_lang['lpn_time_speed_tip']='प्लेबैक गति';

// ---- The Settings box (ROADMAP Task 441) ----------------------------------------------------
// One box for everything that belongs to the whole project: Labels, Settings, Time and Coloring,
// with an index down the left and a search across the top. The section titles are not new keys --
// each borrows the name it already had (lpn_tool_labels, lpn_tool_settings, lpn_time_menu,
// lpn_settings_colors), so the box cannot drift from the doors that open it.
$ec_lang['lpn_settings_search']='सेटिंग्स खोजें';
// **AND-OF-WORDS, STATED AS SUCH** (Tom, 2026-09-23 (g): "can Settings filter work as an AND word
// search? I think it currently works as an entire string search."). It did -- filterSetboxContainer()
// tested the whole typed string as one substring. It now splits on whitespace and requires every
// word somewhere in a row's own searchable text (setboxUnitText()'s name+tip+aria-label+placeholder
// join), so "zoom label" finds a row without either word next to the other. His own sentence is the
// tip, verbatim.
$ec_lang['lpn_settings_search_tip']='एक या अधिक शब्द टाइप करें ताकि केवल वे सेटिंग्स दिखें जिनमें वे सभी शब्द आते हैं।';
$ec_lang['lpn_settings_no_match']='किसी भी सेटिंग में वह शब्द नहीं है।';
// The grab strip between the two panes (ROADMAP Task 576). An aria-label, so it is a NAME rather
// than an instruction: what the control adjusts, not how to operate it.
$ec_lang['lpn_setbox_divider']='Settings सेक्शन सूची की चौड़ाई';
$ec_lang['lpn_rpane_empty']='यहाँ अभी कुछ भी डॉक नहीं है। पूरे प्रोजेक्ट से जुड़ी हर चीज़ Settings में है।';
$ec_lang['lpn_time_settings_open']='समय सेटिंग्स';

// ---- The Settings box's four categories (ROADMAP Task 441, restructured) ---------------------
// Tom, 2026-08-18, using the box for the first time: the four sections it opened with were the
// four panels it had absorbed, which is a history rather than a structure. These are his own
// groupings. THERE IS NO SECTION CALLED "SETTINGS": the box is Settings, so nothing inside it
// repeats the word.
// "Symbology" is the standard word -- QGIS, ArcGIS and Bentley all use it -- and covers both the
// colour a value is drawn in and the label printed beside it.
// "Hydraulics" is EPANET's own name for the friction-method/accuracy/engine group, which also
// leaves room for its siblings (Quality, Reactions) as they arrive.
$ec_lang['lpn_settings_sec_symbology']='विज़ुअलाइज़ेशन';
$ec_lang['lpn_settings_sec_assets']='तत्व';
$ec_lang['lpn_settings_sec_calculation']='गणना';
// ROADMAP Task 247. A customer label's CONTENT is the node rows above it (Tom: "Customer labels
// would follow Node styles"), so this section has one control and no checkboxes: how close the
// view has to be before a service is worth lettering.
$ec_lang['lpn_settings_sym_customer']='ग्राहक';
$ec_lang['lpn_labels_customer_note']='ग्राहक लेबल यहाँ चुने गए मान दिखाता है। यह मानचित्र के हर अन्य लेबल के समान टेक्स्ट आकार में बनाया जाता है।';
// **THE ROW NAME IS lpn_settings_label_max_width NOW, NOT A KEY OF ITS OWN** (Tom, 2026-09-23:
// "Make the Customer labels and All labels zoom limits settings interfaces identical... Both to
// say 'Show labels when zoomed to this map width or less'"). KEY DELETED: lpn_labels_customer_width
// -- nothing renders it and nothing checks it; it was untranslated in every other language, so
// deleting it costs no translation. The tip stays its own key, since its WORDS differ from the
// all-labels tip (this row's own gate, plus the (e) qualifier that the all-labels limit wins).
$ec_lang['lpn_labels_customer_width_tip']='ग्राहक लेबल केवल तभी बनाए जाते हैं जब मानचित्र दृश्य इतना चौड़ा या इससे संकरा हो। हर ज़ूम पर उन्हें बनाने के लिए बॉक्स को खाली छोड़ें। किसी भी ज़ूम पर ग्राहक लेबल कभी न बनाने के लिए 0 टाइप करें। यदि यह सभी लेबल के लिए समान सेटिंग से बड़ा है तो इसका कोई प्रभाव नहीं पड़ता।';
// ROADMAP Task 247. The capture button beside the width above (Tom, 2026-09-19: "Widest view: Add a
// 'Use current view' button like the other one we restored in a different branch."). The SAME key
// name and the same words as that control, deliberately: it is one idea and a reader who has met it
// once must not have to learn a second wording for it.
$ec_lang['lpn_settings_label_use_view']='वर्तमान दृश्य उपयोग करें';
$ec_lang['lpn_settings_page']='पृष्ठ';
$ec_lang['lpn_saved_project']='प्रोजेक्ट के साथ सहेजा गया';
$ec_lang['lpn_saved_browser']='इस ब्राउज़र में सहेजा गया';
$ec_lang['lpn_saved_session']='सहेजा नहीं गया';
$ec_lang['lpn_settings_hydraulics']='हाइड्रॉलिक्स';
$ec_lang['lpn_settings_quality']='जल गुणवत्ता';
$ec_lang['lpn_settings_quality_track']='गुणवत्ता पैरामीटर';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_quality_track_tip']='चुनें कि रन को पाइपों में होकर क्या खोजना चाहिए: पानी सिस्टम में कब से है, यह कहाँ से आया, या यात्रा के दौरान प्रतिक्रिया करने वाला कोई रसायन। केवल रसायन को गुणांकों की ज़रूरत होती है।';
$ec_lang['lpn_settings_quality_source']='अनुरेखण नोड';
$ec_lang['lpn_settings_quality_source_tip']='वह नोड जिसके पानी का अनुरेखण किया जाता है। इसके बाद हर दूसरा नोड यह दिखाता है कि उसके पानी का कितना हिस्सा उस नोड से आया।';
$ec_lang['lpn_quality_none']='कुछ नहीं';
$ec_lang['lpn_quality_trace']='स्रोत अनुरेखण';
$ec_lang['lpn_quality_chemical']='एक रसायन जो प्रतिक्रिया करता है';
$ec_lang['lpn_quality_needs_run']='जल गुणवत्ता समय के साथ पाइपों में साथ ले जाई जाती है, इसलिए इसके लिए EPANET इंजन और कुल रन समय चाहिए। Time के अंतर्गत एक Total run time सेट करें, फिर Calculate बटन दबाएँ।';
// **THE CHEMICAL / REACTION MODE** (ROADMAP Task 566, dev/water-quality.md). EPANET's own words
// throughout: bulk and wall reaction coefficient, initial quality, concentration. The unit of a
// concentration is TEXT the document states beside the chemical name and is never converted, which
// is why there is no unit family and no unit key here.
// R-323: "Our interface is very clear that these don't matter to the calculations. But
// explanation aside, our interface is arguably less friendly than EPANET because they have a
// dropdown for Mass Units ... and they don't 'require' the chemical name." Split into a name (this
// key) and a Mass units dropdown (lpn_quality_mass_units) below, matching EPANET's own Parameter
// and Mass Units fields; the name is optional, exactly as EPANET's own is.
$ec_lang['lpn_quality_chemical_name']='रसायन और इकाइयाँ';
$ec_lang['lpn_quality_chemical_name_tip']='ट्रैक किया जा रहा रसायन, उदाहरण के लिए क्लोरीन। EPANET का डिफ़ॉल्ट लेबल, Chemical, उपयोग करने के लिए इसे खाली छोड़ें। यह रिपोर्ट में दिखता है, पर गणनाओं में उपयोग नहीं होता।';
$ec_lang['lpn_quality_mass_units']='द्रव्यमान इकाइयाँ';
$ec_lang['lpn_quality_mass_units_tip']='गुणवत्ता प्रविष्टि का इकाई भाग, EPANET के दो विकल्पों में से।';
$ec_lang['lpn_quality_unit_ug']='µg/L';
// R-322: "Quality tolerance: I don't see this in our interface. Is it missing?" "Relative
// diffusivity: I don't see this in our interface. Is it missing?" Both were carried in the file
// and handed to the engine with no box to read or change them from; EPANET's own names and its own
// defaults (0.01 and 1.0), shown only for a chemical, which is all either one means anything to.
$ec_lang['lpn_quality_tolerance']='गुणवत्ता सहनशीलता';
$ec_lang['lpn_quality_tolerance_tip']='वह सांद्रता अंतर जिससे कम होने पर EPANET जल के दो सटे हुए हिस्सों को एक मानता है। खाली छोड़ने पर EPANET का डिफ़ॉल्ट 0.01 उपयोग होता है।';
// R-323: "We could put it in Properties, Find, and Tables as '{chemical} concentration', and that
// would be very cool." One template, read by qualityLabel() everywhere a concentration is named.
$ec_lang['lpn_quality_named_concentration']='{chemical} सांद्रता';
// R-349, the link half of R-323: linkQualityLabel()'s named-chemical case. A whole template
// ("Average" is never glued to lpn_quality_named_concentration's own string at render time).
$ec_lang['lpn_quality_named_avg_concentration']='औसत {chemical} सांद्रता';
$ec_lang['lpn_quality_initial']='आरंभिक गुणवत्ता';
// Edited by TGH 2026-09-07
$ec_lang['lpn_quality_initial_tip']='रन शुरू होने पर इस नोड पर रसायन की मात्रा। जलाशय यह मान पूरे रन में बनाए रखता है, जिस तरह उपचार संयंत्र से निकलने वाला अवशेष सामान्यतः बताया जाता है। खाली का अर्थ 0 है।';
$ec_lang['lpn_result_concentration']='सांद्रता';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_concentration_tip']='परिवहन और अभिक्रिया के बाद इस बिंदु पर शेष रसायन की मात्रा। इकाइयाँ वही हैं जो सेटिंग्स, गणना, जल गुणवत्ता के अंतर्गत रसायन के नाम के साथ दर्ज की गई हैं।';
// **THE BOOSTER DOSE AND THE TANK MIXING MODEL** (ROADMAP Task 579), EPANET's `[SOURCES]` and
// `[MIXING]`. EPANET's own words throughout, and its own four source types and four mixing models,
// because an engineer choosing between them is choosing between real pieces of equipment and real
// tank behaviour. A source strength has no unit family for the same reason an initial quality has
// none: it is written in the units named beside the chemical, and nobody converts it.
$ec_lang['lpn_source_type']='स्रोत प्रकार';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_type_tip']='यह नोड अपने से गुज़रने वाले पानी पर किस तरह की डोज़ लगाता है। Concentration यहाँ नेटवर्क में प्रवेश करने वाले पानी को Source quality मान पर पहुँचा हुआ मानता है। Mass booster प्रवाह चाहे जो भी हो, हर मिनट रसायन का एक द्रव्यमान जोड़ता है। Setpoint booster इस नोड से निकलने वाली सांद्रता को Source quality मान तक उठाता है, उससे आगे नहीं। Flow-paced booster पानी में पहले से मौजूद मात्रा में Source quality मान जोड़ता है।';
// R-350: "Source type should default to none... it's ignored if Source Quality is blank." The
// disabled state's own word, shown only while the box beside it carries no quality.
$ec_lang['lpn_source_type_none']='कुछ नहीं';
$ec_lang['lpn_source_type_concen']='सांद्रता';
$ec_lang['lpn_source_type_mass']='द्रव्यमान बूस्टर';
$ec_lang['lpn_source_type_setpoint']='सेटपॉइंट बूस्टर';
$ec_lang['lpn_source_type_flowpaced']='प्रवाह-गति बूस्टर';
$ec_lang['lpn_source_quality']='स्रोत गुणवत्ता';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_quality_tip']='डोज़ की तीव्रता। द्रव्यमान बूस्टर को छोड़कर हर प्रकार के लिए यह सांद्रता है, उन इकाइयों में जो सेटिंग्स, गणना, जल गुणवत्ता के अंतर्गत रसायन के बगल में बताई गई हैं; द्रव्यमान बूस्टर के लिए यह प्रति मिनट द्रव्यमान प्रवाह है। खाली का अर्थ है कोई रसायन स्रोत नहीं, जो कार्यात्मक रूप से 0 के समतुल्य है।';
$ec_lang['lpn_source_pattern']='स्रोत पैटर्न';
$ec_lang['lpn_source_pattern_tip']='एक समय पैटर्न जो रन के दौरान डोज़ को मापता है, ऐसी फ़ीड के लिए जो स्थिर नहीं है। कोई पैटर्न न होने का अर्थ है कि डोज़ हर चरण पर समान है।';
$ec_lang['lpn_mixing_model']='मिश्रण मॉडल';
$ec_lang['lpn_mixing_model_tip']='इस टैंक में पहले से मौजूद पानी आने वाले पानी से कैसे मिलता है। Complete mixing पूरे टैंक को एक साथ मिला देता है। Two-compartment mixing पहले एक इनलेट क्षेत्र भरता है और बाकी को आगे बढ़ाता है। FIFO plug flow पानी को उसी क्रम में आगे ले जाता है जिस क्रम में वह आया। LIFO plug flow उसे परतों में रखता है, इसलिए अंदर आया अंतिम पानी सबसे पहले बाहर जाता है। यह चुनाव जल आयु और अवशेष को बदलता है, और यह किसी दाब या प्रवाह को नहीं बदलता।';
$ec_lang['lpn_mixing_mixed']='पूर्ण मिश्रण';
$ec_lang['lpn_mixing_2comp']='द्वि-कक्ष मिश्रण';
$ec_lang['lpn_mixing_fifo']='FIFO प्लग प्रवाह';
$ec_lang['lpn_mixing_lifo']='LIFO प्लग प्रवाह';
$ec_lang['lpn_mixing_fraction']='मिश्रण अंश';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mixing_fraction_tip']='टैंक आयतन का वह हिस्सा जो इनलेट क्षेत्र घेरता है, 0 और 1 के बीच। इसे केवल Two-compartment mixing उपयोग करता है। इसे खाली छोड़ें तो पूरा टैंक इनलेट क्षेत्र माना जाता है, जो कि EPANET भी यही मानता है।';
$ec_lang['lpn_reaction_bulk']='थोक प्रतिक्रिया गुणांक';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_bulk_tip']='पानी के मुख्य भाग में प्रतिक्रिया (EPANET सहायता देखें), हर उस पाइप और टैंक के लिए उपयोग होती है जिसका अलग गुणांक नहीं है। ऋणात्मक संख्या रसायन को क्षीण करती है और धनात्मक संख्या उसे बढ़ाती है। खाली का अर्थ है कोई थोक प्रतिक्रिया नहीं।';
$ec_lang['lpn_reaction_wall']='दीवार प्रतिक्रिया गुणांक';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_wall_tip']='पाइप की दीवार पर होने वाली प्रतिक्रिया, हर उस पाइप के लिए उपयोग होती है जिसका अपना गुणांक नहीं है। ऋणात्मक संख्या रसायन को क्षीण करती है। जब तक कोई आयातित EPANET फ़ाइल कोई और कोटि न बताए, प्रतिक्रिया प्रथम कोटि की होती है, इसलिए गुणांक प्रोजेक्ट की लंबाई इकाई में प्रति दिन एक लंबाई है। खाली बॉक्स का अर्थ है कोई दीवार प्रतिक्रिया नहीं।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_pipe_tip']='यह पाइप अपने आप में। इसे खाली छोड़ें तो पाइप Settings, Water quality के अंतर्गत पूरे नेटवर्क के लिए तय गुणांक उपयोग करता है।';
// The tank's own coefficient. EPANET's Tank properties call it exactly this, and the popup it
// stands in is a tank's, so the word "tank" would only be said twice.
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_tank_tip']='इस टैंक में रखे पानी में होने वाली प्रतिक्रिया, 1/day में एक दर के रूप में। ऋणात्मक संख्या रसायन को क्षीण करती है और धनात्मक संख्या उसे बढ़ाती है। पानी किसी भी पाइप की तुलना में टैंक में कहीं अधिक समय तक रुका रहता है, इसलिए अक्सर यहीं अवशेष खो जाता है। खाली का अर्थ है सेटिंग्स, गणना, जल गुणवत्ता के अंतर्गत पूरे नेटवर्क के लिए तय थोक प्रतिक्रिया गुणांक का उपयोग करना।';
// Three column headings, in tables whose tab already says what the parts are. Column width is king,
// so each drops the word "coefficient" that the popup label carries in full.
$ec_lang['lpn_reaction_bulk_short']='थोक प्रतिक्रिया';
$ec_lang['lpn_reaction_wall_short']='दीवार प्रतिक्रिया';
$ec_lang['lpn_reaction_tank_short']='प्रतिक्रिया';
// The two unit words the coefficient labels are built from. Translatable, because the abbreviation
// for a day is not the same word everywhere.
$ec_lang['lpn_reaction_per_day']='1/दिन';
$ec_lang['lpn_reaction_day']='दिन';
// **THE FIVE A FILE COULD STATE AND NOTHING COULD SHOW** (Task 593). Net2 and Net3 both state all
// five; they parsed, round-tripped and reached the engine all along, and only the reader was
// missing. **Each tip says what the number DOES to the coefficients rather than restating the
// label**, because every one of these changes what a coefficient MEANS rather than scaling it --
// which is the whole reason the roadmap called a bare row worse than no row.
$ec_lang['lpn_reaction_order_bulk']='थोक प्रतिक्रिया कोटि';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_order_bulk_tip']='वह घातांक जिस तक पानी के मुख्य भाग में प्रतिक्रिया के लिए सांद्रता बढ़ाई जाती है। कोई भी वास्तविक संख्या मान्य है। 1 डिफ़ॉल्ट मान है और अधिकांश क्लोरीन क्षय मॉडलिंग के लिए उपयोग होता है। 0 दर को इस बात से स्वतंत्र बना देता है कि वहाँ कितना रसायन है।';
$ec_lang['lpn_reaction_order_tank']='टैंक प्रतिक्रिया कोटि';
// **TANK REACTION ORDER EXISTS, AND THE TIP NOW SAYS WHERE** (Tom, 2026-09-07:
// "I am not finding that there is such a thing as tank reaction order. Please investigate."). It is
// EPANET's own `ORDER TANK` line in `[REACTIONS]`, and `EN_TANKORDER` in the toolkit; what it is
// missing is a box in EPANET's own interface, which is why looking for it there finds nothing. The
// tip carried a byte-identical copy of the BULK order tip until 2026-09-08, so it also never said
// what makes a tank order a separate number from a bulk one.
//
// The EPANET mention earns its place under the 2026-09-06 rule: a reader standing on this row who
// went looking for it in EPANET and did not find it is experiencing exactly that right now.
$ec_lang['lpn_reaction_order_tank_tip']='वह घातांक जिस तक टैंक में रखे पानी में प्रतिक्रिया के लिए सांद्रता बढ़ाई जाती है, थोक प्रतिक्रिया कोटि से अलग, ताकि टैंक पाइपों से भिन्न कोटि पर प्रतिक्रिया कर सके। कोई भी वास्तविक संख्या मान्य है, और 1 डिफ़ॉल्ट है। EPANET इसे फ़ाइल में ORDER TANK के रूप में बताता है और अपने ही इंटरफ़ेस में इसके लिए कोई बॉक्स नहीं देता।';
$ec_lang['lpn_reaction_order_wall']='दीवार प्रतिक्रिया कोटि';
// Edited by TGH 2026-09-07
// R-324: "Our Wall reaction order tip is wrong. We need to say '1 means that the wall reaction is
// dependent on the concentration in the bulk flow. 0 means it is not.'" His exact words.
$ec_lang['lpn_reaction_order_wall_tip']='1 का अर्थ है कि दिए गए गुणांक(गुणांकों) के अनुसार दीवार प्रतिक्रिया होती है। 0 का अर्थ है कि नहीं होती। यह एक ऑन और ऑफ स्विच है। डिफ़ॉल्ट मान 1 है।';
$ec_lang['lpn_reaction_order_zero']='0, शून्य कोटि';
$ec_lang['lpn_reaction_order_first']='1, प्रथम कोटि';
// **EPANET'S OWN HELP SAYS "Limiting Concentration"** (Tom, 2026-09-08, having checked it:
// *"Purge 'potential' from this subject."*). Three translators independently rendered the old
// English as a concentration, against the words in front of them, which is what sent him to the
// help. `Limiting Potential` is still the KEYWORD in an EPANET file's [REACTIONS] section and is
// still written and read verbatim there; this is the label a person reads.
$ec_lang['lpn_reaction_limiting']='सीमित सांद्रता';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_limiting_tip']='एक सांद्रता जिसकी ओर रसायन बढ़ता है, न कि शून्य तक क्षीण होने या असीमित बढ़ने की ओर। जैसे-जैसे पानी इसके करीब पहुँचता है, प्रतिक्रिया धीमी होती जाती है और वहीं रुक जाती है। सुसंगत इकाइयाँ उपयोग करें। खाली छोड़ने पर कोई सीमा नहीं है।';
$ec_lang['lpn_reaction_rough_corr']='खुरदरापन सहसंबंध';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_rough_corr_tip']='दीवार प्रतिक्रिया को हर पाइप के अपने खुरदरापन से सहसंबंधित करता है, ताकि अधिक खुरदरा पाइप तेज़ी से प्रतिक्रिया करे। जब यह सेट होता है, तो हर पाइप के लिए उसके खुरदरापन से एक दीवार गुणांक निकाला जाता है, और ऊपर दिया एकल दीवार गुणांक अब उपयोग नहीं होता। खाली छोड़ने पर उपयोग नहीं होता।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_note']='यह पृष्ठ अपनी ओर से कोई प्रतिक्रिया गुणांक नहीं देता। इसके लिए कोई मानक परीक्षण नहीं है, और एक ही तरह के पानी के लिए प्रकाशित क्षेत्र मान दस गुने तक भिन्न होते हैं, इसलिए यहाँ दिया गया कोई मान सुझाव के रूप में पढ़ा जाएगा। वह मान दर्ज करें जो आपने मापा है या जिसका आप हवाला दे सकते हैं, या ऐसे रसायन के लिए जो प्रतिक्रिया नहीं करता, बॉक्स खाली छोड़ दें।';
// **PUMP ENERGY AND COST** (ROADMAP Task 566, dev/pump-energy.md). EPANET's own words: efficiency,
// price, demand charge, energy pattern. The one section of this page whose answer is money, so the
// wording has to be careful in two places: there is no default price and the note says why, and the
// currency is a LABEL the user types, never a unit this page converts.
$ec_lang['lpn_settings_energy']='ऊर्जा';
// The Reports fly-out (Tom, 2026-09-04). The parent says "report" once, so no row under it has to;
// the BOX titles still name the objects themselves, which is why lpn_energy_title and
// lpn_time_run_report keep the word and lpn_energy_menu and lpn_reports_epanet do not.
$ec_lang['lpn_reports_menu']='रिपोर्ट';
// Edited by TGH 2026-09-07
// Row label only (the box title is lpn_time_run_report). Tom, 2026-10-07: no row carries '(EPANET)';
// the tips say where a report comes from. Run is EPANET's verbatim report.
$ec_lang['lpn_reports_epanet']='रन';
$ec_lang['lpn_energy_title']='पंप ऊर्जा रिपोर्ट';
$ec_lang['lpn_energy_menu']='पंप ऊर्जा';
$ec_lang['lpn_energy_efficiency']='पंप दक्षता (प्रतिशत)';
$ec_lang['lpn_energy_efficiency_tip']='हर उस पंप के लिए उपयोग होने वाली वायर-टू-वॉटर दक्षता जिसका अपना दक्षता कर्व नहीं है। जब कुछ न बताया जाए तो EPANET 75 प्रतिशत उपयोग करता है।';
$ec_lang['lpn_energy_price']='बिजली की कीमत';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_tip']='एक किलोवाट घंटे की लागत। यह हर उस पंप पर लागू होती है जिसकी अलग कीमत नहीं है। खाली का अर्थ 0 है।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_pump_price_tip']='इस पंप पर एक किलोवाट घंटे की लागत। खाली का अर्थ है सेटिंग्स, ऊर्जा के अंतर्गत पूरे नेटवर्क के लिए तय कीमत का उपयोग करना।';
$ec_lang['lpn_energy_price_pattern']='कीमत पैटर्न';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_pattern_tip']='एक पैटर्न जो हर पैटर्न-चरण पर कीमत को गुणा करता है, जिससे ऑफ-पीक दर बताई जाती है। पूरे रन में एक ही कीमत के लिए इसे खाली छोड़ दें।';
$ec_lang['lpn_energy_demand_charge']='पीक माँग शुल्क';
$ec_lang['lpn_energy_demand_charge_tip']='प्रति kW, पंपों द्वारा माँगे गए पीक लोड के लिए';
$ec_lang['lpn_energy_currency']='मुद्रा';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_currency_tip']='हर लागत मान के बगल में छपने वाला पाठ। यह केवल एक लेबल है; पूरे में एक ही मुद्रा का उपयोग करें।';
$ec_lang['lpn_energy_kwh']='kWh';
$ec_lang['lpn_energy_kw']='kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_note']='यह पृष्ठ अपनी ओर से कोई कीमत नहीं देता। बिजली की लागत उपयोगिता, देश, घंटे और वर्ष पर निर्भर करती है, इसलिए यहाँ दिया गया कोई मान सुझाव के रूप में पढ़ा जाएगा। अपने ही टैरिफ़ से कीमत दर्ज करें।';
$ec_lang['lpn_energy_needs_run']='पंप ऊर्जा, रन के दौरान शक्ति का समाकलन है, इसलिए इसके लिए विस्तारित अवधि सिमुलेशन चाहिए: EPANET इंजन और कुल रन समय। Settings, Calculation, Time में एक Total run time सेट करें, Calculate बटन दबाएँ, फिर Water, Reports, Pump energy खोलें।';
$ec_lang['lpn_energy_no_pumps']='इस नेटवर्क में कोई पंप नहीं है, इसलिए बिजली खींचने वाला कुछ भी नहीं है।';

// ---- The scenario comparison (the planning engineer's wish-list row 2) ------------------------
// One row per scenario, solved from a copy. The two column headings this borrows rather than
// re-keying are lpn_scenario_label and lpn_scenario_overrides, which already name the same two
// things in the scenario menu.
$ec_lang['lpn_scncmp_title']='तुलना: परिदृश्य';
$ec_lang['lpn_scncmp_menu_tip']='अपने मानों की संख्या, सबसे कम दाब और सबसे अधिक वेग के साथ परिदृश्यों की तालिका, और तत्व के अनुसार परिणामों की तालिका जिसे स्प्रेडशीट में कॉपी किया जा सकता है';
$ec_lang['lpn_scncmp_running']='हर परिदृश्य हल किया जा रहा है…';
$ec_lang['lpn_scncmp_empty']='अभी तक कुछ नहीं खींचा गया है, इसलिए हल करने के लिए कुछ नहीं है।';
$ec_lang['lpn_scncmp_col_maxvelocity']='अधिकतम वेग';
$ec_lang['lpn_scncmp_same']='हर परिदृश्य में समान';
$ec_lang['lpn_scncmp_period_note']='जहाँ किसी परिदृश्य का कुल चलने का समय है, वहाँ उसका न्यूनतम दाब और अधिकतम वेग दिखाए गए समय पर पूरे नेटवर्क के चरम मान हैं।';
$ec_lang['lpn_scncmp_current']='(अभी खुला हुआ)';
$ec_lang['lpn_scncmp_note']='हर परिदृश्य ड्रॉइंग की एक प्रति से हल किया जाता है। यहाँ कुछ भी प्रोजेक्ट को नहीं बदलता, और जिस परिदृश्य में आप काम कर रहे हैं वह वैसा ही रहता है जैसा था।';
$ec_lang['lpn_energy_over']='{time} की विस्तारित अवधि सिमुलेशन के लिए';
$ec_lang['lpn_energy_col_pump']='पंप';
$ec_lang['lpn_energy_col_running']='रन का %';
$ec_lang['lpn_energy_col_effic']='दक्षता';
$ec_lang['lpn_energy_col_avg_kw']='औसत kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_col_avg_kw_tip']='जब यह पंप चल रहा था तब उपयोग हुई औसत शक्ति। यह निष्क्रिय अवधियों में औसत नहीं की जाती, इसलिए जो पंप विस्तारित अवधि सिमुलेशन के अधिकांश समय निष्क्रिय रहा वह भी उतनी ही शक्ति दिखाता है जो उसने चलते समय उपयोग की।';
$ec_lang['lpn_energy_col_peak_kw']='पीक kW';
$ec_lang['lpn_energy_col_cost']='लागत';
$ec_lang['lpn_energy_total_kwh']='उपयोग हुई ऊर्जा';
$ec_lang['lpn_energy_total_energy_cost']='ऊर्जा की लागत';
$ec_lang['lpn_energy_peak_kw']='पीक बिजली उपयोग';
$ec_lang['lpn_energy_total_demand_charge']='पीक माँग की लागत';
$ec_lang['lpn_energy_total_cost']='कुल लागत';

// ---- The Status report (ROADMAP Task 716) and the Full report (ROADMAP Task 715) --------------
// EPANET's own Report menu, Status and Full: Status lists what changed over an extended period
// simulation, in time order; Full lists every node and every link at every reporting time step.
// Both read the run's own frames (js/lpn-time.js), so neither is a second computation.
// **THE ROW AND THE BOX TITLE BOTH SAY "Status changes"** (Tom, 2026-10-07), so menu and box agree.
$ec_lang['lpn_reports_status']='स्थिति परिवर्तन';
$ec_lang['lpn_reports_status_tip']='पिछले विस्तारित अवधि सिमुलेशन के EPANET समय-चरणों से पढ़े गए स्थिति परिवर्तनों की कालानुक्रमिक तालिका: पंप और वाल्व का खुलना या बंद होना, टैंकों का भरना, खाली होना, पूरा भर जाना या सूख जाना, और वे चरण जो पूरी तरह अभिसरित नहीं हुए।';
$ec_lang['lpn_status_title']='स्थिति परिवर्तन';
$ec_lang['lpn_status_needs_run']='स्थिति रिपोर्ट विस्तारित अवधि सिमुलेशन के दौरान बदली चीज़ें सूचीबद्ध करती है। सेटिंग्स, गणना, समय में कुल चलने का समय सेट करें, गणना करें दबाएँ, फिर जल, रिपोर्ट, स्थिति परिवर्तन खोलें।';
$ec_lang['lpn_status_empty']='इस रन के दौरान किसी की स्थिति नहीं बदली।';
$ec_lang['lpn_status_col_event']='घटना';
$ec_lang['lpn_status_opened']='{type} {id} अब खुला है';
$ec_lang['lpn_status_closed']='{type} {id} अब बंद है';
$ec_lang['lpn_status_filling']='{type} {id} अब भर रहा है';
$ec_lang['lpn_status_emptying']='{type} {id} अब खाली हो रहा है';
$ec_lang['lpn_status_full']='{type} {id} अब भरा है';
$ec_lang['lpn_status_dry']='{type} {id} अब खाली है';
$ec_lang['lpn_status_no_converge']='इस चरण में हाइड्रॉलिक हल पूरी तरह अभिसरित नहीं हुआ; दिखाई गई संख्याएँ इसकी अंतिम पुनरावृत्ति की हैं।';
$ec_lang['lpn_status_note']='उसी विस्तारित अवधि रन से पढ़ा गया है जैसा Tables पैनल और Full report। केवल एक बदलाव सूचीबद्ध होता है, हर चरण नहीं।';

// Same rule as Status above: the row says "Full", the box says "Full report".
$ec_lang['lpn_reports_full']='पूर्ण';
$ec_lang['lpn_reports_full_tip']='पिछले रन के हर रिपोर्टिंग समय-चरण पर सभी नोड और लिंक की तालिका';
$ec_lang['lpn_full_title']='पूर्ण रिपोर्ट';
$ec_lang['lpn_full_needs_run']='पूर्ण रिपोर्ट हर रिपोर्टिंग समय चरण पर हर नोड और हर लिंक को सूचीबद्ध करती है। गणना करें पर क्लिक करें, फिर जल, रिपोर्ट, पूर्ण खोलें।';
$ec_lang['lpn_full_note']='प्रति रिपोर्टिंग समय चरण, प्रति नोड या लिंक एक पंक्ति, तालिकाएँ फलक में दिखाई गई इकाइयों में। जहाँ नोड या लिंक में ऐसी राशि नहीं है वहाँ सेल खाली रहता है। डाउनलोड, कॉपी या प्रिंट में हर समय चरण शामिल होता है; नीचे की तालिका एक बार में एक चरण दिखाती है।';
$ec_lang['lpn_full_step_label']='समय-चरण';
$ec_lang['lpn_full_download_csv']='CSV डाउनलोड करें';
$ec_lang['lpn_full_print']='रिपोर्ट प्रिंट करें';
$ec_lang['lpn_full_col_time']='समय (घंटे)';
$ec_lang['lpn_full_col_type']='प्रकार';
$ec_lang['lpn_heading_unit']='{label} ({unit})';
$ec_lang['lpn_result_concentration_short']='सांद्रता';
$ec_lang['lpn_quality_named_concentration_short']='{chemical} सांद्रता';
$ec_lang['lpn_full_row_count']='पंक्तियाँ ({n})।';

// ---- The Calibration report (ROADMAP Task 601) -------------------------------------------------
// EPANET's Report > Calibration and its three tabbed pages, with EPANET's own column names (EPANET
// 2.2 manual, section 9.6). Mean error is EPANET's term for the mean ABSOLUTE difference. "Num obs"
// is EPANET's own column heading, kept short because results columns are narrow.
// lpn_calib_missing: keep in step with feat/profile-file's lpn_profile_file_missing (Task 604), the same sentence.
$ec_lang['lpn_reports_calib']='कैलिब्रेशन';
$ec_lang['lpn_reports_calib_tip']='कैलिब्रेशन फ़ाइल के मापे गए क्षेत्र-डेटा की तुलना पिछले रन से करें: सांख्यिकी, एक सहसंबंध प्लॉट, और माध्य की तुलनाएँ।';
$ec_lang['lpn_calib_title']='कैलिब्रेशन रिपोर्ट';
$ec_lang['lpn_calib_param']='प्राचल';
$ec_lang['lpn_calib_param_tip']='वह राशि जिसे कैलिब्रेशन फ़ाइल मापती है। हर प्राचल के लिए एक फ़ाइल रखी जाती है।';
$ec_lang['lpn_calib_load']='कैलिब्रेशन फ़ाइल लोड करें…';
$ec_lang['lpn_calib_load_tip']='एक टेक्स्ट फ़ाइल जिसकी हर पंक्ति में स्थान की ID, एक समय और एक मापा हुआ मान हो। समय सिमुलेशन की शुरुआत से मापा जाता है, दशमलव घंटों या घंटे:मिनट में। अर्धविराम से टिप्पणी शुरू होती है। जिस पंक्ति में केवल समय और मान हो, वह ऊपर वाले स्थान की मानी जाती है।';
$ec_lang['lpn_calib_none']='इस प्राचल के लिए कोई कैलिब्रेशन फ़ाइल लोड नहीं है।';
$ec_lang['lpn_calib_session']='कैलिब्रेशन फ़ाइल केवल इस सत्र के लिए रखी जाती है। वह प्रोजेक्ट के साथ या इस डिवाइस पर सहेजी नहीं जाती।';
$ec_lang['lpn_calib_file']='{file}: माप ({n}) स्थानों ({m}) पर।';
$ec_lang['lpn_calib_units']='फ़ाइल के मान इस प्रोजेक्ट की इकाइयों में पढ़े जाते हैं: {unit}।';
$ec_lang['lpn_calib_missing']='फ़ाइल में नामित, पर इस नेटवर्क में नहीं: {ids}।';
$ec_lang['lpn_calib_missing_count']='वे माप छोड़ दिए गए जिनका स्थान इस नेटवर्क में नहीं है: {n}।';
$ec_lang['lpn_calib_bad_lines']='जो पंक्तियाँ पढ़ी नहीं जा सकीं, छोड़ दी गईं: {lines}';
$ec_lang['lpn_calib_outside']='इस रन द्वारा रिपोर्ट किए गए समयों के बाहर के माप छोड़ दिए गए: {n}।';
$ec_lang['lpn_calib_no_value']='वे माप छोड़ दिए गए जिनके समय पर कोई परिकलित मान नहीं है: {n}।';
$ec_lang['lpn_calib_single']='यह एकल-अवधि रन है, इसलिए फ़ाइल में कोई भी समय हो, हर माप की तुलना उसके एकमात्र परिणाम से की जाती है।';
$ec_lang['lpn_calib_needs_run']='तुलना करने के लिए अभी कोई परिणाम नहीं है। नेटवर्क की गणना होने के बाद रिपोर्ट भर जाती है।';
$ec_lang['lpn_calib_no_pairs']='किसी भी माप की तुलना नहीं की जा सकी, इसलिए आलेखित करने के लिए कुछ नहीं है।';
$ec_lang['lpn_calib_tab_stats']='सांख्यिकी';
$ec_lang['lpn_calib_tab_corr']='सहसंबंध प्लॉट';
$ec_lang['lpn_calib_tab_means']='माध्य की तुलनाएँ';
$ec_lang['lpn_calib_col_location']='स्थान';
$ec_lang['lpn_calib_col_n']='प्रेक्षण संख्या';
$ec_lang['lpn_calib_col_obs_mean']='प्रेक्षित माध्य';
$ec_lang['lpn_calib_col_sim_mean']='परिकलित माध्य';
$ec_lang['lpn_calib_col_mean_err']='माध्य त्रुटि';
$ec_lang['lpn_calib_col_mean_err_tip']='हर प्रेक्षित मान और उसी समय के परिकलित मान के बीच के निरपेक्ष अंतरों का माध्य।';
$ec_lang['lpn_calib_col_rms_err']='RMS त्रुटि';
$ec_lang['lpn_calib_col_rms_err_tip']='मूल माध्य वर्ग त्रुटि: प्रेक्षित और परिकलित मानों के अंतरों के वर्गों के माध्य का वर्गमूल।';
$ec_lang['lpn_calib_network']='नेटवर्क';
$ec_lang['lpn_calib_corr_means']='माध्यों के बीच सहसंबंध: {r}';
$ec_lang['lpn_calib_corr_none']='माध्यों के बीच सहसंबंध: इसके लिए कम से कम दो ऐसे स्थान चाहिए जिनके माध्य भिन्न हों।';
$ec_lang['lpn_calib_axis_obs']='प्रेक्षित: {q}';
$ec_lang['lpn_calib_axis_sim']='परिकलित: {q}';
$ec_lang['lpn_calib_observed']='प्रेक्षित';
$ec_lang['lpn_calib_computed']='परिकलित';
$ec_lang['lpn_calib_point']='{id}, {time}: प्रेक्षित {o}, परिकलित {s}';
$ec_lang['lpn_calib_corr_note']='हर बिंदु एक माप है। बिंदु विकर्ण रेखा के जितने निकट होते हैं, परिकलित मान प्रेक्षित मानों से उतने ही अधिक मेल खाते हैं।';
$ec_lang['lpn_calib_ts_point']='{id} पर मापा गया, {time}: {v}';
$ec_lang['lpn_calib_ts_note']='वलय कैलिब्रेशन फ़ाइल के मापे गए मान हैं।';
$ec_lang['lpn_energy_no_price']='बिजली की कोई कीमत नहीं बताई गई है, इसलिए यहाँ हर लागत शून्य है। इसे Settings, Energy के अंतर्गत सेट करें।';
// The sibling of the line above, and the difference between them is the whole of Task 581: a file
// that states a price of zero is not a file that states no price, and the report must not say the
// second when the document says the first. All three EPA reference networks state zero.
$ec_lang['lpn_energy_price_zero']='यह नेटवर्क शून्य की कीमत बताता है, इसलिए यहाँ हर लागत शून्य है। इसे Settings, Energy के अंतर्गत बदलें।';
$ec_lang['lpn_energy_curve_note']='ये पंप एक ऐसे दक्षता कर्व को बुलाते हैं जिसमें कोई बिंदु नहीं है: {ids}। ये पूरे नेटवर्क के लिए तय दक्षता पर चले।';
// The Labels lists' two narrowest column headings, which are a column three characters wide each.
// The decimals column is headed by an EXAMPLE of what it does -- and the example is translatable
// because the DECIMAL SEPARATOR is a locale fact (Tom, 2026-08-18: "We could translate to '0,000'
// where needed"), not punctuation to copy. Write your own locale's separator; keep three decimals.
// "Drop" heads the priority column (Task 445): the number says the order values and labels are
// given up in, and the term of art, Priority, lives in the heading's own tip. It replaced an icon,
// so it must stay about as short as one -- a heading that needs a wider box is the wrong word.
$ec_lang['lpn_labels_col_decimals_example']='0.000';
$ec_lang['lpn_labels_col_drop']='छोड़ें';

// ---- Task 441 follow-up: the two symbology groups each carry a colour scheme -----------------
// A third sub-heading over the two controls that are about a node label and a link label alike.
// "Node and link" rather than "Both": it names the two things, which survives translation into a
// language with no single word for the pair.
$ec_lang['lpn_settings_sym_all']='नोड और लिंक';
// THE RANGE ALLOCATION MODES, which decide where one colour stops and the next begins. Named for
// what they DO to the numbers, in the vocabulary QGIS, ArcGIS and every GIS textbook already use --
// a translator should reach for their own discipline's standard term rather than a literal
// rendering. Two carry the method's own proper name in brackets (Jenks is a person); keep it.
// "Pressure" is not an algorithm at all: it is a set of thresholds out of a design standard, and it
// is offered only while pressure is the quantity being coloured.
$ec_lang['lpn_color_mode_equal']='समान अंतराल';
$ec_lang['lpn_color_mode_quantile']='क्वांटाइल (समान संख्या)';
$ec_lang['lpn_color_mode_jenks']='प्राकृतिक विभाजन (Jenks)';
$ec_lang['lpn_color_mode_stddev']='मानक विचलन';
$ec_lang['lpn_color_mode_pretty']='सुघड़ (गोल)';
$ec_lang['lpn_color_mode_log']='लघुगणकीय';
$ec_lang['lpn_color_mode_manual']='मैन्युअल';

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
$ec_lang['lpn_library_menu']='लाइब्रेरी';
// The three section names. Each is the word EPANET's own input file uses for the section, because
// that is the word every water-network user and every tutorial already has -- see the note in
// dev/scripts/glossary.json about deferring to a discipline's standard term.
$ec_lang['lpn_library_patterns']='पैटर्न';
// **THE SYNONYMS ARE TOM'S OWN, GIVEN 2026-08-24**, which is the written permission this array
// requires. "Pattern" is the discipline's standard term and stays the label; the payload exists so
// a translator who cannot recover the concept from that one word has the shape of it.
//
// "Run" was on his list and he struck it the same day, on the collision: this page's Run is the
// button that plays an extended-period simulation back, so a translator reaching for their word for
// a program run would have named the wrong thing. Tom: *"Yes. It's not the best term."*
$ec_lang['lpn_library_patterns_tip']='एक पैटर्न गुणकों की एक सूची है जो दोहराई जाती है। हर गुणक एक पैटर्न समय-चरण के लिए लागू होता है, इसलिए एक घंटे के चरण पर 24 संख्याएँ एक दिन बनाती हैं जो दोहराता है। 1.5 के गुणक के साथ 10 की डिमांड उस क्षण 15 होती है।';
$ec_lang['lpn_library_curves']='कर्व';
$ec_lang['lpn_library_curves_tip']='प्रवाह के सापेक्ष पंप हेड या दक्षता, प्रवाह के सापेक्ष वाल्व हानि, या गहराई के सापेक्ष टैंक आयतन';
// **CURVES IS AN EDITOR** (Task 586). It was a read-only report about pumps until the curves became
// document objects of their own, and the note said so; it now says what the box does and where a
// curve is pointed at an element from.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curves_note']='एक कर्व उस पंप या वाल्व का होता है जो उसका उपयोग करता है, इसलिए यह उन सबको एक जगह पढ़ने के लिए है। किसी ID पर क्लिक करके उस तत्व पर जाएँ और उसके बिंदु वहीं बदलें। पंप के लिए खींची गई रेखा वह कर्व है जिसका उपयोग रन करता है, बिंदुओं के अनुसार फ़िट की गई; वाल्व के लिए यह उनके बीच के सीधे चरण हैं।';
$ec_lang['lpn_library_curve_add']='एक कर्व जोड़ें';
// **THE HEADER READS LIKE EPANET'S OWN CURVE EDITOR** (Tom, 2026-09-05: *"Just to be parallel with
// EPANET, put pump ID (with new ID label above it) and Description on row/line 1 and Type selector
// and Equation (for pump head) on row/line 2."*). EPANET calls the control "Curve Type", so that is
// what it is called here; `lpn_library_curve_type_tip` above stays as its tip, where the longer sentence
// belongs.
$ec_lang['lpn_library_curve_type']='कर्व प्रकार';
// **THE FIT, WRITTEN OUT, AND IT IS DERIVED AND STORED NOWHERE.** EPANET's curve editor prints the
// fitted equation under the type; this one prints the same thing for a pump head curve and nothing
// at all for a kind that has no equation, because a placeholder there would be a promise of an
// answer that does not exist.
$ec_lang['lpn_library_curve_equation']='समीकरण';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curve_equation_tip']='बिंदुओं के अनुसार फ़िट किया गया कर्व, और नीचे दिए प्लॉट पर खींची गई रेखा। यह हर बार दिखाए जाने पर बिंदुओं से निकाला जाता है और कभी सहेजा नहीं जाता, और इसकी संख्याएँ ऊपर दी तालिका की इकाइयों में हैं। बिल्ट-इन सॉल्वर इसी समीकरण पर चलता है; EPANET इंजन स्वयं बिंदुओं को पढ़ता है।';
// **NOW A GRID, SO THIS SENTENCE IS ABOUT PASTING INTO ONE** (Tom, 2026-09-05: *"The line given is
// worse than EPANET, and it really can't take a spreadsheet paste."*). Shown once under the section
// heading rather than once per curve, so it is a note and no longer a tip.
$ec_lang['lpn_library_curve_values_tip']='स्प्रेडशीट में एक या दो कॉलम चुनें, उन्हें कॉपी करें, और जहाँ आप उन्हें रखना चाहते हैं उस पहली सेल में पेस्ट करें। ज़रूरत के अनुसार पंक्तियाँ जोड़ दी जाती हैं। आप EPANET फ़ाइल से सीधे कॉपी की गई पंक्तियाँ भी पेस्ट कर सकते हैं, जिसमें कर्व का नाम भी शामिल है।';
// EPANET states a curve's description in the comment above its rows, and this page has read it and
// written it back since Task 586 without showing it to anybody.
$ec_lang['lpn_library_curve_remove_point']='यह बिंदु हटाएँ';
// The OUT direction of ROADMAP Task 186: two columns, tab separated, ready to paste into a
// spreadsheet. The prompt is what a browser that refuses the clipboard gets instead.
$ec_lang['lpn_library_curve_copy']='बिंदु कॉपी करें';
$ec_lang['lpn_library_curve_copy_tip']='हर बिंदु को दो स्तंभों के रूप में कॉपी करें, स्प्रेडशीट में पेस्ट करने के लिए तैयार।';
$ec_lang['lpn_library_curve_copy_manual']='ये बिंदु कॉपी करें';
$ec_lang['lpn_library_curve_used_by']='इस कर्व का उपयोग करने वाले तत्व';
$ec_lang['lpn_library_curve_unused']='कोई भी इस कर्व का उपयोग नहीं करता।';
// **A CURVE IN USE IS NOT DELETED.** A junction with no pattern still has a steady demand, so
// clearing a pattern reference is harmless; a pump with no curve is a lossless connection, so the
// same gesture would quietly turn a pumped system into an open one. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_curve_in_use']='इस कर्व का उपयोग करने वाले तत्व ({count}): {ids}। पहले उन्हें कोई अन्य कर्व निर्दिष्ट करें, फिर इसे हटाएँ।';
// The two column headings for a curve this page does not compute with -- a tank volume curve, or one
// a file stated that nothing here reads. Naming a quantity would be inventing one.
$ec_lang['lpn_library_curve_x']='X';
$ec_lang['lpn_library_curve_y']='Y';
// ---- THE PIPE TYPE LIBRARY (Task 465) --------------------------------------------------------
// A definition several pipes refer to for their physical properties. Bound by ID and never by name:
// a library that matches its items by LABEL re-points every reference the moment two labels collide
// (dev/pipe-library-design.md §4), so the picker shows the name and the document stores the id.
$ec_lang['lpn_library_pipetypes']='पाइप प्रकार';
$ec_lang['lpn_library_pipetypes_tip']='एक पाइप प्रकार एक परिभाषा है जिसे कई पाइप अपने व्यास, खुरदरापन और प्रतिक्रिया गुणांकों के लिए संदर्भित कर सकते हैं। परिभाषा संपादित करने पर उसका उपयोग करने वाला हर पाइप संपादित हो जाता है।';
// **WHAT A DEFINITION CONTAINS IS THE USER\'S CHOICE**, and the note has to say so: a type that
// states a roughness and no diameter is the way a real approved-materials table handles two ages of
// the same material, and it is the half of Tom\'s shape that makes the feature work.
$ec_lang['lpn_library_pipetypes_note']='हर प्रोजेक्ट की अलग पाइप प्रकार लाइब्रेरी होती है। पाइप प्रकार की परिभाषा में गुण खाली छोड़े जा सकते हैं; उदाहरण के लिए, पाइप प्रकार खुरदरापन बता सकता है और व्यास नहीं। पाइप प्रकार पाइपों को पाइप गुणों में सौंपे जाते हैं। यहाँ परिभाषा संपादित करने से उसे संदर्भित करने वाला हर पाइप बदल जाता है।';
$ec_lang['lpn_library_pipetype_add']='एक पाइप प्रकार जोड़ें';
$ec_lang['lpn_library_pipetype_blank_tip']='पाइप प्रकार परिभाषा में खाली गुण हर पाइप के लिए अलग-अलग दर्ज किए जाने के लिए छोड़ दिए जाते हैं।';
$ec_lang['lpn_library_pipetype_used_by']='इस प्रकार का उपयोग करने वाले पाइप';
$ec_lang['lpn_library_pipetype_unused']='कुछ भी इस पाइप प्रकार का उपयोग नहीं करता।';
// A TYPE IN USE IS NOT DELETED, for the reason the curve above is not: deleting it would change the
// diameter and the roughness of every pipe that stated it, in silence. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_pipetype_in_use']='इस पाइप प्रकार का उपयोग करने वाले पाइप ({count}): {ids}। इसे हटाने से पहले उन्हें इससे अलग करें।';
// The pipe popup\'s own selector and the two controls beside it.
$ec_lang['lpn_field_pipetype']='पाइप प्रकार';
$ec_lang['lpn_field_pipetype_tip']='प्रोजेक्ट लाइब्रेरी में वह पाइप प्रकार जिसका यह पाइप उपयोग करता है। पाइप प्रकार में शामिल गुण यहाँ संपादन के लिए अक्षम हैं। यहाँ संपादन सक्षम करने के लिए पाइप प्रकार को अलग करें।';
$ec_lang['lpn_pipetype_none']='कोई पाइप प्रकार चयनित नहीं';
$ec_lang['lpn_pipetype_detach']='पाइप प्रकार से अलग करें';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pipetype_detach_tip']='यह पाइप अपने प्रकार से जो मान पढ़ता है, उन्हें पाइप में ही कॉपी कर देता है और प्रकार का उपयोग बंद कर देता है। पाइप के मान अभी नहीं बदलते, और अब से आप इन मानों को यहाँ संपादित कर सकते हैं।';
// ---- THE FITTINGS LIBRARY (ROADMAP Task 590, dev/pipe-library-design.md §3) ----
// A pipe's minor loss is a SUM of named fittings and quantities -- Crane Technical Paper 410's
// additive-K method, which is what Bentley's Minor Loss Collection and KYPipe's SigmaM both offer.
// Bound by id like the pipe types above it, and for the same Bentley finding.
$ec_lang['lpn_library_fittings']='फ़िटिंग';
$ec_lang['lpn_library_fittings_tip']='स्थानीय हानि गुणांक वाली फ़िटिंग, सूचियों में समूहित';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_fittings_note']='हर प्रोजेक्ट की अलग फ़िटिंग लाइब्रेरी होती है। फ़िटिंग सूची में फ़िटिंग होती हैं, हर एक की मात्रा के साथ, और यह जुड़कर एक स्थानीय हानि गुणांक बनाती है। पाइप और पाइप प्रकार दोनों किसी सूची को संदर्भित कर सकते हैं।';
// **WHERE THE OFFERED NUMBERS CAME FROM, STATED TO THE READER RATHER THAN ONLY IN THE SOURCE.** An
// unsourced coefficient is worse than none, because it looks authoritative; and a coefficient is a
// starting point, since the real one depends on the size and the make of the fitting. This names
// EPANET because the reader is looking at its numbers right now, which is the test that mention has
// to pass (dev/language-strings.md).
$ec_lang['lpn_library_fittings_source']='यहाँ दी गई फ़िटिंगें EPANET 2.2 उपयोगकर्ता मैनुअल की तालिका 3.3 की तेरह फ़िटिंगें हैं। किसी एक को चुनने पर उसका गुणांक पंक्ति में कॉपी हो जाता है, जहाँ आप उसे बदल सकते हैं। एक गुणांक फ़िटिंग के आकार और बनावट पर निर्भर करता है, इसलिए इस तालिका को अंतिम मानों के बजाय शुरुआती बिंदु मानें।';
$ec_lang['lpn_library_fittings_add']='एक फ़िटिंग सूची जोड़ें';
$ec_lang['lpn_library_fittings_used_by']='इस फ़िटिंग सूची का उपयोग करने वाले पाइप';
$ec_lang['lpn_library_fittings_unused']='कुछ भी इस फ़िटिंग सूची का उपयोग नहीं करता।';
// A LIST IN USE IS NOT DELETED, for the reason a pipe type in use is not: it would change the minor
// loss of every pipe that referred to it, in silence. {count} and {ids} are placeholders (Task 193).
$ec_lang['lpn_library_fittings_in_use']='इस फ़िटिंग सूची का उपयोग करने वाले पाइप ({count}): {ids}। इसे हटाने से पहले उन्हें इससे अलग करें।';
// Importing libraries out of another project file (ROADMAP Task 611). ONE WIZARD, ONE DOOR: the
// Import libraries row under File, and nothing in the Libraries box (Tom, 2026-09-18: 'Remove
// buttons except at the File menu.'). The label and its tip name no particular library, because
// the FILE decides what is on offer rather than whatever section anybody was looking at.
$ec_lang['lpn_library_import']='लाइब्रेरी…';
$ec_lang['lpn_library_import_tip']='कोई अन्य प्रोजेक्ट फ़ाइल चुनें और उससे पूरी लाइब्रेरी इस प्रोजेक्ट में कॉपी करें। जिसका नाम यहाँ पहले से लिया गया है उसे छोड़ दिया जाता है और सूचीबद्ध किया जाता है, ताकि आपके पास पहले से जो है वह न बदले।';
// The chooser, which is step 2 of the wizard: what the chosen file turned out to hold. The count
// beside each name is the only thing on that screen that says what the file actually has in it.
$ec_lang['lpn_library_import_choose']='{file} से कॉपी करने के लिए क्या चुनना है';
$ec_lang['lpn_library_import_count']='{name} ({count})';
$ec_lang['lpn_library_import_note']='आप जिस भी लाइब्रेरी को चेक करते हैं वह पूरी कॉपी होती है। बाद में जो नहीं चाहिए उसे उसी तरह हटाएँ जैसे आप कोई अन्य प्रविष्टि हटाते हैं।';
$ec_lang['lpn_library_import_go']='आयात करें';
$ec_lang['lpn_library_import_no_libraries']='उस प्रोजेक्ट फ़ाइल में कॉपी करने के लिए कोई लाइब्रेरी नहीं है।';
$ec_lang['lpn_library_import_heading']='{file} से आयातित';
$ec_lang['lpn_library_import_added']='कॉपी की गईं: {names}';
$ec_lang['lpn_library_import_conflict']='छोड़ी गईं, क्योंकि इस प्रोजेक्ट में पहले से उसी नाम की एक मौजूद है: {names}। यहाँ कुछ नहीं बदला गया। यदि आप दोनों चाहते हैं तो किसी एक का नाम बदलें और फिर से आयात करें।';
// Said under ONE library's heading in the receipt, where 'these' is that library. The whole-file
// case is lpn_library_import_no_libraries above, which has no heading over it to lean on.
$ec_lang['lpn_library_import_none']='उस प्रोजेक्ट फ़ाइल में इनमें से कॉपी करने के लिए कुछ भी नहीं है।';
$ec_lang['lpn_library_import_curve_shape']='ये कर्व फ़ाइल में लिखे अनुसार ही आयात किए गए, और जब तक इनका पहला स्तंभ हर बिंदु से अगले तक बढ़ता न हो, कोई रन इनमें से किसी का उपयोग नहीं कर सकता: {names}';
$ec_lang['lpn_library_import_needs_fittings']='ये पाइप प्रकार ऐसी फ़िटिंग सूची को संदर्भित करते हैं जो इस प्रोजेक्ट में नहीं है: {names}। इन संदर्भों को हल करने के लिए उसी फ़ाइल से फ़िटिंग लाइब्रेरी आयात करें।';
// Said in the CHOOSER, above the Import button, and never in the receipt: it is a fact to weigh
// before importing, not a note about what has already been done. A DISCLOSURE and not an offer to
// convert, because changing a unit on this page reinterprets a typed number rather than converting
// it, and a number that came from a file is the user's. {name} is the quantity, {mine} and {theirs}
// the two unit labels, each read off this project's own unit selector.
// WORDED BY TOM, 2026-09-18, after using it: 'This is too wordy and confusing. Have mercy on the
// humans.' It opens with the word Warning and says Not recommended because he wants the
// discouragement explicit; the per-quantity lines below carry the whole of the detail. Do not
// restore the longer explanation, and do not add a convert button it would read as offering.
$ec_lang['lpn_library_import_units']='चेतावनी: इकाइयाँ मेल नहीं खातीं। जैसा है वैसा आयात किया जाएगा। अनुशंसित नहीं।';
$ec_lang['lpn_library_import_units_line']='{name}: यह प्रोजेक्ट {mine} दिखाता है, फ़ाइल {theirs} दिखाती है।';
$ec_lang['lpn_fitting_qty']='मात्रा';
$ec_lang['lpn_fitting_name']='फ़िटिंग';
$ec_lang['lpn_fitting_k']='गुणांक';
$ec_lang['lpn_fitting_add']='एक फ़िटिंग जोड़ें';
$ec_lang['lpn_fitting_remove']='हटाएँ';
$ec_lang['lpn_fitting_total']='कुल स्थानीय हानि गुणांक, k';
// The pipe popup\'s own selector.
$ec_lang['lpn_field_fittings']='फ़िटिंग सूची';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_fittings_tip']='प्रोजेक्ट लाइब्रेरी से फ़िटिंगों की एक सूची। इसकी मात्राएँ और गुणांक जुड़कर इस पाइप का स्थानीय हानि गुणांक बनाते हैं, और फिर गुणांक बॉक्स केवल पढ़ने योग्य रह जाता है। गुणांक स्वयं टाइप करने के लिए इसे अचयनित छोड़ें।';
$ec_lang['lpn_fittings_none']='कोई फ़िटिंग सूची चयनित नहीं';
// EPANET 2.2 user manual, Table 3.3, Minor Loss Coefficients for Selected Fittings. THE MANUAL\'S
// OWN THIRTEEN NAMES, in its own order. CLAUDE.md: default to the EPANET terminology, since a
// hydraulic engineer has to recognise every one of these.
$ec_lang['lpn_fitting_globe']='ग्लोब वाल्व, पूर्ण खुला';
$ec_lang['lpn_fitting_angle']='एंगल वाल्व, पूर्ण खुला';
$ec_lang['lpn_fitting_swingcheck']='स्विंग चेक वाल्व, पूर्ण खुला';
$ec_lang['lpn_fitting_gate']='गेट वाल्व, पूर्ण खुला';
$ec_lang['lpn_fitting_elbow_short']='लघु त्रिज्या एल्बो';
$ec_lang['lpn_fitting_elbow_medium']='मध्यम त्रिज्या एल्बो';
$ec_lang['lpn_fitting_elbow_long']='दीर्घ त्रिज्या एल्बो';
$ec_lang['lpn_fitting_elbow_45']='45 डिग्री एल्बो';
$ec_lang['lpn_fitting_return_bend']='बंद रिटर्न बेंड';
$ec_lang['lpn_fitting_tee_run']='मानक टी, रन से होकर प्रवाह';
$ec_lang['lpn_fitting_tee_branch']='मानक टी, शाखा से होकर प्रवाह';
$ec_lang['lpn_fitting_entrance']='वर्गाकार प्रवेश';
// Tom, 2026-09-30, ruling sprint 2026-09-30-golf item 1: _syn = "All junctions" / "Selected junctions".
$ec_lang['lpn_fitting_exit']='निकास';
// THE ONE ROW THAT IS NOT THE MANUAL\'S: a fitting the table does not carry, whose coefficient the
// user states. Without it the picker would quietly refuse every fitting nobody could source.
$ec_lang['lpn_fitting_other']='अन्य फ़िटिंग';
// ---- THE EXPORT ALERT (ROADMAP Task 465 slice 5) ----
// The same discipline js/lpn-inp.js applies on IMPORT, pointed the other way: report the
// difference, never drop it silently. **TWO THINGS FLATTEN AND THEY DO NOT SHARE A MESSAGE** -- a
// pipe type loses its INDIRECTION while every number still goes out byte for byte, and a fittings
// list loses its ITEMISATION while the total goes out exactly as it stood. It names EPANET because
// the reader has just asked for an EPANET file, which is the test a mention has to pass.
$ec_lang['lpn_inp_export_flat_lead']='निर्यातित EPANET फ़ाइल संख्यात्मक रूप से इस प्रोजेक्ट के बराबर है। लेकिन इसमें निम्नलिखित चीज़ों के लिए कोई स्थान नहीं है:';
$ec_lang['lpn_inp_export_flat_types']='यहाँ पाइप ({n}) पाइप प्रकारों ({t}) को संदर्भित करते हैं। फ़ाइल में इन पाइपों में से हर एक संख्याओं की अपनी प्रति रखता है, इसलिए उत्तर वही रहते हैं। फ़ाइल पाइप प्रकार स्वयं नहीं रख सकती, इसलिए एक परिभाषा और उसका उपयोग करने वाले हर पाइप के बीच का संबंध केवल प्रोजेक्ट फ़ाइल में दर्ज होता है।';
$ec_lang['lpn_inp_export_flat_coords']='EPANET फ़ाइल हर नोड के लिए एक स्थिति रखती है। यह परिदृश्य इनमें से {n} को कहीं और रखता है, और फ़ाइल में वही स्थितियाँ हैं। हर अन्य परिदृश्य अपनी स्थितियाँ केवल प्रोजेक्ट फ़ाइल में रखता है।';
$ec_lang['lpn_inp_export_flat_fittings']='एक EPANET फ़ाइल आपकी प्रोजेक्ट फ़ाइल में मौजूद एल्बो, वाल्व और टी की सूची नहीं रख सकती। यहाँ पाइपों ({n}) का स्थानीय हानि गुणांक एक फ़िटिंग सूची से जोड़ा गया है। कुल जस का तस फ़ाइल में जाता है, इसलिए उत्तरों में कुछ नहीं बदलता।';
$ec_lang['lpn_library_controls']='नियंत्रण';
$ec_lang['lpn_library_controls_tip']='नियंत्रण एक कथन है जो टैंक के जल स्तर, नोड के दाब या समय के आधार पर किसी लिंक को खोलता या बंद करता है, या उसकी सेटिंग बदलता है।';
// A verb and its object, not a bare "Add": a bare imperative is the hardest kind of string to
// translate well, and there are two of these buttons a few centimetres apart.
$ec_lang['lpn_library_pattern_add']='पैटर्न जोड़ें';
$ec_lang['lpn_library_pattern_values']='गुणक';
$ec_lang['lpn_library_pattern_values_tip']='गुणक, स्पेस या कॉमा से अलग किए हुए। यदि आपके पास स्प्रेडशीट का कोई कॉलम है तो उसे पेस्ट करें। यह सूची पूरे रन के दौरान दोहराती रहती है, इसलिए इसे पूरे रन को कवर करने की ज़रूरत नहीं है।';
// {n} values, {step} apart, covering {span}. Placeholders rather than three joined fragments
// (Task 193): the order of the three differs by language and a sandwich cannot express that.
$ec_lang['lpn_library_pattern_span']='गुणक ({n}), {step} की दूरी पर, {span} को कवर करते हुए';
// Under the pattern graph, beside the clock-time row: the ordinal of each time period (1, 2, 3).
$ec_lang['lpn_library_pattern_axis_step']='चरण';
$ec_lang['lpn_library_pattern_none']='कोई पैटर्न नहीं';
// The blank first option of a selector whose blank follows a project-wide default (a junction's or
// customer's demand pattern, a pump's price pattern and efficiency curve). Tom, 2026-10-04.
$ec_lang['lpn_choice_default']='डिफ़ॉल्ट';
$ec_lang['lpn_settings_default_pattern']='डिफ़ॉल्ट डिमांड पैटर्न';
$ec_lang['lpn_settings_default_pattern_tip']='बिना पैटर्न वाला हर जंक्शन इसी का उपयोग करता है।';
$ec_lang['lpn_junction_pattern_unknown']='इस प्रोजेक्ट में किसी पैटर्न की ID {id} नहीं है, इसलिए जंक्शन को जैसा था वैसा ही छोड़ दिया गया।';
$ec_lang['lpn_settings_default_pattern_none']='कोई नहीं (स्थिर)';
$ec_lang['lpn_demand_pattern_default']='(डिफ़ॉल्ट: {id})';
$ec_lang['lpn_demand_pattern_constant']='(स्थिर)';
$ec_lang['lpn_library_pattern_default_mark']='(डिफ़ॉल्ट)';
$ec_lang['lpn_library_pattern_default_tip']='डिफ़ॉल्ट माँग पैटर्न। इसे सेटिंग्स, डिफ़ॉल्ट डिमांड पैटर्न में बदलें।';
$ec_lang['lpn_library_pattern_default_deleted_to']='पैटर्न {id} डिफ़ॉल्ट माँग पैटर्न था। बिना पैटर्न वाले जंक्शन अब पैटर्न {now} का उपयोग करते हैं।';
$ec_lang['lpn_library_pattern_default_deleted_none']='पैटर्न {id} डिफ़ॉल्ट माँग पैटर्न था। बिना पैटर्न वाले जंक्शन अब स्थिर माँग का उपयोग करते हैं।';
$ec_lang['lpn_library_pattern_default_deleted_also']='जिन परिदृश्यों में यह भी उनका डिफ़ॉल्ट था: {list}।';
$ec_lang['lpn_library_pattern_default_deleted_in']='पैटर्न {id} इन परिदृश्यों में डिफ़ॉल्ट माँग पैटर्न था: {list}।';
$ec_lang['lpn_library_control_add']='नियंत्रण जोड़ें';
// THE KEYWORDS IN THE EXAMPLES ARE NOT TRANSLATED and must be left exactly as they are: LINK,
// OPEN, CLOSED, IF, NODE, ABOVE, BELOW, AT, TIME and CLOCKTIME are what the reader types into the
// box, and the page reads back only those words. Translate the sentence around them.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_control_tip']='एक वाक्य, EPANET के शब्दों में। चार रूप: LINK 9 OPEN IF NODE 2 BELOW 110, LINK 9 CLOSED IF NODE 2 ABOVE 140, LINK 10 OPEN AT TIME 1, और LINK 12 CLOSED AT CLOCKTIME 3 AM। OPEN या CLOSED की जगह आप एक संख्या लिख सकते हैं, जो वाल्व सेटिंग या पंप गति है। कीवर्ड अंग्रेज़ी में ही रहने दें; यह पृष्ठ इन्हें ही पढ़ता है।';
$ec_lang['lpn_library_control_ok']='✓ समझ लिया गया';
$ec_lang['lpn_library_control_bad']='⚠ समझ में नहीं आया';
$ec_lang['lpn_library_control_missing']='⚠ इस नेटवर्क में {id} नाम की कोई चीज़ नहीं है';
$ec_lang['lpn_library_rules']='नियम';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rules_tip']='जब जल स्तर, दाब, प्रवाह या समय किसी तय मान तक पहुँचता है, तब नियम किसी लिंक को खोलता या बंद करता है, या उसकी सेटिंग बदलता है। नियम एक से अधिक शर्त जाँच सकता है और शर्त असत्य होने पर की जाने वाली कार्रवाई बता सकता है।';
$ec_lang['lpn_library_rule_add']='एक नियम जोड़ें';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rule_tip']='प्रति पंक्ति एक उपवाक्य। "ALL CAPS" में उदाहरणों के साथ विवरण आगे हैं। पंक्ति 1: नियम का नाम, "RULE 1"। पंक्ति 2: शर्त, "IF TANK 2 LEVEL BELOW 17.1"। पंक्ति 3: कार्रवाई, "THEN PUMP 9 STATUS IS OPEN"। पंक्ति 4: प्राथमिकता, "PRIORITY 1"। एक से अधिक शर्त जाँचने के लिए "AND" या "OR" पंक्तियाँ जोड़ें, और शर्त असत्य होने पर कार्रवाई बताने के लिए "ELSE" पंक्तियाँ जोड़ें। शर्त किसी नोड पर LEVEL, HEAD, GRADE, PRESSURE या DEMAND, किसी लिंक पर FLOW, STATUS या SETTING, या SYSTEM पर TIME और CLOCKTIME पढ़ सकती है। प्रोजेक्ट की एकसमान इकाइयों का उपयोग करें। कीवर्ड अंग्रेज़ी में होने चाहिए।';
$ec_lang['lpn_library_rule_ok']='✓ यह नियम पढ़ा गया';
$ec_lang['lpn_library_rule_bad']='⚠ यह नियम पढ़ा नहीं जा सका';
// PER JUNCTION, so it is in the property popup and not in this box -- the Settings rule ("if it is
// for the entire project it is in Settings") drawn on its other side. Without it a pattern you
// author can only be used by making it the default one, which is not what a library is for.
// TWO DIFFERENT QUANTITIES, and the page shows both (Tom, 2026-08-25). The BASE demand is the
// number the user typed or the file stated; the DEMAND is that number with its pattern applied at
// the moment on the clock, which is what the pipes around the node actually carry. Reading Net3's
// junctions as "Demand" while the pipes carried 1.34 times as much made a labelling defect look
// like a solver defect. 'Demand' itself stays bpn_demand -- the concept-level label reuse this page
// already makes for it.
$ec_lang['lpn_field_base_demand']='आधार माँग';
// **REWORDED BY TOM, 2026-08-27**, for demand categories (Task 468): a junction's base demand is a
// LIST now, so "the base demand multiplied by its pattern" was true only of a one-category
// junction. The first sentence is his wording verbatim; the second is the one that was already
// there and is untouched, because it says the other thing this tip exists for -- that the number
// is a RESULT and not a field. The key has never been translated, so the reword cost nothing.
$ec_lang['lpn_result_demand_tip']='दिखाए गए समय-चरण पर इस नोड द्वारा खींचा गया प्रवाह: हर आधार माँग को उसके पैटर्न से गुणा करके, सबको जोड़ा गया। यह परिणाम है, इनपुट नहीं।';
$ec_lang['lpn_field_demand_pattern']='डिमांड पैटर्न';
// A JUNCTION’S DEMAND IS A LIST (Task 468). The PATTERN says what KIND of user this is
// (“residential”); the CATEGORY says WHO it is (“Elm Acres”). Nothing validates a category and there
// is no list to choose one from, which is why the tip describes it rather than instructing.
$ec_lang['lpn_demand_add']='माँग श्रेणी जोड़ें';
$ec_lang['lpn_demand_remove']='यह माँग हटाएँ';
// A RESERVOIR AND A PUMP TAKE A PATTERN TOO, on the same rule: whole-project settings live in the
// Libraries box, one asset’s own choice lives in its property popup.
$ec_lang['lpn_field_head_pattern']='हेड पैटर्न';
$ec_lang['lpn_field_head_pattern_tip']='इस जलाशय का जल-स्तर रन के दौरान कैसे ऊपर-नीचे होता है। ऊपर दिए गए हेड को पैटर्न से गुणा किया जाता है।';
$ec_lang['lpn_field_pump_speed']='सापेक्ष गति';
$ec_lang['lpn_field_pump_speed_tip']='प्रकाशित प्रदर्शन कर्व बनाने में उपयोग की गई घूर्णन गति के सापेक्ष। गति पैटर्न होने पर अनदेखा किया जाता है (स्केल नहीं किया जाता)।';
$ec_lang['lpn_field_speed_pattern']='गति पैटर्न';
$ec_lang['lpn_field_speed_pattern_tip']='हर पैटर्न प्रविष्टि आधार मान को स्केल करने के बजाय रन के उस भाग की सापेक्ष गति देती है।';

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
$ec_lang['lpn_search_menu']='नाम से कोई जगह खोजें…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_search_tip']='पहली बार उपयोग पर अनुमति माँगी जाती है, क्योंकि खोजें OpenStreetMap की जगह-नाम सेवा को भेजी जाती हैं।';
$ec_lang['lpn_search_bar']='नाम से खोजें…';
// The four paragraphs of the ask: what is sent and to whom; why this is a separate question from
// the map pictures; the question itself; and what a no costs (nothing).
$ec_lang['lpn_search_consent_1']='जगह के नाम से खोजना आपके टाइप किए शब्दों को nominatim.openstreetmap.org को भेजता है, जो OpenStreetMap Foundation की मुफ़्त जगह-नाम सेवा है।';
$ec_lang['lpn_search_consent_2']='यह आपके प्रोजेक्ट के पीछे दिख रहे सड़क-मानचित्र चित्रों से अलग सेवा है। वे चित्र केवल यह बताते हैं कि आप कहाँ देख रहे हैं। एक खोज यह बताती है कि आपने क्या टाइप किया। जगह-नाम सेवा को आपके खोज-शब्द और आपका IP पता मिलेगा। हम इसके अलावा कुछ नहीं भेजते, और हम आपकी खोजों का कोई रिकॉर्ड नहीं रखते।';
$ec_lang['lpn_search_consent_3']='क्या हम आपकी खोजें जगह-नाम सेवा को भेज सकते हैं?';
$ec_lang['lpn_search_consent_4']='यदि आप ना कहते हैं, तो इस पृष्ठ पर बाकी सब कुछ बिल्कुल वैसे ही काम करता रहेगा जैसे अभी करता है, जिसमें किसी अक्षांश और देशांतर पर जाएँ भी शामिल है। हाँ को हम याद रखते हैं ताकि हमें फिर से पूछना न पड़े। ना को बिल्कुल नहीं सहेजा जाता।';
$ec_lang['lpn_search_refused']='जगह-नाम खोज बंद है, और कुछ नहीं भेजा गया। आप अब भी किसी अक्षांश और देशांतर पर जाएँ का उपयोग कर सकते हैं।';
$ec_lang['lpn_search_prompt']='नाम से कोई जगह खोजें। कोई शहर, सड़क, या स्थल — उदाहरण के लिए: Petaluma, California';
$ec_lang['lpn_search_empty']='खोजने के लिए किसी जगह का नाम टाइप करें।';
$ec_lang['lpn_search_working']='खोजा जा रहा है…';
$ec_lang['lpn_search_busy']='एक खोज पहले से चल रही है। उसके पूरा होने की प्रतीक्षा करें।';
$ec_lang['lpn_search_choose']='एक से ज़्यादा जगहें मेल खाती हैं। कौन-सी?';
$ec_lang['lpn_search_nochoice']='कुछ नहीं चुना गया, इसलिए मानचित्र नहीं हिला।';
$ec_lang['lpn_search_badchoice']='यह सूची की किसी संख्या से मेल नहीं खाता।';
$ec_lang['lpn_search_none']='उस नाम के लिए कुछ नहीं मिला।';
// Five different failures, five different next actions. Keep them distinct in translation too --
// "search failed" for all five is exactly what this set exists to avoid.
$ec_lang['lpn_search_rate']='जगह-नाम सेवा ने अनुरोध दर सीमित कर दी है। एक मिनट प्रतीक्षा करें और फिर कोशिश करें।';
$ec_lang['lpn_search_http']='जगह-नाम सेवा ने एक त्रुटि के साथ जवाब दिया।';
$ec_lang['lpn_search_timeout']='जगह-नाम सेवा ने समय पर जवाब नहीं दिया। इस पृष्ठ पर बाकी सब कुछ इसके बिना काम करता है।';
$ec_lang['lpn_search_unreadable']='जगह-नाम सेवा ने ऐसा कुछ भेजा जिसे यह पृष्ठ पढ़ नहीं सका।';
$ec_lang['lpn_search_offline']='हम जगह-नाम सेवा तक नहीं पहुँच सके। हो सकता है आप ऑफ़लाइन हों। इस पृष्ठ पर बाकी सब कुछ इसके बिना काम करता है, जिसमें किसी अक्षांश और देशांतर पर जाएँ भी शामिल है।';
$ec_lang['lpn_search_toofast']='जगह-नाम सेवा प्रति सेकंड एक खोज की अनुमति देती है। थोड़ी देर में फिर कोशिश करें।';
$ec_lang['lpn_search_nofetch']='यह ब्राउज़र जगह-नाम सेवा तक नहीं पहुँच सकता।';
// Shown three times -- the menu tip, the confirm and the result notice -- so that the three cannot
// drift into three different claims about the same data. One sentence, translated once.
$ec_lang['lpn_terrain_accuracy']='Mapbox इसे कई सार्वजनिक स्तर डेटासेट से जोड़कर बनाता है, इसलिए इसकी सटीकता स्थान पर निर्भर करती है। जहाँ कोई राष्ट्रीय lidar सर्वे मौजूद है, जैसे अमेरिका के अधिकांश हिस्से में USGS 3DEP और अन्य जगहों पर उसके समकक्ष, वहाँ यह क्षैतिज रूप से एक मीटर से बेहतर और खड़ी दिशा में कुछ दशमलव मीटर तक सटीक हो सकता है। जहाँ केवल वैश्विक डेटा मौजूद है वहाँ यह क्षैतिज रूप से लगभग 30 मीटर और खड़ी दिशा में कई मीटर तक है। Mapbox यह नहीं बताता कि कौन-सा स्रोत लागू है। इसे एक सर्वे नहीं, बल्कि एक कंटूर मानचित्र मानें: जिस भी मान पर डिज़ाइन निर्भर है, उसे सत्यापित करें।';
$ec_lang['lpn_terrain_consent_1']='स्तर भरना हर उस नोड की स्थिति भेजता है जिसे एक स्तर चाहिए — उसका अक्षांश और देशांतर — api.mapbox.com को, ताकि वहाँ की ज़मीन का स्तर पता किया जा सके।';
$ec_lang['lpn_terrain_consent_2']='यह आपके प्रोजेक्ट के पीछे दिख रहे मानचित्र चित्रों से अलग सवाल है। वे चित्र केवल यह बताते हैं कि आप कहाँ देख रहे हैं। ये स्थितियाँ आपका नेटवर्क ही हैं। Mapbox को वे निर्देशांक और आपका IP पता मिलेगा। हम इसके अलावा कुछ नहीं भेजते: न नाम, न पाइप, न प्रोजेक्ट। हम इसका कोई रिकॉर्ड नहीं रखते, और आपके इस सवाल के जवाब के अलावा इस डिवाइस पर कुछ भी सहेजा नहीं जाता।';
$ec_lang['lpn_terrain_consent_3']='क्या हम आपके नोड की स्थितियाँ Mapbox को भेज सकते हैं?';
$ec_lang['lpn_terrain_consent_4']='यदि आप ना कहते हैं, तो इस पृष्ठ पर बाकी सब कुछ बिल्कुल वैसे ही काम करता रहेगा जैसे अभी करता है, और आप पहले की तरह खुद ऊँचाइयाँ टाइप कर सकते हैं। हाँ को हम याद रखते हैं ताकि हमें फिर से पूछना न पड़े। ना को बिल्कुल नहीं सहेजा जाता।';
$ec_lang['lpn_terrain_refused']='स्तर नहीं भरे गए, और कुछ नहीं भेजा गया। उन्हें पहले की तरह हाथ से दर्ज किया जा सकता है।';
// {n} is a whole number, {k} a whole number, {v} an elevation with its unit, {m} and {f} whole
// numbers. Substituted, never concatenated.
$ec_lang['lpn_terrain_confirm']='{n} नोड का स्तर Mapbox DEM से भरें?';
$ec_lang['lpn_terrain_confirm_default_1']='हर नोड का स्तर पहले से मौजूद है, और उनमें से {n} अभी भी {v} पर हैं, जो नए नोड का प्रारंभिक स्तर है, आपके दर्ज किए गए स्तर के बजाय।';
$ec_lang['lpn_terrain_confirm_default_2']='उन नोड ({n}) के स्तर को Mapbox DEM के मानों से बदलें?';
$ec_lang['lpn_terrain_keep']='{k} नोड का स्तर पहले से मौजूद है और उसे बदला नहीं जाएगा।';
$ec_lang['lpn_terrain_undo']='एक Undo (Ctrl-Z) उन सबको वापस ले आता है।';
$ec_lang['lpn_terrain_requests']='{n} api.mapbox.com को अनुरोध।';
$ec_lang['lpn_terrain_busy']='स्तर पहले से भरे जा रहे हैं। उसके पूरा होने की प्रतीक्षा करें।';
$ec_lang['lpn_terrain_offmap']='ये नोड स्थितियाँ भू-भाग मानचित्र पर नहीं हैं, इसलिए कुछ नहीं भेजा गया।';
$ec_lang['lpn_terrain_too_wide']='ये नोड पृथ्वी के इतने बड़े हिस्से में फैले हैं कि एक ही संक्रिया में नहीं पढ़े जा सकते ({n} टाइल अनुरोध)। कुछ नहीं भेजा गया।';
$ec_lang['lpn_terrain_cancelled']='कुछ नहीं बदला और कुछ नहीं भेजा गया।';
$ec_lang['lpn_terrain_nofetch']='यह ब्राउज़र भू-भाग सेवा तक नहीं पहुँच सकता।';
$ec_lang['lpn_terrain_working']='ज़मीन की सतह पढ़ी जा रही है…';
// {status} is a number the service sent back, such as 403.
$ec_lang['lpn_terrain_denied']='भू-भाग सेवा ने अनुरोध अस्वीकार कर दिया ({status}), इसलिए कोई स्तर नहीं बदला गया। हो सकता है कि यह साइट जिस Mapbox टोकन का उपयोग करती है वह उस वेब पते की अनुमति न देता हो जिस पर आप हैं।';
$ec_lang['lpn_terrain_failed']='हम भू-भाग सेवा तक नहीं पहुँच सके, इसलिए कोई स्तर नहीं बदला गया। हो सकता है आप ऑफ़लाइन हों। इस पृष्ठ पर बाकी सब कुछ इसके बिना काम करता है।';
// A 429 is the service asking us to slow down. It is not a refusal and not a lost network, so it
// gets its own sentence: the same request works in a minute.
$ec_lang['lpn_terrain_rate_limited']='भू-भाग सेवा ने अनुरोध दर सीमित कर दी है (429), इसलिए कोई स्तर नहीं बदला गया। एक मिनट में फिर कोशिश करें।';
// Any other status the service sent back. {status} is that number.
$ec_lang['lpn_terrain_http']='भू-भाग सेवा ने एक त्रुटि के साथ उत्तर दिया ({status}), इसलिए कोई स्तर नहीं बदला गया। आपके नेटवर्क में कुछ भी गलत नहीं है।';
// Said when the nodes asked about have no position on the Earth at all, which is what a projected
// project reports when this page has no transform for its coordinate system.
$ec_lang['lpn_terrain_no_place']='उन नोड में से किसी का भी पृथ्वी पर कोई स्थान नहीं है, इसलिए कुछ नहीं भेजा गया और कोई स्तर नहीं बदला गया। भूमि सतह पढ़ने के लिए अक्षांश और देशांतर में एक प्रोजेक्ट चाहिए, या ऐसे प्रक्षेपण पर जिसे यह पृष्ठ रख सके।';
$ec_lang['lpn_terrain_done']='{n} ऊँचाइयाँ भरी गईं।';
$ec_lang['lpn_terrain_missed']='{m} पढ़ी नहीं जा सकीं और अभी भी खाली हैं।';
$ec_lang['lpn_terrain_partial']='{f} भू-भाग टाइल ने उत्तर नहीं दिया।';
$ec_lang['lpn_terrain_will_ids']='इन नोड को एक स्तर मिलेगा: {ids}';
$ec_lang['lpn_terrain_keep_ids']='वे नोड हैं: {ids}';
$ec_lang['lpn_terrain_filled_ids']='इन नोड को एक स्तर मिल गया: {ids}';
$ec_lang['lpn_terrain_blank_ids']='इन नोड में अभी भी कोई स्तर नहीं है: {ids}';
$ec_lang['lpn_terrain_ids_more']='{ids}, और {n} और';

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
$ec_lang['lpn_analyze_menu']='विश्लेषण';
$ec_lang['lpn_analyze_menu_tip']='ऐसे विश्लेषण जो नेटवर्क को एक प्रति पर चलाते हैं: हर जंक्शन पर फायर फ्लो, हर पाइप, पंप और वाल्व की हानि, और ऊपर या नीचे स्केल की गई माँगें।';
$ec_lang['lpn_ff_menu']='फायर फ्लो विश्लेषण…';
$ec_lang['lpn_ff_menu_tip']='चयनित हर जंक्शन का फायर फ्लो के लिए परीक्षण करें, और शेष प्रणाली पर प्रभाव जाँचें';
$ec_lang['lpn_ff_title']='फायर फ्लो विश्लेषण';
$ec_lang['lpn_ff_intro']='हर जंक्शन बारी-बारी से अपनी मौजूदा माँग के ऊपर फायर फ्लो लेता है। रन स्क्रीन पर दिख रहे समय चरण पर नेटवर्क की प्रति का उपयोग करता है, इसलिए प्रोजेक्ट में कुछ नहीं बदलता।\n\nजब प्रोजेक्ट में विस्तारित अवधि सिमुलेशन हो, तब परखा गया रिपोर्टिंग चरण स्थिति चुनता है: स्क्रीन पर दिख रहा समय चरण, चुना गया रिपोर्टिंग चरण, परखे गए जंक्शनों में सबसे कम दाब वाला रिपोर्टिंग चरण, या हर रिपोर्टिंग चरण। अंतिम विकल्प हर रिपोर्टिंग चरण पर उस चरण के टैंक स्तरों, माँग पैटर्न और लिंक स्थितियों के साथ स्वीप चलाता है, और हर जंक्शन को उसके अपने सबसे खराब चरण पर दिखाता है, यानी सबसे कम उपलब्ध प्रवाह वाला चरण, सबसे कम प्रवाह का चरण स्तंभ में।\n\nफायर फ्लो को सामान्यतः अधिकतम दिन की माँग पर परखा जाता है, इसलिए पहले नेटवर्क को उसी स्थिति में सेट करें।\n\nपरखा गया हर जंक्शन पूरे नेटवर्क के लगभग 16 हल लेता है, इसलिए बड़ी प्रणाली में मिनट लगते हैं: चलाने से पहले जंक्शन चुनें, और आंशिक परिणाम रखने के लिए कभी भी रोकें।';
$ec_lang['lpn_ff_scope']='जाँचने के लिए जंक्शन';
$ec_lang['lpn_ff_all']='सभी जंक्शन';
$ec_lang['lpn_ff_selected']='चयनित जंक्शन';
$ec_lang['lpn_ff_no_junctions']='इस प्रोजेक्ट में अभी तक कोई जंक्शन नहीं है, इसलिए जाँचने के लिए कुछ नहीं है।';
$ec_lang['lpn_ff_no_selection']='कोई जंक्शन चयनित नहीं है। जंक्शन चयनित करें या सभी जंक्शन चुनें।';
$ec_lang['lpn_ff_skipped']='{n} चयनित तत्व जंक्शन नहीं हैं, इसलिए उनका परीक्षण नहीं किया गया।';
$ec_lang['lpn_ff_required']='आवश्यक फायर फ्लो';
$ec_lang['lpn_ff_required_tip']='लागू अग्नि संहिता या अग्नि प्राधिकरण द्वारा किसी हाइड्रेंट पर आवश्यक प्रवाह। हर जंक्शन का परीक्षण इसी मान से होता है, जब तक उस जंक्शन के लिए आवश्यक फायर फ्लो दर्ज न किया गया हो।';
$ec_lang['lpn_ff_required_own']='जिन जंक्शनों का अपना आवश्यक फायर फ्लो है वे इसके बजाय उसके मुकाबले जाँचे जाते हैं। उनकी संख्या: {n}।';
$ec_lang['lpn_ff_required_node_tip']='इस जंक्शन पर, जिस भूमि-उपयोग की यह सेवा करता है उसके लिए आवश्यक फायर फ्लो, लागू अग्नि संहिता या अग्नि प्राधिकरण से। इसे खाली छोड़ने पर जंक्शन का परीक्षण फायर फ्लो विश्लेषण बॉक्स के मान से होता है।';
$ec_lang['lpn_ff_residual']='बनाए रखने के लिए अवशिष्ट दाब';
$ec_lang['lpn_ff_residual_tip']='वह दाब जो जंक्शन को फायर फ्लो देते समय भी बनाए रखना होता है। AWWA M31 और NFPA 291, 20 psi (140 kPa) उपयोग करते हैं।';
$ec_lang['lpn_ff_design']='डिज़ाइन जाँच (सिस्टम पर असर)';
$ec_lang['lpn_ff_design_tip']='यह उस प्रश्न से अलग है कि जंक्शन प्रवाह दे सकता है या नहीं: वहाँ वह प्रवाह खींचे जाने पर, क्या कोई अन्य जंक्शन अपने न्यूनतम दाब से नीचे जाता है या कोई पाइप अपनी वेग सीमा से अधिक होता है? इस जाँच के लिए किसी अतिरिक्त गणना की आवश्यकता नहीं है।';
$ec_lang['lpn_ff_design_off']='कोई नहीं';
$ec_lang['lpn_ff_design_all']='सभी';
$ec_lang['lpn_ff_design_selected']='चयनित';
$ec_lang['lpn_ff_design_no_selection']='डिज़ाइन जाँच का दायरा चयनित पर सेट है, पर कोई तत्व चयनित नहीं है। तत्व चुनें या सभी विकल्प चुनें।';
$ec_lang['lpn_ff_minpressure']='अनुमत न्यूनतम प्रणाली दाब';
$ec_lang['lpn_ff_minpressure_tip']='एक जंक्शन जो इससे नीचे चला जाता है जबकि कोई दूसरा अपना फायर फ्लो खींच रहा है, उसे डिज़ाइन समस्या के रूप में रिपोर्ट किया जाता है।';
$ec_lang['lpn_ff_maxvelocity']='अनुमत अधिकतम वेग';
$ec_lang['lpn_ff_maxvelocity_tip']='फायर फ्लो खींचे जाने के दौरान इससे ऊपर चलने वाला पाइप डिज़ाइन समस्या के रूप में रिपोर्ट किया जाता है।';
// HOW HYDRANT LOSSES ARE ACCOUNTED FOR, STATED IN THE INTERFACE rather than left to be assumed
// (Tom, 2026-08-25: "I want to be very explicit and transparent... about how we account if at all
// for hydrant losses beyond the node."). IT LEADS WITH THE METHOD, NOT WITH THE ABSENCE: Tom read
// the first wording as "no losses are accounted for at the raw node", which is a hole in the tool
// rather than the deliberate and standard choice it actually is.
$ec_lang['lpn_ff_accounting']='दाब का मॉडल जंक्शन पर ही बनाया जाता है, जो सामान्य विधि है। हाइड्रेंट, उसकी पार्श्व पाइप और उसका नोज़ल मॉडल नहीं किए जाते, और नोज़ल पर दाब नोड से कम होता है।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_native']='बिल्ट-इन सॉल्वर उपयोग किया जाता है।';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_epanet']='EPANET इंजन उपयोग किया जाता है।';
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
$ec_lang['lpn_ff_run_title']='फायर फ्लो रन';
$ec_lang['lpn_ff_calculate']='रन करें';
$ec_lang['lpn_ff_stop']='रोकें';
$ec_lang['lpn_ff_working']='काम जारी: {total} में से {done} जंक्शन।';
$ec_lang['lpn_ff_stopped']='{total} में से {done} जंक्शनों के बाद रोका गया। नीचे दिए परिणाम वे हैं जो पहले ही पूरे हो चुके हैं।';
$ec_lang['lpn_ff_cost']='इस रन ने पूरे नेटवर्क को {solves} बार हल किया।';
// The results are about the network as it stood when the run finished. Opening a different network
// still clears them; an edit to THIS one no longer does (Tom, 2026-09-21) -- the user decides when
// to look at fresh rings, with the Clear button below for whenever they want to do it themselves.
$ec_lang['lpn_ff_stale']='ड्राइंग बदल गई, इसलिए फायर फ्लो परिणाम मिटा दिए गए। इसे फिर से रन करें।';
// Clears the rings on purpose -- the reader's own decision, not news the page has to break to them.
$ec_lang['lpn_ff_clear']='वलय साफ़ करें';
// **COUNTED THE SAME WAY THE ROWS ARE READ, or the summary contradicts the table above it.** The
// two failure modes are independent -- a junction can miss its fire flow AND pull its neighbours
// down -- so these three do not add up to the number of junctions, and that is correct rather than
// a rounding slip. Said as three separate facts for that reason.
$ec_lang['lpn_ff_summary']='{clean} जंक्शन सभी जाँचों में सफल रहे। {fire} जंक्शन फायर फ्लो में विफल रहे। {design} जंक्शनों ने शेष प्रणाली को प्रभावित किया।';
$ec_lang['lpn_ff_summary_error']='जंक्शन जिन्हें हल नहीं किया जा सका ({n})।';
// ONE WIDE TABLE, NOT TWO REPORTS (Tom, 2026-08-30, with a competitor's own table in front of him:
// "Normally they are kind of wide and they include the information from both tables in one table.")
// One run has always produced one result set holding both answers per junction, so two headings
// were this page showing its own architecture rather than the answer.
//
// THE HEADINGS ARE OURS, NOT THE COMPETITOR'S. Every column below is the MEANING of one of theirs
// written in this page's own words, and each is kept as narrow as the meaning allows: column width
// is king, and mid-word wrap is cheaper than a wide column.
$ec_lang['lpn_ff_report_all']='हर जाँचा गया जंक्शन';
$ec_lang['lpn_ff_col_junction']='जंक्शन';
$ec_lang['lpn_ff_col_static']='स्थिर दाब';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_col_static_tip']='किसी फायर फ्लो के लिए पानी निकाले जाने से पहले इस जंक्शन पर दाब, जबकि सिस्टम की सामान्य माँगें अभी भी चल रही हों। इसे मापने के लिए कुछ भी बंद नहीं किया जाता, इसलिए यह सिस्टम के लिए शून्य-प्रवाह वाला दाब नहीं है; यह वही दाब है जो मानचित्र इस जंक्शन पर दिखाता है। AWWA M31 और NFPA 291 दोनों इस रीडिंग को स्थिर दाब कहते हैं, और यहीं से एक फायर फ्लो परीक्षण शुरू होता है।';
$ec_lang['lpn_ff_col_available']='उपलब्ध प्रवाह';
$ec_lang['lpn_ff_col_required']='आवश्यक प्रवाह';
$ec_lang['lpn_ff_col_residual']='बनाए रखा अवशिष्ट';
$ec_lang['lpn_ff_col_atrequired']='आवश्यक प्रवाह पर दाब';
$ec_lang['lpn_ff_col_affected']='सबसे बुरा असर';
$ec_lang['lpn_ff_col_limit']='डिज़ाइन सीमा';
// **THE CELL THAT SAYS THE QUESTION WAS NEVER ASKED.** A junction that cannot deliver the required
// flow is never checked for what it would pull down, because the design question is not asked at a
// flow that cannot be drawn (js/lpn-fireflow.js). That cell used to print the same dash a PASSING
// junction prints, where the dash means "checked, and nothing was pulled down" -- good news drawn
// as no news.
$ec_lang['lpn_ff_not_checked']='जाँचा नहीं गया';
// **THE CELL FOR A JUNCTION THAT FAILED BEFORE THE TEST BEGAN.** If the residual is already unmet
// with nothing drawn, no fire flow test is run at all -- there is no available flow, no residual at
// it and no pressure at the required flow, because none of those was ever measured. A dash said
// that in a way nobody could read. Tom, 2026-09-02: *"I agree that a word or two is better."*
$ec_lang['lpn_ff_static_failed']='स्थिर विफल, इसलिए जाँचा नहीं गया';
// **THE LAST COLUMN NAMES WHAT WENT WRONG RATHER THAN GRADING THE JUNCTION** (Tom, 2026-09-02:
// *"What if we call it Failure modes and it can have two words, Fire and Design?"*). The two are
// independent: a junction can fail to deliver its fire flow AND pull its neighbours down, and the
// old single verdict could only name one of them.
$ec_lang['lpn_ff_col_modes']='विफलता मोड';
$ec_lang['lpn_ff_mode_fire']='अग्नि';
$ec_lang['lpn_ff_mode_design']='डिज़ाइन';
// Nothing went wrong. A word, not a blank: a blank in this column would read as "not tested".
$ec_lang['lpn_ff_mode_none']='कोई नहीं';
$ec_lang['lpn_ff_col_solves']='रन';
// Which criterion the junction broke while drawing the required flow. A junction that broke nothing
// shows a dash, never one of these words.
$ec_lang['lpn_ff_limit_both']='दाब और वेग';
$ec_lang['lpn_ff_atleast']='{flow} से अधिक';
$ec_lang['lpn_ff_more']='और {n} और प्रभावित';
// Split from `lpn_ff_more` 2026-09-02 (Task 573 Wave 0). One string counted affected assets in
// the Worst effect cell and undisplayed junctions under the table; a gendered language must
// agree with one noun and would have been wrong at the other call site.
$ec_lang['lpn_ff_rows_more']='नहीं दिखाए गए जंक्शन: {n}।';
$ec_lang['lpn_ff_rows_more_links']='नहीं दिखाए गए लिंक: {n}।';
$ec_lang['lpn_ff_design_none']='प्रत्येक परीक्षित जंक्शन का फायर फ्लो बारी-बारी से खींचे जाने पर, डिज़ाइन जाँच के दायरे में कुछ भी अपनी सीमा पर विफल नहीं हुआ।';
$ec_lang['lpn_ff_design_off_note']='इस रन में सिस्टम के बाकी हिस्से पर असर की जाँच नहीं की गई।';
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
$ec_lang['lpn_ff_iso']='इंश्योरेंस सर्विसेज़ ऑफिस (ISO) एक अकेले हाइड्रेंट को अधिकतम {flow} का श्रेय देता है। वह सीमा यहाँ लागू नहीं की गई है, क्योंकि एक जंक्शन एक से अधिक हाइड्रेंट का प्रतिनिधित्व कर सकता है।';
// Every way a junction can fail to produce a number is named. None of them is ever shown as a flow
// of zero: "there is no available fire flow" and "the available fire flow is zero" are different
// facts, and only the first one is ever true.
$ec_lang['lpn_ff_err_at_rest']='किसी भी फायर फ्लो के खींचे जाने से पहले ही अवशिष्ट से नीचे';
$ec_lang['lpn_ff_err_converge']='नेटवर्क अभिसरित नहीं हुआ।';
$ec_lang['lpn_ff_err_solve']='सॉल्वर ने एक त्रुटि रिपोर्ट की और कोई उत्तर नहीं दिया।';
$ec_lang['lpn_ff_err_not_junction']='जंक्शन नहीं';
$ec_lang['lpn_ff_err_unknown']='कोई परिणाम नहीं। त्रुटि कोड: {code}';

// ---- Water > Criticality analysis (Tom, 2026-09-30) -------------------------------------------
//
// Break each asset in turn, on a copy, and report what the system loses. "Criticality analysis" is
// the industry's term (WaterGEMS, InfoWater); EPANET has no such tool and no word for it. The run
// dialog, Run, Stop, the engine sentence and the cost line are fire flow's own keys.
//
// {n}, {done} and {total} are whole numbers; {pressure} is a pressure with its unit.
$ec_lang['lpn_crit_menu']='क्रांतिकता विश्लेषण…';
$ec_lang['lpn_crit_menu_tip']='हर पाइप, पंप और वाल्व को बारी-बारी से नेटवर्क से हटाएँ और प्रणाली पर पड़ने वाले प्रभाव की रिपोर्ट करें।';
$ec_lang['lpn_crit_title']='क्रांतिकता विश्लेषण';
$ec_lang['lpn_crit_intro']='हर तत्व को बारी-बारी से नेटवर्क से निकाला जाता है, और नेटवर्क को सक्रिय परिदृश्य में स्क्रीन पर दिख रहे समय चरण पर हल किया जाता है। प्रोजेक्ट में कुछ नहीं बदलता; पूरा रन प्रति पर किया जाता है।\n\nजब प्रोजेक्ट में विस्तारित अवधि सिमुलेशन हो, तब परखा गया रिपोर्टिंग चरण को पूरा रन पर सेट किया जा सकता है। तब हर अवरोध को पूरे रन पर सिमुलेट किया जाता है, और तालिका सबसे कम दाब और वह रिपोर्टिंग चरण जिस पर वह होता है, किसी जंक्शन के अनुमत न्यूनतम दाब से नीचे बिताए घंटे, वह रिपोर्टिंग चरण जिस पर कोई टैंक पहली बार खाली होता है, और रन के दौरान सबसे बड़ी अपूर्ण माँग बताती है। सबसे कम दाब केवल टैंक खाली होने से पहले पढ़े जाते हैं।';
$ec_lang['lpn_crit_scope']='तोड़ने के लिए लिंक';
$ec_lang['lpn_crit_scope_tip']='सभी पाइप, पंप और वाल्व, या केवल वे जो मानचित्र पर चयनित हैं। रन करने से पहले सेट चुनें।';
$ec_lang['lpn_crit_scope_all']='सभी लिंक';
$ec_lang['lpn_crit_scope_selected']='चयनित लिंक';
$ec_lang['lpn_crit_minpressure']='अनुमत न्यूनतम दाब';
$ec_lang['lpn_crit_minpressure_tip']='यह वही संख्या है जो फायर फ्लो विश्लेषण का अनुमत न्यूनतम प्रणाली दाब बॉक्स है। इसे यहाँ बदलने से वह वहाँ भी बदलती है।';
$ec_lang['lpn_crit_col_asset']='तत्व';
$ec_lang['lpn_crit_col_unserved']='अपूर्ण माँग';
$ec_lang['lpn_crit_col_cutoff']='कटे जंक्शन';
$ec_lang['lpn_crit_col_below']='न्यूनतम से नीचे जंक्शन';
$ec_lang['lpn_crit_summary']='वे तत्व जो माँग को अपूर्ण छोड़ते हैं, किसी जंक्शन को आपूर्ति के बिना छोड़ते हैं, या किसी जंक्शन को {pressure} से नीचे गिरा देते हैं ({total} में से {n})।';
$ec_lang['lpn_crit_baseline_below']='वे जंक्शन जो कुछ भी टूटे बिना पहले से इससे नीचे हैं: {n}। उन्हें गिना नहीं गया है।';
$ec_lang['lpn_crit_working']='काम जारी: {total} में से {done} तत्व।';
$ec_lang['lpn_crit_stopped']='{total} में से {done} तत्वों के बाद रोका गया। नीचे दिए परिणाम वे हैं जो पहले ही पूरे हो चुके थे।';
$ec_lang['lpn_crit_no_selection']='कोई लिंक चयनित नहीं है। लिंक चयनित करें या सभी लिंक चुनें।';
$ec_lang['lpn_crit_no_links']='इस प्रोजेक्ट में अभी तक कोई लिंक नहीं है, इसलिए तोड़ने के लिए कुछ नहीं है।';
$ec_lang['lpn_crit_busy']='एक और विश्लेषण चल रहा है। उसे रोकें, या उसके पूरा होने की प्रतीक्षा करें।';
$ec_lang['lpn_crit_skipped']='{n} चयनित तत्व लिंक नहीं हैं, इसलिए उन्हें तोड़ा नहीं गया।';
$ec_lang['lpn_crit_stale']='ड्राइंग बदल गई, इसलिए क्रांतिकता परिणाम मिटा दिए गए। इसे फिर से रन करें।';
$ec_lang['lpn_crit_skipdead']='डेड एंड छोड़ें';
$ec_lang['lpn_crit_skipdead_tip']='डेड-एंड लिंक वह है जिसके हटने से वे जंक्शन कट जाते हैं जो केवल उसी के माध्यम से पहुँचे जा सकते हैं, और आगे कोई जलाशय या टैंक नहीं है। इसकी हानि वह सब कुछ है जो उसके आगे है, इसलिए इसे हल नहीं किया जाता। सारांश बताता है कि कितने छोड़े गए।';
$ec_lang['lpn_crit_skipped_dead']='छोड़े गए डेड-एंड लिंक: {n}। हर एक अपने आगे की हर चीज़ को काट देता है।';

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
$ec_lang['lpn_ds_menu']='माँग स्केलिंग…';
$ec_lang['lpn_ds_menu_tip']='नेटवर्क की एक प्रति पर माँगों को गुणा करें और दाब व वेग देखें, या वह सबसे बड़ा माँग स्केल खोजें जिसे प्रणाली वहन कर सकती है।';
$ec_lang['lpn_ds_title']='स्केलिंग: माँग';
$ec_lang['lpn_ds_intro']='चुने गए जंक्शनों की माँगों को माँग पैमाने से गुणा करने और दाब तथा वेग देखने के लिए चलाएँ बटन पर क्लिक करें।\n\nसबसे बड़ा माँग पैमाना, निकटतम {step} तक, खोजने के लिए खोजें बटन पर क्लिक करें जिस पर ये सभी जंक्शन कम से कम अनुमत न्यूनतम दाब बनाए रखते हैं; यह 0 से {max} तक खोजता है।\n\nदोनों नेटवर्क की प्रति पर काम करते हैं, जो सक्रिय परिदृश्य में स्क्रीन पर दिख रहे समय चरण पर हल की जाती है, इसलिए आपके प्रोजेक्ट में कुछ नहीं बदलता। डिफ़ॉल्ट रूप से केवल स्क्रीन पर दिख रहे समय चरण को पैमाना दिया जाता है, और स्तर तथा स्थितियाँ उसी से ली जाती हैं। जब प्रोजेक्ट में विस्तारित अवधि सिमुलेशन हो, तो पूरे रन में माँगों को पैमाना देने के लिए परखा गया रिपोर्टिंग चरण को पूरा रन पर सेट करें: हर रिपोर्टिंग चरण आँका जाता है, खाली होने वाला टैंक उस पैमाने को विफल करता है, और उत्तर सीमित करने वाले रिपोर्टिंग चरण का नाम बताता है।';
$ec_lang['lpn_ds_scope']='स्केल किए जाने वाले जंक्शन';
$ec_lang['lpn_ds_head_scale']='माँगों को स्केल करें';
$ec_lang['lpn_ds_multiplier']='माँग स्केल';
$ec_lang['lpn_ds_multiplier_tip']='वह गुणक जिससे हर माँग को गुणा किया जाता है; 1.5 का अर्थ 50% की वृद्धि है। यह सक्रिय परिदृश्य के माँग गुणक के अतिरिक्त लागू होता है, जो माँगों में पहले से शामिल है, और इसे कभी प्रोजेक्ट में सहेजा नहीं जाता।';
$ec_lang['lpn_ds_head_search']='प्रणाली कितना माँग स्केल संभाल सकती है?';
$ec_lang['lpn_ds_head_search_selected']='ये जंक्शन कितना माँग स्केल संभाल सकते हैं?';
$ec_lang['lpn_ds_outside_below']='{m} के माँग स्केल पर, {pressure} से नीचे अचयनित जंक्शन: {n} ({ids})। वे इस उत्तर को सीमित नहीं करते।';
$ec_lang['lpn_ds_holds_max']='✓ हर जंक्शन {max} के माँग स्केल तक, जो खोज की ऊपरी सीमा है, {pressure} बनाए रखता है।';
$ec_lang['lpn_ds_below_zero']='⚠ स्केल की गई माँगें शून्य होने पर भी कम से कम एक जंक्शन {pressure} से नीचे है।';
$ec_lang['lpn_ds_found']='✓ जाँचा गया हर जंक्शन {m} के माँग स्केल तक कम से कम {pressure} बनाए रखता है।';
$ec_lang['lpn_ds_found_below']='⚠ दर्ज की हुई माँगें (माँग स्केल 1) कम से कम एक जंक्शन को {pressure} से नीचे छोड़ती हैं। वह सबसे बड़ा माँग स्केल जो हर जंक्शन को {pressure} या उससे ऊपर रखता है, {m} है।';
$ec_lang['lpn_ds_search_stopped']='उत्तर मिलने से पहले खोज रोक दी गई।';
$ec_lang['lpn_ds_lowest_at']='{m} के माँग स्केल पर, न्यूनतम दाब जंक्शन {id} पर {pressure} है।';
$ec_lang['lpn_ds_nosolve_at']='{m} के माँग स्केल पर, नेटवर्क कोई उत्तर नहीं दे सका। {reason}';
$ec_lang['lpn_ds_scale_ok']='✓ {m} के माँग स्केल पर, हर जंक्शन {pressure} बनाए रखता है।';
$ec_lang['lpn_ds_scale_below']='⚠ {m} के माँग स्केल पर, {pressure} से नीचे जंक्शन: {n}।';
$ec_lang['lpn_ds_scaled_selected']='स्केल और जाँचे गए जंक्शन: {n}।';
$ec_lang['lpn_ds_head_lowest']='न्यूनतम दाब';
$ec_lang['lpn_ds_head_velocity']='अधिकतम वेग';
$ec_lang['lpn_ds_col_link']='लिंक';
$ec_lang['lpn_ds_col_scaled']='स्केल किया';
$ec_lang['lpn_ds_col_scaled_tip']='माँगों को माँग स्केल से गुणा करने के बाद।';
$ec_lang['lpn_ds_col_unscaled']='बिना स्केल';
$ec_lang['lpn_ds_col_unscaled_tip']='माँगें जैसी इस समय-चरण पर सक्रिय परिदृश्य में हैं, वही मान जो मानचित्र दिखाता है।';
$ec_lang['lpn_ds_no_junctions']='इस प्रोजेक्ट में अभी कोई जंक्शन नहीं है, इसलिए स्केल करने के लिए कोई माँग नहीं है।';
$ec_lang['lpn_ds_skipped']='चयनित तत्व जो जंक्शन नहीं हैं, जैसे थे वैसे छोड़े गए: {n}।';
$ec_lang['lpn_ds_bad_multiplier']='शून्य या अधिक का माँग स्केल दर्ज करें, जैसे 1.5।';
$ec_lang['lpn_ds_stale']='ड्रॉइंग बदल गई, इसलिए माँग स्केलिंग के परिणाम साफ़ कर दिए गए। इसे फिर से रन करें।';
$ec_lang['lpn_analyze_at_time']='समय-चरण: {time}।';
$ec_lang['lpn_analyze_time_moved']='⚠ यह {time} पर गणना किया गया था, और घड़ी अब {now} पर है। स्क्रीन पर दिख रहे समय-चरण के लिए इसे फिर से रन करें।';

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
$ec_lang['lpn_file_import_survey']='सर्वेक्षण बिंदु…';
$ec_lang['lpn_file_import_survey_tip']='टेक्स्ट फ़ाइल से सर्वेक्षित बिंदुओं की सूची पढ़ें और हर बिंदु पर एक जंक्शन बनाएँ, फ़ाइल जो कुछ नहीं बताती उसके लिए नए-तत्व सेटिंग्स लेते हुए। जब तक आप विवरण को फ़ील्ड कोड के रूप में पढ़ें पर टिक न करें, कोई पाइप नहीं बनाया जाता, और छोड़ी गई हर पंक्ति की रिपोर्ट दी जाती है। निर्देशांक उसी निर्देशांक प्रणाली में पढ़े जाते हैं जिसका यह प्रोजेक्ट पहले से उपयोग करता है, चाहे वह भू-संदर्भित हो या न हो।';
// GeoJSON import of Shapes (Task 779). Only points, lines and polygons come in, as Shapes; the
// network is imported from an EPANET file. Every feature not imported is named in the report.
$ec_lang['lpn_file_import_shapes']='GeoJSON फ़ाइल…';
$ec_lang['lpn_file_import_shapes_tip']='GeoJSON फ़ाइल के बिंदु, रेखाएँ और बहुभुज इस प्रोजेक्ट में आकृतियों के रूप में पढ़ें। फ़ाइल के नेटवर्क तत्व आयात नहीं होते; नेटवर्क को फ़ाइल, आयात करें, नेटवर्क, EPANET फ़ाइल या फ़ाइल, आयात करें, नेटवर्क, GeoJSON फ़ाइल से आयात करें। प्रोजेक्ट भू-संदर्भित होना चाहिए या कोई निर्देशांक प्रणाली बताता हो।';
$ec_lang['lpn_file_import_gjnet']='GeoJSON फ़ाइल…';
$ec_lang['lpn_file_import_gjnet_tip']='GeoJSON फ़ाइल को नए प्रोजेक्ट के रूप में खोलें। बिंदु जंक्शन, जलाशय या टैंक के रूप में, और रेखाएँ पाइप के रूप में आयात होती हैं। इस पृष्ठ से निर्यात की गई फ़ाइल जैसी लिखी है वैसी पढ़ी जाती है; किसी अन्य फ़ाइल के लिए, एक चरण उसके फ़ील्ड को गुणों और इकाइयों से जोड़ता है।';
$ec_lang['lpn_gjnet_refuse_crs']='{file} निर्देशांक प्रणाली {crs} बताती है। GeoJSON स्थितियाँ WGS 84 अक्षांश और देशांतर हैं (RFC 7946), और यह पृष्ठ किसी दूसरी प्रणाली की GeoJSON फ़ाइल को परिवर्तित नहीं करता। GIS से परत को EPSG:4326 (WGS 84) में निर्यात करें, फिर उस फ़ाइल को आयात करें।';
$ec_lang['lpn_gjnet_refuse_empty']='{file} में कोई बिंदु या रेखा नहीं है।';
$ec_lang['lpn_gjnet_target_node_type']='नोड प्रकार';
$ec_lang['lpn_gjnet_target_custom']='कस्टम गुण';
$ec_lang['lpn_gjnet_target_skip']='आयात न करें';
$ec_lang['lpn_gjnet_points_heading']='बिंदु फ़ील्ड (जंक्शन, जलाशय और टैंक)';
$ec_lang['lpn_gjnet_lines_heading']='रेखा फ़ील्ड (पाइप)';
$ec_lang['lpn_gjnet_no_fields']='इन फ़ीचर में कोई विशेषता फ़ील्ड नहीं हैं।';
$ec_lang['lpn_gjnet_col_field']='फ़ील्ड';
$ec_lang['lpn_gjnet_col_example']='उदाहरण';
$ec_lang['lpn_gjnet_col_fills']='भरता है';
$ec_lang['lpn_gjnet_col_unit']='इकाई';
$ec_lang['lpn_gjnet_beta']='बीटा: प्रतिक्रिया अपेक्षित';
$ec_lang['lpn_gjnet_beta_tip']='इस आयात को GIS प्रोग्रामों की कुछ ही फ़ाइलों पर आज़माया गया है। कोई समस्या बताने या बदलाव सुझाने के लिए पृष्ठ पर {button} दबाएँ और फ़ाइल का वर्णन करें।';
$ec_lang['lpn_gjnet_intro']='{points} बिंदु और {lines} रेखाएँ मिलीं। बिंदु जंक्शन, जलाशय या टैंक के रूप में, और रेखाएँ पाइप के रूप में आयात होती हैं। हर फ़ील्ड जो गुण भरता है और हर संख्या की इकाई चुनें।';
$ec_lang['lpn_gjnet_other']='{n} फ़ीचर न बिंदु हैं न रेखाएँ और आयात नहीं होंगे; रिपोर्ट उन्हें सूचीबद्ध करती है।';
$ec_lang['lpn_gjnet_tolerance']='जोड़ सहनशीलता (m)';
$ec_lang['lpn_gjnet_tolerance_tip']='किसी बिंदु से, या दूसरी रेखा के सिरे से, इस दूरी के भीतर का रेखा सिरा उससे जोड़ दिया जाता है। जो रेखा सिरा हर बिंदु से इससे अधिक दूर है उसे नया जंक्शन मिलता है।';
$ec_lang['lpn_gjnet_working']='{file} आयात हो रही है…';
$ec_lang['lpn_gjnet_title']='GeoJSON नेटवर्क आयात करें: {file}';
$ec_lang['lpn_gjnet_report_lead']='आयात के दौरान किया गया हर परिवर्तन, और हर फ़ीचर जो आयात नहीं हुआ, कारण के साथ नीचे सूचीबद्ध है:';
$ec_lang['lpn_gjnet_and_more']='और {n} और';
$ec_lang['lpn_gjnet_note_crs']='फ़ाइल निर्देशांक प्रणाली {crs} बताती है, जो WGS 84 अक्षांश और देशांतर है, वह प्रणाली जिसकी RFC 7946 अपेक्षा करता है। स्थितियाँ जैसी बताई गईं वैसी पढ़ी गईं।';
$ec_lang['lpn_gjnet_note_crs_nad83']='फ़ाइल NAD83 (EPSG:4269) बताती है। उसकी स्थितियाँ WGS 84 के रूप में पढ़ी गईं, जो उन्हें NAD83 की स्थिति से लगभग 1 से 2 m के भीतर रखता है।';
$ec_lang['lpn_gjnet_note_skip_geometry']='आयात नहीं किया: फ़ीचर न बिंदु है न रेखा।';
$ec_lang['lpn_gjnet_note_skip_kind']='आयात नहीं किया: फ़ीचर कोई node_type या link_type नहीं बताता।';
$ec_lang['lpn_gjnet_note_skip_position']='आयात नहीं किया: कोई स्थिति मान्य अक्षांश और देशांतर नहीं है।';
$ec_lang['lpn_gjnet_note_skip_id']='आयात नहीं किया: नाम मान्य ID नहीं है, या उसी प्रकार के किसी दूसरे तत्व के पास वही है।';
$ec_lang['lpn_gjnet_note_skip_no_node']='आयात नहीं किया: बताया गया आरंभ या अंत नोड फ़ाइल में नहीं है।';
$ec_lang['lpn_gjnet_note_skip_loop']='आयात नहीं किया: रेखा के दोनों सिरे एक ही नोड से जुड़ते हैं।';
$ec_lang['lpn_gjnet_note_id_new']='इन फ़ीचर में कोई मान्य ID नहीं है और उन्हें कोष्ठक में दिखाई ID दी गई।';
$ec_lang['lpn_gjnet_note_id_dup']='ये ID एक ही प्रकार के एक से अधिक फ़ीचर में बताई गई हैं। हर बाद वाले फ़ीचर को कोष्ठक में दिखाई ID दी गई।';
$ec_lang['lpn_gjnet_note_unmapped_id_point']='बिंदु ID के लिए कोई फ़ील्ड नहीं चुना गया, इसलिए बिंदु से आयात हर नोड को एक ID दी गई।';
$ec_lang['lpn_gjnet_note_unmapped_id_line']='रेखा ID के लिए कोई फ़ील्ड नहीं चुना गया, इसलिए हर पाइप को एक ID दी गई।';
$ec_lang['lpn_gjnet_note_skip_short']='आयात नहीं किया: रेखा को कम से कम दो स्थितियाँ चाहिए।';
$ec_lang['lpn_gjnet_note_elev_taken']='इन नोड में कोई स्तर नहीं बताया गया। हर एक को कोष्ठक में दिखाए नोड का स्तर दिया गया: रेखा सिरे पर जोड़े गए जंक्शन के लिए, उसके पाइप के दूसरे सिरे का नोड, अन्यथा स्तर बताने वाला निकटतम नोड।';
$ec_lang['lpn_gjnet_note_default_elev_added']='ये जंक्शन रेखा सिरों पर जोड़े गए थे और इनका डिफ़ॉल्ट स्तर {value} है, क्योंकि फ़ाइल का कोई नोड स्तर नहीं बताता।';
$ec_lang['lpn_gjnet_note_demand_kept']='जलाशय या टैंक की कोई माँग नहीं होती, इसलिए इन नोड पर बताई गई माँग कस्टम गुण {key} के रूप में रखी गई।';
$ec_lang['lpn_gjnet_note_parts']='इन बहुखंड रेखाओं के ऐसे खंड हैं जो जुड़े नहीं हैं और हर खंड के लिए एक पाइप के रूप में आयात किए गए।';
$ec_lang['lpn_gjnet_note_parts_points']='इन बहुबिंदु फ़ीचर को हर बिंदु के लिए एक नोड के रूप में आयात किया गया।';
$ec_lang['lpn_gjnet_note_junction_added']='ये जंक्शन वहाँ जोड़े गए जहाँ रेखा सिरा किसी बिंदु के {tol} के भीतर नहीं है। हर एक की डिफ़ॉल्ट आधार माँग है।';
$ec_lang['lpn_gjnet_note_end_moved']='इन पाइपों का एक सिरा किसी बिंदु या दूसरे रेखा सिरे के {tol} के भीतर है, पर उस पर नहीं। सिरा उससे जोड़ दिया गया; सबसे बड़ी दूरी {dist} है।';
$ec_lang['lpn_gjnet_note_end_on_pipe']='ये रेखा सिरे कोष्ठक में दिखाए पाइप पर हैं, पर उसके सिरे पर नहीं, और उससे जुड़े नहीं हैं।';
$ec_lang['lpn_gjnet_note_z']='ये बिंदु तीसरा निर्देशांक बताते हैं, जो आयात नहीं किया गया।';
$ec_lang['lpn_gjnet_note_default_elev']='इन नोड में कोई स्तर नहीं बताया गया और इनका डिफ़ॉल्ट स्तर {value} है।';
$ec_lang['lpn_gjnet_note_unmapped_elev']='स्तर के लिए कोई फ़ील्ड नहीं चुना गया, इसलिए हर नोड का डिफ़ॉल्ट स्तर {value} है, और स्वचालित लंबाइयों में कोई स्तर अंतर शामिल नहीं है।';
$ec_lang['lpn_gjnet_note_default_demand']='इन जंक्शन में कोई आधार माँग नहीं बताई गई और इनकी डिफ़ॉल्ट आधार माँग {value} है।';
$ec_lang['lpn_gjnet_note_unmapped_demand']='आधार माँग के लिए कोई फ़ील्ड नहीं चुना गया, इसलिए हर जंक्शन की डिफ़ॉल्ट आधार माँग {value} है।';
$ec_lang['lpn_gjnet_note_default_diameter']='इन पाइपों में कोई व्यास नहीं बताया गया और इनका डिफ़ॉल्ट व्यास {value} है।';
$ec_lang['lpn_gjnet_note_unmapped_diameter']='व्यास के लिए कोई फ़ील्ड नहीं चुना गया, इसलिए हर पाइप का डिफ़ॉल्ट व्यास {value} है।';
$ec_lang['lpn_gjnet_note_default_roughness']='इन पाइपों में कोई खुरदरापन नहीं बताया गया और इनका डिफ़ॉल्ट खुरदरापन {value} है।';
$ec_lang['lpn_gjnet_note_unmapped_roughness']='खुरदरापन के लिए कोई फ़ील्ड नहीं चुना गया, इसलिए हर पाइप का डिफ़ॉल्ट खुरदरापन {value} है।';
$ec_lang['lpn_gjnet_note_default_k']='इन पाइपों में कोई स्थानीय (लघु) हानि गुणांक नहीं बताया गया, इसलिए हर एक का 0 है, जैसा किसी ऐसी EPANET फ़ाइल में होता जो कोई नहीं बताती।';
$ec_lang['lpn_gjnet_note_unmapped_k']='स्थानीय (लघु) हानि गुणांक के लिए कोई फ़ील्ड नहीं चुना गया, इसलिए हर पाइप का 0 है, जैसा किसी ऐसी EPANET फ़ाइल में होता जो कोई नहीं बताती।';
$ec_lang['lpn_gjnet_note_default_tank']='इन टैंकों में डिफ़ॉल्ट जल गहराइयाँ और टैंक व्यास हैं।';
$ec_lang['lpn_gjnet_note_length_auto']='इन पाइपों में कोई लंबाई नहीं बताई गई। हर लंबाई रेखा से परिकलित की जाती है (स्वतः)।';
$ec_lang['lpn_gjnet_note_unmapped_length']='लंबाई के लिए कोई फ़ील्ड नहीं चुना गया, इसलिए हर पाइप की लंबाई रेखा से परिकलित की जाती है (स्वतः)।';
$ec_lang['lpn_gjnet_note_value_unread']='ये मान संख्याएँ नहीं हैं या पहचाने नहीं गए, और उपयोग नहीं किए गए।';
$ec_lang['lpn_gjnet_note_field_skipped']='ये फ़ील्ड चुनाव के अनुसार आयात नहीं किए गए।';
$ec_lang['lpn_gjnet_note_field_custom']='ये फ़ील्ड कस्टम गुणों के रूप में आयात किए गए।';
$ec_lang['lpn_gjnet_note_results']='फ़ाइल के परिणाम आयात नहीं किए गए। गणना करें उन्हें फिर से परिकलित करता है।';
$ec_lang['lpn_gjnet_note_demand_rows']='इन जंक्शन में एक से अधिक माँग पंक्ति थी। GeoJSON फ़ाइल केवल पहली रखती है, जो आयात की गई।';
$ec_lang['lpn_gjnet_note_pipe_type']='ये पाइप कोष्ठक में दिखाया पाइप प्रकार बताते हैं, जिसकी परिभाषा GeoJSON फ़ाइल में नहीं होती। पाइप प्रकार आयात नहीं किया गया; फ़ाइल में बताए व्यास और खुरदरापन आयात किए गए।';
$ec_lang['lpn_gjnet_note_pattern_conflict']='ये पैटर्न अलग-अलग फ़ीचर पर अलग गुणकों के साथ बताए गए हैं। पहले वाले का उपयोग किया गया।';
$ec_lang['lpn_gjnet_note_end_off_node']='इन लिंकों में से हर एक की रेखा अपने नोड पर शुरू या समाप्त नहीं होती। नोड की स्थिति का उपयोग किया गया।';
$ec_lang['lpn_gjnet_note_not_held']='GeoJSON फ़ाइल में नियंत्रण, नियम, समय सेटिंग्स, टेक्स्ट आइटम, EPANET विकल्प, और पाइप प्रकार, फ़िटिंग तथा दक्षता कर्व लाइब्रेरी नहीं होतीं, इसलिए इनमें से कुछ भी आयात नहीं हुआ।';
$ec_lang['lpn_geojson_import_done']='{file} से {n} आकृतियाँ आयात की गईं।';
$ec_lang['lpn_geojson_import_done_one']='{file} से एक आकृति आयात की गई।';
$ec_lang['lpn_geojson_import_renamed']='{n} फ़ीचर नामों को आकृति ID के रूप में उपयोग नहीं किया जा सकता। प्रत्येक आकृति को दूसरी ID दी गई और वह अपना फ़ीचर नाम रखती है: {list}।';
$ec_lang['lpn_geojson_import_renamed_one']='एक फ़ीचर नाम को आकृति ID के रूप में उपयोग नहीं किया जा सकता। आकृति को दूसरी ID दी गई और वह अपना फ़ीचर नाम रखती है: {list}।';
$ec_lang['lpn_geojson_import_skipped']='{n} फ़ीचर आयात नहीं किए गए: {list}।';
$ec_lang['lpn_geojson_import_skipped_one']='एक फ़ीचर आयात नहीं किया गया: {list}।';
$ec_lang['lpn_geojson_import_why_network']='नेटवर्क तत्व';
$ec_lang['lpn_geojson_import_why_geometry']='बिंदु, रेखा या बहुभुज नहीं';
$ec_lang['lpn_geojson_import_why_position']='स्थिति मान्य अक्षांश और देशांतर नहीं है';
$ec_lang['lpn_geojson_import_holes']='{n} बहुभुज छिद्र आयात नहीं किए गए। एक आकृति की एक ही सीमा होती है।';
$ec_lang['lpn_geojson_import_holes_one']='एक बहुभुज छिद्र आयात नहीं किया गया। एक आकृति की एक ही सीमा होती है।';
$ec_lang['lpn_geojson_import_parts']='{n} बहु-भाग फ़ीचर प्रत्येक भाग के लिए एक आकृति के रूप में आयात किए गए।';
$ec_lang['lpn_geojson_import_parts_one']='एक बहु-भाग फ़ीचर प्रत्येक भाग के लिए एक आकृति के रूप में आयात किया गया।';
$ec_lang['lpn_geojson_import_local']='GeoJSON की स्थितियाँ अक्षांश और देशांतर में हैं, और इस प्रोजेक्ट की पृथ्वी पर कोई जगह नहीं है जिसमें उन्हें बदला जा सके। पहले इसे मानचित्र, विश्व मानचित्र, जोड़ें से भू-संदर्भित करें, फिर दोबारा आयात करें।';
$ec_lang['lpn_geojson_import_unreadable']='{file} GeoJSON फ़ाइल नहीं है: {detail}';
$ec_lang['lpn_file_import_dxf']='DXF फ़ाइल…';
$ec_lang['lpn_file_import_dxf_tip']='ASCII DXF फ़ाइल के बिंदु, रेखाएँ और पॉलीलाइन इस प्रोजेक्ट में आकृतियों के रूप में पढ़ें, हर परत का नाम एक गुण के रूप में रखते हुए। अन्य इकाइयाँ गिनी और सूचीबद्ध की जाती हैं, आयात नहीं की जातीं। निर्देशांक इस प्रोजेक्ट के X और Y के रूप में पढ़े जाते हैं, बिना किसी रूपांतरण के।';
$ec_lang['lpn_file_import_shp']='शेपफ़ाइल…';
$ec_lang['lpn_file_import_shp_tip']='ESRI shapefile के बिंदु, रेखाएँ और बहुभुज इस प्रोजेक्ट में आकृतियों के रूप में पढ़ें, एट्रिब्यूट स्तंभों को गुणों के रूप में रखते हुए। या तो .zip चुनें, या .shp को उसकी .shx, .dbf और .prj के साथ चुनें (कई चुनने के लिए Ctrl या Shift दबाए रखें)। प्रोजेक्ट से भिन्न निर्देशांक प्रणाली वाले निर्देशांक बदले जाते हैं, और सूचना यह बताती है।';
$ec_lang['lpn_dxf_import_skipped']='{n} इकाइयाँ आयात नहीं की गईं: {list}।';
$ec_lang['lpn_dxf_import_skipped_one']='एक इकाई आयात नहीं की गई: {list}।';
$ec_lang['lpn_dxf_import_inblocks']='ब्लॉक परिभाषाओं में';
$ec_lang['lpn_dxf_import_bulge']='{n} पॉलीलाइनों में चाप खंड हैं, जिन्हें उनके शीर्षों के बीच सीधे खंडों के रूप में आयात किया गया।';
$ec_lang['lpn_dxf_import_bulge_one']='एक पॉलीलाइन में चाप खंड हैं, जिन्हें उसके शीर्षों के बीच सीधे खंडों के रूप में आयात किया गया।';
$ec_lang['lpn_dxf_import_units']='ड्रॉइंग अपनी इकाइयाँ {theirs} बताती है और यह प्रोजेक्ट {ours} उपयोग करता है। संख्याएँ बदली नहीं गईं।';
$ec_lang['lpn_dxf_import_refuse_geo']='DXF ड्रॉइंग समतलीय है, और यह प्रोजेक्ट अक्षांश और देशांतर में है, इसलिए {file} के निर्देशांकों की इसमें कोई जगह नहीं है। प्रोजेक्ट को किसी निर्देशांक प्रणाली में कॉपी करने के लिए इस रूप में बदलें… का उपयोग करें, फिर दोबारा आयात करें।';
$ec_lang['lpn_dxf_import_unreadable']='{file} ASCII DXF फ़ाइल नहीं है।';
$ec_lang['lpn_dxf_import_binary']='{file} एक बाइनरी DXF है। इसे अपने CAD प्रोग्राम से ASCII DXF के रूप में सहेजें, फिर दोबारा आयात करें।';
$ec_lang['lpn_shapes_import_frame']='निर्देशांक {frame} के रूप में पढ़े गए, बिना किसी रूपांतरण के।';
$ec_lang['lpn_shapes_frame_xy']='इस प्रोजेक्ट के X और Y';
$ec_lang['lpn_shapes_frame_latlon']='अक्षांश और देशांतर';
$ec_lang['lpn_shp_import_skipped']='{n} रिकॉर्ड आयात नहीं किए गए, क्योंकि उनका आकृति प्रकार पढ़ा नहीं जाता: {list}।';
$ec_lang['lpn_shp_import_skipped_one']='एक रिकॉर्ड आयात नहीं किया गया, क्योंकि उसका आकृति प्रकार पढ़ा नहीं जाता: {list}।';
$ec_lang['lpn_shp_import_attrs']='एट्रिब्यूट स्तंभ प्रत्येक आकृति के गुणों के रूप में रखे गए: {list}।';
$ec_lang['lpn_shp_import_noprj']='कोई .prj फ़ाइल नहीं है, इसलिए निर्देशांक {frame} के रूप में पढ़े गए, बिना किसी रूपांतरण के।';
$ec_lang['lpn_shp_import_prj_same']='.prj में {crs} बताया गया है, जो इस प्रोजेक्ट की निर्देशांक प्रणाली है, इसलिए निर्देशांक नहीं बदले गए।';
$ec_lang['lpn_shp_import_converted']='निर्देशांक अक्षांश और देशांतर हैं। उन्हें मानचित्र द्वारा उपयोग किए जाने वाले रूपांतरण से {crs} में बदला गया।';
$ec_lang['lpn_shp_import_prj_other']='.prj में {theirs} बताया गया है। इस प्रोजेक्ट में कोई निर्देशांक प्रणाली नहीं बताई गई है, इसलिए निर्देशांक {frame} के रूप में पढ़े गए, बिना किसी रूपांतरण के।';
$ec_lang['lpn_shp_import_refuse_local']='{file} अक्षांश और देशांतर में है, और इस प्रोजेक्ट की पृथ्वी पर कोई जगह नहीं है जिसमें उन्हें बदला जा सके। पहले इसे मानचित्र, विश्व मानचित्र, जोड़ें से भू-संदर्भित करें, फिर दोबारा आयात करें।';
$ec_lang['lpn_shp_import_refuse_crs']='{file} में {theirs} बताया गया है, और यह प्रोजेक्ट {ours} में है। कुछ भी आयात नहीं किया गया और कुछ भी बदला नहीं गया।';
$ec_lang['lpn_shp_import_refuse_range']='{file} में कोई .prj फ़ाइल नहीं है, और उसके निर्देशांक अक्षांश और देशांतर नहीं हैं, इसलिए उन्हें इस प्रोजेक्ट में रखा नहीं जा सकता।';
$ec_lang['lpn_shp_import_noshp']='{file} में कोई .shp फ़ाइल नहीं है। या तो shapefile की .zip चुनें, या .shp को उसकी .shx, .dbf और .prj के साथ चुनें (कई चुनने के लिए Ctrl या Shift दबाए रखें)।';
$ec_lang['lpn_shp_import_manyshp']='{file} में एक से अधिक shapefile हैं। एक बार में एक आयात करें।';
$ec_lang['lpn_shp_import_unreadable']='{file} ऐसी shapefile नहीं है जिसे यह पृष्ठ पढ़ सके: {detail}';
$ec_lang['lpn_shp_import_pick_hint']='एक shapefile कई फ़ाइलों से बनी होती है। .shp को उसकी .shx, .dbf और .prj के साथ चुनें (कई चुनने के लिए Ctrl या Shift दबाए रखें), या .zip चुनें।';
$ec_lang['lpn_shp_import_webmerc_ask']='{file} में कोई .prj फ़ाइल नहीं है, और उसकी संख्याएँ अक्षांश और देशांतर नहीं हैं, लेकिन वे वेब मर्केटर मीटर (EPSG:3857) में फिट बैठती हैं, जो QGIS और वेब मानचित्रों द्वारा उपयोग की जाने वाली प्रणाली है। क्या उन्हें EPSG:3857 के रूप में आयात करके इस प्रोजेक्ट में बदलें?';
$ec_lang['lpn_shp_import_webmerc_ok']='EPSG:3857 के रूप में आयात करें';
$ec_lang['lpn_shp_import_webmerc_far_ask']='{file} में {theirs} बताया गया है, और उस प्रणाली में पढ़ने पर उसके निर्देशांक इस प्रोजेक्ट से {km} किमी दूर पड़ते हैं। वेब मर्केटर मीटर (EPSG:3857) के रूप में पढ़ने पर, जो QGIS और वेब मानचित्रों द्वारा उपयोग की जाने वाली प्रणाली है, वे वहाँ पड़ते हैं जहाँ यह प्रोजेक्ट है। क्या उन्हें EPSG:3857 के रूप में आयात करके इस प्रोजेक्ट में बदलें?';
$ec_lang['lpn_shp_import_reprojected']='निर्देशांक {theirs} से {ours} में बदले गए।';
$ec_lang['lpn_shp_import_unplaced']='{n} रिकॉर्ड के निर्देशांक ऐसे हैं जिन्हें यह प्रोजेक्ट रख नहीं सकता, जैसे मानचित्र की सीमा से परे का अक्षांश। रिकॉर्ड संख्याएँ: {list}।';
$ec_lang['lpn_shp_import_unplaced_one']='एक रिकॉर्ड के निर्देशांक ऐसे हैं जिन्हें यह प्रोजेक्ट रख नहीं सकता, जैसे मानचित्र की सीमा से परे का अक्षांश। रिकॉर्ड संख्या: {list}।';
$ec_lang['lpn_shapes_import_none']='{file} से कुछ भी आयात नहीं किया गया।';
$ec_lang['lpn_shp_import_convert_hint']='प्रोजेक्ट को {theirs} में कॉपी करने के लिए इस रूप में बदलें… का उपयोग करें, फिर दोबारा आयात करें।';
$ec_lang['lpn_shp_import_damaged']='{file} क्षतिग्रस्त है या अधूरी कट गई है, इसलिए कुछ भी आयात नहीं किया गया।';
$ec_lang['lpn_shp_import_deleted']='.dbf में हटाए गए के रूप में चिह्नित {n} रिकॉर्ड आयात नहीं किए गए।';
$ec_lang['lpn_shp_import_deleted_one']='.dbf में हटाए गए के रूप में चिह्नित एक रिकॉर्ड आयात नहीं किया गया।';
$ec_lang['lpn_dxf_import_paperspace']='पेपर स्पेस में';
$ec_lang['lpn_shapes_import_more']='और {n} अन्य';
$ec_lang['lpn_survey_read_error']='वह फ़ाइल आपकी डिस्क से नहीं पढ़ी जा सकी।';
$ec_lang['lpn_survey_cancelled']='कुछ भी नहीं बनाया गया और कुछ भी नहीं बदला गया।';
// What the project calls its two axes, for a sentence js/lpn-survey.js writes about a column. The
// page's own axisNames() answers this for a project that is open; these two are the fallback for a
// reading done before there is one, and they are the surveyor's own words rather than the map's.
// A column in a file that states no names of its own. Counted from 1, the way a spreadsheet does.
$ec_lang['lpn_survey_err_empty']='उस फ़ाइल में कुछ भी नहीं है।';
$ec_lang['lpn_survey_err_unreadable']='वह फ़ाइल सर्वेक्षित बिंदु सूची के रूप में नहीं पढ़ी जा सकी।';
$ec_lang['lpn_survey_err_ambiguous_coord']='उस फ़ाइल में एक से अधिक स्तंभ {axis} ({detail}) हो सकते हैं, और यह पृष्ठ उनमें से चुनाव नहीं करता। उनमें से केवल एक को {axis} नाम से रहने दें और फिर कोशिश करें।';
$ec_lang['lpn_survey_err_no_points']='उस फ़ाइल की एक भी पंक्ति सर्वेक्षित बिंदु के रूप में नहीं पढ़ी जा सकी। पढ़ी गई पंक्तियाँ: {detail}';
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
$ec_lang['lpn_survey_format_label']='फ़ाइल प्रारूप:';
$ec_lang['lpn_survey_format_internal']='आंतरिक रूप से निर्दिष्ट';
$ec_lang['lpn_survey_create']='नोड बनाएँ';
// Which of the two answered for THIS file, said out loud, so the reader can see that a header beat
// the chooser rather than taking it on trust.
$ec_lang['lpn_survey_note_header_unread']='पहली पंक्ति छोड़ दी गई: यह किसी ऐसे कॉलम का नाम नहीं बताती जिसे यह पृष्ठ जानता है।';
$ec_lang['lpn_survey_type_label']='नोड प्रकार:';
$ec_lang['lpn_survey_confirm_junction']='{n} जंक्शन मिले। आगे बढ़ें?';
$ec_lang['lpn_survey_confirm_reservoir']='{n} जलाशय मिले। आगे बढ़ें?';
$ec_lang['lpn_survey_confirm_tank']='{n} टैंक मिले। आगे बढ़ें?';
$ec_lang['lpn_survey_report_junction']='{n} जंक्शन आयातित, {m} स्तर सहित।';
$ec_lang['lpn_survey_report_reservoir']='{n} जलाशय आयातित, {m} स्तर सहित।';
$ec_lang['lpn_survey_report_tank']='{n} टैंक आयातित, {m} स्तर सहित।';
$ec_lang['lpn_survey_report_clean']='फ़ाइल का हर बिंदु बिना किसी परिवर्तन के आयात किया गया।';
$ec_lang['lpn_survey_report_notes']='आयात त्रुटियाँ और टिप्पणियाँ:';
$ec_lang['lpn_survey_sev_error']='त्रुटि';
$ec_lang['lpn_survey_sev_warning']='चेतावनी';
$ec_lang['lpn_survey_note_line']='पंक्ति {line}: {sev}: {code}: {text}';
$ec_lang['lpn_survey_note_row_short']='ऊपर बताए गए फ़ाइल प्रारूप के लिए बहुत कम कॉलम हैं।';
$ec_lang['lpn_survey_note_coord_missing']='{axis} सेल खाली है।';
$ec_lang['lpn_survey_note_bad_coord']='{axis} एक संख्या के रूप में नहीं पढ़ा जाता।';
$ec_lang['lpn_survey_note_coord_range']='{axis} इस प्रोजेक्ट द्वारा अनुमत सीमा से बाहर है।';
$ec_lang['lpn_survey_note_bad_elev']='गैर-संख्यात्मक स्तर। बिना स्तर के आयातित।';
$ec_lang['lpn_survey_note_ambiguous_elev']='एक से अधिक कॉलम स्तर हो सकते थे, इसलिए उनमें से कोई भी नहीं पढ़ा गया।';
$ec_lang['lpn_survey_note_blank_rows']='खाली पंक्तियाँ छोड़ी गईं: {detail}।';
$ec_lang['lpn_survey_note_id_duplicate']='इस फ़ाइल में पहले ही यह नाम उपयोग हो चुका है, नया नाम दिया गया।';
$ec_lang['lpn_survey_note_id_taken']='यह नाम प्रोजेक्ट में पहले से मौजूद है, नया नाम दिया गया।';
$ec_lang['lpn_survey_note_id_invalid']='यह नाम यहाँ उपयोग नहीं किया जा सकता, नया नाम दिया गया।';
// Field codes (Task 771): the Description read as Carlson-style codes. See dev/survey-codes.md.
$ec_lang['lpn_survey_codes_toggle']='विवरण को फ़ील्ड कोड के रूप में पढ़ें';
$ec_lang['lpn_survey_codes_tip']='हर विवरण का पहला शब्द तालिका के कोड के रूप में पढ़ें। समान लाइन कोड वाले बिंदु फ़ाइल क्रम में एक पाइप में जुड़ते हैं, और WL1 व WL2 अलग लाइनें हैं। +0 लाइन शुरू करता है, -0 उसे समाप्त करता है, और CLO उसे बंद करता है। JPN के बाद बिंदु का नाम उस बिंदु से जोड़ता है (Carlson), और Civil 3D इसे CPN लिखता है।';
$ec_lang['lpn_survey_codes_col_code']='कोड';
$ec_lang['lpn_survey_codes_col_type']='तत्व प्रकार';
$ec_lang['lpn_survey_codes_add']='कोड जोड़ें';
$ec_lang['lpn_survey_codes_remove']='कोड हटाएँ';
$ec_lang['lpn_survey_confirm_coded']='{j} जंक्शन, {r} जलाशय, {t} टैंक और {p} पाइप मिले। आगे बढ़ें?';
$ec_lang['lpn_survey_report_coded']='{j} जंक्शन, {r} जलाशय, {t} टैंक और {p} पाइप आयात किए गए, {m} नोड स्तर सहित।';
$ec_lang['lpn_survey_note_code_unknown']='कोड, कोड तालिका में नहीं है; ऊपर चुने गए नोड प्रकार के रूप में आयात किया गया।';
$ec_lang['lpn_survey_note_code_two_nodes']='एक से अधिक नोड कोड हैं, पहले का उपयोग किया गया।';
$ec_lang['lpn_survey_note_code_unread']='हर शब्द ऐसा कोड नहीं है जिसे यह पेज पढ़ता है; विवरण में रखा गया।';
$ec_lang['lpn_survey_note_vertex_text']='हर शब्द ऐसा कोड नहीं है जिसे यह पेज पढ़ता है, और वर्टेक्स कोई विवरण नहीं रखता।';
$ec_lang['lpn_survey_note_join_missing']='JPN या CPN ऐसे बिंदु का नाम देता है जो इस फ़ाइल या प्रोजेक्ट में नहीं है; उसके लिए कोई पाइप नहीं बनाया गया।';
$ec_lang['lpn_survey_note_join_no_line']='JPN या CPN ऐसे बिंदु पर है जिसका कोई लाइन कोड नहीं है; उसके लिए कोई पाइप नहीं बनाया गया।';
$ec_lang['lpn_survey_note_pipe_one_node']='यह लाइन बीच में किसी अन्य नोड के बिना उसी नोड पर लौटती है; उसके लिए कोई पाइप नहीं बनाया गया।';
$ec_lang['lpn_survey_note_line_one_point']='अपनी लाइन का एकमात्र बिंदु; उससे कोई पाइप नहीं बनाया गया।';
$ec_lang['lpn_survey_note_vertices']='जो बिंदु पाइप वर्टेक्स बन गए: {detail}। वर्टेक्स कोई नाम, स्तर या विवरण नहीं रखता।';
$ec_lang['lpn_survey_note_no_desc']='फ़ील्ड कोड चालू हैं, लेकिन इस फ़ाइल में विवरण स्तंभ नहीं है, इसलिए कोई कोड नहीं पढ़ा गया।';
$ec_lang['lpn_survey_note_ring_junction']='यह बिंदु जंक्शन बन गया ताकि रिंग बंद हो सके।';
$ec_lang['lpn_survey_note_pipe_zero_length']='यह बिंदु अपने से पहले वाले नोड के ठीक उसी स्थान पर है, इसलिए उनके बीच के पाइप की कोई लंबाई नहीं है।';
$ec_lang['lpn_survey_note_node_on_pipe']='यह बिंदु ठीक किसी ऐसे पाइप पर है जिससे वह जुड़ा नहीं है। यदि वे जुड़े हैं, तो यह बताने के लिए JPN जोड़ें।';
$ec_lang['lpn_settings_demand_model']='माँग मॉडल';
$ec_lang['lpn_settings_demand_model_tip']='चुनें कि जंक्शनों को प्रवाह कैसे मिलता है। माँग-आधारित (DDA) दाब चाहे जो हो, हर माँग पूरी देता है। दाब-आधारित (PDA) जहाँ दाब आवश्यक दाब से कम हो वहाँ माँग से कम देता है, और इसकी गणना केवल EPANET सॉल्वर करता है।';
$ec_lang['lpn_settings_demand_model_dda']='माँग-आधारित';
$ec_lang['lpn_settings_demand_model_pda']='दाब-आधारित';
$ec_lang['lpn_settings_min_pressure']='न्यूनतम दाब';
$ec_lang['lpn_settings_min_pressure_tip']='वह दाब दर्ज करें जिस पर या जिससे नीचे जंक्शन को कोई प्रवाह नहीं मिलता। इस प्रोजेक्ट की दाब इकाई का उपयोग करें।';
$ec_lang['lpn_settings_req_pressure']='आवश्यक दाब';
$ec_lang['lpn_settings_req_pressure_tip']='वह दाब दर्ज करें जिस पर या जिससे ऊपर जंक्शन को उसकी पूरी माँग मिलती है। यह न्यूनतम दाब से अधिक होना चाहिए। इस प्रोजेक्ट की दाब इकाई का उपयोग करें। EPANET का डिफ़ॉल्ट उपयोग करने के लिए इसे खाली छोड़ें, जो US प्रवाह इकाइयों के लिए psi में है और अन्यथा मीटर में।';
$ec_lang['lpn_settings_pressure_exponent']='दाब घातांक';
$ec_lang['lpn_settings_pressure_exponent_tip']='उस कर्व का घातांक दर्ज करें जो न्यूनतम दाब पर शून्य प्रवाह से आवश्यक दाब पर पूरी माँग तक बढ़ता है।';
$ec_lang['lpn_result_delivered_demand']='आपूर्ति की गई माँग';
$ec_lang['lpn_result_delivered_demand_tip']='दाब-आधारित माँग मॉडल में इस जंक्शन को वास्तव में मिलने वाला प्रवाह। दाब आवश्यक दाब से कम होने पर यह माँग से कम होता है।';
$ec_lang['lpn_result_demand_deficit']='माँग की कमी';
$ec_lang['lpn_result_demand_deficit_tip']='इस जंक्शन की वह माँग जो आपूर्ति नहीं की गई, क्योंकि दाब आवश्यक दाब से कम है।';
$ec_lang['lpn_pda_deficit_note']='अपनी माँग से कम प्राप्त करने वाले जंक्शन: {n}।';
$ec_lang['lpn_diag_pda_pressures']='आवश्यक दाब न्यूनतम दाब से अधिक होना चाहिए। सेटिंग्स में इनमें से किसी एक को बदलें।';
$ec_lang['lpn_inp_drop_pressure_unit']='यह फ़ाइल ऐसी दाब इकाई बताती है जो इस पेज द्वारा उसकी प्रवाह इकाई के लिए पढ़ी जाने वाली इकाई से भिन्न है, जो US इकाइयों के लिए psi है और अन्यथा मीटर। फ़ाइल का हर दाब उसी तरह पढ़ा जाता है, इसलिए उसमें मौजूद वाल्व सेटिंग, एमिटर और दाब-आधारित सीमाएँ जाँचें। पंक्ति रखी जाती है और वापस लिखी जाती है।';

// Map > Screenshot (Tom, 2026-10-05): a snipping tool that re-draws the dragged map area larger than its screen size (3x unless the Screenshot box says otherwise).
$ec_lang['lpn_screenshot_menu']='स्क्रीनशॉट';
$ec_lang['lpn_screenshot_tip']='आपके द्वारा खींचे गए मानचित्र क्षेत्र का चित्र लें, जो स्क्रीन से अधिक रेज़ोल्यूशन पर हो। उस पर निशान लगाएँ, फिर कॉपी बटन से उसे रिपोर्ट में कॉपी करें। पूरा मानचित्र लेने के लिए बिना खींचे क्लिक करें।';
$ec_lang['lpn_screenshot_hint']='मानचित्र पर आयत खींचें, या पूरे मानचित्र के लिए क्लिक करें। Esc रद्द करता है।';
$ec_lang['lpn_screenshot_copied']='स्क्रीनशॉट कॉपी किया गया।';
$ec_lang['lpn_screenshot_saved']='क्लिपबोर्ड यहाँ उपलब्ध नहीं है, इसलिए स्क्रीनशॉट PNG फ़ाइल के रूप में डाउनलोड किया गया।';
$ec_lang['lpn_screenshot_no_basemap']='सड़क मानचित्र या सैटेलाइट छवि शामिल नहीं की जा सकी।';
$ec_lang['lpn_screenshot_failed']='स्क्रीनशॉट नहीं बनाया जा सका।';
$ec_lang['lpn_snip_hint_free']='स्निप करने के लिए क्षेत्र के चारों ओर खींचें, या पूरे मानचित्र के लिए क्लिक करें। Esc रद्द करता है।';
$ec_lang['lpn_snip_tip_rect']='आयत स्निप करें (S)';
$ec_lang['lpn_snip_tip_free']='फ़्रीहैंड आकृति स्निप करें (S)';
$ec_lang['lpn_snip_tip_mode']='स्क्रीनशॉट के लिए निर्दिष्ट करने का आकार';
$ec_lang['lpn_snip_tip_map']='पूरे मानचित्र का स्क्रीनशॉट';
$ec_lang['lpn_snip_tip_pen']='पेन';
$ec_lang['lpn_snip_tip_eraser']='इरेज़र: किसी स्ट्रोक को हटाने के लिए उस पर क्लिक करें (E)';
$ec_lang['lpn_snip_tip_undo']='पूर्ववत करें (Ctrl+Z)';
$ec_lang['lpn_snip_tip_redo']='फिर से करें (Ctrl+Y)';
$ec_lang['lpn_snip_tip_copy']='कॉपी करें (Ctrl+C)';
$ec_lang['lpn_screenshot_scale_tip']='चित्र का आकार, स्क्रीन पर दिख रहे क्षेत्र के गुणज के रूप में। बड़ा गुणज अधिक स्पष्ट होता है और फ़ाइल बड़ी बनाता है।';
$ec_lang['lpn_prop_label_unit']='{label} ({unit})';
$ec_lang['lpn_prop_label_symbol_unit']='{label}, {symbol} ({unit})';
$ec_lang['lpn_prop_label_symbol']='{label}, {symbol}';
$ec_lang['lpn_guide_page_open']='एप्लिकेशन खोलें';
$ec_lang['lpn_guide_page_desc']='{name} उपयोगकर्ता मैनुअल: हर अध्याय के लिए एक पृष्ठ, मानचित्र और गुण से लेकर परिदृश्यों, फायर फ्लो विश्लेषण और क्रांतिकता विश्लेषण तक।';
$ec_lang['lpn_guide_page_what']='{name} जल वितरण नेटवर्क के मॉडल बनाने के लिए एक निःशुल्क वेब एप्लिकेशन है, जो EPANET का विस्तार है।';
$ec_lang['lpn_guide_page_missing']='ऐसा कोई अध्याय नहीं है। अध्यायों की सूची नीचे दी गई है।';
$ec_lang['lpn_guide_text_demands_box']='चुने गए जंक्शन की माँग श्रेणियों को सूचीबद्ध करता है, हर श्रेणी के लिए एक पंक्ति, जिसमें हर श्रेणी की आधार माँग और माँग पैटर्न होता है। प्लस बटन एक श्रेणी जोड़ता है। एक से अधिक श्रेणी होने पर, गुण में आधार माँग उनका कुल योग होती है और केवल पढ़ने योग्य होती है। जंक्शन पर समूहित ग्राहक अपनी माँग के साथ सूचीबद्ध होते हैं। किसी परिदृश्य में, संपादन एक अपना मान होता है और आधार नहीं बदलता।';
$ec_lang['lpn_guide_scn_move_term']='परिदृश्यों के बीच तत्व ले जाना या मिलाना';
$ec_lang['lpn_guide_scn_move_def']='<p>तत्वों को एक परिदृश्य से दूसरे में ले जाने या मिलाने के लिए, उनकी तालिका खोलें, राइट-क्लिक संदर्भ मेनू से <strong>परिदृश्य दिखाएँ</strong> चुनें, फिर हर परिदृश्य में उनका <strong>सक्रिय है</strong> टॉगल और <strong>अपना मान हटाएँ</strong> अपनी इच्छा के अनुसार सेट करें।</p>';
$ec_lang['lpn_guide_cmp_byasset_def']='<p>तालिका के नीचे, <strong>तत्व के अनुसार परिणाम</strong> <strong>तत्व प्रकार</strong> में चुने गए प्रकार के हर तत्व के लिए एक पंक्ति सूचीबद्ध करता है, हर परिदृश्य में हर टिक किए गए परिणाम के लिए एक स्तंभ के साथ, उदाहरण के लिए आधार, Max day और Peak hour में हर जंक्शन का दाब। कुल चलने के समय वाला परिदृश्य स्क्रीन पर दिख रहे समय चरण पर पढ़ा जाता है, या उसके अंतिम समय चरण पर यदि उसका रन पहले समाप्त हो जाए, और हर शीर्षक पढ़ा गया समय दिखाता है। जो परिदृश्य हल नहीं किया जा सकता उसके स्तंभ खाली रहते हैं और एक टिप्पणी बताती है कि क्यों, और जो परिदृश्य अभिसरित नहीं हुआ उसके शीर्षकों में (अभिसरित नहीं हुआ) चिह्नित होता है। कॉपी करें तालिका को टैब से अलग किए पाठ के रूप में क्लिपबोर्ड पर रखता है, जो स्प्रेडशीट में पेस्ट करने के लिए तैयार है। <strong>CSV डाउनलोड करें</strong> वही तालिका फ़ाइल के रूप में सहेजता है। दोनों के शीर्षकों में इकाइयाँ होती हैं और संख्याएँ पूरी होती हैं, बॉक्स में दिखाए गए पूर्णांकन के बिना। प्रवाह का चिह्न केवल वह दिशा दिखाता है जो सॉल्वर ने पाइप के लिए मानी थी; सॉल्वर के बाहर यह केवल इस तालिका में यह दिखाने के काम आता है कि परिदृश्यों के बीच प्रवाह की दिशा बदली या नहीं।</p>';
$ec_lang['lpn_guide_ff_dur_def']='<p>जब प्रोजेक्ट में विस्तारित अवधि सिमुलेशन हो, तब <strong>परखा गया रिपोर्टिंग चरण</strong> के अंतर्गत <strong>एक निश्चित अवधि की आग</strong> चुनें। तब <strong>आवश्यक फायर फ्लो</strong> मानचित्र पर चुने गए एक जंक्शन पर लगाया जाता है, <strong>आग शुरू होने का समय</strong> में बताए समय से शुरू होकर और <strong>आग की अवधि</strong> तक चलते हुए, दोनों पैटर्न समय चरण के पूर्ण गुणज। पूरा सिमुलेशन नेटवर्क की एक प्रति पर चलाया जाता है और आग के बिना उसी सिमुलेशन से तुलना की जाती है। सारांश बताता है कि क्या जंक्शन आग के दौरान <strong>बनाए रखने के लिए अवशिष्ट दाब</strong> बनाए रखता है, कहीं भी सबसे कम दाब, क्या कोई टैंक खाली होता है, और क्या आग के बाद प्रणाली पुनः सामान्य होती है। एक तालिका हर टैंक का सबसे कम स्तर देती है, और दूसरी हर रिपोर्टिंग चरण पर आग वाले जंक्शन का दाब देती है।</p>';
$ec_lang['lpn_ex_valves_title']='वाल्व प्रकार, gpm (US)';
$ec_lang['lpn_ex_valves_desc']='एक पहाड़ी की चोटी का जलाशय PBV के माध्यम से एक हब को पानी देता है, जिससे PRV, PSV, FCV, TCV और GPV की शाखाएँ निकलती हैं, हर एक हल किए गए नेटवर्क में नियमन करता है। गैलन प्रति मिनट, फ़ुट और इंच के साथ।';
$ec_lang['lpn_ex_extension_si_title']='जॉनसन सिटी विस्तार, L/s (SI)';
$ec_lang['lpn_ex_extension_si_desc']='परीक्षण कैलिब्रेशन परिदृश्यों के साथ एक मुख्य लाइन विस्तार मॉडल। मौजूदा प्रणाली को जॉनसन सिटी, टेक्सास में हाइड्रेंट प्रवाह परीक्षण पर आधारित एक जलाशय और एक पंप के रूप में मॉडल किया गया है। 300 mm और 200 mm की मुख्य लाइन का एक नया लूप उससे जोड़ा गया है। एक फायर हाइड्रेंट जंक्शन 14 m अवशिष्ट दाब के साथ 95 L/s देता है। लीटर प्रति सेकंड, मीटर और मिलीमीटर के साथ।';
$ec_lang['lpn_ex_extension_title']='जॉनसन सिटी विस्तार, gpm (US)';
$ec_lang['lpn_ex_extension_desc']='परीक्षण कैलिब्रेशन परिदृश्यों के साथ एक मुख्य लाइन विस्तार मॉडल। मौजूदा प्रणाली को जॉनसन सिटी, टेक्सास में हाइड्रेंट प्रवाह परीक्षण पर आधारित एक जलाशय और एक पंप के रूप में मॉडल किया गया है। 12 इंच और 8 इंच की मुख्य लाइन का एक नया लूप उससे जोड़ा गया है। एक फायर हाइड्रेंट जंक्शन 20 psi अवशिष्ट दाब के साथ 1,500 gpm देता है। गैलन प्रति मिनट, फ़ुट और इंच के साथ।';
$ec_lang['lpn_ex_well_si_title']='मुंडे कुआँ और टैंक, L/s (SI)';
$ec_lang['lpn_ex_well_si_desc']='एक कुआँ, पंप, चेक वाल्व, लूप और ऊँचा टैंक, 24 घंटे के विस्तारित अवधि सिमुलेशन और Max day तथा Peak hour के परिदृश्यों के साथ, मुंडे, टेक्सास में। एक फायर हाइड्रेंट जंक्शन 14 m अवशिष्ट दाब के साथ 32 L/s देता है। लीटर प्रति सेकंड, मीटर और मिलीमीटर के साथ।';
$ec_lang['lpn_ex_well_title']='मुंडे कुआँ और टैंक, gpm (US)';
$ec_lang['lpn_ex_well_desc']='एक कुआँ, पंप, चेक वाल्व, लूप और ऊँचा टैंक, 24 घंटे के विस्तारित अवधि सिमुलेशन और Max day तथा Peak hour के परिदृश्यों के साथ, मुंडे, टेक्सास में। एक फायर हाइड्रेंट जंक्शन 20 psi अवशिष्ट दाब के साथ 500 gpm देता है। गैलन प्रति मिनट, फ़ुट और इंच के साथ।';
$ec_lang['lpn_result_status_cv']='CV';
$ec_lang['lpn_ovm_dot_clear_one']='इस अपने मान को हटाने के लिए क्लिक करें।';
$ec_lang['lpn_ovm_dot_alt']='यह अपना मान ऑल्टरनेटिव "{alternative}" में रखा है।';
$ec_lang['lpn_ovm_dot_alt_shared']='यह अपना मान ऑल्टरनेटिव "{alternative}" में रखा है, जिसका उपयोग {list} भी करते हैं, इसलिए इसे हटाने या संपादित करने से वे भी बदल जाते हैं।';
$ec_lang['lpn_ovm_dot_set_from']='{name} से विरासत में मिला। इसे इस परिदृश्य में अपना मान बनाने के लिए क्लिक करें, दिखाए गए मान के साथ।';
$ec_lang['lpn_morph_vertex']='वर्टेक्स';
$ec_lang['lpn_morph_vertex_base']='जंक्शन को वर्टेक्स में केवल आधार में बदला जा सकता है, क्योंकि पाइप के मोड़ हर परिदृश्य में समान होते हैं।';
$ec_lang['lpn_morph_vertex_base_ask']='जंक्शन को वर्टेक्स में केवल आधार में बदला जा सकता है, क्योंकि पाइप के मोड़ हर परिदृश्य में समान होते हैं। आधार पर जाकर बदलें?';
$ec_lang['lpn_morph_vertex_switch']='आधार पर जाएँ और बदलें';
$ec_lang['lpn_morph_vertex_type']='{id} को वर्टेक्स में नहीं बदला गया: केवल जंक्शन ही वर्टेक्स बन सकता है।';
$ec_lang['lpn_morph_vertex_links']='{id} को वर्टेक्स में नहीं बदला गया: यह {n} पाइपों को जोड़ता है, और वर्टेक्स ठीक एक पाइप का होता है, इसलिए जंक्शन को ठीक दो पाइप जोड़ने चाहिए।';
$ec_lang['lpn_morph_vertex_kind']='{id} को वर्टेक्स में नहीं बदला गया: इससे एक पंप या वाल्व जुड़ा है, और वर्टेक्स केवल पाइप का होता है।';
$ec_lang['lpn_morph_vertex_loop']='{id} को वर्टेक्स में नहीं बदला गया: इसके दोनों पाइप एक ही दूसरे जंक्शन से जुड़ते हैं, और एक पाइप एक ही जंक्शन से शुरू और समाप्त नहीं हो सकता।';
$ec_lang['lpn_morph_vertex_demand']='{id} को वर्टेक्स में नहीं बदला गया: इसमें माँग या उत्सर्जक गुणांक है, और वर्टेक्स में कोई नहीं होता। पहले उन्हें 0 करें।';
$ec_lang['lpn_morph_vertex_customers']='{id} को वर्टेक्स में नहीं बदला गया: इससे ग्राहक जुड़े हैं, और वर्टेक्स में कोई नहीं होता।';
$ec_lang['lpn_morph_vertex_text']='{id} को वर्टेक्स में नहीं बदला गया: इससे एक टेक्स्ट जुड़ा है।';
$ec_lang['lpn_morph_vertex_pipes']='{id} को वर्टेक्स में नहीं बदला गया: इसके दोनों पाइपों का व्यास या खुरदरापन भिन्न है, और एक पाइप दोनों को नहीं रख सकता।';
$ec_lang['lpn_morph_vertex_own']='{id} को वर्टेक्स में नहीं बदला गया: इसका अपना स्तर, टैग, विवरण या अन्य डेटा है, और वर्टेक्स में कोई नहीं होता। पहले वह डेटा हटाएँ।';
$ec_lang['lpn_morph_vertex_clear_both']='{id} पर स्तर {elev} और माँग {demands} हटाएँ?';
$ec_lang['lpn_morph_vertex_clear_elev']='{id} पर स्तर {elev} हटाएँ?';
$ec_lang['lpn_morph_vertex_clear_demand']='{id} पर माँग {demands} हटाएँ?';
$ec_lang['lpn_morph_vertex_clear_quality']='{id} पर आरंभिक गुणवत्ता {quality} हटाएँ?';
$ec_lang['lpn_morph_vertex_clear_also']='आरंभिक गुणवत्ता {quality} भी हटा दी जाती है।';
$ec_lang['lpn_morph_vertex_done']='{n} को वर्टेक्स में बदला गया। हर एक पर, दोनों पाइप अब एक पाइप हैं, जो उनमें से पहले का ID और मान रखता है।';
$ec_lang['lpn_calc_hint']='जब "स्वतः फिर से गणना करें" चालू हो, तब इस आदेश की आवश्यकता नहीं है।';
$ec_lang['lpn_calc_hint_mute']='इसे फिर न दिखाएँ';
$ec_lang['lpn_replace_selected_only']='केवल चुने गए तत्व';
$ec_lang['lpn_dxf_note_headloss']='हेड हानि सूत्र: {formula} ({code})। ROUGHNESS उसी सूत्र का खुरदरापन गुणांक है।';
$ec_lang['lpn_dxf_note_demand_multiplier']='माँग गुणक: {n}।';
$ec_lang['lpn_dxf_sections_header']='इस नेटवर्क के EPANET अनुभाग: पैटर्न, नियंत्रण, नियम, समय, विकल्प, और अन्य सेटिंग्स जो ब्लॉक नहीं रख सकते। DXF आयात करने पर EPANET++ इस पाठ को वापस पढ़ता है। आप इस पाठ को हिला सकते हैं या इसकी परत को फ्रीज़ कर सकते हैं; इसे परत {layer} पर रखें।';
$ec_lang['lpn_dxf_curve_points']='पंप हेड कर्व के बिंदु (प्रवाह, हेड)';
$ec_lang['lpn_file_import_msx']='EPANET-MSX फ़ाइल…';
$ec_lang['lpn_file_import_msx_tip']='इस प्रोजेक्ट से एक EPANET-MSX फ़ाइल (.msx) जोड़ें, या पहले से जुड़ी फ़ाइल दिखाएँ। यह प्रोजेक्ट के साथ रखी जाती है, बिना बदले वापस लिखी जाती है, और विस्तारित अवधि सिमुलेशन में EPANET-MSX इंजन द्वारा चलाई जाती है।';
$ec_lang['lpn_file_export_item_msx']='EPANET-MSX फ़ाइल…';
$ec_lang['lpn_file_export_msx_tip']='जुड़ी हुई EPANET-MSX फ़ाइल को ठीक वैसे ही डाउनलोड करें जैसे वह आयात की गई थी।';
$ec_lang['lpn_msx_report_heading']='जुड़ी हुई {file}';
$ec_lang['lpn_msx_report_kept']='यह EPANET-MSX फ़ाइल प्रोजेक्ट के साथ रखी जाती है और EPANET-MSX फ़ाइल निर्यात करने पर बिना बदले वापस लिखी जाती है। सेटिंग्स, गणना, जल गुणवत्ता में जल गुणवत्ता बहु-प्रजाति (EPANET-MSX) पर सेट है, इसलिए विस्तारित अवधि सिमुलेशन फ़ाइल की हर प्रजाति चलाता है।';
$ec_lang['lpn_msx_report_species']='फ़ाइल में प्रजातियाँ: {list}।';
$ec_lang['lpn_msx_report_no_species']='फ़ाइल में कोई प्रजाति सूचीबद्ध नहीं है।';
$ec_lang['lpn_msx_too_big']='{file} ब्राउज़र संग्रहण में रखने के लिए बहुत बड़ी है, इसलिए इसे जोड़ा नहीं गया।';
$ec_lang['lpn_msx_report_missing']='फ़ाइल में वे ID जो इस नेटवर्क में नहीं हैं: {ids}।';
$ec_lang['lpn_msx_not_msx']='{file} EPANET-MSX फ़ाइल जैसी नहीं दिखती: इसमें कोई [SPECIES] अनुभाग नहीं है।';
$ec_lang['lpn_msx_attached_heading']='जुड़ी हुई EPANET-MSX फ़ाइल: {file}';
$ec_lang['lpn_msx_removed']='{file} को इस प्रोजेक्ट से हटा दिया गया।';
$ec_lang['lpn_quality_msx']='बहु-प्रजाति (EPANET-MSX)';
$ec_lang['lpn_quality_msx_species']='प्रजाति';
$ec_lang['lpn_quality_msx_species_tip']='वह EPANET-MSX प्रजाति जो मानचित्र के रंग, तालिकाएँ फलक और ग्राफ फलक दिखाते हैं। फ़ाइल की हर प्रजाति की गणना उसी रन में होती है, इसलिए इसे बदलने के लिए नया रन नहीं चाहिए। मान उन इकाइयों में हैं जो EPANET-MSX फ़ाइल घोषित करती है: बल्क प्रजाति के लिए प्रति लीटर द्रव्यमान, दीवार प्रजाति के लिए प्रति इकाई क्षेत्रफल द्रव्यमान।';
$ec_lang['lpn_quality_msx_none']='इस प्रोजेक्ट से कोई EPANET-MSX फ़ाइल नहीं जुड़ी है। फ़ाइल, आयात करें, नेटवर्क, EPANET-MSX फ़ाइल से एक जोड़ें।';
$ec_lang['lpn_result_msx_tip']='इस EPANET-MSX प्रजाति का मान, EPANET-MSX इंजन द्वारा गणना किया गया, उन इकाइयों में जो EPANET-MSX फ़ाइल घोषित करती है। लिंक के लिए यह लिंक के साथ औसत है।';
$ec_lang['lpn_inpup_ask_title']='{file} आयात करें';
$ec_lang['lpn_inpup_lead']='चुनें कि इस EPANET फ़ाइल को कहाँ आयात करना है: नए प्रोजेक्ट में, या इस प्रोजेक्ट में।\n\nआयात पर, तत्वों का मिलान ID से किया जाता है। मेल खाने वाले तत्वों के मान बदले जाते हैं, केवल फ़ाइल में मौजूद तत्व जोड़े जाते हैं, और केवल इस प्रोजेक्ट में मौजूद तत्व जैसे हैं वैसे रहते हैं।';
$ec_lang['lpn_inpup_how']='इस प्रोजेक्ट में, तत्वों का मिलान ID से किया जाता है। मेल खाने वाले तत्वों के मान बदले जाते हैं, केवल फ़ाइल में मौजूद तत्व जोड़े जाते हैं, और केवल इस प्रोजेक्ट में मौजूद तत्व जैसे हैं वैसे रहते हैं।';
$ec_lang['lpn_inpup_base_note']='आधार चुनने से कोई परिदृश्य अपना मान नहीं हटता।';
$ec_lang['lpn_inpup_btn_new']='एक नया प्रोजेक्ट';
$ec_lang['lpn_inpup_btn_project']='यह प्रोजेक्ट, {project}';
$ec_lang['lpn_inpup_btn_scenario']='{scenario}, अभी खुला';
$ec_lang['lpn_inpup_btn_newscn']='एक नया परिदृश्य, {parent} का चाइल्ड';
$ec_lang['lpn_inpup_newscn_name']='नाम, यदि आप नया परिदृश्य चुनें';
$ec_lang['lpn_inpup_new_scn']='परिदृश्य {scenario} बनाया, जो {parent} का चाइल्ड है, और उसे खोला।';
$ec_lang['lpn_inpup_btn_newscn_basic']='एक नया परिदृश्य';
$ec_lang['lpn_inpup_new_scn_basic']='परिदृश्य {scenario} बनाया और उसे खोला।';
$ec_lang['lpn_inpup_new_none']='कोई परिदृश्य नहीं बनाया गया।';
$ec_lang['lpn_survey_where_title']='सर्वेक्षण बिंदु आयात करें';
$ec_lang['lpn_survey_where_lead']='हर बिंदु एक नोड बन जाता है। चुनें कि नोड कहाँ जाएँ।';
$ec_lang['lpn_survey_where_note']='किसी परिदृश्य में, नोड आधार में निष्क्रिय और केवल वहीं सक्रिय होते हैं। आधार चुनने से वे आधार में जुड़ते हैं, इसलिए हर परिदृश्य उन्हें विरासत में पाता है।';
$ec_lang['lpn_inpup_title']='EPANET फ़ाइल से अद्यतन करें';
$ec_lang['lpn_gjup_lead']='चुनें कि इस GeoJSON फ़ाइल को कहाँ आयात करना है: नए प्रोजेक्ट में, या इस प्रोजेक्ट में।\n\nआयात पर, तत्वों का मिलान ID से किया जाता है। मेल खाने वाले तत्वों के मान बदले जाते हैं, केवल फ़ाइल में मौजूद तत्व जोड़े जाते हैं, और केवल इस प्रोजेक्ट में मौजूद तत्व जैसे हैं वैसे रहते हैं।';
$ec_lang['lpn_gjup_title']='GeoJSON फ़ाइल से अद्यतन करें';
$ec_lang['lpn_gjup_h_notes']='आयात टिप्पणियाँ';
$ec_lang['lpn_inpup_heading']='{file} को {project} के {scenario} में आयात किया';
$ec_lang['lpn_inpup_counts']='बदले गए मान ({n}), तत्वों पर ({m})। जोड़े गए तत्व ({a})। रखे गए तत्व जो फ़ाइल में नहीं हैं ({k})।';
$ec_lang['lpn_inpup_undo']='पूर्ववत करें यह सब एक चरण में उलट देता है।';
$ec_lang['lpn_inpup_nothing']='फ़ाइल का हर मान जो यहाँ किसी तत्व से मेल खाता है, {scenario} में पहले से वही है।';
$ec_lang['lpn_inpup_status']='{file} को {project} के {scenario} में आयात किया। बदले गए मान ({n})। जोड़े गए तत्व ({a})।';
$ec_lang['lpn_inpup_h_changed']='बदले गए मान';
$ec_lang['lpn_inpup_row']='{id}, {property}: {old} से {new}';
$ec_lang['lpn_inpup_more']='{n} और';
$ec_lang['lpn_inpup_blank']='खाली';
$ec_lang['lpn_inpup_h_added']='जोड़े गए तत्व';
$ec_lang['lpn_inpup_h_kept']='रखे गए, फ़ाइल में नहीं';
$ec_lang['lpn_inpup_h_na']='लागू नहीं किए गए';
$ec_lang['lpn_inpup_na_general']='फ़ाइल में {items} भी हैं। उन्हें लागू नहीं किया गया।';
$ec_lang['lpn_inpup_na_type']='फ़ाइल इन तत्वों के लिए भिन्न प्रकार बताती है, इसलिए इनके कोई मान नहीं बदले गए: {ids}';
$ec_lang['lpn_inpup_na_owned']='पाइप प्रकार इन पाइपों के कुछ मान बताता है, इसलिए वे मान नहीं बदले गए: {ids}';
$ec_lang['lpn_inpup_na_roughness']='खुरदरापन लागू नहीं किया गया, क्योंकि यह प्रोजेक्ट डार्सी-वाइसबाख सूत्र का उपयोग करता है और उस स्थिति में खुरदरापन की तुलना नहीं की जाती।';
$ec_lang['lpn_inpup_na_geo']='केवल फ़ाइल में मौजूद तत्व ({n}) नहीं जोड़े गए, क्योंकि फ़ाइल और यह प्रोजेक्ट भिन्न निर्देशांक प्रणालियों का उपयोग करते हैं।';
$ec_lang['lpn_inpup_na_refs']='जोड़े गए ये तत्व ऐसे पैटर्न या कर्व का संदर्भ लेते हैं जो इस प्रोजेक्ट में नहीं है, इसलिए संदर्भ छोड़ दिया गया: {ids}';
$ec_lang['lpn_inpup_na_msx']='इस फ़ाइल के साथ चुनी गई .msx फ़ाइल नहीं पढ़ी गई। इसे इस प्रोजेक्ट से जोड़ने के लिए, उसे अकेले चुनें।';
$ec_lang['lpn_inpup_refused_heading']='{project} में कुछ नहीं बदला गया।';
$ec_lang['lpn_inpup_refused_lead']='फ़ाइल की इकाइयाँ इस प्रोजेक्ट की इकाइयों से भिन्न हैं, और यह पृष्ठ फ़ाइल की संख्याओं को परिवर्तित नहीं करता। फ़ाइल को नए प्रोजेक्ट के रूप में आयात करें, या वह प्रोजेक्ट खोलें जो वही इकाइयाँ उपयोग करता है।';
$ec_lang['lpn_inpup_unit_row']='{family}: फ़ाइल {file} का उपयोग करती है और यह प्रोजेक्ट {project} का।';
$ec_lang['lpn_inpup_method_row']='हेड हानि सूत्र: फ़ाइल {file} का उपयोग करती है और यह प्रोजेक्ट {project} का।';
$ec_lang['lpn_inpup_refused_lead_formula']='फ़ाइल का हेड हानि सूत्र इस प्रोजेक्ट के सूत्र से भिन्न है, और यह पृष्ठ खुरदरापन के मानों को परिवर्तित नहीं करता। फ़ाइल को नए प्रोजेक्ट के रूप में आयात करें, या वह प्रोजेक्ट खोलें जो वही सूत्र उपयोग करता है।';
$ec_lang['lpn_inpup_refused_lead_both']='फ़ाइल की इकाइयाँ और हेड हानि सूत्र इस प्रोजेक्ट की इकाइयों और सूत्र से भिन्न हैं, और यह पृष्ठ फ़ाइल की संख्याओं को परिवर्तित नहीं करता। फ़ाइल को नए प्रोजेक्ट के रूप में आयात करें, या वह प्रोजेक्ट खोलें जो वही इकाइयाँ और सूत्र उपयोग करता है।';
$ec_lang['lpn_inpup_failed']='अद्यतन पूरा होने से पहले रुक गया, इसलिए {project} में कुछ नहीं बदला गया। फ़ाइल को खोलने के लिए उसे नए प्रोजेक्ट के रूप में आयात करें। कारण: {reason}';
$ec_lang['lpn_inpup_i_positions']='मौजूदा तत्वों की स्थितियाँ';
$ec_lang['lpn_inpup_i_connections']='संयोजन';
$ec_lang['lpn_inpup_i_descriptions']='विवरण';
$ec_lang['lpn_inpup_i_patterns']='पैटर्न';
$ec_lang['lpn_inpup_i_curves']='कर्व';
$ec_lang['lpn_inpup_i_controls']='नियंत्रण';
$ec_lang['lpn_inpup_i_rules']='नियम';
$ec_lang['lpn_inpup_i_options']='विकल्प';
$ec_lang['lpn_roughness_method_note']='⚠ {method} के लिए सामान्य सीमा से बाहर खुरदरापन वाले पाइप: {n}। मान बदले नहीं गए हैं और हो सकता है कि किसी अन्य घर्षण विधि के लिए दर्ज किए गए हों।';
$ec_lang['lpn_field_cv_tip']='यह पाइप पानी को केवल अपने आरंभ नोड से अंत नोड की ओर जाने देता है, जैसे चेक वाल्व करता है। यदि प्रवाह उलटने वाला हो, तो पाइप तब तक बंद हो जाता है जब तक वह फिर आगे नहीं बह सकता। EPANET इस स्थिति को CV कहता है।';
$ec_lang['lpn_theme_hc']='उच्च कंट्रास्ट';
$ec_lang['lpn_theme_amber']='एम्बर';
$ec_lang['lpn_theme_green']='हरा';
$ec_lang['lpn_theme_platinum']='प्लैटिनम';
$ec_lang['lpn_theme_rounded']='गोलाकार';
$ec_lang['lpn_theme_desktop']='डेस्कटॉप';
$ec_lang['lpn_theme_newspaper']='अख़बार';
$ec_lang['lpn_theme_arcade']='आर्केड';
$ec_lang['lpn_theme_space']='अंतरिक्ष';
$ec_lang['lpn_theme_prairie']='घास का मैदान';
$ec_lang['lpn_ovl_clear_same']='विरासत में मिले के बराबर अपने मान हटाएँ';
$ec_lang['lpn_ovl_clear_same_ask']='{name} के वे अपने मान हटाएँ जो विरासत में मिले मान के बराबर हैं (कुल {n})? हर मान जैसा है वैसा रहता है और फिर से विरासत में मिलता है। पूर्ववत करें इसे उलट देता है।';
$ec_lang['lpn_settings_held_item']='{setting}: {restores}';
$ec_lang['lpn_ovm_restores']='हटाने पर {value} वापस आता है, {source}।';
$ec_lang['lpn_settings_held_from']='{parent} में मान';
$ec_lang['lpn_settings_held_default']='डिफ़ॉल्ट';
$ec_lang['lpn_settings_held_none']='कोई पाठ नहीं';
$ec_lang['lpn_dem_scenario']='यहाँ लिखे गए स्तर परिदृश्य {scenario} में अपने मान हैं।';
$ec_lang['lpn_dem_base']='यहाँ लिखे गए स्तर आधार में जाते हैं, इसलिए हर वह परिदृश्य जिसने स्तर नहीं बदला उन्हें विरासत में पाता है।';
$ec_lang['lpn_settings_grp_size']='आकार';
$ec_lang['lpn_settings_grp_angle']='कोण';
$ec_lang['lpn_settings_grp_zoom']='ज़ूम';
$ec_lang['lpn_settings_grp_positions']='स्थितियाँ';
$ec_lang['lpn_settings_grp_thematic']='विषयगत';
$ec_lang['lpn_time_run_unbalanced']='संतुलित नहीं हुए समय चरण ({n})।';
$ec_lang['lpn_time_run_warnings']='चेतावनियाँ ({n})।';
$ec_lang['lpn_time_run_see_report']='{report} देखें।';
$ec_lang['lpn_scncmp_progress']='परिदृश्य {done} / {total} हल हो रहा है…';
$ec_lang['lpn_scncmp_stopped']='{total} में से {done} परिदृश्यों के बाद रोका गया। नीचे के परिणाम वे हैं जो पहले ही पूरे हो चुके हैं।';
$ec_lang['lpn_scnres_title']='तत्व के अनुसार परिणाम';
$ec_lang['lpn_scnres_col']='{quantity} ({unit}), {scenario}';
$ec_lang['lpn_scnres_none']='दिखाने के लिए कम से कम एक परिणाम टिक करें।';
$ec_lang['lpn_scnres_empty']='इस प्रोजेक्ट में इनमें से कोई तत्व नहीं है।';
$ec_lang['lpn_scnres_time_note']='कुल चलने के समय वाला परिदृश्य स्क्रीन पर दिख रहे समय चरण, {time}, पर पढ़ा जाता है, या उसके अंतिम समय चरण पर यदि उसका रन पहले समाप्त हो जाए। हर शीर्षक पढ़ा गया समय दिखाता है।';
$ec_lang['lpn_scnres_at_time']='({time})';
$ec_lang['lpn_scnres_steady']='(स्थिर अवस्था)';
$ec_lang['lpn_scnres_not_converged']='(अभिसरित नहीं हुआ)';
$ec_lang['lpn_scnres_not_converged_note']='{mark} से चिह्नित स्तंभ वे अंतिम परिणाम दिखाता है जो सॉल्वर अभिसरित हुए बिना रुकने से पहले पहुँचा।';
$ec_lang['lpn_scnres_failed']='{scenario} हल नहीं किया जा सका, इसलिए इसके स्तंभ खाली हैं। {why}';
$ec_lang['lpn_scnres_flow_tip']='प्रवाह का चिह्न सॉल्वर का आंतरिक दिशा चिह्न है। सॉल्वर के बाहर इसका कोई उपयोग नहीं है, सिवाय यहाँ यह दिखाने के कि परिदृश्यों के बीच प्रवाह की दिशा बदली या नहीं।';
$ec_lang['lpn_scnres_stale']='फिर से गणना बंद है, इसलिए मानचित्र और तालिकाएँ फलक के परिणाम पहले के हल के हैं। यहाँ {scenario} के स्तंभ वर्तमान इनपुट से हल किए गए हैं और उनसे भिन्न हो सकते हैं।';
$ec_lang['lpn_report_copy_html']='HTML कॉपी करें';
$ec_lang['lpn_demand_cats']='माँग श्रेणियाँ';
$ec_lang['lpn_demand_total_tip']='इस जंक्शन की सभी माँग श्रेणियों की आधार माँगों का कुल योग। किसी श्रेणी को बदलने के लिए माँग श्रेणियाँ बॉक्स खोलें।';
$ec_lang['lpn_when']='परखा गया रिपोर्टिंग चरण';
$ec_lang['lpn_when_now']='स्क्रीन पर दिख रहा रिपोर्टिंग चरण';
$ec_lang['lpn_when_hour']='चुना गया रिपोर्टिंग चरण';
$ec_lang['lpn_when_minp']='सबसे कम दाब वाला रिपोर्टिंग चरण';
$ec_lang['lpn_when_all']='हर रिपोर्टिंग चरण, सबसे खराब स्थिति';
$ec_lang['lpn_when_step']='रिपोर्टिंग चरण';
$ec_lang['lpn_when_run']='पूरा रन';
$ec_lang['lpn_dur_option']='एक निश्चित अवधि की आग';
$ec_lang['lpn_dur_start']='आग शुरू होने का समय';
$ec_lang['lpn_dur_junction']='आग वाला जंक्शन';
$ec_lang['lpn_dur_junction_none']='कोई नहीं चुना गया। मानचित्र पर एक जंक्शन चुनें।';
$ec_lang['lpn_dur_junction_many']='कई चुने गए हैं। मानचित्र पर एक जंक्शन चुनें।';
$ec_lang['lpn_dur_length']='आग की अवधि';
$ec_lang['lpn_dur_length_tip']='घंटे और मिनट, जैसे 2:00। फायर फ्लो आवश्यक फायर फ्लो है, जो मानचित्र पर चुने गए एक जंक्शन पर आरंभ समय से इतनी देर तक लगाया जाता है। पूरा विस्तारित अवधि सिमुलेशन नेटवर्क की प्रति पर चलाया जाता है और आग के बिना उसी रन से तुलना की जाती है। आरंभ और अवधि पैटर्न समय चरण के पूर्ण गुणज होने चाहिए। प्रणाली को पुनः सामान्य माना जाता है जब, अंतिम रिपोर्टिंग चरण पर, कोई जंक्शन आग के बिना के रन से लगभग 0.14 psi (1 kPa) से अधिक और कोई टैंक लगभग 0.3 ft (0.1 m) से अधिक दूर न हो।';
$ec_lang['lpn_dur_no_junction']='आग के लिए एक जंक्शन चुनें।';
$ec_lang['lpn_dur_bad_time']='आरंभ और अवधि पैटर्न समय चरण, {step}, के पूर्ण गुणज होने चाहिए, और आग रन के भीतर शुरू होनी चाहिए।';
$ec_lang['lpn_dur_head']='जंक्शन {id} पर {flow} का फायर फ्लो, {start} से {end} तक।';
$ec_lang['lpn_dur_holds']='✓ जंक्शन {id} आग के दौरान कम से कम {pressure} बनाए रखता है, जो {residual} के अवशिष्ट दाब से ऊपर है, {time} पर।';
$ec_lang['lpn_dur_shortfall']='⚠ जंक्शन {id} पर {flow} के फायर फ्लो में से केवल {delivered} मिलता है, {time} पर, इसलिए अवशिष्ट दाब उस आग की परीक्षा नहीं है।';
$ec_lang['lpn_dur_fails']='⚠ जंक्शन {id} आग के दौरान {pressure} तक गिरता है, जो {residual} के अवशिष्ट दाब से नीचे है, {time} पर।';
$ec_lang['lpn_dur_lowest']='कहीं भी सबसे कम दाब {pressure} है, जंक्शन {id} पर, {time} पर।';
$ec_lang['lpn_dur_no_empty']='✓ कोई टैंक खाली नहीं होता।';
$ec_lang['lpn_dur_empties']='⚠ टैंक {id} {time} पर खाली हो जाता है। उस चरण के बाद के दाब नहीं पढ़े जाते।';
$ec_lang['lpn_dur_recovers']='✓ आग के बाद प्रणाली पुनः सामान्य होती है: {time} पर, अंतिम रिपोर्टिंग चरण, कोई जंक्शन आग के बिना के रन से {pressure} से अधिक और कोई टैंक {level} से अधिक भिन्न नहीं है।';
$ec_lang['lpn_dur_not_back_tank']='⚠ {time} पर, अंतिम रिपोर्टिंग चरण, टैंक {id} आग के बिना के अपने स्तर पर वापस नहीं आया है। अंतर {level} है, {tolerance} की सहनशीलता के विरुद्ध।';
$ec_lang['lpn_dur_not_back_junction']='⚠ {time} पर, अंतिम रिपोर्टिंग चरण, जंक्शन {id} आग के बिना के अपने दाब पर वापस नहीं आया है। अंतर {pressure} है, {tolerance} की सहनशीलता के विरुद्ध।';
$ec_lang['lpn_dur_recovery_to_end']='आग रन के अंत तक चलती है, इसलिए उसके बाद की पुनः सामान्य स्थिति का आकलन नहीं किया जाता।';
$ec_lang['lpn_dur_recovery_cut']='रन अपने अंत से पहले रुक गया, इसलिए आग के बाद की पुनः सामान्य स्थिति का आकलन नहीं किया जाता।';
$ec_lang['lpn_dur_col_pressure']='आग वाले जंक्शन पर दाब';
$ec_lang['lpn_dur_col_nofire']='आग के बिना दाब';
$ec_lang['lpn_dur_col_low']='पहुँचा सबसे कम स्तर';
$ec_lang['lpn_col_level']='स्तर';
$ec_lang['lpn_dur_col_margin']='सबसे कम जल गहराई से ऊपर';
$ec_lang['lpn_dur_col_drop']='आरंभ से गिरावट';
$ec_lang['lpn_dur_col_end']='अंत में स्तर';
$ec_lang['lpn_dur_col_end_nofire']='आग के बिना अंत में स्तर';
$ec_lang['lpn_crit_col_hours']='न्यूनतम से नीचे के घंटे';
$ec_lang['lpn_crit_col_stopped']='रन यहाँ रुका';
$ec_lang['lpn_crit_col_empty']='टैंक खाली होता है';
$ec_lang['lpn_ds_run_note']='पूरे रन पर, हर रिपोर्टिंग चरण पर आँका गया।';
$ec_lang['lpn_ds_limit_at']='सीमित करने वाला रिपोर्टिंग चरण: {time}।';
$ec_lang['lpn_ds_empties_at']='⚠ {m} के माँग पैमाने पर, {time} पर एक टैंक खाली हो जाता है।';
$ec_lang['lpn_ds_lowest_at_time']='{m} के माँग पैमाने पर, सबसे कम दाब {pressure} है, जंक्शन {id} पर, {time} पर।';
$ec_lang['lpn_crit_run_note']='हर अवरोध पूरे सिमुलेशन पर चलाया गया ({n} रिपोर्टिंग चरण)।';
$ec_lang['lpn_ff_working_steps']='कार्य जारी: रिपोर्टिंग चरण {step} / {steps}, जंक्शन {done} / {total}।';
$ec_lang['lpn_ff_col_hour']='सबसे कम प्रवाह का चरण';
$ec_lang['lpn_ds_col_hour']='सबसे कम दाब का चरण';
$ec_lang['lpn_ff_no_steps']='पहले रिपोर्टिंग चरण को परखे जाने से पहले ही {time} पर एक टैंक खाली हो जाता है, इसलिए कोई चरण नहीं परखा गया।';
$ec_lang['lpn_ff_tank_empties']='{time} पर एक टैंक खाली हो जाता है; तब से आगे के चरण नहीं परखे गए।';
$ec_lang['lpn_crit_col_lowest_tip']='केवल टैंक खाली होने से पहले पढ़ा जाता है। उस चरण के बाद, बिना स्रोत के छूटे जंक्शन अर्थहीन दाब बताते हैं; टैंक खाली होता है स्तंभ चरण बताता है।';
$ec_lang['lpn_crit_empty_note']='सबसे कम दाब टैंक खाली होने से पहले पढ़े जाते हैं। न्यूनतम से नीचे जंक्शन में वे जंक्शन शामिल हैं जो उस चरण से आगे बिना स्रोत के छूट गए।';
$ec_lang['lpn_ff_at_step']='रिपोर्टिंग चरण {time} पर परखा गया।';
$ec_lang['lpn_ff_at_minp']='{time} पर परखा गया, वह रिपोर्टिंग चरण जिसमें परखे गए जंक्शनों में सबसे कम दाब है।';
$ec_lang['lpn_ff_at_all']='{n} रिपोर्टिंग चरणों में सबसे खराब। हर पंक्ति उस जंक्शन के लिए सबसे कम उपलब्ध प्रवाह वाला चरण दिखाती है।';
$ec_lang['lpn_ff_col_more']='कितने अन्य';
$ec_lang['lpn_crit_col_unserved_peak']='सबसे बड़ी अपूर्ण माँग';
$ec_lang['lpn_file_import_dxfnet']='DXF फ़ाइल…';
$ec_lang['lpn_file_import_dxfnet_tip']='इस पृष्ठ द्वारा निर्यात की गई DXF फ़ाइल से नया प्रोजेक्ट बनाएँ। C-WATR-MODL- से शुरू होने वाली परतों के ब्लॉक और पॉलीलाइनें उनके गुणों के साथ पढ़ी जाती हैं। ड्राइंग में बाकी सब कुछ सूचीबद्ध किया जाता है और पढ़ा नहीं जाता।';
$ec_lang['lpn_dxfnet_note_layer_foreign']='ये परतें {prefix} से शुरू नहीं होतीं, इसलिए उन पर कुछ नहीं पढ़ा गया।';
$ec_lang['lpn_dxfnet_note_layer_unknown']='इन लेयर के नाम {prefix} से शुरू होते हैं पर उनके बाद इस पृष्ठ द्वारा लिखा जाने वाला तत्व कोड (NODE, LINK, RESV, TANK, PUMP, VALV या CUST) और फिर ऑल्टरनेटिव नहीं आता, इसलिए उन पर कुछ नहीं पढ़ा गया।';
$ec_lang['lpn_dxfnet_note_alternative']='ये परतें {alt} से भिन्न ऑल्टरनेटिव की हैं, जो पढ़ा गया ऑल्टरनेटिव है, इसलिए उन पर कुछ नहीं पढ़ा गया।';
$ec_lang['lpn_dxfnet_note_alt_read']='ड्राइंग में कोई BASE ऑल्टरनेटिव नहीं है। ऑल्टरनेटिव {alt} पढ़ा गया।';
$ec_lang['lpn_dxfnet_note_curve_differs']='ये पंप ऐसी कर्व ID बताते हैं जिसे कोई अन्य पंप भिन्न बिंदुओं के साथ उपयोग करता है। पहला कर्व रखा गया।';
$ec_lang['lpn_dxfnet_note_shapes']='ये परतें आकृतियाँ रखती हैं, जिन्हें यह आयात नहीं पढ़ता। उनके लिए आयात करें, आकृतियाँ, DXF फ़ाइल का उपयोग करें।';
$ec_lang['lpn_dxfnet_note_entity_unread']='ये इकाइयाँ अपनी परत पर ऐसी प्रकार की नहीं हैं जिसे यह आयात पढ़ता है, और आयात नहीं की गईं।';
$ec_lang['lpn_dxfnet_note_paper_space']='पेपर स्पेस की इकाइयाँ नहीं पढ़ी गईं: {n}।';
$ec_lang['lpn_dxfnet_note_tag_unknown']='ये एट्रिब्यूट टैग वे नहीं हैं जो यह पृष्ठ अपने ब्लॉक के लिए लिखता है, और उनके मान आयात नहीं किए गए।';
$ec_lang['lpn_dxfnet_note_block_unknown']='ये ब्लॉक वे ब्लॉक नहीं हैं जो यह पृष्ठ अपनी परत के लिए लिखता है, और आयात नहीं किए गए।';
$ec_lang['lpn_dxfnet_note_bad_id']='इन तत्वों की ID खाली है, 31 वर्णों से लंबी है, या उसमें रिक्त स्थान, अर्धविराम या उद्धरण चिह्न है, और ये आयात नहीं किए गए।';
$ec_lang['lpn_dxfnet_note_dup_id']='ये ID एक ही प्रकार के एक से अधिक तत्व बताते हैं। केवल पहला आयात किया गया।';
$ec_lang['lpn_dxfnet_note_no_position']='इन ब्लॉक की कोई उपयोगी स्थिति नहीं है और ये आयात नहीं किए गए।';
$ec_lang['lpn_dxfnet_note_link_no_block']='इन पॉलीलाइनों के बीच में लिंक की ID और गुण बताने वाला कोई ब्लॉक नहीं है, और ये आयात नहीं की गईं।';
$ec_lang['lpn_dxfnet_note_block_no_line']='इन लिंक ब्लॉक के बीच से कोई पॉलीलाइन नहीं गुज़रती, और ये आयात नहीं किए गए।';
$ec_lang['lpn_dxfnet_note_line_no_block']='ये सेवा लाइनें वहाँ समाप्त होती हैं जहाँ कोई ग्राहक ब्लॉक नहीं है, और ये आयात नहीं की गईं।';
$ec_lang['lpn_dxfnet_note_end_ambiguous']='इन लिंक का एक सिरा ऐसी जगह है जहाँ दो नोड एक ही बिंदु पर हैं, इसलिए यह तय नहीं हो सकता कि लिंक किस नोड पर समाप्त होता है, और ये आयात नहीं किए गए।';
$ec_lang['lpn_dxfnet_note_end_no_node']='इन लिंक का एक सिरा ऐसी जगह है जहाँ कोई नोड नहीं है, और ये आयात नहीं किए गए।';
$ec_lang['lpn_dxfnet_note_end_loop']='ये लिंक एक ही नोड से शुरू और उसी पर समाप्त होते हैं, और आयात नहीं किए गए।';
$ec_lang['lpn_dxfnet_note_pump_no_curve']='ये पंप कोई हेड कर्व नहीं बताते, इसलिए जब तक हर एक को कर्व नहीं दिया जाता, गणना करें मूल परिणाम नहीं देगा।';
$ec_lang['lpn_dxfnet_note_crs_unknown']='रीड-मी ऐसी निर्देशांक प्रणाली बताता है जिसे यह पृष्ठ नहीं जानता, इसलिए ड्राइंग ग्रिड के रूप में खोली गई, मानचित्र पर किसी स्थान के बिना।';
$ec_lang['lpn_dxfnet_note_method']='हेड हानि सूत्र फ़ाइल में नहीं है, इसलिए हेज़न-विलियम्स मान लिया गया। खुरदरापन के मान हेज़न-विलियम्स C के रूप में पढ़े गए।';
$ec_lang['lpn_dxfnet_note_geo_export']='यह ड्राइंग अक्षांश और देशांतर वाले प्रोजेक्ट से निर्यात की गई थी। यह {crs} में, मीटर में, मानचित्र पर उसी स्थान पर खुलती है।';
$ec_lang['lpn_dxfnet_note_sections_read']='ड्राइंग में अंतर्निहित EPANET अनुभाग पढ़े गए: {sections}।';
$ec_lang['lpn_dxfnet_note_sections_unread']='ड्राइंग में अंतर्निहित EPANET अनुभाग EPANET फ़ाइल के रूप में नहीं पढ़े जा सके, इसलिए कोई आयात नहीं हुआ।';
$ec_lang['lpn_dxfnet_count_nodes']='{n} जंक्शन, जलाशय और टैंक।';
$ec_lang['lpn_dxfnet_count_links']='{n} पाइप, पंप और वाल्व।';
$ec_lang['lpn_dxfnet_count_customers']='{n} ग्राहक।';
$ec_lang['lpn_dxfnet_held_custom']='कस्टम गुण';
$ec_lang['lpn_dxfnet_held_text']='मानचित्र के टेक्स्ट आइटम और हाथ से रखी गई लेबल स्थितियाँ';
$ec_lang['lpn_dxfnet_note_unit_unknown']='ड्राइंग ये इकाइयाँ बताती है, जिन्हें यह पृष्ठ नहीं जानता। उनके लिए उपयोग में आ रही इकाइयाँ रखी गईं।';
$ec_lang['lpn_dxfnet_note_coord_unit']='ड्राइंग अपने निर्देशांक {coord} में और अपनी लंबाइयाँ {length} में बताती है। निर्देशांक {length} के रूप में पढ़े गए।';
$ec_lang['lpn_dxfnet_note_customer_loose']='इन ग्राहकों की सेवा लाइनें किसी पाइप पर या किसी नोड पर शुरू नहीं होतीं। ग्राहकों को बिना संयोजन के रखा गया।';
$ec_lang['lpn_dxfnet_note_not_held']='DXF फ़ाइल में ये नहीं होते, इसलिए कुछ भी आयात नहीं हुआ:';
$ec_lang['lpn_dxfnet_none']='{file} से कुछ आयात नहीं हुआ। इसमें {prefix} से शुरू होने वाली परतों पर ऐसे कोई ब्लॉक नहीं हैं जिन्हें यह पृष्ठ पढ़ सके।';
$ec_lang['lpn_dxfnet_report_lead']='जो नहीं पढ़ा गया, और आयात के दौरान किया गया हर बदलाव, संबंधित परत, ब्लॉक या ID के साथ नीचे सूचीबद्ध है:';
$ec_lang['lpn_shapes_every_scenario']='आकृतियाँ हर परिदृश्य में दिखती हैं।';
$ec_lang['lpn_shapes_this_scenario']='आकृतियाँ केवल {scenario} में दिखती हैं।';
$ec_lang['lpn_library_import_every_scenario']='हर परिदृश्य उनका उपयोग कर सकता है।';
$ec_lang['lpn_menu_back']='वापस';
$ec_lang['lpn_diag_valve_conflict']='ये नियंत्रण वाल्व आपस में ऐसे जुड़े हैं जिसकी EPANET अनुमति नहीं देता, जैसे श्रेणी में दो दाब कम करने वाले वाल्व। उनके बीच एक छोटा पाइप डालें:';
$ec_lang['lpn_diag_gpv_curve_order']='इन सामान्य प्रयोजन वाल्वों के हेड हानि कर्व पढ़े नहीं जा सकते: हर प्रवाह अपने पहले वाले से अधिक होना चाहिए, और एक बिंदु वाले कर्व में प्रवाह शून्य से ऊपर होना चाहिए:';
$ec_lang['lpn_gpv_one_point_note']='⚠ इन सामान्य प्रयोजन वाल्वों के हेड हानि कर्व में केवल एक बिंदु है, इसलिए उनकी हेड हानि को उस बिंदु से होकर प्रवाह के अनुपाती माना गया: {ids}';
$ec_lang['lpn_gis_title']='GIS सर्वर से पृष्ठभूमि परतें';
$ec_lang['lpn_gis_unlocatable']='पृष्ठभूमि परतों के लिए पृथ्वी पर स्थित प्रोजेक्ट चाहिए।';
$ec_lang['lpn_gis_kind']='सर्वर का प्रकार';
$ec_lang['lpn_gis_kind_xyz']='टाइल URL';
$ec_lang['lpn_gis_kind_wms']='WMS';
$ec_lang['lpn_gis_kind_arcgis']='ArcGIS REST (MapServer)';
$ec_lang['lpn_gis_url']='सर्वर का पता';
$ec_lang['lpn_gis_wms_layers']='WMS परत नाम (अल्पविराम से अलग)';
$ec_lang['lpn_gis_add']='परत जोड़ें';
$ec_lang['lpn_gis_menu']='परत जोड़ें…';
$ec_lang['lpn_gis_draw']='दिखाएँ';
$ec_lang['lpn_gis_opacity']='अपारदर्शिता';
$ec_lang['lpn_gis_note']='परत जोड़ने से स्क्रीन पर दिख रहा क्षेत्र और आपका IP पता आपके बताए सर्वर को भेजा जाता है। परत वाला प्रोजेक्ट खोलने पर वे फिर भेजे जाते हैं।';
$ec_lang['lpn_gis_err_address']='सर्वर का पता https:// से शुरू होना चाहिए।';
$ec_lang['lpn_gis_err_template']='टाइल URL में {z}, {x} और {y} होने चाहिए।';
$ec_lang['lpn_gis_err_layers']='कम से कम एक WMS परत नाम दर्ज करें।';
$ec_lang['lpn_gis_err_mapserver']='ArcGIS पता /MapServer पर समाप्त होना चाहिए।';
$ec_lang['lpn_gis_unreachable']='पहुँच से बाहर';
$ec_lang['lpn_gis_failed']='{host} ने मानचित्र चित्र नहीं लौटाया। उसकी परत नहीं बनाई गई।';
$ec_lang['lpn_screenshot_no_gis']='GIS सर्वर की एक पृष्ठभूमि परत शामिल नहीं की जा सकी।';
$ec_lang['lpn_export_holds_scenario']='इसमें केवल परिदृश्य {scenario} है।';
$ec_lang['lpn_export_holds_base']='इसमें केवल आधार परिदृश्य है।';
$ec_lang['lpn_geojson_results_other']='कोई परिणाम शामिल नहीं हैं, क्योंकि स्क्रीन पर के परिणाम परिदृश्य {scenario} के हैं।';
$ec_lang['lpn_survey_added_scenario']='नोड {scenario} में जोड़े गए। आधार में वे निष्क्रिय हैं।';
$ec_lang['lpn_pane_pasted_scenario']='ये मान परिदृश्य {scenario} में अपने मान हैं।';
$ec_lang['lpn_pane_pasted_overrides']='नए अपने मान ({n})।';
$ec_lang['lpn_run_of_scenario']='परिदृश्य {scenario} के परिणाम।';
$ec_lang['lpn_calib_scenario']='परिदृश्य {scenario} के परिणामों से तुलना की गई।';
$ec_lang['lpn_export_leaves_alternatives']='इस प्रोजेक्ट में संग्रहीत ऑल्टरनेटिव फ़ाइल में नहीं हैं।';
$ec_lang['lpn_export_confirm_title']='{format} निर्यात करें';
$ec_lang['lpn_noscn_lead']='इस प्रोजेक्ट में {n} परिदृश्य हैं, लेकिन {format} में परिदृश्य या ऑल्टरनेटिव नहीं होते।';
$ec_lang['lpn_noscn_fmt_inp']='EPANET फ़ाइल';
$ec_lang['lpn_noscn_fmt_geojson']='GeoJSON फ़ाइल';
$ec_lang['lpn_noscn_fmt_dxf']='DXF फ़ाइल';
$ec_lang['lpn_export_goes_scenario']='परिदृश्य "{scenario}" को एक अद्वितीय फ़ाइल नाम से निर्यात किया जा रहा है।';
$ec_lang['lpn_export_goes_base']='आधार परिदृश्य निर्यात किया जा रहा है।';
$ec_lang['lpn_export_receipt_heading']='{file} को {project} के {scenario} से निर्यात किया।';
$ec_lang['lpn_export_receipt_note']='यह निर्यात है, सहेजना नहीं: यह प्रोजेक्ट फ़ाइल से जुड़ा नहीं है।';
$ec_lang['lpn_dxf_exported_geo_tail']='इसके निर्देशांक {crs} में हैं, मीटर में, अक्षांश और देशांतर में नहीं।';
$ec_lang['lpn_field_auto_length']='स्वतः लंबाई';
$ec_lang['lpn_edit_pipetypes']='प्रकार संपादित करें…';
$ec_lang['lpn_edit_fittings']='फ़िटिंग संपादित करें…';
$ec_lang['lpn_edit_curves']='कर्व संपादित करें…';
$ec_lang['lpn_field_tank_level_short']='आरंभिक गहराई';
$ec_lang['lpn_field_tank_minlevel_short']='न्यूनतम गहराई';
$ec_lang['lpn_field_tank_maxlevel_short']='अधिकतम गहराई';
$ec_lang['lpn_field_active_short']='सक्रिय';
$ec_lang['lpn_field_cv_short']='चेक वाल्व';
$ec_lang['lpn_field_km_short_tip']='स्थानीय हानि गुणांक, k: पाइप के साथ फ़िटिंग और मोड़ों में खोया हेड, वेग हेड के गुणज के रूप में।';
$ec_lang['lpn_field_km_fittings_tip']='स्थानीय हानि गुणांक, k: ऊपर चुनी गई फ़िटिंग सूची के गुणांकों का योग। मान टाइप करने के लिए "कोई फ़िटिंग सूची नहीं चुनी" चुनें।';
$ec_lang['lpn_field_valve_km_short_tip']='स्थानीय हानि गुणांक, k: वाल्व पूरी तरह खुला होने पर वाल्व की बनावट से होने वाली हानि, वेग हेड के गुणज के रूप में, वाल्व सेटिंग से होने वाली किसी भी हानि के अतिरिक्त। इसे अनदेखा करने के लिए 0 का उपयोग करें।';
$ec_lang['lpn_reaction_bulk_pipe_tip']='बल्क अभिक्रिया गुणांक: इस पाइप में पानी के भीतर अभिक्रिया की दर (देखें EPANET सहायता)। ऋणात्मक संख्या रसायन को घटाती है और धनात्मक संख्या बढ़ाती है। खाली का अर्थ है सेटिंग्स, गणना, जल गुणवत्ता में पूरे नेटवर्क के लिए सेट गुणांक का उपयोग करें।';
$ec_lang['lpn_reaction_wall_pipe_tip']='दीवार अभिक्रिया गुणांक: इस पाइप की दीवार पर अभिक्रिया की दर (देखें EPANET सहायता)। ऋणात्मक संख्या रसायन को घटाती है। खाली का अर्थ है सेटिंग्स, गणना, जल गुणवत्ता में पूरे नेटवर्क के लिए सेट गुणांक का उपयोग करें।';
$ec_lang['lpn_reaction_tank_short_tip']='अभिक्रिया गुणांक: इस टैंक में रखे पानी में अभिक्रिया की दर, 1/दिन में। ऋणात्मक संख्या रसायन को घटाती है और धनात्मक संख्या बढ़ाती है। खाली का अर्थ है सेटिंग्स, गणना, जल गुणवत्ता में पूरे नेटवर्क के लिए सेट बल्क अभिक्रिया गुणांक का उपयोग करें।';
$ec_lang['lpn_field_tank_level_short_tip']='आरंभिक गहराई: रन की शुरुआत में टैंक में पानी की गहराई, टैंक की तली से ऊपर की ओर नापी गई।';
$ec_lang['lpn_field_tank_minlevel_short_tip']='न्यूनतम गहराई: टैंक में पानी की सबसे कम अनुमत गहराई, टैंक की तली से ऊपर की ओर नापी गई।';
$ec_lang['lpn_field_tank_maxlevel_short_tip']='अधिकतम गहराई: टैंक में पानी की सबसे अधिक अनुमत गहराई, टैंक की तली से ऊपर की ओर नापी गई।';
$ec_lang['lpn_field_auto_length_tip']='स्वतः लंबाई: टिक होने पर, लंबाई ढाल के साथ मापी जाती है: खींची गई रेखा के साथ, दोनों सिरों के स्तरों के बीच चढ़ाव या उतार सहित, और नोड हिलाने या सिरे का स्तर बदलने पर ड्राइंग के साथ बदलती है। अपनी लंबाई टाइप करने के लिए बॉक्स को साफ़ करें।';
$ec_lang['u_millifeet']='मिलीफ़ीट';
$ec_lang['lpn_pane_paste_text_no_words']='पंक्ति {row}: एक नए टेक्स्ट को अपने शब्द चाहिए।';
$ec_lang['lpn_field_tank_minvol']='न्यूनतम आयतन';
$ec_lang['lpn_field_tank_minvol_tip']='टैंक में उसकी न्यूनतम गहराई पर पानी का आयतन, आयतन की इकाई में, ढलान वाले या वक्र तल के टैंक के लिए; 0 होने पर टैंक व्यास और न्यूनतम गहराई का उपयोग होता है, और आयतन कर्व इसे अधिभावी कर देता है।';
$ec_lang['lpn_field_tank_overflow']='ओवरफ़्लो हो सकता है';
$ec_lang['lpn_field_tank_overflow_tip']='भरा हुआ टैंक जो पानी रोक नहीं सकता उसे बह जाने देने के लिए हाँ चुनें, ताकि उसमें आने वाला पाइप खुला रहे। भरे टैंक में आने वाले पाइप को बंद करने के लिए नहीं चुनें। इस सेटिंग का उपयोग केवल विस्तारित अवधि सिमुलेशन करता है।';
$ec_lang['lpn_popup_boxtitle_of']='गुण: {asset}';
$ec_lang['lpn_ovm_push_ask']='इस अपने मान को ऊपर {target} में ले जाएँ?';
$ec_lang['lpn_ovm_push_others']=' इसे इनहेरिट करने वाले {n} परिदृश्य बदल जाएँगे।';
$ec_lang['lpn_ovm_push_ask_cur']='इस अपने मान को ऊपर ले जाएँ? {target} में वर्तमान मान: {old}।';
$ec_lang['lpn_ovm_push_tip']='इस अपने मान को ऊपर ले जाएँ';
$ec_lang['lpn_export_table_scn_keeps']='सभी चुनने पर फ़ाइल में हर परिदृश्य के लिए एक शीट होती है। पैरेंट परिदृश्य, ऑल्टरनेटिव और इनहेरिटेंस फ़ाइल में नहीं होते।';
$ec_lang['lpn_contour_follows']='प्रोजेक्ट की “{link}” सेटिंग्स का उपयोग करता है।';
$ec_lang['lpn_contour_none_note']='प्लॉट करने के लिए कुछ नहीं: “नोड रंग” “कोई रंग नहीं” पर सेट है।';
$ec_lang['lpn_file_export_item_wtg']='.wtg फ़ाइल…';
$ec_lang['lpn_file_export_wtg_tip']='इस नेटवर्क को .wtg प्रोजेक्ट के रूप में डाउनलोड करें: एक .wtg फ़ाइल और उसका .wtg.sqlite डेटाबेस, एक साथ एक .zip में।';
$ec_lang['lpn_wtg_export_lost_lead']='यह निर्यात अभी निम्नलिखित नहीं लिखता:';
$ec_lang['lpn_wtg_export_lost_quality']='जल गुणवत्ता: विश्लेषण, अभिक्रियाएँ, स्रोत और टैंक मिश्रण।';
$ec_lang['lpn_wtg_export_lost_energy_price']='ऊर्जा कीमत पैटर्न जिसे प्रोजेक्ट परिभाषित नहीं करता।';
$ec_lang['lpn_wtg_export_lost_rules']='नियम-आधारित नियंत्रण जो नहीं लिखे गए (नियम {ids})।';
$ec_lang['lpn_wtg_export_lost_controls_pressure']='जंक्शन दाब या किसी अन्य शर्त पर आधारित नियंत्रण (लिंक {ids})। हर एक को उन निश्चित घड़ी-समयों के रूप में लिखा जाता है जिन पर EPANET रन ने लिंक खोला या बंद किया।';
$ec_lang['lpn_wtg_export_lost_tank_mixing']='टैंक मिश्रण मॉडल (टैंक {ids})। टैंक पूर्ण मिश्रित लिखे जाते हैं।';
$ec_lang['lpn_wtg_export_lost_positions']='मानचित्र की वास्तविक स्थितियाँ। तत्व एक ही पैमाने पर फ़ीट में रखे जाते हैं, इसलिए ड्राइंग का आकार बना रहता है पर उसका स्थान नहीं।';
$ec_lang['lpn_wtg_export_lost_demand_multiplier']='माँग गुणक {value}, एक सेटिंग के रूप में। हर माँग उससे पहले ही गुणा करके लिखी जाती है।';
$ec_lang['lpn_wtg_export_lost_demand_model']='माँग मॉडल {value} (दाब-आधारित विश्लेषण)। यह नहीं लिखा जाता, इसलिए रन माँगों को जैसी बताई गई हैं वैसी ही उपयोग करता है।';
$ec_lang['lpn_wtg_export_lost_texts']='मानचित्र पर टेक्स्ट।';
$ec_lang['lpn_wtg_export_lost_backdrop']='पृष्ठभूमि चित्र।';
$ec_lang['lpn_wtg_export_t_layout']='निर्यात टेम्पलेट उन फ़ाइलों की संरचना से मेल नहीं खाता जो यह निर्यात लिखता है।';
$ec_lang['lpn_wtg_export_t_gpv_curve']='वाल्व {id} के लिए इस प्रोजेक्ट में कोई हेड हानि कर्व नहीं है।';
$ec_lang['lpn_wtg_export_t_vol_range']='टैंक {id} का आयतन कर्व टैंक की जल गहराई की पूरी सीमा को नहीं ढकता।';
$ec_lang['lpn_wtg_export_t_head_pattern']='जलाशय {id} एक ऐसा हेड पैटर्न बताता है जो इस प्रोजेक्ट में परिभाषित नहीं है।';
$ec_lang['lpn_wtg_export_t_vol_missing']='टैंक {id} एक ऐसा आयतन कर्व बताता है जो इस प्रोजेक्ट में परिभाषित नहीं है।';
$ec_lang['lpn_wtg_export_t_asset_kind']='तत्व {id} ऐसे प्रकार का है जिसे यह निर्यात नहीं लिखता।';
$ec_lang['lpn_wtg_export_t_offline']='निर्यात को पहली बार इस साइट से कनेक्शन चाहिए, ताकि वह टेम्पलेट, डेटाबेस इंजन और EPANET इंजन लोड कर सके। कनेक्शन जाँचें और फिर प्रयास करें।';
$ec_lang['lpn_wtg_export_t_integrity']='लिखे जाने के बाद फ़ाइलें अखंडता जाँच में विफल रहीं, इसलिए उन्हें डाउनलोड के लिए नहीं दिया गया।';
$ec_lang['lpn_wtg_export_no_empty']='इस प्रोजेक्ट में कोई नोड नहीं है, इसलिए निर्यात करने के लिए कुछ नहीं है।';
$ec_lang['lpn_wtg_export_no_units']='यह नेटवर्क नहीं लिखा जा सकता: इसकी प्रवाह इकाई {unit} है, और केवल gpm लिखी जाती है।';
$ec_lang['lpn_wtg_export_no_headloss']='यह नेटवर्क नहीं लिखा जा सकता: केवल हेज़न-विलियम्स हेड हानि सूत्र लिखा जाता है, और यह प्रोजेक्ट {method} उपयोग करता है।';
$ec_lang['lpn_wtg_export_no_pump_curve']='यह नेटवर्क नहीं लिखा जा सकता: पंप {ids} के पास तीन-बिंदु या एक-बिंदु हेड कर्व नहीं है। पावर पंप, या किसी अन्य संख्या के बिंदुओं वाला हेड कर्व, नहीं लिखा जाता।';
$ec_lang['lpn_wtg_export_refused']='इस प्रोजेक्ट को .wtg प्रोजेक्ट के रूप में नहीं लिखा जा सकता: {detail}';
$ec_lang['lpn_wtg_export_working']='.wtg प्रोजेक्ट लिखा जा रहा है…';
$ec_lang['lpn_wtg_export_failed']='.wtg प्रोजेक्ट नहीं लिखा गया: {detail}';
$ec_lang['lpn_wtg_export_exported']='{zip} निर्यात हुआ, जिसमें {wtg} और {sqlite} हैं।';
$ec_lang['lpn_wtg_export_extract']='.zip फ़ाइल को एक फ़ोल्डर में अनज़िप करें, फिर .wtg फ़ाइल खोलें।';
$ec_lang['lpn_wtg_export_left_out']='नहीं लिखा गया: {items}';
$ec_lang['lpn_inp_drop_dup_pattern']='ये पैटर्न ID इस फ़ाइल में एक से अधिक जगह परिभाषित हैं। EPANET बाद के गुणकों को पहले में जोड़ देता है, इसलिए हर एक एक ही पैटर्न है, और यह पृष्ठ उसे उसी तरह पढ़ता है। हर प्रविष्टि वे पंक्तियाँ बताती है जहाँ उसके गुणक शुरू होते हैं।';
$ec_lang['lpn_inp_drop_dup_curve']='ये कर्व ID इस फ़ाइल में एक से अधिक जगह परिभाषित हैं। EPANET बाद के बिंदुओं को पहले में जोड़ देता है, इसलिए हर एक एक ही कर्व है, और यह पृष्ठ उसे उसी तरह पढ़ता है। हर प्रविष्टि वे पंक्तियाँ बताती है जहाँ उसके बिंदु शुरू होते हैं।';
$ec_lang['lpn_inp_dup_pattern_entry']='पैटर्न {id} (पंक्तियाँ {lines})';
$ec_lang['lpn_inp_dup_curve_entry']='कर्व {id} (पंक्तियाँ {lines})';
$ec_lang['lpn_inp_dup_and']=' और ';
$ec_lang['lpn_inp_dup_comma']=', ';
$ec_lang['lpn_inp_drop_control_comments']='नियंत्रण पंक्तियों के अंत की ये टिप्पणियाँ आयात नहीं की गईं, क्योंकि वे नियंत्रण आयात नहीं किए गए थे। जो भी नियंत्रण आयात हो सकता था, वह आयात हुआ।';
$ec_lang['lpn_inp_drop_quality_options']='इस फ़ाइल में EPANET जल गुणवत्ता विकल्प हैं: Quality विकल्प, जो जल गुणवत्ता विश्लेषण का प्रकार बताता है, और रसायन से जुड़ी दो सेटिंग्स, विसरणशीलता और गुणवत्ता सहनशीलता। तीनों रखी और उपयोग की जाती हैं। जल आयु, स्रोत अनुरेखण और रसायन विश्लेषण, हर एक की यहाँ गणना होती है, और रसायन विश्लेषण की गणना होने पर दोनों रसायन सेटिंग्स का उपयोग होता है। EPANET फ़ाइल सहेजने पर इन सबको वापस लिखा जाता है।';
$ec_lang['lpn_inpalt_lead']='यह फ़ाइल नीचे की श्रेणियों में मान बदलती है। हर श्रेणी के लिए वह ऑल्टरनेटिव चुनें जो उसके मान प्राप्त करेगा।';
$ec_lang['lpn_inpalt_base_note']='हर परिदृश्य आधार ऑल्टरनेटिव को इनहेरिट करता है, इसलिए उसे चुनने से हर परिदृश्य के मान बदल जाते हैं।';
$ec_lang['lpn_inpalt_heading']='{category} के लिए ऑल्टरनेटिव';
$ec_lang['lpn_inpalt_own']='{scenario} का अपना ऑल्टरनेटिव';
$ec_lang['lpn_inpalt_shared']='{alternative}, जिसका उपयोग {scenarios} भी करते हैं';
$ec_lang['lpn_inpalt_more']='और अन्य ({n})';
$ec_lang['lpn_inpalt_new']='एक नया ऑल्टरनेटिव, {parent} का चाइल्ड';
$ec_lang['lpn_inpalt_name']='नए ऑल्टरनेटिव का नाम';
$ec_lang['lpn_inpalt_base']='आधार ऑल्टरनेटिव';
$ec_lang['lpn_inpalt_receipt']='जिन ऑल्टरनेटिव को मान मिले: {list}';
$ec_lang['lpn_inpalt_cancelled']='कुछ नहीं बदला गया।';
$ec_lang['lpn_settings_row_contour_show']='कंटूर प्लॉट दिखाएँ';
$ec_lang['lpn_settings_viscosity']='श्यानता';
$ec_lang['lpn_settings_viscosity_tip']='EPANET 0.001 से ऊपर के मान को 20 डिग्री सेल्सियस पर पानी की श्यानता के अनुपात के रूप में पढ़ता है, और 0.001 या उससे कम के मान को स्वयं शुद्धगतिक श्यानता के रूप में, US प्रवाह इकाइयों के लिए ft²/s में और SI प्रवाह इकाइयों के लिए m²/s में। यह केवल डार्सी-वाइसबाख विधि में उत्तर बदलता है।';
$ec_lang['lpn_settings_color_node_field_tip']='नोड रंग इसी गुण से तय करता है। कंटूर प्लॉट भी इसी गुण का उपयोग करता है।';
$ec_lang['lpn_settings_color_ramp_node_tip']='नोडों, कंटूर प्लॉट और उसकी लेजेंड के रंग तय करता है।';
$ec_lang['lpn_time_epanet_fallback']='EPANET सॉल्वर लोड नहीं हो सका, इसलिए बिल्ट-इन सॉल्वर ने इस नेटवर्क को चलाया।';
$ec_lang['lpn_time_epanet_fallback_why']='बिल्ट-इन सॉल्वर ने इस नेटवर्क को चलाया, क्योंकि EPANET सॉल्वर का उपयोग नहीं हो सका। {reason}';
$ec_lang['lpn_settings_solver']='सॉल्वर';
$ec_lang['lpn_quality_diffusivity']='विसरणशीलता';
$ec_lang['lpn_quality_diffusivity_tip']='EPANET 0.0001 से ऊपर के मान को पानी में क्लोरीन की विसरणशीलता के अनुपात के रूप में पढ़ता है, और 0.0001 या उससे कम के मान को स्वयं विसरणशीलता के रूप में, US प्रवाह इकाइयों के लिए ft²/s में और SI प्रवाह इकाइयों के लिए m²/s में। खाली छोड़ने पर EPANET का डिफ़ॉल्ट 1.0 उपयोग होता है।';
$ec_lang['lpn_library_import_comments']='आयात की गई मदों के साथ कॉपी की गई टिप्पणी पंक्तियाँ: {n}';
$ec_lang['lpn_library_import_comments_left']='छोड़ी गई टिप्पणी पंक्तियाँ, क्योंकि हर एक के नीचे की मद छोड़ दी गई, या उनके बाद कुछ नहीं है: {n}';
$ec_lang['lpn_inp_export_flat_label_semicolon']='इस प्रोजेक्ट के टेक्स्ट ({n}) में अर्धविराम है, और EPANET किसी टेक्स्ट को उसके पहले अर्धविराम पर काट देता है। हर एक फ़ाइल में पूरा लिखा जाता है, और EPANET केवल अर्धविराम से पहले का भाग पढ़ेगा।';
$ec_lang['lpn_library_comment_add']='टिप्पणी जोड़ें';
$ec_lang['lpn_library_comment']='टिप्पणी';
$ec_lang['lpn_library_move_top']='सबसे ऊपर ले जाएँ';
$ec_lang['lpn_library_move_bottom']='सबसे नीचे ले जाएँ';
$ec_lang['lpn_library_move_group']='चुनी हुई मद को ले जाएँ';
$ec_lang['lpn_library_move_tip']='चुनी हुई मद को ले जाता है। किसी मद को चुनने के लिए उस पर क्लिक करें। क्रम प्रोजेक्ट के साथ सहेजा जाता है।';
$ec_lang['lpn_library_move_tip_controls']='जब दो नियंत्रण एक ही समय में एक ही लिंक को बदलते हैं, तो सूची के नीचे के पास वाला नियंत्रण लागू होता है।';
$ec_lang['lpn_library_move_tip_rules']='जब दो नियम एक ही लिंक पर परस्पर विरोधी कार्रवाइयाँ माँगते हैं, तो बड़ी PRIORITY संख्या वाला नियम लागू होता है, और बराबर PRIORITY पर सूची के ऊपर के पास वाला नियम लागू होता है।';
$ec_lang['lpn_library_move_tip_none']='क्रम किसी रन को नहीं बदलता।';
$ec_lang['lpn_guide_lib_order_none']='पैटर्न, कर्व, पाइप प्रकार और फ़िटिंग सूचियों का क्रम कभी किसी रन को नहीं बदलता।';
$ec_lang['lpn_engine_native_used']='बिल्ट-इन सॉल्वर से हल किया गया।';
$ec_lang['lpn_engine_epanet_used']='EPANET सॉल्वर से हल किया गया।';
$ec_lang['lpn_diag_rules_refused']='EPANET इन नियमों को स्वीकार नहीं करता। हर एक में एक खंड उस तत्व के लिए मान्य नहीं है जिसका वह उल्लेख करता है, या ऐसा मान देता है जिसे पढ़ा नहीं जा सकता। इन्हें सुधारें या हटाएँ:';
$ec_lang['lpn_diag_control_refused']='EPANET इन लिंकों के नियंत्रणों को स्वीकार नहीं करता, क्योंकि कोई नियंत्रण चेक वाल्व पर काम नहीं कर सकता, कोई संख्यात्मक सेटिंग सामान्य प्रयोजन वाल्व को नियंत्रित नहीं कर सकती, और पाइप या पंप की सेटिंग ऋणात्मक नहीं हो सकती। इन पर लगे नियंत्रणों को सुधारें या हटाएँ:';
$ec_lang['lpn_diag_rule_step_refused']='नियमों के लिए कम से कम 10 सेकंड का हाइड्रॉलिक समय चरण चाहिए। EPANET नियमों का मूल्यांकन हाइड्रॉलिक समय चरण के दसवें भाग पर, पूरे सेकंड में करता है, और 0 आने पर रन नहीं हो सकता। हाइड्रॉलिक समय चरण बढ़ाएँ या नियम हटाएँ।';
$ec_lang['lpn_diag_speed_pattern_refused']='ये पंप ऐसा गति पैटर्न उपयोग करते हैं जो मौजूद नहीं है या जिसमें ऋणात्मक मान है। गति पैटर्न मौजूद होना चाहिए और उसके मान 0 या उससे अधिक होने चाहिए:';
$ec_lang['lpn_diag_tank_curve_refused']='इन टैंकों के आयतन कर्व का उपयोग नहीं हो सकता। कर्व में कम से कम दो बिंदु चाहिए, हर स्तर अपने पहले वाले से अधिक, और एक ऐसी सीमा जो टैंक के न्यूनतम स्तर से अधिकतम स्तर तक पहुँचे:';
$ec_lang['lpn_diag_tank_levels_refused']='इन टैंकों का प्रारंभिक स्तर न्यूनतम स्तर और अधिकतम स्तर के बीच नहीं है:';
$ec_lang['lpn_diag_quality_refused']='EPANET इस जल गुणवत्ता इनपुट को स्वीकार नहीं करता: ऐसा स्रोत प्रकार, स्रोत पैटर्न या मिश्रण मॉडल जो मौजूद नहीं है, 0 सेकंड का गुणवत्ता समय चरण (10 सेकंड से कम का हाइड्रॉलिक समय चरण जिसके साथ कोई गुणवत्ता समय चरण नहीं बताया गया), या ऐसी EPANET-MSX फ़ाइल जो पढ़ी नहीं जा सकती। इन्हें सुधारें:';
$ec_lang['lpn_diag_energy_refused']='EPANET इस ऊर्जा इनपुट को स्वीकार नहीं करता: ऋणात्मक कीमत या माँग शुल्क, 0 या उससे कम की दक्षता, ऐसा कीमत पैटर्न जो मौजूद नहीं है, या ऐसा दक्षता कर्व जिसके प्रवाह बढ़ते नहीं। इन्हें सुधारें:';
$ec_lang['lpn_diag_builtin_stopped']='बिल्ट-इन सॉल्वर रुक गया, इसलिए रन का कोई परिणाम नहीं है। इस नेटवर्क को EPANET सॉल्वर से चलाने के लिए सेटिंग्स, गणना, सॉल्वर में सेटिंग बदलें।';
$ec_lang['lpn_diag_builtin_stopped_at']='बिल्ट-इन सॉल्वर {time} पर रुक गया, इसलिए रन का कोई परिणाम नहीं है। इस नेटवर्क को EPANET सॉल्वर से चलाने के लिए सेटिंग्स में गणना, सॉल्वर के अंतर्गत सेटिंग बदलें।';
$ec_lang['lpn_diag_builtin_error']='बिल्ट-इन सॉल्वर में त्रुटि हुई: {message}';
$ec_lang['lpn_velocity_warn']='⚠ पाइप {id} का वेग {time} पर {velocity} है, सीमा से ऊपर।';
$ec_lang['lpn_velocity_warn_steady']='⚠ पाइप {id} का वेग {velocity} है।';
$ec_lang['lpn_velocity_warn_more']='⚠ {limit} से ऊपर अन्य पाइप: {n}।';
$ec_lang['lpn_settings_velocity_limit']='वेग चेतावनी सीमा';
$ec_lang['lpn_settings_velocity_limit_tip']='वह वेग जिससे ऊपर होने पर रन सबसे अधिक वेग वाले पाइप की रिपोर्ट देता है, और यह भी बताता है कि कितने अन्य पाइप उसे पार करते हैं। खाली छोड़ने पर डिफ़ॉल्ट उपयोग होता है। शून्य चेतावनी बंद कर देता है।';
$ec_lang['lpn_diag_pda_pressure_gap']='EPANET इन दाब-आधारित माँग सीमाओं को स्वीकार नहीं करता: आवश्यक दाब न्यूनतम दाब से कम से कम {limit} अधिक होना चाहिए।';
$ec_lang['u_gal']='gal';
$ec_lang['u_mgal']='MG';
$ec_lang['u_l']='L';
$ec_lang['u_megaliter']='ML';
$ec_lang['lpn_tool_add_virtual']='आभासी पाइप';
$ec_lang['lpn_tool_add_pumpplus']='पंप+';
$ec_lang['lpn_tool_add_pumpplus_tip']='एक ही बिंदु पर पंप, उसका ऊर्ध्वप्रवाह नोड और उसका अनुप्रवाह नोड जोड़ें। मानचित्र पर कोई बिंदु निर्दिष्ट करें, या किसी पाइप को निर्दिष्ट करें ताकि वह बँट जाए और पंप विभाजन स्थल पर लग जाए।';
$ec_lang['lpn_mode_add_pumpplus']='मोड: पंप+ जोड़ें। पंप को उसके ऊर्ध्वप्रवाह और अनुप्रवाह नोड सहित जोड़ने के लिए मानचित्र पर कोई बिंदु निर्दिष्ट करें, या किसी पाइप को निर्दिष्ट करें ताकि वह बँट जाए और पंप विभाजन स्थल पर लग जाए। रुकने के लिए Escape दबाएँ या चुनें मोड पर स्विच करें।';
$ec_lang['lpn_tool_add_valveplus']='वाल्व+';
$ec_lang['lpn_tool_add_valveplus_tip']='एक ही बिंदु पर वाल्व, उसका ऊर्ध्वप्रवाह नोड और उसका अनुप्रवाह नोड जोड़ें। मानचित्र पर कोई बिंदु निर्दिष्ट करें, या किसी पाइप को निर्दिष्ट करें ताकि वह बँट जाए और वाल्व विभाजन स्थल पर लग जाए।';
$ec_lang['lpn_mode_add_valveplus']='मोड: वाल्व+ जोड़ें। वाल्व को उसके ऊर्ध्वप्रवाह और अनुप्रवाह नोड सहित जोड़ने के लिए मानचित्र पर कोई बिंदु निर्दिष्ट करें, या किसी पाइप को निर्दिष्ट करें ताकि वह बँट जाए और वाल्व विभाजन स्थल पर लग जाए। रुकने के लिए Escape दबाएँ या चुनें मोड पर स्विच करें।';
$ec_lang['lpn_tool_add_well']='कुआँ';
$ec_lang['lpn_tool_add_well_tip']='एक ही बिंदु पर कुआँ जोड़ें: उसका भूजल जलाशय, ड्रॉडाउन वाल्व, पंप नोड, पंप और निकास नोड। मानचित्र पर कोई बिंदु निर्दिष्ट करें, या किसी पाइप को निर्दिष्ट करें ताकि वह बँट जाए और कुआँ विभाजन स्थल पर लग जाए। कुएँ का विवरण और टैग उसके निकास नोड के होते हैं, यानी उस जंक्शन के जिसकी ID कुएँ की ID के समान है।';
$ec_lang['lpn_mode_add_well']='मोड: कुआँ जोड़ें। कुएँ को उसके भूजल जलाशय, ड्रॉडाउन वाल्व, पंप नोड, पंप और निकास नोड सहित जोड़ने के लिए मानचित्र पर कोई बिंदु निर्दिष्ट करें, या किसी पाइप को निर्दिष्ट करें ताकि वह बँट जाए और कुआँ विभाजन स्थल पर लग जाए। रुकने के लिए Escape दबाएँ या चुनें मोड पर स्विच करें।';
$ec_lang['lpn_tool_add_welltank']='टैंक सहित कुआँ';
$ec_lang['lpn_tool_add_welltank_tip']='टैंक सहित कुआँ जोड़ें: एक कुआँ, एक टी और एक टैंक, हर एक आपके निर्दिष्ट बिंदु पर, पाइपों से जुड़े हुए। कुएँ का पंप टैंक के स्तर से नियंत्रित किया जा सकता है। पहले कुआँ निर्दिष्ट करें, मानचित्र पर या किसी पाइप पर जिसे बाँटना हो, फिर टी, फिर टैंक। कुएँ का विवरण और टैग उसके निकास नोड के होते हैं, यानी उस जंक्शन के जिसकी ID कुएँ की ID के समान है।';
$ec_lang['lpn_mode_add_welltank']='मोड: टैंक सहित कुआँ जोड़ें। कुएँ के लिए मानचित्र पर कोई बिंदु निर्दिष्ट करें, या किसी पाइप को निर्दिष्ट करें ताकि वह बँट जाए और कुआँ विभाजन स्थल पर लग जाए। फिर टी और टैंक निर्दिष्ट करें। रुकने के लिए Escape दबाएँ या चुनें मोड पर स्विच करें।';
$ec_lang['lpn_tool_add_welltankp']='दाब टैंक सहित कुआँ';
$ec_lang['lpn_tool_add_welltankp_tip']='दाब टैंक सहित कुआँ जोड़ें: एक कुआँ, एक टी और एक ब्लैडर टैंक, हर एक आपके निर्दिष्ट बिंदु पर, पाइपों से जुड़े हुए। टैंक कुएँ के स्तर पर ज़मीन पर खड़ा होता है। पंप चालू और पंप बंद दाब, खाली दाब और टैंक का आयतन दें। कुआँ बॉयल के नियम से टैंक का आयतन कर्व बनाता है, और पंप के नियंत्रण दाबों से बनते हैं।';
$ec_lang['lpn_mode_add_welltankp']='मोड: दाब टैंक सहित कुआँ जोड़ें। कुएँ के लिए मानचित्र पर कोई बिंदु निर्दिष्ट करें, या किसी पाइप को निर्दिष्ट करें ताकि वह बँट जाए और कुआँ विभाजन स्थल पर लग जाए। फिर टी और टैंक निर्दिष्ट करें। रुकने के लिए Escape दबाएँ या चुनें मोड पर स्विच करें।';
$ec_lang['lpn_welltankp_tank_prompt']='अब दाब टैंक निर्दिष्ट करें: मानचित्र पर एक बिंदु। कुएँ और उसकी टी पर रुकने के लिए Escape दबाएँ।';
$ec_lang['lpn_welltankp_tank_refused']='दाब टैंक नया बनाया जाता है। मानचित्र पर कोई बिंदु निर्दिष्ट करें, कोई मौजूदा टैंक नहीं।';
$ec_lang['lpn_welltank_tee_prompt']='अब टी निर्दिष्ट करें: कोई जंक्शन, किसी पाइप पर कोई बिंदु, या कुएँ का अपना बिंदु। केवल कुएँ पर रुकने के लिए Escape दबाएँ।';
$ec_lang['lpn_welltank_tank_prompt']='अब टैंक निर्दिष्ट करें: कोई टैंक या मानचित्र पर कोई बिंदु। कुएँ और उसकी टी पर रुकने के लिए Escape दबाएँ।';
$ec_lang['lpn_welltank_tee_refused']='टी ऐसा जंक्शन होना चाहिए जो किसी अन्य असेंबली का भाग न हो। टी फिर से निर्दिष्ट करें।';
$ec_lang['lpn_welltank_tank_refused']='टैंक ऐसा टैंक होना चाहिए जो किसी अन्य असेंबली का भाग न हो। टैंक फिर से निर्दिष्ट करें।';
$ec_lang['lpn_field_well_static']='स्थैतिक जल-स्तर की ऊँचाई';
$ec_lang['lpn_field_well_static_tip']='स्थैतिक जल-स्तर की ऊँचाई, यानी पंप बंद होने पर भूजल की सतह। भूजल जलाशय और पंप नोड इसी ऊँचाई पर होते हैं।';
$ec_lang['lpn_well_identity_tip']='कुएँ का विवरण और टैग उसके निकास नोड के होते हैं, यानी उस जंक्शन के जिसकी ID कुएँ की ID के समान है।';
$ec_lang['lpn_well_drawdown_valve']='ड्रॉडाउन वाल्व';
$ec_lang['lpn_well_drawdown_curve']='ड्रॉडाउन कर्व';
$ec_lang['lpn_well_drawdown_curve_tip']='लाइब्रेरी बॉक्स का वह कर्व जो हर पंपिंग दर पर स्थैतिक जल-स्तर की ऊँचाई से नीचे ड्रॉडाउन देता है। यह हेड हानि कर्व है और इसमें बिंदु 0, 0 शामिल है।';
$ec_lang['lpn_well_pump_curve_tip']='लाइब्रेरी बॉक्स का वह कर्व जो हर प्रवाह पर पंप द्वारा जोड़ा गया हेड देता है, जो पंपिंग स्तर से गिना जाता है (स्थैतिक जल-स्तर की ऊँचाई में से ड्रॉडाउन घटाने पर)। कई पंप एक ही कर्व का उपयोग कर सकते हैं, और वहाँ उसे बदलने से वे सब बदल जाते हैं।';
$ec_lang['lpn_assembly_explode_well_tip']='इसे इसके जलाशय, ड्रॉडाउन वाल्व, वाल्व/पंप नोड, पंप और निकास नोड में अलग करें, जो नेटवर्क में सामान्य तत्वों के रूप में बने रहते हैं।';
$ec_lang['lpn_assembly_explode_welltank_tip']='इसे इसके जलाशय, ड्रॉडाउन वाल्व, वाल्व/पंप नोड, पंप, टी/कनेक्ट नोड, आभासी पाइप और टैंक में अलग करें, जो नेटवर्क में सामान्य तत्वों के रूप में बने रहते हैं।';
$ec_lang['lpn_tool_cycle_to']='{forms} पर जाने के लिए फिर से दबाएँ।';
$ec_lang['lpn_assembly_up_head']='ऊर्ध्वप्रवाह हेड';
$ec_lang['lpn_assembly_down_head']='अनुप्रवाह हेड';
$ec_lang['lpn_assembly_explode']='अलग करें';
$ec_lang['lpn_assembly_explode_tip']='इसे इसके दो नोड और इसके पंप में अलग करें, जो नेटवर्क में सामान्य तत्वों के रूप में बने रहते हैं।';
$ec_lang['lpn_assembly_explode_valve_tip']='इसे इसके दो नोड और इसके वाल्व में अलग करें, जो नेटवर्क में सामान्य तत्वों के रूप में बने रहते हैं।';
$ec_lang['lpn_tool_add_virtual_tip']='दो नोड को आभासी पाइप से जोड़ें, जिसकी कोई लंबाई, आयतन, वेग या हेड हानि नहीं होती। पहले प्रारंभ नोड, फिर अंत नोड चुनें।';
$ec_lang['lpn_mode_add_virtual']='मोड: आभासी पाइप जोड़ें। दो नोड को ऐसे पाइप से जोड़ने के लिए, जिसकी कोई लंबाई, आयतन, वेग या हेड हानि नहीं होती, पहले प्रारंभ नोड, फिर अंत नोड चुनें। रेखा को मोड़ने के लिए बीच में खुली जगह में बिंदु निर्दिष्ट करें, या फिर से शुरू करने के लिए Escape दबाएँ। तत्वों, लेबल और टेक्स्ट को बदलने या ले जाने के लिए चुनें मोड पर स्विच करें।';
$ec_lang['lpn_field_virtual_tip']='आभासी पाइप की लंबाई, आयतन, यात्रा समय, वेग और हेड हानि शून्य होती है। नीचे का व्यास, खुरदरापन, स्थानीय हानि और लंबाई उपयोग नहीं की जातीं। इसे साफ़ करने पर यह फिर सामान्य पाइप बन जाता है।';
$ec_lang['lpn_field_virtual_length0']='आभासी पाइप (लंबाई = 0)';
$ec_lang['lpn_pane_pasted_by_id']='अद्यतन की गई पंक्तियाँ ({updated})। नेटवर्क में जोड़ी गई पंक्तियाँ ({created})।';
$ec_lang['lpn_pane_pasted_by_id_skipped']='अद्यतन की गई पंक्तियाँ ({updated})। नेटवर्क में जोड़ी गई पंक्तियाँ ({created})। न बदले गए सेल ({skipped})।';
$ec_lang['lpn_pane_paste_mix']='इस पेस्ट में पंक्तियाँ ({n})। जिन पंक्तियों की ID तालिका में पहले से है ({old}): पेस्ट उन पंक्तियों के मान बदल देगा। नई ID वाली पंक्तियाँ ({new}): पेस्ट उन्हें तालिका के नीचे जोड़ देगा। दोनों करने के लिए पेस्ट पर क्लिक करें। कुछ न बदलने के लिए रद्द करें पर क्लिक करें।';
$ec_lang['lpn_pane_paste_cols_past']='तालिका के अंत से आगे के कॉलम ({n}) पेस्ट नहीं किए गए।';
$ec_lang['lpn_pane_paste_rows_past']='तालिका के अंत से आगे की पंक्तियाँ ({n}) पेस्ट नहीं की गईं।';
$ec_lang['lpn_field_dem_follow']='DEM का अनुसरण करें';
$ec_lang['lpn_field_dem_follow_tip']='चुने होने पर, नोड रखे या ले जाए जाने पर और हर बार प्रोजेक्ट खोले जाने पर भूमि की ऊँचाई Mapbox DEM से अद्यतन की जाती है। ऊँचाई टाइप करने पर DEM का अनुसरण करें का चयन हट जाता है।';
$ec_lang['lpn_field_tank_initvol']='आरंभिक आयतन';
$ec_lang['lpn_popup_pressure_tank']='दाब टैंक {id}';
$ec_lang['lpn_guide_lib_cset_term']='नियंत्रण सेट';
$ec_lang['lpn_guide_lib_cset_def']='<p>प्रोजेक्ट के नियंत्रण और नियम नियंत्रण सेट में रखे जाते हैं। हर प्रोजेक्ट एक सेट से शुरू होता है, यानी पहले सेट से। <strong>नियंत्रण</strong> और <strong>नियम</strong> के शीर्ष पर <strong>नियंत्रण सेट</strong> पंक्ति वह सेट चुनती है जो दिखाया और संपादित किया जाता है। खाली सेट के लिए <strong>नया सेट</strong> पर क्लिक करें, या दिखाए गए सेट की प्रति के लिए <strong>सेट कॉपी करें</strong> पर, जिससे अलग संचालन व्यवस्था बनाई जाती है। <strong>सेट का नाम बदलें</strong> और <strong>सेट हटाएँ</strong> दिखाए गए सेट पर काम करते हैं। पहले सेट का नाम बदला जा सकता है, पर उसे हटाया नहीं जा सकता।</p><p><strong>कुआँ</strong> द्वारा लिखा गया पंप चालू और बंद नियंत्रण नेटवर्क का होता है, इसलिए वह हर सेट में लागू होता है और हर सेट में केवल-पठन के रूप में सूचीबद्ध होता है। रन कौन-सा सेट उपयोग करे, यह <strong>सेटिंग्स</strong>, <strong>हाइड्रॉलिक्स</strong> में <strong>नियंत्रण सेट</strong> सेटिंग तय करती है। परिदृश्य अपना सेट बता सकता है, जैसे किसी भी सेटिंग के लिए, और <strong>अपने मानों का प्रबंधक</strong> उसे सूचीबद्ध करता है। जो परिदृश्य कोई सेट नहीं बताता वह उस परिदृश्य का सेट उपयोग करता है जिससे वह विरासत पाता है, और आधार पहला सेट उपयोग करता है जब तक वह दूसरा न बताए। किसी सेट को हटाने पर वह उस हर परिदृश्य से हट जाता है जिसने उसे बताया था। .inp फ़ाइल में नियंत्रणों का एक ही सेट होता है, इसलिए निर्यात खुला परिदृश्य जो सेट उपयोग करता है उसे लिखता है, और .inp फ़ाइल आयात करने पर उसके नियंत्रण पहले सेट में रखे जाते हैं।</p>';
$ec_lang['lpn_guide_prop_virtual_term']='आभासी पाइप';
$ec_lang['lpn_guide_prop_virtual_def']='<p>आभासी पाइप की लंबाई, आयतन, यात्रा समय, वेग और हेड हानि शून्य होती है। कोई पाइप तब आभासी होता है जब उसके <strong>आभासी पाइप</strong> बॉक्स पर टिक हो या उसकी <strong>लंबाई</strong> 0 हो। तब <strong>गुण</strong> में <strong>आभासी पाइप (लंबाई = 0)</strong> दिखता है। अंतर्निहित सॉल्वर इसे सीधा जोड़ मानता है और इसका वेग 0 बताता है। EPANET लंबाई 0 वाला पाइप अस्वीकार करता है, इसलिए EPANET और निर्यात की गई .inp फ़ाइल को 0.01 m लंबा एक स्थानापन्न पाइप दिया जाता है, जो प्रोजेक्ट के सबसे बड़े सामान्य पाइप से दुगुना चौड़ा होता है (कोई न होने पर 1000 mm), और उसके साथ ;VIRTUAL: टिप्पणी होती है जो उसे यहाँ फिर आभासी पाइप के रूप में खोल देती है। सामान्य EPANET स्थानापन्न पाइप को छोटे, चौड़े पाइप के रूप में पढ़ता है।</p>';
$ec_lang['lpn_units_convert_q']='इनपुट को {old} से {new} में रूपांतरित करें?';
$ec_lang['lpn_units_keep']='रखें';
$ec_lang['lpn_units_convert_note']='रूपांतरित करें हर संख्या को नई इकाई में फिर से लिखता है, दिए गए दशमलव तक पूर्णांकित करके; खाली का अर्थ है कोई पूर्णांकन नहीं। रखें हर संख्या को वैसे ही रखता है जैसे टाइप की गई थी और उसे नई इकाई में पढ़ता है। पूर्ववत करें रूपांतरण को वापस ला देता है।';
$ec_lang['lpn_units_convert_drawn']='पाइप की लंबाई, टैंक के व्यास और दीवार गुणांक जैसे टाइप किए गए थे वैसे ही रहते हैं, क्योंकि ड्राइंग लंबाई की इकाई में है। रखें बटन उन संख्याओं को नई इकाई में पुनर्व्याख्यायित करता है। उन्हें ड्राइंग के साथ रूपांतरित करने के लिए फ़ाइल, इस रूप में बदलें चुनें।';
$ec_lang['lpn_units_length_stayed']='लंबाई की इकाई {unit} ही रही।';
$ec_lang['lpn_field_pump_power']='पंप शक्ति';
$ec_lang['lpn_units_scn_settings']='परिदृश्यों में अपने मान वाली सेटिंग्स';
$ec_lang['lpn_units_zero_warn']='⚠ ऐसे मान ({n}) हैं जो 0 में रूपांतरित हो जाएँगे।';
$ec_lang['lpn_morph_exploded']='प्रकार बदलें ने {ids} को सामान्य तत्वों में अलग कर दिया, जैसा अलग करें करता है। पूर्ववत करें इसे वापस ला देता है।';
$ec_lang['lpn_assembly_exploded']='{id} को सामान्य तत्वों में अलग किया गया। पूर्ववत करें इसे वापस ला देता है।';
$ec_lang['lpn_assembly_deleted']='{id} को {parts} सहित हटाया गया। पूर्ववत करें इसे वापस ला देता है।';
$ec_lang['lpn_edit_reverse']='दिशा उलटें';
$ec_lang['lpn_reverse_off_tip']='पहले कोई पाइप, पंप या वाल्व चुनें।';
$ec_lang['lpn_reverse_none']='पहले कम से कम एक पाइप, पंप या वाल्व चुनें।';
$ec_lang['lpn_reverse_done']='उलटे गए लिंक: {n}।';
$ec_lang['lpn_reverse_cv']='चेक वाल्व अब प्रवाह को दूसरी दिशा में गुज़रने देते हैं: {n}।';
$ec_lang['lpn_reverse_skipped']='उलटे नहीं गए: {n} (पंप+, वाल्व+ या कुएँ का भाग)।';
$ec_lang['lpn_pick_chooser_label']='यहाँ से कोई एक तत्व चुनें';
$ec_lang['lpn_paste_skip_pattern']='पेस्ट नहीं किए गए: {n} (पैटर्न इस प्रोजेक्ट में नहीं है)।';
$ec_lang['lpn_pgraph_which']='किस उप-तत्व का ग्राफ़ बनाएँ?';
$ec_lang['lpn_wtg_export_lost_scenario']='परिदृश्य {ids} नहीं लिखा गया: {value}';
$ec_lang['lpn_wtg_export_scn_root']='यह अपना ही आधार है, और केवल आधार की संतति लिखी जाती है।';
$ec_lang['lpn_wtg_export_scn_nested']='केवल आधार की संतति लिखी जाती है।';
$ec_lang['lpn_wtg_export_scn_switching']='इसके पंप और नियंत्रण आधार से अलग समय पर स्विच होते हैं, और फ़ाइल केवल आधार की स्विचिंग अनुसूची बताती है।';
$ec_lang['lpn_wtg_export_scn_what_assets']='जोड़े या हटाए गए तत्व';
$ec_lang['lpn_wtg_export_scn_what_demand_rows']='माँगों की संख्या, या कोई माँग पैटर्न';
$ec_lang['lpn_wtg_export_scn_what_pv_elev']='पंप या वाल्व पर स्तर';
$ec_lang['lpn_wtg_export_scn_what_file']='प्रोजेक्ट सेटिंग्स';
$ec_lang['lpn_wtg_export_scn_what_other']='अन्य गुण';
$ec_lang['lpn_wtg_export_scn_unreadable']='इसका नेटवर्क पढ़ा नहीं जा सका।';
$ec_lang['lpn_wtg_export_scn_name']='इसका नाम फ़ाइल में किसी परिदृश्य या ऑल्टरनेटिव द्वारा पहले से उपयोग में है।';
$ec_lang['lpn_wtg_export_scn_layout']='टेम्पलेट फ़ाइल में इसके लिए कॉपी करने को कोई पंक्तियाँ नहीं हैं, इसलिए इसे लिखने की कोई जगह नहीं है।';
$ec_lang['lpn_wtg_export_scn_unsupported']='यह आधार से ऐसे गुणों में भिन्न है जिन्हें यह निर्यात नहीं लिखता: {value}।';
$ec_lang['lpn_wtg_export_scn_rule']='परिदृश्य केवल वहीं लिखा जाता है जहाँ वह आधार से पाइप व्यास, पाइप खुरदरापन, जंक्शन स्तर या जंक्शन माँग में भिन्न हो।';
$ec_lang['lpn_wtg_export_scn_autolength']='यह जंक्शन का स्तर बदलता है, और ड्राइंग का अनुसरण करने वाले पाइपों की लंबाई ({value}) उसके साथ बदल जाती है। इस परिदृश्य को लिखने के लिए वे लंबाइयाँ टाइप करें।';
$ec_lang['lpn_wtg_export_scn_what_auto_length']='ड्राइंग का अनुसरण करने वाले पाइपों की लंबाई';
$ec_lang['lpn_wtg_export_holds_children']='इसमें आधार परिदृश्य है और, आधार की संतति के रूप में, परिदृश्य ({n}): {scenarios}।';
$ec_lang['lpn_inp_drop_assembly']='फ़ाइल इन पंपों को ऐसे नोड के साथ समूहित करती है जो मौजूद नहीं हैं, इसलिए समूह बहाल नहीं किया गया। अन्य नोड और पंप सामान्य तत्वों के रूप में आयात किए गए।';
$ec_lang['lpn_inp_drop_assembly_id']='इन समूहों की ID किसी अन्य समूह के साथ साझा है, इसलिए वे बहाल नहीं किए गए। उनके नोड और लिंक सामान्य तत्वों के रूप में आयात किए गए।';
$ec_lang['lpn_inp_drop_assembly_kind']='ये समूह ऐसे तत्व को संदर्भित करते हैं जो समूह के लिए आवश्यक प्रकार का नहीं है, जैसे ऐसा पंप जो पंप नहीं है या ऐसा टैंक जो टैंक नहीं है, इसलिए वे बहाल नहीं किए गए। उनके नोड और लिंक सामान्य तत्वों के रूप में रखे गए हैं।';
$ec_lang['lpn_inp_drop_assembly_malformed']='ये ;ASSEMBLY पंक्तियाँ उस रूप में नहीं हैं जिसमें यह पृष्ठ लिखता है, इसलिए उनसे कोई समूह बहाल नहीं किया गया।';
$ec_lang['lpn_inp_drop_well_tank']='ये टैंक सहित एक-बिंदु वाले कुएँ हैं, जो ऐसा रूप है जिसे यह पृष्ठ अब नहीं बनाता। उनका जलाशय, ड्रॉडाउन वाल्व, पंप, टी, आभासी पाइप और टैंक सामान्य तत्वों के रूप में रखे गए हैं, और उनके पंप नियंत्रण सामान्य नियंत्रणों के रूप में।';
$ec_lang['lpn_inp_drop_missing_default_pattern']='इस फ़ाइल का Pattern विकल्प ऐसे पैटर्न को संदर्भित करता है जिसे फ़ाइल परिभाषित नहीं करती। EPANET उस माँग पर कोई पैटर्न लागू नहीं करता जो कोई पैटर्न नहीं बताती, इसलिए वे माँगें स्थिर हैं, और यह पृष्ठ भी वैसा ही करता है।';
$ec_lang['lpn_settings_elev_source_follow']='Mapbox DEM, DEM का अनुसरण करें सहित';
$ec_lang['lpn_follow_kept']='इन नोड के लिए Mapbox DEM नहीं पढ़ा गया, वे अपना स्तर रखते हैं: {ids}।';
$ec_lang['lpn_follow_unavailable']='DEM का अनुसरण करें के लिए भौगोलिक प्रोजेक्ट और Mapbox DEM चाहिए, जो यहाँ उपलब्ध नहीं है।';
$ec_lang['lpn_follow_opened']='DEM का अनुसरण करें द्वारा Mapbox DEM से अद्यतन की गई ऊँचाइयाँ: {n}।';
$ec_lang['lpn_pane_paste_units_asis']='भिन्न इकाइयों वाले शीर्षक: {cols}। संख्याएँ जैसी टाइप की गई थीं वैसी ही ली गईं, इस प्रोजेक्ट की इकाइयों में।';
$ec_lang['lpn_pane_paste_refs_unknown']='इस प्रोजेक्ट में न होने वाले पैटर्न: {ids}। उन सेल को नहीं बदला गया।';
$ec_lang['lpn_settings_control_set']='नियंत्रण सेट';
$ec_lang['lpn_settings_control_set_tip']='वे नियंत्रण और नियम जो यह परिदृश्य चलाता है। नियंत्रण सेट लाइब्रेरी में, नियंत्रण के अंतर्गत बनाए जाते हैं।';
$ec_lang['lpn_ctlset_new']='नया सेट';
$ec_lang['lpn_ctlset_new_tip']='खाली नियंत्रण सेट बनाएँ।';
$ec_lang['lpn_ctlset_new_prompt']='नए नियंत्रण सेट का नाम।';
$ec_lang['lpn_ctlset_copy']='सेट कॉपी करें';
$ec_lang['lpn_ctlset_copy_tip']='दिखाए गए नियंत्रण सेट की प्रति बनाएँ, ताकि उसमें बदलाव किया जा सके।';
$ec_lang['lpn_ctlset_copy_prompt']='नियंत्रण सेट {name} की प्रति का नाम।';
$ec_lang['lpn_ctlset_rename']='सेट का नाम बदलें';
$ec_lang['lpn_ctlset_rename_tip']='दिखाए गए नियंत्रण सेट का नाम बदलें। उसे उपयोग करने वाले परिदृश्य नए नाम का अनुसरण करते हैं।';
$ec_lang['lpn_ctlset_rename_prompt']='नियंत्रण सेट {name} का नया नाम।';
$ec_lang['lpn_ctlset_delete']='सेट हटाएँ';
$ec_lang['lpn_ctlset_delete_tip']='दिखाए गए नियंत्रण सेट को उसके नियंत्रणों और नियमों सहित हटाएँ।';
$ec_lang['lpn_ctlset_delete_first_tip']='पहला नियंत्रण सेट हटाया नहीं जा सकता। उसका नाम बदला जा सकता है।';
$ec_lang['lpn_ctlset_delete_confirm']='नियंत्रण सेट {name} और उसमें रखी नियंत्रणों और नियमों की पंक्तियाँ ({n}) हटाएँ?';
$ec_lang['lpn_ctlset_delete_users']='ये परिदृश्य इसे बताते हैं और इसके बजाय अपने विरासत वाले सेट का उपयोग करेंगे: {list}।';
$ec_lang['lpn_ctlset_name_empty']='नियंत्रण सेट को नाम चाहिए।';
$ec_lang['lpn_ctlset_name_taken']='{name} नाम का नियंत्रण सेट पहले से मौजूद है।';
$ec_lang['lpn_ctlset_import']='अन्य नियंत्रण सेट';
$ec_lang['lpn_ctlset_import_renamed']='नाम बदला गया, क्योंकि इस प्रोजेक्ट में उसी नाम का सेट पहले से है: {names}।';
$ec_lang['lpn_ctlset_runs_note']='खुला परिदृश्य {name} का उपयोग करता है, दिखाए गए सेट का नहीं।';
$ec_lang['lpn_ctlset_load_renamed']='इन नियंत्रण सेट का नाम किसी अन्य सेट के नाम के समान था, इसलिए उनका नाम बदला गया: {names}।';
$ec_lang['lpn_ctlset_missing']='⚠ {name} नाम का कोई नियंत्रण सेट नहीं है। चलाया गया सेट {used} है।';
$ec_lang['lpn_ctlset_import_made']='फ़ाइल में पहले नियंत्रण सेट का नाम {name} है। इस प्रोजेक्ट में उस नाम का कोई सेट नहीं है, इसलिए उसे नए सेट के रूप में आयात किया गया।';
$ec_lang['lpn_field_pump_power_kw']='शक्ति (kW)';
$ec_lang['lpn_field_pump_power_hp']='शक्ति (hp)';
$ec_lang['lpn_field_pump_power_tip']='वह स्थिर शक्ति जो पंप किसी भी प्रवाह पर पानी को देता है (पंप के लिए EPANET की POWER सेटिंग)। अमेरिकी प्रवाह इकाइयों में अश्वशक्ति, अन्यथा किलोवाट। पंप शक्ति या हेड कर्व बताता है; एक दर्ज करने पर दूसरा साफ़ हो जाता है।';
$ec_lang['lpn_inp_drop_pump_power_invalid']='ये पंप ऐसी शक्ति बताते हैं जो शून्य से बड़ी संख्या नहीं है। EPANET ऐसी फ़ाइल अस्वीकार करता है। पाठ जैसा लिखा था वैसा ही रखा गया, और जब तक आप शक्ति या हेड कर्व नहीं बताते, नेटवर्क हल करते समय ये पंप अस्वीकार किए जाते हैं।';
$ec_lang['lpn_diag_pump_power_invalid']='इन पंपों की शक्ति शून्य से बड़ी संख्या नहीं है। शून्य से अधिक शक्ति बताएँ या कोई हेड कर्व चुनें:';
$ec_lang['lpn_inp_drop_pump_power_curve']='ये पंप शक्ति और हेड कर्व दोनों बताते हैं। जैसा EPANET में होता है, जो अंत में बताया गया था उसे रखा गया और दूसरे को छोड़ दिया गया।';
$ec_lang['lpn_crit_nosupply']='आपूर्ति के बिना छूटे';
$ec_lang['lpn_diag_well_no_curve']='इन कुओं को ड्रॉडाउन कर्व और पंप हेड कर्व चाहिए। हर कुएँ के गुण बॉक्स में दोनों चुनें:';
$ec_lang['lpn_diag_well_levels']='इन कुओं को पंप-चालू स्तर चाहिए जो पंप-बंद स्तर से नीचे हो, दोनों टैंक की न्यूनतम और अधिकतम गहराई के बीच। हर कुएँ के गुण बॉक्स में उन्हें सुधारें:';
$ec_lang['lpn_field_well_pump_on']='पंप चालू, इससे नीचे';
$ec_lang['lpn_field_well_pump_on_tip']='टैंक की वह गहराई जिससे नीचे पंप चालू होता है। स्वचालित नियंत्रण न चाहिए तो दोनों खाली छोड़ें। कुआँ इसे और पंप-बंद स्तर को पंप पर दो नियंत्रणों के रूप में लिखता है, जो लाइब्रेरी बॉक्स में नियंत्रण के अंतर्गत दिखते हैं।';
$ec_lang['lpn_field_well_pump_off']='पंप बंद, इससे ऊपर';
$ec_lang['lpn_field_well_pump_off_tip']='टैंक की वह गहराई जिससे ऊपर पंप बंद होता है। यह पंप-चालू स्तर से अधिक होनी चाहिए, और दोनों टैंक की न्यूनतम और अधिकतम गहराई के बीच होनी चाहिए।';
$ec_lang['lpn_field_well_pt_on_tip']='गेज दाब जिससे नीचे पंप चालू होता है। इसे लाइब्रेरी बॉक्स में नियंत्रण के अंतर्गत पंप नियंत्रण में दाब हेड (टैंक के स्तर) के रूप में संग्रहीत किया जाता है।';
$ec_lang['lpn_field_well_pt_off_tip']='गेज दाब जिससे ऊपर पंप बंद होता है। यह पंप-चालू दाब से अधिक होना चाहिए।';
$ec_lang['lpn_field_well_pt_empty']='खाली दाब';
$ec_lang['lpn_field_well_pt_empty_tip']='टैंक में पानी न होने पर हवा के आवेश का गेज दाब, यानी पूर्व-आवेश। पंप-चालू दाब से 2 psi कम के लिए खाली छोड़ें।';
$ec_lang['lpn_field_well_pt_volume']='टैंक का कुल आयतन';
$ec_lang['lpn_field_well_pt_volume_tip']='टैंक का कुल आयतन, पानी और हवा मिलाकर। टैंक का आरंभिक आकार 20 गैलन (2.7 घन फ़ीट) या 76 लीटर (0.076 घन मीटर) है, जो एक घर का सामान्य आकार है। कुआँ इस आयतन, दाबों और बॉयल के नियम से टैंक का आयतन कर्व लिखता है, वायुमंडलीय दाब 14.7 psi लेकर।';
$ec_lang['lpn_field_well_pt_on_head']='पंप चालू दाब हेड';
$ec_lang['lpn_field_well_pt_off_head']='पंप बंद दाब हेड';
$ec_lang['lpn_field_well_pt_head_tip']='पंप-चालू या पंप-बंद दाब, पानी के हेड के रूप में। यह टैंक का स्तर है, जो पंप नियंत्रणों को चलाता है।';
$ec_lang['lpn_tank_associated']='कुआँ {id} से संबद्ध। आयतन और नियंत्रण गुण वहीं बदलें।';
$ec_lang['lpn_diag_demand_pattern_refused']='ये जंक्शन ऐसे माँग पैटर्न को संदर्भित करते हैं जो मौजूद नहीं है। हर एक के गुण बॉक्स में लाइब्रेरी में मौजूद कोई पैटर्न चुनें, या पैटर्न साफ़ करें:';
